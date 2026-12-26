# Lock: Collection page

This family draws the page of every collection of tiles and, since D-216, of every collection of natural materials,
parquet, shading, accessories, wall panels, bathroom furniture, wellness, mirrors and radiators, in Greek and in English. It
was designed and built on Florim SensiTerre. **What differs for the other categories** is in
`docs/design/pages/TILE_COLLECTION.md`, "One template for every material (D-216)", which holds over what follows where they
differ (natural materials by D-226 and parquet by D-227, sunbreaks by D-228: they have the picker); what to collect for them is in `docs/design/collect/`. Everything below is written for tiles.

**Tiles have the picker (D-221).** "Tiles: one picker (D-221)" of the specification holds over everything below for `category: tiles` and, since D-226, `natural-materials` and, since D-227, `parquet`, and, since D-228, every collection of `shading` or listed there too (`alsoIn`), by model: one
photograph beside every choice, one selection, sizes as shapes, decors and special pieces chosen in place, two files and one question. The layout, the
sections and the frames written below are those of the other six categories. For tiles the page links, the tables of codes, the product cards, the
technical table and the phone's action row (D-122) are gone; each article is a link `?cod=` in the server's HTML.

What to collect for it, beside the table of part 1:

| What | Where | Rule |
| --- | --- | --- |
| Decors | a product for each pattern: `variants[]`, `installations[]` | One variant for each code: its colours as ids of the collection in the maker's order, its finish where there are several, the cut-out of exactly that article. All of a decor's articles or none. A picture that exists only as a small sample has `limited` in both languages and its `pdfPage`. A photograph of the pattern laid is an example, with its page |
| Special pieces | `pieces[]` | The name in both languages, the maker's own line drawing, one article for each code with colour, surface, size and thickness as printed. No drawing by the maker, no piece; none is rebuilt from its sizes. Never a product record |
| Rooms | `media.gallery[]` | Every room at the maker's largest size, `shown` whole and in order, a code only where exactly one article has the title, `pdfPage` and `credit` where printed. `view` marks a photograph that is no setting |
| Outlines | `formats.*[].shape` | Where the maker's words or drawing say the size is no rectangle |
| Files | `downloads[].slot`, `languages`, `version` | One catalogue and one file of technical properties. `file` stays null until that PDF is cleared: the statement on photographs does not cover PDFs |

For each picture, the evidence (the sidecar), the rights (`rights`, `rightsSource`) and the role (the field that holds it) are kept apart.

Measured on the pilot: 178,846 B (22,209 B gzip), 27 queries, 5 reading a record.

| Item | Entry |
| --- | --- |
| Pages | `/collections/<slug>/` and `/en/collections/<slug>/` |
| Records | Collection records with `category: tiles` (148 on 13 December 2026), and the product records whose `collection` is one of them, for their cards |
| Pilot | Florim SensiTerre, `florim-sensiterre` |
| Specification | `docs/design/pages/TILE_COLLECTION.md` |
| Approved | The design: pull request #10, merged 13 December 2026, "I'd go with gpt's approach. So go with that" (D-027). The build: pull request #12, merged by the owner on 13 December 2026 at 21:06 Athens time; his words, "Ok i merged the last pull request" (D-037). Changed: the tile picture follows the selection on every screen, his words "When selecting grana/rigatini etc i need the photos to also switch" (D-038), pull request #15. Redesigned in v2: the design, pull request #103, merged 20 December 2026, built in pull request #110 (D-180), merged by the owner on 20 December 2026 at 21:30 Athens time; his words, "Merged" (D-181) |

**What rests on his merge, not on his words.** Pull request #12 left these points to him and said that the build does
what it describes until he says otherwise. He merged it without answering them, so his merge approved them as built.
None is decided in his words, and each stays his to change: by a new decision, then a new pin of this lock.

- The title and description patterns (open question 8 of `docs/STATE.md`).
- The caption under the photographs: the maker's list as printed, with no «Δάπεδο».
- The opening sentence: the record's `summary`, longer than the proposal's.
- The order of the product cards.
- The heading «Προϊόντα», on every tile collection.
- The structured-data type, `CollectionPage`.
- The short names in a selection's address (D-036).
- The shape of the new record fields: the gallery, the base colour and the texture (D-028), and the rows that name
  what a photograph shows (D-029).
