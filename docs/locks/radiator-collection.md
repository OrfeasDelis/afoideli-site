# Lock: Radiator collection page

**Draft** (D-199): written with the build, pinned only after the owner merges it (step 7 of `docs/page-workflow.md`).

This family draws the page of every collection whose record has `category: radiators`, in Greek and in English: its
photographs, its finishes one at a time, its heating bodies side by side with a link to each version's page, its other
products by their printed type, every printed code and its files. It was designed and built on Tubes TERRE.

| Item | Entry |
| --- | --- |
| Pages | `/collections/<slug>/` and `/en/collections/<slug>/` |
| Records | Collection records with `category: radiators` (one on 21 December 2026: Tubes TERRE, `status: review`), and their products, read on the page |
| Pilot | Tubes TERRE, `tubes-terre` (11 products) |
| Specification | `docs/design/pages/RADIATOR_COLLECTION.md` |
| Approved | The design: the v2 proposal `docs/design/proposals/radiator-collection/`, merged by the owner within his brief "Orfeas has approved the designs. No further design confirmation is needed for these seven collection templates" (D-180). The build: awaiting his merge |

## 1. What to collect

For every later radiator collection. A collector reads this before opening a maker's site. **The owner's requirement**
(the proposal's notes, "Owner requirement for Opus"): Tubes TERRE is the reference for every later radiator import.

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| Name | `name` | The collection's page | `collection.name` | – | yes | Not published |
| Maker | `brand` | – | – | – (`brand:name`) | yes | Not published |
| Summary | `summary` | The collection's page and data sheet | `collection.intro[].text` | `copy.summary` | yes | Not published |
| Facts line | `facts[]` | – | – | `facts[]` | no | Left out |
| Each finish: code and name | `colours[].note`, `colours[].name` | The colour chart | `collection.colours[].name`, `.code` | `options`, `optionsGroup` | no | No finishes section |
| Each finish: sample | `colours[].swatch` | The colour chart's page of the finish | `collection.colours[].swatch` | `optionImages[]` with its proof | no | The pending frame, name and code kept |
| Each finish: setting photograph | A collection photograph captioned with the finish's code and name | The maker's gallery | `collection.images[].file` | the picture's `caption`, once Afoi Deli approves the association | no | The sample, labelled as the maker's |
| Heating bodies | `bodies[]` | The data sheet's tables (one per body) | – | `bodies[]`: the name the maker prints, Afoi Deli's note, the products by slug | no | No bodies section; every product under its type |
| Each product: name, type, key facts, code, picture | The product records | The data sheet, the product pages | `products[]` | `products.items`, `products.specs` | no | Left out one by one |
| What goes with what | Each product's `related` | The data sheet («How to compose…», the controls' page) | – | `products.items.*.related` with its proof | no | The accessories by name |
| Files | `downloads[]` | The maker's downloads | `collection.documents[].title` | `downloads[]` | no | Left out |

**The rule learned on TERRE.** The versions of one radiator that differ by an included part (TERRE Bathroom with a
painted or a galvanic rail) are separate products, one body. A body's measures are printed once, as the data sheet
prints them, with the label that says what they include («L (cm), including towel rail»). A code is printed as the
maker's pattern («TE# 1400 tttt»): never composed or completed by the page, and never read from a picture.

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| `media.hero`, `media.card`, `media.portraits`, `media.gallery` | The radiators installed | Any; the opener crops to 1.1, .86 and 1.32 | 1,200 px | Four to eight | The setting, the number of units, the visible rail or shelf; never a glaze from a file name alone |
| `colours[].swatch` | The finish's chart field, flat | Square | 600 px | One per finish | Empty on the radio; the view's is written by the page |
| A product's `media.card` | The product, or a close room photograph of it | 4:5 for a body, 1:1 or 3:2 for an accessory | 1,000 px | One per product | The product and its finish where its own record names it |

### Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| Data sheet | The bodies' facts, the codes, what goes with what | On request |
| Colour chart | The finishes and their samples | On request |
| Installation manuals, 3D files | – | On request, where the record lists them |

### Never collected

