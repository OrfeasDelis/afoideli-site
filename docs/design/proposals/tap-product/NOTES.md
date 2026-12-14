# Fantini Nostromo · Wall-mount washbasin mixer

## 1. Summary

**tap-product** · GPT · 14 December 2026 · [Fantini Nostromo 5002E013B+4400M111A](../../../../content/products/fantini-nostromo-5002e013b-4400m111a.json)

> @GitHub design me the tap product page with your utmost inspiration

> I need the photo a bit smaller, it’s disproportional to the rest of the page. Picking a color should change the photo of the tap as well with is respective color. Need change of wording for the greek words of the technical details and characteristics of the tap

> Αερατερ = φιλτρο
>
> Σωμα εντοιχισμου = εντοιχισμενος μηχανισμος
>
> Πλακα = πλακετα
>
> We also need a rule to collect all configurations of finishes for the taps when we scrape collections.

**For every tap collection**, follow the [finish collection rule](#finish-collection-rule) in section 6. The owner’s terms are «Φίλτρο», «Εντοιχισμένος μηχανισμός» and «Πλακέτα».

**Revision.** The mixer takes up less space. Pick any of the eleven finishes to see that exact Nostromo in the main view and at full size. Compare two finishes on the tap itself. The Greek sheet now describes the parts in showroom language. The technical values and product references stay the same.

| Greek · 390 px | English · 390 px |
| --- | --- |
| ![Phone, Greek](screens/phone-el.jpg) | ![Phone, English](screens/phone-en.jpg) |

![Desktop, Greek](screens/desktop-el.jpg)

[Greek · Matt British Gold PVD](screens/opener-el.jpg) · [Compare copper and gold](screens/compare-el.jpg) · [English · Matt Copper PVD](screens/selection-en.jpg) · [Two files in the request](screens/request-el.jpg) · [Desktop, English](screens/desktop-en.jpg)

Run `npm run preview` on this branch to try [Greek](http://localhost:3205/proposals/tap-product/) or [English](http://localhost:3205/proposals/tap-product/en.html). The automated WordPress preview shows the existing theme. This proposal is served by the repository's preview server.

## 2. The visitor

A homeowner is deciding between two metals. An architect needs to check the reach over a basin, record the exact external piece and keep its built-in part with it. Both can **enquire about the chosen mixer**. The shortlist keeps that choice for later.

Try **Compare**. Set one side to Matt Copper PVD and the other to Matt British Gold PVD. The codes are **50 P9 E013B** and **50 P6 E013B**. Choose gold and request the assembly instructions for the built-in piece and the CAD 3D file. The draft identifies the 20 cm wall mixer, both codes **50 P6 E013B + 4400M111A** and exactly those two files. No action on the sheet sends a message.

## 3. Sections, in reading order

The [product](../../../../content/products/fantini-nostromo-5002e013b-4400m111a.json), [collection](../../../../content/collections/fantini-nostromo.json) and [brand](../../../../content/brands/fantini.json) are review records. The product facts come from those records and the five linked products. The extra finish photos and full variant references come from Fantini’s pages in section 6.

| Section | Visitor’s question | What appears and its source | When missing | Phone |
| --- | --- | --- | --- | --- |
| Path | How do I return to the range? | The existing path uses category, collection and the selected variant reference from Fantini. Two links jump to specifications and files. | Omit absent parents or jumps. | The theme collapses the path. The section links drop out. |
| Product photograph | What is the shape? | Use gallery[0] for Chrome and the matching Fantini photo for each of the other ten finishes. The caption and larger view follow the choice. A link leads to other versions. | Show the dot grid for the missing photo. Keep the chosen name and reference visible and hide the zoom icon. | One 3:2 frame over the title. Tap to enlarge. |
| Identity | Which mixer is this? | Linked brand.name, collection.name, type, plate from features, model designer and projection from keyFacts. The full model stays in the path. | Use the model name for an ungrouped product. Omit an unknown designer or detail. | Name and type break separately. Short save label. |
| Projection | Will this length work? | The current 20 cm is marked. 15 and 25 cm are links to documented siblings of the same form. | A known projection stands alone when no siblings are known. Omit unknown measurements. | Same three touch targets. |
| Finish and comparison | Which metal and reference? | Eleven product finishes, using id, swatch, name and localised note. The sample marks are the middle segment of the pilot codes. Compare two whole mixers at the same scale with the swatches and codes beneath. Only Select applies one. | No chooser without finishes. A single finish needs no comparison. Leave off unverified marks and codes. Keep text if the sample fails. | Six samples then five. The two comparison columns stay side by side. Long names wrap. |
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
- **Images.** The desktop columns now divide the available width 6.5 to 5.5. At 1,440 px the mixer is about 20% narrower than before, at 390 px about 14% narrower. Most originals centre the fitting near 51% across and 59% down. Mokka has different margins. Matt White keeps a white ground. Use a standard contained frame for other makers. Each radio pairs a finish ID with the verified full reference, picture and alternative text. Hide the previous picture while the new one loads. Keep the large view tied to the same selection. Compare only loads its pictures when needed.
- **Shortlist thumbnail.** The existing shortlist accepts catalogue media. Until import, use the matching material swatch for the ten additional finishes. Chrome uses its catalogue photograph. After import use the selected fitting throughout.
- **Exact requests.** The shortlist uses a selection per product and finish. The theme receives the known product path without the trailing slash plus `?fin=<id>`. The chips distinguish the base fitting from the finish. The editable line includes both piece references. File requests add their document titles and types with those references. Do not use a collection document parameter on a product. Repeating an unchanged request appends nothing. Changing a swatch alone does not edit the draft. The information choice in the shared band also attaches the selected fitting. Only the form submit can send.
- **Reference data.** The flow restrictor is described as 5 l/min at 3 bar. The separate manufacturer table gives 5.1 l/min at 3 bar. Keep both in their own context. No rounding, interpolation or performance claim.
- **Preview boundary.** Only this single pilot has the proposed layout. Sibling links open existing product pages. The language switch links between the two proposals here. Use the actual product translations in WordPress. Records and shared code remain untouched.

## 4. Search and answers

### Heading order inside the page

| Level | Greek | English |
| --- | --- | --- |
| H1 | Nostromo · Εντοιχιζόμενη μπαταρία νιπτήρα με ενιαία πλακέτα · 20 cm | Nostromo · Wall-mount washbasin mixer with plate · 20 cm |
| H2 | Τεχνικά χαρακτηριστικά | Specifications |
| H2 | Σχέδια και οδηγίες (7) | Files (7) |
| H2 | Εκδόσεις | Variations |
| H2, only in the open dialog | Σύγκριση φινιρισμάτων | Compare finishes |
| H2 | Ρωτήστε για το Nostromo | Ask about Nostromo |
| H2, visually hidden | Το αίτημά σας | Your enquiry |

The projection in the H1 is visually hidden. Its visible value is in the projection row. The finish chooser is a labelled fieldset. The pressure table has a caption.

| Question | Where answered | Evidence | Before script | Missing evidence |
| --- | --- | --- | --- | --- |
| Which tap, maker and designer? | Path and identity | product.name, type, features, brand.name, collection.name, product.keyFacts | Yes | Retain model. Omit unknown credit. |
| Is the selected finish pictured? | Caption, samples and comparison | gallery, finishes.image, swatch and the supplier links in §6 | Chrome initially. Each choice carries its own URL in HTML. Switching uses script. | Show the missing image state for that finish. |
| How far does it project? | Projection row and variation table | keyFacts of each product | Yes | No guessed dimensions. |
| Which finish and part codes do I need? | Finish list and included pieces | finishes.name and note, scope.included | Yes, all 11 names and references plus the fixed part. Script pairs them on selection. | Name only when a code is missing. |
| Does it include a waste? What are the inlets and flow? | Specifications and labelled table | keyFacts, features, technical.columns, rows and source | Yes | Omit absent values. |
| What other forms exist? | Variations | Related products’ type, features, keyFacts, gallery and slug | Yes | Omit unmatched links. |
| Can I get a drawing, CAD files or a parts list? | Files and enquiry | downloads.label, type, status and file | Yes, the list and request link. Multiple selection needs script. | Never promise an unlisted document. |
| How do I send or save the pair? | Actions and enquiry | Product identity, finishes, scope, enquiry.types | General enquiry link in HTML. Copy, save and draft assembly require script. | Use the underlying product. |
| What is the spout height, or the base metal of this finish? | No claim | Missing on this product | No | Leave out. A collection material list cannot identify a specific finish. |

**Alternative text.** The main image, enlarged view and each comparison image identify the mixer, installation type and actual finish shown. Update the alternative text when the photograph changes. The room identifies the shower and two basin fittings in their setting and makes no claim that the selected model appears. Finish discs and variation thumbnails have empty alt text because the adjacent native labels identify them. The arrows and check marks are decorative. Keep actual image dimensions, prioritise the product and defer the room and secondary views.

## 5. What changed from the page as it stands, and why

- The long identifier moves out of the oversized title. More space around the mixer gives the product name, form and reach similar weight.
- Finish choice precedes the request. Each choice updates the main picture, caption, zoom and external reference while the built-in piece stays visible. A comparison is possible without changing the order.
- A single request can carry several documents. The pressure table is open and labelled. The room introduces the collection and the illustrated table connects distinct models.
- Greek visitors can see what comes in the box. «Εντοιχισμένος μηχανισμός» identifies the part behind the wall, «Μηχανισμός ανάμειξης» replaces «Φυσίγγιο» and «Βαλβίδα νιπτήρα» replaces «Βαλβίδα εκκένωσης». Decimal commas apply to the Greek flow table only.

### Greek terminology for taps

Use «Φίλτρο» for the integrated aerator, «Εντοιχισμένος μηχανισμός» for the concealed assembly and «Πλακέτα» for the tap’s cover plate. Keep «Μηχανισμός ανάμειξης» for the cartridge. Use these terms in the product name, specifications, part labels, installation file names, comparison, alternative text, saved choices and enquiries. Preserve the supplier’s original wording in the source data. Apply the translations in the tap context only.

### Page labels

| Greek | English |
| --- | --- |
| Εντοιχιζόμενη μπαταρία νιπτήρα με ενιαία πλακέτα | Wall-mount washbasin mixer with plate |
| Φινίρισμα · Chrome · Μεγέθυνση εικόνας | Shown in Chrome · Enlarge photograph |
| Άλλες εκδόσεις · Σχεδιασμός | Other versions · Design by |
| Αποθήκευση · Στη λίστα | Save · Saved |
| Προβολή από τον τοίχο · Φινίρισμα · Σύγκριση | Spout projection · Finish · Compare |
| Σύγκριση φινιρισμάτων · Πρώτο φινίρισμα · Δεύτερο φινίρισμα | Compare finishes · First finish · Second finish |
| Επιλογή · Κλείσιμο | Select · Close |
| Εξωτερικό μέρος · Εντοιχισμένος μηχανισμός | External piece · Built-in piece |
| Το σετ περιλαμβάνει και τα δύο μέρη. | Both pieces are included. |
| Ο κωδικός δίπλα σε κάθε φινίρισμα αφορά το εξωτερικό μέρος. | Each finish lists the external piece reference. |
| Ζητήστε πληροφορίες · Αντιγραφή κωδικών | Enquire about this mixer · Copy references |
| Οι κωδικοί αντιγράφηκαν. · Αντιγράψτε τους κωδικούς από εδώ | References copied. · Copy the references from here |
| Το φινίρισμα του συνδέσμου δεν αναγνωρίστηκε. Εμφανίζεται το Chrome. | This finish link is invalid. Chrome is selected. |
| Τεχνικά χαρακτηριστικά | Specifications |
| Λαβή · Κυλινδρική με μοχλό | Handle · Cylindrical handle with lever |
| Φίλτρο · Ενσωματωμένο | Spout · Integrated aerator |
| Μηχανισμός ανάμειξης · Συμβατικού τύπου | Cartridge · Traditional cartridge |
| Περιοριστής ροής · 5 l/min στα 3 bar | Flow restrictor · 5 l/min at 3 bar |
| Βαλβίδα νιπτήρα · Δεν περιλαμβάνεται | Waste · Without waste |
| Συνδέσεις παροχής · ½″ | Connections · 1/2'' inlets |
| Παροχή νερού σε διαφορετικές πιέσεις | Flow rate by pressure |
| Πίεση (bar) · Παροχή (l/min) | Pressure (bar) · Flow (l/min) |
| Πηγή · Τεχνικό φυλλάδιο Fantini | Source · Fantini product details sheet |
| Σχέδια και οδηγίες · Ζητήστε όλα τα αρχεία · Ζητήστε αρχεία (n) · Επιλογή όλων | Files · Request all files · Request files (n) · Select all |
| Τεχνικό σχέδιο · Τεχνικό φυλλάδιο · Κατάλογος ανταλλακτικών | Technical design · Product details · Item spare parts sheet |
| Οδηγίες τοποθέτησης · Εξωτερικό μέρος | Assembly instructions · External piece |
| Οδηγίες τοποθέτησης · Εντοιχισμένος μηχανισμός | Assembly instructions · Built-in piece |
| Εκδόσεις · Εκδόσεις ανά προβολή από τον τοίχο | Variations · Versions by spout projection |
| Nostromo · Νιπτήρας · Με ενιαία πλακέτα · Με ξεχωριστές ροζέτες | Nostromo · Washbasin · With plate · With rosaces |
| Όλη η συλλογή Nostromo | Explore the Nostromo collection |
| Συλλογή Nostromo · Ντους και μπαταρίες νιπτήρα | Nostromo collection · Shower and washbasin mixers |
| Ρωτήστε για το Nostromo | Ask about Nostromo |

## 6. Needs a field

### Finish collection rule

**Every new scrape and refresh of a tap collection must account for every finish configuration the maker offers for each model.** Apply this across suppliers. Carry the rule into the tap product lock and the [collection procedure](../../../../scraping/README.md) when building the page. It extends the [model evidence requirements](../../../locks/tap-collection.md#facts-of-the-models).

1. **Find the actual choices.** Visit every model, including each projection, mounting and handle variant. Follow all finish links, selectors, configurator states and linked product sheets. Recheck dependent selectors after each choice. For mixed finishes, preserve which finish belongs to each part, in order. Collect only combinations the maker offers. Never assign the collection palette to every model or multiply two lists of options together.
2. **Capture each configuration once.** Keep the model ID, the printed finish names and codes for each part, full article number, external and concealed references, included or separately ordered parts, swatch and the photograph of that exact fitting. Retain the variant URL or document and page, retrieval date and evidence linking image to finish. For a configurator that reuses a URL, keep the selected values with the evidence. Deduplicate repeated links without collapsing distinct configurations.
3. **Connect the photograph.** Write the maker’s facts to `products[].finishes[]` and the photograph to `products[].images[]` in the collected data. Record `{finish, image, proof}` in `products.items.*.finishImages[]` in the sidecar. Verify that each resulting `finishes[].image` resolves to the correct `gallery[]` entry. A swatch, a different projection or the default photo for another finish cannot stand in for the tap. Record missing facts in `unknown`, conflicts in `flags` and leave unverified images unassigned. Keep a documented finish selectable even when its photo is missing.
4. **Check coverage on every run.** Compare the actual configuration identifiers from each source with the collected and exported sets, then compare with the previous run. Report missing, extra, duplicate, changed or conflicting choices, missing codes and photos, and broken or mismatched image links per model. Keep the scrape marked incomplete until every source choice is accounted for and every gap is resolved or documented. A failed request is no evidence that the supplier discontinued a finish.

**Acceptance example.** For the 20 cm Nostromo E013B with cover plate, the table below is the checklist. All 11 choices must have their own matching reference and verified product image. Choosing P6 must show Matt British Gold PVD, external reference `50 P6 E013B` and concealed mechanism `4400M111A`. One Chrome photo and eleven swatches fail this check. The eleven-choice count applies only to this example.

**Current scope.** The 42 Nostromo models in the catalogue have 434 documented model and finish pairs, with 2 to 11 choices per model. Only 42 pairs have a linked gallery image in those records. The proposal verifies the 11 photos for this example. The scraper and records are unchanged in this design pull request.

### Manufacturer references for the pilot

No sample values. The recorded Chrome photograph uses `gallery[0]`. The other ten finishes have swatches and external codes, but lack the product photograph association. Fantini links each variant from the product’s recorded source. The table pairs its full product reference with its own image, verified against the finish and external code. It covers the 20 cm E013B with plate only.

| Finish | Finish ID | Fantini product page | Original |
| --- | --- | --- | --- |
| Chrome | `chrome` | [5002E013B+4400M111A](https://www.fantini.it/en-ww/product/31-6141-5002e013b) | [Photo](https://res.cloudinary.com/thinking/image/upload/q_auto:eco/fantiniProduzione/IMM_50_02_E013B_1662997913.jpg) |
| Matt Black | `matt-black` | [5013E013B+4400M111A](https://www.fantini.it/en-ww/product/31-6141-5013e013b) | [Photo](https://res.cloudinary.com/thinking/image/upload/q_auto:eco/fantiniProduzione/IMM_50_13_E013B_1662997914.jpg) |
| Matt White | `matt-white` | [5029E013B+4400M111A](https://www.fantini.it/en-ww/product/31-6141-5029e013b) | [Photo](https://res.cloudinary.com/thinking/image/upload/q_auto:eco/fantiniProduzione/IMM_50_29_E013B_1662997915.jpg) |
| Matt Gun Metal PVD | `matt-gun-metal-pvd` | [50P5E013B+4400M111A](https://www.fantini.it/en-ww/product/31-6141-50p5e013b) | [Photo](https://res.cloudinary.com/thinking/image/upload/q_auto:eco/fantiniProduzione/IMM_50_P5_E013B_1662997918.jpg) |
| Matt British Gold PVD | `matt-british-gold-pvd` | [50P6E013B+4400M111A](https://www.fantini.it/en-ww/product/31-6141-50p6e013b) | [Photo](https://res.cloudinary.com/thinking/image/upload/q_auto:eco/fantiniProduzione/IMM_50_P6_E013B_1662997919.jpg) |
| Matt Copper PVD | `matt-copper-pvd` | [50P9E013B+4400M111A](https://www.fantini.it/en-ww/product/31-6141-50p9e013b) | [Photo](https://res.cloudinary.com/thinking/image/upload/q_auto:eco/fantiniProduzione/IMM_50_P9_E013B_1698679010.jpg) |
| Deep Black PVD | `deep-black-pvd` | [50S1E013B+4400M111A](https://www.fantini.it/en-ww/product/31-6141-50s1e013b) | [Photo](https://res.cloudinary.com/thinking/image/upload/q_auto:eco/fantiniProduzione/IMM_50_S1_E013B_1662997922.jpg) |
| Mokka PVD | `mokka-pvd` | [50S5E013B+4400M111A](https://www.fantini.it/en-ww/product/31-6141-50s5e013b) | [Photo](https://res.cloudinary.com/thinking/image/upload/q_auto:eco/fantiniProduzione/IMM_50_S5_E013B_1774965901.jpg) |
| Pure Brass PVD | `pure-brass-pvd` | [50Q7E013B+4400M111A](https://www.fantini.it/en-ww/product/31-6141-50q7e013b) | [Photo](https://res.cloudinary.com/thinking/image/upload/q_auto:eco/fantiniProduzione/IMM_50_Q7_E013B_1662997920.jpg) |
| Raw Metal PVD | `raw-metal-pvd` | [50Q8E013B+4400M111A](https://www.fantini.it/en-ww/product/31-6141-50q8e013b) | [Photo](https://res.cloudinary.com/thinking/image/upload/q_auto:eco/fantiniProduzione/IMM_50_Q8_E013B_1662997921.jpg) |
| Brushed Stainless Steel | `brushed-stainless-steel` | [5093E013B+4400M111A](https://www.fantini.it/en-ww/product/31-6141-5093e013b) | [Photo](https://res.cloudinary.com/thinking/image/upload/q_auto:eco/fantiniProduzione/IMM_50_93_E013B_1668184367.jpg) |

For the build, import the ten additional pictures into catalogue storage after confirming publication rights. Add them to the product gallery and set each `finishes[].image` to the corresponding index. Keep the maker’s full finish-specific reference alongside the existing external piece code. Use these associations when rendering the chosen finish on a direct link. Preserve the underlying model URL. Keep the owner’s Greek terminology with the corresponding localised data and labels. The proposal leaves the source records unchanged.

Afoi Deli can confirm sibling groupings for other models when the manufacturer does not explicitly connect them. Omit the variations table on uncertain families. Spout height and base metal for a specific finish would need direct evidence from the maker.

## 7. Rules this changes

- **Picture sources.** The design rules normally limit proposals to images already listed in the catalogue. To show every finish as requested, the proposal loads ten additional product images directly from Fantini’s image host for review. The table above documents each source. No supplier image files are added to the repository.
- **Greek content.** Section 5 records the owner’s terminology for the fitting, cover plate and integrated filter. The technical facts are unchanged.
- The tap collection, tile product, category, shared frame and their locks remain unchanged.

## 8. Questions for the owner

None outstanding. The comparison opens with Chrome and Matt British Gold PVD on a fresh visit.

## 9. Not checked

No physical phone, Safari, Firefox, assistive technology session, live form submission, email delivery or production indexing. The local preview does not exercise a WordPress import. The shared footer’s language links and English header’s List control still have accessible names that differ from their visible labels. They are outside this proposal.

**Checked here.** The Greek part names were checked in the main view, comparison, saved selection, installation request and draft enquiry. Chromium with the original catalogue and verified Fantini images cached locally, Greek and English, 32 widths from 320 to 1920 px. No page overflow or clipped mixer. Keyboard, simulated touch, reduced motion, dialog dismissal and focus return, all eleven finish photos and references in the main view, zoom and comparison, rapid switching, both clipboard paths, saved selections after reload, invalid links, reload, language switch, Back, direct enquiries, a draft with two selections and seven files, script disabled, failed images and recovery after selecting a working photo. Local linked pages returned HTTP 200. Automated accessibility scans of the proposed content found no violations at 320, 390, 761, 1051 and 1440 px, or in the two dialogs at 390 and 1440 px. Node 22 schema check, four locks and 1,440 tests passed.
