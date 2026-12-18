# Performance and loading rules

The owner's rules of 15 December 2026 for how every page loads, is built, is collected for and is checked (D-103).
This file is the one place they are written. `CLAUDE.md`, `docs/page-workflow.md`, the two templates, `docs/locks/README.md`,
`scraping/README.md` and `docs/runbook.md` link here and do not repeat them.

They apply to every family built from D-103 on and to every substantial revision of an older one. The families that
predate them are listed in "Older pages to follow up" and are not rewritten silently.

## The one rule

**No page reads, sends or holds more than it shows.** What a page needs is prepared when the catalogue is imported;
a request reads a bounded slice of it; the first HTML holds what the first screen needs and plain links to the rest;
anything more is fetched when the visitor asks for it. Nothing a page reads may grow with the catalogue, except the
tables the import prepares.

## What every family declares

A family's specification (`docs/design/PAGE_SPEC_TEMPLATE.md`, "Data, loading and budgets") and its lock
(`docs/locks/TEMPLATE.md`, part 4, and the data file's `page`) say, before its template is written:

| Declared | Where the check reads it |
| --- | --- |
| Its page type: `category`, `brand`, `search`, `list`, `collection`, `product` or `editorial` | `page.type` of the lock's data file |
| The data it reads, field by field. For a listing: `listing.reads`, held against its mapping and the record schemas | `listing` of the data file |
| What the first HTML holds, and what is fetched on demand | `page.initial`, `page.onDemand` |
| How it behaves when data is missing: per field, the specification's "when the source is silent" | The lock's document, part 4 |
| What makes its caches stale | The lock's document, part 4 |
| Its SEO and accessibility behaviour | The lock's document, part 3 and part 4 |
| Its budgets: its page type's, or a reviewed exception | `config/budgets.json` |
| Its representative tests | `page.tests` |

`npm run locks:check` fails a draft, or a lock pinned on D-103 or later, that declares no `page`; a `page.type` with no
budget; a test file that does not exist; a lock document without its part 4; a listing mapping with no lock; a mapping
that reads a field its lock does not list or the record schema does not have; a mapping that is not valid.

## Page types

### Categories, sub-categories, brands, search, any list that grows

- **They use the shared listing system** (`docs/architecture.md`, "The listing tables"): the plugin's
  `inc/listing.php`, one mapping per family in `inc/listing/families/<family>.php`, the theme's
  `assets/js/catalogue-listing.js`. A new listing does not query posts for its cards and does not call
  `afoideli_record()` for a card.
- **Bounded queries.** The ids of a page of results are chosen first, by an index; then only those cards are read, in
  one query. Never fetch everything and slice it, in PHP or in the browser. The first HTML holds one `batch` of each
  list (the budgets file; 24 today).
- **Stable order.** A list's order is worked out at import and stored. Two requests for the same page give the same
  cards; a card is never on two pages of a sequence and never missing from all of them.
- **Every card is reachable without script.** The first batch is in the HTML; under each list is a plain link to the
  next page of that list, `<page>/page/2/` and on for the first list, `<page>/<list>/page/2/` for another. The script
  turns that link into the design's «Περισσότερα». Each page of a sequence has its own canonical address, its own
  title and, where the other language's sequence is as long, its other language. A page past the end is Not found.
- **Filters and search run on the server, over every record**, loaded or not. Within a group any chosen value will
  do; across groups the values must belong to one documented combination of the record (one "row" of its mapping).
  Counts are distinct cards. A group's choices are what the other groups leave possible, with the chosen ones kept.
  Arbitrary filter combinations have no address: they are never links, never in a sitemap, never canonical.
- **Choices are fetched when a group is opened**, a bounded page at a time. No checkbox of a growing list is in the
  first HTML.
- **A category defines its fields, relationships, filter rules and labels once**, in its mapping, in Greek and in
  English. The starter is `inc/listing/starter-family.php.example`; its test is `tests/wp/`.
- **A category with no mapping or no template is not in production.** `npm run coverage` lists it under "Categories
  with no listing yet"; its address answers as before the family existed (the pack's page, or Not found).

### Collections and products

- The first HTML holds the essential facts, the selected variant, the primary picture, the links and the head tags.
- Galleries, variant data and related lists are bounded: state the bound in the lock. More pictures, large sets of
  options and drawings are fetched on demand.
- A variant's own address (`?cod=`), an enquiry's selection and a saved item always name the same article.

### Home, editorial, showroom, contact and the rest

- A page loads only the styles, scripts and data its sections use.
- The header, the menu, the footer and the search never load the catalogue. What they need of it (a count, a list of
  categories) is prepared at import.
- The same accessibility, bilingual SEO, picture and script checks apply to shared parts as to a family.

## Pictures

- Crops, sharpness and proportions are the approved design's. A picture keeps its `width`, `height` and position.
- The first visible picture is loaded at once (`fetchpriority="high"`); every other is `loading="lazy"`.
- A card, a swatch, a gallery and a detail view each ask for a size that suits them where the picture store offers
  one; a thumbnail never downloads an original. The store offers each picture in the widths of
  `web/wp-content/themes/afoideli/inc/pictures.json` (D-121): a view prints a picture with
  `afoideli_family_srcset_attrs()` and the `sizes` of its slot, measured on the page from 320 to 1920 px and written in
  the family's lock (part 4); a script that shows another picture in a slot takes its candidates from the data
  attribute the server printed (`afoideli_family_srcset_data()`), never by a rule of its own; an enlarged view shows
  the picture itself. Until the picture store is settled (`docs/STATE.md`), a family records
  the transferred bytes it measured and what size it would ask for.

## Caches

- A public, unfiltered page is the same for every visitor and may be kept by the host's page cache. So may an answer
  of the listing route: it carries `Cache-Control: public`.
- Every key holds the language, the family, the sub-category, the view, the page, the filters and the catalogue's
  version (the build number of the listing tables).
- Saved items and anything else personal stay in the browser and never enter a cached answer.
- `wp afd import` publishes a new build and then empties the caches it knows (`afoideli_listing_purge()`); a host's
  own cache joins through the action `afoideli_listing_published`. Nobody purges by hand.
- Every family is correct with caching off: `define( 'AFD_LISTING_NO_CACHE', true )` and no page cache. The budgets
  are measured that way.

## Budgets

One versioned file, `web/wp-content/plugins/afoideli-core/config/budgets.json`: a default for each page type and, under
`families`, any reviewed exception. The plugin reads the page size from it; the checks compare measurements with it.

| Budget | Category pages |
| --- | --- |
| First HTML | at most 300 KB decoded and 75 KB gzip, and nearly the same at 5,000 and at 20,000 products |
| Queries that read a whole record for a card | none |
| Queries | bounded, and the same number as the catalogue grows |
| Choices in the first HTML | none |
| Warm time to first byte, anonymous, p75 | at most 800 ms |
| Warm filter answer, p95 | at most 300 ms |
| Typing to the right results, p75, on the agreed phone profile | at most 500 ms |
| Largest picture painted (lab) | within 2.5 s |
| Layout shift (lab) | at most 0.1 |
| Feedback after an action | within 200 ms |

The budgets of the other page types marked `"measured": false` in the file are placeholders: they are measured on
representative pages when the first family of that type is built or revised under these rules, and set then.

**Changing a budget or a page size.** Edit the file and raise its `version`. Then run `npm run check`,
`npm run test:wp` and `node scripts/perf/measure.mjs` on the families of that page type, and put the numbers in the
pull request. A stricter default needs no more. A looser one, or a family's exception, needs its `reason`, its
`evidence` (the measurement) and the owner's decision in `docs/DECISIONS.md`, named in the entry's `decision`: the
check fails an exception without them. **No check raises a limit to make itself pass.**

**Changing a mapping.** Edit `inc/listing/families/<family>.php`, raise its `version` (the next import then builds its
tables again), update the lock's `listing.reads` when the fields change, and, for a locked family, record the owner's
decision and pin. Run `npm run check` and `npm run test:wp`.

## What is measured, and how it is reported

Measurements, synthetic results, estimates and what was not tested are reported apart. A lab number is not a
real-user number: INP in the field is not measured until the site is live. A measurement that could not be made is
written as not made. A skipped test is never reported as passed. No timing is invented.

| Tool | Measures |
| --- | --- |
| `npm run check` | Records, locks, mappings against schemas, the pipeline's tests and the PHP tests of the mappings: fast, no WordPress |
| `npm run test:wp` | A local WordPress: import twice, verify, the workflow of a new maker, collection and product, a change, a move, a retirement, a failed build; every sequence crawled without script; the budgets that need no browser |
| `node scripts/perf/measure.mjs` | Bytes, gzip, DOM size, queries, record queries, peak memory, time to first byte, on any site |
| `node scripts/perf/scale.mjs` | The same on isolated fixtures of 5,000 and 20,000 products, never in the real catalogue |

## Older pages to follow up

Built before these rules and not revised under them. Each is a family to bring under the rules when it is next
revised, by the owner's decision, in its own pull request.

| Family | What it does today | To follow up |
| --- | --- | --- |
| `tile-collection` | Reads the collection's record and every product's record of the collection | Bound the products list and the gallery. Its `page` was declared as built and measured on D-115 (its lock, part 4) |
| `product-sheet` | Reads the product's record, its collection's and the related records | Bound related lists. Its `page` was declared as built and measured on D-115 (its lock, part 4) |
| `tap-collection` | Reads the collection's and every product's record | Bound the configurator's data. Its `page` was declared as built and measured on D-115 (its lock, part 4): over its budgets on the largest collection |
| `tap-product` | Reads the product's record with every finish configuration | Fetch large option sets on demand. Its `page` was declared as built and measured on D-115 (its lock, part 4) |
| The frame's shared assets | Every page loads three style sheets (173 KB uncompressed), five fonts and the frame's scripts, and fetches 36 KB of interface words (`data/messages-<lang>.json`) | Measure on a host with compression; load per section what a section uses; the largest paint on a phone profile misses 2.5 s today (`docs/perf/2026-12-15-tile-category.md`) |
| The picture store | Serves one size of each picture: a card downloads a file made for a full-width view (9 pictures, 1.56 MB, on a phone's first screen of the tiles page) | Card, swatch, gallery and detail sizes, when the store is settled (`docs/STATE.md`) |
| The frame, the home, the brand and showroom pages of the pack | Drawn from the theme's pack: fixed data built before the import | When each is ported out of the pack, as a family under these rules. The search was ported on D-116: its table is prepared at import, a request reads a bounded page of it (`docs/locks/search.md`) |
