// Integrity rule 3: the keys inside a record name the record's own options and surfaces.
// `FormatRow.codes` keys are option ids (colours on a collection, finishes on a product); `formats` keys and the
// inner keys of `material` are surface ids, or the single key "_" without surfaces; `material`'s outer keys are colour
// ids; every row label is a badge of the record's legend; a technical row has one value per column. Option and
// surface ids are unique within the record, so that each key names one option. A collection's colours carry a base
// colour and a texture all or none, and its gallery repeats no picture. A shading collection's settings and pattern
// name its own products, finishes and pictures (D-194).
import { NO_SURFACE } from "../constants.ts";
import { problem } from "../problems.ts";
import type { PathSegment, Problem } from "../problems.ts";
import type { Collection, FormatLegend, FormatRow, Product, ShownRow, TechTable } from "../schemas/index.ts";
import { isImageRef, walk } from "./walk.ts";
import type { ContentSet } from "../source.ts";
import { checkSeparate } from "./separate.ts";

function list(ids: Iterable<string>): string {
  const all = [...ids];
  return all.length ? all.join(", ") : "none";
}

function duplicates(file: string, items: readonly { readonly id: string }[], field: string): Problem[] {
  return items.flatMap((item, i) =>
    items.findIndex((other) => other.id === item.id) < i
      ? [problem(file, [field, i, "id"], "rule-3", `"${item.id}" is used by an earlier entry: ids are unique within the record`)]
      : [],
  );
}

function checkRows(
  file: string,
  base: readonly PathSegment[],
  rows: readonly FormatRow[],
  options: ReadonlySet<string>,
  legend: readonly FormatLegend[],
  optionWord: string,
): Problem[] {
  const badges = new Set(legend.map((entry) => entry.badge));
  return rows.flatMap((row, i) => [
    ...Object.keys(row.codes)
      .filter((code) => !options.has(code))
      .map((code) => problem(file, [...base, i, "codes", code], "rule-3", `"${code}" is not a ${optionWord} of this record (${list(options)})`)),
    ...(row.label === undefined || badges.has(row.label)
      ? []
      : [problem(file, [...base, i, "label"], "rule-3", `"${row.label}" is not a badge of the record's formatLegend (${list(badges)})`)]),
  ]);
}

function checkTechnical(file: string, technical: TechTable | undefined): Problem[] {
  if (!technical) return [];
  const columns = technical.columns.length;
  return technical.rows.flatMap((row, i) =>
    row.values.length === columns
      ? []
      : [problem(file, ["technical", "rows", i, "values"], "rule-3", `${row.values.length} values for ${columns} columns: one value per column`)],
  );
}

function surfaceKeyProblem(file: string, path: readonly PathSegment[], key: string, surfaces: ReadonlySet<string>): Problem[] {
  if (surfaces.size === 0) {
    return key === NO_SURFACE ? [] : [problem(file, path, "rule-3", `the collection has no surfaces, so the only key is "${NO_SURFACE}"`)];
  }
  if (surfaces.has(key)) return [];
  const message =
    key === NO_SURFACE
      ? `"${NO_SURFACE}" stands for no surfaces, but the collection has surfaces (${list(surfaces)})`
      : `"${key}" is not a surface of this collection (${list(surfaces)})`;
  return [problem(file, path, "rule-3", message)];
}

/** Each colour chart's id once, and an option's chart one of the record's charts. */
function checkCharts(file: string, data: Collection): Problem[] {
  const charts = data.charts ?? [];
  const ids = new Set(charts.map((chart) => chart.id));
  return [
    ...duplicates(file, charts, "charts"),
    ...data.colours.flatMap((colour, i) =>
      colour.chart === undefined || ids.has(colour.chart)
        ? []
        : [problem(file, ["colours", i, "chart"], "rule-3", `"${colour.chart}" is not a colour chart of this collection (${list(ids)})`)],
    ),
  ];
}

