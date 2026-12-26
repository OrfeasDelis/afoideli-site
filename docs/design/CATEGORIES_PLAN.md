# The categories plan

**Since D-216 (22 December 2026) no family of its own is planned for a collection or a category page.** The owner asked for one
template: every collection but the taps', the sanitary ware's and the kitchens' is drawn by `tile-collection`, and every
category without a listing of its own by `catalogue-category`. The rows below keep the pilots and the records' state.

The owner's instruction of 15 December 2026: "ok let's finish the layout of all categories and then lock everything
scraping and design wise" (D-092). Every remaining page family, in his order, goes through the seven steps of
`docs/page-workflow.md`: GPT in Codex designs it, Claude builds it and locks it. A family is done when its lock is merged.

This is a pointer document. **Where things stand is `docs/STATE.md`**, the one place that says it. Each family's build
brings the status column below up to date and nothing else here; the numbers of records are those of 15 December 2026.

## How it is ordered

His words: "d then b then c then a and then the rest, natural materials, wooden floors, sunbreaks, kitchens,
wellness", where a = wall panels, b = sanitary, c = furniture, d = the tiles category page. Within a category the
families go category page, collection page, product page, as the taps went.

| His word | Category in `content/taxonomy/categories.json` | How it was mapped |
| --- | --- | --- |
| d, the tiles category page | `tiles` | His choice's own words |
| b, sanitary | `sanitary` («Είδη υγιεινής», "Sanitary ware") | By name |
| c, furniture | `furniture` («Έπιπλα μπάνιου», "Bathroom furniture") | By name |
| a, wall panels | `wall-panels` («Πάνελ τοίχου», `proposed`) | By name |
| natural materials | `natural-materials` («Φυσικά υλικά», `proposed`) | By name |
| wooden floors | `parquet` («Παρκέ», "Parquet") | The only category of wooden floors |
| sunbreaks | `shading` («Σκίαστρα», "Sunbreaks") | Its English label is his word |
| kitchens | `kitchens` | By name |
| wellness | `wellness` | By name |
| (not named) | `accessories`, `radiators`, `mirrors` | After wellness, by the size of their records, until he says otherwise (D-092, reading a) |
| (not named) | `enclosures` | No record: no family until it has one (D-071) |

**Family slugs** follow D-071, the category's name in the singular as `tile-` and `tap-`. Every family's proposal is
`docs/design/proposals/<family>/` on the branch `design/<family>-gpt` (`design/<family>-v2-gpt` for a v2 redesign, D-178); its lock is `docs/locks/<family>.md`.

## What draws these pages today

- **Category pages**: the theme's pack (`web/wp-content/themes/afoideli/data/`, the owner's "design pilots v10", D-016)
  holds a page for every category, `/categories/<id>/`, and four sub-category pages: `tiles/terracotta`,
  `sanitary/washbasins`, `sanitary/wc`, `natural-materials/natural-terrazzo`. The taps category is drawn from the
  records (D-060).
- **Collection and product pages**: the pack holds the pages of one pilot collection per category
  (`docs/design/PILOTS.md`) and their 110 products. Every other collection and product the plugin imports is shown as a
  plain WordPress post in the frame (`single.php`). The tile and tap families take over from both through the router's
  `afoideli_family_route` (`inc/router.php`).

"Pack" below means the page is the pack's; "post" means a plain WordPress post. A family's build takes its pages out of
the pack (`docs/page-workflow.md`, "The pack only shrinks").

## The plan

Status: **–** not started; **collect defined** (its "what to collect" written ahead, D-072, point 3); **designed** (its
proposal merged); **built** (its build merged); **locked** (its lock merged).

