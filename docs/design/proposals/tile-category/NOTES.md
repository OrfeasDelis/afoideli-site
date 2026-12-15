# Tiles

## 1. Summary

**tile-category** · GPT · 15 December 2026 · Afoi Deli Floor + Bath

> Design the tiles category page. Family: tile-category. Pages: /categories/tiles/ and /en/categories/tiles/, with its sub-category pages such as /categories/tiles/terracotta/. Example: the whole category, with Florim SensiTerre (florim-sensiterre) as the example collection. Branch: design/tile-category-gpt. Read docs/design/CATEGORIES_PLAN.md for the full brief.

> I'd like a more conscise preview of the categories. I am not sure I want the images as preview for the categories. I definitely want the images of each tile collection smaller, I feel it is too bloated. Also add the +- future of the home screen categories. Remove the upper right text of afoi deli presenting materials, I don't care. Instead of "ΚΑΤΑΣΚΕΥΑΣΤΗΣ" write "ΕΡΓΟΣΤΑΣΙΟ".
>
> Use your free insipiration to improve the user experience and visibility there, retaining the editorial approach but functionality as well.

Choose a look by name, then compare rooms. The first screen at 1440 px shows five collections with their names, makers, colours and sizes. The controls beside the title enlarge or shrink the cards. Try **Terracotta → Florim → Mattone**, then switch from Collections to Products.

![Phone, Greek](screens/phone-el.jpg)

![Phone, English with all looks open](screens/phone-en.jpg)

![Desktop, Greek](screens/desktop-el.jpg)

[First screen](screens/opener-el.jpg) · [Terracotta](screens/terracotta-el.jpg) · [Terracotta products, six per row](screens/products-el.jpg) · [Colour filter](screens/filters-en.jpg) · [Mattone and a saved tile](screens/filtered-en.jpg)

