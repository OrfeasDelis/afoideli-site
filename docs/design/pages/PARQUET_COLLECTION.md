# Parquet collection page

The page specification of the parquet collection family, step 2 of `docs/page-workflow.md`. Written on 21 December
2026 from the proposal the owner merged, GPT's, in `docs/design/proposals/parquet-collection/` (pull request #105,
merge `1e3c167`), on the form of `docs/design/PAGE_SPEC_TEMPLATE.md`. One template draws every collection whose record
has `category: parquet`: today one, Original Parquet Impregnati, the pilot. Decisions: D-190 (the build), D-191 (the
record's grades and colour photographs), D-192 (the request band names a parquet article).

## Identity and status

| Item | Entry |
| --- | --- |
| Page family and visitor task | `parquet-collection`. Someone choosing a wooden floor sees each shade's grain and its floor in a room, asks for a sample of one shade, and finds the exact article (shade, format, grade) with its code |
| Routes and languages | `/collections/<slug>/` and `/en/collections/<slug>/`, for a record with `category: parquet`. The pack drew Impregnati's page until now |
| Primary action | «Ζητήστε δείγμα» / "Request a sample" of the chosen shade. Then, for an exact article: save it, or ask about it |
| Pilot | `original-parquet-impregnati` (`docs/design/PILOTS.md`) |
| Design status | Approved baseline: the owner merged #105 on 20 December 2026; his brief of that evening: "Orfeas has approved the designs. No further design confirmation is needed for these seven collection templates. Each build, its lock and any production release still follow the repository's review process." (D-180) |
| Data status | Pilot mapped: grades and the sheet's 121 codes in the record by the digest (D-191); eight shade photographs and two grade photographs wait for their files |
| Implementation status | Built in pull request `parquet-collection-build`; a draft lock |
| Approved decisions | D-092 (the order), D-178 and D-180 (v2 families), D-190, D-191, D-192 |
| Assumptions awaiting the owner | Listed under "Decided by the build, for the owner" |

## Layout and information

| Section in reading order | Visitor question | Field keys | Required condition | Behaviour when absent |
| --- | --- | --- | --- | --- |
| 1. Trail | Where am I? | `category` (its term's name), `name` | Always | – |
| 2. Opener: maker, name, photographs, summary, facts line, jump | What is it and who makes it? | `brand` (name, page), `name`, `media.hero`, `media.card`, `media.gallery[]`, `summary`, count of `colours[]`, count of `grades[]` | Always | No photograph: the pending frame. One photograph: no arrows and no counter. No grades: the facts line names the shades only |
| 3. Shades of oak (`#range`) | How do the shades differ? Which can I sample? | `colours[]`: `id`, `name`, `swatch` (the whole strip), `setting` (the room photograph) | `colours[]` has an entry | A shade without `setting`: the pending frame with its name. Without `swatch`: its name only. No shades: the section is left out, and so is the jump |
| 4. Format and grade (`#formats`) | Which board, which pattern, how knotty? | `formats._[].format` (name and printed size), `formats._[].grade`, `formatLegend[]`, `grades[]`: `name`, `symbol`, `image` | A size row | No grades: the grade group is left out. A grade without `image`: its name only. No size row: the section is left out |
| 5. Technical details (`#details`) | Which code do I give the showroom? Heating, emissions, thickness? Files? | `formats._[].codes` with the row's format and grade; `keyFacts[]`, `thickness[]`, `facts[]`; `downloads[]` | Codes: at least one. Facts: any. Files: any | No code: no table and no article actions, the shade's sample stays. Pairs the sheet prints for some shades and not this one are named as questions, with no code. No files: the files' heading is left out |
| 6. The request band (`#enquiry`) | How do I contact Afoi Deli? | `enquiry.types` | Always | The frame's band |

On a phone the opener stacks (name, photographs, summary); the shades show the floor first, then the nine strips three
across, then the chosen strip and the sample request; the formats come before the grades; the table's chosen row and
its actions come before the facts. From 761 px the shades and the technical details stand in two columns, and the
formats and grades side by side. Frames: the room photograph 4:5 (4:3 on a phone), the strip whole at its own
1000 × 227, the grade photograph whole at its own 400 × 908.

Without script the page is complete: every shade with its photograph and strip, every format and grade, the whole
table of codes (scrolling in its own labelled region, its first column pinned), the facts and the files. The radios,
the sample request and the article actions appear when the script is ready.

### Interaction

- Three radio groups: shade, format, grade, native radios with arrow keys. The shade alone changes the room photograph
  and the strip; a format or grade never changes a picture (no photograph shows one format or grade).
- For the chosen shade a format is offered when it has a code in that shade under some grade; a grade is offered when
  the chosen format has a code in that shade and grade. A choice that stops matching moves to the first that remains,
  formats then grades, and the status line says the whole result.
- The table shows the chosen row alone, its code large, `aria-current` on it; the status line (`role="status"`) reads
  «Impregnati · Noce Miele · DOGHE TOSCANE 190 · Standard Prime · DT/RO/2/SX».
- Where the chosen shade lacks a pair the other shades have (Milano Eleganza's two chevrons, Noce Scuro's Tre Formati
  in Standard Prime), a line names the pair and «Ρωτήστε για τον συνδυασμό» asks about it, with no code.
- The choice has an address: `?col=<shade id>&fmt=<format key>&grd=<grade id>`, checked whole against the record (a
  wrong or partial query is ignored, never repaired); the canonical address carries no query; the other language's link
  keeps it. `?col=` alone opens on that shade. The format key is the slug of the format's printed name
  («DOGHE TOSCANE 190» → `doghe-toscane-190`).
- The page opens on the first shade, its first format with a code, and its first grade with one (Impregnati: Noce
  Miele, DOGHE TOSCANE 190, Standard Prime, `DT/RO/2/SX`, as the proposal's notes ask).

### Actions (D-125)

| Action | Names | Where it goes |
| --- | --- | --- |
| «Ζητήστε δείγμα» / "Request a sample" | The shade only: `?col=` | The request band, type samples |
| «+ Αποθήκευση» / "+ Save" | The exact article: `?col&fmt&grd` | The saved list (`AFD.saved.toggle`), with the strip as its picture |
| «Ρωτήστε για το είδος» / "Ask about this article" | The exact article | The request band, type info |
| «Ρωτήστε για τον συνδυασμό» / "Ask about the combination" | Shade, format and grade, no code | The request band, type info |
| «Ζητήστε το αρχείο» / "Request file" | The file: `?doc=` | The request band, type info |

«Στο moodboard» / "Add to board" is **not built** (D-190, 4): the Moodboards selection route does not place a
collection's article that has no product record, and changing it is the Moodboards lock's scope.

## Labels

Interface words, in the family's file (`afoideli_pc_labels()`); content never comes from here.

| Key | Greek | English |
| --- | --- | --- |
| range | Αποχρώσεις δρυός | Shades of oak |
| shade | Απόχρωση | Colour |
| grain | Νερά ξύλου | Grain detail |
| sample | Ζητήστε δείγμα | Request a sample |
| range_note | Οι φωτογραφίες δείχνουν την απόχρωση του ξύλου. Οι διαστάσεις και η διαλογή επιλέγονται χωριστά. | The photographs show the colour of the wood. Format and grade are chosen separately. |
| formats | Διαστάσεις και διαλογή | Format and grade |
| pattern | Σχέδιο τοποθέτησης | Laying pattern |
| grade | Διαλογή ξύλου | Wood grade |
| grade_note | Ενδεικτικά δείγματα διαλογής, ανεξάρτητα από την απόχρωση. | Grade references, independent of the colour. |
| details | Τεχνικά στοιχεία | Technical details |
| codes | Κωδικοί ανά απόχρωση, διάσταση και διαλογή | Codes by colour, format and grade |
| code / format | Κωδικός είδους · Διάσταση | Article code · Format |
| save | Αποθήκευση | Save |
| ask_article | Ρωτήστε για το είδος | Ask about this article |
| ask_pair | Ρωτήστε για τον συνδυασμό | Ask about the combination |
| no_code | Χωρίς δημοσιευμένο κωδικό | No published code |
| thickness | Πάχος | Thickness |
| files | Έγγραφα της %s | %s documents |
| request_file | Ζητήστε το αρχείο | Request file |
| explore | Δείτε τις αποχρώσεις | Explore the colours |
| count_shades | %d αποχρώσεις | %d colours |
| count_grades | %d διαλογές ξύλου | %d wood grades |

## Field mapping (step 3)

| Field the page shows | Outcome | Record field, or how |
| --- | --- | --- |
| Name, maker, maker's page, category | Exists | `name`, `brand` → the brand record's `name`, `/brands/<slug>/`, `category` → its term |
| Summary | Exists | `summary` (the maker's words, translated; the record's own, not GPT's draft) |
| Opener photographs | Exists | `media.hero`, `media.card` (when another file), `media.gallery[]` |
| Facts line (shades, grades) | Derived | Count of `colours[]`, count of `grades[]` |
| Shade: name, strip | Exists | `colours[].name`, `colours[].swatch` |
| Shade: room photograph | New, the maker states it (D-191) | `colours[].setting`, written by the digest from the sidecar's `settings` where collected.json gives that file as the colour's `roomPhoto`. Impregnati: Noce Miele's now; eight wait for their files |
| Format: name and size | Exists, derived | `formats._[].format`, as printed («DOGHE TOSCANE 190: πλάτος 190 mm. – μήκος 1.900 mm**»): name before «: », size after |
| Format key of an address | Derived | Slug of the printed name |
| Legend of the marks | Exists | `formatLegend[]` |
| Format's laying pattern group (planks, mixed widths, herringbone and chevron) | Not built | No field: the maker prints no grouping. Awaiting the owner (below) |
| Grade: name, mark | New, the maker states it (D-191) | `grades[].name`, `grades[].symbol`, from collected.json's `collection.grades` |
| Grade photograph | New, the maker states it (D-191) | `grades[].image`, from the sidecar's `grades[].image`. Impregnati: none on file yet |
| Grade criteria (knot diameters, the 5 % tolerance) | Unknown | Not in collected.json; the research folder transcribes the maker's grading page. Collected again before it is shown |
| Article code by shade, format, grade | New, the maker states it (D-191) | `formats._[].codes[<colour id>]` on the row of `grade`; the sheet's columns, `sizes[].sheetCodes.grades`; withheld codes left out (`withheld`) |
| Technical facts | Exists | `keyFacts[]` (label, value), `thickness[]` (as printed, with its mark), `facts[]` |
| Files | Exists | `downloads[]`: label, type, status `request` |
| Request types | Exists | `enquiry.types` |
| Search title and description | Exists | `seo.title`, `seo.description`, else name · maker · Afoi Deli, and `summary` |

## Data, loading and budgets

| Item | Entry |
| --- | --- |
| Page type | `collection` (`afoideli-core/config/budgets.json`) |
| Reads | The collection's record (one), its brand's record (its name), the category's term; nothing else. No product records: a parquet collection has none |
| First HTML | The head tags and structured data; the trail, maker, name, photographs, summary and facts line; every shade with its strip and room photograph; every format and grade; every code of the record (Impregnati: 121 rows, bounded by the record's own shades × formats × grades); the facts and the files; the request band |
| On demand | Nothing. The script reads only what the server sent |
| Missing data | As "Layout and information", per field. Never an invented value |
| Caches stale when | The collection's record, its brand's name or the category's term changes; `wp afd import` publishes and empties the caches it knows |
| Addresses | The page in two languages. `?col`, `?col&fmt&grd` are states of the one page (canonical without query, never in a sitemap) |
| Tests | `tests/wp/suites/parquet-collection.mjs` (the pilot in both languages, a record that holds little, the budgets), `tests/scripts/digest/digest-impregnati.test.ts` (the record is the digest's), `tests/content/integrity.test.ts` |

## Search and publication

| Decision | Requirement | State |
| --- | --- | --- |
| Visitor intent and identity | The collection, by its maker, distributed by Afoi Deli | Decided |
| Visible answers | The shades, formats, grades and every code in the HTML, in a labelled table; the facts as printed | Built |
| Readable structure | One h1 (the name). H2: «Αποχρώσεις δρυός», «Διαστάσεις και διαλογή», «Τεχνικά στοιχεία»; H3 «Σχέδιο τοποθέτησης», «Διαλογή ξύλου», «Έγγραφα της Original Parquet»; the band's own heading | Built |
| Metadata | Title `seo.title`, else «Impregnati · Original Parquet · Αφοί Δελή»; description `seo.description`, else the summary; the social picture the record's card | Built |
| URLs and translations | Canonical each language's own address without query; `hreflang` el, en, x-default | Built |
| Options and discovery | A choice's address is never canonical and never in a sitemap; the codes are found by the site search as its mapping reads them | Decided |
| Structured data | `CollectionPage` about the collection and its maker (Brand), with the trail; no Product, Offer, price, stock, GTIN or code | Built |
| Media | Alt text from the record; the first photograph eager, every other lazy, with its widths | Built |

| Question | Answered by | Field | When empty |
| --- | --- | --- | --- |
| Who makes it and which wood is it? | Opener, technical details | `brand`, `keyFacts` (Wood species) | Name and maker only |
| Which shade can I sample? | Shades of oak | `colours[]` | Section left out |
| Is the photograph my exact format and grade? | The note under the shades | Interface words | – |
| What formats are there? | Format and grade | `formats._[].format`, `formatLegend` | Section left out |
| Which code is Noce Miele in DOGHE TOSCANE 190, Standard Prime? | The table, its row in the first HTML | `formats._[].codes` | No table; the sample request stays |
| Underfloor heating? Thickness? Emissions? | Technical details | `facts[]`, `thickness[]` | Left out |
| Can I have the sheet or the care manual? | Files | `downloads[]` | Left out |

## Decided by the build, for the owner

Each is the safe, reversible choice where the proposal, the rules and his decisions are silent; each is listed in the
pull request and in D-190.

1. **The opener's facts line** names the count of shades and of grades («9 αποχρώσεις / 2 διαλογές ξύλου»); the
   proposal's «Σανίδες πάχους 15 mm» rewrites the printed thickness («mm. 15 (nobile 4 mm.)*»), which the technical
   details show as printed.
2. **The opener's photographs** are the record's (Noce Miele's room, once): the proposal's editorial sequence (Noce
   Chiaro, Noce Miele, Noce Coffee) needs those files in the store and an order the record does not hold.
3. **No grouping of the formats** under «Σανίδες», «Μικτά πλάτη», «Ψαροκόκαλο και σεβρόν»: the maker prints no
   grouping, and a field for it would be Afoi Deli's editorial choice. The formats stand in the maker's order.
4. **The formats' names and sizes as printed** («DOGHE TOSCANE 190», «πλάτος 190 mm. – μήκος 1.900 mm**»), not the
   proposal's «Doghe Toscane 190», «190 × 1900 mm».
5. **The grades show their names and marks only**: their criteria (knot diameters, the 5 % allowance) are not yet in
   collected.json, and the grade photographs are not in the store.
6. **The technical details** show the record's key facts, its thickness as printed and its facts as sentences, not the
   proposal's five rewritten pairs.
7. **The request band** is the frame's, with its own heading; the proposal's «Ρωτήστε για το Impregnati» is not used.
8. **No «Στο moodboard»** (D-190, 4).
9. **The summary** stays the record's (the maker's words); GPT's drafts (the research folder's summary, the grade
   lines) are listed for the owner, not used. The one GPT text used is the alternative text of Noce Miele's room
   photograph (D-179, 3, on its pull request #102), checked against the photograph's own caption.
