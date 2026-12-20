# Tap collection page

## v2 (D-182): the redesign of pull request #109

The owner merged GPT's v2 design of this family, pull request #109 (Fantini Nostromo), and answered three questions
for its build (D-182). **This section holds over every section below where they differ.** The approved design is
`docs/design/proposals/tap-collection/`; its notes' section 3 is the section table of v2, and the lock's part 2 holds
the layout as built.

### Field map, v2

| Field | Outcome | Where it comes from |
| --- | --- | --- |
| The featured model and finish | New, editorial | `featured: { product, finish }` on the collection record, written by the sidecar's `featured`; integrity rule 2 holds both. Nostromo: E013B in Matt British Gold PVD |
| The featured model's code in each finish | Exists | Its product's `finishes[].note` |
| Its built-in part | Exists | Its product's `scope.included` («Built-in piece») |
| Its photograph in a finish | Exists where the product's `finishes[].image` names a cleared picture of its gallery; Unknown otherwise | Only Chrome for E013B today: the other ten come in a data pull request from the owner's archive (D-182). Until then the finish's own sample |
| The model's short mark (E013B, 1804F) | Derived | The last part of its finish codes, where every code prints three parts with the same last part; else the reference |
| The opener's facts line | Exists, derived | The collection's `keyFacts` «Material», and the count of its finishes |
| The new room scenes and their captions, the linked installation photographs | Unknown here | In the owner's archive; a data pull request with their rights, captions and links. Until then the record's own photographs, the room first |
| The two Nostromo Small references | Not built | The owner chose to keep them in the grid until Fantini answers (D-182) |

### Decided by the build, for the owner

- A finish without a photograph of the featured model shows the finish's sample as a large round, with the alternative
  text «Δείγμα φινιρίσματος · …»; the board places the route's answer for that model and finish (the finish chip,
  exact).
- A collection without `featured` shows its finishes as samples with their names, with no choice (Zucchetti, Fima,
  Treemme today).
