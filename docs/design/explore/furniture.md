# Bathroom furniture: the exploration before its pages

Asked by the owner on 17 December 2026, after the sanitary category was locked (D-112): "Lets do an exploration phase
first for bathroom furniture to decide the best architecture". This file sets out how the four makers sell their
furniture, what the records hold of it, how others present it, the architectures that would fit, and the decisions
they need from him. **Decided on 17 December 2026 (D-113):** one product type with four kinds, a
configured system's configurations as rows of its collection; a furniture product page of its own (not the sanitary
engine); a unit with a washbasin listed in both categories; the data first, then the designs. Section 5 keeps the
questions as they were put.

**Read for it.** The collected files of Inda Testadura, Zebis Smile, Antonio Lupi Street (and Collage), Ceramica Cielo
Ares and Ermes (`scraping/*/data/collected.json`, their notes), the 5 collection and 43 product records,
`docs/design/collect/furniture.md`, the three sanitary locks; public pages of Duravit, Scavolini, Ideagroup, Ceramica
Cielo, a retailer (MOHD) and Google's documentation on product variants (sources at the end). Not read: the makers'
catalogues beyond what the collectors read, their configurators' insides, any price.

## 1. Four ways of selling the same thing

| Maker, series | What one buys | What the maker prints | Our records today |
| --- | --- | --- | --- |
| **Ceramica Cielo** Ares, Ermes | **A unit**: a cabinet with its washbasin, one size | One size line («cm 80 × 55 × 88 h»), codes by part (washbasin ASLAI / ASLAISF without tap hole; cabinet ASMTL lacquered / ASMTE wood), finishes in three groups by part (27 ceramic, 19 lacquer, 5 wood), a link to Cielo's configurator | 1 product each, with size and finishes; the codes by part sit in `unknown` |
| **Inda** Testadura | **A system and a top**: a frame structure in 56 finishes, an optional cladding in 42, a type (integrated top or free console), and one of 25 compatible tops | Each top its own page: type line, finishes with samples, a sheet with a code table by width (61 to 160.4) and gloss or matt: 144 codes on 11 sheets; the furniture itself has no size, module or drawer printed | 21 products, the tops; no code, no size; the system's finishes not on the collection |
| **Zebis** Smile | **A composition**: base, drawer, top, named washbasin, mirror, photographed in one colour | One Greek line naming each part and its colour code («ΒΑΣΗ … ΛΑΚΑΣ 7036 ΜΑΤ … ΕΠΙΦΑΝΕΙΑ SOLID 12mm – ΝΙΠΤΗΡΑΣ … TOP 046 – ΚΑΘΡΕΠΤΗΣ ΦΩΤΙΖΟΜΕΝΟΣ»); 53 colour codes in four material charts; sizes only in drawings; which colours each model takes, not printed | 20 products with a summary and pictures; no finish, size or code |
| **Antonio Lupi** Street | **A configuration of a system**: a console (depth 40 or 47) with one or two sink modules | 44 configurations on the technical sheet, each an article line («STREET240 prof. 40 + STREET4045/STREET4054») with its sink (off-centre, centred, double, with canal, top with backsplash), its fitting (within walls, closed sides) and a left version; material «marble from our samples or Moodlight»; 137 room photographs captioned by version (H. 50, H. 65, H. 90, Living) | The collection; no product; photographs held (robots.txt) |

Two things follow. **The word "product" means four different things** across four makers, and a page built for one
of them misreads the others. **The sanitary vanity is the furniture unit**: Itaca 128 (sanitary, `kind: vanity`) and
Ares (furniture) are both a washbasin with its cabinet, chosen part by part; Cielo files both under «furnitures»,
and a retailer sells Itaca 128 as a piece of bathroom furniture.

## 2. How others present it

- **By series, then by unit in widths.** Duravit's series pages lead with the rooms and the designer, then the vanity
  units, offered in several widths and depths; the console and its base units are combined.
- **By composition.** Scavolini presents its bathrooms as complete compositions, each a numbered or named set; on
  Architonic, Ideagroup's Dogma is a list of compositions («Dogma 19_2023»), each with its overall width and depth and
  one line naming its parts and their finishes («Rovere Mattone base units … Umbra Stoneware top with integrated
  washbasin … "Pigreco" mirror»). Our Zebis models are this.
- **By configurator.** Cielo, Duravit and others send the visitor to a configurator of their own for the full range
  of widths, parts and finishes; the sites around them show the photographed sets and the series.
- **Retailers** (MOHD) sell each set as a product page with its overall size, whatever the maker calls it: «Kyros
  composizione lavabo e mobile bagno, L 78.5 – P 50 – H 85 cm».
- **For search engines**, a piece offered in several widths or finishes is one product with variants: Google reads
  `ProductGroup` with `hasVariant` and `variesBy` (size, colour, material), on one page or several. Nothing sold need be
  stated; our pages already state no offer.

## 3. The architectures

### The records: what a product is

| | A. As today: whatever the maker has a page for | B. One product type, four kinds, the variants inside **(recommended)** | C. A configurator: modules and rules |
| --- | --- | --- | --- |
| What a product is | A unit, a top, a composition, or nothing | Each record says its `kind`: `unit` (Ares, Ermes, Itaca 128), `top` (Inda's tops), `composition` (Zebis), `module` (a base, tall unit or mirror sold alone, later). Widths, depths and their codes are the product's `formats[]` rows; a unit's codes are by part | Every module, every rule of what fits with what, every code |
| A configured system (Street) | Nothing | **Not a product**: its configurations are rows of a table on its collection page (a new collection field), each with its article line, sink, fitting and version; a visitor asks for one | Each configuration a product |
| A system's own finishes (Inda's frames, cladding) | Lost | On the collection, grouped by part (frame, cladding), as a series palette | In the rules |
| Data we have for it | Yes, and it reads wrong | Yes: Inda's 144 codes and Cielo's codes by part are collected; Zebis's parts are in its lines; Street's 44 rows are collected | No: no maker publishes the rules; we would invent them |
| Cost | None now; every page pays later | A schema step (version 5) and the digest learning four things; the four series digested again | Months, and kept by hand |
| Risk | The category cannot filter, the pages are four special cases | Low: the sanitary engine already chooses by part | Wrong combinations shown as valid |

