// The lock check (npm run locks:check, docs/locks/README.md): reads every docs/locks/*.json under a repository root and
// returns every problem, each tied to the file it concerns and the locks it involves. Eleven checks, in the order of
// docs/locks/README.md: the shape; the categories; the fields; the collect paths; the layout files; every theme file
// that prints records belongs to a lock; no template names a record; a draft's rules; a locked lock's rules and pins;
// published records hold the minimum; one draft at a time. Nothing here writes.
import { checkPagesAndListings } from "./listing.ts";
import { createHash } from "node:crypto";
import { existsSync, readdirSync, readFileSync, statSync } from "node:fs";
import { join, relative } from "node:path";
import { collectProblem, specCategories } from "./contracts.ts";
import type { SpecCategory } from "./contracts.ts";
import { holds, PathSyntaxError, SchemaRefError, unresolved } from "./paths.ts";
import {
  DECISIONS_FILE,
  LockSchema,
  LOCKS_DIR,
  lockDocument,
  lockFile,
  pinnedFiles,
  PLUGIN_DIR,
  RECORD_FOLDERS,
  RECORD_READER,
  THEME_DATA_DIR,
  THEME_DIR,
} from "./shape.ts";
import type { Lock, RecordType } from "./shape.ts";

/** Which check found a problem. The pin passes over `draft` (it is ending the draft), `pins` (it writes them again) and
 * `drafts` (pinning one of two drafts is how they become one). */
export type ProblemKind =
  | "shape"
  | "listing"
  | "categories"
  | "fields"
  | "collect"
  | "layout"
  | "unclaimed"
  | "names"
  | "draft"
  | "locked"
  | "pins"
  | "published"
  | "drafts";

export interface Problem {
  /** The file the problem is in, from the repository's root. */
  readonly file: string;
  readonly message: string;
  readonly kind: ProblemKind;
  /** The ids of the locks it involves; empty for a theme file that belongs to no lock. */
  readonly locks: readonly string[];
}

export interface CheckResult {
  /** The locks whose files have the lock's shape, by file name. */
  readonly locks: readonly Lock[];
  readonly problems: readonly Problem[];
}

/** The SHA-256 of a file's bytes, in lower-case hexadecimal. */
export function sha256(file: string): string {
  return createHash("sha256").update(readFileSync(file)).digest("hex");
}

function isFile(path: string): boolean {
  return existsSync(path) && statSync(path).isFile();
}

function readJson(path: string): unknown {
  try {
    return JSON.parse(readFileSync(path, "utf8"));
  } catch {
    return undefined;
  }
}

/** Every file under `dir` (relative to `root`), as repository paths. */
function filesUnder(root: string, dir: string): string[] {
  const full = join(root, dir);
  if (!existsSync(full)) return [];
  return (readdirSync(full, { recursive: true, withFileTypes: true }) as { name: string; parentPath: string; isFile(): boolean }[])
    .filter((entry) => entry.isFile())
    .map((entry) => relative(root, join(entry.parentPath, entry.name)).split("\\").join("/"))
    .sort();
}

/** A record of content/: its id (the file's name), its file, and its parsed JSON. */
export interface StoredRecord {
  readonly id: string;
  readonly file: string;
  readonly data: Record<string, unknown>;
}

/** The repository the check reads, with the records loaded once and only when a check needs them. The coverage report
 * (scripts/lib/coverage/) reads records and locks through it too. */
export class Repository {
  readonly root: string;
  private readonly records = new Map<RecordType, Map<string, StoredRecord>>();
  private decisions: Set<string> | null = null;
  private schemas = new Map<RecordType, unknown>();

  constructor(root: string) {
    this.root = root;
  }

  path(file: string): string {
    return join(this.root, file);
  }

  has(file: string): boolean {
    return isFile(this.path(file));
  }

  recordsOf(type: RecordType): Map<string, StoredRecord> {
    let found = this.records.get(type);
    if (!found) {
      found = new Map();
      const folder = `content/${RECORD_FOLDERS[type]}`;
      for (const file of filesUnder(this.root, folder)) {
        if (!file.endsWith(".json") || file.slice(folder.length + 1).includes("/")) continue;
        const data = readJson(this.path(file));
        if (typeof data !== "object" || data === null || Array.isArray(data)) continue;
        const id = file.slice(folder.length + 1, -".json".length);
        found.set(id, { id, file, data: data as Record<string, unknown> });
      }
      this.records.set(type, found);
    }
    return found;
  }

