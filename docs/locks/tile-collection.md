# Lock: Tile collection page

**Locked** on 13 December 2026, version 1 (D-037). It records the page as the owner merged it in pull request #12, and
binds every later tile collection once the pull request that pins it is merged.

The points pull request #12 left for him are not answered. They hold as built until he answers, and an answer changes
this lock by a decision and a new pin: the title and description patterns (open question 8 of `docs/STATE.md`); the
caption under the photographs without «Δάπεδο»; the opening sentence; the order of the product cards; the heading
«Διακοσμητικά και ειδικά τεμάχια»; the structured-data type; the short names in a selection's address (D-036); the
record fields of D-028 and D-029; the build's choices of D-030 to D-035. The lines below that state the title and
description, the caption, the opening sentence, the product cards and the structured-data type say "not confirmed by
the owner".

This family draws the page of every collection whose record has `category: tiles`, in Greek and in English. It was
designed on Florim SensiTerre.

| Item | Entry |
| --- | --- |
| Pages | `/collections/<slug>/` and `/en/collections/<slug>/` |
| Records | Collection records with `category: tiles` (148 today), and the product records whose `collection` is one of them, for their cards |
| Pilot | Florim SensiTerre, `florim-sensiterre` |
| Specification | `docs/design/pages/TILE_COLLECTION.md` |
| Approved | The design: pull request #10, merged 13 December 2026, "I'd go with gpt's approach. So go with that" (D-027). The build: pull request #12, merged by the owner on 13 December 2026 at 21:06 Athens time (19:06:39 UTC), merge commit `1fc9af4`. He gave no words about the page and left no comment or review: the merge is the approval (D-037) |

## 1. What to collect

For every later tile collection. A collector reads this before opening a maker's site. The data file lists the paths.

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| Name and maker | `name`, `brand` | The collection page's title | `collection.name` | `name` only to drop a collector's remark | Yes | Not published |
| One sentence | `summary` | The introduction | `collection.intro[]`, `collection.features[]` | `copy.summary`, both languages | Yes | Not published |
| Introduction | `intro` | The introduction | `collection.intro[]` | `copy.intro` | No (the schema requires it; this page does not show it) | – |
| Designer and other key facts | `keyFacts[]` | «Design:», the catalogue | `collection.designer` | `keyFacts` | No | Left out |
| Fact lines that are sentences | `facts[]` | The maker's pages and documents | – (the digest holds each line to the words `collected.json` prints: no prestige, no measure the source does not print) | `facts`, both languages | No | Left out. A count or a measure is never shown here (the specification, "The facts list") |
| Thickness | `thickness[]` | The size table | `collection.sizes[].thickness` | – | No | Left out |
| Uses | `applications[]` | The catalogue's surfaces table, captions | `collection.applications[]` | `applications[].as` | No | Left out |
| Colours | `colours[]` | The colour cards | `collection.colours[].name`, `.swatch` | `optionImages` with proof | No | The palette is left out |
| Base colour of each colour | `colours[].base` | The headings the colour cards stand under | `collection.colours[].group` | `bases` with proof | No | The palette is not grouped |
| The article a photograph shows | `media.*.shown[].code`, `.ref` | The maker's list of what each photograph shows, by article title | `collection.images[].shown[]`, `collection.articles[]` | `media.*.pictured` with proof | No | A caption of printed text, or none; the page opens on the first code |
| Texture of each colour | `colours[].texture` | The catalogue's list of surfaces or textures | `collection.features[]` and wherever the name is printed | `textures`: each name, its colours, the proof | No | The tables are not split by texture. Never read out of a colour's name |
| Surfaces | `surfaces[]` | The size table | `collection.surfaces[].name` | `surfaces[].id` | No | One group without a heading |
| Sizes, thicknesses, codes | `formats` | The size and code tables | `collection.sizes[]` | `withheld` for a disputed code | No | The tables are left out |
| Technical results | `technical` | The technical sheet | `collection.technical[]` | `technical` | No | Left out |
| Files | `downloads[]` | The documents of the page | `collection.documents[]` | `downloads[].label` | No | Left out |

