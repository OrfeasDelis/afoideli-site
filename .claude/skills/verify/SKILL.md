---
name: verify
description: Check a change in this repository before calling it done or opening its pull request. Use after any change to records, the pipeline, the plugin, the theme, a listing mapping or a lock, and before ending a session that changed code.
---

# Verify a change

"Done" in this repository is what this file lists (D-114; it was CLAUDE.md's "Done means" until then). Run the points
the change reaches, in order, and put what you ran, what it printed and what you could not run into the pull
request. A step that was not run is written as not run there, and in `docs/STATE.md` by the session that writes it
(point 3). Never raise a
budget, loosen a lock or change a test to make a check pass: fix the cause, or stop and tell the owner.

## Every change

1. `npm run check` passes. The Stop hook runs it too, but run it yourself before you push.
2. Every PHP file passes `php -l` (CI: `find web/wp-content -name '*.php' -print0 | xargs -0 -n1 php -l`).
3. `docs/STATE.md` says what changed, what is next and what is open (the `end-session` skill). A thread started by a
   coordinator does not touch it: it reports these to the coordinator, which writes them.
4. Anything decided has a dated entry in `docs/DECISIONS.md`, with the owner's words when he said them.

## A change to records

5. `npm run coverage -- --collection=<id> --since=origin/main`: every field the collection's pages show that its
   records lack. Fill each gap from the maker's documents, or say in the record's `unknown` or `flags` why it stays
   open. Never fill one by guessing. Then `npm run coverage -- --write` and commit `docs/coverage/`.
6. Read the diff of `content/`: it is what will change on the site.

## A change to the plugin

7. On a test site (`docs/runbook.md`): `wp afd import` runs with 0 failed; a second run reports 0 created and
   0 updated; `wp afd verify` passes. Request one Greek and one English address and see a page for each.

## A template written or changed

8. The page is set beside its approved proposal at 390 px and 1440 px, in Greek and in English, and every
   difference is listed in the pull request for the owner.
9. What it gives a search engine is checked on the pilot and on a record that holds little (D-024, D-025). The HTML
   as the server sends it, with no script run, holds the one `h1`, the headings, the key facts and the links of the
   specification. The title, description, canonical address and links to the other language are the
   specification's. The structured data parses and states nothing the page does not show, and nothing about prices,
   stock, delivery or ratings. The pull request lists each.

## A template, the importer, a listing mapping or the shared listing code

10. `npm run test:wp -- --wp=DIR` passes on every family the change reaches (`tests/wp/README.md`). If this session
    cannot run it (no wordpress.org, no database), say so: the pull request's "WordPress" check runs it.
11. The family's lock declares its `page` (and its `listing`).
12. The page is measured against its budgets with `node scripts/perf/measure.mjs` (`docs/rules/performance.md`), and
    the numbers are in the pull request: measurements apart from estimates, with what could not be measured named.
13. Every list is crawled by its plain links with script off: each record once, none missing.

## A page family

14. It is done when its lock is merged, not when its page is (step 7 of `docs/page-workflow.md`).
