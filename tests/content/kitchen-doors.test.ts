// A kitchen collection's doors (D-197): a composition's `doors` and a door close-up's `colours` name colours of the
// collection; and Scavolini Poetica's four close-ups find the compositions the maker's legends name, a glazed door apart
// from its solid twin.
import { readFileSync } from "node:fs";
import { describe, expect, it } from "vitest";
import { checkContent } from "@/lib/content/sources/load";
import { contentFiles, setIn } from "./fixtures";

const COLLECTION = "collections/brand-a-collection-1.json";
const PRODUCT = "products/brand-a-product-1.json";

describe("the doors of a kitchen collection (D-197)", () => {
  it("accepts doors and close-ups that name the collection's colours", () => {
    let files = setIn(contentFiles(), COLLECTION, ["doorDetails"], [{ id: "door", name: { el: "Πόρτα", en: "Door" }, colours: ["colour-1"] }]);
    files = setIn(files, PRODUCT, ["doors"], ["colour-2"]);
    expect(checkContent(files, {}).problems).toEqual([]);
  });

  it("refuses a door or a close-up colour the collection does not list", () => {
    let files = setIn(contentFiles(), COLLECTION, ["doorDetails"], [{ id: "door", name: { el: "Πόρτα", en: "Door" }, colours: ["colour-9"] }]);
    files = setIn(files, PRODUCT, ["doors"], ["colour-8"]);
    expect(checkContent(files, {}).problems.map(({ file, path, rule }) => ({ file, path, rule }))).toEqual([
      { file: COLLECTION, path: "doorDetails[0].colours[0]", rule: "rule-3" },
      { file: PRODUCT, path: "doors[0]", rule: "rule-2" },
    ]);
  });
});

describe("Scavolini Poetica's door close-ups", () => {
  const read = (file: string) => JSON.parse(readFileSync(file, "utf8"));
  const collection = read("content/collections/scavolini-poetica.json") as { doorDetails: { id: string; colours: string[] }[] };
  const ids = ["1", "2", "3", "3-1", "4", "4-1", "5", "6", "7"];
  const products = ids.map((id) => read(`content/products/scavolini-poetica-${id}.json`) as { name: string; doors?: string[] });
  const finds = (door: string) => {
    const colours = new Set(collection.doorDetails.find((entry) => entry.id === door)?.colours ?? []);
    return products.filter((product) => (product.doors ?? []).some((colour) => colours.has(colour))).map((product) => product.name);
  };

  it("finds the compositions each door is shown in", () => {
    expect(finds("pecan-ash")).toEqual(["Poetica 1", "Poetica 4.1", "Poetica 7"]);
    expect(finds("rice-ash")).toEqual(["Poetica 2", "Poetica 3", "Poetica 4.1", "Poetica 5", "Poetica 6"]);
    expect(finds("iron-grey-ash")).toEqual(["Poetica 4", "Poetica 5"]);
    expect(finds("ribbed-glass")).toEqual(["Poetica 2", "Poetica 5"]);
  });
});
