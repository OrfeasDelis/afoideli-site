# Individual brand pages

## 1. Summary

**Family** `brand` · **Main example** Florim · **Second example** Ceramica Cielo · **Designer** GPT · **19 December 2026**

Orfeas asked, “Ok now design me the individual brand page as well. Use Florim as the main example but make sure it adapts to brands with multiple categories like Ceramica Cielo. Also make sure that the main page brand link, links to this page as well”

Orfeas added, “every time we add a brand we need to create a short description of its philosophy and design intention and area of expertise in its landing page.” He also asked to remove the collection snippet beneath it and keep the large scrollable preview on the right.

The opening now contains only the name and a short paragraph beside the photograph. The collection grid follows directly below. [Review the Greek and English introductions and their sources for all 22 profiles](introductions.md).

![Florim opening in Greek](screens/opening-el.jpg)

![Ceramica Cielo opening in Greek](screens/opening-cielo.jpg)

Florim opens on SensiColore in a room overlooking the mountains. Four photographs give a quick sense of the different surfaces. The first collection row moves from the warm floor of SensiTerre to the green wall of Tonalia and the stone look of La Roche. The other route through the same range is an [alphabetical index](screens/index-en.jpg).

Cielo opens on Itaca. Choosing bathroom furniture switches the lead photograph to Ares and leaves just Ares and Ermes in the range. See the [complete Cielo page](screens/cielo-el.jpg) and [furniture on a phone](screens/furniture-en.jpg).

