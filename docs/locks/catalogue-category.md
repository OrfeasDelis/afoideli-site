# Lock: Catalogue category page

This family draws every category that has no listing of its own: natural materials, parquet, shading, accessories, wall
panels, radiators, wellness, mirrors and kitchens. It stands on the tiles category's cards and sheet. It also owns the
strips of related items at the end of a collection's and a product's page (`inc/browse.php`).

| Item | Entry |
| --- | --- |
| Pages | `/categories/<category>/` and `/en/categories/<category>/`; a sub-category a collection names, today `/categories/natural-materials/natural-terrazzo/`; later products at `…/products/page/<n>/` |
| Records | None of its own (`records: null`, D-062) |
| Pilot | Accessories (3 collections, 29 products) and parquet (1 collection, no product) |
| Specification | `docs/design/pages/CATALOGUE_CATEGORY.md` |
| Approved | Asked by the owner on 22 December 2026 (D-216); approved by his merge of the pull request that adds it |

## 1. What to collect

Nothing for this page alone. It reads:

| The page shows | Record field | When the source is silent |
| --- | --- | --- |
| A collection's card | `media.hero` where cleared and described, else `media.card`; `name`, `brand`, `summary` | The picture's placeholder |
| A colour's card | `colours[].swatch`, `.name`, `.note` | A colour without a sample is left out |
| A product's card | `media.card`, `name`, `type`, `imageMode` | The picture's placeholder, and the card stands last |
| The filters: type, collection, maker | `type.en`, `collection`, `brand` | Left out of that filter; the product stays on the page |

An accessory's or a radiator's type is grouped by a word of `type.en` (`AFOIDELI_LCAT_KINDS`): a new kind of accessory needs a
line there. An accessory or a tap whose name is only a code leads with its type.

### Never collected

Prices, stock, delivery times, discounts and ratings; a maker's own filters.

## 2. How the page is laid out

As the specification says. One template, the files of `layout.files`, on `assets/css/tile-category.css`, which the tiles
category's lock pins. How large the collections stand depends on their number alone: one, two or three, or more.

## 3. How it is published and found

Title `{Category} · Αφοί Δελή`; the description counts what the page holds and names its makers. One h1; `CollectionPage` with
an `ItemList` of the collections, and the trail. The canonical is the path alone: a filter has no address of its own for a
search engine. A later page of products is its own page. Nothing sold is stated.

## 4. What loads when, and its budgets

Page type `list`. Only the listing tables are read: no record. The first HTML holds the first 24 products and a plain link to
the next. A filter and a later page are links the server answers; the script fetches the same addresses.

## Changing this lock

By the owner's decision (`README.md`).

## The interface rules (D-218, 23 December 2026)

The owner's interface rules (`docs/rules/design.md`) hold on this family. Where a line above says otherwise about words,
labels, counts or lines, this part wins.

The kinds are links and the collections and brands are lists beside them, in one line. A category without separate products names its colours' collection and supplier once, above them (D-217), with «Όλα τα χρώματα» and no count. Brands at the foot are logos. Removed: counts, summaries that repeat the name, lines above cards.
