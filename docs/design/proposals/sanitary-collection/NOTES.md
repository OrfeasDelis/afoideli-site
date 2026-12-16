# Itaca · Ceramica Cielo

## 1. Summary

**sanitary-collection** · GPT · 16 December 2026 · [Itaca](../../../../content/collections/ceramica-cielo-itaca.json) · `/collections/ceramica-cielo-itaca/` and `/en/collections/ceramica-cielo-itaca/`

> In general make the browsing feel more natural.
> The main browsing anchor is type of installation, then finish, then collection, then brand

> i think i dont want the product type/names underlined, they should be underlined when hovered or selected

> Also the "save me" ribbon, needs to be a + symbol. It is a signature of our website identity.
>
> Also we will use the official scrapped images for the cielo finishes. All finished should be round same to the collections before, and same to the ones cielo shows in its website. This will apply to all sanitary ware, cielo is the base of comparison

The collection and every product use the same **+** to save. Round photographs show the maker’s finish in the palette, the preview strip and the selected sample.

Choose **Νιπτήρες → Με έπιπλο** in a single click. Itaca has six matches. Open **Όλα τα είδη υγιεινής** to see all eight, or choose Teseo to see its two. Finish, collection and brand follow in that order. Product details open on demand.

[All four categories, Greek](screens/opener-el.jpg) · [Across collections, English](screens/desktop-en.jpg) · [Wall-mounted WC in Agave](screens/agave-el.jpg) · [Code search on a phone](screens/codes-el.jpg) · [Round Cielo finishes](screens/finishes-el.jpg)

| Itaca • Greek | Itaca • English |
| --- | --- |
| ![Phone, Greek](screens/phone-el.jpg) | ![Phone, English](screens/phone-en.jpg) |

![Desktop, Greek](screens/desktop-el.jpg)

