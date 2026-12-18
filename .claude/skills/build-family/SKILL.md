---
name: build-family
description: Build a page family from a design the owner merged, then lock it (steps 2 to 7 of docs/page-workflow.md). Use when the owner says a design is merged or ready to be built, or asks to lock a family.
---

# Build a page family

`docs/page-workflow.md` is the procedure and the rules; this skill is the order to work in and what to show the
owner. Read it, `docs/rules/performance.md` and the family's merged proposal first.

1. **Start clean.** Fetch `main`, read the open pull requests and `docs/STATE.md`. Work on a branch of your own,
   `<family>-build`. If another session or thread is on the same family or the same files, stop and tell the owner
   (D-022).

2. **Define done before building (D-114).** In the first commits, before any template:
   - the specification in `docs/design/pages/` and the draft lock in `docs/locks/`, with the page's `page` and, for a
     listing, its `listing` (steps 2 and 3);
   - the field mapping table: Exists, Derived, New (maker), New (editorial), Unknown;
   - the family's acceptance suite in `tests/wp/suites/`: what the server's HTML must hold (the one `h1`, the
     headings, the key facts, the links, the canonical and language links, the structured data), the budgets, and
     that every list is reachable by plain links. The pilot and a record that holds little are both in it.

   Open the pull request as a draft at this point and tell the owner in a few lines what "done" will mean for this
   page. These tests are shorter to read than the build. Once he has seen them, change them only for a reason you
   write in the pull request.

3. **Build** (steps 4 and 5): the schema once in `lib/content/schemas/`, then `npm run schemas:export`; the plugin;
   the template, reading a bounded slice and only what the page shows. Shared parts are the theme's own, never
   copied. No text and no number is taken from the proposal.

4. **Verify** with the `verify` skill: every point a template reaches.

5. **Hand it to the owner** (step 6): the preview link of the pull request, every difference from the proposal,
   what the page gives a search engine, and the measured numbers. The decisions about the look you had to make
   yourself are listed for him. Mark the pull request ready.

6. **Lock it** straight after he merges (step 7), on a new branch: his approval in `docs/DECISIONS.md` with his words
   and the pull request's number, the lock's document on `docs/locks/TEMPLATE.md`,
   `npm run locks:pin -- <family> --decision=D-NNN --note="first lock"`, `npm run check`, a small pull request.
