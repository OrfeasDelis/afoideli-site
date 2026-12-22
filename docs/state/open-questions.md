# State: the open questions in full

The full text behind the numbered list in [`docs/STATE.md`](../STATE.md), "Open questions for the owner", moved here
unchanged on 22 December 2026 (D-210). Search it by number. The list in `docs/STATE.md` says where each question stands
now; where the two differ, the list is newer. A number is never used again, because locks and decisions name it.

1. **Who owns catalogue data.** Settled on 13 December 2026: product data is edited only in the repository, and
   WordPress Admin stays for editorial pages (D-021). The number is kept because other documents point to it.
2. **Hosting.** Which host and plan; who holds DNS and mail; how a session reaches the server.
3. **The live site.** Admin access and a full backup of afoideli.gr, database and uploads, for the redirect map and
   anything worth keeping, such as the Moodboard articles.
4. **Visibility.** `afoideli-site`, `afoideli-web` and `afoideli-wp-theme` are all public on GitHub. The earlier
   rules say the site's repository stays private. Only the owner can change this.
5. **Licences.** Polylang Pro, and whether the WP Rocket licence of the live site can be reused.
6. **Picture masters.** Settled for the time before launch: new pictures go to the existing Vercel store, on his Pro
   plan, with `upload-images.bat` (D-026). That also gives the tile collection's long gallery (D-023) a place for its
   49 new photographs. Still open: where the 685 MB live for good, once the site has a server and the Vercel store is
   closed. The theme repository records "Media Library uploads on the site's hosting initially, subject to a capacity
   check" as the direction; the blueprint proposed a folder on the server and one cloud copy. The session's advice,
   not a decision: a folder on the site's server if the host has the disk, otherwise a storage bucket under his own
   address; in both cases under an address he owns.
7. **Training crawlers.** Allow or block AI training crawlers on pages with the makers' photographs.
8. **Title patterns.** Approve or change the patterns in section 2 of the blueprint. The tile collection's title and
   description are built with them (D-031). His merge of pull request #12 approved them as built (D-037); he has not
   answered them in words, and he can change them. The specification writes out what they give for SensiTerre
   ("Search and publication").
