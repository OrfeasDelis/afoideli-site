> Made on 24 December 2026 from the records of commit 5ee8ac9 and uncommitted changes by `npm run coverage -- --write`. It does not update itself: when records change, run that command again, and trust it only as far as its commit is the latest.

# Coverage: taps

[All categories](../README.md)

## Tap collection page (`tap-collection`)

6 collections; 0 cannot be published. Required to publish: `name`, `brand`, `summary.el`, `summary.en`, `media.card.src`, `media.card.alt.el`, `media.card.alt.en`.

| Field | Records lacking | Items lacking | Required |
| --- | ---: | ---: | :---: |
| `colours[].swatch` | 4 | 30 of 73 |  |
| `media.card.caption` | 5 |  |  |
| `media.hero.position` | 5 |  |  |
| `media.wide.caption` | 5 |  |  |
| `media.hero.caption` | 4 |  |  |
| `media.wide.src` | 3 |  |  |
| `media.wide.width` | 3 |  |  |
| `media.wide.height` | 3 |  |  |
| `media.wide.alt.{el,en}` | 3 |  |  |
| `media.portraits` | 2 |  |  |

Lists with no item (records): `downloads[]` 5, `facts[]` 3.

Held by no record or item of its kind, so not counted: `media.card.position`, `media.wide.position`, `media.gallery[].src`, `media.gallery[].width`, `media.gallery[].height`, `media.gallery[].alt.{el,en}`, `media.gallery[].caption`, `media.gallery[].position`, `technical.columns[]`, `technical.source.{el,en}`, `technical.rows[].label.{el,en}`, `technical.rows[].values[]`, `downloads[].file`, `seo.title.{el,en}`, `seo.description.{el,en}`.

States, not measured: `status`, `technical.rows[].span`, `downloads[].type`, `downloads[].status`.

## Tap product page (`tap-product`)

256 products; 0 cannot be published. Required to publish: `name`, `brand`, `type.el`, `type.en`, `media.card.src`, `media.card.alt.el`, `media.card.alt.en`.

| Field | Records lacking | Items lacking | Required |
| --- | ---: | ---: | :---: |
| `finishes[not separate].image` | 183 | 2,157 of 2,687 |  |
| `finishes[not separate].swatch` | 140 | 783 of 2,687 |  |
| `finishes[separate].note.{el,en}` | 53 | 63 of 424 |  |
| `technical.source.{el,en}` | 188 |  |  |
| `summary.{el,en}` | 33 |  |  |
| `collection` | 31 |  |  |

Lists with no item (records): `scope.included[]` 243, `scope.separate[]` 205, `technical.columns[]` 188, `technical.rows[]` 188, `features[]` 119, `finishes[]` 12, `downloads[]` 2.

Held by no record or item of its kind, so not counted: `seo.title.{el,en}`, `seo.description.{el,en}`, `finishes[separate].image`, `finishes[not separate].group.{el,en}`, `downloads[].file`.

States, not measured: `status`, `finishes[].status`, `finishes[].separate`, `downloads[].type`, `downloads[].status`.

## By maker

| Maker | Collections | Products | Cannot be published | Most often |
| --- | ---: | ---: | ---: | --- |
| [Fantini](fantini.md) | 1 | 42 | 0 | finishes[not separate].image (42) |
| [Fima](fima.md) | 2 | 88 | 0 | finishes[not separate].image (88) |
| [Treemme](treemme.md) | 1 | 12 | 0 | colours[].swatch (1) |
| [Zucchetti](zucchetti.md) | 2 | 114 | 0 | finishes[not separate].image (53) |
