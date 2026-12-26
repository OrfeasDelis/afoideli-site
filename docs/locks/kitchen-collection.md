# Lock: Kitchen collection page

This family draws the page of every collection whose record has `category: kitchens`, in Greek and in English: the model, its
variations by layout, its selected materials and the request band. It also holds what the kitchens' three pages share: a
kitchen's public name, their words and drawings, and the selected materials. Designed on Scavolini Poetica (#159, D-230).

| Item | Entry |
| --- | --- |
| Pages | `/collections/<slug>/` and `/en/collections/<slug>/`; `/collections/<slug>/page/<n>/` for a later batch |
| Records | Collection records with `category: kitchens` (one on 26 December 2026: Scavolini Poetica, `status: review`), and their products, read through the listing tables |
| Pilot | Scavolini Poetica, `scavolini-poetica` |
| Specification | `docs/design/pages/KITCHEN_COLLECTION.md` |
| Approved | First built as #120, locked on D-205. The page as it stands: the design of #159 and the owner's brief of 26 December 2026 (D-230) |

## 1. What to collect

For every later kitchen collection. Kitchens have no digest road yet: the records are hand-kept, from the maker's page
and its catalogue, and a reviewed research file where there is one.

### Facts

| The page shows | Record field | Where makers print it | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- |
| Name, maker | `name`, `brand` | The collection's page | yes | Not published |
| Introduction | `kitchen.intro`; the Kitchens page's paragraph, `kitchen.lead` | Afoi Deli writes both | summary: yes | The maker's `summary` |
| Designer | the key fact «Design» | The collection's page | – | Left out |
| Each variation | a product: `name` as the maker numbers it (never shown), `type` (the caption: «Composition with island», «Linear», «Corner», «U-shaped composition») | The page's gallery and its captions | – | A caption of none of the four: under «All» only, by its own words |
| Its two finishes | product `kitchen.palette` | The catalogue's legend for that kitchen (`keyFacts`, `features`), two names of it | – | The line left out; never inferred from the photograph |
| Selected materials | `doorDetails[]`: name, its short `label`, the colours it stands for, its close-up, in the maker's order | The maker's highlighted doors | – | Left out |
| Kept, not shown | `keyFacts`, `features`, `doors`, `colours[]`, `moduleExamples`, `downloads[]` | The legend, the colour chart, the drawings, the downloads | – | – |

**The rule learned on Poetica.** A finish in the chart is a reference, not a valid combination: only a kitchen's own legend says
which finishes go together. The selected materials are the model's, never a claim about one kitchen. A swatch the maker's page
mislabels (SCAV 996 Pecan Oak shown for Pecan Ash SCAV 1029) is never used for the other.

### Pictures

| Slot | What it must show | How many | Alternative text |
| --- | --- | --- | --- |
| A variation's `media.card` | The whole kitchen, uncropped, 1600 px wide or more: its page's points stand on it | One each | The model, the layout, the two finishes; never the number |
| `doorDetails[].image` | The door's frame or glass close up | One each | The material |
| `kitchen.image` | A room of the model, for the Kitchens page | One | The view |
| `media.card`, `media.hero` | Rooms of the model, for lists and the social picture | One each | The view |

### Never collected

Prices, stock, delivery times, discounts, ratings; a kitchen's overall size, its appliances, ordering codes, and any
combination the legends do not print.

## 2. How the page is laid out

One template draws every page of this family: the files of the data file's `layout.files`. A new collection never
brings a layout, a style or a script of its own.

| Order | Section | Shows when | On a phone | On a wide screen |
| --- | --- | --- | --- | --- |
| 1 | Trail | Always | One line, wrapping | One line |
| 2 | Introduction | Always | Maker, name, words, credit | Name beside the words |
| 3 | Variations | One or more | One a row | Two a row |
| 4 | Floor-plan invitation | The cards shown are an odd number | After the last | The empty place beside the last |
| 5 | Selected materials | One or more | Two a row | Four a row |
| 6 | The request band | Always | The frame's | The frame's |

| What may differ between two pages | Decided by |
| --- | --- |
| The layout group | The layouts of the variations: two or more |
| Whether a choice hides cards or opens a page | The batch (24) |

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
| Description | `seo.description`, else `kitchen.intro`, else `summary` | built |
| Headings | H1 the name; H2 variations, selected materials, the band; H3 each variation and each material | built |
| Canonical and languages | Its address without a query; el, en, x-default | built |
| Indexing and the sitemap | `noindex` until production and `published` with no `flags`; the sitemap later | built; sitemap decided |
| Structured data | `CollectionPage` with an `ItemList` of the variations by their whole names, and `BreadcrumbList`; nothing sold | built |
| Links | The maker, the category, every variation's page | built |

### The questions the page answers

| Asked | Answered by | Field |
| --- | --- | --- |
| Which Poetica kitchens have an island? | The layout on each card, and the filter | product `type` |
| Which finishes go together? | The two on each card | `kitchen.palette` |
| What is the model made of? | The selected materials | `doorDetails` |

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
| The two finishes | The layout alone |
| A close-up, or its rights | That material left out; with none, the section and its jump |
| The listing tables | The page with no variations |

### Caches

The page changes with the collection's and its compositions' records, the taxonomy and the site's words; each reaches
WordPress through `wp afd import`, which rebuilds the listing tables and empties the caches it knows. A saved item and the
filter's choice live in the browser.

### Budgets and tests

The `collection` page type's budgets: 300,000 bytes, 75,000 gzip, 3 record queries, 60 queries. Measured on the pilot by the suite on 26 December 2026 (MariaDB,
stage review): Greek 61,319 bytes, 10,367 gzip; English 57,636 and 9,218; 25 queries, 3 of them records (its own and the two showrooms').
In a visitor's network or on the server: not measured.

| Test | Holds |
| --- | --- |
| `tests/php/kitchen-collection.test.php`, `tests/php/kitchens.test.php` | The mapping; a kitchen's public name, and no other product's touched |
| `tests/wp/suites/kitchen-collection.mjs` | The pilot against the owner's matrix, in both languages; no numbered name on any page, answer or board; a sparse and a long model; the band's names; the budgets |
| `tests/content/kitchen-doors.test.ts` | `doors`, `doorDetails`, the finishes and the points say what the legend says |
| `tests/browser/kitchens.mjs` | The filter, Back, the other language, the saved list, a request |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- kitchen-collection --decision=D-NNN --note="what changed"`. The data file keeps the history.
