# State: history

What `docs/STATE.md` said before, moved here unchanged so that the state every session reads stays short
(D-114). The `end-session` skill moves each replaced paragraph to the top of the first part.

## Earlier paragraphs of the state

Newest first. Each ends by pointing to the one below it.

Updated 2026-12-26, Athens time, on the branch `kitchens-to-main`: **the kitchens' three pages are built from the design of #159**, from the owner's brief of the same day, in three pull requests that stand on one another: the model's page and what the three share (D-230), the Kitchens page (D-231), a page for each of Poetica's nine variations (D-232). A kitchen is called by its model everywhere; the maker's number stays in the records, the ids and the addresses. Tested on MariaDB and SQLite sites, 638 other pages against `main` (before #160), in Chromium at 320 to 1920 px with captured mail; not on a real phone, Safari, Firefox, with a screen reader, nor with Polylang Pro. He merged the three on the same day; #163 and #164 went into the branches they stood on and not into `main`, so the pull request of `kitchens-to-main` carries them there, with the first pin of `kitchen-product` (D-234). **Waiting on the owner:** that merge; the upload of the sixteen new pictures, which lie in his `public/media` since 26 December, by `upload-images.bat`; deploying. **Next for kitchens:** once the store holds the pictures, take the picture bridge out of `blueprint.json` and `tests/preview/`. #160 (accessories) was merged first and is in these three.

Updated 2026-12-26, evening Athens time, on the branch `accessories-v2-build`: **accessories are browsed as the tiles (D-229)**, the design of #157, from the owner's brief. `/categories/accessories/` opens on CRYSTAL, STONE and BROWNIE, has seven groups in the menu and on its line, two views, and four filters of several choices that count products. One list in the listing mapping makes them all. The product's page says when a photograph is the model's. Tested on SQLite and MariaDB sites and in Chromium at 320 to 1920 px; not on a real phone, Safari, Firefox, with a screen reader, nor with Polylang Pro. **Waiting on the owner:** the merge; deploying is his, and the server needs one `wp afd import` for the menu and the filters. **Next for accessories:** photographs of the 96 finishes that have none (Decor Walther, and ZAF126 in PVD Brushed Chocolate), when the makers give them. Still open for sunbreaks (merged, D-228): the rooms of Emisferi in Light Blue (`ambient-04`) and Brown (`ambient-03`), and of Icon and Reef in Sand and Narrow; records, product identities and pictures for Medes, Bloc and Volta, and Ferrés's brand record. Still open from before: the eight other rooms of Impregnati (the maker's originals, `roomPhoto` in `collected.json`, their widths, his upload, then the sidecar's `settings[]`); his reading of the 42 drafted colour descriptions and of Matheria's nine; photographs and records for outdoor spa and hydromassage bathtubs; Octo X of #143, designed and not built; Itaca's wall-hung WC tracing; the originals of 15 rooms; better pictures of 781821 and 787178; clearance of the two SensiTerre PDFs.

Updated 2026-12-26, Athens time, on the branch `sunbreaks-v2-build`: **sunbreaks open straight on their collections, each by model and finish (D-228)**, the design of #154, from the owner's brief. `/categories/shading/` shows every collection of every maker with two filters and two views; Icon and Reef, filed under tiles, are listed there too by a new field, `alsoIn`; the three have the tiles' picker by model. Medes, Bloc and Volta are samples of a test only. Tested on SQLite and MariaDB sites and in Chromium at 320 to 1440 px; not on a real phone, Safari, Firefox, with a screen reader, nor with Polylang Pro. **Waiting on the owner:** the merge; deploying is his. **Next for sunbreaks:** the rooms of Emisferi in Light Blue (`ambient-04`) and Brown (`ambient-03`), and of Icon and Reef in Sand and Narrow; records, product identities and pictures for Medes, Bloc and Volta, and Ferrés's brand record. Still open from before: the eight other rooms of Impregnati (the maker's originals, `roomPhoto` in `collected.json`, their widths, his upload, then the sidecar's `settings[]`); his reading of the 42 drafted colour descriptions and of Matheria's nine; photographs and records for outdoor spa and hydromassage bathtubs; Octo X of #143, designed and not built; Itaca's wall-hung WC tracing; the originals of 15 rooms; better pictures of 781821 and 787178; clearance of the two SensiTerre PDFs.

Updated 2026-12-25, late night Athens time, on the branch `parquet-v2-build`: **parquet goes maker, collection, colour, and Impregnati is on the tiles' picker (D-227)**, the design of #153. A new page, `/categories/parquet/original-parquet/`, shows collections, colours and rooms. The terrazzo work (D-226, #152) is on staging, deployed at e7b2ca0. Tested on a SQLite site and in Chromium at 320 to 1440 px (the full WordPress test, the category, picker, template, finish and boards tests); not on a real phone, Safari, Firefox, with a screen reader, nor with Polylang Pro. **Waiting on the owner:** the merge, then a deploy to staging. **Next:** the eight other rooms of Impregnati: the maker's originals (`roomPhoto` in `collected.json`), five of the design's copies being smaller than them; their widths; his upload to the store; then the sidecar's `settings[]`, the picture list and the record, in a pull request of their own. Still open from before: his reading of the 42 drafted colour descriptions and of Matheria's nine; photographs and records for outdoor spa and hydromassage bathtubs; Octo X of #143, designed and not built; Itaca's wall-hung WC tracing; the originals of 15 rooms; better pictures of 781821 and 787178; clearance of the two SensiTerre PDFs.

Updated 2026-12-25, night Athens time, on the branch `terrazzo-as-tiles`: **Terrazzo is a family inside natural materials, and its collections have the tiles' page (D-226)**, from the owner's marked screenshots of staging. Natural materials opens on turning photographs and one Terrazzo card; Terrazzo shows its five collections on the tiles' cards; a collection is on the picker of D-221, with two papers to ask for in place of a table and a file for each colour. Tested on a SQLite site and in Chromium at 320 to 1440 px; not on a real phone, Safari, Firefox, with a screen reader, nor with Polylang Pro. **Waiting on the owner:** the merge; his reading of the 42 drafted colour descriptions and of Matheria's nine; whether parquet and the other categories take the picker too. Still open from before: photographs and records for outdoor spa and hydromassage bathtubs; the other eight floor settings of Impregnati; Octo X of #143, designed and not built; Itaca's wall-hung WC tracing; the originals of 15 rooms; better pictures of 781821 and 787178; clearance of the two SensiTerre PDFs.

Updated 2026-12-25, evening Athens time, on the branch `terrazzo-category-build`: **the design of #146 is built (D-224)** and stacked under it, in merge order, are the four missing Euval collections (`euval-standard-records`, `euval-essential-records`, `euval-fragmenta-records`, `euval-abrasion-records`): 28 + 9 + 6 + 2 + 6 = 51 colours, each checked against the heading and values of its original sheet. All five are at the review stage. Tested on SQLite sites and in Chromium at 320 to 1440 px, with Matheria alone and with all five; not on a real phone, Safari, Firefox or with a screen reader, nor with Polylang Pro. **Waiting on the owner:** the merges, in that order; his reading of the 42 drafted colour descriptions and of Matheria's nine. The 46 new pictures and their 184 smaller sizes are in the picture store, compared byte for byte (`--check-store` holds all 14,008 widths), and on his computer in `public/media/euval/` and `public/media-widths/euval/` (D-225). The originals and sheets are on the same computer, in `scraping/EUVAL/<COLLECTION>/images` and `documents`. Still open from before: photographs and records for outdoor spa and hydromassage bathtubs; the other eight floor settings of Impregnati; Octo X of #143, designed and not built; Itaca's wall-hung WC tracing; the originals of 15 rooms; better pictures of 781821 and 787178; clearance of the two SensiTerre PDFs.

Updated 2026-12-25, on the branch `catalogue-category-build`: **the design of #144 is built (D-223)**: fourteen primary categories in the menu and on the home, always in their place; natural materials, parquet and wall panels open like the tiles and go straight to a choice; wellness opens on four uses; a category or use that holds nothing answers at its own address with its enquiry. Tested on SQLite and MariaDB sites, review and production stage, and in Chromium at 320 to 1440 px; not on a real phone, Safari, Firefox or with a screen reader, nor with Polylang Pro. Its deploy, if any, is in the pull request. Next: photographs and records for outdoor spa and hydromassage bathtubs (each model's use checked with its maker); the other eight floor settings of Impregnati (rights and texts); Octo X of #143, designed and not built. Before that, on 24 December, #140 and #141 were merged and staging (Cloudways) ran `main` at `0874fb4`; waiting on the owner since: Itaca's wall-hung WC tracing, the originals of 15 rooms, better pictures of 781821 and 787178, clearance of the two SensiTerre PDFs.

Updated 2026-12-24, late night Athens time, on the branch `state-after-deploy`: **#140 and #141 are merged and staging (Cloudways) runs `main` at `0874fb4`**: the deploy job ran dry, then for real; the import updated 23 records, 0 failed, and `wp afd verify` agreed. The 61 SensiTerre pictures and their 130 smaller widths are in the picture store (compared byte for byte; `--check-store` holds all 13,824 widths). They were sent through the store's own page in the owner's browser, with the year's cache rule, because a session cannot answer the questions of `upload-images.bat`. The site was opened in Chrome on a computer, Greek and English; not on a phone, Safari or Firefox. Waiting on the owner: his look at the tracing of Itaca's wall-hung WC (take `review` out of its `preview`); the maker's originals of 15 rooms; better pictures of 781821 and 787178; clearance of the two SensiTerre PDFs. #137 and #139 are to be replaced, not merged. The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-24, night Athens time, on the branch `tiles-experience-build` (#140): **#141 (sanitary, D-222) is merged, and #140 (tiles, D-221) holds it**; both raised the schema to 5, exported again here. Waiting on the owner: **the 61 new SensiTerre pictures, which neither the picture store nor (as far as a session can see) the server has** (`upload-images.bat` or `send-images.bat`), before the deploy that brings the tiles to staging; his look at the tracing of Itaca's wall-hung WC (take `review` out of its `preview`); the maker's originals of 15 rooms; better pictures of 781821 and 787178; clearance of the two SensiTerre PDFs. #137 and #139 are to be replaced, not merged. Staging runs `0b8febc` until the deploy job runs again. The two paragraphs before this one are in `docs/state/history.md`.