The product cards read the product records of the collection (`collection`, `slug`, `name`, `type`,
`formats[0].thickness`, `media.card`). What a product record needs is the product sheet's lock, which does not exist
yet; until then a product is collected as `scraping/README.md` says.

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| `media.hero` | A room with the collection, the maker's opening photograph | The room gallery, first: 3:2 on a phone and from 1051 px, 4:5 from 761 to 1050 px; `position` sets the crop | Not set (below) | 1 | A sentence by someone who has seen it, naming the tile only where the maker's list does |
| `media.card` | A room or the material | The room gallery, second; the listings' card | Not set | 1 | The same |
| `media.gallery[]` | Every further room photograph the maker publishes (D-023) | The room gallery, after the hero, the card, the portraits and the wide photograph | Not set | All | The same |
| `media.*.shown[]` | What a room photograph shows, from the maker's own list for it: each entry as printed, the article's code where exactly one article carries the title, no role unless the source prints one (D-029). The caption without a role is not confirmed by the owner | The caption under the photographs; the first selection | – | Every entry | – |
| `colours[].swatch` | The colour, as the maker's own material picture | A 4:5 slab, a round swatch, a 4:5 material picture | Not set | One per colour | Empty in the palette; «base · texture» as the material picture |

**The smallest side is not set.** No rule names one, and the template does not decide it: it scales any picture into
its frame. The largest the template draws are the room photographs, across the opener, and the material picture,
which its markup sizes 480 by 600 (`views/tile-collection.php`). The digest fits each photograph inside 1600 px
(`scraping/README.md`), which is a largest size, not a smallest. For the owner to set, if he wants one.

### Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| Catalogue | Codes, textures, uses | On request, until files are served |
| Technical sheet | The technical table | On request |
| Certificates, declarations | Sources only | No |

### Never collected

Prices, stock, delivery times, discounts and ratings; a maker's own filters; awards.

## 2. How the page is laid out

