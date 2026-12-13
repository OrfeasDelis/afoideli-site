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
wp afd import             writes WordPress             posts, terms, the records table
      ▼
the theme                 prints pages                 (Phase 3; not built)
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

Terms carry `_afd_uid`, `_afd_lang` and `_afd_order`; a brand's terms also carry `_afd_hash`.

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
- **Nothing is deleted.** A record removed from `content/` leaves its posts in WordPress. `wp afd status` reports
  it as a row with no file. Retiring a record with a redirect is Phase 2.

## Languages and addresses

Greek is the default and has no prefix. English lives under `/en/`. `wp afd setup` configures Polylang this way and
turns off redirection by browser language, so one address always shows one language. Articles use
`/moodboard/<slug>/`.

## Not built yet

| Piece | Phase |
| --- | --- |
| Pictures: copying the 4,945 masters to the server and serving them | 2 |
| `wp afd verify`, retiring records, redirects from the live site's addresses | 2 |
| Reading `content/site/`: navigation, redirects, settings and search synonyms are in the repository and the plugin does not read them | 2 and 3 |
| Serving the 34 pictures of `public/` (brand logos, category and showroom pictures) that records point to | 2 |
| Mapping product fields to `afd_finish`, `afd_install`, `afd_function`; Greek and English labels for filter values | 2 and 3 |
| The theme, listings with filters, the enquiry form, the saved list, search | 3 |
| Head tags, JSON-LD, sitemaps, `llms.txt`, consent | 4 |

## Plugins the design expects

| Plugin | For | State |
| --- | --- | --- |
| Polylang Pro | Two languages with one slug | Licence not bought; the free version was used in tests |
| SEOPress (free) | Titles, descriptions, sitemaps | Phase 4 |
| Complianz | Consent | Phase 4 |
| Two-Factor | Sign-in | Phase 1 on staging |
| The host's cache, else WP Rocket | Page cache | Depends on the host |
