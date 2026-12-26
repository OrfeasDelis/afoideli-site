# Catalogue category page

One page for every category without a listing of its own (D-216). The owner's words: "natural materials and parquet and
sunbreaks and accessories need to share the same layout as tiles … i want to emphasize in the collections and product
browsability … user experience editorial yet straightforward. All should share a similar template if not the entirely same."

## D-233: mirrors, on the tiles' page, by kind

**This section holds over every section below for mirrors** (`AFOIDELI_LCAT_BY_KIND`), from the design of #158. `inc/catalogue-mirrors.php`, `views/catalogue-mirrors.php`,
`views/catalogue-mirror-card.php`, on `tile-category.css` and `tile-category.js`.

| Part | Shows | Left out when |
| --- | --- | --- |
| Opener, the H1 on it | The photographs of the first four collections that have one, in the collections' order; name and maker, to the collection. Arrows, keys, swipe; never by itself | No cleared, described, lying `media.hero` of 1,200 px: the trail and the H1. One photograph: no arrows, no count |
| One collection alone | Maker, to the profile; H2 the name; summary; «Δείτε τη συλλογή»; «21 κωδικοί», to `#references` | More than one collection, or one with a model: the parts below |
| The line | «Όλοι», then each kind that holds a mirror | Fewer than two kinds |
| Filters | Shape, mounting, lighting, frame, width, maker, collection; `?choose=filters` prints the form, which opens the models | A group that would not narrow the kind; a choice the kind has none of. A choice the rest leaves empty is off |
| «Συλλογές» | Cards 4:5, two across, three from 1,051 px. Of several models the one a selection leaves gives its photograph | – |
| «Μοντέλα» | Cards 1:1, two across, four from 1,051 px: name, maker, kind · width; a collection without a model as «Συλλογή» | No collection has a model: no second view |
| Makers, the showroom invitation | As the tiles' | A maker without a profile |

**Address.** `line` (one), `shape`, `mount`, `light`, `frame`, `width`, `maker`, `set` (any of a group), `view=products|collections`, `choose`: keys, the same in both languages. A
selection without `view` opens the models. Later pages: `/page/<n>/` of the collections, `/products/page/<n>/` of the models, 24 each. A kind keeps the filters where they leave it
a mirror. Unknown words are ignored.

| Field | | Read from |
| --- | --- | --- |
| Kind | Derived | `mirror.storage`, `.decorative`, `.mounting`, in that order |
| Shape, mounting, lighting, frame | New, the maker states it | `mirror`, and `mirror.versions[]` over it |
| Width | New, the maker states it | `mirror.size`: the nominal width or a diameter, as printed; its group derived at import |
| Photograph | Exists | `media.card`, cleared; else the dotted frame |
| Number of codes | Derived | `codes.codes[]` |

**Search engines.** Title «Καθρέπτες · Αφοί Δελή»; the counts and the makers; `CollectionPage` with the collections as its `ItemList`. A selection, the models' first page and the open
form are `noindex`; the canonical is the path, and the menu's selections are in no sitemap.

## D-231: kitchens, a room and not a list

**This section holds over every section below for kitchens**, from the design of #159 (`index.html`, `en.html`). `inc/kitchen-category.php`, `views/kitchen-category.php`, its own sheet and script, over
the kitchens' shared ones (`KITCHEN_COLLECTION.md`). It is the first of the kitchens' three levels.

