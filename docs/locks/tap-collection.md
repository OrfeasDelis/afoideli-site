# Lock: Tap collection page

This family draws the page of every collection whose record has `category: taps`, in Greek and in English, with its
products as the models (D-050). It was designed and built on Fantini Nostromo. A tap product's own page is not this
family's: the tap product sheet is designed later (D-040), and each model links to the product's existing address.

| Item | Entry |
| --- | --- |
| Pages | `/collections/<slug>/` and `/en/collections/<slug>/` |
| Records | Collection records with `category: taps` (6 on 14 December 2026: Fantini Nostromo, Fima Slide, Fima Snap, Treemme Aurelia, Zucchetti Octo X, Zucchetti Veloce, all `status: review`), and, as its models, the product records whose `collection` is one of them (225: 42, 59, 29, 12, 31, 52) |
| Pilot | Fantini Nostromo, `fantini-nostromo` |
| Specification | `docs/design/pages/TAP_COLLECTION.md` |
| Approved | The design: GPT's proposal, pull request #17, merged on the owner's instruction on 14 December 2026; his words, "I need the product merge from the gpt suggestion for the single tile product, and the faucets from the gpt as well merged" (D-040). The build: pull request #24, merged by the owner on 14 December 2026 at 21:09 Athens time, merge commit `3efedc3`; his words, "merged" (D-058). Redesigned in v2: the design, pull request #109, merged 20 December 2026; built in pull request #112 with his three answers of D-182 and, on seeing it, without the finish study (D-183); merged by the owner on 20 December 2026 at 22:31 Athens time, his words "112 merged" (D-184) |

**What rests on his merge, not on his words.** Pull request #24 left these points to him, and the specification says
that the build does what it describes until he decides. He merged it without answering them, so his merge approved
them as built. None is decided in his words, and each stays his to change: by a new decision, then a new pin of this
lock.

- The order of the models: each group's printed types in turn, no editorial order (D-051; the proposal's question 1).
  An order of his own needs `order` in the product records, which no tap product holds.
- The designer credit on each model's details, and not the collection's own credit (the proposal's question 2).
- Zucchetti Octo X's configurator, not built: its data is not in this repository's records (D-050).
- Treemme's and Fima's thin data: Aurelia's models list no finish and print their code only as a key fact the page
  does not show; Fima's and Treemme's finishes have no swatch picture.
- The differences from the proposal that #24 listed (`docs/STATE.md`, "The tap collection's differences from the
  proposal"), and the build's choices in D-050 to D-057: the groups, types and mountings (D-051), the marks and the
  finish the model photographs show (D-052), the title, description and structured data (D-053), the request band's
  answers (D-054), the look where only other records need it (D-055), the short keys of a choice (D-056), the
  preview's imports (D-057).
- How the family joins the router: the filter `afoideli_family_route`, through `afoideli_tapcoll_family_route()`
  (D-050).

## 1. What to collect

For every later tap collection, and for its products as far as this page shows them. A collector reads this before
opening a maker's site. The data file lists the paths: "The collector writes" is a path of `data/collected.json`
(`collected:`), "The sidecar decides" a path of `data/site.json` (`sidecar:`) or of the brand's `brand.json`
(`brand:`), and "A spec field" a field of `taps` in `scraping/schemas/categories.json` (`specs:`).

**How the six records were made.** Four are made by `npm run digest` from a collected file and a sidecar in
`scraping/`: Fima Slide and Snap (`scraping/FIMA/SLIDE`, `scraping/FIMA/SNAP`), Treemme Aurelia
(`scraping/TREEMME/AURELIA`) and Zucchetti Veloce (`scraping/ZUCCHETTI/VELOCE`). Two are kept by hand, as their
records' `unknown` says, until they are collected again: Fantini Nostromo (its files in `scraping/FANTINI/NOSTROMO` are
not the collected file and sidecar the digest reads) and Zucchetti Octo X (no folder). A later tap collection is
collected and digested as the four were (`scraping/README.md`).

