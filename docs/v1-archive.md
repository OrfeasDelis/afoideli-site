# v1: the WordPress baseline kept recoverable

v1 is the site as it stood on `main` before the v2 redesign. This file says what v1 is, how it was rebuilt from Git
on 19 December 2026, what Git holds and what a complete restore also needs, what was backed up and tested and what was
not, and how to roll back to it later without losing newer content or enquiries.

## What v1 is

| | |
| --- | --- |
| Commit | `975d2edf232b9db815d1d61cd51ff3c2fee6d56d` (`main` after #78, 19 December 2026 16:01 +0200) |
| Remote reference | branch `archive/v1` on GitHub, at that commit (checked with `git ls-remote` on 19 December 2026) |
| Tag | an annotated tag `v1` at that commit exists **only in the coordinator's local clone**. Pushing it was refused by this environment's Git proxy (HTTP 403 on tag pushes), so GitHub has no `v1` tag. The owner pushes it from his own computer: `git tag -a v1 975d2edf232b9db815d1d61cd51ff3c2fee6d56d -m "v1: the WordPress baseline before the v2 redesign"` then `git push origin v1`, and checks with `git ls-remote origin refs/tags/v1` (the tag object resolves to the commit with `git rev-parse v1^{commit}`). |
| Plugin, theme, schema | `afoideli-core` 0.9.0, theme `afoideli` 0.3.0, `schema/VERSION` 4 |
| Catalogue | 22 brands, 180 collections, 849 products, 2 showrooms; 414 redirects; every record at status `review` (none published) |
| Node pipeline | Node 22.18 or later, below 23 (the rehearsal used 22.23.5); `sharp` 0.35.5, `zod` 4.6.7; dev: `vitest` 5.0.3, `vite` 8.3.8, `typescript` 5.9.3, `@vercel/blob` 2.4.0, `@types/node` 22.20.5 (`package-lock.json`) |
| WordPress | theme: requires 6.4, tested up to 7.2; plugin: requires 6.8; both PHP 8.0 or later. Polylang (Pro on the real site, for shared slugs) |

Not in v1: #74 (D-127, the listing builder's fix for SQLite) and #76 (the frame proposal) were merged into `main`
after it, at 19 December 2026 22:54 and 22:55 +0200 (`54be207`, `9da0e12`).

### The locks at v1

| Family | Version | Last decision |
| --- | ---: | --- |
| frame | 7 | D-126 |
| product-sheet | 8 | D-121 |
| sanitary-category | 10 | D-121 |
| sanitary-collection | 9 | D-126 |
| sanitary-product | 8 | D-121 |
| search | 4 | D-121 |
| tap-category | 9 | D-121 |
| tap-collection | 9 | D-126 |
| tap-product | 9 | D-126 |
| tile-category | 9 | D-121 |
| tile-collection | 14 | D-126 |

### The checks at v1

`npm ci` then `npm run check` in a clean detached checkout of the commit, 19 December 2026: content 1,058 files with
no problems (stage `review`); 11 locks with no problems; 105 test files, 1,535 tests passed; 95 PHP tests passed.

## The rebuild, as rehearsed

**Run on 19 December 2026** in a clean detached checkout of `975d2ed`, on a disposable site of the build machine. No
MariaDB or MySQL server was available, so the database was SQLite through the SQLite Database Integration plugin; the
real site uses MySQL or MariaDB. Versions: WordPress 7.2, Polylang 3.9.3 (the free plugin), SQLite Database
Integration 3.2.1, WP-CLI 2.12.0, PHP 8.3.6.

```
git clone https://github.com/OrfeasDelis/afoideli-site.git && cd afoideli-site
git checkout --detach 975d2edf232b9db815d1d61cd51ff3c2fee6d56d     # or: git checkout archive/v1, or the tag v1 once pushed
npm ci
npm run check
tests/v2/sqlite-site.sh ~/wp-v1 8093 .     # from a checkout that has tests/v2; it links this checkout's plugin and theme
wp --path=~/wp-v1 afd import               # the first
wp --path=~/wp-v1 afd import               # the second: must create and update nothing
wp --path=~/wp-v1 afd verify
wp --path=~/wp-v1 afd listing status
wp --path=~/wp-v1 afd status
```

On a machine with MariaDB, use the runbook's steps instead (`docs/runbook.md`, "A new machine", or
`tests/wp/setup.sh`), with Polylang Pro.

