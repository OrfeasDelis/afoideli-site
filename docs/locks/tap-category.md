# Lock: Taps category page

This family draws one page, the taps category, in Greek and in English: every collection and every product whose
category is `taps`, as cards with links to their own pages, with shortcuts by use, two views and filters. It was
designed on all six tap collections and the 31 tap products of no collection, with Fantini Nostromo as the pilot.

| Item | Entry |
| --- | --- |
| Pages | `/categories/taps/` and `/en/categories/taps/` |
| Records | None of its own (`records: null` in the data file, D-062): a category is an entry of `content/taxonomy/categories.json`, not a record. The page lists the collection records whose `category` is `taps` and the product records whose category, or their collection's, is `taps`: 6 collections and 256 products on 14 December 2026 (225 in collections, 31 Zucchetti products of none) |
| Pilot | Fantini Nostromo, among the six tap collections (`docs/design/proposals/tap-category/NOTES.md`) |
| Specification | `docs/design/pages/TAP_CATEGORY.md` |
| Approved | The design: GPT's proposal, pull request #20, merged by the owner on 14 December 2026; his words, "I need the product merge from the gpt suggestion for the single tile product, and the faucets from the gpt as well merged" (D-040). The build: pull request #25, merged by the owner on 14 December 2026 at 20:04 Athens time, merge commit `21e4a70`; he wrote nothing about the merge itself (D-068) |

**What rests on his merge, not on his words.** Pull request #25 left these points to him and said that the build does
what it describes until he says otherwise. He merged it without answering them, so his merge approved them as built.
None is decided in his words, and each stays his to change: by a new decision, then a new pin of this lock.

- The cards' facts (D-061): «N επιλογές» on every product; a collection's finish count only where its record states
  one as a key fact, else its designer; the collection's line is its `summary` whole.
- The order of the collections and the products, and the picture of each use (D-063): derived, no field.
- The assistance band (D-064): the site settings `assist.title` and `.body`, «[PLACEHOLDER] …» today.
- The title, the description and the structured data (D-066).
- The search field's reach (D-065): what the records hold, no Greek names added.
- This lock's shape, with no records of its own (D-062), below.
- The proposal's two questions: Collections is the view the page opens on; a typed code moves to Products.
- The build's choices in D-060: no in-page previews, the prefix `tcat`, a collection with no product on the page
  still shown, `media.card.position` in place of a rule that named a record.
- The preview's imports (D-067).

## Why the data file lists no fields

The lock check reads a lock's `records` as the records whose own page this family draws: one record type and its
categories, one layout for each pair (`docs/locks/README.md`, check 2). The taps category is not such a page. Its
collection cards and product cards are the records that the tap collection page and a tap product sheet draw, so a
lock of this family that claimed `collection` and `taps` would stand against the tap collection's lock. So the data
file has `records: null`, and the check then requires `fields`, `collect` and `publish.requires` to be empty. The
paths the page reads, what a collector must supply for it and what it does when a path is empty are written below in
words, and in the specification's field map. The check does not hold them: whether it should learn a listing's kind
of lock is the owner's question (D-068; `docs/STATE.md`, open questions).

## 1. What to collect

For every later tap collection and tap product. Nothing on this page is collected for it alone: it shows what the
collection and product records already hold. So a collector of a tap collection follows the tap collection's lock,
and of a tap product the product sheet's, once they exist; until then `scraping/README.md`. This part says which of
those fields this page reads, so that a record collected for its own page also gives a good card here.

### Facts

