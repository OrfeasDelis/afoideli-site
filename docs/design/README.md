# Design documents

Six documents carried over unchanged from `afoideli-wp-theme`, branch `design/home-navigation`, commit `a41491b`
(13 December 2026). They are the owner's working drafts for designing each page together with the fields it needs.

| File | Holds |
| --- | --- |
| `PAGE_SPEC_TEMPLATE.md` | The form for one page family: its sections, the visitor's question, field keys, behaviour when a field is absent |
| `CATALOGUE_FIELDS.md` | Draft 0.2 of the field contract: proposed logical keys, not yet the schema |
| `PILOTS.md` | One collection per category that every design is tried on |
| `SEO_MEDIA.md` | Search, answer-oriented content, pictures and publishing rules |
| `pages/TILE_COLLECTION.md` | The worked example: the tile collection page |
| `pages/SHARED_COMPONENTS.md` | The approved home, contact and shared navigation |

## How to read them here

- **A proposed key is not a field yet.** The fields that exist are the schemas in `lib/content/schemas/`, exported
  to `schema/`. Each page's work starts by mapping the proposed keys onto them (`docs/page-workflow.md`).
- **Where they speak of editing in WordPress Admin or of the Media Library**, D-002 and D-015 of
  `docs/DECISIONS.md` apply until the owner decides otherwise: records are edited in Git.
- **Three links lead to files that stayed behind**: `tools/design/pilots.json`, `SCRAPING.md` and `WORKFLOW.md` of
  that repository. The pilots are listed in `PILOTS.md` itself; scraping is `scraping/README.md` here.

A page specification written or changed from now on is written here, under `pages/`.

## Proposals

`proposals/` holds the designers' proposals, one folder to a page family: the page in Greek and in English on its
pilot's content, the styles it adds, screenshots and `NOTES.md`. A designer model makes one by `AGENTS.md`, and the
owner approves it by merging its pull request (`docs/page-workflow.md`). A merged proposal is the approved look of
its family. A build reads it and never changes it. `npm run preview` shows every proposal at
`http://localhost:3205/proposals/`.