| Section in reading order | Shows | Read from | When it is silent |
| --- | --- | --- | --- |
| 1. Cover | One photograph, edge to edge and as high as the window, under the transparent header; H1 the category; «Δείτε τις παραλλαγές»; the credit, linked to the kitchen pictured; its place, two arrows | `navigation.kitchens.cover[]`: at most four kitchens, each photograph's place in the frame; the kitchen's `portrait` on a phone held upright | An unpublished pick is passed over; none left: the first four kitchens with a photograph; one photograph: no arrows |
| 2. Each model | H2 its name; its room, its close-up over it, its maker linked, its paragraph, «Ανακαλύψτε την Poetica» | The listing card: `kitchen.image`, `.detail`, `.lead` | The pending frame; no close-up; the maker's summary |
| 3. «Ποια διάταξη ταιριάζει στον χώρο σας;» (`#plans`) | A choice of the layouts some kitchen has; for the one chosen a kitchen, Afoi Deli's advice and the way to its variations, `?layout=corner#rooms` | `navigation.kitchens.layouts` | Another kitchen of that layout; no advice; one layout: no choice. Several models: a link for each |
| 4. The invitation | «Πού πίνετε τον πρώτο καφέ της ημέρας;», the counter by the window linked to its kitchen, «Ζητήστε ραντεβού» | `navigation.kitchens.invitation` | «Έχετε ήδη κάτοψη;» and its words; no photograph |
| 5. The request band | Information or a showroom visit; nothing attached | – | – |

**By hand only.** Arrows, the arrow keys, a swipe; never by itself. The photograph out of sight is inert. **The layout** is kept in the address (`?plan=corner`) for Back and the other language; the canonical is the path.
**Without script** the first photograph with its credit, and every layout's kitchen, advice and link. **There is no list of products here,** and no later page or sub-category: every kitchen is on its model's page, by plain links.

**Search engines.** Title «Κουζίνες · Αφοί Δελή»; the description names the models and says the first one's paragraph; `CollectionPage` with the models as its `ItemList`, and `BreadcrumbList`.

**Budget** (`list`: 300,000 bytes, 75,000 gzip, no record, 60 queries), measured on 26 December 2026: Greek 54,086 bytes, 10,381 gzip; English 50,150 and 9,066; 20 queries, no record.
**Tests:** `tests/wp/suites/kitchen-category.mjs`, `tests/browser/kitchens.mjs`.

## D-229: accessories, as the tiles, by the use of a piece

**This section holds over every section below for accessories** (`AFOIDELI_LCAT_LINES`), from the design of #157. `inc/catalogue-lines.php`,
`views/catalogue-lines.php`, on the tiles' opener, line, tools, filters, cards and script (`TILE_CATEGORY.md`, D-221).

| Part | Shows | When the record is silent |
| --- | --- | --- |
| Opener, H1 over it | `media.hero` of each collection, lying, 1,200 px or more: CRYSTAL, STONE, BROWNIE, then any other, always from the first. Arrows, keys, swipe; never by itself | One photograph: no controls. None: the trail and the heading |
| The line | «Όλα» and each group that holds a published piece; a choice of one, which clears the type and keeps what still leaves something | A piece no group knows stands in «Όλα»; the import names it |
| Tools | «Φίλτρα», «Συλλογές», «Προϊόντα» | – |
| «Συλλογές» (H2 hidden, H3 each) | `media.card`, `name`, `brand`; two across, three from 1051 px, 4:5; then «Δείτε τα προϊόντα». Never saved | The dotted frame |
| «Προϊόντα» (H2 hidden, H3 each) | Type, maker, model; whole on a square, two across, four from 1051 px; 24, then the rest | The dotted frame; the maker as text without a record |
| Filters | Type, colour and finish, collection, maker: any of a group, all groups on one product. Each choice counts the products it keeps under the other groups | A group with one choice in the line is left out; a choice that keeps none cannot be ticked; a chosen one stays |
| Makers, invitation | As the tiles' | – |

**Which view.** The page opens on the collections; `line` or a filter opens the products. «Συλλογές» then shows the ranges that hold a match; where every match
stands alone it leads to the whole page, and the products stay.

**A finish chosen.** The card is the first documented finish of the families chosen: its name, its own photograph (`gallery[finish.image]`, the first position too), and
the link `?cod=<article>#sheet`, or `?fin=` without a code. A finish without a photograph shows the model's with «Φωτογραφία μοντέλου», here and on the product's page.

**A piece keeps its size** in every finish: the box that holds it in all its photographs (`inc/piece-frames.php`) fills 69% of the square, at most 2.5 times enlarged.

