# Bathroom accessories · Tiles navigation

## 1. Summary

GPT in Codex · 26 December 2026 · `catalogue-category`, Accessories only · base `c59c246`

> fix accessories to share the same navigation and layout as tiles as well. Normalize categories and filters

The Greek and English designs cover `/categories/accessories/` and `/en/categories/accessories/`. Start with [Greek](index.html) or [English](en.html). In this checkout run `npm run preview` and open [Αξεσουάρ μπάνιου](http://localhost:3205/proposals/catalogue-category/accessories/) or [Bathroom accessories](http://localhost:3205/proposals/catalogue-category/accessories/en.html). The PR’s WordPress link shows the current theme.

The page opens with Decor Walther’s CRYSTAL photo. Visitors can open one of three collections, browse all products, or choose a category straight from the menu or the line below the photograph. **19 of the 29 products have no collection.** A category or filter takes visitors directly to matching products, including those 19. Collections stay one tap away.

![Greek desktop](screens/desktop-el.jpg)

| Greek phone | English phone |
| --- | --- |
| ![Greek phone](screens/phone-el.jpg) | ![English phone](screens/phone-en.jpg) |

![Products](screens/products-en.jpg)

![The inline filter panel](screens/filters-en.jpg)

| Menu | Gold hooks | Selected article |
| --- | --- | --- |
| ![Menu](screens/menu-en.jpg) | ![Two gold hooks](screens/hooks-el.jpg) | ![ZAF150 in PVD Brushed British Gold](screens/finish-el.jpg) |

## 2. The visitor

A visitor may know the collection or simply need a hook to match a tap. The main action is to **open a suitable product in a documented finish**. Try Hooks → Filters → Gold → Show products → ZAF150. The selected article is ZAF150.XP31. Switch to brushed stainless steel and check that its image and code change together. In the static review the list is local to this tab.

## 3. Sections in reading order

| Section | Visitor question | Source and behaviour | Missing data | Phone |
| --- | --- | --- | --- | --- |
| Shared menu | Where can I find towel holders? | Keep the three menu groups from the current frame. The Bathroom accessories disclosure exposes the same seven links in the same order as the page. | Omit unpopulated choices in that language. Keep the primary category. | Native disclosure in the current menu. |
| Tiles opener | Which collection am I seeing? | `media.hero`, position, name and brand. Manual arrows, swipe or keyboard step through CRYSTAL, STONE, BROWNIE. Image and caption open that collection. | Require cleared landscape media, 1,200 px or wider, with bilingual alternatives. One photo needs no controls. With none, use the Tiles trail and heading. | Same crop rules and readable title over two lines. |
| Category line | What kind of accessory do I need? | One active group from the mapping below. All shows the entire product range. Navigation clears the narrower product type and keeps compatible filters. | An unclassified record stays in All. No empty group links. | Swipe or use the chevron to show the full list. |
| Tools | Can I browse by collection or product? | Tiles’ inline Filters control followed by Collections and Products. No tab totals. Categories and filter confirmation open Products. | When all matches are standalone, Collections returns to the complete collection index. | Same two tools below the category line. On narrow screens retain text and drop view icons first. |
| Filter panel | What matches my selections? | Checkboxes with counts from distinct matching product IDs. Type, colour and finish, collection, brand. Counts ignore the current group, include the others and update before applying. Selected values remain removable. | Omit single-choice groups in scope. Disable impossible combinations. Offer a reset for a typed empty combination. | Two choices across, sticky clear/apply row. Escape closes without committing. |
| Collections | Which ranges include those pieces? | One tile card per matching record using `media.card`, `name`, `brand` and `slug`. A full-card link plus separate brand link. No save on a collection. | Keep the dotted placeholder and collection link. No invented parent for independent pieces. | Two 4∶5 cards through 1050 px, three from 1051. |
| Products | Which exact model and finish? | `type`, `name`, `brand`, `media.card` and documented `finishes[]`. The chosen finish supplies the code and image. 24 then 5 more. | Use the model image with the explicit model-photo label when a finish has no linked photo. Missing model image gets the dotted fallback. | Two square, contained pictures through 1050 px, then four. The measured bounds in `inc/piece-frames.php` keep scale consistent. |
| Brands, invitation and footer | Who makes these and where can I see them? | Both maker profiles, `settings.assist` and the existing showroom contacts. | No link to an unpublished profile. Retain the contact action. | Existing stacked frame. |

### Shared classification for navigation and filters

Use stable keys for both languages. These are editorial group names. Preserve each maker’s detailed product type on the card. Classify from the category and normalised English product type on import. The models below are test cases. Never hard-code this list as the future catalogue.

| Category key | Greek / English | Product type choices in Greek / English | Models | Products |
| --- | --- | --- | --- | ---: |
| `basin` | Νιπτήρας / Basin | Δοχεία κρεμοσάπουνου / Soap dispensers · Σαπουνοθήκες / Soap dishes · Ποτήρια και θήκες / Cups and holders | BROWNIE SSP, ZAD815 · BROWNIE STS · STONE BER, ZAD813 | 5 |
| `towels` | Πετσετοθήκες / Towel holders | Πετσετοθήκες / Towel holders | STONE HTE, STONE HTLA, ZAF120, ZAF121, ZAF122 | 5 |
| `hooks` | Άγκιστρα / Hooks | Άγκιστρα / Hooks | ZAF150, ZAF151 | 2 |
| `wc` | WC / WC | Χαρτοθήκες / Toilet roll holders · Πιγκάλ / Toilet brushes · Πλακέτες καζανακίου / Flush plates | ZAF132–135 · BROWNIE SBG, ZAD855, ZAD856 · Z95340, Z95345 | 9 |
| `storage` | Οργάνωση / Storage | Δίσκοι / Trays · Δοχεία και θήκες / Boxes and containers · Κάδοι / Bins | KR TAB · KR BMD, KR KB · BROWNIE AWB | 4 |
| `handles` | Χειρολαβές ντους / Shower handles | Χειρολαβές ντους / Shower handles | ZAF125, ZAF126 | 2 |
| `wastes` | Βαλβίδες και σιφώνια / Wastes and traps | Βαλβίδες / Wastes · Σιφώνια / Traps | R97778 · Z95030 | 2 |

BROWNIE has four products, CRYSTAL three and STONE three. Decor Walther makes those ten. Zucchetti makes the other nineteen. A null `collection` is valid. It excludes a piece only when a specific collection is requested. Deduplicate products by ID, including those with many finishes.

### Finish rules

- Resolve either a string or the English part of a translated `finishes[].name`. Exclude unavailable entries and separately sold parts. Match components separated by a slash. A width like 30 cm never becomes a finish. A selection within a group means **any** of its checked values. Different groups must all match the same product.
- Use the existing metal and colour families where supported. Gold covers British Gold, PVD Gold and 24-karat gold. Nickel includes platinum. Steel means stainless steel. Chocolate is brown. Sand and taupe are beige. Salvia follows the shared green rule. Black includes Total Black. Offer clear, amber, anthracite and burgundy explicitly. Small dots indicate filter groups only. Exact names and finishes stay on the product.
- Keep Glossy Gesso, Pearl Cipria, Pearl Chili and Matt Mirto as named variants on each flush plate. The records give no unambiguous group under the current dictionary. Never guess a colour from a display photo. Their products remain reachable.
- Use the first documented matching variant as a starting point. Keep the full set available on its sheet. Use `gallery[finish.image]` including index 0, with its own alt text. Read the article from `finish.note` under the product sheet’s code rules. Keep leading zeros. There are 317 finish rows, 221 with photo references and 96 without them. Never align finishes and gallery by array order.
- In the review, KR TAB has 36 combinations and STONE HTE has 16 articles across four widths. Both count once per relevant filter. ZAF126 has no linked photograph for PVD Brushed Chocolate. The model image is labelled accordingly.

## 4. Search and answers

**Heading outline.** One H1 Αξεσουάρ μπάνιου / Bathroom accessories. H2 Συλλογές / Collections and H2 Προϊόντα / Products are visually hidden, each followed by H3 card names. H2 Brands and H2 Δείτε τα υλικά από κοντά / See the materials in person close the main content.

| Question | Answer and evidence | In initial HTML? | If absent |
| --- | --- | --- | --- |
| Which makers and ranges are here? | Scope sentence, card names and Brands from `collection.brand`, `brand.name` and the product relationships. | Yes | Retain the independent product’s maker. |
| Which products serve a particular use? | Category links, type labels and cards from `product.type` and the editorial mapping. | Yes | All still includes unmapped types. |
| What finishes and article numbers exist? | The options under each product carry exact finish names and article codes from the product record. | Yes in this static review. In production deliver them on the linked product sheet. | No invented finish, code or compatibility. |
| Is the photo of the exact variant? | The article's gallery index and the visible model-photo notice. | Photo association and notice are present. Selection activates them. | Use the labelled model image or placeholder. |
| Can I confirm stock or delivery? | No claim. Refer the visitor to the team through the existing invitation. | Yes, for contact. | Leave commercial information out. |

Alternative text describes the collection in each composition, the item and model on a product card and only a linked finish in a variant photo. Use the record’s localised words. Decorative icons and repeated thumbnails are silent. All photographs come from the current catalogue or shared frame.

**Publication.** Keep the two existing clean category URLs, reciprocal language links and the Greek default. Preserve `/collections/decor-walther-accessories` redirects. Use the local category name, the current maker names and the real counts for metadata. Render a `CollectionPage`, a list of the represented collections by clean URL and the matching breadcrumb. Filter, chooser and alternative view combinations stay out of the sitemap. Keep later product pages reachable by ordinary links under the existing pagination policy. Keep reviews noindex. No prices, availability, ratings or offers.

## 5. Changes and build handoff for Claude

Replace the count jumps and always-visible rows of single-choice links on **Accessories only**. Use the current Tiles opener, line, toolbar, panel, removable choices and card structure. This folder keeps the earlier Terrazzo, parquet and wellness reviews intact.

1. Extend the Accessories mapping in `web/wp-content/plugins/afoideli-core/inc/listing/families/catalogue-category.php`. Use the shared group vocabulary in `inc/listing/groups.php`. Generate the same ordered language-independent groups for the menu, category links and filters. Keep one editable editorial mapping. Match “toothbrush” ahead of “brush”, accept both toilet-paper spellings and group WC and toilet brush sets together. Flag unmapped records for editorial review.
2. Use the existing catalogue dispatch and the opener logic in `inc/catalogue-views.php`. Reuse `tile-category.css` and the theme’s actual Tiles components. Scope accessory changes to this category. Preserve the active product’s card size, photography and exact product ID. No supplier gateway.
3. Preserve existing `line`, `set`, `maker` links and their Greek and English words as aliases. Support `?line=hooks&view=products`, `?kind=paper`, repeated `finish`, `set`, `maker`, `kind`, and `choose=filters`. The old Paper holders link means the roll-holder subset of WC. Ignore unknown values. Keep selections, current slide and scroll position across navigation and Back. Language links carry the same choice IDs. Closing unapplied filters discards their changes.
4. Production must serve normal links and GET forms. Read prepared listing tables only. Bound the first result batch to 24 and serve the previous `/products/page/2/` path for the rest. The static demo uses `?page=2` and includes all records to make the review portable. Never ship all its inline options and assets as the production listing.
5. The static design opens a collection’s matching products in place and demonstrates product selection in a dialog. Production should follow the actual anchors to the existing collection and product templates, including `?cod=<article>#sheet` when a finish is chosen. Carry the corresponding item and variant to the existing shortlist, Moodboards and enquiry flows. Retain shared search, contact, menu and brand profiles. The preview’s local list, search and sheet are review aids only.
6. Extend `tests/php/catalogue-category.test.php`, `tests/wp/suites/catalogue-category.mjs` and `tests/browser/one-template.mjs`. Replace old chip selectors with the toolbar and preserve coverage for aliases, 24 + 5, Back, failed requests, language switching, keyboard access and no-script operation. Confirm category and menu counts after a new import and regression-test unrelated catalogue families. Update the category specification and applicable locks in the build PR after verification.

**Interface wording.** The navigation and type labels are listed above. Use Όλα / All, Όλες οι κατηγορίες / All categories, Φίλτρα / Filters, Συλλογές / Collections, Προϊόντα / Products, Είδος / Product type, Χρώμα και φινίρισμα / Colour and finish, Συλλογή / Collection, Εργοστάσιο / Brand, Καθαρισμός / Clear all, Προβολή προϊόντων / Show products, Δείτε τα προϊόντα / View products, Περισσότερα προϊόντα / More products, Φωτογραφία μοντέλου / Model photo. Empty state reads «Δεν βρέθηκαν προϊόντα για αυτή την επιλογή.» / “No products match this selection.”

**Finish labels.** Χρώμιο / Chrome, Ανοξείδωτο / Stainless steel, Νίκελ, πλατίνα / Nickel, platinum, Χρυσό / Gold, Χαλκός / Copper, Καφέ / Brown, Μαύρο / Black, Λευκό / White, Μπεζ / Beige, Ανθρακί / Anthracite, Διάφανο / Clear, Μπλε / Blue, Πράσινο / Green, Ροζ / Pink, Μωβ / Purple, Μπορντό / Burgundy, Κεχριμπαρί / Amber.

## 6. Needs a field

No new supplier field. Afoi Deli owns the grouping labels and aliases. The existing taxonomy has no Accessories children. Populate menu choices from the agreed shared mapping. Add verified finish-photo associations only when supported by the supplier.

## 7. Rules this changes

- `catalogue-category` lock v11 §1 gains derived groups and finish evidence. §2 adopts the current Tiles opener and two views for Accessories. §3 retains the canonical category with non-indexed view states. §4 replaces the two simultaneous lists and inline links with a bounded current view and on-demand chooser.
- The frame retains the same disclosure component and fourteen categories. Accessories supplies seven populated children. No change to other menu families, tile locks, shared layouts or technical collection data.
- v2 (D-131) and Tiles D-221 take precedence for the opener, typography, toolbar, grid, brand links and frame. No accessibility or search exemption requested.

## 8. Questions for the owner

None required for review. The seven groups, the split of storage from basin items and the use of Collections as the starting view are proposed editorial decisions.

## 9. Not checked

Tested locally in Chromium using the repo preview server and copies of the original media. Checked Greek and English at 320, 360, 375, 390, 430, 600, 760, 761, 900, 1024, 1050, 1051, 1240, 1440 and 1920 px. Checked the seven groups, the three collections, 29 distinct products, 317 article selections, 1,296 pairs of filter controls, disabled options, empty results, earlier links, hero, menu, Escape, history, locale changes, search and local list. Checked normal and reduced motion. With scripts disabled the static pages expose all three collection and 29 product links.

A physical phone, Safari, screen readers and the production WordPress implementation remain untested. The prototype does not send an enquiry. Other site destinations need the built theme. The screenshots use the catalogue’s existing photographs.
