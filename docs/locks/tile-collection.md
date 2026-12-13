# Lock: Tile collection page

**Draft.** Started on 13 December 2026 with the page's specification (step 2 of `docs/page-workflow.md`). It is
completed and pinned straight after the build's pull request is merged (step 7). Until then nothing here binds a
later collection.

This family draws the page of every collection whose record has `category: tiles`, in Greek and in English. It was
designed on Florim SensiTerre.

| Item | Entry |
| --- | --- |
| Pages | `/collections/<slug>/` and `/en/collections/<slug>/` |
| Records | Collection records with `category: tiles` (148 today), and the product records whose `collection` is one of them, for their cards |
| Pilot | Florim SensiTerre, `florim-sensiterre` |
| Specification | `docs/design/pages/TILE_COLLECTION.md` |
| Approved | The design: pull request #10, merged 13 December 2026, "I'd go with gpt's approach. So go with that" (D-027). The build: not yet |

## 1. What to collect

For every later tile collection. A collector reads this before opening a maker's site. The data file lists the paths.

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| Name and maker | `name`, `brand` | The collection page's title | `collection.name` | `name` only to drop a collector's remark | Yes | Not published |
| One sentence | `summary` | The introduction | `collection.intro[]`, `collection.features[]` | `copy.summary`, both languages | Yes | Not published |
| Introduction | `intro` | The introduction | `collection.intro[]` | `copy.intro` | No (the schema requires it; this page does not show it) | – |
| Designer and other key facts | `keyFacts[]` | «Design:», the catalogue | `collection.designer` | `keyFacts` | No | Left out |
| Thickness | `thickness[]` | The size table | `collection.sizes[].thickness` | – | No | Left out |
| Uses | `applications[]` | The catalogue's surfaces table, captions | `collection.applications[]` | `applications[].as` | No | Left out |
| Colours | `colours[]` | The colour cards | `collection.colours[].name`, `.swatch` | `optionImages` with proof | No | The palette is left out |
| Base colour of each colour | `colours[].base` | The headings the colour cards stand under | `collection.colours[].group` | `bases` with proof | No | The palette is not grouped |
| The article a photograph shows | `media.*.shown[].code`, `.ref` | The maker's list of what each photograph shows, by article title | `collection.images[].shown[]`, `collection.articles[]` | `media.*.pictured` with proof | No | A caption of printed text, or none; the page opens on the first code |
| Texture of each colour | `colours[].texture` | The catalogue's list of surfaces or textures | `collection.features[]` and wherever the name is printed | `textures`: each name, its colours, the proof | No | The tables are not split by texture. Never read out of a colour's name |
| Surfaces | `surfaces[]` | The size table | `collection.surfaces[].name` | `surfaces[].id` | No | One group without a heading |
| Sizes, thicknesses, codes | `formats` | The size and code tables | `collection.sizes[]` | `withheld` for a disputed code | No | The tables are left out |
| Technical results | `technical` | The technical sheet | `collection.technical[]` | `technical` | No | Left out |
| Files | `downloads[]` | The documents of the page | `collection.documents[]` | `downloads[].label` | No | Left out |

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| `media.hero` | A room with the collection, the maker's opening photograph | The room gallery | To be set with the template | 1 | A sentence by someone who has seen it, naming the tile only where the maker's list does |
| `media.card` | A room or the material | The room gallery, the listings | The same | 1 | The same |
| `media.gallery[]` | Every further room photograph the maker publishes (D-023) | The room gallery | The same | All | The same |
| `media.*.shown[]` | What a room photograph shows, from the maker's own list for it: each entry as printed, the article's code where exactly one article carries the title, no role unless the source prints one (D-029) | The caption under the photographs; the first selection | – | Every entry | – |
| `colours[].swatch` | The colour, as the maker's own material picture | Slab, round swatch, material picture | The same | One per colour | Empty in the palette; «base · texture» as the material picture |

### Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| Catalogue | Codes, textures, uses | On request, until files are served |
| Technical sheet | The technical table | On request |
| Certificates, declarations | Sources only | No |

### Never collected

Prices, stock, delivery times, discounts and ratings; a maker's own filters; awards.

## 2. How the page is laid out

One template draws every page of this family. Its files, in the data file's `layout.files`:
`web/wp-content/themes/afoideli/inc/tile-collection.php` (the route, the model, the head, and what the request band
names for these pages), `web/wp-content/themes/afoideli/views/tile-collection.php` (the page's main element),
`web/wp-content/themes/afoideli/assets/css/tile-collection.css` (its sheet) and
`web/wp-content/themes/afoideli/assets/js/tile-collection.js` (its script: the photographs, the colours, the tables,
the selection, the requests). The request band
(`views/enquiry-band.php`) is the frame's and not in this lock. A new collection never brings a layout, a style or a script of its own.

### Sections

The order, the conditions and the phone layout are those of the specification, "Layout and information": breadcrumb;
opener (room gallery and introduction); page links; colours and textures; sizes and codes; decors and special pieces;
technical data and files; showrooms; the request band.

### What may differ between two pages of the family

| Difference | Decided by | Values |
| --- | --- | --- |
| The palette grouped by base colour, the tables split by texture | Every colour has `base` and `texture` | Grouped, or flat |
| Surface groups in the tables | `surfaces[]` empty or not | Groups, or one group without a heading |
| A section shown or left out | Its fields, as the specification says | Shown, left out |

No slot: no record is drawn differently by its name.

### Shared parts

The header, the menu, the footer, the request band, the showrooms block and the cards are the frame's.

## 3. How it is published and found

### Before a record is published

| The record holds | Why |
| --- | --- |
| `name`, `brand` | The h1, the title and the structured data |
| `summary` in both languages | The opener's sentence and the description |
| `media.card` with its file and alt text in both languages | The listings and the social picture |
| `enquiry.types` | The page's actions |

Proposed in the draft; settled with the template.

### What the page gives a search engine

As the specification's "Search and publication". The template's first part built the title, description, canonical, other language, robots, social picture and structured data (D-031); they await the owner.

| Output | Rule | State |
| --- | --- | --- |
| Title | `{Name} · {Brand} · Αφοί Δελή`, `seo.title` overrides | Built; pattern pending (open question 8) |
| Description | `summary` and the first fact, `seo.description` overrides | Built; pattern pending |
| h1 and headings | The specification's outline | Decided |
| Canonical and other language | Own address without a query; `hreflang` el, en, x-default | Decided |
| Indexing and sitemap | `noindex` unless published at the production stage; published records in the sitemap, no query addresses | Decided |
| Structured data | `CollectionPage` and `BreadcrumbList`, nothing sold | Built; parsed, no validator run |
| Pictures | `img` with size and alt text; first loaded at once | Decided |
| Links | Brand, category, sub-category, every product | Decided |
| `llms.txt` | The site's, later | Decided |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- tile-collection --decision=D-NNN --note="what changed"`. The data file keeps the history.
