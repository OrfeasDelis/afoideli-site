# Catalogue category page

> Since D-218 the owner's interface rules hold here: what they changed is at the end of `docs/locks/catalogue-category.md`, and wins over
> an older line of this page.

One page for every category without a listing of its own (D-216). The owner's words: "natural materials and parquet and
sunbreaks and accessories need to share the same layout as tiles … i want to emphasize in the collections and product
browsability … user experience editorial yet straightforward. All should share a similar template if not the entirely same."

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
