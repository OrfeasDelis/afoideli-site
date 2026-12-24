// The shared stored types as strict Zod schemas: an unknown key fails, an unknown value is null and never omitted.
// Formats that can be checked on one value alone (slugs of options, URLs, dates, paths under public/) are checked here;
// everything that needs another field or another file is the integrity pass's (lib/content/integrity).
import { z } from "zod";
import {
  DOWNLOAD_SLOTS,
  DOWNLOAD_STATUSES,
  DOWNLOAD_TYPES,
  ENQUIRY_TYPES,
  ENTITY_TYPES,
  IMAGE_RIGHTS,
  OPTION_STATUSES,
  PAGE_KEYS,
  PHOTO_VIEWS,
  SLUG_PATTERN,
  STATUSES,
  TILE_SHAPES,
} from "../constants.ts";

// ---------------------------------------------------------------- primitives

/** A string with at least one visible character. */
export const NonEmpty = z.string().regex(/\S/, { error: "must not be empty" });

/** Copy in both languages. Emptiness and [PLACEHOLDER] parity are integrity rule 5. */
export const Localized = z.strictObject({ el: z.string(), en: z.string() });

/** A plain string only for what is written one way in both languages: names, codes and values as printed. */
export const Text = z.union([NonEmpty, Localized], { error: "must be a string, or an object with el and en strings" });

/** An id inside one record (an option, a surface): slug form, so "_" stays free for "no surfaces". */
export const LocalId = z.string().regex(SLUG_PATTERN, { error: "must be lowercase letters and digits in hyphen-separated groups" });