### The pages: how many families

| | 1. Three furniture families of their own, as planned | 2. One bathroom-piece engine, two categories **(recommended)** |
| --- | --- | --- |
| Product page | A new `furniture-product` template | The locked sanitary product page grows into the template of every bathroom piece with parts: its palettes by part, its preview, its codes per finish; it learns widths (a width picker writing `?w=`, the code following width and finish), a composition's parts list and what is included. The furniture product family is that template with its own lock |
| Collection page | A new template | One template with three shapes, each shown where the record holds it: a series of units or tops (rooms, designer, the series palette by part, the models), compositions (each photographed set with its parts and its material charts), a configured system (the rooms by version and the table of configurations, filterable by sink and fitting) |
| Category page | A new template | The sanitary category's listing, with furniture's own filters: kind, mounting, width, maker, collection |
| A vanity in two categories | Itaca 128 in sanitary only; Ares in furniture only | A unit with a washbasin is listed in both categories, with one page and one address (its record names a second category) |
| Cost | Three designs and three builds from nothing | One design pass, which changes a locked page (the owner's decision, a new pin), and two smaller builds |
| Fits the brief's "fewer moving parts" | No | Yes |

### What the visitor gets, whichever is chosen

- **A unit** (Ares): the sanitary page as it is, two palettes, the size, the codes by part, «Δοκιμή χρωμάτων» once its
  front view is traced.
- **A top in widths** (Inda Alicudi): the width as a choice, the code following width and gloss, the top's finishes;
  beside it, «the furniture in 56 finishes and its cladding in 42» from the series, with a link to the collection.
- **A composition** (Zebis Matrix 070): the photograph, its parts named one by one (base, top, washbasin, mirror) with
  their colour codes as printed, the four material charts; no size until the drawings are read.
- **A configured system** (Street): its collection page, its rooms by version, its 44 configurations in a table; a
  request names the configuration's article line.
- **A configurator** where the maker has one (Cielo): a plain link «Διαμορφώστε στο site του κατασκευαστή», never
  copied.

## 4. What it would take

1. **Schema version 5** (records): `kind` for furniture (`unit`, `top`, `composition`, `module`) and `mounting`, as D-100
   did for sanitary; a second category on a record (`categories[]`, or `alsoIn`); a part's codes (`parts[]`: name,
   codes with their notes); `scope.included`; a collection's `configurations[]` (article line, sink, fitting, version,
   description) and its palette by part. Widths use the existing `formats[]` rows.
2. **The digest** learns Inda's code tables (→ `formats[]`), Cielo's parts (→ `parts[]`), Zebis's parts line (→ a
   composition's parts, each with its colour code as printed; the lacquer codes stay unmatched to the palette, as the
   collector found) and Street's configurations (→ the collection). Then the four series are digested again.
3. **What stays unknown**: Zebis's sizes (only in drawings) and which colours each model takes; Street's photographs
   (held by its robots.txt, the owner's to ask Antonio Lupi for); Inda's Leonardo and Giglio (two pages unread); any
   furniture size on Inda's frames.
4. **The pages**, by the workflow, once the data is in: GPT designs (now three messages that name the shapes above),
   Claude builds and locks. The sanitary product page's lock changes only by the owner's decision.

## 5. Decisions for the owner

1. **What a furniture product is**: B, one product type with four kinds, a configured system's configurations as rows
   of its collection (recommended); or A, as today; or C, a configurator.
2. **One bathroom-piece engine** for sanitary and furniture product pages, which reopens the sanitary product page's
   lock (recommended), or three furniture families of their own.
3. **A unit with a washbasin listed in both categories** (Itaca 128, Ares, Ermes), one page, one address
   (recommended), or each in one category only.
4. **Street**: its configurations as a table on its collection page (recommended), or as 44 products; and whether to
   ask Antonio Lupi for its photographs.
5. **The order**: the data first (schema 5, the digest, the four series again), then the designs, as sanitary had
   D-100 before its category design (recommended); or the designs in parallel on today's records.

## Sources

- Google, [Product variant structured data (ProductGroup, Product)](https://developers.google.com/search/docs/appearance/structured-data/product-variants)
- Duravit, [Vanity units](https://www.duravit.com/en-en/products/sink-area/vanity-units) and [DuraStyle](https://www.duravit.com/en-gb/products/all-series/durastyle/)
- Scavolini, [Scavolini Bathrooms](https://scavolini.com/us/magazine/castiglia-associati)
- Architonic, [Ideagroup Dogma 19_2023](https://www.architonic.com/en/product/ideagroup-dogma-19-2023/20736605)
- MOHD, [Cielo Kyros composizione](https://shop.mohd.it/it/kyros-composizione-lavabo-e-mobile-bagno.html) and [Itaca lavabo freestanding con mobile 128](https://shop.mohd.it/it/itaca-lavabo-freestanding-con-mobile-a-terra-128.html)
- The collected files: `scraping/CERAMICA-CIELO/ARES`, `…/ERMES`, `scraping/INDA/TESTADURA`, `scraping/ZEBIS/SMILE`, `scraping/ANTONIO-LUPI/STREET`