**A tap collection's options are its finishes.** The collector writes the maker's finishes in
`collection.finishes[]`, with each one's name, code and swatch, and leaves `collection.colours[]` empty; the sidecar's
`options` is `finishes`. Where the maker's pages print no finish and a document does (Aurelia's photographic
catalogue), the sidecar lists them in `printedFinishes`, with the document and its page. They become the record's
`colours[]`.

### Facts of the collection

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| Name and maker | `name`, `brand` | The series page's title; the maker's name | `collection.name` | `brand:name` | Yes | Not published |
| The trail | `category` | – | – | `category` (`taps`) | The schema requires it | – |
| One sentence | `summary` | The series introduction | `collection.intro[]`, `collection.features[]` | `copy.summary`, both languages | Yes | Not published |
| Fact lines | `facts[]` | The series page, the catalogue, the technical manual | `collection.features[]` | `facts`, both languages | No | The section «Στοιχεία και αρχεία» keeps only its files, or is left out |
| Finishes | `colours[].id`, `.name`, `.swatch` | The finishes list, the maker's finish samples | `collection.finishes[].name`, `.code`, `.swatch` | `options` (`finishes`); `printedFinishes`; `optionImages` (the proof that ties a swatch to its finish) or `untied`; `optionNames` (the Greek of a descriptive name) | No | The finishes section is left out; a finish without a sample shows the dot grid |
| Files | `downloads[]` | The downloads page | `collection.documents[].title` | `downloads[].document`, `.label` | No | Left out |

The collection's `keyFacts` (its designer, its material) and `intro` are not shown on this page (the specification,
"Fields that look alike").

### Facts of the models

The models are product records, made with their collection by the digest from `products[]` of the collected file.
What to collect for a tap product's own page is the tap product sheet's lock, which is not designed yet (D-040); until
it exists, this table is what a collector of a tap collection supplies for its products.

| The page shows | Product field | Where makers print it | The collector writes | The sidecar decides | When the source is silent |
| --- | --- | --- | --- | --- | --- |
| Name, link, picture | `name`, `slug`, `media.card` | The product page's title and its picture | `products[].name`, `.code`, `.images[].file` | `products.imageMode`, `products.items.*.alts` | No picture: a line of its name with its save button |
| Type | `type.el`, `type.en`, the English as the maker prints it | The product page's type line | `products[].type` | `products.typeLines`, `products.items.*.type`, the glossary's Greek | – (the schema requires it) |
| Group | `use[]` | The type line («washbasin mixer») | `products[].type` | `products.uses` by type line, `products.items.*.use` | «Άλλα είδη» |
| Finishes and codes | `finishes[].id`, `.name`, `.note` | The product's finish list with an article code each | `products[].finishes[].name`, `.code` | `optionNames` | No table; the model never matches a finish |
| The finish its picture shows | `finishes[].image`, `gallery[]` | The page that names the picture's finish | `products[].images[].file` | `products.items.*.finishImages[].image` | No line «Στη φωτογραφία» |
| Mounting | Key fact «Mounting» | The product's specs | `products[].specs[].label`, `.value` | `products.specs` → `specs:taps.mounting` | Read from the type where it names one; else none |
| Spout projection | Key fact «Spout projection» (else «Spout length») | The dimension drawing, the specs | `products[].specs[]` | `products.specs` → `specs:taps.spoutProjection` | Left out of the card and the filter |
| Waste | Key fact «Waste» | The specs | `products[].specs[]` | `products.specs` → `specs:taps.waste` | Left out |
| Designer | Key fact «Designer» | The product page | – | – | Left out |
| Built-in part | `scope.included` («Built-in piece: …») | The product page's code with its built-in part | – | – | The external code alone |

