// The coverage report's views (npm run coverage, D-091): the summary a person reads on a phone, every gap of chosen
// records item by item, the records that lack one field, the comparison with an earlier commit, and the files of
// docs/coverage/. Pure: each function takes the measure and returns text.
import type { Coverage, FieldStat, Gap, LockCoverage, RecordCoverage } from "./measure.ts";
import { NO_ITEMS } from "./since.ts";
import type { Atom, Comparison } from "./since.ts";

/** Where and when a report was made. */
export interface Made {
  /** The day, as a person reads it: "15 December 2026". */
  readonly day: string;
  /** The commit of the records, abbreviated, with " and uncommitted changes" when content/ or the locks differ from it. */
  readonly commit: string;
}

/** How many item names a line shows before "+N". */
const NAMES_SHOWN = 3;
/** How many gaps the summary ranks for each lock. */
const TOP = 5;

const number = (value: number): string => value.toLocaleString("en-US");
const plural = (count: number, one: string, many = `${one}s`): string => `${number(count)} ${count === 1 ? one : many}`;

/** The names, the first few of them and how many more. */
export function someNames(names: readonly string[], shown = NAMES_SHOWN): string {
  if (names.length <= shown) return names.join(", ");
  return `${names.slice(0, shown).join(", ")} +${names.length - shown}`;
}

/** Entries whose paths differ only in a last `.el` and `.en`, and are otherwise the same, as one entry `x.{el,en}`. */
function mergeLanguages<T extends { readonly path: string }>(entries: readonly T[], same: (a: T, b: T) => boolean): { entry: T; label: string }[] {
  const out: { entry: T; label: string }[] = [];
  const used = new Set<number>();
  entries.forEach((entry, index) => {
    if (used.has(index)) return;
    if (entry.path.endsWith(".el")) {
      const base = entry.path.slice(0, -3);
      const pair = entries.findIndex((other, at) => !used.has(at) && at !== index && other.path === `${base}.en` && same(entry, other));
      if (pair !== -1) {
        used.add(pair);
        out.push({ entry, label: `${base}.{el,en}` });
        return;
      }
    }
    out.push({ entry, label: entry.path });
  });
  return out;
}

const sameGap = (a: Gap, b: Gap): boolean => a.kind === b.kind && a.required === b.required && a.total === b.total && (a.lacking ?? []).join("\n") === (b.lacking ?? []).join("\n");
const sameStat = (a: FieldStat, b: FieldStat): boolean => a.records === b.records && a.empty === b.empty && a.items?.total === b.items?.total && a.items?.lacking === b.items?.lacking;

/** The fields of a lock that no record it measures holds: the page omits or derives them everywhere. */
export function neverHeld(lock: LockCoverage): Set<string> {
  if (lock.records.length === 0) return new Set();
  return new Set(lock.fields.filter((field) => field.records === lock.records.length && (field.items === undefined || field.items.lacking === field.items.total)).map((field) => field.path));
}

/** A record's gaps as short phrases: a list with no item once for all its paths, the two languages of a text as one,
 * a field counted per item as "N of M" with the first few items that lack it. Paths in `leave` are left out. */
