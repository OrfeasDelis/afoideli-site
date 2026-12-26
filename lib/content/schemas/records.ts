// The record types: one file per record, both languages inside.
import { z } from "zod";
import { APPLICATIONS, FORMAT_GROUPS, IMAGE_MODES, MIRROR_FRAMES, MIRROR_LIGHTING, MIRROR_MOUNTINGS, MIRROR_SHAPES, MIRROR_STORAGE, MOUNTINGS, PREVIEW_PARTS, PRODUCT_USES, SANITARY_KINDS } from "../constants.ts";
import {
  Download,
  EditorialBlock,
  EnquiryType,
  EntityRef,
  FormatLegend,
  FormatRow,
  HttpUrl,
  ImageRef,
  LocalId,
  Measure,
  Localized,
  MaterialImage,
  Thickness,
  NonEmpty,
  WoodGrade,
  ColourOption,
  DecorInstallation,
  DecorVariant,
  ProductOption,
  SetScope,
  SpecRow,
  SpecialPiece,
  Surface,
  TechTable,
  metaShape,
} from "./shared.ts";

const Enquiry = z.strictObject({ types: z.array(EnquiryType) });
const ImagePair = z.tuple([ImageRef, ImageRef]);

/** A share of the front view's width or height, from its left or top edge, in per cent. */
const Share = z.number().min(0).max(100);

/**
 * A product's «Try finishes» preview (D-111): Afoi Deli's tracing of the parts of one neutral front view of its own
 * gallery, so that the samples a visitor chooses are painted over each part in the browser. Editorial: no maker supplies
 * an outline, and it is traced on that one picture, so a new picture needs a new tracing. An illustration, never a
 * photograph of the product in those finishes. Every number is a share of the front view, in per cent.
 */
export const ProductPreview = z.strictObject({
  /** The front view: a position in the product's gallery. */
  image: z.number().int().nonnegative(),
  /** The file it was traced on (D-222): the picture at `image`, so that a gallery put in another order never moves a tracing. */
  src: NonEmpty,
  /** «pending» while Afoi Deli has not looked at the tracing (D-222): no page draws it. Left out once approved. */
  review: z.literal("pending").optional(),
  parts: z
    .array(
      z.strictObject({
        part: z.enum(PREVIEW_PARTS),
        /** The part's outline, point by point: [x, y]. */
        outline: z.array(z.tuple([Share, Share])).min(3, { error: "traces at least three points" }),
        /** Where the chosen sample's picture sits over the part: its left and top edge, and how much it is enlarged. */
        sample: z.strictObject({ x: z.number().min(-100).max(100), y: z.number().min(-100).max(100), scale: z.number().positive().max(5) }),
        /** A wooden finish's panels, left to right (the doors), each with the grain's centre: its width and the centre. */
        panels: z.array(z.strictObject({ width: Share, x: Share })).min(1).optional(),
        /** A shadow over the part (a basin's rim): an ellipse's centre and radii. */
        shade: z.strictObject({ x: Share, y: Share, rx: Share, ry: Share }).optional(),
      }),
    )
    .min(1, { error: "outlines at least one part" })
    .refine((parts) => new Set(parts.map((entry) => entry.part)).size === parts.length, { error: "outlines each part once" }),
});

/** What is true of a mirror in every version, or of one documented version (D-233). A trait no source states is left out. */
const mirrorTraits = {
  shape: z.enum(MIRROR_SHAPES).optional(),
  mounting: z.enum(MIRROR_MOUNTINGS).optional(),
  /** «unlit» only where the maker offers it without a light: a source that says nothing leaves this out. */
  lighting: z.enum(MIRROR_LIGHTING).optional(),
  /** What the mirror's own frame is made of; never the body of its cabinet. */
  frame: z
    .array(z.enum(MIRROR_FRAMES))
    .min(1, { error: "names at least one material, or is left out" })
    .refine((list) => new Set(list).size === list.length, { error: "names each material once" })
    .optional(),
  /** The nominal width, or a round mirror's diameter, in the unit printed. Never a frame's thickness. */
  size: z.strictObject({ of: z.enum(["width", "diameter"]), value: Measure, unit: z.enum(["mm", "cm"]) }).optional(),
};