- The build's choices in D-030 to D-035.
- The six choices of D-038, which build his words of 14 December 2026, once he merges pull request #15: on a phone
  the tile picture stands between the palette and the chosen colour's heading, at the content's full width, never
  taller than half the screen and so flatter than 4:5 where half the screen is less, and from 761 px where it stood;
  «Λεπτομέρεια» is gone, the picture being the link at every
  width; the picture is `material.<colour>.<surface>.src` of the chosen colour and article, else the colour's
  swatch, else the placeholder, and its alternative text names the surface where the picture is the surface's own;
  while a picture loads its frame shows its ground, never the tile chosen before; the saved list carries the picture
  the page shows; the preview also imports Sant'Agostino Lunaris.


Since D-223 the page also shows the uses of a collection's models (`?use=`) and opens an article by its code alone (`?cod=`); see the specification's note.

## 1. What to collect

For every later tile collection. A collector reads this before opening a maker's site. The data file lists the paths:
"The collector writes" is a path of `data/collected.json` (`collected:`), "The sidecar decides" a path of
`data/site.json` (`sidecar:`) or of the brand's `brand.json` (`brand:`).

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| Name and maker | `name`, `brand` | The collection page's title; the maker's name | `collection.name` | `name.use`, only to drop a collector's remark; the brand's `name` in `brand.json` | Yes | Not published |
| The trail | `category`, `sub` | – | – | `category` (`tiles`), `sub` | No (the schema requires `category`) | No `sub`: the trail goes from the category to the name |
| One sentence | `summary` | The introduction | `collection.intro[]`, `collection.features[]` | `copy.summary`, both languages | Yes | Not published |
| Designer and other key facts | `keyFacts[]` | «Design:», the catalogue | `collection.designer` | `keyFacts` | No | Left out |
| Thickness | `thickness[]` | The size table | `collection.sizes[].thickness` | – | No | Left out |
| Uses | `applications[]` | The catalogue's surfaces table, captions | `collection.applications[]` | `applications[].as` | No | Left out |
| Colours | `colours[]` | The colour cards | `collection.colours[].name`, `.swatch` | `optionImages` with proof | No | The palette is left out |
| Base colour of each colour | `colours[].base` | The headings the colour cards stand under | `collection.colours[].group` | `bases` with proof | No | The palette is not grouped |
| Texture of each colour | `colours[].texture` | The catalogue's list of surfaces or textures | `collection.features[]` and wherever the name is printed | `textures`: each name, its colours, the proof | No | The tables are not split by texture. Never read out of a colour's name |
| The article a photograph shows | `media.*.shown[].code`, `.ref` | The maker's list of what each photograph shows, by article title | `collection.images[].shown[]`, `collection.articles[]` | `media.*.pictured` with proof | No | A caption of printed text, or none; the page opens on the first code |
| Surfaces | `surfaces[]` | The size table | `collection.surfaces[].name` | `surfaces[].id` | No | One group without a heading |
| Sizes, thicknesses, codes | `formats` | The size and code tables | `collection.sizes[]` | `withheld` for a disputed code | No | The tables are left out |
| Technical results | `technical` | The technical sheet | `collection.technical[]` | `technical` | No | Left out |
| Files | `downloads[]` | The documents of the page | `collection.documents[]` | `downloads[].label` | No | Left out |
| The page's actions | `enquiry.types[]` | – | – | `enquiry` | Yes | The digest refuses a sidecar that names none |
| The product cards for tiles, decors and mosaics | Product records whose `collection` is this one | The maker's product pages | – | – | No | The section is left out |

The cards read the product records: `slug`, `name`, `type`, `formats[0].thickness`, `media.card`, `imageMode`,
`order`. What to collect for a product is the product sheet's lock, which is not written yet. Until then a product is
collected as `scraping/README.md` says.

The record's `intro` is required by the schema, so the collector and the sidecar still supply it
(`collection.intro[]`, `copy.intro`). This page does not show it.

### Pictures

