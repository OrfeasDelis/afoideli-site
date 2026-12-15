// npm run coverage (scripts/coverage.ts, scripts/lib/coverage/): what each record a lock draws lacks of what its page
// shows (D-091). Each test builds a small repository with the lock check's fixtures (tests/scripts/locks/fixtures.ts),
// writes a lock and a few records, and reads the measure, a view or the written report.
import { execFileSync } from "node:child_process";
import { existsSync, readFileSync } from "node:fs";
import { join } from "node:path";
import { afterEach, describe, expect, it, vi } from "vitest";
import { measureCoverage } from "../../scripts/lib/coverage/measure.ts";
import type { RecordCoverage } from "../../scripts/lib/coverage/measure.ts";
import { compare } from "../../scripts/lib/coverage/since.ts";
import { main } from "../../scripts/coverage.ts";
import type { Lock } from "../../scripts/lib/locks/shape.ts";
import { cleanUp, draftLock, fullCollection, repository, writeLock, writeText } from "./locks/fixtures.ts";

afterEach(() => {
  vi.restoreAllMocks();
  cleanUp();
});

const MADE = { day: "15 December 2026", commit: "abc1234" };

const text = { type: "string" };
const l10n = { type: "object", properties: { el: text, en: text } };

/** A product schema with finishes, each with an optional picture and a state. */
const PRODUCT_SCHEMA = {
  type: "object",
  properties: {
    id: text,
    status: { type: "string", enum: ["placeholder", "review", "published"] },
    category: { type: ["string", "null"] },
    collection: text,
    brand: text,
    name: { anyOf: [text, l10n] },
    type: l10n,
    summary: { anyOf: [l10n, { type: "null" }] },
    unknown: { type: "array", items: text },
    flags: { type: "array", items: text },
    finishes: {
      type: "array",
      items: {
        type: "object",
        properties: { id: text, name: text, swatch: { type: ["string", "null"] }, image: { type: "integer" }, group: l10n, separate: { type: "boolean", const: true } },
      },
    },
  },
};

/** The tap product page's lock in small: a type to publish, a summary and every finish's swatch and photograph. */
function productLock(overrides: Partial<Lock> = {}): Lock {
  return draftLock({
    id: "tap-product",
    title: "Tap product page",
    specification: null,
    records: { type: "product", categories: ["taps"] },
    layout: { files: [], slots: [] },
    fields: ["status", "flags[]", "name", "type.el", "summary.el", "finishes[].swatch", "finishes[].image", "finishes[].separate"],
    collect: [],
    publish: { requires: ["name", "type.el"] },
    ...overrides,
  });
}

function tapProduct(id: string, changes: Record<string, unknown> = {}): Record<string, unknown> {
  return {
    id,
    status: "review",
    category: "taps",
    collection: "fantini-acqua",
    brand: "fantini",
    name: id.toUpperCase(),
    type: { el: "Μπαταρία", en: "Mixer" },
    summary: { el: "Περίληψη", en: "Summary" },
    unknown: [],
    flags: [],
    finishes: [
      { id: "chrome", name: "Chrome", swatch: "/media/chrome.webp", image: 0 },
      { id: "matt-black", name: "Matt Black", swatch: "/media/black.webp" },
      { id: "gold", name: "Gold", swatch: null },
    ],
    ...changes,
  };
}

/** A repository with the product lock, the tile collection's draft lock and the products given. */
function tapRepository(products: Record<string, Record<string, unknown>>, lock: Lock = productLock()): string {
  const files: Record<string, unknown> = { "schema/product.schema.json": PRODUCT_SCHEMA, "docs/locks/tap-product.md": "# Lock: Tap product page\n" };
  for (const [id, record] of Object.entries(products)) files[`content/products/${id}.json`] = record;
  const root = repository(files);
  writeLock(root, lock);
  writeLock(root, draftLock());
  return root;
}

const git = (root: string, ...args: string[]): string =>
  execFileSync("git", ["-C", root, "-c", "user.name=Test", "-c", "user.email=test@example.invalid", "-c", "commit.gpgsign=false", ...args], { encoding: "utf8" });

