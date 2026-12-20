# Fantini Nostromo

## 1. Summary

**tap-collection · v2 · GPT-6 in Codex · 20 December 2026**

> Can you draft me a page each with astra pro subagents for review and then for opus to build them?

The example is `/collections/fantini-nostromo/` and `/en/collections/fantini-nostromo/`. This is a bilingual design for review under D-178. The opening photograph shows the fittings in a room. Then the visitor sees one wall mixer in eleven finishes, finds a model and confirms both installation references before contacting Afoi Deli.

| Greek · 390 px | English · 390 px |
| --- | --- |
| ![Phone, Greek](screens/phone-el.jpg) | ![Phone, English](screens/phone-en.jpg) |

![Desktop, Greek](screens/desktop-el.jpg)

## 2. The visitor

A homeowner might start with the surface of a tap. Someone preparing a specification might start with the wall opening, reach or part number. Both need to see which product matches and whether a second part is included. The main action is **enquire about the exact model and finish**.

Try Matt British Gold PVD, basin mixers, wall mounting and 20 cm projection. Five models match. Open E013B. Its visible part is **50 P6 E013B**. Switch to Matt White and it becomes **50 29 E013B**. The built-in piece stays **4400M111A**. Its code also works as a search term.

## 3. Sections, in reading order

The [collection](../../../../content/collections/fantini-nostromo.json), [brand](../../../../content/brands/fantini.json), [products](../../../../content/products/) and [20 December evidence](../../../../scraping/_research/2026-12-20/fantini-nostromo/source.json) are the sources. The evidence is for review. The stored entries retain their original routes and IDs.

| Section and question | What appears and its source | If absent | Phone |
| --- | --- | --- | --- |
| Shared opening · What is Nostromo? | Category breadcrumb, H1 from `name`, linked `brand`, proposed copy based on `summary`, evidence and product mountings, material and finish count from `facts` and `colours`, gallery from evidence `media.hero` and `media.gallery` scenes 01 and 11. The jump leads to the range. | Identity and authorised primary image required for publication. Use the existing approved collection photo if the new one cannot be cleared. Suppress unsupported captions. | One photograph at a time with the shared controls. |
| Finishes · What changes with the metal? | E013B on a plate, 20 cm, from `pilot.id`, product `type`, `keyFacts` and `scope.included`. Eleven round samples from series `finishes`. Their marks match the middle of the product codes. Changing a radio updates its photograph, finish, external piece, product link and board action. The explicit models link applies the choice below. | Use a representative model only if its options and corresponding pictures are documented. Otherwise show the regular series samples and names. With no finish data remove this section and relink to the models. | Heading, image, six samples per row, part codes, then actions. |
| Finder · What fits the project? | Count, code input and type, mounting, projection and finish selectors derived from `type`, `use`, `keyFacts`, `scope.included` and product `finishes`. The current finish is optional. The first view shows every model group even though the featured example starts in P6. | Remove selectors with fewer than two choices. An unknown value cannot match a specific filter. A no-match message and clear action let the visitor recover. | Full-width code field, two selectors per row. |
| Models · Can I inspect or keep the fitting? | 38 basin models, one shower mixer, one deck control with no documented use. Links point to the existing product `slug`. Cards use localised type, model suffix, manufacturer reference, projection if stated, verified photo, finish disclosure and individual Save. First eight in a group, then Show all. The contextual photo links W259 and E863B in P5 from scene 03 `depicts`. | Omit empty groups. Keep text and a link for products without pictures. Suppress an unidentified setting. | Two columns, including the two small groups. Context follows the cards. |
| Model details · Which codes do I send? | The native dialog reads each card’s own HTML table of `finishes[].name` and `.note`, its `keyFacts` and included body. Choose locally, open the exact product, save, add to a board, copy or enquire. A local change leaves the other results intact. | Omit absent facts. Only name a body from a confirmed pairing. Clipboard failure reveals selectable text. Without script, the disclosure exposes the entire table in place. | Stacked photo and details, visible Close, scroll inside the dialog. |
| Related references · Where are the other two codes? | Two independent product links with the series identified on each manufacturer data sheet, outside the Nostromo results. See `review.seriesBoundary`. | Remove when the assignment is resolved or the destination is unavailable. | Text and links wrap. |
| Details and files · What does the maker supply? | Three short lines based on `facts[]` in order. Each PDF request uses its own `downloads[].label`, `type`, `source` and `status`. Scene 10 links the E836B model in finish 93. | Omit missing facts, files and images separately. Hide the whole section and jump if empty. | Text and request rows above the installation photograph. |
| Shared enquiry · Who can help? | General information or showroom enquiry from `enquiry.types`. Product and document actions carry explicit choices. Current form is only for review. Keep both showrooms equally accessible through the shared frame. | A general enquiry attaches nothing. Use only supported file and product references. | Same shared review flow, stacked fields. |

