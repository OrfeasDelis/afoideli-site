# Tiles category page

## Rooms first (D-221)

**This section holds over every section below where they differ.**

| Order | Section | What it shows |
| --- | --- | --- |
| 1 | Opener | One wide photograph under the transparent header, the `h1`, the collection and its maker, a count, previous and next. The whole photograph links to the collection |
| 2 | Browse (`#browse`) | The looks on one line; «Φίλτρα»; «Χώροι» / «Υφές» |
| 3 | Filters | Inline, in place: maker, colour, surface, size, applied together; the applied choices with a way to remove each, and all |
| 4 | Collections | 24 at a time, two columns on a phone; the photograph or, in «Υφές», the collection's real swatches as bands, each a link to `?col=<id>`. No plus |
| 5 | The next page, the makers, the band | As before |

- **The deck.** The import keeps, for each list of the page, light entries of its eligible collections: id, path, maker, name, alternative text in the language, position and size. A collection is eligible with a hero photograph of a room whose rights are cleared and at least 1,200 px wide in landscape.
  The server prints a bounded pool of entries as JSON, chosen by the day so that the page stays cacheable, and the first as a plain linked photograph. The script draws up to four different collections before the first photograph shows, leaves out the last visit's opener where another exists (`localStorage`), and loads only the first.
- **Going back** restores the same deck, slide, filters, view and place (`history.state`). A filter, a language or the view never draws again. On a look's page the deck is that look's. One entry: no controls. None: heading and list.
- **`?view=materials`** is the one new word of the address, kept with the filters, the looks, the pages and the language; it is never canonical nor in a sitemap. The looks keep their own addresses, `/categories/tiles/<look>`, and `q`, `maker`, `colour`, `surface`, `size`, `choose`, `find`, `offset` answer as before.
- **The mapping is version 5:** the card gains `hero` and `bands` (at most 10 swatches: id, name, picture). No record is read by a request.

## Compacting (D-211)

The page lists **collections only**. A tile product is part of its collection and is shown on that page: it has no tab,
no list, no card, no board button and no result of its own here. Its name and its article codes are search keys of the
collection. The former addresses `/categories/tiles/products`, `/categories/tiles/<look>/products` and their later pages
answer 301 to the collections; `?view=products` is ignored. The products' own pages stay.

The filters offer **general families**, not each maker's words: Brand; Colour (white, beige, brown, grey, black, red,
pink, terracotta, yellow, green, blue, purple, wood), each with a dot; Surface (matte, glossy, satin, textured,
anti-slip); Size (up to 20 cm, 20 to 60, 60 to 120, planks, over 120). A colour's family is measured on the maker's own
sample, else read from its name; a value no family holds is left out of the filter. An exact code still names the
maker's own colour, surface and size.

This update governs where v2 (D-185) and the sections below differ.

## v2 (D-185): the redesign of pull request #114

The owner merged GPT's v2 design of this family, pull request #114 (reviewed head `ff4e84f`), on 20 December 2026 and
asked for it to be built in the same WordPress family, on the shared listing system (D-185). **This section holds over
every section below where they differ**; what it does not change stays as written there. The approved design is
`docs/design/proposals/tile-category/`; its notes' "Sections, in reading order" is the section table of v2, and their
"Rules this changes" the list of what changes here. The proposal's Node reviewer (`review.js`) was its server for the
review only: the rules it applies are built in `inc/tile-category.php` on the listing tables, never by scanning records.

**Data: no new field** ("Needs a field: None"). Part 1 of the lock, what to collect, is unchanged. Three things the
cards did not carry are now derived at import by the mapping (`inc/listing/families/tile-category.php`, version 3),
from fields it already reads: each card's printed article codes with the row each belongs to (colour id, surface id and
words, size, thickness, the finish's photograph), the finish whose picture is a product's card picture, and the maker's
profile path. The counts of the scope (collections, products, makers) and of each look come from the listing tables.

### Layout and information, v2

| Order | Section | v2 |
| --- | --- | --- |
| 1 | Trail | Home › Tiles › the look, one line; on a phone it stops at Tiles visually (the look is in the heading). «Όλες οι όψεις» / "All looks" sits at its right, with script, only while the line of looks overflows |
| 2 | Heading and scope | One `h1`: «Πλακάκια», and the look's full name in a `span`. Then a paragraph for screen readers only, in the first HTML, with the unfiltered scope: «N συλλογές και N προϊόντα από N εργοστάσια.» (one maker: «1 εργοστάσιο»). No visible count sentence, no jump to the makers. On All, a hidden sentence describes the two views |
| 3 | Name or code | A GET search form right under the heading: «Όνομα ή κωδικός», `q`, submit arrow and Enter, keeping the page's other choices. An exact article code takes precedence over a name (D-185, 3) |
| 4 | Looks | «Όλα» and each look holding a collection in the language, in the taxonomy's order, each a plain link to its Feel address with «, N συλλογές» for screen readers; the current one medium weight with a fine underline and `aria-current="page"`. One line of text names, no picture; it swipes on a phone, and «Όλες οι όψεις» unfolds the same links in place (two columns at 390 px); Escape folds it; arrows, Home and End move along it. A look link starts on Collections |
| 5 | Views and tools | «Συλλογές» and «Προϊόντα» links that the script makes tabs (no Products where the scope has none, Bricklane); a shortcut link for each offered group (Εργοστάσιο, Χρώμα, Επιφάνεια, Διάσταση) from 1,051 px, and «Φίλτρα (N)» on every width; the density buttons with script. The bar returns on upward scroll |
| 6 | Inline chooser | `?choose=<group>#filters`: one section in the flow before the lists (no drawer, scrim or full-screen dialog): `h2` «Φίλτρα», the group links, a GET option search (`find`, not for makers), a fieldset of checkboxes, 48 at a time with «Προηγούμενες» / «Επόμενες επιλογές», a count of the distinct cards each choice keeps (both lists), a colour's sample, «Καθαρισμός», the live totals and «Εμφάνιση». Ticks survive option search and paging. With script it opens in place, Escape closes it and focus returns |
| 7 | Applied choices | With a query or a choice: «N συλλογές · N προϊόντα», a removable link for each, «Καθαρισμός» |
| 8 | Collections | Room photograph (`media.card`), the maker as a link to its profile (no underline), the `h3` name linked to the collection, the summary on a card at least 360 px wide. **No colour, size or product count line.** An exact code adds the matched row («Sabbia · Grana · 60x120 cm · 781549») and links to `?col=&sur=&cod=#sizes`. No Save plus |
| 9 | Products | Picture, «Maker · Collection», the `h3` name linked to the sheet, type · size · thickness, the Save plus on the picture and «Προσθήκη σε πίνακα» where the picture is a finish's own photograph. One colour or an exact code shows that finish's photograph and, with one article, `?cod=#sheet` |
| 10 | End of each list | 24 cards per list; a plain link to the next page (`…/page/<n>/`, `…/products/page/<n>/`) keeping the choices, and «24 από 148» where the list is longer than one page. With script it adds the next 24 in place |
| 11 | Empty result | «Δεν βρέθηκαν αποτελέσματα για αυτές τις επιλογές.» with a link to the other list where it has results, else «Καθαρισμός» |
| 12 | Makers | `h2` «Εργοστάσια»: the makers of the scope, by name, each a link to its profile, no underline |
| 13 | Assistance band | The shared band, unchanged |
| 14 | Board chooser | A native dialog after the band, `h2` «Προσθήκη σε πίνακα», the piece's picture and words, Board A and Board B, the result, a link to Moodboards; asks the selection route (D-160) what it places |

