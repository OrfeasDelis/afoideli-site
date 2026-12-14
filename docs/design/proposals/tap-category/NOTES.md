# Taps category

## 1. Summary

**tap-category** · GPT · 14 December 2026 · `/categories/taps/` and `/en/categories/taps/`. The pilot is Fantini Nostromo.

> prepare me a suggestion for the faucets category page

Open on **collections**. Put four illustrated shortcuts beside the title so someone choosing a basin mixer can compare models across brands in one tap. Switching back to collections keeps those choices. The two views share a shortlist.

The saved preview contains one collection. This proposal also uses the other five actual collections and the standalone products in the repository to make cross-brand browsing testable. All are review records. The figures describe this snapshot only.

![Phone, Greek](screens/phone-el.jpg)

![Phone, English](screens/phone-en.jpg)

![Desktop, Greek](screens/desktop-el.jpg)

[First screen](screens/opener-el.jpg) · [Basin models](screens/basin-el.jpg) · [Filters](screens/filters-en.jpg) · [Slide](screens/slide-en.jpg) · [Manufacturer options](screens/options-el.jpg)

Run `npm run preview` at the repository root and open [Greek](http://localhost:3205/proposals/tap-category/) or [English](http://localhost:3205/proposals/tap-category/en.html). The WordPress Playground preview shows the existing theme. This proposal is independent of the Nostromo collection proposal.

## 2. The visitor

A homeowner might recognise the shape of a spout before knowing its name. An architect might already have a finish or an article number. Both need to reach a suitable collection or model. **Open the relevant card** is the main action. The plus saves it for later.

## 3. Sections, in reading order

| Section | Visitor question | Content and source | When missing | On a phone |
| --- | --- | --- | --- | --- |
| Identity | Who makes these taps and who supplies them? | Category label from `content/taxonomy/categories.json` for `taps`. Distributor from `site/settings.company`. Introduction links to `brands[].name` by `brand` on category records. | Omit unlinked makers. Without a translated introduction, keep the heading and navigation. | Title and two short lines above the use choices. |
| Use shortcuts | Can I go straight to a basin, shower, bath or bidet? | Buttons use `products[].use`. The pictures are `media.card` for 5002E804F, F5819WX3, F3114/6N and ZOX379, respectively. | Omit empty uses. Use another record from the same use if necessary, then the labelled dot grid. Keep products with no use under Products. | One row of four. Multiple pressed buttons include any of those uses. |
| View and filters | How can I narrow the catalogue? | Collections and Products tabs count unique IDs. Maker checkboxes use `brand`, the selector uses `collection`, and the text field reads model references, finish names and codes from `name`, `keyFacts` and `finishes[].name/note`. | Never infer a finish on a model from its collection. Keep the controls and a clear action for zero results. Offer Products for matches without a parent. | Filters expand in place. Result counts and removable filters remain visible when closed. |
| Collections | Which ranges fit my project? | `collections[].media.card`, maker, `name`, short line from `summary`, `intro` or `facts`, child count by `products[].collection`, documented finish total or designer from `keyFacts`. The pilot name links to its collection. | Drop unsupported facts. A collection with conflicting counts shows its designer instead. Use the dot grid if the photograph fails. | Two equal 4:5 pictures per row, name and facts. The longer line stays on wider screens. Three columns on desktop. |
| Products | Which exact model or code should I open? | `media.card`, `brand`, optional collection name, model reference, localized `type`, projection when recorded, count of documented options. Treemme uses the code in `keyFacts`. Manufacturer option names and references are in the initial HTML. | Omit absent facts. For Treemme, offer an enquiry for finishes. Keep a drawing if the record uses one. No made-up swatch. | Two square, contained pictures per row. Four on wide screens. Reveal twelve more at a time. |
| Detail for a record outside the pilot | What can I see before opening another page? | Each non-pilot card links to its own HTML fragment. A collection shows its summary, maker and a way to narrow Products. A model shows type, additional summary where distinct, available options and a link to contact. | The preview only serves Nostromo and its 42 product pages. Use native collection and product routes as soon as the corresponding pages exist. | Native dialog with stacked image and copy, Escape, backdrop and Close. With scripts off the fragment expands in the card. |
| Visit | Where can I take my list? | Existing assistance band, contact destination and showroom names. Proposed wording fills the existing `site/settings.assist.title` and `.body` placeholders in this snapshot. | Keep contact even if a showroom is omitted. | Existing stacked band and common footer. |

The combined filters use **any** of the checked brands and **any** of the pressed uses, then intersect those with the collection and reference. A product with two uses counts once. The search ignores case, accents, punctuation and spaces. It accepts either localized finish label when provided. It matches text in the maker's options, so a search for PVD can find several choices on one card. The picture remains the representative product image. Picking an exact finish belongs on the linked model or collection page.

Six collections have 225 children. Another 31 Zucchetti records have no collection. There are 256 products altogether. The four use counts are 104 basin, 56 shower, 44 bath and 9 bidet. They overlap. 71 records have no use, including those 31. The cards in a filtered collection list distinguish the number of matching models from the total in the range.

## 4. Search and answers

### Heading outline

- H1 Μπαταρίες / Taps
  - H2 Συλλογές / Collections, visually hidden after enhancement. H3 for each collection name.
  - H2 Προϊόντα / Products, visually hidden after enhancement. H3 for each model reference.
  - H2 for the open detail dialog only, named by its collection or model.
  - H2 Δείτε τα φινιρίσματα από κοντά / See the finishes in person.

### What the HTML can answer

| Question | Where | Evidence | Before scripts? | If absent |
| --- | --- | --- | --- | --- |
| Whose taps does Afoi Deli offer? | Heading and introduction | Category label, company and joined brand names | Yes | Omit a maker without a record. |
| What can I choose for a given fixture? | Use buttons and product cards | `use`, `type` | Yes for labels and types. Filtering requires script. | Leave the model in the full index. |
| Does the collection include a matching product? | Tabs and collection cards | Child `collection` and matched product IDs | Yes for totals. Filtered counts are live. | Show the standalone match under Products. |
| What distinguishes one range from another? | Collection captions and summaries | Collection `summary`, `facts`, `intro`, `keyFacts` | Yes | Omit a claim or substitute a documented fact. |
| What reference should I request? | Product name, type, option details and pilot product links | Model `name` or Code fact, `finishes[].note` | Yes | Never synthesize a code. Open the model or enquire. |
| Can I order this exact combination? | Model detail or enquiry | A finish entry can identify an option. It cannot establish compatibility, current supply or timing. | Only documented options | Ask Afoi Deli to confirm. No availability claim. |
| Where can I arrange a visit? | Assistance band and footer | Contact route and shared showroom records | Yes | Keep the contact link. |

**Pictures.** The four shortcuts have empty alternatives because their adjacent labels describe the action. Collection photographs describe the named fixture, setting and documented finish. Product alternatives give the reference, type and photographed finish when known. A technical drawing is identified as a drawing. Missing images retain their frame and the translated pending label.

### Publication decisions

| Area | Proposal | Implementation status |
| --- | --- | --- |
| Intent and identity | One bilingual category for browsing several manufacturers through Afoi Deli. | Shown in the proposal. |
| Visible evidence | Facts and options follow the records above. No generic FAQ, offers or aggregate rating. | Mapped and checked against the repository. Maker verification remains separate. |
| Readable structure | Serve both lists and meaningful links in HTML. The proposal enhances that HTML with tabs, refinements and progressive disclosure. | Verified in the snapshot. For a growing catalogue, serve crawlable paginated links. |
| Metadata | Use translated category and company for title, a short description of the actual range, and the reviewed lead card for sharing. Preserve editorial overrides. | Pending. Assign one WordPress output owner for each tag. |
| URLs and translations | Self-canonical `/categories/taps/` and `/en/categories/taps/`, paired by category ID with reciprocal language links. Confirm legacy redirects against the live inventory. | Review pages switch between sibling proposal files. Production routing and redirects pending. |
| Discovery | Only published language pages go in the sitemap. Filter state is local and generates no indexable combinations. Index manufacturer, collection, product type and codes for internal search. | Local filters work. Publishing, site search and sitemap checks pending. Keep review builds out of the public index. |
| Structured data | One CollectionPage with a truthful ItemList of visible destinations, emitted once by the chosen WordPress owner. | Pending. No structured data added here. |
| Media and performance | Reserve aspect ratios, prioritize the first range photo and defer offscreen images. Use responsive derivatives and keep source IDs and credits. | Dimensions and loading illustrated. Review payload is deliberately comprehensive. Production pagination, image sizes, rights and performance measurements pending. |

## 5. What changed from the page as it stands, and why

- A single pilot card followed by a long grouped list made cross-brand comparison hard to judge. Visitors can now begin with a photograph or a use.
- The second view keeps a model with its options, even when its use overlaps with another group. A maker reference can bypass the group names.
- The category has its own scoped styles and script. The frame, shortlist component and assistance layout are unchanged. The review language URLs point to the paired files.
- Original model names, codes, manufacturer labels and technical values remain record content. The proposed interface and shortened editorial lines follow.

| Ελληνικά | English |
| --- | --- |
| Μπαταρίες | Taps |
| Οι Αφοί Δελή παρουσιάζουν συλλογές μπάνιου των Fantini, Fima, Treemme και Zucchetti. | Explore bathroom fittings by Fantini, Fima, Treemme and Zucchetti at Afoi Deli. |
| Προϊόντα ανά χρήση | Products by use |
| Νιπτήρας · Ντους · Μπανιέρα · Μπιντέ | Basin · Shower · Bath · Bidet |
| Προβολή καταλόγου | Catalogue view |
| Συλλογές · Προϊόντα · Φίλτρα | Collections · Products · Filters |
| Κατασκευαστής · Συλλογή · Όλες οι συλλογές | Brand · Collection · All collections |
| Κωδικός ή φινίρισμα | Code or finish |
| π.χ. 5002E804F, PVD | e.g. 5002E804F, PVD |
| Εμφάνιση · Καθαρισμός · Αφαίρεση | Show results · Clear all · Remove |
| Περισσότερα προϊόντα · από | More products · of |
| Προβολή · επιλογές · φινιρίσματα · προϊόντα | Projection · options · finishes · products |
| Προϊόντα συλλογής · Δείτε τα προϊόντα | View products |
| Επιλογές κατασκευαστή · Κλείσιμο | Manufacturer options · Close |
| Ζητήστε πληροφορίες | Enquire |
| Επικοινωνήστε μαζί μας για τα φινιρίσματα του συγκεκριμένου μοντέλου. | Contact us about finishes for this model. |
| Δεν βρέθηκαν αποτελέσματα. Αφαιρέστε ένα φίλτρο ή αλλάξτε τον κωδικό. | No matches. Remove a filter or change the code. |
| Τα προϊόντα που βρέθηκαν δεν ανήκουν σε συλλογή. | The matching products are listed individually. |
| Εικόνα σε αναμονή | Image pending |
| Ορείχαλκος ή ανοξείδωτο ατσάλι AISI 316/316 L | Brass or AISI 316/316 L stainless steel |
| Λαβές από μάρμαρο, ρητίνη ή καρυδιά | Handles in marble, resin or walnut |
| Ανοξείδωτο ατσάλι AISI 316L | AISI 316L stainless steel |
| Μπαταρίες μονής λαβής από ορείχαλκο | Single-lever mixers in brass |
| Κάθετη ή σταυρωτή διακόσμηση | Vertical or cross decoration |
| Χρώμιο, μαύρο ματ και βουρτσισμένο νικέλιο | Chrome, matt black and brushed nickel |
| Η Slide περιλαμβάνει μπαταρίες, εξαρτήματα ντους και αξεσουάρ σε έξι φινιρίσματα. Η εναλλακτική λαβή ή ροζέτα έχει δικό της κωδικό. | Slide includes taps, shower fittings and accessories in six finishes. Alternative handles and wall rosettes have separate codes. |
| Δείτε τα φινιρίσματα από κοντά | See the finishes in person |
| Αποθηκεύστε τις επιλογές σας στη λίστα και κλείστε ραντεβού στο Περιστέρι ή στο Κολωνάκι. | Save your choices to your list and book a visit in Peristeri or Kolonaki. |

## 6. Needs a field

- Afoi Deli can choose the order of collections, featured models and representative product ID per use. The proposal uses the records specified above. The fallback can use the first eligible item with a picture.
- Afoi Deli should approve localized category introductions and short collection lines, with `summary` as a fallback. The two assistance strings already have fields.
- Confirm the use of unclassified products from the maker's documents before adding tags. Keep standalone products independent unless a maker establishes a collection relationship.
- Treemme's introduction mentions 12 finishes, its colour list has 10 entries and the 12 models have no documented finish choices. Ask Treemme to reconcile the list. Veloce has nine base finishes with decorative variants. Slide options can include separate handles and rosettes. Distinguish base finishes, decoration and accessory codes in the data before offering an exact finish selector across makers.

## 7. Rules this changes

None. There is no category lock. No theme, record, import or shared stylesheet changes.

## 8. Questions for the owner

- Should Collections remain the default when more brands are added?
- Should a maker code always go straight to Products, as shown here?

## 9. Not checked

- No changes were made to WordPress. Production routing beyond the pilot, real enquiry delivery, search indexing, live redirects and field performance remain unverified.
- Checked in Chromium, including both languages, mobile and desktop widths from 320 to 1720 px, keyboard interaction, reduced motion, scripts off, empty results, missing images, saved items and the inline previews. The screenshots use the original picture-store files cached for the browser. Physical devices, Safari, Firefox and a screen reader remain untested.
- All six collection cards, 256 model records and 3,111 option rows were compared with the repository in both languages. These checks cover transcription and relationships. They do not certify supplier information.