function recordOf(root: string, id: string): RecordCoverage {
  const found = measureCoverage({ root }).locks.flatMap((lock) => lock.records).find((record) => record.id === id);
  if (!found) throw new Error(`${id} is not measured`);
  return found;
}

function run(argv: readonly string[]): { code: number; output: string; errors: string } {
  const lines: string[] = [];
  const errors: string[] = [];
  vi.spyOn(console, "log").mockImplementation((...parts: unknown[]) => void lines.push(parts.join(" ")));
  vi.spyOn(console, "error").mockImplementation((...parts: unknown[]) => void errors.push(parts.join(" ")));
  const code = main(argv, MADE);
  return { code, output: lines.join("\n"), errors: errors.join("\n") };
}

describe("what a record lacks", () => {
  it("cannot be published without a field its lock requires, and --fail-on=required then exits 1", () => {
    const root = tapRepository({ "fantini-acqua-a": tapProduct("fantini-acqua-a", { type: { el: "", en: "Mixer" } }) });
    const record = recordOf(root, "fantini-acqua-a");
    expect(record.publishable).toBe(false);
    expect(record.gaps).toContainEqual({ path: "type.el", required: true, kind: "value" });
    expect(run([`--root=${root}`]).code).toBe(0);
    const failing = run([`--root=${root}`, "--fail-on=required"]);
    expect(failing.code).toBe(1);
    expect(failing.errors).toContain("1 record(s) lack a field their lock requires before publishing");
    expect(run([`--root=${root}`, "--product=fantini-acqua-a"]).output).toContain("cannot be published without:\n    type.el");
  });

  it("shows less without a field the lock lists but does not require, and can still be published", () => {
    const root = tapRepository({ "fantini-acqua-a": tapProduct("fantini-acqua-a", { summary: null }), "fantini-acqua-b": tapProduct("fantini-acqua-b") });
    const record = recordOf(root, "fantini-acqua-a");
    expect(record.publishable).toBe(true);
    expect(record.gaps).toContainEqual({ path: "summary.el", required: false, kind: "value" });
    expect(run([`--root=${root}`, "--product=fantini-acqua-a"]).output).toContain("the page shows less without:\n    finishes[].image: 1 of 3 hold it; lacking (2): matt-black, gold\n    finishes[].swatch: 2 of 3 hold it; lacking (1): gold\n    summary.el: missing");
  });

  it("counts a field of a list per item, names the items that lack it, and counts an empty list as one gap", () => {
    const root = tapRepository({
      "fantini-acqua-a": tapProduct("fantini-acqua-a"),
      "fantini-acqua-b": tapProduct("fantini-acqua-b", { finishes: [] }),
      "fantini-acqua-c": tapProduct("fantini-acqua-c", { finishes: [{ id: "handle", name: "Handle", swatch: "/media/h.webp", image: 1, separate: true }] }),
    });
    const a = recordOf(root, "fantini-acqua-a");
    expect(a.gaps).toContainEqual({ path: "finishes[].image", required: false, kind: "items", list: "finishes[]", total: 3, lacking: ["matt-black", "gold"] });
    expect(a.gaps).toContainEqual({ path: "finishes[].swatch", required: false, kind: "items", list: "finishes[]", total: 3, lacking: ["gold"] });
    expect(recordOf(root, "fantini-acqua-b").gaps).toContainEqual({ path: "finishes[].image", required: false, kind: "empty", list: "finishes[]" });
    expect(recordOf(root, "fantini-acqua-c").gaps).toEqual([]);
    const lock = measureCoverage({ root }).locks.find((entry) => entry.id === "tap-product");
    expect(lock?.fields.find((field) => field.path === "finishes[].image")).toEqual({ path: "finishes[].image", label: "finishes[].image", list: "finishes[]", required: false, records: 1, items: { total: 4, lacking: 2 }, unheld: false });
    expect(lock?.lists).toEqual([{ list: "finishes[]", records: 1, unheld: false }]);
    expect(lock?.splits).toEqual([]); // the separate article holds what the finishes hold: no kinds
    expect(run([`--root=${root}`, "--product=fantini-acqua-a"]).output).toContain("finishes[].image: 1 of 3 hold it; lacking (2): matt-black, gold");
    expect(run([`--root=${root}`, "--field=finishes[].image"]).output).toBe(
      "tap-product: 2 of 3 products lack finishes[].image\n  fantini-acqua-a: 1 of 3 (lacks matt-black, gold); notes 0\n  fantini-acqua-b: no item in finishes[]; notes 0",
    );
  });

  it("names a map's items by their keys", () => {
    const tiles = repository({ "content/collections/florim-sensiterre.json": { ...fullCollection("florim-sensiterre"), formats: { floor: [{ codes: { grey: "ABC" } }], wall: [{ codes: {} }] } } });
    writeLock(tiles, draftLock());
    const collection = measureCoverage({ root: tiles }).locks[0]?.records.find((record) => record.id === "florim-sensiterre");
    expect(collection?.gaps).toContainEqual({ path: "formats.*[].codes.*", required: false, kind: "items", list: "formats.*", total: 2, lacking: ["wall"] });
  });

  it("does not measure states or the record's notes, and shows the notes' count", () => {
    const root = tapRepository({ "fantini-acqua-a": tapProduct("fantini-acqua-a", { status: "", unknown: ["No photograph of Gold is printed"], flags: [] }) });
    const lock = measureCoverage({ root }).locks.find((entry) => entry.id === "tap-product");
    expect(lock?.states).toEqual(["status", "finishes[].separate"]);
    expect(lock?.notes).toEqual(["flags[]"]);
    const record = recordOf(root, "fantini-acqua-a");
    expect(record.gaps.map((gap) => gap.path)).not.toContain("status");
    expect(record.gaps.map((gap) => gap.path)).not.toContain("flags[]");
    expect(record.unknown).toEqual(["No photograph of Gold is printed"]);
    const detail = run([`--root=${root}`, "--product=fantini-acqua-a"]).output;
    expect(detail).toContain("notes: 1 unknown, 0 flags\n    unknown: No photograph of Gold is printed");
  });
});

