# Lock: Bathroom furniture category page

This family draws the bathroom furniture category, in Greek and in English, from the records. It uses the sanitary
category's template unchanged (`sanitary-category.md`) with a mapping of its own. It has no proposal: the owner asked for
general furniture types in the filters (D-211), and the page they stood on was the old frozen one, drawn from no record.
He merged it with #132 (D-213).

| Item | Entry |
| --- | --- |
| Pages | `/categories/furniture/` and `/en/categories/furniture/` |
| Records | None of its own (`records: null`, D-062): it lists the collections whose `category` is `furniture` with their products, and the washbasins with a cabinet of the sanitary collections, which are on both pages (D-113) |
| Pilot | The category as it stands on 22 December 2026 |
| Specification | None. "Compacting (D-211)" of `docs/design/pages/SANITARY_CATEGORY.md` and the rest of that document |
| Approved | By the owner's merge of #132 on 22 December 2026 (D-213) |

## 1. What to collect

Nothing for this page alone: `docs/design/collect/furniture.md` says what a furniture collection needs. The page reads:

| The page shows | Record field | When the source is silent |
| --- | --- | --- |
| Type: bathroom sets, cabinets with washbasin, tops with washbasin | `type.en`; `kind` for a sanitary piece | Left out of that filter; the piece stays on the page |
| Finish: the colour families, each with a dot | `finishes[].swatch`, `.name` | Left out of that filter |
| A card | `media.card`, `name`, `type`, key fact «Dimensions», `finishes[].swatch` | Each part left out; the picture's placeholder |

### Never collected

Prices, stock, delivery times, discounts and ratings; a maker's own filters.

## 2. How the page is laid out

As `sanitary-category.md`, part 2, from the same theme files, which are pinned there. This lock pins the mapping,
`inc/listing/families/furniture-category.php`, which calls the sanitary mapping's functions for its own category. The
page differs only in its words, its types and its lack of sub-categories.

## 3. How it is published and found

As `sanitary-category.md`, part 3, with its own title, description and canonical address.

## 4. What loads when, and its budgets

As `sanitary-category.md`, part 4. Page type `category`; only the listing tables are read. When they are not built the
family does not answer and the pack's page stays.

## Changing this lock

By the owner's decision (`README.md`).

## The interface rules (D-218, 23 December 2026)

The owner's interface rules (`docs/rules/design.md`) hold on this family. Where a line above says otherwise about words,
labels, counts or lines, this part wins.

As the sanitary category's.