/** The colours of a collection's card (`coverColours`, D-224) are colours of the collection. */
function checkCover(file: string, data: Collection): Problem[] {
  const ids = new Set(data.colours.map((colour) => colour.id));
  return (data.coverColours ?? []).flatMap((id, i) =>
    ids.has(id) ? [] : [problem(file, ["coverColours", i], "rule-3", `"${id}" is not a colour of this collection (${list(ids)})`)],
  );
}

/** A base colour and a texture are given to every colour of the record or to none: the page groups all of them, or none. */
function checkColourGroups(file: string, data: Collection): Problem[] {
  return (["base", "texture"] as const).flatMap((key) => {
    const given = data.colours.filter((colour) => colour[key] !== undefined).length;
    if (given === 0 || given === data.colours.length) return [];
    return data.colours.flatMap((colour, i) =>
      colour[key] === undefined ? [problem(file, ["colours", i, key], "rule-3", `${given} of the ${data.colours.length} colours name a ${key}: give every colour one, or none`)] : [],
    );
  });
}

/**
 * A collection's grades of wood (D-191): each id once; with grades, every size row names one of them, and each format
 * and grade is one row; without, no row names a grade.
 */
function checkGrades(file: string, data: Collection): Problem[] {
  const grades = data.grades ?? [];
  const ids = new Set(grades.map((grade) => grade.id));
  const rows = Object.entries(data.formats).flatMap(([key, list]) => list.map((row, i) => ({ key, i, row })));
  const seen = new Set<string>();
  return [
    ...duplicates(file, grades, "grades"),
    ...rows.flatMap(({ key, i, row }) => {
      const path = ["formats", key, i, "grade"];
      if (row.grade === undefined) return grades.length === 0 ? [] : [problem(file, path, "rule-3", `the record has grades (${list(ids)}): every size row names the grade its codes are printed under`)];
      if (!ids.has(row.grade)) return [problem(file, path, "rule-3", `"${row.grade}" is not a grade of this record (${list(ids)})`)];
      const format = typeof row.format === "string" ? row.format : row.format.en;
      const pair = `${key} ${format} ${row.grade}`;
      if (seen.has(pair)) return [problem(file, path, "rule-3", `${format} in "${row.grade}" is already an earlier row: one row per format and grade`)];
      seen.add(pair);
      return [];
    }),
  ];
}

/** The gallery's photographs follow the hero and the card: none repeats a picture of another slot, or of the gallery. */
function checkGallery(file: string, data: Collection): Problem[] {
  const { card, hero, portraits, wide, gallery } = data.media;
  const slots = [card, hero, ...(portraits ?? []), wide].flatMap((image) => (image?.src == null ? [] : [image.src]));
  return (gallery ?? []).flatMap((image, i) => {
    if (image.src === null) return [];
    if (slots.includes(image.src)) return [problem(file, ["media", "gallery", i, "src"], "rule-3", `${image.src} is already the record's card, hero, a portrait or the wide photograph: the gallery holds the further photographs only`)];
    const first = (gallery ?? []).findIndex((other) => other.src === image.src);
    return first < i ? [problem(file, ["media", "gallery", i, "src"], "rule-3", `${image.src} is already photograph ${first} of the gallery`)] : [];
  });
}

function checkCollection(file: string, data: Collection): Problem[] {
  const colours = new Set(data.colours.map((colour) => colour.id));
  const surfaces = new Set(data.surfaces.map((surface) => surface.id));
  const formats = Object.entries(data.formats).flatMap(([key, rows]) => [
    ...surfaceKeyProblem(file, ["formats", key], key, surfaces),
    ...checkRows(file, ["formats", key], rows, colours, data.formatLegend, "colour"),
  ]);
  const material = Object.entries(data.material).flatMap(([colour, bySurface]) =>
    colours.has(colour)
      ? Object.keys(bySurface).flatMap((key) => surfaceKeyProblem(file, ["material", colour, key], key, surfaces))
      : [problem(file, ["material", colour], "rule-3", `"${colour}" is not a colour of this collection (${list(colours)})`)],
  );
  return [
    ...duplicates(file, data.colours, "colours"),
    ...duplicates(file, data.surfaces, "surfaces"),
    ...formats,
    ...material,
    ...checkTechnical(file, data.technical),
    ...checkCharts(file, data),
    ...checkCover(file, data),
    ...checkColourGroups(file, data),
    ...checkGallery(file, data),
    ...(data.doorDetails ?? []).flatMap((door, i) => [
      ...door.colours.flatMap((colour, j) =>
        colours.has(colour) ? [] : [problem(file, ["doorDetails", i, "colours", j], "rule-3", `"${colour}" is not a colour of this collection (D-197)`)],
      ),
    ]),
    ...duplicates(file, data.doorDetails ?? [], "doorDetails"),
    ...checkGrades(file, data),
  ];
}

