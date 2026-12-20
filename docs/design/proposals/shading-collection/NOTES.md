# Emisferi by Mutina

## 1. Summary

GPT in Codex · 20 December 2026 · `shading-collection` · v2 design proposal for the Mutina Emisferi pilot, at `/collections/mutina-emisferi/` and `/en/collections/mutina-emisferi/`.

Orfeas asked “Can you draft me a page each with astra pro subagents for review and then for opus to build them?”

The collection has one ceramic module. Choose a colour to compare its studio photograph with a documented setting or arrangement, then take that finish to the product page, a moodboard or a sample request. The study of openings uses two photographs by Nicolò Panzeri.

![Desktop, Greek](screens/desktop-el.jpg)

![Phone, Greek](screens/phone-el.jpg)

![Phone, English](screens/phone-en.jpg)

## 2. The visitor

An architect or homeowner wants to see the size of the openings in context, compare the glaze colours, understand the depth and intended use, and obtain the manufacturer's technical documents. **Main action** — select the module in a specific finish and request a sample. The design leaves project-specific anchoring to the project designer.

## 3. Sections in reading order

The references below give Opus the sources for the build.

- **C** is `content/collections/mutina-emisferi.json`, with maker `content/brands/mutina.json` and category `shading` in `content/taxonomy/categories.json`.
- **P** is `content/products/mutina-emisferi-element.json`.
- **R** is `scraping/_research/2026-12-20/mutina-emisferi/source.json`. Its proposed copy, assets and facts are review evidence. Migrate approved fields into the catalogue records before production. Keep the public view independent of the research folder.

| Section | Visitor question | Source and behaviour | Missing data | Phone |
| --- | --- | --- | --- | --- |
| Shared header and breadcrumb | Where am I? | v2 frame, category label and URL from C.category, current name from C.name | Use the approved frame fallback if a parent has no route | Compact menu and linked parent |
| Opening and gallery | What is Emisferi and who designed it? | C.name, linked Mutina, R.copy.intro, R.designer, P.keyFacts and R.products[0].nominalMm and use. Link to #range. R.media panzeri-1, panzeri-5 and panzeri-6 show the three colours, a pairing and the glaze detail | Use the collection's own gallery if new photos lack clearance. Drop unavailable facts and navigation for a single image | Crop the opening group centrally and keep the three finishes in view. Manual gallery |
| One module, three colours | What will my colour look like? | P.finishes, P.gallery, R.media and R.copy.product. A native radio group selects a pair of views and the matching link, Save, board and sample actions. Beige is the default | Keep only confirmed finishes. For a missing context photo, show only the named module. If a module lacks a photograph, label it in text and use the standard image-pending treatment. Omit a missing product and its actions | Two side-by-side views, each with a large enlargement control. Three named swatches stay in one row. Actions occupy two columns |
| Two ways to form a circle | How does the pattern change? | R.assemblyReference.patternsShown and R.media panzeri-4 and panzeri-3. One photograph shows a hand for scale and both orientations, the other shows the repetition of six Brown modules | Keep only the illustrated, verified pattern. Omit the spread if neither photo is cleared | Text, smaller portrait, then the wide photograph at the full content width |
| Technical details and files | Where can I use this module, what is supplied, and which files can I request? | P.keyFacts and C.keyFacts, R.products[0], R.assemblyReference, R.packing, C.technical.rows and R.performance.tests. C.downloads and R.sources identify two PDFs and the CAD archive. Each request names the exact document | Omit each unsupported row or empty disclosure. Gate each file on a valid reference and approved request route | Module facts and two native disclosures above the files. A labelled scrolling table keeps row headers pinned |
| Shared enquiry and footer | How can I discuss this with Afoi Deli? | Shared compact contact flow, C.enquiry.types and P.enquiry.types, showroom and footer records. The review flow does not send anything | Keep general contact available if a particular request type is unavailable | Stacked fields in the shared frame |

### Finish mapping for Opus

| Finish and query | Isolated image | Matching editorial image |
| --- | --- | --- |
| Beige · `?fin=beige` | `element-beige` · P.gallery[0] | `wall-beige` · Beige wall and black chair |
| Light Blue · `?fin=light-blue` | `element-light-blue` · P.gallery[1] | `wall-and-counter` · Light Blue counter in front of a Beige wall |
| Brown · `?fin=brown` | `element-brown` · P.gallery[2] | `panzeri-2` · Four Brown modules |

