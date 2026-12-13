// The digest's two additions for the tile collection page (D-028): each colour's base colour and texture, stated by the
// sidecar and never cut out of a colour's name; and the gallery, the further room photographs after the hero and the
// card. Pure: no file is read. Every value is invented.
import { describe, expect, it } from "vitest";
import { CollectionSchema } from "../../../lib/content/schemas/records.ts";
import { digestCollection } from "../../../scripts/lib/digest/digest.ts";
import { edited, input, TILE_COLLECTED, TILE_SIDECAR } from "./fixtures.ts";

type Collected = typeof TILE_COLLECTED;
type Sidecar = typeof TILE_SIDECAR & Record<string, unknown>;

/** The tile fixture with each colour printed under a heading, and a sentence that names two textures. */
const GROUPED = edited(TILE_COLLECTED as Collected, (c) => {
  Object.assign(c.collection.colours[0] as object, { group: "Chiaro" });
  Object.assign(c.collection.colours[1] as object, { group: "Scuro" });
  (c.collection.features as unknown as object[]).push({ lang: "en", text: "Two textures: Liscia and Rigata.", sourceUrl: "Journal.pdf#page=3" });
});

const TEXTURES = [
  { name: "Liscia", colours: ["Alba"], proof: "Printed beside Alba on page 4." },
  { name: "Rigata", colours: ["Notte"], proof: "Printed beside Notte on page 4." },
];

const grouped = (change: (site: Sidecar) => void = () => {}) =>
  digestCollection(
    input(
      GROUPED,
      edited(TILE_SIDECAR as Sidecar, (site) => {
        Object.assign(site, { bases: { proof: "The colours are printed under two headings." }, textures: TEXTURES });
        change(site);
      }),
    ),
  );

describe("base colours and textures", () => {
  it("gives each colour the heading it is printed under and the texture the sidecar lists it in", () => {
    const { collection } = grouped();
    expect(collection.colours.map(({ id, base, texture }) => ({ id, base, texture }))).toEqual([
      { id: "alba", base: "Chiaro", texture: "Liscia" },
      { id: "notte", base: "Scuro", texture: "Rigata" },
    ]);
    expect(() => CollectionSchema.parse(collection)).not.toThrow();
  });

  it("writes neither when the sidecar asks for neither, as for every record before", () => {
    const { collection } = digestCollection(input(TILE_COLLECTED, TILE_SIDECAR));
    expect(collection.colours.every((colour) => !("base" in colour) && !("texture" in colour))).toBe(true);
  });

  it("asks for the printed headings to be named in leftOut when the record does not show them", () => {
    expect(() => digestCollection(input(GROUPED, TILE_SIDECAR))).toThrow(/collection\.colours\[\]\.group/);
  });

  it("refuses a texture collected.json does not print", () => {
    expect(() => grouped((site) => Object.assign(site, { textures: [{ ...TEXTURES[0], name: "Velluto" }, TEXTURES[1]] }))).toThrow(/textures\[0\]\.name: "Velluto" is not printed/);
  });

  it("refuses a texture read out of part of a word", () => {
    expect(() => grouped((site) => Object.assign(site, { textures: [{ ...TEXTURES[0], name: "Lisc" }, TEXTURES[1]] }))).toThrow(/"Lisc" is not printed/);
  });

  it("refuses a colour in no texture, in two, or not of the record", () => {
    expect(() => grouped((site) => Object.assign(site, { textures: [TEXTURES[0]] }))).toThrow(/"Notte" is in no texture/);
    expect(() => grouped((site) => Object.assign(site, { textures: [TEXTURES[0], { ...TEXTURES[1], colours: ["Notte", "Alba"] }] }))).toThrow(/"Alba" is already in the texture "Liscia"/);
    expect(() => grouped((site) => Object.assign(site, { textures: [TEXTURES[0], { ...TEXTURES[1], colours: ["Notte", "Rosa"] }] }))).toThrow(/"Rosa" is not a colour of the record/);
  });

  it("refuses base colours where a colour is printed under no heading", () => {
    const noHeading = edited(GROUPED, (c) => Object.assign(c.collection.colours[1] as object, { group: null }));
    const site = edited(TILE_SIDECAR as Sidecar, (s) => Object.assign(s, { bases: { proof: "Headings." } }));
    expect(() => digestCollection(input(noHeading, site))).toThrow(/collection\.colours\[1\]\.group: "Notte" is printed under no heading/);
  });

  it("groups colours only: refused where the options are the surfaces", () => {
    expect(() => grouped((site) => Object.assign(site, { options: "surfaces", surfaces: [], optionImages: [] }))).toThrow(/only with the options colours/);
  });
});

/** The tile fixture with a third room photograph. */
const WITH_ROOM = edited(TILE_COLLECTED as Collected, (c) => {
  (c.collection.images as unknown as object[]).push({ file: "images/t-p6-1.jpeg", url: null, pageUrl: null, sourceUrl: "Journal.pdf#page=6", kind: "ambient", caption: null, width: 3000, height: 2000 });
});

const withGallery = (gallery: readonly object[]) => digestCollection(input(WITH_ROOM, edited(TILE_SIDECAR as Sidecar, (site) => Object.assign(site.media, { gallery }))));

describe("the gallery", () => {
  const room = { file: "images/t-p6-1.jpeg", alt: { el: "Μπάνιο με τοίχο Tessera Alba", en: "A bathroom with a Tessera Alba wall" }, caption: "none" };

  it("writes each further photograph as the hero is written, fitted, and plans its picture", () => {
    const digest = withGallery([room]);
    expect(digest.collection.media.gallery).toEqual([
      { src: "/media/brand-test/tessera/t-p6-1.webp", width: 1600, height: 1067, alt: room.alt, rights: "review" },
    ]);
    expect(digest.pictures.map((job) => job.from)).toContain("images/t-p6-1.jpeg");
    expect(() => CollectionSchema.parse(digest.collection)).not.toThrow();
  });

  it("is left out of the record when the sidecar names none", () => {
    expect(digestCollection(input(WITH_ROOM, TILE_SIDECAR)).collection.media).not.toHaveProperty("gallery");
  });

  it("refuses the card's or the hero's photograph, and one named twice", () => {
    expect(() => withGallery([{ ...room, file: "images/t-p2-1.jpeg" }])).toThrow(/media\.gallery\[0\]\.file: images\/t-p2-1\.jpeg is already the card, the hero/);
    expect(() => withGallery([room, room])).toThrow(/media\.gallery\[1\]\.file: images\/t-p6-1\.jpeg is already media\.gallery\[0\]/);
  });

  it("refuses a file collected.json does not list", () => {
    expect(() => withGallery([{ ...room, file: "images/t-p9-9.jpeg" }])).toThrow(/media\.gallery\[0\]\.file/);
  });
});
