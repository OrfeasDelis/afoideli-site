# Lock: sanitary product page

The page of each product of the category `sanitary`: the photograph and the installation together, the facts, the
maker's round samples by part, the files on request and the pieces that go with it. Designed by GPT on Ceramica Cielo's
Itaca wall-hung WC and Itaca 128, a washbasin with its cabinet (#50); Cielo is the reference for every later sanitary
maker (D-108, D-109, D-111).

| Item | Entry |
| --- | --- |
| Pages | `/products/<slug>/` and `/en/products/<slug>/`, with `?fin=`, or `?bas=`, `?cab=`, `?tow=`, for a selection on the same page |
| Records | `product`, category `sanitary` (its own, else its collection's) |
| Pilot | Ceramica Cielo Itaca: the wall-hung WC (`ceramica-cielo-itaca-wall-hung-rimless`) and Itaca 128 (`ceramica-cielo-itaca-washbasin-floor-cabinet-128`); also built on Ceramica Flaminia App and Teseo |
| Specification | `docs/design/pages/SANITARY_PRODUCT.md` |
| Approved | Design: pull request #50, merged by the owner on 16 December 2026 at 21:35 Athens time, with his words in the proposal: "use the Itaca wall hung wc as an example", "the color picker switch the image as a configurator", "the «save me» ribbon, needs to be a + symbol", the round samples (D-111). Build: pull request #55, merged by him on 17 December 2026 at 08:27 Athens time, merge commit `6ec6946`; his word after it, "Ok merged" (D-112) |

## 1. What to collect

For every later sanitary product, whatever its maker, with the sanitary rules learned on Cielo
(`docs/locks/sanitary-collection.md`, part 1), which this page reads as they are: installation from the maker's words,
a finish's part and material from its heading, the maker's own round sample, a finish's photograph tied by evidence,
codes and sizes as printed, only the finishes the maker lists for that product.

### The product page's own rules

1. **Each part's finishes under their heading.** A piece sold with a cabinet or a towel rail keeps each list under the
   heading the maker prints over it (`finishes[].group`): the page makes one palette for each part from it. Two parts'
   finishes with the same name (a ceramic Talco, a lacquered Talco) are two finishes, each with its own id and sample.
2. **A pair is photographed only where the caption says so.** A photograph tied to one part's finish
   (`finishImages[]`) is a pair when its caption also names the other part's finish («Avena / Rovere sbiancato»). Never
   tie a photograph to a pair by its look.
3. **The pieces that go with it** (`related[]`) only where a source says so, with the proof
   (`sidecar:products.items.*.related[]`): a seat's care sheet is no proof that a WC includes the seat.
4. **A tracing for «Try finishes»** (`preview`, D-111) is Afoi Deli's, never the maker's: drawn on one neutral front
   view of the product's own gallery (the sidecar names its file), one outline for each part, each point a share of
   the picture in per cent, with the sample's placement, a wooden finish's panels and a rim's shade. It is checked
   against the picture whenever the picture changes, and never copied to another model or another orientation.

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| Name, maker | `name`, `brand` | The product page's title | `products[].name` | `brand:name` | yes | Not published |
| Type | `type` | The type line | `products[].type` | `products.typeLines` | yes | Not published |
| Summary | `summary` | The product's description | `products[].description` | – | – | Left out |
| Size | `keyFacts[]` «Dimensions», «Cabinet dimensions» | The product page, the sheet | `products[].specs[]` | `products.specs` | – | Left out |
| Code | `keyFacts[]` «Code», «Article codes» | The product page | `products[].code` | `products.specs` | – | Left out |
| Other facts, a caution | `keyFacts[]` (weight, standard, «Note») | The product page, the sheet | `products[].specs[]` | `products.specs` | – | Left out |
| Features | `features[]` | The product page | `products[].features[]` | – | – | Left out |
| Designer | the collection's `keyFacts[]` «Designer» | The series page | – | – | – | No line |
| Finishes by part | `finishes[].name`, `.swatch`, `.group`, `.note` | The finish lists, under headings | `products[].finishes[].name`, `.code`, `products[].finishGroups[].heading`, `.finishes[]` | `products.finishGroups.headings`, `optionNames` | – | No palette |
| A finish's or a pair's photograph | `finishes[].image` → `gallery[]` | Captions that name a finish | `products[].images[].file`, `.caption` | `products.items.*.finishImages[]`, `.captions`, `.alts` | – | The front view, «Ενδεικτική φωτογραφία», with the sample |
| The tracing | `preview` | – (Afoi Deli's) | – | `products.items.*.preview` | – | No «Δοκιμή χρωμάτων» |
| Files | `downloads[]` | Technical sheet, instructions, care sheets, 2D and 3D | `products[].documents[].title` | `products.documentTitles` | – | Left out |
| Pieces that go with it | `related[]` | The maker's «combine with» | – | `products.items.*.related[]` | – | Left out |

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| `media.card` | The piece alone on a plain ground: the front view | The gallery's, contained; last | 800 px | One | The piece and its view |
| `gallery[]` | The piece in a room, in a named finish where the caption names it | 4:5, covering; on a phone a square for a piece of several parts | 1080 px | Any | The piece, its view, the finishes its caption names |
| A finish's sample | The maker's round sample | A circle | 300 px | One per finish | Empty: its name stands beside it |
| `preview.image` | A neutral front view of the whole piece | Its own ratio | 1000 px | One, where traced | Empty: the part names and values are text |

### Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| Technical sheet, instructions, care sheets, 2D and 3D archives | Sizes, codes, versions | On request, from «Τεχνικά αρχεία»; a file the record holds as available, as a download |

### Never collected

Prices, stock, delivery times, discounts and ratings; a maker's configurator renders (Cielo's configurator forbids
crawlers); an editorial opening finish (the design's Agave), which has no field.

## 2. How the page is laid out

**Product choices (D-125).** Keep the selection beside each part, including paired finishes. Save and request the configured product
without repeating the selection above the actions or showing “About” chips in the form.

**Catalogue update (D-124).** Keep measurements, selected finishes and use constraints near the product.
Preserve a part selected before entry without silently choosing the other part. Save and reopen the same
configuration. Show the full breadcrumb on request on a narrow paired product. Put secondary technical facts in
an accessible disclosure. The shared rules in `docs/design/pages/FRAME.md` and this update govern any
differences below.

**Visibility update (D-123).** On phones, give each configured part of a paired product its own labelled
shortcut. Show the selected sample when available. Move focus to the selected option of that part, keep both
choices current and save both together. The saved row names the selected finishes and opens that configuration.
The shared rules in `docs/design/pages/FRAME.md` and this update govern any differences below.

**Interaction update (D-122).** On phones move the maker row's save button and the request link into the frame's action row. Show each part's
selected finish there. Keep files in their original section. Store an unconfigured piece or related piece as a
model. Save a configured piece by its exact selection, including both parts where offered.

One template draws every page of this family: `inc/sanitary-product.php`, `views/sanitary-product.php`,
`assets/css/sanitary-product.css`, `assets/js/sanitary-product.js`. A new product never brings a layout, a style or a
script of its own; a tracing is data.

### Sections

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |
| 1 | Trail | Always | – | Collapsed to the parent | Whole |
| 2 | Maker, save +, heading, summary | Always; the summary when recorded | The summary | First, save in the action row | Beside the gallery, five and six elevenths |
| 3 | Gallery; «Φωτογραφίες» and «Δοκιμή χρωμάτων» | A picture exists; the views where traced | Left out | Below the heading, swiped | Beside the information, sticky for a piece of several parts |
| 4 | Facts, features, caution | Any is recorded | Each left out | One row, wrapping | One row |
| 5 | Palette(s) | A finish exists | Left out | Groups stacked; a piece of several parts, palettes above the facts | Group name beside its samples |
| 6 | Request and files | Always; the files when recorded | The files | Request in the action row | One line |
| 7 | From the collection | A related piece is a card of the category | Left out | Two columns | Three, four from 1051 px |
| 8 | Request band | Always | – | The frame's | The frame's |

### Frames and grids

| Element | Frame or grid | Token or rule of `docs/rules/design.md` |
| --- | --- | --- |
| Gallery | `--aspect-gallery`; the front view contained with its margin; on a short wide window, at most the window's height less the header | The proposal's "Rules this changes" |
| A finish's sample | A circle, 1:1, scaled 1.05, 44 px hit area, a circular outline when chosen | D-108; the proposal's "Rules this changes" |
| The preview | The front view's own ratio; each part a layer, multiplied, the sample at its tracing's place | D-111 |
| Related pieces | `ad-card--model`, 1:1, contained | `--s-row`, `--gap-tight` |
| Save | The site's +, «Στη λίστα» when saved | The proposal's "Rules this changes" |

### What may differ between two pages of the family

| Difference | Decided by | Values |
| --- | --- | --- |
| One palette or one per part | The finishes' parts | One part; washbasin, cabinet, towel rail |
| The heading's first line | Whether the collection's types tell its products apart | The collection's name, or the product's |
| The opening selection | The address; the gallery's photographs | See the specification |
| «Δοκιμή χρωμάτων» | `preview` | Present or not |
| Facts, features, caution, files, related pieces | The record | Each present or not |

No template tests a record's id, its slug or its brand: no slot.

### Shared parts

The header, the menu, the footer, the request band and the save list are the frame's. This lock does not restate them.

## 3. How it is published and found

### The road

As every family (`docs/runbook.md`, "Changing the catalogue"). The page reads the sanitary collection's and the
sanitary category's listing tables, which `wp afd import` builds itself.

### Before a record is published

| The record holds | Why |
| --- | --- |
| `name`, `brand` | The heading, the title, the maker's line |
| `type.el`, `type.en` | The heading's second line, the trail, the structured data's category |
| `media.card.src`, `media.card.alt.el`, `media.card.alt.en` | The front view, the reference picture, the social picture, the card |

### What the page gives a search engine

| Output | Rule for this family | Built from | State |
| --- | --- | --- | --- |
| Title | `seo.title`, else «heading · type · maker · Αφοί Δελή» | `seo.title`, the collection's card, `name`, `type` | built |
| Description | `seo.description`, else `summary`, else a line of name, type, collection, maker, facts, finish count | `seo.description`, `summary`, `keyFacts[]` | built |
| The one h1 and the headings under it | h1 the heading; h2 «Φινίρισμα» or each part, the files' instruction, «Από τη συλλογή …», the band's; h3 each related piece | The record, the cards | built |
| Canonical address and the page's other language | One per language, without the selection; `el`, `en`, `x-default` where published in both; the footer's link keeps the selection | The posts of the record | built |
| Indexing and the sitemap | Not before production, nor a record not `published` or flagged; a selection is never its own page | `status`, `flags[]` | built; sitemap decided |
| Structured data | ItemPage, Product (name, maker, type, picture, summary), BreadcrumbList; nothing sold | The record | built |
| Pictures | The opening photograph preloaded, high priority; the rest lazy; the record's alternative text | `gallery[]`, `media.card` | built |
| Links to the page and from it | From its collection, the category, the search, related pieces; to the maker, the collection, the category, its related pieces | The cards | built |
| `llms.txt` | The site's as a whole | – | decided |

### The questions the page answers

| A visitor or an answer engine asks | Answered by | From the field | When the field is empty |
| --- | --- | --- | --- |
| What is it, who makes it, who designed it? | The heading, the maker, «Σχεδιασμός» | `type`, `brand`, the collection | Left out |
| What size and which code? | The facts | `keyFacts[]` | Left out, never inferred |
| Which finishes, for which part? | The palette(s) | `finishes[]` | No palette |
| Is the photograph of my finish? | Its name, or «Ενδεικτική φωτογραφία» with the sample | `finishes[].image`, captions | The front view, labelled |
| How do the two parts look together? | «Δοκιμή χρωμάτων», an illustration | `preview` | Photographs and names only |
| Which files can I ask for? | «Τεχνικά αρχεία» | `downloads[]` | Left out |
| What goes with it? | «Από τη συλλογή …» | `related[]` | Left out |

### After it is live

For each new product: the page at 390 and 1440 px in both languages, its opening photograph against its caption, a
tracing against its front view, its structured data in a validator.

## 4. What loads when, and its budgets

### The data it reads

At a request: the product's record (one read); the sanitary collection's card of its collection and the sanitary
category's card of its collection (maker, the collection's name, whether its types tell its products apart, the
designer), one query each; each related piece's card in both tables, one query each, bounded by `related`; the band's
two showrooms. The collection's and the brand's records are read only where no card holds them.

### The first HTML, and what comes later

| In the first HTML | Fetched when asked |
| --- | --- |
| The head; the heading; every picture of the product's own gallery; the facts; every finish with its sample; the preview's front view and layers where traced; the files; the related pieces' cards; the band | Nothing: the selection, the preview, the enlarged view and the request are the page's own script on what the HTML holds |

### When data is missing

| Missing | The page |
| --- | --- |
| A photograph, a sample, the front view | The theme's «Εικόνα σε αναμονή»; a sample keeps its name; the preview's view is disabled |
| A photograph of the selection | The front view, «Ενδεικτική φωτογραφία», with the sample |
| Summary, facts, features, files, related pieces | Left out |
| A tracing, or one that misses a part | No «Δοκιμή χρωμάτων» |
| A selection the record does not hold | The page's own, with the notice |
| The plugin inactive | The address falls back to what served it before |

### Caches

The page depends on the address's selection only for its opening state; its canonical address is one. The import
empties the object cache. Nothing personal enters the page.

### Pictures (D-121)

Every picture of the store is printed with `srcset` (its widths of `inc/pictures.json` and itself) and the `sizes` of
its slot, by the base's `afoideli_family_srcset_attrs()`; `src`, `width`, `height`, `alt`, the frames and the crops are
as before. The first picture loads at once (`fetchpriority="high"`, its `sizes` without `auto`); every other is lazy,
its `sizes` led by `auto`. A swatch named by its path alone, whose width the record does not give, asks for the widths
every picture has (320 and 640) and the picture itself. The `sizes` below are written in `afoideli_sanprod_sizes()` (`inc/sanitary-product.php`); the widths drawn were
measured in Chrome at 390, 768 and 1440 px on `/products/ceramica-cielo-enjoy-ejla60-wall-hung/` on 18 December 2026 (a sweep from 320 to 1920 px holds every
`sizes` within 2% under and 2% over what is drawn, but a fixed small size, which is a ceiling).

| Slot | Drawn at 390 / 768 / 1440 px | `sizes` |
| --- | --- | --- |
| A shot of the gallery (`.sp-shot`); the head's preload; the «Try finishes» front view | 354 / 318 / 563 | `(max-width: 760px) calc(100vw - 36px), (max-width: 1050px) calc(41.3vw + 1px), (max-width: 1557px) 39.1vw, 609px` |
| A thumbnail (`.sp-thumb`) | 44 / 44 / 44 | `44px` |
| A finish's sample (`.sp-option`), a swatch | 38 / 38 / 38 | `50px` |
| A part's chosen sample in the phone's finish links (`.sp-finish-links .sp-sample`, D-123), measured on `/products/ceramica-cielo-itaca-washbasin-floor-cabinet-128/` on 19 December 2026 | 25 / not shown / not shown | `25px` |
| A piece's card | not shown on this page | `(max-width: 760px) calc(50vw - 23px), (max-width: 1050px) 46.4vw, (max-width: 1560px) calc(22.4vw + 1px), 350px` |

The sample beside the front view is a copy of the option's sample, with its widths. The sample of a finish link is a copy of the option's sample too, with its widths; the script gives it the link's `sizes`, from the `data-sizes` the server printed on its frame. The viewer and the «Try finishes» layers, far larger than a sample, show the picture itself.

### Budgets and tests

The product page type's budgets (`config/budgets.json`): HTML 300,000 bytes and 75,000 gzip, 4 record reads, 60
queries. Measured on 17 December 2026 with `scripts/perf/measure.mjs` on the local site (Greek alone, see the pull
request), 6 runs: the WC 49,927 bytes, 9,157 gzip, 6 queries, 1 record read, warm p75 65 ms; Itaca 128 68,283 and
10,476; App AP118G 42,529 and 8,623; Teseo 140 46,935 and 8,564; each 6 queries and 1 record read. On the pull
request's "WordPress" check, with every query counted: the WC 50,262 bytes, 9,181 gzip, 3 record reads (the product
and the band's two showrooms), 34 queries; Itaca 128 in English 65,150 bytes, 3 and 34; App 42,834 bytes, 3 and 30;
Teseo 140 in English 44,238 bytes, 3 and 22.

| Test | Holds |
| --- | --- |
| `tests/wp/suites/sanitary-product.mjs` | Every sanitary product's page in both languages; the WC's palette, opening, facts, files, related links, `?fin=` and an unknown finish; Itaca 128's parts, its photographed pair, its preview, `?bas=&cab=` and an unknown part; a towel rail; the head and structured data; the request band's words for a selection; the budgets |
| `tests/content/integrity.test.ts` | A tracing's front view is a picture of the gallery, with a file |
| `tests/scripts/digest/digest-products.test.ts` | The sidecar's tracing becomes the record's, its picture a place in the gallery |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- sanitary-product --decision=D-NNN --note="what changed"`. The data file keeps the history.

## The interface rules (D-218, 23 December 2026)

The owner's interface rules (`docs/rules/design.md`) hold on this family. Where a line above says otherwise about words,
labels, counts or lines, this part wins.

One title in the page's language and the brand's logo; «Περισσότερα προϊόντα» stands open, four at most. Removed: the copy button, the words over photographs, the preview bar and the list of pairs, counts.
