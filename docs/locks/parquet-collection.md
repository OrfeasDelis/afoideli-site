# Lock: Parquet collection page

**Draft** (D-190): written with the build, pull request `parquet-collection-build`, and locked only after the owner
merges it (step 7 of `docs/page-workflow.md`).

This family draws the page of every collection whose record has `category: parquet`, in Greek and in English: its
shades of wood with their grain and their floor, its formats and grades, and every article code the maker prints by
shade, format and grade. It was designed and built on Original Parquet Impregnati, the only parquet collection.

| Item | Entry |
| --- | --- |
| Pages | `/collections/<slug>/` and `/en/collections/<slug>/` |
| Records | Collection records with `category: parquet` (1 on 21 December 2026: `original-parquet-impregnati`, `status: review`). A parquet collection has no product records |
| Pilot | Original Parquet Impregnati, `original-parquet-impregnati` |
| Specification | `docs/design/pages/PARQUET_COLLECTION.md` |
| Approved | The design: GPT's proposal, pull request #105, merged by the owner on 20 December 2026 (merge `1e3c167`), with his brief "Orfeas has approved the designs. No further design confirmation is needed for these seven collection templates. Each build, its lock and any production release still follow the repository's review process." (D-180). The build: pending (D-190) |

## 1. What to collect

For every later parquet collection. A collector reads this before opening a maker's site. The data file lists the
paths: "The collector writes" is a path of `data/collected.json` (`collected:`), "The sidecar decides" a path of
`data/site.json` (`sidecar:`).

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| Name and maker | `name`, `brand` | The collection's page | `collection.name` | – | yes | Not published |
| Summary | `summary` | The collection's page | `collection.intro[].text` | `copy.summary` | yes | Not published |
| Shades | `colours[]` (`name`, `swatch`) | The collection's page, the technical sheet (one page per shade) | `collection.colours[].name`, `.swatch` | `optionImages[]` (the proof that ties a strip to a shade) | – | The section is left out |
| A shade's floor in a room | `colours[].setting` | The collection's page, each room photograph captioned with its shade | `collection.colours[].roomPhoto` | `settings[]`: the shade, the file, its alternative text | – | The pending frame with the shade's name |
| Formats | `formats._[].format`, `thickness`, `formatLegend[]` | The collection's page and the technical sheet | `collection.sizes[].name`, `.size`, `.thickness` | `withheldFormats[]` (a format the maker's sources disagree on), `formatLegend[]`, `sizeWords`, `thickness` | – | The section is left out |
| Grades of wood | `grades[]` (`name`, `symbol`) | The collection's page («Quality grades…»), the sheet's column headings | `collection.grades.grades[].name`, `.symbol` | `grades[]`: id, name, the sheet's column | – | The grade group is left out |
| A grade's photograph | `grades[].image` | The maker's grading page | `collection.images[]` | `grades[].image` | – | The grade's name only |
| Article codes | `formats._[].codes`, by `grade` | The technical sheet: one code per shade, format and grade | `collection.sizes[].sheetCodes.grades` | `withheld[]`: each code that breaks the sheet's own pattern or that another source prints otherwise, with the conflict | – | No table; the sample request stays. Never a code built from a prefix |
| Key facts, thickness, facts | `keyFacts[]`, `thickness[]`, `facts[]` | The page's text and its symbols picture | – | `keyFacts[]`, `facts[]`, `thickness` | – | Left out |
| Files | `downloads[]` | The maker's downloads | `collection.documents[]` | `downloads[]` | – | Left out |

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| Opener (`media.hero`, `media.card`, `media.gallery[]`) | A floor of the collection in a room | 4:3 to 4:5, covered | 900 px | 1 to 4 | The scene and the shade |
| A shade's strip (`colours[].swatch`) | The maker's whole strip of the shade's grain | Whole, at its own ratio (1000 × 227) | 1000 px wide | One per shade | Empty in the radio (its label names it); «Νερά δρυός στην απόχρωση <shade>» where it stands alone |
| A shade's room photograph (`colours[].setting`) | The shade's floor, captioned by the maker with that shade | 4:5 (4:3 on a phone), covered | 900 px | One per shade | The scene and the shade |
| A grade's photograph (`grades[].image`) | The maker's sample of the grade, any shade | Whole, at its own ratio | 400 px wide | One per grade | The grade's name |

No photograph is said to show one exact format or grade.

### Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| The technical sheet | Codes, formats, grades | On request |
| The care manual | – | On request |
| The catalogue, the synoptic sheet | Checking the sheet | No |

### Never collected

Prices, stock, delivery times, discounts and ratings; the figure printed beside each code under no heading (it may be
a price); the maker's surface treatments and finishes where its documents do not tie them to the collection; the
symbols, certification marks and claims printed «a richiesta»; the formats drawing and the grading chart as pictures.

## 2. How the page is laid out

One template draws every page of this family: `inc/parquet-collection.php`, `views/parquet-collection.php`,
`assets/css/parquet-collection.css` and `assets/js/parquet-collection.js` of the theme. A new collection never brings
a layout, a style or a script of its own.

