# The owner's standing decisions, to 2026-11-26

> Carried over unchanged from `afoideli-web/CLAUDE.md` (section 7), as frozen on 2026-11-26. Where a rule names a folder of the Node site (`components/`, `styles/`, `messages/`, `app/`), read it as the reference implementation; `docs/architecture.md` says where the same thing lives in WordPress. A rule changes only on the owner's instruction.

Decisions taken since the move to WordPress are in `docs/DECISIONS.md`, which prevails where the two differ: the agent API and the Node server named below are retired, and the picture store is used only until the site has a
server (D-026).

**No longer as written below** (D-210):

- **Moodboards** is built and locked (D-176). It is not deferred, and its links are in the menu.
- **Navigation and the home** are those of the v2 frame (D-131, D-136).
- **Long listings** have pages with plain links (D-103, D-104).
- **"The repository stays private"** is not how things are: it is public. Which it should be is the owner's to say (open
  question 4).


- Greek and English; Greek at the root, English under `/en`.
- Navigation, as the client typed it: Home page, Brands, Collections, Products, Contact, Moodboard, Showrooms.
- Home opens with a full-width photograph and a centred statement. Product opens with a title row, then the images.
- Technical data sits in one disclosure beside the downloads, on a light ground.
- Showrooms have an index and a page each for Peristeri and Kolonaki.
- Pieces the design system lacks are approved through `SITE_PLAN.md` (`docs/history/`); the design-system artifact stays unchanged.
- **The Material Atelier is ignored for now**: no page, no navigation entry, no link.

Decided since, each in `docs/DECISIONS.md` under its date:

- The demo stays local and the repository private, since the suppliers' photographs are not cleared for publication (2026-11-14 and 15). Replaced on 2026-11-20: the site is hosted on the owner's own server, behind the site password first and open on launch day; the owner states every maker's permission. The repository stays private.
- Category photographs come from the brands' own collections, with a credits page (2026-11-14).
- The Floor + Bath design on every page (2026-11-15). The product page is the sheet; a kitchen composition has no page of its own and its address leads to its collection page (2026-11-15).
- Tile and tap collection pages follow two reference pages, by the record's family (2026-11-19).
- An agent API whose uploads go live only after the owner's approval, and a password for a hosted copy (2026-11-19).
- The owner's answers of 2026-11-20, 21 and 22: the site launches in Greek and English; enquiries go by email to his inbox, nothing kept; catalogue changes after launch through the agent on the server, each approved change also saved to the private repository; the Moodboard link removed until it is built; empty sub-categories hidden, empty main categories kept at the end of Home's grid, each opening an enquiry; an About page, built once his text and photographs arrive; the Octo X configurator inside its collection page; the tile colours band light; the showrooms' structured data once their facts are confirmed; the family layouts and the punch list of section 3; and tracking with a consent banner for Google and Meta, which replaces the earlier "no statistics" (2026-11-22, 16:25).
- The cleanup (his 36 answers of 2026-11-22): the search says when it finds nothing, has a results page and reads everyday Greek with a synonyms list he edits, and its list is fetched on first use, not carried by every page; technical tables scroll in their own box and listings are two across on phones; figures as printed in both languages; one name for one action («Κλείστε ραντεβού», «Αίτημα»); the brand pages and Home's tiles from the records in review as at launch; the four hand-kept collections; coverage of the server-side code as a step of the gate; this file adopted as corrected, then frozen.
- One styling layer (2026-11-26, "Merge into one"): the first system's components are drawn only as Floor + Bath, and changes to the two Claude Design projects are no longer imported.

Readings that still await the client's confirmation; do not treat them as decided:

- The exceptions to the first system's rules that came with Floor + Bath (2026-11-15) and with the collection pages by family (2026-11-19), now in section 3.
- The logo carries the Home item; there is no text item for it. About has no page and no link yet (it waits for his text).
- Showroom and company values are shown as recorded from afoideli.gr with status `review`, not as `[PLACEHOLDER]`.

Deferred; none ships, and a page not yet built is named without a link (`/soon`, which every link list filters out, answers Not found): The Material Atelier; the `/products` index and Moodboard; pagination of long listings; the WordPress adapter (the agent API took its place). Built since and no longer deferred: English, sending enquiries, the sitemap and indexing, a showroom's structured data, the Privacy page's route and links (shown once the owner's notice exists). On the launch list (`docs/launch-list.md`), not deferred: About, the consent banner and the Cookies page with the tracking (2026-11-22), deployment. Not supplied: a favicon (the owner has one; it has not reached the repository); do not derive one.