What it printed (the logs are kept outside Git, under `v2-evidence/v1/recovery/` on the build machine):

| Step | Result |
| --- | --- |
| `wp afd setup` | records table, Greek and English added, permalinks set; passed |
| first `wp afd import` | 1,053 created, 0 updated, 0 skipped, **0 failed**, 138 s; 414 redirects stored; search built (1,051 in each language); **the four listing families were not built** (see below); exit 1 |
| second `wp afd import` | **0 created, 0 updated**, 1,053 skipped, 0 failed, 7 s; exit 1 for the same listings |
| `wp afd status` | brand 22, collection 180, product 849, showroom 2, in both languages; "WordPress holds every record of content/ as its file has it"; exit 0 |
| `wp afd verify` | 4 problems: the four listing families never built; warns that 1,053 English addresses carry a suffix (free Polylang); exit 1 |
| `wp afd listing status` | sanitary-category, sanitary-collection, tap-category, tile-category: never built; exit 1 |
| `wp afd search status` | current, 22 brands, 180 collections, 849 products in each language |
| `wp afd listing build --force` | the same four failures |

The rebuild was run twice from nothing, with the same results.

**The known v1 defect this shows.** On SQLite, the listing builder of v1 reads the id of a multi-row insert as its
first row, as MySQL gives it; SQLite gives the last, so the builder finds one card and stops: "the card of collection
ceramica-cielo-enjoy was not written". Every listing family stays unbuilt, and the category pages show what they
showed before the families existed. This is the defect #74 describes and fixes (D-127, merged after v1). It does not
appear on MySQL or MariaDB, which the real site uses; v1 is not patched for it. On SQLite (WordPress Playground, this
rehearsal) a v1 rebuild has no category listings.

