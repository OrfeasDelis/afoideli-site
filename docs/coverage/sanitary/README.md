> Made on 25 December 2026 from the records of commit 7ee5910 and uncommitted changes by `npm run coverage -- --write`. It does not update itself: when records change, run that command again, and trust it only as far as its commit is the latest.

# Coverage: sanitary

[All categories](../README.md)

## Sanitary collection page (`sanitary-collection`)

4 collections; 0 cannot be published. Required to publish: `name`, `brand`, `summary.el`, `summary.en`, `media.card.src`, `media.card.alt.el`, `media.card.alt.en`.

| Field | Records lacking | Items lacking | Required |
| --- | ---: | ---: | :---: |
| `colours[].note` | 3 | 76 of 103 |  |
| `sub` | 3 |  |  |
| `media.hero.caption` | 3 |  |  |
| `media.wide.src` | 3 |  |  |
| `media.wide.width` | 3 |  |  |
| `media.wide.height` | 3 |  |  |
| `media.wide.alt.{el,en}` | 3 |  |  |
| `media.portraits` | 1 |  |  |

Lists with no item (records): `downloads[]` 2, `facts[]` 1.

Held by no record or item of its kind, so not counted: `media.wide.caption`, `media.gallery[].src`, `media.gallery[].width`, `media.gallery[].height`, `media.gallery[].alt.{el,en}`, `media.gallery[].caption`, `downloads[].file`, `seo.title.{el,en}`, `seo.description.{el,en}`.

States, not measured: `status`, `downloads[].type`, `downloads[].status`.

## Sanitary product page (`sanitary-product`)

51 products; 0 cannot be published. Required to publish: `name`, `brand`, `type.el`, `type.en`, `media.card.src`, `media.card.alt.el`, `media.card.alt.en`.

| Field | Records lacking | Items lacking | Required |
| --- | ---: | ---: | :---: |
| `finishes[].image` | 51 | 1,106 of 1,122 |  |
| `finishes[].note.{el,en}` | 38 | 997 of 1,122 |  |
| `finishes[].group.{el,en}` | 25 | 325 of 1,122 |  |
| `gallery[].caption.{el,en}` | 49 | 81 of 121 |  |
| `preview.parts[part: basin].shade.x` | 1 | 1 of 2 |  |
| `preview.parts[part: basin].shade.y` | 1 | 1 of 2 |  |
| `preview.parts[part: basin].shade.rx` | 1 | 1 of 2 |  |
| `preview.parts[part: basin].shade.ry` | 1 | 1 of 2 |  |
| `preview.image` | 49 |  |  |
| `preview.src` | 49 |  |  |
| `summary.{el,en}` | 8 |  |  |
| `category` | 4 |  |  |

Lists with no item (records): `preview.parts[]` 49, `options[]` 46, `features[]` 38, `related[]` 26, `keyFacts[]` 1.

Held by no record or item of its kind, so not counted: `seo.title.{el,en}`, `seo.description.{el,en}`, `downloads[].file`, `gallery[].position`, `media.card.position`, `preview.parts[part: basin].panels[].width`, `preview.parts[part: basin].panels[].x`, `preview.parts[part: cabinet].shade.x`, `preview.parts[part: cabinet].shade.y`, `preview.parts[part: cabinet].shade.rx`, `preview.parts[part: cabinet].shade.ry`.

States, not measured: `status`, `kind`, `finishes[].separate`, `downloads[].type`, `downloads[].status`, `imageMode`, `related[].type`, `options[].product.type`, `preview.review`, `preview.parts[].part`.

## By maker

| Maker | Collections | Products | Cannot be published | Most often |
| --- | ---: | ---: | ---: | --- |
| [Ceramica Cielo](ceramica-cielo.md) | 3 | 38 | 0 | finishes[].image (38) |
| [Ceramica Flaminia](ceramica-flaminia.md) | 1 | 13 | 0 | finishes[].group.el (13) |
