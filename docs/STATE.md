# State

Updated 2026-12-13, on the branch `lock-tile-collection`: the tile collection's lock, step 7 of
`docs/page-workflow.md`, written and pinned on D-037, in a pull request of its own that waits for the owner. Before it,
the owner merged pull request #12, the tile collection's build (D-027 to D-036), on 13 December 2026 at 21:06 Athens
time, with no words about the page. Before that: #6, the search rules in the design method (D-025) and the owner's
answers (D-021 to D-024); #10, GPT's proposal for the page; #11, the picture upload (D-026). Gemini's proposal, #9,
was closed without a merge. The next session starts here.

## Phase

**Phase 1, Foundation.** Its gate: one brand, one collection and its products import on staging, in both
languages, by one command.

The gate is met on scratch sites, the last of them on MariaDB and labelled as staging. It is not met on the real
staging site: there is no access to a host yet and no Polylang Pro licence. While that waits, three pieces of
Phase 2 were built ahead: verify, retire and the redirects.

## Done

- The repository, with `CLAUDE.md`, this file and `docs/DECISIONS.md`. Pull requests #1 to #8 and #10 to #12 are merged;
  #9 was closed without a merge.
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
- The tile collection's build, steps 2 to 6, pull request #12, merged by the owner on 13 December 2026 at 21:06 Athens
  time (19:06:39 UTC), merge commit `1fc9af4`. He gave no words about the page and left no comment or review: the merge
  is the approval (D-037). Steps 2 to 4: the specification `docs/design/pages/TILE_COLLECTION.md`, rewritten from the proposal: sections,
  record paths, conditions, phone layout, the selection as rules with the acceptance case, query parameters, headings,
  labels, alt texts, a survey of the 148 tile collections, the field map, "Search and publication", and the steps to
  add SensiTerre's 49 photographs on the owner's computer. The draft lock `docs/locks/tile-collection.md` and `.json`,
  with the fields and collect paths and no template files yet. Schema version 2 (D-028, D-029): `media.gallery`,
  `colours[].base`, `colours[].texture`, and a picture's `shown[]` rows with an optional `code` and an optional `role`,
  in the record schema, the digest's sidecar schema, the digest, the content check and their tests; the plugin 0.3.0
  reads version 2. SensiTerre's record has its six base colours and four textures, and its card and hero name the
  articles Florim lists for them (781531, and 781828 of Modulo listello), so the page opens on 781531; its gallery is
  still its two photographs.
- The tile collection's template, first part (step 5), in pull request #12. Every collection whose record has
  `category: tiles` is drawn from its record at `/collections/<slug>/` and `/en/collections/<slug>/`, for the pilot
  instead of the pack and for the other 147 instead of a plain post (D-030). Files: `inc/tile-collection.php` (the
  route, the model, the head and structured data), `views/tile-collection.php` (the page's main element, the
  proposal's markup), `assets/css/tile-collection.css` (the proposal's sheet and a few build rules),
  `views/enquiry-band.php` (the request band as a part of the theme, which it was not before); small changes to
  `inc/router.php` (asks the template before the pack), `inc/head.php` (robots by the record, JSON-LD; D-031) and
  `functions.php`. The page record it builds has the pack's shape, so the head, styles, scripts, data blocks and the
  form posted without scripts keep one road. The three files are listed in the draft lock.
- The tile collection's template, second part, in pull request #12. `assets/js/tile-collection.js` (D-032): the
  room photographs (count, arrows, caption, viewer), base colour and texture or colour, the one-colour view and the
  comparison with its size filter, the selection line, the notice, Reset, the selection in the address and the
  language links, the saved list, and the requests handed to the band. It works on every tile collection, from what the
  server sends. The band answers a tile collection's page from its record (D-033, in `inc/tile-collection.php` and
  `inc/enquiry/site.php`): a request about the page, a chosen article, a question or a file now sends from all 148,
  where before only the pages of the 13 of the pack could. The selection's address uses the site's short keys, `col`,
  `sur`, `cod`, `siz`, `thk`, `doc` (D-036).
  The script is listed in the draft lock.
- The preview link of a pull request builds a site with records (D-034): `blueprint.json` imports the pilot and four
  test collections, the workflow adds the collections a pull request changes (at most five) and puts the branch into
  every reference to this repository.
- The debug log's "translation loaded too early" notice is gone: the plugin gave Polylang its post types with their
  labels before `init` (D-035).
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
  `docs/page-workflow.md` is the lock.
