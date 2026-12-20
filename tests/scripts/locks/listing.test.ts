// What locks:check holds a page's declaration and a listing's mapping to (scripts/lib/locks/listing.ts, D-103).
import { mkdirSync, mkdtempSync, writeFileSync } from "node:fs";
import { tmpdir } from "node:os";
import { dirname, join } from "node:path";
import { describe, expect, it } from "vitest";
import { BUDGETS_FILE, FAMILIES_DIR, categoriesWithoutListing, checkPagesAndListings, pagesToFollowUp, readDefinitions } from "../../../scripts/lib/locks/listing.ts";
import { LockSchema, type Lock } from "../../../scripts/lib/locks/shape.ts";

const ROOT = join(import.meta.dirname, "..", "..", "..");
const MAPPING = `${FAMILIES_DIR}example-category.php`;

function repo(files: Record<string, string>): string {
  const root = mkdtempSync(join(tmpdir(), "afd-listing-"));
  for (const [file, text] of Object.entries(files)) {
    mkdirSync(dirname(join(root, file)), { recursive: true });
    writeFileSync(join(root, file), text);
  }
  return root;
}

const budgets = (families: unknown = {}): string => JSON.stringify({ version: 1, page_types: { category: { batch: 24, html_bytes: 300000 } }, families });

function lock(change: Partial<Lock> = {}): Lock {
  return LockSchema.parse({
    id: "example-category",
    title: "Example category page",
    state: "draft",
    version: 0,
    lockedOn: null,
    decision: null,
    specification: null,
    records: null,
    layout: { files: [MAPPING], slots: [] },
    fields: [],
    collect: [],
    publish: { requires: [] },
    page: { type: "category", initial: ["one batch of each list"], onDemand: ["the rest of a list"], tests: ["tests/example.test.php"] },
    listing: { family: "example-category", category: "radiators", reads: { product: ["name"] } },
    pins: {},
    history: [],
    ...change,
  });
}

const definition = { family: "example-category", category: "radiators", version: 1, page_type: "category", reads: { product: ["name"] }, problems: [] as string[] };
const schema = { type: "object", properties: { name: { type: "string" } } };

function problems(locks: Lock[], definitions: unknown = { budgets: null, families: [definition] }, files: Record<string, string> = {}): string[] {
  const root = repo({
    [BUDGETS_FILE]: budgets(),
    "tests/example.test.php": "<?php",
    "docs/locks/example-category.md": "# Lock\n\n## 4. What loads when, and its budgets\n",
    ...files,
  });
  return checkPagesAndListings({
    root,
    locks,
    schema: () => schema,
    categories: new Set(["radiators"]),
    isDecision: (decision) => decision === "D-103",
    definitions: definitions as never,
  }).map((problem) => problem.message);
}

