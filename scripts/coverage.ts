// npm run coverage: the coverage report of missing data (D-091). For each record a lock draws, which of the things its
// page shows the record lacks, from the records in content/ and the locks in docs/locks/*.json alone. A lock's
// `publish.requires` that a record lacks means it cannot be published; any other of its `fields` means the page shows
// less. A field of a list is counted per item and the items that lack it are named. The logic is in
// scripts/lib/coverage/; it follows paths with the lock check's walker.
//
// Usage: node scripts/coverage.ts [--collection=<id> | --product=<id>] [--field=<path>] [--since=<git ref>] [--json]
//                                 [--fail-on=required] [--root=<repository folder>]
//        node scripts/coverage.ts --write
//        node scripts/coverage.ts --tiles [--collection=<id>]
//   (none)              the summary: per category and maker, records, how many cannot be published, the biggest gaps
//   --collection=<id>   every gap of the collection and its products, item by item, with their notes
//   --product=<id>      every gap of one product
//   --field=<path>      which records lack the field
//   --since=<ref>       what changed against the records of that commit (origin/main, a branch, a commit)
//   --json              the whole result as JSON, for another tool or a scraping agent; filters apply
//   --fail-on=required  exit 1 when a record shown lacks a field its lock requires before publishing
//   --tiles             what the tile collections hold of their picker (D-221): decor articles, outlines, rooms, files
//   --write             write docs/coverage/README.md and one file per category with a lock
// The report itself always exits 0; only --fail-on=required, or a mistake in the arguments, exits 1. It is not part of
// npm run check: records in review lack things by right.
import { listingsComparison, listingsMarkdown, listingsText, measureListings, selectListings } from "./lib/coverage/listing.ts";
import { execFileSync } from "node:child_process";
import { existsSync, mkdirSync, readdirSync, readFileSync, rmSync, writeFileSync } from "node:fs";
import { dirname, join, relative, resolve } from "node:path";
import { pathToFileURL } from "node:url";
import { allRecords, measureCoverage } from "./lib/coverage/measure.ts";
import type { Coverage, RecordCoverage } from "./lib/coverage/measure.ts";
import { comparisonText, detailText, fieldText, markdownFiles, summaryText } from "./lib/coverage/report.ts";
import type { Made } from "./lib/coverage/report.ts";
import { tileReadiness, tilesText } from "./lib/coverage/tiles.ts";
import { compare, resolveRef, withRecordsAt } from "./lib/coverage/since.ts";
import type { Comparison } from "./lib/coverage/since.ts";

export const ROOT = join(import.meta.dirname, "..");
export const REPORT_DIR = "docs/coverage";

const USAGE = `usage: node scripts/coverage.ts [--collection=<id> | --product=<id>] [--field=<path>] [--since=<git ref>] [--json] [--fail-on=required]
       node scripts/coverage.ts --write
       node scripts/coverage.ts --tiles [--collection=<id>]
       npm run coverage -- <the same>`;

interface Options {
  root: string;
  collection?: string;
  product?: string;
  field?: string;
  since?: string;
  json: boolean;
  failOnRequired: boolean;
  write: boolean;
  tiles: boolean;
}

function parse(argv: readonly string[]): Options | string {
  const options: Options = { root: ROOT, json: false, failOnRequired: false, write: false, tiles: false };
  for (const arg of argv) {
    const match = /^--([a-z-]+)(?:=(.*))?$/.exec(arg);
    const [, name, value] = match ?? [];
    if (name === "json" && value === undefined) options.json = true;
    else if (name === "tiles" && value === undefined) options.tiles = true;
    else if (name === "write" && value === undefined) options.write = true;
    else if (name === "fail-on" && value === "required") options.failOnRequired = true;
    else if (name === "root" && value) options.root = resolve(value);
    else if (name === "collection" && value) options.collection = value;
    else if (name === "product" && value) options.product = value;
    else if (name === "field" && value) options.field = value;
    else if (name === "since" && value) options.since = value;
    else return `unknown or incomplete argument ${arg}`;
  }
  if (options.collection && options.product) return "give --collection or --product, not both";
  if (options.tiles && (options.write || options.product || options.field || options.since || options.failOnRequired)) return "--tiles goes with --collection and --json only";
  if (options.write && (options.collection || options.product || options.field || options.since || options.json || options.failOnRequired)) return "--write takes no other argument: it writes the whole report";
  return options;
}

