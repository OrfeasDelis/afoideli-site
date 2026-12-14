# Faucets · Fantini Nostromo

## 1. Summary

**tap-collection** · Fantini Nostromo · GPT · 14 December 2026

> Can you make a faucets page as well?

Start with a close view of the mixer. Choose a finish and see which of the 42 models match. Open a model’s finish list to find the exact reference to copy or send to the showroom.

| Greek · 390 px | English · 390 px |
| --- | --- |
| ![Phone, Greek](screens/phone-el.jpg) | ![Phone, English](screens/phone-en.jpg) |

![Desktop, Greek](screens/desktop-el.jpg)

[Desktop in English](screens/desktop-en.jpg) · [Opening screen](screens/opener-el.jpg) · [Finish selected](screens/finish-el.jpg) · [Both part codes](screens/codes-el.jpg) · [Enquiry](screens/enquiry-el.jpg)

Run `npm run preview` on this branch to try [Greek](http://localhost:3205/proposals/tap-collection/) or [English](http://localhost:3205/proposals/tap-collection/en.html). The WordPress link on the pull request shows the existing theme.

## 2. The visitor

A homeowner might start with a finish. An architect might have a specific mounting position, spout projection or Fantini code. Both need to know which models match, what the photograph represents and which parts belong together. The main action is **enquire about the exact fitting**. The first screen takes the visitor straight to the matching models.

**Review this example.** Choose Matt British Gold PVD, basin mixers, wall mounting and 20 cm projection. Five models match. Open the finish control under the first one. The [product record](../../../../content/products/fantini-nostromo-5002e013b-4400m111a.json) lists **50 P6 E013B** for the selected external piece and **4400M111A** for the included built-in piece. Both travel together into the editable message. [Open this example in the local preview](http://localhost:3205/proposals/tap-collection/en.html?finish=matt-british-gold-pvd&kind=mixer&mount=wall&reach=20#products).

## 3. Sections, in reading order

The [collection](../../../../content/collections/fantini-nostromo.json) supplies collection facts. Each model comes from a [product](../../../../content/products/) whose `collection` is `fantini-nostromo`. The [brand](../../../../content/brands/fantini.json) supplies the maker. All are review records.

| Section | Visitor’s question | What appears and where it comes from | When missing | Phone |
| --- | --- | --- | --- | --- |
| Path and photographs | How does the fitting look close up and in a bathroom? | The existing Taps path, then `media.card` and `media.hero` in a horizontal gallery. The captions describe the objects identified in the alt text. | Use only documented views. Omit paging controls for a single image. A failed image gets the theme’s dot grid. | Swipe, choose a thumbnail or use the arrows. Tap the picture for the full frame. |
| Introduction | What collection is this? | Linked `brand`, category, `name`, localised `summary` and the existing collection save action. | Omit an absent summary. Keep identity and links. | Below the picture. The shorter save label keeps the line intact. |
| Finishes | Which models come in this finish? | Eleven genuine `colours[].swatch` images with their names and identifying marks. The marks match the middle component of every corresponding product `finishes[].note` in this pilot. Select one or All. | Hide a filter with no documented options. Keep a documented name if its image fails. | Two rows with six choices each including All. Tapping shows the full name and updates the model count. |
| Page links | Can I skip to the range? | Finishes, models, files and enquiry link to sections that exist. | Remove a link with its section. | A short row follows the shared header. |
| Model finder | Which type, mounting, projection or reference matches my brief? | Type from `type` and `use`. Mounting and projection from `keyFacts`. The ceiling model names its mounting in `type`. A second finish selector uses the same choice as the swatches. Search matches model, finish and included part codes. | Keep unclassified pieces in Other items. An unknown projection stays outside specific projection results. Offer Clear filters on empty results. | Code search spans the width. The four selectors fit two to a row. |
| Model groups | How do these pieces differ? | Washbasin has 30 mixers and nine spouts. Shower has one mixer. Two deck mixers lack a use. Each card links its `name` to its product, shows `media.card`, `type`, projection when known, and its own finish count or matching code. The save button keeps the model. | A record without a picture gets a linked name in the list. Omit unknown facts and empty groups. | Two across, four from 1051 px. The first eight basin models show different forms. Show all opens the rest. |
| Model details | Which code and parts do I specify? | The dialog reads the model’s own HTML table of `finishes[].name` and `note`. The included built-in piece comes from `scope.included`. Waste and designer come from that model’s `keyFacts`. A finish change here applies only to this fitting. | Omit unknown attributes. Show the code alone for a single piece. Without script, each card opens its complete table in place. | Photo over the facts, finish, codes, enquiry and copy action. Escape or Close returns to the card. |
| Details, files and showrooms | What does the maker say and how do I request a file? | One disclosure of `facts[]` beside `downloads[]` and the shared showroom link. Both files have status `request`. Each adds its own title to the enquiry. | Omit missing files, unverified statements and links to absent sections. The pilot has no similar collection to display. | The document rows and showroom section stack. |
| Enquiry | What will I send? | The compact form retains the collection. A model request attaches its product path and puts the selected finish and codes in the editable message. The collection supports `info` and `showroom`. | With no selection, use a general enquiry. A file request still identifies its document. | The request opens below its heading. Existing text survives adding another selection. |

**For the build.** Keep the selected finish in sync with the filter below. Preserve valid choices on reload, language switch and Back. A pasted reference works with or without spaces. The model link and shortlist entry identify the base model. The finish control opens the exact specification. Only explicit requests append a line. Repeating the same request leaves the existing line intact.

## 4. Search and answers

### Heading order inside the page

| Level | Greek | English |
| --- | --- | --- |
| H1 | Nostromo | Nostromo |
| H2 | Φινιρίσματα (11) | Finishes (11) |
| H2 | Μοντέλα (42) | Models (42) |
| H3 | Νιπτήρας (39) | Washbasin (39) |
| H4 | Οι 39 κωδικοί μοντέλων | Each of the 39 model references, beginning with 5002E904WF |
| H3 | Ντους (1) | Shower (1) |
| H4 | 5002E863B+4400M063A | 5002E863B+4400M063A |
| H3 | Άλλα είδη (2) | Other items (2) |
| H4 | 5002E895, 5002G995 | 5002E895, 5002G995 |
| H2 | Στοιχεία και αρχεία | Details and files |
| H2 | Showrooms | Showrooms |
| H2 | Ρωτήστε για το Nostromo | Ask about Nostromo |
| H2, visually hidden | Το αίτημά σας | Your enquiry |

### What the HTML answers

| Question | Where | Source | Before script? | If unknown |
| --- | --- | --- | --- | --- |
| Who makes Nostromo and what is it? | Path, title, summary and brand link | `brand`, `category`, `name`, `summary` | Yes | Omit unsupported copy. |
| Is the finish shown in the bathroom identifiable? | Gallery | `media.card.alt`, `media.hero.alt` | The scenes are described. The exact finish and article are unknown. | Keep captions at the documented level. Never infer a finish from lighting. |
| Which models support a finish? | Swatches and each model’s disclosure | `colours`, product `finishes[].id`, `name`, `note` | Yes, all 434 finish and code pairs. Filtering needs script. | Never give a model the entire collection palette by default. |
| Which fitting matches my mounting position and reach? | Model group, type and projection line | `use`, `type`, `keyFacts` and the ceiling spout’s `summary` | The types and dimensions are present. Filtering needs script. | Omit unknown projections. The ceiling spout’s 140 cm length has a separate label. |
| Which references go together? | Linked model number, finish table and included part | Product `name`, `finishes[].note` and `scope.included` | Yes | Keep the external reference separate. Omit an unverified built-in code. |
| Does it include a waste? Who designed it? | Model details | Product `keyFacts` | Yes | Omit either fact where absent. |
| What can I request? | Technical data, two document rows and compact form | Collection `facts`, `downloads` and `enquiry.types` | Yes. Filling the exact request needs script. | Omit absent actions and files. |
| Can I keep or share the selection? | Linked model, save, copy and enquiry controls | Model route, selected finish, visible dimensions and codes | The facts and links are present. Copy and save need script. | A blocked clipboard leaves the text selected for manual copying. |

**Picture text.** Use the translated scene descriptions on the two collection pictures. The model image names the article, type and actual photographed finish, Chrome. The enlarged image retains its own description. Thumbnail buttons carry their view names. Swatches have adjacent finish names. Duplicate thumbnails and swatch images have empty alt text. Reserve space for every picture and prioritise only the opening close-up.

**Discovery.** Keep the two collection addresses and real product links in the initial document. Use the collection as the preferred page in each language. The filter parameters reproduce a choice for the visitor. Keep these combinations out of the sitemap. The build should derive the title, summary, language links and structured data from the same visible facts. The 42 models are separate products.

## 5. What changed from the page as it stands, and why

- The close-up answers what the fitting looks like on a phone. The bathroom is a swipe away. The finish strip replaces the repeated dots under every model.
- The eight opening models show different forms and mounting positions. A visitor with a schedule can go straight to a reference instead of expanding 39 basin pieces.
- Each model has its own documented finishes. Choosing Matt British Gold PVD leaves 41 matches. Choosing Matt White leaves 36. Photographs stay in Chrome. The swatch and the reference change together.
- A quick view puts the included part beside the external piece. The enquiry carries the selected references and the visitor can edit the message before sending.
- Each product carries its own design credit. The collection credits Matteo Thun & Antonio Rodriguez. The 42 individual records credit Davide Mercatali on 35 models, Matteo Thun & Antonio Rodriguez on three, 967arch on three and CRS Fantini on one. Confirm a collection-wide credit before placing one beside the title.

### Wording for review

Section names are in the outline. The existing model names, finish names, technical facts, document titles and shared form retain their catalogue wording.

| Greek | English |
| --- | --- |
| Φωτογραφίες της συλλογής / Μεγέθυνση εικόνας | Collection photographs / Enlarge photograph |
| Μπαταρία νιπτήρα / Νιπτήρας και ντους | Washbasin mixer / Washbasin and shower |
| Προηγούμενη φωτογραφία / Επόμενη φωτογραφία / Κλείσιμο | Previous photograph / Next photograph / Close |
| Αποθήκευση / Στη λίστα | Save / Saved |
| Όλα / Φινίρισμα | All / Finish |
| Δείτε τα μοντέλα / Μοντέλα | Explore models / Models |
| Ρωτήστε μας / Αίτημα | Ask us / Enquiry |
| Σε αυτή τη σελίδα / Αρχεία | On this page / Files |
| Αναζήτηση κωδικού / Καθαρισμός | Find a code / Clear filters |
| Τύπος / Μπαταρίες νιπτήρα / Στόμια νιπτήρα | Type / Basin mixers / Basin spouts |
| Τοποθέτηση / Επιτραπέζια / Επίτοιχη / Δαπέδου / Οροφής | Mounting / Deck-mount / Wall-mount / Floor-mount / Ceiling-mount |
| Προβολή στομίου / Μήκος στομίου | Spout projection / Spout length |
| μοντέλο / μοντέλα / φινιρίσματα | model / models / finishes |
| Οι φωτογραφίες των μοντέλων δείχνουν το φινίρισμα Chrome. | Model photographs show the Chrome finish. |
| Δεν βρέθηκε μοντέλο με αυτές τις επιλογές. | No models match these choices. |
| Εμφάνιση όλων / Εμφάνιση λιγότερων | Show all / Show fewer |
| Στη φωτογραφία · Chrome | Shown in Chrome |
| Σχεδιαστής / Κωδικός Fantini | Designer / Fantini code |
| Εξωτερικό τμήμα / Εντοιχιζόμενο τμήμα | External piece / Built-in piece |
| Ζητήστε πληροφορίες / Αντιγραφή | Enquire / Copy details |
| Τα στοιχεία αντιγράφηκαν. / Επιλέξτε το κείμενο για αντιγραφή. | Details copied. / Select the text to copy. |
| Τεχνικά στοιχεία / Εικόνα σε αναμονή | Technical data / Image pending |

## 6. Needs a field

**This proposal needs no new field.** The following information would support a larger catalogue.

| Information | Who supplies it | Current fallback |
| --- | --- | --- |
| The exact model and finish shown in each room photograph | Fantini’s photography credits, verified by Afoi Deli | Identify only the documented type and scene. |
| A dedicated finish identifier, numeric projection with units, mounting and separate included part IDs | The maker’s technical sheets and finish list, mapped during import | This pilot uses the documented codes and facts. For a different supplier, verify its own format first. |
| Preferred model order and series credit | Afoi Deli chooses the opening eight and checks the credit against Fantini’s sources. | Proposed order in the HTML, individual designer credits in the details. |

## 7. Rules this changes

None.

## 8. Questions for the owner

- Does the opening mix of deck, wall and floor fittings reflect what you show clients first? I recommend keeping this variety and retaining the mounting filter for a specific brief.
- Should we keep the credit on each model? I recommend doing so until Fantini confirms how the series as a whole should be attributed.

## 9. Not checked

- No physical phone, Safari, Firefox or screen reader session. The screenshots use Chromium and the original catalogue pictures cached locally.
- No live WordPress submission, email delivery or published search metadata. The preview exercises the editable request before submission. The theme and all records remain unchanged.
- The full-page accessibility scan flagged the existing footer language links and English header list button because their accessible names differ from the visible labels. They belong to the shared frame.

**Checked here.** Greek and English at 26 widths from 320 to 1600 px, keyboard and touch, focus return, reduced motion, the gallery, missing images, saved models, filtering, code lookup, a reload and a language switch, empty results, tables with scripts disabled, copying with and without clipboard access, both file requests and a draft with two selected finishes. All 434 references matched their product records in each language. All 92 linked page addresses returned pages in the local preview. Automated checks found no accessibility violations in the proposed content at 320, 390, 761, 1051 and 1440 px or in the two dialogs at phone width. The schema check and all 1,440 repository tests passed.
