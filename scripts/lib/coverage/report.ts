// The coverage report's views (npm run coverage, D-091): the summary a person reads on a phone, every gap of chosen
// records item by item, the records that lack one field, the comparison with an earlier commit, and the files of
// docs/coverage/. Pure: each function takes the measure and returns text. A gap no record of its lock could fill
// (`unheld`) is named once per lock and never counted, ranked or listed in a record's row.
import { countedGaps, shownPath } from "./measure.ts";
import type { Coverage, FieldStat, Gap, LockCoverage, RecordCoverage } from "./measure.ts";
import { atomField, NO_ITEMS } from "./since.ts";
import type { Atom, Comparison } from "./since.ts";

/** Where and when a report was made. */
export interface Made {
  /** The day, as a person reads it: "15 December 2026". */
  readonly day: string;
  /** The commit of the records, abbreviated, with " and uncommitted changes" when content/ or the locks differ from it. */
  readonly commit: string;
}

/** The maker of a record that names none. */
const NO_MAKER = "(none)";

/** How many item names a line shows before "+N". */
const NAMES_SHOWN = 3;
/** How many gaps the summary ranks for each kind. */
const TOP = 5;
/** The most a maker's file may weigh before its products go to one file per collection: what a phone renders easily. */
export const MAKER_FILE_LIMIT = 50_000;

const number = (value: number): string => value.toLocaleString("en-US");
const plural = (count: number, one: string, many = `${one}s`): string => `${number(count)} ${count === 1 ? one : many}`;

/** The names, the first few of them and how many more. */
export function someNames(names: readonly string[], shown = NAMES_SHOWN): string {
  if (names.length <= shown) return names.join(", ");
  return `${names.slice(0, shown).join(", ")} +${names.length - shown}`;
}

/** Entries whose labels differ only in a last `.el` and `.en`, and are otherwise the same, as one entry `x.{el,en}`. */
function mergeLanguages<T>(entries: readonly T[], labelOf: (entry: T) => string, same: (a: T, b: T) => boolean): { entry: T; label: string }[] {
  const out: { entry: T; label: string }[] = [];
  const used = new Set<number>();
  entries.forEach((entry, index) => {
    if (used.has(index)) return;
    const label = labelOf(entry);
    if (label.endsWith(".el")) {
      const base = label.slice(0, -3);
      const pair = entries.findIndex((other, at) => !used.has(at) && at !== index && labelOf(other) === `${base}.en` && same(entry, other));
      if (pair !== -1) {
        used.add(pair);
        out.push({ entry, label: `${base}.{el,en}` });
        return;
      }
    }
    out.push({ entry, label });
  });
  return out;
}

const gapLabel = (gap: Gap): string => shownPath(gap.path, gap.list, gap.group);
const sameGap = (a: Gap, b: Gap): boolean => a.kind === b.kind && a.required === b.required && a.total === b.total && (a.lacking ?? []).join("\n") === (b.lacking ?? []).join("\n");
const statLabel = (stat: FieldStat): string => stat.label;
const sameStat = (a: FieldStat, b: FieldStat): boolean => a.records === b.records && a.items?.total === b.items?.total && a.items?.lacking === b.items?.lacking && a.unheld === b.unheld;

/** The order a record's gaps are read in: what stops publication, then items of a list that lack a field, then fields,
 * then lists with no item. */
function rank(gap: Gap): number {
  if (gap.required) return 0;
  return gap.kind === "items" ? 1 : gap.kind === "value" ? 2 : 3;
}

/** Gaps in the order of `rank`; among items of a list, the field most items lack first. */
const byRank = (a: Gap, b: Gap): number => rank(a) - rank(b) || (b.lacking?.length ?? 0) - (a.lacking?.length ?? 0);

/** A record's counted gaps as short phrases, in the order of `rank`: a list with no item once for all its paths, the
 * two languages of a text as one, a field counted per item as "N of M" with the first few items that lack it. */
