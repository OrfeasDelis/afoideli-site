// npm run locks:check (scripts/locks-check.ts, scripts/lib/locks/check.ts): every lock of docs/locks/ against its shape,
// its categories, the record schema, the collector's contracts, its layout files and their pins, the theme files that
// print records, the names in its templates, and the published records it draws; and one draft at a time. Each test
// builds a small repository (tests/scripts/locks/fixtures.ts), breaks one thing and reads the problem.
import { readFileSync } from "node:fs";
import { join } from "node:path";
import { afterEach, describe, expect, it, vi } from "vitest";
import { checkLocks, sha256 } from "../../../scripts/lib/locks/check.ts";
import type { Problem } from "../../../scripts/lib/locks/check.ts";
import type { Lock } from "../../../scripts/lib/locks/shape.ts";
import { main, ROOT } from "../../../scripts/locks-check.ts";
import { cleanUp, draftLock, READING_TEMPLATE, fullCollection, repository, SPECIFICATION, STYLE, TEMPLATE, THEME, writeLock, writeText } from "./fixtures.ts";

afterEach(() => {
  vi.restoreAllMocks();
  cleanUp();
});

/** A sound locked lock for the repository at `root`: version 1 on D-017, its files pinned as they stand. */
function lockedLock(root: string, overrides: Partial<Lock> = {}): Lock {
  const base = draftLock(overrides);
  const files = [`docs/locks/${base.id}.md`, ...(base.specification ? [base.specification] : []), ...base.layout.files];
  return {
    ...base,
    state: "locked",
    version: 1,
    lockedOn: "2026-12-13",
    decision: "D-017",
    pins: Object.fromEntries(files.map((file) => [file, sha256(join(root, file))])),
    history: [{ version: 1, date: "2026-12-13", decision: "D-017", note: "first lock" }],
    ...overrides,
  };
}

/** The problems of a repository with these locks. */
function problemsOf(root: string, ...locks: (Lock | Record<string, unknown>)[]): Problem[] {
  for (const lock of locks) writeLock(root, lock);
  return [...checkLocks(root).problems];
}

const messages = (problems: readonly Problem[]): string[] => problems.map((problem) => `${problem.file}: ${problem.message}`);

async function run(argv: readonly string[]): Promise<{ code: number; output: string }> {
  const lines: string[] = [];
  vi.spyOn(console, "log").mockImplementation((...parts: unknown[]) => void lines.push(parts.join(" ")));
  vi.spyOn(console, "error").mockImplementation((...parts: unknown[]) => void lines.push(parts.join(" ")));
  const code = main(argv);
  return { code, output: lines.join("\n") };
}

describe("a sound repository", () => {
  it("passes with no lock at all when no theme file prints records", async () => {
    const root = repository();
    expect(checkLocks(root).problems).toEqual([]);
    expect(await run([`--root=${root}`])).toEqual({ code: 0, output: "locks:check: no page family has a lock yet" });
  });

  it("passes a sound draft and says it is a draft", async () => {
    const root = repository();
    expect(problemsOf(root, draftLock())).toEqual([]);
    expect(await run([`--root=${root}`])).toEqual({
      code: 0,
      output: "locks:check: tile-collection is a draft: it is locked when its pull request is merged\nlocks:check: 1 lock(s), no problems",
    });
  });

  it("passes a sound locked lock and says what it pins", async () => {
    const root = repository();
    expect(problemsOf(root, lockedLock(root))).toEqual([]);
    expect((await run([`--root=${root}`])).output).toBe("locks:check: tile-collection is locked (version 1, D-017): 4 files pinned\nlocks:check: 1 lock(s), no problems");
  });

  it("passes a lock for a page that shows no record of its own, with no specification", () => {
    const root = repository({ "docs/locks/frame.md": "# Lock: The frame\n" });
    const frame = lockedLock(root, { id: "frame", title: "The frame", specification: null, records: null, layout: { files: [`${THEME}/functions.php`], slots: [] }, fields: [], collect: [], publish: { requires: [] } });
    expect(Object.keys(frame.pins)).toEqual(["docs/locks/frame.md", `${THEME}/functions.php`]);
    expect(problemsOf(root, frame)).toEqual([]);
  });

  it("ignores what is not a lock's data file in docs/locks/", () => {
    const root = repository({ "docs/locks/TEMPLATE.md": "# Lock\n", "docs/locks/notes/x.json": "{}" });
    expect(checkLocks(root)).toEqual({ locks: [], problems: [] });
  });

  it("prints each problem with its file, then a count, and exits 1", async () => {
    const root = repository();
    writeLock(root, draftLock({ fields: ["nope"] }));
    const { code, output } = await run([`--root=${root}`]);
    expect(code).toBe(1);
    expect(output).toBe(
      'locks:check: docs/locks/tile-collection.json: fields "nope" is not in schema/collection.schema.json: nope is not a field\nlocks:check: 1 problem(s) in 1 lock(s)',
    );
  });

  it("refuses an unknown argument", async () => {
    expect((await run(["--dir=x"])).code).toBe(1);
  });
});

