# The sanitary category page

## Rooms first (D-222)

The owner's reference of 24 December 2026 is the look. **This section governs; the sections below it hold where they do not
differ.** It serves `sanitary-category` alone: the bathroom furniture category keeps the earlier page
(`furniture-category.*`, `docs/locks/furniture-category.md`).

| Part | Shows | Reads | When the source is silent |
| --- | --- | --- | --- |
| Opener | A room of each collection of the page that has one, up to four a visit, with the page's name as `h1`, the collection and its maker, each opening that collection. A fixture's page draws from the collections with products there | The first cleared picture of `media.hero`, `media.wide`, `media.gallery[]`, at least 1200 px wide, not taller than wide, with its `alt` and `position` (mapping: `room`) | One: no arrows. None: the paper header and a plain `h1` |
| Tabs | All, then each fixture that holds a published product | The taxonomy's terms, the lists' totals | A fixture with no product has no tab; its address stays, with a sentence and a link to All, `noindex` |
| Filters | Type and installation, collection, maker, and a name or code | The groups `line`, `set`, `maker`; the search key | A group with fewer than two values is left out |
| Palette | The colour families, each with one maker's sample and its name | The group `finish`; the sample is of the collection with the most products that has the colour | A colour nothing holds is absent; one the other filters exclude is dimmed; no sample: the name alone |
| Collection card | Upright photograph, maker, name, four samples of different colours | `media.card` where cleared and upright, else the room, else the card picture; `finishes[].swatch` | «Εικόνα σε αναμονή»; no samples |
| Product card | The whole piece, maker, short name, what it is, the plus | `media.card`, `imageMode`, `name`, `type`, the collection's name (`afoideli_sanitary_names()`) | Each part left out |

**The opener's draw** is made in the browser, so the page can be cached: a new visit does not begin with the photograph the
last one began with; Back shows the same; a visit that arrives with a filter in its address draws from the collections that hold it
(mapping: `holds`). Filtering never changes the photograph. The first is asked for at high priority by the script beside it; none
is preloaded, for which one is not known to the server. The social picture is the first room.

**States.** All opens on Collections, a fixture on Products, whatever was open before. Filters is a draft: a tick changes the number
on «Εμφάνιση» and dims what no longer combines, the button applies, Escape leaves it and returns the focus. A typed name or
code opens Products. The palette takes one colour, at once. What is chosen stands as removable words beside the count,
with «Καθαρισμός». A tab keeps the colour, the collection and the maker, and leaves the type. While a colour is chosen a product
shows its samples of it; its name, the link and the plus carry a finish only where the piece has exactly one of it (a part:
`&sel=part`).

**Addresses.** As before: `#view=…&line=…&set=…&maker=…&finish=…&q=…` with the listing's stable ids, `…/page/<n>/` and
`…/products/page/<n>/`. A collection opens at `#colour=<family>` while one colour is chosen, with `&fit=<key>`: the installation its own
page offers and that holds every piece shown here (mapping: `fits`), or on a fixture's page the fixture.

**Fetched when.** Nothing until asked: a panel's choices when it opens, the number while a draft changes, a selection's cards, the next 24.

**Without script:** the tabs, the first room with its link, both lists one under the other with a link to their next page.

