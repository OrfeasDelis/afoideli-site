# The sanitary collection page

## Rooms first (D-222)

Built from the owner's reference of 24 December 2026, with the look of `inc/sanitary-shared.php` that the category and the
product share. This section and the ones below it are what the page is; the approved design of #49 is history.

| Part, in order | Shows | From | When the source is silent |
| --- | --- | --- | --- |
| Opener | The collection's photographs (`media.hero`, `.portraits`, `.wide`, `.gallery`), then up to three captioned rooms of its products; each opens the viewer. Over it the name (`h1`), the maker, linked, and the designer | Record; the card's `scenes` in the tables | One photograph: no arrows. None: the name, maker and designer on paper, the header on paper too. No designer: the maker alone |
| Toolbar | Back to the category (hidden below 1161 px, as in the reference); «Όλα» and a tab for each fixture the collection has, then «Συμπληρωματικά»; Filters; Palette with three samples | The `fit` choices that count a product; the palette | One product: no Filters. Fewer than two finishes: no Palette |
| Filters | The installations by their full names, those of the open tab; a product code; how many products they give before they are applied | `fit`; the codes | Fewer than two installations: the code alone |
| Palette | The maker's samples by material; the name of the one under the pointer, in focus or chosen. One name on two materials is two samples, «Κεραμικό · Agave» and «Λάκα · Agave» | The card's `palette`, the `finish` choices | A finish without a sample shows two letters of its name |
| Products | The shared card, 24 at a time, in the mapping's order; the whole piece in its frame; a plain link to the next batch | The product cards | «Δεν βρέθηκαν προϊόντα για αυτές τις επιλογές.» and Clear |
| The collection | The close-up (`media.card`), the maker, the name, `intro` (else `summary`), the facts that say more than the name, maker and designer, the files | Record | Each part is left out |
| Other collections, request band | `afoideli_browse_collections()`; the theme's band | The tables; the frame | No strip |

**A card's lines.** The collection's name over the type, where its types tell its products apart (Itaca). Else the product's name
taken apart: «Teseo 75» over «Με κρεμαστό έπιπλο», «APP gosilent» over «Κρεμαστή λεκάνη»; a name that is itself a
description (Enjoy) stands under the collection's.

**A card under a choice.** The server prints it (`afoideli_sancol_dress()`): the sample and its name; the finish's photograph
only where `finishes[].image` ties one; the finish's own code in what the plus saves; an address that opens the product on it, `?fin=` for
one part, `?bas=|cab=|tow=` with `&sel=part` where another part is undecided. Under a broad colour a card shows up to
four of its samples of that colour and opens as it is, unless it has only one: then that one is chosen.

**The address.** `#fit=wc`, `#fit=wc-wall,basin-top` or `#fit=wc,wc-wall` (a tab with its installations), with `&colour=<family>` or
`&finish=ceramic:agave`, and `&code=`. An exact sample takes the colour's place. A value the page does not know, or a key
given twice, is left out. Each choice is a step of the browser's history; the links to the other language carry it. A fragment is
never canonical nor indexed.

**What is fetched when.** With the page: 24 cards, every tab, installation and sample. Asked of
`GET /wp-json/afd/v1/listing/sanitary-collection`: the cards of a choice, the next batch, the number a draft of the filters gives, and, while
the palette is open, the finishes the tab, installations and code leave possible (the others are dimmed). A preview on
SQLite cannot answer the last: every sample then stays open. A request that fails says so above the cards, which stay, and can be tried again.

**Back from a product** gives the same choice, as many cards and the same place. **Without script** the first photograph, the 24
cards, the link to the next batch, the words and the form are there; the tabs, Filters and Palette are not shown.

