# State: what no session has checked

The detail behind "Not checked" in [`docs/STATE.md`](../STATE.md), moved here unchanged on 22 December 2026 (D-210).
Read the part of the page family or tool you work on. Add a new item at the top; take one out when it has been run. An
item is true for its date: where a later pull request or decision covers it, that one holds.

- **The kitchens' three pages (D-230 to D-232):** a phone, Safari, Firefox, a finger's swipe (simulated), a screen reader, Polylang Pro, a structured-data
  validator, the production stage; the sixteen new pictures from the store, which does not hold them yet; loading times on a server.
- **The pictures on the server (D-220):** a real host, Windows (`send-images.bat` and `scripts/media-server.ts` there), the step of the
  deploy workflow, a site opened to search engines.
- **One collection template, the category pages and the related items (D-216):** a phone, Safari, Firefox, touch by finger, a
  screen reader, a host. Every page was opened by the WordPress test in both languages; about twenty-five were looked at, in Chrome,
  at 1440 or 390 px.
- **The product pages' look (D-215):** a phone, Safari, Firefox, touch by finger, a screen reader, a host; the 176 products
  moved to the tile product's sheet were opened by a script in both languages, and about twenty of them looked at.
- **The finish and motion layer (D-214, #134):** a phone, Safari, Firefox, touch by finger, a screen reader, a host; the
  move from page to page on a slow network; the return to a page by the browser's Back button from its cache.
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
- **The tiles category v2 (D-185, #115):** a phone, Safari, Firefox, touch by finger or a screen reader; the pull
  request's preview opened on a phone (it was opened once by the build session in a cloud browser, below); a
  structured-data validator; Polylang Pro's English addresses; `tests/browser/` other than the four named above; the
  page's script on a slow network. The scope counts on the preview are those of its ten imported collections, not the
  catalogue's.
- **The sanitary pages of D-222:** a phone, Safari, Firefox, touch by finger, a screen reader; a real email with a document or a seat; MySQL here (the
  test site ran on SQLite, where a group whose first choice is read with an ordered GROUP_CONCAT answers no choices once another filter is on).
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

## Tiles category and tile picker (D-221)

Safari, Firefox, a real phone, a finger's swipe, a screen reader, a real back/forward cache restore (Back was tested as a rebuilt page), a file slot with a file on
the site (no record has one), Polylang Pro. A visitor who attached a special piece can still change the form's type to samples by hand.

## Terrazzo (D-224, D-226)

Safari, Firefox, a real phone, a screen reader, Polylang Pro, the production stage with approved records, the pictures
on a real page from the live store, an automated accessibility scan, a child page with more than 96 colours.

## Mirrors (D-233)

Safari, Firefox, a real phone, a finger's swipe (touch was simulated), a screen reader, Polylang Pro. A populated page with real mirrors: none is in the catalogue, so the line, the filters,
the models and the later pages were seen on invented records only.

## Accessories (D-229)

Safari, Firefox, a real phone, a finger's swipe (touch was simulated), a screen reader, Polylang Pro, a second page of collections (there are three), a product of
several rows of `formats`, the production stage with approved records.

## Sunbreaks (D-228)

Safari, Firefox, a real phone, a finger's swipe (touch was simulated), a screen reader, Polylang Pro, a second page of collections with real pictures.
`npm run digest -- --records` for Icon and Reef stops, as before this work, at pictures the list lacks; their records were changed by hand together with their sidecars.

## Parquet (D-227)

Safari, Firefox, a real phone, a finger's swipe, a screen reader, Polylang Pro, a second maker or a second collection of floors on a real page. All nine rooms
were seen once on a test site with the review's pictures, not with the maker's originals from the store.
