# Euval Matheria

## 1. Summary

GPT in Codex, 20 December 2026. A v2 proposal for `natural-material-collection`, following the pilot `euval-matheria` at `/collections/euval-matheria/` and `/en/collections/euval-matheria/`. Baseline on main at `99124b4`. The owner asked “Can you draft me a page each with astra pro subagents for review and then for opus to build them?”

The collection has nine named terrazzo mixes. Choose one, then try **Compare two mixes** to keep it beside a second choice. The close-ups, photographs of whole slabs, test results and sheet requests all follow that pair. KOREN opens first, matching the first gallery photograph. This is a review proposal. The records and the bilingual editorial copy await approval.

![Desktop, Greek](screens/desktop-el.jpg)

![Phone, Greek](screens/phone-el.jpg)

![Phone, English](screens/phone-en.jpg)

## 2. The visitor

A visitor choosing terrazzo for a floor needs to see how individual marble fragments read across an entire slab, compare a second mix and check the maker’s test sheet. The primary action is **Request a sample** for the mix they prefer. A designer can also add its close-up to a Moodboard or ask for the corresponding PDF.

## 3. Sections, in reading order

The collection record is `content/collections/euval-matheria.json` and the maker record is `content/brands/euval.json`. The evidence referred to as “research” below is `scraping/_research/2026-12-20/euval-matheria/source.json`. It supplies draft copy and verified image and document associations for review. Opus should import approved associations before rendering from catalogue records. Keep research files outside the public runtime.

| Section | Visitor’s question | Content and source | Missing evidence | Phone |
| --- | --- | --- | --- | --- |
| Shared frame and opening | What is this and who makes it? | Breadcrumb from `category` and `sub`, linked maker from `brand`, H1 from `name`, two sentences from `intro` and the maker’s `summary`, mix count from `colours[]` and floor use from `applications`. The text link leads to `#range`. Gallery order is KOREN, NUREK and TAKAI from research `mixes[].media` with role `still-life`. KOREN also matches `media.card`. | Omit unsupported facts and gallery frames. Fall back to the approved card, then the title. Hide gallery controls for one image. | Keep identity and range link near the lead image. Centre the photographed sample in the narrower crop. |
| Terrazzo mixes | Which mixes can I compare? | Three rows of three square samples from `colours[].swatch`, each labelled with `name` and `note`. The large detail uses the same material image. The description comes from research `mixes[].copy`. Sample and Moodboard actions belong to each figure. | Retain a name and code with the theme’s pending image if a sample fails. Omit its board action and any missing copy. Use the first documented mix if the default is absent. With one mix omit comparison. | Three columns above the detail. Two narrow details stand together during comparison, each with its own actions. Allow wrapping. |
| Slabs and technical data | How does the pattern change at slab scale and what did Euval measure? | Show the matching research `mixes[].media` with role `full-slab`, uncropped at 3:2. The caption carries the code, name and a sheet request. In a real table, `technical.columns` and `technical.rows[].label`, `norm` and `values` supply six properties, units, results and requirements. The slip note follows research `technicalScope.caveat`. | Keep an available sheet request without the photo. Never substitute another slab. Use a dash for an unstated requirement. Omit a wholly empty property. Keep the table even when there is no document. | Photograph above the table, or two side by side. The labelled table region scrolls when necessary with the property column pinned. |
| Euval documents | Which broader documents are available? | Native disclosure containing the two remaining PDF requests in `downloads[]`. The 2025 catalogue covers the six 82.xx mixes, as recorded in `unknown[]`. | Remove unavailable actions and any note for an absent document. Omit the disclosure when empty. | Stack the actions as needed. |
| Shared enquiry and footer | How can I discuss this choice? | Use the shared request band and showroom directory. Mix actions use `enquiry.types` for samples and information. File requests identify the relevant `downloads[].label`. The footer keeps shared navigation, contacts and language links. | Keep a general enquiry available if a specific mix or sheet is missing. Remove stale context. | Use the compact shared choices and reveal fields on selection. Preserve entered text when a showroom changes. |

### Build behaviour for Opus

