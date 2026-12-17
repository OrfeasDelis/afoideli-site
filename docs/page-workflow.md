# One page family at a time

How a page goes from a design to a template that reads the records. A designer model designs it, the owner
approves the design, and Claude builds it and locks it (D-017, D-019). Every page family takes the same seven
steps, tried on its pilot collection (`docs/design/PILOTS.md`), in three pull requests: the design, the build, and
the lock straight after the build's merge.

| | The design (step 1) | The build (steps 2 to 6) | The lock (step 7) |
| --- | --- | --- | --- |
| Made by | A designer model: GPT in Codex or Gemini in Antigravity | Claude | Claude |
| Its rules | `AGENTS.md`, and only that | `CLAUDE.md`, and only that | `CLAUDE.md`, and only that |
| It changes | `docs/design/proposals/<family>/` and nothing else | The specification, the draft lock, the schema, the records, the plugin, the theme. Never a proposal | `docs/locks/` and `docs/DECISIONS.md` |
| Approved by | The owner merging it | The owner merging it | The owner merging it |

## The seven steps

1. **The owner has the page designed.**
   - **He asks a designer.** He opens this repository in Codex or in Antigravity and names the page family and what
     he wants of it. "Design the tile collection page" is enough to start; what must change and what must stay go
     in the same message. To compare the two models he asks both: each works on its own branch.
   - **The designer makes a proposal** on a branch named `design/<family>-gpt` or `design/<family>-gemini`: the
     folder `docs/design/proposals/<family>/`, holding the page in Greek and in English on the pilot's own content,
     the styles it adds, screenshots, and `NOTES.md`, which says section by section what the page shows, where each
     piece comes from and what the design still needs. The notes also say what the page gives a search engine or an
     answer engine: its headings, the questions it answers and from which field, and what each picture's
     alternative text must say (D-025). It opens a pull request titled `Design: <family> (GPT)` or
     `Design: <family> (Gemini)`. What a proposal must hold is in `AGENTS.md`.
   - **He looks and answers.** His comments go on the pull request, and the designer answers with new commits.
     **Merging is the approval.** Of two proposals for one family he merges one and closes the other.

   A page the owner wants kept as it stands needs no designer: he says so, and step 2 starts from the page the
   theme's pack draws today.
2. **Claude writes the page specification** in `docs/design/pages/`, on the owner's template, from the merged
   proposal's notes and from what the owner wrote on the design pull request: sections in reading order, field
   keys, required conditions, behaviour when absent, and the template's "Search and publication" section, filled
   from the "Search and answers" part of the notes and from `docs/design/SEO_MEDIA.md`, each line marked decided or
   pending. It also starts the family's lock as a draft in `docs/locks/` (`docs/locks/README.md`). The specification's
   "Data, loading and budgets" and the draft lock's `page` say, before any template is written, what kind of page
   this is, what it reads, what its first HTML holds and what it fetches later, what it does when data is missing,
   what makes its caches stale, and which tests stand for it (`docs/rules/performance.md`, D-103).
3. **Claude maps every field key onto the record schema** and adds one table to the specification:

   | Outcome | Meaning | What follows |
   | --- | --- | --- |
   | Exists | The record already holds it, perhaps under another name | The template reads it; nothing else changes |
   | Derived | It can be computed from what the record holds | A function in the plugin; no new data |
   | New, the maker states it | A real new fact | The schema, the collector's schema and the digest change; the pilot is collected again |
   | New, editorial | Afoi Deli writes it | The schema changes; the text is written in the record's sidecar |
   | Unknown | No source states it | The page shows nothing there. It is never invented |

   The fields the page reads are listed in the draft lock. This step reads the records and not the design, so it
   can begin before the proposal is merged. A listing (a category, a sub-category, a brand, a search, any list that
   grows) gets its mapping here: `afoideli-core/inc/listing/families/<family>.php`, from the starter beside that
   folder, with its PHP test; the lock's `listing.reads` lists the fields the mapping reads.

4. **The schema changes once, in one place.** `lib/content/schemas/` is the contract. `npm run schemas:export`
   writes `schema/` again, and `schema/VERSION` rises when the shape changes, so that the plugin refuses records it
   does not understand. `npm run check` must pass.
