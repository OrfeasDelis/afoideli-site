# The Moodboards index

The data behind `/moodboards/` and `/en/moodboards/` (D-140 to D-145). The owner's brief of 19 December 2026, section
5, authorised the import rule of the frame proposal's notes (`docs/design/proposals/frame/NOTES.md`, "Scraping and
import rule for Claude") ahead of the board editor. This page is the rule as built. The board editor, its page family
and its lock come later, in their own pull requests, from the merged design (#76). Nothing here changes a record, a
template or a lock.

## The rule

**Every collection shown under a brand has exactly one entry, in each language its page is published in.** No list is
kept: `wp afd import` derives the index from the records table on the first import and on every import after it.

| Question | Answer |
| --- | --- |
| Which collections | A collection is shown under its brand in a language when its record is not retired, its brand has a record, and its page in that language has the status `publish` (`afoideli_moodboards_shown()`). The brand pages use the same rule: the brand family, when it is built, lists the collections this function accepts, or reads this index |
| Which statuses | The importer decides a page's status, never the index. At the stage `review` (staging, a disposable site, today) every record's page is published, whatever its file's status: the index holds all 180 collections. At the stage `production` only a record whose file says `published` has a published page: every record says `review` today, so the index is empty there until a record is published by a pull request. A draft is never published by the index |
| Which id | The collection's record id, the id the listings, the search and the brand pages use. A rename changes the name, never the id. Two collections of the same name under two brands are two ids |
| Duplicates | Greek and English are one id in two languages. A redirect's old address is no record and never an entry (the check fails an entry at a redirected address). A collection filed in several categories (its own, and its products' own `category` and `subs`) is one entry carrying every category and look |
| Searching | Each entry's words are its name, its maker's name and the names of its categories and looks in both languages; each choice's are its finish's names in both languages, its model, its component, its collection and maker. Folded as the site search folds them. A query finds an entry when every word is in its words or in one of its choices'; the first such choice is named as `match`, so that the editor opens on that finish |

## The choices

A choice is one picture a board can place, read from the records only (`inc/moodboards/derive.php`).

1. **A product's finish** (documented, not an article sold separately), for each product of the collection whose page
   is published in that language:
   - the photograph the product's record names for that finish (`finishes[].image`, a position in its gallery):
     `isolated-product` for a product photographed alone, `tile-sample` for a surface material photographed alone,
     `detail` for a product photographed in its setting;
   - else the finish's own sample (`swatch`): `tile-sample` for tiles, wall panels, parquet and natural materials, whose
     sample is the material's face, placed edge to edge; `chip` for any other category;
   - else nothing: the finish is reported as an **unmapped variant**.
2. **A product offered in no finish** (a wall panel, a mixer body): its own card photograph, when the record says it
   is photographed alone (`imageMode: isolated`): `tile-sample` for a surface, else `isolated-product`. One article,
   so an exact configuration when it has no format (or one with one code). A product photographed only in a setting
   gives no choice.
3. **A colour of the collection** with its sample, that no product's choice already shows: a visual reference of the
   range (`tile-sample` or `chip`).
For a surface (tiles, wall panels, parquet, natural materials) the choices are ordered with the collection's own colour
samples first, in its order, then decors and mosaics: a search or a card opens on the field tile.

4. **The collection's photograph** (`media.card`) is the entry's cover, always marked `collection-photo` and labelled.
   It is never a finish.

What a choice never is:

- **A room photograph read as a finish.** Only the record's own tie of a finish to a picture makes a `detail`.
- **One model's finish offered for another.** A choice of a tap, a basin, a cabinet belongs to its one product: two
  models with the same finish sample are two choices. Only a surface material's sample shared by its formats (the same
  colour in 30×60 and 60×60) is one choice, which then names no model and no article.
- **A size or an article code** in anything a visitor reads (D-160): labels, models, components and alternative texts
  are read without them (a word of four characters or more with three digits is a code). A model named only by its
  code is shown by its product's type; a finish named only by a size or a code by the colour or collection name its
  record holds, and the report counts it (`renamed`). The identifiers stay whole. The specifications stay whole in
  the records.
- **A special piece** (steps, skirtings, gradone and the like, D-125): left out by the words of
  `lib/content/tile-trims.ts`, as the content check already refuses them; reported if one ever appears.
- **An illustration.** The kind exists, labelled; none is produced until the owner approves an illustration (D-143).

## Exact configurations and visual references

A choice is an **exact configuration** only when the records prove one article (D-142):

- one product and one finish of it, or a product offered in no finish (a choice standing for several formats or
  products is not);
- the product's finishes form a single group (a finish of the basin of a product whose cabinet has finishes of its own
  does not fix the article: such a choice names its `component`);
