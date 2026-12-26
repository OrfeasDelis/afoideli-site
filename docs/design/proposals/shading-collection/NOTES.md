# Sunbreaks → Collection → Model and finish

## 1. Summary

GPT in Codex · 26 December 2026 · `shading-collection` v2 · revision of [PR #154](https://github.com/OrfeasDelis/afoideli-site/pull/154)

> Make it look like tiles. Various collections of mutina, ferres and wow, where u click inside and browse models and variations. After u click sunbreaks, show collection cards like tiles, skip the categorization by supplier

> Use existing catalogue photos only and mark missing images

Open [Σκίαστρα](shading.html) or [Sunbreaks](shading-en.html). With `npm run preview`, start at [the Greek grid](http://localhost:3205/proposals/shading-collection/shading.html) or [the English grid](http://localhost:3205/proposals/shading-collection/shading-en.html). The PR's WordPress link shows the current theme. These screens show the proposed change.

![Greek Sunbreaks grid on desktop](screens/desktop-el.jpg)

| Phone, Greek | Phone, English |
| --- | --- |
| ![Phone, Greek](screens/phone-el.jpg) | ![Phone, English](screens/phone-en.jpg) |

| Emisferi, three finishes | Icon, UPN INOUT in Cotto | Medes, shared catalogue image |
| --- | --- | --- |
| ![Emisferi](screens/emisferi-el.jpg) | ![Icon](screens/icon-en.jpg) | ![Medes](screens/medes-en.jpg) |

![Icon model picker and settings on desktop](screens/icon-el.jpg)

![The narrower Reef in English](screens/reef-en.jpg)

## 2. The visitor

An architect compares openings and profiles, chooses a collection and checks a specific piece. **The main action on Sunbreaks is opening a collection.** From there the visitor chooses a model where relevant, then a finish. The exact choice follows through to a sample enquiry, saved list, product or moodboard where a product record exists.

## 3. Sections, in reading order

| Section | Visitor question | Content and source | When missing | Phone |
| --- | --- | --- | --- | --- |
| Title and collection grid | What screens are available? | Category label, then mixed collection cards in the layout of Tiles. Name, brand and media.card from the records below. The entire photograph and name open one collection. | Keep the collection and a dotted Image pending frame for a missing photo. Skip withdrawn records. | Two 4∶5 cards per row through 1050 px, three from 1051. No opening banner or maker step. |
| Filters and view | Can I compare pieces directly? | Settings shows the collection image. Models shows a representative module for the same collection. Colour and dimensions combine against the same variant. An active filter changes the card destination to the first match. | No guessed image for a missing piece. Clear all remains available at zero results. | Tools below the heading. Filters expand in place. |
| Breadcrumb and identity | Which collection am I viewing? | Home → Sunbreaks → collection. H1 from collection.name, quiet maker signature and designer if documented. | Omit an unsupported profile link or designer. | Show Sunbreaks and the current collection. |
| Main picture | What shape is it? | Multi-model pages start on the isolated product. Settings opens documented scenes. Emisferi retains its Colours and Settings switch. Arrows, swipes and enlargement are available with pictures. | Medes keeps the group photo with its limitation stated. Bloc and Volta have a compact dotted frame. Suppress unavailable photo controls. | Full width, with space around the module and controls above the lower edge. |
| Models and finishes | Which version fits? | Named model buttons for two profiles or depths. Named finishes from product.finishes. Use each finish's own image index in product.gallery. Update the picture, selected name, code, dimensions and product link as one selection. | Skip the model switch if there is only one. Show names without invented swatch colours. Invalid links fall back visibly. | Model thumbnails fit one row. Text finishes wrap. |
| Dimensions and technical details | How large is this piece? What can I request? | Product formats or key facts. The active size stays visible. Closed disclosures show material, dimensions and, where available, tests and request-only documents from collection.technical and downloads. | Omit unsupported details. No CAD, anchoring limits or quantified solar performance. | Values pair with short labels. |
| Actions | Can I keep or ask for my selection? | Use a validated product and finish, plus the printed code when available. Documents open information requests. The preview holds a tab-local list and board and preserves existing enquiry text. | Without a registered product offer only an information enquiry. Gate all real requests on publication. | Sample and save share one row. Secondary links follow. |
| Settings and about | How does the pattern work at scale? | Captioned collection photographs and a short paragraph. A viewer can browse without changing the selection. Emisferi keeps the two orientation studies. | Skip unmatched scenes and empty sections. Do not assign a generic installation to a different finish. | Swipe gallery and stacked study. |
| Enquiry and footer | How can I follow up? | Shared bilingual contact band on details and the existing showrooms and footer. | Keep general contact. | Shared stacked layout. |

### Records and selection examples

| Collection | Evidence and options | Photographs |
| --- | --- | --- |
| [Emisferi](index.html) · [EN](en.html) · Mutina | [Collection](../../../../content/collections/mutina-emisferi.json), [element](../../../../content/products/mutina-emisferi-element.json), [reference](../../../../scraping/_research/2026-12-20/mutina-emisferi/source.json). One 33 × 33 × 10 cm element in Beige, Light Blue or Brown. No printed code. | Existing proposal photos. Beige wall, Light Blue counter in front of Beige, Brown four-piece arrangement. Preserve the source credits. |
| [Icon](icon.html) · [EN](icon-en.html) · WOW Design | [Collection](../../../../content/collections/wow-design-icon.json), [IPN INOUT](../../../../content/products/wow-design-icon-ipn-inout.json) 10 × 20 × 10 cm, Sand 132080 and Cotto 133254. [UPN INOUT](../../../../content/products/wow-design-icon-upn-inout.json) 6 × 20 × 10 cm, Sand 132081 and Cotto 133255. | Both settings show both profiles in Cotto. Keep that caption when browsing from Sand. |
| [Medes](medes.html) · [EN](medes-en.html) · Ceràmica Ferrés | [Maker reference and linked technical sheet](https://ceramicaferres.com/en/products/medes/). QB Arquitectos. One 12 × 24 × 7 cm model in Rojo 15 or Arena 14. Preview example. | Existing [category photograph](../../../../web/wp-content/themes/afoideli/assets/img/categories/shading-medes.jpg). Individual finish pictures pending. |
| [Reef](reef.html) · [EN](reef-en.html) · WOW Design | [Collection](../../../../content/collections/wow-design-reef.json), [Reef](../../../../content/products/wow-design-reef-reef.json) 11.2 × 11.2 × 11.2 cm, Sand 136497. [Reef Narrow](../../../../content/products/wow-design-reef-reef-narrow.json) 11.2 × 11.2 × 4.5 cm, Sand 136498. | The two room captions identify Reef Sand. The third photograph shows arrangements. The two products have distinct photos and different editions of the printed absorption standard. |
| [Bloc](bloc.html) · [EN](bloc-en.html) · Mutina | [Maker reference](https://www.mutina.it/en/3d-elements/bloc-by-ronan-erwan-bouroullec). Ronan & Erwan Bouroullec. One 13 × 13 × 10 cm brick. Natural plus Pearl, Blue, Red and Grey in Matt and Glossy. Preview example. | Collection and finish images pending. |
| [Volta](volta.html) · [EN](volta-en.html) · Ceràmica Ferrés | [Maker reference and linked technical sheet](https://ceramicaferres.com/en/products/volta/). Twobo Arquitectura. One 12 × 24 × 7 cm model in Arena 14 or Rojo 15. Preview example. | Collection and finish images pending. |

The WOW files in photos are unchanged copies from the site's existing picture store. No external maker images were added. The external references above support the written examples only. The three examples awaiting product records carry ΔΕΙΓΜΑ / SAMPLE on their options. Their review filenames and keys do not create catalogue identities.

### Production handover

- Route home, menu including Additional categories, search and footer directly to `/categories/shading/` and `/en/categories/shading/`. Every card targets the existing localized `/collections/<slug>/` when available. Remove the intermediate Mutina listing from the earlier proposal. Keep full brand profiles accessible as secondary links.
- Include Icon and Reef by an explicit additional category relationship. Preserve their existing Tiles membership, product IDs, saved entries and canonical URLs. Use one identity per product and finish. Keep unrelated tiles out of Sunbreaks. Derive counts from approved records in each language.
- Check all three makers through the brand index and home ribbon where published. Keep Mutina's tiles and screens together on its profile. Preserve official logos, bilingual introductions, direct collection links, pagination and return paths. Invalidate affected category, directory, search and brand caches after imports or withdrawals.
- Exercise the combined filter for Cotto and 6 × 20 × 10 cm. It must open Icon on UPN INOUT 133255. The review uses model, col and mode parameters. Preserve model and finish on reload, language switch and saved links. Bind existing product routes with the validated finish. Preserve browser Back and the active grid view.
- Use the live search, product sheet, saved list, Moodboards and enquiry service at build time. The review uses a local search, a small product dialog and draft previews. No requests are transmitted.

## 4. Search and answers

Category heading order is H1 Σκίαστρα / Sunbreaks, H2 Συλλογές / Collections (visually hidden), then H3 Emisferi, Icon, Medes, Reef, Bloc and Volta. Each detail has a single H1 for its name, H2 Επιλογές / Options (visually hidden), H2 Χώροι / Settings when available, H2 Η συλλογή / The collection, followed by the shared enquiry H2 Να το δούμε μαζί; / Shall we look together? and its visually hidden form heading.

| Question | Where answered | Evidence | In initial HTML? | Fallback |
| --- | --- | --- | --- | --- |
| Which collections can I browse? | Grid | Category membership and brand | Yes | Retain named links if a photo is missing |
| Which shapes and shades exist? | Models, finish names and variant list | Product name, finishes and gallery, or labelled preview references | Yes | Text choices and pending media |
| What size and article do I need? | Options and dimensions | Product formats, codes and key facts | Yes, each documented combination before enhancement | No guessed code |
| What does it look like in a room? | Main view and figures | Collection media and confirmed associations | Yes | Omit unsupported settings |
| Which tests and documents are available? | Native disclosures | Technical rows and downloads | Yes | Omit unsupported rows |
| Can I keep a finish or ask about it? | Product and contact links | Product ID, finish and enquiry types | Yes for links and names. Saving and prefilling use script. | General information for examples |
| How much sunlight does it block and what are the mounting limits? | No claim | No confirmed basis | Absent | Ask the maker for project evidence |

Alt text identifies the installation and the visible finish, or the actual model and finish on an isolated photo. Describe the Medes group as a group. Orientation studies describe how pieces meet. Repeated thumbnails next to the same words use empty alternatives. Preserve original image credits and reserve image dimensions. Load the first card first and defer later pictures.

Drafts remain outside the index. On each import, re-import and manual change verify localized metadata, canonical collection URLs, reciprocal language links, sitemap and robots decisions, structured data and social images against the rendered facts. Preserve source revisions and Afoi Deli's distributor role. Keep query states out of the sitemap. Check results per language and entity, hold affected releases for broken links, unresolved rights or unsupported facts, and verify public URLs after release.

## 5. What changed from the page as it stands, and why

The opening slide, supplier cards and maker listing have been removed. The first screen gives equal space to collections from different makers. The model comes before its finish wherever shape or depth varies. Model and size filters lead directly to matching options. Collections have no save control.

| Greek | English |
| --- | --- |
| Σκίαστρα · Συλλογές | Sunbreaks · Collections |
| Φίλτρα · Χρώμα · Διαστάσεις | Filters · Colour · Dimensions |
| Εφαρμογή · Καθαρισμός | Apply · Clear all |
| Χώροι · Μοντέλα · Μοντέλο | Settings · Models · Model |
| Μοντέλα και αποχρώσεις · Κωδ. | Models and finishes · Code |
| Εικόνα σε αναμονή | Image pending |
| Ομαδική φωτογραφία · Εικόνα απόχρωσης σε αναμονή | Group photo · Finish image pending |
| ΔΕΙΓΜΑ · Ρωτήστε για την απόχρωση | SAMPLE · Ask about this finish |
| Συνθέσεις Reef | Reef arrangements |
| Τεχνικά στοιχεία και έγγραφα · Αίτημα | Technical details and documents · Request |
| Ζητήστε δείγμα · Αποθήκευση στη λίστα | Request a sample · Save to list |
| Προσθήκη σε moodboard · Το προϊόν | Add to moodboard · View product |

## 6. Needs a field

- Afoi Deli needs an approved secondary listing relationship for Icon and Reef. The model, finish and code data already exist. Read each model's gallery since the generic colour swatches can be shared.
- Medes, Volta and Bloc need verified bilingual entries, product identities, approval for inclusion and catalogue media before publication. Ferrés also needs an approved brand record, profile and logo. The existing group photo establishes no individual finish binding.
- Retain the previous Emisferi handover. Beige already has a setting association. Connect the existing Light Blue and Brown evidence to finishSettings after media review. Check credit spelling and the Greek copy. Do not infer missing mounting data or add CAD under D-194.

## 7. Rules this changes

The owner's revision supersedes the earlier maker-first proposal for Sunbreaks. **v2 (D-131)** uses the current frame. The catalogue category lock (D-216) needs the direct mixed collection grid for this category. The Tiles reference (D-221) supplies card proportions and density. Here the grid starts immediately, with no opening deck or look list. The second view shows complete models. The shared collection template (D-216 and D-221) needs selection by model and finish for screens. Parquet and Natural Materials keep their own journeys. No shared lock, theme, catalogue, import script or publication rule changes here.

## 8. Questions for the owner

None required for design review.

## 9. Not checked

Chromium covered Greek and English at 320, 390, 760, 761, 1051 and 1440 px, all 72 card visits, model and finish combinations, captions, enlargement, keyboard, history, saved state, language switching, boards and draft enquiries. The 390 px check with scripts off covered all six routes and disclosures in both languages. Additional tests covered filter combinations, exact code search and an offline touch walkthrough.

Physical devices, Safari, Firefox, assistive technology, live WordPress routing, sending requests, new records, image ingestion and search indexing remain unverified. These are design files only.