describe("what is not measured", () => {
  it("counts the records of a category no lock draws, by type and category", () => {
    const root = tapRepository({ "fantini-acqua-a": tapProduct("fantini-acqua-a"), "cielo-itaca-basin": { id: "cielo-itaca-basin", status: "review", category: "sanitary", name: "Basin" } });
    const coverage = measureCoverage({ root });
    expect(coverage.unmeasured).toContainEqual({ type: "product", category: "sanitary", records: 1 });
    expect(coverage.unmeasured).toContainEqual({ type: "collection", category: "taps", records: 1 });
    expect(coverage.locks.flatMap((lock) => lock.records).map((record) => record.id)).not.toContain("cielo-itaca-basin");
    const summary = run([`--root=${root}`]).output;
    expect(summary).toContain("Not measured, no lock yet:");
    expect(summary).toContain("product: sanitary 1");
    expect(run([`--root=${root}`, "--product=cielo-itaca-basin"]).errors).toContain("cielo-itaca-basin is not measured: no lock draws its category yet");
  });
});

describe("--since", () => {
  it("tells the gaps filled, the new gaps and the records added against an earlier commit", () => {
    const root = tapRepository({ "fantini-acqua-a": tapProduct("fantini-acqua-a") });
    git(root, "init", "-q");
    git(root, "add", "-A");
    git(root, "commit", "-qm", "first");
    const record = tapProduct("fantini-acqua-a");
    const finishes = record.finishes as Record<string, unknown>[];
    finishes[1] = { ...finishes[1], image: 1 }; // matt-black gets its photograph
    finishes[0] = { ...finishes[0], swatch: null }; // chrome loses its swatch
    writeText(root, "content/products/fantini-acqua-a.json", `${JSON.stringify(record, null, 2)}\n`);
    writeText(root, "content/products/fantini-acqua-b.json", `${JSON.stringify(tapProduct("fantini-acqua-b"), null, 2)}\n`);
    const { code, output } = run([`--root=${root}`, "--since=HEAD", "--json"]);
    expect(code).toBe(0);
    const since = JSON.parse(output).since;
    expect(since.added).toEqual([{ lock: "tap-product", record: "fantini-acqua-b", gaps: 3 }]);
    expect(since.removed).toEqual([]);
    expect(since.filled).toEqual([{ lock: "tap-product", record: "fantini-acqua-a", path: "finishes[].image", item: "matt-black" }]);
    expect(since.opened).toEqual([{ lock: "tap-product", record: "fantini-acqua-a", path: "finishes[].swatch", item: "chrome" }]);
    const view = run([`--root=${root}`, "--collection=fantini-acqua", "--since=HEAD"]).output;
    expect(view).toContain("1 record added, 0 removed; 1 gap filled, 1 new");
    expect(view).toContain("  filled:\n    fantini-acqua-a finishes[].image: matt-black\n  new gaps:\n    fantini-acqua-a finishes[].swatch: chrome");
    expect(run([`--root=${root}`, "--since=no-such-ref"]).code).toBe(1);
  });

  it("tells a removed record", () => {
    const root = tapRepository({ "fantini-acqua-a": tapProduct("fantini-acqua-a") });
    const before = measureCoverage({ root }).locks.flatMap((lock) => lock.records).filter((record) => record.lock === "tap-product");
    expect(compare("main", "abc1234", before, []).removed).toEqual([{ lock: "tap-product", record: "fantini-acqua-a", gaps: 3 }]);
  });
});

