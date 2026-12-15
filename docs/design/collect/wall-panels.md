# What to collect: wall panels

Written ahead on 15 December 2026 (D-072, point 3; D-092), before the wall panel pages are designed. It becomes part 1,
"What to collect", of the locks `wall-panel-collection` and `wall-panel-product` when those families are built; from
then on the lock holds and this file only points to it. Until then a collector of a wall panel line reads this file
and `scraping/README.md`. The category page (`wall-panel-category`) has no records of its own (D-062). The category is
marked `proposed` in `content/taxonomy/categories.json`.

**Paths.** "Collector" is a path of `data/collected.json` (`collected:`, `CollectedSchema` in
`scripts/lib/digest/schemas.ts`), "Sidecar" a path of the line's sidecar (`sidecar:`; 4Design's are
`data/site.<line>.json`, one per record), "Spec" a field of `wall-panels` in `scraping/schemas/categories.json`
(`specs:wall-panels.<key>`). **NEW** marks what no contract or record field holds today: a proposal for the owner,
not built.

**Sources read for this file.** Every collection and product record of the category (7 and 88, one maker); 4Design's
collected file and the Arch sidecar, with the collector's notes on the pages and the sheets. Not read: the raw pages,
pictures and sheets (not in Git), 4Design's site.

**What the maker prints.** One maker so far. 4Design's «Decoratives» are seven lines in two groups (Techno Veneers:
Arch, Wave, Milled; Decorative lines: Geometric cover, Deco laser, Quadra, Bark). Each line's page prints its
substrates, its sizes by panel kind («SHEETS 3130 (GRAIN DIRECTION) × 1220 MM», rigid and flexible panels), a minimum
bending radius, its finish types, a finish carousel and its patterns («ARCH S15P28»), each with a picture. Each pattern
of Arch, Wave and Milled has a sheet of its own: finish thickness, fabric, rigid, flexible and sheet supports,
balancing material, mill spacing, finished thickness per panel kind, standard dimension, minimum radius. No article
code is printed: a pattern's name is its only identifier.

## The wall panel option collection rule

The owner's tap rule (D-073, point 5) carried to wall panels. An **option** of a pattern is each combination the maker
offers of:

- its **panel kind**: wooden sheet, rigid panel, flexible panel, as the pattern's sheet prints them («Pannelli rigidi,
  flessibili e cartelle» or «Pannelli rigidi e cartelle»), each with its standard size and finished thickness;
- its **substrate**: standard, fire-retardant, moisture-resistant MDF and the others the line prints;
- its **decor**: the veneer, bamboo, raw MDF, natural veneer or melamine finish, by name, with its sample, and any
  limit the maker prints («*MAKASSAR FINISH AVAILABLE FOR TECHNO VENEERS PANELS ONLY»).

The rule, for every line and every refresh:

1. **Find the actual choices.** Every pattern of the line's «Variants», counted against the page; every pattern's sheet;
   the line's own finish list on its sheet, compared with the page's carousel. Collect only what the line's sources
   list: never the brand's whole decor list for a line whose sheet lists fewer (Bark's 14), never kinds multiplied by
   decors where the sheet does not say every pair exists.
2. **Capture each option once**: the pattern's name as printed (and its sheet's spelling where it differs: «WAVE P30R»
   and «WAVE P30 R»), its kinds with size and finished thickness, the line's decors with name and sample, and **the
   photograph of the pattern in a decor** where the maker shows one, with the address, the day and the evidence. A
   dimensioned drawing is collected as a drawing, not as the pattern in a decor.
