# Natural material collection page

The page of a collection of natural materials (`category: natural-materials`): a range of named colours, each a code
and a name, chosen by its sample, compared two at a time, with the maker's test results per colour, the slab and the
sheet. Designed by GPT on Euval Matheria (pull request #106, merged on 20 December 2026 as `dcc87f2`,
`docs/design/proposals/natural-material-collection/`) and built in the pull request of the branch
`natural-material-collection-build` (D-187 to D-189).

## Identity and status

| Item | Entry |
| --- | --- |
| Page family and visitor task | `natural-material-collection`. Choose a colour of the range by its sample, see it large, keep it beside a second, read the maker's measured values for it, and ask for a sample or its sheet |
| Routes and languages | `/collections/<slug>/` and `/en/collections/<slug>/`, for every collection record with `category: natural-materials` |
| Primary action | Request a sample of a colour (the band's type `samples`, the colour attached) |
| Pilot | Euval Matheria, `euval-matheria` (`docs/design/PILOTS.md`) |
| Design status | Approved: the v2 proposal, pull request #106, merged by the owner, with his brief "Orfeas has approved the designs" (D-180's brief, for the seven v2 collection designs) and "Start building the 5 new collection templates" (21 December 2026) |
| Data status | The pilot's record is the digest's, as before; this build adds Afoi Deli's short description of each colour (`colours[].desc`, the draft copy of D-179). The slabs and the two other still lifes are not in the picture store: the page shows its behaviour when absent until they are uploaded |
| Implementation status | Built on a disposable WordPress (SQLite, free Polylang); see the pull request |
| Approved decisions and open points | D-187 (the build), D-188 (the fields), D-189 (Add to board on the choices route). Everything marked **awaiting the owner** below |

### Decided by the build, for the owner

Each is a safe, reversible choice the proposal or the rules left open; each is listed in the pull request.

1. **The colours keep the record's word.** The proposal says «αποχρώσεις» / "mixes"; the record says «Χρώματα» /
   "Colours" (`colours[].group`, the digest's `optionsGroup`) and «9 χρώματα» (`facts`). Content comes from the record,
   so the section's heading is the colours' group and the opener's facts line is `facts` and `applications`. The
   interface words (compare, sample, board) use «χρώμα» / "colour" to match. **Awaiting the owner.**
2. **The first colour shown** is the colour whose photograph opens the page (`media.card.caption` names it: «83.10
   KOREN»), else the first colour of the record. The comparison opens on the next colour in the record's order,
   wrapping (the proposal: KOREN, then TAKAI). No record field names a featured colour. **Awaiting the owner** (the
   proposal's question 1).
3. **A colour's column of the technical table** is the column whose heading reads its code and name («83.10 KOREN»);
   its **sheet** is the file whose English label ends with them («Technical data sheet 83.10 KOREN»). Derived from the
   record, never typed. A column or a file that matches no colour still prints: a column in the table, a file under
   the maker's documents.
4. **The table prints the record's values as printed** («7,6 N/mm²», «A1fl Μη εύφλεκτο»): the proposal moved the units
   into the row's label; the record does not split them, and the build does not parse a printed value. The required
   value, column 0 of the record, is printed last, under its own heading (the record's «Απαιτούμενη τιμή»). A cell the
   source leaves blank or no one has read shows «–». A row with no value at all is left out.
5. **No slip note and no catalogue note.** The proposal prints a caution on the slip classes and a note that the 2025
   catalogue covers six colours. Both are in the record's `unknown[]`, which is never shown to a visitor; no shown field
   holds them. They need an editorial field of their own if he wants them. **Awaiting the owner.**
6. **Add to board** places the colour's own sample as a visual reference, the choice `c:<colour id>` that the
   Moodboards index already holds for every natural-material colour, read through the existing route
   `GET /wp-json/afd/v1/moodboards/choices` (D-189). No file of the Moodboards lock changes.
7. **The whole-slab photographs** need the files in the picture store. Until they are uploaded the slabs section is
   the table and the sheet requests, titled «Τεχνικά στοιχεία» / "Technical data"; with one slab or more it is the
   proposal's «Πλάκες και τεχνικά στοιχεία» / "Slabs and technical data".

## Layout and information

Reading order; one template for every collection of the family. Classes are the proposal's (`.study`, `.s-*`, `.mt-*`);
the page's root is `main.nm`.

| Section in reading order | Visitor question | Field keys | Required condition | Behaviour when absent |
| --- | --- | --- | --- | --- |
| 1. Trail | Where am I? | `category`, `sub` (a step only where its sub-category has a page), `name` | Always | – |
| 2. Opener (`.s-opening`) | What is this and who makes it? | `brand` (linked), `name` (the one H1), the photographs: `media.hero`, `media.card`, then each colour's `still` in the record's order, each file once; `summary`; the facts line: `facts[]`, then the words of `applications[]`; the jump to `#range` | Always | No photograph: the theme's pending frame with «Εικόνα σε αναμονή». One photograph: no arrows, no counter. No summary, facts or colours: that line is left out |
| 3. Colours (`#range`) | Which colours are there, and how does one look up close? | `colours[]` with `status: documented`: `id`, `name`, `note` (the code), `swatch`, `desc`; the heading is the colours' `group` | One colour or more | No colour: the section is left out. One colour: no comparison. A swatch that fails: the pending frame, name and code kept, no board action. No `desc`: no paragraph |
| 4. Slabs and technical data (`#mt-specs`) | How does the pattern read on a whole slab, and what did the maker measure? | `colours[].slab`; `technical.columns`, `technical.rows[]` (`label`, `norm`, `values`), `technical.source`; the colour's sheet in `downloads[]` | A slab, a table or a matched sheet | Each part left out on its own: no slab, no photograph (never another colour's); no table, no table |
| 5. The maker's documents (`<details class="mt-files">`) | What else can I ask for? | `downloads[]` that match no colour | One such file | Left out |
| 6. The request band (`#enquiry`) | How do I ask? | The frame's band, with the record's `enquiry.types` | Always | – |

**Phone.** The opener stacks: trail, maker and name, the photograph, the summary, facts and jump. The colours are three
columns of square samples above the large view; in a comparison the two views stand side by side, each with its own
actions. The slab stands above the table; the table scrolls inside its labelled region with the property column held.
**Wide screen.** The opener is the proposal's two columns; the samples (5 parts) beside the view (6 parts); the slab
beside the table.

**Without script.** Every colour's large view, its description and its actions are in the HTML, one after another,
each reached from its sample by its fragment (`#mt-<id>`); every slab, the whole table and the documents' disclosure are
readable. With script, only the chosen one or two show.

## Behaviour

- **Choosing.** Without script each sample is a plain link to its view. The script makes the samples one radio group
  (`role="radiogroup"`, each `role="radio"`, `aria-checked`), as the proposal's script does: arrows move
  by column and row, Home and End go to the ends, Space or Enter chooses; focus stays on the sample. The chosen sample
  carries an outline and an underline; in a comparison the kept one a double rule. A polite announcement names the
  shown colour or colours.
- **Comparing.** «Σύγκριση δύο χρωμάτων» / "Compare two colours" keeps the chosen colour on the left and opens the next
  documented colour on the right. Choosing the left one swaps the sides; any other replaces the right one. «Ένα χρώμα»
  / "Show one colour" returns to one, keeping the left. The slabs and the table's columns follow the one or two shown.
- **The address.** A colour opens from its fragment (`#mt-koren`), and the fragment follows the choice (replaceState),
  so the language link and a request carry it back. A comparison is not in the address.
- **Requests.** «Ζητήστε δείγμα» / "Request a sample" hands the band the type `samples` and the colour as
  `/collections/<slug>?col=<colour id>`; a sheet's request hands it `info` and the file as `?doc=<key>`. Without script
  each is a link to the same address with `#enquiry` (so the proposal's rule hiding `[data-action]` without script is
  narrowed to the script's buttons). The server names each from the record (D-187); a comparison
  partner is never sent by implication.
- **Add to board** (D-189): the colour's sample, as a visual reference, on board A or B.

## Query parameters of a choice

| Key | Value | Names |
| --- | --- | --- |
| `col` | a colour's `id` | The colour, for a request: «Euval Matheria · 83.10 KOREN» |
| `doc` | a file's key (`afoideli_family_file_key()`) | A file, for a request: «Euval Matheria · Τεχνικό φυλλάδιο 83.10 KOREN (PDF)» |

Any other key, a value the record does not hold, or two keys together names nothing and is refused.

## Heading outline

- H1 the collection's `name`
  - H2 the colours' `group` («Χρώματα» / "Colours"), else «Χρώματα» / "Colours"
    - H3 each colour: its code and its name («83.10 KOREN»), all in the HTML
  - H2 «Πλάκες και τεχνικά στοιχεία» / "Slabs and technical data" (or «Τεχνικά στοιχεία» / "Technical data" without a slab)
  - H2 the band's own («Να το δούμε μαζί;»)

## Labels

Interface words only (`afoideli_nm_labels()`); every content word is the record's. From the proposal's wording table,
with «χρώμα» for «απόχρωση» (above, 1). **Awaiting the owner.**

| Key | Ελληνικά | English |
| --- | --- | --- |
| colours | Χρώματα | Colours |
| explore | Δείτε τα χρώματα | Explore the colours |
| compare | Σύγκριση δύο χρωμάτων | Compare two colours |
| single | Ένα χρώμα | Show one colour |
| hint | Επιλέξτε χρώμα για τη δεξιά πλευρά. Επιλέξτε ξανά την αριστερή για να αλλάξουν θέση. | Choose a colour for the right side. Select the left colour again to swap sides. |
| sample | Ζητήστε δείγμα | Request a sample |
| board | Στο moodboard | Add to board |
| specs / specs_only | Πλάκες και τεχνικά στοιχεία / Τεχνικά στοιχεία | Slabs and technical data / Technical data |
| results | Μετρήσεις της {maker} ανά χρώμα | {maker} test results by colour |
| property | Ιδιότητα | Property |
| sheet | Ζητήστε το τεχνικό φυλλάδιο (PDF) | Request data sheet (PDF) |
| request_pdf / request | Ζητήστε το PDF / Αίτημα | Request the PDF / Request |
| documents | Έντυπα της {maker} | {maker} documents |
| gallery, enlarge, prev, next, close, pending | as the tap collection's | as the tap collection's |

## Pictures and their alternative text

| Slot | Field | Alternative text |
| --- | --- | --- |
| Opener | `media.card`, `media.hero`, `colours[].still` | The record's `alt`: the colour and what lies around it |
| Sample | `colours[].swatch` | Empty: the name and code beside it say it |
| Large view | `colours[].swatch` | «{maker} {collection} · {code} {name}», then « · » and the colour's `desc` where it has one |
| Slab | `colours[].slab` | The record's `alt`; never a size read from the picture |

The first photograph of the opener is `fetchpriority="high"`; every other picture is lazy, with the store's widths
(`afoideli_family_srcset_attrs()`) and the `sizes` of its slot (`afoideli_nm_sizes()`).

## New or changed fields

D-188. Optional, so `schema/VERSION` stays 4.

| Key | Type | Source | Localized | Scope | Import owner | State |
| --- | --- | --- | --- | --- | --- | --- |
| `colours[].desc` | text | Afoi Deli (sidecar `optionDetails[].desc`), checked against the maker's colour page | EL/EN | A collection's colour | The digest | Filled for the pilot from the draft of D-179 |
| `colours[].slab` | ImageRef | The maker (sidecar `optionDetails[].slab`, a picture of `collected.json`) | alt EL/EN | A collection's colour | The digest | Built; the pilot's nine files await the picture store |
| `colours[].still` | ImageRef | The maker (sidecar `optionDetails[].still`) | alt EL/EN | A collection's colour | The digest | Built; NUREK's and TAKAI's await the picture store (KOREN's is `media.card`) |

## Field map

| Field the page shows | Outcome | Record path | Note |
| --- | --- | --- | --- |
| Name, maker, trail | Exists | `name`, `brand`, `category`, `sub` | |
| Summary | Exists | `summary` | The proposal's two sentences come from the research draft; the record's own is shown |
| Facts line | Exists | `facts[]`, `applications[]` | Applications in the site's words (`afoideli_word( 'site.applications.<id>' )`) |
| Opening photographs | Exists, New (maker) | `media.hero`, `media.card`, `colours[].still` | |
| Colour code and name | Exists | `colours[].note`, `colours[].name` | Codes are strings: «83.10», «83.20» kept |
| Sample and large view | Exists | `colours[].swatch` | |
| Colour description | New (editorial) | `colours[].desc` | D-179's draft, D-188 |
| Whole slab | New (maker) | `colours[].slab` | Awaiting files |
| Colour's technical column | Derived | `technical.columns[]` | Matched by «code name» |
| Required value | Exists | `technical.columns[0]`, `technical.rows[].values[0]` | |
| Colour's sheet | Derived | `downloads[]` | Matched by the label's English end |
| Other documents | Exists | `downloads[]` | Those matching no colour |
| Slip caution, catalogue scope | Unknown (for the page) | – | In `unknown[]` only; not shown (above, 5) |
| Sizes, thicknesses, finishes per colour, compressive strength | Unknown | – | No source ties them to a colour; never shown |

## Data, loading and budgets

| Item | Entry |
| --- | --- |
| Page type | `collection`: 300,000 bytes of HTML, 75,000 gzip, 3 record queries, 60 queries |
| Reads | The collection's record (one), its brand's record (one), the category's and sub-category's terms. No product record: the family has none |
| First HTML | Head tags and structured data; trail, maker, name; every opener photograph (the first eager); summary and facts; every colour's sample, large view, description and actions; every slab; the whole table; the documents; the band |
| On demand | Add to board: `GET /wp-json/afd/v1/moodboards/choices?ids=<collection>|c:<colour>`, one choice per action. Nothing else is fetched |
| Missing data | As "Layout and information" |
| Caches stale when | The collection's record, its brand's, the taxonomy, the site's words or a picture changes: every one goes through `wp afd import`, which empties the caches it knows |
| Addresses | One per language. `?col=` and `?doc=` are request addresses, canonical to the page; a fragment opens a colour. No comparison has an address |
| Tests | `tests/wp/suites/natural-material-collection.mjs` (the pilot and a sparse record, both languages, budgets); `tests/content/integrity.test.ts`; `tests/digest/` for `optionDetails` |

The gallery is bounded by the record's colours (one still life each at most) and the slabs by the same: a collection's
colours are its own short list, never a growing catalogue.

## Search and publication

| Decision | Requirement for this family | State |
| --- | --- | --- |
| Page identity | One maker's collection, named with its maker; Afoi Deli the distributor | Decided (`SEO_MEDIA.md`) |
| Title | `seo.title`, else `{Name} · {Brand} · Αφοί Δελή` / `· Afoi Deli` (`afoideli_tc_head()`) | Built |
| Description | `seo.description`, else `summary` | Built |
| The one h1 and the headings | The outline above, in the HTML before any script | Built |
| Canonical and languages | The page's own address without a query; `hreflang` `el`, `en`, `x-default` | Built |
| Indexing | `noindex` unless the stage is `production` and the record `published` with no `flags` (the base's rule) | Built |
| Sitemap | Published collections, both languages, no query and no fragment | Decided; the site's sitemap, later |
| Structured data | `CollectionPage` (about the collection and its `Brand`) and `BreadcrumbList` (`afoideli_family_collection_ld()`). No `Product`, `Offer`, price, rating, GTIN or colour code | Built |
| Social picture | `media.hero`, else `media.card` (KOREN's still life) | Built |
| Links | The maker's page, the category, the sub-category where it has a page | Built |

**What the patterns give for the pilot**

| | Greek | English |
| --- | --- | --- |
| Title | Matheria · Euval · Αφοί Δελή | Matheria · Euval · Afoi Deli |
| Description | Συλλογή terrazzo με μεγαλύτερες ψηφίδες, σε εννέα χρώματα, το καθένα με κωδικό και όνομα. | A terrazzo collection developed with bigger chips, in nine colours, each a code and a name. |

**The questions the page answers**

| Question | Answered by | Field | If empty |
| --- | --- | --- | --- |
| What is Matheria and who makes it? | Opener | `name`, `brand`, `summary` | Not published without them |
| Which colours are there, and their codes? | Colours | `colours[]` | Section left out |
| How do KOREN and TAKAI differ? | The two large views, their descriptions, their columns of the table | `colours[].desc`, `technical` | The views and values that exist |
| What did the maker measure? | The table, with each norm | `technical` | Left out |
| Can I see the whole slab? | Slabs | `colours[].slab` | Left out |
| Can I specify a finish, size or slip class for a colour? | Nothing: no source ties one to a colour | – | Ask (the band) |
| Can I ask for a sample or the sheet? | The actions and the band | `enquiry`, `downloads` | The band alone |

## Sparse records to test on

The suite writes `zz-test-natural-sparse` into its copy of the catalogue: one colour, no swatch, no `desc`, no
`technical`, no `downloads`, the card only. Its page holds the one h1, the one colour's code and name with the pending
frame, no comparison, no slabs section, no documents, and the band.

## Verification and handoff

| Scenario | Expected | State |
| --- | --- | --- |
| The pilot, both languages | Every section of the proposal the record can fill; every difference listed in the pull request | See the pull request |
| The sparse record | As above | `tests/wp/suites/natural-material-collection.mjs` |
| Without script | Nine views, the table's 54 values and the documents readable | The suite |
| Keyboard | Arrows, Home, End, Space and Enter on the samples; the compare button; the gallery's arrows | See the pull request |
| A request | A colour (`?col=`), a sheet (`?doc=`), the page; a stray key refused | The suite reads the request band's resolution |
| Other families | Unchanged | `npm run check`; `npm run test:wp` |
