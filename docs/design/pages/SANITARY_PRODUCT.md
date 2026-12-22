# The sanitary product page

> Since D-218 the owner's interface rules hold here: what they changed is at the end of `docs/locks/sanitary-product.md`, and wins over
> an older line of this page.

## The piece and the room (D-215)

The stage frames the piece by what `npm run frames` measured of its photographs, and the collection's room, read from the
collection's prepared card (`rooms`), closes the page:
"The piece, the room and the other products (D-215)" of `PRODUCT_SHEET.md`. A piece chosen part by part keeps its frame,
which its drawn finishes are laid over; only the ground around it changes.

## Product choices (D-125)

Keep the selection beside each part, including paired finishes. Save and request the configured product
without repeating the selection above the actions or showing “About” chips in the form.

## Catalogue update (D-124)

Keep measurements, selected finishes and use constraints near the product. Preserve a part selected before entry
without silently choosing the other part. Save and reopen the same configuration. Show the full breadcrumb on
request on a narrow paired product. Put secondary technical facts in an accessible disclosure.

The shared rules in `FRAME.md` and this update govern differences with earlier versions.

## Visibility update (D-123)

On phones, give each configured part of a paired product its own labelled shortcut. Show the selected sample
when available. Move focus to the selected option of that part, keep both choices current and save both
together. The saved row names the selected finishes and opens that configuration.

The shared rules in `FRAME.md` and this update take precedence over earlier layout descriptions.

**Status.** Built from GPT's design, pull request #50, merged by the owner on 16 December 2026 at 21:35 Athens time
(D-111). Built in #55, merged by the owner on 17 December 2026, and locked on D-112 (`docs/locks/sanitary-product.md`).

