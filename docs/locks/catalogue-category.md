# Lock: Catalogue category page

This family draws every category that has no listing of its own: natural materials, parquet, shading, accessories, wall
panels, radiators, wellness, mirrors and kitchens. It stands on the tiles category's cards and sheet. It also owns the
strips of related items at the end of a collection's and a product's page (`inc/browse.php`).

| Item | Entry |
| --- | --- |
| Pages | `/categories/<category>/` and `/en/categories/<category>/`; a sub-category a collection or a product names, today `/categories/natural-materials/natural-terrazzo/` and wellness's uses; a maker of parquet, today `/categories/parquet/original-parquet/` (D-227); sunbreaks' later collections at `/categories/shading/page/<n>/` (D-228); the mirrors' at `/categories/mirrors/page/<n>/` and their models at `…/products/page/<n>/` (D-233); any of the fourteen categories, or a use, that holds nothing yet (D-223); later products at `…/products/page/<n>/` |
| Records | None of its own (`records: null`, D-062) |
| Pilot | Accessories (3 collections, 29 products) and parquet (1 collection, no product) |
| Specification | `docs/design/pages/CATALOGUE_CATEGORY.md` |
| Approved | Asked by the owner on 22 December 2026 (D-216); approved by his merge of the pull request that adds it. The three materials, wellness and the pages on request by D-223; natural materials by D-224 and D-226; parquet by D-227; sunbreaks by D-228; accessories by D-229; kitchens by D-231; mirrors by D-233 |

## 1. What to collect

Nothing for this page alone. It reads:

| The page shows | Record field | When the source is silent |
| --- | --- | --- |
| A collection's card | `media.hero` where cleared and described, else `media.card`; `name`, `brand`, `summary` | The picture's placeholder |
| A colour's card | `colours[].swatch`, `.name`, `.note` | A colour without a sample is left out; in natural materials it stays, «Εικόνα σε αναμονή» (D-224) |
| The small strip of a natural material's card (D-226) | `coverColours`, `order`, `colours[]` | The first three colours; after the ordered ones, by name |
| A floor in its room (D-227): the opener, a maker's card, «Χώροι» | `colours[].setting`, cleared, with its words in both languages | The colour is not in «Χώροι»; «Χώροι» is not offered where no colour has one |
| The line over a natural material's colours (D-224) | `lead` | No line |
| A product's card | `media.card`, `name`, `type`, `imageMode` | The picture's placeholder, and the card stands last |
| Two mixes side by side (D-224) | `technical.columns`, `.rows`, joined to `colours[]` by code and name; `colours[].desc` | No table: the pictures, the words and a question; a missing value is «–» |
| Formats and grades (D-223) | `formats`, `grades`, `formatLegend` | The view is not offered; a combination without a code is not shown |
| The wood's name over parquet | `keyFacts`, «Wood species» | «Χρώματα» |
| The rooms that open a page | `media.hero`, lying, 1,200 px or more, cleared, without `view` | The first collection's picture |
| A model's uses, and the photograph of a use's card | `subs`; `gallery[0]` where cleared | The collection's `sub`; the card is its name on paper |
| A sunbreak's card and filters (D-228) | `media.card`, `alsoIn`; the products' `finishes[]` with `image`, `gallery[]`, `formats[]` with `codes`, else «Size» or «Nominal size» of `keyFacts` | The dotted frame; a finish without a size is in no size filter |
| A mirror's kind and filters (D-233) | `mirror`, `media.card`; `codes` for the number of printed codes | In «Όλοι» and under no filter it says nothing of; `npm run content:check` names a mirror of no one kind |
| Kitchens (D-231): the opener's photographs, the advice and the invitation | `content/site/navigation.json`, `kitchens`: Afoi Deli's | A pick that is not published is passed over; the first kitchens of the catalogue; the section left out |
| Kitchens: a model's room, close-up and words | the collection's `kitchen.image`, `kitchen.detail`, `kitchen.lead` | Its `media`; no close-up; its `summary` |
| An accessory's group and type, its finishes and the card of one (D-229) | `type.en`; `finishes[].name` in English, `.note` or `formats[].codes`, `.image` into `gallery[]`, `.status`, `.separate` | «Όλα» alone; no family; the model's photograph, said to be one |
| The filters: type, collection, maker | `type.en`, `collection`, `brand` | Left out of that filter; the product stays on the page |

A radiator's type is grouped by a word of `type.en` (`AFOIDELI_LCAT_KINDS`), an accessory's by `AFOIDELI_LCAT_LINES` (D-229). An accessory of a type
no group knows is named by `wp afd import` («for editorial review»): it needs a word there, chosen by an editor. An accessory or a tap whose name is only a code leads with its type.

**For a comparison between two collections to say anything** (D-224) each table keeps the property's printed name with the same English label, the
standard as printed (`norm`), and the value with its unit. One column for each colour, headed by its code and name.

### Never collected

Prices, stock, delivery times, discounts and ratings; a maker's own filters.

## 2. How the page is laid out

As the specification says; natural materials by its section D-224, D-226 and parquet by D-227 (`inc/catalogue-mixes.php`, `views/catalogue-mixes.php`); sunbreaks by D-228 (`inc/catalogue-models.php`, `views/catalogue-models.php`); mirrors by D-233 (`inc/catalogue-mirrors.php`, `views/catalogue-mirrors.php`), on the tiles' script too; accessories by D-229 (`inc/catalogue-lines.php`, `views/catalogue-lines.php`), on the tiles' script. Its three slots are the collections whose photographs open accessories, in the approved order. One template, the files of `layout.files`, on `assets/css/tile-category.css`, which the tiles
category's lock pins. How large the collections stand depends on their number alone: one, two or three, or more.

## 3. How it is published and found

Title `{Category} · Αφοί Δελή`; the description counts what the page holds and names its makers. One h1; `CollectionPage` with
an `ItemList` of the collections, and the trail. The canonical is the path alone: a filter has no address of its own for a
search engine. A selection of sunbreaks and their second view are kept from search engines (D-228), and so are those of accessories (D-229) and mirrors (D-233). A page that holds nothing yet is kept from search engines and states no list. A later page of products is its own page. Nothing sold is stated.

## 4. What loads when, and its budgets

Page type `list`. Only the listing tables are read: no record. The first HTML holds the first 24 products and a plain link to
the next. A filter and a later page are links the server answers; the script fetches the same addresses.

## Changing this lock

By the owner's decision (`README.md`).
