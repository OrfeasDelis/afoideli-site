# Lock: Site search

This family draws the header's and the menu's search fields and the results page `/search/?q=…`, in Greek and in
English, answered from every brand, collection and product the import publishes; the showrooms are not found (D-118).
It has no pilot and no proposal: the owner kept the search's look as it stands (17 December 2026), and it was built on
the whole catalogue.

| Item | Entry |
| --- | --- |
| Pages | `/search/?q=…`, `/en/search/?q=…` and a group's later pages `&kind=<brand|collection|product>&pg=n`; the fields of the header and the menu on every page |
| Records | None of its own (`records: null` in the data file): it finds the brands, collections and products of every category, 1,245 in each language on 18 December 2026. Not the showrooms (D-118) |
| Pilot | None: the whole catalogue |
| Specification | `docs/design/pages/SEARCH.md` |
| Approved | The build: pull request #63 (D-116), merged by the owner on 18 December 2026 at 19:12 Athens time, merge commit `23cb0d8`. His answers to its three open points at 19:32: "b1) no, b2) leave out, b3) i agree, keep 24" (D-118): the showrooms taken out, the rest approved as built |

## 1. What to collect

Nothing of its own. The search finds a record by what its own page's lock already collects, and a collector never
collects for it.

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| A result's name | `name` of the brand, collection or product | As its own page's lock says | As its own page's lock says | — | No: a record without a name or a slug has no entry | No entry |
| The line under a pick | a collection's brand `name`; a product's brand `name` · `type` | As above | As above | — | No | The part is left out |
| A collection's card | `media.card`, brand `name`, `summary`, «N προϊόντα» (its published products; no second count, D-118) | As above | As above | — | No | «Εικόνα σε αναμονή»; an empty description; no count |
| A product's card | `media.card`, `imageMode`, brand and collection `name`, `type`; `cardFacts`, else «N φινιρίσματα» of its documented own `finishes` | As above | As above | — | No | «Εικόνα σε αναμονή»; the part is left out |
| A brand's cell | `name`; the categories of its published collections; the theme's logo `assets/img/brands/<slug>.*` | As above | As above | — | No | No logo |
| Found by, not shown | a collection's `summary` and the names of its category and of those that list it too (`alsoIn`, D-228), and the codes printed of it as a whole (`codes`, D-230), each leading to `?cod=<code>#references`; a product's collection `name`, `summary`, its category's and sub-categories' names, its documented own `finishes` | As above | As above | — | No | Not found by that word |

