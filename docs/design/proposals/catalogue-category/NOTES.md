**[Kitchens · Scavolini Poetica and all nine compositions](kitchens/NOTES.md)** · [Greek](kitchens/index.html) · [English](kitchens/en.html)

**[Mirrors · Tiles navigation, filters and Claude handoff](mirrors/NOTES.md)** · [Greek](mirrors/index.html) · [English](mirrors/en.html)

**[Bathroom accessories · Tiles navigation, filters and Claude handoff](accessories/NOTES.md)** · [Greek](accessories/index.html) · [English](accessories/en.html)

# Natural materials → Terrazzo

## 1. Summary

Catalogue category · GPT · 25 December 2026 · Euval Terrazzo · main at `52d1778`

> Lets perfect some categories. Starting with natural materials
>
> Master category: Natural materials
> sub category: Terazzo
> main supplier: euval terrazzo
>
> Keep it as a bilingual design proposal and handoff for Claude

**[Claude build brief](terrazzo-build.md)** · **[51 colour references](euval-reference.json)** · [Greek master](index.html) · [English master](en.html) · [Greek Terrazzo](terrazzo.html) · [English Terrazzo](terrazzo-en.html)

The first photograph leads to the exact KOREN sample. The five cards underneath show real differences in grain, colour and contrast before a visitor has to open a collection. Visitors can expand the technical characteristics below the colour comparison and request samples with the table open or closed. No production files or catalogue records change in this proposal.

![Phone, Greek](screens/phone-el.jpg)
![Phone, English](screens/phone-en.jpg)
![Desktop, Greek](screens/desktop-el.jpg)

### Try the proposal

