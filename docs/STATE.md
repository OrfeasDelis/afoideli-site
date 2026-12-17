# State

Updated 2026-12-17 at 23:55 Athens time, on the branch `audit/safe-fixes` (D-114). This file is kept to about a page.
**The history is in [`STATE-LOG.md`](STATE-LOG.md)**: every earlier version of this file, whole and unchanged, with
"Checked, and how", "What the next session needs to know", each family's differences from its proposal, the theme's
notes, the known gaps, and the open questions already answered. A document that cites a section of `STATE.md` finds
it there. Add history to the top of `STATE-LOG.md`; keep this file current.

## Phase

**Phase 1, Foundation.** Its gate: one brand, one collection and its products import on staging, in both languages,
by one command. Met on scratch sites, not on a real staging site: no host and no Polylang Pro licence yet (questions 2
and 5). Phase 2 (verify, retire, redirects) and Phase 3 (page families) are being built ahead of it.

## Done

The foundation: the records and their checks, `wp afd import`, `verify`, `retire`, the redirects, the listing tables
(D-103 to D-107), the enquiry form, the stand (`npm run preview`). The page families, each built, approved and locked:

| Family | Built | Lock (version, last decision) |
| --- | --- | --- |
| Tile collection | D-030 to D-036 | `tile-collection`, v2, D-038 (locked D-037) |
| Tile product sheet | D-041 to D-046 | `product-sheet`, v1, D-047 |
| Tap collection | D-050 to D-057 | `tap-collection`, v1, D-058 |
| Taps category | D-060 to D-067 | `tap-category`, v2, D-106 (locked D-068) |
| Tap product | D-074 to D-089 | `tap-product`, v1, D-090 |
| Tiles category and its looks | D-093 to D-098 | `tile-category`, v2, D-105 (locked D-099) |
| Sanitary category and its sub-categories | D-100, D-101 | `sanitary-category`, v3, D-108 (locked D-102) |
| Sanitary collection | D-109 | `sanitary-collection`, v1, D-110 |
| Sanitary product | D-111 | `sanitary-product`, v1, D-112 |

Bathroom furniture was explored and decided (D-113, `docs/design/explore/furniture.md`); nothing of it is built.

**This branch (D-114), for the owner:** the business and its showrooms as JSON-LD on the home, contact and showroom
pages; a description and Open Graph tags where the pack's pages had none; WordPress's sitemap without users or empty
taxonomies; no user's name to a visitor; two font preloads instead of five; `woocommerce.php` and seven orphaned test
fixtures removed, `npx tsc --noEmit` clean; a test that holds `public/` and the theme's `assets/img/` identical; this
file shortened. Checked: `npm run check`, `php -l`, the import twice and `wp afd verify`, `npm run test:wp`, the pages
of the nine families diffed against `main` (only the font preload lines differ).

## In progress

- **The audit's three workstreams** (D-114 and the two after it), one pull request each, for the owner: "Safe fixes"
  (this branch), "Shared family base" (the nine family files), "Frame, home and search" (out of the pack).
- **The furniture data step** (D-113) is next and not started.

## Next three steps