Run `npm run preview` to see [Florim in Greek](http://localhost:3205/proposals/brand/), [Florim in English](http://localhost:3205/proposals/brand/en.html), [Cielo in Greek](http://localhost:3205/proposals/brand/cielo.html) and [Cielo in English](http://localhost:3205/proposals/brand/cielo-en.html). The stand has only the pilot destinations. The separate integrated review preview contains the complete catalogue and both entry points. The default WordPress preview still shows the existing theme.

![Desktop, Greek](screens/desktop-el.jpg)

![Phone, Greek](screens/phone-el.jpg)

![Phone, English](screens/phone-en.jpg)

## 2. The visitor

An architect may know a name like Rêves, a designer like Matteo Thun or a required look. A homeowner may recognise a room and want to see the pieces in it. The page answers who made it, what is available to explore here, which collection is shown and where to find details. **The main action is to open a collection.** Products and their specific choices remain one level deeper.

## 3. Sections, in reading order

| Section | Visitor’s question | What appears and its source | If absent | Phone |
| --- | --- | --- | --- | --- |
| Breadcrumb and identity | Which maker am I looking at and what do they make? | Home and Brands links from the shared frame, maker name from `brands.name`, one short paragraph from the existing localised `brands.summary`, based on the maker’s own collection material. No thumbnails or shortcut under it. | Omit an unsupported detail. Only link to makers that have a destination. | Shared compact breadcrumb above the title. Long names wrap. |
| Featured rooms | Which collection is in this room? | Up to four manually selected `collections.media.hero` images, each with a link using `slug`, a caption from `name`, and `keyFacts` Designer or Author where supplied. Category is the fallback caption. | Use the collection card if the hero is missing. A broken image gets the shared labelled placeholder. One image needs no controls. | Same composition at 3:2, with a name, arrows and horizontal swipe. The secondary credit stays on the wider layout. |
| Collection controls | Can I narrow this maker to the relevant range? | Distinct `category` values of the maker’s visible collections. A single tile category uses the recorded `sub` looks. Names come from the bilingual category taxonomy. Text filtering matches names, looks, lines and credits printed on cards. | Hide category choices for one category, the look selector below two assigned looks, search up to eight collections, and the index switch up to two. | The view control stays beside the heading. Filters sit underneath and can wrap. |
| Range | Which collection should I open? | One link per `collections.brand` match using `name`, `slug`, `media.card`, category or look, and documented Line, Author or Designer. Twelve at a time in the gallery, or all names in the A–Z index. | Omit missing metadata. Unclassified entries stay in All and search. Empty results offer a reset. With a single collection the opening links directly to it and the duplicate grid is omitted. | Two equal columns, or full-width rows in the index. The first newly revealed link receives focus after More. |
| Enquiry and footer | How can I ask Afoi Deli or change languages? | Existing compact shared enquiry and frame with language links. | Keep the shared fallbacks. | Existing responsive frame. |

**Entry points.** Keep the routes `/brands/<slug>/` and `/en/brands/<slug>/`. The homepage logo strip, directory rows, directory gallery and its changing preview photograph already use them. The homepage link to all brands remains a link to the directory. Render the new design at those same maker addresses. No redirects, selector in the homepage, or separate route for a maker’s second category are needed. The proposal’s relative language links pair each example for the stand.

**When a brand is added or refreshed.** Apply this editorial rule across every category. At the first collection scrape, read the maker’s own description and design notes. Identify the maker’s field, an idea that informs the work and one concrete design choice that illustrates it. Write one small paragraph in natural Greek and English, usually two sentences of about 20–30 words in total per language. Use the existing `scraping/<BRAND>/brand.json` fields `summary.el` and `summary.en`. Keep the supporting pages or documents in the source trail. One paragraph belongs to the maker across all categories.

Revisit the paragraph with every later collection. Keep it when it still represents the range. If the evidence is limited to one collection, name that example and narrow the claim. Leave unsupported statements out. When evidence is insufficient, flag the gap for review before publication. Avoid generic claims, biographies, totals and strings of product categories. Check both versions against the same source details and review their length on a phone.

The first collection digest creates a missing brand record. Later collection imports preserve it. For revised copy, check the source dates and run `npm run digest -- --brand scraping/<BRAND>` to refresh `content/brands/<slug>.json`. Verify the paired texts in the generated record and the two landing pages. Keep these steps in the collection workflow when building this family.

**Selection.** Florim’s other three rooms are Earthtech, Archeologie and Rêves. Cielo’s are Ares, Teseo and Ermes. Keep a representative from each populated category when possible. The four images are an introduction. The complete range below includes collections beyond those four. A category change restricts the available rooms and results together. Look and text filters work on the range alone. The address remembers the filters, view, featured image and batch on Back and when changing language. The arrows, keyboard, horizontal trackpad gestures and touch swipes move through the photographs. Vertical wheel movement scrolls the page. There is no timer.

## 4. Search and answers

**Heading outline**

- H1 Florim or Ceramica Cielo
  - H2 Συλλογές / Collections
    - H3 One collection name per result, starting with SensiTerre or Itaca in the default gallery
  - H2 Το αίτημά σας / Your enquiry
  - H2 Το αίτημά σας / Your enquiry, hidden until the shared form opens

| Question | Answer on the page | Evidence | Before scripts? | Missing evidence |
| --- | --- | --- | --- | --- |
| Who makes these collections? | Heading and introduction | `brands.name`, `summary` | Yes | Retain the name without unsupported biography. |
| What informs the work? | The single paragraph under the name | `brands.summary` with evidence from collected design notes and documented collection details | Yes | Restrict the wording to the supported example. |
| Which collection is shown? | Photograph and linked caption | `media.hero.alt`, `name`, `slug` | Yes, the first is visible | Fall back to the card or pending image. |
| Who designed it? | Caption or credit below the image in the range | `keyFacts` Designer or Author | Yes | Omit credit. |
| Which categories and looks can I explore? | Category choices, look options and printed card metadata | `category`, `sub`, `taxonomy/categories` | Yes, scripts reveal the controls | Only offer groups with a matching collection. Sixteen Florim records lack a look. |
| How can I find a known name, line or designer? | Search input and A–Z view of the same entries | `name`, `keyFacts` Line, Designer or Author | All names and links are present. Filtering and reordering need scripts. | Missing fields do not exclude an entry from the range. |
| What sizes, finishes and specific products are available? | Follow the named collection link | Collection and product records at the destination | Yes, via links | No inferred specifications or counts. |
| Can I ask about availability? | Shared enquiry and showroom contacts | Shared frame | Contacts and form markup are present | No promises. Sending is disabled in the private preview. |

**Images.** Use the record’s localised description of the room and visible material or fitting for each featured image. Card descriptions identify what is pictured, with a finish only when supported. Linked text gives the collection name. The lead has high fetch priority. All others use lazy loading with reserved space and the store’s responsive widths. No external images or new media fields are needed.

**Production.** This fixed proposal contains 71 Florim and five Cielo links as readable HTML. With scripts off the full range remains open. The WordPress build should use the existing indexed catalogue and cache the first page by maker and language. Serve further gallery batches through crawlable pagination, keep the index lightweight and apply filters across all pages. The proposal’s local sorting of a finite review set is for judging the interaction. The theme owns canonical links, alternates, metadata and structured data.

## 5. What changed from the page as it stands, and why

- A large name and one short description leave space for the actual rooms. The picture and caption form a single route into the featured collection.
- The previous pilot selection understated the range. The page now shows every matching collection, with a category choice only when the records support it. Cielo has Itaca, Enjoy and Teseo in sanitary ware, and Ares and Ermes in furniture.
- Product examples and save actions stay on the relevant product journey. The shared request band has no preselected collection.
- A manual gallery, a searchable range and an alphabetical layout cover visitors who arrive with a visual reference, a specification or a name.

| Greek | English |
| --- | --- |
| Συλλογές | Collections |
| Προηγούμενη φωτογραφία / Επόμενη φωτογραφία | Previous photograph / Next photograph |
| Κατηγορίες / Όλες | Categories / All |
| Είδη υγιεινής / Έπιπλα μπάνιου | Sanitary ware / Bathroom furniture |
| Αναζήτηση συλλογής / Καθαρισμός αναζήτησης | Find a collection / Clear search |
| Όψη / Όλες οι όψεις | Look / All looks |
| Πέτρα / Μάρμαρο / Terracotta / Ξύλο / Τσιμέντο | Stone / Marble / Terracotta / Wood / Concrete |
| Μέταλλο / Terrazzo / Διακοσμητικά / Μοτίβα / Καλλιτεχνικά | Metal / Terrazzo / Decorative / Patterned / Artistic |
| Προβολή συλλογών / Πλέγμα φωτογραφιών / Ευρετήριο Α–Ζ | Collection view / Photo grid / A–Z index |
| Περισσότερες συλλογές | More collections |
| Δεν βρέθηκαν συλλογές. / Καθαρισμός φίλτρων | No collections found. / Clear filters |
| Εικόνα σε αναμονή | Image pending |

## 6. Needs a field

None. The selected rooms and opening order are choices by Afoi Deli from existing records. No invented values. The unassigned looks can be filled from each maker’s documentation when supported.

## 7. Rules this changes

At the owner’s request, omit the usual jump link above the range. Keep the range directly after the introduction and featured photograph, with no intermediate section. The proposal has no existing family lock. The shared frame, homepage, theme, catalogue records and directory are unchanged in this branch.

## 8. Questions for the owner

None required to review the design.

## 9. Not checked

No physical phones, Safari, Firefox, assistive technology or live WordPress performance test. No form submission. The private preview is a static review copy.

Checked with Chromium at widths from 320 to 1920 pixels, including 760/761 and 1050/1051. Both examples passed keyboard, trackpad, reduced motion, link, filter, language, Back and no-script checks. Touch emulation covered swiping and homepage navigation. The integrated snapshot linked 22 profiles to 180 collections in each language. All six homepage logo destinations per language and both directory layouts were checked.
