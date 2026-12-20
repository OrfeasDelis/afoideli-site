# Tiles · v2 design proposal

## Summary

**Family** `tile-category` · **Pilot** [Πλακάκια](index.html) / [Tiles](en.html), with Florim SensiTerre on [Terracotta](terracotta.html) · **Model** GPT-6, Codex · **20 December 2026** · from `main` at `b77bd12`.

> Design the v2 tiles category page.
>
> Rethink how the page works, not only how it looks.
>
> Every card is reached by a plain link, and a long list shows a first batch and a link to the next
>
> (`docs/rules/performance.md`), never the whole catalogue at once. Filters work without script as links or a form;
>
> a filtered address keeps the page's own canonical.

> Try something different with the feel banners, it seems too generic and predictable.

> No too abstract. I need something user friendly, yet unique, but with immediate call to action feel

**Choose a look.** Four real rooms lead directly to the matching collections. The black corner label names the look, shows the action and gives its result count before the visitor taps. After a selection, the chooser folds away and the results take its place. Compare the [opening screen](screens/opener-el.jpg), [Terracotta](screens/terracotta-el.jpg) and [Marble on a phone](screens/marble-en.jpg).

**Greek · desktop · 1440 px**

![Desktop, Greek](screens/desktop-el.jpg)

**Greek · phone · 390 px**

![Phone, Greek](screens/phone-el.jpg)

**English · phone · 390 px**

![Phone, English](screens/phone-en.jpg)

### A shorter tour

| Find a look | Narrow the choice | Check a piece |
| --- | --- | --- |
| [First screen · 1440](screens/opener-el.jpg) | [Terracotta · 1440](screens/terracotta-el.jpg) | [Mattone products · 1440](screens/products-el.jpg) |
| [Marble · 390](screens/marble-en.jpg) | [Florim and Mattone · 390](screens/filters-en.jpg) | [English Terracotta](terracotta-en.html) |