Updated 2026-12-24, evening Athens time, on the branch `tiles-experience-build` (#140), by the session that wrote it: **tiles have a new category
page and a new collection page** (D-221, schema version 5): rooms open the category, and one picker (`inc/tile-picker.php`) holds tiles, decors and
special pieces; the nine other categories keep `tile-collection.php`. #137 and #139 are left as they are: the owner will replace them. Waiting on him: the merge; the
61 new SensiTerre pictures in the store (handed to him as a zip, sent with `upload-images.bat` or `send-images.bat`); the maker's originals of 15 rooms (840 px today,
files ending `-840`); better pictures of 781821 and 787178; clearance of the two SensiTerre PDFs. Then the records of the other collections:
`npm run coverage -- --tiles` says what each lacks for the picker. What still stands from before: a host, the deploy step for the pictures, and his approval of the records. The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-24, evening Athens time, on the branch `sanitary-experience-build` (#141), by the session that wrote it: **the sanitary category, collections and products are rebuilt on the owner's reference and wait for his review** (D-222), with schema version 5 (`options`, `preview.src`, `preview.review`). Shared by the three: `inc/sanitary-shared.php`, `sanitary.css`, `sanitary.js`; the furniture category keeps its look in files of its own. Waiting on the owner: his look at the wall-hung WC's tracing (take `review` out of the record's `preview` to show it), and the order of merging with the tiles (#140), which also raises the schema to 5: whoever is second runs `npm run schemas:export` again. #137 and #139 are not touched. After a merge the site needs `wp afd import`. The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-23, after midnight Athens time, on the branch `server-pictures`, by the session that wrote it: **#135 and #136 are merged** (D-215 to D-217), and **the pictures can move to the site's server** (D-220): `npm run media:server`, `send-images.bat`, the setting `AFD_MEDIA_LOCAL`, and one setting for search engines. Waiting on the owner: a host; the step of the deploy workflow in `docs/runbook.md`, "The pictures on the server"; and his approval of the records, all 1,054 of which are still `review` and would not be pages at production. He enriches the collections once the site is live: records by pull request and deploy, pictures straight to the server. The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-22, late night Athens time, on the branch `one-template`, which stands on `product-visuals` (#135, ready for the owner's merge), by the session that wrote it: **one collection template, one category page and what to look at next are approved by the owner and wait for his merge of #136** (D-216); natural materials and parquet go supplier, collection, colours (D-217). The tile collection's page draws nine more categories, `catalogue-category` draws the nine categories that had the pack's page, and every collection and product ends on others. Ran and not run: in the pull request and in `docs/state/not-checked.md`. Next: the merge of #135, then #136. After it `wp afd import` builds the new listing by itself. The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-22, night Athens time, on the branch `product-visuals`, by the session that wrote it: **the product pages' look waits for the owner's review** (D-215): the piece fills its stage, 176 products of six categories without a design of their own are drawn on the tile product's sheet, and the collection's room closes 779 of the 849 product pages (not the 9 kitchens, nor 61 products without a collection or a large enough photograph of it). #134 (D-214) and #133 (D-213) are merged. Ran on one machine, on the whole catalogue on SQLite: every product page in both languages answered with no PHP message; `npm run check`; eight files of `tests/browser/`, of which `hierarchy.mjs` fails (line 25, `.sp-desc` on `ceramica-cielo-itaca-washbasin-suspended-cabinet-128`), as it did before this work. Not run: `filters-share`, `moodboards`, `moodboards-brand`, `phone-filter` and `tile-category` of `tests/browser/`, `npm run test:wp` here (the pull request's checks run it), `scripts/perf/measure.mjs`, a phone, Safari, Firefox, touch by finger, a screen reader, a host. Next: his remarks; `npm run frames` after collecting products, as `npm run colours`; the furniture product design (D-113) replaces the stand-in for its category. The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-22, evening Athens time, on the branch `finish-and-motion`, by the session that wrote it: **one finish and one motion over every page** (D-214), approved by the owner on a draft of 23 pages, wait for his merge in #134. It is one layer, `inc/finish.php` with `finish.css` and `finish.js`, pinned in the frame's lock; `docs/design/pages/FRAME.md`, "The finish and the motion (D-214)", holds its rules. The branch holds #133 (D-213) too, so either can be merged first. Ran on one machine, on the whole catalogue on SQLite: `npm run check`; every file of `tests/browser/`, all passing but `hierarchy.mjs`, which fails the same way on `main` (it expects no `.sp-desc` on an Itaca basin); `scripts/perf/measure.mjs` on nine pages, all within budget; LCP and layout shift beside `main` on seven pages at two widths, no worse; the pages by eye in Greek and English at 390 and 1440 px. `npm run test:wp` runs in the pull request's checks. Not run: a phone, Safari, Firefox, touch by finger, a screen reader, a host. Noticed, not touched: Contact's layout shift is 0.64 on a phone and 0.36 on a wide screen, on `main` as well. Next: his remarks after using the site on his phone; the mirrors page and the other categories with no built family are still the pack's; `npm run colours` after any new pictures. The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-22 at 14:20 Athens time, on the branch `lock-furniture-category`, by the session that wrote it: **the owner merged #132** (D-213): the shared look (D-208), the compacting (D-211) and the taps corrections (D-212) are on `main` at `e9c0912`. The bathroom furniture category is locked with this pull request; no page changes. Ran: `npm run check`. Not run: anything in WordPress, since no code changes; and still, from the work before: a phone, Safari, Firefox, a screen reader, a host. Next: his remarks after using the site on his phone; the mirrors page and the other categories with no built family are still the pack's; `npm run colours` after any new pictures. The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-22, night Athens time, on the branch `compact-site-pass`, by the session that wrote it: **the site is compacted, for the owner's review** (D-211), in one pull request that also holds the shared look of #129 (D-208): merging it brings both. Tile collections are configured by choices beside one fixed picture, with the codes under a fold; tile products live in their collection only; the category filters offer general families; the menu goes by place; the bathroom furniture category is drawn from the records (`docs/locks/furniture-category.md`, a draft to pin after his merge). On his first remarks (D-212) the taps page offers its uses as words, and a tap collection and product name each finish in its maker's own words, in both languages. He approved the result on 22 December and asked for the pull request (#132) to be made final. Ran on one machine: `npm run check`, `npm run test:wp` on MariaDB (every suite), and every file of `tests/browser/` in Chrome without a window at 320 to 1440 px. Not run: a phone, Safari, Firefox, touch by finger, a screen reader, `tests/v2/`, `npm run test:wp` in one run after the last change to the tap and sanitary cards (their suites were run again, with the tap collection's and product's), a host. Next: his answer on the photographs and the preview; the mirrors page and the other categories with no built family are still the pack's; `npm run colours` after any new pictures. `main` was merged in at `6c72fa2`. The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-22 at 01:00 Athens time, on the branch `rules-without-contradictions`, by the session that wrote it: **the rules and this file were brought in line with each other** (D-210), after an audit the owner asked for; the details of this file moved to `docs/state/`, and `npm run site` is brought to `main`. No page, record or lock changed. Before it, the owner merged the five new collection templates with their locks (#117 to #127), the preview of `main` (#128) and three working rules (#130, D-209). Nothing is deployed. Checked: `npm run check`; `npm run site` once on Linux (`docs/runbook.md`). Not run: `npm run test:wp`, the pull request's preview, a browser, a phone, a host. Next: "Next three steps". Open beside it: #129, a shared look for the collection and product pages (D-208), a draft for his review. The owner closed #59 to #61, #102 and #122 unmerged on 22 December, so D-179 (his answers of 20 December on #98) is not in `docs/DECISIONS.md`. The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-21, late evening Athens time, on the branch `catalogue-visual-pass`, by the session that wrote it: **a shared look for the collection and product pages waits for the owner's review** (D-208): one sheet, `assets/css/editorial.css`, over the families' own; no template, record or text changed. Seen in Chrome without a window at 390, 900, 1366, 1440 and 1920 px on a local SQLite site with the preview's collections, mostly in Greek; finishes, photograph arrows, an opened section and the sanitary configurator were clicked. Not run: a phone, Safari, Firefox, touch, a screen reader, `scripts/perf/measure.mjs`, a host. Next: his answer on the preview; if he merges, the locks' documents of the families may need their layout words brought up to date, and the sheet can be folded into them. The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-21 at 19:50 Athens time, on the branch `radiator-collection-lock`, by the session that wrote it: **the five new collection templates are on `main`**: natural material (#117, D-202), parquet (#118, D-203), shading (#119, D-204) and kitchen (#120, D-205) are locked, and this branch is radiator's lock step (the owner merged #121 as `2b96953`, "121 merged"; D-206, version 1). Nothing is deployed. On this branch `npm run check` passed. Not run on this branch: `npm run test:wp`, the preview, a phone, a host. Next: the owner merges this lock; then the v2 redesigns of D-178: the tile product sheet, then the tap product and the tap category, each designed by GPT, merged by him, built and locked (no v2 design of these is merged yet); then the furniture data step (D-113). #122 (a state-only pull request) is out of date and can be closed. Waiting on the owner: Nostromo's ten finish photographs; his reading of Matheria's nine draft colour descriptions; the tags v1 and v2. The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-21 at 19:45 Athens time, on the branch `kitchen-collection-lock`, by the session that wrote it: **the kitchen collection is on `main`** (the owner merged #120 as `2df8ff7`, "120 merged"), and this branch is its lock step: D-205 records his approval and the lock `kitchen-collection` is pinned on it (version 1). Natural material (D-202), parquet (D-203) and shading (D-204) are on `main` and locked. Nothing is deployed. On this branch `npm run check` passed. Not run on this branch: `npm run test:wp`, the preview, a phone, a host. Next: the owner merges this lock; then radiator (#121, D-199 to D-201), brought up to date with `main` by a merge commit, reviewed, merged and locked; then the v2 redesigns of D-178 (the tile product sheet, then the tap product and category). #122 (a state-only pull request) is out of date and can be closed. Waiting on the owner: Nostromo's ten finish photographs; his reading of Matheria's nine draft colour descriptions. The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-21 at 19:30 Athens time, on the branch `shading-collection-lock`, by the session that wrote it: **the shading collection is on `main`** (the owner merged #119 as `17bb673`, "119 merged"), and this branch is its lock step: D-204 records his approval and the lock `shading-collection` is pinned on it (version 1). Natural material (#117, D-202) and parquet (#118, D-203) are on `main` and locked. Nothing is deployed. On this branch `npm run check` passed. Not run on this branch: `npm run test:wp`, the preview, a phone, a host. Next: the owner merges this lock; then kitchen (#120, D-196 to D-198) and radiator (#121, D-199 to D-201), each brought up to date with `main` by a merge commit (both sides kept, the frame's lock pinned again), reviewed, merged and locked one at a time. #122 (a state-only pull request) is out of date and can be closed. Waiting on the owner: Nostromo's ten finish photographs; his reading of Matheria's nine draft colour descriptions. The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-21 at 19:00 Athens time, on the branch `parquet-collection-lock`, by the session that wrote it: **the parquet collection is on `main`** (the owner merged #118 as `fdddb5d`, "118 merged"), and this branch is its lock step: D-203 records his approval and the lock `parquet-collection` is pinned on it (version 1). The natural material collection is on `main` and locked (#117, #123, D-202). Nothing is deployed. On this branch `npm run check` passed; #118's own checks are in that pull request (CI's WordPress test was still running when the session last looked). Not run on this branch: `npm run test:wp`, the preview, a phone, a host. Next: the owner merges this lock; then shading (#119, D-193 to D-195), kitchen (#120, D-196 to D-198) and radiator (#121, D-199 to D-201), each brought up to date with `main` by a merge commit (both sides' decisions kept, the frame's lock pinned again), reviewed, merged and locked one at a time. #122 (a state-only pull request) is out of date and can be closed. Waiting on the owner: Nostromo's ten finish photographs; his reading of Matheria's nine draft colour descriptions. The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-21 at 17:30 Athens time, on the branch `natural-material-collection-lock`, by the session that wrote it: **the natural material collection is on `main`** (the owner merged #117 as `1716342`, "117 merged"), and this branch is its lock step: D-202 records his approval and the lock `natural-material-collection` is pinned on it (version 1). The tiles category v2 lock (#116) is merged. Nothing is deployed. On this branch `npm run check` passed; the build's own checks are in its pull request #117. Not run on this branch: `npm run test:wp`, the preview, a phone, a host. Next: the owner merges this lock; then the four other collection builds, already pushed on `parquet-collection-build` (D-190 to D-192), `shading-collection-build` (D-193 to D-195), `kitchen-collection-build` (D-196 to D-198) and `radiator-collection-build` (D-199 to D-201), each rebased on `main` (both sides' decisions kept, the frame's lock pinned again), reviewed, merged and locked one at a time, parquet first. Waiting on the owner: Nostromo's ten finish photographs; his reading of Matheria's nine draft colour descriptions. The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-21 at 01:20 Athens time, on the branch `tile-category-v2-lock`, by the session that built it: **the tiles category v2 is on `main`** (the owner merged #115 as `f987c61`, "Merged"), and this branch is its lock step: D-186 records his approval and the lock is pinned on it (version 11). Nothing is deployed. What was checked on the build, and what was not run, is in the paragraph before this one (`docs/state/history.md`); on this branch `npm run check` passed. Next: the owner merges this lock; then the five new collection templates (#104 to #108), one build pull request and one draft lock at a time. Waiting on the owner: Nostromo's ten finish photographs. The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-21 at 01:30 Athens time, on the branch `tile-category-v2-build`, by the session that built it: **the tiles category v2 is built** from the design the owner merged, #114 (D-185), in pull request #115, for his review. The lock `tile-category` is pinned on D-185 (version 10); after his merge his approval gets its own entry and the lock is pinned again, in a small pull request (as D-181). Nothing is deployed. On this branch: `npm run check` passed; `npm run test:wp` passed (889 checks in 15 suites, on a disposable WordPress with MariaDB 10.11 and PHP 8.3); `tests/browser/tile-category.mjs` (15 steps at 390 and 1,440 px) and the adapted `phone-filter.mjs`, `filters-share.mjs` and `mobile.mjs` passed in Chrome without a window; 98 page-widths from 320 to 1,920 px without sideways scroll or a target under 44 px. Not run: a phone, Safari, Firefox, touch by finger, a screen reader, a structured-data validator, Polylang Pro, the other browser tests. Next: the owner reviews #115; then its lock pull request; then the five new collection templates (#104 to #108). Waiting on the owner: Nostromo's ten finish photographs. The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-20 at 22:40 Athens time, on the branch `tap-collection-v2-lock`, by the session that built it: **the tap collection v2 is on `main`** (the owner merged #112 as `1721045`, "112 merged"), and this branch is its lock step: D-184 records his approval and the lock is pinned on it. The tile collection v2 is on `main` and locked (D-181). Nothing is deployed. What was checked on the build, and what was not run, is in the paragraph before this one (`docs/state/history.md`); on this branch `npm run check` passed. Next: the owner merges this lock; then the tile category v2 when its design is merged (D-178), and the five new collection templates (#104 to #108), one build pull request and one draft lock at a time. Waiting on the owner: Nostromo's ten finish photographs and room scenes from his archive, for a data pull request. The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-20 at 23:10 Athens time, on the branch `tap-collection-v2-build`, by the session that built the tile collection v2: **the tap collection v2 is built, awaiting the owner's review in its pull request; nothing is deployed.** The tile collection v2 is on `main` and locked (#110, #111, D-181). The owner answered three questions for the tap build (D-182): build with fallbacks while the ten finish photographs and the room scenes wait in his archive; a featured model; 5002T904W and 5002G995 kept in the grid. On seeing the build he had the finish study taken out (D-183, his words "Picking the finishes when inside the collection, and a small preview of them would suffice"): the finishes are now a small row of samples at the head of the models, and the `featured` field is withdrawn, so no schema or record changes. The lock is pinned on D-183. Checked on a local MariaDB site with the whole catalogue: `npm run check`, `php -l`, the whole `npm run test:wp` (825 of 825, with the new `tests/wp/suites/tap-collection.mjs`), the browser tests `selection-flow` (adapted to v2), `shortlist`, `enquiries`, `mobile`, `moodboards-add`, `hierarchy`; the flow (the finishes' row: P6 shows E013B as 50 P6 E013B with 4400M111A apart; gold, basin mixers, wall, 20 cm gives five models; the code «50 P6 E013B» finds one, «4400M111A» six); no overflow from 320 to 1,920 px on the six tap collections in both languages. Measured: the pilot 257,604 B against 268,072 B on `main`, the same 102 queries and 46 record reads. **Not run:** the preview link, a phone, Safari, Firefox, a screen reader, axe, a structured-data validator, Polylang Pro, `tests/wp/corpus.mjs`. **Waiting on the owner:** the data pull request of E013B's ten finish photographs and the scenes, from his archive. Next: his review; then the lock step; then the tile category v2 when its design is merged, and the five new collection templates (#104 to #108). The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-20 at 21:40 Athens time, on the branch `tile-collection-v2-lock`, by the session that built it: **the tile collection v2 is on `main`** (the owner merged #110 as `7bc294d`, "Merged"), and this branch is its lock step: D-181 records his approval, `docs/locks/tile-collection.md` names it, and the lock is pinned on D-181 (version 16). Nothing is deployed. What was checked on the build, and what was not run, is in the paragraph before this one (`docs/state/history.md`); on this branch `npm run check` passed. Next: the owner merges this lock; then the next v2 family by D-178 (tile category, then tile product sheet), and the six other collection designs (#104 to #109) in the queue, one build pull request and one draft lock at a time. Left for their own pull requests: the dead tile entry of `assets/js/moodboards-add.js` and a new capture of `tests/wp/corpus.mjs` on the v2 pages.

Updated 2026-12-20 at 21:20 Athens time, on the branch `tile-collection-v2-build`, by a session the owner started with his brief for the seven merged v2 collection designs ("Begin the WordPress build of tile-collection now, using Florim SensiTerre"): **the tile collection v2 is built, awaiting his review in its pull request; nothing is deployed.** D-180 records #103 as his decision to change the lock; the build carries the proposal's markup, styles and script into the existing family (`inc/`, `views/`, `assets/css/`, `assets/js/tile-collection.*`), with Add to board on the Moodboards selection route, and the lock is pinned on D-180 (version 15) so that the check holds the files as built; his approval of the build gets its own entry and a new pin after his merge. Checked on a local MariaDB site with the whole catalogue: `npm run check` (14 locks, 1,551 pipeline tests, 133 PHP tests), `php -l`, the whole `npm run test:wp` (776 of 778 on the first run; the two failures were the tile-category suite's rule against any collection request, adapted to v2's one question, then `--only=tile-` 140 of 140), the new suite `tests/wp/suites/tile-collection.mjs`, the browser tests `selection-flow`, `shortlist`, `enquiries`, `moodboards-add` (8 of 8), `mobile` and `hierarchy`, the brief's flow (Sabbia → Grana → Smart In&Out R11 + PTV → 60x120 cm → 20 mm is 781549; Carbone gives 781494 at 9 mm with the notice; save, board B as exact, sample request, file request replacing it, the collection question clearing it and keeping the message), I Filati's filter on «op art», Kronos Rocks, WOW Design Icon, Lunaris CSALUNWK12, no overflow at 320 to 1,920 px in both languages on the five records, and every code visible without script. Measured: the pilot 139,709 B against 137,242 B on `main`, the same 38 queries and 12 record reads. **Not run:** the pull request's preview link, a phone, Safari, Firefox, a screen reader, axe, a structured-data validator, Polylang Pro, `tests/wp/corpus.mjs` (v2 changes every page of the family on purpose). Next: the owner reviews the build; then its lock step, then the tile category v2 (D-178). The paragraph before this one is in `docs/state/history.md`.

Updated 2026-12-20 at 17:20 Athens time, on the branch `docs/v2-promoted`, by a session the owner started with "97 merged": **v2 is on `main`.** The owner merged the promotion pull request #97 (`release/v2` into `main`) as `ef53536`; nothing is deployed. Checked on `ef53536`: its tree is the same as `release/v2` at `ceb3eba` (`4d70cf7`), and the only change since the final verification at `c51d0cf` is this file (#99); `npm run check` (14 locks, the pipeline's tests, 133 PHP tests) and `php -l` on every PHP file of `web/`, both passed; GitHub's checks on the merge commit passed (Records and pipeline, Plugin and theme, and WordPress on MariaDB). **Not run on `ef53536`:** the WordPress test, the browser tests, the crawl, axe and the budgets on a local site: the tree is the one the final verification ran them on. **The tag `v2` is not pushed:** it goes on `ef53536` and is the owner's to push, as is `v1` on `975d2ed` (the session's connection refuses tag pushes; `docs/v1-archive.md`). Next: the owner's open points of v2 and the furniture data step ("Next three steps"). The paragraph before this one is in `docs/state/history.md`.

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

Updated 2026-12-19 at 12:22 Athens time, on the branch `responsive-pictures`, by the coordinator of the round the owner
briefed on 18 December ("Three pieces, chosen from the audit of 17 December 2026: 1. The frame (header, menu, footer)
drawn from the records, not the pack. 2. The home page drawn from the records, not the pack. 3. Responsive pictures"):
**three of its four pull requests are merged and the fourth, #70, waits for the owner's upload.** Merged on
18 December: #67 (D-118, the search finds no showroom, its lock pinned), #68 (D-119, header, menu and footer from the
option `afd_frame` the import prepares, on every page; the frame's lock) and #69 (D-120, the home page from the
records, its landing photographs in four widths). Other sessions then merged #71 (D-122) and #72 (D-123). #70 (D-121:
four widths of each of the 4,945 pictures, `srcset` and `sizes` on the nine families' and the search's pictures) was
brought up to that `main` on 19 December: D-123's two new picture slots got their widths, and the ten locks were
pinned again on D-121 after D-122 and D-123. **It must not be merged before the store holds every width**
(`docs/runbook.md`, "The pictures' widths"; `npm run media:widths -- --check-store` said on 19 December at 11:50 that
it held none: the owner was making them). Checked on the merged branch: `npm run check` (11 locks, 1,505 tests, 87 PHP
tests), `php -l`, import twice (0 created, 0 updated), `wp afd verify`, `npm run test:wp` (486 checks in 10 suites,
0 failed), and the page corpus against `main` (7,164 answers; with the picture attributes stripped 7,132 equal
`main`'s and the other 32 are archive lists compared by status). **Not run:** a host, a phone, Safari, Firefox, a
screen reader, a structured-data validator, the store's own timing, a real upload from here; Lighthouse and the
screenshots were not run again after the merge of `main`. Open pull request #73 (D-124, D-125, another session)
touches the same families: whichever of #70 and #73 merges second must be brought up to date the same way. Next: his
upload, then #70; then the furniture data step below. The paragraphs before it are in `docs/state/history.md`.

Updated 2026-12-18 at 19:30 Athens time, on the branch `audit/state-after-audit`: **three workstreams of the audit
of 17 December are merged**, for the owner, who asked "Can you spawn a swarm of opus subagents to correct and improve
everything?" and merged each. #64 (D-117): the business and its showrooms as JSON-LD, description and Open Graph tags
on the pack's pages where a text exists, the sitemap without users, no user names to signed-out visitors, two font
preloads instead of five, leftovers. #65 (D-115): the nine families on one base, `inc/family.php`, every page's HTML
unchanged, all nine locks pinned again. #63 (D-116): the site search answers from the records through the table
`{prefix}afd_search`, built by `wp afd import`; the import now stores `content/site/` in the option `afd_site`.
Checked on the three together, before #63 merged: `npm run check`, `php -l`, and `npm run test:wp` (357 checks in 8
suites) on a scratch site; CI passed on each pull request. **Not run:** a host, a phone, a structured-data validator,
the production stage's branches of the family base, a phone-profile measurement of the search. **Not started:** the
frame and the home page from the records, the category scripts' shared code, pictures in several widths. Next: his
answers to open question 50, the search's lock, and the furniture data step below. The paragraphs before it are in
`docs/state/history.md`.

