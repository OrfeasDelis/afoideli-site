# Tile collection v2 · Florim SensiTerre

## 1. Summary

**tile-collection** · GPT (Codex) · 20 December 2026 · [SensiTerre](../../../../content/collections/florim-sensiterre.json)

> Design the v2 tile collection page.
>
> Rethink how the page works, not only how it looks.
>
> When selecting grana/rigatini etc i need the photos to also switch

Start with the tile in the room. Follow its caption to the exact article, change the texture and see the material change. Switch between a close view of the grain and a crop in the proportions of the selected size. Take the choice to a board, keep the code on the shortlist or ask for a sample.

| Phone · Greek | Phone · English |
| --- | --- |
| ![Phone, Greek](screens/phone-el.jpg) | ![Phone, English](screens/phone-en.jpg) |

![Desktop, Greek](screens/desktop-el.jpg)

### Try the design

Run `npm run preview` on this branch. Open the proposal in [Greek](http://localhost:3205/proposals/tile-collection/) or [English](http://localhost:3205/proposals/tile-collection/en.html). The PR's WordPress preview serves the existing theme. This folder contains the interactive SensiTerre example, with the shared v2 frame from main. The same layout is intended for every tile record at `/collections/<id>/` and `/en/collections/<id>/`.

| Detail | What to look for |
| --- | --- |
| [Sabbia on a phone](screens/chooser-el.jpg) | The six colours, tile, textures and surface choices fit together. |
| [Mattone Cannettato](screens/cannettato-el.jpg) | The ribs, 60 × 120 cm proportions and single remaining code change together. |
| [Florim I Filati](screens/i-filati-en.jpg) | 34 named colours, 102 codes. Filter by part of a name such as “Op Art”. No product section where there are no linked products. |
| [Kronos Rocks](screens/rocks-en.jpg) | Two swatches and 16 codes. No surface photos. Keep the printed metric and imperial sizes and the word “Grip”. |
| [WOW Design Icon](screens/icon-el.jpg) | Show the complete piece in Sand or Cotto. Both products have their own links and Save controls. The collection has no size matrix. The board accepts a visual reference only. The same rules cover all 55 WOW Design tile collections. |

## 2. The visitor

A homeowner recognises a floor in a photograph. An architect may already have the size and need to compare thicknesses and finishes. Both need to leave with an unambiguous choice.

The main action is **Request samples** for the selected article, or an information request where the maker's record offers no samples. Save keeps the exact reference. Add to board is for trying materials together. Someone still considering the whole collection can ask about it without choosing a code.

## 3. Sections, in reading order

| Section | Visitor's question | What appears and where it comes from | If absent | Phone |
| --- | --- | --- | --- | --- |
| Trail | Where am I? | Home, category, subcategory, collection from `category`, `sub`, `name` and their links | Skip a missing subcategory | Short trail above the name |
| Introduction | What is it and who made it? | Linked maker from `brand`, one `name`, localised `summary`, designer and other labelled `keyFacts`, `thickness` and collection-wide `applications` | Name, maker and summary remain publication requirements. Drop empty fact rows | Maker and name first, summary and facts below the room |
| Room gallery | Which article is shown? | Distinct `media.hero`, `card`, `portraits`, `wide`, `gallery[]` in order. Caption from each picture's `shown[]`. A resolved `code` selects the article, a `ref` opens its product | One picture needs no arrows or count. Keep printed words without a link if ambiguous. Omit an empty caption. Use the shared placeholder for a missing image | Full width. Swipe, use arrows or tap for the whole picture. Count before arrows |
| Page links | Can I go straight to sizes or ask a general question? | Existing sections and an enquiry link using this page's name, maker and `enquiry.types` | Drop missing destinations. Keep the collection question even on a short page | Links wrap. The question has its own line on a full index |
| Colours and tile | What would a different finish look like? | Named `colours[]` and `swatch`. Group only with complete `base` and `texture`. Picture from `material[colour][surface].src` then the chosen swatch. Labelled `surfaces[]` come from the size table | No palette without colours. A single option reads as a fact. Omit absent texture and surface controls. No picture means the dot grid and no board action | Selected name, palette, tile with board action, round textures, surface, sizes. Long palettes have a name filter |
| Sizes and codes | Which size, thickness and code match? | `formats` grouped by texture and surface, including row labels, notes and `formatLegend`. Read the chosen row or compare all colours by size | No table without rows. A question replaces an uncertain combination in comparison. A colour with no codes keeps its questions. No invented stock state | Six matching rows at a time then All sizes. Full comparison scrolls inside its labelled region with the size pinned |
| Actions | Can I keep or ask for this exact choice? | Use the checked article, dimensions, image, original chip and `enquiry.types`. The board chooser offers A and B. Use the existing shortlist and request band | Without a code omit article Save and article request. A picture alone can be added as a labelled visual reference | Board below tile. Shared two-button row in sizes, hidden in comparison |
| Products | Is there a matching decor or mosaic? | Related product `collection`, `slug`, `order`, `name`, `type`, `formats[0].thickness`, `media.card`, `imageMode`. Apply product-sheet exclusions before counting. First eight then the shared disclosure. Name links across the card, plus saves only that product | Omit missing facts. Placeholder if needed. No cards means no section or link | Two per row, four from 1051 px |
| Technical data and files | What has been tested and can I get the sheet? | `technical` table in a disclosure, then `downloads[]` with label, metadata and link or file-specific request | Keep unknown results distinct from blanks. Omit a missing part or the whole empty section | Stack title, disclosure and files. Pin the property when scrolling the table |
| Showrooms | Where can I see it? | Existing showroom link and the frame's two locations, from site settings | No implied local availability | Keep the shared arrangement |
| Enquiry | What will I be asking about? | Shared band with editable type. Collection uses page context and details. An article, unresolved cell or document uses its own reference. Preserve the visitor's message when changing subject | No item attachment for a collection. Omit unsupported actions | Open the same form and focus it |

### Selection and picture behaviour

- Open on a valid `col`, `sur`, `cod` link. Otherwise use the first room's first resolved collection article, then the first code, then the first colour. A bad article link gives a notice. Reset returns to the opening choice.
- Keep the texture when changing base if possible. Prefer the same size, thickness and surface, then size and thickness, then size, then the first valid option. Warn about a forced size or thickness change. The checked row and polite announcement identify the exact result. Expose only surfaces with codes in the current selection.
- Proportions uses the ratio of two explicit dimensions. It crops the source around its centre. It does not simulate the print at physical scale or predict a particular cut. Close-up enlarges the material. Omit the toggle for an ambiguous format. Show the whole isolated piece where there are no formats. Tapping the image always opens the uncropped source.
- In comparison keep the existing selection, allow one size filter and make each printed code a way back to its row. The same tables supply both views and remain readable without scripts. No duplicate table or fetched catalogue.
- Try **Sabbia → Grana → Smart In&Out → 60 × 120 cm → 20 mm**. Save, board and sample request should refer to **781549**. Change to Carbone. The new choice is **781494**, 9 mm, with a warning. A request for either file must replace the article. The general question must clear the file.

## 4. Search and answers

### Heading outline for SensiTerre

- H1 SensiTerre
  - H2 Χρώματα και υφές / Colours and textures, visually hidden. Use Χρώματα / Colours when ungrouped.
    - H3 Sabbia, follows the chosen colour
    - H3 Μεγέθη και κωδικοί / Sizes and codes
      - H4 Naturale, Grana, Rigatino and Cannettato, one per matrix, visible in comparison and without scripts
    - H3 Προσθήκη σε σύνθεση / Add to board, inside the closed dialog
  - H2 Προϊόντα / Products
    - H3 Cubo, Intreccio, Modulo listello, Onda 5, Onda 7, Spina, Tappeto and Tavella e listello, one per card
  - H2 Τεχνικά στοιχεία και αρχεία / Technical data and files
  - H2 Showrooms
  - H2 Το αίτημά σας / Your enquiry, followed by the shared form's visually hidden heading of the same name

Skip missing sections and their jump links. Keep the one collection name as H1 even for very long names.

### Answers in the initial document

| Visitor's question | Where to look | Source | In HTML before scripts? | If silent |
| --- | --- | --- | --- | --- |
| What is this and who makes it? | Trail, introduction and maker link | `category`, `sub`, `name`, `brand`, `summary` | Yes | Hold publication for missing essentials |
| What floor is pictured? | Caption, picture alternative and direct links | `media.*.shown[]`, `alt` | Yes | Describe the room only. Never assign a role without evidence |
| Who designed it? | Facts | `keyFacts` | Yes | Omit |
| What uses does the collection list? | Facts | `applications` | Yes | Omit |
| Is this particular finish right for my pool, wall or floor? | Ask about the collection or a selected code | No finish-specific uses collected | No claim. Question link in HTML | Ask the showroom |
| What colours, textures and surfaces exist? | Palette, legends, headings and tables | `colours`, `surfaces` | Yes | Keep the maker's names without inferred groups. Omit empty controls |
| How does this finish look? | Tile and viewer | `material`, `swatch` | Source images and opening selection yes. Switching uses script | Use swatch then placeholder. No synthetic finish |
| What sizes, thicknesses and codes match? | Facts, chosen row and comparison tables | `thickness`, `formats`, `surfaces` | Yes, all 120 pilot codes | Offer a question for an uncertain cell. Omit an empty matrix |
| Can I keep the choice or order a sample? | Tile board action and article actions | Article, original swatch, `enquiry.types` | Codes and form yes. Saving and board placement need script | Omit exact actions without a code. Offer information if samples are absent |
| Are there matching products or mosaics? | Linked product cards | Related product records | Yes | Omit |
| Which result belongs to which thickness? | Technical disclosure and labelled table | `technical` | Yes, 22 pilot rows | Preserve the source's qualifiers and missing cells. Omit absent table |
| Can I get the catalogue or technical sheet? | File rows | `downloads` | Yes | No file listing without a record. Request only where indicated |
| How many tiles are in a box? | Enquiry | Packing is outside part 1 | No quantity claim | Ask the showroom |
| How can I see it or ask about it? | Showrooms and request band | Shared locations, page identity and `enquiry.types` | Yes. The specific prefill is interactive | No promise that a sample is on display |

### Picture alternatives

- Room images use the reviewed local description of the room and a tile only when the maker identifies it. Keep the printed caption separate. The viewer repeats the same alternative.
- Slabs and texture chips have empty alternatives. Their radio labels carry the names. The selected image names the colour or base and texture. Append the printed surface only for its own distinct photograph. Changing an aspect ratio never changes the identity of the source.
- The board preview repeats the adjacent selection, so its alternative is empty. Product cards use the record's local description of the pictured item and finish. Keep the shared showroom alternatives. Icons next to words are decorative.

## 5. What changed from the page as it stands, and why

- The name and the room share the opening view. The maker is a direct route to the brand. Captions connect inspiration to a specific choice.
- The large picture, colour, texture, surface and available sizes form one selector. The crop makes a square and a long slab distinguishable even with the same swatch. Someone looking up a code can still open the full comparison.
- A long palette has its own text filter once there are more than eight choices. A small palette needs no search. A single available finish stays visible as text.
- The board action stays with the picture. The exact shortlist and sample actions stay with the code. A question about the whole collection sits beside the page links. Each document keeps its own request.
- Product names link directly to their sheets. The technical table gets the full width when opened. File rows keep their metadata and lose the repeated PDF badge.

### Added or repurposed wording

| Greek | English |
| --- | --- |
| Χρώματα · Μεγέθη · Προϊόντα · Τεχνικά στοιχεία | Colours · Sizes · Products · Technical data |
| Ρωτήστε για τη συλλογή | Ask about the collection |
| Χρώμα · Υφή · Επιφάνεια | Colour · Texture · Surface |
| Αναζήτηση χρώματος | Find a colour |
| Δεν βρέθηκε χρώμα. | No matching colour. |
| Αναλογίες · Κοντινό | Proportions · Close-up |
| Όλα τα μεγέθη · Λιγότερα μεγέθη | All sizes · Fewer sizes |
| Σύγκριση μεγεθών · Πίσω στην επιλογή · Επαναφορά | Compare sizes · Back to selection · Reset |
| Προσθήκη σε σύνθεση | Add to board |
| Σύνθεση Α · Σύνθεση Β | Board A · Board B |
| Οπτική αναφορά χωρίς κωδικό προϊόντος. | Visual reference without a product code. |
| Προστέθηκε στη σύνθεση A/B. | Added to board A/B. |
| Η σύνθεση είναι γεμάτη. | This board is full. |
| Δείτε τη σύνθεση · Κλείσιμο | View board · Close |
| Η επιλογή του συνδέσμου δεν βρέθηκε. Εμφανίζεται η αρχική επιλογή. | We couldn’t find the linked tile. The original selection is shown. |

Keep the existing bilingual Save, sample, file, comparison filter, changed-size warning and shared form strings.

## 6. Needs a field

**None.** [Lock part 1](../../../locks/tile-collection.md#1-what-to-collect) stays intact. The ratios come from existing size text, the search uses names and the two boards are browser state. No new maker or Afoi Deli fields, sample facts or SAMPLE / ΔΕΙΓΜΑ sections. Do not infer use by finish, packing, commercial availability or a missing article from an image.

## 7. Rules this changes

These are proposed changes to [the approved tile lock](../../../locks/tile-collection.md) for a later build. This PR changes no pins, policy, content, shared component or template. Numbers below refer to the lock.

| Rule | Proposed change and boundary |
| --- | --- |
| Approval notes, D-037, D-038 and §1 picture frames | Change the approved placement and framing of the selected tile and the room widths described under “Smallest side worth collecting”. The phone title precedes the tile. The tile has its own ground, proportions and close-up. The whole picture remains the link. Retain the source hierarchy, alt rule, loading ground, reduced motion and saved picture. No change to **what to collect**, minimum resolution, proof, sidecars, intro, documents or exclusions. |
| §2 D-125 and design rule “Product choices” | Allow a question about the **collection** in the page index, outside the introduction. Keep it as page context only. A collection never gets a Save plus, item attachment or enquiry chip. Article requests still carry the selected code and dimensions. File requests and questions about unknown cells retain their specific context. |
| §2 D-122, D-123 and D-124 | Keep the shared Save and enquiry pair in the sizes area. In compact mode let it follow the rows in flow. Use the existing bounded phone stickiness only on expansion where the frame permits. Hide it in comparison. Add to board moves to the picture and opens a separate A/B choice with the exact reference or a clearly labelled visual. The existing form, editable type, message, shortlist and card controls stay shared. |
| §2 rows 1–2 and opener grid | Trail joins the title column. Wide layout becomes text left and room right, 5 to 7 with an inset gutter from 761 px, replacing both image-first splits. On phones the identity comes before the room. Summary and labelled facts follow it. Keep 3:2 rooms on phones and wide screens and 4:5 on tablets. Bias the crop towards the floor, remove the corner mark from rooms and place the count before the arrows. Keep whole-screen viewers. |
| §2 row 2 and D-032 caption destination | A resolved room link now lands at the updated colour and picture at `#range` with script. Its underlying article URL still reaches `#sizes`. Preserve the maker's words, room order, first selection and direct product links. |
| §2 row 3 | Replace the scrolling, section-tracking strip with a static, shorter index that wraps on phones. Include the collection question even if fewer than two section links survive. |
| §2 row 4, slabs and rounds | Move the colour heading before the palette. Replace the fixed three/six slab layout with a flexible phone grid, four columns at intermediate widths and up to six on wide screens. For five to eight options on phones show the chosen name once, keeping radio labels. Above eight add a bounded, searchable palette with visible names. Keep 4:5 slabs and round textures, 44 px on phones and 52 instead of 64 px above. |
| §2 rows 4–5, D-038 tile frame | Replace fixed 4:5 cover and the half-screen phone cap with a full-width panel using `clamp(240px, 37svh, 390px)`, taller for isolated pieces. Keep it in view beside the controls from 761 px. Change the split to 5 to 7, then equal halves at 1051 px. The selected rectangle uses the printed ratio. Omit the shape choice if unclear. Comparison hides the picture. |
| §2 row 5 and “What may differ” | Instead of showing all the selected colour's surface groups together, select a valid surface first. A lone finish reads as text. No recorded surfaces means no finish control. Limit compact mode to six rows around the choice and disclose the rest. Move Compare alongside the size heading. Hide the palette and actions while comparing. Keep full, labelled HTML matrices, pinned column, size filter, 44 px rows, unknown-cell questions and no-script access. |
| §2 row 6 and shared parts | Retain square product cards, record order, exclusion rules, product count, first-eight disclosure and grid. Add the frame arrow to names and adjust caption spacing and weight. Keep the Save plus separate from the stretched name link. |
| §2 row 7 | Split heading and files 5 to 7 on wide screens. Expand the technical table across the page. Omit the second PDF badge when the format is already printed. Keep the pinned property, scroll region and original table. Rows 8–9, showrooms and shared enquiry, stay as built. |
| §3 headings, links and answers | The range H2 becomes visually hidden, with the selected colour as the visible H3. Add an H3 inside the board dialog and shorten index links. The collection question and visual board choice add routes to act. Preserve the one H1, facts and article coverage, maker and product links, bilingual short keys including `siz`, canonical policy, description, indexing and structured data. No new search claims. |
| §4 HTML, scripts and selection | Keep all evidence in the response. Scripts now filter colour names, crop to size, narrow surfaces, expand rows and place on A/B. The dialog's image is populated on demand. In WordPress use the existing Moodboards selection resolver at placement and retain its exact/visual distinction. Keep board contents in the browser. No new collection reads, cache variation or budget exception requested. |
| §4 D-121, D-126 and verification | Update gallery preload and image slot hints for the narrower room, smaller slabs, new rounds and larger tile stage. Re-measure those and the inherited product card hint at build time. Keep the store width rule, image priority, original viewer files, surface-specific source sets and separate saved swatch. Recheck the new DOM against the corpus before repinning. |
| Design rules for type, detail, imagery and layout | Use frame-sized long titles, tighter selection headings, sentence-case text controls, a small layer icon and a subtle edge shadow only on the proportional tile, as on a board. Allow variable image ratios and the contained, uncropped piece for an unformatted range. Keep Manrope, paper, ink, square edges and restrained motion. |
| Accessibility rules for links, focus and feedback | Card titles use an arrow at rest and underline on hover or focus. The image link shows focus on its enlarge mark and code controls use an inset ring. The colour filter narrows existing radios inline, with an empty-result message, separate from global combobox search. Board messages use a live text status. No change requested to the AA target, language, keyboard, touch, accessible labels or reduced motion. |

The build should scope these changes to the tile family. The original D-028/D-029 evidence, D-030 routing, D-031 metadata, D-033 request validation, D-034 preview coverage, D-035 language mapping, D-036 query vocabulary and D-126 chip rule still apply. Keep the current WordPress checks and remeasure the performance budgets on the built template.

## 8. Questions for the owner

No missing data or decision blocks review. The two choices worth trying are the proportional crop as the default and the general question beside the page links. Both are shown in the proposal.

## 9. Not checked

- **Checked locally.** Chromium in Greek and English at 320, 360, 390, 600, 760, 761, 768, 1024, 1050, 1051, 1280, 1440 and 1920 px for page overflow and selected actions where applicable. Interaction checks at 390 and 1440 on the four requested collections and Sant’Agostino Lunaris. On Lunaris, White Kry **CSALUNWK12** changes the article photograph and keeps the separate original White chip.
- **SensiTerre.** Tested colour, texture, surface, size, comparison filters, keyboard arrows and Escape, both viewers, reset, invalid and valid article links, language change, shortlist, board and request prefills. Checked reduced motion and both phone pages with scripts disabled. The technical table and all 120 codes remain in the document.
- **Family coverage.** Temporary renders of 148 tile records in both languages preserved colour IDs and all 5,165 code entries per language. Checked H1 count, table labels, image dimensions and alternatives, selection defaults and local section targets. Only the two SensiTerre pages belong in this folder.
- **Limits.** Screenshots used a local cache of the store originals. No live CDN speed or responsive derivative quality measurement. The preview pack has different coverage from WordPress. The saved pages use the current frame and local board store, with sending disabled. Did not check live delivery, server resolution of a saved board, every linked destination, a deployed import, performance or search validation. No physical iPhone, touch gestures, Safari, Firefox, assistive technology or full accessibility audit.
