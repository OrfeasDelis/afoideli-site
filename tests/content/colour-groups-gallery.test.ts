// Integrity rule 3 for the two fields the tile collection page added (D-028): a collection's colours name a base colour
// and a texture all or none, and its gallery holds the further room photographs, repeating no picture of another slot
// or of itself. Rule 4 holds a gallery's pictures to the picture list like any other picture. Every value is invented.
import { describe, expect, it } from "vitest";
import { CollectionSchema } from "@/lib/content/schemas/records";
import { checkContent } from "@/lib/content/sources/load";
import { contentFiles, setIn } from "./fixtures";
import type { Files } from "./fixtures";

const COLLECTION = "collections/brand-a-collection-1.json";

function found(files: Files, rule: string): { file: string; path: string }[] {
  return checkContent(files)
    .problems.filter((problem) => problem.rule === rule)
    .map(({ file, path }) => ({ file, path }));
}

const picture = (src: string | null) => ({ src, width: src === null ? null : 1600, height: src === null ? null : 1066, alt: { el: "[PLACEHOLDER] Εναλλακτικό κείμενο", en: "[PLACEHOLDER] Alt text" }, rights: "none" });

describe("a collection's base colours and textures", () => {
  it("passes when every colour names both", () => {
    let files = setIn(contentFiles(), COLLECTION, ["colours", 0, "base"], "Base 1");
    files = setIn(files, COLLECTION, ["colours", 0, "texture"], "Texture 1");
    files = setIn(files, COLLECTION, ["colours", 1, "base"], "Base 1");
    files = setIn(files, COLLECTION, ["colours", 1, "texture"], "Texture 2");
    expect(found(files, "rule-3")).toEqual([]);
  });

  it("passes when no colour names either, as on every record before D-028", () => {
    expect(found(contentFiles(), "rule-3")).toEqual([]);
  });

  it("names each colour without a base or a texture when only some have one", () => {
    let files = setIn(contentFiles(), COLLECTION, ["colours", 0, "base"], "Base 1");
    files = setIn(files, COLLECTION, ["colours", 1, "texture"], "Texture 1");
    expect(found(files, "rule-3")).toEqual([
      { file: COLLECTION, path: "colours[0].texture" },
      { file: COLLECTION, path: "colours[1].base" },
    ]);
  });

  it("takes a name as printed or in both languages, and refuses an empty one", () => {
    const colour = { id: "colour-1", name: "Colour", swatch: null, status: "documented" };
    expect(CollectionSchema.shape.colours.safeParse([{ ...colour, base: "Sabbia", texture: { el: "Ραβδωτή", en: "Ribbed" } }]).success).toBe(true);
    expect(CollectionSchema.shape.colours.safeParse([{ ...colour, base: " " }]).success).toBe(false);
  });
});

describe("a collection's gallery", () => {
  it("holds the further photographs, after the hero and the card", () => {
    let files = setIn(contentFiles(), COLLECTION, ["media", "hero"], picture("/media/brand-a/collection-1/hero.webp"));
    files = setIn(files, COLLECTION, ["media", "gallery"], [picture("/media/brand-a/collection-1/room-2.webp"), picture("/media/brand-a/collection-1/room-3.webp")]);
    expect(found(files, "rule-3")).toEqual([]);
  });

  it("refuses a picture the hero, the card, a portrait or the wide photograph already shows, and one shown twice", () => {
    let files = setIn(contentFiles(), COLLECTION, ["media", "hero"], picture("/media/brand-a/collection-1/hero.webp"));
    files = setIn(files, COLLECTION, ["media", "wide"], picture("/media/brand-a/collection-1/wide.webp"));
    files = setIn(files, COLLECTION, ["media", "gallery"], [
      picture("/media/brand-a/collection-1/hero.webp"),
      picture("/media/brand-a/collection-1/room-2.webp"),
      picture("/media/brand-a/collection-1/wide.webp"),
      picture("/media/brand-a/collection-1/room-2.webp"),
    ]);
    expect(found(files, "rule-3")).toEqual([
      { file: COLLECTION, path: "media.gallery[0].src" },
      { file: COLLECTION, path: "media.gallery[2].src" },
      { file: COLLECTION, path: "media.gallery[3].src" },
    ]);
  });

  it("holds each picture to the picture list, as every other picture is (rule 4)", () => {
    const files = setIn(contentFiles(), COLLECTION, ["media", "gallery"], [picture("/media/brand-a/collection-1/room-2.webp")]);
    expect(found(files, "rule-4")).toEqual([{ file: COLLECTION, path: "media.gallery[0].src" }]);
  });

  it("is left out rather than empty", () => {
    const files = setIn(contentFiles(), COLLECTION, ["media", "gallery"], []);
    expect(checkContent(files).problems.some((problem) => problem.path === "media.gallery")).toBe(true);
  });
});

describe("a picture's row that names an article (D-029)", () => {
  const PRODUCT = "products/brand-a-product-1.json";
  const live = contentFiles("production");
  const rows = (shown: readonly object[]) => setIn(live, COLLECTION, ["media", "hero", "shown"], shown);

  it("passes for one of the record's own codes, or one of the product it refers to, and for a row with no role", () => {
    const productCode = (live[PRODUCT] as { formats: { codes: Record<string, string> }[] }).formats[0]?.codes;
    const code = Object.values(productCode ?? {})[0];
    expect(code).toBeDefined();
    const files = rows([
      { product: "Collection A1 120×280", size: null, code: "A1-001" },
      { product: "Product A1", size: null, ref: { type: "product", id: "brand-a-product-1" }, code },
      { product: "A wall in it", size: null },
    ]);
    expect(found(files, "rule-3")).toEqual([]);
  });

  it("refuses a code the record does not print, and one its product does not", () => {
    const files = rows([
      { product: "Unknown", size: null, code: "ZZ-999" },
      { product: "Product A1", size: null, ref: { type: "product", id: "brand-a-product-1" }, code: "A1-001" },
    ]);
    expect(found(files, "rule-3")).toEqual([
      { file: COLLECTION, path: "media.hero.shown[0].code" },
      { file: COLLECTION, path: "media.hero.shown[1].code" },
    ]);
  });
});
