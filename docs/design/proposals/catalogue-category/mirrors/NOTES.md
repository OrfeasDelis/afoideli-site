# Mirrors · Tiles navigation

## 1. Summary

GPT in Codex · 26 December 2026 · `catalogue-category` · Mirrors · main `9ea0d4c`

> lets do the same for mirrors now. Same navigation and layout as tiles, normalize categories and filters as well.

> Use Collage and additional official mirror references for this design only

Review the [Greek](index.html) and [English](en.html) pages with `npm run preview`. Open [Καθρέπτες](http://localhost:3205/proposals/catalogue-category/mirrors/) or [Mirrors](http://localhost:3205/proposals/catalogue-category/mirrors/en.html). The PR's WordPress preview still shows the existing theme.

**Only [Collage](../../../../../content/collections/antonio-lupi-collage.json) is in the Mirrors catalogue.** It has one cleared photograph, 21 printed reference codes and no standalone products. The other eight collections demonstrate filtering with official manufacturer examples, each marked Δείγμα / Sample. They stay in this review. A merge approves the design only. Never import, index, list for enquiry or publish those examples or their images from this folder.

![Greek desktop](screens/desktop-el.jpg)

| Greek phone | English phone |
| --- | --- |
| ![Greek phone](screens/phone-el.jpg) | ![English phone](screens/phone-en.jpg) |

![Inline filters](screens/filters-en.jpg)

![Models](screens/models-en.jpg)

| Menu | Round and LED | Collage code lookup |
| --- | --- | --- |
| ![Menu](screens/menu-en.jpg) | ![Two matching mirrors](screens/round-el.jpg) | ![COLLAGE353W](screens/codes-el.jpg) |

## 2. The visitor

The main action is to **open a mirror that fits the room**. A visitor can start with a collection, choose a cabinet from the menu, or find a code from a specification.

- Select **Mirror cabinets** and apply **With LED**. Only the Orfeo cabinet qualifies. The other Orfeo is a separate mirror.
- From All, try **Round + With LED**. Circus and Ettore remain. Switch to Collections to see Circus and Ares.
- Search for **COLLAGE353W**. The selector preserves the W. The photograph and two construction descriptions remain at collection level.

## 3. Sections in reading order

| Section | Visitor question | Source and interaction | Missing data | Phone |
| --- | --- | --- | --- | --- |
| Menu | Can I go straight to a type? | Current frame, Bathroom → Mirrors. The five example links and the line below the opener share one ordered list. | Hide empty types and a disclosure that would offer no choice. Keep the primary category. | Existing plus and native disclosure. |
| Opener | What am I looking at? | Tiles `tl-opener` with the H1, collection and maker, `media.hero` and the collection URL. The review steps through Collage, Ares, Circus and Teca by arrows, swipe or keyboard. | Use only cleared landscape photos at least 1,200 px wide with bilingual alternatives. One photo gets no arrows, count or autoplay. With none, use the normal heading and trail. | Keep both printed heads in the first crop. The caption and arrows have separate touch targets. |
| Type line | Which type do I need? | One primary type per result. The menu starts a fresh selection. The line keeps applied filters when the combination still has results. If the combination is empty the new type opens alone. | Unclassified records stay in All. The line adds no value with only one type. | Scroll, expand with chevron or navigate with arrows, Home and End. |
| Tools | Can I compare models? | Tiles bar with inline Filters and Collections / Models. Default to Collections. Type and apply actions open Models. Keep the active selections available when switching views. | Hide Filters where nothing narrows the results. Hide the view switch if the two views would be identical. | Second row, text retained on narrow phones. Tools return when scrolling up. |
| Filters | How many choices are left? | The seven groups below come from the same model data. Live counts, disabled combinations, removable choices, a sticky confirmation row and a recoverable empty state. Escape discards the draft. | Missing fields do not match a selection. Leave empty controls out. | Two options across, single vertical flow. |
| Collections | Which ranges match? | One card per matching collection, using `media.card`, name, brand and slug. A multi-model range with one match switches to that model's photograph. Brand name has its own link. | Dotted image placeholder. Retain the link and label. No save on a collection. | Two 4∶5 cards through 1050 px, three above. |
| Models | Which design or code? | Mirror name, maker, role, nominal width where stated, and image. Static details show verified facts, model-level photo, maker source and documented choices. A collection with no products stays reachable as a labelled collection result. | Never derive a model from a photo caption. Omit unknown measurements, codes and variants. | Two square images across through 1050 px, four above. |
| Brands, invitation and footer | Who makes these and where can I see them? | Maker records, site settings and existing frame. The review shows both makers. | In the build only link represented makers. Keep the shared showroom action. | Standard stacked footer. |

### Primary categories

This order governs display. The optional features remain independent of primary type. A wall-mounted cabinet belongs under Mirror cabinets. Selecting Mounting → Wall from All also finds that cabinet. Lighting has its own filter so it never splits a range into two categories.

| Key | Greek | English | Review examples | Results |
| --- | --- | --- | --- | ---: |
| `wall` | Τοίχου | Wall mirrors | Circus, Argo wall, Ettore, Orfeo | 4 |
| `ceiling` | Οροφής | Ceiling mirrors | Argo ceiling | 1 |
| `cabinet` | Με ερμάριο | Mirror cabinets | Oval Box, Round Box, Marcel, Theo Doppio, Orfeo cabinet | 5 |
| `shelf` | Με ράφι | With shelf | Teca | 1 |
| `decorative` | Διακοσμητικοί | Decorative | Collage, one collection reference | 1 |

Afoi Deli assigns one primary role from evidence. Prefer an actual cabinet over internal shelves, then an open shelf, an explicitly decorative design and finally the ordinary mounting types. Preserve the manufacturer's name. Flag ambiguous new records for review.

### Filter contract

| Key | Greek / English | Options and counts in the review |
| --- | --- | --- |
| `shape` | Σχήμα / Shape | Στρογγυλό / Round 3 · Οβάλ / Oval 2 · Ορθογώνιο / Rectangular 6 |
| `mount` | Τοποθέτηση / Mounting | Τοίχος / Wall 10 · Οροφή / Ceiling 1 |
| `light` | Φωτισμός / Lighting | Με LED / With LED 7 · Χωρίς φωτισμό / Without lighting 3 |
| `frame` | Υλικό πλαισίου / Frame material | Μέταλλο / Metal 3 · Γυαλί / Glass 1 · Ξύλο / Wood 1 · Κεραμικό / Ceramic 1 |
| `width` | Πλάτος / Width | Έως 50 cm / Up to 50 cm 3 · 51–70 cm 3 · 71–90 cm 2 · Πάνω από 90 cm / Over 90 cm 1 |
| `maker` | Εργοστάσιο / Brand | Antonio Lupi 3 · Ceramica Cielo 9 |
| `set` | Συλλογή / Collection | Arcadia 2 · Ares 1 · Circus 1 · Collage 1 · I Catini 2 · Marcel 1 · Teca 1 · Teseo 2 · Theo 1 |

- Count unique results. The review has eleven sample designs and a single Collage reference. A range appears once in Collections. The 21 codes contribute no product rows.
- Match any value in a group and every active group on the same model. Where attributes vary by option, one documented configuration must satisfy all constraints. Recalculate each option against the other filters, ignoring its own group. Hide a group if it cannot narrow its type. Keep a selected choice removable.
- An optional LED model matches either lighting choice and counts once if both are checked. Only an explicit unlit version matches Without lighting. An absent lighting field stays unknown. The material of a cabinet body says nothing about a mirror frame.
- Use the stated nominal width or a round mirror's diameter. Preserve the original value and unit. Compare in millimetres at 500, 700 and 900 inclusive upper bounds. The integer labels in the preview cover these examples. Use explicit open lower bounds when a fractional measurement is present. Never infer width from a name, vanity, frame thickness or code.
- URL keys stay stable in both languages. Example `?shape=round&light=led&view=products`. Repeat a key for multiple values. `line` takes one category. `view=collections` returns the matching ranges. Support existing category links, `set`, `maker`, `choose=filters`, Back and language changes. Ignore unknown parameters.

### Evidence for this review

The links below point to the official sources. The two Cielo indexes [without storage](https://www.ceramicacielo.it/en/products/mirrors/mirror+without+storage) and [with storage](https://www.ceramicacielo.it/en/products/mirrors/mirror+with+storage) give collection membership. These sources document the examples and confer no approval to add catalogue entries.

| Collection | Maker references | Detail used |
| --- | --- | --- |
| Collage | [Antonio Lupi](https://www.antoniolupi.it/en/products/mirrors-lamps/collage-mirrors) · existing record | Printed glass, Luca Galofaro, aluminium frame, 21 codes and two builds. |
| Circus | [Antonio Lupi](https://www.antoniolupi.it/en/products/mirrors-lamps/circus) | Round, 5 mm glass, with or without LED. |
| Teca | [Antonio Lupi](https://www.antoniolupi.it/en/products/mirrors-lamps/teca) | Rectangular, glass frame, LED, shelf formed by the lower edge. |
| Arcadia | [Argo ceiling](https://img.ceramicacielo.it/prodotti-pdf/ARSP-ARSPL.pdf) · [Argo wall](https://img.ceramicacielo.it/prodotti-pdf/ARSPSA-ARSPSAL.pdf) | Two mounting-specific models. ARSP and ARSPSA are unlit. ARSPL and ARSPSAL have LED. |
| Ares | [Ettore](https://img.ceramicacielo.it/prodotti-pdf/SPETL.pdf) | Circular ceramic rim, LED. |
| I Catini | [Oval Box](https://img.ceramicacielo.it/prodotti-pdf/CASPCO.pdf) · [Round Box](https://img.ceramicacielo.it/prodotti-pdf/CASPCT.pdf) | Two cabinet shapes, lacquered wood bodies. |
| Marcel | [Marcel](https://img.ceramicacielo.it/prodotti-pdf/MASPRE.pdf) | Ash frame, cane door, rounded rectangular outline. |
| Teseo | [Orfeo](https://img.ceramicacielo.it/prodotti-pdf/SPORL.pdf) · [Orfeo cabinet](https://img.ceramicacielo.it/prodotti-pdf/SPORCL.pdf) | Separate LED models with depths of 9 and 14 cm. |
| Theo | [Theo Doppio](https://www.ceramicacielo.it/en/products/mirrors/mirror+with+storage/theo+doppio+mirror/325) · [Drawing](https://img.ceramicacielo.it/prodotti-pdf/THSPCC.pdf) | Paired oval fronts on one storage composition. Count once. |

## 4. Search and answers

**Outline.** H1 Καθρέπτες / Mirrors. H2 Συλλογές / Collections and H2 Μοντέλα / Models are visually hidden and introduce H3 names. H2 Brands and H2 Δείτε τα υλικά από κοντά / See the materials in person follow. The review dialogs are outside the main outline.

| Question | Where and evidence | Initial HTML | Missing |
| --- | --- | --- | --- |
| Who designed and made Collage? | First credit, name and summary from `brand`, `keyFacts` and `summary`. | Yes | Retain only confirmed credits. |
| Which mirrors fit the installation? | Type and filter labels, card details, descriptions, maker pages and drawings above. | Yes, the script narrows the list. | Skip the unknown attribute. |
| Which widths and lighting options are offered? | Nominal width, lighting and codes from each reference. | Yes, including choice text. | No negative assumption. |
| Which Collage code has which construction? | `codes.codes[]`, `codes.builds[]` and `codes.note`. Two layers have a 4.2 cm frame and three have a 5.4 cm frame. Both use 3 mm silvered glass. | Yes, including the limitation. | Keep both builds at collection level. No assignment to a code. |
| Can I see the exact Collage photo or download the sheet? | Per-code photos are absent and `downloads[].status` is request. | The shared image, notice and contact route are present. | No per-code images or pretend download. |

Alternative text describes the maker's room, the named mirror or cabinet and what is visible. A model-level picture carries no claim about a selected article. Decorative icons and repeated thumbnails are silent. Images reserve space. Prioritise the first scene and defer the rest.

Keep the clean canonical paths and reciprocal languages. Use real published records for the title, description, breadcrumb and CollectionPage with ItemList. Filter and view combinations stay out of the sitemap. The review remains noindex. No price, offer, rating or availability claims.

## 5. Changes and build handoff for Claude

Replace the single generic category entry with the Tiles opening, navigation and cards. Use the same controls as the merged Accessories proposal and retain the other catalogue families. Future imports should populate navigation, filters and counts from one mapping.

1. Scope the build to `/categories/mirrors/` and `/en/categories/mirrors/`. Reuse the shared frame and `tile-category.css`. Extend the existing plugin listing family and theme catalogue dispatch. Keep the primary menu at fourteen.
2. **Build the sparse state first.** With only Collage, use the single photograph and its credit, collection link, reference lookup and maker link. Suppress duplicate views, empty controls and single-choice menu children. Preserve the Tiles spacing. Any product link or action requires a real product. Keep the furniture catalogue separate.
3. The review uses local detail dialogs and local brand filtering. In WordPress use the real collection, model and brand profiles, shared search, list and enquiry routes. Search Collage codes case-insensitively with exact matches first. Keep suffixes and original case. Never infer the meaning of W. No save on a collection or sample.
4. Use the import's listing tables, normal links, GET forms and bounded result batches. Preserve 24 per page and normal pagination. The static review contains every example so it can also work offline. Production must load only the active view and fetch options as needed.
5. Exercise the single-collection state and isolated test fixtures for a larger catalogue. Include regression coverage for other categories, aliases, Back, language, failed requests, long names, overflow, focus, reduced motion and script-free links. Update the affected specifications and locks in the build PR.

**Additional labels.** Όλοι / All · Κατηγορίες καθρεπτών / Mirror categories · Όλες οι κατηγορίες / All categories · Φίλτρα / Filters · Καθαρισμός / Clear all · Προβολή αποτελεσμάτων / Show results · Δείτε τα μοντέλα / View models · Κωδικοί Collage / Collage codes · Επιλέξτε κωδικό / Select a code · Εικόνα σε αναμονή / Image pending. The empty state reads «Δεν βρέθηκαν καθρέπτες για αυτή την επιλογή.» / “No mirrors match this selection.”

**Review labels.** Δείγμα / Sample · Δείγμα για την προεπισκόπηση / Design sample · Στοιχεία κατασκευαστή / Manufacturer details · Αναζήτηση στους καθρέπτες / Search mirrors · Μοντέλο, συλλογή ή κωδικός / Model, collection or code. Keep the normal shared search in production.

## 6. Needs a field

Afoi Deli owns the primary type, its translations, grouping and aliases. Future maker records need documented shape, mounting, actual frame material, nominal width or diameter, storage or shelf evidence, and article-level lighting options. Retain provenance. Use existing fields when available. Collage lacks confirmed code photographs, construction per code, shape, size, mounting, lighting and IP. Leave these unknown until Antonio Lupi supplies them. The sample values belong only to this proposal.

## 7. Rules this changes

- The owner's explicit instruction allows additional official references and their photographs **for the design only**. The production record and media rules stay intact.
- `catalogue-category` lock §1 gains derived types and supported mirror filters. §2 adopts the Tiles opener, category line and views for Mirrors. §3 keeps the clean route and excludes selections from indexing. §4 keeps bounded reads and adds on-demand filter state. No change to Tiles, other catalogue categories or shared frame geometry.
- v2 (D-131) and Tiles D-221 govern typography, hero crops, grid, tools and brand links. The new submenu reuses the frame disclosure. No accessibility or search exemption.

## 8. Questions for the owner

None required. The five primary types, width bands and Models wording are proposed for approval. The additional reference products require a separate catalogue decision.

## 9. Not checked

Checked both languages in Chromium at 320, 360, 375, 390, 430, 600, 760, 761, 900, 1024, 1050, 1051, 1240, 1440 and 1920 px. Checked all category links, nine collections, 676 ordered filter pairs per language, empty results, code suffixes, history, locale changes, keyboard, normal and reduced motion. Script-free pages expose links for all examples. Screenshots use local copies of the actual linked photographs.

A physical phone, Safari, screen readers and WordPress integration remain untested. External reference URLs can change. Shared destinations outside Mirrors require the full site. The preview sends no enquiry.
