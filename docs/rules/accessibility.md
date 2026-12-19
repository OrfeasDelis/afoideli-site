# Accessibility rules

> Carried over unchanged from `afoideli-web/CLAUDE.md` (section 6), as frozen on 2026-11-26. Where a rule names a folder of the Node site (`components/`, `styles/`, `messages/`, `app/`), read it as the reference implementation; `docs/architecture.md` says where the same thing lives in WordPress. A rule changes only on the owner's instruction.


Target WCAG 2.2 AA, as part of each component, not a later pass.

- Every interactive element shows the focus ring. Focus is never removed without a replacement.
- Targets are at least `size-touch`.
- Dialogs (mobile navigation, saved list, filter sheet, and search on phones) have `role="dialog"` and `aria-modal`: focus moves in, stays in and returns to the opener; Escape and the scrim close them.
- Search is a combobox: up and down arrows move through results, Enter opens, Escape clears, and the result count is announced politely.
- A skip link is the first focusable element, visible on focus, and jumps to `#main`.
- Option groups are radio groups with roving tabindex and arrow keys.
- Stretch the name link over the card. Only a product may have a separate Save button with `aria-pressed`. Collection cards have a single focus stop (D-125).
- Identify the selected article in its table row and announce changes in a live region. Keep duplicate choice text and enquiry chips out of the action row and the form (D-125).
- Selected, unavailable and unknown states each have a cue that is not colour. Links are underlined.
- Technical tables keep their structure on narrow screens and scroll inside a labelled region with the first column pinned. They never become cards.
- Forms: every field has a visible label; optional fields say «(προαιρετικό)»; messages say how to fix the problem; on a failed submit the error summary takes focus and links to each field.
- Form fields carry `aria-invalid` and `aria-describedby`; name, email and phone carry `autocomplete` values.
- Decorative images, and the logo image inside its named link, take `alt=""`.
- Gallery thumbnails are buttons with `aria-current`; left and right arrows step when the gallery has focus; changes are announced.
- Filter popovers are buttons with `aria-expanded` holding checkboxes; Escape closes and returns focus; the count and chips update a `role="status"` line.
- Set `lang` on the page. The language links read «EL» / «EN», each with an accessible name for its language. Under reduced motion nothing moves.