export function gapPhrases(gaps: readonly Gap[], names = NAMES_SHOWN): string[] {
  const kept = [...gaps.filter((gap) => !gap.unheld)].sort(byRank);
  const phrases: string[] = [];
  const done = new Set<string>();
  for (const { entry: gap, label } of mergeLanguages(kept, gapLabel, sameGap)) {
    const mark = gap.required ? "REQUIRED " : "";
    if (gap.kind === "empty") {
      const list = gap.list ?? gap.path;
      if (done.has(list)) continue;
      done.add(list);
      phrases.push(`${kept.some((other) => other.kind === "empty" && other.list === list && other.required) ? "REQUIRED " : ""}no ${list}`);
    } else if (gap.kind === "value") phrases.push(`${mark}${label}`);
    else {
      const total = gap.total ?? 0;
      const lacking = gap.lacking ?? [];
      phrases.push(`${mark}${label} ${number(total - lacking.length)} of ${number(total)} (lacks ${someNames(lacking, names)})`);
    }
  }
  return phrases;
}

/** The locks in the order a reader looks for them: by category, a collection's page before a product's. */
export function orderedLocks(coverage: Coverage): LockCoverage[] {
  const first = (lock: LockCoverage): string => (lock.categories === "all" ? "" : (lock.categories[0] ?? ""));
  const order = ["brand", "collection", "product", "showroom"];
  return [...coverage.locks].sort((a, b) => first(a).localeCompare(first(b)) || order.indexOf(a.type) - order.indexOf(b.type) || a.id.localeCompare(b.id));
}

const typeWord = (type: string, count: number): string => plural(count, type);

/** A lock's counted gaps in three kinds, each worst first: items that lack a field (by items), fields missing (by
 * records), and lists with no item (by records); and what no record holds, named once. */
export interface Ranked {
  readonly items: { label: string; lacking: number; total: number; records: number; required: boolean }[];
  readonly fields: { label: string; records: number; required: boolean }[];
  readonly lists: { label: string; records: number }[];
  readonly unheld: string[];
}

export function ranked(lock: LockCoverage): Ranked {
  const live = lock.fields.filter((field) => !field.unheld);
  const items = mergeLanguages(
    live.filter((field) => field.items !== undefined && field.items.lacking > 0).sort((a, b) => (b.items?.lacking ?? 0) - (a.items?.lacking ?? 0) || b.records - a.records),
    statLabel,
    sameStat,
  ).map(({ entry, label }) => ({ label, lacking: entry.items?.lacking ?? 0, total: entry.items?.total ?? 0, records: entry.records, required: entry.required }));
  const fields = mergeLanguages(
    live.filter((field) => field.list === undefined && field.records > 0).sort((a, b) => b.records - a.records),
    statLabel,
    sameStat,
  ).map(({ entry, label }) => ({ label, records: entry.records, required: entry.required }));
  const lists = lock.lists
    .filter((list) => !list.unheld && list.records > 0)
    .sort((a, b) => b.records - a.records || a.list.localeCompare(b.list))
    .map((list) => ({ label: list.list, records: list.records }));
  const unheld = mergeLanguages(
    lock.fields.filter((field) => field.unheld),
    statLabel,
    sameStat,
  ).map(({ label }) => label);
  return { items, fields, lists, unheld };
}

/** The record's group in the report: a collection for a product, a brand for a collection. */
function groupOf(record: RecordCoverage): string {
  return (record.type === "product" ? record.collection : record.brand) ?? "(none)";
}

function groupBy<T>(items: readonly T[], keyOf: (item: T) => string): Map<string, T[]> {
  const groups = new Map<string, T[]>();
  for (const item of items) groups.set(keyOf(item), [...(groups.get(keyOf(item)) ?? []), item]);
  return new Map([...groups].sort(([a], [b]) => a.localeCompare(b)));
}

/** The counted gap a group of records most often has, items of a list first, as "field (records)". */
function topGapOf(records: readonly RecordCoverage[]): string {
  const counts = new Map<string, { count: number; rank: number }>();
  for (const record of records) {
    for (const gap of countedGaps(record)) {
      if (gap.kind === "empty") continue;
      const label = gapLabel(gap);
      const entry = counts.get(label) ?? { count: 0, rank: rank(gap) };
      entry.count += 1;
      counts.set(label, entry);
    }
  }
  const best = [...counts].sort((a, b) => a[1].rank - b[1].rank || b[1].count - a[1].count || a[0].localeCompare(b[0]))[0];
  return best ? `${best[0]} (${number(best[1].count)})` : "none";
}