- the product has no format, or exactly one, whose code for that finish is printed (then the code is the
  configuration's).

A sanitary product is the exception (D-164): its own page decides, as it saves and requests it. Inside WordPress the
build and the selection route ask the theme (the filter `afoideli_moodboards_page_selection`, answered with the sanitary
family's `afoideli_sanprod_enquiry_resolve()`): the parts are the page's palettes (the basin, the cabinet, the towel rail;
a lacquered and a wooden cabinet are one part), a finish of a piece of one part is the exact product (`?fin=`), and the
parts of a piece of several are exact together only when every part is chosen. A change to that family's rule changes
no record, so it rebuilds the index with `wp afd moodboards build --force`, or with a new revision of the rule.

Its answer carries `exact: true` and `ref: { product, finish, code }`: what a saved item, a list or a quote line will
need. Every other choice is a **visual reference**: `exact: false`, `ref: null`. With no product reference it cannot
become a list or quote line; the editor will say so before saving or requesting a quote (the UI pull request).

Kept on the server only, in the column `internal` of each choice (never in an answer): the source address of the
record, the product ids, the finish ids, the component, and the configuration id (the code, or `<product>:<finish>`).

## The tables, the build and the caches

| Table or option | Holds |
| --- | --- |
| `{prefix}afd_moodboards` | One row per entry and language: order, id, brand, categories (`,tiles,`), looks, signature, words, card |
| `{prefix}afd_moodboard_choices` | One row per choice: entry, order, choice id, exact, words, the public answer, the internal ids |
| Option `afd_moodboards_state` | The build in use, its languages, fingerprint, counts and report, each entry's signature (not autoloaded) |
| Option `afd_moodboards_live` | The build a request reads, its languages, the shape and rule revisions (small, autoloaded) |

- **Built** at the end of `wp afd import` and `wp afd retire`, after the listings, the search and the frame, and by
  `wp afd moodboards build [--force]`. Its fingerprint is every brand, collection and product record's hash, where
  each page is published, the category names and the rule's revision (`AFOIDELI_MOODBOARDS_RULE`): an addition, an
  edit, a reclassification, a publication, an unpublication and a retirement each change it. An unchanged catalogue is
  not built again (a second import says `Moodboards: unchanged`).
- **Checked before it is published**: as many rows as entries and choices, and exactly the collections shown under a
  brand, none missing and none twice, in each language. A build that fails keeps the last one in use and fails the
  import.
- **Published** by one write of the option; the older rows are deleted. The log names how many entries were added,
  changed and removed (by each entry's signature), the action `afoideli_moodboards_published` receives their ids, and
  the caches are asked to empty (`afoideli_listing_purge()`).
- **Not a source**: `wp afd moodboards build --force` makes it again from the records table.

## The read route (for the board editor)

Public, read-only, bounded, the same for every visitor; a language other than `en` is answered in Greek, as the
listing and search routes answer it. The suite counts each route's own queries with the test's helper: `Cache-Control: public, max-age=300, s-maxage=3600` and the
build in `X-AFD-Build`; 503 with `no-store` before the first build. No board is stored on the server.

| Request | Answer |
| --- | --- |
| `GET /wp-json/afd/v1/moodboards?lang=&q=&brand=&category=&offset=&limit=` | `{ build, total, entries }`: a page of cards in the index's order (by maker, then name), 24 by default, 48 at most. A card: `id`, `name`, `brand`, `brandName`, `href`, `cover` (labelled collection photo, or null), `categories` and `looks` (`{ id, label }`), `choices` (count), `exact` (count), `photoOnly`, and `match`: the first choice whose words hold every word of `q`, or null. Two queries of its own, three with words (the build is read from the autoloaded option `afd_moodboards_live`) |
| `GET /wp-json/afd/v1/moodboards/<collection>?lang=&offset=&limit=` | `{ build, found, total, choices }`: a page of one entry's choices, fetched when the visitor opens it. A choice: `id`, `label`, `model`, `component`, `image` (`src`, `width`, `height`, `alt`; 0 where a sample's size is not recorded), `type`, `labelled`, `exact`, `ref`. 404 for an id not in the index |
| `GET /wp-json/afd/v1/moodboards/choices?lang=&ids=<collection>\|<choice>,…` | `{ build, choices }`: each of at most 50 saved choices as it stands now, or null when it is gone, so that a board flags it as retired and keeps its other layers, never putting another finish in its place |
| `GET /wp-json/afd/v1/moodboards/selection?lang=&collection=<id>&preview=1` | A maker's collection preview (D-165): `{ build, found, exact, entry, choices }` with the entry's default choice (the card's `default`, D-166): a tile collection's field sample, the index's first choice; any other collection's labelled collection photograph, a visual reference; without a photograph, the first choice; exact as the index holds it. Two queries of its own. 404 for an id not in the index. Without `preview`, the same route reads a product page's selection (D-160 to D-164) |

An exact choice's `ref` also names `href` (the product page with the selection its family reads: `?cod=<code>` for a
tile product, `?fin=<finish>` otherwise), `save` (the saved item's id as that page writes it) and `name`; the entry
route also answers `cover` (the collection's labelled photograph as a choice) and `entry`; the theme adds to every
picture its address on the store (`url`) and its widths (`srcset`, D-121) through the filter
`afoideli_moodboards_answer`. A saved choice `<collection>|cover` is the collection's photograph. The page that reads
all this is `docs/design/pages/MOODBOARDS.md` (D-146).

Choice ids are stable as long as their records are: `p:<product>:<finish>` for a product's finish (for a shared
sample, the smallest such id), `c:<colour>` for a collection's colour.

## The checks

| Command | What it does |
| --- | --- |
| `npm run moodboards:check` | In the pipeline, in `npm run check`: derives the index from `content/` by the same PHP rule, at `--stage=review` (default) or `production`, and reports per language the entries, the choices by kind, missing ids, duplicate ids, ids not shown under a brand, entries at a redirected address, photo-only collections, collections without a photograph, unmapped variants and special pieces. Fails on an omission, a duplicate or an alias. `--json`, `--list` |
| `wp afd moodboards status` | The build, its counts per language and whether it is current; fails when it is not |
| `wp afd moodboards verify [--list] [--format=json]` | Compares the published index with the collections WordPress shows under a brand, read apart from the index, and reports the same lists, plus choices without their entry and references carrying a product. Fails on any of them, or when the index is not current |

Tests: `tests/php/moodboards.test.php` (the rule's cases), `tests/scripts/moodboards-check.test.ts` (the check on
copies of `content/`), `tests/wp/suites/moodboards.mjs` (the workflow on a disposable WordPress: a brand-new collection,
a new finish, a rename, two same-named ranges of two brands, a collection without a photograph, a one-sample
collection, a retirement, the production stage, the route).