/** A finish's `image` is a position in the product's gallery. */
function checkFinishImages(file: string, data: Product): Problem[] {
  const count = data.gallery.length;
  const where = count === 0 ? "its gallery is empty" : `its gallery holds ${count} (positions 0 to ${count - 1})`;
  return data.finishes.flatMap((finish, i) =>
    finish.image === undefined || finish.image < count
      ? []
      : [problem(file, ["finishes", i, "image"], "rule-3", `"${finish.image}" is not a photograph of this product: ${where}`)],
  );
}

/** A preview's front view is a picture of the product's own gallery (D-111). */
function checkPreview(file: string, data: Product): Problem[] {
  if (data.preview === undefined) return [];
  const count = data.gallery.length;
  const picture = data.gallery[data.preview.image];
  if (picture === undefined) {
    const where = count === 0 ? "its gallery is empty" : `its gallery holds ${count} (positions 0 to ${count - 1})`;
    return [problem(file, ["preview", "image"], "rule-3", `"${data.preview.image}" is not a photograph of this product: ${where}`)];
  }
  if (picture.src === null) return [problem(file, ["preview", "image"], "rule-3", `photograph ${data.preview.image} has no file: a preview is traced on a picture`)];
  return picture.src === data.preview.src ? [] : [problem(file, ["preview", "src"], "rule-3", `"${data.preview.src}" is not photograph ${data.preview.image} of this product: the tracing belongs to one picture`)];
}

/** A piece is not an option of itself (D-222); that each option exists is rule 2's. */
function checkOptions(file: string, data: Product): Problem[] {
  return (data.options ?? []).flatMap((option, i) => (option.product.id === data.id ? [problem(file, ["options", i, "product", "id"], "rule-3", "a piece is not an option of itself")] : []));
}

function checkProduct(file: string, data: Product): Problem[] {
  const finishes = new Set(data.finishes.map((finish) => finish.id));
  return [
    ...duplicates(file, data.finishes, "finishes"),
    ...checkRows(file, ["formats"], data.formats, finishes, data.formatLegend, "finish"),
    // Grades are a collection's (D-191): a product's size row names none.
    ...data.formats.flatMap((row, i) => (row.grade === undefined ? [] : [problem(file, ["formats", i, "grade"], "rule-3", "a product has no grades: its size rows name none")])),
    ...checkFinishImages(file, data),
    ...checkOptions(file, data),
    ...checkPreview(file, data),
    ...checkTechnical(file, data.technical),
    // Colour charts are a collection's; a product holds none for a finish to name.
    ...data.finishes.flatMap((finish, i) =>
      finish.chart === undefined ? [] : [problem(file, ["finishes", i, "chart"], "rule-3", `"${finish.chart}" names a colour chart, but a product holds none`)],
    ),
    // The articles sold separately that the product takes: what a group, a size's code and a photograph may say of them.
    ...checkSeparate(file, data),
  ];
}

/** Every article code a record's size rows print. */
function codesOf(formats: readonly FormatRow[]): ReadonlySet<string> {
  return new Set(formats.flatMap((row) => Object.values(row.codes).filter((code): code is string => code !== null)));
}

/**
 * A picture's row that names an article names one that exists (D-029): with `ref`, an article of that product or
 * collection; without, one of the record's own size rows.
 */
