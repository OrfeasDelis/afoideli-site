# Lock: Product sheet, tile products

This family draws the page of every product whose record's `category`, or else its collection's, is `tiles`, in Greek
and in English (D-041): a tile, a decor or a mosaic. It was designed and built on
Florim SensiTerre's Modulo listello. The products of the categories of `AFOIDELI_PS_OTHERS` use the sheet until each has its own (D-215); taps and sanitary ware are not this family's: a tap product's sheet is
designed anew (D-040).

**Tile decors open in their collection (D-221).** The address of a tile product whose collection is published answers 302 at review and 301 at
production to that collection's page on the finish asked for, else the first. This sheet draws a tile product only where it has no published
collection, and the products of the other categories as before. A saved item that holds a product's address is still named in a request.

**Accessories say when a photograph is the model's (D-229).** On the sheet of a category browsed by use, a finish without a photograph shows the model's: the
picture no finish names, else the card's. «Φωτογραφία μοντέλου» stands on it. Where that picture is another finish's own, the saved item has none. Every other
product is as before.

| Item | Entry |
| --- | --- |
| Pages | `/products/<slug>/` and `/en/products/<slug>/` |
| Records | Product records whose `category`, or else their collection's, is `tiles` (551 on 14 December 2026, in 124 collections, all `status: review`), and their collection records for the trail, the colour order, the room photograph and the files link |
| Pilot | Florim SensiTerre, Modulo listello, `florim-sensiterre-modulo-listello` |
| Specification | `docs/design/pages/PRODUCT_SHEET.md` |
| Approved | The design: GPT's proposal, pull request #16, merged by the owner on 14 December 2026; his words, "I need the product merge from the gpt suggestion for the single tile product, and the faucets from the gpt as well merged" (D-040). The build: pull request #23, merged by the owner on 14 December 2026 at 20:37 Athens time, merge commit `522bf20`; his words, "23 merged" (D-047) |

**What rests on his merge, not on his words.** Pull request #23 left these points to him and said that the build does
what it describes until he says otherwise. He merged it without answering them, so his merge approved them as built.
None is decided in his words, and each stays his to change: by a new decision, then a new pin of this lock.

- The size guides and the close framing, for the pilot only, as this lock's one slot (D-046, below).
- Sizes shown as the record stores them, «30x30», where the proposal wrote «30x30 cm» (394 of the 519 rows of
  `formats` of tile products store no unit).
- The title and description patterns, and the structured data: an `ItemPage` with a `Product` and no offer (D-044;
  open question 8 of `docs/STATE.md`).
- The build's choices in D-043: the finishes in the collection's colour order; a finish without its own photograph
  showing the product's own picture, never another finish's; the product's own files not listed; and the others it
  lists.
- How the family joins the router, the filter `afoideli_family_route` (D-042), and what the request band names (D-045).
- The proposal's two questions: the first article is the one the collection's lead photograph names; the guides
  appear on the pilot.

## 1. What to collect

**Scope (D-125).** Screen every maker's rows and standalone products before publication. Exclude stair
treads (Gradone, Gradino), their left and right corners, skirting (Battiscopa), coping, edge profiles and
L-shaped finishing pieces. Use the documented type and name. A narrow format alone does not disqualify a
decor, listello or mosaic. This removes 194 of the original 551 products.

For every later tile product. A collector reads this before opening a maker's site. The data file lists the paths:
"The collector writes" is a path of `data/collected.json` (`collected:`), "The sidecar decides" a path of
`data/site.json` (`sidecar:`).

A tile product reaches the records by one of two roads, and the collection's collector chooses by how the maker prints
it:

- **Decor rows** (the pilot): the maker prints decors or mosaics as rows of the
  collection, one row per article, each with its code. The collector writes each row in `collection.decors[]`; the
  sidecar's `decorProducts` names the row's key that groups rows into products (`by`, such as `family`), the type of
  each product in both languages, the image mode and the proof that each row's photograph shows that row
  (`scripts/lib/digest/decor-products.ts`). Each group is one product record, and each row one finish of it: the
  collection's colour its name prints as whole words, coded as printed.