describe("check 1: the shape", () => {
  it("refuses an unknown key", () => {
    const root = repository();
    expect(messages(problemsOf(root, { ...draftLock(), owner: "me" }))).toEqual([expect.stringMatching(/^docs\/locks\/tile-collection\.json: .*owner/)]);
  });

  it("refuses a missing key, a wrong state and a file that is not JSON", () => {
    const root = repository();
    const { title: _title, ...untitled } = draftLock();
    writeLock(root, { ...untitled, id: "a" }, "a");
    writeLock(root, { ...draftLock(), id: "b", state: "approved" }, "b");
    writeText(root, "docs/locks/c.json", "{");
    const problems = messages(checkLocks(root).problems);
    expect(problems).toContainEqual(expect.stringMatching(/^docs\/locks\/a\.json: title/));
    expect(problems).toContainEqual(expect.stringMatching(/^docs\/locks\/b\.json: state/));
    expect(problems).toContainEqual("docs/locks/c.json: is not JSON");
  });

  it("refuses an id that is not the file's name", () => {
    const root = repository();
    writeLock(root, draftLock(), "tiles");
    expect(messages(checkLocks(root).problems)).toEqual(['docs/locks/tiles.json: id is "tile-collection" and the file is tiles.json: the id is the file\'s name without .json']);
  });

  it("refuses a lock without its document, and a specification that does not exist", () => {
    const root = repository({ "docs/locks/tile-collection.md": undefined });
    expect(messages(problemsOf(root, draftLock({ specification: "docs/design/pages/NOPE.md" })))).toEqual([
      "docs/locks/tile-collection.json: docs/locks/tile-collection.md is missing: a lock is its document and its data file (docs/locks/README.md)",
      "docs/locks/tile-collection.json: specification docs/design/pages/NOPE.md does not exist",
    ]);
  });

  it("refuses a path that climbs out of the repository", () => {
    const root = repository();
    expect(messages(problemsOf(root, draftLock({ specification: "../outside.md" })))).toEqual([expect.stringMatching(/specification: must be a path inside the repository/)]);
  });
});

