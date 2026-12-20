# TERRE by Tubes

## 1. Summary

GPT in Codex, 20 December 2026. A v2 proposal for the `radiator-collection` family. The pilot is `tubes-terre` at [the Greek collection](/collections/tubes-terre/) and [the English collection](/en/collections/tubes-terre/).

The owner asked “Can you draft me a page each with astra pro subagents for review and then for opus to build them?”

The same glaze looks different as light turns around the edge of the radiator. The page pairs a close crop with the full photograph, then compares the wall space required by the two models.

![Desktop, Greek](screens/desktop-el.jpg)

![Phone, Greek](screens/phone-el.jpg)

![Phone, English](screens/phone-en.jpg)

## 2. The visitor

A buyer or architect wants to know how the clay looks in a room, whether the rail is included and how far the body projects from the wall. The main action is to open the appropriate radiator product. A visitor can also put a glaze reference on a board, save a model or request a particular file.

## 3. Sections in reading order

The baseline is `content/collections/tubes-terre.json`, `content/brands/tubes.json` and the eleven `content/products/tubes-terre-*.json` records. Here “study” means the reviewed evidence in `scraping/_research/2026-12-20/tubes-terre/source.json`. Its status is `source-review`. The new facts and images need approved record mappings before Opus uses them in production.

| Section | Visitor question | Content and source | When missing | Phone |
| --- | --- | --- | --- | --- |
| Site navigation | Where am I? | Shared v2 header and menu from the frame | Follow the shared fallback | Compact menu |
| Opening | Who designed TERRE? | Breadcrumb from category, linked brand, collection name, short introduction and facts from collection and study designer, intro, operation and glazes. Jump to the range. Gallery uses study media 02, 05, 17 and 18 | Omit unverified facts, empty slides and surplus controls. Preserve identity | Stack introduction and gallery, keep the radiators in frame |
| Terracotta glazes | What does this glaze look like? | Five native radios with collection colours, study glaze names, codes and variation note. The large photo, caption, board reference and enquiry follow the selection | Use a documented sample and labelled context if a matching view is missing. Otherwise keep a text choice. Hide a board action without an eligible image | Stage above five photo crops and codes. Show the selected name below the photo |
| Two radiators | Which fits with or without a rail? | Study products grouped by electric or bathroom. Model photographs 01 and 14, labelled dimensions, common electrical facts, three product links and model-specific Save | Drop unsupported facts and missing variants. Give a model without imagery its text link | Keep paired columns with aligned width and projection rows. Stack Save below the product link when needed |
| Optional accessories | What can I add? | Related product IDs, study shelf, rail and control groups. Detail photos 08, 12 and ZRF082. All eight products linked | Keep a text link for an item without a confirmed picture. Omit empty groups | Three groups in reading order, each with a wide picture and individual links |
| References and files | What can I specify or request? | Study codePattern, options.codeKey, documents and product document IDs. Separate code key, technical PDFs, guides and STEP archives | Suppress missing rows. Show only requests the team can fulfil | Native disclosures, wrapping titles and action text |
| Enquiry and footer | How can I follow up? | Shared compact enquiry using TERRE and the chosen request where applicable. Shared showroom directory and language links | Retain contact links. No simulated delivery | One column, shared controls |

### Build notes for Opus

Start with the three radiator IDs. The two Bathroom products share a body. The included rail determines the link. Retain the single standalone Electric record. The two extra rail products belong only to Electric. Keep the shelf and control choices available to both. The photographs of three radiators show three installations. Dimensions describe one unit, measured without a shelf.

| Product ID after `tubes-terre-` | Width | Projection | What Save identifies |
| --- | --- | --- | --- |
| `electric-h140` | 110 mm | 140 mm | TERRE Electric |
| `bathroom-electric-h140-coloured-towel-rail` | 260 mm | 220 mm | Bathroom with a painted rail |
| `bathroom-electric-h140-galvanic-towel-rail` | 260 mm | 220 mm | Bathroom with a galvanic rail |

Preserve real hrefs in both languages. Model Save concerns the individual product ID. It does not silently convert the last glaze viewed into an order or add the photographed accessories. Keep model-level pictures fixed. On the product page validate each option against that product's axes and keep component codes separate. Do not concatenate order codes.

| Glaze | Code | Study photo | Setting |
| --- | --- | --- | --- |
| Vitreous White | S157 | 14 | Bathroom with optional shelf |
| Mineral Grey | S158 | 11 | Bathroom |
| Bark Brown | S570 | 06 | Three Electric units |
| Transparent Glazed Terracotta | M40S | 10 | Three Electric units |
| Ocean Blue | S758 | 03 | Electric with optional shelf |

