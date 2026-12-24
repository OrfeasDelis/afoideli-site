# Lock: sanitary product page

The page of each product of the category `sanitary`: the photograph and the installation together, the facts, the
maker's round samples by part, the files on request and the pieces that go with it. Designed by GPT on Ceramica Cielo's
Itaca wall-hung WC and Itaca 128, a washbasin with its cabinet (#50); Cielo is the reference for every later sanitary
maker (D-108, D-109, D-111). Its look is the owner's reference of 24 December 2026 (D-222).

| Item | Entry |
| --- | --- |
| Pages | `/products/<slug>/` and `/en/products/<slug>/`, with `?fin=`, or `?bas=`, `?cab=`, `?tow=`, for a selection on the same page, and `&opt=`, `&opf=` for an optional piece |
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
   against the picture whenever the picture changes, and never copied to another model or another orientation. `src` names the
   file it was traced on; `review: "pending"` keeps it off the page until the owner has looked at it (D-222).
5. **Separately sold pieces that fit** (`options[]`, D-222), only where a maker's document names this product, with that document as
   `source`. Being related, or seen in a photograph, is no proof.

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
| Optional pieces | `options[]` | The maker's sheet: «complements», «matching products» | – | – | – | No fold |
| Finishes by part | `finishes[].name`, `.swatch`, `.group`, `.note` | The finish lists, under headings | `products[].finishes[].name`, `.code`, `products[].finishGroups[].heading`, `.finishes[]` | `products.finishGroups.headings`, `optionNames` | – | No palette |
| A finish's or a pair's photograph | `finishes[].image` → `gallery[]` | Captions that name a finish | `products[].images[].file`, `.caption` | `products.items.*.finishImages[]`, `.captions`, `.alts` | – | The illustration where a tracing stands; else the front view, «Ενδεικτική φωτογραφία», with the sample |
| The tracing | `preview` | – (Afoi Deli's) | – | `products.items.*.preview` | – | No «Δοκιμή» |
| Files | `downloads[]` | Technical sheet, instructions, care sheets, 2D and 3D | `products[].documents[].title` | `products.documentTitles` | – | Left out |
| Pieces that go with it | `related[]` | The maker's «combine with» | – | `products.items.*.related[]` | – | Left out |

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| `media.card` | The piece alone on a plain ground: the front view | The stage's, whole; first | 800 px | One | The piece and its view |
| `gallery[]` | The piece in a room, in a named finish where the caption names it | The stage, covering | 1080 px | Any | The piece, its view, the finishes its caption names |
| A finish's sample | The maker's round sample | A circle | 300 px | One per finish | Empty: its name stands beside it |
| `preview.image` | A neutral front view of the whole piece | Its own ratio | 1000 px | One, where traced | Empty: the part names and values are text |

### Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| Technical sheet, instructions, care sheets, 2D and 3D archives | Sizes, codes, versions | On request, from «Αρχεία και πιστοποιήσεις»; a file the record holds as available, as a download |

### Never collected

Prices, stock, delivery times, discounts and ratings; a maker's configurator renders (Cielo's configurator forbids
crawlers); an editorial opening finish (the design's Agave), which has no field.

## 2. How the page is laid out

The owner's reference (D-222) replaces the look of D-111, D-122 to D-125 and D-215 on this page.

One template draws every page of this family: `inc/sanitary-product.php`, `views/sanitary-product.php`,
`assets/css/sanitary-product.css`, `assets/js/sanitary-product.js`. A new product never brings a layout, a style or a
script of its own; a tracing is data.

### Sections

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |
| 1 | Trail: the category, the collection | Always | – | One row | One row |
| 2 | Maker, name, type | Always | – | Above the stage | Right column |
| 3 | Stage: picture, modes, arrows, enlarged view, thumbnails, words | A picture exists; each control where it has something to do | Left out | Full width | Left column, sticky |
| 4 | Finishes | A finish exists | Left out | Seven samples a row | Seven, nine for several parts |
| 5 | Folds: dimensions, details, optional pieces, files | Each when the record fills it | Left out | One open at a time | The same |
| 6 | The maker's caution; request and plus; add to board; the confirmation of a combination | The request always | Each other left out | In place, after the folds | The same |
| 7 | The collection in rooms | Its card holds a room the stage does not | Left out | One and a part | Three |
| 8 | From the collection | A related piece is a card of the category | Left out | Two columns | Four; three where there are three |
| 9 | Request band | Always | – | The frame's | The frame's |

### Frames and grids

| Element | Frame or grid | Token or rule of `docs/rules/design.md` |
| --- | --- | --- |
| Stage | 73% of the window's height, at most 63vw; on a phone 36%. A room covers it; a piece on a plain ground is contained, its ground's colour going on | D-222 |
| A finish's sample | A circle, 44 px hit area, a ring when chosen, another on focus | D-108, D-222 |
| The illustration | The front view's own ratio; each part a layer, multiplied, the sample at its tracing's place; a wooden finish door by door | D-111 |
| Related pieces | The shared card, 4:3, contained | D-222 |

### What may differ between two pages of the family

| Difference | Decided by | Values |
| --- | --- | --- |
| One palette or one per part | The finishes' parts | One part; washbasin, cabinet, towel rail |
| The heading's first line | Whether the collection's types tell its products apart | The collection's name, or the product's |
| The opening selection | The address; the gallery's photographs | See the specification |
| «Δοκιμή» | `preview`, approved, of the gallery's own file | Present or not |
| Dimensions, details, optional pieces, caution, files, rooms, related pieces | The record, the collection's card | Each present or not |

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
| The one h1 and the headings under it | h1 the name; h2 «Η συλλογή στον χώρο», «Από τη συλλογή …», the band's; h3 each related piece | The record, the cards | built |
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
| How do the two parts look together? | «Δοκιμή», an illustration | `preview` | Photographs and names only |
| Which files can I ask for? | «Αρχεία και πιστοποιήσεις» | `downloads[]` | Left out |
| Is there a seat for it? | «Προαιρετικό κάθισμα» | `options[]` | Left out |
| What goes with it? | «Από τη συλλογή …» | `related[]` | Left out |

### After it is live

For each new product: the page at 390 and 1440 px in both languages, its opening photograph against its caption, a
tracing against its front view, its structured data in a validator.

## 4. What loads when, and its budgets

### The data it reads

At a request: the product's record (one read); the sanitary collection's card of its collection and the sanitary
category's card of its collection (maker, the collection's name, whether its types tell its products apart, the
designer), one query each; each related and each optional piece's card in both tables, one query each, bounded by `related` and
`options` (and on a Greek page the English card of one whose name ends in its English type); the band's
two showrooms. The collection's and the brand's records are read only where no card holds them.

### The first HTML, and what comes later

| In the first HTML | Fetched when asked |
| --- | --- |
| The head; the name; the opening picture and the address of every other; the facts; every finish with its sample; the illustration's outlines where traced; the optional pieces; the files; the collection's rooms; the related pieces' cards; the band | Pictures only, lazily: the choice, the illustration, the enlarged view and the request are the page's own script on what the HTML holds |

### When data is missing

| Missing | The page |
| --- | --- |
| A photograph, a sample, the front view | No stage without a picture; a card says «Εικόνα σε αναμονή»; a finish without a sample keeps its name and is not tried on the front view |
| A photograph of the selection | The illustration where there is one; else the front view, «Ενδεικτική φωτογραφία», with the samples |
| Summary, facts, features, files, related pieces | Left out |
| A tracing, one that misses a part, waits for review or was traced on another file | No «Δοκιμή» |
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
every picture has (320 and 640) and the picture itself. The `sizes` are
written in `afoideli_sanprod_sizes()` (`inc/sanitary-product.php`), from the sheet's widths.

| Slot | Drawn at 390 / 1440 px | `sizes` |
| --- | --- | --- |
| The stage and the head's preload | 390 / 708 | `(max-width: 760px) 100vw, (max-width: 1050px) 47vw, 50vw` |
| A thumbnail | 44 / 58 | `66px` |
| A room of the collection | 270 / 425 | `(max-width: 760px) 71vw, (max-width: 1050px) 42vw, 30vw` |
| A small picture in a fold | at most 171 / 258 | `(max-width: 760px) 44vw, 260px` |
| A sample; a related piece | the shared layer's (`afoideli_sanware_dot()`, `afoideli_sanware_card_sizes()`) | – |

The illustration's samples, far larger than a chip, are the pictures themselves.

### Budgets and tests

The product page type's budgets (`config/budgets.json`): HTML 300,000 bytes and 75,000 gzip, 4 record reads, 60
queries. Measured on 24 December 2026 on a local site: the WC 84,463 bytes, 13,396 gzip; Itaca 128 in English 124,373 and 14,491; App
AP118G 79,152 and 12,978; Teseo 140 in English 68,915 and 11,081. The model alone, outside a page: 29 queries at most.

| Test | Holds |
| --- | --- |
| `tests/wp/suites/sanitary-product.mjs` | Every sanitary product's page in both languages; the WC's palette, opening, facts, files, related links, `?fin=` and an unknown finish, its waiting tracing kept off; Itaca 128's parts, its photographed pair, its illustration, `?bas=&cab=` and an unknown part; a towel rail; AP118's one finish, caution, optional seats, `?opt=&opf=` and what is refused; the head and structured data; what a request names: a selection, a seat, a file; the budgets |
| `tests/browser/sanitary-product.mjs` | The stage, the choice, the parts, the enlarged view, saving, the optional seat, the files, invalid addresses, keyboard, Back, script off, in both languages at 390 and 1440 px |
| `tests/content/integrity.test.ts` | A tracing's front view is a picture of the gallery, with a file |
| `tests/scripts/digest/digest-products.test.ts` | The sidecar's tracing becomes the record's, its picture a place in the gallery |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- sanitary-product --decision=D-NNN --note="what changed"`. The data file keeps the history.
