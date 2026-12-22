# Lock: Brand profile

Locked on D-177, after the owner merged the build (#89). This family draws each maker's page, `/brands/<slug>/` and `/en/brands/<slug>/`,
from the brand's record and its collections through the shared listing system. Pilot: Florim (main), Ceramica Cielo
(several categories), as the design (#77).

| Item | Entry |
| --- | --- |
| Pages | `/brands/<slug>/`, `/en/brands/<slug>/`, and `/brands/<slug>/page/<n>/` when a maker has more than 24 collections |
| Records | None of its own: a listing of the brand records and their collections (`listing.category` `all`, D-171) |
| Pilot | `florim`, `ceramica-cielo` |
| Specification | `docs/design/pages/BRAND.md` |
| Approved | Design: #77 (merged). Introductions: #78. Build: #89, merged by the owner on 20 December 2026 (D-177) |

## 1. What to collect

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| The maker's name | `brand.name` | The maker's own name | `brand:name` | — | No | A placeholder name has no page |
| The introduction | `brand.summary` | The maker's own description and design notes (the editorial rule of #77, section 3) | `brand:summary` | — | No | No paragraph |
| A collection's credit | `collection.keyFacts` Designer, Author or Line | The collection's pages | As the collection's lock | — | No | No credit |

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| A room | The collection's cleared hero (else its card) | The editorial aspect | As the collection's | Up to four per maker, derived | The picture's own description |
| A collection card | The collection's card | The collection card's aspect | As the collection's | One per collection | The picture's own description |

### Documents

None.

### Never collected

Prices, stock, availability, biographies, totals.

## 2. How the page is laid out

One template: `inc/brand.php`, `views/brand.php`, `views/brand-card.php`, `assets/css/brand.css`, `assets/js/brand.js`,
the mapping `afoideli-core/inc/listing/families/brand.php`, and the shared `views/enquiry-band.php`.

### Sections

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |
| 1 | Trail, name, introduction | Always | Introduction when empty | Above the rooms | Left of the rooms |
| 2 | Rooms | A published collection has a picture | Otherwise | 3:2 with arrows | Right column |
| 3 | Collections | Two or more collections, or one without a room | One collection shown as a room; none | Two columns | Three from 1051 px |
| 4 | Next page | More than 24 | — | — | — |
| 5 | Request band | Always | — | Compact | Compact |

### Frames and grids

As `assets/css/brand.css`, carried from the proposal, on the theme's tokens.

### What may differ between two pages of the family

Only what the records give: name, introduction, rooms, collections, which controls a maker's collections support.

### Shared parts

The frame, the request band, the picture widths.

## 3. How it is published and found

### The road

`wp afd import` builds the `brand` listing tables; a request reads them.

### Before a record is published

Nothing is required (`publish.requires` is empty). A brand with no published collection still has its page.

### What the page gives a search engine

As the specification's "Search and publication": title, description (the introduction), canonical, el/en/x-default,
Open Graph, JSON-LD (CollectionPage about a Brand, ItemList, BreadcrumbList), all built.

### The questions the page answers

Who makes these collections, what informs the work, which collection is in this room, who designed it, which
categories and looks the maker has here, where each collection's page is.

### After it is live

Not live.

## 4. What loads when, and its budgets

### The data it reads

The listing tables of `brand` (`listing.reads`) for the slug; the frame option and `enquiry.json` for the band. No
record.

### The first HTML, and what comes later

As `page.initial` and `page.onDemand` of `brand.json`.

### When data is missing

As the specification's table.

### Caches

Stale when a brand or collection record or its publication changes, or the mapping's version rises (the listing's
fingerprint). A category's or look's name is read from its term at the build: after a change to
`content/taxonomy/categories.json`, `wp afd listing build --family=brand --force`.

### Budgets and tests

The `brand` page type's budgets. Tests: `tests/php/brand.test.php`, `tests/wp/suites/brand.mjs`.

«Add to board» on the collection cards and below the introduction (D-165) is the Moodboards family's: its script and
sheet are loaded on these pages by `inc/moodboards.php` and tested by `tests/browser/moodboards-brand.mjs`; no file
of this family draws it, and the cards keep no save (D-125).

## Changing this lock

By the owner's decision only: a dated entry in `docs/DECISIONS.md`, then `npm run locks:pin`.

## The interface rules (D-218, 23 December 2026)

The owner's interface rules (`docs/rules/design.md`) hold on this family. Where a line above says otherwise about words,
labels, counts or lines, this part wins.

The brand's logo is the page's heading, with its name for a screen reader; captions join nothing with a dot. Removed: the index view, the «x / y» counter, the arrow icons on names, the category label where the brand has one category.
