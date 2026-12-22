# Lock: Sanitary category page

This family draws the sanitary category and one page for each of its sub-categories, in Greek and in English: every
collection and every product whose category is `sanitary`, as cards with links to their own pages, with a line of
sub-categories, a card size, two views, the filters Type, Finish, Kind and Mounting above the cards, and maker,
collection and a search under More filters. It was designed on all 4 sanitary collections and 51 products, with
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
- Every sub-category shown, Bathtubs empty and never indexed; no sample marks; no line under Washbasins (D-101).
- The order (numbers by value), the search example, no review dialog for a card, a finish named by its first product
  (D-101).
- The help band: the site settings `assist.title` and `.body`, «[PLACEHOLDER] …» today; the design's two sentences are
  its suggestion for them.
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
| A collection card | `media.card`, `brand`, `name`, key fact «Designer», `summary`, `colours[].swatch` | The series page | As the collection's own page | A name and a brand | Each part left out; the picture's placeholder |
| A product card | `media.card`, `imageMode`, `name`, `type`, key facts «Code» or «Article codes», «Dimensions» | The product page and its sheet | `products[]` of `collected.json` | A name, a brand | Each part left out; never a part's measure |
| The finish list and the Finish filter | `finishes[].name`, `.swatch`, `.group`, `.note` | The product's finish chart; the sample is the maker's own picture of the finish, as its site shows it (D-108) | `products[].finishes[]`, `products.finishGroups` | – | The name without a sample; no list |
| Type | `type[lang]` | The maker's menu or type line | `products[].type`, the sidecar's glossary | – | Left out of the filter |
| Kind | `kind` (D-100) | The product's name, menu or sheet | `products.items.*.classification.kind`, with a proof printed in `collected.json` | – | Left out; the product stays in All |
| Mounting | `mounting[]` (D-100) | The same | `products.items.*.classification.mounting` | – | Left out; a cabinet's installation is never the basin's |
| A sub-category's page | `subs[]`, else the collection's `sub` (D-100) | – (Afoi Deli's decision) | `products.items.*.classification.subs` | – | The product is in All only |

### Never collected

Prices, stock, delivery times, discounts and ratings; a maker's own filters; a kind or a mounting the maker does not
print, or one read from a photograph, a code or an address.

## 2. How the page is laid out

**Compacting (D-211).** One Type filter of general kinds in place of Type, Kind and Mounting; Finish by colour family; no code, summary or
designer on a card. The template also draws the bathroom furniture category. "Compacting (D-211)" of `docs/design/pages/SANITARY_CATEGORY.md` holds the
rules, and governs any differences below.

**Product choices (D-125).** Use plain «Συλλογές» / “Collections” and «Προϊόντα» / “Products” tabs without totals. Retain the counts
needed for filters and paging. The whole collection card opens the range. Only product cards have «+».

**Catalogue update (D-124).** Use room photography for collections where permitted and individual product images
for model selection. Restore the view and useful filters from a shared address and preserve the session view on
return. Carry the selected compatible finish into the product when identifiable. The shared rules in
`docs/design/pages/FRAME.md` and this update govern any differences below.

**Visibility update (D-123).** Keep type, finish and mounting directly accessible. Show the active filter count
and removable chips and return the toolbar on upward phone scroll. Show the product type in the visitor’s
language and retain distinct references and dimensions. The shared rules in `docs/design/pages/FRAME.md` and
this update govern any differences below.

**Interaction update (D-122).** Keep the visitor's place and focus in a long group of finishes or types. Only the current selection may
replace the results. Fetch a pending batch once, let the visitor retry on failure and focus the first new card
after success.

One template draws every page of this family: the plugin's mapping `inc/listing/families/sanitary-category.php`
(which records are cards, what they hold, their sub-categories, their filters and their order, run at import), and the
theme's `inc/sanitary-category.php`, `views/sanitary-category.php`, `views/sanitary-category-card.php` (one card, in
the first HTML and in every later answer), `assets/css/sanitary-category.css` and `assets/js/sanitary-category.js`,
with the tiles category's sheet before its own and the shared client `assets/js/catalogue-listing.js` before its
script. A new collection or sub-category never brings a layout, a style or a script of its own.

### Sections

As the specification's "Sections, in reading order". All opens on Collections, a sub-category on Products, and the
two sections swap their order in the HTML with it. A page that holds no product shows the empty state alone. Each list
holds its first 24 cards and, under them, a plain link to its next page (part 4); a product's finishes are a
disclosure whose chart is asked when it is opened.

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
`afoideli_listing_all_choices()`, `afoideli_listing_spread()`, `afoideli_listing_card_rows()` and
`afoideli_listing_through_rows()`, and the terms of the category and its sub-categories. No request reads a record.
The record fields the mapping reads at import are the data file's `listing.reads`; the check holds them against the
mapping and the record schemas.

