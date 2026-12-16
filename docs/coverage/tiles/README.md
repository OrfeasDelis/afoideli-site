> Made on 16 December 2026 from the records of commit 44de85d by `npm run coverage -- --write`. It does not update itself: when records change, run that command again, and trust it only as far as its commit is the latest.

# Coverage: tiles

[All categories](../README.md)

## Tile collection page (`tile-collection`)

148 collections; 0 cannot be published. Required to publish: `name`, `brand`, `summary.el`, `summary.en`, `media.card.src`, `media.card.alt.el`, `media.card.alt.en`, `enquiry.types[]`.

| Field | Records lacking | Items lacking | Required |
| --- | ---: | ---: | :---: |
| `colours[].base` | 146 | 1,043 of 1,059 |  |
| `colours[].texture` | 146 | 1,043 of 1,059 |  |
| `formats.*[].note` | 137 | 312 of 314 |  |
| `technical.rows[].values[]` | 52 | 194 of 2,143 |  |
| `technical.rows[].norm` | 17 | 36 of 2,143 |  |
| `colours[].swatch` | 1 | 6 of 1,059 |  |
| `media.card.shown[].ref.id` | 3 | 4 of 5 |  |
| `formats.*[].codes.*` | 2 | 3 of 314 |  |
| `media.card.shown[].size` | 2 | 3 of 5 |  |
| `media.card.shown[].code` | 2 | 3 of 5 |  |
| `media.hero.shown[].ref.id` | 2 | 2 of 3 |  |
| `media.card.shown[].role` | 1 | 2 of 5 |  |
| `media.hero.shown[].role` | 1 | 2 of 3 |  |
| `media.hero.shown[].code` | 1 | 1 of 3 |  |
| `media.card.position` | 147 |  |  |
| `media.hero.position` | 147 |  |  |
| `media.wide.position` | 147 |  |  |
| `media.portraits` | 141 |  |  |
| `media.wide.src` | 81 |  |  |
| `media.wide.alt.{el,en}` | 81 |  |  |
| `media.wide.width` | 81 |  |  |
| `media.wide.height` | 81 |  |  |
| `sub` | 65 |  |  |
| `technical.source.{el,en}` | 11 |  |  |

Lists with no item (records): `media.hero.shown[]` 146, `media.card.shown[]` 145, `material.*` 71, `surfaces[]` 22, `technical.columns[]` 11, `technical.rows[]` 11, `formats.*` 10, `thickness[]` 10, `downloads[]` 9, `colours[]` 1, `facts[]` 1, `keyFacts[]` 1.

Held by no record or item of its kind, so not counted: `formats.*[].label`, `formatLegend[].badge`, `formatLegend[].meaning`, `media.card.caption`, `media.hero.caption`, `media.hero.shown[].size`, `media.wide.caption`, `media.wide.shown[].role`, `media.wide.shown[].product`, `media.wide.shown[].size`, `media.wide.shown[].code`, `media.wide.shown[].ref.id`, `media.gallery[].src`, `media.gallery[].width`, `media.gallery[].height`, `media.gallery[].alt.{el,en}`, `media.gallery[].caption`, `media.gallery[].position`, `media.gallery[].shown[].role`, `media.gallery[].shown[].product`, `media.gallery[].shown[].size`, `media.gallery[].shown[].code`, `media.gallery[].shown[].ref.id`, `downloads[].file`, `seo.title.{el,en}`, `seo.description.{el,en}`.

States, not measured: `status`, `colours[].status`, `applications[]`, `media.card.shown[].ref.type`, `media.hero.shown[].ref.type`, `media.wide.shown[].ref.type`, `media.gallery[].shown[].ref.type`, `technical.rows[].span`, `downloads[].type`, `downloads[].status`, `enquiry.types[]`.

## Product sheet, tile products (`product-sheet`)

551 products; 0 cannot be published. Required to publish: `name`, `brand`, `collection`, `type.el`, `type.en`, `enquiry.types[]`.

| Field | Records lacking | Items lacking | Required |
| --- | ---: | ---: | :---: |
| `finishes[].group.{el,en}` | 379 | 1,715 of 3,021 |  |
| `finishes[].image` | 184 | 1,328 of 3,021 |  |
| `finishes[].swatch` | 114 | 424 of 3,021 |  |
| `formats[].thickness` | 1 | 1 of 519 |  |
| `summary.{el,en}` | 542 |  |  |
| `media.card.src` | 21 |  |  |
| `media.card.width` | 21 |  |  |
| `media.card.height` | 21 |  |  |

Lists with no item (records): `formats[]` 42, `finishes[]` 33, `gallery[]` 21.

Held by no record or item of its kind, so not counted: `seo.title.{el,en}`, `seo.description.{el,en}`.

States, not measured: `status`, `finishes[].status`, `finishes[].separate`, `enquiry.types[]`.

## By maker

| Maker | Collections | Products | Cannot be published | Most often |
| --- | ---: | ---: | ---: | --- |
| [Ceramica Sant'Agostino](ceramica-sant-agostino.md) | 1 | 8 | 0 | finishes[].group.el (6) |
| [Florim](florim.md) | 71 | 364 | 0 | finishes[].group.el (241) |
| [Kronos](kronos.md) | 18 | 72 | 0 | finishes[].group.el (71) |
| [Mutina](mutina.md) | 2 | 8 | 0 | finishes[].group.el (8) |
| [Provenza](provenza.md) | 1 | 6 | 0 | finishes[].group.el (6) |
| [WOW Design](wow-design.md) | 55 | 93 | 0 | colours[].base (55) |
