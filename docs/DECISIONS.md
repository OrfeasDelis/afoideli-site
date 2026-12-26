# Decisions

Newest first. Each entry says what was decided, why, and who decided it. The owner's words are quoted where he
gave them. An entry marked **awaiting the owner** was made by a build session so that work could continue, and he
can overturn it.

A decision is changed by a new entry that names the one it replaces. Old entries are not edited.

The decisions of the earlier Next.js build are in the `afoideli-web` repository (`docs/DECISIONS.md`). Those that
still bind were carried into `docs/rules/standing-decisions.md`.

## D-234 · 2026-12-26 · The kitchen variation's page is approved and locked

**Decided by the owner.** He merged the build of the kitchens, #162, #163 and #164, on 26 December 2026 at 16:03 Athens time (#164 as `b732c8d`), and wrote: "All merged, do all else".

1. `kitchen-product` is locked as built (D-232).
2. #163 and #164 were merged into the branches they stood on, not into `main`, which held the first alone. One pull request brings both to `main` unchanged, with this lock. D-233 is the number of the mirrors' build (#165).

## D-233 · 2026-12-26 · Mirrors on the tiles' page, by kind and by what the maker documents

**Decided by the owner**, by merging the design of #158 and in his build brief of 26 December 2026: "Same navigation and layout as tiles, normalize
categories and filters as well." And: "Use Collage and additional official mirror references for this design only." Merging the pull request approves the build.
The numbers D-230 to D-232 are those of the kitchens' builds (#162 to #164), open at the same time.

It replaces D-216 for the mirrors' category page alone. The fourteen primary categories, the furniture catalogue and every other category stay.

1. **One page, two states.** `/categories/mirrors/` stands on the tiles' opener, line, tools, cards, sheet and script (`AFOIDELI_LCAT_BY_KIND`). Each control shows only where it
   offers a choice: the line and the menu's fold from two kinds, a filter where it narrows, the second view where a collection has a model. With Collage alone it is one
   photograph, the collection, its maker's profile and the way to its 21 codes.
2. **One kind each, from evidence**: a cabinet, else a shelf of its own, else a decorative piece, else its one way of mounting. Kinds and filters are written once, in both
   languages and in order (`AFOIDELI_LISTING_PIECES['mirrors']`, `AFOIDELI_LISTING_MIRRORS`); the menu, the line, the filters and the addresses read them.
   A mirror of no one kind stands in «Όλοι» and `npm run content:check` names it.
3. **`mirror` is a new, optional part of a collection or a product**: storage, decorative, shape, mounting, lighting, frame, size, the documented `versions` and the source. A
   filter asks for one version that meets every choice, and counts a model once. What a maker does not say meets no choice. Widths compare in millimetres, at 500, 700 and 900
   inclusive. Optional, so `schema/VERSION` stays 6. Integrity rule 2: mirrors alone state it.
4. **A collection without a model of its own is one of the models too**, marked «Συλλογή», so that a view never loses it.
5. **The codes a maker prints only for a whole collection are references** (`codes` of the record), listed on the collection's page and found by the search, whole and whatever
   the capitals: `?cod=COLLAGE353W#references`. They are no product, variant, saved item or enquiry item, and no photograph, build, size or light is tied to one.
6. **The design's eight sample collections are nowhere** in the records, the store, the theme or the search. A populated page is tested on invented records
   (`tests/fixtures/mirrors.mjs`).

**Decided by the build, for the owner:**

- Collage's record states two things of every mirror in it: decorative, for the printed collages, and a metal frame, which both builds of its data sheet print. The design
  classed it so. Nothing else about it is stated.
- The codes are listed on Collage's own page, not on the category's: the address, the search and a later catalogue all lead to one place. They are plain links, not the design's selector.
- With Collage alone the page names it once more under the photograph, with its summary: without that, the two links would have no place.
- A mirror product opens on the shared product sheet (D-215), which until now did not list mirrors.
- A collection filed under another category whose products include a mirror shows that mirror among the models; the collection itself needs `alsoIn: ["mirrors"]`.
- `media.hero.position` of Collage is `50% 19%`, the design's crop: both printed heads stay in the opener.

## D-232 · 2026-12-26 · A page for each kitchen variation

**Decided by the owner**, by merging the design of #159 at 1076dcb and in his build brief of 26 December 2026: "Whatever we design here is final." "Escape with focus restoration." "Show role and material only." Merging the pull request approves the build; its lock follows in a pull request of its own.

1. **A new family, `kitchen-product`**, for every product of a kitchen collection: one template, on the kitchens' shared parts (D-230).
2. **Its address is its own again.** The frozen pack sends `/products/scavolini-poetica-…` to the model's page; the family says it answers first (`native`) and the router obeys. It holds for kitchens alone: a kitchen with no published record, and every other
   redirect of the pack, is as before, and so are `/kitchens/…` and the places on the model's page they lead to. The pack's files are not touched.
3. **A point belongs to one file.** It is shown only on the photograph it was placed on (`kitchen.points.image`), and says a part and a material the kitchen's own legend prints.
4. **«Δείτε επίσης»** is the first other variation of the same layout in the model's order, else the first other; the design's nine pairs come out of that rule.

**Decided by the build, for the owner:**

- Two variations of one model share an H1, «Poetica», as designed; their titles, descriptions and structured data differ by layout and finishes.
- A photograph that fails takes its points and the full view with it.
- A finish asked for by an older board (`?fin=`) opens the same page: the page has no choice of finishes.

## D-231 · 2026-12-26 · The Kitchens page opens on a room

**Decided by the owner**, by merging the design of #159 at 1076dcb and in his build brief of 26 December 2026: "Whatever we design here is final." "Open on the full-height, edge-to-edge room photograph with the overlay header, four manually controlled views,
mobile portrait, swipe, keyboard and arrows. No autoplay." Merging the pull request approves the build.

It replaces D-216 for `/categories/kitchens/` alone: no list of collections and products, no filters. Every other category keeps its page.

1. **The page is a family's own files inside the `catalogue-category` lock** (`inc/kitchen-category.php`): one lock for the categories, and only one draft at a time.
2. **The picks and the words are Afoi Deli's, in `content/site/navigation.json` (`kitchens`)**: which kitchens open the page, how each photograph is placed, the kitchen and the advice of each layout, the invitation. They change by a pull request, as the
   records do. A pick that is not published is passed over, so the page never points at nothing.
3. **It reads the kitchens' listing tables and no record.** A second model stands under the first and joins the layouts without a change to the template.

**Decided by the build, for the owner:**

- With several models the main action goes to the models on this page, and each layout has a link for each model that offers it.
- The heading over the photograph is the category's name, as on every category page.

## D-230 · 2026-12-26 · Kitchens: one model name, nine selections, and a model's page of its variations

**Decided by the owner**, by merging the design of #159 at 1076dcb and in his build brief of 26 December 2026: "Whatever we design here is final." And: "Keep one model
name and nine distinct selections." "Never display numbered names such as “Poetica 1” or “Poetica 3.1”." "Show only the collection highlights." "Leave production untouched."
Merging the pull request approves the build. The question of the design's notes, section 8, is settled: the invitation to bring a floor plan stays.

It replaces D-196 to D-198 for what the kitchen collection's page shows, and for kitchens D-216's strip of other collections at its end. The Kitchens page and a variation's page follow in D-231 and D-232.

1. **A kitchen's public name** is its model's: the collection's name. One is told from another by its photograph, its layout and its two finishes. The maker's number stays in the record's
   `name`, its id, its slug and its address, and is shown nowhere. One rule, `afoideli-core/inc/kitchens.php`, for cards, search, saved list, enquiry labels and email, boards, titles, structured
   data and WordPress's own post titles. Kitchens alone.
2. **The two finishes are the kitchen's own** (`kitchen.palette`): `npm run content:check` refuses one its legend does not print. The owner's matrix of the nine holds against the records.
3. **The model's page** opens on every variation; a layout is a choice of the page and of its address (`?layout=corner`), kept from search engines. The older addresses that lead to a
   variation's place on the page (`#scavolini-poetica-3-1`) still do.
4. **Four selected materials**, the same section on the model and on every variation, from `doorDetails` in the record's order: a close-up and a name.
5. **Out of the pages, kept in the records:** codes, door words, thicknesses, cabinet modules, the finish catalogue, the list of rooms of a door, the documents.
6. **The words are Afoi Deli's**, approved with the design: `kitchen.lead` and `kitchen.intro` of the collection, `kitchens` of `content/site/navigation.json` for the Kitchens page.

**Decided by the build, for the owner:**

- A list saved before today is shown by the new names, in the language of the page, through one small public answer (`/wp-json/afd/v1/kitchens`). What the browser stores is not rewritten.
- `media.card` of the nine is now the catalogue's whole photograph, which the design uses and the points stand on. The maker's web pictures stay in each `gallery`; the home's picture is unchanged.
- The boards' choices of Poetica's finishes lose the number too; nothing else of Moodboards changes.
- The band offers a kitchen two kinds of request, information and a showroom visit: a new optional `types` of the shared band; every other page keeps its four. The
  band's heading is the design's, «Να το δούμε μαζί;» (`heading`, optional too). Its look stays the site's own on every page.
- The router lets a family's page answer before the pack's redirect where the family says so (`native`). Nothing says so yet: a variation's page does, in D-232. Until that is merged
  a variation's card leads back to its place on the model's page.
- **Sixteen new pictures** (nine rooms, the upright garden view, the arched room, the counter by the window, four close-ups) are the design's own files, byte for byte, under `/media/scavolini/`. They
  are in the picture list; the store has them once the owner runs `upload-images.bat`. Until then the pages show the pending frame, but for the preview links, which take them from the design's folder.

## D-229 · 2026-12-26 · Accessories are browsed as the tiles, by one list of groups, types and finishes

**Decided by the owner**, by merging the design of #157 at 9ea0d4c and in his build brief of 26 December 2026: "fix accessories to share the same navigation and
layout as tiles as well. Normalize categories and filters". Merging the pull request approves the build.

It replaces, for accessories alone, D-216's page (collections and products together, one-choice lines of links) and its seven kinds.

1. **`/categories/accessories/` is the tiles' page** (D-221): the opener, the line, the tools, the filters in place and the cards, with the tiles' script. It opens on the
   collections; «Προϊόντα» is one tap away; a group or a filter opens the matching products. «Συλλογές» then shows the ranges that hold a match, or, where every match stands
   alone, all of them.
2. **One list** (`AFOIDELI_LCAT_LINES`, in the listing mapping) holds the seven groups and fourteen types in both languages. The menu's fold, the line, the filter and what
   is marked come from it. Accessories keep one page: a group is a view of it (`?line=<key>`), never a sub-category of the taxonomy. The fourteen categories stay.
3. **A product needs no collection.** Zucchetti's 19 have none: they stand in «Όλα» and in every group and filter they belong to.
4. **Seventeen families of finishes** (`AFOIDELI_LCAT_FINISHES`): each part of a name between slashes, never its width. Four names have no family and stay choices on
   their product. Counts are of products.
5. **A finish chosen is an exact article**: its name, its own photograph by `gallery[finish.image]`, its code, `?cod=<article>#sheet`. Without a photograph of its own the
   model's stands, with «Φωτογραφία μοντέλου», on the card and on the product's page.
6. **Addresses say keys**, the same in both languages. The words of either language and D-216's (`?line=Paper holders`) are still understood.

**Decided by the build, for the owner:**

- The three opening photographs and their order are named in the theme as the lock's slots; the crops are the records'. A collection added later follows them.
- A group of the line drops a finish, collection or maker that would leave it empty.
- In the saved list, ZAF126 in PVD Brushed Chocolate has no picture: every photograph of that model is another finish's, and the list has no room to say so.
- The import names a type no group knows («for editorial review»); it does not fail.
- The tiles' script serves both pages. For the tiles nothing changes.

## D-228 · 2026-12-26 · Sunbreaks go straight to the collections, each by model and finish

**Decided by the owner**, by merging the design of #154 at fe6dc21 and in his build brief of 26 December 2026: "Entering Sunbreaks must immediately show a
mixed grid of collections. Skip the supplier page entirely." And: "Icon and Reef already belong to Tiles. Add explicit, reusable secondary Sunbreaks
membership while retaining their Tiles visibility, IDs, canonical URLs and existing saved selections." Merging the pull request approves the build.

It replaces D-216 for the sunbreaks' category and collection pages, and the line of D-226 that kept tests off the picker, for sunbreaks alone.

1. **`/categories/shading/` is the grid of the collections**, every maker's, on the tiles' cards (`AFOIDELI_LCAT_BY_MODEL`). No opener, makers, products or plus.
   «Χώροι» shows each collection's `media.card`; «Μοντέλα» (`?view=models`) a whole module on the same card, in the same order.
2. **A filter asks for one variant.** `?colour=<key>&size=<key>`, any of a group, keys the same in both languages. A card stays where one documented variant (a
   product, a finish, a size) has every choice, and opens on that variant. A selection or the second view is kept from search engines; the canonical is the path.
3. **A collection may be listed in a second category** (`alsoIn`, ids of the taxonomy; integrity rule 2; the sidecar writes it). It has one record, page, address and
   search result; `category` alone files it. The listing, the menu's «holds», the home, a maker's page, the directory and the search read both
   (`afoideli_listing_categories()`). D-113's pattern, a rule in the mapping for one kind of product, could not say it of one collection. Optional, so `schema/VERSION` stays 6.
4. **The way back is where the visitor came from.** A card of the second category adds `?from=<category>`: the trail leads there. Without it the trail is the collection's own.
5. **A collection is on the tiles' picker, by model.** Models as buttons where there are several; the finish stays when the model changes, where it exists. One choice
   writes the picture, code, size, tests, address, request, list, board and product link. Several models open on the module, one on its room.
6. **A room never changes the choice.** It is captioned with every model and finish it shows (`finishSettings`: a module may stand in several rooms, a room show several
   modules). A finish without a room, or without a photograph, says «Εικόνα … σε αναμονή»; another's picture is never put in its place.
7. **A tile's product leads back to its collection,** so the link «Το προϊόν» is offered only where the product has a page of its own (Emisferi).

**Decided by the build, for the owner:**

- Tests are joined to a model by the words of the column's heading, never by its place. Only rows with a printed standard show; the rest is asked for.
- A finish with no printed code is saved as its product's page in that finish (`/products/…?fin=`), one entry for each finish.
- A photograph the records tie to no model is captioned with the collection's name.
- WOW Design's page now offers Tiles and Sunbreaks, and so no longer the tile looks: its lock shows looks only for a maker of one category.
- Medes, Bloc and Volta are samples of a test (`tests/browser/sunbreaks-review.mjs`), never records.

## D-227 · 2026-12-25 · Parquet goes maker, collection, colour, and its collections have the tiles' page

**Decided by the owner**, by merging the design of #153, 25 December 2026, evening: "I merged parquet as well, build it and deploy it as well".
Merging the pull request approves the build.

It replaces D-223's first choice for parquet (colours or formats), D-216's page for a parquet collection, and the line of D-226 that kept parquet on it.

1. **`/categories/parquet/` shows its makers.** One large card for each (`AFOIDELI_LCAT_BY_MAKER`), with its counts. Its opener turns through the floors
   photographed in a room, each to that colour.
2. **`/categories/parquet/<maker>/` is a new page**: «Συλλογές», «Χρώματα» (`?view=colours`), «Χώροι» (`?view=settings`). «Συλλογές» opens, one collection too.
   The maker's own profile, `/brands/<maker>/`, stays.
3. **A parquet collection is on the tiles' picker.** «Χρώματα» lays the strip of grain in whole courses; «Χώροι» shows that colour's own room. The arrows, the swipe
   and the samples change the colour. Pattern, size, grade and the exact code are under one closed fold; facts and papers under another.
4. **A colour without its own room keeps its strip,** and «Χώροι» is not offered for it. Another colour's room is never shown for it.
5. `?view=formats&of&size&grade` and every `?cod=`, `?col=` address hold. `&mode=settings` opens a colour in its room.

**Decided by the build, for the owner:**

- The texts are the record's, not the proposal's: the card's summary, the wood's name («Δρυς») and the introduction.
- In «Χώροι» only the colours that have a room are listed; no frame waits for a picture.
- The records name one room of nine, Noce Miele. The other eight are added in a pull request of their own, once the pictures are in the store: a record that
  names a picture the store lacks would show a broken frame.
- Until a second room is there, the maker's card and the opener show the same photograph, and the gallery under the choices is left out.
- The page of D-216 lost what only parquet used: the strip in courses and the grades that cannot be chosen.

## D-226 · 2026-12-25 · Terrazzo is a family inside natural materials, and its collections have the tiles' page

**Decided by the owner** on staging, with marked screenshots, 25 December 2026: "i dont want bloated technical documentation, only perhaps
1-2 necessary ones. A more editorial approach and the layout similar to tiles viewing with the color picker. Dont have many different themes
across collections, terazzo and tiles should share a similar format". And: "make terazzo as a master sub family and when we clock inside it
we see the below collections as collections of the terazzo family, nested under natural materials". Merging the pull request approves the build.

It replaces D-224's points 2 (what the master and the child show), 3 (the strip as a card) and 7 (the table on the collection's page), and
D-221's point 2 for natural materials: they have the picker too. The rest of D-224 holds: two mixes, samples, search, a colour without a picture.

1. **Natural materials shows its families.** One large card for each sub-category that holds something, today Terrazzo, with its counts. The
   collections are not on this page. Its opener turns, by arrow or swipe, through the collections' photographs, each with the
   collection's and the maker's names. No colour or code is written on it.
2. **Terrazzo shows its collections,** on the tiles' own cards. «Χρώματα» (`?view=colours`) and «Σύγκριση» stand beside them; earlier addresses
   with `of`, `in` and `view=compare` hold.
3. **A natural material's collection is on the tiles' picker** (`AFOIDELI_TC_PICKED`): one picture, the round samples, a search by name or code, one request.
4. **Two papers at most:** the data sheet of the chosen colour, one line for all the sheets, and the maker's specification. Both are asked for.
   The technical table left the page. The records keep it, and the comparison of two mixes still has it, closed.

**Decided by the build, for the owner:**

- Under the chosen colour stand its code and its few words. Under the actions stays one quiet link, «Σύγκριση με άλλο χρώμα».
- A collection with one photograph does not repeat it under the choices.
- Terrazzo's own page has no opener: the maker gives one photograph for each collection, and the cards show it.
- Parquet, panels and the other categories keep the page of D-216.
- «Add to board» answers for a colour that has no article (`inc/moodboards/selection.php`).

## D-225 · 2026-12-25 · The pictures and the collected files are kept on the owner's computer, for any server he chooses

**Decided by the owner.** During the build of D-224: "Either way you need to store pics and other data locally in my pc, so i can upload it
in whatever server i choose (cloudfare in this case currently)". And, the same evening: "I meant cloudways sorry".

1. A collection's originals (`scraping/<BRAND>/<COLLECTION>/images`, `documents`, and `scraping/<BRAND>/raw`), its web pictures (`public/media`) and their
   smaller sizes (`public/media-widths`) are put in his checkout on his computer before its pull request is called ready. None of them is in Git.
2. He uploads them. A session does not choose the store for him.
3. **The server is Cloudways**, the staging site of D-220. Nothing changes in how the pages ask for pictures: until that server holds `media/` and
   its `wp-config.php` says `AFD_MEDIA_LOCAL`, they read the store of `mediaBase` (D-026, D-121), and the move of D-220 copies from there.
4. The 46 pictures of D-224's four collections and their 184 smaller sizes were put in that store on 25 December 2026 through its own page in his browser, at his
   request, and compared byte for byte.

## D-224 · 2026-12-25 · Terrazzo: the range by collection, two mixes from any collection, and samples of what is on the screen

**Decided by the owner** with the merge of the design (#146) and his build brief of 25 December 2026: "An architect with the code 82.90
can find KREOS, compare it beside 83.10 KOREN, open the measured characteristics and request both samples. Someone browsing by eye can
reach the same place from five collection cards." And: "Technical characteristics start collapsed in comparison and wherever the Euval
collection template presents that table. Keep the sample actions visible outside it. Changing a colour preserves the visitor's open or
closed choice." Merging the pull request approves the build.

It replaces D-223 for the look and the views of **natural materials** alone (its point 3 for that category, and its choice «Φυσικό terrazzo»
for the heading), and D-217's «up to 12 colours, then all» where the whole range is short enough to show. Parquet, wall panels, wellness, the
fourteen categories and the porcelain look «Όψη terrazzo» stay as D-223 left them.

1. **The label is «Terrazzo»** in both languages. The id `natural-terrazzo` and its address stay.
2. **The master shows collections, the child shows colours.** `/categories/natural-materials/`: the opener, then each sub-category that holds
   something: its name (a link to its page), its maker, its counts, «Όλα τα χρώματα», «Σύγκριση», and one card for each collection. The card is
   one link, a strip of the collection's own colours, and carries no save or sample control. `/categories/natural-materials/natural-terrazzo/`: every
   colour under its collection, a line of collections that stays in reach, a close view.
3. **What a card and a heading say is in the record.** `coverColours` (up to three colours, in order), `lead` (one short line), `order`.
   Schema 6. Nothing names a supplier in a template.
4. **A colour without a picture is a colour.** In natural materials it is listed, found, compared and asked for by its name and code, with
   «Εικόνα σε αναμονή» in its place.
5. **Two mixes of any two collections.** The addresses of D-223 (`view=compare`, `of`, `a`, `b`) hold; `with` names the collection of the second
   when it is another. A side is a collection and a colour together, never the colour's id alone. The same mix twice is refused.
6. **What two mixes may be compared by.** Of one collection: every row of its table. Of two: only a measured number of the same property, by the
   same printed standard and in the same unit on both sides. A class, a declared threshold and a row that names no standard stay on
   the collection's page. No row, no table: the pictures, the words and a question to the showroom. Nothing is scored or ranked.
7. **The table is under a native disclosure, closed at first,** in the comparison and on the collection's page. A changed mix keeps it as the visitor left it.
8. **Samples go through the one form.** Contact opens on «Δείγματα» with the one or two mixes named (`items=<collection>.<colour>,…`), and the server
   names each from its record again when the form is sent.
9. **Search.** A colour's name or code opens that colour on its collection; a name that several colours share offers each of them.

**Decided by the build, for the owner:**

- The comparison leaves out the column «Απαιτούμενη τιμή», as his design does; it is in the collection's own table.
- The child says its counts beside its maker, where the design wrote «Ψηφίδες μαρμάρου σε λευκό τσιμέντο»: no field of the category holds that sentence.
- The child shows the whole range up to 96 colours. A longer one shows 12 of each collection and a link to all of it.
- The menu's fold of sub-categories now opens for a category with one, so that Terrazzo is in it.
- Order: a record's `order` also leads its maker's page and the search results, as for every collection that has one.

## D-223 · 2026-12-25 · Fourteen primary categories, three materials that open like the tiles, and wellness by use

**Decided by the owner** with the merge of the design (#144) and his build brief of 25 December 2026: "extend the Tiles experience to
Natural materials, Parquet and Wooden wall panels. Include Bathroom furniture and Sunbreaks as primary cards alongside Bathroom
accessories, Mirrors and Shower panels & enclosures. Make the four Wellness subcategories large, fully clickable cards." Merging the
pull request approves the build. It extends D-221's opener to three categories, and replaces D-216 and D-217 for the look of those
three and of wellness, D-131's «More categories» and D-211's «Κατόπιν ζήτησης» fold for the fourteen. D-217's grouping holds.

1. **Fourteen categories, one prominence.** The menu's parts and the home's cards name the same fourteen. `frame.menu.featured` is the
   home's order; the last two stand in the middle. A category these name is **always there**: with nothing published in a language it
   keeps its place and its address, says «Κατόπιν ζήτησης», and the address answers with a question about exactly it, kept from search engines
   (`inc/catalogue-views.php`). When the first record is published the same address is the listing, with no code changed.
2. **Names.** «Ξύλινα πάνελ τοίχου», «Αξεσουάρ μπάνιου» and «Καμπίνες & πάνελ ντους». The ids and addresses stay.
3. **Natural materials, parquet, wall panels** open on a photograph and go straight to a choice: colours, or two side by side; boards, or
   an exact format and grade with its code; reliefs or rooms, or every design with a search. Every view is an address the server answers.
4. **Two mixes are joined by the name in the column's heading,** never by its place. A colour without a column of its own is not compared.
5. **Wellness opens on four uses.** They are sub-categories of the taxonomy, and a model names those it serves in `subs` (the field of
   D-100): Yoku S saunas, H hammams, SH and Spa both, by the maker's own type. A use lists its collections, then its models. The collection
   opens on that use at `?use=<id>`, one canonical address.
6. **A code by itself opens its article** (`?cod=<code>`) where one article alone has it.

**Decided by the build, for the owner:**

- The cards of the home keep the look they had, the name on the photograph; the proposal's screens show it under.
- The line's heading is the record's own word, «Φυσικό terrazzo» and «Δρυς», where the proposal wrote «Terrazzo δαπέδου» and «Φυσική δρυς».
- Outdoor spa and hydromassage bathtubs do not link to the current afoideli.gr: after launch those links would lead the site to itself.
- The three photographs of Bark, Deco laser and Quadra that show a surface, not a room, are marked `view: "detail"`.
- A floor's grade that a format does not come in is struck through on the collection's page, and a change made for the visitor is said.

## D-222 · 2026-12-24 · Sanitary ware: rooms first, one toolbar, and a product page that follows its record

**Decided by the owner**, in the session, with a build request and a working reference (`Afoi-Deli-Sanitary-Reference.zip`, 24 December
2026): "Implement the sanitary ware category, collection and product designs in Greek and English". The reference is his design for
the three sanitary families and stands in place of a merged proposal; it is not in the repository. Merging the pull request approves
the build. **It replaces the look of D-100, D-109, D-111, D-211 (sanitary only) and D-215 (sanitary only)**; what those say of records,
material, parts, addresses and enquiry holds. D-221 is the tiles' twin of this decision, in #140.

1. **One look, three pages.** Category, collection and product share `inc/sanitary-shared.php`, `sanitary.css` and `sanitary.js`: the
   opening photograph, the toolbar, the cards, the samples and the viewer. Every rule stands under `.sw`.
2. **The category opens on a room.** Up to four collections a visit, drawn in the browser so that the page can be cached; a fresh
   visit does not begin where the last did, Back shows the same one. A sub-category draws from its own collections. A collection
   shows only its own photographs. One photograph has no arrows; none, no opener.
3. **A fixture has a tab when it has a product.** Bathtubs keep their address, unlisted and not indexed, until the first one is
   published (this changes D-101's "every sub-category has a link").
4. **Broad colour, then the maker's sample.** The category filters by colour family. The family goes with the visitor into a collection,
   until he takes an exact sample; the same name on two materials is two samples; a sample goes to its own part of a product.
5. **The product page follows its record.** No finish, one, several, several parts, sizes, no sizes, one photograph, files or none: each has
   its state, by the record and never by a model's name.
6. **A new field, `options`** (schema version 5): the separately sold pieces the maker names as fitting this one, each with the document
   that says so. A chosen one is a line of its own in the request. `related` only suggests. The five App WCs name QKCW07 and QKCW09.
7. **A tracing belongs to one picture.** `preview.src` names the file it was traced on; the check fails if the gallery moves. A piece of
   one part may have one. **`preview.review: "pending"` keeps a tracing off the site until the owner has looked at it**: Itaca's
   wall-hung WC waits so.
8. **A document asked for is a line of the request**, `?doc=<its key>` on the product's address, named by the server from the record
   (`inc/enquiry/site.php`); the visitor's message stays his own words. A seat is `?opt=<id>&opf=<finish>` in the page's address and its own
   product line in the request.
9. **The bathroom furniture category keeps its look** and has its own files (`furniture-category.*`), moved unchanged.

## D-221 · 2026-12-24 · Tiles: rooms open the category, and one picker holds tiles, decors and special pieces

**Decided by the owner** in his build brief of 24 December 2026, with a working reference he keeps private: "Build the attached
design as the default WordPress experience for tile browsing and tile collections, in Greek and English." And: "The owner likes the
existing composition and material palette view. Preserve both. The new decisions cover rotating category photography,
illustrated size selection, inline décor and special-piece selection, and a short document area." On #137 and #139: "Ignore 137 and
139 we will replace them". Merging the pull request approves the build.

1. **The category opens on a room.** Up to four collections, drawn without repetition at each fresh visit, one verified room photograph of
   each, with the collection's and maker's names; the whole photograph links to the collection. Nothing moves by itself. This replaces the page's
   opening without a photograph (D-185) and its name-or-code form: a code is found from the header's search, and `?q=` still answers.
2. **The collection opens on its picker.** One large photograph beside every choice, one selection behind the picture, the address, the
   list, the request, the sample and the board. It replaces the opener, the page links and the range of D-180 and D-211 for tiles only. The nine
   other categories of D-216 keep their page as it is.
3. **Sizes are drawn.** Each valid size is a shape cut from the chosen material. The tables of codes leave the visible page: each article stays in the
   server's HTML as a choice with its code. D-211, point 6, holds: the large picture never changes with a size.
4. **Decors are chosen in the collection,** each by its own cut-out picture and its colours in the maker's order.
   Decor pages keep their address and lead to the exact choice on the collection's page.
5. **Special pieces: a narrow change to D-125,** in his words "verified pieces nested in a collection. Keep them out of
   standalone listings and sample ordering." A piece is a part of the collection's record (`pieces`), never a product record. It can
   be asked about; it cannot be saved, sampled, listed or searched for on its own. The rest of D-125 holds.
6. **Two files and one question.** The catalogue and the general technical properties have a place each; all other paperwork is one
   request with choices. A file is offered only when it is cleared and on the site.
7. **The rules for collecting change with it,** so that a later collection has the same page from its data: `pieces`, a decor's `variants` and
   `installations`, a photograph's `pdfPage`, a size's `shape`, a file's `slot` and `version`, a photograph's `view` (schema version 5).

**Decided by the build, for the owner:**

- The gallery holds his 16 photographs and the card already published: 17. The technical table leaves a tile page; it stays in the records and is asked for.
- 101 of 148 collections can open the category. Four photographs show products or a close view and are marked; the others are square, upright or under 1,200 px.
- A look with no such room opens on its heading. A filter's choice that would leave nothing is shown, disabled.
- Decors stand in alphabetical order. A collection whose products are neither decors nor mosaics calls the group «Στοιχεία».
- The header's search finds a tile's or a decor's exact code and opens that choice.

## D-220 · 2026-12-23 · The pictures live on the site's server, and one setting opens the site to search engines

**Decided by the owner.** "After all collection data, photos etc need to live on the server." On building the copying of the
pictures and one setting for search engines: "Yes do it. But also github cant store countless stuff. Of course we scrape in a session,
but it goes on the server no?" **This settles open questions 6 and 18, and ends D-026 the day the site has a server.**

1. **What goes where.** Git holds the records and the list of the pictures (`generated/media-manifest.json`), as text. The pictures
   never enter it. They live in the folder `media/` beside `wp-load.php`, on the site's server.
2. **The way there.** `npm run media:server` (on the owner's computer `send-images.bat`) sends straight to the server, over ssh, what
   it lacks of the list and its widths. Each batch is checked by SHA-256 before it is put in place; nothing is replaced or
   deleted; a stopped run goes on where it was. `--from-store` fetches from the Vercel store what the computer lacks: the first move.
3. **The site's side.** `define( 'AFD_MEDIA_LOCAL', true );` in the server's `wp-config.php`. The pages then ask for `/media/…`; the
   structured data and the message previews name the full address. Without it nothing changes: previews and local sites
   keep reading the Vercel store until it closes. When it closes, `mediaBase` in the theme's `data/manifest.json` becomes the
   live site's address, for them alone.
4. **Search engines.** A page may be listed only where the server says `WP_ENVIRONMENT_TYPE` is `production`, in words. A site
   nobody labelled publishes no unapproved record (D-008) and is hidden. The theme's own `site.stage` is no longer read. An old
   catalogue page that the pack still draws stays hidden in production: no record vouches for it.
5. **The deploy workflow is the owner's to change** (`.claude/settings.json`). The step it needs is in the runbook, "The pictures on the server".

## D-217 · 2026-12-22 · Natural materials and parquet go supplier, collection, colours

**Decided by the owner.** On #136: "All is ok. Have in mind that also natural materials work like supplier->collection->
colors. Parquets as well: supplier->collection-> colors." His "All is ok" also approves the look of D-216.

1. **What it means for the records.** In these two categories a colour is a colour of its collection (`colours[]`), never a
   product record of its own. The published records already stand so (Euval Matheria, Original Parquet Impregnati).
2. **What it means for the pages.** The category shows the collections with their supplier, then the colours; a colour opens its
   collection on it. Where several collections have colours, the colours stand under their collection, and the collections of
   one supplier together (up to 12 colours each, then «Όλα τα χρώματα»). Before, they would have run into one list. With one collection, as
   both categories have today, the page is as he approved it.
3. The same grouping serves any other category with few products whose collections have colours.

## D-216 · 2026-12-22 · One collection template, one category page, and what to look at next

**Asked by the owner; the look is awaiting him.** On #135 he wrote: "I love it. Keep the changes. But also natural materials and
parquet and sunbreaks and accessories need to share the same layout as tiles. I dont mind it, i want to emphasize in the
collections and product browsability. Make visuals look nice and user experience editorial yet straightforward. All should
share a similar template if not the entirely same." Merging the pull request approves it.

1. **One collection template.** The tile collection's page draws nine more categories: the four he names, and wall panels,
   furniture, wellness, mirrors and radiators, by "All should share a similar template". **This replaces D-202, D-203, D-204 and
   D-206**: the four templates and their locks are removed, and what to collect moved unchanged to `docs/design/collect/`.
   Taps, sanitary ware and kitchens keep theirs: their products are chosen by finish, by installation and by composition,
   and their pages already open and end in the same way.
2. **One category page.** Nine categories had the pack's page: a photograph, a name and a line. `catalogue-category` lists their
   collections and, on the same page, all their products with filters; where a maker sells no separate product, the
   colours. One mapping holds them all, each category a list of it (page type `list`, category `all`).
3. **What to look at next.** A product ends on the others of its collection, a collection on the maker's others, and one that is
   alone on collections of the categories that stand beside it.
4. **Names before codes.** An accessory or a tap whose maker names it only by a code leads with its type on a card.
5. **A finish without a maker's code is named in a request** (`?fin=<id>` on the product sheet), as the former shading page did.
6. **A collection's products are read together** (`afoideli_records_ready()`): the taps' page asked the database once for each
   tap, and had no room for the strip. Fantini Nostromo: 102 queries before, 26 with the strip.
7. **What is lost, for him to say:** the comparison of two terrazzo colours; the rest is listed in
   `docs/design/pages/TILE_COLLECTION.md`, "Not carried over".

## D-215 · 2026-12-22 · Product pages: the piece fills its stage, every product has a page, a room closes it

**Asked by the owner; the look is awaiting him.** After merging D-214 he wrote: "Can you make product pages look visually
better? Not animations, only visuals". That is his request to restyle built pages in a build session, as in D-208. Merging the
pull request approves it.

1. **Every product has a page.** 176 products (furniture, wall panels, accessories, radiators, wellness, shading) are drawn on
   the tile product's sheet: photograph, finishes, facts, files, saving and the request. 160 of them had only WordPress's
   own post: a name, the day of the import and a line. **It stands in until each category has a design of its own**: the owner's
   word that every category has its own product page (D-092, D-113) holds, and taking a category out of `AFOIDELI_PS_OTHERS` is
   all its own family needs.
2. **The piece fills its stage.** Makers leave very different margins: in 156 of 256 taps the piece took less than 60% of its
   picture's width. `npm run frames` measures where it stands in each photograph (`inc/piece-frames.php`), and the
   stage shows it whole at one size, the same for every finish. A studio photograph fills the stage as far as the piece stays
   whole; a photograph in a room stands at its own shape. The stage's ground is the light paper (`--paper2`).
3. **The collection's room closes the page,** from edge to edge, with its name and a link. On taps it replaces the fold that
   held the same photograph. Left out where the collection has none, or none that the page does not show already. On a
   sanitary product it comes from the collection's prepared card (`rooms`, version 3 of the mapping): reading the
   collection's whole record for it broke the page's budget (`npm run test:wp`, first run of #135).
4. **Finishes with no sample are words to choose from,** not empty circles (`docs/rules/design.md`: never a painted square).
5. **Smaller:** facts are larger; a long name is set smaller; the request's title takes less room; a product without a
   photograph has a small placeholder.
6. **A slip of D-214 corrected:** its `edges` had moved the sanitary product's trail onto the photograph.

## D-214 · 2026-12-22 · One finish and one motion over every page

**Decided by the owner.** He asked: "can you make visuals & animations look better overall in the website? Prepare me a
draft preview of everything to review and fine tune." That is his request to restyle built pages in a build session, as in
D-208. On the draft, 23 pages with a switch for each part, he wrote: "Looks amazing, lets make the pr compelete". The parts
that were on in the draft are the site; the two that were off are not built.

1. **One layer, loaded last:** `inc/finish.php`, `assets/css/finish.css`, `assets/js/finish.js`. The constant
   `AFOIDELI_FINISH` lists the parts, one word each, printed on `<html data-afd-look>`. Taking a word out returns that part
   to what it was. No text, record, control, address or structured data changes, and no family's own sheet. The pace of all
   motion is one number (`--mv`), and the size of the page titles another (`--fin-title`).
2. **The look:** every page keeps the header's margin (`edges`); one title and one trail (`titles`); a category's
   choices on a line, not in boxes (`filters`); Contact and Showrooms do not end on the showrooms again, and the Showrooms
   page sets each one's facts side by side (`rooms`); the footer's products stand in columns (`footer`).
3. **The motion has one idea: a picture is laid, as a slab is,** behind a straight edge. The photograph tapped becomes the
   next page's opener (`pages`, view transitions, none where the browser lacks them); Home's rooms and each page's opener
   (`open`); a new colour, finish or gallery picture over the last (`lay`); photographs below the first screen, once
   (`photos`); cards, links and buttons (`hover`); the menu and folds (`folds`).
4. **Offered and left out:** collection cards at 4:5 on the category pages, and photographs that move in their frames while
   the page scrolls.
5. **A rule changes with it** (`docs/rules/design.md`, "Detail and motion"): photographs may be laid as they come into
   view. He was told that keeping this part changes the rule. Parallax and autoplay stay excluded, and under reduced
   motion nothing here moves.
6. **Home's opening photograph is sharp on phones:** it is shown as tall as the window, so it asks for
   `max(100vw, 160vh)` instead of the window's width.
7. **The layer is locked with the frame,** which is on every page: its three files joined `docs/locks/frame.json`.

## D-213 · 2026-12-22 · The compacted site is merged, and the bathroom furniture category is locked

**Decided by the owner.** He merged #132 («132 merged»), which held #129 as well. The shared look (D-208), the compacting
(D-211) and the taps corrections (D-212) are the site. The points those entries list as awaiting him stand as built with
this merge and stay his to change.

The bathroom furniture category page is locked as it stands (`docs/locks/furniture-category.md`, D-017). The entries
themselves are not edited; this one is what changed for them.

## D-212 · 2026-12-22 · Taps: the uses are words, and a collection shows its finishes by name

**Asked by the owner**, on the photographs of D-211. He crossed out the pictures of the uses on the taps page and wrote:

> Correct this, and make also a change in taps finish; I like the general colours outside, but when within the tap
> collection, the official names shall be shown

1. **The taps category** offers its uses as words on one line, «Όλα» first, as the other category pages offer their
   sub-categories. The import no longer chooses a picture for each use (D-063).
2. **General outside, official inside.** The category's Finish filter keeps the general families (D-211). A tap
   collection and a tap product name each finish under its sample («Matt Gun Metal PVD»), in place
   of the middle part of the article code («P5», D-052). The codes stay in each model's table and beside the choice.

3. **The maker's own words on the Greek pages too.** Asked whether every finish should have them, in place of the Greek
   translations some Fima and Zucchetti records hold, he answered «correct». The collection, the product, the saved list,
   an enquiry and a moodboard name a tap's finish as its maker prints it. The records keep both names, and a search finds
   either. A handle sold separately is a described part, not a finish, and keeps its Greek.

**Decided by the build:** samples stand in even columns so that a long name stays whole.

## D-211 · 2026-12-22 · The site is compacted: choices before codes, general filters, a menu by place

**Asked by the owner; how each point was built is awaiting him.** He wrote:

> Can you do some information compacting in the pages? Some examples:
> 1. The table with codes on tiles; i dont care that much, i prefer the user to have a more configuration-centered approach than product codes.
> 2. Separate tile products shouldnt be a seperate category or browsing ability; they are nested under each tile collection.
> 3. Compact the colors on the filters, ie burgundy red -> red, emerald-> green.
> 4. Compact the furniture type filters and the sanitary ones as well; dont list each and every description saved, rather implement general families (wall mounted wc, floor mounted wc, etc.)
> 5. In the home page remove the "pause" from the brands rotating banner section.
> 6. Dont "adjust" tile photo sizes and dimensions based on the dimension picked. Keep the same base photo, and change colors and textures and decors, not the dimensions shown itself.
> 7. Adjust the menu accordingly for the best user navigation and user experience.
> 8. Remove redundant descriptions, underlined text etc where you deem necessary.
> Do a site wide pass, both for mobile and the desktop version and provide me photo samples of the changes at the end.

It replaces, where they differ, the two lists and the board dialog of D-185, the scaled views and the visible code table
of D-180, the filters by kind and mounting of D-100 and D-123, and the menu's tabs and `feel` of D-131. The rules are in
"Compacting (D-211)" of each page's specification.

1. **Tile collection:** colour, texture, surface, size, thickness and decor are choices beside one picture; every code is
   under a closed fold. A code typed in a search still finds its collection.
2. **Tile products** are shown on their collection's page only. The tiles page and the search no longer list them; the
   listing's old addresses redirect (301); the products' own pages and addresses stay.
3. **Colours are 13 families** (`inc/listing/groups.php`). A family is measured on the maker's own sample
   (`npm run colours`), else read from the name; one that neither says is left out, not guessed. No record is changed,
   and the maker's names stay on the pages. A tap or sanitary product found by a family opens in its first finish of that
   family; the plus saves a finish only where the product has a single one of it.
4. **Types are general:** 12 for sanitary ware, 3 for bathroom furniture, 9 for taps, which say wall or floor themselves.
5. **The brand ribbon has no pause button.** It holds under the pointer or the keyboard and does not move for a visitor who
   asked their device for less motion. WCAG 2.2.2 asks for a way to stop motion that touch has not got here: the owner's
   word wins over `docs/rules/accessibility.md` on this ribbon.
6. **The tile picture has one frame,** whatever the size chosen.
7. **The menu has three parts by place** (floors and walls; bathroom; kitchen and outdoors), and what has no page yet is
   under «Κατόπιν ζήτησης».
8. **Removed as redundant:** summaries and codes on cards, numbered search results, lines under secondary links, measuring
   lines on tile products, a second showrooms block on tile collections, the repeated «Προσθήκη σε σύνθεση» text.

**Decided by the build, beyond his examples, for the owner:** tile surfaces (5) and sizes (5) and tap finishes (8) are
grouped as well; terracotta and wood are colours of their own; the bathroom furniture category is now drawn from the
records with the sanitary template (`docs/locks/furniture-category.md`, a draft), because its old page was a frozen
export with nothing to filter; the mirrors and the other categories with no built family keep the pack's page.

## D-208 · 2026-12-21 · One shared look for the collection and product pages, for the owner's review

**Asked by the owner; the look itself is awaiting the owner.** He wrote: "Can you do visual improvements on the
collection pages and the specific product pages as well and then create me a preview site to review them?" That is his
request to restyle these pages in a build session (`CLAUDE.md`, "You do not design a page family … unless he asks you
to"). It opens the locks it touches. Merging the pull request approves the look; closing it leaves `main` as it was.

1. **One sheet, `assets/css/editorial.css`,** loads after the family's own on every built `/collections/…` and
   `/products/…` page (`inc/enqueue.php`). Without that one line in `inc/enqueue.php` the pages are as before. No text, record, control,
   address, heading or structured data changes, and no template.
2. **Collections open alike:** trail, maker, name and facts at the left; the photograph to the window's right edge and
   nearly its height. On a phone: maker, name, a 4:5 photograph, then the facts. Sanitary now follows the others.
3. **Products are the opener's mirror:** the piece on a stage at the left edge, the choices in one column at the right.
   On a phone the piece comes first, then its name, except on pieces chosen part by part (basin with cabinet).
4. **Shared:** one page margin, also past 1560px; the trail in sentence case with "/"; section headings smaller than the
   name; labels in sentence case; one filled action per product; one request band.
5. **Smaller corrections:** sanitary cards are 4:3, so the maker's studio pictures fill them; the parquet swatches are
   taller; the strip of paper over each radiator glaze is trimmed.
6. **Sizes:** the sanitary opener and product photographs ask for wider files (`sizes`), as they are drawn larger.
7. D-178 stays: GPT may still redesign the tile and tap product pages. This is the look until then.

## D-207 · 2026-12-21 · The preview of `main` shows the five new collection families

**Decided by the owner.** After the five new collection templates were locked (D-202 to D-206) he asked: "can we deploy
all these designs on our main site so gpt can preview it for me locally?"

1. **There is no site to deploy to yet** (open question 2: no host). The site of `main` that anyone can open is the
   Playground preview of `docs/runbook.md`, "Preview in the browser", built from `blueprint.json`.
2. **`blueprint.json` imports the five pilots** after the collections it already held: `euval-matheria`,
   `original-parquet-impregnati`, `mutina-emisferi`, `scavolini-poetica` and `tubes-terre`. Every built family of
   `main` then has a page in the preview. It opens a little later than before (five more imports).
3. **`AGENTS.md` is not changed by this entry.** A designer still starts from `npm run preview`, which shows the pack and
   not the built families; how a designer sees a built page locally is his to decide separately.

## D-209 · 2026-12-22 · Three working rules for Claude: test once, do what was asked, weigh another agent's objection

**Decided by the owner.** He asked whether Anthropic's article on Claude Opus 5.6
(https://claude.dev/blog/getting-the-most-out-of-opus-5-6/) applies to this project. Claude proposed three rules for
`CLAUDE.md` and offered to open a pull request with them; he answered: "Yes".

1. **Test once, at the right time.** While building, only the tests for what changed; the `verify` skill once, at the
   end; no repeat of a check that passed unless the code changed since. The article says Opus 5.6 checks more by
   default, and this repository already has the `verify` skill, the Stop hook and CI. None of those three is changed or
   loosened: what a change must pass is the same.
2. **Do what was asked.** Other problems are listed at the end, in the pull request, and not fixed.
3. **Another agent's objection is a claim, not an order.** It is checked against the repository. The owner's decisions
   and the locks still prevail, and a thread still stops to ask on what "Who decides" does not settle.

Which model builds is not decided here: Claude suggested trying Opus 5.6 on one page first, and he has not answered that.

Numbered D-209 and placed below D-207 because the open pull request #129 holds D-208 and adds it at the top.

## D-206 · 2026-12-21 · The radiator collection is approved as built, and its lock pinned

**Decided by the owner.** He merged the build of the radiator collection page, pull request #121, on 21 December 2026
at 19:44 Athens time (merge commit `2b96953`), and wrote: "121 merged".

1. **The build is approved as it stands**: D-199 to D-201, with the eight points #121 left to him and listed in
   `docs/design/pages/RADIATOR_COLLECTION.md`, "Decided by the build, for the owner": the family's headings rather than
   TERRE's; the finish the page opens on; a finish's setting photograph by its printed code and name; the heating bodies
   as an editorial field (`bodies`); the other products grouped by their printed type; the research not mapped further;
   Add to board placing the product that carries the finish; no counts written by the page. His merge approves them as
   built; each stays his to change by a new decision and a new pin.
2. **The lock is pinned on this entry** (step 7 of `docs/page-workflow.md`): `docs/locks/radiator-collection.md` records
   the approval; what to collect, the layout, the files and the budgets are those of pull request #121.
3. **The round of the five new collection templates (#104 to #108) is complete**: natural material (D-202), parquet
   (D-203), shading (D-204), kitchen (D-205) and radiator (this entry) are built and locked.

## D-210 · 2026-12-22 · One reading of the rules: contradictions removed, the state short again, and `npm run site` on `main`

**Decided by the owner.** He asked for an audit of the prompts and rules. It listed the contradictions, and Claude asked
to open one pull request that fixes them, `AGENTS.md` included. He answered: "Yes suggest fixes to improve efficiency,
speed and implementation accuracy with no contradictions". The merge approves the wording, which is the session's.

1. **`docs/STATE.md` says what is true now.** "In progress" and "Next three steps" still described merged work
   (`release/v2`, #70, the five new collection templates, the tiles category). They are written again; the old text is in
   `docs/state/history.md`.
2. **The state is short again, continuing D-114, point 7.** The full text of the open questions, the checks not run and
   the known gaps moved unchanged to `docs/state/`. Every question keeps its number and a row in `docs/STATE.md`, because
   locks and decisions name them. `end-session` asks for one last reading for contradictions and a file under 25 KB.
3. **`docs/DECISIONS.md` is searched, never read whole.** `CLAUDE.md` said both.
4. **A thread does not write `docs/STATE.md`.** The `verify` skill now says so too, as `CLAUDE.md` does.
5. **Designers are told that the look is v2** (`AGENTS.md`), that it holds where `docs/rules/design.md` or an older
   proposal differs, and D-178's branch names. `docs/rules/design.md` and `docs/rules/standing-decisions.md` say at their
   top what no longer holds; their rules are not edited.
6. **`npm run site` reaches `main`.** Its commit `7c7bd6a` was pushed to #128's branch after #128 was merged, so the
   command, "The site as built" in `AGENTS.md` and "The live site" in `CLAUDE.md` were lost. They are brought in here.
   This carries out what he asked on 21 December: "when I ask you or gpt to preview the \"live\" currently designed
   website I want to be able to preview it somehow". It replaces D-207, point 3. The script now serves with PHP's own
   server: with `wp server` the theme's styles and scripts answered 404.
7. **The Vercel picture store is named in `CLAUDE.md`** beside the "No Vercel" constraint, as the exception of D-026.

Not decided here: whether the repository is to be private (open question 4). No page, record, lock or check changes.

Placed below D-206 because the open pull request #129 adds D-208 at the top.

## D-205 · 2026-12-21 · The kitchen collection is approved as built, and its lock pinned

**Decided by the owner.** He merged the build of the kitchen collection page, pull request #120, on 21 December 2026
at 19:37 Athens time (merge commit `2df8ff7`), and wrote: "120 merged".

1. **The build is approved as it stands**: D-196 to D-198, with the nine points #120 left to him and listed in
   `docs/design/pages/KITCHEN_COLLECTION.md`, "Decided by the build, for the owner": the compositions read from the
   listing tables; the layout read from the maker's caption; the page opening on the first layout; doors and worktop as
   the legend prints them; the maker's four doors close up; the summary, then the maker's introduction; no «Add to
   board» on a composition; the appointment naming the composition's own page; the documents requested by their key.
   His merge approves them as built; each stays his to change by a new decision and a new pin.
2. **The lock is pinned on this entry** (step 7 of `docs/page-workflow.md`): `docs/locks/kitchen-collection.md` records
   the approval; what to collect, the layout, the files and the budgets are those of pull request #120.

## D-204 · 2026-12-21 · The shading collection is approved as built, and its lock pinned

**Decided by the owner.** He merged the build of the shading collection page, pull request #119, on 21 December 2026
at 19:19 Athens time (merge commit `17bb673`), and wrote: "119 merged".

1. **The build is approved as it stands**: D-193 to D-195, with the ten points #119 left to him and listed in
   `docs/design/pages/SHADING_COLLECTION.md`, "Decided by the build, for the owner": the range's heading written from
   the counts; its line from `facts[]`; the setting beside a colour as Afoi Deli's choice (`finishSettings[]`); the
   opener's gallery; the technical sub-heading «Το στοιχείο»; the tests table as printed; packing as a list or a table;
   the caution under the files; the sample and file requests naming the module in its colour; every panel shown past
   twelve colours. His merge approves them as built; each stays his to change by a new decision and a new pin.
2. **The lock is pinned on this entry** (step 7 of `docs/page-workflow.md`): `docs/locks/shading-collection.md` records
   the approval; what to collect, the layout, the files and the budgets are those of pull request #119.

## D-203 · 2026-12-21 · The parquet collection is approved as built, and its lock pinned

**Decided by the owner.** He merged the build of the parquet collection page, pull request #118, on 21 December 2026
at 18:50 Athens time (merge commit `fdddb5d`), and wrote: "118 merged".

1. **The build is approved as it stands**: D-190 to D-192, with the nine points #118 left to him and listed in
   `docs/design/pages/PARQUET_COLLECTION.md`, "Decided by the build, for the owner": the facts line counting shades and
   grades; the record's photographs in the opener; the formats in the maker's order, ungrouped; formats and sizes as
   printed; the grades by name and mark only; the technical details as the record holds them; the frame's request
   band; no «Στο moodboard»; the record's summary over GPT's drafts. His merge approves them as built; each stays his
   to change by a new decision and a new pin.
2. **The lock is pinned on this entry** (step 7 of `docs/page-workflow.md`): `docs/locks/parquet-collection.md` records
   the approval; what to collect, the layout, the files and the budgets are those of pull request #118.
3. **Still open, in their own pull requests:** the grades' criteria and photographs, and the editorial opening photographs
   of Noce Chiaro and Noce Coffee, wait for their data and files.

## D-202 · 2026-12-21 · The natural material collection is approved as built, and its lock pinned

**Decided by the owner.** He merged the build of the natural material collection page, pull request #117, on
21 December 2026 at 17:14 Athens time (merge commit `1716342`), and wrote: "117 merged". Asked whether to write its
lock, he answered: "go".

1. **The build is approved as it stands**: D-187 to D-189, with the points #117 left to him and listed in
   `docs/design/pages/NATURAL_MATERIAL_COLLECTION.md`, "Decided by the build, for the owner": the record's word
   «χρώματα» / "colours" kept over the proposal's «αποχρώσεις» / "mixes"; the colour opened first read from the card
   photograph's caption; a colour's column and sheet tied by its printed code and name; the table's values printed as
   the record holds them; no slip note and no catalogue note (they are only in `unknown[]`); the slabs section titled
   by what it holds. His merge approves them as built; each stays his to change by a new decision and a new pin.
2. **The lock is pinned on this entry** (step 7 of `docs/page-workflow.md`): `docs/locks/natural-material-collection.md`
   records the approval; what to collect, the layout, the files and the budgets are those of pull request #117.
3. **Still open, in their own pull requests:** the nine colour descriptions are D-179's draft copy, for his reading;
   the whole slabs and the two other still lifes wait for their upload to the picture store.
4. **Numbers.** D-190 to D-201 are held by the four other collection builds of the round (parquet D-190 to D-192,
   shading D-193 to D-195, kitchen D-196 to D-198, radiator D-199 to D-201), not merged when this entry was written.

## D-201 · 2026-12-21 · Add to board on a radiator collection's finish reads the Moodboards selection route

**Awaiting the owner.** Decided by the build of D-199 so that the proposal's «Στο moodboard» on each glaze works
without changing a file of the Moodboards lock.

1. **What is placed** is the product that carries the finish, in that finish: the first product, in the page's order,
   whose documented finishes hold the finish's id (TERRE: TERRE Electric, which lists the five glazes). The Moodboards
   index has no choice of the collection's own colour (`c:<id>`) when a product's finishes show the same samples, so the
   natural material collection's road (D-189) answers nothing here.
2. **How it is read**: one `GET /wp-json/afd/v1/moodboards/selection?product=<id>&sel=?fin=<finish>` per action (D-160),
   the route the tile and tap pages already ask; then board A or B. No board action where no product carries the
   finish, the finish has no sample, or the language's Moodboards build does not exist.

## D-200 · 2026-12-21 · A radiator collection names its heating bodies; the research is not mapped further yet

**Awaiting the owner.** Decided by the build of D-199. The proposal compares "two bodies" (TERRE Electric; TERRE
Bathroom, whose two products differ by the rail's finish) and its "Needs a field" asks for the radiator group.

1. **The record** (`lib/content/schemas/records.ts`): a collection's optional `bodies[]`, each `{ name, note?,
   products[] }`: the name the maker prints for the radiator, Afoi Deli's short note in both languages, the product ids
   of its versions in order. Integrity (`lib/content/integrity/bodies.ts`): each product is one of the collection's,
   in one body, once. Optional, so `schema/VERSION` stays 4.
2. **The sidecar** (`scripts/lib/digest/schemas.ts`): `bodies[]` with the products by slug; the digest writes their ids
   (`scripts/lib/digest/bodies.ts`) and refuses a slug no product has or one named twice. TERRE's: «TERRE Electric»,
   «Χωρίς πετσετοκρεμάστρα» / "Without towel rail", `electric-h140`; «TERRE Bathroom», «Με πετσετοκρεμάστρα» / "Towel
   rail included", the coloured and the galvanic rail versions. The names are the data sheet's tables' and Tubes's
   pages'; the notes are the build's, from the sheet's «TOWEL RAIL for TERRE Electric model supplied as an accessory»
   and the Bathroom products' printed names. The record was written by hand as the digest writes it (the digest needs
   the collection's pictures, on the owner's computer).
3. **Nothing else of `scraping/_research/2026-12-20/tubes-terre/` is mapped** (status `source-review`; D-179 is in
   pull request #102, not merged, and #117 treated GPT's research the same way, as a draft for the owner): not the
   projection from the wall (140 and 220 mm, read from the sheet's diagrams), the two Bathroom code patterns
   («TEB# 1400 tttt PS xxxx», «TEBG# 1400 tttt PS yyy», which the records hold back until checked against the printed
   sheet; the sidecar's road is `code.confirmed`, the owner's own check), the accessories' dimensions, the
   glaze-to-photograph associations (by Tubes's file names, which the research calls "not confirmed combinations"),
   the further photographs (not in the picture store; only the owner uploads, D-026) or the document ids and 3D files.
   Each is a sidecar entry or a picture upload once he approves it; the page already shows each when it arrives.

## D-199 · 2026-12-21 · The radiator collection page is built from its v2 design, as a new family

**Decided by the owner.** He merged GPT's v2 design `radiator-collection` (Tubes TERRE), one of pull requests #104 to
#108, within his brief for the seven v2 collection designs: "Orfeas has approved the designs. No further design
confirmation is needed for these seven collection templates. Each build, its lock and any production release still
follow the repository's review process." (D-180). On 21 December 2026 he asked: "Start building the 5 new collection
templates. Delegate to opus 5.5 subagents".

1. **A new family**, `radiator-collection`, for every collection record with `category: radiators` (Tubes TERRE
   today), on the shared base (`inc/family.php`, D-115): `inc/radiator-collection.php`, its view, sheet and script,
   joined to the router before the pack. The pack no longer draws these pages. Its products are read on the page in
   one query of the records table (at most 60), within the collection's budget of record reads.
2. **No product page is built.** There is no radiator product family yet; each product links to its page as it stands
   (the pack's).
3. **The build is one pull request**, `radiator-collection-build`, with its specification
   (`docs/design/pages/RADIATOR_COLLECTION.md`) and a draft lock; the lock is pinned after his merge (step 7 of
   `docs/page-workflow.md`). Nothing is deployed.
4. **What the build decided where the proposal and the rules are silent** is listed in the specification, "Decided by
   the build, for the owner", each **awaiting the owner**: the family's headings in place of TERRE's; the finish opened
   first; a finish's setting photograph only by a caption, so TERRE shows its samples; the bodies' facts as printed and
   Electric's pending picture; the accessories by printed type; the research not mapped (D-200).
5. **The request band** names a finish (`?col=<id>`) and a file (`?doc=<key>`) of such a collection from its record
   (`afoideli_rc_enquiry_resolve()`, asked by `inc/enquiry/site.php`); any other query names nothing.
   `inc/enquiry/site.php` is a file of the frame's lock: it gains one block, as for every family before, and the
   frame's lock is pinned again on this entry. Nothing else of the frame changes.

## D-198 · 2026-12-21 · No «Add to board» on a kitchen composition yet

**Awaiting the owner.** The kitchen collection's proposal puts «Στο moodboard» beside each composition. The Moodboards
index holds no composition photograph (Poetica's choices there are three finish swatches and two colours), and the
selection route answers a product's finish, not a room. Placing a composition's photograph on a board means adding it
to the index, a change to the Moodboards lock, which is not this build's. So the composition offers «Ζητήστε ραντεβού»
and «+ Αποθήκευση» only. If the owner wants the board action, the composition's photograph becomes a visual-reference
choice of the index in a pull request of its own, then the page gains the button.

The same index still offers the SCAV 996 swatch, which the research shows is Pecan Oak and not Pecan Ash SCAV 1029 (the
collection's colour `pecan-oak-scav-996-…` is itself correct); nothing in this build changes it.

## D-197 · 2026-12-21 · A kitchen composition's doors, the maker's door close-ups and example cabinets

**Awaiting the owner** for the wording; the facts are the maker's. Three optional fields, so `schema/VERSION` stays 4:

- `product.doors[]`: the ids of the collection's `colours` a composition's legend names, a glazed door apart from its
  solid twin (Poetica 2 has Pecan Ash with ribbed glass, not solid Pecan Ash). A door the collection's colours do not
  list (Diamond Cream, Steel Stopsol) is named by the legend only.
- `collection.doorDetails[]`: the doors the maker shows close up (Scavolini's four «must-haves»), each with its name, the
  maker's words (from `facts`), the colours it stands for and its close-up where the store holds one. The ribbed-glass
  door stands for the three glazed ash frames.
- `collection.moduleExamples`: example cabinets read from the catalogue's drawings, height and depth of the side
  panels, the widths and base heights of that row, in millimetres, with a note that they are not a kitchen's size. The
  row names («Κρεμαστό Air Box», «Στήλη φούρνου», …) are Afoi Deli's words and await the owner.

`npm run content:check` refuses a `doors` or `doorDetails[].colours` entry that is not a colour of the collection.

Poetica's records were filled from the reviewed research of 20 December
(`scraping/_research/2026-12-20/scavolini-poetica/source.json`), which cites the 2026 edition of the catalogue
(`Poetica.pdf`, added as a source): the nine compositions' `doors`, the four close-ups (their photographs are in the
owner's private archive, not in the store: the page shows the pending frame), the six cabinet rows (printed pages 122,
124, 126), and Poetica 2's worktop, which the older edition's legend did not print: Breccia Medicea, profile 6G60 2 cm
thick; profile 6I60 with an integrated sink, 65 cm deep, 22 cm overall height; the sheet's own thickness unknown. No
text of GPT's draft copy (D-179, in the unmerged #102) was taken: the summary, the introduction and the door words are
the records' own.

## D-196 · 2026-12-21 · The kitchen collection page is built from its v2 design, on the listing tables

The owner: "Start building the 5 new collection templates" (21 December 2026), on the designs he merged (D-180). The
kitchen collection (`kitchen-collection`, pilot Scavolini Poetica) is a new family on the shared base:
`inc/kitchen-collection.php`, its view, sheet and script, and a listing mapping in the plugin
(`inc/listing/families/kitchen-collection.php`). Its specification is `docs/design/pages/KITCHEN_COLLECTION.md` and its
draft lock `docs/locks/kitchen-collection.{md,json}`.

- **The compositions come from the listing tables.** A collection page reads at most three records (D-103); a kitchen's
  compositions are products, so the import projects each into a card (name, layout, photograph, legend, doors) and the
  page reads one slice: one batch of 24, a plain link to the next.
- **The layout is read from the maker's caption** (`type.en`), never from a picture; the filter runs in the browser on
  the compositions the page holds, offered only when it holds them all.
- **Doors and worktop are printed as the legend prints them**, not shortened (the short form would drop the fronts no
  colour lists).
- **The appointment** hands the request band the type `showroom` and the composition's own page, which the band already
  names; no booking system.
- **The request band names a kitchen collection's page and its files** (`?doc=`): `inc/enquiry/site.php` asks the
  family's resolver in one block, so the frame's lock is pinned again on this decision, as the sibling builds of this
  round do.

Every choice the proposal left open is listed in the specification under "Decided by the build", **awaiting the
owner**.

## D-195 · 2026-12-21 · A shading collection's requests are named from its records, in the frame's resolver

**Decided by the build, awaiting the owner**, for D-193. The proposal's «Ζητήστε δείγμα» and «Ζητήστε το αρχείο» name
the module in its colour and the exact file (#107, NOTES.md §3: "Each request names the exact document"; "bind sample
actions to the chosen product's samples flow"). The pack names only the page and the module without a colour, and the
request band names an attachment only through `afoideli_enquiry_resolve()` (`inc/enquiry/site.php`), which asks each
family's resolver in turn and has no filter.

1. **`afoideli_shadecoll_enquiry_resolve()`** (`inc/shading-collection.php`) answers for a shading collection's page,
   its files (`?doc=`), each of its products and each product in one of its documented finishes (`?fin=`), from the
   records, as the tap collection's does (D-054). Any other query names nothing.
2. **`inc/enquiry/site.php` asks it**, after the sanitary resolvers and before the tile product's, in one block of the
   same shape as the others. That file is the frame lock's: the frame lock is pinned again on this entry, its pages
   otherwise unchanged. Reversible: without the block the band attaches the module without its colour.
3. When a `shading-product` family is built, it takes the products' answers over, as the tap product did from the tap
   collection (D-074).

## D-194 · 2026-12-21 · Emisferi's mapping for the shading collection page: three record fields, a credit, the maker's packing

**Decided by the build, awaiting the owner**, for D-193, from the proposal's "Needs a field" (#107, NOTES.md §6) and
GPT's source review (`scraping/_research/2026-12-20/mutina-emisferi/source.json`, #98). Each value entered was read
again in Mutina's own documents on 21 December 2026 (the technical sheet at the single-underscore address the review
gives, and the catalogue).

1. **New, optional record fields** (`lib/content/schemas/`), each written by the sidecar through the digest
   (`scripts/lib/digest/shading.ts`) and held by integrity rule 3: a collection's `finishSettings` (Afoi Deli's choice
   of the photograph that shows a product in a finish, the picture named by its slot: card, hero, wide or a position of
   the gallery), `patterns` (a heading, a text and one or two such pictures) and `packing` (the maker's packing table,
   in the shape of `configurations`, cells as printed); and a picture's `credit`. Optional, so `schema/VERSION` stays 4
   (D-182's rule); the plugin needs no change.
2. **Entered for Emisferi**, in its sidecar and its record: the packing row as printed on the technical sheet, English
   part, p. 10 (9,18 pieces per m², 1 per box, 46 boxes per pallet, 5,60 kg, 257,60 kg, 5,01 m²); the key fact
   «Εφαρμογές» / "Applications" from the sheet's specification («Non structural artisanal partition elements»;
   «Suitable for both residential and commercial areas»), placed before the adhesive so that the complementary pieces
   stay beside it; the glaze line as the collection's fact, GPT's `copy.product` checked against the catalogue p. 4;
   Beige's setting, the card's photograph (the Beige wall). Its `unknown` gains the English sheet's «tape casting»
   (its other parts and the catalogue say slip casting), the anchoring drawing whose labels do not match its arrows, and
   where the glaze line and the setting come from; it loses "the packing table is not shown".
3. **Not entered, until the owner decides:** GPT's introduction (the record keeps Mutina's own); the five photographs of
   Nicolò Panzeri and the Light Blue counter the design shows, which are not in the picture store (four of the maker's
   page, `ambient-03` to `ambient-06`, are already listed in `collected.json`; the press archive is on his computer); every
   photograph credit, whose spelling the review flags («ModoFotgrafia.it»); the CAD archive; the corrected address of
   the technical sheet in the record's sources; the files' languages. Until then the page shows each part's behaviour
   when absent: Light Blue and Brown show the module alone, and the pattern is left out.
4. D-179 (pull request #102, open) reads the owner's "Yes yes and yes" as approving GPT's copy as starting text; this
   build uses one sentence of it, and lists it for him.

## D-193 · 2026-12-21 · The shading collection page is built from its merged design

**Decided by the owner.** He merged GPT's design of the shading collection page, pull request #107 (Mutina Emisferi),
on 20 December 2026 at 20:24 Athens time, with the other merged collection designs ("Orfeas has approved the designs.
No further design confirmation is needed for these seven collection templates", D-180), and on 21 December asked:
"Start building the 5 new collection templates."

1. **A new family**, `shading-collection`, for every collection record with `category: shading`, on the shared base
   (`inc/family.php`): `inc/shading-collection.php`, `views/shading-collection.php`, its sheet and its script. Its
   specification is `docs/design/pages/SHADING_COLLECTION.md`, its lock `docs/locks/shading-collection.md`, a draft
   until he merges the build; its suite `tests/wp/suites/shading-collection.mjs`.
2. **What the proposal left open** is decided by the build and listed in the specification, "Decided by the build",
   for him; each is reversible.
3. **The data** the page needs is D-194; the request band's names are D-195. Nothing is deployed.

## D-192 · 2026-12-21 · The request band names a parquet article, a shade and a question: the frame's resolver asks the family

**Decided by the build, awaiting the owner** (D-190). A request about a parquet article must name the exact article,
and the server refuses an attachment it cannot name (`afoideli_enquiry_attached()`). The frame's
`inc/enquiry/site.php` asks each family's resolver in turn and has no hook, so it gains one call, to
`afoideli_pc_enquiry_resolve()` (`inc/parquet-collection.php`), before the sanitary product's. And the saved list keeps
a collection's address only when it names an article (`productItem()` in `assets/js/core.js`: `cod`, `m` or `t`), so it
also accepts one that names a shade, a format and a grade together (`col`, `fmt`, `grd`), and its list of an
address's allowed keys (`catalogueHref()`) gains `fmt` and `grd`. Nothing else of the frame
changes.

1. **What it names**, in Greek as every email's words are: the page («Original Parquet Impregnati»); a shade, `?col=`
   («… · Noce Miele»: a sample); an exact article, `?col&fmt&grd` («… · Noce Miele · DOGHE TOSCANE 190 · Standard Prime
   · DT/RO/2/SX»); a pair the record holds for other shades but not this one, the same keys («… · Milano Eleganza ·
   SPINA FRANCESE 45° · Standard Prime · Ερώτηση»), with no code; a file, `?doc=`. Any other query names nothing;
   nothing is repaired. The article is named by its three ids, not by its code: the band's rules allow no «/» in a
   query (`inc/enquiry/rules.php`).
2. **The frame's lock is pinned again** on this entry (`npm run locks:pin -- frame --decision=D-192`), since
   `inc/enquiry/site.php` and `assets/js/core.js` are its files. His merge of the build approves or overturns this.

## D-191 · 2026-12-21 · A collection's grades of wood, a code per shade, format and grade, and a shade's room photograph

**Decided by the build, awaiting the owner** (D-190): "New, the maker states it" of step 3 of `docs/page-workflow.md`.
Original Parquet prints one code per shade, format and grade; the record had no place for a grade, so its sheet's codes
(collected on 2026-11-21 into `collected.json`, `sizes[].sheetCodes`) were not shown, and its key fact sent visitors to
the sheet.

1. **The schema** (`lib/content/schemas/`): a collection's `grades` (id, name as printed, the mark printed beside it,
   an optional photograph), a size row's `grade`, and a colour's `setting`, its own room photograph. All optional, so
   `schema/VERSION` stays 4, as for D-182's optional field. Integrity rule 3: grade ids once; with grades every size
   row names one of them and each format and grade is one row; a product's rows name none.
2. **The digest** reads the sheet's columns when the sidecar names the grades (`grades`: id, name, column), one row per
   format and grade, withheld codes left out; and a colour's room photograph where the sidecar's `settings` names the
   file collected.json gives as that colour's `roomPhoto`. `tests/scripts/digest/digest-impregnati.test.ts` holds the
   pilot's record to the digest's mapping, byte for byte.
3. **Impregnati** shows 121 codes: 7 formats × 2 grades × 9 shades, less the five the sheet prints against its own
   pattern or the 2026 catalogue prints otherwise (Milano Eleganza's two chevrons in both grades; Noce Scuro's Tre
   Formati in Standard Prime), now `withheld` with their conflicts in `unknown`. They agree code for code with the 162
   rows transcribed independently in `scraping/_research/2026-12-20/original-parquet-impregnati/source.json` (D-179,
   #102). SUPERDOGHE 260 and JUMBO SPINA 45° stay withheld whole, as before. The «Codes» key fact is removed.
4. **Photographs.** Only Noce Miele's room photograph is in the picture store (the card's and the hero's file); the
   other eight and the two grade photographs are in the owner's archive and are added, with their sidecar entries, in
   a data pull request. Until then the page shows their pending frame.
5. **Not taken from the research folder:** the grades' criteria (knot diameters, the 5 % allowance) and GPT's
   descriptive lines; they are not in collected.json. GPT's alternative text of Noce Miele's room photograph is used,
   as D-179, 3 (#102, the owner's "yes") allows.

## D-190 · 2026-12-21 · The parquet collection is built from its merged design, on the shared base

**Decided by the owner.** He merged GPT's design of the parquet collection, pull request #105 (Original Parquet
Impregnati), on 20 December 2026 at 20:24 Athens time (merge `1e3c167`), with his brief of that evening for the seven
merged collection designs: "Orfeas has approved the designs. No further design confirmation is needed for these seven
collection templates. Each build, its lock and any production release still follow the repository's review process."
(D-180). On 21 December 2026 he asked: "Start building the 5 new collection templates."

1. **The family** `parquet-collection` draws every collection with `category: parquet`, in a family of its own on
   `inc/family.php` (D-115), with its specification `docs/design/pages/PARQUET_COLLECTION.md` and a draft lock
   `docs/locks/parquet-collection.md`. It replaces the pack's page of Impregnati. It is one pull request,
   `parquet-collection-build`; his approval of the build gets its own entry after his merge, and the lock is pinned on
   it (step 7).
2. **What the page does**: the shades with their strip and room photograph and the sample request; the formats and
   grades as radio groups; every code of the record in the first HTML, the chosen row with its save and its question;
   the pairs without a code named as questions; the facts and files; the frame's request band. The choice has an
   address, `?col&fmt&grd`, canonical without it.
3. **Decided by the build, awaiting the owner**, each listed in the specification's last section and the pull request:
   the opener's facts line (shade and grade counts, not a rewritten thickness); the opener shows the record's
   photographs, not the proposal's editorial three; the formats are not grouped by laying pattern (no field; the maker
   prints none); names and sizes as printed; grades without criteria or photographs until collected; the technical
   details as the record's facts; the frame's band and heading; the record's summary, not GPT's.
4. **No «Στο moodboard»**: the Moodboards selection route (D-160) places a product's selection; a collection's article
   with no product record is not one of its kinds, and changing the route is the Moodboards lock's scope. Asked of the
   owner.
5. **Nothing is deployed.**

## D-189 · 2026-12-21 · Add to board on a natural material colour reads the Moodboards choices route

**Awaiting the owner.** Decided by the build of D-187 so that the proposal's «Στο moodboard» under each colour works
without changing a file of the Moodboards lock.

1. **What is placed** is the colour's own sample as a visual reference: the choice `c:<colour id>` that the Moodboards
   index already derives for every documented colour of a natural material collection (the plugin's
   `inc/moodboards/derive.php`), never an exact article (the family has no products and its codes are colours').
2. **How it is read**: one `GET /wp-json/afd/v1/moodboards/choices?ids=<collection>|c:<colour>` per action, the route
   the Moodboards page already answers. The entry (the collection's id, name, maker and address) is printed by the
   page. The selection route (D-160) answers products only and is not changed.
3. **No action** where the colour has no sample, or the language's Moodboards build does not exist.

## D-188 · 2026-12-21 · A colour of a collection may carry a short description, a whole slab and a still life

**Awaiting the owner.** Decided by the build of D-187: the proposal's "Needs a field" (section 6) asks for a short
localized description per colour, a whole-slab photograph and an optional still life.

1. **The record** (`lib/content/schemas/shared.ts`, `ColourOption`): `desc` (Localized, Afoi Deli's text), `slab` and
   `still` (ImageRef, the maker's photographs). Optional, so `schema/VERSION` stays 4.
2. **The sidecar** (`scripts/lib/digest/schemas.ts`): `optionDetails`, one entry per colour by its printed name, with
   `desc` and its `source` (what it was checked against), and `slab` and `still` as pictures of `collected.json`, each
   with its alt text. The digest writes them onto the colour (`scripts/lib/digest/range.ts`); a name no colour has, an
   entry named twice or an empty entry is refused.
3. **The pilot**: Euval Matheria's nine descriptions are GPT's drafts from `scraping/_research/2026-12-20/euval-matheria/`,
   which the owner approved as the starting text on #98 ("Merged. Yes yes and yes", D-179 in pull request #102), checked
   against each colour's page on euval.com as `collected.json` holds it; the record's `unknown` says they await his
   review. Two differ in a word from the maker's: KODRA's «warm grey» where Euval prints «taupe», and TAKAI's
   «Angular» and «charcoal», which Euval does not print (it prints «anthracite»). They are carried as drafted, for him
   to change. The record was written by hand as the digest writes it: the digest cannot run here, because the
   collection's pictures are on the owner's computer.
4. **The nine slabs and the NUREK and TAKAI still lifes are not added**: their files are in the private archive
   (D-179, 2) and not in the picture store, and only the owner can upload them (D-026). The page shows its behaviour
   when absent until then; adding them is a sidecar entry each and a digest run on his computer.

## D-187 · 2026-12-21 · The natural material collection page is built from its v2 design, as a new family

**Decided by the owner.** He merged GPT's v2 design `natural-material-collection`, pull request #106, on 20 December
2026 (merge commit `dcc87f2`), within his brief for the seven v2 collection designs: "Orfeas has approved the designs.
No further design confirmation is needed for these seven collection templates. Each build, its lock and any production
release still follow the repository's review process." (D-180). On 21 December 2026 he asked: "Start building the 5
new collection templates. Delegate to opus 5.5 subagents".

1. **A new family**, `natural-material-collection`, for every collection record with `category: natural-materials`
   (Euval Matheria today), on the shared base (`inc/family.php`, D-115): `inc/natural-material-collection.php`, its
   view, sheet and script, joined to the router before the pack. The pack no longer draws these pages.
2. **The build is one pull request**, `natural-material-collection-build`, with its specification
   (`docs/design/pages/NATURAL_MATERIAL_COLLECTION.md`) and a draft lock; the lock is pinned after his merge (step 7 of
   `docs/page-workflow.md`). Nothing is deployed.
3. **What the build decided where the proposal and the rules are silent** is listed in the specification, "Decided by
   the build, for the owner", each **awaiting the owner**: the record's word «χρώματα» kept over the proposal's
   «αποχρώσεις»; the colour opened first read from the card's caption; a colour's column and sheet tied by its printed
   code and name; the values printed as the record holds them; no slip or catalogue note (they are only in
   `unknown`); the slabs section titled by what it holds.
4. **The request band** names a colour (`?col=<id>`) and a file (`?doc=<key>`) of such a collection from its record
   (`afoideli_nm_enquiry_resolve()`, asked by `inc/enquiry/site.php`); any other query names nothing.
   `inc/enquiry/site.php` is a file of the frame's lock: it gains one block, as for every family before (the tap and
   sanitary collections), and the frame's lock is pinned again on this entry. Nothing else of the frame changes.

## D-186 · 2026-12-21 · The tiles category v2 is approved as built, and its lock pinned

**Decided by the owner.** He merged the build of the tiles category v2, pull request #115, on 21 December 2026 at
01:10 Athens time (merge commit `f987c61`), and wrote: "Merged".

1. **The build is approved as it stands**: D-185, with the points #115 left to him and listed in
   `docs/design/pages/TILE_CATEGORY.md`, "v2 (D-185)", "Decided by the build, for the owner": the chooser's order kept
   from D-094 (most-held first, where the design's screenshot was alphabetical), the record's own size words on a
   product card, the «Ξανά» / "Retry" link of a failed request, and the board dialog saying exact article or visual
   reference before Board A and Board B. His merge approves them as built; each stays his to change by a new decision
   and a new pin.
2. **The lock is pinned on this entry** (step 7 of `docs/page-workflow.md`): `docs/locks/tile-category.md` records the
   approval; what to collect, the layout, the files and the budgets are those of pull request #115.
3. **Left for later, in their own pull requests:** `tests/wp/corpus.mjs` captured again on the v2 pages; the dead tile
   entry of `assets/js/moodboards-add.js` (D-181).

## D-185 · 2026-12-21 · The tiles category is rebuilt from its v2 design, and its lock changes with it

**Decided by the owner.** He merged GPT's v2 design of the tiles category, pull request #114 (reviewed head
`ff4e84f`), on 20 December 2026 at 23:55 Athens time (merge commit `d8872f5`), and asked for its build the same night:
"implement the approved tile-category redesign … Work through to a tested build pull request and a working WordPress
preview for my review. Leave merging and production deployment to me." His brief fixes the final visual decisions:
"Set Feel as a single editorial line of plain text links in taxonomy order, with a fine underline for the current look.
No banners, sample images or swatch stacks. On mobile keep swipe and the expandable All looks list"; "Search follows
the heading directly. Remove the visible count sentence and maker jump. Keep the unfiltered scope totals in accessible,
server-rendered HTML. Preserve the counts used for filters and paging"; "Collection cards show the image, linked maker
and linked collection name. Remove the colour, size and fallback piece counts. Keep the approved wide-card summary and
exact-code evidence. No Save plus on collections"; "Keep maker profile links on cards and in the brand directory without
underlines … Keep the brand pages themselves unchanged"; "Keep the inline filter panel, Collections and Products views,
density controls, product details, Save plus and Add to board. Preserve the selected finish and exact article when
known."

1. **A merged proposal for a locked family is his decision to change its lock** (`CLAUDE.md`, "Who decides", 3; D-178,
   1). The changes are those its notes list under "Rules this changes", within his brief above. Part 1 of
   `docs/locks/tile-category.md`, what to collect, gains nothing ("Needs a field: None"): the exact codes, a row's
   colour and surface, a maker's profile path and the finish a card's picture shows are read from fields the mapping
   already reads.
2. **GET is the page's language** (the notes, §3 "Canonical, indexing and navigation", replacing "filters never in an
   address" of D-094 and D-124's fragment): `q`, `maker`, `colour`, `surface`, `size` (each choice's words, as the
   proposal writes them), `view`, and `choose`, `find`, `offset` for the chooser. Every result, chooser and later page
   is HTML the server prints; the canonical drops every query and fragment. The script enhances the same addresses.
3. **An exact code takes precedence over a name**, matched whole after trimming, case aside (the notes, "References to
   try"); its card shows the matched row and links to it (`?col=&sur=&cod=#sizes` on a collection, `?cod=#sheet` on a
   product). A code alone never makes a card (D-125).
4. **Add to board** on a product card uses the Moodboards selection route (D-160) with the shown finish (`fin`) or the
   exact article (`cod`), as the tile collection does (D-180, 3); the boards' settings are given by
   `inc/tile-category.php` itself, so no file of the Moodboards lock changes.
5. **The build is one pull request**, `tile-category-v2-build`, pinned under this entry so that `npm run check` holds
   the files as built while he reviews; his approval of the build gets its own entry after his merge, and the lock is
   pinned again on it (step 7 of `docs/page-workflow.md`, D-181). Nothing is deployed.

## D-184 · 2026-12-20 · The tap collection v2 is approved as built, and its lock pinned

**Decided by the owner.** He merged the build of the tap collection v2, pull request #112, on 20 December 2026 at 22:31
Athens time (merge commit `1721045`), and wrote: "112 merged".

1. **The build is approved as it stands**: D-182 with his three answers and D-183's change (no finish study; the
   finishes as a small row of samples at the head of the models), with the points #112 left to him and listed in
   `docs/design/pages/TAP_COLLECTION.md`, "v2 (D-182, D-183)", "Decided by the build, for the owner". Each stays his
   to change by a new decision and a new pin.
2. **The lock is pinned on this entry** (step 7 of `docs/page-workflow.md`).
3. **Left for later, in their own pull requests:** the data pull request of Nostromo's ten finish photographs and room
   scenes from his archive; the shared band's heading («Να το δούμε μαζί;», the frame's); `tests/wp/corpus.mjs`
   captured again on the v2 pages; the dead tile entry of `assets/js/moodboards-add.js` (D-181).

## D-183 · 2026-12-20 · No finish study on the tap collection: a small row of finishes inside the models

**Decided by the owner**, on seeing the build of D-182 (pull request #112, before merging it): "I dont like the finishes
section. It shouldnt be there when you open the collection page. Picking the finishes when inside the collection, and
a small preview of them would suffice".

1. **The finish study is gone** (D-182's section 4 of the layout): no featured model's large picture, codes and actions
   between the opener and the models.
2. **The finishes are a small row of samples at the head of the models** (`#finishes`, inside `#products`): «Όλα» and
   each finish with its mark. Choosing one shows every model that has it in that finish, with its code, its photograph
   where the record holds one, its link (`?fin=`) and its save, as the finder's finish did (D-052, D-124); it replaces
   the finder's finish select and keeps its key `fin`.
3. **`featured` is withdrawn** (D-182, 2): it served the study only. No schema, sidecar, digest or record change remains;
   the models keep the order of D-051.
4. «Add to board» stays in the model's details dialog, on the Moodboards selection route (D-182, 4). The opener's jump
   now goes to the models.
5. The rest of D-182 stands: the photographs with fallbacks, the two Nostromo Small references in the grid, the opener's
   credit. The lock is pinned on this entry.

## D-182 · 2026-12-20 · The tap collection is rebuilt from its v2 design, with a featured model chosen by Afoi Deli

**Decided by the owner.** He merged the v2 design of the tap collection, pull request #109 (Fantini Nostromo), on 20
December 2026, and his brief for the seven merged v2 collection designs asks for each to be built in turn ("Tiles first,
then faucets"; "Apply this same cycle to every family"). After the tile collection's lock (D-181) the build session
asked him three questions; his answers:

- The finish study's photographs: "Build now with fallbacks (Recommended)": the records hold only E013B's Chrome photo;
  the other ten finish photographs and the new room scenes come in a separate data pull request once he uploads them
  from his computer. Until then a finish shows its own sample, never another finish's photograph.
- The model and finish the study opens on: "Editorial choice in sidecar (Recommended)": a new Afoi Deli field names
  them; Nostromo gets E013B in Matt British Gold PVD.
- 5002T904W and 5002G995, which Fantini's data sheets list under Nostromo Small: "Keep them in the grid": all 42 stay in
  the finder until Fantini answers; the proposal's separate note is not built.

1. **A merged proposal for a locked family is his decision to change its lock** (`CLAUDE.md`, "Who decides", 3): the
   changes are the proposal's notes' section 7, within his three answers above.
2. **`featured`** (`lib/content/schemas/records.ts`): `{ product, finish }` on a collection record, Afoi Deli's choice;
   the sidecar's `featured` writes it (`scripts/lib/digest`); integrity rule 2 holds that the product is one of the
   collection's and the finish one of the product's. Optional, so `schema/VERSION` stays 4. Nostromo's record, which no
   sidecar in this repository makes (it came from the Next.js pipeline), holds it directly. A collection without it
   shows its finishes as a list, with nothing to choose.
3. **The designer credit**: the opener names no designer; each model keeps its own (Davide Mercatali), as before
   (the proposal's "Needs a field", 3). The collection's `keyFacts` credit is not changed until Fantini's credit is
   reconciled.
4. **Add to board** is the page's own action, on the Moodboards selection route (D-160) for the chosen model and finish;
   the boards' store and the route's settings are given to this family by `inc/tap-collection.php` itself, so no file
   of the Moodboards lock changes.
5. **The build is one pull request**, `tap-collection-v2-build`, pinned under this entry; his approval of it gets its
   own entry after his merge. Nothing is deployed.

## D-181 · 2026-12-20 · The tile collection v2 is approved as built, and its lock pinned

**Decided by the owner.** He merged the build of the tile collection v2, pull request #110, on 20 December 2026 at
21:30 Athens time (merge commit `7bc294d`), and wrote: "Merged".

1. **The build is approved as it stands**, with the points pull request #110 left to him and listed in
   `docs/design/pages/TILE_COLLECTION.md`, "v2 (D-180)", "Decided by the build, for the owner": the long-name sizes
   at 16 and 28 characters, the board dialog's loading and empty states, the actions row renamed `.tc-actions` so that
   `assets/js/moodboards-add.js` adds no second board action, and the measured `sizes`. His merge approves them as
   built; each stays his to change by a new decision and a new pin.
2. **The lock is pinned on this entry** (step 7 of `docs/page-workflow.md`): `docs/locks/tile-collection.md` records
   the approval; what to collect, the layout, the files and the budgets are those of pull request #110.
3. **Left for later, in their own pull requests:** the dead tile entry of `assets/js/moodboards-add.js` (the Moodboards
   lock's file), and `tests/wp/corpus.mjs` captured again on the v2 pages.

## D-180 · 2026-12-20 · The tile collection is rebuilt from its v2 design, and its lock changes with it

**Decided by the owner.** He merged the v2 design of the tile collection, pull request #103 (Florim SensiTerre), on
20 December 2026 at 20:23 Athens time, and in his brief of the same evening for the builds of the seven merged v2
collection designs he wrote: "Orfeas has approved the designs. No further design confirmation is needed for these seven
collection templates. Each build, its lock and any production release still follow the repository's review process."
and "Begin the WordPress build of tile-collection now, using Florim SensiTerre."

1. **A merged proposal for a locked family is his decision to change its lock** (`CLAUDE.md`, "Who decides", 3; D-178,
   1). The changes are the ones the proposal's notes list under "Rules this changes" (section 7), and only those: part 1
   of `docs/locks/tile-collection.md`, what to collect, is unchanged ("Needs a field: None").
2. **The build is one pull request**, `tile-collection-v2-build`, in the existing WordPress family on the shared base,
   inside the v2 frame. It is pinned under this entry so that `npm run check` holds the files as built while he
   reviews; his approval of the build is recorded in its own entry after his merge, and the lock is pinned again on
   it (step 7 of `docs/page-workflow.md`).
3. **Add to board uses the Moodboards selection route** (`GET /wp-json/afd/v1/moodboards/selection`, D-160): the
   tile picture's action asks the route for the page's selection and places what it answers, an exact article or a
   labelled visual reference. The action of `assets/js/moodboards-add.js` no longer appears on the tile collection,
   because the page's actions row is no longer `.tc-tools`; that file, which the Moodboards lock pins, is not changed
   here, and its tile entry is left for a later clean-up of that lock.
4. **Nothing is deployed** from this build.

## D-178 · 2026-12-20 · v2 reaches the catalogue pages: each family redesigned, tiles first, then taps

**Decided by the owner.** After v2 was promoted (#97) he wrote: "Only the starting page is of the new site tho. Tile
collections and section are still the old one". That is so: the design of #76 covered the frame, the home, the brands
and Moodboards, and the nine locked families (tile category, collection and product sheet; tap category, collection
and product; sanitary category, collection and product) kept their v1 bodies inside the v2 frame (D-131). Asked
whether each should be (a) restyled only, keeping its layout, choices and data, or (b) redesigned within v2, he
answered: "B and tiles first then faucets".

1. **Each locked family is designed again by a designer**, as a full redesign within the v2 language
   (`docs/design/proposals/frame/` and what was built from it), through the seven steps of `docs/page-workflow.md`.
   A merged v2 proposal is his decision to change that family's lock (`CLAUDE.md`, "Who decides", 3): it gets its
   entry here, is built, and the lock is pinned again.
2. **Order:** tile collection, tile category, tile product sheet; then the tap product, collection and category;
   sanitary after them unless he says otherwise. The furniture families and the rest of D-092 are designed in v2 from
   the start.
3. **Branches** are `design/<family>-v2-gpt`, since the v1 design branches still exist.
4. **The messages** for the three tile families are in `docs/design/CATEGORIES_PLAN.md`, "The v2 messages". The tap
   messages are written when the tiles are under way.

## D-177 · 2026-12-20 · The brand profiles are approved as built, and their lock pinned

**Decided by the owner.** He merged the build of the brand profiles, pull request #89, into `release/v2` on
20 December 2026 at 12:31 Athens time, and wrote in the session: "89 merged". Merging is his approval (`CLAUDE.md`,
"Who works here"), so the family `brand` is locked as built: `/brands/<slug>/` and `/en/brands/<slug>/` for every
brand record, from the design he merged in #77 and the introductions of #78, on the shared listing system (D-171).

The points D-171 listed as awaiting him stand as built with this merge and stay his to change: the lock check
accepting `listing.category` `all` for a brand page, the rooms chosen by rule (Florim opens on Araldica), collections
in batches of 24, looks offered for tiles only, the enquiry band from the frame's data, the heading's size by the
name's length; and the differences declared after the independent review: no product list on a profile, as the
design shows, collections by `collection.order` then name (no record holds an order today, so alphabetical), and the
English collection addresses of families not built yet.

Not part of this decision: «Add to board» from a collection preview, which is built next on `AFD.brand.entry`.

## D-176 · 2026-12-20 · The Moodboards page is approved as built, and its lock pinned

**Decided by the owner.** He merged the Moodboards index, pull request #83, and then the build of the Moodboards
page, pull request #86, into `release/v2` on 20 December 2026 (#86 at 12:02 Athens time), and wrote in the session:
"83 merged", then "86 merged". Merging is his approval (`CLAUDE.md`, "Who works here"), so the family `moodboards` is
locked as built: `/moodboards/` and `/en/moodboards/`, from the frame design he merged in #76, on the index of D-140.

The points earlier entries listed as awaiting him stand as built with these merges and stay his to change: D-140 to
D-145 and D-160 (the import rule, the picture types, when a choice is exact, no illustration, the statuses the index
holds, the check in `npm run check`, no size and no article code in the boards' words), and D-146 to D-149 (the page
as built, pins and no presets or shuffle, what a board sends to the saved list and a quote, products and chips on
their own white ground).

Not part of this decision: "Add to board" from product pages (#87) and from a brand's collection preview, and
cut-out or illustrated products, which wait for his word on the source of the outlines (D-143, D-149).

## D-171 · 2026-12-20 · The brand profiles are built from their merged design, on the shared listing system

**Awaiting the owner.** The owner approved the v2 assignments (“brand directory and profiles”) and merged the profile
design (#77) and the introductions (#78). The build, on `build/brand`, takes `/brands/<slug>/` and
`/en/brands/<slug>/` out of the pack for the family `brand` (`docs/design/pages/BRAND.md`, draft lock
`docs/locks/brand.md`). The choices the design did not make, made by the build:

1. **One listing family, one page per maker.** Its mapping (page type `brand`) lists two kinds on each maker's page
   (`sub` = the slug): the maker itself (name, introduction, rooms) and its collections. It names `listing.category`
   `"all"`; `npm run locks:check`, which allowed `"all"` for a `list` (D-130), now allows it for a `brand` page too
   (`scripts/lib/locks/listing.ts`, with a test). The page reads no record, under the `brand` budget's one.
2. **The four rooms are derived**: the maker's published collections in the listings' order (`order`, name, id), the
   first of each category first, each with its cleared, described hero, else card. The proposal's editorial picks and
   opening order (Florim on SensiColore, then SensiTerre, Tonalia, La Roche) are in no record; with no `order` in the
   records Florim opens alphabetically (Araldica). A future editorial order can be held in `collection.order`.
3. **The range is paged by 24** (the `brand` budget's batch), not 12 as the design's stand: a plain link
   «Περισσότερες συλλογές» for a page opened without script, the design's button with script. A search, category or
   look over a longer range is answered by the listing route over every collection. The A–Z view sorts what is loaded.
4. **Looks are the tiles' `sub` only** and are offered to a maker of one category; a sanitary `sub` (Teseo's
   washbasins) is not a look.
5. **The request band's showrooms** are named from the frame's prepared data rather than their records, so that the
   page stays at no record query; nothing is attached (a maker's page is for browsing, D-125).
6. **The h1's size steps** (`maker-long` above 11 characters, `maker-longest` above 18), the design's two classes,
   by a length rule.

## D-170 · 2026-12-20 · The brand directory is approved as built, and its lock pinned

**Decided by the owner.** He merged the build of the brand directory, pull request #80, into `release/v2` on
20 December 2026 at 09:53 Athens time, and wrote in the session: "80 merged", then "Done". Merging is his approval
(`CLAUDE.md`, "Who works here"), so the family `brands` is locked as built: `/brands/` and `/en/brands/`, from the
design he merged in #75, on the shared listing system (D-130).

The eight points D-130 listed as awaiting him stand as built with this merge and stay his to change: the lock check
accepting `listing.category` `all` for a list, a maker's categories and picture derived from its records, the opening
maker, the three names without a record as plain text, paging and server-side filtering beyond 24, the kept title and
description, and the category choices in the first HTML; and the two differences added after the independent review,
the invitation drawn as the design's text link, and the tab order left as the design has it.

Not part of this decision: the `brand` profile family (design #77), which is built next, and the v2 frame the
directory will be drawn inside (D-131, #84).

## D-166 · 2026-12-20 · Every collection other than tiles opens on its collection photograph

**Decided by the owner.** Asked in the session on 20 December 2026 at 14:53 Athens time, “Do you want every non-tile
collection to default to its collection photo?”, having been told that of the 32 collections whose category is not
tiles, 12 opened on their collection photograph and 20 on a product's chip (Itaca on a matt-black roll-holder
fitting, Flaminia APP on a WC), he answered: “Yes”.

So an entry's default choice (the card's `default`, rule revision 7) is, for a collection of the category `tiles`, its
first choice, the field tile's sample edge to edge (D-165, unchanged); for every other collection, wall panels,
parquet and natural materials included, its labelled collection photograph, a visual reference (a collection
photograph is never an exact product, and the action says so before adding). A collection other than tiles with no
cleared collection photograph keeps its first choice: none is borrowed or made, and `wp afd moodboards status`,
`verify` and `npm run moodboards:check` count and name it (none today).

What changes: what a maker's collection preview places, on a card and in the room action of a maker of one
collection (D-165). What does not: the catalogue card's picture and the picker's first item (already the collection
photograph for every collection), the product and finish choices in the picker, «Add to board» on a product page
(D-160 to D-164), and the layers already on a visitor's boards, which are read again by their own ids and never
replaced.

## D-165 · 2026-12-20 · «Add to board» from a maker's collection previews

The owner's brief, section 5, point 4: “Allow a visitor to add the current choice from a product page or a brand's
collection preview directly to either board.” Built on the brand profiles (`/brands/<slug>/`, `/en/brands/<slug>/`,
D-171, locked by D-177). The build's choices, **awaiting the owner**:

- **Where.** Every collection card offers «Προσθήκη σε σύνθεση» / «Add to board» below its link, and cards drawn later
  (a search, a category, «More») get it as they arrive. A maker of one collection has no card, only its rooms: the
  action then sits below the introduction and names the room shown (it does for any maker with rooms). It is drawn
  by the Moodboards family's script and sheet, loaded on brand pages by the Moodboards file (`inc/moodboards.php`), as
  on the product pages (D-161): no file of the locked `brand` family changes, and brand pages never load the board
  editor.
- **What is added.** The collection's index entry and its default choice, answered by
  `GET /wp-json/afd/v1/moodboards/selection?collection=<id>&preview=1` from the index itself: the first choice the
  index orders for the collection (a tile range's field tile, its sample edge to edge, before decors; for other
  products the first the index lists), else, for a collection whose records give no finish picture, its labelled
  collection photograph. Exact or a visual reference as the index holds that choice, the verdict the Moodboards page
  shows for it, and said before anything is added. The request names the collection only; nothing about a board.
- **A board action, not a save.** A collection card stays for browsing, with no plus and no save (D-125). «Add to
  board» puts a picture on one of the visitor's two boards in this browser; it adds nothing to the saved list, and a
  quote still takes only a board's exact products, through the board's own «Save to list» (D-125).

## D-164 · 2026-12-20 · A sanitary product's selection on a board is what its page saves

**Awaiting the owner.** Replaces, for sanitary products, D-162's reading of a part as one group of finishes. A review
found the board and the page disagreeing (D-126): an Itaca washbasin with its cabinet in lacquer, fully chosen, was
saved whole by the page and called «not every part chosen» by the board, because the cabinet's lacquered and wooden
finishes are two groups of one part; and an Itaca WC in one finish, saved by the page as the product, was a visual
reference on the board. The board now asks the sanitary family itself: its enquiry's resolution of the address
(`afoideli_sanprod_enquiry_resolve()`, the function the saved list and the enquiry read an item with) decides whether a
selection is whole or partial, and the parts are the page's palettes (the basin, the cabinet, the towel rail), so the
alternative finishes of one part are one part. A whole selection of one part is one exact product; of several parts,
components of one, saved and quoted as the page's own item (its id and address as the page writes them); a partial
one, visual references. The index's own choices of a sanitary product (the board's picker, and a placed choice read again
on a later visit) are built by the same answer, so a WC in one finish stays the exact product after a reload. The
plugin asks through the filter `afoideli_moodboards_page_selection`; the rule's revision is 6. Other families keep D-142
and D-163.

## D-163 · 2026-12-20 · A product page's choice is read from its record, on the server

**Awaiting the owner.** «Add to board» sends the product's id (a tile collection's id) and the page's own selection
(its address's query: `?cod=`, `?fin=`, one key per part) to `GET /wp-json/afd/v1/moodboards/selection`, which reads
them against the product's record and answers the index's choices with their pictures. An article code places that
article, exact, with its code; a finish places that finish, exact by D-142; a finish the index holds no picture for is
not placed. A saved choice placed this way that the index stores under another id (an article by its code, one sample of
several formats) is checked again on later visits by the same reading (`p:<product>:<finish>[:<code>]`), never replaced.
No board, layer or position is sent.

## D-162 · 2026-12-20 · The parts of one product on a board

**Awaiting the owner.** The owner's brief, section 5, point 4: sanitary and furniture parts that are independently
configurable go as «separate layers belonging to one product». A product whose finishes form several groups (a basin
and its cabinet, a shelf and its towel rail) is placed as one layer per chosen part, each the index's component choice.
The parts are one exact configuration together only when every group has a documented finish chosen, which is the
selection the product's page itself saves as one item: the board then saves and quotes them as that one item (its id
and address as the page writes them) and marks each layer «Part of an exact product». A part missing, a part removed
or retired, or another finish given to one part: every part is a visual reference.

## D-161 · 2026-12-20 · «Add to board» on the product pages

The owner's brief, section 5, point 4: “Allow a visitor to add the current choice from a product page or a brand's
collection preview directly to either board.” Built for the tile product sheet, a tile collection's chosen article,
the tap product and the sanitary product, as the frame proposal's product view shows it (#76): «Προσθήκη σε σύνθεση» /
«Add to board» with the page's Save and Request actions, then the board, then «Δείτε τη σύνθεση» / «View board». The
build's choices, **awaiting the owner**: the action is drawn by its own script and sheet, which the Moodboards family
loads on those pages, so no file of the four locked families changes and no lock is pinned again; it says before
adding whether the choice is an exact product, the parts of one, or a visual reference; without script it is absent
(the page's own Save and Request stay). A tile collection's article (one of the collection's own formats: its colour,
surface and code) is saved from the board as the collection page saves it (`<collection>-<code>`,
`/collections/…?col=…&sur=…&cod=…`), on that colour's sample; a product's article as its product page saves it. The brand profile's preview
waits for the brand family: it will call `AFD.moodboards.add()` (documented in `assets/js/moodboards-store.js`).

## D-160 · 2026-12-20 · No size and no article code in the boards' words

The owner's brief, section 5, point 2: “Hide dimensions, codes, duplicate formats and special pieces such as gradone.”
The independent review of #83 found codes and sizes in the index's shown words (a model named by its code, «24028436»;
alternative texts with «120x240 cm»; Florim Sensi Decoro's finishes named «6mm» and «9mm»). The rule (revision 3)
now takes every size and every article code (a word of four characters or more with three digits) out of what a
visitor reads: a choice's label, model, component and alternative text, and a cover's alternative text. A model named
only by its code is shown by its product's type («Washbasin spout»); a finish named only by a size or a code is shown by
the colour or the collection name its record holds, never by an invented one, and each such case is counted
(`renamed`, in `wp afd moodboards status|verify` and `npm run moodboards:check`). The identifiers (a choice's id, an
exact choice's `ref`, addresses) stay whole: a saved item still names its article. `npm run moodboards:check` fails
when any shown word of any entry of the catalogue, in either language, holds a size or a code. **Awaiting the owner**
for the fallbacks' wording.

## D-150 · 2026-12-19 · The search test counts every kind the route finds

**Awaiting the owner.** Made by the verification session of the v2 build so that GitHub's "WordPress" check can pass
again. The owner has not said anything on this point.

**What failed.** Since #78 added the brand introductions, Fantini's summary names Nostromo. GitHub's "WordPress" check
(MariaDB) then failed one of its 565 checks on `main` at `9da0e12`, on `release/v2` and on #80:
`tests/wp/suites/search.mjs`, "the route gives the first eight and the count by default". The check required the
total for «nostromo» to equal the collections plus the products. On a disposable site built from `release/v2`
(`a8ec0b1`), `GET /wp-json/afd/v1/search?lang=el&q=nostromo` answers `total` 44 with `totals` brand 1 (Fantini,
`/brands/fantini`), collection 1 and product 42. Fantini is found by its summary.

**Why this is the documented behaviour.** A brand's entry is its name, with its summary as its line
(`docs/design/pages/SEARCH.md`, field map, "Line under a pick"; `inc/search/entries.php`). The search compares each
word with the row's text: its name, line and extra words (D-116, points 1 and 3). This is how the Node site's document
worked (`lib/content/resolve/indexes.ts`, `lib/search/words.ts`), and D-116 held the plugin to that document's answers.
The test's assumption that no brand matches «nostromo» was true of the records until #78 and is no longer true.

**Decided.** The check now states the rule: the first eight entries, and a total equal to the sum of every kind's
total, with at least one collection and one product. Nothing else in the suite changes. The search lock lists
the suite among its tests but does not pin it (`docs/locks/search.json`, `pins`), so the lock is not pinned again.

If the owner wants brands found by their name alone, that is a change to the search (D-116), not to this test.

## D-149 · 2026-12-19 · A product alone and a finish chip keep their own white ground on the board

**Awaiting the owner.** On the Moodboards board every picture is a rectangle in its own proportion, as the records hold
it. A product photographed alone (`isolated-product`) and a finish chip keep the white ground they were photographed
on: the records hold no cutout, and a blend that hid the white also showed the layers beneath through the object. The
proposal's hand-cut outlines of three taps, a basin and a door are not built, and no finish is painted on another
finish's photograph (D-143). A tile sample, a detail and a collection photograph fill their rectangle edge to edge.
Transparent product pictures, where makers supply them, would make true cutouts possible without a code change.

## D-148 · 2026-12-19 · What a board sends to the saved list and to a quote

**Awaiting the owner.** «Save products to list» adds a board's exact products (choices with a `ref`, D-142) to the
site's saved list with the id, address and selection their own product pages save, so that one article is one item.
«Request a quote» does the same and opens Contact's project request with the list attached
(`/contact?type=project&quote=1`, the explicit list request of D-125): the server's enquiry, never a mail link. A
visual reference never enters either; the sentence above the two actions counts both kinds before either is used. The
picker's «Saved» shows the saved list's products with a picture, placed as exact products.

## D-147 · 2026-12-19 · Pins fix a layer's place; no presets or shuffle

**Awaiting the owner.** The proposal's pins kept a finish through its colour presets and shuffle. Those presets are
curated pairings that do not exist yet (its notes, section 6), so neither presets nor shuffle are built; a pin fixes a
layer's place and size instead, and «Arrange» leaves pinned layers where they are. Presets can come back when the owner
curates them.

## D-146 · 2026-12-19 · The Moodboards page, built from the merged frame proposal

The owner merged the frame proposal (#76) and his brief of 19 December asks for `/moodboards/` and `/en/moodboards/`
with the board editor. The page is a family of its own (`docs/design/pages/MOODBOARDS.md`, draft lock `moodboards`) on
the Moodboards index (D-140). The build's choices, **awaiting the owner**:

- The first HTML holds the H1, the explanation and the catalogue of collections a board takes from: a plain form
  (text, category, maker), one batch of 24 cards as plain links and a plain link to the next page (D-103). The proposal
  showed that list only inside its picker dialog; the picker is built too.
- The page and its later pages are indexed at the production stage like every list; a filtered or searched address is
  never indexed and its canonical is the first page. A board has no address and is never in the HTML: it lives in
  `localStorage` under `afoideli:moodboards:1`, one key for both languages, with nothing migrated from the proposal's key;
  What leaves the browser is exactly this: GET requests to the index's public routes, never a POST; when the page checks saved choices again, one request per collection naming that collection's public choice ids (`<collection>|<choice>`), as opening that collection in the picker would; no layout, no layer or board id, no position, no order, no cookie (`credentials: omit`). The answers are public and cacheable and carry nothing of a visitor.
- Saved choices are asked of the index again on every visit, in the page's language; a choice it no longer holds is
  flagged and kept; nothing is substituted.
- Keyboard: focus does not select. Enter or Space selects a layer, F2 opens its finishes; Tab passes over the other
  layers to the dock with the selection kept; after Pin, Remove, Undo or Redo focus stays on the control or lands on the
  selected layer, Undo or Add material, never on the page. A new layer starts at about half the board (a tall object at
  about a third), as the reference does.
- The index gains, for this page: each exact choice's product address, saved-item id and name; each language's
  filter choices; a collection's labelled photograph in its choices' answer; underscores read as spaces in its search
  words; a surface's own colour samples (its field tiles) before its decors and mosaics, so that a search or a card
  opens on the material itself. The rule's revision is 5.
- `AFD.moodboards.add()` (`assets/js/moodboards-store.js`) is the entry point «add to board» will use from product
  pages and brand previews (the next pull request).

## D-145 · 2026-12-19 · The Moodboards check runs in `npm run check`

**Awaiting the owner.** `npm run moodboards:check` (`scripts/moodboards-check.php`) derives the Moodboards index from
`content/` by the plugin's own PHP rule and fails on a collection missing or twice in a language. It joins
`npm run check`, so CI and the Stop hook run it on every pull request; it needs only PHP, which `npm run test:php`
already needs. The plugin's main file loads `inc/moodboards.php` (and, for WP-CLI, `inc/moodboards-build.php`) and
installs the two tables on activation. No dependency and no plugin is added.

## D-144 · 2026-12-19 · Which statuses the Moodboards index holds

**Awaiting the owner.** The index never decides a status: a collection is in it, in a language, when its record is not
retired, its brand has a record and its page in that language is published by the importer. At the stage `review`
(staging and disposable sites) that is every record, so the index holds all 180 collections today; at `production`
only a record whose file says `published`, so the index on a production site stays empty until records are published
by pull request. The brand pages are to use the same rule (`afoideli_moodboards_shown()`), so that a brand's
collections and its Moodboards entries are one set.

## D-143 · 2026-12-19 · No illustration is generated for Moodboards yet

**Awaiting the owner.** The index has a labelled `illustration` kind but produces none. The «Try finishes» tracings of
D-111 and the proposal's simulated tap finishes are not mapped: a model in a finish it was not photographed in is
shown as that finish's chip, never as a recoloured photograph, until the owner approves an illustration source.

## D-142 · 2026-12-19 · When a Moodboards choice is an exact configuration

**Awaiting the owner.** A choice is an exact configuration, which a saved item, a list or a quote line may take, only
when the records prove one article: one product, one finish of it (or a product offered in no finish, shown by its own
photograph taken alone), a single group of finishes, and no format or exactly one whose code for that finish is
printed. A sample shared by several formats, a product with several formats, and a
finish of one part of a product whose other parts have finishes of their own are visual references, with no product
reference in any answer (D-125). The product, finish, component, configuration and source ids are kept on the server
for the specification and the ERP.

## D-141 · 2026-12-19 · What each Moodboards picture is called

**Awaiting the owner.** A sample of tiles, wall panels, parquet or natural materials is a `tile-sample`, placed edge to
edge; of any other category a `chip`. A product photographed alone in the finish its record names is an
`isolated-product` (a surface's, a `tile-sample`); in its setting, a `detail`. The collection's photograph is always a
labelled `collection-photo`. The records do not say whether a sample is cropped edge to edge: that is the maker's
sample as collected, and a sample that is not is a record to correct.

## D-140 · 2026-12-19 · The Moodboards import rule, built as data

The owner's brief of 19 December authorised implementing now the scraping and import rule of section 6 of the frame
proposal's notes (#76): “Implement the scraping and import rule in section 6 of the pinned handover now, including
documentation, validation and tests.” `wp afd import` derives one entry for every collection shown under a brand, in
each language, from the records table, with its visual choices, into two prepared tables published like the search's;
a public, bounded route reads them; `wp afd moodboards status` and `verify` and `npm run moodboards:check` hold the
index to the collections. No list is kept and no page is scraped. The rule is `docs/moodboards.md`. The board editor
(`/moodboards/`, `/en/moodboards/`) and «add to board» are later pull requests, from the merged design.

## D-137 · 2026-12-20 · The phone listing bar's test waits for each scroll; product-page CLS is as on v1

**Found by the verification of `release/v2` (cfe051f).** `tests/browser/mobile.mjs` failed in 2 of 3 full runs at the
phone filter step (`tests/browser/phone-filter.mjs`): after a chip is removed, the listing bar did not come back under
the header when the page scrolled back up.

**Cause: the test's timing, not the page.**
- The bar returns when a scroll event finds the page higher than at the last event (`catalogue-listing.js`, D-123).
- The test scrolled down to 1,000 px and back up by 160 px with no frame between the two. Chrome sends one scroll event
  per frame, so when both moves fell into one frame the page saw a single event at 840 px, the direction between them
  was lost, and the bar stayed in place.
- Deterministic demonstration: both scrolls in one frame never bring the bar back; with a frame between them it
  returns every time.
- A visitor's two movements never fall into the same frame, so the page is unchanged.

**Decided by the build, awaiting the owner.**
- The test now waits for the scroll event of each move before the next one.
- What it asserts is unchanged: the bar returns under the header, within the viewport, with the same controls.

**Results.**
- Before: 3 of 10 runs of `mobile.mjs` failed on this machine, each with only the 840 px scroll event recorded.
- After: 120 of 120 runs of the filter check pass (20 runs at 320, 350 and 390 px in both languages, CPU slowed ×2),
  and 20 of 20 runs of the whole `mobile.mjs` (320 and 390 px, both languages).

**Product-page CLS.** The lab CLS of 0.16 to 0.20 at 1440 px on two product pages was measured on v1 by the same
method: 10 fresh contexts each, on a v1 site built from `975d2ed`.

| Page | v1 | v2 |
| --- | --- | --- |
| `/products/florim-sensiterre-cubo/` | 0.165 in 8 of 10 runs (0 in 2) | 0.163 in 10 of 10 |
| `/products/fantini-nostromo-24028436/` | 0.194 in 7 of 10 runs (0 in 3) | 0.196 to 0.198 in 8 of 10 (0 in 2) |

The shifting elements are the families' own (`ps-open`, `ps-panel`, the request band; `tp-info`, `tp-versions`,
`tp-order`, the finish choices). v2 adds only the header cluster as a minor source on the first page. v1 has the shift,
so v2 did not introduce it. It is left as it is and is reported for the owner as a question for those families.

## D-136 · 2026-12-20 · The v2 home: full-viewport opener, product families, company section, brand ribbon

**Decided by the owner.** The design of #76, which he merged, is his decision for the home of the `frame` family
(`CLAUDE.md`, "Who decides", 3). In his brief: "On the homepage, the opening image fills the first viewport. Use
product categories, with “Είδη Υγιεινής” on the Greek opening slide. Show product families below, then the original
company section, rolling brand ribbon and showroom content. Keep the board editor off the homepage." On 19 December
2026 he answered: «Τι κάνουμε» and «Ανά χώρο»: "Drop"; the design's own opening and family photographs: "yes".

This replaces the home's look of **D-120** (its data rules stay, extended below) and **D-124 point 1** ("Show six
static brand links and one directory link on the home page"): the owner's merged design restores the rolling ribbon
("i liked the rolling brand ribbon better", in the design's notes).

**What is built** (the frame lock, version 10):

1. **Opener.** It is a manual sequence of the categories of `navigation.json` `home.worlds`, in this order: sanitary,
   tiles, taps, kitchens, wellness, radiators. «Είδη Υγιεινής» comes first in Greek and «Sanitary ware» in English.
   - It fills the first viewport (`100vh`, then `100svh`; at least 460 px) under the transparent header (`over`, made
     solid on scroll by D-131).
   - Previous and next buttons, the arrow keys and a horizontal swipe move it; it has no autoplay. A polite live
     region announces each change, and progress reads 01–06. Under reduced motion there is no fade.
   - Without script the first slide shows and the pager stays hidden. The other slides are `aria-hidden` and `inert`.
   - The first slide's picture is the largest paint: it is preloaded with its widths (D-121), has its size and
     `fetchpriority="high"`; the others load lazily, and only when shown.
2. **Product families.** The featured categories of `frame.menu.featured` that hold something, in that order, then
   «More categories» with every other category as a plain link. A category that holds nothing leads to its own page
   where one exists, else to its enquiry (D-120). The heading carries the Moodboards link, as the design shows.
3. **Company section.** The statement (`site.home.companyKicker`, `companyTitle`) and the three figures (published
   showrooms, categories, brands of the line), where the home already read them.
4. **Brand ribbon.** Every brand of the line, in the owner's order (`home.brands`), then the other brand records.
   - Each mark links to its brand page; a name is shown where the theme has no logo.
   - It moves by CSS. It pauses on hover, on focus and with a pause button (`aria-pressed`), and stops off screen.
   - The second copy is `aria-hidden` and `inert`, so only one copy is in the keyboard order and the accessibility
     tree. Under reduced motion it becomes a still grid.
   - It ends with «All brands».
5. **Showrooms.** The footer's (D-131); the home's own section and its booking action are removed. «Τι κάνουμε»
   and the spaces are dropped. The board editor is not on the home.
6. **Pictures (`home.worlds`, new `home.families`).** A store picture (`/media/…`) takes its description, size and
   rights from the record that holds it; the integrity rule refuses one that no record holds with cleared rights. A
   theme picture carries the key of its description, or `decorative: true` where no text describes it yet. The picks
   are the design's:
   - **Slides:**
     - sanitary: `/floor-bath/landing-bath.jpg`
     - tiles: `/media/florim/sensiterre/gallery-14.webp` (florim-sensiterre's hero)
     - taps: `/floor-bath/landing-kitchens.jpg`
     - kitchens: `/floor-bath/landing-kitchen.jpg`
     - wellness: `/categories/wellness-yoku-sh.jpg` (decorative)
     - radiators: `/categories/radiators-terre.jpg` (decorative)
   - **Families:**
     - tiles: Lunaris's card
     - sanitary: Itaca's hero
     - kitchens: Poetica 2's card
     - wellness and radiators: the two theme pictures
     - taps: the design's Nostromo P5 detail exists only in the proposal folder, so until it is uploaded and a record
       holds it, the family shows the category's own picture (fantini-nostromo's card).
   The family tiles' pictures are decorative: the tile's text names them.
7. **Data.** `home.families` and `worlds[].decorative` are added to the schema (optional; `schema/` does not change).
   The builder is engine 5.

8. **After review (build decisions, awaiting the owner):**
   - **Spaces' pages:** the four pages `/spaces/*` (and `/en/spaces/*`) keep answering and stay reachable by plain
     links. The footer's library column lists them (`frame.footer` gains `{ "spaces": true }`, from the menu's
     spaces). "Drop" is read as dropping the home's «Ανά χώρο» section only. Whether the pages themselves stay or are
     retired with redirects is his to say.
   - **Header scrim:** a restrained dark gradient scrim lies under the transparent header (36% to 26% to 0, over the
     header and 48 px below). With it every control keeps at least 4.5:1 against the brightest tenth of the pixels
     beneath it, on every slide at 350, 390, 768 and 1440 px, in both languages (lowest 5.12:1, the taps slide at
     1440 px; without it 3.13:1).
   - **Saved list's accessible name:** it holds its visible word (WCAG 2.5.3): «Λίστα επιλογών» in Greek, «List» in
     English (instead of «Shortlist»).

**Awaiting the owner:**
- A description for the wellness and radiators slide pictures; until then they are decorative.
- The Nostromo P5 upload: the file is `docs/design/proposals/frame/nostromo-p5.jpg`, to go into the
  fantini-nostromo record with its rights by a catalogue pull request, then `npm run media:manifest`,
  `npm run media:widths` and the owner's `upload-images.bat`, then `home.families.taps` in `navigation.json`.
- A meta description for the home: `settings.json`'s `seo.description` is still a placeholder and WordPress's Tagline
  is empty, so none is printed.
- `home.spaces` stays in `navigation.json`, unread by the home; the menu's route still lists spaces.

## D-131 · 2026-12-19 · The v2 frame: header, menu, footer and tokens from the merged design of #76

**Decided by the owner.** He merged the design of PR #76 (`docs/design/proposals/frame/`, commit 69dc020) into
`release/v2`; by `CLAUDE.md` ("Who decides", 3) a proposal merged for a locked family is his decision to change that
lock. His brief for v2: "I have chosen the design in PR #76 as the new foundation for our website", "Match the visual
design of #76, including Manrope, earthy paper, black contrast, centred wordmark, spacing, restrained motion and image
crops", and "In navigation, retain the detailed sliding menu with Category and Feel as its two browse paths. Within
categories support relevant collection, installation and aesthetic paths. Include Moodboards in both the main menu and
product browsing." Asked four questions on 19 December 2026 (23:35 Athens time), he answered:

1. Who decides which collections belong to each feel: "The collection itself when scrapped."
2. «Τι κάνουμε» and the «Ανά χώρο» spaces: "Drop" (for the home's pull request; the frame adds no link to them).
3. The design's own opening and family photographs: "yes" (for the home's pull request).
4. «Είδη Υγιεινής» or «Είδη υγιεινής», «Καμπίνες ντους» or «Καμπίνες»: "The first and the second", read as
   «Είδη Υγιεινής» and «Καμπίνες». The taxonomy's Greek label of `sanitary` becomes «Είδη Υγιεινής»; `enclosures`
   already reads «Καμπίνες». A label changes no address, redirect or test; the category pages, trails, titles and the
   menu print it from the taxonomy. `scraping/schemas/categories.json` (the collectors' own list) still writes
   «Είδη υγιεινής» and is not read by the site.

This replaces **D-119 in full for the frame's look** (its records, route, fingerprint and import rules stay) and the
frame parts of D-122 to D-124 where they conflict; D-124 point 1 (the home) is the home's pull request. D-116 (the
header search), D-121 (responsive pictures), D-122 to D-126 (saved list, groups and share, enquiries, finishes, 44 px
targets) are kept as they work.

**What is built** (the frame lock, version 9):

1. **Header.** Menu and Search on the left, the centred wordmark, Showrooms, the saved list with its count and the
   other language on the right; a solid paper header on every page, sticky, with the design's height. The transparent
   header over a full-viewport opener (`over`, solid after 45 px of scroll) is built and styled, but no page uses it
   yet: the current home's opener is half paper, so it gets the paper header (variant `home`) until the home's v2 body.
   Below 1000 px the words give way to icons with accessible names; below 365 px the language moves into the menu.
2. **Menu.** A modal `<dialog>` drawn in the first HTML (no longer fetched on first open; the route stays for the
   enquiry forms). Tabs Category and Feel (arrow keys move between them), every destination a plain link. Category:
   `frame.menu.featured` (new, **awaiting the owner**: tiles, sanitary, taps, kitchens, wellness, radiators, the six
   the design shows) where they hold something, each with its sub-category pages in a fold; «More categories» holds
   every other category, one that holds nothing leading to its enquiry (D-120's rule). Side: `frame.menu.side`
   (Moodboards, Brands, the saved list, Showrooms, Contact), the email, Home and the language. Moodboards links
   `/moodboards/` and `/en/moodboards/`, which answer Not found until the Moodboards page is built by its own stream.
3. **Feel, by the collection's own data.** A collection's feel is its look as collected from its maker (`sub`, the
   tiles' looks of D-095); no list of collections per feel exists anywhere. `frame.menu.feel` names only which looks
   the tab offers (marble, terracotta, wood, metal); the builder lists one while a published collection is filed under
   it, labels it with the taxonomy's short name and shows the card of its first published collection whose rights are
   cleared, and links its server-rendered page `/categories/tiles/<look>/`. Today: marble 13 collections, terracotta 4,
   wood 5, metal 4 (26 of 180); 57 tile collections have another look, 65 tile collections have no look, and the 32
   collections of the other categories have none. **Omitted:** soft neutrals and dark tones (no record states a tone)
   and cross-category metal or wood (tap and furniture finishes carry names only). The next data step would be a
   digest-side field, such as a tone or material word per colour and finish from the maker's vocabulary, with a
   listing filter that can be linked.
4. **Footer.** Both showrooms lead it: name, address with its map link, phones, email, hours in a disclosure and a
   visit's enquiry (`?type=showroom&showroom=<id>`), from `content/showrooms`; the theme's photograph, lazily. Then the
   ink bar: wordmark, the side links, navigation.json's footer columns (every category, the library pages, the
   showrooms as plain links), the company line and both languages. The current home's footer leaves the showrooms out,
   since its body draws them.
5. **Tokens.** Manrope 300 to 700 is the theme's only family (no other heading font was found to remove); paper,
   ink and their companions are the existing tokens; `--header-h` becomes the design's bar height
   (76 to 102 px; 68 px on phones), so sticky bars and anchors follow it. Motion: the menu slides in 0.32 s, the header
   colours 0.26 s; none under reduced motion.
6. **Data.** `navigation.json`'s `frame.menu` gains `tabs`, `featured`, `feel` and `side`; its schema allows a word
   as a message key or as `label` in both languages (the owner's words «Αισθητική / Feel», «Άλλες κατηγορίες / More
   categories», «Moodboards»); the page list gains `moodboards`; the `frame` integrity rule holds the new ids. The
   schema stays optional, so `schema/` and `schema/VERSION` do not change. The builder (engine 4) adds each showroom's
   email, map and hours, whether a category holds something, the featured list, the feels and the side links.

**Awaiting the owner:** the featured six; the feels offered; Showrooms in the header reading «Showrooms» in Greek
(the messages' `ds.showrooms`, not the design's «Εκθέσεις»); the count shown only once something is saved; the
footer's full link columns beside the design's short bar.

## D-130 · 2026-12-19 · The brand directory is built from its merged design, on the shared listing system

**Awaiting the owner.** The owner approved the v2 brief's assignments (“Site design: shared frame, navigation,
homepage, brand directory and profiles”) and merged the directory's design (#75). The build, on `build/brands`,
leaves the pack's `/brands` page for the family `brands` (`docs/design/pages/BRANDS.md`, draft lock
`docs/locks/brands.md`). The choices the design did not make, made by the build:

1. **A list of every category.** The directory belongs to no one category, so its mapping and its lock name
   `listing.category` `"all"`, page type `list`. `npm run locks:check` accepted only a category of the taxonomy; it now
   accepts `"all"` for a `list` and for nothing else (`scripts/lib/locks/listing.ts`, with a test). No other check
   changed.
2. **The maker's categories are derived** from its published collections and its published products of no
   collection, in the language. The pack's saved directory held hand-written ones (Inda under shower enclosures and
   bathroom furniture; Ceràmica Ferrés under sunbreaks); no record holds them, so they are not carried.
3. **The maker's picture is derived**: `brand.media.card` where cleared, else its first published collection's
   cleared hero, else card. The proposal's editorial photo choices are not in any record; the owner can hold one in
   the brand record's `media.card`. The design's per-photograph crops in CSS are not carried (a template names no
   record): the crop is the picture's own `position`.
4. **The opening picture** is the first entry of the page with a picture (alphabetical), not the proposal's Cielo.
5. **The three names without a record** (Quadro, Nicolazzi, Ceràmica Ferrés, `navigation.json → home.brands`) are
   plain text, without categories, in the alphabet while the list is one page, after it on the first page otherwise.
6. **A plain link to the next page** «Περισσότερα brands» / «More brands» under a list longer than 24; a selection
   over a longer list is answered by the listing route. Today 22 brands fit on one page.
7. **Title and description** keep the pack's title and its existing `site.brandsPage.deck` sentence.
8. **The category choices are in the first HTML** (at most 60; 13 today), as the design shows them and as the taps
   category prints its makers: the categories are the taxonomy's short, fixed list, not a growing one.

## D-127 · 2026-12-19 · Build catalogue listings in WordPress Playground

The owner reported a failed SensiTerre import and asked to “put the fix in a separate PR against main”.
The listing builder reads each batch by build, family, language, kind and record ID. This works when a database
reports either the first or the last ID of a bulk insert. Count distinct cards through a subquery on both SQLite
and MariaDB. Keep the last published listing if a card is missing or verification fails. The frame lock covers
the shared builder. Its new pin changes no page layout, content or URL.

## D-126 · 2026-12-19 · Keep the selected finish consistent across pictures, saves and enquiries

For PR #73 the owner asked to “retain all the changes from both PRs, run + lock and leave it ready for me to merge.”
Apply D-121 together with D-124 and D-125 in both languages. The owner retains the merge.

- When a tap finish changes, its photograph, responsive image choices, dimensions, description, link and saved selection must agree. Clearing the choice restores the original card. Only use cleared images. Enlarged and comparison views use the original file.
- A saved tile article keeps the article photograph and the colour swatch separately. The saved swatch is a URL string. A missing swatch leaves the sample list empty.
- Sanitary finishes identify the part they configure. Keep the responsive chip and the linked partial selection together. Search keeps responsive images for both types of results and saves only products.
- In the enquiry form, arrow keys move between request types. Space confirms the checked option even when the browser emits no click.
- The retirement dry run lists every proposed type and ID for comparison with the removed records. It makes no changes. The limit on actual retirements still applies.

## D-125 · 2026-12-19 · Save and enquire about products, browse collections

The owner marked six screenshots on PR #73 and asked to “remove the + from collections in general” and “keep inquiries for specific products”. He also asked to “remove gradone or such type of special pieces from tiles, make it a scraping rule as well”. His scope includes desktop. Apply these rules to both languages at every width, including search, later batches, older templates and new families. This updates D-124 and earlier family rules wherever they conflict.

- Keep both browsing tabs without numeric badges. Keep the saved list count, filters, pagination and useful colour and size information. Collection cards and headers lead to products. Only specific products, configurations and tile articles can enter a list or be attached as items.
- Remove the visible About chips from forms. Keep the chosen product details in the request, including the article code and finish when known. Attach a saved list and its room names only on an explicit list request. Keep general contact, appointments and requests for identified documents available.
- Show labelled facts in the collection introduction and keep the technical information in its own section. Remove the repeated selection line and advice beneath the tile table. Mark the chosen row, announce changes to assistive technology and keep both article actions.
- Skip steps, corner steps, skirting, edge profiles and comparable installation pieces when collecting and compiling tiles. Check the records before publishing and preserve raw supplier evidence. Keep field tiles, decors, mosaics and genuine small formats. Retire 194 products in 88 collections and redirect their 388 Greek and English paths to the matching collections.

For an existing WordPress import, run `wp afd import` and inspect `wp afd retire --dry-run --max=194`. Reconcile the proposed retirements against this change before running `wp afd retire --max=194`, then run `wp afd verify`. A fresh import has no old records to retire. The private browsing preview has sending disabled.

## D-124 · 2026-12-19 · A shorter path from browsing to a project enquiry

The owner approved the site-wide changes and removals. “Ok lets go ahead with all of these site wide, including the removals. Run + lock, create a PR and refresh the preview so i can browse the changes.” The build and locks go together for his review. The merge stays with him.

This amends the presentation and interaction rules in D-115, D-119, D-120, D-122 and D-123 and the corresponding family locks. Keep the approved publishing rules, existing catalogue records, stable links and list identities.

- Remove the moving brand strip, repeated descriptions and calls to action, and controls that offer no meaningful choice. Keep every brand accessible from the directory. Use an editorial introduction for a category with little to show. Keep the signature plus for saving. Use chevrons for disclosure and grid icons for card sizes.
- Let a visitor move between collection photography and individual products using the existing tabs. Remember the choice in the tab session. Make filter selections linkable with the language and browser history intact. Only use documented pictures.
- Keep the selected variant, reference, dimensions and constraints in view where known. Put secondary specifications in accessible disclosures. Carry choices into the page, the saved item and the enquiry. Preserve incomplete choices as incomplete.
- Support room or project groups in the local list. A share link contains a read-only snapshot with numbered groups. The group names are included with a direct enquiry when the visitor chooses to send them. Keep one editable request summary on a preselected form.

See `docs/design/pages/FRAME.md` and the affected page specifications for details. Run the normal `wp afd import` and `wp afd verify` when deploying this build to WordPress to regenerate the affected listing indexes. The private preview is a separate snapshot with sending disabled.

## D-123 · 2026-12-19 · Catalogue visibility and saved selections

The owner asked for the visibility changes across the site. “Ok lets go ahead with all of these site wide. Run + lock, create a PR and refresh the preview so i can browse the changes.” The build and locks go together for his review. The merge stays with him.

This amends the presentation and interaction rules in D-115, D-119, D-120 and D-122 and the corresponding family locks. Keep the existing records, publishing rules, page budgets, stable links and list identities.

- Lead cards with a readable name or product type in the visitor’s language. Keep the maker, reference and facts distinct. Use the same heading scale and action hierarchy across catalogue families. Use the bilingual showroom invitation from site settings on all category pages.
- Make the most useful filters directly accessible. Show the applied count and removable choices. On phones bring the controls back when the visitor scrolls up. Index tap type, finish and mounting from documented options. Keep compatible tile combinations together while grouping equivalent centimetre sizes.
- On a paired sanitary product show both selected finishes on the phone and take the visitor to the corresponding control. For tile options missing a sample, prefer the documented article photo and otherwise show the text choice.
- Keep the signature plus for saving. Confirm a saved item with a check, the list count and a way into the list. Link the saved choice back to the exact configuration.

The shared rules live in `docs/design/pages/FRAME.md`. The frame and the tile and tap category mappings have new versions. Run the normal `wp afd import` and `wp afd verify` on the WordPress host when deploying this build. No new content fields are required. The private preview is a separate snapshot.

## D-122 · 2026-12-18 · Phone actions, saved selections and catalogue controls

The owner asked for a site-wide phone pass on transitions, selections and the visibility and reach of the main
actions. He authorised the build and the pins in one review branch, in his words, “Yes, implement, test and update
the locks in a build PR”. The merge stays with him. The choices below are the build's, **awaiting the owner**.

This amends the phone layout and interaction rules of D-119 and D-120, the picks of D-118 and the catalogue
families pinned by D-115. The earlier rules still govern the records, order of content, publishing and budgets.

- Keep the catalogue's saved list as the way to gather choices for a showroom. Use the existing save and request
  controls together at the foot of the product on phones. Show the selected finishes or code there. Keep the
  actions inside the product or the selected tile range, clear of the form and unrelated items. See
  `docs/design/pages/FRAME.md` for the precise limits and the no-script and wide layouts.
- Save the exact model or configuration immediately, even before interface text arrives. Keep the choice on
  reload even when a photograph is absent. Carry the saved choices into Contact without submitting the request.
- Make the phone header, list, search and menu easier to tap and quicker to open. Respect reduced motion.
  Discard superseded search and filter results. Keep position in long filters and move focus to added results.
  A failed page fetch can be retried explicitly.
- Pin the shared script with the frame. Record each family's use of the shared controls in its own lock.
  No checkout, new service, new data fields or deployment is part of this decision.

## D-121 · 2026-12-18 · Responsive pictures: several widths of every picture, srcset and sizes on every family's pictures

**Decided by the owner.** His brief for the round of 18 December 2026: "Three pieces, chosen from the audit of 17
December 2026: 1. The frame (header, menu, footer) drawn from the records, not the pack. 2. The home page drawn from the
records, not the pack. 3. Responsive pictures: several widths per picture, srcset and sizes. The look stays exactly as
it is today. No designer step: I want these pages kept as they stand (docs/page-workflow.md, step 1, last paragraph)."
On locked families: "This touches locked families: I approve pinning those locks again under a new decision." Asked
whether the picture widths stay on the Vercel store for now, built so the later move is one folder copy and one
setting, he answered at 19:32 Athens time: "A)yes". This entry is the third piece, on the branch
`responsive-pictures`. The design below was settled by the coordinating session; each point is **awaiting the
owner**.

1. **The widths.** 320, 640, 960 and 1280 px wide, the ladder proposed, kept after measuring what the families draw: from
   a 36 px thumbnail to a 975 px gallery photograph at 1440 px, and up to 1,180 device pixels on a 390 px phone at
   density 3; a 160 px width would have served only the smallest swatches, which 320 serves at any density up to 4.
   A width is made where it is at most 0.8 times the picture's width (at least a fifth narrower, at most 64% of its
   pixels), never enlarged, in the picture's own format and proportions (the height rounded), WebP at quality 80, JPEG
   at 82 (mozjpeg). The picture itself stays the largest candidate. A width that would not come out smaller in bytes
   than its picture is made again at 70, 60 and 50, and is otherwise the picture's own bytes (48 files of the list).
2. **Where a page does not know a picture's width.** A swatch is named in the records by its path alone (`colours[].swatch`,
   `finishes[].swatch` and the like), and the page may not look its size up. So the two smallest widths, 320 and 640, exist for every picture: where
   one is not a fifth smaller, it is the picture's own bytes under that name (1,555 files, about 60 MB). Such a picture's
   `srcset` names those two and the picture itself, described as 1,600 px wide (`unknownWidth`), the store's largest
   for nearly all; a page whose slot needs more than 640 device pixels then takes the picture itself, as today.
3. **One rule, read by both sides.** `web/wp-content/themes/afoideli/inc/pictures.json` holds the widths, the 0.8, the
   two widths every picture has, the name and the qualities. The theme reads it in `inc/pictures.php` (no WordPress, no
   lookup at a request: a candidate's address comes from the picture's address and width); `npm run media:widths`
   reads it in `scripts/lib/media/widths.ts`. `tests/scripts/media/widths.test.ts` runs the theme's PHP over all 4,945
   pictures of the list and holds the widths it names to those the script makes; `tests/php/pictures.test.php` holds
   the theme's side on small cases. No record, schema or catalogue file changed; the list
   (`generated/media-manifest.json`) keeps its meaning and was not written.
4. **The names and the folder.** A width sits beside its picture in the store, `.w<width>` before the extension:
   `media/x/y.webp` has `media/x/y.w640.webp`. On the computer that makes them they are kept apart, in
   `public/media-widths/` (git-ignored), so that `public/media`, `npm run media:manifest` and `npm run content:check`
   are unchanged. The move to the site's server is one folder `media/` holding both, and the one setting `mediaBase`.
5. **The command and the upload.** `npm run media:widths` makes the widths this disk lacks (idempotent; `--dry-run`),
   and `--check-store` asks the store for each width at its public address and fails, listing what it lacks.
   `npm run media:upload` sends the widths with the pictures where `public/media-widths` exists, each hashed from the
   disk (a width is made on the computer that uploads it, so no list can know its bytes) and read back like a picture;
   where the folder lacks a width it refuses, naming it. The upload's dry run, journal, read back, plan question and
   "never deletes" are unchanged. `upload-images.bat` makes the widths first and checks the store after the upload.
   Made on the build machine: **13,694 files, 514.4 MB** (12,139 resized, 1,555 the picture's own bytes), in about
   19 minutes on two shared cores; a second run made none.
6. **The pages.** The base gains `afoideli_family_srcset()`, `afoideli_family_srcset_attrs()` and
   `afoideli_family_srcset_data()`; every picture of the store that the nine families print carries `srcset` and the
   `sizes` of its slot, measured in Chrome from 320 to 1920 px and written in each family's file
   (`afoideli_tc_sizes()` and the like) and its lock's part 4. The first picture keeps `fetchpriority="high"` and its
   `sizes` alone; a lazy one has `sizes="auto, …"`, so a browser that knows its laid-out width uses that (the tiles
   category's cards made larger by the visitor's choice of columns). `src`, `width`, `height`, `alt`, classes, crops and
   positions are unchanged. A preload of a first picture gains `imagesrcset` and `imagesizes` (`afoideli_family_head()`;
   `inc/head.php` passes the two attributes to WordPress, in the very lines the home's branch writes for the same
   reason, D-120, so that the two merge cleanly). A script that shows another picture in a slot takes its
   candidates from the data attribute the server printed (`data-picture-srcset`, `data-photo-srcset`,
   `data-general-srcset`, the fifth member of a sanitary card's `data-photos`) and the slot's `data-sizes`; an enlarged
   view (a viewer, a zoom, a «Try finishes» layer) shows the picture itself, as before. The search's results page
   (`inc/search.php`) prints its cards' pictures the same way.
7. **The test site's store.** `afoideli_family_media()` reads the base through the new filter
   `afoideli_family_media_base` (the pack's `mediaBase` when nothing sets it, which is the site). Only a test site sets
   it, with a must-use plugin of its own, to a local copy of the store. The pack's own pages are unchanged.
8. **The ten one-line aliases `afoideli_tc_*`** at the end of `inc/family.php` are removed: no file of the repository or
   of a branch on GitHub calls them.
9. **Not covered:** the pages the pack still draws (the frame, the home, the brands, contact, the showrooms, the
   categories not built); the header's search suggestions, drawn by `search.js`; the swatches the
   tiles and sanitary categories' scripts draw from the listing route's choices (the filters' samples, the sanitary
   Finish heading after a selection): the route's choices carry paths only, and the script makes no address; the tap
   product's comparison swatches, drawn by its script. Each shows the picture itself, as before.
10. **The merge waits for the upload.** A page that asks for a width the store lacks shows no picture there. The owner
    runs the steps of `docs/runbook.md`, "The pictures' widths", and `npm run media:widths -- --check-store` passes
    before the pull request is merged.

**Measured** on a local WordPress with all 1,247 records and a local copy of the store (lab numbers, not a host, not
the store's own timing), in the pull request: the page corpus, 7,140 answers in both languages, identical to `main`'s
once `srcset`, `sizes`, the candidates' data attributes and the preloads' two attributes are taken out (6 WordPress
archive pages of unstable order compared by status, as the corpus does); 87,985 `<img>`, 188 without `width` and
`height`, each a store picture whose record gives no pixel size (44 product cards), as on `main`; 14,129 candidate
addresses, each on the local store and none larger than its picture. The Lighthouse phone profile's largest paint and
the pictures transferred are in the pull request.

Every lock is pinned again on this entry: `tile-collection` (which also pins the base, now with `inc/pictures.php` and
`inc/pictures.json`), `product-sheet`, `tap-category`, `tap-collection`, `tap-product`, `tile-category`,
`sanitary-category`, `sanitary-collection` and `sanitary-product`; and `search`, whose results page's cards get their
widths too, after its own pull request (#67, D-118) was merged into this branch: its store pictures' address now comes
from `afoideli_family_media_base()`, the same address on the site.

## D-120 · 2026-12-18 · The home page drawn from the records: `/` and `/en/` leave the pack

**Decided by the owner**, 18 December 2026. His brief: "Three pieces, chosen from the audit of 17 December 2026: 1.
The frame (header, menu, footer) drawn from the records, not the pack. 2. The home page drawn from the records, not the
pack. 3. Responsive pictures: several widths per picture, srcset and sizes. The look stays exactly as it is today. No
designer step: I want these pages kept as they stand (docs/page-workflow.md, step 1, last paragraph)." On locked
families: "This touches locked families: I approve pinning those locks again under a new decision." Asked (c) about
the proposed threads and the menu's order, columns and spaces written into `content/site/navigation.json`, he answered
at 19:32 Athens time: "c) whatever you think is best". This entry is the second piece, on the branch
`home-from-records`, built on D-118 and D-119 (it contains their branches). The choices below are the session's under
that delegation, each **awaiting the owner**.

1. **The rules in `navigation.json`.** `content/site/navigation.json` gains `home`: the opener's five worlds (a
   category, with the theme's photograph and the key of its description, or with neither to show the category's own
   picture), the owner's seventeen brands in his order, the four spaces with their categories, and the picture of a
   category that holds nothing (the enclosures', with its size, description and crop). They are the Node site's code,
   carried as it was (`components/templates/home/HomePage.tsx` WORLDS, `components/pages/brands.ts` NAMES,
   `spaces.ts` SPACES, `categories.ts` WEB_PHOTOS). The only text it holds is three brand names no record has
   (Quadro, Nicolazzi, Ceràmica Ferrés, beside the fourteen that also have records) and the enclosures picture's
   description in both languages, each verbatim from the pack's home; every other word is a key of the theme's
   messages. Its schema is `HomeNavigationSchema` (`lib/content/schemas/site.ts`, optional; `schema/` does not change);
   `npm run content:check` holds the categories it names (rule `home`, `lib/content/integrity/home.ts`);
   `tests/content/home-navigation.test.ts` holds its pictures to `public/` and its words to the messages. Only the
   enclosures picture is carried of WEB_PHOTOS: it is the one the pack's home showed (the other five categories now
   hold records).
2. **Prepared at import, with the frame's.** The plugin's frame builder (`inc/frame-build.php`, engine 2, plugin
   0.9.0 unchanged) prepares the home's part of the option `afd_frame` in both languages, by the frame's fingerprint
   rule, the brand records added to it, so `wp afd verify` and `wp afd frame status` fail while it is stale. A request
   reads that option and never a record. The rules that stay code, from the Node site: a category holds something
   when a collection or product of it is published in the language; those that hold something come first in the
   frame's order, the rest after, each leading to `/contact?type=info&category=<id>#enquiry` (`categoryEntries`); a
   category's line is the brands of its published collections and of its published products of no collection, in the
   line of brands' order (`categoryBrandLine`); its picture is the card of the collection `frame.menu.pictures` names
   (the pilots the pack's home showed, as the menu shows them), else its first published collection's card in the
   listings' order (`order`, Greek name with case and accents set aside, id) whose rights are cleared, else its first
   product's (`getCategoryPhotograph`); a space's picture is the first of its categories' own pictures by that rule
   **without** the menu's choice, and its line its first three categories (`spaceTiles`): this is how the pack's
   home of 11 December has them (Μπάνιο shows APP, not Itaca); the line of brands is the owner's then every other
   brand record in the listings' order, linked where the brand has a record, its logo drawn where the theme holds
   `assets/img/brands/<id>.svg|png|webp` and the record does not say `logo.onInk: false` (`linkedBrands`,
   `inkLogos`); the counts are the published showrooms, the categories and the brands shown.
3. **Drawn by the theme.** `inc/home.php` and `views/home.php` print the home in the pack's markup and its address
   tokens, as a page record of the pack's shape that `views/pack-page.php` prints as before, with the frame's light
   header. `afoideli_pack_page()` answers the key `/` with it and `afoideli_pack_has()` holds `/` for every language
   the site speaks: the pack's `/` record is no longer read; the pack's files are not edited. Its head keeps the
   pack's: the company's name as the title, the canonical and three language links, no description of its own, so the
   plugin's `inc/business.php` prints the description, Open Graph and the business's JSON-LD once (D-117).
4. **Nothing looks different; what differs on purpose.** The home's HTML is the pack's byte for byte after whitespace
   in both languages, and its islands key for key, but for the opener's photographs: the four theme photographs are
   made in 640, 960, 1280 and 1600 pixels besides the original, same crop (`scripts/theme-pictures.mjs`, which also
   writes `assets/pictures.json`, their sizes, and copies them into `public/`, held identical, D-117), and printed
   with `srcset`, `sizes="100vw"`, `width` and `height`, the first with `fetchpriority="high"`, the rest lazy as
   before. The head preloads that first photograph by `imagesrcset`/`imagesizes` (`inc/head.php` passes them on) and
   no longer the eight to ten brand logos, which lie far below the first screen; the Greek white logo stays
   preloaded. The catalogue's pictures keep one file each until D-121.
5. **The frame's lock**, `docs/locks/frame.md`, gains the home: its files (`views/home.php`, `inc/home.php`,
   `assets/css/home.css`, `assets/js/home.js`), its sections, what it collects and how it loads, its tests
   (`tests/wp/suites/home.mjs`); it is pinned again (version 2). Its specification is `docs/design/pages/HOME.md`.

**Awaiting the owner:** the rules of point 1 as written; the space pictures by the Node site's rule rather than the
menu's pilots (point 2), which keeps the pack's look; the three names and the one description carried verbatim into
`navigation.json` (point 1). For his notice, unchanged here: `assets/js/home.js` holds its own Greek and English
sentences for «Υπηρεσίες» and the showrooms' block, which it draws over the two sections the server sends (not in any
record or message); `core.js` keeps an unused word for a search pick of kind "showroom" (D-118, point 5), and the menu
panel's two group titles are written in `core.js` (D-119). `npm run preview` still shows the pack's home record: it
does not build the home from the records.

## D-119 · 2026-12-18 · The frame drawn from the records: header, menu and footer leave the pack

**Decided by the owner**, 18 December 2026. His brief: "Three pieces, chosen from the audit of 17 December 2026: 1.
The frame (header, menu, footer) drawn from the records, not the pack. 2. The home page drawn from the records, not the
pack. 3. Responsive pictures: several widths per picture, srcset and sizes. The look stays exactly as it is today. No
designer step: I want these pages kept as they stand (docs/page-workflow.md, step 1, last paragraph)." On locked
families: "This touches locked families: I approve pinning those locks again under a new decision." Asked (c) about
the proposed threads and the menu's order, columns and spaces written into `content/site/navigation.json`, he answered
at 19:32 Athens time: "c) whatever you think is best". This entry is the first piece, on the branch
`frame-from-records`. The choices below are the session's under that delegation, each **awaiting the owner**.

1. **The rules in `navigation.json`.** `content/site/navigation.json` gains `frame`: the categories' order, the
   categories whose sub-categories have pages, the menu's four columns, the collection whose card picture the menu
   shows for each category, the library's links, the four spaces, the menu's showrooms and enquiry, and the footer's
   four columns. They are the Node site's rules (`components/pages/nav.ts` NAV_ORDER, PANEL_COLUMNS,
   SUB_PAGE_CATEGORIES; `spaces.ts`; `shell-data.ts`), and the pictures the pack's design build chose
   (`docs/design/PILOTS.md`), carried as they were. It names ids, page names and the keys of interface words only: a
   category's label comes from the taxonomy, a showroom's from its record, every other word from the theme's
   messages. Its schema is `FrameNavigationSchema` (`lib/content/schemas/site.ts`, optional, so the record schemas and
   `schema/VERSION` do not change); `npm run content:check` holds every id it names (rule `frame`,
   `lib/content/integrity/frame.ts`). The old `header` and `footer` lists stay as they were: the pipeline's views
   still read them.
2. **Prepared at import.** The plugin (0.9.0) prepares the frame's data in both languages into the option `afd_frame`
   (`inc/frame-build.php`, CLI only), after the listings and the search, on `wp afd import`, `wp afd retire` and `wp afd
   frame build`, by the search state's rule: built only when its fingerprint changes (the records' hashes and where
   each is published, the category terms, the hash of `content/site/`, the builder's revision). `wp afd verify` and `wp
   afd frame status` fail while it is missing or out of date. A request reads that option and never a record. A
   sub-category is listed in the menu when a published collection or product is filed under it (the Node site's
   `subShown`); how a link is built (the addresses, a phone's `tel:+30…`, the consent line without its `{privacy}`
   while there is no Privacy page) stays code, as it was in `nav.ts`, `contact-links.ts` and `enquiry-consent.ts`.
3. **Drawn by the theme.** `views/frame-header.php` and `views/frame-footer.php`, with `inc/frame.php`, print the
   header (paper; light over the opener on the home, as the Node site's FrameNav chose by the home's path), the footer,
   the drawer and the toast in the pack's markup and with its address tokens, so every page prints them as it printed
   the pack's: `afoideli_pack_page()` gives every pack page this frame in place of its fragments and answers the key
   `/__frame` with it, so the nine families (which call `afoideli_pack_page( $lang, '/__frame' )` in `inc/family.php`,
   unchanged) and WordPress's own pages (`header.php`, `footer.php`) get it too. The pack's `/__frame` record and its
   fragments are no longer read; the pack's files stay as they are.
4. **The menu's data from a route, on demand.** `core.js` asks `GET /wp-json/afd/v1/frame?lang=…&v=<version>` (public,
   `Cache-Control: public, max-age=300, s-maxage=3600`) when the menu is first opened or an enquiry form first needs
   the contacts, as it fetched `data/shell-<lang>.json` before: no request on first paint, and the first HTML does not
   carry the menu (D-103: what is not on the first screen is fetched when asked). The answer keeps the shell's shape for
   what is read (`FrameNav.menu`, `EnquirySiteProvider.value`), so `enquiry-form.js` is unchanged. The config's
   `contacts`, `inc/render.php` and `inc/enquiry/nojs.php` read the same prepared data. `data/shell-el.json` and
   `shell-en.json` leave `data/`, and their two entries leave `manifest.json`'s `files`, nothing else of it changing
   (D-116, point 5). `npm run preview` builds the same data from `content/` by the same rules and serves it at
   `/frame/<lang>.json`, for the pack's pages it shows.
5. **Nothing looks different.** The frame's HTML of 16 pages (a pack page, WordPress's own page, a family's page, the
   home, the Not found page and others, each in both languages) is the pack's byte for byte after whitespace. The
   menu's data differs from the pack's only where the records moved on since the export of 11 December: eleven tile
   looks and three sanitary sub-categories listed instead of one and two, sanitary's «Λεκάνες – Μπιντέ» now «Λεκάνες»
   and «Μπιντέ» (D-100); the unread keys of the shell (`homeHref`, `listId`, `search`, and the empty `FooterLanguages`,
   `SavedCount`, `Toast`, `Shortlist`) are not repeated.
6. **The frame's lock**, `docs/locks/frame.md`, written and pinned on this entry. The home belongs to it (README: "The
   frame is the header, the menu, the footer, the home and the contact page") and joins it when it leaves the pack
   (D-120). The contact page stays a page of the pack, outside it.

**Awaiting the owner:** the rules of point 1 as written; the panel's two groups («Επιφάνειες & εξοπλισμός», «Μπάνιο &
θέρμανση»), which `core.js` still draws from its own two lists, untouched (moving them into `navigation.json` is his to
ask); the route rather than printing the menu in every page (point 4).

## D-118 · 2026-12-18 · The search finds no showroom; the rest approved as built, and its lock pinned

**Decided by the owner**, on the round of 18 December 2026. His brief for the round: "Three pieces, chosen from the
audit of 17 December 2026: 1. The frame (header, menu, footer) drawn from the records, not the pack. 2. The home page
drawn from the records, not the pack. 3. Responsive pictures: several widths per picture, srcset and sizes. The look
stays exactly as it is today. No designer step: I want these pages kept as they stand (docs/page-workflow.md, step 1,
last paragraph)." On locked families: "This touches locked families: I approve pinning those locks again under a new
decision." Asked (b1) whether showrooms stay in the search results, (b2) whether a collection card's second count is
left out or the earlier rule ported, (b3) paging at 24, he answered at 19:32 Athens time: "A)yes, b1) no, b2) leave out,
b3) i agree, keep 24,  c) whatever you think is best". These answer the three points D-116 (point 6) left open, after
he merged its build, pull request #63, on 18 December 2026 at 19:12 Athens time.

1. **No showroom is found.** The search table holds the brands, collections and products the import publishes, and
   no showroom: none in the header's and the menu's picks, none on the results page, no showroom group. The plugin's
   kinds (`inc/search/entries.php`, `AFOIDELI_SEARCH_KINDS`) lose `showroom`, and the route's `totals` with it; the
   theme's results page (`inc/search.php`) loses the showroom group, its card and its «Περισσότερα showrooms»;
   `assets/js/search.js` accepts the three kinds. A `?kind=showroom` address is read as no kind, as any unknown kind
   was. The engine's revision rises to 2, so the next `wp afd import` (or `wp afd search build`) builds the table again;
   until then the search counts as not built (the pack's `/search`, the route 503). `wp afd verify` fails when the
   table holds a kind the search does not find, and no longer asks for a published showroom.
2. **A collection's card counts its products only**, «N προϊόντα», as built: the second count is left out.
3. **A group is paged at 24**, as built.
4. **The search is approved as built with that one change**, and its lock (`docs/locks/search.md`) is pinned on this
   entry, version 1. Every other answer is unchanged: 3,240 answers of the route and 680 results pages for 324
   queries in both languages were captured on a test site holding the catalogue before the change and again after;
   with the showrooms' entries, counts and group taken out of the first capture, the two are byte for byte the same
   (but the build number and the assets' versions).
5. **Not changed here:** `assets/js/core.js` keeps its word for the kind `showroom` under a pick (`kindWord`). It
   belongs to the frame, which another thread of this round changes; the branch is never reached now that the route
   gives no showroom.

## D-117 · 2026-12-17 · Safe fixes from the audit: the business's structured data, the sitemap, no user names, two font preloads, leftovers

**Decided by the owner**, after an audit of the repository and the site. He asked on 17 December 2026 at 23:30 Athens
time: "Can you spawn a swarm of opus subagents to correct and improve everything?", chose three workstreams ("Safe
fixes", "Shared family base", "Frame, home and search") with one pull request each, and answered "Yes, re-pin as
needed" about locked files. This entry is the first workstream, "Safe fixes", on the branch `audit/safe-fixes`. It
touches no pinned file. The session's choices below are **awaiting the owner**: each is his to change.

1. **The business as JSON-LD.** The plugin (`inc/business.php`, 0.7.1) prints one `@graph` on the home, contact, the
   showrooms page and each showroom's page, in both languages: an `Organization` (the Site Title of Settings, General,
   and the language's home address) and a `LocalBusiness` for each showroom, linked to it by `parentOrganization`.
   Every value comes from the showroom records or from WordPress; a `[PLACEHOLDER]` text is left out; no price, offer
   or rating. Each page states only what it shows, by a profile per page: the home a showroom's name and address; contact
   also its phones and email; the showrooms page and a showroom's page also the opening hours (read from the record's
   English day names and times; a closed day left out) and the map link. The WordPress test checks every value against
   the page's text (`tests/wp/suites/site-head.mjs`). Not stated, because no record holds it: the country, the
   coordinates (`geo` is null), a picture, the logo, the founding year, the VAT or GEMI number, social profiles. The
   site's settings (`content/site/settings.json`: `company.name` in both languages, `email`, `web`, `since`, `vat`,
   `gemi`, `footer.social`, `seo.description`, `seo.image`) can add theirs through the filter
   `afoideli_business_graph` once they are imported (workstream "Frame, home and search", D-116, stores them in the
   option `afd_site`); nothing here reads that option yet.
2. **A description and Open Graph tags where the pack's pages have none** (the home, contact, the showrooms, the brand
   pages, the brands index, the categories not built): the plugin prints Open Graph's type, title, address and
   description, and a description only from a text that exists: the Tagline on the home, a showroom's `intro` (all
   placeholders today), or the filter `afoideli_page_description`. No copy was written. A page of a built family
   keeps its own head unchanged.
3. **The sitemap**, WordPress's own: no users' sitemap; of the taxonomies only `afd_brand` and `afd_category`, and
   WordPress's `category` and `post_tag` only once a post carries one. The full sitemap and `llms.txt` remain Phase 4.
4. **No user's name to a visitor who is not signed in**: `/wp/v2/users` answers 401, an author archive (`?author=N`,
   `/moodboard/author/<name>/`) is Not found with no redirect, and WordPress's oEmbed answer names no author.
   Signed-in users keep all of it: signed in, the editor's screen loads and its users request (with its nonce)
   answers 200; a post was not edited in a browser.
5. **Two font preloads, not five**: Manrope 400 and 600, the weights the first screen reads on every page measured at
   390 and 1440 px (home, a category, a collection, a product, contact, a showroom). 300, 500 and 700 load when a page
   asks for them. About 91 KB (93,016 bytes) less preloaded on every page. Only `afoideli_preloads()` in
   `inc/head.php` changed.
6. **Leftovers.** `woocommerce.php` and the theme's WooCommerce support are removed: the site has no shop. Seven test
   fixtures that nothing imports (left from the Next.js build) are removed, and `npx tsc --noEmit` is clean. `public/`
   and the theme's `assets/img/` keep the same 34 pictures, on purpose: the content check reads the first, WordPress
   serves the second; a test now holds them identical. `README.md` points to `docs/STATE.md` for the status.

## D-116 · 2026-12-18 · The site search answers from the records, on the server

**Decided by the owner**, on the audit of 17 December 2026, which found that the search read a static document of 154
entries exported from the Node site on 11 December (`data/search-<lang>.json`) while the catalogue holds 1,247 records,
so that no record added since could be found. He asked: "Can you spawn a swarm of opus subagents to correct and improve
everything?" (17 December 2026, 23:30 Athens), chose the workstream "Frame, home and search", one pull request for it,
and "keeping today's look". The search has no proposal: "A page the owner wants kept as it stands needs no designer"
(`docs/page-workflow.md`, step 1). Its specification is `docs/design/pages/SEARCH.md`, its draft lock
`docs/locks/search.md`.

1. **A table the import prepares.** `wp afd import` (and `wp afd retire`) builds `{prefix}afd_search` after the listing
   tables, by their rule: one row per record and language it publishes, with its kind, its place in the results'
   order (brands, collections, products, showrooms, each by `order`, name, id), its name, its line, its address, its
   text as the search compares it and the few values its result card prints; built only when its fingerprint changes,
   written beside the build in use, checked, published by one write of the option `afd_search_state`. It is not a
   source: `wp afd search build --force` makes it again. `wp afd search status` says where it stands; `wp afd verify`
   fails when it is out of date or misses a published collection, product or showroom.
2. **The Node site's matcher, in PHP.** The rules of `lib/search/` (accents and case folded, «ς» as «σ», Greek and
   English stems, codes by their look-alike letters, the keyboard's other layout, the owner's synonyms) are written
   again in the plugin's `inc/search/text.php`. The database compares each word's reading with every row's text: a
   scan of the prepared table, as `docs/rules/performance.md` allows for "the tables the import prepares", and three
   queries per answer whatever the number of words. Held to the Node site's answers on the old document: 1,084 queries
   in both languages, no difference.
3. **What an entry holds.** As the Node site's document did (`lib/content/resolve/indexes.ts`, `lib/search/words.ts`):
   a product is also found by its collection's name, its summary, its category's and sub-categories' names and the
   names of its documented own finishes; a collection by its summary and its category's names. Extended to the two
   showrooms (point 6).
4. **One road for the site's files.** `content/site/navigation.json`, `settings.json` and `synonyms.json` are read by
   `wp afd import` (the import type `site`) into the option `afd_site`, with their hash; `wp afd verify` fails when
   WordPress does not hold them as they stand. The search reads the synonyms from there; the frame will read the other
   two.
5. **The route and the page.** `GET /wp-json/afd/v1/search` answers the header's and the menu's fields: the first eight
   and the count, public, bounded (48 at most), with the build as `v`. The results page `/search/?q=…` prints its
   results in the first HTML with plain links, in the markup `search-page.js` drew: it works with script off. A group
   prints 24 results (the budgets' `search` batch), its first eight and the rest behind «Εμφάνιση όλων (n)», then a
   plain link to its next page `?q=…&kind=…&pg=n`. A page with a query is `noindex`. The hand-written
   `assets/js/search.js` replaces the generated `gen/search.js`; `search-page.js` is no longer needed; both are
   deleted, and `scripts.json` no longer names them. The four static files leave `data/`: the pack's health check reads
   only the sizes of the files `manifest.json` lists under `files`, so their four entries were taken out of that list
   and nothing else of the manifest changed (its record of the export's source files, `catalogue.sourceFiles`, is kept
   as it was).
6. **Awaiting the owner** (`docs/design/pages/SEARCH.md`, "Not decided"): the showrooms are found, under the word
   «Showroom»; a collection's card counts its products only (the pack's second count, whose word the Node site chose
   by category, is left out rather than guessed); a group longer than 24 is paged.

## D-115 · 2026-12-18 · The families share one base; every page's HTML unchanged

**Decided by the owner**, after the audit of 17 December 2026 found that the nine families built from the records each
carried their own copy of the same plumbing: "Can you spawn a swarm of opus subagents to correct and improve
everything?" (17 December 2026, 23:30 Athens), choosing the workstream "Shared family base"; asked whether the agents
may change locked files and pin those locks again under a new entry, he answered "Yes, re-pin as needed".

1. **One base.** `web/wp-content/themes/afoideli/inc/family.php` holds what every family repeated: joining the
   router's filter `afoideli_family_route` (with the Not found of a page past a sequence's end), the sheet and the
   script of a family's own pages, the selection kept in the other language's link, the family's cards in the answers
   of `GET /wp-json/afd/v1/listing/<family>` (`afoideli_family_register()`); finding a record's page by its slug; the
   page record of the pack's shape and a view printed to a string; the head tags (alternates, Open Graph, preloads,
   `noindex`); the trail and the structured data's trail and lists; the readers of a record's values, which were the
   tile collection's (`afoideli_tc_text()` and the rest, now `afoideli_family_text()`; the earlier names stay as one
   line each for code written before); the request band's island; the selection an address asks for; a listing's
   sequences and counts. A family's own file keeps its model, its words, its title and description, its structured
   data's main entity and its request band's answers. Views, sheets and scripts stay each family's own: the design of
   each category is the owner's (D-019), and nothing of it was merged.
2. **The base is pinned by the tile collection's lock.** A file belongs to one lock (`docs/locks/README.md`, check 5)
   and the base reads records (check 6), so it is a layout file of the first family, `tile-collection`. A change to it
   changes every family's pages; it is proved on all of them before that lock is pinned again.
3. **No page changed.** The HTML every page sends, in Greek and in English, and every answer of the listing route are
   byte for byte what they were. Proved on a test site holding all 1,247 records: a corpus of 6,784 answers was
   captured before any change and fetched again after each family's conversion, with no byte different (an asset's
   version would have been normalised; none changed). It holds every category and sub-category page of tiles, taps and
   sanitary with their later pages, the queries their addresses accept and pages past their ends; every one of the 158
   collections and 461 products of those categories; the 2,014 query addresses those pages link to; and 1,288 answers
   of the listing route, with filters, searches, batches and groups; each in Greek and English. What the request band
   names for every one of those addresses (7,134 names) was compared too. `tests/wp/corpus.mjs` does the same for the
   next change of the base. The production stage's branches (`noindex`, a placeholder left out) were not reached: the
   test site runs at the review stage; they were moved unchanged.
4. **A new family is written on the base** (`docs/architecture.md`, "How a family is built"): it registers itself,
   builds its page with `afoideli_family_page()` and its head with `afoideli_family_head()`, and adds only what is its
   own.
5. **The older locks declare their `page`.** The tile collection, the tile product sheet, the tap collection and the
   tap product were locked before D-103, and a lock pinned on a later entry must declare how its page loads. Each now
   declares its page as it was built and as measured on this day, in its data file and its part 4; bounding what they
   read remains their follow-up (`docs/rules/performance.md`, "Older pages to follow up"). No budget was changed.

Every lock is pinned again on this entry, its files changed: `tile-collection` (which now also pins the base),
`product-sheet`, `tap-category`, `tap-collection`, `tap-product`, `tile-category`, `sanitary-category`,
`sanitary-collection` and `sanitary-product`. A lock pinned more than once on it was pinned at each step of the work,
each step proved on the corpus.

## D-114 · 2026-12-18 · Claude's rules are enforced, not only written; the state a session reads stays short

**Decided by the owner.** He shared Anthropic's article "Rethinking Claude Code best practices" (16 December 2026)
and asked for best practices for this project; to the proposal he answered "Yes do so. Have in mind the best
practices for the ultimate vision we try to achieve". The vision: one person runs a catalogue that keeps growing,
designers and a builder working in parallel, each page family locked, every change a pull request he merges.

1. **What must not happen once is held by the tools.** `.claude/settings.json` denies what cannot be taken back or
   would bypass the owner: reading secret files, destroying uncommitted work, force-pushing or pushing to `main`,
   merging a pull request, dropping a database, and editing by hand the proposals, the generated files, a lock's
   pins, the Claude setup and the workflows. A deny rule is checked before auto mode's reviewer, so no answer in a
   session lifts it; the owner changes the file himself. Deploying and uploading pictures are not denied: they can be
   undone or repeated, and are left to his `soft_deny` (`docs/runbook.md`, "Claude Code: what the owner sets up once").
2. **A Stop hook** runs `npm run check` and `php -l` on changed PHP files before a session ends a turn with a change,
   and sends it back with the failure (exit code 2). It skips a tree that already passed, and gives up after three
   tries so a check that cannot pass does not loop. CI runs the same checks on every pull request, and now also
   parses the Claude setup.
3. **Procedures are skills, CLAUDE.md holds rules.** "Done means" became `.claude/skills/verify/` and "Ending a
   session" `.claude/skills/end-session/`; two more, `build-family` and `add-collection`, give the order of the two
   tasks the site will repeat most. Each points to the document that holds the rule (`docs/page-workflow.md`,
   `docs/runbook.md`, `scraping/README.md`) instead of copying it. CLAUDE.md drops the folder list and gains "What is
   enforced, and why" and "Several sessions at once".
4. **Done is defined before a build.** A family's acceptance suite in `tests/wp/suites/`, its specification and draft
   lock come first, in a draft pull request the owner can read before the template is written (`build-family`).
5. **Review.** `REVIEW.md` tells a reviewing session what a failure is on this site (an invented fact, a price, a
   second road into the database, a locked family changed without a decision…), asks for file-and-line evidence, and
   caps nits at five so reviews do not run to many rounds.
6. **Several sessions at once.** A coordinator proposes threads and starts them on the owner's word: at most three,
   none on the same family, collection or files, each on its own branch; only the coordinator writes `docs/STATE.md`.
7. **The state stays short.** `docs/STATE.md` had grown to 146 KB, read whole at the start of every session. It now
   holds the latest paragraph and the current sections; the seventeen earlier paragraphs and the sections that only
   record the past (Done, Checked and how, the five lists of differences from a proposal, The theme) moved unchanged
   to `docs/state/history.md`, each leaving its heading with a pointer, because pinned locks name them. Each session
   moves the paragraph it replaces to the history (`end-session`).

**What stays the owner's to do:** his `~/.claude/settings.json` and the branch rules of `main` on GitHub
(`docs/runbook.md`). Neither can be set from a pull request.

## D-113 · 2026-12-17 · Bathroom furniture: four kinds of product, its own template, units in both categories, data first

**Decided by the owner**, after the exploration he asked for ("Lets do an exploration phase first for bathroom
furniture to decide the best architecture"; `docs/design/explore/furniture.md`, #58), in answer to four questions:

1. **What a furniture product is**: "One type, 4 kinds (Recommended)". One product type; each record says its `kind`:
   `unit` (a cabinet with its washbasin: Ares, Ermes), `top` (Inda's tops), `composition` (Zebis's sets), `module`
   (a base, tall unit or mirror sold alone, later). Widths and their codes are the product's `formats[]` rows; a unit's
   codes are by part. A configured system's configurations (Antonio Lupi Street's 44) are not products: they are rows
   of a table on its collection page. No configurator of our own; a maker's configurator is linked where it exists.
2. **The product page**: "Separate furniture template". The furniture product page is a family of its own,
   `furniture-product`, with its own template and lock; the sanitary product page's lock (D-112) stays as it is. Where
   the new template needs what the sanitary one already does (palettes by part, the preview of D-111, a size as
   printed), it calls those functions, as every family calls the shared ones; nothing is copied, and no locked file
   changes for it.
3. **A unit with a washbasin in both categories**: "Both categories (Recommended)". Itaca 128 and the other vanities,
   Ares and Ermes are listed in the sanitary and the furniture category, with one page and one address. Its own
   category decides which template draws it (Itaca 128 the sanitary product page, Ares the furniture one); the other
   category lists it. The record names the second category in a new field.
4. **The order**: "Data first (Recommended)". The records are completed before GPT designs: schema version 5 (`kind`
   and `mounting` for furniture, the second category, a part's codes, what is included, a collection's configurations
   and its palette by part), the digest taught Inda's code tables, Cielo's parts, Zebis's parts lines and Street's
   configurations, and the four series digested again. Then the three designer messages of #57 are rewritten on that
   data.

## D-112 · 2026-12-17 · The sanitary product page is approved as built, and is locked; the sanitary category is done

**Decided.** The sanitary product page is approved as it was built: pull request #55, "Sanitary product page from
#50, part by part (D-111)", from the branch `sanitary-product-build`, into `main`. Its lock,
`docs/locks/sanitary-product.md`, is completed and pinned on this approval at version 1 (step 7 of
`docs/page-workflow.md`). With it the sanitary category's three families are locked (D-102, D-110, D-112).

**The owner's words.** GitHub shows #55 merged by him on 17 December 2026 at 06:27:15 UTC, 08:27 Athens time, merge
commit `6ec6946`, with no comment and no review. He wrote in the session: "Ok merged". Every check had passed on #55,
the "WordPress" check with 286 checks in 6 suites.

**What the merge approved.** The page as built, with schema version 4's `preview` (D-111, point 1) and the
differences from the proposal #55 listed for him (D-111, points 3 and 5: the WC opening on Lino where the proposal
chose Agave; the heading «Itaca» over the record's whole type; the summary printed whole; the feature as a line of its
own; `?bas=` and `?cab=`). None of them is answered in words, so each stays his to change, by a new decision and a new
pin. The rules of the lock's part 1 bind every later sanitary product.

## D-111 · 2026-12-17 · The sanitary product page, part by part, with Afoi Deli's tracing for «Try finishes»

**Decided by the owner.** He merged GPT's design of the sanitary product page, #50, on 16 December 2026 at 21:35
Athens time, with his words that the proposal quotes: "use the Itaca wall hung wc as an example"; "Can you show me how
this would look for an Itaca washbasin with furniture, where we need to select the finish of both the basin and the
furniture? Also will the color picker switch the image as a configurator as well right?"; "the «save me» ribbon, needs
to be a + symbol"; "All finished should be round same to the collections before". He had asked that #49, #50 and #51 be
built and locked one family at a time, the product page last (D-108); after the collection page's lock he wrote "54
merged", and the session built the page (`docs/page-workflow.md`, steps 2 to 6). Asked how to build the vanity's
«Δοκιμή χρωμάτων», whose outlines GPT drew by hand on Itaca 128's front photograph, he chose "Outline field
(Recommended)": "Add an editorial field to the product (front view + outline per part), fill it for Itaca 128 from
#50, and show the preview only where outlines exist. Other vanities show photos and the two finish choices."

Built in the family's own pull request, from the branch `sanitary-product-build`; its lock,
`docs/locks/sanitary-product.md`, is a draft until he merges it, and is pinned in a pull request of its own after.

1. **Schema version 4.** A product may hold `preview`: the place in its gallery of a neutral front view, and for each
   part (`basin`, `cabinet`, `towel-rail`) its outline, point by point in per cent of the picture, where the chosen
   sample sits over it (left, top, enlargement), a wooden finish's panels (width, the grain's centre) and a shade (a
   basin's rim). At least two parts, each once. The content check refuses a front view that is not a picture of the
   gallery with a file. The digest takes it from a sidecar's `products.items.*.preview`, its picture named by file.
   `schema/VERSION` is 4; the plugin, 0.7.0, reads version 4. Itaca 128's tracing is GPT's from #50, written in its
   record by hand, as Itaca is kept (D-072).
2. **Parts.** A finish's part follows from its material, which follows from its heading (the sanitary collection's
   rule, D-109): ceramic the washbasin's, lacquer and wood the cabinet's, a towel rail's its own. A piece of one part
   has one palette by its maker's headings and `?fin=`; a piece of several has a palette for each part, by material,
   and a key for each: `?bas=`, `?cab=`, `?tow=`. The proposal wrote `?basin=` and `?cabinet=`; the request band's
   rules allow an attached address keys of three letters at most (D-036), so they are shortened. The ceramic part is
   «Νιπτήρας» for a `vanity` or a `basin`, else «Κεραμικό»; the towel rail is «Πετσετοκρεμάστρα», a word the proposal
   did not need.
3. **The opening selection.** The address's; else the gallery's first photographed pair; else the first finish with a
   photograph of its own; else the first. The proposal opened the WC on Agave, which its notes call "an editorial
   opening choice"; no field holds one, so the WC opens on Lino, its first finish photographed. **Awaiting the owner**:
   an editorial opening finish would be a new field.
4. **A photographed pair** is a picture tied to one part's finish whose caption names exactly one finish of each other
   part, in words other than the tied finish's own (Itaca 128's «Avena / Rovere sbiancato»; not its «Arenaria», though
   a lacquer bears that name). Never by the look of a picture.
5. **Where the build follows the record, not the proposal's words**, each his to change: the heading is the
   collection's name (where its types tell its products apart) over the record's type, «Itaca» over «Ελεύθερος
   νιπτήρας με επιδαπέδιο έπιπλο 128», where the proposal wrote «Itaca 128» over a type without the number; the WC's
   type keeps its comma («Κρεμαστή λεκάνη, rimless»); the summary is printed whole, where the proposal wrote «Με κιτ
   στερέωσης»; a feature is a line of its own («Δεξιά ή αριστερή πλευρά»), where the proposal made it a fact labelled
   «Θέση επίπλου», a label no record holds; sizes keep the record's decimal point («65.5 × 45 × 18 cm»).
6. **Left out of the sheet:** the proposal's rules that framed a photograph by its place in the gallery (the third,
   the fourth, Itaca 128's first): a picture is framed by its record's `position`, else by the sheet's one rule.
7. **The files**: the technical sheet first, as the proposal orders them, then the record's order; a file the record
   holds as available is a download, every other one a request.
8. **What a request names** for a selection (`inc/enquiry/site.php`, before the sanitary collection's resolver):
   «Ceramica Cielo Itaca wall-hung - rimless · Agave», a pair «… · Avena / Rovere sbiancato», a finish with its own
   code «… · Argilla - matt · AP118GARG»; a selection the record does not hold, or one missing a part, names nothing.
9. **What the page reads**: the product's record, and the collection, maker, designer and related pieces from the
   sanitary collection's and the sanitary category's cards; the band's showrooms. One record read on the pilot.

## D-110 · 2026-12-16 · The sanitary collection page is approved as built, and is locked; #53 reaches `main`

**Decided.** The sanitary collection page is approved as it was built: pull request #53, "Sanitary collection page
from #49, installation first (D-109)", from the branch `sanitary-collection-build`. The family's lock,
`docs/locks/sanitary-collection.md`, is completed and pinned on this approval at version 1 (step 7 of
`docs/page-workflow.md`), as the sanitary category's was on D-102.

**The owner's words.** GitHub shows #52 merged by him on 16 December 2026 at 21:41:45 UTC and #53 at 21:41:54 UTC,
23:41 Athens time, with no comment and no review. He wrote in the session: "52 and 53 are merged". The checks
"Records and pipeline", "Plugin and theme", "WordPress", "Design pull request" and "Preview link" had passed on #53.

**#53 did not reach `main` by its merge.** It was opened on the branch of #52, `sanitary-category-finishes`, because
it was built on it. #52 merged into `main` nine seconds before #53 merged into that branch, so #53's merge commit,
`8ca9033`, stayed on `sanitary-category-finishes` and `main` held only #52 (`44edabd`). This lock's pull request
carries #53 to `main` unchanged, as a merge of `8ca9033`, then pins the lock. **The rule from now:** a pull request
stacked on another is retargeted to `main` before the one below it merges, or it is opened on `main` only after; a
session checks that a merged pull request's base was `main` before it builds on it.

**What the merge approved.** The page as built, with the five differences from the proposal #53 listed for him (the
products' names from the records, the order of the products one installation at a time, the collections in the
category's order, Itaca's first caption from its record, sizes with the record's decimal point) and the rest of
D-109, point 2. None of them is answered in words, so each stays his to change, by a new decision and a new pin. The
collection rules of the lock's part 1 bind every later sanitary maker.

## D-109 · 2026-12-16 · The sanitary collection page, installation first, and the sanitary rules learned on Cielo

**Decided by the owner**, as D-108 quotes: he merged GPT's design of the sanitary collection page, #49, on 16 December
2026, with his brief that the proposal quotes: "In general make the browsing feel more natural. The main browsing
anchor is type of installation, then finish, then collection, then brand" and "i think i dont want the product
type/names underlined, they should be underlined when hovered or selected". The proposal's companion view compares
all four collections on a page of its own; asked in the session what the collection page's «Όλα τα είδη υγιεινής» and
its Collection and Brand choices should open, he chose "Category page (Recommended)": "Link opens
/categories/sanitary/ (or the fixture's sub-page, e.g. Washbasins). Choosing another collection opens its page keeping
installation + finish. Category stays as locked + #51."

Built in pull request #53, the family's own; its lock, `docs/locks/sanitary-collection.md`, is a draft until he merges
it, and is pinned in a pull request of its own after (`docs/page-workflow.md`, step 7).

1. **The page reads like the other listings (D-103).** A sanitary collection's page reads its own record and lists its
   products from listing tables the import prepares with a mapping of its own,
   `inc/listing/families/sanitary-collection.php`: each collection is a page of the family (`sub` is its id), the whole
   category is the page `''` the script asks which other collections and makers hold a selection. Installation
   (`fit`, from `kind` and `mounting`, D-100), finish (one choice per name within a material) and code are answered by
   the server over every product; the first HTML holds one batch (24) with a plain link to the next,
   `/collections/<slug>/page/<n>/`. The shared listing system gains three things for it, each tested:
   - a mapping's `page_type` may be `collection`, whose budgets are the collection page type's
     (`inc/listing.php`); `npm run locks:check` lets a lock whose page is a collection have records of its own and
     a `listing` (`scripts/lib/locks/listing.ts`, `RECORD_PAGE_TYPES`), where a listing has none;
   - a facet may be `grouped`: its choices keep their group (a finish's material) beside their words in any order, as
     `group` order does (`inc/listing-build.php`);
   - the theme's filter `afoideli_listing_cards_html` prints the family's product cards.
   Measured on the local site with every record: Itaca 108,183 bytes (14,225 gzip), 24 queries, 3 record reads (the
   collection and the band's two showrooms), within the collection page type's placeholders; the page type stays
   `"measured": false` until the owner sets its budgets on staging (`docs/rules/performance.md`).
2. **What the build decided where the proposal did not, awaiting the owner:**
   - «Όλα τα είδη υγιεινής», and «Όλες» or «Όλα» in the two choices, open the category, or the chosen fixture's
     sub-category; another collection opens its page with `#fit=<key>&finish=<key>`, which that page and the other
     language read; a maker opens its page. The companion view is not built.
   - The collections in the Collection choice follow the category's order (`order`, then the most products, then the
     name): Itaca, App, Enjoy, Teseo, where the proposal listed Itaca, Enjoy, Teseo, App.
   - A collection's products: one of each installation in turn, each installation's by `order`, then those that print a
     code, then the name; complementary pieces last. The proposal's static order is not a rule (its notes: "Afoi Deli
     owns the grouping and initial product order"). Itaca opens on the floor-standing WC where the proposal opens on
     the wall-hung one.
   - A card is named by its record: its `type` where the collection's types are all printed and tell its products
     apart (Itaca), else its `name` (App, Enjoy, Teseo). The proposal's shortened names («Κρεμαστή λεκάνη rimless»)
     are its own words and are not taken.
   - A size printed «cm 53 x 37 x 26 h» is shown «53 × 37 × 26 cm», as the proposal shows it; the record's decimal
     mark is kept («65.5»), where the proposal wrote «65,5».
   - The room shows the collection's own photographs first (hero, portraits, wide, gallery), then up to three of its
     products' room photographs whose caption names the piece and none of its finishes. A photograph with no caption
     takes «Η συλλογή …» / «… in context», the proposal's words; Itaca's hero keeps its record's caption.
   - The palette's order: by material, then the collection's chart within the material its heading names, then the
     products' order. It gives the proposal's order on Itaca exactly.
   - A finish's own code (Flaminia's, in `finishes[].note`) replaces the card's code while that finish is chosen.
   - The collection's other key facts (Itaca's «Κεραμικά φινιρίσματα · 27») join the facts list of «Η συλλογή».
   - A file whose `status` is `available` is a link to it; today every sanitary file is a request.
   - Every maker's sample is trimmed as Cielo's (D-108), where the proposal's sheet trimmed Cielo's alone.
3. **Itaca's finish photographs, corrected by their captions.** Its 16 `finishes[].image` were each one place off in
   `gallery` (the proposal's notes found it): each now names the picture whose English caption names that finish,
   and no other («Wall-hung WC, rimless, Agave»); the 128 cabinet's Rovere sbiancato names «Freestanding washbasin in
   Avena, cabinet in Rovere sbiancato»; the pedestal's Polvere, which two pictures name, the first. Itaca is kept by
   hand (its record's `unknown`), so the nine files are changed by hand. Every sanitary finish photograph now matches
   its caption (16 of 16); no other maker's positions changed.
4. **The sanitary rules, with Cielo as the reference**, are part 1 of the collection's lock: installation from the
   maker's words, a finish's part and material from its heading, the maker's own round sample, only the finishes a
   product lists, a finish's photograph tied by evidence and checked against its caption, a product's captioned room
   photograph as the collection's, codes and sizes as printed, every product of the series. `docs/design/collect/
   sanitary.md` points to it for the collection and keeps the product's facts until the product page is locked.
5. **Not built:** a mounting for a built-in bath (the vocabulary has none, so «Εντοιχιζόμενες» cannot show); the
   companion view; image sizes per card (the picture store serves one size).

## D-108 · 2026-12-16 · Every sanitary finish is its maker's round sample; the category page first

**Decided by the owner.** He merged GPT's three sanitary designs on 16 December 2026 within half a minute: #49,
"Design: sanitary-collection (GPT)", at 21:35:26 Athens time; #50, "Design: sanitary-product (GPT)", at 21:35:38; #51,
"Design: sanitary-category (GPT)", from `design/sanitary-category-finishes-gpt`, at 21:35:52. He wrote no comment or
review on them. His words, which the three proposals quote and were made from: "Also the "save me" ribbon, needs to
be a + symbol. It is a signature of our website identity." "Also we will use the official scrapped images for the
cielo finishes. All finished should be round same to the collections before, and same to the ones cielo shows in its
website. This will apply to all sanitary ware, cielo is the base of comparison". In the session, at 21:36: "Build the
approved sanitary ware designs from PRs #49, #50 and #51 into WordPress, following the established repository
workflow. Start with the category refinements, then collections, then products. Build and lock each family separately.
Preserve the approved designs, round manufacturer finish photographs, signature + save symbol, installation-first
browsing and independent basin/furniture configurator. Use official manufacturer images wherever available. Establish
reusable collection and scraping rules for all future sanitary ware brands, using Cielo as the reference. Respect our
performance, SEO, accessibility and bilingual requirements. Test everything and provide a preview for my approval
before each merge."

#51 is a proposal merged for a locked family, `sanitary-category` (D-102, D-107): his decision to change that lock
(`CLAUDE.md`, "Who decides", 3). It is built here, and the lock is pinned again on this entry as version 3. The
collection page (#49) and the product page (#50) are new families: each is built and locked in pull requests of its
own, after this one.

1. **The rule, for all sanitary ware.** A finish is shown by its maker's own picture of it, the file the record's
   `swatch` names, drawn whole in a circle: the 1:1 frame with its corners clipped at half its width, the picture
   enlarged 1.05 times so that the narrow white margin of the maker's file stays outside the circle, and the file
   itself left as it is. Ceramica Cielo's samples are the reference: a glazed disc on white, as its site shows them.
   All 109 sample files the sanitary records name were fetched from the picture store and measured on 16 December
   2026: each is a disc reaching the edges of a square with white corners, Cielo's 91 at 500 × 500 px (Itaca's
   `finishes/`, Enjoy's and Teseo's), Flaminia's 18 at 300 × 300, so the same frame clears both. A new maker's files
   are measured the same way before its collection is published (the sanitary locks' first part). A missing picture
   leaves the finish's name alone. A finish is never
   painted, never shown by a room photograph and never by another maker's sample. This is the visual exception the
   three proposals list under "Rules this changes" to `radius-none` for swatches (`docs/rules/design.md`, "Detail and
   motion"), which already named round finish swatches on the collection pages by family; it holds on the sanitary
   category, collection and product pages, and on no other category's. The rules file is not edited: this entry and
   the three locks hold it.
2. **What changes on the category page.** Every sample the family draws is one `picture.tone` of
   `afoideli_sanitary_tone()`: the Finish heading's four, the Finish group's choices, the cards' strips, a selection's
   chosen swatches and the finish chart. The theme's sheet, `assets/css/sanitary-category.css`, is the proposal's sheet
   unchanged but for its note (D-101); it takes the revision's two lines, `border-radius: 50%` on `.tone` and
   `scale(1.05)` in place of `scale(2.4)` on its picture, with the revision's comment. Nothing else changes: the
   mapping, the template, the card, the script, the data, the counts, the order, the loading and the addresses are
   those of D-107. The cards' save toggle was already the site's «+» (`ad-savebtn`), as the revision's notes say.
3. **Where the selection outline goes.** A chosen finish's row in the chart draws an outline around its sample
   (`.palette .matched .tone`): it now follows the circle, as the proposal's sheet draws it.
4. **The preview imports the sanitary collections.** `blueprint.json` imports `ceramica-cielo-itaca`,
   `ceramica-cielo-enjoy`, `ceramica-cielo-teseo` and `ceramica-flaminia-app` with their 51 products, so that a pull
   request's preview link shows `/categories/sanitary/` and its sub-categories with records, and later the sanitary
   collection and product pages; until now it imported none, and those addresses showed nothing of the category. This
   adds four collections to the list of D-034, D-057, D-067 and D-098; the landing page stays the pilot.

**Built and pinned.** Pull request #52, branch `sanitary-category-finishes`. The family's sheet, the specification and
the lock's document changed, so the lock is pinned as version 3 on this entry; its merge approves the page and the
lock together, as for D-105 to D-107.

## D-107 · 2026-12-16 · The sanitary category reads the listing tables: a bounded first HTML, the same page

**Decided by the owner (D-103), built on the branch `perf/sanitary-category-listing`; awaiting the owner where
marked.** The sanitary category and its sub-categories' pages now read the shared listing system (D-104), as the tiles
category does (D-105). The design, the wording, the order, the addresses, the features and the filter rules are the
approved ones (D-100 to D-102). The owner's words for this family: "Follow the final merged sanitary lock for the filter
menu and swatches." "Sanitary — Verify Cielo Itaca, type and mounting combinations, maker, collection, finish samples,
correct photos and links, and the approved handling of empty Baths." "Capture sanitary kind, mounting and
product-specific finishes according to the final lock, including the final distinction between WCs, bidets and
baths." The lock is pinned again on this entry as version 2.

1. **What moved.** The page's data rules (which records are cards, a card's values, membership of each sub-category,
   the six filter groups with their Greek and English names, each product's finish chart, the search fields, the order)
   moved from `inc/sanitary-category.php` in the theme to the family's mapping in the plugin,
   `inc/listing/families/sanitary-category.php`, where the import runs them once. The kinds and mountings keep their
   order with the engine's `given` order. The theme keeps the route, the head, the labels and the markup, and reads the
   group names from the mapping; a card's markup is its own file, `views/sanitary-category-card.php`. Every filter
   group is card-wide, as the approved script compared them: a product has one row for each of its finishes, every row
   holding its maker, collection, type, kind and mountings; a collection is matched through its products. Itaca's
   finish headings stay in `group` (D-100): no record was changed.
2. **What the engine gained, additively** (`inc/listing.php`, `inc/listing-build.php`; the tiles family is unchanged
   and its test passes): a kind matched through another (`through`: a collection shows while one of its products on
   the page matches, with their count); a group in `first` mode (a choice named, and its sample given, by the first card
   in the page's order, under a selection by the first matching one); a `group` order (choices listed under a group's
   name, Finish under its maker); a card's detail read on demand (`card=`, filter `afoideli_listing_detail_html`); a
   group's samples spread over its list (`spread=`); the typed term passed to the cards' filter; readers of a card's
   chosen values in row order. No table changed and no version was raised.
3. **Proved the same, against `main` at `763fbe1`.** On all five pages in both languages, crawled by plain links with no
   script, every card of `main` appears once, in the same order, with the same markup but for the finish chart (point
   5): 216 card placements, 0 differences (All 4 collections and 51 products, Toilets 3 and 12, Bidets 3 and 5,
   Washbasins 4 and 26, Bathtubs none). The approved script's matching, run as an oracle over `main`'s pages, against
   the server on 1,040 random selections (520 in each language, over the four pages that hold products: Type, Finish,
   Kind, Mounting, Maker, Collection, a typed text, combinations): the totals of both views, the cards in order with
   each collection's count, the chosen swatches on every card, every group's remaining choices with their counts and
   samples, the Finish heading's samples. One difference, point 9. In Chrome at 1440 and 390 px, the same steps played
   on `main` and on the branch (Itaca by its card then its finishes, kind × mounting in both languages and on Toilets
   and Washbasins, Maker, Collection, the finish menu and its search, a typed code, More to the end, the card size)
   show the same counts, cards, chips, choices, counts and samples: 77 checks at each width, 0 failures, no script
   error. Screenshots of the opening state of All, Washbasins, Toilets and Bathtubs in both languages at 390 and 1440 px
   differ from `main` by 0 pixels with the pictures stubbed.
4. **The first HTML** holds 24 collections and 24 products and none of the filters' choices. `/categories/sanitary/`
   went from 495,971 bytes (29,668 gzip) to 95,564 (11,984 gzip), from 79 queries to 26, from 55 record queries to
   none, from 8 MB of PHP memory at its peak to 6 MB, and from 103 checkboxes to one, inside the inert template the script copies for a choice. Washbasins went from
   344,384 bytes to 97,599, Toilets from 118,691 to 60,364. A filter answer takes 25 ms at p95 in Greek and 32 ms in
   English on this machine.
5. **Without script. Awaiting the owner.** Under each list a plain link with the list's own words («Περισσότερες
   συλλογές», «Περισσότερα προϊόντα») and the count «24 / 51», the form the script already printed, leads to the next
   page of that list. Before, the page without script held every card and no such link. A product's finish
   disclosure holds a link «Δείτε το προϊόν» to the product's page, where its chart is printed whole: before, it held
   the chart itself (1,122 finishes on All, most of the page's bytes). With script the chart opens in the approved
   dialog, asked of the server when it is first opened.
6. **New states and wordings the design did not draw. Awaiting the owner.** While an answer is on its way the lists and
   a group's choices carry `aria-busy` and look as they did. A request that fails shows «Η φόρτωση δεν ολοκληρώθηκε.
   Δοκιμάστε ξανά.» where the empty-results line stands and keeps the cards (the tiles category's wording). A later page
   of a list is titled «Λεκάνες · Είδη υγιεινής · Προϊόντα, σελίδα 2 · Αφοί Δελή», and its description ends
   «Προϊόντα, σελίδα 2.».
7. **Back.** The selection, the open view, More filters open or not and how far each list was opened are kept in the
   browser's history entry: Back from a product returns to the same cards.
8. **Structured data.** The `ItemList` lists the collections this page shows, each with its place in the whole list,
   and `numberOfItems` is the whole list's length. Bathtubs keeps no list and is never indexed (D-101): the listing
   tables hold no list for an empty sub-category, and its page is answered from the terms alone.
9. **Differences found.** (a) A typed «σ» now also finds a printed final «ς» (and the reverse): the server compares in
   the database's collation, which holds them one letter, where the script compared characters; 1 of the 1,040
   selections («Σ» on All) gave 47 products where `main` gave 36. (b) Without script a finish disclosure links the
   product's page in place of the chart (point 5). (c) The first picture of a later page of a list is loaded at once.
   (d) Bathtubs' HTML is 466 bytes longer: the route's address and the build on the root element. (e) The script on
   `main` replaced a finish choice's sample as selections changed and kept the last one; the server works it out for
   each selection. On today's records, where every finish has a swatch, the two are the same, as the oracle shows. (f)
   A collection with no product on a sub-category's page (none today) shows in its list until a filter is chosen; on
   `main` the script hid it on load. (g) The search field's example reads the products the page prints: on a later page
   of the products it may name another code.

## D-106 · 2026-12-16 · The taps category reads the listing tables: a bounded first HTML, the same page

**Decided by the owner (D-103), built on the branch `perf/tap-category-listing`; awaiting the owner where marked.**
The taps category now reads the shared listing system (D-104). The design, the wording, the order, the address of the
page, the features and the filter rules are the approved ones (D-060 to D-068). His words for this family: "Preserve
standalone products without a collection, use shortcuts, code and finish search, automatic tab behavior and product
links", and of the data: "Keep tap finish configurations and the matching photos of each exact fitting." The lock is
pinned again on this entry as version 2.

1. **What moved.** The rules of the page's cards, facts, filters, search, use pictures and order (D-061, D-063, D-065)
   moved from the theme's model in `inc/tap-category.php` to the family's mapping in the plugin,
   `inc/listing/families/tap-category.php`, where the import runs them once. The filters are the page's, card-wide:
   one row for each product with its maker, its collection and every use it names. The field «Κωδικός ή φινίρισμα»
   reads each product's `data-find` terms and its reference, made keys by the script's own rule. The theme keeps the
   route, the head, the labels (the filter groups' names now the mapping's) and the markup; a card is its own file,
   `views/tap-category-card.php`, printed in the first HTML and in every later answer. The mapping and the card join
   the lock's layout files. Nothing of the product page, its finish configurations or its photographs changes: the
   import writes them as before, and this page reads none of them.
2. **Three small additions to the shared engine** (`inc/listing.php`, `inc/listing-build.php`), used by no other
   family and leaving the tiles family as it was: `through`, a kind matched through another (under a selection a
   collection shows when one of its products matches, with how many do, the approved rule); `values_from`, a given
   order of choices worked out at import (the collection list in the collections' order); `exact_search`, search keys
   compared byte for byte, because the tables' collation holds «σ» and «ς», and «ss» and «ß», for one letter where
   `main`'s script did not.
3. **Proved the same.** Both lists crawled by their plain links in both languages: 524 card placements, each of the 6
   collections and 256 products once, in `main`'s order, each card's HTML as on `main` but for white space and the
   save toggle's index (its place in this page's own islands). 2,000 random selections, 500 a language on each of two random seeds, of uses, makers,
   collection and typed codes, finishes and names, alone and together, give the same counts, the same products in the
   same order (on a later page of results too), the same collections and the same «N από M προϊόντα» as `main`'s
   script on `main`'s page: 0 differences. Screenshots of the opening state and of the Products view at 390 and 1440 px,
   in both languages, differ by 0 pixels from `main` with the pictures stubbed. In Chrome at 1440 and 390 px, 64
   checks: each shortcut (basin 104, shower 56, bath 44, bidet 9), two uses together, a maker, the collection list,
   «50 02 E804F» finding 5002E804F, «Μαύρο ματ» 34, the standalone R96545 with no collection and «Τα προϊόντα που
   βρέθηκαν δεν ανήκουν σε συλλογή.», a typed code moving to Products, a product link opening its page, More five
   times with none twice, fast typing ending on the last text, Back keeping the selection, the saved list on a card
   that arrived later, a failed request, the page with script off and with the family's scripts blocked, no script
   error.
4. **The first HTML** holds 6 collections and 24 products (the budget file's `batch`) and no collection option.
   `/categories/taps/` went from 632,750 bytes (43,850 gzip) to 78,505 (11,449 gzip), from 11 queries to 26 (none
   reading a record before or after; the rest are the makers' terms for the sentence's links and the listing tables),
   from 14 MB of PHP memory at its peak to 6 MB, and its warm time to the first byte (p75) from 129 ms to 57 ms. The
   English page: 600,247 bytes (41,823 gzip) to 73,045 (10,553), 123 ms to 53 ms. A selection is answered by the server
   in 50 ms at p95 in Greek and 30 ms in English (75 selections each); before, the browser compared the cards it held.
5. **Without script. Awaiting the owner on the wording.** Under each list a plain link with the list's words and its
   count leads to its next page: «Περισσότερα προϊόντα» and «24 από 256» to `/categories/taps/products/page/2/`, and
   so to page 11; for the collections «Περισσότερες συλλογές» (a new wording, the tiles category's) to
   `/categories/taps/page/2/`, shown only when there are more than 24. Before, the page without script held all 262
   cards and no such link. With script the link is the design's «Περισσότερα προϊόντα» button and adds twelve in
   place, as before; it keeps the button's look (one line of the family's sheet takes off a link's arrow).
6. **New states the design did not draw. Awaiting the owner.** While an answer is on its way the lists carry
   `aria-busy` and look as they did. A request that fails shows «Η φόρτωση δεν ολοκληρώθηκε. Δοκιμάστε ξανά.»
   ("Loading did not finish. Try again.") where the empty-results line stands, and keeps the cards. A later page of a
   list is titled «Μπαταρίες · Προϊόντα, σελίδα 2 · Αφοί Δελή», and its description ends «Προϊόντα, σελίδα 2.». The
   collection list holds «Όλες οι συλλογές» alone until the filters first open, then every collection, fetched 200 at a
   time: it grows with the catalogue. The makers and the uses are printed whole, as short lists, at most 60 each.
7. **Back.** The pressed uses, the makers, the collection, the typed text, the open view and how far each list was
   opened are kept in the browser's history entry: Back from a product returns to the same cards. Before, a Back
   without the browser's page cache opened the page with no selection.
8. **Structured data.** The `ItemList` lists the collections this page shows, each at its place in the whole list,
   and `numberOfItems` is the whole list's length: on the first page today the same six as before.
9. **Differences from `main`, intended.** The makers' checkboxes, the use buttons (`data-choice`, added) and the
   collection options carry the server's stable ids rather than the records' ids; a card's save toggle is numbered
   within its page or its answer. A card that arrives later takes its save toggle's item from its answer. The products'
   «Περισσότερα» is a link rather than a button, and under the products a link and «24 από 256» show without script,
   where `main` hid them. A selection typed with «σ» does not find «ς», as on `main`; the database alone would have
   found it. No unintended difference was found.

## D-105 · 2026-12-15 · The tiles category reads the listing tables: a bounded first HTML, the same page

**Decided by the owner (D-103), built on the branch `perf/tile-category-listing`; awaiting the owner where marked.**
The tiles category and its looks' pages now read the shared listing system (D-104). The design, the wording, the
order, the addresses of the pages, the features and the filter rules are the approved ones (D-093 to D-099). The lock
is pinned again on this entry as version 2.

1. **What moved.** The rules of the page's cards, filters and order (D-094, D-096) are the same functions, moved from
   `inc/tile-category.php` in the theme to the family's mapping in the plugin,
   `inc/listing/families/tile-category.php`, where the import runs them once. The theme keeps the route, the head, the
   labels and the markup; a card's markup is now its own file, `views/tile-category-card.php`, printed in the first
   HTML and in every later answer. The mapping and the card partial join the lock's layout files.
2. **Proved the same.** On all 24 pages (All and eleven looks, in both languages) the listing tables give the order of
   every card, every list of choices in its order, every card's filter evidence and every colour's sample exactly as
   the page on `main` printed them: 2,358 card placements compared, 0 differences. Each card's HTML is the same as on
   `main` but for white space between tags. 1,440 random selections of filters and names, 60 on each page, give the
   same counts, the same cards in the same order (on a later page of results too) and the same remaining choices as
   the script on `main`. Screenshots of five pages at 390 and 1440 px differ by 0 pixels with the pictures stubbed.
3. **The first HTML** holds 24 collections and 24 products (the budget file's `batch`), and none of the filters'
   choices. `/categories/tiles/` went from 1,019,002 bytes (137,577 gzip) to 76,477 (14,309 gzip), from 721 queries to
   18, from 699 record queries to none, from 40 MB of PHP memory at its peak to 6 MB. Bricklane, one collection, went
   from 720 queries to 18.
4. **Without script. Awaiting the owner on the wording.** Under each list a plain link, with the list's own words
   («Περισσότερες συλλογές», «Περισσότερα προϊόντα») and the count «24 από 148», leads to the next page of that list
   (D-104, point 7). Before, the page without script held all 699 cards and no such link. With script the link is the
   design's «Περισσότερα» button and adds rows in place, as before.
5. **What the script no longer does.** It compares nothing: a selection is answered by the server over every record of
   the page. The choices of a group are fetched when the group is opened, 200 at a time, and searched on the server.
   The photograph of a chosen colour, its alternative text and the article's address (`?cod=`) are worked out by the
   server with the proposal's rule (`afoideli_tiles_dress()`); the block `tiles-photos` is gone from the page.
6. **New states the design did not draw. Awaiting the owner.** While an answer is on its way the lists carry
   `aria-busy` and look as they did. A request that fails shows «Η φόρτωση δεν ολοκληρώθηκε. Δοκιμάστε ξανά.»
   ("Loading did not finish. Try again.") where the empty-results line stands, and keeps the cards. A later page of a
   list is titled «Πλακάκια · Συλλογές, σελίδα 2 · Αφοί Δελή». These three wordings are the build's.
7. **Back.** The selection, the open view and how far each list was opened are kept in the browser's history entry:
   Back from a product returns to the same cards at the same place. Before, a reload or a Back without the browser's
   page cache opened the page with no selection.
8. **Structured data.** The `ItemList` lists the collections this page shows, each with its place in the whole list,
   and `numberOfItems` is the whole list's length. Before, it listed all 148 on one page.
9. **One difference from the owner's reference.** He named "Terracotta → Florim → Mattone returns 1 collection and 9
   products". On `main` at `763fbe1`, with today's records, that selection gives 1 collection and 8 products, and the
   page built here gives the same 8, by name: Modulo Listello, Onda 5, Onda 7, Spina, Tavella e Listello, L-shaped
   element, Skirting board and Step. Intreccio and Tappeto hold «Cotone-Mattone» and «Mattone-Cotone», and Cubo
   «Cotone-Rosato-Mattone», which are other colours of the list. The page is held to `main`'s behaviour, as he asked;
   which of the two numbers he means is his to say.

## D-104 · 2026-12-15 · The shared listing system: prepared at import, read in bounded slices

**Decided, awaiting the owner where marked.** Built on the branch `perf/catalogue-listings`, under D-103. It is the
default for every listing from now on (`docs/rules/performance.md`); `docs/architecture.md`, "The listing tables", says
how it works.

1. **Where the work is done.** At import, never at request. `wp afd import` and `wp afd retire` end by building, for
   each listing family and language, five small tables in the plugin: one row per card with its prepared, localized
   values and its search keys; each page's ordered sequence; each card's filter values, one row per documented
   combination; each page's lists of choices; and the pages' totals. A request chooses the ids of one bounded slice by
   an index and reads only those cards, in one query. No request reads a whole record for a card.
2. **One mapping per family**, `inc/listing/families/<family>.php` in the plugin: which records are its cards, what a
   card prints, what its filters read, its labels in Greek and English, how its lists are ordered. The mapping is pure
   PHP on a record's JSON and is tested without WordPress (`tests/php/`). The plugin holds it, not the theme, so that
   the data a page reads is built by the command that loads the catalogue, whatever theme is active when it runs.
3. **`content/` stays the source.** The tables are built from the records WordPress holds and can be dropped and built
   again at any time (`wp afd listing build --force`). Nothing new is collected for them and no schema changes.
4. **A build is published whole or not at all.** It is written beside the build in use, checked (every projected
   record present once in its sequence, no position missing or twice), and published by one write of one option. A
   build that fails leaves the last good one in use and the import ends with an error. A second import with unchanged
   files builds nothing: a family is rebuilt only when the hash of a record it could read, a page's publication or the
   mapping's version changed.
5. **Filter rule, the same for every family.** Within a group any chosen value will do; across groups one row of the
   card must hold them all. A family whose approved rule is card-wide writes one row per card. Counts are distinct
   cards. A group's choices are what the other groups leave possible, with the chosen ones kept.
6. **Stable ids.** A choice's id is 48 bits of a hash of the family, the language, the group and the value's key: the
   same on every page, in every build and for every visitor.
7. **Addresses of the rest of a list. Awaiting the owner.** `<page>/page/<n>/` for a page's first list and
   `<page>/<list>/page/<n>/` for another (`/categories/tiles/products/page/2/`), n from 2. Path segments and not a
   query string, because a host's page cache keeps a path by default and many skip a query string. A sub-category
   therefore may not be named `page`, `products` or `collections`; the build refuses one that is. Each such page is its
   own canonical page with its own title («… · Συλλογές, σελίδα 2 · Αφοί Δελή») and, where the other language's list
   is as long, its `hreflang`. The first page has one address, the page's own. A page past the end is Not found, where
   WordPress's own paged archive of the term answered before.
8. **The route.** `GET /wp-json/afd/v1/listing/<family>`: public, read-only, bounded, the same for every visitor, with
   `Cache-Control: public`. It prints cards with the family's own template, so a card fetched later is the card of the
   first HTML. Filter combinations have no page address: they are never links, never canonical, never in a sitemap.
9. **Caches.** Keys hold the family, the language, the sub-category, the view, the page, the filters and the build.
   With a persistent object cache the plain answers are kept for a day; without one every request reads the tables,
   which is how the budgets are measured. After a build is published the import empties the page caches it knows
   (WP Rocket, LiteSpeed, WP Super Cache, W3 Total Cache, SiteGround, WP Engine) and fires
   `afoideli_listing_published` for any other. **Not verified on a host:** there is no host yet (`docs/STATE.md`).
10. **Budgets** in one file, `config/budgets.json` in the plugin, version 1: the owner's category targets as the
    default of the listing page types, 24 cards a batch. The collection, product and editorial defaults are marked
    not measured.
11. **The checks.** `npm run check` gains the PHP tests of the mappings and, in `locks:check`, a lock's `page` and
    `listing` (`docs/locks/README.md`). `npm run test:wp` is the WordPress test, apart from the routine check.
    `wp afd verify` fails when a family's build is not the one its records call for.
12. **Plugin 0.6.0.** No new plugin, service or dependency; no Redis required; schema version unchanged at 3.

## D-103 · 2026-12-15 · A page reads only what it shows: the performance upgrade, and the rules every later build follows

**Decided by the owner.** On 15 December 2026, after the sanitary category's lock (#42, D-102) was merged, he asked for
the performance upgrade of the three category pages and for permanent changes to how pages are built, collected for
and checked. The start conditions he set were checked first: the sanitary design (#40), its build (#41) and its lock
(#42) are merged on `main` at `763fbe1`, no pull request is open, and `npm run locks:check` passes with seven locks.

**The owner's words.** "I authorize the technical changes needed for tile-category, tap-category and sanitary-category
to replace the requirement that every card and filter choice appears in the first HTML response. Every published item
must remain reachable through ordinary server-rendered links without JavaScript. Keep the existing design, wording,
order, routes, features and accessibility. Preserve each family's approved filtering behavior. I also authorize
updating the existing builder instructions in CLAUDE.md, page and lock templates, scraping guides, supporting code,
tests and CI to apply the rules below to all future work. Keep the existing roles, owner approvals, one-family workflow
and design-only PR boundary. These are engineering changes. Leave AGENTS.md and approved designs intact." And: "Record
this decision in docs/DECISIONS.md. For each changed locked family update its specification and lock document, then run
npm run locks:pin with its real decision ID. […] Apply the rules to future builds and substantial revisions. Inventory
older pages that need follow-up without silently rewriting them." And of the result: "Leave merging to me. Do not
deploy to production."

**What it replaces.** The rule, written in each of the three families' specifications and locks, that the page's first
HTML holds every collection, every product and every filter choice (the tiles category: D-093 and its lock's part 2;
the taps category: D-060, D-066; the sanitary category: D-101). It is replaced by: the first HTML holds a bounded batch
of each list, and every published item is reachable through plain links in the server's HTML. Nothing else of those
decisions changes: the design, the wording, the order, the addresses, the features and each family's filter rules
stand.

**What it adds for every later build.** The rules of `docs/rules/performance.md`: what a family declares before it is
built, the page types, bounded queries and stable order, links without script, filters over every record, caches, one
file of budgets and how a budget or a mapping is changed, what a collection must hold for a card and a filter, and what
the checks fail. The roles (D-018, D-019), the owner's approvals, one family per build pull request, the three pull
requests of a family and the design-only boundary are unchanged. `AGENTS.md` and `docs/design/proposals/` are not
touched.

**The measurements this rests on**, on `main` at `763fbe1`, a local WordPress 7.2 on MariaDB 10.11, all 1,247 records
at the review stage, with no page cache: `/categories/tiles/` is 1,019,002 bytes of HTML (137,577 gzip), 11,205
elements, 1,407 checkboxes, and takes 721 queries, 699 of which read a whole record, one for each card. The look
Bricklane shows one collection (22,645 bytes) and takes the same 699 record queries, because the route reads the whole
tile catalogue to find it; so does the address of the hidden look Wallpaper before it answers Not found.
`/categories/taps/` is 632,750 bytes and `/categories/sanitary/` 495,971. PR #38's figures (148 collections, 551
products, about 1 MB) hold.

**How it is delivered.** As separate pull requests, in this order, each left for the owner to merge: the shared listing
system (D-104); the tiles category on it (D-105); the taps category; the sanitary category; the rules for later work in
`CLAUDE.md`, the templates and the scraping guide. Nothing is deployed.

## D-102 · 2026-12-15 · The sanitary category page is approved as built, and is locked

**Decided.** The sanitary category page and its sub-categories' pages are approved as they were built, with the data
they read: pull request #41, "Sanitary category page: built from GPT's design, with kind and mounting backfilled",
from the branch `sanitary-category-build`, merge commit `426983c`. The family's lock,
`docs/locks/sanitary-category.md`, is completed and pinned on this approval (step 7 of `docs/page-workflow.md`), as the
tiles category's was on D-099.

**The owner's words.** GitHub shows #41 merged by him on 15 December 2026 at 20:49:34 UTC, 22:49 Athens time, with
no comment and no review. He wrote in the session: "Merged". The checks "Records and pipeline", "Plugin and theme",
"Design pull request" and "Preview link" had passed on the branch.

**What the merge approved.** The page as built, with the points #41 left to him under "For you to decide": which pieces
each sub-category lists (D-100, point 5), the two added mountings and no mounting for a piece with a cabinet (D-100),
the cases where the makers' words disagree (D-100, point 4), the menu that still reads «Λεκάνες – Μπιντέ» (D-101,
point 8), the order by number, the search example and the help band's placeholders (D-101). He answered none of them
in words, so each stands because his merge approved the page as built, and each stays his to change: by a new
decision, then a new pin of the lock (open question 47). The entries D-100 and D-101 that say **awaiting the owner**
are not edited; this entry is what changed for them.

**The lock with no records of its own.** Pinned as the tiles and taps categories' (D-062, D-099): `records: null`,
so `fields`, `collect` and `publish.requires` are empty and the check holds the four layout files. The products'
`kind`, `mounting` and `subs` are written in the lock's document, for the sanitary product's lock to take into its
`fields`.

## D-101 · 2026-12-15 · The sanitary category page is built from GPT's design, for every sanitary collection and product

**Decided, awaiting the owner where marked.** The owner merged GPT's design of the sanitary category, pull request #40,
on 15 December 2026 at 22:16 Athens time, and wrote: "Sanitary ware is ready to be built". One template now draws
`/categories/sanitary/` and a page for each sub-category of the taxonomy, `/categories/sanitary/<sub>/` (Toilets,
Bidets, Washbasins, Bathtubs), in both languages, from all 4 sanitary collections and 51 products, on the branch
`sanitary-category-build`: `inc/sanitary-category.php`, `views/sanitary-category.php`,
`assets/css/sanitary-category.css` (the proposal's sheet, loaded after the tiles category's, as the proposal loaded it),
`assets/js/sanitary-category.js` (the proposal's script on the template's markup), one line in `functions.php`. The
specification is `docs/design/pages/SANITARY_CATEGORY.md`, the draft lock `docs/locks/sanitary-category.json` and its
document. The locked tiles category's helpers are called, not changed.

The build's choices, each **awaiting the owner**:

1. **Every sub-category has a page and a link**, Bathtubs too, by his word in the design ("Also add a bathtub
   category"). A page that holds nothing shows the design's empty state, «Δεν υπάρχουν ακόμη μπανιέρες στον
   κατάλογο.» with a link to All, its description is that sentence, it has no list in its structured data, and it is
   never indexed, on any stage. An address under the category that names no sub-category is Not found.
2. **Membership** is D-100's: a product's own `subs`, else its collection's `sub`. Today Toilets holds 12 products of
   3 collections, Bidets 5 of 3, Washbasins 26 of 4 (Teseo's two shelves through the collection's `sub`), Bathtubs
   none. The proposal's line «Για νιπτήρες από άλλες συλλογές δείτε όλα τα είδη υγιεινής» is left out: it was written
   for a Washbasins page that held Teseo alone, and every washbasin now has its page. The «ΔΕΙΓΜΑ» marks and the line
   «Η ταξινόμηση των προϊόντων είναι ενδεικτική» are left out: Kind and Mounting read verified values (D-100).
3. **The order** is the proposal's rule: collections by `order`, then by their products in the whole category (so a
   sub-category keeps All's order), then by name; products by `order`, then those with a code, then by name, one of
   each collection in turn. Names compare in the site's collation, numbers by value, so «Teseo 75» comes before
   «Teseo 140»; the proposal compared them as text. The 51 products and 4 collections are otherwise in the proposal's
   order on All, and in its order on Toilets and Bidets.
4. **No review dialog for a card**: a name opens its own page (the proposal intercepted the routes its stand lacked).
   The finish chart's dialog stays, and links the product and its collection, as the proposal did for its pilot.
5. **A finish choice** is named as the first product of the page names it, and its sample is that product's
   (the proposal's rule); Cielo's choices fold case within the maker.
6. **The search field's example** is the first collection's name and the first code the page shows («π.χ. Itaca,
   ITBI»), from the records; the proposal's «κρεμαστή» was a word of a type line, not a value.
7. **The assistance band** is the site settings `assist.title` and `.body`, as on the tiles category (D-064):
   «[PLACEHOLDER] …» today, left out in production. The design's two sentences are its suggestion for them.
8. **The menu.** The header menu is the pack's (`data/shell-*.json`, a build's output) and still reads «Λεκάνες –
   Μπιντέ» / "Toilets and bidets", linking `/categories/sanitary/wc`, now Toilets. It is not edited here: it changes
   when the frame is next exported. Bidets has no menu link until then.

## D-100 · 2026-12-15 · Sanitary products carry their kind, mountings and sub-categories, backfilled from the makers' pages

**Decided.** Asked how to build the design's Kind, Mounting, Toilets and Bidets, which held samples, the owner chose
"Backfill first, same PR" over "Fields now, fill after" and "Show samples, labelled". So:

1. **Schema version 3.** A product record gains three optional fields: `kind`, one of `wc`, `bidet`, `basin`, `seat`,
   `vanity` (a washbasin with its cabinet), `fitting`, `bath`; `mounting`, a list of `wall-hung`, `floor-standing`,
   `back-to-wall`, `freestanding`, `countertop`, `semi-recessed`, `undercounter`, `pedestal`; `subs`, the
   sub-categories of its category whose pages list it. The content check refuses a sub-category its category lacks.
   `schema/VERSION` is 3; the plugin, 0.5.0, reads version 3. `subs` is named apart from a collection's `sub` because
   it is a list.
2. **The digest** takes them from a sidecar item's `classification` (`kind`, `mounting`, `subs`, `proof`) and refuses
   a proof whose «quoted» words are not printed in the product's name, type line, description or spec values in
   `collected.json`, so that a refresh of Enjoy, Teseo or APP keeps them. Itaca is kept by hand (D-072) and has them in
   its records alone.
3. **The values** were read on 15 December 2026 from each product's own page at ceramicacielo.it and
   ceramicaflaminia.it, and from 28 technical sheets: the page's title, the maker's menu («wall hung wc & bidet»,
   «semi-recessed and undercounter washbasins») and its description line, which agree on all but the cases below. A
   value the maker does not print is left out. 47 of 51 products have a kind (12 WCs, 5 bidets, 16 washbasins, 8 washbasins with a cabinet, 4 fittings, 2 seats) and 33 a mounting. No kind: Itaca's
   floor module 40, Teseo's two ceramic shelves with basins, Flaminia's urinal cover. No mounting: the four Itaca
   fittings, the two Flaminia seats, the eight washbasins with a cabinet (the proposal's rule: a cabinet's installation
   is not the basin's) and those four.
4. **Where the maker's own words disagree.** Enjoy EJLA60's name says wall-hung and its menu on-top; its description
   says «Wall-hung or on-top washbasin», so it has both, as EJLA50, whose name says so. Itaca's floor-standing WC prints
   «bidet» in its description line once; its title, type and menu say WC, which it is. Itaca's «freestanding washbasin
   with suspended cabinet» has no mounting (point 3). Flaminia's AP117RG prints «back to wall» and no floor: it has
   back-to-wall alone; Enjoy's EJVA and EJBI are also on the maker's floor-mounted menu and have both.
5. **Sub-categories**, by the session's rule, **awaiting the owner** (the proposal's questions): a WC under Toilets, a
   bidet under Bidets, a washbasin and a washbasin with cabinet under Washbasins. Seats, fittings, the urinal cover and
   the floor module stay in All only. The taxonomy's `wc` is now «Λεκάνες» / "Toilets" and a new `bidets`, «Μπιντέ» /
   "Bidets", follows it (the owner: "seperate toilets from bidet").
6. **Itaca's finish headings** move from `finishes[].note` to `finishes[].group` in its 18 product records (515
   finishes), as `docs/design/collect/sanitary.md` said a new collection would hold them, so that one field means one
   thing on every sanitary product (the proposal's data question). Flaminia's notes stay: they are codes.

## D-099 · 2026-12-15 · The tiles category page is approved as built, and is locked

**Decided.** The tiles category page and its looks' pages are approved as they were built: pull request #38, "Tiles
category page: built from GPT's design for every tile collection, product and look", from the branch
`tile-category-build`, merge commit `7f2347b`. The family's lock, `docs/locks/tile-category.md`, is completed and
pinned on this approval (step 7 of `docs/page-workflow.md`), as the taps category's was on D-068.

**The owner's words.** GitHub shows pull request #38 marked ready and merged by him on 15 December 2026 at 18:22:00
UTC, 20:22 Athens time. He wrote no comment and no review on it. At 20:19 he had asked in the session "are we still
going?", and was told that #38 waited for him, and asked whether the design's six opening collections should come
first, by an order given to those six records in #38 before he merged. At 20:27 he wrote: "ok done". The checks
"Records and pipeline" and "Plugin and theme" passed on `main` at `7f2347b`.

**What the merge approved.** The page as built, with the points #38 left to him under "For you to decide": the build's
choices (D-093: no preview dialog, a look with no collection Not found, no Products tab without products, the
assistance band's placeholders), what the filters read (D-094), the looks' short names and order in the taxonomy
(D-095), the order of collections and products (D-096), the title, description and structured data (D-097), and the
preview's imports (D-098). He answered none of them in words, so each stands because his merge approved the page as
built, and each stays his to change: by a new decision, then a new pin of the lock. The entries D-093 to D-098 that
say **awaiting the owner** are not edited; this entry is what changed for them.

**The opening six collections.** "ok done" came after the merge, and #38 holds no order for them, so they are not
added: the page opens as built (D-096), and the design's question stays his. Giving those six records `order` 1 to 6
is a catalogue change of its own; the lock does not change for it.

**The lock with no records of its own.** Pinned as the taps category's (D-062, D-068): `records: null`, so its
`fields`, `collect` and `publish.requires` are empty, and its document names in words the record paths the page reads
and what a collector must supply for it.

**Who.** The owner, by his merge. How the merge was read is the lock session's.

## D-098 · 2026-12-15 · The preview also imports four tile collections

**Decided.** `blueprint.json` imports, after the six tile collections of D-034 and D-038, `mutina-din`,
`kronos-nativa`, `wow-design-fayenza` and `provenza-fornace-provenza`, so that `/categories/tiles/` shows in a pull
request's preview with ten collections of all six makers, among them the six the approved design opens on, and the
pages of the five looks they fill. Four steps more; on a scratch site the four imported in 9 seconds, in the browser
it was not measured. The landing page stays the tile pilot.

**Who.** The build session, as D-067 for the taps, **awaiting the owner**.

## D-097 · 2026-12-15 · The tiles category's title, description and structured data

**Decided.** As the taps category's (D-066), the theme prints the head of this family. The title is
`{Category} · Αφοί Δελή`, and on a look's page `{Look} · {Category} · Αφοί Δελή` (`· Afoi Deli` in English):
«Πλακάκια · Αφοί Δελή», «Όψη terracotta · Πλακάκια · Αφοί Δελή». The description is the page's heading, the counts of
its two views and its makers: «Πλακάκια: 148 συλλογές και 551 προϊόντα των Ceramica Sant'Agostino, Florim, Kronos,
Mutina, Provenza και WOW Design.»; "Tiles · Bricklane: 1 collection by Kronos." The canonical address is the page's
own; `hreflang` names each language whose page holds a collection, and `x-default` the Greek. `og:image` is the first
collection's card. The JSON-LD is a `CollectionPage` whose `mainEntity` is an `ItemList` of the page's collections
(«Maker Name» and address), and a `BreadcrumbList` matching the trail; nothing sold, no codes, no products (D-066's
rule). `noindex` while the site's stage is not production. The first collection's photograph is preloaded with high
priority.

**Why.** The proposal's notes, "Publication handover": "the category and optional look name with the site name as
title, a description drawn from the visible heading, maker names and counts, the first card as social image and a
CollectionPage with the visible collection ItemList and breadcrumb trail."

**Who.** The build session, **awaiting the owner**.

## D-096 · 2026-12-15 · The order of the tiles category's collections and products

**Decided.** No field is added: the notes say "Use any explicit record order in the build. No new ordering field is
required." Collections with `order` come first, by it; then one of each maker in turn, the makers by name and each
maker's collections by name; a collection without a card picture last. A look's page keeps this order. Products are
grouped by collection, in the collections' order, each group in the tile collection page's order (the largest group of
a type first, then `order`, then the name); the page takes one of each group in turn, a product without a card picture
last. No tile record holds `order` today, so All opens on Lunaris, Araldica, Block, DIN, Fornace Provenza, 3D Bars,
where the proposal opens on SensiTerre, DIN, Lunaris, Nativa, Fayenza, Fornace Provenza: "an editorial choice for this
review", with the question "Keep the first six collections in this order, with one from each maker?". To have them,
those six records take `order` 1 to 6, a catalogue change that this build does not make.

**Who.** The build session, **awaiting the owner**.

## D-095 · 2026-12-15 · The looks' short names and their order are the taxonomy's

**Decided.** A sub-category of `content/taxonomy/categories.json` may carry `short`, in both languages: its name in a
line of looks. The full label stays the page's name, title and trail («Όψη terracotta»). The schema
(`lib/content/schemas/site.ts`, `CategorySchema`) allows it, and the importer writes it as the term meta `_afd_short`,
deleting it when the taxonomy drops it (plugin 0.4.0). The tiles' looks get the proposal's words: Πέτρα / Stone,
Μάρμαρο / Marble, Terracotta, Ξύλο / Wood, Τσιμέντο / Concrete, Μέταλλο / Metal, Terrazzo, Καλλιτεχνικά / Artistic;
Wallpaper, Decorative, Patterned and Bricklane keep their labels. The tiles' sub-categories are put in the proposal's
order (stone, marble, terracotta, wood, concrete, metal, terrazzo, wallpaper, decorative, patterned, artistic,
bricklane), which the importer writes as `_afd_order`. No other page reads that order or those names today: fourteen
other pages (home, taps, sanitary, two collections, a product, a brand, search, Not found; both languages where they
have them) were the same byte for byte with main's taxonomy imported and with this one.

**Why.** The look names are content, not interface words: taken from the proposal into the template, they would be
text from a proposal. With the full labels the Greek line does not fit on one line at 1440 px; with the short ones it
fits from 1250 px.

**Who.** The build session, **awaiting the owner**. It is a catalogue change; his merge approves it.

## D-094 · 2026-12-15 · What the tiles category's filters read in the records

**Decided.** The filters' choices and each card's evidence are worked out on the server from the records and printed
as numbers into the page's lists, as the notes' "How matching works" describes; the script holds no rule about the
records.

1. **Evidence.** A collection holds one group for each surface and size its format tables document, with the base
   colours (`colours[].base`, else `name`) whose codes that row holds; a colour no row names stands alone; a surface
   with no row stands alone; with no row at all, each size of its size key fact. A product holds, for each row of its
   format table, its size and the finishes whose codes it holds, by surface (the finish's `group`, else the key fact
   «Surface» or «Finish»); with no table, its size key fact holds every finish; an article sold separately is not a
   finish. A card matches when one group holds every chosen group at once; a value the record does not state never
   matches a choice.
2. **Choices.** A surface longer than 40 characters is a sentence, not a choice; a size stands as printed. Values that
   differ only in case or kind of space are one choice. A surface keeps the maker's English; in Greek it takes the record's own Greek, else
   the Greek the records give the same English, else the English, and plain Matt and Matte are one choice, Gloss and
   Glossy another, named by the records' own Greek («Ματ», «Γυαλιστερό»), as the proposal does. A list is ordered by
   how many collections hold a value, then by name; makers by name. A group with fewer than two values is not
   offered.
3. **The finish shown.** With one colour chosen, a product with photographs of its finishes shows the first that fits
   the chosen surface and size, from a JSON block the server writes; `?cod=` only where one coded row fits.

Today: 6 makers, 1,006 colours, 47 surfaces in Greek and 49 in English, 348 sizes. The proposal listed 1,007, 48, 50
and 351; the differences are case and space variants made one. In effect every card holds the proposal's evidence but
one, in each language: Provenza Parentesi states its surface only in a sentence («με επικάλυψη από ματ υάλωμα…»), from
which the proposal took «Ματ υάλωμα» by hand; the build takes no choice from a sentence, so its card has no surface.

**Who.** The build session, **awaiting the owner**.

## D-093 · 2026-12-15 · The tiles category page and its looks' pages are built from GPT's design

**Decided.** `/categories/tiles/` and `/en/categories/tiles/`, and `/categories/tiles/<look>/` for each look that holds
a published collection in the language, are drawn from the records of the collections and products whose category is
`tiles`, by one template, as the taps category is (D-060): the router's filter `afoideli_family_route`, a page record
of the pack's shape printed by `views/pack-page.php`, the frame and the assistance band from the pack. It takes over
from the pack for `/categories/tiles` and `/categories/tiles/terracotta`, and gives every other look its page. A look's
page holds the collections whose `sub` is the look and their products; the 65 collections of no look are on All only.
A look added to the taxonomy gets its page with its first collection. A look with no collection has no link and its
address answers Not found in both languages (the standing decisions: "empty sub-categories hidden"); before, WordPress
showed its bare archive of the term, and sent the English address to the Greek one.

**The owner's words.** On 15 December 2026, after merging the design (#37) at 16:46: "Build the approved
`tile-category` design from PR #37 into the WordPress theme. Follow `docs/design/proposals/tile-category/NOTES.md`,
the HTML, CSS, JavaScript and screenshots as the approved design reference. Preserve the exact visual hierarchy,
compact category navigation, adjustable +/− grid, filters, collection and product views, and responsive behaviour.
Implement it dynamically for all current and future tile collections and subcategories, in Greek and English. Follow
the repository's existing architecture, SEO, accessibility and performance requirements. Test against the approved
screenshots, document any deviations, update the relevant specifications and design locks, and open a separate build
PR for my review."

**The build's choices, awaiting the owner.** Each is listed in the pull request.

1. **No review dialog.** The proposal opened a dialog for each record outside the pilot because the pack had no page
   for it, and its notes say "Remove this dialog at build time". Each card's name links to its page.
2. **The proposal's sheet is the theme's** whole but for that dialog's rules. Its script is the proposal's, with:
   the finish photographs from a JSON block the server writes; choices named by number, not by their words; a group
   the page does not offer is no constraint; a saved item carries its record's id and site path; Enter in the name
   field closes the sheet (the proposal's opened it again).
3. **No Products tab** on a page with no product (Bricklane), as the notes say.
4. **The assistance band** prints the site settings as the pack holds them, «[PLACEHOLDER] …» at the review stage
   (D-064); the proposal's two sentences are a suggestion for those settings.

**Who.** The owner chose the design (#37) and asked for the build. The reading and the choices are the session's.

## D-092 · 2026-12-15 · Every category's pages are laid out and locked, in the owner's order; GPT designs, Claude builds

**Decided.**

1. **The remaining categories are designed, built and locked, one family at a time**, by the seven steps of
   `docs/page-workflow.md`, each family ending with its lock, whose first part fixes what is collected for it.
2. **GPT in Codex designs each family; Claude builds and locks it.** D-018 and D-019 stand. Gemini and Claude do not
   design a family unless the owner asks for it.
3. **Every category has its own pages.** D-071 stands as it is: each category gets its own category page, collection
   page and product page, where it has such records. The small categories do not share one design.
4. **The order**, in his words "d then b then c then a and then the rest, natural materials, wooden floors, sunbreaks,
   kitchens, wellness", where the session's choices were a = wall panels, b = sanitary, c = furniture, d = the tiles
   category page:
   1. the tiles category page (`tiles`);
   2. sanitary (`sanitary`);
   3. furniture (`furniture`);
   4. wall panels (`wall-panels`);
   5. natural materials (`natural-materials`);
   6. wooden floors, read as the category `parquet` («Παρκέ», "Parquet"), the only category of wooden floors;
   7. sunbreaks, read as the category `shading` («Σκίαστρα», "Sunbreaks": its English label is his word);
   8. kitchens (`kitchens`);
   9. wellness (`wellness`).

   Within a category the families go category page, collection page, product page, as the taps went. The plan, with
   every family, its records, its pilot and its status, is `docs/design/CATEGORIES_PLAN.md`.

**The owner's words.** On 15 December 2026 at 14:48 Athens time he wrote: "ok let's finish the layout of all
categories and then lock everything scraping and design wise." The session asked three questions with choices. Who
designs the remaining pages: he chose "GPT designs, I build (Recommended)", the option that read: GPT in Codex designs
each family, Claude builds and locks it. Whether the small categories share one design: he chose "Every category its
own". Which category goes first: he typed "d then b then c then a and then the rest, natural materials, wooden floors,
sunbreaks, kitchens, wellness".

**How it was read.** The session's readings, **awaiting the owner**:

- (a) **Accessories, radiators and mirrors** he did not name, nor `enclosures`, which holds no record. They are placed
  after wellness, in that order (the size of their records), until he says otherwise. Asked of him.
- (b) **"Lock everything scraping and design wise"** is read as: every family ends with its lock (D-017), and the
  lock's first part fixes what is collected for that page. No second kind of lock is made.
- (c) **The pause and the overview of D-072, point 4,** are overtaken by this instruction: he asked for the work to
  go on, so no family waits for the overview.
- (d) **The brand, showroom, home and listing pages** (the brands index, the collections index, the spaces, search)
  are not categories and are not in his list. They are not planned here. Asked of him.
- (e) **Sanitary's information** (D-072, point 2): "quite complete" is read as before, its collection is not defined
  again before its design. Its "what to collect" is still written ahead (below), because the lock needs its first part
  and the survey shows what is missing; nothing is collected again until he says so.

**The session's choices, awaiting the owner.**

- **"What to collect", written ahead** (D-072, point 3) for the next three categories that have records: sanitary,
  furniture and wall panels, each for its collection page and its product page (a category page has no records of its
  own, D-062). They live in `docs/design/collect/<category>.md`, not in `docs/locks/`: `npm run check` allows one draft
  lock at a time, and `docs/locks/README.md` says any other file in that folder is not a lock. Each family's lock takes
  its first part from its file when the family is built, and the file then points to the lock. `scraping/README.md` and
  `docs/locks/README.md` gained one line each that points there. Each file proposes, and does not make, the schema and
  digest changes its category would need; those are the owner's to decide, family by family.
- **The family slugs** follow D-071 with the category's name in the singular, as `tile` and `tap`: `sanitary-*`,
  `furniture-*`, `wall-panel-*`, `natural-material-*`, `parquet-*`, `shading-*`, `kitchen-*`, `wellness-*`,
  `accessory-*`, `radiator-*`, `mirror-*`.
- **The pilots** named in the plan are suggestions; the owner names the pilot when he asks the designer.
- **Four designer messages**, for the tiles category page and sanitary's three families, are in the plan for him to
  paste to GPT in Codex, one family per message.

**Who.** The owner decided points 1 to 4. The readings and the choices are the session's.

## D-091 · 2026-12-15 · A coverage report of missing data, driven by each category's locks

**Decided.** One command, `npm run coverage`, reports for every record what its page shows that the record lacks. It
is driven by the locks: for each lock with `records`, every record of its type and categories is measured against the
lock's `fields`, and against its `publish.requires` for what stops a record from being published. A category that gets
a lock later is measured the same day, with no change to the command. It is meant for every product collected from now
on, and it is the coverage check that step 4 of the finish collection rule (`scraping/README.md`) asks for.

**The owner's words.** On 15 December 2026 at 12:31 Athens time he asked: "how will firecrawl or our scraping agent
know what to collect afterwards? Lets say we scrape fantini but for some reason the different color photos are
blocked. How we track this? Or we fine tune when we scrape everyting? But we locked the template so we have to check
everything". The session proposed one command that reports per collection and per model what is missing. At 12:54 he
wrote: "yes, i need a coverage report of missing data based on the template of each product category, for all products
we will scrape in the future".

**What was built.** `npm run coverage` (`scripts/coverage.ts`, its logic in `scripts/lib/coverage/`, its tests in
`tests/scripts/coverage.test.ts`). It reads only `content/` and `docs/locks/*.json`, and follows a lock's paths with the
lock check's own walker (`scripts/lib/locks/paths.ts`, which gained two small functions for it). For each lock with
`records`, every record of its type and categories is measured against the lock's `fields`:

1. a path of `publish.requires` the record lacks means it **cannot be published** (the same test as check 10 of
   `npm run locks:check`); any other path of `fields` it lacks means **the page shows less**. Nothing the lock does
   not list is called missing;
2. a path through a list or a map (`finishes[].image`, `colours[].swatch`, `formats.*[].note`) is counted per item, at
   its first list: "1 of 11 hold it", and the items that lack it are named by their id, name, code or label. A list
   with no item is one gap;
2a. a list whose items are of several kinds is counted kind by kind. Where the lock lists a state of the list's items
   (`finishes[].separate`, a boolean or an enum), the items take more than one value of it, and the kinds differ in
   what they carry (a field some items of one kind hold and no item of another), each kind is counted apart and named
   in the list's brackets: `finishes[not separate].image`, `finishes[separate].image`. Nothing names a field or a
   kind by hand: the split comes from the lock's states and the records. Today it splits the tap products' finishes
   from the articles sold separately, and nothing else;
2b. a field no record of the lock holds, or no item of a kind holds in any record, is marked `unheld`: it is named once
   ("held by no record or item of its kind") and never counted, ranked or listed in a record's row, nor in `--since`.
   `--json` keeps it, marked `"unheld": true`. A field the lock requires is never marked so;
3. not measured: a path whose every field is a state in the schema (a boolean, an enum or a constant: `status`,
   `finishes[].status`, `finishes[].separate`, `downloads[].type`), and the record's notes `unknown[]` and `flags[]`,
   whose count stands beside each record and whose text the detailed views print. Their free text is not parsed;
4. records of a type and category no lock draws are counted, by type and category, as "no lock yet".

The views: the summary (default), per lock: records, how many cannot be published, the items that lack a field, the
fields missing, the lists with no item, the fields no record holds, one line per maker; `--collection=<id>` and
`--product=<id>`, every gap item by item with the notes; `--field=<path>`, which records lack it; `--json`, the whole
result for a scraping agent; `--since=<ref>`, what changed against that commit's records (gaps filled, new gaps,
records added or removed), read with `git archive` of its `content/` and measured against today's locks, so no state
file is kept; `--fail-on=required`, exit 1 when a record shown lacks a required field. The report always exits 0
otherwise, and it is not part of `npm run check`: records in review lack things by right.

**Choices of the session, awaiting the owner.**

- **Where the report lives.** `npm run coverage -- --write` writes `docs/coverage/README.md` (the summary), an index
  per category with a lock (`docs/coverage/taps/README.md`: its locks' gaps and its makers with their counts) and one
  file per maker (`docs/coverage/taps/fantini.md`): per collection and model, a table of what each record lacks, the
  required fields first, then the items of a list that lack a field (the field most items lack first), then missing
  fields, then lists with no item; long lists of items collapsed to "N of M" and the first three names. A maker's file
  over 50 KB, what a phone renders easily, keeps its collections' rows and sends each collection's products to a file
  of its own (`docs/coverage/tiles/florim/<collection>.md`). A file an earlier run wrote and this one does not is
  removed. The report is committed with this build. `.gitignore` ignored every folder named `coverage/` (meant for test coverage output); it now ignores only the
  root's `/coverage/`.
- **Freshness: no check in CI.** A check would make every pull request that touches a record write the report again,
  or fail: one more moving part for one person. Instead the first line of every written file says the day, the commit
  whose records it read, and the command that writes it again, and that it does not update itself. The steps after a
  collection (`scraping/README.md`, `docs/runbook.md`) write it again with the records.
- **What no record holds is not a gap** (2b): `seo.title`, `downloads[].file`, the tap collections' gallery,
  `finishes[not separate].group` (only an article sold separately carries a group heading) and
  `finishes[separate].image` (no article sold separately has a photograph) are each named once. So the tap products'
  finish photographs read 2,157 of 2,687 finishes lacking one (530 hold one), as the tap product's build counted. The
  rule cannot tell "no record holds it yet" from "it does not apply": a field the first collection of a new lock lacks
  in every record is named, not counted, until one record holds it.
- **Fields optional by design are still gaps.** Captions, positions, `scope.separate`, the tile collection's
  `media.*.shown[]` are read only when present; the report shows them as "the page shows less", which they are. A way
  for a lock to mark them is proposed in the pull request, not built.
- **The builder's rules file.** `CLAUDE.md` gained one line in its Commands, for `npm run coverage`: a change to the
  builder's own rules file, named here.
- **Wired in.** `scraping/README.md` (step 4 of the finish collection rule names the command, and a new section, "After
  every collection: the coverage report", for every category), `docs/runbook.md` ("Changing the catalogue", step 5)
  and `docs/locks/README.md` ("What the coverage report measures"). No lock, specification, record, schema, plugin or
  theme file changed; `docs/locks/tap-product.md` describes the coverage check in words and was not changed.

**Who.** The owner decided that there is a coverage report, driven by each category's page template (its lock), for
every product collected later. How it is built is the session's, **awaiting the owner**.

## D-090 · 2026-12-15 · The tap product page is approved as built, and is locked

**Decided.** The tap product page is approved as it was built: pull request #33, "Tap product page: built from GPT's
design for every tap product", from the branch `tap-product-build`, merge commit `2797b99`. The family's lock,
`docs/locks/tap-product.md`, is completed and pinned on this approval (step 7 of `docs/page-workflow.md`), as the tap
collection's was on D-058. With it the taps have all three of their families locked: category, collection, product.

**The owner's words.** "ok, merged as well!". He wrote it in the session on 15 December 2026 at 08:30 Athens time.
GitHub shows pull request #33 merged by him at 06:30:35 UTC, 08:30 Athens time. He wrote no comment and no review on
#33; its one comment is the preview link the workflow posts. Before he merged, the session had sent him screenshots of
the built page and told him that the pull request was ready to look at and merge, that ten of the pilot's eleven finish
photographs are missing until he runs the steps on his computer, and which points stay his to decide.

**What the merge approved.** The page as built, with the points #33 left to him under "What you still decide":

1. GPT's two Greek terms, not applied: «Μηχανισμός ανάμειξης» for the cartridge, «Βαλβίδα νιπτήρα» for the waste;
2. the reach of his three terms (D-074): every tap record, and so the tap collection and taps category pages too;
3. a specification line that is only a code («E013B+M111A - 20 cm»), kept because the record holds it as a feature;
4. Treemme's records (English names on Greek pages, the types «Νιπτήρας» and «Μπανιέρα») and Fima's finishes without
   samples or photographs, both waiting to be collected again (D-069);
5. the build's choices D-076 to D-089;
6. what a record must hold to be published: a name, a brand, a type and one picture.

He answered none of them in words. So none is decided by his words. Each stands because his merge approved the page as
built, and each stays his to change: by a new decision, then a new pin of the lock. The entries D-074 to D-089 that say
**awaiting the owner** are not edited; this entry is what changed for them.

**What the lock changed in the draft.** Its opening no longer calls it a draft, its "Approved" line names the merge,
and the title and the description are marked approved as built. No field the page reads, no path of `collect` and no
rule of the page changed. The finish collection rule (D-073, point 5) is its first part, as the build wrote it.

**Not done with it.** The pilot's ten finish photographs (D-075). The independent session's check ran before the
fixes D-085 to D-089 and was not run again after them; the building session re-tested them.

**Who.** The owner, by his merge. How the merge was read is the lock session's.

## D-089 · 2026-12-15 · `finish-photos` records the maker's pictures under review unless the owner confirms the rights

**Decided.** `scripts/finish-photos.ts` (D-075) no longer clears a picture's rights by itself: a picture is recorded
`review` unless the run is given `--rights-confirmed`, which only the owner may decide (that he may publish the maker's
pictures); then it is cleared on his statement of 2026-11-20, as the record's other pictures. It also stops, and changes
nothing, when a file of the folder matches no finish of the product (a misspelling), unless `--allow-unmatched`, which
leaves such files out with a warning; and when a target picture exists already, unless `--force`. It reads the
extension in any letter case. Its test covers each. `scripts/tap-greek-terms.ts` now states its limits in its header
(the capitalised article, genitives and plurals not handled, «πλάκα» replaced wherever it stands in tap text, the four
sidecars it knows), so that it is not run blindly on a new collection.

**Why.** An independent check of the build asked for it: a script must not decide the owner's rights, and must not
fail silently on a misspelt file or write over a picture.

**Who.** The build session, on the orchestrating session's review, **awaiting the owner**.

## D-088 · 2026-12-15 · The tap product's labels, corrected

**Decided.**

1. **The primary action is «Ζητήστε πληροφορίες» / "Enquire"**, where the English was "Enquire about this mixer": the
   family also draws towel holders, hooks and hoses.
2. **The notice of a wrong address:** «Το φινίρισμα του συνδέσμου δεν αναγνωρίστηκε. Εμφανίζεται το φινίρισμα
   <finish>.» / "This finish link is invalid. The <finish> finish is shown." The earlier «Εμφανίζεται το <finish>» asked
   an article to agree with the finish's name («το Ανοξείδωτος χάλυβας»).
3. **An array value, `?fin[]=chrome`, is an unknown finish**, with the notice, from the server and the script; it fell
   back silently before.
4. **The line shown without script** reads «<the external piece's label>: ο κωδικός δίπλα σε κάθε φινίρισμα.»
   («Εξωτερικό τμήμα: …»), so that it uses the record's word for the part; it said «το εξωτερικό μέρος» beside the
   label «Εξωτερικό τμήμα».

**Who.** The build session, on the orchestrating session's review, **awaiting the owner**.

## D-087 · 2026-12-15 · A finish without a swatch shows its name in view

**Decided.** On a product whose finishes lack swatches (Fima's), the discs were identical dot grids with the words
«Εικόνα σε αναμονή» and the names read aloud only, so a visitor could not tell them apart. Now such a finish is a round
dot-grid disc of the same size as a swatch, with its name in view under it; the reference stays read aloud. A swatch
that fails to load leaves its finish's name in view the same way. Finishes with swatches keep the proposal's palette.
The proposal's notes: "Keep text if the sample fails."

**Who.** The build session, on the orchestrating session's review, **awaiting the owner**.

## D-086 · 2026-12-15 · One choice per product in a request, and the chip names the product

**Decided.** Changes D-084 on the page's side; the server's answers are unchanged.

1. **One choice per product.** A request from the page («Ζητήστε πληροφορίες», a file request, or the band's
   «Πληροφορίες») replaces this product's earlier finish chip and the lines this page wrote for it; what the visitor
   typed stays, and so do chips of other products. The same request again changes nothing. Before, choosing
   «Πληροφορίες» (Chrome) then gold left two chips and two lines.
2. **The generated lines end with a line break**, so that typing starts on a line of its own; before, typed text
   joined «…4400M111A».
3. **The chips name the product.** The page's chip reads «Fantini Nostromo 5002E013B+4400M111A», and a finish's
   «Fantini Nostromo 5002E013B+4400M111A · Matt British Gold PVD · 50 P6 E013B + 4400M111A», as the specification's
   acceptance case and the email say; they read «Nostromo» and «Matt British Gold PVD · 50 P6 E013B + 4400M111A». The
   band's title stays «Ρωτήστε για το Nostromo». For this, `views/enquiry-band.php` (shared, not pinned) takes an optional
   `chip`, the words of the page's chip where they are not the name the band asks about; the families that do not set
   it print the same bytes as before (checked on 146 pages).

The band's script has no call to remove a chip; the page presses the chip's own remove button, as a visitor would.

**Who.** The build session, on the orchestrating session's review, **awaiting the owner**.

## D-085 · 2026-12-15 · The title's second line is the type, and an arrangement only where siblings establish it

**Decided.** This replaces D-078. The `h1`'s second line is the record's `type` alone. The product's arrangement (its
first feature that names no number) is added after «·» only where the sibling logic of D-079 establishes it as what
distinguishes the product from its siblings of the same type: two or more certain lines of its family, each named by its
own arrangement. The variations table shows on the same condition, so a single line is said by the projection row only.
An arrangement not established stays a line of the specifications.

**What it gives.** On the 256 tap products: 6 carry an arrangement (Nostromo's wall mixers: «Με πλακέτα» 3, «Με ροζέτες»
3), and 6 a variations table. D-078 had added a feature on 121 products, 24 different ones: «Μόνο το εξωτερικό τμήμα»
44, «Χαμηλή περιεκτικότητα σε μόλυβδο» 15, «Ενσωματωμένο φίλτρο» 12, «Ανοίγει στο κρύο νερό» 7, and whole sentences.
Projection links are unchanged (10 products); Nostromo's two wall spouts keep their links and lose their one-row table.

**Who.** The build session, on the orchestrating session's review, **awaiting the owner**.

## D-084 · 2026-12-15 · The request band names a tap product and the product in a finish from its record

**Decided.** `inc/enquiry/site.php` asks the family (`afoideli_tp_enquiry_resolve()` in `inc/tap-product.php`) before
the tap collection's resolver, which until now named the products of a tap collection. For every tap product, those of
no collection included:

| The request names | Checked | The email reads |
| --- | --- | --- |
| The page | A published tap product at that address, in that language | «Fantini Nostromo 5002E013B+4400M111A» |
| The product in a finish, `?fin=<id>` | Exactly one `fin`, a finish of the record that is not `separate` or unavailable | «Fantini Nostromo 5002E013B+4400M111A · Matt British Gold PVD · 50 P6 E013B + 4400M111A» |

Any other query names nothing and the request is refused. The words are those the tap collection gave a model (D-054),
so a request from either page reads the same. A file request attaches the product in its finish and puts one line per
file in the visitor's message, as the proposal does; no `?doc=` on a product (the proposal's notes: "Do not use a
collection document parameter on a product").

**Checked.** On the test site, mail recorded and not sent: the pilot in Matt British Gold PVD with two files (Greek),
in Matt Copper PVD with two files (English), Treemme Aurelia's product with its files. Refused: an unknown finish, a
`fin` twice, `?doc=`. A tile product's article and a tap collection's file request named as before.

**Who.** The build session, **awaiting the owner**.

## D-083 · 2026-12-15 · The tap product's title, description and structured data

**Decided.** As the tile product sheet's (D-044), printed by the theme: the title `{Name} · {Collection} · {Brand} ·
Αφοί Δελή` (`· Afoi Deli`), «5002E013B+4400M111A · Nostromo · Fantini · Αφοί Δελή»; the description the record's
`summary` (223 of 256), else «{Name} · {Type} · {Collection} · {Brand}. {Projection label} {value}. Φινιρίσματα: …»;
`seo` overrides both (no tap record holds it). The canonical address without a query, `hreflang` el, en and x-default,
`og:image` the opening finish's own photograph else the product's own picture, `noindex` unless the stage is production
and the record is published without `flags`. JSON-LD: an `ItemPage` whose `mainEntity` is a `Product` (name, url,
`Brand`, `category` the type, image, a `description` only from `summary`) and a `BreadcrumbList`. No `Offer`, price,
availability, rating, GTIN, finish code or `ProductGroup`: a finish is a selection on one page, not a variant page.

**Not checked.** No structured-data validator could be reached; the JSON-LD of all 512 pages parses and was read
against the page.

**Who.** The build session, **awaiting the owner**.

## D-082 · 2026-12-15 · The opening finish, and the comparison's second side

**Decided.** Where the proposal opened on Chrome because it is the pilot's photographed finish, the rule is: the finish
whose own photograph is the product's card; else the first finish with a photograph of its own; else the first. A
valid `?fin=` opens on its finish from the server, without script; an unknown, unavailable or repeated one opens on the
opening finish with the notice. The comparison opens on the chosen finish and the next finish with a photograph of its
own, else the next finish (the proposal hard-coded Matt British Gold PVD, a record's value); reopening keeps the second
while it differs. A pane whose finish has no photograph shows the placeholder, never the product's other picture and
never the swatch in its place. The comparison is offered from two finishes on (242 products).

**Who.** The build session, **awaiting the owner**.

## D-081 · 2026-12-15 · Articles sold separately are listed under the parts, never a finish

**Decided.** A product's `finishes[]` entries with `separate` (Fima's other handles and rosettes, 53 products) are not
choices: they are listed under the parts, under the record's own group line («Για άλλη λαβή, παραγγέλνεται χωριστά ο
κωδικός F1420_ _»), each with its name and code. Each line of `scope.separate` stands under the pair of references, as
the record writes it. The proposal has none (the pilot holds none); its notes ask to "preserve separate, included and
pictured-only distinctions". The tile product sheet leaves such articles out (D-043, point 11); here they are the
handles a buyer chooses, so they are shown.

**Who.** The build session, **awaiting the owner**.

## D-080 · 2026-12-15 · A finish's mark is the middle of its code where every code of the product has three parts

**Decided.** The small mark under a swatch («02», «P6») is the middle part of the finish's reference where every finish
of the product prints its reference in three parts and those middle parts differ; else no mark. It shows on the 42
Nostromo products. The tap collection derives its marks across the collection (D-052); a product's page reads only its
own record.

**Who.** The build session, **awaiting the owner**.

## D-079 · 2026-12-15 · Which products are a tap's siblings by projection, and its variations

**Decided.** The proposal linked the pilot to five products by hand ("Afoi Deli can confirm sibling groupings ... Omit
the variations table on uncertain families"). The build reads them from the records, and shows nothing it cannot
support:

1. **A family**: published products of the same collection, printed type (`type.en`), key fact «Mounting» and built-in
   part (`scope.included`). **A line**: the products of a family with the same arrangement (D-078).
2. A line is **certain** when it holds two or more products, each with a spout projection, no two with the same one.
3. The projection row links the product's own certain line; the variations table shows every certain line of its
   family, the product's own first, one column per projection. A table of one unnamed line is not shown.
4. A link carries the chosen finish (`?fin=`) only where the sibling's record lists it.

Today 40 products show a projection, 10 of them with links: Nostromo's six wall mixers in two lines (plate,
rosettes), its two wall spouts with an integrated aerator (Z294, 8430; 8431 prints no such feature, so it is not in
their line) and Octo X's two built-in basin mixers (ZOX744, ZOX745). 8 show a table: the six wall mixers, and the two
wall spouts as one row named by their feature «Ενσωματωμένο φίλτρο». Nostromo's three deck spouts, two of them 18,5 cm,
are uncertain and get none.

**Who.** The build session, **awaiting the owner**: an editorial grouping of his own needs a field.

## D-078 · 2026-12-15 · A tap's arrangement is its first feature that names no number

**Decided.** The proposal's title line «Εντοιχιζόμενη μπαταρία νιπτήρα με ενιαία πλακέτα» and its row labels «Με ενιαία
πλακέτα», «Με ξεχωριστές ροζέτες» are its own wording. The page prints the record's `type` and, after «·», the product's
arrangement: its first `features[]` entry with no digit («Με πλακέτα», «Με ροζέτες»); a measure or a code
(«E013B+M111A - 20 cm», «h. 26,1 cm») is not one. The same words name the rows of the variations. The other features are
lines of the specifications. No Greek sentence is composed.

**Who.** The build session, **awaiting the owner**.

## D-077 · 2026-12-15 · The tap's picture is contained in its frame, for every maker

**Decided.** The proposal framed Fantini's pictures past their own white margins (`translate(-51%, -58.7%)`, Mokka's
offset and Matt White's white ground set by finish id). A template names no record and no finish value, so every tap
picture is contained in its frame with the system's 8% inset and multiplied onto the card ground
(`docs/rules/design.md`, isolated products). The frame keeps the proposal's sizes (3:2 on a phone; the 6.5 / 5.5
columns from 1051 px), so the mixer stands smaller than in the proposal, which the owner asked for: "I need the photo a
bit smaller, it's disproportional to the rest of the page".

**Who.** The build session, **awaiting the owner**.

## D-076 · 2026-12-15 · The path keeps the product's name

**Decided.** The proposal printed Fantini's full variant reference in the path («50P6E013B+4400M111A») and changed it
with the finish; no record holds it. The path's last item is the product's `name`, whatever the finish. Collecting the
full reference of each configuration is part of the finish collection rule (D-073, point 5).

**Who.** The build session, **awaiting the owner**.

## D-075 · 2026-12-15 · The pilot's ten finish photographs wait for the owner's computer

**Decided.** The proposal paired the pilot's ten other finishes with Fantini's photographs of the exact fitting, loaded
from Fantini's picture host for review (its notes, part 6). The build's machine cannot reach that host, and there is no
upload token here (none is asked for). So the records stay truthful: only Chrome has a photograph, and choosing another
finish on the pilot shows the placeholder, with the finish's name and reference. The template shows a finish's
photograph the moment its record names one. `scripts/finish-photos.ts` (with its test) adds a hand-kept product's
finish photographs from files named after the finishes; the steps for his computer are in
`docs/design/pages/TAP_PRODUCT.md`, "The pilot's ten finish photographs", as SensiTerre's were.

**Who.** The build session, **awaiting the owner**: he runs the steps, after looking at each picture.

## D-074 · 2026-12-15 · The tap product page is built from GPT's design, and the owner's three Greek terms are in the records

**Decided.**

1. **One template draws every product whose record has `category: taps`** (or, without one, whose collection has):
   256 products, at `/products/<slug>/` and `/en/products/<slug>/`. It takes over from the pack for Nostromo's 42 and
   from WordPress's plain post for the other 214. Every other product keeps the page it had. It joins the router as the
   other families do, through the filter `afoideli_family_route` (`afoideli_tp_family_route()`); `functions.php` loads
   `inc/tap-product.php`, and the router's comment names it. No locked file changed.
2. **The owner's terms** (D-073, point 5): «Φίλτρο» for the aerator, «Εντοιχισμένος μηχανισμός» for the built-in part,
   «Πλακέτα» for the plate. The Greek of a digested tap collection comes from its sidecar's glossary and copy; that of
   Fantini Nostromo and the hand-kept taps from their records. The digest cannot be run here (it reads the makers'
   pictures, which are not in the repository), so `scripts/tap-greek-terms.ts` changed both: the Greek strings of the
   four tap sidecars (Fima Slide 17, Fima Snap 2, Treemme Aurelia 1, Zucchetti Veloce 14) and the Greek half of every
   `{ el, en }` pair of the tap records: 180 strings in 108 files (104 records, 4 sidecars). The maker's English is
   unchanged. The built-in part changes gender with its article («ο εντοιχισμένος μηχανισμός παραγγέλνεται χωριστά»).
   Not changed: the mixer's own adjective («Εντοιχιζόμενη μπαταρία ντους»), «Εξωτερικό τμήμα», anything outside the
   taps. `node scripts/tap-greek-terms.ts --check` and its test keep them so.
3. **Not applied:** «Μηχανισμός ανάμειξης» for the cartridge and «Βαλβίδα νιπτήρα» for the waste, the proposal's
   suggestions, not his words. Asked of him.
4. **The finish collection rule** is in the draft lock's first part (`docs/locks/tap-product.md`) and in
   `scraping/README.md`, "Collecting a tap collection: every finish configuration".

**The owner's words.** As D-073: "Αερατερ = φιλτρο / Σωμα εντοιχισμου = εντοιχισμενος μηχανισμος / Πλακα = πλακετα"; "We
also need a rule to collect all configurations of finishes for the taps when we scrape collections."

**Who.** The owner asked for the build and the terms; the reach of the terms and the build are the session's,
**awaiting the owner**.

## D-073 · 2026-12-14 · The tap product page: GPT's design is approved by its merge, and its build starts

**Decided.**

1. **GPT's proposal is the tap product page's design.** The owner merged pull request #32, "Design: tap-product
   (GPT)", on 14 December 2026 at 23:20 Athens time, merge commit `4be3060`. Merging is the approval (step 1 of
   `docs/page-workflow.md`).
2. **The Gemini and the Claude proposals of D-069, point 4, are not made.** The session's reading, **awaiting the
   owner**: he merged one proposal before the other two existed and then asked for its build, so the comparison he
   planned is closed for this family. This replaces D-069, point 4, for `tap-product`; he can still ask either
   designer for a section.
3. **The pause of D-072, point 4, ends for this family.** The session's reading, **awaiting the owner**: he asked for
   the build himself. The overview he wanted is still his to hold, and no other family starts before he says so.
4. **The build of `tap-product` starts** on the branch `tap-product-build`, steps 2 to 6: every product whose record
   has `category: taps` (256 today), pilot `fantini-nostromo-5002e013b-4400m111a`.
5. **What he wrote on the design is carried into the build**, as the proposal's notes record it: the product
   photograph smaller; choosing a finish changes the photograph to that finish; the Greek terms «Φίλτρο» (aerator),
   «Εντοιχισμένος μηχανισμός» (the built-in part) and «Πλακέτα» (the plate); and a rule that a scrape of a tap
   collection collects every finish configuration the maker offers. The rule goes into this family's lock and
   `scraping/README.md` with the build.

**The owner's words.** On the design, as quoted at the top of the proposal's `NOTES.md`: "I need the photo a bit
smaller, it's disproportional to the rest of the page. Picking a color should change the photo of the tap as well with
is respective color. Need change of wording for the greek words of the technical details and characteristics of the
tap", "Αερατερ = φιλτρο / Σωμα εντοιχισμου = εντοιχισμενος μηχανισμος / Πλακα = πλακετα", "We also need a rule to
collect all configurations of finishes for the taps when we scrape collections." In the session at 23:20 Athens time:
"Ok faucet product build is merged." The session answered that what was merged is the design and asked "Do you want me
to start building the tap product page from GPT's design now?"; at 23:21: "Yes".

**Who.** The owner decided points 1, 4 and 5; points 2 and 3 are the session's readings.

## D-072 · 2026-12-14 · Each category is designed anew, except sanitary's data; what to collect is defined per category; a pause

**Decided.**

1. **Each category's pages are designed anew** (D-071): its category page and its product page, and its collection
   page, each a proposal of its own.
2. **Sanitary is the exception for its information.** Read as: its records are complete enough that its collection is
   not defined again before its pages are designed. The session's reading, **awaiting the owner**: whether sanitary's
   pages are also kept as the pack draws them today, or are designed anew with the information it already has, is his
   to say.
3. **What to collect is defined for each future category before it is designed**: the "What to collect" part of the
   family's lock (`docs/locks/TEMPLATE.md`, part 1), written ahead for that category, then the scraping, then the
   design. Tiles and taps already have it in their locks (D-037, D-047, D-058).
4. **A pause.** No new family is started now. The owner looks at the whole site in a separate session first, for an
   overview of where it stands.

**The owner's words.** "We will work anew for each peripheral product page and product category apart from sanitary
which is quite complete information wise. We will need to define what to scrape also for each future product category
we will design. But lets put a small pause after this and see where we stand overall. I will discuss it in another
session to give me a worlds eye view". He wrote it in the session on 14 December 2026 at 21:43 Athens time.

**Who.** The owner; the reading of point 2 is the session's.

## D-071 · 2026-12-14 · Every category has its own designs: its category page, collection page and product page

**Decided.** Each product category of `content/taxonomy/categories.json` gets page families of its own, each designed,
built and locked on its own: the category's page, its collection page and its product page, where the category has
such records. A family is named after its category and its kind: `tap-category`, `tap-collection`, `tap-product`.
Two families of tonight keep the names they were locked under: `tile-collection` and `product-sheet` (the tile product
page); renaming a locked family would reopen its lock for no change on the page. The shared parts (header, menu,
footer, the request band, the saved list) stay the theme's own and are not designed again per category.

**The owner's words.** "Every product and category should be in its own deisgn page imo". He wrote it in the session
on 14 December 2026 at 21:38 Athens time, after D-070.

**How it was read.** The session's reading, **awaiting the owner**: "every product and category" is read as each
category's product page and category page, and the collection page is included because tiles and taps already have
one each. A category without records of a kind gets no family for it until it has them: today mirrors, parquet and
natural materials hold a collection and no product, and enclosures nothing.

**What it means in numbers.** The records hold 13 categories with collections. In products: tiles 551, taps 256,
wall panels 88, sanitary 51, furniture 43, accessories 29, radiators 11, kitchens 9, wellness 4, shading 1. Built and
locked: the tile collection, the tile product page, the taps category and the tap collection. Next by his choice: the
tap product page (D-069, D-070). The order of the rest is his; the catalogue's size suggests the tiles category, then
wall panels, sanitary and furniture.

**Who.** The owner decided; the reading is the session's.

## D-070 · 2026-12-14 · The tap product sheet is a page family of its own, `tap-product`

**Decided.** D-069's fifth point is the owner's, no longer only the session's reading: the tap product sheet is a page
family of its own, `tap-product`, with its own proposal folder (`docs/design/proposals/tap-product/`), specification
and lock. The tile product sheet and its lock (D-041, D-047) stay as they are.

**The owner's words.** "Yes seperate sounds the best and it is more organised also". He wrote it in the session on
14 December 2026 at 21:36 Athens time, after the session explained that a second layout inside the locked tile product
sheet would reopen that lock, and that a family of its own leaves it untouched.

**Who.** The owner.

## D-069 · 2026-12-14 · The owner's answers on the taps, and three designers for the tap product sheet

**Decided.**

1. **The digest learns a model's designer and its built-in part** (open question 32): the key fact «Designer» on a
   tap product and `scope.included`, where the maker prints them, so that a tap collection digested later shows both
   on its models as Nostromo does. A change of the pipeline, built in a pull request of its own.
2. **Nostromo and Octo X are collected again** (open question 33), so that every tap collection comes by the tap
   collection lock's road (D-058). Octo X's configurator data comes with it.
3. **Treemme and Fima will probably be scraped again**, for their thin data (models without finishes, no finish
   swatches). His intention, said with "I think": not yet a decision.
4. **The tap product sheet is designed by three designers on separate branches, and he picks the best** (open
   question 24): GPT in Codex, Gemini in Antigravity and Claude, each a proposal on its own branch,
   `design/tap-product-gpt`, `design/tap-product-gemini`, `design/tap-product-claude`. He merges one and closes the
   others (step 1 of `docs/page-workflow.md`).
5. **The tap product sheet is a page family of its own, `tap-product`.** The session's reading, **awaiting the
   owner**: the tile product sheet draws tile products only (D-041) and is locked (D-047); a second layout inside it
   would change a locked family. A family of its own has its own proposal folder, specification and lock, and leaves
   the tile product sheet as it is.

**The owner's words.** At 21:26 Athens time on 14 December 2026, answering the session's questions in order: "Yes they
should / Yes collect / We will re scrape them I think / 24 merged", and "What do you mean decide its own oage type or
a second layout. All 3 will design in seperate branches and I will pick the best". "24 merged" is read as the tap
collection's lock, #28, which GitHub shows merged by him at 21:25 (`ae2319f`); the build #24 was merged at 21:09.

**Claude as a designer.** As in D-039, he asked for it, for this family. `CLAUDE.md` is not changed. Claude's
proposal is made by a session that does not build the family; if he picks it, the comparison of the built page with
the proposal (step 6) is made by a session that saw neither being made, or by a designer model (D-039, choice 4).

**Who.** The owner decided points 1, 2 and 4; point 3 is his intention; point 5 is the session's reading.

## D-068 · 2026-12-14 · The taps category page is approved as built, and is locked

**Decided.** The taps category page is approved as it was built: pull request #25, "Taps category page: built from
GPT's design", from the branch `tap-category-build`, merge commit `21e4a70`. The family's lock,
`docs/locks/tap-category.md`, is completed and pinned on this approval (step 7 of `docs/page-workflow.md`), as the
tile collection's was on D-037.

**The owner's words.** None about this merge. GitHub shows pull request #25 merged by him on 14 December 2026 at
18:04:49 UTC, 20:04 Athens time. He wrote no comment and no review on #25. Four minutes later, at 20:08 Athens time,
he wrote in the session "branches have conflicts, what does that mean, how to merge?": that is about pull requests
#23 (the product sheet) and #24 (the tap collection), which conflict with `main` since #25 was merged, not about
this page. The checks "Records and pipeline" and "Plugin and theme" passed on `main` at `21e4a70`.

**Why this family is locked first.** The three builds of D-040 were made at the same time, and `npm run check`
allows one draft lock on `main` at a time. He merged #25 before #23 and #24, so its lock comes first, and neither of
the other two is merged before this lock is.

**What the merge approved.** The page as built, with the points that #25 left to him as #25 described them. Its
section "What you still decide" began: "The build does what is written after each point until you say otherwise."
It listed:

1. the cards' facts (D-061);
2. the order and the uses' pictures (D-063);
3. the assistance band's two sentences (D-064);
4. the title, description and structured data (D-066);
5. the lock of a page with no records of its own (D-062);
6. the proposal's two questions: Collections stays the opening view, a typed code moves to Products;
7. the preview's imports (D-067).

He answered none of them in words. So none is decided by his words. Each stands because his merge approved the page
as built, and each stays his to change: by a new decision, then a new pin of the lock. The entries D-060 to D-067
that say **awaiting the owner** are not edited; this entry is what changed for them.

**The lock with no records of its own (D-062).** It is pinned as built: `records: null`, so its `fields`, `collect`
and `publish.requires` are empty, and its document names in words the record paths the page reads and what a
collector must supply for it. The lock check's code is not changed. Whether the check should learn a listing's kind
of lock, one that reads the records of a category without drawing their own pages, is asked of him (`docs/STATE.md`,
open questions, "The taps category").

**Who.** The owner, by his merge. How the merge was read is the lock session's.

## D-067 · 2026-12-14 · The preview also imports the tap collections and the taps of no collection

**Decided.** `blueprint.json` imports, after the collections of D-034 and D-038, the six tap collections with their
products (`--collection=` for each) and the 31 Zucchetti tap products that belong to no collection (one step,
`wp afd import --type=product --only=…`), so that `/categories/taps/` shows in a pull request's preview as on the test
site. The landing page stays the tile pilot; the category is opened by typing its address. This adds seven steps to
D-034's list. The preview takes longer to open; how much longer was not measured.

**Who.** The build session, **awaiting the owner**.

## D-066 · 2026-12-14 · The taps category's title, description and structured data

**Decided.** As the tile collection's (D-031), the theme prints the head of this family. The title is
`{Category} · Αφοί Δελή` (`· Afoi Deli` in English): «Μπαταρίες · Αφοί Δελή». The description is the page's sentence
without its links: «Οι Αφοί Δελή παρουσιάζουν συλλογές μπάνιου των Fantini, Fima, Treemme και Zucchetti.» The
canonical address is the page's own; `hreflang` names each language the category has a term in, and `x-default` the
Greek. `og:image` is the first collection's card. The JSON-LD is a `CollectionPage` whose `mainEntity` is an
`ItemList` of the collections the page opens on (name and address), and a `BreadcrumbList`; nothing sold, no codes.
`noindex` while the site's stage is not production. The products are not in the `ItemList`: the page opens on the
collections, and 256 entries would list what is behind a tab.

**Why.** The proposal asked for "translated category and company for title, a short description of the actual range"
and "one CollectionPage with a truthful ItemList of visible destinations". The category has no `seo` of its own to
override them.

**Who.** The build session, **awaiting the owner**.

## D-065 · 2026-12-14 · The field «Κωδικός ή φινίρισμα» searches what the records hold

**Decided.** Each product card carries, in `data-find`, its name, its key fact «Code», and each option's name in both
languages and its printed code, as the record holds them; the script compares them with the typed text with case,
accents, punctuation, symbols and spaces set aside. The proposal also searched Greek names it had added to options the
record names in English only (Fantini's «Matt Black» as «Μαύρο ματ»): those are not in the records and are not added,
so «Μαύρο ματ» finds the 34 products whose records name an option so (Snap's among them), and not Nostromo's. The options themselves are not in
the card's visible HTML: each product's page lists them.

**Who.** The build session, **awaiting the owner**.

## D-064 · 2026-12-14 · The taps category's assistance band is the site settings', as the pack holds them

**Decided.** The band under the lists prints the title and sentence the pack's own page of this category carries: the
site settings `assist.title` and `assist.body`, «[PLACEHOLDER] …» today, with «Κλείστε ραντεβού» to the contact page.
At the production stage a line still «[PLACEHOLDER] …» is left out (`docs/rules/content.md`). The proposal's two
sentences («Δείτε τα φινιρίσματα από κοντά» …) were its wording for those placeholders; they are not printed.

**Why.** They are site copy, not this family's labels, and the proposal says they fill the settings. WordPress does not
import `content/site/settings.json` (`docs/STATE.md`, "Known gaps"), so the settings reach the theme only through the
pack. If the owner approves the wording, it goes into the settings, and a road from the settings to the theme is a
change of its own.

**Who.** The build session, **awaiting the owner**.

## D-063 · 2026-12-14 · The order of the taps category, and the picture of each use

**Decided.** No field is added (the proposal's "Needs a field" is not decided). Collections stand by `order`, then the
maker's name, then their name. Products are grouped by collection, in the collections' order, then by maker for those
of no collection; inside a group by `order`, then the reference in natural order; and the page takes one of each group
in turn, so that the first rows mix every range and maker, as the proposal's opening view does. A use's shortcut shows
the first product with that use and a picture, through the groups in their order: today Nostromo's 5002E010B+4400M111A
and 5002E863B+4400M063A, Slide's F5803N1 and F5802. The proposal chose its four products and its order by hand
(5002E804F, F5819WX3, F3114/6N, ZOX379, the last a record with `flags`); no record holds that choice.

**Who.** The build session, **awaiting the owner**.

## D-062 · 2026-12-14 · The lock of a category page has no records of its own

**Decided.** The draft lock `docs/locks/tap-category.json` has `records: null`, so its `fields`, `collect` and
`publish.requires` are empty, and its document lists the paths the page reads in words. A category is an entry of
`content/taxonomy/categories.json`, not a record, and the lock check takes a lock's `records` as the records whose own
page the family draws, one layout for each type and category. Claiming the collection records of `taps` would stand
against the tap collection's lock, built at the same time. The layout files are claimed as for any family.

**Who.** The build session, **awaiting the owner**: whether the lock check should learn a listing's kind of lock is a
question for step 7.

## D-061 · 2026-12-14 · What the taps category's cards show where the proposal's lines are not in the records

**Decided.** The cards show what the records hold; the proposal's own lines are not taken.

1. **A collection's line** is its `summary`, whole. The proposal's shorter lines («Ορείχαλκος ή ανοξείδωτο ατσάλι AISI
   316/316 L») were its own edits, which its notes ask Afoi Deli to approve.
2. **A collection's second fact** is its key fact «Finishes» («11 φινιρίσματα»), else its key fact «Designer». The
   proposal counted finishes where the records do not state a number (Slide 6, Snap 13, Veloce 9, read from text or
   lists that mix decorations); a count of `colours` would give Veloce 27 and Aurelia 10 where its record withholds the
   number. So Slide, Snap, Veloce and Aurelia show their designer.
3. **A product's heading** is its key fact «Code», else its `name`, as the proposal's rule says («Treemme uses the code»).
4. **A product's facts** are «Προβολή <value>» from its key fact «Spout projection», and «N επιλογές» from the count of
   its `finishes`. The proposal wrote «φινιρίσματα» for some and «επιλογές» for others by collection, by reading which
   lists hold handles or decorations; no field says so, and «επιλογές» is true of every list. Treemme's products, with
   no options, show no fact (the proposal showed the collection's designer).

**Who.** The build session, **awaiting the owner**.

## D-060 · 2026-12-14 · The taps category page is built from GPT's design, through the pack's own road

**Decided.** The taps category, `/categories/taps/` and `/en/categories/taps/`, is drawn from the records of the
collections and products whose category is `taps`, by one template, in the way the tile collection is (D-030): the
router asks the family after the tile collection and before the pack, through a filter, `afoideli_family_route`, whose
answer names its own page builder, and the family builds a page record of the pack's shape that `views/pack-page.php`
prints. The filter's code lines in `inc/router.php` are the same as those of the product sheet's build (pull request
#23, open at the same time), so that the two join with only their comments to merge. It answers where the plugin is active and
the category has a term in the language; otherwise the pack's page stays. Other category pages keep the pack's.

**The owner's words.** "I need the product merge from the gpt suggestion for the single tile product, and the faucets
from the gpt as well merged. Afterwards we build the specific faucet layout product page anew in another session". He
wrote it on 14 December 2026 at 16:59 Athens time. After merging the designs and the state pull request #22, at 19:08:
"ok i merged, build those".

**How it was read.** "Build those" is the builds of the three merged designs, steps 2 to 6 of
`docs/page-workflow.md`; this entry is the taps category's. The tile product sheet and the tap collection were built at
the same time by two other sessions, each on its own branch.

**The build's choices, awaiting the owner.** Each is listed in the pull request.

1. **No in-page previews.** The proposal opened a dialog for each record outside the pilot because the pack had no
   page for it; its notes say to use the real addresses once they exist. In WordPress every collection and product has
   a page, so each card's name links to it, and the dialog, its fragments and «Προϊόντα συλλογής» are not built.
2. **The family's prefix is `tcat`** in classes, functions and files, where the proposal wrote `tc`, which is the tile
   collection's.
3. **A collection with no product on the page still shows** before any filter; the proposal hid it.
4. **The proposal's rule that framed Nostromo's photograph** (`object-position: 37%`) named a record; the template
   reads `media.card.position` instead, which no tap record holds today.

**Who.** The owner chose the design and asked for the build. The reading and the choices are the session's.

## D-058 · 2026-12-14 · The tap collection page is approved as built, and is locked

**Decided.** The tap collection page is approved as it was built: pull request #24, "Tap collection page: built from
GPT's design for every tap collection", from the branch `tap-collection-build`, merge commit `3efedc3`. The family's
lock, `docs/locks/tap-collection.md`, is completed and pinned on this approval (step 7 of `docs/page-workflow.md`), as
the tile collection's was on D-037, the taps category's on D-068 and the tile product sheet's on D-047. Its number is
in the range the tap collection was given, after the build's entries, D-050 to D-057. With it, all three designs of
D-040 are built and locked.

**The owner's words.** "merged". He wrote it in the session on 14 December 2026 at 21:09 Athens time. GitHub shows
pull request #24 merged by him at 19:09:32 UTC, 21:09 Athens time. He wrote no comment and no review on #24; its one
comment is the preview link the workflow posts. Before it, at 20:58, he wrote "27 merged", about the tile product
sheet's lock (D-047). Before he merged #24, the session had told him that merging it approves the page as built, and
that its open points (the models' order, Octo X's configurator, Treemme's and Fima's thin data, the designer credit)
stay his to change. The checks "Records and pipeline" and "Plugin and theme" passed on `main` at `3efedc3`.

**Before the merge.** The orchestrating session brought #24 up to `main` twice, after #25 and #26 and after #23 and
#27, and in doing so moved the family onto the router's filter `afoideli_family_route`
(`afoideli_tapcoll_family_route()` in `inc/tap-collection.php`), as D-050 says.

**What the merge approved.** The page as built, with the points that #24 left to him as #24 described them. Its
section "Questions for you" listed:

1. the opening models: each type in turn, or an order of his own, which needs `order` in the product records (D-051);
2. the designer credit, kept on each model, the collection's own not shown;
3. Zucchetti Octo X's configurator, not built: its data is not in the records (D-050);
4. Treemme Aurelia, whose models list no finish and print their code only as a key fact the design does not show, and
   Fima's and Treemme's finishes without pictures: collect them again, or leave them;
5. the differences from the proposal it listed, and D-050 to D-057.

He answered none of them in words. So none is decided by his words. Each stands because his merge approved the page
as built, and each stays his to change: by a new decision, then a new pin of the lock. The entries D-050 to D-057
that say **awaiting the owner** are not edited; this entry is what changed for them.

**What the lock corrected in the draft.** The draft's first part said that no tap collection had been digested and
that the six records were kept by hand, and its `collect` named the collector's `collection.colours[]`. Four of the
six, Fima Slide and Snap, Treemme Aurelia and Zucchetti Veloce, are made by the digest from `data/collected.json` and
`data/site.json` in `scraping/`; Fantini Nostromo and Zucchetti Octo X are kept by hand, as their records' `unknown`
says. A tap collection's finishes are collected as `collection.finishes[]`, with the sidecar's `options: "finishes"`
(Aurelia's from a document, through `printedFinishes`), and its models as `products[]`. The lock names that road, and
its `collect` lists the paths of the collection's finishes, of the products and of the three spec fields of `taps`
the page reads (mounting, spout projection, waste). No field the page reads, and no rule of the page, changed. The
digest could not be run end to end here: it reads the makers' pictures, and for Aurelia its catalogue's text, which
are not in the repository.

**What the lock found.** The digest writes a product's labelled specs onto the fields of `taps`, but puts the
collection's designer on the collection only and a product's parts as `scope.separate`, never `scope.included`. So a
model's designer and its built-in part show today on Nostromo's hand-kept records only, and a tap collection digested
later shows neither. Whether the digest should learn them is asked of him (`docs/STATE.md`, open questions).

**Who.** The owner, by his merge. How the merge was read, and the correction of the draft, are the lock session's.

## D-057 · 2026-12-14 · The preview link also imports two tap collections

**Decided.** `blueprint.json` imports `fantini-nostromo`, the tap collection's pilot, and `treemme-aurelia`, the tap
record that holds least, beside the collections of D-034 and D-038, so that a build's preview shows the tap collection
page drawn from its records. The preview still opens on the tile collection's pilot. Each import adds about nine
seconds (D-034).

**Who.** The build session, **awaiting the owner**.

## D-056 · 2026-12-14 · The tap collection's choices travel in the address with short keys

**Decided.** The finder's choices are kept in the page's own address with the site's short keys (D-036): `fin` a
finish's id, `typ` a type, `mnt` a mounting, `prj` a spout projection's key (the printed value in lower case, every other
run of characters one «-»: `20-cm`, `18-5-cm`), `cod` the code searched, cleaned of spaces, dots, «+», «-» and «/». The
proposal's notes wrote `finish`, `kind`, `mount`, `reach` and `ref`. Only the script reads them: the server sends the
same page, canonical to the address without a query. A model asked about from the page travels as its own page with
`?fin=` (D-054), which the enquiry's rules accept.

**Who.** The build session, **awaiting the owner**.

## D-055 · 2026-12-14 · What the build decided about the tap collection's look where the proposal did not

**Decided.** The family's sheet is the proposal's, rule for rule. Where a record holds what the pilot does not, the
build follows `docs/rules/design.md` and adds, each listed in the pull request:

1. A group of one or two models stands half wide beside the next from 1051 px. The proposal drew that for its two
   small groups by their names («Ντους», «Άλλα είδη»); the build reads it from the group's size.
2. Where no model of a collection lists a finish (Treemme Aurelia), the finishes stand as the list the page shows
   without script, disc and name side by side, and cannot be chosen.
3. A finish without a swatch picture (Fima Slide, Fima Snap, Treemme Aurelia, one of Zucchetti Veloce's) shows the
   theme's dot grid in its disc; the words «Εικόνα σε αναμονή» stay for screen readers only, the disc being too small to
   print them, and the finish's name stands beside or under it.
4. More photographs than the pilot's two: the thumbnails scroll within their row and the arrows keep their place; the
   caption bar wraps where a caption is long.
5. A model with no picture is a line of its name with its save button (the rule for collection pages by family).

**Who.** The build session, **awaiting the owner**.

## D-054 · 2026-12-14 · The request band answers a tap collection's page, its files and its models from the records

**Decided.** `inc/enquiry/site.php` asks the family (`afoideli_tapcoll_enquiry_resolve()` in `inc/tap-collection.php`)
after the tile collection's and before the pack. Four things are named from the records, in Greek, as the pack's words
are:

| The request names | Checked | The email reads |
| --- | --- | --- |
| The page | A published tap collection at that address | «Fantini Nostromo» |
| A file, `?doc=<key>` | A file of the record by the tile collection's key | «Fantini Nostromo · Κατάλογος (PDF)» |
| A model, `/products/<slug>` | A published product of that language whose collection is a published tap collection | «Fantini Nostromo 5002E013B+4400M111A» |
| A model in a finish, `/products/<slug>?fin=<id>` | The model's own `finishes[]` lists that finish | «Fantini Nostromo 5002E013B+4400M111A · Matt British Gold PVD · 50 P6 E013B + 4400M111A» |

Any other query is refused; nothing is repaired. A product of another family is not this family's to name: it goes to
the pack as before. Before this, only the pilot's page and its products could be named, from the pack; the five other
tap collections' pages could not, and a request from them was refused.

**Why a model's own page.** The proposal attaches the model's page and puts the finish and codes in the visitor's
message. The build also carries the finish in the attached address, so that the email names it from the record, not
only from text the visitor can change. The message line stays, as the proposal shows.

**Checked.** On the test site, mail recorded and not sent: a model in a finish (Nostromo, Greek), a file (Nostromo,
English), Treemme Aurelia's page, a model of Fima Slide in a finish: each sent and named as above. A finish a model
lacks, an unknown finish, a key twice, a stray key and an unknown file are refused. A tile collection's article and a
tile product are named as before.

**Who.** The build session, **awaiting the owner**.

## D-053 · 2026-12-14 · The tap collection's head tags and structured data

**Decided.** The theme prints them, as for the tile collection (D-031), and with the tile collection's own code: the
title `{Name} · {Brand} · Αφοί Δελή` (`· Afoi Deli`), the description (the summary, then the first fact where it is a
sentence), the canonical address, the language links, Open Graph, robots and the `CollectionPage` and `BreadcrumbList`
come from `afoideli_tc_head()` and `afoideli_tc_structured_data()`, called, not copied. The family adds one node: an
`ItemList` of its models, the page's `mainEntity`, each a `ListItem` with the model's name and its page's address, in the
order of the page. No `Product`, `Offer`, price, availability, rating, GTIN or finish code. The proposal's notes: "The
42 models are separate products".

**Not checked.** No structured-data validator could be reached from the build machine. The JSON-LD was parsed and read
against the page on all six records.

**Who.** The build session, **awaiting the owner**.

## D-052 · 2026-12-14 · What the tap collection page derives from the models' codes and pictures

**Decided.** Three things the proposal shows are not fields of a record; the build derives them, and shows nothing
where the records do not support them:

1. **A finish's mark** («02», «P6») under its swatch: where every model that lists the finish prints its code in
   three parts and the middle part is the same on all («50 P6 E013B», «42 P6 1806WF»). The proposal's notes say the
   marks "match the middle component of every corresponding product `finishes[].note`". Only Fantini's codes have that
   shape today; the other five collections show no mark.
2. **The finish the model photographs show** («Οι φωτογραφίες των μοντέλων δείχνουν το φινίρισμα Chrome.», and «Στη
   φωτογραφία · Chrome» in a model's details): the finish whose `image` points to the gallery picture that is the
   model's `media.card`. The line shows only where every model with a picture shows the same finish: Nostromo (Chrome),
   Octo X, Veloce; not Fima or Treemme, whose records do not say.
3. **Which finishes can be chosen:** a finish of the collection filters the models only where at least one model
   lists a finish; a model matches a finish only where its own `finishes[]` lists it. A model is never given the
   collection's whole palette.

**Who.** The build session, **awaiting the owner**.

## D-051 · 2026-12-14 · How the tap collection page groups, types and orders the models

**Decided.**

1. **Groups** by the product's first `use`: Νιπτήρας, Μπιντέ, Μπανιέρα, Ντους, Κουζίνα, in that order, then «Άλλα είδη»
   for a model with no use. The words are the site's (`site.collection.uses`).
2. **Type** (the first filter): within a group that holds both mixers and spouts, the model's form, read from the
   maker's printed English type («… mixer» before «… spout»: «Single lever basin mixer with high spout» is a mixer);
   otherwise the group. For Nostromo this gives the proposal's four values exactly: Μπαταρίες νιπτήρα, Στόμια νιπτήρα,
   Ντους, Άλλα είδη.
3. **Mounting**: the key fact «Mounting»; else the type where it names one («Ceiling-mount washbasin spout»), as the
   proposal reads the ceiling spout. «Built-in» and «Free standing» are not read as a mounting.
4. **Order of the cards**: no tap product holds `order`, and the build takes no order from the proposal, whose first
   eight were chosen by hand. Within a group, the printed types in turn, the type with the most models first, each type
   by name: the first eight cards are eight forms, the proposal's intent. An editorial order is the owner's (the
   proposal's question 1).
5. **The trail** leaves out the record's `sub`: for taps it is the maker's name, which the line above the name gives,
   and the proposal's trail, like the pack's, goes from «Μπαταρίες» to the name.

For Nostromo the type, mounting and projection of all 42 models equal those the proposal's page carries.

**Who.** The build session, **awaiting the owner**.

## D-050 · 2026-12-14 · The tap collection page is built from GPT's design, for every tap collection

**Decided.** One template draws every collection whose record has `category: taps`, at `/collections/<slug>/` and
`/en/collections/<slug>/`: today Fantini Nostromo, Fima Slide, Fima Snap, Treemme Aurelia, Zucchetti Octo X and
Zucchetti Veloce. It takes over from the pack for the pilot, Nostromo, and gives the other five the designed page in
place of a plain WordPress post. Tile collections keep their locked template; every other collection keeps the page it
has. A tap product keeps the page it has: the tap product sheet is designed later (D-040), and the models link to their
products' existing addresses.

**The owner's words.** On 14 December 2026 at 16:59 Athens time: "I need the product merge from the gpt suggestion for
the single tile product, and the faucets from the gpt as well merged. Afterwards we build the specific faucet layout
product page anew in another session". At 19:08 Athens time, after merging the designs and the state pull request #22:
"ok i merged, build those".

**How it was read.** "Build those" is the three merged designs, each built by its own session on its own branch, in
parallel: the product sheet, the tap category, and this one. This one is steps 2 to 6 of `docs/page-workflow.md`; its
lock (step 7) follows the owner's merge.

**The rule, by the records.** The family is the record's `category`, the field `docs/rules/design.md` names for the
collection pages by family ("taps … on the fittings layout"). All six tap records are `taps`, and every product of
them is a tap. 31 more tap products belong to no collection and are not this page's. The record's `sub` (the maker) plays no part.

**How it joins the theme.** As the tile collection (D-030): the router asks `afoideli_tapcoll_route()` after the tile
collection's and before the pack, and the hit names the function that builds its page record
(`afoideli_tapcoll_page()`), which `views/pack-page.php` prints. Two shared files changed for it: `inc/router.php`
(four lines: ask the second family; build a hit's page with the function it names) and `functions.php` (load the file).
When the taps category (#25, D-060) and the tile product sheet (#23, D-042) were merged first, the router already asked
the families through the filter `afoideli_family_route`; this family then joined it the same way
(`afoideli_tapcoll_family_route()`), and the router's own lines are theirs.
The family calls the tile collection's helpers (the trail, the head, the band's island, the file key); the locked file
`inc/tile-collection.php` did not change. The tile collections' pages, the homes, a product, the taps category and a
brand were compared byte for byte with the theme without this family: the same.

**Not built here.** Zucchetti Octo X's configurator: the standing decision of 2026-11-22 put it inside its collection
page, but its data (`prototype-data/octo-x.json` of the earlier build) is not in this repository's records, and Octo X
had no designed page in the pack. Its page shows its models as every tap collection does. For the owner.

**Who.** The owner chose the design and asked for the build. The reading and the build are the session's, **awaiting
the owner**.

## D-047 · 2026-12-14 · The tile product sheet is approved as built, and is locked

**Decided.** The product sheet for tile products is approved as it was built: pull request #23, "Product sheet: built
from GPT's design for tile products", from the branch `product-sheet-build`, merge commit `522bf20`. The family's
lock, `docs/locks/product-sheet.md`, is completed and pinned on this approval (step 7 of `docs/page-workflow.md`), as
the tile collection's was on D-037 and the taps category's on D-068. Its number follows the build's entries, D-041 to
D-046, in the range the product sheet was given.

**The owner's words.** "23 merged". He wrote it in the session on 14 December 2026 at 20:38 Athens time. GitHub shows
pull request #23 merged by him at 18:37:54 UTC, 20:37 Athens time. He wrote no comment and no review on #23; its one
comment is the preview link the workflow posts. Before it, at 20:32, he wrote "ok taps lock done", about the taps
category's lock, pull request #26, merged at 20:31 (D-068). Earlier that evening, before he merged #23, the session
had told him that merging #23 approves the page as built, and that its open questions (the 30 cm guides, «cm» on tile
sizes, the search title) stay his to change. The checks "Records and pipeline" and "Plugin and theme" passed on `main`
at `522bf20`.

**What the merge approved.** The page as built, with the points that #23 left to him as #23 described them. Its
section "What you still decide" began: "the build does what is written until you say otherwise". It listed:

1. the size guides and the close framing, built for the pilot only as the lock's one slot (D-046): keep the slot, add
   a "reviewed front view" field, or drop the guides;
2. «cm» on sizes: 394 of 519 product size rows store no unit, shown as stored;
3. the title and description patterns and the structured data (D-044);
4. the build's choices (D-043): the finishes' order, a finish with no photograph showing the product's own picture,
   the product's own files not listed;
5. how it joins the router (D-042): the filter `afoideli_family_route`.

He answered none of them in words. So none is decided by his words. Each stands because his merge approved the page
as built, and each stays his to change: by a new decision, then a new pin of the lock. The entries D-041 to D-046 that
say **awaiting the owner** are not edited; this entry is what changed for them.

**The slot (D-046).** The lock keeps its one declared exception, `florim-sensiterre-modulo-listello`, in
`layout.slots` and in `AFOIDELI_PS_REVIEWED` of `inc/product-sheet.php`: its four front views were reviewed by the
designer, so they are framed past the studio margin with the size guides. It goes when he decides a field for a
reviewed front view, or that the guides go.

**What the lock corrected in the draft.** The draft's first part named only the collector's `products[]` road. The
pilot and about 509 of the 551 tile products come from the decor rows of the collection (`collection.decors[]`),
grouped into products by the sidecar's `decorProducts` (`scripts/lib/digest/decor-products.ts`); about 42 come from
`products[]` with the sidecar's `products`. The lock names both roads and lists the paths of each in `collect`. No
field the page reads, and no rule of the page, changed.

**Who.** The owner, by his merge. How the merge was read, and the correction of the draft, are the lock session's.

## D-046 · 2026-12-14 · The product's picture is contained; the pilot's reviewed front views keep the proposal's frame

**Decided.** On the tile product sheet the product's picture is contained in its frame with the system's 8% inset, as
`docs/rules/design.md` says of isolated products ("contained … and never cropped"). The pilot, Modulo listello, is the
lock's one slot (`layout.slots`): its four front views are framed as the approved proposal frames them, enlarged past
their empty studio margin, with the two size guides beside the piece, whose text is the first size's two sides with
«cm».

**Why.** The proposal enlarges the pilot's four pictures to 165% of the frame to cut their studio margin and draws
«30 cm» guides, and its notes say this holds only for pictures someone has reviewed: "Without that review, contain the
picture with the usual inset, skip the guides". No field of the record says that a picture was reviewed, and its
"Questions for the owner" ask whether the guides appear. As with the tile collection's unanswered questions (D-027),
the pilot is built as drawn; every other product follows the notes and the design rule. A template names no record, so
the pilot is named as a slot of the lock, the exception `docs/locks/README.md` allows.

**For the owner.** Either a field (a reviewed front view, its visible bounds) is added to the product's pictures and
the slot goes, or the guides go and the pilot is contained like the rest. The unit: the record stores «30x30» with no
unit; the guides add «cm», the unit Florim's collection tables print; the facts table shows «30x30» as stored, where the
proposal wrote «30x30 cm».

**Who.** The build session, **awaiting the owner**.

## D-045 · 2026-12-14 · The request band answers a tile product's page from its record

**Decided.** When an enquiry names a tile product's page, `inc/enquiry/site.php` asks the family
(`afoideli_ps_enquiry_resolve()` in `inc/product-sheet.php`) after the tile collection and before the pack:

| The request names | Checked | The email reads |
| --- | --- | --- |
| The page, in either language | A published tile product at that address | «Florim Modulo listello», as the pack named it |
| A chosen article, `?cod=<code>` | Exactly one `cod`, and a finish of the product has that code | «Florim Modulo listello · Mattone · 30x30 · 9 mm · Ματ · 781829» |

Any other query names nothing and the request is refused. The page attaches the article only when the visitor asks for
samples, once, as the proposal does. The short key `cod` is the site's (D-036).

**Checked.** On the test site a request from the Greek and the English pilot with 781830 was sent and the mail named
the article in words; a wrong code and a repeated `cod` were refused.

**Who.** The build session, **awaiting the owner**.

## D-044 · 2026-12-14 · The theme prints the tile product's head tags and structured data

**Decided.** As for the tile collection (D-031), the theme prints the product sheet's title, description, canonical
address, the links to the other language, Open Graph, robots and structured data, built in `inc/product-sheet.php` and
printed by `inc/head.php`. The head does not change with `?cod=`: a selection is the same page.

- **Title:** `{Name} · {Collection} · {Brand} · Αφοί Δελή` (`· Afoi Deli`); `seo.title` overrides it. The collection is
  in it because a product's name alone («Step», «Skirting board») says little.
- **Description:** the record's `summary` where it has one (9 of 551); else a line of what the page shows:
  «Modulo listello · Διακοσμητικό · SensiTerre · Florim. 30x30 · 9 mm · Ματ. Χρώματα: Rosato, Mattone, Amaranto,
  Carbone.» `seo.description` overrides it. No sentence is composed, so no Greek grammar is guessed.
- **Structured data:** an `ItemPage` whose `mainEntity` is a `Product` (name, url, `brand` as a `Brand`, `category` the
  type, `image`, a `description` only from `summary`), and a `BreadcrumbList`. No `Offer`, price, availability, rating,
  GTIN, article code or `ProductGroup` (`docs/design/SEO_MEDIA.md`: "Individual product: Product information matching the
  visible identity"; "Do not invent prices, offers…"). A `Product` with no offer is not eligible for Google's product
  snippets, and Search Console may say so.
- **Social picture:** the first article's photograph, else the product's own picture.

**Not checked.** No structured-data validator could be reached. The JSON-LD of all 1,102 pages parses and was read
against the page.

**Who.** The build session, **awaiting the owner** (open question 8).

## D-043 · 2026-12-14 · The tile product sheet where a record holds more, or less, than the pilot

**Decided.** The template builds what the proposal draws on Modulo listello and settles what the proposal leaves open
by the proposal's own notes ("How the sheet adapts") and `docs/rules/design.md`. Each is the build's, **awaiting the
owner**, and listed in the pull request:

1. **The order of the finishes** is the collection's `colours[]` order for finishes whose id is a colour's, then the
   record's order (the notes: "Follow the collection's `colours[]` order"). The record lists them alphabetically.
2. **A finish's code** is the first row of `formats` that holds one for it; that row gives its size and thickness. Where
   rows differ (7 products), the facts table has one row each.
3. **The first article** is the one the collection's lead photograph names, where it names exactly one of the
   product's; else the first finish with a code; else the first finish. A valid `?cod=` wins; an unknown or repeated
   one shows the notice, from the server and from the script.
4. **A finish without its own photograph** shows the product's own picture (the first `gallery` picture no finish
   names, else the card), never another finish's; else the placeholder.
5. **A finish without a code** (9 products) shows no code and puts no `?cod=` in the address; the saved list and the
   request then carry the model.
6. **A product without finishes** (33) shows no chooser, no readout and no previous or next in the viewer.
7. **A surface per finish** (`finishes[].group`, 139 products) is shown under the finish's name and in the readout.
8. **Key facts that are neither size, thickness nor surface** (9 products) are a second table, label and value, under
   the facts.
9. **The record's `summary`** (9 products) stands under the title.
10. **A product's own `downloads`** (8 products, the collection's files on request under shorter names) are not
    listed: «Αρχεία συλλογής» leads to the collection's.
11. **An article sold separately** (`finishes[].separate`) is not a finish. No tile product has one today.
12. **Unavailable and unknown finishes** are marked «Δεν διατίθεται» (and cannot be chosen) and «Κατόπιν ερωτήματος».
    None today.
13. **The room's links:** this product's own articles first, then the others in the maker's order; a row with no code,
    or a code the records do not hold, is left out. An article of the collection is named «SensiTerre · Sabbia» and its
    line takes the collection table's surface («Matte - R10 + PTV»).

`assets/js/product-sheet.js` is the port of the proposal's `proposal.js` to the template's markup, loaded on this
family's pages only (the filter `afoideli_page_scripts`).

## D-042 · 2026-12-14 · The tile product sheet takes over from the pack through a filter of the router

**Decided.** The router asks the families built from the records before the pack through one filter,
`afoideli_family_route`, after the tile collection (`inc/router.php`, two lines). A family's answer carries its own
page builder in `page`; the tile collection's, which carries none, is built as before. The tile product sheet
(`inc/product-sheet.php`, loaded by `functions.php`) answers `/products/<slug>/` where the plugin holds a published
tile product with that slug, in the languages it is published in; it builds a page record of the pack's shape, as the
tile collection does (D-030), so the head, the scripts, the JSON blocks, the language links and the form posted
without scripts keep their one road. The 11 SensiTerre products leave the pack's sheet; the other 540 tile products
leave WordPress's plain post.

**Why a filter.** The other families being built at the same time (the tap collection, the tap category) can join the
router the same way without changing the line again. The tile collection's files, which are locked, are only called.

**Who.** The build session, **awaiting the owner**.

## D-041 · 2026-12-14 · The product sheet as built draws tile products

**Decided.** The product sheet built from GPT's proposal (#16, D-040) draws every product whose record's `category`,
or else its collection's `category`, is `tiles`: 551 of the 1,043 product records today, in 124 collections. Every
other product keeps the page it has: the pack's sheet for those of the pilot collections, WordPress's own post for the
rest. A tap product's sheet is designed anew, in a session of its own.

**The owner's words.** At 16:59 Athens time on 14 December 2026: "I need the product merge from the gpt suggestion for
the single tile product, and the faucets from the gpt as well merged. Afterwards we build the specific faucet layout
product page anew in another session". At 19:08, after merging the designs and the state pull request #22: "ok i
merged, build those".

**How it was read.** "The single tile product" is a product of the `tiles` category. The rule reads the product's own
`category` first, as `docs/locks/README.md` says ("A product without a category of its own takes its collection's").
Today all 551 have their own and it equals their collection's. The family is named `product-sheet`, as the proposal's
folder; its lock is `docs/locks/product-sheet.md`, for `product` records of `tiles`, so that a tap product sheet can be
a lock of its own for `taps`.

**Who.** The owner asked; the reading is the build session's, **awaiting the owner**.

## D-040 · 2026-12-14 · GPT's designs for the tile product sheet, the tap collection and the tap category

**Decided.** The owner chose GPT's proposals for three page families, and a build session merged them on his
instruction: the product sheet (#16, merge commit `b793651`), the tap collection (#17, `761ff0d`) and the tap category
(#20, `c291e0f`). The proposals that wrote the same folders were closed: Claude's product sheet (#18, D-039) and
Gemini's tap category (#21). The product sheet as merged is for tile products. A tap product's sheet is designed anew,
in a session of its own.

**The owner's words.** "I need the product merge from the gpt suggestion for the single tile product, and the faucets
from the gpt as well merged. Afterwards we build the specific faucet layout product page anew in another session". He
wrote it in the session on 14 December 2026 at 16:59 Athens time.

**How it was read.** The reading is the session's, **awaiting the owner**.

- **"The gpt suggestion for the single tile product"** is #16, GPT's product sheet, drawn on Modulo listello. Its
  build draws tile products. Until a tap product sheet is built, a tap product keeps the page it has.
- **"The faucets from the gpt"** is both of GPT's tap proposals: the tap collection (#17) and the tap category (#20).
  Gemini's tap category (#21) wrote the same folder as #20 and was closed.
- **"The specific faucet layout product page"** is a page family still to be designed, step 1 of
  `docs/page-workflow.md`. Its name and its designer are his to fix (open question 24). "We build … anew" is not read
  as a change of who designs (D-019).
- **D-039's question is answered:** GPT's product sheet. Whether Claude designs again is not; `CLAUDE.md` is
  unchanged.

**Who.** The owner chose. The session merged and closed the pull requests on his instruction, and the reading is its.

## D-039 · 2026-12-14 · The owner asked Claude for a product sheet proposal of its own, beside GPT's

**Decided.** For the product sheet, Claude also made a design proposal, because the owner asked for one. It stands
beside GPT's proposal (pull request #16) as a second design pull request for the same family: #18,
"Design: product-sheet (Claude)", branch `design/product-sheet-claude`. He merges one of the two and closes the
other, as step 1 of `docs/page-workflow.md` says of two proposals. Nothing else of D-019 changes: `CLAUDE.md` still
says that Claude does not design a page family, and that holds for every family he has not asked this for.

**The owner's words.** "I asked gpt to design a product page now. Make a suggestion yourself". He wrote it in the
session on 14 December 2026 at 01:36 Athens time, from his phone.

**How it was read.** The reading is the session's, **awaiting the owner**.

- **"A suggestion"** is read as a proposal in the designers' form, so that the two can be compared like with like and
  either can be built by the same seven steps: the folder `docs/design/proposals/product-sheet/`, the page in Greek
  and in English on its example's own content, the styles it adds, screenshots and `NOTES.md` in the designers'
  outline. `AGENTS.md` was read to know that form. It was not followed as the session's rules: those stayed
  `CLAUDE.md`, and the design rules of `docs/rules/` bound the design.
- **The example page** is `/products/florim-sensiterre-step/`, with `/products/fantini-nostromo-42021804f/` as the
  product of another kind: the two pages an earlier session suggested for this family on 13 December 2026. GPT's
  proposal is drawn on another product, Modulo listello, which it chose itself: as its notes quote him, he had asked
  it "@GitHub what should the next design piece be? Work in a branch". So the two proposals do not show the same
  page.
- **Asked once, for this family.** It is not read as a change of who designs. If he wants Claude to design other
  families, that is his to say, and `CLAUDE.md` changes then, on his instruction.

**The session's choices, awaiting the owner.**

1. **Made without reading GPT's proposal.** The session opened pull request #16 only after its own proposal was
   committed and pushed (`c353b29`), to tell him where the two differ. The builder of the pages was told not to open
   it at all.
2. **Four records, not two.** Beside the two example pages the proposal draws a tile decor
   (`florim-sensiterre-intreccio`, Greek only) and a washbasin (`ceramica-cielo-itaca-oval-washbasin`, Greek only),
   because a count of the 1,043 product records showed kinds the two examples do not hold: a photograph for every
   option (432 products), more than twelve options (141), several pictures (481), related products (111).
3. **The names** follow the designers': the branch `design/product-sheet-claude`, the title
   `Design: product-sheet (Claude)`. The pull request changes only the proposal's folder, as the
   `Design pull request` check asks of any design.
4. **If he merges Claude's proposal**, its build is still Claude's by the workflow, and then one model has both
   designed and built the page. The build's comparison of the page with the proposal (step 6) should then be made by
   a session that saw neither being made, or by a designer model under `AGENTS.md`, "Code Review Rules".

**Who.** The owner asked. The reading and the choices are the session's. The proposal was designed in the session
(Claude Fable 5.2), built to its brief by a Claude Opus session, and the records were counted by a Claude Sonnet
session.

## D-038 · 2026-12-14 · The tile's picture follows the selection, on every screen

**Decided.** On a tile collection's page the picture of the chosen tile changes with the choice, on a phone as on a
wide screen: with the base colour and the texture, and with the surface of the chosen article where the record
holds a picture of that colour in that surface. It is a rule of the family's one template, so it holds on every
tile collection, and a collection added later gets it from what its record holds, with no template work. This
changes a locked family, so the lock is pinned again on this entry.

**The owner's words.** "We need a feature for the sensi terre collection. When selecting grana/rigatini etc i need
the photos to also switch. In general just like a configurator of the very tiles of each collection in the future as
well when those are available of course". He wrote it in the session on 14 December 2026 at 00:14 Athens time, from
his phone.

**How it was read.** The reading is the session's, **awaiting the owner**.

- **Where nothing switched.** He did not say which screen he was looking at. The page as locked changes the material
  picture with the texture only from 761 px, where it stands beside the tables. Below that it shows no such picture:
  the six slabs keep each base colour's first swatch, the textures are round swatches of 44 px, and «Λεπτομέρεια»
  opens the picture on request. The evening before, he had been given the link that opens the site on a phone. So the
  change that answers his words is the phone's.
- **"The photos"** are read as the pictures of the tile itself, by his words "a configurator of the very tiles". The
  room photographs do not follow the selection: the pilot holds two, both of Sabbia, and its other 49 are not in
  the record yet. If he meant those too, it is a later step.
- **"When those are available"** is read as: a page shows what its record holds, and nothing is asked of a
  collection that holds less. Of the 147 tile records with colours, 146 hold a swatch for each colour. Six also hold
  a picture of a colour in a surface that is not the colour's swatch (`material`, which the page did not read
  before): four of them with article codes to choose, Sant'Agostino Lunaris, Kronos Le Reverse, Nativa and Pierre
  Vive. The other two, Mutina Din and Faces & Figures, have no code, so no surface can be chosen on their pages and
  their picture follows the colour only.
- **Not built: a picture for each article.** Florim's page shows a picture of its own for 108 of the 120 articles
  of SensiTerre's size tables (for none of the twelve hexagons), so that a 30x60 cm tile, a 15x30 cm tavella and a
  120x240 cm slab each show as themselves; the record holds 16 of them, one for each colour. That needs a new record
  field, the digest, and those pictures collected and uploaded from his computer for every collection that is to
  have them. It is his to decide, and is asked in the pull request.

**The session's choices, awaiting the owner.** Each is listed in the pull request.

1. **On a phone the picture stands between the palette and the chosen colour's heading**, above the textures, so
   that a tap on a base colour or on a texture changes the picture next to it. It takes the content's full width and
   is never taller than half the screen: the approved 4:5 frame where that is no taller than half the screen, and a
   flatter one where it is (354 × 422 px on a screen of 390 × 844 px, a wide band from 600 to 760 px). From 761 px it
   stays where the approved design has it.
2. **«Λεπτομέρεια» goes.** The approved design shows that link only where the picture has no room, and makes the
   picture itself the link that opens it whole where it stands. The picture now stands at every width.
3. **Which picture.** The record's picture of the chosen colour in the chosen article's surface
   (`material.<colour>.<surface>.src`); else the colour's swatch; else the placeholder. Its alternative text names
   the surface where the picture is the surface's own.
4. **While a picture loads**, its frame shows its ground and never the tile chosen before under the new name.
5. **The saved list** carries the picture the page shows for the article.
6. **The preview** of a pull request also imports Sant'Agostino Lunaris, a collection whose picture changes with the
   surface. This adds one collection to the list of D-034.

**Built and pinned.** Pull request #15, branch `tile-collection-picture`. The four files of the template, the
specification and the lock's document changed, so the lock is pinned as version 2 on this entry. The record schema,
the records and the plugin did not change: `material` was in the schema and in 77 tile records already.

**Who.** The owner asked for the behaviour. The reading and the six choices are the session's. The template was built
by a Claude Opus session to the session's brief, and checked by a separate session that had not seen it built.

## D-037 · 2026-12-13 · The tile collection page is approved as built, and is locked

**Decided.** The tile collection page is approved as it was built: pull request #12, "Tile collection page: built
from GPT's design for every tile collection", from the branch `tile-collection-build`, merge commit `1fc9af4`. The
family's lock, `docs/locks/tile-collection.md`, is completed and pinned on this approval (step 7 of
`docs/page-workflow.md`).

**The owner's words.** "Ok i merged the last pull request". He wrote it in the session at 21:06 Athens time on
13 December 2026. GitHub shows pull request #12 merged by him at that minute (19:06:39 UTC). He named no number; the
pull request merged at that minute is #12, and that is how it was read. He wrote no comment and no review on #12. The
check workflow on `main` at `1fc9af4` passed. Pull request #9, Gemini's proposal, is closed without being merged.

**What he had seen.** He wrote those words in a new chat. The session of his other chat, which built the page,
recorded this in pull request #13: four minutes before the merge, at 21:02 Athens time, he wrote there "Playground
preview does not work in my phone by the way". He had the pull request's description and the screenshots that
session sent him, GPT's design beside the built page at 1440 px and at 390 px. He had not opened the preview on his
phone; whether he opened it on a computer is not known. So the merge approves a page he had seen as screenshots.

**Two pull requests wrote this entry.** #13 and #14 were opened nine seconds apart, by those two sessions, for this
one step, and each holds a D-037. He merges one and closes the other; only the merged one's entry stands.

**What the merge approved.** The page as built, with the points that #12 left to him as #12 described them. Its
section "What you still decide" began: "The build does what is written after each point until you say otherwise."
It listed:

1. the title and description patterns;
2. the caption under the photograph;
3. the opening sentence;
4. the order of the product cards;
5. the heading «Διακοσμητικά και ειδικά τεμάχια»;
6. the structured-data type;
7. the short names in the address (D-036);
8. the shape of the new record fields (D-028, D-029);
9. the build's choices in D-030 to D-035.

He answered none of them in words. So none of them is decided by his words. Each stands because his merge approved
the page as built, and each stays his to change: by a new decision, then a new pin of the lock. The entries that say
**awaiting the owner** are not edited; this entry is what changed for them.

**Who.** The owner, by his merge. How the merge was read is the build session's.

## D-036 · 2026-12-13 · A selection's address uses the site's short keys

**Decided.** The tile collection's addresses follow the site's rule for a selection's address: keys of one to three
letters, values of letters, digits, `.`, `_` and `-` (`inc/enquiry/rules.php`). The same address is used on the page,
in the language links, in the saved list and in a request:

- an article: `col`, `sur`, `cod`;
- a question about a cell with no code: `col`, `sur`, `siz`, `thk`;
- the comparison's filter alone: `siz`;
- a file: `doc`.

`siz` and `thk` carry a key the server makes from the printed size and the English printed thickness (lower case,
every run of other characters than `a`–`z`, `0`–`9` and `.` made one `-`) and prints into the page; the script never
makes one. The server turns a key back into exactly one row of that surface, or refuses. A file's key is the key of
its English label. This replaces, in D-032 and D-033, the names `code`, `size`, `thickness` and `document` and the
"Blocked" part of D-033: requests for an article, a question and a file now send.

**Why.** The rules are a line-for-line port of the earlier site's, and their twin in the form's script is generated
and cannot be rebuilt here, so they stay as they are. The pack's selections and the configurators already use short
keys (`col`, `sur`, `t`, `c`, `cc`, `cf`, `a`). The long names came from the proposal's notes, which did not know the
rule.

**Checked.** Over the 1,126 rows of the 148 tile records: no surface has two rows with the same two keys, no key is
empty or longer than 60 characters, and every colour id, surface id, article code and file key fits the rule. On the
test site, a chosen article, a question and a file were sent from the Greek and the English page and reached the mail;
a code of another colour, a selection without a code, a question on a cell that has a code, an unknown file and an
address with an extra key were refused.

**Who.** The coordinating session decided it; recorded as the session's, **awaiting the owner**.

## D-035 · 2026-12-13 · The plugin gives Polylang the model's names without their labels

**Decided.** Polylang asks the plugin which post types and taxonomies it translates while plugins load, before
WordPress's `init`. The plugin answered by building the types' labels, which loads the `afoideli` translations too
early: WordPress 6.7 and later then write a notice to the debug log on every request. The two Polylang filters now read
plain name lists (`afoideli_post_type_names()`, `afoideli_taxonomy_names()`), and on a site with `WP_DEBUG` the plugin
says so in the log if those lists ever drift from the labelled ones.

**Checked.** On the test site: ten pages in both languages are the same bytes before and after; the debug log stays
empty; `wp afd import` reports 0 created, 0 updated, 0 failed twice; `wp afd verify` passes. The notice was there
before the tile collection's branch; it came from the plugin, not the theme.

**Who.** The build session, **awaiting the owner**.

## D-034 · 2026-12-13 · The preview link shows pages printed from the records

**Decided.** `blueprint.json` now builds, in WordPress Playground, a site with the records: it writes `content/` and
`schema/` from the branch, installs Polylang and the plugin, runs `wp afd setup`, imports five collections and installs
the theme. The link opens on the pilot, `/collections/florim-sensiterre/`. The five: the pilot, the three sparse
records of the specification (`kronos-crush`, `kronos-talco`, `kronos-giant`) and `florim-i-filati` (34 colours, the
most of any tile collection). `.github/workflows/preview.yml` puts the pull request's branch into every reference to
this repository (records, plugin and theme), and also imports the collections the pull request adds or changes, at
most five, so that a newly collected supplier can be looked at. The comment lists the pages it imported.

**Why five more at most.** Each import adds about nine seconds. The preview opens in about a minute with the five above
and in about two minutes with five more (tried on 13 December 2026). The comment says how many changed collections
were left out.

**Who.** The owner asked to see pages of newly collected suppliers; the shape and the numbers are the build session's,
**awaiting the owner**.

## D-033 · 2026-12-13 · The request band answers a tile collection's page from its record

**Decided.** When an enquiry names a tile collection's page, `inc/enquiry/site.php` asks the family
(`afoideli_tc_enquiry_resolve()` in `inc/tile-collection.php`) before the pack. Four things are named from the record,
in Greek, as the pack's words are:

| The request names | Checked | The email reads |
| --- | --- | --- |
| The page, in either language | A published tile collection at that address | «Florim SensiTerre» |
| A chosen article, `?col&sur&code` | The three together name one cell, as the page checks them | «Florim SensiTerre · Sabbia · Grana · Smart In&Out - R11 + PTV · 60x120 cm · 20 mm · 781549» |
| A question, `?col&sur&size&thickness` | A row the tables show, in that surface, where that colour has no code | «Florim SensiTerre · Carbone Grana · Smart In&Out - R11 + PTV · 60x120 cm · 20 mm · Ρωτήστε μας» |
| A file, `?document=<key>` | A file of the record by its key | «Florim SensiTerre · Κατάλογος SensiTerre (PDF)» |

Any other query on such a page names nothing and the request is refused; nothing is repaired. Old saved-list items of
the pack (`?col&sur` without a code) are refused too.

**Blocked, for the owner.** The enquiry's rules (`inc/enquiry/rules.php`, ported from the Node site; the form's own copy
is the generated `assets/js/gen/enquiry.js`) accept an attached item's address only with keys of one to three letters
and values of letters, digits, `.`, `_` and `-`. `code`, `size`, `thickness` and `document` are longer, and a size
holds a space. So today the server refuses, whole, any request that carries a chosen article, a question or a file:
the visitor sees «Το αίτημα δεν στάλθηκε». The page itself sends. The rules were left as they are, as the brief said.
Two ways out, for the owner: widen the grammar of an attached item's address in both copies of the rules, or give
these requests short keys of their own (for example `?col&sur&art`), which the specification's addresses would then
not use. Until he chooses, the build stops there.

**Who.** The build session, **awaiting the owner**.

## D-032 · 2026-12-13 · The tile collection page's script

**Decided.** `assets/js/tile-collection.js` is the port of the proposal's `proposal.js` to the template's markup,
loaded only on this family, after the theme's scripts (the filter `afoideli_page_scripts`). It reads what the server
sent and holds no word or number of its own. Where a record holds less than the pilot, it does what the proposal did
not have to decide. Each is the build's, **awaiting the owner**:

1. A colour with no code at all (Kronos Giant's row of questions) shows its row of «Ρωτήστε μας» in the one-colour
   view, and no selection line.
2. Without a first selection (no codes), «Επαναφορά» returns to the colour the page opened on.
3. `?size=` matches a size whatever the space in it: the records print sizes with a non-breaking space.
4. After any change the language links carry the selection (`…?col=…&sur=…&code=…#range`).
5. A photograph's caption naming an article of this collection sets the tables to it and moves to «Μεγέθη και
   κωδικοί»; the caption under the photographs follows the current photograph, in the row and in the viewer.
6. «Ρωτήστε μας» and «Ζητήστε το PDF» stay on the page and open the request band with their chip; without script they
   remain real addresses.
7. The chips read as the proposal's: «Florim SensiTerre · <the selection line>» for an article, «SensiTerre · <the
   cell> ?» for a question, «SensiTerre · <the file>» for a file.

**Checked.** In Chrome on the test site: the specification's acceptance case, the addresses, the keyboard, reduced
motion, and all 148 tile collections in both languages with no console error and the same selection line as the server
prints (`docs/STATE.md`).

## D-031 · 2026-12-13 · The theme prints the tile collection's head tags and structured data

**Decided.** For the tile collection family the theme, not SEOPress, prints the title, the description, the canonical
address, the links to the other language, the Open Graph tags, robots and the structured data. One owner for each
(`docs/design/SEO_MEDIA.md`). D-024 left this to the first template.

**How.** `inc/tile-collection.php` builds the page's head from the record, in the shape a page of the pack has, and
`inc/head.php` prints it as it prints a pack page's. Two keys are new and only this family sets them:

- `noindex`: true while the site's stage is not production, or the record's `status` is not `published`, or the record
  has `flags`. `inc/head.php` then prints `noindex, nofollow`, and the router sends the same in `X-Robots-Tag`.
- `ld`: the JSON-LD, printed in one `<script type="application/ld+json">`. A `CollectionPage` (name, description,
  image, url, inLanguage, `about` the collection and its maker as a `Brand`) and a `BreadcrumbList` matching the
  trail. No `Product`, `Offer`, price, availability, rating, GTIN or article code.

The title is `{Name} · {Brand} · Αφοί Δελή` (`· Afoi Deli` in English); the description is the summary, with the
first fact line after it where that line is a sentence; `seo.title` and `seo.description` override them. These are the
specification's patterns, still open question 8. The social picture is the hero, else the card. The links to the other
language name only a language the record has a published page in.

**Why the theme.** The theme already prints every pack page's head; SEOPress is not installed on any site yet, and a
second printer would need its own settings per post. If SEOPress is added later, it must be told to stay off these
pages (as `inc/compat.php` does for Yoast).

**Not checked.** No structured-data validator could be reached from the build machine. The JSON-LD was parsed and read
against the page.

**Who.** The build session, **awaiting the owner**.

## D-030 · 2026-12-13 · The tile collection page is built from its record, through the pack's own road

**Decided.** One template draws every collection whose record has `category: tiles`, at `/collections/<slug>/` and
`/en/collections/<slug>/`. It takes over from the pack for the pilot, and gives the other 147 tile collections the
designed page instead of a plain WordPress post.

**How it takes over.** The router asks the template first, before it looks in the pack (`inc/router.php`, step 3). The
template answers when the plugin is active, a published post of the catalogue carries the slug, its record is a tile
collection with that slug, and the record has a published post in the language asked. The English post is found by the
record's id, not by its slug, because without Polylang Pro its slug has a suffix. Otherwise nothing changes: the pack,
or WordPress, answers as before. The router's rules hold unchanged for these pages: the canonical form (301 to the
address with its slash), the redirects of the list first, any method answered as GET without a redirect, a query never
moving the page.

**One road.** The template builds, from the record, a page record of the same shape as a page of the pack (`key`,
`lang`, `head`, `css`, `pre`, `main`, `post`, `islands`), and hands it to the code that already prints a pack page
(`views/pack-page.php`). So the head, the style sheets, the scripts, the two JSON blocks the scripts read, the footer's
language links and the form posted without scripts (`inc/enquiry/nojs.php`) all keep the one road they had. `pre` and
`post` are the language's `/__frame` from the pack, as on WordPress's own pages; `main` is `views/tile-collection.php`;
the family's sheet `assets/css/tile-collection.css` is loaded after the theme's. The other road, a template of
WordPress's own with its own head and scripts, would have needed a second copy of each of these.

**Found while building, for the owner.** The brief said the request band is the theme's own, from its frame. It is
not: in the pack the band is part of each page's own HTML, not of the frame. So the band became a part of the theme,
`views/enquiry-band.php`, which prints the band's markup as the pack's pages carry it, with its words from the site's
messages and its showrooms from the showroom records. It reads no record itself and is not in the family's lock: the
product sheet will use it too.

**Build choices made with it, awaiting the owner.** Each is listed in the specification's status and in the pull
request.

1. The caption under the photographs shows every photograph's caption in the HTML, the first visible; a row naming an
   article of this collection links to that selection, a row naming a product's article to the product.
2. A file's key in `?document=` is the slug of its English label («sensiterre-catalogue»): the record gives files no key.
3. A record without surfaces keys its one group `_`, and a selection's address then carries `sur=_`.
4. A collection without base colours shows its colours as the proposal's slabs (three and six across), not as a row.
5. The product count says «1 προϊόν» / "1 product" for one.
6. The swatches' `width` and `height` are their frames' (4:5 slab, round, 4:5 material picture): the record holds no
   size for a swatch.
7. A row's role in the caption takes the site's word for it («Δάπεδο», «Τοίχος»).
8. A colour the maker marks unavailable is crossed out with «Δεν διατίθεται» and cannot be chosen; one left unknown
   says «Κατόπιν ερωτήματος». No tile record has either today, so neither has been seen.

**Who.** The build session, **awaiting the owner**. The page itself is his (D-027).

## D-029 · 2026-12-13 · A room photograph can name the articles it shows

**Decided.** A picture's rows of what it shows (`shown[]`) can name the article a row is: `code`, with `ref` when it is
an article of one of the collection's products. A row's `role` is now optional, so a row carries one only where the
source prints one. The approved page needs it: it opens on the tile in the opening photograph and names that tile
under the photographs.

**Approved by.** The owner's merge of pull request #10 (D-027): the first row of the proposal's "Needs a field",
"Ordered room gallery, dimensions, contextual alt text, rights and pictured items per photo", and the page as drawn,
which opens on the pictured Sabbia tile and names it under the photograph. D-028 said no field named the pictured
tile and left the first selection pending; this replaces that part of D-028.

**The shape, the session's, awaiting the owner.**

- **On the existing rows, not a new field.** `ShownRow` already says what a picture shows, and 14 pictures of other
  records carry rows with the roles their sources print («floor», «wall»). A row gains an optional `code`; `role`
  becomes optional. Florim prints no role, so SensiTerre's rows have none. The proposal's «Δάπεδο» is not printed by
  Florim: it is listed for the owner as a difference, and roles can be written as Afoi Deli's own text if he wants them.
- **The maker's evidence only.** The sidecar's `pictured` carries the maker's own list for the picture
  (`collected.json`, `images[].shown`) whole and in order, with a proof. A row gets a code only where exactly one
  article of `collected.json` is titled as the entry, and the code is that article's. The digest refuses a code whose
  title matches no article or several, a code that is another article's, a list cut short or reordered, a tie with no
  proof, and a code that is neither one of the collection's nor one of its products'. Nothing is read out of a name.
- **An entry that is not the collection's own article.** «Listel Rosato - Matte», on SensiTerre's photographs 13 and
  14, is the title of exactly one article, 781828, a row of the Modulo listello decor product: it is tied, with the
  product as `ref`. An entry that matches no article, or several, is kept as printed text with no code, so the caption
  shows the maker's whole list.
- The content check (integrity rule 3) refuses a row's code that is not one of the record's own codes, or, with `ref`,
  of that product's or collection's.

The schema stays version 2: this branch's version 2 is not merged yet, so no record or plugin has read the earlier
shape of it.

**For SensiTerre.** The card and the hero, photographs 13 and 14, show «Sabbia 120x120 cm - Matte» (781531) and
«Listel Rosato - Matte» (781828, Modulo listello). The page opens on 781531. The record was written by the digest's
mapping, as before.

**Who.** The owner approved the need by merging; the shape is the build session's, **awaiting the owner**.

## D-028 · 2026-12-13 · The record holds a room gallery, and a base colour and texture for each colour

**Decided.** Schema version 2. A collection record gains three optional fields, for the tile collection page (D-023,
D-027). Nothing else in the schema changed.

1. **`media.gallery`**: an ordered list of room photographs, each a picture as the hero is (address, pixel size, alt
   text in both languages, caption, the rows of what is shown, rights). It holds the photographs **after** the hero and
   the card: it never repeats the file of the hero, the card, a portrait or the wide photograph, nor one of its own.
   The page's room gallery is the hero, the card, the portraits, the wide photograph, then the gallery. It is left out
   when it holds none.
2. **`colours[].base`**: the colour's base colour («Sabbia»), a name as the maker prints it.
3. **`colours[].texture`**: the colour's texture («Grana»), a name as the maker prints it.

The sidecar names them: `media.gallery`, with each photograph's alt text; `bases`, which takes each colour's base
from the heading `collected.json` prints it under (`colours[].group`), with the proof; `textures`, each texture's
name, its colours by their printed names, and the proof. The digest writes them and refuses a texture that
`collected.json` does not print, a colour in no texture or in two, a colour with no heading, and a gallery photograph
that another slot shows or that is named twice. The content check holds the gallery to the picture list like every
picture, and refuses a base or a texture given to some colours only, and a repeated gallery picture (integrity rule
3). `schema/VERSION` is 2, and the plugin (0.3.0) reads version 2: its import compares the two strings.

**For SensiTerre.** The six base colours are Florim's: the headings its page prints the colour cards under. The four
textures are Florim's names: the catalogue prints «Naturale, Grana, Rigatino and Cannettato». Ten colour names print
Grana, Rigatino or Cannettato. The other six (Cotone, Sabbia …) print no texture word; their tie to Naturale is read
from Florim's article names, which print «NAT» on every tile of those six but the withheld bricks and on no other, and
from their colour-card titles. The sidecar states each tie with this proof. The digest's mapping, which reproduced
today's records byte for byte first, wrote the record. Its gallery stays the two photographs the picture list holds:
the other 49 are digested on the owner's computer (`docs/design/pages/TILE_COLLECTION.md`, last section).

**Why this shape, awaiting the owner.** Each of these is the build session's choice:

- **The gallery follows the hero and the card, and does not repeat them.** Each picture then has one alt text in one
  place, so the two can never drift apart, and the 147 records without a gallery keep showing what they have. The
  other shape, a gallery that lists every room photograph with the hero and the card among them, would write two of
  them twice.
- **Two new fields on a colour, not `colours[].group`.** `group` is already used on 6 tile records for another thing:
  the same word on every colour, the source's word for its options («Υφές», «Εκδοχές»). A page that grouped by it
  would put all of Kronos Giant's textures under a base colour called «Υφές». The brief that started this work
  believed `group` unused; it is not.
- **Names, not ids.** A base and a texture are the maker's printed names, grouped by equality. The proposal's notes
  ask for "stable group references"; within one record a printed name is stable, and the sidecar states it, so nothing
  is ever cut out of a colour's name. Ids would add two lists to keep in step.
- **Texture is its own field, not a surface.** Florim prints the textures (Cannettato) and the surfaces (Canneté) in
  different places, and the size tables are grouped by both.

**Not changed, as the owner has not decided them.** An explicit status for a missing combination, and the uses for
each surface (the other two "Needs a field" rows of the proposal's notes). Nor a field that names the tile the
opening photograph shows, which the proposal's first selection needs (`docs/design/pages/TILE_COLLECTION.md`, "The
first selection"): the page opens on the first code until he decides.

**Who.** The build session, **awaiting the owner**. The gallery itself is his (D-023).

## D-027 · 2026-12-13 · The tile collection page is built from GPT's proposal

**Decided.** The tile collection page is built from GPT's proposal, pull request #10, now in
`docs/design/proposals/tile-collection/`. Gemini's, pull request #9, was not chosen.

**The owner's words.** "I'd go with gpt's approach. So go with that". He merged pull request #10 on 13 December 2026
at 18:17 Athens time (16:17:58 UTC). He then wrote "I merged pull request 8"; the repository shows that the pull
request he merged at that minute was #10 (#8 had been merged hours earlier), and that is how it was read. He wrote no
comment on either pull request. He was asked to close #9.

**What was not chosen.** Gemini's proposal of pull request #9, which stays open until he closes it. Nothing of it is
built.

**What the build does with what the proposal leaves open.** The session told him, and he did not object: GPT's three
"Questions for the owner" are built as the proposal draws them and listed in the build's pull request (the pictured
Sabbia tile shown first; the notice when a size or thickness changes; a question to the showroom for a combination the
record does not confirm). The labels of its "Wording for approval" table are built as shown and listed. The first of
the three cannot be built from the record today (D-028).

**What follows.** Steps 2 to 7 of `docs/page-workflow.md`. The specification, the draft lock and the schema change are
on the branch `tile-collection-build`; the template is next; the lock is pinned after the build is merged.

**Who.** The owner.

## D-026 · 2026-12-13 · New pictures go to the Vercel store until the site has a server

**Decided.** The picture upload command comes into this repository: `npm run media:upload`,
`scripts/media-upload.ts`, `scripts/media-upload-with-file.ts`, `upload-images.bat` and their tests, from
`afoideli-web` at commit `241fcdc4`, as D-007 copied the rest. New pictures of a collection keep going to the
existing Vercel Blob store, on the owner's Pro plan, until the site has a server. It is a bridge for the time before
launch.

**The owner's words.** The session asked: "Want me to bring the picture upload command into the afoideli-site
repository, so newly scraped collections can send their photographs to the Vercel store until the server exists?"
He answered: "Yes assume i scrape collections just to check how a couple more suppliers look once uploaded in the
website. Everything is saved locally, and photos can be uploaded to the pro plan of vercel."

**What it replaces.** The part of D-007 that left "the command that uploads pictures to the Vercel store" behind in
`afoideli-web`. The rest of D-007 stands.

**What it does not change.** D-001 stands for the live site: once it has a server, the WordPress site reads nothing
from Vercel. Where the pictures live for good is not decided: he asked for an opinion and has not chosen. The
session's advice, which is advice only: a folder on the site's server if the host has the disk, otherwise a storage
bucket under his own address; in both cases under an address he owns. That stays open question 6 in `docs/STATE.md`.

**How it was copied.** The two scripts and the four test files are unchanged. `scripts/lib/media/upload.ts`,
`scripts/lib/media/token-file.ts` and `tests/scripts/media/blob-fake.ts` were here already and are the same bytes as
in `afoideli-web`. `upload-images.bat` changed in three lines only, which named `review-site.bat`, a file of the
Next.js build, and "after an import": it now says `npm ci` and "after the digest". `.gitignore` gained the report
folder `.media-upload/` and the token file's names `blob.env*`, as in `afoideli-web`. `@vercel/blob` 2.4.0 is a
development dependency, as it was there: the site itself never needs it.

**Who.** The owner. How it was copied is the build session's.

## D-025 · 2026-12-13 · The search rules are part of the design method

**Decided.** What a page gives a search engine or an answer engine is settled while the page is designed, and built
with the page. It is not added after.

1. `AGENTS.md` gains "So that it can be found": the rules of `docs/design/SEO_MEDIA.md` that decide a design. One
   `h1` that names what the page is about; what the thing is and who makes it, said near the top; the facts as text
   and labelled tables in the HTML; one name for a thing and a unit on every number; an answer only where the record
   holds the evidence; links as links; a photograph as an `img` with its space reserved and its alternative text; a
   long gallery that does not load at once. It also says that a page's title, description, addresses and structured
   data are not part of a proposal.
2. A proposal's `NOTES.md` gains a part, "Search and answers": the headings as an outline; the questions a visitor
   brings, each with where the page answers it, the record's field it comes from and whether the answer is in the
   HTML before any script runs; and what each kind of picture's alternative text must say.
3. `docs/page-workflow.md` carries it through. Step 2 fills the specification's "Search and publication" section
   from that part. Step 5 builds the title, description, addresses and structured data with the template (D-024).
   Step 6 shows them to the owner. The lock of step 7 marks them built or verified.
4. `CLAUDE.md`, "Done means": a template is not done until what it gives a search engine is built and checked, on
   the pilot and on a record that holds little.

**The owner's words.** In the other chat of this project, where pull request #8 was made, after it: "ok i wait for
the seo rules to be baked in the design methods as well, merge the rules and then design with gemini and gpt". And at
the start of this session, of the locks: "and the way to upload the collections and data for seo and aeo optimization
as well" (D-017).

**How it was read.** "The design methods" are the designers' rules file and the page workflow. "The seo rules" are
his own: `docs/design/SEO_MEDIA.md`, which already says "Apply during design and implementation", and the third part
of a lock. No rule was added to them: the new lines of `AGENTS.md` say for a designer what his document says. He
wrote the sentence in the other chat, not in the session that made this change. He approves it by merging, and he
can say if he meant something else.

**It changes `AGENTS.md`.** By `CLAUDE.md` that file changes only on his instruction, with an entry here: this is
the entry. The file is 13,371 bytes, under the 24,000 of D-019. `CLAUDE.md` still does not import it.

**Who.** The owner's instruction. The wording is the build session's, **awaiting the owner**.

## D-024 · 2026-12-13 · A page's head tags and structured data are built with its family's template

**Decided.** A page family's build carries its page's title, description, addresses and structured data, built and
checked with its template. They are not left for Phase 4.

**The owner's words.** The session asked: "Want me to build each page's search titles and structured data together
with its template, starting with the tile collection page in pull request #6, so that its lock covers something
tested?" He replied: "OK lets go for #6, the others are mergeds".

**How it was read.** "OK" answers the question. The session did not ask a second time. He can overturn it.

**What follows.** The third part of a family's lock (D-017) can mark its title, description and structured data
built and verified, not only decided. The later phase keeps what is the site's as a whole: the sitemaps, `llms.txt`,
consent and the redirect map. Whether the theme or SEOPress (D-003) prints a family's head tags is settled with the
first family's template: one owner for each output (`docs/design/SEO_MEDIA.md`). This answers open question 10 of
`docs/STATE.md`.

**Who.** The owner, as read.

## D-023 · 2026-12-13 · The tile collection page shows a long gallery

**Decided.** The tile collection page shows all the room photographs the maker publishes for a collection: 51 for
Florim SensiTerre, where today's page shows 2.

**The owner's words.** Asked "How many photographs should a tile collection page show?", with the note "Any new
photograph also waits for the picture store to be decided.", he chose "A long gallery" over "As today" and "Up to
five". Its description read: "All the room photographs collected, 51 for SensiTerre. Needs a change to the records."

**What follows.**

1. A collection record gains a list of photographs: a change to the schema in `lib/content/schemas/`, to the digest,
   and to `schema/VERSION`. The other collections get it when they are next collected (`docs/page-workflow.md`).
2. Each photograph has alternative text in Greek and in English, written by Afoi Deli in the sidecar. No source gives
   it.
3. The pictures need a place. Open question 6 of `docs/STATE.md`, where the picture masters live, now blocks this: a
   collection with new pictures cannot be published from this repository until it is settled.
4. The decision is written at the top of `docs/design/pages/TILE_COLLECTION.md`, which a designer reads as the
   page's specification. In a proposal, the 49 photographs the record does not list yet are drawn as the theme's
   placeholder and marked as samples, as `AGENTS.md` has it for anything a record lacks. The live site never loads a
   picture from a maker's address.
5. The gallery's form is the designer's to propose, inside `docs/rules/design.md` and the rules of D-025.

**Who.** The owner.

## D-022 · 2026-12-13 · The tile collection page is designed before it is built

**Decided.** The tile collection page gets a designer's proposal first, which is step 1 of `docs/page-workflow.md`
(D-019). It is not kept as it stands and built straight from the page the pack draws.

**The owner's words.** Asked "How should the tile collection page get its design?", he chose "Codex or Gemini first"
over "Keep today's look (Recommended)" and "My changes first". Its description read: "I add the brief they need to
design on a branch. I build from the design you pick."

**What the brief is.** `AGENTS.md` (D-019, with the search rules of D-025) and, for this page,
`docs/design/pages/TILE_COLLECTION.md`: his decisions for the page, its field map and the questions still open.

**What was dropped.** The session that asked him this built, in the same hours as D-019 and D-020 were made in the
other session, a second kit for the same purpose: prototypes in a `design/` folder of the theme, shown by WordPress
at `/__design/`, a stand of its own (`npm run dev`), its own `AGENTS.md` and a designer's brief. None of it was
pushed. It was dropped when pull request #8 was found merged: D-019 and D-020 are the owner's, and they do the same
work with fewer parts. One thing it could do is kept as a known gap in `docs/STATE.md`: a link that shows a design
live on a phone.

**What it leaves behind.** A working rule in `CLAUDE.md`: look at `main` and at the open pull requests before
building, and again before pushing.

**Who.** The owner.

## D-021 · 2026-12-13 · Product data is edited only in the repository

**Decided.** Brands, collections, products and showrooms are edited only as records in this repository and loaded by
`wp afd import`. WordPress Admin stays for editorial pages: articles, About, Privacy and the like.

**The owner's words.** Asked "Where should product data be edited?", he chose "Only in the repository
(Recommended)" over "Also in WordPress Admin". Its description read: "As built today: records in Git, loaded by one
command. WordPress Admin stays for articles and pages like About."

**What follows.** This settles open question 1 of `docs/STATE.md`, point 1 of D-015 and what D-018 left open, and it
confirms D-002. The "Future WP control" columns of the carried-over design documents, and what they say of editing
collections and products in WordPress Admin with a Media Library, are not built. The third part of every lock keeps
the road of D-002.

**Who.** The owner.

## D-020 · 2026-12-13 · The theme's stand came here as `npm run preview`

**Decided.** `scripts/preview.mjs` is the stand of `afoideli-wp-theme` (`tools/dev/serve.mjs` at `a41491b`). It
prints the pages of the theme's pack in a browser without WordPress, in a second and with nothing installed. Three
things were added to it here:

1. Its default theme folder is this repository's.
2. It serves the proposals of `docs/design/proposals/` under `/proposals/`, and the theme's files also at
   `/wp-content/themes/afoideli/`, the address WordPress gives them.
3. `--save` writes a page of the pack, in Greek and in English, as the first files of a proposal.

Its stand-in for missing search cards stayed behind: the pack here has the cards.

**Why.** D-018 and D-019: a designer works here and must see the page as it stands before changing it. The browser
preview of `docs/runbook.md` starts a whole WordPress and cannot show a proposal.

**How a saved page stays true.** The pack holds each page as one line of markup, which nobody can edit. `--save`
puts one tag to a line and breaks the line only inside a tag, before its closing `>`, where a browser ignores it. No
text between two tags gains or loses a space, so the saved page is drawn exactly like the original.
`tests/scripts/preview.test.ts` checks this on every page of the pack.

**It ends with the pack.** The stand shows the pack, so it stops showing a page family once that family is built
(D-016). When `data/` is deleted, `scripts/preview.mjs` and its test are deleted with it.

**Who.** The build session, following D-018 and D-019. **Awaiting the owner.**

## D-019 · 2026-12-13 · Designer models design, Claude builds, and each follows one rules file

**Decided.**

1. GPT in Codex and Gemini in Antigravity design the pages: today GPT-6.3 Astra and Gemini 4 Neon. Claude builds
   them.
2. A designer model follows `AGENTS.md` and nothing else. Claude follows `CLAUDE.md` and nothing else. Neither file
   imports the other, and each says in its first lines whose it is.

**The owner's words.** "How can we work with chat gpt 6.3 or gemini neon to work on our pages as designs, and then
you get the feedback and do the building of them?" Then, to the plan of an `AGENTS.md`, a designer's brief and a
design step in the page workflow: "Yes do so. And claude only follows claude.md while chat gpt and neon follow only
agents.md strictly."

**How it is held.**

- **What each tool loads**, as its documentation said on 13 December 2026. This was read, not observed.
  [Codex](https://developers.openai.com/codex/guides/agents-md) loads `AGENTS.md`, or `AGENTS.override.md` in its
  place when there is one, and stops at 32 KiB in all.
  [Antigravity](https://antigravity.google/docs/rules) loads `AGENTS.md`, `GEMINI.md` and `.agents/rules/` together
  and reads at most 24,000 bytes of a file.
  [Claude Code](https://code.claude.com/docs/en/memory) loads `CLAUDE.md` and not `AGENTS.md`.
  So this repository has no `GEMINI.md`, no `AGENTS.override.md` and no `.agents/` folder, and `AGENTS.md` stays
  under 24,000 bytes.
- **What the repository cannot hold.** Codex and Antigravity also load a personal rules file from the owner's own
  computer when there is one (`~/.codex/AGENTS.md`, `~/.gemini/GEMINI.md`, `~/.gemini/AGENTS.md`). And a rules file
  is read by a model, not enforced on it.
- **What is enforced.** The `Design pull request` job of `.github/workflows/check.yml`: a pull request from a
  `design/…` branch, or one that changes a proposal, may change only `docs/design/proposals/`, and each proposal it
  touches must hold `NOTES.md`, `index.html` and `en.html`, with no file over 1 MB. So a designer cannot change the
  theme, the plugin or the records in a pull request that passes, and a build cannot change a proposal.

**The session's own details, awaiting the owner.** He asked for the two roles and the two rules files. The rest
was chosen so that it works, and he can overturn any of it:

1. The design is a pull request of its own, approved by merging it, before the build. It is step 1 of
   `docs/page-workflow.md`, so a page family now takes three pull requests: the design, the build, and the lock of
   D-017.
2. A proposal is a folder, `docs/design/proposals/<family>/`: the page in both languages on the pilot's content,
   the styles it adds, screenshots and `NOTES.md` in a fixed outline. Nothing of it is deployed: the deploy job
   sends the plugin, the theme, `content/` and `schema/`.
3. The names: a family carries one slug in its proposal, its lock and its branch; branches are
   `design/<family>-gpt` and `design/<family>-gemini`, titles `Design: <family> (GPT)` and
   `Design: <family> (Gemini)`.
4. A proposal the owner merges for a family that is already locked is his decision to change that lock. The build
   that follows records it and pins the lock again.
5. A designer may also be asked to review a built page against its proposal. It comments and changes no file.

**Replaces.** The first step of `docs/page-workflow.md`, where the owner described the page himself. He can still
have a page kept as it stands, with no designer.

**Who.** The owner. The details by the build session.

## D-018 · 2026-12-13 · All work happens in this repository

**Decided.** Design and build both happen in `afoideli-site`. This settles point 3 of D-016, which awaited the
owner.

**The owner's words.** "Afoideli-site is the only place we work at"

**What follows.**

1. `afoideli-wp-theme` and `afoideli-web` are not changed again. They stay as the record of how the theme and the
   records were made.
2. Their rules files bind no one. `AGENTS.md` and `docs/WORKFLOW.md` of `afoideli-wp-theme` tell Codex and Claude
   to work in that repository and set a catalogue edited in WordPress Admin as the target. A session opened there
   would follow them, so the designers are opened here.
3. A tool that a designer or a build needs and that lives only there is brought here (D-020).

**Not settled by this.** Who owns catalogue data, open question 1 of `docs/STATE.md`. D-002 stands until the owner
says otherwise.

**Who.** The owner.

## D-017 · 2026-12-13 · A finished page family is locked

**Decided.** When a page family of `docs/page-workflow.md` is finished and merged, it gets a lock: two files in
`docs/locks/`, a document `<family>.md` that states the rules and a data file `<family>.json` that a check reads. The
lock starts as a draft in the family's own pull request, begun with the specification and filled as the field map and
the template are written. Straight after the merge, a small pull request of its own turns the draft into a locked lock
with `npm run locks:pin` (step 7). The next family is not merged before it. The lock has three parts:

1. **What to collect.** Every fact, picture and document the approved page shows, where makers print it, what the
   collector writes and what the sidecar decides, and what the page does when the source is silent.
2. **How the page is laid out.** One template draws every page of the family. A new collection never brings a layout
   of its own. A difference between two pages comes from a field of the record, never from its name.
3. **How it is published and found.** The road from a maker's documents to the live page, what a record must hold
   before it is published, and what the page gives a search engine or an answer engine: title, description,
   headings, structured data, alternative text, links.

`npm run check` now runs `npm run locks:check`. It fails when a lock names a field that the record schema or the
collector's contracts do not have; when a theme file reads records and belongs to no lock; when a template names a
record by its id; when a file of a locked family changed without a new pin; when a published record lacks what its
family's lock requires; and when more than one lock is a draft. A family that was merged before it had a lock, such
as the frame (header, menu, footer, home, contact), is written and pinned in one pull request.

**The owner's words.** "Make sure that after each design phase is finished and merged, we create a set of rules
“locking” the information needed to be scrapped for future collections, the layout of each page to be uniform across
the website, and the way to upload the collections and data for seo and aeo optimization as well"

**How it was read.** "Design phase" is one page family of `docs/page-workflow.md`. "After ... merged": the lock is a
pull request of its own straight after the family's, so the owner approves the look first and the rules second. The
upload it locks is the road of D-002: records in Git, loaded by `wp afd import`. If the owner chooses editing in
WordPress Admin instead (open question 1 of `docs/STATE.md`), the third part of every lock changes with that
decision.

**What it cannot hold yet.** Head tags, structured data, sitemaps and `llms.txt` are not built
(`docs/architecture.md`, "Not built yet"). Until they are, the third part of a lock records what was decided and
marks each line decided, built or verified, as `docs/design/SEO_MEDIA.md` asks.

**Who.** The owner's instruction. The form of the lock and the check are the build session's, **awaiting the owner**.

## D-016 · 2026-12-13 · The theme's baseline is the owner's "design pilots v10"

**Decided.** `web/wp-content/themes/afoideli/` holds the theme the owner uploaded as
`afoideli-design-pilots-v10.zip`: theme 0.3.0, 127 files. Its 49 source files are byte for byte those of
`afoideli-wp-theme`, branch `design/home-navigation`, commit `a41491b`. The other 78 are a build's output: the pack
in `data/` (178 pages in each language, one collection per category, built from `afoideli-web` at `241fcdc`), the
joined style sheet `assets/css/site.css`, the scripts of `assets/js/gen/`, the fonts and pictures. One file of the
zip was left out: a maker's 9.9 MB PDF in `assets/media/`, which the design does not need.

**The owner's words.** "Can we have this as the latest theme design?"

**How it runs today.** With the plugin active, an address the pack holds is printed from the pack; every other
catalogue address is a WordPress post from the records, shown in the theme's frame. So the 13 pilot collections look
as designed and the rest look plain.

**What follows.**

1. Each page family is ported from the pack to the records by the steps of `docs/page-workflow.md`. A family leaves
   `data/` when its template is approved. When none is left, `data/` and the pack reader are deleted.
2. `data/`, `assets/css/site.css` and `assets/js/gen/` are never edited by hand. Until a family is ported, a change
   to its page is made in its new template, not in the pack.
3. From this commit, design work happens in this repository. `afoideli-wp-theme` stays as it is, as the record of
   how the theme was built. **Awaiting the owner** on this point.
4. The owner's design documents came with it, unchanged, into `docs/design/`.

**Who.** The build session, on the owner's instruction.

## D-015 · 2026-12-13 · The owner's theme exists, and Phase 3 brings it here

**Found.** The theme is in `afoideli-wp-theme`, on the branch `design/home-navigation` (150 commits, the last on
13 December 2026; theme 0.3.0). The build session had read only `main`, which holds the specification, and wrote
that there was no theme. That was wrong.

**The owner's words.** "I ve made one already in the other repo and I have one as a zip file if you need it which
i tested in wp local"

**What it is.** A WordPress theme that prints every catalogue page ready-made from a pack exported from the Next.js
build, and holds in PHP and plain JavaScript the frame (header, menu, footer, home, contact, search), the page
behaviours and the enquiry form. Its home, navigation, footer and contact were redesigned in it on 12 December, so
it carries the newest approved design. It reads nothing from WordPress's database for the catalogue.

**Decided.** Phase 3 does not build a theme from nothing. It brings that theme into this repository and replaces
its pack reader, page family by page family, with templates that read the records `afoideli-core` imports. The
frame, the styles, the scripts and the enquiry code are kept. This corrects D-001, which said the earlier theme was
dropped: what is dropped is the exported pack as the source of pages.

**To settle before Phase 3.**

1. **Who owns catalogue data.** `docs/WORKFLOW.md` of that repository, dated 13 December, records as the agreed
   direction that collections and products are editable through WordPress Admin, with pictures in the Media Library
   and "manual editing and repeatable JSON imports". D-002, confirmed here later the same day, says records in Git
   are the source and no specification is edited in wp-admin. The two cannot both hold. This repository follows
   D-002 until the owner says otherwise.
2. **One name in both.** The theme declares 151 functions with the prefix `afoideli_`, the prefix D-005 gave the
   plugin. One name clashed and the plugin's was renamed. When the theme arrives, a check must refuse a function
   declared twice.
3. **Its documents.** `docs/CATALOGUE_FIELDS.md`, `SEO_MEDIA.md`, `PILOTS.md` and the page specifications of that
   branch hold requirements the blueprint was written without. Read them before the first template.

**Who.** The build session. **Awaiting the owner** on point 1.

## D-014 · 2026-12-13 · The import does not defer term counts

**Decided.** `wp afd import` no longer calls `wp_defer_term_counting()`. The importer's revision is 2, so a site
imported before this is written again by its next import.

**Why.** When Polylang links two terms as translations it deletes any translation group whose count reads zero.
With counting deferred, the group it has just filled still reads zero and is deleted. Brands and filter values came
out with their Greek and English terms unlinked, so a brand's page could not point to its other language.
Categories looked fine only because every run writes them again. `wp afd verify` found it; nothing else had.

**Cost.** The full import takes about 125 seconds on the test site, against 75 with counting deferred.

**Keep.** Do not defer term counts around anything that links translations.

**Who.** The build session.

## D-013 · 2026-12-13 · Redirects are the file's, answered only where WordPress has no page

**Decided.** `wp afd import` stores `content/site/redirects.json`. The plugin answers a listed address with a 301
only when WordPress would answer Not found, so a page that exists always wins. An entry matches its path with or
without a trailing slash; an entry written with a query answers that query alone. WordPress's own guessing of a
similar page for an unknown address is turned off: an address has its listed redirect or it is Not found.

**Why.** The list and its checks already exist in the pipeline. Answering only on Not found costs nothing on a
normal page and cannot hide an editorial page someone makes later at a listed address.

**Who.** The build session.

## D-012 · 2026-12-13 · A removed record is retired by a command, never by the import

**Decided.** `wp afd import` only reports records that WordPress holds and `content/` no longer has.
`wp afd retire` acts on them: their posts go to the trash, where WordPress keeps them for 30 days; a brand's terms
are deleted once no live page carries them; and the record's row stays as a tombstone with the status `retired`.
`wp afd verify` then requires a redirect in `content/site/redirects.json` for the address the record had, in each
language. The command refuses to retire more than 25 records unless told the number.

**Why.** Run with a wrong folder, an import that deleted would empty the site. A separate command with a ceiling
makes removal deliberate, the trash makes it reversible, and the tombstone lets the check ask for the redirect.

**The owner's words.** "Build what you said."

**Who.** The build session, on that instruction.

## D-011 · 2026-12-13 · `wp afd setup` empties the rewrite rules and does not write them

**Decided.** The setup command ends with `delete_option( 'rewrite_rules' )`, not `flush_rewrite_rules()`.

**Why.** Polylang builds its `/en/` rules from the languages it loaded when the process started. The setup command
adds the languages in that same process, so rules written there had no English part: every English address
answered 404 while Greek ones worked. An empty set is rebuilt by WordPress on the next request, which starts with
both languages. The fault was found by requesting pages over HTTP on a test site; `get_permalink()` had shown
correct English addresses all along.

**Keep.** Do not turn this back into a flush. After any change to the setup command, request one Greek and one
English address and see a page for each.

**Who.** The build session.

## D-010 · 2026-12-13 · Commits carry the owner's name as author

**Decided.** The rule of the earlier repositories holds here: "Commits are authored as OrfeasDelis, with no
attribution or co-author lines. Small commits with plain messages." A build session sets the author field to
OrfeasDelis and leaves the committer field as its own identity, so `git log --format='%an | %cn'` shows who made
each commit.

**Who.** The owner's rule, from `afoideli-wp-theme/SPEC.md` §10. The committer detail is the session's, **awaiting
the owner**.

## D-009 · 2026-12-13 · A record with a broken reference is refused whole

**Decided.** `wp afd import` writes nothing for a collection or product whose brand, collection or category does
not exist in `content/`. It lists the refusal and ends with an error.

**Why.** A page with no brand or in no category is worse than a missing page, and the failure is loud this way.
`npm run content:check` catches the same fault before a merge; the importer is the second lock.

**Who.** The build session.

## D-008 · 2026-12-13 · An unlabelled site counts as production

**Decided.** `wp afd import` takes its stage from WordPress: `production` on a production environment, `review`
anywhere else. At `production` only records whose status is `published` become pages; the rest are drafts.
WordPress treats a site with no `WP_ENVIRONMENT_TYPE` as production, so a site nobody labelled publishes nothing
that was not approved. Staging sets `WP_ENVIRONMENT_TYPE` to `staging`.

**Why.** All 1,247 records have the status `review`. The mistake to make impossible is unreviewed pages going live.

**Who.** The build session, applying the blueprint's two stages.

## D-007 · 2026-12-13 · What came from the earlier build and what stayed behind

**Decided.** Copied from `afoideli-web` at commit `241fcdc4` without editing a file: `content/` (1,252 files),
`scraping/`, `public/` (34 pictures the records point to), `generated/media-manifest.json`, the pipeline's code in
`lib/` and `scripts/`, and the tests of that code. Sections 3, 4, 6 and 7 of its `CLAUDE.md` became `docs/rules/`.
The one addition is a note at the top of `scraping/README.md` saying what differs here.

Left behind: the Next.js application, the agent API, the scripts that serve and verify the Node site, the command
that uploads pictures to the Vercel store, and 38 test files that test those. They remain in `afoideli-web`, which
stays the reference for design and behaviour until the WordPress theme matches it.

`npm run media:pull`, which downloads the pictures of the list from a store's public address, did come along: the
digest needs every picture on disk before it rewrites the picture list. `scripts/lib/media/upload.ts` came with it
because the download code uses one helper from that file; the upload command itself did not.

**Why.** The records, the rules and the pipeline are the asset. The rebuild changes where they are published.

**Who.** The build session, following D-002.

## D-006 · 2026-12-13 · Layout of the repository

**Decided.** Four points differ from the tree drawn in the blueprint:

1. The pipeline sits at the root (`scripts/`, `lib/`, `tests/`), not in a `pipeline/` folder. Its scripts and its
   1,237 tests resolve paths from the root, and moving them would have meant editing every one.
2. WordPress lives under `web/`, the web root. Only the plugin and the theme folders under it are in Git.
3. The exported schemas are in `schema/` at the root, not inside `content/`, so that `content/` stays exactly what
   the earlier build had and generated files stay apart from records.
4. The blueprint remains a linked document. `docs/architecture.md` is its short form and is kept up to date; the
   blueprint is not.

**Who.** The build session. **Awaiting the owner.**

## D-005 · 2026-12-13 · Names

**Decided.** `afd_` for post types, taxonomies and the table; `_afd_` for meta; `afoideli_` for PHP functions and
`Afoideli_` for classes; `afoideli` as the text domain. The short prefix is for names WordPress limits in length
(a post type has 20 characters) and for things stored in the database. Functions take the long one so that they
cannot collide with another plugin's.

**Who.** The build session.

## D-004 · 2026-12-13 · Hosting

**Decided.** The server is taken to offer SSH, WP-CLI, PHP 8.3 or later and a staging site.

**The owner's words.** "The server supports all of the above"

**Still unknown.** The host's name and plan, who holds DNS and mail, and how a session reaches the server. Nothing
has been deployed. The deploy job in `.github/workflows/deploy.yml` has never run.

## D-003 · 2026-12-13 · The stack

**Decided.** The blueprint's stack is the working plan:

- A hybrid theme: PHP templates with `theme.json`. The block editor is for editorial pages only.
- Custom post types and taxonomies, with each record stored whole in one custom table. No WooCommerce, no ACF or
  Meta Box, no page builder.
- Polylang Pro for the two languages, SEOPress (free) for head tags and sitemaps, Complianz for consent,
  Two-Factor for sign-in, and the host's page cache or WP Rocket.
- Filters as plain links and GET forms over real taxonomies. The enquiry form as a small REST route with `wp_mail`.
- Structured data as `ProductModel`, never `Product` with an offer, because there are no prices.
- DDEV for local work. GitHub Actions for checks and deploys.

**Who.** Proposed in the blueprint. The owner told the session to build from it ("Create everything yourself") and
has not commented on the individual choices.

## D-002 · 2026-12-13 · Four confirmations

**Decided.**

1. Records in Git stay the catalogue's source.
2. A pull request replaces the agent API.
3. The Next.js site's addresses are kept.
4. No specification is edited in wp-admin.

**The owner's words.** "I confirm section 5 decisions"

**Note.** Section 5 of the blueprint also asked him to approve the title patterns of its section 2. The session
reads his sentence as covering the four confirmations, which that section lists as such. The title patterns are
used as drafted until he says otherwise; nothing depends on them before Phase 4.

## D-001 · 2026-12-13 · The site is rebuilt as native WordPress

**Decided.** The website becomes one standalone WordPress site with its own theme and plugin. The earlier plan,
a WordPress theme that would serve an export of the Next.js build (`afoideli-wp-theme`), is dropped. The Vercel
hosting, the agent API and the Vercel picture store leave the design: the WordPress site reads nothing from them.

**The owner's words.** "Standalone WordPress only (standard managed/VPS WordPress hosting). No Vercel, no headless
frontend, no fragile multi-service syncs."

**Consequence.** The 4,945 picture masters are still in the Vercel store today. They must be copied out before
that store is closed. Where they go is an open question in `docs/STATE.md`.