- **Products**: the maker prints each piece on a page of its own. The collector writes it in `products[]`;
  the sidecar's `products` maps its printed spec labels (`products.specs`), its type, summary and pictures by item
  (`products.items`), and the groups its finishes are printed in (`products.finishGroups`).

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| Name and maker | `name`, `brand` | The row's family or the product's title; the maker's name | `collection.decors[]` (the key `by` names), or `products[].name` | `decorProducts.by` | Yes | Not published |
| Collection | `collection` | The collection the row or page belongs to | (the collection collected) | – | Yes | Not published |
| Type | `type.el`, `type.en` | The product's type line («Decor», «Mosaic») | `products[].type` | `decorProducts.types`, or `products.items.*.type` | Yes | Not published |
| One sentence | `summary` | The product's own description | `products[].description` | `products.items.*.summary` | No | Left out when recorded as unknown |
| Finishes and their codes | `finishes[]`, `formats[].codes` | The decor rows' colour and code; the product's colour list with an article code each | `collection.decors[].name`, `.code`; `products[].finishes[].name`, `.code` | – | No | No chooser; the model once. A finish without a code: no code shown, no `?cod=` |
| A finish's surface | `finishes[].group` | The surface each decor row prints; the headings a product's finishes stand under | `collection.decors[].surface`; `products[].finishGroups[].heading` | `products.finishGroups.headings` | No | No surface under the name |
| Size and thickness | `formats[].format`, `.thickness` | The decor row; the product's specs | `collection.decors[].size`, `.thickness`; `products[].specs[]` | `products.specs` | No | The column is left out. A thickness not printed stays unknown |
| Surface and other key facts | `keyFacts[]` | The decor row's surface; the product's specs | `collection.decors[].surface`; `products[].specs[]` | `products.specs` | No | Left out |
| The article a room photograph shows | Collection `media.*.shown[].code`, `.ref` (D-029) | The maker's list of what each photograph shows | `collection.images[].shown[]`, `collection.articles[]` | `media.*.pictured` (the tile collection's lock) | No | No room section |
| The page's actions | `enquiry.types[]` | – | – | `enquiry` (the collection's, given to its products) | Yes | The digest refuses a sidecar that names none |

A size is written as printed. Sizes stored without a unit («30x30») are shown so; adding «cm» is a change of the
records, the owner's to decide.

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| `gallery[]` named by `finishes[].image` | Each finish's own front view, the whole piece: the decor row's own photograph (`collection.decors[].image`, tied by `decorProducts.proof`) or the product's (`products[].images[].file`, tied by `products.items.*.finishImages`) | 3:2 on a phone and from 1,051 px, 1:1 from 761 to 1,050 px; contained with the 8% inset (the slot excepted, below) | Not settled (below) | One per finish | «{Name} {Colour}, {type}» |
| `gallery[]` not named by a finish | The product itself, where the maker has no picture per finish (a drawing every row shares: `decorProducts.shared`) | The same | The same | One | Names the product, not a colour |
| `media.card` | The product's card; the page's picture where the gallery is empty | The same | The same | One | The record's `media.card.alt` |
| `finishes[].swatch` | The colour: the collection's colour swatch, or the maker's material picture | Square | The same | One per finish | Empty: the name stands beside it |

A picture of one finish never stands for another. A row whose photograph, seen, shows another row is untied
(`decorProducts.untied`), and its finish shows the product's own picture.

**Smallest side worth collecting.** Not settled, as for the tile collection (open question 16 of `docs/STATE.md`).
The page draws the product's picture in at most 7 of 12 parts of the 1,560 px page, in a 3:2 frame, and the viewer
as large as the screen allows. The digest writes every picture at most 1,600 px on its longest side
(`scripts/lib/digest/media.ts`). The pilot's four front views are 1,600 × 1,600 px.

### Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| The collection's catalogue and technical sheet | Codes, sizes, surfaces | Through the collection's page, «Αρχεία συλλογής» (`#documents`) |
| A product's own files (8 products, Mutina Faces & Figures: the collection's files under shorter names) | – | Not listed (D-043) |

### Never collected

Prices, stock, delivery times, discounts and ratings; a maker's own filters; anything the page has no place for. For
this family also:

- A slip rating, a use or a certificate the maker states for the floor tile only: never applied to the decor (the
  proposal's notes; the specification's field map).
- Packing, GTIN and the unit of a size where the maker prints none: no source on the page states them.
- Whether a front view was reviewed: no field holds it (D-046).

## 2. How the page is laid out

**Compacting (D-211).** No measuring lines, no jump link, no code under each swatch, no underlined secondary action. "Compacting (D-211)" of `docs/design/pages/PRODUCT_SHEET.md` holds the
rules, and governs any differences below.

**Product choices (D-125).** Publish individual tiles, mosaics and decors. Exclude steps, corners, skirtings and shaped edge pieces at
source, including Gradone and Battiscopa. Keep Save and requests tied to the chosen product or article.
Show the selection once at its control and carry the verified choice into the request without visible chips.

**Catalogue update (D-124).** Show the model, documented dimensions, reference, choices and use restrictions
once. Keep supplier details in a keyboard-accessible disclosure with an anchor. Carry the selected article into
the list and the editable enquiry. The shared rules in `docs/design/pages/FRAME.md` and this update govern any
differences below.

**Visibility update (D-123).** For each finish show the official sample when present, then the documented
photograph of that article, then a readable text choice. Retain the checked state, accessible name and article
code through changes and reloads. Keep the phone selection readable and link back to the exact saved code. The
shared rules in `docs/design/pages/FRAME.md` and this update govern any differences below.

**Interaction update (D-122).** On phones use the frame's action row. Show the colour and code at the selector.
Use the current code for Save and the sample or enquiry action. A missing picture does not invalidate a saved
item. Keep copy and file links in the sheet.

One template draws every page of this family. Its files, in the data file's `layout.files`:

- `web/wp-content/themes/afoideli/inc/product-sheet.php`: the route through the filter `afoideli_family_route`, the
  page's values from the record, the head and the structured data, and what the request band names for these pages;
- `web/wp-content/themes/afoideli/views/product-sheet.php`: the page's main element, the proposal's markup;
- `web/wp-content/themes/afoideli/assets/css/product-sheet.css`: its sheet;
- `web/wp-content/themes/afoideli/assets/js/product-sheet.js`: its script, which reads only the page's HTML.

They read the record with the tile collection's helpers in `inc/tile-collection.php` (`afoideli_tc_text()`,
`afoideli_tc_media()`, `afoideli_tc_posts()`, `afoideli_tc_gallery()`, `afoideli_tc_range()` and others), which are
that lock's and are not changed here: a change to those under the tile collection's lock reaches this page too. The
filter's lines in `inc/router.php`, the line of `functions.php` that loads the file and the block of
`inc/enquiry/site.php` that asks `afoideli_ps_enquiry_resolve()` are shared with other families and are not this
lock's. A new tile product never brings a layout, a style or a script of its own.

### Sections