- A later model group of two or more takes two columns (Nostromo's «Άλλα είδη» holds E895 and G995).
- The card's photograph caption («Στη φωτογραφία · Chrome») stays in the HTML, hidden, as the proposal draws it.
- The model dialog keeps request, board and copy; the save stays on the card (product-only Save).
- The shared request band keeps its heading «Το αίτημά σας»: the proposal's «Να το δούμε μαζί;» is the frame's
  band, another lock's scope.

### Tests that stand for the family, v2

`tests/wp/suites/tap-collection.mjs`, and `tests/browser/selection-flow.mjs` adapted to the v2 markup.

## Product choices (D-125)

Keep the collection and finish controls for browsing. Save or enquire from a specific model with its chosen
finish. Keep file requests and the general form available without a collection attachment or “About” chips.

## Catalogue update (D-124)

Carry a matching finish through the card, preview, link and save. Use its own photo where supplied. Keep the
original article when the finish is ambiguous and keep separately sold parts distinct. Leave out redundant
selectors.

The shared rules in `FRAME.md` and this update govern differences with earlier versions.

## Visibility update (D-123)

Use the localised type and model as the card name with the original manufacturer reference on its own line. Keep
the fitting identifiable in the saved list. Use the shared contrast and action hierarchy.

The shared rules in `FRAME.md` and this update take precedence over earlier layout descriptions.

The page specification of the tap collection family, step 2 of `docs/page-workflow.md`. Written on 14 December 2026
from the approved proposal, GPT's, in `docs/design/proposals/tap-collection/` (pull request #17, D-040), on the form of
`docs/design/PAGE_SPEC_TEMPLATE.md` and in the shape of `docs/design/pages/TILE_COLLECTION.md`. One template draws every
collection whose record has `category: taps` (6 of the 180 collection records, D-050). It was built in the same pull
request (steps 3 to 5, pull request #24), by a builder who read this, the proposal, the draft lock `docs/locks/tap-collection.md` and the
records.

Where this document and the proposal's page disagree, this document says why. Where it says "pending", the owner has
not decided, and the build does what is written here until he does.

## Identity and status

| Item | Entry |
| --- | --- |
| Page family and visitor task | A tap collection: see what it is and who makes it, see its finishes, find which models come in a finish, a mounting and a spout projection, read each model's code in each finish with the part built into the wall, and ask about the exact fitting |
| Routes and languages | `/collections/<slug>/` in Greek, `/en/collections/<slug>/` in English. The pilot: `/collections/fantini-nostromo/` |
| Primary action | «Δείτε τα μοντέλα (N)» / "Explore models (N)" in the opener; «Ζητήστε πληροφορίες» / "Enquire" in a model's details |
| Pilot | Fantini Nostromo, `content/collections/fantini-nostromo.json`, and its 42 products (`docs/design/PILOTS.md`) |
| Design status | Approved: pull request #17 merged on 14 December 2026 on the owner's instruction (D-040) |
| Data status | No new field: the proposal needs none (its notes, part 6), and the build added none. The schema did not change |
| Implementation status | Steps 2 to 6 built on 14 December 2026 on the branch `tap-collection-build`, pull request #24 (D-050 to D-057): `inc/tap-collection.php`, `views/tap-collection.php`, `assets/css/tap-collection.css`, `assets/js/tap-collection.js`, and small additions to the router, the request band's resolver and `functions.php`. Approved: pull request #24 merged by the owner on 14 December 2026 (D-058). Locked: `docs/locks/tap-collection.md` |
| Last reviewed | 14 December 2026, after pull request #24 was merged into `main` (D-058), for the family's lock |

### Decided by the owner

Each is an entry of `docs/DECISIONS.md`, with his words. They hold over anything below.

- **The build, as built (D-058).** He merged pull request #24 on 14 December 2026 at 21:09 Athens time and wrote
  "merged". His merge approves the page as built. The points below that he did not answer in words stay his to change.
- **GPT's design (D-040).** "I need the product merge from the gpt suggestion for the single tile product, and the
  faucets from the gpt as well merged. Afterwards we build the specific faucet layout product page anew in another
  session" (14 December 2026, 16:59 Athens time). Then, after the designs and pull request #22 were merged: "ok i
  merged, build those" (19:08 Athens time).
- **The tap product sheet is designed later (D-040).** This page links each model to the product's existing address;
  it does not draw a product's page.
- **Product data is edited only in the repository (D-021).** Head tags and structured data are built with the template
  (D-024); the search rules are part of the design method (D-025).

### The proposal's questions, and what the build does

The proposal's notes (part 8) asked the owner two questions. He has not answered them in words; his merge of #24
approved what the build does (D-058), and each stays his to change.

1. **The opening mix of models.** The proposal hand-picked the first eight washbasin models for variety and says Afoi
   Deli should choose them. The build takes no order from the proposal: it shows each group's printed types in turn,
   the type with the most models first, by name within a type (D-051). The first eight Nostromo cards are eight
   different types. Pending: an editorial order needs a field (`order` exists in the product schema and no tap
   product holds it).
2. **The designer credit on each model.** Kept on each model, in its details, as the proposal shows. The collection's
   own credit (`keyFacts`, «Σχεδιαστής») is not shown on the page, as the proposal shows.

### What the proposal replaced

| Today's page (the pack's «fittings» layout, pilot only) | The approved page |
| --- | --- |
| The bathroom photograph over the whole width, then the introduction | The close view of the mixer beside the introduction; the bathroom one swipe away |
| A row of finish dots under every model | The collection's finishes once, as a choice that filters the models |
| Products listed by use, each with its own finish dots | The same groups, with a finder (type, mounting, projection, finish, code) and each model's own table of finishes and codes |
| Only the pilot drawn; the other five tap collections a plain WordPress post | All six from one template |
| No structured data | Built with the template (D-024) |

## Layout and information

The sections in reading order. "Record" paths are of the collection record unless they say "product". "Absent" says what
happens when a piece is missing. The phone layout is the proposal's at 390 px; the wide layout from 1051 px.

### 1. Breadcrumb

| | |
| --- | --- |
| Shows | Αρχική › the category › the collection's name |
| Reads | `category`, `name` |
| Absent | Never: `category` is required |
| Note | The record's `sub` is not shown: for every tap record it is the maker («fantini»), which the line above the name already gives; the proposal's trail leaves it out (D-051) |

### 2. Opener: photographs and introduction (`.nt-intro`)

**Photographs.** `media.card` first (the close view of a fitting), then `media.hero`, every `media.portraits[]`,
`media.wide` and `media.gallery[]`, leaving out a picture with no file and one whose file an earlier one showed. A
horizontal track that snaps; thumbnails, arrows and «01 / 02» when there are two or more; a tap opens the full frame in
a dialog. The caption bar shows the photograph's `caption` where the record holds one (no tap record does today); the
thumbnails are named by the photograph's alt text. The first photograph loads at once, the rest lazily. No photograph:
the theme's dot grid with «Εικόνα σε αναμονή».

**Introduction.** Show the maker linked to its brand page and the category above the `name` as `h1`.
Include `summary` as one sentence when available.

**Finishes (`#finishes`).** «Φινιρίσματα (N)», N the count of `colours[]`. Each finish: its `swatch` in a round frame,
its `name`, and its mark where the models print one (D-052). «Όλα» first. Choosing one filters the models and is kept in
step with the finish filter below. Where no model of the collection lists a finish (Treemme Aurelia), the finishes are
shown as a list of names and cannot be chosen. A finish without a swatch shows the dot grid in its disc.

**Action.** «Δείτε τα μοντέλα (N)» links to `#products`, where N is the number of models shown.

| Absent | What happens |
| --- | --- |
| `summary` | The sentence is left out |
| `colours` | The finishes section is left out, with its page link |
| No model | The primary action and the models section are left out |

### 3. Page links

«Σε αυτή τη σελίδα»: Φινιρίσματα, Μοντέλα, Αρχεία. Each only when its section shows; the row only when two or
more remain. The theme's sticky row (`SectionNav`).

### 4. Models (`#products`)

**Heading.** «Μοντέλα N», N the models shown after the filters.

**The finder** (script only; hidden without it). A code search («Αναζήτηση κωδικού»), then up to four selects. A select
is offered only when the models hold at least two of its values (`docs/rules/content.md`, filters).

| Filter | Values | Read from (product) |
| --- | --- | --- |
| Τύπος | The model's group's mixers or spouts where the group holds both («Μπαταρίες νιπτήρα», «Στόμια νιπτήρα»), else the group itself («Ντους», «Άλλα είδη») | `use[0]` and the printed type `type.en` («… mixer», «… spout») (D-051) |
| Τοποθέτηση | Επιτραπέζια, Επίτοιχη, Δαπέδου, Οροφής | The key fact «Mounting», else the type where it names one («Ceiling-mount washbasin spout»). Never «Built-in» or «Free standing» |
| Προβολή στομίου | Each printed value once, in numeric order («11,5 cm» … «25 cm») | The key fact «Spout projection», as printed |
| Φινίρισμα | The collection's finishes | `colours[]`; a model matches where its own `finishes[]` lists the finish |

The code search ignores spaces, dots, «+», «-» and «/», and matches a model's name, each of its finish codes, and the
built-in part with a code. «Καθαρισμός» clears every choice. A line under the finder counts the matches while a choice is
made, and says which finish the model photographs show where every model's picture shows the same finish (D-052). No
match: «Δεν βρέθηκε μοντέλο με αυτές τις επιλογές.»

**Groups.** One `h3` per use, in this order: Νιπτήρας, Μπιντέ, Μπανιέρα, Ντους, Κουζίνα, then «Άλλα είδη» for a model with
no `use`; the words are the site's (`site.collection.uses`). Each group shows its first eight, then «Εμφάνιση όλων (N)»;
without script every model shows. A group of one or two models stands half wide beside the next from 1051 px.

**A model card** (`li.nt-item`). The product's `media.card` (1:1, contained, multiplied onto its ground); its `name` as
`h4`, a link to the product's page; its printed `type`; its «Προβολή στομίου» (else its «Μήκος στομίου») with the
record's own label; the save toggle. Under it, a disclosure: «N φινιρίσματα», holding the built-in part («Εντοιχιζόμενο
τμήμα 4400M111A», from `scope.included`), the waste and the designer (key facts «Waste», «Designer»), and a table: each
finish of the model with its code (`finishes[].name`, `.note`). The table's second column is «Εξωτερικό τμήμα» where the
model includes a built-in part, else «Κωδικός <maker>». With script, the disclosure becomes a button that opens the
model's details; while a finish is chosen it shows that finish's code. A model with no picture is a line of its name
with its save button. A model with no finish, no part, no waste and no designer has no disclosure.

