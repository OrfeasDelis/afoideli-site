# Lock: Tiles category page

**Draft** (step 2 of `docs/page-workflow.md`), started with the build on 15 December 2026. It is completed on the form
`docs/locks/TEMPLATE.md` and pinned in step 7, after the owner merges the build. Until then it records what the build
reads and which files draw the page.

This family draws the tiles category and one page for each of its looks that holds a collection, in Greek and in
English: every collection and every product whose category is `tiles`, as cards with links to their own pages, with
filters by maker, colour, surface and size. It was designed on all 148 tile collections and 551 tile products in the
repository, with Florim SensiTerre as the example collection.

| Item | Entry |
| --- | --- |
| Pages | `/categories/tiles/` and `/en/categories/tiles/`; `/categories/tiles/<look>/` and `/en/categories/tiles/<look>/` for each look of `content/taxonomy/categories.json` that holds a published collection in the language (11 of 12 today) |
| Records | None of its own (`records: null` in the data file): a category and its looks are entries of `content/taxonomy/categories.json`, not records. The page lists the collection and product records of the category `tiles` (below) |
| Pilot | The category, with Florim SensiTerre as the example collection (`docs/design/proposals/tile-category/NOTES.md`) |
| Specification | `docs/design/pages/TILE_CATEGORY.md` |
| Approved | Design: GPT's proposal, pull request #37, merged by the owner on 15 December 2026. Build: not yet merged |

## Why the data file lists no fields

As for the taps category (D-062): the lock check reads a lock's `records` as the records whose own page this family
draws. The tiles category's cards are the records that the tile collection's lock and the product sheet's lock already
claim (`collection` and `product` of `tiles`), so this lock claims none: `records: null`, and `fields`, `collect` and
`publish.requires` are empty. The paths the page reads are listed below in words, and in the specification's field
map. Whether the lock check should learn a listing's kind of lock is the question already asked for the taps category
(`docs/STATE.md`, open questions).

## The record paths the page reads

| Record | Paths |
| --- | --- |
| Collection | `id`, `slug`, `name`, `brand`, `category`, `sub`, `order`, `summary.el`, `summary.en`, `colours[].id`, `.name`, `.base`, `.swatch`, `.status`, `surfaces[].id`, `.name`, `formats.<surface>[].format`, `.codes`, `keyFacts[].label.en`, `keyFacts[].value`, `media.card.src`, `.width`, `.height`, `.alt.el`, `.alt.en`, `.position` |
| Product | `id`, `slug`, `name`, `brand`, `collection`, `category`, `order`, `type.el`, `type.en`, `imageMode`, `finishes[].id`, `.name`, `.group`, `.image`, `.separate`, `formats[].format`, `.thickness`, `.codes`, `gallery[]`, `keyFacts[].label.en`, `keyFacts[].value`, `media.card.src`, `.width`, `.height`, `.alt.el`, `.alt.en`, `.position` |
| Brand | `name`, `slug` |
| Category | The terms the importer writes for `tiles` and each `tiles/<look>` in each language: the name (`label`), the short name (`short`, term meta `_afd_short`, D-095) and the order (`_afd_order`) |

Key facts are read by their English label: `Surface` and `Finish` (a product's surface where its finish has no
`group`), `Nominal size`, `Size`, `Sizes`, `Dimensions`, `Real size` (a size where there is no format table; a
collection's label holding "size" or "sizes"), and `Thickness`. A surface longer than 40 characters is not taken as a
choice, nor, on a product card's line, a key-fact size or thickness.

## The files that draw the page

`inc/tile-category.php`, `views/tile-category.php`, `assets/css/tile-category.css`, `assets/js/tile-category.js`, in the
theme. They call the tile collection's small readers (`afoideli_tc_text()`, `afoideli_tc_media()`,
`afoideli_tc_nbsp()`, `afoideli_tc_mm()`) and do not copy them; a change to those in the tile collection's lock reaches
this page too. The importer's `_afd_short` (`web/wp-content/plugins/afoideli-core/inc/importer.php`) is the plugin's,
not this family's file.

## To complete at step 7

The three parts of the form: what a collector of a new tile collection or product must supply for this page (a card
picture, `sub` for a look, `colours[].base` and `swatch`, `surfaces[]` and `formats[]` with `codes`, a finish's `group`
and `image`, `type`), how the page is laid out, and what it gives a search engine, with the states the build verified
(the specification's "Search and publication").
