# State

Where things stand now: the latest session's paragraph, then the sections. The details are in `docs/state/`, one file to
a subject (D-210). What came before is in [`docs/state/history.md`](state/history.md), newest first and unchanged (D-114).

Updated 2026-12-26, night Athens time, on the branch `mirrors-v2-build`: **mirrors are on the tiles' page, by kind and by what the maker documents (D-233)**, the design of #158, from the owner's brief. With Collage alone the page is one photograph with its links; its 21 codes are listed on its own page and found by the search. The line, the menu's kinds, the seven filters and the two views appear by themselves as records with `mirror` arrive (`docs/design/collect/mirrors.md`), and are tested on invented records only. Built on the accessories' page of #160 and sharing its script. Tested on SQLite and MariaDB sites and in Chromium at 320 to 1440 px; not on a real phone, Safari, Firefox, with a screen reader, nor with Polylang Pro. **Waiting on the owner:** the merge; deploying is his, and the server needs one `wp afd import`. **Next for mirrors:** the code photographs of Collage from Antonio Lupi, which build each code has, and records of mirrors sold on their own. Still open from before: photographs of the 96 accessory finishes that have none; for sunbreaks, the rooms of Emisferi in Light Blue (`ambient-04`) and Brown (`ambient-03`), and of Icon and Reef in Sand and Narrow; records, product identities and pictures for Medes, Bloc and Volta, and Ferrés's brand record; the eight other rooms of Impregnati (the maker's originals, `roomPhoto` in `collected.json`, their widths, his upload, then the sidecar's `settings[]`); his reading of the 42 drafted colour descriptions and of Matheria's nine; photographs and records for outdoor spa and hydromassage bathtubs; Octo X of #143, designed and not built; Itaca's wall-hung WC tracing; the originals of 15 rooms; better pictures of 781821 and 787178; clearance of the two SensiTerre PDFs.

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

Nothing of the site has run on any of these. Say so plainly to the owner:

- the pictures of staging as the deploy job does not send them; Polylang Pro; a real email;
- a real phone, Safari, Firefox, touch by finger or a screen reader;
- a structured-data validator; the production stage with a published record.

Each family's own list is in [`docs/state/not-checked.md`](state/not-checked.md): read the part of the family you work
on (D-210).

## In progress

No lock is a draft. What is being built is in the open pull requests on GitHub, not here: look at them first.

