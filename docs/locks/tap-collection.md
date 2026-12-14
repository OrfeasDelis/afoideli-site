# Lock: Tap collection page

**Draft.** Written with the build (pull request "Tap collection page: built from GPT's design for every tap
collection"). It is completed and pinned in its own pull request after the owner merges the build (step 7 of
`docs/page-workflow.md`); until then nothing here binds.

This family draws the page of every collection whose record has `category: taps`, in Greek and in English, with its
products as the models. It was designed and built on Fantini Nostromo.

| Item | Entry |
| --- | --- |
| Pages | `/collections/<slug>/` and `/en/collections/<slug>/` |
| Records | Collection records with `category: taps` (6 on 14 December 2026), and the product records whose `collection` is one of them, as its models |
| Pilot | Fantini Nostromo, `fantini-nostromo` |
| Specification | `docs/design/pages/TAP_COLLECTION.md` |
| Approved | The design: pull request #17, merged on the owner's instruction on 14 December 2026 (D-040). The build: not yet |

## 1. What to collect

For every later tap collection. The data file lists the paths: "The collector writes" is a path of
`data/collected.json` (`collected:`), "The sidecar decides" a path of `data/site.json` (`sidecar:`) or of the brand's
`brand.json` (`brand:`). No tap collection has been digested yet: the six records were kept by hand (their `unknown`
lists say so), so a collector for taps follows `scraping/README.md` and this table.

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| Name and maker | `name`, `brand` | The series page's title | `collection.name` | `brand:name` | Yes | Not published |
| The trail | `category` | – | – | `category` (`taps`) | The schema requires it | – |
| One sentence | `summary` | The series introduction | `collection.intro[]`, `collection.features[]` | `copy.summary`, both languages | Yes | Not published |
| Fact lines | `facts[]` | The series pages, the technical manual | – | `facts`, both languages | No | The section «Στοιχεία και αρχεία» keeps only its files, or is left out |
| Finishes | `colours[].id`, `.name`, `.swatch` | The finishes list, the maker's finish samples | `collection.colours[].name`, `.swatch` | – | No | The finishes section is left out; a finish without a sample shows the dot grid |
| Files | `downloads[]` | The downloads page | `collection.documents[].title` | `downloads[].label` | No | Left out |

The models are product records. Each model shows, from its product record: `name`, `slug`, `type` (both languages, the
English as the maker prints it: the finder reads «mixer» and «spout» in it), `use[]`, `media.card`, `finishes[]` (`id`,
`name`, `note`, `image`), `gallery[]` (to tell which finish its picture shows), `scope.included` («External piece: …»,
«Built-in piece: …»), and the key facts «Mounting», «Spout projection», «Spout length», «Waste» and «Designer»,
labelled in both languages. What to collect for a product is the product sheet's lock for taps, which is not designed
yet (D-040). A model's finish code is printed as the maker prints it; a finish is listed for a model only where the
maker lists it for that model.

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| `media.card` | A close view of a fitting of the series | The opener's track: 3:2 on a phone, 1:1 from 761 px, 3:2 from 1051 px | Not settled (the owner's, as open question 16 for tiles) | One | The scene and the fitting, never a finish the source does not name |
| `media.hero` | The series in a room | The same track | Not settled | One | The same |
| `media.portraits`, `.wide`, `.gallery[]` | Further room photographs | The same track, in that order | Not settled | Any | The same |
| A product's `media.card` | The model alone on a light ground | 1:1, contained, multiplied onto the ground | Not settled | One per model | The model, its type and its finish |

### Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| Catalogue, technical manual | The facts and the finishes | On request, as `downloads[]` with `status: request`, or for download where the file is held |

### Never collected

Prices, stock, delivery times, discounts and ratings; a maker's own filters (collections, designers, «new»); spare-part
lists as page content.

## 2. How the page is laid out

One template draws every page of this family: `inc/tap-collection.php`, `views/tap-collection.php`,
`assets/css/tap-collection.css` and `assets/js/tap-collection.js`. A new collection never brings a layout, a style or a
script of its own.