The collector lists every photograph in `collection.images[]`: its file, its kind and its printed caption. The sidecar
puts each in its slot, with its alternative text in Greek and in English.

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| `media.hero` | A room with the collection, the maker's opening photograph | The room gallery, first; the social picture | Not settled (below) | 0 or 1 | A sentence by someone who has looked at it: the room, and the tile only where the maker's list for it names the tile |
| `media.card` | A room or the material | The room gallery, after the hero; the social picture where there is no hero | Not settled (below) | 1 | The same |
| `media.portraits` | Two upright room photographs | The room gallery, after the card | Not settled (below) | 0 or 2 | The same |
| `media.wide` | A wide room photograph | The room gallery, after the portraits | Not settled (below) | 0 or 1 | The same |
| `media.gallery[]` | Every further room photograph the maker publishes (D-023) | The room gallery, last, in its order | Not settled (below) | All | The same |
| `media.*.shown[]` | What a room photograph shows, from the maker's own list for it: each entry as printed, the article's code where exactly one article carries the title, no role unless the source prints one (D-029) | The caption under the photographs; the first selection | – | Every entry | – |
| `colours[].swatch` | The colour, as the maker's own material picture | The base-colour slab, the round texture swatch, the tile picture where `material` holds no other picture for the chosen article's surface | Not settled (below) | One per colour | Empty in the palette; «base · texture», or the colour's name, as the tile picture |
| `material.<colour>.<surface>.src` | The colour in one surface, as the maker prints it against an article of that colour and surface (D-038) | The tile picture, where the chosen article is of that colour and surface and the file is not the colour's swatch; its viewer | Not settled (below) | 0, or one per colour and surface the maker shows | The tile picture's: «base · texture», or the colour's name, then the surface's printed name («White · Kry») where the file is not the swatch's |

A picture whose file an earlier slot already shows is left out of the room gallery. The page loads the first picture
at once and the others when they are needed.

**How `material` is supplied.** The collector lists the picture in `collection.images[]` like any other. The sidecar
ties it to a colour in `optionImages`, with the `proof` that the maker prints the picture against that colour, and
names in `surfaces` the surfaces, by the names `collection.surfaces[]` prints, whose articles the picture shows; the
digest refuses a surface the record does not have (`scraping/README.md`, the sidecar's `optionImages`;
`scripts/lib/digest/range.ts`, `mapRange`). Each entry that names surfaces becomes `material[colour][surface]` for
every surface it names, `src` and `swatch` both the picture's address. An entry without `surfaces` is the colour's
swatch only. Lunaris's sidecar is the example: «White» with `images/LUNARIS_WHITE_NAT_90180_S11_SCT2_M1_03.jpg` and
`surfaces` «Nat», proved by the page «Lunaris white» printing that picture against its article «Lunaris white 90180»,
which the sheet prints under its NAT column as code CSALUNWH18. A record whose maker prints no such picture holds
none, and its page shows the colour's swatch; nothing more is asked of it.

**Smallest side worth collecting.** Not settled: neither the template nor the picture pipeline gives a smallest size,
so it waits for the owner. What is known:

- The row of room photographs draws a photograph at most 975 × 650 px, on screens 1,560 px wide or more (7.5 of 12
  columns of the 1,560 px page, in a 3:2 frame). From 761 to 1,050 px the frame is 4:5 and at most about 583 × 729 px.
- The viewer shows a room photograph, and the tile picture's viewer the tile picture, as large as the screen allows.
  The template sets no upper size there and offers no larger file for sharp screens.
- The tile picture is drawn at most about 588 × 734 px beside the tables, and on a phone the content's width and at
  most half the screen tall (714 × 422 px at 760 × 844); a slab at most about 231 × 289 px, a round swatch at
  64 × 64 px. The slab and the swatch use the colour's swatch; the tile picture uses it too, or
  `material.<colour>.<surface>.src` where that is another file (D-038).
- The digest writes every picture at most 1,600 px on its longest side and never enlarges one (`MAX_SIDE`,
  `scripts/lib/digest/media.ts`).
- The pilot: hero 1,600 × 1,066 px, card 1,066 × 1,600 px; its 16 swatches 1,600 px on their longest side, 802 to
  1,600 px on the shortest. Over the 148 tile collections on 13 December 2026, the room photographs' shortest sides
  run from 400 to 1,600 px (median 1,066), and the swatches' from 92 to 1,600 px (median 805).

### Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| Catalogue | Codes, textures, uses | Listed. «Ζητήστε το PDF» while its `status` is `request`; a link where the record holds its file |
| Technical sheet | The technical table | The same |
| Certificates, declarations | Sources | Not as files: the owner was asked and did not decide (the specification, "Not decided") |

### Never collected

Prices, stock, delivery times, discounts and ratings; a maker's own filters; anything the page has no place for. For
this family also:

- Packing, GTIN, made sizes and photo credits: no source on the page states them, and the page has no place for them
  (the specification, field map, "Unknown").
