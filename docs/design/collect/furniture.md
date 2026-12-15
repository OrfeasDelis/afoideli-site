# What to collect: furniture

Written ahead on 15 December 2026 (D-072, point 3; D-092), before the bathroom furniture pages are designed. It
becomes part 1, "What to collect", of the locks `furniture-collection` and `furniture-product` when those families are
built; from then on the lock holds and this file only points to it. Until then a collector of a furniture collection
reads this file and `scraping/README.md`. The category page (`furniture-category`) has no records of its own (D-062).

**Paths.** "Collector" is a path of `data/collected.json` (`collected:`, `CollectedSchema` in
`scripts/lib/digest/schemas.ts`), "Sidecar" a path of `data/site.json` (`sidecar:`), "Spec" a field of `furniture` in
`scraping/schemas/categories.json` (`specs:furniture.<key>`). **NEW** marks what no contract or record field holds
today: a proposal for the owner, not built.

**Sources read for this file.** Every collection and product record of the category (5 and 43); the collected files
and sidecars of Inda Testadura, Zebis Smile, Antonio Lupi Street and Ceramica Cielo Ares, with their notes, and the
evidence lines of `furniture` in `scraping/schemas/categories.json` (Ermes's folder by its sidecar's place in them).
Not read: the raw pages, pictures and documents (not in Git), the makers' sites, Zebis's catalogues (over 40 MB, not
fetched).

**What the makers print today.** Three ways of selling the same thing:

- **A unit with its parts** (Ceramica Cielo Ares, Ermes): one cabinet with its washbasin, one dimension line, codes by
  part (washbasin with or without tap hole; cabinet lacquered or wood), finishes in three groups by part.
- **Models in widths** (Inda Testadura): a washbasin top per page with its type line and finishes with samples; its
  sheet prints a code table by width (61 · 71 · 81 · 91 · 101 · 121, no unit printed) and by gloss or matt.
- **Compositions** (Zebis Smile): a photographed composition per page, described in one Greek line naming base,
  drawer, lacquer code, top and washbasin; a palette of 53 codes in five groups and four charts, with no word on which
  model takes which code.
- **A configured system** (Antonio Lupi Street): no product page per piece; a technical sheet of 44 configurations,
  each a console code with its depth and one or two sink modules, the sink's place, the fitting and the material.

## The furniture option collection rule

The owner's tap rule (D-073, point 5) carried to furniture. An **option** of a furniture piece is each combination the
maker offers of:

- its **composition**: the width or module, the depth («prof. 40», «prof. 47»), the sink's place (centre, off-centre,
  left or right), the number of sinks, the fitting (wall-hung, floor-standing, within walls, free console), the
  washbasin model it takes and whether it is included, the mirror and lighting where they are part of it;
- its **fronts, top and carcass**: the front's finish and opening (push-open, drawers, doors), the top's material and
  thickness («SOLID 12mm»), the carcass's material («MDF»), each part's finish with its code and sample.

The rule, for every collection and every refresh:

1. **Find the actual choices.** Every model the series lists, counted against the maker's list (Inda: 21 of 23 read,
   Giglio and Leonardo not; Zebis: five models only in the catalogue, with no page). Open every configuration sheet
   and code table. Keep which finish list belongs to which part (washbasin ceramic, cabinet lacquer, cabinet wood,
   top). Collect only what the maker lists for that model: never a series palette for every model (Zebis prints none
   per model: that stays `unknown`), never two lists multiplied.
2. **Capture each option once**: the model, the composition's printed code (each part's code where it is sold by
   part), the width, depth and sizes as printed with their unit, never converted and never a unit the source does not
   print («61» stays «61»), each part's finish name, code and sample, and **the photograph of that exact composition in
   that finish** where the maker shows one, with the address, the day and the evidence.
3. **Tie the photograph to its finish** as for taps (`products.items.*.finishImages[]` with proof). A material sample
   is not the piece in that finish: where the maker's finish pictures are samples (Inda), `products.finishSamples`
   says so and the piece keeps its own picture. A room photograph whose caption names other lines' products (Ares's
   «Ettore mirror») is tied to nothing it does not name.