One template draws every page of this family. Its files, in the data file's `layout.files`:
`web/wp-content/themes/afoideli/inc/tile-collection.php` (the route, the model, the head, and what the request band
names for these pages), `web/wp-content/themes/afoideli/views/tile-collection.php` (the page's main element),
`web/wp-content/themes/afoideli/assets/css/tile-collection.css` (its sheet) and
`web/wp-content/themes/afoideli/assets/js/tile-collection.js` (its script: the photographs, the colours, the tables,
the selection, the requests). The request band (`views/enquiry-band.php`) is the frame's and not in this lock. A new
collection never brings a layout, a style or a script of its own.

### Sections

In the order of the specification, "Layout and information", which has each section's pieces and fields.

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |
| 1 | Breadcrumb | Always | – (no `sub`: the trail goes from the category to the name) | The theme's shorter trail with «…», above the photographs | The whole trail |
| 2 | Opener: room gallery | At least one picture with a file | No picture: the theme's placeholder «Εικόνα σε αναμονή». One picture: no count and no arrows | First, swiped or moved by the arrows | Beside the introduction |
| 2 | Opener: introduction (maker, the one `h1`, the sentence, the facts, the two actions). The sentence is the record's `summary`, not confirmed by the owner | Always; the facts list when it has a row | The facts list is left out when empty | Under the photographs | Beside them |
| 3 | Page links | Each link when its section shows; the row when two or more links remain | Fewer than two links: no row | Held under the header; the row scrolls sideways | Held under the header |
| 4 | Colours and textures | At least one colour | No colour: the section and its link are left out | Three slabs across; «Λεπτομέρεια» opens the swatch whole | Six slabs across; the material picture beside the tables |
| 5 | Sizes and codes | `formats` has a row | No row: the tables, the comparison and the selection are left out; the sentence under them stays | The selected view in three columns; the comparison scrolls in its region with the size column pinned | Beside the material picture; the comparison across the width |
| 6 | Decors and special pieces. The heading and the order of the cards are not confirmed by the owner | At least one product | No product: the section and its link are left out | Two cards across | Four cards across from 1051 px |
| 7 | Technical data and files | `technical` or `downloads` | Neither: the section and its link are left out | The property column pinned; the table scrolls in its region | The same, wider |
| 8 | Showrooms | Always: the frame's block | – | After the technical section, in the same part of the page | The same |
| 9 | The request band | Always: the frame's band | – | The frame's | The frame's |

### Frames and grids

From the family's sheet, `assets/css/tile-collection.css`, and the tokens of `docs/rules/design.md`.

| Element | Frame or grid | Token or rule of `docs/rules/design.md` |
| --- | --- | --- |
| Room photographs | One photograph to a view, in a row that snaps: 3:2 on a phone and from 1051 px, 4:5 from 761 to 1050 px | `--aspect-editorial`, `--aspect-gallery` ("gallery stage 4:5, editorial 3:2") |
| Opener | One column on a phone; photographs and introduction 1.25 to 1 from 761 px, 7.5 to 4.5 from 1051 px | "phones to 760px … wide layouts from 1051px" |
| Base-colour slabs | 4:5; three across, six across from 761 px | `--aspect-collection-card` ("the collection pages by family draw colours as 4:5 slabs") |
| Texture swatches | Round, 1:1; 44 px, 64 px from 761 px | `--aspect-swatch`, `--size-touch`, `--size-swatch-lg` |
| Material picture | 4:5; beside the tables from 761 px (columns 3 to 5, 5 to 7 from 1051 px), held in view while they scroll | `--aspect-collection-card` |
| Size tables | The comparison's size column pinned, the table scrolling inside a labelled region | The specification's, "Sizes and codes" |
| Product cards | The frame's card; two across, four across from 1051 px | The frame's card (`ad-card`, `ad-media--1x1`) |
| Technical table | At least 64rem wide, the property column pinned, scrolling inside a labelled region | The specification's |

### What may differ between two pages of the family

| Difference | Decided by | Values |
| --- | --- | --- |
| The palette grouped by base colour, the tables split by texture | Every colour has `base` and `texture` | Grouped, or flat |
| Surface groups in the tables | `surfaces[]` empty or not | Groups, or one group without a heading |
| A section shown or left out | Its fields, as the specification says | Shown, left out |
| The opener's action | `enquiry.types` holds `samples` or not | «Ζητήστε δείγματα», or «Αίτημα» |
| A colour's state | `colours[].status` | Plain, «Δεν διατίθεται» (not selectable), «Κατόπιν ερωτήματος» (no tile record has the last two today, so neither has been seen) |

No slot: no record is drawn differently by its name.

### Shared parts

The header, the menu, the footer, the request band, the showrooms block and the cards are the frame's.

## 3. How it is published and found

### The road

The same for every family: collect, write the sidecar, `npm run digest`, the pictures, `npm run check`, a pull request
whose diff of `content/` the owner reads, merge, deploy, `wp afd import`, `wp afd verify` (`docs/runbook.md`,
"Changing the catalogue"). This family adds:

- the sidecar's `bases`, `textures` and each picture's `pictured`, each with its proof, where the maker prints them
  (D-028, D-029); the digest refuses a tie it cannot prove;
- the room gallery's photographs, each with its alternative text written by a person who has looked at it (D-023);
- the preview link of the pull request imports the collections it adds or changes, at most five, so that their pages
  can be looked at before the merge (D-034).

### Before a record is published

| The record holds | Why |
| --- | --- |
| `name`, `brand` | The `h1`, the title and the structured data (`afoideli_tc_head()`, `afoideli_tc_structured_data()` in `inc/tile-collection.php`) |
| `summary` in both languages | The opener's sentence and the description (`afoideli_tc_head()`) |
| `media.card` with its file and alt text in both languages | The listings' card, and the social picture where the record has no hero (`afoideli_tc_social_picture()`); a picture with usable alternative text (`docs/design/SEO_MEDIA.md`, "Publishing checks", Media) |
| `enquiry.types` | The page's actions and the request band (`afoideli_tc_model()`) |

Two more conditions hold for every collection and are not paths the lock check reads: a record with `flags` is not
published, and a `null` technical value shows «[PLACEHOLDER]» and keeps its record from being published
(`docs/rules/content.md`). The template prints `noindex` for a record with `flags` (`afoideli_tc_head()`).

### What the page gives a search engine

As the specification's "Search and publication". Every line but the sitemap and `llms.txt` was built with the template
in pull request #12 (D-031). "Verified" names the check that was run then, on the test site. "Built" means it is in the
code and was not checked in full: each line says what was and was not checked.

| Output | Rule for this family | Built from | State |
| --- | --- | --- | --- |
| Title | `{Name} · {Brand} · Αφοί Δελή` (`· Afoi Deli` in English); `seo.title` overrides | `name`, the brand's `name`, `seo.title` | Verified: on the test site all 148 tile collections, in both languages, carry the family's title. The pattern is not confirmed by the owner (open question 8) |
| Description | `summary`, then the first fact line where it is a sentence; `seo.description` overrides | `summary`, `facts[0]`, `seo.description` | Verified on the pilot and on kronos-crush: read in the HTML against the page. The pattern is not confirmed by the owner (open question 8) |
| The one h1 and the headings under it | The specification's outline, in the HTML before any script | `name`, the sections' fields | Verified: one `h1` on all 148 in both languages; the three sparse records leave out a section with its heading |
| Facts in the HTML | Every colour, size row and code, the product links, the technical table and the file list in the HTML the server sends | `colours`, `formats`, `technical`, `downloads`, the product records | Verified: on all 148 tile collections every code of the record is in the HTML exactly once (120 for the pilot) |
| Canonical address and the page's other language | The page's own address without a query; `hreflang` `el`, `en` and `x-default` (Greek), only for a language the record has a published page in | `slug`, the record's posts | Verified on the pilot and on kronos-crush: read in the HTML. The rule is decided (`docs/design/SEO_MEDIA.md`) |
| Indexing and the sitemap | `noindex, nofollow` (and `X-Robots-Tag`) unless the site's stage is production, the record's `status` is `published` and it has no `flags`. Published collections in the sitemap, both languages, no query addresses | `status`, `flags`, the site's stage | `noindex`: built; only the review stage was seen, since no record is published. The sitemap: decided, not built (the site's, later) |
| Structured data | A `CollectionPage` about the collection and its maker (a `Brand`), and a `BreadcrumbList` matching the trail. No `Product`, `Offer`, price, availability, rating, GTIN or article code | `name`, `summary`, the brand, `category`, `sub`, the social picture | Built; one JSON-LD block on all 148, parsed and read against the page on the pilot and on kronos-crush. No validator could be reached. The type is not confirmed by the owner (open question 9, D-031) |
| Pictures | Real `img` elements with `width`, `height` and alternative text; the first fetched at once, every other lazily. The social picture is the hero, else the card | `media.*`, `colours[].swatch` | Built. All 37 pictures of the pilot loaded beside the proposal. The gallery with 51 photographs has not been seen: 49 are not added yet. The social picture is not confirmed by the owner (D-031) |
| Links to the page and from it | The brand page, the category and sub-category pages, every product page, as links | `brand`, `category`, `sub`, the product records | Built; no check of the links alone was run. The rule is decided |
| `llms.txt` | Not this family's | – | Decided: later, for the site as a whole |