| Address | |
| --- | --- |
| `line` | One of `basin`, `towels`, `hooks`, `wc`, `storage`, `handles`, `wastes` |
| `kind`, `finish`, `set`, `maker` | Repeated for several: a type's key, a family's key, a collection's id, a maker's id. The same in both languages |
| `view` | `products` or `collections`; `choose=filters` prints the form |
| Earlier ones | The words of either language, and those of D-216: `?line=Paper holders`, «Χαρτοθήκες» are the roll holders of WC |
| Later pages | `/products/page/<n>/`; of collections, over 24, `/page/<n>/` |

| Field | | Read from |
| --- | --- | --- |
| Group and type | Derived at import | `type.en`, by `AFOIDELI_LCAT_LINES`: one list for the menu, the line, the filter and what is marked |
| Family of a finish | Derived at import | `finishes[].name` in English, part by part between slashes, a width left out (`AFOIDELI_LCAT_FINISHES`). Glossy Gesso, Pearl Cipria, Pearl Chili and Matt Mirto have none and stay choices of their product |
| Code | Derived | `formats[].codes`, else `finishes[].note`, as the product's page reads it |

**Search engines.** Title «Αξεσουάρ μπάνιου · Αφοί Δελή», the counts and the makers; `CollectionPage` with what the view lists as its `ItemList`, by clean addresses. The
canonical is the path. A selection, a view named in the address and the open form are `noindex`; a later page of products is its own page.

## D-228: sunbreaks, every collection at once, by model

**This section holds over every section below for sunbreaks** (`AFOIDELI_LCAT_BY_MODEL`), from the design of #154. `inc/catalogue-models.php`, `views/catalogue-models.php`.

| Part | Shows | When the record is silent |
| --- | --- | --- |
| H1 and tools, one line | The category; «Φίλτρα», «Χώροι», «Μοντέλα» | A filter is offered from two choices |
| H2 «Συλλογές» (hidden), H3 each | Every collection filed here or listed too (`alsoIn`), 24 at a time, `/page/<n>/`; two across, three from 1051 px, 4:5 | – |
| A card, «Χώροι» | `media.card`; maker, to its profile; name; a small picture of each colour | The dotted frame, «Εικόνα σε αναμονή»; the maker as text without a record |
| A card, «Μοντέλα» | The module of the matching variant, whole, from its own product's gallery | The dotted frame |
| Filters | `?choose=filters` prints the form; `colour`, `size`, `view` | Zero results: a line and «Καθαρισμός» |

The whole picture and the name are one link to the collection: `from=shading` where it is filed elsewhere, and the variant (`cod`, or `dec` and `fin`) where a filter or
«Μοντέλα» names one. The script fetches the same addresses, takes `#tools` and `#results`, and Back asks for the address it returns to.

| Field | | Read from |
| --- | --- | --- |
| Second category | New, editorial | `alsoIn` |
| Variants | Derived at import (at most 96 a card) | products' `finishes[]`, `formats[]` with `codes`, else the size of `keyFacts`; `gallery[finish.image]` |
| Size, as a choice | Derived | The three printed centimetres (`afoideli_listing_module()`) |

**Search engines.** Title «Σκίαστρα · Αφοί Δελή», the count and the makers; `CollectionPage` with the collections as its `ItemList`, by their own addresses. A selection, «Μοντέλα» and
the open form are `noindex`; the canonical is the path.

## D-224, D-226: natural materials, by family, collection and colour

**This section holds over every section below for natural materials** (`AFOIDELI_LCAT_BY_MIX`), from the design of #146.

