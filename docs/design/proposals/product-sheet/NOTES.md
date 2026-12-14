# Product sheet · Step

## 1. Summary

**product-sheet** · Florim SensiTerre Step (`/products/florim-sensiterre-step/`) · Claude · 14 December 2026

Owner's request: "I asked gpt to design a product page now. Make a suggestion yourself".

The sheet always says exactly which article is chosen, shows it, and the request carries it. A line under the header
names the chosen colour or finish and its code and stays in view while the visitor chooses. Beside the product's
picture stands a large sample of the chosen colour, because only 432 of the 881 products with colours or finishes
have a photograph of each. Below the choice, the page gives the product its collection: one room photograph, the way
back, and four neighbours.

This proposal was made without reading the other proposal for this family (pull request #16). It is drawn on four
real records, so that the one layout is seen on four kinds of product:

| Page | Product | What it tests |
| --- | --- | --- |
| `index.html`, `en.html` | Step, a tile special piece | One line drawing, no description, 12 colours in two groups, no photograph of any colour |
| `mixer.html`, `mixer-en.html` | Fantini Nostromo 42021804F, a tap | A name that is a code, one photograph (Chrome), six finishes, ten facts, six files |
| `decor.html` | Intreccio, a tile decor | A photograph for every option: the picture follows the choice |
| `basin.html` | Cielo Itaca oval washbasin | 21 finishes with no codes, three photographs, related products, files only |

| Phone, Greek | Phone, English |
| --- | --- |
| ![Phone, Greek](screens/phone-el.jpg) | ![Phone, English](screens/phone-en.jpg) |

![Desktop, Greek](screens/desktop-el.jpg)

More: [choosing on a phone, the line pinned](screens/choice-el.jpg) ·
[the mixer on a phone](screens/mixer-phone-el.jpg) ·
[the mixer with a finish the photograph does not show](screens/mixer-finish-el.jpg) ·
[the washbasin on a phone, 21 finishes](screens/basin-phone-el.jpg) ·
[the decor: the picture follows the choice](screens/decor-phone-el.jpg)

To open the pages: `npm run preview`, then `http://localhost:3205/proposals/product-sheet/` (Greek), `…/en.html`,
`…/mixer.html`, `…/mixer-en.html`, `…/decor.html`, `…/basin.html`. Everything is in this folder; the theme is not
changed.

Who made it: designed in the owner's Claude session (Claude Fable 5.2), built to its brief by a Claude Opus
session, the records counted by a Claude Sonnet session.

## 2. The visitor

A homeowner arrives from the collection page or from a search with one piece in mind. They want to know what it is,
which colours it comes in, what the colour looks like, and how to see it or get a sample.

An architect needs the article: its code, size and surface, and the files. They copy the code into a specification
or send it to the showroom.

The one main action is the request, carrying the chosen article: «Ζητήστε δείγματα» on a tile product, «Ζητήστε
πληροφορίες» on a tap or a washbasin (the record's first enquiry type, as today). The shortlist saves the same
article.

What the catalogue holds decided the layout. Counted from `content/products/` on 14 December 2026, 1,043 records:

| Fact | Count |
| --- | --- |
| Have options (colours or finishes; articles sold separately not counted) | 881; median 6, at most 52; 141 have more than twelve |
| Options with a photograph: all of them / some / none | 432 / 117 / 332 products |
| Pages that get the sample frame (an option has a swatch and no photograph) | 323 |
| Have a description the maker printed | 349; of 551 tile products, 9 |
| A name that is only a code | 167 (Fima 79, Fantini 42, Zucchetti 42, others 4) |
| Have files | 448 products, 1,361 files, every one on request, none to download |
| More than four facts | 57; at most 10 |
| More than one row of sizes | 7; at most 3 rows |
| More than one picture / no picture | 481 / 25 |
| Name related products | 111 |

## 3. Sections, in reading order

Field names are the product record's (`content/products/<id>.json`) unless another record is named.

| Section | Question it answers | What it shows, and from where | When it is missing | On a phone |
| --- | --- | --- | --- | --- |
| Title row | What is this and who makes it? | The breadcrumb as today. The kicker: the maker and the collection, two links (`brand`, `collection`). The `h1`: `name`, exactly as the maker writes it, in tabular figures when it is a code. **The lead**, one sentence: `summary` where the record has one; otherwise built from `type`, the collection's name and the maker's name: «Σκαλοπάτι της συλλογής SensiTerre της Florim.» | No collection: the maker alone in the kicker, and «{type} της {brand}.» | The same, full width |
| The view | What does it look like? | `gallery[]`: the picture contained in a frame on the sunken ground, never cropped. The frame takes the first picture's own proportions, between 4:5 and 21:9. Several pictures: one sideways row with a count («01 / 04») and two arrows, built like the tile collection's photograph row; under it the caption of the picture in view (`caption`) | No picture: the theme's placeholder «Εικόνα σε αναμονή». One picture: no count, no arrows | Full width, swiped by finger |
| The sample | What does the colour I chose look like up close? | The chosen option's swatch (`finishes[].swatch`), large, in a second frame under the view. It follows every choice. A tile colour covers the frame; a finish chip that is a cut-out on white is contained and multiplied onto the ground. The frame is a link that opens the picture's own file. Caption: the option's name and group. Where the picture in view belongs to another option than the chosen one, the caption adds «Η φωτογραφία δείχνει: Chrome.» | The frame exists only on a page where at least one option has a swatch and no photograph of its own. A chosen option without a swatch: the placeholder | 3:2 for a tile colour; a band of 144 px for a cut-out chip |
| Facts | What size is it? Who designed it? | The first four `keyFacts`, as hairline rows, and for a product with exactly one `formats` row its thickness. The size's label carries «(cm)» where the printed value carries no unit, as today's page labels it. Then `features` as a short list. No «Τύπος» row: the lead says the type | Left out | Rows |
| The choice | Which colours or finishes are there? What is the code of the one I want? | Heading «Χρώματα και κωδικοί» on a tile page, «Φινιρίσματα και κωδικοί» elsewhere (without «και κωδικοί» where no option has a code). **The selection line**: «Η επιλογή σας», the chosen option in words (name, group, size, thickness) and its code at the right. **The options**: one radio group; each option is its chip, its name and its code (`formats[].codes`, or `finishes[].note` where the record has no sizes). Groups and their legends from `finishes[].group`, or, as today's page does, from a `note` that several options share. A chip shows the swatch; without one, the option's own photograph; without either, the name alone. The chosen option carries the theme's ink box with the check on its chip, a 2 px ink outline, and its name in semibold, as today's page marks a swatch; an option that is a name alone is underlined in ink. **The action** under the options: the request and «Προσθήκη στη λίστα επιλογών», then «Η διαθεσιμότητα επιβεβαιώνεται με το αίτημά σας.» | No options (162 products): no section; the two buttons stand under the facts | Three across; a group of two or four stands two across, so that a fourth option is never alone on a row. The selection line is pinned under the header for as long as the section is on screen |
| Technical data and files | What else did the maker state? Can I have the drawing? | The facts after the fourth, in a native disclosure that is open on arrival, then one ruled row per file (`downloads[]`: type, title, maker) with «Ζητήστε το PDF» or «Ζητήστε το αρχείο». With three files or more, one button at the head: «Ζητήστε όλα τα αρχεία (6)». The heading says what the section holds: «Τεχνικά στοιχεία και αρχεία», «Αρχεία» or «Τεχνικά στοιχεία» | Left out | One column |
| The collection | Where does this belong? What goes with it? | On the subtle ground, to the window's edges. The collection's opening photograph (`collections/<id>.media.hero`) with a caption that names what it shows (`shown`, as the built tile page prints it). Beside it «Η συλλογή», the collection's name, its `summary`, and two links: to the collection, and to its technical data or files where it has them. Then «Στην ίδια συλλογή»: the record's `related` products, or, where it names none, the four products that follow this one in the collection's order. Then a link to all the collection's products, with the count | No collection (50 products): left out. No opening photograph: the collection's card photograph. A collection of one product: no cards and no count link | Photograph, text, then cards two across |
| Showrooms | Where can I see it? | The tile collection page's block, unchanged | Always there | The same |
| The request | How do I ask? | The shared band, unchanged. The request button brings the chosen article to it as a chip («Florim SensiTerre Step · Sabbia Grana · Grip · 33x120x3 · 9 mm · 781899») and opens it on the right kind of request | A general request about the product stays possible | The same |

**From 761 px** the title row stays first and full width, then two columns: the view and the sample on the left, the
facts and the choice on the right (equal columns to 1050 px, seven to five from 1051 px). The left column stays in
view while the right one scrolls, and never exceeds the window. Everything below is full width.

**How choosing works.** The page opens on the option that the first photograph shows, otherwise on the record's first
option. Choosing an option changes, together: the selection line, the sample and its caption, the view when the
option has a photograph of its own, the address (`?fin=<option>`, so a choice can be sent to someone and opens again),
the language link, and what the request and the shortlist carry. On a page where every photograph belongs to an
option (Intreccio), swiping to a photograph chooses its option; on any other page the photographs never change the
choice.

**More than twelve options** (the washbasin; 141 products in all): the chips stand four across and smaller. A group
shows its first twelve and ends with «Εμφάνιση όλων (16)». This is drawn for options that have no code, as the
washbasin's. The other case is in part 9.

**With scripts off** the page is whole: every option shows its chip, name and code as text, the facts, the files and
the links are there, and the request button is a link to the band. The selection line and the radio buttons are
hidden, since nothing can be chosen.

**An acceptance case.** On Step choose «Sabbia Grana». The line reads «Sabbia Grana · Grip · 33x120x3 · 9 mm» and
**781899**, the sample shows Sabbia Grana, the address ends in `?fin=sabbia-grana-grip`, and «Ζητήστε δείγματα» puts a
chip with 781899 in the band, opened on «Δείγματα». On the mixer choose «Matt Copper PVD»: the code is
**42 P9 1804F**, the sample shows the copper chip, and its caption says the photograph shows Chrome.

## 4. Search and answers

### Heading outline

- H1 Step
  - H2 Φωτογραφίες / Photographs (hidden from sight)
  - H2 Χρώματα και κωδικοί / Colours and codes
  - H2 Τεχνικά στοιχεία και αρχεία / Technical data and files (the mixer; «Αρχεία» / Files on the washbasin; not on
    Step, whose record has neither)
  - H2 Η συλλογή SensiTerre / The SensiTerre collection (the eyebrow and the name are seen; the full text is the
    heading's)
    - H3 Στην ίδια συλλογή / In the same collection
      - H4 each card's name
  - H2 Showrooms
  - H2 Ρωτήστε για το Step / Ask about Step, and H2 Το αίτημά σας / Your enquiry (hidden): the shared band's

### Answers in the page

| Question | Where | From which field | In the HTML before any script? | When the field is empty |
| --- | --- | --- | --- | --- |
| What is this, and who makes it? | The lead, the kicker, the `h1` | `name`, `summary` or `type`, the collection's and the maker's names | Yes | The lead is built from the type and the maker |
| What does it look like? | The view | `gallery` | Yes, as `img` elements with their sizes | The placeholder |
| Which colours or finishes exist? | The options, all of them, as text | `finishes[].name`, `group` | Yes | No choice section |
| What is the code of the one I want? | Under each option's name; the selection line | `formats[].codes`, `finishes[].note` | Every code yes; the line follows a choice by script | The option shows no code and the request asks |
| What size and thickness? | The facts | `keyFacts`, `formats` | Yes | Left out |
| What does the chosen colour look like? | The sample | `finishes[].swatch` | The default yes; following a choice by script | The placeholder |
| Does the photograph show the finish I chose? | The sample's caption | `finishes[].image` | It arises only after a choice | Nothing is said: the picture is bound to no option |
| What else did the maker state? | Technical data | `keyFacts`, `features` | Yes: the disclosure is open and its content is in the HTML either way | Left out |
| Can I have the drawing, the CAD file, the sheet? | One row per file, each a request | `downloads[]` | Yes | Left out |
| Which collection is it from? What goes with it? | The collection band and its cards | The collection record; `related` or the collection's order | Yes | Left out |
| Where can I see it? How do I ask? | Showrooms, the band, the request button | Shared | Yes | – |
| Is this step right for outdoors, for a pool? | Not answered here: the record makes no claim for the product. The band's link leads to the collection's technical data | – | – | The page says nothing |
| What does it cost? Is it in stock? | Not answered, by rule. The availability sentence stands under the buttons | – | – | – |

### Pictures

- **The view**: each picture's own `alt` from the record. It names the product, its type and, where the picture is of
  one option, the option («42021804F, μπαταρία νιπτήρα μίας οπής, φινίρισμα Chrome»).
- **The sample**: the chosen option's name and group («Amaranto · Ματ - Naturale»), changed with every choice. The
  link around it is labelled «Λεπτομέρεια υλικού», as on the tile collection page.
- **The chips**: empty alternative, since the name stands beside each.
- **The collection's photograph**: the collection record's `alt`, which describes the room and names the floor.
- **The cards**: as the theme prints them today.
- The first picture of the view loads first; the sample, the chips beyond the first screen, the collection's
  photograph and the cards load when they come near.

### For the build

The addresses stay `/products/<id>/` and `/en/products/<id>/`. A chosen option is the same page with `?fin=<option
id>` (and, for a product with several sizes, the tile collection's `siz` and `thk`): the page without it is the
canonical one, and a choice is never a page of its own. The title, the description and the structured data are the
build's, from the record; what this page shows for them is the name, the type, the maker, the collection, and the
options with their codes. A code is stated only where the record holds one.

## 5. What changed from the page as it stands, and why

- **A lead under the name.** Today a tile product has no sentence at all (the maker prints none for 542 of 551) and
  says «Τύπος: Σκαλοπάτι» among its facts. The lead says the same in plain words, with the collection and the maker.
- **The frame fits the picture.** Today a 570 x 148 drawing floats in a 3:2 frame.
- **The sample.** For 332 products no photograph shows any colour, and for 117 more only some. The chosen colour is
  now seen large, from the maker's own material picture.
- **One place for options and codes.** Today Step shows four of six colours, hides two behind «Εμφάνιση όλων (6)», and
  then repeats all twelve codes in a table. Now every option shows once, with its code.
- **The selection line.** One sentence names the article; the request, the shortlist and the address carry the same
  one. It stays in view while choosing, which matters most on a phone.
- **The photograph never passes for the chosen finish.** A tap usually has one photograph, in one finish. Where the
  chosen finish is another, the page says which one the photograph shows.
- **The action stands after the choice**, where today it stands before it.
- **Four facts at the top, the rest below.** The mixer's ten facts no longer push the finishes down the page.
- **Files as ruled rows**, as on the tile collection page, where today they are cards. One request can ask for all.
- **The collection band.** A product page with a line drawing gets its room photograph, and every product links to
  its collection, its collection's technical data and four other products.

### Wording for approval

Already the site's words (`data/messages-el.json`, `messages-en.json`): Φωτογραφίες, Πάχος, Η επιλογή σας, Προσθήκη
στη λίστα επιλογών, Η διαθεσιμότητα επιβεβαιώνεται με το αίτημά σας., Τεχνικά στοιχεία και αρχεία, Τεχνικά
στοιχεία, Αρχεία, Τεχνικά χαρακτηριστικά, Χρώματα, Φινιρίσματα, Εμφάνιση όλων (16), Η συλλογή, Εικόνα σε αναμονή,
the two request buttons, the showrooms block. From the approved tile collection page: Λεπτομέρεια υλικού, Ζητήστε
το PDF.

New with this proposal:

| Greek | English |
| --- | --- |
| {type} της συλλογής {collection} της {brand}. | {type} from the {collection} collection by {brand}. |
| Μέγεθος (cm) | Size (cm) |
| Χρώματα και κωδικοί | Colours and codes |
| Φινιρίσματα και κωδικοί | Finishes and codes |
| Η φωτογραφία δείχνει: {name}. | The photograph shows: {name}. |
| Ζητήστε το αρχείο | Request file |
| Ζητήστε όλα τα αρχεία (6) | Request all files (6) |
| … · Όλα τα αρχεία (6) (the chip in the band) | … · All files (6) |
| Δείτε τη συλλογή SensiTerre | See the SensiTerre collection |
| Δείτε τα τεχνικά στοιχεία της συλλογής / Δείτε τα αρχεία της συλλογής | See the collection's technical data / See the collection's files |
| Στην ίδια συλλογή | In the same collection |
| Δείτε όλα τα προϊόντα της συλλογής (11) | See all products of the collection (11) |

## 6. Needs a field

| Information | Who states it | Why |
| --- | --- | --- |
| An option's code, apart from its note | The maker's documents, through the digest | `finishes[].note` holds a code for most options and a heading for about 530 of 7,055 («Φινιρίσματα κεραμικού νιπτήρα», «Le Terre di Cielo»). The page must know which it is, to print a code under a name and to say «και κωδικοί» in the heading. Today's page tells them apart by a rule of the earlier site; the build either carries that rule over or the record says it |
| The unit of a size | The maker's documents | «33x120x3» carries none, like 387 of the 519 size rows in the catalogue; the other 132 print their own (`10x60 - 4"x24"`). Today's page writes «(cm)» in its table's heading. This page writes it beside a size only where the printed value has no unit, which assumes centimetres until the record says |
| What a picture is: a drawing, a product photograph, a room | Afoi Deli, when a picture is described | Nothing in a record marks it. The design does not need it. With it, a drawing could be captioned as one and a room photograph could cover its frame |

Not fields, but the build's:

- **A request for all of a product's files.** Today a request names one file to an item (`doc=<key>`, D-036). «Όλα τα
  αρχεία» is one more thing for the product sheet's resolver to name.
- **The address of a choice.** Today's product page keeps none. `fin` is new; it fits the site's rule for such keys
  (one to three letters, D-036).
- **The rule for the four neighbours**, and the rule that tells an option's code from a heading (the table above).

No value on these pages is a sample. Everything shown is in the records.

## 7. Rules this changes

There is no lock for this family, and the tile collection's lock is not touched.

1. **The owner's decision that a product without a maker's description shows no summary line** (recorded in
   `lib/content/schemas/records.ts`, at `summary`). The lead is not a description: it is the type, the collection
   and the maker in a sentence, and it takes the place of the «Τύπος» row. But it is a line where he decided there
   would be none. Without it, the page keeps «Τύπος» as its first fact, as today.
2. **`docs/rules/design.md`, Imagery, "gallery stage 4:5".** The view's frame takes the first picture's proportions,
   between 4:5 and 21:9. Today's page already departs from the rule: it uses 3:2. The same paragraph keeps "wide 21:9
   from 1024px only"; a drawing gets a 21:9 frame on a phone as well.
3. **`docs/rules/design.md`, Pages, "its action stands under the facts, not held in view".** The action is not held
   in view. It stands under the facts and under the choice. What is new and held in view is the selection line, which
   is a status line and not an action.
4. **`docs/rules/standing-decisions.md`, "Technical data sits in one disclosure beside the downloads".** Kept, with
   two differences: the disclosure is open on arrival, and the first four facts stand at the top of the page. The
   files stand under the disclosure in one column, as on the tile collection page, not beside it.
5. **`docs/rules/design.md`, Layout, "model cards three, two and two, and four across from 1051px".** The four
   neighbours stand two across below 1051 px, so that four cards are never three and one.
6. **`docs/rules/accessibility.md`, "Gallery thumbnails are buttons with aria-current".** The view has no thumbnails:
   it has the count and the arrows of the tile collection page, and where pictures belong to options the options are
   its thumbnails.
7. **The swatch sizes.** The chips are a third of the column wide (a quarter when there are more than twelve), where
   the theme's swatch tokens are 20 to 64 px.

## 8. Questions for the owner

1. **The lead where the maker prints no description** (rule 1 above). Keep it, change its wording, or leave the line
   out as you decided before?
2. **A product whose name is a code** (167 of them). As drawn, the heading stays the maker's code and the lead says
   what it is. The other way is the type as the heading («Μπαταρία νιπτήρα μίας οπής») with the code under it. Which?
3. **What the page opens on.** As drawn: the option the first photograph shows, otherwise the record's first option
   (Step opens on Amaranto). Or nothing chosen until the visitor chooses?
4. **«Ζητήστε όλα τα αρχεία».** Wanted? No file in the catalogue can be downloaded: all 1,361 are on request.
5. **The four neighbours.** As drawn: the products the record names as related, otherwise the next four in the
   collection's order, so that every product is linked from four others. Or products of the same type first?
6. **On a phone, should the picture also stay in view while choosing**, as a configurator's does? As drawn it scrolls
   away and the pinned line says what changed. It is your open question 22 for the tile collection page too.
7. **More than twelve options**: smaller chips four across, and «Εμφάνιση όλων» after twelve in a group. Is twelve
   the right number?

## 9. Not checked

- Only Chrome without a window. No Safari, no Firefox, no real phone, no finger, no screen reader.
- The rule for forced colours is written and was not rendered.
- Sending a request. The chip, its words and the kind of request it opens were checked.
- Window heights other than 844 and 900 px.
- The Greek wording awaits approval.
- **Record shapes that are not drawn.** Each is in the catalogue and would be the build's to settle by
  `docs/rules/design.md`, unless you ask for it drawn first:
  - **more than twelve options with a code for each** (105 products: Zucchetti 36, Florim 33, Fima 29, Flaminia 5,
    Decor Walther 2; none is a pilot, so none could be drawn). For 67 of them the names are long («Βουρτσισμένο
    British Gold PVD - Σταυρωτή διακόσμηση»), and the small chips would not carry them. The intent is rows, like the
    tile collection's size rows: the chip, the name and the code on one line, the first twelve and then «Εμφάνιση
    όλων»;
  - a product with several rows of sizes (7 products): the intent is the tile collection's table «Μεγέθη και
    κωδικοί» under the options, one row to a size, the code of the chosen option in each;
  - a tap's flow table (`technical`, 68 products): the intent is a labelled table inside the technical disclosure,
    scrolling in its own box with the first column pinned;
  - what a set includes (`scope`, 64 products): the intent is today's «Περιλαμβάνει» rows, under the features;
  - articles sold separately (`separate`, 53 taps), the parts of a combined finish (`finishParts`, 2 products) and
    a code completed by the choices: not designed here; today's treatment stays;
  - options without a swatch (197 products have none on any option): the name alone and no painted square, the
    chosen one underlined in ink. Tried on one Fima record on a test page that was then deleted, not drawn here.
    Nor is a page drawn where the sample frame stands and the chosen option alone has no swatch: the intent is the
    placeholder;
  - a product with no options, no picture, or no collection: described in the table of part 3, not drawn.

**What was checked**, in Chrome without a window, by the session that built the pages. The first four were checked
again by the session that designed them, with scripts of its own:

- No script error and no console error on the six pages (the preview's own missing favicon aside).
- Twelve widths from 320 to 1920 px on each of the six pages, 72 runs: no sideways scroll and nothing past the
  window. The builder's own run, 60: the same, and no option's text wider than its cell.
- Scripts off: each page shows its `h1`, its lead, its facts, every option with its name and code, its files and
  its links.
- 273 values of the four product records (names, codes, groups, facts, features, files) were looked for on the
  pages: none is missing, and no page prints a code its record does not hold. The builder's comparison, 508 values
  with the collections and the cards: no difference.
- 18 choices on the six pages: the line, the sample, the view, the address and the band's chip agree each time.
- Keyboard, on the four Greek pages: Tab reaches the options, the arrow keys change them and move the photographs,
  and no focused control ends under the header or the pinned line. Under reduced motion nothing animates.
- Long names: on a Fima record whose longest option name has 35 characters, no word breaks from 360 px up; at
  320 px «Βουρτσισμένο» breaks.

**Seen in the records** while drawing, for the owner; none is the design's to change:

- The mixer's English values are printed as the record holds them: "WITH WASTE", "BRASS", "handle", "CAD 2d". In
  Greek, the row «Χειρολαβή» has the value «Χειρολαβή».
- The washbasin's record binds «Λευκό γυαλιστερό» to its second photograph, and it is the third photograph's
  caption that names that finish.
- Intreccio's photographs carry their own grey ground, which reads as a frame inside the frame, on today's cards
  too.