### Grid and density, v2

Two columns below 761 px, three from 761 to 1,050 and four from 1,051, even on a sparse look. With script, «Μεγαλύτερες
κάρτες» and «Μικρότερες κάρτες» set one to two columns on a phone and two to seven elsewhere as the width allows, per
view and width group, for the tab session. Room photographs 4:5 (square below 761 px); products square with the 8%
inset unless `imageMode` is `context`.

### Heading outline, v2

`h1` «Πλακάκια» [look]; `h2` «Φίλτρα» (only in a requested chooser); `h2` «Συλλογές» (visually hidden once the tabs are
enhanced), an `h3` per card; `h2` «Προϊόντα», an `h3` per card (not where the scope has none; a later page holds only
its own list); `h2` «Εργοστάσια»; `h2` the band's title; `h2` «Προσθήκη σε πίνακα» inside the closed dialog.

### Addresses, v2

| Address | Answers |
| --- | --- |
| `/categories/tiles/[<look>/]` | The scope; `?q=`, `?maker=`, `?colour=`, `?surface=`, `?size=` (repeatable, a choice's own words), `?view=products`, `?choose=<group>[&find=&offset=]` |
| `…/page/<n>/`, `…/products/page/<n>/` | That page of one list, with the same query; past the end of the filtered list, Not found |
| Canonical | The path alone: no query, no fragment (the sitemap lists no query) |
| Unknown words or a group the scope does not offer | Ignored, as a choice that is not there |

### Labels added in v2

«Όνομα ή κωδικός» / "Name or code"; «Αναζήτηση» / "Search"; the scope sentence («από N εργοστάσια» / "from N
brands"); the views' description; «Προηγούμενες» / "Previous", «Επόμενες επιλογές» / "More options"; «Εργοστάσια» /
"Brands"; «Προσθήκη σε πίνακα» / "Add to board", «Πίνακας Α» / "Board A", «Πίνακας Β» / "Board B", the added and full
messages; «Αφαίρεση» / "Remove". The rest are the labels below.

### Data, loading and budgets, v2

| Item | Entry |
| --- | --- |
| Page type | `category`; the budgets of `config/budgets.json`, no exception |
| Reads | The listing tables only (a choice's words resolved to its id by the choices table; the maker directory from the scope's choices) |
| First HTML | The head, trail, heading, the hidden scope sentence, the query form, every look link, the views and the tools, the requested chooser (48 choices at most), the applied choices, 24 cards of each list (one list on a later page), a plain link to the next page of each, the makers, the band and the closed board dialog |
| On demand | The same addresses, fetched by the script: a chooser, its totals, the next page of a list; the Moodboards selection route when a visitor opens Add to board |
| Missing data | As below ("Absent" rows), and the notes' table: an unknown value is never matched; a code never guessed |
| Caches stale when | A build of the family is published |
| Tests | `tests/php/tile-category.test.php`, `tests/wp/suites/tile-category.mjs`, `tests/browser/tile-category.mjs` |

### Tests that stand for the family, v2

`tests/wp/suites/tile-category.mjs`: on Greek and English All and on every populated look: one `h1`, the hidden scope
sentence with the counts the records give, the query form after the heading, every look link in the taxonomy's order
with its count, the views, no visible count line on a collection card, the maker links, the directory, the canonical
without a query; Terracotta → Florim → Mattone gives one collection and five pieces; 781549 gives the SensiTerre format
row and its link; 787177 gives Onda 5 in Mattone with `?cod=787177#sheet`; BL001 keeps both links; 128206 in both
lists; Bricklane without Products; Wallpaper Not found; a chooser with 48 choices at most; every list crawled by its
plain links, each record once; the budgets. `tests/browser/tile-category.mjs`: the looks line, keyboard and Escape, the
chooser in place, a failed request and retry, Save and Add to board with the selected article, density and reduced
motion, at 390 and 1440 px.

### Decided by the build, for the owner

Where the proposal left a point open, or its review server did something the notes do not ask, the build chose as
follows; each is his to change.

1. **The order of a chooser's choices** keeps D-094 (the values more collections hold first, then by name). The
   proposal's reviewer listed them by name (its `filters-en.jpg`); its notes do not name this as a rule it changes.
2. **A product card's size** keeps the record's own words («30x30», «5,7x23,2»), as v1 did (D-123: original article
   data); the reviewer printed its normalised index words («30x30 cm»).
3. **A failed request** shows the notes' sentence with a link «Ξανά» / "Retry", which repeats the same request with
   script and reloads the address without it.
4. **The board dialog** asks the Moodboards selection route (D-160) with the shown finish (`?fin=`) or the article
   (`?cod=`), as the tile collection does (D-180); until it answers it says the Moodboards words' «Φόρτωση…», then whether
   the piece goes as an exact article or a visual reference, and only then shows Board A and Board B. The result is the
   proposal's «Προστέθηκε στον πίνακα B.» / «Ο πίνακας είναι γεμάτος.».
5. **Words the page does not hold** in an address (a colour no card has, a group not offered) are ignored, never
   matched; a choice's words are compared as the lists compare them (case and spaces aside).
6. **An address that names its view** (`?view=products`, `#products`) becomes the tab session's view (D-124).
7. **«Φίλτρα» keeps a 44 px target** below 371 px, where the proposal's sheet hides its icon.
8. **The colour samples** in a chooser are the 320 px width of the swatch (as the reviewer's), with no `srcset`.
9. **The listing route** (`/wp-json/afd/v1/listing/tile-category`) keeps answering the family's cards for JSON
   clients; the page's own script no longer uses it, so `assets/js/catalogue-listing.js` is not loaded here.
10. **The title, the description and the band** are unchanged from v1 (D-097, D-064).

### Differences from the proposal, as built

Compared at 390 and 1,440 px in both languages with the proposal's eight screenshots (pull request #115 has them side
by side): the layout, the type, the looks line, the cards, the chooser and the directory match. Differences: the
chooser's order (1, above); the product line's sizes (2); the proposal's catalogue counts were made from this
branch's records by its reviewer and agree with the WordPress counts (148 collections, 357 products, 6 makers, 11
looks); its first six collections are the rule's (D-096), as v1.

## Product choices (D-125)

Use plain «Συλλογές» / “Collections” and «Προϊόντα» / “Products” tabs without totals. Retain the counts
needed for filters and paging. The whole collection card opens the range. Only product cards have «+».

## Catalogue update (D-124)

Use the collections and products tabs for room photography and individual materials. Recall the current tab on a
fresh category visit in the same session. Reflect active choices in the address, restore them on return and
offer only meaningful refinements. Keep the chosen tile compatible across finish and format.

The shared rules in `FRAME.md` and this update govern differences with earlier versions.

## Visibility update (D-123)

Offer colour, size and surface beside the full filters. Show the applied count and removable choices and return
the toolbar on upward phone scroll. Group equivalent centimetre formats only in the size index. Preserve axis
order, decimal precision, tolerances, other units, ambiguous multi-size text and the relationships between
colour, size and surface. Keep original article data on product pages.

The shared rules in `FRAME.md` and this update take precedence over earlier layout descriptions.

The page specification of the tiles category family, step 2 of `docs/page-workflow.md`. Written on 15 December 2026
from the approved proposal, GPT's, in `docs/design/proposals/tile-category/` (pull request #37), on the form of
`docs/design/PAGE_SPEC_TEMPLATE.md` and in the order of `TAP_CATEGORY.md`. One template draws the tiles category,
`/categories/tiles/`, and one page for each look of the category that holds a collection, `/categories/tiles/<look>/`,
in Greek and in English, from the records of the collections and products whose category is `tiles`.

Where this document and the proposal's pages disagree, this document says why. Where it says "pending", the owner has
not decided, and the build does what is written here until he does.

## Identity and status

| Item | Entry |
| --- | --- |
| Page family and visitor task | The tiles category: start from a look (stone, wood, fired clay…) or from the whole range, compare rooms (collections) or single pieces (products), narrow them by maker, colour, surface, size or a name, and open either page or save a specific product |
| Routes and languages | `/categories/tiles/` and `/en/categories/tiles/`; `/categories/tiles/<look>/` and `/en/categories/tiles/<look>/` for each look of `content/taxonomy/categories.json` that holds a published collection in that language. Today 11 looks of 12: Wallpaper holds none |
| Primary action | Open a card (its name is its link). Only product cards have «+» to save a choice |
| Pilot | The category, with Florim SensiTerre as the example collection (the tile collection's and the tile product sheet's pilot); the proposal's walk is Terracotta → Florim → Mattone |
| Design status | Approved: pull request #37 merged by the owner on 15 December 2026 at 16:46 Athens time, merge commit `461b05b` |
| Data status | One schema change: a sub-category of the taxonomy may carry `short`, its name in the line of looks (D-095). Every other piece the page shows exists in the records or is derived from them (the field map, below) |
| Implementation status | Built on 15 December 2026, on the branch `tile-category-build` (D-093 to D-098): `inc/tile-category.php`, `views/tile-category.php`, `assets/css/tile-category.css`, `assets/js/tile-category.js`; the importer writes `_afd_short` (plugin 0.4.0). Approved: pull request #38 merged by the owner on 15 December 2026 at 20:22 Athens time, merge commit `7f2347b` (D-099). Locked: `docs/locks/tile-category.md` |
| Loading | From 15 December 2026 the page reads the shared listing system (D-103, D-104, D-105): a bounded first HTML, the rest by plain links and on demand. "Data, loading and budgets", below |
| Last reviewed | 15 December 2026, for the performance upgrade (D-105) and the lock's second version |

### Decided by the owner

- **The build, as built (D-099).** He merged pull request #38 on 15 December 2026 at 20:22 Athens time, then wrote
  "ok done". His merge approves the page as built. The points below that he did not answer in words stay his to
  change, the opening six collections among them.
- **GPT's design (D-092).** He chose "GPT designs, I build", and the tiles category page first; he merged the proposal,
  #37, on 15 December 2026 at 16:46.
- **The build.** "Build the approved `tile-category` design from PR #37 into the WordPress theme. […] Implement it
  dynamically for all current and future tile collections and subcategories, in Greek and English." (15 December
  2026, D-093.)
