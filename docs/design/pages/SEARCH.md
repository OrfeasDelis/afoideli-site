# Site search

The page specification of the site search, step 2 of `docs/page-workflow.md`. Written on 18 December 2026 for D-116,
on the form of `docs/design/PAGE_SPEC_TEMPLATE.md`. The search has no proposal: the owner chose "keeping today's look"
(17 December 2026), and "A page the owner wants kept as it stands needs no designer" (`docs/page-workflow.md`, step 1).
Its look is the page the theme's pack draws today, and its markup is the markup `assets/js/search-page.js` and
`assets/js/core.js` drew in the browser until D-116. What changes is where the answers come from: every record the
import publishes, instead of a static document of 154 entries exported on 11 December.

Where it says "pending", the owner has not decided, and the build does what is written here until he does.

## Identity and status

| Item | Entry |
| --- | --- |
| Page family and visitor task | The site search: type a name, a code, a word of a product's type or finish, in Greek or English, and open the brand, collection, product or showroom it names |
| Routes and languages | The header's field (every page, behind «Αναζήτηση +»), the menu's field («Αναζήτηση στη βιβλιοθήκη»), and the results page `/search/?q=…` in Greek, `/en/search/?q=…` in English. A group's later pages: `/search/?q=…&kind=<brand|collection|product|showroom>&pg=<n>` |
| Primary action | Open a pick (its name is its link). Enter opens the highlighted pick, else the results page |
| Pilot | No pilot collection: the whole catalogue, 1,247 records in each language |
| Design status | Kept as it stands, by the owner's choice (17 December 2026); no proposal |
| Data status | No schema change. Every value printed exists in the records or is derived from them (the field map, below) |
| Implementation status | Built on 18 December 2026 on the branch `audit/frame-home-search` (D-116): the plugin's `inc/search.php`, `inc/search-build.php`, `inc/search/text.php`, `inc/search/entries.php`; the theme's `inc/search.php` and `assets/js/search.js`, and the search field of `assets/js/core.js`. Not yet approved |
| Last reviewed | 18 December 2026 |

### Decided by the owner

- "Can you spawn a swarm of opus subagents to correct and improve everything?" (17 December 2026, 23:30 Athens), on
  the audit's finding that the search could not find a record added after 11 December, with the workstream "Frame,
  home and search" and the choice "keeping today's look" (D-116).

### Not decided, and what the build does meanwhile (pending)

1. **Showrooms are found.** The Node site's document held brands, collections and products. The two showrooms are
   records too; the build finds them, with the word «Showroom» (`site.common.showroom`) under a pick, and a group of
   their own, last, on the results page.
2. **A collection's card counts its products only.** The pack's cards also counted a second axis whose word depends on
   the category («11 φινιρίσματα», «16 χρώματα», «5 υαλώματα», «8 υλικά», «15 τύποι πόρτας»); the rule that chose the
   word lived in the Node site and is not in this repository. The build prints «N προϊόντα» and leaves the second
   count out rather than guess its word.
3. **A long group is paged.** The results page prints a group's first batch (24): the first eight, the rest of the
   batch behind «Εμφάνιση όλων (n)» with n the group's whole count, and, when the group holds more, a plain link
   «Περισσότερα προϊόντα» (collections, brands, showrooms alike) to the group's next page. The Node site printed every
   result at once.

## Layout and information

The header's and the menu's fields are unchanged: a combobox with the first eight picks (name, then the kind and the
line under it) and «Δείτε όλα τα αποτελέσματα n» when there are more; the status line for screen readers; the arrows,
Enter and Escape as before. The results page keeps the pack's hero and form; the results follow the hero, inside the
page's `main`.

| Section in reading order | Visitor question | Field keys | Required condition | Behaviour when absent |
| --- | --- | --- | --- | --- |
| Hero kicker | How many results for my words? | the count of every group | A query | Without a query the page is the pack's `/search` as it stands |
| The field | What did I search for? | the query | A query | Empty |
| Nothing found | Why nothing? | — | No result | «Κανένα αποτέλεσμα για «…».» and the help line with its link to Contact |
| Brands | Which makers? | brand `name`, its categories | A brand found | Section left out |
| Collections | Which collections? | collection `name`, brand `name`, `summary`, `media.card`, its published products | A collection found | Section left out |
| Products | Which products? | product `name`, brand and collection `name`, `type`, `media.card`, `imageMode`, `cardFacts`, documented `finishes` | A product found | Section left out |
| Showrooms | Which showroom? | showroom `name`, `address`, `media.card` | A showroom found | Section left out |

