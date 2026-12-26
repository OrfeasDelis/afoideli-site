// `Site` is stored in two files (site/settings.json holds every key but `navigation`, site/navigation.json holds
// `navigation`), beside the redirects (site/redirects.json, which proxy.ts applies), the search's synonyms
// (site/synonyms.json) and the categories (taxonomy/categories.json).
import { z } from "zod";
import { PRIVACY_MARKER, STATUSES } from "../constants.ts";
import { HttpUrl, ImageRef, LocalId, Localized, NavItem, NonEmpty, PublicPath, Source } from "./shared.ts";

const occurrences = (text: string, part: string): number => text.split(part).length - 1;

/**
 * The enquiry forms' consent sentence, in both languages: content, since it states how the business uses a visitor's
 * details. Each language writes PRIVACY_MARKER once, where the link to the Privacy page goes.
 */
const ConsentSentence = Localized.refine((line) => NonEmpty.safeParse(line.el).success && NonEmpty.safeParse(line.en).success, {
  error: "must hold the consent sentence in both languages",
}).refine((line) => occurrences(line.el, PRIVACY_MARKER) === 1 && occurrences(line.en, PRIVACY_MARKER) === 1, {
  error: `must write ${PRIVACY_MARKER} once in each language, where the link to the Privacy page goes`,
});

export const SiteSettingsSchema = z.strictObject({
  status: z.enum(STATUSES),
  sources: z.array(Source),
  company: z.strictObject({
    name: Localized,
    since: z.number().int().positive().nullable(),
    email: z.email({ error: "must be an email address" }),
    web: NonEmpty,
    vat: z.string().nullable(),
    gemi: z.string().nullable(),
  }),
  footer: z.strictObject({ line: Localized, social: z.array(z.strictObject({ label: NonEmpty, url: HttpUrl })) }),
  assist: z.strictObject({ title: Localized, body: Localized }),
  enquiry: z.strictObject({ consent: ConsentSentence }),
  seo: z.strictObject({ titleTemplate: Localized, description: Localized, image: ImageRef.nullable() }),
});

/**
 * The frame's rules (D-119): what the WordPress theme's header menu and footer list, and in which order, written here so
 * that the owner changes them by a pull request. `wp afd import` reads them with the taxonomy, the showroom records and
 * the settings into the frame's prepared data. Every name is an id: a category of content/taxonomy/categories.json, a
 * collection (whose card picture the menu shows beside its category), a page of FRAME_PAGES, a space, or the key of an
 * interface word of the theme's messages (`words`). Labels are never typed here: a category's comes from the taxonomy,
 * a showroom's from its record, every other word from the messages. The integrity pass holds the ids (integrity/frame.ts).
 */
export const FRAME_PAGES = ["home", "categories", "collections", "brands", "showrooms", "contact", "enquiry", "credits", "moodboards"] as const;
const MessageKey = z.string().regex(/^[A-Za-z]+(?:\.[A-Za-z]+)+$/u, { error: "must be the dotted key of an interface word, such as ds.brands" });
const FramePageLink = z.strictObject({ page: z.enum(FRAME_PAGES), words: MessageKey });
const FrameFooterLink = z.union([
  FramePageLink,
  z.strictObject({ categories: z.literal(true) }),
  z.strictObject({ showrooms: z.literal(true) }),
  z.strictObject({ web: z.literal(true) }),
  /** Every space of `menu.spaces`, as plain links (D-136: the home no longer links them). */
  z.strictObject({ spaces: z.literal(true) }),
]);
/**
 * A word of the v2 menu (D-131): the key of an interface word of the theme's messages, or, where the messages hold none,
 * the word itself in both languages. The owner's brief names these words («Category», «Feel», «More categories»,
 * «Moodboards»); they are written here, not in a template.
 */
