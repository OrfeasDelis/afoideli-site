# Poetica kitchens by Scavolini

## 1. Summary

Kitchen collection v2, family `kitchen-collection`. The pilot is `scavolini-poetica` in [Greek](index.html) and [English](en.html). GPT, 20 December 2026. Based on main at `99124b4`.

Orfeas asked “Can you draft me a page each with astra pro subagents for review and then for opus to build them?”

The two island kitchens open side by side. Switch to a straight run, a corner or a U to compare other plans. Each composition keeps its own photograph, doors and worktop. Visitors drawn to a door detail can go back to just the kitchens that use it.

![Desktop, Greek](screens/desktop-el.jpg)

![Phone, Greek](screens/phone-el.jpg)

![Phone, English](screens/phone-en.jpg)

## 2. The visitor

Someone planning a kitchen wants to see how a layout fits a room, what the photograph shows and which materials to discuss with the designer. The main action is **request a showroom appointment for one composition**. Save and Add to board keep that example for comparison. An appointment request needs confirmation from the showroom.

## 3. Sections, in reading order

The collection record is `content/collections/scavolini-poetica.json`. Its nine existing products are `content/products/scavolini-poetica-*.json`. The research fields below refer to `scraping/_research/2026-12-20/scavolini-poetica/source.json`. They need review and mapping into the build. Do not fetch a research file from the public page.

| Section | Visitor question | Content and source | When missing | Phone |
| --- | --- | --- | --- | --- |
| Shared frame and opening | What kitchen is this and who makes it? | Kitchen breadcrumb, Poetica h1, linked maker, Vuesse introduction, counts from distinct products and layouts, jump to #range and manual gallery. Use collection name, brand, category, facts and keyFacts. Research media collection-interior, context-page-68 and collection-portrait show Poetica 2, 5 and 1 respectively. | Drop unsupported facts and missing slides. With one photo omit gallery controls. | Keep the arch, the breakfast bench and the island within the crop. |
| Compositions | Which plan works for me? | Use research layouts and products[].layout. Show Island first with 1 and 6. Linear shows 2, 4 and 4.1. Corner shows 3, 3.1 and 5. U-shaped shows 7. All shows nine. The linked photograph and heading use product slug and name, research cover and media.alt. | Drop empty groups. If there is one group omit the filter. With no script all nine remain linked. Use the theme’s labelled missing-image treatment when a cover is absent. | Two columns become one. Radio labels wrap as needed. A single result has photo and details together on wide screens. |
| Within each composition | Which doors, worktop and handles are shown? | Join product doorIds to doors.id. Show door and worktop names immediately. Native disclosure holds construction, codes, thicknesses, worktop.profiles, recessedGripAndPlinth and additionalComponents. Save, board and appointment bind to this product. | Omit unverified rows, codes and units. Do not infer a complete kitchen size or appliance list. | Short definition lists, one disclosure per scene and a wrapping action row. |
| Doors and materials | Where else is this finish used? | Collection facts and the four web door details explain the 23 mm frame. Filter compositions by the pictured door. Pecan Ash finds 1, 4.1 and 7. Rice Ash finds 2, 3, 4.1, 5 and 6. Iron Grey Ash finds 4 and 5. Ribbed glass finds 2 and 5. | Keep only supplied details. Hide a filter with no matching composition or without script. | Four images become two across. Choosing one moves focus back to its active filter, above the results. |
| Door and cabinet finishes | What else does the maker list? | Group the 155 collection colours entries by group, retaining name and note. They cover 15 door types and one structure group. Keep this reference separate from the combinations in the photographs. | No code beside an uncoded name. Omit empty groups. | Native disclosures, names and codes aligned on one row where space permits. |
| Example cabinet dimensions | How tall and deep are the units? | Research moduleExamples.examples, six selected rows from printed pages 122, 124 and 126. Height and depth are side panel dimensions. Base height is separate. Width options belong to their row only. | A dash means no base height was given for this example. Omit the disclosure without verified rows. | Scroll only the labelled table region. Keep the cabinet name pinned. |
| Catalogue and colour chart | Can I request the documents? | Use both collection downloads with status request and their supplied languages. Send each document identity through an information enquiry. | Omit a missing document. Never turn a source URL into a public download. | Actions stack with language information. |
| Shared enquiry and footer | How can I discuss this kitchen? | Keep the shared review flow, collection enquiry.types info and showroom, and both showroom contacts. Pass the chosen product or requested file when appropriate. | Without a selected product the request concerns the collection. Keep the contact route available. | Reuse the compact shared flow and footer. |