describe("check 2: the categories", () => {
  it("refuses a category that content/taxonomy/categories.json does not hold", () => {
    const root = repository();
    expect(messages(problemsOf(root, draftLock({ records: { type: "collection", categories: ["tiles", "rugs"] } })))).toEqual([
      "docs/locks/tile-collection.json: records.categories names rugs, which content/taxonomy/categories.json does not hold",
    ]);
  });

  it("refuses two locks of one record type that share a category", () => {
    const root = repository({ "docs/locks/tile-collection-b.md": "# b\n" });
    const problems = problemsOf(root, draftLock(), lockedLock(root, { id: "tile-collection-b", layout: { files: [], slots: [] }, specification: null }));
    expect(problems.filter((problem) => problem.kind === "categories").map((problem) => problem.message)).toEqual([
      "tile-collection and tile-collection-b both draw the collection records of tiles: one record type and category take one layout",
    ]);
  });

  it('counts "all" as every category of its record type, and lets two record types share a category', () => {
    const root = repository({ "docs/locks/everything.md": "# e\n", "docs/locks/tile-product.md": "# p\n" });
    const everything = draftLock({ id: "everything", records: { type: "collection", categories: "all" }, layout: { files: [], slots: [] }, specification: null });
    const product = draftLock({ id: "tile-product", records: { type: "product", categories: ["tiles"] }, layout: { files: [], slots: [] }, specification: null, fields: [], publish: { requires: [] } });
    const problems = problemsOf(root, draftLock(), everything, product).filter((problem) => problem.kind === "categories");
    expect(problems.map((problem) => problem.message)).toEqual(['tile-collection and everything both draw every collection (one of them takes "all"): one record type and category take one layout']);
  });

  it("refuses fields and requirements on a lock that shows no record", () => {
    const root = repository();
    expect(messages(problemsOf(root, draftLock({ records: null, layout: { files: [], slots: [] } })))).toEqual([
      "docs/locks/tile-collection.json: records is null, so fields must be empty: a page that shows no record reads no record field",
      "docs/locks/tile-collection.json: records is null, so publish.requires must be empty",
    ]);
  });
});

describe("check 3: the fields exist", () => {
  it("refuses a field and a requirement that are not in the record schema", () => {
    const root = repository();
    expect(messages(problemsOf(root, draftLock({ fields: ["colours[].nope"], publish: { requires: ["media.hero"] } })))).toEqual([
      'docs/locks/tile-collection.json: fields "colours[].nope" is not in schema/collection.schema.json: colours[].nope is not a field (colours[] is)',
      'docs/locks/tile-collection.json: publish.requires "media.hero" is not in schema/collection.schema.json: media.hero is not a field (media is)',
    ]);
  });

  it("reads the schema of the lock's record type", () => {
    const root = repository();
    const product = draftLock({ records: { type: "product", categories: ["tiles"] }, fields: ["collection", "colours[].swatch"], publish: { requires: [] } });
    expect(messages(problemsOf(root, product))).toEqual([expect.stringContaining('fields "colours[].swatch" is not in schema/product.schema.json')]);
  });

  it("refuses a path out of the syntax and a schema that uses $ref", () => {
    const root = repository({ "schema/collection.schema.json": { type: "object", properties: { name: { $ref: "#/$defs/Name" } } } });
    expect(messages(problemsOf(root, draftLock({ fields: ["name.el", "a..b"], publish: { requires: [] } })))).toEqual([
      expect.stringMatching(/fields "name\.el": schema\/collection\.schema\.json: the schema uses \$ref/),
      expect.stringMatching(/fields "a\.\.b" has a segment "" that is not a key/),
    ]);
  });
});

describe("check 4: the collect paths exist", () => {
  it.each([
    ["collected:collection.nope", /data\/collected\.json: collection\.nope is not a field/],
    ["sidecar:copy.nope", /data\/site\.json: copy\.nope is not a field/],
    ["brand:nope", /<BRAND>\/brand\.json: nope is not a field/],
    ["specs:tiles.nope", /the category tiles of scraping\/schemas\/categories\.json has no spec nope/],
    ["specs:rugs.slipResistance", /scraping\/schemas\/categories\.json has no category rugs/],
    ["photos:hero", /names no known contract/],
  ])("refuses %s", (entry, message) => {
    const root = repository();
    const problems = problemsOf(root, draftLock({ collect: [entry] }));
    expect(problems).toHaveLength(1);
    expect(problems[0]?.kind).toBe("collect");
    expect(problems[0]?.message).toMatch(message);
  });
});

