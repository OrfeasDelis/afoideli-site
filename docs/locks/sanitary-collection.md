# Lock: sanitary collection page

The page of each collection of the category `sanitary`: the room, the collection's identity, its products by
installation and finish, and its files to request. Designed by GPT on Ceramica Cielo's Itaca, with the companion of
all four sanitary collections (#49); Cielo is the reference for every later sanitary maker (D-109).

| Item | Entry |
| --- | --- |
| Pages | `/collections/<slug>/` and `/en/collections/<slug>/`, and `…/page/<n>/` for a later batch of products |
| Records | `collection`, category `sanitary`; the page lists the collection's products through the family's listing tables |
| Pilot | Ceramica Cielo Itaca (`ceramica-cielo-itaca`); also built on Enjoy, Teseo and Ceramica Flaminia App |
| Specification | `docs/design/pages/SANITARY_COLLECTION.md` |
| Approved | Design: pull request #49, merged by the owner on 16 December 2026 with his brief («In general make the browsing feel more natural. The main browsing anchor is type of installation, then finish, then collection, then brand»), D-109. Build: pull request #53, merged by him on 16 December 2026 at 23:41 Athens time, merge commit `8ca9033` (carried to `main` by this lock's pull request); his word after it, "52 and 53 are merged" (D-110) |

## 1. What to collect

For every later sanitary collection, whatever its maker. A collector reads this before opening a maker's site, with
`scraping/README.md`; the product's own facts are `docs/design/collect/sanitary.md` until the product page is locked.
The rules below are what Cielo taught (D-108, D-109): they hold for every maker.

### The sanitary rules, learned on Cielo

1. **Installation is the maker's word.** Each product's `kind` (`wc`, `bidet`, `basin`, `vanity`, `seat`,
   `fitting`, `bath`) and `mounting` come from its name, type line or specs, with the printed words as proof
   (`sidecar:products.items.*.classification`, D-100), never from a picture. A washbasin sold with its cabinet is a
   `vanity`: the cabinet's mounting is not the basin's. A piece the maker states in two ways (EJVA, floor-standing and
   back to wall) takes both. Left out where the maker is silent: the piece is then shown by its sub-category.
2. **A finish belongs to a part and a material.** Keep the heading the maker prints over each list of finishes and the
   part it is for (Cielo: «Φινιρίσματα κεραμικού νιπτήρα», «Lacquered cabinet finishes», «Wooden cabinet finishes»,
   the towel rail's): it becomes `finishes[].group`. The page reads the material from the heading's words, in either
   language: lacquer, wood, towel rail; a glaze heading, or none, is the piece's own ceramic. A heading that names no
   material for a part that is not ceramic is a problem for the sidecar, never guessed.
3. **Each finish is the maker's own round sample.** Collect the maker's sample picture of each finish as published,
   whole, at its published size (Cielo 500 × 500 px, Flaminia 300 × 300 px, both a disc with white corners): the page
   shows it in a circle and trims its narrow margin itself (D-108). Never a painted colour, a crop of a room
   photograph, a swatch of another maker or of another part (a lacquered Talco is not the ceramic Talco's sample).
4. **Only the finishes the maker lists for that product**, never the collection's palette for every piece: Enjoy's
   back-to-wall WC and bidet offer 9 of its 25.
5. **A finish's photograph is tied by evidence.** Where the maker shows the piece in a finish (Cielo's captions,
   «Wall-hung WC, rimless, Agave»), `finishes[].image` is that picture's place in `gallery`, counted from 0, with the
   proof (`sidecar:products.items.*.finishImages[]`). Check each against its caption before a record is published:
   Itaca's 16 hand-kept positions were each one place off and were corrected by their captions (D-109). A room
   photograph of the piece in another finish never stands in.
6. **A room photograph of a product is the collection's too** when its caption names the piece and none of its
   finishes (Itaca's «Νιπτήρας με κολώνα»): the page shows up to three after the collection's own. Caption every room
   photograph you collect.
7. **Codes as printed.** One code in «Code» or «Article codes»; a product with several (overflow, tap hole, left or
   right) keeps them as the maker prints them, one key fact per line, label and value («Left, article codes»). A
   finish's own code, where the maker prints one per finish (Flaminia «AP118GARG»), is that finish's `note`. Cielo
   prints none: a swatch file's letters are not a code.
8. **Sizes as printed.** «cm 53 x 37 x 26 h» in «Dimensions»; a vanity's in «Cabinet dimensions». Never a sum, a
   conversion or a size read off a drawing.
9. **Every product of the series.** Count the maker's list against what was collected (Enjoy's collector read 12 of
   21); a closed page (Cielo's configurator) is no evidence that a piece or a finish was dropped.

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| Name, maker | `name`, `brand` | The series page's title | `collection.name` | `brand:name` | yes | Not published |
| Category, sub-category | `category`, `sub` | The maker's menu | – | `category`, `sub` | – | The category alone in the trail |
| Description | `summary` | The series text | `collection.intro[].text` | `copy.summary` | yes | Not published |
| The collection's text | `intro`, `facts[]` | The series page | `collection.intro[].text`, `collection.features[].text` | `copy.intro`, `facts` | – | Left out; the summary stands in |
| Designer | `keyFacts[]` «Designer» | «design …» on the series page | `collection.designer` | – | – | No designer line |
| The palette's order | `colours[].name`, `.note` | The finish chart | `collection.finishes[].name`, `.group` | `options` | – | The products' order |
| Each product, by installation | the products' `kind`, `mounting`, `subs` | Name, type line, specs | `products[].name`, `.type`, `.specs[]` | `products.items.*.classification` | – | Its sub-category; else a complementary piece |
| Each product's finishes | the products' `finishes[].name`, `.swatch`, `.group` | The product's finish lists, under headings | `products[].finishes[].name`, `products[].finishGroups[].heading` | `optionImages`, `optionNames`, `products.finishGroups` | – | No palette entry |
| A finish's photograph | the products' `finishes[].image` → `gallery[]` | Captions that name a finish; a configurator | `products[].images[].file`, `.caption` | `products.items.*.finishImages[]` | – | The product's own picture, «Ενδεικτική φωτογραφία» |
| Size, code | the products' `keyFacts[]` | The product page, the sheet | `products[].code`, `products[].specs[]` | `products.specs` | – | Left out |
| Files | `downloads[]`; the products' `downloads[]` | Catalogue, technical sheet, instructions, 2D/3D | `collection.documents[].title`, `products[].documents[].title` | `downloads[]`, `products.documentTitles` | – | Left out |

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| `media.hero` | A room with the series | The gallery's, 16:9 on a phone | 1600 px | One | The room and the pieces a caption names |
| `media.portraits`, `.wide`, `.gallery[]` | More rooms with the series | The gallery's | 1600 px | Any | As the hero |
| `media.card` | A close-up of the series | The collection's disclosure, cover | 1600 px | One | What it shows |
| A product's room photograph | The piece in a room, captioned | The gallery's | 1080 px | Up to three are shown | The piece; its finish where the caption names one |
| A finish's sample | The maker's round sample | A circle | 300 px | One per finish | Empty: its name stands beside it |
| A product's `media.card` | The piece alone on a plain ground | 1:1, contained | 800 px | One | The piece and its view |

### Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| The series catalogue | The finishes, the versions | On request, from the collection's disclosure |
| A product's technical sheet, instructions, care sheet, 2D and 3D archives | Codes, sizes, versions | On request, from the product's disclosure |

### Never collected

Prices, stock, delivery times, discounts and ratings; a maker's own filters; pieces per pallet; the page's head texts.

## 2. How the page is laid out

**Product choices (D-125).** Keep the collection for browsing and Save on individual products. Keep the general form, file requests and
showroom booking available without attaching a collection or showing “About” chips.

**Catalogue update (D-124).** Keep fit and finish choices that affect the results. Pass the selected finish to
the corresponding part on a paired product, leaving any undecided part open. Retain the selected view and usable
filters in links. The shared rules in `docs/design/pages/FRAME.md` and this update govern any differences below.

**Visibility update (D-123).** Use the shared product card hierarchy and keep the selected fit and comparison
details readable on phones. Retain the collection’s compatibility choices and results when switching between
views. The shared rules in `docs/design/pages/FRAME.md` and this update govern any differences below.

**Interaction update (D-122).** Clearing the last filter restores the original list even when an older response
arrives later. A request for more pieces keeps the current cards on failure and moves focus to the first new piece on success.

One template draws every page of this family: `inc/sanitary-collection.php`, `views/sanitary-collection.php`,
`views/sanitary-collection-card.php`, `assets/css/sanitary-collection.css`, `assets/js/sanitary-collection.js`, with
the plugin's mapping `inc/listing/families/sanitary-collection.php`. A new collection never brings a layout, a style or
a script of its own.

### Sections

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |
| 1 | Trail | Always | – | Collapsed to the parent | Whole |
| 2 | Room | A photograph exists | Left out | First, swiped, 16:9 | Five twelfths beside the identity |
| 3 | Identity: maker, name, designer | Always; the designer when recorded | The designer line | Below the room | Beside the room |
| 4 | Installation rows | Script runs and a product has an installation | Hidden | Labels beside the fixture, stacked below 390 px | A quarter and three quarters |
| 5 | Category link | Always | – | One line | One line |
| 6 | Toolbar and palette | Always; Finish when the collection has a finish | Finish leaves | Count and search, three controls below | One line |
| 7 | Products | A product exists | «Δεν βρέθηκαν προϊόντα.» | Two columns | Four from 1051 px |
| 8 | The collection's disclosure | Always | Each part left out when empty | Photo above text | Five and seven twelfths |
| 9 | Request band | Always | – | The frame's | The frame's |

### Frames and grids

| Element | Frame or grid | Token or rule of `docs/rules/design.md` |
| --- | --- | --- |
| Room photographs | `--aspect-editorial`, `--aspect-gallery` from 761 px | Design rules, images |
| A product's picture | 1:1, contained on a light ground (`data-light`); a finish's photograph covers, bottom-aligned | `ad-media--1x1`, `ad-media--contain` |
| A finish's sample | A circle, `--space-8` in the palette, `--size-icon-sm` in the strip, scaled 1.05 | D-108 |
| Products | 2 columns, 4 from 1051 px | `--s-row`, `--gap-tight` |
| Save | The + of every product card, a check when saved | The proposal's "Rules this changes" |

### What may differ between two pages of the family

| Difference | Decided by | Values |
| --- | --- | --- |
| Which installation rows and choices show | The products' `kind`, `mounting`, `subs` | The mapping's `fit` values |
| Whether a palette shows, its materials | The products' `finishes[]` and `group` | Ceramic, lacquer, wood, towel rail |
| A card's name | Whether the collection's types tell its products apart | The type, or the name |
| Room photographs | `media`; the products' captioned room photographs | None to many |
| The trail's sub-category | `sub` | A sub-category of the category, or none |

No template tests a record's id, its slug or its brand: no slot.

### Shared parts

The header, the menu, the footer, the request band, the save list and the listing client are the frame's. This lock
does not restate them.

## 3. How it is published and found

### The road

As every family (`docs/runbook.md`, "Changing the catalogue"). This family adds: `wp afd import` builds its listing
tables itself (`sanitary-collection: build n published`); `wp afd listing status` must say current.

### Before a record is published

| The record holds | Why |
| --- | --- |
| `name`, `brand` | The `h1`, the title, the maker's line |
| `summary.el`, `summary.en` | The description, and the collection's text when it has no `intro` |
| `media.card.src`, `media.card.alt.el`, `media.card.alt.en` | The close-up of the disclosure, the card on the category, the social picture after the hero |

### What the page gives a search engine

| Output | Rule for this family | Built from | State |
| --- | --- | --- | --- |
| Title | `seo.title`, else «name · maker · Αφοί Δελή»; a later batch says which | `seo.title`, `name`, the maker | built |
| Description | `seo.description`, else `summary` | `seo.description`, `summary` | built |
| The one h1 and the headings under it | `h1` the name; `h2` the count, «Η συλλογή», the band's; `h3` «Φινιρίσματα», each product, «Αρχεία» | The record, the cards | built |
| Canonical address and the page's other language | Its own; `el`, `en`, `x-default` where published in both; a later batch where the other language's is as long | The posts of the record | built |
| Indexing and the sitemap | Not before production, nor a record not `published` or flagged; the sitemap is the site's | `status`, `flags[]` | built; sitemap decided |
| Structured data | CollectionPage, BreadcrumbList, the ItemList of the products the page shows with `numberOfItems`; nothing sold | The record, the cards | built |
| Pictures | The first room photograph preloaded, high priority; the rest lazy; the record's alt text | `media`, the cards | built |
| Links to the page and from it | From the category, the maker, the search; to every product, every batch, the maker, the category | The tables | built |
| `llms.txt` | The site's as a whole | – | decided |

### The questions the page answers

| A visitor or an answer engine asks | Answered by | From the field | When the field is empty |
| --- | --- | --- | --- |
| Who makes it and who designed it? | The maker's line, the designer | `brand`, `keyFacts[]` | No designer line |
| What fits my installation? | The rows, the products' names | The products' `kind`, `mounting` | The products by sub-category |
| What finishes exist, for which part? | The palette by material | The products' `finishes[]`, `group` | No palette |
| Is the photograph of the chosen finish? | The card's line, «Ενδεικτική φωτογραφία» otherwise | `finishes[].image` | The product's own picture, labelled |
| Which code, size and files? | The card and its disclosure | `keyFacts[]`, `downloads[]` | Left out |
| Can I ask about an exact combination? | The form, with the piece, code, finish and file | The cards | General contact only |

### After it is live

For each new collection: the page at 390 and 1440 px in both languages, its title and description, its structured
data in a validator, its installation counts against the maker's list, every finish sample round and the maker's.

## 4. What loads when, and its budgets

### The data it reads

At a request: the collection's record (one read), its card and a bounded slice of its products from the listing
tables, its installation and finish choices (`afoideli_listing_all_choices`, at most 100 and 200), and the band's two
showrooms. At import, the mapping reads the fields of `listing.reads`. No request reads a product's record.

### The first HTML, and what comes later

| In the first HTML | Fetched when asked |
| --- | --- |
| The head, the room, the identity, the installation rows, the collection's palette (one collection's finishes, bounded) | The cards, count and possible finishes of a selection (installation, finish, code), a batch at a time |
| One `batch` (24) of the collection's products, eight shown | The rest of a list, at most 48 a request |
| A plain link to the next batch | Every sanitary collection and maker, with those that hold the selection, after the page has loaded |

### When data is missing

| Missing | The page |
| --- | --- |
| A photograph, a sample | The theme's «Εικόνα σε αναμονή»; a sample keeps its name |
| A designer, intro, facts, files | Left out |
| A product with no installation | Listed by its sub-category, or as a complementary piece |
| A collection with no product | The count 0 and «Δεν βρέθηκαν προϊόντα.» |
| The family's tables not built, the plugin inactive | The address falls back to what served it before |
| A request that fails | «Η φόρτωση δεν ολοκληρώθηκε. Δοκιμάστε ξανά.» in the count's place; the page keeps what it shows |

### Caches

A new build changes the page's `data-build`, which every request sends, so no kept answer is read for a newer
catalogue; the import empties the object cache. Nothing personal enters an answer.

### Pictures (D-121)

Every picture of the store is printed with `srcset` (its widths of `inc/pictures.json` and itself) and the `sizes` of
its slot, by the base's `afoideli_family_srcset_attrs()`; `src`, `width`, `height`, `alt`, the frames and the crops are
as before. The first picture loads at once (`fetchpriority="high"`, its `sizes` without `auto`); every other is lazy,
its `sizes` led by `auto`. A swatch named by its path alone, whose width the record does not give, asks for the widths
every picture has (320 and 640) and the picture itself. The `sizes` below are written in `afoideli_sancol_sizes()` (`inc/sanitary-collection.php`); the widths drawn were
measured in Chrome at 390, 768 and 1440 px on `/collections/ceramica-cielo-enjoy/` on 18 December 2026 (a sweep from 320 to 1920 px holds every
`sizes` within 2% under and 2% over what is drawn, but a fixed small size, which is a ceiling).

| Slot | Drawn at 390 / 768 / 1440 px | `sizes` |
| --- | --- | --- |
| The gallery's photograph (`.ic-photo`); the head's preload | 354 / 291 / 546 | `(max-width: 760px) calc(100vw - 36px), (max-width: 1050px) calc(37.9vw + 1px), (max-width: 1556px) calc(37.8vw + 2px), 590px` |
| The detail's photograph (`.ic-detail`) | 354 / 291 / 546 | `(max-width: 760px) calc(100vw - 36px), (max-width: 1050px) calc(37.9vw + 1px), (max-width: 1556px) calc(37.8vw + 2px), 590px` |
| A finish's chip (`.ic-chip`), a swatch | 17 / 17 / 17 | `48px` |
| A model's card | 172 / 356 / 323 | `(max-width: 760px) calc(50vw - 23px), (max-width: 1050px) 46.4vw, (max-width: 1560px) calc(22.4vw + 1px), 350px` |

A card's `data-photos` tuples gain a fifth member, the finish photograph's srcset, which the script sets with the photograph. The viewer shows the picture itself.

**Finish selection (D-126).** Each finish radio keeps its part identifier alongside the responsive chip. Choosing only the basin finish on a basin and cabinet must preserve that partial selection on the product page and in the saved list.

### Budgets and tests

The collection page type's budgets (`config/budgets.json`): HTML 300,000 bytes and 75,000 gzip, 3 record reads, 60
queries. Measured on 16 December 2026 with `scripts/perf/measure.mjs` on the local site, 8 runs: Itaca 108,183 bytes,
14,225 gzip, 24 queries, 3 record reads, warm p75 25 ms; Enjoy 73,477, Teseo 75,212, App 82,608 bytes, each 3 record
reads.

| Test | Holds |
| --- | --- |
| `tests/php/sanitary-collection.test.php` | The mapping's rules on small records: installation, the vanity, a piece with no kind, the palette and its order, a finish's photograph and code, sizes and codes, the card's name, the order, the collections' order, the room photographs |
| `tests/wp/suites/sanitary-collection.mjs` | Every collection's page in both languages; Itaca's choices; a new collection of 26 products, its second batch, its sequence by plain links without script, its head and structured data; a change; the budgets; a retirement |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- sanitary-collection --decision=D-NNN --note="what changed"`. The data file keeps the history.

## The interface rules (D-218, 23 December 2026)

The owner's interface rules (`docs/rules/design.md`) hold on this family. Where a line above says otherwise about words,
labels, counts or lines, this part wins.

The brand's logo, the designer, then the products; the text and the files are one open section. Removed: captions and numbers of the gallery, folds inside cards, the visit button.
