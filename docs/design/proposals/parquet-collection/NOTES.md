# Impregnati · Original Parquet

## 1. Summary

GPT in Codex, 20 December 2026. A v2 proposal for the `parquet-collection` family using Original Parquet Impregnati, the only parquet collection. Review the [Greek draft](index.html) and [English draft](en.html) at the collection level. The existing routes are `/collections/original-parquet-impregnati/` and `/en/collections/original-parquet-impregnati/`.

The owner asked, “Can you draft me a page each with astra pro subagents for review and then for opus to build them?”

![Phone, Greek](screens/phone-el.jpg)

![Phone, English](screens/phone-en.jpg)

![Desktop, Greek](screens/desktop-el.jpg)

## 2. The visitor

Someone comparing floors wants to see the grain up close, judge how a colour looks across a room and understand what changes with the board size and grade. The main action is to **request a sample of the chosen colour**. An architect can also identify the precise article, save it, add its sample to a board or ask for documentation.

## 3. Sections, in reading order

The collection record is [original-parquet-impregnati.json](../../../../content/collections/original-parquet-impregnati.json). The maker is [Original Parquet](../../../../content/brands/original-parquet.json). The [20 December evidence](../../../../scraping/_research/2026-12-20/original-parquet-impregnati/source.json) supplies the colour settings, grade references and checked combinations for review. The collection record still needs these relationships for production.

| Section | Visitor question | Content and source | When missing | Phone |
| --- | --- | --- | --- | --- |
| Breadcrumb and gallery | What is Impregnati and who makes it? | Category, collection name, linked maker, short introduction, thickness, grade count and a jump to the colours. Collection `category`, `name`, `brand`, `intro`, `media.hero` and evidence `species`, `construction`, `grades`, `media`. Noce Miele opens, then Noce Chiaro and Noce Coffee. | Keep identity, omit absent facts and skip absent secondary views. Use the site’s missing image treatment for a missing opener. | Stack the gallery and copy. Keep the jump in the opening block. |
| Shades of oak | How do these nine shades differ? | `colours[].id` joins each named strip to its own `swatch` and `setting`. The sample request uses the chosen colour only. | Keep the name and any verified image. Use the missing image treatment for a missing view. | Floor photograph first, nine strips in three columns, then enlarged grain and sample action. |
| Format and grade | Which board will suit the pattern and how prominent are the knots? | `formats[]` grouped by `pattern`, widths and lengths in mm, angles, `construction.plank_note`. Compare the two labelled grade photographs, diameters and tolerance from `grades[]` and `grade_notes`. | Omit unconfirmed formats. Retain the text for a grade without a photograph. Offer an information request where a pairing is uncertain. | The formats precede two adjacent grade samples. Each label is a touch target. |
| Technical details | What code do I give the showroom? | The matching `variants[].design_code` in a labelled HTML table. Article actions use that row. Thickness and nominal top layer use `construction`. Heating, E1 and A+ use `facts` and `technical_evidence`. | No verified row means no article action or inferred code. Retain the colour enquiry. Omit missing claims. | Read the code and actions first, then the five facts. With scripts off the table scrolls within a named region with the first column pinned. |
| Original Parquet documents | How do I obtain the technical sheet or care manual? | The collection's two `downloads[]` records have PDF type and request status. Each action names its own file. | Omit absent entries or the heading if empty. | Allow each request to move below its title. |
| Enquiry | How do I contact Afoi Deli? | Shared compact enquiry band. Map the collection's `enquiry.types` to samples or information. Carry a file, colour or article only when requested. | Keep the general information route and shared contact details. | Expand the chosen request in the page. |

### Build instructions for Opus

