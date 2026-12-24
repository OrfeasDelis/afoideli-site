// npm run coverage -- --tiles: what each tile collection holds of what its picker shows (D-221) and no lock's field can
// say, because a gap is a gap only for some: which decor articles have a picture of their own and colours the collection
// has, which printed size words name an outline the record does not hold, whether the opening photograph is wide enough,
// which photographs name exact articles, and which files have their place. Pure, from the records alone; it proposes, and
// changes nothing. A colour or an outline is read from the printed words only, so each is to be checked at the source.
import type { z } from "zod";
import type { TileShape } from "../../../lib/content/constants.ts";
import type { CollectionSchema, ProductSchema } from "../../../lib/content/schemas/records.ts";

type Collection = z.output<typeof CollectionSchema>;
type Product = z.output<typeof ProductSchema>;
type Printed = string | { readonly el: string; readonly en: string };

/** The least width of an opening photograph that can also open the category page. */
export const HERO_WIDTH = 1200;

const WORDS: readonly (readonly [TileShape, RegExp])[] = [
  ["hexagon", /(?<!\p{L})(?:hex|hexa|hexagon(?:al)?|esagon[aoei]\p{L}*|hexágono|εξάγων\p{L}*)(?!\p{L})/iu],
  ["triangle", /(?<!\p{L})(?:triangol[oi]|triangles?|triángulo|τρίγων\p{L}*)(?!\p{L})/iu],
  ["diamond", /(?<!\p{L})(?:romb[oi]|losang\p{L}*|rhombus|diamond|ρόμβ\p{L}*)(?!\p{L})/iu],
  ["round", /(?<!\p{L})(?:tond[oi]|round|circle|κύκλ\p{L}*)(?!\p{L})/iu],
];

const english = (value: Printed): string => (typeof value === "string" ? value : value.en);

/** The outline a printed size or name says in words; null where it says none. */
export function shapeWord(printed: string): TileShape | null {
  return WORDS.find(([, word]) => word.test(printed))?.[0] ?? null;
}

/** The collection's colours a finish's printed name gives, in its order; null where any part of it is no such colour. */
export function coloursNamed(name: string, colours: Collection["colours"]): readonly string[] | null {
  const find = (part: string) => colours.find((colour) => english(colour.name).toLowerCase() === part.trim().toLowerCase())?.id;
  const whole = find(name);
  if (whole !== undefined) return [whole];
  const parts = name.split(/\s*[-/+]\s*/u).map(find);
  return parts.length > 1 && parts.every((id): id is string => id !== undefined) ? parts : null;
}

export interface TileReadiness {
  readonly id: string;
  /** The decor products, how many list their articles as `variants`, and their finishes: all, with a picture no other finish shows, with colours of the collection. */
  readonly decors: { readonly products: number; readonly listed: number; readonly finishes: number; readonly ownPicture: number; readonly mapped: number; readonly ready: number };
  /** The printed sizes or decor names that say an outline the record does not hold, each with the outline. */
  readonly shapes: readonly { readonly where: string; readonly printed: string; readonly shape: TileShape }[];
  readonly heroWidth: number | null;
  readonly photographs: { readonly total: number; readonly withCodes: number };
  readonly pieces: number;
  readonly slots: readonly string[];
}

export function tileReadiness(collection: Collection, products: readonly Product[]): TileReadiness {
  const own = products.filter((product) => product.collection === collection.id);
  const finishes = own.flatMap((product) =>
    product.finishes.map((finish) => {
      const picture = finish.image !== undefined && product.finishes.filter((other) => other.image === finish.image).length === 1;
      return { product: product.id, picture, colours: coloursNamed(english(finish.name), collection.colours) };
    }),
  );
  const ready = own.filter((product) => {
    const rows = finishes.filter((finish) => finish.product === product.id);
    return rows.length > 0 && rows.every((row) => row.picture && row.colours !== null);
  });
  const said = (where: string, printed: string, held: boolean) => {
    const shape = held ? null : shapeWord(printed);
    return shape === null ? [] : [{ where, printed, shape }];
  };
  const { card, hero, portraits, wide, gallery } = collection.media;
  const photographs = [card, hero, ...(portraits ?? []), wide, ...(gallery ?? [])].flatMap((image) => (image?.src == null ? [] : [image]));
  return {
    id: collection.id,
    decors: {
      products: own.length,
      listed: own.filter((product) => product.variants !== undefined).length,
      finishes: finishes.length,
      ownPicture: finishes.filter((finish) => finish.picture).length,
      mapped: finishes.filter((finish) => finish.colours !== null).length,
      ready: ready.length,
    },
    shapes: [
      ...Object.values(collection.formats).flat().flatMap((row) => said("size", english(row.format), row.shape !== undefined)),
      ...own.flatMap((product) => product.formats.flatMap((row) => said(product.id, `${product.name}, ${english(row.format)}`, row.shape !== undefined))),
    ].filter((entry, at, all) => all.findIndex((other) => other.where === entry.where && other.printed === entry.printed) === at),
    heroWidth: hero?.src == null ? null : hero.width,
    photographs: { total: photographs.length, withCodes: photographs.filter((image) => image.shown?.some((row) => row.code !== undefined)).length },
    pieces: collection.pieces?.length ?? 0,
    slots: collection.downloads.flatMap((download) => (download.slot === undefined ? [] : [download.slot])),
  };
}

/** The report: the totals, then a line per collection that has decors or an outline in words, or a small opening photograph. */
export function tilesText(rows: readonly TileReadiness[]): string {
  const sum = (value: (row: TileReadiness) => number): number => rows.reduce((total, row) => total + value(row), 0);
  const narrow = rows.filter((row) => row.heroWidth !== null && row.heroWidth < HERO_WIDTH);
  const lines = [
    `Tiles' picker (D-221): ${rows.length} collection(s)`,
    `  decor products ${sum((row) => row.decors.products)}, of which list their articles ${sum((row) => row.decors.listed)}`,
    `  decor finishes ${sum((row) => row.decors.finishes)}: with a picture of their own ${sum((row) => row.decors.ownPicture)}, with colours of the collection ${sum((row) => row.decors.mapped)}`,
    `  decor products whose every finish has both: ${sum((row) => row.decors.ready)}`,
    `  opening photograph: none ${rows.filter((row) => row.heroWidth === null).length}, under ${HERO_WIDTH} px wide ${narrow.length}`,
    `  photographs ${sum((row) => row.photographs.total)}, naming an exact article ${sum((row) => row.photographs.withCodes)}`,
    `  collections with special pieces ${rows.filter((row) => row.pieces > 0).length}, with both files in their place ${rows.filter((row) => row.slots.length === 2).length}`,
    `  outlines said in words and not held: ${sum((row) => row.shapes.length)}`,
  ];
  const detail = rows.flatMap((row) => [
    ...(row.decors.products === 0 ? [] : [`  ${row.id}: ${row.decors.products} decor product(s), listed ${row.decors.listed}, ready ${row.decors.ready}; finishes ${row.decors.finishes}, own picture ${row.decors.ownPicture}, colours ${row.decors.mapped}`]),
    ...row.shapes.map((entry) => `  ${row.id}: ${entry.where === "size" ? "" : `${entry.where}, `}«${entry.printed}»: ${entry.shape}`),
    ...(row.heroWidth !== null && row.heroWidth < HERO_WIDTH ? [`  ${row.id}: the opening photograph is ${row.heroWidth} px wide`] : []),
  ]);
  return [...lines, "", ...detail].join("\n");
}