The default is Ocean Blue to show the contrast with clear terracotta in the opening. The source ties the body to each image through the manufacturer's filename. Use the tight crop only inside the selector. Do not infer the rail finish, shelf code or any exact combination from these settings. Preserve Omar Sartor credits where supplied. Request approval for new external media, associate originals by stable ID and crop position, and generate responsive derivatives. Exclude PDF extracts from this proposal.

The native radios handle arrows and selection even with scripts off in modern browsers. An ink rule and checked state mark the choice. Update the board and enquiry context on selection and history restore. Use the public Moodboards choice for the verified glaze sample and its human-readable name. If the photographed detail lacks an approved association, use the existing sample there. Preserve the code for enquiries. Do not derive a board finish from a room photo. Keep the production saved list, board storage and validated enquiry in the shared components.

The file groups use study IDs `sheet`, `glazes`, `paint`, `manual`, `accessory-manual`, `wireless-manual`, `cad-te` and `cad-teb`. Keep STEP files matched to their models. Each action requests one named file. No public downloads are assumed. Use the current installation manual ending in `-1.pdf`. The general Tubes paint chart is linked source material. The old Italian sheet needs fresh verification before reinstatement.

## 4. Search and answers

### Heading outline

| Level | Greek | English |
| --- | --- | --- |
| H1 | TERRE | TERRE |
| H2 | Υαλώματα τερακότας | Terracotta glazes |
| H2 | Με ή χωρίς πετσετοκρεμάστρα | With or without a towel rail |
| H3 | TERRE Electric | TERRE Electric |
| H3 | TERRE Bathroom | TERRE Bathroom |
| H2 | Προαιρετικά εξαρτήματα | Optional accessories |
| H3 | Ράφια | Shelves |
| H3 | Πετσετοκρεμάστρα | Towel rail |
| H3 | Θερμοστάτες | Thermostats |
| H2 | Κωδικοί και αρχεία | References and files |
| H2 | Να το δούμε μαζί; | Shall we look together? |

### Questions and evidence

| Question | Answer location | Fields | HTML before JS | Empty field |
| --- | --- | --- | --- | --- |
| Who makes it and what is it? | Opening | brand.name, category, intro, keyFacts, study designer | Yes | Retain known identity |
| Which glazes are available on both? | Selector and caption | colours, study products.axes, options.glazes, glazeNote and media.finishHint | Yes | Show only supported choices and omit an unverified common claim |
| What height, width, projection and weight? | Comparison | heightMm, widthMm, projectionMm, approxWeightKg, collectionFacts.sizeConvention | Yes | Omit unknown measurements |
| How powerful is the element? | Comparison | elementWatts, collectionFacts.safetyThermostat | Yes | Omit unsupported electrical claims |
| Will it heat my room? | Enquiry | No room sizing or measured heat output | No estimate | Request project advice. The 500 W value describes the electric element only |
| What does the rail change? | Bathroom links and accessory group | products.group, axes, notes, related and options.paintSource | Yes | Omit unverified finish and compatibility claims |
| Which shelves and thermostats fit? | Accessories | related, products.kind, shelf dimensions, options.shelfPaint and control codes | Yes | Omit unconfirmed associations |
| What order code should I use? | Code patterns and enquiry | products.codePattern, options.codeKey | Patterns only | Confirm the final reference with Tubes |
| Is the exact combination pictured? | Glaze and model captions | media.role and finishHint | Only the depicted component | No simulated finish |
| Can I request drawings or instructions? | Files and enquiry | documents, products.documents, collection.downloads | Yes | Omit unavailable requests |

Describe what the photo contributes in each language. Count the Electric units in room scenes, identify the visible rail and shelf in Bathroom scenes, and describe the relevant surface, hook or thermostat in details. Use empty alternatives for decorative thumbnail crops inside labelled radios. Avoid inferred colour pairings.

Keep one canonical collection route per language with reciprocal alternates. The five choices remain on this page. Index only published entities. Use a collection identity with links to the three radiator records and the eight accessory records. Check metadata, language routes, media rights and indexability against production after integration.

## 5. What changed from the page as it stands, and why

The pack split five swatches, two pictures and eleven product names into separate lists. The proposal connects each glaze to a setting and replaces the three competing radiator rows with a comparison of two bodies. The old “Other items” group becomes three named accessory groups. File requests follow the purpose of each document.