### Build notes for Opus

- Drive one template from record relations. Preserve D-051 grouping and type rotation, with the featured model first within its own printed type here. The ceiling mounting comes from the printed type. No per-brand condition. Keep a single card for a model and its matching body, even if Fantini supplies one photo for several references.
- Use only current products whose collection is this ID and whose series is unambiguous. **40 models, 414 finish pairs** in this review. All 42 current product destinations remain linked. Two are isolated below the groups. No candidate becomes a new route. `5002E895` has no assigned use and stays in Other items. Do not infer use from a photograph.
- Keep the 11 series samples. Join a selected article by model ID and finish ID via `finishes[].code`. Check the external code against the record and hold the built-in piece separately. Only an explicit match changes the link and saved selection. Preserve `?fin=` on the product link. Exact article search recognises spaces and punctuation and can identify the finish. The finish shown above the grid is an example until the visitor applies it. The product dialog starts on the matched finish.
- Retain the five existing URL keys `fin`, `typ`, `mnt`, `prj`, `cod` through reload, history and language changes. Validate against available choices. Preserve the existing resolver for the article and file key. Send the verified references separately from user-entered text. Avoid duplicating an attachment or overwriting a message.
- The proof bundles all E013B finishes and a limited set of other photography. Where a variant picture is outside this bundle, a model reference image explicitly says Chrome. No substitute image is bound to the selected article or board. In production import every approved exact match from `products[].finishes[].image`. A null must remain unresolved. Check same-finish shared hashes in `nostromo-shared-images.json` before deduplicating. Read projection from the record even when two images look identical.
- Replace source, responsive widths, sizes, dimensions and alt together for each selection. Restore the original set on reset under D-121 and D-126. Serve an eager opening image and lazy smaller sources thereafter. Keep product photos contained. Test sparse Treemme and Fima cases, Zucchetti’s long palette and ZOX5760 before repinning.
- Render all facts and product links server-side. The chooser, filtering, local detail and board actions are enhancements. The prototype uses review state only. Use the shared persistence, focus handling and validated form actions in the build. Retain the real showroom and file request paths.

## 4. Search and answers

| Heading | Greek | English |
| --- | --- | --- |
| H1 | Nostromo | Nostromo |
| H2 | Φινιρίσματα | Finishes |
| H2 | Μοντέλα | Models |
| H3 with H4 children | Νιπτήρας 38, Ντους 1, Άλλα είδη 1. Κάθε τίτλος προϊόντος περιλαμβάνει τύπο και μοντέλο. | Washbasin 38, Shower 1, Other items 1. Each H4 names a type and model. |
| H2 | Στοιχεία και αρχεία | Details and files |
| H2 | Να το δούμε μαζί; | Shall we look together? |

The model dialog title is a labelled paragraph. The finish fieldset has a visually hidden legend.

| Question | Where and source | In HTML before script? | If empty |
| --- | --- | --- | --- |
| Who makes it and what is it? | Opening, `name`, `brand`, `category`, `summary` | Yes | Hold publication |
| Which finish is photographed? | Evidence `media.gallery[].depicts` and exact product image match | Yes for named scenes and cards | Describe the room without inferring the finish |
| What can I mount and how far does it project? | Model type and `keyFacts` in each card | Yes | Omit unknown dimensions |
| Which models have this finish? | Per-product `finishes` tables | Yes | No implied option |
| Which part is concealed? | Product `scope.included` with that product’s finish code | Yes | Show only the verified piece |
| Is the waste included and who designed it? | Product `keyFacts` in the disclosure | Yes | Omit unsupported facts |
| Which published file can I request? | `downloads` and the request action | Yes | Remove unsupported files |
| Can I keep a choice or ask about it? | Linked product, article table, shared actions | Codes and URLs yes. Interactive actions need script. | Keep the model link and general contact |
| Are the two disputed products Nostromo? | Separate note quoting the sheet’s series identity | Yes | Await manufacturer clarification |

The room image describes shower and twin basins. Only identified scenes mention models or a finish. Isolated product alt names type, model and the photographed finish. Swatches have empty alt because each radio names the finish and mark. Thumbnails within named controls use empty alt.

Retain the bilingual canonical routes, reciprocal language links and query-free sitemap policy. Use the collection, brand, breadcrumb and ordered model list under D-053. Keep the two disputed links outside that list. Reviews remain unindexed. No product offers, availability or unsupported claims. Preserve the existing title and summary fallback pending copy approval.

## 5. What changed from the page as it stands, and why

