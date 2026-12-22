# The frame

## The interface rules (D-218)

`docs/rules/design.md`, "The owner's interface rules", holds them. Where this section and an older one below differ, this one holds.

- **Header:** on paper on every page, the home included. The transparent header and its light logo are gone.
- **Menu:** the parts by place, then the side links. No title, no email, no home link, no lines. A fold opens with a chevron. The language
  link shows only where the header has no room for it (below 365px).
- **Footer:** one ink bar: every category, the pages, the spaces, then each showroom's address, phones and hours, the wordmark, the email and
  the company's line. Two lists in `frame.footer`; no language links, no web address, no headings (each list has its accessible name). The
  showrooms' photographs stand on the home only. Contact and the showrooms' pages hold the showrooms themselves, so their footer does not
  (`afoideli_frame_record()`: `plain`, `home`, `bare`).
- **The showrooms' facts have one markup**, `afoideli_rooms_html()` (`inc/pages.php`): footer, home, Showrooms, Contact and each showroom's page.
- **Contact** is printed by the server as it is seen: the script no longer moves its parts, which was its layout shift. «Κλείστε ραντεβού» is a
  link with the showroom in its address; on the page itself it fills the form in place.
- **The enquiry form:** one label to an input, no hint, no placeholder. A field says its problem once, under itself, and takes the focus; the
  summary shows only a problem no field can say.
- **The pages the pack still draws** (collections index, spaces, enclosures, credits, Not found) pass through `afoideli_page_tidy()`.
- **The list's drawer:** name, brand, choice. The line that said the list is not an order is gone.
- **Words:** `inc/words-el.php`, `inc/words-en.php` over the built messages; the page's config carries them to the scripts.

## The finish and the motion (D-214)

One layer over every page, loaded after the families' sheets: `inc/finish.php` holds the list of its parts,
`assets/css/finish.css` and `assets/js/finish.js` draw them. It changes how a page looks and moves and nothing it holds.

- **Look.** Every page keeps the header's margin; one title and one trail; a category's choices stand on a line; Contact and
  Showrooms do not end on the showrooms; the footer's products stand in columns.
- **Motion.** A picture is laid behind a straight edge, over what was there. The old picture stays until the new one is
  loaded, so a frame is never bare. A photograph below the first screen is laid once, when it is loaded and in view.
- **Page to page.** The photograph a visitor taps is named `afd-photo`, as the next page's opener is: a family's opener needs
  its selector in the list in `finish.css`, and the name may stand once on a page.
- **A new family** joins by its frames' selectors: `FRAMES`, `SLIDES` and `PHOTOS` in `finish.js`. Without them its pages work
  and its pictures change as before.
- **Without script** every photograph is in place. **Under reduced motion** nothing moves and nothing waits.

This section governs where the ones below differ.

## Compacting (D-211)

**The menu goes by place.** Its categories stand in three parts, «Δάπεδα και τοίχοι», «Μπάνιο», «Κουζίνα και εξωτερικός χώρος»
(`frame.menu.groups` of `content/site/navigation.json`), each category in one part. A category with no page yet waits in
the fold «Κατόπιν ζήτησης». The tabs, and the entries by feel (`feel`), are gone. On a phone the parts follow one
another, two categories to a line.

**The home's brand ribbon has no pause button.** It still holds while the pointer or the keyboard is on it, while it is
out of view, and for a visitor who asked their device for less motion.

`inc/listing/groups.php` holds the general families of the category filters and is pinned here with the rest of the
shared listing code. Its two colour files are data and are not pinned.

This update governs where v2 (D-131) and the sections below differ.

## v2 (D-131)

Built from the merged design of #76; where this section and an older one below differ, this one holds.

