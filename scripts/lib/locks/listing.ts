// What `npm run locks:check` holds a page's performance declaration and a listing's mapping to (D-103,
// docs/rules/performance.md).
//
// A lock may carry two more keys:
//   `page`    what kind of page the family is, what its first HTML holds and what it fetches later, and the tests that
//             stand for it. Its budget is its page type's in the budgets file. Every draft, and every lock pinned on
//             D-103 or later, must carry it; an older lock without it is listed by `pagesToFollowUp()` and is not a
//             problem.
//   `listing` for a family that lists records through the shared listing system: the family's name in the plugin, its
//             category, and the record fields its mapping reads, by record type.
//
// The listing mappings themselves are PHP (web/wp-content/plugins/afoideli-core/inc/listing/families/). They are read
// by running the plugin's own exporter, bin/listing-definitions.php, which needs PHP and no WordPress. Where PHP
// cannot be run the check says so as a problem: a check that could not run is never a pass.
import { execFileSync } from "node:child_process";
import { existsSync, readFileSync } from "node:fs";
import { join } from "node:path";
import { unresolved } from "./paths.ts";
import { DECISION, PLUGIN_DIR, RECORD_TYPES, lockDocument, lockFile, type Lock, type RecordType } from "./shape.ts";

/** The file of budgets, from the repository's root. */
export const BUDGETS_FILE = `${PLUGIN_DIR}config/budgets.json`;
/** The exporter of the listing mappings, from the repository's root. */
export const DEFINITIONS_BIN = `${PLUGIN_DIR}bin/listing-definitions.php`;
/** The folder of the listing mappings, from the repository's root. */
export const FAMILIES_DIR = `${PLUGIN_DIR}inc/listing/families/`;
/** The category of a list that lists the records of every category, such as the brand directory (D-130). */
export const ALL_CATEGORIES = "all";
/** The page types that may name every category (D-130, D-171). */
export const ALL_CATEGORY_TYPES: ReadonlySet<string> = new Set(["list", "brand"]);
/** The decision from which a lock must declare its page. */
export const PAGE_RULE_FROM = 103;
/**
 * The page types whose family has records of its own and may still read the listing tables for its lists: a collection
 * page shows its own record and lists its products from tables the import prepared (D-109). Every other listing has
 * no records of its own.
 */
export const RECORD_PAGE_TYPES: ReadonlySet<string> = new Set(["collection"]);
/** The heading every lock document that declares a page carries: its fourth part. */
export const PAGE_HEADING = /^## 4\. .*(loads|Loading|performance)/im;

export interface ListingProblem {
  readonly file: string;
  readonly message: string;
}

export interface FamilyDefinition {
  readonly family: string;
  readonly category: unknown;
  readonly version: unknown;
  readonly page_type: unknown;
  readonly reads: unknown;
  readonly problems: readonly string[];
}

interface Exported {
  readonly budgets: unknown;
  readonly families: readonly FamilyDefinition[];
}

/** The listing mappings as the plugin's exporter prints them, or the reason they could not be read. */
export function readDefinitions(root: string, also: readonly string[] = []): Exported | string {
  const bin = join(root, DEFINITIONS_BIN);
  if (!existsSync(bin)) return { budgets: null, families: [] };
  try {
    const out = execFileSync("php", [bin, ...also.map((file) => `--also=${file}`)], { encoding: "utf8", stdio: ["ignore", "pipe", "pipe"] });
    return JSON.parse(out) as Exported;
  } catch (error) {
    const reason = error instanceof Error ? error.message.split("\n")[0] : String(error);
    return `the listing mappings could not be read: PHP 8 is needed on this machine to run ${DEFINITIONS_BIN} (${reason}). This check was not run and is not a pass`;
  }
}

function isObject(value: unknown): value is Record<string, unknown> {
  return typeof value === "object" && value !== null && !Array.isArray(value);
}