- Resolve choices by `colours[].id` against research `mixes[].id`. Match the printed code and name to the technical column and sheet. Column zero contains the required value. Treat codes as strings, preserving the trailing zero in 83.10. Never use these mix codes as product or article IDs.
- The initial selection is 83.10 KOREN. The enhanced palette is one radio group. Arrow keys move by column or row, Home and End reach the extremes, and Space or Enter selects. Keep focus on the control. Use a visible outline and underline for the current choice, a double rule for the retained choice and a polite announcement of both names.
- Comparison holds the current mix on the left and opens the next documented mix on the right, wrapping at the end. Choosing the left mix swaps sides. Any other choice replaces the right mix. Returning to one mix keeps the right choice. Both pairs of actions stay with their own figures even after swaps.
- With scripts off, the nine anchors lead to nine rendered details. All slabs, the entire results table and the document disclosure remain readable. Use the shared server enquiry fallback for production. The proposal only demonstrates the request flow.
- Resolve a Moodboard layer as the existing visual choice, for example `euval-matheria|c:koren`, with the swatch and `exact: false`. Use the index label on the board. No list Save, quote item or product link belongs to this selection. For a sample or document, pass the collection URL, language, mix and specific request to the shared flow. Keep the mix as request context, outside the list of products. Never send a comparison partner by implication.

## 4. Search and answers

### Heading outline

- H1 Matheria
  - H2 Αποχρώσεις terrazzo / Terrazzo mixes
    - H3 82.10 SIVAK, 82.20 NAZAN, 82.30 MEDAS, 82.40 KODRA, 82.50 ARGOR, 82.60 MAVEL, 83.00 NUREK, 83.10 KOREN and 83.20 TAKAI. Only the active one or two remain visible with script.
  - H2 Πλάκες και τεχνικά στοιχεία / Slabs and technical data
  - H2 Να το δούμε μαζί; / Shall we look together?
    - The shared form repeats its title as a visually hidden H2.

| Visitor question | Where answered | Source field | Present before script? | If absent |
| --- | --- | --- | --- | --- |
| What is Matheria made of and where is it used? | Lead and facts | `intro`, maker `summary`, `applications` | Yes | State only documented composition and uses. |
| Which colour matches my reference? | Palette and details | `colours[].name`, `note`, `swatch`, research `mixes[].copy` | Yes | Keep the supported identifiers. |
| Can I see the entire slab? | Slab captions and images | Research `mixes[].media` by role | Yes | Omit the unsupported view. |
| How do absorption, abrasion, bending, fire, slip and density compare? | Values and requirements table | `technical.columns` and `technical.rows`, checked against each mix sheet | Yes, all 54 results | Drop unverified figures. Preserve labels and units for the rest. |
| Can I specify a particular finish, slip rating, size or thickness? | Slip note and enquiry | `unknown[]`, research `technicalScope` and `materialReferenceOnly` | Only the caution is supported | Ask for confirmation. No finish mapping, sizes, thicknesses or compressive strength can be assigned to these mixes. |
| Can I request the right sheet or sample? | Individual actions and shared enquiry | `downloads[]`, research `mixes[].document`, `enquiry.types` | Yes, named controls | Offer an information request. |
| Can I put two choices on a board? | Action under each close-up | `colours[].id` and `swatch` | Buttons in HTML, board editing needs script | Omit a choice without a valid image. |

**Image alternatives.** Identify the exact mix and surrounding materials in each still life. Give the small labelled swatch an empty alternative. Describe the colour of the ground, characteristic fragments and mix identity in the larger detail. For a whole slab, identify the mix and the factory setting. Do not infer dimensions from the photograph.

**Search and publication.** Proposed for build, pending verification. Link to the corresponding maker and category in each language. Keep one canonical collection route per language with reciprocal alternates. A fragment such as `#mt-koren` can open a choice. Preserve its ID when switching languages or following an enquiry back. Comparisons are local state. Keep them out of the sitemap. Use reviewed collection and maker text for localized metadata and the KOREN card for sharing. A single site metadata owner should describe the collection and breadcrumb, with no offers, ratings or invented product entities. Keep the review pages out of public discovery.

**Loading and tests.** Apply the `collection` budget. The initial HTML for this pilot holds nine names and codes, nine detail descriptions, six rows, eleven requestable documents and the links. Prioritize only the lead still life. Use responsive image candidates for thumbnails, details and whole slabs. Defer offscreen images and request no PDF on load. Refresh on changes to the collection, maker, taxonomy, translations, linked assets or board index. Test one mix, missing images, reordered columns, missing sheets, a language switch, keyboard operation and the full nine-mix pilot in the eventual PHP and browser suites.

## 5. What changed from the page as it stands, and why

