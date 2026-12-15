# Lock: Sanitary category page

**Draft.** Written with the build, pull request on `sanitary-category-build` (D-100, D-101). It is completed and
pinned after the owner merges the build (step 7 of `docs/page-workflow.md`).

This family draws the sanitary category and one page for each of its sub-categories, in Greek and in English: every
collection and every product whose category is `sanitary`, as cards with links to their own pages, with a line of
sub-categories, a card size, two views, the filters Type, Finish, Kind and Mounting above the cards, and maker,
collection and a search under More filters. It was designed on all 4 sanitary collections and 51 products, with
Ceramica Cielo Itaca as the example collection.

| Item | Entry |
| --- | --- |
| Pages | `/categories/sanitary/` and `/en/categories/sanitary/`; `/categories/sanitary/<sub>/` and `/en/categories/sanitary/<sub>/` for every sub-category of `sanitary` in `content/taxonomy/categories.json`, whatever it holds: Toilets, Bidets, Washbasins and Bathtubs on 15 December 2026, Bathtubs empty |
| Records | None of its own (`records: null`, as the tiles and taps categories, D-062): it lists the collection records whose `category` is `sanitary` and their products, 4 and 51 on 15 December 2026 |
| Pilot | The category, with Ceramica Cielo Itaca as the example collection (`docs/design/proposals/sanitary-category/NOTES.md`) |
| Specification | `docs/design/pages/SANITARY_CATEGORY.md` |
| Approved | The design: GPT's proposal, pull request #40, merged by the owner on 15 December 2026 at 22:16 Athens time ("Sanitary ware is ready to be built", D-101). The build: to be filled at the lock |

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
| The finish list and the Finish filter | `finishes[].name`, `.swatch`, `.group`, `.note` | The product's finish chart | `products[].finishes[]`, `products.finishGroups` | – | The name without a sample; no list |
| Type | `type[lang]` | The maker's menu or type line | `products[].type`, the sidecar's glossary | – | Left out of the filter |
| Kind | `kind` (D-100) | The product's name, menu or sheet | `products.items.*.classification.kind`, with a proof printed in `collected.json` | – | Left out; the product stays in All |
| Mounting | `mounting[]` (D-100) | The same | `products.items.*.classification.mounting` | – | Left out; a cabinet's installation is never the basin's |
| A sub-category's page | `subs[]`, else the collection's `sub` (D-100) | – (Afoi Deli's decision) | `products.items.*.classification.subs` | – | The product is in All only |

### Never collected

Prices, stock, delivery times, discounts and ratings; a maker's own filters; a kind or a mounting the maker does not
print, or one read from a photograph, a code or an address.

## 2. How the page is laid out

One template draws every page of this family: `inc/sanitary-category.php`, `views/sanitary-category.php`,
`assets/css/sanitary-category.css` and `assets/js/sanitary-category.js`, with the tiles category's sheet before its
own. A new collection or sub-category never brings a layout, a style or a script of its own.

### Sections

As the specification's "Sections, in reading order". All opens on Collections, a sub-category on Products, and the
two sections swap their order in the HTML with it. A page that holds no product shows the empty state alone.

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
