# Lock: shading collection page

**Draft** (D-193): written with the build, `shading-collection-build`; it is pinned after the owner merges the build
(step 7 of `docs/page-workflow.md`).

This family draws the page of every collection whose record has `category: shading` («Σκίαστρα», "Sunbreaks"). It was
designed on Mutina Emisferi, one ceramic module in three colours.

| Item | Entry |
| --- | --- |
| Pages | `/collections/<slug>/` and `/en/collections/<slug>/` |
| Records | Collection records with `category: shading`; the products of each, read for its range |
| Pilot | `mutina-emisferi` |
| Specification | `docs/design/pages/SHADING_COLLECTION.md` |
| Approved | Design: pull request #107, merged by the owner on 20 December 2026. Build: awaiting his merge (D-193) |

## 1. What to collect

For every later collection of this family. A collector reads this before opening a maker's site.

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| Name | `name` | Catalogue cover, page title | `collection.name` | — | Yes | Not published |
| Maker | `brand` | — | — | — | Yes | Not published |
| Description | `intro`, else `summary` | The maker's introduction | `collection.intro[].text` | `copy.summary`, `copy.intro` (both languages) | Summary | Not published |
| Size and use, in the opener | Products' key facts «Nominal size», «Use» | Technical sheet, general information | `products[].specs[]` | `products.specs` | No | Left out of the line |
| The range's line | `facts[]` | Catalogue text on the glaze or the making | — | `facts[]` | No | Left out |
| Each module and its colours | Products' `name`, `finishes[]`, `gallery[]` | The maker's colour list and its isolated photographs | `products[].finishes[].name`, `products[].images[].file` | `products.items.*` | No | The range is left out |
| The setting beside a colour | `finishSettings[]` | A room photograph that shows that colour | `collection.images[]` | `finishSettings[]`, by printed product and finish, picture by slot | No | The module alone |
| The pattern | `patterns` | The laying scheme and photographs of the arrangement | `collection.images[]` | `patterns` | No | Left out |
| Applications, adhesive, profiles, designer | `keyFacts[]`; products' `keyFacts[]` | Technical sheet | `collection.designer`, `products[].specs[]` | `keyFacts[]` | No | Left out |
| Tests and standards | `technical` | Technical sheet, technical features | `collection.technical[]` | `technical` | No | Left out |
| Packing | `packing` | Technical sheet, packing table | — | `packing`, each cell as printed | No | Left out |
| Files | `downloads[]` | The maker's downloads | `collection.documents[]` | `downloads[]` | No | Left out |

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| `media.card` | The collection's module in a room or a built wall | 4:5 cover | 1200 px | 1 | The scene, the colour named |
| `media.hero` | The modules together, the colours side by side | 1.1 / .86 / 1.32 cover, `position` | 1600 px | 1 | The colours and their arrangement |
| `media.gallery[]` | Further photographs: arrangements, a detail of the glaze, the settings of each colour | 4:5 in the range, cover | 1600 px | Any | What it shows; the colours by name |
| Product `gallery[]` | One module in one colour on a plain ground | Square, contained | 800 px | One per colour | The module, its colour, its openings |
| Finish `swatch` | The colour's own picture | Square | 400 px | One per colour | `alt=""` beside the name |

A picture keeps the maker's credit in `credit` where the maker credits it.

### Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| Catalogue | The description, the glaze line | On request |
| Technical sheet | Key facts, tests, packing | On request |
| CAD archive | — | Not yet: awaiting the owner (D-194) |

### Never collected

