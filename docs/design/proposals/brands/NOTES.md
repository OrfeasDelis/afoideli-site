# Brands

## 1. Summary

**Family** `brands` · **Pages** `/brands/` and `/en/brands/` · **Designer** GPT · **19 December 2026**

Orfeas asked to “work in a branch and design me the most appealing "brands" page”. He later asked, “Just remove the "25" as a count of how many brands we have.”

Open with Ceramica Cielo’s Ares cabinet in Corallo. The circular mirror, timber grain and evening light give the catalogue a human scale. The full alphabet stays on the left as visitors move through the photographs. A second view gives every photographed maker the same space.

![Opening view, Greek](screens/opening-el.jpg)

[Gallery in English](screens/gallery-en.jpg) · [Phone gallery](screens/phone-gallery-en.jpg) · [Tile makers](screens/tiles-el.jpg)

Run `npm run preview`, then open [Greek](http://localhost:3205/proposals/brands/) or [English](http://localhost:3205/proposals/brands/en.html). The regular WordPress preview still shows the current theme. All changes here are confined to the proposal.

<details>
<summary>Full page on phones in Greek and English</summary>

![Phone, Greek](screens/phone-el.jpg)

![Phone, English](screens/phone-en.jpg)

</details>

<details>
<summary>Full page on desktop in Greek</summary>

The photo stays beside the names as you scroll. A full-page still captures it once.

![Desktop, Greek](screens/desktop-el.jpg)

</details>

## 2. The visitor

An architect with a name in a specification wants to go straight to that maker. Someone furnishing a bathroom may recognise a washbasin before they remember the name. **Open a brand** is the main action in either view.

## 3. Sections, in reading order

| Section | Visitor’s question | Content and source | When missing | Phone |
| --- | --- | --- | --- | --- |
| Breadcrumb, title and view buttons | Where am I and how can I browse? | Directory title with index and gallery controls. | Without scripts the index is already there. | Keep both view controls beside Brands. |
| Collection photograph | What does this maker design? | One cleared image from the maker’s collection with the supplied wordmark and collection name. The whole photo links to the brand. | Use the written name when there is no logo. Use the theme’s image-pending treatment on file failure. Skip entries without a destination. Hide the controls for a single photo and the stage for zero. | Wide crop above the list. Swipe or use the arrows. Vertical swipes still scroll. |
| Name and category filters | Who supplies tiles, taps or another category? | Match the directory name ignoring accents, case, punctuation and spaces. Use the directory’s associations with localized labels from `content/taxonomy/categories.json`. Results match the name and any chosen category. | Keep an uncategorised name in the unfiltered directory. An empty result offers a reset. | The search and categories stay together under the sticky site header. Chosen categories have individual remove buttons. |
| A–Z index or photo grid | Which page opens? | Same named links in both views. The pack provides the complete supplier roster and category lines. Brand records provide the 22 existing destinations. In the index, hover or focus changes the adjacent image. Clicking once opens the page. | Ceràmica Ferrés, Nicolazzi and Quadro have no destination. Keep them in the alphabet without arrows and as text after the gallery. | Category under name in the index. Two columns in the gallery, three at tablet width, four from 1051px. |
| Showroom invitation | Where can I see the materials? | Existing `assist.title` and `assist.body` in `content/site/settings.json` and the shared booking action with `?type=showroom#enquiry`. | Omit any missing copy, retain the shared action. | Standard stacked invitation. |

**Interaction.** A short pointer pause prevents images changing as someone moves across several rows. Keyboard focus updates the picture directly. The previous and next buttons and the left and right arrow keys cycle through matching photographs. Up and down in the name filter move focus to real results. Enter opens the focused link or first matching link from a typed query. Escape clears a query or closes the category panel and restores focus. The title stands alone with no total. Screen readers announce matching results during a search or category selection and name each manual photo change. The stage never advances by itself.

**Data and loading.** The stand’s saved directory has 25 names. The 17 entries in `content/site/navigation.json → home.brands` alone miss eight. The 22 brand records alone miss three. Preserve the union and the directory’s existing category assignments across both languages. Filter by IDs. For example, Inda belongs under both shower enclosures and bathroom furniture. The home band keeps its own ordering.

The HTML is a fixed design example. It contains the 22 linked entries, three additional names and 14 known categories. For the WordPress list, prepare the projection at import with display name, sort key, category IDs and labels, eligible slug, logo and one cleared collection image reference per linked maker. Query the index across all makers, with a 24-card limit, a normal next-page link for longer lists and on-demand choices. Keep the three unlinked names as plain text. Key caches by language, build, page, view and filters. Refresh when the roster, labels, publishing state, photography or rights change.

## 4. Search and answers

**Heading outline**

- H1 Brands
- H2 Δείτε τα υλικά από κοντά / See the materials in person

The index is one labelled list. Its links are the names themselves. No additional headings are hidden.

| Question | Answer on the page | Evidence | In initial HTML? | When unavailable |
| --- | --- | --- | --- | --- |
| Does Afoi Deli carry this brand? | The directory and name filter | Saved brand roster, `brands.name`, site navigation | Yes | Show no match and a reset. No promises about unlisted names. |
| Which makers work in this category? | Text beside each name and category choices | Directory category associations and taxonomy labels | Yes | Omit unknown categories. |
| What am I looking at? | Photo caption and alternative text | `collections.brand`, `name`, `media`, approved logo assets | Yes, the first caption is visible and other captions are in the HTML templates | Omit the photo if the association cannot be verified. |
| How can I see the range? | Maker link | `brands.slug` and actual localized routes | Yes | Keep the name as text. |
| Can I compare finishes in person? | Showroom invitation | `settings.assist` and shared booking link | Yes | Keep the general booking route. |
| Which items are in stock or on display? | The directory makes no availability claim | No verified inventory or display fields | No | Use the showroom contact. |

**Media.** Describe the visible product or material and its setting in the reader’s language. Include a finish only when documented. Decorative wordmarks take empty alt text with the real name in adjacent HTML. Keep the original media association and credits. Each filename in the markup points to an existing cleared collection asset.

| Image source | Collection IDs |
| --- | --- |
| Opening and gallery card | `ceramica-cielo-ares` |
| Hero | `4design-arch`, `antonio-lupi-collage`, `fima-slide`, `provenza-fornace-provenza`, `zebis-smile` |
| First portrait | `zucchetti-veloce` |
| Card | `ceramica-flaminia-app`, `ceramica-sant-agostino-lunaris`, `decor-walther-brownie`, `effe-yoku`, `euval-matheria`, `fantini-nostromo`, `florim-sensiterre`, `inda-testadura`, `kronos-terra-crea`, `mutina-emisferi`, `original-parquet-impregnati`, `scavolini-poetica`, `treemme-aurelia`, `tubes-terre`, `wow-design-bejmat` |

### Search and publication

| Decision | Proposal and verification |
| --- | --- |
| Intent, evidence and structure | The directory identifies the makers represented by Afoi Deli. Both HTML pages expose the names, links and category labels without script. Verified on the stand. |
| Metadata | Use the localized site title template, a concise description of the brand directory and the opening picture as a social image. Regional SEO output and editorial overrides remain with the WordPress build. |
| Addresses and translations | Keep the two existing addresses with self-canonicals, reciprocal language references and no route migration. The proposal footer switches between local examples. |
| Options and discovery | Keep filters and gallery state in a fragment, outside the sitemap. Browser history and language switching preserve the choices. Index only published pages. The review stays excluded. |
| Structured data | Consider a single ItemList of visible, linked makers with real destination URLs. WordPress should own this once, subject to integration review. There are no offers or reviews here. |
| Media and performance | The index requested one collection photograph in the Chromium checks at 1×. The 390px viewport used the 39,874-byte 640px file and the 1440px viewport used the 123,146-byte original. These are asset sizes. The gallery defers offscreen photos. Verify the WordPress list budget, live loading and layout stability separately. |

## 5. What changed from the page as it stands, and why

- Replace the repeated number, large logo panel and “View page” line with an alphabet, short category text and one mark for a real link.
- Keep a clear view of the materials while scanning the index. Use the maker’s original logo beside the collection name when available. Choose the grid for a visual comparison.
- Use the existing showroom invitation in place of the old preview placeholders. The frame, navigation, shared search, list and home supplier band keep their existing roles. There is no save action on a brand.

| Greek | English |
| --- | --- |
| Προβολή | View |
| Ευρετήριο Α–Ζ | A–Z index |
| Πλέγμα φωτογραφιών | Photo grid |
| Ευρετήριο brands | Brand directory |
| Συλλογές ανά brand | Collections by brand |
| Προηγούμενη φωτογραφία / Επόμενη φωτογραφία | Previous photograph / Next photograph |
| Αναζήτηση brand / Καθαρισμός αναζήτησης | Find a brand / Clear search |
| Κατηγορίες | Categories |
| Καθαρισμός / Κλείσιμο | Clear / Close |
| Δεν βρέθηκε brand / Καθαρισμός φίλτρων | No brands found / Clear filters |
| Εικόνα σε αναμονή | Image pending |

Removal buttons combine the clear label with the category. Category names, contact copy and the page name are existing strings.

## 6. Needs a field

No new supplier facts or WordPress controls. The collection choices above are editorial selections by Afoi Deli for this review. A permanent choice can be held as a reference to an existing collection and image. No sample records.

## 7. Rules this changes

None. This family has no existing lock. The name field narrows a list already on the page. The shared search combobox remains separate. Only the go-mark glyph has a font fallback where Manrope lacks the arrow.

## 8. Questions for the owner

No blocking decisions. The opening photograph is a proposal for the first visit and gives no maker priority in the alphabet.

## 9. Not checked

- Chromium checks covered both languages at 320, 390, 760, 761, 900, 1050, 1051, 1440 and 1920px. At 390 and 1440px the directory also worked without JavaScript. Checked all 44 localized brand destinations, picture and caption matching, keyboard, reduced motion, touch emulation, combined filters, reset, history and language changes. The test browser used locally cached copies of the picture store’s actual files.
- Physical iOS and Android devices, Safari, Firefox, assistive technology and field performance remain unverified. No WordPress template, import, lock or live form changed. Some brand pages in the reduced review catalogue have no pilot collection. The photographs here come from the wider review records.