### Build notes for Opus

- Keep the existing nine product IDs, including the hyphenated slugs for 3.1 and 4.1. Use real product routes in both languages. Render the facts and links before enhancing them. Use native radio arrows and a polite result count. The door control temporarily adds the selected door to the radio group. A layout choice clears it. No combined selection is implied.
- Match solid and glazed doors by separate IDs. For the glass detail take the union of `rice-glass` and `pecan-glass`. Count a room once. Never infer a door match from a breakfast bench, cabinet, drawer or worktop. A room image changes only when the room changes.
- In Poetica 2, Breccia Medicea profile 6G60 is 20 mm thick. Profile 6I60 is 650 mm deep with an integrated sink and 220 mm overall assembly height. Its sheet thickness is unspecified. In Poetica 4 leave Diamond Cream uncoded. In 5 preserve both Rice Ash constructions. In 6 keep Steel Stopsol SCAV 378_V on plain polished glass.
- Use the existing saved list and Moodboards integration with product ID and the selected cover. The appointment intent is `showroom`. Pass the composition ID, its component IDs and the language to the shared flow. Route file requests through `info` with the collection and file identity. Keep the site's established validation and submission behaviour in production. Review controls do not submit an enquiry.
- Retain the source asset IDs and focal points. The opening uses the supplier’s arched room to leave the full island shot for comparison. The first, second and third photos correspond to printed pages 26–27, 68 and 7. Page 68 is context for Poetica 5 only. All illustrations are supplier web photos. No catalogue extracts or generated swatches. The SCAV 996 web swatch is Pecan Oak. It cannot represent Pecan Ash SCAV 1029.

## 4. Search and answers

The main content outline is the same in both languages. All listed headings are visible when their parent result is shown.

| Level | Greek | English |
| --- | --- | --- |
| h1 | Poetica | Poetica |
| h2 | Συνθέσεις | Compositions |
| h3 | Poetica 1, 6, 2, 4, 4.1, 3, 3.1, 5, 7 | Same nine product names in layout order |
| h2 | Πόρτες και υλικά | Doors and materials |
| h3 | Pecan Ash, Rice Ash, Iron Grey Ash, Ριγέ σατινέ γυαλί | Pecan Ash, Rice Ash, Iron Grey Ash, Satin ribbed glass |
| h2 | Να το δούμε μαζί; | Shall we look together? |

| Question | Answer on the page | Evidence | In initial HTML? | If absent |
| --- | --- | --- | --- | --- |
| Who makes and designs it? | Opening | brand, category, name and keyFacts | Yes | Retain verified identity, omit an unknown designer. |
| Which layouts are pictured? | Composition headings and layout labels | products.layout and product.type | Yes | Keep the named products without grouping. |
| What material and profile will I see? | Composition facts and disclosure | doorIds, doors, worktop, recessedGripAndPlinth, additionalComponents | Yes | Leave a missing fact out. |
| What other kitchens use this door? | Door detail and matching room lists | doorIds and doors.kind | Yes for each association. The filter needs script. | Keep the pictures and names without a filter. |
| What other finishes are documented? | Finish index | colours.group, name, note | Yes | Keep only documented entries. |
| What are the cabinet dimensions? | Cabinet table | moduleExamples.examples | Yes | Leave a missing value unspecified. |
| Will the kitchen fit, and are appliances included? | The dimension note limits the scope. Request an appointment for project advice. | review.limits and product.unknown | No complete dimensions or inclusion claims | Do not estimate them from photos. |
| Can I ask for a chart, catalogue or appointment? | Documents, composition actions and enquiry | downloads, enquiry.types | Yes for actions and languages | Keep available actions only. |

Use the gallery alternative text to identify the view and room feature. A composition alternative describes the layout and visible fronts or bench. A detail alternative identifies its frame or glass. Suppress duplicate announcements for decorative thumbnails.

Keep `/collections/scavolini-poetica/` and `/en/collections/scavolini-poetica/` as paired preferred routes, each canonical in its own language. Preserve stable product links. Filters stay local to the collection. Build the description and collection identity from visible verified copy. Keep the review pages outside discovery. Check canonical and alternate links, metadata, structured data and sitemap membership after integration.

## 5. What changed from the page as it stands, and why