**Not carried over from before:** the visible trail (it stays in the structured data), the card sizes, the finish list and its dialog,
the counts on collection cards, the sizes on product cards, the visit band (the footer's showrooms follow at once).

**Status.** Built from GPT's design, pull request #40, in pull request #41 (D-100, D-101), merged by the owner on
15 December 2026 at 22:49 Athens time; locked at version 1 on D-102 (`docs/locks/sanitary-category.md`). Moved onto the
shared listing system on D-107, under the owner's decision D-103: lock version 2. Its finish samples made round, the
makers' own, from GPT's revision #51 (D-108): lock version 3.

The design was `docs/design/proposals/sanitary-category/` until D-222. This file says how the template draws the page
from the records. The rules of which records are cards, what a card holds, which sub-category lists
it, what the filters read and the order are the plugin's listing mapping, `inc/listing/families/sanitary-category.php`,
which the import runs once (D-104, D-107). The template: `inc/sanitary-category.php` (route, model, head, structured
data; it reads the listing tables), `views/sanitary-category.php` (the main element), `views/sanitary-category-card.php`
(a collection's card), `assets/css/sanitary-category.css` and `assets/js/sanitary-category.js` (which asks the server
through `assets/js/catalogue-listing.js`), on what the three sanitary pages share: `inc/sanitary-shared.php`,
`views/sanitary-opener.php`, `views/sanitary-product-card.php`, `assets/css/sanitary.css`, `assets/js/sanitary.js`.

## Pages

| Address, also under `/en/` | Shows | When |
| --- | --- | --- |
| `/categories/sanitary/` | Every sanitary collection and product; opens on Collections | The category has a term in the language and holds a published collection |
| `/categories/sanitary/<sub>/` | The sub-category's products and their collections; opens on Products | `<sub>` is a sub-category of `sanitary` in `content/taxonomy/categories.json` with a term in the language |
| `/categories/sanitary/<sub>/` that holds no product | The empty state: its name as `h1`, «Δεν υπάρχουν ακόμη μπανιέρες στον κατάλογο.» and a link to All; never indexed (D-101) | Bathtubs today |
| `/categories/sanitary/<anything else>/` | Not found | – |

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

## The filters

What each product holds is prepared at import by the mapping, one row of values for each family of colour of its finishes, every row
holding its maker, collection and types; the server compares values, never words (D-107, D-211). Twelve general types, from
`kind` and `mounting`, else from the type line: a piece with two installations is of both.

Within a group any choice qualifies; across groups one product must satisfy all. A collection shows while one of its
products matches. A group lists the choices the other groups leave possible, 200 at a time.

## Order

Collections: `order`, a missing one last; then the most products in the whole category; then the name in the page's
collation (numbers by value), then the id. Products: within each collection `order`, those with a code first, then the
name and the id; then one of each collection in turn, in the collections' order. A sub-category keeps All's order.

## Labels

`afoideli_sanitary_labels()`, with the words the three pages share (`afoideli_sanware_labels()`).

## Finish samples

Every sample is the maker's own picture of the finish, the file the record's `swatch` names, in a circle, enlarged so that the
white margin of the file falls outside (D-108; `afoideli_sanware_dot()`). It is never painted, never another maker's and never a room
photograph. With no `swatch` the finish keeps its name alone.

## Search and publication

| Item | Built |
| --- | --- |
| Title | «Είδη υγιεινής · Αφοί Δελή»; on a sub-category «Λεκάνες · Είδη υγιεινής · Αφοί Δελή» |
| Description | «Είδη υγιεινής: 4 συλλογές και 51 προϊόντα των Ceramica Cielo και Ceramica Flaminia.», from the page's counts and makers; on an empty page its sentence |
| Canonical and languages | The page's own address; `hreflang` el, en and x-default where the other language has the term and the category a collection |
| Robots | `noindex` before production, and always on an empty page |
| Open Graph | The first room; without one, the first picture the page shows |
| Structured data | `CollectionPage` with an `ItemList` of the page's collections (none on an empty page) and a `BreadcrumbList`; nothing sold |
| Without script | One `h1`; `h2` for each list; the first 24 cards of each list and a plain link to its next page, so every card is reached (D-107) |
| Later pages of a list | `…/page/<n>/` for the collections, `…/products/page/<n>/` for the products, n from 2, under All and under each sub-category: each its own canonical page, titled «Λεκάνες · Είδη υγιεινής · Προϊόντα, σελίδα 2 · Αφοί Δελή», with its other language where that language's list is as long; past the end, Not found. The `ItemList` lists the collections the page shows, each at its place in the whole list, and `numberOfItems` is the whole list's length |

## Data, loading and budgets

The family's declaration under `docs/rules/performance.md` (D-103, D-107); the lock's part 4 holds the same in the
lock's form.

| Item | Entry |
| --- | --- |
| Page type | `category`; the budgets of `config/budgets.json`, no exception |
| Reads | The listing tables and the terms of the category and its sub-categories. The mapping reads, at import, the fields of the lock's `listing.reads` |
| First HTML | The head, up to 12 rooms of which one is asked for, the tabs, per-list totals in the markup, 24 cards of each list, a plain link to the rest of each, the names of the filter groups without choices, three samples beside «Παλέτα» |
| On demand | A panel's choices when it is opened, 200 at a time; the number a draft would show; a selection's cards, counts and samples; the next 24 of a list |
| Empty sub-category | Its page is answered from the terms alone: the listing tables hold no list for it (D-101) |
| Missing data | The lock's part 4, "When data is missing" |
| Caches stale when | A build of the family is published |
| Tests | `tests/php/sanitary-category.test.php`, `tests/wp/suites/sanitary-category.mjs`, `tests/browser/sanitary-category.mjs` |
