# Lock: Sanitary category page

This family draws the sanitary category and one page for each of its sub-categories, in Greek and in English: every
collection and every product whose category is `sanitary`, as cards with links to their own pages, under the photograph
of a room and one toolbar: the fixtures, the filters, the palette and two views (D-222). It was designed on all 4 sanitary collections and 51 products, with
Ceramica Cielo Itaca as the example collection. Since D-107 it reads the shared listing system (D-103, D-104): the
first HTML holds a batch of each list and plain links to the rest, and the server answers the filters.

| Item | Entry |
| --- | --- |
| Pages | `/categories/sanitary/` and `/en/categories/sanitary/`; `/categories/sanitary/<sub>/` and `/en/categories/sanitary/<sub>/` for every sub-category of `sanitary` in `content/taxonomy/categories.json`, whatever it holds: Toilets, Bidets, Washbasins and Bathtubs on 15 December 2026, Bathtubs empty |
| Records | None of its own (`records: null`, as the tiles and taps categories, D-062): it lists the collection records whose `category` is `sanitary` and their products, 4 and 51 on 15 December 2026 |
| Pilot | The category, with Ceramica Cielo Itaca as the example collection (`docs/design/proposals/sanitary-category/NOTES.md`) |
| Specification | `docs/design/pages/SANITARY_CATEGORY.md` |
| Approved | The design: GPT's proposal, pull request #40, merged by the owner on 15 December 2026 at 22:16 Athens time ("Sanitary ware is ready to be built", D-101). The build, with the products' kind, mountings and sub-categories: pull request #41, merged by him on 15 December 2026 at 22:49 Athens time, merge commit `426983c`; his word after it, "Merged" (D-102). The revision of the finish samples: GPT's proposal #51, merged by him on 16 December 2026 at 21:35 Athens time, built on D-108 |

**What rests on his merge, not on his words.** Pull request #41 left these points to him and said that each is built
as described until he says otherwise. He merged it without answering them, so his merge approved them as built. None
is decided in his words, and each stays his to change: by a new decision, then a new pin of this lock (open question
47).

- Which pieces each sub-category lists: WCs under Toilets, bidets under Bidets, washbasins and washbasins with a
  cabinet under Washbasins; seats, fittings, the urinal cover and the floor module in All only (D-100, point 5).
- The vocabularies of kind and mounting and their Greek, with Semi-recessed and Undercounter; no mounting for a piece
  with a cabinet (D-100).
- The makers' disagreements and how each was read (D-100, point 4).
- Bathtubs empty and never indexed (D-101); without a tab until it holds a product (D-222).
- The order (numbers by value) (D-101).
- The header menu, still «Λεκάνες – Μπιντέ» until the frame is exported again (D-101, point 8).

## Why the data file lists no fields

As for the tiles category (D-099): the cards are the records that the sanitary collection and product pages will
draw, and those pages have no lock yet. What this page reads is written below in words. `kind`, `mounting` and `subs`
(D-100) belong to the sanitary product's lock when it is written, which should carry the rows below into its
`fields` and `collect` so that the coverage report measures them.

## 1. What to collect

Nothing is collected for this page alone. A collector of a sanitary collection follows `docs/design/collect/sanitary.md`
until the sanitary collection and product pages have locks. This page reads:

| The page shows | Record field | Where makers print it | The collector writes / the sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- |
| The category, a sub-category, the trail | The terms of `content/taxonomy/categories.json` | – | – | The term in the language | The family does not answer; the pack's page stays |
| The opener's room | `media.hero`, `media.wide`, `media.gallery[]`: `src`, `width`, `height`, `alt`, `position`, `rights` | The series page | As the collection's own page. Collect one photograph of the range in a room, 2000 px wide where the maker has it, and a `position` that keeps the fixture in a low, wide frame | – | Under 1200 px, upright, uncleared or without words: not used; no room at all: no opener |
| A collection card | `media.card` (upright), `brand`, `name`, its products' `finishes[].swatch` | The series page | As the collection's own page | A name and a brand | The room in the card's frame, else the placeholder; no samples |
| A product card | `media.card`, `imageMode`, `name`, `type` | The product page and its sheet | `products[]` of `collected.json` | A name, a brand | Each part left out |
| The Finish filter and the samples of a chosen colour | `finishes[].name`, `.swatch`, `.group` | The product's finish chart; the sample is the maker's own picture of the finish, as its site shows it (D-108) | `products[].finishes[]`, `products.finishGroups` | – | The name without a sample; no colour |
| The search | `name`, `type`, key facts «Code», «Dimensions», `finishes[].note` | The product page | `products[]` | – | – |
| Type | `type[lang]` | The maker's menu or type line | `products[].type`, the sidecar's glossary | – | Left out of the filter |
| Kind | `kind` (D-100) | The product's name, menu or sheet | `products.items.*.classification.kind`, with a proof printed in `collected.json` | – | Left out; the product stays in All |
| Mounting | `mounting[]` (D-100) | The same | `products.items.*.classification.mounting` | – | Left out; a cabinet's installation is never the basin's |
| A sub-category's page | `subs[]`, else the collection's `sub` (D-100) | – (Afoi Deli's decision) | `products.items.*.classification.subs` | – | The product is in All only |

### Never collected

Prices, stock, delivery times, discounts and ratings; a maker's own filters; a kind or a mounting the maker does not
print, or one read from a photograph, a code or an address.

## 2. How the page is laid out

**Rooms first (D-222).** "Rooms first (D-222)" of `docs/design/pages/SANITARY_CATEGORY.md` holds the page: what each part shows, from which
field, its states and its addresses. It governs any differences below. What stays from before: one Type filter of general kinds and
colours by family (D-211); only product cards have «+» (D-125); the selection in a shared address (D-124); the number
of active filters, removable choices and the toolbar's return on an upward phone scroll (D-123); one request at a time, the focus on
the first new card (D-122).

One template draws every page of this family: the plugin's mapping `inc/listing/families/sanitary-category.php`
(which records are cards, what they hold, their sub-categories, their filters and their order, run at import), and the
theme's `inc/sanitary-category.php`, `views/sanitary-category.php`, `views/sanitary-category-card.php` (a collection's card, in
the first HTML and in every later answer), `assets/css/sanitary-category.css` and `assets/js/sanitary-category.js`, on
what the three sanitary pages share (`inc/sanitary-shared.php`, `views/sanitary-opener.php`, `views/sanitary-product-card.php`,
`sanitary.css`, `sanitary.js`) and the shared client `assets/js/catalogue-listing.js`. A new collection or sub-category never
brings a layout, a style or a script of its own.

### Sections

As the specification's "Rooms first". All opens on Collections, a sub-category on Products, and the two lists swap
their order in the HTML with it. A page that holds no product shows the empty state alone. Each list holds its first 24
cards and, under them, a plain link to its next page (part 4).

### Finish samples

Every sample is the maker's own picture of the finish (`swatch`), drawn whole in a circle: the 1:1 frame clipped at
half its width, the picture enlarged 1.05 times so that the white margin of the maker's file falls outside it, the file
unchanged (D-108). This holds for every maker: Ceramica Cielo's round samples are the reference, and a new maker's
files are measured before its collection is published (each is a disc reaching the edges of a square with white
corners, as Cielo's and Flaminia's are). A sample is never painted, never a room photograph, never another maker's.
Cards, product pictures and every other control keep their shapes.

### What may differ between two pages of the family

| Difference | Decided by | Values |
| --- | --- | --- |
| The opener | How many of the page's collections have a room | Up to four a visit; one, without arrows; none |
| The view it opens on | Whether the page is a sub-category's | Collections on All, Products on a sub-category |
| The filter groups offered | How many choices each holds on the page | A group with fewer than two is left out |
| The empty state | Whether the page holds a product | The lists, or the sentence and the link to All |

No template tests a record's id, its slug or its brand.

## 3. How it is published and found

The road is every family's (`docs/runbook.md`, "Changing the catalogue"). A sanitary product's `classification` is
written in its collection's sidecar, with the maker's printed words as proof, and digested; Itaca's in its records by
hand. What the page gives a search engine is in the specification's "Search and publication": its own title,
description, canonical address and languages, a `CollectionPage` with the list of its collections and the trail,
nothing sold, and no indexing of a page that holds nothing.

## 4. What loads when, and its budgets

The family's declaration under `docs/rules/performance.md` (D-103, D-107). Page type: `category`. Its data file's
`page` and `listing` hold what the check reads.

### The data it reads