/**
 * What a mirror's maker documents of it (D-233): the evidence its kind and its filters are derived from at import, never
 * read off a code, a photograph or another piece. `versions` are the articles as the maker offers them, one entry for each
 * documented combination; what an entry says holds over the traits above it. `source` is the document that says it all.
 */
export const MirrorFacts = z.strictObject({
  /** A cabinet behind the mirror, or an open shelf that is part of it. Shelves inside a cabinet are a cabinet. */
  storage: z.enum(MIRROR_STORAGE).optional(),
  /** The maker presents the mirror as a decorative piece: a printed image, an artwork. */
  decorative: z.literal(true).optional(),
  ...mirrorTraits,
  versions: z
    .array(z.strictObject({ code: NonEmpty.optional(), ...mirrorTraits }))
    .min(1, { error: "lists at least one version, or is left out" })
    .optional(),
  source: NonEmpty,
});

/** A brand: a maker the business carries, with its page's copy and media. */
export const BrandSchema = z.strictObject({
  ...metaShape,
  name: NonEmpty,
  legal: NonEmpty.optional(),
  website: HttpUrl.optional(),
  summary: Localized,
  body: z.array(Localized).optional(),
  editorial: EditorialBlock.optional(),
  media: z.strictObject({ card: ImageRef.optional(), hero: ImageRef.optional() }).optional(),
  /**
   * The maker's mark as its file in public/brands/ draws it: `onInk` false where the mark cannot stand in paper on an
   * ink ground, its lettering cut out of a ground of its own (white letters in a red square, which drawn in one colour is a
   * solid block); Home's ink band then writes the brand's name. Left out where the mark can.
   */
  logo: z.strictObject({ onInk: z.boolean() }).optional(),
});

/**
 * Configurations as a maker's sheet prints them (Antonio Lupi's Street, for one), one row per configuration, each cell
 * the printed value (null where the row prints none), in the columns named; `complete` false says rows are still unread,
 * and the note says which. A cell follows FormatRow.format's rule: text as printed in one string, or in both languages
 * where the Greek page gives the printed words in Greek («prof.»), figures and codes as printed, the English the printed
 * text.
 */
export const ConfigurationTable = z
  .strictObject({
    source: Localized,
    complete: z.boolean(),
    note: Localized.optional(),
    columns: z.array(z.strictObject({ key: NonEmpty, label: Localized })).min(1),
    rows: z.array(z.strictObject({ cells: z.record(z.string(), z.union([NonEmpty, z.strictObject({ el: NonEmpty, en: NonEmpty })]).nullable()) })),
  })
  .superRefine((table, ctx) => {
    if (!table.complete && table.note === undefined) ctx.addIssue({ code: "custom", path: ["note"], message: "a table that is not complete says why" });
  });

/**
 * Model codes a maker prints only in photograph captions (Antonio Lupi's Collage, for one), each as printed with the
 * photographs whose caption names it (empty frames while they are not on file), and the builds its sheet prints.
 */
export const CodeList = z.strictObject({
  source: Localized,
  note: Localized.optional(),
  codes: z.array(z.strictObject({ code: NonEmpty, photos: z.array(ImageRef) })),
  builds: z.array(z.strictObject({ name: Localized, facts: z.array(Localized) })),
});

/**
 * A colour chart the maker prints as a picture (Zebis's Smile, for one), its printed heading the picture's caption; an
 * option printed on it names it (Option.chart). A chart is shown whole, so it needs its file and its caption.
 */
export const ColourChart = z.strictObject({ id: LocalId, image: ImageRef }).superRefine((chart, ctx) => {
  if (chart.image.src === null) ctx.addIssue({ code: "custom", path: ["image", "src"], message: "a chart is shown whole: it needs its file" });
  if (chart.image.caption === undefined) ctx.addIssue({ code: "custom", path: ["image", "caption"], message: "a chart is captioned with its printed heading" });
});