- The tile collection's lock (step 7), on the branch `lock-tile-collection`, in a pull request of its own for the
  owner. D-037 records his approval: the merge of #12, its facts, and what stays open. `docs/locks/tile-collection.md`
  is completed on the form `TEMPLATE.md`: the fact lines among what to collect, the sections, frames and grids, what may
  differ, the road, what a record holds before it is published, each search line marked built or verified with the
  check behind it, the questions the page answers, and what to look at once a collection is live. The data file gained
  the sidecar's fact lines among its collect paths. `npm run locks:pin -- tile-collection --decision=D-037
  --note="first lock"` pinned it: version 1, 13 December 2026, six files (the document, the specification and the four
  layout files). `docs/locks/README.md` has its table of locks by category. The lock binds a later collection once the
  owner merges it.
- Two faults found and fixed. English addresses answered 404 after `wp afd setup` (D-011), found by requesting pages
  over HTTP. The Greek and English terms of brands and filter values were not linked (D-014), found by
  `wp afd verify` on its first run.

## Checked, and how

| Check | Result |
| --- | --- |
| The tile collection's lock, on `lock-tile-collection` | Before the pin, `npm run locks:check`: the draft with its two new collect paths, no problems. `npm run locks:pin -- tile-collection --decision=D-037 --note="first lock"`: "tile-collection is locked (version 1, D-037, 2026-12-13): 6 files pinned". Then `npm run check`: 1,252 records, no problems; "tile-collection is locked (version 1, D-037): 6 files pinned", no problems; 95 test files and 1,440 tests pass. `php -l` on the 46 PHP files: no errors. No template, style, script, record, schema or workflow changed |
| `npm run content:check` | 1,252 files, no problems |
| `npm test` | 86 files, 1,319 tests, all pass |
| `npm run locks:check` on the repository, before the tile collection's build | "no page family has a lock yet"; no theme file read records, so it passed |
| The lock tests, `tests/scripts/locks/` | 3 files, 69 tests: every check on small fixture repositories, the path walker on the real record schemas and the digest's contracts, the pin, and the check on the repository as it stands |
| `node scripts/export-schemas.ts --check` | `schema/` is what the code exports |
| `php -l` on the plugin | 8 files, no errors (PHP 8.3.6) |
| The lock check and the pin on a copy of the repository | With a trial lock for the tile collection naming 37 real record fields and 18 real collect paths: a template that reads records and has no lock fails; the draft passes; the pin refuses until its decision is in `docs/DECISIONS.md`, then locks; a silent change to the template fails; a template that names a record fails; a published record with a `[PLACEHOLDER]` summary fails; two drafts fail. The copy was deleted |
| The check workflow on GitHub | Passed on pull requests #1 to #8 and on `main` after each merge, the last at `771fd5f`. The run after #7's merge was cancelled by the one after #5's, 13 seconds later, which holds both and passed |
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

## Not checked

Say these plainly to the owner. None of them has run.

- **Polylang Pro.** One slug for both languages is the design and is untested. With the free version the English
  addresses carry a suffix (`-2` on posts, `-en` on terms), and the redirects of the list, written for shared
  slugs, lead to English addresses that do not exist yet.
- **A server.** Nothing was deployed. The deploy job has never run; its shell blocks were only syntax-checked.
- **DDEV.** The config was written from DDEV's documentation and never started.
- **The owner's eyes on imported records.** The tile collection pages were looked at in Chrome by the build session
  only, on the test site and through the preview link of pull request #12. The owner merged #12 having the pull
  request's description and the screenshots sent to him in the session. He could not open the preview on his phone
  (below); whether he opened it on a computer is not known.
- **A lock on a real family, in use.** The tile collection's lock is pinned on `lock-tile-collection` and passes
  `npm run check`. It binds nothing until the owner merges it, and no collection has yet been collected under it.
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
- **What a built page gives a search engine, outside the test site.** The tile collection's title, description,
  addresses and structured data are printed from the record (D-031) and were read in the HTML on the test site. No
  structured-data validator and no search engine has seen a page. Other families have none yet.
- **The setting for Codex's cloud** in `docs/runbook.md` ("Additional allowed domains") was read in its
  documentation, not tried.
- **The digest end to end on SensiTerre.** Its shell reads the maker's original pictures, which are on the owner's
  computer only. Only its pure mapping ran here, with pixel sizes from the picture list. The 49 photographs of the long
  gallery are not digested, described or uploaded.
- **The plugin 0.3.0 in WordPress.** Only `php -l` ran. The import with schema version 2 was not run: the template's
  builder runs it.
- **The gallery with 51 photographs.** Only two photographs exist; swiping, arrows and lazy loading
  with many were not seen.
- **Touch.** Swiping the photographs and scrolling a wide table by finger were not tried.
- **A structured-data validator.** None could be reached from the build machine. The JSON-LD was parsed and read
  against the page; it names no product, offer, price, availability, rating, GTIN or code.
- **A real email.** No mail leaves the build machine; what `wp_mail` was given was read instead.
- **Safari, Firefox, a phone, a screen reader.** Only Chrome without a window.
- **The preview on a phone.** The owner reported on 13 December 2026 at 21:02 Athens time: "Playground preview does not
  work in my phone by the way". Which phone, which browser and what the screen showed are not known; he has been asked.
  No session has opened the preview on a real phone: every run was Chrome without a window on a cloud machine. A phone
  cannot be imitated from that machine. Opened there in Chrome at a phone's screen size and under a phone's browser
  name, the preview stopped all four times (19:03 to 19:22 UTC) with Playground's "Could not download required files":
  the proxy Playground reads GitHub through, `wordpress-playground-cors-proxy.net`, answered 429. Opened from the same
  machine as a desktop browser at 19:16 UTC, it came up in 64 seconds, with 16 requests to that proxy, all answered.
  Asked directly with curl, the proxy answered 429 to 3 of 3 requests sent under an Android phone's browser name and to
  1 of 10 sent under other names. The machine's outgoing addresses belong to a data centre and are shared, so this says
  nothing about a real phone; it does mean a test of the preview from that machine can fail for this reason.

## In progress

- **The tile collection's lock** (step 7), on the branch `lock-tile-collection`, in a pull request of its own, for the
  owner to read and merge. He merged #12 without having been able to open the preview on his phone, so he may want to
  try the page first. No other family's build is merged before the lock: `docs/page-workflow.md`, step 7.

### What the next session needs to know

- **The selection's address and the enquiry's rules.** The enquiry's rules allow an attached item's query only keys of
  one to three letters and values of `[A-Za-z0-9._-]` (`inc/enquiry/rules.php`, and its generated twin in
  `assets/js/gen/enquiry.js`). So the page writes `col`, `sur`, `cod`, `siz`, `thk`, `doc` (D-036). `siz` and `thk` are
  keys the server makes (`afoideli_tc_key()`) and prints into the page as `data-siz` and `data-thk`; the script reads
  them and never makes one. A collection collected later must keep two rows of one surface from giving the same two
  keys; the server refuses a question that names two rows.
- **The script's hooks.** It reads the classes and data attributes of `views/tile-collection.php` (the proposal's), the
  range's `data-first`, the gallery's `data-pending`, and the band's `AFD.enquiry.prefill` and `AFD.saved.toggle`.
  `collection.js` still loads for the page links (island `SectionNav`); its colours and tabs do nothing here.
- **The records print sizes with a non-breaking space** («60x120 cm»). Addresses carry their keys instead; a thickness
  keeps its non-breaking space in the selection line, as the server prints it.
- **A test site** needs Polylang and the plugin, `wp afd setup` and `wp afd import`; `docs/runbook.md` has the steps.
  To see what an enquiry sends without mail, a must-use plugin on the test site only can record what `wp_mail` is
  given and return true. Without Polylang Pro the English post's slug has a suffix, so the template finds the record by
  the Greek post's slug and the English post by the record's id.

## The template's differences from the proposal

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

## The theme

The owner's theme is here as the baseline (D-016). It prints the pages of the 13 pilot collections from its pack
and shows everything else as plain WordPress posts in its frame. One page family reads the records through a designed
template: the tile collection, for all 148 tile collections (D-030). The others follow by `docs/page-workflow.md`, one
family at a time. Nothing in
`afoideli-wp-theme` was changed, and from now on nothing is: all work happens here (D-018).

## Next three steps

1. **The owner** tries the page if he wants to, reads the lock's pull request and merges it, or answers. He also says
   which phone and browser the preview failed on and what the screen showed, and answers the preview on a phone
   (question 16), the title patterns (question 8) and the entries awaiting him (question 9).
2. **On his computer, SensiTerre's 49 photographs**, by the steps at the end of the specification. They change the
   record, not the lock. Then the product sheet's design (step 1), once the lock is merged.
3. **Staging, when the owner has Polylang Pro and a host:** dry run, real run, `wp afd setup`, import, verify.
   That closes Phase 1. It no longer blocks the design work.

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
8. **Title patterns.** Approve or change the patterns in section 2 of the blueprint. The first family's template
   now needs them, since its title and description are built with it (D-024). The specification writes out what they
   give for SensiTerre ("Search and publication"); the description repeats the summary there.
9. **Entries that await his word:** D-006 (layout of the repository), D-010 (the committer field of commits), D-017
   (the form of the lock and its check; the rule itself is his), the session's details in D-019 (the design as a
   pull request of its own, what a proposal holds, the names; the two roles and the two rules files are his),
   D-020 (the stand), D-024 (his "OK" was read as a yes to the question before it) and D-025 (the wording of the
   search rules in `AGENTS.md` and in the workflow; the instruction is his, written in the other chat), D-028
   (the shape of the gallery and of the colour grouping) and D-029 (the shape of the rows that name a photograph's
   articles; the need is his, approved by his merge of pull request #10). D-030 (how the template takes over from the pack, the request band as a part of the theme, and eight build choices it lists), D-031 (the theme prints the family's head tags and structured data), D-032 (the script's choices where a record holds less than the pilot), D-033 (the band's words for an article, a question and a file, and the choice it waits on), D-034 (which collections the preview imports), D-035 (the plugin's names for Polylang) and D-036 (the short names in a selection's address). His merge of pull
   request #12 approved the page as built (D-037); it did not answer any of D-028 to D-036, nor the points #12 listed
   for him: the title and description patterns, the caption without «Δάπεδο», the opening sentence, the order of the
   product cards, the heading «Διακοσμητικά και ειδικά τεμάχια» and the structured-data type. D-016 point 3 is settled: he said that all work happens in
   this repository (D-018).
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
16. **A preview that opens on a phone like an ordinary web page.** Offered on 13 December 2026; not answered yet.
    (a) A static copy of the built pages for each pull request, published with GitHub Pages and linked from the pull
    request's comment. It shows the page and its behaviour but cannot send a request, and it needs GitHub Pages
    switched on, which gives the pages a public address under github.io. (b) A staging site on the host, once a host is
    chosen. (a) could also show a design proposal on a phone, which is question 13. Checked toward (a) on 13 December
    2026: a copy of the Greek and English pilot page saved as plain files (the two pages and the theme's `assets/`
    folder) and served by a plain file server passed 26 of 28 browser checks of the acceptance case (the first tile,
    the 781549 and 781494 case with its notice, the address, the other language's link, the request carrying the tile,
    the comparison). The two that failed were "no console error": the copy lacked the theme's `data/*.json` files and
    has no server to give the request form its token. Checked at 19:26 UTC: the copy under a folder, as GitHub Pages
    would serve it. The test WordPress was told its address is `http://127.0.0.1:8094/afoideli-site/pr-12`; the Greek
    and English pilot page were saved as plain files, with the theme's `assets/` folder and its four data files
    (`messages-el.json`, `messages-en.json`, `shell-el.json`, `shell-en.json`), and served by a plain file server under
    `/afoideli-site/pr-12/`. Every address inside the pages carried the folder and none began at the root. The same 28
    checks: 26 passed. The two that failed were again "no console error", this time only because the request form asks
    the server for its token (`/wp-json/afoideli/v1/enquiry/token`), which a static copy cannot answer. So a static copy
    shows the page and its behaviour, and cannot send a request. For whoever builds it: in that probe the request form's
    two server addresses came out without the folder, because the probe set the site's address through the `WP_HOME`
    and `WP_SITEURL` constants. In the Playground preview, where the address is stored, they carry it and the token
    request answers 200 (checked at 19:28 UTC). A build should store the address, not set it through constants. Still
    not checked: GitHub Pages itself, and any phone.
17. **The smallest side of a picture worth collecting.** The tile collection's lock leaves it not set: no rule names one
    and the template scales any picture into its frame. His to set, if he wants one.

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
- One family has a lock, the tile collection, binding once its pull request is merged. Its search lines are built,
  and some verified on the test site; the sitemap and `llms.txt` are not built.
- `docs/runbook.md`, "Locking a page family", still says the pin ran on fixtures only and that no family has been
  locked. It was left as it is in the lock's pull request, which changes no runbook; it is to be corrected with the next
  change to the runbook.
- `docs/architecture.md`, "Not built yet" and "Plugins the design expects", still lists the templates and a family's
  head tags as not built and SEOPress's part as unsettled. The tile collection's are built (D-030, D-031); the lines
  hold for the other families.
- **The preview's own words** (verified on 13 December 2026 between 19:00 and 19:25 UTC). `docs/runbook.md` says the
  preview opens "on a phone or a computer"; that was never tested on a phone. The preview's comment and the runbook say
  "Nothing is saved: closing the tab ends it". As the link stands that is not true: Playground now keeps a preview in
  the browser's storage (its bar shows "Autosaving"; its documentation,
  https://developer.wordpress.org/playground/about/limitations/, updated 8 December 2026, says the five most recent are
  kept). With `?storage=temp` before the `#`, the same link opened the pilot in 64 seconds and the bar said "Unsaved
  Playground". Both sentences and the link are to be corrected with the next change to the preview.
- **Playground on an iPhone or iPad.** Playground's page carries a script that detects a browser built into another app
  (a browser name without `Version/`, `CriOS/` or `FxiOS/`), shows a notice asking for Safari, and does not load
  Playground. Its documentation says it supports Safari on iOS and Chrome on Android, and that a phone takes about 1.5
  to 2 times as long as a desktop.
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
  open pull requests before it builds and before it pushes.
- `npx tsc --noEmit` reports 11 errors, ten in `tests/fixtures/` and one in `scripts/media-pull.ts`, all in code
  that came over from the earlier build. It is not part of `npm run check`.
