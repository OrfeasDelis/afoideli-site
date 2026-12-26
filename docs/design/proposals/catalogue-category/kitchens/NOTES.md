# Kitchens · From a room to a detail

## 1. Summary

GPT in Codex · 26 December 2026 · PR #159 · `catalogue-category`, Kitchens only. The journey continues into `kitchen-collection` and an individual variation. One self-contained proposal directory keeps the three together.

> can u send me a mesmerizing editorial kitchen family design? From the main category, to the independent models, to the specific model presentation as well. Something unique emphasizing in out expertise with kitchens that will attract people. Simple ux, nice visuals, faithful to out brand identity

The owner’s revision keeps **Poetica** as the only model name across the nine variations. A room photograph, layout and pair of finishes identify each variation. The gallery and each variation page use the same four collection highlights, each presented as a photograph and its material name.

Scavolini makes the kitchens and supplied the catalogue photos. Afoi Deli helps the visitor work through the floor plan and material choices. The numeric suffixes in existing URLs and record IDs remain stable for bookmarks, saved selections and showroom enquiries. Keep them out of public names, titles, credits, alternative text and search results.

Run `npm run preview` and open [Kitchens in Greek](http://localhost:3205/proposals/catalogue-category/kitchens/) or [Kitchens in English](http://localhost:3205/proposals/catalogue-category/kitchens/en.html). The PR's automatic WordPress preview shows the existing build.

| Level | Greek | English | Production path before the language prefix |
| --- | --- | --- | --- |
| Category | [Κουζίνες](index.html) | [Kitchens](en.html) | /categories/kitchens/ |
| Model and variations | [Poetica](poetica.html) | [Poetica](poetica-en.html) | /collections/scavolini-poetica/ |
| Island variation | [Poetica · Με νησίδα](poetica-1.html) | [Poetica · Island](poetica-1-en.html) | /products/scavolini-poetica-1/ |
| Corner variation | [Poetica · Γωνιακή](poetica-3-1.html) | [Poetica · Corner](poetica-3-1-en.html) | /products/scavolini-poetica-3-1/ |

[Model on desktop](screens/gallery-el.jpg) · [Model on mobile](screens/gallery-phone-en.jpg) · [Variation on desktop](screens/composition-el.jpg) · [Variation on mobile](screens/composition-phone-el.jpg) · [Breakfast counter in detail](screens/detail-phone-en.jpg)

![Phone, Greek](screens/phone-el.jpg)
![Phone, English](screens/phone-en.jpg)
![Desktop, Greek](screens/desktop-el.jpg)

## 2. The visitor

A homeowner might recognise the feel of a room before learning its name. An architect might already have a corner layout or a material in mind. Either visitor can browse all variations, select a layout and read one practical consideration. The main action on a variation page is to request a showroom appointment about that particular kitchen.

## 3. Sections, in reading order

| Section and question | What appears and where it comes from | When missing | Phone |
| --- | --- | --- | --- |
| Category cover. What can I explore? | Category label from taxonomy. Four linked views from the variation photographs, each credited to Scavolini. The first uses the collection's matching upright view on narrow screens. Swipe, chevrons or keyboard. | Collapse to one image with no controls. Use the existing pending frame if no image is ready. | Full height, category name and action above the credit and controls. |
| Featured model. What is Poetica? | Collection name with linked maker, frame construction from brand summary and doorDetails, room from editorial.image, close-up from the approved proposal. | Use the best labelled card. Omit the close-up and its caption if absent. | Image pair first. |
| Planning. Which layout fits? | Four labelled plan symbols. Product type, image and name. Each layout has one proposed Afoi Deli observation. Its link opens the model filtered to that plan. | Keep unclassified variations in All. No selector for a single layout. Omit an unapproved note. | Stacked 44 px or taller choices, then the selected view and link. |
| Invitation. What should I bring? | Floor plan prompt paired with a view of the curved counter by the window and a showroom link. Proposed editorial copy. | Keep a plain appointment link if there is no suitable image. | Picture before invitation. |
| Model introduction. Who designed this? | Linked brand, name, introduction based on doorDetails, exact designer from keyFacts. Materials jump. | Omit unrecorded credit or jump. | One column. |
| Gallery. Which variation? | Each of the nine cards shows the collection name, product type, media.card and selected finish names from the variation record. The gallery opens on All. Layout groups follow the maker's captions. An appointment prompt can occupy the space alongside the last odd result. | Keep the name and a pending frame. Drop missing materials and hide redundant filters. | One complete scene per row with separate Save control. |
| Model materials. Which finishes define Poetica? | Four highlights from the collection’s `doorDetails`. Pecan Ash, ribbed satin glass, Rice Ash and Iron Grey Ash each have one close-up and one name. | Omit unavailable highlights. Hide an empty section and its jump link. | Two images per row. |
| Variation. What is pictured? | Trail, previous and next links, one uncropped gallery image with optional material targets. Selecting a point magnifies the detail and identifies its material. A separate control opens the whole picture. Poetica, the layout and two finish names sit beside the appointment and Save actions. | Without validated points keep the full image and material names. Omit sibling controls when alone. | Full-width photograph at its original ratio. The selected name appears below. |
| Variation materials. Which other finishes define the collection? | Repeat the same four collection highlights in the same order. Only the image and name appear. The separate photograph above identifies the actual combination in this room. | Use the same fallback as the model. | Two images per row. |
| Next choice. What else can I compare? | A sibling with the same recorded layout when possible, another variation otherwise. A plain link returns to all. | Omit the sibling when alone. | Photo then name. |
| Request and showrooms. How do I discuss it? | Existing frame, info and showroom choices from enquiry.types, both showroom records and the variation’s layout, palette and stable identity. | Use live frame fallbacks. | Existing compact band, selected fields revealed on request. |

For future models, derive each feature from the eligible collections. Give each its own linked room, maker, name and short introduction. Use the same order in the menu, search, brand and category paths. Layout links should return all matching variations with their model and maker. Derive the display name from the parent collection and keep the layout and palette as separate context in the gallery, search, saved list and enquiries. Key each selection by its stable product ID so visitors can save two variations of the same model independently.

Keep a single collection template, a single variation template and a shared component for the collection highlights. Honour the current listing limit of 24, real pagination and the listing query budgets. The proposal's 22 static pages are review material.

## 4. Search and answers

### Outline

- Category H1 Κουζίνες / Kitchens. H2 Poetica. H2 Ποια διάταξη ταιριάζει στον χώρο σας; / Which layout fits your space? H3 Poetica for the selected layout. H2 Πού πίνετε τον πρώτο καφέ της ημέρας; / Where do you have your morning coffee?
- Model H1 Poetica. H2 Παραλλαγές / Variations. H3 Poetica on each card and a heading for the floor plan invitation. H2 Ενδεικτικά υλικά / Selected materials, followed by the four names.
- Variation H1 Poetica. H2 Ενδεικτικά υλικά / Selected materials. H2 the linked sibling model name. The shared request band keeps its own visible H2 and hidden form heading.

| Visitor question | Where answered | Source | In original HTML? | Fallback |
| --- | --- | --- | --- | --- |
| Who makes the kitchen and who designed it? | Opener, model credit | brand, name, keyFacts | Yes | Essential identity gates publication. Drop missing credit. |
| Which layouts can I see? | Guide and gallery | product.type and name | Yes | All includes unclassified rooms. |
| Can I use this layout at home? | Planning guide and invitation | Afoi Deli editorial questions | Questions only | Review the actual plan in the showroom. |
| Which finishes appear together? | Photograph and palette for each variation | Verified finish names from the product record | Yes | Omit uncertain names. |
| Which materials represent the model? | The same four highlights on both page types | Collection doorDetails | Yes | Show only approved highlights. |
| Can I request an appointment? | Actions and band | enquiry.types and product identity | Yes | Offer documented choices only. |

Room alt text identifies the model, layout and visible fronts. The category portrait identifies the same island. Material names sit beside their images. Avoid repeating these captions in the image alternative. Decorative duplicates, controls and linked logos use empty alternatives or accessible names.

### Search and publication

Keep these preview pages noindex. Production should use the existing localized routes, one canonical per language, reciprocal translations, ordinary HTML links and the existing publication gate. Preserve the current fragment links to product IDs on the model during migration. The proposal uses short relative links and query choices for review. Keep filter states out of the sitemap. Derive descriptions from the edited visible introduction and facts, retaining approved overrides. Use a collection page with a list of linked models or variations, an item page for a specific variation and the actual breadcrumb hierarchy. No offers, prices or inferred stock. Validate the existing product route and request resolver in WordPress before enabling it. Check media rights, translated alternative text, responsive sizes, social image, import cache invalidation and search membership at build time.

## 5. What changed and why

The category opens on a single room. The planning guide introduces practical considerations such as drawer clearance and the swing of adjoining doors. Each variation keeps the name Poetica. Visitors recognise their selection by its image, layout and palette.

Both material sections now show only the four collection highlights. Leave out product codes, prose, measurements, specification tables, the full finish catalogue, linked room lists and document requests. The material points on the room picture remain specific to that variation. Keep the underlying records intact.

| Ελληνικά | English |
| --- | --- |
| Δείτε τις παραλλαγές · Ανακαλύψτε την Poetica | Explore variations · Discover Poetica |
| Αφοί Δελή · Μελέτη κουζίνας | Afoi Deli · Kitchen planning |
| Ποια διάταξη ταιριάζει στον χώρο σας; · Διάταξη | Which layout fits your space? · Layout |
| Με νησίδα · Γραμμική · Γωνιακή · Σε σχήμα Π · Όλες | Island · Linear · Corner · U-shaped · All |
| Δείτε τις παραλλαγές · Όλες οι παραλλαγές | View variations · All variations |
| Στην έκθεση · Πού πίνετε τον πρώτο καφέ της ημέρας; | In the showroom · Where do you have your morning coffee? |
| Έχετε ήδη κάτοψη; · Ζητήστε ραντεβού | Have a floor plan? · Request an appointment |
| Παραλλαγές · Ενδεικτικά υλικά | Variations · Selected materials |
| Ριγέ σατινέ γυαλί | Ribbed satin glass |
| Προηγούμενη παραλλαγή · Επόμενη παραλλαγή | Previous variation · Next variation |
| Προηγούμενη φωτογραφία · Επόμενη φωτογραφία | Previous photograph · Next photograph |
| Μεγέθυνση φωτογραφίας · Πλήρης εικόνα | Enlarge photograph · Full view |
| Αγγίξτε τα σημεία για να δείτε τα υλικά. | Select a point to explore the materials. |
| Πόρτα · Υλικά πορτών · Πάγκος εργασίας · Πάγκος πρωινού | Door · Door finishes · Worktop · Breakfast counter |
| Δείτε επίσης | Explore further |
| Αποθήκευση · Λίστα · Στη λίστα | Save · Save · Saved |
| Αναζήτηση στις κουζίνες · Μοντέλο, διάταξη ή υλικό | Search kitchens · Model, layout or material |

Preview-only messages cover the local search results, empty list, unavailable sections and simulated enquiry. Use the existing shared UI and its translations in production.

## 6. Needs a field

- Afoi Deli should approve the concise introduction, floor-plan questions and invitation in both languages.
- Resolve the four highlights once per collection from its reviewed door details. Preserve their order and use the same localised names on every variation. Keep the actual palette of a variation separate from those examples.
- Each material marker needs a reviewed image identity, x and y percentages, a link to the source fact and a short localized material name. Recheck or remove points if the crop changes.
- Category cover order and portrait associations need editorial selection. All room photographs come from the Scavolini catalogue. The garden and arch views correspond to the collection card and editorial image. The counter by the window comes from page 68. The four door close-ups use the existing kitchen proposal images. Map these to the production store with their own asset IDs and rights before launch. The review files are local WebP derivatives.

## 7. Rules this changes

- **v2 (D-131)**. Follow the built header, typography, paper and ink, spacing, motion, showroom footer and enquiry band. Extend the home and category photograph treatment with contrast gradients to the Kitchens cover. Pair a room photograph with a close-up of its joinery. The small plan symbols are schematic navigation aids with text labels, without dimensions. Some display and spacing sizes are local to the proposal.
- **Catalogue category, Kitchens only.** Replace the general listing opener and tabbed catalogue with a linked room, model feature, planning guide and invitation. Other categories are unaffected.
- **Kitchen collection, D-196 to D-198.** Retain the trail, maker, layout grouping and request band. Replace the split opener with a title and short introduction. Start on All. Use four image-and-name highlights in place of technical and document sections. The local saved list is limited to specific variations. Moodboards stay unchanged.
- **Variation.** A proposed kitchen-specific presentation occupies the existing product URL. Confirm the route handler during the build. No change to tile product sheets or the generic families. The appointment identifies the variation by layout and palette, backed by the stable record ID. Production keeps the shared menu, universal search, brand page, saved list, enquiry validation and consent.
- No change proposed to accessibility or search requirements. Use native choices, visible focus, meaningful labels, no autoplay and reduced motion. Provide explicit link destinations and server-rendered facts throughout.

## 8. Questions for the owner

Does the showroom team want visitors to bring a floor plan as the first invitation? The design uses the existing appointment request and makes no promise of a specific appointment time.

## 9. Not checked

- The revised proposal was checked in Chromium at 320, 375, 390, 760, 768, 1024, 1051, 1440 and 1920 px across the 22 localized pages. The two language journeys at 390 and 1440 covered filtering, saving two different island variations independently, language changes, marker magnification, Escape, the large photograph, saving, search, the menu, and a local enquiry preview. The gallery and a variation also exposed their facts without script. Screens were captured under reduced motion.
- No physical iPhone, Safari, assistive technology or full WCAG audit. No WordPress deployment, indexing, mail delivery, live booking, changes to theme files or lock updates. The static review contains only the kitchen journey, a small linked Scavolini overview and both showrooms. Other destinations are identified as outside the preview. Saved items are browser-local.