| The page shows | Record field | Where makers print it | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- |
| The category's name, the trail, the `h1` | `taps` in `content/taxonomy/categories.json`, as the importer's term in each language | – | The term in the language | Without the term in a language the family does not answer, and the pack's page stays |
| The makers in the opening sentence, with links | Collection and product `brand` → the brand's `name`, `slug` | The maker's name | Yes, by the record schema | A brand with no page in the language is named without a link. No record: no sentence |
| A collection card's name, maker, link | Collection `id`, `slug`, `name`, `brand` | The collection page's title | Yes, by the record schema | – |
| A collection card's line | Collection `summary.el`, `summary.en`, whole | The introduction | No | No line |
| A collection card's facts | The count of its products on the page; then its key fact «Finishes» as «N φινιρίσματα», else its key fact «Designer» (`keyFacts[].label.en`, `.value`) | «Design:», the catalogue's finish count | No | The count alone. A finish count is never read out of `colours` or a list (D-061) |
| A product card's reference | Product key fact «Code», else `name` | The code on the product page or the price list's code column (never a price) | Yes, `name` by the record schema | `name` |
| A product card's line | «Maker · Collection» from `brand` and `collection`, or the maker alone | – | – | The maker alone |
| A product card's type | Product `type.el`, `type.en` | The product page's heading or description | No | No line |
| A product card's facts | Key fact «Spout projection» as «Προβολή <value>»; the count of `finishes[]` as «N επιλογές» | The dimension drawing; the finish or option list | No | No fact; no list where both are missing |
| The shortcuts by use, and the use filter | Product `use[]`: `basin`, `shower`, `bath`, `bidet`, `kitchen` | The maker's family or the product's name («washbasin mixer») | No | The product shows in the full list only. A use no product names has no button |
| The maker and collection filters | `brand`, `collection` | – | – | A list only with two makers or two collections or more |
| The field «Κωδικός ή φινίρισμα» | Product `name`, key fact «Code», `finishes[].name` (both languages where the record holds them), `finishes[].note` (D-065) | The finish list and its codes | No | Not found by that text |
| The order | Collection and product `order` | – | No | Derived (D-063): collections by maker then name; products by reference in natural order, one of each group in turn |

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| Collection `media.card` | The collection's fittings, a room or a studio photograph | The collection card, 4:5, cover, at `media.card.position` where the record holds one, else centred. The first collection's is the page's social picture and the one picture loaded at once | Not settled (below) | 1 | The record's `media.card.alt`, both languages: the fixture, the setting, the finish |
| Product `media.card` | The product alone, or its dimension drawing where the maker publishes no photograph | The product card, square; contained on the card ground with an 8% inset unless `imageMode` is `context`, then cover | Not settled (below) | 1 | The record's `media.card.alt`: reference, type, finish; «διαστασιολογημένο σχέδιο» for a drawing |
| The same product picture, as a use's shortcut | – | Square, contained | – | – | Empty: the word beside it names the button |

**Smallest side worth collecting.** Not settled, as for the tile collection (open question 16 of `docs/STATE.md`). The
page draws a collection picture at most a third of the 1,560 px page in a 4:5 frame, and a product picture at most a
quarter of it, square; the digest writes every picture at most 1,600 px on its longest side (`scripts/lib/digest/media.ts`).

### Documents

None. The page offers no file: a collection's or a product's documents are on its own page.

### Never collected

Prices, stock, delivery times, discounts and ratings; a maker's own filters; anything the page has no place for. For
this family also:

- A representative product for each use, an approved short line for each collection, and an order chosen by hand:
  the proposal's notes ask for fields for them, and the owner has not decided (the specification, "Not decided").
- The distinction between a finish, a decoration and a handle: the makers state it in some lists, no field holds it,
  so the card counts «επιλογές» (D-061).
- Greek names for options a record names in English only: not added for the search field (D-065).

## 2. How the page is laid out

One template draws the page. Its files, in the data file's `layout.files`:

- `web/wp-content/themes/afoideli/inc/tap-category.php`: the route through the filter `afoideli_family_route`, the
  records of the category, the page's model, the head and the structured data;
- `web/wp-content/themes/afoideli/views/tap-category.php`: the page's main element, the proposal's markup;
- `web/wp-content/themes/afoideli/assets/css/tap-category.css`: its sheet;
- `web/wp-content/themes/afoideli/assets/js/tap-category.js`: its script, which reads only the page's HTML.

They call the tile collection's small readers (`afoideli_tc_text()`, `afoideli_tc_media()`, `afoideli_tc_nbsp()`,
`afoideli_tc_posts()`) and do not copy them: a change to those under the tile collection's lock reaches this page too.
The filter's lines in `inc/router.php` are shared with other families and are not this lock's. A new tap collection or
product never brings a layout, a style or a script of its own: it appears on this page when it is imported.

