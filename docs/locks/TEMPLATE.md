# Lock: NAME OF THE PAGE FAMILY

Copy this file to `docs/locks/<family>.md`, with `<family>.json` beside it (`README.md`, "The data file"). Fill every
table; where a part does not apply to this page, say why in one line. Delete this paragraph and the notes in italics.

Two sentences: which pages this family draws, for which categories, and the collection it was designed on.

| Item | Entry |
| --- | --- |
| Pages | The addresses this family draws, in Greek and in English |
| Records | The record type, and the categories whose records take this layout |
| Pilot | The collection the design was approved on |
| Specification | The page specification in `docs/design/pages/` |
| Approved | The pull request that was merged, the owner's words, and the entry of `docs/DECISIONS.md` that records them |

## 1. What to collect

For every later collection of this family. A collector reads this before opening a maker's site.

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |

*One row for each piece of information the approved page shows. "The collector writes" is a path of
`data/collected.json` and "the sidecar decides" a path of `data/site.json`: both are listed in the data file's
`collect`. "Needed to publish": yes puts the record field in `publish.requires`. "When the source is silent": what the
page does, in the specification's words: the section is left out, a line says so, or the record is not published. A
value is never invented.*

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |

### Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |

### Never collected

Prices, stock, delivery times, discounts and ratings; a maker's own filters; anything the page has no place for. *Add
what this family's makers print that the owner chose to leave out, each with its reason.*

## 2. How the page is laid out

One template draws every page of this family: NAME ITS FILES. A new collection never brings a layout, a style or a
script of its own.

### Sections

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |

### Frames and grids

| Element | Frame or grid | Token or rule of `docs/rules/design.md` |
| --- | --- | --- |

### What may differ between two pages of the family

| Difference | Decided by | Values |
| --- | --- | --- |

*Only a field of the record decides a difference, from a closed list, and each value is drawn in the specification. No
template tests a record's id, its slug or its brand. An exception is a slot: name the record and the decision that
allowed it, and list the record in the data file's `layout.slots`.*

### Shared parts

The header, the menu, the footer, the request band and the cards are the frame's. This lock does not restate them.

## 3. How it is published and found

### The road

The same for every family: collect, write the sidecar, `npm run digest`, the pictures, `npm run check`, a pull request
whose diff of `content/` the owner reads, merge, deploy, `wp afd import`, `wp afd verify` (`docs/runbook.md`,
"Changing the catalogue"). *State only what this family adds.*

### Before a record is published

| The record holds | Why |
| --- | --- |

*The fields of `publish.requires`, each with its reason: a visitor needs it, or a line of the next table is built from
it.*

### What the page gives a search engine

| Output | Rule for this family | Built from | State |
| --- | --- | --- | --- |
| Title | | | decided, built or verified |
| Description | | | |
| The one h1 and the headings under it | | | |
| Canonical address and the page's other language | | | |
| Indexing and the sitemap | | | |
| Structured data | | | |
| Pictures | | | |
| Links to the page and from it | | | |
| `llms.txt` | | | |

*A family's title, description, headings, canonical address, structured data and pictures are built and checked with
its template (D-024), so their state here is built or verified. The sitemap and `llms.txt` are the site's as a whole:
they stay decided until they exist.*

### The questions the page answers

| A visitor or an answer engine asks | Answered by | From the field | When the field is empty |
| --- | --- | --- | --- |

*The rows start as the "Search and answers" part of the proposal's notes (D-025) and the specification's "Search and
publication" section. The answers are the page's own visible text and tables. No second set of facts is written for
search (`docs/design/SEO_MEDIA.md`).*

### After it is live

*What to look at once for each new collection: the page at 390 and 1440 px in both languages, its title and
description, its structured data in a validator, its place in the sitemap.*

## 4. What loads when, and its budgets

The family's declaration under `docs/rules/performance.md` (D-103). The data file's `page` holds its page type, what
its first HTML holds, what it fetches later and its tests; a listing's `listing` holds its mapping's name, its category
and the record fields the mapping reads. `npm run locks:check` holds both.

### The data it reads

*Every table and record field the page reads at a request, and, for a listing, that its mapping reads at import. No
request reads a whole record for a card.*

### The first HTML, and what comes later

| In the first HTML | Fetched when asked |
| --- | --- |

*How many items of each list the first HTML holds (the budgets file's `batch`), the plain link to the rest, and what
arrives on demand and how much at a time.*

### When data is missing

| Missing | The page |
| --- | --- |

*One row for each field the page can lack, for an empty page of the family, for the family's tables not yet built, and
for a request that fails.*

### Caches

*What change makes a kept copy wrong, and what empties it. What never enters a cached answer.*

### Budgets and tests

*The page type's budgets, or the family's reviewed exception with its decision. Where the measurements are. The tests
that stand for the family, each with what it holds.*

| Test | Holds |
| --- | --- |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- <family> --decision=D-NNN --note="what changed"`. The data file keeps the history.
