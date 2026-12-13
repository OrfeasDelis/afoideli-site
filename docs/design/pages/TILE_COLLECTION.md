# Tile collection page

Draft planning example, updated 13 December 2026. This page specification demonstrates the documentation method. Its layout and technical field choices have not been approved as a new finished design.

| Item | Current proposal |
| --- | --- |
| Visitor task | Understand a collection, compare supported options and request useful advice or a quotation |
| Existing example route | `/collections/florim-sensiterre` and its English equivalent |
| Active design pilot | Florim SensiTerre, selected in PILOTS.md; supplier verification and final field approval remain pending |
| Primary action | Enquire about this collection with the selected options attached |
| Design status | Proposed |
| Data status | Draft contract. Field map drafted 13 December 2026, ahead of the page's design; not approved |
| Implementation status | Current exported page exists, WordPress catalogue editing is pending |

## Decided by the owner on 13 December 2026

Each is an entry of `docs/DECISIONS.md`, with his words. They hold over the draft below where the two differ.

- **A long gallery (D-023).** The page shows all the room photographs the maker publishes for the collection: 51
  for SensiTerre, where the record lists 2 today. The 49 others are collected and not yet in the record (the field
  map's "Gallery" rows say what is known of them).
- **Product data is edited only in the repository (D-021).** The "Future WP control" column of the table below is
  not built, and the page has nothing for WordPress Admin to fill.
- **The page is designed before it is built (D-022).** A designer model makes its proposal in
  `docs/design/proposals/tile-collection/` (`docs/page-workflow.md`, step 1).

Not decided: which further facts the page carries (the material, uses for each surface, the certificates as files,
packing). The owner was asked and skipped the question. The other questions are at the end of the field map.

## Proposed sections and field mapping

| Section | Visitor question | Logical fields | Future WP control | Empty state |
| --- | --- | --- | --- | --- |
| Identity and introduction | What is it and who makes it? | `name`, `brand_id`, `summary`, `category_ids` | Localized text and relation pickers | Draft if identity is unresolved, omit unverified claims |
| Lead image | What does the material look like in a space? | Asset with role `hero` | Media picker with crop and focal point | Use a verified detail image with its actual role, never a fictional installation |
| Gallery | What other views help me choose? | Ordered `asset_ids`, captions and applicable IDs | Reorderable gallery | Omit empty gallery controls |
| Colour and finish options | Which surfaces are offered? | `colour_id`, `finish_id`, associated assets | Option records and related media | One option renders plainly, unknown options are not invented |
| Sizes and technical table | Which combinations are documented? | Variant-scoped dimensions, thickness, supplier codes and test results | Repeated technical rows | Show only evidenced values, explain when advice is needed |
| Products and special pieces | Which individual items complete the system? | Related `product_id` records | Relationship picker | Omit section when no items are documented |
| Downloads | Where are the official details? | Assets with role `technical_sheet`, `catalogue` or `drawing` | Document picker | Omit missing files, report broken imports internally |
| Useful answers | Is this suitable for my intended use? | Sourced `application_claims` and editorial explanation | Optional text sections | Leave a question unanswered when evidence is unavailable |
| Enquiry | How do I get help with these choices? | Collection/product/variant IDs and current option selection | Shared enquiry component | A general collection enquiry remains available |

The exact section order and table columns remain design decisions. This specification establishes the connection to data, not a requirement to show every possible section.

## Field map

Drafted 13 December 2026, ahead of the page's design: this is step 3 of `docs/page-workflow.md`, which reads the
records and not the design. It maps the logical fields of the table above and the keys of `CATALOGUE_FIELDS.md` onto
the record schema as it stands (`lib/content/schemas/records.ts` and `shared.ts`). Nothing in it is approved. Every
count and example is read from `content/collections/florim-sensiterre.json`, its eleven product records and
`scraping/FLORIM/SENSITERRE/data/`, in this repository only. None was checked against Florim's site or files.

Below, "the owner's draft" is the table above together with `CATALOGUE_FIELDS.md`. It is not a designer's proposal:
those are in `docs/design/proposals/`.

The outcomes are those of `docs/page-workflow.md`: **Exists**, **Derived**, **New, the maker states it**, **New,
editorial**, **Unknown**. A fact marked "collected" is already in `collected.json`: carrying it needs a change to the
schema and to the digest, not a new visit to Florim. "Never collected" means the collector changes too, and SensiTerre
is collected again.

### In short

- **Ready now.** The record already holds, in Greek and English: the name, the maker (Florim), a one-line summary and a
  two-sentence introduction.
- 16 colours, each with its swatch picture (six colours, some also in a textured surface: Grana, Rigatino, Cannettato).
- 6 surfaces, and 9 sizes in 21 rows by surface, with 120 article codes and thicknesses of 6, 9 and 20 mm.
- 11 extra pieces as products of their own (8 decors, a step, a skirting board, an L-shaped corner), with 74 more codes.
- A technical table of 22 test rows in 6 columns; 2 room photographs; 2 files, both «on request»; uses: floor, wall,
  pool, worktop.
- **Small new work** (Florim prints it, our collector saved it, the record does not carry it yet): 49 more room
  photographs, the material, which use each surface suits, the five certificates. Each needs a change to the record's
  rules (the "schema") and to the step that writes records (the "digest"); no new visit to Florim.
- **Bigger new work**: packing (pieces and m² per box) was never collected. The collector, the schema and the digest
  change, and SensiTerre is collected again.
- **Afoi Deli would write**: questions and answers, page titles for search (the record has room for them; SensiTerre
  has none).
- **No source gives**: barcodes (GTIN), the tiles' exact made sizes, photo credits, stock. They stay off the page.

### Section by section

| Section | Proposed field | Outcome | Where it is in the record | What SensiTerre holds |
| --- | --- | --- | --- | --- |
| Identity and introduction | `name` | Exists | `name`, one string for both languages | «SensiTerre» |
| Identity and introduction | `brand_id` | Exists | `brand`, naming `content/brands/florim.json` | `florim`; the brand record's legal name is Florim S.p.A. SB |
| Identity and introduction | `summary` | Exists | `summary.el`, `summary.en`; the longer text is `intro.el`, `intro.en` | One sentence; an introduction of two sentences, its Greek translated and awaiting review (`unknown`) |
| Identity and introduction | `category_ids` | Exists | `category`, `sub`: one value each, not a list | `tiles`, `terracotta` |
| Identity and introduction | Head facts (not in the owner's draft) | Exists | `keyFacts[]` (label, value), `facts[]` | 2 key facts (Designer: Matteo Thun & Partners; Sizes: the nine sizes in one line); 2 fact lines («6 colours», «6 mm, 9 mm and 20 mm»), written in the sidecar |
| Lead image | Asset with role `hero` | Exists | `media.hero`, an `ImageRef` (`src`, `width`, `height`, `alt`, `caption`, `position`, `rights`, `shown`) | `gallery-14.webp`, 1600×1066, alt text in both languages, rights `cleared`; no caption, no `shown` rows |
| Lead image | Crop and focal point | Exists | `media.hero.position` | Not set |
| Lead image | Card picture (not in the owner's draft) | Exists | `media.card` | `gallery-13.webp`, 1066×1600 |
| Gallery | Ordered `asset_ids` | Exists | `media.portraits` (a pair) and `media.wide`; a collection has no longer list | Neither is set: the record has the card and the hero only |
| Gallery | A longer gallery | New, the maker states it | A new list under `media`; collected | `collected.json` holds 51 room photographs (`images[]`, kind `ambient`), each with a title such as «FLORIM - SensiTerre - 01» and no caption; none has its width or height collected; the record uses 2. Decided: the page shows them all (D-023) |
| Gallery | Captions | Exists | `ImageRef.caption`, and «Στη φωτογραφία» rows in `ImageRef.shown[]` | None. The sidecar sets `caption: "none"` for both; the collector found no printed caption on any of the 51 |
| Gallery | Applicable IDs | Exists | `ImageRef.shown[].ref` | None set. `collected.json` holds Florim's list of products shown for 46 images (`images[].shown`), left out by the sidecar |
| Colour and finish options | `colour_id` | Exists | `colours[].id`, `colours[].name` | 16 colours, each a colour in a texture as Florim names it (Cotone, Cotone Grana, Sabbia Rigatino, Sabbia Cannettato …) |
| Colour and finish options | `finish_id` | Exists | `surfaces[].id`, `surfaces[].name`, `surfaces[].thickness[]` | 6 surfaces: Matte - R10 + PTV, Matte, Smart In&Out - R11 + PTV, Smart In&Out, Matte - R10, Canneté; none has a `desc` |
| Colour and finish options | Associated assets | Exists | `colours[].swatch`; `material.<colour>.<surface>.src` | 16 swatches; 16 close-ups, one surface for each colour |
| Colour and finish options | Option state | Exists | `colours[].status`: `documented`, `unavailable` or `unknown` | 16 documented, none unavailable, none unknown |
| Colour and finish options | Colour heading | Exists | `colours[].group` | Not set. `collected.json` holds six headings (Cotone, Sabbia, Rosato, Mattone, Amaranto, Carbone), left out by the sidecar |
| Sizes and technical table | Dimensions | Exists, as printed | `formats.<surface>[].format` | 21 rows, 9 sizes, for example «120x120 cm», «Esagono 22x20 cm» |
| Sizes and technical table | Thickness | Exists | `formats.<surface>[].thickness`; also `surfaces[].thickness[]` and `thickness[]` | 6, 9 and 20 mm |
| Sizes and technical table | Supplier codes | Exists | `formats.<surface>[].codes.<colour>` | 120 codes, none null. Six brick codes (787112 to 787115, 787117, 787118) are withheld, each with a sentence in `unknown` |
| Sizes and technical table | A documented combination | Exists | One cell of `formats`: a surface, a row, a colour | 120 |
| Sizes and technical table | Test results | Exists | `technical.columns[]`, `technical.rows[]` (`label`, `norm`, `values[]`), `technical.source` | 22 rows in 6 columns (6 mm; 8,5 mm; 9 mm MATTE; 9 mm CANNETÉ; 9 mm GRIP; 20 mm): 132 cells, 8 blank as printed, 1 unknown (deep abrasion at 20 mm) |
| Sizes and technical table | Size legend | Exists | `formatLegend[]` | Empty |
| Products and special pieces | Related `product_id` records | Exists | On each product, `collection: "florim-sensiterre"`; the collection holds no list | 11 products: 8 of type Decor, and Step, Skirting board, L-shaped element |
| Products and special pieces | Their sizes and codes | Exists | Product `formats[].format`, `formats[].thickness`, `formats[].codes.<finish>`, `finishes[]` | 74 codes, one size row each (Step «33x120x3», 9 mm; Onda 5 «5,7x23,2», 8.5 mm) |
| Products and special pieces | Their pictures | Exists | Product `media.card`, `gallery[]` | 40 pictures across the 11; `imageMode` isolated |
| Products and special pieces | Their summary | Exists | Product `summary` | Null on all 11: Florim prints none |
| Downloads | Files with role `technical_sheet` or `catalogue` | Exists | `downloads[]` (`label`, `type`, `sizeBytes`, `languages`, `source`, `status`, `file`) | 2: the catalogue and the technical features; both `status: request`, `file: null` |
| Downloads | The role itself | New, the maker states it | No field: `type` is the file format (`PDF`); collected as `documents[].kind` | Kinds collected: catalogue 1, technical 1, certificate 5. The certificates (3 LEED, 2 declarations of performance) are in `sources`, not in `downloads` |
| Downloads | Role `drawing` | New, the maker states it | No field; collected | 3 drawings collected as images (kind `drawing`), none as a file |
| Useful answers | Where it can be used | Exists | `applications[]`, from a closed list (floor, wall, outdoor, pool, worktop) | floor, wall, pool, worktop: one list for the whole collection |
| Useful answers | `application_claims` with their scope | New, the maker states it | A new field; collected | 15 statements in `collected.json` (`applications[]`, for example «CANNETTATO: Rivestimento / Wall»); the sidecar maps each to uses and drops its scope |
| Useful answers | Editorial explanation | Exists | `editorial` (one block: title, body, image, link) | Not set |
| Useful answers | Questions and answers | New, editorial | A new list, written by Afoi Deli in the sidecar | None |
| Enquiry | Enquiry types | Exists | `enquiry.types[]` | `samples`, `info` |
| Enquiry | Collection and product IDs | Exists | `id`; product `id` | `florim-sensiterre`; 11 products |
| Enquiry | Variant ID | Derived | The article code of the chosen cell, `formats.<surface>[].codes.<colour>` | 120 codes on the collection, 74 on products |
| Enquiry | Current option selection | Derived | The visitor's choice among `colours`, `surfaces` and the `formats` rows | Nothing stored |

### The other proposed keys

Covered in the table above: `name`, `brand_id`, `summary`, `category_ids`, `asset_ids`, `colour_id`, `finish_id`,
`test_results`, `application_claims`, `supplier_code`. The outcomes were made for facts. Some rows below describe
provenance or system data; for them the nearest outcome is given and the note says so.

| Key | Outcome | Where it is, or what it would take | Note |
| --- | --- | --- | --- |
| `id` | Exists | `id`, the file's name | `florim-sensiterre` |
| `entity_type` | Derived | The folder and schema of the record; the import writes `_afd_type` | No field in the record |
| `collection_id` | Exists | Product `collection` | Set on all 11 |
| `product_id` (of a variant) | Derived | A code belongs to the collection (its `formats`) or to the product whose `formats` hold it | There is no variant record |
| `slug.el`, `slug.en` | Exists, in another shape | One `slug` for both languages; English under `/en/` | See below, (d) |
| `description.el`, `description.en` | Exists | `intro.el`, `intro.en`; `editorial.body` | Two sentences; no editorial block |
| `gtin` | Unknown | Nothing | No collected source for SensiTerre prints one, and `collected.json` has no such field |
| `material` | New, the maker states it | Collected: `articles[].productionType` | «Fine porcelain stoneware» on 120 articles, «Glazed porcelain stoneware» on 6, none on 74; today only in the summary's words |
| `source_refs` | Exists | `sources[]`, one list for the record | 8 sources |
| `content_status` | Exists, in another shape | `status`: placeholder, review, published | `review`; see (e) |
| `layout_id` | Derived | From `category` (`docs/rules/design.md`, collection pages) | `tiles` takes the tile layout |
| `section_order` | New, editorial | A new field, set by the owner | `docs/rules/design.md` keeps one order; see (f) |
| `seo.title`, `seo.description` (and `.el`, `.en`) | Exists | `seo.title`, `seo.description`, optional, both languages | Not set. The pack page uses «SensiTerre · Αφοί Δελή Ε.Ε.» and the summary |
| `seo.social_image_id` | Derived | From `media.hero` or `media.card` | The pack page's Open Graph values are empty |
| `seo.indexing` | Derived | From `status` and the site's stage | The theme sends noindex while the stage is not production (`inc/head.php`, `inc/router.php`) |
| `seo.canonical_target_id` | Derived | From `slug` and the language | The pack page gives its own address as canonical, with Greek, English and x-default alternates |
| `seo.schema_profile` | Derived | From the record type | The pack page carries no structured data |
| `dimensions.shape` | New, the maker states it | A new field | The one shape word printed is «Esagono», inside the size text; `collected.json` holds it the same way |
| `dimensions.width_mm`, `dimensions.length_mm` | Derived | Parsed from `formats.<surface>[].format` | Only if the owner allows a conversion: see (c). «Esagono 22x20 cm» does not say which figure is width |
| `dimensions.depth_mm`, `dimensions.height_mm` | Unknown | Nothing | Step «33x120x3» and L-shaped element «20x40x6» print a third figure without naming it |
| `dimensions.diameter_mm` | Unknown | Nothing | No SensiTerre piece is printed as round |
| `dimensions.thickness_mm` | Exists | `formats.<surface>[].thickness`, a number of millimetres | 6, 8.5 (products), 9, 20 |
| `dimensions.kind` | Unknown | Nothing | The collector has `realSize`; it is null on all 22 size rows and 200 articles |
| `dimensions.original` | Exists | `formats.<surface>[].format`, as printed | Inch sizes are collected (`sizeInch`) and left out by the sidecar |
| `surface_profile` | Exists, under another name | Inside `colours[].name` (Grana, Rigatino, Cannettato) and `surfaces[].name` (Canneté) | No field of its own |
| `packing` | New, the maker states it | Never collected: `CollectedSchema` has no packing field | Whether Florim's catalogue prints it is not established here: the PDFs are not in this checkout |
| `compatible_product_ids` | Derived | Products whose `collection` is this record; product `related[]` exists for explicit links | `related` is empty on all 11 |
| `availability` | Unknown | Nothing | No source gives it, and `CLAUDE.md` forbids stock; the page prints the fixed sentence of `docs/rules/content.md` |
| Source `id` | Derived | A source is its entry in `sources[]`, known by its `file` or `url` | Provenance |
| Source `url` | Exists | `sources[].url` | 8 of 8 |
| Source `publisher` | Exists, in another shape | Inside `sources[].label` («FLORIM, …») | Provenance |
| Source `retrieved_at` | Exists | `sources[].retrieved` | 2026-11-20 on all 8 |
| Source `document_title` | Exists | `sources[].label`; `downloads[].label` | |
| Source `document_version` | New, the maker states it | Not collected as a field | Seen only in file names: «Aggiornamento_06_2026», «rev.0-2026» |
| Source `locator` | Exists | `sources[].page`; `technical.source` | 1 of 8 sources («PDF pages 1, 2, 3, 4»); the table's source names a page per column |
| Fact `field_path`, `source_refs` | New, the maker states it | Schema and digest change | Provenance. `collected.json` holds a `sourceUrl` on each entry («SENSITERRE-Technical-Features.pdf#page=1») |
| Fact `original_value` | Exists | The stored value is the printed one | Sizes, codes and technical cells as printed |
| Fact `verification_state` | Exists, in another shape | `status`, `unknown[]`, `flags[]`; a null cell is unread | `review`, 12 `unknown` sentences, no `flags` |
| Asset `id` | Derived | The picture's path, `src` | `generated/media-manifest.json` lists 18 SensiTerre collection pictures and the products' 40 |
| Asset `source_url` | New, the maker states it | Collected: `images[].url` | Florim's file address is not in the record |
| Asset `role` | Exists, by slot | `media.card`, `media.hero`, `media.portraits`, `media.wide`, `colours[].swatch`, `material…src`, product `gallery[]` | The collector's `kind` (ambient, detail, swatch, drawing) is not carried |
| Asset `applies_to_ids` | Exists | `ImageRef.shown[].ref` | Not set; the alt text names Sabbia 120x120 cm Matte |
| Asset `mime_type` | Derived | From the file's extension | `.webp` on all 18 collection pictures |
| Asset `width_px`, `height_px` | Exists | `ImageRef.width`, `ImageRef.height` | Set on both photographs; a swatch is a path with no size |
| Asset `checksum` | Derived | `generated/media-manifest.json` (`sha256`), written by `npm run media:manifest` | Outside the record |
| Asset `alt.el`, `alt.en` | Exists | `ImageRef.alt` | Both photographs; swatches have none |
| Asset `caption.el`, `caption.en` | Exists | `ImageRef.caption` | Not set |
| Asset `credit` | Unknown | Nothing | No collected image carries a credit; the content rules forbid inventing one |
| Asset `usage_note` | Exists | `ImageRef.rights`, `ImageRef.rightsSource` | `cleared`, by the owner's statement of 2026-11-20 |
| Asset `source_ref` | New, the maker states it | Collected: `images[].pageUrl`, `images[].sourceUrl` | Provenance |
| Mapping `wp_attachment_id` | Derived | Would be written by an import that uploads pictures | None today: pictures are files, not Media Library items; see (g) |
| Mapping `local_url` | Exists | `ImageRef.src`, a path under the media base | |
| Mapping `import_state` | Derived | `npm run media:pull --dry-run` lists missing files | Outside the record |

### Where the owner's draft and the records differ in kind

**(a) Variants and option states.** `CATALOGUE_FIELDS.md` proposes a Variant record per combination. The records have
none: a combination is a cell of `formats`, keyed by surface, one row per size and thickness, one code per colour. Three
option states exist (`documented`, `unavailable`, `unknown`), but only on a colour or finish (`colours[].status`), not
on a size row. The pack page's size matrix has 54 cells, nine sizes by six surfaces. It prints a dash, read out as
«δεν διατίθεται» (not available), in each of the 35 where the record has no row for that size and surface, and
explains the dash in one line under the table. `docs/rules/content.md` keeps «unavailable» for a combination the source
says does not exist, and «unknown» where it is silent. The records do not say which applies to those cells.

**(b) Assets and sources.** The owner's draft has Asset and Source records with ids. The records store each picture inline
as an `ImageRef` (path, size, alt text, caption, rights, `shown` rows) and give each record one `sources` list, with
no link from a single fact to its source. `collected.json` keeps a `sourceUrl` per entry; the record does not.

**(c) Millimetres against values as printed.** `CATALOGUE_FIELDS.md` proposes storing sizes as millimetre numbers
beside the printed text, and calls this "a draft engineering choice". `docs/rules/content.md` says "Supplier values are
stored and shown as printed. Never round or convert them." These two disagree, and the owner's word is needed. Today
the records keep sizes as printed text («120x120 cm», «5,7x23,2», «Esagono 22x20 cm») and thickness as a number of
millimetres where the maker prints «N mm» (`Thickness` in `shared.ts`): Onda 5 and Onda 7 store theirs as the number
8.5, which the technical table's heading prints «8,5 mm».

**(d) Slugs.** The owner's draft has `slug.el` and `slug.en`. A record has one `slug`; the English page is the same address
under `/en/`.

**(e) Status.** The owner's draft has `content_status` with four values: draft, reviewed, published, archived. A record has
`status` with three: placeholder, review, published. A record removed from `content/` is retired by `wp afd retire`
(D-012), not marked archived.

**(f) Layout.** The owner's draft has `layout_id` and `section_order` per record. The records have neither: a collection
page takes the layout of its `category` (`docs/rules/design.md`, "Pages"), and its sections keep one order.

**(g) Where records are edited.** The "Future WP control" column of the owner's draft and `CATALOGUE_FIELDS.md` assume
editing in WordPress Admin with a Media Library. D-002 says records in Git are the source and no specification is
edited in wp-admin; D-015 records the conflict. The owner settled it on 13 December 2026: only in the repository
(D-021).

**(h) SEO keys.** `metaShape` in `shared.ts` gives every record an optional `seo` object with `title` and `description`
in both languages, nothing more. Social image, indexing, canonical and schema profile have no field: they follow from
the record, its status and the site's stage.

**(i) Uses and test results.** The owner's draft keeps the scope of each application claim and ties each test result to the
finish or variant it covers. The record's `applications` is one list for the whole collection, and the technical
table ties a value to a column heading as printed («9 mm GRIP»), not to a surface id.

### What the page prints today

Read from the table "What the collection page shows from a record" in `scraping/README.md`, from the pilot record, and
from the Greek pack page for `/collections/florim-sensiterre` (`web/wp-content/themes/afoideli/data/pages-el.pack`),
extracted as data by a helper outside the repository. The page was not rendered in a browser. In reading order:

| Section on the pack page | Record fields | For SensiTerre |
| --- | --- | --- |
| Breadcrumb | `category`, `sub` | Shown: Αρχική, Πλακάκια, Όψη terracotta, SensiTerre |
| Opener: hero, brand, name, introduction, action | `media.hero`, `brand`, `name`, `intro`, `enquiry.types` | Shown; the action reads «Ζητήστε δείγματα», with «Προσθήκη στη λίστα επιλογών» |
| Page index «Σε αυτή τη σελίδα» | Built from the sections present | Shown: five links |
| «Η συλλογή»: card photograph and facts | `media.card`, `facts`, `keyFacts`, `thickness`, `applications`, the products' count | Shown: the line «6 mm, 9 mm και 20 mm», Designer, Χρώματα 6, Πάχος 9 / 20 / 6 mm, Προϊόντα 11, the sizes, Χρήση |
| Range «Χρώματα και επιφάνειες», tab Χρώματα | `colours`, `surfaces`, `material` | Shown: the explorer, 16 colours |
| Range, tab «Μεγέθη και πάχη» | `formats`, `formatLegend` | Shown: 9 sizes by 6 surfaces |
| Swatch group | `colours`, `surfaces` | Not shown: the explorer stands in its place |
| Options heading from `colours[].group` | `colours[].group` | Not shown: not set |
| Configurator | A slot for the slug | Not shown: SensiTerre has none |
| Products | Products whose `collection` is this record | Shown: 11 cards, the first 8, then «Εμφάνιση όλων (11)» |
| Editorial split | `editorial` | Not shown: not set |
| «Τεχνικά στοιχεία και αρχεία», beside Showrooms | `downloads`, `technical` | Shown: 2 files offered on request; the table in one closed disclosure |
| «Παρόμοιες συλλογές» | Other collections | Heading shown; its grid is empty in the pack |
| Enquiry band «Ρωτήστε για το SensiTerre» | `enquiry.types` | Shown |

The README places the facts in the head; the pack page sets them in their own section, «Η συλλογή». By the README,
Πάχος shows when no fact line gives the thickness; the pack page shows both the line and Πάχος, in the record's
order 9, 20, 6. SensiTerre has products, so no line under the action lists what is missing. The English pack page was
not opened.

### Today's page and the search rules

Measured on 13 December 2026 for D-025, on the Greek page the pack draws for SensiTerre: its HTML as the server sends
it, before any script runs, saved by `npm run preview -- --save`; and its head as WordPress prints it on a scratch
site. It shows what a new design keeps and what it must put right.

| Rule of `docs/design/SEO_MEDIA.md` | Today's page |
| --- | --- |
| One `h1`, and headings that say what a section holds | Holds: one `h1`, «SensiTerre», and the headings in order. «Παρόμοιες συλλογές» stands over an empty grid |
| What this is and who makes it, said near the top | In part. Florim is a link above the name. The introduction does not say that this is porcelain tile: the record's `summary` («Πορσελανάτο εμπνευσμένο από τον κόσμο του πηλού …») is the page's description and is shown nowhere on the page |
| The facts as text and labelled tables in the HTML | In part. The sizes table and the technical table are in the HTML, inside closed panels. Of the 120 article codes, 5 are text in the page; the other 115 are only in the JSON block a script reads |
| Photographs as `img` elements with their space and alternative text | Holds: 29 pictures in the page's own part, each with an `alt`. The 16 swatches have an empty one, beside the colour's name as text. The opening photograph takes its space from a ratio on its parent and is the one picture not loaded lazily |
| Title, description, addresses, structured data | The title is «SensiTerre · Αφοί Δελή Ε.Ε.», the description is the record's `summary`, the canonical address is the page's own, with links to its Greek, English and x-default forms. No Open Graph values and no structured data. At the review stage it sends noindex |

### Questions for the owner before step 4

1. Sizes: keep them as printed text only, add millimetre numbers used only for filters and never shown, or show them
   converted? `docs/rules/content.md` and `CATALOGUE_FIELDS.md` disagree here (c).
2. Should a colour, a size or a finish ever have a page or card of its own? `docs/rules/content.md` says "One canonical
   page per collection and per product. A colour, a size or a finish is never its own page or card." Keep the rule, or
   change it?
3. Where are catalogue records edited: in Git only (D-002), in WordPress Admin, or facts in Git with some editorial
   fields (titles, picture order) in WordPress? This is open question 1 of `docs/STATE.md`.
4. In the size matrix, a size and surface the record has no row for: «not available», as today, or «on request»?
5. Gallery: card and hero only, as today; up to two portraits and a wide photograph, which the schema already allows;
   or a longer ordered gallery from the 51 photographs collected, which needs a schema change?
6. Uses: one list for the collection, as today, or which surface suits floor, wall or pool, as Florim prints it?
7. Which collected facts should the page carry: the material, the certificates as files, packing (never collected),
   none?

**Answers so far (13 December 2026).** Question 3 is answered: records are edited only in the repository (D-021).
Question 5 is answered: a long gallery of all the room photographs collected (D-023). Questions 6 and 7 were asked
together, as one list of extra facts (the material, uses per surface, the certificates as files, packing), and
skipped, so nothing is decided. Questions 1, 2 and 4 were not asked again: today's rules hold until the owner says
otherwise.

## Relationships and technical interpretation

- Keep collection identity separate from an orderable product or variant. A collection title is not a supplier code.
- A table row represents the scope actually documented by the supplier. If a sheet covers a whole finish, store that scope rather than pretending it identifies a particular SKU.
- Support nominal format and thickness separately. Display familiar supplier units while retaining normalized numeric values for filtering.
- Relate test results to the applicable finish or variant and their evidence. Do not copy one result across the entire collection without support.
- A selection may narrow later options. Show which choices are supported and preserve an intelligible way to reset them.
- The saved list and enquiry should carry the selected record IDs and readable labels. A change of language should not change the underlying product identity.

## Scraping brief

Collect official collection pages, technical sheets, product tables and relevant image files. For every technical row, retain the source URL or PDF page, original size notation, finish name, colour scope, thickness and any stated supplier code. Record missing or conflicting data explicitly.

Classify assets as room view, product/detail, swatch, drawing or document. Link each to its stated collection, product or variant. A swatch should not stand in for a room photograph, and a room photograph should not be treated as evidence of its exact tile dimensions.

Use [SCRAPING.md](../SCRAPING.md) and [CATALOGUE_FIELDS.md](../CATALOGUE_FIELDS.md). No SensiTerre technical values in this document have been supplied or verified. The pilot record `content/collections/florim-sensiterre.json` does hold values, read from eight sources retrieved on 20 November 2026 (Florim's collection page, the catalogue, the technical features sheet, three LEED sheets and two declarations of performance), and its `unknown` list of twelve sentences names what stays open; this document does not check those values against Florim. Obtain them from the current official sources before population.

## SEO/AEO decisions for the pilot

Status: proposed requirements for the next design iteration. Runtime compliance has not been audited by this document.

| Area | Requirement to carry into the design |
| --- | --- |
| Intent | Help someone identify Florim SensiTerre, understand documented choices and enquire through Afoi Deli |
| Identity and metadata | Name Florim as the manufacturer and Afoi Deli as distributor; prepare localized title/description defaults with editable overrides |
| Useful answers | What the collection is, which colours/surfaces/formats are documented, how combinations differ, which special pieces exist and how to ask for advice |
| Evidence | Derive size/finish answers and application claims from scoped technical rows and source documents; do not infer suitability from a photograph |
| HTML and layout | Keep the introduction, key technical information and product links readable in initial HTML; compact accordions may organize supporting detail |
| URLs | Preserve current EL/EN collection and product routes; use selection links for option state and decide indexing before creating extra variant landing pages |
| Media | Pair room views, swatches and details with their actual roles and contextual alternatives; link technical files meaningfully |
| Markup | Treat the collection overview separately from individual products; decide any ProductGroup mapping only after its relationships are validated |

These questions can be answered in ordinary sections and tables. No extra FAQ block is required. Image loading and configurator performance need measurement against SEO_MEDIA.md during implementation.

## Pilot acceptance scenarios

| Scenario | What to verify |
| --- | --- |
| One finish is offered in fewer sizes | Selectors, technical rows and enquiry data remain consistent |
| A supplier table omits the item code | No invented SKU or duplicate product is created |
| A technical result only applies to one thickness | Its applicability stays explicit |
| A collection has a large gallery | Layout, loading and mobile browsing remain usable |
| A collection has only a hero image | Gallery controls and blank sections disappear appropriately |
| A re-import changes a source fact | A report identifies the change and preserves editorial overrides |
| A collection is saved as draft | It can be previewed without appearing in published listings |
| A published record is edited | Its page, category view, brand view and search reflect the same record |

SEO follows [SEO_MEDIA.md](../SEO_MEDIA.md). Decide whether the rendered entity is a collection overview or an individual product before selecting structured data. Do not fabricate an Offer or review to make a product test pass.

Next action is to inspect the selected pilot's current data and design its detailed page, completing the SEO/AEO decisions alongside its layout and fields. The future WordPress field mapping and executable import schema remain pending.
