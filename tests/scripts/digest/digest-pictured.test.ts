// What a picture shows, from the maker's own list for it (D-029): the sidecar's `pictured` carries the list whole and in
// order, with no role, and ties a row to an article only where exactly one collected article is titled as the entry.
// Pure: no file is read. Every value is invented.
import { describe, expect, it } from "vitest";
import { CollectionSchema } from "../../../lib/content/schemas/records.ts";
import { digestCollection } from "../../../scripts/lib/digest/digest.ts";
import { edited, input, TILE_COLLECTED, TILE_SIDECAR } from "./fixtures.ts";

type Collected = typeof TILE_COLLECTED;
type Sidecar = typeof TILE_SIDECAR & Record<string, unknown>;

/** The tile fixture with a room photograph the maker lists three articles for, and its articles by title. */
const LISTED = edited(TILE_COLLECTED as Collected, (c) => {
  (c.collection.images as unknown as object[]).push({ file: "images/t-p6-1.jpeg", url: null, pageUrl: null, sourceUrl: "Journal.pdf#page=6", kind: "ambient", caption: null, width: 3000, height: 2000, shown: ["Alba 5x30 cm", "Notte 5x30 cm", "Rosa 5x30 cm"] });
  Object.assign(c.collection, {
    articles: [
      { code: "TS01", title: "Alba 5x30 cm" },
      { code: "TS02", title: "Notte 5x30 cm" },
      { code: "TS04", title: "Notte 5x30 cm" },
      { code: "TS99", title: "Rosa 5x30 cm" },
    ],
  });
});

const ROWS = [{ printed: "Alba 5x30 cm", code: "TS01" }, { printed: "Notte 5x30 cm" }, { printed: "Rosa 5x30 cm" }];
const room = (rows: readonly object[] = ROWS) => ({
  file: "images/t-p6-1.jpeg",
  alt: { el: "Δωμάτιο με δάπεδο Tessera Alba", en: "A room with a Tessera Alba floor" },
  caption: "none",
  pictured: { proof: "The journal's list for the photograph.", rows },
});
/** The sidecar with the picture in the gallery; the articles are read for the ties only, so leftOut names them. */
const sidecar = (picture: object) =>
  edited(TILE_SIDECAR as Sidecar, (site) => {
    Object.assign(site.media, { gallery: [picture] });
    Object.assign(site, { leftOut: { "collection.articles": "Read to tie a picture's rows to their articles." } });
  });
const digest = (picture: object) => digestCollection(input(LISTED, sidecar(picture)));

describe("a picture's rows from the maker's list", () => {
  it("carries every entry as printed, with no role, and the code of the one article titled so", () => {
    const { collection } = digest(room());
    expect(collection.media.gallery?.[0]?.shown).toEqual([
      { product: "Alba 5x30 cm", size: null, code: "TS01" },
      { product: "Notte 5x30 cm", size: null },
      { product: "Rosa 5x30 cm", size: null },
    ]);
    expect(() => CollectionSchema.parse(collection)).not.toThrow();
  });

  it("refuses a list cut short, reordered or changed", () => {
    expect(() => digest(room(ROWS.slice(0, 2)))).toThrow(/pictured\.rows: must be the maker's list for images\/t-p6-1\.jpeg whole and in order/);
    expect(() => digest(room([ROWS[1], ROWS[0], ROWS[2]]))).toThrow(/whole and in order/);
  });

  it("refuses a code where two articles carry the title, or none does, or the article's code is another", () => {
    expect(() => digest(room([ROWS[0], { printed: "Notte 5x30 cm", code: "TS02" }, ROWS[2]]))).toThrow(/rows\[1\]\.code: 2 articles of collected\.json are titled «Notte 5x30 cm»/);
    expect(() => digest(room([{ printed: "Alba 5x30 cm", code: "TS03" }, ROWS[1], ROWS[2]]))).toThrow(/is TS01, not TS03/);
  });

  it("refuses an article that is not one of the collection's codes, nor of its products'", () => {
    expect(() => digest(room([ROWS[0], ROWS[1], { printed: "Rosa 5x30 cm", code: "TS99" }]))).toThrow(/TS99 is not one of this collection's codes/);
  });

  it("refuses rows beside a printed caption, unless the sidecar sets the caption aside", () => {
    expect(() => digest({ ...room(), caption: "rows", file: "images/t-p6-1.jpeg" })).not.toThrow();
    const captioned = edited(LISTED, (c) => Object.assign(c.collection.images[4] as object, { caption: "FLOOR: TESSERA Alba 5x30" }));
    expect(() => digestCollection(input(captioned, sidecar({ ...room(), caption: "rows" })))).toThrow(/has a printed caption/);
  });

  it("needs a proof: a tie without one is refused when the sidecar is read", () => {
    expect(() => digest({ ...room(), pictured: { rows: ROWS } })).toThrow(/proof/);
  });
});
