// The coverage report's measure (npm run coverage, D-091): for each record a lock draws, which of the things its page
// shows the record lacks. It is driven by the locks alone: each lock with `records` measures every record of its type
// and categories against its `fields`, and against its `publish.requires` for what stops a record from being published
// (the same test as check 10 of the lock check). It reads the records and the locks through the lock check's
// Repository and follows paths with the lock check's walker (scripts/lib/locks/paths.ts). Nothing here writes.
//
// What is measured, and what is not:
// - A path through a list (`finishes[].image`) or a map (`formats.*[].format`) is measured per item: the record holds
//   it in N of M items, and the items that lack it are named. A list with no item is one gap.
// - A path whose every field is a state in the schema (a boolean, an enum or a constant, such as `status` or
//   `finishes[].separate`) is not measured: its absence is a state, not missing content.
// - `flags[]` and `unknown[]` are not measured: they are the record's own notes of what its maker does not state or
//   what is in conflict. Their counts stand beside each record, so a reader tells "missing and explained" from
//   "missing". Their free text is not parsed.
// - Records of a type and category no lock draws are not measured, and are counted as such.
import { categoryOf, readLocks, Repository } from "../locks/check.ts";
import type { Problem, StoredRecord } from "../locks/check.ts";
import { holds, holdsSteps, isStatePath, parsePath, PathSyntaxError, pathText, SchemaRefError, valuesAtSteps } from "../locks/paths.ts";
import type { Step } from "../locks/paths.ts";
import { RECORD_TYPES } from "../locks/shape.ts";
import type { Lock, RecordType } from "../locks/shape.ts";

/** The record's own notes of known gaps: shown beside it, never measured. */
export const NOTE_PATHS: readonly string[] = ["flags[]", "unknown[]"];

/** One thing a record's page shows that the record lacks. */
export interface Gap {
  readonly path: string;
  /** The lock requires it before the record is published, and the record does not hold it. */
  readonly required: boolean;
  /** `value`: the field is missing or empty. `empty`: the list or map the path runs through has no item. `items`: some
   * of its items lack the field. */
  readonly kind: "value" | "empty" | "items";
  /** For `empty` and `items`: the list or map the path counts, such as `finishes[]`. */
  readonly list?: string;
  /** For `items`: how many items the list has. */
  readonly total?: number;
  /** For `items`: the items that lack the field, each by its id, name, code or label, else its place (`#3`); an item
   * marked `true` on a field (as `separate`) carries that mark in brackets. */
  readonly lacking?: readonly string[];
}

export interface RecordCoverage {
  readonly type: RecordType;
  readonly id: string;
  readonly file: string;
  /** The lock that measures it. */
  readonly lock: string;
  readonly category: string;
  readonly brand: string | null;
  readonly collection: string | null;
  readonly name: string;
  readonly status: string | null;
  /** It holds every path of the lock's `publish.requires`. */
  readonly publishable: boolean;
  readonly unknown: readonly string[];
  readonly flags: readonly string[];
  readonly gaps: readonly Gap[];
}

/** How one measured path fares across a lock's records. */
export interface FieldStat {
  readonly path: string;
  readonly required: boolean;
  /** Records that lack it (in any item, or with no item at all). */
  readonly records: number;
  /** Of those, records where the list it runs through has no item. */
  readonly empty: number;
  /** For a path through a list or a map: that list, such as `finishes[]`. */
  readonly list?: string;
  /** For a path through a list or a map: the items across all records, and those that lack it. */
  readonly items?: { readonly total: number; readonly lacking: number };
}

export interface LockCoverage {
  readonly id: string;
  readonly title: string;
  readonly type: RecordType;
  readonly categories: readonly string[] | "all";
  /** The paths measured, in the lock's order. */
  readonly measured: readonly string[];
  /** The paths of `fields` read as states: not measured. */
  readonly states: readonly string[];
  /** The paths of `fields` that are the record's notes: not measured. */
  readonly notes: readonly string[];
  readonly requires: readonly string[];
  readonly records: readonly RecordCoverage[];
  /** One per measured path, in the lock's order. */
  readonly fields: readonly FieldStat[];
}

/** Records no lock draws, by type and category. */
export interface Unmeasured {
  readonly type: RecordType;
  readonly category: string | null;
  readonly records: number;
}

export interface Coverage {
  readonly locks: readonly LockCoverage[];
  readonly unmeasured: readonly Unmeasured[];
  /** What kept a lock from being read or a path from being followed; the lock check reports the same. */
  readonly problems: readonly string[];
  /** The name of each brand and collection, by id, for the report's headings. */
  readonly names: Readonly<Record<string, string>>;
}

