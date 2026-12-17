# Bathroom furniture · Draft

## 1. Summary

**furniture-category** · GPT in Codex · 17 December 2026 · Based on main `6116484`. The two pages are
`/categories/furniture/` and `/en/categories/furniture/`. The example is the full category, with Inda Testadura as
the pilot. This is a design study on the records available today, pending the data work in [D-113](../../../DECISIONS.md#d-113--2026-12-17--bathroom-furniture-four-kinds-of-product-its-own-template-units-in-both-categories-data-first).

> Draft the bathroom furniture category page. Family: furniture-category. Pages: /categories/furniture/ and /en/categories/furniture/. Branch: design/furniture-category-gpt. This is a DRAFT: read docs/design/explore/furniture.md and D-113 in docs/DECISIONS.md first. A furniture product is one of four kinds: unit (Cielo Ares, Ermes), top (Inda Testadura's 25 tops), composition (Zebis Smile's sets), module (later). Units with a washbasin (also Itaca 128 from sanitary) appear here too. Antonio Lupi Street is a collection only, with configurations, no products. Let a visitor find a piece by kind, mounting, width, maker and collection, then go to it or save it. Its sanitary sister is locked: docs/locks/sanitary-category.md. Sizes and codes are mostly missing in today's records: the page must read well without them.

**Try it.** Run `npm run preview` and open [Greek](http://localhost:3205/proposals/furniture-category/) or
[English](http://localhost:3205/proposals/furniture-category/en.html). The footer swaps these two drafts.
GitHub's WordPress preview still shows the existing theme.

[Mixed products](screens/products-el.jpg) · [Testadura tops](screens/tops-el.jpg) ·
[Smile compositions](screens/compositions-en.jpg) · [Width choices](screens/width-en.jpg) ·
[Wall-hung Itaca 128](screens/itaca-en.jpg)

![Desktop, Greek](screens/desktop-el.jpg)

![Phone, Greek](screens/phone-el.jpg)

![Phone, English](screens/phone-en.jpg)

## 2. The visitor

An architect with a width in mind can go straight to the pieces. Someone starting with a room photograph can
open the collection or use the count below it to compare just its pieces. The main action is to **open a piece**.
The separate + saves the piece or collection to the existing list.

Try **Width → Cabinet width only → 128 cm**. Two Itaca units remain. **Mounting → Wall-hung** leaves one.
The name opens the same product as in sanitary ware. The + saves its original ID, so both routes refer to one choice.

## 3. Sections, in reading order

| Section | Visitor's question | Contents and source | When absent | Phone |
| --- | --- | --- | --- | --- |
| Trail, heading, + and − | Where am I? Can I see more at once? | Localised furniture term in `content/taxonomy/categories.json`. Size changes the active grid independently. | No script hides the controls. Both lists remain readable. | The size buttons share the tabs' row. |
| Views and kind | Do I want a series, a unit, a top or a set? | Collections first. Counts use distinct IDs. Native radios switch to products for a specific kind. Draft mapping below. | Leave out an unrepresented kind. A piece without a kind stays in All. | Kind has its own row, without a drawer or horizontal scroll. |
| Four filters | Which ones fit? Who makes them? | Cabinet mounting, scoped width, maker and collection. Options and counts use the same matching piece. Checkboxes narrow immediately. Escape or Show results closes the open group. | Unknown facts stay out of choices. A specific selection requires evidence. An empty group explains the gap. A zero match leaves the selections and reset in reach. | Two by two. Each group opens underneath, across both columns. |
| Collection grid | What does this range offer? | `media.card`, `brand` → maker name, `name`, linked `slug`, matching product count by kind. Round samples use only the series' own `colours[].swatch`. The count opens these products and retains the other filters. | No invented swatch. Missing or failed pictures use the shared dot grid. No count action without pieces. | Two across, with the series samples omitted where space is tight. |
| Configured collections | Where can I see the system? | Same collection identity and picture, a sentence from `summary`, and the number of `configurations.rows`. A wide card follows the grid. Street has 44 configurations and one link to the collection. | Show this treatment for a system with rows and no products. Omit the block if none match. | The image stays wide, above the text. |
| Products | Which exact piece should I open or save? | `media.card`, `imageMode`, maker, series, model, concise text from `name`, `type`, `summary` or the collection's description. Add measured width with scope when known. One stretched link and a separate shared save toggle. | Leave out each missing part. No empty specification row. A failed image keeps the name, action and picture space. | Two square images across. Captions wrap. More products adds 24 at a time. |
| Visit band | Can I compare finishes in person? | Existing shared band with the wording proposed in the sanitary design, leading to the localised contact page. | Use the shared settings in production and omit placeholder copy. | Stacks as in the shared frame. |

### Which pieces appear

| Collection | View in this draft | Evidence |
| --- | --- | --- |
| Ceramica Cielo Ares and Ermes | 2 units | One record per collection, each a cabinet with a washbasin |
| Ceramica Cielo Itaca and Teseo | 6 + 2 units | All sanitary products with `kind: vanity`. Only those products join the two parent collections here. The standalone floor module and fittings stay out. |
| Inda Testadura | 21 tops | The [collector](../../../../scraping/INDA/TESTADURA/data/collected.json) documents 25 tiles in `collection.washbasinCardsNote`. Two unnamed tiles return to the series. Of 23 named pages, Giglio and Leonardo were unread. Leonardo Fusion has a separate record. Each of the 21 available IDs appears once. |
| Zebis Smile | 20 compositions | One photographed set per record. The short caption pairs the base or drawer detail with the named basin from `summary`. It makes no promise about what is sold together. |
| Antonio Lupi Street | 1 collection, 0 products | Its 44 printed configurations stay together. The saved ID is the collection's. Only its cleared `media.card` is used. |
| Future modules | 0 | Add a fourth choice when the first independently sold module has its own record. |

**Total** · 4 makers, 7 collections, 51 products. The 43 native products and 8 sanitary vanities retain their own
language-specific paths. All counts describe the review records at this revision.

The opening row introduces one collection for each represented kind. The product grid rotates through the three
kinds while they have pieces left. The first four examples are Ares, Alicudi, Matrix 070 and Itaca 128. Maintain the
same order through filtering. Use a stable editorial order with a name and ID fallback in the build. Never branch
on a maker name or slug.

Selections within a checkbox group are alternatives. Every selected group and the chosen kind must match a single
piece. Count each matching product once even when several formats match. Recalculate each group's alternatives
with the other groups applied. A collection stays when at least one product qualifies. A configured collection
qualifies directly for maker and collection only. Mark its choices with a collection or configuration count.
When only systems match, show Collections. With a mixed selection in Products, a text button returns to Collections.

## 4. Search and answers

**Heading outline** · H1 Έπιπλα μπάνιου / Bathroom furniture. H2 Συλλογές / Collections, H3 per collection
including Street. H2 Προϊόντα / Products, H3 per piece. With script, the two list headings are visually hidden and
the named tabs control their panels. H2 Δείτε τα φινιρίσματα από κοντά / See the finishes in person in the visit band.

| Question | Where answered | Record source | Initial HTML | Missing evidence |
| --- | --- | --- | --- | --- |
| Which makers and series can I browse? | Collection headings, maker lines and links | Collection `brand`, `name`, `slug`, maker `name` | Yes | Require identity for publication |
| Is this a unit, top, composition or module? | Kind row, collection counts and product captions | D-113 mapping and product `kind`, `type`, `summary` | Yes, hand-mapped for this draft | All only until classified |
| Is the cabinet wall-hung or on the floor? | Mounting and the unit's caption | Printed names, type lines and Ares collection summary, pending furniture `mounting[]` | Yes where stated | No mounting based on the basin or a photo |
| Will it fit the space? | Width groups, chip and card | Whole dimensions or explicitly scoped cabinet dimensions in `keyFacts[]`, later `formats[]` | Yes where stated | Omit unverified widths. A cabinet measurement cannot establish total clearance. |
| What does the set show? Is everything included? | Composition caption and link | `summary`, later `parts[]` and `scope.included` | Yes for named parts | No inclusion, colour compatibility or price claim |
| Can I order by code? | Follow the product link for detailed choices | Future format and part codes | No verified model codes in the grid | Do not present a part, finish, suffix or basin reference as the set's code |
| How can I see Street's options? | Landscape collection card and link | Collection `configurations.rows` | Count and link, yes | No synthetic products or configurator |
| Can I return to this item? | Name and + | Stable ID, slug, name, brand and image | Link and button, yes. Saving needs script. | The link still works without script |

**Images.** Use the record's localised description of the room, the identifiable piece and its view. Include
materials and finishes only where identified. Overhead top images describe the number and placement of basins
where known. For compositions, describe the photographed arrangement. Samples beside the series and decorative
icons have empty alternatives or are hidden from assistive technology. Keep the first image eager and the rest lazy.
The proposal adjusts framing only on the overhead images where the white margins were measured. Recheck the
image bounds on replacement. Never carry the adjustment over to a different photograph automatically.

**Publication plan for the build.** Keep both review pages out of public indexing. Use one canonical per language
on release, reciprocal language links and the actual trail. Use a category title and description from the visible
term, makers and reviewed counts. A `CollectionPage` with a `BreadcrumbList` and an `ItemList` of the visible series
includes Street once. Leave filters outside the sitemap. Link to the existing product path in each language,
including the sanitary products. No offers. Confirm metadata, social picture, crawl paths and structured data in
WordPress.

The static proposal carries all 58 cards so both views and every combination work locally without a service.
For production follow the [sanitary listing](../../../locks/sanitary-category.md) and D-103/D-107. Use the shared
listing tables, 24 cards per list in the initial response, plain links to further pages, facets on demand and a
server response for filtered counts and cards. Give real paginated pages their own canonicals. Preserve a direct
collection match for systems with no product. Test a new import and retirement in both categories, a new module,
a top with multiple widths, a collection-only system and a record with no dimensions. Confirm the category budgets
at build time. The review prototype is not a performance benchmark.

## 5. What changed from the page as it stands, and why

The pack shows Ares alone. This draft keeps its frame and uses the approved catalogue controls and cards. Kind
stays visible next to the two views, leaving room for all four other filters. A series photograph opens the
series, its count opens the pieces, and the + saves. The cards use a short localised model description, which
keeps two variants of Itaca 128 distinguishable even without a code.

### Interface copy for review

| Greek | English |
| --- | --- |
| Έπιπλα μπάνιου · Αρχική · Διαδρομή πλοήγησης | Bathroom furniture · Home · Breadcrumb |
| Προβολή καταλόγου · Συλλογές · Προϊόντα | Catalogue view · Collections · Products |
| Μέγεθος καρτών · Μεγαλύτερες κάρτες · Μικρότερες κάρτες · Στήλες | Card size · Larger cards · Smaller cards · Columns |
| Είδος · Όλα · Έπιπλα με νιπτήρα · Πάγκοι · Συνθέσεις | Kind · All · Vanity units · Tops · Compositions |
| έπιπλο με νιπτήρα / έπιπλα με νιπτήρα · πάγκος / πάγκοι · σύνθεση / συνθέσεις | vanity unit / vanity units · top / tops · composition / compositions |
| Φίλτρα · Τοποθέτηση · Πλάτος · Εργοστάσιο · Συλλογή | Filters · Mounting · Width · Maker · Collection |
| Δαπέδου · Κρεμαστό | Floor-standing · Wall-hung |
| Η τοποθέτηση αφορά το έπιπλο. | Mounting refers to the cabinet. |
| Συνολικό πλάτος · Πλάτος επίπλου μόνο · Πλάτος επίπλου | Overall width · Cabinet width only · Cabinet width |
| Σύνολο · Έπιπλο | Overall · Cabinet |
| Επιλέγοντας πλάτος βλέπετε μόνο προϊόντα με τη συγκεκριμένη μέτρηση. | Selecting a width shows only pieces with that measurement. |
| 1 συλλογή · 44 διαμορφώσεις | 1 collection · 44 configurations |
| Δείτε τις συλλογές με διαμορφώσεις | See collections with configurations |
| Προβολή αποτελεσμάτων · Καθαρισμός φίλτρων · Αφαίρεση | Show results · Clear filters · Remove |
| Περισσότερα προϊόντα · Προσθήκη στη λίστα επιλογών | More products · Add to saved list |
| Δεν αναφέρεται πλάτος για αυτές τις επιλογές. | No widths are listed for this selection. |
| Δεν αναφέρεται τρόπος τοποθέτησης για αυτές τις επιλογές. | No mounting is listed for this selection. |
| Δεν βρέθηκαν επιλογές. | No options found. |
| Κανένα προϊόν δεν ταιριάζει με αυτά τα φίλτρα. | No products match these filters. |
| Εικόνα σε αναμονή · Νιπτήρας · Νιπτήρες | Image pending · Basin · Basins |
| Δείτε τα φινιρίσματα από κοντά · Κλείστε ραντεβού | See the finishes in person · Book a visit |
| Κλείστε ραντεβού στο Περιστέρι ή στο Κολωνάκι για να συγκρίνετε τις επιλογές σας. | Book a visit to Peristeri or Kolonaki to compare your choices. |

The later module label could be «Μεμονωμένα στοιχεία» / “Modules”. It has no entry in today's interface.

## 6. Needs a field

The category has no records of its own. The following mappings are for this draft. See the
[exploration](../../explore/furniture.md) and [collection guide](../../collect/furniture.md).

| Need | Evidence or decision | Draft treatment |
| --- | --- | --- |
| Furniture kind and second category | Maker's description, classified by Afoi Deli under D-113 | Explicit examples above. The build should use the reviewed kind and secondary membership. Map a listed sanitary vanity to a unit here. Keep its saved ID and primary route. |
| Cabinet mounting | Maker's printed words reviewed in the sidecar | Floor-standing for Ares, central Itaca, floor Itaca 90 and 128, and Teseo 140. Wall-hung for suspended Itaca 90 and 128, and Teseo 75. No assumption for Ermes or symmetrical Itaca. |
| Width, unit and measured object | Maker, from a dimension line or verified format | Overall width from Ares 80 cm and Ermes 101 cm. Cabinet only from Teseo 75 cm and Itaca 87, 128, 135 and 135.5 cm. The two Itaca 90 cabinets measure 87 cm. Teseo 140 is a model name. Keep the scope on each measurement. |
| Top widths and codes | Maker's sheets, imported into `formats[]` once reviewed | No units assigned to bare Inda numbers. One card per product across all rows. Match width and any future row-specific option on the same row. |
| Set parts and inclusions | Maker's parts line and statement of scope | Use concise descriptions until the digest carries structured parts. Never extract widths from Zebis names, basin models or drawings without verified units. |
| Short captions and order | Afoi Deli editorial review | This draft shortens long names such as the two Itaca 128 variants. Generate a short title and distinguishing line from approved fields. Retain the full record name for the shared list. |

## 7. Rules this changes

None. The [sanitary lock](../../../locks/sanitary-category.md), shared files, records, schema and WordPress code
are unchanged. Both existing catalogue sheets are loaded as supplied. The proposal's CSS is scoped to this page,
including a symbol fallback for the shared outbound arrow. The static examples illustrate D-113 while the data
work remains pending.

## 8. Questions for the owner

- Is the distinction between **Overall width** and **Cabinet width only** clear enough when comparing Itaca with Ares?
- Do the Greek choices «Έπιπλα με νιπτήρα», «Πάγκοι» and «Συνθέσεις» match how customers ask for these in the showroom?

## 9. Not checked

- The stand serves **9 of the 58** detail destinations in each language, covering the Ares and Itaca pilots.
  Each of the 58 addresses, photographs and saved items was checked against its record. The remaining destination
  pages need the WordPress importer. No detail overlays or substitute URLs are used.
- Checked both languages in Chromium at 320, 360, 390, 761, 1051 and 1440 px. Tested keyboard access, Escape,
  combined filters, reset, grid sizes, both batches after the first 24, save and removal, persistence after reload,
  the no-match state and Street alone and with another maker. Checked reduced motion and both lists with scripts off.
  The images used in screenshots were loaded from a local cache of the original media URLs.
- Automated axe checks of the category area in both languages covered the opening, width options and filtered result.
  No violations were reported in those checks. Physical phones, screen readers, Safari, Firefox, server-side
  filtering, indexing, the final data import and live enquiry delivery remain unverified.
