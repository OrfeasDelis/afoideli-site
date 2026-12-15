// The coverage report's comparison with an earlier commit (npm run coverage -- --since=<ref>, D-091): the records of
// content/ at that ref, measured against today's locks, against the records as they stand. It answers what the finish
// collection rule's step 4 calls "against the previous run" without a state file: the previous run is a commit.
// What changed is told in atoms: one per missing field of a record, one per item that lacks a field, one per list with
// no item. A gap filled is an atom of the old records that the new ones no longer have, on a record both hold; a new
// gap is the reverse. A record only one side holds is added or removed.
import { execFileSync } from "node:child_process";
import { mkdtempSync, rmSync } from "node:fs";
import { tmpdir } from "node:os";
import { join } from "node:path";
import { shownPath } from "./measure.ts";
import type { Gap, RecordCoverage } from "./measure.ts";

/** One gap of one record: the field, and the item when the field is counted per item. */
export interface Atom {
  readonly lock: string;
  readonly record: string;
  readonly path: string;
  /** For an item of a list whose items are of several kinds: the path with its kind, `finishes[not separate].image`. */
  readonly field?: string;
  /** The item that lacks the field; `(no items)` when the list has none; absent for a field that is not in a list. */
  readonly item?: string;
}

export interface RecordRef {
  readonly lock: string;
  readonly record: string;
  /** Its gaps, today's for an added record and the old ones for a removed record. */
  readonly gaps: number;
}

export interface Comparison {
  readonly ref: string;
  /** The commit the ref named, abbreviated. */
  readonly commit: string;
  readonly added: readonly RecordRef[];
  readonly removed: readonly RecordRef[];
  readonly filled: readonly Atom[];
  readonly opened: readonly Atom[];
}

export const NO_ITEMS = "(no items)";

/** The atoms of one gap; none for a gap no record could fill (`unheld`), which is never counted. */
export function atomsOf(lock: string, record: string, gap: Gap): Atom[] {
  if (gap.unheld) return [];
  if (gap.kind === "value") return [{ lock, record, path: gap.path }];
  if (gap.kind === "empty") return [{ lock, record, path: gap.path, item: NO_ITEMS }];
  const field = gap.group ? { field: shownPath(gap.path, gap.list, gap.group) } : {};
  return (gap.lacking ?? []).map((item) => ({ lock, record, path: gap.path, ...field, item }));
}

/** The field of an atom as the report prints it. */
export const atomField = (atom: Atom): string => atom.field ?? atom.path;

const key = (atom: Atom): string => [atom.lock, atom.record, atomField(atom), atom.item ?? ""].join("\u0000");
const recordKey = (record: RecordCoverage): string => `${record.lock}\u0000${record.id}`;

function atomCount(record: RecordCoverage): number {
  return record.gaps.reduce((sum, gap) => sum + atomsOf(record.lock, record.id, gap).length, 0);
}

/** What changed from the records `before` to the records `after`. */
export function compare(ref: string, commit: string, before: readonly RecordCoverage[], after: readonly RecordCoverage[]): Comparison {
  const old = new Map(before.map((record) => [recordKey(record), record]));
  const now = new Map(after.map((record) => [recordKey(record), record]));
  const added = after.filter((record) => !old.has(recordKey(record))).map((record) => ({ lock: record.lock, record: record.id, gaps: atomCount(record) }));
  const removed = before.filter((record) => !now.has(recordKey(record))).map((record) => ({ lock: record.lock, record: record.id, gaps: atomCount(record) }));
  const filled: Atom[] = [];
  const opened: Atom[] = [];
  for (const [id, record] of now) {
    const previous = old.get(id);
    if (!previous) continue;
    const was = previous.gaps.flatMap((gap) => atomsOf(previous.lock, previous.id, gap));
    const is = record.gaps.flatMap((gap) => atomsOf(record.lock, record.id, gap));
    const wasKeys = new Set(was.map(key));
    const isKeys = new Set(is.map(key));
    filled.push(...was.filter((atom) => !isKeys.has(key(atom))));
    opened.push(...is.filter((atom) => !wasKeys.has(key(atom))));
  }
  return { ref, commit, added, removed, filled, opened };
}

/** The commit `ref` names in the repository at `root`, abbreviated; throws when it names none. */
export function resolveRef(root: string, ref: string): string {
  try {
    return execFileSync("git", ["-C", root, "rev-parse", "--verify", "--quiet", "--short", `${ref}^{commit}`], { encoding: "utf8", stdio: ["ignore", "pipe", "ignore"] }).trim();
  } catch {
    throw new Error(`${ref} names no commit of this repository (try origin/main after git fetch)`);
  }
}

/** Extract content/ as it stands at `ref` into a new temporary folder, give it to `use`, then remove it. */
export function withRecordsAt<T>(root: string, ref: string, use: (folder: string) => T): T {
  const folder = mkdtempSync(join(tmpdir(), "coverage-since-"));
  try {
    const archive = join(folder, "content.tar");
    execFileSync("git", ["-C", root, "archive", "--format=tar", `--output=${archive}`, ref, "content"], { stdio: ["ignore", "ignore", "pipe"] });
    execFileSync("tar", ["-xf", archive, "-C", folder], { stdio: ["ignore", "ignore", "pipe"] });
    return use(folder);
  } finally {
    rmSync(folder, { recursive: true, force: true });
  }
}