How the mapping keeps the approved filter rule. Every group is card-wide, as the approved script compared them: a
product has one row for each of its finishes (each name once within its maker, in the record's order, with the first
swatch the record gives it), and every row holds its maker, collection, type, kind and mountings. A product with no
finish has one row. A collection has no row of its own: it is matched through its products (`through`), shows while one
of them matches and counts them. The counts next to choices are products. Itaca's finish headings stay in `group`
(D-100) and are printed as the chart's headings; no record is changed.

### The first HTML, and what comes later

| In the first HTML | Fetched when asked |
| --- | --- |
| The page's head tags and structured data | |
| The sub-categories, the tabs and per-list totals in the markup, the groups the page offers, with no choice | A group's choices with their counts, 200 at a time, when it is opened or searched (Maker when More filters opens) |
| The Finish heading's four samples | Its samples for a selection |
| The first 24 collections and the first 24 products, each with its picture, words, link, finish count and strip | The next 24 of a list, when «Περισσότερα» needs them |
| A plain link to the next page of each list | |
| A product's finish disclosure, linking its product's page | Its finish chart, when it is opened: headings, samples, names, notes |
| | The cards, counts and remaining choices of a selection, with the swatches of the chosen finishes on each card |

### When data is missing

| Missing | The page |
| --- | --- |
| A record's card picture | The dot-grid frame with «Εικόνα σε αναμονή» |
| A type, a code, dimensions, a designer, a summary | The line is left out; nothing is written in its place |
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
its slot, by the base's `afoideli_family_srcset_attrs()`; `src`, `width`, `height`, `alt`, the frames and the crops are
as before. The first picture loads at once (`fetchpriority="high"`, its `sizes` without `auto`); every other is lazy,
its `sizes` led by `auto`. A swatch named by its path alone, whose width the record does not give, asks for the widths
every picture has (320 and 640) and the picture itself. The `sizes` below are written in `afoideli_sanitary_sizes()` and `afoideli_sanitary_tone()` (`inc/sanitary-category.php`); the widths drawn were
measured in Chrome at 390, 768 and 1440 px on `/categories/sanitary/` on 18 December 2026 (a sweep from 320 to 1920 px holds every
`sizes` within 2% under and 2% over what is drawn, but a fixed small size, which is a ceiling).

| Slot | Drawn at 390 / 768 / 1440 px | `sizes` |
| --- | --- | --- |
| A collection's or a product's card; the head's preload | 171 / 233 / 323 | `(max-width: 599px) calc(50vw - 23px), (max-width: 1050px) calc(30.9vw - 5px), (max-width: 1560px) calc(22.4vw + 1px), 350px` |
| A sample (`.tone`), a swatch: the size it is printed at | 17 / 17 / 21 | the printed size in px (`21px`, `24px`, `32px`, `44px`) |

The cards the listing route sends later are printed by the same card view. The samples the script draws from the route's choices (the finish filter's and the Finish heading's after a selection) show the sample itself, as before (not covered: the route's choices carry no widths).

### Budgets and tests

The `category` budgets of `config/budgets.json`, with no exception. Measured on 16 December 2026 on a local WordPress
with no page cache: `/categories/sanitary/` 95,564 bytes (11,984 gzip), 26 queries, none reading a record (D-107).

| Test | Holds |
| --- | --- |
| `tests/php/sanitary-category.test.php` | The mapping on small records: kind and mounting on every row, a product-specific finish with its sample, toilets, bidets and baths by their `subs`, a collection's `sub`, a heading in `group`, a record that documents little, the order |
| `tests/wp/suites/sanitary-category.mjs` | On a WordPress: a new maker, collection and product; kind × mounting; a changed finish and photograph; a move between sub-categories; a bath; a retirement; the empty Bathtubs page; every list crawled by its plain links; the head tags of a later page; the budgets that need no browser |

## The interface rules (D-218, 23 December 2026)

The owner's interface rules (`docs/rules/design.md`) hold on this family. Where a line above says otherwise about words,
labels, counts or lines, this part wins.

One row of filters (type, colour, brand, a search field) that applies at once and stands in the address. A card holds the name, the brand and the finishes. Removed: the «Φίλτρα» fold, the collection picker, the finish-chart dialog, counts, «Εικόνα σε αναμονή» on cards.
