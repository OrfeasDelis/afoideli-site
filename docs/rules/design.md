# Design rules

> Carried over unchanged from `afoideli-web/CLAUDE.md` (section 3), as frozen on 2026-11-26. Where a rule names a folder of the Node site (`components/`, `styles/`, `messages/`, `app/`), read it as the reference implementation; `docs/architecture.md` says where the same thing lives in WordPress. A rule changes only on the owner's instruction.

> **v2 comes first (D-131, D-178, D-210).** The site's look is the merged design in `docs/design/proposals/frame/`, the
> locks and the merged v2 proposals. Where a rule below differs from them (the header and its text buttons, Home's
> opener, the layouts under "Pages"), they hold. What they do not settle, this file does.


## The owner's interface rules (D-218)

He gave them on 22 December 2026, for every page. They come before everything below, before the locks and before the merged
proposals. A page built or changed later follows them from the start.

**Text**

- Delete all text the user can act without. Don't over-explain, especially with sublabels
- Use words customers understand, with one term per concept on every surface. Don't leak codebase details or tech jargon into the UI.
- Put helpful but secondary explanations in tooltips, not directly on the page as sublabels or walls of text
- Show each fact once per page
- HTML inputs only need 1 label. Don't add a sublabel except when displaying an error code
- Write plain, literal copy. No slogans, cute headings, or "X, not Y" phrasing.
- Buttons name the exact action ("Create X", not "Submit").
- No eyebrow labels, zero-padded numbering ("01", "02"), or all caps.
- Never join words with separator characters (`word · word`, `a | b`). Use a layout that fits the content.

**Less UI**

- Be as minimal as reasonably possible. A page shouldn't feel busy or overwhelm the user with text or busy UI
- Delete low-value data: unnecessary counts or timestamps, KPI tiles, and share bars, unless the user can act on them.
- Use the fewest borders possible, and never nest them.
- Never use a colored left border as an accent.
- Use a badge only for an exception the user must notice, never for the default case or plain metadata.
- Use color only for meaning.
- No glows, gradients, pulsing dots, or decorative icons.
- Never use `IconSparkles`. Pick an icon that matches the meaning.
- Hide a section that doesn't apply. Show an empty state with a CTA only when the user can add the missing data.

**Layout**

- Use the proximity principle in all designs: related items sit close together, and larger gaps between groups give the page visual breaks.
- Put each control next to the thing it changes.
- Keep the main content above the fold on a 14-inch laptop, and check narrow widths.
- Give each view one dominant element.
- Use the shared page container. Inside it, use the available width before wrapping or truncating, and don't add extra max widths to text.
- Align items exactly, and give sibling controls the same size.
- No layout shift: reserve space for loading, hover, and selected states, and never change font weight on selection.

**Behavior**

- Make the full row clickable, with a cue that is visible before hover.
- Show a summary first, and cap long lists with "Show more".
- Use one skeleton that matches the final layout. Never chain skeletons or flash an empty state while loading.
- Use one filled primary button per view.
- Never nest modals. Find or propose a different mechanism.
- Keep tabs and filters in the URL so views are shareable and survive a refresh.

**Consistency**

- Reuse the existing component, and apply each change to all sibling pages.
- Keep pages simple but not bland, with one strong visual anchor.
- Show logos instead of words whenever possible for brands, dependencies, and integrations.
- Use monospace only for literal machine text (code, commands, IDs) and the existing button and badge themes. Dropdown and menu options use the body font.
- Draw charts with straight lines and square marks. Always show isolated points.

**Process**

- For a large redesign, draw about 3 structurally different options in the design tool, then wait for a choice before coding.
- Study Mobbin or an alternative to find inspiration and best practices.
- Critique your own screen, then delete more, before showing it.
- When removing UI, clean up any obsolete plumbing and zombie code wherever necessary.

**How they are read here**

- **Order.** A name comes first, its brand under it: the logo in an opener (`afoideli_brand_mark()`), plain words on a card. A card carries no arrow,
  no count and no line above it. The whole card is its link.
- **The trail** prints the page's parents only (`afoideli_trail_html()`). The structured data keeps every step.
- **Joined words.** On the page, facts are separate parts with a gap, and like things a list with commas. The document's title, the structured data and the
  email keep « · »: they are not on the page.
- **Words.** List / «Λίστα», add to list / «Προσθήκη στη λίστα», add to moodboard / «Προσθήκη σε moodboard», request information / «Ζητήστε πληροφορίες»,
  request samples / «Ζητήστε δείγματα», book a visit / «Κλείστε ραντεβού», brand, collection / «Συλλογή», product / «Προϊόν». The words that replace the built
  messages are in `inc/words-el.php` and `inc/words-en.php`.
- **Icons.** «+» adds to the list, the layers add to a moodboard, «×» closes, the expand mark enlarges, a chevron opens a fold or marks a row that is a link.
- **"(προαιρετικό)" / "(optional)"** stays in the label of a field that may be left empty: without it a visitor cannot tell.

## The rules from before