3. **Tie a photograph to its decor** through the sidecar with its proof (`optionImages` for the line's decors; a
   pattern's picture through `variantProducts`). A swatch never stands in for a panel.
4. **Check the coverage on every run**, as `scraping/README.md` says, and with `npm run coverage` once the locks exist.
   Where the page and the sheets disagree (13, 16 or 14 decors; a sheet 1220 or 1200 mm wide), the record withholds
   the value and says so in `unknown` until the maker answers: a disagreement is not filled by choosing one.

## Facts of the collection (`wall-panel-collection`)

| Fact | Record field | Where the maker prints it | Collector | Sidecar | Spec | Today | When absent |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Name, maker | `name`, `brand` | The line's page | `collection.name` (one file holds seven lines: `products[].name`) | `brand:name` | – | Schema, digest | Not published |
| Group | – | «Techno Veneers», «Decorative lines» | `products[].series` (outside the contract) | – | – | Shown as each pattern's `type` | – |
| One sentence, introduction | `summary`, `intro` | The line's description | `products[].description` | `copy.summary`, `copy.intro` | – | Schema, digest | Not published |
| Substrates | Key fact «Substrates» | The line's page | `products[].substrates` (outside the contract) | `keyFacts` | `substrate` (list) | Schema, digest | Left out |
| Sizes by panel kind | Key fact «Sizes» | The line's page | `products[].sizes[]` (outside the contract) | `keyFacts` | – | As a key fact's text | Left out |
| Minimum bending radius | Key fact | The line's page | `products[].specs[]` | `keyFacts` | `bendingRadius` | Schema, digest | Left out |
| Finish types | Key fact «Finish types» | The line's page | `products[].finishTypes` (outside the contract) | `keyFacts` | `finishType` (list) | Schema, digest | Left out |
| How it is supplied | Key fact «Supplied» | The sheets' materials page | `products[].sheetMaterials` (outside the contract) | `keyFacts` | `supplied` | Schema, digest | Left out |
| Decors | `colours[].id`, `.name`, `.swatch`, `.note` | The carousel; the sheets' materials page | `collection.finishes[]` (`name`, `swatch`) | `options`, `optionImages`, `optionNames` | – | Schema, digest; withheld today | No decor section |
| Uses | `applications[]` | The line's text («walls, cladding, furniture») | `collection.applications[]` | `applications` | – | Schema, digest | Left out |
| Room photographs | `media.*` | The project gallery, the line's opening photograph | `collection.images[]` (`ambient`) | `media` | – | Schema, digest | The placeholder |
| Files | `downloads[]` | The line's sheet, the catalogue | `products[].documents[]`, `collection.documents[]` | `downloads[]` | – | Schema, digest | Left out |

The collected file of 4Design is one file for seven lines (`collected.products[]` are the lines, and
`products[].variants[]` their patterns), each line digested into its own collection by `site.<line>.json` with
`select` and `variantProducts`. A collector of another maker writes one collection per file.

## Facts of the product, one pattern (`wall-panel-product`)

| Fact | Record field | Where the maker prints it | Collector | Sidecar | Spec | Today | When absent |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Name (the pattern), maker | `name`, `brand` | The variant's heading; its sheet's heading | `products[].variants[].name` | `variantProducts.from` | – | Schema, digest | Not published |
| Type (the line's group) | `type` | – | `products[].series` | `variantProducts` | – | Schema, digest | – |
| Finish thickness | Key fact, card fact | The pattern's sheet | `products[].variants[].sheet.finishThickness` | `variantProducts.sheetSpecs`, `products.cardFacts` | `finishThickness` | Schema, digest | Left out |
| Mill spacing | Key fact, card fact | The pattern's sheet («5 mm (1,8 vuoto + 4,2 pieno)») | `products[].variants[].sheet.millsSpacing` | `variantProducts.sheetSpecs`, `products.cardFacts` | `millSpacing` | Schema, digest | Left out |
| Minimum bending radius | Key fact | The line's page; the pattern's sheet | `products[].specs[]` | `products.specs` | `bendingRadius` | Schema, digest | Left out |
| Panel kinds it is made in, each size and finished thickness | – | The pattern's sheet | `products[].variants[].sheet.finishedThickness`, `.standardDimension` | `variantProducts.variantFields` (left out with the reason) | – | **NEW** (the record's `formats[]` rows could hold kind, size and thickness) | In `unknown` |
| Build-up: fabric, supports, balancing material | – | The pattern's sheet | `products[].variants[].sheet.fabric`, `.rigidSupport`, `.flexibleSupport`, `.sheetSupport`, `.balancingMaterial` | `variantProducts.variantFields` (left out) | – | **NEW** spec fields, if the design shows them | In the sheet offered |
| Layers, available finishes (Geometric cover) | – | Its sheet | `products[].variants[].sheet.layers`, `.availableFinishes` | `variantProducts.variantFields` | – | **NEW**, with the above | In the sheet offered |
| Decors it takes | `finishes[]` | The line's list, if the maker settles it | – | – | – | Schema; no pattern holds one | The line's decors on the collection page |
| The pattern in a decor | `finishes[].image` → `gallery[]` | Rarely; the line's renders | `products[].images[]` | `products.items.*.finishImages[]` | – | Schema, digest | The pattern's drawing or picture |
| Picture | `media.card` | The variant's picture: a dimensioned drawing (Arch, Wave, Milled, Quadra) or a render (Deco laser, Bark) | `products[].variants[].image` | `variantProducts` | – | Schema, digest | Not published (proposed) |
| File | `downloads[]` | The pattern's sheet (Deco laser and Quadra have none) | `products[].variants[].technicalSheet` | `variantProducts` | – | Schema, digest | Left out |
| Code | – | Not printed | – | – | – | – | Its name is its identifier |

**Proposed for "needed to publish"**: a name, a brand, a type and one picture.

## Pictures

| Slot | What it must show | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- |
| Product `media.card` | The pattern: its drawing or its render, as the maker publishes it | 900 px (Arch's are 943 × 1167) | One | The pattern's profile in words; a drawing named as a drawing |
| `gallery[]` with `finishes[].image` | The pattern in a decor | 1200 px | One per decor shown | The pattern and the decor |
| A decor's sample | The veneer or finish sample | 600 px (the carousel's are 888 × 1230) | One per decor | Empty |
| Collection rooms | The line installed | 1600 px | One to several | The scene, and the line and pattern a caption names |

## Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| The pattern's sheet | The values above | On request |
| The line's sheet (all patterns) | The same, the materials page | On request |
| The Techno Veneers catalogue | The decors | On request |

## Never collected

Prices, stock, delivery times, discounts and ratings; brand-wide certificates as a pattern's property (FSC, EPD, ISO
are 4Design's, not a pattern's, and their numbers disagree between two of its documents).