const DAY = new Intl.DateTimeFormat("en-GB", { day: "numeric", month: "long", year: "numeric", timeZone: "Europe/Athens" });

/** Today in Athens, and the commit the records are read from, with a word when they have uncommitted changes. */
function madeNow(root: string): Made {
  let commit = "unknown";
  try {
    commit = execFileSync("git", ["-C", root, "rev-parse", "--short", "HEAD"], { encoding: "utf8", stdio: ["ignore", "pipe", "ignore"] }).trim();
    const dirty = execFileSync("git", ["-C", root, "status", "--porcelain", "--", "content", "docs/locks"], { encoding: "utf8", stdio: ["ignore", "pipe", "ignore"] }).trim();
    if (dirty !== "") commit += " and uncommitted changes";
  } catch {
    // Not a git repository: the commit stays unknown.
  }
  return { day: DAY.format(new Date()), commit };
}

/** The coverage with only the records chosen, and with only the field chosen in each. */
function select(coverage: Coverage, options: Options): Coverage {
  const chosen = (record: RecordCoverage): boolean => {
    if (options.product) return record.type === "product" && record.id === options.product;
    if (options.collection) return record.collection === options.collection;
    return true;
  };
  return {
    ...coverage,
    locks: coverage.locks.map((lock) => ({
      ...lock,
      records: lock.records
        .filter(chosen)
        .map((record) => (options.field ? { ...record, gaps: record.gaps.filter((gap) => gap.path === options.field) } : record))
        .filter((record) => !options.field || record.gaps.length > 0),
    })),
  };
}

/** Why a chosen id gives no record: it is not measured, or it does not exist. */
function missingChoice(coverage: Coverage, options: Options, root: string): string | null {
  const id = options.product ?? options.collection;
  if (!id) return null;
  if (allRecords(select(coverage, { ...options, field: undefined })).length > 0) return null;
  const folder = options.product ? "products" : "collections";
  if (existsSync(join(root, "content", folder, `${id}.json`))) return `${id} is not measured: no lock draws its category yet`;
  return `no ${options.product ? "product" : "collection"} ${id} in content/${folder}/`;
}

/** Every file under `folder`, as paths relative to it. */
function filesUnder(folder: string): string[] {
  if (!existsSync(folder)) return [];
  return (readdirSync(folder, { recursive: true, withFileTypes: true }) as { name: string; parentPath: string; isFile(): boolean }[])
    .filter((entry) => entry.isFile())
    .map((entry) => relative(folder, join(entry.parentPath, entry.name)).split("\\").join("/"));
}

/** Write docs/coverage/ again: every file this run makes; a file an earlier run made and this one does not is removed,
 * with the folders it leaves empty. A file not made by the command (its first line is not the stamp) is kept. */
function write(root: string, coverage: Coverage, made: Made): string[] {
  const folder = join(root, REPORT_DIR);
  const files = markdownFiles(coverage, made);
  // The listing part (D-103): what the category pages' cards and filters read, and the categories with no listing.
  const first = [...files.values()][0]?.split("\n")[0] ?? "";
  files.set("listings.md", listingsMarkdown(measureListings(root), first));
  const readme = files.get("README.md");
  if (readme !== undefined) files.set("README.md", `${readme.trimEnd()}\n\n## Listings\n\n[What each category page's cards and filters read, and the categories with no listing yet](listings.md).\n`);
  for (const name of filesUnder(folder)) {
    if (!name.endsWith(".md") || files.has(name)) continue;
    if (readFileSync(join(folder, name), "utf8").startsWith("> Made on ")) rmSync(join(folder, name));
  }
  if (existsSync(folder)) {
    const dirs = (readdirSync(folder, { recursive: true, withFileTypes: true }) as { name: string; parentPath: string; isDirectory(): boolean }[])
      .filter((entry) => entry.isDirectory())
      .map((entry) => join(entry.parentPath, entry.name))
      .sort((a, b) => b.length - a.length);
    for (const dir of dirs) if (readdirSync(dir).length === 0) rmSync(dir, { recursive: true });
  }
  for (const [name, text] of files) {
    mkdirSync(dirname(join(folder, name)), { recursive: true });
    writeFileSync(join(folder, name), text);
  }
  return [...files.keys()].map((name) => `${REPORT_DIR}/${name}`);
}