- **v2 is on `main`** (#97). Work starts from `main`; `release/v2` is finished. Its rollback is in `docs/v1-archive.md`.
- **Redesigned in v2 and locked:** the frame, home, brand pages, Moodboards, tap collection (D-184), tiles category (D-186),
  the kitchens' three pages (D-230 to D-232), and the collection page (D-181), which draws every other category's collections since D-216; natural materials (D-226), parquet (D-227) and sunbreaks (D-228) are on the tiles' picker; the categories of accessories (D-229) and mirrors (D-233) are on the tiles' page.
- **Locked, still with a v1 body in the v2 frame:** the tile product sheet, the tap product and category, and the
  sanitary pages until #141 is merged.
- **Built from the records and locked:** the bathroom furniture category (D-211, D-213), in its own files since D-222.
- **Not built:** a product page of their own for furniture, wall panels, accessories, radiators, wellness and shading: they are
  on the tile product's sheet (D-215). A mirror would open there too (D-233). Mirrors, parquet and natural materials have no product; shower enclosures have no record.

### What the next session needs to know

- **v2 in one paragraph.** The frame is drawn by `inc/frame.php` and `views/frame-*.php`, with the
  style sheets its lock lists (`docs/locks/frame.json`); the menu's parts by place and its side links are `frame.menu` of
  `content/site/navigation.json` (D-211: no tabs, no feels); a collection's feel is its own collected look (D-131: marble 13, terracotta 4,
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

- **The kitchens** (`KITCHEN_COLLECTION.md`): one rule names a kitchen, `afoideli-core/inc/kitchens.php`. The Kitchens page's picks and words are `kitchens` of `content/site/navigation.json`. A family whose page
  must answer before the frozen pack's redirect returns `native` from its route (`inc/router.php`).
- **The finish layer is over every page** (D-214): a family built or redesigned later adds its opener to the list in `finish.css` (`afd-photo`,
  once on a page) and its picture frames to `FRAMES`, `SLIDES` or `PHOTOS` in `finish.js`. To see a page without the
  layer, empty `AFOIDELI_FINISH`. `tests/browser/finish.mjs` holds it.
- **The mirrors' kinds and filters are one list too** (D-233): `AFOIDELI_LISTING_PIECES['mirrors']` and `AFOIDELI_LISTING_MIRRORS` in the plugin's `listing/groups.php`; what a mirror is comes from its
  record's `mirror`, never from its type line. `tests/fixtures/mirrors.mjs` fills a test site; retire them after.
- **Accessories' groups, types and finishes are one list** (D-229): `AFOIDELI_LCAT_LINES` and `AFOIDELI_LCAT_FINISHES` in the plugin's `families/catalogue-category.php`.
  Change it, raise the mapping's `version`, import: the menu, the line and the filters follow. The page runs `tile-category.js`: a change there is accessories' too.
- **A family is written on the base** (D-115): `docs/architecture.md`, "How a family is built". The base is pinned by
  the tile collection's lock, so a change to `inc/family.php` needs that lock pinned again. Ten one-line aliases of
  earlier names (`afoideli_tc_*`) at its end are called by nothing and can go with the next change to the base.
  `tests/wp/corpus.mjs` proves a change to the base leaves every page as it was.
- **The pack still draws** contact, the showrooms, the collections index, the spaces and the unbuilt categories. The
  frame and the home are the theme's (`inc/frame.php`, `inc/home.php`, their views), from the option `afd_frame`, which
  `wp afd import` builds from the taxonomy, the showrooms, the brands and `content/site/navigation.json` (its `frame`
  and `home` parts). A family gets the frame without a change to `inc/family.php`: `afoideli_pack_page()` answers
  `/__frame` and `/` itself. The menu is in the first HTML (D-131); `GET /wp-json/afd/v1/frame` stays for the enquiry
  forms. `npm run preview` has no working header search since D-116 and still shows the pack's home.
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
  `php -S`, as `npm run site` does, and restart PHP after switching a link. Stop any other server on the port before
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
- **The tiles category v2 (D-185) speaks GET.** `q`, `maker`, `colour`, `surface`, `size` (a choice's own words,
  resolved by `afoideli_tiles_resolve()` against the page's choices table; since D-211 the words of the general families), `choose`, `find`, `offset`.
  Every result, chooser and later page is printed by the server; `assets/js/tile-category.js` fetches the same addresses
  and takes `#filters`, `#totals` or a list's section. An exact code is a search key `{7|8|1|5|4|9}` written by the
  mapping, so a name typed never meets part of a code; each card keeps its codes with their rows. A maker's
  choice carries its brand id as its sample (the directory's links). The columns are kept in
  `sessionStorage` under `tiles.<list>.<width group>`. The listing route still answers the family's
  cards; the page no longer loads `catalogue-listing.js`.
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

1. **The v2 redesigns that remain** (D-178): the tile product sheet, then the tap product, then the tap category. GPT
   designs each, the owner merges, Claude builds and locks. The message for the product sheet is in
   `docs/design/CATEGORIES_PLAN.md`, "The v2 messages"; the taps' messages are not written yet. Sanitary is in #141 (D-222),
   the tiles in #140.
2. **The furniture data step** (D-113), in its own pull request: schema version 5 (furniture `kind` and `mounting`, a
   second category, a part's codes, what is included, a collection's configurations and its palette by part); the digest
   taught Inda's code tables, Cielo's parts, Zebis's parts lines and Street's configurations; the four series digested
   again; the categories listing a unit in both. Then the designer messages are rewritten on that data, and the three
   furniture families are designed, built and locked one at a time (the drafts from before it, #59 to #61, are closed).
3. **Wall panels**, then the rest of the owner's order (D-092). Designs can run ahead of builds.

**Waiting on the owner:**

- Whether D-179 is to be recorded after all: #102, closed unmerged, held it (Nostromo from 42 to 135 products, GPT's
  copy as the starting text, his archive).
- Nostromo's ten finish photographs and room scenes, from his archive (question 37), and the detail photograph for the
  home's taps family (D-136).
- The tags: `git tag -a v2 ef53536 -m v2`, `git tag -a v1 975d2ed -m v1`, `git push origin v1 v2`.
- His reading of Matheria's nine draft colour descriptions.
- The points of v2 built one way and his to change: keep or retire the `/spaces/` pages; the Greek feel labels; cut-out
  taps on a board (D-143, D-149); the home's meta description and two alternative texts; Greek «Showrooms» in the
  header; an `order` on collection records (D-171).

## Open questions for the owner

One line each. The full text is in [`docs/state/open-questions.md`](state/open-questions.md), under the same number
(D-210). "Built, his to change" was approved by a merge and holds until he says otherwise: it is not a reason to stop.

| No. | Question | Where it stands |
| --- | --- | --- |
| 1 | Who owns catalogue data | Settled: the repository (D-021) |
| 2 | Hosting: host, plan, DNS and mail, access | **Open.** Blocks staging |
| 3 | Admin access to the live afoideli.gr, and a full backup | **Open** |
| 4 | The three repositories are public; the earlier rule says private | **Open.** The browser preview needs this one public |
| 5 | Licences: Polylang Pro, WP Rocket | **Open** |
| 6 | Where the pictures live for good | Settled: on the site's server, Cloudways (D-220, D-225); until it holds them, the Vercel store (D-026) |
| 7 | AI training crawlers | **Open** |
| 8 | Title patterns | Built, his to change |
| 9 | Decisions that await his word | Built, his to change |
| 10 | Head tags with each family | Settled (D-024) |
| 11 | The tile collection's field map | Two parts settled (D-021, D-023); the rest **open** |
| 12 | Where the designers run | **Open** |
| 13 | A live link to a design proposal | **Open** |
| 14, 15 | Short names in an address; the opening sentence | Built, his to change |
| 16, 17 | Smallest picture worth collecting; what to look at once live | **Open**, for every lock |
| 18 | Which setting lets a page be indexed | Settled: the server's `WP_ENVIRONMENT_TYPE` (D-220) |
| 19 | The browser preview on his phone | **Open** |
| 20 to 22 | A picture for each article; room photographs; the picture on a phone | **Open**, from v1: read D-180 first |
| 23, 24 | Which product sheet; the tap product's designer | Settled (D-040, D-069) |
| 25 to 28 | The product sheet's build | Built, his to change (D-047) |
| 29 | A line of the tile collection's lock that is out of date | **Open**: goes with that lock's next pin |
| 30, 31 | Parts not settled in the product sheet's and tap collection's locks | **Open** |
| 32, 33 | Designer and built-in part from the digest; Nostromo and Octo X | Settled: yes, collect again (D-069) |
| 34 | Sanitary: keep or design anew | Settled: designed and built (D-102, D-110, D-112) |
| 35 to 37 | Tap terms in Greek; Nostromo's finish photographs | **Open** |
| 38 | The tap product's build | Built, his to change |
| 39 | Aurelia's English names, Fima's capitals | **Open** |
| 40 | The coverage report's choices | Built, his to change |
| 41 | Order of accessories, radiators and mirrors | Accessories (D-229), mirrors (D-233) and the radiator collection are built; the rest **open** |
| 42 | Pages that are not categories | Home, brands and search are locked; showrooms, the collections index and the spaces are **open** |
| 43, 44 | Where "what to collect" waits; its proposals | **Open**, decided with each family |
| 45 | Data questions of the survey | **Open** |
| 46, 47 | The tiles and sanitary categories' builds | Built, his to change; for tiles read D-185 first |
| 48 to 51 | Performance, sanitary collection, the audit, the round of 18 December | Built, his to change |

### Questions of the tap collection's build (D-050 to D-057)

In the same file, with those of the taps category (D-060 to D-067). Built, his to change; for the tap collection read
D-182 and D-183 first.

## Known gaps in what exists

In [`docs/state/known-gaps.md`](state/known-gaps.md) (D-210). Search it for the family or tool you work on. The ones
that touch every session:

- 365 pages have no meta description, both home pages among them, and 21 have a gap in their head tags.
- `npm run preview` shows only what the pack still draws. A built page is seen with `npm run site` or the preview link.
- Two sessions can work on the same thing without seeing each other: push the branch early.
