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
| `family`, `category`, `version`, `page_type` | The lock's name; the category's id; a whole number raised with every change to what the mapping writes; `category`, `brand`, `search`, `list`, or `collection` for a collection page whose own lists the import prepares (D-109) |
| `kinds` | The page's lists: a name for each and the record type it lists |
| `facets` | The filter groups in the sheet's order: `id` (1 to 255, never changed once live), `label.el`, `label.en`, `order` (`text`, `count` with `count_kind`, or `given` with `values`, or with `values_from( context, lang, sub )` when the order is the catalogue's, D-106), `offer_min` (2 unless said), `grouped` (true keeps each choice's group, the fourth item of a value, beside its words in any order, as `group` order does; D-109) |
| `reads` | The record fields the mapping reads, by record type, as schema paths |
| `prepare( source, family )` | Optional. What every projection needs of the whole catalogue, read once |
| `project( kind, record, lang, context )` | A card, or null: `card`, `set`, `subs`, `search`, `rows`, `sort` |
| `rank( members, lang, context, sub )` | The order of each list of a page: every member once |
| `term( typed )` | Optional. The search key of a typed text, when the family's differs from `afoideli_listing_plain_key()` |
| `through` | Optional. `kind → other kind`: under a selection a card of the kind shows when a matching card of the other kind names it as its `set`, with `_n`, how many do; its own rows are not filtered (the taps category's collections, D-106) |
| `exact_search` | Optional. `true` compares the search keys byte for byte (`LIKE BINARY`) rather than in the table's collation, which holds «σ» and «ς» for one letter: for a family whose `term` already makes the keys it means to compare (D-106) |

A sub-category may not be named `page`, `products` or `collections`: they are parts of a page's addresses.