- Uses for each surface: Florim states them, but the owner has not decided to add them. The uses stay one list for the
  collection.
- A status for a missing combination of colour, size and surface: the record cannot tell a documented absence from
  silence, so the page asks a question in that cell.

## 2. How the page is laid out

**Compacting (D-211).** The choices lead beside one fixed picture that a size never changes; the codes are under a closed fold; decors are
chosen in the same place. "Compacting (D-211)" of `docs/design/pages/TILE_COLLECTION.md` holds the
rules, and governs any differences below.

**v2 (D-180).** The layout below is the v2 design of pull request #103. Where an update further down (D-122 to D-125)
says otherwise, v2 holds: the question about the collection stands in the page links (page context only: no Save
plus, no attachment), Add to board sits under the tile picture, the actions row is `.tc-actions` under the size rows.

**Product choices (D-125).** Keep the opener to the description and labelled facts. Omit free-text fact notes and collection actions.
Keep the technical tables. Mark the chosen article in its row and announce the change. Omit the repeated
selection line and the general advice below the actions. Keep requests specific to an article, product or file.
Apply the tile exclusions in `docs/locks/product-sheet.md` before building cards or counts. Keep mosaics and decors.

**Catalogue update (D-124).** Use the shared disclosure and grid controls and keep the save plus distinct. Carry
the selected article and its dimensions into a sample or information request. Keep the request type editable and the message separate. The shared rules in `docs/design/pages/FRAME.md` and this update govern any
differences below.

**Visibility update (D-123).** Use the shared catalogue sizes and contrast on comparison details. Keep code,
finish, save and enquiry actions legible in the chosen range. Retain the range boundaries of the phone action
bar and the exact selected article when saving. The shared rules in `docs/design/pages/FRAME.md` and this update
govern any differences below.

**Interaction update (D-122).** Where a tile has an article selection, keep Save and the request action in the
frame's phone row. The row belongs to the sizes area. Hide it in comparison and restore it with the chosen
article. Keep the opener free of actions.

One template draws every page of this family. Its files, in the data file's `layout.files`:

- `web/wp-content/themes/afoideli/inc/tile-collection.php`: the route, the page's values from the record, the head and
  the structured data, and what the request band names for these pages;
- `web/wp-content/themes/afoideli/views/tile-collection.php`: the page's main element;
- `web/wp-content/themes/afoideli/assets/css/tile-collection.css`: its sheet;
- `web/wp-content/themes/afoideli/assets/js/tile-collection.js`: its script, which reads only the page's HTML;
- `web/wp-content/themes/afoideli/inc/family.php`: the shared base every family is built on (D-115): the route of a
  record's page, the page record, the head tags, the trail, the readers of a record's values, the request band. It is
  pinned here, by the first family, because a file belongs to one lock; a change to it changes every family's pages
  and is proved on all of them before this lock is pinned again. Since D-121 it also prints every family's pictures'
  `srcset` and `sizes` (`afoideli_family_srcset_attrs()`) and their preloads' `imagesrcset`;
- `web/wp-content/themes/afoideli/inc/pictures.php` and `web/wp-content/themes/afoideli/inc/pictures.json`: the
  pictures' widths (D-121), the rule the theme and `npm run media:widths` both read, and the base's reading of it.

A record with `category: tiles` and a published page takes this layout (D-030). A new collection never brings a
layout, a style or a script of its own.

### Sections

Phone: the proposal's layout at 390 px. Wide screen: from 1,051 px.

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |
| 1 | Breadcrumb: Αρχική › category › sub-category › name, in the opener's text column | Always | No `sub`: the trail goes from the category to the name | The shorter trail with «…», above the name | The whole trail, above the name |
| 2 | Opener: maker and the one `h1`, room gallery, one sentence, labelled facts | Always | No picture: «Εικόνα σε αναμονή». One picture: no count and no arrows. No fact row: no facts list | Name, room, sentence, facts. Swipe or arrows; count before the arrows | Text 5 : room 7 from 761 px |
| 3 | Page links, «Σε αυτή τη σελίδα», and «Ρωτήστε για τη συλλογή» | Always (the question stands alone where no section link remains) | Each link goes with its section | The row wraps; with four links the question takes its own line | One row, the question at its end |
| 4 | Colours and textures (`#range`): the chosen colour's `h3`, the palette (a name filter above eight), the textures, the tile picture with Proportions · Close-up and Add to board | At least one colour | Left out, with its link. One colour: shown plainly | Name, palette, the tile picture full width, textures | Picture 5 : controls 7, then halves from 1,051 px, the picture kept in view |
| 5 | Sizes and codes (`#sizes`): the surface, six rows around the choice, All sizes, Compare beside the heading, the actions | `formats` has a row | The tables, the comparison, the surface and the selection are left out; the picture shows the whole piece | The one-colour view; the comparison scrolls inside a labelled region, the size column pinned | Under the colour controls |
| 6 | Products (`#products`) | At least one product | Left out, with its link | Two cards across | Four cards across |
| 7 | Technical data and files (`#documents`) | `technical` or `downloads` | Left out, with its link | Heading, disclosure, files | Heading 5 : files 7; the open table takes the full width |
| 8 | Showrooms | Always | – | Under the technical section | Under the technical section |
| 9 | The request band (`#enquiry`) | Always | – | The theme's | The theme's |