**What the digest writes for the models today.** It puts a product's labelled specs on the fields of `taps` through
the sidecar's `products.specs`, so mounting, projection and waste come where the maker prints them as labelled specs.
None of the four digested collections does: Fima prints only «Pieces» and «Weight» (left out), Treemme only unlabelled
icon values, Zucchetti Veloce none. The digest puts the collection's designer on the collection's `keyFacts`, not on
its products', and writes a product's parts sold separately (`products[].separate`) as `scope.separate`, never
`scope.included`. So the per-model designer and the built-in part are, today, on Nostromo's hand-kept records only;
a tap collection digested later shows neither unless the digest learns them, a change for the owner to decide
(`docs/STATE.md`, open questions). A model's finish code is printed as the maker prints it, and a finish is listed for
a model only where the maker lists it for that model.

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| `media.card` | A close view of a fitting of the series; the page's first photograph | The opener's track: 3:2 on a phone, 1:1 from 761 px, 3:2 from 1,051 px; at `position` where the record holds one | Not settled (below) | One | The scene and the fitting, never a finish the source does not name |
| `media.hero` | The series in a room; the social picture | The same track | Not settled | One, or none | The same |
| `media.portraits`, `.wide`, `.gallery[]` | Further room photographs | The same track, in that order | Not settled | Any | The same |
| A product's `media.card` | The model alone on a light ground, or its dimensioned drawing where the maker publishes no photograph (Aurelia) | 1:1, contained, multiplied onto the ground, unless the product's `imageMode` is `context` | Not settled | One per model | The model, its type and the finish photographed; a drawing named as a drawing |
| A finish's swatch | The finish's own sample | Round, contained | Not settled | One per finish | Empty: the name stands beside it |

**Smallest side worth collecting.** Not settled, as for the tile collection (open question 16 of `docs/STATE.md`).
The page draws the collection's photographs in at most 7 of 12 parts of the 1,560 px page, and a model's picture in a
quarter of it from 1,051 px; the digest writes every picture at most 1,600 px on its longest side
(`scripts/lib/digest/media.ts`).

### Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| Catalogue, price list, technical manual | The facts, the finishes, the models' codes | On request, as `downloads[]` with `status: request`, or for download where the file is held |
| A product's own files (drawings, 3D models, spare-parts sheets) | – | Not on this page; on request where the records hold them |

### Never collected

Prices, stock, delivery times, discounts and ratings; a maker's own filters (collections, designers, «new»); spare-part
lists as page content. Also, for this family: a finish read out of a photograph's light (the alt text names the scene
only), and a model given the collection's whole palette where the maker does not list the finish for it.

## 2. How the page is laid out

**Uses and finish names (D-212).** Each finish has its name under its sample, in the maker's own words in both languages, in place of the code's middle part. The samples stand in
even columns, four on a phone. It governs any differences below.

**v2 (D-182, D-183).** The layout below is the v2 design of pull request #109, without its finish study (D-183). Where an update further down (D-122 to D-125)
or the sections' table of v1 says otherwise, v2 holds:

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |
| 1 | Trail: Αρχική / the category / the name | Always | – | One line, wrapping | The same |
| 2 | Opener: the maker's link and the one `h1`, the photographs (the room first), the summary, the material and the finish count, «Δείτε τα μοντέλα» | Always | No photograph: the placeholder. One: no counter. No model: no jump | Name, photograph, text | Name and text 36%, photograph beside them |
| 3 | Page links, in the flow | Two or more sections | Left out | Wrapping row | One row |
| 4 | Models (`#products`): the count; the finishes (`#finishes`), a small row of samples, «Όλα» and each with its mark, which shows every model in the chosen finish (D-183); the finder (code, type, mounting, projection, clear); the groups of D-051, each card a link (picture, type and mark, reference, projection), its finish count opening the details dialog and its own save | At least one model | Left out with its link | Two cards across; later groups two across | Four across; a later group of two takes two columns |
| 5 | Details and files (`#documents`): the facts in the open, a technical table where the record has one, each file with its request | Facts, a table or a file | Left out with its link | Stacked | One column, at most 62 rem |
| 6 | Request band (`#enquiry`) | Always | – | The theme's | The theme's |

