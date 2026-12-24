// The record's photographs and the pictures the script writes for them. A photograph is a file collected.json lists, in
// the slot the sidecar gives it (card, hero, portraits, wide, gallery), with the sidecar's alt text; its «Στη φωτογραφία» rows are
// its printed caption only («ROLE: product size / product size»), the printed role read through the sidecar's roles. A
// value the sidecar corrects is replaced only by the same value printed elsewhere in collected.json. Every picture is
// written under its own file's name, fitted inside 1600 px and never enlarged, its rights "review" until the brand file
// states the maker's permission (then "cleared", naming who states it).
import type { z } from "zod";
import type { CollectionSchema } from "../../../lib/content/schemas/records.ts";
import { fitInside } from "./measure.ts";
import { allImages, collectedImage, picturePath, type Context } from "./context.ts";
import type { CollectedImageEntry, PictureChoice } from "./schemas.ts";
import { refuse } from "./schemas.ts";

type SiteCollection = z.output<typeof CollectionSchema>;
type ImageRef = SiteCollection["media"]["card"];
type ShownRow = NonNullable<ImageRef["shown"]>[number];

/** The longest side a picture is written at. */
export const MAX_SIDE = 1600;

/** A picture to write: the collected file, its public path, and its pixel size as written and as collected (null: read from the file). */
export interface PictureJob {
  readonly from: string;
  readonly to: string;
  readonly width: number | null;
  readonly height: number | null;
  readonly sourceWidth: number | null;
  readonly sourceHeight: number | null;
}

/** The job for a file, in the collection's folder or in a product's; the size is collected.json's when it lists the file. */
export function pictureJob(ctx: Context, file: string, folder?: string, listed?: { readonly width?: number | null; readonly height?: number | null }): PictureJob {
  const entry = listed ?? allImages(ctx).find((image) => image.file === file);
  const width = entry?.width ?? null;
  const height = entry?.height ?? null;
  const size = width === null || height === null ? null : fitInside(width, height, MAX_SIDE);
  return { from: file, to: picturePath(ctx, file, folder), width: size?.width ?? null, height: size?.height ?? null, sourceWidth: width, sourceHeight: height };
}

/** Each picture once, by its public path, in path order; two files under one path stop the digest. */
export function uniqueJobs(ctx: Context, jobs: readonly PictureJob[]): readonly PictureJob[] {
  const byPath = new Map<string, PictureJob>();
  for (const job of jobs) {
    const known = byPath.get(job.to);
    if (known !== undefined && known.from !== job.from) refuse(ctx.files.collected, "images", `${known.from} and ${job.from} would both be written to ${job.to}: two pictures collected.json lists (the collection's, a product's, an option's) have one file name`);
    byPath.set(job.to, known ?? job);
  }
  return [...byPath.values()].sort((a, b) => a.to.localeCompare(b.to));
}

const ROLE = /^([A-Z][A-Z ]*[A-Z]):\s*(.+)$/;
const SIZE_AT_END = /\s(\d+(?:[.,]\d+)?\s?[x×]\s?\d+(?:[.,]\d+)?.*)$/;

/** The caption with the sidecar's corrections: each printed text it names is in the caption, each replacement printed elsewhere. */
function corrected(ctx: Context, choice: PictureChoice, field: string, caption: string): string {
  return choice.fixes.reduce((text, fix, index) => {
    const at = `${field}.fixes[${index}]`;
    if (!text.includes(fix.printed)) refuse(ctx.files.site, `${at}.printed`, `"${fix.printed}" is not in the caption of ${choice.file}`);
    const { collection } = ctx.collected;
    const elsewhere = [
      ...collection.images.filter((image) => image.file !== choice.file).map((image) => image.caption ?? ""),
      text.split(fix.printed).join("\u0000"),
      ...collection.sizes.map((row) => row.size),
    ];
    if (!elsewhere.some((printed) => printed.includes(fix.use))) refuse(ctx.files.site, `${at}.use`, `"${fix.use}" is not printed elsewhere in collected.json`);
    return text.split(fix.printed).join(fix.use);
  }, caption);
}

