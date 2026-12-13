# One page family at a time

How a page goes from the owner's design to a template that reads the records. Every page family takes the same
six steps, in one pull request, tried on its pilot collection (`docs/design/PILOTS.md`).

## The six steps

1. **The owner says what the page should show.** In words, a sketch or a screenshot with notes: each section, what
   a visitor looks for in it, what happens when the information is missing. The page as it stands today is the
   starting point: it can be opened from the theme's pack.
2. **The session writes the page specification** in `docs/design/pages/`, on the owner's template: sections in
   reading order, field keys, required conditions, behaviour when absent, the SEO decisions.
3. **The session maps every field key onto the record schema** and adds one table to the specification:

   | Outcome | Meaning | What follows |
   | --- | --- | --- |
   | Exists | The record already holds it, perhaps under another name | The template reads it; nothing else changes |
   | Derived | It can be computed from what the record holds | A function in the plugin; no new data |
   | New, the maker states it | A real new fact | The schema, the collector's schema and the digest change; the pilot is collected again |
   | New, editorial | Afoi Deli writes it | The schema changes; the text is written in the record's sidecar |
   | Unknown | No source states it | The page shows nothing there. It is never invented |

4. **The schema changes once, in one place.** `lib/content/schemas/` is the contract. `npm run schemas:export`
   writes `schema/` again, and `schema/VERSION` rises when the shape changes, so that the plugin refuses records it
   does not understand. `npm run check` must pass.
5. **The session writes the template** in the theme, reading the record through the plugin, and takes that page
   family out of the pack. Shared parts (header, menu, footer, enquiry) are not copied: they are the theme's own.
6. **The owner looks at the preview and answers.** Changes go back to step 1 for that section only. When he
   approves, the pull request is merged.

## Rules that keep it one workflow

- **One page family per pull request.** A pull request that changes a page also carries its specification and any
  schema change. Nothing is designed in one place and specified in another.
- **The pilot first, the catalogue after.** A new field is filled for the pilot collection. The other collections
  get it when they are next collected; until then the page shows its behaviour when absent.
- **A field has one source.** Either the maker's documents or Afoi Deli's own text. The record says which.
- **The pack only shrinks.** A page family leaves `data/` when its template is approved. Nothing is added to it.

## Order

The frame is done: it is the theme's own. Then the tile collection (`florim-sensiterre`), whose specification is
already drafted in `docs/design/pages/TILE_COLLECTION.md`, then the product sheet, then the other families in the
order the owner chooses.
