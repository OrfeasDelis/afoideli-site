# Lock: The frame

The frame draws the header, the menu's data, the footer, the saved list's drawer and the toast around every page of the
site, in Greek and English: the pack's pages, WordPress's own pages and the families built from the records; and the
home page, `/` and `/en/` (D-120). It was not designed on a collection: it is the frame and the home the pack drew until
D-119 and D-120, now drawn from the records.

| Item | Entry |
| --- | --- |
| Pages | Every address of the site, `/…` and `/en/…`; the home, `/` and `/en/`; the route `GET /wp-json/afd/v1/frame?lang=el|en` |
| Records | None of its own (`records: null`). It reads the taxonomy, the showroom and brand records, the sub-categories, categories, brands and card pictures of collections and products, and `content/site/navigation.json` (`frame`, `home`) and `settings.json`, as prepared by `wp afd import` |
| Specification | `docs/design/pages/FRAME.md`; the home's, `docs/design/pages/HOME.md` |
| Pilot | None: the whole catalogue |
| Approved | Built on D-119 on the owner's brief of 18 December 2026 ("The frame (header, menu, footer) drawn from the records, not the pack. […] The look stays exactly as it is today"); merged before it had a lock, so written and pinned in its own pull request (`docs/locks/README.md`) |

**v2 (D-131, D-136).** The owner merged the design of #76 for this family: the header, the menu and the footer follow it
since version 9, the home since version 10. Its look replaces D-119's; the records, the route, the fingerprint and the import's rules stay.

The home belongs to this family (`docs/locks/README.md`: "The frame is the header, the menu, the footer, the home and
the contact page"). It left the pack on D-120: its files joined this lock and it was pinned again (version 2), on the
owner's brief of 18 December 2026 ("2. The home page drawn from the records, not the pack. […] The look stays exactly
as it is today"). The contact page stays a page of the pack and is not covered here.

## 1. What to collect

The frame shows no record of its own: nothing is collected for it.

| The frame shows | From | When it is silent |
| --- | --- | --- |
| A category's label | `content/taxonomy/categories.json` | The category's id |
| Whether a category holds something, and its brands and first picture on the home | Published collections and products by `category`, collections by `alsoIn` too (D-228) | The category answers with its enquiry |
| The fold of the mirrors (D-233) | The kinds their published records give, in the listing's order, from two, each a view of the category's one page; the kind shown is marked | No fold |
| The fold of accessories (D-229) | The groups of the listing mapping (`AFOIDELI_LCAT_LINES`) that hold a published piece, in its order, each a view of the category's one page (`?line=<key>&view=products#browse`); the group shown is marked. Not in the route's data, nor an enquiry's subject | A group that holds nothing is left out |
| A category's fold in the menu (D-224) | Its sub-categories that hold something, from one; before, from two | No fold |
| Contact with a colour named (D-224) | `?items=<collection>.<colour>[,…]`, at most two, named from the records (`inc/enquiry/site.php`), listed over the fields and sent as the request's choices | What the records do not hold is left out |
| A sub-category in the menu | The taxonomy's sub-category, listed when a published collection (`sub`) or product (`subs`, else its collection's `sub`) is filed under it, for the categories of `frame.subPages` | Not listed |
| A category's menu picture | `media.card.src` of the collection named in `frame.menu.pictures` | `core.js`'s own picture |
| A showroom's name, address, phones | The showroom's record (`name`, `address`, `phones`), in its `order` | Not listed |
| A showroom's email, map link and hours (the footer, D-131) | The showroom's record (`email`, `maps`, `hours[].days`, `hours[].time`) | That line is left out |
| The menu's featured categories, tabs and side links (D-131) | `frame.menu.featured`, `tabs`, `side`; a category is featured while it holds a published collection or product | Under «More categories»; a category that holds nothing leads to its enquiry |
| A way in by feel (D-131) | `frame.menu.feel` names the looks; a collection has a feel by its own `sub`, as collected; the label is the taxonomy's `short`, else `label`; the picture the card of its first published collection with cleared rights | Not listed while no published collection is filed under it |
| The company's name, web address, email, the consent line | `content/site/settings.json` | Left out |

#### The home

