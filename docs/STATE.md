# State

Where things stand now: the latest session's paragraph, then the sections. What came before is in
[`docs/state/history.md`](state/history.md), newest first and unchanged (D-114).

Updated 2026-12-20 at 17:05 Athens time, on the branch `docs/v2-state-final`, by the coordinator of the v2 round the owner
briefed on 19 December ("I have chosen the design in PR #76 as the new foundation for our website… Call the existing
WordPress baseline v1 and the new site v2"): **v2 is built on the integration branch `release/v2`; `main` is still
v1 plus #74 and the design #76, and nothing is deployed.** v1 is `main` at `975d2ed` (branch `archive/v1`; the
annotated tag `v1` is the owner's to push: the session's connection refuses tag pushes; `docs/v1-archive.md`). Merged
by the owner into `release/v2`, each built by an Opus worker and reviewed by an independent one: #82 (D-150, the
search check), #80 and #88 (the brand directory, lock `brands`, D-130, D-170), #84 (D-131, the v2 frame: header,
sliding menu with Category and Feel, footer, Manrope, the paper and ink tokens), #85 (D-136, the v2 home: a
full-viewport opener with «Είδη Υγιεινής» first, the families, the company section, the rolling brand ribbon), #83,
#86 and #90 (the Moodboards index every import derives, the page `/moodboards/` and its board editor, lock
`moodboards`, D-140 to D-149, D-160, D-176), #89 and #91 (the brand profiles, lock `brand`, D-171, D-177), #87 and #92
(«Add to board» from the tile, tap and sanitary product pages and from a brand's collection previews, D-161 to
D-165), and #81 (`docs/v1-archive.md` and the tools of `tests/v2/`). Checked on `release/v2` at `cfe051f` by the
verification worker, on a disposable SQLite site with free Polylang: `npm run check` (14 locks, 1,551 tests, 132 PHP
tests, the Moodboards check), `php -l`, import twice (1,053 created, then 0 and 0), `wp afd verify`, `wp afd listing
status`, `wp afd moodboards verify`, `npm run test:wp` (701 checks, 0 failed), the crawl without script against the
fixtures of `tests/v2/fixtures/` (no address lost, 414 redirects pass, no canonical, hreflang, robots or JSON-LD
changed), the owner's named cases of his brief's section 6, axe on 19 pages, `scripts/perf/measure.mjs` (no page newly
over a budget) and a rehearsed rollback that kept a page, an upload and two enquiries made after promotion. GitHub's
checks, on MariaDB, passed on every merged pull request. **Not run:** MariaDB locally, Polylang Pro, a host, a
phone, Safari, Firefox, a screen reader, a structured-data validator, a real upload. Merged after that pass: #93 (the rollback target corrected in `docs/v1-archive.md`) and #94 (D-166: by the owner's
"Yes" of 20 December, every collection outside the tiles category opens on its collection photograph on a board;
`moodboards` at version 4). and #95 (D-137: `tests/browser/phone-filter.mjs` waits for each scroll's event; it failed in some full runs through
its own timing, the page is unchanged). Measured for D-137 by the worker that fixed it and left as found: layout
shift of 0.16 to 0.20 on the SensiTerre Cubo and Nostromo product pages at 1440 px, which it measured the same on a
v1 site. **The final verification, on `release/v2` at `c51d0cf`** (the same SQLite site method): `npm run check`
(14 locks, 1,551 tests, 133 PHP tests), import twice (0 and 0), `wp afd verify`, `npm run test:wp` (723 checks,
0 failed), the ten browser tests three times each (30 of 30), the crawl (2,315 addresses, no difference from the
pass at `cfe051f` or from the fixtures), all 32 collections outside tiles on their photograph in both languages, axe
and the budgets unchanged; GitHub's checks passed on #97 at that commit. **Nothing is open on `release/v2`.** Next:
the owner merges the promotion pull request #97 (`release/v2` into `main`); the session verifies the resulting
commit; the tag `v2` goes on it. The paragraph before this one is in `docs/state/history.md`.

## Phase

**Phase 1, Foundation.** Its gate: one brand, one collection and its products import on staging, in both
languages, by one command.

The gate is met on scratch sites, the last of them on MariaDB and labelled as staging. It is not met on the real
staging site: there is no access to a host yet and no Polylang Pro licence. While that waits, three pieces of
Phase 2 were built ahead: verify, retire and the redirects.

## Done

Moved unchanged to [`docs/state/history.md`](state/history.md), under the same heading (D-114).

## Checked, and how

Moved unchanged to [`docs/state/history.md`](state/history.md), under the same heading (D-114).

## Not checked

- **The round of 18 December (D-118 to D-121), all lab work on one machine:** a host; a phone, Safari, Firefox, touch
  or a screen reader; a structured-data validator; Polylang Pro; the picture store's own timing (every picture
  measurement used a local copy of the store); `npm run media:widths` and `upload-images.bat` on Windows; a real
  upload; the pull-request preview opened by hand; the menu opened by hand under `npm run preview`, which still shows
  the pack's home; `scripts/perf/measure.mjs` query counts on #70; Lighthouse and the screenshots after `main`
  (D-122, D-123) was merged into #70.
  Layout shift on #70: the medians equal `main`'s on all nine pages measured, but the sanitary product page gave
  0.402 in 2 of 6 runs against 0.292 in 6 of 6 on `main`, and the tile collection's shift (0.103) showed in 6 of 6
  runs against 4 of 6; both shifts exist on `main` and come from scripts, and neither was traced to its cause.
  One screenshot pair of the frame's 64 (`categories_sanitary-1440-top`) differed by 123 pixels on a finish swatch
  with identical HTML; with every picture decoded before a shot the home's pairs showed no such difference, but that
  page was not shot again.
- **The audit's three workstreams (D-115, D-116, D-117):** a host; a phone, Safari, Firefox or a screen reader; a
  structured-data validator on the business's JSON-LD; the block editor by hand with the users route closed; Polylang
  Pro; the family base's production-stage branches (`noindex`, blanked placeholders: moved unchanged, the test site is
  at the review stage); the search typed on the phone profile, its LCP and CLS, and a catalogue of 20,000 products;
  `scripts/perf/measure.mjs` on the pages that gained the business's query.
