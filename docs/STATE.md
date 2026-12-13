# State

Updated 2026-12-13, after pull request #4 was merged and the lock rule (D-017) was added. The next session starts
here.

## Phase

**Phase 1, Foundation.** Its gate: one brand, one collection and its products import on staging, in both
languages, by one command.

The gate is met on scratch sites, the last of them on MariaDB and labelled as staging. It is not met on the real
staging site: there is no access to a host yet and no Polylang Pro licence. While that waits, three pieces of
Phase 2 were built ahead: verify, retire and the redirects.

## Done

- The repository, with `CLAUDE.md`, this file and `docs/DECISIONS.md`. Pull requests #1 to #4 are merged, #4
  (`theme-baseline`) on 13 December 2026.
- The owner's theme, "design pilots v10", in `web/wp-content/themes/afoideli/` (D-016), his design documents in
  `docs/design/`, and the steps for each page in `docs/page-workflow.md`.
- The catalogue moved from `afoideli-web` without edits: 22 brands, 180 collections, 1,043 products, 2 showrooms.
- The pipeline moved with its tests: digest, content check, picture list, picture download.
- `schema/`: the JSON Schema of each record type, exported from the code, with a version the plugin checks.
- The plugin `afoideli-core` 0.2.0, 8 files: post types and taxonomies, the records table, the Polylang glue, the
  importer, the redirects, the verifier, and the commands `wp afd setup`, `import`, `status`, `verify`, `retire`.
- `.github/workflows/check.yml`, `.github/workflows/deploy.yml` and `.ddev/config.yaml`.
- The rules of the earlier build, carried into `docs/rules/`.
- The lock rule (D-017): a finished page family is locked. The folder `docs/locks/` with what a lock is
  (`README.md`) and the form for one family (`TEMPLATE.md`); `npm run locks:check`, which `npm run check` now runs;
  and `npm run locks:pin`, which locks a family or records a change the owner decided. The seventh step of
  `docs/page-workflow.md` is the lock. No family has a lock yet.
- Two faults found and fixed. English addresses answered 404 after `wp afd setup` (D-011), found by requesting pages
  over HTTP. The Greek and English terms of brands and filter values were not linked (D-014), found by
  `wp afd verify` on its first run.

## Checked, and how

| Check | Result |
| --- | --- |
| `npm run content:check` | 1,252 files, no problems |
| `npm test` | 85 files, 1,306 tests, all pass |
| `npm run locks:check` on the repository | "no page family has a lock yet"; no theme file reads records, so it passes |
| The lock tests, `tests/scripts/locks/` | 3 files, 69 tests: every check on small fixture repositories, the path walker on the real record schemas and the digest's contracts, the pin, and the check on the repository as it stands |
| `node scripts/export-schemas.ts --check` | `schema/` is what the code exports |
| `php -l` on the plugin | 8 files, no errors (PHP 8.3.6) |
| The lock check and the pin on a copy of the repository | With a trial lock for the tile collection naming 37 real record fields and 18 real collect paths: a template that reads records and has no lock fails; the draft passes; the pin refuses until its decision is in `docs/DECISIONS.md`, then locks; a silent change to the template fails; a template that names a record fails; a published record with a `[PLACEHOLDER]` summary fails; two drafts fail. The copy was deleted |
| The check workflow on GitHub | Passed on pull requests #1 to #6 and on `main` after each of the four merges |
| The preview workflow on GitHub | Ran once, on its own pull request #5, and wrote the comment with the link. Nobody has opened a link it made |
| The browser preview of `main` | The owner opened it on 13 December 2026 and said: "Yes it opens nicely" |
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

The theme and the plugin together, on the MariaDB site:

| Run | Result |
| --- | --- |
| The uploaded theme against `afoideli-wp-theme` at `a41491b` | 49 source files identical; 78 generated files only in the zip |
| `php -l` on the theme | 35 files, no errors |
| Activating the theme with the plugin and Polylang active | No error; `wp afd verify` still passes |
| `/` and `/en/` | The designed home in each language, from the pack |
| A pilot collection, `/collections/florim-sensiterre/` | The designed page, from the pack |
| A collection outside the pilots, in Greek and in English | The record's WordPress post, in the theme's frame |
| An unknown address; a listed redirect | The theme's Not found page; a 301 |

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
- **A browser, on imported records.** The owner looked at the theme in the browser preview, which shows its pack of
  pilot pages. No page printed from the records that `wp afd import` loads has been looked at in a browser: those
  were requested with curl only.
