# The sanitary category page

**Status.** Built on `sanitary-category-build` (D-100, D-101), from GPT's design, pull request #40, merged by the
owner on 15 December 2026. Its lock, `docs/locks/sanitary-category.md`, is a draft until the build is merged.

The approved design is `docs/design/proposals/sanitary-category/` (its `NOTES.md` and pages). This file says how the
template draws it from the records. The template: `inc/sanitary-category.php` (route, model, head, structured data),
`views/sanitary-category.php` (the main element, the proposal's markup), `assets/css/sanitary-category.css` (the
proposal's sheet, after the tiles category's, which the proposal loads for its header, sizes, tabs and cards) and
`assets/js/sanitary-category.js` (the proposal's script).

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
| Two views | The counts of the page's collections and products | Not on an empty page |
| Type, Finish, Kind, Mounting | Below | A group with fewer than two choices on the page is left out |
| More filters | Maker, Collection (each with two choices or more), the search field | The button reads «Αναζήτηση» / "Search" where it holds the search alone |
| Collection card | `media.card`, `brand` → its name, `name`, the key fact «Designer», `summary`, its products on the page, five samples of `colours[].swatch` spaced in record order | Each part left out when empty; the picture's placeholder |
| Product card | `media.card` (framed whole unless `imageMode` is `context`), brand and collection names, `name`, `type[lang]`, the key fact «Code» (else «Article codes») and «Dimensions», whole; the finishes | Each part left out when empty; never a part's measure («Cabinet dimensions») |
| Finish list | `finishes[]` in record order (an article sold separately is not one): `swatch`, `name`, `group` as a heading, `note` as a caption (Flaminia's codes) | No swatch: the name alone; no finish: no list |
| Finish chart dialog | The card's own list | – |
| Visit band | The site settings `assist.title` and `.body`, the contact page | «[PLACEHOLDER] …» left out in production |

## The filters

Each product card carries its values in data attributes; the script compares values, never words.

| Group | Card attribute | Reads | Choices |
| --- | --- | --- | --- |
| Type | `data-line` | `type[lang]`, whole | One for each distinct line, in the language's collation: 32 Greek and 35 English on All |
| Finish | `data-tone` of each finish row | `finishes[].name` with the maker | One for each name within a maker, case folded on the English; named as the first product of the page names it, with that product's sample; listed under each maker: 51 on All (33 Cielo, 18 Flaminia) |
| Kind | `data-kind` | `kind` (D-100) | In the vocabulary's order: Λεκάνη, Μπιντέ, Νιπτήρας, Κάθισμα, Νιπτήρας με έπιπλο, Αξεσουάρ, Μπανιέρα |
| Mounting | `data-mount` | `mounting[]` (D-100) | Κρεμαστή, Δαπέδου, Σε επαφή με τον τοίχο, Ελεύθερη, Επικαθήμενη, Ημιεντοιχισμένη, Κάτω από πάγκο, Με κολώνα |
| Maker | `data-maker` | `brand` | Its name |
| Collection | `data-set` | `collection` | Its name |
| Search | – | The printed brand line, name, type, facts and finish codes | – |

Within a group any choice qualifies; across groups one product must satisfy all. A collection shows while one of its
products matches, with the count of those. Checking Type, Kind or Mounting, or typing a search, opens Products.

## Order

Collections: `order`, a missing one last; then the most products in the whole category; then the name in the page's
collation (numbers by value), then the id. Products: within each collection `order`, those with a code first, then the
name and the id; then one of each collection in turn, in the collections' order. A sub-category keeps All's order.

## Labels

The proposal's "Interface wording for approval", in `afoideli_sanitary_labels()`, with the two mountings the records
added (D-100): Ημιεντοιχισμένη / Semi-recessed, Κάτω από πάγκο / Undercounter, and Μπανιέρα / Bathtub as a kind. The
«ΔΕΙΓΜΑ» / "SAMPLE" marks and the sample line are not built (D-101).

## Search and publication

| Item | Built |
| --- | --- |
| Title | «Είδη υγιεινής · Αφοί Δελή»; on a sub-category «Λεκάνες · Είδη υγιεινής · Αφοί Δελή» |
| Description | «Είδη υγιεινής: 4 συλλογές και 51 προϊόντα των Ceramica Cielo και Ceramica Flaminia.», from the page's counts and makers; on an empty page its sentence |
| Canonical and languages | The page's own address; `hreflang` el, en and x-default where the other language has the term and the category a collection |
| Robots | `noindex` before production, and always on an empty page |
| Open Graph | The first picture the page shows |
| Structured data | `CollectionPage` with an `ItemList` of the page's collections (none on an empty page) and a `BreadcrumbList` matching the trail; nothing sold |
| Without script | One `h1`; `h2` for the views, the dialog and the band; every card and link; each finish list as a native disclosure |