Updated 2026-12-18 at 00:40 Athens time, on the branch `claude-setup`: **Claude's rules are now enforced as well as
written** (D-114), for the owner, after the article on Claude Code's best practices. Deny rules and a Stop hook in
`.claude/settings.json`, the skills `verify`, `end-session`, `build-family` and `add-collection`, `REVIEW.md`, a
shorter CLAUDE.md, a CI step that parses the setup, and this file cut from 146 KB to 47 KB, its past moved unchanged
to `docs/state/history.md`. `npm run check` passes; the hook was run passing, skipping a tree that had passed, and
failing on a broken record (exit 2). **Not run:** the deny rules in a fresh session (a session reads them when it
starts), and the cloud thread case. **The owner's part:** his `~/.claude/settings.json` and the branch rules of
`main` (`docs/runbook.md`, "Claude Code: what the owner sets up once"). Nothing about the furniture work changed: its
next step is still the data step below. The paragraphs before it are in `docs/state/history.md`.

Updated 2026-12-17 at 09:10 Athens time, on the branch `furniture-exploration`: the owner asked "Lets do an exploration
phase first for bathroom furniture to decide the best architecture". It is written:
`docs/design/explore/furniture.md`, with five decisions for him (what a furniture product is; one bathroom-piece
engine for sanitary and furniture; a vanity in both categories; Antonio Lupi Street; data first or designs first).
He answered (D-113): one product type with four kinds (unit, top,
composition, module), Street's configurations as a table; a furniture product template of its own; a unit with a
washbasin in both categories; the data first. Next is the furniture data step: schema 5 and the digest, then the four
series again; then the designer messages of #57 are rewritten. The paragraph below is the state before it, kept as
written.

Updated 2026-12-17 at 08:40 Athens time, on the branch `sanitary-product-lock`: **the sanitary product page is
approved and locked** (D-112), and with it the whole sanitary category (D-102, D-110, D-112). The owner merged #55 at
08:27 and wrote "Ok merged". This branch pins `docs/locks/sanitary-product.md` at version 1: its document, the
specification and four layout files. The points #55 left him (D-111, points 3 and 5) stay his to change. Next are
furniture's three families. The paragraph below is the state before it, kept as written.

Updated 2026-12-17 at 01:00 Athens time, on the branch `sanitary-product-build`: **the sanitary product page is
built, steps 2 to 6, for the owner** (D-111). One template draws `/products/<slug>/` and `/en/products/<slug>/` for
every sanitary product, from GPT's design #50: the trail, the maker and the save +, the heading, the gallery, the
facts, one palette of the maker's round samples (a piece of one part, `?fin=`) or one for each part (a washbasin and
its cabinet, a towel rail: `?bas=`, `?cab=`, `?tow=`), the files on request, the pieces that go with it and the
request band. Asked how to build the vanity's «Δοκιμή χρωμάτων», he chose "Outline field (Recommended)": schema
version 4 gives a product `preview`, Afoi Deli's tracing of a front view (plugin 0.7.0, the digest, the content check),
filled for Itaca 128 from #50; a piece without one has photographs and choices only. The page reads the product's
record and the listing tables' cards: one record read on the pilot. Its lock is the open draft,
`docs/locks/sanitary-product.md`. Pull request #55. This session cannot reach wordpress.org, so its local WordPress
has no Polylang and holds Greek alone; the English pages and `npm run test:wp` were run by the pull request's
"WordPress" check: 286 checks passed in 6 suites, 29 of them this page's. The paragraph below is the state before it, kept as written.

