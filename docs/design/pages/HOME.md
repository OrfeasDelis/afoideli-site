# Page specification: the home page

The home page drawn from the records (D-120), on `docs/design/PAGE_SPEC_TEMPLATE.md`. It is a page of the frame's family:
its lock is `docs/locks/frame.md` (version 2), and the frame's own specification is `FRAME.md`.

## Identity and status

| Item | Entry |
| --- | --- |
| Page family and visitor task | The frame's family. The visitor sees what the business carries (its product worlds, its categories and spaces, its brands), what it does and where its two showrooms are, and goes on to a category, a space, a brand, the collections or a showroom |
| Routes and languages | `/` (Greek) and `/en/` (English); WordPress's own front page answers the same (`front-page.php`) |
| Primary action | A world, a category or a space tile |
| Pilot collection or content record | None: the whole catalogue, through what `wp afd import` prepares |
| Design status | The pack's home, kept as it stood on the owner's brief of 18 December 2026 ("No designer step: I want these pages kept as they stand") |
| Data status | Versioned: `content/site/navigation.json` (`frame`, `home`), the taxonomy, the brand, collection, product and showroom records |
| Implementation status | Import verified on a test site (D-120) |
| Last reviewed date and commit | 18 December 2026, the branch `home-from-records` |
| Approved decisions and unresolved assumptions | Approved: D-119, D-120. Awaiting the owner: the rules carried into `navigation.json`'s `home` (D-120, point 1); the space pictures by the Node site's rule rather than the menu's (point 2) |

## Layout and information

| Section in reading order | Visitor question | Field keys | Editing control | Required condition | Behaviour when absent |
| --- | --- | --- | --- | --- | --- |
| The opener: five worlds over their photographs, «Όλες οι συλλογές», «Δείτε τις κατηγορίες» | What does the business carry? | `home.worlds`; the taxonomy's labels; `site.home.*`, `site.nav.worlds` | A pull request to `navigation.json` | A world's category in the taxonomy | The world is left out |
| Categories (14 tiles) and, behind «Ανά χώρο», the spaces (4 tiles) | Where do I start? | The taxonomy; each category's published collections and products, their brands and card pictures; `frame.menu.pictures`; `home.spaces`, `home.pictures` | The records; `navigation.json` | None | A category that holds nothing comes last and leads to the enquiry; a tile without a picture is the dark ground |
| The company band: text, three counts, the line of brands | Who is the business, which brands? | `site.home.company*`; the counts; `home.brands` and the brand records | The records; `navigation.json` | None | No line without a brand |
| «Τι κάνουμε» | What does it do? | `site.home.services.*` | The messages | None | |
| The showrooms | Where can I see it? | The showroom records (name, address), the theme's photographs | The records | None | «Εικόνα σε αναμονή» in place of a photograph |

The layout, its widths and the order on a phone and a wide screen are the pack's, unchanged: `assets/css/home.css` and
`site.css`, which this build does not touch. `assets/js/home.js` (unchanged) runs the opener's hover, the two ways in,
the card sizes and the line's pause, and replaces «Τι κάνουμε» and the showrooms with its own block.

## New or changed fields

