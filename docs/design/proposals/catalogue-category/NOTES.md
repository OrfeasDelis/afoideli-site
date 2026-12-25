# Natural materials, parquet and wooden wall panels

## 1. Summary

Catalogue category · GPT · 25 December 2026 · Natural materials with Euval Matheria, parquet with Original Parquet Impregnati and wooden wall panels with seven 4Design collections. Based on main at `eff8bdaa2`.

> Do something similar to tiles for natural materials category, parquet and wooden panel surfaces. For claude’s build, make sure they are also implemented in the menu as main categories, and also in the home page as main categories.

> Ok but we also need to retain the accessories category, mirrors and shower panels. Also within wellness we need hammams, saunas, outdoor spa and “hydromassage bathtubs”.

Use the Tiles opening photograph and compact catalogue controls. Go straight to a real choice. A terrazzo chip opens that mix, a board opens its colour or exact article, and a panel design opens its own sheet. All three are peers of Tiles in the menu and the homepage’s primary grid.

| Category | Greek | English |
| --- | --- | --- |
| Natural materials | [Greek](index.html) | [English](en.html) |
| Parquet | [Greek](parquet.html) | [English](parquet-en.html) |
| Wooden wall panels | [Greek](wall-panels.html) | [English](wall-panels-en.html) |

![Phone, Greek](screens/phone-el.jpg)
![Phone, English](screens/phone-en.jpg)
![Desktop, Greek](screens/desktop-el.jpg)

### Homepage and menu are part of acceptance

![Primary categories on the homepage](screens/home-el.jpg)
![Menu, Wellness and sauna navigation on phones](screens/menu-en.jpg)

The two screens above are placement references. Keep the existing frame, homepage opener, brands, Moodboards and secondary navigation in WordPress. In `content/site/navigation.json` retain the first `frame.menu.groups` entry in this order on every page, in both languages and sizes.

1. Πλακάκια / Tiles
2. Φυσικά υλικά / Natural materials
3. Παρκέ / Parquet
4. Ξύλινα πάνελ τοίχου / Wooden wall panels

All four names link directly to the respective category. Preserve the IDs. The hero slide configuration, menu groups and primary grid are independent. Set `frame.menu.featured` to the following order.

```json
["tiles", "natural-materials", "parquet", "wall-panels", "sanitary", "taps", "accessories", "mirrors", "enclosures", "kitchens", "wellness", "radiators"]
```

Set `home.families` pictures for the three. Use the KOREN still, Noce Miele floor and Arch wall respectively. Preserve all six existing primary cards. Keep Sanitary ware as the first slide of `home.worlds`. Rebuild both languages through the frame import. Verify the three categories in the primary grid and directly inside the menu, exactly once per surface and never relegated to More. Check the rendered links independently of the data returned by the renderer. Respect publication status, with an approved category enquiry fallback until a public landing exists.

### Bathroom categories and Wellness

**The twelve primary homepage cards and the four Wellness destinations below supersede the earlier nine-card plan.** Retain all fourteen main category links in the menu in Greek and English. Keep the existing groupings. Bathroom furniture and Sunbreaks remain accessible from the menu and the secondary homepage links.

| Main bathroom category | English label | Existing category path |
| --- | --- | --- |
| Αξεσουάρ μπάνιου | Bathroom accessories | `/categories/accessories/` |
| Καθρέπτες | Mirrors | `/categories/mirrors/` |
| Καμπίνες & πάνελ ντους | Shower panels & enclosures | `/categories/enclosures/` |

Keep three separate full-size cards with the same priority and area as Taps. Keep the existing IDs, collection and product routes, search, brand relationships, filters and saved selections. The existing enclosures entry and Inda Indissima Walk In photograph represent glass screens and enclosures. Keep them distinct from the wood surface category and plumbing fittings. The store already has three accessory collections with 29 products and one mirror collection with no standalone products in the review data. A collection-only category must remain browsable. The reference shows examples. Retain the complete catalogue in the build.

#### Four choices inside Wellness

Keep one primary Wellness card and its parent link at `/categories/wellness/`. Add the four choices directly under Wellness in the menu and immediately below the opening image on its category page. Give each a server-rendered route that also works with JavaScript off. Keep the same slugs under `/en/`, reciprocal language links, breadcrumbs and Back behaviour. The menu label goes to the parent. Keep the four destinations visible on mobile without forcing visitors to open a product filter.

| Greek | English | Path below the parent | Current review examples |
| --- | --- | --- | --- |
| Χαμάμ | Hammams | `hammams/` | Effe Yoku H, SH and Spa |
| Σάουνες | Saunas | `saunas/` | Effe Yoku S, SH and Spa |
| Σπα εξωτερικού χώρου | Outdoor Spa | `outdoor-spa/` | Outdoor spa enquiry |
| Μπανιέρες υδρομασάζ | Hydromassage bathtubs | `hydromassage-bathtubs/` | Hydromassage bathtub enquiry |

