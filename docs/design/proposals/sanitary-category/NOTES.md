# Sanitary ware

## 1. Summary

**sanitary-category** · GPT in Codex · 16 December 2026 · Finish revision from main at `56f26ac`

> Also the "save me" ribbon, needs to be a + symbol. It is a signature of our website identity.
>
> Also we will use the official scrapped images for the cielo finishes. All finished should be round same to the collections before, and same to the ones cielo shows in its website. This will apply to all sanitary ware, cielo is the base of comparison

Use round samples in the Finish filter, card strips and full charts for every sanitary ware maker. The save buttons on both kinds of card already use the shared **+**. Keep those controls as they are.

This revision changes only the sample framing in the approved design. The screenshots use the original category proposal, including its illustrative classifications. The existing [category specification](../../pages/SANITARY_CATEGORY.md) and [lock](../../../locks/sanitary-category.md) remain authoritative for current product mapping, labels, filtering and pagination. Keep the current WordPress implementation of those features when applying the visual change.

**Original brief and revisions from 15 December 2026**

> Design the sanitary ware category page. Family: `sanitary-category`. Pages: `/categories/sanitary/` and `/en/categories/sanitary/`, with its sub-categories (WC and bidets, washbasins, baths). Example: the whole category, with Ceramica Cielo Itaca (`ceramica-cielo-itaca`) as the example collection. Branch: `design/sanitary-category-gpt`. What to collect: `docs/design/collect/sanitary.md` (the page has no records of its own: it shows what the collection and product records hold).
>
> The page must let a visitor find a piece among 4 collections and 51 products of 2 makers by what it is (WC, bidet, washbasin, seat, washbasin with cabinet, fitting) and how it is mounted, as each type line says, by maker and collection, and by finish (every product lists its finishes, each with a sample); then go to the collection or the product. No bath is in the records yet.
>
> Today no sanitary product carries `use` or a mounting fact, and only Teseo has a sub-category (`washbasins`): the kind and the mounting are only words in each type line. In your notes, say which record field each filter, group and sub-category page reads; where no field holds it, list the field to add under your data questions, and never take a value out of a sentence. Order the cards by a rule the records allow, not by hand.

**Owner’s revision**

> I d like the color photos without the white border, like fully hatched. Also maybe the filter menu should resemble more the one of the taps than being a right sliding bar full page

**Owner’s second revision**

> Type and finish should be more visible as actions to select for a user. Mount and kind will also be a major filter role, will we finalize those as we scrape? Also add a bathtub category. Also seperate toilets from bidet

Type, Finish, Kind and Mounting each open in one click above the cards. Finish shows actual samples even when closed. More filters opens maker, collection and search in place as on Taps. Each sample photograph fills its circle.

Toilets and Bidets now have separate pages. Bathtubs stays visible even while empty. Kind, Mounting and the two new product groupings are **samples pending verification**. Agree the fields before scraping, capture the facts with each product, and verify the current 51 as well. See section 6.

Start with four photographs. The name opens the collection. The count beneath it brings its matching pieces into the grid. Try **Itaca → 18 products → Agave → Wall-hung WC, rimless**. Fourteen Itaca pieces list Agave. The full type line narrows those to the WC with code ITVSK. Open its 21 finishes to compare samples or follow its name to the product.

[First screen](screens/opener-el.jpg) · [Toilets by mounting](screens/products-el.jpg) · [Choose Agave](screens/filters-en.jpg) · [Bidets by type on a phone](screens/filtered-en.jpg) · [WC finishes on a phone](screens/itaca-en.jpg)

![Phone, Greek](screens/phone-el.jpg)

![Phone, English](screens/phone-en.jpg)

![Desktop, Greek](screens/desktop-el.jpg)

With `npm run preview` at the repository root, open the links below. The automatic WordPress preview shows the existing theme. This proposal changes only this folder. The records are at review status.