### Sections

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |
| 1 | Trail | Always | – | One line, wraps | One line |
| 2 | Opener | Always | – | Name, photographs, summary | Name and summary beside the photographs |
| 3 | Shades of oak | A shade | Left out | Floor, strips three across, chosen strip, sample | Floor beside the strips |
| 4 | Format and grade | A size row | Left out | Formats, then grades | Side by side |
| 5 | Technical details | A code, a fact or a file | Left out | Chosen row and actions, facts, files | Row and actions beside the facts |
| 6 | Request band | Always | – | The frame's | The frame's |

### Frames and grids

| Element | Frame or grid | Rule |
| --- | --- | --- |
| Opener photograph | 1.1, 0.86 from 761 px, 1.32 from 1051 px, covered | The approved proposal |
| Room photograph | 4:3, 4:5 from 761 px, covered | The approved proposal |
| Strip | Its own 1000 × 227, contained | Planks stand whole (`docs/rules/design.md`, Pages) |
| Grade photograph | Its own ratio, contained | The approved proposal |
| Table of codes | Scrolls in its labelled region, first column pinned | `docs/rules/accessibility.md` |

### What may differ between two pages of the family

| Difference | Decided by | Values |
| --- | --- | --- |
| Grades shown | `grades[]` | None (no grade group), one or more |
| A shade's room photograph | `colours[].setting` | The photograph, or the pending frame |
| Codes | `formats._[].codes` | A table, or none |

No template tests a record's id, slug or brand.

### Shared parts

The header, the menu, the footer, the request band and the saved list are the frame's. This lock does not restate
them.

## 3. How it is published and found

### The road

The same for every family. This family adds: the sheet's codes by grade are read by the digest from
`sizes[].sheetCodes.grades` when the sidecar names the grades, and a shade's room photograph only where collected.json
gives that file as the shade's `roomPhoto` (D-191).

### Before a record is published

| The record holds | Why |
| --- | --- |
| `name`, `brand` | The h1 and the maker |
| `summary.el`, `summary.en` | The description |
| `media.card.src`, `media.card.alt.el`, `media.card.alt.en` | The social picture and the opener |

### What the page gives a search engine

| Output | Rule for this family | Built from | State |
| --- | --- | --- | --- |
| Title | `seo.title`, else «<name> · <maker> · Αφοί Δελή» | The record | built |
| Description | `seo.description`, else the summary | The record | built |
| The one h1 and the headings under it | h1 the name; h2 shades, format and grade, technical details; h3 laying pattern, wood grade, the maker's documents | The record, the labels | built |
| Canonical address and the page's other language | Each language's address, no query; `hreflang` el, en, x-default | The family base | built |
| Indexing and the sitemap | Indexed at production when published; `noindex` at review | The family base | decided |
| Structured data | `CollectionPage` about the collection and its maker, with the trail; nothing sold, no code | The family base | built |
| Pictures | Alt text from the record; the first eager, the rest lazy | The record | built |
| Links to the page and from it | The category, the maker's page | The record | built |
| `llms.txt` | Not built (the site's) | – | decided |

### The questions the page answers

| A visitor or an answer engine asks | Answered by | From the field | When the field is empty |
| --- | --- | --- | --- |
| Who makes it, which wood? | Opener, technical details | `brand`, `keyFacts` | Name and maker only |
| Which shades? | Shades of oak | `colours[]` | Left out |
| Which formats and grades? | Format and grade | `formats`, `grades` | Left out |
| Which code is this shade in this format and grade? | The table | `formats._[].codes` | No table |
| Heating, emissions, thickness? | Technical details | `facts[]`, `thickness[]` | Left out |

### After it is live

The page at 390 and 1440 px in both languages; its title and description; its structured data in a validator; one
code looked up by hand against the maker's sheet.

## 4. What loads when, and its budgets

### The data it reads

At a request: the collection's record, its brand's record (the name), the category's term. No product record, no
listing table.

### The first HTML, and what comes later

| In the first HTML | Fetched when asked |
| --- | --- |
| Everything the page shows: every shade, format, grade, code, fact and file of the record | Nothing |

The table is bounded by the record: one row per code the maker prints (Impregnati: 121).

### When data is missing

| Missing | The page |
| --- | --- |
| A shade's room photograph | The pending frame with the shade's name |
| A shade's strip | The shade's name only |
| Grades | No grade group; rows without a grade |
| Codes | No table and no article actions; the sample request stays |
| A pair the other shades have | A line naming it, and a question with no code |
| Files | No files' heading |

### Caches

A kept copy is wrong when the record, its brand's name or the category's term changes; `wp afd import` empties the
caches it knows. Saved items stay in the browser and never enter a cached answer.

### Budgets and tests

The page type `collection`'s budgets (`afoideli-core/config/budgets.json`); measured in the pull request.

| Test | Holds |
| --- | --- |
| `tests/wp/suites/parquet-collection.mjs` | The pilot in both languages: one h1, the trail, the sections and their headings, 121 code rows with the answer `DT/RO/2/SX`, no withheld code, the actions, canonical and languages, structured data, the request band's answers; a record that holds little; the budgets |
| `tests/scripts/digest/digest-impregnati.test.ts` | The pilot's record is the digest's mapping of its collected file and sidecar, byte for byte |
| `tests/content/integrity.test.ts` | The records' rules, grades among them |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- parquet-collection --decision=D-NNN --note="what changed"`. The data file keeps the history.