### 5. A model's details (the dialog `#quick`)

The model's picture with «Στη φωτογραφία · <finish>» where the record says which finish its picture shows; its type as
the title; its name, a link to its page; its projection, waste and designer; a select of its own finishes, with the
swatch; its code in that finish and its built-in part; «Ζητήστε πληροφορίες» and «Αντιγραφή». Opening it on a chosen
finish selects that finish. Changing the finish here does not change the filters. Escape or «Κλείσιμο» returns focus to
the card.

«Ζητήστε πληροφορίες» carries the model and finish (`/products/<slug>?fin=<finish>`, D-054) into the
request band without changing the visitor's message. «Αντιγραφή» copies the model details, finish and
applicable codes. If the clipboard is unavailable, show the selected text in a field.

### 6. Details and files (`#documents`)

«Στοιχεία και αρχεία». A disclosure «Τεχνικά στοιχεία» holding every line of `facts[]`, in the record's order, and the
`technical` table where the record holds one (no tap record does today). Each file of `downloads[]`: its label, its
type and source; «Αίτημα» for a file on request (`?doc=<key>#enquiry`, the tile collection's key), «Λήψη» where the
record holds the file. A file request carries the file reference separately from the message.
Absent: no facts, no table and no file leave the section and its page link out.

### 7. Showrooms

The tile collection's block, unchanged: «Δύο προορισμοί στην Αθήνα», «Showrooms», «Κλείστε ραντεβού».

### 8. The request band (`#enquiry`)

The shared band reads «Το αίτημά σας» / “Your enquiry”. It accepts a verified model, finish or file from
a specific request. Opening the form alone attaches nothing.

## Query parameters of a choice

The page's own address keeps the finder's choices, so that a reload, Back and the language links keep them. They are
read only by the script; the server sends the same page whatever the query, canonical to the address without one.

| Key | Holds | Example |
| --- | --- | --- |
| `fin` | A finish's id | `fin=matt-british-gold-pvd` |
| `typ` | A type | `typ=basin-mixer` |
| `mnt` | A mounting | `mnt=wall` |
| `prj` | A projection's key: the printed value in lower case, every other run of characters one «-» | `prj=20-cm`, `prj=18-5-cm` |
| `cod` | The code searched, cleaned as the search cleans it | `cod=50P6E013B` |

A value the page does not offer is ignored. The keys are the site's short keys (D-036, D-056); the proposal's notes
wrote `finish`, `kind`, `mount`, `reach` and `ref`. The proposal's review example opens as
`/en/collections/fantini-nostromo/?fin=matt-british-gold-pvd&typ=basin-mixer&mnt=wall&prj=20-cm#products`: five models.

## Heading outline

```
h1  Nostromo
  h2  Φινιρίσματα (11) / Finishes (11)
  h2  Μοντέλα 42 / Models 42
    h3  Νιπτήρας 39 / Washbasin 39 (one per group)
      h4  one per model: 42021804F, 5002E010B+4400M111A, …
  h2  Στοιχεία και αρχεία / Details and files
  h2  Showrooms
  h2  Το αίτημά σας / Your enquiry
  h2  Το αίτημά σας / Your enquiry (visually hidden)
```

The details dialog has no heading of its own in the outline (its title is a paragraph), as the proposal draws it. A
section left out takes its heading with it.

## Labels

Interface words, the same on every page of the family, from the proposal's "Wording for review" table and its pages.
Content (names, types, codes, facts, finish names, the alt texts) comes from the records.

| Where | Greek | English |
| --- | --- | --- |
| Photographs | Φωτογραφίες της συλλογής / Μεγέθυνση εικόνας | Collection photographs / Enlarge photograph |
| Photographs | Προηγούμενη φωτογραφία / Επόμενη φωτογραφία / Κλείσιμο | Previous photograph / Next photograph / Close |
| Missing picture | Εικόνα σε αναμονή | Image pending |
| Save | Προσθήκη στη λίστα επιλογών / Αποθήκευση / Στη λίστα | Add to shortlist / Save / Saved |
| Finishes | Φινιρίσματα / Φινίρισμα / Όλα | Finishes / Finish / All |
| Actions | Δείτε τα μοντέλα (N) | Explore models (N) |
| Page links | Σε αυτή τη σελίδα: Φινιρίσματα / Μοντέλα / Αρχεία | On this page: Finishes / Models / Files |
| Finder | Μοντέλα / Αναζήτηση κωδικού / Καθαρισμός | Models / Find a code / Clear filters |
| Finder | Τύπος / Τοποθέτηση / Προβολή στομίου | Type / Mounting / Spout projection |
| Types | Μπαταρίες νιπτήρα / Στόμια νιπτήρα (and the same for μπιντέ, μπανιέρας, ντους, κουζίνας) | Basin mixers / Basin spouts (and bidet, bath, shower, kitchen) |
| Mounting | Επιτραπέζια / Επίτοιχη / Δαπέδου / Οροφής | Deck-mount / Wall-mount / Floor-mount / Ceiling-mount |
| Finder | μοντέλο / μοντέλα / N φινιρίσματα | model / models / N finishes |
| Finder | Οι φωτογραφίες των μοντέλων δείχνουν το φινίρισμα <finish>. | Model photographs show the <finish> finish. |
| Finder | Δεν βρέθηκε μοντέλο με αυτές τις επιλογές. | No models match these choices. |
| Groups | Εμφάνιση όλων (N) / Εμφάνιση λιγότερων; the group names are `site.collection.uses` | Show all (N) / Show fewer |
| Details | Στη φωτογραφία · <finish> / Κωδικός <maker> | Shown in <finish> / <maker> code |
| Details | Ζητήστε πληροφορίες / Αντιγραφή | Enquire / Copy details |
| Details | Τα στοιχεία αντιγράφηκαν. / Επιλέξτε το κείμενο για αντιγραφή. | Details copied. / Select the text to copy. |
| Files | Στοιχεία και αρχεία / Τεχνικά στοιχεία / Αίτημα | Details and files / Technical data / Enquiry |

The types for bidet, bath, shower and kitchen, and «Μήκος στομίου» (read from the record's own label), are the build's:
the pilot has none of them. «Εξωτερικό τμήμα» and «Εντοιχιζόμενο τμήμα» are the record's own words (`scope.included`).

## Pictures and their alternative text

| Kind | Where | Alternative text | Source |
| --- | --- | --- | --- |
| Collection photograph | The opener | The record's `alt` | `media.*.alt` |
| Its thumbnail | Under the photograph | Empty; the button is named by the photograph's `alt` | – |
| Finish swatch | The finishes; the details' select | Empty: the finish's name is beside it | – |
| Model picture | The cards and the details | The product's `media.card.alt`, which names the model, its type and the finish photographed («…, φινίρισμα Chrome») | Product record |

## Fields that look alike

- **`colours[]` and a product's `finishes[]`.** The collection's finishes are the choice; a model's own `finishes[]` say
  which of them it comes in and its code in each. A model is never given the collection's whole palette. A product can
  list a finish the collection does not (Fima Slide's handles and rosettes): it shows in the model's table, not in the
  choice.
- **`facts` and `keyFacts`.** The collection's `facts` are the lines of «Τεχνικά στοιχεία». Its `keyFacts` (the
  designer, the material, the count of finishes) are not shown, as the proposal shows. A product's `keyFacts` give the
  mounting, the projection, the waste and the designer.
- **`summary` and `intro`.** The opener shows `summary`. `intro` is not shown.
- **`sub`.** For taps the maker's name; not in the trail (D-051).

## Sparse records to test on

| Record | What it holds | What it tests |
| --- | --- | --- |
| `treemme-aurelia` | Four photographs; ten finishes with no swatch; twelve models, none listing a finish; no file; one fact | Finishes that cannot be chosen, discs with the dot grid, no finish, mounting or projection filter, cards with no disclosure |
| `fima-slide` | Five photographs; six finishes with no swatch; 59 models, 18 with no use, finishes outside the collection's (handles, rosettes); no fact, no file | Groups «Μπιντέ», «Μπανιέρα», «Ντους», «Άλλα είδη»; seven types; no «Στοιχεία και αρχεία» |
| `zucchetti-veloce` | 27 finishes, one without a swatch; 52 models | A long finish list on a phone |

## The other tap collections

Read from the six records with `category: taps` on 14 December 2026.

| Collection | Models | Finishes (swatches) | Filters offered | Codes in the HTML | Photographs |
| --- | --- | --- | --- | --- | --- |
| fantini-nostromo | 42 | 11 (11), with marks | type 4, mounting 4, projection 9, finish 11 | 434 | 2 |
| fima-slide | 59 | 6 (0) | type 7, mounting 3, finish 6 | 715 | 5 |
| fima-snap | 29 | 13 (0) | type 5, mounting 3, finish 13 | 377 | 5 |
| treemme-aurelia | 12 | 10 (0) | type 4 | 0 | 4 |
| zucchetti-octo-x | 31 | 6 (6) | type 5, projection 2, finish 6 | 186 | 2 |
| zucchetti-veloce | 52 | 27 (26) | type 5, finish 27 | 1,080 | 5 |

Only Fantini prints its codes in three parts, so only Nostromo's finishes carry a mark. Fima's and Treemme's finishes
have no swatch in the records. Treemme's models print their code only as a key fact («Code»), which the page does not
show (open question for the owner).

## Field map

Step 3 of `docs/page-workflow.md`. **Exists**: the record holds it; **Derived**: computed from the record; **Unknown**:
no source states it, the page shows nothing.

| Section | Piece | Outcome | Record path | Nostromo |
| --- | --- | --- | --- | --- |
| Trail | Category, name | Exists | `category`, `name` | taps, Nostromo |
| Opener | Photographs and their order | Exists, order derived | `media.card`, `.hero`, `.portraits`, `.wide`, `.gallery` | Card, hero |
| Opener | Maker, sentence | Exists | `brand` → brand `name`, `summary` | Fantini |
| Finishes | Names, swatches | Exists | `colours[].id`, `.name`, `.swatch` | 11 |
| Finishes | Mark | Derived | The middle part of every product's `finishes[].note` for that finish | 02 … 93 |
| Models | The models | Exists | Product `collection` | 42 |
| Models | Name, type, picture, link | Exists | Product `name`, `type`, `media.card`, `slug` | – |
| Models | Group | Derived | Product `use[0]` | Νιπτήρας 39, Ντους 1, Άλλα είδη 2 |
| Models | Type filter | Derived | Product `use[0]`, `type.en` | 4 values |
| Models | Mounting | Exists, or derived from the type | Product key fact «Mounting», `type.en` | 4 values |
| Models | Spout projection | Exists | Product key fact «Spout projection» | 9 values |
| Models | Finishes and codes | Exists | Product `finishes[].id`, `.name`, `.note` | 434 pairs |
| Models | Built-in part | Exists | Product `scope.included` («Built-in piece: …») | 13 models |
| Models | Waste, designer | Exists | Product key facts «Waste», «Designer» | – |
| Models | The finish of the model's picture | Derived | The product `finishes[]` entry whose `image` is the gallery picture that is `media.card` | Chrome on all 42 |
| Models | Order | Derived (D-051) | Product `type.en`, `name` | – |
| Models | An editorial order | Unknown: no tap product holds `order` | – | – |
| Details | Facts | Exists | `facts[]` | 3 |
| Files | Label, type, source, status, file | Exists | `downloads[]` | 2, on request |
| Request | Page, model, model in a finish, file | Derived | `id`, product `slug`, `finishes[].id`, `downloads[]` | – |
| – | The exact model and finish in each collection photograph | Unknown | – | The alt text names the scene only |
| – | Prices, stock, delivery | Never collected | – | – |

## Search and publication

From part 4 of the proposal's notes and `docs/design/SEO_MEDIA.md`. **Decided** means the owner or a rule he approved
says so; **pending** means it awaits him; the build does what is written meanwhile.

| Decision | Requirement for this family | State |
| --- | --- | --- |
| Page identity | One maker's collection, named with its maker. Afoi Deli is the distributor | Decided (`SEO_MEDIA.md`) |
| Title | `{Name} · {Brand} · Αφοί Δελή` (`· Afoi Deli` in English); `seo.title` overrides it. The tile collection's pattern and its code (`afoideli_tc_head()`) | Pending (open question 8); built, D-053 |
| Description | `seo.description` when supplied, otherwise `summary` | D-125 |
| The one h1 and the headings | The outline above, in the HTML before any script | Built and verified |
| Facts in the HTML | Name, maker, sentence, every finish, every model with its type, projection, built-in part, waste, designer and every finish code, the facts and the files are in the HTML the server sends. The disclosures hold their content in the HTML | Built and verified (434 codes for Nostromo) |
| Canonical | The page's own address in its language, without a query | Built and verified |
| Other language | `hreflang` `el`, `en` and `x-default` (Greek) | Built and verified |
| Choices | Query parameters on the same address, read by the script only, never in the sitemap, canonical to the address without a query | Built and verified |
| Indexing | `noindex, nofollow` (meta and `X-Robots-Tag`) unless the theme's stage is `production` and the record is `published` with no `flags`: the tile collection's rule | Built and verified on staging; open question 18 still applies |
| Sitemap | Published collections, both languages, no query addresses | Decided; built with the site's sitemap, later |
| Structured data | The tile collection's `CollectionPage` (name, description, image, url, inLanguage, `about` the collection and its `Brand`) and `BreadcrumbList`, and an `ItemList` of the models (`mainEntity`), each by its name and its page's address. No `Product`, `Offer`, price, availability, rating, GTIN or code (D-053) | Built; parsed and read against the page. No validator reached |
| Who prints the head tags | The theme (D-031) | Built |
| Social picture | `media.hero`, else `media.card` | Built |
| Pictures | Real `img` with `width`, `height` and alt; the first photograph `fetchpriority="high"`, the rest lazy | Built and verified |
| Links | The brand page, the category page, every model's page | Built and verified |
| `llms.txt` | Not this family's | Decided: later, for the site |

**What the patterns give for the pilot** (pending; for the owner to read):

| | Greek | English |
| --- | --- | --- |
| Title | Nostromo · Fantini · Αφοί Δελή | Nostromo · Fantini · Afoi Deli |
| Description | Μπαταρίες και στόμια νιπτήρα από ορείχαλκο ή ανοξείδωτο ατσάλι AISI 316/316 L. | Washbasin mixers and spouts in brass or AISI 316/316 L stainless steel. |

**The questions the page answers**, from part 4 of the notes:

| Question | Answered by | Field | If the field is empty |
| --- | --- | --- | --- |
| Who makes Nostromo and what is it? | Trail, opener | `brand`, `category`, `name`, `summary` | Not published while the identity is unresolved |
| Which finish is in the bathroom photograph? | Nothing: the alt text names the scene | `media.*.alt` | Never inferred from the light |
| Which models come in a finish? | The finishes and each model's table | `colours`, product `finishes` | A model without finishes never matches a finish |
| Which fitting fits my mounting and reach? | Groups, type, projection line | Product `use`, `type`, key facts | Unknown projections are left out of the projection filter |
| Which references go together? | The model's table and its built-in part | Product `name`, `finishes[].note`, `scope.included` | The external code alone |
| Does it include a waste? Who designed it? | The model's details | Product key facts | Left out |
| What can I request? | Files and the band | `downloads`, `enquiry` | Left out |
| Can I keep or share the choice? | Save, copy, the address | – | The copy falls back to selected text |

## Verification and handoff

| Scenario | Expected | State |
| --- | --- | --- |
| The pilot, both languages, 390 and 1440 px | Beside the proposal; every difference listed | Done with script; the pull request lists the differences |
| The proposal's review example | Matt British Gold PVD, basin mixers, wall, 20 cm: five models; the first's details give 50 P6 E013B and 4400M111A, which reach the message and the request | Verified in Chrome, Greek and English, 390 and 1440 px |
| Every tap collection, both languages, 390 and 1440 px, script on | No console error, no sideways overflow; the finder, the details and a finish choice work | Verified on all six |
| Without script | Every model, finish and code readable | Verified: every code of each record in the HTML (434, 715, 377, 0, 186, 1,080) |
| Keyboard | The finishes by arrow keys; the details open by Enter, close by Escape with focus back on the card; the photographs by arrow keys | Verified in Chrome |
| A request | The page, a model in a finish, a file and a sparse record's page send; a finish a model lacks, an unknown file and a stray key are refused | Verified on the test site, mail recorded, not sent |
| Head tags and structured data | As "Search and publication", on the pilot and on Treemme Aurelia | Verified on all six; no validator |
| Other pages | The tile collections, the homes, a product, the taps category, a brand: unchanged | Verified byte for byte against the theme without this family |
