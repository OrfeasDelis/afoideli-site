// Integrity rule 3 for the articles of a tile collection's picker (D-221): a decor's variants, the special pieces nested
// in a collection, and one file in each place of the page.
import { describe, expect, it } from "vitest";
import { checkContent } from "@/lib/content/sources/load";
import { contentFiles, setIn } from "./fixtures";
import type { Files } from "./fixtures";

const COLLECTION = "collections/brand-a-collection-1.json";
const PRODUCT = "products/brand-a-product-1.json";

const words = { el: "α", en: "a" };
const picture = { src: null, width: null, height: null, alt: words, rights: "review" };
const article = (code: string, colour: string) => ({ code, colour, surface: "Matte", size: "4,6x120", thickness: 9 });
const variant = (code: string, colours: readonly string[], finish?: string) => ({ code, colours, ...(finish === undefined ? {} : { finish }), image: picture });
const colours = ["sabbia", "carbone"].map((id) => ({ id, name: id, swatch: null, status: "documented" }));
const size = (codes: Readonly<Record<string, string>>) => ({ format: "30x30", thickness: 9, codes });

// The fixtures are placeholder records, so a stated thickness is another rule's problem.
const found = (files: Files) => checkContent(files).problems.filter((p) => p.rule === "rule-3").map(({ path, message }) => `${path}: ${message}`);

/** The collection prints T1 and T2 as its sizes; its one decor prints D1 and D2, a pair of colours in both orders. */
function base(): Files {
  let files = setIn(contentFiles(), COLLECTION, ["colours"], colours);
  files = setIn(files, COLLECTION, ["surfaces"], []);
  files = setIn(files, COLLECTION, ["material"], {});
  files = setIn(files, COLLECTION, ["formats"], { _: [size({ sabbia: "T1", carbone: "T2" })] });
  files = setIn(files, COLLECTION, ["pieces"], [{ id: "step", name: words, drawing: picture, articles: [article("P1", "sabbia"), article("P2", "carbone")] }]);
  files = setIn(files, PRODUCT, ["finishes"], ["one", "two"].map((id) => ({ id, name: id, swatch: null, status: "documented" })));
  files = setIn(files, PRODUCT, ["formats"], [size({ one: "D1", two: "D2" })]);
  return setIn(files, PRODUCT, ["variants"], [variant("D1", ["sabbia", "carbone"]), variant("D2", ["carbone", "sabbia"])]);
}

describe("the articles of a tile collection (D-221)", () => {
  it("accepts two orders of one pair of colours as two articles, and pieces with codes of their own", () => {
    expect(found(base())).toEqual([]);
  });

  it.each([
    ["a piece in another collection's colour", ["pieces", 0, "articles", 0, "colour"], "grana", /pieces\[0\]\.articles\[0\]\.colour: "grana" is not a colour/],
    ["a piece with a size's code", ["pieces", 0, "articles", 0, "code"], "T1", /"T1" is already the code of a size of this collection/],
    ["a piece with a decor's code", ["pieces", 0, "articles", 0, "code"], "D1", /"D1" is already the code of brand-a-product-1/],
  ])("refuses %s", (_, path, value, message) => {
    expect(found(setIn(base(), COLLECTION, path, value)).join("\n")).toMatch(message);
  });

  it("refuses a code two pieces print", () => {
    const piece = (id: string) => ({ id, name: words, drawing: picture, articles: [article("P1", "sabbia")] });
    expect(found(setIn(base(), COLLECTION, ["pieces"], [piece("step"), piece("skirting")])).join("\n")).toMatch(/pieces\[1\]\.articles\[0\]\.code: "P1" is already the code of the piece step/);
  });

  it.each([
    ["a colour the collection lacks", [variant("D1", ["grana"]), variant("D2", ["sabbia"])], /variants\[0\]\.colours\[0\]: "grana" is not a colour of brand-a-collection-1/],
    ["a code no size row prints", [variant("D1", ["sabbia"]), variant("D2", ["carbone"]), variant("D3", ["carbone", "sabbia"])], /variants\[2\]\.code: "D3" is in no size row/],
    ["an article left out", [variant("D1", ["sabbia"])], /variants: lacks D2/],
    ["two articles nothing tells apart", [variant("D1", ["sabbia"]), variant("D2", ["sabbia"])], /variants\[1\]: has the colours and the finish of variant 0/],
  ])("refuses variants with %s", (_, variants, message) => {
    expect(found(setIn(base(), PRODUCT, ["variants"], variants)).join("\n")).toMatch(message);
  });

  it("accepts two articles of one colour told apart by their finish, with an example of one of them", () => {
    const files = setIn(base(), PRODUCT, ["variants"], [variant("D1", ["sabbia"], "Matte"), variant("D2", ["sabbia"], "Mix")]);
    expect(found(setIn(files, PRODUCT, ["installations"], [{ image: picture, finish: "Mix" }]))).toEqual([]);
    expect(found(setIn(files, PRODUCT, ["installations"], [{ image: picture, finish: "Grip" }])).join("\n")).toMatch(/installations\[0\]\.finish: "Grip" is not a finish/);
  });

  it("refuses one picture for two articles", () => {
    const shown = { ...picture, src: "/media/brand-a/decor.webp", width: 10, height: 10 };
    const variants = [variant("D1", ["sabbia"]), variant("D2", ["carbone"])].map((entry) => ({ ...entry, image: shown }));
    expect(found(setIn(base(), PRODUCT, ["variants"], variants)).join("\n")).toMatch(/variants\[1\]\.image\.src: is the picture of variant 0/);
  });

  it("refuses two files in one place", () => {
    const file = { label: words, type: "PDF", sizeBytes: null, languages: [], source: "Brand A", status: "request", file: null, slot: "catalogue" };
    expect(found(setIn(base(), COLLECTION, ["downloads"], [file, file])).join("\n")).toMatch(/downloads\[1\]\.slot: "catalogue" already holds a file/);
  });
});