/**
 * A door the maker singles out in a kitchen collection (D-197): one of the doors its page shows close up (Scavolini's
 * four «must-haves» of Poetica), its name, the maker's words about it, its close-up where the picture store holds one,
 * and the collection's `colours` it stands for (ids), which its compositions' `doors` name. A ribbed-glass close-up
 * stands for every glazed colour of that door; a solid door never for its glazed twin.
 */
export const DoorDetail = z.strictObject({
  id: LocalId,
  name: Localized,
  colours: z
    .array(LocalId)
    .min(1, { error: "stands for at least one colour of the collection" })
    .refine((list) => new Set(list).size === list.length, { error: "lists each colour once" }),
  text: Localized.optional(),
  image: ImageRef.optional(),
  /** The short name the pages print under its close-up (D-230), where the maker's own is longer: «Ριγέ σατινέ γυαλί». */
  label: Localized.optional(),
});

/**
 * What Afoi Deli writes of a kitchen model (D-230): `lead`, its paragraph on the Kitchens page, and `intro`, the one under
 * its name on its own page; `image`, the room beside the lead, and `detail`, the `doorDetails` close-up laid over it. The
 * maker's own summary, introduction and door words stay in their fields.
 */
export const KitchenModel = z.strictObject({
  lead: Localized,
  intro: Localized,
  image: ImageRef.optional(),
  detail: LocalId.optional(),
});

/** The parts of a kitchen a point of its photograph may name (D-230). */
export const KITCHEN_PARTS = ["door", "doors", "worktop", "breakfast"] as const;

/** A position on a photograph, in hundredths of its width or height. */
const Percent = z.number().min(0).max(100);

/**
 * How one kitchen of a model is told from the others (D-230): its two finishes, as its legend prints them, and the points
 * of its photograph. `points.image` is the exact file they were placed on, the record's `media.card`: they are not shown
 * on any other. A point names a part and its material, a name of the legend or a close-up of the collection
 * (`{ door: id }`, printed by its label); integrity rule 2 holds each against the record's own facts. `portrait` is an
 * upright view for a narrow screen, `detail` a closer one.
 */
export const KitchenVariation = z.strictObject({
  palette: z.tuple([NonEmpty, NonEmpty]),
  points: z
    .strictObject({
      image: z.string().startsWith("/media/"),
      at: z
        .array(
          z.strictObject({
            x: Percent,
            y: Percent,
            part: z.enum(KITCHEN_PARTS),
            materials: z.array(z.union([NonEmpty, z.strictObject({ door: LocalId })])).min(1),
          }),
        )
        .min(1),
    })
    .optional(),
  portrait: ImageRef.optional(),
  detail: ImageRef.optional(),
});

/**
 * A kitchen maker's example cabinets (D-197): rows read from its catalogue's drawings, each a cabinet's name in Afoi
 * Deli's words, its height and depth (the side panels), the widths that row is drawn in and, where the drawing gives
 * them, the base heights; all in millimetres. `note` says what the numbers are and are not (never a kitchen's size).
 */
export const ModuleExamples = z.strictObject({
  source: Localized,
  note: Localized,
  rows: z
    .array(
      z.strictObject({
        name: Localized,
        heightMm: Measure,
        depthMm: Measure,
        widthsMm: z.array(Measure).min(1),
        baseHeightsMm: z.array(Measure).min(1).optional(),
      }),
    )
    .min(1),
});

/**
 * A picture of a collection named by where the record holds it (D-194): its card, its hero, its wide photograph, or a
 * position in its `media.gallery`. Integrity rule 3 holds that it exists.
 */
export const MediaSlot = z.union([z.enum(["card", "hero", "wide"]), z.number().int().nonnegative()], {
  error: 'must be "card", "hero", "wide" or a position in media.gallery',
});