The full-room opener establishes the setting. The separate finish study makes a real surface change visible at useful scale. The table keeps the two part numbers distinct. A visitor can take the specific fitting to a board or apply the finish to the range. Two linked room photographs connect fittings to their installed positions. The technical facts are visible beside the files.

| Added or revised wording | Greek | English |
| --- | --- | --- |
| First action | Δείτε τα φινιρίσματα | Explore finishes |
| Materials | Ορείχαλκος ή ανοξείδωτο ατσάλι | Brass or stainless steel |
| Model link | Δείτε το E013B | View E013B |
| Apply selection | Μοντέλα με αυτό το φινίρισμα | Models in this finish |
| Parts | Εξωτερικό τμήμα · Εντοιχισμένος μηχανισμός | External piece · Built-in piece |
| Board | Στο moodboard | Add to board |
| Save | + Αποθήκευση | + Save |
| Dialog link | Δείτε το μοντέλο | View model |
| File action | Ζητήστε το PDF | Request PDF |
| Cross-reference | Η Fantini αναφέρει τα δύο αυτά μοντέλα στα τεχνικά φυλλάδια της σειράς Nostromo Small. | Fantini’s product sheets list these two models under Nostromo Small. |
| Shared enquiry | Να το δούμε μαζί; | Shall we look together? |

The existing tap labels for model types, finish names, filters, group, file, copy and close controls remain. Approve both opening sentences and the scene captions in the pages.

## 6. Needs a field

- Afoi Deli chooses the representative product and initial finish. This demonstration uses the evidence pilot and P6. Add a validated editorial relation or adopt a deterministic fallback. Keep any editorial ranking separate from supplier data.
- The new scene-to-article links, exact alternate images and swatches require a reviewed import from the evidence. Fantini supplies references and images. Afoi Deli confirms publication rights, captions, crops and download policy. No synthetic examples.
- Fantini’s concept and manual page 2 credit Davide Mercatali. The current collection field names Matteo Thun & Antonio Rodriguez. Preserve individual credits, including their three spouts. No blanket designer credit until the collection record is reconciled.
- **5002T904W** (`fantini-nostromo-5002t904w`) and **5002G995** (`fantini-nostromo-5002g995`) appear on the website index but both data sheets name Nostromo Small. Keep the existing IDs. Fantini must resolve the assignment before either enters the model grid.
- **93 additional index candidates remain excluded.** Exclude non-series finishes 38 and 92, the PDF-only Cream White entries and catalogue-only K072. Keep unresolved image evidence on hold. Do not assign new uses, materials or fittings solely from index proximity.

## 7. Rules this changes

D-178 authorises a redesign proposal. The existing `tap-collection` lock remains in force pending owner approval and a documented build decision.

- Lock §§1–2 and §4 change the opening media source, sequence, frame ratios and responsive sizing. The three reviewed scene files replace the old two-picture sequence. A separate contained example and two linked installations add image slots. The locked collection data still supplies identity, materials and file status.
- Lock §2 moves the samples out of the introduction. The model jump becomes a finish jump with a separate link to apply the selected finish. The section navigation is in flow. The preview has six positions across even on wide screens. The model table and local dialog remain.
- Lock §§2–3 change the count, first visible models, heading presentation and visible grouping pending series confirmation. The featured model leads its printed type. Single-item groups sit alongside one another at phone widths. A related-article note sits outside the filtered results. The model count is adjacent to its heading.
- Lock §2 adds explicit board actions, keeps product-only Save, places technical facts in the open and uses a linked photo where the former standalone Showrooms block stood. Both addresses and showroom enquiries remain in the shared frame. The shared v2 enquiry heading replaces the previous wording.
- The static review uses local optimised imagery, prototype type values and a subset of alternate photos. D-121 and D-126 responsive media, token mapping, server validation and native persistence remain production requirements. Keep route, accessibility, query and indexing protections intact. Only the owner can approve the revised lock.

## 8. Questions for the owner

1. Should E013B in Matt British Gold PVD remain the featured example, with the rest of the finder initially open to all finishes?
2. Can Fantini confirm the two Nostromo Small assignments and the collection-level credit before import?
3. Is the linked setting beside the technical facts preferable to the old separate showroom module when both locations remain accessible through the frame?

## 9. Not checked

The standalone sections were exercised in Chromium in Greek and English at 320, 390, 761, 1051 and 1440 px with reduced motion. At 390 px, all 11 example images, arrow-key choice, the five-result filter, local dialog selection, Enter, Escape, focus return, exact compound search, empty results, reset, expansion and 414 no-script rows were checked. No physical phone, screen reader, server submission, live product response, public indexing, publication licence or alternate tap collection has been verified in this proposal.