These rules hold on every page, the gallery (`/ds-preview`) included. Each comes from the first system's brand book, accessibility document or decision register, or from the owner's later instructions, except where it is marked as the client's decision. An exception holds only where its rule names it.

**Character.** Layouts are editorial and image-led, in the spirit of Mutina, Cedit, Quadrodesign and Sant'Agostino: photographs lead and text is short. One quiet system: ink, paper, warm stone, one typeface, square geometry. Colour in the interface comes from the products' photographs.

**Product choices (D-125).** Apply these rules in Greek and English at every width, including existing pack pages.
Collection cards open the collection. Only a product or a selected article can be saved or attached to an enquiry.
Keep Collections and Products tabs free of totals. Keep details at the point of selection, with no second readout
above the actions and no «Σχετικά με» / “About” chips on forms. See `docs/design/pages/FRAME.md` for submission rules.

**Principles.** A card is a name, one specific line and two or three facts; colours and sizes are grouped inside one card; a page never repeats what it already states. An editorial module ends by naming the exact products in its photograph, and on catalogue pages it comes after the range (before it, on the collection pages by family). Any collection is reachable from the header in two moves; where the range does not open the page, a page index jumps to it.

**Colour**
- Use the `color-*` roles and the component tokens where one exists, otherwise Floor + Bath's palette, its paper grounds and near-black ink among them (the first tier of `styles/tokens.css`). Reach `base-*` values only through the roles. There is one theme, light.
- Pages sit on `color-surface-page`; quiet bands on `color-surface-subtle`; isolated products, swatch grounds and neutral notices on `color-surface-sunken`; the footer on `footer-bg`.
- Text a visitor must read is `color-text-primary`. Brand labels, meta, captions and technical labels are `color-text-secondary`. `color-text-disabled` is only for the label of a disabled control.
- `--muted` and `color-text-secondary` stay darker than Floor + Bath's grey, which fails AA for small text on paper.
- One primary action per view. Everything else is secondary, ghost or an underlined link.
- Mark selection in ink and shape, never in colour alone.
- Control boundaries use `color-border-control`. `color-border-subtle` is for dividers only.
- Never set `color-text-secondary` on `--line`, the hairline tone.
- Keyboard focus is a 2px solid `color-focus-ring` at 2px offset on every interactive element; `color-focus-ring-inverse` on the footer and over photography.
- Errors, confirmations and notices use the feedback tokens, each with an icon and words.
- Add no other hue, but one clay tone for the request areas, a surface only (`--site-color-surface-request`). No gradients.
- No ink band behind technical data (the client's decision): it stays on a light ground, where Floor + Bath draws a dark one. Ink bands stay allowed elsewhere as the design system allows; the plan uses none outside the footer, Home adds the company's band, and adding another needs an entry in the plan and the client's approval. Ink stays where the system puts it inside components: primary buttons, selected chips and badges, the toast.

**Type**
- Manrope only, weights 300 to 700, self-hosted.
- Set text with the type classes of `styles/base.css` (`.type-*`, `.ad-*`, `.kicker`) or the type tokens of `styles/tokens.css`, among them Floor + Bath's `clamp()` sizes, `--t-*`. No ad-hoc sizes, weights or line heights; the literals the sheets still hold are listed in `tests/lint/type-literals.json`, which only shrinks.
- Each style has one use: `type-display` for rare page statements; `type-h1` for the page's name; `type-h2` for section headings; `type-h3` for sub-sections, panel and footer titles; `type-body-lg` for introductions, two sentences at most; `type-brand-label` for the manufacturer line above a name; `type-caption` for captions and counts.
- Headings are Floor + Bath's, large and tight, at line height 1.0. Display type is light (300); headings are 400 to 500. Never bold a heading to make it louder.
- Sentence case everywhere.
- The `-sm` styles apply below 600px container width.
- Greek running text is set at line height 1.6 (`type-body`, 16/26) and never tighter than 1.5. Running text fills its column.
- Sizes, codes and phone numbers use tabular figures.
- One `h1` per page.

**Layout**
- Every component sits inside `.ad-page`, which is a direct child of `<body>`. Nothing is rendered outside it.
- The components of `components/ui` respond to their container, not the window: the container is `page`, with breakpoints at 600px and 1024px. The shell and the page templates use Floor + Bath's window widths: phones to 760px, the collapsed menu to 1050px, wide layouts from 1051px, Home's tiles to 900px.
- Page width `layout-max-width`; margins and gutters from the layout tokens; twelve, eight and four columns. Openers on Home and on the collection pages by family may run to the window's edges.
- Catalogue grids: collection cards three, two and one across, and two across below 761px in every collection listing; model cards three, two and two, and four across from 1051px. Similar collections stand four across, two across below 761px, and as horizontal cards when there are one or two. A grid never mixes card sizes and is never masonry.
- Card grids: row gap `--s-block`; image to text, and text to the facts' hairline, 14px, which no token names.
- Sections are separated by Floor + Bath's rhythm, the `clamp()` steps `--s-section`, `--s-hero`, `--s-block` and `--s-row`.
- The header is sticky, on paper on every page. Its third text button, «Λίστα», opens the saved list, which Floor + Bath's header lacks. Breadcrumbs stand in place of a single back link. Sections are titled by content; no numbered or decorative chapters.

**Imagery**
- Frame images with the `aspect-*` tokens: collection cards 4:5, model cards 1:1, gallery stage 4:5, editorial 3:2, wide 21:9 from 1024px only, swatches 1:1. Home's opener stands at the window's height, and the collection pages by family draw colours as 4:5 slabs.
- Context and material photographs cover their frame with a chosen position; never crop away the product the caption names. Isolated products and drawings are contained on `card-media-bg` with the system's 8% inset and never cropped (the inset on the wide product stage is open in the plan's section 5).
- Colours and surfaces use the manufacturer's own material images. Never paint a flat tinted square.
- Caption what is in the picture, by role.
- A missing image shows the system's dot-grid placeholder with the system's label: «Εικόνα σε αναμονή» on Greek pages, "Image pending" on English pages. Never a stock photograph.
- Text over a photograph sits on a solid band, never directly on the image.
- Supplier imagery is review material until its publication rights are confirmed.