const FrameText = Localized.refine((text) => text.el.trim() !== "" && text.en.trim() !== "", { error: "must hold the word in both languages" });
const FrameWord = z.union([z.strictObject({ words: MessageKey }), z.strictObject({ label: FrameText })]);
/** A link of the menu's side: a page of the site with its word, or the saved list's button (`saved`). */
const FrameSideLink = z.union([
  z.strictObject({ page: z.enum(FRAME_PAGES), words: MessageKey }),
  z.strictObject({ page: z.enum(FRAME_PAGES), label: FrameText }),
  z.strictObject({ saved: z.literal(true), words: MessageKey }),
]);
/** A part of the menu (D-211): its heading and the categories under it, in order. */
const FrameGroup = z.strictObject({ label: FrameText, categories: z.array(LocalId).min(1) });
export const FrameNavigationSchema = z.strictObject({
  /** The categories in the order the menu, the footer and Home list them; one the taxonomy adds comes after, in its order. */
  categories: z.array(LocalId).min(1),
  /** The categories whose sub-categories have pages of their own, so the menu lists those that hold something. */
  subPages: z.array(LocalId),
  /**
   * The categories of `subPages` whose sub-categories are all listed, whether they hold something or not (D-223): one that
   * holds nothing answers with its enquiry.
   */
  allSubs: z.array(LocalId).optional(),
  menu: z.strictObject({
    /** The products panel's columns; a category no column names joins the last. */
    columns: z.array(z.array(LocalId)).min(1),
    /** For a category, the collection whose card picture the menu shows beside it. */
    pictures: z.record(LocalId, LocalId),
    allProducts: FramePageLink,
    library: z.strictObject({ words: MessageKey, links: z.array(FramePageLink) }),
    spaces: z.strictObject({ words: MessageKey, links: z.array(z.strictObject({ space: LocalId, words: MessageKey })) }),
    showrooms: z.strictObject({ words: MessageKey }),
    enquiry: FramePageLink,
    /** The word of the home's fold of the other categories (D-136), and of the menu's fold of those that hold nothing yet (D-211). */
    tabs: z.strictObject({ more: FrameWord, request: FrameWord }).optional(),
    /** The menu's parts, by the place a visitor is making (D-211); a category that holds something and that no part names joins the last. */
    groups: z.array(FrameGroup).optional(),
    /** The categories the home's families show, in order (D-136). */
    featured: z.array(LocalId).optional(),
    /** The v2 menu's side links, in order (D-131): Moodboards, Brands, the saved list, Showrooms, Contact. */
    side: z.array(FrameSideLink).optional(),
  }),
  /** The footer's columns, each a title and its links: pages, every category, every showroom, every space, the company's web address. */
  footer: z.array(z.strictObject({ words: MessageKey, links: z.array(FrameFooterLink).min(1) })).min(1),
});

/**
 * The home page's rules (D-120): what the theme's home shows beside what the frame names, carried from the Node site's
 * code (components/templates/home/HomePage.tsx, components/pages/brands.ts, spaces.ts, categories.ts) so that the owner
 * changes them by a pull request. `wp afd import` reads them with the taxonomy and the records into the home's prepared
 * data. As in `frame`, a word is the key of an interface word; the brands' names and the one picture's description are
 * the only text, carried verbatim from the pack's home of 11 December. The integrity pass holds the ids and the files
 * (integrity/frame.ts).
 */
const PixelSize = z.number().int().positive();
const HomePicture = z.strictObject({
  /** A picture of the theme's assets/img/, named as under public/ (the two folders are held identical, D-117). */
  src: PublicPath,
  width: PixelSize,
  height: PixelSize,
  alt: Localized,
  position: z.string().regex(/^[a-z0-9.%\s-]+$/i, { error: "must be a CSS object-position such as 50% 40%" }).optional(),
  /** Whose photograph it is and where it was published, said under it on the category's own page (D-223). */
  credit: z.strictObject({ text: z.string().min(1), href: z.url({ protocol: /^https$/ }) }).optional(),
  /** The question that page asks the visitor before its enquiry. */
  lead: Localized.optional(),
});
export const HomeNavigationSchema = z.strictObject({
  /**
   * The opener's slides, in order (D-120; a manual sequence since D-136): a category, with a picture or without one to
   * show the category's own. A theme picture (under public/) carries the key of its description, or `decorative` where
   * no text describes it yet (the slide's heading names the category); a picture of the store (`/media/…`) takes its
   * description, size and rights from the record that holds it.
   */
  worlds: z
    .array(z.strictObject({ category: LocalId, picture: PublicPath.optional(), words: MessageKey.optional(), decorative: z.literal(true).optional() }))
    .min(1)
    .refine(
      (worlds) =>
        worlds.every((world) => {
          if (world.picture === undefined) return world.words === undefined && world.decorative === undefined;
          if (world.picture.startsWith("/media/")) return world.words === undefined && world.decorative === undefined;
          return (world.words === undefined) !== (world.decorative === undefined);
        }),
      { error: "a world names a theme picture with the key of its description or `decorative`, a store picture alone, or neither" },
    ),
  /**
   * The product families' pictures (D-136): for a featured category, the picture its gallery tile shows, a store
   * picture a record holds or a theme picture; the tile's text names it, so the picture is decorative. A category it
   * does not name shows its own picture.
   */
  families: z.record(LocalId, PublicPath).optional(),
  /** The owner's brands in his order, by name (brands.ts, NAMES); every other brand record follows, in its id's order. */
  brands: z.array(NonEmpty).min(1),
  /** The four ways in by space: the space, the key of its name, and the categories it gathers, in order (spaces.ts). */
  spaces: z.array(z.strictObject({ space: LocalId, words: MessageKey, categories: z.array(LocalId).min(1) })).min(1),
  /** The picture of a category that holds nothing yet (categories.ts, WEB_PHOTOS): its tile leads to the enquiry. */
  pictures: z.record(LocalId, HomePicture),
});