### Common opening and review controls

| Ελληνικά | English |
| --- | --- |
| Δείτε τα φινιρίσματα | Explore finishes |
| Ορείχαλκος ή ανοξείδωτο ατσάλι · 11 φινιρίσματα | Brass or stainless steel · 11 finishes |
| Μεγέθυνση · Προηγούμενη φωτογραφία · Επόμενη φωτογραφία | Enlarge · Previous image · Next image |
| Να το δούμε μαζί; | Shall we look together? |
| Λίστα επιλογών · Ρωτήστε για τις επιλογές | Saved products · Ask about selections |
| Αποθηκεύτηκε · Αφαιρέθηκε · Αφαίρεση | Saved · Removed · Remove |
| Προεπισκόπηση αιτήματος | Preview enquiry |

Use the main theme’s existing v2 frame, enquiry band, persistent saved list, Moodboards and site search in the build. The static stand includes the rendered frame from main, local search within this collection, a temporary selection list and a local enquiry preview. The review notice and preview button only keep the form inert. Production consent and delivery stay with the existing form. Preserve the active product, documented options and inquiry intent when handing off. Only individual items receive a save control. Keep the approved production assets and official credit metadata in the picture store. The WebP files here are reduced design references from the Fantini pilot evidence, never publication masters.

The opening image uses eager loading. The other 2 gallery images load on demand with labelled arrow controls, keyboard movement, touch and an enlarged view. With scripts disabled the opening becomes a sequence of captioned images. In production hide the viewer and other script-only actions until ready. If only one image exists, omit stepping and its counter. For missing media use the theme fallback and retain the selection name.


### Integrated review

The assembled proposal was checked in Chromium at 320, 390, 761, 1051 and 1440 CSS pixels in Greek and English with reduced motion. The opening, language links, gallery, menu, within-page search, selected reference, temporary board and enquiry preview were exercised on desktop and phone layouts. The private HTML review limits external navigation to a destination preview. No form data leaves it.

[Desktop in English](screens/desktop-en.jpg) · [Greek opening](screens/opener-el.jpg) · [Alternative selection](screens/range-en.jpg)

### Owner requirement for Opus · 20 December 2026

Use **Fantini Nostromo** as the reference for future `tap-collection` imports and manual entries. The counts below are regression examples for this snapshot. Derive the range from approved records each time. This is a build and publication requirement. The design draft stays `noindex`.

**Trace both routes in Greek and English.** Apply the `/en` prefix to each English route.

- Start at the home category list and the main menu. Follow `/categories/taps/` to `/collections/fantini-nostromo/`. Test the menu on phone and desktop, including the additional categories when applicable. Return via the breadcrumb. Check all 42 current product destinations and their return links.
- Start at `/brands/`. Find Fantini by name and official logo, follow `/brands/fantini/` and reach the collection. Also provide a direct collection link under the maker in the index, reachable through paginated HTML when needed. The home ribbon and maker links go to the profile. Keep the short bilingual profile, official logo, approved images and all published collections across categories. Use the existing `fantini.svg` after checking its source and contrast.
- Check the collection directory, category filters, footer paths, search by maker and collection, valid model codes and any supported look or installation links. Preserve language and valid selection on navigation. Rebuild affected listings and caches after import, rename or withdrawal. Exclude drafts from public results.

**Answer check in the initial HTML**

- Ποια εξαρτήματα χρειάζονται για την E013B σε Matt British Gold PVD;
- Which parts are needed for E013B in Matt British Gold PVD?
- Distinguish the visible 50 P6 E013B from the 4400M111A concealed body. Verify exact code search. Preserve the two disputed cross-references without counting them in the 40-model finder. Do not infer a category route from the Fantini filter.

**Make this repeatable.** Carry this into the family specification, collection instructions, shared import checks and tests, then the approved lock. Implement changes to locked brand, directory or navigation templates in their own reviewed scope. This proposal changes no shared template.

- **SEO** · Verify the localized title, descriptive summary, one H1, internal links, canonical, reciprocal language links, social image, accurate structured data, robots decision and sitemap membership against rendered WordPress pages.
- **AEO** · Put the direct answer and evidence in visible text or labelled tables. Check key choices without scripts, a PDF or a selected swatch.
- **GEO** · Tie claims to a specific maker, model and source revision. Keep Afoi Deli’s distributor role clear. Reconcile conflicting evidence before exposing it in text, images, search or structured data.
- For every import, re-import and manual change, report results per entity and language. Block affected releases on missing required links, logo, rights, unsupported facts, conflicting metadata or failed publication tests. Preserve editorial overrides and unrelated collections. Verify the approved public URLs after release. Rankings and AI citations are external outcomes.
