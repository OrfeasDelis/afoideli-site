# Taps category page

> Since D-218 the owner's interface rules hold here: what they changed is at the end of `docs/locks/tap-category.md`, and wins over
> an older line of this page.

## Uses and finish names (D-212)

The uses are words on one line, «Όλα» first and chosen until a use is; they carry no picture. The Finish filter keeps the
general families of D-211.

This update governs where the sections below differ.

## Compacting (D-211)

**Type** offers nine general kinds (basin, wall basin, floor basin, shower, shower heads and hand showers, bath, bidet,
accessories, parts) and says wall or floor itself, so the Mounting filter is gone. **Finish** offers eight metals and
colours (chrome, stainless steel, nickel and platinum, gold and brass, copper, bronze and brown, black, white), each with
a dot. A finish whose name says none of them is left out of the filter. The product's page keeps the maker's names.

This update governs where the sections below differ.

## Product choices (D-125)

Use plain «Συλλογές» / “Collections” and «Προϊόντα» / “Products” tabs without totals. Retain the counts
needed for filters and paging. The whole collection card opens the range. Only product cards have «+».

## Catalogue update (D-124)

Use a rights-cleared room photograph on collection cards when available. Keep individual references on the
product grid. Omit filler copy and redundant options. Restore the active view and filters from the address,
using the session choice on fresh visits. Carry an unambiguous supported finish to the product. Use its cleared
photograph on the filtered card and in the saved list when supplied. Label a general model image.

The shared rules in `FRAME.md` and this update govern differences with earlier versions.

## Visibility update (D-123)

Offer type, finish and mounting as direct choices alongside the full filters. Load values on demand. Only offer
documented mounting facts and available finishes, excluding separate accessories. Preserve matching product
counts in both views. Show applied filters as removable chips and an active count. Return the toolbar on upward
phone scroll. Put the translated type before the reference.

The shared rules in `FRAME.md` and this update take precedence over earlier layout descriptions.

The page specification of the taps category family, step 2 of `docs/page-workflow.md`. Written on 14 December 2026 from
the approved proposal, GPT's, in `docs/design/proposals/tap-category/` (pull request #20, D-040), on the form of
`docs/design/PAGE_SPEC_TEMPLATE.md` and in the order of `TILE_COLLECTION.md`. One template draws one page, the taps
category, in Greek and in English, from the records of the collections and products whose category is `taps`. Other
category pages keep the page the theme's pack draws today.

Where this document and the proposal's page disagree, this document says why. Where it says "pending", the owner has
not decided, and the build does what is written here until he does.

## Identity and status

| Item | Entry |
| --- | --- |
| Page family and visitor task | The taps category: see whose taps Afoi Deli offers, browse them by collection or by product, narrow them by use, maker, collection or a code or finish, and open either page or save a specific product |
| Routes and languages | `/categories/taps/` in Greek, `/en/categories/taps/` in English |
| Primary action | Open a card (its name is its link). Only product cards have «+» to save a choice |
| Pilot | Fantini Nostromo, among the six tap collections and the 31 tap products of no collection the proposal drew |
| Design status | Approved: pull request #20 merged by the owner on 14 December 2026 (D-040) |
| Data status | No schema change. Every piece the page shows exists in the records or is derived from them (the field map, below) |
| Implementation status | Built on 14 December 2026, on the branch `tap-category-build` (D-060 to D-067): `inc/tap-category.php`, `views/tap-category.php`, `assets/css/tap-category.css`, `assets/js/tap-category.js`, and the filter `afoideli_family_route` in `inc/router.php`. Approved: pull request #25 merged by the owner on 14 December 2026 (D-068). Locked: `docs/locks/tap-category.md` |
| Loading | From 16 December 2026 the page reads the shared listing system (D-103, D-104, D-106): a bounded first HTML, the rest by plain links and on demand. "Data, loading and budgets", below |
| Last reviewed | 16 December 2026, for the performance upgrade (D-106) and the lock's second version |