Run `npm run preview` on this branch. Start with [Itaca in Greek](http://localhost:3205/proposals/sanitary-collection/) or [English](http://localhost:3205/proposals/sanitary-collection/en.html). The companion view shows [all collections in Greek](http://localhost:3205/proposals/sanitary-collection/browse.html) or [English](http://localhost:3205/proposals/sanitary-collection/browse-en.html). The automated WordPress preview shows the existing theme.

## 2. The visitor

Someone planning a bathroom already knows what will fit. The main action is to **choose how a fixture will be installed**. Then they can compare finishes and models, check the size or article number, save a piece or ask for a drawing.

## 3. Sections, in reading order

| Section | Visitor question | What appears and its source | If absent | Phone |
| --- | --- | --- | --- | --- |
| Room and identity | Which range is this? | Breadcrumb, collection name, brand, designer from keyFacts, media.hero, three captioned product gallery scenes and the shared save action. | Omit an unknown designer or scene. Keep a labelled placeholder if a photo fails. | Room first. Swipe, use arrows or enlarge. |
| Fixture rows | What fits my installation? | One row per fixture. Select the whole row by its name, or choose an installation directly. Use subs, parent sub, kind and mounting. | Show only choices that exist in Itaca. The wider view includes both requested bath positions with an enquiry when empty. | Labels wrap beside the fixture, then stack below 390 px. |
| Compare and ask | Can I see other collections? | All sanitary ware carries the installation and finish to the comparison. Enquire leads to the existing Itaca form. | Keep the collection context without a model. | Two text actions below the rows. |
| Results and filters | What matches? | Matching count, finish, collection, brand, then optional code search. Swatches use finishes.name, swatch and group. Filters clear incompatible later choices. | Omit unavailable samples. Keep a failed sample's name. Offer Clear and an enquiry for empty results. | Count and search first, three controls below. The labelled palette opens in place. |
| Products | Which model, size and code? | First eight matches, then Show all. Use media.card, imageMode, type, name, keyFacts, slug and save. In the comparison each card names the collection and maker. | Omit missing sizes and codes. Identify a cabinet measurement as such. Extra pieces stay accessible separately. | Two columns, four from 1051 px. |
| Files and options | Can I get this drawing? | Itaca cards open to show option codes, enquiry and downloads by label and type. | No guessed reference or dummy file. | Expand a single card in place. |
| Collection and PDF | Who designed it and where is the catalogue? | Open the collection description, close-up, keyFacts, catalogue request and showroom link. | Omit missing facts and files. | Photo above text. |
| Enquiry | What will I send? | Shared form. Requests add the model, unambiguous code, finish part and document to the editable message. | A general request retains Itaca. | Existing stacked form. |

### Installation choices

The companion uses the four sanitary collections [Itaca](../../../../content/collections/ceramica-cielo-itaca.json), [Enjoy](../../../../content/collections/ceramica-cielo-enjoy.json), [Teseo](../../../../content/collections/ceramica-cielo-teseo.json) and [APP - APPLIGHT](../../../../content/collections/ceramica-flaminia-app.json). The numbers below count distinct products in each choice. A product can fit two installations.

| Fixture | Across collections | Itaca |
| --- | --- | --- |
| WCs | 12 total. Floor-mounted 3, wall-mounted 8, back to wall 2 | Floor-mounted 1, wall-mounted 1 |
| Washbasins | 26 total. With furniture 8, floor-mounted 2, wall-hung 7, on top 6, undermount 2, semi-recessed 2 | With furniture 6, floor-mounted 2, on top 1 |
| Bidets | 5 total. Wall-hung 3, floor-mounted 2 | Wall-hung 1, floor-mounted 1 |
| Bathtubs | Built-in and freestanding. No models recorded yet. | No row |
| Complementary pieces | 8 seats, covers, fittings and modules | 5 fittings and modules |

- A vanity goes under **With furniture**. The cabinet's mounting does not establish how the basin is fixed. Floor-mounted basins include documented pedestal and freestanding models. The two Teseo shelf combinations remain under all washbasins until their installation is documented.
- EJVA appears under floor-mounted and back to wall. AP117RG appears under back to wall only. A dual-mount basin appears in both applicable choices. Never infer installation from pictures.
- Keep material groups distinct. Cielo ceramic, lacquer, wood and towel rail choices are separate, as are Flaminia finishes. Match only products that carry the selected finish. A selection describes one part. Saving retains the base product.
- **Photo check before import.** All 16 numeric Itaca finish image references disagree with the captions at those zero-based positions. For [ITVSK](../../../../content/products/ceramica-cielo-itaca-wall-hung-rimless.json), index 2 is Lino and index 3 is Agave. The proposal uses 15 independently captioned ceramic scenes. The remaining wood association needs verification. Where there is no verified scene, the card retains its labelled reference photo. Do not shift every maker's indexes.

### Build

Use the official finish photographs collected from each manufacturer and stored in the catalogue. For Cielo use the round sample from the record’s `swatch` field. Keep the highlights, shading and wood grain visible. Trim just the narrow white margin in the browser. Use the same round frame for every sanitary ware maker, always with that maker’s own sample. Keep the finish name if the image is missing. Never substitute a painted colour, a room photo or another maker’s material.

These are static examples with 18 and 51 product cards. For WordPress keep the D-107 indexed listing, server-side counts and filtering before pagination, bounded HTML, ordinary links to further batches and both language routes. Preserve the installation and finish across scopes. Keep temporary filter selections out of the sitemap. Serve correctly sized card crops and swatches, prioritising the opening photograph. Recheck query and performance budgets on staging.

## 4. Search and answers

### Heading order inside main

- H1 Itaca
  - H2 18 προϊόντα / 18 products, updated with the selection
    - H3 Φινιρίσματα / Finishes, hidden until opened with scripts enabled
    - H3 per translated product
  - H2 Η συλλογή / The collection, inside the disclosure
    - H3 Αρχεία / Files, inside the disclosure
  - H2 Ρωτήστε για το Itaca / Ask about Itaca
  - H2 Το αίτημά σας / Your enquiry, visually hidden

The companion has H1 Είδη υγιεινής / Sanitary ware, the same count and product structure starting with 51 products, then the shared showroom invitation.

| Question | Answer | Record fields | In initial HTML? | If absent |
| --- | --- | --- | --- | --- |
| Who makes it and who designed it? | Identity and collection details | brand, name, keyFacts, intro | Yes | Omit missing credit. |
| How does it look? | Room, gallery, close-up and cards | media.hero, media.card, gallery captions | Yes | Use the available photographs. |
| What fits? | Fixture rows and model names | subs, sub, kind, mounting, type | Labels and products yes. Filtering requires script. | Keep unclassified pieces in the wider list. |
| What finishes exist for this part? | Labelled palette | finishes, group, name, swatch | Yes. Membership narrows interactively. | Keep documented names. |
| Is the photo of the chosen finish? | Card and reference label | Verified caption and finish | Default photo yes. Alternatives load on selection. | Label the standard picture. |
| Can I compare makers? | Comparison controls and cards | brand, collection | Names yes. Selection needs script. | Disable incompatible options. |
| Which code, size and files? | Cards and disclosures | keyFacts, downloads | Yes for Itaca. Individual Flaminia finish codes appear on selection. | Leave unknown facts out. |
| Can I ask about an exact combination or an unlisted bath? | Enquiry and showroom | enquiry, product paths, shared contact | Yes. Prefill needs script. | Ask the showroom. No claim of availability. |

Describe the room and visible fixtures in the hero alt, each identified piece in gallery images, the close-up detail, the model and view on standard cards and the verified finish in replacement photos. Use empty alt on samples beside text and decorative icons.

## 5. What changed from the page as it stands, and why

The first choice is now an installation. The permanent colour grid and repeated index are gone. The room sits beside three concise rows. The comparison shows all four rows. Technical files and the longer collection story open only when needed.

Product types, card names and linked gallery captions are plain at rest. Hovering over the photo or name underlines the product name. Selected fixture and installation choices stay underlined, as do products saved to the shortlist. Removing the selection clears the underline once the pointer leaves. Keyboard focus and pressing a link also show the underline.

| Greek labels | English labels |
| --- | --- |
| Τοποθέτηση · Λεκάνες · Δαπέδου · Κρεμαστές · Σε επαφή με τον τοίχο | Installation · WCs · Floor-mounted · Wall-mounted · Back to wall |
| Νιπτήρες · Με έπιπλο · Δαπέδου · Κρεμαστοί · Επικαθήμενοι · Υποκαθήμενοι · Ημιένθετοι | Washbasins · With furniture · Floor-mounted · Wall-hung · On top · Undermount · Semi-recessed |
| Μπιντέ · Κρεμαστά · Δαπέδου | Bidets · Wall-hung · Floor-mounted |
| Μπανιέρες · Εντοιχιζόμενες · Ελεύθερες | Bathtubs · Built-in · Freestanding |
| Δεν υπάρχουν ακόμη μπανιέρες στον κατάλογο. · Δεν βρέθηκαν προϊόντα. | There are no bathtubs in the catalogue yet. · No matching products. |
| Σχεδιασμός · Όλα τα είδη υγιεινής · Συλλογή Itaca · Ρωτήστε μας | Design · All sanitary ware · Itaca collection · Enquire |
| Φινίρισμα · Συλλογή · Εργοστάσιο · Όλες / Όλα · Καθαρισμός | Finish · Collection · Brand · All · Clear |
| Φινιρίσματα · Όλα τα φινιρίσματα · Κεραμικό · Λάκα · Ξύλο · Πετσετοκρεμάστρα | Finishes · All finishes · Ceramic · Lacquer · Wood · Towel rail |
| προϊόν · προϊόντα · Αναζήτηση με κωδικό · Κωδικός · Έπιπλο | product · products · Search by code · Code · Cabinet |
| Εμφάνιση όλων · Εμφάνιση λιγότερων · Συμπληρωματικά είδη | Show all · Show fewer · Complementary pieces |
| Αίτημα & αρχεία · Κωδικοί & αρχεία · Ζητήστε αρχείο · Η συλλογή & ο κατάλογος PDF | Enquiry & files · Codes & files · Request a file · Collection & PDF catalogue |
| Η συλλογή · Αρχεία · Ζητήστε το αρχείο · Κλείστε ραντεβού | The collection · Files · Request file · Book an appointment |
| Ενδεικτική φωτογραφία · Εικόνα σε αναμονή · Αποθήκευση · Στη λίστα · Προσθήκη στη λίστα επιλογών | Reference photo · Image pending · Save · Saved · Add to shortlist |
| Φωτογραφίες της συλλογής · Η συλλογή Itaca · Μεγέθυνση · Προηγούμενη φωτογραφία · Επόμενη φωτογραφία · Κλείσιμο | Collection photos · Itaca in context · Enlarge · Previous photo · Next photo · Close |

## 6. Needs a field

No new field for the installation rows. Makers must supply missing bath records, undocumented mountings, exact finish photographs and any verified combinations. Afoi Deli owns the grouping and initial product order. The [collection guide](../../collect/sanitary.md) covers the source records.

## 7. Rules this changes

The owner extends the [design rules](../../../rules/design.md) for round collection finishes to every sanitary ware sample, including the comparison view, filters and compact strips. This replaces the default square swatch outside the collection page. Other images and cards keep their geometry. The collection save action now uses the same plus as product cards, an exception to reserving the plus on text buttons for opening controls. It turns to × when saved, alongside the updated label and pressed state.

The owner requested an exception to the usual underlined links in the [accessibility rules](../../../rules/accessibility.md) and [design rules](../../../rules/design.md) for product names. Keep the existing keyboard focus ring and keep text links for navigation, makers and files underlined.

The collection has no lock. The comparison is a demonstration inside this proposal. Adopting it for the [locked sanitary category](../../../locks/sanitary-category.md) would change the subcategory line, separate type, kind and mounting controls, filter order and More filters panel. It would also replace the two views, card sizing control and default sort in this example. Preserve the category URLs, pagination and empty-bath indexing rule in a build. No lock, theme, shared component or record changed here.

## 8. Questions for the owner

None required to review. The only grouping judgement for floor-mounted basins is to show pedestal and freestanding together, with the individual model still named.

## 9. Not checked

Checked round samples in both languages on the Itaca and comparison pages in Chromium. Verified the plus on the collection and product cards, adding a selection, removing it and choosing a finish.

Verified the revised underlines in both languages on Itaca and the comparison page in Chromium at 1440 px with a mouse and keyboard and at 390 px with touch emulation. Checked selecting and clearing an installation, saving and removing a product, and opening a gallery caption.

Local Chromium checks covered Greek and English, 320–1600 px, keyboard gallery navigation and Escape, reduced motion, disabled scripts, save, code lookup, drafts, filters, language changes and moving between collections. The two language versions each passed 295 fixture or installation and finish combinations for Itaca and 518 in the wider view. Automated accessibility checks covered the opening, palette and selected states of the new controls and grid.

The local preview includes a subset of destination pages. Product links use the real localized routes. Physical devices, Safari, Firefox, assistive technology, email delivery, WordPress integration, staging performance and production indexing remain unverified.
