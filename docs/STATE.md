# State

Updated 2026-12-13, at the end of the session that built Phase 1. The next session starts here.

## Phase

**Phase 1, Foundation.** Its gate: one brand, one collection and its products import on staging, in both
languages, by one command.

The gate is met on a scratch site and not on staging. There is no access to a host yet and no Polylang Pro licence.

## Done

- The repository, with `CLAUDE.md`, this file and `docs/DECISIONS.md`.
- The catalogue moved from `afoideli-web` without edits: 22 brands, 180 collections, 1,043 products, 2 showrooms.
- The pipeline moved with its tests: digest, content check, picture list, picture download.
- `schema/`: the JSON Schema of each record type, exported from the code, with a version the plugin checks.
- The plugin `afoideli-core`, 1,397 lines in 6 files: post types and taxonomies, the records table, the Polylang
  glue, the importer, and the commands `wp afd setup`, `wp afd import` and `wp afd status`.
- `.github/workflows/check.yml`, `.github/workflows/deploy.yml` and `.ddev/config.yaml`.
- The rules of the earlier build, carried into `docs/rules/`.

## Checked, and how

| Check | Result |
| --- | --- |
| `npm run content:check` | 1,252 files, no problems |
| `npm test` | 82 files, 1,237 tests, all pass |
| `node scripts/export-schemas.ts --check` | `schema/` is what the code exports |
| `php -l` on the plugin | 6 files, no errors (PHP 8.3.6) |
| The four lines above in a fresh clone of the branch, after `npm ci` | Same results; the tree stays clean |
| `npm run media:pull -- --dry-run` | Reads the list: 4,945 pictures, 685.1 MB, none on this disk |

The plugin ran on a scratch site: WordPress 7.2 on SQLite, with the free Polylang 3.9.3 and, before it, 4.0.0-dev.

| Run on the scratch site | Result |
| --- | --- |
| `wp afd setup` on an empty site | Greek and English added; Greek the default at the root |
| `wp afd import --collection=fantini-nostromo` | 44 created: 1 brand, 1 collection, 42 products; every post in both languages and linked |
| The same command again | 0 created, 0 updated, 44 skipped |
| `wp afd import` | All 1,247 records, 0 failed, about 2 minutes |
| `wp afd import` again | 1,247 skipped, about 10 seconds |
| `wp afd status` | No difference between the files and WordPress |
| One record's text changed | 1 updated, the same two posts, the new text in both |
| `--stage=production` | Records in `review` become drafts; back at `review` they are published again |
| A missing brand, collection or category; a broken file | Refused, nothing written, exit code 1 |
| `schema/VERSION` other than the plugin's | Refused before anything is read |

## Not checked

Say these plainly to the owner. None of them has run.

- **MariaDB or MySQL.** The scratch site used SQLite. The table creation and every query are untested on the
  database the server will use.
- **Polylang Pro.** One slug for both languages is the design and is untested. With the free version the English
  addresses carry a suffix.
- **A server.** Nothing was deployed. The deploy job has never run; its shell blocks were only syntax-checked.
- **GitHub Actions.** The check workflow first runs when the pull request opens.
- **DDEV.** The config was written from DDEV's documentation and never started.
- **A browser.** There is no theme, so no page was looked at. Addresses were read from `get_permalink()` only.
- **Coding standards.** `phpcs` with the WordPress standard was not run.
- **A real picture download.** `media:pull` ran as a dry run only.

## In progress

Nothing is half-built. The branch `phase-1-foundation` waits to be merged.

## Next three steps

1. **The owner:** open and merge the pull request, buy Polylang Pro, name the host and set the `staging`
   environment on GitHub (`docs/runbook.md`, "The first deploy to a server").
2. **The first deploy to staging:** dry run, real run, `wp afd setup`, import. Fix what MariaDB and Polylang Pro
   reveal. That closes Phase 1.
3. **Start Phase 2 with the pictures:** settle where the masters live, then build the picture sync, `wp afd verify`
   and the retiring of records.

## Open questions for the owner

1. **Hosting.** Which host and plan; who holds DNS and mail; how a session reaches the server.
2. **The live site.** Admin access and a full backup of afoideli.gr, database and uploads, for the redirect map and
   anything worth keeping, such as the Moodboard articles.
3. **Visibility.** `afoideli-site`, `afoideli-web` and `afoideli-wp-theme` are all public on GitHub. The earlier
   rules say the site's repository stays private. Only the owner can change this.
4. **Licences.** Polylang Pro, and whether the WP Rocket licence of the live site can be reused.
5. **Picture masters.** Where the 685 MB live once the Vercel store is closed: one disk the owner controls and one
   cloud copy. Until this is settled, a collection with new pictures cannot be published from this repository,
   because the upload command stayed behind with the Vercel store.
6. **Training crawlers.** Allow or block AI training crawlers on pages with the makers' photographs.
7. **Title patterns.** Approve or change the patterns in section 2 of the blueprint. Nothing needs them before
   Phase 4.
8. **Two entries await his word:** D-006 (layout of the repository) and D-010 (the committer field of commits).

## Known gaps in what exists

- `afd_finish`, `afd_install` and `afd_function` are registered and empty: no record field is mapped to them.
- Filter values are named by their raw value (`wall`, `slab`). Greek and English labels come with the theme.
- The importer does not read `content/site/` (navigation, redirects, settings, synonyms).
- The importer never deletes. A removed record leaves its posts; `wp afd status` reports it.
- `scraping/README.md` still describes the earlier build. A note at its top says what differs.
- The blueprint draws a different folder tree (see D-006) and is not kept up to date. `docs/architecture.md` is.
