# Collection page


**D-223:** a collection whose models serve two uses or more shows them as links over the models (`?use=<id>`, one canonical address). `?cod=<code>` alone
opens the article where one alone has it. On a floor, a grade the format does not come in is disabled, and an automatic change is said.

## Tiles: one picker (D-221)

**This section holds over every section below for collections with `category: tiles`.** The other nine categories are drawn as before, by the
sections below. The model says which: `$model['tiles']`. The tile page has files of its own, so that neither changes the other.

| File | Holds |
| --- | --- |
| `inc/tile-picker.php` | `afoideli_picker_model()`: groups, choices, pictures, files, from `afoideli_tc_model()`, `afoideli_tc_products()`, `afoideli_tc_gallery()`; what a request names (`afoideli_picker_resolve()`); the decors' own addresses (`afoideli_picker_lead()`). `afoideli_tp_…` is the tap product's prefix |
| `views/tile-picker.php` | The main element, root classes `tp pk` |
| `assets/css/tile-picker.css`, `assets/js/tile-picker.js` | Its look, every rule under `.pk`; its behaviour. The page record's family is `tile-picker`, so the other categories' sheet and script are not loaded |

Each part is drawn by what the record holds (a gallery, a palette, sizes, decors, pieces, file slots), never by a collection's name, so another category can use it later.

### Reading order

1. Trail. 2. The photograph with its modes, arrows, enlargement, «Όλες οι εικόνες (n)» and a caption. 3. Maker, the one `h1`, the designer (the key fact) where there is one.
4. The switch Πλακάκια / Ντεκόρ / Ειδικά τεμάχια; a group with nothing is left out, and the switch when one group remains. 5. Colour, then texture or surface choices.
6. «Διαστάσεις», closed, its summary naming the chosen size and thickness. 7. «Αρχεία και πιστοποιήσεις», closed. 8. «Ζητήστε δείγμα» / «Αίτημα για το τεμάχιο», the list's plus, Add to board.
9. The gallery of the maker's photographs. 10. The record's introduction and facts, short. 11. The showrooms, the request band and related collections, as before.
From 761 px the photograph is sticky at the left; below, the name stands above it and the choices under it.

### The selection

One object: collection, group (`tile`, `decor`, `piece`), design, ordered colour ids, surface, size, thickness, code, picture, language. The picture, the address, the plus, the request, the sample, the board and the paperwork read it and nothing else.

| Address | Opens |
| --- | --- |
| `?col=&sur=&cod=` | That article, as today. The three must name one article |
| `?cod=` | The exact article of any group. It wins over any other word of the address |
| `?col=` | That colour's first article |
| `?dec=<decor>&fin=<finish>` | A decor's finish whose maker prints no code |
| `?panel=sizes`, `?panel=files`, `#sizes`, `#files`, `#documents`, `#products` | The page with that part open |
| an address the record does not hold | The first selection, and the notice that the link was not found |

The first selection is the article the opening photograph's list names. Changing a colour keeps the size, thickness and surface where they exist in it, else the nearest valid article, and says what changed. Each group and each design remembers its last choice. An article is never put together from separate lists: every choice is a row of the record.

### Pictures

- Tile: `material.<colour>.<surface>`, else the swatch. Never a drawn or tinted tone.
- Decor: `variants[].image`. Without `variants`: each finish with its code and its own gallery picture (`finishes[].image`). `limited` pictures stand at their own size, with enlargement off and their note.
- «Χώρος»: only photographs whose `shown[]` names the exact code. «Τοποθέτηση»: `installations`, with «Ενδεικτική απόχρωση» and the catalogue's page.
- Piece: its `drawing`, with the swatch of the colour chosen.
- A surface is a choice beside the colours only where `material` holds its own picture (Lunaris); elsewhere it stands under each size.
- Colours without samples are words. Over 18 colours: smaller samples with their names, a finder and a scroll of their own.

### Sizes

One shape for each size valid in the chosen colour and texture, cut from the chosen swatch: the printed proportions, the long side lying, never under 4 px on its short side; `shape` first, else the word the maker prints (Esagono). Under it the surfaces and thicknesses of that size, each once; two articles that would read the same are told apart by their note, then their code. One alternative is text, not a control. No size: no fold. A size whose maker prints no code says «Κατόπιν ερωτήματος» and is asked about by `siz` and `thk`. Greek decimals take a comma.

### Requests

The band, the list and the boards are the site's own. A tile and a decor can be saved, sampled and asked about. A piece is only asked about (`?cod=` of a piece resolves as an enquiry). The paperwork is asked for by `?doc=` keys, several in one request, with the article in the message's item. A request without a code names the collection.

### Without script

Every article is a link `?cod=` in the server's HTML with its size, surface and code; the switch, the swatches and the designs are links; the folds are `details`.

### Search and publication

Title, description, canonical, languages, Open Graph, structured data and `noindex` are unchanged. The canonical is the path without a query. Decor pages (`/products/<slug>`) redirect to the collection's choice (302 at review, 301 at production); search, lists and boards that hold them keep working. The header's search opens a tile's or a decor's code, and a decor's name, on that choice; a piece's code finds nothing.

### Budgets

Those of the lock's part 4. The page reads the collection's record and its decors' records only. No room of the gallery but the first loads before it is near.

## One template for every material (D-216)

The tile collection's page also draws the collections of natural materials, parquet, shading, accessories, wall panels,
bathroom furniture, wellness, mirrors and radiators (`AFOIDELI_TC_CATEGORIES`). Order, frames and behaviour are the same.
**Tiles are unchanged but for the last row.** What the others differ in comes from the record:

| Part | Elsewhere than tiles |
| --- | --- |
| The opening | `summary`; `intro` where there is no colour to choose. A colour's `still` and `setting` join the photographs |
| The colours | The heading is the maker's word for them (`colours[].group`: «Υαλώματα», «Υλικά»). The code and the few words of a colour (`note`, `desc`) stand under the samples. The page opens on the colour its first photograph's caption names |
| No code printed by the maker | The colour itself is what a sample request names: `?col=<id>`. It is not saved to the list, which holds exact articles |
| Parquet (D-227) | On the tiles' picker, not on this page. Trail through the maker's listing. Two pictures of a colour: «Χρώματα», its strip laid whole in courses (the viewer shows one strip); «Χώροι», its own `setting`, offered only where it has one. The page opens on the first colour in its room; an address with `col` or `cod` on the grain, with `mode=settings` in the room. Arrows, swipe and samples change the colour and keep the picture asked for. «Διαστάσεις και διαλογή»: every pattern (`Doghe Toscane 190`, `190 × 1900 mm`, the maker's marks and their meaning), every grade, the code; what a colour does not come in is struck out. A new colour keeps pattern, then grade; a change the visitor did not ask for is said. «Τεχνικά στοιχεία και έγγραφα»: thickness, facts, a line to ask for each file (`?doc=`). The rooms' gallery from two rooms. A format is read by `afoideli_picker_floor()`; one it cannot read stays as printed |
| Finishes without samples | Not a palette: a fold «Φινιρίσματα (n)» lists the names. In natural materials a colour is always a choice, «Εικόνα σε αναμονή» where it has no picture (D-224) |
| Printed references (D-230) | H2 «Κωδικοί {collection}» where the record has `codes`: each code as printed, a link to `?cod=<code>#references`; the one asked for, found whole and whatever its capitals, over them with the line that the photograph is the collection's; the record's note; the builds, of the collection. No picture, article, saved item or enquiry item (`inc/collection-references.php`, `views/collection-references.php`) |
| Sunbreaks (D-228) | On the tiles' picker, by model, wherever `shading` is the collection's category or in its `alsoIn` (`afoideli_tc_is_modelled()`). Models as buttons with the module in the finish chosen, left out where there is one; finishes with their names; code beside the colour. The arrows and swipe go through every finish of every model; in «Χώροι» through the rooms, the choice kept. «Διαστάσεις»: each model's size, the material, the use. «Τεχνικά στοιχεία και έγγραφα»: the tests of the chosen model's own column (rows with a standard), a line to ask for each file. «Το προϊόν» only where the product has its own page. Addresses: `cod`, `dec` with `fin`, `fin` or `col` alone (the first model that comes in it), `mode=settings`, `from=<category>`. The rooms: those tied to a model first, the card's before the others; each names what it shows (`finishSettings`) |
| Natural materials (D-226) | On the tiles' picker (`AFOIDELI_TC_PICKED`), not on this page: the samples, round, found by name or code; under the heading the chosen colour's code and words; its picture fills the frame; «Ζητήστε δείγμα» for the colour; a link to its comparison. Its one photograph is not repeated below. «Τεχνικά έγγραφα» asks for two at most: the data sheet of the chosen colour (`?doc=technical`) and the first document that is neither a sheet nor a catalogue. No technical table |
| Add to board | Natural materials and parquet, on the picker, whose colours the Moodboards index holds |
| Products | «Προϊόντα», from the listing tables; no record is read. One without a photograph keeps its frame |
| Technical data and files | The short facts the opening does not already say, the tests, the packing, the files (two columns from five) |
| Related | Every collection, tiles too: `CATALOGUE_CATEGORY.md`, "Related items" |

**Not carried over from the former pages:** the slabs of a natural material, which had no file; the
photograph of a sunbreak's colour in a room beside it (back since D-228, as its room); a radiator's bodies side by side and its table of codes, which are on
each product's page.

## Compacting (D-211)

**The choices lead, not the codes.** The configurator is a column of choices, Colour, Texture, Surface, Size, Thickness and
Decor, beside one picture. Every size and code of the range is under a closed fold, «Όλα τα μεγέθη και οι κωδικοί».

**The picture is one fixed frame.** A colour, a texture or a decor changes what it shows. A size or a thickness never
does: no tile is drawn in proportion, at a scale or beside another. The former views (proportional, compare, enlarge)
are gone. Choosing a decor shows it in the same frame, with a link to its page.

**Decors and pieces are part of the page**, under «Ντεκόρ και τεμάχια», the only place that lists them. The page's
second showrooms block and its links to the range and to the sizes are gone. The address of a selection is unchanged.

This update governs where v2 (D-180) and the sections below differ.

## v2 (D-180): the redesign of pull request #103

The owner merged GPT's v2 design of this family, pull request #103 (Florim SensiTerre), on 20 December 2026, and
asked for it to be built in the same WordPress family (D-180). **This section holds over every section below where
they differ**; what it does not change stays as written there. The approved design is
`docs/design/proposals/tile-collection/` (its notes, section 7, list the lock rules it changes); its notes' section 3
is the section table of v2.

**Data: no new field** (the proposal's "Needs a field: None"). Part 1 of the lock, what to collect, is unchanged. The
field map below ("Field map") stands: every v2 control reads fields the record already holds. The proportion of the
tile picture is derived in the browser from the printed size (`formats.*[].format`, two explicit dimensions); the
colour filter reads the colours' names; the two boards are the visitor's browser state (D-146).

### Layout and information, v2

| Order | Section | What changes from the sections below |
| --- | --- | --- |
| 1 | Trail | Joins the title column of the opener (inside `.tc-intro`) |
| 2 | Opener | Text then room: trail, maker and the one `h1`, the room, the summary, the labelled facts. From 761 px two columns, text 5 : room 7, the room vertically centred. On a phone the identity comes before the room. The room photographs lose their corner mark; the count stands before the arrows. A long name keeps its one `h1` at a smaller size (`long-name` over 16 characters, `very-long` over 28: a build decision) |
| 2 | Captions | A room caption's article link keeps its address and `#sizes` without script; with script it selects the article in place and lands on `#range` (the proposal's notes, rule "§2 row 2") |
| 3 | Page links | A static row (no section tracking, `SectionNav` gone), shorter labels («Μεγέθη» / "Sizes"), and «Ρωτήστε για τη συλλογή» / "Ask about the collection" always, even where fewer than two section links remain. The question is page context only: it clears an attached article or file, keeps the visitor's message, and saves nothing |
| 4 | Colours and textures | The range's `h2` is visually hidden («Χρώματα» when the palette is not grouped); the chosen colour is the visible `h3` above the palette. A flexible slab grid: four columns from 761 px, six from 1,051 px, at most 80 px each; on a phone five to eight slabs show the chosen name once. More than eight colours: a name filter («Αναζήτηση χρώματος») and a bounded, scrolling grid, with «Δεν βρέθηκε χρώμα.» when nothing matches. Texture rounds 44 px, 52 px from 761 px |
| 4 | The tile picture | A full-width panel on a phone (`clamp(240px, 37svh, 390px)`); from 761 px beside the controls, kept in view, 5 : 7, then halves from 1,051 px. «Αναλογίες» crops the swatch around its centre to the printed proportion of the chosen size; «Κοντινό» shows the material close; the toggle is left out where the size is not two explicit dimensions. A record with no sizes shows the whole isolated piece (`no-formats`). Tapping the picture opens the uncropped source. «Προσθήκη σε σύνθεση» sits under the picture |
| 4 | Add to board | A dialog with the picture, the selection's words, and boards A and B. It asks the Moodboards selection route (D-160) what the selection places: an exact article, or a visual reference, which it says before anything is added («Οπτική αναφορά χωρίς κωδικό προϊόντος.») |
| 5 | Sizes and codes | A surface is chosen first (a lone surface reads as text); the rows are the chosen colour's in that surface, six around the choice, then «Όλα τα μεγέθη» / «Λιγότερα μεγέθη». «Σύγκριση μεγεθών» sits beside the heading; comparison hides the palette, the picture and the actions. Every table, row and code stays in the HTML, and the comparison reads the same tables |
| 5 | Actions | «Ζητήστε δείγματα» / «Αίτημα» and Save stay under the rows (the frame's phone row, D-122); the row's class is `tc-actions` |
| 6 | Products | The name link carries the frame's arrow; the Save plus stays apart |
| 7 | Technical data and files | Heading 5 : 7 with the files from 1,051 px; the opened technical table takes the full width; the file rows lose the repeated PDF badge |
| 8, 9 | Showrooms, request band | Unchanged |

### Heading outline, v2

`h1` the name; `h2` (visually hidden) «Χρώματα και υφές» / «Χρώματα»; `h3` the chosen colour; `h3` «Μεγέθη και κωδικοί»;
`h4` each texture's table (visible in comparison and without script); `h3` «Προσθήκη σε σύνθεση» inside the closed
dialog; `h2` «Προϊόντα», an `h3` per card; `h2` «Τεχνικά στοιχεία και αρχεία»; `h2` Showrooms; `h2` «Το αίτημά σας».

### Labels added in v2

The proposal's table, "Added or repurposed wording", in `afoideli_tc_labels()`: the page links, the collection
question, Colour · Texture · Surface, the colour filter and its empty message, Proportions · Close-up, All sizes ·
Fewer sizes, Add to board, Board A · Board B, the visual reference, added and full, View board, and the notice for a
link whose tile is not found.

### Data, loading and budgets, v2

What the page reads, its first HTML and its caches are unchanged (the lock's part 4): v2 reads no new data and adds
no request of its own but the board's, which is the Moodboards route's, made only when the visitor asks. Measured on
20 December 2026 on a local site with the catalogue of that day (`scripts/perf/measure.mjs`, five runs): the pilot
139,709 B (19,084 B gzip), 38 queries, 12 reading a record, against 137,242 B (18,380 B gzip) and the same queries on
`main` at `9302c96`. The record reads were over the page type's budget before v2; v2 adds none.

### Tests that stand for the family, v2

`tests/wp/suites/tile-collection.mjs`: the pilot's server HTML in both languages (one `h1`, the opener's order, the
caption's `#sizes` link, the static index with the question, all 120 codes once, 781549 and 781494 in their rows, the
six surfaces, the hidden range heading and the colour's `h3`, the picture and its dialog, the actions row, no
collection save, eight product links, 22 technical rows and two files, canonical and languages, structured data with
nothing sold, `noindex` at the review stage, a deep link and an unknown link); I Filati, Kronos Rocks, WOW Design Icon
and Lunaris as the design's regression cases; every tile collection in both languages; the budgets.
`tests/browser/moodboards-add.mjs` and `tests/browser/selection-flow.mjs` were adapted: the tile's board action is the
picture's, and Lunaris's Kry article is reached by choosing its surface first.

### Decided by the build, for the owner

- `long-name` and `very-long` at 16 and 28 characters of the name.
- The board dialog asks the selection route when it opens; until it answers it says «Φόρτωση…», and where the route
  finds nothing it says the Moodboards words' «none». The A and B buttons appear only after the answer.
- `assets/js/moodboards-add.js` keeps its tile entry (it is the Moodboards lock's file); it finds no `.tc-tools` on
  the page and adds nothing (D-180, 3).
- The `sizes` of the gallery, slabs, tile picture and rounds were measured again in Chrome from 320 to 1,920 px on the
  pilot and written in `afoideli_tc_sizes()`.

## Product choices (D-125)

Keep the opener to the description and labelled facts. Omit free-text fact notes and collection actions.
Keep the technical tables. Mark the chosen article in its row and announce the change. Omit the repeated
selection line and the general advice below the actions. Keep requests specific to an article, product or file.
Apply the tile exclusions in `docs/locks/product-sheet.md` before building cards or counts. Keep mosaics and decors.

## Catalogue update (D-124)

Use the shared disclosure and grid controls and keep the save plus distinct. Carry the selected article and its
dimensions into a sample or information request. Keep the request type editable and the message separate.

The shared rules in `FRAME.md` and this update govern differences with earlier versions.

## Visibility update (D-123)

Use the shared catalogue sizes and contrast on comparison details. Keep code, finish, save and enquiry actions
legible in the chosen range. Retain the range boundaries of the phone action bar and the exact selected article
when saving.

The shared rules in `FRAME.md` and this update take precedence over earlier layout descriptions.

The page specification of the tile collection family, step 2 of `docs/page-workflow.md`. Rewritten on 13 December 2026
from the approved proposal, GPT's, in `docs/design/proposals/tile-collection/` (pull request #10, D-027), on the form
of `docs/design/PAGE_SPEC_TEMPLATE.md`. One template draws every collection whose record has `category: tiles` (148 of
the 180 collection records). The template is built after this document (step 5), by a builder who reads only this, the
proposal, the lock `docs/locks/tile-collection.md` and the records.

Where this document and the proposal's page disagree, this document says why. Where it says "pending", the owner has
not decided, and the build does what is written here until he does.

## Identity and status

| Item | Entry |
| --- | --- |
| Page family and visitor task | A tile collection: see what it is and who makes it, see its colours and textures, find which size, thickness and surface comes in which colour, with the article code, and ask for samples or advice |
| Routes and languages | `/collections/<slug>/` in Greek, `/en/collections/<slug>/` in English. The pilot: `/collections/florim-sensiterre/` |
| Primary action | «Ζητήστε δείγματα» / "Request samples" for one article under the size tables |
| Pilot | Florim SensiTerre, `content/collections/florim-sensiterre.json` (`docs/design/PILOTS.md`) |
| Design status | Approved: pull request #10 merged by the owner on 13 December 2026 (D-027) |
| Data status | Schema version 2 (D-028, D-029): the room gallery, the colours' base colour and texture, and the article a photograph shows are in the record. The pilot has its base colours and textures and the articles its two photographs show; its gallery is still those two photographs |
| Implementation status | Step 5 built on 13 December 2026: the page as the server sends it (`inc/tile-collection.php`, `views/tile-collection.php`, `assets/css/tile-collection.css`; D-030, D-031), its script (`assets/js/tile-collection.js`, D-032), the request band's answers from the record (D-033) and a preview with imported records (D-034). The selection's address uses the site's short names (D-036). Requests for an article, a question and a file send. Approved: pull request #12 merged by the owner on 13 December 2026 (D-037). Locked: `docs/locks/tile-collection.md`. Changed by D-038 on 14 December 2026, in pull request #15: the tile picture follows the chosen article's surface and shows on every width, and «Λεπτομέρεια» is gone |
| Last reviewed | 14 December 2026, for D-038 (pull request #15) |

### Decided by the owner

Each is an entry of `docs/DECISIONS.md`, with his words. They hold over anything below.

- **The tile's picture follows the selection, on every screen (D-038).** "We need a feature for the sensi terre
  collection. When selecting grana/rigatini etc i need the photos to also switch. In general just like a configurator
  of the very tiles of each collection in the future as well when those are available of course". He wrote it on
  14 December 2026. How it is read, and the six choices that build it, are the session's and await him (D-038): they
  are section 4's "The tile picture".
- **The build, as built (D-037).** "Ok i merged the last pull request": he merged pull request #12 on 13 December 2026
  at 21:06 Athens time. His merge approves the page as built. The points below that he did not answer in words stay
  his to change.
- **GPT's design (D-027).** "I'd go with gpt's approach. So go with that." He merged pull request #10 on 13 December
  2026 at 18:17 Athens time. Gemini's proposal, pull request #9, was not chosen.
- **A long gallery (D-023).** The page shows all the room photographs the maker publishes: 51 for SensiTerre.
- **Product data is edited only in the repository (D-021).** Nothing on this page is filled in WordPress Admin.
- **The page is designed before it is built (D-022).**
- **Head tags and structured data are built with the template (D-024)**, and the search rules are part of the
  design method (D-025).

### Built as the proposal draws them, and listed for the owner

The owner did not answer the three "Questions for the owner" of the proposal's notes, nor its "Wording for approval".
He was told how the build treats them and did not object. They are built as drawn and listed in the build's pull
request:

1. The pictured tile as the selection shown first: the article the opening photograph's maker's list names (D-029),
   781531 for SensiTerre. See "The first selection".
2. A notice when a change of colour or texture changes the size or thickness.
3. A direct question to the showroom for a combination the record does not confirm («Ρωτήστε μας»).
4. The interface labels of the "Wording for approval" table (below, "Labels"). The table's content lines (the
   introduction sentence, the floor caption, the list of uses) are not labels: they come from the record.

### Not decided, and what the build does meanwhile

- **Title and description patterns** (open question 8 of `docs/STATE.md`): pending. Built as the blueprint proposes
  (below, "Search and publication").
- **The other two "Needs a field" rows of the notes**: an explicit status for a missing combination, and the uses for
  each surface. Not added. Where the record has no code, the page asks a question; the uses stay one list for the
  collection.
- **Which further facts the page carries** (the material, uses by surface, the certificates as files, packing): the
  owner skipped the question. Nothing is added.
- **Sizes in millimetres, a page per colour, what an empty cell says**: today's rules hold (`docs/rules/content.md`).
  The proposal keeps sizes as printed and asks a question in an empty cell.

### What the proposal replaced

The earlier draft of this file (pull request #6) described the page the theme's pack draws today. The proposal
changed it, and the owner approved the change:

| Today's page (the pack) | The approved page |
| --- | --- |
| An opening photograph over the whole width, then a separate section «Η συλλογή» with the card photograph and a facts block | The room photographs and the introduction share the opening view. No second facts block |
| The introduction is `intro`; the record's `summary` is shown nowhere | The opener shows one short sentence; the build uses `summary` (below) |
| A range explorer with two tabs, Χρώματα and «Μεγέθη και πάχη», one swatch per colour (16) | Colours grouped by base colour (six slabs), textures as round swatches under the chosen base colour |
| A size matrix of 9 sizes by 6 surfaces with a dash in 35 cells | Four tables, one per texture, each grouped by surface, with the article code in each cell; a question where a row has no code |
| 5 of 120 article codes in the HTML; the rest in JSON a script reads | All 120 codes in the HTML as text |
| Products: the first eight cards, then «Εμφάνιση όλων (N)» | The same, with the eight decors first |
| «Παρόμοιες συλλογές» over an empty grid | Left out |
| No structured data | Built with the template (D-024) |

The field map of the earlier draft is kept below, brought up to the approved page. Its "Future WP control" column is
gone (D-021). Its questions for the owner are answered or carried to "Not decided" above.

## Layout and information

The sections in reading order. "Record" paths are of the collection record unless they say "product". "Absent" says
what happens when a piece is missing. The phone layout is the proposal's at 390 px; the wide layout from 1051 px.

### 1. Breadcrumb

| | |
| --- | --- |
| Shows | Αρχική › the category › the sub-category, where it has a page › the collection's name |
| Reads | `category`, `sub`, `name` |
| Shows when | Always |
| Absent | No `sub`: the trail goes from the category to the name. 65 of the 148 tile records have no `sub` |
| Phone | The theme's shorter trail with «…», above the photographs |

### 2. Opener: room gallery and introduction

The section `tc-intro`. The room photographs on one side, the introduction on the other; on a phone the photographs
come first.

**The room gallery.**

| | |
| --- | --- |
| Shows | A sideways row of room photographs, each a link that opens it whole in a viewer, with a count («01 / 02») and previous and next buttons |
| Reads | `media.hero`, then `media.card`, then `media.portraits[0]` and `[1]`, then `media.wide`, then each of `media.gallery[]` in order. Of each: `src`, `width`, `height`, `alt.el`/`alt.en`, `position`, `caption`, `shown[]` |
| Order rule | That order, leaving out a picture whose `src` an earlier one already showed (two records, kronos-crush and kronos-giant, have the same picture as card and hero) and one whose `src` is null. Build decision, awaiting the owner: the proposal shows the hero then the card and says nothing of portraits and the wide photograph |
| Shows when | At least one picture with a `src` |
| Absent | One picture: no count and no buttons. None: the theme's placeholder with «Εικόνα σε αναμονή» / "Image pending" in the photograph's place. A picture that fails to load shows the same placeholder |
| Caption | Under the row: the current photograph's `caption` when it has one, else its `shown[]` rows. See "The caption under the photographs" |
| Loading | The first picture is loaded at once; every other with `loading="lazy"`; every `img` has its `width` and `height`. 51 photographs must not be fetched when the page opens |
| Phone | Swipe the row, or use the arrows. Each photograph opens whole |

**The introduction.**

| Piece | Reads | Shows when | Absent |
| --- | --- | --- | --- |
| The maker, a link to the brand page | `brand` → the brand record's `name` | Always | – |
| The name, the page's one `h1` | `name` | Always | – |
| One sentence | `summary.el` / `summary.en` | Always (the schema requires it) | – |
| Facts list (`dl`) | See below | When it has a row | Left out |

**The facts list**, in this order:

1. Every row of `keyFacts`, label and value, **except** the sizes row the digest writes (label «Μεγέθη»/"Sizes" or
   «Μέγεθος»/"Size") when the size tables show: the tables say it. For SensiTerre: Σχεδιαστής, Matteo Thun & Partners.
2. «Πάχος» / "Thickness": `thickness[]`, smallest first, each with « mm», joined «6 mm, 9 mm και 20 mm» / "6 mm, 9 mm
   and 20 mm". A number in Greek takes the decimal comma, in English the point (`docs/rules/content.md`, units). A
   thickness stored as text is shown as stored. Left out when `thickness` is empty (10 tile records).
3. «Χρήσεις συλλογής» / "Collection uses": `applications[]` in the record's order, each as its label (below), joined
   « · ». Left out when empty (11 tile records).

The proposal draws «Πάχος» from the fact line «6 mm, 9 mm και 20 mm». The build reads `thickness[]`, which gives the
same text for SensiTerre and exists on records whose fact lines say nothing of thickness.

**The caption under the photographs.** It follows the current photograph. Where the photograph has `caption`, that
text. Otherwise its `shown[]` rows, each as printed, joined « · »: a row's `role` first, as its label («Δάπεδο»), only
where the row has one; then `product`; then `size` where it is not null. A row with `code` is a link: without `ref`
it sets the size tables to that article of this collection (by `?col=…&sur=…&cod=…#sizes`, found by the code in
`formats`); with `ref` to a product, it goes to that product's page. A row without `code` is text. No `shown[]` and no
`caption`: no caption line.

For SensiTerre's first two photographs the record holds Florim's own list (D-029): «Sabbia 120x120 cm - Matte»
(article 781531, a link to that selection) and «Listel Rosato - Matte» (article 781828 of the Modulo listello decor, a
link to that product). The caption reads «Sabbia 120x120 cm - Matte · Listel Rosato - Matte». **Difference from the
design, for the owner:** the proposal shows «Δάπεδο · Sabbia 120x120 cm Matte». Florim prints no role, so the record
holds none and the page shows none; the entries read as Florim prints them, with « - » before Matte; and the decor in
the photograph is named too. If he wants roles, they can be written as Afoi Deli's own text in the sidecar.

**On a phone**: the trail, the photographs, then the maker, the name, the sentence and labelled facts.

### 3. Page links

| | |
| --- | --- |
| Shows | The theme's sticky row «Σε αυτή τη σελίδα»: Χρώματα (`#range`), Μεγέθη και κωδικοί (`#sizes`), Προϊόντα (`#products`), Τεχνικά στοιχεία (`#documents`) |
| Shows when | Each link when its section shows; the row when two or more links remain |
| Phone | The row scrolls sideways |

### 4. Colours and textures (`#range`)

The heading «Χρώματα και υφές» / "Colours and textures" (`h2`). Two forms, by the record.

**With base colours and textures** (every colour has `base` and `texture`; today SensiTerre only):

| Piece | Shows | Reads |
| --- | --- | --- |
| The palette | One slab per base colour, in the order each base first appears in `colours[]`, named by the base, with the swatch of the first colour of that base | `colours[].base`, `colours[].swatch` |
| The chosen base colour | Its name as an `h3` («Sabbia») | `colours[].base` |
| The textures of that base | One round swatch per colour of that base, named by its texture, in `colours[]` order | `colours[].texture`, `colours[].swatch` |
| The tile picture | The chosen tile, larger (below, "The tile picture"); a tap on it opens it whole. «Επαναφορά» returns to the first selection | `material.<colour>.<surface>.src`, `colours[].swatch` |

**Without them** (147 tile records): one row of colour swatches named by `colours[].name`, no texture row. The tile
picture is the same. The `h3` is the chosen colour's name. A record whose colours carry
`group` keeps it as what it is, the word for its options (below, "Fields that look alike"), and is not grouped by it.

| | |
| --- | --- |
| Shows when | The record has at least one colour |
| Absent | No colours (kronos-crush): the section and its link are left out. One colour (5 records): shown plainly, with no choice to make. A colour with no swatch: its name on the theme's placeholder |
| Option states | `colours[].status`: `documented` plain; `unavailable` crossed out with the words «Δεν διατίθεται», not selectable; `unknown` with «Κατόπιν ερωτήματος», selectable, and its cells ask a question. No tile record has a colour that is not documented today |
| Without script | Every colour and texture is a radio button in a `fieldset` with a legend; the page reads in full |
| Phone | Three slabs across and two rows; then the tile picture, the content's width and at most half the screen tall; then the chosen colour's heading and its textures. A tap on a base colour above it or a texture below it changes the picture beside the tap. Wider screens keep the picture beside the tables |

**The tile picture** (D-038, awaiting the owner). The material picture of the proposal, renamed for what it shows.

1. **Which picture.** For the chosen colour and, when an article is chosen, its surface: the record's
   `material[colour][surface].src` where it is a file; else the colour's `colours[].swatch`; else the placeholder with
   «Εικόνα σε αναμονή». A colour chosen with no article (a colour with no code) shows its swatch. The slabs of the
   palette and the round texture swatches keep `colours[].swatch`.
2. **Its alternative text.** «base · texture» («Sabbia · Naturale»), or the colour's name; where the picture is the
   record's picture of that colour in that surface and a different file from the colour's swatch, then the surface's
   printed name after it («White · Kry»). A record without surfaces adds none. The viewer's bar shows the same words.
3. **Where.** On a phone, inside `.tc-work` before the textures: after the palette, above the chosen colour's
   heading, with `--s-row` between it and the heading. It keeps the 4:5 frame (`aspect-collection-card`, cover) at the
   content's full width and is never taller than half the screen (`50svh`): where half the screen is less than 4:5 of
   the width, the frame is that much flatter (390 × 844: 354 × 422 px; 600 to 760 px wide on a screen 844 px tall: 422
   px tall). Not held in view. From 761 px it stands beside the tables as the proposal draws it, held in view. In the
   comparison it is hidden. Without script it stands above the tables at every width.
4. **While it loads.** When the address changes, the picture shown before is hidden at once and the frame shows its
   ground; the new one fades in over `duration-base` once it has loaded (no fade under reduced motion). A picture that
   fails shows «Εικόνα σε αναμονή». A choice that keeps the same file changes nothing.
5. **From the server.** The page opens with the picture of its selection (the first, or a valid `?col&sur&cod`).
   Each article's radio button carries `data-picture` and `data-picture-alt` where rule 1 gives a picture that is not
   the colour's swatch; the script reads them, and otherwise the colour's swatch and words, as before. SensiTerre's
   `material` holds its swatches' own files, so its page carries none.
6. **The saved list** carries the picture the page shows for the chosen article.

### 5. Sizes and codes (`#sizes`)

The heading «Μεγέθη και κωδικοί» / "Sizes and codes" (`h3`, inside the range section).

**The tables.** With textures: one table per texture, in the order the textures first appear in `colours[]`, each
headed by the texture's name (`h4`). Without textures: one table, with no `h4`.

- **Columns:** Μέγεθος, Πάχος, then one column per colour of that texture, headed by its base (with textures) or its
  name (without). In the one-colour view only the chosen colour's column shows, headed «Κωδικός».
- **Row groups:** one per surface, in `surfaces[]` order, headed by the surface's `name` (`th scope="rowgroup"`). A
  record without surfaces (key `_`, 22 tile records) has one group with no heading.
- **Rows:** the rows of `formats[surface]`, in order, that hold a code for at least one colour of the table. A row with
  no code for any colour at all (kronos-giant, mutina-din) is shown in the table without textures, with a question in
  every cell. Each row shows `format` as printed and `thickness` with « mm».
- **Cells:** `formats[surface][row].codes[colourId]`. A code is a radio button (`name="article"`) whose label is the
  code itself and whose accessible name is «Sabbia Naturale · Matte - R10 + PTV · 120x120 cm · 9 mm · Κωδικός 781531».
  No code in a row the table shows: «Ρωτήστε μας», a link to the request band that carries the colour, surface, size
  and thickness as a question. A null code is treated as no code.
- **Legend:** where a row has `label`, its badge, and the record's `formatLegend` under the tables. Where a row has
  `note`, the note under the row. Only mutina-din has either today.


| | |
| --- | --- |
| Shows when | `formats` has at least one row |
| Absent | No rows (10 tile records): the tables, the comparison and the selection are left out. The palette stays |
| Without script | All tables show, one per texture, every code as text: all 120 for SensiTerre |
| Phone | The selected view needs three columns. The comparison keeps the size column pinned and scrolls inside a labelled region (`role="region"`, `aria-label` «Naturale · Μεγέθη και κωδικοί») |

**The comparison.** «Σύγκριση μεγεθών» shows every colour's column in every table, with a size filter («Μέγεθος»,
«Όλα τα μεγέθη» and the distinct printed sizes in the order they first appear), the line «Επιλέξτε κωδικό για να δείτε
το αντίστοιχο πλακάκι.», and «Πίσω στην επιλογή». A code in the comparison is a button that returns to that selection.

**The selection.** Mark the chosen code in the table and announce the article in a visually hidden status
region. Below the tables keep Save and «Ζητήστε δείγματα» when samples are offered, otherwise Save and
«Αίτημα». Hide the actions in comparison mode.

### 6. Products (`#products`)

| | |
| --- | --- |
| Shows | The heading «Προϊόντα» (`h2`), the count «8 προϊόντα», and one card per product whose `collection` is this record: its picture, the brand, its name (`h3`, the card's one link, to `/products/<slug>/`), and the line «type · thickness» |
| Reads | Product records: `collection`, `slug`, `name`, `type.el`/`type.en`, `formats[0].thickness`, `media.card` (`src`, `width`, `height`, `alt`), `imageMode`, `order` |
| Order | Group by `type.en`, largest group first, then by type name. Within each group sort by `order` (missing last), localised name and id. |
| More than eight | The first eight, then the rest under «Εμφάνιση όλων (N)» / «Εμφάνιση λιγότερων» (`details`) |
| Shows when | At least one product (112 of 148 tile records) |
| Absent | No product: the section and its link are left out. A product without a picture: a line with its name, never an empty frame (`docs/rules/design.md`) |
| Phone | Two cards across |

### 7. Technical data and files (`#documents`)

| | |
| --- | --- |
| Shows | The heading «Τεχνικά στοιχεία και αρχεία» (`h2`). A closed disclosure «Τεχνικά χαρακτηριστικά» holding the table: «Ιδιότητα» then one column per `technical.columns[]`; one row per `technical.rows[]`, its `label` and its `norm` under it; each value as stored. A row with `span: true` is one cell across. The table's `source` line under it. Then the list of files: each `downloads[]` with its `label`, its `type` and its `source`, and «Ζητήστε το PDF» where `status` is `request` (all 139 tile records with files), or a link to `file` where the file is offered |
| Values | `""` shows an empty cell (printed blank). `null` shows nothing and is a value nobody has read: at the review stage «[PLACEHOLDER]»; a record with one is not published (`docs/rules/content.md`). A printed «-» is shown as «-» |
| Shows when | The table when `technical` exists (137); the files when `downloads` has one (139); the section when either |
| Absent | Neither (9 records): the section and its link are left out |
| Without script | The table is in the HTML inside `details`; it reads with the disclosure closed |
| Phone | The property column pinned; the table scrolls inside a labelled region |

### 8. Showrooms

The theme's shared block, under the technical section at every width, as the proposal's sheet and the theme's draw
it. Not this family's: no record field.

### 9. The request band (`#enquiry`)

The shared band reads «Το αίτημά σας» / “Your enquiry”. An explicit request carries the selected article,
a file or a question about a specific missing combination. Keep this information separate from the message.
Opening the form alone attaches nothing.

## The selection, as rules

1. **What a selection is.** One code: a colour (`colours[].id`), a surface (`surfaces[].id`), a row of
   `formats[surface]` (its size and thickness) and the code in it. Nothing is combined that the record does not hold:
   a size and a surface are never put together because both exist in the collection.
2. **The first selection.** The article the first photograph of the room gallery shows: the first of its `shown[]`
   rows that has a `code` and no `ref`, where that code is in the size tables. For SensiTerre the hero's first row is
   «Sabbia 120x120 cm - Matte», **781531**: Sabbia Naturale, Matte - R10 + PTV, 120x120 cm, 9 mm (D-029). Where the
   first photograph names no such article (147 tile records today), the first code in reading order: the first
   texture's table, its first surface, its first row, its first colour column with a code.
3. **«Επαναφορά» / "Reset"** returns to the first selection. It is hidden while the first selection is shown.
4. **A change of base colour** keeps the texture where that base has it, else takes the first texture of that base
   in `colours[]` order. A change of texture, or of base, then picks the code by rule 5.
5. **The code after a change**, among the codes of the new colour, in table order: the same size, thickness and surface;
   else the same size and thickness; else the same size; else the first code.
6. **The notice.** When rule 5 changes the size or the thickness, a notice shows: «Το μέγεθος ή το πάχος άλλαξε.
   Ελέγξτε τη νέα επιλογή πριν ζητήσετε δείγμα.» (`role="status"`). Choosing a code directly shows no notice.
7. **Only a request attaches.** Changing the selection adds nothing to the request band. «Ζητήστε δείγματα» under the
   tables attaches the chosen article and its reference.
8. **A missing cell** is never a code. «Ρωτήστε μας» attaches a question naming colour, surface, size and thickness.

**The acceptance case** (from the proposal's notes, checked against today's record):

- Choose Sabbia, texture Grana, then the code in Smart In&Out - R11 + PTV, 60x120 cm, 20 mm. The selected row, the
  saved list and the sample request carry **781549**.
- Then choose Carbone. Carbone Grana has no 20 mm code in that row (the cell asks a question). Rule 5 finds no code of
  the same size and thickness and takes the same size: **781494**, Smart In&Out - R11 + PTV, 60x120 cm, 9 mm. The
  notice shows, because the thickness changed. 781549 and 781494 are never treated as the same tile.

## Query parameters of a selection

The selection lives on the page's own address, never on an address of its own. The same address names it on the page,
in the language links, in the saved list and in a request to the showroom.

**Why the names are short.** The site has one rule for a selection's address: keys of one to three letters, values of
letters, digits, `.`, `_` and `-` (`inc/enquiry/rules.php`, ported from the earlier site; the pack's selections and
the configurators already follow it: `col`, `sur`, `t`, `c`, `cc`, `cf`, `a`). A request to the showroom carries the
address, and the server refuses one outside that rule. The proposal's notes named the parameters `code`, `size`,
`thickness` and `document`, not knowing the rule; the build uses the site's short names (D-036). A printed size or
thickness does not fit the rule as printed (spaces, commas, inch marks), so the address carries a key the server makes
from the printed text and prints into the page; the server turns a key back into exactly one row.

| Parameter | Holds | Example |
| --- | --- | --- |
| `col` | The colour's id, `colours[].id` | `sabbia-grana` |
| `sur` | The surface's id, `surfaces[].id`; `_` for a record without surfaces | `smart-in-out-r11-ptv` |
| `cod` | The article code | `781549` |
| `siz` | The key of a printed size, for the comparison's filter or a question | `60x120-cm` (from «60x120 cm») |
| `thk` | The key of a thickness, made from its English text, for a question | `20-mm`, `8.5-mm` |
| `doc` | A file of `downloads[]`, for a request: the key of its English label | `sensiterre-catalogue` |

A key is the printed text in lower case, with every run of characters other than `a`–`z`, `0`–`9` and `.` made one
`-`, and none at either end (`afoideli_tc_key()`). On 13 December 2026, over the 1,126 rows of the 148 tile records, no
surface had two rows with the same two keys, no key was empty or longer than 60 characters, and every colour id,
surface id and article code already fitted the rule.

- `?col=sabbia-grana&sur=smart-in-out-r11-ptv&cod=781549#sizes` opens on that selection. The server checks the three
  together against the record: a code not in that colour and surface, or not in the record, is ignored and the page
  opens on the first selection. It never guesses.
- `?siz=60x120-cm` alone opens the comparison filtered to that size.
- A question's address carries `col`, `sur`, `siz` and `thk`, never `cod`. A request about it is refused unless the
  keys name exactly one row of that surface where that colour has no code.
- A file's address is `?doc=<key>`.
- The language link keeps the query: `/en/collections/florim-sensiterre/?col=…&sur=…&cod=…#range`.
- Canonical: always the address without a query (below).
- Anything else in a request (a key the page does not write, a value that names nothing, a key twice) is refused,
  never repaired.

## Heading outline

The HTML as the server sends it, with no script run:

```
h1  SensiTerre
  h2  Χρώματα και υφές / Colours and textures
    h3  Sabbia (the chosen base colour, or colour)
    h3  Μεγέθη και κωδικοί / Sizes and codes
      h4  Naturale / Grana / Rigatino / Cannettato (one per texture; none without textures)
  h2  Προϊόντα / Products
    h3  one per product card
  h2  Τεχνικά στοιχεία και αρχεία / Technical data and files
  h2  Showrooms
  h2  Το αίτημά σας / Your enquiry
  h2  Το αίτημά σας / Your enquiry (visually hidden)
```

A section left out takes its heading with it. No heading stands over nothing.

## Labels

Interface words, the same on every page of the family. From the proposal's pages and its "Wording for approval"
table, built as shown and listed for the owner. Content (names, sizes, codes, the sentence, the alt texts) comes from
the record and is not here.

| Where | Greek | English |
| --- | --- | --- |
| Gallery | Φωτογραφίες της συλλογής | Collection photography |
| Gallery | Προβολή φωτογραφίας | View photograph |
| Gallery | Προηγούμενη φωτογραφία / Επόμενη φωτογραφία / Κλείσιμο | Previous photograph / Next photograph / Close |
| Missing picture | Εικόνα σε αναμονή | Image pending |
| Facts | Σχεδιαστής (the record's label) / Πάχος / Χρήσεις συλλογής | Designer / Thickness / Collection uses |
| Uses | Δάπεδα / Τοίχοι / Πισίνες / Πάγκοι | Floors / Walls / Pools / Worktops |
| Uses, not in the proposal | Εξωτερικοί χώροι | Outdoors |
| Actions | Ζητήστε δείγματα / Προσθήκη στη λίστα επιλογών / Αίτημα | Request samples / Add to shortlist / Enquiry |
| Page links | Σε αυτή τη σελίδα: Χρώματα / Μεγέθη και κωδικοί / Προϊόντα / Τεχνικά στοιχεία | On this page: Colours / Sizes and codes / Products / Technical data |
| Range | Χρώματα και υφές / Χρώμα / Υφή | Colours and textures / Colour / Texture |
| Range | Λεπτομέρεια υλικού / Επαναφορά | Material detail / Reset |
| Sizes | Σύγκριση μεγεθών / Μεγέθη και κωδικοί | Compare sizes / Sizes and codes |
| Sizes | Μέγεθος / Όλα τα μεγέθη / Πάχος / Επιφάνεια / Κωδικός | Size / All sizes / Thickness / Surface / Code |
| Sizes | Κωδικός · Χρώμα / Πίσω στην επιλογή | Code · Colour / Back to selection |
| Sizes | Επιλέξτε κωδικό για να δείτε το αντίστοιχο πλακάκι. | Choose a code to view the corresponding tile. |
| Sizes | Το μέγεθος ή το πάχος άλλαξε. Ελέγξτε τη νέα επιλογή πριν ζητήσετε δείγμα. | The size or thickness has changed. Check the new selection before requesting a sample. |
| Sizes | Ρωτήστε μας | Ask us |
| Option states | Δεν διατίθεται / Κατόπιν ερωτήματος | Not available / On request |
| Products | Προϊόντα / N προϊόντα / Εμφάνιση όλων (N) / Εμφάνιση λιγότερων | Products / N products / Show all (N) / Show fewer |
| Technical | Τεχνικά στοιχεία και αρχεία / Τεχνικά χαρακτηριστικά / Ιδιότητα | Technical data and files / Technical specifications / Property |
| Files | Ζητήστε το PDF | Request PDF |
| Request band | Το αίτημά σας | Your enquiry |

«Λεπτομέρεια υλικού» / "Material detail" names the tile picture's link and its viewer. The proposal's link
«Λεπτομέρεια», shown where the picture had no room, is gone (D-038): the picture now stands at every width and is
itself the link. «Εξωτερικοί χώροι» /
"Outdoors" is the build's, for `outdoor`, which 71 tile records hold and SensiTerre does not; listed for the owner.
«Δεν διατίθεται» and «Κατόπιν ερωτήματος» are `docs/rules/content.md`'s.

## Pictures and their alternative text

| Kind | Where | Alternative text | Source |
| --- | --- | --- | --- |
| Room photograph (hero, card, portraits, wide, gallery) | The room gallery | The record's `alt`: what the room is and what the tile is where the maker's evidence names it («… με δάπεδο SensiTerre Sabbia 120x120 cm Matte»). Written by a person who has looked at the photograph, in the sidecar, in both languages. A photograph whose tile no source names says the room and «SensiTerre», not a colour | Sidecar `media.*.alt` |
| The same, as a link | The gallery's link | `aria-label` «Προβολή φωτογραφίας · <alt>» | Label and record |
| Base-colour slab and texture swatch | The palette | Empty (`alt=""`): the colour's name is text beside it | – |
| Tile picture | Above the textures on a phone, beside the tables from 761 px | «<base> · <texture>» («Sabbia · Naturale»), or the colour's name without textures; where it is the record's picture of the colour in the chosen surface and not the swatch's file, the surface's printed name after it («White · Kry») | `colours[].base`, `.texture`, `.name`, `surfaces[].name` |
| Product picture | The product cards | The product's `media.card.alt`, which names the product and its kind («Cubo Cotone-Rosato-Mattone, διακοσμητικό») | Product record |
| Logo, icons | Shared parts | Empty, beside their names | – |

The proposal's notes ask to check one product: Onda 5's card picture's file name says Carbone and its alt text says
Amaranto. That is in the product record, not this page's; it is listed for the owner.

## Fields that look alike

- **`colours[].group` is not the base colour.** On 6 tile records (five of Kronos and Kronos Giant) it is the same word
  on every colour, the source's word for its options: «Εκδοχές», «Υφές», «Επιφάνειες». The page groups only by
  `colours[].base`. Read `group` only as the earlier template did, if at all.
- **`colours[].texture` is not a surface.** SensiTerre's texture Cannettato and its surface Canneté are different
  fields, printed by Florim in different places. A texture groups colours; a surface groups the rows of `formats`.
- **`facts` and `keyFacts`.** `keyFacts` are label and value rows; `facts` are lines without a label.
- **`summary` and `intro`.** The opener shows `summary`. `intro` (two sentences) is not shown on this page: the
  proposal drops it. It stays the record's, for other pages.
- **The colour's swatch and `material`.** `colours[].swatch` is the picture of the colour: the slabs, the round
  swatches and the tile picture where nothing else is held. `material[colour][surface].src` is a picture of the colour
  in one surface; the tile picture shows it for the chosen article's surface where it is not the swatch's own file
  (D-038). Its `swatch` key is not read.

## Sparse records to test on

| Record | What it holds | What it tests |
| --- | --- | --- |
| `kronos-crush` | Name, brand, a sentence, two room photographs (card and hero the same file) and two portraits, the use «floor», and `enquiry.types` `info` only. No colour, size, code, fact, key fact, technical table, file or product | Every optional section left out; the gallery's repeated picture; no article actions |
| `kronos-talco` | One colour, no surfaces (key `_`), one row with one code, six products, no technical table, no files, no uses | One colour shown plainly; the table without surfaces; products without a technical section |
| `kronos-giant` | Eight colours whose `group` is «Υφές» on each, no surfaces, one row with no code at all, no products, files or technical table | `group` not read as a base colour; a row of questions |

## The other tile collections

Read from the 148 records with `category: tiles` on 13 December 2026. "Has it" counts the records where the field
gives at least one value.

| Field the page reads | Has it | Shapes that differ from SensiTerre's |
| --- | --- | --- |
| `sub` | 83 | 65 have none: the trail goes from the category to the name |
| `summary`, `intro` | 148 | All in review; none begins with «[PLACEHOLDER]» |
| `keyFacts` | 147 | Labels seen: Material 122, Sizes 104, Size 34, Line 12, Author 12, Designer 10, and four others once |
| `facts` | 147 | 147 count lines, 9 measures, 104 sentences |
| `thickness` | 138 | 39 hold a decimal number (8.5); none is text |
| `applications` | 137 | `outdoor` on 71, which the proposal does not draw |
| `media.hero` | 148 | All with a file and cleared rights |
| `media.card` | 148 | The same file as the hero on 2 (kronos-crush, kronos-giant) |
| `media.portraits` | 7 | |
| `media.wide` | 67 | |
| `media.gallery` | 0 | New; SensiTerre's 49 are waiting (below) |
| `colours` | 147 | None on kronos-crush; one on 5; up to 34 (14 records with 14 or more) |
| `colours[].swatch` | 146 all, 1 none | kronos-block has no swatch at all |
| `colours[].status` other than documented | 0 | |
| `colours[].group` | 6 | The same word on every colour (see "Fields that look alike") |
| `colours[].base`, `.texture` | 1 | SensiTerre only |
| `surfaces` | 126 | 22 have none and key `formats` and `material` by `_`; up to 8 surfaces |
| `formats` rows | 138 | 10 have none; up to 37 rows; 85 have rows where some colour has no code; 2 have a row with no code at all |
| `formats[].label`, `.note`, `.grip`; `formatLegend` | 1 | mutina-din |
| A surface with no rows | 1 | mutina-faces-figures |
| `material` | 77 | Read since D-038. On 71 every picture is the colour's swatch's own file, so the page is as before. On 6 a picture differs from the swatch: Sant'Agostino Lunaris (12 of 12 pairs), Kronos Le Reverse (8 of 12), Kronos Nativa (3 of 7), Kronos Pierre Vive (4 of 8), Mutina Din (7 of 15) and Mutina Faces & Figures (4 of 8). The first four have codes to choose; Din and Faces & Figures have none, so their picture follows the colour |
| `technical` | 137 | One column on 65, several on 72 |
| `downloads` | 139 | All offered on request; none has a file |
| Products (D-125) | 112 | 36 collections have none. The largest has 10. The 357 products include 204 decors and 95 mosaics under those exact types. |
| `enquiry.types` | 148 | `samples` and `info` on 146; `info` only on kronos-crush; with `project` on mutina-faces-figures |
| `flags` | 7 | Held back from publishing until settled |
| `seo` | 0 | |
| Options other than colours | – | No tile record's options are its finishes. The 22 without surfaces include Kronos's, whose options are versions or textures as colours |

## Field map

Step 3 of `docs/page-workflow.md`, brought up to the approved page. Each piece the page shows, with its outcome:
**Exists** (the record holds it), **Derived** (computed from the record), **New, the maker states it**, **New,
editorial** (Afoi Deli writes it), **Unknown** (no source states it: the page shows nothing).

| Section | Piece | Outcome | Record path | SensiTerre |
| --- | --- | --- | --- | --- |
| Breadcrumb | Category, sub-category, name | Exists | `category`, `sub`, `name` | tiles, terracotta, SensiTerre |
| Opener | Room photographs, first two | Exists | `media.hero`, `media.card` | Two, each with alt text in both languages and cleared rights |
| Opener | Room photographs, the rest | New, the maker states it (picture); New, editorial (alt text) | `media.gallery[]` (D-028) | None yet: 49 collected by Florim's page, waiting for the owner's computer (below) |
| Opener | The gallery's order | Derived | Slot order, then `media.gallery[]` order | Hero, card |
| Opener | Caption under the photographs | Exists | `media.*.caption`, `media.*.shown[].role`, `.product`, `.size` | Florim's list as printed, no role: «Sabbia 120x120 cm - Matte · Listel Rosato - Matte» |
| Opener | The article a photograph shows | New, the maker states it | `media.*.shown[].code`, with `.ref` for a product's article (D-029) | Hero and card: 781531, and 781828 of Modulo listello |
| Opener | A role for a row («Δάπεδο») | Unknown for Florim; New, editorial if the owner wants it | `media.*.shown[].role` | None: Florim prints no role |
| Selection | The first selection | Derived | The first photograph's first `shown[]` row with a code, else the first code | 781531 |
| Opener | The maker | Exists | `brand` → brand `name` | Florim |
| Opener | One sentence | Exists | `summary` | Translated, awaiting review |
| Opener | Designer and other key facts | Exists | `keyFacts[]` | Matteo Thun & Partners |
| Opener | Πάχος | Derived | `thickness[]` | 6, 9 and 20 mm |
| Opener | Collection uses | Exists | `applications[]` | floor, wall, pool, worktop |
| Selection | Actions | Exists | `enquiry.types`, `id` | samples, info |
| Range | Base colours | New, the maker states it | `colours[].base` (D-028) | Six: Florim's colour headings |
| Range | Textures | New, the maker states it | `colours[].texture` (D-028) | Four: the catalogue's surfaces; the tie of the six plain colours to Naturale is read from Florim's article names (below) |
| Range | Colour names, swatches, states | Exists | `colours[].name`, `.swatch`, `.status` | 16, all documented |
| Range | Tile picture | Exists | `material.<colour>.<surface>.src`, else `colours[].swatch` (D-038) | 16 swatches; its `material` holds the same 16 files |
| Sizes | Tables by texture | Derived | `colours[].texture`, `formats` | Four tables |
| Sizes | Surfaces | Exists | `surfaces[].id`, `.name` | 6 |
| Sizes | Size, thickness, code | Exists | `formats.<surface>[].format`, `.thickness`, `.codes.<colour>` | 21 rows, 120 codes |
| Sizes | A question in a missing cell | Derived | A row the table shows with no code for the colour | 4 cells (Amaranto and Carbone Grana, 20 mm) |
| Sizes | Status of a missing combination | Unknown | – | The record cannot tell a documented absence from silence; the page asks |
| Sizes | Distinct sizes for the filter | Derived | `formats.*[].format` | 9 |
| Selection | The chosen article | Derived | One cell of `formats` | – |
| Products | Cards | Exists | Product `collection`, `slug`, `name`, `type`, `formats[0].thickness`, `media.card` | 8 |
| Technical | Table and source | Exists | `technical` | 22 rows, 6 columns |
| Files | Labels, type, source, status | Exists | `downloads[]` | 2, on request |
| Request | Article, question or file | Derived | `id`, the selection, `downloads[]` | – |
| Uses by surface | – | New, the maker states it; not added (not decided) | – | 15 scoped statements in `collected.json` |
| Packing, GTIN, made sizes, photo credits, stock | – | Unknown | – | Off the page |

### Where each new value comes from

- **Base colour.** Florim's collection page prints its 16 colour cards under six headings; the collector kept each
  card's heading in `collected.json` as `colours[].group`. The sidecar's `bases` turns them into `colours[].base`. The
  maker states it.
- **Texture.** Florim's catalogue names the four surfaces «Naturale, Grana, Rigatino and Cannettato» (`collected.json`,
  `collection.features`). Ten colour names print Grana, Rigatino or Cannettato. The six plain names (Cotone, Sabbia …)
  print none: their tie to **Naturale** is read from Florim's own article names, which print «NAT» on every tile of
  those six but the six withheld bricks («SENSI TERRE COTONE NAT 120x120 RET») and on none of the others, and from their colour-card titles («…
  120x120 Naturale 9 mm - 781530»). Florim does state the name Naturale; it does not print «Cotone Naturale» as a
  colour's name. The sidecar's `textures` states each tie with its proof. Nothing is cut out of a colour's name.
- **The article a photograph shows.** Florim's page data lists, for 46 of its 51 room photographs, the articles each
  shows, by the article's title (`collected.json`, `images[].shown`). The sidecar's `pictured` carries that list whole
  and in order and gives a row the code of the one article titled so; the digest checks the title against
  `collected.json`'s `articles[]` and refuses a code where no article or several carry the title, and a code that is
  neither the collection's nor one of its products'. An entry that matches no article, or several, stays printed text
  with no code: 13 of the 93 entries over the 51 photographs match two articles. An entry that is an article of a
  product («Listel Rosato - Matte», 781828, a row of the Modulo listello decor) gets the product as `ref`. No role is
  written: Florim prints none. The maker states it.
- **Gallery.** Florim's page publishes 51 room photographs; `collected.json` lists them (`images[]`, kind `ambient`)
  with no pixel size and no caption. Their alternative text is Afoi Deli's, written while looking at each one.

## Search and publication

From part 4 of the proposal's notes and `docs/design/SEO_MEDIA.md`. **Decided** means the owner or a rule he approved
says so; **pending** means it awaits him; the build does what is written meanwhile.

| Decision | Requirement for this family | State |
| --- | --- | --- |
| Page identity | The page is the collection: one manufacturer's collection, named with its maker. Afoi Deli is the distributor, never the maker | Decided (`SEO_MEDIA.md`) |
| Title | Pattern `{Name} · {Brand} · Αφοί Δελή`; `seo.title` overrides it where the pattern reads badly. The blueprint's words: "Title and description are computed from the record by pattern. The record's `seo` is an override, written only where the pattern reads badly." | Pending (open question 8) |
| Description | `seo.description` when supplied, otherwise `summary` | D-125 |
| The one h1 and the headings | The outline above, in the HTML before any script | Decided (proposal, `docs/rules/design.md`) |
| Facts in the HTML | Name, maker, sentence, facts, all colours and textures, all size rows and all codes, product links, the technical table and the file list are in the HTML the server sends. Disclosures hold their content in the HTML | Decided (D-025, proposal) |
| Canonical | The page's own address in its language, without a query: `https://afoideli.gr/collections/<slug>/` and `…/en/collections/<slug>/` | Decided (`SEO_MEDIA.md`) |
| Other language | `hreflang` `el`, `en` and `x-default` (Greek), each to the other's address | Decided (`SEO_MEDIA.md`) |
| Selections | Query parameters on the same address, never in the sitemap, canonical to the address without a query | Decided (proposal, `SEO_MEDIA.md`) |
| Indexing | `noindex` while the site's stage is not production or the record's `status` is not `published`; a record with `flags` is not published. The site's stage here is the theme's own (`afoideli_stage()`, `site.stage` of the theme's `data/manifest.json`, `review` on 13 December 2026), not the server's `WP_ENVIRONMENT_TYPE` | Decided (theme `inc/head.php`, `docs/rules/content.md`) |
| Sitemap | Published collections, both languages, no query addresses | Decided; built with the site's sitemap, later |
| Structured data | A `CollectionPage` for the page, with its name, `description` (the summary), `image` (the hero), `url` and `inLanguage`, and `about` naming the collection and its maker (a `Brand` with the maker's name); and a `BreadcrumbList` matching the trail. No `Product`, `ProductGroup`, `Offer`, price, availability, rating or GTIN. Article codes are not marked up | Pending: the type is the build's reading of `SEO_MEDIA.md` ("avoid treating an entire catalogue as one purchasable SKU"); the template's builder checks it in a validator |
| Who prints the head tags | The theme, not SEOPress, for this family's title, description, canonical, `hreflang` and structured data: one owner for each (`SEO_MEDIA.md`) | Built; awaiting the owner (D-031) |
| Social picture | `og:image` from `media.hero`, else `media.card` | Built; pending the owner |
| Pictures | Real `img` elements with `width`, `height` and the alt text of "Pictures"; the first loaded at once, the rest lazily | Decided (D-025, `SEO_MEDIA.md`) |
| Links | The brand page, the category and sub-category pages, every product page, as links | Decided |
| `llms.txt` | Not this family's | Decided: later, for the site |

**What the patterns give for the pilot** (pending; for the owner to read):

| | Greek | English |
| --- | --- | --- |
| Title | SensiTerre · Florim · Αφοί Δελή | SensiTerre · Florim · Afoi Deli |
| Description | Πορσελανάτο εμπνευσμένο από τον κόσμο του πηλού, σε έξι ζεστά χρώματα και τέσσερις επιφάνειες, Naturale, Grana, Rigatino και Cannettato. | Porcelain stoneware inspired by the world of clay, in six warm colours and four surfaces, Naturale, Grana, Rigatino and Cannettato. |

**The questions the page answers**, from part 4 of the notes:

| Question | Answered by | Field | If the field is empty |
| --- | --- | --- | --- |
| What is SensiTerre and who makes it? | Opener and trail | `name`, `brand`, `category`, `summary` | Not published while the identity is unresolved |
| Which floor is pictured? | The caption and the alt text | `media.hero.shown[]`, `media.hero.alt` | No caption; the alt names the room only |
| Who designed it? | Facts | `keyFacts` | Left out |
| What uses does the collection list? | Facts | `applications` | Left out |
| Is this finish right for my pool, wall or floor? | A question to the showroom | – | No claim: the collection's list is never applied to each finish |
| What colours and textures exist? | Palette, table headings | `colours` | The maker's names, ungrouped |
| Which sizes and thicknesses, which code? | The size tables | `surfaces`, `formats` | A question in the cell |
| Is there a matching decor or mosaic? | Product cards | Product records | Left out |
| Which result belongs to which thickness? | Technical table | `technical` | Blank and unknown cells kept apart |
| Can I get the catalogue or the technical sheet? | File list | `downloads` | Left out |
| Can I save this tile or ask for a sample? | The actions and the request band | `enquiry.types`, the selection | Leave article actions out |
| How many tiles in a box? | Nothing | Packing is not collected | A question |

## Verification and handoff

| Scenario | Expected | State |
| --- | --- | --- |
| The pilot, both languages, 390 and 1440 px | Beside the proposal; every difference listed | Done without script and with script, in the opening state and in five states of the proposal's screenshots (`docs/STATE.md`) |
| kronos-crush, kronos-talco, kronos-giant | Sections left out as above; no empty heading | Verified on the test site |
| A record with 34 colours, 37 rows | The tables scroll inside their region | florim-i-filati: every colour chosen in turn and the comparison opened with script, no console error. Scrolling a table by touch not tried |
| Without script | Every code and table readable | Verified: 120 codes for the pilot; on all 148 tile records every code of the record is in the HTML once |
| The acceptance case | 781549, then 781494 with the notice | Verified in Chrome: the line, the address, the language link and the saved list carry 781549; Carbone gives 781494 with the notice; the request's chip carries 781494 and not 781549, and the request sends (D-036) |
| A selection's address, in both languages | Opens on it; a wrong code opens the first selection | Verified, by the server and by the script: a right address in each language, a wrong colour, a wrong surface, a half address, a code alone, junk |
| Keyboard and reduced motion | Palette, tables and viewer by keyboard; focus returns; no smooth scrolling | Verified in Chrome: arrow keys move base colour, texture and code; Enter opens a photograph, focus goes to «Κλείσιμο», Escape closes and returns focus to the photograph; the tile picture's viewer the same; «Σύγκριση μεγεθών» moves focus to the heading and «Πίσω στην επιλογή» back. With reduced motion the arrows move the row at once |
| Every tile collection, script on | No console error | Verified: all 148 in both languages, the script's selection line equal to the server's |
| Head tags and structured data | As "Search and publication", on the pilot and a sparse record | Built (D-031); parsed and read against the page on the pilot and kronos-crush. No validator could be reached |
| The gallery with 51 photographs | Only the first loaded at once | Pending: needs the 49 photographs |
| The tile picture follows the selection (D-038), 390 and 1440 px, Greek and English | SensiTerre: Sabbia Naturale, Grana, Rigatino, Cannettato, then Mattone Cannettato and Cotone Naturale, each its swatch, painted once loaded, between the palette and the heading on a phone | Verified in Chrome on the test site, 14 December 2026 |
| A picture by surface (D-038) | Lunaris: White in Nat, Kry and Plissè; a change of colour keeps the surface. Le Reverse: all 12 pairs, 4 of them the swatch with no surface in the alt | Verified in Chrome at 390 and 1440 px |
| The server's picture equals the script's (D-038) | On a freshly loaded page the picture's address, link and alt equal the HTML's, and the selection line too | Verified: all 148 tile collections in both languages, 292 pages with a picture, no difference and no console error |
| A selection's address without script (D-038) | `?col=white&sur=kry&cod=CSALUNWK12` holds the Kry picture and «White · Kry»; a wrong or half address the first selection's | Verified with plain requests, in Greek and English |
| While a picture loads (D-038) | With the store's answer delayed 1.5 s, the frame shows its ground and never the previous tile; the new one shows after. Under reduced motion no fade. A failed picture: the placeholder | Verified in Chrome |
| The tile picture's viewer and keyboard (D-038) | A tap opens it whole with its words in the bar; Escape returns focus to it; arrows through the textures change it, focus visible | Verified in Chrome at 390 and 1440 px |
| The comparison, Reset and the saved list (D-038) | The comparison hides the picture and «Πίσω στην επιλογή» brings it back; Reset returns to the first picture; the saved list shows Lunaris White Kry's picture | Verified in Chrome |
| Widths 320 to 1050 px (D-038) | The frame within the page, no sideways overflow, nothing overlapping | Verified at 320, 360, 390, 600, 760, 761 and 1050 px. Not seen on a real phone, in Safari or Firefox, or by touch |
| The HTML without script, against `main`'s (D-038) | Only the link «Λεπτομέρεια», the pictures' attributes on the article buttons and the opening picture of a record with a picture by surface differ. The title, the meta tags, the canonical address, the language links, the structured data, the headings and the codes are the same | Verified by a separate session that did not build it: all 148 tile collections in both languages, and the three rules of "The tile picture" worked out again from the records (`docs/STATE.md`) |

## Adding SensiTerre's 49 photographs, on the owner's computer

The 49 photographs cannot be added on the build's machine: the maker's original files are on the owner's computer, in
`scraping/FLORIM/SENSITERRE/images/`, not in Git, and the picture store is not reachable from here. These are the
steps, for whoever does it there, on the owner's Windows computer. The pictures go to the Vercel picture store until
the site has a server (D-026); `docs/runbook.md`, "A collection with new pictures", has the upload in detail.

1. **Get the latest code.** In the repository folder: `git pull`, then `npm ci`.
2. **Check the files are there.** The folder `scraping/FLORIM/SENSITERRE/images/` must hold `gallery-01.jpg` to
   `gallery-63.jpg` (51 files; the numbers have gaps). If it does not, the collector must download them again.
3. **Look at each photograph and describe it.** For each of the 49 that are not `gallery-13.jpg` or `gallery-14.jpg`,
   write one sentence in Greek and one in English: what the room is, and the tile where Florim's own list for that
   photograph names it (it is in `collected.json`, `images[].shown`, for most of them: «Sabbia 120x120 cm - Matte»).
   Name only what Florim's list names. A person must write these while looking at the picture; they cannot be guessed.
4. **Add them to the sidecar.** In `scraping/FLORIM/SENSITERRE/data/site.json`, under `media`, add `gallery`: a list,
   in the order the page should show them, of `{ "file": "images/gallery-01.jpg", "alt": { "el": "…", "en": "…" },
   "caption": "none" }`. Florim prints no captions, so each says `"caption": "none"`. Where Florim lists what the
   photograph shows, add `"pictured"` as the hero has it: every entry of its list, in order, as `{ "printed": "…" }`,
   with `"code"` where exactly one article carries that title (the digest checks it and says so if not), and the same
   `proof` sentence.
5. **Run the digest.** `npm run digest -- scraping/FLORIM/SENSITERRE`. It measures each photograph, writes the pictures
   into `public/media/florim/sensiterre/` and rewrites the record. It stops and names the problem if a file is
   missing or named twice.
6. **Update the picture list.** `npm run media:manifest`.
7. **Run the check.** `npm run check`. It must pass. The test of the pilot (`tests/scripts/digest/digest-pilot.test.ts`)
   compares the record with what the digest gives; it reads the sizes from the picture list, so it passes once the list
   is updated.
8. **Upload the pictures.** Double-click `upload-images.bat` in the repository's folder. It first shows what it would
   send; type `UPLOAD` and press Enter, then `PRO` for the Pro plan. Its last lines say whether anything failed; if
   so, run it again. (Without the `.bat`: `npm run media:upload -- --apply --plan=pro`.)
9. **Commit and open a pull request**: the sidecar, the record, the picture list. The owner reads the diff of
   `content/` and merges it.

Where the pictures live for good, once the site has a server, is still open question 6 of `docs/STATE.md`.