Phone: the proposal's layout at 390 px. Wide screen: from 1,051 px.

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |
| 1 | Breadcrumb: Αρχική › category › collection › name | Always | A category with no term, or a collection with no published page in the language: left out | The shorter trail with «…» | The whole trail |
| 2 | Title: the one `h1`, the maker's link «·» the type, «Στον χώρο» | Always | No type: the maker alone. No room: no jump. A `summary`: one paragraph under the title (9 products) | One column | Two columns, 7 : 5 (equal from 761 px) |
| 3 | The picture (`#sheet`) | Always | No picture: «Εικόνα σε αναμονή», no link. Without script and two or more finishes with a photograph: a list of links to each | Above the panel | Beside the panel, 7 : 5 (equal from 761 px) |
| 4 | Colours and codes: the readout (script only) and one radio per finish | At least one finish | No finish (33 products): no chooser, no readout | Four across, more in rows of four | Four across, in the panel |
| 5 | Facts: size, thickness, surface; the other key facts as a second table, «Άλλα στοιχεία» | Some value of the row | No value: no table. A column with no value is left out | In the panel | In the panel |
| 6 | Actions: «Ζητήστε δείγματα» or «Αίτημα»; «Προσθήκη στη λίστα επιλογών» and «Αντιγραφή στοιχείων» (script only); «Αρχεία συλλογής» | Always | «Αρχεία συλλογής» only where the collection is published in the language and has `downloads` or `technical` | In the panel | In the panel |
| 7 | In the room (`#room`) | One of the collection's room photographs names an article of this product (today the pilot only) | Left out, with its jump. A row with no code, or one the records do not hold, is left out | The heading, the photograph, the links | Text 4 : photograph 8 (5 : 7 from 761 px) |
| 8 | The request band (`#enquiry`) | Always | – | The theme's | The theme's |

The viewer is a dialog: the product's picture with «Προηγούμενο χρώμα» and «Επόμενο χρώμα» (two finishes or more), or
the room photograph alone. Without script the page reads in full: every finish's name and code, the facts and the
room's links are in the HTML, and «Ζητήστε δείγματα» links to `?cod=<code>#enquiry`.

### Frames and grids

