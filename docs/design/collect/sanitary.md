# What to collect: sanitary

Written ahead on 15 December 2026 (D-072, point 3; D-092), before sanitary's pages are designed. It becomes part 1,
"What to collect", of the locks `sanitary-collection` and `sanitary-product` when those families are built; from then
on the lock holds and this file only points to it. Until then a collector of a sanitary collection reads this file and
`scraping/README.md`. The category page (`sanitary-category`) has no records of its own (D-062): it shows what the
collection and product records hold.

**The collection's part is now `docs/locks/sanitary-collection.md`, part 1 (D-109)**: its rules, learned on Ceramica
Cielo and holding for every sanitary maker (installation from the maker's words, a finish's part and material from its
heading, the maker's own round sample, a finish's photograph tied by evidence and checked against its caption, codes
and sizes as printed), its facts, pictures and documents. Read it first. The section "Facts of the collection" below
is kept as it was written, for its survey; where the two differ, the lock holds. The product's facts stay here until
the product page is locked; it is locked (`docs/locks/sanitary-product.md`, D-112), and its part 1 holds the product's own rules.

The owner said sanitary "is quite complete information wise" (D-072). This file does not ask for anything to be
collected again: it says what every sanitary collection and product must carry from now on, what the schema and the
digest already take, and how today's records measure against it (below, "The survey").

**Paths.** "Collector" is a path of `data/collected.json` (`collected:`, `CollectedSchema` in
`scripts/lib/digest/schemas.ts`), "Sidecar" a path of `data/site.json` (`sidecar:`), "Spec" a field of `sanitary` in
`scraping/schemas/categories.json` (`specs:sanitary.<key>`). **NEW** marks what no contract or record field holds today:
a proposal for the owner, not built.