| # | Family | Records it draws | Suggested pilot, and why | Drawn today by | What to collect | Status |
| ---: | --- | --- | --- | --- | --- | --- |
| 1 | `tile-category` | None of its own (D-062); lists 148 collections and 551 products of 6 makers | The category, with Florim SensiTerre as the example collection: the tile collection's and the tile product sheet's pilot, so the cards it shows are the locked ones | Pack: `/categories/tiles/`, `/categories/tiles/terracotta/` | None of its own: it reads what `tile-collection.md` and `product-sheet.md` collect | **locked** (design #37, build #38, lock D-099) |
| 2 | `sanitary-category` | None of its own; lists 4 collections and 51 products of 2 makers | The category, with Ceramica Cielo Itaca as the example collection (below) | The template (D-101): `/categories/sanitary/` and its four sub-categories | None of its own; `collect/sanitary.md`; the products' `kind`, `mounting`, `subs` (D-100) | locked (D-102) |
| 3 | `sanitary-collection` | 4 collections | `ceramica-cielo-itaca`: 18 products across WC, bidet, washbasins, cabinets and fittings (every sub-category but baths), 27 finishes with samples, the only finish photographs in the category, related pieces, files; the pack's pilot. Kept by hand, not collected again | The template (D-109) | [`collect/sanitary.md`](collect/sanitary.md); the lock's part 1 | locked (design #49, build #53, lock D-110) |
| 4 | `sanitary-product` | 51 products | `ceramica-cielo-itaca-wall-hung-rimless`: a WC, the most common piece, with dimensions, a code, 21 finishes in three groups, 2 finish photographs, 4 files, 3 related pieces. To check beside it: `ceramica-flaminia-app-ap118g` (a code per finish, weight, standard, a maker's note) and `ceramica-cielo-teseo-140-wall-hung-washbasin` (no key fact: the record that holds little) | The template (D-111) | [`collect/sanitary.md`](collect/sanitary.md); the lock's part 1 | locked (design #50, build #55, lock D-112) |
| 5 | `furniture-category` | None of its own; lists 5 collections and 43 products of 4 makers | The category, with Inda Testadura as the example collection | Pack: `/categories/furniture/` | None of its own; `collect/furniture.md` | – |
| 6 | `furniture-collection` | 5 collections | `inda-testadura`: 21 models, the most of any, each with finishes and samples, a technical sheet on 19, a series palette of 56. Edge cases to check: Zebis Smile (compositions, charts, no finish per model), Antonio Lupi Street (configurations, no product), Ares (one unit) | Pack: Ceramica Cielo Ares. Post: 4 | [`collect/furniture.md`](collect/furniture.md) | collect defined |
| 7 | `furniture-product` | 43 products | `ceramica-cielo-ares-cabinet-unit-with-washbasin`: the typical piece, a cabinet with its washbasin, with a measure, 50 finishes in three groups by part, a technical sheet and room photographs; the pack's pilot. To check beside it: an Inda model (`inda-testadura-alicudi`) and a Zebis composition (`zebis-matrix-070`) | Pack: Ares's 1. Post: 42 | [`collect/furniture.md`](collect/furniture.md) | collect defined |
| 8 | `wall-panel-category` | None of its own; lists 7 collections and 88 products of 1 maker | The category, with 4Design Arch as the example collection | Pack: `/categories/wall-panels/` | None of its own; `collect/wall-panels.md` | – |
| 9 | `wall-panel-collection` | 7 collections | `4design-arch`: 18 patterns, every line fact (substrates, sizes, radius, finish types, how supplied), room photographs; the pack's pilot | Pack: Arch. Post: 6 | [`collect/wall-panels.md`](collect/wall-panels.md) | collect defined |
| 10 | `wall-panel-product` | 88 products | `4design-arch-s15p28`: all three key facts, card facts, its own sheet and drawing, as 16 of Arch's 18 | Pack: Arch's 18. Post: 70 | [`collect/wall-panels.md`](collect/wall-panels.md) | collect defined |
| 11 | `natural-material-category` | None of its own; 1 collection | The category, with Euval Matheria | Pack: `/categories/natural-materials/`, `/natural-terrazzo/` | None of its own | – |
| 12 | `natural-material-collection` | 1 collection (Euval Matheria) | `euval-matheria`, the only one: 9 colours, a technical table, 11 files | The template | The lock's part 1 | on the one collection template (D-216) |
| – | `natural-material-product` | No product: no family until it has one (D-071) | – | – | – | – |
| 13 | `parquet-category` | None of its own; 1 collection | The category, with Original Parquet Impregnati | Pack: `/categories/parquet/` | None of its own | – |
| 14 | `parquet-collection` | 1 collection | `original-parquet-impregnati`, the only one: 9 colours, formats | The template | The lock's part 1 | on the one collection template (D-216) |
| – | `parquet-product` | No product: no family until it has one | – | – | – | – |
| 15 | `shading-category` | None of its own; 1 collection, 1 product | The category, with Mutina Emisferi | Pack: `/categories/shading/` | None of its own | – |
| 16 | `shading-collection` | 1 collection | `mutina-emisferi`, the only one: colours, formats, a technical table | The template | The lock's part 1 | on the one collection template (D-216) |
| 17 | `shading-product` | 1 product | `mutina-emisferi-element`, the only one: 7 key facts, 3 finishes each with its photograph | Pack | Not yet | – |
| 18 | `kitchen-category` | None of its own; 1 collection, 9 products | The category, with Scavolini Poetica | The template, in the `catalogue-category` lock | The kitchen collection's lock | locked (design #159, build #163, D-231) |
| 19 | `kitchen-collection` | 1 collection | `scavolini-poetica`, the only one: 155 finishes of 15 door types and the structure, compositions | The template | The lock's part 1 | locked (design #108, build #120, lock D-205) |
| 20 | `kitchen-product` | 9 compositions | `scavolini-poetica-3-1` and `scavolini-poetica-1` | The template | The kitchen collection's lock, and its own part 1 | locked (design #159, build #164, lock D-234) |
| 21 | `wellness-category` | None of its own; 1 collection, 4 products | The category, with Effe Yoku | Pack: `/categories/wellness/` | None of its own | – |
| 22 | `wellness-collection` | 1 collection | `effe-yoku`, the only one | Pack | Not yet | – |
| 23 | `wellness-product` | 4 products | `effe-yoku-sh` (sauna, hammam and shower): 4 key facts, 8 finishes, 5 pictures | Pack | Not yet | – |
| 24 | `accessory-category` | None of its own; 3 collections, 29 products (19 Zucchetti of no collection) | The category, with Decor Walther Brownie | Pack: `/categories/accessories/` | None of its own | – |
| 25 | `accessory-collection` | 3 collections | `decor-walther-brownie`: the pack's pilot, the most products of the three (4) | Pack: Brownie. Post: Crystal, Stone | Not yet | – |
| 26 | `accessory-product` | 29 products | `zucchetti-z95340`: 27 finishes, each with its own photograph, 4 files | Pack: Brownie's 4. Post: 25 | Not yet | – |
| 27 | `radiator-category` | None of its own; 1 collection, 11 products | The category, with Tubes Terre | Pack: `/categories/radiators/` | None of its own | – |
| 28 | `radiator-collection` | 1 collection | `tubes-terre`, the only one | The template | The lock's part 1 | on the one collection template (D-216) |
| 29 | `radiator-product` | 11 products | `tubes-terre-electric-h140`: the radiator itself, 7 key facts, 5 finishes | Pack | Not yet | – |
| 30 | `mirror-category` | None of its own; 1 collection | The category, with Antonio Lupi Collage | Pack: `/categories/mirrors/` | None of its own | – |
| 31 | `mirror-collection` | 1 collection | `antonio-lupi-collage`, the only one | Pack | Not yet | – |
| – | `mirror-product` | No product: no family until it has one | – | – | – | – |
| – | `enclosures` | No record: no family until it has one | – | Pack: `/categories/enclosures/` | – | – |

Rows 24 to 31 wait for the owner's word (D-092, reading a). The brand, showroom, home and listing pages are not in this
plan (D-092, reading d).

"What to collect" is written ahead for the next three categories that have records, as D-072, point 3 asks, and for the
following ones before each is designed. Each lives in `docs/design/collect/<category>.md` until its family's lock takes
it as its part 1 (D-092).

## The designer's messages

The owner pastes one message to GPT in Codex for one family (`docs/page-workflow.md`, step 1). Each names the family,
its example, its branch and what to collect, and in a line or two what the page must let a visitor do with what the
records hold. The look and the layout are the designer's.

### 1. The tiles category page

> Design the tiles category page. Family: `tile-category`. Pages: `/categories/tiles/` and `/en/categories/tiles/`, with
> its sub-category pages such as `/categories/tiles/terracotta/`. Example: the whole category, with Florim SensiTerre
> (`florim-sensiterre`) as the example collection. Branch: `design/tile-category-gpt`. What to collect: the page has no
> records of its own; it shows what `docs/locks/tile-collection.md` and `docs/locks/product-sheet.md` collect (part 1 of
> each); the plan is `docs/design/CATEGORIES_PLAN.md`.
> The page must let a visitor find a tile among 148 collections and 551 products of 6 makers: by look (the
> sub-categories the records carry: stone 34, concrete 13, marble 13, wood 5, metal 4, terracotta 4, decorative 4 and
> four smaller; 65 collections have none), by maker, and by the colours, surfaces and sizes the tile records hold; then
> go to the collection or the product, or save it.

### 2. The sanitary category page

> Design the sanitary ware category page. Family: `sanitary-category`. Pages: `/categories/sanitary/` and
> `/en/categories/sanitary/`, with its sub-categories (WC and bidets, washbasins, baths). Example: the whole category,
> with Ceramica Cielo Itaca (`ceramica-cielo-itaca`) as the example collection. Branch: `design/sanitary-category-gpt`.
> What to collect: `docs/design/collect/sanitary.md` (the page has no records of its own: it shows what the collection
> and product records hold).
> The page must let a visitor find a piece among 4 collections and 51 products of 2 makers by what it is (WC, bidet,
> washbasin, seat, washbasin with cabinet, fitting) and how it is mounted, as each type line says, by maker and
> collection, and by finish (every product lists its finishes, each with a sample); then go to the collection or the
> product. No bath is in the records yet.

### 3. The sanitary collection page

> Design the sanitary collection page. Family: `sanitary-collection`. Example: Ceramica Cielo Itaca,
> `/collections/ceramica-cielo-itaca/` (`content/collections/ceramica-cielo-itaca.json` and its 18 products). Also look
> at Ceramica Flaminia App (`ceramica-flaminia-app`) and Ceramica Cielo Teseo (`ceramica-cielo-teseo`). Branch:
> `design/sanitary-collection-gpt`. What to collect: `docs/design/collect/sanitary.md`.
> The page must let a visitor see the series in its rooms, who designed it and its finishes with their samples, and go
> through its pieces by kind (WC, bidet, washbasin, cabinets and fittings), with each piece's size and code where the
> records hold them; then ask about the series, a piece or a file.

### 4. The sanitary product page

> Design the sanitary product page. Family: `sanitary-product`. Example: Itaca's wall-hung WC, rimless,
> `/products/ceramica-cielo-itaca-wall-hung-rimless/` (`content/products/ceramica-cielo-itaca-wall-hung-rimless.json`).
> Check it also with Flaminia's APP goclean wall-hung WC (`ceramica-flaminia-app-ap118g`: a code for every finish,
> weight, standard, a maker's note) and with Teseo 140 wall-hung washbasin (`ceramica-cielo-teseo-140-wall-hung-washbasin`:
> no key fact). Branch: `design/sanitary-product-gpt`. What to collect: `docs/design/collect/sanitary.md`, with its
> finish collection rule.
> The page must let a visitor choose a finish from the piece's own list (grouped by part where the maker groups them),
> see its sample and its own code where the maker prints one, and see the piece in that finish where a photograph
> exists (16 of 1,122 finishes have one today; otherwise the piece's own picture); read its type, size, code, weight,
> standard and the maker's notes where the record holds them; see what goes with it (its seat, its pair); and ask for it
> or its files (technical sheet, instructions, 2D and 3D).

## The v2 messages

For the redesign of the locked families in the v2 language (D-178). The owner pastes one message to GPT in Codex per
family, tiles first. Each family's v1 proposal folder is replaced by the v2 one.

### v2-1. The tile collection page

> Design the v2 tile collection page. Family: `tile-collection` (locked: `docs/locks/tile-collection.md`). Pages:
> `/collections/<id>/` and `/en/collections/<id>/` for every tile collection. Example: Florim SensiTerre
> (`florim-sensiterre`). Check it also on Florim I Filati (`florim-i-filati`, 34 colours), Kronos Rocks
> (`kronos-rocks`, 2 colours and no surface pictures) and WOW Design Icon (`wow-design-icon`; WOW is the second
> maker, with 55 collections). Branch: `design/tile-collection-v2-gpt`, from the newest `main`; pull request
> `Design: tile-collection v2 (GPT)`.
> This is a full redesign in the site's v2 language: the merged design in `docs/design/proposals/frame/` (Manrope,
> earthy paper, black contrast, spacing, restrained motion, image crops) and the header, menu, footer, home, brand and
> Moodboards pages built from it on `main`. Today's page is v1 inside that frame. Rethink how the page works, not only
> how it looks. Take the look from `docs/design/proposals/frame/` and the current page from
> `docs/design/proposals/tile-collection/`, and replace that folder's files with yours. The lock was approved: list
> every part of it your design changes under "Rules this changes".
> What must still hold: the visitor chooses colour, surface and size, and the tile picture follows the choice (D-038,
> "When selecting grana/rigatini etc i need the photos to also switch"); Save, «Add to board» for Moodboards, and an
> enquiry about the collection, an article or a file; the products as cards linking to their pages; the facts (sizes,
> surfaces, thicknesses, uses, codes) as text and labelled tables in the HTML. What to collect stays part 1 of the
> lock; a section that needs more is drawn with «ΔΕΙΓΜΑ» / SAMPLE and listed under "Needs a field".

### v2-2. The tiles category page

> Design the v2 tiles category page. Family: `tile-category` (locked: `docs/locks/tile-category.md`). Pages:
> `/categories/tiles/` and `/en/categories/tiles/`, with each look's page, such as `/categories/tiles/marble/`.
> Example: the whole category, with Florim SensiTerre (`florim-sensiterre`) as the example collection; check a look's
> page too. Branch: `design/tile-category-v2-gpt`, from the newest `main`; pull request
> `Design: tile-category v2 (GPT)`.
> A full redesign in the site's v2 language, as for the tile collection page: the look from
> `docs/design/proposals/frame/` and what was built from it, today's page from `docs/design/proposals/tile-category/`,
> whose files you replace. List every part of the lock your design changes under "Rules this changes".
> What must still hold: a visitor finds a tile among 148 collections of six makers by look (the looks are the same
> pages the menu's Feel tab links, D-131), by maker, and by colour, surface and size the records hold, or by a name;
> then goes to the collection or the product, saves it or adds it to a board. Every card is reached by a plain link,
> and a long list shows a first batch and a link to the next (`docs/rules/performance.md`), never the whole catalogue
> at once.

### v2-3. The tile product sheet

> Design the v2 tile product page. Family: `product-sheet` (locked: `docs/locks/product-sheet.md`). Pages:
> `/products/<id>/` and `/en/products/<id>/` for every tile, decor and mosaic. Example: SensiTerre Modulo listello
> (`florim-sensiterre-modulo-listello`); check it also with SensiTerre Cubo (`florim-sensiterre-cubo`) and a WOW
> Design product. Branch: `design/product-sheet-v2-gpt`, from the newest `main`; pull request
> `Design: product-sheet v2 (GPT)`.
> A full redesign in the site's v2 language, as for the tile collection page, and of a piece with the v2 tile
> collection page if it is merged by then: the look from `docs/design/proposals/frame/`, today's page from
> `docs/design/proposals/product-sheet/`, whose files you replace. List every part of the lock your design changes
> under "Rules this changes".
> What must still hold: the visitor chooses the article (colour, surface, size, thickness) and sees the tile in it;
> reads its facts and codes as text and labelled tables; reaches its collection and maker; saves it, adds it to a
> board, and asks about it or its files.

