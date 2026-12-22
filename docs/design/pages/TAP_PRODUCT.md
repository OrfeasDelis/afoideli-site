# Tap product page

> Since D-218 the owner's interface rules hold here: what they changed is at the end of `docs/locks/tap-product.md`, and wins over
> an older line of this page.

## The piece and the room (D-215)

The stage frames the piece by what `npm run frames` measured of its photographs, and the collection's room closes the page:
"The piece, the room and the other products (D-215)" of `PRODUCT_SHEET.md`. The fold «Η συλλογή …» is gone with it; the
other versions keep theirs. Finishes with no sample are printed as words.

## Uses and finish names (D-212)

Each finish has its name under its disc, in the maker's own words in both languages, in place of the code's middle part. The discs stand in
even columns, four on a phone.

This update governs where the sections below differ.

## Product choices (D-125)

Show the finish and applicable references with the product. Keep the action row free of a second readout.
Carry the selected model, finish and codes into the enquiry without visible “About” chips.

## Catalogue update (D-124)

Keep the documented measurement, finish and applicable codes visible. Place secondary technical facts under an
accessible disclosure. Distinguish a general model picture from an exact finish picture in the caption and
enlarged view. Link to the current finish and include it once in the saved item and enquiry.

The shared rules in `FRAME.md` and this update govern differences with earlier versions.

## Visibility update (D-123)

Keep the selected finish and the external and built-in codes visible in the product details when both apply. Apply
the shared action hierarchy. The list identifies the chosen finish and links back to that choice.

The shared rules in `FRAME.md` and this update take precedence over earlier layout descriptions.