- Keep one collection and the existing colour IDs. No stand-alone product records or product URLs. Keep the Noce Miele card. Open the editorial gallery on Noce Chiaro so the first selected Noce Miele setting is distinct. The gallery is an editorial sequence. The selector alone changes its setting and strip together.
- Render all supported facts and all 121 rows on the server. Use the exact tuple of colour ID, format ID and grade ID. Require a displayed format, a present design code, no hold and agreement of the two source codes. Never generate a code from a prefix. Preserve the sheet and catalogue page references internally.
- Begin with Noce Miele, Doghe Toscane 190 and Standard Prime, code `DT/RO/2/SX`. Keep valid choices when the shade changes. Resolve format first, then grade. If a choice ceases to match, select the first remaining valid option and announce the complete result. Set `aria-current` on its row. Use native radio groups with arrow keys. The enhanced table displays the code once and keeps the selected dimensions’ format, colour and grade available to assistive technology.
- Keep both Fumo di Londra names in full. Retain Noce Scuro despite its omission from the general colour index. Treat Tinto Noce Miele as a caption alias. Oak is the species throughout.
- Keep the 1000 × 227 strips and 400 × 908 reference panels whole with their intrinsic ratios. Only the colour selects a setting and grain image. A format or grade change leaves those pictures alone. Neither a room nor a grade reference depicts an exact article. Carry the strip as a colour reference with the board layer.
- Keep the seven formats distinct. Tre Formati is one mixed set with widths of 260, 90 and 190 mm and lengths of 1900 and 2200 mm. Never infer width and length pairs from that set. The two-piece allowance applies only to the flagged straight and mixed boards. Jumbo Small at 38° remains distinct from the withheld Jumbo Spina.
- Of 162 source rows, withhold 18 for Superdoghe 260 and 18 for Jumbo Spina pending confirmation of length and angle respectively. Exclude both grades of Spina Francese and Spina Ungherese for Milano Eleganza because four prefixes are in dispute. For Noce Scuro in Tre Formati, only Rustic Select has an agreed code. In both exceptional colours the enquiry for an unresolved pairing carries no code. Confirm the result counts of 10 for Milano Eleganza, 13 for Noce Scuro and 14 each for the other seven colours.
- Key the saved state and article enquiry by collection and exact row. Update the button state whenever a radio changes. A sample needs only the colour. File requests need the file identity. Keep both PDFs request-only. The review flow sends no email.
- Without scripting present all nine named pairs, both grades, formats, documents, facts and the complete matrix. Withhold enhanced actions until they can carry the right selection. In production retain the shared contact route as a fallback.

## 4. Search and answers

### Heading order

| Level | Greek | English |
| --- | --- | --- |
| H1 | Impregnati | Impregnati |
| H2 | Αποχρώσεις δρυός | Shades of oak |
| H2 | Διαστάσεις και διαλογή | Format and grade |
| H3 | Σχέδιο τοποθέτησης | Laying pattern |
| H3 | Διαλογή ξύλου | Wood grade |
| H2 | Τεχνικά στοιχεία | Technical details |
| H3 | Έγγραφα της Original Parquet | Original Parquet documents |
| H2 | Ρωτήστε για το Impregnati | Ask about Impregnati |

The collection headings are visible. The colour group has a visually hidden legend.

| Question | Where answered | Fields | Initial HTML | Missing answer |
| --- | --- | --- | --- | --- |
| Who makes it and which wood is it? | Opener | `brand`, `name`, `species` | Yes | Restrict copy to confirmed identity. |
| Which colour can I sample? | Shades of oak | `colours`, `media`, `enquiry.types` | Yes | Keep the name if its image is absent. |
| Is the photograph of my exact size and grade? | Colour caption and grade introduction | `media.role`, `grade_notes`, `page_guidance` | Yes | No exact article image is asserted. |
| What patterns, sizes and supply notes apply? | Laying pattern | `formats`, `construction.plank_note` | Yes | Omit unverified dimensions and pairings. |
| How do the knots compare? | Wood grade | `grades`, `grade_notes` | Yes | Omit missing limits. |
| What is the correct article? | Technical details | `variants[].design_code` | All 121 rows | Provide a code-free enquiry for an unresolved pairing. |
| Can I use underfloor heating? How thick is the floor? | Technical details | `facts`, `construction`, `technical_evidence` | Yes | Omit claims without evidence. |
| Can I choose a surface finish or verify stock? | No claim | `brand_glossary.selectable_for_impregnati`, `review` | No | Ask the showroom. |
| Can I get specifications or maintenance information? | Documents and enquiry | `downloads`, `enquiry.types` | Titles and types | Fall back to an information request. |

Use the verified colour and a visible scene detail for setting alternatives. Describe oak grain and the shade for a full strip. Keep the small radio image alternative empty when its label names the shade. Identify grade photographs by the maker’s grade name and their reference role. Never infer a size, finish, grade or availability from photography.