More than eight products: the first eight, then the rest under «Εμφάνιση όλων (N)». Without script the page reads in
full: every colour, texture, size row and code is in the HTML, and the disclosures hold their content.

### Frames and grids

| Element | Frame or grid | Token or rule of `docs/rules/design.md` |
| --- | --- | --- |
| Opener | One column; two from 761 px, 5 : 7, the room centred | `layout-max-width` (1,560 px) |
| Room gallery | 3:2 on phones and from 1,051 px; 4:5 from 761 to 1,050 px; one photograph per frame; no corner mark | `aspect-editorial`, `aspect-gallery` |
| Viewer | The whole screen; the photograph whole inside it | – |
| Base-colour slab | 4:5; a flexible grid on phones, four across from 761 px, six (at most 80 px) from 1,051 px; above eight, a scrolling grid of 80 px slabs | `aspect-collection-card` |
| Texture swatch | Round; 44 px, 52 px from 761 px | `aspect-swatch`, `size-touch` |
| Tile picture | A panel `clamp(240px, 37svh, 390px)` tall on a phone, full width; from 761 px beside the controls, kept in view, as tall as the controls or the screen. «Αναλογίες»: the swatch cropped around its centre to the chosen size's printed proportion, with an edge shadow; «Κοντινό»: the material close. No sizes: the whole piece, contained, taller panel. Hidden in the comparison | `--photo-height`, `duration-base` |
| Size tables | Rows at least 44 px high; each table scrolls inside its region; six rows around the choice until «Όλα τα μεγέθη» | `size-touch` |
| Product cards | Square picture; two across, four from 1,051 px | `aspect-*` 1:1 for model cards |
| Technical table | At least 64 rem wide; the property column pinned; the full width when open | – |
| Board dialog | At most 29 rem wide, the picture 80 px, boards A and B side by side | – |

### What may differ between two pages of the family

| Difference | Decided by | Values |
| --- | --- | --- |
| The palette grouped by base colour, the tables split by texture | Every colour has `base` and `texture` | Grouped, or one row of colours and one table |
| Surface groups in the tables | `surfaces[]` empty or not | Groups, or one group without a heading |
| The selection the page opens on | The first photograph's first `shown[]` row with a `code` and no `ref` | That article, or the first code in reading order |
| The colour filter | More than eight colours | Shown, with the scrolling grid; or not |
| Proportions · Close-up | The chosen size is two explicit dimensions | Shown; or the close-up only |
| The surface choice | `surfaces[]` | A choice; a lone surface as text; none |
| Add to board's answer | The Moodboards selection route (D-160) | An exact article, or a visual reference said before adding |
| The selected article's action | `enquiry.types` holds `samples` | «Ζητήστε δείγματα», or «Αίτημα» |
| A colour's state | `colours[].status` | Plain; «Δεν διατίθεται», crossed out; «Κατόπιν ερωτήματος» |
| A row's badge and note, the legend | `formats` rows' `label`, `note`; `formatLegend` | Shown, or not |
| The tile picture by surface (D-038) | `material.<colour>.<surface>.src` of the chosen article's colour and surface, where it is not the colour's swatch's file | That picture, with the surface's name in its alternative text; or the colour's swatch |
| A section shown or left out | Its fields, as "Sections" says | Shown, left out |

No slot: no record is drawn differently by its name.

### Shared parts