**A colour of a natural material (D-224).** Its name and its printed code find its collection, and lead to that colour (`?col=<id>#range`, never `cod`,
which is an article's). A name several colours share lists each: under the card of the results, as picks of their own in the fields. Two collections that both have
the name are two results, each with its own.

The data file lists no fields and requires none: every field above is collected and checked by the lock of the page
that shows its record, and the coverage report measures it there.

The owner's synonyms are `content/site/synonyms.json`: groups of words that find one another. `npm run content:check`
checks that each group leads to something the records write.

### Pictures

None of its own: a card shows its record's `media.card`, collected by the lock of that record's page.

### Documents

None.

### Never collected

Prices, stock, delivery times, discounts and ratings. The showrooms are not found (D-118), so nothing of a showroom
is read for the search.

## 2. How the page is laid out

**Compacting (D-211).** No tile product among the results; no numbers, repeated links, summaries or counts. "Compacting (D-211)" of `docs/design/pages/SEARCH.md` holds the
rules, and governs any differences below.

**Product choices (D-125).** Collection results open the collection without a save control. Keep saving on individual product cards.
Build results from eligible records only, excluding retired tile fittings.

**Interaction update (D-122).** Editing the header or menu query immediately clears the previous picks and their active option. Only the
latest response can supply destinations. Keys used to compose a character leave the combobox alone. Keep
the search field reachable while scrolling the phone panel.

The results are printed by the theme's `inc/search.php`, the picks by `assets/js/core.js` with `assets/js/search.js`,
in the markup the pack's page and `search-page.js` drew before D-116. What an entry holds is the plugin's
`inc/search/entries.php`. `core.js` is the frame's: it is not pinned here.

### Sections

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |
| 1 | The pack's hero: kicker (count and query), h1, the form | Always | — | Stacked | Split |
| 2 | Nothing found, with the help line | No result | Left out | One column | One column |
| 3 | Brands: the brand directory's cells | A brand found | Left out | As the pack's directory | As the pack's directory |
| 4 | Collections, then products: eight cards, the rest of the batch of 24 behind «Εμφάνιση όλων (n)», then «Περισσότερα …» to the group's next page | That kind found | Left out | `ad-grid` | `ad-grid` |

### Frames and grids

| Element | Frame or grid | Token or rule of `docs/rules/design.md` |
| --- | --- | --- |
| Collection card | `ad-media--4x5` in `ad-grid--collections` | The pack's |
| Product card | `ad-media--1x1`, `--contain` when `imageMode` is `isolated` or there is no picture, in `ad-grid--models` | The pack's |
| Brand cell | The pack's brand directory | The pack's |

### What may differ between two states of the page

| Difference | Decided by | Values |
| --- | --- | --- |
| Which groups show | What the query finds | Any of brands, collections, products, or none |
| A product's picture framing | `imageMode` | `isolated` or not |
| A group's page | The address's `kind` and `pg` | The first page of every group, or page n of one group |

No template names a record.

### Shared parts

The header, the menu and the footer are the frame's.

## 3. How it is published and found

### The road

The records' own road. `wp afd import` builds the search table after the listing tables, when anything it holds
changed; `wp afd retire` does the same; `wp afd search build` builds it alone. `wp afd verify` fails when the table is
out of date, misses a published collection or product, or holds a kind the search does not find.

### Before a record is published

| The record holds | Why |
| --- | --- |
| Nothing beyond what its own page's lock requires | A record with a name and a slug has an entry; one without has none and is still published |

### What the page gives a search engine

| Output | Rule for this family | Built from | State |
| --- | --- | --- | --- |
| Title | The pack's title of `/search` | The pack | Built |
| Description | The pack's | The pack | Built |
| The one h1 and the headings under it | «Αναζήτηση»; an h2 per group; an h3 per card | The results | Built |
| Canonical address and the page's other language | `/search/` and `/en/search/` | The pack | Built |
| Indexing and the sitemap | A page with a query is `noindex`; none is in a sitemap | `inc/search.php` | Built |
| Structured data | None: a tool, not a landing page | — | Decided |
| Pictures | The card's own alternative text | `media.card.alt` | Built |
| Links to the page and from it | The form of the page and of every field; every result a plain link | — | Built |
| `llms.txt` | Not listed | — | Decided |

### The questions the page answers

| A visitor or an answer engine asks | Answered by | From the field | When the field is empty |
| --- | --- | --- | --- |
| Do you carry this code or this name? | A result, or «Κανένα αποτέλεσμα» | `name` | — |

### After it is live

Search for a record added by the last import, in both languages, in the header and on the results page; search for a
showroom's name and see that no showroom is found.

## 4. What loads when, and its budgets

### The data it reads

At import: the records table (brands, collections, products), the published posts, the category terms and the stored
synonyms. At a request: the table `{prefix}afd_search` and the option `afd_search_state`; never a record. A query reads
three times at most whatever its number of words (which reading of each word finds something, the count of each kind,
the page of results), plus one query for each further group the results page prints.

### The first HTML, and what comes later

| In the first HTML | Fetched when asked |
| --- | --- |
| The results page: 24 cards of each group found (the budgets' `search` batch), the first eight shown and the rest behind «Εμφάνιση όλων (n)», and a plain link to each longer group's next page | The fields' picks: the first eight and the count, from `GET /wp-json/afd/v1/search`, once typing pauses (120 ms) |

### When data is missing

| Missing | The page |
| --- | --- |
| A picture | «Εικόνα σε αναμονή» |
| A record's name or slug | No entry |
| No result | «Κανένα αποτέλεσμα για «…».» and the help line with its link to Contact |
| The search table, not built (or built by an earlier engine) | The pack's `/search` without results; the route answers 503 and the field offers the results page |
| The route fails | The field offers the results page |

### Caches

A new build changes the state's build number, which the pages send to the route as `v`; the import empties the page
caches (`afoideli_listing_purge()`). The engine's revision is part of the fingerprint, so a plugin that changes what an
entry holds is built again by the next import. Nothing of a visitor enters an answer.

### Pictures (D-121)

A result card's picture of the store is printed with `srcset` (its widths of `inc/pictures.json` and itself) and the
`sizes` of its grid, by the base's `afoideli_family_srcset_attrs()`; `src`, `width`, `height`, `alt`, `loading` and
the frames are as before. The first three collections' pictures load at once, their `sizes` alone; every other is
lazy, its `sizes` led by `auto`. The `sizes` are written in `afoideli_search_sizes()` (`inc/search.php`); the widths
drawn were measured in Chrome at 390, 768 and 1440 px on `/search/?q=florim` on 18 December 2026 (a sweep from 320 to
1920 px holds every `sizes` at most 2% over what is drawn and never under it). The address of a store picture now comes
from the base's `afoideli_family_media_base()`, the pack's `mediaBase` (the same address on the site; a test site points
it at a local copy of the store). A brand's logo, the theme's own, and the header's suggestions, drawn by `search.js`,
are unchanged.

| Slot | Drawn at 390 / 768 / 1440 px | `sizes` |
| --- | --- | --- |
| A collection's card | 168 / 349 / 422 | `(max-width: 760px) calc(50vw - 27px), (max-width: 1023px) calc(45.4vw + 1px), (max-width: 1553px) calc(29.3vw + 1px), 456px` |
| A product's card | 168 / 349 / 306 | `(max-width: 760px) calc(50vw - 27px), (max-width: 1023px) calc(45.4vw + 1px), (max-width: 1050px) calc(29.3vw + 1px), (max-width: 1542px) 21.4vw, 330px` |

### Budgets and tests

The `search` page type's budgets (`config/budgets.json`: 300,000 bytes, 75,000 gzip, 60 queries, no record read).
Measured on D-118 with the catalogue on a test site: the largest results page, `/search/?q=a`, 94,318 bytes, 13,015
gzip, 11 queries, no record read; the route, 10 queries, no record read.

| Test | Holds |
| --- | --- |
| `tests/php/search.test.php` | The matcher on the Node site's own cases; an entry of a brand, a collection and a product; none for a showroom |
| `tests/wp/suites/search.mjs` | Every brand, collection and product found by its name in both languages; no showroom found by its name or its address, by the route or on the results page; the route bounded; the page without script; every result of two queries crawled by its plain links; a new product found and a retired one gone; a synonym |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- search --decision=D-NNN --note="what changed"`. The data file keeps the history.