| Section in reading order | Visitor question | From | Behaviour when absent |
| --- | --- | --- | --- |
| Header: «Μενού», «Αναζήτηση», the centred wordmark, Showrooms, «Λίστα» (count), the other language | Where can I go, search, my list | Words `ds.menu`, `ds.search`, `ds.shortlist`, `site.shell.listShort`, `tpl.header.langCode*`; Showrooms from `frame.menu.side` (`ds.showrooms`) | Paper header, sticky (`plain`, and `home` on the current home); `over`, transparent and solid after 45 px of scroll, waits for a full-viewport opener. The count shows once something is saved (D-123) |
| Menu dialog | Which categories, looks and pages there are | `frame.menu.tabs` (Category, Feel, More categories), `featured` (holding something, in its order, each with its sub-category pages), every other category under «More categories» (enquiry when it holds nothing), `feel` (looks with a published collection, the taxonomy's short name, the first cleared card at 320 px), `side` (Moodboards, Brands, the saved list, Showrooms, Contact), the company email, Home, the language | No Feel tab when no look holds anything; no fold when every category is featured; nothing prepared: the dialog holds its head and the language only |
| Footer: both showrooms | Where can I see the materials | Each showroom's record: name (its page), address with `maps`, phones, `email`, `hours` (disclosure), a visit's enquiry; the theme's photograph `assets/img/showrooms/<id>.*`, lazily, with its size and its widths (D-121; made by `scripts/theme-pictures.mjs`) | A field the record lacks is left out; on the current home the section is left out (its body draws the showrooms) |
| Footer: ink bar | Where else, which language | Wordmark, `frame.menu.side`'s pages, `frame.footer`'s columns (every category, the library pages, the spaces' pages since D-136, the showrooms), «© <year> <company>», both language links | As before |

Interaction: the dialog opens modally (`showModal`), focus goes to the pressed tab; ←/→ move between the tabs; Tab stays
in the dialog; Escape, the close button or a press outside close it and return focus to «Μενού». Under reduced motion
nothing slides or fades. Every destination is a plain link, reachable without script through the footer.

Data: `frame.menu.tabs`, `featured`, `feel` (`{category, sub}`, never a collection: a collection's feel is its own
`sub`, as collected, the owner's "The collection itself when scrapped"), `side` (`{page, words|label}` or
`{saved, words}`); a word is a message key or `label` in both languages. The page list gains `moodboards`
(`/moodboards`, `/en/moodboards`).

Loading: the dialog is in the first HTML (about 4 KB of markup per page before compression); the route
`GET /wp-json/afd/v1/frame` now serves the enquiry contacts (its `FrameNav.menu` part stays for compatibility).

## Product choices (D-125)

Apply these rules across Greek and English pages on desktop and mobile, including the pack. They supersede
earlier instructions on the same controls.

- Omit totals on the Collections and Products tabs. Keep filter counts, card facts and pagination.
- Collection cards link to the range. Save and enquiry actions belong to individual products and selected
  articles. Ignore whole collections and retired tile fittings in old lists and shares.
- Show a choice in the selector or table, once. Keep the action row free of a duplicate readout.
- Omit «Σχετικά με» / “About” chips from all forms. Carry verified product or article details separately from
  the visitor's message. A direct quote from the list includes its choices and group names. An ordinary contact
  visit must not attach the saved list. Keep general enquiries, showroom bookings and file requests available.

## Catalogue update (D-124)

Keep the plus for saving. Use chevrons to expand sections and grid icons to change density. Show six static
brand links and one directory link on the home page. Let the visitor group, edit and share saved choices and
request a quote. Keep the preset request type editable. Arrow keys move between request types and Space confirms the checked option.

These rules govern differences with earlier updates.

- On a category with one collection, feature that collection directly. Give enclosures its own page and a relevant contact action. Keep one booking action per destination. Remove the repeated appointment link from the footer. Retain the full directory, showroom addresses, contact details, universal search and both languages.
- The collection view prioritises a documented room image when available. Use the existing product view for individual items. The address takes priority over a remembered view. Keep the canonical path clean. Do not fetch a complete catalogue to restore a filter.
- A saved item shows the chosen reference, its picture and available swatches. Let the visitor edit it and choose whether to replace it or retain both. Keep local room or project names with the list. A read-only share link uses the URL fragment and neutral numbered groups, leaves the recipient’s list intact and contains no customer details. Limit snapshots to 150 items and 32,000 fragment characters.
- A quote from the list includes the selected rows, configuration links and group names. Keep the existing limit of 50 attached items with an overflow notice. Keep selections and file details separate from typed text. The visitor can change a preset request type without retyping the message.

## Visibility update (D-123)

Use the shared catalogue hierarchy in both languages on pages drawn from records and on existing pack pages. The
category invitation reads the title and body from site settings and links to the showroom enquiry. Make
confirmed selections visible in the header, on their controls and in the saved list.

These rules take precedence over earlier layout descriptions.

- Keep the editorial openers. Use the section scale for catalogue headings, 12 px maker labels, product and collection names starting at 17 and 18 px respectively, and 13–14 px facts. Use the darker stone colour for secondary information. Keep references separate from translated product names where the data permits.
- Give the primary action a charcoal fill, the secondary action an outline and navigation links an underline. The paired phone bar prioritises saving. Keep the enquiry next to it. On wide product pages emphasise the enquiry.
- A saved plus becomes a check. Update the header count immediately, show the full count to assistive technology and offer a direct link to the list in the confirmation. Respect reduced motion. A saved configuration carries its label and its selection URL.
- Return the category controls on upward phone scroll without duplicating them. Keep active choices removable. The full filters remain available.

The page specification of the frame: the header, the menu, the footer, the saved list's drawer and the toast that
stand around every page. Written on 18 December 2026 for D-119, on the form of `docs/design/PAGE_SPEC_TEMPLATE.md`.
The frame has no proposal: "The look stays exactly as it is today. No designer step: I want these pages kept as they
stand" (the owner, 18 December 2026; `docs/page-workflow.md`, step 1). Its look is the frame the theme's pack drew
until D-119 (`data/frags.pack`, the fragments of the pack's `/__frame` and `/`), and its menu is the panel
`assets/js/core.js` draws from the data the pack's `data/shell-<lang>.json` held. What changes is where both come
from: the records, the taxonomy and `content/site/`, prepared by `wp afd import`.

The home page belongs to the same family and lock since D-120; its own specification is `HOME.md`, beside this file.

Where it says "pending", the owner has not decided, and the build does what is written here until he does.

## Identity and status

| Item | Entry |
| --- | --- |
| Page family and visitor task | The frame: reach any category, sub-category, library page, space or showroom from any page; search; open the saved list; skip to the content; switch language |
| Routes and languages | Every page of the site, Greek at the root and English under `/en/`: the pack's pages, WordPress's own pages and the nine families built from the records. The menu's data: `GET /wp-json/afd/v1/frame?lang=el|en&v=<version>` |
| Primary action | Open the menu («Μενού +») and follow a link |
| Pilot | No pilot: the whole catalogue (1,247 records in each language on 18 December 2026) |
| Design status | Kept as it stands, by the owner's choice; no proposal |
| Data status | `content/site/navigation.json` gains `frame` (the rules below); no record schema changes, `schema/VERSION` stays 4 |
| Implementation status | Built on 18 December 2026 on the branch `frame-from-records` (D-119). Not yet approved |
| Last reviewed | 18 December 2026 |

### Decided by the owner

- His brief of 18 December 2026: "1. The frame (header, menu, footer) drawn from the records, not the pack. […] The
  look stays exactly as it is today. No designer step". Asked how the menu's order, columns and spaces go into
  `content/site/navigation.json`, he answered "whatever you think is best" (19:32 Athens, D-119).

### Not decided, and what the build does meanwhile (pending)

1. **The rules written into `navigation.json`** (below) are the earlier Node site's (`components/pages/nav.ts`,
   `spaces.ts`, `shell-data.ts`), carried as they were: the order, the four columns, the three categories whose
   sub-categories have pages (tiles, sanitary, natural materials), the library, the four spaces, the footer's four
   columns. The menu's pictures are the 13 collections the pack's design build chose (`docs/design/PILOTS.md`).
2. **The panel's two groups.** `core.js` draws the products panel as two groups, «Επιφάνειες & εξοπλισμός» and «Μπάνιο &
   θέρμανση», from two lists in its own code; it reads the data's columns for the categories and their sub-links, not
   for their places. Left as it is (no restyling); moving those lists and their two titles into `navigation.json` is
   the owner's to ask.
3. **A sub-category is listed when it holds something published** (the Node site's rule, `subShown`). The pack listed
   only the pilot subset's (one tile look, two sanitary ones); the records now give eleven tile looks and three
   sanitary ones. Every link was opened and answers 200.

## Layout and information

| Section in reading order | Visitor question | From | Behaviour when absent |
| --- | --- | --- | --- |
| Skip link | Jump to the content | Word `tpl.header.skipLink` | Always printed |
| Header: logo, «Αναζήτηση +», «Λίστα +», «Μενού +» | Where am I, search, my list, the menu | Words `site.shell.logoLabel`, `ds.search`, `ds.shortlist`, `site.shell.listShort`, `ds.menu`; the logo files of the theme | Always printed. Paper header with the black (Greek) or ink (English) logo; on the home the light header over the opener (`header--over header--light`, white or paper logo), as the Node site's FrameNav chose by the home's path |
| Menu panel (drawn by `core.js` when opened) | Which categories, sub-categories, spaces, library pages and showrooms there are | The route's `FrameNav.menu`: categories in `frame.categories` order with the taxonomy's labels, sub-links of `frame.subPages` that hold something published, a picture per category from `frame.menu.pictures`, library, spaces, showrooms (their records), enquiry | A category without a picture falls back to `core.js`'s own; with nothing prepared the menu does not open |
| Footer: headline, four columns | Where can I go, where are the showrooms | `frame.footer`: each column's word and links; every category; every showroom with its address joined by commas; the company's web address from `settings.json` | A column's links missing from the data are left out; nothing prepared prints the headline and the column words only |
| Footer's bottom row | Who, where, which language | «© <year> <company.name>», `site.shell.location`, the two language links (the page's address in each language, `%%ALT%%`) | The year is the server's current year |
| Saved list's drawer and toast | What I saved | Words `ds.shortlist`, `ds.close`, `site.enquiry.listEmpty`, `ds.sendList`, `tpl.shortlistDrawer.notAnOrder` | Always printed, hidden until opened |

Every word comes from the theme's `data/messages-<lang>.json` through `afoideli_word()`; every category's and
showroom's label from its record or the taxonomy; no label is typed in `navigation.json`.

## New or changed fields

| Key | Type | Source | Localized? | Validation |
| --- | --- | --- | --- | --- |
| `navigation.json` `frame.categories` | list of category ids | owner | shared | each a category of the taxonomy, once (`npm run content:check`, rule `frame`) |
| `frame.subPages` | list of category ids | owner | shared | each a category |
| `frame.menu.columns` | list of lists of category ids | owner | shared | each a category, once in all columns; one no column names joins the last |
| `frame.menu.pictures` | category id → collection id | owner | shared | where content/ holds the collection, it is of that category and has a card picture; one it does not hold is passed over (the menu's own picture) |
| `frame.menu.allProducts`, `library`, `spaces`, `showrooms`, `enquiry`; `frame.footer` | page names (`home`, `categories`, `collections`, `brands`, `showrooms`, `contact`, `enquiry`, `credits`), space ids, `{categories}`, `{showrooms}`, `{web}`, and message keys (`words`) | owner | shared | page names from a closed list; a key is a dotted name |

## Relationships and interaction

- A category added to `content/taxonomy/categories.json` appears in the footer and the menu after the next import, after
  the named ones, in the taxonomy's order (`tests/wp/suites/frame.mjs`).
- A sub-category appears in the menu with the first published collection or product filed under it.
- A showroom's record gives its name, address and phones; the enquiry forms' contacts read the same data.
- The header, menu and drawer restore focus without changing the visitor's place. Escape dismisses the active
  layer. Editing the search clears previous suggestions immediately. A composing keystroke cannot open a pick.

### Phone actions and feedback (D-122)

At widths up to 760 px, where a product already offers Save and a request, move those same two controls together
at the end of its sheet. Keep their event handlers, focus, exact selection and original request type. The
first button reads «Προσθήκη στη λίστα» / “Add to list” with a plus. A check and «Στη λίστα» / “In your list”
confirm the save. A second press removes this choice alone. The other button keeps the page's own enquiry or
sample wording. Keep copy, downloads and alternative actions alongside their facts.

- Show both finishes on a washbasin with furniture and both part numbers on a two-part mixer in the product
  details. A tile range hides the action row in comparison.
- Controls are at least 48 px high. The row stays at the bottom of the viewport within the sheet or article
  area on screens at least 520 px tall. Leave bottom safe space. Let it scroll away before related products and
  the form. On shorter screens it stays in normal flow. At 761 px return both controls to their original places.
  Without script the server's ordinary request links still work.
- A saved choice updates the button, list count and drawer together, even on a slow first request. The list
  offers Contact when it contains items. The confirmation stays clear of the actions and open panels.
- Give the phone header controls and menu close button at least 44 px of space. The menu, search and drawer use
  the fast motion token. Reduced motion removes transitions, animations and smooth scrolling.

Check both languages after importing the review catalogue. With Playwright and its Chromium available locally,
run `node tests/browser/mobile.mjs http://localhost:8090` against the review site's root. The optional smoke test
uses fresh browser contexts and leaves enquiries unsent. Also try real phone rotation and the on-screen keyboard
before release.

## Assets and documents

| Slot | Source | Missing |
| --- | --- | --- |
| Logo | The theme's `assets/img/floor-bath/logo-*.png` (Greek), `assets/media/afoideli-logo-en-*.svg` (English) | Always present |
| Menu's category picture | The card picture (`media.card.src`) of the collection `frame.menu.pictures` names, on the picture store | `core.js`'s own fallback for that category |

## Data, loading and budgets

| Item | Entry |
| --- | --- |
| Page type | `editorial` (the shared parts of every page; budgets of `afoideli-core/config/budgets.json`) |
| Reads | At a request: the option `afd_frame` (autoloaded, about 10 KB), the messages, nothing else. At import: the category terms, the records table (showrooms; collections' `category`, `sub`, `media.card.src`; products' `category`, `collection`, `subs`), which pages are published, the option `afd_site` |
| First HTML | The skip link, the header, the opening `<main>`, the footer with both showrooms and every category and showroom link, the menu's dialog (D-131), the drawer and the toast; the config names the route |
| On demand | The enquiry contacts, once, when an enquiry form first needs them: `GET /wp-json/afd/v1/frame`, about 8 KB, public, `Cache-Control: public, max-age=300, s-maxage=3600`, its address versioned by the prepared data's fingerprint |
| Missing data | Before the first import the header prints, the footer prints its headline and column words, the menu does not open; `wp afd verify` fails with "frame: missing" |
| Caches stale when | A record, a published page, the taxonomy or `content/site/` changes: the import prepares the option again (by its fingerprint), the route's version changes with it, and the action `afoideli_frame_published` fires for a host's page cache |
| Addresses | The route only; it carries no visitor's data |
| Tests | `tests/wp/suites/frame.mjs`; `tests/content/frame-navigation.test.ts` |

## Search and publication

| Decision | Requirement |
| --- | --- |
| Readable structure | The frame holds no `h1`; the footer's `h2` is its headline. Every category, the library pages and the showrooms are plain links in the first HTML (the footer) |
| URLs and translations | The language links lead to the page's own address in the other language (the record's alternate), else that language's home |
| Structured data | None of its own; the business's JSON-LD is the plugin's (`inc/business.php`, D-117) |
| Media and performance | One logo preloaded on Greek pages, as before; the menu's pictures load only when the menu opens on a wide screen |

## Verification and handoff

| Scenario | Expected | Result |
| --- | --- | --- |
| A pack page, a WordPress page, a family's page, the home, in Greek and English | The frame's HTML as the pack's, byte for byte after whitespace | Identical on 16 pages (D-119, the pull request's proof) |
| The menu's data against `data/shell-<lang>.json` | Differences only where the records moved on | Listed in the pull request |
| 390 and 1440 px, menu closed and open | No pixel of the frame differs | See the pull request |
| A real phone, Safari, Firefox, a screen reader, a host | | Not run |
