# The sanitary collection page

> Since D-218 the owner's interface rules hold here: what they changed is at the end of `docs/locks/sanitary-collection.md`, and wins over
> an older line of this page.

## Product choices (D-125)

Keep the collection for browsing and Save on individual products. Keep the general form, file requests and
showroom booking available without attaching a collection or showing “About” chips.

## Catalogue update (D-124)

Keep fit and finish choices that affect the results. Pass the selected finish to the corresponding part on a
paired product, leaving any undecided part open. Retain the selected view and usable filters in links.

The shared rules in `FRAME.md` and this update govern differences with earlier versions.

## Visibility update (D-123)

Use the shared product card hierarchy and keep the selected fit and comparison details readable on phones.
Retain the collection’s compatibility choices and results when switching between views.

The shared rules in `FRAME.md` and this update take precedence over earlier layout descriptions.

**Status.** Built from GPT's design, pull request #49, merged by the owner on 16 December 2026 (D-109), in pull request
#53, merged by the owner on 16 December 2026, and locked on D-110 (`docs/locks/sanitary-collection.md`).

The approved design is `docs/design/proposals/sanitary-collection/` (its `NOTES.md` and pages, Itaca and the
companion of all four collections). This file says how the template draws it from the records. What a product's card
holds, which installation and finish choices it answers, its order, a collection's palette and the room photographs it
takes from its products are the plugin's listing mapping, `inc/listing/families/sanitary-collection.php`, which the
import runs once (D-103, D-104, D-109). The template: `inc/sanitary-collection.php` (route, model, head, structured
data, the enquiry's names; it reads the collection's record and the listing tables), `views/sanitary-collection.php`
(the main element, the proposal's markup), `views/sanitary-collection-card.php` (one product, in the first HTML and in
every later answer), `assets/css/sanitary-collection.css` (the proposal's sheet) and
`assets/js/sanitary-collection.js` (the proposal's script, asking the server through `assets/js/catalogue-listing.js`).

## Pages

| Address, also under `/en/` | Shows | When |
| --- | --- | --- |
| `/collections/<slug>/` | The collection, its first batch of products (`batch`, 24) | `<slug>` is a published collection of the category `sanitary` and the family's tables hold it in the language |
| `/collections/<slug>/page/<n>/`, n from 2 | The same page with the n-th batch of its products, reached by the plain link under the first | The collection has more than `(n − 1) × 24` products |
| `/collections/<slug>/page/1/`, a page past the end | Not found | – |

A collection of another category keeps its own family (tiles, taps). With the plugin inactive or the family's tables
not built, the address falls back to what served it before.

## Sections, in reading order

| Section | Shows | From | When absent |
| --- | --- | --- | --- |
| Trail | Home › the category › its sub-category where it has one › the name | `category`, `sub`, `name` | – |
| Room | The collection's photographs (`media.hero`, `.portraits`, `.wide`, `.gallery`), then up to three of its products' captioned room photographs (the mapping's rule, below), each caption linking its product; arrows, a count, the viewer | Record; the collection's card in the tables | No gallery; a picture with no caption takes «Η συλλογή …» / «… in context» |
| Identity | Maker linking its page, the name as `h1`, «Σχεδιασμός · …» from the key fact «Designer» | `brand`, `name`, `keyFacts[]` | No designer line |
| Installation | One row for each fixture the collection has a product of (WCs, washbasins, bidets, bathtubs), its name choosing all of it, then the installations its products document; hidden without script | The mapping's `fit` choices of the page that count a product | No row; none at all for a collection of complementary pieces only |
| Category link | «Όλα τα είδη υγιεινής» to the category, or the chosen fixture's sub-category | – | – |
| Toolbar | The count as `h2`, Clear, Finish with four samples, Collection, Brand, search by code | The page's totals; the choices | Finish leaves when the collection has no finish |
| Palette | The collection's finishes by material, each the maker's round sample and its name | The collection card's `palette`; the `finish` choices | A finish with no sample keeps its name |
| Products | The batch, eight shown and «Εμφάνιση όλων (n)» for the rest; complementary pieces as a choice of their own; a plain link to the next batch | The product cards | «Δεν βρέθηκαν προϊόντα.» and «Ρωτήστε μας» to Contact |
| The collection | A disclosure: the close-up (`media.card`), the designer, «Η συλλογή» as `h2`, `intro` (else `summary`), `facts[]` and the other key facts, its files to request, «Κλείστε ραντεβού» | Record | Each part is left out when empty |
| Request band | The theme's band, «Το αίτημά σας» | The frame | – |

### A product's card

Its picture (`media.card`, contained where `imageMode` is not `context`), the save +, its name linking its page, its
size and code, the line the finish fills, and the disclosure «Αίτημα & αρχεία», or «Κωδικοί & αρχεία» when it lists
codes. Every value is the record's:

| Shows | Rule (the mapping's) |
| --- | --- |
| Name | The `type` where every type of the collection is printed and no two are the same (Itaca); else the `name` (App, Enjoy, Teseo) |
| Size | The key fact «Dimensions», else «Cabinet dimensions» after «Έπιπλο ·»; printed «53 × 37 × 26 cm» when the record prints «cm 53 x 37 x 26 h», as it is otherwise |
| Code | The key fact «Code» or «Article codes» when it is one code; else its lines go to the disclosure, label and value |
| A finish's code | A finish's `note` when it is one code (Flaminia's): it replaces the code while that finish is chosen |
| A finish's photograph | The gallery picture its `finishes[].image` names (a place in `gallery`): shown while that finish is chosen, else the product's own, labelled «Ενδεικτική φωτογραφία» |
| Files | Each of `downloads[]`, label and type, as a request to the form; a file whose `status` is `available` is a link to it |

## The choices

The approved browsing: installation first, then finish, then collection, then maker. Each selection is answered by
the server over every product of the collection, loaded or not (D-103): the cards that match, their number, and the
finishes the selection leaves possible. A choice is the server's stable id; the page carries it to another collection
or language by its key (`#fit=basin-furniture&finish=ceramic:agave`).

| Choice | Values | From the record |
| --- | --- | --- |
| Installation (`fit`) | `wc`, `wc-floor`, `wc-wall`, `wc-back`, `basin`, `basin-furniture`, `basin-floor`, `basin-wall`, `basin-top`, `basin-under`, `basin-semi`, `bidet`, `bidet-wall`, `bidet-floor`, `bidet-back`, `bath`, `bath-built`, `bath-free`; `extra` for complementary pieces | `kind` and `mounting` (D-100), never a picture: a `vanity` is a washbasin «Με έπιπλο» whatever its cabinet's mounting; `pedestal` and `freestanding` are «Δαπέδου»; `countertop` is «Επικαθήμενοι», `undercounter` «Υποκαθήμενοι»; `semi-recessed`, `wall-hung`, `floor-standing`, `back-to-wall` as named; a freestanding bath is «Ελεύθερες». «Εντοιχιζόμενες» waits for a mounting of the vocabulary (`lib/content/constants.ts`) that a maker's built-in bath can be given: none is collected. A piece with no kind takes its own `subs`, else its collection's `sub` (Teseo's shelves are washbasins); any other kind is complementary |
| Finish (`finish`) | One for each finish name within a material: ceramic, lacquer, wood, towel rail | `finishes[].name`, `.swatch`, and the material from `.group`, the heading the maker prints (Cielo's «Lacquered cabinet finishes»): no heading, or a glaze heading, is the piece's own ceramic. An article sold separately is no finish |
| Collection (`set`), Brand (`maker`) | Every sanitary collection, in the category's order (`order`, then the most products, then the name), and every maker; those that hold the installation and finish chosen | `collection`, `brand` |
| Code | What is typed, compared in capitals with nothing but letters and digits («it-vsk» finds ITVSK) | The code facts and the finishes' codes |

The order of a collection's products: one product of each installation in turn, in the installations' order, each
installation's products by `order`, then those that print a code, then the name; complementary pieces last. A
collection's palette: by material, then the collection's own chart (`colours[]`, within the material its heading
names), then the order the products give.

Choosing another collection opens its page with the installation and the finish kept; «Όλες» and «Όλα», the category
or the chosen fixture's sub-category; a maker, its page (the owner's answer of 16 December 2026, D-109).

## Finish samples

The maker's own round picture of each finish, as on the category (D-108): a circle, the image scaled 1.05 to trim the
source's narrow white margin, for every maker. Never a painted colour, a room photograph or another maker's material.

## Search and publication

| Output | Rule | State |
| --- | --- | --- |
| Title | `seo.title`, else «<name> · <maker> · Αφοί Δελή»; a later batch adds «Προϊόντα, σελίδα n» | built |
| Description | `seo.description`, else `summary`; a later batch adds which it is | built |
| Headings | One `h1`, the name; `h2` the count; `h3` «Φινιρίσματα» and each product; `h2` «Η συλλογή», `h3` «Αρχεία»; the band's two | built |
| Canonical and the other language | The page's own address; `el`, `en` and `x-default` where the collection is published in both, a later batch where the other language's list is as long | built |
| Indexing | Never before production, nor for a record not `published` or with a flag | built |
| Structured data | The shared CollectionPage (name, maker, trail) whose main entity is the ItemList of the products the page shows, each at its place in the whole list, with `numberOfItems`; no Product, offer, price, rating or code | built |
| Pictures | The first room photograph preloaded with high priority; the rest lazy; alt text the record's | built |
| Links | Every product by a plain link; every batch by a plain link; the maker's page; the category | built |
| Sitemap, `llms.txt` | The site's as a whole (`docs/architecture.md`) | decided |

## Data, loading and budgets

The page reads its collection's record, its products from the family's listing tables in one bounded slice, its
installation and finish choices and its own card there, and the band's two showrooms: three whole records, within the
collection page type's budget (`config/budgets.json`). No product record is read for a card. The later batches,
every selection's cards and finishes, and the other collections and makers are asked of
`GET /wp-json/afd/v1/listing/sanitary-collection`. The lock's part 4 has the measurements.