describe("a page declares how it loads", () => {
  it("passes a draft that declares its page, its tests and its part 4", () => {
    expect(problems([lock()])).toEqual([]);
  });

  it("fails a draft without `page`", () => {
    expect(problems([lock({ page: undefined, listing: undefined })], { budgets: null, families: [] }).join(" ")).toMatch(/declares no `page`/);
  });

  it("fails a lock pinned on D-103 or later without `page`, and lists an older one to follow up", () => {
    const pinned = { state: "locked" as const, version: 1, lockedOn: "2026-12-15", page: undefined, listing: undefined };
    expect(problems([lock({ ...pinned, decision: "D-105" })], { budgets: null, families: [] }).join(" ")).toMatch(/declares no `page`/);
    expect(problems([lock({ ...pinned, decision: "D-099" })], { budgets: null, families: [] })).toEqual([]);
    expect(pagesToFollowUp([lock({ ...pinned, decision: "D-099" })])).toEqual(["example-category"]);
  });

  it("fails a test file that does not exist and a document without its part 4", () => {
    const found = problems([lock()], undefined, { "docs/locks/example-category.md": "# Lock\n" });
    expect(found.join(" ")).toMatch(/has no part "## 4\./);
    const base = lock();
    const missing = problems([lock({ page: { ...base.page!, tests: ["tests/none.test.php"] } })]);
    expect(missing.join(" ")).toMatch(/tests\/none\.test\.php, which does not exist/);
  });
});

describe("a listing's mapping is its lock's", () => {
  it("fails a mapping that no lock declares", () => {
    expect(problems([lock({ listing: undefined })]).join(" ")).toMatch(/no lock declares the listing family/);
  });

  it("fails a deliberately broken mapping", () => {
    const broken = { ...definition, problems: ["project: a function"] };
    expect(problems([lock()], { budgets: null, families: [broken] }).join(" ")).toMatch(/the mapping is not valid: project: a function/);
  });

  it("fails a mapping that reads a field its lock does not list", () => {
    const more = { ...definition, reads: { product: ["name", "slug"] } };
    expect(problems([lock()], { budgets: null, families: [more] }).join(" ")).toMatch(/the mapping also reads slug/);
  });

  it("fails a mapping that reads a field the record schema does not have", () => {
    const wrong = { ...definition, reads: { product: ["colour"] } };
    const base = lock();
    expect(problems([lock({ listing: { ...base.listing!, reads: { product: ["colour"] } } })], { budgets: null, families: [wrong] }).join(" ")).toMatch(/reads product\.colour, which the record schema does not have/);
  });

  it("fails a mapping outside its lock's layout files, another category, or a lock with records of its own", () => {
    expect(problems([lock({ layout: { files: [], slots: [] } })]).join(" ")).toMatch(/layout\.files must hold the family's mapping/);
    const base = lock();
    expect(problems([lock({ listing: { ...base.listing!, category: "tiles" } })]).join(" ")).toMatch(/listing\.category is "tiles"/);
    expect(problems([lock({ records: { type: "product", categories: ["radiators"] } })]).join(" ")).toMatch(/a listing has no records of its own/);
  });

  it("lets a collection page have records of its own and list its products from the tables (D-109)", () => {
    const base = lock();
    const page = { ...base.page!, type: "collection" as const };
    const collection = { ...definition, page_type: "collection" };
    const found = problems([lock({ records: { type: "collection", categories: ["radiators"] }, page })], { budgets: null, families: [collection] });
    expect(found.join(" ")).not.toMatch(/a listing has no records of its own/);
  });

  it("lets a list or a maker\'s page name every category as \"all\", and nothing else (D-130, D-171)", () => {
    const base = lock();
    const all = { ...base.listing!, category: "all" };
    const list = { ...base.page!, type: "list" as const };
    const category = (found: string[]) => found.filter((message) => /is not a category of content\/taxonomy/.test(message));
    expect(category(problems([lock({ listing: all, page: list })], { budgets: null, families: [{ ...definition, category: "all", page_type: "list" }] }))).toEqual([]);
    expect(category(problems([lock({ listing: all })], { budgets: null, families: [{ ...definition, category: "all" }] }))).toHaveLength(1);
    const brand = { ...base.page!, type: "brand" as const };
    expect(category(problems([lock({ listing: all, page: brand })], { budgets: null, families: [{ ...definition, category: "all", page_type: "brand" }] }))).toEqual([]);
  });

  it("says so, as a problem, when PHP cannot read the mappings", () => {
    expect(problems([lock()], "the listing mappings could not be read: no PHP").join(" ")).toMatch(/could not be read/);
  });

  it("names the categories no mapping lists yet", () => {
    expect(categoriesWithoutListing(["radiators", "tiles"], { budgets: null, families: [definition] } as never)).toEqual(["tiles"]);
  });
});

describe("the budgets file", () => {
  it("fails an exception without a reason, evidence and the owner's decision", () => {
    const found = problems([lock()], undefined, { [BUDGETS_FILE]: budgets({ "example-category": { budgets: { html_bytes: 900000 } } }) }).join(" ");
    expect(found).toMatch(/has no `reason`/);
    expect(found).toMatch(/has no `evidence`/);
    expect(found).toMatch(/its `decision` must be the owner's entry/);
  });

  it("passes an exception that carries them", () => {
    const exception = { "example-category": { budgets: { html_bytes: 400000 }, reason: "a taller card", evidence: "docs/perf/example.md", decision: "D-103" } };
    expect(problems([lock()], undefined, { [BUDGETS_FILE]: budgets(exception) })).toEqual([]);
  });
});

describe("the repository's own mappings", () => {
  it("are read by the plugin's exporter and are valid", () => {
    const exported = readDefinitions(ROOT);
    expect(typeof exported).toBe("object");
    if (typeof exported === "object") {
      for (const family of exported.families) expect(family.problems).toEqual([]);
    }
  });

  it("the starter mapping is valid, and a copy of it with its project function removed is not", () => {
    const starter = join(ROOT, "web/wp-content/plugins/afoideli-core/inc/listing/starter-family.php.example");
    const good = readDefinitions(ROOT, [starter]);
    expect(typeof good === "object" && good.families.find((family) => family.family === "example-category")?.problems).toEqual([]);
    const brokenFile = join(mkdtempSync(join(tmpdir(), "afd-broken-")), "broken.php");
    writeFileSync(brokenFile, "<?php\nreturn array( 'family' => 'broken-category', 'version' => 1, 'page_type' => 'category', 'kinds' => array( 'product' => 'product' ), 'reads' => array( 'product' => array( 'name' ) ), 'rank' => 'strval' );\n");
    const broken = readDefinitions(ROOT, [brokenFile]);
    expect(typeof broken === "object" && broken.families.find((family) => family.family === "broken-category")?.problems).toContain("project: a function");
  });
});
