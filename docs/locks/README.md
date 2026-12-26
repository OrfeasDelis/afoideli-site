# Locks

A lock holds the rules of one finished page family (D-017). The owner approves a family's page by merging its pull
request. Straight after, its lock turns that approval into rules for every collection that comes later, so that a
collection added in a year is collected, laid out and published as the pilot was. A lock changes only by the owner's
decision.

A page family is one family of `docs/page-workflow.md`: the tile collection page, the product sheet, a listing, the
frame. The frame is the header, the menu, the footer, the home and the contact page.

## The three parts

| Part | What it settles | What holds it |
| --- | --- | --- |
| 1. What to collect | Every fact, picture and document the page shows: where makers print it, what the collector writes, what the sidecar decides, what the page does when the source is silent | `fields` must exist in the record schema, `collect` in the collector's contracts |
| 2. How the page is laid out | One template for every page of the family: its sections, frames and grids, and what may differ between two pages | `layout.files` are pinned by SHA-256, and no template names a record |
| 3. How it is published and found | The road from a maker's documents to the live page, what a record holds before it is published, and what the page gives a search engine or an answer engine | `publish.requires` holds on every published record |

## The two files

| File | Holds | Written by |
| --- | --- | --- |
| `<family>.md` | The rules in words and tables, on the form `TEMPLATE.md` | The session, read and approved by the owner |
| `<family>.json` | The data the check reads ("The data file", below) | The session, except `pins` and `history`, which only `npm run locks:pin` writes |

`<family>` is the lock's id, a slug such as `tile-collection`. Any other file in this folder is not a lock.

## The life of a lock

1. **Draft.** In the family's own pull request. The session copies `TEMPLATE.md` to `<family>.md` and writes
   `<family>.json` with `"state": "draft"`, when it writes the specification (step 2 of `docs/page-workflow.md`). It
   lists the fields as it maps them (step 3) and the template's files as it writes them (step 5). A draft has
   version 0, no day, no decision, no pins and no history.
2. **Locked.** Straight after the family's merge, in a small pull request of its own (step 7). The session records
   the owner's approval of the family in `docs/DECISIONS.md`, as a dated entry with his words and the number of the
   pull request he merged, completes the document and runs:

   ```
   npm run locks:pin -- <family> --decision=D-NNN --note="first lock"
   npm run check
   ```

   `D-NNN` is that entry, not D-017: each lock names the approval it rests on. The owner reads the lock and merges
   it. Until then no other family is merged: `npm run check` allows one draft at a time.
3. **Changed.** Only by the owner's decision. The session records it in `docs/DECISIONS.md` as a dated entry with his
   words, changes the document and the files, and runs:

   ```
   npm run locks:pin -- <family> --decision=D-NNN --note="what changed"
   npm run check
   ```

   The version rises by one and the history gains an entry. A locked file that changed without this fails
   `npm run check`, and its message says what to do.

A family merged before it had a lock, such as the frame, is written and pinned in one pull request.

## Before adding a collection

Read the lock of every page that will show it: its collection page's family, the product sheet, the listings. The
lock's first part says what to collect, the third what the records must hold before they are published.

For each category, the locks of the pages that show its collections. A page with no lock yet is collected as
`scraping/README.md` says.