The finishes' row: samples of 32 px with their marks; without a model that lists a finish of the collection, the row
is a preview with nothing to choose. The standalone «Showrooms» block is gone (the frame's showrooms section follows the band). The model's details dialog
(`#quick`) holds its picture, type, mark, facts, its own finishes, the code and built-in part, «Ζητήστε πληροφορίες»,
«Στο moodboard» and «Αντιγραφή». A card in a chosen finish shows that finish's photograph only where the record holds
it, else its own photograph with «Στη φωτογραφία · …» in the HTML (D-052). Without script every model, finish and code
is in the HTML, in each card's disclosure.

**Product choices (D-125).** Keep the collection and finish controls for browsing. Save or enquire from a specific model with its chosen
finish. Keep file requests and the general form available without a collection attachment or “About” chips.

**Catalogue update (D-124).** Carry a matching finish through the card, preview, link and save. Use its own
photo where supplied. Keep the original article when the finish is ambiguous and keep separately sold parts
distinct. Leave out redundant selectors. The shared rules in `docs/design/pages/FRAME.md` and this update govern
any differences below.

**Visibility update (D-123).** Use the localised type and model as the card name with the original manufacturer
reference on its own line. Keep the fitting identifiable in the saved list. Use the shared contrast and action
hierarchy. The shared rules in `docs/design/pages/FRAME.md` and this update govern any differences below.

**Interaction update (D-122).** Each model card has its own save control. The frame updates the count and pressed
state on the first tap, including while interface text is loading. Keep the model choice local to its card.
A collection with many models has no single product action row.

One template draws every page of this family. Its files, in the data file's `layout.files`:

- `web/wp-content/themes/afoideli/inc/tap-collection.php`: the route through the filter `afoideli_family_route`, the
  page's values from the records, the structured data, and the request band's answers for these pages;
- `web/wp-content/themes/afoideli/views/tap-collection.php`: the page's main element, the proposal's markup;
- `web/wp-content/themes/afoideli/assets/css/tap-collection.css`: the proposal's sheet and the build's rules of D-055;
- `web/wp-content/themes/afoideli/assets/js/tap-collection.js`: the finder, the details and the photographs, reading
  only the page's HTML.

They call the tile collection's helpers in `inc/tile-collection.php` (the trail, the head, the band's island, the file
key and others), which are that lock's and are not changed here: a change to those under the tile collection's lock
reaches this page too. The filter's lines in `inc/router.php`, the line of `functions.php` that loads the file and the
block of `inc/enquiry/site.php` that asks `afoideli_tapcoll_enquiry_resolve()` are shared with other families and are
not this lock's. A new tap collection never brings a layout, a style or a script of its own.

### Sections

Phone: the proposal's layout at 390 px. Wide screen: from 1,051 px.

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |
| 1 | Trail: Αρχική › the category › the name | Always | – | The theme's shorter trail | Full |
| 2 | Photographs | Always; the dot grid with «Εικόνα σε αναμονή» without one | – | Above the introduction | Beside it, 7 to 5 |
| 3 | Introduction, finishes, actions | Always; finishes with `colours` | Finishes left out with their link; no model: no primary action | Six finishes across | Twelve across |
| 4 | Page links | Two or more sections | Left out | Sticky row | Sticky row |
| 5 | Models, finder | At least one model | Left out with its link and the primary action | Two cards across, selects two to a row | Four across, selects in one row |
| 6 | Details and files | Facts, a technical table or a file | Left out with its link | Stacked | Beside the showrooms |
| 7 | Showrooms | Always | – | – | – |
| 8 | Request band (`#enquiry`) | Always | – | The theme's | The theme's |

The model's details are a dialog (`#quick`): its picture, type, name, projection, waste, designer, its own finishes,
its code and built-in part, «Ζητήστε πληροφορίες» and «Αντιγραφή». Without script the page reads in full: every model,
its finishes and every code are in the HTML, in each card's disclosure.

### Frames and grids