- Add the four child definitions in `content/taxonomy/categories.json` and wire the navigation, subpage routes, import, listing, search and breadcrumbs. Support several documented uses per product. Use one canonical product, one saved ID and one enquiry identity wherever a model appears. Show each model once on the parent. The two combined Effe models belong in both applicable lists. The word “Spa” in a model name gives no evidence of exterior installation.
- Keep the existing Sanitary ware → Bathtubs route and ordinary bath listings. Add a Wellness link for a bathtub only where the source verifies hydromassage. An eligible product can appear in both places via the same canonical detail page. Do not copy records or move ordinary baths.
- For Shower panels & enclosures, Outdoor Spa and Hydromassage bathtubs, keep the heading, useful planning question, contextual enquiry and showroom contacts while records are missing. Preserve the selected destination through the real request form and its delivery. No fabricated models, borrowed product pictures, empty grids, dead links, redirects to a generic category or publication of review records. Use the approved category-level image for shower screens. Follow the indexing policy for sparse pages and omit unsupported product markup.
- When approved records arrive, populate each existing route through the import without renaming it. Add regression tests for absence of data, one matching product, multi-use products, category-only coverage, language switching, touch and keyboard use. Test all fourteen menu links, twelve homepage cards, all four child links in both locations, the ordinary bath route and each enquiry context independently of the rendered menu data.

![Parquet, Greek](screens/parquet-el.jpg)
![Wall panels, Greek](screens/panels-el.jpg)

## 2. The visitor

A homeowner compares appearance. A designer may already have the mix, board pattern or profile name. Both should be able to open the precise option directly, then keep it or enquire. Price, stock and order controls have no place here.

## 3. Sections in reading order

| Area and question | What appears and where it comes from | Missing data | Phone |
| --- | --- | --- | --- |
| Opening · What am I looking at? | Category label from taxonomy. Linked collection name and maker from collection and brand. Euval’s cleared card is a still life. Impregnati’s image is the documented Noce Miele floor. Four 4Design room views from cleared media.hero. | One picture has no pager. Use the approved card when no room qualifies, then the standard placeholder. | Darkened crop, wrapping title and credit. Tap or swipe between multiple scenes. |
| Material bar · Where can I start? | Collection material and use, number of colours, or 4Design and collection and design counts. Natural terrazzo keeps its subcategory route. | Hide an unsupported selector, a missing count or an unverified use. | Controls remain visible below the picture. |
| Terrazzo · Which mix? | Nine linked colours from colours[].id, swatch, name and note. Compare any two by desc and technical.rows. The first values column is the requirement and each subsequent column belongs to the corresponding colour. | Omit comparison without two compatible entries or a stable column mapping. A missing measurement is empty, never zero. | Two chips across. Put the pair side by side, with the full standard and required value available on the colour sheet. |
| Oak · Which shade, format or grade? | Nine entire grain strips. The formats view reads formats._ rows, grade IDs, per-colour codes and formatLegend. The count and visible boards reflect valid combinations. | Without a matrix show colour links only. Never offer an empty code or derive a SKU. | One full-width board per row, format and grade alongside each other. |
| Panels · Which relief? | Seven named collections from media.card with media.hero as an alternate view. Switch to 88 designs from product name, type, collection, imageMode and media.card. Filter by line or collection and search names. | Hide single-choice filters. Use the established missing image treatment. Do not invent wood finishes. | One collection per row, two design sheets across. Retain the reset and load-more controls. |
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
| Η συλλογή · Δείτε επίσης · Κατηγορίες | The collection · See also · Categories |

## 6. Needs a field

No new product type. The listing needs a bounded projection of comparison values and format availability or an equivalent indexed lookup. Preserve source colour keys. Afoi Deli approves the new display wording and category images. Only one floor setting is currently imported for Impregnati. Its other matched settings in the existing parquet proposal require cleared source records and translated alternatives before use. Reference photographs identify a colour only. Product detail and technical document requests retain the maker’s restrictions.

## 7. Rules this changes

- v2 (D-131) and the D-221 Tiles opener extend to these three categories. Permit the verified sample and vertical floor study as single openings, with intentional crops. They are outside the horizontal room pool.
- Catalogue category lock §2 changes the introductory layout, single-collection colour treatment, comparison, format selection and panel views in this scope. §1 and §4 need the additional derived data above. Keep §3 publication rules, bounded reads, the first 24 results, canonical paths and existing filter semantics. No changes to the other category callers.
- The frame’s primary grid grows to twelve categories and the menu keeps fourteen categories. Four new Wellness subpages and the missing-content enquiry state extend catalogue-category and frame behaviour. Update taxonomy, menu and import rules in Claude’s build. Retain the D-211 groups. All code and records outside this proposal remain untouched here.

## 8. Questions for the owner

The review covers category labels, primary placement, the Wellness subcategories, the two non-room openers and the selection behaviour. No new supplier claims are proposed.

## 9. Not checked

This proposal is a static reference. Its companion private preview illustrates full routes, saves on this device and email drafts. Other categories and brand pages are contextual excerpts. No WordPress release, import, production search, live enquiry submission, screen-reader audit or physical iPhone test was performed. Confirm server-side fallbacks without JavaScript, responsive image variants, reduced motion and budgets during the build.

Browser checks included the Greek and English phone layout, desktop and tablet crops, the menu, grade restrictions, language switching, saved choice identity and panel filtering. The private preview’s two languages were checked against all 121 valid codes, the complete six-row comparison source, the twelve primary links and all 88 panel sheets.
