# The sanitary category page

> Since D-218 the owner's interface rules hold here: what they changed is at the end of `docs/locks/sanitary-category.md`, and wins over
> an older line of this page.

## Compacting (D-211)

**One Type filter** takes the place of Type, Kind and Mounting: wall-hung or floor-standing WCs, wall-hung or
floor-standing bidets, wall-hung, countertop, inset or freestanding washbasins, washbasins with cabinet, bathtubs, seats
and covers, fittings. It is read from `kind` and `mounting`, else from the type line. **Finish** offers the same colour
families as the tiles, each with a dot; a card shows the maker's own samples of the chosen family. Cards leave out
the code, the summary and the designer: they are on the collection's and the product's pages, and a code typed in the
search still finds its product.

The same template draws the bathroom furniture category (`docs/locks/furniture-category.md`).

This update governs where the sections below differ.

## Product choices (D-125)

Use plain «Συλλογές» / “Collections” and «Προϊόντα» / “Products” tabs without totals. Retain the counts
needed for filters and paging. The whole collection card opens the range. Only product cards have «+».

## Catalogue update (D-124)

Use room photography for collections where permitted and individual product images for model selection. Restore
the view and useful filters from a shared address and preserve the session view on return. Carry the selected
compatible finish into the product when identifiable.

The shared rules in `FRAME.md` and this update govern differences with earlier versions.

## Visibility update (D-123)

Keep type, finish and mounting directly accessible. Show the active filter count and removable chips and return
the toolbar on upward phone scroll. Show the product type in the visitor’s language and retain distinct
references and dimensions.

The shared rules in `FRAME.md` and this update take precedence over earlier layout descriptions.

**Status.** Built from GPT's design, pull request #40, in pull request #41 (D-100, D-101), merged by the owner on
15 December 2026 at 22:49 Athens time; locked at version 1 on D-102 (`docs/locks/sanitary-category.md`). Moved onto the
shared listing system on D-107, under the owner's decision D-103: lock version 2. Its finish samples made round, the
makers' own, from GPT's revision #51 (D-108): lock version 3.

The approved design is `docs/design/proposals/sanitary-category/` (its `NOTES.md` and pages). This file says how the
template draws it from the records. The rules of which records are cards, what a card holds, which sub-category lists
it, what the filters read and the order are the plugin's listing mapping, `inc/listing/families/sanitary-category.php`,
which the import runs once (D-104, D-107). The template: `inc/sanitary-category.php` (route, model, head, structured
data; it reads the listing tables), `views/sanitary-category.php` (the main element, the proposal's markup),
`views/sanitary-category-card.php` (one card, in the first HTML and in every later answer),
`assets/css/sanitary-category.css` (the proposal's sheet, after the tiles category's, which the proposal loads for its
header, sizes, tabs and cards) and `assets/js/sanitary-category.js` (the proposal's script, asking the server through
`assets/js/catalogue-listing.js`).

## Pages

| Address, also under `/en/` | Shows | When |
| --- | --- | --- |
| `/categories/sanitary/` | Every sanitary collection and product; opens on Collections | The category has a term in the language and holds a published collection |
| `/categories/sanitary/<sub>/` | The sub-category's products and their collections; opens on Products | `<sub>` is a sub-category of `sanitary` in `content/taxonomy/categories.json` with a term in the language |
| `/categories/sanitary/<sub>/` that holds no product | The empty state: an `h2` «Δεν υπάρχουν ακόμη μπανιέρες στον κατάλογο.» and a link to All; never indexed (D-101) | Bathtubs today |
| `/categories/sanitary/<anything else>/` | Not found | – |

The line of sub-categories shows All and every sub-category of the tree, in its order, whatever it holds (D-101): on
15 December 2026 Όλα · Λεκάνες · Μπιντέ · Νιπτήρες · Μπανιέρες, and All · Toilets · Bidets · Washbasins · Bathtubs.

## Which records count

A collection whose `category` is `sanitary`. A product whose `category` is `sanitary`, or whose `category` is empty
and whose collection's is (Itaca's four fittings). Each once. On 15 December 2026: 4 collections, 51 products,
1,122 finishes.

