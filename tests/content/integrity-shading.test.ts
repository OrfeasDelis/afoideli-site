// Integrity rule 3 for a shading collection's own fields (D-194): a setting names a product of the collection, one of
// its documented finishes and a picture of the collection with a file, each pair once; a pattern's pictures exist and
// are not the hero.
import { describe, expect, it } from "vitest";
import { checkContent } from "@/lib/content/sources/load";
import { contentFiles, setIn } from "./fixtures";
import type { Files } from "./fixtures";

const COLLECTION = "collections/brand-a-collection-1.json";
const PRODUCT = "products/brand-a-product-1.json";

const found = (files: Files) => checkContent(files).problems.filter((p) => p.rule === "rule-3").map(({ file, path, message }) => ({ file, path, message }));

/** The valid set with the collection's card on file and the product's first finish documented. */
function base(): Files {
  let files = setIn(contentFiles(), COLLECTION, ["media", "card", "src"], "/media/brand-a/collection-1/card.webp");
  files = setIn(files, COLLECTION, ["media", "card", "width"], 800);
  files = setIn(files, COLLECTION, ["media", "card", "height"], 1000);
  return setIn(files, PRODUCT, ["finishes", 0, "status"], "documented");
}

describe("a shading collection's settings and pattern (D-194)", () => {
  it("accepts a setting of a documented finish on the card, and a pattern on the card", () => {
    let files = setIn(base(), COLLECTION, ["finishSettings"], [{ product: "brand-a-product-1", finish: "finish-1", picture: "card" }]);
    files = setIn(files, COLLECTION, ["patterns"], { title: { el: "α", en: "a" }, body: { el: "β", en: "b" }, pictures: ["card"] });
    expect(found(files)).toEqual([]);
  });

  it("refuses another collection's product, an undocumented finish, a picture with no file or none, a pair twice, the hero in a pattern", () => {
    let files = setIn(base(), COLLECTION, ["finishSettings"], [
      { product: "brand-b-product-1", finish: "finish-1", picture: "card" },
      { product: "brand-a-product-1", finish: "finish-2", picture: "card" },
      { product: "brand-a-product-1", finish: "finish-1", picture: "hero" },
      { product: "brand-a-product-1", finish: "finish-1", picture: "hero" },
    ]);
    files = setIn(files, COLLECTION, ["patterns"], { title: { el: "α", en: "a" }, body: { el: "β", en: "b" }, pictures: ["hero"] });
    expect(found(files).map(({ path }) => path)).toEqual([
      "finishSettings[0].product",
      "finishSettings[1].finish",
      "finishSettings[2].picture",
      "finishSettings[3]",
      "finishSettings[3].picture",
      "patterns.pictures[0]",
      "patterns.pictures[0]",
    ]);
  });
});