/**
 * The setting a module's colour is shown in beside the module itself, on a shading collection's page (D-194): Afoi
 * Deli's choice of a photograph of the collection that shows that product in that finish. Integrity rule 3 holds that
 * the product is one of the collection's, the finish one of its documented finishes, and each is named once with
 * one photograph: a room that shows two modules has an entry for each, and a module may stand in several rooms (D-228).
 */
export const FinishSetting = z.strictObject({ product: NonEmpty, finish: LocalId, picture: MediaSlot });

/**
 * How a collection's modules form a pattern (D-194): a heading and a short text that say what the maker's laying scheme
 * shows, and one or two photographs of the collection that show it. Editorial, from the maker's drawing.
 */
export const PatternStudy = z.strictObject({
  title: Localized,
  body: Localized,
  pictures: z.array(MediaSlot).min(1, { error: "shows at least one photograph" }).max(2, { error: "shows two photographs at most" }),
});

/** A collection. `formats` and `material` are keyed by surface id, or "_" when there are no surfaces. */
export const CollectionSchema = z.strictObject({
  ...metaShape,
  name: NonEmpty,
  brand: z.string(),
  category: z.string().nullable().optional(),
  sub: z.string().nullable().optional(),
  /**
   * The other categories that list the collection too (D-228), by Afoi Deli's decision: ids of taxonomy/categories.json.
   * Its page, address, products and codes stay one; `category` alone files it. Integrity rule 2. Absent: its category alone.
   */
  alsoIn: z
    .array(z.string())
    .min(1, { error: "names at least one category, or is left out" })
    .refine((list) => new Set(list).size === list.length, { error: "names each category once" })
    .optional(),
  summary: Localized,
  intro: Localized,
  /** One short line on what sets the collection apart, under its heading over its colours (D-224); it counts nothing. */
  lead: Localized.optional(),
  facts: z.array(Localized),
  keyFacts: z.array(SpecRow),
  colours: z.array(ColourOption),
  /**
   * The colours its card shows in a strip, from left to right, the first widest (D-224): Afoi Deli's choice, ids of its
   * `colours` (integrity rule 3). Absent: the card shows the first three.
   */
  coverColours: z
    .array(LocalId)
    .min(1, { error: "names at least one colour, or is left out" })
    .max(3, { error: "names at most three colours" })
    .refine((list) => new Set(list).size === list.length, { error: "names each colour once" })
    .optional(),
  surfaces: z.array(Surface),
  formats: z.record(z.string(), z.array(FormatRow)),
  formatLegend: z.array(FormatLegend),
  /** The grades of wood the maker prints its codes under (parquet, D-191), in its order; absent where it prints none. */
  grades: z.array(WoodGrade).min(1, { error: "lists at least one grade, or is left out" }).optional(),
  material: z.record(z.string(), z.record(z.string(), MaterialImage)),
  applications: z.array(z.enum(APPLICATIONS)),
  thickness: z.array(Thickness),
  formatGroups: z.array(z.enum(FORMAT_GROUPS)),
  /**
   * The card; the hero, which a record leaves out where its source prints no opening photograph (Euval's Matheria, a
   * natural material that opens on its name); the portraits and the wide photograph, where they exist; and the gallery:
   * the further room photographs, in the order the page shows them after the hero and the card (D-023, D-028). The
   * gallery never repeats a picture of another slot or of itself (integrity rule 3), and is left out when it holds none.
   */
  media: z.strictObject({
    card: ImageRef,
    hero: ImageRef.optional(),
    portraits: ImagePair.optional(),
    wide: ImageRef.optional(),
    gallery: z.array(ImageRef).min(1, { error: "holds at least one photograph, or is left out" }).optional(),
  }),
  editorial: EditorialBlock.optional(),
  /**
   * The heating bodies of a radiator collection (D-200): Afoi Deli's grouping of the products that are one radiator,
   * each body under the name its maker prints for it, with a short note of what sets it apart, and its products in
   * order (the versions of one body, which differ by a part the maker includes). Integrity: each product is one of the
   * collection's, and in one body only. Absent on any other collection.
   */
  bodies: z
    .array(
      z.strictObject({
        name: NonEmpty,
        note: Localized.optional(),
        products: z.array(NonEmpty).min(1, { error: "names at least one product" }),
      }),
    )
    .min(1, { error: "names at least one body, or is left out" })
    .optional(),
  technical: TechTable.optional(),
  configurations: ConfigurationTable.optional(),
  codes: CodeList.optional(),
  /** Mirrors alone (D-233): what holds of every mirror of the collection. Integrity rule 2. */
  mirror: MirrorFacts.optional(),
  charts: z.array(ColourChart).min(1, { error: "holds at least one chart, or is left out" }).optional(),
  /** A kitchen collection's doors shown close up (D-197); left out where the maker singles out none. */
  doorDetails: z.array(DoorDetail).min(1, { error: "holds at least one door, or is left out" }).optional(),
  /** A kitchen collection's example cabinets (D-197); left out where none is read. */
  moduleExamples: ModuleExamples.optional(),
  /** A kitchen collection's words and room by Afoi Deli (D-230). */
  kitchen: KitchenModel.optional(),
  /** Shading collections (D-194): the setting of each module's colour, the pattern, the maker's packing table as printed. */
  finishSettings: z.array(FinishSetting).min(1, { error: "names at least one setting, or is left out" }).optional(),
  patterns: PatternStudy.optional(),
  packing: ConfigurationTable.optional(),
  /** A tile collection's special pieces, in the maker's order; left out where none is verified. */
  pieces: z.array(SpecialPiece).min(1, { error: "holds at least one piece, or is left out" }).optional(),
  downloads: z.array(Download),
  enquiry: Enquiry,
});

