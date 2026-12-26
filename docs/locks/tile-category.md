# Lock: Tiles category page

This family draws the tiles category and one page for each of its looks that holds a collection, in Greek and in
English: every collection and every product whose category is `tiles`, as cards with links to their own pages, with a
line of looks, a card size, two views and filters by maker, colour, surface, size and a name. It was designed on all
148 tile collections and 357 tile products, with Florim SensiTerre as the example collection. From version 2 (D-103,
D-105) it reads the shared listing system: the first HTML holds a bounded batch of each list, and every card is
reached through plain links; part 4 says what loads when.

**The page opens on a room (D-221).** "Rooms first (D-221)" of the specification holds over the parts below.

- **Collect.** `media.hero`: a photograph of a room, rights cleared, landscape, at least 1,200 px wide, alternative text in both languages, `position` where
  the centre crops badly; one that shows products alone or a close view carries `view` and is never drawn. Without it the collection is not in the opener.
  `colours[].swatch`: the maker's own picture; without any, the card shows its room in «Υφές». An `unavailable` colour has no band.
- **Layout.** Opener (up to four rooms, nothing moves by itself), looks, «Φίλτρα», «Χώροι» / «Υφές», filters in place, 24 collections: two columns to 1,050 px,
  three from 1,051; 4:5. At most 10 bands, one for each base colour; 6 on a phone, and the same 6 as the strip beside a room.
- **Gone.** The name-or-code form, the group shortcuts, the density buttons, the visible trail on a page with an opener. `?q=` still answers.
- **Addresses.** `view=materials` with `q`, `maker`, `colour`, `surface`, `size`, `choose`, `find`, `offset`; never canonical. A band links to
  `/collections/<slug>/?col=<id>`; an exact code keeps `?col&sur&cod`.
- **Loading.** No record read. Only the drawn room has high priority. The pool of 12 changes by the day; a page cache may serve an older one, still valid.
- **Shared sheet.** Part 1 of `tile-category.css` is also the other categories' (D-216).

**Accessories run on this page's script (D-229).** `assets/js/tile-category.js` and the opener's draw serve them too: an opener that says `data-order` shows its rooms
from the first, all in turn, and Back restores the one shown. No tile page says it, and none changes.

| Item | Entry |
| --- | --- |
| Pages | `/categories/tiles/` and `/en/categories/tiles/`; `/categories/tiles/<look>/` and `/en/categories/tiles/<look>/` for each look of `content/taxonomy/categories.json` that holds a published collection in the language: 11 of the 12 looks on 15 December 2026 (Wallpaper holds none) |
| Records | None of its own (`records: null` in the data file, D-062, D-099): a category and its looks are entries of `content/taxonomy/categories.json`, not records. The page lists the collection records whose `category` is `tiles` and the products of those collections: 148 collections and 551 products on 15 December 2026, 83 of the collections in a look and 65 in none |
| Pilot | The category, with Florim SensiTerre as the example collection (`docs/design/proposals/tile-category/NOTES.md`) |
| Specification | `docs/design/pages/TILE_CATEGORY.md` |
| Approved | The design: GPT's proposal, pull request #37, merged by the owner on 15 December 2026 at 16:46 Athens time (D-092). The build: pull request #38, merged by him on 15 December 2026 at 20:22 Athens time, merge commit `7f2347b`; his words after it, "ok done" (D-099). His words asking for the build are in D-093 |

## v2 (D-185): the redesign of pull request #114