Retain the two language routes and reciprocal language references. Use each collection route as its own canonical, even when restoring a choice. Validate a restored tuple before use. Keep the review pages out of public discovery. Production metadata and structured data should describe the collection with Original Parquet as maker and Afoi Deli as distributor. No offers, stock or separate article pages.

## 5. What changed from the page as it stands, and why

The packed page separates strips from dimensions and refers readers to a sheet for article codes. The new page ties the full grain and floor setting together, keeps a sample one action away and lets a visitor reach the verified article without decoding the supplier’s table. Grade references explain the difference in knot diameter. The actions apply to a specific article.

The heading pairs above and the following labels need bilingual approval. Maker shade, pattern and grade names stay unchanged.

| Greek | English |
| --- | --- |
| Δείτε τις αποχρώσεις | Explore the colours |
| Σανίδες πάχους 15 mm · Δύο διαλογές ξύλου | 15 mm boards · Two wood grades |
| Απόχρωση · Νερά ξύλου | Colour · Grain detail |
| Ζητήστε δείγμα | Request a sample |
| Πλάτος × μήκος σανίδας | Board width × length |
| Σανίδες · Μικτά πλάτη · Ψαροκόκαλο και σεβρόν | Straight planks · Mixed widths · Herringbone and chevron |
| Πλάτη · Μήκη | Widths · Lengths |
| Ρωτήστε για τον συνδυασμό | Ask about the combination |
| Κωδικοί ανά απόχρωση, διάσταση και διαλογή | Codes by colour, format and grade |
| Κωδικός είδους · Διάσταση | Article code · Format |
| + Αποθήκευση · Στο moodboard | + Save · Add to board |
| Ρωτήστε για το είδος | Ask about this article |
| Συνολικό πάχος · Επάνω στρώση δρυός | Overall thickness · Oak top layer |
| Ενδοδαπέδια θέρμανση · Κατάλληλο | Underfloor heating · Suitable |
| Εκπομπές φορμαλδεΰδης · Εκπομπές στον εσωτερικό αέρα | Formaldehyde emissions · Indoor air emissions |
| Ζητήστε το αρχείο | Request file |
| Ρωτήστε για το Impregnati | Ask about Impregnati |

## 6. Needs a field

| Field or relationship | Who supplies it |
| --- | --- |
| One setting and one grain strip per colour ID, multilingual image alternatives, focal points and image rights | Original Parquet supplies photographs. Afoi Deli confirms use and captions. |
| Structured widths, lengths, angle, pattern, plank note, grade references and criteria, construction tolerance | Original Parquet’s sheet, catalogue and grading criteria supply the facts. Use the reviewed evidence to extend the collection record. |
| Article by colour, format and grade, paired source references and hold status | Original Parquet resolves exceptions. Afoi Deli approves which rows can be published. |
| Exact format or grade photography and optional treatments by article | Only Original Parquet can confirm these. The proposal requires neither. |

No sample data is used. Keep the supplier PDFs, drawing, grading chart, technical symbols and generic treatment glossary out of public media unless separately approved.

## 7. Rules this changes

There is no parquet collection lock. The v2 proposal replaces the packed range with an in-page article selector. It preserves whole board strips and the shared frame. No shared rule or existing family lock needs revision.

## 8. Questions for the owner

- Does the colour-first sample path work for both homeowners and specifiers?
- Are the Greek grading terms and the two grade reference photographs approved?
- Should the 121 matching codes be released once the collection record supports grades? Keep the 41 disputed rows withheld pending written clarification.

## 9. Not checked

In isolated Chromium checks both languages returned the expected 121 combinations with the correct code, strip and setting. Keyboard arrow selection worked through all three groups. With scripting off, nine pairs and all 121 table rows were visible. Layout checks covered 320, 390, 760, 761, 900, 1051 and 1440 px. Physical devices, assistive technology, live message delivery, production imports, rights clearance and publication remain unverified.

### Common opening and review controls

| Ελληνικά | English |
| --- | --- |
| Δείτε τις αποχρώσεις | Explore the colours |
| Σανίδες πάχους 15 mm · Δύο διαλογές ξύλου | 15 mm boards · Two wood grades |
| Μεγέθυνση · Προηγούμενη φωτογραφία · Επόμενη φωτογραφία | Enlarge · Previous image · Next image |
| Να το δούμε μαζί; | Shall we look together? |
| Λίστα επιλογών · Ρωτήστε για τις επιλογές | Saved products · Ask about selections |
| Αποθηκεύτηκε · Αφαιρέθηκε · Αφαίρεση | Saved · Removed · Remove |
| Προεπισκόπηση αιτήματος | Preview enquiry |