  /** The ids of the entries of docs/DECISIONS.md: each heading `## D-NNN · …`. */
  decisionIds(): Set<string> {
    if (!this.decisions) {
      const text = this.has(DECISIONS_FILE) ? readFileSync(this.path(DECISIONS_FILE), "utf8") : "";
      this.decisions = new Set([...text.matchAll(/^## (D-\d{3}) ·/gm)].map((match) => match[1] ?? ""));
    }
    return this.decisions;
  }

  /** schema/<type>.schema.json, or undefined when it is missing or is not JSON. */
  schema(type: RecordType): unknown {
    if (!this.schemas.has(type)) this.schemas.set(type, readJson(this.path(`schema/${type}.schema.json`)));
    return this.schemas.get(type);
  }

  categoryIds(): Set<string> | null {
    const data = readJson(this.path("content/taxonomy/categories.json"));
    if (!Array.isArray(data)) return null;
    return new Set(data.flatMap((entry) => (typeof entry === "object" && entry !== null && typeof entry.id === "string" ? [entry.id as string] : [])));
  }

  specCategories(): SpecCategory[] | null {
    const data = readJson(this.path("scraping/schemas/categories.json"));
    return Array.isArray(data) ? specCategories(data) : null;
  }
}

/** True when the decision has a heading in docs/DECISIONS.md under `root`. */
export function isDecision(root: string, decision: string): boolean {
  return new Repository(root).decisionIds().has(decision);
}

/** The category of a record for a lock: its own `category`; for a product without one, its collection's. */
export function categoryOf(repo: Repository, type: RecordType, record: StoredRecord): string | null {
  if (typeof record.data.category === "string") return record.data.category;
  if (type === "product" && typeof record.data.collection === "string") {
    const collection = repo.recordsOf("collection").get(record.data.collection);
    if (collection && typeof collection.data.category === "string") return collection.data.category;
  }
  return null;
}

/** Read every lock file and check each against its shape (check 1). */
export function readLocks(repo: Repository, problems: Problem[]): Lock[] {
  const locks: Lock[] = [];
  for (const file of filesUnder(repo.root, LOCKS_DIR)) {
    const name = file.slice(LOCKS_DIR.length + 1);
    if (name.includes("/") || !name.endsWith(".json")) continue;
    const id = name.slice(0, -".json".length);
    const add = (message: string): void => void problems.push({ file, message, kind: "shape", locks: [id] });
    const data = readJson(repo.path(file));
    if (data === undefined) {
      add("is not JSON");
      continue;
    }
    const parsed = LockSchema.safeParse(data);
    if (!parsed.success) {
      for (const issue of parsed.error.issues) {
        const where = issue.path.map(String).join(".");
        add(`${where === "" ? "" : `${where}: `}${issue.message}`);
      }
      continue;
    }
    const lock = parsed.data;
    if (lock.id !== id) {
      add(`id is "${lock.id}" and the file is ${name}: the id is the file's name without .json`);
      continue;
    }
    if (!repo.has(lockDocument(id))) add(`${lockDocument(id)} is missing: a lock is its document and its data file (docs/locks/README.md)`);
    if (lock.specification !== null && !repo.has(lock.specification)) add(`specification ${lock.specification} does not exist`);
    locks.push(lock);
  }
  return locks;
}

/** Check 2: the categories exist, no two locks of one record type share one, and a lock with no records reads no field. */
function checkCategories(repo: Repository, locks: readonly Lock[], problems: Problem[]): void {
  const known = repo.categoryIds();
  for (const lock of locks) {
    const add = (message: string): void => void problems.push({ file: lockFile(lock.id), message, kind: "categories", locks: [lock.id] });
    if (lock.records === null) {
      if (lock.fields.length > 0) add("records is null, so fields must be empty: a page that shows no record reads no record field");
      if (lock.publish.requires.length > 0) add("records is null, so publish.requires must be empty");
      continue;
    }
    if (lock.records.categories === "all") continue;
    if (known === null) {
      add("content/taxonomy/categories.json is missing or is not a list");
      continue;
    }
    for (const category of lock.records.categories) {
      if (!known.has(category)) add(`records.categories names ${category}, which content/taxonomy/categories.json does not hold`);
    }
  }
  for (let i = 0; i < locks.length; i += 1) {
    for (let j = i + 1; j < locks.length; j += 1) {
      const a = locks[i] as Lock;
      const b = locks[j] as Lock;
      if (a.records === null || b.records === null || a.records.type !== b.records.type) continue;
      const ac = a.records.categories;
      const bc = b.records.categories;
      const shared = ac === "all" || bc === "all" ? ["all"] : ac.filter((category) => bc.includes(category));
      if (shared.length === 0) continue;
      const what = shared[0] === "all" ? `every ${a.records.type} (one of them takes "all")` : `the ${a.records.type} records of ${shared.join(", ")}`;
      problems.push({
        file: lockFile(b.id),
        message: `${b.id} and ${a.id} both draw ${what}: one record type and category take one layout`,
        kind: "categories",
        locks: [a.id, b.id],
      });
    }
  }
}

/** Check 3: every field and every requirement resolves in the record type's schema. */
function checkFields(repo: Repository, locks: readonly Lock[], problems: Problem[]): void {
  for (const lock of locks) {
    if (lock.records === null) continue;
    const schemaFile = `schema/${lock.records.type}.schema.json`;
    const schema = repo.schema(lock.records.type);
    const add = (message: string): void => void problems.push({ file: lockFile(lock.id), message, kind: "fields", locks: [lock.id] });
    if (schema === undefined) {
      add(`${schemaFile} is missing or is not JSON`);
      continue;
    }
    const entries: [string, string][] = [...lock.fields.map((path): [string, string] => ["fields", path]), ...lock.publish.requires.map((path): [string, string] => ["publish.requires", path])];
    for (const [key, path] of entries) {
      try {
        const why = unresolved(schema, path);
        if (why !== null) add(`${key} "${path}" is not in ${schemaFile}: ${why}`);
      } catch (error) {
        if (error instanceof PathSyntaxError) add(`${key} "${path}" ${error.message}`);
        else if (error instanceof SchemaRefError) add(`${key} "${path}": ${schemaFile}: ${error.message}`);
        else throw error;
      }
    }
  }
}

/** Check 4: every collect entry names a field of its contract. */
function checkCollect(repo: Repository, locks: readonly Lock[], problems: Problem[]): void {
  const needsSpecs = locks.some((lock) => lock.collect.some((entry) => entry.startsWith("specs:")));
  const specs = needsSpecs ? repo.specCategories() : null;
  for (const lock of locks) {
    for (const entry of lock.collect) {
      const why = collectProblem(entry, specs);
      if (why !== null) problems.push({ file: lockFile(lock.id), message: why, kind: "collect", locks: [lock.id] });
    }
  }
}

/** Check 5: the layout files exist, lie in the theme or the plugin outside the pack, and belong to one lock; the slots
 * are records. */
function checkLayout(repo: Repository, locks: readonly Lock[], problems: Problem[]): void {
  const owner = new Map<string, string>();
  for (const lock of locks) {
    const add = (message: string, involved: readonly string[] = [lock.id]): void => void problems.push({ file: lockFile(lock.id), message, kind: "layout", locks: involved });
    for (const file of lock.layout.files) {
      if (!file.startsWith(THEME_DIR) && !file.startsWith(PLUGIN_DIR)) add(`layout.files: ${file} is not in ${THEME_DIR} or ${PLUGIN_DIR}`);
      else if (file.startsWith(THEME_DATA_DIR)) add(`layout.files: ${file} is in the theme's pack (${THEME_DATA_DIR}), a build's output that no family draws with (D-016)`);
      if (!repo.has(file)) add(`layout.files: ${file} does not exist`);
      const other = owner.get(file);
      if (other !== undefined && other !== lock.id) add(`layout.files: ${file} is listed by ${other} too: a file draws one family`, [other, lock.id]);
      else owner.set(file, lock.id);
    }
    if (lock.layout.slots.length > 0) {
      const collections = repo.recordsOf("collection");
      const products = repo.recordsOf("product");
      for (const slot of lock.layout.slots) {
        if (!collections.has(slot) && !products.has(slot)) add(`layout.slots: ${slot} is not the id of a collection or product record in content/`);
      }
    }
  }
}

/** Check 6: every theme file that calls a record reader is listed by some lock. */
function checkUnclaimed(repo: Repository, locks: readonly Lock[], problems: Problem[]): void {
  const claimed = new Set(locks.flatMap((lock) => lock.layout.files));
  for (const file of filesUnder(repo.root, THEME_DIR.slice(0, -1))) {
    if (!file.endsWith(".php") || file.startsWith(THEME_DATA_DIR) || claimed.has(file)) continue;
    if (RECORD_READER.test(readFileSync(repo.path(file), "utf8"))) {
      problems.push({ file, message: "prints records and belongs to no lock: start its family's lock as a draft (docs/locks/README.md)", kind: "unclaimed", locks: [] });
    }
  }
}

/** Check 7: no layout file holds a record's id in quotes, but the lock's slots. */
function checkNames(repo: Repository, locks: readonly Lock[], problems: Problem[]): void {
  if (!locks.some((lock) => lock.layout.files.length > 0)) return;
  const ids = new Set<string>();
  for (const type of ["brand", "collection", "product"] as const) for (const id of repo.recordsOf(type).keys()) ids.add(id);
  for (const lock of locks) {
    const slots = new Set(lock.layout.slots);
    for (const file of lock.layout.files) {
      if (!repo.has(file)) continue;
      const lines = readFileSync(repo.path(file), "utf8").split("\n");
      lines.forEach((line, index) => {
        for (const match of line.matchAll(/(['"])([a-z0-9]+(?:-[a-z0-9]+)*)\1/g)) {
          const id = match[2] ?? "";
          if (ids.has(id) && !slots.has(id)) {
            problems.push({
              file,
              message: `line ${index + 1} names the record ${id}: one template draws the family ${lock.id}, and a difference comes from a field of the record, never from its name (an allowed exception is a slot, docs/locks/README.md)`,
              kind: "names",
              locks: [lock.id],
            });
          }
        }
      });
    }
  }
}

/** Checks 8 and 9: a draft carries no lock's marks; a locked lock carries them all, and its files are as pinned. */
function checkStates(repo: Repository, locks: readonly Lock[], problems: Problem[]): void {
  for (const lock of locks) {
    const file = lockFile(lock.id);
    if (lock.state === "draft") {
      const add = (message: string): void => void problems.push({ file, message, kind: "draft", locks: [lock.id] });
      if (lock.version !== 0) add("is a draft, so its version is 0");
      if (lock.lockedOn !== null) add("is a draft, so lockedOn is null");
      if (lock.decision !== null) add("is a draft, so decision is null");
      if (Object.keys(lock.pins).length > 0) add("is a draft and has pins: only npm run locks:pin writes pins");
      if (lock.history.length > 0) add("is a draft and has history: only npm run locks:pin writes history");
      continue;
    }
    const add = (message: string, kind: ProblemKind = "locked"): void => void problems.push({ file, message, kind, locks: [lock.id] });
    if (lock.version < 1) add("is locked, so its version is 1 or more");
    if (lock.lockedOn === null) add("is locked, so lockedOn holds the day of its first pin");
    if (lock.decision === null) add("is locked, so decision names the entry of docs/DECISIONS.md behind its latest pin");
    else if (!repo.decisionIds().has(lock.decision)) add(`decision ${lock.decision} is not a heading of ${DECISIONS_FILE} ("## ${lock.decision} · …")`);
    const numbered = lock.history.every((entry, index) => entry.version === index + 1);
    if (lock.history.length !== lock.version || !numbered) {
      add(`history must hold ${lock.version} entr${lock.version === 1 ? "y" : "ies"} numbered 1 to ${lock.version}, one for each pin; it holds ${lock.history.length}${numbered ? "" : " out of order"}`);
    } else if (lock.history.length > 0 && lock.history[lock.history.length - 1]?.decision !== lock.decision) {
      add(`the last entry of history carries ${lock.history[lock.history.length - 1]?.decision}, and the lock's decision is ${lock.decision}`);
    }
    const expected = pinnedFiles(lock);
    const listed = Object.keys(lock.pins);
    const change = `run npm run locks:pin -- ${lock.id} --decision=D-NNN --note="what changed"`;
    for (const missing of expected.filter((path) => !listed.includes(path))) {
      add(`pins has no entry for ${missing}: a locked lock pins its document, its specification and every layout file; ${change} after the owner's decision`, "pins");
    }
    for (const extra of listed.filter((path) => !expected.includes(path))) {
      add(`pins holds ${extra}, which is not its document, its specification or a layout file; ${change} after the owner's decision`, "pins");
    }
    for (const path of expected.filter((item) => listed.includes(item))) {
      const unchanged = repo.has(path) && sha256(repo.path(path)) === lock.pins[path];
      if (unchanged) continue;
      add(
        `${path} ${repo.has(path) ? "changed" : "was removed"} since ${lock.id} was locked (version ${lock.version}, ${lock.decision}). A locked family changes only by the owner's decision: if he decided, record it in ${DECISIONS_FILE} and run npm run locks:pin -- ${lock.id} --decision=D-NNN --note="what changed"; if not, undo the change.`,
        "pins",
      );
    }
  }
}

/** Check 10: every published record a lock draws holds what the lock requires. */
function checkPublished(repo: Repository, locks: readonly Lock[], problems: Problem[]): void {
  for (const lock of locks) {
    if (lock.records === null || lock.publish.requires.length === 0) continue;
    const { type, categories } = lock.records;
    for (const record of repo.recordsOf(type).values()) {
      if (record.data.status !== "published") continue;
      if (categories !== "all") {
        const category = categoryOf(repo, type, record);
        if (category === null || !categories.includes(category)) continue;
      }
      for (const path of lock.publish.requires) {
        let filled: boolean;
        try {
          filled = holds(record.data, path);
        } catch (error) {
          if (error instanceof PathSyntaxError) continue; // reported by check 3
          throw error;
        }
        if (!filled) {
          problems.push({
            file: record.file,
            message: `is published and ${path} is missing, empty or a [PLACEHOLDER]: the lock ${lock.id} requires it before a record is published`,
            kind: "published",
            locks: [lock.id],
          });
        }
      }
    }
  }
}

/** Check 11: one draft at a time. */
function checkDrafts(locks: readonly Lock[], problems: Problem[]): void {
  const drafts = locks.filter((lock) => lock.state === "draft").map((lock) => lock.id);
  if (drafts.length < 2) return;
  problems.push({
    file: LOCKS_DIR,
    message: `${drafts.length} locks are drafts (${drafts.join(", ")}): a finished family is locked before the next one is merged (docs/page-workflow.md, step 7)`,
    kind: "drafts",
    locks: drafts,
  });
}

/** Every problem of the locks under `root`. */
export function checkLocks(root: string): CheckResult {
  const repo = new Repository(root);
  const problems: Problem[] = [];
  const locks = readLocks(repo, problems);
  checkCategories(repo, locks, problems);
  checkFields(repo, locks, problems);
  checkCollect(repo, locks, problems);
  checkLayout(repo, locks, problems);
  checkUnclaimed(repo, locks, problems);
  checkNames(repo, locks, problems);
  checkStates(repo, locks, problems);
  checkPublished(repo, locks, problems);
  checkDrafts(locks, problems);
  // The pages' performance declarations and the listing mappings (D-103).
  const listing = checkPagesAndListings({
    root,
    locks,
    schema: (type) => repo.schema(type),
    categories: repo.categoryIds() ?? new Set(),
    isDecision: (decision) => isDecision(root, decision),
  });
  for (const problem of listing) {
    problems.push({ file: problem.file, message: problem.message, kind: "listing", locks: locks.filter((lock) => problem.file === lockFile(lock.id)).map((lock) => lock.id) });
  }
  return { locks, problems };
}
