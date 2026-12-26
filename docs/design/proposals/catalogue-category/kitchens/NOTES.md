# Kitchens · From a room to a detail

## 1. Summary

GPT in Codex · 26 December 2026 · main at `9ea0d4c` · `catalogue-category`, Kitchens only. The journey continues into `kitchen-collection` and an individual composition. One self-contained proposal directory keeps the three together.

> can u send me a mesmerizing editorial kitchen family design? From the main category, to the independent models, to the specific model presentation as well. Something unique emphasizing in out expertise with kitchens that will attract people. Simple ux, nice visuals, faithful to out brand identity

The example uses the full kitchen range in this checkout. Scavolini is the maker. Poetica is the only kitchen model collected. The nine compositions are distinct examples of that model, including 3.1 and 4.1. Afoi Deli helps the visitor work through the plan and the material choices. The room pictures are Scavolini's catalogue photography.

Run `npm run preview` and open [Kitchens in Greek](http://localhost:3205/proposals/catalogue-category/kitchens/) or [Kitchens in English](http://localhost:3205/proposals/catalogue-category/kitchens/en.html). The PR's automatic WordPress preview shows the existing build.

| Level | Greek | English | Production path before the language prefix |
| --- | --- | --- | --- |
| Category | [Κουζίνες](index.html) | [Kitchens](en.html) | /categories/kitchens/ |
| Model and composition gallery | [Poetica](poetica.html) | [Poetica](poetica-en.html) | /collections/scavolini-poetica/ |
| Composition | [Poetica 1](poetica-1.html) | [Poetica 1](poetica-1-en.html) | /products/scavolini-poetica-1/ |
| Different layout | [Poetica 3.1](poetica-3-1.html) | [Poetica 3.1](poetica-3-1-en.html) | /products/scavolini-poetica-3-1/ |

[Model on desktop](screens/gallery-el.jpg) · [Model on mobile](screens/gallery-phone-en.jpg) · [Composition on desktop](screens/composition-el.jpg) · [Composition on mobile](screens/composition-phone-el.jpg) · [Breakfast counter in detail](screens/detail-phone-en.jpg)

![Phone, Greek](screens/phone-el.jpg)
![Phone, English](screens/phone-en.jpg)
![Desktop, Greek](screens/desktop-el.jpg)

## 2. The visitor

A homeowner might recognise the way a kitchen feels before knowing a model name. An architect might already know that the project needs a corner composition, a particular front or the exact worktop profile. Let either visitor reach a specific kitchen directly. The main action on a composition is to request a showroom appointment with that kitchen in context.

Start with the photograph. The person who wants to browse has an immediate link to all compositions. The person who has a floor plan can select a layout and read one practical consideration. The decision to talk to a consultant comes after seeing how the space could work.

## 3. Sections, in reading order

| Section and question | What appears and where it comes from | When missing | Phone |
| --- | --- | --- | --- |
| Category cover. What can I explore? | Category label from taxonomy. Four linked views of compositions 1, 2, 6 and 7 from product media, each credited to Scavolini. The first uses the collection's matching upright view on narrow screens. Swipe, chevrons or keyboard. | Collapse to one image with no controls. Use the existing pending frame if no image is ready. | Full height, category name and action above the credit and controls. |
| Featured model. What is Poetica? | Collection name with linked maker, frame construction from brand summary and doorDetails, room from editorial.image, close-up from the approved proposal. | Use the best labelled card. Omit the close-up and its caption if absent. | Image pair first. |
| Planning. Which layout fits? | Four labelled plan symbols. Product type, image and name. Each layout has one proposed Afoi Deli observation. Its link opens the model filtered to that plan. | Keep unclassified compositions in All. No selector for a single layout. Omit an unapproved note. | Stacked 44 px or taller choices, then the selected view and link. |
| Invitation. What should I bring? | Floor plan prompt paired with a detail of Poetica 5 and a showroom link. Proposed editorial copy. | Keep a plain appointment link if there is no suitable image. | Picture before invitation. |
| Model introduction. Who designed this? | Linked brand, name, introduction based on doorDetails, exact designer from keyFacts. Materials jump. | Omit unrecorded credit or jump. | One column. |
| Gallery. Which composition? | Nine product cards use name, type, media.card, selected names from the door and worktop legends. First view is All. Group options follow the maker's captions. A single appointment prompt can occupy the space alongside the last odd result. | Keep the name and a pending frame. Drop missing materials and hide redundant filters. | One complete scene per row with separate Save control. |
| Materials. Which rooms use this door? | Four close-ups with direct product links via doorDetails[].colours intersected with doors[]. Disclosures hold the 155 colour entries by group, six example cabinet rows with units and the two PDF requests. | Skip empty groups, files and dimensions. Never imply that unrelated finishes can be combined. | Two door images per row. Scrollable dimension table with pinned cabinet column. |
| Composition. What is actually pictured? | Trail, previous and next links, one uncropped gallery image with two or three optional material targets. The image magnifies around the selected point. A separate control opens the whole picture. Name, type, editorial observation, appointment and Save sit beside it. | Without validated points keep the full image and legend. Omit sibling controls for a single product. | The photo fills the width at its original ratio. Material legend stays below it. |
| Detail. Which specifications matter? | Matching close-up or a crop of the same view alongside every product keyFact and feature, including the profile and bench where present. Links to the model finishes and a catalogue request. | Never substitute a different finish. A composition without a suitable second shot keeps its text. | Facts first, detail below. |
| Next choice. What else can I compare? | A sibling with the same recorded layout when possible, another composition otherwise. A plain link returns to all. | Omit the sibling when alone. | Photo then name. |
| Request and showrooms. How do I discuss it? | Existing frame, info and showroom choices from enquiry.types, both showroom records and the current page identity. | Use live frame fallbacks. | Existing compact band, selected fields revealed on request. |

For the next maker or model, derive the category feature from the eligible list of models. With multiple models give each its own linked room, maker, name and short introduction in the same section. Use the same order in the menu, search, brand and category paths. Cross-model layout links should return all matching compositions with their model and maker. Keep a single collection template and a single composition template. Never turn Poetica numbering into a global naming rule. Honour the current listing limit of 24, real pagination and the listing query budgets. The proposal's 22 static pages are review material.

## 4. Search and answers

### Outline

- Category H1 Κουζίνες / Kitchens. H2 Poetica. H2 Ποια διάταξη ταιριάζει στον χώρο σας; / Which layout fits your space? H3 the selected composition names. H2 Πού πίνετε τον πρώτο καφέ της ημέρας; / Where do you have your morning coffee?
- Model H1 Poetica. H2 Συνθέσεις / Compositions. H3 the nine composition names and the floor plan invitation. H2 Πόρτες και υλικά / Doors and materials. H3 each of the four door names.
- Composition H1 the product name. H2 Υλικά και λεπτομέρειες / Materials and details. H2 the linked sibling name. The shared request band keeps its own visible H2 and hidden form heading.

| Visitor question | Where answered | Source | In original HTML? | Fallback |
| --- | --- | --- | --- | --- |
| Who makes the kitchen and who designed it? | Opener, model credit | brand, name, keyFacts | Yes | Essential identity gates publication. Drop missing credit. |
| Which layouts can I see? | Guide and gallery | product.type and name | Yes | All includes unclassified rooms. |
| Can I use this layout at home? | Planning guide and invitation | Afoi Deli editorial questions | Questions only | Review the actual plan in the showroom. |
| Which fronts and worktop appear together? | Specific room and details | product.keyFacts and features | Yes | Omit uncertain facts. |
| Where else does a door appear? | Model door links | doors and doorDetails | Yes | No links without a match. |
| Are the cabinet dimensions the room dimensions? | Dimensions disclosure | moduleExamples.note, rows and source | Yes | No overall room measurements or appliance assumptions. |
| What finishes exist? | Grouped lists | colours.name, group, note | Yes | Keep names when codes are absent. |
| Can I request the catalogue or an appointment? | Actions and band | downloads and enquiry.types | Yes | Offer only documented choices. |

Room alt text identifies the model, layout and visible fronts. The category portrait identifies the same island. Close-up alt text names the material shown, distinguishing glazed and solid fronts. Captions describe the role of the breakfast counter or junction. Decorative duplicates, controls and linked logos use empty alternatives or accessible names.

### Search and publication

Keep these preview pages noindex. Production should use the existing localized routes, one canonical per language, reciprocal translations, ordinary HTML links and the existing publication gate. Preserve the current fragment links to product IDs on the model during migration. The proposal uses short relative links and query choices for review. Keep filter states out of the sitemap. Derive descriptions from the edited visible introduction and facts, retaining approved overrides. Use a collection page with a list of linked models or compositions, an item page for a specific composition and the actual breadcrumb hierarchy. No offers, prices or inferred stock. Validate the existing product route and request resolver in WordPress before enabling it. Check media rights, translated alternative text, responsive sizes, social image, import cache invalidation and search membership at build time.

## 5. What changed and why

The category leads with one room and a clear way to browse. The plan study shows the value of a consultation through examples such as drawer clearance and the swing of adjoining doors. The collection gives more space to the room by moving the full legend into the composition. The highlighted control on the photograph enlarges the actual surface. The same facts remain readable beneath it.

| Ελληνικά | English |
| --- | --- |
| Δείτε τις συνθέσεις · Ανακαλύψτε την Poetica | Explore compositions · Discover Poetica |
| Αφοί Δελή · Μελέτη κουζίνας | Afoi Deli · Kitchen planning |
| Ποια διάταξη ταιριάζει στον χώρο σας; · Διάταξη | Which layout fits your space? · Layout |
| Με νησίδα · Γραμμική · Γωνιακή · Σε σχήμα Π · Όλες | Island · Linear · Corner · U-shaped · All |
| Δείτε τις συνθέσεις · Όλες οι συνθέσεις | View compositions · All compositions |
| Στην έκθεση · Πού πίνετε τον πρώτο καφέ της ημέρας; | In the showroom · Where do you have your morning coffee? |
| Έχετε ήδη κάτοψη; · Ζητήστε ραντεβού | Have a floor plan? · Request an appointment |
| Συνθέσεις · Πόρτες και υλικά | Compositions · Doors and materials |
| Ριγέ σατινέ γυαλί · Φινιρίσματα πόρτας και σκελετού | Ribbed satin glass · Door and cabinet finishes |
| Ενδεικτικές διαστάσεις μονάδων · Όλες οι διαστάσεις σε mm | Example cabinet dimensions · All measurements in mm |
| Μονάδα · Ύψος · Βάθος · Πλάτη · Βάση | Cabinet · Height · Depth · Widths · Base |
| Κατάλογος και χρωματολόγιο · Ζητήστε τον κατάλογο PDF · Ζητήστε το χρωματολόγιο PDF | Catalogue and colour chart · Request the PDF catalogue · Request the PDF colour chart |
| Προηγούμενη σύνθεση · Επόμενη σύνθεση | Previous composition · Next composition |
| Προηγούμενη φωτογραφία · Επόμενη φωτογραφία | Previous photograph · Next photograph |
| Μεγέθυνση φωτογραφίας · Πλήρης εικόνα | Enlarge photograph · Full view |
| Αγγίξτε τα σημεία για να δείτε τα υλικά. | Select a point to explore the materials. |
| Πόρτα · Υλικά πορτών · Πάγκος εργασίας · Πάγκος πρωινού | Door · Door finishes · Worktop · Breakfast counter |
| Υλικά και λεπτομέρειες · Όλα τα φινιρίσματα · Δείτε επίσης | Materials and details · All finishes · Explore further |
| Αποθήκευση · Λίστα · Στη λίστα | Save · Save · Saved |
| Αναζήτηση στις κουζίνες · Μοντέλο, διάταξη ή υλικό | Search kitchens · Model, layout or material |

Preview-only messages cover the local search results, empty list, unavailable sections and simulated enquiry. Use the existing shared UI and its translations in production.

## 6. Needs a field

- Afoi Deli should approve the concise introduction, floor-plan questions, invitation, per-room observations and short material lines in both languages. These are editorial suggestions grounded in the records. The website must keep the maker’s technical evidence separate from our advice.
- Each material marker needs a reviewed image identity, x and y percentages, a link to a specific legend item and a short localized name. Recheck or remove points if the crop changes. No unverified visual recognition. In 3 and 3.1 the paired door finishes are listed together.
- Category cover order and portrait associations need editorial selection. All room photographs in this proposal come from the Scavolini catalogue. The images named after the nine numbers match the product cards. Garden and arch correspond to the collection card and editorial view. Joinery is the documented Pecan Ash and Space Black detail on page 15 of the catalogue, listed in the collected pages file. Table is the approved Poetica 5 view on page 68. The four door close-ups use the existing kitchen proposal images. Map these to the production store with their own asset IDs and rights before launch. The review files are local WebP derivatives.
- Handle absent images with the frame’s localized dot grid, omit unusable reference views, and keep numeric dimensions and finishes tied to evidence. Keep PDF requests on the existing document keys. No new booking service.

## 7. Rules this changes

- **v2 (D-131)**. Follow the built header, typography, paper and ink, spacing, motion, showroom footer and enquiry band. Extend the home and category photograph treatment with contrast gradients to the Kitchens cover. The paired editorial image is a composition of two views. The small plan symbols are schematic navigation aids with text labels, without dimensions. Some display and spacing sizes are local to the proposal.
- **Catalogue category, Kitchens only.** Replace the general listing opener and tabbed catalogue with a linked room, model feature, planning guide and invitation. Other categories are unaffected.
- **Kitchen collection, D-196 to D-198.** Retain the trail, maker, layout grouping, doors, finishes, cabinet examples, documents and request band. Replace the split opener with a title and short introduction. Start on All. Use direct links from the door close-ups. The grid moves full legends and specific appointment actions to the individual pages. The local saved list is limited to products. Moodboards stay unchanged.
- **Composition.** A proposed kitchen-specific presentation occupies the existing product URL. Confirm the route handler during the build. No change to tile product sheets or the generic families. The appointment names the composition. All controls in the frame are represented for the preview. Production keeps the shared menu, universal search, brand page, saved list, enquiry validation and consent.
- No change proposed to accessibility or search requirements. Use native choices, visible focus, meaningful labels, no autoplay and reduced motion. Provide explicit link destinations and server-rendered facts throughout.

## 8. Questions for the owner

Does the showroom team want visitors to bring a floor plan as the first invitation? The design uses the existing appointment request and makes no promise of a specific appointment time.

## 9. Not checked

- The proposal was checked in Chromium at 320, 375, 390, 760, 768, 1024, 1051, 1440 and 1920 px across the 22 localized pages. The two language journeys at 390 and 1440 covered filtering, language changes, marker magnification, Escape, the large photograph, saving, search, the menu, document requests and a local enquiry preview. The gallery and a composition also exposed their facts without script. Screens were captured under reduced motion.
- No physical iPhone, Safari, assistive technology or full WCAG audit. No WordPress deployment, indexing, mail delivery, live booking, changes to theme files or lock updates. The static review contains only the kitchen journey, a small linked Scavolini overview and both showrooms. Other destinations are identified as outside the preview. Saved items are browser-local.