/** The tile collections' own report, from the records alone. */
function tiles(options: Options): number {
  const read = <T>(folder: string): T[] =>
    readdirSync(join(options.root, "content", folder)).filter((name) => name.endsWith(".json")).map((name) => JSON.parse(readFileSync(join(options.root, "content", folder, name), "utf8")) as T);
  const products = read<Parameters<typeof tileReadiness>[1][number]>("products");
  const rows = read<Parameters<typeof tileReadiness>[0]>("collections")
    .filter((collection) => collection.category === "tiles" && (options.collection === undefined || collection.id === options.collection))
    .map((collection) => tileReadiness(collection, products));
  if (rows.length === 0) {
    console.error(`coverage: no tile collection ${options.collection ?? "in content/collections/"}`);
    return 1;
  }
  console.log(options.json ? JSON.stringify(rows, null, 2) : tilesText(rows));
  return 0;
}

/** Run the report. `made` stamps a given day and commit instead of today's and HEAD's (for tests). */
export function main(argv: readonly string[] = process.argv.slice(2), made?: Made): number {
  const options = parse(argv);
  if (typeof options === "string") {
    console.error(`coverage: ${options}\n${USAGE}`);
    return 1;
  }
  if (options.tiles) return tiles(options);
  const coverage = measureCoverage({ root: options.root });
  const stamp = made ?? madeNow(options.root);
  if (options.write) {
    for (const file of write(options.root, coverage, stamp)) console.log(`coverage: wrote ${file}`);
    return 0;
  }
  const listings = selectListings(measureListings(options.root), options);
  const onListing = listings.listings.length > 0 && Boolean(options.product ?? options.collection);
  const missing = onListing ? null : missingChoice(coverage, options, options.root);
  if (missing) {
    console.error(`coverage: ${missing}`);
    return 1;
  }
  const shown = select(coverage, options);
  let comparison: Comparison | undefined;
  let listingsSince: string | undefined;
  if (options.since) {
    let commit: string;
    try {
      commit = resolveRef(options.root, options.since);
    } catch (error) {
      console.error(`coverage: ${(error as Error).message}`);
      return 1;
    }
    const ref = options.since;
    const before = withRecordsAt(options.root, ref, (folder) => select(measureCoverage({ root: options.root, recordsRoot: folder }), options));
    comparison = compare(ref, commit, allRecords(before), allRecords(shown));
    listingsSince = listingsComparison(ref, withRecordsAt(options.root, ref, (folder) => selectListings(measureListings(options.root, folder), options)), listings);
  }
  if (options.json) {
    console.log(JSON.stringify({ made: stamp, ...shown, ...(comparison ? { since: comparison } : {}), listings }, null, 2));
  } else {
    const parts: string[] = [];
    if (options.product || options.collection) {
      const records = allRecords(shown);
      parts.push(records.length > 0 ? detailText(records) : `No record of ${options.product ?? options.collection} lacks ${options.field}.`);
    } else if (options.field) parts.push(fieldText(select(coverage, { ...options, field: undefined }), options.field));
    else parts.push(summaryText(shown, stamp));
    if (comparison) parts.push(comparisonText(comparison));
    if (!options.field) parts.push(listingsText(listings, Boolean(options.product ?? options.collection)));
    if (listingsSince) parts.push(listingsSince);
    console.log(parts.join("\n\n"));
  }
  if (options.failOnRequired) {
    const blocked = allRecords(shown).filter((record) => !record.publishable);
    if (blocked.length > 0) {
      console.error(`coverage: ${blocked.length} record(s) lack a field their lock requires before publishing`);
      return 1;
    }
  }
  return 0;
}

if (process.argv[1] && import.meta.url === pathToFileURL(process.argv[1]).href) {
  process.exitCode = main();
}