**Detail and motion**
- Square geometry: `radius-none` for images, cards, panels and swatches; `radius-xs` only for buttons, inputs, chips and the focus ring. Floor + Bath's pills and circles stand where it draws them, and the collection pages by family have round finish swatches.
- Hairlines for dividers and table rows; the strong weight for selection.
- Shadow only on what floats: menus, popovers, drawers. No coloured left-border cards, no rounded cards.
- Motion confirms state. Animate opacity, colour, a drawer's slide and the small image zoom on card hover. A picture is laid behind a straight edge, never faded up: a new colour, finish or slide over the last one, a photograph below the first screen once as it comes into view, and the photograph tapped into the next page's opener (D-214, `inc/finish.php`). Words do not appear on scrolling. No parallax, no autoplay, but for Home's line of brands, which slides by itself, pauses under the pointer, on focus and by a button, and stands still under reduced motion. Under reduced motion every duration is zero.
- `duration-fast` for hover and focus colour, `duration-base` for popovers and accordions, `duration-slow` for drawers; `easing-standard` in. No token names a curve for leaving; the menu panel moves both ways on `--ease-image`.

**Logo and icons**
- Use the supplied logo files unchanged: the Greek lockup on Greek pages, the Latin lockup on English pages; ink on light grounds, paper on ink. On Greek pages the header shows Floor + Bath's image of the Greek lockup (`public/floor-bath/`).
- Header width `size-logo-header`, and `size-logo-header-sm` below 1024px; never below `size-logo-min`; the header's logo is drawn 38px tall instead, 28px on phones. Keep the clear space the brand book defines.
- Never redraw, recolour, stretch or animate the logo, never separate its rule, and never typeset the name as a substitute. There is no favicon or compact mark; do not derive one.
- Use the system's icon set, inline so icons take the text colour, at `size-icon`, and `size-icon-sm` inside chips and captions. Pair icons with words; an icon-only button has an `aria-label`. No emoji, no decorative icons.
- Text buttons over a rule stand in place of filled buttons and icons, and chevrons for disclosures. Reserve «+» for saving a product or article (D-125). A form's submit is filled. D-122 also fills the phone's Add to list control and the non-empty list's link to Contact.

**Pages**
- **Home** may also take a two-column statement, sideways-scrolling rows and a second photograph to the window's edges. «Ανά είδος / Ανά χώρο» stands over its category tiles.
- **Collection pages** take the layout of their record's `category` (`FAMILIES` in `components/templates/collection/model.ts`): tiles, radiators, wellness, natural materials, parquet, «Σκίαστρα» and wall panels on the tile layout; taps, sanitary ware, accessories, bathroom furniture and mirrors on the fittings layout; kitchens on their own. On them: a sideways photo row; product cells four across, in groups of one or two side by side; each group, and an ungrouped grid, shows its first eight, then «Εμφάνιση όλων (n)»; kitchens' compositions two across. A product without a photograph is a line of its name, never an empty frame (kitchens' compositions keep the placeholder). Packshots on white are multiplied onto the ground, a large light object keeps its own white ground, and slab cut-outs lie on the page's ground; Testadura's renders stand trimmed of their white ground in the wide frame; parquet's planks stand whole in the widest frame; natural materials open on their name; wall panels show their patterns as cards of the maker's drawings. A colour chart is a link that opens its own file at full size.
- **The product sheet** and the standard collection head stand in two columns from 761px; the action stands under the facts there. On phones the product's Save and request controls share a row within the sheet (D-122 in `docs/design/pages/FRAME.md`).
- **The request band** of collection and product pages is compact: its fields open on a choice.
- **The search's results page**, `/search?q=`, is built from the listings' cards under the standard head with a search field; its look stands ("Keep the cards, as built").
- **The language switch** stands in the header, and in the menu below 365px.