describe("a list whose items are of several kinds", () => {
  /** Two finishes and an article sold separately, which alone carries a group heading and never a photograph. */
  const mixed = (id: string, changes: Record<string, unknown> = {}): Record<string, unknown> =>
    tapProduct(id, {
      finishes: [
        { id: "chrome", name: "Chrome", swatch: "/media/chrome.webp", image: 0 },
        { id: "matt-black", name: "Matt Black", swatch: "/media/black.webp" },
        { id: "handle", name: "Handle", swatch: "/media/handle.webp", group: { el: "Λαβή", en: "Handle" }, separate: true },
      ],
      ...changes,
    });
  const mixedLock = (): Lock => productLock({ fields: ["status", "flags[]", "name", "type.el", "finishes[].swatch", "finishes[].image", "finishes[].group.el", "finishes[].separate"] });

  it("counts the list's fields per kind where a state of its items sorts them", () => {
    const root = tapRepository({ "fantini-acqua-a": mixed("fantini-acqua-a") }, mixedLock());
    const lock = measureCoverage({ root }).locks.find((entry) => entry.id === "tap-product");
    expect(lock?.splits).toEqual(["finishes[].separate"]);
    const image = lock?.fields.filter((field) => field.path === "finishes[].image");
    expect(image).toEqual([
      { path: "finishes[].image", group: "not separate", label: "finishes[not separate].image", list: "finishes[]", required: false, records: 1, items: { total: 2, lacking: 1 }, unheld: false },
      { path: "finishes[].image", group: "separate", label: "finishes[separate].image", list: "finishes[]", required: false, records: 1, items: { total: 1, lacking: 1 }, unheld: true },
    ]);
    expect(recordOf(root, "fantini-acqua-a").gaps).toContainEqual({ path: "finishes[].image", required: false, kind: "items", list: "finishes[]", group: "not separate", total: 2, lacking: ["matt-black"] });
    expect(run([`--root=${root}`]).output).toContain("    finishes[not separate].image: 1 of 2, in 1");
    expect(run([`--root=${root}`, "--field=finishes[].image"]).output).toBe(
      "tap-product: 1 of 1 product lack finishes[].image\n  finishes[not separate].image: 1 of 2 items lack it\n  finishes[separate].image: held by no record or item of its kind, not counted\n  fantini-acqua-a [not separate]: 1 of 2 (lacks matt-black); notes 0",
    );
  });

  it("names once, and never counts, a field no item of a kind holds in any record", () => {
    const root = tapRepository({ "fantini-acqua-a": mixed("fantini-acqua-a"), "fantini-acqua-b": mixed("fantini-acqua-b") }, mixedLock());
    const gaps = recordOf(root, "fantini-acqua-a").gaps;
    expect(gaps).toContainEqual({ path: "finishes[].group.el", required: false, kind: "items", list: "finishes[]", group: "not separate", total: 2, lacking: ["chrome", "matt-black"], unheld: true });
    expect(gaps).toContainEqual({ path: "finishes[].image", required: false, kind: "items", list: "finishes[]", group: "separate", total: 1, lacking: ["handle"], unheld: true });
    const summary = run([`--root=${root}`]).output;
    expect(summary).toContain("held by no record or item of its kind (2): finishes[separate].image, finishes[not separate].group.el");
    expect(summary).not.toContain("finishes[not separate].group.el: ");
    const json = JSON.parse(run([`--root=${root}`, "--json"]).output);
    expect(json.locks.find((lock: { id: string }) => lock.id === "tap-product").records[0].gaps.filter((gap: { unheld?: boolean }) => gap.unheld)).toHaveLength(2);
    run([`--root=${root}`, "--write"]);
    const rows = readFileSync(join(root, "docs/coverage/taps/fantini.md"), "utf8");
    expect(rows).toContain("| `fantini-acqua-a` | yes | 0 | finishes[not separate].image 1 of 2 (lacks matt-black) |");
  });

  it("compares a split count with an earlier commit", () => {
    const root = tapRepository({ "fantini-acqua-a": mixed("fantini-acqua-a") }, mixedLock());
    git(root, "init", "-q");
    git(root, "add", "-A");
    git(root, "commit", "-qm", "first");
    const record = mixed("fantini-acqua-a");
    const finishes = record.finishes as Record<string, unknown>[];
    finishes[1] = { ...finishes[1], image: 1 };
    writeText(root, "content/products/fantini-acqua-a.json", `${JSON.stringify(record, null, 2)}\n`);
    const since = JSON.parse(run([`--root=${root}`, "--since=HEAD", "--json"]).output).since;
    expect(since.filled).toEqual([{ lock: "tap-product", record: "fantini-acqua-a", path: "finishes[].image", field: "finishes[not separate].image", item: "matt-black" }]);
    expect(since.opened).toEqual([]);
    expect(run([`--root=${root}`, "--since=HEAD"]).output).toContain("  filled:\n    fantini-acqua-a finishes[not separate].image: matt-black");
  });
});

