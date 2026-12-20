# Lock: Natural material collection page

**Draft** (D-187): written with the build, pinned only after the owner merges it (step 7 of `docs/page-workflow.md`).

This family draws the page of every collection whose record has `category: natural-materials`, in Greek and in
English: a range of named colours, each a code and a name, with their samples, a comparison of two, the maker's
measured values per colour, the whole slabs and the sheets. It was designed (pull request #106) and built on Euval
Matheria.

| Item | Entry |
| --- | --- |
| Pages | `/collections/<slug>/` and `/en/collections/<slug>/` |
| Records | Collection records with `category: natural-materials` (one on 21 December 2026: Euval Matheria, `status: review`). The family has no products |
| Pilot | Euval Matheria, `euval-matheria` |
| Specification | `docs/design/pages/NATURAL_MATERIAL_COLLECTION.md` |
| Approved | The design: pull request #106, merged by the owner on 20 December 2026 (`dcc87f2`), within his brief "Orfeas has approved the designs. No further design confirmation is needed for these seven collection templates" (D-180). The build: awaiting his merge |

## 1. What to collect

For every later natural material collection. A collector reads this before opening a maker's site.

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| Name | `name` | The collection's page | `collection.name` | – | yes | Not published |
| Maker | `brand` | – | – | – (`brand:name`) | yes | Not published |
| Summary | `summary` | The collection's page | `collection.intro[].text` | `copy.summary` | yes | Not published |
| Facts line | `facts[]`, `applications[]` | The collection's page | `collection.applications[].text` | `facts[]`, `applications[]` | no | Left out |
| Each colour: code and name | `colours[].note`, `colours[].name` | The collection's page and each colour's own page | `collection.colours[].name`, `.code` | `options`, `optionsGroup` | yes | A colour without a printed name is not collected |
| Each colour: sample | `colours[].swatch` | The colour's card | `collection.colours[].swatch` | `optionImages[]` with its proof | no | The pending frame, name and code kept |
| Each colour: short description | `colours[].desc` | Afoi Deli's, checked against the colour's own page | – | `optionDetails[].desc`, `.source` | no | No paragraph |
| Each colour: whole slab | `colours[].slab` | The colour's own page | `collection.images[].file` | `optionDetails[].slab` (file and alt) | no | No slab; never another colour's |
| Each colour: still life | `colours[].still` | The colour's own page | `collection.images[].file` | `optionDetails[].still` (file and alt) | no | Not in the opener |
| Measured values per colour | `technical` | One data sheet per colour | `collection.technical[]` | `technical` | no | No table |
| Files | `downloads[]` | The maker's downloads | `collection.documents[].title` | `downloads[]` | no | Left out |

**The rule learned on Matheria.** A colour's column of the technical table is headed by its printed code and name
(«83.10 KOREN»), and its sheet's English label ends with them («Technical data sheet 83.10 KOREN»): the page ties them
by those words, so a collector keeps them exactly as printed. Codes are strings («83.10», never 83.1).

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| `media.card` | A still life of one colour, named in its caption | Square or near it | 1,200 px | One | The colour and what lies around it |
| `colours[].swatch` | The colour's sample, flat, unframed | Square | 1,200 px | One per colour | Empty on the sample; the view's is written by the page |
| `colours[].slab` | The colour's whole slab | 3:2, uncropped | 1,200 px | One per colour, where the maker prints it | The colour and the setting; never a size read from it |
| `colours[].still` | A still life of the colour | Square | 1,200 px | One per colour, where the maker prints it | As the card's |

### Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| A colour's data sheet | Its column of the table | On request, beside its slab |
| The maker's specification, catalogue, laying and care sheets | Facts the record cites | On request, under the maker's documents, where the record lists them |

### Never collected

Prices, stock, delivery times, discounts and ratings. A size, thickness, finish, slip class or compressive strength
that no source ties to one colour (Euval prints them for all its terrazzo; Matheria's record holds none).

## 2. How the page is laid out

One template draws every page of this family: `inc/natural-material-collection.php`,
`views/natural-material-collection.php`, `assets/css/natural-material-collection.css` and
`assets/js/natural-material-collection.js`. A new collection never brings a layout, a style or a script of its own.

### Sections

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |
| 1 | Trail | Always | – | One line, wrapping | One line |
| 2 | Opener | Always | – | Name, photograph, summary, facts, jump | Name and copy beside the photographs |
| 3 | Colours | A documented colour | Left out | Samples in three columns above the view | Samples beside the view, 5:6 |
| 4 | Slabs and technical data | A slab, a table or a colour's sheet | Left out | Slab above the table | Slab beside the table |
| 5 | The maker's documents | A file no colour claims | Left out | A disclosure | A disclosure |
| 6 | The request band | Always | – | The frame's | The frame's |

### Frames and grids

| Element | Frame or grid | Token or rule of `docs/rules/design.md` |
| --- | --- | --- |
| Opening photograph | 1.1, 0.86 from 761 px, 1.32 from 1051 px | The proposal's |
| Sample | 1:1 | Square swatch rule |
| Large view | 1.2; 3:5 in a comparison on a phone | The proposal's |
| Slab | 3:2, contained | The proposal's |

### What may differ between two pages of the family

| Difference | Decided by | Values |
| --- | --- | --- |
| How many colours, and whether a comparison is offered | `colours[]` with `status: documented` | One: no comparison; two or more: comparison |
| Whether the slabs and table show | `colours[].slab`, `technical`, the files that match a colour | Each part on its own |
| The opener's photographs | `media.hero`, `media.card`, `colours[].still` | One or more |
| The colour opened first | `media.card.caption`, when it reads a colour's code and name | That colour, else the first |

### Shared parts

The header, the menu, the footer and the request band are the frame's. This lock does not restate them.

## 3. How it is published and found

### The road

The same as every family. This family adds the sidecar's `optionDetails` (D-188): a colour's short description,
whole slab and still life, each by the colour's printed name.

### Before a record is published

| The record holds | Why |
| --- | --- |
| `name`, `brand`, `summary` in both languages | The title, the description and the opener |
| `media.card` with its alt text in both languages | The opener and the social picture |
| Each colour's name and code | The headings of the colours and the requests that name them |

### What the page gives a search engine

| Output | Rule for this family | Built from | State |
| --- | --- | --- | --- |
| Title | `seo.title`, else `{Name} · {Brand} · Αφοί Δελή` | `afoideli_tc_head()` | built |
| Description | `seo.description`, else `summary` | The same | built |
| The one h1 and the headings under it | H1 the name; H2 the colours, the slabs and data, the band; H3 each colour | The view | built |
| Canonical address and the page's other language | Its address without a query; `hreflang` el, en, x-default | The base | built |
| Indexing and the sitemap | `noindex` until production and `published` with no `flags`; the sitemap later | The base | built; sitemap decided |
| Structured data | `CollectionPage` and `BreadcrumbList`; nothing sold, no colour code | `afoideli_family_collection_ld()` | built |
| Pictures | Real `img` with sizes and alt; the first eager | The view | built |
| Links to the page and from it | The maker, the category, the sub-category where it has a page | The view | built |
| `llms.txt` | Not this family's | – | decided |

### The questions the page answers

| A visitor or an answer engine asks | Answered by | From the field | When the field is empty |
| --- | --- | --- | --- |
| What is it, and who makes it? | The opener | `name`, `brand`, `summary` | Not published |
| Which colours, with which codes? | The colours | `colours[]` | Left out |
| How do two colours differ? | Their views, descriptions and columns | `colours[].desc`, `technical` | What exists |
| What did the maker measure, by which norm? | The table | `technical` | Left out |
| Can I see the whole slab? | The slabs | `colours[].slab` | Left out |
| Can I have a sample or the sheet? | The actions, the band | `enquiry`, `downloads` | The band |

### After it is live

For each new collection: the page at 390 and 1440 px in both languages; its title and description; its structured
data in a validator; its place in the sitemap.

## 4. What loads when, and its budgets

### The data it reads

The collection's record (`afoideli_record( 'collection' )`), its brand's (`afoideli_family_brand()`), the terms of its
category and sub-category, the site's words. No product record and no listing table.

### The first HTML, and what comes later

| In the first HTML | Fetched when asked |
| --- | --- |
| Everything the page shows: every colour's view, every slab, the whole table, the documents | One colour's board choice from `GET /wp-json/afd/v1/moodboards/choices`, when the visitor adds it to a board |

A collection's colours are its own short list (nine on the pilot), so the page prints them all; the opener's
photographs are bounded by one still life per colour.

### When data is missing

| Missing | The page |
| --- | --- |
| A colour's swatch, or its file fails | The pending frame with «Εικόνα σε αναμονή»; name and code kept; no board action |
| A colour's description, slab or still life | That part left out |
| The technical table, or a colour's column | No table, or «–» in its cells |
| Every colour | No colours section and no comparison |
| The Moodboards build | No board action |
| A failed board request | The words of the Moodboards action («none») in its status line |

### Caches

The page changes with the collection's record, its brand's, the taxonomy, the site's words and its pictures; every one
reaches WordPress through `wp afd import`, which empties the caches it knows. A board and a comparison live in the
browser and never enter a cached page.

### Budgets and tests

The `collection` page type's budgets (`config/budgets.json`): 300,000 bytes, 75,000 gzip, at most 3 record queries and
60 queries. Measured on the pilot in the pull request.

| Test | Holds |
| --- | --- |
| `tests/wp/suites/natural-material-collection.mjs` | The pilot in both languages (one h1, every colour, the table's values, slabs, files, canonical, languages, structured data, the request band's names) and a sparse record; the budgets |
| `tests/content/integrity.test.ts` | The records against their schema and references |
| `tests/scripts/digest/digest-option-details.test.ts` | The sidecar's `optionDetails` to `colours[].desc`, `.slab`, `.still`, and its refusals |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- natural-material-collection --decision=D-NNN --note="what changed"`. The data file keeps the
history.
