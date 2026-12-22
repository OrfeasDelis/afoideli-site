# Lock: Brand directory

Locked on D-170, after the owner merged the build (#80). This family draws the directory of the makers Afoi Deli presents, `/brands/` and
`/en/brands/`, from the brand records through the shared listing system; it has no pilot collection.

| Item | Entry |
| --- | --- |
| Pages | `/brands/`, `/en/brands/`, and `/brands/page/<n>/`, `/en/brands/page/<n>/` when the list is longer than 24 |
| Records | None of its own: a listing of every brand record (`listing.category` `all`, D-130) |
| Pilot | None: the whole directory |
| Specification | `docs/design/pages/BRANDS.md` |
| Approved | Design: #75 (merged). Build: #80, merged by the owner on 20 December 2026 (D-170) |

## 1. What to collect

Nothing is collected for this page. It reads what the brand, collection and product records already hold.

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| The maker's name and page | `brand.name`, `brand.slug` | The maker's own name | `brand:name` (existing) | — | No | A placeholder name is not listed |
| The maker's categories | Derived from `collection.category`, `product.category` | — | — | — | No | No category line; the maker stays in the unfiltered list |

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| The maker's picture | `brand.media.card` if Afoi Deli chooses one, else the maker's first published collection's cleared hero, else its card | Stage: the gallery aspect (desktop), the editorial aspect (phone); grid: the collection card's aspect | As the collection's | One | The picture's own description in the language |

### Documents

None.

### Never collected

Prices, stock, availability, display in a showroom. The three names the owner lists without a record have no
categories here until a record holds them.

## 2. How the page is laid out

One template: `inc/brands.php`, `views/brands.php`, `views/brands-card.php`, `assets/css/brands.css`,
`assets/js/brands.js`, and the mapping `afoideli-core/inc/listing/families/brands.php`.

### Sections

| Order | Section | Shows when | When it does not show | On a phone | On a wide screen |
| --- | --- | --- | --- | --- | --- |
| 1 | Trail, h1 and view buttons | Always (the buttons with script) | — | Buttons beside the title | Same |
| 2 | Opening picture | An entry of the page has a picture, index view | Grid view, or no picture | Above the filters, swipe | Sticky beside the list |
| 3 | Name and category filters | With script | Categories: fewer than two | Sticky under the header | Sticky above the list |
| 4 | The list | Always | — | Index: one column; grid: two | Grid: three from 761 px, four from 1051 px |
| 5 | Next page link | More than 24 brands | — | — | — |
| 6 | Showroom invitation | Always | Its words when missing | Stacked | Stacked |

### Frames and grids

As `assets/css/brands.css`, carried from the proposal, on the theme's tokens.

### What may differ between two pages of the family

Only what the records give: the names, categories and pictures, and on a later page its batch.

### Shared parts

The frame, the invitation (`afoideli_family_assist_html()`), the picture widths (`inc/pictures.json`).

## 3. How it is published and found

### The road

`wp afd import` builds the `brands` listing tables with the others; a request reads them.

### Before a record is published

Nothing is required of a brand by this page (`publish.requires` is empty).

### What the page gives a search engine

| Line | State |
| --- | --- |
| Title «Brands · Αφοί Δελή Ε.Ε.» / «Brands · Afoi Deli Co.», «σελίδα n» on a later page | Built |
| Description: `site.brandsPage.deck` | Built |
| Canonical per page, el/en/x-default where the other list is as long | Built |
| JSON-LD: CollectionPage with the ItemList of the linked makers, BreadcrumbList; nothing sold | Built |
| `noindex` outside production | Built |
| Fragment selections never linked, canonical or in a sitemap | Built |

### The questions the page answers

Does Afoi Deli carry this brand (the list and the name field)? Which makers work in this category (the category line
and filter)? Where is the maker's page (the link)? Where can I see the materials (the invitation)?

### After it is live

Not live.

## 4. What loads when, and its budgets

### The data it reads

The listing tables of `brands` (`listing.reads`); the frame option's `home.brands` for the names without a record and
`assist` for the invitation. No record.

### The first HTML, and what comes later

As `page.initial` and `page.onDemand` of `brands.json`.

### When data is missing

As the specification's table: no picture, «Εικόνα σε αναμονή»; no category, no line; no record, plain text.

### Caches

Stale when a brand, collection or product record or its publication changes, or the mapping's version rises (the
listing's fingerprint). A category's name is read from its term at the build: after a change to
`content/taxonomy/categories.json`, `wp afd listing build --family=brands --force`.

### Budgets and tests

The `list` page type's budgets. Tests: `tests/php/brands.test.php`, `tests/wp/suites/brands.mjs`.

## Changing this lock

By the owner's decision only: a dated entry in `docs/DECISIONS.md`, then `npm run locks:pin`.

## The interface rules (D-218, 23 December 2026)

The owner's interface rules (`docs/rules/design.md`) hold on this family. Where a line above says otherwise about words,
labels, counts or lines, this part wins.

Two views of one list, «Λογότυπα» and «Ονόματα», kept in the address, beside one photograph. Removed: the photograph grid, the letters, the chips, the apply row, the arrows.
