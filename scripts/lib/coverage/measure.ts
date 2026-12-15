// The coverage report's measure (npm run coverage, D-091): for each record a lock draws, which of the things its page
// shows the record lacks. It is driven by the locks alone: each lock with `records` measures every record of its type
// and categories against its `fields`, and against its `publish.requires` for what stops a record from being published
// (the same test as check 10 of the lock check). It reads the records and the locks through the lock check's
// Repository and follows paths with the lock check's walker (scripts/lib/locks/paths.ts). Nothing here writes.
//
// What is measured, and what is not:
// - A path through a list (`finishes[].image`) or a map (`formats.*[].format`) is measured per item: the record holds
//   it in N of M items, and the items that lack it are named. A list with no item is one gap.
// - Items of one list can be of different kinds. Where the lock lists a state inside a list (`finishes[].separate`, a
//   boolean or an enum of the list's items), the items take more than one value of it, and the kinds differ in what
//   they carry (a field some items of one kind hold and no item of another), the list's fields are counted per kind:
//   `finishes[not separate].image` and `finishes[separate].image` apart.
// - A field no record of the lock holds, or no item of a kind holds in any record, is marked `unheld`: the page omits
//   or derives it everywhere, so it is named once by the report and not counted as a gap of each record. A required
//   field is never marked so.
// - A path whose every field is a state in the schema (a boolean, an enum or a constant, such as `status` or
//   `finishes[].separate`) is not measured: its absence is a state, not missing content.
// - `flags[]` and `unknown[]` are not measured: they are the record's own notes of what its maker does not state or
//   what is in conflict. Their counts stand beside each record. Their free text is not parsed.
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
  /** For `items` of a list whose items are of several kinds: the kind, such as `not separate` or `status: unavailable`. */
  readonly group?: string;
  /** For `items`: how many items (of the kind) the record has. */
  readonly total?: number;
  /** For `items`: the items that lack the field, each by its id, name, code or label, else its place (`#3`). */
  readonly lacking?: readonly string[];
  /** No record of the lock holds the field (for its kind of item): named once by the report, never counted. */
  readonly unheld?: true;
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

/** How one measured path, for one kind of item, fares across a lock's records. */
export interface FieldStat {
  readonly path: string;
  /** The kind of item, for a list whose items are of several kinds. */
  readonly group?: string;
  /** The path as the report prints it, the kind in the list's brackets: `finishes[not separate].image`. */
  readonly label: string;
  /** For a path through a list or a map: that list, such as `finishes[]`. */
  readonly list?: string;
  readonly required: boolean;
  /** Records that lack it: the field, or some items of the kind. A list with no item is counted in the lock's `lists`. */
  readonly records: number;
  /** For a path through a list or a map: the items (of the kind) across all records, and those that lack it. */
  readonly items?: { readonly total: number; readonly lacking: number };
  /** No record holds it (no item of the kind, in any record). */
  readonly unheld: boolean;
}

