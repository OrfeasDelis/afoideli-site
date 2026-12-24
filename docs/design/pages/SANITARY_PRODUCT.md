# The sanitary product page

## Rooms first (D-222)

The look is the owner's reference of 24 December 2026, shared with the category and the collection
(`inc/sanitary-shared.php`, `sanitary.css`, `sanitary.js`). It replaces the look of D-111, D-122 to D-125 and D-215 here; what those say of
parts, evidence, addresses and saved items holds. The page follows its record; no model, maker or gallery place is named in it.

| What the record holds | What the page shows | When it is silent |
| --- | --- | --- |
| `gallery[]`, `media.card` | The stage: each file once, the front view (`media.card`) first, then the record's order. A room fills the frame; a piece on a plain ground is shown whole (`inc/piece-frames.php`). Thumbnails and arrows from two pictures on | One picture: no arrows, no thumbnails. None: no stage |
| Rooms, a picture of the piece alone, `preview` | «Χώρος», «Προϊόν», «Δοκιμή», each only where it exists, and none where only one does | – |
| `finishes[]` | None: no control. One: a label with its sample. Several on one part: one palette. Several parts: one selector each with its current choice, one palette open; a part of one finish is fixed. Lacquer and wood have their headings in the cabinet's palette | – |
| A key fact that is a measure (a size label, or figures × figures with cm or mm) | «Διαστάσεις», closed with the measure and its unit; open, a small picture, each measure under the record's own label, and the `related` pieces of the same fixture with a measured width of the same part. Several measures: closed, the widest one with its label | No fold; nothing is read from a name or a code |
| Code (the chosen finish's own first), `features[]`, the other key facts, the summary's own words, the designer | «Λεπτομέρειες» | No fold |
| `options[]` | «Προαιρετικό κάθισμα» when every piece is a seat, else «Προαιρετικά εξαρτήματα»: picture, type, code, its own finishes, save, take out | No fold. `related` and photographs never make an option |
| `downloads[]` | «Αρχεία και πιστοποιήσεις»: a link when `available`, a request otherwise, and one request for drawings, certificates and other data | No fold |
| A key fact «Note» | The maker's caution, above the request button | Left out |
| Several parts | «Επιβεβαιώνουμε τον συνδυασμό με το εργοστάσιο.» | Left out |
| The collection's card (`rooms`, `scenes`) | «Η συλλογή στον χώρο»: up to eight, each named by the collection, none the stage holds, no picture of a piece alone | No section |
| `related[]` | «Από τη συλλογή …»: the shared cards | No section |

**What the stage shows for a choice.** The photograph that proves every chosen part; else the illustration, when the tracing stands and
every part is chosen and has a sample; else the original front view, «Ενδεικτική φωτογραφία», with the chosen samples beside the words. An
address without a choice and without proof opens on the first room, labelled the same way. The illustration is
«Ενδεικτική απεικόνιση» under the stage and in the enlarged view, where the original is the next picture. It is never saved, previewed or in
the structured data. A tracing stands only when `preview.src` is the file at `preview.image` and `review` is left out; `pending` keeps it off.

**Addresses.** `?fin=`, or `?bas=`, `?cab=`, `?tow=`, with `&sel=part` while a part is open; `&opt=<product id>` for an optional piece and
`&opf=<its finish id>`. An unknown, repeated, array or obsolete value is said in one notice; the valid ones are kept. In partial mode an
invalid part stays open. The canonical address has no query; every one is kept on the other language's link.

**Saving and asking.** The saved item's id is as before (D-126); it carries the photograph that proves the choice, else the front
view, and the samples. The optional piece is not in it: it is saved and asked for by its own address (`/products/<seat>?fin=<finish>`). A file is
asked for by `/products/<slug>?doc=<key of its English label>`, or `?doc=more`; the server names it from the record
(`afoideli_sanprod_enquiry_file()`), apart from the visitor's message.

**What is fetched when.** One record (the product's); the cards of its collection, its related and its optional pieces from the listing
tables. The opening picture first; every other picture lazily; the trial's samples when the trial is shown. Nothing else is asked of the server.

**Without script.** The choice is a form with «Εφαρμογή επιλογών», every palette open; thumbnails and rooms are links to the pictures; the server
draws the illustration too.

## Before D-222

**Status.** Built from GPT's design, pull request #50, merged by the owner on 16 December 2026 at 21:35 Athens time
(D-111). Built in #55, merged by the owner on 17 December 2026, and locked on D-112 (`docs/locks/sanitary-product.md`).

The first design was `docs/design/proposals/sanitary-product/`; its look is replaced. This file says how the template draws the page
from the records. The template: `inc/sanitary-product.php` (route, model, head, structured data, the names a request takes),
`views/sanitary-product.php`, `assets/css/sanitary-product.css`, `assets/js/sanitary-product.js`.

## Pages

| Address, also under `/en/` | Shows | When |
| --- | --- | --- |
| `/products/<slug>/` | The product, opening on its own selection | `<slug>` is a published product of the category `sanitary` (its own `category`, else its collection's) in the language |
| `/products/<slug>/?fin=<finish id>` | The same page, opening on that finish | A piece of one part; the id is one of its finishes, given once |
| `/products/<slug>/?bas=<id>&cab=<id>` (and `tow=` for a towel rail) | The same page, opening on one finish of each part | A piece of several parts; each id is one of that part's finishes, given once |

The keys are three letters at most, which the request band's rules allow in an attached address
(D-036); the proposal's `basin` and `cabinet` are `bas` and `cab` (D-111, point 4). A product of another category keeps
its own family. With the plugin inactive the address falls back to what served it before.

## Parts

A finish belongs to a part of the piece, read from its material, which follows from the heading its maker prints over
it (`finishes[].group`, the sanitary collection's rule, `docs/locks/sanitary-collection.md` part 1, rule 2): ceramic is
the washbasin's, lacquer and wood the cabinet's, a towel rail's finish its own. An article sold separately
(`separate`) is not a finish.

| The record's finishes | The page |
| --- | --- |
| Of one part (a WC, a bidet, a washbasin, a cabinet alone) | One palette, «Φινίρισμα», in the record's order; headings only where its materials differ; `?fin=` |
| Of several parts (Itaca's vanities, Teseo's shelf with its towel rail) | A palette for each part, in the order washbasin, cabinet, towel rail: «Νιπτήρας» (for a `vanity` or `basin`; else «Κεραμικό»), «Έπιπλο», «Πετσετοκρεμάστρα», headings («Λάκα», «Ξύλο») only where a part has several materials; `?bas=`, `?cab=`, `?tow=`; the line «Επιβεβαιώνουμε τον συνδυασμό με το εργοστάσιο.» |
| None | No palette |

## The opening selection

Part by part: the address's, where it is valid; else the gallery's first photographed pair (for a piece of one part,
its first photograph tied to a finish); else the first finish with a photograph of its own; else the first finish.
Itaca's WC opens on Lino, Itaca 128 on Avena with Rovere sbiancato.

## Photographs and finishes

A photograph is tied to a finish only where the record says so (`finishes[].image`, a place in `gallery`). For a piece
of several parts, a photograph tied to one part's finish is a photographed pair when its caption (or alternative text)
also names exactly one finish of each other part, in words other than the tied finish's own: Itaca 128's
«Avena / Rovere sbiancato» is; its «Arenaria», tied to the ceramic, is not, though a lacquer bears that name too.

What is shown for a choice, the illustration, the sections and what follows a choice: «Rooms first» above.

## Search and publication

| Output | Rule | State |
| --- | --- | --- |
| Title | `seo.title`, else «heading · type · maker · Αφοί Δελή» | decided, built |
| Description | `seo.description`, else `summary`, else a line of the name, type, collection, maker, facts and finish count | decided, built |
| Headings | h1 the heading; h2 «Η συλλογή στον χώρο», «Από τη συλλογή …», the band's; h3 each related piece | decided, built |
| Canonical, languages | One per language, without the selection; `el`, `en`, `x-default` where published in both | decided, built |
| Indexing | Not before production, nor a record not `published` or flagged; a selection is never a page of its own | decided, built |
| Structured data | ItemPage, Product (name, maker, type, picture, summary), BreadcrumbList; nothing sold: no Offer, price, availability, rating, GTIN, code or finish | decided, built |
| Pictures | The opening photograph preloaded, high priority; the rest lazy; the record's alternative text; thumbnails and samples empty | decided, built |
| Without script | The opening picture and a link to every other, every fact, finish name and sample, the choice as a form, the files, the related links and the form | decided, built |

## Data, loading and budgets

Page type `product` (`config/budgets.json`: HTML 300,000 bytes, 75,000 gzip, 4 record reads, 60 queries). A request
reads the product's record, the sanitary collection's and the sanitary category's cards for its collection, its related and its
optional pieces (one query each; on a Greek page one more for a piece whose name ends in its English type), and the request band's two showrooms; no other record where the tables hold the
cards. Its related pieces are bounded by the record's `related` list. Nothing is fetched later. Caches: the import
empties the object cache; nothing personal enters the page.

## Field map

| Field | Outcome |
| --- | --- |
| `name`, `brand`, `type`, `summary`, `features`, `keyFacts`, `downloads`, `gallery`, `media.card`, `related`, `finishes[]` | Exists |
| A finish's part and material | Derived, from `finishes[].group` (the sanitary collection's rule) |
| A photographed pair | Derived, from `finishes[].image` and the picture's caption |
| A finish's own code | Exists, as `finishes[].note` where it is one code |
| The designer, the collection's name and whether its types tell its products apart | Exists, on the collection; read from the listing tables' cards |
| `options` (separately sold pieces that fit) | Exists (D-222), each with its source document |
| `preview` (the tracing of a front view) | New, editorial (D-111): schema version 4; the sidecar's `products.items.*.preview`, its picture named by file; Itaca 128's is the proposal's tracing, written in its record by hand (Itaca is kept by hand, D-072) |
| An editorial opening finish (the proposal's Agave) | Unknown: no field; the rule above decides (D-111, point 3) |