**The WordPress test.** `npm run test:wp -- --wp=<site> --port=8093` was run once on the SQLite site: 235 checks
passed, 93 failed, and two suites stopped early (`sanitary-collection`, `tile-category`). The failures follow from the
listing defect above (every check of a listing, its counts, its plain links and the pages of looks the menu links) and
from free Polylang's suffixed English slugs. It is not a verdict on v1: the run that counts is on MariaDB with
Polylang Pro (GitHub's "WordPress" check), and that was **not run** here.

## What Git holds, and what a complete restore also needs

Git (this repository at `975d2ed`) holds the code and the records: the plugin, the theme, `content/` (every brand,
collection, product and showroom record, the redirects, the site's navigation, settings and synonyms), `schema/`, the
pipeline, the tests, the locks, the decisions and `generated/media-manifest.json`, the list of the pictures.

A complete restore of a running site also needs the following. None of it is in Git.

| Part | Where it lives | How it comes back |
| --- | --- | --- |
| The database | the host's MySQL or MariaDB | the host's backup or snapshot. The catalogue's posts, terms and the tables `{prefix}afd_records`, `afd_search` and `afd_listing_*` can be made again from Git by `wp afd import`; nothing else in the database can |
| Editorial content written in the block editor (articles, About, Privacy and similar pages, menus, settings made in wp-admin) | the database only | the host's backup; there is no other copy |
| Enquiries | sent by email (`wp_mail`) to the owner's addresses; v1 keeps no enquiry's content in the database (only short-lived rate-limit counters as transients, `inc/enquiry/store.php`) | the owner's mailbox |
| Uploads (`wp-content/uploads`: pictures added in the block editor) | the host's disk | the host's backup |
| The picture store: 4,945 catalogue pictures (685.1 MB) and their widths (13,694 files, D-121) | the Vercel Blob store until the site has a server (D-026, D-121; `docs/runbook.md`, "A collection with new pictures") and the owner's computer (`public/media`, `public/media-widths`) | the store is read by the pages directly; `npm run media:pull` fetches the listed pictures back to a disk |
| Plugins | wordpress.org (Polylang, SQLite Database Integration for a test site) and the Polylang Pro zip with its licence, which the owner holds; Two-Factor on the server | installed again; the Polylang Pro licence is the owner's |
| Server configuration | `wp-config.php` (`WP_ENVIRONMENT_TYPE`, `AFD_CONTENT_DIR`, database credentials, salts), the web server, PHP, caches | the host; credentials never in Git |
| Deploy secrets | GitHub Actions environment `staging` (`SSH_*`), the picture store's token on the owner's computer | where they are; never in Git or a chat |

## What was backed up and tested, and what was not

- **Backed up:** the Git state only. `archive/v1` on GitHub points at `975d2ed`; the coordinator's clone holds the
  annotated tag `v1` (not on GitHub, see above).
- **Tested:** a clean checkout of that commit passes `npm ci` and `npm run check`, and rebuilds a disposable WordPress
  on SQLite with the catalogue complete in both languages (with the listing defect above).
- **Not done:** no live or staging host was touched (there is none yet: `docs/runbook.md`, "The first deploy"). No
  database, uploads or picture-store backup was made or verified. The rebuild was not run on MariaDB or with Polylang
  Pro. No restore of a database was tried.

## Rolling back to v1 later

Step 2 was rehearsed on a disposable site on 20 December 2026 (below). No host was involved.

1. **Before promoting v2**, record the exact `main` commit it replaces (the pre-promotion SHA) beside `v1` in this
   file, and take the host's backup or snapshot of the database and uploads. On 20 December 2026 that commit is
   `9da0e12974530c242c71945a56116cd70339dcb4` (v1 plus #74 and #76, which changed no page). Roll back to it rather
   than to `975d2ed`: it is the code the site ran last, and it carries #74's listing fix for SQLite.
2. **Code and records.** Deploy the plugin, theme, `content/` and `schema/` of the rollback commit together, from one
   commit (the deploy job), then `wp afd import`, then the theme, then `wp afd verify` (`docs/runbook.md`, "Rolling
   back"). The import overwrites catalogue posts from the records and never deletes, so editorial pages, uploads and
   anything written in wp-admin stay as they are.
3. **Newer catalogue records.** Records added after v1 exist in WordPress but not in v1's `content/`. Do not run
   `wp afd retire` after a rollback unless the owner wants those pages gone; `wp afd verify` will list them. Better:
   roll back the templates only, by reverting the v2 commits on a branch that keeps `content/` as it is now, so the
   catalogue keeps every newer record.
4. **Enquiries.** v1 keeps none in the database: they are emails. A rollback cannot lose them, as long as the mail
   settings in `wp-config.php` and the owner's addresses in `content/site/settings.json` are kept. If v2 adds a store of
   enquiries in the database, export it before rolling back and keep its table: an older plugin leaves unknown tables
   alone.
5. **Visitors' saved lists and boards** live in their browsers (`localStorage`); a rollback does not touch them. Keys
   v1 does not know are ignored.
6. **Caches.** Purge the page cache after the import (the import empties the known ones itself).

### The rollback, as rehearsed

**Run on 20 December 2026** on a disposable WordPress 7.2 with SQLite Database Integration 3.2.1 and free Polylang
3.9.3; no host was involved.

1. Promotion: a site built from nothing on `release/v2` at `cfe051f`, `wp afd import` (1,053 created, 0 failed).
2. Newer content after the promotion: a page written in the block editor (published, with its own meta), a picture
   uploaded to the media library, and two enquiries sent through the contact form in Greek and English, delivered
   to a capture file instead of email (`tests/v2/mu-plugins/afd-mail-capture.php`).
3. Rollback by step 2 above: the plugin and theme of v1 (`975d2ed`) and v1's `content/` put in place, then
   `wp afd import` (0 created, 0 updated, 1,053 skipped, 0 failed; the frame was built again from v1's navigation) and
   `wp afd verify` (passed).

What survived: the editorial page (published, its meta intact) and its address, the uploaded picture, both enquiries
(they are emails; nothing about them is in the database), every catalogue page that v1 has (home, brand, collection,
product and category pages answered 200 in both languages), v1's plugin 0.9.0 and theme 0.3.0 active.

What did not: the pages v2 added answer 404 again (`/moodboards/`, `/en/moodboards/`); boards
that visitors keep in their browsers stay there but have no page to open them until v2 returns. v2's tables
(`afd_moodboards`, `afd_moodboard_choices`) and the rows of v2's listing families (`brand`, `brands`) in the shared
listing tables stay in the database, unused by v1; they are not a source and can be left there. The listing tables v2 built were kept by v1's import, which found
nothing changed; on MySQL or MariaDB v1 builds them itself, and on SQLite only the code of `9da0e12` can.