9. **Entries that await his word:** D-006 (layout of the repository), D-010 (the committer field of commits), D-017
   (the form of the lock and its check; the rule itself is his), the session's details in D-019 (the design as a
   pull request of its own, what a proposal holds, the names; the two roles and the two rules files are his),
   D-020 (the stand), D-024 (his "OK" was read as a yes to the question before it) and D-025 (the wording of the
   search rules in `AGENTS.md` and in the workflow; the instruction is his, written in the other chat), D-028
   (the shape of the gallery and of the colour grouping) and D-029 (the shape of the rows that name a photograph's
   articles; the need is his, approved by his merge of pull request #10). D-030 (how the template takes over from the pack, the request band as a part of the theme, and eight build choices it lists), D-031 (the theme prints the family's head tags and structured data), D-032 (the script's choices where a record holds less than the pilot), D-033 (the band's words for an article, a question and a file, and the choice it waits on), D-034 (which collections the preview imports), D-035 (the plugin's names for Polylang) and D-036 (the short names in a selection's address). His merge of pull request #12 approved the build as
   built, with D-028 to D-036 as they stand (D-037); none of them is answered in words, so each stays open to him.
   D-038 (how his words of 14 December 2026 were read, and the six choices that build them; pull request #15).
   D-039 (how his words of 14 December 2026, "Make a suggestion yourself", were read, and the session's four choices;
   pull request #18, closed when he chose GPT's proposal). D-040 (how his choice of GPT's three designs was read).
   D-016 point 3 is settled: he said that all work happens in this repository (D-018).
10. **Head tags and structured data: with each family, or all in Phase 4.** Settled as the session read his "OK
    lets go for #6": with each family's template (D-024). He can overturn it.
11. **The questions of the tile collection's field map.** Two are answered: where records are edited (D-021) and
    how long the gallery is (D-023). One was asked and skipped, so nothing is decided: which further facts the page
    carries (the material, uses for each surface, the certificates as files, packing). Three were not asked again,
    and today's rules hold until he says otherwise: sizes as printed or also in millimetres, where
    `docs/rules/content.md` and `docs/design/CATALOGUE_FIELDS.md` disagree; whether a colour or a size ever gets a
    page of its own; what an empty cell of the size matrix says. The schema is not touched for any of the four
    before he answers. New with the build, for him to read in the specification: the caption under the photographs
    shows Florim's list as printed, with no «Δάπεδο», since Florim prints no role (D-029; roles can be written as
    Afoi Deli's text if he wants them); the order of the room gallery; which fact lines show; the description is the
    summary alone where the first fact is a count; the order of the product cards (the earlier site's rule, which does
    not give the proposal's order of the decors); the label for outdoor use.
12. **Where the designers run.** A designer needs the internet for the photographs and a browser for its
    screenshots. Which of Codex and Antigravity he uses, where (his computer or the cloud), and whether both are
    there, is not known. Nor is whether his computer has a personal rules file for either tool, which they load
    beside `AGENTS.md` (D-019). For Codex's cloud, `docs/runbook.md` ("The pages without WordPress") names the
    host to allow for the photographs.
13. **A live link to a design.** Whether he wants each design pull request to carry a link that opens the proposal
    on his phone, beside the screenshots (see "Known gaps"). Offered on 13 December 2026; not answered yet.

14. **The short names in a selection's address** (D-036): `cod`, `siz`, `thk`, `doc` instead of the proposal's
    `code`, `size`, `thickness`, `document`, so that a request can carry them. Built that way; his to change.
15. **The opening sentence.** The page shows the record's own sentence (`summary`), longer than GPT's wording. He can
    have the record's sentence changed if he prefers GPT's.
16. **The smallest side worth collecting** for each picture of the tile collection's lock. Neither the template nor
    the picture pipeline settles it: the lock gives what is known (the largest sizes drawn, the 1,600 px the digest
    writes at most, what today's pictures measure) and leaves the number to him.
17. **What to look at for each new tile collection once it is live.** The specification lists the template's checks,
    not these. The lock says it is not settled and gives the form's suggestion.
18. **Which setting decides that a page may be indexed by search engines.** Today a tile collection's page may be
    indexed only when the stage written into the theme's own files (`site.stage` of `data/manifest.json`, `review`
    now) says production. The import uses the server's setting instead (`WP_ENVIRONMENT_TYPE`, D-008). So two
    settings decide one thing, and a site switched to production on the server alone keeps every page hidden. The
    session's advice, not a decision: one source, the server's, by a small change before launch, with its decision
    and, if it touches a pinned file, a new pin of the lock. Also: once the theme's stage says production, pages the
    pack still draws can be indexed whatever their record's status (a draft product's page was, in the independent
    check).
19. **The preview on a phone.** As pull request #13 records, the owner wrote in his other chat on 13 December 2026 at
    21:02 Athens time: "Playground preview does not work in my phone by the way". Which phone, which browser and
    what the screen showed are not known; that session asked him, and offered a preview that opens like an ordinary
    web page. Neither is answered. Until one works, he sees a built page as screenshots only. Later that evening
    another session gave him the link to open in his phone's own browser, and on 14 December he asked for the tile's
    picture to follow the selection (D-038); whether he saw the page on his phone he did not say.
20. **A picture for each article** (D-038, not built). The tile picture follows colour, texture and, where the record
    holds one, the surface. It does not follow the size: a 30x60 cm tile, a 15x30 cm tavella and a 120x240 cm slab of
    one colour show the same picture. Florim's page shows a picture of its own for 108 of the 120 articles of
    SensiTerre's size tables; the record holds 16. To show each article as itself needs a new record field, a change
    to the digest, and those pictures collected, described and uploaded from his computer, for every collection that
    is to have them (about 92 more files for SensiTerre). His to decide.
21. **The room photographs and the selection** (D-038's reading). His words "the photos" were read as the pictures of
    the tile. Whether the room photographs should also follow the selection, once SensiTerre's 49 are in, is not
    decided. The record already says which articles 46 of Florim's 51 photographs show.
22. **The tile picture on a phone** (D-038's first choice). It stands in the page's flow, between the palette and the
    textures, and is not held in view while the visitor scrolls the size tables. A picture that stays in view on a
    phone, as a configurator's does, is a change of layout: a designer's proposal for that section, if he wants it.
23. **Which product sheet** (D-039). Answered on 14 December 2026: GPT's, #16, for tile products (D-040). Whether
    Claude is to design again stays open: D-039 reads his request as made once, and `CLAUDE.md` is unchanged.
24. **The tap product sheet's family name and designer** (D-040). Answered on 14 December 2026: GPT, Gemini and
    Claude each design it, and he picks (D-069); a family of its own, `tap-product` (D-070).
25. **The product sheet's size guides and framing** (D-046): a field for a reviewed front view, so that the pilot's
    slot goes, or the guides go and the pilot is contained like the other 550.
26. **A unit on the products' sizes**: 394 of the 519 rows of tile products store a size without a unit («30x30»). The
    sheet shows them as stored; adding «cm» is a change of the records.
27. **The product sheet's title, description and structured data** (D-044): the patterns, and a `Product` with no offer
    (not eligible for Google's product snippets).
28. **The product sheet's build choices** (D-043): the finishes' order, the product's own picture for a finish with
    none, the second table of key facts, the product's own files not listed, among others. Questions 25 to 28 were
    approved as built by his merge of #23 (D-047); none is answered in words, so each stays open to him.
29. **The tile collection's lock names the product sheet's lock as "not written yet"** (`docs/locks/tile-collection.md`,
    part 1, under the facts). It is written now (D-047). The line is in a pinned file, so it changes only by his
    decision and a new pin of that lock (version 3). Until then the line is out of date and the table of locks in
    `docs/locks/README.md` is right.
30. **The product sheet's lock, the parts not settled** (D-047): the smallest picture side worth collecting and what to
    look at once a product is live, as questions 16 and 17 for the tile collection; and whether `publish.requires`
    should also ask for a picture (`media.card`), which every tile product holds today but the lock does not require.
31. **The tap collection's lock, the parts not settled** (D-058): the smallest picture side worth collecting and what
    to look at once a collection is live, as questions 16 and 17 for the tile collection.
32. **A model's designer and built-in part from the digest** (D-058). Answered on 14 December 2026: yes, the digest
    learns them (D-069). The question as it stood: The page shows them on each model where the
    product record holds the key fact «Designer» and `scope.included` («Built-in piece: …»). Only Nostromo's
    hand-kept records do. The digest puts the collection's designer on the collection's `keyFacts` only, and a
    product's printed parts as `scope.separate`, never `scope.included`; «Designer» is no spec field of `taps`. So a
    tap collection digested later shows neither on its models. Teaching the digest is a change of the pipeline, his
    to decide; until then the lock says so.
33. **Nostromo and Octo X kept by hand.** Answered on 14 December 2026: they are collected again (D-069). The
    question as it stood: Two of the six tap collections are not made by the digest (their records'
    `unknown`, "Kept by hand until the collection is collected again"). Whether to collect them again, so that every
    tap collection comes by the lock's road, is his; Octo X's configurator data (D-050) waits on the same choice.
34. **Sanitary** (D-072): his words were that sanitary "is quite complete information wise". Read as: its collection is
    not defined again. Whether its pages are kept as the pack draws them, or designed anew on the information it has,
    is his to say.
35. **The cartridge and the waste in Greek** (D-074): the proposal suggests «Μηχανισμός ανάμειξης» for «Φυσίγγιο» and
    «Βαλβίδα νιπτήρα» for «Βαλβίδα εκκένωσης». They are GPT's words, not his, so they are not applied. Apply them, or
    keep the records' words?
36. **The reach of the three terms** (D-074): applied to the Greek of all tap records and the four tap sidecars, for the
    built-in part, the aerator and the plate as nouns; not to «Εντοιχιζόμενη μπαταρία» (the mixer itself), not to
    «Εξωτερικό τμήμα», not outside the taps. Right?
37. **The pilot's ten finish photographs** (D-075): his steps; and whether every hand-kept tap product should get them
    the same way before Nostromo is collected again.
39. **Data questions seen on the tap product pages** (record data, not changed): Treemme Aurelia's products have English
    names in both languages («Concealed bath/shower mixer») and types such as «Νιπτήρας», «Μπανιέρα» (a use, not a
    type); Fima's finish names are in capitals in English («BRUSHED BLACK CHROME»). Collect or write them again?
40. **The coverage report** (D-091). (a) Its choices: the report in `docs/coverage/` (summary, index per category,
    file per maker), written again by hand with the records and not checked for freshness in CI. (b) **Kinds of
    item.** A list's items are counted per kind where a state the lock lists sorts them and the kinds carry different
    fields (today only the tap finishes against the articles sold separately), and a field no record or kind holds
    is named once, not counted: so `finishes[not separate].group` and `finishes[separate].image` are not gaps. The
    rule reads the data: it cannot tell "not collected yet" from "does not apply" when no record holds a field. If he
    wants that said explicitly, proposed, not built: an optional key in a lock's data file, such as
    `"coverage": { "finishes[].group.el": { "where": "finishes[].separate" } }`, read only by the report. It changes
    the lock's shape (`scripts/lib/locks/shape.ts`) and each lock that uses it is pinned again, so it is his decision.
    (c) **Fields that are optional by design.** Many paths of `fields` are read only when present
    (captions, positions, `scope.separate`, `seo.*`, the tile collection's `media.*.shown[]`): the report shows them as
    "the page shows less", which they are, but they crowd the ranking. The same key could mark them optional, if he
    wants it.
38. **The tap product's build choices** (D-076 to D-089): the path, the framing, the arrangement, the siblings and the
    variations, the marks, the separate articles, the opening finish and the comparison, the title, description and
    structured data, the request band; and the differences from the proposal listed above.

41. **The categories he did not name** (D-092, reading a): accessories, radiators and mirrors are planned after
    wellness, in that order; `enclosures` has no record and no family. Keep that order?
42. **Pages that are not categories** (D-092, reading d): the brand pages, the showrooms, the home, the collections
    index, the spaces and search are not in his list. Are they laid out and locked too, and when?
43. **Where "what to collect" waits** (D-092): `docs/design/collect/<category>.md` until each family's lock takes it as
    its part 1. And the pilots the plan suggests (Itaca for sanitary, Inda Testadura and Ares for furniture, Arch for
    wall panels), which he can change when he asks the designer. And whether the tiles category family includes its
    sub-category pages (`/categories/tiles/<sub>/`), as message 1 asks.
44. **The proposals in the three "what to collect" files** (none built): codes by part (sanitary and furniture),
    versions as choices (sanitary), `scope.included` from the digest (as D-069, point 1, for taps), widths and their
    codes (Inda), panel kinds and build-up per pattern (wall panels). Each is a schema or digest change, his to decide,
    best with the family whose design needs it.
45. **Data questions the survey found** (records not changed): Flaminia prints its sizes only on drawings: may a size
    read from a maker's drawing be shown? Enjoy has 9 of its 21 products uncollected, App is 13 pieces of a wider range,
    and no bath is collected: collect more before sanitary's design, or design on what there is (his D-072, point 2,
    reads as the latter)? Antonio Lupi Street has 44 configurations and no product: is a configuration a product?
    4Design's decors wait for the maker (13, 16 or 14 per line).
46. **The tiles category's build** (D-093 to D-098), each built and listed in #38: the opening six collections, which
    no record holds (D-096: `order` on six records, a catalogue change, if he wants them); the order of the rest and of
    the products; the looks' short names and order in the taxonomy (D-095); what the filters read and the choices made
    one (D-094); an empty look Not found (D-093); the help band's placeholders and the proposal's two sentences for them
    (D-064's rule); the title, description and `ItemList` (D-097); the four collections added to the preview (D-098).
    And, as for the taps (D-062), whether the lock check should hold a listing's paths. His merge of #38 approved them
    as built (D-099); none is answered in words, so each stays open to him. "ok done" came after the merge, so the
    opening six are not added.

47. **The sanitary category's build** (D-100, D-101), each built and listed in its pull request: which pieces each
    sub-category lists (seats and fittings under Toilets or Bidets? a washbasin with cabinet under Washbasins, as
    built?); the vocabulary of kinds and mountings and their Greek, with Semi-recessed and Undercounter added; the
    cases where the maker's words disagree (D-100, point 4); Bathtubs shown empty and never indexed; the menu, which
    still says «Λεκάνες – Μπιντέ» until the frame is exported again (D-101, point 8); the order by number («Teseo 75»
    before «Teseo 140»); the search example; the help band's placeholders and the proposal's two sentences for them.

- **The taps category (D-060 to D-067)**, listed in its pull request: the cards' facts where the proposal's lines are
  not in the records (D-061), the order and the uses' pictures (D-063), the assistance band's placeholders and the
  proposal's two sentences for them (D-064), the title, description and `ItemList` (D-066), the lock of a page with no
  records of its own (D-062), and the proposal's two questions (Collections first; a code goes to Products). His merge
  of #25 approved them as built (D-068); none is answered in words, so each stays open to him. Also, from the lock:
  whether `npm run locks:check` should learn a listing's kind of lock, one that reads the records of a category
  without drawing their own pages, so that the paths the taps category reads are held by the check and not only
  written in its document. Today the lock keeps `records: null` and the check holds its layout files only. The
  smallest picture worth collecting and what to look at once it is live are not settled for this lock either
  (as questions 16 and 17 for the tile collection).

48. **The performance upgrade** (D-103 to D-107), each built and listed in its pull request, each his to change:
    (a) Terracotta → Florim → Mattone gives 1 collection and 8 products on `main` and on the branch; he named 9
    (D-105, point 9). (b) The addresses of the later pages of a list, `…/page/2/` and `…/products/page/2/` (D-104,
    point 7). (c) The words of the plain links without script and of a later page's title; the line a failed request
    shows (D-105 to D-107). (d) The sanitary cards' finish list fetched when opened, and a link to the product page
    without script (D-107). (e) Typing «σ»: the tiles and sanitary pages also find a final «ς», the taps page does not,
    as `main` (D-106, D-107). (f) The taps collections' list filled when the filters open (D-106). (g) Which page
    cache the host will run, so its purge is hooked. (h) The largest paint on a phone: compression on the host, the
    frame's assets and smaller pictures for cards are outside these families and need his decision to take up.

49. **The sanitary collection page's build** (D-109, point 2), each built and listed in #53, each his to change: the
    order of a collection's products (one of each installation in turn) and of the collections; a card named by its
    type or its name; sizes «53 × 37 × 26 cm» with the record's decimal mark; the collection's own photographs before
    its products'; a finish's own code on the card; the other key facts in the collection's list; a maker's choice
    opening its page. Also: the collection page type's budgets, still placeholders (`"measured": false`), to be set
    on staging; a mounting for a built-in bath (`docs/design/collect/sanitary.md`, proposal 5).

50. **The audit's three workstreams** (D-115, D-116, D-117), each built and listed in its pull request, each his to
    change. Search (#63): whether showrooms are found; a collection card's second count, whose word per category no
    record states; result groups paged at 24. Business data (#64): the Site Title as the Organization's name
    («Αφοί Δελή Ε.Ε.» and its English form); a showroom's name and type; a source for the country, the coordinates
    and a logo; description texts for the home, contact, showrooms, each showroom, the brands index and the unbuilt
    categories. The base (#65): a lock of its own for `inc/family.php`; when to bound the older pages measured over
    their budgets (tile collections read up to 10 records, products 5, `zucchetti-veloce` 361 KB and 122 queries).
    The search's three points are answered (D-118): no showroom, no second count, paging at 24. The frame, the home
    and the pictures were chosen on 18 December (question 51). Still not chosen from the audit: a host.

51. **The round of 18 December** (D-119, D-120, D-121), each built and listed in its pull request, each his to
    change; he said "whatever you think is best" to the coordinator's design. The frame (#68): the menu's rules as
    written into `navigation.json`; the menu's data fetched when the menu opens rather than printed in every page;
    the home inside the frame's lock, the contact page outside it; the menu panel's two group titles still in
    `core.js`. The home (#69): its rules in `navigation.json`; three brand names (Quadro, Nicolazzi, Ceràmica Ferrés)
    and one picture description carried word for word from the pack, since no record holds them; a space's picture by
    the earlier site's rule; the brand logos no longer preloaded; `home.js`'s own sentences. The pictures (#70): the
    ladder of widths and its 0.8 rule, the qualities (WebP 80, JPEG 82), the `sizes` of each slot, enlarged views
    showing the original; `zucchetti-veloce`, already over its HTML budget on `main` (361 KB), is 414 KB with the
    `srcset` (no budget was changed); 188 pictures still lack `width` and `height` because their records give no
    pixel size (44 product cards), as on `main`; the two layout shifts under "Not checked". Where the pictures live
    for good is still question 6: he chose the Vercel store "for now" (his "yes" to that recommendation).

52. **The interface rules over the site** (D-218). For his word:
    - The home opens on a photograph with its words on paper beneath, since no gradient may carry them; and it has no company band.
    - «Όλες οι συλλογές» in the footer opens an old page that shows 13 of 180 collections: build it as a list, or drop the link.
    - The four spaces pages: keep or retire.
    - Logos of Treemme, Nicolazzi, Original Parquet, Provenza and WOW, and one-colour files of Florim and Scavolini.
    - A tap's finish without a photograph shows a large «Εικόνα σε αναμονή»: keep it, or keep the photograph with a line that says
      it shows another finish.
    - Whether `AGENTS.md` gives the designer models the same rules.

### Questions of the tap collection's build (D-050 to D-057)

His merge of #24 approved each as built (D-058); none is answered in words, so each stays open to him.

- **The order of the models.** The proposal asks whether its hand-picked opening mix reflects what he shows clients
  first. The build orders by type in turn (D-051). An order of his own needs `order` written in the product records.
- **The designer credit.** Kept on each model, as the proposal recommends; the collection's credit is not shown.
- **Zucchetti Octo X's configurator** (the standing decision of 2026-11-22) is not built: its data is not in the
  records (D-050).
- **Treemme Aurelia's models** print their code only as a key fact («Code»), which the design does not show, and list
  no finish: the page cannot tell which finishes each comes in.
- **Fima's and Treemme's finishes** have no swatch picture in the records: their discs show the dot grid.
- **The facts' order**, the caption under the photographs and the build's five look decisions of D-055.
