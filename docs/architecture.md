# How the site works

The catalogue lives in this repository as JSON records. One command loads it into WordPress, where a theme prints
it. This page describes what is built today and marks what is not. The full design, with its reasons and sources, is
the [architecture blueprint](https://claude.ai/artifact/FgWPymdSDnEtPJXDEzaAMA) of December 2026.

## The flow

```
a maker's documents
      │  collected by hand and by scripts              scraping/<BRAND>/<COLLECTION>/data/
      ▼
npm run digest            builds records               content/collections/*.json, content/products/*.json
      ▼
npm run content:check     schema, references, rights   must pass before a pull request merges
      ▼
pull request → merge      the approval
      ▼
wp afd import             writes WordPress             posts, terms, the records table, the redirects, the site
                                                       files, the listing tables, the search table
wp afd retire             takes out what was removed   posts to the trash, a tombstone row
wp afd verify             compares the two             fails when WordPress and content/ disagree
      ▼
the theme                 prints pages                 pilot pages from its pack; the built families and the search
                                                       from the records
```

Nothing flows back. WordPress never writes to `content/`, and nothing in `content/` is edited in wp-admin.

## The records

| Type | Folder | Count today |
| --- | --- | --- |
| Brand | `content/brands/` | 22 |
| Collection | `content/collections/` | 180 |
| Product | `content/products/` | 1,043 |
| Showroom | `content/showrooms/` | 2 |
| Category tree | `content/taxonomy/categories.json` | 14 categories with their sub-categories |

Every record has `id`, `slug`, `status` (`placeholder`, `review` or `published`) and `sources`. Text that differs by
language is an object `{ "el": …, "en": … }`. The schemas are written in `lib/content/schemas/` and exported to
`schema/*.schema.json` by `npm run schemas:export`. `schema/VERSION` is the contract between the pipeline and the
plugin: the plugin refuses a content folder whose version it does not read.

All 1,247 records have the status `review` today. Publishing a record is a change to its file.

## What the import writes

| In WordPress | Holds | Addresses |
| --- | --- | --- |
| Post type `afd_collection` | One post per collection and language | `/collections/<slug>/` |
| Post type `afd_product` | One post per product and language | `/products/<slug>/` |
| Post type `afd_showroom` | One post per showroom and language | `/showrooms/<slug>/` |
| Taxonomy `afd_brand` | One term per brand and language | `/brands/<slug>/` |
| Taxonomy `afd_category` | The category tree, two levels | `/categories/<slug>/` |
| Taxonomies `afd_use`, `afd_format_group`, `afd_thickness` | Filter values; no pages of their own | |
| Taxonomies `afd_finish`, `afd_install`, `afd_function` | Registered and empty: no record field is mapped to them yet | |
| Table `{prefix}afd_records` | Each record whole: `type`, `uid`, `status`, `sha256`, `json`, `imported_at` | |
| Option `afd_redirects` | The list of `content/site/redirects.json`, with the file's hash | |
| Option `afd_site` | `content/site/navigation.json`, `settings.json` and `synonyms.json`, whole, with their hash (D-116) | |
| Table `{prefix}afd_search` | The search: one row per published brand, collection and product and language (below, "The search table") | |
| Tables `{prefix}afd_moodboards`, `{prefix}afd_moodboard_choices` | The Moodboards index: one entry per collection shown under a brand and language, with its choices (below, "The Moodboards index") | |

A post carries the record's name as its title, its summary as its excerpt, and its intro and facts as plain content,
so search and feeds work without the theme. It also carries this meta:

| Meta | Holds |
| --- | --- |
| `_afd_uid` | The record's id |
| `_afd_type` | `collection`, `product` or `showroom` |
| `_afd_lang` | `el` or `en` |
| `_afd_card` | The few fields a plain listing card prints, as JSON (WordPress's own archives and feeds). The category pages read the listing tables instead (below) |
| `_afd_collection` | On a product: the id of its collection |
| `_afd_hash` | Written last. The import skips a record whose hash has not changed |

Terms carry `_afd_uid`, `_afd_lang` and `_afd_order`; a brand's terms also carry `_afd_hash`, and a sub-category's
terms `_afd_short`, its name in a line of sub-categories, where the taxonomy gives one (D-095).

Templates read data with three functions from `inc/records.php`: `afoideli_record( $type, $uid )` for the whole
record, `afoideli_l10n( $value, $lang )` for the text of one language, and `afoideli_card( $post )` for a card.

## The listing tables

A category page lists hundreds of records and will list thousands. It reads none of them. The import prepares what a
listing shows, and a request reads a bounded slice of it (D-103, D-104; the rules are `docs/rules/performance.md`).

| Table | Holds | Read by |
| --- | --- | --- |
| `{prefix}afd_listing_lists` | One row for each page of a family in a language: the whole category (`sub` empty) and each sub-category, with its totals by kind and how many values each filter group has | The route of a page, its tabs' counts |
| `{prefix}afd_listing_items` | One row for each card and language: its prepared, localized values as JSON, its search keys, its collection | The cards of one slice, by id, in one query |
| `{prefix}afd_listing_scope` | Each page's ordered sequence: page, kind, position, card. Primary key (page, kind, position) | A slice: a range of the primary key |
| `{prefix}afd_listing_rows` | Each card's filter values: card, row, group, choice, sample. The values of one row belong together in the record | Filters, counts, what a group still offers |
| `{prefix}afd_listing_choices` | Each page's lists of choices, in order, with their words and samples | A group's list, a bounded page at a time |
| Option `afd_listing_state` | For each family: the build in use, the mapping's version, its languages, its fingerprint | Every request; its write is the publication |

- **A mapping per family** (`inc/listing/families/<family>.php`) projects a record into a card, its search keys, its
  sub-categories and its rows, and orders each page. It is pure PHP on a record's JSON. A page of a family is the whole
  category or a sub-category; for a collection page's family (`page_type` `collection`, D-109) each collection is a
  page, its `sub` the collection's id, and the collection page reads its own record beside its slice of products.
- **General families** (`inc/listing/groups.php`, D-211). A category's filters offer a colour, a surface, a size, a metal or a
  kind of piece, not each maker's words. A colour's family is in `inc/listing/colour-families.json`, measured from the
  sample's picture by `npm run colours`; a sample not measured yet is read from its name (`colour-words.json`).
- **A build.** `wp afd import` and `wp afd retire` end with it; `wp afd listing build` runs it alone. For each family
  it compares a fingerprint (the hash of every record the family could read, where each page is published, the
  mapping's version) with the published build's and stops when they are the same. Otherwise it writes a new build
  beside the one in use, checks it, publishes it by one write of `afd_listing_state`, deletes the older rows and asks
  the page caches to empty. A build that fails changes nothing a visitor sees.
- **A request.** `afoideli_listing_list()` gives a page's totals; `afoideli_listing_slice()` the cards of one slice,
  with or without filters; `afoideli_listing_choices()` one group's choices. The theme prints cards with one partial,
  in the first HTML and in every later answer of `GET /wp-json/afd/v1/listing/<family>`.
- **A filter** joins `afd_listing_rows` to itself on the card and the row, once for each chosen group: within a group
  any chosen value, across groups one row. `EXPLAIN` of each query is in `docs/perf/` with the measurements.
- **Not a source.** Dropping the five tables loses nothing: `wp afd listing build --force` makes them again from the
  records table.

## The search table

The header's and the menu's search fields and the results page `/search/?q=…` read one table the import prepares
(D-116), by the rules of the listing tables: built when its fingerprint changes (the records, where each is published,
the category names, the synonyms, the engine's revision), beside the build in use, published by one write of the option
`afd_search_state`, not a source.

| Table or option | Holds |
| --- | --- |
| `{prefix}afd_search` | One row per brand, collection and product and per language the import publishes (no showroom: D-118): its kind, its place in the results' order, its name, its line, its address, its text folded as the search compares it and as a skeleton for codes, and the values its result card prints. Unique key (build, lang, pos) |
| Option `afd_search_state` | The build in use, its languages, its fingerprint, its counts, and each language's synonym groups as the search compares them |

- **What an entry holds** is the plugin's `inc/search/entries.php`; **how a word is read** (accents, stems, codes, the
  keyboard's other layout, synonyms) is `inc/search/text.php`, the rules of the Node site's `lib/search/`.
- **A query** reads three times whatever its number of words: which reading of each word finds anything, the count of
  each kind, the page of results in the order. The rows' text is compared in the database, a scan of the prepared
  table; only the rows of the page are read whole.
- **`GET /wp-json/afd/v1/search?lang=…&q=…`** answers the fields: the first eight and the count, public, at most 48.
- **The results page** (the theme's `inc/search.php`) prints each group's first 24 in the first HTML and a plain link to
  its next page.

## The Moodboards index

`wp afd import` also prepares the data of the boards (D-140): one entry for every collection shown under a brand, in
each language, with its visual choices, in `{prefix}afd_moodboards` and `{prefix}afd_moodboard_choices`, built and
published like the search table (option `afd_moodboards_state`), read by `GET /wp-json/afd/v1/moodboards`. The rule,
which choices are exact configurations, the route and the checks are in [`docs/moodboards.md`](moodboards.md).

## How a family is built

A page family drawn from the records (a category, a collection page, a product page) is one file of
`web/wp-content/themes/afoideli/inc/`, one view in `views/` (and a card's, for a listing), one sheet and one script.
What every family needs and none designs is the shared base, `inc/family.php` (D-115), loaded before them:

| The base gives | Function |
| --- | --- |
| Joining the router's filter `afoideli_family_route`, the sheet and script on the family's own pages, the selection kept in the other language's link, the family's cards in the answers of `GET /wp-json/afd/v1/listing/<family>`, Not found for a page past a sequence's end | `afoideli_family_register()` |
| A record's page by its slug, in the languages it is published in | `afoideli_family_record_route()`, `afoideli_family_find()`, `afoideli_family_product_category()` |
| The page record of the pack's shape, and a view printed to a string | `afoideli_family_page()`, `afoideli_family_view()` |
| The head tags: alternates, Open Graph, preloads, `noindex` | `afoideli_family_head()`, `afoideli_family_alternates()`, `afoideli_family_published()` |
| The trail, and the structured data's trail and lists; a collection's and a product's page graph | `afoideli_family_trail()`, `afoideli_family_breadcrumb()`, `afoideli_family_list_items()`, `afoideli_family_collection_list()`, `afoideli_family_collection_ld()`, `afoideli_family_product_ld()` |
| Reading a record's values: text in a language, numbers, measures, pictures, the maker, the search texts | `afoideli_family_text()`, `_number()`, `_mm()`, `_nbsp()`, `_media()`, `_picture()`, `_brand()`, `_seo()`, `_plain()`, `_series()` |
| Categories' terms and sub-categories, a listing's definition, batch, sequences and counts, the assistance band | `afoideli_family_term()`, `_subs()`, `_definition()`, `_batch()`, `_sequence_path()`, `_sequence_langs()`, `_count()`, `_assist()` |
| The request band's island; the selection an address asks for | `afoideli_family_band()`, `afoideli_family_query()` |

A family's own file holds only what is its own: its words, its model, its title and description, its structured
data's main entity, the answers its request band gives (`inc/enquiry/site.php` asks them). Its view, sheet and script
are its design, the owner's (D-019): they are never merged with another family's. A new family is written on this
shape:

```php
const AFOIDELI_X_FAMILY = 'radiator-category';                 // its lock's id

function afoideli_x_route( $request ) { … }                    // the hit, or null; a record's page: afoideli_family_record_route()
afoideli_family_register( AFOIDELI_X_FAMILY, array(
	'route'   => 'afoideli_x_route',
	'page'    => 'afoideli_x_page',
	'listing' => true,                                         // a listing: the shared client, and its cards
	'cards'   => 'afoideli_x_cards_html',
) );

function afoideli_x_page( $hit, $request ) {
	return afoideli_family_page( AFOIDELI_X_FAMILY, $request, static function ( $lang, $frame ) use ( $hit ) {
		$model = afoideli_x_model( $hit, $lang );              // its own: everything the view prints
		return array(
			'main'    => afoideli_family_view( 'radiator-category', array( 'afoideli_x' => $model ) ),
			'head'    => afoideli_x_head( $model, $frame ),    // its title and description, then afoideli_family_head()
			'islands' => (object) $model['islands'],
		);
	} );
}
```

The base is pinned by the tile collection's lock (a file belongs to one lock). A change to it changes every family's
pages, so it is proved on all of them: `tests/wp/corpus.mjs` captures every page of the families, in both languages
and with the queries their addresses accept, and every listing answer, before the change, and compares them after it.

## How the import decides

- **Changed or not.** The hash covers the file's bytes, the stage, the importer's revision, the languages and
  whether slugs are shared. A change to any of them writes the record again; otherwise it is skipped.
- **Stage.** `review` publishes every record. `production` publishes only records whose status is `published` and
  keeps the rest as drafts. The default is `production` on a production environment and `review` anywhere else.
  A site with no `WP_ENVIRONMENT_TYPE` counts as production, which is the safe side: set it to `staging` on staging.
- **References.** A collection or product whose brand, collection or category does not exist is refused and
  nothing of it is written. The run ends with an error and lists each refusal.
- **Languages.** With Polylang active the import writes Greek and English and links them as translations. Without
  it, Greek alone.
- **Slugs.** With Polylang Pro both languages share the record's slug. With the free Polylang the English post gets
  a suffix (`-2`) and the English term gets `-en`. Pro is required before launch.
- **The import deletes nothing.** A record removed from `content/` leaves its posts in WordPress, and the import
  says so. `wp afd retire` takes them out (below).
- **Term counts are never deferred.** Polylang would delete the translation links it has just written (D-014).

## Removing a record

A record is removed in a pull request that deletes its file and adds a redirect for its address, in each language,
to `content/site/redirects.json`. After the deploy, `wp afd retire` moves its posts to the trash, where WordPress
keeps them for 30 days, and deletes a brand's terms once no live page carries them. The row stays in the records
table with the status `retired`. That tombstone is how `wp afd verify` knows the address existed and asks for its
redirect. `wp afd retire` refuses more than 25 records at once unless told the number: a wrong content folder looks
like a cleared catalogue.

## Redirects

`wp afd import` stores the list of `content/site/redirects.json`. The plugin answers a listed address with a 301
only when WordPress has no page for it, so a real page always wins. A trailing slash makes no difference. WordPress's
own guessing of a similar page is turned off: an unknown address is its listed redirect or Not found.

## What `wp afd verify` checks

It reads the files, the records table, and every catalogue post and term, and writes nothing. For each record and
language it checks:

1. the record was imported from the file as it stands, and its import finished at this stage;
2. its page exists, with the right status and the record's slug;
3. the page carries its brand and its category;
4. the product's collection and its related records have pages;
5. the Greek and English pages, and the two terms of every brand, category and filter value, are linked as
   translations.

Then it checks that WordPress holds the redirects file as it stands, that each redirect leads to a page, and that
each retired record's address has a redirect in each language. It ends with an error when anything must be put
right. Without Polylang Pro it warns that English addresses carry a suffix; at the production stage that is an error.

## Languages and addresses

Greek is the default and has no prefix. English lives under `/en/`. `wp afd setup` configures Polylang this way and
turns off redirection by browser language, so one address always shows one language. Articles use
`/moodboard/<slug>/`.

## Not built yet

| Piece | Phase |
| --- | --- |
| Pictures: copying the 4,945 masters to the server and serving them | 2 |
| The redirect map from the live site's addresses (the mechanism exists; the list does not) | 4 |
| The frame and the home from `content/site/`: the import stores navigation and settings (D-116), and the header, the menu, the footer and the home are still the pack's | 3 |
| Serving the 34 pictures of `public/` (brand logos, category and showroom pictures) that records point to | 2 |
| Mapping product fields to `afd_finish`, `afd_install`, `afd_function`; Greek and English labels for filter values | 2 and 3 |
| Templates that read the records: each page family is ported out of the theme's pack (`docs/page-workflow.md`). The tile collection's is built and locked (D-030, D-037), the taps category's (D-060, D-068), the tile product sheet's (D-041, D-047), and the tap collection's (D-050, D-058). The tiles category's is built (D-093) and locked (D-099) | 3 |
| The title, description, addresses and structured data of a page family: built with that family's template (D-024). The tile collection's are built (D-031), the taps category's (D-066), the tile product sheet's (D-044), and the tap collection's (D-053), and the tiles category's (D-097) | 3 |
| The full sitemap (WordPress's own is trimmed to the pages that exist, D-117), `llms.txt`, consent | 4 |

## Plugins the design expects

| Plugin | For | State |
| --- | --- | --- |
| Polylang Pro | Two languages with one slug | Licence not bought; the free version was used in tests |
| SEOPress (free) | Titles, descriptions, sitemaps | Not installed. Whether it or the theme prints a family's head tags is settled with the first family's template (D-024), one owner for each output (`docs/design/SEO_MEDIA.md`) |
| Complianz | Consent | Phase 4 |
| Two-Factor | Sign-in | Phase 1 on staging |
| The host's cache, else WP Rocket | Page cache | Depends on the host |