- **Product data is edited only in the repository (D-021).** Nothing on this page is filled in WordPress Admin.
- **Head tags and structured data are built with the template (D-024)**, and the search rules are part of the design
  method (D-025).
- **Empty sub-categories are hidden** (the standing decisions of 2026-11-22): a look with no collection has no link
  and no page.

### Built as the proposal draws them, and listed for the owner

The proposal's questions (its part 7) were not answered in words. Built as drawn:

1. **Collections is the view the page opens on.**
2. **One line of look names**, short ones (D-095), with a chevron where they do not fit.
3. **The four filters and the name field** in one sheet; on a wide screen, a shortcut to each group beside
   «Φίλτρα».
4. **Card size** by grid buttons, kept for the tab session by view and width group.

### Not decided, and what the build does meanwhile

- **The opening six collections** (the notes' question "Keep the first six collections in this order, with one from
  each maker?"). They were "an editorial choice for this review" and no record holds them. The build mixes the makers
  by rule (D-096, "Order" below). The owner gets them by giving those six records `order` 1 to 6: a catalogue change,
  not made here.
- **The two sentences of the assistance band**: the proposal wrote them («Δείτε τα πλακάκια από κοντά» …) for the
  site settings' placeholders, `assist.title` and `.body`. The build prints the settings as the pack holds them,
  «[PLACEHOLDER] …» at the review stage, as the taps category does (D-064).
- **A surface stated only in a sentence.** Provenza Parentesi's key fact «Finish» reads «με επικάλυψη από ματ υάλωμα,
  σε τέσσερις χρωματικές εκδοχές…»; the proposal took «Ματ υάλωμα» from it by hand. The build takes no choice from a
  sentence, so the card stays out when a surface is chosen, never shown on a guess. A short `group` on its finishes
  would give it one.

### What the proposal replaced

| Today's page (the pack) | The approved page |
| --- | --- |
| `/categories/tiles/` and `/categories/tiles/terracotta/` only, with one collection, SensiTerre, and its products | Every tile collection and product the records hold, 148 and 357 after D-125, and a page for every look that holds a collection |
| The pack's sort and filter bar | Two views, card size, and one sheet of filters: maker, colour, surface, size and a name |
| No structured data | Built with the template (D-024, D-097) |
| A look's address that is not in the pack: WordPress's bare archive of the term | Its page, or Not found where the look holds no collection |

## Layout and information

The sections in reading order. "Record" paths are of the collection or product record named. "Absent" says what
happens when a piece is missing. The phone layout is the proposal's at 390 px; the wide layout from 1051 px.

### 1. Breadcrumb

| | |
| --- | --- |
| Shows | Αρχική › Πλακάκια, and on a look's page Αρχική › Πλακάκια › Όψη terracotta |
| Reads | The category's term and the look's term in the page's language (the importer's, from `content/taxonomy/categories.json`) |
| Absent | Without the category's term in a language, the family does not answer and the pack's page stays |

