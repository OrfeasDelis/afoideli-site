# Itaca · Wall-hung WC and washbasin with cabinet

## 1. Summary

**sanitary-product** · GPT · 16 December 2026 · [Ceramica Cielo Itaca](../../../../content/products/ceramica-cielo-itaca-wall-hung-rimless.json)

> Ok thats the one. Lets move on to the sanitary ware product page, use the Itaca wall hung wc as an example

The page opens on the **Agave** photograph. The installation, dimensions and article code sit beside the piece. All 21 of this WC's finishes fit in three rows on a wide screen. Choose **Lino** for its own photograph, or **Talpa** for its actual sample alongside a labelled reference view. The technical files open when requested.

[Opening view](screens/opener-el.jpg) · [Lino](screens/lino-en.jpg)

> Can you show me how this would look for an Itaca washbasin with furniture, where we need to select the finish of both the basin and the furniture? Also will the color picker switch the image as a configurator as well right?

[Itaca 128](../../../../content/products/ceramica-cielo-itaca-washbasin-floor-cabinet-128.json) adds a second example. Choose a ceramic for the basin, then a lacquer or wood for the cabinet. Each choice changes only that part in the preview. Switch to the five original photos at any time.

[Opening photograph](screens/vanity-el.jpg) · [Phone](screens/vanity-phone-el.jpg) · [Local Greek demo](http://localhost:3205/proposals/sanitary-product/vanity.html) · [Local English demo](http://localhost:3205/proposals/sanitary-product/vanity-en.html?basin=ceramic-ag&cabinet=wooden-cabinet-rt)

![Itaca 128 in Agave with Rovere tinto noce, illustrative material preview](screens/vanity-config-el.jpg)

### Sanitary ware identity

> Also the "save me" ribbon, needs to be a + symbol. It is a signature of our website identity.
>
> Also we will use the official scrapped images for the cielo finishes. All finished should be round same to the collections before, and same to the ones cielo shows in its website. This will apply to all sanitary ware, cielo is the base of comparison

Use the site's **+** to save. The saved state uses the same rotation as the cards, with a visible saved label and a pressed state. Round finish photos carry through from the category and collection to every sanitary product.

### Wall-hung WC

| Greek • 390 px | English • 390 px |
| --- | --- |
| ![Phone, Greek](screens/phone-el.jpg) | ![Phone, English](screens/phone-en.jpg) |

![Desktop, Greek](screens/desktop-el.jpg)

Run `npm run preview` on this branch for [Greek](http://localhost:3205/proposals/sanitary-product/) or [English](http://localhost:3205/proposals/sanitary-product/en.html?fin=terre-ln). The automatic WordPress preview uses the existing theme. This folder contains the working design.

## 2. The visitor

A buyer wants to see whether this wall-hung WC will fit and how its finish looks. An architect may already know ITVSK and want the drawing. The main action is **asking about this model in the chosen finish**. A customer can also save different finishes separately.

For the vanity, a customer may want to keep a particular basin colour while comparing different woods. They can see both parts together, save distinct pairs and ask the showroom to confirm a combination.

## 3. Sections, in reading order

### Itaca 128 washbasin with cabinet

| Section | Visitor question | Content and source | When missing | Phone |
| --- | --- | --- | --- | --- |
| Identity and gallery | What is the installation? | Type, mounting, model, maker and gallery from the product. The opening photograph shows Avena and Rovere sbiancato, cabinet on the left. Photo browsing keeps both choices. | A photographed pair requires an explicit caption for both parts. Other views carry a reference label. | Heading, then gallery with swipe and thumbnails. |
| Try finishes | How do these two materials look together? | The preview shows the cabinet on the right, matching the front view. Two separate layers use the chosen samples. Both names and the illustrative label stay visible. Reset restores the photographed pair. | If the front view, either sample or matching outlines are missing, use the unaltered reference and named choices. | The preview stays above the swatches as they scroll. It unpins on short screens. |
| Facts | What is the cabinet size? | Cabinet dimensions from keyFacts, left or right from features, design credit from the collection. Height is last. | No overall or basin size inferred. No code recorded. | Facts follow the choices. |
| Washbasin and cabinet | Can I vary them independently? | Product finishes grouped by part. Ceramic has 27 choices. Lacquer and wood have 17 and 5 respectively, sharing one cabinet choice. Each group has a visible current name. | Names still work without images. Show a warning for an invalid link and keep the valid part. | The palettes stack, then wrap by available width. |
| Enquiry, related pieces and form | Can I return to this pair or check it with the showroom? | Same actions and form as the WC. The three files are on request. The three related cabinet models carry both IDs because their own records contain both sample sets. | Never infer a different model's finishes from the series. Leave out unsupported choices and files. | Same stacking as the WC. |

Keep both IDs in `?basin=ceramic-ag&cabinet=wooden-cabinet-rt`, the shortlist key and the language link. Use both part names and the cabinet material in the enquiry. Preserve the two names even when they coincide. Use the model image for a saved pair without a verified matching photograph.

Only gallery entry 4 (zero-based), ending in `9406-260420_OMAR-CIELO-122_A.webp`, confirms the complete opening pair `ceramic-av` and `wooden-cabinet-rs`. Entries 2 and 3 mention just one finish. Reconcile numeric photo pointers against the original captions. No automatic pairing from a single finish. The preview is a browser comparison of actual materials. Never store it as catalogue photography, index it as product media or treat the possible selections as confirmed versions.

### Wall-hung WC

| Section | Visitor question | Content and source | When missing | Phone |
| --- | --- | --- | --- | --- |
| Trail and identity | Which piece is this? | Category, collection, linked brand, type, model and the fixing kit mentioned in summary. Save uses the shared shortlist. | A publishable model needs an identity, type, maker and photograph. Omit an absent summary. | The heading comes before the photograph. |
| Gallery | What does this finish look like? | Four gallery images, thumbnails, enlargement and arrows. Only a verified caption links a photograph to a finish. Choosing a named view selects that finish. | Use the standard view and the maker's sample with a reference label. A failed image gets the theme placeholder. Keep the name if a sample fails. | Swipe horizontally or use thumbnails and arrows. Keep normal vertical scrolling. |
| Facts | What size and reference should I specify? | Dimensions and code from product keyFacts, designer from the collection credit. The maker prints 53 × 37 × 26 cm with height last. Copy the reference in one click. | Omit unrecorded fields and collapse an empty row. Give any weight, standard or caution its own space. | One row where space permits. Wrap at narrow widths. |
| Finish | What can I choose on this WC? | Product finishes, in Cielo's three groups of 5, 6 and 10. Names expands the text beside the samples. A selected sample has an outline and its printed name. | Use the product code when a finish has no code. Without groups use one list. Without finishes omit the selector. | Groups stack. The last ten form two lines of five. |
| Enquire and technical files | Can I request drawings or care instructions? | One enquiry action and a disclosure with four downloads, using their labels, types and request status. The technical sheet is first. | Omit absent files. Never make an on-request document a public download. | The file list opens in place. |
| Related pieces | What goes with it? | Three linked records from related, each with its media.card, localized type, documented size, unambiguous code and save button. The bidet is the first piece. | No inferred pairings. Omit the entire row when empty. | Two per row. |
| Enquiry | What will I send? | Shared compact form. The request names the product, code, finish and chosen files. It keeps existing text. | No invented code. The product still identifies the enquiry. | Shared stacked fields. |

### Product and media rules

- For all sanitary ware use the maker's original collected swatch for each part and finish. Cielo is the visual reference. Show the complete round sample, preserving glaze, reflections and grain. Mask only the surrounding paper. Use this treatment in filters, card strips, selected samples, named lists and the reference view. Keep the name alone if missing. Never draw a substitute or borrow Cielo's sample for another maker.
- Itaca's product records identify the samples. All 21 WC choices and 49 vanity choices point to files also present in Cielo's collected finish charts. Retain the distinct part IDs even where the samples coincide. The centre crop belongs to the interactive material simulation only. A matching product photo still requires separate evidence.

- Use [the sanitary collection rule](../../collect/sanitary.md). Check every documented version, code, part, sample and photograph per product on each import. Keep combinations only where the maker confirms them. A collection palette does not establish a model's options.
- ITVSK has **one ceramic selection** across the three headings. It has no finish-specific article codes. Agave is an editorial opening choice. It carries no claim of stock or maker preference.
- **Before building**, reconcile the two saved numeric finish references with the source. Itaca's Lino and Agave fields point at 1 and 2, while their actual zero-based captioned gallery positions are **2 and 3**. This proposal explicitly binds `terre-ln` to the photograph ending in `7607-img-6.webp` and `terre-ag` to `8034-itaca-2.webp`. Neither the plain front view nor the unlabelled room view establishes a finish. Do not apply a blanket index offset.
- The other 19 choices keep the original photograph unaltered and display a separate sample. A visitor can inspect a different neutral view without losing the choice. Save the verified photograph or the sample with the finish. Related links carry the selection only when the target product documents the same finish ID and sample.
- The preferred routes are `/products/ceramica-cielo-itaca-wall-hung-rimless/` and `/en/products/ceramica-cielo-itaca-wall-hung-rimless/`. Preserve `?fin=` for sharing, language changes and saved choices. Keep one canonical per language. Exclude temporary selections from the sitemap. Build titles, metadata and product markup from visible, supported facts. Keep review indexing restrictions.
- Send only the product's own content, small related cards and file labels. Prioritise the opening scene. Use responsive gallery, thumbnail, sample and card sizes in WordPress. Keep selections and form drafts in the browser.

### Other records exercised with the same layout

| Example | What changes |
| --- | --- |
| [Flaminia APP goclean AP118G](../../../../content/products/ceramica-flaminia-app-ap118g.json) | One photograph, 16 finish codes, weight, UNI EN 997, the maker's warning and two related seats. The finish changes the code used for copying, saving and requesting. Preserve the printed `AP118G.` for glossy white. Omit dimensions. |
| [Cielo Teseo 140 wall-hung basin](../../../../content/products/ceramica-cielo-teseo-140-wall-hung-washbasin.json) | 27 finishes and three files. Without a recorded summary, dimensions, reference or related pieces, the choice follows the name directly. The number in the model name is not a measured specification. |

## 4. Search and answers

### Heading order for Itaca 128 inside main

- H1 Itaca 128 · Ελεύθερος νιπτήρας με επιδαπέδιο έπιπλο / Freestanding washbasin with floor-standing cabinet
  - H2 Νιπτήρας / Washbasin
  - H2 Έπιπλο / Cabinet
  - H2 File request instructions inside the disclosure, as on the WC
  - H2 Από τη συλλογή Itaca / From the collection Itaca
    - H3 Επιδαπέδιο έπιπλο 90 / Floor-standing cabinet 90
    - H3 Κρεμαστό έπιπλο 90 / Suspended cabinet 90
    - H3 Κρεμαστό έπιπλο 128 / Suspended cabinet 128
  - H2 Ρωτήστε για το Itaca 128 … / Ask about Itaca 128 …
  - H2 Το αίτημά σας / Your enquiry (visually hidden)

### Heading order for the WC inside main

- H1 Itaca · Κρεμαστή λεκάνη rimless / Itaca · Wall-hung rimless WC
  - H2 Φινίρισμα / Finish
  - H2 Επιλέξτε το αρχείο που θέλετε να ζητήσετε. / Choose a file to request. (inside the disclosure)
  - H2 Από τη συλλογή Itaca / From the collection Itaca
    - H3 Κρεμαστό μπιντέ / Wall-hung bidet
    - H3 Επικαθήμενος νιπτήρας / On-top washbasin
    - H3 Νιπτήρας με κολώνα / Pedestal washbasin
  - H2 Ρωτήστε για το Itaca · Κρεμαστή λεκάνη rimless / Ask about Itaca · Wall-hung rimless WC
  - H2 Το αίτημά σας / Your enquiry (visually hidden in the shared form)

| Question | Where answered | Record fields | In initial HTML? | If unknown |
| --- | --- | --- | --- | --- |
| What is the installation, brand and range? | Trail, maker and title | collection, brand, type, mounting, name | Yes | Show only stated facts. |
| Which code and size? | Facts | keyFacts | Yes | Omit unverified measurements and codes. |
| Who designed it? | Facts | collection.keyFacts and product.summary | Yes | Omit the credit. |
| Is the seat included? | The description confirms a fixing kit only. | summary and scope where present | No seat claim | Ask the showroom. A seat care PDF proves no inclusion. |
| Which finishes are documented? | Palette | finishes.name, group, swatch, note | Names and samples yes. Selection is interactive. | Retain a name without its sample. |
| Is there a photograph in my finish? | Gallery and sample | gallery, captions, verified association | All four images yes. The selection updates the view. | Show a labelled reference and actual sample. |
| Which files can I ask for? | Technical files | downloads.label, type, status | Yes | Omit the file. |
| Which pieces pair with it? | Related pieces | related and referenced product records | Yes | Omit unsupported pairings. |
| Can I save or request a finish? | Save, actions and enquiry | product identity, selected finish, code and enquiry | Form and links yes. Saving and prefilling require script. | The model is enough for a general enquiry. |
| Which finishes belong to each part? | Two independent selectors | finishes.id, group, name, swatch | All 49 names and samples | Preserve names without preview. |
| How can the cabinet be positioned? | Facts | features, keyFacts | Both sides and cabinet dimensions | Omit unknown measurements. |
| Is the pair photographed and available to order? | Gallery, preview and showroom note | gallery captions, verified pairing evidence | Opening pair and qualification in HTML. Interactive comparison needs script. | Never infer availability. Ask the showroom. |

Describe the vanity photograph by view, cabinet position where known and explicitly named finishes. The two samples in the simulator are decorative. Text gives the part names and current values. Describe the WC and visible view in image alternatives. Name the finish only for the two verified photographs. Describe each related piece by its own type and view. Thumbnail buttons carry the view name. Their images and the swatches beside text have empty alternative text.

## 5. What changed from the page as it stands, and why

The photo and installation identify the product together. A single visible palette replaces repeated groups with individual expansion buttons. The file links fit in one disclosure. Product names stay plain until hover, focus or selection.

| Greek | English |
| --- | --- |
| Κρεμαστή λεκάνη rimless · Με κιτ στερέωσης | Wall-hung rimless WC · With fixing kit |
| Αποθήκευση · Στη λίστα | Save · Saved |
| Φωτογραφίες · Μεγέθυνση · Κλείσιμο · Προηγούμενη φωτογραφία · Επόμενη φωτογραφία | Photographs · Enlarge · Close · Previous photo · Next photo |
| Στον χώρο · Πρόσοψη · Ενδεικτική φωτογραφία · Εικόνα σε αναμονή | In context · Front view · Reference photo · Image pending |
| Διαστάσεις · Κωδικός · Αντιγραφή κωδικού · Αντιγράφηκε · Σχεδιασμός | Dimensions · Code · Copy code · Copied · Design |
| Φινίρισμα · Ονόματα · Βασικά χρώματα | Finish · Names · Essential colours |
| Δεν βρέθηκε το φινίρισμα του συνδέσμου. Επιλέξτε από τα παρακάτω. | The linked finish was not found. Choose a finish below. |
| Ρωτήστε μας · Τεχνικά αρχεία · Επιλέξτε το αρχείο που θέλετε να ζητήσετε. | Enquire · Technical files · Choose a file to request. |
| Από τη συλλογή · Όλη η συλλογή | From the collection · View collection |
| Νιπτήρας με έπιπλο 128 · Διαστάσεις επίπλου · Θέση επίπλου · Δεξιά ή αριστερά | Washbasin with cabinet 128 · Cabinet dimensions · Cabinet position · Right or left |
| Νιπτήρας · Κεραμικό · Έπιπλο · Λάκα · Ξύλο | Washbasin · Ceramic · Cabinet · Lacquer · Wood |
| Δοκιμή χρωμάτων · Ενδεικτική απεικόνιση · Αρχική επιλογή · Λεπτομέρεια | Try finishes · Illustrative preview · Reset finishes · Detail |
| Δεν βρέθηκε κάποιο από τα φινιρίσματα του συνδέσμου. Ελέγξτε την επιλογή σας. | A linked finish was not found. Please check your selection. |
| Επιβεβαιώνουμε τον συνδυασμό με το εργοστάσιο κατόπιν αιτήματος. | We can confirm this pairing with the manufacturer on request. |
| Νιπτήρας με έπιπλο | Washbasin with cabinet |

## 6. Needs a field

No new field for this WC. Cielo would need to confirm any seat, inclusion, measurements beyond those printed, or further finish photographs. For other products preserve the maker's part codes, version distinctions and evidence of inclusion. Afoi Deli may choose a preferred verified opening photograph per model. The two incorrect photograph references need a record correction before implementation.

For the vanity, Cielo would need to verify compatibility and any pair-specific codes or renders. Preserve stable part identities during import. Each interactive preview needs a neutral front view and aligned outlines per product and orientation. The CSS outlines here apply only to Itaca 128 and its 1000 × 750 right-hand view. Afoi Deli should check them against the exact asset whenever it changes. Prefer a manufacturer-approved render where available. Do not copy these outlines to another model.

## 7. Rules this changes

The owner extends the collection page's round finish treatment to all sanitary ware. This supersedes the square swatch default in the design rules for this family, including the WC reference sample. Keep the 1:1 frame, circular selection outline, keyboard focus and 44 px hit area. Use the existing save plus in place of the bookmark. Other product families and the shared frame are unchanged.

The family has no lock. Carry forward the owner's direction on product links as a narrow exception to the usual underlining rule. Related model names underline on hover, keyboard focus or selection. The stage uses 4:5 and short desktop windows limit its height to keep the WC and the controls in view. No shared component, theme file, lock or record changed.

For the requested configurator the vanity adds a separate 4:3 material preview over the product's own neutral view. It uses the original material samples with outlines in CSS. The gallery keeps its original images, using a square phone frame so the choices are closer to the photograph. The preview approximates shade, gloss and grain. It cannot certify the finished product.

## 8. Questions for the owner

None required for review.

## 9. Not checked

Local Chromium checks covered Greek and English at 320–1600 px, keyboard, touch emulation, reduced motion, disabled scripts, zoom and focus return, code copying, the shortlist, shared links, language changes, request drafts, missing images and unknown finish links. Tested all 21 Itaca, 16 APP and 27 Teseo choices in both languages. The two comparison records used temporary test renders. Automated accessibility checks covered the new page content in its initial and expanded states.

Vanity checks covered all 594 control pairings in each language, including sample sources, independent changes and shared links. Also checked phone touch interactions, keyboard, reset, original photography, shortlist, form drafts, disabled scripts, invalid links, overflow and automated accessibility checks on the sheet and related cards. These are interface checks only.

Physical devices, Safari, Firefox, assistive technology, live email, WordPress integration, production metadata and hosting performance remain unverified. The existing destination pages can open in the preview. Keeping a finish on those pages requires their implementation to accept it.
