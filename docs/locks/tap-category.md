# Lock: Taps category page

**Draft** (step 2 of `docs/page-workflow.md`), started with the build on 14 December 2026. It is completed on the form
`docs/locks/TEMPLATE.md` and pinned in step 7, after the owner merges the build. Until then it records what the build
reads and which files draw the page.

This family draws one page, the taps category, in Greek and in English: every collection and every product whose
category is `taps`, as cards with links to their own pages. It was designed on all six tap collections and the 31 tap
products of no collection in the repository, with Fantini Nostromo as the pilot.

| Item | Entry |
| --- | --- |
| Pages | `/categories/taps/` and `/en/categories/taps/` |
| Records | None of its own (`records: null` in the data file): a category is an entry of `content/taxonomy/categories.json`, not a record. The page lists the collection and product records of the category `taps` (below) |
| Pilot | Fantini Nostromo, among the six tap collections (`docs/design/proposals/tap-category/NOTES.md`) |
| Specification | `docs/design/pages/TAP_CATEGORY.md` |
| Approved | Design: GPT's proposal, pull request #20, merged by the owner on 14 December 2026 (D-040). Build: not yet merged |

## Why the data file lists no fields

The lock check reads a lock's `records` as the records whose own page this family draws: a record type and its
categories, one layout for each pair (`docs/locks/README.md`, check 2). The taps category is not such a page. Its
collection cards and product cards are the same records that the tap collection page and a tap product sheet draw, so
a lock of this family that claimed `collection` and `taps` would stand against the tap collection's lock, which is
being built at the same time. So the data file has `records: null`, and the check then requires `fields`,
`publish.requires` (and, here, `collect`) to be empty. The paths the page reads are listed below in words, and in the
specification's field map (D-062). Whether the lock check should learn a listing's kind of lock is a question for the
owner at step 7.

## The record paths the page reads

| Record | Paths |
| --- | --- |
| Collection | `id`, `slug`, `name`, `brand`, `category`, `order`, `summary.el`, `summary.en`, `keyFacts[].label.en`, `keyFacts[].value`, `media.card.src`, `.width`, `.height`, `.alt.el`, `.alt.en`, `.position` |
| Product | `id`, `slug`, `name`, `brand`, `collection`, `category`, `order`, `type.el`, `type.en`, `use[]`, `keyFacts[].label.en`, `keyFacts[].value`, `finishes[].name`, `finishes[].note`, `imageMode`, `media.card.src`, `.width`, `.height`, `.alt.el`, `.alt.en`, `.position` |
| Brand | `name`, `slug` |
| Category | The term the importer writes for `taps` in each language (its name), from `content/taxonomy/categories.json` |

Key facts are read by their English label: `Code` (a product's reference), `Spout projection` (a product's
projection), `Finishes` and `Designer` (a collection's second fact).

## The files that draw the page

`inc/tap-category.php`, `views/tap-category.php`, `assets/css/tap-category.css`, `assets/js/tap-category.js`, in the
theme. They call the tile collection's small readers (`afoideli_tc_text()`, `afoideli_tc_media()`,
`afoideli_tc_nbsp()`, `afoideli_tc_posts()`) and do not copy them; a change to those in the tile collection's lock
reaches this page too.

## To complete at step 7

The three parts of the form: what a collector of a new tap collection or product must supply for this page (a card
picture, `use`, `type`, the `Code` key fact where the maker prints one), how the page is laid out, and what it gives a
search engine, with the states the build verified (the specification's "Search and publication").