/** A file served from public/: begins with one slash, no query, hash, backslash, whitespace or ".." segment. */
export const PublicPath = z
  .string()
  .regex(/^\/(?!\/)[^\s?#\\]*$/, { error: "must be a path under public/, beginning with /" })
  .refine((path) => !path.split("/").includes(".."), { error: "must not contain a .. segment" });

/** A link that leaves the site: http or https only. */
export const HttpUrl = z.url({ protocol: /^https?$/, error: "must be an http or https address" });

/** A measurement as the supplier prints it, in millimetres: positive, never rounded. */
export const Measure = z.number().positive();

/**
 * A thickness as the supplier prints it: a number of millimetres where it prints «N mm», else the printed text itself
 * where it prints another unit or another order («10 cm», «mm. 15 (nobile 4 mm.)*»). The text is shown unchanged in both
 * languages: never converted, never re-punctuated.
 */
export const Thickness = z.union([
  Measure,
  z
    .string()
    .trim()
    .min(1)
    .refine((text) => !/^\d+(?:[.,]\d+)?\s?mm$/.test(text), { error: "a thickness printed «N mm» is stored as its number of millimetres" }),
]);

// ---------------------------------------------------------------- records and references

export const Source = z.strictObject({
  label: NonEmpty,
  file: z.string().nullable(),
  url: HttpUrl.optional(),
  page: z.string().optional(),
  retrieved: z.iso.date({ error: "must be a date written YYYY-MM-DD" }).optional(),
});

/** The fields every record type shares, spread into each. Slug and id format are integrity rule 1. */
export const metaShape = {
  id: z.string(),
  slug: z.string(),
  status: z.enum(STATUSES),
  sources: z.array(Source),
  order: z.number().optional(),
  unknown: z.array(z.string()).optional(),
  flags: z.array(z.string()).optional(),
  seo: z.strictObject({ title: Localized.optional(), description: Localized.optional() }).optional(),
};

export const EntityRef = z.strictObject({ type: z.enum(ENTITY_TYPES), id: z.string() });

export const LinkTarget = z.union(
  [z.strictObject({ page: z.enum(PAGE_KEYS) }), EntityRef, z.strictObject({ external: HttpUrl })],
  {
    error:
      `must be { page: ${PAGE_KEYS.join(" | ")} }, { type: ${ENTITY_TYPES.join(" | ")}, id } ` +
      "or { external: an http or https address }",
  },
);

export const EnquiryType = z.enum(ENQUIRY_TYPES);

export const Action = z.strictObject({
  label: Localized,
  target: LinkTarget,
  enquiry: EnquiryType.optional(),
  showroom: z.string().optional(),
});

export const NavItem = z.strictObject({ id: NonEmpty, label: Localized, target: LinkTarget });

// ---------------------------------------------------------------- images and options

const PixelSize = z.number().int().positive().nullable();

/**
 * One thing a picture shows, as its source prints it. `role` («floor», a key of the roles) only where the source prints
 * one: never written where it prints none. `product` is the printed name, `size` the size printed after it, if any.
 * `code` is the one article the row names, where the maker's evidence ties it to exactly one (D-029); with `ref` it is an
 * article of that product, without it one of the record's own (integrity rule 3).
 */
export const ShownRow = z.strictObject({
  role: NonEmpty.optional(),
  product: NonEmpty,
  size: z.string().nullable(),
  ref: EntityRef.optional(),
  code: NonEmpty.optional(),
});

export const ImageRef = z
  .strictObject({
    src: PublicPath.nullable(),
    width: PixelSize,
    height: PixelSize,
    alt: Localized,
    caption: Localized.optional(),
    position: z.string().regex(/^[a-z0-9.%\s-]+$/i, { error: "must be a CSS object-position such as 50% 40%" }).optional(),
    rights: z.enum(IMAGE_RIGHTS),
    /** Who cleared the rights, and when; required with, and only with, cleared. */
    rightsSource: NonEmpty.optional(),
    /** The photographer or studio, as the maker credits the picture (D-194); left out where no source credits it. */
    credit: NonEmpty.optional(),
    shown: z.array(ShownRow).optional(),
    /** The page of the maker's document the picture stands on: the page of the file, which may differ from the printed number. */
    pdfPage: z.number().int().positive().optional(),
    /** What a photograph in a room's place is where it is no setting: the products alone, or a close view. Left out for a setting. */
    view: z.enum(PHOTO_VIEWS).optional(),
  })
  .superRefine((image, ctx) => {
    if (image.rights === "cleared" && image.rightsSource === undefined) ctx.addIssue({ code: "custom", path: ["rightsSource"], message: "cleared rights name their source" });
    if (image.rights !== "cleared" && image.rightsSource !== undefined) ctx.addIssue({ code: "custom", path: ["rightsSource"], message: "only cleared rights name a source" });
    // Zod runs this even when src itself failed; an invalid src is reported once, by its own check.
    if (image.src === null || !PublicPath.safeParse(image.src).success) return;
    for (const key of ["width", "height"] as const) {
      if (image[key] === null) ctx.addIssue({ code: "custom", path: [key], message: "is required when src is set" });
    }
  });

export const Option = z.strictObject({
  id: LocalId,
  name: Text,
  swatch: z.string().nullable(),
  status: z.enum(OPTION_STATUSES),
  note: Localized.optional(),
  /** What the option belongs to when a list holds several kinds: a door type, or the part of a composition it finishes. */
  group: Localized.optional(),
  /** The colour chart that prints the option, by its id in the collection's `charts` (integrity rule 3). */
  chart: LocalId.optional(),
});

/**
 * A collection's colour: an Option that may also name its base colour and its texture, where a maker prints its colours
 * as a colour in a texture (Florim SensiTerre's «Sabbia Grana»: the base colour Sabbia, the texture Grana). Each is a
 * name as the maker prints it, written by the digest from the sidecar, never cut out of the option's name; the page
 * groups the colours by them. A record gives both to every colour or to none (integrity rule 3, lib/content/integrity/
 * keys.ts). Not the option's `group`, which some records use for the word the source calls its options («Υφές»).
 */
export const ColourOption = Option.extend({
  base: Text.optional(),
  texture: Text.optional(),
  /**
   * A short description of the colour in both languages (D-188): Afoi Deli's text, written by the digest from the
   * sidecar's `optionDetails`, checked against the maker's own words for the colour. Absent where none is written.
   */
  desc: Localized.optional(),
  /** The maker's photograph of the colour's whole slab (D-188): absent where the maker prints none. */
  slab: ImageRef.optional(),
  /** The maker's still life of the colour (D-188): absent where the maker prints none. */
  still: ImageRef.optional(),
  /**
   * The colour's own room photograph (a parquet colour's floor laid in a room, D-191): the maker's photograph whose
   * caption names this colour, never another colour's, and never a picture of one exact format or grade. Absent where
   * no such photograph is on file; the page then shows its pending frame.
   */
  setting: ImageRef.optional(),
});

/**
 * A product's finish: an Option that may name the photograph that shows it, by its position in the product's gallery.
 * Whether the position exists is integrity rule 3's; a finish without one shows no photograph.
 *
 * `separate` marks instead an article sold separately that the product takes (a handle, a rosette its maker sells as an
 * article of its own): not a finish of the product, it is drawn as a list of its own on the product's sheet, with its
 * own choice, and nothing that counts, lists, filters or searches a product's finishes reads it (lib/content/resolve/
 * finishes.ts). It names its group, the list it is drawn in; integrity rule 3 holds the rest
 * (lib/content/integrity/separate.ts). Only a product's options take it: a collection's colours are its finishes.
 */
export const ProductOption = Option.extend({
  image: z.number().int().nonnegative().optional(),
  separate: z.literal(true, { error: "is true for an article sold separately, or left out" }).optional(),
}).superRefine((option, ctx) => {
  if (option.separate === true && option.group === undefined) {
    ctx.addIssue({ code: "custom", path: ["group"], message: "an article sold separately names its group: the list the sheet draws it in" });
  }
});

export const Surface = z.strictObject({
  id: LocalId,
  name: NonEmpty,
  desc: Localized.optional(),
  thickness: z.array(Thickness),
});

export const MaterialImage = z.strictObject({ src: PublicPath.nullable(), swatch: z.string().nullable() });

// ---------------------------------------------------------------- specifications and files

export const FormatRow = z.strictObject({
  /**
   * The size as printed; or, where the maker prints it with English words, the printed text in `en` and the same text with
   * those words in Greek in `el` (Impregnati's «width», «length», for one; figures, units and marks unchanged).
   */
  format: Text,
  thickness: Thickness.nullable(),
  codes: z.record(z.string(), z.string().nullable()),
  grip: z.boolean().optional(),
  label: NonEmpty.optional(),
  note: Localized.optional(),
  /**
   * The grade of wood the row's codes are printed under (a parquet sheet's «STANDARD PRIME» column, D-191): an id of the
   * collection's `grades`. A maker that prints one code per colour, format and grade gives one row per format and grade.
   * Absent where the record has no grades (integrity rule 3).
   */
  grade: LocalId.optional(),
  /** The piece's outline where it is not the rectangle its size prints, as the maker names it; left out for a rectangle. */
  shape: z.enum(TILE_SHAPES).optional(),
});

/**
 * One article of a decor as its maker prints it: its code, the colours of the collection it is made of in the printed
 * order (Cotone-Mattone and Mattone-Cotone are two articles), the finish that tells it from another article of the same
 * colours, and the picture of exactly this article, cut out. `limited` says why a picture is only a small sample: the
 * page then shows it at its own size and never enlarges it.
 */
export const DecorVariant = z.strictObject({
  code: NonEmpty,
  colours: z.array(LocalId).min(1, { error: "names at least one colour of the collection" }),
  finish: NonEmpty.optional(),
  image: ImageRef,
  limited: Localized.optional(),
});

/** The maker's photograph of a decor laid, an example and not one article: the finish it belongs to, where it has one. */
export const DecorInstallation = z.strictObject({ image: ImageRef, finish: NonEmpty.optional() });

/**
 * A special piece of a tile collection (a skirting board, a step): the maker's line drawing and every article it prints.
 * Shown inside its collection only, for an enquiry; it is no product record, listing card or sample.
 */
export const SpecialPiece = z.strictObject({
  id: LocalId,
  name: Localized,
  drawing: ImageRef,
  articles: z
    .array(z.strictObject({ code: NonEmpty, colour: LocalId, surface: NonEmpty, size: Text, thickness: Thickness.nullable() }))
    .min(1, { error: "holds at least one article" })
    .refine((rows) => new Set(rows.map((row) => row.code)).size === rows.length, { error: "lists each code once" }),
});

/**
 * A grade of wood a parquet maker prints (D-191): its name as printed, the mark its documents print beside it, and the
 * maker's photograph of the grade, which shows the grade and never one colour or format. Its code letters stay in the
 * codes, as printed.
 */
export const WoodGrade = z.strictObject({
  id: LocalId,
  name: NonEmpty,
  symbol: NonEmpty.optional(),
  image: ImageRef.optional(),
});

export const FormatLegend = z.strictObject({ badge: NonEmpty, meaning: Localized });

export const SpecRow = z.strictObject({ label: Localized, value: Text.nullable() });

export const TechTable = z.strictObject({
  /**
   * Each column's heading: as printed, a plain string; in both languages where the Greek page gives the printed words in
   * Greek («Value required», for one), the figures and names as printed.
   */
  columns: z.array(Text),
  source: Localized,
  rows: z.array(
    z.strictObject({
      label: Localized,
      /**
       * The norm the row is measured by, as printed; "" where the source prints none (a row named by its norm, a declaration,
       * a footnote, a table with no norm column: shown as no norm, published as such); null where the source prints one no
       * one has read into the record (unknown: «[PLACEHOLDER]» in review, never published).
       */
      norm: z.union([NonEmpty, z.literal("")]).nullable(),
      /** Each column's value: as printed; "" where the source prints the cell blank (shown empty); null where no one has read it (unknown). */
      values: z.array(z.union([Text, z.literal("")]).nullable()),
      span: z.boolean().optional(),
    }),
  ),
});

export const Download = z.strictObject({
  label: Text,
  type: z.enum(DOWNLOAD_TYPES),
  sizeBytes: z.number().int().positive().nullable(),
  languages: z.array(NonEmpty),
  source: NonEmpty,
  status: z.enum(DOWNLOAD_STATUSES),
  file: PublicPath.nullable(),
  /** The place the file has on a tile collection's page; a file without one is asked for with the other paperwork. */
  slot: z.enum(DOWNLOAD_SLOTS).optional(),
  /** The edition as the document or its file name prints it. */
  version: NonEmpty.optional(),
});

export const SetScope = z.strictObject({
  included: z.array(Localized),
  separate: z.array(Localized),
  shown: z.array(Localized),
});

export const EditorialBlock = z.strictObject({
  eyebrow: Localized.optional(),
  title: Localized,
  body: Localized,
  image: ImageRef,
  link: Action.optional(),
});
