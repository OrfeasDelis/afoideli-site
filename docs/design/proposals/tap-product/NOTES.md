# Fantini Nostromo · Wall-mount washbasin mixer

## 1. Summary

**tap-product** · GPT · 14 December 2026 · [Fantini Nostromo 5002E013B+4400M111A](../../../../content/products/fantini-nostromo-5002e013b-4400m111a.json)

> @GitHub design me the tap product page with your utmost inspiration

See the shape first. Compare real samples, then copy both parts of the chosen mixer in one line. The photographed finish stays identified even when the external reference changes.

| Greek · 390 px | English · 390 px |
| --- | --- |
| ![Phone, Greek](screens/phone-el.jpg) | ![Phone, English](screens/phone-en.jpg) |

![Desktop, Greek](screens/desktop-el.jpg)

[First screen](screens/opener-el.jpg) · [Compare copper and gold](screens/compare-el.jpg) · [British Gold selected](screens/selection-en.jpg) · [Two files in the request](screens/request-el.jpg) · [Desktop, English](screens/desktop-en.jpg)

Run `npm run preview` on this branch to try [Greek](http://localhost:3205/proposals/tap-product/) or [English](http://localhost:3205/proposals/tap-product/en.html). The automated WordPress preview shows the existing theme. This proposal is served by the repository's preview server.

## 2. The visitor

A homeowner is deciding between two metals. An architect needs to check the reach over a basin, record the exact external piece and keep its built-in part with it. Both can **enquire about the chosen mixer**. The shortlist keeps that choice for later.

Try **Compare**. Set one side to Matt Copper PVD and the other to Matt British Gold PVD. The codes are **50 P9 E013B** and **50 P6 E013B**. Choose gold and request the technical drawing and CAD 3D file. The draft identifies the 20 cm wall mixer, both codes **50 P6 E013B + 4400M111A** and exactly those two files. No action on the sheet sends a message.

## 3. Sections, in reading order

The [product](../../../../content/products/fantini-nostromo-5002e013b-4400m111a.json), [collection](../../../../content/collections/fantini-nostromo.json) and [brand](../../../../content/brands/fantini.json) are review records. All values below are from those records or the five linked products.

| Section | Visitor’s question | What appears and its source | When missing | Phone |
| --- | --- | --- | --- | --- |
| Path | How do I return to the range? | The existing path uses category, collection and product name. Two links jump to specifications and files. | Omit absent parents or jumps. | The theme collapses the path. The section links drop out. |
| Product photograph | What is the shape? | The full mixer in gallery[0], its Chrome caption, a larger view and a link to the variants. Only the Chrome finish points to image 0. | Fall back to the product’s own picture with its own caption. With no image show the dot grid and omit zoom. | One 3:2 frame over the title. Tap to enlarge. |
| Identity | Which mixer is this? | Linked brand.name, collection.name, type, plate from features, model designer and projection from keyFacts. The full model stays in the path. | Use the model name for an ungrouped product. Omit an unknown designer or detail. | Name and type break separately. Short save label. |
| Projection | Will this length work? | The current 20 cm is marked. 15 and 25 cm are links to documented siblings of the same form. | A known projection stands alone when no siblings are known. Omit unknown measurements. | Same three touch targets. |
| Finish and comparison | Which metal and reference? | Eleven product finishes, using id, swatch, name and localised note. The sample marks are the middle segment of the pilot codes. Compare two samples at the same scale. Only Select applies one. | No chooser without finishes. A single finish needs no comparison. Leave off unverified marks and codes. Keep text if the sample fails. | Six samples then five. The two comparison columns stay side by side. Long names wrap. |
| Parts and actions | Which parts go together? | External code from the selected finish note. Built-in code and inclusion from scope.included. Enquire, copy or save the pair. | Preserve separate, included and pictured-only distinctions. Never assume a second piece or its inclusion. With no code use the model identity. | Two references side by side. Actions wrap if necessary. |
| Specifications | What does the fitting require? | Handle, cartridge, flow restrictor, waste and inlets from keyFacts. Aerator from features. Pressure, flow and source from technical. | Drop unsupported facts, empty rows and empty sections. | Facts stay paired. A wide data table scrolls within its labelled region with a pinned first column. |
| Files | Can I request drawings or installation instructions? | Seven downloads with their labels and types. All have request status. The action names all files until individual choices are made, then shows the count. | Omit absent files. A verified direct file would be a separate download link. | Entire labels toggle. All seven fit in a single vertical list. |
| Variations | What else fits the brief? | Two illustrated rows of plate and rosace mixers, with three real projection links per row including the marked current page. Names and images from sibling records. The scene and its caption are from collection.media.hero. | Omit missing combinations. Keep the collection link without a grid if the relationship is unknown. Omit an absent scene. | Table and collection link precede the room. |
| Enquiry | What will the showroom receive? | Shared compact band with model identity, chosen finish, its exact references and any requested documents. The editable message keeps existing text. | Without a documented finish use the model alone. The shared band's global choices are unchanged. | Existing stacked band. |

### Behaviour for the build

- **One model per address.** The product path is `/products/fantini-nostromo-5002e013b-4400m111a/` with the usual English prefix on its translation. Preserve one valid `?fin=matt-british-gold-pvd` on reload, language switch, Back, saved items and compatible sibling links. An unknown or repeated value gives Chrome and a notice. A finish is a selection on this model. Keep the preferred URL on the model in its own language.
- **Six real products.** Use the product’s own fields for each destination. These six share the same 11 finish IDs, designer, mounting and built-in piece. A different projection is a different product. Do not generate SKU strings from the table.

| Plate arrangement | 15 cm | 20 cm | 25 cm |
| --- | --- | --- | --- |
| With plate | [E010B](../../../../content/products/fantini-nostromo-5002e010b-4400m111a.json) | [E013B](../../../../content/products/fantini-nostromo-5002e013b-4400m111a.json) | [E014B](../../../../content/products/fantini-nostromo-5002e014b-4400m111a.json) |
| With rosaces | [E809B](../../../../content/products/fantini-nostromo-5002e809b-4400m111a.json) | [E811B](../../../../content/products/fantini-nostromo-5002e811b-4400m111a.json) | [E812B](../../../../content/products/fantini-nostromo-5002e812b-4400m111a.json) |

- **Comparison.** Start with the current finish and Matt British Gold PVD, or Chrome when gold is already selected. Reopening retains the second sample if distinct. The opposing value is disabled in each native select. Closing without selecting leaves the mixer alone. Escape and the close button restore focus. The photograph opens in its own viewer.
- **Images.** The object has generous, unequal white margins. This pilot centres the complete mixer at roughly 51% across and 59% down the source. Keep a default contained frame for unreviewed products. Never apply this positioning across all makers. This product has no gold photograph. If a finish has a verified image, use that image and caption together. Never tint a Chrome photograph.
- **Exact requests.** The shortlist uses a selection per product and finish. The theme receives the known product path without the trailing slash plus `?fin=<id>`. The chips distinguish the base fitting from the finish. The editable line includes both piece references. File requests add their document titles and types with those references. Do not use a collection document parameter on a product. Repeating an unchanged request appends nothing. Changing a swatch alone does not edit the draft. The information choice in the shared band also attaches the selected fitting. Only the form submit can send.
- **Reference data.** The flow restrictor is described as 5 l/min at 3 bar. The separate manufacturer table gives 5.1 l/min at 3 bar. Keep both in their own context. No rounding, interpolation or performance claim.
- **Preview boundary.** Only this single pilot has the proposed layout. Sibling links open existing product pages. The language switch links between the two proposals here. Use the actual product translations in WordPress. Records and shared code remain untouched.

## 4. Search and answers

### Heading order inside the page

| Level | Greek | English |
| --- | --- | --- |
| H1 | Nostromo · Επίτοιχη μπαταρία νιπτήρα με πλάκα · 20 cm | Nostromo · Wall-mount washbasin mixer with plate · 20 cm |
| H2 | Τεχνικά στοιχεία | Specifications |
| H2 | Αρχεία (7) | Files (7) |
| H2 | Εκδοχές | Variations |
| H2, only in the open dialog | Σύγκριση φινιρισμάτων | Compare finishes |
| H2 | Ρωτήστε για το Nostromo | Ask about Nostromo |
| H2, visually hidden | Το αίτημά σας | Your enquiry |

The projection in the H1 is visually hidden. Its visible value is in the projection row. The finish chooser is a labelled fieldset. The pressure table has a caption.

| Question | Where answered | Evidence | Before script | Missing evidence |
| --- | --- | --- | --- | --- |
| Which tap, maker and designer? | Path and identity | product.name, type, features, brand.name, collection.name, product.keyFacts | Yes | Retain model. Omit unknown credit. |
| Is the selected finish pictured? | Caption, samples and comparison | gallery, finishes.image, swatch | Yes, the caption names Chrome | No claim about another finish. |
| How far does it project? | Projection row and variation table | keyFacts of each product | Yes | No guessed dimensions. |
| Which finish and part codes do I need? | Finish list and included pieces | finishes.name and note, scope.included | Yes, all 11 names and references plus the fixed part. Script pairs them on selection. | Name only when a code is missing. |
| Does it include a waste? What are the inlets and flow? | Specifications and labelled table | keyFacts, features, technical.columns, rows and source | Yes | Omit absent values. |
| What other forms exist? | Variations | Related products’ type, features, keyFacts, gallery and slug | Yes | Omit unmatched links. |
| Can I get a drawing, CAD files or a parts list? | Files and enquiry | downloads.label, type, status and file | Yes, the list and request link. Multiple selection needs script. | Never promise an unlisted document. |
| How do I send or save the pair? | Actions and enquiry | Product identity, finishes, scope, enquiry.types | General enquiry link in HTML. Copy, save and draft assembly require script. | Use the underlying product. |
| What is the spout height, or the base metal of this finish? | No claim | Missing on this product | No | Leave out. A collection material list cannot identify a specific finish. |

**Alternative text.** The main image and enlarged view name the exact mixer, wall mounting and photographed Chrome finish. The room identifies the shower and two basin fittings in their setting and makes no claim that the selected model appears. Finish discs and variation thumbnails have empty alt text because the adjacent native labels identify them. The arrows and check marks are decorative. Keep actual image dimensions, prioritise the product and defer the room and secondary views.

## 5. What changed from the page as it stands, and why

- The long identifier moves out of the oversized title. The mixer fills the frame and the name, form and reach are legible at a glance.
- Finish choice precedes the request. Each change updates one reference while the built-in piece stays visible. A comparison is possible without changing the order.
- A single request can carry several documents. The pressure table is open and labelled. The room introduces the collection and the illustrated table connects distinct models.

### Wording to approve

| Greek | English |
| --- | --- |
| Στη φωτογραφία · Chrome · Μεγέθυνση εικόνας | Shown in Chrome · Enlarge photograph |
| Άλλες εκδοχές · Σχεδιασμός | Other versions · Design by |
| Αποθήκευση · Στη λίστα | Save · Saved |
| Προβολή στομίου · Φινίρισμα · Σύγκριση | Spout projection · Finish · Compare |
| Σύγκριση φινιρισμάτων · Πρώτο φινίρισμα · Δεύτερο φινίρισμα | Compare finishes · First finish · Second finish |
| Επιλογή · Κλείσιμο | Select · Close |
| Εξωτερικό τμήμα · Εντοιχιζόμενο τμήμα | External piece · Built-in piece |
| Περιλαμβάνονται και τα δύο τμήματα. | Both pieces are included. |
| Ο κωδικός δίπλα σε κάθε φινίρισμα αφορά το εξωτερικό τμήμα. | Each finish lists the external piece reference. |
| Ζητήστε πληροφορίες · Αντιγραφή κωδικών | Enquire about this mixer · Copy references |
| Οι κωδικοί αντιγράφηκαν. · Αντιγράψτε τους κωδικούς από εδώ | References copied. · Copy the references from here |
| Το φινίρισμα του συνδέσμου δεν αναγνωρίστηκε. Εμφανίζεται το Chrome. | This finish link is invalid. Chrome is selected. |
| Τεχνικά στοιχεία · Στόμιο · Παροχή ανά πίεση | Specifications · Spout · Flow rate by pressure |
| Πίεση (bar) · Παροχή (l/min) | Pressure (bar) · Flow (l/min) |
| Πηγή · Φύλλο στοιχείων προϊόντος Fantini | Source · Fantini product details sheet |
| Αρχεία · Ζητήστε όλα τα αρχεία · Ζητήστε αρχεία (n) · Επιλογή όλων | Files · Request all files · Request files (n) · Select all |
| Εκδοχές · Εκδοχές ανά προβολή στομίου | Variations · Versions by spout projection |
| Nostromo · Νιπτήρας · Με πλάκα · Με ροζέτες | Nostromo · Washbasin · With plate · With rosaces |
| Όλη η συλλογή Nostromo | Explore the Nostromo collection |
| Συλλογή Nostromo · Ντους και μπαταρίες νιπτήρα | Nostromo collection · Shower and washbasin mixers |
| Ρωτήστε για το Nostromo | Ask about Nostromo |

## 6. Needs a field

No sample values. The pilot has all facts shown. For broader use, preserve the **model’s own** designer and built-in piece from the maker’s documents during collection. Both are present here. Keep the maker’s per-finish code, image association and evidence of inclusion separate. If those are missing, omit those claims.

Afoi Deli can confirm sibling groupings for other models when the manufacturer does not explicitly connect them. Until then omit this table on uncertain families. Images per finish, named spout heights or a base material for an individual finish would require direct evidence from the maker. None blocks this design.

## 7. Rules this changes

None. This is a separate tap product proposal. The tile product, tap collection, category, shared frame and their locks remain unchanged.

## 8. Questions for the owner

- Should comparison open on British Gold beside Chrome? I chose those two so the difference in finish and the one changed part are easy to see.
- Should the comparison table include other handles later? I would keep this first group to the same lever and built-in piece.

## 9. Not checked

No physical phone, Safari, Firefox, assistive technology session, live form submission, email delivery or production indexing. The local preview does not exercise a WordPress import. The shared footer’s language links and English header’s List control still have accessible names that differ from their visible labels. They are outside this proposal.

**Checked here.** Chromium with the original catalogue files cached from the picture store, Greek and English, 32 widths from 320 to 1920 px. No page overflow or clipped mixer. Keyboard, simulated touch, reduced motion, dialog dismissal and focus return, all finish codes, both clipboard paths, shortlist, invalid links, reload, language switch, Back, direct enquiries, a draft with two selections and seven files, script disabled and image failure. Local linked pages returned HTTP 200. Automated accessibility scans of the proposed content found no violations at 320, 390, 761, 1051 and 1440 px, or in the two dialogs at 390 and 1440 px. Node 22 schema check, four locks and 1,440 tests passed.
