// The names lib/content shares: languages, stages, record types, page keys and the closed lists the schemas allow.
// Pure, with no Zod and no Node built-ins, so that routes.ts, which client components may import, can use it.

export const LOCALES = ["el", "en"] as const;
export type Locale = (typeof LOCALES)[number];
/** Greek is served at the root, English under /en. */
export const DEFAULT_LOCALE: Locale = "el";

/** The site's stages: review renders every record; production serves only published records. */
export const STAGES = ["review", "production"] as const;
export type Stage = (typeof STAGES)[number];

export const STATUSES = ["placeholder", "review", "published"] as const;
export type Status = (typeof STATUSES)[number];

export const ENTITY_TYPES = ["brand", "collection", "product", "showroom", "story"] as const;
export type EntityType = (typeof ENTITY_TYPES)[number];

/** The record types that own a page; a story has no route of its own. */
export const ROUTED_TYPES = ["brand", "collection", "product", "showroom"] as const;
export type RoutedType = (typeof ROUTED_TYPES)[number];

/** Folder of each record type under content/. */
export const ENTITY_FOLDERS: Readonly<Record<EntityType, string>> = {
  brand: "brands",
  collection: "collections",
  product: "products",
  showroom: "showrooms",
  story: "moodboard",
};

export const PAGE_KEYS = ["home", "brands", "collections", "products", "moodboard", "showrooms", "about", "contact", "privacy"] as const;
export type PageKey = (typeof PAGE_KEYS)[number];

/**
 * The pages the site serves whether or not content/ holds their record: Home, the Brands, Collections and Showrooms
 * indexes and Contact are built from the records of other types and the site's messages. A link to one of them resolves
 * without a page record; the other keys (Products, Moodboard, About, Privacy) have no page until their record and template
 * exist.
 */
export const SERVED_PAGE_KEYS: readonly PageKey[] = ["home", "brands", "collections", "showrooms", "contact"];

export const ENQUIRY_TYPES = ["info", "samples", "project", "showroom"] as const;
export type EnquiryType = (typeof ENQUIRY_TYPES)[number];

export const DOWNLOAD_TYPES = ["PDF", "DWG", "DXF", "3DS", "ZIP"] as const;
export type DownloadType = (typeof DOWNLOAD_TYPES)[number];

export const DOWNLOAD_STATUSES = ["available", "request"] as const;
export type DownloadStatus = (typeof DOWNLOAD_STATUSES)[number];

/** The two files a tile collection's page gives a place of their own; every other document is asked for. */
export const DOWNLOAD_SLOTS = ["catalogue", "technical"] as const;
export type DownloadSlot = (typeof DOWNLOAD_SLOTS)[number];

/** What a photograph that is not a setting shows: such a picture never opens the tiles category (D-221). */
export const PHOTO_VIEWS = ["product", "detail"] as const;
export type PhotoView = (typeof PHOTO_VIEWS)[number];

/** A tile's outline where its printed size does not say it. */
export const TILE_SHAPES = ["hexagon", "diamond", "triangle", "round", "irregular"] as const;
export type TileShape = (typeof TILE_SHAPES)[number];

export const OPTION_STATUSES = ["documented", "unavailable", "unknown"] as const;
export type OptionStatus = (typeof OPTION_STATUSES)[number];

export const IMAGE_RIGHTS = ["cleared", "review", "none"] as const;
export type ImageRights = (typeof IMAGE_RIGHTS)[number];

export const APPLICATIONS = ["floor", "wall", "outdoor", "pool", "worktop"] as const;
export type Application = (typeof APPLICATIONS)[number];

export const FORMAT_GROUPS = ["slab", "tile", "small", "brick"] as const;
export type FormatGroup = (typeof FORMAT_GROUPS)[number];

export const IMAGE_MODES = ["context", "isolated"] as const;
export type ImageMode = (typeof IMAGE_MODES)[number];

/** Where the enquiry forms' consent sentence (site/settings.json, enquiry.consent) links the Privacy page. */
export const PRIVACY_MARKER = "{privacy}";

/** The literal that begins copy which is not a confirmed fact; a record holding it is never published. */
export const PLACEHOLDER = "[PLACEHOLDER]";

/** Slugs and ids: lowercase, hyphens, at most 64 characters. */
export const SLUG_PATTERN = /^[a-z0-9]+(-[a-z0-9]+)*$/;
export const SLUG_MAX_LENGTH = 64;

/** The key of `formats` and of `material`'s inner maps when a collection has no surfaces. */
export const NO_SURFACE = "_";

export function isLocale(value: unknown): value is Locale {
  return typeof value === "string" && (LOCALES as readonly string[]).includes(value);
}

/**
 * The uses a fitting's record may list, in the fittings page's order: what the maker's type line names, so that a mixer
 * for washbasin and bathtub stands in both groups. A record that lists none is grouped by its type line's words.
 */
export const PRODUCT_USES = ["basin", "bidet", "shower", "bath", "kitchen"] as const;
export type ProductUse = (typeof PRODUCT_USES)[number];

/**
 * What a piece of sanitary ware is, as its maker names it (D-100): a WC, a bidet, a washbasin, a seat and cover, a
 * washbasin with its cabinet, a fitting made for another piece, a bathtub. The sanitary category page's «Είδος» filter
 * reads it; a piece the maker's sources do not name as one of these has none.
 */
export const SANITARY_KINDS = ["wc", "bidet", "basin", "seat", "vanity", "fitting", "bath"] as const;
export type SanitaryKind = (typeof SANITARY_KINDS)[number];

/**
 * How a piece is installed, as its maker states it (D-100): each a way the maker names for this article. A piece made
 * to go either way («on top or wall-hung») lists both. The sanitary category page's «Τοποθέτηση» filter reads them.
 */
export const MOUNTINGS = ["wall-hung", "floor-standing", "back-to-wall", "freestanding", "countertop", "semi-recessed", "undercounter", "pedestal"] as const;
export type Mounting = (typeof MOUNTINGS)[number];

/**
 * The parts of a piece whose finishes are chosen apart, as a product's «Try finishes» preview outlines them (D-111):
 * the washbasin's ceramic, the cabinet's lacquer or wood, the towel rail's metal. A finish's part follows from the
 * heading its maker prints over it, as its material does (docs/locks/sanitary-collection.md, part 1).
 */
export const PREVIEW_PARTS = ["basin", "cabinet", "towel-rail"] as const;
export type PreviewPart = (typeof PREVIEW_PARTS)[number];

/**
 * What a mirror's maker documents of it (D-233), the values the mirrors' filters read. Their words in both languages, and
 * the kinds the mirrors are listed under, are the plugin's (inc/listing/groups.php).
 */
export const MIRROR_STORAGE = ["cabinet", "shelf"] as const;
export const MIRROR_SHAPES = ["round", "oval", "rectangle"] as const;
export const MIRROR_MOUNTINGS = ["wall", "ceiling"] as const;
export const MIRROR_LIGHTING = ["led", "unlit"] as const;
export const MIRROR_FRAMES = ["metal", "glass", "wood", "ceramic"] as const;