A card without a picture shows «Εικόνα σε αναμονή», as the pack's did.

## Field map

| Printed | Kind | Record field | Outcome |
| --- | --- | --- | --- |
| Name | all | `name` | Exists |
| Line under a pick | brand | `summary` (not shown: a brand's pick shows its kind alone) | Exists |
| Line under a pick | collection | its brand's `name` | Derived |
| Line under a pick | product | its brand's `name` · `type` | Derived |
| Line under a pick | showroom | `address` of the language, joined | Exists |
| Found by, not shown | collection | `summary`, its category's and sub-category's names | Derived |
| Found by, not shown | product | its collection's `name`, `summary`, its category's and sub-categories' names (`subs`, else its collection's `sub`), the names of its documented own `finishes` | Derived |
| Brand cell | brand | the logo `assets/img/brands/<slug>.(svg|png|webp)` when the theme has one; its number among the brands found; the categories of its published collections, in the tree's order | Derived |
| Collection card | collection | `media.card`, brand `name`, `summary`, «N προϊόντα» (its published products) | Derived |
| Product card | product | `media.card`, `imageMode` (`isolated` frames it as a cut-out), brand and collection `name`, `type`; `cardFacts`, else «N φινιρίσματα» of its documented own finishes | Derived |
| Showroom card | showroom | `media.card`, `address` | Exists |

## Data, loading and budgets

| Item | Entry |
| --- | --- |
| Page type | `search`. Budgets: `config/budgets.json`, `page_types.search` |
| Reads | At import: the records table (every record of the four types), the published posts of each language, the category terms, and `content/site/synonyms.json` as `wp afd import` stored it in the option `afd_site`. At a request: the table `{prefix}afd_search` and the option `afd_search_state`, never a record |
| First HTML | The results page: the hero with the count and the query, and for each group its first 24 cards with a plain link to its next page. The header and the menu: no result; their fields ask the route |
| On demand | The fields' picks: `GET /wp-json/afd/v1/search?lang=…&q=…&limit=8`, asked 120 ms after typing pauses, the first eight and the count |
| Missing data | A record with no name or no slug has no entry. A card with no picture says «Εικόνα σε αναμονή». A table not built yet: the results page is the pack's `/search` without results, and the route answers 503, which the field shows as the link to the results page |
| Caches stale when | A record, a published page, a category's name or the synonyms change: `wp afd import` (and `wp afd retire`) builds the table again when its fingerprint changes and empties the page caches (`afoideli_listing_purge()`). The route's answer is public for 5 minutes in a browser, an hour in a shared cache; the pages send the build as `v` |
| Addresses | `/search/?q=…` and a group's pages `&kind=…&pg=n`. Never indexed (`noindex`), never canonical, never in a sitemap |
| Tests | `tests/php/search.test.php` (the matcher on the Node site's own cases, an entry of each kind); `tests/wp/suites/search.mjs` (every record found by its name in both languages, the route bounded, the page without script, every result of two queries crawled by its plain links, a new product found and a retired one gone, a synonym added and taken out) |

## Search and publication

| Decision | Requirement | State |
| --- | --- | --- |
| Visitor intent and page identity | A tool, not a landing page | Decided |
| Readable structure | The pack's h1 «Αναζήτηση»; one h2 per group; each card's name an h3 with its link; all in the first HTML | Built |
| Metadata and ownership | The pack's title and description of `/search` | Built |
| URLs and translations | Canonical `/search/`, the pack's alternates; a page with a query is `noindex` | Built |
| Options and discovery | No query address is a link of the site, in a sitemap or canonical | Built |
| Structured data | None | Decided |
| Media and performance | Pictures lazy but the first three collections' | Built |

## Verification and handoff

| Scenario | Expected result | Actual result |
| --- | --- | --- |
| Every record by its name | Each of the 1,247 records found in both languages | Verified on the full catalogue, 2,494 of 2,494 (D-116) |
| The Node site's matcher | Same answers on the same document | Verified: 1,084 queries in both languages, no difference (D-116) |
| Script off | Results and links in the first HTML | Verified |
| Greek and English, 390 and 1440 px | As the pack's page | Compared (D-116 pull request) |

Next: the owner's answers to the three pending points above, then the lock (step 7).