Updated 2026-12-17 at 00:05 Athens time, on the branch `sanitary-collection-lock`: **the sanitary collection page is
approved and locked** (D-110). The owner merged #52 and #53 at 23:41 and wrote "52 and 53 are merged". #53 had been
opened on #52's branch and merged into it nine seconds after #52 reached `main`, so `main` did not hold it. This
branch carries #53 to `main` unchanged (a merge of `8ca9033`), then pins `docs/locks/sanitary-collection.md` on D-110 at
version 1: its document, the specification and six layout files. A stacked pull request is now retargeted to `main`
before the one below it merges (D-110). With this lock merged no draft is open, and the sanitary product page (#50)
is built next. The paragraph below is the state before it, kept as written.

Updated 2026-12-16 at 23:59 Athens time, on the branch `sanitary-collection-build`, pull request #53, stacked on #52:
**the sanitary collection page is built, steps 2 to 6, for the owner** (D-109). One template draws
`/collections/<slug>/` and `/en/collections/<slug>/` for every sanitary collection, from GPT's design #49: the room,
the identity with the save +, the installation rows, the finish palette by material with every maker's round sample,
the Collection and Brand choices, the search by code, the products with their codes and files, the collection's
disclosure and the request band. The page reads its own record and a bounded slice of the family's listing tables;
every selection is answered by the server; a collection with more than 24 products has `/page/2/` by a plain link.
His answer of the session: «Όλα τα είδη υγιεινής» and the two choices lead to the category page, or another
collection's page keeping the installation and finish. Itaca's 16 finish photographs were each one place off and are
corrected by their captions. The sanitary rules learned on Cielo are the lock's part 1. Its lock is the open draft,
`docs/locks/sanitary-collection.md`. The paragraph below is the state before it, kept as written.

Updated 2026-12-16 at 23:05 Athens time, on the branch `sanitary-category-finishes`: **every finish sample of the
sanitary category is its maker's own picture, drawn round; the category's lock is pinned at version 3** (D-108). The
owner merged the performance stack (#43 to #48) on 16 December between 08:14 and 08:54 Athens time, and GPT's three
sanitary designs at 21:35: #49, the collection page (Itaca, installation first); #50, the product page (Itaca's
wall-hung WC, and Itaca 128 with a basin and a cabinet chosen apart); #51, the category's revision (round samples).
He asked for them to be built and locked one family at a time, the category's revision first, then the collection
page, then the product page, each with a preview for his approval before its merge. This branch is the first: the two
lines of #51's sheet in `assets/css/sanitary-category.css`, the specification's and the lock's words, the lock pinned
on D-108, the four sanitary collections added to the preview (`blueprint.json`), and the `node_modules` link a
session committed by mistake on `perf/build-rules`, untracked (`.gitignore` now ignores the name, file or folder).
Asked where the collection page's «Όλα τα είδη υγιεινής» and its Collection and Brand choices lead, he chose "Category
page": the category page as locked, with #51; another collection's page keeping the installation and finish. The
collection page is built next, on its own branch. The paragraph below is the state before it, kept as written.

Updated 2026-12-16 at 02:10 Athens time, on the branch `perf/build-rules`: **the performance upgrade is built and is
five pull requests, for the owner to merge in order** (D-103): #43 the shared listing system (D-104), #44 the tiles
category (D-105), #45 the taps category (D-106), #46 the sanitary category (D-107), and this branch, the rules for
every later build. The three category pages read the listing tables: a bounded first HTML, plain links to the rest of
each list, filters and search answered by the server over every record. Each family's lock is pinned as version 2 on
its own decision. Measured on a local WordPress with no page cache, `main` against the branches: the tiles page
1,019,002 → 76,477 bytes of HTML and 721 → 18 queries (699 → 0 of them reading a whole record); the taps page
632,750 → 78,505 bytes; the sanitary page 495,971 → 95,564 bytes and 55 → 0 record queries. With 5,000 tile products
in an isolated copy the tiles page is 82,864 bytes and 26 queries, where `main` sends 8.9 MB after 6,564 queries. Each
page was proved the same as `main`: order, cards, filters on thousands of random selections, and pixels at 390 and
1440 px. This branch adds the rules to `CLAUDE.md`, `docs/page-workflow.md`, the two templates and
`scraping/README.md`, the listing part of `npm run coverage`, the measurements at scale (`docs/perf/`) and the
operating guide (`docs/listing-guide.md`). **Not done:** nothing is deployed; no host, page cache or staging was
measured; the largest paint on a phone profile misses 2.5 s on `main` and on the branch (the frame's assets and the
picture store's one size, `docs/perf/2026-12-15-tile-category.md`). The paragraph below is the state before it, kept
as written.

Updated 2026-12-16 at 00:05 Athens time, on the branch `perf/catalogue-listings`: **the performance upgrade the owner
asked for on 15 December is being delivered as a stack of pull requests, for him to merge in order** (D-103). Its
start conditions held: the sanitary design (#40), build (#41) and lock (#42) are merged on `main` at `763fbe1`, no pull
request was open, `npm run locks:check` passed with seven locks. This branch is the first of the stack, the shared
listing system (D-104): the plugin prepares each listing's cards, ordered sequences and filter values at import, in
five small tables, and a page reads a bounded slice; one mapping per family; a build published whole or not at all;
`wp afd listing build` and `status`; `wp afd verify` holds each family's build to its records; one file of budgets;
`npm run check` gains the PHP tests of the mappings and the locks' `page` and `listing`; `npm run test:wp` is a
WordPress test apart from the routine check, with its job in the GitHub check; the rules for every later build are
`docs/rules/performance.md`. No page changes on this branch: no family reads the tables until its own pull request.
The stack: 1. this branch; 2. `perf/tile-category-listing`, the tiles category on it (D-105), lock version 2;
3. `perf/tap-category-listing` and 4. `perf/sanitary-category-listing`, the other two families; 5. `perf/build-rules`,
the rules in `CLAUDE.md`, the templates and the scraping guide, the measurements at 5,000 and 20,000 products and the
operating guide. Nothing is deployed. The paragraph below is the state before it, kept as written.

Updated 2026-12-15 at 22:55 Athens time, on the branch `sanitary-category-lock`: **the sanitary category page is
approved and locked** (D-102). The owner merged #41 at 22:49 and wrote "Merged". Its lock,
`docs/locks/sanitary-category.md`, is completed and pinned on D-102 at version 1: its document, the specification and
the four theme files. None of the points #41 left him is answered in words, so each stays his to change (question
47). With this lock merged no draft is open, and the next family can be built. The paragraph below is the state before
it, kept as written.

Updated 2026-12-15 at 23:30 Athens time, on the branch `sanitary-category-build`: **the sanitary category page is
built, steps 2 to 6, with its data backfilled, for the owner** (D-100, D-101). He merged GPT's design, #40, at 22:16
and wrote "Sanitary ware is ready to be built"; asked how to build its Kind, Mounting, Toilets and Bidets, which held
samples, he chose "Backfill first, same PR". So: schema version 3 gives a product `kind`, `mounting[]` and `subs[]`
(plugin 0.5.0), the digest takes them from a sidecar's `classification` with a proof printed in `collected.json`, and
47 of the 51 sanitary products have a kind and 33 a mounting, read from each product's page at Cielo and Flaminia
(Itaca's by hand); the taxonomy splits `wc` into Toilets and a new `bidets`; Itaca's finish headings move from `note`
to `group`. One template draws `/categories/sanitary/` and its four sub-categories in both languages: All 4 and 51,
Toilets 3 and 12, Bidets 3 and 5, Washbasins 4 and 26, Bathtubs empty, never indexed. The lock is the open draft,
`docs/locks/sanitary-category.md`. The paragraph below is the state before it, kept as written.

Updated 2026-12-15 at 20:35 Athens time, on the branch `tile-category-lock`, pull request #39: **the tiles category
page is approved and locked** (D-099). The owner merged #38 at 20:22 and wrote "ok done". Its lock,
`docs/locks/tile-category.md`, is completed on the form and pinned on D-099 at version 1: its document, the
specification and the four theme files. His merge approved the page as built; none of the points #38 left him is
answered in words, so each stays his to change (question 46). The design's opening six collections are not added:
"ok done" came after the merge, and they would be a catalogue change of their own. With this lock merged no draft is
open, and the next family can be built. The paragraph below is the state before it, kept as written.

Updated 2026-12-15 at 17:50 Athens time, on the branch `tile-category-build`, pull request #38: **the tiles category
page is built, steps 2 to 6, for the owner** (D-093 to D-098). The plan (#36) is merged, and he merged GPT's design for
the page, #37, at 16:46, then asked for the build: "Build the approved `tile-category` design from PR #37 into the
WordPress theme. […] Implement it dynamically for all current and future tile collections and subcategories, in Greek
and English. […] open a separate build PR for my review." One template now draws `/categories/tiles/` and a page for
each look that holds a collection, `/categories/tiles/<look>/`, in both languages, from all 148 tile collections and 551
tile products: the line of looks, the + and − card size, the two views with their counts, the sheet of filters (maker,
colour, surface, size and a name) whose evidence the server works out from the records, a chosen colour's finish
photograph, the head tags and structured data. A look with no collection has no link and its address is Not found.
The taxonomy gains the looks' short names and the proposal's order (D-095, plugin 0.4.0); the preview imports four
more tile collections (D-098). The opening six collections of the design were chosen by hand and are not built (D-096,
question 46). The lock is the open draft, `docs/locks/tile-category.md`, pinned after his merge. The paragraph below is
the state before it, kept as written.

Updated 2026-12-15 at 15:30 Athens time, on the branch `categories-plan`, draft pull request #36: **every category is
to be laid out and locked, in the owner's order** (D-092). At 14:48 he wrote "ok let's finish the layout of all
categories and then lock everything scraping and design wise", and chose: GPT in Codex designs each family, Claude
builds and locks it (D-018, D-019 stand); every category its own pages (D-071 stands); the order the tiles category
page, sanitary, furniture, wall panels, then natural materials, wooden floors (`parquet`), sunbreaks (`shading`),
kitchens, wellness. The plan of every remaining family, with its records, pilot, what draws it today and its status, is
`docs/design/CATEGORIES_PLAN.md`, with four messages for him to paste to GPT (the tiles category page and sanitary's
three families). "What to collect" is written ahead for sanitary, furniture and wall panels in `docs/design/collect/`
(D-072, point 3), each with the category's counterpart of the finish collection rule, the schema and digest changes it
would need (proposed, not built) and a survey of today's records. Sanitary, which he called "quite complete": complete
in type, picture, finish list with a sample for every finish (1,122 of 1,122) and files named; not in finish
photographs (16 of 1,122), finish codes (125, all Flaminia's; Cielo prints none), dimensions (35 of 51) or product codes
(32 of 51). The coverage report (#35) is merged. The pause of D-072 is overtaken (D-092, reading c). The paragraph
below is the state before it, kept as written.

Updated 2026-12-15 at 14:00 Athens time, on the branch `coverage-report`: **the coverage report is built**, in draft
pull request #35, for the owner (D-091). `npm run coverage` says, for every record a lock draws, which of the things its
page shows the record lacks: what stops it from being published (the lock's `publish.requires`) and what makes the
page show less (the rest of its `fields`), a field of a list counted item by item with the items named
(`finishes[].image: 1 of 11 hold it; lacking (10): matt-black, …`). It is driven by the locks alone, so a category is
measured the day its lock is written; today the taps and the tiles are, and 22 brands, 2 showrooms, 26 collections and
236 products of other categories are counted as "no lock yet". `--collection`, `--product`, `--field`, `--json`,
`--since=<ref>` (what changed against another commit's records) and `--fail-on=required`. The first report is written
to `docs/coverage/`: the summary, an index per category and a file per maker (Florim's products one file per
collection). A list's items are counted per kind where a state of the lock sorts them: the tap finishes apart from
the articles sold separately, so 2,157 of 2,687 tap finishes lack their own photograph (530 hold one); a field no
record or kind holds is named once and not counted. No record of the taps or the tiles lacks a field its lock
requires. The step after every collection is in `scraping/README.md` and `docs/runbook.md`. The paragraph below is the
state before it, kept as written.

Updated 2026-12-15 at 08:50 Athens time, on the branch `tap-product-lock`: **the tap product page is approved as built
and locked** (D-090). The owner merged its build, pull request #33, at 08:30 ("ok, merged as well!", merge commit
`2797b99`). `docs/locks/tap-product.md` is completed and pinned as version 1 on D-090: six files (the document, the
specification, the four layout files). Locked families now: the tile collection, the tile product sheet, the taps
category, the tap collection, the tap product. The paragraph below is the state at the build, kept as written.

Updated 2026-12-15 at 01:10 Athens time, on the branch `tap-product-build`: **the tap product page is built, steps 2
to 6, in draft pull request #33, for the owner** (D-073, D-074 to D-089). An independent check of the build found
faults a customer would see; they are fixed (D-085 to D-089): one choice per product in a request, the generated line
ending with a line break, chips that name the product, the title's second line only where siblings establish an
arrangement (6 products, where 121 had a stray feature), visible names for finishes without a swatch, neutral and
corrected labels, `?fin[]=` refused with the notice, and a safer `finish-photos` script. GPT's design, merged by the owner as #32, now
draws all 256 tap products in both languages from their records: the photograph that follows the chosen finish (its
own photograph, else the product's own picture, else the placeholder, never another finish's), the projection with
its siblings, the eleven finishes with their references, the comparison, the parts, the specifications and flow table,
the files with a multi-file request, the variations, the collection's room and the request band. The owner's three
Greek terms are in the tap records and sidecars (180 strings, D-074). The finish collection rule is in the draft lock
`docs/locks/tap-product.md` and in `scraping/README.md`. The pilot's ten other finish photographs wait for his
computer (D-075). The pause of D-072 holds for every other family.

Updated 2026-12-14 at 21:45 Athens time, on the branch `pause-overview`: **a pause** (D-072). The owner stops after
this evening's work and looks at the whole site in a separate session, for an overview, before any new family starts.
This evening: the three designs of D-040 were built and locked, the tile product sheet (#23, lock #27, D-047), the
taps category (#25, lock #26, D-068) and the tap collection (#24, lock #28, D-058). Locked families now: the tile
collection, the tile product sheet, the taps category, the tap collection. He then decided: the digest learns a tap
model's designer and built-in part, Nostromo and Octo X are collected again (D-069); the tap product sheet is a family
of its own, `tap-product`, designed by GPT, Gemini and Claude on separate branches (D-069, D-070); every category has
its own category, collection and product pages (D-071), designed anew except sanitary's information, and what to
collect is defined for each category before its design (D-072). The next session starts here.

## Sections moved on 2026-12-18

As they stood in `docs/STATE.md` on 2026-12-17, one heading level down.

### Done

- **The sanitary collection page** (D-109), on `sanitary-collection-build`: the family's mapping and its PHP tests, the
  shared listing system's `collection` page type and `grouped` facets, the theme's route, model, head, structured
  data, enquiry names, view, card, sheet and script, the specification, the draft lock with the sanitary rules learned
  on Cielo, the WordPress suite; Itaca's 16 finish photographs corrected by their captions.
- **The sanitary category's round samples** (D-108), on `sanitary-category-finishes`: #51's two lines in the family's
  sheet, the specification's "Finish samples", the lock's document, the lock pinned at version 3; the preview imports
  the four sanitary collections; `node_modules` untracked.
- **The sanitary category page's lock** (D-102), on `sanitary-category-lock`: completed on the form and pinned at
  version 1.
- **The sanitary category page's build and its data** (D-100, D-101), pull request #41, merged by the owner on
  15 December 2026 at 22:49 Athens time, merge commit `426983c`: the four template
  files, one line in `functions.php`; schema version 3 (`kind`, `mounting`, `subs` on a product; plugin 0.5.0), the
  content check of `subs`, the digest's `classification`, their tests; the 51 records and three sidecars backfilled;
  the taxonomy's Toilets and Bidets; Itaca's finish headings in `group`; the specification
  `docs/design/pages/SANITARY_CATEGORY.md`, the draft lock, the plan's row, the locks' README.

- The repository, with `CLAUDE.md`, this file and `docs/DECISIONS.md`. Pull requests #1 to #5, #7 and #8 are merged.
- The owner's theme, "design pilots v10", in `web/wp-content/themes/afoideli/` (D-016), his design documents in
  `docs/design/`, and the steps for each page in `docs/page-workflow.md`.
- Who designs and who builds (D-018, D-019). All work happens in this repository. `AGENTS.md` is the designer
  models' rules file and `CLAUDE.md` is Claude's. Step 1 of `docs/page-workflow.md` is now a designer's proposal in
  `docs/design/proposals/`, in a pull request of its own, and the `Design pull request` check keeps that pull
  request to its proposal.
- The stand, `npm run preview` (D-020): the theme's pack pages and the proposals in a browser without WordPress,
  and `--save`, which starts a proposal from a page as it stands.
- The search rules in the design method (D-025). `AGENTS.md` tells a designer what a page must give a search engine
  or an answer engine, and a proposal's notes have a part for it, "Search and answers". `docs/page-workflow.md`
  carries that part to the specification, the template and the lock. `CLAUDE.md` does not call a template done
  before its title, description and structured data are built and checked with it (D-024).
- The tile collection page's design: GPT's proposal, pull request #10, merged by the owner (D-027).
- The tile collection page's build, steps 2 to 6: pull request #12, merged by the owner on 13 December 2026 at 21:06
  Athens time, merge commit `1fc9af4` (D-037). He wrote "Ok i merged the last pull request" and answered none of the
  points #12 left to him in words: his merge approved them as built, and each stays his to change.
- The tile collection page's lock (step 7), on the branch `tile-collection-lock`: D-037; `docs/locks/tile-collection.md`
  completed on the form; the data file's `fields` and `collect` matched to the template and the document; the
  specification's status brought up to date, and three of its lines corrected to what was built (the showrooms block
  under the technical section, `intro` not used by the description, the theme's own stage for indexing);
  `docs/locks/README.md` gained its table of locks by category. Pinned as
  version 1 on D-037: six files (the document, the specification, the four layout files).
- The tile collection page's lock is merged: pull request #14, by the owner on 13 December 2026 at 23:25 Athens time,
  merge commit `7f176fc`. Pull request #13, which held the same step, was closed without being merged.
- The tile's picture follows the selection (D-038), on `tile-collection-picture`, pull request #15, merged by the
  owner on 14 December 2026 at 01:26 Athens time, merge commit `989a72a`. The tile picture,
  the proposal's material picture, now shows below 761 px too, between the palette and the chosen colour's heading,
  and changes with base colour and texture as it did on wide screens. It also follows the surface of the chosen
  article where the record holds a picture of that colour in that surface that is not the colour's swatch
  (`material`, read for the first time): today on Sant'Agostino Lunaris, Kronos Le Reverse, Nativa and Pierre Vive.
  «Λεπτομέρεια» is gone, the picture being its own link at every width. While a picture loads its frame shows its
  ground. The saved list carries the picture shown. Changed: the four files of the template, the specification, the
  lock's document and its data file (`material.*.*.src`, `sidecar:optionImages[].surfaces[]`), `blueprint.json` and
  `docs/runbook.md` (the preview also imports Lunaris). The schema, the records and the plugin did not change. The
  lock is pinned as version 2 on D-038.
- The tile collection's build, steps 2 to 4, on `tile-collection-build`. The specification
  `docs/design/pages/TILE_COLLECTION.md`, rewritten from the proposal: sections, record paths, conditions, phone layout, the selection as rules with the acceptance case, query parameters, headings,
  labels, alt texts, a survey of the 148 tile collections, the field map, "Search and publication", and the steps to
  add SensiTerre's 49 photographs on the owner's computer. The lock's first draft, `docs/locks/tile-collection.md` and `.json`,
  with the fields and collect paths and no template files yet. Schema version 2 (D-028, D-029): `media.gallery`,
  `colours[].base`, `colours[].texture`, and a picture's `shown[]` rows with an optional `code` and an optional `role`,
  in the record schema, the digest's sidecar schema, the digest, the content check and their tests; the plugin 0.3.0
  reads version 2. SensiTerre's record has its six base colours and four textures, and its card and hero name the
  articles Florim lists for them (781531, and 781828 of Modulo listello), so the page opens on 781531; its gallery is
  still its two photographs.
- The tile collection's template, first part (step 5), on `tile-collection-build`. Every collection whose record has
  `category: tiles` is drawn from its record at `/collections/<slug>/` and `/en/collections/<slug>/`, for the pilot
  instead of the pack and for the other 147 instead of a plain post (D-030). Files: `inc/tile-collection.php` (the
  route, the model, the head and structured data), `views/tile-collection.php` (the page's main element, the
  proposal's markup), `assets/css/tile-collection.css` (the proposal's sheet and a few build rules),
  `views/enquiry-band.php` (the request band as a part of the theme, which it was not before); small changes to
  `inc/router.php` (asks the template before the pack), `inc/head.php` (robots by the record, JSON-LD; D-031) and
  `functions.php`. The page record it builds has the pack's shape, so the head, styles, scripts, data blocks and the
  form posted without scripts keep one road. The three files are listed in the lock.
- The tile collection's template, second part, on `tile-collection-build`. `assets/js/tile-collection.js` (D-032): the
  room photographs (count, arrows, caption, viewer), base colour and texture or colour, the one-colour view and the
  comparison with its size filter, the selection line, the notice, Reset, the selection in the address and the
  language links, the saved list, and the requests handed to the band. It works on every tile collection, from what the
  server sends. The band answers a tile collection's page from its record (D-033, in `inc/tile-collection.php` and
  `inc/enquiry/site.php`): a request about the page, a chosen article, a question or a file now sends from all 148,
  where before only the pages of the 13 of the pack could. The selection's address uses the site's short keys, `col`,
  `sur`, `cod`, `siz`, `thk`, `doc` (D-036).
  The script is listed in the lock.
- The preview link of a pull request builds a site with records (D-034): `blueprint.json` imports the pilot and four
  test collections, the workflow adds the collections a pull request changes (at most five) and puts the branch into
  every reference to this repository.
- The debug log's "translation loaded too early" notice is gone: the plugin gave Polylang its post types with their
  labels before `init` (D-035).
- **The tap collection page's build, steps 2 to 6**, on `tap-collection-build`, pull request #24 (D-050 to D-057),
  merged by the owner on 14 December 2026 at 21:09 Athens time, merge commit `3efedc3` (below). Every
  collection whose record has `category: taps` (six: Fantini Nostromo, the pilot, Fima Slide, Fima Snap, Treemme
  Aurelia, Zucchetti Octo X, Zucchetti Veloce) is drawn from its record and its products' records at
  `/collections/<slug>/` and `/en/collections/<slug>/`: for the pilot instead of the pack, for the other five instead of
  a plain post. Files: `inc/tap-collection.php` (the route, the model, the structured data, the request band's answers),
  `views/tap-collection.php` (the proposal's markup), `assets/css/tap-collection.css` (the proposal's sheet and five
  build rules, D-055), `assets/js/tap-collection.js` (the port of the proposal's script). It calls the tile collection's
  helpers (trail, head, band island, file key) and does not change the locked `inc/tile-collection.php`. Shared files:
  `inc/router.php` (asks the second family; builds a hit's page with the function the hit names), `inc/enquiry/site.php`
  (asks the family's resolver after the tile collection's, D-054), `functions.php` (loads the file), `blueprint.json`
  (imports `fantini-nostromo` and `treemme-aurelia`, D-057) and `docs/runbook.md` (says so). The specification
  `docs/design/pages/TAP_COLLECTION.md` and the draft lock `docs/locks/tap-collection.md` and `.json` are written. The
  schema, the records and the plugin did not change.
- A preview link on every pull request (`.github/workflows/preview.yml`, pull request #5).
- The catalogue moved from `afoideli-web` without edits: 22 brands, 180 collections, 1,043 products, 2 showrooms.
- The pipeline moved with its tests: digest, content check, picture list, picture download.
- The picture upload came too (D-026): `npm run media:upload` and `upload-images.bat`, with their four test files,
  so that a collection with new pictures can send them to the Vercel store until the site has a server.
- `schema/`: the JSON Schema of each record type, exported from the code, with a version the plugin checks.
- The plugin `afoideli-core` 0.3.0 (schema version 2), 8 files: post types and taxonomies, the records table, the Polylang glue, the
  importer, the redirects, the verifier, and the commands `wp afd setup`, `import`, `status`, `verify`, `retire`.
- `.github/workflows/check.yml`, `.github/workflows/deploy.yml` and `.ddev/config.yaml`.
- The rules of the earlier build, carried into `docs/rules/`.
- The lock rule (D-017): a finished page family is locked. The folder `docs/locks/` with what a lock is
  (`README.md`) and the form for one family (`TEMPLATE.md`); `npm run locks:check`, which `npm run check` now runs;
  and `npm run locks:pin`, which locks a family or records a change the owner decided. The seventh step of
  `docs/page-workflow.md` is the lock. The tile collection page is the first family locked (D-037).
- The taps category page's build, steps 2 to 6: pull request #25, "Taps category page: built from GPT's design",
  branch `tap-category-build`, merged by the owner on 14 December 2026 at 20:04 Athens time, merge commit `21e4a70`
  (D-060 to D-067). He wrote no comment and no review on it, and answered none of its "What you still decide" in
  words: his merge approved them as built, and each stays his to change (D-068).
- The taps category page's lock (step 7), on the branch `tap-category-lock`: D-068; `docs/locks/tap-category.md`
  completed on the form, its three parts written in words because the data file keeps `records: null` (D-062), the
  search lines marked verified where the build checked them; the specification's status brought up to date;
  `docs/locks/README.md`'s table of locks gained `taps`. Pinned as version 1 on D-068: six files (the document, the
  specification, the four layout files). The lock check's code is not changed.
- The taps category's lock is merged: pull request #26, by the owner on 14 December 2026 at 20:31 Athens time, merge
  commit `5b83f87`.
- The tile product sheet's build, steps 2 to 6: pull request #23, "Product sheet: built from GPT's design for tile
  products", branch `product-sheet-build`, merged by the owner on 14 December 2026 at 20:37 Athens time, merge commit
  `522bf20` (D-041 to D-046). His words at 20:38: "23 merged". He wrote no comment and no review on it, and answered
  none of its "What you still decide" in words: his merge approved them as built, and each stays his to change (D-047).
- The tile product sheet's lock (step 7), on the branch `product-sheet-lock`: D-047; `docs/locks/product-sheet.md`
  completed on the form, all three parts, the search lines marked verified where #23's build checked them, the one
  slot (the pilot, D-046) named with its decision. The data file's `collect` gained the decor road
  (`collection.decors[]`, `decorProducts`), by which about 509 of the 551 tile products and the pilot are collected,
  and the sidecar paths of the products road (`products.items`, `products.finishGroups`, `enquiry`); its `fields` and
  `publish.requires` were already the template's and are unchanged. The specification's status brought up to date;
  `docs/locks/README.md`'s table of locks gained the product sheet under `tiles`. Pinned as version 1 on D-047: six
  files (the document, the specification, the four layout files).
- The tile product sheet's lock is merged: pull request #27, by the owner on 14 December 2026 at 20:58 Athens time,
  merge commit `c9d29c3` ("27 merged").
- The tap collection's build merged: pull request #24, "Tap collection page: built from GPT's design for every tap
  collection", branch `tap-collection-build`, by the owner on 14 December 2026 at 21:09 Athens time, merge commit
  `3efedc3` (D-050 to D-057). Before the merge the orchestrating session brought it up to `main` twice and moved it
  onto the router's filter `afoideli_family_route` (D-050). His words: "merged". He wrote no comment and no review on
  it, and answered none of its "Questions for you" in words: his merge approved them as built, and each stays his to
  change (D-058).
- The tap collection's lock (step 7), on the branch `tap-collection-lock`: D-058; `docs/locks/tap-collection.md`
  completed on the form, all three parts, with a second table for the models (what to collect for a tap product as
  this page shows it, until the tap product sheet has a lock), the search lines marked verified where #24's build
  checked them. The data file's `collect` corrected: the collection's finishes (`collection.finishes[]`, `options`,
  `printedFinishes`, `optionImages`, `optionNames`), the products road (`products[]`, `products.uses`, `.typeLines`,
  `.specs`, `.items`) and the spec fields `taps.mounting`, `.spoutProjection`, `.waste`, in place of the tile
  collection's `collection.colours[]`; its `fields` and `publish.requires` were already the template's and are
  unchanged. The specification's status brought up to date; `docs/locks/README.md`'s table of locks gained the tap
  collection under `taps`. Pinned as version 1 on D-058: six files (the document, the specification, the four layout
  files).
- Two faults found and fixed. English addresses answered 404 after `wp afd setup` (D-011), found by requesting pages
  over HTTP. The Greek and English terms of brands and filter values were not linked (D-014), found by
  `wp afd verify` on its first run.

- The coverage report (D-091), on `coverage-report`, draft pull request #35: `npm run coverage`, its views, the
  first written report in `docs/coverage/`, the step after every collection in `scraping/README.md` and
  `docs/runbook.md`, a paragraph in `docs/locks/README.md`, one line in `CLAUDE.md`'s Commands. The lock walker
  (`scripts/lib/locks/paths.ts`) gained `isStatePath` and `holdsSteps`; `.gitignore` ignores only the root's
  `/coverage/`, no longer `docs/coverage/`.

- The categories plan, pull request #36, and GPT's design of the tiles category page, pull request #37, merged by
  the owner on 15 December 2026 (#37 at 16:46, merge commit `461b05b`).
- The tiles category page's build (D-093 to D-098), on `tile-category-build`, pull request #38: `inc/tile-category.php`,
  `views/tile-category.php`, `assets/css/tile-category.css` (the proposal's sheet but for its review dialog),
  `assets/js/tile-category.js` (the proposal's script on the template's markup), one line in `functions.php`; the
  taxonomy's `short` for a sub-category (schema, `content/taxonomy/categories.json`, the importer's `_afd_short`,
  plugin 0.4.0) and the tiles' looks in the proposal's order; four tile collections more in `blueprint.json` and the
  runbook; the specification `docs/design/pages/TILE_CATEGORY.md`; the draft lock `docs/locks/tile-category.json` and
  its document; `docs/architecture.md` and the plan's status. Merged by the owner on 15 December 2026 at 20:22, merge
  commit `7f2347b`.
- The tiles category's lock (D-099), pull request #39: `docs/locks/tile-category.md` completed on the form
  `docs/locks/TEMPLATE.md` and pinned at version 1; the specification's status, the plan's status "locked",
  `docs/locks/README.md`'s row for `tiles`, `docs/architecture.md`.

### Checked, and how

| Check | Result |
| --- | --- |
| The sanitary category's round samples (D-108), on `sanitary-category-finishes`, 16 December 2026: a local WordPress 7.2, MariaDB 10.11, Polylang free, `WP_ENVIRONMENT_TYPE` staging, all 1,247 records (1,247 created, 0 failed; a second import 0 created, 0 updated; `wp afd verify` passes with its one warning), Chrome 158 without a window | `npm run check`: 1,252 records, 7 locks with no problems, 99 test files and 1,482 tests, 47 PHP tests pass. `npm run test:wp -- --only=sanitary-category`: 90 checks pass on `main` and on the branch. The theme's sheet is the proposal's sheet but for its note (compared by `diff`). Every `.tone` drawn at 390 and 1440 px in both languages has `border-radius: 50%` and `scale(1.05)`: the opening state, the Finish group open, Agave chosen, a finish chart; no script error. ITVSK's chart in English at 390 px beside the proposal's screenshot `itaca-en.jpg`: the same samples, names and headings. `/categories/sanitary/` 95,564 bytes (11,985 gzip), 26 queries, none reading a record, as on `main`; the sheet 13,234 → 13,274 bytes. The 109 sample files the sanitary records name, fetched and measured: each a disc reaching the edges of a square with white corners |
| The sanitary category's build (D-100, D-101), on `sanitary-category-build`, 15 December 2026: a test site (WordPress 7.2, SQLite, Polylang free, `WP_ENVIRONMENT_TYPE` staging, all records: 1,247 created, 0 failed; a second import 0 created, 0 updated; `wp afd verify` passes with its one warning), Chromium 1243 without a window | `npm run check`: 1,252 records, 7 locks with no problems (`sanitary-category` a draft), 98 test files and 1,467 tests pass. `php -l` on the four new or changed theme files and the plugin: no errors. The PHP log: nothing from the new code |
| Every page of the family, both languages | `/categories/sanitary/` 4 and 51, Toilets 3 and 12, Bidets 3 and 5, Washbasins 4 and 26, all 200 from the template; Bathtubs 200 with the empty state; `/categories/sanitary/nope/` Not found |
| Beside the proposal (`npm run preview`), Greek at 1440 and 390 px | All: 1,933 px tall on both sides at 1440 px; 2,210 against 2,177 at 390 px. Toilets: 2,920 against 2,954 at 1440 px (no sample line). The 4 collections in the proposal's order; the 51 products the same set, in its order but for Teseo 75 and 140 (D-101, point 3); Toilets' 12 and Bidets' 5 in its order. Type: 32 Greek and 35 English lines, the proposal's; Finish 51 choices, the proposal's names; Kind 6, Mounting 8 (the proposal's 6 and the records' two more) |
| Interaction, scripted, Greek at 1440 and 390 px, and English | 37 checks, none failed: the proposal's tour (Itaca's 18 products, Agave 14, «Κρεμαστή λεκάνη, rimless» 1, ITVSK); the finish note; three chips and Clear all; Kind WC 12 of 3 collections, with wall-hung 8; code search, Enter closes More filters; the finish chart's dialog with 21 finishes and its links, Escape closes; − columns announced; 55 save buttons; Washbasins opens on Products, Undercounter 2; the English Bathtubs sentence; no script error |
| Without script, the HTML as sent | All: 55 cards visible, 51 finish disclosures; Toilets in English: 15 and 12. One `h1`; title, description, canonical, `hreflang` el, en, x-default; `noindex, nofollow` in meta and `X-Robots-Tag` (staging); the JSON-LD parses: `CollectionPage` with 4 collections on All, 3 on Toilets, none on Bathtubs, and the trail; one picture loaded at once; every picture with alt |
| The tiles category's lock (D-099), on `tile-category-lock`, 15 December 2026 | `npm run locks:pin -- tile-category --decision=D-099 --note="first lock"`: version 1, six files pinned (the lock's document, the specification, the four theme files). `npm run check`: 1,252 records, 6 locks with no problems and none a draft, 98 test files and 1,465 tests pass. No page changed: no template, record or plugin file is in the pull request |
| The tiles category's build (D-093 to D-098), on `tile-category-build`, 15 December 2026: a test site (WordPress 7.2, SQLite, Polylang free, `WP_ENVIRONMENT_TYPE` staging, all records: 1,247 created, 0 failed; after the importer's change 0 created, 0 updated, twice; `wp afd verify` passes with its one warning), Chrome 158 without a window | `npm run check`: 6 locks, no problems (`tile-category` a draft); 98 test files, 1,465 tests pass. `php -l` on the 56 PHP files of the theme and the plugin: no errors. `npm run schemas:export` changes nothing (the taxonomy's schema is not exported). The PHP log: nothing from the new code |
| Every page of the family, both languages | `/categories/tiles/` and the eleven looks answer 200 from the template, with the notes' counts: All 148 and 551, Stone 34 and 152, Marble 13 and 73, Terracotta 4 and 17, Wood 5 and 23, Concrete 13 and 87, Metal 4 and 15, Terrazzo 2 and 4, Decorative 4 and 15, Patterned 1 and 7, Artistic 2 and 4, Bricklane 1 and none (no Products tab). Wallpaper, and a look that does not exist, answer Not found in both languages |
| Widths, with script | 70 loads (All at 13 widths from 320 to 1920 px, every look at 390 and 1440 px, both languages): ready, no console error, no sideways scroll; two, three, four and five columns at the notes' widths; the look line's chevron only where the names do not fit |
| Interaction, scripted, Greek at 1440 and 390 px | 35 checks, none failed: ten collections in five columns and «10 από 148»; 699 save buttons; more collections, focus on the eleventh; − to six columns announced «Στήλες: 6» and kept in `sessionStorage`, bounds 7 and 2 disabled; arrow key to Products, 15 shown; the colour shortcut opens the sheet at Colour; a colour's search; Mattone (Συλλογές 2 · Προϊόντα 12); Onda 5 shows `787177-02-onda-5-mattone.webp`, links `?cod=787177`, alt «Onda 5 · Mattone · Matte Silk»; Escape closes; Florim and Mattone (1 · 9); removing a chip; Clear all back to 551 and Onda 5's own link; the empty line and its button to Products; saving keeps the site path; on a phone the chevron with Όλα, Πέτρα, Μάρμαρο, Terracotta, two columns and eight collections, one «Φίλτρα» button, Escape folds the looks, + to one column, − to three, the choice kept on the Stone page |
| Without script, the HTML as sent | One `h1`; `h2` Συλλογές, Προϊόντα, Φίλτρα, the band's; 148 collection and 551 product cards and links on All; 678 `img`, each with `width`, `height` and alt, one not lazy and preloaded with high priority; title, description, canonical, `hreflang` el, en, x-default, `noindex, nofollow` in meta and `X-Robots-Tag`, Open Graph with the first card; the JSON-LD parses, its `ItemList` (148 on All, 4 on Terracotta, 1 on Bricklane) names only collections linked on the page, its trail is the page's, and nothing sold. Checked on All, Terracotta in English and Bricklane in both languages |
| The proposal's screenshots against the build, beside the stand (`npm run preview`) | 1440 px, Greek, All: 2,260 px tall on both sides; Terracotta 1,813 on both; Terracotta's products 2,042 against 2,060; 390 px, Greek, All: 2,617 against 2,571; the phone in English 2,769 against 2,723; the filters 1,856 against 1,810; the filtered state 2,677 against 2,631. Script off, Terracotta at 1440 px: 3,473 against 3,495. The differences are listed under "The tiles category's differences from the proposal" |
| The cards against the proposal's, decoded from both pages, both languages | Every card's filter evidence is the proposal's in effect on 698 of 699 cards: the proposal's Greek collection cards also carry, for each surface, a group with no size and no colour, which matches nothing the full groups do not; the one difference is Parentesi's surface (D-094). The product lines are the proposal's on 550 of 551 (Mutina's Figure adds its nominal size); the collections' facts on all 148 |
| A second test site with only the preview's records (`blueprint.json`'s steps, 0 failed) | Ten tile collections, 40 products: the look line of the five looks they fill; Stone with no maker list (one maker), Concrete with only sizes; Wood and Metal Not found in both languages |
| Other pages with the build | Fourteen pages (home, taps, sanitary, two collections, a product, a brand, search, Not found; both languages where they have them) are the same bytes with `main`'s code and with this branch's, and the same with `main`'s taxonomy imported and with this branch's |
| The coverage report (D-091), on `coverage-report`, 15 December 2026, after the orchestrator's review | `npm run check` passes: 98 test files, 1,465 tests, 15 of them the report's (a required field missing, an optional one, per-item counting with an empty list, a map's items, states and notes not measured, a category without a lock, a mixed list counted per kind, a field no item of a kind holds named once and kept in `--json`, `--since` on a split count, `--since` with a filled gap, a new gap and an added record in a real git repository, a removed record, the written files: summary, category index, maker file, stamp, stale files and folders removed, a hand-written file kept, a heavy maker split by collection, long lists collapsed). `npm run locks:check`: 5 locks, no problems, no pinned file changed. `tsc --noEmit`: no error in the new or changed files. Against an independent count in Python over `content/`: 256 tap products, 244 with finishes; 3,111 finish items = 2,687 finishes + 424 articles sold separately; the report prints `finishes[not separate].image` 2,157 of 2,687 lacking (530 hold one), `finishes[not separate].swatch` 783 of 2,687 lacking (1,904 hold one), and `finishes[separate].image` and `finishes[not separate].group` as held by no item of their kind; the pilot `fantini-nostromo-5002e013b-4400m111a` reads `finishes[not separate].image: 1 of 11 hold it`. 74 files written, the largest 43.5 KB (Florim's tiles, its products in 61 collection files) |
| The review's fixes (D-085 to D-089), on `tap-product-build`, 15 December 2026, same test site | `npm run check`: 1,252 records no problems, 5 locks no problems, 97 test files and 1,448 tests pass. `php -l` on the 54 PHP files: no errors. Without script, 512 pages: no problem. With script, 1,024 loads at 390 and 1440 px: no console error, no sideways scroll, 2,687 finishes clicked, none wrong. The pilot: 77 checks × 4 runs, none failed. The review's points, scripted (36 checks, none failed, Greek and English): the page chip names the product; «Πληροφορίες» attaches Chrome, then gold replaces it (one finish chip, one generated line, in the specification's form), copper replaces gold with the typed «Please call me» kept on its own line, the same request again changes nothing, a file request keeps one chip; the generated line ends with a line break; `?fin[]=chrome`, `?fin%5B%5D=chrome`, an unknown and a repeated `fin` give the notice from the server and the script; the notice reads «Εμφανίζεται το φινίρισμα Ανοξείδωτος χάλυβας.»; the title's second line on the pilot, a rosettes product, a spout and a Fima product; Fima's six finishes show their names, no sideways scroll; the pilot's swatched palette unchanged. A chip of another product stays when this product's finish changes. The h1's second line: 6 products with an arrangement, against 121 before. The 146 pages of other families: the same bytes as before the fixes |
| The tap product page's build (D-074 to D-084), on `tap-product-build`, 15 December 2026: a test site of its own (WordPress 7.2, SQLite, Polylang 3.9.3 free, `WP_ENVIRONMENT_TYPE` staging, all records: 1,247 created, 0 failed; after the terms, 104 updated, then 0 created, 0 updated; `wp afd verify` passes with its one warning), Chrome 158 without a window | `npm run check`: 1,252 records no problems; 5 locks no problems (`tap-product` a draft); 97 test files, 1,445 tests pass. `php -l` on the 54 PHP files of the theme and the plugin: no errors. `node scripts/tap-greek-terms.ts --check`: nothing would change |
| All 256 tap products, both languages, without script | 512 pages answer 200 from the template: one `h1` each; every finish's name and reference of the record in the HTML; every `img` with `width`, `height` and alt; canonical without a query; `hreflang` el, en, x-default; `noindex, nofollow` in meta and `X-Robots-Tag`; one JSON-LD block that parses and names no offer, price, availability, rating, GTIN, SKU or `ProductGroup` |
| All 256 tap products, both languages, 390 and 1440 px, with script, pictures held back | 1,024 page loads: no console error, no sideways scroll, the script's opening finish equal to the server's; on the 256 Greek pages at 390 px all 2,687 finishes clicked, each giving its own photograph, else the product's own picture, else the placeholder, the caption only under its own photograph, its reference, and `?fin=` |
| The pilot, scripted, Greek and English at 390 and 1440 px | 77 checks in each of the four runs, none failed: each of the eleven finishes (picture or placeholder, alt, caption, name, reference, address, the other language's link, the sibling link); the saved item; «Ζητήστε πληροφορίες» (chip and message line with 50 P6 E013B + 4400M111A, once; repeated adds nothing); two files (count (2), two lines); the comparison (opening pair, the opposing value disabled, Escape applies nothing and returns focus, reopening keeps the second, «Επιλογή» applies gold); the viewer (opens, Escape, focus back); `?fin=matt-copper-pvd`, `?fin=nope`, `fin` twice; the arrow keys through the finishes; the server's language links keep `?fin=` |
| Requests, mail recorded by a test-only must-use plugin, not sent | Sent and named from the records: the pilot in Matt British Gold PVD with two files (Greek), in Matt Copper PVD with two files (English), Treemme Aurelia's product with its files. The resolver refuses an unknown finish, `fin` twice and `?doc=` on a product; a tile product's article is named as before |
| Other pages with the build | 146 pages (the six tap collections, the taps category, 13 tile collections, 31 tile products, 20 products of other categories, the homes, a brand, each in both languages) are the same bytes as with `main`'s theme on the same records but for the files' `?ver=` (the two checkouts' file times) |
| The pilot beside the proposal (`npm run preview`), 390 and 1440 px, Greek and English | The same sections, frames and sizes: at 1440 px the photograph 702 × 582 px on both sides (Greek: the proposal's 614 px tall, its type line on two lines), the panel 594 px wide, the palette 76 px; the build's pages 3,317 / 3,331 px tall against 3,260 / 3,243 (Greek / English), the specifications taller. At 390 px: 4,398 / 4,350 against 4,256 / 4,206. The differences are listed under "The tap product's differences from the proposal" |
| `npm run locks:pin` on the tap collection, on `tap-collection-lock`, 14 December 2026 | `locks:pin: tap-collection is locked (version 1, D-058, 2026-12-14): 6 files pinned in docs/locks/tap-collection.json` |
| `npm run check` after that pin | `content:check: 1252 files, no problems (stage: review)`; `locks:check: product-sheet is locked (version 1, D-047): 6 files pinned`; `locks:check: tap-category is locked (version 1, D-068): 6 files pinned`; `locks:check: tap-collection is locked (version 1, D-058): 6 files pinned`; `locks:check: tile-collection is locked (version 2, D-038): 6 files pinned`; `locks:check: 4 lock(s), no problems`; `Test Files  95 passed (95)`, `Tests  1440 passed (1440)`. The six tap collections all hold the lock's `publish.requires`, read by a script; none is published. The digest was tried on the four digested tap collections and stopped before writing anything: Slide, Snap and Veloce at their first picture, Aurelia at its catalogue's extracted text, neither of which is in the repository |
| `npm run locks:pin` on the tile product sheet, on `product-sheet-lock`, 14 December 2026 | `locks:pin: product-sheet is locked (version 1, D-047, 2026-12-14): 6 files pinned in docs/locks/product-sheet.json` |
| `npm run check` after that pin | `content:check: 1252 files, no problems (stage: review)`; `locks:check: product-sheet is locked (version 1, D-047): 6 files pinned`; `locks:check: tap-category is locked (version 1, D-068): 6 files pinned`; `locks:check: tile-collection is locked (version 2, D-038): 6 files pinned`; `locks:check: 3 lock(s), no problems`; `Test Files  95 passed (95)`, `Tests  1440 passed (1440)`. The 551 tile products all hold the lock's `publish.requires`, read by a script; none is published |
| `npm run locks:pin` on the taps category, on `tap-category-lock`, 14 December 2026 | `locks:pin: tap-category is locked (version 1, D-068, 2026-12-14): 6 files pinned in docs/locks/tap-category.json` |
| `npm run check` after that pin | `content:check: 1252 files, no problems (stage: review)`; `locks:check: tap-category is locked (version 1, D-068): 6 files pinned`; `locks:check: tile-collection is locked (version 2, D-038): 6 files pinned`; `locks:check: 2 lock(s), no problems`; `Test Files  95 passed (95)`, `Tests  1440 passed (1440)` |
| The taps category's build (D-060 to D-067), on `tap-category-build`, 14 December 2026 | `npm run check`: `content:check: 1252 files, no problems`; `locks:check: tap-category is a draft`, `2 lock(s), no problems`; 95 test files, 1,440 tests pass. `php -l` on the 48 PHP files: no errors. A test site (WordPress 7.2, SQLite, free Polylang, labelled staging) with the six tap collections, their 225 products, the 31 tap products of no collection, the brands and showrooms imported, 0 failed. Both addresses answer 200 from the template, with `noindex, nofollow` in meta and `X-Robots-Tag`; `?x=1` without a slash 301 to the slash, query kept; `/categories/tiles/` still the pack's. Without script: one `h1`, 6 collection and 256 product links, 266 `img` all with `width`, `height` and alt, only the first not lazy, the JSON-LD parses (`CollectionPage` with an `ItemList` of the 6, `BreadcrumbList`). In Chrome without a window, at 390 and 1440 px in Greek and English, beside the proposal through `npm run preview`: the differences listed in the pull request; no console error. Scripted: the tabs, «Περισσότερα προϊόντα» (24 of 256), the four uses (basin 104, bidet 9), maker, collection, the text field («5002e804f», «50 02 E804F», «Μαύρο ματ», «R96545», no match), Escape, arrows on the tabs, a save. A second test database with Treemme Aurelia alone, as the record that holds little: Greek and English, head and outline as the specification says |
| The product sheet for tile products (D-041 to D-046), on `product-sheet-build`, 14 December 2026: a test site of its own (WordPress 7.2, SQLite, Polylang 3.9.3, `WP_ENVIRONMENT_TYPE` staging, all records imported: 1,247 created, 0 failed), Chrome without a window | All 551 tile products in both languages over HTTP without script: 1,102 pages answer 200 from the template, one `h1` each, every finish's name and all 5,998 codes in the HTML, canonical without a query, `hreflang` el, en and x-default, a description, `noindex, nofollow` in meta and `X-Robots-Tag`, one JSON-LD block that parses and names no offer, price, availability, rating or GTIN, every `img` with an `alt`. 400 products of other categories: not the template, the page they had. With script, on all 1,102 pages at 390 px (pictures held back): no console error, no sideways scroll, the script's chosen finish equal to the server's, and on the Greek pages every finish clicked. The pilot at 390 px in Greek and 1440 px in English, 24 scripted checks each, none failed: Mattone changes the picture, its alt, the readout, the address (`?cod=781829`), the other language's link, the saved list and the copied line; the request's chip carries 781829 once; the viewer opens, the arrow steps to Amaranto, Escape closes it and returns focus; the room's link returns to Rosato; `?cod=999` and two `cod` show the notice on Rosato; `?cod=781831#enquiry` opens with the article in the band; the arrow keys move through the palette. A request with 781830 sent from the Greek and the English pilot, the mail (caught on the test site) naming «Florim Modulo listello · Amaranto · 30x30 · 9 mm · Ματ · 781830». The pilot beside the proposal at 390 and 1440 px in both languages and in the state Mattone: "The product sheet's differences from the proposal". The sparse records of the specification looked at, at 390 and 1440 px. `php -l` on the 48 PHP files of the theme and the plugin: no errors. `npm run check`: 1,252 records no problems; `product-sheet is a draft`, 2 locks no problems; 95 test files and 1,440 tests pass |
| `npm run locks:pin` on D-038, on `tile-collection-picture`, 14 December 2026 | `locks:pin: tile-collection is locked (version 2, D-038, 2026-12-14): 6 files pinned in docs/locks/tile-collection.json` |
| `npm run check` after that pin | `content:check: 1252 files, no problems (stage: review)`; `locks:check: tile-collection is locked (version 2, D-038): 6 files pinned`; `locks:check: 1 lock(s), no problems`; `Test Files  95 passed (95)`, `Tests  1440 passed (1440)`. `node scripts/export-schemas.ts --check` passes. `php -l` on the 46 PHP files: no errors (PHP 8.3.6) |
| D-038, by the session that built it (a test site: WordPress 7.2, SQLite, Polylang 3.9.3, labelled staging, all records; Chrome without a window) | `wp afd import`: 1,247 created, 0 failed; `wp afd verify` passes with its one warning. 97 scripted checks, none failed. SensiTerre at 390 and 1440 px, Greek and English: Sabbia Naturale, Grana, Rigatino, Cannettato, then Mattone (keeps Cannettato) and Cotone (its first texture), each its own swatch, painted, the link and the viewer's bar the same. Lunaris: White in Nat, Kry and Plissè, a change of colour keeping the surface; Le Reverse: all 12 pairs, the 4 that are the swatch with no surface in the alt. A selection's address fetched without script holds the surface's picture; five wrong or half addresses the first selection's. kronos-crush, kronos-talco, kronos-giant, mutina-din, kronos-block and florim-i-filati (34 colours clicked) at 390 px: no console error, no sideways overflow. The viewer and the keyboard; the comparison, Reset and the saved list (Lunaris White Kry's picture in the list). With the store's answer delayed 1.5 s the frame showed its ground in all 10 samples, never the tile chosen before; under reduced motion no fade; a failed picture the placeholder. Widths 320, 360, 390, 600, 760, 761 and 1050 px |
| D-038: the script's picture against the server's | On all 148 tile collections in both languages, after load with script, the picture's address, its link, its alt and the selection line equal the HTML's: 296 pages, 292 with a picture (kronos-crush and kronos-block have none), no console error |
| D-038: an independent sweep, by a separate session that did not see the build and did not read the theme's code | Two test sites side by side, the branch's theme and `main`'s, 592 requests, all 200. After the port and the files' `?ver=` are set aside: 284 of the 296 pages differ only by the removed «Λεπτομέρεια» link; 6 also gain `data-picture` (Le Reverse, Nativa, Pierre Vive); Lunaris's 2 also open on White Nat's own picture, «White · Nat», where they showed the swatch, «White»; kronos-block's 2 differ by space only; kronos-crush's 2 are the same bytes. The three rules worked out again from the records: 10,330 article buttons over the 296 pages, 376 with a picture of their own (Lunaris 36, Le Reverse 93, Pierre Vive 38, Nativa 21, in each language), no mismatch in an attribute, a picture, an alt or the viewer's bar. 35 selection addresses open on their article and its picture; 148 addresses with a wrong code are the plain page byte for byte. The title, every meta tag, the canonical address, the language links, the structured data (the same text, and it parses), the headings, the article codes and the count of pictures are the same on all 296; one `h1` on each; all 4,516 `img` have `width`, `height` and `alt`. The response headers of ten pages are the same |
| D-038: the session that ordered the work, with a script of its own in Chrome without a window | 109 checks, none failed. SensiTerre's six steps, the viewer, Escape and Reset at 390 × 844 px (Greek and English), 1440 × 900 px (Greek and English), 360 × 640 px and 760 × 1024 px; on the four phone sizes the picture stands after the palette and before the heading, as wide as the palette, at most half the screen tall, not pinned; at 1440 px beside the tables, pinned. Lunaris at 390 and 1440 px, with the comparison. A picture held back 1.5 s: 11 samples, none showing a picture under the new name. Without script: the picture above all four tables. Chrome's imitation of a touch phone (390 × 664 px, taps): Cannettato's picture, 354 × 332 px. The specification's acceptance case again, at 390 px in Greek and 1440 px in English, 22 checks, none failed: 781549, then Carbone gives 781494 with the notice; the address, the saved list (with Carbone Grana's picture) and the request carry it |
| D-038: the page beside the proposal, 390 and 1440 px, Greek and English, the opening state and Grana | At 1440 px the page, the range, the picture, the textures and the tables measure the same as the proposal's (4,810 px, 1,376 px, the picture 546 × 683 px). At 390 px two differences, 14 and 15 under "The template's differences from the proposal" |
| Pull request #15 on GitHub, at `f4f11a8` | The checks "Records and pipeline", "Plugin and theme", "Design pull request" and "Preview link" passed. The workflow's comment names six imported collections, Lunaris among them, and the branch in every reference |
| The preview link of pull request #15, opened in Chrome without a window at 390 × 844 px | SensiTerre from the branch in 61 seconds: the tile picture shows (354 × 363 px above Playground's own bar), no «Λεπτομέρεια», and Rigatino changes it to `781497.webp`. In the same preview `/collections/ceramica-sant-agostino-lunaris/` opens on White Nat's own picture and a code under Kry changes it to White Kry's. No script error. Not opened on a phone |
| Claude's product sheet proposal (D-039), pull request #18 at `c353b29` | In Chrome without a window, by the session that built the pages and, for the first four, again by the session that designed them: no script error on the six pages; 72 runs over twelve widths from 320 to 1920 px with no sideways scroll; with scripts off each page shows its `h1`, lead, facts and every option with its name and code; 273 values of the four product records looked for on the pages, none missing and no code a record does not hold; 18 choices agreeing in line, sample, view, address and the band's chip; the keyboard on the four Greek pages. `npm run check` with the proposal in place: 1252 records no problems, 95 test files and 1,440 tests pass. On GitHub the checks "Design pull request", "Records and pipeline", "Plugin and theme" and "Preview link" passed. Not checked: Safari, Firefox, a phone, a screen reader, forced colours, sending a request (the proposal's `NOTES.md`, part 9) |
| The tap collection's build (D-050 to D-057), on `tap-collection-build`, on a test site of its own (WordPress 7.2, SQLite, Polylang 3.9.3, labelled staging, all records; Chrome without a window) | `npm run check`: the records, the two locks (the tile collection's locked, the tap collection's draft) and the tests pass. `php -l` on the 48 PHP files of the plugin and the theme: no errors. `wp afd import`: 0 created, 0 updated, 0 failed; `wp afd verify` passes with its one warning. The plugin did not change |
| The tap collection page beside the proposal, 390 and 1440 px, Greek and English, script on | The same sections, sizes and words; at 1440 px the English pages are the same height and the Greek page is 20 px taller (one model's type on two lines); at 390 px the build is 39 px (Greek) and 18 px (English) taller. The differences are listed under "The tap collection's differences from the proposal". The proposal's review example (Matt British Gold PVD, basin mixers, wall, 20 cm) gives five models; the first one's details give 50 P6 E013B and 4400M111A, which reach the request's chip and message. 48 scripted checks in each language, none failed. For all 42 Nostromo models the type, mounting and projection equal those the proposal's page carries |
| The six tap collections, both languages, 390 and 1440 px, script on | No console error, no sideways overflow; the finder, a model's details and a finish choice work on each (Treemme Aurelia has no finish to choose). Keyboard: arrows through the finishes and the photographs; Enter opens a model's details, Escape closes them and focus returns |
| The six tap collections' HTML without script | 200 in both languages, one `h1`, the family's title, canonical to the own address, `el`, `en`, `x-default`, `noindex` in meta and `X-Robots-Tag`, one JSON-LD block that parses (`CollectionPage`, `BreadcrumbList`, `ItemList` with every model, nothing sold), every model's link, every finish code of the records (434, 715, 377, 0, 186, 1,080), every `img` with `width`, `height` and alt. A query does not move the canonical. Without the slash: 301. An unknown collection: 404. A form posted without script: 200 |
| Requests from the tap collection pages, mail recorded by a test-only plugin, not sent | Sent: a Nostromo model in a finish (Greek), a Nostromo file (English), Treemme Aurelia's page, a Fima Slide model in a finish, each named from the records (D-054). Refused: a finish a model lacks, an unknown finish, a key twice, a stray key, an unknown file. A tile collection's article and a tile product named as before |
| Other pages with the tap collection's build | The tile pilot in both languages and with a selection, kronos-crush, a pack collection, two products, the homes, the taps category and a brand: the same bytes as without the build |
| `npm run content:check` | 1,252 files, no problems |
| `npm test` | 86 files, 1,319 tests, all pass |
| `npm run locks:pin` on the tile collection, on `tile-collection-lock`, 13 December 2026 | `locks:pin: tile-collection is locked (version 1, D-037, 2026-12-13): 6 files pinned in docs/locks/tile-collection.json` |
| `npm run check` after the pin | `content:check: 1252 files, no problems (stage: review)`; `locks:check: tile-collection is locked (version 1, D-037): 6 files pinned`; `locks:check: 1 lock(s), no problems`; `Test Files  95 passed (95)`, `Tests  1440 passed (1440)` |
| An independent check of the merged pages, 13 December 2026 | A separate session that did not build the page, on a scratch WordPress 7.2 (SQLite, free Polylang 3.9.3) from `main` at `1fc9af4`, five collections imported (florim-sensiterre, kronos-crush, kronos-talco, kronos-giant, florim-i-filati), pages fetched with curl, so without script, in Greek and English. On all ten pages: 200, one `h1`, no heading level skipped; the family's title; the description, `og:description` and the JSON-LD description equal to `summary`; canonical the own address with its final slash and no query, also with a selection's query; `el`, `en` and `x-default`; `og:image` the hero; one JSON-LD block that parses, `CollectionPage` and `BreadcrumbList`, nothing sold; every `img` with `width`, `height` and `alt`, only the logo and the first room photograph not lazy; links to the brand, the category, the sub-category where there is one and every product (pilot 11 of 11, kronos-talco 6 of 6); every code once (pilot 120, florim-i-filati 102); `noindex, nofollow` in meta and `X-Robots-Tag` on staging; a right selection address opens on 781549, a wrong code gives the plain page byte for byte; 301 to the slash with the query kept; 404 for an unknown collection. Its findings are under "Known gaps" and open question 18 |
| The lock's paths against the template | Every path of `fields` is read by `inc/tile-collection.php` or `views/tile-collection.php`, and every record path these read is in `fields`, but the portraits' fields: the check cannot follow into `media.portraits`, so it is named whole. The script reads only the page's HTML. Read by hand, not by a test |
| The lock tests, `tests/scripts/locks/` | 3 files, 69 tests: every check on small fixture repositories, the path walker on the real record schemas and the digest's contracts, the pin, and the check on the repository as it stands |
| `node scripts/export-schemas.ts --check` | `schema/` is what the code exports |
| `php -l` on the plugin | 8 files, no errors (PHP 8.3.6) |
| The lock check and the pin on a copy of the repository | With a trial lock for the tile collection naming 37 real record fields and 18 real collect paths: a template that reads records and has no lock fails; the draft passes; the pin refuses until its decision is in `docs/DECISIONS.md`, then locks; a silent change to the template fails; a template that names a record fails; a published record with a `[PLACEHOLDER]` summary fails; two drafts fail. The copy was deleted |
| The check workflow on GitHub | Passed on pull requests #1 to #8 and on `main` after each merge; on `main` at `1fc9af4`, after #12's merge, it passed. The run after #7's merge was cancelled by the one after #5's, 13 seconds later, which holds both and passed |
| The preview workflow on GitHub | Ran on pull requests #5, #6 and #8 and wrote each its comment with the link. Nobody has reported opening a link it made |
| The browser preview of `main` | The owner opened it on 13 December 2026 and said: "Yes it opens nicely" |
| The template, on `tile-collection-build` (a test site: WordPress 7.2, SQLite, Polylang 3.9.3, labelled staging, all records) | `npm run check`: 1,252 records no problems, the draft lock no problems, 95 test files and 1,440 tests pass. `php -l` on every PHP file of the plugin and theme: no errors. `wp afd import` after the change: 0 created, 0 updated, 1,247 skipped, 0 failed; `wp afd verify` passes with its one warning (suffixed English slugs without Polylang Pro) |
| The template over HTTP | All 148 tile collections answer 200 in Greek and in English from the template: one `h1`, the family's title, one JSON-LD block. On every one, every code of the record is in the HTML exactly once (120 for the pilot). kronos-crush, kronos-talco and kronos-giant leave out what they lack, with its heading and its page link. Without the slash: 301 to it, query kept. An unknown collection: 404. A non-tile collection (fantini-nostromo), a product, a brand, a category, the homes: as before. A form posted without scripts: 200 with the refusal notice. HEAD: 200. The debug log holds nothing from the template (it holds one notice per request that is there without it: translations of the `afoideli` text domain loaded too early) |
| Selections from the address (first part; the key `code` is now `cod`, D-036) | `?col=sabbia-grana&sur=smart-in-out-r11-ptv&code=781549` opens on 781549 (Sabbia, Grana, 60x120 cm, 20 mm); in English `carbone-grana … 781494` on 781494. A wrong colour, a wrong surface, col and sur without code, a code alone, or junk open the first selection, 781531. The footer's language links keep a valid selection's query, with `#range` |
| The page beside the proposal, script off on both sides, 390 and 1440 px, Greek and English | The same page but for the differences listed under "The template's differences from the proposal". At 1440 px the pages are 6,633 px tall on both sides; at 390 px the build is 46 px (Greek) and 23 px (English) taller, from the longer opening sentence. All 37 pictures loaded on both sides. With script on: no console error; the theme's scripts run (save toggles, page links, the band's form) |
| The template's second part, on the same kind of test site, in Chrome without a window | `npm run check`: 1,252 records no problems, the draft lock (now four files) no problems, 95 test files and 1,440 tests pass. `php -l` on the 46 PHP files: no errors. `wp afd import`: 0 created, 0 updated, 1,247 skipped, 0 failed, twice; `wp afd verify` passes with its one warning. 56 checks of the specification's "Verification and handoff" pass: the acceptance case (781549, then Carbone gives 781494 with the notice; the line, the address, the language link, the saved list and the request's chip), seven addresses (right ones in both languages, wrong colour, wrong surface, half, code alone, junk), the comparison filtered to 60x120 cm and `?siz=` alone, the keyboard through palette, textures, table, viewer, material detail and comparison with focus returning, reduced motion, a question and a file attached without reloading the page, and eight sparse or large records clicked through. All 148 tile collections in both languages: no console error, and the script's selection line equals the server's, character for character |
| The page's HTML after the second part | One `h1`, all 120 codes of the pilot, the JSON-LD the same bytes as before; `inc/head.php` and `inc/router.php` unchanged since the first part. The family's PHP file only gained functions |
| The request band on the test site, mail caught by a test-only plugin that records what `wp_mail` is given | Kronos Giant (outside the pack), Greek: sent, «Σχετικά με: Kronos Giant». The pilot in English: sent, «Σχετικά με: Florim SensiTerre». After D-036, from the pilot in Greek and in English: a chosen article (781549, 781494), a question (Amaranto Grana, 120x120 cm, 20 mm) and a file (the catalogue) each sent, the email naming it in words with its address; a code of another colour, a selection without a code, a question on a cell that has a code, an unknown file and an extra key refused (`unknownItem`). Before D-036 an article or a file was refused at the enquiry's rules. The family's resolver, run directly: the page in both languages, 781549 and 781494 named in words, a question and a file named, and a wrong colour, a half address, an unknown file and an old `?col&sur` refused |
| The preview's blueprint in WordPress Playground, from the pushed branch | The Greek and the English pilot drawn by the template, script running, in 64 to 67 seconds. The blueprint as the workflow builds it with five changed collections added: 112 seconds, the added collection's page there. The workflow's shell run on this machine with two bases: no change, and 175 changed collections (five imported, 170 named as left out) |
| Pull request #12 on GitHub, at `c7c4c2d` | The checks "Records and pipeline", "Plugin and theme", "Design pull request" and "Preview link" passed. The workflow's comment lists the five imported collections and says the pull request changes none. Its exact link, opened in Chrome without a window: the Greek pilot from the template in 64 seconds; in the same preview, the English address in 70 seconds. Only Playground's "Blocked autofocusing" lines in the console |
| `npm run media:pull -- --dry-run` | Reads the list: 4,945 pictures, 685.1 MB, none on this disk |
| The tile collection's build, steps 2 to 4, on `tile-collection-build` rebased on `main` at `7ecd4d4` | `npm ci`; `npm run check`: 1,252 records, no problems; the draft lock, no problems; 95 test files and 1,440 tests pass. `node scripts/export-schemas.ts --check` passes. `php -l` on the 43 PHP files: no errors (PHP 8.3.6) |
| The digest's mapping on SensiTerre, without the maker's pictures | Before the sidecar changed, the pure mapping of `scripts/lib/digest`, given today's `collected.json`, `site.json` and `brand.json` and each picture's pixel size from the picture list, gave the collection record and its 11 product records byte for byte as they were. After the sidecar gained `bases` and `textures`, it wrote the record; only the 16 colours changed. `tests/scripts/digest/digest-pilot.test.ts` now runs this comparison every time |
| The picture upload (D-026), on its branch `media-upload` | `npm ci`, then `npm run check`: 1,252 records, no lock yet, 90 test files and 1,408 tests pass, the 4 new files among them. The tests talk to a fake store, and `blob-answers.test.ts` runs the real `@vercel/blob` against a mock with the network shut. `diff` shows the scripts, the tests, `upload.ts`, `token-file.ts` and `blob-fake.ts` the same as in `afoideli-web`. Run with no token, the command refuses and names the missing setting; given a token file inside the repository, or a file that does not exist, it refuses |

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

The stand and the design check, on the session's own machine (Node 22.23, PHP 8.3.6, Chrome without a window):

| Run | Result |
| --- | --- |
| `npm run preview`, addresses requested with curl | The home and a pilot collection answer 200 in Greek and in English; an unknown address 404; an address without its slash 301; the theme's files 200 at `/theme/` and at `/wp-content/themes/afoideli/`; addresses written to climb out of the theme's folder or the proposals' are answered 403 or 404 and serve nothing |
| `--save` of the tile collection | Writes `index.html`, `en.html` and `proposal.css`; refuses to write over them, a family name in capitals, and a page the pack does not hold |
| A saved page against the pack's, on all 352 pages of the two languages | With the added line breaks taken out, each is the pack's page again; all 266,022 breaks stand inside a tag; PHP's HTML parser reads each pair as one and the same document |
| The saved tile collection beside the live one in Chrome, at 1440 px and 390 px, in Greek and in English | The same picture, pixel for pixel, and no script error. The photographs did not load: this machine may not reach the picture store |
| A designer's first steps as `AGENTS.md` gives them, in a copy with nothing installed | The preview started, the page was saved, a rule in `proposal.css` won over the theme's in both languages, the three screenshots were taken, and the trial proposal passed the design check. The copy was deleted |
| The script of the `Design pull request` check on 17 made-up pull requests | Passes the 8 sound ones: a build, a whole proposal (also as GitHub's merge commit, on a branch with another name, and with a Greek file name), a proposal revised, one taken away whole, a build beside an untouched proposal. Fails the 9 faulty ones, each for its reason: a change outside the folder (four ways), no proposal, a missing `en.html`, a loose file, a file over 1 MB, a folder not named as a family |
| `npm run locks:check` with a proposal in place | Passes: a proposal is no template and belongs to no lock |

The search rules of D-025, on the session's own machine:

| Run | Result |
| --- | --- |
| The new lines of `AGENTS.md` against `docs/design/SEO_MEDIA.md` | Each of the eight lines of "So that it can be found" says what a sentence of the owner's document or D-024 says; none adds a rule. The file is 13,371 bytes, under the 24,000 of D-019 |
| A stand-in designer: a lighter Claude model in a copy with nothing installed, told to follow `AGENTS.md` only and to write the notes for the tile collection page as it stands | `--save` wrote the page with nothing installed. Its "Search and answers" part held the outline of headings, twelve questions each with its section and its field, and the alternative text for each kind of picture. It named three places where the new lines left it guessing: where the questions come from, what to do with hidden headings and the footer's, and the words "answer engine". Those lines were rewritten after it and not tried again |
| Today's tile collection page against the rules, measured on the saved page and on a scratch WordPress | Written into `docs/design/pages/TILE_COLLECTION.md`. One `h1` and headings in order; 29 pictures, each with an `alt`; 5 of the 120 article codes are text in the HTML and the other 115 only in the JSON a script reads; the record's summary is the description and is shown nowhere on the page; no structured data |
| `npm run check`, `node scripts/export-schemas.ts --check` and `php -l` on the 43 PHP files, on pull request #6's branch | Pass: 1,252 records, no lock yet, 86 test files and 1,319 tests |

Run on the SQLite site only, with the first version of the importer:

| Run | Result |
| --- | --- |
| One record's text changed | 1 updated, the same two posts, the new text in both |
| `--stage=production`, then `review` again | Drafts, then published again |
| A missing brand, collection or category; a broken file | Refused, nothing written, exit code 1 |
| `schema/VERSION` other than the plugin's | Refused before anything is read |

### The template's differences from the proposal

Seen with script off on both sides, then with script on, at 390 and 1440 px, in Greek and in English. With script on,
the opening state and five states of the proposal's screenshots were set side by side: Mattone Cannettato with the
notice, the comparison filtered to 60x120 cm, the viewer open, a request carrying 781549, and the palette on a phone.
Each state gives the same selection line, notice, rows and chips on both sides; at 1440 px the pages are the same
height in every state. For the owner, in the pull request.

1. **The opening sentence** is the record's `summary` whole; the proposal shows a shorter edit of it. The page is a
   little taller on a phone.
2. **The caption under the photographs** reads Florim's list, «Sabbia 120x120 cm - Matte · Listel Rosato - Matte»,
   two links; the proposal shows «Δάπεδο · Sabbia 120x120 cm Matte» (D-029, the specification).
3. **The order of the product cards** is the earlier site's rule: Cubo, Intreccio, Modulo listello, Onda 5, Onda 7,
   Spina, Tappeto, Tavella e listello; the proposal puts Tappeto and Spina third and fourth (the specification).
4. **Onda 5's card picture** is its record's `media.card`; the proposal used a picture of its gallery (Carbone). Its
   card's file name and alt text still disagree (the proposal's notes); that is the product record's, for the owner.
5. **English product cards** read «8.5 mm»: the site writes its own numbers with the decimal point in English
   (`docs/rules/content.md`); the proposal writes «8,5 mm» on both pages.
6. **The title** is `SensiTerre · Florim · Αφοί Δελή`; the proposal carries the pack's `SensiTerre · Αφοί Δελή Ε.Ε.`.
7. **Not seen, in the HTML:** every photograph's caption (only the first shown); «Ρωτήστε μας» and «Ζητήστε το PDF»
   carry an address with the question or the file; the files' keys are the slug of their English label; the
   technical table's hidden caption is «Τεχνικά χαρακτηριστικά» where the proposal repeats the section's heading; the
   range carries `data-first`.
8. **Only on other records:** a showrooms block with no technical section above it loses its top rule and gap; the
   fact lines that are sentences show under the facts list; unavailable and unknown colours are marked (none today).
9. **With script on, the caption** follows the photograph shown: on a phone Florim's two entries take two lines beside
   the arrows, so the opener is 44 px taller than the proposal's one-line «Δάπεδο · Sabbia 120x120 cm Matte»; with the
   longer opening sentence the phone page is 91 px (Greek) and 67 px (English) taller. The viewer's bar shows the same
   caption.
10. **With script on, «Ρωτήστε μας» and «Ζητήστε το PDF»** carry their question or file to the band as a chip, as the
    proposal does, and the band sends them. The proposal's preview never sends.
13. **The address of a selection** uses short names (`cod`, `siz`, `thk`, `doc`) where the proposal's notes wrote
    `code`, `size`, `thickness` and `document`: the site's addresses allow only short ones (D-036).
11. **With script on, Reset and the language links** behave as the proposal's; the language links' addresses are the
    site's own (`/en/collections/…/?col=…#range`), where the proposal's point to `en.html`.
12. **Otherwise the same.** In the Greek pairs the comparison, the size filter, the tables, the notice, the chips and
    the viewer look the same on both sides; the English pages give the same lines, rows, chips and heights (they were
    measured, and looked at at 1440 px only).
14. **On a phone the tile picture stands between the palette and the chosen colour's heading** (D-038). The proposal
    shows no such picture below 761 px. At 390 × 844 px it is 354 × 422 px and the range is about 418 px taller than
    the proposal's. At 1440 px the page, the range and the picture measure the same as the proposal's.
15. **«Λεπτομέρεια» is gone** (D-038), the picture being its own link at every width. While «Επαναφορά» is hidden, the
    chosen colour's heading row is 21 px shorter on a phone than the proposal's.

### The product sheet's differences from the proposal

Seen on the test site with script on and off, at 390 and 1440 px, in Greek and in English, beside the proposal in
`npm run preview`; also in the state «Mattone» at 390 px. The pages are the same height on both sides at both widths
and in both languages (2,397 px at 1440, 2,649 px Greek and 2,669 px English at 390). For the owner, in the pull
request.

1. **Sizes read «30x30»**, as the record stores them, in the facts, the room's line, the copied line and the saved
   list; the proposal wrote «30x30 cm». The size guides keep «30 cm» (D-046).
2. **The room's Sabbia line** reads «120x120 cm · Matte - R10 + PTV · 781531», the surface as the collection's table
   prints it; the proposal wrote «Matte».
3. **The title** is `Modulo listello · SensiTerre · Florim · Αφοί Δελή`; the proposal carries the pack's
   `Modulo listello · Αφοί Δελή Ε.Ε.` (D-044).
4. **Other products' pictures** are contained with the 8% inset and have no guides; only the pilot is framed as the
   proposal frames it (D-046).
5. **Without script**, «Ζητήστε δείγματα» links to `?cod=781828#enquiry`, and a wrong code's notice is printed by the
   server; the proposal's link was `#enquiry` and its notice came from its script.
6. **With script**, «Ζητήστε δείγματα» stays on the page and scrolls to the band, so that a page opened with a wrong
   code is not loaded again; the language links are the site's addresses (`/en/products/…/?cod=…#sheet`), where the
   proposal's point to `en.html`.
7. **Only on other records** (D-043): a surface under each finish's name, a second table of key facts, the record's
   sentence under the title, crossed-out or «Κατόπιν ερωτήματος» finishes, no chooser for a product without finishes.
8. **Otherwise the same**: the trail, the title row, the picture and its guides, the readout, the four colours with
   their codes, the facts, the actions, the room and its two links, the band, the viewer.

### The tap collection's differences from the proposal

Seen at 390 and 1440 px, in Greek and in English, script on, on the test site beside the proposal in the stand. For the
owner, in the pull request.

1. **The order of the models.** The proposal's first eight basin models were chosen by hand; the build shows the printed
   types in turn (D-051). The first eight are eight forms on both sides, not the same ones.
2. **The caption under the photographs.** The proposal shows «Μπαταρία νιπτήρα» and «Νιπτήρας και ντους», words it wrote
   for its two photographs; the records hold no caption, so the build shows none and names each thumbnail by the
   photograph's alt text.
3. **The facts' order.** In the record's order; the proposal puts the count of finishes first.
4. **The title** is `Nostromo · Fantini · Αφοί Δελή`; the proposal carries the pack's `Nostromo · Αφοί Δελή Ε.Ε.`.
5. **The address of a choice** uses short keys (`fin`, `typ`, `mnt`, `prj`, `cod`; D-056) where the proposal's notes
   wrote `finish`, `kind`, `mount`, `reach`, `ref`, and the projection's value is a key («20-cm»).
6. **A request for a model** attaches the model's page with its finish (`?fin=`, D-054); the chip and the message line
   read as the proposal's. **A request for a file** also adds a chip naming the file, as the tile collection's does; the
   proposal adds only the message line.
7. **The language links** carry the choice to the other language's own address with `#products`; the proposal's point
   to `en.html`.
8. **Only on other records:** finishes that cannot be chosen, discs without a swatch, more than two photographs, groups
   of bidet and bath, a model without a picture (D-055).

### The tap product's differences from the proposal

Seen at 390 and 1440 px, in Greek and in English, script on, the build on the test site beside the proposal in the
stand. For the owner, in the pull request.

1. **The photograph of every finish but Chrome.** The proposal loaded ten photographs from Fantini's host; the records
   hold only Chrome's, so the build shows the placeholder under the other ten, with their names and references (D-075).
   The comparison's panes do the same.
2. **The picture's framing.** Contained with the 8% inset for every maker; the mixer stands smaller than the proposal's,
   and Matt White's white ground and Mokka's offset are not built (D-077).
3. **The path** keeps «5002E013B+4400M111A» whatever the finish; the proposal changed it to Fantini's variant reference
   (D-076).
4. **The title line** reads «Επίτοιχη μπαταρία νιπτήρα · Με πλακέτα» (the record's type and, established by its
   siblings, its arrangement); the proposal's «Εντοιχιζόμενη μπαταρία νιπτήρα με ενιαία πλακέτα» was its own sentence
   (D-085).
5. **The records' words, not the proposal's:** «Προβολή στομίου» for «Προβολή από τον τοίχο»; «Εξωτερικό τμήμα» for
   «Εξωτερικό μέρος»; the specifications as the records hold them («Χειρολαβή · Κυλινδρική χειρολαβή με μοχλό»,
   «Φυσίγγιο · Παραδοσιακό φυσίγγιο», «Βαλβίδα εκκένωσης · Χωρίς βαλβίδα εκκένωσης», «Συνδέσεις · Είσοδοι 1/2''»), with
   «Τοποθέτηση» added and the features «E013B+M111A - 20 cm» and «Ενσωματωμένο φίλτρο» as lines; the files' labels as
   the records hold them («Οδηγίες συναρμολόγησης - Εξωτερικό τμήμα», «Στοιχεία προϊόντος», «Φύλλο ανταλλακτικών του
   είδους»). The owner's three terms are in (D-074); the cartridge and the waste keep the records' words (a question).
6. **The flow table** keeps the maker's decimal points in Greek (2.32, not 2,32; `docs/rules/content.md`), its row label
   is the record's («Παροχή (l/min) ανά πίεση (bar)») with no «Πίεση (bar)» header cell, and its source line is the
   record's whole sentence.
7. **The variations** name their rows «Με πλακέτα», «Με ροζέτες» and the header «Nostromo · Επίτοιχη μπαταρία νιπτήρα»
   (the proposal: «Με ενιαία πλακέτα», «Με ξεχωριστές ροζέτες», «Nostromo · Νιπτήρας»); the rosettes row shows the
   15 cm product's picture (the proposal: the 20 cm one). The room has no caption: the record has none.
8. **The request band's chips** read «Fantini Nostromo 5002E013B+4400M111A» for the page and «Fantini Nostromo
   5002E013B+4400M111A · <finish> · <references>» for the chosen finish, one per product (D-086); the proposal's
   «Fantini Nostromo · 20 cm · Με ενιαία πλακέτα» was its own. The primary action reads «Enquire» in English, not
   "Enquire about this mixer" (D-088).
9. **The comparison** opens on Chrome and the next finish with a photograph, else the next finish (Matt Black today),
   not on Matt British Gold PVD (D-082).
10. **Only on other records:** the record's `summary` under the designer, the articles sold separately and
    `scope.separate` under the parts (D-081), a single reference «Κωδικός <maker>» where no part is included, the
    key fact «Code» as the reference where no finish prints one, a projection without links.

### The tiles category's differences from the proposal

Seen at 390 and 1440 px, in Greek and in English, script on and off, on the test site beside the proposal in the stand,
in the states of its eight screenshots. Every section, frame, control and size is the proposal's. For the owner, in the
pull request.

1. **The opening collections.** All opens on Lunaris, Araldica, Block, DIN, Fornace Provenza, then 3D Bars,
   Archeologie, Carrière du Kronos, Faces & Figures, Abbey Stone; the proposal on SensiTerre, DIN, Lunaris, Nativa,
   Fayenza, then Fornace Provenza, Glam Luxe, Bejmat, Les Bois, SensiColore, which it calls an editorial choice for the
   review. The build mixes the makers by rule (D-096); `order` on six records gives his six. On Terracotta, Cottage comes
   before Roots (a maker's collections by name).
2. **The products' order.** Terracotta's products open on Cubo, Armonia, Intreccio, Nodo Maxi, Modulo listello, Nodo
   Mini; the proposal's on Cubo, Intreccio, Armonia, Onda 5, Spina, Tappeto, chosen by hand. The build takes one of each
   collection in turn (D-096). So, filtered to SensiTerre and Mattone, the first card is Modulo listello, where the
   proposal's is Onda 5, and Terracotta's products view is 18 px shorter (fewer two-line type lines in its first rows).
3. **The assistance band** prints the site settings' «[PLACEHOLDER] …» (D-064), not the proposal's «Δείτε τα πλακάκια
   από κοντά» and its sentence. The placeholder runs longer, so the phone pages are 46 px taller.
4. **No review dialog.** A card opens its own page (D-093).
5. **The lists of choices** hold 1,006 colours, 47 surfaces in Greek and 49 in English, 348 sizes, against 1,007, 48, 50
   and 351: variants of case and space made one (D-094). Provenza Parentesi has no surface: its record states it only in
   a sentence, from which the proposal took «Ματ υάλωμα» by hand. Mutina's Figure prints its nominal size, «20·30 cm (8”·12”)», on its card; the proposal shows none.
6. **The look line's words** are the taxonomy's new `short` names (D-095): the same words as the proposal's.
7. **Enter in the name field** closes the sheet; the proposal's opened it again.
8. **The title** is «Πλακάκια · Αφοί Δελή» (D-097); the proposal carries the pack's «Πλακάκια · Αφοί Δελή Ε.Ε.» and no
   description or structured data, which it leaves to the build.
9. **Only on other pages:** Bricklane has no Products tab; Wallpaper has no page and its address is Not found; a group
   with one value is not offered (on the preview's smaller site, Stone has no maker list).

### The theme

The owner's theme is here as the baseline (D-016). It prints the pages of the 13 pilot collections from its pack
and shows everything else as plain WordPress posts in its frame. Four families read the records through designed
templates: the tile collection page, built (D-030), locked (D-037) and changed once since by the owner's decision
(D-038, version 2 of its lock); the taps category page, built (D-060) and locked (D-068); and the tile product sheet,
built (D-041) and locked (D-047); and the tap collection page, built (D-050) and locked (D-058, once this lock is
merged). The tap product page is built (D-074) and locked (D-090). The tiles category page and its looks' pages are built
(D-093) and locked (D-099). The rest is the work of `docs/page-workflow.md`,
one family at a time. Nothing in
`afoideli-wp-theme` was changed, and from now on nothing is: all work happens here (D-018).

## In progress and Next three steps, as they stood until 22 December 2026 (D-210)

Unchanged. Replaced because they still described work that had been merged.

### In progress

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

### Next three steps

**The tile collection v2 and the tap collection v2** are built and locked (D-180 to D-184). Next by D-178 the tile
category and tile product sheet v2 designs, then the tap product and category; the five new collection templates (#104
to #108) wait in the queue, one family per build pull request, one draft lock at a time. A data pull request for
Nostromo's ten finish photographs and room scenes waits on the owner's archive.

Of the v2 round, before the furniture steps below:

- **Tag the releases** (the owner, while the session's connection refuses tag pushes): `git tag -a v2 ef53536 -m v2`
  and `git tag -a v1 975d2ed -m v1`, then `git push origin v1 v2`. v2 is on `main` since #97, verified (above).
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

### One item of "What the next session needs to know"

- **Since #68 and #69 the pack still draws** the brands, contact, showrooms, the collections index, the spaces and
  the unbuilt categories; the frame and the home are the theme's (`inc/frame.php`, `inc/home.php`, their views), from
  the option `afd_frame`, which `wp afd import` builds from the taxonomy, the showrooms, the brands and
  `content/site/navigation.json` (its `frame` and `home` parts hold the menu's and the home's rules). The families
  get the frame without a change to `inc/family.php`: `afoideli_pack_page()` answers `/__frame` and `/` itself. The
  menu's data is fetched from `GET /wp-json/afd/v1/frame` when the menu opens. `core.js` still writes the menu
  panel's two group titles itself and keeps an unused word for a search pick of kind "showroom"; `home.js` holds its
  own sentences for «Υπηρεσίες» and the showrooms block. `npm run preview` has no working header search since D-116
  and still shows the pack's home.
