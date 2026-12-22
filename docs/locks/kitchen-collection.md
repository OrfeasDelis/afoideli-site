# Lock: Kitchen collection page

This family draws the page of every collection whose record has `category: kitchens`, in Greek and in English: the
maker's compositions grouped by layout, each with its photograph, doors, worktop and legend; the doors the maker shows
close up, each leading back to the compositions that use it; the finishes, example cabinets and documents; a showroom
appointment for one composition. It was designed (v2, D-180) and built on Scavolini Poetica.

| Item | Entry |
| --- | --- |
| Pages | `/collections/<slug>/` and `/en/collections/<slug>/`; `/collections/<slug>/page/<n>/` for a later batch |
| Records | Collection records with `category: kitchens` (one on 21 December 2026: Scavolini Poetica, `status: review`), and their products, read through the listing tables |
| Pilot | Scavolini Poetica, `scavolini-poetica` |
| Specification | `docs/design/pages/KITCHEN_COLLECTION.md` |
| Approved | The design: merged by the owner within his brief for the seven v2 collection designs (D-180). The build: pull request #120, merged by the owner on 21 December 2026 (`2df8ff7`); locked on D-205 |

## 1. What to collect

For every later kitchen collection. Kitchens have no digest road yet: the records are hand-kept, from the maker's page
and its catalogue, and a reviewed research file where there is one.

### Facts

| The page shows | Record field | Where makers print it | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- |
| Name, maker | `name`, `brand` | The collection's page | yes | Not published |
| Summary, introduction | `summary`, `intro` | The collection's page | summary: yes | The introduction left out |
| Each composition | a product: `name`, `type` (the caption: «Composition with island», «Linear», «Corner», «U-shaped composition»), `media.card` | The page's gallery and its captions | – | A composition without a photograph shows the pending frame |
| A composition's legend | product `keyFacts` («Door material», «Worktop», «Carcass», …) and `features` | The catalogue's legend for each composition | – | Left out; never inferred from the photograph |
| A composition's doors | product `doors`: ids of the collection's `colours`, a glazed door apart from its solid twin | The legend | – | No door close-up lists it |
| Doors close up | `doorDetails[]`: name, the maker's words, the colours it stands for, its close-up | The maker's highlighted doors | – | Left out |
| Finishes | `colours[]` with `name`, `note` (the code), `group` (the door type) | The colour chart | – | Left out; a name without a printed code keeps no code |
| Example cabinets | `moduleExamples` | The catalogue's drawings | – | Left out |
| Files | `downloads[]` | The maker's downloads | – | Left out |

**The rule learned on Poetica.** A finish in the chart is a reference, not a valid combination: only a composition's
legend says which doors, worktop and carcass go together. A swatch the maker's page mislabels (SCAV 996 Pecan Oak shown
for Pecan Ash SCAV 1029) is never used for the other.

### Pictures

| Slot | What it must show | How many | Alternative text |
| --- | --- | --- | --- |
| A composition's `media.card` | The whole composition as the maker photographs it | One per composition | The layout and the visible fronts or bench |
| `doorDetails[].image` | The door's frame or glass close up | One per door | The frame or the glass |
| The collection's `media.*` | Rooms of the collection | One or more | The view and the room's feature |

### Never collected

Prices, stock, delivery times, discounts, ratings; a kitchen's overall size, its appliances, ordering codes, and any
combination the legends do not print.

## 2. How the page is laid out

One template draws every page of this family: the files of the data file's `layout.files`. A new collection never
brings a layout, a style or a script of its own.

| Order | Section | Shows when | On a phone | On a wide screen |
| --- | --- | --- | --- | --- |
| 1 | Trail | Always | One line, wrapping | One line |
| 2 | Opener | Always | Name, photograph, copy, counts, jump | Name and copy beside the photographs |
| 3 | Compositions | One or more | One column | Two across; a single match across the row |
| 4 | Doors and materials | Close-ups, finishes, cabinets or files | Close-ups two across | Four across |
| 5 | The request band | Always | The frame's | The frame's |

