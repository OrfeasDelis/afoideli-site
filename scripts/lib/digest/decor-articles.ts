// A decor's own articles for a tile collection's picker (D-221), from the cut-out pictures and the installation
// photographs the sidecar names (decorProducts.cutouts, decorProducts.installations). Each article is one printed row:
// its code, the collection's colours in the order the row prints them, its surface where the family prints more than
// one, and the picture of exactly this article. The pictures are prepared outside the digest and kept in the store; what
// each is made from is written after the source of its rights. A family with one cut-out has one for every article it
// shows; a row that names a variant of its family, and no colour, has none to list.
import type { z } from "zod";
import type { ProductSchema } from "../../../lib/content/schemas/records.ts";
import { listed, ownEntry, type Context } from "./context.ts";
import { madeRights, storedPicture } from "./media.ts";
import { slugify } from "./names.ts";
import { refuse } from "./schemas.ts";

type SiteProduct = z.output<typeof ProductSchema>;

export interface DecorArticle {
  readonly code: string;
  readonly colours: readonly string[];
  readonly surface: string | null;
  readonly alt: { readonly el: string; readonly en: string };
}

/** Each cut-out names an article the record shows, and each installation a family it shows. */
export function checkArticles(ctx: Context, families: readonly string[], codes: readonly string[]): void {
  const spec = ctx.site.decorProducts;
  const stray = Object.keys(spec?.cutouts?.pictures ?? {}).find((code) => !codes.includes(code));
  if (stray !== undefined) refuse(ctx.files.site, `decorProducts.cutouts.pictures["${stray}"]`, "no decor row the record shows prints this code");
  const family = Object.keys(spec?.installations ?? {}).find((name) => !families.includes(name));
  if (family !== undefined) refuse(ctx.files.site, `decorProducts.installations["${family}"]`, `no decor row prints this family (${listed(families)})`);
}

/** The product's `variants` and `installations`; nothing where the sidecar gives its family neither. */
export function decorArticles(ctx: Context, family: string, rows: readonly DecorArticle[], several: boolean): Pick<SiteProduct, "variants" | "installations"> {
  const spec = ctx.site.decorProducts;
  const pictures = spec?.cutouts?.pictures ?? {};
  const given = rows.filter((row) => ownEntry(pictures, row.code) !== undefined);
  const colours = ctx.collected.collection.colours.map((colour) => colour.name);
  const variants = given.map((row) => {
    const { made, limited, pdfPage, ...picture } = ownEntry(pictures, row.code) ?? refuse(ctx.files.site, "decorProducts.cutouts", `no picture of ${row.code}`);
    const field = `decorProducts.cutouts.pictures["${row.code}"]`;
    const unknown = row.colours.find((colour) => !colours.includes(colour));
    if (unknown !== undefined) refuse(ctx.files.site, field, `its row names "${unknown}", a variant and no colour of the collection`);
    return {
      code: row.code,
      colours: row.colours.map(slugify),
      ...(several && row.surface !== null ? { finish: row.surface } : {}),
      image: { ...storedPicture(picture), alt: row.alt, ...madeRights(ctx, made ?? spec?.cutouts?.made ?? ""), ...(pdfPage === undefined ? {} : { pdfPage }) },
      ...(limited === undefined ? {} : { limited }),
    };
  });
  if (given.length > 0 && given.length < rows.length) {
    const missing = rows.filter((row) => !given.includes(row)).map((row) => row.code);
    refuse(ctx.files.site, "decorProducts.cutouts", `"${family}" has no cut-out of ${listed(missing)}: a family lists every article it shows, or none`);
  }
  const surfaces = rows.map((row) => row.surface);
  const installations = (ownEntry(spec?.installations ?? {}, family) ?? []).map(({ made, alt, pdfPage, finish, ...picture }, at) => {
    if (finish !== undefined && !(several && surfaces.includes(finish))) refuse(ctx.files.site, `decorProducts.installations["${family}"][${at}].finish`, `"${finish}" is not one of several surfaces the family prints`);
    return { image: { ...storedPicture(picture), alt, ...madeRights(ctx, made), pdfPage }, ...(finish === undefined ? {} : { finish }) };
  });
  return { ...(variants.length === 0 ? {} : { variants }), ...(installations.length === 0 ? {} : { installations }) };
}
