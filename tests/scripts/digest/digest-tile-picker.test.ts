// What a tile collection's picker needs of the digest (D-221): a decor's articles with their cut-outs and examples, the
// special pieces nested in the collection's record, a room shown by a stored copy, a size's outline, the places of the
// files; and the refusals that keep each tied to what collected.json prints. Every value here is invented.
import { describe, expect, it } from "vitest";
import { CollectionSchema, ProductSchema } from "../../../lib/content/schemas/records.ts";
import { storedPaths } from "../../../scripts/digest-collected.ts";
import { digestCollection } from "../../../scripts/lib/digest/digest.ts";
import { edited, input, TILE_COLLECTED, TILE_SIDECAR } from "./fixtures.ts";

const FOLDER = "scraping/BRAND-TEST/TESSERA";
const tile = (collected: unknown, site: unknown) => digestCollection(input(collected, site, undefined, FOLDER));
const row = (name: string, code: string, family: string, kind: string, image: string | null, surface = "Matte") => ({ name, size: "10x30", thickness: "9 mm", surface, code, image, family, kind, sourceUrl: "Journal.pdf#page=7" });
const copy = (el: string, en: string) => ({ el, en });
const stored = (name: string) => ({ src: `/media/brand-test/tessera/${name}`, width: 400, height: 300 });

const COLLECTED = edited(TILE_COLLECTED, (c) => {
  Object.assign(c.collection, {
    decors: [
      row("Riga Alba-Notte", "TR01", "Riga", "decor", "images/riga.jpg"),
      row("Riga Notte-Alba", "TR02", "Riga", "decor", null),
      row("Step Alba", "TS91", "Step", "special", "images/step.png"),
      row("Step Notte", "TS92", "Step", "special", "images/step.png"),
    ],
  });
  for (const file of ["images/riga.jpg", "images/step.png"]) c.collection.images.push({ file, url: null, pageUrl: null, sourceUrl: "Journal.pdf#page=7", kind: "product", caption: null, width: 600, height: 300 });
});
const SITE = edited(TILE_SIDECAR, (s) => {
  Object.assign(s, {
    decorProducts: {
      by: "family",
      types: { Riga: copy("Διακοσμητικό", "Decor"), Step: copy("Σκαλοπάτι", "Step") },
      imageMode: "isolated",
      proof: "Each card prints its own photograph.",
      shared: { Step: "One drawing." },
      cutouts: { made: "Cut out.", pictures: { TR01: stored("cutout-tr01.webp"), TR02: { ...stored("cutout-tr02.webp"), made: "Cut from page 7.", limited: copy("Μικρό δείγμα.", "A small sample."), pdfPage: 7 } } },
      installations: { Riga: [{ ...stored("laid-8.jpg"), made: "Page 8.", alt: copy("Παράδειγμα", "An example"), pdfPage: 8 }] },
    },
    pieces: { by: "family", proof: "The page lists them.", families: [{ family: "Step", id: "step", name: copy("Σκαλοπάτι", "Step"), drawing: { file: "images/step.png", alt: copy("Σχέδιο", "Drawing") } }] },
  });
  Object.assign(s.glossary, { Matte: "Ματ" });
  Object.assign(s, { leftOut: { "collection.decors[].kind": "Each family names its type." } });
});
const change = (edit: (site: any) => void) => () => tile(COLLECTED, edited(SITE, edit)); // eslint-disable-line @typescript-eslint/no-explicit-any

describe("a tile collection's picker, from the sidecar", () => {
  it("lists a decor's articles with their colours in the printed order, their own pictures and what those are made from", () => {
    const [riga, ...others] = tile(COLLECTED, SITE).products;
    expect(others).toEqual([]);
    expect(riga?.variants?.map(({ code, colours, limited, image }) => [code, colours, limited?.en, image.src, image.pdfPage, image.alt.en])).toEqual([
      ["TR01", ["alba", "notte"], undefined, "/media/brand-test/tessera/cutout-tr01.webp", undefined, "Riga Alba-Notte, decor"],
      ["TR02", ["notte", "alba"], "A small sample.", "/media/brand-test/tessera/cutout-tr02.webp", 7, "Riga Notte-Alba, decor"],
    ]);
    expect(riga?.installations?.map(({ image }) => image.pdfPage)).toEqual([8]);
    expect(() => ProductSchema.parse(riga)).not.toThrow();
  });

  it("holds the special pieces in the collection's record alone, and plans their drawing but no stored picture", () => {
    const { collection, pictures } = tile(COLLECTED, SITE);
    expect(collection.pieces?.map(({ id, articles }) => [id, articles.map(({ code, colour, surface }) => [code, colour, surface])])).toEqual([["step", [["TS91", "alba", "Matte"], ["TS92", "notte", "Matte"]]]]);
    expect(pictures.map((job) => job.to)).toContain("/media/brand-test/tessera/step.webp");
    expect(pictures.some((job) => /cutout|laid/.test(job.to))).toBe(false);
    expect(() => CollectionSchema.parse(collection)).not.toThrow();
  });

  it("shows a stored copy in place of a photograph, with its page, and plans no file for it", () => {
    const { collection, pictures } = tile(COLLECTED, edited(SITE, (s) => Object.assign(s.media.card, { stored: stored("room-840.webp"), pdfPage: 12 })));
    expect(collection.media.card).toMatchObject({ ...stored("room-840.webp"), pdfPage: 12 });
    expect(pictures.map((job) => job.to)).toEqual(expect.not.arrayContaining(["/media/brand-test/tessera/room-840.webp"]));
  });

  it("names every stored file, so that a rerun removes none", () => {
    expect(storedPaths(SITE)).toEqual(["cutout-tr01.webp", "cutout-tr02.webp", "laid-8.jpg"].map((name) => stored(name).src));
  });

  it.each([
    ["a family with some articles' cut-outs only", change((s) => delete s.decorProducts.cutouts.pictures.TR02), /"Riga" has no cut-out of TR02/],
    ["a cut-out of no article", change((s) => (s.decorProducts.cutouts.pictures.TR09 = stored("x.webp"))), /pictures\["TR09"\]: no decor row/],
    ["examples of no family", change((s) => (s.decorProducts.installations = { Onda: s.decorProducts.installations.Riga })), /installations\["Onda"\]: no decor row/],
    ["an example's finish where the family prints one", change((s) => (s.decorProducts.installations.Riga[0].finish = "Matte")), /"Matte" is not one of several surfaces/],
    ["a piece's drawing its rows are not printed with", change((s) => (s.pieces.families[0].drawing.file = "images/riga.jpg")), /TS91\) is printed with images\/step\.png, not images\/riga\.jpg/],
    ["a piece no row prints", change((s) => (s.pieces.families[0].family = "Skirting")), /no decor row the record may show prints family "Skirting"/],
    ["the outline of a size no row prints", change((s) => (s.shapes = [{ size: "Esagono 1x1", shape: "hexagon", proof: "x" }])), /shapes\[0\]\.size: no size row/],
  ])("refuses %s", (_, run, message) => {
    expect(run).toThrow(message);
  });

  it("gives a printed size its outline", () => {
    const size = TILE_COLLECTED.collection.sizes[0]?.size ?? "";
    const { collection } = tile(COLLECTED, edited(SITE, (s) => Object.assign(s, { shapes: [{ size, shape: "hexagon", proof: "The page's drawing." }] })));
    const shapes = Object.values(collection.formats).flat().map((row) => row.shape);
    expect(shapes).toContain("hexagon");
  });
});