The outline above covers all section labels. Additional wording for approval follows. The manufacturer's names and identifiers stay unchanged.

| Greek | English |
| --- | --- |
| Ηλεκτρικό θερμαντικό σώμα · 5 υαλώματα | Electric radiator · 5 glazes |
| Δείτε τα υαλώματα | Explore the glazes |
| Υάλωμα · Στο moodboard · Ρωτήστε για το υάλωμα | Glaze · Add to board · Ask about this glaze |
| Τρία σώματα · Διάφανο υάλωμα | Three radiators · Clear glaze |
| Ένα σώμα · Προαιρετικό ράφι | One radiator · Optional shelf |
| Χωρίς πετσετοκρεμάστρα · Περιλαμβάνει πετσετοκρεμάστρα | Without towel rail · Towel rail included |
| Πλάτος · Πλάτος με την πετσετοκρεμάστρα · Προβολή από τον τοίχο | Width · Width with rail · Projection from wall |
| Δείτε το TERRE Electric · + Αποθήκευση | View TERRE Electric · + Save |
| Βαμμένο φινίρισμα · Γαλβανικό φινίρισμα | Painted towel rail · Galvanic towel rail |
| Μάρμαρο · Βαμμένο MDF · 4 χρώματα | Marble · Painted MDF · 4 colours |
| Βαμμένη πετσετοκρεμάστρα · Με γαλβανικό φινίρισμα | Painted rail · Galvanic rail |
| Θερμοστάτης Wi-Fi · Μαύρο ματ · Λευκό ματ · Ασύρματος | Wi-Fi thermostat · Matt black · Matt white · Wireless |
| Μορφή κωδικών της Tubes · Βαμμένη · Γαλβανική | Tubes code patterns · Painted · Galvanic |
| Τεχνικό φύλλο και χρωματολόγια · Τεχνικό φύλλο TERRE | Data sheet and colour charts · TERRE data sheet |
| Χρωματολόγιο Tubes για την πετσετοκρεμάστρα | Tubes colour chart for the towel rail |
| Οδηγίες τοποθέτησης και χρήσης | Installation and user manuals |
| Τοποθέτηση θερμαντικού σώματος · Τοποθέτηση πετσετοκρεμάστρας και ραφιού | Radiator installation · Rail and shelf installation |
| Οδηγίες ασύρματου θερμοστάτη ZRF007 | ZRF007 wireless thermostat manual |
| Σχέδια 3D · με και χωρίς ράφι · Ζητήστε το αρχείο | 3D models · with and without shelf · Request file |

## 6. Needs a field

| Pending mapping or evidence | Who supplies it |
| --- | --- |
| Radiator group, projection, included rail, matching glaze and rail axes, code patterns, accessory dimensions and document IDs | Tubes evidence in the study, reviewed and promoted by Afoi Deli |
| Approved component-to-photo associations, focal crops, credits and publication rights | Afoi Deli with Tubes |
| Full reference validation, any exact finish combinations and additional packshots | Tubes |
| STL naming conflict between Polished Tin and Polished Brunito, shelf-only 819P, inconsistent cable-length references | Confirm with Tubes. Keep the disputed choice, borrowed samples and cable length off the page |
| Availability of file requests and the current Italian data sheet | Afoi Deli |

No sample values are used. Map the verified record data through the import. Keep review evidence outside the public runtime.

## 7. Rules this changes

There is no radiator collection lock or prior family specification. This proposal replaces the older tile-style radiator listing, sideways photo row and grouped product grid with a shared opening gallery, a glaze selector, paired model comparison and three accessory groups. The glaze controls use rectangular body details. The phone retains the paired comparison. Translate the prototype type and spacing into the v2 tokens. No shared frame, Moodboards, search or accessibility lock change is requested.

## 8. Questions for the owner

- Approve the two-model grouping, the Ocean Blue opening choice in the selector and the separate model saves?
- Approve the bilingual labels, new media associations and the eight named requests for the team to fulfil?

## 9. Not checked

The family fragment was exercised in Chromium at 320, 390, 761, 1024 and 1440 px in both languages. Checks covered overflow, touch targets, five arrow-key selections and their board images, the eleven distinct links and a script-free glaze change. Production imports, real mail delivery, live file access, screen-reader announcements and physical devices remain unverified.

### Common opening and review controls