**Sources read for this file.** Every collection and product record of the category (4 and 51); the collected files and
sidecars of Ceramica Cielo Enjoy and Teseo and Ceramica Flaminia App, with their notes. Not read: the raw pages, the
pictures and the documents (`raw/`, `images/`, `documents/` are not in Git); any maker's site. Itaca has no collected
file: its records are kept by hand (its record's `unknown`).

## The sanitary finish collection rule

The owner's rule for taps (D-073, point 5; `docs/locks/tap-product.md`), carried to sanitary ware. An **option** of a
sanitary piece is each combination the maker offers of:

- its **version**: size (Enjoy's washbasin 50 or 60), overflow or none (Itaca «ITLAO», «ITLAOTR»), tap hole or none
  and on which side (Teseo «TSLS75», «TSLS75SF»), rimless, right or left (Itaca's cabinets and fittings), floor or wall
  drain, wall-hung or on top where one code is sold both ways;
- its **finish by part**: the ceramic glaze of the washbasin, WC or bidet; the lacquer or wood of a cabinet, shelf or
  fitting; the seat's material.

The rule, for every collection and every refresh:

1. **Find the actual choices.** Visit every product the collection lists, and count them against the maker's own list
   (Enjoy's collector read 12 of the 21 its page lists: the other 9 are a gap until collected or left out by the
   owner). Open every version and every finish list of each product; where the maker groups finishes under headings
   (Cielo's «Essential colours», «Le Terre di Cielo», «Le Acque di Cielo»; washbasin, lacquered cabinet, wooden
   cabinet), keep the heading and which part it is for. Collect only the finishes the maker lists for that product:
   never the collection's palette for every piece (Enjoy's back-to-wall WC and bidet offer 9 of its 25), never two
   lists multiplied.
2. **Capture each option once**, with the product, the version's printed article code, each part's printed finish name
   and code where the maker prints one (Flaminia «AP118GSCP»; Cielo prints none: a swatch file's letters are not a
   code), the swatch, and **the photograph of that exact piece in that finish** where the maker shows one, with the
   address, the day and the evidence that ties the photograph to the finish.
3. **Tie the photograph to its finish** as for taps: facts in `products[].finishes[]`, the photograph in
   `products[].images[]`, `{ finish, image, proof }` in `products.items.*.finishImages[]`. A swatch, a room photograph
   in another colour or another product's picture never stands in. A missing fact goes to `unknown`, a conflict between
   the page and the sheet to `flags` (Teseo's «TSLS75» against «TSLS75SF»).
4. **Check the coverage on every run**: the maker's products, versions and finishes against what was collected, and
   `npm run coverage -- --collection=<id> --since=origin/main` once the locks exist (D-091). A request that failed, a
   page a robots.txt closes (Cielo's configurator, where its per-colour renders are) or a picture that did not load is
   no evidence that a finish or a version was discontinued: it is written down and collected another way (the owner's
   computer, or the maker).

## Facts of the collection (`sanitary-collection`)

Superseded by `docs/locks/sanitary-collection.md`, part 1 (D-109); kept for the survey.

| Fact | Record field | Where makers print it | Collector | Sidecar | Spec | Today | When absent |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Name, maker | `name`, `brand` | The series page's title | `collection.name` | `brand:name` | – | Schema, digest | Not published |
| Category, sub-category | `category`, `sub` | The maker's menu («wall-hung washbasins») | – | `category`, `sub` (`wc`, `washbasins`, `baths`) | – | Schema, digest | The category alone |
| One sentence, introduction | `summary`, `intro` | The series text | `collection.intro[]`, `.features[]` | `copy.summary`, `copy.intro` | – | Schema, digest | Not published (the schema requires them) |
| Designer | `keyFacts[]` «Designer» | «design …» on the series page | `collection.designer` | – (the digest writes it) | – | Schema, digest | Left out |
| Fact lines | `facts[]` | The series page | `collection.features[]` | `facts` | – | Schema, digest | Left out |
| The finishes of the series | `colours[].id`, `.name`, `.swatch`, `.group` | The finish chart, the product pages | `collection.finishes[].name`, `.code`, `.swatch`, `.group` | `options` (`finishes`), `optionImages`, `optionNames` | – | Schema, digest | No finish section; a finish without a sample shows its name |
| The products, by kind | products whose `collection` is the record; their `type`, `use` | The series page's product list | `products[]` | – | – | Schema, digest | – |
| Room photographs | `media.card`, `.hero`, `.portraits`, `.wide` | The series gallery | `collection.images[]` (kind `ambient`) | `media` | – | Schema, digest | The placeholder |
| Files | `downloads[]` | The series' catalogue, care sheet, 2D/3D archive | `collection.documents[]` | `downloads[]` | – | Schema, digest | Left out |
| A configurator | a slot (`docs/locks/README.md`) | Itaca's configurator | – | – | – | Pack only (Itaca); not in the records | Left out |

## Facts of the product (`sanitary-product`)

| Fact | Record field | Where makers print it | Collector | Sidecar | Spec | Today | When absent |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Name, maker | `name`, `brand` | The product page's heading | `products[].name` | `brand:name` | – | Schema, digest | Not published |
| Type | `type.el`, `type.en` | The category line over the name («wall hung wc & bidet»), always | `products[].type` | `products.typeLines`, `products.items.*.type`, `glossary` | – | Schema, digest | Not published |
| Use (WC, bidet, washbasin, seat) | `use[]` | The type line | `products[].type` | `products.uses` | – | Schema, digest | Grouped by its type's words |
| Article code | Key fact «Code» or «Article codes» | The product page (Enjoy, Flaminia), the sheet | `products[].code`, `products[].specs[]` | `products.specs` → `articleCodes`; `products.items.*.code` | `articleCodes` | Schema, digest; one code per product | No code line; the request names the product |
| Codes by part (washbasin, cabinet, shelf) | – | Teseo, Ares, Ermes print «Washbasin ASLAI, ASLAISF (without tap hole); Cabinet ASMTL, ASMTE» | `products[].parts[]` (written by Cielo's collector, outside the contract) | – | – | **NEW**: the collector's contract and the digest (today in `unknown` only) | In `unknown` |
| Versions (overflow, tap hole and side, rimless, left or right, size) | Today `features[]` (Itaca, kept by hand) or a key fact's label («Tap hole on the left, article codes») | The product page's code lines, the sheet | `products[].features[]`, `products[].specs[]` | `products.features` | `tapHoles`, `overflow` | Partly: as text, not as choices | Left out |
| Dimensions | Key fact «Dimensions», or one per part («Washbasin», «Cabinet») | One line on Cielo's pages («cm 53 x 37 x 26 h»); only in the drawings at Flaminia | `products[].specs[]` | `products.specs` → `dimensions` | `dimensions` | Schema, digest | No line; a size read off a drawing is not shown (question for the owner) |
| Mounting | Key fact «Mounting» | In the type line at both makers, never as a labelled spec | `products[].specs[]` | `products.specs` → `mounting` | `mounting` | Schema; no record holds it | Read from the type only by a page's rule, never written |
| Drainage, tap holes, overflow | Key facts | Flaminia's sheets («Overflow and tap holes», a drain range on a drawing); Itaca's code lines; Enjoy in a sentence | `products[].specs[]` | `products.specs` | `drainage`, `tapHoles`, `overflow` | Schema, digest | Left out |
| Capacity | Key fact «Capacity» | A bath's sheet | `products[].specs[]` | `products.specs` | `capacity` | Schema; no bath is collected | Left out |
| Weight | Key fact «Weight» (by part where printed) | Flaminia's sheets; Teseo's sheets per part | `products[].specs[]` | `products.specs` → `weight` | `weight` | Schema, digest | Left out |
| Standard | Key fact «Standard» | Flaminia's sheets («UNI EN 997») | `products[].specs[]` | `products.specs` → `standard` | `standard` | Schema, digest | Left out |
| Maker's note | Key fact «Note» | Flaminia's sheets (what not to combine) | `products[].specs[]` | `products.specs` → `note` | `note` | Schema, digest | Left out |
| Material | Key fact «Material» | Rarely as a label; «ceramic» in a type line | `products[].specs[]` | `products.specs` → `material` | `material` | Schema; no record holds it | Left out |
| Description | `summary` | The sentence under the name (Enjoy, Flaminia); Teseo prints none | `products[].description` | `products.items.*.summary` | – | Schema, digest | No line («The maker prints no description») |
| Finishes | `finishes[].id`, `.name`, `.swatch`, `.status` | The product's finish list, with samples | `products[].finishes[].name`; the collection's swatches | `optionImages`, `optionNames` | – | Schema, digest | No finish section |
| A finish's code | `finishes[].note` | Flaminia, one per finish; Cielo none | `products[].finishes[].code` | – | – | Schema, digest | The product's code alone |
| A finish's part | `finishes[].group` | Cielo's headings (washbasin, lacquered cabinet, wooden cabinet) | `products[].finishGroups[].heading`, `.finishes[]` | `products.finishGroups.headings` | – | Schema, digest (Itaca holds the heading in `.note`, by hand) | One list |
| A finish's photograph | `finishes[].image` → `gallery[]` | Cielo's configurator renders (closed to crawlers); captions that name a colour | `products[].images[].file` | `products.items.*.finishImages[]` | – | Schema, digest | The product's own picture; never another finish's |
| Combined finishes (washbasin with cabinet) | `finishParts` | A composition's caption («Talco - Rovere Naturale») | – | `products.items.*.finishParts` | – | Schema, digest | One finish list per part |
| Included, sold separately | `scope.included`, `scope.separate` | «Fixing kit art. 9008 included»; seats, siphons, click-clack drains with codes (Teseo's sheet) | `products[].separate[].text` | `products.separate` | – | `scope.separate` by the digest; `scope.included` **NEW** for the digest (D-069, point 1, not built) | Left out; never assumed |
| Goes with (seat, bidet of the pair) | `related[]` | Flaminia's «Complements»; Itaca's pairs | – | `products.items.*.related[]` with proof | – | Schema, digest | Left out |
| Files | `downloads[]` | Technical sheet, assembly instructions, care sheet, 2D and 3D archives | `products[].documents[].title`, `.kind` | `products.documentTitles` | – | Schema, digest | Left out |
| Pictures | `media.card`, `gallery[]` | The product rendered on a plain ground; drawings; rooms | `products[].images[]` (`kind` `product`, `drawing`, `ambient`, `detail`) | `products.imageMode`, `products.imageKinds`, `products.items.*.alts`, `.captions`, `.card` | – | Schema, digest | Not published without a picture (proposed) |

**Proposed for "needed to publish"**, as the tap product's lock: a name, a brand, a type and one picture. The design
decides; the build writes it.

## Pictures

| Slot | What it must show | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- |
| Product `media.card` | The piece alone on a plain ground, as the maker renders it | 800 px, as the tap product's | One | The piece, its type and the finish shown, where the source names it |
| `gallery[]` with `finishes[].image` | The same piece in each finish the maker shows | 800 px | One per finish shown | As the card, with that finish |
| A finish's swatch | The maker's glaze or lacquer sample | 300 px | One per finish | Empty (its name stands beside it) |
| A drawing | The maker's dimensioned drawing, where it publishes one as a picture | As published | Any | Names it as a drawing |
| Collection `media.card`, `.hero`, `.portraits` | Rooms with the series | 1600 px | One to several | The scene, and only the pieces and finishes a caption names |

## Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| Technical sheet (data sheet) | Weight, standard, notes, codes by part and version, drawings | On request |
| Assembly instructions, care sheet, seat care | – | On request |
| 2D and 3D archives (ZIP of DWG, 3DS) | – | On request |
| The series catalogue | The finishes, the versions | On request |

## Never collected

Prices, stock, delivery times, discounts and ratings; pieces per pallet and the declaration of performance's number
(Flaminia's sidecar leaves them out with the reason); the page's head texts (Teseo's `metaTexts`).

## What the schema and the digest would need (proposals, not built)

1. **Codes by part.** A product made of parts (washbasin and cabinet, washbasin and shelf) prints a code per part and
   per version. Today the collector keeps them outside the contract (`products[].parts[]`) and the record shows no code.
   Proposal: `parts[]` in `CollectedSchema` (name, measure, codes with their note) and the digest writing one key fact
   per part («Washbasin, article codes: ASLAI; ASLAISF (without tap hole)»), as `specs` already does for a part's
   measure.
2. **Versions as choices.** Overflow, tap hole, side and size are today a line of text. Proposal: the product's existing
   `formats[]` rows (`label`, `codes`) or a field of their own, so that the page can offer the version as a choice and
   the request can name its code. The design decides whether the page needs it.
3. **What is included.** The digest writes only `scope.separate`. D-069, point 1 asked it to learn `scope.included`
   for taps; the same change serves «Fixing kit … included».
4. **Itaca's finish heading** is in `finishes[].note`, kept by hand; collected again, it takes `finishes[].group` like
   Teseo's. No schema change. (Its records hold `finishes[].group` today; its 16 finish photographs' positions were
   corrected by their captions on 16 December 2026, D-109.)
5. **A built-in bath.** The mounting vocabulary (`lib/content/constants.ts`, `MOUNTINGS`) has no value for a bath built
   into the wall or a niche, so the collection page's «Εντοιχιζόμενες» cannot show. Proposal: `built-in`, when the
   first such bath is collected.

## The survey: today's records against this list

51 products in 4 collections, 2 makers, all `status: review`. Counted from `content/` on 15 December 2026.

| Collection | Products | Code | Dimensions | Weight | Standard | Summary | Finishes (items) | With swatch | With own code | With own photograph | Technical sheet offered | 2D/3D offered | Related |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| Ceramica Cielo Enjoy | 12 | 12 | 12 | 0 | 0 | 12 | 200 | 200 | 0 | 0 | 12 | 0 | 0 |
| Ceramica Cielo Itaca (by hand) | 18 | 7 | 18 | 0 | 0 | 18 | 515 | 515 | 0 | 16 | 18 | 16 | 18 |
| Ceramica Cielo Teseo | 8 | 0 | 5 | 6 | 0 | 0 | 282 | 282 | 0 | 0 | 8 | 0 | 0 |
| Ceramica Flaminia App | 13 | 13 | 0 | 13 | 9 | 13 | 125 | 125 | 125 | 0 | 13 | 13 | 7 |
| **All** | **51** | **32** | **35** | **19** | **9** | **43** | **1,122** | **1,122** | **125** | **16** | **51** | **29** | **25** |

Also: mounting, material and capacity as key facts, 0 of 51; tap holes and overflow, 4 (Flaminia) plus Itaca's
version lines (13 products with a `features[]` line); scope (included or separate), 0; a technical table, 0. Every
product has a type, a picture and at least one finish. The collections: 4 of 4 have a designer, a card and a room
photograph; their 103 finishes all have a swatch; only Teseo has a sub-category.

**Is sanitary "quite complete"?** Partly. It is complete in what identifies and shows a piece: every product has its
type, its picture, its finish list with a sample for every finish (1,122 of 1,122) and its technical sheet named. It
is not complete in what the tap rule asks of a finish and in the technical facts:

- **A finish's own photograph: 16 of 1,122 (1.4%)**, all on Itaca's hand-kept records. Cielo's per-colour renders are
  in its configurator, which its robots.txt closes to crawlers (Itaca's `unknown`); Flaminia's pages were not read for
  them.
- **A finish's own code: 125 of 1,122 (11%)**, all Flaminia's. Cielo prints none, so for 997 finishes there is no code
  to collect: that is the maker's silence, not a gap.
- **Dimensions: 35 of 51.** Flaminia prints its sizes only on drawings (0 of 13); three Teseo 140 products hold none: the page
  prints «cm 143 x 54 x 19 h» and the sheet's drawing 1423, so the measure waits for Cielo (the sidecar's `unknown`).
- **A product code: 32 of 51.** Teseo's codes are by part and not shown (0 of 8); 11 Itaca products print none on the
  page.
- **Coverage of the makers' ranges.** Enjoy's collector read 12 of 21 products; App is 13 pieces of the wider App and
  AppLight range; no bath is collected, so the sub-category `baths` is empty.
- **Itaca is kept by hand** and its technical sheets were not read (its records' `unknown`).

So the records bear out "complete" for the collection page and a product's identity, and not for a product page that
lets a visitor choose a finish and see it, or read a WC's or washbasin's technical facts, beyond Flaminia's sheets.