The page specification of the tap product family, step 2 of `docs/page-workflow.md`. Written on 14 and 15 December
2026 from the approved proposal, GPT's, in `docs/design/proposals/tap-product/` (pull request #32, D-073), on the form of
`docs/design/PAGE_SPEC_TEMPLATE.md` and in the shape of `docs/design/pages/TAP_COLLECTION.md` and
`docs/design/pages/PRODUCT_SHEET.md`. One template draws every product whose record has `category: taps` (256 of the
1,043 product records, D-074). It was built in the same pull request (steps 3 to 5, pull request #33), by a builder who
read this, the proposal, the lock `docs/locks/tap-product.md` (then a draft) and the records.

Where this document and the proposal's page disagree, this document says why. Where it says "pending", the owner has
not decided, and the build does what is written here until he does.

## Identity and status

| Item | Entry |
| --- | --- |
| Page family and visitor task | One tap: which mixer it is, who makes and designed it, its reach, its finishes with the exact reference of each, the part built into the wall, what it requires, its files; choose a finish and see that exact fitting, compare two, and ask about, copy or save the chosen fitting |
| Routes and languages | `/products/<slug>/` in Greek, `/en/products/<slug>/` in English. The pilot: `/products/fantini-nostromo-5002e013b-4400m111a/` |
| Primary action | «Ζητήστε πληροφορίες» / "Enquire", under the parts (a neutral word: the family also draws towel holders, hooks and hoses) |
| Pilot | Fantini Nostromo 5002E013B+4400M111A, `content/products/fantini-nostromo-5002e013b-4400m111a.json`, with its collection `fantini-nostromo`, its brand `fantini` and the five siblings of the proposal's table (E010B, E014B, E809B, E811B, E812B) |
| Design status | Approved: pull request #32 merged by the owner on 14 December 2026 at 23:20 Athens time (D-073) |
| Data status | No new field: the schema did not change. The owner's three Greek terms are written into the tap records and sidecars (D-074). The pilot's ten other finish photographs are not in the records yet: they wait for the owner's computer ("The pilot's ten finish photographs", below; D-075) |
| Implementation status | Steps 2 to 6 built on 14 and 15 December 2026 on the branch `tap-product-build`, pull request #33: `inc/tap-product.php`, `views/tap-product.php`, `assets/css/tap-product.css`, `assets/js/tap-product.js`, and small additions to `functions.php`, the request band's resolver (`inc/enquiry/site.php`), a comment of `inc/router.php` and an optional `chip` of `views/enquiry-band.php` (D-074 to D-089) |
| Last reviewed | 15 December 2026, after pull request #33 was merged into `main` (D-090), for the family's lock. Approved: pull request #33 merged by the owner on 15 December 2026 at 08:30 Athens time. Locked: `docs/locks/tap-product.md` |

### Decided by the owner

Each is an entry of `docs/DECISIONS.md`, with his words. They hold over anything below.

- **GPT's design (D-073).** He merged #32 and asked for its build: "Ok faucet product build is merged", then "Yes".
- **What he wrote on the design (D-073, point 5).** "I need the photo a bit smaller, it's disproportional to the rest of
  the page. Picking a color should change the photo of the tap as well with is respective color. Need change of wording
  for the greek words of the technical details and characteristics of the tap", "Αερατερ = φιλτρο / Σωμα εντοιχισμου =
  εντοιχισμενος μηχανισμος / Πλακα = πλακετα", "We also need a rule to collect all configurations of finishes for the
  taps when we scrape collections."
- **A family of its own, `tap-product` (D-069, D-070, D-071).** The tile product sheet (D-047) is not changed.
- **Product data is edited only in the repository (D-021).** Head tags and structured data are built with the template
  (D-024); the search rules are part of the design method (D-025).

### Questions for the owner

1. **The cartridge and the waste in Greek.** The proposal also writes «Μηχανισμός ανάμειξης» for the cartridge (the
   records' «Φυσίγγιο») and «Βαλβίδα νιπτήρα» for the waste (the records' «Βαλβίδα εκκένωσης»). They are GPT's
   suggestions, not his words, so they are not applied. Pending.
2. **The reach of the three terms (D-074).** Applied to the Greek of every tap record and of the four tap sidecars:
   the built-in part (`scope`, the files' labels, the features), the aerator (features and summaries), the plate
   (features, one alternative text). Not applied outside the taps, nor to the mixer's own adjective («Εντοιχιζόμενη
   μπαταρία ντους», a built-in shower mixer), nor to «Εξωτερικό τμήμα». Pending.
3. **The pilot's ten finish photographs (D-075).** They cannot be fetched from the build's machine. Steps for his
   computer are below. Until then choosing any finish but Chrome on the pilot shows the placeholder.
4. **The build's choices (D-076 to D-089)**, each listed where it applies below.

## Layout and information

The sections in reading order. "Record" paths are of the product record unless they say "collection". "Absent" says
what happens when a piece is missing. The phone layout is the proposal's at 390 px; two columns from 761 px; the wide
layout from 1051 px (photograph and panel 6.5 to 5.5).

### 1. Path and page links (`.tp-way`)

| | |
| --- | --- |
| Shows | Αρχική › the category › the collection (where it has a page) › the product's `name`; on the right, «Τεχνικά χαρακτηριστικά» and «Σχέδια και οδηγίες», links to `#specs` and `#files` |
| Reads | `category` (else the collection's), `collection` → collection `name`, `slug`; `name` |
| Absent | A collection with no published tap collection page is left out of the path. Each page link only where its section shows |
| Phone | The theme's trail collapses («…»); the page links are hidden below 761 px |

The proposal printed Fantini's full variant reference («50P6E013B+4400M111A») in the path and changed it with the
finish; no record holds it, so the path keeps the product's `name` (D-076).

### 2. The photograph (`.tp-studio`)

**The picture follows the chosen finish.** The chosen finish's own photograph (`finishes[].image`, a position in
`gallery[]`); else the product's own picture (the first `gallery[]` picture no finish names, else `media.card` where no
finish names its file); else the theme's dot grid with «Εικόνα σε αναμονή». One finish's photograph is never shown under
another finish's name. The caption «Φινίρισμα · <finish>» shows only under the finish's own photograph. «Άλλες
εκδόσεις» links to `#models` where that section shows. A tap opens the picture in a viewer (`dialog.tp-lightbox`), with
the same caption; no viewer for the placeholder.

**Frame.** The editorial frame (3:2) on a phone; beside the panel from 761 px. The picture is contained on the card
ground with the system's 8% inset and multiplied onto it (`docs/rules/design.md`, isolated products). The proposal
framed Fantini's pictures past their own margins (`translate(-51%, -58.7%)`) and gave Matt White a white ground and
Mokka its own offset, by finish id; a template names no record, so every maker's picture has the same contained frame.
The mixer is smaller than the proposal's, which is what the owner asked (D-077).

| Absent | What happens |
| --- | --- |
| No picture at all | The dot grid, no zoom button, no viewer |
| A finish without its own photograph | The product's own picture, else the dot grid; the finish's name and reference stay in the panel |

### 3. Identity (`.tp-panel`)

The maker (`brand` → brand `name`, a link to its page) after the lead rule; «Προσθήκη στη λίστα επιλογών» (short
«Αποθήκευση» on a phone, «Στη λίστα» once saved). The `h1`: the collection's `name` (else the product's `name`), then on
its own line the record's `type`, with the product's arrangement after «·» only where its siblings establish it
(«Επίτοιχη μπαταρία νιπτήρα · Με πλακέτα»), then the
spout projection for screen readers only. «Σχεδιασμός <name>» from the key fact «Designer». The record's `summary`
under it where it differs from the type (the pilot has none).