| The home shows | From | When it is silent |
| --- | --- | --- |
| A category tile: label, link | The taxonomy; a category that holds no published collection or product comes last and leads to `/contact?type=info&category=<id>#enquiry` | The category's id |
| A category tile's brands | The brands of its published collections and of its published products of no collection, in the line of brands' order | No line |
| A category tile's picture | The card (`media.card`) of the collection `frame.menu.pictures` names; else its first published collection's card in the listings' order (`order`, Greek name, id) whose rights are cleared, else its first product's; a category that holds nothing, `home.pictures` | The dark ground, no picture |
| The opener's slides (D-136) | `home.worlds`, in order: the category's label and link; a theme photograph with its description from the messages (or `decorative`), a store photograph with the description, size and rights of the record that holds it, or the category tile's picture | A slide whose category is missing is left out; a store picture no record holds: the category's own |
| The product families (D-136) | `frame.menu.featured` that hold something, in order; `home.families`' picture (store or theme, decorative), else the category tile's picture; every other category under «More categories» (`frame.menu.tabs.more`) | Not listed; «More categories» left out when empty |
| The brand ribbon (D-136) | `home.brands`, the owner's, in his order, then every other brand record in the listings' order; a link where the brand has a record; its logo where the theme holds `assets/img/brands/<id>.svg|png|webp` (on paper since D-136) | The brand's name, unlinked |
| The counts | The published showrooms, the categories, the brands of the line | |
| The showrooms | The footer's (D-131); the home has no section of its own since D-136 | |
| Every other word | The theme's messages (`site.home`, `site.nav.worlds`, `site.showrooms`, `site.common`, `ds`) | Empty |

### Never collected