/** What is wrong with the budgets file. */
export function budgetProblems(root: string, isDecision: (decision: string) => boolean): ListingProblem[] {
  const problems: ListingProblem[] = [];
  const say = (message: string) => problems.push({ file: BUDGETS_FILE, message });
  const path = join(root, BUDGETS_FILE);
  if (!existsSync(path)) return problems;
  let data: unknown;
  try {
    data = JSON.parse(readFileSync(path, "utf8"));
  } catch {
    say("is not JSON");
    return problems;
  }
  if (!isObject(data) || !Number.isInteger(data.version) || !isObject(data.page_types)) {
    say("needs a whole-number `version` and `page_types`");
    return problems;
  }
  for (const [type, budgets] of Object.entries(data.page_types)) {
    if (!isObject(budgets)) {
      say(`page_types.${type} must be a map of budget to number`);
      continue;
    }
    for (const [key, value] of Object.entries(budgets)) {
      if (key === "measured") continue;
      if (!Number.isInteger(value) || (value as number) < 0) say(`page_types.${type}.${key} must be a whole number`);
    }
  }
  for (const [family, exception] of Object.entries(isObject(data.families) ? data.families : {})) {
    if (!isObject(exception) || !isObject(exception.budgets)) {
      say(`families.${family} must hold \`budgets\``);
      continue;
    }
    for (const key of ["reason", "evidence"] as const) {
      if (typeof exception[key] !== "string" || !/\S/.test(exception[key] as string)) say(`families.${family} is an exception to a budget and has no \`${key}\``);
    }
    if (typeof exception.decision !== "string" || !DECISION.test(exception.decision) || !isDecision(exception.decision)) {
      say(`families.${family} is an exception to a budget: its \`decision\` must be the owner's entry of docs/DECISIONS.md that approved it`);
    }
  }
  return problems;
}

function decisionNumber(decision: string | null): number {
  const match = decision === null ? null : /^D-(\d{3})$/.exec(decision);
  return match ? Number(match[1]) : 0;
}

/** The locks that predate the rule and declare no page: to follow up, not a problem. */
export function pagesToFollowUp(locks: readonly Lock[]): string[] {
  return locks.filter((lock) => lock.page === undefined && lock.state === "locked" && decisionNumber(lock.decision) < PAGE_RULE_FROM).map((lock) => lock.id);
}

export interface ListingCheckInput {
  readonly root: string;
  readonly locks: readonly Lock[];
  readonly schema: (type: RecordType) => unknown;
  readonly categories: ReadonlySet<string>;
  readonly isDecision: (decision: string) => boolean;
  readonly definitions?: Exported | string;
}