| Element | Frame or grid | Token or rule of `docs/rules/design.md` |
| --- | --- | --- |
| Photographs | `--aspect-editorial`, `--aspect-model-card` from 761 px | Imagery |
| Finish swatch | Round, `--aspect-swatch`, contained | "the collection pages by family have round finish swatches" |
| Model card | `ad-card--model`, 1:1 contained | Catalogue grids: model cards two, and four from 1,051 px |
| A group of one or two | Half wide from 1,051 px (D-055) | "groups of one or two side by side" |
| Missing picture | The dot-grid frame | The site's placeholder |

### What may differ between two pages of the family

| Difference | Decided by | Values |
| --- | --- | --- |
| Which finishes can be chosen | Whether a model lists a finish of the collection (D-052) | Chosen, or a list of names |
| The finish marks | The models' codes (D-052) | A mark where every code of that finish is in three parts with one middle; none |
| The line on the finish the model photographs show | The finish whose `image` is the model's `media.card`, the same for every model (D-052) | Shown, left out |
| The groups | Products' `use[0]` (D-051) | Νιπτήρας, Μπιντέ, Μπανιέρα, Ντους, Κουζίνα, Άλλα είδη |
| The type, mounting and projection filters | The values the models hold (D-051) | Each shown with two values or more |
| A model's disclosure | Its finishes, built-in part, waste, designer | Shown, left out |
| The details and files | `facts`, `technical`, `downloads` | Shown, left out |
| The photographs | `media` | One to any; the dot grid |

No template tests a record's id, its slug or its brand. This lock has no slot.

### Shared parts

The header, the menu, the footer, the shortlist, the showrooms and the request band (`views/enquiry-band.php`) are
the frame's. The tile collection's helpers are the tile collection's lock's.

## 3. How it is published and found

### The road

The same for every family (`docs/runbook.md`, "Changing the catalogue"). This family adds no template work: a
collection whose record has `category: taps` gets this page when it is imported and published (D-050), and its
products appear on it as its models. Its records are made by `npm run digest`, as part 1 says. A collection of another
category keeps the page it has.

### Before a record is published

| The record holds | Why |
| --- | --- |
| `name`, `brand` | The `h1`, the maker's link, the title, the trail and the structured data |
| `summary.el`, `summary.en` | The sentence under the name and the description |
| `media.card.src`, `.alt.el`, `.alt.en` | The opening photograph, its alt text, and the social picture where there is no hero |

All six tap collections hold these on 14 December 2026; none is published yet, so `npm run locks:check` has held them
on no published record. A model is shown where its product has a WordPress page in the page's language. A record
with `flags`, or whose `status` is not `published`, is marked `noindex` whatever it holds, and the theme's stage
decides too (below).

### What the page gives a search engine

The build's checks are those of pull request #24 (`docs/STATE.md`, "Checked, and how"; the specification,
"Verification and handoff"): a test site with all records imported, all six collections requested in both languages,
with and without script, and the pilot and Treemme Aurelia, the record that holds least, read for their head and
outline.

| Output | Rule for this family | Built from | State |
| --- | --- | --- | --- |
| Title | `{Name} · {Brand} · Αφοί Δελή`, in English `· Afoi Deli`; `seo.title` replaces it (no tap collection has one). The tile collection's code (`afoideli_tc_head()`, D-053) | `name`, the brand's `name`, `seo.title` | Verified on all six, both languages. Not answered in words: open question 8, D-058 |
| Description | `seo.description` when supplied, otherwise `summary` | `summary`, `seo.description` | D-125 |
| The one h1 and the headings under it | `h1` the name; `h2` «Φινιρίσματα (N)», «Μοντέλα N», «Στοιχεία και αρχεία», «Showrooms», the band's; `h3` a group; `h4` a model; in the HTML before any script | `name`, the sections | Verified on all six, both languages |
| Canonical address and the page's other language | The page's own address without a query, also with a choice's query; `hreflang` `el`, `en` and `x-default` (the Greek) | `slug` | Verified on all six |
| Indexing and the sitemap | `noindex, nofollow` (robots meta and `X-Robots-Tag`) unless the theme's stage is `production` and the record is `published` with no `flags`. A choice's address never in the sitemap. In the sitemap: published tap collections, both languages, no query | `status`, `flags`; the theme's stage (`afoideli_stage()`) | `noindex` verified on staging. The production case has not been seen; which setting decides is open question 18. Sitemap decided: it does not exist yet |
| Structured data | The tile collection's `CollectionPage` and `BreadcrumbList`, and an `ItemList` of the models as `mainEntity`, each a `ListItem` with its name and page address, in the page's order. No `Product`, `Offer`, price, availability, rating, GTIN or code (D-053) | The records | Verified as far as this: it parses and was read against the page on all six. No validator has run. Not answered in words (D-058) |
| Pictures | `img` with `width`, `height` and alternative text; the first photograph loaded at once, the others lazily. `og:image` `media.hero`, else `media.card` | `media`, product `media.card` | Verified on all six |
| Links to the page and from it | The brand, the category, every model's page | `brand`, `category`, products | Verified on all six. Without Polylang Pro an English link to a page the theme does not draw answers 301 to the Greek page |
| `llms.txt` | Not this family's: the site's, later | – | Decided: it does not exist yet |

