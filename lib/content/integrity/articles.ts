// Integrity rule 3 for the articles a tile collection's picker selects (D-221): a decor's `variants` and a collection's
// `pieces`. Every colour they name is the collection's; every code names one article of the collection, whether a size,
// a decor or a special piece; a decor's variants are the articles of its size rows, no more and no fewer, each told
// apart by its colours in order and its finish, each with a picture of its own. And a record offers one file in each
// place of its page (`downloads[].slot`).
import { problem } from "../problems.ts";
import type { Problem } from "../problems.ts";
import type { Collection, FormatRow, Product } from "../schemas/index.ts";
import type { ContentSet } from "../source.ts";

type Variant = NonNullable<Product["variants"]>[number];

const codesOf = (rows: readonly FormatRow[]): string[] => rows.flatMap((row) => Object.values(row.codes).filter((code): code is string => code !== null));
const colourList = (ids: ReadonlySet<string>): string => (ids.size === 0 ? "none" : [...ids].join(", "));

/** One file in each place. */
function checkSlots(file: string, downloads: Collection["downloads"]): Problem[] {
  return downloads.flatMap((download, i) =>
    download.slot !== undefined && downloads.findIndex((other) => other.slot === download.slot) < i
      ? [problem(file, ["downloads", i, "slot"], "rule-3", `"${download.slot}" already holds a file: one file in each place`)]
      : [],
  );
}

/** A collection's pieces: ids once, its own colours, and codes no size, decor or other piece of the collection has. */
function checkPieces(file: string, data: Collection, decors: readonly Product[]): Problem[] {
  const colours = new Set(data.colours.map((colour) => colour.id));
  const taken = new Map<string, string>([
    ...codesOf(Object.values(data.formats).flat()).map((code) => [code, "a size of this collection"] as const),
    ...decors.flatMap((product) => codesOf(product.formats).map((code) => [code, product.id] as const)),
  ]);
  const pieces = data.pieces ?? [];
  return pieces.flatMap((piece, i) => [
    ...(pieces.findIndex((other) => other.id === piece.id) < i ? [problem(file, ["pieces", i, "id"], "rule-3", `"${piece.id}" is used by an earlier piece`)] : []),
    ...piece.articles.flatMap((article, j) => {
      const path = ["pieces", i, "articles", j];
      const owner = taken.get(article.code);
      taken.set(article.code, `the piece ${piece.id}`);
      return [
        ...(colours.has(article.colour) ? [] : [problem(file, [...path, "colour"], "rule-3", `"${article.colour}" is not a colour of this collection (${colourList(colours)})`)]),
        ...(owner === undefined ? [] : [problem(file, [...path, "code"], "rule-3", `"${article.code}" is already the code of ${owner}: one code names one article`)]),
      ];
    }),
  ]);
}

function checkVariants(file: string, data: Product, collection: Collection | undefined, others: ReadonlyMap<string, string>): Problem[] {
  const variants = data.variants;
  const finishes = new Set((variants ?? []).flatMap((variant) => (variant.finish === undefined ? [] : [variant.finish])));
  const installations = (data.installations ?? []).flatMap((example, i) =>
    example.finish === undefined || finishes.has(example.finish) ? [] : [problem(file, ["installations", i, "finish"], "rule-3", `"${example.finish}" is not a finish of this decor's variants (${colourList(finishes)})`)],
  );
  if (variants === undefined) return installations;
  if (collection === undefined) return [problem(file, ["variants"], "rule-3", "a decor's variants name the colours of its collection: this product has none"), ...installations];
  const colours = new Set(collection.colours.map((colour) => colour.id));
  const printed = new Set(codesOf(data.formats));
  const listed = new Set(variants.map((variant) => variant.code));
  const kind = (variant: Variant): string => JSON.stringify([variant.colours, variant.finish ?? null]);
  return [
    ...variants.flatMap((variant, i) => {
      const path = ["variants", i];
      const first = <T>(value: (entry: Variant) => T): number => variants.findIndex((entry) => value(entry) === value(variant));
      const owner = others.get(variant.code);
      return [
        ...variant.colours.flatMap((colour, j) => (colours.has(colour) ? [] : [problem(file, [...path, "colours", j], "rule-3", `"${colour}" is not a colour of ${collection.id} (${colourList(colours)})`)])),
        ...(first((entry) => entry.code) < i ? [problem(file, [...path, "code"], "rule-3", `"${variant.code}" is already variant ${first((entry) => entry.code)}`)] : []),
        ...(owner === undefined ? [] : [problem(file, [...path, "code"], "rule-3", `"${variant.code}" is already the code of ${owner}: one code names one article`)]),
        ...(printed.has(variant.code) ? [] : [problem(file, [...path, "code"], "rule-3", `"${variant.code}" is in no size row of this product`)]),
        ...(first(kind) < i ? [problem(file, path, "rule-3", `has the colours and the finish of variant ${first(kind)}: name the finish that tells them apart`)] : []),
        ...(variant.image.src !== null && first((entry) => entry.image.src) < i ? [problem(file, [...path, "image", "src"], "rule-3", `is the picture of variant ${first((entry) => entry.image.src)}: a variant shows exactly its own article`)] : []),
      ];
    }),
    ...[...printed].filter((code) => !listed.has(code)).map((code) => problem(file, ["variants"], "rule-3", `lacks ${code}, which a size row prints: list every article, or none`)),
    ...installations,
  ];
}

export function checkArticles(content: ContentSet): Problem[] {
  const collections = new Map(content.entities.collection.map(({ data }) => [data.id, data]));
  const products = content.entities.product.map(({ data }) => data);
  return [
    ...content.entities.collection.flatMap(({ file, data }) => [
      ...checkSlots(file, data.downloads),
      ...(data.pieces === undefined ? [] : checkPieces(file, data, products.filter((product) => product.collection === data.id))),
    ]),
    ...content.entities.product.flatMap(({ file, data }) => {
      const slots = checkSlots(file, data.downloads);
      if (data.variants === undefined && data.installations === undefined) return slots;
      const collection = data.collection === null ? undefined : collections.get(data.collection);
      const others = new Map<string, string>([
        ...codesOf(Object.values(collection?.formats ?? {}).flat()).map((code) => [code, "a size of the collection"] as const),
        ...products.filter((product) => product.collection === data.collection && product.id !== data.id).flatMap((product) => codesOf(product.formats).map((code) => [code, product.id] as const)),
      ]);
      return [...slots, ...checkVariants(file, data, collection, others)];
    }),
  ];
}
