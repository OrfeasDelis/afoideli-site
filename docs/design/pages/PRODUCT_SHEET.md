# Product sheet, tile products

> Since D-218 the owner's interface rules hold here: what they changed is at the end of `docs/locks/product-sheet.md`, and wins over
> an older line of this page.

## The piece, the room and the other products (D-215)

- **The stage** frames the piece by what `npm run frames` measured of its photographs (`inc/product-look.php`, `inc/piece-frames.php`): a
  cut-out whole and large, the same for every finish; a studio photograph filling the stage; for the other products, a
  photograph in a room at its own shape. A picture not measured keeps the system's 8% inset. Run it after collecting products.
- **The room** of the collection closes the page (`afoideli_look_room()`), unless «Στον χώρο» already shows one.
- **Other products.** The categories of `AFOIDELI_PS_OTHERS` use the sheet until each has its own design. There the choice is a
  «Φινίρισμα», a maker's code is read from the finish's `note`, the photographs no finish names stand under the first, the
  key facts and the files are in view, and a file is asked for through the request.

This update governs where the sections below differ.

## Compacting (D-211)

Quieter: the measuring lines around the photograph and the «Στον χώρο» jump link are gone, the codes under the swatches are
not shown (the chosen one is, beside the choices), and the secondary actions have no line under them. The sheet is
reached from its collection's page: no listing or search result opens it (D-211, `TILE_CATEGORY.md`).

This update governs where the sections below differ.

## Product choices (D-125)

Publish individual tiles, mosaics and decors. Exclude steps, corners, skirtings and shaped edge pieces at
source, including Gradone and Battiscopa. Keep Save and requests tied to the chosen product or article.
Show the selection once at its control and carry the verified choice into the request without visible chips.

## Catalogue update (D-124)

Show the model, documented dimensions, reference, choices and use restrictions once. Keep supplier details in a
keyboard-accessible disclosure with an anchor. Carry the selected article into the list and the editable
enquiry.

The shared rules in `FRAME.md` and this update govern differences with earlier versions.

## Visibility update (D-123)

For each finish show the official sample when present, then the documented photograph of that article, then a
readable text choice. Retain the checked state, accessible name and article code through changes and reloads.
Keep the phone selection readable and link back to the exact saved code.

The shared rules in `FRAME.md` and this update take precedence over earlier layout descriptions.

The page specification of the product sheet family for tile products, step 2 of `docs/page-workflow.md`. Written on
14 December 2026 from the approved proposal, GPT's, in `docs/design/proposals/product-sheet/` (pull request #16,
D-040), on the model of `docs/design/pages/TILE_COLLECTION.md`. One template draws every product whose record's
`category`, or else its collection's, is `tiles` (551 of the 1,043 product records, D-041). Products of every other
kind keep the page they have: a tap product's sheet is designed anew in a session of its own (D-040).

Where this document and the proposal's page disagree, this document says why. Where it says "pending", the owner has
not decided, and the build does what is written here until he does.

## Identity and status

