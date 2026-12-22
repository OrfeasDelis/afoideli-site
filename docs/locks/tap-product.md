# Lock: Tap product page

This family draws the page of every product whose record has `category: taps` (or, without a category of its own, whose
collection has), in Greek and in English (D-074). It was designed and built on Fantini Nostromo 5002E013B+4400M111A.

| Item | Entry |
| --- | --- |
| Pages | `/products/<slug>/` and `/en/products/<slug>/` |
| Records | Product records with `category: taps`: 256 on 15 December 2026 (Fantini 42, Fima 88, Treemme 12, Zucchetti 114; 225 in the six tap collections, 31 in none), all `status: review` |
| Pilot | `fantini-nostromo-5002e013b-4400m111a` |
| Specification | `docs/design/pages/TAP_PRODUCT.md` |
| Approved | The design: GPT's proposal, pull request #32, merged by the owner on 14 December 2026 at 23:20 Athens time; his words, "Ok faucet product build is merged", then "Yes" to its build (D-073). The build: pull request #33, merged by the owner on 15 December 2026 at 08:30 Athens time, merge commit `2797b99`; his words, "ok, merged as well!" (D-090) |

**What rests on his merge, not on his words.** Pull request #33 left these to him under "What you still decide", and
he merged it without answering them. His merge approved the page as built, and each stays his to change, by a new
decision and a new pin of this lock: the two Greek terms GPT suggested and the build did not apply («Μηχανισμός
ανάμειξης», «Βαλβίδα νιπτήρα»); the reach of his three terms (D-074); a specification line that is only a code;
Treemme's and Fima's thin records; the build's choices D-076 to D-089; and what a record must hold to be published.
The pilot's ten finish photographs wait for his computer (D-075).

## 1. What to collect

For every later tap collection's products. A collector reads this before opening a maker's site, beside the tap
collection's lock (`docs/locks/tap-collection.md`), whose "Facts of the models" this extends. "The collector writes" is
a path of `data/collected.json` (`collected:`), "The sidecar decides" a path of `data/site.json` (`sidecar:`), "A spec
field" a field of `taps` in `scraping/schemas/categories.json` (`specs:`).

### The finish collection rule

The owner's rule (D-073, point 5): "We also need a rule to collect all configurations of finishes for the taps when we
scrape collections." It is a step of collecting every tap collection (`scraping/README.md`, "Collecting a tap
collection: every finish configuration"), for every maker.

1. **Find the actual choices.** Visit every model, each projection, mounting and handle variant included. Follow every
   finish link, selector, configurator state and linked product sheet; check the dependent selectors again after each
   choice. For a mixed finish, keep which finish belongs to which part, in order. Collect only the combinations the
   maker offers: never give a model the collection's whole palette, never multiply two lists of options.
2. **Capture each configuration once**, with: the model, the printed finish name and code of each part, the full
   article number, the external and the built-in references, what is included and what is ordered separately, the
   swatch, and **the photograph of that exact fitting**. Keep the variant's address (or the document and page), the day
   it was read, and the evidence that ties the photograph to the finish. For a configurator that keeps one address,
   keep the chosen values with the evidence. Remove repeated links without merging distinct configurations.
3. **Tie the photograph to its finish.** The facts go to `products[].finishes[]`, the photograph to `products[].images[]`
   of the collected file; the sidecar records `{ finish, image, proof }` in `products.items.*.finishImages[]`. After the
   digest, each `finishes[].image` must point at the right `gallery[]` picture. A swatch, another projection or another
   finish's photograph never stands in for the tap. A missing fact goes to `unknown`, a conflict to `flags`, an
   unproven picture stays untied; a documented finish without its photograph stays a finish.
4. **Check the coverage on every run.** Compare the maker's configuration identifiers, source by source, with what was
   collected and what the records hold, then with the previous run. Report, per model, the choices missing, extra,
   repeated, changed or in conflict, the codes and photographs missing, and the picture links that are broken or point
   at the wrong finish. The collection stays marked incomplete until every choice is accounted for and every gap is
   resolved or written down. A request that failed is no evidence that a finish was discontinued.

