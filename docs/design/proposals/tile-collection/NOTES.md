# Tile collection page — Design proposal

## 1. Summary

- **Page family:** `tile-collection`
- **Example page:** `/collections/florim-sensiterre` (Greek) and `/en/collections/florim-sensiterre` (English) — Florim SensiTerre
- **Designer model:** Gemini (Antigravity)
- **Date:** 13 December 2026
- **Owner's request:** `"Design the tile collection page"` (following the owner's standing decisions in `docs/design/pages/TILE_COLLECTION.md`, including D-021, D-022, D-023 and D-025).

![Phone, Greek](screens/phone-el.jpg)

![Phone, English](screens/phone-en.jpg)

![Desktop, Greek](screens/desktop-el.jpg)

### Additional detail and state views

- **Desktop, English (1440 px):** `screens/desktop-en.jpg`
- **Room photographs — Grid mode (12 of 51 shown progressively):** `screens/gallery-grid-el.jpg`
- **Room photographs — Lightbox detail (`01 / 51`):** `screens/gallery-lightbox-el.jpg`
- **Colour & surface explorer — Active variant (`Sabbia Grana · Smart In&Out - R11 + PTV · 120x120 cm · 20 mm · 781543`):** `screens/explorer-selection-el.jpg`
- **Sizes, thicknesses & expanded 120-code manufacturer table:** `screens/sizes-codes-open-el.jpg`

---

## 2. The visitor

Homeowners, architects, interior designers and project engineers arrive at a tile collection page (from category listings, brand pages, internal search or web/AI search) to:

1. Confirm immediately what the material is, who manufactures it and that Afoi Deli distributes it in Greece.
2. See how the tiles look across real interior and architectural spaces (all room photographs published by the maker).
3. Compare the collection's colours, surface textures, slip ratings, thicknesses and sizes — and identify exact manufacturer article codes for valid combinations.
4. Inspect matching decors and architectural special pieces (skirting boards, steps, L-shaped elements).
5. Verify official technical test performance (water absorption, slip resistance, frost resistance, joint guidance) and request manufacturer catalogues, technical sheets or LEED/CE certificates.
6. Save combinations to the shortlist or visit either Athens showroom.

