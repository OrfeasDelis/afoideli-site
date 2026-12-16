# Listing mappings

One file for each listing page family: `<family>.php`, named as the family's lock. It returns the family's definition:
which records are its cards, what a card prints, what its filters read, what its search matches and how its lists are
ordered. The rules it keeps are in `docs/rules/performance.md`; how the tables it fills work is in
`docs/architecture.md`, "The listing tables".

To start one, copy `../starter-family.php.example` here under the family's name and change what its comments mark.
Then:

1. Add `listing` and `page` to the family's lock (`docs/locks/README.md`, "The data file"), and the mapping's file to
   its `layout.files`.
2. `npm run check`: the mapping is valid, the fields it reads are the lock's and exist in the record schemas, and its
   PHP tests pass (`tests/php/<family>.test.php`, written with it).
3. `wp afd import` (or `wp afd listing build`) builds its tables; `wp afd listing status` says where it stands.
4. Its template reads `afoideli_listing_list()`, `afoideli_listing_slice()` and `afoideli_listing_choices()`, and
   answers the filter `afoideli_listing_cards_html` with its card's markup.

| Key | Holds |
| --- | --- |
| `family`, `category`, `version`, `page_type` | The lock's name; the category's id; a whole number raised with every change to what the mapping writes; `category`, `brand`, `search` or `list` |
| `kinds` | The page's lists: a name for each and the record type it lists |
| `facets` | The filter groups in the sheet's order: `id` (1 to 255, never changed once live), `label.el`, `label.en`, `order` (`text`, `count` with `count_kind`, or `given` with `values`), `offer_min` (2 unless said) |
| `reads` | The record fields the mapping reads, by record type, as schema paths |
| `prepare( source, family )` | Optional. What every projection needs of the whole catalogue, read once |
| `project( kind, record, lang, context )` | A card, or null: `card`, `set`, `subs`, `search`, `rows`, `sort` |
| `rank( members, lang, context, sub )` | The order of each list of a page: every member once |
| `term( typed )` | Optional. The search key of a typed text, when the family's differs from `afoideli_listing_plain_key()` |

A sub-category may not be named `page`, `products` or `collections`: they are parts of a page's addresses.