The owner merged GPT's v2 design of this family, pull request #114, on 20 December 2026 (reviewed head `ff4e84f`), and
asked for its build the same night (D-185). **This section holds over every part below where they differ**; the
specification's section "v2 (D-185)" is the page as built. Part 1, what to collect, is unchanged: the design needs no
field. **Approved:** he merged the build, pull request #115, on 21 December 2026 at 01:10 Athens time (merge commit
`f987c61`), and wrote "Merged" (D-186). His merge approves the points the build left to him ("Decided by the build, for
the owner" in the specification); each stays his to change by a new decision and a new pin.

- **What a collector supplies, unchanged.** The exact codes a card answers are the `codes` of `formats` the mapping
  already reads; a product's finish photograph is `finishes[].image` into `gallery[]`; a maker's profile is its `brand`
  id. A collection's colour, size and product counts are no longer shown (no field needed them).
- **Layout.** Trail; one `h1` with the look; the unfiltered scope as a sentence for screen readers; the name-or-code
  form straight after the heading; the looks as one line of plain text links in taxonomy order (the current one
  underlined, no picture), swiped on a phone and unfolded by «Όλες οι όψεις»; the views as links the script makes tabs;
  a shortcut per offered group from 1,051 px and «Φίλτρα (N)»; density buttons; the requested chooser inline before the
  lists (no dialog); the applied choices; 24 cards a list with a plain link to the next page; the makers' directory; the
  band; the board dialog. Columns 2 / 3 / 4 at below 761, 761 to 1,050 and from 1,051 px, as the proposal's sheet.
- **Cards.** A collection: room, maker linked to `/brands/<id>/` (no underline), name linked to its page, the summary on
  a card at least 360 px wide, an exact code's row; no count line, no Save plus. A product: picture, «Maker ·
  Collection», name linked to its sheet, type · size · thickness, Save plus, and «Προσθήκη σε πίνακα» where the picture
  shows one finish (on the Moodboards selection route, D-160). One colour, or an exact code, names the article where
  exactly one is left (`?cod=…#sheet`; a collection's `?col=&sur=&cod=…#sizes`).
- **Published and found.** GET is the page's language: `q`, `maker`, `colour`, `surface`, `size` by their words,
  `view=products`, `choose`, `find`, `offset`. The canonical is the path alone; the sitemap lists no query. A later page
  holds only its list, keeps the selection, and past the end of the filtered list is Not found. The structured data
  lists the visible collections by their clean address, and none on a later page of the products.
- **What loads when.** The first HTML holds everything above for the address asked; the script fetches the same
  addresses for a chooser (48 choices), its totals and the next page of a list, and the Moodboards route when a visitor
  opens Add to board. No request reads a record. The listing route keeps answering the family's cards.
- **Files.** As listed below, with the family's own «Add to board» settings in `inc/tile-category.php` (no file of the
  Moodboards lock changes). `assets/js/catalogue-listing.js` no longer loads on these pages.
- **Measured** (`npm run test:wp`, 21 December 2026, the catalogue of that day): Greek All 147,037 B (19,418 B gzip),
  26 queries, none reading a record; English All 136,050 B; a colour chooser 156,355 B; `?q=781549` 43,717 B. Card
  `sizes`: `(max-width: 459px) calc(50vw - 26px), (max-width: 760px) calc(45.65vw - 6px), (max-width: 1050px)
  calc(30.43vw - 11px), (max-width: 1560px) calc(22.825vw - 15px), 341px`, measured in Chrome from 320 to 1,920 px
  within half a pixel of what is drawn.
- **Tests.** `tests/php/tile-category.test.php` (exact codes, their rows and tokens, the shown finish),
  `tests/wp/suites/tile-category.mjs` (rewritten for v2: every page's first HTML, the design's references, the GET
  filters, the workflow, every list by plain links, the budgets), `tests/browser/tile-category.mjs` (new), and the tile
  parts of `tests/browser/phone-filter.mjs`, `filters-share.mjs` and `mobile.mjs`, adapted.

**What rests on his merge, not on his words.** Pull request #38 left these points to him and said that each is built
as described until he says otherwise. He merged it without answering them, so his merge approved them as built. None
is decided in his words, and each stays his to change: by a new decision, then a new pin of this lock.

- The build's choices (D-093): no preview dialog, each card opens its own page; the script's changes to the
  proposal's (the finish photographs from a block the server writes, choices by number, a group the page does not
  offer is no constraint, a saved item carries its record's id and site path, Enter in the name field closes the
  sheet); no Products tab where the page has no product; a look with no collection Not found in both languages.
- What the filters read and which values are one choice (D-094).
- The looks' short names and their order, in the taxonomy (D-095).
- The order of the collections and the products (D-096). With it, the design's opening six collections are not
  built: the page opens in the rule's order, and the design's question stays his (D-099).