Use the registered product ID with the finish ID for each selection. Connect the localized product route `/products/mutina-emisferi-element/` or `/en/products/mutina-emisferi-element/` to that validated query. The current pack destination still needs the finish binding. Accept only the product's documented IDs and keep the matching gallery view, request, saved item, language switch and moodboard layer in sync. The nominal dimensions stay fixed. Preserve existing per-finish saved state. Do not assign item numbers from the manufacturer's website as article codes.

The neutral default has Beige selected. Each finish already has its own HTML panel, caption, deep link and action data. Native radios allow Tab and arrow keys. Selection uses an ink rule and weight. CSS switches the complete panel, including the selected item and image, with scripts off. On browsers without relational selectors the page lists all three panels. Script enhances the initial finish from the query, announces the selected setting and opens the full photo in a native modal dialog with focus return, Escape, Close and backdrop dismissal. The three file actions are independent of colour. In production, bind them to information requests and bind sample actions to the chosen product's samples flow. Preserve the wording of an ongoing request.

## 4. Search and answers

### Heading outline

| Level | Greek | English |
| --- | --- | --- |
| H1 | Emisferi | Emisferi |
| H2 | Ένα στοιχείο, τρία χρώματα | One module, three colours |
| H2 | Οι δύο όψεις του μοτίβου | Two ways to form a circle |
| H2 | Τεχνικά στοιχεία και αρχεία | Technical details and files |
| H3 | Το κεραμικό στοιχείο | The ceramic module |
| H3 | Αρχεία της Mutina | Files from Mutina |
| H2 | Να το δούμε μαζί; | Shall we look together? |

The page headings are visible. The radio group legend and technical table caption are visually hidden and available to assistive technology.

| Question | Answer location | Evidence | Before script | When unknown |
| --- | --- | --- | --- | --- |
| What is it and who designed it? | Hero and linked maker | C.name, C.brand, R.designer, R.copy.intro | Yes | Retain verified identity and omit absent design attribution |
| Which finishes exist? | Colour selector and corresponding product links | P.finishes and R.products[0].finishes | Yes | Use the documented subset |
| Can I see the finish at scale? | Paired views and study of openings | R.media by finish ID, R.assemblyReference.patternsShown | Yes | Use only the labelled evidence |
| Why might the tone change? | Glaze description | R.copy.product, catalogue p. 4 | Yes | Omit the statement |
| How big is it and where can I use it? | Opening facts and technical details | P.keyFacts and R.products[0].nominalMm, statedToleranceMm, use | Yes | Omit unsupported dimensions or applications |
| Which profiles and packing units are documented? | Module facts and Packing | C.keyFacts, R.assemblyReference.profiles and R.packing | Yes | Omit unsupported entries. Give no project quantities |
| What does the maker report for the material? | Tests and standards | C.technical.rows and R.performance.tests, technical sheet p. 10 | Yes | Omit any unsupported value |
| Can I have the files or a sample? | Individual request actions and shared enquiry | C.downloads, R.sources, P.enquiry.types | Labels and context are present. Review actions need script | Offer general contact if a file cannot be requested |
| What anchoring, maximum size, joint width or percentage of sun protection applies to my project? | Project designer note and enquiry | R.assemblyReference.conflict and R.performance.displayNote | The caution is present. No project values are asserted | Ask the designer and manufacturer to confirm |

**Pictures.** Describe the visible finishes and relative positions in the gallery, including the Brown glaze close-up. In each setting, name both finishes when both are shown. On the isolated view describe the module, finish and semicircular cut-outs. The study identifies the hand and quarter-turn in Beige, then six Brown modules and four openings. Repeated radio images have empty alternatives beside the printed finish names. Keep the evidence credits with their photographs, including © Peter Vinther 2026, Nicolò Panzeri and the product credit as supplied.

**Publication and loading.** Keep review pages out of indexing. Use one localized canonical collection route per language with reciprocal language links and use the collection as the page entity. Keep finish selections on the same product canonical. Review the title, description, representative image and structured data against the final HTML. Afoi Deli is the distributor. Keep prices, offers, availability, ratings and unsupported codes absent.

Budget as a collection. The pilot has one product, three finish choices, three opening views, three setting views, three module images reused for swatches, two study photographs and three file references. Render the facts and links server-side. Prioritize only the opening photo. Serve width-appropriate derivatives with reserved dimensions, defer other gallery and inactive setting views, and fetch a larger source for enlargement on demand. Invalidate the public page on changes to locale, records, media, rights and frame data. Keep saved items and board state outside that cache. Measure runtime budgets and sparse-record behaviour in the build.

## 5. What changed from the page as it stands, and why

The pack split off the product link, colours, a general shortlist control and a long table. The v2 proposal keeps a visitor's exact finish next to both photographs, makes the selected module the save target and presents the maker's two patterns in photographs. The test table and packing figures remain in HTML under concise summaries. The prior technical sheet reference with a double underscore should be replaced at import by the verified single-underscore source.

