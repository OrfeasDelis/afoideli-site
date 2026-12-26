# What to collect: mirrors

For every later collection of this category (D-233). A collector reads this before opening a maker's site. The pages are `docs/locks/catalogue-category.md`,
`docs/locks/tile-collection.md` and `docs/locks/product-sheet.md`; how the category works is `docs/design/pages/CATALOGUE_CATEGORY.md`, "D-233".

- **A product is a mirror sold on its own.** A vanity, a set or a furniture unit that includes one stays in its own category. A collection filed elsewhere that also has a
  mirror on its own gets `alsoIn: ["mirrors"]`.
- **The evidence goes in `mirror`**, of the product; of the collection only what holds of every mirror in it, or where it has no product. In the sidecar: `mirror` of `site.json`, or of
  the product's entry in `products.items`.

| `mirror` | Write | When the maker says nothing |
| --- | --- | --- |
| `storage` | `cabinet`: a cabinet behind the mirror, its shelves included. `shelf`: an open shelf that is part of it | Left out |
| `decorative` | `true` where the maker presents a printed image or an artwork | Left out |
| `shape` | `round`, `oval`, `rectangle` (a square too) | Left out. Never read off a photograph |
| `mounting` | `wall`, `ceiling` | Left out |
| `lighting` | `led`; `unlit` only where the maker offers it without a light | Left out: silence is not «without» |
| `frame` | `metal`, `glass`, `wood`, `ceramic`: the mirror's own frame, never the body of its cabinet | Left out |
| `size` | The nominal width, or a round mirror's diameter, with the printed value and unit | Left out. Never a frame's thickness, never from a code or a name |
| `versions` | One entry for each documented combination, with its printed `code`: with LED at 60 cm, without at 80 cm | Left out: the traits hold of the one mirror |
| `source` | The document or page that says all this | Required |

- **The kind follows by itself**: cabinet, shelf, decorative, then mounting. `npm run content:check` names a mirror whose evidence gives none or two: look at its documents, never guess.
- **Codes printed only under photographs or for a whole range** stay in the collection's `codes`, as printed. They make no product.
- **Photographs** cleared, one of the model itself on its card; a lying one of 1,200 px or more of the collection in a room as `media.hero`, which opens the category.
