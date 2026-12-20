# Furniture collection · Draft

## 1. Summary

**Family** `furniture-collection` · **Example** Inda Testadura · **Designer** GPT-6 (Codex) · **17 December 2026**

> Ok lets go ahead with Testadura as the main example. Draft the furniture collection page and make sure the design adapts to the other three collections as well.

Start with a room and two choices. For Testadura, the visitor can compare basin tops or go straight to frame finishes. Each card opens its finishes in the grid, with the maker's pairing notes beside them. A visitor can go to the product, save it with **+** or ask about the exact model.

**Review the draft here.** The WordPress preview still shows the existing theme. These are eight linked static pages in the proposal folder. There are no changes to the category proposal, records, theme, shared components or locks. D-113's data work is still needed before the production build.

[Desktop · Greek](screens/desktop-el.jpg) · [Phone · Greek](screens/phone-el.jpg) · [Phone · English](screens/phone-en.jpg) · [Open finishes](screens/tops-en.jpg) · [Ares](screens/ares-en.jpg) · [Smile](screens/smile-en.jpg) · [Street](screens/street-en.jpg) · [Street on a phone](screens/street-phone-el.jpg)

![Testadura, desktop in Greek](screens/desktop-el.jpg)

<details>
<summary>Testadura on a phone · Greek</summary>

![Phone, Greek](screens/phone-el.jpg)

</details>

<details>
<summary>Testadura on a phone · English</summary>

![Phone, English](screens/phone-en.jpg)

</details>

### Try the same design with four collections