describe("check 5: the layout files", () => {
  it("refuses a file that is missing, outside the theme and the plugin, or in the pack", () => {
    const root = repository({ "lib/x.ts": "export {};\n" });
    const files = [`${THEME}/views/nope.php`, "lib/x.ts", `${THEME}/data/pages/florim-sensiterre.php`];
    expect(messages(problemsOf(root, draftLock({ layout: { files, slots: [] } })).filter((problem) => problem.kind === "layout"))).toEqual([
      `docs/locks/tile-collection.json: layout.files: ${THEME}/views/nope.php does not exist`,
      "docs/locks/tile-collection.json: layout.files: lib/x.ts is not in web/wp-content/themes/afoideli/ or web/wp-content/plugins/afoideli-core/",
      `docs/locks/tile-collection.json: layout.files: ${THEME}/data/pages/florim-sensiterre.php is in the theme's pack (${THEME}/data/), a build's output that no family draws with (D-016)`,
    ]);
  });

  it("accepts a plugin file", () => {
    const root = repository();
    expect(problemsOf(root, draftLock({ layout: { files: [TEMPLATE, "web/wp-content/plugins/afoideli-core/inc/records.php"], slots: [] } }))).toEqual([]);
  });

  it("refuses a file two locks list", () => {
    const root = repository({ "docs/locks/taps-collection.md": "# t\n" });
    const taps = lockedLock(root, { id: "taps-collection", records: { type: "collection", categories: ["taps"] }, specification: null, layout: { files: [STYLE], slots: [] } });
    const problems = problemsOf(root, draftLock(), taps);
    expect(problems.map((problem) => [problem.message, problem.locks])).toEqual([[`layout.files: ${STYLE} is listed by taps-collection too: a file draws one family`, ["taps-collection", "tile-collection"]]]);
  });

  it("refuses a slot that is not a collection or product record", () => {
    const root = repository();
    expect(messages(problemsOf(root, draftLock({ layout: { files: [TEMPLATE], slots: ["florim-sensiterre", "florim-sensiterre-grey", "florim", "nope"] } })))).toEqual([
      "docs/locks/tile-collection.json: layout.slots: florim is not the id of a collection or product record in content/",
      "docs/locks/tile-collection.json: layout.slots: nope is not the id of a collection or product record in content/",
    ]);
  });
});

describe("check 6: every file that prints records belongs to a lock", () => {
  it("refuses a theme file that calls a record reader and no lock lists", () => {
    const root = repository({ [TEMPLATE]: READING_TEMPLATE });
    writeText(root, `${THEME}/views/product.php`, "<?php\n$card = afoideli_card ( $post );\n");
    writeText(root, `${THEME}/inc/single.php`, "<?php\n$r = afoideli_record_for_post();\n");
    expect(messages(checkLocks(root).problems)).toEqual([
      `${THEME}/inc/single.php: prints records and belongs to no lock: start its family's lock as a draft (docs/locks/README.md)`,
      `${THEME}/views/collection.php: prints records and belongs to no lock: start its family's lock as a draft (docs/locks/README.md)`,
      `${THEME}/views/product.php: prints records and belongs to no lock: start its family's lock as a draft (docs/locks/README.md)`,
    ]);
  });

  it("passes a file that a lock lists, the pack, and a local variable named $afoideli_record", () => {
    const root = repository({ [TEMPLATE]: READING_TEMPLATE });
    expect(readFileSync(join(root, THEME, "views/pack-page.php"), "utf8")).toContain("$afoideli_record = afoideli_page();");
    expect(problemsOf(root, draftLock())).toEqual([]);
  });
});

describe("check 7: a template names no record", () => {
  it("refuses a record's id in quotes, with its file and line", () => {
    const root = repository({ [TEMPLATE]: "<?php\n$a = 1;\nif ( 'florim-sensiterre' === $uid ) { $b = \"florim\"; }\n// florim-sensiterre unquoted is prose\n" });
    expect(messages(problemsOf(root, draftLock())).map((line) => line.replace(/: one template.*/, ""))).toEqual([
      `${TEMPLATE}: line 3 names the record florim-sensiterre`,
      `${TEMPLATE}: line 3 names the record florim`,
    ]);
  });

  it("allows the id of a slot", () => {
    const root = repository({ [TEMPLATE]: "<?php\nif ( 'florim-sensiterre' === $uid ) { get_template_part( 'slots/sensiterre' ); }\n" });
    expect(problemsOf(root, draftLock({ layout: { files: [TEMPLATE, STYLE], slots: ["florim-sensiterre"] } }))).toEqual([]);
  });
});

