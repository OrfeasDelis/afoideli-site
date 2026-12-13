# State

Updated 2026-12-13, after pull request #2 was merged and `wp afd verify` and `wp afd retire` were built. The next
session starts here.

## Phase

**Phase 1, Foundation.** Its gate: one brand, one collection and its products import on staging, in both
languages, by one command.

The gate is met on scratch sites, the last of them on MariaDB and labelled as staging. It is not met on the real
staging site: there is no access to a host yet and no Polylang Pro licence. While that waits, three pieces of
Phase 2 were built ahead: verify, retire and the redirects.

## Done

- The repository, with `CLAUDE.md`, this file and `docs/DECISIONS.md`. Pull requests #1 and #2 are merged.
- The catalogue moved from `afoideli-web` without edits: 22 brands, 180 collections, 1,043 products, 2 showrooms.
- The pipeline moved with its tests: digest, content check, picture list, picture download.
- `schema/`: the JSON Schema of each record type, exported from the code, with a version the plugin checks.
- The plugin `afoideli-core` 0.2.0, 8 files: post types and taxonomies, the records table, the Polylang glue, the
  importer, the redirects, the verifier, and the commands `wp afd setup`, `import`, `status`, `verify`, `retire`.
- `.github/workflows/check.yml`, `.github/workflows/deploy.yml` and `.ddev/config.yaml`.
- The rules of the earlier build, carried into `docs/rules/`.
- Two faults found and fixed. English addresses answered 404 after `wp afd setup` (D-011), found by requesting pages
  over HTTP. The Greek and English terms of brands and filter values were not linked (D-014), found by
  `wp afd verify` on its first run.

## Checked, and how

| Check | Result |
| --- | --- |
| `npm run content:check` | 1,252 files, no problems |
| `npm test` | 82 files, 1,237 tests, all pass |
| `node scripts/export-schemas.ts --check` | `schema/` is what the code exports |
| `php -l` on the plugin | 8 files, no errors (PHP 8.3.6) |
| The check workflow on GitHub | Passed on pull requests #1 and #2 and on `main` after each merge |
| `npm run media:pull -- --dry-run` | Reads the list: 4,945 pictures, 685.1 MB, none on this disk |

The plugin ran on two scratch sites with WordPress 7.2 and the free Polylang 3.9.3: one on SQLite, one on
MariaDB 10.11.14 with `WP_ENVIRONMENT_TYPE` set to `staging`. The results below are the MariaDB ones.

| Run on the scratch site | Result |
| --- | --- |
| `wp afd setup` on an empty site | Greek and English added; Greek the default at the root |
| `wp afd import --collection=fantini-nostromo` | 44 created: 1 brand, 1 collection, 42 products; every post in both languages and linked |
| `wp afd import` on an empty site | 1,247 created, 0 failed, about 125 seconds; 26 redirects stored |
| `wp afd import` again | 1,247 skipped, under 30 seconds |
| `wp afd verify` on an empty site | Fails: 1,248 problems |
| `wp afd verify` after the import | Passes, with one warning: English addresses carry a suffix without Polylang Pro. The same on SQLite |
| The records table | Created as designed (InnoDB, utf8mb4); every stored record hashes to its file's hash |
| Addresses requested over HTTP, default theme | Collections, products, brands, categories, showrooms, archives and search answer 200 in Greek and under `/en/` in English; an unknown address answers 404 |
| The site with no `WP_ENVIRONMENT_TYPE` | The import takes the production stage and holds every unpublished record as a draft |

Retiring, on a copy of `content/` with two products, one collection and one brand removed and a redirect added for
one product:

| Run | Result |
| --- | --- |
| `wp afd import` | Warns that 4 records are in WordPress and no longer in `content/` |
| `wp afd retire --dry-run`, then `wp afd retire` | Lists the 4, then retires them: 6 posts in the trash, the brand's terms deleted, 4 tombstone rows |
| `wp afd retire` with an empty content folder | Refused: 1,247 records are more than the ceiling of 25 |
| `wp afd verify` | Passes the product that has redirects; fails the other three, naming each address with no redirect |
| Over HTTP | The redirected product answers 301 to its collection in both languages, with or without a trailing slash; a retired address with no redirect answers 404; a prefix of a real address answers 404, not a guess |
| `wp afd import` from the real `content/` | The 4 records come back as new posts; verify passes |

Run on the SQLite site only, with the first version of the importer:

| Run | Result |
| --- | --- |
| One record's text changed | 1 updated, the same two posts, the new text in both |
| `--stage=production`, then `review` again | Drafts, then published again |
| A missing brand, collection or category; a broken file | Refused, nothing written, exit code 1 |
| `schema/VERSION` other than the plugin's | Refused before anything is read |

