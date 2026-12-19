# Afoi Deli Floor + Bath · Material studies

## 1. Summary

A viewing concept for the frame family, starting from the Greek and English home pages on main at fae964a. GPT, 19 December 2026.

Orfeas asked for “a recreation of our website (with not too much data) just for viewrship, with an absolutely new iteration of the functions and aesthetic”. This proposal keeps the two original wordmarks, Manrope, manufacturer imagery and the product-only plus. A new serif, an interactive room photograph and a work surface for samples change how a visitor explores the range.

Run `npm run preview`, then open [/proposals/frame/](http://localhost:3205/proposals/frame/) or [the English version](http://localhost:3205/proposals/frame/en.html). The standard WordPress preview still shows the existing theme. The separate private preview mirrors the image files locally.

![Desktop, Greek](screens/desktop-el.jpg)

![Phone, Greek](screens/phone-el.jpg)

![Phone, English](screens/phone-en.jpg)

![Basin and cabinet, English](screens/itaca-en.jpg)

## 2. The visitor

Someone furnishing a bathroom may recognise a room they like before they know a model name. Start at the tap in the room. Open the collection, choose a finish and keep the specific product. A visitor carrying a product reference can use Search immediately.

**Main action.** Save a selected product with its dimensions and finishes. A quote draft can include that product or a whole saved list.

## 3. Sections in reading order

| Section | Visitor question | Content and source | When missing | Phone |
| --- | --- | --- | --- | --- |
| Header and menu | Where can I go? | Two supplied wordmarks, localised labels, eight collection and brand names, showrooms, search, saved count | Only selected records appear | Compact controls and a full-width panel |
| Featured rooms | What fittings or surfaces can I explore here? | Manual slideshow of Nostromo, Lunaris, Itaca and Poetica from collection media and the kitchen opener. A hotspot leads to the relevant collection, without assigning a particular article to the scene | A missing picture gets a pending treatment. Use a slide only when the room image is verified | Focal crops, swipe and two buttons |
| Collections | What do you carry? | Eight cards with collection name, brand, category and room or product photography. Category links and two viewing modes | Unrepresented categories stay out of the preview | Two columns or rows and a horizontally scrollable filter strip |
| Product view | Which reference should I request? | One focused selection per collection using product type, finishes, gallery, formats, key facts and codes. An alternate route from the menu, search, a room or a card | Show the finish sample if that is all the record supports. Never tint the original photograph | Compact image and a fixed-in-view action row with an image shortcut when needed |
| Material pairings | Will the four finishes work together visually? | Selected Lunaris tile, Itaca basin and cabinet, Nostromo mixer. Sample images come from actual options. Visitors can change a sample or shuffle the four, inspect a product, then save three products together | Omit unsourced swatches. Visual comparison alone makes no claim of installation compatibility | The sample group stays above the choices while scrolling |
| Showrooms and footer | Where can I see the materials? | Both records under content/showrooms, with name, address, maps, phones, email and hours. Photographs from the theme | Omit unavailable fields in a build | Equal sections, one per showroom, with opening hours disclosures |
| Saved list and contact | Can I bring the same choices to a conversation? | Browser-local list with optional project name. Reopen, remove, copy, print, or start a draft. General contact and showroom visits do not inherit the list | Empty list links to collections. A copy action is available without a mail client | Full-width native dialog |

### Records used

| Maker | Collection | Scope of this preview |
| --- | --- | --- |
| Ceramica Sant’Agostino | Lunaris | Four colours and 36 valid base tile references from the collection's formats and surfaces. Plissè is restricted to 60 × 120 cm. No trims |
| Ceramica Cielo | Itaca | Floor or suspended cabinet, 128 or 87 cm actual cabinet width. The 87 cm cabinet is the manufacturer's 90 model. Nine basin and seven cabinet finishes from the four washbasin cabinet records |
| Scavolini | Poetica | Compositions 1, 2 and 4, with distinct rooms, doors and handles |
| Fantini | Nostromo | E904WF with eleven documented finishes. Chrome has a cut-out and Matt Gun Metal PVD has a campaign detail. Other choices use the actual metal sample |
| Florim | SensiTerre | Cubo decor 781840 and 781841 |
| Effe | Yoku | Yoku SH sauna, hammam and shower |
| Tubes | Terre | Electric h.140 and five finish references. The colour code identifies the finish |
| Zucchetti | Octo X | ZOX5760.X and ZOX5760.XP21 with separate photographs |

## 4. Search and answers

The page has one visually hidden H1 naming Afoi Deli, tiles, bathrooms, kitchens and Athens. The home sequence is H2 featured collection name, H2 Collections with H3 collection names, H2 Material pairings, H2 Showrooms with H3 Peristeri and Kolonaki. In the detail state the active collection H2 and More collections H2 take the place of the home sections. Dialogs have accessible names.

| Question | Answer location and record | Present before JavaScript? | Missing answer |
| --- | --- | --- | --- |
| Who makes it? | Slide, card and product heading, from brand and name | Yes | Omit the record |
| Which finishes and sizes are valid? | Finish groups, gallery thumbnails and format table from the product or collection | Yes, in the HTML. Routing, active state and constraints need script | Suppress unavailable combinations |
| Can I see that exact combination? | Product gallery, images linked to variants and sample labels | Original images and labels are in HTML. Active images change with script | Distinguish sample from product photo. No synthetic recolouring |
| Which article will I receive a quote for? | Selected reference and named finishes from the record | Codes live in the markup and embedded format mapping. The summary is computed | Use model and chosen parameters if a code is unavailable |
| Where can I visit? | Showrooms from name, address, hours, phones, maps and email | Yes | No invented contact data |
| How much does it cost and when is it available? | Ask the showroom | No price or availability asserted | Draft an enquiry |

Room alt text describes the visible setting and product family. Detail images identify the product or the documented finish. Repeated swatches with adjacent labels and logos inside named links have empty alt text. The showroom images identify their location.

Both documents are noindex. The small catalogue uses fragments, local search and in-page product states. A production implementation should use the existing server-rendered, localised page addresses, titles, canonical and language links and product identifiers. This review does not change indexing or redirect rules.

## 5. What changed and why

The first screen gives a single room space to breathe. The collection name is the headline. A centred wordmark keeps the browsing and project controls in predictable positions. Dense rows help someone looking up a known name. Pairings turns inspection into a concrete list a showroom can discuss.

| Greek | English |
| --- | --- |
| Μενού · Αναζήτηση · Λίστα · Εκθέσεις | Menu · Search · Saved · Showrooms |
| Δείτε τη συλλογή · Προηγούμενη συλλογή · Επόμενη συλλογή | Explore collection · Previous collection · Next collection |
| Συλλογές · Όλες · Πλακάκια · Μπάνιο · Μπαταρίες · Κουζίνες · Wellness · Θέρμανση | Collections · All · Tiles · Bath · Taps · Kitchens · Wellness · Heating |
| Πλέγμα · Σειρές · Άλλες συλλογές | Grid view · List view · More collections |
| Συνδυασμοί υλικών · Συνδυάστε τα υλικά · Άλλος συνδυασμός | Material pairings · Pair the materials · Try another pairing |
| Πλακάκι · Νιπτήρας · Έπιπλο · Μπαταρία | Tile · Basin · Cabinet · Tap |
| Χρώμα · Επιφάνεια · Διάσταση · Φινίρισμα · Φινίρισμα επίπλου · Σύνθεση | Colour · Surface · Size · Finish · Cabinet finish · Composition |
| Τεχνικά στοιχεία · Κωδικός · Όλοι οι κωδικοί | Specifications · Reference · All references |
| Προσθήκη · Στη λίστα · Προσθήκη 3 προϊόντων · Δείτε τη λίστα | Save to list · Saved · Save 3 products · View list |
| Όνομα έργου (προαιρετικό) · Προβολή επιλογής · Αντιγραφή λίστας · Εκτύπωση | Project name (optional) · View selection · Copy list · Print |
| Επικοινωνία · Ωράριο · Κλείστε ραντεβού · Ζητήστε προσφορά | Contact · Opening hours · Arrange a visit · Request a quote |
| Προσφορά · Δείγματα · Πληροφορίες · Ραντεβού στην έκθεση | Quotation · Samples · Information · Showroom visit |
| Προεπισκόπηση email · Δημιουργία email · Αντιγραφή κειμένου | Preview email · Create email draft · Copy message |
| Αποτελέσματα · Μεγέθυνση · Κλείσιμο · Αφαίρεση | Results · Enlarge · Close · Remove |

## 6. Needs a field

Afoi Deli would choose the featured rooms, their order, focal points, hotspot coordinates and associated collection. Afoi Deli would also curate compatible visual sample groups and defaults. Suppliers would provide additional exact finish photographs and any installation constraints. No new fields, compatibility claims or sample specifications were entered into the WordPress system.

## 7. Rules this changes

This is an isolated alternative to the frame lock. No lock is changed or approved by this branch.

- The frame and home sections in D-119, D-120 and D-124 would need review for the centred logo, icon placement, manual carousel, image hotspots, reduced index, samples and consolidated showroom footer. The complete category, brand, space and services directories remain on the existing site.
- The one-typeface rule becomes Manrope for reading and Noto Serif Display for headings. The included Latin and Greek subset is under the SIL Open Font License in ofl.txt. The proposal experiments with its own spacing, display sizes, image proportions, circular carousel controls, sample shadows and a neutral shaded sample surface.
- D-125 remains in force for saving. The board saves three concrete choices and never a collection. The prototype uses an isolated storage key and copy/print instead of the full grouping and share workflow. It does not import the existing website list.
- The separate search, tile, tap, sanitary and product templates stay untouched. Compact in-page selectors test an alternative to navigating among all their pages. The demo uses a draft email in place of server submission. The saved project name and draft stay with the browser until a visitor chooses to share them.
- Picture store paths are used for catalogue media. The small P5 photograph is the Fantini campaign detail for E904WF from the existing project imagery. The private preview uses cached supplier assets, including original JPEG equivalents for some converted files. No generated room images or invented product details.

## 8. Questions for the owner

- Is the full-room opener useful enough to replace the current multi-category first screen?
- Would visitors use the sample board earlier in their visit, or after looking at individual products?

## 9. Not checked

The browser review covered 350, 390, 768 and 1440 CSS pixel layouts, both languages, mobile product controls, search by reference and keyboard selection, view switching, valid tile sizes, product images, retained language choices, add and removal, plus the content of a three-product enquiry draft. Full-page screenshots were assembled from viewport captures at their stated layout widths with eager image loading and fixed opener heights.

Physical touch devices, Safari, Firefox, assistive technology, printing, external mail clients, every possible combination, disabled scripting, remote image delivery from the GitHub version and production performance remain unverified. No email was sent. The existing WordPress theme, data, scripts, locks and production site are unchanged.