function lockScope(lock: LockCoverage): string {
  return lock.categories === "all" ? "all" : lock.categories.join(", ");
}

const PREFACE = [
  '"Cannot be published": it lacks a field its lock requires.',
  "A list's items are counted per kind where a state sorts them (finishes[not separate] apart from finishes[separate]).",
  "A field no record holds, or no item of a kind holds, is named once and not counted.",
];

/** The summary: per lock, its records, how many cannot be published, its biggest gaps, and one line per maker; then
 * what no lock measures yet. */
export function summaryText(coverage: Coverage, made: Made): string {
  const lines: string[] = [];
  lines.push(`Coverage: what each record lacks of what its page shows (D-091)`);
  lines.push(`${made.day}, records of commit ${made.commit}`);
  lines.push(...PREFACE);
  for (const lock of orderedLocks(coverage)) {
    const records = lock.records;
    const cannot = records.filter((record) => !record.publishable).length;
    const noted = records.filter((record) => record.unknown.length + record.flags.length > 0).length;
    lines.push("");
    lines.push(`${lockScope(lock)} · ${lock.title} (${lock.id})`);
    lines.push(`  ${typeWord(lock.type, records.length)} · ${number(cannot)} cannot be published · ${number(noted)} with notes`);
    const { fields, items, lists, unheld } = ranked(lock);
    if (items.length > 0) {
      lines.push("  items that lack a field (items lacking, in records):");
      for (const entry of items.slice(0, TOP)) lines.push(`    ${entry.label}: ${number(entry.lacking)} of ${number(entry.total)}, in ${number(entry.records)}`);
    }
    if (fields.length > 0) {
      lines.push("  fields missing (records):");
      for (const entry of fields.slice(0, TOP)) lines.push(`    ${entry.required ? "REQUIRED " : ""}${entry.label}: ${number(entry.records)}`);
    }
    if (lists.length > 0) lines.push(`  lists with no item (records): ${lists.slice(0, TOP).map((entry) => `${entry.label} ${number(entry.records)}`).join(", ")}${lists.length > TOP ? ` +${lists.length - TOP}` : ""}`);
    if (unheld.length > 0) lines.push(`  held by no record or item of its kind (${unheld.length}): ${someNames(unheld, TOP)}`);
    const makers = groupBy(records, (record) => record.brand ?? "(none)");
    if (makers.size > 0) lines.push("  by maker:");
    for (const [maker, own] of makers) {
      const blocked = own.filter((record) => !record.publishable).length;
      lines.push(`    ${maker}: ${number(own.length)}, ${number(blocked)} cannot be published; most often: ${topGapOf(own)}`);
    }
  }
  if (coverage.unmeasured.length > 0) {
    lines.push("");
    lines.push("Not measured, no lock yet:");
    for (const [type, entries] of groupBy(coverage.unmeasured, (entry) => entry.type)) {
      lines.push(`  ${type}: ${entries.map((entry) => `${entry.category ?? "no category"} ${number(entry.records)}`).join(", ")}`);
    }
  }
  if (coverage.problems.length > 0) {
    lines.push("");
    lines.push("Could not follow (npm run locks:check says more):");
    for (const problem of coverage.problems) lines.push(`  ${problem}`);
  }
  return lines.join("\n");
}

/** A record's counted gaps in full, in the order of `rank`: every item that lacks a field; the two languages of a
 * text as one line when they lack the same; a list with no item once, with the fields it would give. */