Use the main theme’s existing v2 frame, enquiry band, persistent saved list, Moodboards and site search in the build. The static stand includes the rendered frame from main, local search within this collection, a temporary selection list and a local enquiry preview. The review notice and preview button only keep the form inert. Production consent and delivery stay with the existing form. Preserve the active product, documented options and inquiry intent when handing off. Only individual items receive a save control. Keep the approved production assets and official credit metadata in the picture store. The WebP files here are reduced design references from the Original Parquet pilot evidence, never publication masters.

The opening image uses eager loading. The other 2 gallery images load on demand with labelled arrow controls, keyboard movement, touch and an enlarged view. With scripts disabled the opening becomes a sequence of captioned images. In production hide the viewer and other script-only actions until ready. If only one image exists, omit stepping and its counter. For missing media use the theme fallback and retain the selection name.


### Integrated review

The assembled proposal was checked in Chromium at 320, 390, 761, 1051 and 1440 CSS pixels in Greek and English with reduced motion. The opening, language links, gallery, menu, within-page search, selected reference, temporary board and enquiry preview were exercised on desktop and phone layouts. The private HTML review limits external navigation to a destination preview. No form data leaves it.

[Desktop in English](screens/desktop-en.jpg) · [Greek opening](screens/opener-el.jpg) · [Alternative selection](screens/range-en.jpg)

### Owner requirement for Opus · 20 December 2026

Use **Original Parquet Impregnati** as the reference for future `parquet-collection` imports and manual entries. The counts below are regression examples for this snapshot. Derive the range from approved records each time. This is a build and publication requirement. The design draft stays `noindex`.

**Trace both routes in Greek and English.** Apply the `/en` prefix to each English route.

- Start at the home category list and the main menu. Follow `/categories/parquet/` to `/collections/original-parquet-impregnati/`. Test the menu on phone and desktop, including the additional categories when applicable. Return via the breadcrumb. The selection stays on the collection page. Do not invent product URLs.
- Start at `/brands/`. Find Original Parquet by name and official logo, follow `/brands/original-parquet/` and reach the collection. Also provide a direct collection link under the maker in the index, reachable through paginated HTML when needed. The home ribbon and maker links go to the profile. Keep the short bilingual profile, official logo, approved images and all published collections across categories. The [official 440 × 66 mark](https://originalparquet.com/wp-content/uploads/2026/01/logox2.png) has white lettering. Confirm usage and use a contrasting background or obtain an approved dark variant. The current theme has no mark for this maker.
- Check the collection directory, category filters, footer paths, search by maker and collection, valid model codes and any supported look or installation links. Preserve language and valid selection on navigation. Rebuild affected listings and caches after import, rename or withdrawal. Exclude drafts from public results.

**Answer check in the initial HTML**

- Ποιος κωδικός αντιστοιχεί στο Noce Miele για Doghe Toscane 190 σε διαλογή Standard Prime;
- Which code matches Noce Miele in Doghe Toscane 190 and Standard Prime?
- Show DT/RO/2/SX for that combination. Keep all 121 supported combinations within Impregnati and the 41 disputed rows out of search, requests and markup.

**Make this repeatable.** Carry this into the family specification, collection instructions, shared import checks and tests, then the approved lock. Implement changes to locked brand, directory or navigation templates in their own reviewed scope. This proposal changes no shared template.

- **SEO** · Verify the localized title, descriptive summary, one H1, internal links, canonical, reciprocal language links, social image, accurate structured data, robots decision and sitemap membership against rendered WordPress pages.
- **AEO** · Put the direct answer and evidence in visible text or labelled tables. Check key choices without scripts, a PDF or a selected swatch.
- **GEO** · Tie claims to a specific maker, model and source revision. Keep Afoi Deli’s distributor role clear. Reconcile conflicting evidence before exposing it in text, images, search or structured data.
- For every import, re-import and manual change, report results per entity and language. Block affected releases on missing required links, logo, rights, unsupported facts, conflicting metadata or failed publication tests. Preserve editorial overrides and unrelated collections. Verify the approved public URLs after release. Rankings and AI citations are external outcomes.