- The assistance band (D-064's rule): the site settings `assist.title` and `.body`, «[PLACEHOLDER] …» today; the
  design's two sentences are its suggestion for them.
- The title, the description and the structured data (D-097).
- This lock's shape, with no records of its own (D-062, D-099), below.
- From version 2, the points D-105 marks as awaiting him: the wording of the plain links and of a later page's title,
  the line a failed request shows, and which of 8 and 9 products he means for Terracotta → Florim → Mattone.
- The proposal's questions, built as drawn: Collections is the view the page opens on; one line of short look names;
  the four filters and the name in one sheet, with a shortcut to each group on a wide screen; the card size by grid
  buttons, kept for the tab session.
- The preview's imports (D-098).

## Why the data file lists no fields

The lock check reads a lock's `records` as the records whose own page this family draws: one record type and its
categories, one layout for each pair (`docs/locks/README.md`, check 2). The tiles category is not such a page. Its
collection cards and product cards are the records that the tile collection page and the tile product sheet draw, so
a lock of this family that claimed `collection` and `tiles` would stand against the tile collection's lock. So the data
file has `records: null`, and the check then requires `fields`, `collect` and `publish.requires` to be empty. The
paths the page reads, what a collector must supply for it and what it does when a path is empty are written below in
words, and in the specification's field map. The check does not hold them: whether it should learn a listing's kind
of lock is the owner's question, as for the taps category (D-068; `docs/STATE.md`, open questions, "The taps category"
and 46).

## 1. What to collect

For every later tile collection and tile product. Nothing on this page is collected for it alone: it shows what the
collection and product records already hold. So a collector of a tile collection follows the tile collection's lock
(D-037), and of a tile product the product sheet's (D-047). This part says which of those fields this page reads, so
that a record collected for its own page also gives a good card and good filters here.

### Facts

| The page shows | Record field | Where makers print it | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- |
| The category's name, the trail, the `h1` | `tiles` in `content/taxonomy/categories.json`, as the importer's term in each language | – | The term in the language | Without the term in a language the family does not answer, and the pack's page stays |
| A look: its page, its name on that page, its word in the line of looks | `tiles.subs[]`: `id`, `label`, `short` (D-095), their order; the collection's `sub` | The maker's own family of looks («wood effect», «stone look») | No | A collection with no `sub` is on All only. A look with no collection has no link, and its address is Not found |
| A collection card's name, maker, link | Collection `id`, `slug`, `name`, `brand` | The collection page's title | Yes, by the record schema | – |
| A collection card's line | Collection `summary.el`, `summary.en`, whole, on a card at least 360 px wide | The introduction | No | No line |
| A collection card's facts | The distinct `colours[].base` (else `name`) as «N χρώματα»; the distinct sizes of `formats` (else of its size key fact) as «N διαστάσεις», else its products on the page as «N προϊόντα» | The colour chart; the size table | No | No colour and no size: no facts (Kronos Crush). A count is never read from a sentence |
| The maker filter | Collection and product `brand` → the brand's `name` | – | – | A list only with two makers or more on the page |
| The colour filter | A collection's `colours[].id`, `.name`, `.base`, and the `codes` of each row of `formats`; a product's `finishes[].id`, `.name` (not one with `separate`), and the `codes` of its `formats` rows | The colour chart and the code table | No | A colour no row names stands alone, with no surface or size, so the card stays out when a surface or a size is chosen with it |
| A colour's sample | A collection's `colours[].swatch`, the first of each base not `unavailable` | The colour chart | No | The colour's name alone |
| The surface filter | A collection's `surfaces[].name`, with the rows of `formats` under it; a product's `finishes[].group`, else its key fact «Surface» or «Finish» | The surface or finish column of the code table | No | Unknown: the card stays out when a surface is chosen. A value over 40 characters is a sentence, never a choice (Provenza Parentesi) |
| The size filter | `formats[].format` (a collection's under each surface); with no row, the key facts «Nominal size», «Size», «Sizes», «Dimensions», «Real size» (a collection's: a label holding "size" or "sizes"), «Sizes» split into each size | The size table | No | Unknown: the card stays out when a size is chosen |
| A product card's name, line, link | Product `id`, `slug`, `name`, `brand`, `collection` → «Maker · Collection» | The product's title | Yes, by the record schema | – |
| A product card's type line | `type.el`, `type.en`; the `format` and `thickness` of the rows whose `codes` hold its finishes (every row where none does); with no row, the key facts «Nominal size», «Size» or «Sizes» and «Thickness», where 40 characters at most | The product's heading; the size table | No | What is missing stays off the line |
| A finish's photograph, under a chosen colour | Product `finishes[].image`, `gallery[]`, `formats[].codes` | The maker's photograph of that finish | No | The product's own picture; «Εικόνα σε αναμονή» where other finishes have a photograph and this one has none |
| The name field | The card's `name`, its maker, a product's collection | – | – | Not found by that text |
| The order | Collection and product `order` | – | No | Derived (D-096): one maker after another for the collections, one collection after another for the products; a card without a picture last |

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| Collection `media.card` | The tiles laid in a room, or the range's own photograph | The collection card, 4:5, cover, square below 761 px; at `media.card.position` where the record holds one, else centred. The first collection's is the page's social picture and the one picture loaded at once | Not settled (below) | 1 | The record's `media.card.alt`, both languages: the room, the tiles, the colours |
| Product `media.card` | The piece alone, or its drawing where the maker publishes no photograph | The product card, square; contained on the card ground with an 8% inset unless `imageMode` is `context`, then cover | Not settled (below) | 1 | The record's `media.card.alt` |
| A finish's photograph | That piece in that finish | The product card's frame, as above | Not settled (below) | One for each finish in `finishes[].image` | «name · colour · surface», the page's words for the choices |
| A colour's sample | The colour's sample | A small square beside the colour's name in the sheet | – | One for each base | Empty: the name beside it says it |

