# Tap category · Μπαταρίες / Taps

## 1. Summary

**tap-category** · `/categories/taps` and `/en/categories/taps` · Gemini (Antigravity) · 14 December 2026
Owner request — “prepare me a suggestion for the faucets category page”

The existing `/categories/taps` baseline opens with a bare heading and no explanation, shows only the single pilot collection (`Fantini · Nostromo`) inside an empty three-column row, lists 42 raw SKU cards straight underneath, and ends with a literal `[PLACEHOLDER]` assistance box. This proposal turns the page into an editorial, collection-first category landing page grounded in all six real tap collections (`Fantini · Nostromo`, `Fima · Slide`, `Fima · Snap`, `Treemme · Aurelia`, `Zucchetti · Octo X`, `Zucchetti · Veloce`) and four Italian makers already stored in `content/`. Visitors can filter collections by maker, application, material, or finish using the theme’s own `FilterBar` and `listing.js`, scan all six lines side by side in a pinned-column comparison table, browse 16 representative models by function (washbasin, bidet, bath, shower), inspect the four makers, review practical specification notes, and book an appointment at either the Peristeri or Kolonaki showroom.

[Desktop opener](screens/opener-el.jpg) · [Filtered collections (stainless steel)](screens/filtered-el.jpg) · [Models filtered by shower](screens/models-shower-el.jpg) · [Phone filter sheet](screens/sheet-phone-el.jpg)

| Phone, Greek | Phone, English |
| --- | --- |
| ![Phone, Greek](screens/phone-el.jpg) | ![Phone, English](screens/phone-en.jpg) |

![Desktop, Greek](screens/desktop-el.jpg)

