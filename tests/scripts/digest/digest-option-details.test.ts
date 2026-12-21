// What a colour carries beyond its sample (D-188): the sidecar's optionDetails, by the colour's printed name, gives it
// Afoi Deli's short description (with what it was checked against), the maker's whole-slab photograph and its still
// life, each a picture collected.json lists with its alt text (scripts/lib/digest/range.ts, optionDetails). A name no
// colour has, a colour named twice, an empty entry, a description without its source and a picture collected.json does
// not list are refused. Every value here is invented.
import { describe, expect, it } from "vitest";
import { digestCollection } from "../../../scripts/lib/digest/digest.ts";
import { edited, input, TILE_COLLECTED, TILE_SIDECAR } from "./fixtures.ts";

type Loose = Record<string, unknown>;
const collectionOf = (copy: unknown): Loose => (copy as { collection: Loose }).collection;

const SLAB = { file: "images/alba-slab.jpg", url: null, pageUrl: null, sourceUrl: "https://www.example.org/tessera/alba", kind: "ambient", caption: null, width: 1800, height: 1200 };
const STILL = { file: "images/alba-still.jpg", url: null, pageUrl: null, sourceUrl: "https://www.example.org/tessera/alba", kind: "ambient", caption: null, width: 1800, height: 1800 };
const COLLECTED = edited(TILE_COLLECTED, (copy) => {
  const collection = collectionOf(copy);
  collection.images = [...(collection.images as unknown[]), SLAB, STILL];
});

const DESC = { el: "Λευκή βάση με ανοιχτές ψηφίδες.", en: "Pale chips on a white ground." };
const SOURCE = "Checked against the colour's page (https://www.example.org/tessera/alba).";
const ALT_SLAB = { el: "Ολόκληρη πλάκα Alba", en: "A whole Alba slab" };
const ALT_STILL = { el: "Δείγμα Alba με ύφασμα", en: "An Alba sample beside a fabric" };

const describing = (entries: readonly Loose[]) =>
  edited(TILE_SIDECAR, (copy) => {
    (copy as Loose).optionDetails = entries;
  });
const digestOf = (site: unknown) => digestCollection(input(COLLECTED, site));

describe("a colour's description, whole slab and still life (optionDetails)", () => {
  it("are written onto the colour, and their pictures are written", () => {
    const digest = digestOf(describing([{ option: "Alba", desc: DESC, source: SOURCE, slab: { file: "images/alba-slab.jpg", alt: ALT_SLAB }, still: { file: "images/alba-still.jpg", alt: ALT_STILL } }]));
    const alba = digest.collection.colours.find((colour) => colour.id === "alba");
    expect(alba?.desc).toEqual(DESC);
    expect(alba?.slab).toMatchObject({ src: "/media/brand-test/tessera/alba-slab.webp", width: 1600, height: 1067, alt: ALT_SLAB });
    expect(alba?.still).toMatchObject({ src: "/media/brand-test/tessera/alba-still.webp", width: 1600, height: 1600, alt: ALT_STILL });
    expect(digest.pictures.map((picture) => picture.from)).toEqual(expect.arrayContaining(["images/alba-slab.jpg", "images/alba-still.jpg"]));
    const notte = digest.collection.colours.find((colour) => colour.id === "notte");
    expect(notte).not.toHaveProperty("desc");
    expect(notte).not.toHaveProperty("slab");
  });

  it("leave every colour as before where the sidecar gives none", () => {
    const before = digestOf(TILE_SIDECAR).collection.colours;
    expect(before.every((colour) => !("desc" in colour) && !("slab" in colour) && !("still" in colour))).toBe(true);
  });

  it.each([
    ["a name no colour has", [{ option: "Rosa", desc: DESC, source: SOURCE }], /optionDetails\[0\]\.option: "Rosa" is no colour of the record/u],
    ["a colour named twice", [{ option: "Alba", desc: DESC, source: SOURCE }, { option: "Alba", slab: { file: "images/alba-slab.jpg", alt: ALT_SLAB } }], /optionDetails\[1\]\.option: "Alba" is named twice/u],
    ["an entry that gives nothing", [{ option: "Alba" }], /optionDetails\[0\]: gives no desc, slab or still/u],
    ["a description without its source", [{ option: "Alba", desc: DESC }], /optionDetails\[0\]\.source: a desc names what it was checked against/u],
    ["a source without a description", [{ option: "Alba", source: SOURCE, slab: { file: "images/alba-slab.jpg", alt: ALT_SLAB } }], /optionDetails\[0\]\.source: a desc names what it was checked against/u],
    ["a picture collected.json does not list", [{ option: "Alba", slab: { file: "images/nowhere.jpg", alt: ALT_SLAB } }], /optionDetails\[0\]\.slab\.file/u],
  ])("refuse %s", (_, entries, message) => {
    expect(() => digestOf(describing(entries))).toThrow(message);
  });
});