The pack introduces a sequence of nine compositions and a paragraph listing door types. The proposal brings the room comparison forward, adds the matching specifications and gives each door photo a way back to actual kitchens. Names and codes are grouped by door construction in native disclosures. The catalogue and chart actions say that the files must be requested.

| Greek label | English label |
| --- | --- |
| 9 συνθέσεις · 4 διατάξεις | 9 compositions · 4 layouts |
| Δείτε τις συνθέσεις | Explore compositions |
| Συνθέσεις · Συνθέσεις ανά διάταξη ή πόρτα | Compositions · Compositions by layout or door |
| Με νησίδα · Γραμμική · Γωνιακή · Σε σχήμα Π · Όλες | Island · Linear · Corner · U-shaped · All |
| σύνθεση · συνθέσεις | composition · compositions |
| Πόρτες · Πάγκος · Υλικά και προφίλ | Doors · Worktop · Materials and profiles |
| Προφίλ · Πάχος · Βάθος · Συνολικό ύψος με ενσωματωμένο νεροχύτη | Profile · Thickness · Depth · Overall height with integrated sink |
| Χωνευτή λαβή και πλίνθος · Σκελετός · Συρτάρια και καλάθια | Recessed grip and plinth · Carcass · Drawers and baskets |
| Οβάλ πάγκος πρωινού · Στρογγυλός πάγκος πρωινού | Oval breakfast bench · Round breakfast bench |
| Ζητήστε ραντεβού · Ραντεβού στην έκθεση | Request an appointment · Showroom appointment |
| Στο moodboard · + Αποθήκευση | Add to board · + Save |
| Πόρτες και υλικά · Ριγέ σατινέ γυαλί · Δείτε τις συνθέσεις (n) | Doors and materials · Satin ribbed glass · See compositions (n) |
| Φινιρίσματα πόρτας και σκελετού | Door and cabinet finishes |
| Ενδεικτικές διαστάσεις μονάδων · Όλες οι διαστάσεις σε mm | Example cabinet dimensions · All measurements in mm |
| Μονάδα · Ύψος · Βάθος · Πλάτη · Βάση | Cabinet · Height · Depth · Widths · Base |
| Κρεμαστό Air Box · Στήλη Air Box · Στήλη φούρνου · Χαμηλή στήλη φούρνου | Air Box wall · Air Box tall · Oven tower · Low oven tower |
| Ζητήστε τον κατάλογο · Ζητήστε το χρωματολόγιο | Request the catalogue · Request the colour chart |
| Να το δούμε μαζί; | Shall we look together? |

## 6. Needs a field

| Field or mapping | Source and owner |
| --- | --- |
| Layout, linked doors, dimensions in mm, multiple profiles, component roles and supplier page references per scene | Scavolini’s 2026 research edition. Opus should map the reviewed data to the existing products. Do not transfer PDF page references to the older POETICA_UA edition. |
| Cabinet examples with side, width and base semantics | Scavolini diagram rows as collected. Afoi Deli should approve the localized row labels. |
| Focal crops, bilingual captions and door detail associations | Existing web images, source media and supplier highlights. Afoi Deli should approve the editorial text and confirm the publication scope for any additional asset. |
| Project measurements, compatible combinations, included appliances, support colours and ordering codes | Only the maker or showroom can confirm these. No inferred values are displayed. |

The full generated chart repeats memberships. Keep chart-only entries outside the finish index pending reconciliation. The reference index uses existing collection entries. There are no fictional examples.

## 7. Rules this changes

There is no kitchen collection lock or family page specification on main. The design keeps the two-across kitchen rule for comparisons. It proposes a layout-first alternative to the generic initial eight and Show all pattern. Island opens with two rooms, and All exposes all nine. A lone match uses the full row. The 4:3 door detail crops show construction. No shared component change is requested.

## 8. Questions for the owner

- Is the two-island comparison the right opening, or would you prefer All as the starting view?
- Are the cabinet examples, the Greek terminology and the catalogue index ready for sign-off? Can Afoi Deli confirm reuse of the additional web detail photographs before publication?

## 9. Not checked

The standalone range and material sections were exercised in Chromium in Greek and English at 320, 390, 430, 761, 1040, 1051 and 1440 px. Checks covered radio keys, four door filters, result counts, no-script access to the nine products, disclosures and page width. Real device and screen-reader testing, production navigation, asset permissions, document fulfilment, saved-list persistence and appointment delivery remain open.

### Common opening and review controls

