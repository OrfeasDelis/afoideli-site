// A shading collection's own fields (D-194): the sidecar's settings, pattern and packing table reach the collection
// record as given, the settings named by the products' printed codes and the finishes' printed names, the pictures by
// their slots. A product, a finish or a slot the record does not hold stops the digest. Every value here is invented.
import { describe, expect, it } from "vitest";
import { CollectionSchema } from "../../../lib/content/schemas/records.ts";
import { digestCollection } from "../../../scripts/lib/digest/digest.ts";
import { edited, FAMILY_BRAND_SIDECAR, FAMILY_COLLECTED, FAMILY_SIDECAR, input, NBSP } from "./fixtures.ts";

const digest = (site: unknown) => digestCollection(input(FAMILY_COLLECTED, site, FAMILY_BRAND_SIDECAR, "scraping/TAP-TEST/RIVO"));
const with_ = (extra: object) => edited(FAMILY_SIDECAR, (s) => Object.assign(s, extra));

const PACKING = {
  source: { el: "Φύλλο, συσκευασία", en: "Sheet, packing" },
  columns: [
    { key: "size", label: { el: "Μέγεθος", en: "Size" } },
    { key: "box", label: { el: "Τεμάχια ανά κιβώτιο", en: "Pieces per box" } },
  ],
  rows: [{ size: "33·33·10 cm", box: "1" }],
};

describe("a shading collection's settings, pattern and packing (D-194)", () => {
  it("writes none where the sidecar gives none", () => {
    const { collection } = digest(FAMILY_SIDECAR);
    expect(["finishSettings", "patterns", "packing"].filter((key) => key in collection)).toEqual([]);
  });

  it("writes each as given, the setting by the record's ids and the packing cells as printed", () => {
    const { collection, products } = digest(
      with_({
        finishSettings: [{ product: "RV 100", finish: "Chrome", picture: "card" }],
        patterns: { title: { el: "Δύο όψεις", en: "Two ways" }, body: { el: "Κείμενο.", en: "Text." }, pictures: ["card"] },
        packing: PACKING,
      }),
    );
    const mixer = products.find((product) => product.name === "Rivo basin mixer")!;
    expect(collection.finishSettings).toEqual([{ product: mixer.id, finish: "chrome", picture: "card" }]);
    expect(collection.patterns).toEqual({ title: { el: "Δύο όψεις", en: "Two ways" }, body: { el: "Κείμενο.", en: "Text." }, pictures: ["card"] });
    expect(collection.packing).toEqual({
      source: PACKING.source,
      complete: true,
      columns: PACKING.columns,
      rows: [{ cells: { size: `33·33·10${NBSP}cm`, box: "1" } }],
    });
    expect(() => CollectionSchema.parse(collection)).not.toThrow();
  });

  it.each([
    ["a product no collected product prints", { finishSettings: [{ product: "RV 999", finish: "Chrome", picture: "card" }] }, /finishSettings\[0\]\.product: "RV 999" is no product's printed code or name/],
    ["a finish the product does not document", { finishSettings: [{ product: "RV 100", finish: "Matt Black", picture: "card" }] }, /finishSettings\[0\]\.finish: "Matt Black" is not a documented finish of RV 100/],
    ["a picture the record does not hold", { finishSettings: [{ product: "RV 100", finish: "Chrome", picture: "wide" }] }, /finishSettings\[0\]\.picture: "wide" is not a picture of this collection/],
    ["the same product, finish and picture twice", { finishSettings: [{ product: "RV 100", finish: "Chrome", picture: "card" }, { product: "RV 100", finish: "Chrome", picture: "card" }] }, /finishSettings\[1\]: RV 100 in Chrome has this setting already/],
    ["the hero in the pattern", { patterns: { title: { el: "α", en: "a" }, body: { el: "β", en: "b" }, pictures: ["hero"] } }, /patterns\.pictures\[0\]: the hero opens the page/],
    ["a packing row with a cell of no column", { packing: { ...PACKING, rows: [{ size: "1", pallet: "2" }] } }, /packing\.rows\[0\]: "pallet" is not a column of the table/],
  ])("refuses %s", (_, extra, message) => {
    expect(() => digest(with_(extra))).toThrow(message);
  });
});