### 2. Identity and card size (`tiles-head`)

| | |
| --- | --- |
| Shows | `h1` «Πλακάκια»; on a look's page the look's full name in a `span` beside it (under it on a phone): «Όψη terracotta». Beside the heading two grid buttons (with script): fewer, larger cards and more, smaller ones, one column a step; the status announces «Στήλες: N» |
| Columns | Two below 600 px, three from 600, four from 1051, five from 1320. A view with fewer cards starts with as many, never fewer than four from 600 px (Terracotta: four). On a phone the grid ranges from one column to three (two on the narrowest). Wider screens allow two columns to as many as fit at 176 px each, up to seven. A button is disabled at its bound. The choice is kept in `sessionStorage` for the tab session, by view and width group, so it follows a look link or the other language; without storage it holds on the page |
| Absent | Without script: the default grid, no buttons |

### 3. Looks (`tiles-index`)

| | |
| --- | --- |
| Shows | «Όλα» and each look that holds a published collection in the language, in the taxonomy's order, each a link to its page, the current one underlined (`aria-current`). Names are the taxonomy's `short` (Πέτρα, Μάρμαρο, Terracotta, Ξύλο, Τσιμέντο, Μέταλλο, Terrazzo, Διακοσμητικά, Μοτίβα, Καλλιτεχνικά, Bricklane), else its label (D-095) |
| Membership | A look's page holds the collections whose `sub` is the look and the products of those collections (the proposal's). The 65 collections with no `sub` are on All only |
| Narrow | Where the names do not fit on one line, the line shows the whole names that fit, All and the current look always among them, and a chevron (`aria-expanded`) reveals every link; Escape folds it. Measured today: the Greek line needs it at 1051 px and not at 1250, the English one at 980 and not at 1050 |
| Absent | A look without a collection: no link, and its address is Not found (D-093). Without script the links wrap |

### 4. Views and filters (with script only)

