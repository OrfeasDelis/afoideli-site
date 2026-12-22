# Brand profiles

> Since D-218 the owner's interface rules hold here: what they changed is at the end of `docs/locks/brand.md`, and wins over
> an older line of this page.

The specification of the `brand` page family (`docs/page-workflow.md`, step 2), from the owner's merged design
`docs/design/proposals/brand/` (#77: “Use Florim as the main example but make sure it adapts to brands with multiple
categories like Ceramica Cielo”) and the 22 introductions in the records (#78). Its draft lock is `docs/locks/brand.md`.

## Identity and status

| | |
| --- | --- |
| Family | `brand` |
| Pages | `/brands/<slug>/` and `/en/brands/<slug>/` for every brand record; a maker's later pages `/brands/<slug>/page/<n>/` (from 2) |
| Page type | `brand` (`config/budgets.json`) |
| Records | None of its own: a listing of each brand's record and its collections, mapped by `afoideli-core/inc/listing/families/brand.php` (`sub` = the brand's slug) |
| Template | `inc/brand.php`, `views/brand.php`, `views/brand-card.php`, `assets/css/brand.css`, `assets/js/brand.js`; the shared request band `views/enquiry-band.php` |
| State | Built on `build/brand`, awaiting the owner (D-171) |

## Layout and information

| Section | What it shows | Source | When the source is silent |
| --- | --- | --- | --- |
| Trail | Home › Brands › the maker | `site.common.*` | — |
| Name and introduction | h1 the maker's name; one paragraph | `brand.name`, `brand.summary` | No paragraph |
| Rooms | Up to four rooms, one at a time, each a link to its collection with its name and credit (else category); arrows, keys, swipe, horizontal trackpad; no timer. A category choice keeps the rooms of that category | Derived: the maker's published collections in the listings' order, the first of each category first; each its cleared, described `media.hero`, else `media.card`; credit from `keyFacts` Designer, Author or Line | No picture: no rooms. One room: no arrows |
| Collections | h2 «Συλλογές»; category choices (two or more categories) or, for one category, the tile looks (two or more); a search; gallery and A–Z views; one card per collection (picture, h3 name, look or category · credit) | The listing's `collection` cards and its `category` and `look` groups | Missing metadata omitted; a picture missing: «Εικόνα σε αναμονή»; no match: «Δεν βρέθηκαν συλλογές.» and a reset |
| Next page | A plain link «Περισσότερες συλλογές» with «n / total»; the script makes it the design's button | The listing's totals | None while every collection fits on the page |
| One collection | The opening links to it; the range is not repeated | — | — |
| No published collection | Name and introduction only | — | — |
| Request band | The shared compact enquiry, nothing attached | Frame option (showrooms), `enquiry.json` | — |

## New or changed fields

None. No schema change.

| Field | Outcome |
| --- | --- |
| Name, slug, introduction | Exists: `brand.name`, `brand.slug`, `brand.summary` (#78) |
| Collections of a maker | Exists: `collection.brand` |
| Category, look | Exists: `collection.category`, `collection.sub` (tiles only), labels from the category terms |
| Credit | Exists: `collection.keyFacts` Designer, Author or Line |
| The four rooms and their order | Derived by rule. The proposal's editorial picks (SensiColore, Earthtech, Archeologie, Rêves; Itaca, Ares, Teseo, Ermes) are in no record |

## Relationships and interaction

- Every collection card is a plain link to `/collections/<slug>/`; cards carry `data-collection` (the record id, the
  id the Moodboards index uses). `AFD.brand.entry(element)` gives the entry `AFD.moodboards.add` expects. «Add to board»
  (D-165) is drawn on each card, and below the introduction for the room shown, by the Moodboards family's own
  script (`assets/js/moodboards-add.js`): no file of this family draws it. A card stays a link with no save (D-125).
- Filters and view live in the fragment (`#category=…&look=…&q=…&view=index&photo=n`), are carried to the other
  language's link, and are never links, canonicals or sitemap addresses.
- While all of a maker's collections are in the page, the choices narrow in place; otherwise the listing route answers
  over all of them, 24 at a time.

## Data, loading and budgets

| | |
| --- | --- |
| Page type | `brand`: batch 24, ≤ 300 KB, ≤ 75 KB gzip, ≤ 1 record query, ≤ 60 queries |
| Reads | The listing tables of `brand` for the slug (totals, the maker's card, one slice, the choices); the frame option (showrooms) and `enquiry.json` for the band. No record |
| First HTML | Head, trail, name, introduction, the first room (the others hidden, lazy), the closed controls with their choices, 24 collection cards, a plain link to the next page, the band |
| On demand | The next batch, and a search, category or look over a longer list, from the listing route |
| Caches stale when | A brand or collection record or its publication changes, or the mapping's version rises; a category or look name changes (`wp afd listing build --family=brand --force`) |
| Tests | `tests/php/brand.test.php`, `tests/wp/suites/brand.mjs` |

## Search and publication

| Line | State |
| --- | --- |
| Title «<Name> · Αφοί Δελή Ε.Ε.» / «<Name> · Afoi Deli Co.» (the pack's); a later page adds «Συλλογές, σελίδα n» | Built |
| Description: the introduction | Built |
| Canonical on every page (the pack's tap brand pages had none); el, en, x-default where the other language's list is as long | Built |
| JSON-LD: CollectionPage about a Brand (name, introduction), mainEntity the ItemList of the page's collections, BreadcrumbList; nothing sold | Built |
| Headings: h1 name; h2 «Συλλογές»; h3 each collection; h2 the band | Built |
| `noindex` outside production, as every family | Built |