Prices, stock, delivery times, discounts and ratings; quantities for a project; a solar-shading coefficient no maker
prints; anchoring limits from drawings the maker has not clarified (Emisferi's p. 9).

## 2. How the page is laid out

One template draws every page of this family: `inc/shading-collection.php`, `views/shading-collection.php`,
`assets/css/shading-collection.css`, `assets/js/shading-collection.js`. A new collection never brings a layout, a style
or a script of its own.

### Sections

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |
| 1 | Trail | Always | — | One line, wraps | One line |
| 2 | Opener: maker, h1, gallery, description, facts, jump | Always | — | Stacked; gallery 1.1 | Name and copy left, gallery right (1.32) |
| 3 | Range `#range` | A module has a documented colour | — | Pair side by side, swatches in a row, actions in two columns | Pair left, heading, line, swatches and actions right |
| 4 | Pattern | `patterns` with a picture on file | Left out | Text, portrait, wide photograph | Text and portrait left, wide right |
| 5 | Technical details and files `#documents` | Any key fact, test, packing or file | Left out | Facts, disclosures, then files | Two columns |
| 6 | Request band | Always | — | The frame's | The frame's |

### Frames and grids

| Element | Frame or grid | Token or rule of `docs/rules/design.md` |
| --- | --- | --- |
| Opener photograph | 1.1, .86 from 761 px, 1.32 from 1051 px | The proposal's (approved) |
| Setting | 4:5 cover | Editorial |
| Module | 1:1 contained | Isolated products contained, never cropped |
| Swatch | 1:1 | Swatches 1:1 |
| Pattern | The photographs' own proportions | The proposal's |
| Tests table | Scrolls in a labelled region, first column pinned | Accessibility rules |

### What may differ between two pages of the family

| Difference | Decided by | Values |
| --- | --- | --- |
| Number of modules and colours | `finishes[]` of the collection's products | The heading counts them; above twelve colours every panel shows |
| A setting beside a colour | `finishSettings[]` | A picture, or the module alone |
| The pattern | `patterns` | Shown or left out |
| Packing | `packing.rows` | One row: a list; more: a table |

No template tests a record's id, its slug or its brand. No slot.

### Shared parts

The header, the menu, the footer, the request band and the saved list are the frame's. This lock does not restate them.

## 3. How it is published and found

### The road

The same for every family. A shading collection adds: the setting and the pattern name pictures by their slots, so the
pictures are digested into `media` first.

### Before a record is published

| The record holds | Why |
| --- | --- |
| `name`, `brand` | The h1, the title and the structured data |
| `summary` | The description |
| `media.card` with its file and alternative text | The opener's fallback, the social picture's fallback, the category's card |

### What the page gives a search engine

| Output | Rule for this family | Built from | State |
| --- | --- | --- | --- |
| Title | `seo.title`, else «<name> · <maker> · Αφοί Δελή» | The record, the brand | Built |
| Description | `seo.description`, else `summary` | The record | Built |
| The one h1 and the headings under it | h1 the name; h2 the range, the pattern, the technical section; h3 «Το στοιχείο», the files | The record and the family's words | Built |
| Canonical address and the page's other language | Without a query; `el`, `en`, `x-default` where both are published | The posts | Built |
| Indexing and the sitemap | `noindex` until production and while the record is not published or holds `flags`; `?fin=` never in the sitemap | The stage, the record | Built; the sitemap is the site's |
| Structured data | `CollectionPage`, `BreadcrumbList`, `ItemList` of the modules; nothing sold | The record | Built |
| Pictures | The first eager and preloaded, every other lazy, with `srcset` and the measured `sizes` | The record | Built |
| Links to the page and from it | From the category, the maker's profile, the search; to the maker, the category, each module with its colour | The records | Built |
| `llms.txt` | The site's, later | — | Decided |

### The questions the page answers

| A visitor or an answer engine asks | Answered by | From the field | When the field is empty |
| --- | --- | --- | --- |
| What is it, who designed it? | Opener | `name`, `brand`, `intro` | `summary` |
| What size, which colours? | Opener facts line; range | Products' key facts; `finishes[]` | Left out |
| Can I see a colour at scale? | Range | `finishSettings[]` | The module alone |
| Why might the tone vary? | Range line | `facts[]` | Left out |
| Which profiles, which packing? | Technical section | `keyFacts[]`, `packing` | Left out |
| What does the maker report? | Tests and standards | `technical` | Left out |
| Anchoring, joints, solar performance for my project? | The caution under the files | None | The caution stands |

### After it is live

The page at 390 and 1440 px in both languages; its title and description; its structured data in a validator; its
place in the sitemap.

## 4. What loads when, and its budgets

### The data it reads

The collection's record, its brand's record, each published product of the collection in the page's language (at most
24), the category's term name. No listing table.

### The first HTML, and what comes later

| In the first HTML | Fetched when asked |
| --- | --- |
| Everything the page shows, every colour's panel included | The Moodboards selection route; an enlarged picture's original |

### When data is missing

| Missing | The page |
| --- | --- |
| Hero | The wide photograph, a portrait, the gallery, else the card |
| Every picture | «Εικόνα σε αναμονή» |
| Products or documented finishes | No range; no jump |
| A setting | The module alone |
| A module photograph | «Εικόνα σε αναμονή» in its square |
| The pattern | Left out |
| Key facts, tests, packing, files | Each left out; the section when all are |
| The request for a file or a colour fails | The band says so (the frame's) |

### Caches

`wp afd import` writes the record, a product, the brand, a term or the frame: the page is built again. Saved items and
boards stay in the browser.

### Pictures and their sizes

Measured in Chrome on the pilot at 320, 390, 760, 761, 1050, 1051, 1440, 1560 and 1920 px (21 December 2026); the
`sizes` of `afoideli_shadecoll_sizes()`:

| Slot | Drawn at | `sizes` |
| --- | --- | --- |
| Opener | 320 → 320, 760 → 760, 761 → 403, 1440 → 776, 1920 → 1034 | `(max-width: 760px) 100vw, 54vw` |
| Setting and module (the pair) | 390 → 169, 760 → 341, 761 → 209, 1050 → 290, 1440 → 425, 1920 → 567 | `(max-width: 760px) 46vw, (max-width: 1050px) 28vw, 30vw` |
| Swatch | 390 → 109, 760 → 223, 761 → 76, 1051 → 92, 1920 → 167 | `(max-width: 760px) 29vw, (max-width: 1050px) 10vw, 9vw` |
| Pattern portrait and wide photograph | Not measured: no record shows a pattern yet | From the sheet's rules |

### Budgets and tests

The `collection` page type's budgets (`config/budgets.json`), measured on the pilot by the suite: 62,441 B (12,185 B
gzip) in Greek, 57,130 B (10,625 B gzip) in English; 20 queries; 5 that read a record, of which 2 are the request
band's showrooms (the frame's, on every family's page) and 3 the page's own (the collection, its maker, its module).

| Test | Holds |
| --- | --- |
| `tests/wp/suites/shading-collection.mjs` | The pilot in both languages: one h1, the trail, the range with every colour, the setting, the actions and their addresses, the tests, the packing, the files, the head; a sparse copy; the request band naming a colour and a file; the budgets |
| `tests/content/integrity-shading.test.ts` | Rule 3 for the settings and the pattern |
| `tests/scripts/digest/digest-shading.test.ts` | The sidecar's fields reach the record |
| `tests/content/emisferi-record.test.ts` | The pilot's record as the owner settled it |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- shading-collection --decision=D-NNN --note="what changed"`. The data file keeps the history.