| Ελληνικά | English |
| --- | --- |
| Δείτε τις συνθέσεις | Explore compositions |
| 9 συνθέσεις · 4 διατάξεις | 9 compositions · 4 layouts |
| Μεγέθυνση · Προηγούμενη φωτογραφία · Επόμενη φωτογραφία | Enlarge · Previous image · Next image |
| Να το δούμε μαζί; | Shall we look together? |
| Λίστα επιλογών · Ρωτήστε για τις επιλογές | Saved products · Ask about selections |
| Αποθηκεύτηκε · Αφαιρέθηκε · Αφαίρεση | Saved · Removed · Remove |
| Προεπισκόπηση αιτήματος | Preview enquiry |

Use the main theme’s existing v2 frame, enquiry band, persistent saved list, Moodboards and site search in the build. The static stand includes the rendered frame from main, local search within this collection, a temporary selection list and a local enquiry preview. The review notice and preview button only keep the form inert. Production consent and delivery stay with the existing form. Preserve the active product, documented options and inquiry intent when handing off. Only individual items receive a save control. Keep the approved production assets and official credit metadata in the picture store. The WebP files here are reduced design references from the Scavolini pilot evidence, never publication masters.

The opening image uses eager loading. The other 2 gallery images load on demand with labelled arrow controls, keyboard movement, touch and an enlarged view. With scripts disabled the opening becomes a sequence of captioned images. In production hide the viewer and other script-only actions until ready. If only one image exists, omit stepping and its counter. For missing media use the theme fallback and retain the selection name.


### Integrated review

The assembled proposal was checked in Chromium at 320, 390, 761, 1051 and 1440 CSS pixels in Greek and English with reduced motion. The opening, language links, gallery, menu, within-page search, selected reference, temporary board and enquiry preview were exercised on desktop and phone layouts. The private HTML review limits external navigation to a destination preview. No form data leaves it.

[Desktop in English](screens/desktop-en.jpg) · [Greek opening](screens/opener-el.jpg) · [Alternative selection](screens/range-en.jpg)

### Owner requirement for Opus · 20 December 2026

Use **Scavolini Poetica** as the reference for future `kitchen-collection` imports and manual entries. The counts below are regression examples for this snapshot. Derive the range from approved records each time. This is a build and publication requirement. The design draft stays `noindex`.

**Trace both routes in Greek and English.** Apply the `/en` prefix to each English route.

- Start at the home category list and the main menu. Follow `/categories/kitchens/` to `/collections/scavolini-poetica/`. Test the menu on phone and desktop, including the additional categories when applicable. Return via the breadcrumb. Check all 9 current product destinations and their return links.
- Start at `/brands/`. Find Scavolini by name and official logo, follow `/brands/scavolini/` and reach the collection. Also provide a direct collection link under the maker in the index, reachable through paginated HTML when needed. The home ribbon and maker links go to the profile. Keep the short bilingual profile, official logo, approved images and all published collections across categories. Use the existing `scavolini.svg` after checking its source and contrast. Respect `logo.onInk=false`.
- Check the collection directory, category filters, footer paths, search by maker and collection, valid model codes and any supported look or installation links. Preserve language and valid selection on navigation. Rebuild affected listings and caches after import, rename or withdrawal. Exclude drafts from public results.

**Answer check in the initial HTML**

- Ποιες συνθέσεις Poetica έχουν νησίδα;
- Which Poetica compositions have an island?
- Link Poetica 1 and 6. Keep the nine compositions distinct across four layouts. Show the doors and worktop of the specific scene. Keep catalogue-only finishes out of configuration claims.

**Make this repeatable.** Carry this into the family specification, collection instructions, shared import checks and tests, then the approved lock. Implement changes to locked brand, directory or navigation templates in their own reviewed scope. This proposal changes no shared template.

- **SEO** · Verify the localized title, descriptive summary, one H1, internal links, canonical, reciprocal language links, social image, accurate structured data, robots decision and sitemap membership against rendered WordPress pages.
- **AEO** · Put the direct answer and evidence in visible text or labelled tables. Check key choices without scripts, a PDF or a selected swatch.
- **GEO** · Tie claims to a specific maker, model and source revision. Keep Afoi Deli’s distributor role clear. Reconcile conflicting evidence before exposing it in text, images, search or structured data.
- For every import, re-import and manual change, report results per entity and language. Block affected releases on missing required links, logo, rights, unsupported facts, conflicting metadata or failed publication tests. Preserve editorial overrides and unrelated collections. Verify the approved public URLs after release. Rankings and AI citations are external outcomes.
