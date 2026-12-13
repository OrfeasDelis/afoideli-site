# Tile collection · SensiTerre

## 1. Summary

**tile-collection** · Florim SensiTerre · GPT (Codex) · 13 December 2026
Owner request — “design the tile collection page”

Start with the room. Its floor caption takes you to Sabbia. If you already have a size in mind, choose **Σύγκριση μεγεθών** to see which colours, textures and thicknesses Florim lists for it. Choosing a code brings up that exact tile for a sample request.

[Opening view](screens/opener-el.jpg) · [Phone palette](screens/palette-el.jpg) · [60x120 cm comparison](screens/compare-el.jpg) · [Mattone Cannettato](screens/cannettato-el.jpg) · [Sample request](screens/enquiry-el.jpg)

| Phone, Greek | Phone, English |
| --- | --- |
| ![Phone, Greek](screens/phone-el.jpg) | ![Phone, English](screens/phone-en.jpg) |

![Desktop, Greek](screens/desktop-el.jpg)

Run `npm run preview` from the repository root. Open [Greek](http://localhost:3205/proposals/tile-collection/) or [English](http://localhost:3205/proposals/tile-collection/en.html). The WordPress Playground link on the pull request shows the existing theme. The design lives entirely in this folder.

## 2. The visitor

A homeowner might start with “Which tile is on that floor?” An architect might start with “Which 60x120 cm tiles come in 20 mm, and which article should I specify?” Both can reach the same selection.

The main action is **Request samples**. The introduction asks about the collection. The action under a size carries that exact article. The shortlist lets a visitor keep more than one choice.

## 3. Sections, in reading order

Field names below refer to [the collection](../../../../content/collections/florim-sensiterre.json) unless stated otherwise. The proposal uses the current review records. All copy and data edits for the build belong in Git.

| Section | Visitor question | Content and source | When missing | Phone |
| --- | --- | --- | --- | --- |
| Breadcrumb and introduction | What is this, who makes it and where does it fit? | Category and subcategory links from `category` and `sub`. `brand` links to Florim. `name`, a short edit of `summary`, designer from `keyFacts`, thickness from `facts`, collection uses from `applications`. Afoi Deli handles enquiries. | Hold for review if identity is unresolved. Omit absent facts. | The existing shorter path stays above the photograph. The name and facts follow it. |
| Room gallery, beside the introduction | What is on the floor? | `media.hero` then `media.card`. Both alt texts and the record's first evidence note identify Sabbia 120x120 cm Matte. The caption restores that choice. Full-size viewer, count, previous and next. More photographs need the gallery field below. | With one view omit controls. With none, omit the gallery or use a verified detail with its actual role. A failed asset uses the theme placeholder. | Swipe the row or use the arrows. Open either photo to see the entire frame. |
| Page links | Can I go straight to the specifications? | Links follow the sections present. | Remove links to absent sections. No empty similar-collections heading. | The theme's sticky row scrolls horizontally. |
| Colours and textures | Which combinations can I see? | Six base names from `colours[].name`, 16 actual colour and texture images from `colours[].swatch` and `material`. The unqualified names form the Naturale group from `summary` and the product finish groups. | Show a single value plainly. Leave an undocumented grouping flat. Mark a confirmed unavailable option explicitly. | Three slabs across and two rows. A detail link opens the full swatch. Larger screens carry the detail beside the table. |
| Sizes and codes | Which size, thickness, surface and article belong together? | Four tables group the cells in `formats[surface][].codes[colour]` by texture. `format`, `thickness` and `surfaces[].name` remain attached. The comparison filter uses the nine distinct printed sizes. | No code is inferred. Missing entries in an otherwise documented row invite a question. Empty groups drop out. | The selected tile needs three columns. Comparison keeps the size column pinned inside each named scrolling region. |
| Decors and special pieces | Which other items belong to the collection? | Eleven product records whose `collection` matches. Product `name`, `slug`, `type`, `formats[].thickness` and `media.card` or `gallery`. Eight decors first, then the step, skirting and L-shaped element. | Skip the section if empty. Use a linked name line for an item with no image. | Two cards across. Native disclosure for the last three. |
| Technical data and files | What did Florim test? Can I get the documents? | `technical.columns`, `technical.rows`, `technical.source`, and `downloads` labels, type, source and status. Both PDFs are available on request in this record. | Omit absent files or table. Keep printed dashes distinct from blank cells. No substitute for an unresolved value. | Native disclosure. The test property stays pinned. Each PDF request sits beside its title. |
| Showrooms and enquiry | Where can I see the material or request a sample? | Existing showroom link, shared enquiry band and `enquiry.types`. The selection uses the collection ID, colour ID, surface ID and article code. | A general collection enquiry remains possible. | The shared form opens when a request type is chosen. |

**Selection behaviour.** The opening image identifies Sabbia 120x120 cm Matte. Its corresponding Naturale entry is code 781531. The default and Reset use that entry. A colour change keeps the texture where it exists. If it does not, the first documented texture is shown. Within that texture, prefer the existing format, thickness and surface, then format and thickness, then format, then the first listed row. Display a notice when the size or thickness changes, with the exact selection repeated above the request action. Only a deliberate request adds a choice to the form.

**A useful acceptance case.** Select Sabbia Grana, Smart In&Out - R11 + PTV, 60x120 cm, 20 mm. The shortlist and sample form should carry **781549**. For the same size in Carbone Grana, the 20 mm cell asks a question. The 9 mm code is **781494**. The two must never be treated as interchangeable.

## 4. Search and answers

### Heading outline

- H1 SensiTerre
  - H2 Χρώματα και υφές / Colours and textures
    - H3 Current colour, initially Sabbia (selection view)
    - H3 Μεγέθη και κωδικοί / Sizes and codes
      - H4 Naturale, Grana, Rigatino, Cannettato (comparison and script-free views)
  - H2 Διακοσμητικά και ειδικά τεμάχια / Decors and special pieces
    - H3 Cubo, Intreccio, Tappeto, Spina, Modulo listello, Tavella e listello, Onda 5, Onda 7
    - H3 Step, Skirting Board, L-Shaped Element (inside the disclosure)
  - H2 Τεχνικά στοιχεία και αρχεία / Technical data and files
  - H2 Showrooms
  - H2 Ρωτήστε για το SensiTerre / Ask about SensiTerre
  - H2 Το αίτημά σας / Your enquiry (visually hidden form title)

### Answers in the initial document

| Visitor question | Where answered | Evidence | Before script? | If missing |
| --- | --- | --- | --- | --- |
| What is SensiTerre and who makes it? | Opener and path | `name`, `brand`, `category`, `summary` | Yes | Hold unresolved identity. |
| Which floor is pictured? | Caption and alt text | `media.hero.alt`, `media.card.alt`, `unknown[0]` | Yes | Omit the product association when unverified. |
| Who designed it? | Facts | `keyFacts` | Yes | Omit. |
| What uses does the collection list? | Facts | `applications` | Yes | Omit. |
| Is this particular finish right for my pool, wall or floor? | Ask the showroom | No scoped claim in the record | No claim | Seek advice. Never apply the collection list to every finish. |
| What colours and textures exist? | Palette and table headings | `colours`, `summary`, `material` | Yes | Use the maker's documented names. |
| Which sizes and thicknesses come in this finish? What is the code? | Size tables, including the comparison view | `surfaces`, `formats` | Yes, all 120 codes | Ask about a gap. The six disputed brick codes stay out. |
| Is there a matching decor, step or skirting? | Eleven linked products | Product `collection`, `name`, `type`, `slug`, `formats` | Yes | Omit empty groups. Individual product codes belong on the linked sheets. |
| Which result belongs to a given thickness? | Technical disclosure | `technical`, 22 rows and six test columns with the printed source | Yes | Preserve blank or unknown cells, including deep abrasion at 20 mm. |
| Can I download the catalogue or technical sheet? | Two PDF request links | `downloads[].status`, `file` | Yes | Supply a download only when the file is confirmed. |
| Can I save this tile or ask for a sample? | Collection and selected article actions, showroom and form | `enquiry.types`, `id`, selected code | Collection link and facts yes. Attaching the exact choice uses script. | Keep the collection contact route. |
| Can I order a specified box quantity? | No claim | Packing is absent | No | Leave it for an enquiry. |

### Pictures

- Room images describe the scene and the verified floor. Use the actual photograph's alt text in each language. Never apply this room's identification to later views without evidence.
- The six base swatches and the round textures have empty alternatives beside real labels. The enlarged detail identifies the selected colour and texture. The adjacent specification supplies the article facts.
- Product cut-outs and drawings name the item, kind and documented finish where present. The Onda 5 photograph uses the Carbone gallery entry. The card image filename suggests Carbone while its alt says Amaranto. Review the source pairing before building.
- Decorative images and logo images inside named links keep empty alternatives.

### Publication handoff

Preserve `/collections/florim-sensiterre/` and `/en/collections/florim-sensiterre/`, their separate language canonicals, reciprocal language links and related category, brand and product routes. Use the collection as the page entity. Keep the approved selection on the same URL with query parameters, outside the sitemap as a separate entity. Keep review pages out of indexing. Derive the title, description and representative photo from the approved identity, summary and hero. Metadata, publication status and structured data remain build work.

The preview uses its own paths to reopen a saved choice and the matching language. For WordPress, validate `col`, `sur` and `code` together against the current record. Resolve the file key or a size-and-thickness question against the collection on the server. Preserve the human-readable selection in the outgoing message. The preview demonstrates the chips and form fields. Server resolution and sending require the build.

## 5. What changed from the page as it stands, and why

- The photograph and a short material description share the opening view. The second room view sits in the same row. This removes a second facts block and its repeated thicknesses.
- Start with six base colours. A visitor can see which textures belong to each without a wall of crossed-out swatches. A size-first comparison uses the same four HTML tables.
- Keep supplier surface names separate from the four texture names. The terms Cannettato and Canneté identify different fields. Supplier dimensions retain their printed notation.
- A code is a selectable row in the short view and a return button in the comparison. Selection, shortlist and request share one article. Four missing 20 mm cells invite a question.
- The first eight product cards now show the eight decors together. The final three are grouped under the existing disclosure. Technical data and requests use a single column of ruled rows.
- The proposal scopes its CSS to the page and its sections, including the trail, section index, cards, tables and download links. It reuses the shared frame and form. The symbol fallback applies only to the theme's outgoing link mark.

### Wording for approval

| Greek | English |
| --- | --- |
| Πορσελανάτα πλακάκια εμπνευσμένα από τον πηλό, σε έξι ζεστές αποχρώσεις. | Porcelain stoneware tiles inspired by clay, in six warm colours. |
| Χρήσεις συλλογής · Δάπεδα · Τοίχοι · Πισίνες · Πάγκοι | Collection uses · Floors · Walls · Pools · Worktops |
| Δάπεδο · Sabbia 120x120 cm Matte | Floor · Sabbia 120x120 cm Matte |
| Φωτογραφίες της συλλογής / Προβολή φωτογραφίας | Collection photography / View photograph |
| Προηγούμενη φωτογραφία / Επόμενη φωτογραφία / Κλείσιμο | Previous photograph / Next photograph / Close |
| Χρώματα και υφές / Χρώμα / Υφή | Colours and textures / Colour / Texture |
| Λεπτομέρεια / Λεπτομέρεια υλικού / Επαναφορά | Material detail / Material detail / Reset |
| Σύγκριση μεγεθών / Μεγέθη και κωδικοί | Compare sizes / Sizes and codes |
| Μέγεθος / Όλα τα μεγέθη / Πάχος / Επιφάνεια / Κωδικός | Size / All sizes / Thickness / Surface / Code |
| Κωδικός · Χρώμα / Πίσω στην επιλογή | Code · Colour / Back to selection |
| Επιλέξτε κωδικό για να δείτε το αντίστοιχο πλακάκι. | Choose a code to view the corresponding tile. |
| Το μέγεθος ή το πάχος άλλαξε. Ελέγξτε τη νέα επιλογή πριν ζητήσετε δείγμα. | The size or thickness has changed. Check the new selection before requesting a sample. |
| Ρωτήστε μας | Ask us |
| Για άλλους συνδυασμούς μεγέθους, πάχους και επιφάνειας, ρωτήστε μας. | For other combinations of size, thickness and surface, ask us. |
| Διακοσμητικά και ειδικά τεμάχια / Εμφάνιση λιγότερων | Decors and special pieces / Show fewer |
| Τεχνικά στοιχεία / Ζητήστε το PDF / Αίτημα | Technical data / Request PDF / Enquiry |

## 6. Needs a field

| Information | Who supplies it | Build decision |
| --- | --- | --- |
| Ordered room gallery, dimensions, contextual alt text, rights and pictured items per photo | Florim images and product lists, checked and described by Afoi Deli | D-023 calls for all 51. The record currently exposes only two. Import the remaining 49, verify the 46 collected item associations, and avoid guessing the rest. Reserve dimensions, lazy-load later views and omit the pager for one photo. |
| Base colour and texture grouping across future makers | Manufacturer group headings and Afoi Deli review | Use stable group references, including the unqualified Naturale mapping. Never rely on splitting a manufacturer's names by spaces in production. |
| Explicit status for a missing combination | Manufacturer evidence | Distinguish a documented absence from a gap. The pilot treats unconfirmed combinations as questions. |
| Use by surface, if published | Florim's scoped application statements | Keep the scope from the collected source before giving advice by finish. |

No sample product facts were added. Packing, certificates as files and availability claims stay outside this proposal.

## 7. Rules this changes

None. There is no tile-collection lock on the starting revision. No theme, plugin, record or shared stylesheet changes.

## 8. Questions for the owner

- Is the pictured Sabbia tile the right default for this collection?
- Should a change in size or thickness keep the proposed notice, or require the visitor to pick a new row before asking for a sample?
- Should unconfirmed combinations continue to offer a direct question to the showroom?

## 9. Not checked

The two room photographs and all pictured products and swatches rendered from the current store's assets. The other 49 room views, live email, WordPress server validation, physical touch devices, Safari, Firefox, assistive technology and supplier re-verification remain untested. The Greek wording awaits approval. The proposal is a review of the design, with no claim of launch readiness.

Checked in Chromium at 320, 360, 390, 600, 760, 761, 840, 1024, 1050, 1051, 1100, 1280, 1440 and 1920 px in both languages. Checked keyboard selection, gallery arrows and Escape, reduced motion, resets, comparison, shortlist, language switching, document and sample prefill, and both languages without script. Verified each of the 120 code, colour, surface, size and thickness combinations against the record, all nine size filters, eleven product links and 22 technical rows. Automated accessibility spot checks covered the proposed content in the Greek selected view and English comparison. They do not establish full WCAG conformance.
