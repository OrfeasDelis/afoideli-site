# Product sheet

## 1. Summary

**Family** `product-sheet` · **Pilot** Florim SensiTerre, Modulo listello · **Designer** GPT · **14 December 2026**

> @GitHub what should the next design piece be? Work in a branch

The next click from the approved SensiTerre collection is a single product. Its opening photograph names Rosato 781828. Start there, put all four colour codes beside their swatches and carry the chosen article into the sample request.

| Greek · 390 px | English · 390 px |
| --- | --- |
| ![Phone, Greek](screens/phone-el.jpg) | ![Phone, English](screens/phone-en.jpg) |

![Desktop, Greek](screens/desktop-el.jpg)

[Desktop in English](screens/desktop-en.jpg) · [First screen in Greek](screens/opener-el.jpg) · [Mattone selected](screens/mattone-el.jpg) · [Mattone in the request](screens/enquiry-el.jpg) · [Enlarged Amaranto](screens/detail-en.jpg)

**Try the proposal.** Run `npm run preview` on this branch and open [Greek](http://localhost:3205/proposals/product-sheet/) or [English](http://localhost:3205/proposals/product-sheet/en.html). Choose Mattone, copy the specification, then request samples. The form should show Mattone 781829. The pull request’s WordPress preview shows the existing theme.

## 2. The visitor

An architect arrives from the room photograph or with a code from a finishes schedule. A homeowner may know only the colour. Both need to recognise the piece, check its dimensions and ask for the right sample. The main action is **Request samples** for the selected article. Saving and copying support a decision later.

## 3. Sections, in reading order

The [product](../../../../content/products/florim-sensiterre-modulo-listello.json) supplies the fields below unless the [collection](../../../../content/collections/florim-sensiterre.json) or [maker](../../../../content/brands/florim.json) is named.

| Section | Visitor’s question | What appears and where it comes from | When missing | Phone |
| --- | --- | --- | --- | --- |
| Path and title | What is it and who makes it? | The existing path through Tiles and SensiTerre, one product name, linked Florim, the type and a jump to the room. Use `category`, `collection`, `name`, `brand`, the maker’s `name` and localised `type`. | Omit absent optional details. The maker supplied no `summary` here. Omit the jump without a room. | Keep the short path. The maker and jump sit below the title. |
| Product photograph | What does this piece look like? | One complete front view. `finishes[].image` indexes `gallery[]` from zero. Use its source, dimensions and alt text. The two 30 cm guides repeat `formats[0].format`. Open the picture to compare colours. | Use the dot grid for a missing image. Only show guides on reviewed front views. A general product picture must retain its own label. | The picture leads. The full-screen viewer has previous and next controls within reach. |
| Colours and codes | Which reference should I use? | Show `finishes[].name` and `swatch` with `formats[0].codes[finish.id]`. Follow the collection’s `colours[]` order for the four matching finishes. The photo, large name, code, outline and tick follow the same choice. | Keep the name when a swatch fails. Omit an absent code. With no choices, show the model once and skip the selector. | Four squares in a single row. Every name and code stays in view. |
| Facts | What is common to the four pieces? | One captioned table. Size in cm and thickness in mm from `formats[0]`, surface from the localised `keyFacts[]`. | Drop unknown cells and their labels. Where values vary, give each documented combination its own row. | Three columns fit at 320 px. |
| Actions | Can I ask for this, keep it, or put it in a schedule? | `enquiry.types` permits samples and information. The saved item and copied line use the selected article and the facts above. The product has no `downloads`. The two collection `downloads` are available on request at `#documents`. | Use an allowed enquiry type. Link product files when present. Omit the files link when neither record has any. Offer selectable text if the clipboard is unavailable. | Two rows below the facts. Shorten labels when space runs out. |
| In the room | What did Florim photograph alongside it? | The collection’s `media.hero` and `shown[]` identify Rosato 781828 and Sabbia 781531. The Rosato link selects that article. The Sabbia link opens the collection at its matching `formats` row. | Omit the section without an explicit match to this product. Leave out unverified items. | Heading, photograph, then two labelled links. |
| Enquiry | What will the showroom receive? | The existing compact form opens on Samples with the model and a removable selection showing colour, code, size, thickness and surface. The product’s `id` and the selected code identify the choice. | Without a unique article use the model alone. Visitors can remove a choice or add a different one. | The chips wrap above the shared form. |

At 761 px the photo and options sit side by side at equal width. From 1051 px the photo takes seven columns and the options take five. The room below reverses the weight, with four columns of text beside eight of photography. The actions scroll with the facts.

## 4. Search and answers

### Heading order inside the page

| Level | Greek | English |
| --- | --- | --- |
| H1 | Modulo listello | Modulo listello |
| H2, visually hidden | Χρώματα και κωδικοί | Colours and codes |
| H2 | Στον χώρο | In the room |
| H2 | Ρωτήστε για το Modulo listello | Ask about Modulo listello |
| H2, visually hidden | Το αίτημά σας | Your enquiry |

### What the HTML answers

| Question | Where | Source | In the initial HTML? | If unknown |
| --- | --- | --- | --- | --- |
| What is the piece, collection and maker? | Path, title and credit | `name`, `type`, `collection`, `brand` and linked names | Yes | Omit any unsupported description. |
| What does each colour look like? | Front view, swatches and original pictures | `finishes[].swatch`, `finishes[].image`, `gallery[]` | Yes. With scripts off four labelled links open the originals. | Use the missing-image label. |
| Which code goes with my colour? | Each swatch label | `formats[0].codes` keyed by `finishes[].id` | Yes, all four pairs | Never infer a code from a filename or a neighbouring tile. |
| What size, thickness and surface will I get? | Table | `formats[].format`, `formats[].thickness`, `keyFacts[]` | Yes, with units | Show only evidenced facts. |
| Which two items are in the room? | Fixed photograph and linked caption | Collection `media.hero.shown[]`, product and collection `formats` | Yes | Omit unsupported matches. |
| Where are the documents? | Collection files | Product and collection `downloads` | Yes, a link to the request options | Avoid empty links. |
| How can I keep this specification? | Facts, Copy and Save | The visible names, facts and article code | The text is present. The controls need script. | Keep the supported facts readable. |
| Can I ask for this sample? | Main action and enquiry | `enquiry.types` and selected article | The link and model are present. Attaching the exact choice needs script in the proposal. | Offer information when permitted. |
| Is the decor suitable for a particular installation? | No claim on this sheet | No product-level evidence for a specific use | No | Refer to collection files or ask the showroom. Never apply the floor tile’s slip rating to the decor. |

**Picture text.** Use the product gallery’s translated alt text for the piece, naming the model, colour and type. Change it with the photograph. The room’s alt text describes the scene and identifies its documented floor. The caption carries both precise references. Keep the same alt text in the viewer. Swatches and miniature repeats beside visible names have empty alt text. The dimension marks repeat the table and are hidden from assistive technology.

## 5. What changed from the page as it stands, and why

- The visitor used to pass the sample action before choosing a colour. Combine the thumbnails, finishes and code list into one choice above the action. Keep the piece large enough to see the joints.
- Use the collection’s lead photograph to choose a default only when it names exactly one matching article. Here it gives Rosato **781828**. A valid `?cod=` takes precedence. An unknown or repeated code displays a notice and restores Rosato.
- Selecting Mattone **781829**, Amaranto **781830** or Carbone **781831** updates the picture, readout, address, language links and saved item together. Keyboard arrows work in the colour group and viewer. Escape returns focus to the opener.
- Copy one line for a schedule, for example `Florim · SensiTerre · Modulo listello · Mattone · 30x30 cm · 9 mm · Matte · 781829`. A blocked clipboard leaves the text selected.
- Keep the room caption fixed when someone explores another colour. The first link returns to Rosato. The second opens Sabbia at `?col=sabbia&sur=matte-r10-ptv&cod=781531#range`. This lets a visitor recover exactly what caught their eye.
- Attach an article only on a sample request. Repeating it adds no duplicate. A second colour adds a second choice while preserving the original and the typed message.

### Wording for review

The heading table above includes both section names. Product and finish names retain Florim’s spelling.

| Greek | English |
| --- | --- |
| Διακοσμητικό | Decor |
| Χρώμα · Κωδικός Florim | Colour · Florim code |
| Στοιχεία για όλα τα χρώματα | Specifications for all colours |
| Μέγεθος / Πάχος / Επιφάνεια | Size / Thickness / Surface |
| Ματ | Matte |
| Ζητήστε δείγματα | Request samples |
| Προσθήκη στη λίστα επιλογών / Στη λίστα επιλογών | Add to shortlist / In your shortlist |
| Αποθήκευση / Στη λίστα | Save to list / In your list |
| Αντιγραφή στοιχείων / Αντιγραφή | Copy specifications / Copy |
| Τα στοιχεία αντιγράφηκαν. | Specifications copied. |
| Επιλέξτε το κείμενο για αντιγραφή. | Select the text to copy. |
| Αρχεία συλλογής | Collection files |
| Στη φωτογραφία της Florim | In Florim’s photograph |
| Μεγέθυνση εικόνας | Enlarge image |
| Προηγούμενο χρώμα / Επόμενο χρώμα | Previous colour / Next colour |
| Κλείσιμο | Close |
| Εικόνα σε αναμονή | Image pending |
| Ο κωδικός δεν βρέθηκε. Εμφανίζεται το Rosato. | Code not found. Showing Rosato. |

## 6. Needs a field

**This example needs no new content field.** All four front views share the same empty studio margin. The proposal frames the whole piece and its shadow within that margin. Florim supplies the nominal dimensions. The marks are a reading aid, with no claim of scale.

**For other products**, Afoi Deli would need to review and record the visible bounds of a straight-on photograph before placing guides automatically. Without that review, contain the picture with the usual inset, skip the guides and keep verified dimensions in text. Use the maker’s documentation for dimensions and exact finish-to-photo matches.

| Another record | How the sheet adapts |
| --- | --- |
| SensiTerre Step · 12 finishes, one picture | Wrap the swatches and use the picture only in its documented role. Never tint it to imitate another finish. |
| Cielo Itaca oval washbasin · 21 finishes, three pictures, four files | Use its finish names, applicable facts and own files. Omit the tile table. Only switch to a picture with an explicit match. |
| 4Design ARCH S10P15 · one picture, no finishes | Show the picture and facts directly. Drop the selector and next/previous controls. |

**WordPress handoff.** The current enquiry lookup does not recognise product URLs like `/products/florim-sensiterre-modulo-listello?cod=781829`. At build time, resolve each allowed product and code pair from the record in both languages, including saved selections. The server should derive the name and facts for the showroom email and reject unknown combinations. A direct link should render the requested article on first load. The proposal demonstrates the interaction in the browser. The theme, exporter and records are unchanged.

## 7. Rules this changes

None.

## 8. Questions for the owner

- When a product link carries no colour, should the sheet open on the one article identified in the collection’s lead photograph? I recommend yes. Here that keeps Rosato continuous from the room to the sheet.
- Should the dimension guides appear on approved front views? I recommend keeping them for these four pictures and using the facts table alone elsewhere until a picture is reviewed.

## 9. Not checked

- No physical phone, Safari, Firefox or screen reader session. The screenshots use Chromium with the original catalogue files cached locally. Other products above were checked against their records only.
- No live WordPress submission, email delivery or production shortlist round trip. The prototype was tested through the form’s selected article, before submission.
- The full-page accessibility scan reported visible labels that differ from accessible names on the shared footer language links and English header list button. Those controls belong to the shared frame. Review them there.

**Checked here.** Both languages at 20 widths from 320 to 1600 px, including 760/761 and 1050/1051. Tested touch targets, keyboard selection, Escape and focus return, reduced motion, reading the facts with scripts disabled, a failed image and recovery, valid and repeated codes, browser history, switching languages, saving all four choices, copying with and without clipboard access, and preserving draft text when adding another sample. Automated accessibility checks found no violations in the proposed sheet at 320, 390, 761, 1051 and 1440 px or in its product viewer. The schema check and all 1,440 repository tests passed.
