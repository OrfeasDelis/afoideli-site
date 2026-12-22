# Kitchen collection page

> Since D-218 the owner's interface rules hold here: what they changed is at the end of `docs/locks/kitchen-collection.md`, and wins over
> an older line of this page.

The page of a kitchen collection (`category: kitchens`): the maker's illustrated compositions grouped by layout, each
with its photograph, the doors and worktop its legend names and the rest of its legend; the doors the maker shows close
up, each leading back to the compositions that use it; the collection's door and cabinet finishes; example cabinet
dimensions; the maker's documents; a showroom appointment for one composition. Designed by GPT on Scavolini Poetica
(`docs/design/proposals/kitchen-collection/`, one of the seven v2 designs merged as #104 to #108) and built in the pull
request of the branch `kitchen-collection-build` (D-196 to D-198).

## Identity and status

| Item | Entry |
| --- | --- |
| Page family and visitor task | `kitchen-collection`. See how a layout fits a room, which doors and worktop a pictured kitchen uses, which other kitchens use a door, and ask for a showroom appointment about one composition |
| Routes and languages | `/collections/<slug>/` and `/en/collections/<slug>/` for every collection record with `category: kitchens`; `/collections/<slug>/page/<n>/` for a later batch of compositions where a collection has more than one batch |
| Primary action | Request a showroom appointment for one composition (the band's type `showroom`, the composition's own page attached) |
| Pilot | Scavolini Poetica, `scavolini-poetica` (`docs/design/PILOTS.md`) |
| Design status | Approved: the v2 proposal, merged by the owner within his brief for the seven v2 collection designs (D-180) and "Start building the 5 new collection templates" (21 December 2026) |
| Data status | The pilot's records are hand-kept (no digest road for kitchens). This build maps the reviewed research (`scraping/_research/2026-12-20/scavolini-poetica/source.json`) into them: each composition's `doors`, the collection's `doorDetails` and `moduleExamples`, Poetica 2's worktop (D-197) |
| Implementation status | Built on a disposable WordPress (SQLite, free Polylang); see the pull request |
| Approved decisions and open points | D-196 (the build), D-197 (the fields), D-198 (no board action on a composition). Everything marked **awaiting the owner** below |

### Decided by the build, for the owner

Each is a safe, reversible choice the proposal or the rules left open; each is listed in the pull request.

1. **The compositions are read from the listing tables** (the plugin's `inc/listing/families/kitchen-collection.php`),
   not from the products' records: a collection page reads at most three records (D-103), and nine compositions would
   be nine. One batch (24) per page, a plain link to the next. The layout filter works in the browser on the
   compositions the HTML holds, so it is offered only when the page holds them all.
2. **The layout is read from the maker's caption** (`type.en`: «Composition with island», «Linear», «Corner»,
   «U-shaped»), never from a picture; a composition of none of the four shows under «All» only, with its type as its
   label.
3. **The page opens on the first layout** (island on Poetica: 1 and 6), as the proposal; without script all show.
   **Awaiting the owner** (the proposal's question 1).
4. **Doors and worktop are printed as the legend prints them** (the key facts «Door material» and «Worktop», whole):
   the proposal's short form («Pecan Ash · Space Black», «Cosmolite Star Green · 20 mm») would leave out Diamond Cream
   and Steel Stopsol, which no colour of the collection lists, and would need the build to cut the maker's text. The rest
   of the legend (carcass, drawers, grip and plinth, breakfast bench) is the disclosure «Υλικά και προφίλ».
5. **The doors close up** are the maker's four «must-haves» (`doorDetails`, with the maker's words from `facts`), in the
   maker's order (Pecan, ribbed glass, Rice, Iron Grey). Their close-up photographs are not in the picture store: the
   pending frame shows until they are uploaded. Each lists the compositions it is shown in as plain links; with script
   «Δείτε τις συνθέσεις (n)» chooses it in the group. The proposal's paragraph above them is not in any record and is
   left out. **Awaiting the owner** (reuse of the close-ups, the proposal's question 2).
6. **The opener** prints the summary («Ζεστασιά και παράδοση.») and then the maker's introduction (`intro`), smaller;
   the proposal's paragraph is GPT's draft (D-179, in #102, unmerged) and is not in the record. Its photographs are the
   record's hero, card and editorial picture: the proposal's arch, page 68 and terrace views are not in the store.
7. **No «Add to board» on a composition** (D-198): the Moodboards index holds no composition photograph, and making it
   one is a change to the Moodboards lock. **Awaiting the owner.**
8. **The appointment attaches the composition's own page** (`/products/<slug>`), which the request band already names
   («Scavolini Poetica 2»); no booking system. Without script it is a plain link to the band, concerning the collection.
   The proposal's "component IDs" are not sent: the band takes one address per item.
9. **The documents** are requested by their key (`?doc=`), named by the family's resolver; the record's label is shown
   with «Ζητήστε το PDF».

## Layout and information

Reading order; one template for every collection of the family. Classes are the proposal's (`.study`, `.s-*`, `.po-*`);
the page's root is `main.kc`.

| Section in reading order | Visitor question | Field keys | Required condition | Behaviour when absent |
| --- | --- | --- | --- | --- |
| 1. Trail | Where am I? | `category`, `sub`, `name` | Always | – |
| 2. Opener (`.s-opening`) | What kitchen is this and who makes it? | `brand` (linked), `name` (the one H1), `media.hero`, `media.card`, `media.portraits`, `media.wide`, `media.gallery`, `editorial.image`; `summary`, `intro`; the counts from the tables | Always | No photograph: the pending frame. One: no arrows. No composition: no counts, no jump |
| 3. Compositions (`#range`) | Which plan works for me? | Each card: `name`, `slug`, `type` (layout), `media.card`, `keyFacts` («Door material», «Worktop», the rest), `features`, `doors` | One composition or more | Left out. No picture: the pending frame. No legend: no list, no disclosure. One layout and no door: no filter |
| 4. Doors and materials (`.po-materials`) | Where else is this door used? What else is listed? How big are the cabinets? | `doorDetails[]`; `colours[]` by `group` with `name`, `note`; `moduleExamples`; `downloads[]` | Any of them | Each part left out on its own; the section with none |
| 5. The request band (`#enquiry`) | How can I discuss this kitchen? | The frame's band, `enquiry.types` | Always | – |

**Phone.** One column: opener, then each composition with its photograph above its legend; door close-ups two across.
**Wide screen.** Compositions two across, a single match across the row; four close-ups across.

**Without script.** Every composition of the page, its legend, its link and its appointment link; every close-up with the
compositions it is shown in; the finishes, cabinets and files. With script, the layout group and the door choices.

## Heading outline

- H1 the collection's `name`
  - H2 «Συνθέσεις» / "Compositions"
    - H3 each composition's `name`, in the layout order
  - H2 «Πόρτες και υλικά» / "Doors and materials"
    - H3 each door's `name`
  - H2 the band's own

## Labels

Interface words only (`afoideli_kc_labels()`), from the proposal's wording table. **Awaiting the owner.**

| Key | Ελληνικά | English |
| --- | --- | --- |
| range, by | Συνθέσεις · Συνθέσεις ανά διάταξη ή πόρτα | Compositions · Compositions by layout or door |
| layouts, all | Με νησίδα · Γραμμική · Γωνιακή · Σε σχήμα Π · Όλες | Island · Linear · Corner · U-shaped · All |
| one, many, layout_one, layout_many | σύνθεση · συνθέσεις · διάταξη · διατάξεις | composition · compositions · layout · layouts |
| doors, top, specific | Πόρτες · Πάγκος · Υλικά και προφίλ | Doors · Worktop · Materials and profiles |
| appointment, showroom | Ζητήστε ραντεβού · Ραντεβού στην έκθεση | Request an appointment · Showroom appointment |
| save_short | + Αποθήκευση | + Save |
| materials, see | Πόρτες και υλικά · Δείτε τις συνθέσεις (n) | Doors and materials · See compositions (n) |
| finishes, dimensions, all_mm | Φινιρίσματα πόρτας και σκελετού · Ενδεικτικές διαστάσεις μονάδων · Όλες οι διαστάσεις σε mm | Door and cabinet finishes · Example cabinet dimensions · All measurements in mm |
| unit, height, depth, widths, base | Μονάδα · Ύψος · Βάθος · Πλάτη · Βάση | Cabinet · Height · Depth · Widths · Base |

## Pictures and their alternative text

| Slot | Field | Alternative text | `sizes` |
| --- | --- | --- | --- |
| Opener | `media.*`, `editorial.image` | The record's `alt` | `afoideli_kc_sizes()['gallery']` |
| Composition | the product's `media.card` | The record's `alt`: the layout and the fronts | `room` |
| Door close-up | `doorDetails[].image` | The record's `alt`: its frame or glass | `door` |

The first photograph of the opener is `fetchpriority="high"`; every other picture is lazy, with the store's widths.

## New or changed fields

D-197. Optional, so `schema/VERSION` stays 4.

| Key | Type | Source | Localized | Scope | Import owner | State |
| --- | --- | --- | --- | --- | --- | --- |
| `product.doors[]` | ids of the collection's `colours` | The maker's legend, solid and glazed apart (the 2026 catalogue) | – | A composition | Hand-kept | Filled for Poetica's nine |
| `collection.doorDetails[]` | `{ id, name, colours[], text?, image? }` | The maker's four «must-haves» and their words (`facts`) | name, text | A kitchen collection | Hand-kept | Filled; images await the store |
| `collection.moduleExamples` | `{ source, note, rows[]: { name, heightMm, depthMm, widthsMm[], baseHeightsMm[]? } }` | The 2026 catalogue's drawings (printed pages 122, 124, 126); row names Afoi Deli's | source, note, name | A kitchen collection | Hand-kept | Filled; the row names **await the owner** |

`npm run content:check` refuses a `doors` or `doorDetails[].colours` entry that is not a colour of the collection.

## Field map

| Field the page shows | Outcome | Record path | Note |
| --- | --- | --- | --- |
| Name, maker, trail | Exists | `name`, `brand`, `category`, `sub` | |
| Summary, introduction | Exists | `summary`, `intro` | |
| Opener photographs | Exists | `media.*`, `editorial.image` | |
| Counts | Derived | the listing's totals, the cards' layouts | |
| Composition name, photograph, page | Exists | product `name`, `media.card`, `slug` | |
| Layout | Derived | product `type.en` | Rule 2 above |
| Doors, worktop, rest of the legend | Exists | product `keyFacts`, `features` | Poetica 2's worktop added from the 2026 catalogue (D-197) |
| Which door close-up a composition uses | New (maker) | product `doors` | D-197 |
| Door close-ups | New (maker) | `doorDetails` | D-197 |
| Finishes index | Exists | `colours[]` by `group` | |
| Example cabinets | New (maker; names editorial) | `moduleExamples` | D-197 |
| Documents | Exists | `downloads[]` | By request |
| Room size, appliances, ordering codes, valid combinations | Unknown | – | Never shown; the band |

## Data, loading and budgets

| Item | Entry |
| --- | --- |
| Page type | `collection`: 300,000 bytes of HTML, 75,000 gzip, 3 record queries, 60 queries |
| Reads | The collection's record; its maker from the brand term; one slice of the family's listing tables; the band's showrooms. No product record |
| First HTML | Everything the page shows for its batch (above) |
| On demand | Nothing |
| Caches stale when | The collection's or a composition's record, the taxonomy, the site's words: all through `wp afd import`, which rebuilds the listing tables and empties the caches it knows |
| Addresses | One per language and batch. `?doc=` is a request address; a fragment (`#scavolini-poetica-5`) shows that composition. No filter has an address |
| Tests | `tests/wp/suites/kitchen-collection.mjs`, `tests/php/kitchen-collection.test.php`, `tests/content/kitchen-doors.test.ts` |

## Search and publication

| Decision | Requirement for this family | State |
| --- | --- | --- |
| Title | `seo.title`, else `{Name} · {Brand} · Αφοί Δελή` / `· Afoi Deli`; a later batch adds «σελίδα n» | Built |
| Description | `seo.description`, else `summary` | Built |
| Headings | The outline above, in the HTML before any script | Built |
| Canonical and languages | The page's own address without a query; `el`, `en`, `x-default` | Built |
| Indexing | `noindex` unless production, `published` and no `flags` (the base's rule) | Built |
| Sitemap | Published collections, both languages | Decided; the site's sitemap, later |
| Structured data | `CollectionPage` with an `ItemList` of the page's compositions, and `BreadcrumbList`. No `Product`, `Offer`, price or code | Built |
| Social picture | `media.hero`, else `media.card` | Built |

**What the patterns give for the pilot**

| | Greek | English |
| --- | --- | --- |
| Title | Poetica · Scavolini · Αφοί Δελή | Poetica · Scavolini · Afoi Deli |
| Description | Ζεστασιά και παράδοση. | Tradition and warmth. |

The description is the record's short summary: a `seo.description` would serve search better. **Awaiting the owner.**

**The questions the page answers**

| Question | Answered by | Field | If empty |
| --- | --- | --- | --- |
| Which Poetica compositions have an island? | The compositions' headings and layout labels (1 and 6) | product `type` | The names without groups |
| Which doors and worktop does a kitchen show? | Its legend | product `keyFacts` | Left out |
| Which other kitchens use this door? | The close-up's list | `doors`, `doorDetails` | The close-up alone |
| Which finishes are documented? | The finishes index | `colours` | Left out |
| How tall and deep are the cabinets? | The cabinets table | `moduleExamples` | Left out |
| Will it fit my room; are appliances included? | Nothing: the band | – | – |

## Sparse records to test on

The suite writes `zz-test-kitchen-sparse` with one composition (no legend, no doors) and no colours, close-ups,
cabinets, documents or photograph. Its page holds the one h1, the pending frame, its one composition with no filter, no
legend and no disclosure, no materials section, and the band.

## Verification and handoff

| Scenario | Expected | State |
| --- | --- | --- |
| The pilot, both languages | Every section the records can fill; every difference listed in the pull request | The suite; see the pull request |
| The sparse record | As above | The suite |
| Without script | Nine compositions, every close-up's links, every appointment link | Checked in Chrome |
| Keyboard | Arrows in the layout group; a door's button moves focus to its choice | Checked in Chrome |
| A request | The page, a composition, a file; a stray key refused | The suite |
| Other families | Unchanged | `npm run check`; `npm run test:wp` |