export function gapPhrases(gaps: readonly Gap[], leave: ReadonlySet<string> = new Set(), names = NAMES_SHOWN): string[] {
  const kept = gaps.filter((gap) => !leave.has(gap.path));
  const phrases: string[] = [];
  const emptyLists = new Map<string, Gap[]>();
  for (const gap of kept) if (gap.kind === "empty") emptyLists.set(gap.list ?? gap.path, [...(emptyLists.get(gap.list ?? gap.path) ?? []), gap]);
  for (const [list, listGaps] of emptyLists) phrases.push(`${listGaps.some((gap) => gap.required) ? "REQUIRED " : ""}no ${list}`);
  for (const { entry: gap, label } of mergeLanguages(kept.filter((gap) => gap.kind !== "empty"), sameGap)) {
    const mark = gap.required ? "REQUIRED " : "";
    if (gap.kind === "value") phrases.push(`${mark}${label}`);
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

const typeWord = (type: string, count: number): string => plural(count, type === "product" ? "product" : type === "collection" ? "collection" : type);

/** The fields of a lock that some records lack and some hold, worst first: records lacking, then items lacking. */
function biggest(lock: LockCoverage, limit: number): { entry: FieldStat; label: string }[] {
  const never = neverHeld(lock);
  const ranked = [...lock.fields].filter((field) => field.records > 0 && !never.has(field.path)).sort((a, b) => b.records - a.records || (b.items?.lacking ?? 0) - (a.items?.lacking ?? 0));
  return mergeLanguages(ranked, sameStat).slice(0, limit);
}

/** A lock's gaps in three kinds, each worst first, leaving out what no record holds: fields missing (by records), items
 * that lack a field (by items), and lists with no item (by records). */
export interface Ranked {
  readonly fields: { label: string; records: number }[];
  readonly items: { label: string; lacking: number; total: number; records: number }[];
  readonly lists: { label: string; records: number }[];
}

export function ranked(lock: LockCoverage): Ranked {
  const never = neverHeld(lock);
  const live = lock.fields.filter((field) => field.records > 0 && !never.has(field.path));
  const fields = mergeLanguages(
    live.filter((field) => field.list === undefined).sort((a, b) => b.records - a.records),
    sameStat,
  ).map(({ entry, label }) => ({ label, records: entry.records }));
  const items = mergeLanguages(
    live.filter((field) => field.items !== undefined && field.items.lacking > 0).sort((a, b) => (b.items?.lacking ?? 0) - (a.items?.lacking ?? 0) || b.records - a.records),
    sameStat,
  ).map(({ entry, label }) => ({ label, lacking: entry.items?.lacking ?? 0, total: entry.items?.total ?? 0, records: entry.records - entry.empty }));
  const empty = new Map<string, number>();
  for (const field of live) if (field.list !== undefined && field.empty > 0) empty.set(field.list, Math.max(empty.get(field.list) ?? 0, field.empty));
  const lists = [...empty].sort((a, b) => b[1] - a[1] || a[0].localeCompare(b[0])).map(([label, records]) => ({ label, records }));
  return { fields, items, lists };
}

/** The record's maker and its group in the report: a collection for a product, a brand for a collection. */
function groupOf(record: RecordCoverage): string {
  return (record.type === "product" ? record.collection : record.brand) ?? "(none)";
}

function groupBy<T>(items: readonly T[], keyOf: (item: T) => string): Map<string, T[]> {
  const groups = new Map<string, T[]>();
  for (const item of items) groups.set(keyOf(item), [...(groups.get(keyOf(item)) ?? []), item]);
  return new Map([...groups].sort(([a], [b]) => a.localeCompare(b)));
}

/** The gap a group of records most often has, among the fields some record holds. */
function topGapOf(records: readonly RecordCoverage[], leave: ReadonlySet<string>): string {
  const counts = new Map<string, number>();
  for (const record of records) for (const gap of record.gaps) if (!leave.has(gap.path) && gap.kind !== "empty") counts.set(gap.path, (counts.get(gap.path) ?? 0) + 1);
  const best = [...counts].sort((a, b) => b[1] - a[1] || a[0].localeCompare(b[0]))[0];
  return best ? `${best[0]} (${number(best[1])})` : "none";
}

function lockScope(lock: LockCoverage): string {
  return lock.categories === "all" ? "all" : lock.categories.join(", ");
}

/** The summary: per lock, its records, how many cannot be published, its biggest gaps, and one line per maker; then
 * what no lock measures yet. */
export function summaryText(coverage: Coverage, made: Made): string {
  const lines: string[] = [];
  lines.push(`Coverage: what each record lacks of what its page shows (D-091)`);
  lines.push(`${made.day}, records of commit ${made.commit}`);
  lines.push(`"Cannot be published": it lacks a field its lock requires.`);
  for (const lock of orderedLocks(coverage)) {
    const records = lock.records;
    const cannot = records.filter((record) => !record.publishable).length;
    const noted = records.filter((record) => record.unknown.length + record.flags.length > 0).length;
    const never = neverHeld(lock);
    lines.push("");
    lines.push(`${lockScope(lock)} · ${lock.title} (${lock.id})`);
    lines.push(`  ${typeWord(lock.type, records.length)} · ${number(cannot)} cannot be published · ${number(noted)} with notes`);
    const { fields, items, lists } = ranked(lock);
    if (items.length > 0) {
      lines.push("  items that lack a field (items lacking, records):");
      for (const entry of items.slice(0, TOP)) lines.push(`    ${entry.label}: ${number(entry.lacking)} of ${number(entry.total)}, in ${number(entry.records)}`);
    }
    if (fields.length > 0) {
      lines.push("  fields missing (records):");
      for (const entry of fields.slice(0, TOP)) lines.push(`    ${entry.label}: ${number(entry.records)}`);
    }
    if (lists.length > 0) lines.push(`  lists with no item (records): ${lists.slice(0, TOP).map((entry) => `${entry.label} ${number(entry.records)}`).join(", ")}${lists.length > TOP ? ` +${lists.length - TOP}` : ""}`);
    if (never.size > 0) {
      const labels = mergeLanguages(lock.fields.filter((field) => never.has(field.path)), sameStat).map((entry) => entry.label);
      lines.push(`  held by no record (${labels.length}): ${someNames(labels, TOP)}`);
    }
    const makers = groupBy(records, (record) => record.brand ?? "(none)");
    if (makers.size > 0) lines.push("  by maker:");
    for (const [maker, own] of makers) {
      const blocked = own.filter((record) => !record.publishable).length;
      lines.push(`    ${maker}: ${number(own.length)}, ${number(blocked)} cannot be published; most often: ${topGapOf(own, never)}`);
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

/** Every gap of each record, item by item, with its notes. */
export function detailText(records: readonly RecordCoverage[]): string {
  const blocks: string[] = [];
  for (const record of records) {
    const lines: string[] = [];
    lines.push(`${record.id} (${record.type}, ${record.category}, ${record.status ?? "no status"}), measured by ${record.lock}`);
    lines.push(`  can be published: ${record.publishable ? "yes" : "no"}`);
    const required = record.gaps.filter((gap) => gap.required);
    const other = record.gaps.filter((gap) => !gap.required);
    if (required.length > 0) {
      lines.push("  cannot be published without:");
      for (const phrase of gapPhrases(required, new Set(), Number.POSITIVE_INFINITY)) lines.push(`    ${phrase.replace(/^REQUIRED /, "")}`);
    }
    if (other.length > 0) {
      lines.push("  the page shows less without:");
      for (const line of gapDetails(other)) lines.push(`    ${line}`);
    }
    if (record.gaps.length === 0) lines.push("  lacks nothing its page shows");
    lines.push(`  notes: ${plural(record.unknown.length, "unknown")}, ${plural(record.flags.length, "flag")}`);
    for (const note of record.unknown) lines.push(`    unknown: ${note}`);
    for (const note of record.flags) lines.push(`    flag: ${note}`);
    blocks.push(lines.join("\n"));
  }
  return blocks.join("\n\n");
}

/** A record's gaps in full: a list with no item once, with the fields it would give; the two languages of a text as
 * one line when they lack the same; every item that lacks a field. */
function gapDetails(gaps: readonly Gap[]): string[] {
  const lines: string[] = [];
  const emptyLists = groupBy(gaps.filter((gap) => gap.kind === "empty"), (gap) => gap.list ?? gap.path);
  for (const [list, own] of emptyLists) lines.push(`${list}: no item (so none of ${own.map((gap) => gap.path).join(", ")})`);
  for (const { entry: gap, label } of mergeLanguages(gaps.filter((gap) => gap.kind !== "empty"), sameGap)) {
    if (gap.kind === "value") lines.push(`${label}: missing`);
    else {
      const lacking = gap.lacking ?? [];
      const total = gap.total ?? 0;
      lines.push(`${label}: ${number(total - lacking.length)} of ${number(total)} hold it; lacking (${number(lacking.length)}): ${lacking.join(", ")}`);
    }
  }
  return lines;
}

/** The records that lack one field, lock by lock. */
export function fieldText(coverage: Coverage, path: string): string {
  const lines: string[] = [];
  for (const lock of orderedLocks(coverage)) {
    const field = lock.fields.find((entry) => entry.path === path);
    if (!field) {
      if (lock.states.includes(path)) lines.push(`${lock.id}: ${path} is a state (a boolean or a choice of values), not measured`);
      else if (lock.notes.includes(path)) lines.push(`${lock.id}: ${path} is the record's notes, not measured`);
      continue;
    }
    const lacking = lock.records.filter((record) => record.gaps.some((gap) => gap.path === path));
    lines.push(`${lock.id}: ${number(lacking.length)} of ${typeWord(lock.type, lock.records.length)} lack ${path}${field.required ? " (required to publish)" : ""}`);
    for (const record of lacking) {
      const gap = record.gaps.find((entry) => entry.path === path) as Gap;
      const what = gap.kind === "value" ? "missing" : gap.kind === "empty" ? `no item in ${gap.list}` : `${number((gap.total ?? 0) - (gap.lacking?.length ?? 0))} of ${number(gap.total ?? 0)} (lacks ${someNames(gap.lacking ?? [])})`;
      lines.push(`  ${record.id}: ${what}; notes ${record.unknown.length + record.flags.length}`);
    }
  }
  if (lines.length === 0) return `No lock lists ${path} among its fields.`;
  return lines.join("\n");
}

function atomsByRecord(atoms: readonly Atom[]): string[] {
  const lines: string[] = [];
  for (const [record, own] of groupBy(atoms, (atom) => atom.record)) {
    for (const [path, ofPath] of groupBy(own, (atom) => atom.path)) {
      const items = ofPath.flatMap((atom) => (atom.item === undefined ? [] : [atom.item]));
      lines.push(`    ${record} ${path}${items.length > 0 ? `: ${items.includes(NO_ITEMS) ? NO_ITEMS : items.join(", ")}` : ""}`);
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

/** The first line of every written file: when, from which commit, and how to make it again. */
export function stamp(made: Made): string {
  return `> Made on ${made.day} from the records of commit ${made.commit} by \`npm run coverage -- --write\`. It does not update itself: when records change, run that command again, and trust it only as far as its commit is the latest.`;
}

/** The files of docs/coverage/: README.md, and one per category a lock measures. */
export function markdownFiles(coverage: Coverage, made: Made): Map<string, string> {
  const files = new Map<string, string>();
  const locks = orderedLocks(coverage);
  const categories = new Map<string, LockCoverage[]>();
  for (const lock of locks) {
    const ids = lock.categories === "all" ? [...new Set(lock.records.map((record) => record.category))] : lock.categories;
    for (const id of ids) categories.set(id, [...(categories.get(id) ?? []), lock]);
  }
  const readme: string[] = [stamp(made), "", "# Coverage: what each record lacks for its page", ""];
  readme.push(
    "Each category's page template is fixed by its lock (`docs/locks/`). For every record a lock draws, this report lists which of the fields its page shows the record lacks (D-091). A record **cannot be published** while it lacks a field of the lock's `publish.requires`; any other missing field means **the page shows less**. A field of a list, such as `finishes[].image`, is counted per item: \"1 of 11\" holds it, and the items that lack it are named.",
    "",
    "Not measured: fields that are only a state (`status`, `finishes[].separate`: a boolean or a choice of values), and the record's own notes, `unknown[]` and `flags[]`, which say what the maker does not state; their count stands beside each record. A field held by no record of a lock is named once, not counted as a gap of every record.",
    "",
    "Which items a field applies to is not in the locks yet: `finishes[].group`, which only an article sold separately carries, counts as missing on every finish.",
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
      readme.push(`| [${category}](${category}.md) | ${cell(lock.title)} (${code(lock.id)}) | ${number(records.length)} | ${number(cannot)} | ${top || "none"} |`);
    }
  }
  readme.push("", "## Not measured: no lock yet", "", "| Type | Category | Records |", "| --- | --- | ---: |");
  for (const entry of coverage.unmeasured) readme.push(`| ${entry.type} | ${entry.category ?? "no category"} | ${number(entry.records)} |`);
  readme.push("", "## Commands", "", "```", "npm run coverage                               this summary", "npm run coverage -- --collection=<id>          every gap of a collection and its products, item by item", "npm run coverage -- --product=<id>             every gap of one product", "npm run coverage -- --field=<path>             which records lack a field", "npm run coverage -- --since=origin/main        what changed against another commit's records", "npm run coverage -- --json                     the whole result, for a tool or a scraping agent", "npm run coverage -- --write                    write this folder again", "```", "");
  if (coverage.problems.length > 0) {
    readme.push("## Could not follow", "");
    for (const problem of coverage.problems) readme.push(`- ${cell(problem)}`);
    readme.push("");
  }
  files.set("README.md", readme.join("\n"));

  for (const [category, own] of categories) {
    const page: string[] = [stamp(made), "", `# Coverage: ${category}`, "", "[All categories](README.md)", ""];
    for (const lock of own) {
      const records = lock.records.filter((record) => record.category === category);
      const never = neverHeld(lock);
      const cannot = records.filter((record) => !record.publishable).length;
      page.push(`## ${cell(lock.title)} (${code(lock.id)})`, "");
      page.push(`${typeWord(lock.type, records.length)}; ${number(cannot)} cannot be published. Required to publish: ${lock.requires.map(code).join(", ") || "nothing"}.`, "");
      const ranked = biggest(lock, Number.POSITIVE_INFINITY);
      if (ranked.length > 0) {
        page.push("| Field | Records lacking | Items lacking | Required |", "| --- | ---: | ---: | :---: |");
        for (const { entry, label } of ranked) {
          const items = entry.items && entry.items.total > 0 ? `${number(entry.items.lacking)} of ${number(entry.items.total)}` : "";
          page.push(`| ${code(label)} | ${number(entry.records)}${entry.empty > 0 ? ` (${number(entry.empty)} with none)` : ""} | ${items} | ${entry.required ? "yes" : ""} |`);
        }
        page.push("");
      }
      if (never.size > 0) {
        const labels = mergeLanguages(lock.fields.filter((field) => never.has(field.path)), sameStat).map((entry) => code(entry.label));
        page.push(`Held by no record, left out of the tables below: ${labels.join(", ")}.`, "");
      }
      if (lock.states.length > 0) page.push(`States, not measured: ${lock.states.map(code).join(", ")}.`, "");
      const head = lock.type === "product" ? "Model" : "Collection";
      for (const [group, members] of groupBy(records, groupOf)) {
        const blocked = members.filter((record) => !record.publishable).length;
        const name = coverage.names[group];
        page.push(`### ${cell(name && name !== group ? `${name}` : group)} (${code(group)})`, "");
        page.push(`${typeWord(lock.type, members.length)}, ${number(blocked)} cannot be published.`, "");
        page.push(`| ${head} | Publish | Notes | Missing |`, "| --- | :---: | ---: | --- |");
        for (const record of members) {
          const phrases = gapPhrases(record.gaps, never);
          page.push(`| ${code(record.id)} | ${record.publishable ? "yes" : "**no**"} | ${record.unknown.length + record.flags.length} | ${cell(phrases.join("; ")) || "nothing"} |`);
        }
        page.push("");
      }
    }
    page.push("Notes: the record's `unknown[]` and `flags[]`, what the maker does not state or what is in conflict. `npm run coverage -- --product=<id>` prints them with every gap.", "");
    files.set(`${category}.md`, page.join("\n"));
  }
  return files;
}
