# Afoi Deli Floor + Bath · Material studies

## 1. Summary

A viewing concept for the frame family, starting from the Greek and English home pages on main at fae964a. GPT, 19 December 2026.

Orfeas asked for “a recreation of our website (with not too much data) just for viewrship, with an absolutely new iteration of the functions and aesthetic”. In the second pass he asked to “fix the typography to be the same as the original website”, keep the header, use category photography across the first screen, expand material combinations, restore the homepage brand index and detailed menu, add rooms to tiles, simplify tap finishes and preserve different paths through the range.

Orfeas then asked for products from different collections and brands with finish editing directly on the board. He also asked to “drag the materials around, resize them and overlap them freely, like an actual material moodboard”, allow “the same product in different finishes on the same board” and “make the product itself visible for the taps”.

In the fifth pass Orfeas asked for “just plug and play with different materials”, including cutouts for individual tiles. He requested browsing by category or feel, a family gallery below the hero and “Είδη Υγιεινής” as the opening category.

Orfeas asked to “Take the brand section of the home page and the brand page itself from the previous website design” and said “i liked the rolling brand ribbon better.”

Orfeas asked to “make all the collections we have under each brand available in the material configurator as well”, “keep it as simple and visual as it is now” and “make it like a scrapper rule”. He requested a separate “Moodboards” page and the original homepage section back. For the scraper he chose “Keep it in the design handover for Claude”.