The header, the menu, the footer, the request band (`views/enquiry-band.php`, D-030) and the showrooms block are the
frame's. The product cards use the theme's card styles; this family's view prints their markup.

## 3. How it is published and found

### The road

The same for every family (`docs/runbook.md`, "Changing the catalogue"). This family adds:

- No template work: a record with `category: tiles` gets this page when it is imported (D-030).
- In the sidecar, where the maker prints them: `bases` and `textures` (D-028); `pictured` for a photograph whose
  maker's list names what it shows (D-029); `gallery` for every further room photograph, each with its alternative
  text in both languages (D-023, D-028); `optionImages` entries that name `surfaces`, for a picture of a colour in a
  surface (D-038).
- New photographs go to the picture store by `docs/runbook.md`, "A collection with new pictures" (D-026).

### Before a record is published

| The record holds | Why |
| --- | --- |
| `name`, `brand` | The `h1`, the maker's link, the title and the structured data |
| `summary.el`, `summary.en` | The opener's one sentence and the description, in each language |
| `media.card.src`, `media.card.alt.el`, `media.card.alt.en` | The one picture every record has (the hero may be missing): the room gallery and the social picture fall back to it, and its alternative text goes with it in each language |
| `enquiry.types[]` | The selected article's action and the request band's type |

A record with `flags`, or whose `status` is not `published`, is marked `noindex` whatever it holds. A published record
is still not enough for its page to be indexed: the theme's stage decides too (below, "Indexing and the sitemap").

### What the page gives a search engine