function gapDetails(gaps: readonly Gap[]): string[] {
  const kept = [...gaps].sort(byRank);
  const lines: string[] = [];
  for (const { entry: gap, label } of mergeLanguages(kept.filter((gap) => gap.kind !== "empty"), gapLabel, sameGap)) {
    if (gap.kind === "value") lines.push(`${label}: missing`);
    else {
      const lacking = gap.lacking ?? [];
      const total = gap.total ?? 0;
      lines.push(`${label}: ${number(total - lacking.length)} of ${number(total)} hold it; lacking (${number(lacking.length)}): ${lacking.join(", ")}`);
    }
  }
  for (const [list, own] of groupBy(kept.filter((gap) => gap.kind === "empty"), (gap) => gap.list ?? gap.path)) {
    lines.push(`${list}: no item (so none of ${own.map((gap) => gap.path).join(", ")})`);
  }
  return lines;
}

/** Every gap of each record, item by item, with its notes. */
export function detailText(records: readonly RecordCoverage[]): string {
  const blocks: string[] = [];
  for (const record of records) {
    const lines: string[] = [];
    lines.push(`${record.id} (${record.type}, ${record.category}, ${record.status ?? "no status"}), measured by ${record.lock}`);
    lines.push(`  can be published: ${record.publishable ? "yes" : "no"}`);
    const counted = countedGaps(record);
    const required = counted.filter((gap) => gap.required);
    const other = counted.filter((gap) => !gap.required);
    if (required.length > 0) {
      lines.push("  cannot be published without:");
      for (const line of gapDetails(required)) lines.push(`    ${line}`);
    }
    if (other.length > 0) {
      lines.push("  the page shows less without:");
      for (const line of gapDetails(other)) lines.push(`    ${line}`);
    }
    if (counted.length === 0) lines.push("  lacks nothing its page shows");
    const unheld = mergeLanguages(
      record.gaps.filter((gap) => gap.unheld && gap.kind !== "empty"),
      gapLabel,
      sameGap,
    ).map(({ label }) => label);
    if (unheld.length > 0) lines.push(`  not counted, held by no record or item of its kind: ${[...new Set(unheld)].join(", ")}`);
    lines.push(`  notes: ${plural(record.unknown.length, "unknown")}, ${plural(record.flags.length, "flag")}`);
    for (const note of record.unknown) lines.push(`    unknown: ${note}`);
    for (const note of record.flags) lines.push(`    flag: ${note}`);
    blocks.push(lines.join("\n"));
  }
  return blocks.join("\n\n");
}

function gapShort(gap: Gap): string {
  if (gap.kind === "value") return "missing";
  if (gap.kind === "empty") return `no item in ${gap.list}`;
  return `${number((gap.total ?? 0) - (gap.lacking?.length ?? 0))} of ${number(gap.total ?? 0)} (lacks ${someNames(gap.lacking ?? [])})`;
}

/** The records that lack one field, lock by lock, kind by kind. */
export function fieldText(coverage: Coverage, path: string): string {
  const lines: string[] = [];
  for (const lock of orderedLocks(coverage)) {
    const stats = lock.fields.filter((entry) => entry.path === path);
    if (stats.length === 0) {
      if (lock.states.includes(path)) lines.push(`${lock.id}: ${path} is a state (a boolean or a choice of values), not measured`);
      else if (lock.notes.includes(path)) lines.push(`${lock.id}: ${path} is the record's notes, not measured`);
      continue;
    }
    const lacking = lock.records.filter((record) => countedGaps(record).some((gap) => gap.path === path));
    lines.push(`${lock.id}: ${number(lacking.length)} of ${typeWord(lock.type, lock.records.length)} lack ${path}${stats[0]?.required ? " (required to publish)" : ""}`);
    for (const stat of stats) {
      if (stat.unheld) lines.push(`  ${stat.label}: held by no record or item of its kind, not counted`);
      else if (stat.items && stat.group) lines.push(`  ${stat.label}: ${number(stat.items.lacking)} of ${number(stat.items.total)} items lack it`);
    }
    for (const record of lacking) {
      for (const gap of countedGaps(record).filter((entry) => entry.path === path)) {
        lines.push(`  ${record.id}${gap.group ? ` [${gap.group}]` : ""}: ${gapShort(gap)}; notes ${record.unknown.length + record.flags.length}`);
      }
    }
  }
  if (lines.length === 0) return `No lock lists ${path} among its fields.`;
  return lines.join("\n");
}