**Acceptance example.** For the 20 cm Nostromo E013B with its plate, all eleven finishes must have their own reference
and a verified photograph; choosing P6 must show Matt British Gold PVD, external reference 50 P6 E013B and built-in part
4400M111A. One Chrome photograph and eleven swatches fail the check. Today the records hold 434 model-and-finish pairs
for the 42 Nostromo models, 42 with a photograph; the pilot's ten others wait for the owner's computer (D-075;
the specification, "The pilot's ten finish photographs").

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| Name, maker | `name`, `brand` | The product page's title, its code | `products[].name`, `.code` | `brand:name` | Yes | Not published |
| Collection | `collection` | The series | (the collection itself) | – | No | The `h1` is the product's name; no collection link, no room |
| Type | `type.el`, `type.en` | The product page's type line | `products[].type` | `products.typeLines`, `products.items.*.type`, the glossary's Greek | Yes | Not published |
| Arrangement and features | `features[]` | The product's printed attributes («with plate», «Integrated aerator») | `products[].features[]` | `products.features`, the glossary's Greek | No | No arrangement: no row label; nothing in the specifications |
| Designer, mounting, projection, waste, handle, cartridge, flow restrictor, connections, code | `keyFacts[]` | The product page's and the data sheet's labelled specs | `products[].specs[].label`, `.value` | `products.specs` | No | Each left out; no projection: no row, no links, no variations |
| Finishes and references | `finishes[].id`, `.name`, `.note`, `.swatch`, `.status` | The product's finish list, an article code each | `products[].finishes[].name`, `.code`; the collection's finish swatches | `optionNames` | No | No chooser, no comparison; the product's own reference |
| A finish's own photograph | `finishes[].image` → `gallery[]` | The variant's own picture | `products[].images[].file` | `products.items.*.finishImages[]` (`finish`, `image`, `proof`) | No | The product's own picture, else the placeholder; never another finish's |
| Articles sold separately | `finishes[].separate`, `.group` | «To have a different handle order separately article …» | `products[].finishGroups[].heading`, `.finishes[]` | `products.finishGroups.headings` | No | Left out |
| Parts | `scope.included`, `scope.separate` | «Built-in part to be ordered separately», the external and built-in codes | `products[].separate[].text` | `products.separate` | No | The external reference alone; never assumed |
| Flow table | `technical` | The data sheet's flow-rate table | `products[].technical[]` | `products.technical` | No | Left out |
| Files | `downloads[]` | The product's downloads | `products[].documents[].title` | – | No | Left out |
| Picture | `media.card` | The product's main picture | `products[].images[].file` | `products.imageMode`, `products.items.*.alts` | Yes | Not published |

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| `media.card` | The whole fitting on a plain ground | Contained, 8% inset | 800 px | One | Names the model, its type and the finish shown |
| `gallery[]` with `finishes[].image` | The same fitting in each finish, one picture per finish | Contained, 8% inset, the same for every finish | 800 px | One per finish the maker offers | As the card, with that finish |
| Swatch | The maker's finish sample | Round disc | 300 px | One per finish | Empty (the name is beside it) |
| The room | The collection's `media.hero` | Editorial 3:2, covered | 1600 px | One | The collection's own (the collection's lock) |

### Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| Technical drawing, assembly instructions (external and built-in), product details, spare parts sheet, CAD 2D and 3D | The files | On request, by one or several in one request |
| The product data sheet | The flow table, the key facts | Its facts only |

### Never collected

Prices, stock, delivery times, discounts and ratings; a maker's own filters; anything the page has no place for: spout
height and a finish's base metal stay off the page unless the maker prints them for that product (the proposal's notes).

## 2. How the page is laid out

**Uses and finish names (D-212).** Each finish has its name under its disc, in the maker's own words in both languages, in place of the code's middle part. The discs stand in
even columns, four on a phone. It governs any differences below.

**Product choices (D-125).** Show the finish and applicable references with the product. Keep the action row free of a second readout.
Carry the selected model, finish and codes into the enquiry without visible “About” chips.

**Catalogue update (D-124).** Keep the documented measurement, finish and applicable codes visible. Place
secondary technical facts under an accessible disclosure. Distinguish a general model picture from an exact
finish picture in the caption and enlarged view. Link to the current finish and include it once in the saved
item and enquiry. The shared rules in `docs/design/pages/FRAME.md` and this update govern any
differences below.

**Visibility update (D-123).** Keep the selected finish and the external and built-in codes visible in the product
details when both apply. Apply the shared action hierarchy. The list identifies the chosen finish and links back
to that choice. The shared rules in `docs/design/pages/FRAME.md` and this update govern any differences below.

**Interaction update (D-122).** On phones put Save and the request link in the frame's action row. Show the selected finish with the external
reference and, where recorded, the built-in reference. A new choice refreshes these together. Copy and files
stay with the product details.

One template draws every page of this family: `inc/tap-product.php`, `views/tap-product.php`,
`assets/css/tap-product.css`, `assets/js/tap-product.js`. A new tap collection never brings a layout, a style or a script
of its own.

