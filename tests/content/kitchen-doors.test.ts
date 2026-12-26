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

describe("a kitchen's finishes and the points of its photograph (D-230)", () => {
  const CARD = "/media/x/room.webp";
  const kitchen = (over: object = {}) => {
    let files = setIn(contentFiles(), COLLECTION, ["doorDetails"], [{ id: "glass", name: { el: "Γυαλί", en: "Glass" }, colours: ["colour-1"] }]);
    files = setIn(files, PRODUCT, ["doors"], ["colour-1"]);
    files = setIn(files, PRODUCT, ["keyFacts"], [
      { label: { el: "Υλικό πορτών", en: "Door material" }, value: { el: "Πόρτα: Oak", en: "DOOR: Oak SCAV 1" } },
      { label: { el: "Πάγκος εργασίας", en: "Worktop" }, value: "2 cm thick Marble" },
    ]);
    for (const [key, value] of [["src", CARD], ["width", 1600], ["height", 900]] as const) files = setIn(files, PRODUCT, ["media", "card", key], value);
    return setIn(files, PRODUCT, ["kitchen"], { palette: ["Oak", "Marble"], points: { image: CARD, at: [{ x: 10, y: 20, part: "door", materials: ["Oak"] }, { x: 1, y: 2, part: "door", materials: [{ door: "glass" }] }] }, ...over });
  };
  // The fixture is a placeholder record, whose own gate counts any number as a claim; its photograph is on no disk.
  const all = (files: ReturnType<typeof kitchen>) => checkContent(files, {}).problems.filter(({ rule }) => !["gate-placeholder", "rule-4"].includes(rule));
  const paths = (files: ReturnType<typeof kitchen>) => all(files).filter(({ path }) => path.startsWith("kitchen")).map(({ path, rule }) => `${path} ${rule}`);

  it("accepts names its own legend prints, and a close-up its doors name", () => {
    expect(all(kitchen())).toEqual([]);
  });

  it("refuses a finish, a material or a photograph that is not the kitchen's own", () => {
    expect(paths(kitchen({ palette: ["Oak", "Granite"] }))).toEqual(["kitchen.palette[1] rule-2"]);
    expect(paths(kitchen({ points: { image: CARD, at: [{ x: 1, y: 2, part: "worktop", materials: ["Oak"] }] } }))).toEqual(["kitchen.points.at[0].materials[0] rule-2"]);
    expect(paths(kitchen({ points: { image: CARD, at: [{ x: 1, y: 2, part: "door", materials: [{ door: "nope" }] }] } }))).toEqual(["kitchen.points.at[0].materials[0] rule-2"]);
    expect(paths(kitchen({ points: { image: "/media/x/other.webp", at: [{ x: 1, y: 2, part: "door", materials: ["Oak"] }] } }))).toEqual(["kitchen.points.image rule-2"]);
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

describe("the Kitchens page's own picks (content/site/navigation.json, D-230)", () => {
  const read = (file: string) => JSON.parse(readFileSync(file, "utf8"));
  const { kitchens } = read("content/site/navigation.json") as { kitchens: { cover: { product: string }[]; layouts: Record<string, { product: string }>; invitation: { product: string } } };
  const product = (id: string) => read(`content/products/${id}.json`) as { category: string; type: { en: string }; kitchen: { detail?: object } };

  it("opens on four kitchens, shows each layout with one of it, and has a close view beside its invitation", () => {
    expect(kitchens.cover.map((view) => product(view.product).category)).toEqual(["kitchens", "kitchens", "kitchens", "kitchens"]);
    expect(Object.fromEntries(Object.entries(kitchens.layouts).map(([layout, plan]) => [layout, product(plan.product).type.en]))).toEqual({
      island: "Composition with island", linear: "Linear composition", corner: "Corner composition", u: "U-shaped composition",
    });
    expect(product(kitchens.invitation.product).kitchen.detail).toBeDefined();
  });
});
