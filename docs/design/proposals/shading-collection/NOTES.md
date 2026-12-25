# Sunbreaks → Mutina → Emisferi

## 1. Summary

GPT in Codex · 25 December 2026 · `shading-collection` v2 · Mutina Emisferi

> Ok do this with sunbreaks as well

This follows [Parquet #153](https://github.com/OrfeasDelis/afoideli-site/pull/153) on main at `f4a5430` and [Natural Materials and Terrazzo #152](https://github.com/OrfeasDelis/afoideli-site/pull/152). The maker lists its Sunbreaks collections. Colours shows a whole ceramic module in each finish. Settings shows the same finish in context. The visitor can switch between those views without losing the selection.

Run `npm run preview` and start at [Σκίαστρα](http://localhost:3205/proposals/shading-collection/shading.html) or [Sunbreaks](http://localhost:3205/proposals/shading-collection/shading-en.html). The PR's automatic WordPress preview shows the existing theme.

| Category | Maker | Colours | Settings |
| --- | --- | --- | --- |
| ![Sunbreaks](screens/shading-el.jpg) | ![Mutina collections](screens/mutina-el.jpg) | ![Three single modules](screens/maker-colours.jpg) | ![Three matching settings](screens/maker-settings.jpg) |

![Desktop, Greek](screens/desktop-el.jpg)

![Light Blue in Colours, English](screens/range-en.jpg)

| Phone, Greek | Phone, English |
| --- | --- |
| ![Phone, Greek](screens/phone-el.jpg) | ![Phone, English](screens/phone-en.jpg) |

## 2. The visitor

A visitor wants to see how individual ceramic pieces form a screen, compare finishes against the room, check dimensions and **request a sample of the chosen finish**. The secondary actions open the product, save a finish or put it on a moodboard. Collection cards take visitors into the collection without saving anything.

## 3. Sections, in reading order

Sources are the [Mutina brand](../../../../content/brands/mutina.json), [collection C](../../../../content/collections/mutina-emisferi.json), [product P](../../../../content/products/mutina-emisferi-element.json), [maker evidence R](../../../../scraping/_research/2026-12-20/mutina-emisferi/source.json) and the [Sunbreaks collection rules](../../collect/shading.md). The photographs already belong to this proposal. Keep Emisferi as the reference for future imports and manual entries. Count eligible records for the current language. The following counts are test expectations for this pilot.

| Section | Visitor question | What appears and its source | If absent | Phone |
| --- | --- | --- | --- | --- |
| [Σκίαστρα](shading.html) · [Sunbreaks](shading-en.html) | What do these screens look like? | Three linked views from R.media, C.name and C.brand. Light Blue, Brown, Beige. A photograph takes you to its finish in Settings. | Use only verified photographs. Hide arrows for one. Keep the title and maker route with no photos. | Cover crop, arrows and horizontal swipe. No automatic movement. |
| Maker card | Which maker can I explore? | Mutina, one collection, three colours. R.media panzeri-1 and counts from C and P. Add one card per maker. | Use the shared image placeholder. Suppress empty groups. | One large card per row. |
| [Mutina EL](mutina.html) · [Mutina EN](mutina-en.html) | What does Mutina offer in Sunbreaks? | Trail, maker and counts. Collections opens first. A single large card uses the Beige wall, R.copy.categoryCard, C.name and the three P.finishes images. Two or more collections use the shared grid. | Show the collection name and a valid destination even when there is no strip. Exclude unrelated tile collections. | Picture above name and description. |
| Colours and Settings | Can I start with a particular colour or photograph? | Two independent lists grouped by collection. P.finishes gives the order and names. P.gallery gives the isolated modules. C.finishSettings and the matching evidence below give each scene. | Keep an unpictured finish by name. Omit settings without a verified match. Suppress a wholly empty view. | Two columns with the caption and arrow below each picture. |
| [Emisferi EL](index.html) · [Emisferi EN](en.html) | Which collection, maker and finish am I seeing? | Breadcrumb, C.name, C.brand, C.keyFacts designer and ceramic screen label. One large photograph and the tile switch. Default to the Beige setting. | Omit unconfirmed facts. If no setting exists, open the selected module in Colours and keep that finish. | Category and maker remain in the breadcrumb. The title and maker precede the full-width image. |
| Named choices | How does this module look on its own? | Three photographic radio choices from P.finishes and P.gallery. Keep both cut-outs visible. Current name, selection ring, arrow keys, Home, End and a polite announcement. | Use a labelled choice and placeholder when the image is missing. A bad ID announces a fallback to the first documented finish. | All three names fit one row. The stage also responds to swipes. |
| Dimensions and use | Will it fit the project? | Closed disclosure with 33 × 33 × 10 cm visible. Inside are material, 5 mm tolerance, indoor and outdoor non-structural partition use and the glaze variation from P.keyFacts, C.keyFacts and C.facts. | Omit absent rows. One fixed module needs no size selector. | Short label and value pairs. |
| Technical details and documents | Which test results and files are available? | Closed disclosure with the first five measured or classified properties, printed standard and Emisferi value from C.technical.rows. Both C.downloads are PDF requests. | Skip incomplete results and unsupported documents. No empty fold. | Standards sit under the property and values align at the right. |
| Actions | Can I keep or request this exact choice? | Sample request, list, moodboard and localized product link use P.id with a valid P.finishes[].id. A document request includes its label. Preserve a visitor's existing draft. | Gate unavailable actions on the record and retain general contact. | Primary sample action and plus share one line. Secondary links sit below. |
| Settings and viewer | What else can I compare? | Three captioned figures, credits, previous and next, full image and Select colour. Enlarging and browsing leave the selection alone until the visitor chooses. Escape closes and returns focus. | Omit unmatched views. Show rail controls only when useful. | Native swipe rail shows a portion of the next photo. |
| The collection | Why are there circles? | R.copy.intro explains how the semicircular cut-outs meet. R.media panzeri-4 and panzeri-3 show the two orientations and the six-piece Brown study. | Fall back to the approved C.intro or C.summary. Omit unsupported studies. | Stack the two credited photographs. |
| Shared enquiry and footer | How can I follow up? | Shared contact types, enquiry and both showrooms from the frame. Review actions only preview a draft. | Retain available contact routes. | Standard stacked controls. |

### Product and picture mapping

| Finish | Colours | Settings | Source for production |
| --- | --- | --- | --- |
| Beige · `beige` | `element-beige` · P.gallery[0] | `wall-beige` · Beige wall with black chair | C.finishSettings already has the Beige association |
| Light Blue · `light-blue` | `element-light-blue` · P.gallery[1] | `wall-and-counter` · Light Blue counter in front of a Beige wall | R.media, pending store ingestion and mapping |
| Brown · `brown` | `element-brown` · P.gallery[2] | `panzeri-2` · four Brown modules in a studio arrangement | R.media, pending store ingestion and mapping |

Resolve media by product and finish ID in the build. The gallery indices describe this snapshot only. The two-colour picture opens Light Blue. The Brown arrangement demonstrates the shape without implying a constructed project.

### Routes and behaviour for the build

Use the equivalent `/en/` route everywhere in English.

- Home, menu including Additional categories, and footer → `/categories/shading/` → proposed `/categories/shading/mutina/` → `/collections/mutina-emisferi/`. Allow a direct link from a category photograph. A breadcrumb goes back through the filtered maker listing. The collection's maker signature goes to the complete brand.
- Keep the separate route from the home brand ribbon and `/brands/` to `/brands/mutina/`, with its existing official logo, short profile and all published collections including tiles. Retain the direct collection link from the index. Check return paths and pagination.
- Maker view uses `?view=collections|colours|settings` with browser history. The collection accepts `?col=light-blue&mode=colours`, also reads incoming `?fin=`, and preserves a valid finish and mode on reload and language change. The localized product link is `/products/mutina-emisferi-element/?fin=light-blue`. Never manufacture an article code. Without scripting, the three figure captions lead to the respective product finishes.
- The stand opens a short product preview, holds a list and a board for the tab, searches this walkthrough and previews requests. Use the existing product sheet, search, list, moodboards and real enquiry service in WordPress. Respect per-finish identity in both languages.
- Recheck the directory, filters, relevant installation and look links, maker and collection search, pages, cache invalidation and withdrawals on every import, re-import or manual change. Preserve unrelated collections and editorial overrides.

## 4. Search and answers

The section headings in order are as follows.

- Category H1 Σκίαστρα / Sunbreaks → H2 Mutina.
- Maker H1 Mutina → H2 Συλλογές / Collections (visually hidden) → H3 Emisferi → H2 Χρώματα / Colours (visually hidden) → H3 Emisferi → H2 Χώροι / Settings (visually hidden) → H3 Emisferi.
- Collection H1 Emisferi → H2 Επιλογές / Options (visually hidden) → H2 Χώροι / Settings → H2 Η συλλογή / The collection. The shared enquiry follows with H2 Να το δούμε μαζί; / Shall we look together? and its visually hidden form heading.

| Question | Where answered | Evidence | Before script | Missing information |
| --- | --- | --- | --- | --- |
| Which maker and collections can I browse? | Category card and maker listing | C.category, C.brand, C.name, brand record | Yes | Hide unavailable routes |
| Who designed it and how does the screen work? | Collection byline, description and two studies | C.keyFacts, R.copy.intro, R.media | Yes | Omit unsupported attribution or pattern |
| What are the dimensions and colours of the Emisferi module? | One 33 × 33 × 10 cm module in Beige, Light Blue and Brown. Named swatches, size summary and product links. | P.keyFacts, P.finishes | Yes | Omit unknown measurements, retain known names |
| How does each finish look in context? | Both maker views, collection figures and captions | P.gallery, C.finishSettings, R.media | Yes | Show only the module if no scene matches |
| Can it be used outdoors and what varies? | Dimensions and use | P.keyFacts, C.keyFacts and C.facts | Yes | No inferred use or tolerance |
| Which standards, test results and documents are available? | Technical disclosure and request links | C.technical and C.downloads | Yes | Leave the row or file out |
| Can I ask for this finish or save it? | Request link, product links and contact band | P.id, P.finishes, C.enquiry and P.enquiry | Links and names yes. Saving and draft filling need script. | Offer general contact |
| What are the solar coefficient, anchoring limits and article code? | No claim. Refer the project to Afoi Deli. | C.unknown and P.unknown | Absent | Await Mutina clarification |

Use the supplied EL and EN alternatives. For a setting, describe the colour on the correct object and name the second finish where relevant. Describe the maker card's group of modules, each isolated module's finish and cut-outs and the number and orientation in a study. The small repeated images beside text have empty alternatives. Preserve original credits and dimensions, load the opening image first and defer later photographs.

Both records are in review. Keep the proposal and drafts out of the index. On release verify the localized titles, summaries, one H1, reciprocal language links, clean canonical paths without picker parameters, internal links, social image, structured data, robots and sitemap against rendered WordPress. Keep visible facts and metadata consistent with the specific maker, model and source revision. Afoi Deli distributes the collection. Document the results per language and entity, hold affected releases for broken routes, missing logo or rights, unsupported facts or conflicting metadata, and check the public URLs after release.

## 5. What changed from the page as it stands, and why

The approved Parquet sequence now fits Sunbreaks. A visitor can enter by maker, colour or scene. The tile switch keeps a whole module and its matching scene in the same position. Fixed dimensions remain readable while technical detail stays closed. The orientation study explains the distinctive cut-outs.

| Greek | English |
| --- | --- |
| Σκίαστρα · Κατασκευαστές | Sunbreaks · Makers |
| 1 συλλογή · 3 χρώματα | 1 collection · 3 colours |
| Προβολή · Συλλογές · Χρώματα · Χώροι | View · Collections · Colours · Settings |
| Κεραμικό διαχωριστικό | Ceramic screen |
| Επιλογές · Χρώμα · Εικόνες συλλογής | Options · Colour · Collection images |
| Όλοι οι χώροι (3) · Επιλογή χρώματος | All settings (3) · Select colour |
| Τοίχος σε Beige | Beige wall |
| Πάγκος σε Light Blue, τοίχος σε Beige | Light Blue counter, Beige wall |
| Σύνθεση με τέσσερα στοιχεία Brown | Four Brown modules |
| Διαστάσεις και χρήση · Υλικό · Διαστάσεις · Χρήση | Dimensions and use · Material · Size · Use |
| Τεχνικά στοιχεία και έγγραφα · Αίτημα | Technical details and documents · Request |
| Ζητήστε δείγμα · Αποθήκευση στη λίστα | Request a sample · Save to list |
| Προσθήκη σε moodboard · Το προϊόν | Add to moodboard · View product |
| Η συλλογή · Δύο προσανατολισμοί του ίδιου στοιχείου · Έξι στοιχεία Brown | The collection · Two orientations of the same module · Six Brown modules |
| Μεγέθυνση · Προηγούμενη εικόνα · Επόμενη εικόνα · Κλείσιμο | Enlarge · Previous image · Next image · Close |
| Δεν βρέθηκε η επιλογή του συνδέσμου. Εμφανίζεται η πρώτη διαθέσιμη επιλογή. | Selection not found. Showing the first available option. |
| Αναζήτηση στα σκίαστρα · Προεπισκόπηση αιτήματος | Search sunbreaks · Enquiry preview |

## 6. Needs a field

- No new product field is needed. Afoi Deli should ingest the two missing Mutina photographs, verify rights and credits and add the Light Blue and Brown associations to the existing `finishSettings`. Keep the actual product and matching media identifiers, localized alternatives and crops. Check the supplied isolated-photo credit “ModoFotgrafia.it”. The other credits are © Peter Vinther 2026 and Nicolò Panzeri.
- Afoi Deli should approve the Greek wording and the short maker card, intro and study captions against the collected evidence. Use the record's material line for slip casting. Keep the conflicting tape-casting passage out of public copy.
- Mutina would need to clarify anchoring, profile dimensions and any solar performance or article numbers. These remain absent. Keep CAD out under D-194. The catalogue and technical sheet stay request-only.

## 7. Rules this changes

- **v2 (D-131)** uses the current frame and shared photo-led layouts. The proposal supersedes the older standalone Sunbreaks design in this folder.
- **Catalogue category (D-216, D-226)** extends the Natural Materials maker-card treatment to Sunbreaks and adds a category-scoped maker listing with Collections, Colours and Settings. Preserve all other categories and the full brand profile.
- **Tile collection (D-216, D-221, D-226)** extends the shared picker to Sunbreaks. Use P.finishes, whole isolated images, a matching setting or arrangement, fixed dimensions, a localized product destination and closed technical details. The phone breadcrumb retains the category. No tile format matrix, simulated repeat or code selector applies.
- Carry these changes into the appropriate specifications, import checks, tests and locks during the build. No shared template, lock, record, accessibility requirement or publication rule changes in this PR.

## 8. Questions for the owner

None required to review the design.

## 9. Not checked

Chromium checks covered both languages at 320, 390, 760, 761, 900, 1051 and 1440 CSS pixels with reduced motion. All six pages, both image modes for three finishes, product URLs, both disclosures, maker history, reload, keyboard selection, Escape, saved state, language switching, moodboards and draft requests were exercised. At 390 px the stand was also checked with scripting off, and with scripting on for the menu, search, invalid links, product preview and selecting from the viewer. The separate HTML review passed a touch walkthrough without network requests.

Physical phones, Safari, Firefox, assistive technology, live WordPress routing, real request delivery, image-store ingestion and post-publication search checks remain unverified. No theme changes or live sends are included.