**The arrangement** (D-085, which replaces D-078). The product's first `features[]` entry that names no number
(«Με πλακέτα», «Με ροζέτες») is the key that splits its family into lines (section 4). It is printed beside the type
only where it is established as what distinguishes the product: two or more certain lines of the family, each named by
its own arrangement (the variations table, section 9). Otherwise the line is the type alone. Today 6 products show one
(Nostromo's wall mixers with plate or rosettes); D-078's rule had put a feature beside the type on 121, among them «Μόνο
το εξωτερικό τμήμα» (44), «Χαμηλή περιεκτικότητα σε μόλυβδο» (15), «Ενσωματωμένο φίλτρο» (12) and whole sentences. The proposal wrote «Εντοιχιζόμενη
μπαταρία νιπτήρα με ενιαία πλακέτα», a sentence of its own; the type and the feature are printed as the records hold
them.

### 4. Spout projection (`.tp-reach`)

The key fact «Spout projection», under the record's own label («Προβολή στομίου»; the proposal's «Προβολή από τον
τοίχο» is not a record's word). The current value is marked; the other projections of the product's own line are links
to those products.

**A line** (D-079): the published products of the same collection, the same printed type (`type.en`), the same key fact
«Mounting», the same built-in part (`scope.included` «Built-in piece») and the same arrangement. A line is offered only
when it is certain: two or more products, each with a projection, no two with the same one. On the pilot: E010B 15 cm,
E013B 20 cm, E014B 25 cm. A link carries `?fin=` only where the sibling's own record lists the chosen finish.

| Absent | What happens |
| --- | --- |
| No projection | The row is left out |
| A projection, no certain line | The value stands alone, marked |

### 5. The finish (`.tp-finish`, `.tp-palette`)

«Φινίρισμα» and the chosen finish's name; «Σύγκριση +» where the product has two or more finishes. One radio per finish
of `finishes[]` (not `separate`), in the record's order, in a fieldset labelled «Φινίρισμα»: the swatch in a round disc,
the name and the reference (visible without script, read aloud with it), and the mark under the disc. Six across on a
phone, eleven from 31 rem of panel.

- **Name:** the collection's `colours[]` name for that id where it has one (as on the collection page), else
  `finishes[].name`.
- **Reference:** `finishes[].note`, as printed; else the product's own reference (below).
- **Swatch:** `finishes[].swatch`, else the collection's for that id; else a round dot-grid disc of the same size,
  with the finish's **name in view under it** (the proposal: "Keep text if the sample fails"; D-087). A swatch that
  fails to load leaves the name in view the same way. With a swatch the name is read aloud and shown beside the label
  «Φινίρισμα» once chosen.
- **Mark:** the middle part of the reference where every finish of the product prints it in three parts and those
  parts differ («50 P6 E013B»: «P6»); else none (D-080). Only Nostromo's 42 have marks today.
- **Unavailable** (`status: unavailable`): shown, cannot be chosen. None today.

**The notice.** An address whose `fin` is unknown, unavailable or given twice opens on the opening finish with «Το
φινίρισμα του συνδέσμου δεν αναγνωρίστηκε. Εμφανίζεται το φινίρισμα <finish>.» (worded so that no article has to agree
with the finish's name). An array value (`?fin[]=chrome`) is an unknown value.

### 6. The parts and the actions (`.tp-order`, `.tp-actions`)

Two references side by side: the external piece (label from `scope.included` «External piece», e.g. «Εξωτερικό
τμήμα»; else «Κωδικός <maker>») with the chosen finish's reference, and the built-in part (`scope.included`
«Built-in piece», «Εντοιχισμένος μηχανισμός») with its code. «Το σετ περιλαμβάνει και τα δύο μέρη.» only where the
record includes both. Each line of `scope.separate` under them, as the record writes it («Απαραίτητο εξάρτημα που
παραγγέλνεται χωριστά / Εντοιχισμένος μηχανισμός: …»). The articles sold separately (`finishes[]` with `separate`:
another handle, a rosette) are listed under the record's own group line, each with its name and code (D-081).
Without script, where the product has a built-in part and several finishes: «<external piece's label>: ο κωδικός
δίπλα σε κάθε φινίρισμα.» («Εξωτερικό τμήμα: …», the label's own word).

**The product's own reference**, where no finish prints one or the product has no finish: its key fact «Code»
(Treemme), else its `name`.

«Ζητήστε πληροφορίες» (primary) and «Αντιγραφή κωδικών». The copied line: «<maker> <collection> · <type · arrangement> ·
<projection> · <finish> · <reference> + <built-in>». Where the clipboard is refused, the line is shown selected in a
field.

### 7. Specifications (`#specs`)

«Τεχνικά χαρακτηριστικά». Every key fact but «Designer» and «Spout projection» (shown above), label and value as the
record holds them, in its order; then each feature that is not the arrangement, as a line; then the record's
`technical` table: caption «Παροχή νερού σε διαφορετικές πιέσεις», the columns and values as printed (the maker's
decimal point stays in Greek too, `docs/rules/content.md`, units; the proposal wrote commas), each row's own label, the
source line «Πηγή · <technical.source>». The table scrolls in a labelled region with its first column pinned.

The proposal's own wordings («Λαβή · Κυλινδρική με μοχλό», «Φίλτρο · Ενσωματωμένο», «Συνδέσεις παροχής · ½″») are not
taken: the page shows the records' words (with the owner's three terms, D-074). Absent: a section with no fact, no
feature and no table is left out with its page link.

### 8. Files (`#files`)

«Σχέδια και οδηγίες (N)», each file of `downloads[]`: its label and type. A file on request is a checkbox (shown with
script); one the record holds a file for is a «Λήψη» link. «Ζητήστε όλα τα αρχεία», which becomes «Ζητήστε αρχεία (n)»
once some are ticked; «Επιλογή όλων» where there are two or more. A request attaches the product in its finish and adds
one line per file to the message: «<reference> + <built-in> · <file> (<type>)». Without script the link goes to the
band. Absent: no file leaves the section out. No tap file has its own file today: all 1,013 are on request.

### 9. Variations (`#models`)

«Εκδόσεις». The variations table: each certain line of the product's family (same collection, type, mounting and
built-in part), the product's own line first, one row per arrangement with the card picture of its current or first
product and the arrangement's words, one column per projection; cells link to the products, the current marked. The
header: «<collection> · <type>» and the projection's label. The table shows only where two or more certain lines,
each named, establish the arrangement (D-085); a single line is said by the projection row. Then «Όλη η συλλογή <name>» where the collection has a page, and the collection's `media.hero` (the
room) with its record's `alt` and its `caption` where it has one (no tap collection has one; the proposal's «Συλλογή
Nostromo · Ντους και μπαταρίες νιπτήρα» was its own).

