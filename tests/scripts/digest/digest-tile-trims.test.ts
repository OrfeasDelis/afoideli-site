import { readFileSync } from "node:fs";
import { describe, expect, it } from "vitest";
import { isTileTrim } from "../../../lib/content/tile-trims.ts";
import { digestCollection } from "../../../scripts/lib/digest/digest.ts";
import { edited, FAMILY_BRAND_SIDECAR, FAMILY_COLLECTED, FAMILY_SIDECAR, input, TILE_COLLECTED, TILE_SIDECAR } from "./fixtures.ts";

describe("tile special pieces", () => {
  it.each([
    "Ang. Gradone 120 Sx", "ANG.GRADONE 120 DX", "Gradino", "Battiscopa 60", "Elemento ad L",
    "Right/left corner step", "L-Shaped Element", "Rounded Edge Corner", "Nosing", "Bullnose",
    "Σοβατεπί", "Γωνιακό σκαλοπάτι", "Ειδικό τεμάχιο", "Peldaño", "Rodapié",
  ])("excludes %s", (term) => expect(isTileTrim(term)).toBe(true));

  it.each(["Rustic edge 60x60", "Gradient", "Steppe", "Mosaico", "Modulo listello", "Lunaris Deco", "Listellato", "5x30", "Stone"])(
    "keeps %s", (term) => expect(isTileTrim(term)).toBe(false),
  );

  it("omits uncoded trim lines, trim-only sizes and ordinary product entries before generating pages or images", () => {
    const raw = edited(TILE_COLLECTED, (c) => {
      Object.assign(c, { products: [{ name: "Ang. Gradone 120 Sx", code: "X1", type: "Corner step" }] });
      c.collection.sizes.push({ ...c.collection.sizes[0]!, size: "Battiscopa 6x60", thickness: "20 mm" });
    });
    const site = {
      ...TILE_SIDECAR,
      decorLines: { one: { el: "Ειδικό τεμάχιο", en: "Special piece" }, other: { el: "Ειδικά τεμάχια", en: "Special pieces" } },
    };
    const digest = digestCollection(input(raw, site));
    expect(digest.products).toEqual([]);
    expect(digest.collection.facts).toEqual(TILE_SIDECAR.facts);
    expect(digest.collection.thickness).toEqual([8]);
    expect(JSON.stringify(digest.collection.formats)).not.toContain("Battiscopa");
    expect(raw.products).toHaveLength(1);
  });

  it("keeps the same words on fittings outside tiles", () => {
    const raw = edited(FAMILY_COLLECTED, (c) => { c.products[0]!.name = "Mixer trim"; });
    expect(digestCollection(input(raw, FAMILY_SIDECAR, FAMILY_BRAND_SIDECAR)).products[0]?.name).toBe("Mixer trim");
  });

  it("replays the archived Lunaris sheet with its mosaics and decor only", () => {
    const folder = "scraping/CERAMICA-SANT-AGOSTINO/LUNARIS";
    const read = (file: string): unknown => JSON.parse(readFileSync(folder + "/" + file, "utf8"));
    const source = input(read("data/collected.json"), read("data/site.json"), read("../brand.json"), folder);
    const digest = digestCollection({ ...source, taxonomy: [{ id: "tiles", subs: [{ id: "marble" }] }] });
    expect(digest.products.map((product) => product.name).sort()).toEqual(["Lunaris Deco", "Maxi Class", "Maxi Rete Kry", "Mosaico"]);
    expect(digest.collection).toEqual(JSON.parse(readFileSync("content/collections/ceramica-sant-agostino-lunaris.json", "utf8")));
  });
});