| Logical key and entity | Type and unit | Source and locator | Localized? | Validation and scope | Import owner | Scraping status |
| --- | --- | --- | --- | --- | --- | --- |
| `navigation.json` `home.worlds` | Category id, theme picture, message key | The Node site's `HomePage.tsx`, WORLDS | Shared | `HomeNavigationSchema`; rule `home` | Owner | Not scraped |
| `home.brands` | Names | `brands.ts`, NAMES | Shared | Each once | Owner | Not scraped |
| `home.spaces` | Space id, message key, category ids | `spaces.ts`, SPACES | Shared | Categories of the taxonomy | Owner | Not scraped |
| `home.pictures` | Theme picture with size, description, crop position | `categories.ts`, WEB_PHOTOS (the enclosures' only, the one the pack showed) | EL/EN | Size held to the file by `tests/content/home-navigation.test.ts` | Owner | Not scraped |

## Relationships and interaction

- A tile leads to its category (`/categories/<id>`) or, for one that holds nothing, to the contact page's enquiry preset
  for it; a space to `/spaces/<id>`; a brand with a record to `/brands/<id>`; a showroom to its page.
- The two ways in are a radio group with a roving tab stop; without script the categories show.
- The line of brands pauses on hover, on focus and by its button; under reduced motion it stands still and the button
  is left out.

## Assets and documents

| Slot | Role and applicable IDs | Source | Crop and focal point | Alt or caption needs | Missing or failed asset behaviour |
| --- | --- | --- | --- | --- | --- |
| Opener photographs 1 to 4 | Theme files `assets/img/floor-bath/landing-*.jpg`, in 640, 960, 1280 and 1600 pixels besides the original | The design package | Cover, as the pack | `site.home.worldAlt.*`, on the active one only | The dark ground |
| Opener photograph 5 (wellness) | The wellness tile's picture | Picture store | Cover | The record's | The first photograph stays as backdrop (`home.js`) |
| Category and space tiles | Card pictures | Picture store; the enclosures' a theme file | Cover, the record's or `home.pictures`' position | The record's or `home.pictures`' | The dark ground |
| Brand logos | Theme files `assets/img/brands/<id>.*` | Supplied by the owner | Contained 140 × 40 | The brand's name (none on the loop's copy) | The name in type |
| Showroom photographs | Theme files `assets/img/showrooms/<id>.*` | Supplied by the owner | As the pack | `site.common.showroomAlt` | «Εικόνα σε αναμονή» |

## Data, loading and budgets

| Item | Entry |
| --- | --- |
| Page type | `editorial`: its budgets in `afoideli-core/config/budgets.json` (placeholders, `"measured": false`; measured here, see "Verification") |
| Reads | At a request: the option `afd_frame` (autoloaded; its `home` part), the theme's messages, `assets/pictures.json`, the list of `assets/img/brands/`. No record, no table, no query of its own. At import: the category terms, the records table (brands, collections, products, showrooms), which pages are published, `afd_site` |
| First HTML | The whole page: five sections, 14 category tiles and 4 space tiles, 25 brands (twice, for the loop), four services, two showrooms; the islands Hero, HomeBrowse, BrandLine. The first opener photograph with `fetchpriority="high"`, `srcset`, `sizes="100vw"`, `width`, `height`; preloaded by `imagesrcset`/`imagesizes`; on Greek pages the white logo preloaded (the frame's) |
| On demand | Every other picture `loading="lazy"`; the menu's data, as on every page |
| Missing data | See the lock, part 1, "The home", and part 4 |
| Caches stale when | The prepared frame's fingerprint changes (brand, collection, product and showroom records and where each is published, the category terms, `content/site/`, the builder's revision): `wp afd import` prepares it again and fires `afoideli_frame_published`; a theme deploy for a logo or photograph |
| Addresses | `/` and `/en/` only; `#categories` inside the page |
| Tests | `tests/wp/suites/home.mjs`, `frame.mjs`, `site-head.mjs`; `tests/content/home-navigation.test.ts`, `theme-pictures.test.ts`; the whole catalogue |

## Search and publication

| Decision | Page-specific requirement |
| --- | --- |
| Visitor intent and page identity | The business, its categories and its showrooms |
| Readable structure | One visually hidden `h1` (`site.home.title`), an `h2` per section; every tile and brand a plain link in the first HTML |
| Metadata and ownership | Title: the company's name (`settings.json`). Description and Open Graph: the plugin's `inc/business.php` (D-117), once |
| URLs and translations | Canonical `/` and `/en/`; alternates el, en, x-default |
| Structured data | The business and its showrooms' addresses, by `inc/business.php`, once |
| Media and performance | The first opener photograph is the largest paint; it alone is fetched first; see "Verification" |

## Verification and handoff

| Scenario | Expected result | Actual result or pending work |
| --- | --- | --- |
| Greek and English, phone and wide screen | The page as the pack's, the opener's pictures in several widths | Seen at 390 and 1440 px in Chrome without a window; the pull request lists the pixels that differ |
| Initial HTML and page metadata | The pack's HTML but the opener's `<img>` and the head's preloads | Compared with main's, both languages (the pull request) |
| Re-import | Nothing changes; a rule or record changed shows | `tests/wp/suites/home.mjs` |
| Image loading and page experience | Lab measurements on a local server, before and after | In the pull request; not on a real phone or host |

Next: the owner's answers on the rules of `home` (D-120, awaiting the owner); the catalogue pictures' widths (D-121).
