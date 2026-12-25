> Made on 25 December 2026 from the records of commit f743424 and uncommitted changes by `npm run coverage -- --write`. It does not update itself: when records change, run that command again, and trust it only as far as its commit is the latest.

# Coverage: what each record lacks for its page

Each category's page template is fixed by its lock (`docs/locks/`). For every record a lock draws, this report lists which of the fields its page shows the record lacks (D-091). A record **cannot be published** while it lacks a field of the lock's `publish.requires`; any other missing field means **the page shows less**. A field of a list, such as `finishes[].image`, is counted per item: "1 of 11" hold it, and the items that lack it are named.

Where a state of a list's items sorts them into kinds that carry different fields, each kind is counted apart: `finishes[not separate].image` (the finishes) and `finishes[separate].image` (the articles sold separately). A field no record holds, or no item of a kind holds in any record, is named once and not counted as a gap.

Not measured: fields that are only a state (`status`, `finishes[].separate`: a boolean or a choice of values), and the record's own notes, `unknown[]` and `flags[]`, which say what the maker does not state; their count stands beside each record.

## By category

| Category | Page | Records | Cannot be published | Biggest gaps |
| --- | --- | ---: | ---: | --- |
| [kitchens](kitchens/README.md) | Kitchen collection page (`kitchen-collection`) | 1 | 0 | `colours[].note.{el,en}` 3 of 155 items; `moduleExamples.rows[].baseHeightsMm[]` 3 of 6 items |
| [sanitary](sanitary/README.md) | Sanitary collection page (`sanitary-collection`) | 4 | 0 | `colours[].note` 76 of 103 items; `sub` 3 records; no `downloads[]` 2 records |
| [sanitary](sanitary/README.md) | Sanitary product page (`sanitary-product`) | 51 | 0 | `finishes[].image` 1,106 of 1,122 items; `finishes[].note.{el,en}` 997 of 1,122 items; `preview.image` 49 records; no `preview.parts[]` 49 records |
| [taps](taps/README.md) | Tap collection page (`tap-collection`) | 6 | 0 | `colours[].swatch` 30 of 73 items; `media.card.caption` 5 records; no `downloads[]` 5 records |
| [taps](taps/README.md) | Tap product page (`tap-product`) | 256 | 0 | `finishes[not separate].image` 2,157 of 2,687 items; `finishes[not separate].swatch` 783 of 2,687 items; `technical.source.{el,en}` 188 records; no `scope.included[]` 243 records |
| [tiles](tiles/README.md) | Collection page (`tile-collection`) | 148 | 0 | `colours[].setting.src` 1,301 of 1,302 items; `colours[].setting.width` 1,301 of 1,302 items; `media.card.position` 171 records; no `formatLegend[]` 171 records |
| [tiles](tiles/README.md) | Product sheet, tile products (`product-sheet`) | 357 | 0 | `finishes[].group.{el,en}` 1,180 of 1,778 items; `finishes[].swatch` 281 of 1,778 items; `summary.{el,en}` 348 records; no `gallery[]` 13 records |
| [natural-materials](natural-materials/README.md) | Collection page (`tile-collection`) | 4 | 0 | `colours[].setting.src` 1,301 of 1,302 items; `colours[].setting.width` 1,301 of 1,302 items; `media.card.position` 171 records; no `formatLegend[]` 171 records |
| [parquet](parquet/README.md) | Collection page (`tile-collection`) | 1 | 0 | `colours[].setting.src` 1,301 of 1,302 items; `colours[].setting.width` 1,301 of 1,302 items; `media.card.position` 171 records; no `formatLegend[]` 171 records |
| [shading](shading/README.md) | Collection page (`tile-collection`) | 1 | 0 | `colours[].setting.src` 1,301 of 1,302 items; `colours[].setting.width` 1,301 of 1,302 items; `media.card.position` 171 records; no `formatLegend[]` 171 records |
| [accessories](accessories/README.md) | Collection page (`tile-collection`) | 3 | 0 | `colours[].setting.src` 1,301 of 1,302 items; `colours[].setting.width` 1,301 of 1,302 items; `media.card.position` 171 records; no `formatLegend[]` 171 records |
| [wall-panels](wall-panels/README.md) | Collection page (`tile-collection`) | 7 | 0 | `colours[].setting.src` 1,301 of 1,302 items; `colours[].setting.width` 1,301 of 1,302 items; `media.card.position` 171 records; no `formatLegend[]` 171 records |
| [furniture](furniture/README.md) | Collection page (`tile-collection`) | 5 | 0 | `colours[].setting.src` 1,301 of 1,302 items; `colours[].setting.width` 1,301 of 1,302 items; `media.card.position` 171 records; no `formatLegend[]` 171 records |
| [wellness](wellness/README.md) | Collection page (`tile-collection`) | 1 | 0 | `colours[].setting.src` 1,301 of 1,302 items; `colours[].setting.width` 1,301 of 1,302 items; `media.card.position` 171 records; no `formatLegend[]` 171 records |
| [mirrors](mirrors/README.md) | Collection page (`tile-collection`) | 1 | 0 | `colours[].setting.src` 1,301 of 1,302 items; `colours[].setting.width` 1,301 of 1,302 items; `media.card.position` 171 records; no `formatLegend[]` 171 records |
| [radiators](radiators/README.md) | Collection page (`tile-collection`) | 1 | 0 | `colours[].setting.src` 1,301 of 1,302 items; `colours[].setting.width` 1,301 of 1,302 items; `media.card.position` 171 records; no `formatLegend[]` 171 records |

## Not measured: no lock yet

| Type | Category | Records |
| --- | --- | ---: |
| brand | no category | 22 |
| product | accessories | 29 |
| product | furniture | 43 |
| product | kitchens | 9 |
| product | radiators | 11 |
| product | shading | 1 |
| product | wall-panels | 88 |
| product | wellness | 4 |
| showroom | no category | 2 |

## Commands

```
npm run coverage                               the summary
npm run coverage -- --collection=<id>          every gap of a collection and its products, item by item
npm run coverage -- --product=<id>             every gap of one product
npm run coverage -- --field=<path>             which records lack a field
npm run coverage -- --since=origin/main        what changed against another commit's records
npm run coverage -- --json                     the whole result, for a tool or a scraping agent
npm run coverage -- --write                    write this folder again
```

## Listings

[What each category page's cards and filters read, and the categories with no listing yet](listings.md).