5. **Claude writes the template** in the theme, reading the record through the plugin, carries the proposal's
   styles into the theme's own sheets, and takes that page family out of the pack. Shared parts (header, menu,
   footer, enquiry) are not copied: they are the theme's own. The family is written on the shared base,
   `inc/family.php` (`docs/architecture.md`, "How a family is built", D-115): its route, page record, head tags,
   trail, readers and hooks come from there, and its own file holds its model, its words and its view. No text and no number is taken from the proposal:
   content comes from the records. The page's title, description, addresses and structured data are built with the
   template, from the record, and checked with it (D-024): they are not left for a later phase. The template's
   files are listed in the draft lock. The template reads only what the page shows (`docs/rules/performance.md`): a
   listing reads a bounded slice of the listing tables and prints one batch with a plain link to the next; a
   collection or product page bounds its galleries, variant data and related lists. The family gets its suite in
   `tests/wp/suites/`, and it is measured against its budgets.
6. **The owner looks at the preview and answers.** The pull request lists every difference between the built page
   and the proposal, and what the page gives a search engine: its title and description on the pilot and on a
   record that holds little, its headings, and its structured data, and what was measured against the family's
   budgets, with what could not be measured named. A change to what the page shows or how it works is made here. A change to how it looks goes
   back to step 1 for that section only, as a new design pull request; a small correction he can ask of the build
   directly. When he approves, the pull request is merged.
7. **Claude locks the family.** Straight after the merge, in a small pull request of its own: the owner's
   approval is recorded in `docs/DECISIONS.md` with his words, the lock's document is completed on the form
   `docs/locks/TEMPLATE.md`, `npm run locks:pin` fixes it, the owner reads it and merges it. It turns what he has
   just approved into rules for every collection that comes later: what to collect, how the page is laid out, how it
   is published and found (D-017). The lines of its third part were built and checked in step 5, so the lock marks
   them built or verified, not only decided.

## Seeing a page

| What | Where |
| --- | --- |
| The site as it stands, and every proposal | On a computer: `npm run preview`, then `http://localhost:3205/` and `http://localhost:3205/proposals/` |
| A proposal, on a phone | The screenshots at the top of its `NOTES.md`, in the design pull request |
| A build pull request | The preview link in the pull request's comment (`docs/runbook.md`, "Preview in the browser"). It imports the pilot, the test collections and the collections the pull request changes, and opens on the pilot. A proposal is not there |

## Rules that keep it one workflow

- **A design pull request holds one family's proposal and nothing else.** The `Design pull request` check of
  `.github/workflows/check.yml` fails one that changes any other file, or whose proposal lacks `NOTES.md`,
  `index.html` or `en.html`.
- **One page family per build pull request.** It carries the family's specification, its draft lock, any schema
  change and its template. Nothing is specified in one place and built in another. It never changes a proposal.
- **A new look comes from a proposal.** The build does not redesign. What a proposal leaves open, the build settles
  by `docs/rules/design.md` and lists for the owner.
- **One name for a family everywhere.** The proposal's folder, the lock and the branch carry the same slug:
  `docs/design/proposals/tile-collection/`, `docs/locks/tile-collection.md`, `design/tile-collection-gpt`.
- **The pilot first, the catalogue after.** A new field is filled for the pilot collection. The other collections
  get it when they are next collected; until then the page shows its behaviour when absent.
- **A field has one source.** Either the maker's documents or Afoi Deli's own text. The record says which.
- **The pack only shrinks.** A page family leaves `data/` when its template is approved. Nothing is added to it.
  `npm run preview` shows the pack, so it stops showing a family once that family is built.
- **A finished family is locked before the next one is merged.** `npm run check` allows one draft lock at a time.
  Designs can run ahead of that: a proposal has no lock.
- **Every family declares how it loads.** Its page type, what it reads, its first HTML and what comes later, its
  budgets and its tests are in its specification and its lock before its template is written, and `npm run check`
  fails a draft that lacks them (`docs/rules/performance.md`). The three pull requests of a family, the owner's
  approvals and the design-only boundary are as before.
- **A locked family changes only by decision.** A dated entry in `docs/DECISIONS.md` with the owner's words, then
  `npm run locks:pin`. The check fails on a locked file that changed without it. A proposal the owner merges for a
  locked family is such a decision: it is recorded, built, and the lock is pinned again.

## Order

The frame is done: it is the theme's own. The tile collection (`florim-sensiterre`) is built and locked (D-037), and
so are the taps category (D-068), the product sheet for tile products (`florim-sensiterre-modulo-listello`, D-047) and
the tap collection (`fantini-nostromo`, D-058). Then the other families in the order the owner chooses. Each
category has page families of its own: its category page, its collection page and its product page, named after the
category and the kind, such as `tap-product` (D-071).