Absent: no table, no collection page and no room leave the section out with «Άλλες εκδόσεις».

### 10. The comparison (`dialog.tp-compare-box`)

«Σύγκριση φινιρισμάτων», two panes, «Πρώτο φινίρισμα» and «Δεύτερο φινίρισμα»: each the finish's own photograph (else
the dot grid: never the product's other picture, never a swatch in its place), a native select, the swatch and the
reference, and «Επιλογή». It opens on the chosen finish and the next finish with a photograph of its own, else the next
finish; on reopening it keeps the second while it differs from the chosen one (D-082; the proposal hard-coded Matt
British Gold PVD). The value chosen on one side is disabled on the other. Only «Επιλογή» applies a finish; Escape and
the close button return focus to «Σύγκριση». The built-in part under the panes.

### 11. The request band (`#enquiry`)

The shared band carries the model, selected finish (`/products/<slug>?fin=<id>`) and applicable codes as
verified request data. The server resolves the selection against the record. A new finish replaces the prior
choice for this product. Keep file references and choices separate from the visitor's message.

## The finish selection

Rules, in order:

1. A product has a chosen finish exactly when it lists one or more finishes that are not `separate`.
2. **The opening finish** is the finish whose own photograph is the product's `media.card` file; else the first finish
   with a photograph of its own; else the first finish.
3. **The address.** `?fin=<finish id>` given once, naming a finish of the record that is not unavailable, opens on it
   (from the server, without script). Unknown, unavailable or repeated: the opening finish and the notice.
4. **Choosing** changes, together: the picture and its alternative text (the finish's own photograph, else the
   product's own picture, else the placeholder), the caption, the viewer, the external reference, the address
   (`?fin=`, replaced, not added to the history), the other language's link, the sibling links (where the sibling lists
   the finish), the saved item, and what a request attaches. It changes nothing in the visitor's message.
5. **The picture never lies.** While the next picture loads, the previous one is hidden.
6. **The saved item** is `{ kind: selection, id: <product>-<finish>, href: <path>?fin=<id>, name: «<collection> ·
   <reference> + <built-in>», sel: «<type> · <projection> · <finish>», image }`, the image the finish's own photograph,
   else its swatch.