| | |
| --- | --- |
| Shows | Two tabs, «Συλλογές» and «Προϊόντα»; arrows, Home and End move between them. On a wide screen a shortcut for each offered group (Εργοστάσιο, Χρώμα, Επιφάνεια, Διάσταση) and «Φίλτρα»; on a phone «Φίλτρα» alone. Each opens the sheet, a shortcut at its own group. Chosen filters stand as chips under the tabs, each removing itself (`aria-label` «Αφαίρεση …»), with «Καθαρισμός». Switching views keeps the filters and the number shown in each list |
| The sheet | A `dialog`: «Συλλογή ή προϊόν» (text, placeholder «π.χ. <the first collection's name>»), then the four groups, each folding, each with a field «Αναζήτηση στις επιλογές» but the makers', each a list of checkboxes, fetched when the group is opened and never in the first HTML (D-105). Its foot: «Συλλογές N · Προϊόντα N», «Καθαρισμός», «Εμφάνιση». Escape or «Κλείσιμο» closes it and returns focus. Enter in the name field closes it |
| Rules | "The filters", below |
| Results | No match in the view shown: «Δεν βρέθηκαν αποτελέσματα για αυτές τις επιλογές.», with a button to the other view («Προϊόντα 2») where it has matches |
| Absent | A group with fewer than two values on the page is not offered (`docs/rules/content.md`, "Filters"). No product on the page: no Products tab (Bricklane) |

### 5. Collections (`#collections`)

| | |
| --- | --- |
| Shows | `h2` «Συλλογές» (visually hidden once the script runs), then one card for each collection: picture, maker, `h3` name linked to `/collections/<slug>/`, the summary on a card at least 360 px wide, and two facts |
| Picture | `media.card`, 4:5 (square below 761 px), covering its frame at `media.card.position` where the record holds one. The first loaded at once with high priority and preloaded, the rest lazily |
| Facts | «N χρώματα»: the distinct base colours (`colours[].base`, else `name`). Then «N διαστάσεις», the distinct sizes of its format rows or, with no row, of its size key fact; else «N προϊόντα», its products on the page (the notes' fallback). Today Talco «1 χρώμα · 1 διάσταση», 3D Bars «7 χρώματα · 2 προϊόντα» |
| Paging | With script, at least eight, rounded up to whole rows (ten at five columns), then «Περισσότερες συλλογές» and «10 από 148» add as many, focus on the first added link. The first HTML holds 24; the rest arrive as «Περισσότερες συλλογές» asks. Without script the first 24 are in the page and a plain link under them, with the same words and «24 από 148», opens the next 24 at `…/page/2/` (D-105) |
| Absent | No picture: the dot-grid frame with «Εικόνα σε αναμονή» (none today). No summary: no line. No colour and no size (Kronos Crush): no facts; the card opens as any other |

### 6. Products (`#products`)

| | |
| --- | --- |
| Shows | `h2` «Προϊόντα» (visually hidden once the script runs), then one card for each product: picture, «+», «Maker · Collection», `h3` name linked to `/products/<slug>/`, and one line: type, sizes and thicknesses («Διακοσμητικό · 37x46 · 9 mm») |
| Picture | `media.card`, square, contained with the theme's inset unless `imageMode` is `context` (547 contained, Glam Luxe's 4 not). With one colour chosen, a product whose finishes have photographs of their own shows the finish's: "The finish shown", below |
| The line | The record's `type`; the distinct `format` of the format rows that hold a code of one of its finishes (every row where none does), joined «/»; their distinct thicknesses. With no row: its key fact «Nominal size», «Size» or «Sizes» and «Thickness», where short (40 characters at most). A measurement the record lacks stays off |
| Paging | With script, at least twelve, rounded up to whole rows, then «Περισσότερα προϊόντα» and «N από M». The first HTML holds 24. Without script a plain link opens the next 24 at `…/products/page/2/` (D-105) |
| Absent | No picture: the dot-grid frame with its words (21 today). No type: the line starts with the size |

### 7. Assistance band

| | |
| --- | --- |
| Shows | The band of the pack's listings: a title, a sentence and «Κλείστε ραντεβού» to the contact page |
| Reads | The site settings `assist.title`, `assist.body`, as the pack's own page `/categories/tiles` carries them (WordPress does not import `content/site/settings.json`, D-064) |
| Absent | At the production stage a line still «[PLACEHOLDER] …» is left out (`docs/rules/content.md`); the link stays |

## The filters

What a card holds for the filters is worked out on the server, from the records, as the notes' "How matching works"
describes (D-094). From D-105 it is worked out once, at import, by the family's mapping
(`inc/listing/families/tile-category.php` in the plugin) and kept in the listing tables; the page's script asks the
server for each selection and compares nothing itself, so a selection reaches every record of the page, loaded or not.
The rules of this section are unchanged.

| Group | A collection holds | A product holds |
| --- | --- | --- |
| Maker | Its `brand` | Its `brand` |
| Colour | Each base colour (`colours[].base`, else `name`), with the surface and the size of every format row whose `codes` name it; a colour no row names stands alone | Each finish (`finishes[]` that is not `separate`), by the rows whose `codes` hold it |
| Surface | The name of the `surfaces[]` entry each row of `formats` sits under; a surface with no row stands alone | The finish's `group`, else its key fact «Surface» or «Finish» |
| Size | Each row's `format`; with no row at all, each size of its key fact «Size» or «Sizes» | Each row's `format`; with no row, its key fact «Nominal size», «Size», «Sizes», «Dimensions» or «Real size», «Sizes» split into each size |

- **One group, one combination.** A card is shown when one of its groups holds every chosen group at once, and its
  maker is chosen or none is: Mattone and Matte Silk match only a product that has Mattone in Matte Silk. Two choices
  in one group widen it. A value the record does not state never matches a choice: the card stays out, never shown
  on a guess.
- **The name field** reads the card's name and maker, and on a product its collection's name. Case, accents,
  spaces and separators are ignored; «×» and «χ» read as «x».
- **The choices.** A surface is a choice when it is short (40 characters at most: a longer one is a sentence about the
  finish, «με επικάλυψη από ματ υάλωμα…», not a choice). Equivalent nominal centimetre dimensions share a choice (D-123).
  Keep a tolerance as printed (Parentesi). Two values that differ only in case or in the kind of
  space are one choice («60x120 cm» with either space; «Ceppo di Grè» however a maker capitalises it). In English a
  surface keeps the maker's spelling. In Greek it takes the record's own Greek, else the Greek the records give the
  same English elsewhere, else the English; there plain Matt and Matte are one choice, and Gloss and Glossy another,
  named by the records' own Greek («Ματ», «Γυαλιστερό») (the proposal's rule).
