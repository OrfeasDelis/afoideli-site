# Parquet → Original Parquet → Impregnati

## 1. Summary

GPT in Codex · 25 December 2026 · `parquet-collection` v2 · Original Parquet, Impregnati

> @GitHub check the natural materials, terrazzo page and make a similar one for parquet. Parquet -original parquet collections - collection: seperate colors and settings (same format as tiles)

[Start in Greek](parquet.html) or [start in English](parquet-en.html). Run `npm run preview` and open [the Parquet entry](http://localhost:3205/proposals/parquet-collection/parquet.html) to try the links. The main example is [Impregnati in Greek](index.html) and [in English](en.html). The category and maker steps are included in this folder to show the full journey. The shared WordPress families remain `catalogue-category` and `tile-collection`.

The reference is [the merged Natural Materials and Terrazzo change](https://github.com/OrfeasDelis/afoideli-site/pull/152) on main at `e7b2ca0`. The category uses its full-width family card. Original Parquet occupies that position as the maker. The collection follows the tile picker.

| Parquet | Original Parquet | Colours | Settings |
| --- | --- | --- | --- |
| ![Parquet](screens/parquet-el.jpg) | ![Maker listing](screens/original-parquet-el.jpg) | ![Full wood strips](screens/maker-colours.jpg) | ![Settings by shade](screens/maker-settings.jpg) |

![Desktop, Greek](screens/desktop-el.jpg)

![The same stage in Colours, English](screens/range-en.jpg)

| Phone, Greek | Phone, English |
| --- | --- |
| ![Phone, Greek](screens/phone-el.jpg) | ![Phone, English](screens/phone-en.jpg) |

## 2. The visitor

A visitor chooses a collection, compares the grain of each oak shade with its appearance across a floor and **requests a sample of the selected shade**. A specifier can check an exact article, save it and request the relevant documents. A room image represents one shade. Its board dimensions and grade can differ from the selected article.

## 3. Sections, in reading order

Sources are the [collection](../../../../content/collections/original-parquet-impregnati.json), the [maker](../../../../content/brands/original-parquet.json), the [collected settings](../../../../scraping/ORIGINAL-PARQUET/IMPREGNATI/data/collected.json) and the [checked photographic references](../../../../scraping/_research/2026-12-20/original-parquet-impregnati/source.json). The references in `photos/` come from the earlier merged proposal.

| Step | Visitor question | Content and evidence | Missing data | Phone |
| --- | --- | --- | --- | --- |
| Parquet opener | What does this floor look like? | Tile opener with arrows, swipe and direct links. Milano Eleganza, Cognac and Terra di Siena illustrate Impregnati. Read the name and maker from the collection and the room from its colour. | One setting needs no paging. With none, use the approved cover or a text heading. | Title, linked credit and controls share the image. No autoplay. |
| Maker card | Whose collections can I see? | Noce Chiaro introduces Original Parquet. Derive counts from the collections and colours available in this language. Each maker has one link. | Skip an empty maker. Use a named card on paper without a picture. | One wide card. Two columns from 761 px when there is more than one maker. |
| [Original Parquet](original-parquet.html) · [EN](original-parquet-en.html) | Which collections are here? | Trail, maker, counts and views. Default to Collections even with one result. Impregnati uses the single-card layout, Noce Miele cover, oak, a short summary and three grain samples. Use the regular tile cards as the range grows. | Skip missing facts and samples. Use the theme placeholder if the cover is absent. | Put the name and copy under the photograph. The entire card opens the collection. |
| Colours and Settings | Can I see every shade before choosing? | Group each view by collection. Colours shows full swatches. Settings shows the matched photographs. Both link to the collection with colour and mode selected. | Keep the name and use the pending frame for a missing asset. Omit an entirely empty view. | One full strip or two setting cards per row. |
| Impregnati | Can I switch views and keep my choice? | Breadcrumb, linked maker, H1 and one tile stage. Start at Noce Miele in Settings. Nine round swatches use `colours[].id`, name and swatch. The mode changes the picture only. Arrows, swipe and keyboard change the selected colour. | When a setting is missing, keep the correct strip and hide that mode for that shade. Never borrow another shade's room. | Name above the full-width image, then choices. At 761 px and wider keep the stage beside the controls. |
| Size and grade | Which combinations have a code? | A closed disclosure holds seven formats, two grades, board sizes, the maker's cut note and exact code. Use `formats._[].codes[colourId]`, grade and `formatLegend`. | Disable unsupported choices, select the closest documented row and announce any change. If no row exists, allow a colour enquiry only. | Labels wrap. Leave measurements and units together where possible. |
| Technical details and documents | What are the specifications and how do I get the files? | A second closed disclosure holds the thickness, tolerance, heating and emission facts and two PDF requests, from `thickness`, `facts`, `formatLegend` and `downloads`. | Omit unconfirmed facts and missing documents. Both PDFs are request-only. | Stack file actions under the facts. |
| Actions | What is my request for? | A sample carries the maker, collection and shade. The list and Moodboards receive a selected article and its own strip. File requests include the document and exact selection. | With no verified code omit article actions. Keep contact available. | Primary sample action and save share one line. Moodboard follows. |
| Settings gallery and summary | How does the floor look at room scale? | The tile rail holds nine lazy-loaded images. Enlarge an image without changing the order selection. Select its caption or choose the colour from the viewer to apply it. Explain oak and the limits of the photographs in the summary. | Skip unavailable photos, collapse a single duplicate and omit an empty rail. | Swipe horizontally. The next image is partly visible. |
| Shared enquiry and showrooms | Where can I get help? | Retain the common enquiry types, draft text, directory, addresses and contacts. | General enquiry is the fallback. | Use the same compact form and shared footer. |

### Build and regression cases

- Extend the existing components from D-226 and D-221. Keep brand and collection IDs stable, derive counts from the current records and keep Impregnati as the regression example for imported and manual collections. No separate product pages for colours.
- Join photographs by colour ID. Display full strips in the maker view and in the enlarged viewer. The Colours stage lays the original strip in courses as a grain reference. Size and grade never exchange the photograph.
- Start at Noce Miele, Doghe Toscane 190, Standard Prime, `DT/RO/2/SX`. Keep valid choices on a shade change. Resolve format first, then grade. Honour a verified `?cod=` before `?col=`. Validate restored links. Indicate when a choice was adjusted.
- Check **121** documented combinations. Seven shades have 14 each, Milano Eleganza has 10, Noce Scuro has 13. Milano Eleganza omits both grades of Spina Francese and Spina Ungherese. Noce Scuro in Tre Formati is Rustic Select only, `TR/RO/U/RX`. The 41 disputed source rows stay out of HTML, search and requests. Do not construct codes.
- Keep the 38° Jumbo Spina Small separate from withheld Jumbo Spina. Withhold Superdoghe 260. Tre Formati is a mixed set. The separate lists of widths and lengths imply no specific pairing. Keep both Fumo di Londra names in full.
- Retain the previous category's `?view=formats&of=…&size=…&grade=…` view for existing links in WordPress. Keep its exact filtering semantics. New entry goes to the makers. The collection picker becomes the visible route to dimensions and grade.
- Test home, menu, category, maker, brand index, brand profile, collection, footer, search, enquiry and Moodboards links in both languages. Keep the existing Original Parquet profile, editorial summary and approved logo links. The profile remains the destination for the maker byline in production. The review links it to the maker listing.
- On future imports preserve editorial overrides and the matched photography. Refresh affected listings, caches and search. Confirm the same navigation and publishing checks for every new or withdrawn collection.

## 4. Search and answers

### Heading order

| Page | Order inside main |
| --- | --- |
| Category | H1 Παρκέ / Parquet → H2 Original Parquet |
| Maker | H1 Original Parquet → H2 Συλλογές / Collections, Χρώματα / Colours or Χώροι / Settings (visually hidden) → H3 Impregnati |
| Collection | H1 Impregnati → H2 Επιλογές / Options (visually hidden) → H2 Χώροι / Settings → H2 Η συλλογή / The collection. The shared form follows. |

| Question | Where answered | Evidence | In first HTML | Fallback |
| --- | --- | --- | --- | --- |
| Who makes the flooring and what is it? | Opener, maker card, collection identity and summary | `brand`, `name`, `category`, `summary`, `keyFacts` | Yes | Restrict copy to known identity. |
| Which collection and shades can I browse? | Maker views, labelled palette | `colours[]`, collection records | Yes | Omit an absent range. |
| Which setting depicts the shade I want? | Settings, image alternatives and captions | `colours[].setting`, collected room photo, reference alt | Yes, including review images | Do not imply an unsupported pairing. |
| Does the image show this exact grade or board? | Collection summary | Colour-level image association | Yes | No exact article image claim. |
| What sizes, grades, thickness and codes are known? | Size and grade, technical fold | `formats._`, `grades`, `thickness`, `formatLegend` | Yes, including all 121 code links | Omit the disputed combination. |
| Can it be used with underfloor heating? | Technical fold | `facts` | Yes | Omit the claim. |
| Can I order a sample or request the care manual? | Actions and documents | `enquiry.types`, `downloads` | Yes | General enquiry. |
| Which treatments can I specify? | No selector | No verified selectable treatments | No | Ask the showroom. |

Setting alternatives name the oak shade and an actual visible subject. An enlarged material names the shade and grain. The decorative samples next to their text have empty alternatives. The showroom images retain their existing location alternatives.

### Search and publication decisions

The design is proposed. WordPress integration and production verification are pending.

| Decision | Build requirement |
| --- | --- |
| Visitor intent and evidence | Discover makers, select a documented floor and request a sample. Original Parquet makes it. Afoi Deli distributes it. The field mapping above governs both translations. |
| Readable content | Render the active view and full article links on the server. Keep each choice usable without scripting through ordinary links and native disclosures. |
| Metadata | The existing site metadata owner emits one localized title, description and representative image from the reviewed record, retaining overrides. |
| Addresses | Retain `/categories/parquet/` and `/collections/original-parquet-impregnati/`. Proposed maker listing at `/categories/parquet/original-parquet/`. Use the same paths prefixed by `/en` in English and reciprocal language references. Keep the general brand profile separate. |
| Discovery | Prefer each language's clean path. Make view, colour, mode, size and code parameters restorable states. Preserve legacy links. Exclude parameter combinations, drafts and previews from sitemaps. Review maker listing indexability against the brand profile before release. |
| Structured data | Use existing collection and breadcrumb emitters. Lists reflect visible published collections. No offers, stock, ratings, unsupported variants or repeated FAQ markup. |
| Media and performance | Use the existing list and collection budgets. Prioritize the first visible photograph. Reserve image space, serve responsive sizes and defer the gallery. Measure the built result, including on mobile and after import. |

## 5. What changed from the page as it stands, and why

The category previously opened directly on boards and formats. It now introduces the maker and leads to its collections. A visitor can go straight to a photographed shade from either maker view. The tile stage brings the colour, room and sample request together while the technical information stays folded.

| Ελληνικά | English |
| --- | --- |
| Παρκέ · Κατασκευαστές | Parquet · Makers |
| 1 συλλογή · 9 χρώματα | 1 collection · 9 colours |
| Συλλογές · Χρώματα · Χώροι | Collections · Colours · Settings |
| Φυσική δρυς · Παρκέ από φυσική δρυ | Natural oak · Natural oak parquet |
| Επιλογές · Χρώμα · Προβολή | Options · Colour · View |
| Εικόνες συλλογής · Όλοι οι χώροι | Collection images · All settings |
| Μεγέθυνση · Προηγούμενη εικόνα · Επόμενη εικόνα · Κλείσιμο | Enlarge · Previous image · Next image · Close |
| Επιλογή χρώματος | Select colour |
| Διαστάσεις και διαλογή · Σχέδιο τοποθέτησης · Διαλογή ξύλου | Size and grade · Laying pattern · Wood grade |
| Πλάτη · Μήκη · Κωδικός είδους | Widths · Lengths · Article code |
| Τεχνικά στοιχεία και έγγραφα · Αίτημα | Technical details and documents · Request |
| Ζητήστε δείγμα · Αποθήκευση στη λίστα · Προσθήκη σε moodboard | Request a sample · Save to list · Add to moodboard |
| Η συλλογή | The collection |
| Αναζήτηση στο παρκέ · Αποτελέσματα | Search parquet · Results |
| Δεν βρέθηκε η επιλογή του συνδέσμου. Εμφανίζεται η πρώτη διαθέσιμη επιλογή. | Selection not found. Showing the first available option. |
| Η προηγούμενη επιλογή δεν διατίθεται σε αυτόν τον συνδυασμό. Η επιλογή ενημερώθηκε. | The previous combination is unavailable. The selection has been updated. |

## 6. Needs a field

The schema already supports `colours[].setting`. The current record only populates Noce Miele. Before release, attach the eight remaining manufacturer settings to the picture store and `settings[]` sidecar with their source, rights, dimensions and bilingual alternative text. Confirm each ID against the collected `roomPhoto` and the matching reference below. Use the maker's originals for the store. The existing WebPs in this folder serve only the review.

| Colour ID | Reviewed setting | Reviewed grain |
| --- | --- | --- |
| `noce-miele` | [Setting](photos/noce-miele-setting.webp) | [Strip](photos/noce-miele-swatch.webp) |
| `noce-chiaro` | [Setting](photos/noce-chiaro-setting.webp) | [Strip](photos/noce-chiaro-swatch.webp) |
| `terra-di-siena` | [Setting](photos/terra-di-siena-setting.webp) | [Strip](photos/terra-di-siena-swatch.webp) |
| `cognac` | [Setting](photos/cognac-setting.webp) | [Strip](photos/cognac-swatch.webp) |
| `fumo-di-londra-light` | [Setting](photos/fumo-di-londra-light-setting.webp) | [Strip](photos/fumo-di-londra-light-swatch.webp) |
| `fumo-di-londra` | [Setting](photos/fumo-di-londra-setting.webp) | [Strip](photos/fumo-di-londra-swatch.webp) |
| `milano-eleganza` | [Setting](photos/milano-eleganza-setting.webp) | [Strip](photos/milano-eleganza-swatch.webp) |
| `noce-scuro` | [Setting](photos/noce-scuro-setting.webp) | [Strip](photos/noce-scuro-swatch.webp) |
| `noce-coffee` | [Setting](photos/noce-coffee-setting.webp) | [Strip](photos/noce-coffee-swatch.webp) |

Afoi Deli chooses the category's editorial order and cover crops. Derive the maker grouping from the existing brand identity. No grades, colours, codes, claims or new collections were invented.

## 7. Rules this changes

- **Catalogue category §2, D-223.** Parquet moves the first choice from colours or formats to the manufacturer. The next screen follows D-226 with Collections available even for a single collection. The alternate views here are Colours and Settings. The former format route remains a compatibility requirement.
- **Tile collection §2, D-216 and D-223.** For parquet only, reuse the D-221 picker extended to Terrazzo by D-226. Retain the wood grades, pattern choices, complete strip and exact article behaviour. Use separate grain and room modes, replacing the former stand-alone palette and code sections. The proposal shortens the phone stage to 33 svh within the existing height limits to keep the sample action visible at 390 × 844.
- **Design rules, v2 (D-131).** The current shared frame, round picker samples, single large collection card and photographic opener take precedence over the earlier slab grid. No theme, lock, catalogue, import or shared script changes in this proposal.

## 8. Questions for the owner

None required to review the design. The single maker card and the option to browse all nine shades before opening Impregnati are proposed choices.

## 9. Not checked

The static review uses the existing theme CSS and a local simulation of search, saved items, Moodboards and enquiries. It does not send anything. Links outside the parquet journey require the built site. No WordPress build, delivery, picture-store import, Safari, Firefox, assistive technology or physical device was tested.

Chromium checks covered both languages at 320, 390, 760, 761, 900, 1051 and 1440 px, reduced motion, nine room and grain pairs, all 121 valid codes, unsupported combinations, both document links, selection restoration, keyboard movement, modal close, menu, search, list, Moodboard and sample preview. With scripts disabled the nine settings and all article links were present. In the static review the swatches fall back to gallery anchors. The production server must resolve selection links.