- **The sanitary category's build:** a phone, Safari, Firefox or a screen reader; the preview link (it imports no
  sanitary collection); a structured-data validator; Polylang Pro's English addresses; WordPress's sitemap leaving out
  the empty Bathtubs term (the test site's server does not serve it); the digest of Enjoy, Teseo and APP run again with
  their new `classification` (it needs their pictures, on the owner's computer: the mapping is tested, and the records
  were written by the same rule).

Say these plainly to the owner. None of them has run.

- **Polylang Pro.** One slug for both languages is the design and is untested. With the free version the English
  addresses carry a suffix (`-2` on posts, `-en` on terms), and the redirects of the list, written for shared
  slugs, lead to English addresses that do not exist yet.
- **A server.** Nothing was deployed. The deploy job has never run; its shell blocks were only syntax-checked.
- **DDEV.** The config was written from DDEV's documentation and never started.
- **The owner's eyes on the built page.** The tile collection pages were looked at in Chrome by the build session
  only, on the test site and through the preview link of pull request #12. The owner merged #12 from its description
  and the screenshots sent to him: four minutes earlier he had written in his other chat that the preview did not
  work on his phone (D-037, open question 19). No session has opened the preview on a real phone.
- **A lock against a published record.** The tile collection is locked, but no record is published, so
  `publish.requires` has held on none yet.
- **The lock read by a session that adds a collection.** No tile collection has been collected from the lock yet.
- **The taps category's lock against the records.** Its data file has no `records`, so `npm run locks:check` holds its
  four layout files only; the record paths its document names were read from the template by hand, not by a test.
- **The product sheet's lock read by a collector.** Its first part names the decor road and the products road from
  the digest's code (`scripts/lib/digest/decor-products.ts`, `products.ts`) and the scraping folders; no tile product
  has been collected from the lock yet. The counts of each road (about 509 and 42) were read from the sidecars, not
  from the records' sources.
- **The tap collection's lock read by a collector.** Its first part was read from the digest's code
  (`scripts/lib/digest/`) and the four tap folders of `scraping/`; the digest could not run end to end on them here
  (their pictures, and Aurelia's catalogue text, are not in the repository), so that the four records are what the digest writes today was not
  re-checked. No tap collection has been collected from the lock yet.
- **The production stage with published records.** No record is published yet, so every production run so far
  held everything as a draft.
- **The addresses against the Next.js site, page by page.** Only the top-level routes were compared. The Next.js
  addresses have no trailing slash and WordPress's have one.
- **Coding standards.** `phpcs` with the WordPress standard was not run.
- **A real picture download.** `media:pull` ran as a dry run only.
- **A real picture upload from this repository.** `media:upload` has never reached the store from here: this machine
  has no token and cannot reach the store. `upload-images.bat` was not run by Windows; its tests read its text only.
- **A designer session.** No GPT or Gemini session has worked from `AGENTS.md`. What Codex and Antigravity load was
  read in their documentation (D-019), not seen. Whether they keep to the file is known only once one has run. The
  search rules of D-025 were tried by a stand-in Claude model, not by GPT or Gemini, and its notes were for the page
  as it stands, not for a new design.
- **The stand with its photographs, and on another Node.** It was seen in Chrome without the photographs, on
  Node 22 only.
- **The `Design pull request` check on a real design pull request.** Its script ran here on made-up ones. On
  GitHub it has so far had only a build to look at, which it lets through.
- **What a built page gives a search engine, past the checks above.** The description, the canonical address and the
  language links were checked on five collections only, by the independent check. Not seen: the pages with their
  script by that check, a structured-data validator, Polylang Pro, a published record with `flags`, and a description
  with a fact sentence after the summary (no tile record has one). The sitemap and `llms.txt` do not exist.
- **The setting for Codex's cloud** in `docs/runbook.md` ("Additional allowed domains") was read in its
  documentation, not tried.
- **The digest end to end on SensiTerre.** Its shell reads the maker's original pictures, which are on the owner's
  computer only. Only its pure mapping ran here, with pixel sizes from the picture list. The 49 photographs of the long
  gallery are not digested, described or uploaded.
- **The plugin 0.3.0 outside the build's test sites.** Its import with schema version 2 ran on those only (above).
- **The gallery with 51 photographs.** Only two photographs exist; swiping, arrows and lazy loading
  with many were not seen.
- **Touch.** Swiping the photographs and scrolling a wide table by finger were not tried.
- **A structured-data validator.** None could be reached from the build machine. The JSON-LD was parsed and read
  against the page; it names no product, offer, price, availability, rating, GTIN or code.
- **A real email.** No mail leaves the build machine; what `wp_mail` was given was read instead.
- **Safari, Firefox, a phone, a screen reader.** Only Chrome without a window.
- **The product sheet (D-041 to D-046) beyond the test site.** Not seen on a real phone, in Safari or Firefox, by
  touch, with a screen reader, through a pull request's preview link, or in a structured-data validator. The
  clipboard was tried with permission granted only; the fallback (text left selected) was not seen.
- **D-038 on a real phone.** The tile picture was seen in Chrome without a window only: at phone widths, and once
  with Chrome's own imitation of a touch phone. Not on a real phone, not by finger, not in Safari or Firefox, not
  with a screen reader. The frame's height is set in `svh`, half the screen with the browser's bars showing; how
  Safari measures it was not seen.
- **The taps category (D-060 to D-067).** Not run: the preview link with the seven added imports (how long it takes
  to open); a real phone, Safari, Firefox, touch, a screen reader; a structured-data validator; the English links of
  the cards with Polylang Pro (on the test site, with the free version, an English collection page that the pack does
  not hold, such as `/en/collections/fima-slide/`, answers 301 to the Greek one, as every English post does without
  Pro); `wp afd verify` (the plugin did not change, and the test site holds only the taps' records).

- **The tap product page (D-074 to D-084).** Seen in Chrome without a window only: not on a phone, by touch, in Safari or
  Firefox, or with a screen reader. The preview link of #33 was not opened by the session. No structured-data
  validator. No real email. «Αντιγραφή κωδικών» was tried only through the script's clipboard path in Chrome without a
  window, not by hand. The digest was not run (it reads the makers' pictures, not in the repository): the terms were
  applied to the sidecars and records by script, and a later digest of those four collections should give the same
  Greek. The pilot's ten finish photographs were not fetched (Fantini's picture host is not reachable here); the
  steps for his computer were not run. `scripts/finish-photos.ts` was run on test fixtures only.

- **The tap collection page (D-050 to D-057).** Seen in Chrome without a window only: not on a phone, by touch, in
  Safari or Firefox, or with a screen reader. The preview link of its pull request was not opened by the session. No
  structured-data validator. No real email. «Αντιγραφή» was tried only where the browser refused the clipboard (the
  line showed selected in its field, as designed); not where it is allowed. The sideways swipe of the photographs and of the finish tables by
  finger was not tried. Zucchetti Octo X's configurator is not built (D-050).

- **The tiles category (D-093 to D-098).** Seen in Chrome without a window only: not on a phone, by touch, in Safari
  or Firefox, or by a screen reader. Not run: the preview link with the four added imports (how long it takes in the
  browser), a structured-data validator, the English addresses with Polylang Pro. The page weighs about 1 MB of HTML on
  All (136 KB compressed): it carries every card and every choice, as the proposal does; not measured on a slow
  phone.

## In progress

- **The v2 round (owner's brief of 19 December).** `release/v2` holds v2; a session starts from it until the owner
  merges the promotion pull request, and from `main` afterwards. Every pull request of the round targets
  `release/v2`. The evidence of the round (screenshots, crawls, measurements) was kept outside Git, in the
  coordinator's workspace, and is summarised in the pull requests.
- **Rollback of the promotion** is written in `docs/v1-archive.md`: back to `main` as it stood before the promotion
  (`9da0e12`), not to `975d2ed`; newer editorial content, uploads and enquiries are kept; only `/moodboards/` and
  `/en/moodboards/` stop answering.

- **The sanitary product page's lock** (D-112), branch `sanitary-product-lock`: pinned at version 1, for the owner to
  merge. `npm run check` passes. Nothing on the page changed since #55, so its checks stand (D-111). **Not run on this
  branch:** `npm run test:wp`, the preview, a host.
- **Asked of him in #15, not built:** a picture for each article, so that each size shows as itself (open
  question 20), and whether the room photographs should follow the selection too (open question 21).

- **#70 (pictures, D-121) waits for the owner's upload of the widths**, then his merge. #67, #68 and #69 are merged.
  No lock is a draft.

### What the next session needs to know

- **v2 in one paragraph.** The frame is drawn by `inc/frame.php` and `views/frame-*.php` with the tokens of
  `assets/css/frame.css`; the menu's tabs, featured categories, feels and side links are `frame.menu` of
  `content/site/navigation.json`; a collection's feel is its own collected look (D-131: marble 13, terracotta 4,
  wood 5, metal 4 of 180; the rest have none until a tone or material word is collected per finish). The home reads
  `home.worlds` and `home.families`. Moodboards is a derived index (`docs/moodboards.md`): `wp afd import` builds one
  entry per collection shown under a brand, `npm run moodboards:check` and `wp afd moodboards verify` fail on a
  missing or duplicate id and on a size or article code in a visitor's words, and a board lives only in the
  browser (`afoideli:moodboards:1`). Only a choice the records prove to be one article can enter the saved list or an
  enquiry.
- **`docs/DECISIONS.md` conflicts on every second merge**, because each pull request adds its entry at the top. Keep
  every entry of both sides, in descending number. Decision numbers of this round are not contiguous: D-128, D-129,
  D-132 to D-135, D-137 to D-139, D-151 to D-159, D-167 to D-169 and D-172 to D-175 were reserved for workers and may
  be unused.
- **A change to a file a lock pins needs `npm run locks:pin` in the same pull request**: «Add to board» re-pinned
  `moodboards` twice and `brand` once this way.
- **Test sites on SQLite with free Polylang** (`tests/v2/sqlite-site.sh`) show two things a Polylang Pro site should
  not: twelve English collection addresses of families not built yet redirecting to the Greek page, and English
  duplicate addresses ending in `-2`. Both are to be checked again on a site with the Pro licence.

- **A family is written on the base** (D-115): `docs/architecture.md`, "How a family is built". The base is pinned by
  the tile collection's lock, so a change to `inc/family.php` needs that lock pinned again. Ten one-line aliases of
  earlier names (`afoideli_tc_*`) at its end are called by nothing and can go with the next change to the base.
  `tests/wp/corpus.mjs` proves a change to the base leaves every page as it was.
- **Since #68 and #69 the pack still draws** the brands, contact, showrooms, the collections index, the spaces and
  the unbuilt categories; the frame and the home are the theme's (`inc/frame.php`, `inc/home.php`, their views), from
  the option `afd_frame`, which `wp afd import` builds from the taxonomy, the showrooms, the brands and
  `content/site/navigation.json` (its `frame` and `home` parts hold the menu's and the home's rules). The families
  get the frame without a change to `inc/family.php`: `afoideli_pack_page()` answers `/__frame` and `/` itself. The
  menu's data is fetched from `GET /wp-json/afd/v1/frame` when the menu opens. `core.js` still writes the menu
  panel's two group titles itself and keeps an unused word for a search pick of kind "showroom"; `home.js` holds its
  own sentences for «Υπηρεσίες» and the showrooms block. `npm run preview` has no working header search since D-116
  and still shows the pack's home.
- **Since #67 the search answers nothing until `wp afd import` has run once**: the engine's revision rose, so the
  table is built again (D-116's rule).
- **Pictures (D-121).** The rule is one file, the theme's `inc/pictures.json` (widths 320, 640, 960, 1280; a file
  `<name>.w<width>.<ext>` beside its picture), read by `inc/pictures.php` and by `scripts/lib/media/widths.ts`; a test
  holds the two in step over every picture. The widths are made into `public/media-widths/` (not in Git) by
  `npm run media:widths` and sent by `upload-images.bat`; `npm run media:widths -- --check-store` says whether the
  store holds them all. Moving the store is a folder copy and `mediaBase`. A picture replaced under the same name
  keeps its old widths on the disk: delete them first. Not covered: pages the pack draws, the header's search picks,
  swatches a script builds from the listing route's choices, the tap product's comparison swatches, and the home's
  category pictures.
- **A test site here:** `wp server` answers 404 for the theme's assets when the theme is a link; serve it with
  `php -S` and a router, and restart PHP after switching a link. Stop any other server on the port before
  `npm run test:wp`: the test's query counts come only from the server it starts itself.
- **The selection's address and the enquiry's rules.** The enquiry's rules allow an attached item's query only keys of
  one to three letters and values of `[A-Za-z0-9._-]` (`inc/enquiry/rules.php`, and its generated twin in
  `assets/js/gen/enquiry.js`). So the page writes `col`, `sur`, `cod`, `siz`, `thk`, `doc` (D-036). `siz` and `thk` are
  keys the server makes (`afoideli_tc_key()`) and prints into the page as `data-siz` and `data-thk`; the script reads
  them and never makes one. A collection collected later must keep two rows of one surface from giving the same two
  keys; the server refuses a question that names two rows.
- **The script's hooks.** It reads the classes and data attributes of `views/tile-collection.php` (the proposal's), the
  range's `data-first`, the gallery's `data-pending`, and the band's `AFD.enquiry.prefill` and `AFD.saved.toggle`.
  `collection.js` still loads for the page links (island `SectionNav`); its colours and tabs do nothing here.
- **The tile picture's hooks (D-038).** An article's radio button carries `data-picture` and `data-picture-alt` only
  where the record's picture of that colour in that surface is not the colour's swatch (`afoideli_tc_pictures()`);
  the script reads them and otherwise the swatch of the colour's own label. The server prints the opening picture by
  the same rule, so the two must stay in step. While a new picture loads, `.tc-sample` has the class `is-loading`.
  The picture is lazy, so one changed while it is off the screen loads when it comes near.
- **The tiles category's hooks.** The server prints every card with `data-id`, `data-maker` and `data-options`
  (groups `surface,size,colour…` joined by `;`, numbers into the sheet's lists, 0 where unknown) and a collection's
  `data-samples`; a product's finish photographs are in the JSON block `tiles-photos`. The interface words the script
  repeats are the root's data attributes. Change a rule in `inc/tile-category.php`, never in the script. The card size
  is kept under `tiles.columns.<view>.<initial columns>` in `sessionStorage`.
- **An empty look is Not found** through WordPress's `request` filter (`afoideli_tiles_not_found()`), which drops what
  WordPress read from the address: otherwise Polylang sends the English address to the Greek term's.
- **A second test site with only the preview's records** shows what a pull request's preview will: the setup script with
  another folder and port, then `blueprint.json`'s `wp afd import` steps in order.
- **Two test sites side by side** show a change to the HTML at once: the working tree's theme on one port and a copy
  of `main`'s theme on another, on copies of one database (the second with `WP_HOME` and `WP_SITEURL` set to its own
  address). D-038 was checked that way.
- **The records print sizes with a non-breaking space** («60x120 cm»). Addresses carry their keys instead; a thickness
  keeps its non-breaking space in the selection line, as the server prints it.
- **A test site** needs Polylang and the plugin, `wp afd setup` and `wp afd import`; `docs/runbook.md` has the steps.
  To see what an enquiry sends without mail, a must-use plugin on the test site only can record what `wp_mail` is
  given and return true. Without Polylang Pro the English post's slug has a suffix, so the template finds the record by
  the Greek post's slug and the English post by the record's id.

## The template's differences from the proposal

Moved unchanged to [`docs/state/history.md`](state/history.md), under the same heading (D-114).

## The product sheet's differences from the proposal

Moved unchanged to [`docs/state/history.md`](state/history.md), under the same heading (D-114).

## The tap collection's differences from the proposal

Moved unchanged to [`docs/state/history.md`](state/history.md), under the same heading (D-114).

## The tap product's differences from the proposal

Moved unchanged to [`docs/state/history.md`](state/history.md), under the same heading (D-114).

## The tiles category's differences from the proposal

Moved unchanged to [`docs/state/history.md`](state/history.md), under the same heading (D-114).

## The theme

Moved unchanged to [`docs/state/history.md`](state/history.md), under the same heading (D-114).

## Next three steps

Of the v2 round, before the furniture steps below:

- **Promote v2**: the owner merges the promotion pull request (`release/v2` into `main`); the session then verifies
  the resulting commit, and the tag `v2` is pushed on it (by the owner if tag pushes are still refused).
- **The owner's open points of v2**, each built one way and his to change: keep or retire the `/spaces/` pages (now
  linked from the footer only); the Greek feel labels («Μάρμαρο», «Terracotta») against the design's; cut-out or
  illustrated taps on a board (D-143, D-149); the home's meta description and the alternative text of two slide
  photographs; the upload of the Nostromo detail photograph for the home's taps family (D-136); Greek «Showrooms» in
  the header; an `order` on collection records where he wants a maker's ranges in the design's order (D-171).