function atomsByRecord(atoms: readonly Atom[]): string[] {
  const lines: string[] = [];
  for (const [record, own] of groupBy(atoms, (atom) => atom.record)) {
    for (const [field, ofField] of groupBy(own, atomField)) {
      const items = ofField.flatMap((atom) => (atom.item === undefined ? [] : [atom.item]));
      lines.push(`    ${record} ${field}${items.length > 0 ? `: ${items.includes(NO_ITEMS) ? NO_ITEMS : items.join(", ")}` : ""}`);
    }
  }
  return lines;
}

/** What changed since the earlier commit. */
export function comparisonText(comparison: Comparison): string {
  const lines: string[] = [];
  lines.push(
    `Since ${comparison.ref} (${comparison.commit}): ${plural(comparison.added.length, "record")} added, ${number(comparison.removed.length)} removed; ${plural(comparison.filled.length, "gap")} filled, ${number(comparison.opened.length)} new`,
  );
  if (comparison.added.length > 0) {
    lines.push("  added:");
    for (const record of comparison.added) lines.push(`    ${record.record} (${record.lock}): ${plural(record.gaps, "gap")}`);
  }
  if (comparison.removed.length > 0) {
    lines.push("  removed:");
    for (const record of comparison.removed) lines.push(`    ${record.record} (${record.lock})`);
  }
  if (comparison.filled.length > 0) {
    lines.push("  filled:");
    lines.push(...atomsByRecord(comparison.filled));
  }
  if (comparison.opened.length > 0) {
    lines.push("  new gaps:");
    lines.push(...atomsByRecord(comparison.opened));
  }
  return lines.join("\n");
}

const cell = (value: string): string => value.replaceAll("|", "\\|").replaceAll("\n", " ");
const code = (value: string): string => `\`${value.replaceAll("`", "'")}\``;
/** A file name from an id: lower-case letters, digits and hyphens. */
const fileName = (id: string): string => (id === NO_MAKER ? "no-maker" : id.toLowerCase().replace(/[^a-z0-9-]+/g, "-") || "none");

/** The first line of every written file: when, from which commit, and how to make it again. */
export function stamp(made: Made): string {
  return `> Made on ${made.day} from the records of commit ${made.commit} by \`npm run coverage -- --write\`. It does not update itself: when records change, run that command again, and trust it only as far as its commit is the latest.`;
}

/** The table of a lock's ranked gaps, worst first, and the lines naming what is not counted. */
function lockTable(lock: LockCoverage): string[] {
  const { fields, items, lists, unheld } = ranked(lock);
  const out: string[] = [];
  if (items.length + fields.length > 0) {
    out.push("| Field | Records lacking | Items lacking | Required |", "| --- | ---: | ---: | :---: |");
    for (const entry of items) out.push(`| ${code(entry.label)} | ${number(entry.records)} | ${number(entry.lacking)} of ${number(entry.total)} | ${entry.required ? "yes" : ""} |`);
    for (const entry of fields) out.push(`| ${code(entry.label)} | ${number(entry.records)} |  | ${entry.required ? "yes" : ""} |`);
    out.push("");
  }
  if (lists.length > 0) out.push(`Lists with no item (records): ${lists.map((entry) => `${code(entry.label)} ${number(entry.records)}`).join(", ")}.`, "");
  if (unheld.length > 0) out.push(`Held by no record or item of its kind, so not counted: ${unheld.map(code).join(", ")}.`, "");
  if (lock.states.length > 0) out.push(`States, not measured: ${lock.states.map(code).join(", ")}.`, "");
  return out;
}

/** The rows of one group of records: what each lacks, in the order of `rank`. */
function recordTable(type: string, records: readonly RecordCoverage[]): string[] {
  const head = type === "product" ? "Model" : "Collection";
  const out = [`| ${head} | Publish | Notes | Missing |`, "| --- | :---: | ---: | --- |"];
  for (const record of records) {
    const phrases = gapPhrases(record.gaps);
    out.push(`| ${code(record.id)} | ${record.publishable ? "yes" : "**no**"} | ${record.unknown.length + record.flags.length} | ${cell(phrases.join("; ")) || "nothing"} |`);
  }
  out.push("");
  return out;
}