| Item | Entry |
| --- | --- |
| Page family and visitor task | A single tile product (a tile, a decor or a mosaic): recognise the piece and who makes it, see each colour with its article code, check its size, thickness and surface, and ask for a sample of the exact article |
| Routes and languages | `/products/<slug>/` in Greek, `/en/products/<slug>/` in English. The pilot: `/products/florim-sensiterre-modulo-listello/` |
| Primary action | «Ζητήστε δείγματα» / "Request samples", for the chosen article |
| Pilot | Florim SensiTerre, Modulo listello, `content/products/florim-sensiterre-modulo-listello.json` |
| Design status | Approved: pull request #16 merged by the owner on 14 December 2026 (D-040) |
| Data status | No schema change. Every field the page reads is in the record today (field map below) |
| Implementation status | Steps 2 to 6 built on 14 December 2026 on the branch `product-sheet-build`: `inc/product-sheet.php` (route, model, head, structured data, request band's answers), `views/product-sheet.php`, `assets/css/product-sheet.css`, `assets/js/product-sheet.js` (D-041 to D-046). Approved: pull request #23 merged by the owner on 14 December 2026 (D-047). Locked: `docs/locks/product-sheet.md` |
| Last reviewed | 14 December 2026, after pull request #23 was merged into `main` (D-047), for the family's lock |

### Decided by the owner

- **The build, as built (D-047).** He merged pull request #23 on 14 December 2026 at 20:37 Athens time and wrote "23
  merged". His merge approves the page as built. The points below that he did not answer in words stay his to change.
- **GPT's design, for tile products (D-040).** "I need the product merge from the gpt suggestion for the single tile
  product, and the faucets from the gpt as well merged. Afterwards we build the specific faucet layout product page anew
  in another session". He wrote it on 14 December 2026 at 16:59 Athens time, merged #16, and at 19:08 wrote "ok i
  merged, build those".
- **Product data is edited only in the repository (D-021).** Nothing here is filled in WordPress Admin.
- **Head tags and structured data are built with the template (D-024)**, and the search rules are part of the design
  method (D-025).

### Built as the proposal draws them, and listed for the owner

The proposal's two "Questions for the owner" and its "Wording for review" are not answered. As for the tile collection
(D-027), they are built as drawn and listed in the build's pull request:

1. **The first article** is the one the collection's lead photograph names, where it names exactly one of this
   product's: Rosato 781828 for the pilot. See "The selection".
2. **The size guides** beside the pilot's four front views, which the designer reviewed. They are built for the pilot
   only, as a slot of the lock, because no field says which pictures were reviewed (D-046). See "The picture".
3. **The labels** of the "Wording for review" table (below, "Labels"). «Διακοσμητικό» and «Ματ» are not labels: they
   come from the record (`type`, the key facts).

### Not decided, and what the build does meanwhile

- **Title and description patterns** (open question 8 of `docs/STATE.md`): pending. Built as "Search and publication"
  writes (D-044).
- **The structured-data type** (D-044): an `ItemPage` whose main entity is a `Product`, with no offer. Pending.
- **A unit on sizes.** 394 of the 519 rows of `formats` of tile products print a size without a unit («30x30»). The
  page shows it as stored; the proposal wrote «30x30 cm». Adding the unit is the records' change, not the template's.
- **The product's own files.** Eight products (Mutina Faces & Figures) hold `downloads`: on request, the collection's
  files under shorter names. The page links to the collection's files («Αρχεία συλλογής») and lists none of its own.

### What the proposal replaced

| Today's page | The approved page |
| --- | --- |
| The 11 SensiTerre products: the pack's sheet: title row, gallery of four thumbnails, a list of finishes, a size row, the action above the choice | One choice above the action: the piece large, the four colours with their codes beside their swatches, the facts under them |
| The other 540 tile products: a plain WordPress post in the theme's frame | The same sheet, from the record |
| Codes in the pack's JSON; the picture changes only by script | Every finish's name and code in the HTML; a chosen article in the address (`?cod=`) |
| No room photograph | «Στον χώρο»: the collection's photograph that names this product, with links to its articles |
| No structured data | Built with the template (D-044) |

## Layout and information

The sections in reading order. "Record" paths are of the product record unless they say "collection". "Absent" says
what happens when a piece is missing. The phone layout is the proposal's at 390 px; from 761 px picture and panel
stand side by side at equal width; from 1051 px seven columns to five.

### 1. Breadcrumb

| | |
| --- | --- |
| Shows | Αρχική › the category › the collection › the product's name (the proposal's: no sub-category) |
| Reads | `category` (else the collection's), the collection's `name` |
| Absent | A category with no term, or a collection with no published page in this language: left out |

### 2. Title

| | |
| --- | --- |
| Shows | The name as the h1; the maker as a link to its brand page, «·», the type; «Στον χώρο», a jump to section 7 |
| Reads | `name`, `brand` → brand `name` and `slug`, `type` |
| Absent | No type: the maker alone. No room: no jump |
| Build | Where the record has a `summary` (9 products: Mutina Faces & Figures) it stands under the title as one paragraph. The proposal shows none: the pilot has none |

### 3. The picture (`#sheet`)

| | |
| --- | --- |
| Shows | The chosen finish's own photograph (`finishes[].image`, a position in `gallery`), whole, as a link that opens the viewer |
| Else | The product's own picture: the first picture of `gallery` that no finish names, else the card where the gallery is empty. A picture of one finish never stands for another |
| Else | The placeholder «Εικόνα σε αναμονή», with no link |
| Frame | 3:2 on a phone and from 1051 px, 1:1 from 761 to 1050 px (the proposal's) |
| Fit (D-046) | Contained with the system's 8% inset (`docs/rules/design.md`, imagery). The lock's slots (the pilot) are framed as the proposal frames them, past the studio margin, with the two size guides; their text is the first size's two sides with «cm», the unit of the maker's collection tables |
| Without script | The opening picture; where two or more finishes have a photograph, a list of links to each, by name |

### 4. Colours and codes

| | |
| --- | --- |
| Shows | One radio per finish: its swatch, its name, its surface where the record names one per finish (`group`), its code. Above them the readout: «Χρώμα» and the name, «Κωδικός Florim» and the code (script only, as the proposal) |
| Order | The collection's `colours[]` order for the finishes whose id is a colour's, then the record's order (D-043) |
| Code | `formats[].codes[finish.id]`: the first row that holds one. The finish's row gives its size and thickness |
| Reads | `finishes[].id`, `.name`, `.swatch`, `.status`, `.group`, `.image`, `.separate`; `formats[].codes.*` |
| Absent | No finishes (33 products): no chooser, no readout; the model once. A finish with no code: no code shown, no `?cod=`. No swatch: the dot grid. An article sold separately (`separate`): not a finish |
| States | A finish marked unavailable is crossed out with «Δεν διατίθεται» and cannot be chosen; one unknown says «Κατόπιν ερωτήματος». No tile product has either today |
| Phone | Four across; more wrap in rows of four |

### 5. Facts

| | |
| --- | --- |
| Shows | A table, «Μέγεθος», «Πάχος» and the surface's own label (`keyFacts[]` labelled Surface, else Finish), one row per row of `formats` that holds a finish's code (every row where none holds one) |
| Reads | `formats[].format`, `formats[].thickness`, `keyFacts[]` |
| Absent | A column with no value is left out. With no row of `formats`, the key facts' size and thickness make the one row. No value at all: no table |
| Build | The other key facts (material, production, real size, use, classification…: 9 products) are a second table of label and value under the first. The proposal draws none: the pilot has none |
| Values | As stored: «30x30», «9 mm» (a number of millimetres gets the unit with a non-breaking space) |

### 6. Actions

| | |
| --- | --- |
| Shows | «Ζητήστε δείγματα» (or «Αίτημα» where `enquiry.types` has no samples), the primary action; «Προσθήκη στη λίστα επιλογών» (script only); «Αντιγραφή στοιχείων» (script only); «Αρχεία συλλογής» |
| «Αρχεία συλλογής» | The collection's page at `#documents`, where the collection is published in this language and has `downloads` or `technical` |
| Without script | The request is a link to `?cod=<code>#enquiry` |

### 7. In the room (`#room`)

| | |
| --- | --- |
| Shows when | One of the collection's room photographs (the tile collection's room gallery, in its order) names an article of this product: a row of `shown[]` with `ref` this product and the code of one of its finishes. The first such photograph |
| Shows | The heading «Στον χώρο», the photograph (a link that opens the viewer), «Στη φωτογραφία της Florim», and one link for each row of the maker's list that names an article the site shows: this product's own first, then the others in the maker's order |
| Links | This product's article: `?cod=<code>#sheet`, selecting it on this page. An article of the collection: the collection's page at `?col&sur&cod#range`. Another tile product's article: that product's page at `?cod=<code>#sheet` |
| Each link | The swatch, «Name · Colour», and «size · surface · code» |
| Absent | Left out. A row with no code, or a code the records do not hold, is left out ("Leave out unverified items"). Today only the pilot has a room |

### 8. The request band (`#enquiry`)

The shared band carries the verified product and the selected article when requested. Preserve the visitor's
message and keep the attachment out of the visible form. Repeating the request must not duplicate the article.

### The viewer

A dialog: the product's picture with «Προηγούμενο χρώμα» and «Επόμενο χρώμα» (two finishes or more), the finish and
its code in the bar; or the room photograph alone. Escape and «Κλείσιμο» close it and return focus.

## The selection, as rules

1. The address names an article by `?cod=<code>`. It is valid when it holds exactly one `cod` and one finish has that
   code. The page then opens on that finish, the server prints it checked and the language links keep it.
2. Otherwise the page opens on the first article: the one of this product's articles that the collection's lead
   photograph (the first of its room gallery) names, where it names exactly one; else the first finish, in the order of
   section 4, that has a code; else the first finish.
3. A `cod` that no finish has, or two `cod`, opens on the first article with the notice «Ο κωδικός δεν βρέθηκε.
   Εμφανίζεται το Rosato.» (the first article's name).
4. Choosing a finish changes, together: the picture, the readout, the address (`?cod=`, replaced, not added to the
   history), the language links (`?cod=…#sheet`), the saved item and the request link.
5. The saved item of an article: `{ id: <product>-<code>, kind: selection, name: «Modulo listello 781829», sel:
   «SensiTerre · Mattone · 30x30 · 9 mm · Ματ», href, image }`; of a finish without a code, or of a product without
   finishes, the model.
6. The copied line: «Florim · SensiTerre · Modulo listello · Mattone · 30x30 · 9 mm · Ματ · 781829».

## Query parameters of a selection

| Key | Value | Example |
| --- | --- | --- |
| `cod` | An article code of this product | `/products/florim-sensiterre-modulo-listello/?cod=781829` |

The site's short key (D-036), which the enquiry's rules accept. The proposal's notes wrote `?cod=` too.

## Heading outline

| Level | Greek | English | Source |
| --- | --- | --- | --- |
| h1 | Modulo listello | Modulo listello | `name` |
| h2, hidden | Χρώματα και κωδικοί | Colours and codes | Label |
| h2 | Στον χώρο | In the room | Label; only with a room |
| h2 | Ρωτήστε για το Modulo listello | Ask about Modulo listello | The band |
| h2, hidden | Το αίτημά σας | Your enquiry | The band |

The facts table's caption is «Στοιχεία για όλα τα χρώματα» (hidden), the second table's «Άλλα στοιχεία».

## Labels

| Key | Greek | English |
| --- | --- | --- |
| room_jump, room | Στον χώρο | In the room |
| options | Χρώματα και κωδικοί | Colours and codes |
| colour | Χρώμα | Colour |
| code_of | Κωδικός {Brand} | {Brand} code |
| legend | Χρώμα · Κωδικός {Brand} | Colour · {Brand} code |
| spec | Στοιχεία για όλα τα χρώματα | Specifications for all colours |
| more (build) | Άλλα στοιχεία | Further specifications |
| size, thickness | Μέγεθος, Πάχος | Size, Thickness |
| samples / enquiry | Ζητήστε δείγματα / Αίτημα | Request samples / Enquiry |
| save, save_short, saved_short | Προσθήκη στη λίστα επιλογών, Αποθήκευση, Στη λίστα | Add to shortlist, Save to list, In your list |
| copy | Αντιγραφή στοιχείων | Copy specifications |
| copied, manual | Τα στοιχεία αντιγράφηκαν. Επιλέξτε το κείμενο για αντιγραφή. | Specifications copied. Select the text to copy. |
| files | Αρχεία συλλογής | Collection files |
| pictured | Στη φωτογραφία της {Brand} | In {Brand}’s photograph |
| enlarge, prev, next, close | Μεγέθυνση εικόνας, Προηγούμενο χρώμα, Επόμενο χρώμα, Κλείσιμο | Enlarge image, Previous colour, Next colour, Close |
| pending | Εικόνα σε αναμονή | Image pending |
| not_found | Ο κωδικός δεν βρέθηκε. Εμφανίζεται το {first}. | Code not found. Showing {first}. |
| colours (description) | Χρώματα | Colours |

## Pictures and their alternative text

| Picture | Alternative text |
| --- | --- |
| The product's picture | The picture's own `alt` («Modulo listello Mattone, διακοσμητικό»); it changes with the photograph, and the viewer keeps it |
| Swatches, the room links' chips | Empty: the name stands beside them |
| The room photograph | Its own `alt`, which describes the scene and names the floor |
| The size guides | Hidden from assistive technology: they repeat the table |

## Sparse records to test on

| Record | Holds |
| --- | --- |
| `mutina-faces-figures-ears` | Two finishes without codes, a summary, six key facts: the second table |
| `florim-matrice-trama-3` | 24 finishes over three sizes |

## The other tile products

Counted on 14 December 2026 over the 551 tile product records (124 collections, all `status: review`):

| What | Products |
| --- | --- |
| Finishes: none / one / more than four / more than twelve (most 24) | 33 / 40 / 248 / 33 |
| Rows of `formats`: none / one / more (most 3) | 42 / 502 / 7 |
| Pictures in `gallery`: none / one / more | 21 / 224 / 306 |
| A photograph for every finish / for none, with a gallery | 334 / 154 |
| A surface per finish (`group`) | 139 |
| A finish without a code | 9 |
| Finish ids that are the collection's colour ids: all / some / none | 297 / 7 / 214 |
| A `summary` / `downloads` / other key facts | 9 / 8 / 9 |
| A room photograph that names an article of theirs | 1 (the pilot) |

## Field map

Step 3 of `docs/page-workflow.md`. Outcomes as in the tile collection's: **Exists**, **Derived**, **New, the maker
states it**, **New, editorial**, **Unknown**.

| Section | Piece | Outcome | Record path | Modulo listello |
| --- | --- | --- | --- | --- |
| Breadcrumb | Category, collection, name | Exists | `category`, `collection` → `name`, `name` | Πλακάκια, SensiTerre, Modulo listello |
| Title | Maker, type | Exists | `brand`, `type` | Florim, Διακοσμητικό |
| Title | Sentence | Exists | `summary` | None: Florim prints none (the record's `unknown`) |
| Picture | Each finish's photograph | Exists | `finishes[].image` → `gallery[]` | Four, 1600 × 1600, alt in both languages |
| Picture | The product's own picture | Derived | The first `gallery` picture no finish names, else `media.card` | None needed |
| Picture | Reviewed front view, size guides | Unknown; a slot meanwhile (D-046) | – | The lock's slot |
| Colours | Names, swatches, states, surfaces | Exists | `finishes[]` | Four, documented |
| Colours | Order | Derived | The collection's `colours[]` | Rosato, Mattone, Amaranto, Carbone |
| Colours | Code of each | Derived | `formats[].codes[finish.id]` | 781828 to 781831 |
| Facts | Size, thickness | Exists | `formats[].format`, `.thickness` | 30x30, 9 mm |
| Facts | Surface | Exists | `keyFacts[]` Surface | Ματ / Matte |
| Facts | Unit of the size | Unknown | – | Not stored: shown as «30x30» |
| Actions | Request type | Exists | `enquiry.types` | samples, info |
| Actions | Files | Exists | The collection's `downloads`, `technical` | Two files, on request; a technical table |
| Room | Photograph and its rows | Exists | Collection `media.*.shown[]` with `code` and `ref` (D-029) | The hero: Sabbia 781531, Rosato 781828 |
| Room | Each row's facts | Derived | This product's `formats`; the collection's `formats` | 30x30 · Ματ; 120x120 cm · Matte - R10 + PTV |
| Selection | The first article | Derived | Collection lead photograph's `shown[]` | 781828 |
| Request | Article | Derived | `id`, the code | – |
| Packing, GTIN, uses of the decor, slip rating | – | Unknown | – | Off the page. The floor tile's slip rating is never applied to the decor (the proposal's notes) |

No schema change, no new record value: the page reads what the records hold.

## Search and publication

From part 4 of the proposal's notes and `docs/design/SEO_MEDIA.md`. **Decided** means the owner or a rule he approved
says so; **pending** means it awaits him; the build does what is written meanwhile.

| Decision | Requirement for this family | State |
| --- | --- | --- |
| Page identity | One maker's product, named with its collection and maker. Afoi Deli is the distributor | Decided (`SEO_MEDIA.md`) |
| Title | `{Name} · {Collection} · {Brand} · Αφοί Δελή` (`· Afoi Deli`); `seo.title` overrides it | Pending (open question 8; D-044) |
| Description | `summary` where the record has one; else a line of what the page shows: «{Name} · {Type} · {Collection} · {Brand}. {size · thickness · surface}, …. Χρώματα: {names}.» `seo.description` overrides it | Pending (D-044) |
| The one h1 and the headings | The outline above, in the HTML before any script | Decided (proposal) |
| Facts in the HTML | Name, maker, type, every finish's name and code, the facts table, the room's links | Decided (D-025, proposal) |
| Canonical | The page's own address in its language, without a query | Decided (`SEO_MEDIA.md`) |
| Other language | `hreflang` `el`, `en` and `x-default` (Greek), where the record is published in both | Decided |
| Selections | `?cod=` on the same address, canonical to the address without a query, never in the sitemap | Decided (`SEO_MEDIA.md`) |
| Indexing | `noindex` while the theme's stage is not production, or the record's `status` is not `published`, or it has `flags` (as the tile collection, D-031; open question 18) | Decided |
| Sitemap | Published tile products, both languages, no query addresses | Decided; built with the site's sitemap, later |
| Structured data | An `ItemPage` (url, name, description, inLanguage, breadcrumb) whose `mainEntity` is a `Product`: name, url, `brand` (a `Brand` with its page), `category` (the type), `image` (the page's picture without a query), `description` only where the record has a summary; and a `BreadcrumbList` matching the trail. No `Offer`, price, availability, rating, GTIN, article code or `ProductGroup` | Pending (D-044). A `Product` with no offer is not eligible for Google's product snippets; Search Console may list it as such |
| Who prints the head tags | The theme, as for the tile collection (D-031) | Built |
| Social picture | `og:image`: the first article's photograph, else the product's own picture | Built; pending the owner |
| Pictures | Real `img` with `width`, `height` and the alt text above; the opening picture loaded at once, swatches and the room lazily | Decided |
| Links | The brand, the category, the collection, the collection's files, the room's articles | Decided |
| `llms.txt` | Not this family's | Decided: later, for the site |

**What the patterns give for the pilot** (pending; for the owner to read):

| | Greek | English |
| --- | --- | --- |
| Title | Modulo listello · SensiTerre · Florim · Αφοί Δελή | Modulo listello · SensiTerre · Florim · Afoi Deli |
| Description | Modulo listello · Διακοσμητικό · SensiTerre · Florim. 30x30 · 9 mm · Ματ. Χρώματα: Rosato, Mattone, Amaranto, Carbone. | Modulo listello · Decor · SensiTerre · Florim. 30x30 · 9 mm · Matte. Colours: Rosato, Mattone, Amaranto, Carbone. |

**The questions the page answers**, from part 4 of the notes:

| Question | Answered by | Field | If the field is empty |
| --- | --- | --- | --- |
| What is the piece, its collection and maker? | Trail, h1, credit | `name`, `type`, `collection`, `brand` | Left out |
| What does each colour look like? | The picture and the swatches | `finishes[].image`, `.swatch` | The product's own picture, else the placeholder |
| Which code goes with my colour? | Each finish's label | `formats[].codes` | No code shown; never read from a file name |
| What size, thickness and surface? | The facts table | `formats[]`, `keyFacts[]` | Only what the record holds |
| Which items are in the room? | The room's links | Collection `media.*.shown[]` | Section left out |
| Where are the documents? | «Αρχεία συλλογής» | The collection's `downloads` | Link left out |
| Can I ask for this sample? | The action and the band | `enquiry.types`, the chosen code | The model alone |
| Is the decor right for my floor? | Nothing on this sheet | – | No claim; the showroom answers |

## Verification and handoff

| Scenario | Expected | State |
| --- | --- | --- |
| The pilot, both languages, 390 and 1440 px | Beside the proposal; every difference listed | Done on the test site, 14 December 2026 (`docs/STATE.md`) |
| Every tile product, without script | 200 in both languages, one h1, every finish's name and code in the HTML, canonical, `hreflang`, description, robots, JSON-LD that parses and sells nothing | Verified: 551 products, 1,102 pages, 5,998 codes |
| Every tile product, with script | No console error; the script's chosen finish equals the server's; no sideways scroll at 390 px | See `docs/STATE.md` |
| The selection | Mattone: picture, readout, address, language link, saved list, copied line, request chip; Escape and arrows in the viewer; the room link; a wrong and a repeated code; `?cod=781831#enquiry` | Verified in Chrome, Greek at 390 px and English at 1440 px |
| A request | Sent with the article named in words | Verified with the mail caught on the test site |
| Products of other kinds | The page they had | Verified on 400 records of other categories |
| Sparse records | As "Sparse records to test on" | Looked at in Chrome at 390 and 1440 px |