**Smallest side worth collecting.** Not settled, as for the tile collection (open question 16 of `docs/STATE.md`). At the largest
card size the cards reach two across on a wide screen, so a collection picture is drawn at most half of the 1,560 px page in a
4:5 frame, and one card across on a phone; the digest writes every picture at most 1,600 px on its longest side
(`scripts/lib/digest/media.ts`).

### Documents

None. The page offers no file: a collection's or a product's documents are on its own page.

### Never collected

Prices, stock, delivery times, discounts and ratings; a maker's own filters; anything the page has no place for. For
this family also:

- An order chosen by hand, such as the design's opening six: `order` exists in the records; nothing else is collected
  for it (D-096).
- A short surface name where the maker states the surface only in a sentence: not made up. A finish's `group` comes
  from the maker's own words (Parentesi).
- Greek names for surfaces: they come from the records' own Greek (D-094); none is added for the filters.

## 2. How the page is laid out

**Compacting (D-211).** Collections only; a tile product is found through its collection. Brand, Colour, Surface and Size filter by general
families. "Compacting (D-211)" of `docs/design/pages/TILE_CATEGORY.md` holds the
rules, and governs any differences below.

**Product choices (D-125).** Use plain «Συλλογές» / “Collections” and «Προϊόντα» / “Products” tabs without totals. Retain the counts
needed for filters and paging. The whole collection card opens the range. Only product cards have «+».

**Catalogue update (D-124).** Use the collections and products tabs for room photography and individual
materials. Recall the current tab on a fresh category visit in the same session. Reflect active choices in the
address, restore them on return and offer only meaningful refinements. Keep the chosen tile compatible across
finish and format. The shared rules in `docs/design/pages/FRAME.md` and this update govern any differences
below.

**Visibility update (D-123).** Offer colour, size and surface beside the full filters. Show the applied count
and removable choices and return the toolbar on upward phone scroll. Group equivalent centimetre formats only in
the size index. Preserve axis order, decimal precision, tolerances, other units, ambiguous multi-size text and
the relationships between colour, size and surface. Keep original article data on product pages. The shared
rules in `docs/design/pages/FRAME.md` and this update govern any differences below.

**Interaction update (D-122).** Keep the visitor's place and focus in a long list of choices. Changing a filter or typing a new query
invalidates older responses immediately. A single press for more cards adds one page and focuses its first
card. Keep existing cards on failure and let the visitor retry.

One template draws every page of the family. Its files, in the data file's `layout.files`:

- `web/wp-content/plugins/afoideli-core/inc/listing/families/tile-category.php`: the family's listing mapping
  (D-104, D-105): which records are its cards, each card's values and evidence, the search key, the look, the order.
  The rules of D-094 and D-096 live here and are run once, at import;
- `web/wp-content/themes/afoideli/inc/tile-category.php`: the route through the filter `afoideli_family_route`, a look
  with no collection Not found, the pages of each list, the page's model read from the listing tables, a card made
  ready to print (its address, its facts in words, the photograph of a chosen colour), the head and the structured
  data;
- `web/wp-content/themes/afoideli/views/tile-category.php`: the page's main element, the proposal's markup;
- `web/wp-content/themes/afoideli/views/tile-category-card.php`: one card's markup, printed in the first HTML and in
  every later answer;
- `web/wp-content/themes/afoideli/assets/css/tile-category.css`: its sheet, the proposal's but for its review dialog;
- `web/wp-content/themes/afoideli/assets/js/tile-category.js`: its script, which asks the server for each selection
  and draws the answer; it compares nothing itself.

The shared listing code is not this lock's: the plugin's `inc/listing.php` and `inc/listing-build.php`, and the
theme's `assets/js/catalogue-listing.js`. A change there is retested on every listing family (`npm run test:wp`).

They call the tile collection's small readers (`afoideli_tc_text()`, `afoideli_tc_media()`, `afoideli_tc_nbsp()`,
`afoideli_tc_mm()`) and do not copy them: a change to those under the tile collection's lock reaches this page too.
The filter's lines in `inc/router.php` are shared with other families, and the importer's `_afd_short` is the
plugin's: neither is this lock's. A new tile collection, product or look never brings a layout, a style or a script of
its own: it appears on these pages when it is imported.

### Sections

Phone: the proposal's layout at 390 px. Wide screen: from 1,051 px.

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |
| 1 | Breadcrumb: Αρχική › Πλακάκια, and › the look on a look's page | Always | – | One line | One line |
| 2 | Identity: the one `h1` «Πλακάκια», the look's name beside it; grid buttons (with script) | Always | Without script no buttons | The look's name under the heading | Beside the heading |
| 3 | Looks: «Όλα» and each look with a collection, the current one marked | Always | A look with no collection | The whole names that fit, All and the current one among them, and a chevron that shows the rest | One line where the names fit, else the chevron |
| 4 | Views and filters (with script): «Συλλογές», «Προϊόντα», the shortcuts, «Φίλτρα», the chips | Always with script | A group with fewer than two values on the page; the Products tab where the page has no product | One «Φίλτρα» button | A shortcut for each offered group, and «Φίλτρα» |
| 5 | Collections (`#collections`) | Always; the view the page opens on | – | Two across, square pictures; at least eight, then «Περισσότερες συλλογές» | Four from 1,051 px, five from 1,320 px, 4:5 pictures; at least eight, rounded up to whole rows |
| 6 | Products (`#products`) | Where the page has a product; behind its tab with script | No product (Bricklane) | Two across | As the collections; at least twelve, rounded up to whole rows |
| 7 | The filter sheet, a `dialog` | Opened by a shortcut or «Φίλτρα» | – | The whole screen | A full-height panel at the right edge, at most 30 rem wide, over a scrim |
| 8 | Assistance band | Always | At the production stage a line still «[PLACEHOLDER] …» is left out; the link stays | Under the lists | Under the lists |

With script, the two `h2` of the lists are hidden from sight and the tabs name them. Without script the page reads in
full: the first 24 cards of each list are in the HTML, and under each list a plain link, with the list's own words and
its count («Περισσότερες συλλογές», «24 από 148»), leads to the next page of that list, `…/page/2/` for the collections
and `…/products/page/2/` for the products, and so to every card (D-103, D-104, D-105). No control that needs the script
shows. The filters' choices are not in the HTML: they are fetched when a group is opened.

### Frames and grids

