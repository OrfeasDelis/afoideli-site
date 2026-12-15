// The shape of a lock's data file, docs/locks/<id>.json (docs/locks/README.md, "The data file"), and the fixed places
// the lock check reads. A lock is one finished page family's rules (D-017): what to collect, how the page is laid out,
// how it is published and found. The shape is strict: an unknown key is refused, so a misspelt key never passes as an
// empty one.
import { z } from "zod";

/** Where the locks live, from the repository's root. */
export const LOCKS_DIR = "docs/locks";
/** The decisions file a locked lock's decision must be a heading of. */
export const DECISIONS_FILE = "docs/DECISIONS.md";
/** The two folders whose files may draw a page family. */
export const THEME_DIR = "web/wp-content/themes/afoideli/";
export const PLUGIN_DIR = "web/wp-content/plugins/afoideli-core/";
/** The theme's pack: a build's output, never a family's template (D-016). */
export const THEME_DATA_DIR = `${THEME_DIR}data/`;
/** The plugin's record readers: a theme file that calls one prints records (docs/architecture.md). */
export const RECORD_READER = /\bafoideli_(?:record|record_for_post|card|listing_slice|listing_cards|listing_choices|listing_all_choices|listing_list)\s*\(/;

/** The kinds of page a lock may declare; each has a default in the budgets file. */
export const PAGE_TYPES = ["category", "brand", "search", "list", "collection", "product", "editorial"] as const;

export const RECORD_TYPES = ["brand", "collection", "product", "showroom"] as const;
export type RecordType = (typeof RECORD_TYPES)[number];
/** The folder of content/ that holds each record type. */
export const RECORD_FOLDERS: Readonly<Record<RecordType, string>> = {
  brand: "brands",
  collection: "collections",
  product: "products",
  showroom: "showrooms",
};

const SLUG = /^[a-z0-9]+(?:-[a-z0-9]+)*$/;
const DAY = /^\d{4}-(?:0[1-9]|1[0-2])-(?:0[1-9]|[12]\d|3[01])$/;
export const DECISION = /^D-\d{3}$/;
const SHA256 = /^[0-9a-f]{64}$/;

/** A path inside the repository, written with forward slashes: never absolute, never climbing out with `..`. */
export function isRepoPath(value: string): boolean {
  if (value === "" || value.startsWith("/") || value.includes("\\")) return false;
  return value.split("/").every((part) => part !== "" && part !== "." && part !== "..");
}

const RepoPath = z.string().refine(isRepoPath, { message: "must be a path inside the repository, such as docs/design/pages/X.md" });
const Day = z.string().regex(DAY, "must be a day written YYYY-MM-DD");
const Decision = z.string().regex(DECISION, "must name an entry of docs/DECISIONS.md, such as D-017");

export const LockSchema = z.strictObject({
  id: z.string().regex(SLUG, "must be a slug, such as tile-collection"),
  title: z.string().regex(/\S/, "must not be empty"),
  state: z.enum(["draft", "locked"]),
  version: z.int().min(0),
  lockedOn: Day.nullable(),
  decision: Decision.nullable(),
  specification: RepoPath.nullable(),
  records: z
    .strictObject({
      type: z.enum(RECORD_TYPES),
      categories: z.union([z.literal("all"), z.array(z.string().regex(SLUG, "must be a category id")).min(1)]),
    })
    .nullable(),
  layout: z.strictObject({
    files: z.array(RepoPath),
    slots: z.array(z.string().regex(SLUG, "must be a record id")),
  }),
  fields: z.array(z.string()),
  collect: z.array(z.string()),
  publish: z.strictObject({ requires: z.array(z.string()) }),
  // What kind of page the family is and what it loads when (D-103, docs/rules/performance.md). Its budget is its page
  // type's in the plugin's config/budgets.json. Required of every draft and of every lock pinned on D-103 or later.
  page: z
    .strictObject({
      type: z.enum(PAGE_TYPES),
      initial: z.array(z.string().regex(/\S/, "must say what the first HTML holds")).min(1),
      onDemand: z.array(z.string().regex(/\S/, "must say what is fetched later")),
      tests: z.array(RepoPath).min(1),
    })
    .optional(),
  // A family that lists records through the shared listing system: its mapping's name, its category and the record
  // fields the mapping reads, by record type. The check holds them against the mapping and the record schemas.
  listing: z
    .strictObject({
      family: z.string().regex(SLUG, "must be the mapping's name"),
      category: z.string().regex(SLUG, "must be a category id"),
      reads: z.partialRecord(z.enum(RECORD_TYPES), z.array(z.string())),
    })
    .optional(),
  pins: z.record(RepoPath, z.string().regex(SHA256, "must be a SHA-256 in lower-case hexadecimal")),
  history: z.array(
    z.strictObject({
      version: z.int().min(1),
      date: Day,
      decision: Decision,
      note: z.string().regex(/\S/, "must say what changed"),
    }),
  ),
});

export type Lock = z.output<typeof LockSchema>;

/** The file of a lock, from the repository's root. */
export function lockFile(id: string): string {
  return `${LOCKS_DIR}/${id}.json`;
}

/** The document of a lock, from the repository's root. */
export function lockDocument(id: string): string {
  return `${LOCKS_DIR}/${id}.md`;
}

/** The files a locked lock pins, in the order they are written: its document, its specification, its layout. */
export function pinnedFiles(lock: Lock): string[] {
  const files = [lockDocument(lock.id), ...(lock.specification === null ? [] : [lock.specification]), ...lock.layout.files];
  return [...new Set(files)];
}

/** The text of a lock's file: keys in the shape's order, two-space indent, a final newline. */
export function lockText(lock: Lock): string {
  const ordered: Lock = {
    id: lock.id,
    title: lock.title,
    state: lock.state,
    version: lock.version,
    lockedOn: lock.lockedOn,
    decision: lock.decision,
    specification: lock.specification,
    records: lock.records === null ? null : { type: lock.records.type, categories: lock.records.categories },
    layout: { files: lock.layout.files, slots: lock.layout.slots },
    fields: lock.fields,
    collect: lock.collect,
    publish: { requires: lock.publish.requires },
    ...(lock.page === undefined ? {} : { page: { type: lock.page.type, initial: lock.page.initial, onDemand: lock.page.onDemand, tests: lock.page.tests } }),
    ...(lock.listing === undefined ? {} : { listing: { family: lock.listing.family, category: lock.listing.category, reads: lock.listing.reads } }),
    pins: lock.pins,
    history: lock.history.map((entry) => ({ version: entry.version, date: entry.date, decision: entry.decision, note: entry.note })),
  };
  return `${JSON.stringify(ordered, null, 2)}\n`;
}