1. **The furniture data step** (D-113): schema version 5 (furniture `kind` and `mounting`, a second category, a part's
   codes, what is included, a collection's configurations and its palette by part); the digest taught Inda's code
   tables, Cielo's parts, Zebis's parts lines and Street's configurations; the four series digested again; the
   categories listing a unit in both. In its own pull request.
2. **The designer messages rewritten** on that data (#57 closed or replaced), then GPT designs, Claude builds and locks
   the three furniture families one at a time. The points of D-111 (3 and 5) still wait for his word.
3. **Wall panels**, then the rest of the owner's order (D-092); designs can run ahead of builds.

Before launch, the owner answers which setting decides that a page may be indexed (question 18).

## Never checked

No host: nothing deployed, the deploy job never run, DDEV never started. No Polylang Pro: one slug for both languages
is untested, and the English addresses carry `-2` and `-en`. No record is published, so no lock's `publish.requires`
and no production run has held on one. No real phone, Safari, Firefox, touch or screen reader on any family; no
structured-data validator (the JSON-LD is parsed and checked against each page's text); no real email; no `phpcs`.
No designer session has worked from `AGENTS.md`. The digest has not run end to end on the makers' pictures (they are
on the owner's computer). `media:pull` and `media:upload` never moved a real picture from here. For D-114: the block
editor was checked by its users request only, not by editing a post in a browser; no SEO plugin was installed beside
the new head tags. The details, family by family, are in `STATE-LOG.md`, "Not checked".

## Open questions for the owner

Only those still unanswered; numbers as before, so that decisions citing them resolve. The full text of each is in
`STATE-LOG.md`. "Approved as built" means his merge approved it and he has not answered it in words.

2. **Hosting**: host and plan, DNS and mail, how a session reaches the server.
3. **The live site**: admin access and a full backup of afoideli.gr, for the redirect map and the Moodboard articles.
4. **Visibility**: the three repositories are public; the earlier rules say the site's stays private.
5. **Licences**: Polylang Pro; whether the live site's WP Rocket licence can be reused.
6. **Picture masters**: where the 685 MB live for good once the site has a server (before launch: the Vercel store, D-026).
7. **Training crawlers**: allow or block them on pages with the makers' photographs.
8. **Title patterns** of the blueprint, approved as built (D-037).
9. **Session entries awaiting his word**: D-006, D-010, D-017, D-019 (details), D-020, D-024, D-025, D-028 to D-036,
   D-038, D-039, D-040.
11. **The tile collection's field map**: which further facts it carries; sizes in millimetres; pages for a colour or size.
12. **Where the designers run**: Codex or Antigravity, his computer or the cloud, any personal rules file.
13. **A live link to a design** in each design pull request.
14. **The short names in a selection's address** (D-036), as built.
15. **The opening sentence**: the record's `summary` or GPT's wording.
16. **The smallest picture side worth collecting** (tile collection; also 30, 31 and the taps category).
17. **What to look at for each new collection once live** (tile collection; also 30, 31 and the taps category).
18. **Which setting decides that a page may be indexed**: the theme's stage and the server's disagree.
19. **The preview on a phone** did not work for him (13 December); which phone and browser is not known.
20. **A picture for each article** (D-038): a new field and about 92 more files for SensiTerre.
21. **The room photographs following the selection** (D-038).
22. **The tile picture held in view on a phone**: a designer's proposal, if wanted.
23. **Whether Claude designs again** (D-039).
25. **The product sheet's size guides and framing** (D-046). 26. **«cm» on 394 tile sizes stored without a unit.**
27. **The product sheet's title, description and structured data** (D-044). 28. **Its build choices** (D-043).
29. **The tile collection's lock calls the product sheet's lock "not written yet"**: a re-pin of that lock, his decision.
30. **The product sheet's lock**: whether `publish.requires` asks for `media.card`.
31. **The tap collection's lock**: as 16 and 17.
35. **«Μηχανισμός ανάμειξης» and «Βαλβίδα νιπτήρα»** (D-074), GPT's words, not applied.
36. **The reach of the three tap terms** (D-074).
37. **The pilot's ten finish photographs** (D-075): his steps; and the other hand-kept tap products.
38. **The tap product's build choices** (D-076 to D-089), as built.
39. **Tap record data**: Aurelia's English names and types, Fima's finish names in capitals.
40. **The coverage report** (D-091): its place, kinds of item, fields optional by design.
41. **The order of accessories, radiators, mirrors**; `enclosures` has no record (D-092).
42. **Pages that are not categories** (brands, showrooms, home, collections index, spaces, search): laid out and locked, and when?
43. **The pilots of the plan** and where "what to collect" waits (D-092).
44. **The schema and digest proposals** in the three "what to collect" files.
45. **Data questions of the survey**: Flaminia's sizes from drawings, Enjoy and App uncollected, 4Design's decors.
46. **The tiles category's build** (D-093 to D-098), as built; the opening six collections are not added.
47. **The sanitary category's build** (D-100, D-101), as built.
48. **The performance upgrade** (D-103 to D-107): points (a) to (h), among them the host's page cache.
49. **The sanitary collection page's build** (D-109), as built; its budgets still placeholders.
- **The taps category's build** (D-060 to D-067) and **the tap collection's build** (D-050 to D-057), as built.
50. **D-114, new**: (a) the Site Title of Settings, General is the `Organization`'s name in the JSON-LD: set it to
    «Αφοί Δελή Ε.Ε.», with "Afoi Deli Co." as its English string in Polylang, or let the site's settings give it;
    (b) each showroom's `LocalBusiness` is named by its record («Περιστέρι»), and typed `LocalBusiness`, not a narrower
    type; (c) no country, coordinates, logo or picture is stated, since no record holds one; (d) the pages that print
    no description, because no text exists: the home (empty Tagline), contact, the showrooms page, each showroom (its
    `intro` is a placeholder), the brands index and the categories not built. Each needs a text from him, in the
    site's settings or the records.