Prices, stock, delivery times, discounts and ratings; a heat output or room size the maker does not print; a code
completed for a finish.

## 2. How the page is laid out

The proposal's layout, on the v2 frame. Classes `.study`, `.s-*`, `.tr-*`, `.rc-*`; root `main.rc`.

### Sections

| Order | Section | Holds |
| --- | --- | --- |
| 1 | Trail | Home / category / name |
| 2 | Opener | Maker, H1, the photographs (one at a time with script), summary, facts line, jump to the finishes |
| 3 | Finishes (`#range`) | The record's group word (H2); one view per finish with its name, code, «Ask about this finish» and «Add to board»; the radios |
| 4 | The radiators (`#models`) | One column per body: picture, H3 name, note, shared facts, each version's link and save toggle |
| 5 | Optional accessories (`#extras`) | One column per printed type: picture, H3 type, each product's link and save toggle |
| 6 | References and files (`#references`) | The printed codes with their products; the files as requests |
| 7 | Request band | Shared |

### Frames and grids

| Width | Finishes | Bodies | Accessories |
| --- | --- | --- | --- |
| Up to 760 px | The view above five chips | Two columns | One column |
| 761 px and wider | The view beside the list of finishes | Two columns | Three columns |

### What may differ between two pages of the family

The number of finishes, bodies, products and files, and whether each section shows. Nothing else.

### Shared parts

The frame, the request band, the saved list and the Moodboards store. `inc/enquiry/site.php` (the frame's lock) asks
`afoideli_rc_enquiry_resolve()` for this family's pages.

## 3. How it is published and found

### The road

`wp afd import` of the collection and its products; the page is drawn from the records at each request.

### Before a record is published

`publish.requires`: name, maker, summary and the card with its alt text. Every product the bodies name must be
published to be shown.

### What the page gives a search engine

Title, description, canonical without query, `hreflang` el, en and x-default; a CollectionPage about the collection and
its maker with an ItemList of the products it links, and the trail. Nothing sold: no Product, Offer, price, rating or
code.

### The questions the page answers

| Question | Where, in the first HTML |
| --- | --- |
| Who makes it, what is it | Opener |
| What does each finish look like | The finishes' views |
| Which version has a towel rail | The bodies' notes and the versions' names |
| How wide, how heavy, how powerful | The bodies' shared facts, as printed |
| What can I add | Accessories, by type |
| What code do I give | References |

### After it is live

The approved addresses are checked in both languages; a retired record's address is redirected (`wp afd retire`).

## 4. What loads when, and its budgets

### The data it reads

At a request: the collection's record, its brand's term, the published product posts of the collection (one query),
their uids (one meta query) and their records (one query of the records table, at most 60).

### The first HTML, and what comes later

| In the first HTML | Fetched when asked |
| --- | --- |
| Everything the page shows | What a finish places on a board (the Moodboards selection route) |

### When data is missing

| Missing | The page |
| --- | --- |
| Photographs | The pending frame; one photograph: no arrows |
| A finish's sample | The pending frame with its name and code; no board action |
| A finish's setting photograph | The sample, labelled as the maker's |
| Bodies | No bodies section; the products under «Προϊόντα» / "Products" |
| A body's picture | The pending frame |
| Codes, files | Each part left out; the section with neither |

### Caches

A kept copy is wrong when the collection's or a product's record, or its brand's name, changes; `wp afd import`
empties the caches it knows. Saved items stay in the browser.

### Budgets and tests

The page type `collection`'s budgets (`afoideli-core/config/budgets.json`); measured in the pull request.

| Test | Holds |
| --- | --- |
| `tests/wp/suites/radiator-collection.mjs` | The pilot in both languages: one h1, the trail, the opener, five finishes with their views and actions, two bodies and their links, eight accessories under three types, nine codes, four file requests, canonical and languages, structured data; the band's answers; a record that holds little; the budgets |
| `tests/content/integrity-bodies.test.ts` | A body names the collection's own products, each once |
| `tests/scripts/digest/digest-bodies.test.ts` | The sidecar's bodies become the record's, by id |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- radiator-collection --decision=D-NNN --note="what changed"`. The data file keeps the history.
