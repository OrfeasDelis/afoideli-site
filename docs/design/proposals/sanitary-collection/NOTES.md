# Ceramica Cielo · Itaca

## 1. Summary

**sanitary-collection** · GPT · 16 December 2026 · [Itaca](../../../../content/collections/ceramica-cielo-itaca.json)

> Let's continue building

The [owner's sequence and brief](../../CATEGORIES_PLAN.md) put the sanitary collection after the locked sanitary category. The example is Itaca at `/collections/ceramica-cielo-itaca/` and `/en/collections/ceramica-cielo-itaca/`.

Start in a bathroom, choose a ceramic finish and see the pieces that carry it. Try **Agave → Λεκάνες**. Two WCs match. The wall-hung WC has a photograph in Agave. The floor-standing WC keeps its own photo with an explicit reference label. Open the first item's files and request the technical sheet. The draft identifies ITVSK, Agave and the PDF.

[Opening screen](screens/opener-el.jpg) · [Agave](screens/agave-el.jpg) · [Code lookup](screens/codes-el.jpg) · [Enquiry](screens/enquiry-el.jpg) · [Desktop in English](screens/desktop-en.jpg)

| Greek · 390 px | English · 390 px |
| --- | --- |
| ![Phone, Greek](screens/phone-el.jpg) | ![Phone, English](screens/phone-en.jpg) |

![Desktop, Greek](screens/desktop-el.jpg)

Run `npm run preview` on this branch for [Greek](http://localhost:3205/proposals/sanitary-collection/) or [English](http://localhost:3205/proposals/sanitary-collection/en.html). The automatic WordPress preview uses the existing theme. This folder contains the working proposal.

## 2. The visitor

A homeowner may recognise a piece from a room. An architect may have a Cielo reference or want a particular finish for a basin and a WC. Both need to check size, identify the exact model and see which facts the maker documents. The main action is to **ask about the chosen piece or its file**. A general enquiry is available before picking a model.

## 3. Sections, in reading order

The [collection](../../../../content/collections/ceramica-cielo-itaca.json), [maker](../../../../content/brands/ceramica-cielo.json) and [18 products](../../../../content/products/) with the matching collection ID are the source. The [sanitary collection guide](../../collect/sanitary.md) describes the coverage.

| Section | Visitor question | Content and source | When missing | Phone |
| --- | --- | --- | --- | --- |
| Breadcrumb and gallery | Where am I and how does the collection look in a room? | Category and name, then the collection hero and three product gallery scenes. The latter link by caption to the pedestal basin, wall-hung WC and round freestanding basin. Swipe, use arrows or open the full image. | Use only documented views. A single image needs no paging. Show the theme's dot grid on failure. | Room first, with controls below and a full-frame viewer. |
| Introduction | What is Itaca and who designed it? | Linked brand, category, name, summary and shared collection save action. Luca Cimarra is named in the summary and credited from keyFacts. | Require identity and summary. Omit an absent designer credit. | Below the room. |
| Ceramic finishes | Which pieces come in this finish? | 27 real colours[].swatch samples and names. The chosen name appears above them. Check each product's finishes against the relevant part. The product count links to the filtered range. | Omit an empty palette. Keep a documented name if a sample fails. Keep unmatched finishes informational. | Large touch targets, wrapping rows and a second selector by the products. |
| Page links | Can I skip to the range or request a file? | Links to finishes, products, files and enquiry. | Drop any link whose section is absent. | A short sticky line becomes a static two-column index on the narrowest screens. |
| Range | Which kind, size and model fit? | Type counts, finish selector and article search. Each item reads type, media.card, slug, dimensions and article codes from keyFacts. Six measurements refer to the cabinet alone. Extra codes stay under their complete option headings. | No inferred codes or sizes. Keep unclassified pieces. With no image, use the linked text. With no matches, offer Clear filters. | Two across, four from 1051 px. Show eight first, then expand the matching set. |
| Model requests | How do I get a drawing or ask about this model? | One disclosure per product. The label and file type come from that product's downloads. Each request carries the model, selected ceramic finish and unambiguous reference. | Omit missing files. Keep the product link and general request. Do not select among ambiguous codes. | Opens in place, with a separate link for each available document. |
| Collection details and files | What does Cielo say and can I get the catalogue? | media.card close-up, designer, intro, both facts, downloads and the existing showroom link. Catalogue News 2024 is a PDF on request. | Omit absent facts, pictures, documents and unsupported actions. | Detail above text. |
| Enquiry | What will I send? | Shared compact form. Product context uses the actual language path. The message adds one editable line per explicit request and preserves earlier text. | Without a model, retain the collection context. The build should honour enquiry.types. | Shared stacked fields. |

### Matching and photography

- The collection's short colour IDs differ from the products' IDs. For this pilot, both the documented sample path and name must agree within a ceramic group. Exclude lacquer and wood even where names or samples coincide. A vanity's 49 entries describe 27 basin, 17 lacquer and five wood choices. The selection refers to its ceramic part only.
- **Data correction before implementation.** All 16 hand-kept Itaca finish image references disagree with the corresponding captions when interpreted as zero-based gallery indexes. In the [wall-hung WC](../../../../content/products/ceramica-cielo-itaca-wall-hung-rimless.json), Agave points to index 2, captioned Lino. The Agave photo is at index 3. Reconcile each association against the source before import and test for agreement. Never shift every maker's indexes by one.
- The prototype uses 15 ceramic associations verified independently against the same product's gallery captions, with no offset arithmetic. The remaining reference is a cabinet wood finish outside the ceramic filter. A missing or failed scene restores the standard image and a reference label. The hero remains the original room.
- The pilot uses a curated first eight for comparison. The floor module has no kind. Its translated type supports a Modules choice here. Keep a fallback for other unclassified products. The English product name ends in “left / tight”. The proposal uses the documented localized type and the two option headings. Confirm the source wording during the record review.
- The existing save action keeps a base product. Enquiry text carries the requested selection. A selection does not imply a new SKU. Preserve the exact typed code when one reference prefixes another, as in ITLAO and ITLAOTR.

### Other collection records checked

| Record | Consequence for the template |
| --- | --- |
| [APP - APPLIGHT](../../../../content/collections/ceramica-flaminia-app.json) | 13 products, 18 collection samples and four collection files. Include seats and the unclassified item. There are article codes but no documented dimensions. Leave measurements blank and keep finish codes on the product. |
| [Teseo](../../../../content/collections/ceramica-cielo-teseo.json) | Eight products, 33 samples and no collection file. Hide the code search and collection files link. Keep dimensions by part for five pieces. The 140 wall-hung basin has no key facts and still gets its type and link. |

### Build and loading

The page type is `collection`. Keep the introduction, first image, direct links and a bounded range in HTML. This static example fits one current 24-card batch. It contains 18 cards, 27 sample names, four gallery frames and 55 product file labels. Enhancement shows eight cards first. No script is needed to read the full pilot, the codes or the file lists. The proposal does not embed the 515 product finish records or the old configurator.

For the WordPress build, prepare part-aware finish membership, classification, codes and stable order at import. Use the shared indexed listing for growing ranges and server-side filtering across all results. Keep the first eight visible and provide plain links to further batches. Fetch additional gallery views and large option or file sets on demand. Retain the selected finish when requesting a model. Rebuild and invalidate the affected language pages when the collection, maker, taxonomy, product records, image associations or template change. Keep shortlist and draft state in the browser.

The Greek and English proposals are both under 115 KB of uncompressed HTML. The current media store supplies one size. In local Chromium after moving through the gallery and scrolling, loaded catalogue images represented about 2.0 MB of source files per page, measured from the exact cached image bytes. This is a review of asset size. No hosting or load-time result follows from it. Request responsive room sizes, small card derivatives and swatches sized for the displayed crop. Prioritise only the opening image. Verify query counts, images, caching and performance budgets again in WordPress.

## 4. Search and answers

### Heading order inside main

- H1 Itaca
  - H2 Φινιρίσματα κεραμικού / Ceramic finishes
  - H2 Προϊόντα / Products
    - H3 per translated product type, in catalogue order
  - H2 Η συλλογή / The collection
    - H3 Αρχεία / Files
  - H2 Ρωτήστε για το Itaca / Ask about Itaca
  - H2 Το αίτημά σας / Your enquiry (visually hidden, shared form)

| Question | Answer location | Fields | In initial HTML? | Absent |
| --- | --- | --- | --- | --- |
| Who makes it and who designed it? | Head and credit | brand, name, category, summary, keyFacts | Yes | Omit an unknown credit. |
| What does it look like in a room? | Gallery and close-up | media.hero, media.card, product gallery, captions | Yes | Use the available photographs. No unidentified product links. |
| Which ceramic finishes are documented? | Palette | colours and product finishes by part | Names and samples yes. Matching is interactive. | Retain names with missing samples. |
| Will it look exactly like the picture? | Model photo and reference label | Verified gallery caption and product finish | Standard photo yes. A verified alternative loads on choice. | Label the standard picture. No colour simulation. |
| Which pieces, sizes and codes are listed? | Range and disclosures | kind, type, keyFacts, slug | Yes | No dimension taken from a drawing, no guessed option code. |
| Which fitting or mounting is described? | Model type, description and facts | type, intro, facts | Yes | Leave it unstated. No automatic pairing. |
| Which documents can I request? | Product disclosures and files | downloads.label, type, status | Yes | Omit absent files. |
| How can I enquire or visit? | Actions, showroom link and form | enquiry, product paths, shared contact records | Yes. Prefill requires script. | Keep the collection request. |
| Is a particular combination guaranteed? | Product link and request | No verified combined matrix in these records | No | Ask the showroom to confirm. |

Describe the room and visible fixtures in the hero alt. Use the maker-backed product description for captioned rooms, the rim and tap for the close-up, the piece and view for standard photos, and the piece and verified finish for replacement photos. Use empty alt on samples beside their names and decorative icons.

Retain the two language routes, reciprocal language links and a canonical per language. Keep transient filters out of the sitemap. Base any metadata on visible facts. The theme owns head tags, structured data and review indexing. Afoi Deli is the distributor.

## 5. What changed from the page as it stands, and why

The opening pairs a room with the collection and its palette. It replaces a long full-width opener and repeated finish rows. The range separates toilets from bidets and distinguishes fittings from the pieces they serve. Requests name the chosen document. The pack-only configurator has no supported collection field, so it is absent here. There are no empty similar-collection panels.

| Greek labels | English labels |
| --- | --- |
| Φωτογραφίες της συλλογής · Η συλλογή Itaca · Μεγέθυνση · Προηγούμενη φωτογραφία · Επόμενη φωτογραφία · Κλείσιμο | Collection photos · Itaca in context · Enlarge · Previous photo · Next photo · Close |
| Αποθήκευση · Στη λίστα · Προσθήκη στη λίστα επιλογών | Save · Saved · Add to shortlist |
| Φινιρίσματα κεραμικού · Όλα · Δείτε τα προϊόντα · Ρωτήστε μας | Ceramic finishes · All · View products · Enquire |
| Στη σελίδα · Φινιρίσματα · Προϊόντα · Αρχεία · Επικοινωνία | On this page · Finishes · Products · Files · Enquiry |
| Φινίρισμα · Όλα τα φινιρίσματα · Αναζήτηση με κωδικό · Κωδικός · Είδος προϊόντος | Finish · All finishes · Search by code · Product code / Code · Product type |
| Νιπτήρες · Λεκάνες · Μπιντέ · Νιπτήρες με έπιπλο · Μονάδες · Αξεσουάρ | Washbasins · Toilets · Bidets · Vanity units · Modules · Fittings |
| προϊόν · προϊόντα · Καθαρισμός · Δεν βρέθηκαν προϊόντα με αυτές τις επιλογές. | product · products · Clear filters · No products match these choices. |
| Έπιπλο · Ενδεικτική φωτογραφία · Εικόνα σε αναμονή | Cabinet · Reference photo · Image pending |
| Αίτημα & αρχεία · Κωδικοί & αρχεία · Ζητήστε αρχείο | Enquiry & files · Codes & files · Request a file |
| Εμφάνιση όλων · Εμφάνιση λιγότερων · Η συλλογή · Ζητήστε το αρχείο · Κλείστε ραντεβού | Show all · Show fewer · The collection · Request file · Book an appointment |

## 6. Needs a field

No new field is needed for this proposal. Cielo's documents must support any missing measurements, codes, finish associations or per-part combinations. Afoi Deli can use editorial ordering if it wants to preserve this exact opening mix. Product classification and photo corrections belong in the catalogue work.

## 7. Rules this changes

None. This family has no existing lock. The shared frame, form, records and approved category stay unchanged.

## 8. Questions for the owner

Should the freestanding floor module stay under **Μονάδες / Modules** or join the vanity units? It has its own entry here so customers can find it without treating it as a complete basin set.

## 9. Not checked

Tested locally in Chromium in Greek and English, including 320–1600 px layouts, keyboard gallery navigation, Escape and focus return, reduced motion, saved items, all 196 type and finish combinations per language, 20 article references per language, empty results, expansion, enquiry drafts and the page with scripts disabled. The 18 product links, brand and showroom routes opened in the preview in both languages. Automated accessibility checks covered the new content in its initial and filtered states.

Physical phones, Safari, Firefox, assistive technology, live email delivery, WordPress integration, staging performance and production search metadata remain unverified. APP and Teseo were checked against their records, without rendering extra proposals.