**Walk through the design.** From the repository root in Node 22 run `node docs/design/proposals/tile-category/review.js`. Open [Greek](http://127.0.0.1:3215/categories/tiles/), [English](http://127.0.0.1:3215/en/categories/tiles/), [Terracotta](http://127.0.0.1:3215/categories/tiles/terracotta/) or [Marble](http://127.0.0.1:3215/en/categories/tiles/marble/). Turn JavaScript off and reload to try the links and forms. The local reader prepares an index from the checkout once at startup. It uses the repository preview for shared assets and the approved #103 proposal for the SensiTerre collection. No installation, build step or external service for queries.

The 24 HTML files show the first pages. The ordinary `npm run preview` stand at `/proposals/tile-category/` can display them. Use the command above for filters, search, numbered pages and their no-script equivalents. The automated WordPress preview still shows the existing theme.

## The visitor

An architect with a material in mind can start with a look and compare rooms. Someone holding a reference can enter the range, maker, piece or exact article code immediately. **The main action is to open the matching collection or piece.** Save and Moodboards stay with individual pieces.

The questions are which looks and makers are here, how broad the choice is, what comes in a specific finish and size, which article a code identifies, how to keep a choice and where to see it in person. The design keeps these answers close to the decision they support.

## Sections, in reading order

The v2 frame surrounds the same main element on every route. The proportions, Manrope, paper ground, fine rules, black actions, warm photography and small maker labels follow the frame, #103 and #109. The catalogue itself starts with a working index. No campaign image pushes the first choices off a phone.

| Section | Visitor's question | What appears and its source | If absent | Phone |
| --- | --- | --- | --- | --- |
| Trail | Where am I? | Home, `tiles` and the current `subs[].label` from `content/taxonomy/categories.json`. The current term is text. | No look on All. No route without a populated term. | Home and Tiles on one line. The look moves to the heading. |
| Heading and totals | What can I find here? | One category heading with the full look name when relevant. Count distinct collection and product IDs and distinct `brand` values in this language and scope. The maker count leads to the directory. | Zero is a real count. An empty look has no link or page. | Look below the heading, counts below both. |
| Name or code | Do you have this reference? | GET field `q` tests `formats…codes`, maker `name`, collection `name` and product `name`. | No speculative matches for a missing code. An empty result offers the other list or Clear all. | Full width above the look choices, submit arrow and Enter. |
| Looks | Which look do I want and how many collections will I see? | Four room links with a direct action and a count, then the remaining named links. Read `subs[].short` or `label`, `id`, collection `sub`, distinct IDs and member `media.card`. Use the same routes as the Feel menu. | Omit empty looks. Keep the link without a photo if none exists. | Two by two, then a single control for the remaining looks. Collapse the chooser on arrival at a selected look. |
| Views and controls | Rooms or pieces? How much can I compare? | Collections and Products links become tabs. Maker, colour, surface, size, Filters and the grid controls follow. The scope determines what is offered. | Omit Products on Bricklane and any group with fewer than two values. Hide grid controls without script. | One Filters entry, one size toggle. The bar returns on upward scroll. |
| Inline choices and applied filters | Which combinations work? | One group, checkboxes, counts, option search where useful, Show results, removable choices and Clear all. The evidence is in the rows described below. | Omit unknown values. Keep a way to undo a zero result. A failed enhanced request leaves the cards and retry link in place. | In the flow, with the same four groups, no full-screen layer. |
| Collections | What does this look like installed? | `media.card`, separate maker link from `brand`, range link from `slug`, `name`, distinct colour bases and sizes, else piece count. Show the full local `summary` when the card is at least 360 px wide. A code hit shows the matching row in place of broad counts. | Dot grid for a missing image. Omit unknown copy and counts. | Two square rooms, or one large card by choice. |
| Products | Which separate piece can I use? | Product `media.card`, `name`, `brand`, parent `collection`, `slug`, `type`, sizes and thickness. One chosen colour or exact code can show the corresponding `finishes[].image` in `gallery`. Save uses the shared list. A pictured finish offers Add to board. | Omit missing facts. Where other finishes have photos but this one lacks one, show Image pending. No image to place means no board action. Save still works. | Two squares. The plus sits on the picture. The board action has its own line. |
| End of each list | Is there more? | A real next link and progress from the slice and list total. Page size 24 per list. | No link after the last page. No progress for a single page. | Same count, one centred action. |
| Maker directory | Who produces these tiles? | Distinct `brand` IDs and `content/brands/*.json` names link to the corresponding profiles, in the page language. | Only makers represented in this scope. | Wraps below the results. |
| Showroom help | Where can I see the material? | `content/site/settings.json` → `assist.title` and `assist.body`, then the showroom enquiry link. | Suppress missing or production placeholder copy. Keep the link. | Stacked above the frame's two showrooms. |
| Board chooser, on request | Where should this go? | The pictured piece, collection, finish and code if known. Board A or B writes through the frame's Moodboards store. The link opens Moodboards. | Hide without a usable image or board service. A full board reports its state. | Native dialog with close, Escape and return focus. |

### From a room to its collections

Use the first four populated looks in taxonomy order for the four photographs. Each is one ordinary link. The photograph, corner label, count and arrow all open the same look. No hover, preview step, carousel or confirmation is needed. A visitor can go directly from Terracotta to SensiTerre in two taps.

| Opening choice | Action in Greek | Action in English | Example room from `media.card` |
| --- | --- | --- | --- |
| Πέτρα / Stone | Δείτε 34 συλλογές | View 34 collections | Kronos Carrière du Kronos, stone floor beneath a dining table |
| Μάρμαρο / Marble | Δείτε 13 συλλογές | View 13 collections | Florim B&W_Marble, veined wall behind the washbasin |
| Terracotta | Δείτε 4 συλλογές | View 4 collections | Provenza Fornace Provenza, terracotta floor and screens |
| Ξύλο / Wood | Δείτε 5 συλλογές | View 5 collections | Kronos Wood Side, timber-look planks in a bathroom |

- **All tiles.** The four links sit side by side on desktop and in two rows of two on a phone. Keep the next seven as direct text links. At phone widths the button marked “7 more looks” reveals them together with their collection counts. Without script they are already visible. The number of additional looks follows the taxonomy. Omit the button if all populated looks already fit.
- **After choosing.** Open the clean look URL in the corresponding language. A choice promising collections takes priority over a remembered Products view. Present the matched list immediately under the toolbar. On look pages, filtered responses and later list pages the same links sit inside a native disclosure. Use Change look to switch or All tiles to return immediately. Reopening the chooser identifies the current look and links straight to its collections.
- **Keyboard and touch.** Every link is a single Tab stop. Enter, click or one tap follows it. Left, right, Home and End move among visible links with script. Escape returns focus to the control that opened the choices. Hover and focus reinforce the action. The picture never carries essential text.
- **Data.** Membership always comes from the record's `sub`. Each number counts distinct collection IDs for the whole look in the current language. It excludes products and ignores any selection in the list below. The four named photo choices are review crops within the corresponding look. A missing choice falls back to the first pictured member in listing order, then a labelled link without a picture. This leaves D-096 result order untouched.

### Catalogue evidence

| Scope | Collections | Products | Scope | Collections | Products |
| --- | ---: | ---: | --- | ---: | ---: |
| All | 148 | 357 | Metal | 4 | 11 |
| Stone | 34 | 94 | Terrazzo | 2 | 1 |
| Marble | 13 | 44 | Decorative | 4 | 13 |
| Terracotta | 4 | 13 | Patterned | 1 | 6 |
| Wood | 5 | 17 | Artistic | 2 | 2 |
| Concrete | 13 | 61 | Bricklane | 1 | 0 |

Both languages use the same review set. All includes 65 collections and 95 pieces without an assigned look. Wallpaper has no collection and returns 404. The six makers are Ceramica Sant'Agostino, Florim, Kronos, Mutina, Provenza and WOW Design. The counts come from the records on this branch. Production must count the posts actually published for each language.

- **Eligibility.** Start with `category = tiles` and an existing slug. For products require a matching parent collection and a product sheet. Follow the [product-sheet exclusions](../../../locks/product-sheet.md). Count each surviving decor, mosaic or individual piece once. Never expand colours, article rows or removed special pieces into product cards.
- **Order.** D-096 for the scope, rotating makers for ranges and parent collections for pieces, using the record order and tie breaks. Unpictured cards follow pictured ones. A query keeps the relative order of the surviving cards. SensiTerre gets no pinned position.
- **Compatibility.** A collection row uses its surface key, `surfaces[].name`, `format` and the colour IDs in that row's `codes` matched to `colours[].base` or `.name`. A piece uses its own `formats[].codes`, `finishes[].name` and `.group`, excluding separate finishes. The alternative surface comes from the Surface or Finish key fact. Ignore long descriptive sentences. Use record translations, then the record fallback. Size key facts fill a gap only where there is no format row. A lone colour with no row cannot acquire a size from another colour.
- **Grouping.** Combine alternatives in one group with OR. Require every selected group on the same row. Group equivalent centimetre sizes only for discovery. Preserve axes, meaningful decimals, tolerances, other units, compound text and the original article values. Counts beside a checkbox refer to distinct cards across both lists compatible with the other groups. Applied totals distinguish collections and products. The heading always describes the unfiltered scope.
- **Interaction.** A GET submission applies a group and preserves earlier choices. With script, selections can be staged across groups and option pages before Show results. The submitted URL is authoritative. The grid density stays in the tab session. The last view applies on a fresh visit, with explicit look links and single-list results taking priority. Switching looks starts a new scope.

## Search and answers

### Heading outline inside main

1. `h1` Πλακάκια / Tiles, including the full current look when present.
2. `h2` Φίλτρα / Filters, only in a requested chooser. The group is a fieldset with a visually hidden legend.
3. `h2` Συλλογές / Collections, visually hidden when tabs are enhanced, followed by an `h3` for each range in this slice.
4. `h2` Προϊόντα / Products and its `h3` piece names, on scopes with products. Same heading treatment. The inactive panel remains in the first HTML. A later page has only the requested list.
5. `h2` Εργοστάσια / Brands.
6. `h2` Δείτε τα υλικά από κοντά / See the materials in person.
7. `h2` Προσθήκη σε πίνακα / Add to board, hidden inside the closed chooser until requested.

The trail, look index, views and shortcuts are named navigation regions. The short explanation of rooms versus pieces is an accessible description of the views on All. The scope, cards, links and look names arrive in HTML. The chooser can open and close without script on look and result pages.

### What the HTML can answer

| Question | Where | Evidence | Before script? | If unknown |
| --- | --- | --- | --- | --- |
| What is here, how many ranges and how many pieces? | Trail, heading, totals, section names | Category and look terms, distinct IDs of eligible records | Yes, scope totals even on a filtered request | No empty look. Zero pieces is explicit. |
| Which looks and makers can I browse? | Named look index with collection totals, maker count, directory and maker links | `subs`, `sub`, `brand`, brand name | Yes, all populated look names and all six makers on All | Unclassified entries stay on All. No empty terms. |
| What does it look like in a room? | Range grid | `media.card`, `summary` | Yes, on each linked batch | Dot grid or omitted summary |
| Which range or piece matches my name or code? | Search form, result links and matching lines | Brand, collection and piece names, full values of `formats…codes` | Yes, in the GET response | Clear the search, or follow the other list. Never guess a code. |
| Which colours, sizes and surfaces go together? | Choices, result counts, exact row, then the linked range or sheet | The compatible rows above, with key facts as fallback | Yes, the requested group and results are HTML. The full matrix belongs on the destination. | No inferred match. Suppress unsupported groups. |
| Which piece, finish and thickness is this? | Product caption, selected image and sheet | `type`, `finishes`, `formats`, `thickness`, `gallery`, `keyFacts` | Yes, on this batch or a filtered response | Omit the missing value, keep the link. |
| How do I reach more or compare choices? | Progress, next link, sibling lists | Scope, filtered totals and list positions | Yes for lists and links. Density changes require script. | At the end, omit the next link. |
| Can I keep this piece? | Product plus and pictured finish's board action | Record ID, site path, photograph, identified finish and exact code if known | The product link works without script. Personal actions need the browser stores. | Hide unsupported actions. No collection plus. |
| Can I order it and when? | Product or collection enquiry | No availability evidence in this family | No | Make no supply, price or delivery claim. |
| Where can I see it? | Assistance band and showrooms | `settings.assist` and shared showroom records | Yes | Retain the contact route. |

### References to try

Names ignore case and accents. An exact code takes precedence over a name in the current scope. Trim surrounding spaces and match the complete reference, preserving punctuation and leading zeroes. The checkout has 5,165 collection code cells and 1,756 product code cells, with 6,904 distinct codes. Seventeen repeat. Return each matching card once, even when two makers use the same code. Keep both list counts visible when a code crosses lists.

| Input | Expected result |
| --- | --- |
| Terracotta → Florim → Mattone | SensiTerre and five matching standalone pieces. The range itself has six colour bases, nine sizes and eight piece pages. |
| [781549](http://127.0.0.1:3215/en/categories/tiles/?q=781549) | Range link ending in `/collections/florim-sensiterre/?col=sabbia-grana&sur=smart-in-out-r11-ptv&cod=781549#sizes`. A format row belongs to its collection. |
| [787177](http://127.0.0.1:3215/categories/tiles/?q=787177) | Onda 5, Mattone, Matte Silk. Link to `/products/florim-sensiterre-onda-5/?cod=787177#sheet`. Save and the board layer keep the exact article. |
| [BL001](http://127.0.0.1:3215/categories/tiles/?q=BL001) | Kronos Block and Carrière du Kronos. Keep both links. |
| [128206](http://127.0.0.1:3215/en/categories/tiles/?q=128206) | WOW Design matches in both lists. A collection hit cannot hide a separate product hit. |

**Picture alternatives.** Use the local `media.card.alt` for the room or piece, describing what is shown. For a known finish use the piece, colour and surface in page language. Repeat neither a caption nor a filename on decorative images. The four navigation photos use empty alternatives. Each shares a link with its visible look name and action, so the destination is announced once. Option swatches and the board thumbnail likewise repeat adjacent words. The dot grid has a visible Image pending label. Shared logos and showroom photographs keep the frame's alternatives.

**Publication handoff.** The preview models clean relative canonicals for checking navigation. Build the production head from the published terms and counts. Keep the existing category and look titles, the list name and page number for later pages, a factual description naming counts and makers, the clean self-canonical for each path, paired Greek and English pages where both exist, and Greek as x-default. Never give a query, picker or board its own index entry. Retain staging robots restrictions. Include eligible category and populated look URLs in the site sitemap. Keep `CollectionPage`, `BreadcrumbList` and a collection `ItemList` for the visible slice, with absolute positions and total length. Omit a collection list where there are no collection links. No product schema, FAQ, offer, rating or hidden inventory. Validate the built output separately.

## What changed from the page as it stands, and why

- Four rooms put the decision beside the image. An ink corner label tells the visitor exactly what opens. The count belongs to that look. The secondary links keep the rest of the taxonomy within reach.
- Counts explain the scope next to the heading. The maker count takes the visitor straight to six profiles on All. Each room retains a separate maker link.
- The name and code field is always within reach at the start. A reference can bypass the visual browse entirely. A shared code gives a choice of correctly named destinations.
- Larger room crops at desktop width and two compact square cards on a phone keep adjacent ranges comparable. A visitor can enlarge a piece without losing their other view's density.
- The filter panel opens next to the results. A visitor can see the effect on both lists before applying, remove just one choice, or use ordinary links and forms without script.
- A plus saves a product. Add to board shows the pictured finish and asks which board to use. Only an unambiguous article adds an exact reference. An image without a confirmed article remains a labelled visual reference.

### Local wording for approval

The table includes visible words, action names, feedback and accessible descriptions. Terms, short look names, makers, article values and shared frame strings remain record or site copy.

| Ελληνικά | English |
| --- | --- |
| Διαδρομή πλοήγησης · Αρχική · Πλακάκια | Breadcrumb · Home · Tiles |
| Πλακάκια ανά όψη · Επιλέξτε όψη | Tiles by look · Choose a look |
| Δείτε 1 συλλογή / Δείτε Ν συλλογές | View 1 collection / View N collections |
| 1 ακόμη όψη / Ν ακόμη όψεις | 1 more look / N more looks |
| Αλλαγή όψης · Όλα τα πλακάκια · Στις συλλογές | Change look · All tiles · Go to collections |
| Προβολή καταλόγου · Συλλογές · Προϊόντα | Catalogue view · Collections · Products |
| Δείτε τα πλακάκια σε χώρους στις Συλλογές. Στα Προϊόντα θα βρείτε ντεκόρ, ψηφίδες και μεμονωμένα τεμάχια. | Browse Collections to see tiles in rooms. Open Products for decors, mosaics and individual pieces. |
| 1 συλλογή / Ν συλλογές και 1 προϊόν / Ν προϊόντα από 1 εργοστάσιο / Ν εργοστάσια | 1 collection / N collections and 1 product / N products from 1 brand / N brands |
| Όνομα ή κωδικός · Αναζήτηση | Name or code · Search |
| Φίλτρα · Εργοστάσιο · Χρώμα · Επιφάνεια · Διάσταση | Filters · Brand · Colour · Surface · Size |
| Αναζήτηση στις επιλογές · Δεν βρέθηκαν επιλογές. | Search options · No options found. |
| Προηγούμενες · Επόμενες επιλογές · Εμφάνιση | Previous · More options · Show results |
| Καθαρισμός · Αφαίρεση · Κλείσιμο | Clear all · Remove · Close |
| Δεν βρέθηκαν αποτελέσματα για αυτές τις επιλογές. | No results for this selection. |
| Η φόρτωση δεν ολοκληρώθηκε. Δοκιμάστε ξανά. | Could not load results. Please try again. |
| Μεγαλύτερες κάρτες · Μικρότερες κάρτες · Στήλες | Larger cards · Smaller cards · Columns |
| χρώμα / χρώματα · διάσταση / διαστάσεις · Εικόνα σε αναμονή | colour / colours · size / sizes · Image pending |
| Περισσότερες συλλογές · Περισσότερα προϊόντα · Ν από Μ · σελίδα | More collections · More products · N of M · page |
| Εργοστάσια · Κλείστε ραντεβού | Brands · Book a visit |
| Προσθήκη στη λίστα επιλογών · Προσθήκη σε πίνακα | Add to shortlist · Add to board |
| Πίνακας Α · Πίνακας Β · Moodboards | Board A · Board B · Moodboards |
| Προστέθηκε στον πίνακα A/B. · Ο πίνακας είναι γεμάτος. | Added to board A/B. · This board is full. |

## Needs a field

None. All four room photographs come from existing tile collections. The `rooms` map in [review.js](review.js) identifies the review selections. New looks work from the existing taxonomy and records.

## Rules this changes

The following is a request to revise the approved [tile-category lock](../../../locks/tile-category.md) and [specification](../../pages/TILE_CATEGORY.md) at build time. This proposal changes no lock, mapping, record or shared file.

| Approved part | Proposed change and boundary |
| --- | --- |
| Opening table and approval notes, D-093 to D-099, D-105 | The older Records line and historic link counts use 551 products. The current surviving sheets give 357. Terracotta → Florim → Mattone now yields one collection and five pieces. Keep the 11 populated routes per language, All membership, D-095 order and D-096 rotation. The full review uses this checkout instead of the smaller WordPress preview import. |
| §1 Facts, maker and search | Read the brand profile path alongside the name. The name field gains exact lookup of existing code values and evidence for the matched article link. Show the matched row on an exact result. Do not assign new product IDs or expose a speculative combination. Surface names, support for missing values and relationships remain D-094 and D-123. |
| §1 Pictures and choices | Reuse four collection room photos as navigation links. Keep chart swatches in the colour filter. An exact code can select a finish image just like a colour. The board preview repeats the identified image, separate from the record's card and social photo. No new photography or documents. |
| §2.1–2.2 Trail and identity | On a phone the trail stops visually at Tiles. The look remains in the heading. Add scope counts, maker jump and visible query. Grid controls move into the toolbar. |
| §2.3 Looks and variation table | Replace the single row and overflow chevron with four leading room links and a second group of named links. The first four follow taxonomy order, independent of the four featured menu choices. Keep all populated destinations and D-131 paths. Use an action with a live collection count on each leading link. On a phone, disclose the remaining choices together. After a selection the chooser is compact and All tiles stays visible. On the root, All is already the active scope. |
| §2.4 and §2.7 Views, visibility and sheet | Replace the right drawer, scrim and full-screen phone dialog with one inline group before the lists. Move the query out of the sheet. Use ordinary anchors and GET forms. Enter submits the query. A wide screen gets the four offered shortcuts, smaller screens get one Filters entry with the same choices inside. This qualifies D-093 and the shortcut wording of D-123. Maintain applied count, chips, upward recall, focus, cancellation of stale responses, retry, session view and compatible formats under D-122–124. |
| §2.5–2.6 Lists, frames and starting columns | Default 2 below 761, 3 at 761–1050 and 4 from 1051, including 1320 and wider. Keep that grid even for a sparse look. No stretch to fill a row. Density is 1–2 on phones and 2–7 as width allows elsewhere, per view and breakpoint. Use 24 per list instead of a separate visual 8/12 minimum and row rounding. Room ratios, 8% product inset, context cover, 360 px summary threshold, touch targets and placeholder remain. |
| §2 Product choices, D-125, and shared parts | The room's stretched range link excludes a separately focusable maker profile. A range remains link-only. A picture-backed product gains an explicit board action beside the existing Save behaviour, with a board destination dialog only. No card preview dialog. Reuse shared storage and keep personal data in the browser. |
| §2.8 and section order | Add the linked maker directory after the lists. Keep the shared assistance copy, link and footer after it. The optional board dialog follows the band in document order. |
| §3 Outline, answers and links | Move the optional Filters heading before the lists. Add the directory, optional dialog heading, name and code answers, linked brands and explicit scope counts. The visible batch and linked pages replace the historical all-at-once link totals. Page titles keep the list and page number on later pages. The prototype uses a compact separator. Preserve the published metadata pattern and social image policy. |
| §3 Canonical, indexing and navigation | Replace “filters never in an address” and the script requirement. GET makes the filtered selection shareable. Tabs can record the view. Grid size remains local. Strip all query and fragment state from the canonical, retaining the exact category, look or numbered path. Continue omitting queries from the sitemap. Retain the publication stage and empty-look rules. |
| §4 Reads, first HTML and on demand | At import, make existing codes, row references, brand paths, scope totals, per-look counts and up to four room photos available through the listing mapping. Include the query, look links, maker directory and optional board shell in the first HTML. Replace the closed sheet with an inline chooser on request. Request up to 48 options instead of 200. Return a selected photo only in the relevant answer. Preserve the 24-card limit, independent plain pagination, same-row counts and empty-state fallbacks. |
| §4 Pictures, D-121 | Default card widths are approximately 169 / 223 / 314 px at 390 / 768 / 1440. Update the slot sizes and matching preload in the build. Prioritise the first card of the requested view, normally the first collection. Other cards use lazy loading with auto sizes. Wide room photographs need enough source pixels for a portrait crop. The four navigation photos reserve space and request responsive derivatives. They stay lazy, including inside the closed chooser. Reuse real available widths and each record's own position in production. |
| §4 Caches and verification | Keep category budgets, listing-table fallback, catalogue versioning and invalidation on import or retirement. Include scope, language, selection, view, page and response type in cache keys. Extend build checks to cover both new GET paths and the existing enhanced behaviour. No budget exception. |

### Shared rules affected

- **Design.** The result grid above supersedes the generic listing counts in `docs/rules/design.md`. The four look links are a distinct navigation treatment with shallow landscape or near-square crops and a solid ink label in one corner. These depart from the standard card ratios and the usual placement of dark actions. Use real photography and paper text on ink. Keep the look labels in sentence case, with an arrow and an explicit action. Reserve the plus for Save. Keep the shared header, menu, global search, assistance and footer unchanged.
- **Accessibility.** The owner's maker link changes the single focus stop for collections in `docs/rules/accessibility.md`. Use sibling links, never nested anchors. Products can have an additional board stop. The local query is a labelled search form with explicit submission. The shared search retains its combobox. Filter shortcuts are links with expanded state when enhanced. The inline region has no focus trap. Escape closes it and restores focus. Use checkboxes for multiple choices. Current, hover and focus cues identify active tabs, groups, look links and card titles where continuous underlining is absent. The actual board dialog remains modal.
- **Performance and search.** The arbitrary-filter URL prohibition in `docs/rules/performance.md` yields to GET links and forms and D-124. They provide useful navigation while the canonical remains clean. Keep plain links and the visible evidence required by `docs/design/SEO_MEDIA.md`. The prototype's local record reader and HTML responses are for review only. The build should extend the existing indexed listing family and shared readers. Never scan records on a live request or send the catalogue to the browser. Recheck PHP mapping tests, all affected WordPress listing suites, budgets, head tags, image sizes and keyboard behaviour before a build lock is updated.

## Questions for the owner

None required to review the design. On a phone, try Terracotta, then Change look and Marble. Check the first row of results each time.

## Not checked

- **Checked here.** A no-script crawl made 100 requests through both languages, all 24 initial pages, 54 later batches, filtered references and missing routes. Each list matched its eligible records exactly once. Chromium followed the no-script forms in both languages and verified a second product page and its language link. With script, tests covered the Feel link, keyboard tabs, Escape and focus return, an interrupted request and retry, saving Onda 5 and adding its Mattone article to Board B. Both category languages were checked for horizontal overflow at 14 widths from 320 to 1920 px, including 390, 761, 1051 and 1440. The revised look controls were checked at 29 widths from 320 to 1920 in each language. Chromium followed all eleven links in both languages and verified keyboard focus, a return to All, the seven additional choices and a switch after using Products. Touch emulation tested Terracotta, Marble and Bricklane with and without script. Captures used reduced motion and record media. Thirteen products have no card image.
- **Still to check in the build.** Physical iPhone and Android devices, Safari, Firefox, assistive technologies, complete WCAG conformance, production language redirects, every linked detail page and the full Moodboards destination. Some destinations are outside the static preview pack. The local tests cover the link targets and stored selections.
- **Outside this proposal.** Live WordPress import and retirement, cache invalidation, actual server and CDN performance, media rights, production indexing, sitemap, metadata, structured data validation and search-engine results. No claim about live speed or visibility follows from a design preview.