## Not checked

Say these plainly to the owner. None of them has run.

- **Polylang Pro.** One slug for both languages is the design and is untested. With the free version the English
  addresses carry a suffix (`-2` on posts, `-en` on terms), and the redirects of the list, written for shared
  slugs, lead to English addresses that do not exist yet.
- **A server.** Nothing was deployed. The deploy job has never run; its shell blocks were only syntax-checked.
- **DDEV.** The config was written from DDEV's documentation and never started.
- **A browser and a theme.** Pages were requested with curl and WordPress's default theme. Nobody looked at one.
- **The production stage with published records.** No record is published yet, so every production run so far
  held everything as a draft.
- **The addresses against the Next.js site, page by page.** Only the top-level routes were compared. The Next.js
  addresses have no trailing slash and WordPress's have one.
- **Coding standards.** `phpcs` with the WordPress standard was not run.
- **A real picture download.** `media:pull` ran as a dry run only.

## In progress

The branch `verify-and-retire` holds the work described above. It waits for a pull request and a merge.

## The theme

The owner's theme exists: `afoideli-wp-theme`, branch `design/home-navigation`, theme 0.3.0, last commit
13 December 2026. It prints pages from a pack exported from the Next.js build and carries the newest design of the
home, navigation, footer and contact. Phase 3 brings it into this repository and makes it read the records
(D-015). Nothing of it is here yet, and nothing in that repository was changed.

## Next three steps

1. **The owner:** merge `verify-and-retire`; answer the first open question below; buy Polylang Pro; name the host
   and set the `staging` environment on GitHub (`docs/runbook.md`, "The first deploy to a server").
2. **The first deploy to staging:** dry run, real run, `wp afd setup`, import, verify, then one Greek and one
   English address in a browser. Fix what Polylang Pro and the host reveal. That closes Phase 1.
3. **Prepare Phase 3:** read `docs/WORKFLOW.md`, `CATALOGUE_FIELDS.md`, `SEO_MEDIA.md`, `PILOTS.md` and the page
   specifications on the theme's branch, list where they and the blueprint differ, then bring the theme's frame
   here and port one page family, the tile collection, as the first.

## Open questions for the owner

1. **Who owns catalogue data.** The theme repository's `docs/WORKFLOW.md` (13 December) says collections and
   products are edited in WordPress Admin, with pictures in the Media Library. D-002, confirmed here the same day,
   says records in Git are the source and nothing is edited in wp-admin. This repository follows D-002. If WordPress
   Admin editing is wanted, the plugin needs editing screens and a rule for which side wins, before more is built.
2. **Hosting.** Which host and plan; who holds DNS and mail; how a session reaches the server.
3. **The live site.** Admin access and a full backup of afoideli.gr, database and uploads, for the redirect map and
   anything worth keeping, such as the Moodboard articles.
4. **Visibility.** `afoideli-site`, `afoideli-web` and `afoideli-wp-theme` are all public on GitHub. The earlier
   rules say the site's repository stays private. Only the owner can change this.
5. **Licences.** Polylang Pro, and whether the WP Rocket licence of the live site can be reused.
6. **Picture masters.** Where the 685 MB live once the Vercel store is closed. The theme repository records
   "Media Library uploads on the site's hosting initially, subject to a capacity check" as the direction; the
   blueprint proposed a folder on the server and one cloud copy. Until this is settled, a collection with new
   pictures cannot be published from this repository, because the upload command stayed behind.
7. **Training crawlers.** Allow or block AI training crawlers on pages with the makers' photographs.
8. **Title patterns.** Approve or change the patterns in section 2 of the blueprint. Nothing needs them before
   Phase 4.
9. **Two entries await his word:** D-006 (layout of the repository) and D-010 (the committer field of commits).

## Known gaps in what exists

- `afd_finish`, `afd_install` and `afd_function` are registered and empty: no record field is mapped to them.
- Filter values are named by their raw value (`wall`, `slab`), and post type names are English in both languages.
  Greek and English labels come with the theme.
- The importer reads `content/site/redirects.json` and nothing else of `content/site/` (navigation, settings,
  synonyms).
- A category removed from `content/taxonomy/categories.json` keeps its terms. `wp afd retire` handles records only.
- The theme and the plugin both name their functions `afoideli_…`. No name is declared twice today; nothing
  enforces it yet.
- `scraping/README.md` still describes the earlier build. A note at its top says what differs.
- The blueprint is not kept up to date. `docs/architecture.md` is.