| Output | Rule for this family | Built from | State |
| --- | --- | --- | --- |
| Title | `{Name} · {Brand} · Αφοί Δελή`, in English `· Afoi Deli`; `seo.title` replaces it | `name`, the brand's `name`, `seo.title` | Verified: the build's check of all 148 tile collections in both languages, and an independent check on 13 December 2026 (five collections, Greek and English, without script). The owner has not answered the pattern in words: open question 8 |
| Description | `seo.description` when supplied, otherwise `summary` | `summary`, `seo.description` | D-125 |
| The one h1 and the headings under it | The specification's outline, in the HTML before any script; a section left out takes its heading with it | `name`, the fields of each section | Verified: one `h1` on all 148, in both languages, and kronos-crush, kronos-talco and kronos-giant leave out what they lack with its heading and its page link (the build's checks, `docs/STATE.md`); one `h1` and no heading level skipped on the ten pages of the independent check |
| Canonical address and the page's other language | The page's own address without a query; `hreflang` `el`, `en` and `x-default` (the Greek), only for a language with a published page | `slug`, the record's published pages | Verified by the independent check: the own address with its final slash and no query, also when a selection's query is given; `el`, `en` and `x-default`, the same set in both languages |
| Indexing and the sitemap | A page is `noindex, nofollow` (robots meta and `X-Robots-Tag`) unless the theme's stage is `production` and the record is `published` with no `flags`. The theme's stage is `site.stage` of the theme's `data/manifest.json`, `review` today; the server's `WP_ENVIRONMENT_TYPE` does not change it. In the sitemap: published collections in both languages, no address with a query | `status`, `flags`; the theme's stage | `noindex` verified on staging: meta and `X-Robots-Tag` on all ten pages of the independent check. The published case was seen once, on the checker's scratch copies only: the server at production and the record published, still `noindex`; with the manifest's stage also at production, indexable, canonical and alternates unchanged. Which setting decides must be settled before the site goes live: open question 18 of `docs/STATE.md`. Sitemap decided: it does not exist yet |
| Structured data | A `CollectionPage` (name, description, image, address, language, `about` the collection and its maker as a `Brand`) and a `BreadcrumbList` matching the trail. No `Product`, offer, price, availability, rating, GTIN or article code | `name`, the brand, the description, `media.hero` else `media.card`, the trail | Verified as far as this: one block on all 148 (the build's checks); on the ten pages of the independent check it parses, holds the two nodes and nothing sold (no `Product`, offer, price, availability, rating, GTIN or article code). No validator has run. Its `name` is «Name · Brand», which the page shows as two pieces. The owner has not answered the type in words (pull request #12, D-037) |
| Pictures | `img` with `width`, `height` and alternative text; the first loaded at once, the rest lazily. The social picture is the hero, else the card | `media.*` | Verified by the independent check: every `img` has `width`, `height` and `alt`, and only the logo and the first room photograph load at once; `og:image` is the hero. A gallery of many photographs has not been seen |
| Links to the page and from it | The brand page, the category and sub-category pages where they have one, every product page; a caption row to its article or product | `brand`, `category`, `sub`, the product records, `media.*.shown[]` | Verified by the independent check: links to the brand, the category, the sub-category where the record has one, and every product (pilot 11 of 11, kronos-talco 6 of 6). Without Polylang Pro, English links to pages the theme does not draw yet answer 301 to the Greek page |
| `llms.txt` | Not this family's: the site's, later | – | Decided: it does not exist yet |

The facts are in the HTML the server sends. Verified: on all 148 tile collections every code of the record is in the
HTML once, 120 for the pilot (`docs/STATE.md`); the independent check counted the same on its five (pilot 120,
florim-i-filati 102, kronos-talco 1).

After D-038, on 14 December 2026, a separate session compared the HTML of all 148 tile collections, in both
languages and without script, with `main`'s. On every page the title, the meta tags, the canonical address, the
language links, the structured data, the headings and the article codes are the same, there is one `h1`, and every
`img` has `width`, `height` and alternative text (`docs/STATE.md`).

### The questions the page answers

| A visitor or an answer engine asks | Answered by | From the field | When the field is empty |
| --- | --- | --- | --- |
| What is this collection and who makes it? | The opener and the trail | `name`, `brand`, `category`, `summary` | Not published |
| Which floor is pictured? | The caption and the alternative text | `media.*.shown[]`, `media.*.alt` | No caption; the alternative text names the room only |
| Who designed it? | The facts | `keyFacts` | Left out |
| What uses does the collection list? | The facts | `applications` | Left out |
| Is this finish right for my pool, wall or floor? | A question to the showroom | – | No claim: the collection's list is never applied to each finish |
| What colours and textures exist? | The palette and the table headings | `colours` | The maker's names, ungrouped |
| Which sizes and thicknesses, which code? | The size tables | `surfaces`, `formats` | A question in the cell |
| Is there a matching decor or mosaic? | The product cards | Product records | Left out |
| Which result belongs to which thickness? | The technical table | `technical` | Blank and unknown cells kept apart |
| Can I get the catalogue or the technical sheet? | The file list | `downloads` | Left out |
| Can I save this tile or ask for a sample? | The actions and the request band | `enquiry.types`, the selection | Leave article actions out |
| How many tiles in a box? | Nothing | Packing is not collected | A question to the showroom |

### After it is live

Not settled. The specification lists the checks run on the template ("Verification and handoff"), not what to look at
for each new collection once it is live. The owner settles it. The form suggests: the page at 390 and 1,440 px in
both languages, its title and description, its structured data in a validator, and its place in the sitemap. No
validator has been reached from the build's machine, and the sitemap does not exist yet.

## 4. What loads when, and its budgets

Declared on D-115, as the page stood when it was built: this family predates the rules of `docs/rules/performance.md`
(D-103) and is in its "Older pages to follow up". Bounding what it reads is that follow-up, by the owner's decision in a
pull request of its own; D-115 changed no page.

### The data it reads

At a request: the collection's record (one read), its maker's record, each product of the collection in the page's language (its post, then its record, one read each: the collection's size bounds them), the category's and sub-category's names from their terms, and the band's two showrooms.

### The first HTML, and what comes later

| In the first HTML | Fetched when asked |
| --- | --- |
| The head; the trail and heading; the gallery; the facts; the range with every code; the products' cards; the files; the band | Nothing: the selection, the enlarged view and the request are the page's own script on what the HTML holds |

### When data is missing

| Missing | The page |
| --- | --- |
| A picture | The theme's «Εικόνα σε αναμονή» |
| Summary, facts, files, products | Left out (part 2, "Sections") |
| A selection the record does not hold | The page's own, with the notice |
| The plugin inactive | The address falls back to what served it before |

### Caches

The page depends on the address's selection (`col`, `sur`, `cod`) only for its opening state; its canonical address is one. The import empties the object cache. Nothing personal enters the page.

### Pictures (D-121)

