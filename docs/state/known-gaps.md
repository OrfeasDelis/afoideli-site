# State: known gaps

The detail behind "Known gaps in what exists" in [`docs/STATE.md`](../STATE.md), moved here unchanged on 22 December
2026 (D-210). Search it for the part you work on. Take a gap out when it is closed.

- **Found by the v2 verification and left for later**, none made worse by v2 (measured on SQLite with free
  Polylang): 365 pages without a meta description, both home pages among them (`settings.json` `seo.description` is a
  placeholder); 21 pages with a head-tag gap (7 term pages without hreflang, 8 `/categories/taps/<brand>/` pages
  without a canonical, 6 language links not mutual); `/categories/tiles/wallpaper/` answers Not found; 12 collections
  and 137 products per language whose families are not built yet are drawn by WordPress's generic template; Nostromo's
  collection and product pages run 102 to 105 queries with 46 whole-record reads and SensiTerre's collection 12,
  against budgets not enforced yet; layout shift of 0.16 to 0.20 on two product pages at 1440 px (D-137); finish names
  with underscores as the records spell them («Desert_Flakes») on a board; 1,271 finishes without a picture are not
  offered by the Moodboards picker (Fima alone 750).

- `afd_finish`, `afd_install` and `afd_function` are registered and empty: no record field is mapped to them.
- Filter values are named by their raw value (`wall`, `slab`), and post type names are English in both languages.
  Greek and English labels come with the theme.
- A category removed from `content/taxonomy/categories.json` keeps its terms. `wp afd retire` handles records only.
- The theme and the plugin both name their functions `afoideli_…`. No name is declared twice today; nothing
  enforces it yet.
- `scraping/README.md` still describes the earlier build. A note at its top says what differs.
- The blueprint is not kept up to date. `docs/architecture.md` is.
- The tile collection's lock marks a search line verified only where a check is recorded here ("Checked, and how"):
  by the build's checks on all 148, or by the independent check of 13 December 2026 on five collections. No
  structured-data validator has been reached.
- Found by the independent check of 13 December 2026 (its numbering):
  1. The page's stage is the theme's (`afoideli_stage()`, `site.stage` of `data/manifest.json`, `review`), not the
     server's. With the server at production and the pilot's record published, in a copy, the page stayed
     `noindex`; only with the manifest's stage at production too was it indexable. The import uses the server's
     (D-008). Open question 18.
  2. With the theme's stage at production, pages the pack still draws can be indexed whatever their record's status:
     `/products/florim-sensiterre-step/` answered 200 with no `noindex` while its record was a draft.
  3. `/en/collections/<id>-2/`, the English post's own slug without Polylang Pro, answers 200 from WordPress's own
     template, with no `noindex` even on staging, its canonical to itself.
  4. `/collections/Florim-Sensiterre/`, in mixed case, answers 200 from WordPress's own template; its canonical points
     to the right address.
  5. English links to pages the theme does not draw yet answer 301 to the Greek page: kronos-talco's six product links
     and its sub-category, florim-i-filati's sub-category. Measured without Polylang Pro.
  7. `CollectionPage.name` is «Name · Brand»; the page shows the two, not that one string.
  9. Alternative texts in the records: English product cards read "Skirting Board, skirting board" and "Step, step";
     the pilot's Greek alt texts end in "Matte", florim-i-filati's say «Ματ».
  10. Right after Polylang is activated, `wp plugin` commands ended silently too, not only `wp theme`; deleting the
      transient `pll_activation_redirect` first avoided it on the second scratch site (cause not proven).
- `npm run locks:check` cannot follow a path into a fixed pair such as `media.portraits`, so the lock names the
  portraits whole and the check cannot see which of their fields the page reads.
- `inc/tile-collection.php` still passes the key `code` (not `cod`) to the range in `afoideli_tc_enquiry_resolve()`,
  and its comments name `code` in two places. It does no harm (the empty colour stops the lookup first), but it is a
  leftover of D-036. Not changed with D-038 either: that pin holds only what the owner asked for.
- Found with D-038 and not changed:
  1. **A record whose colours partly lack a swatch.** Moving to a colour with no swatch, the script keeps the
     picture chosen before under the new name; and where the opening colour has none, the view prints the placeholder
     and no picture can show later. This was so before D-038. No record has that mix today: 146 hold a swatch for
     every colour, kronos-block for none.
  2. **Mutina Din and Mutina Faces & Figures** hold pictures by surface that are not the swatch (7 and 4) and no
     article code, so no surface can be chosen on their pages and those pictures never show.
  3. **On a phone the tile picture is not held in view.** A code chosen far down a long table changes a picture that
     is above the screen (open question 22).
  4. **One file for each picture**, until #70 (D-121) is merged: four smaller widths of each then exist and a swatch
     or a card asks for one that suits it. The textures of a base colour are still fetched when that colour is chosen.
  5. **The Reset button's line** is indented one tab less in the HTML than before, on every page with a range. Space
     only.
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
  open pull requests before it builds and before it pushes. That was not enough: the same evening two sessions wrote
  the tile collection's lock in the same half hour and opened #13 and #14 nine seconds apart.
  Looking cannot see a branch that is still only on a session's machine. The session's advice, not a rule yet: a
  session pushes its branch before it builds, so that the next one sees it; and the owner gives one step to one chat.
  A change to `CLAUDE.md` is his.
- `npx tsc --noEmit` reports 11 errors, ten in `tests/fixtures/` and one in `scripts/media-pull.ts`, all in code
  that came over from the earlier build. It is not part of `npm run check`.
