# Afoi Deli Floor + Bath · Material studies

## 1. Summary

A viewing concept for the frame family, starting from the Greek and English home pages on main at fae964a. GPT, 19 December 2026.

Orfeas asked for “a recreation of our website (with not too much data) just for viewrship, with an absolutely new iteration of the functions and aesthetic”. In the second pass he asked to “fix the typography to be the same as the original website”, keep the header, use category photography across the first screen, expand material combinations, restore the homepage brand index and detailed menu, add rooms to tiles, simplify tap finishes and preserve different paths through the range.

The current brief is “Can we make it so that I can pick products from different collections and brands across the website and configure their finishes directly on the board?” Open [Material pairings](http://localhost:3205/proposals/frame/en.html#pairings) and select the ceramic sample to adjust the basin and furniture separately. Add a product from the catalogue or a saved configuration, then compare the two boards.

This revision uses the theme's original Manrope, paper and ink colours, two original wordmarks, manufacturer imagery and the product-only plus. It keeps eight sample collections, with six category entry points and 25 brands in the index.

Run `npm run preview`, then open [/proposals/frame/](http://localhost:3205/proposals/frame/) or [the English version](http://localhost:3205/proposals/frame/en.html). The standard WordPress preview still shows the existing theme. The separate private preview mirrors the image files locally.

![Desktop, Greek](screens/desktop-el.jpg)

![Phone, Greek](screens/phone-el.jpg)

![Phone, English](screens/phone-en.jpg)

![Basin and cabinet, English](screens/itaca-en.jpg)

![Select a sample to edit the basin and cabinet, English](screens/studio-en.jpg)

![Pick from the catalogue or saved list, English](screens/picker-en.jpg)

![Compare material boards, English](screens/boards-en.jpg)

## 2. The visitor

Someone furnishing a bathroom can begin with a category, select a look or installation, and open a collection. They can look through room photographs or compare finishes before deciding which products to bring to a showroom. Visitors carrying a product reference can use Search immediately.

**Main action.** Choose products across brands and edit their finishes together. Save the exact variants or prepare a quote draft for the current board.

## 3. Sections in reading order

| Section | Visitor question | Content and source | When missing | Phone |
| --- | --- | --- | --- | --- |
| Header and menu | Where can I go? | Two supplied wordmarks, products and spaces from site navigation, collection names, installation and aesthetic paths, showrooms, contact, search, saved count | The eight other categories offer an information draft with the category named | Compact controls and a full-width panel with accordions |
| Categories | What materials are available? | Full-height manual sequence for bathroom, tiles, taps, kitchens, wellness and radiators. The theme supplies the opening photographs except the SensiTerre room from Florim. Each link opens a category | Only categories with working examples have slides | Focal crops, swipe and two buttons |
| Collections | How do I find the right kind of product? | Eight collection cards using maker, collection, category and supplied photographs. Select a collection, tile look, mounting type or kitchen layout. A breadcrumb carries the active path to the detail view | Show only evidenced options. A single result has a short introduction | Two columns or rows and a horizontal category rail, then a single column inside a category |
| Product view | Which reference should I request? | Product type, finishes, gallery, formats, key facts and codes. Lunaris has five setting photos and SensiTerre has two. Selecting a room leaves product choices intact. The tap selector shows one chosen finish, with search, PVD and photo filters where applicable | Label sample-only finishes and keep the original photograph. SensiTerre settings identify Sabbia and Listel Rosato separately from the Cubo selection | Compact gallery and an Add to board action above Save and Request a quote |
| Material pairings | Do these finishes look good together? | All eight collections use the same product fields as their detail views. Select a sample or product row to edit it. Two browser-local boards keep independent selections. Lunaris, Itaca and Nostromo are the starting suggestion. Enlarge, pin finishes, shuffle, compare, save or prepare a quote | Leave the collection photo in place with a note where finish photography is missing. An empty board offers the catalogue. A visual pairing does not claim installation compatibility | Sticky samples above one expanded editor. Both boards stay side by side in Compare |
| Product picker | How do I add a second brand or change a product? | Search products, brands, collections or references. Filter by category or saved variants. Each product page and saved selection offers a destination and indicates an existing match or change. Replace an item in place, remove one or clear the board with an undo option | Exclude duplicates from replacements. Explain empty results and empty saved lists | Full-width chooser and compact rows |
| Brands | Do you work with this maker? | Six logos from the theme, an expandable searchable A–Z list from home.brands and the brand records | Eight names link to a preview collection. The other seventeen open a named information draft | Two rows of logos and a single list |
| Showrooms and footer | Where can I see the materials? | Both records under content/showrooms, with name, address, maps, phones, email and hours. Photographs from the theme | Omit unavailable fields in a build | Equal sections, one per showroom, with opening hours disclosures |
| Saved list and contact | Can I bring the same choices to a conversation? | Browser-local list with optional project name. Reopen, remove, copy, print, or start a draft. General contact and showroom visits do not inherit the list | Empty list links to collections. A copy action is available without a mail client | Full-width native dialog |

### Records used

| Maker | Collection | Scope of this preview |
| --- | --- | --- |
| Ceramica Sant’Agostino | Lunaris | Four colours and 36 valid base tile references from the collection's formats and surfaces. Plissè is restricted to 60 × 120 cm. No trims |
| Ceramica Cielo | Itaca | Floor or suspended cabinet, 128 or 87 cm actual cabinet width. The 87 cm cabinet is the manufacturer's 90 model. Nine basin and seven cabinet finishes from the four washbasin cabinet records |
| Scavolini | Poetica | Compositions 1, 2 and 4. The board uses their Scavolini door details in Pecan Ash, Rice Ash and Iron Grey Ash respectively |
| Fantini | Nostromo | E904WF with eleven documented finishes. Chrome has a cut-out and Matt Gun Metal PVD has a campaign detail. Other choices use the actual metal sample |
| Florim | SensiTerre | Cubo decor 781840 and 781841 |
| Effe | Yoku | Yoku SH sauna, hammam and shower. Eight documented wood and stone pairs and an unspecified option. The room photo stays fixed |
| Tubes | Terre | Electric h.140 and five finish references. The colour code identifies the finish. The room photo stays fixed |
| Zucchetti | Octo X | ZOX5760.X and ZOX5760.XP21 with separate photographs |

## 4. Search and answers

The page has one visually hidden H1 naming Afoi Deli, tiles, bathrooms, kitchens and Athens. The home sequence is H2 category name, H2 Collections with H3 collection names, H2 Material pairings, H2 Brands and H2 Showrooms with H3 Peristeri and Kolonaki. In the detail state the active collection H2, optional room gallery H3 and More collections H2 take the place of the home sections. Dialogs have accessible names.

| Question | Answer location and record | Present before JavaScript? | Missing answer |
| --- | --- | --- | --- |
| What can I browse? | Category slides and menu using navigation categories and sample product attributes | Yes, with interactive filtering | Offer a category enquiry where needed |
| Who makes it? | Brand index, card and product heading, from brand and name | Yes | Omit the record |
| Which combinations did I like? | Material boards from the product finish options and local product keys | The products and options are in HTML. The board and comparison need script | Use validated defaults if local choices cannot be read |
| Which finishes and sizes are valid? | Finish groups, gallery thumbnails and format table from the product or collection | Yes, in the HTML. Routing, active state and constraints need script | Suppress unavailable combinations |
| Can I see that exact combination? | Product gallery, images linked to variants and sample labels | Original images and labels are in HTML. Active images change with script | Distinguish sample from product photo. No synthetic recolouring |
| Which article will I receive a quote for? | Selected reference and named finishes from the record | Codes live in the markup and embedded format mapping. The summary is computed | Use model and chosen parameters if a code is unavailable |
| Where can I visit? | Showrooms from name, address, hours, phones, maps and email | Yes | No invented contact data |
| How much does it cost and when is it available? | Ask the showroom | No price or availability asserted | Draft an enquiry |

Room alt text describes the visible setting and product family. Detail images identify the product or the documented finish. Repeated swatches with adjacent labels and logos inside named links have empty alt text. The showroom images identify their location. Each interactive sample button names the product and selection. Its image has empty alt text. In compare and zoom the image itself carries the product and finish.

Both documents are noindex. The small catalogue uses fragments, local search and in-page product states. A production implementation should use the existing server-rendered, localised page addresses, titles, canonical and language links and product identifiers. This review does not change indexing or redirect rules.

## 5. What changed and why

The first screen introduces one category at a time. A centred wordmark keeps browsing and project controls in predictable positions. The menu exposes category, space, type and collection routes. The tap page keeps the selected finish visible as catalogues grow. Room captions distinguish installation examples from the chosen article. A visitor can keep one configuration per product on each board and compare two versions of the same product across A and B.

- Opening or configuring a product page leaves both boards alone until the visitor chooses Add or Update. Opening the product from the board restores its exact choices.
- The board reuses product options and checks valid references, including the Lunaris surface and size restriction. Itaca has independent basin and cabinet pins. Pins apply to suggested palettes and shuffling. A visitor can still change a pinned material directly.
- The original four samples overlap when the starting trio is together. Other sets adapt to the number of samples. Sand, Olive and Graphite are suggestions for the products already chosen.
- Saving copies the current variants to the list. Editing the board later leaves those saved choices intact. The board quote action includes only that board's products. The brand directory shows a result count only during a search.

| Greek | English |
| --- | --- |
| Μενού · Αναζήτηση · Λίστα · Εκθέσεις | Menu · Search · Saved · Showrooms |
| Δείτε την κατηγορία · Προηγούμενη κατηγορία · Επόμενη κατηγορία · Δείτε τη συλλογή | Explore category · Previous category · Next category · Explore collection |
| Προϊόντα · Χώροι · Άλλες κατηγορίες · Ρωτήστε μας | Products · Spaces · More categories · Ask us |
| Μπάνιο · Δάπεδα και τοίχοι · Κουζίνα · Εξωτερικοί χώροι | Bathroom · Floors and walls · Kitchen · Outdoor |
| Φυσικά υλικά · Έπιπλα μπάνιου · Καθρέπτες · Καμπίνες ντους · Παρκέ · Πάνελ τοίχου · Σκίαστρα · Αξεσουάρ | Natural materials · Bathroom furniture · Mirrors · Shower enclosures · Parquet · Wall panels · Sunbreaks · Accessories |
| Αισθητική · Όψη μαρμάρου · Τερακότα | Look · Marble look · Terracotta |
| Τοποθέτηση · Επιτραπέζια · Εντοιχισμένη · Κρεμαστό · Δαπέδου | Installation · Deck-mounted · Wall-mounted · Suspended · Floor-standing |
| Διάταξη · Με νησίδα · Γραμμική · Τύπος · Σάουνα και χαμάμ · Ηλεκτρικά | Layout · With island · Linear · Type · Sauna and hammam · Electric |
| Η συλλογή στον χώρο · φωτογραφίες · Προηγούμενη φωτογραφία · Επόμενη φωτογραφία | In the room · photos · Previous photo · Next photo |
| Φινιρίσματα · Όλα τα φινιρίσματα · Όνομα ή κωδικός · Όλα · Με φωτογραφία · Μόνο δείγμα · Επαναφορά | Finishes · All finishes · Finish name or code · All · Tap photos · Sample only · Clear filters |
| Σύνθεση A/B · Σύγκριση · Σύγκριση συνδυασμών · Επιλογή A/B · Κλείδωμα | Board A/B · Compare · Compare pairings · Choose A/B · Lock |
| Προσθήκη σε σύνθεση · Δείτε τη σύνθεση · Επιλογή σύνθεσης · Προσθήκη προϊόντος | Add to board · View board · Choose a board · Add product |
| Προϊόν, brand ή συλλογή · Αναζήτηση προϊόντος · Κατηγορία · Κατηγορίες | Product, brand or collection · Find products · Category · Categories |
| Προσθήκη · Προβολή · Ενημέρωση · Στη σύνθεση · Νέα σύνθεση | Add · View · Update · On board · Start fresh |
| Προϊόν · Αντικατάσταση · Αλλαγή · Αναίρεση · Μεγέθυνση σύνθεσης | Product · Replace · Edit or Replace · Undo · Enlarge board |
| Η σύνθεση ενημερώθηκε · Η σύνθεση άδειασε · Αφαιρέθηκε · Κενή σύνθεση | Board updated · Board cleared · Removed · Empty board |
| Ξύλο και πέτρα · Χωρίς επιλογή · Αλλαγή αποχρώσεων · Κλείδωμα στις προτάσεις | Wood and stone · Unspecified · Shuffle finishes · Lock when shuffling |
| Η λίστα σας είναι άδεια. · Δεν βρέθηκαν διαθέσιμα προϊόντα. | Your saved list is empty. · No matching products. |
| Συνδυάστε προϊόντα από διαφορετικά brands. Αγγίξτε ένα δείγμα για να αλλάξετε το φινίρισμα. | Mix products from different brands. Select a sample to edit its finish. |
| Μία εκδοχή κάθε προϊόντος ανά σύνθεση. Δοκιμάστε άλλη απόχρωση στη δεύτερη σύνθεση. | Each board holds one version of a product. Use the other board to try a different finish. |
| Προσθέστε ένα προϊόν από τον κατάλογο ή τη λίστα σας. | Add a product from the catalogue or your saved list. |
| Η φωτογραφία δείχνει τη συλλογή και παραμένει ίδια σε όλα τα φινιρίσματα. | The collection photo stays the same for every finish. |
| Το δείγμα δείχνει την ξύλινη πόρτα της σύνθεσης. | The sample shows the wooden door for this composition. |
| Άμμος · Ελιά · Γραφίτης | Sand · Olive · Graphite |
| Brands · Ευρετήριο A–Z · Αναζήτηση brand · Ερώτηση | Brands · Index A–Z · Search brands · Ask |
| Συλλογές · Όλες · Πλακάκια · Είδη υγιεινής · Μπαταρίες · Κουζίνες · Wellness · Καλοριφέρ | Collections · All · Tiles · Sanitary ware · Taps · Kitchens · Wellness · Radiators |
| Πλέγμα · Σειρές · Άλλες συλλογές | Grid view · List view · More collections |
| Συνδυασμοί υλικών | Material pairings |
| Πλακάκι · Νιπτήρας · Έπιπλο · Μπαταρία | Tile · Basin · Cabinet · Tap |
| Χρώμα · Επιφάνεια · Διάσταση · Φινίρισμα · Φινίρισμα επίπλου · Σύνθεση | Colour · Surface · Size · Finish · Cabinet finish · Composition |
| Τεχνικά στοιχεία · Κωδικός · Όλοι οι κωδικοί | Specifications · Reference · All references |
| Προσθήκη · Στη λίστα · Στη λίστα (3) · Δείτε τη λίστα | Save to list · Saved · Save to list (3) · View list |
| Όνομα έργου (προαιρετικό) · Προβολή επιλογής · Αντιγραφή λίστας · Εκτύπωση | Project name (optional) · View selection · Copy list · Print |
| Επικοινωνία · Ωράριο · Κλείστε ραντεβού · Ζητήστε προσφορά | Contact · Opening hours · Arrange a visit · Request a quote |
| Προσφορά · Δείγματα · Πληροφορίες · Ραντεβού στην έκθεση | Quotation · Samples · Information · Showroom visit |
| Προεπισκόπηση email · Δημιουργία email · Αντιγραφή κειμένου | Preview email · Create email draft · Copy message |
| Αποτελέσματα · Μεγέθυνση · Κλείσιμο · Αφαίρεση | Results · Enlarge · Close · Remove |

## 6. Needs a field

Afoi Deli would choose the featured categories, their order, focal points, product groupings and featured makers. Afoi Deli would curate the initial pairings, material locks and defaults. Suppliers would provide additional exact finish photographs and any installation constraints. No new fields, compatibility claims or sample specifications were entered into the WordPress system.

## 7. Rules this changes

This is an isolated alternative to the frame lock. No lock is changed or approved by this branch.

- The frame and home sections in D-119, D-120 and D-124 would need review for the centred logo, icon placement, manual category carousel, menu, reduced collection set, brand index, materials and consolidated showroom footer. Core WordPress directories and services stay unchanged.
- The proposal uses the original Manrope files from 300 to 700, the theme's display tracking and its paper, secondary paper, charcoal, muted, line and image-background values. The previous heading font is removed. It retains experimental section spacing, image proportions, circular carousel controls, sample shadows and a shaded material surface.
- D-125 remains in force for saving. The board saves each configured product separately. Collection cards remain free of save actions. The prototype uses an isolated storage key and copy/print instead of the full grouping and share workflow. It does not import the existing website list.
- The separate search, tile, tap, sanitary and product templates stay untouched. Compact in-page selectors test an alternative to navigating among all their pages. The demo uses a draft email in place of server submission. The saved project name and draft stay with the browser until a visitor chooses to share them.
- Picture store paths are used for catalogue media. Three supplier door photographs come from the project’s Poetica asset inventory and are bundled alongside the proposal. The small P5 photograph is the Fantini campaign detail for E904WF from the existing project imagery. The private preview uses cached supplier assets, including original JPEG equivalents for some converted files. No generated room images or invented product details.

## 8. Questions for the owner

- Which category should open the site by default? Bathroom leads in this version.
- Should the two boards eventually belong to named projects across devices? This preview keeps them in the current browser.

## 9. Not checked

The revision was reviewed in Chromium at 350, 390, 768 and 1440 CSS pixel layout widths. Checks included the full-height opening, Greek and English paths, marble and mounting filters, Lunaris size restriction and room navigation, SensiTerre keyboard gallery, both tap selectors, language change after choosing chrome, pinning a finish, switching presets, comparing boards, saving three products and a named brand draft. The phone and desktop home screenshots combine viewport captures with eager image loading and a fixed opener height of 844 and 900 pixels respectively. Both documents have unique IDs and matching local links. This pass also covered adding all eight collections, finding Zucchetti by brand, adding a saved variant to the second board, different tap finishes across A and B, cabinet and basin editing, changing the kitchen door, changing Yoku and Terre, preserving a pin through both preset and shuffle, replacing a mixer with Florim, removing and undoing, clearing and restoring a board, reloading local selections, and checking a five-product quote draft against the chosen references. The 77 existing assets and three additional door images are present in the private preview.

Physical touch devices, Safari, Firefox, assistive technology, a full keyboard and reduced-motion review, printing, external mail clients, every possible combination, disabled scripting, remote image delivery from the GitHub version and production performance remain unverified. No email was sent. The existing WordPress theme, data, scripts, locks and production site are unchanged.
