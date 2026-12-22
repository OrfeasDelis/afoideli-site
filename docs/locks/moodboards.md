# Lock: Moodboards

This family draws the Moodboards page, `/moodboards/` and `/en/moodboards/`, and its catalogue's later pages, from the
Moodboards index that `wp afd import` prepares for every collection shown under a brand (`docs/moodboards.md`). It has
no pilot: it was designed in the frame proposal (#76) and built on the whole catalogue.

| Item | Entry |
| --- | --- |
| Pages | `/moodboards/`, `/en/moodboards/`, `/moodboards/page/<n>/`, `/en/moodboards/page/<n>/` |
| Records | None of its own (`records: null`): every collection the index holds, 180 in each language on 19 December 2026 |
| Pilot | None: the whole index. Representative: Florim Earthtech, Fantini Nostromo, Antonio Lupi Collage (photo only) |
| Specification | `docs/design/pages/MOODBOARDS.md` |
| Approved | The design: #76, merged by the owner on 19 December 2026. The build: #86, merged by the owner on 20 December 2026 (D-176) |

## 1. What to collect

Nothing of its own. A collection appears by the index's rule (D-140): what its collection, product and colour records
already hold. What makes a good entry is in `docs/moodboards.md` ("The choices"): a product's photograph tied to each
finish (`finishes[].image`), else the finish's `swatch`; a tile colour's `swatch`; the collection's `media.card`.

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| A card's name, maker, categories | collection `name`, brand `name`, `category`, product `category` and `subs` | As their own locks say | As their own locks say | — | No | The part is left out |
| A layer's finish | product `finishes[].name`, collection `colours[].name` | As above | As above | — | No | The choice has no label but its collection |

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| Layer, picker tile | The finish as its maker shows it: a tile's sample edge to edge, a product alone in that finish, a finish chip | Its own proportion | As the collection's and product's locks say | One per finish | The record's alt; a sample's alt is written from the brand, model and finish |
| Card | The collection's photograph, labelled | 1.35 : 1 | As the collection's lock says | One | The record's alt |

### Documents

None.

### Never collected

Prices, stock, delivery times, discounts and ratings. A finish read from a room photograph. An illustration, until the
owner approves one (D-143).

## 2. How the page is laid out

**Compacting (D-211).** On a maker's page the add button is an icon on the photograph. "Compacting (D-211)" of `docs/design/pages/MOODBOARDS.md` holds the
rules, and governs any differences below.

One template draws every page of this family: `inc/moodboards.php`, `views/moodboards.php`, `assets/css/moodboards.css`,
`assets/js/moodboards.js`, `assets/js/moodboards-store.js` of the theme, on the plugin's `inc/moodboards.php` and
`inc/moodboards/derive.php`.

### Sections

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |
| 1 | The board, its caption bar and dock | Script | A sentence: editing needs JavaScript | Sticky under the header, about a third of the screen | Left half, sticky, full height |
| 2 | H1, explanation, boards A and B, compare, add, new board, layers, scope, save and quote | Always (controls with script) | — | Below the board | Right half |
| 3 | The catalogue: H2, count, form, 24 cards, next page | Always | «No collections found» | Two columns | Four columns (three below 1200 px) |

### Frames and grids

| Element | Frame or grid | Token or rule of `docs/rules/design.md` |
| --- | --- | --- |
| Board | Square; layers placed in shares of its side | The proposal's coordinate space |
| Card, picker tile | 1.35 : 1 | The proposal's `.pick-row .material-image` |
| Controls | 44 px or more | Accessibility rules, touch targets |

### What may differ between two pages of the family

The cards and their number; nothing else. A board is the visitor's and never part of a page. What leaves the browser is exactly this: GET requests to the index's public routes, never a POST; when the page checks saved choices again, one request per collection naming that collection's public choice ids (`<collection>|<choice>`), as opening that collection in the picker would; no layout, no layer or board id, no position, no order, no cookie (`credentials: omit`). The answers are public and cacheable and carry nothing of a visitor.

### Shared parts

The frame (header, menu, footer), the saved list (`AFD.saved`) and the enquiry form on Contact are the theme's own.
«Add to board» (`assets/js/moodboards-add.js`, `assets/css/moodboards-add.css`) is this family's and is loaded on the
product pages (D-161 to D-164) and on a maker's page, for its collection previews (D-165); those families' own files
do not draw it. A preview places the entry's default choice (D-166): a tile collection's field sample, any other
collection's labelled collection photograph.

## 3. How it is published and found

### The road

`wp afd import` builds the index (D-140); the page reads it. Nothing is published by this page.

### Before a record is published

Nothing of its own: a collection is in the index when its page is published (D-144).

### What the page gives a search engine

| Item | Built |
| --- | --- |
| Title | «Moodboards · Αφοί Δελή Floor + Bath», «Moodboards · Afoi Deli Floor + Bath»; later pages add the page number |
| Description | From the index's counts of collections and makers |
| Canonical, alternates | Self; el, en, x-default; a later page pairs where the other language's list is as long |
| Indexing | As every list: at the production stage the page and its later pages are indexed; `?q=`, `?brand=`, `?category=` never are, and point to the first page |
| Headings | One H1; H2 of the catalogue |
| Structured data | CollectionPage, ItemList of the cards, BreadcrumbList. No board, nothing sold |

### The questions the page answers

| Question | Where | Evidence |
| --- | --- | --- |
| Which collections can I combine? | The catalogue's cards | The index |
| Which of my choices can I ask a quote for? | The scope sentence and each layer's status | `ref` of the index (D-142) |

### After it is live

`wp afd moodboards verify` after every deploy.

## 4. What loads when, and its budgets

### The data it reads

The Moodboards index (two tables, one option); no record.

### The first HTML, and what comes later

As the data file's `page`: the H1, the explanation, one batch of cards and a plain link to the next; the picker, a
collection's choices and the saved choices' validation are fetched on demand, a bounded page at a time.

### When data is missing

A photo-only collection offers its labelled photograph. A card without a picture keeps its text. A saved choice the
index no longer holds is flagged and kept. With no index, the address is Not found.

### Caches

A published build of the index purges page caches; the route's answers name the build and the script asks with it.

### Budgets and tests

The `list` page type's budgets (`config/budgets.json`). Tests: `tests/php/moodboards.test.php`,
`tests/wp/suites/moodboards.mjs`, `tests/browser/moodboards.mjs`, `tests/browser/moodboards-add.mjs`,
`tests/browser/moodboards-brand.mjs`.

## Changing this lock

Only by the owner's decision, then `npm run locks:pin -- moodboards --decision=D-NNN --note="…"`.

## The interface rules (D-218, 23 December 2026)

The owner's interface rules (`docs/rules/design.md`) hold on this family. Where a line above says otherwise about words,
labels, counts or lines, this part wins.

An action is there only when it can be used, one dialog at a time, and choices apply at once. The page has its `main` landmark. Removed: the introduction, the help, the labels on cards, counts. A choice the catalogue no longer holds is still marked. What a board holds and where it is kept are unchanged.