### Sections

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |
| 1 | Trail | Always | – | The theme's shorter trail | Full |
| 2 | Photographs | Always (the dot grid without one) | – | Above the introduction | Beside it, 7 to 5 |
| 3 | Introduction, finishes, actions | Always; finishes with `colours` | Finishes left out with their link | Six finishes across | Twelve across |
| 4 | Page links | Two or more sections | Left out | Sticky row | Sticky row |
| 5 | Models, finder | At least one model | Left out with its link and the primary action | Two cards across, selects two to a row | Four across, selects in one row |
| 6 | Details and files | Facts, a technical table or a file | Left out with its link | Stacked | Beside the showrooms |
| 7 | Showrooms | Always | – | – | – |
| 8 | Request band | Always | – | – | – |

### Frames and grids

| Element | Frame or grid | Token or rule of `docs/rules/design.md` |
| --- | --- | --- |
| Photographs | `--aspect-editorial`, `--aspect-model-card` from 761 px | Imagery |
| Finish swatch | Round, `--aspect-swatch`, contained | "the collection pages by family have round finish swatches" |
| Model card | `ad-card--model`, 1:1 contained | Catalogue grids: model cards two, and four from 1051 px |
| A group of one or two | Half wide from 1051 px | "groups of one or two side by side" |

### What may differ between two pages of the family

| Difference | Decided by | Values |
| --- | --- | --- |
| Which finishes can be chosen | Whether a model lists a finish | Chosen, or a list of names |
| The finish marks | The models' codes | A mark where every code of that finish is in three parts with one middle |
| The groups | Products' `use` | Νιπτήρας, Μπιντέ, Μπανιέρα, Ντους, Κουζίνα, Άλλα είδη |
| The filters | The values the models hold | Each shown with two values or more |

No template tests a record's id, its slug or its brand.

### Shared parts

The header, the menu, the footer, the request band (`views/enquiry-band.php`) and the cards are the frame's. The family
calls the tile collection's helpers in `inc/tile-collection.php` (locked) and changes none of them.

## 3. How it is published and found

### The road

The same for every family (`docs/runbook.md`, "Changing the catalogue"). This family adds nothing.

### Before a record is published

| The record holds | Why |
| --- | --- |
| `name`, `brand` | The `h1`, the title, the trail, the structured data |
| `summary.el`, `summary.en` | The sentence and the description |
| `media.card.src`, `.alt.el`, `.alt.en` | The opening photograph, its alt text, the social picture where there is no hero |

### What the page gives a search engine

| Output | Rule for this family | Built from | State |
| --- | --- | --- | --- |
| Title | `{Name} · {Brand} · Αφοί Δελή` / `· Afoi Deli`; `seo.title` overrides | `name`, brand `name`, `seo.title` | Built and verified on all six |
| Description | `summary`, then the first fact where it is a sentence; `seo.description` overrides | `summary`, `facts[0]` | Built and verified |
| The one h1 and the headings under it | The specification's outline | – | Verified on all six, both languages |
| Canonical address and the page's other language | Own address without a query; `el`, `en`, `x-default` | `slug` | Verified |
| Indexing and the sitemap | `noindex` unless the stage is production and the record published without `flags`; sitemap later | `status`, `flags` | `noindex` verified on staging; sitemap decided |
| Structured data | `CollectionPage`, `BreadcrumbList`, `ItemList` of the models; nothing sold | The records | Built; parsed; no validator |
| Pictures | `img` with `width`, `height`, alt; first eager, others lazy | `media`, product `media.card` | Verified |
| Links to the page and from it | Brand, category, every model's page | `brand`, `category`, products | Verified on all six |
| `llms.txt` | The site's, later | – | Decided |

### The questions the page answers

As the specification's "Search and publication".

### After it is live

The page at 390 and 1440 px in both languages; its title and description; its structured data in a validator; its place
in the sitemap.

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- tap-collection --decision=D-NNN --note="what changed"`. The data file keeps the history.