Run `npm run preview` from this branch. Start on [Φυσικά υλικά](http://localhost:3205/proposals/catalogue-category/) or [Natural materials](http://localhost:3205/proposals/catalogue-category/en.html). The regular WordPress preview shows the existing site. These static pages show the proposal.

- Open [Fragmenta](http://localhost:3205/proposals/catalogue-category/terrazzo-en.html?of=euval-fragmenta) or search for 82.90. Step from KREOS to CEPPO 130.
- [Compare KREOS with KOREN](http://localhost:3205/proposals/catalogue-category/terrazzo.html?view=compare&a=kreos&b=koren), change either colour and switch languages.
- Open **Τεχνικά χαρακτηριστικά** or **Technical characteristics**. Change one colour while the table is open. The measurements update in place. Collapse the table and try **Request both samples**. The prototype prepares an email draft.

![Two Fragmenta colours, English](screens/terrazzo-en.jpg)

| Technical characteristics closed | Technical characteristics open |
| --- | --- |
| ![Greek comparison, collapsed](screens/compare-el.jpg) | ![English comparison, expanded](screens/compare-open-en.jpg) |

## 2. The visitor

An architect may bring a code. A homeowner may know only that they prefer a finer grain. Both can find a named colour, compare it with another and request one sample or both.

## 3. Sections in reading order

| Visitor question | Section and source | When missing | Phone |
| --- | --- | --- | --- |
| Which material is pictured? | Natural materials opener from Matheria’s existing KOREN still, its caption and alt text. | Use a verified collection card or the standard pending frame. | Retain the full-width crop and exact credit. |
| Where do I start? | Terrazzo, maker, collection and colour counts from eligible records. The Euval link leads to the brand. | Hide an unavailable count. Keep the category enquiry fallback where no collection qualifies. | Put the two browsing actions under the heading. |
| Which collection suits me? | Whole-card links with selected official samples. The source index supplies the proposed cover codes. | Use only that collection’s verified images. Show a pending frame if none qualify. | Five equal cards. Centre the final card in the two-column phone and tablet grid. Centre the final pair in the three-column desktop grid. |
| Which colour is it? | Terrazzo page, collection links, summary, full range and close-up. The mix holds a printed name, string code, swatch and draft description. | Omit an unsupported description. Preserve name and code when a picture fails. | Two across, one full-width detail drawer. |
| What changes between mixes? | Side-by-side samples with a native `<details>` disclosure for the technical table. The table starts collapsed and opens through its `<summary>`. Changing either colour preserves the open or closed state. | Omit unsupported comparisons and rows. Never substitute zero. | Keep the two columns aligned with their headings. |
| Can I request samples? | A single sample action in the close-up and a paired action outside the technical disclosure. | Keep showroom contacts available. | Both actions remain reachable while the table is closed. |
| Who can help? | Existing Afoi Deli enquiry, related categories and showroom directory. | Use only valid contact and category destinations. | Preserve the shared layout. |

## 4. Search and answers

The master outline is H1 Φυσικά υλικά / Natural materials, H2 Terrazzo, H3 Standard, Matheria, Essential, Fragmenta and Abrasion. The child has H1 Terrazzo and H2 for each visible collection or a visually hidden H2 for comparison. Both finish with H2 Δείτε επίσης / See also and H3 for each linked neighbour.

| Question | Visible answer and evidence | Initial HTML | Missing evidence |
| --- | --- | --- | --- |
| Who makes it and who supplies it? | The maker link, category introduction and Afoi Deli showroom invitation. Brand and category records. | Yes | Withhold an unidentified collection. |
| Which mixes exist? | Five collection sections, 51 named samples. Supplier pages and `colours[].name`, `note`. | Yes | Count only actual entries. |
| What does each look like? | Named sample, colour description and reviewed photo from its detail page. | Yes, the drawer reveals the selected description | Keep the verified text. |
| How do two samples perform? | Expandable comparison table from individual technical sheets, matched by code and name. | Yes, values and headings remain in HTML while collapsed | Only shared rows. |
| Which samples will I request? | The draft identifies the selected colour or pair by maker, collection, code and name. | The prototype prepares the draft in script. | Direct showroom contact. |
| What size, cost or lead time applies to my project? | No claim about a specific mix without evidence. | No | Send the question to the showroom. |

Describe the hero still and its identified mix in the current language. Card textures with adjacent collection or mix names have empty alt text. Announce the selected colour, maker, code and description together in the close-up. Reserve image space and defer below-fold media.

## 5. Changes and wording

The master replaces the single Matheria grid with five Euval collections. The child shows colours grouped by collection. It keeps visual comparison and adds measured comparisons between collections. The same disclosure starts closed wherever a Euval collection shows technical characteristics. Sample requests remain outside it. The approved site’s `natural-terrazzo` ID stays in place. The visible label follows Euval’s spelling.

| Ελληνικά | English |
| --- | --- |
| Φυσικά υλικά · Terrazzo · Euval Terrazzo | Natural materials · Terrazzo · Euval Terrazzo |
| 5 συλλογές · 51 χρώματα | 5 collections · 51 colours |
| Όλα τα χρώματα · Χρώματα · Όλες · Συλλογές | All colours · Colours · All · Collections |
| Ψηφίδες μαρμάρου σε λευκό τσιμέντο | Marble chips in white cement |
| Σύγκριση · Σύγκριση χρωμάτων · Μείγμα | Compare · Compare colours · Mix |
| Τεχνικά χαρακτηριστικά · Ιδιότητα | Technical characteristics · Property |
| Προηγούμενο · Επόμενο | Previous · Next |
| Ζητήστε δείγμα · Ζητήστε τα δύο δείγματα | Request a sample · Request both samples |
| Αίτημα δείγματος · Αίτημα δειγμάτων | Sample request · Sample request |
| Διαδρομή · Προβολή · Τεχνικά στοιχεία | Breadcrumb · View · Technical data |

The [reference index](euval-reference.json) contains all five proposed bilingual summaries and the 51 pairs of colour descriptions. Approve the copy independently of the measured data.

## 6. Needs a field

Euval supplies the four additional collections, their 42 colours, sheet evidence and images. Afoi Deli chooses the collection order, leading samples, translations and primary maker placement. The current snapshot has only Matheria in this category. Retain the current colour model. The build needs a comparison lookup that can resolve a different collection on each side.

## 7. Rules this changes

- v2 (D-131), D-217 and D-223. The multi-collection Natural materials master opens on its existing photograph, then shows collection previews. The child opens directly on the colour browser. Its explicit all-colours view contains all 51 choices. The parent stays compact. Keep supplier → collection → colours and the existing shared collection template.
- Catalogue-category lock §§1–2 and 4. Extend the prepared view to support the selected cover strip, exact colour links and cross-collection comparison with collapsible technical characteristics. Preserve §3 metadata and public eligibility rules. Keep unrelated categories, shared navigation design and the standard enquiry component unchanged.
- The owner authorized Euval’s official swatches for the proposal. This permission covers design review. Before publication, verify media rights and import the images into the normal store. No source artwork is added to the theme.

## 8. Questions for the owner

No blocking decisions. The references for review are the visible Terrazzo label, five cover selections and the comparison disclosure.

## 9. Not checked

Verified in Chromium at 320, 360, 375, 390, 430, 760, 761, 768, 1024, 1051, 1280 and 1440 px in both languages. Checked keyboard and focus return, reduced motion, search by code, collection switches, the comparison values, a language switch, sample drafts and the static catalogue without JavaScript. Screenshots use cached copies of the 51 actual sample images fetched from the URLs in the index.

The static prototype requires JavaScript for the interactive selector and drafts. A language switch preserves the selected pair. Existing shared destinations illustrate the current catalogue. No WordPress build or import, live delivery, production rights review, physical phone test or screen-reader audit was performed. See the [build acceptance checks](terrazzo-build.md#5-acceptance).

---

<details><summary>Earlier proposal for parquet, panels, wellness and the shared category frame · retained for context</summary>

For Natural materials, the Terrazzo proposal above supersedes this earlier Matheria-only example. The other categories are unchanged.

# Natural materials, parquet and wooden wall panels

## 1. Summary

Catalogue category · GPT · 25 December 2026 · Natural materials with Euval Matheria, parquet with Original Parquet Impregnati and wooden wall panels with seven 4Design collections. Based on main at `eff8bdaa2`.

> Do something similar to tiles for natural materials category, parquet and wooden panel surfaces. For claude’s build, make sure they are also implemented in the menu as main categories, and also in the home page as main categories.

> Ok but we also need to retain the accessories category, mirrors and shower panels. Also within wellness we need hammams, saunas, outdoor spa and “hydromassage bathtubs”.

> Yes also include sunbreaks and bathroom furniture

> Wellness subcategories should also be bigger cards like subcategories to click and browse the collections inside

Use the Tiles opening photograph and compact catalogue controls. Go straight to a real choice. A terrazzo chip opens that mix, a board opens its colour or exact article, and a panel design opens its own sheet. All three are peers of Tiles in the menu and the homepage’s primary grid.

| Category | Greek | English |
| --- | --- | --- |
| Natural materials | [Greek](index.html) | [English](en.html) |
| Parquet | [Greek](parquet.html) | [English](parquet-en.html) |
| Wooden wall panels | [Greek](wall-panels.html) | [English](wall-panels-en.html) |
| Wellness | [Greek](wellness.html) | [English](wellness-en.html) |
| Hammams | [Greek](hammams.html) | [English](hammams-en.html) |
| Saunas | [Greek](saunas.html) | [English](saunas-en.html) |
| Outdoor Spa | [Greek](outdoor-spa.html) | [English](outdoor-spa-en.html) |
| Hydromassage bathtubs | [Greek](hydromassage-bathtubs.html) | [English](hydromassage-bathtubs-en.html) |
| Effe Yoku | [Greek](yoku.html) | [English](yoku-en.html) |

![Phone, Greek](https://github.com/OrfeasDelis/afoideli-site/blob/52d1778d38c4c2e36d8a73c5ecdd397c68a78eb1/docs/design/proposals/catalogue-category/screens/phone-el.jpg)
![Phone, English](https://github.com/OrfeasDelis/afoideli-site/blob/52d1778d38c4c2e36d8a73c5ecdd397c68a78eb1/docs/design/proposals/catalogue-category/screens/phone-en.jpg)
![Desktop, Greek](https://github.com/OrfeasDelis/afoideli-site/blob/52d1778d38c4c2e36d8a73c5ecdd397c68a78eb1/docs/design/proposals/catalogue-category/screens/desktop-el.jpg)

### Homepage and menu are part of acceptance

![Primary categories on the homepage](screens/home-el.jpg)
![Menu, Wellness and sauna navigation on phones](screens/menu-en.jpg)

![Wellness on desktop with four clickable cards](screens/wellness-el.jpg)

The screens above are placement references. Keep the existing frame, homepage opener, brands, Moodboards and secondary navigation in WordPress. In `content/site/navigation.json` retain the first `frame.menu.groups` entry in this order on every page, in both languages and sizes.

1. Πλακάκια / Tiles
2. Φυσικά υλικά / Natural materials
3. Παρκέ / Parquet
4. Ξύλινα πάνελ τοίχου / Wooden wall panels

All four names link directly to the respective category. Preserve the IDs. The hero slide configuration, menu groups and primary grid are independent. Set `frame.menu.featured` to the following order.

```json
["tiles", "natural-materials", "parquet", "wall-panels", "sanitary", "taps", "furniture", "accessories", "mirrors", "enclosures", "kitchens", "shading", "wellness", "radiators"]
```

Set `home.families` pictures for the three. Use the KOREN still, Noce Miele floor and Arch wall respectively. Preserve the other primary cards as listed above. Keep Sanitary ware as the first slide of `home.worlds`. Rebuild both languages through the frame import. Verify all fourteen category links in the primary grid and in the main menu. Check the rendered links independently of the data returned by the renderer. Respect publication status, with an approved category enquiry fallback until a public landing exists.

### Primary categories and Wellness

**All fourteen categories now have equal prominence in the homepage grid and the main menu.** The four Wellness destinations stay inside Wellness. Remove the secondary category row when every category has a card. Preserve the existing six-slide home opener, main menu groups and all original category URLs.

| Greek | English | Existing route | Homepage photograph |
| --- | --- | --- | --- |
| Έπιπλα μπάνιου | Bathroom furniture | `/categories/furniture/` | Inda Testadura, the wall-hung light wood unit under a round mirror |
| Σκίαστρα | Sunbreaks | `/categories/shading/` | Mutina Emisferi, the installed beige screen with a dark chair |

Use the two cleared `media.card` images as explicit `home.families` choices for `furniture` and `shading` when approved. Each image and label should be a single link to the full category. Keep the existing furniture and shading listings, filters, brand links and all collection and product routes. Use the same URLs prefixed by `/en/` for English. Avoid duplicate category pages named after the display labels. The category selection includes Tops and Compositions through the existing furniture listing.

Use three equal cards per row on desktop and centre the final pair at the same width. Two cards per row give seven full rows on a phone. Keep a single reading order and preserve keyboard focus and the whole card tap target. Keep the existing secondary navigation for other features such as Moodboards.

In `tests/wp/suites/home.mjs`, compare against an independent list of fourteen primary category destinations. Never filter the expected list down to what rendered. Move the enclosures assertion from More into the primary grid. Preserve the existing enclosures photograph and enquiry test. Check that the menu and grid each contain all fourteen categories once, that Furniture and Sunbreaks have full-size images in both languages and that the empty More categories row is absent.

| Main bathroom category | English label | Existing category path |
| --- | --- | --- |
| Αξεσουάρ μπάνιου | Bathroom accessories | `/categories/accessories/` |
| Καθρέπτες | Mirrors | `/categories/mirrors/` |
| Καμπίνες & πάνελ ντους | Shower panels & enclosures | `/categories/enclosures/` |

Keep three separate full-size cards with the same priority and area as Taps. Keep the existing IDs, collection and product routes, search, brand relationships, filters and saved selections. The existing enclosures entry and Inda Indissima Walk In photograph represent glass screens and enclosures. Keep them distinct from the wood surface category and plumbing fittings. The store already has three accessory collections with 29 products and one mirror collection with no standalone products in the review data. A collection-only category must remain browsable. The reference shows examples. Retain the complete catalogue in the build.

#### Four large cards inside Wellness

Keep one primary Wellness card and its parent link at `/categories/wellness/`. Keep the four direct links nested under Wellness in the menu. The parent starts with the Wellness title and four large cards, before models or filters. On desktop arrange them in two equal columns and two rows. On phones use one full-width card per row. Avoid a tall opener above the cards. The whole area of each card is a single native link, including the title, “Δείτε τις συλλογές” / “Browse collections” and the arrow. Use visible focus, sufficient contrast and the same reading order in both languages. Reserve enough space for long labels without truncation. No carousel, hover requirement, separate nested button or extra confirmation.

| Greek | English | Path below the parent | First thing to browse |
| --- | --- | --- | --- |
| Χαμάμ | Hammams | `hammams/` | Effe Yoku, then H, SH and Spa |
| Σάουνες | Saunas | `saunas/` | Effe Yoku, then S, SH and Spa |
| Σπα εξωτερικού χώρου | Outdoor Spa | `outdoor-spa/` | City Spa and Santorini Pro on the current site |
| Μπανιέρες υδρομασάζ | Hydromassage bathtubs | `hydromassage-bathtubs/` | Twelve links from the current hydromassage range |

Use the cleared first gallery images of Yoku H and S on the matching cards. Their captions and destinations identify the categories. For the other two, use the same large typography, action and area on warm paper until approved, relevant photographs exist. No unrelated imagery. Source one approved category view of each during import. Keep the parent’s model overview below the cards, with each record shown once.

**The first click opens the chosen subcategory.** Render its breadcrumb, heading and “Συλλογές” / “Collections” first. Show one linked card per matching collection, with its picture, maker, name and “Δείτε τη συλλογή” / “View collection”. Follow the collection list with “Μοντέλα” / “Models” for matching products, then the three sibling cards. Only products can be saved or added to requests. Keep direct access to collections with no standalone models. Do not skip the list when there is just one collection.

**The second click opens the collection with the chosen use selected.** The reference uses `/collections/effe-yoku/#hammams` and `/collections/effe-yoku/#saunas`. It keeps the other models reachable via “Όλα” / “All”. Preserve the choice through language switch, Back, refresh and deep links. Use one canonical collection URL and the existing server-side filtering pattern. Every child page must work without JavaScript and keep its corresponding `/en/` route. Support multiple approved uses per product, deduplicate collections by ID and reuse product IDs, saved selections and enquiries. SH and Spa belong to both lists. A name containing “Spa” provides no evidence of exterior installation.

**Current website links are for the reference.** As of 25 December 2026 the new catalogue only has Effe Yoku in Wellness. For the two unimported groups, the reference supplies a browsable, explicitly labelled directory pointing to the existing Afoi Deli pages, followed by a contextual enquiry. The names are navigation labels. No new collection, product, media rights or stock records are implied. Do not hardcode the directory or point the new production website at itself through legacy URLs.

- Check [Mini Pools](https://afoideli.gr/product-category/wellness/mini-pools/) and [Mini Pools in English](https://afoideli.gr/en/product-category/wellness-en/mini-pools-en/). Verify exterior suitability per model. The two linked examples have explicit supporting information from [Jacuzzi for City Spa](https://www.jacuzzi.com/en-it/City-Spa.html) and [Afoi Deli for Santorini Pro](https://afoideli.gr/en/product/santorini-pro/).
- Check [Μπανιέρες Υδρομασάζ](https://afoideli.gr/product-category/wellness/mpanieres-ydromasaz/) and [Hydromassage Bathtubs](https://afoideli.gr/en/product-category/wellness-en/hydromassage-bathtubs-en/). Preserve ordinary bathtubs under Sanitary ware. Cross-list only verified hydromassage models using the same product page.
- Map and verify the existing pages before launch, preserve useful inbound URLs through one-to-one redirects and use approved native records for cards and detail pages. Until records are available, any temporary links must lead to verified, distinct, reachable targets. Render an enquiry specific to the selected category and showroom contacts if no verified destination is available. Preserve the subject through the actual request. Keep the same fallback for Shower panels & enclosures. Never expose review records, empty grids, unsupported structured data or broken links.
- Add the child definitions in `content/taxonomy/categories.json` and connect the menu, subpages, import, listing, search and breadcrumbs. Test the four whole-card links, three sibling links, both Yoku model sets, combined products, category-only coverage, multiple collections, empty data, keyboard, touch, bilingual URLs, ordinary baths and contextual enquiries. Confirm the collection list appears before models and updates on import without template changes.

![Parquet, Greek](screens/parquet-el.jpg)
![Wall panels, Greek](screens/panels-el.jpg)

## 2. The visitor

A Wellness visitor picks the desired use, browses its collections and opens a matching model. Outdoor and bath visitors can follow the existing catalogue links during the transition.

A homeowner compares appearance. A designer may already have the mix, board pattern or profile name. Both should be able to open the precise option directly, then keep it or enquire. Price, stock and order controls have no place here.

## 3. Sections in reading order

| Area and question | What appears and where it comes from | Missing data | Phone |
| --- | --- | --- | --- |
| Opening · What am I looking at? | Category label from taxonomy. Linked collection name and maker from collection and brand. Euval’s cleared card is a still life. Impregnati’s image is the documented Noce Miele floor. Four 4Design room views from cleared media.hero. | One picture has no pager. Use the approved card when no room qualifies, then the standard placeholder. | Darkened crop, wrapping title and credit. Tap or swipe between multiple scenes. |
| Material bar · Where can I start? | Collection material and use, number of colours, or 4Design and collection and design counts. Natural terrazzo keeps its subcategory route. | Hide an unsupported selector, a missing count or an unverified use. | Controls remain visible below the picture. |
| Terrazzo · Which mix? | Nine linked colours from colours[].id, swatch, name and note. Compare any two by desc and technical.rows. The first values column is the requirement and each subsequent column belongs to the corresponding colour. | Omit comparison without two compatible entries or a stable column mapping. A missing measurement is empty, never zero. | Two chips across. Put the pair side by side, with the full standard and required value available on the colour sheet. |
| Oak · Which shade, format or grade? | Nine entire grain strips. The formats view reads formats._ rows, grade IDs, per-colour codes and formatLegend. The count and visible boards reflect valid combinations. | Without a matrix show colour links only. Never offer an empty code or derive a SKU. | One full-width board per row, format and grade alongside each other. |
| Panels · Which relief? | Seven named collections from media.card with media.hero as an alternate view. Switch to 88 designs from product name, type, collection, imageMode and media.card. Filter by line or collection and search names. | Hide single-choice filters. Use the established missing image treatment. Do not invent wood finishes. | One collection per row, two design sheets across. Retain the reset and load-more controls. |
| Wellness · Which type of system do I want? | Four cards from child definitions plus cleared H and S gallery details. | Use a type-only card for an unillustrated category. | Stack four full-width links. |
| Wellness collections · What fits this use? | List the matched collections first and show only supported models below them. | Offer contextual help if no record or current link is available. | One large collection card per row when there is a single result. |
| Next step · What else goes with it? | Links to the maker and to the other floor and wall categories, existing showroom contacts from the frame. | Use only published neighbours. | Paired links and stacked showrooms. |

When more collections arrive, retain D-217 grouping by maker and collection, the 12-colour limit per collection with an all-colours link, and scoped comparisons. Keep collection cards free of save controls. Preserve collection URLs with `?col=<id>#range`, a verified parquet `?cod=<encoded code>#range` and individual panel product paths. Load the first 24 product results on the server, keep ordinary pagination and filter links, then enhance them. The flat review HTML deliberately contains every row for inspection.

## 4. Search and answers

The H1 is Φυσικά υλικά / Natural materials, Παρκέ / Parquet or Ξύλινα πάνελ τοίχου / Wooden wall panels. The main H2 is Terrazzo δαπέδου / Terrazzo flooring, Φυσική δρυς / Natural oak or 4Design. H3 names each format in Formats or each collection and design in panels. The H2 Δείτε επίσης / See also has a category name in each H3.

| Question | Answer and source | In the initial HTML? | If absent |
| --- | --- | --- | --- |
| Who makes it? | Opening credit, brand name and link | Yes | Withhold an unknown attribution. |
| Which colour is this? | Sample label, colours[].name and note | Yes | Retain documented names only. |
| How do two mixes perform? | Comparison table, technical.columns and rows including norms | Yes | Omit unverified cells. |
| What sizes are offered for terrazzo? | No verified formats in this record | No | Leave sizes out and allow a specific enquiry. |
| Can this parquet be ordered in that grade? | Format and grade rows with valid codes | Yes | Exclude missing combinations. |
| Which panel design is this? | Collection and design links with product name and type | Yes | Leave the image unassigned if the source cannot identify it. |
| Is the panel solid timber? | The category names a surface. Collection substrates and supported facts belong on the relevant sheet. | No blanket claim | Do not infer composition from an image. |

Wellness has one h1 followed by an h2 per child and an h2 for Models. Each child page has its name as h1 and Collections as the first h2, followed by Models if present. The approved use links and all collection names are in the initial HTML. Keep the decorative card images silent. Collection and product links preserve the recorded identity. Exclude outgoing directory links from the native product schema.

Describe the pictured material, room or still life in the current language. Include colour or design only when verified. Isolated drawings describe their profile and view. A linked swatch with adjacent name or a repeated decorative card image has an empty alternative. Give the primary picture priority and reserve its dimensions. Keep canonical category and bilingual links, collection and item lists, page-level indexing and breadcrumb markup aligned to visible content.

## 5. Changes and wording

The large linked photograph replaces the title and counts block. With a single collection its colours are immediately below the bar. There is no one-option filter. For panels a texture view avoids repeating the opener. The alternate settings view uses the supplied photography, including details where no scene exists.

| Greek | English |
| --- | --- |
| Ξύλινα πάνελ τοίχου | Wooden wall panels |
| Φυσικά υλικά · Φυσικό terrazzo · Terrazzo δαπέδου | Natural materials · Natural terrazzo · Terrazzo flooring |
| Χρώματα · Σύγκριση · Μείγμα · Ιδιότητα | Colours · Compare · Mix · Property |
| Παρκέ · Φυσική δρυς · Διαστάσεις · Διάσταση · Ποιότητα | Parquet · Natural oak · Formats · Format · Grade |
| Συλλογές · Σχέδια · Προβολή · Υφές · Εφαρμογές | Collections · Designs · View · Textures · Settings |
| Σειρά · Συλλογή · Αναζήτηση σχεδίου · Όλες | Line · Collection · Find a design · All |
| Καθαρισμός · Περισσότερα σχέδια | Reset · More designs |
| Δεν βρέθηκε σχέδιο. Δοκιμάστε άλλη αναζήτηση. | No designs found. Try a different search. |
| Δείτε τις συλλογές · Δείτε τη συλλογή | Browse collections · View collection |
| Μοντέλα · Όλα | Models · All |
| Οι σύνδεσμοι ανοίγουν τον κατάλογο στο afoideli.gr. | These links open the catalogue at afoideli.gr. |
| Η συλλογή · Δείτε επίσης · Κατηγορίες | The collection · See also · Categories |

## 6. Needs a field

Wellness needs four taxonomy entries, a verified use relationship for each model, and approved card images for outdoor spas and hydromassage bathtubs. Afoi Deli approves the displayed ranges and the maker documents the supported uses.

No new product type. The listing needs a bounded projection of comparison values and format availability or an equivalent indexed lookup. Preserve source colour keys. Afoi Deli approves the new display wording and category images. Only one floor setting is currently imported for Impregnati. Its other matched settings in the existing parquet proposal require cleared source records and translated alternatives before use. Reference photographs identify a colour only. Product detail and technical document requests retain the maker’s restrictions.

## 7. Rules this changes

- v2 (D-131) and the D-221 Tiles opener extend to these three categories. Permit the verified sample and vertical floor study as single openings, with intentional crops. They are outside the horizontal room pool.
- Catalogue category lock §2 changes the introductory layout, single-collection colour treatment, comparison, format selection and panel views in this scope. §1 and §4 need the additional derived data above. Keep §3 publication rules, bounded reads, the first 24 results, canonical paths and existing filter semantics. No changes to the other category callers.
- The frame uses fourteen primary categories on the homepage and menu. For Wellness, catalogue-category §1 and §4 need a relationship from use to collection and model. Section 2 adds a four-card opening and four collection-first pages. The category links can use an intentional type-only treatment while category photography is unavailable. Product image rules stay in force. Update taxonomy, menu and import rules in Claude’s build. Retain the D-211 groups. All code and records outside this proposal remain untouched here.

## 8. Questions for the owner

The review covers category labels, primary placement, the Wellness subcategories, the two non-room openers and the selection behaviour. The temporary directory labels use the current Afoi Deli catalogue. No new supplier records are proposed.

## 9. Not checked

This proposal is a static reference. Its companion private preview illustrates full routes, saves on this device and email drafts. Other categories and brand pages are contextual excerpts. No WordPress release, import, production search, live enquiry submission, screen-reader audit or physical iPhone test was performed. Confirm server-side fallbacks without JavaScript, responsive image variants, reduced motion and budgets during the build.

Browser checks included the Greek and English phone layout, desktop and tablet crops, the menu, grade restrictions, language switching, saved choice identity and panel filtering. The private preview’s two languages were checked against all 121 valid codes, the complete six-row comparison source, the fourteen primary links and all 88 panel sheets. Wellness checks covered 320, 390, 768 and 1440 px, a language switch with Saunas selected, switching to Hammams, and the two temporary directories.

</details>