| Page | Shows, in order | Address of a view |
| --- | --- | --- |
| `/categories/natural-materials/` | Opener, the tiles' (D-221): one photograph of each collection, without those on the cards below while two others remain; name and maker, to the collection. One large card for each sub-category that holds something: its first collection's photograph, its name, «n συλλογές · n χρώματα», to its page. Collections that name no sub-category follow as the tiles' cards | `?view=compare…`: the comparison in place of the cards |
| `…/natural-terrazzo/` | Trail; H1 the sub-category; maker(s), counts; «Συλλογές», «Χρώματα», «Σύγκριση»; every collection on the tiles' card (`views/tile-category-card.php`) | `?view=colours`: the line of collections, «Όλες» first, sticky; H2 each collection, its `lead`, its colours. `?of=<collection>`: that collection alone, whole. `?in=<collection>&col=<colour>`: the close view, over whichever of the two. A sub-category of one collection shows its colours at once |
| Comparison (both pages) | Two selects, grouped by collection; two pictures, each a link to its colour, collection, words; the disclosure; «Ζητήστε τα δύο δείγματα» | `?view=compare&of=<collection>&a=<colour>&b=<colour>`, with `&with=<collection>` when `b` is of another |
| Both, then | The category's products if any, «Δείτε επίσης», the showroom invitation | – |

**Cards.** A family's is one link, its words on the photograph, whole width, two across from 761 px where there are more. A collection's small strip is `coverColours`, else the
first three colours; one without a picture is left out. **Colours.** Two across, three from 761 px, four
from 1051 px; two colours stay side by side, wide. Up to `AFOIDELI_MIXES_WHOLE` (96) in all are shown whole; over that, 12 of each collection and
«Όλα τα χρώματα (n)».

**Close view.** A colour's link is its place on its collection's page (`?col=<colour>#range`), which works without script. With script it
opens a drawer: code and name, maker and collection, picture, previous and next in the collection, words, «Ζητήστε δείγμα», «Σύγκριση». The drawer
is one entry of the history; close and Back return to the same place, focus and collection.

**Which two.** Each side is `(collection, colour)`. Without `of`, a colour is looked for in every collection, first where both are together. What the page does not
hold falls to the first mix, or the one after the other side's; the same mix twice too.

**Which rows** (`afoideli_lcat_pair_rows()`). Columns are joined to colours by printed code and name.
One collection: every row, a missing value «–». Two: a row stays when both tables have one row, and one only, of that property (its English label) and that
printed standard, and both values are a plain measured number in the same unit. `≥ 5`, `R9 - R10`, `A1fl` and a row without a standard are not. No row
left: no disclosure; the line «Τα δύο φυλλάδια δεν έχουν κοινή μέτρηση.» and a link to the form.

**Samples and questions.** `/contact?type=samples&items=<collection>.<colour>[,<collection>.<colour>]#enquiry`. The server names what the records hold and drops the
rest; the form lists the names and sends the addresses; the server resolves each again.

| Field | | Read from |
| --- | --- | --- |
| Order, strip, line | New, editorial (schema 6) | `order`, `coverColours`, `lead` |
| Colours, codes, words, picture or none | Exists | `colours[]` |
| Property, standard, value | Exists | `technical` |
| Unit; measured or declared | Derived | The value as printed |
| Counts | Derived | The records published in the language |

**Search engines.** Master: title «Φυσικά υλικά · Αφοί Δελή», the counts and the makers. Child: title «Terrazzo · Φυσικά υλικά · Αφοί Δελή», the maker and each
collection with its count. `CollectionPage` with the collections as its `ItemList`. The canonical is the path; the language link keeps the view. Names, codes, words and
the table's values are in the first HTML.

## D-227: parquet, by maker, collection and colour

**This section holds over the sections below for parquet** (`AFOIDELI_LCAT_BY_MAKER`), from the design of #153. The templates are those of D-226.