- **Order of a list**: the values held by more collections first, then by name in the language's collation, numbers
  by value. Makers by name.
- **What stays listed**: a choice is listed while some card would still match it with the other choices; a chosen
  one always. The field over a list narrows it by name.
- **A colour's sample**: beside a colour's name, the first documented swatch of that base (`colours[].swatch`, not an
  `unavailable` colour), where every range that still matches agrees on one; otherwise the name alone. Loaded as the
  list scrolls.
- **Today**: 6 makers, 1,006 colours, 47 surfaces in Greek and 49 in English, 348 sizes. The proposal listed 1,007,
  48, 50 and 351: the difference is the case and space variants made one.

### The finish shown

With one colour chosen, a product whose finishes have photographs (`finishes[].image`, 345 products today) shows the
first photograph of that colour that fits the chosen surface and size, and its alternative text becomes «name · colour
· surface». Where exactly one coded row fits, its link gains `?cod=<code>` (Onda 5 in Mattone: `?cod=787177`). Where
other finishes have photographs and this one has none, the frame shows «Εικόνα σε αναμονή». A product with one shared
picture or drawing keeps it. The saved list stores the picture and the link as they were when saved. From D-105 the
server works this out with the same rule and sends it in the card (`afoideli_tiles_dress()`); the page holds no list of
photographs.

## Order

Derived, no field (D-096): the notes, "Use any explicit record order in the build. No new ordering field is required."
The owner can have another order by giving records `order`.

- **Collections:** those with `order` first, by it; then one of each maker in turn, the makers by name and each maker's
  collections by name, so that the first rows mix every maker. A collection without a card picture goes last. A look's
  page keeps this order. Today All opens on Lunaris, Araldica, Block, DIN, Fornace Provenza, 3D Bars; Terracotta on
  SensiTerre, Fornace Provenza, Cottage, Roots.
- **Products, in groups:** one group for each collection, in the collections' order; inside a group the tile collection
  page's order (the largest group of a type first, then `order`, then the name).
- **Products, on the page:** one of each group in turn; a product without a card picture goes last. Filtering keeps
  this order.
- **Looks:** the taxonomy's order (`_afd_order`), set to the proposal's (D-095).

## Heading outline

The HTML as the server sends it, with no script run:

```
h1  Πλακάκια [Όψη terracotta]
  h2  Συλλογές / Collections
    h3  one per collection
  h2  Προϊόντα / Products            (not where the page has no product)
    h3  one per product
  h2  Φίλτρα / Filters                (the closed sheet)
  h2  the assistance band's title
```

With script, the two `h2` of the lists are visually hidden and the tabs name them. The proposal's review dialog, and its
`h2`, is not built (D-093).

## Labels

Interface words, the same in every state. From the proposal's pages and its table of wording, built as shown and
listed for the owner. Content (names, types, look names, sentences, alt texts) comes from the records and the taxonomy.

