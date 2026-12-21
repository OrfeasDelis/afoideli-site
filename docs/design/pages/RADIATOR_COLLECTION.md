# Radiator collection page

The page of a collection of radiators (`category: radiators`): its photographs, its finishes (TERRE's five glazes) one
at a time, its heating bodies side by side with the facts their versions share and a link to each version's page, the
collection's other products grouped by their printed type, every printed code and the collection's files. Designed by
GPT on Tubes TERRE (`docs/design/proposals/radiator-collection/`, merged by the owner within #104 to #108) and built in
the pull request of the branch `radiator-collection-build` (D-199 to D-201).

## Identity and status

| Item | Entry |
| --- | --- |
| Page family and visitor task | `radiator-collection`. See the material and its finishes, tell the heating bodies apart (with or without a towel rail, and how wide), open the right product's page, and ask about a finish or a file |
| Routes and languages | `/collections/<slug>/` and `/en/collections/<slug>/`, for every collection record with `category: radiators` |
| Primary action | Open the right radiator's page (a link per version of each body); then ask about a finish (`?col=`) or a file (`?doc=`) |
| Pilot | Tubes TERRE, `tubes-terre` (11 products: 3 radiators, 3 shelves, 2 towel rails, 3 thermostats) |
| Design status | Approved: the v2 proposal, merged by the owner, within his brief "Orfeas has approved the designs. No further design confirmation is needed for these seven collection templates" (D-180) and "Start building the 5 new collection templates" (21 December 2026) |
| Data status | The pilot's records are the digest's, as before, with one new field: the collection's `bodies` (D-200), Afoi Deli's grouping of the three radiators into two bodies. Nothing of `scraping/_research/2026-12-20/tubes-terre/` (status `source-review`) is mapped beyond that: see "Decided by the build", 6 |
| Implementation status | Built on a disposable WordPress (SQLite, free Polylang); see the pull request |
| Products | There is no radiator product family yet. Each product links to its page as it stands today (drawn by the pack); no product page is built here |
| Approved decisions and open points | D-199 (the build), D-200 (the bodies), D-201 (Add to board on the selection route). Everything marked **awaiting the owner** below |

### Decided by the build, for the owner

Each is a safe, reversible choice the proposal or the rules left open; each is listed in the pull request.

1. **The headings are the family's, not TERRE's.** The proposal's «Με ή χωρίς πετσετοκρεμάστρα» / "With or without a
   towel rail" and «Υαλώματα τερακότας» / "Terracotta glazes" describe TERRE only; one template draws every radiator
   collection. The finishes' heading is the record's own group word («Υαλώματα» / "Glazes", `colours[].group`); the
   bodies' heading is the family's «Τα σώματα» / "The radiators"; the accessories keep the proposal's «Προαιρετικά
   εξαρτήματα» / "Optional accessories" (and «Προϊόντα» / "Products" on a collection without bodies). **Awaiting the
   owner.**
2. **The finish the page opens on** is the one the card's caption names by its code and name, else the first of the
   record (TERRE: Vitreous White). The proposal opens on Ocean Blue; no record field names a featured finish. **Awaiting
   the owner** (the proposal's question 1).
3. **A finish's setting photograph** is a photograph of the collection whose caption is the finish's printed code and
   name («S570 Bark Brown»), the natural material collection's rule (D-187). TERRE's photographs carry no caption today,
   so every finish shows the maker's sample from the colour chart, labelled «Δείγμα του κατασκευαστή» / "Maker's
   sample". The proposal's associations rest on Tubes's file names, which the research itself calls "not confirmed
   combinations" (`mediaNote`), and its "Needs a field" leaves the approval to Afoi Deli: the captions are one line each
   in the sidecar once he approves them. **Awaiting the owner.**
4. **The heating bodies** are a new editorial field (`bodies`, D-200): which products are one radiator, under the name
   the maker prints, with a short note (TERRE Electric «Χωρίς πετσετοκρεμάστρα» / "Without towel rail"; TERRE Bathroom
   «Με πετσετοκρεμάστρα» / "Towel rail included"). Each body shows the key facts all its versions share, as printed
   («Διαστάσεις L (cm), μαζί με την κρεμάστρα πετσετών 26,0»), and the picture of the first version that has one. TERRE
   Electric has no picture of its own (its record's card is empty): its column shows the theme's pending frame, so that
   the two columns stay aligned. **Awaiting the owner** (the proposal uses the collection's card there).
5. **The other products** are grouped by their printed `type` («Ράφι», «Κρεμάστρα πετσετών με άγκιστρα»,
   «Θερμοστάτης»), in the order the bodies' versions name them as related (the maker's order of what goes with them),
   then by name. Each group shows the picture of its first product that has one. The proposal's group headings
   («Ράφια», «Θερμοστάτες») and its notes per group (dimensions, "for both models") are not in any record: not built.
6. **The research is not mapped further** (D-200, 3). Its projection from the wall (140 and 220 mm), the two Bathroom
   code patterns, the accessories' dimensions, the glaze-to-photograph associations, the extra photographs and the
   document ids are all `source-review` evidence from GPT's reading of Tubes's files (D-179, pull request #102, not
   merged). The records keep what the digest wrote; the sidecar's road for a code confirmed against the printed sheet
   (`code.confirmed`) needs the owner's own check. The page therefore prints the Electric's code and no Bathroom code,
   and no projection. **Awaiting the owner.**
7. **Add to board** on a finish places the product that carries the finish (TERRE Electric) in that finish, through the
   Moodboards selection route (D-160, D-201): the collection's own colours are not choices of the Moodboards index when a
   product's finishes show the same samples. No file of the Moodboards lock changes.
8. **No count of glazes, units or watts is written by the page**: the opener's facts line is the record's `facts`.

## Layout and information

Reading order; one template for every collection of the family. Classes are the proposal's (`.study`, `.s-*`, `.tr-*`)
with `.rc-link`, `.rc-row` and `.rc-save` for the product links; the page's root is `main.rc`.

| Section in reading order | Visitor question | Field keys | Required condition | Behaviour when absent |
| --- | --- | --- | --- | --- |
| 1. Trail | Where am I? | `category`, `name` | Always | – |
| 2. Opener (`.s-opening`) | What is this and who makes it? | `brand` (linked), `name` (the one H1), the photographs: `media.hero`, `media.card`, `media.portraits`, `media.wide`, `media.gallery`, each file once, with its caption and credit; `summary`; `facts[]`; the jump to `#range` | Always | No photograph: the pending frame. One: no arrows, no counter. No summary, facts or finishes: that line is left out |
| 3. Finishes (`#range`) | What does each finish look like? | `colours[]` documented: `name`, `note` (the code), `swatch`, `group`; a setting photograph by caption (3) | One documented colour | Section left out. A finish without a sample: the pending frame and no board action |
| 4. The radiators (`#models`) | Which body, with or without a rail? | `bodies[]`: `name`, `note`, `products[]` → each product's `name`, `slug`, `keyFacts`, `media.card` | One body with a published product | Section left out |
| 5. Accessories (`#extras`) | What can I add? | The other products of the collection: `type`, `name`, `slug`, `media.card`, `related` (order) | One product outside the bodies | Section left out; a group without a picture shows the pending frame |
| 6. References and files (`#references`) | What code, what document? | Each shown product's key fact «Code»; `downloads[]` | A code or a file | Each part left out on its own; section left out with neither |
| 7. Request band | How do I follow up? | Shared (`views/enquiry-band.php`) | Always | – |

## Behaviour

- **The finishes** are native radios (`name="tr-glaze"`) with every view in the HTML. Without script every view is
  printed one after another, each with its name, code and actions, and the radios are hidden (they would change
  nothing); with script the radios show and only the chosen view stays. `?col=<id>` opens on that finish; the choice is
  kept in the address without a new history entry.
- **Ask about this finish** is a plain link to `?col=<id>#enquiry`; with script it fills the band.
- **Add to board** (D-201) asks `GET /wp-json/afd/v1/moodboards/selection?product=<id>&sel=?fin=<finish>`; then board A
  or B. Hidden without script or where the language has no Moodboards build.
- **Save**: each product link has the saved list's toggle (`SaveToggle`, kind `model`, the product's own page). It
  names the product only: never a finish or an accessory with it.
- **The photographs**: one at a time, arrows, swipe, keys, the count and the full-frame viewer (the natural material
  collection's script on the same markup).

## Query parameters of a choice

| Key | Names | Where |
| --- | --- | --- |
| `col` | A documented colour of the collection, by id | The page (opens on it) and the request band («Tubes TERRE · Ocean Blue · S758») |
| `doc` | A file of the collection, by its key (`afoideli_family_file_key()`) | The request band («Tubes TERRE · Τεχνικό φύλλο TERRE (αγγλικά) (PDF)») |

Any other query, or two keys, names nothing in the band. The canonical address drops every query.

## Heading outline

| Level | Greek | English |
| --- | --- | --- |
| H1 | The collection's name (TERRE) | The same |
| H2 | The colours' group («Υαλώματα») | The colours' group ("Glazes") |
| H2 | Τα σώματα | The radiators |
| H3 | Each body's name (TERRE Electric, TERRE Bathroom) | The same |
| H2 | Προαιρετικά εξαρτήματα (Προϊόντα without bodies) | Optional accessories (Products) |
| H3 | Each printed type | The same, in English |
| H2 | Κωδικοί και αρχεία | References and files |

## Labels

The family's interface words are `afoideli_rc_labels()` in `inc/radiator-collection.php`; content never comes from
there. Shared words (the trail, Download) are the site's messages.

## Pictures and their alternative text

| Slot | Picture | Alternative text |
| --- | --- | --- |
| Opener | The collection's photographs, each once | The record's `alt` |
| A finish's view | Its setting photograph where a caption ties one, else its sample | The photograph's `alt`; the sample: maker, collection, name and code |
| A finish's radio | Its sample | Empty: the label names it |
| A body | The card of its first version with one | The product card's `alt` |
| A group of accessories | The card of its first product with one | The product card's `alt` |

## New or changed fields

| Field | Who writes it | Why |
| --- | --- | --- |
| `bodies[]` on a collection (`name`, `note`, `products`) | The sidecar's `bodies`, by product slug; the digest writes ids (`scripts/lib/digest/bodies.ts`) | Which products are one radiator (D-200). Integrity: each product the collection's, in one body, once (`lib/content/integrity/bodies.ts`) |

## Field map

| Kind | Fields |
| --- | --- |
| Exists | `name`, `brand`, `category`, `summary`, `facts`, `colours[]` (`id`, `name`, `note`, `swatch`, `group`, `status`), `media.*`, `downloads[]`, `enquiry.types`; each product's `name`, `slug`, `type`, `keyFacts`, `media.card`, `related`, `finishes` |
| Derived | A finish's setting (caption = code + name); a body's shared facts; the accessory groups (printed type) and their order (`related`); the product a finish is placed on a board with (`finishes`); the codes (key fact «Code») |
| New (editorial) | `bodies[]` (D-200) |
| New (maker) | None in this build. Awaiting the owner: projection, Bathroom code patterns, accessory dimensions (the research) |
| Unknown | Heat output, room sizing, cable length (the research's gap 3): never shown |

## Data, loading and budgets

| Item | Entry |
| --- | --- |
| Page type | `collection` |
| Reads | The collection's record; its brand's term; the published product posts of the collection (one query), their uids (one meta query) and their records (one query of the records table, at most 60) |
| First HTML | Everything the page shows; nothing on demand |
| Budgets | The page type's (`config/budgets.json`): three record queries at most; this page makes two |

## Search and publication

- Title: the record's `seo.title`, else «TERRE · Tubes · Αφοί Δελή»; description: `seo.description`, else `summary`.
- Canonical: the page without query; `hreflang` el, en, x-default.
- Structured data: a CollectionPage about the collection and its maker, with an ItemList of the products the page links,
  by name and page, and the trail. No Product, Offer, price, rating or code.
- The answers in the first HTML: who makes it (opener), what each finish looks like (views), which body has a towel
  rail (the bodies' notes and the versions' names), how wide each is (the shared facts), what goes with them
  (accessories), which code (references).
- `noindex` while the record is not published (the base's rule).

## Sparse records to test on

The acceptance suite adds `zz-test-radiator-sparse`: one colour without a sample, no bodies, no files, no products.

## Verification and handoff

`tests/wp/suites/radiator-collection.mjs` (the pilot in both languages, the band's answers, the sparse record, the
budgets); `npm run check`; the screenshots and the browser checks listed in the pull request. What was not run is
listed there as not run.