Prices, stock, delivery times, discounts and ratings; counts (the Node site showed none, "because the site holds no
real number for a category's rows").

## 2. How the page is laid out

**The finish and the motion (D-214).** One layer over every page: `inc/finish.php`, `assets/css/finish.css` and
`assets/js/finish.js`, pinned here because it is on every page. "The finish and the motion (D-214)" of
`docs/design/pages/FRAME.md` holds the rules, and governs any differences below. Where it differs from another family's
lock on margins, titles, trails, filters or motion, it holds there too.

**Compacting (D-211).** The menu stands in three parts by place; the brand ribbon has no pause button; the shared families of the filters
(`inc/listing/groups.php`) are pinned here. "Compacting (D-211)" of `docs/design/pages/FRAME.md` holds the
rules, and governs any differences below.

**Product choices (D-125).** Apply these rules across Greek and English pages on desktop and mobile, including the pack. They supersede
earlier instructions on the same controls.

- Omit totals on the Collections and Products tabs. Keep filter counts, card facts and pagination.
- Collection cards link to the range. Save and enquiry actions belong to individual products and selected
  articles. Ignore whole collections and retired tile fittings in old lists and shares.
- Show a choice in the selector or table, once. Keep the action row free of a duplicate readout.
- Omit «Σχετικά με» / “About” chips from all forms. Carry verified product or article details separately from
  the visitor's message. A direct quote from the list includes its choices and group names. An ordinary contact
  visit must not attach the saved list. Keep general enquiries, showroom bookings and file requests available.

**Catalogue update (D-124).** Keep the plus for saving. Use chevrons to expand sections and grid icons to change
density. Show six static brand links and one directory link on the home page. Let the visitor group, edit and
share saved choices and request a quote. Keep the preset request type editable. Arrow keys move between request types and Space confirms the checked option. The shared
rules in `docs/design/pages/FRAME.md` and this update govern any differences below.

**Visibility update (D-123).** Use the shared catalogue hierarchy in both languages on pages drawn from records
and on existing pack pages. The category invitation reads the title and body from site settings and links to the
showroom enquiry. Make confirmed selections visible in the header, on their controls and in the saved list. The
shared rules in `docs/design/pages/FRAME.md` and this update govern any differences below.

**Interaction update (D-122).** The shared rules in `docs/design/pages/FRAME.md` govern phone actions throughout the site. Pin `assets/js/core.js`
here with the shared stylesheet. Keep only one live control for each action. Keep the saved list and its count in
step with the visitor's last press. Only a non-empty phone drawer offers the link to Contact.

One template draws the frame on every page: `views/frame-header.php`, `views/frame-footer.php`, with the theme's
`inc/frame.php`, which also draws the menu's dialog; the plugin's `inc/frame.php` and `inc/frame-build.php` prepare its
data and the home's; `assets/css/menu.css` styles the header, the menu and the footer (D-131), and `assets/js/core.js`
opens the menu, switches its tabs and turns the transparent header solid on scroll. One template draws the home: `views/home.php` with `inc/home.php`,
styled by `assets/css/home.css`, with `assets/js/home.js` for its opener, its two ways in and its line of brands.

### Sections

| Order | Section | Shows when | On a phone | On a wide screen |
| --- | --- | --- | --- | --- |
| 1 | Skip link | Always, visible on focus | As the pack | As the pack |
| 2 | Header: Menu and Search, the centred wordmark, Showrooms, the saved list (count), the language | Always | Icons with names; the language in the menu below 365 px | Words and icons |
| 3 | Menu dialog: Category and Feel, «More categories», the side links | When «Μενού» is opened | Full width, one column | 810 px from the left, two columns |
| 4 | Footer: both showrooms, then the ink bar with the links and languages | Always (the current home: without the showrooms its body shows) | One showroom under the other | Side by side |
| 5 | Drawer, toast | When opened, when a message is shown | D-122 | As the pack |

#### The home's sections

| Order | Section | Shows when | On a phone | On a wide screen |
| --- | --- | --- | --- | --- |
| 1 | The opener: one slide per category over its photograph, the first viewport, the transparent header; previous, next, swipe, arrow keys | Always; the pager with script | Pager without progress | Progress 01–0n and the arrow down |
| 2 | The product families and «More categories», the Moodboards link | Always | Two columns | Three columns |
| 3 | The company section: kicker, statement, three figures | Always | Stacked | Three columns |
| 4 | The brand ribbon, its pause and «All brands» | When there is a brand | Narrower marks | As the design |
| 5 | The footer's showrooms (the frame) | Always | | |

### What may differ between two pages of the family

| Difference | Decided by | Values |
| --- | --- | --- |
| The header's variant | The page's address: the home (`/`, `/en/`) | `over`, transparent over the opener and solid on scroll (D-136); elsewhere the paper header (D-131) |
| The logo | The page's language | Greek lockup (PNG), Latin lockup (SVG) |
| The language links | The page's alternates | The page in each language, else that language's home |

### Shared parts

This lock is the shared parts. The families' locks do not restate them.

## 3. How it is published and found

### The road

A change to the menu or the footer is a pull request that changes `content/site/navigation.json` (or the taxonomy, or
a showroom's record); `npm run content:check` holds every id it names (rule `frame`); after the merge and the deploy,
`wp afd import` prepares the frame again and `wp afd verify` fails while it is out of date.

### What the page gives a search engine

| Output | Rule | Built from | State |
| --- | --- | --- | --- |
| Links to the page and from it | Every category, the library pages and the showrooms are plain links in the footer of every page | The prepared frame | built |
| Language links | The page's own address in the other language | `%%ALT%%`, the record's alternates | built |
| Headings | No `h1`; the footer's headline is an `h2` | Words | built |
| Structured data | None of its own; on the home, the business and its showrooms by the plugin's `inc/business.php` (D-117), once | | decided |
| The home's head | Its title is the company's name (`settings.json`); its canonical `/` or `/en/` and three language links; its description and Open Graph from `inc/business.php`, once | The prepared data, `settings.json` | built |

## 4. What loads when, and its budgets

### The data it reads

At a request: the option `afd_frame` (autoloaded) and the theme's messages; on the home also its `home` part, the
theme's `assets/pictures.json` (the sizes and widths of its own pictures, written by `scripts/theme-pictures.mjs`) and
the list of its logo files. No record, no table. At import: the category terms, the records table (brands,
collections, products, showrooms), which pages are published, the option `afd_site`.

### The first HTML, and what comes later

| In the first HTML | Fetched when asked |
| --- | --- |
| The skip link, the header, the opening `<main>`, the footer with both showrooms, every category, library page and showroom, the menu's dialog (closed; since D-131), the drawer, the toast; the config's `frame`, the route's address | The enquiry contacts (`GET /wp-json/afd/v1/frame`), once, when an enquiry form first needs them; the showroom photographs and the feels' 320 px thumbnails, lazily |
| On the home (D-136): the whole page (six slides, six families, «More categories», the company section, the ribbon's two copies) and its islands (Hero, BrandLine, counts only); the first slide's photograph `fetchpriority="high"` with `srcset`/`sizes` and preloaded by `imagesrcset`; the white logo preloaded on Greek pages | Every other picture is `loading="lazy"` (a later slide's when it is about to show); no brand logo is preloaded |

Pictures: the opener's four theme photographs in 640, 960, 1280 and 1600 pixels wide besides the original
(`scripts/theme-pictures.mjs`, the same crop); the catalogue's pictures (category and space tiles, the wellness world)
one file each from the picture store until D-121 settles their widths.

### When data is missing

| Missing | The page |
| --- | --- |
| The option (no import yet) | The header and the footer's words print; the lists are empty; the menu does not open; `wp afd verify` fails ("frame: missing") |
| A category's picture | `core.js`'s own picture for it |
| The route fails | The menu does not open; the next click asks again |
| The home's part (no import since D-120) | The home prints its words and its showrooms; no tile, world or brand; `wp afd verify` fails ("frame: out of date") |

### Caches

The option is prepared again when its fingerprint changes: the records' hashes (brands, collections, products,
showrooms) and where each is published, the category terms, the hash of `content/site/`, the builder's revision
(`AFOIDELI_FRAME_ENGINE`, 4 since D-131). A logo file or a theme photograph is the theme's: a deploy of the theme shows
it. The route's address carries that fingerprint, so a
kept answer is never the wrong version; `afoideli_frame_published` fires for a host's page cache. Nothing personal
enters the frame: the saved list's count is drawn in the browser.

### Budgets and tests

The `editorial` page type's budgets. The frame adds no query to a page that has its option autoloaded.

| Test | Holds |
| --- | --- |
| `tests/wp/playground.sh` | On WordPress with SQLite, the first SensiTerre import and a forced rebuild publish the collection and products in Greek and English (D-127). |
| `tests/wp/suites/frame.mjs` | The frame on a pack page, a WordPress page, a family's page and the home, in both languages: the v2 header, the menu's dialog (featured categories in order, every category reachable, the looks at their pages, the side links, no `#` route), the footer's showrooms from their records; the menu's data; a category added to the taxonomy appears after an import, under «More categories»; verify fails while the frame is out of date |
| `tests/content/frame-navigation.test.ts` | `navigation.json`'s `frame` and the rule that holds its ids |
| `tests/browser/finish.mjs` (by hand, on an imported site) | The layer: every photograph is laid after a scroll; a changed colour and a gallery leave no copy of the old picture; the opener's name stands once; the photograph tapped leads to the opener; under reduced motion and without script nothing waits |
| `tests/wp/suites/home.mjs` | The home in both languages (D-136): the slides of `home.worlds` in order, «Είδη Υγιεινής» first, one shown and the rest inert; the featured families and «More categories» reaching every category; no spaces and no «Τι κάνουμε»; the ribbon of every brand in the owner's order with its inert copy and pause; the counts; the showrooms in the footer only; the first slide's photograph fetched first in several widths and preloaded so; each head tag once; a changed order of slides and brands and a family without a picture show after an import |
| `tests/content/home-navigation.test.ts` | `navigation.json`'s `home`, its pictures under `public/` and its words in the messages |
| `tests/content/theme-pictures.test.ts` | The opener's widths and `assets/pictures.json` are what `scripts/theme-pictures.mjs` writes |

## The fourteen (D-223)

This holds over the rows above where they differ. The categories `frame.menu.groups` and `frame.menu.featured` name are printed in the
menu and as the home's cards whether they hold something in the language or not, at their own address; one that holds nothing says
«Κατόπιν ζήτησης» under its name. There is no «More categories» on the home while every category has a card; the menu's fold is left for a category
no part names. `frame.allSubs` names the categories whose sub-categories are all listed (wellness). A card without a picture is its name on
paper. Contact and the email name a category, and a use as «Wellness · Σάουνες», by the taxonomy's own words.

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- frame --decision=D-NNN --note="what changed"`. The data file keeps the history.
