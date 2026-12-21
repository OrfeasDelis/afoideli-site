// Integrity rule 3 for a radiator collection's heating bodies (D-200): each product a body names is one of the
// collection's own, and stands in one body only, once.
import { describe, expect, it } from "vitest";
import { checkContent } from "@/lib/content/sources/load";
import { contentFiles, setIn } from "./fixtures";
import type { Files } from "./fixtures";

const COLLECTION = "collections/brand-a-collection-1.json";

const found = (files: Files) => checkContent(files).problems.filter((p) => p.rule === "rule-3").map(({ file, path, message }) => ({ file, path, message }));

describe("a radiator collection's heating bodies (D-200)", () => {
  it("accepts a body of the collection's own product", () => {
    const files = setIn(contentFiles(), COLLECTION, ["bodies"], [{ name: "Uno", note: { el: "α", en: "a" }, products: ["brand-a-product-1"] }]);
    expect(found(files)).toEqual([]);
  });

  it("refuses a product of no collection or another, and a product in two bodies", () => {
    const files = setIn(contentFiles(), COLLECTION, ["bodies"], [
      { name: "Uno", products: ["brand-a-product-1", "brand-a-product-2"] },
      { name: "Due", products: ["brand-a-product-1"] },
    ]);
    expect(found(files)).toEqual([
      { file: COLLECTION, path: "bodies[0].products[1]", message: '"brand-a-product-2" is not a product of this collection' },
      { file: COLLECTION, path: "bodies[1].products[0]", message: '"brand-a-product-1" is already in body 0: a product is in one body, once' },
    ]);
  });
});