The heading labels appear in section 4. Additional local labels for approval follow. Existing shared navigation, gallery, contact and footer language stays with the frame.

| Greek | English |
| --- | --- |
| Δείτε τα χρώματα | Explore the colours |
| Τοίχοι εσωτερικού και εξωτερικού χώρου | Indoor and outdoor walls |
| Χρώμα | Colour |
| Δείτε το προϊόν | View product |
| + Αποθήκευση | + Save |
| Στο moodboard | Add to board |
| Ζητήστε δείγμα | Request a sample |
| Μεγέθυνση · Κλείσιμο | Enlarge · Close |
| Ονομαστικές διαστάσεις · Ανοχή | Nominal size · Tolerance |
| Υλικό · Εφαρμογές | Material · Applications |
| Ξύλινα προφίλ · Κόλλα | Wood profiles · Adhesive |
| Δοκιμές και πρότυπα | Tests and standards |
| Ιδιότητα · Πρότυπο · Τιμή · Πηγή | Property · Standard · Value · Source |
| Διαστασιακή κλάση · Υδαταπορρόφηση | Dimensional class · Water absorption |
| Ενεργά διαλυτά άλατα | Active soluble salts |
| Αντοχή σε ψύξη και απόψυξη | Freeze–thaw resistance |
| Οριζόντια μεταβλητά φορτία | Horizontal variable loads |
| Συσκευασία · Τεμάχια ανά m² | Packing · Pieces per m² |
| Ανά κιβώτιο · Ανά παλέτα | Per box · Per pallet |
| Κατάλογος Emisferi | Emisferi catalogue |
| Τεχνικά στοιχεία και τοποθέτηση | Technical and installation sheet |
| Τρισδιάστατα αρχεία CAD | 3D CAD files |
| Ζητήστε το αρχείο | Request file |

## 6. Needs a field

| Pending item | Authority and treatment |
| --- | --- |
| New credited imagery, bilingual alternatives, setting-to-finish associations and focal positions | Mutina imagery in R.media, with Afoi Deli clearance and editorial approval. Verify the isolated picture credit spelled “ModoFotgrafia.it” in the supplied evidence |
| Glaze variation, non-structural use, numeric dimensions, stated tolerance, profiles, pattern evidence and packing figures | Mutina catalogue and technical sheet as indexed in R. Promote approved values. Current P.keyFacts holds some facts as prose. Keep slip casting from the maker's page and material line. The English sheet also contains a conflicting tape-casting bullet |
| CAD archive, corrected technical file reference, languages and request permissions | R.sources and Afoi Deli approval. The CAD inventory has been checked at archive level only. Keep the two PDFs and the ZIP request-only until approved |
| Exact profile dimensions, anchoring limits and joint width | Mutina must clarify these before use. The top-right drawing on technical p. 9 has three marked edges and an English caption for two. Spanish p. 14 calls it three. The dimension caption beside the profiles does not establish a size per item |
| Product or finish article codes and quantified solar performance | Unsupplied by Mutina. Keep absent. No certification, calculated order or mounting recommendation is inferred |

## 7. Rules this changes

There is no shading collection lock or family page specification. The v2 design replaces the inherited tile-style gallery and range treatment for this one-module family with a photograph pair and square, named product choices. The opening image uses a 1.10 aspect ratio at tablet widths to retain all three colours. It otherwise uses the v2 frame crop and type scale, a standalone square module photograph with its existing photographic margin and a 4∶5 contextual view. The small pattern portrait and wide study keep their original proportions. In the theme, map proposal styles to shared tokens and the approved enlargement icon. No change to a shared lock, accessibility requirement or publication rule is proposed.

## 8. Questions for the owner

- Is the photographed pairing and the emphasis on requesting a specific sample useful for showroom conversations?
- Can the bilingual captions, Greek technical terms and newly sourced photography credits be approved for publication?
- Should the CAD archive join the request-only documents once its contents and distribution permissions are confirmed?

## 9. Not checked

The collection-specific sections were exercised in Chromium in Greek and English at 320, 390, 760, 761, 960, 1051, 1440 and 1920 px with reduced motion. The tests covered keyboard colour selection, the selected product URL, enlargement, Escape, focus return and opening the technical disclosure. At 390 px the colour choices and links also worked with scripts off.

No physical-device or screen-reader pass, production WordPress implementation, public media rights check, CAD application test, live request delivery, indexing check or project-specific engineering review was performed. Confirm the final product destination honours the selected finish when its template is built.

### Common opening and review controls