| Category | Locks to read |
| --- | --- |
| `tiles` | `tile-collection.md`, the collection's page (D-037); `product-sheet.md`, the page of each tile product (D-047), which says what to collect for a product by either road, decor rows or product pages; `tile-category.md`, the category's page and its looks' pages (D-099), which lists every tile collection; its products are found through it (D-211). It has no records of its own and requires no field (D-062): what it reads, and what a record needs for a good card and good filters there, is in its document. The other listings have no lock yet |
| `taps` | `tap-collection.md`, the collection's page (D-058), which also says what to collect for its products as the page shows them; `tap-category.md`, the category's page (D-068), which lists every tap collection and product. It has no records of its own and requires no field (D-062): what it reads is in its document. `tap-product.md`, the page of each tap product (D-090), whose first part holds the owner's finish collection rule: every finish configuration of every model, with the photograph of that exact fitting. The other listings have no lock yet |
| `sanitary` | `sanitary-collection.md`, the collection's page (D-109), whose first part holds the rules learned on Ceramica Cielo for every sanitary maker; `sanitary-category.md`, the category's page and its sub-categories' pages (D-102). It has no records of its own; what it reads, with the products' `kind`, `mounting` and `subs` (D-100), is in its document. `sanitary-product.md`, the product's page (D-111, locked on D-112): what to collect for a product, by part, and Afoi Deli's tracing for «Try finishes» |
| `furniture` | `furniture-category.md`, the category's page (D-213); what to collect is `docs/design/collect/furniture.md`. The collection's page is `tile-collection.md` (D-216), a product's `product-sheet.md` (D-215) |
| `natural-materials` | `tile-collection.md`, the collection's page (D-216); `catalogue-category.md`, the category's page; `product-sheet.md`, a product's page (D-215). What to collect: `docs/design/collect/natural-materials.md`, with the rule learned on Euval Matheria |
| `parquet` | `tile-collection.md`, the collection's page (D-216); `catalogue-category.md`, the category's page. What to collect: `docs/design/collect/parquet.md`. A parquet collection has no product records |
| `shading` | `tile-collection.md`, the collection's page (D-216); `catalogue-category.md`, the category's page; `product-sheet.md`, a product's page (D-215). What to collect: `docs/design/collect/shading.md` |
| `kitchens` | `kitchen-collection.md`, the collection's page (D-196, locked on D-205), whose first part holds the rule learned on Scavolini Poetica: a finish in the chart is a reference, only a composition's legend says which doors, worktop and carcass go together. The category's page is `catalogue-category.md` (D-216); the product page has no lock yet |
| `radiators` | `tile-collection.md`, the collection's page (D-216); `catalogue-category.md`, the category's page; `product-sheet.md`, a product's page (D-215). What to collect: `docs/design/collect/radiators.md`, with the rule learned on Tubes TERRE |
| `accessories`, `wall-panels`, `wellness` | `tile-collection.md`, the collection's page (D-216); `catalogue-category.md`, the category's page; `product-sheet.md`, a product's page (D-215). What to collect: `docs/design/collect/<category>.md` where it exists |
| `mirrors` | `tile-collection.md`, the collection's page (D-216; its printed codes, D-233); `catalogue-category.md`, the category's page (D-233); `product-sheet.md`, a mirror's page (D-215). What to collect: `docs/design/collect/mirrors.md` |
| Every other category of `content/taxonomy/categories.json` | None yet. Where a category's "what to collect" is written ahead of its lock, it is `docs/design/collect/<category>.md` (D-092): today `sanitary`, `furniture`, `wall-panels`. The order of the families is `docs/design/CATEGORIES_PLAN.md` |

## What the coverage report measures

A lock's `fields` are also what `npm run coverage` measures (D-091): for every record the lock draws, which of those
fields the record lacks, a field of a list counted item by item, and which paths of `publish.requires` it lacks, so
that it cannot be published. A category is measured from the day its lock is written, with no change to the command.
States (a boolean, an enum or a constant in the schema) and the record's notes, `unknown[]` and `flags[]`, are not
measured. The report is written to `docs/coverage/` by `npm run coverage -- --write`.

## What `npm run locks:check` checks

It reads every `docs/locks/*.json`, prints each problem with the file it concerns, and fails when there is any.
`npm run check` runs it.

1. **Shape.** The data file has the shape below and no other key; its id is its file's name; its document exists;
   its specification, when named, exists.
2. **Categories.** Each category exists in `content/taxonomy/categories.json`; no two locks of one record type share
   a category (`"all"` shares every one); a lock with no records reads no field and requires none.
3. **Fields exist.** Every path of `fields` and `publish.requires` is a field of `schema/<type>.schema.json`.
4. **Collect paths exist.** Every entry of `collect` is a field of the collector's contract it names.
5. **Layout files.** Each exists, lies in the theme or the plugin, outside the theme's `data/`, and belongs to one
   lock only. Each slot is the id of a collection or product record.
6. **Every file that prints records belongs to a lock.** A theme file that calls `afoideli_record()`,
   `afoideli_record_for_post()`, `afoideli_card()` or a reader of the listing tables (`afoideli_listing_list()`,
   `afoideli_listing_slice()`, `afoideli_listing_cards()`, `afoideli_listing_choices()`,
   `afoideli_listing_all_choices()`) is listed by some lock.
7. **A template names no record.** No layout file holds a brand, collection or product id in quotes, except the
   lock's slots. A difference between two pages comes from a field of the record, never from its name.
8. **A draft** has version 0, no day, no decision, no pins and no history.
9. **A locked lock** has a version, the day of its first pin, a decision that is an entry of `docs/DECISIONS.md`,
   one history entry for each version, and pins for exactly its document, its specification and its layout files,
   each matching the file as it stands.
10. **Published records hold the minimum.** Every published record the lock draws holds every path of
    `publish.requires`.
11. **One draft at a time.** A finished family is locked before the next one is merged.
12. **A page declares how it loads** (D-103). A draft, and a lock pinned on D-103 or later, has `page`; its type has a
    budget; each test it names exists; its document has its part 4. An older lock without `page` is not a problem: it
    is in `docs/rules/performance.md`, "Older pages to follow up".
13. **A listing's mapping is its lock's.** Every mapping of the plugin's `inc/listing/families/` is valid, is declared
    by one lock's `listing`, and is one of that lock's layout files; its page type and category are the lock's; the
    record paths it reads are exactly `listing.reads`, and each is a field of `schema/<type>.schema.json`. The check
    reads the mappings by running the plugin's `bin/listing-definitions.php`, so it needs PHP 8; where PHP is missing
    that is a problem, not a pass.
