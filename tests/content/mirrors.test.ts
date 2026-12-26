// A mirror's documented evidence (D-233): stated of mirrors alone, and named for review where it gives no one kind.
import { describe, expect, it } from "vitest";
import { mirrorHasKind, unclassifiedMirrors } from "@/lib/content/mirrors";
import { checkContent } from "@/lib/content/sources/load";
import { contentFiles, setIn } from "./fixtures";

const COLLECTION = "collections/brand-a-collection-1.json";
const PRODUCT = "products/brand-a-product-1.json";
const source = "A document";

describe("a mirror's evidence (D-233)", () => {
  it("gives one kind from storage, decoration or one way of mounting, and none from silence or two ways", () => {
    expect([{ storage: "cabinet" }, { decorative: true as const }, { mounting: "wall" }, { mounting: "wall", versions: [{}, { mounting: "wall" }] }].map(mirrorHasKind)).toEqual([true, true, true, true]);
    expect([undefined, {}, { mounting: "wall", versions: [{}, { mounting: "ceiling" }] }].map(mirrorHasKind)).toEqual([false, false, false]);
  });

  it("is refused on a record of another category", () => {
    const files = setIn(setIn(contentFiles(), PRODUCT, ["category"], "tiles"), PRODUCT, ["mirror"], { shape: "round", source });
    expect(checkContent(files).problems.filter((p) => p.rule === "rule-2" && p.path === "mirror").map((p) => p.file)).toEqual([PRODUCT]);
  });

  it("names a mirror of no one kind, and a collection only where it holds no product", () => {
    let files = setIn(setIn(contentFiles(), COLLECTION, ["category"], "mirrors"), PRODUCT, ["category"], "mirrors");
    const names = () => { const { content } = checkContent(files); return content === null ? null : unclassifiedMirrors(content); };
    expect(names()).toContain("brand-a-product-1");
    expect(names()).not.toContain("brand-a-collection-1");
    files = setIn(files, PRODUCT, ["mirror"], { storage: "cabinet", source });
    expect(names()).not.toContain("brand-a-product-1");
  });
});