- **A lock on a real family.** `npm run locks:pin` ran on fixtures only. No family has been locked.
- **The production stage with published records.** No record is published yet, so every production run so far
  held everything as a draft.
- **The addresses against the Next.js site, page by page.** Only the top-level routes were compared. The Next.js
  addresses have no trailing slash and WordPress's have one.
- **Coding standards.** `phpcs` with the WordPress standard was not run.
- **A real picture download.** `media:pull` ran as a dry run only.

## In progress

Three pull requests are open, all from the session of 13 December 2026.

- **`family-locks`** holds the lock rule (D-017): `docs/locks/`, the check, the pin, their tests, and the changes to
  the workflow and these documents. It waits for the owner's merge.
- **`pull-request-preview`, pull request #5**, adds `.github/workflows/preview.yml`: each pull request gets one
  comment with a link that opens that branch's theme in the browser. It waits for the owner's merge. Until it is on
  `main`, only its own pull request carries the comment.
- **`tile-collection`, pull request #6, a draft**, is the pull request of the first page family. So far it holds one
  thing: the field map of step 3 in `docs/design/pages/TILE_COLLECTION.md`, drafted ahead of the owner's notes on
  Florim SensiTerre. It ends with seven questions for the owner. It has no draft lock yet: add one once
  `family-locks` is merged and the branch is brought up to date with `main`.

## The theme

The owner's theme is here as the baseline (D-016). It prints the pages of the 13 pilot collections from its pack
and shows everything else as plain WordPress posts in its frame. No page family reads the records through a
designed template yet: that is the work of `docs/page-workflow.md`, one family per pull request. Nothing in
`afoideli-wp-theme` was changed.

## Next three steps

1. **The owner:** merge `family-locks` and pull request #5; open the preview link in #5's comment once and say
   whether it shows the site; say what the tile collection page should change and answer the seven questions at the
   end of its field map (pull request #6, which shows what the records already hold); say when the frame (home,
   menu, footer, contact) is final, so that it gets its lock.
2. **The first page family:** the tile collection, on `florim-sensiterre`, by the seven steps of
   `docs/page-workflow.md`, in pull request #6. Its lock starts as a draft with its specification and is pinned
   straight after its merge. Its template reads records, so its preview must show imported records, which the
   browser preview does not do today: it shows the theme's pack only.
3. **Staging, when the owner has Polylang Pro and a host:** dry run, real run, `wp afd setup`, import, verify.
   That closes Phase 1. It no longer blocks the design work.

## Open questions for the owner

1. **Who owns catalogue data.** The theme repository's `docs/WORKFLOW.md` (13 December) says collections and
   products are edited in WordPress Admin, with pictures in the Media Library. D-002, confirmed here the same day,
   says records in Git are the source and nothing is edited in wp-admin. This repository follows D-002. If WordPress
   Admin editing is wanted, the plugin needs editing screens and a rule for which side wins, before more is built.
   Asked for an opinion, the session recommended Git as the only source for product data, with WordPress Admin for
   editorial pages. The owner has not answered yet.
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
9. **Four entries await his word:** D-006 (layout of the repository), D-010 (the committer field of commits), D-016
   point 3 (design work happens in this repository from now on) and D-017 (the form of the lock and its check; the
   rule itself is his).
10. **Head tags and structured data: with each family, or all in Phase 4.** D-017 locks what a page gives a search
    engine, and today that can only be decided, not built or tested. Building each family's head tags and structured
    data together with its template would let its lock hold something tested. The session recommends that. Asked on
    13 December 2026; not answered yet.
11. **The seven questions of the tile collection's field map** (pull request #6). One of them is question 1 above.
    The others: sizes as printed or also in millimetres, where `docs/rules/content.md` and
    `docs/design/CATALOGUE_FIELDS.md` disagree; whether a colour or a size ever gets a page of its own; what an
    empty cell of the size matrix says; how long the gallery is; uses for the collection or per surface; which
    collected facts the page carries. The schema is not touched before he answers.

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
- No page family is locked yet. The third part of a lock, how a page is found, cannot be verified until head tags
  and structured data exist.
