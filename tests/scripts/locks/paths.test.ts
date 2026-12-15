// The paths a lock names (scripts/lib/locks/paths.ts and contracts.ts): walked in the real record schemas of schema/
// and in the digest's own contracts, so that a lock can only name a field that exists; and gathered from a record, so
// that the publish requirement reads every value at a path and asks whether each is filled.
import { readFileSync } from "node:fs";
import { join } from "node:path";
import { describe, expect, it } from "vitest";
import { collectProblem, specCategories } from "../../../scripts/lib/locks/contracts.ts";
import { holds, holdsSteps, isFilled, isStatePath, parsePath, PathSyntaxError, SchemaRefError, unresolved, valuesAt } from "../../../scripts/lib/locks/paths.ts";

const ROOT = join(import.meta.dirname, "..", "..", "..");
const schema = (type: string): unknown => JSON.parse(readFileSync(join(ROOT, "schema", `${type}.schema.json`), "utf8"));
const specs = specCategories(JSON.parse(readFileSync(join(ROOT, "scraping", "schemas", "categories.json"), "utf8")));

describe("parsePath", () => {
  it("reads keys, lists and maps, and a list under a map", () => {
    expect(parsePath("formats.*[].codes.*")).toEqual([{ kind: "key", name: "formats" }, { kind: "map" }, { kind: "list" }, { kind: "key", name: "codes" }, { kind: "map" }]);
    expect(parsePath("colours[].swatch")).toEqual([{ kind: "key", name: "colours" }, { kind: "list" }, { kind: "key", name: "swatch" }]);
  });

  it("refuses a path that is not in the syntax", () => {
    for (const path of ["", "colours..swatch", "colours[0]", "a.b c", "name[", "*x"]) expect(() => parsePath(path), path).toThrow(PathSyntaxError);
  });
});

describe("unresolved, against the real record schemas", () => {
  it("resolves the examples of docs/locks/README.md in schema/collection.schema.json", () => {
    const collection = schema("collection");
    for (const path of ["colours[].swatch", "formats.*[].codes.*", "media.card.alt.el", "material.*.*.src", "name", "status"]) {
      expect(unresolved(collection, path), path).toBeNull();
    }
  });

  it("resolves through anyOf: a name is a string or an object of the two languages", () => {
    expect(unresolved(schema("collection"), "colours[].name.el")).toBeNull();
    expect(unresolved(schema("product"), "finishes[].name.en")).toBeNull();
  });

  it("resolves fields of schema/product.schema.json", () => {
    const product = schema("product");
    for (const path of ["collection", "category", "finishes[].id", "formats", "media"]) expect(unresolved(product, path), path).toBeNull();
  });

  it("says where a path stops", () => {
    expect(unresolved(schema("collection"), "colours[].nope")).toBe("colours[].nope is not a field (colours[] is)");
    expect(unresolved(schema("collection"), "nope")).toBe("nope is not a field");
    expect(unresolved(schema("collection"), "name[]")).not.toBeNull();
    expect(unresolved(schema("collection"), "colours.swatch")).not.toBeNull();
    expect(unresolved(schema("product"), "colours[].swatch")).not.toBeNull();
  });

  it("refuses a schema that uses $ref rather than pass the path", () => {
    expect(() => unresolved({ type: "object", properties: { a: { $ref: "#/$defs/A" } } }, "a.b")).toThrow(SchemaRefError);
  });

  it("follows a type written as a list, and refuses a map whose additionalProperties is false", () => {
    expect(unresolved({ type: ["object", "null"], properties: { a: { type: "string" } } }, "a")).toBeNull();
    expect(unresolved({ type: "object", additionalProperties: false }, "*")).not.toBeNull();
  });
});

