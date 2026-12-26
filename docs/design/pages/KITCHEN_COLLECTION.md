# Kitchen collection page

The page of a kitchen model (`category: kitchens`): its name, maker, designer and Afoi Deli's introduction; its variations,
each told by its photograph, its layout and its two finishes; the model's selected materials; the request band. It is the
second of the kitchens' three levels (D-230): the Kitchens page leads to it (`CATALOGUE_CATEGORY.md`), and each variation
has its own page (`KITCHEN_PRODUCT.md`).

## Identity and status

| Item | Entry |
| --- | --- |
| Page family and visitor task | `kitchen-collection`. See the kitchens of one model, narrow them by layout, keep one, open one, ask for a showroom visit |
| Routes and languages | `/collections/<slug>/` and `/en/collections/<slug>/`; `/collections/<slug>/page/<n>/` for a later batch of variations |
| Primary action | Open a variation; request a showroom visit |
| Pilot | Scavolini Poetica, `scavolini-poetica` |
| Design status | Approved: `docs/design/proposals/catalogue-category/kitchens/` (#159), final by the owner's brief of 26 December 2026. It replaces `docs/design/proposals/kitchen-collection/`, but for that folder's four door close-ups, which it uses |
| Data status | The pilot's records are hand-kept (no digest road for kitchens) |
| Implementation status | Built (D-230) |

## The name of a kitchen

One rule, `afoideli-core/inc/kitchens.php`, for every place that prints one: the model's name is its collection's; a variation
is told by its layout and its two finishes; the maker's number («Poetica 3.1») is never shown. The record's `name`, its id, its
slug and its address keep it. Kitchens only.

| Where | Shows | Read from |
| --- | --- | --- |
| Cards, saved list | Poetica, then «Γωνιακή · Dust · Pietra Avorio Abitum» | The listing card's `model`, `setting` |
| Search | The same, after the maker | The search entry |
| An enquiry's label and its email | Scavolini Poetica · Γωνιακή · Dust · Pietra Avorio Abitum | `afoideli_kc_enquiry_resolve()`, from the record, before the pack's frozen words |
| Boards, WordPress's own title of the post | The same | `afoideli_public_product_name()` |
| A list saved before, or in the other language | The same, in the page's language | `GET /wp-json/afd/v1/kitchens?lang=&ids=`; what is stored is not changed |

## Layout and information

Classes are the design's (`.k-*`); the page's root is `main.k-page[data-page="model"]`.

| Section in reading order | Visitor question | Field keys | Required condition | Behaviour when absent |
| --- | --- | --- | --- | --- |
| 1. Trail | Where am I? | `category`, `name` | Always | – |
| 2. Introduction | What is this, who makes and who designed it? | `name` (the one H1), `brand`, `kitchen.intro`, the key fact «Design» | Always | `summary` for the introduction; no credit; no jump without materials |
| 3. Variations (`#rooms`) | Which kitchens are there? | From the listing tables: `media.card`, layout (`type`), `kitchen.palette` | One or more | Left out. No picture: the pending frame. No finishes: the line left out. One layout: no filter |
| 4. The floor-plan invitation | What do I bring? | Interface words | The band offers a showroom visit, and the cards shown are an odd number | Left out |
| 5. Selected materials (`#materials`) | What is it made of? | `doorDetails[]` in order: `label`, else `name`; `image`, cleared | One or more | The item, or the section with its jump, left out |
| 6. The request band | How do I discuss it? | `enquiry.types`: information, showroom visit | Always | – |

**Phone.** One variation a row; materials two a row. **Wide.** Two variations; four materials.

**The layout.** One choice, open on all. The page that holds every variation shows and hides them, and writes `?layout=corner` in
its address, for Back, a shared link and the other language. A model with more than 24 variations asks the server: a choice is
that layout's first page. An unknown layout changes nothing. **Without script** the layouts are plain links, and every variation is
listed with its link.

**A variation's id is its place on the page** (`#scavolini-poetica-3-1`): the older addresses that lead there open on it, whatever
the choice.

**Never on the page:** codes, thicknesses, measurements, the maker's door words, cabinet modules, the finish catalogue, the rooms a
door is shown in, documents. They stay in the records. `?doc=` still names a file for an address kept from before.

## Heading outline

- H1 the model's `name`
  - H2 «Παραλλαγές» / "Variations", with their number
    - H3 the model's name, on each card
    - H3 «Έχετε ήδη κάτοψη;» / "Have a floor plan?"
  - H2 «Ενδεικτικά υλικά» / "Selected materials"; H3 each
  - H2 the band's own

## Fields

| Key | Outcome | Note |
| --- | --- | --- |
| `kitchen.lead`, `kitchen.intro` (collection) | New, editorial | Afoi Deli's words, approved with the design; `lead` is the Kitchens page's |
| `kitchen.image`, `kitchen.detail` (collection) | New, editorial | The Kitchens page's room, and which close-up lies over it |
| `doorDetails[].label` | New, editorial | A short name where the maker's is longer |
| `doorDetails[].image` | New (maker) | The four close-ups; on file since D-230 |
| `kitchen.palette` (product) | New: chosen by Afoi Deli among the maker's | Two finishes, each printed in the kitchen's own legend: `npm run content:check` refuses any other |
| `kitchen.points`, `portrait`, `detail` (product) | New, editorial | A variation's page and the Kitchens page |
| `media.card` (product) | Exists | The whole photograph of the catalogue, uncropped. The maker's web picture stays in `gallery` |
| Layout | Derived | The maker's caption, `type.en`, never a picture |

All optional: `schema/VERSION` stays 6.

## Data, loading and budgets

| Item | Entry |
| --- | --- |
| Page type | `collection`: 300,000 bytes of HTML, 75,000 gzip, 3 record queries, 60 queries |
| Reads | Its own record; its maker from the brand term; one slice of the listing tables; the band's showrooms. No product record |
| First HTML | Everything the page shows for its batch |
| On demand | Nothing |
| Caches stale when | `wp afd import` runs |
| Tests | `tests/wp/suites/kitchen-collection.mjs`, `tests/php/kitchen-collection.test.php`, `tests/php/kitchens.test.php`, `tests/content/kitchen-doors.test.ts`, `tests/browser/kitchens.mjs` |

## Search and publication

| Decision | Requirement for this family | State |
| --- | --- | --- |
| Title | `seo.title`, else `{Name} · {Brand} · Αφοί Δελή`; a later batch adds «σελίδα n» | Built |
| Description | `seo.description`, else `kitchen.intro`, else `summary` | Built |
| Canonical and languages | The page's own address without a query; `el`, `en`, `x-default`. The page's own links to the other language keep the layout | Built |
| Indexing | `noindex` unless production, `published` and no `flags`. A layout is never in a sitemap | Built |
| Structured data | `CollectionPage` with an `ItemList` of the variations, each by its whole public name; `BreadcrumbList`. No price, offer or availability | Built |

## Sparse records to test on

`zz-test-kitchen-sparse` (one variation, no photograph, words, finishes or materials) and `zz-test-kitchen-long` (26 variations).