### Sections

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |
| 1 | Path and page links | Always | – | Collapsed trail; no page links | Trail and the two page links |
| 2 | Photograph | Always | The placeholder | 3:2 frame over the panel | 6.5 / 5.5 beside the panel |
| 3 | Identity | Always | – | The type breaks under the name | – |
| 4 | Projection | A key fact «Spout projection» | Left out | Three touch targets | – |
| 5 | Finish | One or more finishes | Left out | Six discs a row | Eleven a row |
| 6 | Parts and actions | Always | – | Two references side by side | – |
| 7 | Specifications | A fact, a feature or a table | Left out | The table scrolls, first column pinned | Beside the files |
| 8 | Files | A file | Left out | One list | Beside the specifications |
| 9 | Variations | A certain table, a collection page or a room | Left out | Table, link, then the room | Room left, table right |
| 10 | Request band | Always | – | The theme's | The theme's |

### Frames and grids

| Element | Frame or grid | Token or rule of `docs/rules/design.md` |
| --- | --- | --- |
| Product picture | `aspect-editorial` on a phone; the column's height from 761 px; contained with 8% inset | Imagery: isolated products contained, never cropped |
| Finish discs | Round, `size-swatch-lg` | The collection pages by family have round finish swatches |
| Comparison panes | `aspect-swatch`, contained | Imagery |
| Room | `aspect-editorial`, covered | Imagery |

### What may differ between two pages of the family

| Difference | Decided by | Values |
| --- | --- | --- |
| The title | `collection` | The collection's name, else the product's |
| Projection row, links and variations | key facts, siblings | None, a value alone, a line, a table (D-079) |
| Finish chooser, comparison | `finishes[]` | None; one; two or more |
| Picture per finish | `finishes[].image` | Own photograph, product's own picture, placeholder |
| Marks | `finishes[].note` | Shown where every reference has three parts with distinct middles |
| Parts | `scope.included`, `scope.separate`, `finishes[].separate` | Pair, single reference, lines, articles |

No template tests a record's id, its slug or its brand. This family has no slot.

### Shared parts

The header, the menu, the footer, the request band and the saved list are the frame's. This lock does not restate them.

## 3. How it is published and found

### The road

The same for every family. This family adds: a hand-kept product's finish photographs go into its record with
`node scripts/finish-photos.ts <product id> <folder>` (the specification), then `npm run media:manifest`, the check and
the upload.

### Before a record is published

| The record holds | Why |
| --- | --- |
| `name`, `brand` | The identity and the title |
| `type.el`, `type.en` | The identity, the description, the structured data |
| `media.card.src`, `.alt.el`, `.alt.en` | The picture a visitor and a search engine see |

### What the page gives a search engine

| Output | Rule for this family | Built from | State |
| --- | --- | --- | --- |
| Title | `{Name} · {Collection} · {Brand} · Αφοί Δελή` (`· Afoi Deli`); `seo.title` overrides it | `name`, collection, brand | Built; approved as built (D-083, D-090), his to change |
| Description | `summary`; else «{Name} · {Type} · {Collection} · {Brand}. {Projection}. Φινιρίσματα: …»; `seo.description` overrides it | `summary`, `type`, key facts, `finishes[]` | Built; approved as built (D-083, D-090), his to change |
| The one h1 and the headings | The specification's outline | – | Built and verified |
| Canonical address and the page's other language | Own address without a query; `el`, `en`, `x-default` | – | Built and verified |
| Indexing and the sitemap | `noindex` unless stage production and `published` without `flags`; the sitemap later | `status`, `flags` | Built and verified on staging; sitemap decided |
| Structured data | `ItemPage`, `Product` (no offer, price, availability, rating, GTIN, finish code), `BreadcrumbList` | – | Built; parsed on 512 pages; no validator |
| Pictures | `img` with `width`, `height`, alt; the main one first | `gallery[]`, `media.card` | Built and verified |
| Links to the page and from it | The collection's models, the taps category; from it the brand, category, collection, siblings | – | Built and verified |
| `llms.txt` | The site's, later | – | Decided |

### The questions the page answers

| A visitor or an answer engine asks | Answered by | From the field | When the field is empty |
| --- | --- | --- | --- |
| Which tap, maker and designer? | Path, identity | `name`, `type`, `features`, `brand`, `collection`, key facts | The name; no credit |
| Is the chosen finish pictured? | The picture and its caption | `finishes[].image` | The product's own picture without the caption, else the placeholder |
| How far does it project? | Projection row | key fact «Spout projection» | Left out |
| Which finish and part codes do I need? | Palette, parts | `finishes[].note`, `scope.included` | The product's own reference |
| Waste, inlets, flow? | Specifications | key facts, `features`, `technical` | Left out |
| What can I request? | Files, band | `downloads[]` | Left out |

### After it is live

For each new tap collection: a product of it at 390 and 1440 px in both languages, every finish clicked; its title and
description; its structured data in a validator; the coverage report of the finish collection rule.

## 4. What loads when, and its budgets

