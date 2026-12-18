# Operating guide: listings

Three worked examples of the work that comes back most often after the performance upgrade (D-103). The rules behind
them are `docs/rules/performance.md`; how the tables work is `docs/architecture.md`, "The listing tables".

In all three, **nobody edits a template, builds an index or empties a cache by hand**. The import does it.

## 1. Add a product to a category that exists

A new Florim tile product, in a collection that is already on the site.

| Step | Where | What you do |
| --- | --- | --- |
| Read | `docs/locks/product-sheet.md`, `docs/locks/tile-category.md` | What the product's own page and the category page need collected |
| Collect | `scraping/FLORIM/<COLLECTION>/data/collected.json`, `data/site.json` | The facts as the maker prints them; which colour exists in which size |
| Build the record | `npm run digest -- scraping/FLORIM/<COLLECTION>` | Writes `content/products/<id>.json` |
| Pictures | `npm run media:manifest` | The picture list |
| Check | `npm run check` | Schema, references, rights, locks, mappings, tests |
| See what is missing | `npm run coverage -- --collection=<id> --since=origin/main` | Ends with the listing part: what the category page's cards and filters read that the record lacks |
| Approve | A pull request; you read the diff of `content/` and merge | |
| Publish | The deploy job, or `wp afd import` then `wp afd verify` | |

**What updates by itself, at the import:** the product's page; its card on `/categories/tiles/` and on its look's
page, in both languages, in its place in the order; the counts on the tabs; the makers, colours, surfaces and sizes of
the filters; the search by name; the page's description and structured data; the plain links to the later pages of the
list; the caches.

**How to verify:**

```
wp afd listing status                                  every family "current"
wp afd verify                                          WordPress agrees with content/
```

Open `/categories/tiles/`, type the product's name in the filter sheet: one product. Open its look's page: its
collection's card is there. The same under `/en/`.

**If the import says a listing was not built:** the site still shows the catalogue as it was. The message names the
family and the reason. Fix it in the repository, deploy, run `wp afd listing build`.

## 2. Bring a new category online

Radiators: the records exist, no category page is drawn from them yet. `npm run coverage` lists it under "Categories
with no listing yet".

| Step | Who | Where | What |
| --- | --- | --- | --- |
| 1. Design | A designer model, on your word | `docs/design/proposals/radiator-category/` | The page, as a proposal; you merge it |
| 2. Specify | Claude | `docs/design/pages/RADIATOR_CATEGORY.md` | From the template, with "Data, loading and budgets" filled |
| 3. Draft lock | Claude | `docs/locks/radiator-category.md` and `.json` | From `TEMPLATE.md`; the data file's `page` and `listing` |
| 4. The mapping | Claude | `afoideli-core/inc/listing/families/radiator-category.php` | Copy `inc/listing/starter-family.php.example`; set the family, the category, the filter groups with their Greek and English labels, the fields it reads, what a card prints, the order |
| 5. Its tests | Claude | `tests/php/radiator-category.test.php`, `tests/wp/suites/radiator-category.mjs` | A full record, a sparse one, one with many options; the workflow on a WordPress |
| 6. The template | Claude | The theme: `inc/`, `views/` (the page and one card), `assets/css/`, `assets/js/` | Written on the shared base, `inc/family.php` (`docs/architecture.md`, "How a family is built"): `afoideli_family_register()` with `listing` and `cards`, `afoideli_family_page()`, `afoideli_family_head()`. Reads `afoideli_listing_list()`, `afoideli_listing_slice()`, `afoideli_listing_choices()`; prints one batch and a plain link to the next; its script uses `assets/js/catalogue-listing.js` |
| 7. Measure | Claude | `node scripts/perf/measure.mjs` | Against the `category` budgets; the numbers go in the pull request |
| 8. You look and merge | You | The build pull request | |
| 9. Lock | Claude | `npm run locks:pin -- radiator-category --decision=D-NNN --note="first lock"` | In its own small pull request |

**What is written once and never again:** the category's fields, relationships, filter rules and labels, in the
mapping. Every later radiator collection reaches the page by step 1 above.

**What you get without writing it:** the tables and their indexes, the bounded queries, the route the page's script
asks, the stable order, the pages of each list with their canonical addresses, the counts, the caches and their
emptying, the build that is published whole or not at all.

**How to verify:** `npm run check` (the mapping is valid; the fields it reads are the lock's and exist in the record
schemas); `npm run test:wp -- --wp=<test site>`; `wp afd listing status`. With script off, every radiator is reached
by the links under the list.

**Until step 8, the category is not in production as a page of its own:** its address answers as it does today.

## 3. Change a performance budget or the page size

You want 36 cards in the first HTML of category pages instead of 24.

| Step | Where | What |
| --- | --- | --- |
| Edit | `web/wp-content/plugins/afoideli-core/config/budgets.json` | `page_types.category.batch`: 24 → 36. Raise `version` by one |
| Check | `npm run check` | The file's shape; the locks |
| Test | `npm run test:wp -- --wp=<test site>` | Every listing family, with the new size |
| Measure | `node scripts/perf/measure.mjs --base=<site> --metrics=<log> /categories/tiles/ /categories/taps/ /categories/sanitary/` | The HTML must still be within `html_bytes` and `html_gzip_bytes` |
| Pull request | The file, with the measurements | You merge |

**What updates by itself:** every category page and every answer of the route read the number from the file at the
next request after the plugin is deployed. No import is needed: the tables do not depend on the page size. The
addresses of the later pages of a list shift (`/page/2/` now starts at card 37); the host's page cache should be
emptied once after such a change.

**For one family only**, add an exception instead of changing the default:

```json
"families": {
  "sanitary-category": {
    "budgets": { "html_bytes": 380000 },
    "reason": "each card carries its finish samples",
    "evidence": "docs/perf/2026-12-16-sanitary-category.md",
    "decision": "D-NNN"
  }
}
```

`npm run check` fails an exception without its reason, its evidence and your decision in `docs/DECISIONS.md`. A
stricter number needs none of the three. **No check ever raises a limit to make itself pass:** a page that goes over
its budget fails `npm run test:wp`, and the answer is to make the page lighter or to ask you for an exception.

## When something looks wrong

| You see | Do |
| --- | --- |
| A category page shows yesterday's catalogue | `wp afd listing status`. If a family is "out of date": `wp afd listing build`. If all are current: empty the host's page cache once and tell Claude which cache it is, so its purge is hooked to `afoideli_listing_published` |
| `wp afd import` ends with "the listings of … were not built" | Read the reason it prints. The site is unharmed. Fix, deploy, `wp afd listing build` |
| A product is missing from a category page | `npm run coverage -- --product=<id>`: is its category the listing's, is its page published? Then `wp afd verify` |
| A filter offers a combination the maker does not make | The record attaches a finish to the wrong size: fix the collected data, not the page |
| Everything about the tables looks wrong | They are not a source: `docs/runbook.md`, "The listing tables", "Recovery" |