- **One main action:** Enquire / request samples for this collection (with the visitor's chosen colour, surface, size and Florim article code attached automatically to the shared `#enquiry` band).

---

## 3. Sections, in reading order

Shared frame elements (header, menu, search, shortlist drawer, toast, `#enquiry` band and footer) are preserved unchanged from the theme baseline.

| Section | Question it answers | What it shows | Data source (record / needs a field / sample) | Missing-data behaviour | Phone behaviour (390 px) |
| --- | --- | --- | --- | --- | --- |
| **Breadcrumb** | Where am I in the catalogue? | Path: Home → Tiles → Terracotta look → SensiTerre | `category`, `sub`, `name` | Collapses `sub` if unset | Collapses earlier levels behind `…` button (existing theme pattern) |
| **Hero opener** | What is this collection, who makes it, who distributes it, and how do I ask for samples? | Full-width 3:2 room hero (`gallery-14.webp`), overlapping paper panel with maker link (`Florim`) + category/sub kicker, `h1` (`SensiTerre`), plain-word `summary` naming porcelain stoneware, quiet distributor & availability line, primary CTA (`Request samples`) + `Add to shortlist`, and solid-ground floor caption | `media.hero`, `brand`, `category`, `sub`, `name`, `summary`, `enquiry.types`; hero `shown` caption from `media.hero.shown` (currently only noted in `unknown[]`) | Falls back to `media.card` or dot-grid placeholder if hero is absent; omits caption if no `shown` product is confirmed; omits `summary` line if empty | Full-bleed hero above stacked centered title panel; full-width stacked action buttons |
| **Page index (`section-nav`)** | How do I jump directly to photos, colours, sizes, products or technical specs? | Sticky horizontal jump bar for populated sections only (`The collection`, `Photographs`, `Colours`, `Sizes`, `Products`, `Technical`) | Derived from sections actually rendered on the page | Links are omitted for any section not rendered (e.g. no link to empty Similar collections) | Single-row horizontal scroll strip (`45 px` tall), pinned below mobile header |
| **The collection (`#about`)** | What is the design concept and at-a-glance specification of the collection? | Two-column split: left holds editorial `intro` (2 sentences) and plain distributor note naming Florim S.p.A. SB as manufacturer and Afoi Deli Co. as Greek distributor; right holds key facts (`Manufacturer`, `Designer`, `Material`, `Colours`, `Thicknesses` with 8,5 mm decor note, `Products & special pieces`, `Sizes`, `Applications`) | `intro`, `brand` (`florim.json` `legal`), `keyFacts`, `thickness`, `colours`, `applications`, product counts; **`material`** (`Fine porcelain stoneware`) **needs a field** (currently only in `summary` prose and `collected.json` `articles[].productionType`) | Omit any fact row whose field is empty; omit `8,5 mm` sub-note if products share collection thicknesses | Stacks cleanly into one column: prose first, then 2-column wrapping facts grid |
| **Room photographs (`#photos`, D-023)** | What does this collection look like in real spaces, and which tiles are in each view? | All 51 maker room photographs: `#01` (`gallery-13.webp`) and `#02` (`gallery-14.webp`) from the record, plus `#03`–`#51` drawn as the theme's dot-grid placeholder (`Image pending`) and tagged `SAMPLE` with Florim's collected `shown` lists. Default horizontal Row strip with Prev/Next buttons; `Row` / `Grid` toggle (Grid shows 12 initially + `Show 12 more` / `Show all 51`); clicking any frame opens an accessible modal Lightbox (`←`/`→`/`Esc`) with full uncropped view, `Shown` list and `Enquire about this photograph` | `#01`–`#02` from `media.card` & `media.hero`; **`#03`–`#51` (`media.gallery[]` and per-image `shown[]`) need fields** (collected in `collected.json`, drawn as dot-grid **samples**) | If a collection has 0 extra photos beyond the hero, omit this section and its `section-nav` link; if an image has no `shown` entries, omit its caption row | Horizontal strip (`78 vw` cards so the next frame peeks in); Grid switches to 2 columns with 12-item progressive reveal; Lightbox stacks photo above `Shown` list |
| **Colours and surfaces (`#range`)** | Which colours, textures and surfaces exist, what do they look like up close, and which sizes/codes belong to my choice? | Quiet `--paper2` band. Colour family filter pills (`All (16)`, `Cotone`, `Sabbia`, `Rosato`, `Mattone`, `Amaranto`, `Carbone`) + Reset button. All 16 documented 4:5 material slabs grouped cleanly by the 6 colour families (`2+4+2` / `4+2+2` on desktop) — zero initial diagonal slashes. Below: Selection Sheet pairing a large material close-up (`material.<colour>.<surface>.src`) with Surface radio group (dashed borders mark surfaces belonging to another texture, switching smoothly within the same colour family), selectable Size + Thickness + Florim Code radio rows, live selection readout, `Request samples for selection`, `Add to shortlist` and availability line | `colours`, `surfaces`, `formats`, `material`; **`colours[].group`** exists in schema (needs sidecar population from `collected.json`); **per-surface `scope` / applications** (e.g. `Canneté: Wall only`) **needs a field** (from `collected.json` `applications[]`) | If only 1 colour family or 1 surface exists, omit family filter pills / surface radio group; if a colour is truly `unavailable` or `unknown`, apply theme strikethrough / dashed states with non-colour text cues | Filter pills wrap neatly; grouped slabs render 2 across per family; Selection Sheet preview collapses to a compact horizontal card (`6.5 rem` swatch beside title/scope) so surfaces and sizes appear immediately |
| **Sizes, thicknesses and codes (`#sizes`)** | Which sizes come in which surfaces and thicknesses, and where can I verify every Florim article code? | Always-visible 9×6 `Size × Surface` matrix with thickness badges (`6 mm`, `9 mm`, `20 mm`) and per-surface slip/use sub-headers; `—` legend beneath. Directly underneath: accessible accordion holding the complete **22-row × 6-colour Florim article code table (all 120 codes in initial HTML)** plus a note on the 6 withheld brick codes | `formats`, `surfaces`, `colours`, `unknown` (withheld brick note); **per-surface use sub-header** **needs a field** (from `collected.json`) | Omit code accordion if a collection has no article codes; omit withheld note when no codes are withheld | Tables keep their tabular structure inside focusable horizontal `.ad-tablewrap` regions with the first column sticky (`position: sticky; left: 0`), never collapsing into cards |
| **Decors and special pieces (`#products`)** | Which matching decorative tiles and architectural trim pieces complete the collection? | 11 linked product cards grouped by role: **Decors (8)** and **Special pieces (3)** (`L-Shaped Element`, `Skirting Board`, `Step`). Each card uses the theme's 1:1 contained packshot/drawing, brand, stretched card link, separate `+` shortlist button, product type and a hairline-separated facts line (`size · thickness · options count`) | Related `content/products/*.json` (`name`, `slug`, `type`, `media.card`, `formats[0]`, `finishes.length`) | Omit a sub-group if empty; omit the entire section and its `section-nav` link if a collection has 0 products; if a group exceeds 8 items, place items 9+ in `<details class="fb-rest">` (`Show all (n)`) | 2-across model card grid inside each sub-group |
| **Technical specifications and files (`#documents`)** | Does this tile meet my project's performance requirements, and where are the official PDFs and certificates? | Light ground (no dark band). 4-metric architectural snapshot visible immediately (`Water absorption`, `Slip resistance`, `Frost & thermal shock`, `Recommended joint`), followed by an accordion holding the full 22-row × 6-column test table (`ISO`/`DIN`/`ANSI`/`BCRA`) with source citation. Below: 2-column document area pairing **Manufacturer files (2)** (`Catalogue`, `Technical features`) with **Certificates (5)** (`LEED 6/9/20 mm`, `CE DoP 013/014`), all offered `On request` and prefilling `#enquiry` | `technical`, `downloads`; **Certificates (5)** and **document `kind` role** **need a field** (currently in `sources[]` and `collected.json` `documents[]`, not in `downloads[]`) | Omit snapshot/table if `technical` is absent; omit Certificates block if none collected; unverified `null` cells show `—` (`unverified value omitted`), never raw `[PLACEHOLDER]` | Snapshot stacks 1-across on 390 px (2×2 from 761 px); technical table scrolls horizontally with sticky Property column; Files and Certificates stack cleanly |
| **See SensiTerre in person (`#showrooms`)** | Where can I see physical slabs and speak with an advisor? | Calm two-column distributor band stating Afoi Deli's role and listing **Peristeri** and **Kolonaki** with equal weight, verified addresses, clickable `tel:` numbers and links to each showroom page + `/showrooms/` | Shared showroom directory (`docs/design/pages/SHARED_COMPONENTS.md`) | Always present from shared showroom records | Stacks intro copy above two equal showroom cards |
| **Similar collections** *(omitted on pilot)* | What other similar collections exist? | Omitted on `florim-sensiterre` because the active catalogue currently holds 0 other tile collections (fixes the baseline's empty grid) | Other published collections sharing `category` (`tiles`) | **Omitted completely when count is 0**; when 1–2 exist, renders horizontal cards; when 3+, renders 4-across desktop / 2-across phone grid (per `docs/rules/design.md`) | 2-across grid when populated; omitted when empty |
| **Enquiry band (`#enquiry`)** | How do I request samples, documents or advice? | Untouched shared compact enquiry band; receives prefilled context chips from the opener, gallery lightbox, colour/surface/size explorer and document request links | Shared enquiry component + `enquiry.types` | Always available as a general collection enquiry | Shared responsive behaviour unchanged |

---

## 4. Search and answers

### Heading outline (excluding header and footer)

- `h1` SensiTerre
  - `h2` The collection (`Η συλλογή`)
  - `h2` Room photographs (`Φωτογραφίες χώρων`)
  - `h2` Colours and surfaces (`Χρώματα και επιφάνειες`)
    - `h3` Cotone *(active selected colour title inside the Selection Sheet; updates when another colour is chosen)*
  - `h2` Sizes, thicknesses and codes (`Μεγέθη, πάχη και κωδικοί`)
    - `h3` Complete manufacturer article code table (120 codes) (`Πλήρης πίνακας κωδικών κατασκευαστή (120 κωδικοί)`) *(accordion button; table inside panel is hidden visually until expanded, present in HTML)*
  - `h2` Decors and special pieces (`Διακοσμητικά και ειδικά τεμάχια`)
    - `h3` Decors (`Διακοσμητικά`)
      - `h4` Cubo · Intreccio · Modulo listello · Onda 5 · Onda 7 · Spina · Tappeto · Tavella e listello
    - `h3` Special pieces (`Ειδικά τεμάχια`)
      - `h4` L-Shaped Element · Skirting Board · Step
  - `h2` Technical specifications and files (`Τεχνικά στοιχεία και αρχεία`)
    - `h3` Full technical characteristics table (22 tests · 6 columns) (`Πλήρης πίνακας τεχνικών χαρακτηριστικών (22 δοκιμές · 6 στήλες)`) *(accordion button; table inside panel is hidden visually until expanded, present in HTML)*
    - `h3` Manufacturer files (`Αρχεία κατασκευαστή`)
    - `h3` Certificates (5) (`Πιστοποιήσεις (5)`)
  - `h2` See SensiTerre in person (`Δείτε το SensiTerre από κοντά`)
    - `h3` Peristeri (`Περιστέρι`)
    - `h3` Kolonaki (`Κολωνάκι`)
  - `h2` Ask about SensiTerre (`Ρωτήστε για το SensiTerre`) *(shared `#enquiry` band)*
  - `h2` *(visually hidden `.ad-sr`)* Your enquiry (`Το αίτημά σας`) *(shared `#enquiry` form heading)*

### Questions a visitor brings

| Visitor question | Where the page answers it | Record field(s) | In HTML before any script runs? | When the field is empty |
| --- | --- | --- | --- | --- |
| What is SensiTerre and who makes it? | Hero opener (`Florim · Tiles · Terracotta look`, `h1`, `summary`) and The collection (`intro`, `Manufacturer`, `Designer`, `Material`) | `name`, `brand` (`florim.json`), `category`, `sub`, `summary`, `intro`, `keyFacts[0]`; `material` *(needs a field)* | Yes | Unresolved identity keeps record in draft; empty optional facts (`Designer`, `Material`) are omitted |
| Who sells or distributes SensiTerre in Greece? | Hero opener distributor line, The collection distributor note, and See SensiTerre in person (`#showrooms`) | Shared business & showroom records (`SHARED_COMPONENTS.md`) | Yes | Always rendered from shared showroom directory |
| What does SensiTerre look like installed in rooms, and which tiles are shown? | Hero opener (`gallery-14.webp` + caption) and Room photographs (`#photos`, 51 views with `Shown` captions) | `media.hero`, `media.card`; **`media.gallery[]` & `shown[]`** *(needs a field; `#03`–`#51` drawn as dot-grid samples)* | Yes (all 51 items and their `shown` text are in the HTML) | Omit gallery section if no extra photographs exist; omit `Shown` caption when a photo has no recorded `shown` list |
| Which colours and surface textures exist? | Colours and surfaces (`#range`: 6 colour family groups, 16 slabs, close-up preview) and The collection (`Colours`) | `colours[]`, `colours[].group` *(needs sidecar)*, `material` | Yes (all 16 slabs and 6 families) | Single colour renders plainly without filter pills; unknown/unavailable colours show non-colour cues |
| Which surfaces suit floors, walls, wet areas or wall-only cladding? | Colours and surfaces (`Selection Sheet` scope line), Sizes matrix column sub-headers, The collection (`Applications`), Technical snapshot (`Slip resistance`) | `applications[]`, `surfaces[]`, `technical.rows` (DIN EN 16165); **per-surface `applications` scope** *(needs a field from `collected.json`)* | Yes | Show only collection-level `applications[]` and verified `technical.rows` without guessing per-surface scope |
| Which sizes and thicknesses are offered for each surface? | Sizes, thicknesses and codes (`#sizes` 9×6 matrix) and Colours and surfaces (`#range` live size list) | `formats`, `surfaces`, `thickness` | Yes (full 9×6 matrix visible in initial HTML) | Cells without a documented row display `—` (`not available`) with legend |
| What is the Florim article code for a specific colour, surface and size? | Colours and surfaces (`#range` interactive format rows) and Sizes, thicknesses and codes (`#sizes` 120-code accordion table) | `formats.<surface>[].codes.<colour>` | **Yes — all 120 codes are text inside the labelled HTML table before JS runs** (baseline had only 5 in HTML) | Omit code table disclosure if no codes exist; omit individual missing codes with `—` (never invent SKUs) |
| Which decors and special pieces (steps, skirtings, L-elements) match SensiTerre? | Decors and special pieces (`#products`), grouped into Decors (8) and Special pieces (3), each linked to its product page | Related `content/products/*.json` (`collection: "florim-sensiterre"`) | Yes | Omit empty sub-group; omit entire section when 0 related products exist |
| What are the ISO/DIN technical test results (water absorption, slip, frost, grout joint)? | Technical specifications and files (`#documents`): 4-metric snapshot + full 22-row × 6-column test table with PDF source citation | `technical.columns`, `technical.rows`, `technical.source` | Yes (both snapshot and full 22-row table inside disclosure) | Omit snapshot and accordion when `technical` is absent; omit unverified `null` values (`—`) rather than printing guesses |
| Where can I get the catalogue, technical sheet, LEED or CE declarations? | Technical specifications and files (`#documents`: Manufacturer files + Certificates) | `downloads[]`; **Certificates (5) & `kind`** *(needs a field from `sources[]` / `collected.json`)* | Yes | Omit missing files; render `On request` links to `#enquiry` when `file: null` |
| What is the price, stock, delivery time, or m² / pieces per box (packing)? | **Record cannot answer.** Prices, stock and delivery times are forbidden by site rules; packing was never collected. | None (`availability` is unknown; `packing` never collected) | Yes — the page explicitly prints the fixed rule sentence *"Availability is confirmed with your enquiry"* and omits prices, stock, delivery times and packing completely | Stays off the page; visitor uses `#enquiry` to confirm availability and project quantities |
| What is the deep abrasion value for 20 mm (ISO 10545-6) and the 6 withheld brick codes? | **Record cannot answer yet** (both flagged in `unknown[]` awaiting Florim confirmation). | `unknown[]` | Yes — 20 mm deep abrasion cell renders `—` (`unverified value omitted`), and the 120-code table note explicitly states that 6 brick codes are withheld pending manufacturer confirmation | Stays off the page until Florim confirms and the record is updated |

### Alternative text rules by image kind

| Picture kind | Alternative text rule | Example on SensiTerre |
| --- | --- | --- |
| **Hero & room photographs** (`media.hero`, `media.card`, `media.gallery[]`) | Describe the architectural space/scene and name the specific product, colour, size and surface documented for that photograph. Never invent room details or product names not supported by the maker's list. | `"A dining and living room under a timber ceiling, glazed to the garden, with an oval table, a green sofa and a floor in SensiTerre Sabbia 120x120 cm Matte"` |
| **Pending room photographs (`#03`–`#51` in proposal)** | Dot-grid placeholder carries `role="img"` and `aria-label` naming the pending state, sample status and maker image title (`Image pending · SAMPLE — FLORIM - SensiTerre - 01`). Once real images enter the record, each receives bilingual scene + product alt text written by Afoi Deli. | `"Image pending · SAMPLE — FLORIM - SensiTerre - 01"` |
| **Colour swatch slabs inside named buttons** (`colours[].swatch`) | Empty `alt=""` because each swatch sits inside a radio button whose visible text names the exact colour/texture (`Cotone`, `Sabbia Cannettato`), preventing duplicate screen-reader announcements. | `alt=""` |
| **Selected material close-up preview** (`material.<colour>.<surface>.src`) | Name the brand, collection, selected colour/texture and selected surface so the standalone preview conveys which finish is displayed. | `"Florim SensiTerre Sabbia Grana — Smart In&Out - R11 + PTV"` |
| **Decor & special piece product cards** (`product.media.card`) | Name the product model, shown colour/variant (when the image depicts a specific colour) and its product role/type; technical line drawings name the piece and its role without claiming a colour. | `"Cubo Cotone-Rosato-Mattone, decor"` / `"Step, step"` |
| **Icons inside labelled buttons or beside text** | Inline SVG icons take `aria-hidden="true" focusable="false"`. Icon-only buttons (`Previous`, `Next`, `Close`, `+` save) carry a descriptive localized `aria-label`. | `aria-label="Inspect photograph 1 of 51"` |

---

## 5. What changed from the page as it stands, and why

1. **Made collection identity & material explicit at the top (SEO/AEO fix):** Surfaced the record's `summary` (naming *porcelain stoneware / πορσελανάτο*, 6 colours and 4 surfaces) directly under `h1`, added `Tiles / Πλακάκια` to the opener kicker, and stated Afoi Deli's distributor role and the fixed availability sentence clearly near the top. Moved the 2-sentence `intro` into `#about` so nothing is repeated.
2. **Removed duplicate & unsorted thickness facts in `#about`:** Eliminated the redundant bullet (`6 mm, 9 mm και 20 mm`) above `Πάχος: 9 / 20 / 6 mm`, sorted thicknesses ascending (`6 mm · 9 mm · 20 mm` with a sub-note for `8,5 mm` Onda decors), clarified `6 colours (16 surface variants)`, added `Manufacturer` (`Florim S.p.A. SB`) and `Material`, and removed the duplicate `gallery-13.webp` from `#about` since it leads `#photos`.
3. **Added the 51-photograph Long Gallery (`#photos`, D-023):** Built a calm horizontal Row strip by default (keeping initial vertical height compact), paired with a `Row` / `Grid` switcher (progressive 12-item reveal in Grid so 51 photos never load or stack at once) and an accessible modal Lightbox (`←`/`→`/`Esc`) showing full uncropped images and Florim's `Shown` lists. The 49 unimported photographs are shown with the theme's dot-grid placeholder and `SAMPLE` / `ΔΕΙΓΜΑ` tags.
4. **Redesigned the Colour & Surface Explorer (`#range`) to be colour-first with zero initial slashes:** Grouped the 16 slabs under Florim's 6 colour families (`Cotone`, `Sabbia`, `Rosato`, `Mattone`, `Amaranto`, `Carbone`) with quick family filter pills and a reset button. All 16 documented swatches are clean and clickable at load (replacing the baseline's 8 diagonally crossed-out slabs). Added the previously unused material close-up preview (`material.<colour>.<surface>.src`), surface-use scope notes, interactive selectable Size/Code radio rows that attach the exact Florim article code to `#enquiry`, the Shortlist and the shareable URL (`?col=&sur=&code=`).
5. **Exposed the 9×6 Size Matrix directly and put all 120 Florim codes in initial HTML (`#sizes`, SEO/AEO fix):** Promoted the Sizes × Surfaces matrix out of an unselected tab into its own visible section with per-surface slip/use sub-headers, and added an accordion holding all 120 documented article codes in a semantic HTML table (baseline only rendered 5 of 120 codes in HTML).
6. **Grouped Products into Decors (8) and Special pieces (3) with card facts (`#products`):** Replaced the flat alphabetical mix (which hid `Step` inside `<details>`) with two clean role-based groups (`Decors`: 8 cards = 2 full desktop rows; `Special pieces`: 3 cards) and added each product's documented size, thickness and option count beneath a hairline.
7. **Upgraded Technical specifications & Showrooms (`#documents`, `#showrooms`):** Added a 4-metric technical snapshot above the 22-row accordion, replaced raw `[PLACEHOLDER]` on the unverified 20 mm abrasion cell with `—` + screen-reader note, added Florim's 5 collected LEED/CE certificates (`On request` → `#enquiry`), and expanded the bare 2-line Showrooms block into a balanced Peristeri & Kolonaki distributor band with verified addresses and phones.
8. **Omitted the empty `Similar collections` section:** Removed the empty grid and its dead link from `section-nav` (until another tile collection exists in the catalogue).
9. **Scoped CSS & existing-class note:** Nearly all proposal styling uses `.prop-*` classes. One existing-class descendant override was added in `proposal.css` — `.fb-collection--tile .fb-tile-opener__panel { gap: var(--space-3); }` — scoped strictly to `.fb-collection--tile` so no other page family is affected.

### Added labels (for owner approval)

| Location | Greek (`index.html`) | English (`en.html`) |
| --- | --- | --- |
| Opener distributor & availability line | `Διατίθεται στην Ελλάδα από τους Αφοί Δελή Ε.Ε. · Η διαθεσιμότητα επιβεβαιώνεται με το αίτημά σας.` | `Distributed in Greece by Afoi Deli Co. · Availability is confirmed with your enquiry.` |
| Opener hero caption | `Φωτογραφία: Δάπεδο — SensiTerre Sabbia 120x120 cm Matte` | `Photograph: Floor — SensiTerre Sabbia 120x120 cm Matte` |
| Section nav jumps | `Φωτογραφίες` · `Μεγέθη` · `Τεχνικά` | `Photographs` · `Sizes` · `Technical` |
| About distributor note | `Κατασκευαστής είναι η Florim S.p.A. SB (Fiorano Modenese, Ιταλία). Οι Αφοί Δελή Ε.Ε. διαθέτουν τη συλλογή στην Ελλάδα — δείτε πραγματικά δείγματα και επιφάνειες στα showrooms σε Περιστέρι και Κολωνάκι.` | `Florim S.p.A. SB (Fiorano Modenese, Italy) is the manufacturer. Afoi Deli Co. is the distributor in Greece — view physical slabs and request samples through our Peristeri and Kolonaki showrooms.` |
| About fact labels | `Κατασκευαστής` · `Υλικό` · `Πάχη` · `Προϊόντα και ειδικά τεμάχια` | `Manufacturer` · `Material` · `Thicknesses` · `Products & special pieces` |
| Gallery heading & controls | `51 φωτογραφίες` · `Φωτογραφίες χώρων` · `Εμφάνιση 12 ακόμη` · `Εμφάνιση όλων (51)` · `Στη φωτογραφία` · `Ερώτηση για αυτή τη φωτογραφία` | `51 photographs` · `Room photographs` · `Show 12 more` · `Show all 51` · `Shown` / `Shown in this photograph` · `Enquire about this photograph` |
| Explorer filters & actions | `Οικογένεια χρώματος` · `Όλα (16)` · `Επαναφορά επιλογής` · `Διαθέσιμα μεγέθη και κωδικοί` · `Επιλέξτε μέγεθος για να επισυναφθεί ο κωδικός Florim` · `Όλα τα τεκμηριωμένα μεγέθη` · `Ζητήστε δείγματα για την επιλογή` | `Colour family` · `All (16)` · `Reset selection` · `Available sizes and codes` · `Select a size to attach its Florim article code` · `All documented sizes` · `Request samples for selection` |
| Sizes & 120-code table | `9 μεγέθη · 3 πάχη · 120 κωδικοί` · `Μεγέθη, πάχη και κωδικοί` · `Πλήρης πίνακας κωδικών κατασκευαστή (120 κωδικοί)` · `Επιφάνεια & μέγεθος` · `Πάχος` | `9 sizes · 3 thicknesses · 120 codes` · `Sizes, thicknesses and codes` · `Complete manufacturer article code table (120 codes)` · `Surface & format` · `Thickness` |
| Products heading & groups | `Διακοσμητικά και ειδικά τεμάχια` · `Διακοσμητικά` · `Ειδικά τεμάχια` · `8 τεμάχια` · `3 τεμάχια` · `N επιλογές` | `Decors and special pieces` · `Decors` · `Special pieces` · `8 items` · `3 items` · `N options` |
| Technical snapshot & files | `Τεχνική τεκμηρίωση` · `Υδαταπορρόφηση` · `Ολισθηρότητα` · `Παγετός & θερμικό σοκ` · `Συνιστώμενος αρμός` · `Πλήρης πίνακας τεχνικών χαρακτηριστικών (22 δοκιμές · 6 στήλες)` · `Αρχεία κατασκευαστή` · `Πιστοποιήσεις (5)` · `Κατόπιν αιτήματος` | `Technical documentation` · `Water absorption` · `Slip resistance` · `Frost & thermal shock` · `Recommended joint` · `Full technical characteristics table (22 tests · 6 columns)` · `Manufacturer files` · `Certificates (5)` · `On request` |
| Showrooms band | `Δύο showrooms στην Αθήνα` · `Δείτε το SensiTerre από κοντά` · `Δείτε το showroom` | `Two showrooms in Athens` · `See SensiTerre in person` · `View showroom` |

---

## 6. Needs a field

| Needed information | Used in | Current state | Who states it |
| --- | --- | --- | --- |
| **Long room gallery list (`media.gallery[]`)** with image dimensions (`width`, `height`), bilingual `alt`, and `shown[]` references | `#photos` (49 additional room photos beyond `hero` and `card`) | 51 ambient photos and 46 `shown` lists are collected in `scraping/FLORIM/SENSITERRE/data/collected.json`, not yet in `content/collections/florim-sensiterre.json`; photo masters await picture-store decision (D-023) | Maker's documents (images + `shown` lists) and **Afoi Deli** (bilingual `alt` text and photo ordering) |
| **Hero & card `shown[]` structured field** | Hero opener caption & `#photos` `#01`/`#02` | `ImageRef.shown[]` already exists in the schema, currently empty on `florim-sensiterre.json` (`Sabbia 120x120 cm Matte` is noted only in `unknown[]`) | Maker's documents (via sidecar) |
| **Colour family heading (`colours[].group`)** | `#range` 6 colour family groups & filter pills | Field already exists in schema; collected in `collected.json` (`Cotone`, `Sabbia`, `Rosato`, `Mattone`, `Amaranto`, `Carbone`), omitted by sidecar | Maker's documents (via sidecar) |
| **Material (`material`)** | `#about` facts grid (`Fine porcelain stoneware` / `Γρες πορσελανάτο`) | Collected in `collected.json` (`articles[].productionType`); today only inside `summary` prose | Maker's documents (schema + digest change) |
| **Per-surface application scope (`surfaces[].applications` / `application_claims`)** | `#range` Selection Sheet scope line & `#sizes` column sub-headers (e.g. `Canneté: Wall only`) | 15 scoped statements collected in `collected.json` (`applications[]`); record currently holds one collection-wide `applications[]` list | Maker's documents (schema + digest change) |
| **Document role (`downloads[].kind`) and Certificates in `downloads[]`** | `#documents` separating `Manufacturer files` (catalogue, technical sheet) from `Certificates (5)` (3 LEED + 2 CE DoP) | Collected in `collected.json` (`documents[].kind`) and listed in `sources[]`, not carried into `downloads[]` | Maker's documents (schema + digest change) |
| **Technical snapshot summary mapping** | `#documents` 4-metric snapshot bar | Values exist inside `technical.rows[]` (`ISO 10545-3`, `DIN EN 16165`, `ISO 10545-12`/`9`, `Recommended joint`); Claude can derive them deterministically by ISO/DIN norm or add explicit snapshot keys | Derived from maker's `technical.rows[]` |
| **Product grouping key (Decors vs Special pieces)** | `#products` sub-groups | Derivable today from `product.type` (`Decor` vs trim/stair types) or an explicit `group` field | Derived from maker's product records |

---

## 7. Rules this changes

There is no lock file in `docs/locks/` for `tile-collection` yet. Relative to `docs/rules/design.md`, `docs/rules/accessibility.md` and `docs/design/SEO_MEDIA.md`, this proposal makes **one minor ratio departure** and **one scoped existing-class adjustment**:

1. **Lightbox stage aspect ratio (`docs/rules/design.md`, Imagery):** `design.md` defines fixed `aspect-*` tokens (`4:5`, `1:1`, `3:2`, `21:9`). Inside the modal gallery lightbox (`.prop-lightbox__stage`), this proposal uses `aspect-ratio: 4 / 3` with `object-fit: contain` (and `max-height: min(68svh, 580px)`) as a neutral bounding stage so both portrait (`2:3`, e.g. `gallery-13.webp`) and landscape (`3:2`, e.g. `gallery-14.webp`) room photographs display uncropped from ceiling to floor. If the owner prefers strictly `aspect-editorial` (`3:2`) or `aspect-gallery` (`4:5`) inside the lightbox, it is a one-line CSS change.
2. **Existing theme class override (`AGENTS.md`, The look):** `.fb-collection--tile .fb-tile-opener__panel { gap: var(--space-3); }` tightens spacing inside the tile opener panel to accommodate the added summary, distributor line and hero caption cleanly. Scoped to `.fb-collection--tile` only.
3. **Review-stage `null` technical cell (`docs/rules/content.md`):** The baseline pack prints `[PLACEHOLDER]` for the unverified 20 mm deep abrasion cell (`null`). This proposal renders `—` with screen-reader text (`unverified value omitted`), following `content.md` ("Unknown facts stay off the page") rather than exposing `[PLACEHOLDER]` in the table.

No other design, accessibility, content or search rule is changed.

---

## 8. Questions for the owner

1. **Extra collected facts (skipped previously in `TILE_COLLECTION.md`):** This proposal includes **material** (`Fine porcelain stoneware`), **per-surface uses** (specifically flagging `Canneté` as wall-only beside the sizes matrix and selector) and the **5 LEED / CE certificates** (`On request`), while leaving out **packing** (m² / pieces per box, never collected). Confirm which of these you want kept in the build?
2. **Gallery order and default mode:** Do you prefer the 51-photo gallery directly after **The collection** (as shown here, leading with photography while the sticky index jumps straight to Colours/Sizes/Products), or after **Colours and surfaces**? And is **Row** by default with a **Grid (12 + Load more)** toggle + **Lightbox** the right experience?
3. **Colour-first explorer behaviour:** When a visitor is viewing `Cotone` and clicks a surface offered only in `Cotone Grana` (such as `Smart In&Out - R11 + PTV`), the explorer keeps them in the `Cotone` colour family by switching to `Cotone Grana` and announcing the switch. Does this feel right, or would you rather disable incompatible surfaces until the user clicks a `Grana` swatch?
4. **Sizes matrix vs tabs:** Keeping the 9×6 `Sizes × Surfaces` matrix always visible below `Colours and surfaces` (with the 120-code table in a single disclosure right underneath) removes a tab click and makes the format architecture scannable immediately. Keep it always visible, or fold it back into a tab?
5. **Greek copy & added labels:** Confirm the wording of the added Greek and English labels listed in Section 5 (especially the distributor sentence and `Διακοσμητικά και ειδικά τεμάχια`).

---

## 9. Not checked

- **Real physical mobile device touch & momentum scrolling** (verified via headless Chrome at `390 px`, `820 px`, `1051 px` and `1440 px`, with zero horizontal overflow, but not physically swiped on iOS Safari or Android Chrome).
- **Screen-reader audio announcement** with VoiceOver / NVDA / TalkBack (ARIA roles, `aria-live="polite"`, `aria-modal`, heading outline, focus return on Escape and keyboard arrow navigation were verified in headless Chrome DOM/events, not heard through assistive technology).
- **Live WordPress integration & form email delivery** (tested via `npm run preview` standalone stand; live WP template rendering, SEOPress head tags, structured data output and `wp_mail` submission are part of Claude's build phase).
- **Actual 49 room photograph crops & aspect ratios** (`#03`–`#51` are drawn as dot-grid `SAMPLE` placeholders per D-023; focal points and portrait/landscape balance across all 51 images will need visual spot-checking once uploaded to the picture store).
- **What WAS checked in headless Chrome:** Full-page rendering at `1440 px` (EL & EN) and `390 px` (EL & EN); overflow checks at `390 px`, `820 px`, `1051 px` and `1440 px`; zero broken images and zero HTTP 4xx/5xx or JS errors; Gallery Row/Grid 12-item progressive reveal and Lightbox open/ArrowRight/Escape focus handling; Colour → Surface → Size/Code selection + URL query sync + `#enquiry` context-chip prefill; both accordions expanding cleanly; `prefers-reduced-motion: reduce` (`transitionDuration: 0s`); and JavaScript disabled (`51` gallery items, `16` slabs, `9` matrix rows, `120` article codes, `11` products and `22` technical test rows all present in initial HTML).