Run `npm run preview` from the repository root. Start at [Testadura in Greek](http://localhost:3205/proposals/furniture-collection/) or [Testadura in English](http://localhost:3205/proposals/furniture-collection/en.html). The other three collections are linked above the enquiry band on every page. The footer switches languages within the same example.

| Collection | Greek | English | What to try |
| --- | --- | --- | --- |
| Inda Testadura | [index.html](index.html) | [en.html](en.html) | Compare LEONARDO FUSION's top and basin pairings with RAFFAELLO's 20 finishes. Filter by material or made-to-measure availability. |
| Ceramica Cielo Ares | [ares.html](ares.html) | [ares-en.html](ares-en.html) | Inspect one vanity and its dimensions. Open ceramic, lacquer and wood independently. |
| Zebis Smile | [smile.html](smile.html) | [smile-en.html](smile-en.html) | Choose push-to-open and TOP 046. Open MATRIX 070 to see the photographed parts. |
| Antonio Lupi Street | [street.html](street.html) | [street-en.html](street-en.html) | Choose double sink and closed sides. Copy a reference or ask about sheet page 29. |

**Why the draft counts 21 tops.** Inda's source has 25 cards. Two unnamed cards lead back to Testadura. GIGLIO and LEONARDO lack readable product records. LEONARDO FUSION is a separate, recorded top. Of the 21 available models, CRETA, KONA, PANAREA 45 and PANAREA 50 have conflicting compatibility evidence. They retain a visible warning with the reason in the open panel. None is featured in the opening eight. Check the [collected source](../../../../scraping/INDA/TESTADURA/data/collected.json) under `collection.washbasinCards`, `unreadProducts` and `products[].sheet.notes`.

![RAFFAELLO with named finish samples and model-specific actions](screens/tops-en.jpg)

<details>
<summary>Ares · one vanity with three finish groups</summary>

![Ares, basin finishes open](screens/ares-en.jpg)

</details>

<details>
<summary>Smile · complete compositions with individual parts</summary>

![Smile, MATRIX 070 parts shown](screens/smile-en.jpg)

</details>

<details>
<summary>Street · a system with 44 configurations</summary>

![Street, double sink with closed sides](screens/street-en.jpg)

![Street, reference and enquiry on a phone](screens/street-phone-el.jpg)

</details>

## 2. The visitor

A homeowner or architect has seen a room. They need to identify the piece, check what the photograph includes, see which choices are documented and keep enough detail to discuss the installation.

**Main action — choose a piece.** Open its product page. For Street, where there are no products, choose the configuration to enquire about. Saving a collection or a model remains a separate action. A colour sample alone never implies a confirmed configuration.

## 3. Sections, in reading order

The opening, related links and enquiry band are common. The middle follows the available records. A future module can use the product card once it has its own record. No empty module section appears.

| Section | Visitor question | Content and source | When missing | Phone |
| --- | --- | --- | --- | --- |
| Breadcrumb and gallery | Where am I and how does it look in a room? | Category, collection, captioned photographs from collection `media.hero`, `card`, `portraits` and linked Smile product cards. Arrows, swipe, keyboard and full image. | Drop absent views and single-photo controls. Failed photographs get the shared dot grid. | Gallery first, arrows beside the caption, full image on tap. |
| Introduction | What is it and where do I start? | Maker from `brand`, `name`, designer from `keyFacts`, short description from `intro`, `summary` and facts. Two anchor links with counts and a collection save. | Hide missing designer, count or section link. Keep a plain description. | Name, description and full-width links follow the photo. |
| Testadura tops | Which basin will suit me? | Linked products by `collection`, `name`, `slug`, `type`, `media.card`, `finishes`, `downloads`. Material and eight made-to-measure flags also use Inda sheet evidence. Show eight first, then all. | Unknown material remains under All. Omit unsupported dimensions, codes, photos of finishes and sheet requests. | Two cards per row. Open one full-width panel below its row. |
| Testadura frame | What can I change on the furniture? | 56 series names from `colours`, grouped from `collection.finishes`. Frame, structure and optional side and bottom cladding from the maker's introduction and `optionalCladding`. | Name only when no swatch is verified. Withhold the provisional 42 cladding finishes. | Groups expand below a brief explanation. |
| Ares unit and finish groups | How big is the unit and which finishes belong to which part? | One linked unit. `keyFacts` gives 80 × 55 × 88 cm in width, depth, height order. Product `summary`, `finishes` and maker evidence give tap-hole choices, 27 ceramic, 18 lacquer and 5 wood finishes. | Hide absent groups or dimensions. Keep one product address across both categories. | Image and dimensions together above native disclosures. |
| Smile sets and charts | What do I see in the room? | 20 products with storage traits and 17 basin references from `summary` and maker parts lines. Expand base, top where stated, basin and mirror. Four `charts[].image` links and 53 printed codes transcribed alongside. | Omit unlisted parts. Quote contents and finish eligibility need confirmation. | Two cards across, parts in a row below, two charts across with expandable codes. |
| Street configurations | What do I specify? | `configurations.rows[].cells` grouped by seven basin types. Preserve 44 sheet references, installation, article, page, applicable left version and power. Each reference can be copied or added to the enquiry. | Never create a product, price or configuration save. Show only supplied qualifiers. | Compact table with installation visible, actions under the article. |
| Street technical details | Which installation details need checking? | `technical.rows`, `facts`, configurations and `downloads` provide five tap-hole options, lighting, overflow and four PDF requests. | Suppress missing facts and unavailable files. | Files above technical details. |
| Further browsing and enquiry | How do I keep going or ask for help? | Same-category examples from collection and brand names. Shared `enquiry` context, linked model identity or a full Street reference. | Omit missing alternatives. Retain the shared collection enquiry. | Stack links and keep the existing enquiry band. |

The product name and image lead to the same product. The adjacent **+** toggles the saved list. Opening details moves focus to Close. Escape restores the opener. Filter counts follow the other criterion, and zero-result combinations are disabled. Long lists and all model details remain readable without scripts. Native disclosures still work. Any explicit enquiry appends a distinct reference, leaving typed text in place.

## 4. Search and answers

### Heading order inside the page

| Example | Outline |
| --- | --- |
| Testadura | H1 Testadura → H2 Washbasin tops → H3 each top → H4 its expanded model name → H2 Frame & finishes |
| Ares | H1 Ares → H2 Cabinet with ceramic basin → H2 Finish groups |
| Smile | H1 Smile → H2 Compositions → H3 each composition → H4 its expanded model name → H2 Colour charts |
| Street | H1 Street → H2 Configurations → named tables with captions → H2 Technical details & files |
| All four | Finish with H2 Ask about [collection] → H2 Your enquiry (visually hidden). The other collections use labelled navigation. |

| Question | Where answered | Evidence | In initial HTML? | If unknown |
| --- | --- | --- | --- | --- |
| Who designed and makes this collection? | Introduction | `brand`, brand name, `keyFacts` | Yes | Omit the design credit. |
| Which exact piece is pictured? | Caption, range | `media`, product `name`, `slug` | Yes | Describe the scene without a product link. |
| Which top or basin material can I choose? | Top card, panel | `type`, `finishes`, sheet notes | Yes | Keep the card unclassified and explain any conflict. |
| Does it fit my width? | Card, unit dimensions, model notes | `keyFacts`, `sheet.madeToMeasure`, future `formats[]` | Yes, where known | Ask about the chosen model. Never parse width from a name. |
| Does the top fit this furniture? | Visible compatibility warning and model note | `sheet.notes` against series listing | Yes, where documented | Ask for confirmation before specifying. |
| What finishes go together? | Inline panel, frame section, Ares groups | `finishes[]`, `colours[]`, maker pairings | Yes | Separate parts and state only documented pairings. |
| What does the set include? | Smile parts, chart captions | `summary`, collected parts, `charts[]` | Pictured parts, yes. Contract scope, no. | Confirm inclusions in the quote. |
| Which Street version and document should I request? | Configuration table and technical details | `configurations`, `technical`, `downloads` | Yes | Preserve article text. No inferred size, unit or version. |
| Can I keep it or ask about two options? | Save, item links, shared form | Stable collection and product IDs, sheet page for Street | Links and context are present. Save, copy and prefill use script. | The text and reference are readable and selectable. |

**Picture descriptions.** A room names the collection, the visible furniture and a distinguishing feature. A top names the model, viewpoint and visible basin location. A vanity or composition names the piece and visible parts. A chart describes the material family, with its codes also in text. A swatch repeating an adjacent name and a decorative preview strip have empty alt text. The enlarged view keeps the original description.

## 5. What changed from the page as it stands, and why

The preview currently includes Ares as the furniture pilot. Testadura gets the same frame and a room-led opening. The generic fittings layout gives way to two direct routes to the relevant choices. The sanitary collection's gallery and save conventions stay familiar. The proposal stylesheet scopes changes to `.fc`.

- The eight opening models illustrate different materials and types of basin. Save the collection once or save individual products. Keep specific dimensions and order codes on the product where a maker ties them to an exact version.
- Show a model's own finishes or pictured parts in place. Round samples use maker images. Names and printed codes remain legible without the image. No recolouring, automatic cross-product of options or in-house configurator.
- Adapt the number of controls to the evidence. Ares needs no filter. Smile can be searched by storage and basin. Street needs type and installation, with one collection save and references for individual enquiries.
- Keep one identity for a product across categories. On the built site, resolve language and related links through the normal site routes. Companion files link to one another here to make all four examples reviewable.

### Wording for approval

Pairs in each row follow the same order. Model, finish, designer and article names follow the records.

| Ελληνικά | English |
| --- | --- |
| Φωτογραφίες συλλογής · Φωτογραφίες της συλλογής | Collection photos |
| Προηγούμενη φωτογραφία · Επόμενη φωτογραφία · Κλείσιμο | Previous photo · Next photo · Close |
| Εικόνα σε αναμονή · Σχεδιασμός · Στη συλλογή | Image pending · Design · In this collection |
| Αποθήκευση · Αποθηκεύτηκε · Προσθήκη στη λίστα επιλογών | Save · Saved · Add to saved list |
| Ρωτήστε μας · Ρωτήστε για τη σειρά [όνομα] · Ρωτήστε για το μοντέλο | Enquire · Ask about [name] · Ask about this model |
| Ζητήστε τεχνικό φύλλο · Τεχνικό φύλλο · Ρωτήστε για τα φινιρίσματα | Request technical sheet · Technical sheet · Ask about finishes |
| Εμφάνιση όλων · Καθαρισμός · Καθαρισμός φίλτρων | Show all · Clear · Clear filters |
| Πάγκοι νιπτήρα · Υλικό νιπτήρα · Όλα τα υλικά | Washbasin tops · Basin material · All materials |
| Κεραμικό · Γυαλί · Gres · Mineral marble / Mineralguss · Solid surface | Ceramic · Glass · Stoneware · Mineral marble / Mineralguss · Solid surface |
| Στα μέτρα σας · Ελέγξτε τη συμβατότητα | Made to measure · Check compatibility |
| Φινίρισμα · Φινιρίσματα · Δείγμα φινιρίσματος · Δείγμα νιπτήρα | Finish · Finishes · Finish sample · Basin sample |
| Πλαίσιο & φινιρίσματα · Ματ · Λείο ξύλο · Ξύλο με χαραγμένη υφή · Ραβδωτό ξύλο | Frame & finishes · Matt · Smooth wood · Scratched wood · Stripes wood |
| Έπιπλο με νιπτήρα · Έπιπλο με κεραμικό νιπτήρα · Πλάτος × βάθος × ύψος · Δείτε το Ares | Vanity unit · Cabinet with ceramic basin · Width × depth × height · View Ares |
| Ομάδες φινιρισμάτων · Νιπτήρας · Κεραμικό · Έπιπλο · Λάκα · Ξύλο | Finish groups · Basin · Ceramic · Cabinet · Lacquer · Wood |
| Συνθέσεις · Χώροι αποθήκευσης · Νιπτήρας · Όλοι οι τύποι · Όλα τα μοντέλα | Compositions · Storage · Basin · All types · All models |
| Δύο συρτάρια · Τέσσερα συρτάρια · Ένα συρτάρι · Ανάκλιση · Άνοιγμα με πίεση · Ράφια | Two drawers · Four drawers · One drawer · Tilt-out · Push-to-open · Shelving |
| Μέρη σύνθεσης · Βάση · Πάγκος · Νιπτήρας · Νιπτήρες · Καθρέπτης · Καθρέπτες | Parts shown · Base · Top · Washbasin · Basins · Mirror · Mirrors |
| Χρωματολόγια · Άνοιγμα χρωματολογίου · Κωδικοί | Colour charts · Open colour chart · Codes |
| Λάκα · Γυαλιστερή ή ματ / Μελαμίνη / Κόντρα πλακέ με καπλαμά δρυός / Επιφάνειες | Gloss or matt lacquer / Melamine / Oak-veneered plywood / Surfaces |
| Διαμορφώσεις · Τύπος · Τοποθέτηση · Όλες οι τοποθετήσεις | Configurations · Type · Installation · All installations |
| Νιπτήρας εκτός κέντρου · Νιπτήρας στο κέντρο · Διπλός νιπτήρας · με κανάλι · Επιφάνεια με ποδιά | Off center sink · Centered sink · Double sink · with canal · Top with backsplash |
| Μεταξύ τοίχων · Με κλειστά πλαϊνά · Αριστερή εκδοχή | Within walls · With closed sides · Left version |
| Σελ. · Σελίδα φύλλου · Κωδικοί · Αντιγραφή · Αίτημα | Page · Sheet page · Articles · Copy · Enquire |
| Αντιγραφή στοιχείων διαμόρφωσης από τη σελίδα · Αίτημα για τη διαμόρφωση | Copy reference for sheet page · Enquire about configuration |
| Η αναφορά αντιγράφηκε · Επιλέξτε το κείμενο για αντιγραφή | Reference copied · Select the text to copy |
| Τεχνικά στοιχεία & αρχεία · Οπές μπαταρίας · Υπερχείλιση · Φωτισμός | Technical details & files · Tap holes · Overflow · Lighting |
| Τεχνικό φύλλο Street · Φύλλο προϊόντος Street · Οδηγίες Street · Οδηγίες BESTREET | Street technical data sheet · Street product sheet · Street manual · BESTREET manual |
| Άλλες συλλογές επίπλων μπάνιου · Όλα τα έπιπλα μπάνιου | Other bathroom furniture collections · All bathroom furniture |

## 6. Needs a field

No invented product, specification or swatch is used. A few facts are transcribed from the collected maker documents for this draft. The build should read normalized records, with a source for each technical assertion.

| Who supplies it | Information for the build |
| --- | --- |
| Afoi Deli, from maker evidence | Product kind, mounting, secondary category, confirmed inclusion and the collection-to-product relation. Use D-113's single product identity, including units also found under sanitary ware. |
| Inda | Recheck the provisional series copy and finish names, obtain genuine swatches, separate cladding options and verify the four disputed pairings. Recover GIGLIO and LEONARDO. The series sheet is unavailable. Requests are offered where product documents exist. |
| Inda, from each sheet | Distinguish top material from basin material. Record supported pairings, finish codes, width, depth, unit, version, made-to-measure eligibility, article and restrictions together. BOTTICELLI, MANTEGNA and CARAVAGGIO FREE remain outside named basin material filters pending clarification. A colour code does not identify a complete vanity. |
| Ceramica Cielo | Keep finish groups and part codes separate for basin and furniture. Supply compatible combinations and a matching picture before any visual preview of a selected combination. |
| Zebis | Structured photographed parts, quoted inclusions, basin reference, storage features and chart codes, with verified chart eligibility by set and part. Numbers in names such as MATRIX 070 are model references. |
| Antonio Lupi | Retain sheet edition, page, installation, article, type and qualifiers together. Confirm the units in drawings and any mapping from a room photo to a precise version. The draft keeps “prof. 40” and “prof. 47” as part of the maker's article wording. |
| Afoi Deli | Choose the opening order and further collections. Supply a verified maker configurator link if available. The model and collection references in a real enquiry should keep their stable IDs. |

## 7. Rules this changes

None. There is no furniture collection lock yet. The category and sanitary locks stay intact. This is a draft made during the D-113 data work at the owner's request. It does not complete that work or approve a WordPress build.

## 8. Questions for the owner

- Should the four disputed tops stay visible with the compatibility warning at launch? I recommend withholding them from live Testadura results until Inda confirms the combinations.
- Is the default first eight a good showroom selection? The draft leads with LEONARDO FUSION, ALICUDI, RAFFAELLO and CARAVAGGIO FREE to show four different choices early.

## 9. Not checked

- The stand serves Ares as the furniture pilot. Some real product and maker destinations are outside the stand's current catalogue. URLs were checked against slugs. The other collection examples run inside this proposal. No live enquiry, delivery of a PDF, import or deployment was attempted.
- Tested in Chromium at 320, 360, 390, 760, 761, 980, 1050, 1051 and 1440 px, both languages. Checked reduced motion, keyboard navigation, dialog focus, Escape, disclosure focus, filtering, expansion, save persistence, multiple enquiry references, Street copy, an image failure and readable content without scripts. Automated accessibility scans of the main content passed on desktop and phone. No physical device, Safari, Firefox or screen reader test.
- Screenshots use the actual picture-store files cached for repeatable rendering. Network timing, live availability of every asset and the unconfirmed maker claims remain untested.