| Ελληνικά | English |
| --- | --- |
| Δείτε τα χρώματα | Explore the colours |
| 33 × 33 × 10 cm · Τοίχοι εσωτερικού και εξωτερικού χώρου | 33 × 33 × 10 cm · Indoor and outdoor walls |
| Μεγέθυνση · Προηγούμενη φωτογραφία · Επόμενη φωτογραφία | Enlarge · Previous image · Next image |
| Να το δούμε μαζί; | Shall we look together? |
| Λίστα επιλογών · Ρωτήστε για τις επιλογές | Saved products · Ask about selections |
| Αποθηκεύτηκε · Αφαιρέθηκε · Αφαίρεση | Saved · Removed · Remove |
| Προεπισκόπηση αιτήματος | Preview enquiry |

Use the main theme’s existing v2 frame, enquiry band, persistent saved list, Moodboards and site search in the build. The static stand includes the rendered frame from main, local search within this collection, a temporary selection list and a local enquiry preview. The review notice and preview button only keep the form inert. Production consent and delivery stay with the existing form. Preserve the active product, documented options and inquiry intent when handing off. Only individual items receive a save control. Keep the approved production assets and official credit metadata in the picture store. The WebP files here are reduced design references from the Mutina pilot evidence, never publication masters.

The opening image uses eager loading. The other 2 gallery images load on demand with labelled arrow controls, keyboard movement, touch and an enlarged view. With scripts disabled the opening becomes a sequence of captioned images. In production hide the viewer and other script-only actions until ready. If only one image exists, omit stepping and its counter. For missing media use the theme fallback and retain the selection name.


### Integrated review

The assembled proposal was checked in Chromium at 320, 390, 761, 1051 and 1440 CSS pixels in Greek and English with reduced motion. The opening, language links, gallery, menu, within-page search, selected reference, temporary board and enquiry preview were exercised on desktop and phone layouts. The private HTML review limits external navigation to a destination preview. No form data leaves it.

[Desktop in English](screens/desktop-en.jpg) · [Greek opening](screens/opener-el.jpg) · [Alternative selection](screens/range-en.jpg)

### Owner requirement for Opus · 20 December 2026

Use **Mutina Emisferi** as the reference for future `shading-collection` imports and manual entries. The counts below are regression examples for this snapshot. Derive the range from approved records each time. This is a build and publication requirement. The design draft stays `noindex`.

**Trace both routes in Greek and English.** Apply the `/en` prefix to each English route.

- Start at the home category list and the main menu. Follow `/categories/shading/` to `/collections/mutina-emisferi/`. Test the menu on phone and desktop, including the additional categories when applicable. Return via the breadcrumb. Check the product destination and its return links.
- Start at `/brands/`. Find Mutina by name and official logo, follow `/brands/mutina/` and reach the collection. Also provide a direct collection link under the maker in the index, reachable through paginated HTML when needed. The home ribbon and maker links go to the profile. Keep the short bilingual profile, official logo, approved images and all published collections across categories. Use the existing `mutina.svg` after checking its source and contrast.
- Check the collection directory, category filters, footer paths, search by maker and collection, valid model codes and any supported look or installation links. Preserve language and valid selection on navigation. Rebuild affected listings and caches after import, rename or withdrawal. Exclude drafts from public results.

**Answer check in the initial HTML**

- Τι διαστάσεις έχει το στοιχείο Emisferi και σε ποια χρώματα διατίθεται;
- What are the dimensions and colours of the Emisferi module?
- Show one 33 × 33 × 10 cm module in Beige, Light Blue and Brown. Keep its three finish links on one product identity. Mutina must retain both its tiles and sunbreaks.

**Make this repeatable.** Carry this into the family specification, collection instructions, shared import checks and tests, then the approved lock. Implement changes to locked brand, directory or navigation templates in their own reviewed scope. This proposal changes no shared template.

- **SEO** · Verify the localized title, descriptive summary, one H1, internal links, canonical, reciprocal language links, social image, accurate structured data, robots decision and sitemap membership against rendered WordPress pages.
- **AEO** · Put the direct answer and evidence in visible text or labelled tables. Check key choices without scripts, a PDF or a selected swatch.
- **GEO** · Tie claims to a specific maker, model and source revision. Keep Afoi Deli’s distributor role clear. Reconcile conflicting evidence before exposing it in text, images, search or structured data.
- For every import, re-import and manual change, report results per entity and language. Block affected releases on missing required links, logo, rights, unsupported facts, conflicting metadata or failed publication tests. Preserve editorial overrides and unrelated collections. Verify the approved public URLs after release. Rankings and AI citations are external outcomes.