| Ελληνικά | English |
| --- | --- |
| Δείτε τα υαλώματα | Explore the glazes |
| Ηλεκτρικό θερμαντικό σώμα · 5 υαλώματα | Electric radiator · 5 glazes |
| Μεγέθυνση · Προηγούμενη φωτογραφία · Επόμενη φωτογραφία | Enlarge · Previous image · Next image |
| Να το δούμε μαζί; | Shall we look together? |
| Λίστα επιλογών · Ρωτήστε για τις επιλογές | Saved products · Ask about selections |
| Αποθηκεύτηκε · Αφαιρέθηκε · Αφαίρεση | Saved · Removed · Remove |
| Προεπισκόπηση αιτήματος | Preview enquiry |

Use the main theme’s existing v2 frame, enquiry band, persistent saved list, Moodboards and site search in the build. The static stand includes the rendered frame from main, local search within this collection, a temporary selection list and a local enquiry preview. The review notice and preview button only keep the form inert. Production consent and delivery stay with the existing form. Preserve the active product, documented options and inquiry intent when handing off. Only individual items receive a save control. Keep the approved production assets and official credit metadata in the picture store. The WebP files here are reduced design references from the Tubes pilot evidence, never publication masters.

The opening image uses eager loading. The other 3 gallery images load on demand with labelled arrow controls, keyboard movement, touch and an enlarged view. With scripts disabled the opening becomes a sequence of captioned images. In production hide the viewer and other script-only actions until ready. If only one image exists, omit stepping and its counter. For missing media use the theme fallback and retain the selection name.


### Integrated review

The assembled proposal was checked in Chromium at 320, 390, 761, 1051 and 1440 CSS pixels in Greek and English with reduced motion. The opening, language links, gallery, menu, within-page search, selected reference, temporary board and enquiry preview were exercised on desktop and phone layouts. The private HTML review limits external navigation to a destination preview. No form data leaves it.

[Desktop in English](screens/desktop-en.jpg) · [Greek opening](screens/opener-el.jpg) · [Alternative selection](screens/range-en.jpg)

### Owner requirement for Opus · 20 December 2026

Use **Tubes TERRE** as the reference for future `radiator-collection` imports and manual entries. The counts below are regression examples for this snapshot. Derive the range from approved records each time. This is a build and publication requirement. The design draft stays `noindex`.

**Trace both routes in Greek and English.** Apply the `/en` prefix to each English route.

- Start at the home category list and the main menu. Follow `/categories/radiators/` to `/collections/tubes-terre/`. Test the menu on phone and desktop, including the additional categories when applicable. Return via the breadcrumb. Check all 11 current product destinations and their return links.
- Start at `/brands/`. Find Tubes by name and official logo, follow `/brands/tubes/` and reach the collection. Also provide a direct collection link under the maker in the index, reachable through paginated HTML when needed. The home ribbon and maker links go to the profile. Keep the short bilingual profile, official logo, approved images and all published collections across categories. Use the existing `tubes.svg` after checking its source and contrast.
- Check the collection directory, category filters, footer paths, search by maker and collection, valid model codes and any supported look or installation links. Preserve language and valid selection on navigation. Rebuild affected listings and caches after import, rename or withdrawal. Exclude drafts from public results.

**Answer check in the initial HTML**

- Ποια έκδοση του TERRE διαθέτει πετσετοκρεμάστρα;
- Which TERRE model includes a towel rail?
- Distinguish TERRE Bathroom from Electric. Keep the three radiator configurations separate from the five accessory and three control records. Do not infer cross-compatibility.

**Make this repeatable.** Carry this into the family specification, collection instructions, shared import checks and tests, then the approved lock. Implement changes to locked brand, directory or navigation templates in their own reviewed scope. This proposal changes no shared template.

- **SEO** · Verify the localized title, descriptive summary, one H1, internal links, canonical, reciprocal language links, social image, accurate structured data, robots decision and sitemap membership against rendered WordPress pages.
- **AEO** · Put the direct answer and evidence in visible text or labelled tables. Check key choices without scripts, a PDF or a selected swatch.
- **GEO** · Tie claims to a specific maker, model and source revision. Keep Afoi Deli’s distributor role clear. Reconcile conflicting evidence before exposing it in text, images, search or structured data.
- For every import, re-import and manual change, report results per entity and language. Block affected releases on missing required links, logo, rights, unsupported facts, conflicting metadata or failed publication tests. Preserve editorial overrides and unrelated collections. Verify the approved public URLs after release. Rankings and AI citations are external outcomes.
