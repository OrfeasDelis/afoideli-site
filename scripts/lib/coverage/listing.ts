// The listing part of the coverage report (D-103; docs/rules/performance.md, scraping/README.md).
//
// A listing page, a category's page, has no records of its own, so the report's main part does not measure it. Its lock
// says which record fields its mapping reads (`listing.reads`): a card's words and picture, its filters' values, its
// search keys, its order. This part says, for every record a listing shows, which of those fields the record lacks,
// so that a collection added or refreshed is known to give a whole card and whole filters before it is merged. It also
// names the categories of the taxonomy that no listing lists yet: they have no category page from the records.
//
// Nothing here is required to publish: a field a record lacks makes its card or its filters poorer, and the listing's
// lock says what the page shows then. States (a boolean, an enum, a constant) and fields whose absence is a meaning
// of its own are not counted: SILENT_OK names them.
import { categoryOf, readLocks, Repository, type Problem } from "../locks/check.ts";
import { holds, isStatePath } from "../locks/paths.ts";
import { RECORD_TYPES, type Lock, type RecordType } from "../locks/shape.ts";

/** Fields a record may lack with nothing lost: an order given by hand, a sub-category, a base colour, a status, a group. */
const SILENT_OK = /(^|\.)(order|sub|subs|subs\[\]|category|collection|imageMode|kind)$|\.(base|status|group|separate|image|note)$/;

export interface ListingRecord {
  readonly id: string;
  readonly brand: string | null;
  readonly collection: string | null;
  readonly lacking: readonly string[];
}

export interface ListingCoverage {
  readonly family: string;
  readonly lock: string;
  readonly category: string;
  readonly types: readonly { readonly type: RecordType; readonly paths: readonly string[]; readonly records: readonly ListingRecord[] }[];
}

export interface ListingsReport {
  readonly listings: readonly ListingCoverage[];
  /** Categories of the taxonomy that hold a record and that no listing lists: no category page from the records. */
  readonly withoutListing: readonly { readonly category: string; readonly collections: number; readonly products: number }[];
}

function text(value: unknown): string | null {
  return typeof value === "string" && value !== "" ? value : null;
}

/** What each listing's records lack of what its mapping reads, under `root` (records from `recordsRoot` when given). */
export function measureListings(root: string, recordsRoot?: string): ListingsReport {
  const lockRepo = new Repository(root);
  const recordRepo = recordsRoot === undefined ? lockRepo : new Repository(recordsRoot);
  const problems: Problem[] = [];
  const locks = readLocks(lockRepo, problems).filter((lock): lock is Lock & { listing: NonNullable<Lock["listing"]> } => lock.listing !== undefined);
  const listings: ListingCoverage[] = [];
  for (const lock of locks) {
    const types: ListingCoverage["types"][number][] = [];
    for (const type of RECORD_TYPES) {
      if (type === "brand") continue;
      const schema = lockRepo.schema(type);
      const paths = (lock.listing.reads[type] ?? []).filter((path) => {
        if (SILENT_OK.test(path) || path === "id" || path === "slug") return false;
        try {
          return schema !== undefined && !isStatePath(schema, path);
        } catch {
          return false;
        }
      });
      if (paths.length === 0) continue;
      const records = [...recordRepo.recordsOf(type).values()]
        .filter((record) => categoryOf(recordRepo, type, record) === lock.listing.category)
        .sort((a, b) => a.id.localeCompare(b.id))
        .map((record) => ({
          id: record.id,
          brand: text(record.data.brand),
          collection: type === "collection" ? record.id : text(record.data.collection),
          lacking: paths.filter((path) => {
            try {
              return !holds(record.data, path);
            } catch {
              return false;
            }
          }),
        }));
      types.push({ type, paths, records });
    }
    listings.push({ family: lock.listing.family, lock: lock.id, category: lock.listing.category, types });
  }
  const listed = new Set(listings.map((listing) => listing.category));
  const counts = new Map<string, { collections: number; products: number }>();
  for (const [type, key] of [["collection", "collections"], ["product", "products"]] as const) {
    for (const record of recordRepo.recordsOf(type).values()) {
      const category = categoryOf(recordRepo, type, record);
      if (category === null || listed.has(category)) continue;
      const entry = counts.get(category) ?? { collections: 0, products: 0 };
      entry[key] += 1;
      counts.set(category, entry);
    }
  }
  const withoutListing = [...counts].map(([category, entry]) => ({ category, ...entry })).sort((a, b) => a.category.localeCompare(b.category));
  return { listings, withoutListing };
}

/** The records of a report that belong to a collection or are a product, when one was chosen. */
export function selectListings(report: ListingsReport, choice: { collection?: string; product?: string }): ListingsReport {
  if (!choice.collection && !choice.product) return report;
  const keep = (record: ListingRecord): boolean => (choice.product ? record.id === choice.product : record.collection === choice.collection);
  return {
    withoutListing: report.withoutListing,
    listings: report.listings
      .map((listing) => ({ ...listing, types: listing.types.map((entry) => ({ ...entry, records: entry.records.filter(keep) })).filter((entry) => entry.records.length > 0) }))
      .filter((listing) => listing.types.length > 0),
  };
}

const plural = (count: number, one: string, many: string): string => `${count.toLocaleString("en-US")} ${count === 1 ? one : many}`;

