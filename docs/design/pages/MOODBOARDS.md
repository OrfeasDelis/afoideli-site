# Moodboards

> Since D-218 the owner's interface rules hold here: what they changed is at the end of `docs/locks/moodboards.md`, and wins over
> an older line of this page.

The page where a visitor places material samples, tiles, finishes and products from the catalogue on two boards of
their own, compares them, and takes the exact products among them to the saved list or a quote. Built from the frame
proposal the owner merged (#76, `docs/design/proposals/frame/`: Moodboards, Layout and Material picker), on the data of
the Moodboards index (`docs/moodboards.md`, D-140 to D-145). Lock: `docs/locks/moodboards.md` (draft).

## Compacting (D-211)

On a maker's page «Προσθήκη σε σύνθεση» is a round icon on the card's photograph, with the same words for a screen reader,
in place of the text repeated under every card.

## Identity and status

| Item | Entry |
| --- | --- |
| Page family and visitor task | `moodboards`. "How do these products look together?" Compose, compare, then save or ask about the exact products |
| Routes and languages | `/moodboards/`, `/en/moodboards/`; later pages of the catalogue `/moodboards/page/<n>/`. A board has no address |
| Primary action | Add material; then Save products to list / Request a quote (exact products only) |
| Pilot | None: the whole Moodboards index (180 collections in each language on 19 December 2026). Representative entries: Florim Earthtech (tile samples, exact and visual references), Fantini Nostromo (isolated tap photographs and chips of each model), Antonio Lupi Collage (photo only) |
| Design status | Approved baseline: the owner merged #76 (D-146 records the build's reading of it) |
| Data status | The index of #83 (stacked: this branch is cut from `build/moodboards-data`) |
| Implementation status | Built in this pull request; WordPress test on a disposable SQLite site |
| Approved decisions | D-140 to D-145 (the index, awaiting the owner); the brief of 19 December 2026, section 5 |
| Unresolved, for the owner | D-146 to D-149 (this page's own choices); illustrations (D-143); curated presets (none exist) |

## Layout and information

| Section in reading order | Visitor question | Field keys (from the index) | Required condition | Behaviour when absent |
| --- | --- | --- | --- | --- |
| Studio: the board (left on wide screens, sticky on top on phones) | How do these look together? | each layer's choice `image`, `type`, `labelled`; entry `name`, `brandName` | Script | Without script: a sentence saying editing needs JavaScript; the catalogue below works. An empty board says so and offers the catalogue |
| Studio: caption bar | Which board, how many materials? Undo, redo, arrange, enlarge | — | — | Undo/redo/arrange disabled when they would do nothing |
| Studio: the selected layer's dock | Change its finish, move, resize, restack, duplicate, pin, remove | the layer | A layer is selected | Hidden |
| Panel: H1 «Moodboards», explanation | What is this page? | Interface words (`inc/moodboards.php`) | Always, in the first HTML | — |
| Panel: Board A / Board B, Compare | Which board am I editing? | — | Script | — |
| Panel: Add material, New board | — | — | Script | New board disabled on an empty board; undo brings it back |
| Panel: the board's layers, newest first | What is on it, and what is each? | entry `brandName`, `name`; choice `model`, `component`, `label`; status: exact product, visual reference, collection photo, no longer available | Script | A retired layer says so and stays until removed |
| Panel: scope and actions | What will the list or a quote hold? | the count of layers with `ref` and of the others | A layer exists | Both actions disabled when no layer is an exact product, and the sentence says why |
| Catalogue: H2, count, search form (text, category, maker) | Which collections can I use? | index cards: `name`, `brandName`, `href`, `cover`, `categories`, `photoOnly`, `match` | Always, in the first HTML | «No collections found» with Clear filters |
| Catalogue: one batch of cards, next-page link | — | 24 cards (the route's page) | Always | — |
| Picker dialog (Add material, Replace, a card's +) | Find a material | `GET /wp-json/afd/v1/moodboards` and `/moodboards/<id>` | Script | «No materials found»; a failed request offers Try again |
| Finish dialog | Which other finishes of this model? | the entry's choices of the same `ref.product` (or the same `model`; a surface's collection samples) | Script | «No materials found» when the model has no other |
| Compare dialog | A or B? | both boards, still | Script | — |
| Enlarged board | Edit with more room | the same studio in a full-screen dialog | Script | — |

Wide screens: studio and panel side by side (1.1 : 1), the catalogue below in four, then three columns. Phones: the
board sticky under the header, the panel below it, the catalogue in two columns. Every control is at least 44 px.

## New or changed fields

None in the records. The index gains, per exact choice, `ref.href` (the product page with the selection its family
reads, `?cod=` or `?fin=`), `ref.save` (the saved item's id as that product page writes it) and `ref.name`; per
language, the filters' choices (`facets`); the entry route returns the entry's labelled photograph (`cover`). The
rule's revision rises to 2.

## Relationships and interaction

- **Boards.** Two, A and B, in `localStorage` under `afoideli:moodboards:1`, one key for both languages; nothing
  migrated from the proposal's own key. Never in the HTML. What leaves the browser is exactly this: GET requests to the index's public routes, never a POST; when the page checks saved choices again, one request per collection naming that collection's public choice ids (`<collection>|<choice>`), as opening that collection in the picker would; no layout, no layer or board id, no position, no order, no cookie (`credentials: omit`). The answers are public and cacheable and carry nothing of a visitor. A storage refusal keeps the boards
  for the page's life and says so.
- **Layers.** Each placed choice is a layer with its own id: the same finish placed twice is two layers, each with its
  own finish, place, size, order and pin. x, y and width are shares of the square board, the height the picture's own
  proportion, so a board looks the same at every width, in the enlarged view and in the comparison.
- **Finish editing.** A layer's other finishes are those of the same product (an exact choice), else of the same
  model, else (a surface sample of the range) the collection's other samples. Never another model's finish.
- **Replacement** keeps the layer's place, order and height; **duplicate** places a copy beside it; **pin** fixes a
  layer's place and size (Arrange leaves it where it is); **Arrange** puts the other layers on a grid; **undo/redo**
  keep up to 50 steps of each board for the page's life.
- **Validation on load.** Every saved choice is asked of `GET /moodboards/choices` in the page's language: the same
  choice comes back with that language's words; a choice the index no longer holds is flagged «No longer available» and
  kept, its other layers untouched; nothing is substituted. If the index cannot answer, nothing is flagged.
- **Exact and visual.** Only a choice with `ref` (an exact product configuration, D-142) can enter the saved list or a
  quote. «Save products to list» adds them to the site's saved list (`AFD.saved.store`, D-122 to D-126) with the same
  id, address and selection as their product pages save. «Request a quote» adds them likewise and opens Contact with the
  project request and the list attached (`/contact?type=project&quote=1`, the server's enquiry; test delivery only). The
  sentence above the actions says how many layers are exact products and that the others are visual references that
  never enter a list or quote.
- **Saved filter** of the picker: the saved list's products with a picture, placed as exact products.
- **Keyboard.** Each layer is a button. Arrow keys move (Shift: five times further), + and − resize, [ and ] restack,
  Enter or F2 opens its finishes, Delete removes, Escape deselects, Ctrl/⌘+Z undo, Shift+Ctrl/⌘+Z redo. Every one of
  these is also a button of the dock. Announcements go to a polite live region. Focus returns to the opener when a
  dialog closes.
- **Pointer and touch.** Drag a layer; drag the corner handle of the selected layer to resize it in proportion.
- **Reduced motion.** No transition or smooth scroll.
- **Add to board from the product pages** (D-161 to D-163): on a tile product sheet, a tile collection's chosen
  article, a tap product and a sanitary product, «Προσθήκη σε σύνθεση» / «Add to board» sits with the page's own
  actions (`assets/js/moodboards-add.js`, loaded on those families' pages by this family's file; nothing of theirs
  changes). It opens a small panel: first what the current choice is (an exact product; the parts of one product; a
  visual reference, and why), then «Στη σύνθεση Α / Β», then «Δείτε τη σύνθεση». The current choice is the page's own
  address (D-126), read against the product's record by `GET /wp-json/afd/v1/moodboards/selection`. Without script the
  action is absent.
- **Add to board from a maker's page** (D-165): on `/brands/<slug>/`, each collection card, and below the
  introduction the room shown (a maker of one collection has rooms only), offer the same action for the collection's
  index entry and its default choice (`GET …/moodboards/selection?collection=<id>&preview=1`). It adds to a board,
  never to the saved list.
- **The default choice of an entry** (D-166, the card's `default`): a tile collection's is its field tile's sample
  edge to edge, the index's first choice; every other collection's is its labelled collection photograph, a visual
  reference; one without a photograph keeps its first choice and is reported. It is what a maker's preview places. The
  catalogue card already shows the collection photograph and the picker already lists it first, for every
  collection; the product and finish choices stay in the picker as they are, a product page's «Add to board» is
  unchanged, and a layer already on a board is never replaced by the new default.

## Assets and documents

| Slot | Role | Source | Crop | Alt | Missing |
| --- | --- | --- | --- | --- | --- |
| Catalogue card | Collection photo (labelled), or the matched finish | entry `cover`, `match.image` | 1.35 : 1, cover | the record's alt | No picture: the card keeps its name |
| Layer | The choice: tile sample edge to edge (cover), isolated product (contain, multiplied on paper), chip, detail, labelled collection photo | choice `image` | its own proportion | the layer's button names brand, collection, model, finish and kind | A retired layer greys its picture |
| Picker tile | Same | Same | 1.35 : 1 | Button names the choice and its kind | — |

Pictures carry the store's widths (`srcset`, D-121) from the server: the theme adds them to every route answer.

## Data, loading and budgets

| Item | Entry |
| --- | --- |
| Page type | `list` (budgets of `config/budgets.json`: 300 KB HTML, 75 KB gzip, 0 record queries, 60 queries) |
| Reads | The Moodboards index tables and option (`afoideli_moodboards_find()`, `afoideli_moodboards_facets()`); no record |
| First HTML | H1, explanation, the catalogue's count, form with the index's makers and categories, 24 cards, the next page's link |
| On demand | Entries (24 by default, 48 at most), a collection's choices (24 a page), saved choices' validation (50 at a time) |
| Missing data | Photo-only collections offer their labelled photograph; a card without a picture keeps its text |
| Caches stale when | A Moodboards build is published (`wp afd import`, `retire`, `moodboards build`): the purge empties page caches; route answers carry `X-AFD-Build` and the script sends `v=<build>` |
| Addresses | `/moodboards/`, `/moodboards/page/<n>/` (canonical, indexable at production); `?q=`, `?brand=`, `?category=` are never indexed and point to the first page; a board has none |
| Tests | `tests/wp/suites/moodboards.mjs`, `tests/browser/moodboards.mjs`, `tests/php/moodboards.test.php` |

## Search and publication

| Decision | Requirement |
| --- | --- |
| Visitor intent and identity | Combine materials of Afoi Deli's makers; the page is a list of collections usable on a board |
| Readable structure | One H1 «Moodboards», H2 of the catalogue; cards are links to the collections' pages in the first HTML |
| Metadata | Title «Moodboards · Αφοί Δελή Floor + Bath» (a later page adds «σελίδα n»); description from the index's counts of collections and makers |
| URLs and translations | Canonical self; `hreflang` el, en, x-default (el); later pages pair where the other language's list is as long |
| Options and discovery | Filters and search are never indexed (noindex, canonical to the first page); no board state is public |
| Structured data | CollectionPage with an ItemList of the cards and a BreadcrumbList; nothing sold, no board described |
| Media and performance | Two eager cards, the rest lazy; the store's widths |

## Verification and handoff

See the pull request: the suite's results, the screenshots at 350, 390, 768 and 1440 px in both languages against
`/home/claude/v2-evidence/reference/`, the measurements and every difference from the proposal.
