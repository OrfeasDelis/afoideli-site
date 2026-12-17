# Furniture product · Draft

## 1. Summary

**Family** `furniture-product` · **Pilot** Ceramica Cielo Ares · **Designer** GPT-6 (Codex) · **17 December 2026**

> OK LETS' CONTINUE

I interpreted this as continuing the category and collection drafts with the third page in the [furniture brief](https://github.com/OrfeasDelis/afoideli-site/pull/57). The owner's earlier request still guides the product page.

> Furniture is a special and quite customizable area so we need to tread carefuly. I want to be as detailed as possible but not over the line for anything.

Start with the photograph. Give each real decision a separate control. **Ares** pairs finishes by part, **Alicudi** narrows article codes, and **Matrix 070** explains a pictured composition. The same **+** saves a selection or the whole model. Each enquiry carries the information the visitor can actually choose.

**Design review only.** The automated WordPress preview serves the existing theme. Review the screenshots or try the linked files through the repository's stand. The D-113 record changes, the Ares outline and production enquiry support still need to reach the build. Only this proposal folder changes.

[Greek desktop](screens/desktop-el.jpg) · [Greek phone](screens/phone-el.jpg) · [English phone](screens/phone-en.jpg) · [Try finishes](screens/finishes-en.jpg) · [Finish preview on a phone](screens/finishes-phone-el.jpg) · [Alicudi](screens/alicudi-en.jpg) · [Article codes](screens/codes-phone-el.jpg) · [Matrix 070](screens/matrix-en.jpg)

![Ares, desktop in Greek](screens/desktop-el.jpg)

<details>
<summary>Ares on a phone · Greek</summary>

![Phone, Greek](screens/phone-el.jpg)

</details>

<details>
<summary>Ares on a phone · English</summary>

![Phone, English](screens/phone-en.jpg)

</details>

### Try the choices

Run `npm run preview` from the repository root. Start at [Ares in Greek](http://localhost:3205/proposals/furniture-product/) or [Ares in English](http://localhost:3205/proposals/furniture-product/en.html). The language links in the footer retain the selection.

| Product | Greek | English | Useful test |
| --- | --- | --- | --- |
| [Ares](http://localhost:3205/proposals/furniture-product/en.html?bas=ceramic-agave&cab=wood-rovere-naturale&tap=aslai) | [index.html](index.html) | [en.html](en.html) | Choose Agave and Rovere naturale. Switch to lacquer, change the tap hole and compare the two part numbers. |
| [Testadura · Alicudi](http://localhost:3205/proposals/furniture-product/alicudi-en.html?fin=white-matt-ceramic&w=121#codes) | [alicudi.html](alicudi.html) | [alicudi-en.html](alicudi-en.html) | Try 121 and matt white. Compare the eight possible articles with the two at 91. |
| [Smile · Matrix 070](http://localhost:3205/proposals/furniture-product/matrix-en.html) | [matrix.html](matrix.html) | [matrix-en.html](matrix-en.html) | Open the drawing, then the lacquer chart. The photographed base is 7036. The chart alone cannot assign a finish to this set. |

![Ares with an Agave ceramic basin and Rovere naturale cabinet in an illustrative finish study](screens/finishes-en.jpg)

<details>
<summary>Choosing cabinet finishes on a phone</summary>

![Ares, finish selection in Greek](screens/finishes-phone-el.jpg)

</details>

<details>
<summary>Alicudi by Inda · drawing references and codes</summary>

![Alicudi in English, width 121 and matt white](screens/alicudi-en.jpg)

![Alicudi on a phone, the corresponding sheet entries](screens/codes-phone-el.jpg)

</details>

<details>
<summary>Matrix 070 by Zebis · pictured parts and collection charts</summary>

![Matrix 070 with Smile's lacquer chart open](screens/matrix-en.jpg)

</details>

## 2. The visitor

A homeowner or architect wants to recognise a piece, see what fits, understand which parts can change and leave the showroom team enough information to check it. The main action is **enquire about the selection**. The visitor can also keep two alternatives with **+**, copy the chosen Ares specification or ask for an available sheet.

## 3. Sections, in reading order

| Section | Visitor question | Content and source | When missing | Phone |
| --- | --- | --- | --- | --- |
| Trail, heading and save | What is the piece and who makes it? | Category, collection, maker, model and type from product `collection`, `category`, `brand`, `name`, `type`, series facts and recorded description. Ares size from `keyFacts`. | Omit unknown measurements and summaries. Use a short display name and the type together. | Collapsed trail, maker line and separate **+** above the name. |
| Gallery | What does it look like? | Ordered product `gallery[]`, documented captions and contained studio shots or drawing. Full-size viewer, thumbnails, arrow keys and swipe. | Skip absent views, replace a failed image with the theme placeholder. | Square gallery, thumbnails and swipe. The drawing also opens from a text link. |
| Ares finish study | Can I compare colours together? | A manually drawn pair of outlines on this product's own neutral front, gallery index 3. Actual `finishes[].swatch` images supply both material layers. | Without a checked tracing, front image or samples, keep the photographs and choices. Suppress unsupported previews. | The smaller study stays in view while choosing on tall phones. Short viewports scroll normally. |
| Ares choices | Which finishes and articles do I need? | One ceramic group and one cabinet choice across lacquer and wood from `finishes[].group`. Tap-hole variants and cabinet codes from Cielo's collected `parts[]`. | No invented finish pairing. Missing sample leaves a name. Missing codes do not suppress a documented option. | All swatches wrap. Names can be expanded. Two tap-hole controls stay together. |
| Alicudi choices | Which versions are candidates? | Two documented ceramic samples and six printed width references. Read the matching codes from the table. The maker's `sheet.codes` supplies all 36. | Without version evidence, keep every candidate. Without a table, omit the width control. | One row of widths, matching codes wrap. |
| Matrix 070 parts | What is pictured? | Base, top, basin and mirror from `summary` and the maker's parts line. The drawing comes from `gallery[]`. | Only stated parts. No overall width, inferred model code, model-specific finish selector or promised scope of supply. | Labels beside descriptions. Drawing and chart links before enquiry. |
| Request and file actions | Can I ask about this exact choice? | The shared form uses model identity, chosen references and the requested document from `downloads[]`. | No file action without a document. Keep model-level enquiry for a composition. | Text actions wrap and remain in the page flow. |
| Product-specific detail | What else do I need to check? | Ares construction, designer and manufacturer tool beside a copyable selection. Testadura collection link beside the article table. Four Smile charts and printed codes from collection `charts[]` and collected material charts. | No unsupported tool link, unverified code meaning or unlisted chart. | Stack sections. Tables retain their headers and scroll locally. Charts expand under material names. |
| Enquiry band | How do I reach Afoi Deli? | Existing compact form and showrooms. A new selection replaces its previous generated line and retains the visitor's writing. | The standard collection or product context remains available. | Existing shared layout. |

### Choice rules and evidence

- **Ares** has 27 ceramic, 18 lacquer and 5 wood finishes. A cabinet gets lacquer **or** wood. Cielo's sidecar withholds cabinet Lino pending conflicting sources. The Corallo and Lino room captions name the scenes. Neither is assigned to an exact two-part selection. A fresh visit leads with the Corallo photograph. The starting samples are the first on the documented lists, gloss white and Fumo. Changing a finish or opening a selection link shows the separate study. [Cielo evidence](../../../../scraping/CERAMICA-CIELO/ARES/data/collected.json) · [Product record](../../../../content/products/ceramica-cielo-ares-cabinet-unit-with-washbasin.json)
- **D-111 preview.** The study uses the two outlines in this draft's `.sp-elevation`, in percentages of the 1000 × 750 Ares front view. It excludes the wall, floor, tap and plinth. The wood follows the door and curved returns. This is a draft Afoi Deli tracing for Ares only. Cielo's photographs stay untouched, and the saved list uses the source image. It illustrates finish placement only. The tap remains visible even when the no-hole option is chosen.
- **Alicudi** keeps the sheet's six references 61, 71, 81, 91, 101 and 121. The drawing provides no unit. The 120 cm base note cannot be assigned to a specific version. Do not equate it with 121. The first five widths each have two candidates per finish, and 121 has eight per finish. Do not decode suffixes or choose the first code automatically. The 56 furniture finishes belong to Testadura. [Inda sheet evidence](../../../../scraping/INDA/TESTADURA/data/collected.json) · [Product record](../../../../content/products/inda-testadura-alicudi.json)
- **Matrix 070** shows an MDF push-to-open drawer base in matt lacquer 7036, a 12 mm solid surface top, TOP 046 porcelain basin and an adjustable illuminated mirror. The 53 printed chart entries belong to Smile. Only lacquer, melamine and oak-veneered plywood charts appear on the model source. Surfaces is a collection chart. There is no confirmed 7036 → L7036 mapping. Do not infer width from 070. [Product record](../../../../content/products/zebis-matrix-070.json) · [Collection charts](../../../../content/collections/zebis-smile.json)
- **Street** remains a collection with 44 configuration references. A future module needs its own record. Itaca 128 keeps its existing sanitary product address.

| Ares part | Choice | Maker's reference |
| --- | --- | --- |
| Ceramic basin | One tap hole | ASLAI |
| Ceramic basin | No tap hole | ASLAISF |
| Cabinet | Lacquer | ASMTL |
| Cabinet | Wood | ASMTE |

## 4. Search and answers

### Heading order inside main

| Example | Outline |
| --- | --- |
| Ares | H1 Ares — Floor-standing vanity with ceramic washbasin → H2 Washbasin → H2 Cabinet → H2 Tap hole → H2 Construction → H2 Your selection |
| Alicudi | H1 Alicudi — Top with integrated ceramic washbasin → H2 Basin finish → H2 Width on drawing → H2 Article codes by version → H2 Testadura → H2 Article code table |
| Matrix 070 | H1 Matrix 070 — Wall-hung vanity with a vessel basin → H2 Composition as shown → H2 Smile colour charts → H2 Materials and codes |
| Every example | H2 Ask about [name] → H2 Your enquiry (visually hidden). |

| Visitor question | Where answered | Evidence | In initial HTML? | If unknown |
| --- | --- | --- | --- | --- |
| Who makes it and what is it? | Trail, maker and title | Product `name`, `type`, `brand`, `collection`, summary and collection facts | Yes | Retain only documented type and name. |
| How does it look? | Gallery and captions | `gallery[]`, maker captions | Yes | Omit absent shots. A sample is never treated as a room. |
| How big is it? | Ares title, Alicudi choices, Matrix drawing | `keyFacts`, collected sheet widths, `gallery[]` drawing | Yes where stated | Label unitless references, omit unknown dimensions. |
| Can I see the basin and furniture together? | Ares study and palettes | `finishes[]`, neutral view, draft outlines | Samples and names yes, simulation interactive | Original photographs and names stay available. |
| Which finish and code belong to each part? | Ares choices and summary | `finishes[].group`, Cielo `parts[]` | Yes, the summary follows selection | Never generate a combined order code. |
| Which article matches this width? | Alicudi controls and labelled table | Inda `products[].sheet.codes[]` | All entries yes, filtering interactive | Show all possible references, ask for version confirmation. |
| What is included? | Composition and scope note or Ares detail | `summary`, parts line, future `scope.included` | Pictured parts yes, exact contractual scope unknown | Request confirmation. |
| Which other finishes apply? | Product samples or collection charts | Model `finishes[]`, collection `charts[]` | Yes | Keep the collection chart distinct from the product's actual choices. |
| Can I save it or ask for a file? | Save, actions and enquiry | Product ID, selected values, `downloads[]` and `enquiry` | Request links yes, save and prefill interactive | Offer the product enquiry without unavailable documents. |

**Picture descriptions.** Name the room, model, view and only the finishes the caption identifies. Describe isolated tops by visible basin count or position, with no width attribution. Name the open drawer and identify the technical drawing. Charts describe their material family. Thumbnails repeat a named button, and the simulated front and round samples repeat adjacent text. These decorative images have empty alt text.

**Addresses.** One model address per language, including vanities discoverable through sanitary ware. Preserve the preferred product address for discovery. The draft uses `?bas=…&cab=…&tap=…` for the unit and `?fin=…&w=…` for the top. Matrix 070 has no option query. The proposed tap and width keys need production validation. Titles, descriptions, structured data and canonical language relationships belong to the build. Do not publish a variant combination as confirmed where the page only requests verification.

## 5. What changed from the page as it stands, and why

- The existing Ares pilot uses a long untranslated heading, a fitted image and three independent finish lists. The draft leads with the room and a concise localized type. One choice per part prevents selecting a wooden and lacquered cabinet at the same time.
- The prototype loads the existing sanitary product stylesheet and behaviour unchanged for common controls. The new family has its own structure and scoped additions. For production, call the shared functions through the furniture template as described in D-113. Keep the sanitary lock unchanged.
- The room and finish study are separate views. The Ares preview is reversible. No new maker photographs or simulated images are stored. Product enquiries use the part names and codes. Saved Ares selections retain the tap variant. A composition uses the existing model save type to survive reload.
- The top's code table is searchable HTML. Highlight only the matching cell. Matrix has a drawing and collection-level material information instead of unsupported model options. No simulated product or URL is needed for Street.
- The photo, labels, facts, table cells, disclosure contents and request links are present before script runs. The interactive summary, saved list, study and narrower result set enhance them.

### Wording for approval

Pairs in each row are in the same order. Model names, finish names, printed codes and article references retain their source wording.

| Ελληνικά | English |
| --- | --- |
| Έπιπλο με νιπτήρα · Επιδαπέδιο έπιπλο με κεραμικό νιπτήρα | Vanity unit · Floor-standing vanity with ceramic washbasin |
| Πάγκος με ενσωματωμένο κεραμικό νιπτήρα · Κρεμαστή σύνθεση με επικαθήμενο νιπτήρα | Top with integrated ceramic washbasin · Wall-hung vanity with a vessel basin |
| Αποθήκευση · Φωτογραφίες · Δοκιμή χρωμάτων | Save · Photographs · Try finishes |
| Ενδεικτική απεικόνιση · Επαναφορά · Ενδεικτική φωτογραφία · Εικόνα σε αναμονή | Illustrative preview · Reset · Reference photo · Image pending |
| Μεγέθυνση · Προηγούμενη φωτογραφία · Επόμενη φωτογραφία · Κλείσιμο | Enlarge · Previous photo · Next photo · Close |
| Πρόσοψη · Λεπτομέρεια νιπτήρα σε Lino · Ares σε Corallo · Ares σε Lino | Front view · Basin detail in Lino · Ares in Corallo · Ares in Lino |
| Πλάτος × βάθος × ύψος · Νιπτήρας · Έπιπλο · Ονομασίες | Width × depth × height · Washbasin · Cabinet · Names |
| Κεραμικό · Λάκα · Ξύλο · Οπή μπαταρίας · Μία οπή · Χωρίς οπή | Ceramic · Lacquer · Wood · Tap hole · One hole · No hole |
| Κωδικός επίπλου · Κατασκευή · Σχεδιασμός | Cabinet code · Construction · Design |
| Η επιλογή σας · Αντιγραφή επιλογής · Αντιγράφηκε · Επιλέξτε το κείμενο για αντιγραφή | Your selection · Copy selection · Copied · Select the text to copy |
| Διαμορφώστε το στο site της Cielo · Ρωτήστε για την επιλογή σας · Ζητήστε τεχνικό φύλλο | Configure on Cielo’s website · Enquire about this selection · Request technical sheet |
| Alicudi σε έπιπλο μπάνιου · Νιπτήρας στο κέντρο · Μονός νιπτήρας · Νιπτήρας αριστερά · Δύο νιπτήρες | Alicudi on a vanity · Centred basin · Single basin · Basin on the left · Double basin |
| Φινίρισμα νιπτήρα · Γυαλιστερό λευκό · Ματ λευκό · Πλάτος στο σχέδιο | Basin finish · Glossy white · Matt white · Width on drawing |
| Κωδικοί ανά έκδοση · Όλοι οι κωδικοί · Πίνακας κωδικών | Article codes by version · All article codes · Article code table |
| Τεχνικό φύλλο Inda · Σελ. 2 / Πλάτος / Γυαλιστερό / Ματ | Inda technical sheet · Page 2 / Width / Gloss / Matt |
| Συλλογή Testadura · Συλλογή Smile | Testadura collection · Smile collection |
| Η σύνθεση της φωτογραφίας · Βάση · Πάγκος · Νιπτήρας · Καθρέπτης | Composition as shown · Base · Top · Basin · Mirror |
| Η σύνθεση MATRIX 070 · Το συρτάρι ανοιχτό · Σχέδιο σύνθεσης · Δείτε το σχέδιο | MATRIX 070 composition · Open drawer · Composition drawing · View drawing |
| Ρωτήστε για τη σύνθεση · Χρωματολόγια Smile · Υλικά και κωδικοί · Άνοιγμα χρωματολογίου | Enquire about this composition · Smile colour charts · Materials and codes · Open chart |
| Λάκα · Γυαλιστερή ή ματ / Μελαμίνη / Κόντρα πλακέ με καπλαμά δρυός / Επιφάνειες | Gloss or matt lacquer / Melamine / Oak-veneered plywood / Surfaces |

## 6. Needs a field

| Who supplies it | Evidence or decision needed |
| --- | --- |
| Afoi Deli, from maker records | D-113 furniture kind, mounting, secondary category, scope and codes by part. The draft transcribes source evidence directly. Use normalized fields in production. |
| Afoi Deli | Review the draft Ares tracing against the neutral front before adding it to the product's existing optional `preview` field. Recheck if the source photo changes. Keep this front separate from any other model. |
| Cielo | Clarify cabinet Lino, verify pair-specific images and part compatibility, confirm accessories and quoted inclusions. Store the maker configurator link from the collected source. |
| Inda | Put the printed widths and article families into `formats[]`. Confirm units, installation and the meaning of individual code variants before identifying a single orderable version. |
| Zebis | Record structured parts, exact overall measurements with units, code eligibility by model and confirmed inclusions. Keep the original material code alongside its source. |
| Afoi Deli and the site builder | Validate selection links, save identity, server-side enquiry resolution, translations and document fulfilment before launch. The prototype uses no invented sample data. |

## 7. Rules this changes

No locked file changes. The furniture product family has no lock yet. The proposal follows the sanitary precedent for round samples, the save **+** and compact phone galleries. The approved D-111 tracing mechanism is demonstrated with a new outline limited to Ares. The width references follow the furniture collection rule for a source without units. The proposal is an early draft while D-113 data work is pending.

## 8. Questions for the owner

- Is the indicative Ares study clear enough alongside the photographs? I recommend keeping it only for products with individually verified outlines.
- Should the full Inda article table start open? I recommend keeping the matching references visible and letting technical readers expand the complete sheet.

## 9. Not checked

- No live form submission, email, PDF delivery, supplier configurator session, production import or deployment. The existing stand includes Ares. The two other examples run as static pages here and their final catalogue destinations depend on future imports.
- Tested Chromium in both languages at 320, 360, 390, 600, 760, 761, 975, 1050, 1051 and 1440 px, including a 390 px check with scripts off. Tested keyboard control, gallery focus, dialog close, reduced motion, saved choices across reload, language switching, copy, invalid option recovery, all 12 width and surface pairs, typed enquiry preservation and image failure. Automated accessibility scans of the main content passed on desktop and phone. No screen-reader, physical-device, Safari or Firefox test.
- Screenshots use the actual maker files from the site's picture store, locally cached for repeatable rendering. Supplier image rights and colour accuracy on physical material samples have not been verified.