- **Propagating v2 to the families not built yet** (furniture, wall panels and the rest of D-092): they are drawn by
  the pack inside the v2 frame until their designs are merged (#59 to #61 are open drafts).

1. **The furniture data step** (D-113): schema version 5 (furniture `kind` and `mounting`, a second category, a part's
   codes, what is included, a collection's configurations and its palette by part); the digest taught Inda's code
   tables, Cielo's parts, Zebis's parts lines and Street's configurations; the four series digested again; the
   categories listing a unit in both. In its own pull request.
2. **The designer messages rewritten** on that data (#57 closed or replaced), then GPT designs, Claude builds and locks
   the three furniture families one at a time. The points of D-111 (3 and 5) still wait for his word.
3. **Wall panels**, then the rest of the owner's order (D-092); designs can run ahead of builds.

Also waiting: the open points of the tap collection (D-058, below), the taps category (D-068), the tile product
sheet (D-047) and the tiles category (D-099, question 46), each approved as built and his to change. For the tiles
category the visible one is the design's opening six collections: `order` 1 to 6 on six records, if he wants them.

Before launch, the owner answers which setting decides that a page may be indexed (open question 18).

Staging does not block the design work.

## Open questions for the owner

1. **Who owns catalogue data.** Settled on 13 December 2026: product data is edited only in the repository, and
   WordPress Admin stays for editorial pages (D-021). The number is kept because other documents point to it.
2. **Hosting.** Which host and plan; who holds DNS and mail; how a session reaches the server.
3. **The live site.** Admin access and a full backup of afoideli.gr, database and uploads, for the redirect map and
   anything worth keeping, such as the Moodboard articles.
4. **Visibility.** `afoideli-site`, `afoideli-web` and `afoideli-wp-theme` are all public on GitHub. The earlier
   rules say the site's repository stays private. Only the owner can change this.
5. **Licences.** Polylang Pro, and whether the WP Rocket licence of the live site can be reused.
6. **Picture masters.** Settled for the time before launch: new pictures go to the existing Vercel store, on his Pro
   plan, with `upload-images.bat` (D-026). That also gives the tile collection's long gallery (D-023) a place for its
   49 new photographs. Still open: where the 685 MB live for good, once the site has a server and the Vercel store is
   closed. The theme repository records "Media Library uploads on the site's hosting initially, subject to a capacity
   check" as the direction; the blueprint proposed a folder on the server and one cloud copy. The session's advice,
   not a decision: a folder on the site's server if the host has the disk, otherwise a storage bucket under his own
   address; in both cases under an address he owns.
7. **Training crawlers.** Allow or block AI training crawlers on pages with the makers' photographs.
8. **Title patterns.** Approve or change the patterns in section 2 of the blueprint. The tile collection's title and
   description are built with them (D-031). His merge of pull request #12 approved them as built (D-037); he has not
   answered them in words, and he can change them. The specification writes out what they give for SensiTerre
   ("Search and publication").
9. **Entries that await his word:** D-006 (layout of the repository), D-010 (the committer field of commits), D-017
   (the form of the lock and its check; the rule itself is his), the session's details in D-019 (the design as a
   pull request of its own, what a proposal holds, the names; the two roles and the two rules files are his),
   D-020 (the stand), D-024 (his "OK" was read as a yes to the question before it) and D-025 (the wording of the
   search rules in `AGENTS.md` and in the workflow; the instruction is his, written in the other chat), D-028
   (the shape of the gallery and of the colour grouping) and D-029 (the shape of the rows that name a photograph's
   articles; the need is his, approved by his merge of pull request #10). D-030 (how the template takes over from the pack, the request band as a part of the theme, and eight build choices it lists), D-031 (the theme prints the family's head tags and structured data), D-032 (the script's choices where a record holds less than the pilot), D-033 (the band's words for an article, a question and a file, and the choice it waits on), D-034 (which collections the preview imports), D-035 (the plugin's names for Polylang) and D-036 (the short names in a selection's address). His merge of pull request #12 approved the build as
   built, with D-028 to D-036 as they stand (D-037); none of them is answered in words, so each stays open to him.
   D-038 (how his words of 14 December 2026 were read, and the six choices that build them; pull request #15).
   D-039 (how his words of 14 December 2026, "Make a suggestion yourself", were read, and the session's four choices;
   pull request #18, closed when he chose GPT's proposal). D-040 (how his choice of GPT's three designs was read).
   D-016 point 3 is settled: he said that all work happens in this repository (D-018).
10. **Head tags and structured data: with each family, or all in Phase 4.** Settled as the session read his "OK
    lets go for #6": with each family's template (D-024). He can overturn it.
11. **The questions of the tile collection's field map.** Two are answered: where records are edited (D-021) and
    how long the gallery is (D-023). One was asked and skipped, so nothing is decided: which further facts the page
    carries (the material, uses for each surface, the certificates as files, packing). Three were not asked again,
    and today's rules hold until he says otherwise: sizes as printed or also in millimetres, where
    `docs/rules/content.md` and `docs/design/CATALOGUE_FIELDS.md` disagree; whether a colour or a size ever gets a
    page of its own; what an empty cell of the size matrix says. The schema is not touched for any of the four
    before he answers. New with the build, for him to read in the specification: the caption under the photographs
    shows Florim's list as printed, with no «Δάπεδο», since Florim prints no role (D-029; roles can be written as
    Afoi Deli's text if he wants them); the order of the room gallery; which fact lines show; the description is the
    summary alone where the first fact is a count; the order of the product cards (the earlier site's rule, which does
    not give the proposal's order of the decors); the label for outdoor use.
12. **Where the designers run.** A designer needs the internet for the photographs and a browser for its
    screenshots. Which of Codex and Antigravity he uses, where (his computer or the cloud), and whether both are
    there, is not known. Nor is whether his computer has a personal rules file for either tool, which they load
    beside `AGENTS.md` (D-019). For Codex's cloud, `docs/runbook.md` ("The pages without WordPress") names the
    host to allow for the photographs.
13. **A live link to a design.** Whether he wants each design pull request to carry a link that opens the proposal
    on his phone, beside the screenshots (see "Known gaps"). Offered on 13 December 2026; not answered yet.

14. **The short names in a selection's address** (D-036): `cod`, `siz`, `thk`, `doc` instead of the proposal's
    `code`, `size`, `thickness`, `document`, so that a request can carry them. Built that way; his to change.
15. **The opening sentence.** The page shows the record's own sentence (`summary`), longer than GPT's wording. He can
    have the record's sentence changed if he prefers GPT's.
16. **The smallest side worth collecting** for each picture of the tile collection's lock. Neither the template nor
    the picture pipeline settles it: the lock gives what is known (the largest sizes drawn, the 1,600 px the digest
    writes at most, what today's pictures measure) and leaves the number to him.
17. **What to look at for each new tile collection once it is live.** The specification lists the template's checks,
    not these. The lock says it is not settled and gives the form's suggestion.
18. **Which setting decides that a page may be indexed by search engines.** Today a tile collection's page may be
    indexed only when the stage written into the theme's own files (`site.stage` of `data/manifest.json`, `review`
    now) says production. The import uses the server's setting instead (`WP_ENVIRONMENT_TYPE`, D-008). So two
    settings decide one thing, and a site switched to production on the server alone keeps every page hidden. The
    session's advice, not a decision: one source, the server's, by a small change before launch, with its decision
    and, if it touches a pinned file, a new pin of the lock. Also: once the theme's stage says production, pages the
    pack still draws can be indexed whatever their record's status (a draft product's page was, in the independent
    check).
19. **The preview on a phone.** As pull request #13 records, the owner wrote in his other chat on 13 December 2026 at
    21:02 Athens time: "Playground preview does not work in my phone by the way". Which phone, which browser and
    what the screen showed are not known; that session asked him, and offered a preview that opens like an ordinary
    web page. Neither is answered. Until one works, he sees a built page as screenshots only. Later that evening
    another session gave him the link to open in his phone's own browser, and on 14 December he asked for the tile's
    picture to follow the selection (D-038); whether he saw the page on his phone he did not say.
20. **A picture for each article** (D-038, not built). The tile picture follows colour, texture and, where the record
    holds one, the surface. It does not follow the size: a 30x60 cm tile, a 15x30 cm tavella and a 120x240 cm slab of
    one colour show the same picture. Florim's page shows a picture of its own for 108 of the 120 articles of
    SensiTerre's size tables; the record holds 16. To show each article as itself needs a new record field, a change
    to the digest, and those pictures collected, described and uploaded from his computer, for every collection that
    is to have them (about 92 more files for SensiTerre). His to decide.
21. **The room photographs and the selection** (D-038's reading). His words "the photos" were read as the pictures of
    the tile. Whether the room photographs should also follow the selection, once SensiTerre's 49 are in, is not
    decided. The record already says which articles 46 of Florim's 51 photographs show.
22. **The tile picture on a phone** (D-038's first choice). It stands in the page's flow, between the palette and the
    textures, and is not held in view while the visitor scrolls the size tables. A picture that stays in view on a
    phone, as a configurator's does, is a change of layout: a designer's proposal for that section, if he wants it.
23. **Which product sheet** (D-039). Answered on 14 December 2026: GPT's, #16, for tile products (D-040). Whether
    Claude is to design again stays open: D-039 reads his request as made once, and `CLAUDE.md` is unchanged.
24. **The tap product sheet's family name and designer** (D-040). Answered on 14 December 2026: GPT, Gemini and
    Claude each design it, and he picks (D-069); a family of its own, `tap-product` (D-070).
25. **The product sheet's size guides and framing** (D-046): a field for a reviewed front view, so that the pilot's
    slot goes, or the guides go and the pilot is contained like the other 550.
26. **A unit on the products' sizes**: 394 of the 519 rows of tile products store a size without a unit («30x30»). The
    sheet shows them as stored; adding «cm» is a change of the records.
27. **The product sheet's title, description and structured data** (D-044): the patterns, and a `Product` with no offer
    (not eligible for Google's product snippets).
28. **The product sheet's build choices** (D-043): the finishes' order, the product's own picture for a finish with
    none, the second table of key facts, the product's own files not listed, among others. Questions 25 to 28 were
    approved as built by his merge of #23 (D-047); none is answered in words, so each stays open to him.
29. **The tile collection's lock names the product sheet's lock as "not written yet"** (`docs/locks/tile-collection.md`,
    part 1, under the facts). It is written now (D-047). The line is in a pinned file, so it changes only by his
    decision and a new pin of that lock (version 3). Until then the line is out of date and the table of locks in
    `docs/locks/README.md` is right.
30. **The product sheet's lock, the parts not settled** (D-047): the smallest picture side worth collecting and what to
    look at once a product is live, as questions 16 and 17 for the tile collection; and whether `publish.requires`
    should also ask for a picture (`media.card`), which every tile product holds today but the lock does not require.
31. **The tap collection's lock, the parts not settled** (D-058): the smallest picture side worth collecting and what
    to look at once a collection is live, as questions 16 and 17 for the tile collection.
32. **A model's designer and built-in part from the digest** (D-058). Answered on 14 December 2026: yes, the digest
    learns them (D-069). The question as it stood: The page shows them on each model where the
    product record holds the key fact «Designer» and `scope.included` («Built-in piece: …»). Only Nostromo's
    hand-kept records do. The digest puts the collection's designer on the collection's `keyFacts` only, and a
    product's printed parts as `scope.separate`, never `scope.included`; «Designer» is no spec field of `taps`. So a
    tap collection digested later shows neither on its models. Teaching the digest is a change of the pipeline, his
    to decide; until then the lock says so.
33. **Nostromo and Octo X kept by hand.** Answered on 14 December 2026: they are collected again (D-069). The
    question as it stood: Two of the six tap collections are not made by the digest (their records'
    `unknown`, "Kept by hand until the collection is collected again"). Whether to collect them again, so that every
    tap collection comes by the lock's road, is his; Octo X's configurator data (D-050) waits on the same choice.
34. **Sanitary** (D-072): his words were that sanitary "is quite complete information wise". Read as: its collection is
    not defined again. Whether its pages are kept as the pack draws them, or designed anew on the information it has,
    is his to say.
35. **The cartridge and the waste in Greek** (D-074): the proposal suggests «Μηχανισμός ανάμειξης» for «Φυσίγγιο» and
    «Βαλβίδα νιπτήρα» for «Βαλβίδα εκκένωσης». They are GPT's words, not his, so they are not applied. Apply them, or
    keep the records' words?
36. **The reach of the three terms** (D-074): applied to the Greek of all tap records and the four tap sidecars, for the
    built-in part, the aerator and the plate as nouns; not to «Εντοιχιζόμενη μπαταρία» (the mixer itself), not to
    «Εξωτερικό τμήμα», not outside the taps. Right?
37. **The pilot's ten finish photographs** (D-075): his steps; and whether every hand-kept tap product should get them
    the same way before Nostromo is collected again.
39. **Data questions seen on the tap product pages** (record data, not changed): Treemme Aurelia's products have English
    names in both languages («Concealed bath/shower mixer») and types such as «Νιπτήρας», «Μπανιέρα» (a use, not a
    type); Fima's finish names are in capitals in English («BRUSHED BLACK CHROME»). Collect or write them again?
40. **The coverage report** (D-091). (a) Its choices: the report in `docs/coverage/` (summary, index per category,
    file per maker), written again by hand with the records and not checked for freshness in CI. (b) **Kinds of
    item.** A list's items are counted per kind where a state the lock lists sorts them and the kinds carry different
    fields (today only the tap finishes against the articles sold separately), and a field no record or kind holds
    is named once, not counted: so `finishes[not separate].group` and `finishes[separate].image` are not gaps. The
    rule reads the data: it cannot tell "not collected yet" from "does not apply" when no record holds a field. If he
    wants that said explicitly, proposed, not built: an optional key in a lock's data file, such as
    `"coverage": { "finishes[].group.el": { "where": "finishes[].separate" } }`, read only by the report. It changes
    the lock's shape (`scripts/lib/locks/shape.ts`) and each lock that uses it is pinned again, so it is his decision.
    (c) **Fields that are optional by design.** Many paths of `fields` are read only when present
    (captions, positions, `scope.separate`, `seo.*`, the tile collection's `media.*.shown[]`): the report shows them as
    "the page shows less", which they are, but they crowd the ranking. The same key could mark them optional, if he
    wants it.
38. **The tap product's build choices** (D-076 to D-089): the path, the framing, the arrangement, the siblings and the
    variations, the marks, the separate articles, the opening finish and the comparison, the title, description and
    structured data, the request band; and the differences from the proposal listed above.

41. **The categories he did not name** (D-092, reading a): accessories, radiators and mirrors are planned after
    wellness, in that order; `enclosures` has no record and no family. Keep that order?
42. **Pages that are not categories** (D-092, reading d): the brand pages, the showrooms, the home, the collections
    index, the spaces and search are not in his list. Are they laid out and locked too, and when?
43. **Where "what to collect" waits** (D-092): `docs/design/collect/<category>.md` until each family's lock takes it as
    its part 1. And the pilots the plan suggests (Itaca for sanitary, Inda Testadura and Ares for furniture, Arch for
    wall panels), which he can change when he asks the designer. And whether the tiles category family includes its
    sub-category pages (`/categories/tiles/<sub>/`), as message 1 asks.
44. **The proposals in the three "what to collect" files** (none built): codes by part (sanitary and furniture),
    versions as choices (sanitary), `scope.included` from the digest (as D-069, point 1, for taps), widths and their
    codes (Inda), panel kinds and build-up per pattern (wall panels). Each is a schema or digest change, his to decide,
    best with the family whose design needs it.
45. **Data questions the survey found** (records not changed): Flaminia prints its sizes only on drawings: may a size
    read from a maker's drawing be shown? Enjoy has 9 of its 21 products uncollected, App is 13 pieces of a wider range,
    and no bath is collected: collect more before sanitary's design, or design on what there is (his D-072, point 2,
    reads as the latter)? Antonio Lupi Street has 44 configurations and no product: is a configuration a product?
    4Design's decors wait for the maker (13, 16 or 14 per line).
46. **The tiles category's build** (D-093 to D-098), each built and listed in #38: the opening six collections, which
    no record holds (D-096: `order` on six records, a catalogue change, if he wants them); the order of the rest and of
    the products; the looks' short names and order in the taxonomy (D-095); what the filters read and the choices made
    one (D-094); an empty look Not found (D-093); the help band's placeholders and the proposal's two sentences for them
    (D-064's rule); the title, description and `ItemList` (D-097); the four collections added to the preview (D-098).
    And, as for the taps (D-062), whether the lock check should hold a listing's paths. His merge of #38 approved them
    as built (D-099); none is answered in words, so each stays open to him. "ok done" came after the merge, so the
    opening six are not added.

47. **The sanitary category's build** (D-100, D-101), each built and listed in its pull request: which pieces each
    sub-category lists (seats and fittings under Toilets or Bidets? a washbasin with cabinet under Washbasins, as
    built?); the vocabulary of kinds and mountings and their Greek, with Semi-recessed and Undercounter added; the
    cases where the maker's words disagree (D-100, point 4); Bathtubs shown empty and never indexed; the menu, which
    still says «Λεκάνες – Μπιντέ» until the frame is exported again (D-101, point 8); the order by number («Teseo 75»
    before «Teseo 140»); the search example; the help band's placeholders and the proposal's two sentences for them.

- **The taps category (D-060 to D-067)**, listed in its pull request: the cards' facts where the proposal's lines are
  not in the records (D-061), the order and the uses' pictures (D-063), the assistance band's placeholders and the
  proposal's two sentences for them (D-064), the title, description and `ItemList` (D-066), the lock of a page with no
  records of its own (D-062), and the proposal's two questions (Collections first; a code goes to Products). His merge
  of #25 approved them as built (D-068); none is answered in words, so each stays open to him. Also, from the lock:
  whether `npm run locks:check` should learn a listing's kind of lock, one that reads the records of a category
  without drawing their own pages, so that the paths the taps category reads are held by the check and not only
  written in its document. Today the lock keeps `records: null` and the check holds its layout files only. The
  smallest picture worth collecting and what to look at once it is live are not settled for this lock either
  (as questions 16 and 17 for the tile collection).

48. **The performance upgrade** (D-103 to D-107), each built and listed in its pull request, each his to change:
    (a) Terracotta → Florim → Mattone gives 1 collection and 8 products on `main` and on the branch; he named 9
    (D-105, point 9). (b) The addresses of the later pages of a list, `…/page/2/` and `…/products/page/2/` (D-104,
    point 7). (c) The words of the plain links without script and of a later page's title; the line a failed request
    shows (D-105 to D-107). (d) The sanitary cards' finish list fetched when opened, and a link to the product page
    without script (D-107). (e) Typing «σ»: the tiles and sanitary pages also find a final «ς», the taps page does not,
    as `main` (D-106, D-107). (f) The taps collections' list filled when the filters open (D-106). (g) Which page
    cache the host will run, so its purge is hooked. (h) The largest paint on a phone: compression on the host, the
    frame's assets and smaller pictures for cards are outside these families and need his decision to take up.

49. **The sanitary collection page's build** (D-109, point 2), each built and listed in #53, each his to change: the
    order of a collection's products (one of each installation in turn) and of the collections; a card named by its
    type or its name; sizes «53 × 37 × 26 cm» with the record's decimal mark; the collection's own photographs before
    its products'; a finish's own code on the card; the other key facts in the collection's list; a maker's choice
    opening its page. Also: the collection page type's budgets, still placeholders (`"measured": false`), to be set
    on staging; a mounting for a built-in bath (`docs/design/collect/sanitary.md`, proposal 5).

50. **The audit's three workstreams** (D-115, D-116, D-117), each built and listed in its pull request, each his to
    change. Search (#63): whether showrooms are found; a collection card's second count, whose word per category no
    record states; result groups paged at 24. Business data (#64): the Site Title as the Organization's name
    («Αφοί Δελή Ε.Ε.» and its English form); a showroom's name and type; a source for the country, the coordinates
    and a logo; description texts for the home, contact, showrooms, each showroom, the brands index and the unbuilt
    categories. The base (#65): a lock of its own for `inc/family.php`; when to bound the older pages measured over
    their budgets (tile collections read up to 10 records, products 5, `zucchetti-veloce` 361 KB and 122 queries).
    The search's three points are answered (D-118): no showroom, no second count, paging at 24. The frame, the home
    and the pictures were chosen on 18 December (question 51). Still not chosen from the audit: a host.

51. **The round of 18 December** (D-119, D-120, D-121), each built and listed in its pull request, each his to
    change; he said "whatever you think is best" to the coordinator's design. The frame (#68): the menu's rules as
    written into `navigation.json`; the menu's data fetched when the menu opens rather than printed in every page;
    the home inside the frame's lock, the contact page outside it; the menu panel's two group titles still in
    `core.js`. The home (#69): its rules in `navigation.json`; three brand names (Quadro, Nicolazzi, Ceràmica Ferrés)
    and one picture description carried word for word from the pack, since no record holds them; a space's picture by
    the earlier site's rule; the brand logos no longer preloaded; `home.js`'s own sentences. The pictures (#70): the
    ladder of widths and its 0.8 rule, the qualities (WebP 80, JPEG 82), the `sizes` of each slot, enlarged views
    showing the original; `zucchetti-veloce`, already over its HTML budget on `main` (361 KB), is 414 KB with the
    `srcset` (no budget was changed); 188 pictures still lack `width` and `height` because their records give no
    pixel size (44 product cards), as on `main`; the two layout shifts under "Not checked". Where the pictures live
    for good is still question 6: he chose the Vercel store "for now" (his "yes" to that recommendation).

### Questions of the tap collection's build (D-050 to D-057)

His merge of #24 approved each as built (D-058); none is answered in words, so each stays open to him.

- **The order of the models.** The proposal asks whether its hand-picked opening mix reflects what he shows clients
  first. The build orders by type in turn (D-051). An order of his own needs `order` written in the product records.
- **The designer credit.** Kept on each model, as the proposal recommends; the collection's credit is not shown.
- **Zucchetti Octo X's configurator** (the standing decision of 2026-11-22) is not built: its data is not in the
  records (D-050).
- **Treemme Aurelia's models** print their code only as a key fact («Code»), which the design does not show, and list
  no finish: the page cannot tell which finishes each comes in.
- **Fima's and Treemme's finishes** have no swatch picture in the records: their discs show the dot grid.
- **The facts' order**, the caption under the photographs and the build's five look decisions of D-055.

## Known gaps in what exists

- **Found by the v2 verification and left for later**, none made worse by v2 (measured on SQLite with free
  Polylang): 365 pages without a meta description, both home pages among them (`settings.json` `seo.description` is a
  placeholder); 21 pages with a head-tag gap (7 term pages without hreflang, 8 `/categories/taps/<brand>/` pages
  without a canonical, 6 language links not mutual); `/categories/tiles/wallpaper/` answers Not found; 12 collections
  and 137 products per language whose families are not built yet are drawn by WordPress's generic template; Nostromo's
  collection and product pages run 102 to 105 queries with 46 whole-record reads and SensiTerre's collection 12,
  against budgets not enforced yet; layout shift of 0.16 to 0.20 on two product pages at 1440 px (D-137); finish names
  with underscores as the records spell them («Desert_Flakes») on a board; 1,271 finishes without a picture are not
  offered by the Moodboards picker (Fima alone 750).

- `afd_finish`, `afd_install` and `afd_function` are registered and empty: no record field is mapped to them.
- Filter values are named by their raw value (`wall`, `slab`), and post type names are English in both languages.
  Greek and English labels come with the theme.
- A category removed from `content/taxonomy/categories.json` keeps its terms. `wp afd retire` handles records only.
- The theme and the plugin both name their functions `afoideli_…`. No name is declared twice today; nothing
  enforces it yet.
- `scraping/README.md` still describes the earlier build. A note at its top says what differs.
- The blueprint is not kept up to date. `docs/architecture.md` is.
- The tile collection's lock marks a search line verified only where a check is recorded here ("Checked, and how"):
  by the build's checks on all 148, or by the independent check of 13 December 2026 on five collections. No
  structured-data validator has been reached.
- Found by the independent check of 13 December 2026 (its numbering):
  1. The page's stage is the theme's (`afoideli_stage()`, `site.stage` of `data/manifest.json`, `review`), not the
     server's. With the server at production and the pilot's record published, in a copy, the page stayed
     `noindex`; only with the manifest's stage at production too was it indexable. The import uses the server's
     (D-008). Open question 18.
  2. With the theme's stage at production, pages the pack still draws can be indexed whatever their record's status:
     `/products/florim-sensiterre-step/` answered 200 with no `noindex` while its record was a draft.
  3. `/en/collections/<id>-2/`, the English post's own slug without Polylang Pro, answers 200 from WordPress's own
     template, with no `noindex` even on staging, its canonical to itself.
  4. `/collections/Florim-Sensiterre/`, in mixed case, answers 200 from WordPress's own template; its canonical points
     to the right address.
  5. English links to pages the theme does not draw yet answer 301 to the Greek page: kronos-talco's six product links
     and its sub-category, florim-i-filati's sub-category. Measured without Polylang Pro.
  7. `CollectionPage.name` is «Name · Brand»; the page shows the two, not that one string.
  9. Alternative texts in the records: English product cards read "Skirting Board, skirting board" and "Step, step";
     the pilot's Greek alt texts end in "Matte", florim-i-filati's say «Ματ».
  10. Right after Polylang is activated, `wp plugin` commands ended silently too, not only `wp theme`; deleting the
      transient `pll_activation_redirect` first avoided it on the second scratch site (cause not proven).
- `npm run locks:check` cannot follow a path into a fixed pair such as `media.portraits`, so the lock names the
  portraits whole and the check cannot see which of their fields the page reads.
- `inc/tile-collection.php` still passes the key `code` (not `cod`) to the range in `afoideli_tc_enquiry_resolve()`,
  and its comments name `code` in two places. It does no harm (the empty colour stops the lookup first), but it is a
  leftover of D-036. Not changed with D-038 either: that pin holds only what the owner asked for.
- Found with D-038 and not changed:
  1. **A record whose colours partly lack a swatch.** Moving to a colour with no swatch, the script keeps the
     picture chosen before under the new name; and where the opening colour has none, the view prints the placeholder
     and no picture can show later. This was so before D-038. No record has that mix today: 146 hold a swatch for
     every colour, kronos-block for none.
  2. **Mutina Din and Mutina Faces & Figures** hold pictures by surface that are not the swatch (7 and 4) and no
     article code, so no surface can be chosen on their pages and those pictures never show.
  3. **On a phone the tile picture is not held in view.** A code chosen far down a long table changes a picture that
     is above the screen (open question 22).
  4. **One file for each picture**, until #70 (D-121) is merged: four smaller widths of each then exist and a swatch
     or a card asks for one that suits it. The textures of a base colour are still fetched when that colour is chosen.
  5. **The Reset button's line** is indented one tab less in the HTML than before, on every page with a range. Space
     only.
- A proposal can be seen on a phone only as its screenshots. The preview link of a pull request shows the theme,
  which a design pull request does not change. Playground could be handed the proposal's folder as well, and a
  saved page already names the theme's files by their WordPress address so that it would open there. This has not
  been tried.
- `npm run preview` shows the pack, so it cannot show a page family once that family is built. A later redesign of
  such a family starts from its merged proposal.
- The stand-in designer of D-025's trial also stumbled on four sentences of `AGENTS.md` that D-025 did not touch.
  They were left as they are, for the owner. The summary asks for three screenshots and does not say what to write
  there when the designer has no browser. "What happens when the piece is missing" and "how it changes on a phone"
  cannot be read off a saved page, and the file does not say where to take them from. "What changed from the page as
  it stands" does not say what to write when the owner named no change. And it does not say whether a figure of an
  unapproved field map may be used as a fact.
- The preview imports five collections and those a pull request changes, not the whole catalogue: a link from an
  imported page to another collection may lead to "Not found" there (D-034).
- Two build sessions can work in the same hours without seeing each other. On 13 December 2026 both built a kit for
  the designers; the unmerged one was dropped (D-022). `CLAUDE.md` now tells a session to look at `main` and at the
  open pull requests before it builds and before it pushes. That was not enough: the same evening two sessions wrote
  the tile collection's lock in the same half hour and opened #13 and #14 nine seconds apart.
  Looking cannot see a branch that is still only on a session's machine. The session's advice, not a rule yet: a
  session pushes its branch before it builds, so that the next one sees it; and the owner gives one step to one chat.
  A change to `CLAUDE.md` is his.
- `npx tsc --noEmit` reports 11 errors, ten in `tests/fixtures/` and one in `scripts/media-pull.ts`, all in code
  that came over from the earlier build. It is not part of `npm run check`.