/** The printed caption as rows: a role, then each product with the size printed after it, if any; none when the sidecar says the caption is no such list. */
function shownRows(ctx: Context, choice: PictureChoice, field: string, caption: string | null | undefined): readonly ShownRow[] {
  if (caption == null || choice.caption === "none") return [];
  const parts = corrected(ctx, choice, field, caption).split(" / ");
  const rows = parts.reduce<{ readonly role: string | null; readonly rows: readonly ShownRow[] }>(
    (state, part) => {
      const labelled = ROLE.exec(part.trim());
      const printedRole = labelled?.[1] ?? null;
      const item = (labelled?.[2] ?? part).trim();
      const role = printedRole === null ? state.role : (ctx.site.roles[printedRole] ?? refuse(ctx.files.site, "roles", `no system role for the printed role "${printedRole}"`));
      if (role === null) return refuse(ctx.files.collected, "collection.images", `the caption of ${choice.file} prints no role before "${item}"`);
      const size = SIZE_AT_END.exec(item);
      const product = size === null ? item : item.slice(0, size.index).trim();
      return { role, rows: [...state.rows, { role, product, size: size?.[1]?.trim() ?? null }] };
    },
    { role: null, rows: [] },
  );
  return rows.rows;
}

/** Whether a collected picture is a drawing cut from one of the maker's documents: of kind «drawing», read from a PDF. */
export function isSheetDrawing(image: Pick<CollectedImageEntry, "kind" | "sourceUrl" | "url">): boolean {
  return image.kind === "drawing" && [image.url, image.sourceUrl].some((address) => /\.pdf(?:[#?].*)?$/iu.test(address ?? ""));
}

/**
 * The rights of a picture with a file: cleared, naming the source, when the brand file states the maker's permission. A
 * drawing cut from a data sheet names the owner's statement on such drawings, and stays under review where the brand file
 * does not state it.
 */
export function imageRights(ctx: Context, image?: Pick<CollectedImageEntry, "kind" | "sourceUrl" | "url">): { readonly rights: "cleared"; readonly rightsSource: string } | { readonly rights: "review" } {
  const rights = ctx.brand.rights;
  if (rights === undefined) return { rights: "review" };
  if (image === undefined || !isSheetDrawing(image)) return { rights: "cleared", rightsSource: rights.source };
  return rights.drawings === undefined ? { rights: "review" } : { rights: "cleared", rightsSource: rights.drawings };
}

/** The caption the sidecar names, as collected.json prints it; none where it names none. */
function namedCaption(ctx: Context, choice: PictureChoice, field: string): Pick<ImageRef, "caption"> {
  if (choice.shows === undefined) return {};
  const { name } = choice.shows;
  if (!JSON.stringify(ctx.collected).includes(JSON.stringify(name).slice(1, -1))) refuse(ctx.files.site, `${field}.shows.name`, `"${name}" is not printed in collected.json`);
  return { caption: { el: name, en: name } };
}

/**
 * The rows of the maker's own list for a picture (D-029): every entry, in order, as printed, with no role; a row's code
 * only where exactly one collected article is titled as the entry and it is that article's code. Whose article it is
 * (the collection's or a product's) is settled once the products are made (digest.ts, tieShownCodes).
 */
function picturedRows(ctx: Context, choice: PictureChoice, field: string, image: CollectedImageEntry): readonly ShownRow[] {
  const pictured = choice.pictured;
  if (pictured === undefined) return [];
  const at = `${field}.pictured`;
  if (choice.shows !== undefined) refuse(ctx.files.site, at, "a picture takes its caption from shows or its rows from pictured, not both");
  if (image.caption != null && choice.caption !== "none") refuse(ctx.files.site, at, `${choice.file} has a printed caption: its rows come from it; give caption "none" to use the maker's list instead`);
  const listed = image.shown ?? [];
  const printed = pictured.rows.map((row) => row.printed);
  if (printed.length !== listed.length || printed.some((entry, index) => entry !== listed[index])) {
    refuse(ctx.files.site, `${at}.rows`, `must be the maker's list for ${choice.file} whole and in order (${listed.length === 0 ? "it has none" : listed.map((entry) => `«${entry}»`).join(", ")})`);
  }
  const articles = ctx.collected.collection.articles ?? [];
  return pictured.rows.map((row, index) => {
    if (row.code === undefined) return { product: row.printed, size: null };
    const titled = articles.filter((article) => article.title === row.printed);
    if (titled.length !== 1) refuse(ctx.files.site, `${at}.rows[${index}].code`, `${titled.length === 0 ? "no article" : `${titled.length} articles`} of collected.json ${titled.length === 1 ? "is" : "are"} titled «${row.printed}»: a code needs exactly one`);
    if (titled[0]?.code !== row.code) refuse(ctx.files.site, `${at}.rows[${index}].code`, `the article titled «${row.printed}» is ${titled[0]?.code}, not ${row.code}`);
    return { product: row.printed, size: null, code: row.code };
  });
}

/** A photograph in its slot: the file fitted, the sidecar's alt text and position, the caption it names, the printed caption's rows. */
export function imageRef(ctx: Context, choice: PictureChoice, field: string): ImageRef {
  const image = collectedImage(ctx, choice.file, `${field}.file`);
  if (choice.stored === undefined && (image.width == null || image.height == null)) refuse(ctx.files.collected, "collection.images", `${choice.file} has no pixel size`);
  const shown = [...shownRows(ctx, choice, field, image.caption), ...picturedRows(ctx, choice, field, image)];
  return {
    ...(choice.stored === undefined ? { src: picturePath(ctx, choice.file), ...fitInside(image.width ?? 0, image.height ?? 0, MAX_SIDE) } : storedPicture(choice.stored)),
    alt: choice.alt,
    ...namedCaption(ctx, choice, field),
    ...(choice.position === undefined ? {} : { position: choice.position }),
    ...imageRights(ctx, image),
    ...(choice.credit === undefined ? {} : { credit: choice.credit }),
    ...(shown.length === 0 ? {} : { shown: [...shown] }),
    ...(choice.pdfPage === undefined ? {} : { pdfPage: choice.pdfPage }),
    ...(choice.view === undefined ? {} : { view: choice.view }),
  };
}

/** A picture kept in the store: its path and its size, and nothing else the sidecar says of it. */
export function storedPicture({ src, width, height }: { readonly src: string; readonly width: number; readonly height: number }): Pick<ImageRef, "src" | "width" | "height"> {
  return { src, width, height };
}

/** The rights of a picture made from the maker's (a cut-out, a page's photograph): the maker's permission, then what it is made from. */
export function madeRights(ctx: Context, made: string): ReturnType<typeof imageRights> {
  const rights = imageRights(ctx);
  return rights.rights === "cleared" ? { ...rights, rightsSource: `${rights.rightsSource} ${made}` } : rights;
}

const pair = (first: ImageRef, second: ImageRef): [ImageRef, ImageRef] => [first, second];

export interface MediaParts {
  readonly media: SiteCollection["media"];
  readonly jobs: readonly PictureJob[];
}

/**
 * The gallery's photographs, in the sidecar's order: the further room photographs, after the hero and the card (D-023).
 * A file another slot shows, or one named twice, stops the digest: each picture has one alt text, in one place.
 */
function galleryRefs(ctx: Context): readonly ImageRef[] {
  const { card, hero, portraits, wide, gallery } = ctx.site.media;
  if (gallery === undefined) return [];
  const slots = [card, hero, ...(portraits ?? []), wide].flatMap((choice) => (choice === undefined ? [] : [choice.file]));
  return gallery.map((choice, index) => {
    const field = `media.gallery[${index}]`;
    if (slots.includes(choice.file)) refuse(ctx.files.site, `${field}.file`, `${choice.file} is already the card, the hero, a portrait or the wide photograph: the gallery holds the further photographs only`);
    const first = gallery.findIndex((other) => other.file === choice.file);
    if (first < index) refuse(ctx.files.site, `${field}.file`, `${choice.file} is already media.gallery[${first}]`);
    return imageRef(ctx, choice, field);
  });
}

export function mapMedia(ctx: Context): MediaParts {
  const { card, hero, portraits, wide, gallery } = ctx.site.media;
  const choices = [card, ...(hero === undefined ? [] : [hero]), ...(portraits ?? []), ...(wide === undefined ? [] : [wide]), ...(gallery ?? [])];
  const further = galleryRefs(ctx);
  return {
    media: {
      card: imageRef(ctx, card, "media.card"),
      ...(hero === undefined ? {} : { hero: imageRef(ctx, hero, "media.hero") }),
      ...(portraits === undefined ? {} : { portraits: pair(imageRef(ctx, portraits[0], "media.portraits[0]"), imageRef(ctx, portraits[1], "media.portraits[1]")) }),
      ...(wide === undefined ? {} : { wide: imageRef(ctx, wide, "media.wide") }),
      ...(further.length === 0 ? {} : { gallery: [...further] }),
    },
    jobs: choices.filter((choice) => choice.stored === undefined).map((choice) => pictureJob(ctx, choice.file)),
  };
}