4. **Check the coverage on every run**, as `scraping/README.md` says, and with `npm run coverage` once the locks exist.
   A link that answered 404 (Inda's series sheet on Box), a page a robots.txt closes (Antonio Lupi's photographs) or a
   file too large to fetch (Zebis's catalogues) is written down and collected another way, never read as a
   discontinued item.

## Facts of the collection (`furniture-collection`)

| Fact | Record field | Where makers print it | Collector | Sidecar | Spec | Today | When absent |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Name, maker | `name`, `brand` | The series page | `collection.name` | `brand:name` | – | Schema, digest | Not published |
| One sentence, introduction | `summary`, `intro` | The series text | `collection.intro[]` | `copy.summary`, `copy.intro` | – | Schema, digest | Not published |
| Designer | `keyFacts[]` «Designer» | «Design: Studio INDA» | `collection.designer` | – | – | Schema, digest | Left out |
| Kinds of piece in the series | `facts[]` | Inda's «Types» («Integrated washbasin tops», «FREE CONSOLE») | `collection.features[]` | `facts` | – | Schema, digest | Left out |
| Material, overflow, lighting of a system | `keyFacts[]` | Street's sheet | – | `keyFacts` | `material`, `overflow` | Schema, digest | Left out |
| The series' finishes | `colours[].id`, `.name`, `.swatch`, `.group`, `.chart` | The finish chart; Zebis's palette page | `collection.finishes[]` (`name`, `code`, `swatch`, `group`); `collection.materialCharts[]` | `options`, `optionImages`, `optionNames`, `charts` | – | Schema, digest | No finish section |
| Configurations of a system | `configurations` (columns, rows) | Street's technical sheet, one page per configuration | `collection.technical[]` | `configurations`, `technical` | `installation`, `sinkPosition`, `depth` | Schema, digest (Street) | Left out |
| Room photographs | `media.*` | The series gallery | `collection.images[]` | `media` | – | Schema, digest | The placeholder |
| Files | `downloads[]` | Technical sheet, 2D models, manuals, catalogue | `collection.documents[]` | `downloads[]` | – | Schema, digest | Left out |

## Facts of the product (`furniture-product`)

| Fact | Record field | Where makers print it | Collector | Sidecar | Spec | Today | When absent |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Name, maker | `name`, `brand` | The model's heading («MATRIX 070», «ALICUDI») | `products[].name` | `brand:name` | – | Schema, digest | Not published |
| Type | `type.el`, `type.en` | Inda's type line in capitals; Cielo's category line; Zebis none (the catalogue's cover word) | `products[].type` | `products.typeLines`, `products.items.*.type` | – | Schema, digest | Not published |
| What the unit is made of | `summary` (Zebis); key fact «Composition» | Zebis's «Περιγραφή επίπλου», in Greek; the English catalogue's line | `products[].description` | `products.englishDescription`, `products.items.*.sentenceCase`, `.withheldCodes` | `composition` | Schema, digest (as the summary) | No line |
| Dimensions | Key fact «Dimensions», or one per part | One line on Cielo's pages («cm 80 x 55 x 88 h»); otherwise only drawings | `products[].specs[]` | `products.specs` → `dimensions` | `dimensions` | Schema, digest | No line; a drawing's figures are not shown |
| Widths and their codes | – | Inda's sheet: a code per width and per gloss or matt | `products[].sheet.codes[]` (Inda's collector, outside the contract) | – | – | **NEW** (contract and digest; the record's `formats[]` rows could hold them) | In `unknown` |
| Codes by part | – | Ares, Ermes: «Washbasin ASLAI, ASLAISF (without tap hole); Cabinet ASMTL, ASMTE» | `products[].parts[]` (outside the contract) | – | – | **NEW**, as for sanitary | In `unknown` |
| Depth, sink's place, fitting | Key facts | Street's configurations | `products[].specs[]` | `products.specs` | `depth`, `sinkPosition`, `installation` | Schema; no product holds them | Left out |
| Top, washbasin, its size | Key facts «Top», «Washbasin», «Washbasin size» | Zebis's description; Zebis's catalogue (sizes without a unit) | `products[].specs[]` | `products.specs` | `top`, `washbasin`, `washbasinSize` | Schema; no product holds them | Left out |
| Material, opening, overflow | Key facts | Zebis's description («MDF», «PUSH OPEN»); Street's sheet | `products[].specs[]` | `products.specs` | `material`, `opening`, `overflow` | Schema; no product holds them | Left out |
| Fronts, doors, drawers, handle, carcass, weight | – | None of the three makers prints them; removed from the spec fields in wave 5 | – | – | – | Not in the spec fields | A first maker that prints one adds it back |
| Finishes | `finishes[].id`, `.name`, `.swatch` | The model's finish tiles (Inda), the page's three groups (Cielo) | `products[].finishes[].name`, `.code` | `optionImages`, `optionNames` | – | Schema, digest | No finish section |
| A finish's part | `finishes[].group` | Cielo's headings (ceramic washbasin, lacquered cabinet, wooden cabinet) | `products[].finishGroups[]` | `products.finishGroups.headings` | – | Schema, digest | One list |
| A finish's code | `finishes[].note` | Inda's HP and QZ codes | `products[].finishes[].code` | – | – | Schema, digest | Its name alone |
| A finish's sample | `finishes[].swatch`, `.image` | Inda's finish pictures, which are material samples | `products[].images[]` (kind `swatch`) | `products.finishSamples`, `products.items.*.finishImages[]` | – | Schema, digest | Its name in view |
| A colour chart | `colours[].chart` (collection) | Zebis's «Χρωματολόγιο» | `collection.materialCharts[]` | `charts` | – | Schema, digest | Left out |
| The unit in a finish | `finishes[].image` → `gallery[]` | A configurator or a caption naming both finishes («Talco - Rovere Naturale») | `products[].images[]` | `products.items.*.finishImages[]`, `.finishParts` | – | Schema, digest | The model's own picture |
| Included, sold separately | `scope.included`, `scope.separate` | Whether the washbasin, the mirror, the lighting come with the unit | `products[].separate[]` | `products.separate` | – | `scope.separate` only; `scope.included` **NEW** for the digest | Left out; never assumed |
| Files | `downloads[]` | Technical sheet, 2D and 3D models, manuals | `products[].documents[]` | `products.documentTitles` | – | Schema, digest | Left out |
| Pictures | `media.card`, `gallery[]` | The composition photographed, a detail, the drawing | `products[].images[]` (`ambient`, `detail`, `drawing`, `product`) | `products.imageMode`, `.items.*.alts`, `.card` | – | Schema, digest | Not published without a picture (proposed) |

**Proposed for "needed to publish"**: a name, a brand, a type and one picture.

## Pictures

| Slot | What it must show | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- |
| Product `media.card` | The unit or composition, whole | 1200 px | One | The composition and the finishes a caption names |
| `gallery[]` | Detail (drawer open, top), the dimensioned drawing, the unit in other finishes | 800 px | Any | What each shows; a drawing named as a drawing |
| A finish's sample | The maker's material sample | 300 px | One per finish | Empty |
| A colour chart | The maker's chart as printed | As printed | One per chart | The chart's name and its code range |
| Collection rooms | The series in rooms | 1600 px | One to several | The scene, and only what a caption names |

## Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| Technical sheet | Codes by width, part and version; sizes; configurations | On request |
| 2D and 3D models | – | On request |
| Assembly manual | – | On request |
| Catalogue | Descriptions in a second language, washbasin sizes, palette | On request, where it can be fetched |

## Never collected

Prices, stock, delivery times, discounts and ratings; a page's head texts; another line's products shown in a room
photograph, except as a caption names them.

## What the schema and the digest would need (proposals, not built)

1. **Widths and codes.** Inda's sheets print a code per width and per finish family; the record shows none. Proposal:
   the collector's contract learns the sheet's code table, and the digest writes it to the product's `formats[]` rows
   (`label` the width as printed, `codes` by finish), which the tile product sheet already reads.
2. **Codes by part**, as in sanitary (`docs/design/collect/sanitary.md`, proposal 1).
3. **What is included** (`scope.included`), as in sanitary.
4. **Products of a configured system.** Street has 44 configurations and no product. Whether a configuration, an
   article or the whole system is a product is the owner's (its collected file's notes leave it to him); until then
   Street shows on the collection page only.

## The survey: today's records against this list

43 products in 5 collections, 4 makers, all `status: review`. Counted from `content/` on 15 December 2026.

| Collection | Products | Code shown | Dimensions | Summary | Finishes (items) | With swatch | With own code | Samples as finish picture | The unit in a finish | Technical sheet offered |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| Ceramica Cielo Ares | 1 | 0 | 1 | 0 | 50 | 50 | 0 | 0 | 0 | 1 |
| Ceramica Cielo Ermes | 1 | 0 | 1 | 0 | 52 | 52 | 0 | 0 | 0 | 1 |
| Inda Testadura | 21 | 0 | 0 | 0 | 96 | 55 | 10 | 55 | 0 | 19 |
| Zebis Smile | 20 | 0 | 0 | 20 | 0 | 0 | 0 | 0 | 0 | 0 |
| Antonio Lupi Street | 0 | – | – | – | – | – | – | – | – | – |
| **All** | **43** | **0** | **2** | **20** | **198** | **157** | **10** | **55** | **0** | **21** |

No product holds a spec field of `furniture` but `dimensions` (2); none holds scope, a technical table or related
products. Every product has a type and more than one picture. The collections: Ares and Ermes have 32 finishes each,
all with swatches; Inda's 56 and Zebis's 53 have none (Zebis's are codes, shown by its four charts); Street has no
finish list (its material is «Marble as per our samples or Moodlight.»), 44 configurations, a five-row technical table
and four files, and its 135 gallery photographs wait for the owner (Antonio Lupi's robots.txt).

**The biggest gaps**: no code on any product page (Inda's code tables, 36 codes on Alicudi's sheet alone, and Cielo's codes by part sit in
`unknown`); sizes on 2 of 43; which finishes each Zebis model takes is not printed; no photograph of a unit in a
chosen finish anywhere; Street has no product.
