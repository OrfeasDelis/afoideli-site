# Runbook

How to do the recurring jobs. Each section says whether its steps have been run.

## A new machine

**Not run yet.** The session that wrote this had no Docker. The same plugin commands were run against scratch
WordPress 7.2 sites, one on MariaDB 10.11; the DDEV steps are from DDEV's documentation.

You need Git, Node 22.18 or later (below 23), and [DDEV](https://docs.ddev.com/) with Docker.

```
git clone git@github.com:OrfeasDelis/afoideli-site.git
cd afoideli-site
npm ci
npm run check

ddev start
ddev wp core download
ddev wp core install --url='$DDEV_PRIMARY_URL' --title='Afoi Deli' --admin_user=YOU --admin_email=YOU@example.com --prompt=admin_password
ddev wp plugin install polylang --activate
ddev wp plugin activate afoideli-core
ddev wp afd setup
ddev wp afd import --collection=fantini-nostromo
ddev wp afd import
ddev wp afd status
```

`npm run check` should end with no problems in 1,252 files and every test passing. The one-collection import should
report 44 created (a brand, a collection and 42 products). The full import should report 0 failed, and a second
`ddev wp afd import` should report 0 created and 0 updated.

Then open one Greek and one English address in the browser, for example `/collections/fantini-nostromo/` and the
English address that `ddev wp post list --post_type=afd_collection --lang=en --field=url` prints. Both must show a
page.

With Polylang Pro, install its zip instead of the free plugin, before the first import:
`ddev wp plugin install /path/to/polylang-pro.zip --activate`. Moving a site that was already imported from the free
version to Pro has not been tested; on a scratch site it is simpler to start again.

## The pages without WordPress

**Run on 13 December 2026**, on Node 22, and looked at in Chrome without the photographs (`docs/STATE.md`).

`npm run preview` needs Node and nothing installed. It serves `http://localhost:3205/`: the theme's pack pages as
the theme prints them, Greek at the root and English under `/en/`, and the designers' proposals under
`/proposals/`. `npm run preview -- --port=3300` uses another port. The pictures come from the picture store, so it
needs the internet.

A designer that works in Codex's cloud reaches only the hosts its environment allows. For it to see the photographs,
add the picture store's host, `qcmbbidm4w2r3nrh.public.blob.vercel-storage.com`, to "Additional allowed domains" in
the environment's settings, or turn on "Enable all public internet access"
([Codex, cloud environments](https://learn.chatgpt.com/docs/environments/cloud-environments), read on 13 December
2026). **Not tried.** A designer on the owner's own computer reaches what that computer reaches.

`npm run preview -- --save=/collections/florim-sensiterre --to=tile-collection` writes that page, in Greek and in
English, into `docs/design/proposals/tile-collection/` as the start of a proposal. It never writes over a file.

It shows the pack, not the imported records: a page family that has been built is seen in WordPress.

## Preview in the browser

Open `https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/OrfeasDelis/afoideli-site/main/blueprint.json`
on a phone or a computer. Playground starts a WordPress inside the browser and builds a small site from `main`: the
records (`content/` and `schema/`), Polylang from wordpress.org, the plugin, `wp afd setup`, six collections imported,
then the theme. It opens on the pilot, `/collections/florim-sensiterre/`, in about a minute. The six collections are
the pilot, `kronos-crush`, `kronos-talco`, `kronos-giant` and `florim-i-filati` (D-034), and
`ceramica-sant-agostino-lunaris`, whose tile picture changes with the surface of the chosen article (D-038). With
`mutina-din`, `kronos-nativa`, `wow-design-fayenza` and `provenza-fornace-provenza` they are the ten tile collections
of `/categories/tiles/` and its looks' pages, among them the six the approved design opens on (D-098). It also
imports the six tap collections and the 31 tap products of no collection, for `/categories/taps/` (D-067) and for the
tap collection pages, among them `fantini-nostromo` and `treemme-aurelia` (D-057). The products of those collections open on the tap product page
(`/products/fantini-nostromo-5002e013b-4400m111a/`, the pilot, D-074). It imports the four sanitary collections,
`ceramica-cielo-itaca`, `ceramica-cielo-enjoy`, `ceramica-cielo-teseo` and `ceramica-flaminia-app`, with their 51
products, for `/categories/sanitary/` and its sub-categories' pages and for the sanitary collection and product pages
(D-108). It imports the five collections of the v2 collection templates, each the pilot of its family (D-207):
`euval-matheria` (natural materials), `original-parquet-impregnati` (parquet), `mutina-emisferi` (shading),
`scavolini-poetica` (kitchens, with its compositions) and `tubes-terre` (radiators). For `/categories/accessories/` it imports Decor Walther's three
collections and Zucchetti's 19 accessories of no collection (D-229). For `/categories/mirrors/` it
imports `antonio-lupi-collage`, the one mirror collection (D-233). Any of
them opens by typing its address in the bar at the bottom of the preview; add `/en` in front for English. Pages of
collections that were not imported fall back to the theme's pack or to "Not found". Nothing is saved: closing the tab
ends it. The pictures come from the picture store, so it needs the internet. The sixteen kitchen pictures of D-230, which the store
lacks until they are uploaded, come from the design's folders (`tests/preview/`). It works only while this repository is
public.

Every pull request gets one comment with its own preview link, made by `.github/workflows/preview.yml`. The link holds
a copy of `blueprint.json` in which every reference to this repository names the pull request's branch, so it needs no
hosted file, and after a push the same link shows the newest version of the branch. The workflow also imports the
collections the pull request adds or changes, at most five; the comment names them, and says how many more were left
out. Pull requests from forks get no comment.

**Run.** On 13 December 2026 the blueprint of the branch `tile-collection-build` was opened in Chrome without a window:
the Greek and the English pilot came up from the template in 64 to 67 seconds; with five more collections added as
the workflow adds them, in 112 seconds. Chrome logs "Blocked autofocusing on a <button> element in a cross-origin
subframe" twice inside Playground: the page's two viewers carry `autofocus`, which a browser ignores inside another
site's frame. On pull request #12 the workflow posted its link with this blueprint; opened as posted, it showed the
Greek pilot in 64 seconds and the English one, typed in the preview's bar, in 70.

In Local, as before: zip the folder `web/wp-content/themes/afoideli` and upload it under Appearance, Themes.

## The site as built, on your computer

`npm run site` builds the whole site of the checkout (every built family, the frame, the home, Brands, Moodboards and
every record of `content/`) as a WordPress on SQLite and serves it at `http://localhost:8088/` (`PORT=9000 npm run
site` for another port). Switch to `main` first to see the site as merged. It needs PHP 8 with pdo_sqlite and WP-CLI;
the site lives in `~/afoideli-local-site` (or `AFD_SITE_DIR`) and is built again on every run, so it never shows an
older checkout. Pictures come from the picture store. Ctrl+C stops it. On Windows, run it in WSL. Free Polylang:
English addresses whose Greek twin has the same slug end in `-2` (Polylang Pro, open question 5, removes this).

It is `tests/v2/sqlite-site.sh`, then `wp afd import`, then PHP's own server. **Run on 22 December 2026** on Linux with
PHP 8.3 (D-210): 1,053 records imported with 0 failed in a little over two minutes; ten pages in Greek and English
answered, and the styles and scripts of a collection page loaded. Not looked at in a browser, and not run on Windows or
a Mac.

## The pictures on the server

**Run on 23 December 2026** against a test ssh server on one Linux machine: all 18,639 files, 1.2 GB, fetched from the Vercel store and
sent in 9 minutes, after a run stopped half-way. **Not run on a host, nor on Windows.**

GitHub holds records and the list of the pictures, never a picture (D-220). The pictures live on the server in `media/`,
beside `wp-load.php`. The server needs `sh`, `tar`, `find` and `sha256sum` (every Linux host has them) and about 0.25 MB of disk a picture,
its smaller widths included.

On the server, once: in `wp-config.php`, `define( 'AFD_MEDIA_LOCAL', true );`, when the pictures are there. WordPress must stand
at the root of its address (`https://staging.example.gr/`, not `https://example.gr/staging/`).

In the deploy workflow, once (the owner's change: `.github/workflows/deploy.yml`), before the step "Copy the plugin, the theme and the
records", so that no collection goes live without its pictures:

```yaml
      - name: The pictures the server lacks
        run: |
          set -euo pipefail
          if [ "$DRY_RUN" = "true" ]; then apply=(); else apply=(--apply); fi
          npm run media:server -- --to="target:$WP_PATH/media" --from-store "${apply[@]}"
```

The first deploy moves everything from the Vercel store. The day the store closes, take `--from-store` out of that step: the job then
only checks that the server holds every picture, and stops before copying anything when it does not.

On the owner's computer, once:

1. In the file `.ssh\config` of his user folder, a name for the server: `Host afoideli`, then `HostName`, `User`, `Port` and `IdentityFile`,
   each on its own line, with a key of its own (not the deploy key).
2. `setx AFOIDELI_MEDIA_SERVER "afoideli:/full/path/of/wordpress/media"`, then open a new window.

For each new collection, after the digest and `npm run media:manifest`: double-click `send-images.bat`, read what it would send, type SEND.
Then merge, then deploy. A session in the cloud holds no key and cannot send: the pictures are sent from the computer that
has them.

## Opening the site to search engines

In the server's `wp-config.php`: `define( 'WP_ENVIRONMENT_TYPE', 'production' );` (D-220). Then `wp afd import`. At production only
records whose status is `published` are pages. **On 23 December 2026 all 1,054 records are still `review`**: switched today, the
site would have no catalogue. Approving them is the owner's step before launch.

## The first deploy to a server

**Not run yet.** The host is not known and `.github/workflows/deploy.yml` has never run.

On the server, once:

1. WordPress 7.2 with Polylang Pro and Two-Factor installed.
2. In `wp-config.php` of the staging site: `define( 'WP_ENVIRONMENT_TYPE', 'staging' );`. Many hosts set this
   themselves on a staging site. Without it the import treats the site as production and keeps every record whose
   status is not `published` as a draft, which today is all of them.
3. A folder outside the web root for the records, for example `mkdir -p ~/afoideli-data`.
4. In `wp-config.php`: `define( 'AFD_CONTENT_DIR', '/full/path/to/afoideli-data/content' );`, so that `wp afd`
   commands typed on the server find the records.

On your computer, once:

1. Make a key for deploys only: `ssh-keygen -t ed25519 -f afoideli-deploy -C afoideli-deploy`, with no passphrase.
   Add `afoideli-deploy.pub` to the server's authorised keys.
2. Read the server's host key: `ssh-keyscan -p PORT HOST`. Compare its fingerprint with the one the host shows in
   its panel before trusting it.

On GitHub, once (Settings, Environments, new environment `staging`):

| Kind | Name | Value |
| --- | --- | --- |
| Secret | `SSH_HOST`, `SSH_USER` | The server and the account |
| Secret | `SSH_PORT` | Only when it is not 22 |
| Secret | `SSH_PRIVATE_KEY` | The contents of `afoideli-deploy` |
| Secret | `SSH_KNOWN_HOSTS` | The output of `ssh-keyscan` |
| Variable | `WP_PATH` | The folder that holds `wp-load.php` |
| Variable | `DATA_PATH` | The folder made in step 3 above |
| Variable | `WP_CLI` | Only when WP-CLI is not called `wp` there |

These values go into GitHub's form and nowhere else: not into a file, not into a chat.

Then:

1. GitHub, Actions, **deploy**, Run workflow, target `staging`, **Dry run ticked**. Read the list of files it would
   copy. It should name only `afoideli-core`, the theme, `content` and `schema`, and before them say what the server lacks of the pictures.
2. Run it again with Dry run unticked. It copies the files and warns that the plugin is not active.
3. On the server: `wp plugin activate afoideli-core`, then `wp afd setup`. If Polylang was activated in the same
   minute, wait half a minute before any `wp theme …` command: on the test machine, for about 30 seconds after
   Polylang is activated, WP-CLI's theme commands ended silently and did nothing (no error, no change). Check with
   `wp theme list` that the theme is active before going on. An independent check on 13 December 2026 saw
   `wp plugin` commands end silently in the same way. Deleting the transient `pll_activation_redirect` straight after
   activating Polylang (`wp transient delete pll_activation_redirect`) avoided it on its second scratch site; the
   cause was not proven.
4. Run the job a third time. It imports, prints the status table and runs `wp afd verify`.
5. Open one Greek and one English address on the staging site. Both must show a page.

The Phase 1 gate is step 4 with Polylang Pro active: one brand, one collection and its products on staging, in
both languages, by one command (`wp afd import --collection=fantini-nostromo`).

Before the first import on a site that holds anything worth keeping, take the host's backup or snapshot.

## The listing tables

**Run on 15 December 2026** on a local WordPress 7.2 with MariaDB 10.11 (`docs/STATE.md`). **Not run on a host:** there
is none yet.

The category pages read tables the import prepares (`docs/architecture.md`, "The listing tables"). Nothing is done by
hand in the ordinary case: `wp afd import` and `wp afd retire` build them and empty the caches.

```
wp afd listing status                          where each family stands; fails when one is out of date
wp afd listing build                           build what changed
wp afd listing build --family=tile-category --force
                                               build one family again from nothing
```

**Order of a deploy.** 1. The plugin, `content/` and `schema/` (the deploy job). 2. `wp afd import`: it installs the
tables when they are missing, builds every family and publishes each whole. 3. The theme. 4. `wp afd verify`. A theme
that arrives before step 2 finds no build and answers as it did before the family existed (the pack's page or Not
found), never a broken page. A plugin that arrives with a changed mapping serves the last build until step 2.

**Caches.** After a build is published the import empties the object cache and the page cache of WP Rocket, LiteSpeed
Cache, WP Super Cache, W3 Total Cache, SiteGround Optimizer and WP Engine when one is active. A host with another page
cache: hook its purge to the action `afoideli_listing_published` in a must-use plugin, once, and note it here. A
host's cache must keep paths apart (`/categories/tiles/page/2/` is its own page) and may keep
`/wp-json/afd/v1/listing/…` answers, which are public. To check a page with caching off:
`define( 'AFD_LISTING_NO_CACHE', true );` in `wp-config.php` and the host's page cache bypassed.

**When a build fails.** The import ends with an error naming the family and the reason. The site keeps showing the
last good build: nothing is half-published. Read the reason (a mapping that returned an empty value, a sub-category
named `page`, a database error), fix it in the repository, deploy, and run `wp afd listing build`.

**Recovery.** The tables are not a source. `wp afd listing build --force` makes them again from the records table; if
the tables themselves are damaged, drop the five `{prefix}afd_listing_*` tables and delete the options
`afd_listing_state`, `afd_listing_db_version` and `afd_listing_build_seq` first. Until the build ends the category
pages answer as before the families existed.

**Rolling back.** Deploy the earlier plugin, theme and `content/` together and run `wp afd import`. An earlier plugin
that does not know the tables leaves them unused; an earlier theme does not read them.

## The search

**Run on 18 December 2026** on a local WordPress with MariaDB (D-116). **Not run on a host.**

The header's and the menu's fields and the results page `/search/?q=…` read one table the import prepares,
`{prefix}afd_search` (`docs/architecture.md`, "The search table"). As for the listing tables, nothing is done by hand:
`wp afd import` and `wp afd retire` build it when a record, a published page, a category's name or the synonyms of
`content/site/synonyms.json` changed, and empty the caches.

```
wp afd search status                           where it stands, with its counts by kind; fails when it is out of date
wp afd search build                            build it when anything it holds changed
wp afd search build --force                    build it again from nothing
```

**Order of a deploy.** As for the listing tables: the import (step 2) builds it. Until its first build the results page
is the pack's `/search` without results, and the fields offer the results page.

**Caches.** The route `/wp-json/afd/v1/search` answers publicly (5 minutes in a browser, an hour in a shared cache);
every page sends the build number with it, so a new build is never answered from an old copy.

**Recovery.** It is not a source. `wp afd search build --force` makes it again from the records table and the stored
synonyms; if the table is damaged, drop `{prefix}afd_search` and delete the options `afd_search_state`,
`afd_search_db_version` and `afd_search_build_seq` first.

## The Moodboards index

**Run on 19 December 2026** on a disposable WordPress with SQLite (the SQLite Database Integration plugin; no MariaDB
on that machine). **Not run on a host.**

The boards' data is prepared by the import (`docs/moodboards.md`). Nothing is done by hand: `wp afd import` and
`wp afd retire` build it when a brand, collection or product record, a published page or a category's name changed,
and empty the caches.

```
wp afd moodboards status                       its counts per language; fails when it is out of date
wp afd moodboards verify [--list]              one entry per collection shown under a brand, per language; reports
                                               missing and duplicate ids, unmapped variants, photo-only collections
wp afd moodboards build [--force]              build it on its own, or again from nothing
npm run moodboards:check                       the same comparison from content/, without WordPress (in npm run check)
```

**Order of a deploy.** The import (step 2) builds it; then `wp afd moodboards verify`. Until its first build the
route answers 503.

**Recovery.** It is not a source. `wp afd moodboards build --force` makes it again from the records table; if a table
is damaged, drop `{prefix}afd_moodboards` and `{prefix}afd_moodboard_choices` and delete the options
`afd_moodboards_state`, `afd_moodboards_live`, `afd_moodboards_db_version` and `afd_moodboards_build_seq` first.

### The WordPress test

**Run on 15 December 2026**, locally: 71 checks passed, twice in a row on the same site.

`tests/wp/README.md`. Once: `tests/wp/setup.sh <folder> afd_test 8090`. Then `npm run test:wp -- --wp=<folder>`,
about three minutes. It imports a copy of `content/`, never the real one, and leaves the test site as it found it.
Run it after a change to a template, the importer, a listing mapping or the shared listing code.

## Changing the catalogue

1. Read the locks of the pages that will show the collection (`docs/locks/README.md`, "Before adding a collection").
2. Make a branch.
3. Follow `scraping/README.md`: the facts in `data/collected.json`, what the facts cannot give in `data/site.json`,
   then `npm run digest -- scraping/BRAND/COLLECTION`.
4. `npm run check`.
5. `npm run coverage -- --collection=<id> --since=origin/main` (D-091): every field the collection's pages show that
   its records lack, item by item, and what changed against `main`. Fill each gap, or say in the record's `unknown`
   or `flags` why it stays open. Then `npm run coverage -- --write` and commit `docs/coverage/` with the records.
6. Open a pull request. Read the diff of `content/`: that diff is what will change on the site.
7. Merge, then run the deploy job.

### A collection with new pictures

**Not run from this repository yet.** The command is the one used in `afoideli-web`, with its tests. No real upload
has run from here. The pictures go to the Vercel picture store until the site has a server (D-026).

The pictures are not in Git. They go to the picture store, and `generated/media-manifest.json` lists them. On your
Windows computer, after step 3 above:

1. Run `npm run media:manifest`. It writes the picture list again from the pictures the digest made.
2. Run `npm run check` again, and commit the list with the records.
3. Double-click `upload-images.bat` in the repository's folder. It reads the store's key from your file outside the
   folder (`C:\Users\user\Desktop\secrets\blob.env.txt`), and never shows it. If you keep the file somewhere else,
   change that line at the top of `upload-images.bat`, or set `AFOIDELI_BLOB_ENV` to its path.
4. It first shows what it would upload, and how much of the Vercel account's month that uses. Nothing is sent yet.
5. Type `UPLOAD` and press Enter to send the pictures the store does not have yet. Press Enter alone to stop.
6. It asks whether the account is on the Pro plan. Type `PRO` and press Enter. (Press Enter alone for the smaller
   Hobby limits.)
7. Wait. It reads back every picture it sent. Its last lines say whether anything failed. If something failed, run it
   again: it carries on where it stopped. If it says the store itself refused, do what its report says first.
8. Push the branch and open the pull request. The pictures must be in the store before anyone looks at the pages.

It never deletes anything in the store, and it never replaces a picture that is already there. Its reports stay on
your computer, in the `.media-upload` folder. Without the `.bat`: `npm run media:upload` is the same check, and
`npm run media:upload -- --apply --plan=pro` uploads, with `BLOB_READ_WRITE_TOKEN` set in that window only.

### The pictures' widths (D-121)

Every picture also exists in smaller widths (320, 640, 960 and 1280 px wide, where the picture is wider by a fifth;
`web/wp-content/themes/afoideli/inc/pictures.json` holds the rule), beside it in the store:
`media/x/y.webp` has `media/x/y.w640.webp`. The pages ask for the width that fits each place (`srcset` and `sizes`).
On your computer the widths are kept in `public/media-widths/`, made from `public/media` by `npm run media:widths`,
which makes only the ones missing. `upload-images.bat` does it first, sends them with the pictures, and after the upload
asks the store for every one. A page that asks for a width the store lacks shows no picture there, so **a pull request
that changes the pages' pictures is merged only after the widths are in the store.**

The first time, from the branch `responsive-pictures`, in the repository's folder on your Windows computer:

1. `git fetch` then `git checkout responsive-pictures` and `git pull`. Then `npm ci` (no new package; it does no harm).
2. `npm run media:widths -- --dry-run`. All is well when it ends with
   `widths the rule gives them: 13,694 (12,139 resized, 1,555 the picture's own bytes)` and
   `would be made: 13,694`, and no line `pictures of the list not on this disk`. (If there is one, run
   `npm run media:pull` first.)
3. `npm run media:widths`. It takes some minutes (about 19 on the build machine). All is well when it ends with
   `made now: 13,694, …MB` (about 514 MB on the build machine; your computer's figure may differ by a little) and no
   `failed` line. Run it again: it must say `already on this disk: 13,694` and `made now: 0`.
4. Double-click `upload-images.bat`. It runs step 3 again (nothing to make), then the dry run: it says
   `media:upload: the pictures and their 13,694 widths (public/media-widths)` and that about 13,694 files are not in
   the store, and how much of the Vercel month that uses. Type `UPLOAD`, then `PRO` (the widths are too many for a
   Hobby account's month: about 13,700 uploads, and with the pictures about 1.2 GB, past Hobby's 1 GB). Wait: it reads
   every file back. Its last lines say `Done: nothing failed`, then it asks the store for every width and says
   `missing from the store: 0` and `The store holds every width: the pages may ask for them.`
5. To check again at any time, without the token: `npm run media:widths -- --check-store`. It asks the store for each
   of the 13,694 widths and fails, listing what is missing, unless the store holds every one.
6. Then merge the pull request.

Later, a collection with new pictures (above): step 3 of that list (`upload-images.bat`) now makes and sends the new
pictures' widths too; nothing else changes. When the pictures move to the site's own server, `public/media` and
`public/media-widths` are copied into one folder `media/` (the widths beside their pictures, as in the store), and the
one setting is `mediaBase` in the theme's `data/manifest.json`.

## Locking a page family

**Run on four real families**: the tile collection page, on 13 December 2026 (D-037), which printed
`locks:pin: tile-collection is locked (version 1, D-037, 2026-12-13): 6 files pinned in docs/locks/tile-collection.json`;
the taps category page, on 14 December 2026 (D-068), which printed
`locks:pin: tap-category is locked (version 1, D-068, 2026-12-14): 6 files pinned in docs/locks/tap-category.json`;
the tile product sheet, on 14 December 2026 (D-047), which printed
`locks:pin: product-sheet is locked (version 1, D-047, 2026-12-14): 6 files pinned in docs/locks/product-sheet.json`;
and the tap collection page, on 14 December 2026 (D-058), which printed
`locks:pin: tap-collection is locked (version 1, D-058, 2026-12-14): 6 files pinned in docs/locks/tap-collection.json`.

Straight after a family's pull request is merged (step 7 of `docs/page-workflow.md`):

1. Make a branch. Record the owner's approval of the family in `docs/DECISIONS.md`: a dated entry with his words
   and the number of the pull request he merged. Its number is the `D-NNN` of the next step.
2. Complete `docs/locks/<family>.md` on the form `docs/locks/TEMPLATE.md`.
3. `npm run locks:pin -- <family> --decision=D-NNN --note="first lock"`. It refuses, writing nothing, and says why,
   when the lock fails a check or the entry is not in `docs/DECISIONS.md`.
4. `npm run check`. It should print `locks:check: <family> is locked (version 1, D-NNN): N files pinned`.
5. Open a pull request. The owner reads the lock and merges it.

To change a locked family: the owner decides, the decision gets a dated entry in `docs/DECISIONS.md`, the files
change, then `npm run locks:pin -- <family> --decision=D-NNN --note="what changed"` and `npm run check`. When
`npm run check` says a locked file changed and there was no decision, undo the change.

## Removing a record

**Run on test sites only.**

1. In one pull request: delete the record's file, and add to `content/site/redirects.json` an entry for its address
   in each language, for example `/products/OLD` to `/collections/ITS-COLLECTION` and `/en/products/OLD` to
   `/en/collections/ITS-COLLECTION`. `npm run check` refuses a redirect that leads nowhere.
2. Merge and deploy. The import warns that WordPress holds a record `content/` no longer has, and the job's
   `wp afd verify` fails for that reason.
3. Run `wp afd retire --dry-run` against the same content directory used by the import. It prints every record type
   and ID. Compare the entire list with the removed files before running `wp afd retire`. For the 194 tile products
   removed by PR #73, use `--max=194` on both commands. This is a ceiling. Stop if unexpected IDs or record types appear.
   Fresh installs have no old records to retire.
4. `wp afd verify` now passes. The old address answers with the redirect.

The posts stay in WordPress's trash for 30 days. To bring a record back, restore its file and import.

## Claude Code: what the owner sets up once

The repository carries its own Claude setup (D-114): `.claude/settings.json` (what is denied, and the Stop hook),
`.claude/skills/` (`verify`, `end-session`, `build-family`, `add-collection`) and `REVIEW.md`. A session loads them
when it is started from the repository's folder. Three things live outside the repository and are yours to set.

### On your computer, `~/.claude/settings.json`

Auto mode is the default. This tells its reviewer what is normal here, what needs your word and what never happens.
Keep `"$defaults"` in each list. `/auto-mode-setup` can draft it and `claude auto-mode critique` checks it.

```json
{
  "autoMode": {
    "environment": [
      "$defaults",
      "Source control: the OrfeasDelis account on GitHub; the site's work happens only in OrfeasDelis/afoideli-site",
      "Picture store: Vercel Blob, until the site has a server (D-026)"
    ],
    "allow": [
      "$defaults",
      "Running npm ci, npm run check, the WordPress test and the digest in the repository",
      "Creating and resetting the disposable local test WordPress sites the runbook describes"
    ],
    "soft_deny": [
      "$defaults",
      "Running the deploy workflow, to any server, needs an explicit request from the owner",
      "Uploading pictures to the picture store (media:upload --apply) needs an explicit request from the owner",
      "Anything that writes to a live or staging WordPress database needs an explicit request from the owner"
    ],
    "hard_deny": [
      "$defaults",
      "Sending the repository's code or records to third-party services other than GitHub",
      "Changing OrfeasDelis/afoideli-web or OrfeasDelis/afoideli-wp-theme"
    ]
  },
  "permissions": {
    "deny": ["Read(~/.ssh/**)", "Read(~/.aws/**)", "Read(~/Desktop/secrets/**)"]
  }
}
```

Then open `/permissions` and remove old "always allow" rules such as `Bash(git push *)`: a saved allow rule skips
auto mode's reviewer, even for a force-push. `.claude/settings.local.json` in the repository's folder is where
"don't ask again" answers are kept; it is not committed.

### On GitHub, the branch rules of `main`

Settings > Branches (or Rules) > `main`:

- Require a pull request before merging.
- Require the status checks `Records and pipeline`, `Plugin and theme` and `WordPress`, and the branch to be up to
  date. Leave out `Design pull request`: it runs on pull requests only.
- Require conversations to be resolved.
- Apply the rules to administrators too.
- Do not require a code owner's review or an approving review: Claude's pull requests are opened under your account,
  and GitHub does not let an author approve his own. Your merge is the approval.

### For a Claude session in the cloud

A cloud session clones the branch from GitHub, so push first. Its network allows the package registries and GitHub
by default; the WordPress test also needs `wordpress.org` (Polylang) and `downloads.wordpress.org`. Add them to the
environment, and give it no real secrets: the picture store's key stays on your computer.

## When something is off

| What you see | What it means | What to do |
| --- | --- | --- |
| `wp afd status` warns that records differ | Files and WordPress are out of step | `wp afd import` |
| `schema/VERSION is N; this plugin reads version M` | The plugin and the records come from different commits | Deploy both from one commit |
| `N record(s) are not published in their file` | The site counts as production and the records are in review | On staging set `WP_ENVIRONMENT_TYPE`; on production publish the records in a pull request |
| `its brand … has no record`, or the same for a collection or category | A record points at something missing | Fix the record; `npm run content:check` names it too |
| English addresses end in `-2` or `-en` | Polylang Pro is not active | Install Pro, then `wp afd import` |
| English addresses answer 404 and Greek ones work | The rewrite rules were written before Polylang knew both languages | `wp rewrite flush` |
| A record was removed and its page is still there | The import never deletes | `wp afd retire` |
| `wp afd verify` says a retired record has no redirect | Its old address answers Not found | Add the redirect to `content/site/redirects.json`, deploy |
| `wp afd verify` says an import did not finish | The site was imported at another stage, or by an older plugin | `wp afd import` |
| `wp afd verify` says the search is out of date or misses a record | The search table was not built after a change | `wp afd search build` (`--force` when it says a record is missing) |
| `wp afd verify` says WordPress does not hold the site files | `content/site/navigation.json`, `settings.json` or `synonyms.json` changed and was not imported | `wp afd import` |
| A record added by the last import is not found by the search | Its build failed, or the import was not run | `wp afd search status`, then `wp afd search build` |

`wp afd import --force` writes every record again, changed or not.
