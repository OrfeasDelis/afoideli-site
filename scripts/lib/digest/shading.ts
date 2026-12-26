// A shading collection's own fields (D-194, docs/design/pages/SHADING_COLLECTION.md), written from the sidecar as it
// gives them: the setting each product's finish is shown in (`finishSettings`), the pattern its modules form
// (`patterns`) and the maker's packing table (`packing`). A setting names its product by its printed code (else its
// name) and its finish by its printed name, and becomes the record's ids; a picture is named by its slot, which the
// record's media must hold. The packing table's cells are written as printed, a number and its unit kept together. A sidecar that gives none of them leaves
// the record as it was. Pure.
import type { z } from "zod";
import type { CollectionSchema, ProductSchema } from "../../../lib/content/schemas/records.ts";
import type { Context } from "./context.ts";
import { refuse } from "./schemas.ts";
import { nbsp, typeset } from "./text.ts";

type SiteCollection = z.output<typeof CollectionSchema>;
type SiteProduct = z.output<typeof ProductSchema>;
type Slot = "card" | "hero" | "wide" | number;

export interface ShadingParts {
  readonly finishSettings?: NonNullable<SiteCollection["finishSettings"]>;
  readonly patterns?: NonNullable<SiteCollection["patterns"]>;
  readonly packing?: NonNullable<SiteCollection["packing"]>;
}

const englishOf = (name: SiteProduct["finishes"][number]["name"]): string => (typeof name === "string" ? name : name.en);

/** A slot the record's media holds, with a file; else the digest stops. */
function checkSlot(ctx: Context, media: SiteCollection["media"], slot: Slot, field: string): Slot {
  const picture = typeof slot === "number" ? media.gallery?.[slot] : media[slot];
  if (picture === undefined || picture.src === null) refuse(ctx.files.site, field, `"${slot}" is not a picture of this collection with a file`);
  return slot;
}

/**
 * The shading fields of the record. `products` are the products the digest writes, in collected.json's order, each with
 * the printed code and name it was made from (`printed`), so that the sidecar names them as the maker prints them.
 */
export function mapShading(
  ctx: Context,
  media: SiteCollection["media"],
  products: readonly { readonly record: SiteProduct; readonly code: string | null; readonly name: string }[],
): ShadingParts {
  const { finishSettings, patterns, packing } = ctx.site;
  const parts: { -readonly [K in keyof ShadingParts]: ShadingParts[K] } = {};
  if (finishSettings !== undefined) {
    const seen = new Set<string>();
    parts.finishSettings = finishSettings.map((setting, index) => {
      const field = `finishSettings[${index}]`;
      const found = products.filter((product) => product.code === setting.product || (product.code === null && product.name === setting.product));
      if (found.length !== 1) refuse(ctx.files.site, `${field}.product`, `"${setting.product}" is ${found.length === 0 ? "no" : "more than one"} product's printed code or name`);
      const product = found[0]!.record;
      const finish = product.finishes.find((option) => englishOf(option.name) === setting.finish && option.status === "documented" && option.separate !== true);
      if (finish === undefined) refuse(ctx.files.site, `${field}.finish`, `"${setting.finish}" is not a documented finish of ${setting.product}`);
      const key = `${product.id} ${finish.id} ${setting.picture}`;
      if (seen.has(key)) refuse(ctx.files.site, field, `${setting.product} in ${setting.finish} has this setting already`);
      seen.add(key);
      return { product: product.id, finish: finish.id, picture: checkSlot(ctx, media, setting.picture, `${field}.picture`) };
    });
  }
  if (patterns !== undefined) {
    parts.patterns = {
      title: typeset(patterns.title),
      body: typeset(patterns.body),
      pictures: patterns.pictures.map((slot, index) => {
        if (slot === "hero") refuse(ctx.files.site, `patterns.pictures[${index}]`, "the hero opens the page: a pattern shows another photograph");
        return checkSlot(ctx, media, slot, `patterns.pictures[${index}]`);
      }),
    };
  }
  if (packing !== undefined) {
    const keys = new Set(packing.columns.map((column) => column.key));
    if (keys.size !== packing.columns.length) refuse(ctx.files.site, "packing.columns", "names a column twice");
    packing.rows.forEach((row, index) => {
      const stray = Object.keys(row).find((key) => !keys.has(key));
      if (stray !== undefined) refuse(ctx.files.site, `packing.rows[${index}]`, `"${stray}" is not a column of the table`);
    });
    parts.packing = {
      source: { ...packing.source },
      complete: true,
      columns: packing.columns.map((column) => ({ key: column.key, label: { ...column.label } })),
      rows: packing.rows.map((row) => ({ cells: Object.fromEntries(packing.columns.map((column) => [column.key, row[column.key] === undefined ? null : nbsp(row[column.key]!)])) })),
    };
  }
  return parts;
}