/** A list of a lock's paths, and the records where it has no item. */
export interface ListStat {
  readonly list: string;
  readonly records: number;
  /** No path through it is held by any record. */
  readonly unheld: boolean;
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
  /** The states that sort a list's items into kinds, as `finishes[].separate`. */
  readonly splits: readonly string[];
  /** The paths of `fields` that are the record's notes: not measured. */
  readonly notes: readonly string[];
  readonly requires: readonly string[];
  readonly records: readonly RecordCoverage[];
  /** One per measured path and kind of item, in the lock's order. */
  readonly fields: readonly FieldStat[];
  readonly lists: readonly ListStat[];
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

/** The path as the report prints it: the kind of item in the list's brackets, `finishes[separate].image`. */
export function shownPath(path: string, list?: string, group?: string): string {
  if (!group || !list || !list.endsWith("[]") || !path.startsWith(list)) return path;
  return `${list.slice(0, -2)}[${group}]${path.slice(list.length)}`;
}

/** An item's name in a report: its id, name, code or label, else its place. */
function itemLabel(item: unknown, place: number): string {
  if (!isObject(item)) return typeof item === "string" && /\S/.test(item) ? item : `#${place + 1}`;
  return text(item.id) ?? text(item.name) ?? text(item.code) ?? text(item.label) ?? `#${place + 1}`;
}

interface Item {
  readonly value: unknown;
  readonly label: string;
}

/** The items of the list or map `container`, each with its label: an item of a map is named by its key. Null when the
 * container is not a list (for a list step) or not a map (for a map step). Labels are made unique by their place. */
function itemsOf(container: unknown, step: Step): Item[] | null {
  let items: Item[];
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

/** The first list or map of a path, as its index in the steps, or -1 for a path of keys only. */
const firstIterator = (steps: readonly Step[]): number => steps.findIndex((step) => step.kind !== "key");

/** The list or map a path is counted by: the path up to its first `[]` or `*`; undefined for a path of keys only. */
function listOf(steps: readonly Step[]): string | undefined {
  const at = firstIterator(steps);
  return at === -1 ? undefined : pathText(steps, at + 1);
}

/** A state that sorts the items of one list into kinds: the list, the item's key, and the name of each value. */
interface Split {
  readonly path: string;
  readonly list: string;
  readonly key: string;
  readonly name: (value: unknown) => string;
}

/** The kind of an item: the names of its values of the list's splits, joined. */
type KindOf = (item: unknown) => string;

/** The states of the lock that are one key of a list's items, and whose items take more than one value of it across
 * the records. A boolean names its values `<key>` and `not <key>`; any other state `<key>: <value>`. */
function splitsOf(states: readonly string[], records: readonly StoredRecord[]): Split[] {
  const splits: Split[] = [];
  for (const path of states) {
    const steps = parsePath(path);
    const at = firstIterator(steps);
    const rest = steps.slice(at + 1);
    const last = rest[0];
    if (at === -1 || steps[at]?.kind !== "list" || rest.length !== 1 || last?.kind !== "key") continue;
    const key = last.name;
    const head = steps.slice(0, at);
    const values = new Set<unknown>();
    let boolean = false;
    for (const record of records) {
      const container = valuesAtSteps(record.data, head)[0];
      if (!Array.isArray(container)) continue;
      for (const item of container) {
        const value = isObject(item) ? item[key] : undefined;
        if (typeof value === "boolean") boolean = true;
        values.add(value === undefined || value === null ? undefined : value);
      }
    }
    const name = boolean
      ? (value: unknown): string => (value === true ? key : `not ${key}`)
      : (value: unknown): string => `${key}: ${value === undefined || value === null ? "none" : String(value)}`;
    if (new Set([...values].map(name)).size > 1) splits.push({ path, list: pathText(steps, at + 1), key, name });
  }
  return splits;
}

/** True when the kinds a split makes differ in what they carry: some field of its list is held by items of one kind
 * and by no item of another. A split that changes nothing (every kind holds the same fields) is not used. */
function divides(split: Split, paths: readonly { steps: Step[] }[], records: readonly StoredRecord[]): boolean {
  for (const { steps } of paths) {
    const at = firstIterator(steps);
    const head = steps.slice(0, at);
    const rest = steps.slice(at + 1);
    const held = new Map<string, boolean>();
    for (const record of records) {
      const container = valuesAtSteps(record.data, head)[0];
      if (!Array.isArray(container)) continue;
      for (const item of container) {
        const kind = split.name(isObject(item) ? item[split.key] : undefined);
        if (!held.get(kind)) held.set(kind, holdsSteps(item, rest));
      }
    }
    const values = new Set(held.values());
    if (values.has(true) && values.has(false)) return true;
  }
  return false;
}

function kindOf(splits: readonly Split[]): KindOf | null {
  if (splits.length === 0) return null;
  return (item) => splits.map((split) => split.name(isObject(item) ? item[split.key] : undefined)).join(", ");
}

interface Measure {
  readonly gaps: Omit<Gap, "required" | "path">[];
  /** Items per kind ("" when the list has no kinds); empty for a path of keys only. */
  readonly counts: Map<string, number>;
  /** The kinds in which at least one item holds the field; "" when a path of keys holds. */
  readonly held: Set<string>;
  readonly empty: boolean;
}

/** Measure one path in one record. A path through a list or a map is measured item by item at its first list or map:
 * the rest of the path must hold within each item; a list with kinds is measured kind by kind. */
function measurePath(record: unknown, steps: readonly Step[], kind: KindOf | null): Measure {
  const list = listOf(steps);
  if (list === undefined) {
    const ok = holdsSteps(record, steps);
    return { gaps: ok ? [] : [{ kind: "value" }], counts: new Map(), held: new Set(ok ? [""] : []), empty: false };
  }
  const at = firstIterator(steps);
  const items = itemsOf(valuesAtSteps(record, steps.slice(0, at))[0], steps[at] as Step);
  if (items === null || items.length === 0) return { gaps: [{ kind: "empty", list }], counts: new Map(), held: new Set(), empty: true };
  const rest = steps.slice(at + 1);
  const byKind = new Map<string, { total: number; lacking: string[] }>();
  const held = new Set<string>();
  for (const item of items) {
    const group = kind ? kind(item.value) : "";
    const entry = byKind.get(group) ?? { total: 0, lacking: [] };
    entry.total += 1;
    if (holdsSteps(item.value, rest)) held.add(group);
    else entry.lacking.push(item.label);
    byKind.set(group, entry);
  }
  const gaps: Omit<Gap, "required" | "path">[] = [];
  for (const [group, entry] of byKind) {
    if (entry.lacking.length > 0) gaps.push({ kind: "items", list, ...(group === "" ? {} : { group }), total: entry.total, lacking: entry.lacking });
  }
  return { gaps, counts: new Map([...byKind].map(([group, entry]) => [group, entry.total])), held, empty: false };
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

interface PlanEntry {
  readonly path: string;
  readonly steps: Step[];
  readonly list?: string;
  readonly kind: KindOf | null;
}

interface StatTotal {
  readonly path: string;
  readonly group: string;
  readonly list?: string;
  records: number;
  total: number;
  lacking: number;
}

const heldKey = (path: string, group: string): string => `${path}\u0000${group}`;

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
    const drawn = [...recordRepo.recordsOf(type).values()]
      .map((record) => ({ record, category: categoryOf(recordRepo, type, record) }))
      .filter(({ category }) => draws(lock, type, category))
      .sort((a, b) => a.record.id.localeCompare(b.record.id));
    const measured: string[] = [];
    const states: string[] = [];
    const notes: string[] = [];
    const parsed: { path: string; steps: Step[] }[] = [];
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
      parsed.push({ path, steps });
    }
    const drawnRecords = drawn.map(({ record }) => record);
    const splits = splitsOf(states, drawnRecords).filter((split) =>
      divides(
        split,
        parsed.filter(({ steps }) => listOf(steps) === split.list),
        drawnRecords,
      ),
    );
    const plan: PlanEntry[] = parsed.map(({ path, steps }) => {
      const list = listOf(steps);
      return { path, steps, ...(list === undefined ? {} : { list }), kind: list === undefined ? null : kindOf(splits.filter((split) => split.list === list)) };
    });

    // First every record is measured, noting which paths (and which kinds of item) some record holds.
    const heldPaths = new Set<string>();
    const heldKinds = new Set<string>();
    const raw: { record: StoredRecord; category: string; measures: Measure[]; failing: Set<string> }[] = [];
    for (const { record, category } of drawn) {
      const measures = plan.map(({ steps, kind }) => measurePath(record.data, steps, kind));
      measures.forEach((measure, index) => {
        const path = (plan[index] as PlanEntry).path;
        if (measure.held.size > 0) heldPaths.add(path);
        for (const group of measure.held) heldKinds.add(heldKey(path, group));
      });
      raw.push({ record, category: category ?? "", measures, failing: new Set(lock.publish.requires.filter((path) => !holds(record.data, path))) });
    }

    // Then each gap is kept, marked unheld where no record could show what fills it, and counted.
    const records: RecordCoverage[] = [];
    const stats = new Map<string, StatTotal>();
    const statOf = (entry: PlanEntry, group: string): StatTotal => {
      const key = heldKey(entry.path, group);
      let stat = stats.get(key);
      if (!stat) {
        stat = { path: entry.path, group, ...(entry.list === undefined ? {} : { list: entry.list }), records: 0, total: 0, lacking: 0 };
        stats.set(key, stat);
      }
      return stat;
    };
    for (const entry of plan) if (entry.list === undefined) statOf(entry, "");
    const emptyLists = new Map<string, Set<string>>();
    for (const { record, category, measures, failing } of raw) {
      const gaps: Gap[] = [];
      plan.forEach((entry, index) => {
        const measure = measures[index] as Measure;
        for (const [group, count] of measure.counts) statOf(entry, group).total += count;
        if (measure.empty && entry.list !== undefined) emptyLists.set(entry.list, (emptyLists.get(entry.list) ?? new Set()).add(record.id));
        for (const gap of measure.gaps) {
          const required = failing.has(entry.path);
          const unheld = !required && (gap.kind === "items" ? !heldKinds.has(heldKey(entry.path, gap.group ?? "")) : !heldPaths.has(entry.path));
          gaps.push({ path: entry.path, required, ...gap, ...(unheld ? { unheld: true as const } : {}) });
          if (gap.kind !== "empty") {
            const stat = statOf(entry, gap.group ?? "");
            stat.records += 1;
            stat.lacking += gap.lacking?.length ?? 0;
          }
        }
      });
      // A required path the lock does not list among its fields is still a gap: it stops publication.
      for (const path of failing) if (!plan.some((entry) => entry.path === path)) gaps.push({ path, required: true, kind: "value" });
      const data = record.data;
      const brand = typeof data.brand === "string" ? data.brand : type === "brand" ? record.id : null;
      const collection = type === "collection" ? record.id : typeof data.collection === "string" ? data.collection : null;
      records.push({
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
      });
    }
    // A list path no record gives an item still gets one line, unheld, so the report can name it.
    for (const entry of plan) if (entry.list !== undefined && ![...stats.values()].some((stat) => stat.path === entry.path)) statOf(entry, "");
    const order = new Map(plan.map((entry, index) => [entry.path, index]));
    const fields: FieldStat[] = [...stats.values()]
      .sort((a, b) => (order.get(a.path) ?? 0) - (order.get(b.path) ?? 0) || a.group.localeCompare(b.group))
      .map((stat) => {
        const required = lock.publish.requires.includes(stat.path);
        const held = stat.list === undefined ? heldPaths.has(stat.path) : heldKinds.has(heldKey(stat.path, stat.group));
        return {
          path: stat.path,
          ...(stat.group === "" ? {} : { group: stat.group }),
          label: shownPath(stat.path, stat.list, stat.group),
          ...(stat.list === undefined ? {} : { list: stat.list }),
          required,
          records: stat.records,
          ...(stat.list === undefined ? {} : { items: { total: stat.total, lacking: stat.lacking } }),
          unheld: !required && !held,
        };
      });
    const listNames = [...new Set(plan.flatMap((entry) => (entry.list === undefined ? [] : [entry.list])))];
    const lists: ListStat[] = listNames.map((list) => ({
      list,
      records: emptyLists.get(list)?.size ?? 0,
      unheld: !plan.some((entry) => entry.list === list && (heldPaths.has(entry.path) || lock.publish.requires.includes(entry.path))),
    }));
    results.push({ id: lock.id, title: lock.title, type, categories, measured, states, splits: splits.map((split) => split.path), notes, requires: lock.publish.requires, records, fields, lists });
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

/** A record's gaps that count: those some record of its lock holds (not `unheld`). */
export function countedGaps(record: RecordCoverage): Gap[] {
  return record.gaps.filter((gap) => !gap.unheld);
}