/** Every problem of the locks' page declarations and of the listing mappings. */
export function checkPagesAndListings(input: ListingCheckInput): ListingProblem[] {
  const { root, locks } = input;
  const problems: ListingProblem[] = [...budgetProblems(root, input.isDecision)];
  let pageTypes: Record<string, unknown> = {};
  try {
    const budgets = JSON.parse(readFileSync(join(root, BUDGETS_FILE), "utf8")) as { page_types?: Record<string, unknown> };
    pageTypes = budgets.page_types ?? {};
  } catch {
    // Reported above when the file exists and is not JSON; a repository without the file has no listing system.
  }

  // The rule binds a repository that has the listing system: its budgets file or the plugin's listing code.
  const bound = existsSync(join(root, BUDGETS_FILE)) || existsSync(join(root, `${PLUGIN_DIR}inc/listing.php`));
  for (const lock of locks) {
    const file = lockFile(lock.id);
    if (lock.page === undefined) {
      if (bound && (lock.state === "draft" || decisionNumber(lock.decision) >= PAGE_RULE_FROM)) {
        problems.push({ file, message: "declares no `page`: every family built or changed from D-103 on names its page type, what its first HTML holds, what it fetches later and its tests (docs/rules/performance.md)" });
      }
      continue;
    }
    if (!isObject(pageTypes[lock.page.type])) {
      problems.push({ file, message: `page.type "${lock.page.type}" has no budget in ${BUDGETS_FILE}` });
    }
    for (const test of lock.page.tests) {
      if (!existsSync(join(root, test))) problems.push({ file, message: `page.tests names ${test}, which does not exist` });
    }
    const document = join(root, lockDocument(lock.id));
    if (existsSync(document) && !PAGE_HEADING.test(readFileSync(document, "utf8"))) {
      problems.push({ file: lockDocument(lock.id), message: 'has no part "## 4. What loads when, and its budgets" (docs/locks/TEMPLATE.md): data read, first HTML and later, missing data, caches, budgets and tests' });
    }
  }

  const exported = input.definitions ?? readDefinitions(root);
  const declaring = locks.filter((lock) => lock.listing !== undefined);
  if (typeof exported === "string") {
    if (declaring.length > 0 || existsSync(join(root, FAMILIES_DIR))) problems.push({ file: DEFINITIONS_BIN, message: exported });
    return problems;
  }
  const byFamily = new Map(exported.families.map((definition) => [definition.family, definition]));
  for (const definition of exported.families) {
    const file = `${FAMILIES_DIR}${definition.family}.php`;
    for (const problem of definition.problems) problems.push({ file, message: `the mapping is not valid: ${problem}` });
    const lock = locks.find((candidate) => candidate.listing?.family === definition.family);
    if (!lock) {
      problems.push({ file, message: `no lock declares the listing family "${definition.family}": add \`listing\` to docs/locks/${definition.family}.json (a draft will do)` });
      continue;
    }
    const lockPath = lockFile(lock.id);
    if (!lock.layout.files.includes(file)) problems.push({ file: lockPath, message: `layout.files must hold the family's mapping, ${file}` });
    if (lock.page && lock.page.type !== definition.page_type) problems.push({ file: lockPath, message: `page.type is "${lock.page.type}" and the mapping's page_type is "${String(definition.page_type)}"` });
    if (lock.listing!.category !== definition.category) problems.push({ file: lockPath, message: `listing.category is "${lock.listing!.category}" and the mapping's is "${String(definition.category)}"` });
    // A list of every category's records names no one category: "all", only for a list (the brand directory, D-130) or a
    // maker's page (the brand profiles, D-171).
    const everyCategory = lock.listing!.category === ALL_CATEGORIES && ALL_CATEGORY_TYPES.has(lock.page?.type ?? "") && lock.page?.type === definition.page_type;
    if (!everyCategory && !input.categories.has(lock.listing!.category)) problems.push({ file: lockPath, message: `listing.category "${lock.listing!.category}" is not a category of content/taxonomy/categories.json` });
    const reads = isObject(definition.reads) ? definition.reads : {};
    for (const type of RECORD_TYPES) {
      const mapped = Array.isArray(reads[type]) ? (reads[type] as unknown[]).map(String).sort() : [];
      const locked = [...(lock.listing!.reads[type] ?? [])].sort();
      if (JSON.stringify(mapped) !== JSON.stringify(locked)) {
        const extra = mapped.filter((path) => !locked.includes(path));
        const gone = locked.filter((path) => !mapped.includes(path));
        problems.push({
          file: lockPath,
          message: `listing.reads.${type} is not what the mapping reads${extra.length ? `; the mapping also reads ${extra.join(", ")}` : ""}${gone.length ? `; the mapping no longer reads ${gone.join(", ")}` : ""}. A mapping changes with its lock`,
        });
      }
      const schema = mapped.length > 0 ? input.schema(type) : undefined;
      for (const path of mapped) {
        let where: string | null;
        try {
          where = schema === undefined ? `schema/${type}.schema.json is missing` : unresolved(schema, path);
        } catch (error) {
          where = error instanceof Error ? error.message : String(error);
        }
        if (where !== null) problems.push({ file, message: `reads ${type}.${path}, which the record schema does not have (${where})` });
      }
    }
  }
  for (const lock of declaring) {
    if (!byFamily.has(lock.listing!.family)) {
      problems.push({ file: lockFile(lock.id), message: `listing.family "${lock.listing!.family}" is not a mapping of ${FAMILIES_DIR}` });
    }
    if (lock.records !== null && !RECORD_PAGE_TYPES.has(lock.page?.type ?? "")) {
      problems.push({ file: lockFile(lock.id), message: "a listing has no records of its own: `records` is null, and what it reads is `listing.reads` (a collection page, whose `page.type` is collection, may have both, D-109)" });
    }
  }
  return problems;
}

/** The categories of the taxonomy that no listing mapping lists yet: for the coverage report, not a problem. */
export function categoriesWithoutListing(categories: readonly string[], definitions: Exported | string): string[] {
  if (typeof definitions === "string") return [];
  const listed = new Set(definitions.families.map((definition) => String(definition.category)));
  return categories.filter((category) => !listed.has(category));
}