| Page | Shows, in order | Address of a view |
| --- | --- | --- |
| `/categories/parquet/` | Opener: every colour that has a room (`colours[].setting`), without those on the cards while another remains, to that colour in that room; a collection without any, its own picture. One large card for each maker: a floor that is not the collection's cover where there is one, name, counts | `?view=formats&size=<format>&grade=<grade>`: as in D-223 |
| `/categories/parquet/<maker>/` | Trail; H1 the maker; counts; «Συλλογές» (one: whole width, H2 its name, wood, summary, three strips; more: the tiles' cards) | `?view=colours`: whole strips, one across, two from 761 px, to `?col=<colour>#range`. `?view=settings`: only the colours that have a room, two across, three from 761 px, to `?col=<colour>&mode=settings#range`. `of=<collection>` as in D-226 |

The maker's page reads the category's list and keeps its cards; it has no list, no products and no later pages of its own. A maker without a collection in the
category answers 404. No comparison and no close view.

## D-223: three materials, wellness, and a category on request

**This section holds over the sections below where they differ**, for parquet's formats (the rest by D-227), wall panels and wellness, and for
any category that holds nothing yet. The other categories are as below.

| Page | Shows, in order | Address of a view |
| --- | --- | --- |
| Parquet | Opener; «Χρώματα» and «Διαστάσεις»; the boards whole, or those of a format and grade with their codes and footnotes | `?view=formats&size=<format>&grade=<grade>` |
| Wall panels | Opener of up to four rooms; «Συλλογές» and «Σχέδια»; reliefs or rooms of the collections, or every design, 24 at a time | `?as=settings`; `?view=designs`, `line`, `set`, `maker`, `q` |
| All three, then | The maker and the collection; the trail; the neighbours of its part of the menu; the showroom invitation | – |
| Wellness | Trail, name, four uses as large links, the models | – |
| A use | Trail, its name, its collections, its models, the other three uses | `/categories/wellness/<use>/` |
| Holds nothing in the language | Trail, its approved photograph (`home.pictures`) or none, its name, the question that goes to Contact with its subject, wellness's uses | `/contact?type=info&category=<id>[/<use>]` |

- Where several collections have a view, `of=<collection>` names one. Without codes, the view is not offered.
- A room is a cleared, lying `media.hero` of 1,200 px or more with no `view`. Without one the first collection's picture opens the page.
- H1 the category (a use: its own name); H2 the line's heading, «Δείτε επίσης»; on wellness, H2 each use, «Συλλογές», «Μοντέλα».
- The canonical is always the path alone. The language link keeps the view, its colours, format, filters (in the other language's words) and search.
- The script fetches the same addresses, takes `#browse`, and keeps the pages added and the place for Back.

## Reading order

| Section | Shows | Left out when |
| --- | --- | --- |
| Trail, name, counts | The counts link their sections: «3 συλλογές», «29 προϊόντα» | – |
| Collections | One: a large photograph beside its name and summary. Two or three: tall photographs side by side. Four or more: the tiles category's grid | The category has none |
| Colours | Each colour of its collections, opening the collection on that colour (`?col=<id>#range`). Several collections: each under its supplier and name, those of one supplier together, up to 12 colours, then «Όλα τα χρώματα (n)» (D-217) | No sample; or more than three products, except in natural materials and parquet |
| Products | Every product, 24 at a time, one collection after another in turn; the filters above them | None |
| Makers | A link to each maker's profile | – |
| The showroom invitation | As every category's | – |

## Filters

Up to three lines, type, collection and maker, each shown where it has two choices or more. One choice in each; «Όλα» leaves
it. Each is a link: `?line=`, `?set=`, `?maker=`, by the words on the page. Words the page does not hold are ignored. A choice
that the other lines leave without a product is not offered. The collections above never change.

## Related items (`inc/browse.php`)

| Page | Strip | From |
| --- | --- | --- |
| A product (the product sheet, a tap) | «Περισσότερα από τη συλλογή»: the four that follow it in its collection, going round | `catalogue-category`, the list of its collection |
| A collection (every template) | «Περισσότερα από {maker}»: the maker's of the same category, then the maker's others; filled from the category, «Περισσότερες συλλογές» | `brand`, then the category's listing |
| A collection alone in its category and with its maker | «Δείτε επίσης»: one collection from each category that stands beside it (`AFOIDELI_BROWSE_BESIDE`) | Those categories' listings |

## Heading outline

H1 the category; H2 collections, colours, products, makers; H3 each card's name, and each collection's over its colours.

## States

No script: complete. A filter with no product cannot be reached from the page; typed by hand it says so with a link that
clears it. A failed request keeps the page and says so. A picture that fails shows the placeholder.