### Sections

Phone: the proposal's layout at 390 px. Wide screen: from 1,051 px.

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |
| 1 | Breadcrumb: Αρχική › Μπαταρίες | Always | – | One line | One line |
| 2 | Identity: the one `h1`, the sentence naming the makers | Always | No record: no sentence, the heading stays | Above the shortcuts | Beside the shortcuts, two equal columns from 761 px |
| 3 | Shortcuts by use (with script) | Some product names a use | No use: no row. A use with no picture: its frame without one | One row of four (a fifth use, `kitchen`, starts a second row) | Right-aligned, at most 38 rem wide |
| 4 | Views and filters (with script): «Συλλογές N», «Προϊόντα N», «Φίλτρα», the chips | Always with script | The maker list with one maker, the collection list with one collection | The filters open in place, one column; makers two across | Two columns from 761 px; one row of four from 1,051 px |
| 5 | Collections (`#collections`) | Always; the view the page opens on | A collection with no product on the page still shows before any filter (D-060) | Two cards across, the line hidden; an odd last card across the width | Three across |
| 6 | Products (`#products`) | Always; behind its tab with script | – | Two cards across | Three from 1,024 px, four from 1,051 px |
| 7 | Assistance band | Always | At the production stage a line still «[PLACEHOLDER] …» is left out; the link stays | Under the lists | Under the lists |

With script, the two `h2` of the lists are hidden from sight and the tabs name them; twelve products show, then
«Περισσότερα προϊόντα» and «12 από 256» add twelve at a time. Without script the page reads in full: every collection
and product card and link is in the HTML, and no control that needs the script shows.

### Frames and grids

| Element | Frame or grid | Token or rule of `docs/rules/design.md` |
| --- | --- | --- |
| Identity | One column; two equal columns from 761 px | `gap`, `layout-max-width` (1,560 px) |
| Use shortcut | Square, contained; four across | `aspect-*` 1:1, `size-touch` |
| Collection card | 4:5, cover | `aspect-collection-card`; the theme's `ad-grid--collections` |
| Product card | Square, contained with an 8% inset (`imageMode` `isolated`) | `aspect-*` 1:1 for model cards; the theme's `ad-grid--models` |
| Tabs, filters, chips, «Καθαρισμός» | Rows at least 44 px high | `size-touch` |
| Missing picture | The dot-grid frame with «Εικόνα σε αναμονή» | The site's placeholder |

### What may differ between two states of the page

The page is one, but what it shows follows the records it lists. Only a field of the records decides a difference.

| Difference | Decided by | Values |
| --- | --- | --- |
| The makers in the sentence, the maker filter | The `brand` of the records listed | One maker: named, no maker list. Two or more: named, and the list |
| The collection filter | The collections listed | One: no list. Two or more: the list |
| The shortcuts | Product `use[]` | One button per use named, in the order basin, shower, bath, bidet, kitchen |
| A collection's second fact | Its key facts «Finishes», «Designer» | «N φινιρίσματα», the designer, or none |
| A product's heading | Its key fact «Code» | The code, or `name` |
| A product's facts | Its key fact «Spout projection», `finishes[]` | «Προβολή …», «N επιλογές», both, or none |
| A picture's framing | `media.card.position`; a product's `imageMode` | The position, or centred; contained, or cover |
| The products' paging | More than twelve products | «Περισσότερα προϊόντα», or none |

No slot: no record is drawn differently by its name.

### Shared parts

The header, the menu, the footer, the shortlist, the cards' styles and the assistance band's styles are the frame's.
This family's view prints the cards' and the band's markup.

## 3. How it is published and found

### The road

The same for every family (`docs/runbook.md`, "Changing the catalogue"). This family adds no template work: a
collection or product whose category is `taps` appears on the page once it is imported. The preview of a pull request
imports the six tap collections and the 31 tap products of no collection (D-067).

### Before a record is published

The data file requires nothing (`records: null`). The page lists the posts WordPress has published in the language:
at the production stage those of records whose `status` is `published`, on staging every record (the importer,
D-008). A record that the schema accepts gives a card; a card with less shows less, as part 1 says. The page's own
`noindex` follows the theme's stage only: a category has no status and no `flags`.