Declared on D-115, as the page stood when it was built: this family predates the rules of `docs/rules/performance.md`
(D-103) and is in its "Older pages to follow up". Bounding what it reads is that follow-up, by the owner's decision in a
pull request of its own; D-115 changed no page.

### The data it reads

At a request: the product's record (one read), its collection's and its maker's records, each product of its collection in the page's language for its other versions (its post, then its record: the collection's size bounds them), the category's name from its term, and the band's two showrooms.

### The first HTML, and what comes later

| In the first HTML | Fetched when asked |
| --- | --- |
| The head; the trail and heading; the finish chosen and its photograph; every finish with its code; the facts; the parts; the files; the other versions; the band | Nothing: the finish chosen, the comparison and the request are the page's own script on what the HTML holds |

### When data is missing

| Missing | The page |
| --- | --- |
| A finish's photograph | The product's own picture that no finish names, else the theme's «Εικόνα σε αναμονή» |
| Facts, parts, files, other versions | Left out |
| A finish the record does not hold | The opening finish, with the notice |
| The plugin inactive | The address falls back to what served it before |

### Caches

The page depends on the address's finish (`fin`) only for its opening state; its canonical address is one. The import empties the object cache. Nothing personal enters the page.

### Pictures (D-121)

Every picture of the store is printed with `srcset` (its widths of `inc/pictures.json` and itself) and the `sizes` of
its slot, by the base's `afoideli_family_srcset_attrs()`; `src`, `width`, `height`, `alt`, the frames and the crops are
as before. The first picture loads at once (`fetchpriority="high"`, its `sizes` without `auto`); every other is lazy,
its `sizes` led by `auto`. A swatch named by its path alone, whose width the record does not give, asks for the widths
every picture has (320 and 640) and the picture itself. The `sizes` below are written in `afoideli_tpr_sizes()` (`inc/tap-product.php`); the widths drawn were
measured in Chrome at 390, 768 and 1440 px on `/products/zucchetti-veloce-zve5804/` on 18 December 2026 (a sweep from 320 to 1920 px holds every
`sizes` within 2% under and 2% over what is drawn, but a fixed small size, which is a ceiling).

| Slot | Drawn at 390 / 768 / 1440 px | `sizes` |
| --- | --- | --- |
| The product (`.tp-product`); the head's preload | 297 / 294 / 590 | `(max-width: 760px) calc(82vw - 23px), (max-width: 1050px) calc(38.1vw + 2px), (max-width: 1555px) calc(41.1vw - 1px), 637px` |
| A finish's disc (`.tp-disc`), a swatch | 47 / 47 / 46 | `64px` |
| A shape of the table (`.tp-shape`) | not shown on this page | `96px` |
| The collection's room (`.tp-room`) | 354 / 349 / 756 | `(max-width: 760px) calc(100vw - 36px), (max-width: 1050px) 45.6vw, (max-width: 1555px) calc(52.5vw + 1px), 817px` |

A finish's photograph carries `data-photo-srcset`, the product's own `data-general-srcset`, and the frame `.tp-product` its slot's `data-sizes`; the script sets them with the picture. The comparison's swatches, which the script draws, show the swatch itself, as before.

**Finish selection (D-126).** The main product image uses the candidates for the selected finish, or the general photograph and its own candidates when needed. The enlarged view and comparison use full files without a candidate list.

### Budgets and tests

The page type's budgets (`config/budgets.json`, `product`): 300,000 B of HTML, 75,000 B gzip, 4 queries that read a record, 60 queries. Measured on 18 December 2026 with
`scripts/perf/measure.mjs` on the test site, the catalogue of that day:

| Page | Measured |
| --- | --- |
| `/products/zucchetti-veloce-zve5804/` | 64,846 B, 10,161 B gzip, 22 queries, 5 that read a record |
| `/products/treemme-aurelia-it-rtbr-364-cc/` | 30,278 B, 7,419 B gzip, 22 queries, 5 that read a record |

Where a number is over its budget, the page is as it was built; it is the follow-up named above, not a new exception.

| Test | Holds |
| --- | --- |
| `tests/wp/corpus.mjs` | Every page of the family, in both languages and with the queries its address accepts, against a capture: a change that must not change a page is proved by it (D-115) |
| `tests/content/integrity.test.ts` | The records the page reads hold their references |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- tap-product --decision=D-NNN --note="what changed"`. The data file keeps the history.

## The interface rules (D-218, 23 December 2026)

The owner's interface rules (`docs/rules/design.md`) hold on this family. Where a line above says otherwise about words,
labels, counts or lines, this part wins.

Two codes, two labels, one filled button. Removed: the copy buttons, the disclaimer lines, the empty «Προβολή στομίου» row that D-216 let through.