**Acceptance case.** On `/products/fantini-nostromo-5002e013b-4400m111a/`: the page opens on Chrome, its photograph
(`gallery[0]`), «Φινίρισμα · Chrome», 50 02 E013B and 4400M111A. Choosing P6 gives «Matt British Gold PVD», 50 P6 E013B
with 4400M111A, the address `?fin=matt-british-gold-pvd`, the English link with the same query, and the
request's verified reference
«Fantini Nostromo 5002E013B+4400M111A · Matt British Gold PVD · 50 P6 E013B + 4400M111A». Today its picture is the
placeholder: the record has no photograph of that finish. Once the owner adds the ten photographs (below), the same
choice shows Fantini's photograph of the gold mixer, with no change of the template.

## Query parameters of a choice

| Key | Holds | Example |
| --- | --- | --- |
| `fin` | A finish's id | `fin=matt-british-gold-pvd` |

`fin` is the site's short key for a finish already (D-036, D-056, D-054): the proposal's notes also wrote `?fin=`, so
nothing conflicts. Read by the server and the script; the canonical address has no query; the language links keep it.

## Heading outline

```
h1  Nostromo  Επίτοιχη μπαταρία νιπτήρα · Με πλακέτα  (· 20 cm, for screen readers)
  h2  Τεχνικά χαρακτηριστικά / Specifications
  h2  Σχέδια και οδηγίες (7) / Files (7)
  h2  Εκδόσεις / Variations
  h2  Σύγκριση φινιρισμάτων / Compare finishes (only in the open dialog)
  h2  Ρωτήστε για το Nostromo / Ask about Nostromo
  h2  Το αίτημά σας / Your enquiry (visually hidden)
```

A section left out takes its heading with it.

## Labels

Interface words, the same on every page of the family, from the proposal's "Page labels" table. Content (names, types,
codes, facts, finish names, part labels, alternative texts) comes from the records.

| Where | Greek | English |
| --- | --- | --- |
| Page links | Τεχνικά χαρακτηριστικά / Σχέδια και οδηγίες | Specifications / Files |
| Photograph | Μεγέθυνση εικόνας / Φινίρισμα · %s / Άλλες εκδόσεις / Εικόνα σε αναμονή | Enlarge photograph / Shown in %s / Other versions / Image pending |
| Save | Προσθήκη στη λίστα επιλογών / Αποθήκευση / Στη λίστα | Add to shortlist / Save / Saved |
| Identity | Σχεδιασμός | Design by |
| Finish | Φινίρισμα / Σύγκριση | Finish / Compare |
| Comparison | Σύγκριση φινιρισμάτων / Πρώτο φινίρισμα / Δεύτερο φινίρισμα / Επιλογή / Κλείσιμο | Compare finishes / First finish / Second finish / Select / Close |
| Parts | Κωδικός %s (where the record names no external piece) / Το σετ περιλαμβάνει και τα δύο μέρη. / %s: ο κωδικός δίπλα σε κάθε φινίρισμα. | %s code / Both pieces are included. / %s: the reference beside each finish. |
| Actions | Ζητήστε πληροφορίες / Αντιγραφή κωδικών / Οι κωδικοί αντιγράφηκαν. / Αντιγράψτε τους κωδικούς από εδώ | Enquire / Copy references / References copied. / Copy the references from here |
| Notice | Το φινίρισμα του συνδέσμου δεν αναγνωρίστηκε. Εμφανίζεται το φινίρισμα %s. | This finish link is invalid. The %s finish is shown. |
| Specifications | Παροχή νερού σε διαφορετικές πιέσεις / Πηγή | Flow rate by pressure / Source |
| Files | Ζητήστε όλα τα αρχεία / Ζητήστε αρχεία (n) / Επιλογή όλων / Λήψη | Request all files / Request files (n) / Select all / Download |
| Variations | Εκδόσεις / Εκδόσεις ανά %s / Όλη η συλλογή %s | Variations / Versions by %s / Explore the %s collection |

«Εξωτερικό τμήμα» and «Εντοιχισμένος μηχανισμός» are the records' words (`scope.included`), not labels; the proposal's
«Εξωτερικό μέρος» is not a record's word and is not used. The caption of the flow table names flow by pressure: every
`technical` table of the 68 tap products that hold one is a flow table by its own source line.

## Pictures and their alternative text