describe("check 8: a draft", () => {
  it("refuses a draft with pins, history, a version, a day or a decision", () => {
    const root = repository();
    const draft = draftLock({ version: 1, lockedOn: "2026-12-13", decision: "D-017", pins: { [STYLE]: sha256(join(root, STYLE)) }, history: [{ version: 1, date: "2026-12-13", decision: "D-017", note: "x" }] });
    expect(problemsOf(root, draft).map((problem) => [problem.kind, problem.message])).toEqual([
      ["draft", "is a draft, so its version is 0"],
      ["draft", "is a draft, so lockedOn is null"],
      ["draft", "is a draft, so decision is null"],
      ["draft", "is a draft and has pins: only npm run locks:pin writes pins"],
      ["draft", "is a draft and has history: only npm run locks:pin writes history"],
    ]);
  });
});

describe("check 9: a locked lock", () => {
  it("refuses a pinned file that changed, and says what to do", () => {
    const root = repository();
    writeLock(root, lockedLock(root));
    writeText(root, STYLE, ".collection { display: flex; }\n");
    expect(messages(checkLocks(root).problems)).toEqual([
      `docs/locks/tile-collection.json: ${STYLE} changed since tile-collection was locked (version 1, D-017). A locked family changes only by the owner's decision: if he decided, record it in docs/DECISIONS.md and run npm run locks:pin -- tile-collection --decision=D-NNN --note="what changed"; if not, undo the change.`,
    ]);
  });

  it("refuses a changed lock document and a changed specification too", () => {
    const root = repository();
    writeLock(root, lockedLock(root));
    writeText(root, "docs/locks/tile-collection.md", "# changed\n");
    writeText(root, SPECIFICATION, "# changed\n");
    expect(checkLocks(root).problems.map((problem) => problem.message.split(" changed since")[0])).toEqual(["docs/locks/tile-collection.md", SPECIFICATION]);
  });

  it("refuses a missing pin and an extra pin", () => {
    const root = repository();
    const lock = lockedLock(root);
    const { [STYLE]: _style, ...pins } = lock.pins;
    expect(problemsOf(root, { ...lock, pins: { ...pins, [`${THEME}/functions.php`]: sha256(join(root, THEME, "functions.php")) } }).map((problem) => problem.message.split(":")[0])).toEqual([
      `pins has no entry for ${STYLE}`,
      `pins holds ${THEME}/functions.php, which is not its document, its specification or a layout file; run npm run locks`,
    ]);
  });

  it("refuses a decision that is not a heading of docs/DECISIONS.md", () => {
    const root = repository();
    const history = [{ version: 1, date: "2026-12-13", decision: "D-099", note: "first lock" }];
    expect(messages(problemsOf(root, lockedLock(root, { decision: "D-099", history })))).toEqual([
      'docs/locks/tile-collection.json: decision D-099 is not a heading of docs/DECISIONS.md ("## D-099 · …")',
    ]);
  });

  it("refuses a history that does not match the version or the decision", () => {
    const root = repository();
    expect(problemsOf(root, lockedLock(root, { version: 2 })).map((problem) => problem.message)).toEqual(["history must hold 2 entries numbered 1 to 2, one for each pin; it holds 1"]);
    const root2 = repository();
    expect(problemsOf(root2, lockedLock(root2, { decision: "D-018" })).map((problem) => problem.message)).toEqual(["the last entry of history carries D-017, and the lock's decision is D-018"]);
    const root3 = repository();
    const history = [{ version: 2, date: "2026-12-13", decision: "D-017", note: "x" }];
    expect(problemsOf(root3, lockedLock(root3, { history })).map((problem) => problem.message)).toEqual(["history must hold 1 entry numbered 1 to 1, one for each pin; it holds 1 out of order"]);
  });

  it("refuses a locked lock with no version, day or decision", () => {
    const root = repository();
    const messagesOf = problemsOf(root, lockedLock(root, { version: 0, lockedOn: null, decision: null, history: [] })).map((problem) => problem.message);
    expect(messagesOf).toEqual([
      "is locked, so its version is 1 or more",
      "is locked, so lockedOn holds the day of its first pin",
      "is locked, so decision names the entry of docs/DECISIONS.md behind its latest pin",
    ]);
  });
});