| Element | Frame or grid | Token or rule of `docs/rules/design.md` |
| --- | --- | --- |
| Collection card | 4:5, cover; square below 761 px | `aspect-collection-card`, `aspect-model-card`; the theme's `ad-grid--collections` |
| Product card | Square, contained with an 8% inset unless `imageMode` is `context` | `aspect-model-card`; the theme's `ad-grid--models` |
| Columns | Two below 600 px, three from 600, four from 1,051, five from 1,320; a view with fewer cards starts with as many, never under four from 600 px; grid buttons from one to three on a phone, from two to seven wider, as 176 px a column allow (the grid's `--ad-cols`) | `layout-max-width` (1,560 px) |
| Tabs, shortcuts, chips, grid buttons, the sheet's rows | At least 44 px high | `size-touch` |
| Missing picture | The dot-grid frame with «Εικόνα σε αναμονή» | The site's placeholder |

### What may differ between two states of the page

The pages are one family, but what each shows follows the records it lists. Only a field of the records, or the
taxonomy, decides a difference.

| Difference | Decided by | Values |
| --- | --- | --- |
| The line of looks | Which looks hold a collection in the language; `short` | A link for each, by `short` or `label`; the chevron where they do not fit |
| The heading | The look | «Πλακάκια», or «Πλακάκια» and the look's name |
| The filter groups and shortcuts | The values the page's cards hold | A group with two values or more; none with fewer |
| The Products tab | The page's products | The tab, or none |
| A collection's facts | Its bases, its sizes, its products on the page | «N χρώματα · N διαστάσεις», «N χρώματα · N προϊόντα», one of them, or none |
| A product's line | `type`, its coded rows, its key facts | Type, sizes and thicknesses, as many as are known |
| A product's picture under one colour | `finishes[].image` | That finish's photograph, the product's own picture, or «Εικόνα σε αναμονή» |
| A picture's framing | `media.card.position`; a product's `imageMode` | The position, or centred; contained, or cover |
| The starting columns | The number of cards in the view | The width's default, or fewer, never under four from 600 px |
| The paging | More cards than the first page holds | «Περισσότερες συλλογές», «Περισσότερα προϊόντα», or none |

No slot: no record is drawn differently by its name.

### Shared parts

The header, the menu, the footer, the shortlist, the cards' styles and the assistance band's styles are the frame's.
This family's view prints the cards' and the band's markup.

## 3. How it is published and found

### The road

The same for every family (`docs/runbook.md`, "Changing the catalogue"). This family adds no template work: a
collection or product whose category is `tiles` appears on All once it is imported, and on a look's page when its
collection's `sub` names the look. A look added to `content/taxonomy/categories.json` gets its page with its first
collection; the importer writes its term, its `short` and its order. The preview of a pull request imports ten tile
collections of the six makers (D-034, D-038, D-098).

### Before a record is published

The data file requires nothing (`records: null`). The page lists the posts WordPress has published in the language:
at the production stage those of records whose `status` is `published`, on staging every record (the importer,
D-008). A record that the schema accepts gives a card; a card with less shows less, and answers fewer filters, as part
1 says. The page's own `noindex` follows the theme's stage only: a category has no status and no `flags`.

### What the page gives a search engine

| Output | Rule for this family | Built from | State |
| --- | --- | --- | --- |
| Title | `{Category} · Αφοί Δελή`, and on a look's page `{Look} · {Category} · Αφοί Δελή` (`· Afoi Deli` in English): «Πλακάκια · Αφοί Δελή», «Όψη terracotta · Πλακάκια · Αφοί Δελή», "Terracotta look · Tiles · Afoi Deli" | The terms of the category and the look | Verified on the build's test site, in both languages, on All, Terracotta and Bricklane (pull request #38). The pattern is not answered in words (D-097, D-099) |
| Description | The heading, the counts of the two views and the makers: «Πλακάκια: 148 συλλογές και 357 προϊόντα των Ceramica Sant'Agostino, Florim, Kronos, Mutina, Provenza και WOW Design.» | The terms, the records listed | Verified the same way: with one maker and no product, «Πλακάκια · Bricklane: 1 συλλογή των Kronos.» Not answered in words (D-097) |
| The one h1 and the headings under it | `h1` the category, with the look's name; `h2` Συλλογές with an `h3` per collection; `h2` Προϊόντα with an `h3` per product, where the page has one; `h2` Φίλτρα in the closed sheet; `h2` the band's title; in the HTML before any script | The terms, the records, the settings | Verified: one `h1` and the outline in both languages, on All, Terracotta and Bricklane |
| Canonical address and the page's other language | The page's own address, without a query; `hreflang` `el`, `en` and `x-default` (the Greek), for each language whose page holds a collection. A later page of a list is its own page: its own canonical address, the title «{Category} · Συλλογές, σελίδα 2 · Αφοί Δελή», and the same page of the other language where that language's list is as long (D-104, D-105) | The terms and the listing tables in each language | Verified on the test site; the later pages verified on 15 December 2026 (`tests/wp/suites/tile-category.mjs`) |
| Indexing and the sitemap | `noindex, nofollow` (robots meta and `X-Robots-Tag`) while the theme's stage is not production; filters never in an address. In the sitemap: both languages and every populated look, no query | The theme's stage (`afoideli_stage()`) | `noindex` verified on the test site, at the stage `review`. The production case has not been seen; which setting decides is open question 18. Sitemap decided: it does not exist yet |
| An empty look | No link; its address answers Not found in both languages | The records in each language | Verified: Wallpaper, and on a site with fewer records Wood and Metal |
| Structured data | A `CollectionPage` (name, description, url, inLanguage, image) whose `mainEntity` is an `ItemList` of the collections this page shows, each by «Maker Name», address and place in the whole list, `numberOfItems` the whole list's length (D-105; before version 2, every collection on one page), and a `BreadcrumbList` matching the trail. No `Product`, offer, price, availability, rating or code; the products are not listed | The terms, the description, the first collection's card, the collections | Verified as far as this: parsed and read against the page, 148 items on All, 4 on Terracotta, 1 on Bricklane, each a link on the page. No validator has run. The type is not answered in words (D-097) |
| Pictures | `img` with `width`, `height` and alternative text; the first collection's picture loaded at once and preloaded with high priority, every other lazily. `og:image` the first collection's card | `media.card` of each record | Verified: 678 `img` on All, none missing an attribute, only the first not lazy |
| Links to the page and from it | To each look's page, each collection page, each product page | The terms, `slug` | Verified: 148 collection and 551 product links on All, in both languages. Without Polylang Pro an English link to a page the theme does not draw yet answers 301 to the Greek page |
| `llms.txt` | Not this family's: the site's, later | – | Decided: it does not exist yet |

The facts are in the HTML the server sends: each card of a page with its name, maker, facts or line, and link, and
every card of the category on some page of its list, reached by plain links. Filtering and the card size need the
script and change no address; a selection of filters has no address of its own and is never a link.

### The questions the page answers

| A visitor or an answer engine asks | Answered by | From the field | When the field is empty |
| --- | --- | --- | --- |
| Which tiles look like stone, wood, fired clay…? | The line of looks and their pages | The taxonomy, `sub` | The collection is on All only |
| Whose tiles does Afoi Deli offer? | The cards' makers, the maker filter, the description | `brand` | – |
| Which ranges come in this colour, surface, size? | The filters and the collection cards | `colours`, `surfaces`, `formats` | The card stays out of that choice |
| Which piece, in which finish? | The product cards, their line, the finish shown | `type`, `formats`, `finishes` | Open the product |
| Can I order this exact combination? | The collection's or the product's page, and the request | – | No availability claim on this page |
| Where can I see them? | The assistance band and the footer | Site settings, showroom records | The contact link stays |

### After it is live

Not settled, as for the tile collection (open question 17 of `docs/STATE.md`). The form suggests: the page at 390 and
1,440 px in both languages, its title and description, its structured data in a validator, and its place in the
sitemap, once after each new tile collection or look is imported. No validator has been reached from the build's
machine, and the sitemap does not exist yet.

## 4. What loads when, and its budgets

The family's declaration under `docs/rules/performance.md` (D-103). Page type: `category`. Its data file's `page` and
`listing` hold what the check reads.

### The data it reads

Only the listing tables, through `afoideli_listing_list()`, `afoideli_listing_subs()`, `afoideli_listing_slice()`,
`afoideli_listing_all_choices()` and `afoideli_listing_choice_words()`, and the terms of the category and its looks.
No request reads a record. The record fields the mapping reads at import are the data file's `listing.reads`; the
check holds them against the mapping and the record schemas.

### The first HTML, and what comes later

| In the first HTML | Fetched when asked |
| --- | --- |
| The page's head tags and structured data | |
| The line of looks, the tabs and per-list totals in the markup, the shortcut of each group the page offers | |
| The first 24 collections and the first 24 products, each with its picture, words and link | The next 24 of a list, when «Περισσότερα» needs them |
| A plain link to the next page of each list | |
| The closed sheet, with each offered group's heading and no choice | A group's choices, 200 at a time, when the group is opened or searched |
| | The cards, counts and remaining choices of a selection |
| | The photograph of a chosen colour: in the cards of the answer, never as a list in the page |

### When data is missing

| Missing | The page |
| --- | --- |
| A record's card picture | The dot-grid frame with «Εικόνα σε αναμονή»; the card stands after the pictured ones |
| A summary, a type, a size, a thickness | The line is left out; nothing is written in its place |
| Colours, surfaces and sizes | No facts on the card; the card shows until a colour, a surface or a size is chosen |
| A finish's own photograph, with a colour chosen | The first photograph of the colour the record holds; none: «Εικόνα σε αναμονή» |
| A translation | The Greek the record holds; none is made up |
| A group with fewer than two values on a page | The group is not offered |
| A look with no collection | No link, and its address is Not found |
| The listing tables (never built, or built by another version of the mapping) | The family does not answer: the pack's page or Not found, as before the family existed. `wp afd verify` fails |
| A request that fails | «Η φόρτωση δεν ολοκληρώθηκε. Δοκιμάστε ξανά.», and the cards stay |

### Caches

A page and an answer of the route are the same for every visitor. They are stale when a build of the family is
published: after an import or a retirement that changed a tile record, a brand, a page's publication, or the mapping.
The import then empties the caches (`docs/runbook.md`, "The listing tables"). The saved list never reaches the server.

### Pictures (D-121)

Every picture of the store is printed with `srcset` (its widths of `inc/pictures.json` and itself) and the `sizes` of
its slot, by the base's `afoideli_family_srcset_attrs()`; `src`, `width`, `height`, `alt`, the frames and the crops are
as before. The first picture loads at once (`fetchpriority="high"`, its `sizes` without `auto`); every other is lazy,
its `sizes` led by `auto`. A swatch named by its path alone, whose width the record does not give, asks for the widths
every picture has (320 and 640) and the picture itself. The `sizes` below are written in `afoideli_tiles_sizes()` (`inc/tile-category.php`); the widths drawn were
measured in Chrome at 390, 768 and 1440 px on `/categories/tiles/` on 18 December 2026 (a sweep from 320 to 1920 px holds every
`sizes` within 2% under and 2% over what is drawn, but a fixed small size, which is a ceiling).

| Slot | Drawn at 390 / 768 / 1440 px | `sizes` |
| --- | --- | --- |
| A collection's or a product's card, at the columns the page opens with; the head's preload | 171 / 233 / 255 | `(max-width: 599px) calc(50vw - 23px), (max-width: 1050px) calc(30.9vw - 5px), (max-width: 1319px) calc(22.4vw + 1px), (max-width: 1550px) calc(18.4vw - 10px), 275px` |

A card made larger by the visitor's choice of fewer columns is lazy, so a browser that knows its laid-out width (`sizes="auto"`) asks for that. The cards the listing route sends later are printed by the same card view. The colour filter's samples, which the script draws from the route's choices, show the sample itself, as before (not covered: the route's choices carry no widths).

### Budgets and tests

The `category` budgets of `config/budgets.json`, with no exception. Measured on 15 December 2026 on a local WordPress
with no page cache: `docs/perf/2026-12-15-tile-category.md`.

| Test | Holds |
| --- | --- |
| `tests/php/tile-category.test.php` | The mapping on small records: a card's values, rows that keep a colour with its own size, the fallbacks, the order |
| `tests/wp/suites/tile-category.mjs` | On a WordPress: a new maker, collection and product; a changed finish and picture; a moved collection; a retirement; 400 finishes; a record without a picture; every list crawled by its plain links; the head tags; the budgets that need no browser |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- tile-category --decision=D-NNN --note="what changed"`. The data file keeps the history.