The packed page opens on the name and separates the sample grid, eleven PDF requests and wide results matrix. The new opening shows how the material combines with other surfaces. The palette and magnified sample stay together. The same choice drives the full slab, table columns and requested document. This removes the need to match a code across three lists. The two general documents stay separate from the nine sheets.

| Greek wording for review | English wording for review |
| --- | --- |
| 9 αποχρώσεις · Δάπεδα | 9 mixes · Floors |
| Δείτε τις αποχρώσεις | Explore the mixes |
| Αποχρώσεις terrazzo | Terrazzo mixes |
| Σύγκριση δύο αποχρώσεων | Compare two mixes |
| Μία απόχρωση | Show one mix |
| Επιλέξτε απόχρωση για τη δεξιά πλευρά. Επιλέξτε ξανά την αριστερή για να αλλάξουν θέση. | Choose a mix for the right side. Select the left mix again to swap sides. |
| Ζητήστε δείγμα · Δείγμα | Request a sample · Sample |
| Στο moodboard | Add to board |
| Πλάκες και τεχνικά στοιχεία | Slabs and technical data |
| Ζητήστε το τεχνικό φυλλάδιο (PDF) | Request data sheet (PDF) |
| Μετρήσεις της Euval ανά απόχρωση | Euval test results by mix |
| Ιδιότητα · Απαίτηση | Property · Requirement |
| Αντοχή σε κάμψη · Αντοχή σε τριβή · Υδαταπορρόφηση | Flexion resistance · Abrasion resistance · Water absorption |
| Αντιολισθητικότητα · Αντίδραση στη φωτιά · Πυκνότητα | Slip classes · Reaction to fire · Density |
| Έντυπα της Euval | Euval documents |
| Ζητήστε τις προδιαγραφές terrazzo (PDF) | Request the terrazzo specification (PDF) |
| Ζητήστε τον κατάλογο 2025 (PDF) | Request the 2025 catalogue (PDF) |

The two languages use their own decimal separators for results. The supplier’s printed mix codes remain unchanged. The table puts each unit beside its property and keeps the class A1fl. “Density” follows the sheet’s kg/m³ quantity. Approve these editorial labels and the localized descriptions before publication.

## 6. Needs a field

| Field or association for the build | Authority and readiness |
| --- | --- |
| A per-colour slab photo, localized alt and optional still life | Euval supplied the imagery. Research contains nine whole slabs and three still lifes. Only the KOREN still life and nine swatches are in the current record. Import the remaining eleven images with rights, focal point and stable IDs after approval. |
| Short localized mix description | Afoi Deli reviews the nine pairs of draft descriptions and the opening copy. |
| Stable links from colour ID to technical column and document | Euval’s sheet is the authority for each code. The current record uses text labels. Resolve and validate at import. All eleven files have request status. Direct distribution requires an approved file and publication clearance. |
| Verified dimensions, thicknesses and finish-specific performance | Only Euval can confirm these per mix. They are outside the current proposal. |

No sample values were invented. No new standalone product records are needed.

## 7. Rules this changes

There is no lock for this family. The v2 proposal departs from the older natural-material layout in `docs/rules/design.md` by opening with a photograph alongside the title and using a dedicated comparison instead of the tile body. The palette uses the square swatch rule. Its three columns are sample controls. The desktop detail adapts to the palette height. Map the proposal’s local typography and spacing to the shared tokens during the build. No changes proposed to the shared frame, Moodboards lock, search rules or accessibility requirements.

## 8. Questions for the owner

- Keep KOREN as the first detail and TAKAI as its initial comparison partner?
- Approve the eleven additional maker photographs, the bilingual captions and mix descriptions, and the shorter table labels?

## 9. Not checked

The standalone sections were exercised in Chromium in Greek and English at 320, 390, 768, 1051 and 1440 px with reduced motion. All nine selections were checked against their rendered details, slabs and table columns. A separate scripts-off check found all nine details, nine slabs and 54 result cells in both languages. These checks cover the proposed sections only.

Real devices, assistive technology, live board persistence, message delivery, PDF fulfilment, WordPress import and re-import, sparse production records, public metadata, indexing and performance budgets still need build verification.

### Common opening and review controls