### What the page gives a search engine

| Output | Rule for this family | Built from | State |
| --- | --- | --- | --- |
| Title | `{Category} · Αφοί Δελή`, in English `· Afoi Deli`: «Μπαταρίες · Αφοί Δελή», "Taps · Afoi Deli" | The category's term | Verified on the build's test site, in both languages, on the full page and on Treemme Aurelia alone (pull request #25). The pattern is not answered in words (D-066, D-068) |
| Description | The page's sentence without its links: «Οι Αφοί Δελή παρουσιάζουν συλλογές μπάνιου των Fantini, Fima, Treemme και Zucchetti.» | The makers' names | Verified the same way: with one maker, «Οι Αφοί Δελή παρουσιάζουν συλλογές μπάνιου των Treemme.» Not answered in words (D-066) |
| The one h1 and the headings under it | `h1` the category; `h2` Συλλογές with an `h3` per collection; `h2` Προϊόντα with an `h3` per product reference; `h2` the band's title; in the HTML before any script | The term, the records, the settings | Verified: one `h1`, the outline in both languages, on the full page and on Aurelia alone |
| Canonical address and the page's other language | The page's own address, without a query; `hreflang` `el`, `en` and `x-default` (the Greek), for each language the category has a term in | The term in each language | Verified on the test site |
| Indexing and the sitemap | `noindex, nofollow` (robots meta and `X-Robots-Tag`) while the theme's stage is not production; filters never in an address. In the sitemap: both languages, no query | The theme's stage (`afoideli_stage()`) | `noindex` verified on the test site, at the stage `review`. The production case has not been seen; which setting decides is open question 18. Sitemap decided: it does not exist yet |
| Structured data | A `CollectionPage` (name, description, url, inLanguage, image) whose `mainEntity` is an `ItemList` of the collections, each by name and address, and a `BreadcrumbList` matching the trail. No `Product`, offer, price, availability, rating or code | The term, the description, the first collection's card, the collections | Verified as far as this: parsed and read against the page, on the full page and on Aurelia alone. No validator has run. The type is not answered in words (D-066) |
| Pictures | `img` with `width`, `height` and alternative text; the first collection's picture loaded at once and preloaded, every other lazily. `og:image` the first collection's card | `media.card` of each record | Verified: 266 `img` on the full page, none missing an attribute, only the first not lazy |
| Links to the page and from it | To each brand page of the sentence, each collection page, each product page | `brand`, `slug` | Verified: 4 brand, 6 collection and 256 product links, in both languages. Without Polylang Pro an English link to a page the theme does not draw yet answers 301 to the Greek page |
| `llms.txt` | Not this family's: the site's, later | – | Decided: it does not exist yet |

The facts are in the HTML the server sends: every card with its name, maker, type, facts and link. Filtering and
paging need the script and change no address.

### The questions the page answers

| A visitor or an answer engine asks | Answered by | From the field | When the field is empty |
| --- | --- | --- | --- |
| Whose taps does Afoi Deli offer? | The heading and the sentence | The category's name, the makers | No sentence |
| What can I choose for a given fixture? | The shortcuts and the product cards' types | `use`, `type` | The product stays in the full list |
| Does a collection have a matching product? | The tabs and the collection cards' counts | Product `collection` | The match is under Products |
| What distinguishes one range from another? | The collection cards' line and facts | `summary`, `keyFacts` | Left out |
| Which reference should I ask for? | The product card's heading and its page | Key fact «Code», `name` | Never made up: open the product |
| Can I order this exact combination? | The product's page and the request | – | No availability claim on this page |
| Where can I see the finishes? | The assistance band and the footer | Site settings, showroom records | The contact link stays |

### After it is live

Not settled, as for the tile collection (open question 17 of `docs/STATE.md`). The form suggests: the page at 390 and
1,440 px in both languages, its title and description, its structured data in a validator, and its place in the
sitemap, once after each new tap collection is imported. No validator has been reached from the build's machine, and
the sitemap does not exist yet.

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- tap-category --decision=D-NNN --note="what changed"`. The data file keeps the history.