The approved design is `docs/design/proposals/sanitary-product/` (its `NOTES.md` and four pages: Itaca's wall-hung WC
and Itaca 128, a washbasin with a cabinet, each in Greek and English). This file says how the template draws it from
the records. The template: `inc/sanitary-product.php` (route, model, head, structured data, the request band's names
for a selection; it reads the product's record and the cards of the listing tables),
`views/sanitary-product.php` (the main element, the proposal's markup), `assets/css/sanitary-product.css` (the
proposal's sheet) and `assets/js/sanitary-product.js` (the proposal's script).

## Pages

| Address, also under `/en/` | Shows | When |
| --- | --- | --- |
| `/products/<slug>/` | The product, opening on its own selection | `<slug>` is a published product of the category `sanitary` (its own `category`, else its collection's) in the language |
| `/products/<slug>/?fin=<finish id>` | The same page, opening on that finish | A piece of one part; the id is one of its finishes, given once |
| `/products/<slug>/?bas=<id>&cab=<id>` (and `tow=` for a towel rail) | The same page, opening on one finish of each part | A piece of several parts; each id is one of that part's finishes, given once |

A selection the record does not hold (an unknown id, a key given twice, an array value) opens on the page's own
selection for that part, with the notice «Δεν βρέθηκε το φινίρισμα του συνδέσμου. Επιλέξτε από τα παρακάτω.» (one
part) or «Δεν βρέθηκε κάποιο από τα φινιρίσματα του συνδέσμου. Ελέγξτε την επιλογή σας.» (several); the parts it does
hold are kept. The keys are three letters at most, which the request band's rules allow in an attached address
(D-036); the proposal's `basin` and `cabinet` are `bas` and `cab` (D-111, point 4). A product of another category keeps
its own family. With the plugin inactive the address falls back to what served it before.

## Parts

A finish belongs to a part of the piece, read from its material, which follows from the heading its maker prints over
it (`finishes[].group`, the sanitary collection's rule, `docs/locks/sanitary-collection.md` part 1, rule 2): ceramic is
the washbasin's, lacquer and wood the cabinet's, a towel rail's finish its own. An article sold separately
(`separate`) is not a finish.

| The record's finishes | The page |
| --- | --- |
| Of one part (a WC, a bidet, a washbasin, a cabinet alone) | One palette, «Φινίρισμα (n)», grouped by the maker's headings in the record's order; no heading, one group without a name; `?fin=` |
| Of several parts (Itaca's vanities, Teseo's shelf with its towel rail) | A palette for each part, in the order washbasin, cabinet, towel rail: «Νιπτήρας» (for a `vanity` or `basin`; else «Κεραμικό»), «Έπιπλο», «Πετσετοκρεμάστρα», each grouped by material («Κεραμικό», «Λάκα», «Ξύλο»); a group named as its palette is not named twice; `?bas=`, `?cab=`, `?tow=`; the line «Επιβεβαιώνουμε τον συνδυασμό με το εργοστάσιο κατόπιν αιτήματος.» |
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

The gallery: the opening selection's photograph first, then the other finish photographs, then the other pictures, the
front view (`media.card`) last. Each picture is named by the finishes it shows, else «Στον χώρο», the front view
«Πρόσοψη». Choosing a selection shows its photograph; without one, the front view, labelled «Ενδεικτική φωτογραφία»,
with the maker's round sample and the finish's name beside it (a piece of one part). One finish's photograph is never
shown under another's name. A picture's crop follows its record's `position`, else the sheet's rule.

## «Try finishes»

Where the record holds Afoi Deli's tracing (`preview`, D-111) and the piece has several parts, each traced: the
gallery has two views, «Φωτογραφίες (n)» and «Δοκιμή χρωμάτων». The second shows the front view (`preview.image`, a
place in `gallery`) with each part's chosen sample painted over its outline (`preview.parts[].outline`, per cent of the
picture), placed by `sample` (left, top, enlargement); a wooden finish is laid panel by panel (`panels[]`: each
panel's width and the grain's centre), its grain upright; `shade` darkens an ellipse (a basin's rim). Labelled
«Ενδεικτική απεικόνιση», with «Αρχική επιλογή» to return to the opening selection and each part's name and current
value beneath. It opens by itself when a selection has no photograph. It is an illustration in the browser only: never
saved, indexed or shown as a photograph. A tracing belongs to its picture: a new front view needs a new tracing.

## Sections, in reading order

| Section | Shows | From | When absent |
| --- | --- | --- | --- |
| Trail | Home › the category › the collection › the piece | `category`, the collection's card, `type` (else `name`) | The collection's crumb where its page is not published |
| Maker and save + | The maker's link; «Αποθήκευση +», «Στη λίστα» when saved | The collection's card's maker; the shared save list | – |
| Heading, the one h1 | The collection's name where its types tell its products apart (Itaca's), else the product's name; its type on a line beneath | The collection's card (`typed`), `name`, `type` | The type line |
| Summary | One line | `summary` | Left out |
| Gallery | As above, with steps, thumbnails, swipe, the arrow keys and an enlarged view | `gallery[]`, `media.card` | Left out |
| Facts | The size as the sanitary pages print it («53 × 37 × 26 cm», under its own label: «Διαστάσεις», «Διαστάσεις επίπλου»); «Κωδικός», where it is one code, with a copy button, following a finish's own code (Flaminia's `note`); every other key fact; «Σχεδιασμός» from the collection | `keyFacts[]`, `finishes[].note`, the collection's card's designer | Each left out |
| Features, caution | The features as lines; a key fact «Note» as a paragraph of its own | `features[]`, `keyFacts[]` | Left out |
| Palette(s) | As above; the current finish's name beside the heading; «Ονόματα» shows every name | `finishes[]` | Left out |
| Request and files | «Ρωτήστε μας»; «Τεχνικά αρχεία (n)» opening «Επιλέξτε το αρχείο που θέλετε να ζητήσετε.» and each file, the technical sheet first; a file the record holds as available is a download, else a request | `downloads[]` | The files left out |
| From the collection | «Από τη συλλογή Itaca» and «Όλη η συλλογή»; each related piece's card: picture, save +, name, size · code | `related[]`, the listing tables' cards | Left out |
| Request band | The shared compact form | The frame | – |

## The selection follows

The address (`history.replaceState`), the footer's other language, the saved item (the piece in its selection, its
own photograph or sample as picture), the code, the request (verified piece, finishes, code and requested files,
separate from the visitor's message) and a related piece's link, where that piece documents
the same finishes (same id, same sample).

## Search and publication

| Output | Rule | State |
| --- | --- | --- |
| Title | `seo.title`, else «heading · type · maker · Αφοί Δελή» | decided, built |
| Description | `seo.description`, else `summary`, else a line of the name, type, collection, maker, facts and finish count | decided, built |
| Headings | h1 the heading; h2 «Φινίρισμα» (or each part), the files' instruction, «Από τη συλλογή …», the band's; h3 each related piece | decided, built |
| Canonical, languages | One per language, without the selection; `el`, `en`, `x-default` where published in both | decided, built |
| Indexing | Not before production, nor a record not `published` or flagged; a selection is never a page of its own | decided, built |
| Structured data | ItemPage, Product (name, maker, type, picture, summary), BreadcrumbList; nothing sold: no Offer, price, availability, rating, GTIN, code or finish | decided, built |
| Pictures | The opening photograph preloaded, high priority; the rest lazy; the record's alternative text; thumbnails and samples empty | decided, built |
| Without script | Every photograph, fact, finish name and sample with the opening one chosen, the files, the related links and the form | decided, built |

## Data, loading and budgets

Page type `product` (`config/budgets.json`: HTML 300,000 bytes, 75,000 gzip, 4 record reads, 60 queries). A request
reads the product's record, the sanitary collection's and the sanitary category's cards for its collection and its
related pieces (one query each), and the request band's two showrooms; no other record where the tables hold the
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
| `preview` (the tracing of a front view) | New, editorial (D-111): schema version 4; the sidecar's `products.items.*.preview`, its picture named by file; Itaca 128's is the proposal's tracing, written in its record by hand (Itaca is kept by hand, D-072) |
| An editorial opening finish (the proposal's Agave) | Unknown: no field; the rule above decides (D-111, point 3) |