Every picture of the store is printed with `srcset` (its widths of `inc/pictures.json` and itself) and the `sizes` of
its slot, by the base's `afoideli_family_srcset_attrs()`; `src`, `width`, `height`, `alt`, the frames and the crops are
as before. The first picture loads at once (`fetchpriority="high"`, its `sizes` without `auto`); every other is lazy,
its `sizes` led by `auto`. A swatch named by its path alone, whose width the record does not give, asks for the widths
every picture has (320 and 640) and the picture itself. The `sizes` below are written in `afoideli_tc_sizes()` (`inc/tile-collection.php`); the widths drawn were
measured in Chrome at 390, 768 and 1440 px on `/collections/florim-sensiterre/` on 18 December 2026 (a sweep from 320 to 1920 px holds every
`sizes` within 2% under and 2% over what is drawn, but a fixed small size, which is a ceiling).

| Slot | Drawn at 390 / 768 / 1440 px | `sizes` |
| --- | --- | --- |
| The gallery's photograph (`.tc-photo`); the head's preload | 390 / 396 / 730 | `(max-width: 760px) 100vw, (max-width: 1560px) 51.5vw, 800px` |
| A colour's slab (`.tc-cut`), a swatch | 52 / 88 / 80 | `(max-width: 760px) 25vw, (max-width: 1050px) 12vw, 80px` |
| The tile picture (`.tc-sample`), its panel in close-up | 390 / 312 / 689 | `(max-width: 760px) 100vw, (max-width: 1050px) 40.6vw, (max-width: 1560px) 47.9vw, 750px` |
| A texture's round (`.tc-round`), a swatch | 44 / 52 / 52 | `(max-width: 760px) 44px, 52px` |
| A product's card | 170 / 345 / 314 | `(max-width: 760px) calc(50vw - 23px), (max-width: 1050px) 46.4vw, (max-width: 1560px) calc(22.4vw + 1px), 350px` |

v2 (D-180): measured again in Chrome at 320, 390, 760, 761, 768, 1050, 1051, 1280, 1440, 1560 and 1920 px on the pilot,
20 December 2026.

The base's picture widths, `inc/pictures.php` and their rule `inc/pictures.json`, which `npm run media:widths` reads too, are pinned with the base by this lock (D-121): a change to the rule changes every family's pages and every file of the store. The tile picture follows the selection (D-038): an article's radio button carries `data-picture-srcset` beside `data-picture`, and the swatch's own `srcset` is read from the swatch's `img`; the script sets both and never makes an address. The viewer and the detail view show the picture itself.

**Finish selection (D-126).** A saved article has its own photograph and a separate colour sample. Store the original swatch URL as a string, leaving out an absent sample. Check the saved colour chip for CSALUNWK12 in both languages.

### Budgets and tests

The page type's budgets (`config/budgets.json`, `collection`): 300,000 B of HTML, 75,000 B gzip, 3 queries that read a record, 60 queries. Measured on 18 December 2026 with
`scripts/perf/measure.mjs` on the test site, the catalogue of that day:

| Page | Measured |
| --- | --- |
| `/collections/florim-sensi/` | 253,264 B, 21,077 B gzip, 30 queries, 10 that read a record |
| `/collections/kronos-crush/` | 29,611 B, 6,979 B gzip, 18 queries, 4 that read a record |

v2 (D-180), 20 December 2026, the catalogue of that day, five runs, on a local MariaDB site:

| Page | `main` at `9302c96` | v2 |
| --- | --- | --- |
| `/collections/florim-sensiterre/` | 137,242 B, 18,380 B gzip, 38 queries, 12 that read a record | 139,709 B, 19,084 B gzip, 38 queries, 12 that read a record |
| `/en/collections/florim-sensiterre/` | 129,087 B, 16,598 B gzip, 38, 12 | 131,308 B, 17,149 B gzip, 38, 12 |
| `/collections/florim-i-filati/` | 118,429 B, 16,400 B gzip, 22, 4 | 119,638 B, 17,029 B gzip, 22, 4 |
| `/collections/kronos-crush/` | 44,860 B, 9,184 B gzip, 18, 4 | 44,494 B, 9,198 B gzip, 18, 4 |

Where a number is over its budget, the page is as it was built; it is the follow-up named above, not a new exception.

| Test | Holds |
| --- | --- |
| `tests/wp/corpus.mjs` | Every page of the family, in both languages and with the queries its address accepts, against a capture: a change that must not change a page is proved by it (D-115) |
| `tests/content/integrity.test.ts` | The records the page reads hold their references |
| `tests/wp/suites/tile-collection.mjs` | v2 (D-180): the pilot's server HTML in both languages, the design's regression records, every tile collection in both languages, the budgets |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- tile-collection --decision=D-NNN --note="what changed"`. The data file keeps the history.
