# Lock: Product sheet, tile products

**Draft.** Started on 14 December 2026 with the page's specification (step 2 of `docs/page-workflow.md`). It is
completed and pinned straight after the build's pull request is merged (step 7). Until then nothing here binds a
later product.

This family draws the page of every product whose record's `category`, or else its collection's, is `tiles`, in Greek
and in English (D-041). It was designed on Florim SensiTerre's Modulo listello. Products of other categories are not
this family's: a tap product's sheet is designed anew (D-040).

| Item | Entry |
| --- | --- |
| Pages | `/products/<slug>/` and `/en/products/<slug>/` |
| Records | Product records whose `category`, or else their collection's, is `tiles` (551 today); their collection records for the trail, the colour order, the room photograph and the files link |
| Pilot | Florim SensiTerre, Modulo listello, `florim-sensiterre-modulo-listello` |
| Specification | `docs/design/pages/PRODUCT_SHEET.md` |
| Approved | The design: pull request #16, merged 14 December 2026 (D-040). The build: not yet |

## 1. What to collect

For every later tile product. A collector reads this before opening a maker's site. The data file lists the paths.

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| Name and maker | `name`, `brand` | The product's title on the maker's page | `products[].name` | – | Yes | Not published |
| Collection | `collection` | The page it is listed on | (the collection collected) | – | Yes | Not published |
| Type | `type` | The product's type line («Listel», «Step») | `products[].type` | `products.items`, the type's words in both languages | Yes | Not published |
| One sentence | `summary` | The product's own description | `products[].description` | – | No | Left out; `unknown` says so |
| Finishes and their codes | `finishes[]`, `formats[].codes` | The product's colour list with an article code each | `products[].finishes[].name`, `.code` | – | No | No chooser; the model once |
| A finish's surface | `finishes[].group` | The headings the finishes are printed under | `products[].finishGroups[].heading` | – | No | No surface under the name |
| Size and thickness | `formats[].format`, `.thickness` | The product's specs | `products[].specs[]` | `products.specs` | No | The column is left out |
| Surface and other key facts | `keyFacts[]` | The product's specs | `products[].specs[]` | `products.specs` | No | Left out |
| The article a room photograph shows | Collection `media.*.shown[].code`, `.ref` (D-029) | The maker's list of what each photograph shows | `collection.images[].shown[]`, `collection.articles[]` | `media.*.pictured` (the tile collection's lock) | No | No room section |

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| `gallery[]` with `finishes[].image` | Each finish's own front view, the whole piece | 3:2, contained with the 8% inset | Not set (open question 16 of `docs/STATE.md`) | One per finish | «{Name} {Colour}, {type}» |
| `gallery[]` not named by a finish | The product itself, where the maker has no picture per finish | The same | The same | One | Names the product, not a colour |
| `finishes[].swatch` | The colour, the maker's material picture | Square | The same | One per finish | Empty |

### Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| The collection's catalogue and technical sheet | Codes, sizes | Through the collection's page («Αρχεία συλλογής») |

### Never collected

Prices, stock, delivery times, discounts and ratings; a maker's own filters; a rating or use claimed for the decor
that the maker states for the floor tile only.

## 2. How the page is laid out

One template draws every page of this family. Its files, in the data file's `layout.files`:
`web/wp-content/themes/afoideli/inc/product-sheet.php` (the route, the model, the head, and what the request band names
for these pages), `web/wp-content/themes/afoideli/views/product-sheet.php` (the page's main element),
`web/wp-content/themes/afoideli/assets/css/product-sheet.css` (its sheet) and
`web/wp-content/themes/afoideli/assets/js/product-sheet.js` (its script). It reads the record with the tile
collection's helpers in `inc/tile-collection.php`, which are that lock's and are not changed here. The request band
(`views/enquiry-band.php`) is the frame's. A new product never brings a layout, a style or a script of its own.

### Sections

The order, the conditions and the phone layout are those of the specification, "Layout and information": breadcrumb;
title; the picture; colours and codes; facts; actions; in the room; the request band.

### What may differ between two pages of the family

| Difference | Decided by | Values |
| --- | --- | --- |
| A chooser, or the model once | `finishes[]` empty or not | Chooser, none |
| The picture | `finishes[].image`, `gallery[]`, `media.card` | The finish's, the product's own, the placeholder |
| A surface under each finish's name | `finishes[].group` | Shown, left out |
| The facts' columns and rows | `formats[]`, `keyFacts[]` | As the specification |
| The room section | The collection's `media.*.shown[]` naming this product's article | Shown, left out |
| A section or a link shown or left out | Its fields, as the specification says | Shown, left out |

**One slot (D-046):** `florim-sensiterre-modulo-listello`. Its four front views were reviewed by the designer, so its
picture is framed past the studio margin and drawn with the size guides, as the approved proposal draws it. No field
of the record says that a picture was reviewed; the owner decides whether one is added, and then this slot goes.

### Shared parts

The header, the menu, the footer and the request band are the frame's.

## 3. How it is published and found

### Before a record is published

| The record holds | Why |
| --- | --- |
| `name`, `brand`, `collection` | The h1, the title, the trail and the structured data |
| `type` in both languages | The credit line, the description and the structured data's category |
| `enquiry.types` | The page's action |

Proposed in the draft; settled with the lock.

### What the page gives a search engine

As the specification's "Search and publication". Built with the template (D-044); awaiting the owner.

| Output | Rule | State |
| --- | --- | --- |
| Title | `{Name} · {Collection} · {Brand} · Αφοί Δελή`, `seo.title` overrides | Built; pattern pending (open question 8) |
| Description | `summary`, else a line of what the page shows; `seo.description` overrides | Built; pattern pending |
| h1 and headings | The specification's outline | Built |
| Canonical and other language | Own address without a query; `hreflang` el, en, x-default | Built |
| Indexing and sitemap | `noindex` unless published at the production stage; published records in the sitemap, no query addresses | Built (robots); sitemap later |
| Structured data | `ItemPage` with a `Product`, `BreadcrumbList`, nothing sold | Built; parsed, no validator run |
| Pictures | `img` with size and alt text; the opening picture at once | Built |
| Links | Brand, category, collection, files, the room's articles | Built |
| `llms.txt` | The site's, later | Decided |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- product-sheet --decision=D-NNN --note="what changed"`. The data file keeps the history.