function checkShownCodes(content: ContentSet): Problem[] {
  const collections = new Map(content.entities.collection.map(({ data }) => [data.id, codesOf(Object.values(data.formats).flat())]));
  const products = new Map(content.entities.product.map(({ data }) => [data.id, codesOf(data.formats)]));
  const records = [
    ...content.entities.collection.map(({ file, data }) => ({ file, data, own: collections.get(data.id) })),
    ...content.entities.product.map(({ file, data }) => ({ file, data, own: products.get(data.id) })),
  ];
  return records.flatMap(({ file, data, own }) =>
    [...walk(data)].flatMap(({ path, value }) => {
      if (!isImageRef(value)) return [];
      const rows = (value as { readonly shown?: readonly ShownRow[] }).shown ?? [];
      return rows.flatMap((row, i) => {
        if (row.code === undefined) return [];
        const where = row.ref === undefined ? "this record" : `${row.ref.type} ${row.ref.id}`;
        const codes = row.ref === undefined ? own : row.ref.type === "product" ? products.get(row.ref.id) : row.ref.type === "collection" ? collections.get(row.ref.id) : undefined;
        return codes?.has(row.code) ? [] : [problem(file, [...path, "shown", i, "code"], "rule-3", `"${row.code}" is not an article code of ${where}`)];
      });
    }),
  );
}

/** A picture a shading collection names by its slot (D-194): the slot holds a picture with a file. */
function slotProblem(file: string, path: readonly PathSegment[], data: Collection, slot: "card" | "hero" | "wide" | number): Problem[] {
  const gallery = data.media.gallery ?? [];
  const picture = typeof slot === "number" ? gallery[slot] : data.media[slot];
  if (picture === undefined) {
    const where = typeof slot === "number" ? (gallery.length === 0 ? "the record has no gallery" : `its gallery holds ${gallery.length} (positions 0 to ${gallery.length - 1})`) : `the record has no ${slot}`;
    return [problem(file, path, "rule-3", `"${slot}" is not a picture of this collection: ${where}`)];
  }
  return picture.src === null ? [problem(file, path, "rule-3", `"${slot}" has no file: a setting or a pattern shows a photograph`)] : [];
}

/**
 * A shading collection's settings and pattern (D-194): each setting names a product of the collection, one of its
 * documented finishes and a picture of the collection, each product and finish once on a picture; the pattern's pictures exist and
 * are not the hero, which the page already opens on.
 */
function checkShading(content: ContentSet): Problem[] {
  const products = new Map(content.entities.product.map(({ data }) => [data.id, data]));
  return content.entities.collection.flatMap(({ file, data }) => {
    const settings = (data.finishSettings ?? []).flatMap((setting, i) => {
      const path = ["finishSettings", i];
      const product = products.get(setting.product);
      const problems: Problem[] = [];
      if (product === undefined || product.collection !== data.id) problems.push(problem(file, [...path, "product"], "rule-3", `"${setting.product}" is not a product of this collection`));
      else if (!product.finishes.some((finish) => finish.id === setting.finish && finish.status === "documented" && finish.separate !== true)) {
        problems.push(problem(file, [...path, "finish"], "rule-3", `"${setting.finish}" is not a documented finish of ${setting.product}`));
      }
      const first = (data.finishSettings ?? []).findIndex((other) => other.product === setting.product && other.finish === setting.finish && other.picture === setting.picture);
      if (first < i) problems.push(problem(file, path, "rule-3", `${setting.product} in ${setting.finish} on this picture is already setting ${first}`));
      return [...problems, ...slotProblem(file, [...path, "picture"], data, setting.picture)];
    });
    const pattern = (data.patterns?.pictures ?? []).flatMap((slot, i) => [
      ...slotProblem(file, ["patterns", "pictures", i], data, slot),
      ...(slot === "hero" ? [problem(file, ["patterns", "pictures", i], "rule-3", "the hero opens the page: a pattern shows another photograph")] : []),
    ]);
    return [...settings, ...pattern];
  });
}

export function checkKeys(content: ContentSet): Problem[] {
  return [
    ...content.entities.collection.flatMap(({ file, data }) => checkCollection(file, data)),
    ...content.entities.product.flatMap(({ file, data }) => checkProduct(file, data)),
    ...checkShownCodes(content),
    ...checkShading(content),
  ];
}