describe("the written report", () => {
  it("writes README.md, an index per category and a file per maker, stamped, and removes stale files", () => {
    const root = tapRepository({ "fantini-acqua-a": tapProduct("fantini-acqua-a", { type: { el: "", en: "" } }), "fantini-acqua-b": tapProduct("fantini-acqua-b") });
    writeText(root, "docs/coverage/sanitary/cielo.md", "> Made on 1 December 2026 from the records of commit 0000000\n");
    writeText(root, "docs/coverage/taps.md", "> Made on 1 December 2026 from the records of commit 0000000\n");
    writeText(root, "docs/coverage/notes.md", "Hand-written, kept.\n");
    const { code, output } = run([`--root=${root}`, "--write"]);
    expect(code).toBe(0);
    expect(output).toBe(
      ["README.md", "taps/README.md", "taps/fantini.md", "tiles/README.md", "tiles/no-maker.md", "listings.md"].map((file) => `coverage: wrote docs/coverage/${file}`).join("\n"),
    );
    expect(existsSync(join(root, "docs/coverage/sanitary"))).toBe(false);
    expect(existsSync(join(root, "docs/coverage/taps.md"))).toBe(false);
    expect(existsSync(join(root, "docs/coverage/notes.md"))).toBe(true);
    const readme = readFileSync(join(root, "docs/coverage/README.md"), "utf8");
    const [first] = readme.split("\n");
    expect(first).toBe(
      "> Made on 15 December 2026 from the records of commit abc1234 by `npm run coverage -- --write`. It does not update itself: when records change, run that command again, and trust it only as far as its commit is the latest.",
    );
    expect(readme).toContain("| Category | Page | Records | Cannot be published | Biggest gaps |");
    expect(readme).toContain("| [taps](taps/README.md) | Tap product page (`tap-product`) | 2 | 1 |");
    expect(readme).toContain("## Not measured: no lock yet");
    const index = readFileSync(join(root, "docs/coverage/taps/README.md"), "utf8");
    expect(index.split("\n")[0]).toBe(first);
    expect(index).toContain("| Maker | Collections | Products | Cannot be published | Most often |");
    expect(index).toContain("| [fantini](fantini.md) | 0 | 2 | 1 | type.el (1) |");
    const maker = readFileSync(join(root, "docs/coverage/taps/fantini.md"), "utf8");
    expect(maker.split("\n")[0]).toBe(first);
    expect(maker).toContain("### Name (`fantini-acqua`)"); // the collection's name, then its id
    expect(maker).toContain("| Model | Publish | Notes | Missing |");
    expect(maker).toContain("| `fantini-acqua-a` | **no** | 0 | REQUIRED type.el; finishes[].image 1 of 3 (lacks matt-black, gold); finishes[].swatch 2 of 3 (lacks gold) |");
    expect(maker).toContain("| `fantini-acqua-b` | yes | 0 | finishes[].image 1 of 3 (lacks matt-black, gold); finishes[].swatch 2 of 3 (lacks gold) |");
    expect(run([`--root=${root}`, "--write", "--json"]).code).toBe(1);
  });

  it("collapses a long list of items to the first few names", () => {
    const many = Array.from({ length: 6 }, (_, place) => ({ id: `finish-${place + 1}`, name: `Finish ${place + 1}`, swatch: "/s.webp" }));
    const root = tapRepository({ "fantini-acqua-a": tapProduct("fantini-acqua-a", { finishes: many }), "fantini-acqua-b": tapProduct("fantini-acqua-b") });
    run([`--root=${root}`, "--write"]);
    expect(readFileSync(join(root, "docs/coverage/taps/fantini.md"), "utf8")).toContain("finishes[].image 0 of 6 (lacks finish-1, finish-2, finish-3 +3)");
  });

  it("sends a heavy maker's products to one file per collection", () => {
    const products: Record<string, Record<string, unknown>> = {};
    const names = Array.from({ length: 40 }, (_, place) => ({ id: `finish-with-a-long-name-${place + 1}`, name: `Finish ${place + 1}`, swatch: null }));
    for (let place = 0; place < 400; place += 1) products[`fantini-acqua-${place}`] = tapProduct(`fantini-acqua-${place}`, { summary: null, finishes: names });
    products["fantini-other-0"] = tapProduct("fantini-other-0", { collection: "fantini-other" });
    const root = tapRepository(products);
    const { output } = run([`--root=${root}`, "--write"]);
    expect(output).toContain("coverage: wrote docs/coverage/taps/fantini/fantini-acqua.md");
    const maker = readFileSync(join(root, "docs/coverage/taps/fantini.md"), "utf8");
    expect(maker).toContain("- [Name (`fantini-acqua`)](fantini/fantini-acqua.md): 400 products, 0 cannot be published");
    expect(Buffer.byteLength(maker)).toBeLessThan(5_000);
  });

  it("names once, and leaves out of the rows, a field no record of the lock holds", () => {
    const root = tapRepository({ "fantini-acqua-a": tapProduct("fantini-acqua-a", { summary: null }), "fantini-acqua-b": tapProduct("fantini-acqua-b", { summary: null }) });
    run([`--root=${root}`, "--write"]);
    expect(readFileSync(join(root, "docs/coverage/taps/README.md"), "utf8")).toContain("Held by no record or item of its kind, so not counted: `summary.el`.");
    expect(readFileSync(join(root, "docs/coverage/taps/fantini.md"), "utf8")).toContain("| `fantini-acqua-b` | yes | 0 | finishes[].image 1 of 3 (lacks matt-black, gold); finishes[].swatch 2 of 3 (lacks gold) |");
    expect(run([`--root=${root}`]).output).toContain("  held by no record or item of its kind (1): summary.el");
  });
});