| What may differ between two pages | Decided by |
| --- | --- |
| The layout group, and its first choice | The layouts of the page's compositions: two or more, and all of them in the HTML |
| The door choices | `doorDetails` whose colours a composition's `doors` name |
| A later batch | More compositions than the batch (24) |

The header, the menu, the footer and the request band are the frame's.

## 3. How it is published and found

### Before a record is published

| The record holds | Why |
| --- | --- |
| `name`, `brand`, `summary` in both languages | The title, the description and the opener |
| `media.card` with its alt text in both languages | The opener and the social picture |

### What the page gives a search engine

| Output | Rule for this family | State |
| --- | --- | --- |
| Title | `seo.title`, else `{Name} · {Brand} · Αφοί Δελή` | built |
| Description | `seo.description`, else `summary` | built |
| Headings | H1 the name; H2 compositions, doors and materials, the band; H3 each composition and each door | built |
| Canonical and languages | Its address without a query; el, en, x-default | built |
| Indexing and the sitemap | `noindex` until production and `published` with no `flags`; the sitemap later | built; sitemap decided |
| Structured data | `CollectionPage` with an `ItemList` of the compositions, and `BreadcrumbList`; nothing sold | built |
| Links | The maker, the category, every composition's page | built |

### The questions the page answers

| Asked | Answered by | Field |
| --- | --- | --- |
| Which compositions have an island? | The headings and layout labels | product `type` |
| Which doors and worktop does a kitchen show? | Its legend | product `keyFacts` |
| Which other kitchens use this door? | The close-up's list | `doors`, `doorDetails` |
| How tall and deep are the cabinets? | The cabinets table | `moduleExamples` |

## 4. What loads when, and its budgets

### The data it reads

The collection's record, its maker's name from the brand term, one slice of the `kitchen-collection` listing tables
(the plugin's `inc/listing/families/kitchen-collection.php`), the band's showrooms. No product record.

### The first HTML, and what comes later

| In the first HTML | Fetched when asked |
| --- | --- |
| Everything the page shows for its batch | Nothing |

### When data is missing

| Missing | The page |
| --- | --- |
| A photograph, or its file fails | The pending frame, the name kept |
| A composition's legend | No list and no disclosure |
| A door's close-up | The pending frame; its name, words and compositions kept |
| The listing tables | The page with no compositions |
| Every composition | No compositions section, counts or jump |

### Caches

The page changes with the collection's and its compositions' records, the taxonomy and the site's words; each reaches
WordPress through `wp afd import`, which rebuilds the listing tables and empties the caches it knows. A saved item and the
filter's choice live in the browser.

### Budgets and tests

The `collection` page type's budgets: 300,000 bytes, 75,000 gzip, 3 record queries, 60 queries. Measured on the pilot:
96,818 B (15,988 gzip), 26 queries, 3 record reads in Greek; 88,198 B (14,146 gzip), 26 and 3 in English.

| Test | Holds |
| --- | --- |
| `tests/php/kitchen-collection.test.php` | The mapping: layouts, legend, doors, order, publication per language |
| `tests/wp/suites/kitchen-collection.mjs` | The pilot in both languages and a sparse record; the band's names; the budgets |
| `tests/content/kitchen-doors.test.ts` | `doors` and `doorDetails` name colours of the collection; Poetica's close-ups find their compositions |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- kitchen-collection --decision=D-NNN --note="what changed"`. The data file keeps the history.

## The interface rules (D-218, 23 December 2026)

The owner's interface rules (`docs/rules/design.md`) hold on this family. Where a line above says otherwise about words,
labels, counts or lines, this part wins.

The brand's logo under the name, the composition's facts as label and value. Removed: numbering, kickers, captions that repeat the name, the second button of a composition, coloured lines.
