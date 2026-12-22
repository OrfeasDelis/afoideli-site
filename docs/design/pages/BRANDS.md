# Brand directory

> Since D-218 the owner's interface rules hold here: what they changed is at the end of `docs/locks/brands.md`, and wins over
> an older line of this page.

The specification of the `brands` page family (`docs/page-workflow.md`, step 2), from the owner's merged design
`docs/design/proposals/brands/` (#75, his words in its notes: “design me the most appealing "brands" page” and “Just
remove the "25" as a count”). Its draft lock is `docs/locks/brands.md`.

## Identity and status

| | |
| --- | --- |
| Family | `brands` |
| Pages | `/brands/` and `/en/brands/`; later pages of the list `/brands/page/<n>/`, `/en/brands/page/<n>/` (from 2) |
| Page type | `list` (`config/budgets.json`) |
| Records | None of its own: a listing of the brand records, mapped by `afoideli-core/inc/listing/families/brands.php` |
| Template | `inc/brands.php`, `views/brands.php`, `views/brands-card.php`, `assets/css/brands.css`, `assets/js/brands.js` |
| Not this family | The brand profiles `/brands/<slug>/`: they stay the pack's until the `brand` family is built |
| State | Built on `build/brands`, awaiting the owner (D-130, D-131) |

## Layout and information

In reading order, as the proposal shows it. Words in « » are the family's interface words (`afoideli_brands_labels()`,
the proposal's "Labels" table); everything else comes from the records or the site's existing words.

| Section | What it shows | Source | When the source is silent |
| --- | --- | --- | --- |
| Trail | Home › Brands | `site.common.home`, `site.common.brands` | — |
| Title and views | h1 «Brands», no total; two buttons, A–Z index and photo grid | `site.common.brands`; labels | The buttons are hidden without script |
| Opening picture | One maker's picture, its logo (else its name) and the collection it comes from; the whole picture links to the maker; previous/next, swipe, arrow keys | The first entry of the page that has a picture (the card's `picture`, `work`); the theme's `assets/img/brands/<id>.*` | No picture on the page: no stage. A file that fails: «Εικόνα σε αναμονή». The stage never advances by itself |
| Name and category filters | A field that narrows by name (accents, case, punctuation and spaces set aside) and a panel of categories with removable chips | The listing's search keys and its `category` group, in the taxonomy's order, labelled by the category terms | Fewer than two categories: no panel. No match: «Δεν βρέθηκε brand» and a reset |
| The list | One labelled list; each linked maker: initial, name, categories, the outbound mark; its photograph shows in the grid view | The listing's cards, by name in the language's collation | A name the owner listed with no record (`navigation.json → home.brands`, prepared in the frame option): text, no mark, no categories; a maker with no category: no category line |
| Next page | A plain link «Περισσότερα brands» when the list is longer than one batch (24) | The listing's totals | None while every brand fits on one page (today: 22) |
| Showroom invitation | The shared invitation with the booking action `?type=showroom#enquiry` | `content/site/settings.json → assist`, `afoideli_family_assist()` | Missing words are left out; the action stays |

## New or changed fields

None. No schema change.

| Field the page reads | Outcome |
| --- | --- |
| Name, slug, id | Exists: `brand.name`, `brand.slug`, `brand.id` |
| Categories of a maker | Derived: the `category` of its collections published in the language, and of its products of no collection |
| One picture per maker | Derived: `brand.media.card` where cleared (none holds one yet); else the maker's first published collection (`order`, name, id) whose `media.hero` is cleared and described in the language, else whose `media.card` is |
| Caption's collection | Derived: that collection's `name` |
| Logo | Exists in the theme: `assets/img/brands/<id>.svg|png|webp` (as the home's line of brands, D-120) |
| Names without a record | Exists: `navigation.json → home.brands`, prepared by the frame builder (D-120) |
| Categories of the three names without a record | Unknown: no record holds them (the pack's saved directory did). Shown without a category |
| The proposal's editorial photo choices (Cielo Ares, …) | Unknown as data: no record holds a choice. The derived rule is used; a choice can be held in `brand.media.card` |

## Relationships and interaction

- A linked entry opens `/brands/<slug>/` (the brand's page, the pack's today) in the page's language.
- Index view: pointer hover (after a short pause) or keyboard focus previews that maker in the stage; the stage's
  buttons, swipes and left/right arrows cycle through the shown makers that have a picture, and announce each change.
- Grid view: two columns, three from 761 px, four from 1051 px; names without a page come after the photographs as text.
- The name field: up and down move to real results; Enter opens the first match; Escape clears.
- The selection (name, categories, view) lives in the address's fragment (`#q=…&category=…&view=gallery`), is kept by the
  browser's history and carried to the other language's link. It is never a link, a canonical or a sitemap address.
- While every brand is on the page the script narrows the entries in place; on a list longer than one page it asks
  the listing route (`GET /wp-json/afd/v1/listing/brands?q=…&category=…`), which filters over every brand.
- No save action on a brand, no price, no cart (D-125).

## Assets and documents

Pictures are the catalogue's, through `afoideli_family_srcset_attrs()`: the stage with `sizes` «(max-width: 760px)
calc(100vw - 32px), (max-width: 1560px) 45vw, 710px», preloaded and `fetchpriority="high"`; each grid photograph lazy
with «(max-width: 760px) 46vw, (max-width: 1050px) 30vw, (max-width: 1560px) 22.5vw, 350px» and the stage's candidates
in `data-stage` for the script. Logos are decorative (`alt=""`) with the name in the HTML beside them.

## Data, loading and budgets

| | |
| --- | --- |
| Page type | `list`: batch 24, first HTML ≤ 300 KB and 75 KB gzip, no record query, ≤ 60 queries |
| Reads | The listing tables of `brands` (totals, one slice, the category choices, at most 60); the frame option (the names without a record, the invitation) |
| First HTML | The head, the trail, the h1, the opening picture, the closed filters with their categories, one batch of entries, the names without a record (page 1), a plain link to the next page, the invitation |
| On demand | A selection over a list longer than one page, from the listing route; the stage's other pictures when previewed |
| Missing data | As the table above |
| Caches stale when | A brand, collection or product record changes or is published or withdrawn (the listing's fingerprint); the mapping's version rises; a category's name changes (rebuild with `wp afd listing build --family=brands --force`, the terms are not in the fingerprint) |
| Tests | `tests/php/brands.test.php`, `tests/wp/suites/brands.mjs` |

## Search and publication

| Line | Decided | State |
| --- | --- | --- |
| Title | «Brands · Αφοί Δελή Ε.Ε.» / «Brands · Afoi Deli Co.», the pack's; a later page adds «σελίδα n» | Built |
| Description | The site's existing `site.brandsPage.deck` | Built |
| Headings | h1 «Brands»; h2 the invitation's title; the list is one labelled list, its links are the names | Built |
| Canonical and languages | Each page its own canonical; el, en and x-default where the other language's list is as long | Built |
| Open Graph | type, title, address, description, the opening picture | Built |
| Structured data | A CollectionPage whose main entity is the ItemList of the linked makers on the page (`numberOfItems` the whole list), and the BreadcrumbList. No offer, price, rating or review | Built |
| Indexing | `noindex` outside the production stage, as every family | Built |
| Sitemap | The site's (WordPress's) providers; the fragment's selections are never in it | Decided |

## Verification and handoff

`npm run check`, `npm run test:php`, `npm run test:wp` (the `brands` suite), `node scripts/perf/measure.mjs` on both
languages, and the screenshots at 390 and 1440 px in both languages against the proposal. What was not run is in the
pull request.