| Ελληνικά | English |
| --- | --- |
| Δείτε τις αποχρώσεις | Explore the mixes |
| 9 αποχρώσεις · Δάπεδα | 9 mixes · Floors |
| Μεγέθυνση · Προηγούμενη φωτογραφία · Επόμενη φωτογραφία | Enlarge · Previous image · Next image |
| Να το δούμε μαζί; | Shall we look together? |
| Λίστα επιλογών · Ρωτήστε για τις επιλογές | Saved products · Ask about selections |
| Αποθηκεύτηκε · Αφαιρέθηκε · Αφαίρεση | Saved · Removed · Remove |
| Προεπισκόπηση αιτήματος | Preview enquiry |

Use the main theme’s existing v2 frame, enquiry band, persistent saved list, Moodboards and site search in the build. The static stand includes the rendered frame from main, local search within this collection, a temporary selection list and a local enquiry preview. The review notice and preview button only keep the form inert. Production consent and delivery stay with the existing form. Preserve the active product, documented options and inquiry intent when handing off. Only individual items receive a save control. Keep the approved production assets and official credit metadata in the picture store. The WebP files here are reduced design references from the Euval pilot evidence, never publication masters.

The opening image uses eager loading. The other 2 gallery images load on demand with labelled arrow controls, keyboard movement, touch and an enlarged view. With scripts disabled the opening becomes a sequence of captioned images. In production hide the viewer and other script-only actions until ready. If only one image exists, omit stepping and its counter. For missing media use the theme fallback and retain the selection name.


### Integrated review

The assembled proposal was checked in Chromium at 320, 390, 761, 1051 and 1440 CSS pixels in Greek and English with reduced motion. The opening, language links, gallery, menu, within-page search, selected reference, temporary board and enquiry preview were exercised on desktop and phone layouts. The private HTML review limits external navigation to a destination preview. No form data leaves it.

[Desktop in English](screens/desktop-en.jpg) · [Greek opening](screens/opener-el.jpg) · [Alternative selection](screens/range-en.jpg)

### Owner requirement for Opus · 20 December 2026

Use **Euval Matheria** as the reference for future `natural-material-collection` imports and manual entries. The counts below are regression examples for this snapshot. Derive the range from approved records each time. This is a build and publication requirement. The design draft stays `noindex`.

**Trace both routes in Greek and English.** Apply the `/en` prefix to each English route.

- Start at the home category list and the main menu. Follow `/categories/natural-materials/` and `/categories/natural-materials/natural-terrazzo/` to `/collections/euval-matheria/`. Test the menu on phone and desktop, including the additional categories when applicable. Return via the breadcrumb. The selection stays on the collection page. Do not invent product URLs.
- Start at `/brands/`. Find Euval by name and official logo, follow `/brands/euval/` and reach the collection. Also provide a direct collection link under the maker in the index, reachable through paginated HTML when needed. The home ribbon and maker links go to the profile. Keep the short bilingual profile, official logo, approved images and all published collections across categories. Use the existing `euval.webp` after checking its source and contrast.
- Check the collection directory, category filters, footer paths, search by maker and collection, valid model codes and any supported look or installation links. Preserve language and valid selection on navigation. Rebuild affected listings and caches after import, rename or withdrawal. Exclude drafts from public results.

**Answer check in the initial HTML**

- Ποια είναι η διαφορά μεταξύ KOREN και TAKAI;
- How do KOREN and TAKAI differ?
- Show KOREN 83.10 and TAKAI 83.20 beside their matching full slabs, technical values and sample actions. Keep all nine mixes within Matheria. Check both the category and its natural-terrazzo subpage.

**Make this repeatable.** Carry this into the family specification, collection instructions, shared import checks and tests, then the approved lock. Implement changes to locked brand, directory or navigation templates in their own reviewed scope. This proposal changes no shared template.

- **SEO** · Verify the localized title, descriptive summary, one H1, internal links, canonical, reciprocal language links, social image, accurate structured data, robots decision and sitemap membership against rendered WordPress pages.
- **AEO** · Put the direct answer and evidence in visible text or labelled tables. Check key choices without scripts, a PDF or a selected swatch.
- **GEO** · Tie claims to a specific maker, model and source revision. Keep Afoi Deli’s distributor role clear. Reconcile conflicting evidence before exposing it in text, images, search or structured data.
- For every import, re-import and manual change, report results per entity and language. Block affected releases on missing required links, logo, rights, unsupported facts, conflicting metadata or failed publication tests. Preserve editorial overrides and unrelated collections. Verify the approved public URLs after release. Rankings and AI citations are external outcomes.