| Kind | Where | Alternative text | Source |
| --- | --- | --- | --- |
| A finish's photograph | The main view, the viewer, the comparison | The picture's own `alt`, which names the model, its type and the finish («…, φινίρισμα Chrome») | `gallery[].alt` |
| The product's own picture | The main view, the viewer | Its own `alt` | `gallery[].alt`, `media.card.alt` |
| Finish swatch | The palette, the comparison | Empty: the finish's name is beside it | – |
| Variation thumbnail | The variations table | Empty: the row's words name it | – |
| The room | Variations | The collection's `media.hero.alt` | Collection record |

Every `img` has `width` and `height`; the main picture is not lazy and has `fetchpriority="high"`; the rest are lazy;
the comparison's pictures load when it opens.

## Fields that look alike

- **`finishes[]` and `finishes[].separate`.** A finish is a choice; an article sold separately (Fima's handles and
  rosettes) is listed under the parts and is never a choice (D-081).
- **`finishes[].image` and `media.card`.** A finish's `image` is its own photograph; the card is the product's picture
  on cards, which on 156 products is also a finish's photograph.
- **`scope.included` and `scope.separate`.** Included parts make the pair of references; separate ones are lines under
  them. Neither is ever assumed.
- **`features[]`.** The first with no number keys the lines; it is shown as the arrangement only where established
  (D-085); the rest, and an arrangement not established, are lines of the
  specifications.
- **The collection's `colours[]`.** Gives a finish's name and swatch where the product's own lack them; never adds a
  finish to a product.

## Sparse records to test on

| Record | What it holds | What it tests |
| --- | --- | --- |
| `treemme-aurelia-rwit-2cd7-cc-01` | A drawing as its picture, no finish, its code as a key fact, three files | No chooser, no comparison; the reference is the key fact «Code»; no projection; Variations holds only the collection link and the room |
| `fima-slide-f5801` | Six finishes without swatch or photograph, eight articles sold separately, a separate built-in part | Dot-grid discs, the product's own picture under every finish, the articles under the parts, `scope.separate` lines |
| `zucchetti-zox379` | Finishes with their own photographs, `flags` | Every finish changes the picture; `noindex` whatever the stage |
| A Zucchetti product of no collection | No collection | The `h1` is the product's name; no collection link, no room |

## The survey: the 256 tap products