14. **The budgets file** has a whole-number version and whole numbers; an exception under `families` names its
    reason, its evidence and the owner's decision, an entry of `docs/DECISIONS.md`.

The pin refuses, and writes nothing, when the lock is missing, the decision is not an entry of `docs/DECISIONS.md`,
the note is missing, or the lock fails any of these checks but the three the pin settles: the draft's rules (8),
the pins (the comparison of 9) and one draft at a time (11).

## The data file

JSON with two-space indent and a final newline, keys in this order. An unknown key is refused.

| Key | Holds |
| --- | --- |
| `id` | The lock's slug, the file's name without `.json` |
| `title` | The family's name, such as "Tile collection page" |
| `state` | `"draft"` or `"locked"` |
| `version` | 0 while a draft; rises by one with every pin |
| `lockedOn` | The day of the first pin, `"YYYY-MM-DD"`, else null |
| `decision` | The entry of `docs/DECISIONS.md` behind the latest pin, `"D-NNN"`, else null |
| `specification` | The page specification in `docs/design/pages/`, as a path from the repository's root, or null |
| `records` | `{ "type": …, "categories": … }`, or null for a page that shows no record of its own (the frame, the home, the contact page). `type` is `brand`, `collection`, `product` or `showroom`. `categories` is a list of ids of `content/taxonomy/categories.json`, or `"all"`. A product without a category of its own takes its collection's |
| `layout.files` | The templates, styles and scripts that draw the family, as paths from the repository's root |
| `layout.slots` | The ids of the records allowed a declared exception, each named with its decision in the lock's document |
| `fields` | The record paths the page reads |
| `collect` | What a collector and the sidecar must supply, each `<contract>:<path>` |
| `publish.requires` | The record paths a record of this family must hold before it is published |
| `page` | Optional for a lock pinned before D-103, required of every draft and every later pin. `{ "type", "initial", "onDemand", "tests" }`: the page type (`category`, `brand`, `search`, `list`, `collection`, `product`, `editorial`), whose budget is its entry of the plugin's `config/budgets.json`; what the first HTML holds; what is fetched later; the test files that stand for the family. The rules are `docs/rules/performance.md` |
| `listing` | For a family that lists records through the shared listing system. `{ "family", "category", "reads" }`: its mapping's name in the plugin's `inc/listing/families/`, its category, and the record paths the mapping reads, by record type. `records` stays null: a listing has no records of its own. A collection page (`page.type` `collection`) has both: its records, and the listing of its products (D-109) |
| `pins` | `{ "<path>": "<SHA-256>" }`. Written only by `npm run locks:pin` |
| `history` | `[{ "version", "date", "decision", "note" }]`, one entry for each pin. Written only by `npm run locks:pin` |

**Paths.** Segments joined by dots. `name` is a key; `name[]` is every item of the list at `name`; `*` is every
value of a map. Examples that hold in `schema/collection.schema.json`: `colours[].swatch`, `formats.*[].codes.*`,
`media.card.alt.el`, `material.*.*.src`. A path the check cannot follow is a problem, never a pass.

**The contracts of `collect`.**

| Contract | Names a field of | Example |
| --- | --- | --- |
| `collected:` | What a collector writes in `data/collected.json` (`CollectedSchema`, `scripts/lib/digest/schemas.ts`) | `collected:collection.sizes[].codes.*` |
| `sidecar:` | The hand-written sidecar `data/site.json` (`SiteSidecarSchema`) | `sidecar:copy.summary.el` |
| `brand:` | A brand's `<BRAND>/brand.json` (`BrandSidecarSchema`) | `brand:summary` |
| `specs:` | A spec field of a category of `scraping/schemas/categories.json`, written `<category>.<key>` | `specs:tiles.slipResistance` |

**Filled.** A required path holds when it gives at least one value and every value is filled: not null or missing;
a string with a visible character that does not begin with `[PLACEHOLDER]`; a list with an item; an object with a
key; any number or boolean.

## What a lock cannot hold yet

- A family's head tags and structured data are built and checked with its template (D-024), so its lock marks them
  built or verified, as the tile collection's, the taps category's, the tile product sheet's and the tap collection's do. Sitemaps and `llms.txt` are the site's as a whole and come later
  (`docs/architecture.md`, "Not built yet"): the third part of a lock records what was decided for them and marks
  each line decided, built or verified.
- The picture store is not settled (`docs/STATE.md`, open questions). A lock says which pictures to collect and how
  they are framed; where their masters live it cannot say yet.
- The check cannot follow a path into a fixed pair of pictures such as `media.portraits`: a lock names it whole.
- A listing, a page that shows the records of a category without drawing their own pages, has no `records` of its
  own. From D-103 the check holds what it reads through `listing.reads` (check 13). A listing not yet moved to the
  shared listing system still writes the paths it reads in words (D-062, D-068).