| Destination after build, also under `/en/` | Greek preview | English preview | What backs this view today |
| --- | --- | --- | --- |
| `/categories/sanitary/` | [Όλα](http://localhost:3205/proposals/sanitary-category/) | [All](http://localhost:3205/proposals/sanitary-category/en.html) | All four collections and 51 products |
| `/categories/sanitary/wc/` | [Λεκάνες](http://localhost:3205/proposals/sanitary-category/wc.html) | [Toilets](http://localhost:3205/proposals/sanitary-category/wc-en.html) | **SAMPLE** · 12 toilets from 3 collections. Retain the existing address. |
| `/categories/sanitary/bidets/` | [Μπιντέ](http://localhost:3205/proposals/sanitary-category/bidets.html) | [Bidets](http://localhost:3205/proposals/sanitary-category/bidets-en.html) | **SAMPLE** · 5 bidets from 3 collections. New term and address. |
| `/categories/sanitary/washbasins/` | [Νιπτήρες](http://localhost:3205/proposals/sanitary-category/washbasins.html) | [Washbasins](http://localhost:3205/proposals/sanitary-category/washbasins-en.html) | Teseo and its eight products. A link returns to All for mixed collections. |
| `/categories/sanitary/baths/` | [Μπανιέρες](http://localhost:3205/proposals/sanitary-category/baths.html) | [Bathtubs](http://localhost:3205/proposals/sanitary-category/baths-en.html) | Visible from every page. Zero products. Explain the gap and link to All. |

## 2. The visitor

Someone furnishing a bathroom can compare rooms before they know a model name. Someone specifying a fixture can start with the piece, installation, maker, series, code or finish. The main action is to **open a matching collection or product**. The round plus saves that item to the shared list.

## 3. Sections, in reading order

| Section | Visitor question | Display and evidence | If missing | Phone |
| --- | --- | --- | --- | --- |
| Breadcrumb and heading | Where am I? | Category and optional subcategory names from `content/taxonomy/categories.json`, term `sanitary`, `label[lang]` and `subs[].label[lang]`. The split names for Toilets and Bidets are proposed below. | Skip unavailable translations. | The subcategory sits below the category. |
| Card size | Can I compare more at once? | The approved + and − change columns, remembered per view and width group for this tab. | Default size without storage. Hide controls without script or cards. | Two columns at 390 px, adjustable to one or three. Limit the narrowest screens to two. |
| Subcategories | Which pieces can I browse? | All, Toilets, Bidets, Washbasins, Bathtubs. Underline the current page. Membership below. | Keep unassigned products in All. Bathtubs has a dedicated empty state. | Let whole links wrap when necessary. |
| Two views | Do I know the collection or the piece? | Counts of unique matching collection and product IDs. All starts on Collections. Subcategories start on Products. | With script off both lists are readable. The empty bath preview has a single return link. | Keep the two counts beside Filters. |
| Main filters | What piece and finish do I need? | Visible buttons for Type, Finish, Kind and Mounting. Open one at a time above the grid. Counts and removable choices update with every change. | Omit a group with fewer than two possible choices on that page. Keep selected values removable even at zero results. | Two per row. A third button spans the last row. Finishes appear two across. |
| More filters | Do I know the maker, series or code? | Open maker, collection and search beside Show results. Only search remains on the single-series Washbasins page. | Omit controls when there are no products. | The button reads Filters or Search. Fields stack above the main filters. |
| Collection cards | Who designed it and how many pieces fit? | `media.card`, `brand → brand.name`, linked `name`, Designer value in `keyFacts[]`, `summary` when wide, matching product count and a glimpse of `colours[].swatch`. | Omit absent copy or samples. Show the labelled dot grid for a failed picture. | Two square photographs per row. Compact captions omit the designer and summary. |
| Product cards | Which exact model should I open? | `media.card`, `imageMode`, maker and collection via IDs, linked `name`, complete `type[lang]`, complete values for Code or Article codes and Dimensions in `keyFacts[]`, number of `finishes[]` entries. | Omit missing facts. Never use a part dimension for the whole item. | Two squares per row. Names wrap. A row of finish samples gives way to the count and plus. |
| Finish list | Which part comes in this finish? | A disclosure on each card contains every named sample and any group or code, in record order. The product dialog underlines matching entries. | Without a swatch keep the name. Without finishes omit the disclosure. | Two columns when space permits, with the product and collection destinations below. Native disclosure without script. |
| Saved list and destinations | Can I return to this piece? | The theme saves `id`, kind, name, maker line, image and localized link independently of the filters. Each card has one stretched name link to its record slug. | The local server has Itaca and its 18 products. Ordinary clicks on the other three collections and 33 products open an in-page review using the same HTML. Remove that interception in WordPress. | Native modal, scrollable content, persistent close action. |
| Visit | Where can I compare samples? | Existing listing assistance block and contact link, proposed wording for the `assist.title` and `assist.body` placeholders. Showrooms come from shared site settings. | Keep the contact action if text is absent. | Existing stacked band and footer. |

### Which records count

The category has no catalogue record of its own. Use [the sanitary collection guide](../../collect/sanitary.md). Resolve each language at its publication stage. For this snapshot, start with `collection.category === "sanitary"` and join `product.collection` to `collection.id`. A product category check by itself finds 47. Four Itaca fittings have `category: null` and add 40 finish entries. Count each product ID once.

| Collection | Products | Product finish entries | Collection subcategory |
| --- | ---: | ---: | --- |
| Ceramica Cielo Itaca | 18 | 515 | None |
| Ceramica Flaminia APP - APPLIGHT | 13 | 125 | None |
| Ceramica Cielo Enjoy | 12 | 200 | None |
| Ceramica Cielo Teseo | 8 | 282 | `washbasins` |
| **All** | **51** | **1,122** | |

The taxonomy provides names and slugs, never product membership. On a populated subcategory use **explicit product membership first** (proposed `product.sub[]`), otherwise a parent's nonempty `collection.sub` for a single-purpose series. Show only matching children, and each of their collections once. Keep unknown products in All. Use neither a guessed collection-wide classification nor a test on the words of a name, description, type, slug, caption or source URL.

- **Toilets** keeps `/wc/` and reads `sub = wc`. Change the combined term label to Λεκάνες / Toilets. No verified assignments exist. The design uses the existing **sample** kind `wc` on 12 products across Itaca, APP and Enjoy.
- **Bidets** adds `/bidets/` and reads `sub = bidets`. Add Μπιντέ / Bidets to the taxonomy after Toilets. The design uses the existing **sample** kind `bidet` on five products across the same collections. Both samples preserve the product order in All. A shared type line can still appear in both lists. Never use that line to decide membership.
- **Washbasins** reads `sub = washbasins`. Only Teseo has that collection field. Itaca, Enjoy and App remain entirely available under All. The page makes no claim that Teseo is the sole maker of basins.
- **Bathtubs** uses the existing `baths` term and reads `sub = baths`. The link is always visible. Until the first verified bath is published, show the empty message and a return to All, with no filters, product cards, or invented launch date. Keep the empty route out of indexing and the sitemap.

### Filter and group field map

| Control or group | Reads | Matching rule |
| --- | --- | --- |
| Type | Whole `product.type.el` or `product.type.en` | One checkbox per distinct complete localized label, 32 Greek and 35 English. The little search field narrows labels. Selection compares the entire label. Keep combined lines such as Enjoy’s “wall hung wc & bidet” intact. |
| Maker | `product.brand` → `brand.id`, `brand.name` | Match IDs. The two values are Ceramica Cielo and Ceramica Flaminia. The collection card reads its own `brand`. |
| Collection and the count under its card | `product.collection` → `collection.id`, `collection.name` | The count opens Products for that ID, keeping other active groups. |
| Finish within maker | `product.brand` and documented `product.finishes[].name`, `.swatch` | Compare complete names in both languages, case folded within that maker. One string supplies both languages when untranslated. There are 33 Cielo and 18 Flaminia choices. Display one actual sample from the first qualifying product. The Finish button previews up to four evenly spaced options from this list, or the checked ones after selection. On narrow screens show fewer as space allows. Distinct finish names stay separate even if images coincide. |
| Finish rows and parts | `finishes[].id`, `.name`, `.swatch`, `.group`, `.note` | Retain every original row, including a colour repeated for different parts. Teseo has explicit groups. Within this pilot only, Itaca’s complete notes are group labels and App’s complete notes are finish codes, as documented in the guide. Enjoy has one ungrouped list. Never parse note text to decide its role. |
| Name, type or code | Whole maker, collection and product names, localized type, displayed code and dimension values, App’s finish codes | A text query ignores accents, case, punctuation and spaces. Typing switches to Products and keeps focus in the search box, as on Taps. It searches printed text. No query creates a new fact or classification. |
| Kind · SAMPLE | Needs a field. Illustrative `data-sample-kind` in the proposal only | Six suggested choices, tagged ΔΕΙΓΜΑ or SAMPLE, on 47 cards. The floor module, urinal cover and two shelf compositions remain unassigned. |
| Mounting · SAMPLE | Needs a field. Illustrative `data-sample-mount` only | Six example choices on 32 cards. One example admits two mountings. Missing and ambiguous cases can still be found by the complete type. No cabinet installation is attributed to the basin. |

Within a group any checked choice qualifies. Across groups **one product must satisfy all choices**. Count a product once even if two parts match. Keep a collection only when it has a matching child. The counts beside options reflect the other groups. Omit these counts for the two makers and in the two-column phone finish list. Search within the long lists changes the visible choices only. Removing chips, clearing or switching views never changes the source order.

Use a round frame for every finish in the filter heading, its choices, collection and product cards, selected previews and full charts. Use each maker’s own collected material photograph for the exact finish, with Cielo as the visual reference. Clip the corners of the 1:1 frame at 50% radius. The current samples use a slight 1.05× enlargement to clear the white margin while keeping the highlights, grain and both halves of a split finish. Keep the original file unchanged. Check new suppliers for different margins. If an image is unavailable, keep its name and omit the sample.

The default strip previews up to five evenly spaced entries in record order. For filtered results the strip uses matching product samples, including cabinet finishes outside the series ceramic chart. A name match means at least one listed part has that finish. It makes no promise about a combination of parts or an exact photographic match.

### Order and layout

1. Sort collections by numeric `order` if present, missing last. Break ties by descending total child count before filtering, then case-folded full `name` and `id`. There are no explicit orders today. Itaca comes first because it has 18 children.
2. Within each collection take numeric product `order` first, missing last. Within ties show products with a Code or Article codes key fact first, then case-folded full `name` and `id`. Take one from each series in collection order and repeat until exhausted. Skip empty groups. Each view retains that relative order as filters narrow it.
3. Default to two columns below 600 px, three from 600 and four from 1051. Plus makes cards larger, minus makes them smaller. Keep room photographs 4:5 on wide screens and square on phones. Products stay square, with isolated subjects contained at the theme’s 8% inset. Keep at least twelve products per reveal, rounded up to whole rows. Move focus to the first new link.
4. Use tab arrows, Home and End for views. Checking Type, Kind or Mounting takes the visitor to Products. Finish updates the current view. An open control has a heavier border and minus sign. Show results or Escape closes the current group and restores focus. Escape in the collection choices returns to Collection first. Enter in the main search closes More filters. Keep choices visible and independently removable above the grid.
5. The separate product and collection reviews use a dialog. Keep focus inside until close. Escape or the backdrop closes it and returns focus to the opener. The shared saved list stays separate. Filter state is local to this page. The language switch links the matching preview and resets filters. The size preference lasts for the tab session.

## 4. Search and answers

### Heading outline

- H1 Είδη υγιεινής / Sanitary ware, followed by the localized term on a subcategory.
  - H2 Συλλογές / Collections, visually hidden after enhancement. H3 for each collection name.
  - H2 Προϊόντα / Products, visually hidden after enhancement. H3 for each product name. These two sections switch order on a subcategory.
  - H2 naming the inspected item appears only in its open dialog. Φίλτρα / Filters labels the inline region.
  - H2 Δείτε τα φινιρίσματα από κοντά / See the finishes in person.

The bath preview replaces the lists, filters and item dialog with an H2 saying that the catalogue has no baths yet.

| Visitor question | Where answered | Evidence | In initial HTML? | If absent |
| --- | --- | --- | --- | --- |
| Who makes these pieces? | Collection and product labels | `brand → name` | Yes | Require an identified maker before publication. Afoi Deli supplies the products. |
| Which collections can I compare? | Named photographs and counts | `collection.name`, Designer key fact, `product.collection` | Yes | Omit absent designer. Recount published children. |
| Which pieces belong to this subsection? | Term navigation and grids | `collection.sub` and proposed `product.sub[]` | Yes for Teseo. Toilets and Bidets show sample classifications. | Keep unknowns in All. Show the empty Bathtubs page until records exist. |
| Is this the type or installation I need? | Type line and its filter | `product.type[lang]` verbatim | Yes | Never separate a combined line into claims. |
| Can I ask for only wall-hung WCs across every maker? | Kind and Mounting above the grid | Proposed `product.kind` and `product.mounting[]` | No verified independent fields. The mock choices carry SAMPLE. | Withhold the separate controls pending verification. |
| What sizes and codes are known? | Card facts and finish rows | Whole named key facts and App’s `finishes[].note` | Yes where present | Omit the line. Never measure a photograph or drawing. |
| Is my finish offered for this product and part? | Finish disclosure | The product’s own `finishes[]`, headings and samples | Yes, including the closed content | Keep missing part assignments ungrouped. Never offer the series palette as product options. |
| Is this the piece pictured in my chosen finish? | Swatches and a short notice when filtered | `media.card` represents the piece. An exact image would require verified `finishes[].image → gallery[]`. | The representative photograph and the swatch are in the HTML. Exact match unconfirmed. | Keep the card photograph. Do not recolour it. |
| Can I open or keep it? | Name link and save toggle | `slug`, `id`, name, brand, card image | Links yes. Save needs script. | The preview handles missing pilot routes as described above. |
| Where can I compare finishes in person? | Visit band | Shared showroom names and contact path | Yes | Retain contact link. |

**Picture alternatives.** Use the localized `media.card.alt` for the room, detail or piece. Name a finish only if the source identifies it. Do not add a colour from a filter. A swatch has empty alt beside its printed name. Small preview strips are decorative. Keep the system’s labelled placeholder for missing card images.

### Search and publication

| Decision | Proposal | Implementation |
| --- | --- | --- |
| Intent, evidence and structure | Category heading, maker-labelled cards, full types, key facts, samples and paths in HTML. | Verified in both snapshots. |
| Metadata and ownership | The theme or one chosen SEO owner writes localized category and term titles, a description from visible makers and range, and the first suitable collection photograph. | Pending WordPress build. |
| URLs and translations | Self-canonical for each populated route in its language, reciprocal language links by term ID. Review the existing WC and basin destinations before switching. | All five language pairs checked in the browser. Verify redirects and canonical tags on staging. |
| Discovery | Only published populated categories and records in search and sitemap. Keep review pages, sample states, internal queries and filter combinations out. | Pending build and launch checks. |
| Structured data | CollectionPage, visible ItemList and breadcrumb trail from the same records. No offer or rating data. | Pending build and validation. |
| Media and performance | First visible card has priority. Reserve frames and defer other images. Use responsive sizes in WordPress. Measure mobile image transfer, layout shifts and interaction latency on staging. | Local layout checked. Production measurements pending. |

## 5. What changed from the page as it stands, and why

- The pilot page listed one collection and 14 products. The new view includes all 51, keeps mixed ranges discoverable, and puts the product count directly below the photograph.
- The compact text navigation, card sizing and tabs follow the approved tile category. The proposal loads that existing stylesheet and scopes its additions to `.sanitary`. There are no edits to the locked family or shared frame.
- Type and Finish now sit beside Kind and Mounting above the cards. More filters retains the Taps layout. The long lists for type and finish have their own search and scroll area.
- Toilets and Bidets now have separate destinations. A visible Bathtubs link opens a clear empty state.
- Round samples preserve the maker’s photographed surface and edge shading at every size.
- Each product can reveal its own sample chart without leaving the grid. A single named finish narrows the available products and brings the relevant swatch onto their cards.

### Interface wording for approval

| Greek | English |
| --- | --- |
| Όλα · Λεκάνες · Μπιντέ · Νιπτήρες · Μπανιέρες | All · Toilets · Bidets · Washbasins · Bathtubs |
| Μέγεθος καρτών · Μεγαλύτερες κάρτες · Μικρότερες κάρτες · Στήλες | Card size · Larger cards · Smaller cards · Columns |
| Προβολή καταλόγου · Συλλογές · Προϊόντα | Catalogue view · Collections · Products |
| Φίλτρα · Περισσότερα φίλτρα · Αναζήτηση · Τύπος · Εργοστάσιο · Συλλογή · Όλες οι συλλογές · Φινίρισμα | Filters · More filters · Search · Type · Maker · Collection · All collections · Finish |
| Όνομα, τύπος ή κωδικός · π.χ. Itaca, κρεμαστή, ITVSK | Name, type or code · e.g. Itaca, wall-hung, ITVSK |
| Αναζήτηση στον τύπο · Αναζήτηση φινιρίσματος | Search type lines · Search finishes |
| Είδος · Τοποθέτηση · ΔΕΙΓΜΑ | Kind · Mounting · SAMPLE |
| Λεκάνη · Μπιντέ · Νιπτήρας · Κάθισμα · Νιπτήρας με έπιπλο · Αξεσουάρ | WC · Bidet · Washbasin · Seat · Washbasin with cabinet · Fitting |
| Κρεμαστή · Δαπέδου · Σε επαφή με τον τοίχο · Ελεύθερη · Επικαθήμενη · Με κολώνα | Wall-hung · Floor-standing · Back to wall · Freestanding · On top · Pedestal |
| Προβολή αποτελεσμάτων · Καθαρισμός · Αφαίρεση · Κλείσιμο | Show results · Clear all · Remove · Close |
| Δεν βρέθηκαν επιλογές. · Δεν βρέθηκαν προϊόντα για αυτές τις επιλογές. | No matching options. · No products match these choices. |
| προϊόν / προϊόντα · φινίρισμα / φινιρίσματα | product / products · finish / finishes |
| Περισσότερες συλλογές · Περισσότερα προϊόντα | More collections · More products |
| Δείτε το προϊόν · Δείτε τη συλλογή · Προϊόντα συλλογής | View product · View collection · Collection products |
| Προσθήκη στη λίστα επιλογών · Εικόνα σε αναμονή | Add to saved list · Image pending |
| Τα δείγματα δείχνουν την επιλογή σας. Οι φωτογραφίες μπορεί να δείχνουν άλλο φινίρισμα. | Swatches show your selection. Photos may show another finish. |
| Η ταξινόμηση των προϊόντων είναι ενδεικτική. | Product classifications are illustrative. |
| Για νιπτήρες από άλλες συλλογές δείτε όλα τα είδη υγιεινής. | For washbasins in other collections, see all sanitary ware. |
| Δεν υπάρχουν ακόμη μπανιέρες στον κατάλογο. · Όλα τα είδη υγιεινής | There are no bathtubs in the catalogue yet. · All sanitary ware |
| Δείτε τα φινιρίσματα από κοντά | See the finishes in person |
| Κλείστε ραντεβού στο Περιστέρι ή στο Κολωνάκι για να συγκρίνετε τις επιλογές σας. | Book a visit to Peristeri or Kolonaki to compare your choices. |

## 6. Needs a field

### Data questions

| Question and proposed field | Who supplies it | Until then |
| --- | --- | --- |
| What is the piece? Add a controlled `product.kind` for WC, bidet, washbasin, seat, washbasin with cabinet, fitting or bathtub. | Afoi Deli approves the vocabulary. The collector records each maker’s verified classification. Today `use[]` is absent on all 51 and its enum permits only basin, bidet, shower, bath and kitchen. | Use full type lines. Discard `data-sample-kind` in the build. No assumption that a fitting for a WC is itself a WC. |
| Which mounting or mountings apply to this piece? Add `product.mounting[]` with stable keys. Preserve a documented Mounting key fact for display. If a composition needs separate assignments, record the part with its mounting. | Maker’s explicit installation data or checked technical sheet, entered by the collector and reviewed by Afoi Deli. No product has a Mounting fact today. | Leave unknown or conflicting options blank. Remove `data-sample-mount`. For example, Enjoy’s EJLA60 name and type point in different directions. |
| Which pages should include a product from a mixed collection? Add `product.sub[]` with validated sanitary taxonomy IDs. Keep `collection.sub` as a fallback only for a complete single-purpose collection. | Afoi Deli assigns the navigation membership. Decide where to put fittings, covers, seats, shelves and modules. | Leave unassigned items in All. Discard sample assignments for Toilets and Bidets. |
| What is the finish for, and is the photograph exact? | Use existing `finishes[].group` consistently instead of Itaca’s overloaded note. Recheck `finishes[].image` against the maker and `gallery[]`. No new category field is required. | The 16 image references need review. On `ceramica-cielo-itaca-wall-hung-rimless`, Agave points to index 2, captioned Lino. Leave mappings unchanged until checked. |

### Scraping and review

1. **Before collection**, agree stable keys and Greek and English labels. The build needs the new product fields in the collector, import process and records. Split the combined `wc` term by keeping `wc` for toilets and adding `bidets` in the category taxonomy. Update the shared navigation and language links together. Preserve `washbasins` and `baths`.
2. **During each scrape**, record the maker’s explicit product classification and installation options for the exact article, including version and part when applicable. Retain source URL, date and supporting label, table or checked technical sheet. Record multiple legitimate mountings separately. A wall-mounted cabinet does not establish how the basin is installed.
3. **When evidence is missing**, keep the field empty and log the gap. Send conflicts for review. Enjoy EJVS and EJBS share a type line. Neither that line nor any sentence, item name, code, URL, photograph or sample ID determines a classification. Afoi Deli confirms navigation membership separately.
4. **Before enabling these filters for customers**, backfill all 51 existing pieces, including manually maintained Itaca and the four fittings. Report verified, unknown, conflicting and inapplicable counts by maker and field on each refresh. Check separate toilet and bidet memberships, multiple mountings, and product counts by finish in both languages. Publish only verified values. Unknowns stay browsable in All with their complete type lines.

All proposed data belongs to source records and the import process. No new category record, manual order list or editing panel is required. The SAMPLE values are disposable design examples. Never promote them to product evidence.

## 7. Rules this changes

The owner requested a visual exception to the general square swatch rule (`radius-none`) for every sanitary ware finish. For the [sanitary category lock](../../../locks/sanitary-category.md), this affects the appearance of the samples in section 1’s collection cards, finish list and Finish filter, and section 4’s initial previews, selected samples and on-demand charts. The lock does not prescribe their shape. The 1:1 dimensions, source fields, counts, loading, fallbacks and save actions all stay the same. Keep cards, product photos and other controls in their existing shapes.

The compact category layout follows the approved tile category precedent, with the inline filter layout from Taps. Relative to the general design rules, collection cards start four across on desktop and square on phones, and the size controls allow other column counts. The desktop grid uses the tighter category row spacing. These choices keep the four series together and make the controls familiar. No shared rule or existing lock file changes. The owner’s revised navigation supersedes the combined WC and bidet label and the usual omission of empty categories for Bathtubs. This proposal leaves the shared taxonomy, collector and theme untouched.

## 8. Questions for the owner

No new questions for this change. The original classification questions below are retained for context. See the current category lock for the decisions in use.

- Should seats and toilet fittings also appear under Toilets, bidet fittings under Bidets and basin fittings under Washbasins? For now they remain in All.
- Should a basin with a cabinet also appear under a plain washbasin filter, or remain a separate kind? The sample keeps the two separate.
- Keep the matching product count as the way into a series’ pieces, with the name reserved for its collection page?

## 9. Not checked

For the finish revision, local Chromium checks covered Greek and English, 390 and 1440 px, round framing in the filter and card previews, the 21-sample Itaca chart, Escape and saving with the shared plus button. The eight refreshed screenshots use the original picture-store files cached locally. No WordPress build was changed or tested for this revision.

During the original review, Chromium checked all ten snapshots at 320, 360, 390, 600, 760, 761, 980, 1050, 1051, 1320 and 1440 px. Both main pages were checked against the records for all 51 product destinations, complete type lines, photos and 1,122 finish names, IDs and sample paths. Opened all 51 charts in both languages and verified all 19 Itaca routes per language on the preview server. Checked the visible controls and inline panels on every populated page, all five language pairs, separate toilet and bidet examples, and the empty Bathtubs route. Also exercised keyboard tabs, group and panel dismissal, dialog focus, Escape and backdrop, multi-maker choice, zero results, clear and remove, code search, type plus finish, sample controls, load more, grid sizing, saved toggles, reduced motion and both main pages with script off. Screenshots use the actual picture-store files cached for this run.

Still pending are physical touch devices, Safari, Firefox, a screen reader, editorial and rights sign-off, the missing classifications, verified finish photographs, and WordPress integration including non-pilot routes, email, search indexing and production speed. The screenshots are design review material.