describe("collectProblem, against the digest's contracts", () => {
  it("resolves what a collector writes, what the sidecar decides, what a brand file holds and a category's spec", () => {
    for (const entry of ["collected:collection.sizes[].codes.*", "collected:products[].specs[].value", "sidecar:copy.summary.el", "brand:summary", "specs:tiles.slipResistance"]) {
      expect(collectProblem(entry, specs), entry).toBeNull();
    }
  });

  it("refuses a path that is not in its contract", () => {
    expect(collectProblem("collected:collection.nope", specs)).toMatch(/collected:collection\.nope.*data\/collected\.json: collection\.nope is not a field \(collection is\)/);
    expect(collectProblem("sidecar:copy.nope", specs)).toMatch(/data\/site\.json/);
    expect(collectProblem("brand:nope", specs)).toMatch(/brand\.json/);
    expect(collectProblem("specs:tiles.nope", specs)).toMatch(/has no spec nope/);
    expect(collectProblem("specs:nope.slipResistance", specs)).toMatch(/has no category nope/);
  });

  it("refuses an unknown contract and a path out of the syntax", () => {
    expect(collectProblem("scraped:collection.name", specs)).toMatch(/names no known contract/);
    expect(collectProblem("collection.name", specs)).toMatch(/names no known contract/);
    expect(collectProblem("collected:collection..name", specs)).toMatch(/is not a key/);
  });
});

describe("valuesAt and holds", () => {
  const record = {
    name: { el: "Όνομα", en: "" },
    colours: [{ swatch: "/a.jpg" }, { swatch: null }],
    formats: { matt: [{ codes: { "60x60": "A1" } }], gloss: [] },
    empty: [],
    flag: false,
    count: 0,
    placeholder: "[PLACEHOLDER] text",
  };

  it("gathers every value at a path, with undefined where the path finds nothing", () => {
    expect(valuesAt(record, "colours[].swatch")).toEqual(["/a.jpg", null]);
    expect(valuesAt(record, "formats.*[].codes.*")).toEqual(["A1"]);
    expect(valuesAt(record, "missing.key")).toEqual([undefined]);
    expect(valuesAt(record, "empty[].x")).toEqual([]);
  });

  it("holds only when there is a value and every value is filled", () => {
    expect(holds(record, "name.el")).toBe(true);
    expect(holds(record, "name.en")).toBe(false);
    expect(holds(record, "colours[].swatch")).toBe(false);
    expect(holds(record, "formats.*[].codes.*")).toBe(true);
    expect(holds(record, "empty")).toBe(false);
    expect(holds(record, "empty[].x")).toBe(false);
    expect(holds(record, "flag")).toBe(true);
    expect(holds(record, "count")).toBe(true);
    expect(holds(record, "placeholder")).toBe(false);
    expect(holds(record, "missing")).toBe(false);
  });

  it("calls a value filled as docs/locks/README.md says", () => {
    expect([null, undefined, "", "  ", " [PLACEHOLDER] x", [], {}].map(isFilled)).toEqual([false, false, false, false, false, false, false]);
    expect(["a", ["a"], { a: 1 }, 0, false].map(isFilled)).toEqual([true, true, true, true, true]);
  });
});

describe("isStatePath and holdsSteps (the coverage report, D-091)", () => {
  it("calls a field a state when the schema gives it only a boolean, an enum or a constant", () => {
    expect(isStatePath(schema("product"), "status")).toBe(true);
    expect(isStatePath(schema("product"), "finishes[].status")).toBe(true);
    expect(isStatePath(schema("product"), "finishes[].separate")).toBe(true);
    expect(isStatePath(schema("product"), "finishes[].image")).toBe(false);
    expect(isStatePath(schema("product"), "finishes[].name")).toBe(false);
    expect(isStatePath(schema("product"), "flags[]")).toBe(false);
    expect(isStatePath(schema("product"), "no.such.field")).toBe(false);
  });

  it("holds a part of a path within one item, and with no steps asks whether the value itself is filled", () => {
    expect(holdsSteps({ image: 0 }, parsePath("image"))).toBe(true);
    expect(holdsSteps({ swatch: null }, parsePath("swatch"))).toBe(false);
    expect(holdsSteps("chrome", [])).toBe(true);
    expect(holdsSteps("", [])).toBe(false);
  });
});