Read from `content/products/` on 15 December 2026 (after the owner's terms were applied).

| The page reads | Records that hold it |
| --- | --- |
| A collection | 225 (Nostromo 42, Slide 59, Snap 29, Aurelia 12, Octo X 31, Veloce 52); 31 Zucchetti products of none |
| Finishes (not separate) | 244 products, 2,687 finishes; 242 products have two or more (the comparison) |
| A finish's own photograph | 530 finishes on 156 products; every finish has one on 61 products |
| A finish's swatch / reference | 1,904 / 2,687 finishes |
| Marks under the swatches | 42 products (Nostromo) |
| A product's own picture for finishes without one | 100 products; 95 products have a finish that shows the placeholder |
| Articles sold separately | 53 products |
| `scope.included` with a built-in part / `scope.separate` | 13 / 51 |
| Key facts: Code, Designer, Spout projection, Mounting, Waste, Cartridge, Handle, Flow restrictor | 152, 42, 40, 41, 31, 34, 33, 38 |
| A projection / with links to siblings / a variations table / an arrangement beside the type | 40 / 10 / 6 / 6 products |
| Features / `technical` | 137 / 68 |
| Files | 254 products, 1,013 files, all on request |
| `summary` | 223 |
| `media.card`, `gallery` | 256, 256 |
| The collection's room (`media.hero`) | 225 |
| `flags` | 4 (not published while they stand) |
| `seo` | 0 |

## Field map

Step 3 of `docs/page-workflow.md`. **Exists**: the record holds it; **Derived**: computed from the record; **New**:
the maker states it and it is not collected yet; **Unknown**: no source states it.

| Section | Piece | Outcome | Record path | Pilot |
| --- | --- | --- | --- | --- |
| Path | Category, collection, name | Exists | `category`, `collection` → `name`, `slug`; `name` | Μπαταρίες › Nostromo › 5002E013B+4400M111A |
| Path | The full variant reference per finish | Unknown in the records (Fantini's pages print it) | – | – |
| Identity | Maker, title, type | Exists | `brand` → `name`; collection `name`; `type` | Fantini, Nostromo, Επίτοιχη μπαταρία νιπτήρα |
| Identity | Arrangement | Derived (D-085) | `features[]` of the product and its siblings | Με πλακέτα |
| Identity | Designer | Exists | key fact «Designer» | Davide Mercatali |
| Projection | Value | Exists | key fact «Spout projection» | 20 cm |
| Projection | Siblings | Derived (D-079) | other products' `type.en`, key facts, `scope.included`, `features[]` | 15, 25 cm |
| Finish | Id, name, reference, swatch, status | Exists | `finishes[].id`, `.name`, `.note`, `.swatch`, `.status`; collection `colours[]` | 11 |
| Finish | Mark | Derived (D-080) | `finishes[].note` | 02 … 93 |
| Finish | Own photograph | Exists | `finishes[].image` → `gallery[]` | Chrome only |
| Finish | The other ten photographs | New, the maker states it | `gallery[]`, `finishes[].image` | Waiting (D-075) |
| Parts | External and built-in references | Exists | `scope.included` | 5002E013B, 4400M111A |
| Parts | Separate parts and articles | Exists | `scope.separate`, `finishes[].separate`, `.group` | – |
| Specifications | Facts, features, flow table | Exists | `keyFacts[]`, `features[]`, `technical` | 6 facts, 2 features, 5 pressures |
| Files | Label, type, status, file | Exists | `downloads[]` | 7, on request |
| Variations | Table | Derived (D-079) | siblings' `features[]`, key facts, `media.card` | 2 × 3 |
| Variations | Collection link, room | Exists | collection `slug`, `media.hero` | Nostromo, the terracotta bathroom |
| Request | Product, product in a finish | Derived | `slug`, `finishes[].id` | – |
| – | Spout height, a finish's base metal | Unknown | – | Left out |
| – | Prices, stock, delivery | Never collected | – | – |

## Search and publication

From part 4 of the proposal's notes and `docs/design/SEO_MEDIA.md`. **Decided** means the owner or a rule he approved
says so; **pending** means it awaits him; the build does what is written meanwhile.

| Decision | Requirement for this family | State |
| --- | --- | --- |
| Page identity | One maker's product, named with its collection and maker; a finish is a selection on it, never its own page (`docs/rules/content.md`) | Decided |
| Title | `{Name} · {Collection} · {Brand} · Αφοί Δελή` (`· Afoi Deli`), the tile product sheet's pattern (D-044); `seo.title` overrides it | Pending (D-083); built |
| Description | `summary` (223 products); else «{Name} · {Type} · {Collection} · {Brand}. {Projection label} {value}. Φινιρίσματα: …» from what the page shows; `seo.description` overrides it | Pending; built |
| The one h1 and the headings | The outline above, in the HTML before any script | Built and verified |
| Facts in the HTML | The identity, the projection, every finish's name and reference, the parts, every specification, every file, the variations, without script | Built and verified (all 256, both languages) |
| Canonical | The page's own address in its language, without a query | Built and verified |
| Other language | `hreflang` `el`, `en` and `x-default` (Greek); the visible language link keeps `?fin=` | Built and verified |
| Choices | `?fin=` on the same address, canonical to the address without it, never in the sitemap | Built and verified |
| Indexing | `noindex, nofollow` (meta and `X-Robots-Tag`) unless the theme's stage is `production` and the record is `published` with no `flags` | Built and verified on staging |
| Sitemap | Published tap products, both languages, no query addresses | Decided; built with the site's sitemap, later |
| Structured data | An `ItemPage` whose `mainEntity` is a `Product` (name, url, `brand` as a `Brand`, `category` the type, `image` the opening picture, `description` only from `summary`) and a `BreadcrumbList`. No `Offer`, price, availability, rating, GTIN, finish code or `ProductGroup` | Built; parsed on all 512 pages; no validator reached |
| Who prints the head tags | The theme (D-031) | Built |
| Social picture | The opening finish's own photograph, else the product's own picture | Built |
| Pictures | Real `img` with `width`, `height` and alt; the main one not lazy | Built and verified |
| Links | The brand, the category, the collection, the siblings, the collection's page | Built and verified |
| `llms.txt` | Not this family's | Decided: later, for the site |

**What the patterns give for the pilot** (pending; for the owner to read):

| | Greek | English |
| --- | --- | --- |
| Title | 5002E013B+4400M111A · Nostromo · Fantini · Αφοί Δελή | 5002E013B+4400M111A · Nostromo · Fantini · Afoi Deli |
| Description | 5002E013B+4400M111A · Επίτοιχη μπαταρία νιπτήρα · Nostromo · Fantini. Προβολή στομίου 20 cm. Φινιρίσματα: Chrome, Matt Black, … Brushed Stainless Steel. | 5002E013B+4400M111A · Wall-mount washbasin mixer · Nostromo · Fantini. Spout projection 20 cm. Finishes: Chrome, … |

**The questions the page answers**, from part 4 of the notes:

| Question | Answered by | Field | If the field is empty |
| --- | --- | --- | --- |
| Which tap, maker and designer? | Path, identity | `name`, `type`, `features`, `brand`, `collection`, key fact «Designer» | The model's name; no credit |
| Is the chosen finish pictured? | The picture and its caption | `finishes[].image`, `gallery` | The product's own picture without the caption, else the placeholder |
| How far does it project? | Projection row, variations | key fact «Spout projection» | Left out |
| Which finish and part codes do I need? | Palette, parts | `finishes[].name`, `.note`, `scope.included` | The product's own reference |
| Does it include a waste? Inlets and flow? | Specifications | key facts, `features`, `technical` | Left out |
| What other forms exist? | Variations | siblings | Left out |
| Can I get a drawing, CAD files, a parts list? | Files, band | `downloads[]` | Left out |
| How do I send or save the pair? | Actions, band, save | product, `finishes`, `scope` | The product alone |
| Spout height, a finish's base metal? | No claim | – | Left out |

## The pilot's ten finish photographs

The proposal paired each of the pilot's other ten finishes with Fantini's own photograph of that exact fitting (its
notes, part 6). The build's machine cannot reach Fantini's picture host, and there is no upload token here, so the
records stay as they are: only Chrome has a photograph (D-075). The template already shows a finish's photograph the
moment its record names one. On the owner's Windows computer:

1. **Get the latest code.** In the repository folder: `git pull`, then `npm ci`.
2. **Download the ten pictures** from the addresses in the proposal's notes (part 6, "Manufacturer references for the
   pilot", the column "Original"), into one new folder, for example `C:\fantini-e013b\`, and name each file after its
   finish id: `matt-black.jpg`, `matt-white.jpg`, `matt-gun-metal-pvd.jpg`, `matt-british-gold-pvd.jpg`,
   `matt-copper-pvd.jpg`, `deep-black-pvd.jpg`, `mokka-pvd.jpg`, `pure-brass-pvd.jpg`, `raw-metal-pvd.jpg`,
   `brushed-stainless-steel.jpg`.
3. **Look at each picture**: it must be the 20 cm E013B with its plate, in the finish of its name. A picture that is
   not stays out of the folder.
4. **Pull the existing pictures** so that the list stays whole: `npm run media:pull`.
5. **Add them to the record:** first
   `node scripts/finish-photos.ts fantini-nostromo-5002e013b-4400m111a C:\fantini-e013b --dry-run`, then the same
   without `--dry-run`, adding `--rights-confirmed` only if he confirms that he may publish Fantini's pictures (without
   it the pictures are recorded with rights under review). It writes each picture, at most 1200 px a side, to
   `public/media/fantini/fantini-nostromo-5002e013b-4400m111a/`, adds it to the record's `gallery` with its alternative
   text and caption as the Chrome picture has them, and sets the finish's `image`. It stops and changes nothing if a
   file's name matches no finish (a misspelling: rename it; `--allow-unmatched` leaves such files out with a warning),
   or if a picture of that name exists already (`--force` writes over it). The extension may be in any letter case.
6. **Update the picture list:** `npm run media:manifest`. **Check:** `npm run check`.
7. **Upload the pictures:** double-click `upload-images.bat`, type `UPLOAD`, then `PRO`.
8. **Commit and open a pull request**: the record and the picture list. The owner reads the diff of `content/` and
   merges it.

## Verification and handoff

| Scenario | Expected | State |
| --- | --- | --- |
| The pilot, both languages, 390 and 1440 px | Beside the proposal; every difference listed | Done; listed in the pull request and `docs/STATE.md` |
| The acceptance case | As above | Verified in Chrome, Greek and English, 390 and 1440 px (77 scripted checks each) |
| Every tap product, both languages, without script | 200 from the template, one `h1`, every finish's name and reference, every `img` with `width`, `height`, alt, canonical, hreflang, `noindex`, one JSON-LD block that parses and names nothing sold | Verified: 512 pages |
| Every tap product, both languages, 390 and 1440 px, with script | No console error, no sideways scroll, the script's finish equals the server's; on the Greek pages at 390 px every finish clicked | Verified: 1,024 loads, 2,687 finishes |
| A request | The page, the product in a finish with two files, a sparse product: sent, named from the records; an unknown or repeated `fin` refused | Verified on the test site, mail recorded, not sent |
| Other pages | Tap collections, the taps category, tile collections, tile products, other products, the homes, a brand: unchanged | Verified: 146 pages the same bytes but the files' `?ver=` |
