# Lock: Site search

A draft (D-116): the header's and the menu's search fields and the results page `/search/?q=…`, in Greek and in
English, answered from every record the import publishes. It has no pilot and no proposal: the owner kept the search's
look as it stands (17 December 2026).

| Item | Entry |
| --- | --- |
| Pages | `/search/?q=…`, `/en/search/?q=…` and a group's later pages `&kind=…&pg=n`; the fields of the header and the menu on every page |
| Records | None of its own: it finds brands, collections, products and showrooms of every category |
| Pilot | None: the whole catalogue |
| Specification | `docs/design/pages/SEARCH.md` |
| Approved | Not yet: a draft until the owner merges the build and approves it |

## 1. What to collect

Nothing of its own. The search finds a record by what its own page's lock already collects: its name, its brand, its
collection, its type, its summary, its category, its documented finishes (`docs/design/pages/SEARCH.md`, the field
map). A record is found by its name from the import that publishes it.

The owner's synonyms are `content/site/synonyms.json`: groups of words that find one another. `npm run content:check`
checks that each group leads to something the records write.

### Never collected

Prices, stock, delivery times, discounts and ratings.

## 2. How the page is laid out

The results are printed by the theme's `inc/search.php`, the picks by `assets/js/core.js` with `assets/js/search.js`,
in the markup the pack's page and `search-page.js` drew before D-116. What an entry holds is the plugin's
`inc/search/entries.php`.

### Sections

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |
| 1 | The pack's hero: kicker (count and query), h1, the form | Always | — | Stacked | Split |
| 2 | Nothing found, with the help line | No result | — | One column | One column |
| 3 | Brands: the brand directory's cells | A brand found | Left out | As the pack's directory | As the pack's directory |
| 4 | Collections, products, showrooms: eight cards, the rest of the batch behind «Εμφάνιση όλων (n)», then «Περισσότερα …» | That kind found | Left out | `ad-grid` | `ad-grid` |

### Frames and grids

| Element | Frame or grid | Token or rule |
| --- | --- | --- |
| Collection and showroom card | `ad-media--4x5` | The pack's |
| Product card | `ad-media--1x1`, `--contain` when `imageMode` is `isolated` or there is no picture | The pack's |

### What may differ between two states of the page

| Difference | Decided by | Values |
| --- | --- | --- |
| Which groups show | What the query finds | Any of the four |
| A product's picture framing | `imageMode` | `isolated` or not |

### Shared parts

The header, the menu and the footer are the frame's.

## 3. How it is published and found

### The road

The records' own road. `wp afd import` builds the search table after the listing tables, when anything it holds
changed; `wp afd retire` does the same; `wp afd search build` builds it alone.

### Before a record is published

Nothing beyond what its own page's lock requires.

### What the page gives a search engine

| Output | Rule for this family | Built from | State |
| --- | --- | --- | --- |
| Title | The pack's title of `/search` | The pack | Built |
| Description | The pack's | The pack | Built |
| The one h1 and the headings under it | «Αναζήτηση»; an h2 per group; an h3 per card | The results | Built |
| Canonical address and the page's other language | `/search/` and `/en/search/` | The pack | Built |
| Indexing and the sitemap | A page with a query is `noindex`; none is in a sitemap | `inc/search.php` | Built |
| Structured data | None | — | Decided |
| Pictures | The card's own alternative text | `media.card.alt` | Built |
| Links to the page and from it | The form of the page and of every field; every result a plain link | — | Built |
| `llms.txt` | Not listed | — | Decided |

### The questions the page answers

| A visitor or an answer engine asks | Answered by | From the field | When the field is empty |
| --- | --- | --- | --- |
| Do you carry this code or this name? | A result, or «Κανένα αποτέλεσμα» | `name` | — |

### After it is live

Search for a record added by the last import, in both languages, in the header and on the results page.

## 4. What loads when, and its budgets

### The data it reads

At import: the records table, the published posts, the category terms and the stored synonyms. At a request: the
table `{prefix}afd_search` and the option `afd_search_state`; never a record. A query reads three times at most
whatever its number of words (which reading of each word finds something, the count of each kind, the page of
results), plus one query for each further group the results page prints.

### The first HTML, and what comes later

| In the first HTML | Fetched when asked |
| --- | --- |
| The results page: 24 cards of each group found, a plain link to each longer group's next page | The fields' picks: the first eight and the count |

### When data is missing

| Missing | The page |
| --- | --- |
| A picture | «Εικόνα σε αναμονή» |
| A record's name or slug | No entry |
| The search table, not built | The pack's `/search` without results; the route answers 503 and the field offers the results page |
| The route fails | The field offers the results page |

### Caches

A new build changes the state's build number, which the pages send to the route as `v`; the import empties the page
caches (`afoideli_listing_purge()`). Nothing of a visitor enters an answer.

### Budgets and tests

The `search` page type's budgets. Measured in the D-116 pull request.

| Test | Holds |
| --- | --- |
| `tests/php/search.test.php` | The matcher on the Node site's own cases; an entry of each kind |
| `tests/wp/suites/search.mjs` | Every record found by its name in both languages; the route bounded; the page without script; every result of two queries crawled by its plain links; a new product found and a retired one gone; a synonym |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- search --decision=D-NNN --note="what changed"`. The data file keeps the history.
