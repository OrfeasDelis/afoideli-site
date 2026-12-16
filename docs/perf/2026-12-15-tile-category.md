# Measurements: the tiles category on the listing tables

15 and 16 December 2026 (D-103, D-105). `main` at `763fbe1` against the branch `perf/tile-category-listing`, the same
records, the same machine. How to read them is `docs/rules/performance.md`, "What is measured, and how it is reported".

**The machine.** A cloud workspace with two CPU cores: WordPress 7.2, PHP 8.3 (`php -S`, one worker, no compression),
MariaDB 10.11, Polylang (free), no page cache and no object cache. It is not a web host. Times are for comparing the
two versions on one machine, not for predicting a host's.

## Measured: today's catalogue (148 tile collections, 551 products)

`node scripts/perf/measure.mjs`, 12 requests a page, the first apart.

| Page | | `main` | Branch |
| --- | --- | ---: | ---: |
| `/categories/tiles/` | HTML, bytes | 1,019,002 | 76,477 |
| | HTML, gzip | 137,577 | 14,309 |
| | Elements | 11,205 | 757 |
| | Cards in the HTML | 699 | 48 |
| | Checkboxes in the HTML | 1,407 | 0 (one template) |
| | Queries | 721 | 18 |
| | Queries that read a whole record | 699 | 0 |
| | PHP memory, peak | 40 MB | 6 MB |
| | First byte, warm, p75 | 290 ms | 46 ms |
| `/en/categories/tiles/` | HTML, bytes / gzip | 966,879 / 129,619 | 67,861 / 12,483 |
| `/categories/tiles/stone/` | HTML, bytes / queries | 279,670 / 720 | 74,944 / 18 |
| `/categories/tiles/bricklane/` (one collection) | HTML, bytes / queries / record queries | 22,645 / 720 / 699 | 22,196 / 18 / 0 |
| `/categories/tiles/wallpaper/` (Not found) | Queries before answering | 718 | not measured again; the route reads one row |
| A filter answer | warm p50 / p95 / max, 60 selections | in the browser | 23 / 30 / 72 ms |
| The import | building the family's tables, 1,398 cards | none | 0.8 s; 0 s when nothing changed |

## Measured: an isolated copy with 5,000 tile products

`node scripts/perf/scale.mjs --products=5000`: 5,000 tile products in 1,480 collections by 76 makers, with the rest of
the catalogue as it is, imported through `wp afd import --dir` into a site of its own. Never in the real catalogue.

| `/categories/tiles/` | `main` | Branch |
| --- | ---: | ---: |
| HTML, bytes | 8,893,002 | 82,864 |
| HTML, gzip | 554,444 | 9,866 |
| Elements | 81,885 | 760 |
| Checkboxes | 6,304 | 0 |
| Queries | 6,564 | 26 |
| Queries that read a whole record | 6,540 | 0 |
| PHP memory, peak | 367 MB (with the limit raised to 1 GB) | 6 MB |
| First byte, warm, p75 | 1,993 ms | 25 ms |
| Bricklane: queries / first byte | 6,513 / 1,169 ms | 24 / 20 ms |
| Page 100 of the products | no such page | 84,055 bytes, 26 queries, 20 ms |
| A filter answer, warm p50 / p95 / max (75 selections) | in the browser, over 6,480 cards | 18 / 24 / 35 ms |
| A typed name, p75 / max | in the browser | 40 / 50 ms |
| The listing tables | none | 59 MB in five tables; 12,960 cards; built in 7 s at the end of the import |

From 699 to 6,480 cards the branch's first HTML grew by 8% and its queries from 18 to 26 (the looks' terms; the count
does not depend on the number of records).

## 20,000 tile products: not reached

The import of the 20,000 copy did not finish; what was measured instead, 8,647 products, and why, is in
`docs/perf/2026-12-16-scale.md`.

## Synthetic: Chrome on a stated phone profile

Chrome 390 × 844, CPU slowed four times, 1.6 Mbit/s down, 150 ms round trip, the pictures stubbed, five runs. A lab
number on this machine's uncompressed server: not a real-user number.

| | `main` | Branch | Target |
| --- | ---: | ---: | ---: |
| Largest paint, p75 | 4,300 ms | 3,564 ms | 2,500 ms: **missed by both** |
| Layout shift | 0.000 | 0.000 | 0.1 |
| Typing to the right results, p75 | in the browser | 471 to 534 ms | 500 ms: at the edge |
| Feedback after a key | – | the lists are marked busy in the same task as the key | 200 ms |

**Why the largest paint misses.** The page waits for three style sheets (173 KB uncompressed), five fonts (155 KB) and
the frame's scripts (189 KB), which this server sends without compression; and with real pictures the first card's
picture is a file of 100 to 300 KB. Neither is the listing's: the first is the host's compression and the frame's
assets, the second is the picture store serving one size. Both are in "Not done".

## Measured: pictures on a phone

With the real picture store, 390 px, the opening screen: the branch asked for 9 pictures, 1,562,955 bytes in all;
`main` for 11, 1,770,111 bytes. Only the first is loaded at once; the rest are lazy; each keeps its `width`, `height`
and position. The store serves one size of each picture, so a card downloads a file made for a full-width view.

## Query plans

`wp eval-file scripts/perf/explain.php`, today's catalogue.

| Query | Plan |
| --- | --- |
| A plain slice (24 products from position 240) | `afd_listing_scope`: a range of the primary key |
| The totals of a selection of three groups | Starts from the chosen values (`choice` key, an index range), then the card's place (`item` key) and the other groups by primary key (`eq_ref`), all from indexes |
| A slice of that selection | The same, ordered by position, 24 rows |
| What a group still offers under it | The same join, grouped by choice |
| A typed name | The page's sequence, each card's search key compared: grows with the page's cards (40 ms at 5,000 products) |
| The cards of a slice | `afd_listing_items`: 12 rows by primary key for 12 cards |
| A page of a group's choices | `afd_listing_choices`: the `ord` key |

## Not done, and not measured

- **A host.** No time here is a host's. Warm first byte at p75 under 800 ms and a filter answer at p95 under 300 ms
  are met on this machine by a wide margin; they are to be measured on staging with the commands in
  `docs/runbook.md`, "The listing tables".
- **A page cache.** None was run. The pages and the route's answers are cacheable by design (`Cache-Control: public`
  on the route); cold origin and warm origin are what is above; a confirmed page-cache hit was not measured.
- **Real-user INP.** Not measurable before the site is live.
- **Smaller pictures for cards.** Needs the picture store's sizes (`docs/architecture.md`, "Not built yet").
- **The frame's own weight** (style sheets, fonts, scripts, the 36 KB of interface words every page fetches): the
  frame is not a family under these rules yet (`docs/rules/performance.md`, "Older pages to follow up").
- A real phone, Safari, Firefox, touch, a screen reader.