const NOTES_LINE = "Notes: the count of the record's `unknown[]` and `flags[]`, what the maker does not state or what is in conflict. `npm run coverage -- --product=<id>` prints them with every gap.";

/** The files of docs/coverage/: README.md, the summary; `<category>/README.md`, its locks and its makers; and
 * `<category>/<maker>.md`, what each record of the maker lacks. A maker's file heavier than MAKER_FILE_LIMIT keeps its
 * collections' own rows and sends each collection's products to `<category>/<maker>/<collection>.md`. */
export function markdownFiles(coverage: Coverage, made: Made): Map<string, string> {
  const files = new Map<string, string>();
  const locks = orderedLocks(coverage);
  const categories = new Map<string, LockCoverage[]>();
  for (const lock of locks) {
    const ids = lock.categories === "all" ? [...new Set(lock.records.map((record) => record.category))] : lock.categories;
    for (const id of ids) categories.set(id, [...(categories.get(id) ?? []), lock]);
  }
  const name = (id: string): string => {
    const known = coverage.names[id];
    return known && known !== id ? `${cell(known)} (${code(id)})` : code(id);
  };
  const makerName = (id: string): string => cell(coverage.names[id] ?? id);

  const readme: string[] = [stamp(made), "", "# Coverage: what each record lacks for its page", ""];
  readme.push(
    "Each category's page template is fixed by its lock (`docs/locks/`). For every record a lock draws, this report lists which of the fields its page shows the record lacks (D-091). A record **cannot be published** while it lacks a field of the lock's `publish.requires`; any other missing field means **the page shows less**. A field of a list, such as `finishes[].image`, is counted per item: \"1 of 11\" hold it, and the items that lack it are named.",
    "",
    "Where a state of a list's items sorts them into kinds that carry different fields, each kind is counted apart: `finishes[not separate].image` (the finishes) and `finishes[separate].image` (the articles sold separately). A field no record holds, or no item of a kind holds in any record, is named once and not counted as a gap.",
    "",
    "Not measured: fields that are only a state (`status`, `finishes[].separate`: a boolean or a choice of values), and the record's own notes, `unknown[]` and `flags[]`, which say what the maker does not state; their count stands beside each record.",
    "",
    "## By category",
    "",
    "| Category | Page | Records | Cannot be published | Biggest gaps |",
    "| --- | --- | ---: | ---: | --- |",
  );
  for (const [category, own] of categories) {
    for (const lock of own) {
      const records = lock.records.filter((record) => record.category === category);
      const cannot = records.filter((record) => !record.publishable).length;
      const { fields, items, lists } = ranked(lock);
      const top = [
        ...items.slice(0, 2).map((entry) => `${code(entry.label)} ${number(entry.lacking)} of ${number(entry.total)} items`),
        ...fields.slice(0, 1).map((entry) => `${code(entry.label)} ${number(entry.records)} records`),
        ...lists.slice(0, 1).map((entry) => `no ${code(entry.label)} ${number(entry.records)} records`),
      ].join("; ");
      readme.push(`| [${category}](${category}/README.md) | ${cell(lock.title)} (${code(lock.id)}) | ${number(records.length)} | ${number(cannot)} | ${top || "none"} |`);
    }
  }
  readme.push("", "## Not measured: no lock yet", "", "| Type | Category | Records |", "| --- | --- | ---: |");
  for (const entry of coverage.unmeasured) readme.push(`| ${entry.type} | ${entry.category ?? "no category"} | ${number(entry.records)} |`);
  readme.push(
    "",
    "## Commands",
    "",
    "```",
    "npm run coverage                               the summary",
    "npm run coverage -- --collection=<id>          every gap of a collection and its products, item by item",
    "npm run coverage -- --product=<id>             every gap of one product",
    "npm run coverage -- --field=<path>             which records lack a field",
    "npm run coverage -- --since=origin/main        what changed against another commit's records",
    "npm run coverage -- --json                     the whole result, for a tool or a scraping agent",
    "npm run coverage -- --write                    write this folder again",
    "```",
    "",
  );
  if (coverage.problems.length > 0) {
    readme.push("## Could not follow", "");
    for (const problem of coverage.problems) readme.push(`- ${cell(problem)}`);
    readme.push("");
  }
  files.set("README.md", readme.join("\n"));

  for (const [category, own] of categories) {
    const index: string[] = [stamp(made), "", `# Coverage: ${category}`, "", "[All categories](../README.md)", ""];
    const inCategory = (lock: LockCoverage): RecordCoverage[] => lock.records.filter((record) => record.category === category);
    for (const lock of own) {
      const records = inCategory(lock);
      const cannot = records.filter((record) => !record.publishable).length;
      index.push(`## ${cell(lock.title)} (${code(lock.id)})`, "");
      index.push(`${typeWord(lock.type, records.length)}; ${number(cannot)} cannot be published. Required to publish: ${lock.requires.map(code).join(", ") || "nothing"}.`, "");
      index.push(...lockTable(lock));
    }
    const makers = groupBy(
      own.flatMap((lock) => inCategory(lock)),
      (record) => record.brand ?? NO_MAKER,
    );
    index.push("## By maker", "", "| Maker | Collections | Products | Cannot be published | Most often |", "| --- | ---: | ---: | ---: | --- |");
    for (const [maker, records] of makers) {
      const collections = records.filter((record) => record.type === "collection").length;
      const products = records.filter((record) => record.type === "product").length;
      const blocked = records.filter((record) => !record.publishable).length;
      index.push(`| [${makerName(maker)}](${fileName(maker)}.md) | ${number(collections)} | ${number(products)} | ${number(blocked)} | ${cell(topGapOf(records))} |`);
    }
    index.push("");
    files.set(`${category}/README.md`, index.join("\n"));

    for (const [maker, records] of makers) {
      const head = [stamp(made), "", `# Coverage: ${category}, ${makerName(maker)}`, "", `[${category}](README.md) · [All categories](../README.md)`, ""];
      const sections = (split: boolean): { page: string[]; parts: Map<string, string> } => {
        const page = [...head];
        const parts = new Map<string, string>();
        for (const lock of own) {
          const mine = records.filter((record) => record.lock === lock.id);
          if (mine.length === 0) continue;
          const blocked = mine.filter((record) => !record.publishable).length;
          page.push(`## ${cell(lock.title)}`, "", `${typeWord(lock.type, mine.length)}, ${number(blocked)} cannot be published.`, "");
          if (lock.type !== "product") {
            page.push(...recordTable(lock.type, mine));
            continue;
          }
          for (const [group, members] of groupBy(mine, groupOf)) {
            const blockedHere = members.filter((record) => !record.publishable).length;
            const counts = `${typeWord(lock.type, members.length)}, ${number(blockedHere)} cannot be published`;
            if (!split) {
              page.push(`### ${name(group)}`, "", `${counts}.`, "", ...recordTable(lock.type, members));
              continue;
            }
            page.push(`- [${name(group)}](${fileName(maker)}/${fileName(group)}.md): ${counts}`);
            parts.set(
              `${category}/${fileName(maker)}/${fileName(group)}.md`,
              [
                stamp(made),
                "",
                `# Coverage: ${category}, ${name(group)}`,
                "",
                `[${makerName(maker)}](../${fileName(maker)}.md) · [${category}](../README.md)`,
                "",
                `${counts}.`,
                "",
                ...recordTable(lock.type, members),
                NOTES_LINE,
                "",
              ].join("\n"),
            );
          }
          if (split) page.push("");
        }
        page.push(NOTES_LINE, "");
        return { page, parts };
      };
      let written = sections(false);
      if (Buffer.byteLength(written.page.join("\n")) > MAKER_FILE_LIMIT) written = sections(true);
      files.set(`${category}/${fileName(maker)}.md`, written.page.join("\n"));
      for (const [part, content] of written.parts) files.set(part, content);
    }
  }
  return files;
}
