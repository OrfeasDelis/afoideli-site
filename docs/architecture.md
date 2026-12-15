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
wp afd import             writes WordPress             posts, terms, the records table, the redirects
wp afd retire             takes out what was removed   posts to the trash, a tombstone row
wp afd verify             compares the two             fails when WordPress and content/ disagree
      ▼
the theme                 prints pages                 pilot pages from its pack; the rest from the records, plain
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

A post carries the record's name as its title, its summary as its excerpt, and its intro and facts as plain content,
so search and feeds work without the theme. It also carries this meta:

| Meta | Holds |
| --- | --- |
| `_afd_uid` | The record's id |
| `_afd_type` | `collection`, `product` or `showroom` |
| `_afd_lang` | `el` or `en` |
| `_afd_card` | The few fields a listing card prints, as JSON, so a listing never loads whole records |
| `_afd_collection` | On a product: the id of its collection |
| `_afd_hash` | Written last. The import skips a record whose hash has not changed |

Terms carry `_afd_uid`, `_afd_lang` and `_afd_order`; a brand's terms also carry `_afd_hash`, and a sub-category's
terms `_afd_short`, its name in a line of sub-categories, where the taxonomy gives one (D-095).

Templates read data with three functions from `inc/records.php`: `afoideli_record( $type, $uid )` for the whole
record, `afoideli_l10n( $value, $lang )` for the text of one language, and `afoideli_card( $post )` for a card.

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
| Reading `content/site/`: navigation, redirects, settings and search synonyms are in the repository and the plugin does not read them | 2 and 3 |
| Serving the 34 pictures of `public/` (brand logos, category and showroom pictures) that records point to | 2 |
| Mapping product fields to `afd_finish`, `afd_install`, `afd_function`; Greek and English labels for filter values | 2 and 3 |
| Templates that read the records: each page family is ported out of the theme's pack (`docs/page-workflow.md`). The tile collection's is built and locked (D-030, D-037), the taps category's (D-060, D-068), the tile product sheet's (D-041, D-047), and the tap collection's (D-050, D-058). The tiles category's is built (D-093) and locked (D-099) | 3 |
| The title, description, addresses and structured data of a page family: built with that family's template (D-024). The tile collection's are built (D-031), the taps category's (D-066), the tile product sheet's (D-044), and the tap collection's (D-053), and the tiles category's (D-097) | 3 |
| Sitemaps, `llms.txt`, consent | 4 |

## Plugins the design expects

| Plugin | For | State |
| --- | --- | --- |
| Polylang Pro | Two languages with one slug | Licence not bought; the free version was used in tests |
| SEOPress (free) | Titles, descriptions, sitemaps | Not installed. Whether it or the theme prints a family's head tags is settled with the first family's template (D-024), one owner for each output (`docs/design/SEO_MEDIA.md`) |
| Complianz | Consent | Phase 4 |
| Two-Factor | Sign-in | Phase 1 on staging |
| The host's cache, else WP Rocket | Page cache | Depends on the host |