export interface MeasureOptions {
  /** The repository whose locks and schemas are read. */
  readonly root: string;
  /** The folder whose content/ holds the records; `root` by default. The `--since` comparison points it at an older
   * commit's records, measured against today's locks. */
  readonly recordsRoot?: string;
}

function isObject(value: unknown): value is Record<string, unknown> {
  return typeof value === "object" && value !== null && !Array.isArray(value);
}

function text(value: unknown): string | null {
  if (typeof value === "string" && /\S/.test(value)) return value;
  if (isObject(value)) return text(value.en) ?? text(value.el);
  return null;
}

/** An item's name in a report: its id, name, code or label, else its place; with its `true` marks in brackets. */
function itemLabel(item: unknown, place: number): string {
  if (!isObject(item)) return typeof item === "string" && /\S/.test(item) ? item : `#${place + 1}`;
  const name = text(item.id) ?? text(item.name) ?? text(item.code) ?? text(item.label) ?? `#${place + 1}`;
  const marks = Object.entries(item)
    .filter(([, value]) => value === true)
    .map(([key]) => key);
  return marks.length > 0 ? `${name} (${marks.join(", ")})` : name;
}

/** The items of the list or map `container`, each with its label: an item of a map is named by its key. Null when the
 * container is not a list (for a list step) or not a map (for a map step). Labels are made unique by their place. */
function itemsOf(container: unknown, step: Step): { value: unknown; label: string }[] | null {
  let items: { value: unknown; label: string }[];
  if (step.kind === "list") {
    if (!Array.isArray(container)) return null;
    items = container.map((value, place) => ({ value, label: itemLabel(value, place) }));
  } else {
    if (!isObject(container)) return null;
    items = Object.entries(container).map(([key, value]) => ({ value, label: key }));
  }
  const seen = new Map<string, number>();
  for (const item of items) seen.set(item.label, (seen.get(item.label) ?? 0) + 1);
  return items.map((item, place) => ((seen.get(item.label) ?? 0) > 1 ? { ...item, label: `${item.label} #${place + 1}` } : item));
}

/** The list or map a path is counted by: the path up to its first `[]` or `*`; undefined for a path of keys only. */
function listOf(steps: readonly Step[]): string | undefined {
  const at = steps.findIndex((step) => step.kind !== "key");
  return at === -1 ? undefined : pathText(steps, at + 1);
}

interface Measure {
  readonly gap: Omit<Gap, "required" | "path"> | null;
  readonly items?: number;
}

/** Measure one path in one record. A path through a list or a map is measured item by item at its first list or map:
 * the rest of the path must hold within each item. */
function measurePath(record: unknown, steps: readonly Step[]): Measure {
  const list = listOf(steps);
  if (list === undefined) return { gap: holdsSteps(record, steps) ? null : { kind: "value" } };
  const at = steps.findIndex((step) => step.kind !== "key");
  const container = valuesAtSteps(record, steps.slice(0, at))[0];
  const items = itemsOf(container, steps[at] as Step);
  if (items === null || items.length === 0) return { gap: { kind: "empty", list }, items: 0 };
  const rest = steps.slice(at + 1);
  const lacking = items.filter((item) => !holdsSteps(item.value, rest)).map((item) => item.label);
  return { gap: lacking.length > 0 ? { kind: "items", list, total: items.length, lacking } : null, items: items.length };
}

function strings(value: unknown): string[] {
  return Array.isArray(value) ? value.filter((item): item is string => typeof item === "string") : [];
}

/** True when the lock draws records of this type and category. */
function draws(lock: Lock, type: RecordType, category: string | null): boolean {
  if (lock.records === null || lock.records.type !== type) return false;
  if (lock.records.categories === "all") return true;
  return category !== null && lock.records.categories.includes(category);
}

function measureRecord(lock: Lock, plan: readonly { path: string; steps: Step[] }[], record: StoredRecord, category: string): { coverage: RecordCoverage; measures: Measure[] } {
  const data = record.data;
  const measures = plan.map(({ steps }) => measurePath(data, steps));
  const requires = lock.publish.requires;
  const failing = new Set(requires.filter((path) => !holds(data, path)));
  const gaps: Gap[] = [];
  plan.forEach(({ path }, index) => {
    const gap = measures[index]?.gap;
    if (gap) gaps.push({ path, required: failing.has(path), ...gap });
  });
  // A required path the lock does not list among its fields is still a gap: it stops publication.
  for (const path of failing) if (!plan.some((entry) => entry.path === path)) gaps.push({ path, required: true, kind: "value" });
  const type = (lock.records?.type ?? "product") as RecordType;
  const brand = typeof data.brand === "string" ? data.brand : type === "brand" ? record.id : null;
  const collection = type === "collection" ? record.id : typeof data.collection === "string" ? data.collection : null;
  return {
    coverage: {
      type,
      id: record.id,
      file: record.file,
      lock: lock.id,
      category,
      brand,
      collection,
      name: text(data.name) ?? record.id,
      status: typeof data.status === "string" ? data.status : null,
      publishable: failing.size === 0,
      unknown: strings(data.unknown),
      flags: strings(data.flags),
      gaps,
    },
    measures,
  };
}