describe("check 10: published records hold the minimum", () => {
  const published = (changes: Record<string, unknown>): Record<string, unknown> => ({ ...fullCollection("florim-sensiterre"), ...changes });

  it("passes a published record that holds every requirement, and records in review whatever they hold", () => {
    const root = repository({ "content/collections/florim-sensiterre.json": published({}), "content/collections/florim-other.json": { id: "florim-other", status: "review", category: "tiles" } });
    expect(problemsOf(root, draftLock())).toEqual([]);
  });

  it("refuses a published record that misses a requirement, holds a [PLACEHOLDER] or an empty list", () => {
    const root = repository({
      "content/collections/florim-sensiterre.json": published({ media: {} }),
      "content/collections/florim-other.json": { ...published({ name: { el: "[PLACEHOLDER] Όνομα", en: "Name" }, colours: [] }), id: "florim-other" },
    });
    expect(messages(problemsOf(root, draftLock({ publish: { requires: ["name.el", "colours[].swatch", "media.card.alt.el"] } }))).map((line) => line.replace(/ is missing, empty or a \[PLACEHOLDER\].*/, ""))).toEqual([
      "content/collections/florim-other.json: is published and name.el",
      "content/collections/florim-other.json: is published and colours[].swatch",
      "content/collections/florim-sensiterre.json: is published and media.card.alt.el",
    ]);
  });

  it("passes over a published record outside the lock's categories", () => {
    const root = repository({ "content/collections/fantini-acqua.json": { id: "fantini-acqua", status: "published", category: "taps" } });
    expect(problemsOf(root, draftLock())).toEqual([]);
  });

  it("takes a product's category from its collection when it has none of its own", () => {
    const root = repository({ "content/products/florim-sensiterre-grey.json": { id: "florim-sensiterre-grey", status: "published", category: null, collection: "florim-sensiterre", name: "" } });
    const product = draftLock({ records: { type: "product", categories: ["tiles"] }, layout: { files: [], slots: [] }, fields: [], publish: { requires: ["name"] } });
    expect(messages(problemsOf(root, product))).toEqual([expect.stringMatching(/^content\/products\/florim-sensiterre-grey\.json: is published and name is missing/)]);
    const taps = repository({ "content/products/florim-sensiterre-grey.json": { id: "florim-sensiterre-grey", status: "published", category: "taps", collection: "florim-sensiterre", name: "" } });
    expect(problemsOf(taps, product)).toEqual([]);
  });
});

describe("check 11: one draft at a time", () => {
  it("refuses two drafts and names both", () => {
    const root = repository({ "docs/locks/taps-collection.md": "# t\n" });
    const taps = draftLock({ id: "taps-collection", records: { type: "collection", categories: ["taps"] }, layout: { files: [], slots: [] } });
    expect(messages(problemsOf(root, draftLock(), taps))).toEqual([
      "docs/locks: 2 locks are drafts (taps-collection, tile-collection): a finished family is locked before the next one is merged (docs/page-workflow.md, step 7)",
    ]);
  });
});

describe("the repository as it stands", () => {
  it("passes npm run locks:check", async () => {
    const { code, output } = await run([`--root=${ROOT}`]);
    expect(output).toMatch(/^locks:check: /);
    expect(code).toBe(0);
  });
});