/** The summary: per listing and field, how many records lack it, the first few named; then the categories with no listing. */
export function listingsText(report: ListingsReport, detail = false): string {
  const lines: string[] = ["Listings: what each category page's cards and filters read (not required to publish)"];
  if (report.listings.length === 0) lines.push("  no listing draws these records");
  for (const listing of report.listings) {
    for (const entry of listing.types) {
      const word = entry.type === "collection" ? ["collection", "collections"] : ["product", "products"];
      const whole = entry.records.filter((record) => record.lacking.length === 0).length;
      lines.push(`  ${listing.lock} (${listing.category}): ${plural(entry.records.length, word[0]!, word[1]!)}, ${whole.toLocaleString("en-US")} hold every field its cards and filters read`);
      for (const path of entry.paths) {
        const lacking = entry.records.filter((record) => record.lacking.includes(path));
        if (lacking.length === 0) continue;
        const names = lacking.slice(0, detail ? lacking.length : 4).map((record) => record.id);
        lines.push(`    ${path}: ${lacking.length.toLocaleString("en-US")} lack it${names.length ? `: ${names.join(", ")}${lacking.length > names.length ? ", …" : ""}` : ""}`);
      }
    }
  }
  if (report.withoutListing.length > 0) {
    lines.push("", "Categories with no listing yet (no category page from the records until a family is built and locked):");
    for (const entry of report.withoutListing) lines.push(`  ${entry.category}: ${plural(entry.collections, "collection", "collections")}, ${plural(entry.products, "product", "products")}`);
  }
  return lines.join("\n");
}

/** What changed in the listing part against another commit's records: gaps opened and closed, and records that came or went. */
export function listingsComparison(ref: string, before: ListingsReport, after: ListingsReport): string {
  const atoms = (report: ListingsReport): Map<string, Set<string>> => {
    const found = new Map<string, Set<string>>();
    for (const listing of report.listings) for (const entry of listing.types) for (const record of entry.records) found.set(`${listing.lock} ${entry.type} ${record.id}`, new Set(record.lacking));
    return found;
  };
  const was = atoms(before);
  const now = atoms(after);
  const lines: string[] = [`Listings since ${ref}:`];
  const added = [...now.keys()].filter((key) => !was.has(key));
  const removed = [...was.keys()].filter((key) => !now.has(key));
  if (added.length > 0) lines.push(`  new on a listing (${added.length}): ${added.slice(0, 12).join("; ")}${added.length > 12 ? "; …" : ""}`);
  if (removed.length > 0) lines.push(`  no longer on a listing (${removed.length}): ${removed.slice(0, 12).join("; ")}${removed.length > 12 ? "; …" : ""}. A record leaves by a pull request that deletes its file and redirects its address, never because a maker's site did not answer`);
  for (const [key, lacking] of now) {
    const old = was.get(key);
    if (!old) {
      if (lacking.size > 0) lines.push(`  ${key}: lacks ${[...lacking].join(", ")}. Collect it, or say in the record's \`unknown\` why it stays open`);
      continue;
    }
    const opened = [...lacking].filter((path) => !old.has(path));
    const closed = [...old].filter((path) => !lacking.has(path));
    if (opened.length > 0) lines.push(`  ${key}: now lacks ${opened.join(", ")}, which it held at ${ref}. A refresh must not drop a fact: check the collector's output for this field`);
    if (closed.length > 0) lines.push(`  ${key}: now holds ${closed.join(", ")}`);
  }
  if (lines.length === 1) lines.push("  nothing changed in what the listings read");
  return lines.join("\n");
}

/** The report as a page of docs/coverage/. */
export function listingsMarkdown(report: ListingsReport, stampLine: string): string {
  const out: string[] = [stampLine, "", "# Listings", "", "What each category page's cards and filters read of its records (`listing.reads` of the page's lock), and which records lack a field. Nothing here stops a record from being published: the listing's lock says what the page shows when a field is silent.", ""];
  for (const listing of report.listings) {
    out.push(`## ${listing.lock} (${listing.category})`, "");
    for (const entry of listing.types) {
      out.push(`### ${entry.type === "collection" ? "Collections" : "Products"}: ${entry.records.length.toLocaleString("en-US")}`, "", "| Field | Records that lack it | Which |", "| --- | ---: | --- |");
      for (const path of entry.paths) {
        const lacking = entry.records.filter((record) => record.lacking.includes(path));
        out.push(`| \`${path}\` | ${lacking.length.toLocaleString("en-US")} | ${lacking.slice(0, 8).map((record) => `\`${record.id}\``).join(", ")}${lacking.length > 8 ? ", …" : ""} |`);
      }
      out.push("");
    }
  }
  out.push("## Categories with no listing yet", "", "No category page is drawn from these records until the category's listing family is designed, built and locked (`docs/design/CATEGORIES_PLAN.md`). Until then the category is not in production as a page of its own.", "", "| Category | Collections | Products |", "| --- | ---: | ---: |");
  for (const entry of report.withoutListing) out.push(`| ${entry.category} | ${entry.collections.toLocaleString("en-US")} | ${entry.products.toLocaleString("en-US")} |`);
  return `${out.join("\n")}\n`;
}