/** The coverage of every record the locks draw, under `root` (records from `recordsRoot` when given). */
export function measureCoverage(options: MeasureOptions): Coverage {
  const lockRepo = new Repository(options.root);
  const recordRepo = options.recordsRoot === undefined ? lockRepo : new Repository(options.recordsRoot);
  const readProblems: Problem[] = [];
  const locks = readLocks(lockRepo, readProblems).filter((lock) => lock.records !== null);
  const problems = readProblems.map((problem) => `${problem.file}: ${problem.message}`);
  const results: LockCoverage[] = [];
  for (const lock of locks) {
    const { type, categories } = lock.records as NonNullable<Lock["records"]>;
    const schema = lockRepo.schema(type);
    const measured: string[] = [];
    const states: string[] = [];
    const notes: string[] = [];
    const plan: { path: string; steps: Step[] }[] = [];
    for (const path of lock.fields) {
      if (NOTE_PATHS.includes(path)) {
        notes.push(path);
        continue;
      }
      let steps: Step[];
      try {
        steps = parsePath(path);
        if (isStatePath(schema, path)) {
          states.push(path);
          continue;
        }
      } catch (error) {
        // The lock check reports such a path too (its check 3); the report names it and goes on without it.
        if (!(error instanceof PathSyntaxError) && !(error instanceof SchemaRefError)) throw error;
        problems.push(`docs/locks/${lock.id}.json: ${path} cannot be followed: ${error.message}`);
        continue;
      }
      measured.push(path);
      plan.push({ path, steps });
    }
    const records: RecordCoverage[] = [];
    const totals = plan.map(() => ({ records: 0, empty: 0, total: 0, lacking: 0, listed: false }));
    for (const record of recordRepo.recordsOf(type).values()) {
      const category = categoryOf(recordRepo, type, record);
      if (!draws(lock, type, category)) continue;
      const { coverage, measures } = measureRecord(lock, plan, record, category ?? "");
      records.push(coverage);
      measures.forEach((measure, index) => {
        const total = totals[index] as (typeof totals)[number];
        if (measure.items !== undefined) {
          total.listed = true;
          total.total += measure.items;
          if (measure.gap?.kind === "items") total.lacking += measure.gap.lacking?.length ?? 0;
        }
        if (measure.gap) total.records += 1;
        if (measure.gap?.kind === "empty") total.empty += 1;
      });
    }
    records.sort((a, b) => a.id.localeCompare(b.id));
    results.push({
      id: lock.id,
      title: lock.title,
      type,
      categories,
      measured,
      states,
      notes,
      requires: lock.publish.requires,
      records,
      fields: plan.map(({ path, steps }, index) => {
        const total = totals[index] as (typeof totals)[number];
        const list = listOf(steps);
        return {
          path,
          required: lock.publish.requires.includes(path),
          records: total.records,
          empty: total.empty,
          ...(list === undefined ? {} : { list }),
          ...(total.listed ? { items: { total: total.total, lacking: total.lacking } } : {}),
        };
      }),
    });
  }
  const unmeasured = new Map<string, Unmeasured>();
  for (const type of RECORD_TYPES) {
    for (const record of recordRepo.recordsOf(type).values()) {
      const category = categoryOf(recordRepo, type, record);
      if (locks.some((lock) => draws(lock, type, category))) continue;
      const key = `${type}\u0000${category ?? ""}`;
      const entry = unmeasured.get(key);
      unmeasured.set(key, { type, category, records: (entry?.records ?? 0) + 1 });
    }
  }
  const names: Record<string, string> = {};
  for (const type of ["brand", "collection"] as const) for (const record of recordRepo.recordsOf(type).values()) names[record.id] = text(record.data.name) ?? record.id;
  return {
    names,
    locks: results,
    unmeasured: [...unmeasured.values()].sort((a, b) => RECORD_TYPES.indexOf(a.type) - RECORD_TYPES.indexOf(b.type) || (a.category ?? "").localeCompare(b.category ?? "")),
    problems,
  };
}

/** Every record the coverage measures, across its locks. */
export function allRecords(coverage: Coverage): RecordCoverage[] {
  return coverage.locks.flatMap((lock) => lock.records);
}