### Decided by the owner

- **The build, as built (D-068).** He merged pull request #25 on 14 December 2026 at 20:04 Athens time, without a
  word about it. His merge approves the page as built. The points below that he did not answer in words stay his to
  change.
- **GPT's design (D-040).** "I need the product merge from the gpt suggestion for the single tile product, and the
  faucets from the gpt as well merged. Afterwards we build the specific faucet layout product page anew in another
  session" (14 December 2026, 16:59 Athens time). After merging: "ok i merged, build those" (19:08). Gemini's
  proposal for this family, pull request #21, was closed.
- **Product data is edited only in the repository (D-021).** Nothing on this page is filled in WordPress Admin.
- **Head tags and structured data are built with the template (D-024)**, and the search rules are part of the design
  method (D-025).

### Built as the proposal draws them, and listed for the owner

The proposal's two questions were not answered. They are built as drawn:

1. **Collections is the view the page opens on**, whatever the number of makers.
2. **A code typed in the field «Κωδικός ή φινίρισμα» moves to Products** (a maker's code names a product, not a
   collection).

### Not decided, and what the build does meanwhile

- **Order of collections and featured products, and the picture of each use** (the notes' "Needs a field"): no field
  is added. The build derives them (D-063, "Order" below).
- **Approved introductions and short collection lines** (the notes' "Needs a field"): no field is added. The card's
  line is the record's `summary` whole (D-061).
- **The two sentences of the assistance band**: the proposal wrote them into the site settings' placeholders,
  `assist.title` and `.body`. The build prints the settings as the pack holds them, «[PLACEHOLDER] …» at the review
  stage (D-064).
- **Treemme's finishes, Veloce's decorations and Slide's handles** (the notes' last "Needs a field"): records'
  questions for the makers, not this page's. The page counts a product's options as the record lists them.

### What the proposal replaced

| Today's page (the pack) | The approved page |
| --- | --- |
| A page head with the count «42 προϊόντα» over the title | Title and one sentence naming the makers, with four illustrated shortcuts by use beside it |
| One collection, Nostromo, then its 42 products in groups by use, with the listing's filters (function, finish) | Two views, Collections and Products; filters by maker, collection and a code or finish; the shortcuts by use |
| Only the pack's pilot | Every tap collection and product the records hold: 6 collections and 256 products today |
| No structured data | Built with the template (D-024, D-066) |

## Layout and information

The sections in reading order. "Record" paths are of the collection or product record named. "Absent" says what
happens when a piece is missing. The phone layout is the proposal's at 390 px; the wide layout from 1051 px.

### 1. Breadcrumb

| | |
| --- | --- |
| Shows | Αρχική › Μπαταρίες |
| Reads | The category's term in the page's language (the importer's, from `content/taxonomy/categories.json`) |
| Absent | Without the term in a language, the family does not answer and the pack's page stays |

### 2. Identity (`tcat-intro`)

| | |
| --- | --- |
| Shows | `h1`: the category's name. Under it one sentence, «Οι Αφοί Δελή παρουσιάζουν συλλογές μπάνιου των Fantini, Fima, Treemme και Zucchetti.» / "Explore bathroom fittings by … at Afoi Deli.": an interface sentence of the proposal around the names of the makers |
| Reads | Collection and product `brand` → brand `name`, `slug` |
| Makers | Every maker of a collection or product on the page, in name order, each linked to its brand page where the brand's term exists in the language |
| Absent | No maker (no record): no sentence; the heading stays |
| Phone | Title and sentence above the shortcuts |

### 3. Shortcuts by use (`tcat-uses`, with script only)

| | |
| --- | --- |
| Shows | One button for each use some product of the page names, in the order basin, shower, bath, bidet, kitchen: a square picture and its word (Νιπτήρας, Ντους, Μπανιέρα, Μπιντέ, Κουζίνα). Pressed, it filters the products and moves to Products; several pressed take any of them |
| Reads | Product `use[]`, `media.card` |
| Picture | The first product with that use and a picture, going through the collections in their order and then the products of no collection, each group in its own order (D-063). Empty `alt`: the word beside it says it. Today basin 5002E010B+4400M111A, shower 5002E863B+4400M063A (Nostromo), bath F5803N1, bidet F5802 (Slide) |
| Absent | A use no product names: no button. No use at all: no row. A use with no picture: the frame without one. A product with no use is in the full list only |
| Phone | One row of four |

### 4. Views and filters (with script only)

| | |
| --- | --- |
| Shows | Two tabs, «Συλλογές» and «Προϊόντα»; «Φίλτρα» opens, in place: makers (checkboxes), a collection (a list, «Όλες οι συλλογές» first, each «Maker · Name», fetched when the filters first open and never in the first HTML, D-106), «Κωδικός ή φινίρισμα» (text) and «Εμφάνιση». Chosen filters stand as chips, each removing itself, with «Καθαρισμός» |
| Reads | Product `brand`, `collection`, `use[]`, the search text (below); collection `id`, `name`, `brand` |
| Rules | Worked out on the server, over every record of the page, by the family's mapping and the listing tables (D-106); the rules are unchanged. Any checked maker, and any pressed use, then intersected with the collection and the text. A collection card shows when a product of it matches, its count «N από M προϊόντα» when only some do. Typing a code moves to Products. No match: «Δεν βρέθηκαν αποτελέσματα…». Matches outside any collection while Collections is shown: «Τα προϊόντα που βρέθηκαν δεν ανήκουν σε συλλογή.» with «Δείτε τα προϊόντα» |
| The text | Ignores case, accents, punctuation, symbols and spaces. It finds a product by its name, its code, and each option's name in both languages and its printed code (`data-find`, D-065) |
| Facets | A maker list only with two makers or more, a collection list only with two collections or more (`docs/rules/content.md`, "Filters") |
| Placeholder | «π.χ. <the first product's reference>» |

### 5. Collections (`#collections`)

| | |
| --- | --- |
| Shows | `h2` «Συλλογές» (visually hidden once the script runs), then one card for each collection: picture, maker, `h3` name linked to `/collections/<slug>/`, a line, and two facts |
| Picture | `media.card`, 4:5, covering its frame at `media.card.position` where the record holds one, else centred. The first loaded at once, the rest lazily |
| Line | The record's `summary`, whole (D-061). The theme's sheet hides it below 761 px, as the proposal does |
| Facts | «N προϊόντα»: the collection's products on this page. Then the record's key fact «Finishes» as «N φινιρίσματα», else its key fact «Designer» (D-061). Today: Nostromo 11 finishes, Octo X 6 finishes; Slide, Snap, Aurelia and Veloce their designer |
| Absent | No picture: the dot-grid frame with «Εικόνα σε αναμονή». No summary: no line. Neither key fact: the count alone |
| Grid | The theme's collection grid: three across, two below 761 px; one alone stands as the theme draws one |
| Paging | All six today. The first HTML holds 24; with more, a plain link «Περισσότερες συλλογές» and «24 από N» opens the next 24 at `/categories/taps/page/2/`, and with script adds them in place (D-106; the words await the owner) |

### 6. Products (`#products`)

| | |
| --- | --- |
| Shows | `h2` «Προϊόντα» (visually hidden once the script runs), then one card for each product: picture, «+», «Maker · Collection» (or the maker alone), `h3` reference linked to `/products/<slug>/`, its type, and up to two facts |
| Reference | The record's key fact «Code» where it has one, else its `name` (D-061). Today they differ on the 12 Treemme products only («IT 2C11 CC AU ZZ», where `name` is «Washbasin mixer 96») |
| Picture | `media.card`, square, contained on the card ground with the 8% inset (`imageMode` `isolated`, all 256 today); a drawing stays a drawing, named so by its alt text |
| Facts | «Προβολή <value>» from the key fact «Spout projection» (40 products); «N επιλογές» from the count of `finishes` (244 products; none for Treemme's 12) |
| Paging | With script, twelve show, then «Περισσότερα προϊόντα» and «12 από 256» add twelve at a time, focus on the first added. The first HTML holds 24; the rest arrive as «Περισσότερα» asks. Without script the first 24 are in the page and a plain link under them, with the same words and «24 από 256», opens the next 24 at `/categories/taps/products/page/2/` (D-106) |
| Absent | No picture: the dot-grid frame with its words. No type: no line. No fact: no list |
| Grid | The theme's model grid: two across on a phone, four from 1051 px |

### 7. Assistance band

| | |
| --- | --- |
| Shows | The band of the pack's listings: a title, a sentence and «Κλείστε ραντεβού» to the contact page |
| Reads | The site settings `assist.title`, `assist.body`, as the pack's own page of this category carries them (WordPress does not import `content/site/settings.json`, D-064) |
| Absent | At the production stage a line still «[PLACEHOLDER] …» is left out (`docs/rules/content.md`); the link stays |

## Order

Derived, no field (D-063). The owner can have another order by giving records `order`.

- **Collections:** `order` (smallest first, records without one after), then the maker's name, then the collection's
  name, in the page's language's collation. Today: Nostromo, Slide, Snap, Aurelia, Octo X, Veloce.
- **Products, in groups:** one group for each collection, in the collections' order, then one group for each maker's
  products of no collection, by maker. Inside a group: `order`, then the reference in natural order («F5801» before
  «F5801/H»).
- **Products, on the page:** one of each group in turn, so that the first rows show every range and maker (the
  proposal's opening view mixes them too; its exact order was chosen by hand and is not in any record). Filtering keeps
  this order.

## Heading outline

The HTML as the server sends it, with no script run:

```
h1  Μπαταρίες / Taps
  h2  Συλλογές / Collections
    h3  one per collection
  h2  Προϊόντα / Products
    h3  one per product (its reference)
  h2  the assistance band's title
```

With script, the two `h2` of the lists are visually hidden and the tabs name them. The proposal's `h2` of the preview
dialog is not built (no dialog).

## Labels

Interface words, the same in every state. From the proposal's pages and its table of wording, built as shown and
listed for the owner. Content (names, codes, types, sentences, alt texts) comes from the records.

| Where | Greek | English |
| --- | --- | --- |
| Sentence | Οι Αφοί Δελή παρουσιάζουν συλλογές μπάνιου των %s. | Explore bathroom fittings by %s at Afoi Deli. |
| Shortcuts | Προϊόντα ανά χρήση; Νιπτήρας / Ντους / Μπανιέρα / Μπιντέ | Products by use; Basin / Shower / Bath / Bidet |
| Shortcuts, not in the proposal | Κουζίνα | Kitchen |
| Views | Προβολή καταλόγου; Συλλογές / Προϊόντα / Φίλτρα | Catalogue view; Collections / Products / Filters |
| Filters | Κατασκευαστής / Συλλογή / Όλες οι συλλογές / Κωδικός ή φινίρισμα / π.χ. %s | Brand / Collection / All collections / Code or finish / e.g. %s |
| Filters | Εμφάνιση / Καθαρισμός / Αφαίρεση | Show results / Clear all / Remove |
| Results | Δεν βρέθηκαν αποτελέσματα. Αφαιρέστε ένα φίλτρο ή αλλάξτε τον κωδικό. | No matches. Remove a filter or change the code. |
| Results | Τα προϊόντα που βρέθηκαν δεν ανήκουν σε συλλογή. / Δείτε τα προϊόντα | The matching products are listed individually. / View products |
| Paging | Περισσότερα προϊόντα / N από M | More products / N of M |
| Facts | N προϊόντα (1 προϊόν) / N φινιρίσματα / N επιλογές (1 επιλογή) / Προβολή | N products / N finishes / N options / Projection |
| Pictures | Εικόνα σε αναμονή (the site's word) | Image pending |
| Save | Προσθήκη στη λίστα επιλογών (the site's word) | Add to shortlist |
| Title | Αφοί Δελή | Afoi Deli |

«Κουζίνα» is the build's, for `kitchen`, which the product schema allows and no tap product holds today.

## Pictures and their alternative text

| Kind | Where | Alternative text | Source |
| --- | --- | --- | --- |
| Use shortcut | The shortcuts | Empty: the word beside it names the action | – |
| Collection photograph | Collection cards | The record's `media.card.alt` (the fixture, the setting, the finish) | Collection record |
| Product picture or drawing | Product cards | The product's `media.card.alt` (reference, type, finish; «διαστασιολογημένο σχέδιο» for a drawing) | Product record |
| Missing picture | Any frame | The frame's words, «Εικόνα σε αναμονή», as text | Label |

## Fields that look alike

- **`name` and the key fact «Code».** On Fima and Zucchetti products they are the same; on Treemme's they differ, and
  the card's heading is the code (the proposal's rule).
- **`finishes[]` is not always finishes.** Slide's list holds handles and rosettes, Veloce's finishes with
  decorations. So the card counts «επιλογές», options, not «φινιρίσματα» (D-061).
- **A collection's `colours[]` is not its finish count.** Veloce lists 27 (nine finishes, each also with two
  decorations); Aurelia lists the ten its catalogue prints, while its page says twelve and the record withholds the
  number (`unknown`). The collection card counts finishes only where the record states the number as a key fact.
- **`summary` and `intro`.** The card shows `summary`; `intro` is the collection page's.

## Sparse records to test on

| Record | What it holds | What it tests |
| --- | --- | --- |
| `treemme-aurelia` alone (a site with only it imported) | One maker, one collection, 12 products, each a drawing with no options, the designer as the only key fact | The sentence with one maker; no maker or collection filter; the designer as the collection's fact; products with no fact; drawings as pictures and shortcuts |
| The 31 Zucchetti products of no collection | No `collection`, no `use` on some | Cards without a collection; «Τα προϊόντα που βρέθηκαν δεν ανήκουν σε συλλογή.» |

## Field map

Step 3 of `docs/page-workflow.md`. Each piece the page shows, with its outcome: **Exists**, **Derived**, **New, the
maker states it**, **New, editorial**, **Unknown**.

| Section | Piece | Outcome | Record path | Today |
| --- | --- | --- | --- | --- |
| Identity | Category name | Exists | `content/taxonomy/categories.json` `taps.label`, as the importer's term | Μπαταρίες / Taps |
| Identity | Makers and their links | Derived | Collection and product `brand` → brand `name`, `slug`, its term | Fantini, Fima, Treemme, Zucchetti |
| Shortcuts | Uses | Exists | Product `use[]` | basin 104, shower 56, bath 44, bidet 9 (overlapping); 71 with none |
| Shortcuts | Picture of a use | Derived | Product `media.card` | Four photographs |
| Shortcuts | A representative product per use | New, editorial; not added (not decided) | – | – |
| Filters | Maker, collection | Exists | `brand`, `collection` | 4 makers, 6 collections |
| Filters | Code or finish | Exists | Product `name`, key fact «Code», `finishes[].name`, `.note` | 256 products |
| Collections | Card | Exists | `name`, `brand`, `slug`, `summary`, `media.card` | 6 |
| Collections | Product count | Derived | Products with that `collection` on the page | 42, 59, 29, 12, 31, 52 |
| Collections | Finish count or designer | Exists | `keyFacts[]` «Finishes», else «Designer» | 2 counts, 4 designers |
| Collections | An approved short line | New, editorial; not added (not decided) | – | `summary` shown |
| Collections | Order | Derived; New, editorial if the owner wants another | `order` | None today |
| Products | Card | Exists | `name`, `brand`, `collection`, `slug`, `type`, `media.card`, `imageMode` | 256 |
| Products | Reference | Exists | Key fact «Code», else `name` | 12 differ |
| Products | Projection | Exists | Key fact «Spout projection» | 40 |
| Products | Option count | Derived | `finishes[]` | 244 |
| Products | Order | Derived | `order`, the reference | None today |
| Band | Title, sentence | Exists (site settings, in the pack) | `content/site/settings.json` `assist` | «[PLACEHOLDER] …» |
| Finish distinctions (base, decoration, handle) | – | New, the maker states it; not added | – | Off the page |
| Prices, stock, availability, ratings | – | Never | – | Off the page |

## Data, loading and budgets

The family's declaration under `docs/rules/performance.md` (D-103); the lock's part 4 holds the same in the lock's
form.

| Item | Entry |
| --- | --- |
| Page type | `category`; the budgets of `config/budgets.json`, no exception |
| Reads | The listing tables only, and the terms of the category and of the makers. The mapping (`inc/listing/families/tap-category.php` in the plugin) reads, at import, the fields of the lock's `listing.reads` |
| First HTML | The head, the sentence, the shortcuts, the tabs and per-list totals in the markup, the closed filters with the makers (a short list) and no collection option, 24 cards of each list, a plain link to the rest of each list |
| On demand | The next 24 of a list; a selection's cards and counts, each collection with how many of its products match; the collection list, 200 at a time |
| Missing data | The lock's part 4, "When data is missing" |
| Caches stale when | A build of the family is published |
| Tests | `tests/php/tap-category.test.php`, `tests/wp/suites/tap-category.mjs` |

## Search and publication

From part 4 of the proposal's notes and `docs/design/SEO_MEDIA.md`. **Decided** means the owner or a rule he approved
says so; **pending** means it awaits him; the build does what is written meanwhile.

| Decision | Requirement for this family | State |
| --- | --- | --- |
| Page identity | One bilingual category for browsing several makers through Afoi Deli; Afoi Deli is the distributor, never the maker | Decided (`SEO_MEDIA.md`, proposal) |
| Title | `{Category} · Αφοί Δελή` / `{Category} · Afoi Deli`: «Μπαταρίες · Αφοί Δελή», "Taps · Afoi Deli" | Built; pending the owner (D-066, as open question 8 for the tile collection) |
| Description | The page's sentence, without links: «Οι Αφοί Δελή παρουσιάζουν συλλογές μπάνιου των Fantini, Fima, Treemme και Zucchetti.» (84 characters) / "Explore bathroom fittings by Fantini, Fima, Treemme and Zucchetti at Afoi Deli." | Built; pending the owner (D-066) |
| The one h1 and the headings | The outline above, in the HTML before any script | Built and verified |
| Facts in the HTML | Each card of a page, its name, maker, type, facts and link, in the HTML the server sends; every card of the category on some page of its list, reached by plain links (`…/page/<n>/`, `…/products/page/<n>/`); filtering needs the script (D-103, D-106) | Built and verified on 16 December 2026: both lists crawled by their links without script, in both languages, each of 6 collections and 256 products once, none missing, each card's HTML as on `main` |
| A later page of a list | Its own canonical address and title («Μπαταρίες · Προϊόντα, σελίδα 2 · Αφοί Δελή»), the other language's same page where its list is as long, the structured data of the collections it shows; a page past the end Not found | Built and verified; the wording awaits the owner (D-106) |
| Canonical | The page's own address in its language, without a query | Built and verified |
| Other language | `hreflang` `el`, `en` and `x-default` (Greek), for the languages the category has a term in | Built and verified |
| Filters | Kept in the page, never in an address; nothing to index | Decided (proposal) |
| Indexing | `noindex` while the site's stage is not production (the theme's stage, as for the tile collection); the records the page lists are the published posts of each language | Built and verified (`noindex, nofollow` in meta and `X-Robots-Tag` on the test site) |
| Sitemap | Both languages, no query | Decided; built with the site's sitemap, later |
| Structured data | A `CollectionPage` (name, description, url, inLanguage, image) whose `mainEntity` is an `ItemList` of the collections the page shows, each by name and address and its place in the whole list, with the whole list's length as `numberOfItems` (D-106), and a `BreadcrumbList` matching the trail. No `Product`, `Offer`, price, availability, rating or code | Built; parsed and read against the page; no validator reached. Pending the owner (D-066) |
| Who prints the head tags | The theme, as for the tile collection (D-031) | Built |
| Social picture | `og:image`: the first collection's card | Built |
| Pictures | Real `img` with `width`, `height` and alt; the first collection's photograph loaded at once and preloaded, every other lazily | Built and verified (266 `img`, none missing an attribute) |
| Links | Every brand page of the sentence, every collection page, every product page | Built and verified |
| `llms.txt` | Not this family's | Decided: later, for the site |

**The questions the page answers**, from part 4 of the notes:

| Question | Answered by | Field | If the field is empty |
| --- | --- | --- | --- |
| Whose taps does Afoi Deli offer? | The heading and the sentence | Category name, makers | No sentence |
| What can I choose for a given fixture? | The shortcuts and the product cards' types | `use`, `type` | The product stays in the full list |
| Does a collection have a matching product? | The collection cards' matching product counts | Product `collection` | The match is under Products |
| What distinguishes one range from another? | The collection cards' line and facts | `summary`, `keyFacts` | Left out |
| Which reference should I ask for? | The product card's heading and its page | Key fact «Code», `name` | Never made up: open the product |
| Can I order this exact combination? | The product's page and the request | – | No availability claim on this page |
| Where can I see the finishes? | The assistance band and the footer | Site settings, showroom records | The contact link stays |

## Verification and handoff

| Scenario | Expected | State |
| --- | --- | --- |
| Both languages, 390 and 1440 px, beside the proposal | Every difference listed | Done with script, the opening state, on the test site with the 6 collections and 256 products (`docs/STATE.md`) |
| Products view, paging, each filter, chips, clear | Counts as the records give them | Verified in Chrome: 256, then 24 of 256; basin 104 with the collection counts «39 από 42» …; shower and Zucchetti 26 in 2 collections; Aurelia 12; bidet 9 in English |
| The text field | Case, spaces and accents ignored | Verified: «5002e804f» and «50 02 E804F» find 5002E804F; «Μαύρο ματ» finds the 34 products whose records name an option so (Snap's among them, none of Nostromo's, whose record names it «Matt Black» only); «R96545» shows the line of products of no collection; «zzzzzz» the empty line |
| Keyboard | Tabs by arrows; Escape closes the filters and returns focus | Verified for the tabs and Escape. Not tried by a screen reader |
| Without script | The first 24 cards of each list and a plain link to the next; no control that needs script | Verified on 16 December 2026 in Chrome with script off and with the family's scripts blocked, at 390 and 1440 px: 30 cards, the link, page 2 opens; both lists crawled, 524 card placements, each once, each card's HTML as on `main` (D-106) |
| The same page as before | Order, cards, filters, pixels | Verified against `main` at `763fbe1`: 0 differences in 524 card placements; 2,000 random selections answered as `main`'s script did; 64 checks in Chrome; 0 pixels differ in the opening and the Products view at 390 and 1440 px, in both languages (D-106) |
| A record that holds little | Treemme Aurelia alone | Verified on a second test database: the sentence with one maker, no maker or collection list, the designer, cards with no fact, the head tags and structured data |
| Head tags and structured data | As above, on the full page and the sparse one | Built; the JSON-LD parsed and read against the page. No validator could be reached |
| Every image | `width`, `height`, alt; only the first not lazy | Verified (266) |
| Not seen | A real phone, Safari, Firefox, touch, a screen reader; the preview link on a phone; the English pages' links with Polylang Pro | Not run |