/**
 * A product, the original design package's Model. `related` names products only: the section renders `ModelCard`s
 * ("related products").
 */
export const ProductSchema = z.strictObject({
  ...metaShape,
  name: NonEmpty,
  brand: z.string(),
  collection: z.string().nullable(),
  category: z.string().nullable().optional(),
  type: Localized,
  /**
   * One sentence the maker prints; null when it prints none, and the record's `unknown` says so. By the owner's decision
   * such a product shows no summary line.
   */
  summary: Localized.nullable(),
  /** The uses the maker's type line names, each once; absent when the record lists none. */
  use: z
    .array(z.enum(PRODUCT_USES))
    .min(1, { error: "lists at least one use, or is left out" })
    .refine((uses) => new Set(uses).size === uses.length, { error: "lists each use once" })
    .optional(),
  /** What the piece is, as its maker names it (sanitary ware, D-100); absent where the maker's sources do not say. */
  kind: z.enum(SANITARY_KINDS).optional(),
  /** Each way the maker states the piece is installed (D-100); absent where its sources do not say. */
  mounting: z
    .array(z.enum(MOUNTINGS))
    .min(1, { error: "lists at least one mounting, or is left out" })
    .refine((list) => new Set(list).size === list.length, { error: "lists each mounting once" })
    .optional(),
  /**
   * The sub-categories of its category whose pages list it, by Afoi Deli's decision (D-100): ids of the category's
   * `subs` in taxonomy/categories.json. Absent: its collection's `sub` decides, and none means the category page alone.
   */
  subs: z
    .array(LocalId)
    .min(1, { error: "lists at least one sub-category, or is left out" })
    .refine((list) => new Set(list).size === list.length, { error: "lists each sub-category once" })
    .optional(),
  /** Mirrors alone (D-233): the evidence for its kind and its filters. Integrity rule 2. */
  mirror: MirrorFacts.optional(),
  features: z.array(Localized).optional(),
  /**
   * The name of each part of a combined finish («Crystal clear / Chrome»: glass, handle), in the parts' order, as the
   * maker's text says what each part is; absent when no source names them, and the sheet then says «Επιλογή n».
   */
  finishParts: z.array(Localized).min(2, { error: "names two parts or more" }).optional(),
  formats: z.array(FormatRow),
  formatLegend: z.array(FormatLegend),
  finishes: z.array(ProductOption),
  /** A tile decor's own articles, each with its colours in order and its picture; left out where they are not verified. */
  variants: z
    .array(DecorVariant)
    .min(1, { error: "holds at least one article, or is left out" })
    .refine((rows) => new Set(rows.map((row) => row.code)).size === rows.length, { error: "lists each code once" })
    .optional(),
  /** The maker's photographs of the decor laid. */
  installations: z.array(DecorInstallation).min(1, { error: "holds at least one photograph, or is left out" }).optional(),
  keyFacts: z.array(SpecRow),
  /**
   * The facts its card states: those of its key facts that tell it from its collection's other products (a wall panel's
   * finish thickness and mill spacing), each «label: value» in both languages; absent where none does.
   */
  cardFacts: z.array(Localized).min(1).optional(),
  technical: TechTable.optional(),
  scope: SetScope.optional(),
  downloads: z.array(Download),
  enquiry: Enquiry,
  gallery: z.array(ImageRef),
  media: z.strictObject({ card: ImageRef, pair: ImagePair.optional(), wide: ImageRef.optional() }),
  detail: z.strictObject({ statement: Localized, body: Localized, image: ImageRef }).optional(),
  statement: Localized.optional(),
  imageMode: z.enum(IMAGE_MODES),
  related: z.array(z.strictObject({ type: z.literal("product"), id: z.string() })).optional(),
  /**
   * The separately sold pieces its maker names as fitting this one (D-222): a WC's seats. Each is a product of its own,
   * with its own finishes and codes, that a visitor may add to the request beside this one. `source` is the document
   * that says so. Apart from `related`, which only suggests what to look at next; a seat seen in a photograph is none.
   */
  options: z
    .array(z.strictObject({ product: z.strictObject({ type: z.literal("product"), id: z.string() }), source: NonEmpty }))
    .min(1, { error: "names at least one piece, or is left out" })
    .refine((list) => new Set(list.map((entry) => entry.product.id)).size === list.length, { error: "names each piece once" })
    .optional(),
  preview: ProductPreview.optional(),
  /**
   * The doors a kitchen composition shows (D-197): ids of its collection's `colours`, as the maker's legend names them,
   * a glazed door apart from its solid twin. A door the collection's colours do not list (a porcelain or glass front)
   * is named by the legend only. Left out where the legend names none.
   */
  doors: z
    .array(LocalId)
    .min(1, { error: "names at least one door, or is left out" })
    .refine((list) => new Set(list).size === list.length, { error: "names each door once" })
    .optional(),
  /** A kitchen's two finishes and the points of its photograph (D-230). */
  kitchen: KitchenVariation.optional(),
});