Only the listing tables, through `afoideli_listing_list()`, `afoideli_listing_slice()`,
`afoideli_listing_subs()`, `afoideli_listing_all_choices()` and `afoideli_listing_choices()`, and the terms of the category and its sub-categories. No request reads a record.
The record fields the mapping reads at import are the data file's `listing.reads`; the check holds them against the
mapping and the record schemas.

How the mapping keeps the approved filter rule. Every group is card-wide, as the approved script compared them: a
product has one row for each family of colour of its finishes (D-211), and every row holds its maker, collection and types. A product with no
finish has one row. A collection has no row of its own: it is matched through its products (`through`), shows while one
of them matches and counts them. The counts next to choices are products. Itaca's finish headings stay in `group`
(D-100); no record is changed.

### The first HTML, and what comes later

| In the first HTML | Fetched when asked |
| --- | --- |
| The page's head tags and structured data | |
| Up to 12 rooms, one of them asked for by the browser at once | Another room, when an arrow asks for it |
| The tabs, the per-list totals in the markup, the groups the page offers, with no choice; three samples beside «Παλέτα» | A panel's choices when it is opened, 200 at a time; the number a draft would show |
| The first 24 collections and the first 24 products | The next 24 of a list |
| A plain link to the next page of each list | |
| | The cards, counts and remaining choices of a selection, with the samples of the chosen colour on each card |

### When data is missing

| Missing | The page |
| --- | --- |
| A record's card picture | The dot-grid frame with «Εικόνα σε αναμονή» |
| A room that may be shown large | The collection is not in the opener; with none, the page has no opener and the paper header |
| A type | The line is left out; nothing is written in its place |
| A kind, a mounting | Left out of that group; the product shows until a kind or a mounting is chosen |
| `subs` | The collection's `sub`; with neither, All only |
| A finish's swatch | The name without a sample |
| A group with fewer than two values on a page | The group is not offered |
| A sub-category with no product | Its page, its sentence and its link to All, never indexed; no later page (D-101) |
| The listing tables (never built, or built by another version of the mapping) | The family does not answer: the pack's page or Not found. `wp afd verify` fails |
| A request that fails | «Η φόρτωση δεν ολοκληρώθηκε. Δοκιμάστε ξανά.», and the cards stay |

### Caches

A page and an answer of the route are the same for every visitor. They are stale when a build of the family is
published: after an import or a retirement that changed a sanitary record, a brand, a page's publication, or the
mapping. The import then empties the caches (`docs/runbook.md`, "The listing tables"). The saved list never reaches the
server.

### Pictures (D-121)

Every picture of the store is printed with `srcset` (its widths of `inc/pictures.json` and itself) and the `sizes` of
its slot, by the base's `afoideli_family_srcset_attrs()`. The room drawn for the visit is asked for at high priority by
the script beside it (`sizes="100vw"`) and no other is; none is preloaded. Every card's picture is lazy, its `sizes` led by `auto`.
The widths drawn were measured in Chrome on 24 December 2026.

| Slot | Drawn at 390 / 768 / 1440 px | `sizes` |
| --- | --- | --- |
| A collection's card | 170 / 345 / 314 | `(max-width: 1160px) 47vw, 23vw` |
| A product's card | 170 / 345 / 314 | `afoideli_sanware_card_sizes()` |
| A sample | 15 to 26 | the printed size in px |

The palette's samples, drawn by the script from the route's choices, ask for the store's 320 px width, and for the file itself
where that is missing.

### Budgets and tests

The `category` budgets of `config/budgets.json`, with no exception. Measured on 24 December 2026 by the family's
WordPress suite: `/categories/sanitary/` 100,336 bytes (14,769 gzip), 27 queries, none reading a record (D-222).

| Test | Holds |
| --- | --- |
| `tests/php/sanitary-category.test.php` | The mapping on small records: kind and mounting on every row, a product-specific finish with its sample, toilets, bidets and baths by their `subs`, a collection's `sub`, a heading in `group`, a record that documents little, the order |
| `tests/wp/suites/sanitary-category.mjs` | On a WordPress: a new maker, collection and product; kind × mounting; a changed finish and photograph; a move between sub-categories; a bath; a retirement; the empty Bathtubs page; every list crawled by its plain links; the head tags of a later page; the budgets that need no browser |
| `tests/browser/sanitary-category.mjs` | In a browser, both languages, 390 and 1440 px: the opener's draw and Back, the views, 24 at a time, the filters' draft with the keyboard, the palette, a shared address and its translation, a code, the plus, the page without script |