const CssPosition = z.string().regex(/^[0-9.]+% [0-9.]+%$/, { error: "must be an object-position such as 42% 50%" });
const KitchenPlan = z.strictObject({ product: NonEmpty, note: Localized });
/**
 * The Kitchens page (D-230): the photographs it opens on, in order, each a kitchen's own with the point its crop keeps on a
 * wide and on an upright screen; for each layout the kitchen it is shown with and Afoi Deli's advice; and the invitation,
 * with the kitchen whose closer view (`kitchen.detail`) stands beside it. Each id is a product of a kitchen collection
 * (integrity rule 2). A kitchen not published is passed over, and another of its layout stands in.
 */
export const KitchensNavigationSchema = z.strictObject({
  cover: z.array(z.strictObject({ product: NonEmpty, position: CssPosition.optional(), portraitPosition: CssPosition.optional() })).min(1).max(4),
  layouts: z.strictObject({ island: KitchenPlan, linear: KitchenPlan, corner: KitchenPlan, u: KitchenPlan }),
  invitation: z.strictObject({ label: Localized, title: Localized, text: Localized, product: NonEmpty.optional() }),
});

export const SiteNavigationSchema = z.strictObject({
  header: z.array(NavItem),
  footer: z.array(z.strictObject({ title: Localized, items: z.array(NavItem) })),
  frame: FrameNavigationSchema.optional(),
  home: HomeNavigationSchema.optional(),
  kitchens: KitchensNavigationSchema.optional(),
});

/**
 * A path on this site: one leading slash and not two, no backslash, whitespace or control character. A URL parser reads
 * "//host", "/\host" and "/<tab>/host" as another host, so a redirect to any of them would leave the site.
 */
const SitePath = z.string().regex(/^\/(?![/\\])[^\s\\\p{Cc}]*$/u, { error: "must be a path on this site, beginning with one / and holding no \\ or space" });

export const RedirectSchema = z.strictObject({ from: SitePath, to: SitePath });
export const RedirectsSchema = z.array(RedirectSchema);

/**
 * The search's synonyms, a short list the owner edits: content/site/synonyms.json, for each language a list of groups of
 * words that find one another. A word is one word in lower case, letters and figures, a hyphen inside allowed; a group
 * holds two to twelve. That each group leads to something the site holds, and that a word belongs to one group, is the
 * integrity pass's (integrity/synonyms.ts).
 */
const SynonymWord = z
  .string()
  .max(40)
  .regex(/^[\p{L}\p{M}\p{N}]+(?:-[\p{L}\p{M}\p{N}]+)*$/u, { error: "must be one word: letters and figures, a hyphen inside allowed, no space" })
  .refine((word) => word === word.toLowerCase(), { error: "must be written in lower case" });
const SynonymGroup = z.array(SynonymWord).min(2, { error: "a group holds at least two words" }).max(12);
export const SynonymsSchema = z.strictObject({
  /** A line for whoever edits the file: what it is for and its rule. Never shown. */
  note: z.string().max(1000).optional(),
  el: z.array(SynonymGroup).max(200),
  en: z.array(SynonymGroup).max(200),
});

/**
 * A category: its `label` in both languages, and `proposed` for a label the owner has not confirmed. A sub-category may
 * also carry `short`, the word it goes by where it stands among its siblings (the tiles category's line of looks:
 * «Πέτρα» for «Όψη πέτρας», D-095); a page uses `label` where there is none. `proposed` covers it too.
 */
export const CategorySchema = z.strictObject({
  id: LocalId,
  label: Localized,
  proposed: z.boolean().optional(),
  subs: z.array(z.strictObject({ id: LocalId, label: Localized, short: Localized.optional(), proposed: z.boolean().optional() })),
});
export const CategoriesSchema = z.array(CategorySchema);