A sub-category's page (D-100): the products whose `subs` hold it, or, with no `subs`, whose collection's `sub` is it;
the collections of those products, and every collection whose own `sub` is it.

| Page | Collections | Products |
| --- | ---: | ---: |
| All | 4 | 51 |
| Toilets (`wc`) | 3 | 12 |
| Bidets (`bidets`) | 3 | 5 |
| Washbasins (`washbasins`) | 4 | 26 |
| Bathtubs (`baths`) | 0 | 0 |

## Sections, in reading order

As the proposal's notes, section 3, with these sources.

| Section | Reads | When missing |
| --- | --- | --- |
| Trail and `h1` | The terms of `sanitary` and of the sub-category in the language | – |
| Card size | – (script) | Hidden without script and on an empty page |
| Sub-categories | The tree's terms | – |
| Two views | «Συλλογές» and «Προϊόντα» | Not on an empty page |
| Type, Finish, Kind, Mounting | Below | A group with fewer than two choices on the page is left out |
| More filters | Maker, Collection (each with two choices or more), the search field | The button reads «Αναζήτηση» / "Search" where it holds the search alone |
| Collection card | `media.card`, `brand` → its name, `name`, the key fact «Designer», `summary`, its products on the page, five samples of `colours[].swatch` spaced in record order | Each part left out when empty; the picture's placeholder |
| Product card | `media.card` (framed whole unless `imageMode` is `context`), brand and collection names, `name`, `type[lang]`, the key fact «Code» (else «Article codes») and «Dimensions», whole; the finishes | Each part left out when empty; never a part's measure («Cabinet dimensions») |
| Finish list | `finishes[]` in record order (an article sold separately is not one): `swatch`, `name`, `group` as a heading, `note` as a caption (Flaminia's codes) | No swatch: the name alone; no finish: no list |
| Finish chart dialog | The card's own list, asked of the server when it is first opened (D-107) | – |
| Visit band | The site settings `assist.title` and `.body`, the contact page | «[PLACEHOLDER] …» left out in production |

## The filters

What each product holds is prepared at import by the mapping, one row of values for each of its finishes, every row
holding its maker, collection, type, kind and mountings; the server compares values, never words (D-107). The page's
script asks the route and draws its answer.

| Group | Values (the mapping's group) | Reads | Choices |
| --- | --- | --- | --- |
| Type | `line` | `type[lang]`, whole | One for each distinct line, in the language's collation: 32 Greek and 35 English on All |
| Finish | `finish`, one row for each | `finishes[].name` with the maker | One for each name within a maker, case folded on the English; named as the first product of the page names it, with that product's sample; listed under each maker: 51 on All (33 Cielo, 18 Flaminia) |
| Kind | `kind` | `kind` (D-100) | In the vocabulary's order: Λεκάνη, Μπιντέ, Νιπτήρας, Κάθισμα, Νιπτήρας με έπιπλο, Αξεσουάρ, Μπανιέρα |
| Mounting | `mount` | `mounting[]` (D-100) | Κρεμαστή, Δαπέδου, Σε επαφή με τον τοίχο, Ελεύθερη, Επικαθήμενη, Ημιεντοιχισμένη, Κάτω από πάγκο, Με κολώνα |
| Maker | `maker` | `brand` | Its name |
| Collection | `set` | `collection` | Its name |
| Search | – | The printed brand line, name, type, facts and finish codes | – |

Within a group any choice qualifies; across groups one product must satisfy all. A collection shows while one of its
products matches, with the count of those. Checking Type, Kind or Mounting, or typing a search, opens Products.
Each choice shows the number of products that hold it under the other groups' selection; a group lists the choices the
other groups leave possible, with the chosen ones kept. Finish names each choice and gives its sample as the first
product of the page in its order does, under a selection the first matching one. The Finish heading shows four samples
spread over the chosen finishes, or over the possible ones. While finishes are chosen, a product shows the swatches of
the chosen ones it holds, and a collection those of its matching products, five at most. Each group's choices are
fetched when it is opened (Maker when More filters opens), 200 at a time.

## Order

Collections: `order`, a missing one last; then the most products in the whole category; then the name in the page's
collation (numbers by value), then the id. Products: within each collection `order`, those with a code first, then the
name and the id; then one of each collection in turn, in the collections' order. A sub-category keeps All's order.

## Labels

The proposal's "Interface wording for approval", in `afoideli_sanitary_labels()`, with the two mountings the records
added (D-100): Ημιεντοιχισμένη / Semi-recessed, Κάτω από πάγκο / Undercounter, and Μπανιέρα / Bathtub as a kind. The
«ΔΕΙΓΜΑ» / "SAMPLE" marks and the sample line are not built (D-101).

## Finish samples

Every sample the page draws is one `picture.tone` (`afoideli_sanitary_tone()`): the Finish heading's four, the Finish
group's choices, the cards' strips, the swatches of a selection and the finish chart. Each is the maker's own picture
of the finish, the file the record's `swatch` names, in a circle: the 1:1 frame clipped at half its width, the picture
enlarged 1.05 times so that the white margin of the maker's file falls outside the circle (D-108, the revision #51).
The file is never changed, a finish is never painted, and no sample is another maker's or a room photograph. With no
`swatch` the finish keeps its name alone. Ceramica Cielo's samples are the reference; every maker's are drawn in the
same frame.

## Search and publication

| Item | Built |
| --- | --- |
| Title | «Είδη υγιεινής · Αφοί Δελή»; on a sub-category «Λεκάνες · Είδη υγιεινής · Αφοί Δελή» |
| Description | «Είδη υγιεινής: 4 συλλογές και 51 προϊόντα των Ceramica Cielo και Ceramica Flaminia.», from the page's counts and makers; on an empty page its sentence |
| Canonical and languages | The page's own address; `hreflang` el, en and x-default where the other language has the term and the category a collection |
| Robots | `noindex` before production, and always on an empty page |
| Open Graph | The first picture the page shows |
| Structured data | `CollectionPage` with an `ItemList` of the page's collections (none on an empty page) and a `BreadcrumbList` matching the trail; nothing sold |
| Without script | One `h1`; `h2` for the views, the dialog and the band; the first 24 cards of each list and a plain link to the next page of each list, so every card and link is reached; each product's finishes as a native disclosure that links its product's page, where the chart is printed whole (D-107) |
| Later pages of a list | `…/page/<n>/` for the collections, `…/products/page/<n>/` for the products, n from 2, under All and under each sub-category: each its own canonical page, titled «Λεκάνες · Είδη υγιεινής · Προϊόντα, σελίδα 2 · Αφοί Δελή», with its other language where that language's list is as long; past the end, Not found. The `ItemList` lists the collections the page shows, each at its place in the whole list, and `numberOfItems` is the whole list's length |

## Data, loading and budgets

The family's declaration under `docs/rules/performance.md` (D-103, D-107); the lock's part 4 holds the same in the
lock's form.

| Item | Entry |
| --- | --- |
| Page type | `category`; the budgets of `config/budgets.json`, no exception |
| Reads | The listing tables and the terms of the category and its sub-categories. The mapping reads, at import, the fields of the lock's `listing.reads` |
| First HTML | The head, the sub-categories, the tabs and per-list totals in the markup, 24 cards of each list, a plain link to the rest of each list, the filter groups without choices, the Finish heading's four samples |
| On demand | The next 24 of a list; a selection's cards, counts, remaining choices with their counts, the Finish heading's samples and the cards' chosen swatches; a group's choices, 200 at a time; a product's finish chart, when it is opened |
| Empty sub-category | Its page is answered from the terms alone: the listing tables hold no list for it (D-101) |
| Missing data | The lock's part 4, "When data is missing" |
| Caches stale when | A build of the family is published |
| Tests | `tests/php/sanitary-category.test.php`, `tests/wp/suites/sanitary-category.mjs` |