The facts are in the HTML the server sends. Verified: every model link and every finish code of each record (434,
715, 377, 0, 186 and 1,080; Aurelia's models list no finish).

### The questions the page answers

| A visitor or an answer engine asks | Answered by | From the field | When the field is empty |
| --- | --- | --- | --- |
| Who makes it and what is it? | The trail, the opener | `brand`, `category`, `name`, `summary` | Not published |
| Which finish is in the room photograph? | Nothing: the alt text names the scene | `media.*.alt` | Never inferred from the light |
| Which models come in a finish? | The finishes and each model's table | `colours`, product `finishes` | A model without finishes never matches a finish |
| Which fitting fits my mounting and reach? | The groups, the type, the projection line | Product `use`, `type`, key facts | Unknown projections are left out of the filter |
| Which references go together? | The model's table and its built-in part | Product `name`, `finishes[].note`, `scope.included` | The external code alone |
| Does it include a waste? Who designed it? | The model's details | Product key facts | Left out |
| What can I request? | The files and the band | `downloads`, `enquiry` | Left out |
| Can I keep or share the choice? | Save, copy, the address | – | The copy falls back to selected text |

### After it is live

Not settled, as for the tile collection (open question 17 of `docs/STATE.md`). The form suggests: the page at 390 and
1,440 px in both languages, its title and description, its structured data in a validator, and its place in the
sitemap, once for each new tap collection. No validator has been reached from the build's machine, and the sitemap
does not exist yet.

## 4. What loads when, and its budgets

Declared on D-115, as the page stood when it was built: this family predates the rules of `docs/rules/performance.md`
(D-103) and is in its "Older pages to follow up". Bounding what it reads is that follow-up, by the owner's decision in a
pull request of its own; D-115 changed no page.

### The data it reads

At a request: the collection's record (one read), its maker's record, each product of the collection in the page's language (its post, then its record, one read each: the collection's size bounds them), the category's name from its term, and the band's two showrooms.

### The first HTML, and what comes later

| In the first HTML | Fetched when asked |
| --- | --- |
| The head; the trail and heading; the gallery; the facts; the finishes; every model with its codes; the filters; the files; the band | Nothing: the filters, the finish chosen and the request are the page's own script on what the HTML holds |

### When data is missing

| Missing | The page |
| --- | --- |
| A picture | The theme's «Εικόνα σε αναμονή» |
| Facts, files, a group of models | Left out |
| The plugin inactive | The address falls back to what served it before |

### Caches

The page does not depend on the address's query. The import empties the object cache. Nothing personal enters the page.

### Pictures (D-121)