**Status.** First built from GPT's design (#49, D-109, D-110); its look replaced by D-222. What a product's card
holds, which installation, colour and finish choices it answers, its order, a collection's palette and the room photographs it
takes from its products are the plugin's listing mapping, `inc/listing/families/sanitary-collection.php`, which the
import runs once (D-103, D-104, D-109). The template: `inc/sanitary-collection.php` (route, model, cards, head, structured
data, the enquiry's names), `views/sanitary-collection.php` (the main element), the shared card
`views/sanitary-product-card.php`, `assets/css/sanitary-collection.css` after `sanitary.css`, and
`assets/js/sanitary-collection.js` after `sanitary.js` and `catalogue-listing.js`. A saved item is a product, never the collection
(D-125).

## Pages

| Address, also under `/en/` | Shows | When |
| --- | --- | --- |
| `/collections/<slug>/` | The collection, its first batch of products (`batch`, 24) | `<slug>` is a published collection of the category `sanitary` and the family's tables hold it in the language |
| `/collections/<slug>/page/<n>/`, n from 2 | The same page with the n-th batch of its products, reached by the plain link under the first | The collection has more than `(n − 1) × 24` products |
| `/collections/<slug>/page/1/`, a page past the end | Not found | – |

A collection of another category keeps its own family (tiles, taps). With the plugin inactive or the family's tables
not built, the address falls back to what served it before.

## The choices

Each selection is answered by the server over every product of the collection, loaded or not (D-103). A choice is the server's
stable id; the page carries it to the other language, and the category to a collection, by its key.

| Choice | Values | From the record |
| --- | --- | --- |
| Installation (`fit`) | `wc`, `wc-floor`, `wc-wall`, `wc-back`, `basin`, `basin-furniture`, `basin-floor`, `basin-wall`, `basin-top`, `basin-under`, `basin-semi`, `bidet`, `bidet-wall`, `bidet-floor`, `bidet-back`, `bath`, `bath-built`, `bath-free`; `extra` for complementary pieces | `kind` and `mounting` (D-100), never a picture: a `vanity` is a washbasin «Με έπιπλο» whatever its cabinet's mounting; `pedestal` and `freestanding` are «Δαπέδου»; `countertop` is «Επικαθήμενοι», `undercounter` «Υποκαθήμενοι»; `semi-recessed`, `wall-hung`, `floor-standing`, `back-to-wall` as named; a freestanding bath is «Ελεύθερες». «Εντοιχιζόμενες» waits for a mounting of the vocabulary (`lib/content/constants.ts`) that a maker's built-in bath can be given: none is collected. A piece with no kind takes its own `subs`, else its collection's `sub` (Teseo's shelves are washbasins); any other kind is complementary |
| Finish (`finish`) | One for each finish name within a material: ceramic, lacquer, wood, towel rail | `finishes[].name`, `.swatch`, and the material from `.group`, the heading the maker prints (Cielo's «Lacquered cabinet finishes»): no heading, or a glaze heading, is the piece's own ceramic. An article sold separately is no finish |
| Colour (`tone`) | The shared families of colour: white, beige, brown, grey, black, red, pink, orange, yellow, green, blue, purple, wood | `finishes[].swatch` as measured, else `.name` (`afoideli_listing_colour_family()`, D-211) |
| Collection (`set`), Brand (`maker`); not offered by this page | Every sanitary collection, in the category's order (`order`, then the most products, then the name), and every maker; those that hold the installation and finish chosen | `collection`, `brand` |
| Code | What is typed, compared in capitals with nothing but letters and digits («it-vsk» finds ITVSK) | The code facts and the finishes' codes |

The order of a collection's products: one product of each installation in turn, in the installations' order, each
installation's products by `order`, then those that print a code, then the name; complementary pieces last. A
collection's palette: by material, then the collection's own chart (`colours[]`, within the material its heading
names), then the order the products give.

## Finish samples

The maker's own round picture of each finish, as on the category (D-108): a circle, the image scaled 1.05 to trim the
source's narrow white margin, for every maker. Never a painted colour, a room photograph or another maker's material.

## Search and publication

| Output | Rule | State |
| --- | --- | --- |
| Title | `seo.title`, else «<name> · <maker> · Αφοί Δελή»; a later batch adds «Προϊόντα, σελίδα n» | built |
| Description | `seo.description`, else `summary`; a later batch adds which it is | built |
| Headings | One `h1`, the name; `h2` «Κατάλογος» (for a screen reader), `h3` each product and material; `h2` the name over the collection's words, the strip's and the band's | built |
| Canonical and the other language | The page's own address; `el`, `en` and `x-default` where the collection is published in both, a later batch where the other language's list is as long | built |
| Indexing | Never before production, nor for a record not `published` or with a flag | built |
| Structured data | The shared CollectionPage (name, maker, trail) whose main entity is the ItemList of the products the page shows, each at its place in the whole list, with `numberOfItems`; no Product, offer, price, rating or code | built |
| Pictures | The first room photograph preloaded with high priority; the rest lazy; alt text the record's | built |
| Links | Every product by a plain link; every batch by a plain link; the maker's page; the category | built |
| Sitemap, `llms.txt` | The site's as a whole (`docs/architecture.md`) | decided |

## Data, loading and budgets

The page reads its collection's record, its products from the family's listing tables in one bounded slice, its
installation and finish choices and its own card there, and the band's two showrooms: three whole records, within the
collection page type's budget (`config/budgets.json`). No product record is read for a card. The later batches and
every selection's cards and finishes are asked of
`GET /wp-json/afd/v1/listing/sanitary-collection`. The lock's part 4 has the measurements.