Run `npm run preview` from the repository root. Open [Greek](http://localhost:3205/proposals/tap-category/) or [English](http://localhost:3205/proposals/tap-category/en.html). Note that the current reduced pilot preview pack only serves `/collections/fantini-nostromo/` and its 42 products; the other five tap collections and their products are real records in `content/collections/` and `content/products/`, and all of their photographs already load from the picture store with cleared rights. Everything in this proposal lives inside `docs/design/proposals/tap-category/`.

## 2. The visitor

Two main visitors land on `/categories/taps`:

- A **homeowner or renovator** wants to see what tap collections and finishes Afoi Deli represents, compare real bathroom photography, shortlist favourite lines or models, and arrange a showroom visit to inspect physical finishes.
- An **architect or interior designer** wants to check which Italian makers Afoi Deli distributes, compare brass vs. AISI 316/316 L stainless steel collections across washbasin, bidet, bath, and shower zones, and locate specific mounting types (wall-mounted, concealed thermostatic, deck-mounted, floor-standing).

The one main action is **Book an appointment** (`Κλείστε ραντεβού` / `Book an appointment`), leading to `/contact/?type=showroom` (with saving collections and models to the shared shortlist `Λίστα` supporting a combined showroom enquiry).

## 3. Sections, in reading order

All collection, product, brand, and showroom facts come from `content/collections/<id>.json` (the six `category: "taps"` records), `content/products/` (256 tap products: 225 across the six collections plus 31 standalone Zucchetti fittings), `content/brands/{fantini,fima,treemme,zucchetti}.json`, and `content/showrooms/{peristeri,kolonaki}.json`.

| Section | Visitor question | Content and source | When missing | Phone |
| --- | --- | --- | --- | --- |
| Breadcrumb and editorial opener | What is this category, who makes these taps, what is Afoi Deli’s role, and what do they look like in a bathroom? | Breadcrumb from taxonomy (`categories.json` `taps.label`). Eyebrow count from active collections/makers. H1 `Μπαταρίες` / `Taps`. Two-sentence introduction (needs editorial category field). Ruled facts `<dl>`: linked makers (`brands/*.json`), documented materials (`collections/*.json`), total collections and products (`6 · 256`). Primary text CTA (`Κλείστε ραντεβού`). 3:2 room photograph from `treemme-aurelia.json` `media.hero` (`aurelia-ambient-01.webp`, focal position `50% 55%`) with linked caption naming `Treemme · Aurelia` and the pictured mixers. | Omit absent fact rows. If no verified editorial photograph is chosen for the category, fall back to the first collection’s cleared `media.hero` or omit the figure without a stock image. | Single column: breadcrumb, eyebrow, H1, intro, stacked facts, CTA, then 3:2 photograph and caption. |
| Sticky on-page index | Can I jump straight to collections, comparison, models by function, makers, notes, or showrooms? | Six anchor links matching the sections present on the page, reusing `.ad-pagenav`. Active section marked with `aria-current="location"` via `IntersectionObserver`. | Omit links to any section not rendered (for example, omit `Compare` or `By function` when a category has fewer than two collections or no models). | Pinned below the mobile header (`66px`), scrolling horizontally with no wrapping. |
| Collections (`#collections`) | Which tap collections does Afoi Deli carry, and how can I narrow them by maker, function, material, or finish? | Theme’s native `.ad-filterbar` driven by `listing.js`: four facets (`brand`, `use`, `material`, `finish`), each with ≥2 documented values; sort (`Recommended`, `A–Z`); polite result count, active chips, clear control, and mobile bottom sheet drawer. Six 4:5 collection cards (`fantini-nostromo`, `fima-slide`, `fima-snap`, `treemme-aurelia`, `zucchetti-octo-x`, `zucchetti-veloce`) using `media.card`, `brand`, `name`, `summary`, product count, `colours.length`, documented material where stated, and `SaveToggle`. | Hide any facet with fewer than two distinct values across the listed collections (enforced by `listing.js`). Omit material fact where unstated (`Slide`, `Snap`). Show `.ad-empty` with clear-filters and appointment links when zero collections match. | Filter button opens the bottom-sheet accordion drawer beside the sort select. Collection cards sit **two across** (`2×3`), keeping uniform portrait frames even when filtering leaves an odd count. |
| Collections by application (`#compare`) | Which collections cover washbasin, bidet, bath, and shower, what are they made of, and how many finishes do they offer? | Labelled scrollable table (`role="region"`) listing all six collections: linked collection + maker (pinned first column), documented product counts per zone (`basin`, `bidet`, `bath`, `shower`) derived from `content/products/*.json`, documented material (`collections/*.json`), and finish count (`colours.length`). Footnote notes the 31 standalone Zucchetti fittings and explains `—`. | Show `—` (never `0` or an assumed material) where a record does not list items for a zone or does not state a body material (`Slide`, `Snap`). Skip the section if fewer than two collections exist. | Table stays a real HTML table (never collapses into cards) inside a horizontally scrolling region with the `Collection` column pinned on the left. |
| Representative models by function (`#by-use`) | What individual models exist for washbasin, bidet, bath, or shower across these collections? | Accessible radiogroup (`All 16`, `Washbasin 4`, `Bidet 4`, `Bath 4`, `Shower 4`) with roving tabindex, arrow keys, and polite status line. Sixteen real products from `content/products/*.json` (four per zone across five collections with packshot photography; all 16 present in initial HTML). 1:1 contained packshots on `--img-contain-bg` with `mix-blend-mode: multiply`, `SaveToggle`, brand · collection label, exact model code (`tabular-nums`, `<wbr>` after `+`), localized `type`, function, and finish count. Default "All" view shows the first 8 (2 per zone) with `Show all (16)` disclosure. | Without JavaScript all 16 models remain visible in the HTML. Skip any function tab with zero models. Omit finish count if a record holds `0` per-product finishes. | Radiogroup wraps cleanly above a **two-across** model grid. Compound codes (`5002E863B+4400M063A`) stay legible without single-letter orphan wraps. |
| Tap manufacturers (`#makers`) | Who actually manufactures these taps, and where can I see each brand’s full catalogue? | Ruled two-column directory of the four documented tap makers from `content/brands/{fantini,fima,treemme,zucchetti}.json`: `name`, `legal`, `summary`, tap collection and product counts, links to each maker’s tap collections, and `View maker ↗︎` link to `/brands/<id>/`. | Omit makers with zero published tap collections unless an editorial brand directory decision adds them. Never use a placeholder logo where a brand lacks an SVG asset (`Treemme`). | Stacks into a single ruled column. |
| Before you choose (`#guide`) | What practical points should I consider before specifying taps or visiting a showroom? | Quiet band on `color-surface-subtle` (`--paper2`) with four concise, record-grounded notes: body material (brass vs. AISI 316/316 L), concealed rough-in vs. exposed installation, finish availability by article code, and what to bring to a showroom appointment. Needs reviewed editorial fields in the build. | Omit any note whose supporting facts are removed from the catalogue. | Single column of ruled notes. |
| Showrooms & enquiry (`#showrooms`) | Where can I see finishes in person, confirm availability, or ask about kitchen taps and outdoor showers? | Replaces the baseline’s `[PLACEHOLDER]` box with a request band on `--site-color-surface-request` (clay surface): factual copy including the required availability wording («Η διαθεσιμότητα επιβεβαιώνεται με το αίτημά σας»), primary `Book an appointment` CTA (`/contact/?type=showroom`), secondary `Enquire about your shortlist` link (`/contact/#enquiry`), and equal address/phone blocks for Peristeri and Kolonaki from `content/showrooms/*.json`. | Retain both showroom contact blocks and general enquiry link even if catalogue counts change. | Stacks copy and actions above a ruled vertical list of both showrooms. |

## 4. Search and answers

### Heading outline

- H1 `Μπαταρίες` / `Taps`
  - H2 `Συλλογές` / `Collections`
    - H3 `Nostromo`, `Slide`, `Snap`, `Aurelia`, `Octo X`, `Veloce`
    - H3 `Καμία συλλογή δεν ταιριάζει με αυτά τα φίλτρα.` / `No collections match these filters.` (hidden until empty filter state)
  - H2 `Σύγκριση συλλογών ανά χρήση` / `Collections by application`
  - H2 `Επιλεγμένα μοντέλα ανά χρήση` / `Representative models by function`
    - H3 16 representative model codes (`5002E804F`, `F5801/H`, `F5802`, `ZOX379`, `F3114/6N`, `ZOX508`, `5002E863B+4400M063A`, `ZOX802`, `ZVE435`, `ZOX5515`, `F3112`, `ZVE549`, `F5803N1`, `ZVE748`, `F3115/1`, `ZVE5806`)
  - H2 `Οίκοι μπαταριών` / `Tap manufacturers`
    - H3 `Fantini`, `Fima`, `Treemme`, `Zucchetti`
  - H2 `Πριν την επιλογή` / `Before you choose`
    - H3 `Υλικό σώματος` / `Body material`
    - H3 `Εντοιχισμός και εξωτερική τοποθέτηση` / `Concealed and exposed installation`
    - H3 `Φινιρίσματα ανά κωδικό` / `Finishes by article code`
    - H3 `Τι να φέρετε στο ραντεβού` / `What to bring to an appointment`
  - H2 `Δείτε τα φινιρίσματα από κοντά` / `See finishes in person`
    - H3 `Περιστέρι` / `Peristeri`
    - H3 `Κολωνάκι` / `Kolonaki`

### Answers in the initial document

| Visitor question | Where answered | Evidence | Before script? | If missing |
| --- | --- | --- | --- | --- |
| What tap products does Afoi Deli offer, and who makes them? | Opener, collections grid, and manufacturers directory | `categories.json` (`taps`), `content/brands/{fantini,fima,treemme,zucchetti}.json`, `content/collections/*.json` | Yes | Never attribute manufacturing to Afoi Deli; omit unverified brand claims. |
| Which bathroom tap is shown in the opening photograph? | Opener figure caption and `alt` text | `content/collections/treemme-aurelia.json` (`media.hero.alt`, `name`, `brand`) | Yes | Omit product identification if the chosen category image is unverified. |
| Which tap collections are available, and what distinguishes each? | Collections section (6 linked cards) | `content/collections/*.json` (`name`, `brand`, `summary`, `colours`, `keyFacts`, product count) | Yes | Omit absent facts; never invent summaries. |
| Which collections cover washbasin, bidet, bath, and shower? | Comparison table (`#compare`) and collection `Function` filter | `content/products/*.json` grouped strictly by `collection` and `type` | Yes | Show `—` for undocumented zones; never infer coverage. |
| Which collections are brass and which are AISI 316/316 L stainless steel? | Opener facts, comparison table, material filter, and selection notes | `content/collections/{fantini-nostromo,treemme-aurelia,zucchetti-octo-x,zucchetti-veloce}.json` (`keyFacts`, `facts`, `summary`) | Yes | Show `—` for `Slide` and `Snap`, whose current records omit body material, and direct the visitor to ask the showroom. |
| Which finishes (chrome, matt black, brushed nickel, matt white, PVD, stainless steel) are documented per collection? | Collection finish counts, `Finish` filter, and selection notes | `content/collections/*.json` (`colours[]`) | Yes | Offer only finish options verified in `colours[]`; confirm per-code finishes on the product page or by enquiry. |
| Can I browse individual washbasin, bidet, bath, or shower mixers directly? | Representative models section (`#by-use`, 16 linked product cards) | `content/products/*.json` (`name`, `type`, `finishes`, `media.card`, `collection`) | Yes (all 16 cards in HTML; JS adds tab filtering and initial 8-card fold) | Show all matching models in HTML; link to collection pages for full SKU ranges. |
| Do you carry kitchen taps, outdoor showers, or additional brands (Antonio Lupi, Quadro, Nicolazzi)? | Showrooms & enquiry band (`#showrooms`) | No tap collection records exist yet in `content/collections/` for these lines; empty subcategories stay hidden per standing decision | Yes (no fabricated products; honest enquiry invitation) | Keep empty subcategories hidden; invite showroom enquiry without promising unverified models. |
| What are the prices, stock levels, or delivery times? | Not shown anywhere; availability statement in `#guide` and `#showrooms` | Policy (no prices, stock, or delivery times) | Yes | State «Η διαθεσιμότητα επιβεβαιώνεται με το αίτημά σας» / "Availability is confirmed upon enquiry." |
| Where can I see physical finishes and book a visit? | Opener CTA and Showrooms band (`#showrooms`) | `content/showrooms/{peristeri,kolonaki}.json` (`name`, `address`, `phones`, routes) | Yes | Keep both showrooms equally visible with verified addresses and phones. |

### Pictures

- **Opener room photograph**: Describes the architectural bathroom scene and names the pictured mixers and collection (`Treemme · Aurelia`), using the exact localized `media.hero.alt` from `content/collections/treemme-aurelia.json`. Loads eagerly (`loading="eager" fetchpriority="high"`) with explicit `width` and `height`.
- **Collection cards (4:5)**: Use each collection’s verified localized `media.card.alt` describing the pictured tap, finish, and setting. First three cards load eagerly (`loading="eager"`), remaining cards lazy-load (`loading="lazy"`).
- **Representative model packshots (1:1)**: Contained on `--img-contain-bg` with `mix-blend-mode: multiply`, using each product’s verified localized `media.card.alt` naming the model code, product type, and pictured finish. All lazy-load with explicit dimensions.
- **Icons and decorative graphics**: Inline SVGs inside labelled controls carry `aria-hidden="true" focusable="false"`.

### Publication handoff

Keep `/categories/taps/` and `/en/categories/taps/` as the canonical localized category URLs with reciprocal `hreflang` annotations. Filter states (`brand`, `use`, `material`, `finish`, sort, and model function tab) stay client-side and do not generate indexable filter URLs or sitemap entries. Metadata defaults (`<title>`, `<meta name="description">`, social image) and structured data (`CollectionPage` / `ItemList` over the published collections, without fabricated `Offer` or price fields) belong to the WordPress build.

## 5. What changed from the page as it stands, and why

- **Replaced the bare heading with an editorial split opener**: Adds clear category identity, Afoi Deli’s distributor role, documented makers/materials/counts, primary appointment CTA, and a 3:2 bathroom photograph (`Treemme · Aurelia`) with a linked caption.
- **Added a sticky on-page index**: Lets visitors jump directly to Collections, Comparison, Models by function, Makers, Selection notes, or Showrooms without scrolling past the full catalogue.
- **Populated the category with all six real tap collections from `content/`**: Replaces the lonely 1-of-3 pilot card row with a balanced 3×2 desktop / 2×3 phone collection grid, activating multi-value filtering across Maker, Function, Material, and Finish using the theme’s own `listing.js`.
- **Added a pinned-column comparison table (`#compare`)**: Gives architects and search/answer engines an immediate, scannable overview of zone coverage (washbasin, bidet, bath, shower), body material, and finish counts across every collection without hiding facts inside clicks.
- **Replaced the 42-SKU Nostromo dump with 16 curated representative models by function (`#by-use`)**: Covers washbasin, bidet, bath, and shower with balanced 4-card function views and an accessible radiogroup + `Show all (16)` disclosure, while keeping full SKU lists on each collection page. Fixed compound code wrapping (`5002E863B+<wbr>4400M063A`) on 390 px phones.
- **Added a typographic Italian manufacturers directory (`#makers`)**: Links cleanly to all four maker pages with equal visual weight (avoiding missing-logo mismatches such as `Treemme`).
- **Added record-grounded specification notes (`#guide`) and replaced the `[PLACEHOLDER]` assist box (`#showrooms`)**: Uses `--paper2` for the quiet guide band and `--site-color-surface-request` (clay) for the showroom assistance band with equal prominence for Peristeri and Kolonaki.
- **Scoped all CSS under `.tapcat`**: No shared header, footer, drawer, or global theme styles were modified.

### Wording for approval

| Greek | English |
| --- | --- |
| 4 οίκοι · 6 συλλογές | 4 makers · 6 collections |
| Μπαταρίες νιπτήρα, μπιντέ, μπανιέρας και ντους από ορείχαλκο και ανοξείδωτο ατσάλι AISI 316/316 L, από ιταλικούς οίκους που αντιπροσωπεύει η Αφοί Δελή Ε.Ε. Περιηγηθείτε ανά συλλογή, χρήση, υλικό ή φινίρισμα και δείτε τα φινιρίσματα από κοντά στα showrooms Περιστερίου και Κολωνακίου. | Washbasin, bidet, bath and shower mixers in brass and AISI 316/316 L stainless steel, from Italian manufacturers represented by Afoi Deli Co. Browse by collection, function, material or finish, and view finishes in person at our Peristeri and Kolonaki showrooms. |
| Οίκοι / Υλικά / Κατάλογος | Makers / Materials / Catalogue |
| Φωτογραφία · Treemme · Aurelia — επιδαπέδια μπαταρία μπανιέρας και επίτοιχες μπαταρίες νιπτήρα | Pictured · Treemme · Aurelia — floor-standing bath mixer and wall-mounted washbasin mixers |
| Σύγκριση / Ανά χρήση / Οίκοι / Πριν την επιλογή | Compare / By function / Makers / Before you choose |
| Οίκος / Χρήση / Υλικό / Φινίρισμα | Maker / Function / Material / Finish |
| Κάλυψη ανά χώρο · Σύγκριση συλλογών ανά χρήση | Range coverage · Collections by application |
| Καταγεγραμμένα είδη, υλικό σώματος και πλήθος φινιρισμάτων από τους τρέχοντες καταλόγους κάθε οίκου. Η παύλα (—) σημαίνει ότι το στοιχείο δεν περιλαμβάνεται στη σημερινή εγγραφή. | Documented models, body material and finish counts from each manufacturer’s current records. A dash (—) marks an item not listed in the current record. |
| 16 ενδεικτικά από 256 προϊόντα · Επιλεγμένα μοντέλα ανά χρήση | 16 representative of 256 products · Representative models by function |
| Εμφάνιση όλων (16) / Εμφάνιση λιγότερων | Show all (16) / Show fewer |
| 4 ιταλικοί οίκοι · Οίκοι μπαταριών · Προβολή οίκου | 4 Italian makers · Tap manufacturers · View maker |
| Τεχνικές σημειώσεις · Πριν την επιλογή | Specification notes · Before you choose |
| Δείτε τα φινιρίσματα από κοντά · Αίτημα για τη λίστα σας | See finishes in person · Enquire about your shortlist |

## 6. Needs a field

| Information | Who supplies it | Notes for build |
| --- | --- | --- |
| Category introduction (`intro` EL/EN) and optional editorial selection notes (`guide[]` EL/EN) | Afoi Deli | Needed on category records (`content/taxonomy/categories.json` or WordPress category fields) so category copy is authored and translated per category rather than hardcoded in templates. |
| Category opener photograph (`hero` asset ID, focal point, localized caption, linked collection ID) | Afoi Deli (from cleared manufacturer photography) | Currently pulled from `treemme-aurelia` `media.hero`. Storing an explicit category opener reference prevents accidental swaps when collections change order. |
| Verified body material for `fima-slide` and `fima-snap` | Fima technical sheets | Both collection records currently lack a `material` field, so the proposal leaves them blank (`—`) in the comparison table and material filter. |
| Normalized finish family tags (`chrome`, `pvd`, `black`, `white`, `nickel`, `steel`) | Manufacturer colour lists, mapped by Afoi Deli / import schema | Needed for reliable cross-brand finish filtering as more tap makers (`Quadro`, `Nicolazzi`, `Antonio Lupi`) are imported, rather than string-matching supplier colour names. |
| Normalized product function (`basin`, `bidet`, `bath`, `shower`, `kitchen`, `outdoor-shower`, `accessory`) and representative flag | Manufacturer catalogues / Afoi Deli curation | Currently derived by parsing `type.en`; a structured function key on product records makes zone counts, comparison tables, and curated representative picks deterministic. |
| Packshot imagery for `treemme-aurelia` individual models | Rubinetterie Treemme | Current `treemme-aurelia` product records hold dimensioned line drawings rather than packshots, so Aurelia appears in the opener, collections grid, comparison table, and makers directory, but not in the photo-led representative model grid. |
| Brand logo SVG for `Treemme` (optional) | Rubinetterie Treemme | Not needed for this typographic makers directory, but worth noting since `assets/img/brands/` holds SVGs for Fantini, Fima, and Zucchetti while lacking Treemme. |

No fictional or `SAMPLE` / `ΔΕΙΓΜΑ` product values were added.

## 7. Rules this changes

None. The proposal stays inside `docs/rules/design.md`, `docs/rules/accessibility.md`, `docs/rules/content.md`, `docs/design/pages/SHARED_COMPONENTS.md`, and `docs/design/SEO_MEDIA.md`. There is no existing lock in `docs/locks/` for `tap-category`. No theme, plugin, record, or shared stylesheet file was changed.

## 8. Questions for the owner

1. Should the category page show **collections first plus a curated set of representative models by function** (as proposed here, scaling cleanly as more makers are imported), or would you prefer to list every individual product SKU directly on `/categories/taps`?
2. Is the `Treemme · Aurelia` architectural bathroom photograph (`aurelia-ambient-01.webp`) the right opening photograph for the Taps category, or would you prefer `Fantini · Nostromo` (`hero.webp`)?
3. For the **Collections** filter bar, are the four facets (**Maker, Function, Material, Finish**) the right set, and do you want collections with undocumented material (`Slide`, `Snap`) excluded when a material filter is ticked (accurate) until Fima’s material facts are entered?
4. Should the showroom assistance band explicitly mention that kitchen taps and outdoor showers are handled on enquiry until those subcategories have published collections?

## 9. Not checked

- **Checked in headless Chromium**: 1440 px and 390 px full renders in Greek and English; breakpoint overflow sweep at 320, 360, 390, 600, 760, 761, 1024, 1050, 1051, 1280, and 1440 px (zero horizontal overflow); all 23 proposal images loaded and verified against `content/`; desktop `FilterBar` popover filtering, chip creation, live count, and clear via theme `listing.js`; mobile bottom-sheet filter drawer open and Escape close; `SaveToggle` shortlist counter update; representative models radiogroup keyboard ArrowRight navigation and `Show all (16)` toggle; `prefers-reduced-motion: reduce` (`0s` transitions); and initial HTML completeness with JavaScript disabled (all 6 collections, 6 comparison rows, 16 models, and 4 makers visible).
- **Not checked**: Safari, Firefox, real mobile touch devices, screen readers (VoiceOver/NVDA), live WordPress routing for the five non-pilot collection URLs, live email submission from `/contact/`, and manual Greek copy sign-off by the owner.