Open [Moodboards in Greek](http://localhost:3205/proposals/frame/#moodboards) or [Moodboards in English](http://localhost:3205/proposals/frame/en.html#moodboards). Try Florim → Earthtech → Desert Flakes, duplicate it and choose Carbon Ground. Then try Inda → Testadura or search for a finish such as “Veloce gold”. The gallery offers every one of the 180 collections on the 22 brand profiles. The other three directory names have no collections in this catalogue.

The homepage goes from the product families to the original company section, then to the rolling brand ribbon. Start at the [homepage ribbon](http://localhost:3205/proposals/frame/#partners). Choose a maker directly or open [All brands](http://localhost:3205/proposals/frame/#brands). The A–Z directory and maker pages follow [the directory design](https://github.com/OrfeasDelis/afoideli-site/pull/75) and [brand profiles](https://github.com/OrfeasDelis/afoideli-site/pull/77). The 22 bilingual introductions match [the approved copy](https://github.com/OrfeasDelis/afoideli-site/pull/78). Try [Florim](http://localhost:3205/proposals/frame/#brands/florim) and [Ceramica Cielo](http://localhost:3205/proposals/frame/#brands/ceramica-cielo).

On the board, choose Add material and try “copper” or “χαλκός”. The mixer appears in that finish. Add a SensiTerre tile, drag it over the marble and change its colour. Expand the board to compare the edges against the surface below.

This revision uses the theme's original Manrope, paper and ink colours, two original wordmarks, manufacturer imagery and the product-only plus. The eight fully configured product examples retain their original options and product pages. The other 172 ranges are visual references. The separate brand directory covers 25 names.

Run `npm run preview`, then open [/proposals/frame/](http://localhost:3205/proposals/frame/) or [the English version](http://localhost:3205/proposals/frame/en.html). The standard WordPress preview still shows the existing theme. The private preview caches the original collection photos and reads most newly added swatches from the project’s media store.

![Desktop, Greek](screens/desktop-el.jpg)

![Phone, Greek](screens/phone-el.jpg)

![Phone, English](screens/phone-en.jpg)

![Directory and Ares preview, Greek](screens/brands-el.jpg)

![Florim and its collection gallery, Greek](screens/florim-el.jpg)

![Earthtech with Lunaris, Itaca and Nostromo, English](screens/studio-en.jpg)

![Expanded Earthtech finish editor, English](screens/full-en.jpg)

![Taps from four brands in the material picker, English](screens/picker-en.jpg)


## 2. The visitor

Someone furnishing a bathroom can begin with a category, select a look or installation, and open a collection. They can look through room photographs or compare finishes before deciding which products to bring to a showroom. Visitors carrying a product reference can use Search immediately.

**Main action.** Choose products across brands and edit their finishes together. Keep visual references on the board. Save individual products or prepare a quote draft for their exact variants.

## 3. Sections in reading order

| Section | Visitor question | Content and source | When missing | Phone |
| --- | --- | --- | --- | --- |
| Header and menu | Where can I go? | Two supplied wordmarks. Category and Feel are the two browse tabs. Showrooms, contact, brands, board and saved list are separate shortcuts. The header retains Search | Eight additional categories open named information drafts | Compact controls and a full-width panel |
| Opening and categories | What is available? | Full-height manual sequence, then six family images with links to sanitary ware, tiles, taps, kitchens, wellness and radiators. The photographs come from the theme and the featured catalogue examples | Only families with working examples have slides and cards. More categories reveals the other eight | Focal crops, swipe and two buttons, then two columns of families |
| Category and feel results | How do I find the right kind of product? | Within a category select a collection, tile look, mounting type or kitchen layout. Feel links across categories to curated finish combinations for marble, terracotta, wood, metal, soft neutrals and dark tones. A breadcrumb takes the visitor back to the chosen path | Mark collection photos and illustrations. Only show options supplied by the records | Single column or list with a category rail |
| Company | Who is Afoi Deli? | The original company statement and figures from the Greek and English homepage sit on charcoal between the category gallery and the moving brand strip | Use the original homepage data for the statement and figures | Stack the statement above the three rows |
| Product view | Which reference should I request? | Product type, finishes, gallery, formats, key facts and codes. Lunaris has five setting photos and SensiTerre has two. Selecting a room leaves product choices intact. The tap selector shows one chosen finish, with search, PVD and photo filters where applicable | Label sample-only finishes and keep the original photograph. SensiTerre settings identify Sabbia and Listel Rosato separately from the Cubo selection | Compact gallery and an Add to board action above Save and Request a quote |
| Moodboards | How do these products look together? | Drag and resize material samples, tile faces and tap cutouts. Overlap, reorder and duplicate them on either board. Edit finishes in place or in the expanded view. The main menu and product navigation both open this page. Compare boards or save the configured products. Each product copy owns its finish pins | Leave the collection photo in place with a note where finish photography is missing. Label simulated tap finishes. An empty board offers the catalogue. A visual pairing makes no claim of installation compatibility | Sticky work surface with size, movement, stacking and copy controls. Expand for a larger canvas and a finish drawer |
| Layout | Can I rearrange one object without disturbing the rest? | Each layer has its own size, position and stacking order. The basin and cabinet are separate layers belonging to one product. A and B store their layouts in this browser. Undo and redo retain up to 50 actions per board during this session | Earlier local boards retain product selections and pins and receive a starting layout. Arrange distributes items on a grid | The same relative positions and proportions are used at every size |
| Material picker | How can I compare finishes? | Search across finish options, colours, product names and brands in Greek or English. Narrow by category, brand or saved variants. Each result adds the pictured choice. Add another creates a copy. Replace and Remove target the selected instance | Explain empty results and offer a reset | Two native selectors above a two-column image grid |
| Homepage brands | Do you work with this maker? | A continuous ribbon on paper follows the editorial order from home.brands, followed by the remaining partners. The marks come from the theme. Each opens its profile. All brands opens the directory | Set names in Manrope when artwork is absent. Ceràmica Ferrés, Quadro and Nicolazzi open named enquiries | Swipe to browse, or pause. With reduced motion all marks form a still grid |
| All brands | What does each maker offer? | The alphabetical directory opens with Cielo’s Ares. Hover or focus to change the preview. Switch to a photographic grid or filter by category and name | A search with no matches offers a reset. Names without a profile still offer an enquiry | The preview moves above the search and index |
| Brand profile | What defines this brand? | A short introduction beside a manually controlled gallery leads to the available collections. Search, switch views, choose a look or filter by family as appropriate for each maker | Single collections use the lead image alone. Eight supported ranges open their product pages. Other collections open a photo, Add to Moodboards and a named enquiry | The introduction precedes the gallery. Browse by swipe or arrows |
| Showrooms and footer | Where can I see the materials? | Both records under content/showrooms, with name, address, maps, phones, email and hours. Photographs from the theme | Omit unavailable fields in a build | Equal sections, one per showroom, with opening hours disclosures |
| Saved list and contact | Can I bring the same choices to a conversation? | Browser-local list with optional project name. Reopen, remove, copy, print, or start a draft. General contact and showroom visits do not inherit the list | Empty list links to collections. A copy action is available without a mail client | Full-width native dialog |

### Collection coverage

The brand templates supply the collection list. One stable collection ID identifies each reference, including collections that appear in both a slideshow and a grid. The separate visual options in the HTML come from collection pages, product records and the supplier image store. The old `#pairings` link still opens the dedicated page.

| Source | Collections | What visitors can use |
| --- | ---: | --- |
| Existing product examples | 8 | Full configuration and exact saved variants |
| Additional collections with samples, close-ups or product imagery | 169 | 1,279 visual choices plus the collection photographs. The choices include detail views and do not imply that every product comes in every finish |
| Antonio Lupi Collage, Antonio Lupi Street and Zebis Smile | 3 | Labelled collection photo until an approved sample becomes available |

The 146 additional tile ranges include 1,033 colour samples from 144 ranges, five Block samples matched by product references in the same Kronos catalogue and a Crush close-up. The unverified Cotto swatch is omitted. For Testadura, the available imagery comes from individual basins. The 35 samples form a collection palette. A specific product still needs its own valid finish set. For Ermes the 32 images come from its collection record.

Three additional mixer outlines follow the supplier photos for Fima Slide, Fima Snap and Zucchetti Veloce. Veloce uses the chrome photo for shading and the supplier sample to illustrate finishes. A label identifies the illustration. Fima and Treemme setting images show the photographed examples. An image in the board never establishes exact finish availability or a shared mounting option.

### Product records used

| Maker | Collection | Scope of this preview |
| --- | --- | --- |
| Ceramica Sant’Agostino | Lunaris | Four colours and 36 valid base tile references from the collection's formats and surfaces. Plissè is restricted to 60 × 120 cm. No trims |
| Ceramica Cielo | Itaca | Floor or suspended cabinet, 128 or 87 cm actual cabinet width. The 87 cm cabinet is the manufacturer's 90 model. Nine basin and seven cabinet finishes from the four washbasin cabinet records |
| Scavolini | Poetica | Compositions 1, 2 and 4. The board uses their Scavolini door details in Pecan Ash, Rice Ash and Iron Grey Ash respectively |
| Fantini | Nostromo | E904WF with eleven documented finishes. On the board, Chrome uses the product cutout. The other ten finishes use the matching Fantini metal sample with light and shadow from the chrome photo. These previews are illustrative |
| Florim | SensiTerre | Cubo decor 781840 and 781841. An SVG outline follows the shared perimeter of the two Florim photos. Each finish retains the original texture |
| Effe | Yoku | Yoku SH sauna, hammam and shower. Eight documented wood and stone pairs and an unspecified option. The room photo stays fixed |
| Tubes | Terre | Electric h.140 and five finish references. The colour code identifies the finish. The room photo stays fixed |
| Zucchetti | Octo X | ZOX5760.X and ZOX5760.XP21 with separate product photos. Each cutout follows the spout and both handles |

## 4. Search and answers

The page has one visually hidden H1 naming Afoi Deli, tiles, bathrooms, kitchens and Athens. The home sequence is H2 category name, H2 Categories with H3 product family names, H2 company statement, H2 Brands and H2 Showrooms with H3 Peristeri and Kolonaki. In the detail state the active collection H2, optional room gallery H3 and More collections H2 take the place of the home sections. Moodboards, the directory and each individual maker have their own H1. Only the active view’s H1 is visible to assistive technology. Collections appear beneath a profile H2 when there are several. Dialogs have accessible names.

| Question | Answer location and record | Present before JavaScript? | Missing answer |
| --- | --- | --- | --- |
| What can I browse? | Category slides and menu using navigation categories and sample product attributes | Yes, with interactive filtering | Offer a category enquiry where needed |
| Who makes it? | Homepage links, directory, maker profiles, cards and product headings | The homepage links and templates are present. Brand routes require script in this proposal | Show the name or a named enquiry |
| Which combinations did I like? | Material boards from brand collections, visual samples and local product keys | The products and options are in HTML. The board and comparison need script | Use validated defaults if local choices cannot be read |
| Which finishes and sizes are valid? | Finish groups, gallery thumbnails and format table from the product or collection | Yes, in the HTML. Routing, active state and constraints need script | Suppress unavailable combinations |
| Can I see that exact combination? | Product gallery, images linked to variants and sample labels | Original images and labels are in HTML. Active images change with script | Distinguish sample from product photo. Label the illustrated Nostromo finishes |
| Which article will I receive a quote for? | Selected reference and named finishes from the record | Codes live in the markup and embedded format mapping. The summary is computed | Use model and chosen parameters if a code is unavailable |
| Where can I visit? | Showrooms from name, address, hours, phones, maps and email | Yes | No invented contact data |
| How much does it cost and when is it available? | Ask the showroom | No price or availability asserted | Draft an enquiry |

Room alt text describes the visible setting and product family. Detail images identify the product or the documented finish. Repeated swatches with adjacent labels and logos inside named links have empty alt text. The showroom images identify their location. Each interactive sample button names the product and selection, including an illustration notice where relevant. Its inner picture is decorative. In comparison the sample is a named image.

Both documents are noindex. The small catalogue uses fragments, local search and in-page product states. A production implementation should use the existing server-rendered, localised page addresses, titles, canonical and language links and product identifiers. This review does not change indexing or redirect rules.

## 5. What changed and why

The ribbon keeps the light background, Brands heading and All brands link from the previous homepage. It moves at one mark every 5.8 seconds and pauses on hover or keyboard focus. A visitor can stop it with the pause button. Only one copy of each link is in the keyboard order. Movement stops offscreen.

The picker reads the same brand templates that drive the profiles. Only the active view is mounted. The picker defers loading sample thumbnails outside the viewport. The menu and footer point to the directory. Browser Back preserves filter choices and the position in the directory or homepage. Profile photos and filters travel with the language link.

The first screen introduces one category at a time. A centred wordmark keeps browsing and project controls in predictable positions. The first gallery offers six product families. The menu groups browsing under Category and Feel. Detailed collection and installation choices appear inside the relevant category. The tap page keeps the selected finish visible as catalogues grow. Room captions distinguish installation examples from the chosen article. A visitor can place any number of copies of a product on the same board and give each copy its own configuration.

- Opening or configuring a product page leaves both boards alone until the visitor chooses Add or Add another. Opening the product from the board restores its exact choices.
- The picker, board, finish editor and comparison show visual choices only. Technical identifiers and dimensions remain on the product page and in saved specifications and enquiry drafts. A newly added item uses the current product selection or its catalogue default for any hidden choices. Check the specification before requesting a quote.
- Both Cubo finishes are transparent around the tile edges. A pointer can reach the layer below. The twelve rectangular Lunaris faces already run to the edges of their images.
- The board reuses product options and checks valid references, including the Lunaris surface and size restriction. Itaca has independent basin and cabinet pins. Pins apply to suggested palettes and shuffling. A visitor can still change a pinned material directly.
- Drag a sample to bring it forward. The lower right handle changes its size proportionally. Use the layer controls for the front or back and the direction pad to reach a precise spot. The keyboard offers arrows for movement, plus and minus for size and square brackets for stacking. The transparent areas around a tap let visitors reach underlying materials.
- The initial composition combines a Lunaris tile, two Itaca samples and a Nostromo mixer. Adding an item looks for open space. Duplication places a copy near the original. Arrange and Undo let a visitor temporarily separate a complicated overlap. Sand, Olive and Graphite suggest finishes for the current products.
- Saving and preparing a quote keep different configurations of the same product distinct and list an identical configuration only once. Editing the board later leaves those saved choices intact. The board quote action includes only that board's products. The directory shows a result count only when searching or filtering.

| Greek | English |
| --- | --- |
| Μενού · Αναζήτηση · Λίστα · Εκθέσεις | Menu · Search · Saved · Showrooms |
| Δείτε την κατηγορία · Προηγούμενη κατηγορία · Επόμενη κατηγορία · Δείτε τη συλλογή | Explore category · Previous category · Next category · Explore collection |
| Κατηγορία · Αισθητική · Άλλες κατηγορίες · Αρχική | Category · Feel · More categories · Home |
| Ξύλο · Μέταλλο · Απαλοί τόνοι · Σκούροι τόνοι | Wood · Metal · Soft neutrals · Dark tones |
| Φυσικά υλικά · Έπιπλα μπάνιου · Καθρέπτες · Καμπίνες ντους · Παρκέ · Πάνελ τοίχου · Σκίαστρα · Αξεσουάρ | Natural materials · Bathroom furniture · Mirrors · Shower enclosures · Parquet · Wall panels · Sunbreaks · Accessories |
| Αισθητική · Όψη μαρμάρου · Τερακότα | Look · Marble look · Terracotta |
| Τοποθέτηση · Επιτραπέζια · Εντοιχισμένη · Κρεμαστό · Δαπέδου | Installation · Deck-mounted · Wall-mounted · Suspended · Floor-standing |
| Διάταξη · Με νησίδα · Γραμμική · Τύπος · Σάουνα και χαμάμ · Ηλεκτρικά | Layout · With island · Linear · Type · Sauna and hammam · Electric |
| Η συλλογή στον χώρο · φωτογραφίες · Προηγούμενη φωτογραφία · Επόμενη φωτογραφία | In the room · photos · Previous photo · Next photo |
| Φινιρίσματα · Όλα τα φινιρίσματα · Όνομα ή κωδικός · Όλα · Με φωτογραφία · Μόνο δείγμα · Επαναφορά | Finishes · All finishes · Finish name or code · All · Tap photos · Sample only · Clear filters |
| Σύνθεση A/B · Σύγκριση · Σύγκριση συνδυασμών · Επιλογή A/B · Κλείδωμα | Board A/B · Compare · Compare pairings · Choose A/B · Lock |
| Προσθήκη σε σύνθεση · Δείτε τη σύνθεση · Επιλογή σύνθεσης · Προσθήκη υλικού | Add to board · View board · Choose a board · Add material |
| Υλικό, χρώμα ή brand · Υλικό ή χρώμα · Αναζήτηση υλικού · Κατηγορίες | Material, colour or brand · Material or colour · Find materials · Categories |
| Προσθήκη · Νέο αντίγραφο · Νέα σύνθεση | Add · Add another · Start fresh |
| Προϊόν · Αντικατάσταση · Αλλαγή · Αναίρεση · Μεγέθυνση σύνθεσης | Product · Replace · Edit or Replace · Undo · Enlarge board |
| Προστέθηκε αντίγραφο · Η σύνθεση άδειασε · Το προϊόν αφαιρέθηκε · Κενή σύνθεση | Copy added · Board cleared · Product removed · Empty board |
| Ξύλο και πέτρα · Χωρίς επιλογή · Αλλαγή αποχρώσεων · Κλείδωμα στις προτάσεις | Wood and stone · Unspecified · Shuffle finishes · Lock when shuffling |
| Η λίστα σας είναι άδεια. · Δεν βρέθηκε υλικό. · Καθαρισμός φίλτρων | Your saved list is empty. · No matching materials. · Clear filters |
| Σύρετε τα υλικά το ένα πάνω στο άλλο. Επιλέξτε ένα δείγμα για να αλλάξετε φινίρισμα ή τραβήξτε τη γωνία του για να αλλάξετε μέγεθος. | Drag materials over one another. Select a sample to edit its finish or drag its corner to resize it. |
| Σύνθεση υλικών · Σύρετε τα δείγματα για να τα μετακινήσετε · Σύρετε για αλλαγή μεγέθους | Material board · Drag samples to arrange them · Drag to resize |
| Αναίρεση · Επανάληψη · Τακτοποίηση · Τακτοποίηση σε πλέγμα | Undo · Redo · Arrange · Arrange in grid |
| Μετακίνηση · Αριστερά · Δεξιά · Πάνω · Κάτω · Σμίκρυνση · Μεγέθυνση | Move · Left · Right · Up · Down · Make smaller · Make larger |
| Στο βάθος · Στο προσκήνιο · Αντίγραφο · Αντίγραφο προϊόντος · Επιλογή φινιρίσματος | Send to back · Bring to front · Duplicate · Duplicate product · Edit finish |
| Η θέση άλλαξε · Το μέγεθος άλλαξε · Ενδεικτική απεικόνιση · Ενδεικτική απόδοση φινιρίσματος | Moved · Resized · Illustration · Illustrative finish |
| Ενδεικτική απεικόνιση με το δείγμα φινιρίσματος της Fantini. | Illustration using the Fantini finish sample. |
| Μετακίνηση με τα βέλη, αλλαγή μεγέθους με συν και πλην, αλλαγή σειράς με αγκύλες. | Use arrow keys to move, plus and minus to resize, and brackets to change the stacking order. |
| Αλλάξτε το φινίρισμα κάθε αντιγράφου ανεξάρτητα. | Each copy can have a different finish. |
| Προσθέστε ένα προϊόν από τον κατάλογο ή τη λίστα σας. | Add a product from the catalogue or your saved list. |
| Η φωτογραφία δείχνει τη συλλογή και παραμένει ίδια σε όλα τα φινιρίσματα. | The collection photo stays the same for every finish. |
| Ματ · Γυαλιστερό · Φωτογραφία συλλογής | Matt · Polished · Collection photo |
| Άμμος · Ελιά · Γραφίτης | Sand · Olive · Graphite |
| Brands · Όλα τα brands · Αναζήτηση brand · Ευρετήριο Α–Ζ | Brands · All brands · Search brands · A–Z index |
| Παύση κίνησης · Συνέχιση κίνησης · Ρωτήστε μας | Pause motion · Resume motion · Ask us |
| Αναζήτηση συλλογής · Όλες οι όψεις · Περισσότερες συλλογές | Search collections · All looks · More collections |
| Συλλογές · Όλες · Πλακάκια · Είδη Υγιεινής · Μπαταρίες · Κουζίνες · Wellness · Καλοριφέρ | Collections · All · Tiles · Sanitary ware · Taps · Kitchens · Wellness · Radiators |
| Πλέγμα · Σειρές · Άλλες συλλογές | Grid view · List view · More collections |
| Moodboards · Προσθήκη στα Moodboards | Moodboards · Add to Moodboards |
| Όλες οι κατηγορίες · Όλα τα brands · Δείγμα | All categories · All brands · Sample |
| Φωτογραφία συλλογής · Συλλογή | Collection photo · Collection |
| Η εταιρεία | Our company |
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

Afoi Deli would choose the featured categories, their order, focal points, product groupings, links between aesthetics and finishes, search terms and featured makers. Afoi Deli would curate the initial pairings, material locks and defaults. For a full catalogue, manufacturers would supply transparent product photos for each finish or an approved outline and material mask. Afoi Deli would confirm which simulated previews are acceptable. Board sizes are visual proportions, independent of order dimensions. No new fields, compatibility claims or sample specifications were entered into the WordPress system.

### Scraping and import rule for Claude

**Every published collection under a brand automatically has one entry in Moodboards.** Apply this to existing records on the first build and to every future import. This is the requested implementation handover. This proposal changes no production code.

1. Produce the brand page and Moodboards from the same published collection data. Join by stable brand and collection IDs. Keep all applicable categories and looks. Deduplicate carousel appearances, redirects and alternate languages. Do not maintain a second inclusion list or scrape the rendered brand page in production.
2. On import, derive each collection’s choices from approved supplier images and valid product variants. Retain the source URL, product, configuration and finish IDs internally. Include both languages, the display name, image, image type and the applicable model or component. Exclude codes, dimensions, duplicate formats and special pieces such as gradone from the visual picker. Keep the underlying specifications intact.
3. Prefer a full-bleed tile texture or transparent cutout, including a single tile. For taps prefer an isolated photo of the correct product in the actual finish. Use an approved, labelled illustration only if its source and mask match the model. Otherwise use the documented finish chip, product photo or a clearly labelled collection photograph. Never infer a finish from a room or offer one model’s variants for another.
4. Publish one searchable card per collection. A match on a finish opens that choice directly. Keep separate board instance IDs so repeats have independent finishes and layouts. Keep photo references out of product lists and quote lines. Preserve both boards on update, flag retired references and avoid substituting different finishes.
5. Refresh the index, thumbnail variants and affected caches on publish, update, reclassification or unpublish. Load more image data only as needed. Validate both languages, matching IDs and working images. Compare the published brand collection IDs to the picker IDs on every build. Report omissions, duplicates, unmapped variants and ranges that only have a photo. Missing finish photography must not hide a whole collection.
6. Test a new collection, an added finish, a renamed collection with its original ID, the same name under two brands, a multi-category maker, a one-tile collection, a missing image and an unpublished range. Verify the picker, brand action and saved board after each change. Retest a mixed board with two different finishes of one range and a quote containing only selected product variants.

## 7. Rules this changes

This is an isolated alternative to the frame lock. No lock is changed or approved by this branch.

- The frame and home sections in D-119, D-120 and D-124 would need review for the centred logo, icon placement, manual category carousel, family gallery, compact menu, reduced collection set, brand index, materials and consolidated showroom footer. Core WordPress directories and services stay unchanged.
- D-124 replaced the moving track with six static partners. The design restores the earlier motion at the owner’s request while keeping the later section heading and directory link. The brand files from the earlier proposals remain unchanged.
- The proposal uses the original Manrope files from 300 to 700, the theme's display tracking and its paper, secondary paper, charcoal, muted, line and image-background values. The previous heading font is removed. It retains experimental section spacing, image proportions, circular carousel controls, sample shadows and a shaded material surface.
- D-125 remains in force for saving. The board saves each configured product separately. Collection cards remain free of save actions. The prototype uses an isolated storage key and copy/print instead of the full grouping and share workflow. It does not import the existing website list.
- The separate search, tile, tap, sanitary and product templates stay untouched. Compact in-page selectors test an alternative to navigating among all their pages. The demo uses a draft email in place of server submission. The saved project name and draft stay with the browser until a visitor chooses to share them.
- Picture store paths are used for catalogue media. Three supplier door photographs come from the project’s Poetica asset inventory and are bundled alongside the proposal. The board uses a local copy of the E904WF chrome photo for a consistent mask. Its illustrated finish options use existing manufacturer samples. The small P5 photograph is the Fantini campaign detail for E904WF from the existing project imagery. The private preview uses cached supplier assets, including original JPEG equivalents for some converted files. No generated room images or invented product details.

## 8. Questions for the owner

- Should the two boards eventually belong to named projects across devices? This preview keeps them in the current browser.

## 9. Not checked

The prototype was reviewed in Chromium at 350, 390, 768 and 1440 CSS pixel layout widths. Checks included the full-height opening, Greek and English paths, marble and mounting filters, Lunaris size restriction and room navigation, SensiTerre keyboard gallery, both tap selectors, language change after choosing chrome, pinning a finish, switching presets, comparing boards, saving three products and a named brand draft. The phone and desktop home screenshots combine viewport captures with eager image loading and a fixed opener height of 844 and 900 pixels respectively. Both documents have unique IDs and matching local links. This pass also covered adding all eight collections, finding Zucchetti by brand, adding a saved variant to the second board, different tap finishes across A and B, cabinet and basin editing, changing the kitchen door, changing Yoku and Terre, preserving a pin through both preset and shuffle, replacing a mixer with Florim, removing and undoing, clearing and restoring a board, reloading local selections, and checking a five-product quote draft against the chosen references. The preview includes the original product assets, three door details, the local chrome tap cutout and the earlier brand imagery.

The freeform board was tested with pointer drags, corner resizing, front and back actions, keyboard movement, grid arrangement, undo and redo, full-screen controls, tap cutouts, duplicate finish changes, board switching, previous board migration, reloading, language changes and replacement of one copy with a two-sample Itaca. Two Octo X finishes gave distinct references in the saved list and quote draft. The 36 Lunaris references and all three preset assignments were checked against both language versions.

The fifth pass included the Greek opening slide, the family gallery, both menu tabs, all six aesthetic paths, retaining Wood when changing an Itaca finish, Greek and English copper searches, category filtering, the saved picker, finish controls for all eight examples, comparison, both Cubo finishes, dragging and reloading the tile, and its enlarged editor. The homepage captures loaded without missing images in both languages.

The sixth pass checked the two homepage links, pause, Back, the A–Z directory, category filtering, the gallery, switching language, all 22 profile openings in both languages, Florim pagination and search, the SensiTerre product link, the Earthtech information draft, and Cielo furniture filtering. The 172 additional collection photographs are now also available in Moodboards. The homepage screenshots hold the strip still to capture the first marks. The HTML checks covered image files, responsive variants, unique IDs and internal links in both languages.

This revision checked Greek and English in Chromium, including the 390 px phone layout and desktop. The 180 unique collection IDs match the catalogue after excluding six redirect pages. The private preview and GitHub proposal have the same IDs and option media paths in both languages. A temporary collection added only to a brand grid appeared automatically as item 181. Removing it restored 180 and retained the other layers. The test record and wrappers are excluded from delivery.

The checks covered both menu routes, the company strip, search in Greek and English, brand and category filters, a photo-only board, adding a range from a profile, duplicate Earthtech finishes, reloading, both boards, comparison, the expanded Testadura editor and undo. A browser image check loaded all 245 images in a test gallery covering the initial image of each additional range with options and selected finish sets. The complete set of 1,279 choices has not been exhaustively checked against live media.

Physical touch devices, Safari, Firefox, assistive technology, a full keyboard and reduced-motion review, printing, external mail clients, every possible combination, disabled scripting, remote image delivery from the GitHub version and production performance remain unverified. No email was sent. The existing WordPress theme, data, scripts, locks and production site are unchanged.