### The questions the page answers

From the specification, "Search and publication", and part 4 of the proposal's notes. The answers are the page's own
visible text and tables.

| A visitor or an answer engine asks | Answered by | From the field | When the field is empty |
| --- | --- | --- | --- |
| What is it and who makes it? | Opener and trail | `name`, `brand`, `category`, `summary` | Not published |
| Which floor is pictured? | The caption and the alt text | `media.hero.shown[]`, `media.hero.alt` | No caption; the alt names the room only |
| Who designed it? | Facts | `keyFacts` | Left out |
| What uses does the collection list? | Facts | `applications` | Left out |
| Is this finish right for my pool, wall or floor? | A question to the showroom | – | No claim: the collection's list is never applied to each finish |
| What colours and textures exist? | Palette, table headings | `colours` | The maker's names, ungrouped |
| Which sizes and thicknesses, which code? | The size tables | `surfaces`, `formats` | A question in the cell |
| Is there a matching decor, step or skirting? | Product cards | Product records | Left out |
| Which result belongs to which thickness? | Technical table | `technical` | Blank and unknown cells kept apart |
| Can I get the catalogue or the technical sheet? | File list | `downloads` | Left out |
| Can I save this tile or ask for a sample? | The actions and the request band | `enquiry.types`, the selection | The collection's request stays |
| How many tiles in a box? | Nothing | Packing is not collected | A question |

### After it is live

Once for each new tile collection: the page at 390 and 1440 px in Greek and in English, with a colour, a size and a
request tried; its title and description; its structured data in a validator, which has not been run on any page yet;
its place in the sitemap, once the sitemap exists.

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- tile-collection --decision=D-NNN --note="what changed"`. The data file keeps the history.