| Where | Greek | English |
| --- | --- | --- |
| Looks | Πλακάκια ανά όψη; Όλα (Όλα τα πλακάκια); Όλες οι όψεις | Tiles by look; All (All tiles); All looks |
| Card size | Μέγεθος καρτών; Μεγαλύτερες κάρτες / Μικρότερες κάρτες; Στήλες: N | Card size; Larger cards / Smaller cards; Columns: N |
| Views | Προβολή καταλόγου; Συλλογές / Προϊόντα / Φίλτρα | Catalogue view; Collections / Products / Filters |
| Filters | Συλλογή ή προϊόν / π.χ. %s / Αναζήτηση στις επιλογές | Collection or product / e.g. %s / Search options |
| Filters | Εργοστάσιο / Χρώμα / Επιφάνεια / Διάσταση | Brand / Colour / Surface / Size |
| Filters | Εμφάνιση / Καθαρισμός / Αφαίρεση / Κλείσιμο / Δεν βρέθηκαν επιλογές. | Show results / Clear all / Remove / Close / No options found. |
| Results | Δεν βρέθηκαν αποτελέσματα για αυτές τις επιλογές. | No results for this selection. |
| Paging | Περισσότερες συλλογές / Περισσότερα προϊόντα / N από M | More collections / More products / N of M |
| Facts | N χρώματα (1 χρώμα) / N διαστάσεις (1 διάσταση) / N προϊόντα (1 προϊόν) | N colours / N sizes / N products |
| Description | %1$s: %2$s των %3$s.; N συλλογές (1 συλλογή) | %1$s: %2$s by %3$s.; N collections |
| Pictures | Εικόνα σε αναμονή (the site's word) | Image pending |
| Save | Προσθήκη στη λίστα επιλογών (the site's word) | Add to shortlist |
| Title | Αφοί Δελή | Afoi Deli |

## Pictures and their alternative text

| Kind | Where | Alternative text | Source |
| --- | --- | --- | --- |
| Collection photograph | Collection cards | The record's `media.card.alt` (the room, the tiles, the colours) | Collection record |
| Product picture or drawing | Product cards | The product's `media.card.alt` | Product record |
| A finish's photograph | Product cards, one colour chosen | «name · colour · surface», the choices' own words | Product record and the page's lists |
| Colour sample | The colour list | Empty: the name beside it says it | Collection record |
| Missing picture | Any frame | The frame's words, «Εικόνα σε αναμονή», as text | Label |

## Fields that look alike

- **A look's label and its `short`.** The label («Όψη terracotta») names the page: its heading, title and trail. The
  `short` («Terracotta») is the look's word in the line of looks only.
- **A collection's colours and its bases.** SensiTerre lists textures as colours; the card counts distinct bases, so it
  agrees with the collection page (the notes).
- **A size in a format row and in a key fact.** A row's `format` is a size; a key fact «Size» or «Dimensions» may carry
  a tolerance. The size list preserves tolerances. On a card's line a key-fact size or thickness
  longer than 40 characters is left off.
- **A finish's `group` and the key fact «Finish».** The group names a surface; the key fact may describe a glaze in a
  sentence. The second is used only where the first is missing, and only when short.
- **`finishes[]` with `separate`.** An article sold separately is not a finish, and is not a colour of the product.

## Sparse records to test on

| Record | What it holds | What it tests |
| --- | --- | --- |
| Bricklane (Kronos Kore alone) | One collection, no product | No Products tab; four columns on a wide screen; the description with one maker; the head tags and structured data with one item |
| The preview's ten collections (D-098) | A site with ten tile collections of six makers and 40 products | The look line with the five looks they fill; a group with one value not offered (Stone: one maker, Concrete: size only); a look with no collection Not found |
| Kronos Crush | No colour and no size | A collection card with no facts and no filter evidence |
| Mutina Faces & Figures, WOW Design Potters | Sizes only in key facts; an edge piece whose finishes no row names | The size from the key facts; a group with a surface and no size |
| The 21 products without a card picture | No `media.card` | The dot-grid frame, placed last |

## Field map

Step 3 of `docs/page-workflow.md`. Each piece the page shows, with its outcome: **Exists**, **Derived**, **New, the
maker states it**, **New, editorial**, **Unknown**.

| Section | Piece | Outcome | Record path | Today |
| --- | --- | --- | --- | --- |
| Identity | Category and look names | Exists | `content/taxonomy/categories.json` `tiles.label`, `tiles.subs[].label`, as the importer's terms | Πλακάκια / Tiles; 12 looks |
| Looks | Short names | New, editorial; added (D-095) | `tiles.subs[].short`, the term meta `_afd_short` | 8 of 12 (the others' labels are short) |
| Looks | Membership | Exists | Collection `sub`; product `collection` | 83 collections in a look, 65 in none |
| Looks | Order | Exists | The order of `tiles.subs[]`, the term meta `_afd_order` | The proposal's (D-095) |
| Filters | Maker | Exists | `brand` → brand `name` | 6 |
| Filters | Colour | Exists | Collection `colours[].id`, `.name`, `.base`, `.swatch`, `.status`; product `finishes[].id`, `.name`, `.separate` | 1,006 |
| Filters | Surface | Exists | Collection `surfaces[].id`, `.name`, `formats.<surface>[]`; product `finishes[].group`, key facts «Surface», «Finish» | 47 / 49 |
| Filters | Size | Exists | `formats[].format` (a collection's by surface), `.codes`; key facts «Nominal size», «Size», «Sizes», «Dimensions», «Real size» | 348 |
| Collections | Card | Exists | `name`, `brand`, `slug`, `summary`, `media.card` (`src`, `width`, `height`, `alt`, `position`) | 148, every one with a picture |
| Collections | Two facts | Derived | Distinct bases; distinct sizes; the products on the page | 147 with facts |
| Collections | Order | Derived; New, editorial if the owner wants another | `order` | None today |
| Products | Card | Exists | `name`, `brand`, `collection`, `slug`, `type`, `media.card`, `imageMode` | 357 |
| Products | The line | Derived | `type`, `formats[].format`, `.thickness`, `.codes`; key facts «Nominal size», «Size», «Sizes», «Thickness» | 357 |
| Products | A finish's photograph | Exists | `finishes[].image`, `gallery[]`, `formats[].codes` | 345 products, 1,719 entries |
| Products | Order | Derived | `order`, `type`, `name` | None today |
| Band | Title, sentence | Exists (site settings, in the pack) | `content/site/settings.json` `assist` | «[PLACEHOLDER] …» |
| A surface stated only in a sentence | – | New, editorial (a short `group`); not added | Key fact «Finish» | Parentesi, off the surface filter |
| Prices, stock, availability, ratings | – | Never | – | Off the page |

## Data, loading and budgets

The family's declaration under `docs/rules/performance.md` (D-103); the lock's part 4 holds the same in the lock's
form.

| Item | Entry |
| --- | --- |
| Page type | `category`; the budgets of `config/budgets.json`, no exception |
| Reads | The listing tables only. The mapping reads, at import, the fields of the lock's `listing.reads` |
| First HTML | The head, the looks, the tabs and per-list totals in the markup, 24 cards of each list, a plain link to the rest of each list, the closed sheet without choices |
| On demand | The next 24 of a list; a selection's cards, counts and remaining choices; a group's choices, 200 at a time |
| Missing data | The lock's part 4, "When data is missing" |
| Caches stale when | A build of the family is published |
| Tests | `tests/php/tile-category.test.php`, `tests/wp/suites/tile-category.mjs` |

## Search and publication

From part 4 of the proposal's notes ("Publication handover") and `docs/design/SEO_MEDIA.md`. **Decided** means the owner
or a rule he approved says so; **pending** means it awaits him; the build does what is written meanwhile.

| Decision | Requirement for this family | State |
| --- | --- | --- |
| Page identity | One bilingual category, and a page for each populated look, for browsing several makers' tiles through Afoi Deli; Afoi Deli is the distributor, never the maker | Decided (`SEO_MEDIA.md`, proposal) |
| Title | `{Category} · Αφοί Δελή`; on a look `{Look} · {Category} · Αφοί Δελή`: «Πλακάκια · Αφοί Δελή», «Όψη terracotta · Πλακάκια · Αφοί Δελή», "Terracotta look · Tiles · Afoi Deli" | Built; pending the owner (D-097) |
| Description | The heading, the counts of the two views and the makers: «Πλακάκια: 148 συλλογές και 357 προϊόντα των Ceramica Sant'Agostino, Florim, Kronos, Mutina, Provenza και WOW Design.»; "Tiles · Bricklane: 1 collection by Kronos." | Built; pending the owner (D-097) |
| The one h1 and the headings | The outline above, in the HTML before any script | Built and verified |
| Facts in the HTML | Each card of a page, its name, maker, facts or line and link, in the HTML the server sends; every card of the category on some page of its list, reached by plain links (`…/page/<n>/`, `…/products/page/<n>/`); filtering and card size need the script (D-103, D-105) | Built and verified on 15 December 2026: every list crawled by its links without script, in both languages, each of 148 collections and 551 products once, none missing |
| A later page of a list | Its own canonical address and title («Πλακάκια · Συλλογές, σελίδα 2 · Αφοί Δελή»), the other language's same page where its list is as long, the structured data of the collections it shows; a page past the end Not found | Built and verified; the wording awaits the owner (D-105) |
| Canonical | The page's own address in its language, without a query | Built and verified |
| Other language | `hreflang` `el`, `en` and `x-default` (Greek), for the languages whose page holds a collection | Built and verified |
| Filters | Kept in the page, never in an address; nothing to index | Decided (proposal) |
| An empty look | No link; its address answers Not found in both languages, not WordPress's archive of the term | Built and verified (D-093) |
| Indexing | `noindex` while the site's stage is not production (the theme's stage); the records the page lists are the published posts of each language | Built and verified (`noindex, nofollow` in meta and `X-Robots-Tag`) |
| Sitemap | Both languages and every populated look, no query | Decided; built with the site's sitemap, later |
| Structured data | A `CollectionPage` (name, description, url, inLanguage, image) whose `mainEntity` is an `ItemList` of the page's collections, each by «Maker Name» and address, and a `BreadcrumbList` matching the trail. No `Product`, `Offer`, price, availability, rating or code. The products are not listed (D-066's rule) | Built; parsed and read against the page; no validator reached. Pending the owner (D-097) |
| Who prints the head tags | The theme, as for the tile collection (D-031) | Built |
| Social picture | `og:image`: the first collection's card, with its size and alt | Built |
| Pictures | Real `img` with `width`, `height` and alt; the first collection's photograph loaded at once, preloaded with high priority, every other lazily | Built and verified (678 `img` on All, none missing an attribute, one not lazy) |
| Links | Every look's page, every collection page, every product page | Built and verified |
| `llms.txt` | Not this family's | Decided: later, for the site |

**The questions the page answers**, from part 4 of the notes:

| Question | Answered by | Field | If the field is empty |
| --- | --- | --- | --- |
| Which tiles look like stone, wood, clay…? | The looks and their pages | `sub`, the taxonomy | The collection is on All only |
| Whose tiles does Afoi Deli offer? | The cards' makers and the maker filter | `brand` | – |
| Which ranges come in this colour, surface, size? | The filters and the collection cards | `colours`, `surfaces`, `formats` | The card stays out of that choice |
| Which piece, in which finish? | The product cards, their line and the finish shown | `type`, `formats`, `finishes` | Open the product |
| Can I order this exact combination? | The collection or product page, then the request | – | No availability claim on this page |
| Where can I see them? | The assistance band and the footer | Site settings, showroom records | The contact link stays |

## Verification and handoff

| Scenario | Expected | State |
| --- | --- | --- |
| Both languages, 390 and 1440 px, beside the proposal | Every difference listed | Done on the test site with all 148 collections and 551 products, the proposal's eight screenshots against the build's (`docs/STATE.md`, "The tiles category's differences from the proposal") |
| Every look, both languages | The proposal's counts | Verified: the twelve pages' collections and products as the notes' table; Wallpaper Not found |
| The cards beside the proposal's, decoded from both pages | The same evidence, lines and facts | Verified in both languages: filter evidence the same in effect on 698 of 699 cards (Parentesi's surface), product lines on 550 of 551 (Mutina's Figure adds its nominal size), collection facts on 148 of 148 |
| Widths | No sideways scroll | Verified at 320, 360, 390, 600, 760, 761, 980, 1050, 1051, 1250, 1320, 1440 and 1920 px, All in both languages, every look at 390 and 1440 |
| Products view, paging, card size, each filter, chips, clear | Counts as the records give them | Verified in Chrome: 35 steps (`docs/STATE.md`) |
| The finish shown | Onda 5 in Mattone | Verified: its photograph, `?cod=787177`, alt «Onda 5 · Mattone · Matte Silk» |
| Keyboard | Tabs by arrows; Escape closes the sheet and the look line; focus to the first added card | Verified. Not tried by a screen reader |
| Without script | The first 24 cards of each list and a plain link to the next; no control that needs script | Verified on 15 December 2026, with script off and with the family's scripts blocked: 48 cards, two links, page 2 opens; 24 pages crawled through 130 requests, 2,358 cards, each once, each card's HTML as on `main` |
| The same page as before | Order, lists of choices, evidence, samples, filters, pixels | Verified against `main` at `763fbe1`: 0 differences in 2,358 card placements; 1,440 random selections answered as `main`'s script did; 0 pixels differ on five pages at 390 and 1440 px (D-105) |
| More, typing, Back | More adds rows in place; fast typing ends on the last text; Back returns to the selection | Verified in Chrome: 25 checks (`docs/perf/2026-12-15-tile-category.md`) |
| A record that holds little | Bricklane; the preview's ten collections | Verified on the test site and on a second test site with only the preview's records |
| Head tags and structured data | As above, on All, Terracotta and Bricklane | Built; the JSON-LD parsed and read against the page. No validator could be reached |
| Every image | `width`, `height`, alt; only the first not lazy | Verified (678 on All) |
| Not seen | A real phone, Safari, Firefox, touch, a screen reader; the preview link; the English pages' links with Polylang Pro | Not run |