| Element | Frame or grid | Token or rule of `docs/rules/design.md` |
| --- | --- | --- |
| Title and sheet | One column; two equal columns from 761 px; 7 : 5 from 1,051 px, at most the page width | `gap`, `layout-max-width` (1,560 px) |
| The product's picture | 3:2 on a phone and from 1,051 px; 1:1 from 761 to 1,050 px; contained with an 8% inset on the card ground | `aspect-editorial`, `aspect-model-card`; imagery, "isolated products are contained and never cropped" |
| The slot's picture (D-046) | The same frames; the piece enlarged past its studio margin (165% of the frame's height), the two size guides beside it, hidden from assistive technology | – (the approved proposal's) |
| Finish swatch | Square; four across | `aspect-swatch`, `size-touch` |
| Facts tables | Rows at least 44 px high | `size-touch` |
| Room photograph | 3:2; the room's chips square | `aspect-editorial`, `aspect-swatch` |
| Missing picture | The dot-grid frame with «Εικόνα σε αναμονή» | The site's placeholder |

### What may differ between two pages of the family

| Difference | Decided by | Values |
| --- | --- | --- |
| A chooser, or the model once | `finishes[]` empty or not (an article sold separately, `separate`, is not a finish) | Chooser, none |
| The finishes' order | The collection's `colours[]` for a finish whose id is a colour's, then the record's order | As the collection, then as the record |
| The picture | The chosen finish's `image`, else the first `gallery[]` picture no finish names, else `media.card` where the gallery is empty | The finish's, the product's own, the placeholder |
| A finish's code and row | The first row of `formats` whose `codes` holds the finish's id | The code and that row's size and thickness; no code |
| A finish's state | `finishes[].status` | Plain; «Δεν διατίθεται», crossed out; «Κατόπιν ερωτήματος» (none today) |
| A surface under each finish's name | `finishes[].group` | Shown, left out |
| The facts' columns and rows | `formats[]`, `keyFacts[]` (labelled Surface, else Finish; the others in the second table) | As the specification, section 5 |
| The sentence under the title | `summary` | Shown, left out |
| The opener's action | `enquiry.types` holds `samples` | «Ζητήστε δείγματα», or «Αίτημα» |
| The article the page opens on | `?cod=`, the collection's lead photograph's `shown[]`, the finishes' codes | The specification, "The selection" |
| The room section | The collection's `media.*.shown[]` naming this product's article | Shown, left out |
| The files link | The collection's `downloads`, `technical` and its page in the language | Shown, left out |

**One slot (D-046):** `florim-sensiterre-modulo-listello`, in the data file's `layout.slots` and in
`AFOIDELI_PS_REVIEWED` of `inc/product-sheet.php`. Its four front views were reviewed by the designer, so its picture
is framed past the studio margin and drawn with the two size guides, whose text is the first size's two sides with
«cm», as the approved proposal draws it. Every other product's picture is contained with the 8% inset and has no
guides. No field of the record says that a picture was reviewed; the owner decides whether one is added, and then
this slot goes, or whether the guides go and the pilot is contained like the rest (open question 25 of
`docs/STATE.md`).

### Shared parts

The header, the menu, the footer, the shortlist and the request band (`views/enquiry-band.php`) are the frame's. The
tile collection's helpers are the tile collection's lock's.

## 3. How it is published and found

### The road

The same for every family (`docs/runbook.md`, "Changing the catalogue"). This family adds no template work: a product
whose `category`, or else its collection's, is `tiles` gets this page when it is imported and published (D-041). Its
records are made by `npm run digest` with its collection, by one of the two roads of part 1. A product of another
category keeps the page it has.

### Before a record is published

| The record holds | Why |
| --- | --- |
| `name`, `brand` | The `h1`, the maker's link, the title and the structured data |
| `collection` | The trail, the title, the colour order, the room and the files link |
| `type.el`, `type.en` | The credit line, the description and the structured data's `category`, in each language |
| `enquiry.types[]` | The page's action and the request band's type |

All 551 tile products hold these on 14 December 2026; none is published yet, so `npm run locks:check` has held them on
no published record. A record with `flags`, or whose `status` is not `published`, is marked `noindex` whatever it
holds, and the theme's stage decides too (below).

### What the page gives a search engine

The build's checks are those of pull request #23 (`docs/STATE.md`, "Checked, and how"): a test site with all records
imported, all 551 tile products requested over HTTP in both languages without script (1,102 pages), and the pilot and
the sparse records of the specification looked at in Chrome.

| Output | Rule for this family | Built from | State |
| --- | --- | --- | --- |
| Title | `{Name} · {Collection} · {Brand} · Αφοί Δελή`, in English `· Afoi Deli`; `seo.title` replaces it (no tile product has one) | `name`, the collection's and the brand's `name`, `seo.title` | Verified on the 1,102 pages. The owner has not answered the pattern in words: open question 8, D-044, D-047 |
| Description | `summary` where the record has one; else a line of what the page shows, «Modulo listello · Διακοσμητικό · SensiTerre · Florim. 30x30 · 9 mm · Ματ. Χρώματα: Rosato, Mattone, Amaranto, Carbone.»; `seo.description` replaces it | `summary`, `name`, `type`, the facts' rows, the finishes' names | Verified: a description on every one of the 1,102 pages. Not answered in words (D-044) |
| The one h1 and the headings under it | `h1` the name; `h2` «Χρώματα και κωδικοί» (hidden); `h2` «Στον χώρο» with a room; the band's `h2`; in the HTML before any script | `name`, the fields of each section | Verified: one `h1` on each of the 1,102 pages |
| Canonical address and the page's other language | The page's own address without a query, also with `?cod=`; `hreflang` `el`, `en` and `x-default` (the Greek), for each language with a published page | `slug`, the record's published pages | Verified on the 1,102 pages |
| Indexing and the sitemap | `noindex, nofollow` (robots meta and `X-Robots-Tag`) unless the theme's stage is `production` and the record is `published` with no `flags`. Selections (`?cod=`) never in the sitemap. In the sitemap: published tile products, both languages, no query | `status`, `flags`; the theme's stage (`afoideli_stage()`) | `noindex` verified on the 1,102 pages at the stage `review`. The production case has not been seen; which setting decides is open question 18. Sitemap decided: it does not exist yet |
| Structured data | An `ItemPage` (url, name, description, inLanguage, breadcrumb) whose `mainEntity` is a `Product` (name, url, `brand` as a `Brand` with its page, `category` the type, `image`, `description` only from `summary`), and a `BreadcrumbList` matching the trail. No `Offer`, price, availability, rating, GTIN, article code or `ProductGroup` | The model, the description, the page's picture without a query, the trail | Verified as far as this: one block on each of the 1,102 pages, which parses and names no offer, price, availability, rating or GTIN. No validator has run. A `Product` with no offer is not eligible for Google's product snippets. The type is not answered in words (D-044) |
| Pictures | `img` with `width`, `height` and alternative text; the opening picture loaded at once and preloaded, swatches and the room lazily. `og:image` the first article's photograph, else the product's own picture | `gallery[]`, `media.card`, `finishes[].swatch` | Verified: every `img` of the 1,102 pages has an `alt`. `width` and `height` are written from the record where it holds a picture's size, and swatches carry a fixed square size; they were not counted by the check. `og:image` built, not answered in words (D-044) |
| Links to the page and from it | The brand, the category, the collection, the collection's files, the room's articles (this product's `?cod=…#sheet`, the collection's `?col&sur&cod#range`, another tile product's `?cod=…#sheet`) | `brand`, `category`, `collection`, the collection's `media.*.shown[]` | Verified on the pilot in both languages (24 scripted checks each, the room's links among them). Without Polylang Pro an English link to a page the theme does not draw yet answers 301 to the Greek page |
| `llms.txt` | Not this family's: the site's, later | – | Decided: it does not exist yet |

The facts are in the HTML the server sends. Verified: on the 1,102 pages every finish's name and all 5,998 codes are in
the HTML, with the facts table and the room's links.

### The questions the page answers

| A visitor or an answer engine asks | Answered by | From the field | When the field is empty |
| --- | --- | --- | --- |
| What is the piece, its collection and maker? | The trail, the `h1`, the credit line | `name`, `type`, `collection`, `brand` | Not published |
| What does each colour look like? | The picture and the swatches | `finishes[].image`, `.swatch` | The product's own picture, else the placeholder |
| Which code goes with my colour? | Each finish's label and the readout | `formats[].codes` | No code shown; never read from a file name |
| What size, thickness and surface? | The facts table | `formats[]`, `keyFacts[]` | Only what the record holds |
| Which items are in the room? | The room's links | The collection's `media.*.shown[]` | Section left out |
| Where are the documents? | «Αρχεία συλλογής» | The collection's `downloads`, `technical` | Link left out |
| Can I ask for this sample? | The action and the band | `enquiry.types`, the chosen code | The model alone |
| Is the decor right for my floor? | Nothing on this sheet | – | No claim; the showroom answers |

### After it is live

Not settled, as for the tile collection (open question 17 of `docs/STATE.md`). The form suggests: the page at 390 and
1,440 px in both languages, its title and description, its structured data in a validator, and its place in the
sitemap, once for each new tile collection's products. No validator has been reached from the build's machine, and
the sitemap does not exist yet.

## 4. What loads when, and its budgets

Declared on D-115, as the page stood when it was built: this family predates the rules of `docs/rules/performance.md`
(D-103) and is in its "Older pages to follow up". Bounding what it reads is that follow-up, by the owner's decision in a
pull request of its own; D-115 changed no page.

### The data it reads

At a request: the product's record (one read), its collection's and its maker's records, the record of each other article the page links to (bounded by the record's references), the category's name from its term, and the band's two showrooms.

### The first HTML, and what comes later

| In the first HTML | Fetched when asked |
| --- | --- |
| The head; the trail and heading; the pictures; the finishes and sizes with every code; the facts; the files; the other articles; the band | Nothing: the selection, the enlarged view and the request are the page's own script on what the HTML holds |

### When data is missing

| Missing | The page |
| --- | --- |
| A picture | The theme's «Εικόνα σε αναμονή» |
| Facts, files, other articles | Left out |
| A code the record does not hold | The page's own, with the notice |
| The plugin inactive | The address falls back to what served it before |

### Caches

The page depends on the address's selection (`cod`) only for its opening state; its canonical address is one. The import empties the object cache. Nothing personal enters the page.

### Pictures (D-121)

Every picture of the store is printed with `srcset` (its widths of `inc/pictures.json` and itself) and the `sizes` of
its slot, by the base's `afoideli_family_srcset_attrs()`; `src`, `width`, `height`, `alt`, the frames and the crops are
as before. The first picture loads at once (`fetchpriority="high"`, its `sizes` without `auto`); every other is lazy,
its `sizes` led by `auto`. A swatch named by its path alone, whose width the record does not give, asks for the widths
every picture has (320 and 640) and the picture itself. The `sizes` below are written in `afoideli_ps_sizes()` (`inc/product-sheet.php`); the widths drawn were
measured in Chrome at 390, 768 and 1440 px on `/products/florim-sensiterre-modulo-listello/` on 18 December 2026 (a sweep from 320 to 1920 px holds every
`sizes` within 2% under and 2% over what is drawn, but a fixed small size, which is a ceiling).

| Slot | Drawn at 390 / 768 / 1440 px | `sizes` |
| --- | --- | --- |
| The piece (`.ps-piece`); the head's preload | 389 / 577 / 841 | `(max-width: 760px) calc(108vw - 32px), (max-width: 1050px) 75.1vw, (max-width: 1560px) 58.4vw, 910px` |
| A finish's square (`.ps-square`), a swatch | 81 / 79 / 111 | `(max-width: 760px) calc(24.4vw - 14px), (max-width: 1050px) 10.4vw, (max-width: 1550px) 7.75vw, 120px` |
| A finish's square holding its own photograph where it has no swatch (`.ps-thumbnail`, D-123), measured on `/products/ceramica-sant-agostino-lunaris-lunaris-deco/` on 19 December 2026 | 81 / 79 / 111 | the square's: `(max-width: 760px) calc(24.4vw - 14px), (max-width: 1050px) 10.4vw, (max-width: 1550px) 7.75vw, 120px` |
| The room's photograph (`.ps-room-photo`) | 354 / 408 / 853 | `(max-width: 760px) calc(100vw - 36px), (max-width: 1050px) 53.1vw, (max-width: 1555px) 59.3vw, 922px` |
| A chip of the room's list (`.ps-chip`), a swatch | 48 / 48 / 48 | `48px` |

A finish's photograph carries `data-photo-srcset`, the product's own `data-general-srcset`, and `.ps-piece` its slot's `data-sizes`; the script sets them with the picture. The enlarged view shows the picture itself. Where a swatch fails and the script shows the finish's own photograph in its square instead (D-123), it takes that photograph's `data-photo-srcset` and the square's `data-sizes` (the thumbnail's), or neither where the photograph has no widths.

### Budgets and tests

The page type's budgets (`config/budgets.json`, `product`): 300,000 B of HTML, 75,000 B gzip, 4 queries that read a record, 60 queries. Measured on 18 December 2026 with
`scripts/perf/measure.mjs` on the test site, the catalogue of that day:

| Page | Measured |
| --- | --- |
| `/products/florim-matrice-trama-3/` | 50,738 B, 8,453 B gzip, 22 queries, 5 that read a record |
| `/products/kronos-talco-mosaico-tessere-2x2/` | 28,405 B, 7,151 B gzip, 22 queries, 5 that read a record |

Where a number is over its budget, the page is as it was built; it is the follow-up named above, not a new exception.

| Test | Holds |
| --- | --- |
| `tests/wp/corpus.mjs` | Every page of the family, in both languages and with the queries its address accepts, against a capture: a change that must not change a page is proved by it (D-115) |
| `tests/content/integrity.test.ts` | The records the page reads hold their references |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- product-sheet --decision=D-NNN --note="what changed"`. The data file keeps the history.