## What the schema and the digest would need (proposals, not built)

1. **Panel kinds per pattern**: kind, standard size and finished thickness, from the pattern's sheet, as the product's
   `formats[]` rows (`label` the kind, `format` the size, `thickness`). Today they are left out and the record shows
   the line's sizes only.
2. **The build-up** (fabric, supports, balancing material): spec fields of `wall-panels`, if the approved design shows
   them; otherwise they stay in the sheet offered for download.
3. **The decors**: no schema change. They wait for 4Design to say which decors each line takes (13 on the pages, 16 on
   the Techno Veneers sheets, 14 on Bark's): a question for the maker, through the owner.
4. **The group** («Techno Veneers», «Decorative lines») is written today as every pattern's `type`. If the category page
   groups lines by it, a collection field may be wanted; the design decides.

## The survey: today's records against this list

88 products (patterns) in 7 collections (lines), one maker (4Design), all `status: review`. Counted from `content/` on
15 December 2026.

| Line | Patterns | Bending radius | Finish thickness | Mill spacing | Card facts | Technical sheet | Decors | Code | Summary |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| Arch | 18 | 18 | 17 | 17 | 18 | 18 | 0 | 0 | 0 |
| Wave | 17 | 17 | 17 | 15 | 17 | 17 | 0 | 0 | 0 |
| Milled | 16 | 16 | 16 | 16 | 16 | 16 | 0 | 0 | 0 |
| Geometric cover | 7 | 0 | 0 | 7 | 7 | 7 | 0 | 0 | 0 |
| Deco laser | 16 | 16 | 0 | 0 | 0 | 0 | 0 | 0 | 0 |
| Quadra | 7 | 7 | 0 | 0 | 0 | 0 | 0 | 0 | 0 |
| Bark | 7 | 7 | 0 | 0 | 0 | 7 | 0 | 0 | 0 |
| **All** | **88** | **81** | **50** | **55** | **58** | **65** | **0** | **0** | **0** |

The lines: substrates and finish types 7 of 7; sizes 6 of 7 (Bark's withheld: its page and sheet disagree); bending
radius 6 of 7; how it is supplied 4 of 7; uses 6 of 7 («wall»); a sheet offered 7 of 7; a room photograph 7 of 7; decors
0 of 7 (withheld, 13 samples collected).

**The biggest gaps**: no decor anywhere, by the maker's own contradiction, not by a failed collection; no pattern says
which panel kinds and sizes it is made in, though its sheet prints them; no photograph of a pattern in a decor; 23
patterns (Deco laser, Quadra) have no sheet of their own; no pattern has a description, as the maker prints none.
