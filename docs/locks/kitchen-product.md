# Lock: Kitchen variation page

The page of each kitchen of a model: its whole photograph with the points where a material can be looked at closely, its
layout and two finishes, the model's selected materials and another variation. Designed on Scavolini Poetica (#159, D-232).

| Item | Entry |
| --- | --- |
| Pages | `/products/<slug>/` and `/en/products/<slug>/`; the page answers before the pack's redirect to the model's page |
| Records | Product records with `category: kitchens`, or whose collection has it (nine on 26 December 2026, all `status: review`) |
| Pilot | `scavolini-poetica-3-1` and `scavolini-poetica-1` |
| Specification | `docs/design/pages/KITCHEN_PRODUCT.md` |
| Approved | Design: pull request #159, merged by the owner at 1076dcb; his brief of 26 December 2026: "Whatever we design here is final." Build: pull request #164, merged by him the same day at 16:03 Athens time, merge commit `b732c8d`; his word after it, "All merged" (D-234) |

## 1. What to collect

As the kitchen collection's lock says for all three pages (`kitchen-collection.md`, part 1). This page's own rules:

1. **The photograph is the whole kitchen, uncropped** (`media.card`), 1600 px wide or more.
2. **A point stands on that very file** (`kitchen.points.image`), at a share of its width and height in per cent, placed by eye on the
   part and looked at again whenever the photograph changes. Points of another file are not shown.
3. **A point says a part and a material the kitchen's own legend prints for that part.** A close-up the model holds is named by its id
   (`{ "door": "…" }`), any other by the legend's words. What the legend does not say has no point.
4. **No text for one kitchen alone.** What a page says is its layout and its finishes; the description adds the model's introduction.

| The page shows | Record field | Needed to publish | When the source is silent |
| --- | --- | --- | --- |
| The photograph | `media.card` | yes | The pending frame; no points, no full view |
| Points | `kitchen.points` | – | Left out, with their line of help |
| Layout | `type` | yes | The maker's own words where they are none of the four |
| Two finishes | `kitchen.palette` | – | Left out |
| Selected materials | the collection's `doorDetails` | – | The section left out |

Never collected: as the collection's lock.

## 2. How the page is laid out

One template draws every page of this family: the files of the data file's `layout.files`. No slot.

| Order | Section | Shows when | On a phone | On a wide screen |
| --- | --- | --- | --- | --- |
| 1 | Trail; previous, «4 / 9», next | Always; the neighbours where there are two or more | One row | One row |
| 2 | Photograph, points, close look, full view | Always; the points where the record has them | Edge to edge, first | Six tenths of the width |
| 3 | Maker, name, layout, finishes, appointment, save | Always | Under the photograph | Beside it |
| 4 | Selected materials | One or more | Two a row | Four a row |
| 5 | Another variation, and the way to all | Another exists | The photograph first | The words beside it |
| 6 | The request band | Always | The frame's | The frame's |

## 3. How it is published and found

| Output | Rule for this family | State |
| --- | --- | --- |
| Title | `seo.title`, else «Poetica · Γωνιακή · Dust · Pietra Avorio Abitum · Scavolini · Αφοί Δελή» | built |
| Description | `seo.description`, else the maker, that name and the model's introduction | built |
| Headings | H1 the model's name; H2 selected materials (H3 each), the other variation, the band | built |
| Canonical and languages | Its own address without a query; el, en, x-default | built |
| Indexing and the sitemap | `noindex` until production and `published` with no `flags` | built; sitemap decided |
| Structured data | `ItemPage`, `Product` (the whole public name, maker, layout, photograph), `BreadcrumbList`; nothing sold | built |
| Older addresses | `/kitchens/<slug>/` leads to the kitchen's place on the model's page, as before | built |

| Asked | Answered by | Field |
| --- | --- | --- |
| Which materials does this kitchen have, and where? | The points; the two finishes | `kitchen.points`, `kitchen.palette` |
| What else is there with this layout? | «Δείτε επίσης» | product `type` |

## 4. What loads when, and its budgets

Reads its record, its model's, one slice of the `kitchen-collection` listing (at most 96) and the band's two showrooms. Everything is in
the first HTML; the full view fetches the photograph itself when opened. Stale only when `wp afd import` runs.

The `product` page type's budgets: 300,000 bytes, 75,000 gzip, 4 record queries, 60 queries. Measured by the suite on 26 December 2026
(MariaDB, stage review), the first of the nine: Greek 45,970 bytes, 9,393 gzip; English 43,040 and 8,320; 26 queries, 4 of them records.

| Test | Holds |
| --- | --- |
| `tests/wp/suites/kitchen-product.mjs` | The nine in both languages against the owner's matrix: answered without a redirect, neighbours, points, materials in order, the other variation, titles, structured data, no number or code; the older addresses; a sparse kitchen; points of another photograph; the budgets |
| `tests/browser/kitchens.mjs` | A point by keyboard and by hand, Escape and focus, the full view, the round of nine, saving in two languages, a photograph that fails, no script, six widths |
| `tests/content/kitchen-doors.test.ts` | Points and finishes say what the legend says |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- kitchen-product --decision=D-NNN --note="what changed"`. The data file keeps the history.