Run `npm run preview` from the repository root and open [Greek](http://localhost:3205/proposals/tile-category/) or [English](http://localhost:3205/proposals/tile-category/en.html). The same preview serves [Terracotta in Greek](http://localhost:3205/proposals/tile-category/terracotta.html) and [in English](http://localhost:3205/proposals/tile-category/terracotta-en.html). All 11 populated looks have both pages. The language switch links the matching preview files. GitHub’s automatic WordPress preview shows the existing theme.

## 2. The visitor

A homeowner might start with the grain of wood or the colour of fired clay. An architect might already know the maker, size and surface. The main action is to **open a matching collection or product**. The round plus on a photograph saves it to the shared list for a showroom visit.

## 3. Sections, in reading order

| Section | Visitor question | What appears and where it comes from | Missing information | On a phone |
| --- | --- | --- | --- | --- |
| Identity | Where am I? | Breadcrumb, category and optional full look name from `taxonomy/categories.json`. The current cards identify the makers. | A look without any collections gets no page. | The name of the look sits below the category. |
| Card size | Can I compare more tiles at once? | The homepage + and − controls beside the heading resize the active grid by one column. The status announces the column count. | Use the default grid without script. Disable the relevant button at each bound. | Two columns at 390 px, adjustable to one or three. |
| Looks | Can I browse by appearance? | All and each populated `tiles.subs[].id` link to the corresponding pages. Membership comes from `collection.sub` and `product.collection`. Underline the current label. | Unclassified collections stay in All. No look photographs are required. | Show whole names including All and the current look. The chevron reveals every link. Escape closes the list. With scripts off the links wrap. |
| Two views | Do I want to compare rooms or individual pieces? | Counts of unique collection and product IDs. Collections open first. Switching preserves filters and the number revealed in each list. | Omit Products where there are no products. A zero-result view offers its sibling if there are matches there. | Same tabs and counts. Arrows, Home and End work on the tabs. |
| Filters | Which records meet my requirements? | A single sheet with a name field and checkbox groups for maker, colour, surface and size. The evidence and comparison rules appear below. Choices, counts and removable chips update as the visitor selects. | Hide facets with fewer than two distinct values on this page. Offer Clear all and a zero-result message. A name with no reliable sample is text only. | One Filters button. The sheet takes the screen, with totals and actions at the bottom. Wide screens have direct links into the same four groups. |
| Collections | What distinguishes these ranges? | `media.card` in 4:5, maker, linked `name`, two facts and the full `summary` on cards at least 360 px wide on desktop. Count distinct base colours and size labels, with the number of child records as a fallback. | Show only known facts. A series without children still opens. | Square photos with concise captions. Reveal at least eight at a time, rounded up to whole rows. |
| Products | Which piece and which finish? | Square `media.card`, maker and collection, linked `name`, translated `type`, printed size and thickness from `formats[]` or key facts. Contain isolated pieces with the theme’s inset. See the finish rule below. | Keep an uncropped drawing when supplied. For 21 products without card imagery use the labelled dot grid. Missing measurements stay off the card. | Use the same size controls. Reveal at least twelve at a time, rounded up to whole rows. Focus goes to the first added link. |
| Shortlist | Can I keep this choice? | Each card has one stretched link and a separate pressed-state button registered with the theme’s saved list. Use the record ID, name, maker, destination and current picture. | The ID still works without a picture. The button requires the theme script. | The same 44 px target and shared drawer. |
| Review detail | What lies beyond the static pilot? | SensiTerre and its 11 products use their actual pack destinations. For the other records an ordinary click opens a review dialog with the picture, card copy and separate lists from that record. A collection can open its own products by exact ID. | Hide absent lists and the product action for a childless collection. Use the actual card link for every destination in WordPress. Remove this dialog at build time. | Stacked image and details, with a sticky close action. |
| Visit | Where can I compare materials in person? | Existing listing assistance block. Proposed wording for the two `site/settings.assist` text slots. The contact link and both showrooms use the existing frame. | Retain the contact action when copy is missing. | Existing stacked layout. |

### Page membership

Review snapshot from `content/`. The builder should derive the totals from the records published in each language. The two sets of figures below each count unique records.

| Page | Collections | Products |
| --- | ---: | ---: |
| All | 148 | 551 |
| Stone | 34 | 152 |
| Marble | 13 | 73 |
| Terracotta | 4 | 17 |
| Wood | 5 | 23 |
| Concrete | 13 | 87 |
| Metal | 4 | 15 |
| Terrazzo | 2 | 4 |
| Decorative | 4 | 15 |
| Patterned | 1 | 7 |
| Artistic | 2 | 4 |
| Bricklane | 1 | 0 |
| No look assigned, included in All only | 65 | 154 |

Wallpaper has no entries. Terracotta contains Florim SensiTerre with 11 products, Provenza Fornace Provenza with 6, and WOW Design Cottage and Roots with none.

### Order and pictures

The opening six are an editorial choice for this review. SensiTerre, DIN, Lunaris, Nativa, Fayenza and Fornace Provenza put a different maker in each position. Follow with a mix of makers and ranges. On a look page keep their relative order. Start the products with photographed pieces of different shapes and makers, then take one from each series in turn, placing missing pictures last. Use any explicit record order in the build. No new ordering field is required.

### Comparing more collections

- Default to two columns below 600 px, three from 600 px, four from 1051 px and five from 1320 px. At 1440 px the first photograph is 255 × 318 px. Small categories such as Terracotta start with four columns on a wide screen. Keep the chosen size when a filter leaves a single result.
- Plus enlarges the cards and minus fits more across, up to seven on a wide screen. Store the preference for this tab session by view and screen width group. Keep it when following a look link or changing language. If storage is unavailable, keep the selection on the current page.
- Reserve a 44 px target for the round save button even when the visible circle is smaller. Keep room photographs separate from the colour samples in the filter sheet.

### How matching works

- Name search reads the card name and maker, including the parent collection on a product. Case, accents and separators are ignored. An additional search field narrows long lists of choices. It accepts a multiplication sign or an x in a dimension. The more frequently documented collection values come first.
- Any checked value within a group can match. All active groups must agree. Each group offers values compatible with the **other** groups. Chips remove a single choice. Closing the sheet keeps live changes. A different look opens its own unfiltered page.
- Collections and products match independently. A large floor tile in a collection gives no size, slip class or colour to a related skirting. A product can match even when the collection’s base tiles do not. This is why the two counts can differ.
- In a collection, read the surface by the key of `formats`, the dimension from the row’s `format`, and the colours from the IDs in that row’s `codes`. Use `colours[].base` where given, otherwise `name`. Separate palette entries or unlinked sizes support individual choices only. SensiTerre has six bases across 16 entries. Its Canneté surface at 60x120 cm matches Mattone and Sabbia.
- In a product, join the same format row’s code keys to `finishes[].id`. Use the printed finish name and `group`, otherwise its own Surface or Finish key fact. Where no format table exists, use the product’s own size fact, preferring Nominal size to a tolerance paragraph. Preserve printed units. A unitless size stays as printed under the product-sheet lock. A numeric thickness carries mm.
- Greek filter labels group plain Matt and Matte as Ματ and plain Gloss and Glossy as Γυαλιστερό. Preserve qualified surfaces such as Ματ - R10 and Ματ - R10 + PTV separately. English keeps the maker spellings, combining case variants. Parentesi uses the short phrase “Matt glaze” from its longer finish description.
- Show a small material image beside a colour only when the matching ranges identify one common sample. Use the first documented swatch of a base. The room on a collection card always represents the collection.
- For one selected colour, use a matching `finishes[].image` into that product’s `gallery[]`, respecting surface group and size. Where more than one matches, show the first pictured match. Only a single matching coded row adds `?cod=` to the product address. For example, Onda 5 Mattone links to `?cod=787177`. A product with a shared drawing keeps it. If other finishes have photographs but this choice has none, show Image pending. The shortlist stores the picture and link as they were when saved.
- The compact `data-options` on each card holds one group per evidenced combination of surface and size, with the colour IDs that belong to it. IDs point to the respective checkbox lists in that file. Zero marks an unknown value. The shared gallery lookup at the end of `proposal.js` covers the 345 products with finish pictures. Build both from the imported records. No second catalogue or scraping step is needed.

## 4. Search and answers

### Heading outline

- H1 Πλακάκια / Tiles, followed within the same heading by the full taxonomy name on a look page, for example Όψη terracotta / Terracotta look.
  - H2 Συλλογές / Collections, visually hidden after enhancement. H3 for every collection name.
  - H2 Προϊόντα / Products when present, visually hidden after enhancement. H3 for every model name.
  - H2 Φίλτρα / Filters when the sheet opens. H2 for the record name in the review-only dialog.
  - H2 Δείτε τα πλακάκια από κοντά / See the tiles in person.

### Answers and evidence

| Question | Where | Source | In the initial HTML? | If absent |
| --- | --- | --- | --- | --- |
| Who distributes these tiles and who makes them? | Site header and maker above each card name | Category and brand labels, site identity | Yes | Leave unknown maker information out |
| Which looks are represented? | Text links and dedicated pages | Taxonomy and collection `sub` | Yes | Keep the collection in All |
| Can I see more cards at once? | Size controls by the heading | Available width, active view and visitor preference | Both controls are in the HTML. Changing size needs script. | Leave the default size in place |
| How do I compare rooms and pieces? | Two grids with their own links | Category, collection, product IDs, maker and name | Yes, both full grids | Omit an empty grid |
| Is the colour, surface or size documented? | Choices, summaries, facts and the linked sheets | Palette, format codes, surface groups, finishes and key facts | Yes for labels and card facts. Intersections require script. | No inferred combinations |
| Does this particular piece have that finish? | Product view, card picture and product link | Finish ID, gallery index, group, format codes | Default image and link, yes. Selected state requires script. | Shared drawing or labelled placeholder |
| How do I keep or discuss a tile? | Plus button, list and visit action | Record ID, link, shared contact and showroom records | Contact and links, yes. Saving requires script. | Keep contact |
| Can I order this exact combination or use it in a specific project? | Collection or product sheet, then enquiry | Maker evidence on those pages | No guarantee on the listing | Leave for the showroom to confirm |

### Alternative text

- The look index is text only. Colour samples beside filter labels are decorative and take empty alt text.
- A collection photograph uses the localized `media.card.alt` describing the room and documented material. Use the supplied focal position, as for Fornace Provenza.
- A product uses its own picture’s alt text, identifying drawings as such. A selected front view names the model, colour and applicable group. A missing image has a visible label.

### Publication handover

Use a stable pair of routes per page, `/categories/tiles/` and `/en/categories/tiles/`, with `<sub>/` appended for each published look. The local filenames model these routes. The H1, look links, maker labels and all cards exist before script runs. In WordPress use published records, real bilingual child links and corresponding reciprocal language links. Use the page’s own language URL as canonical. Do not add filter combinations or review pages to the sitemap. Keep review indexing restrictions.

Proposed for the build are the category and optional look name with the site name as title, a description drawn from the visible heading, maker names and counts, the first card as social image and a CollectionPage with the visible collection ItemList and breadcrumb trail. Metadata, canonical and language tags, structured data, sitemap and responsive image derivatives belong to the build. Validate them on staging. No product offers or ratings. The first collection photograph has high priority. Other images are lazy with reserved frames.

## 5. What changed from the page as it stands, and why

The pack shows one collection and one look. The proposed catalogue reads the full record set, opens with a single line of look names, and keeps separate routes for real looks. The old count treated SensiTerre textures as colours. Counting bases makes the card agree with the collection. Direct product access and the shared list let a visitor compare pieces without opening several series first. The filter drawer replaces the pack’s sort and filter bar. The header, search, footer and assistance layout stay shared.

### Wording for approval

| Greek | English |
| --- | --- |
| Πλακάκια ανά όψη · Όλα · Όλα τα πλακάκια · Όλες οι όψεις | Tiles by look · All · All tiles · All looks |
| Μέγεθος καρτών · Μεγαλύτερες κάρτες · Μικρότερες κάρτες · Στήλες | Card size · Larger cards · Smaller cards · Columns |
| Πέτρα · Μάρμαρο · Terracotta · Ξύλο · Τσιμέντο · Μέταλλο · Terrazzo | Stone · Marble · Terracotta · Wood · Concrete · Metal · Terrazzo |
| Διακοσμητικά · Μοτίβα · Καλλιτεχνικά · Bricklane | Decorative · Patterned · Artistic · Bricklane |
| Προβολή καταλόγου · Συλλογές · Προϊόντα · Φίλτρα | Catalogue view · Collections · Products · Filters |
| Συλλογή ή προϊόν · π.χ. · Αναζήτηση στις επιλογές | Collection or product · e.g. · Search options |
| Εργοστάσιο · Χρώμα · Επιφάνεια · Διάσταση | Brand · Colour · Surface · Size |
| Ματ · Γυαλιστερό · Σατινέ · Ματ υάλωμα | Matt or Matte · Gloss or Glossy · Satin · Matt glaze |
| Καθαρισμός · Αφαίρεση · Εμφάνιση · Κλείσιμο | Clear all · Remove · Show results · Close |
| Δεν βρέθηκαν επιλογές. · Δεν βρέθηκαν αποτελέσματα για αυτές τις επιλογές. | No options found. · No results for this selection. |
| Περισσότερες συλλογές · Περισσότερα προϊόντα · Ν από Μ | More collections · More products · N of M |
| χρώμα / χρώματα · διάσταση / διαστάσεις · προϊόν / προϊόντα | colour / colours · size / sizes · product / products |
| Εικόνα σε αναμονή · Προσθήκη στη λίστα επιλογών | Image pending · Add to shortlist |
| Προϊόντα συλλογής · Επικοινωνήστε μαζί μας | Collection products · Contact us |
| Δείτε τα πλακάκια από κοντά | See the tiles in person |
| Συγκρίνετε χρώματα και επιφάνειες στις εκθέσεις μας στο Περιστέρι και στο Κολωνάκι. | Compare colours and surfaces at our showrooms in Peristeri and Kolonaki. |

## 6. Needs a field

None for this proposal. Maker data comes from the two existing tile locks. The visit copy fills existing assistance slots for review. Afoi Deli can decide the missing look assignments in the existing `sub` field. Only a maker can supply missing measurements or evidence for additional combinations.

## 7. Rules this changes

The owner's revision changes the standard catalogue grid for this family. Allow smaller cards, the homepage size controls and a square collection crop on phones. Use the heading and maker line on each card to identify the category and its makers. Remove the introductory sentence and brand links at the top. Greek uses Εργοστάσιο for the brand filter. These changes apply only to this proposal. The existing collection and product locks stay unchanged.

## 8. Questions for the owner

- Keep the first six collections in this order, with one from each maker?
- Keep the short look labels, Greek surface wording and showroom copy above?

## 9. Not checked

Chromium checked all 24 pages at 320, 390, 760, 761, 980, 1050, 1051, 1250 and 1440 px for page overflow and checked list membership and tab totals. Exercised both languages, the 390 px look navigation, keyboard tabs, dialog focus, Escape and backdrop, filters, clearing, empty results, more results, shortlist persistence, the pilot links and the full Greek lists without scripts. Additional checks covered size limits, separate view preferences, switching widths and looks, expanding all looks, keyboard dismissal and reduced motion. The screenshots use the original picture-store files cached for this browser session.

Still to verify on physical phones, Safari, Firefox and a screen reader. No exhaustive visual review of all 699 card photos or every finish. The static server cannot test native WordPress detail routing beyond the pilot, real email delivery, publication settings or production speed.