/** A showroom: its address, phones, email, hours and map link, and its page's copy and media. */
export const ShowroomSchema = z.strictObject({
  ...metaShape,
  name: Localized,
  address: z.strictObject({ el: z.array(NonEmpty), en: z.array(NonEmpty) }),
  phones: z.array(NonEmpty),
  email: z.email({ error: "must be an email address" }),
  hours: z.array(z.strictObject({ days: Localized, daysShort: Localized.optional(), time: Localized })),
  maps: HttpUrl,
  geo: z.strictObject({ lat: z.number().min(-90).max(90), lng: z.number().min(-180).max(180) }).nullable(),
  intro: Localized.optional(),
  description: z.array(Localized).optional(),
  media: z.strictObject({
    card: ImageRef.optional(),
    hero: ImageRef.optional(),
    portraits: ImagePair.optional(),
    wide: ImageRef.optional(),
  }),
});

/** A story: a block of the Moodboard page, with the records it names. */
export const MoodboardStorySchema = z.strictObject({
  ...metaShape,
  eyebrow: Localized.optional(),
  title: Localized,
  body: Localized,
  image: ImageRef,
  wide: ImageRef.optional(),
  related: z.array(EntityRef),
  credits: z.array(z.strictObject({ role: Localized, name: NonEmpty })).optional(),
});