Every picture of the store is printed with `srcset` (its widths of `inc/pictures.json` and itself) and the `sizes` of
its slot, by the base's `afoideli_family_srcset_attrs()`; `src`, `width`, `height`, `alt`, the frames and the crops are
as before. The first picture loads at once (`fetchpriority="high"`, its `sizes` without `auto`); every other is lazy,
its `sizes` led by `auto`. A swatch named by its path alone, whose width the record does not give, asks for the widths
every picture has (320 and 640) and the picture itself. The `sizes` below are written in `afoideli_tp_sizes()` (`inc/tap-collection.php`); the widths drawn were
measured in Chrome at 390, 768 and 1440 px on `/collections/zucchetti-veloce/` on 18 December 2026 (a sweep from 320 to 1920 px holds every
`sizes` within 2% under and 2% over what is drawn, but a fixed small size, which is a ceiling).

| Slot | Drawn at 390 / 768 / 1440 px | `sizes` |
| --- | --- | --- |
| The gallery's photograph (`.s-view`), v2 | 390 / 407 / 776 | `(max-width: 760px) 100vw, (max-width: 1560px) 54vw, 840px` |
| A finish's disc (`.no-finishes`), a swatch, D-183 | 32 / 32 / 32 | `36px` |
| A model's card | 172 / 356 / 306 | `(max-width: 760px) calc(50vw - 23px), (max-width: 1050px) 46.4vw, (max-width: 1542px) 21.4vw, 330px` |

The page has no preload of a picture, as before. The viewer, a model's quick view and the finish's picture in the dialog show the picture itself.

**Finish selection (D-126).** For a documented alternate finish, use the cleared photograph and the responsive candidates printed for that finish. Replace the dimensions and alternative text together with the picture. Clearing the choice restores the original candidates and sizes. The quick view uses the full file. Verify the default, XP21 and reset states of ZOX5760 in both languages.

### Budgets and tests

The page type's budgets (`config/budgets.json`, `collection`): 300,000 B of HTML, 75,000 B gzip, 3 queries that read a record, 60 queries. Measured on 18 December 2026 with
`scripts/perf/measure.mjs` on the test site, the catalogue of that day:

| Page | Measured |
| --- | --- |
| `/collections/zucchetti-veloce/` | 361,780 B, 22,329 B gzip, 122 queries, 56 that read a record |
| `/collections/zucchetti-octo-x/` | 147,629 B, 14,769 B gzip, 80 queries, 35 that read a record |

v2 (D-182), 20 December 2026, the catalogue of that day, five runs, on a local MariaDB site:

| Page | `main` at `95b1490` | v2 |
| --- | --- | --- |
| `/collections/fantini-nostromo/` | 268,072 B, 22,525 B gzip, 102 queries, 46 that read a record | 257,604 B, 22,757 B gzip, 102, 46 |
| `/en/collections/fantini-nostromo/` | 253,794 B, 20,598 B gzip, 102, 46 | 238,689 B, 20,766 B gzip, 102, 46 |
| `/collections/zucchetti-veloce/` | 432,435 B, 26,782 B gzip, 122, 56 | 397,448 B, 25,883 B gzip, 122, 56 |
| `/collections/treemme-aurelia/` | 91,395 B, 13,818 B gzip, 42, 16 | 83,010 B, 13,188 B gzip, 42, 16 |

Where a number is over its budget, the page is as it was built; it is the follow-up named above, not a new exception.

| Test | Holds |
| --- | --- |
| `tests/wp/corpus.mjs` | Every page of the family, in both languages and with the queries its address accepts, against a capture: a change that must not change a page is proved by it (D-115) |
| `tests/content/integrity.test.ts` | The records the page reads hold their references |
| `tests/wp/suites/tap-collection.mjs` | v2 (D-182, D-183): the pilot's server HTML in both languages (no finish study, the finishes' row inside the models, E013B's codes, every model and finish row, the finder's keys, the saves, the files, the head), every tap collection in both languages, the budgets |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- tap-collection --decision=D-NNN --note="what changed"`. The data file keeps the history.

## The interface rules (D-218, 23 December 2026)

The owner's interface rules (`docs/rules/design.md`) hold on this family. Where a line above says otherwise about words,
labels, counts or lines, this part wins.

The brand's logo under the name; the finishes and the filters stand above the products they change. Removed: the quick view on cards, the collection's own chips, codes repeated on a card, numbers.
