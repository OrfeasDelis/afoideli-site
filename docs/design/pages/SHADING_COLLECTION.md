# Shading collection page

The page of a collection whose record has `category: shading` («Σκίαστρα», "Sunbreaks"): its modules, the colours each
comes in beside the photograph of a setting, the way the modules form a pattern, and the maker's facts, tests, packing
and files. Built from GPT's design, pull request #107 (`docs/design/proposals/shading-collection/`), which the owner
merged on 20 December 2026; the build is D-193, the pilot's mapping D-194.

## Identity and status

| Item | Entry |
| --- | --- |
| Page family and visitor task | `shading-collection`. An architect or a homeowner sees the openings of the module at scale, compares its colours, reads its size, its use and the maker's tests, and asks for a sample of one module in one colour |
| Routes and languages | `/collections/<slug>/` and `/en/collections/<slug>/`, for every collection record with `category: shading` |
| Primary action | Request a sample of the chosen module in the chosen colour («Ζητήστε δείγμα» / "Request a sample") |
| Pilot collection | `mutina-emisferi` (`docs/design/PILOTS.md`) |
| Design status | Approved baseline: #107, merged by the owner (D-180's brief: "Orfeas has approved the designs") |
| Data status | Pilot mapped (D-194): packing, the module's application and the glaze line added from the maker's sheets; the six new photographs and their credits await the owner's archive |
| Implementation status | Built on the shared base (`inc/family.php`), checked on a disposable WordPress (`tests/wp/suites/shading-collection.mjs`) |
| Last reviewed | 21 December 2026, branch `shading-collection-build` |

**Decided.** The proposal's sections, in its order; one page per collection, the finish never its own page; no price,
stock or code that the maker does not print (D-194: Mutina prints no article code for Emisferi).

**Unresolved, awaiting the owner** (the pull request lists them): the photographs the design shows that are not in the
picture store (five of Nicolò Panzeri's and the Light Blue counter), their credits, the CAD archive, GPT's draft copy
in place of the maker's introduction, and the build's own choices listed under "Decided by the build".

## Layout and information

| Section in reading order | Visitor question | Field keys | Required condition | Behaviour when absent |
| --- | --- | --- | --- | --- |
| Trail | Where am I? | `category` (its term's name), `name` | Always | The category step is left out when its term has no name |
| Opener: maker, h1, gallery | What is it, by whom? | `brand` (name, profile), `name`, `media.hero`, `media.wide`, `media.portraits`, `media.gallery[]` | Always | No hero: the card. No picture at all: the theme's «Εικόνα σε αναμονή». One picture: no steps, no counter |
| Opener: description, facts line, jump | What is it for, how big? | `intro` (else `summary`); the products' key facts «Nominal size» and «Use», where every module states the same | Description always | A fact the modules do not share is left out; no module, no jump |
| One module, n colours (`#range`) | What will my colour look like? | Products' `name`, `finishes[]` (documented, not separate): `name`, `swatch`, `image` → `gallery[]`; `finishSettings[]` → a picture of the collection; `facts[]` | At least one documented finish | No product or no finish: the section is left out. No setting: the module's photograph alone. No module photograph: «Εικόνα σε αναμονή» in its square |
| The pattern (`patterns`) | How does the pattern change? | `patterns.title`, `patterns.body`, `patterns.pictures[]` → pictures of the collection | `patterns` with at least one picture that has a file | Left out |
| Technical details and files (`#documents`) | Where can I use it, what is supplied, which files? | Products' `keyFacts[]`, the collection's `keyFacts[]` (a value already shown is not repeated), `technical`, `packing`, `downloads[]` | Any of them | Each part left out on its own; the whole section when none |
| Request band | How can I discuss this? | The frame's band; `enquiry.types` | Always | The frame's |

On a phone the opener stacks maker, name, gallery, description; the range shows the two views side by side, the swatches
in one row and the actions in two columns; the pattern stacks text, the portrait, then the wide photograph; the module's
facts and the two disclosures come before the files. From 761 px and from 1051 px the grids are the proposal's
(`proposal.css`), carried into `assets/css/shading-collection.css`.

### Decided by the build, for the owner

Things the proposal does not settle, decided by `docs/rules/design.md` and the records, each reversible:

1. **The range's heading** is written from the counts: «Ένα στοιχείο, τρία χρώματα» / "One module, three colours" for
   one module in three colours, with the numbers one to ten as words and digits above. Several modules: one radio group
   of every module's colours, each choice named «module · colour».
2. **The range's line under the heading** is the collection's `facts[]`, the record's short fact lines.
3. **The setting beside a colour** is Afoi Deli's choice, `finishSettings[]` (D-194), never guessed from a picture's
   alternative text. Emisferi's Beige takes the card's photograph (the Beige wall); Light Blue and Brown show the
   module alone until their photographs are on file.
4. **The opener's gallery** is the hero, the wide photograph, the portraits and the gallery, without the pictures the
   range or the pattern shows; the card is shown only when nothing else is.
5. **The technical section's sub-heading** is «Το στοιχείο» / "The module" (the proposal's «Το κεραμικό στοιχείο»
   names a material that a later collection may not share); the files' heading is «Αρχεία της <maker>» / "Files from
   <maker>".
6. **The tests table** shows every row and column of `technical` as printed, the maker's «Value required» included,
   with the source line under it.
7. **Packing** is a list of label and value when the maker prints one row, a labelled table when it prints more.
8. **The caution under the files**, «Τη στήριξη και τις απαιτήσεις του τόπου εγκατάστασης τις επιβεβαιώνει ο μελετητής
   του έργου.» / "The project designer confirms the anchoring and the requirements of the place of installation.", is
   an interface line of this family, shown with the files; it states no value.
9. **Request a sample** and **Request file** hand the request band the module in its colour (`/products/<slug>?fin=`)
   or the file (`?doc=`), as the tap collection does; the server names them from the records (D-195).
10. **A choice of more than twelve colours** shows every panel (the switch without script is written for twelve).

## New or changed fields

All optional; `schema/VERSION` stays 4 (D-182's rule for an optional field). The sidecar writes them
(`scripts/lib/digest`), D-194.

| Logical key and entity | Type and unit | Source and locator | Localized? | Validation and scope | Owner |
| --- | --- | --- | --- | --- | --- |
| `finishSettings[]` on a collection | `{ product, finish, picture }`; `picture` is `card`, `hero`, `wide` or a position of `media.gallery` | Afoi Deli's choice of a setting that shows that colour | No | The product is one of the collection's, the finish one of its documented finishes, the picture exists; one entry per product and finish | Editor |
| `patterns` on a collection | `{ title, body, pictures[] }`, one or two pictures as above | The maker's laying scheme (Emisferi: technical sheet p. 9) and its photographs | Title and body | Pictures exist and are not the hero | Editor, from the maker's drawing |
| `packing` on a collection | The shape of `configurations`: source, columns, rows of printed cells | The maker's packing table | Labels and source | Cells as printed, never converted | Maker |
| `credit` on a picture | Text as the maker credits it | The maker's credits | No | — | Maker |

## Relationships and interaction

- A colour choice is a native radio group, one per page; the panel of the chosen colour (its two pictures, its link
  and its actions) is shown by CSS without script. `?fin=<finish>` chooses it on arrival (script). The link goes to the
  module's own page with `?fin=`; the canonical stays the collection's.
- «+ Αποθήκευση» saves the module in that colour (`SaveToggle`, id `<product>-<finish>`, kind `selection`); «Στο
  moodboard» asks the Moodboards selection route (D-160) with `?fin=`; «Ζητήστε δείγμα» opens the request band with type
  `samples` and the module in that colour attached.
- Enlarging a picture opens a native modal dialog: Escape, «Κλείσιμο» and the backdrop close it, focus returns.
- Under reduced motion nothing moves.

## Assets and documents

| Slot | Role | Source | Crop | Alt or caption | Missing |
| --- | --- | --- | --- | --- | --- |
| `media.hero` | Opener | Maker's photograph | 1.1 phone, .86 tablet, 1.32 wide, the record's `position` | Its alt; its caption and credit | The card |
| `media.gallery[]` | Further opener photographs, the settings and the pattern | Maker | As above, 4:5 in the range | Alt; caption and credit | Left out |
| Product `gallery[finish.image]` | The module isolated | Maker | Square, contained | Its alt | «Εικόνα σε αναμονή» |
| Finish `swatch` | The radio's picture | Maker | Square, contained | `alt=""` beside the printed name | The name alone |

## Data, loading and budgets

| Item | Entry |
| --- | --- |
| Page type | `collection` (budgets in `afoideli-core/config/budgets.json`) |
| Reads | The collection's record; the brand's; each published product of the collection (at most 24, in `order` then name); the category's term name. No listing table |
| First HTML | Head tags and structured data; trail, maker, h1; every opener picture (the first eager and preloaded, the rest lazy); every colour of every module with both pictures, link and actions; the pattern; every fact, test row, packing cell and file request |
| On demand | The Moodboards selection route, when a visitor adds a colour to a board; the original picture, when a picture is enlarged |
| Missing data | Per section, above. Nothing is invented: a silent field leaves its line out |
| Caches stale when | `wp afd import` writes the collection, a product of it, its brand or the category's term; the frame's build. Saved items and boards are the browser's |
| Addresses | The page in each language. `?fin=` chooses a colour; it has no canonical of its own and no sitemap entry |
| Tests | `tests/wp/suites/shading-collection.mjs`: the pilot in both languages, a sparse copy of it (no products, no hero, no gallery, no technical table), the budgets; `tests/content/integrity.test.ts` for the new references |

## Search and publication

| Decision | Requirement | State |
| --- | --- | --- |
| Identity | The collection by its maker; Afoi Deli distributes it | Built |
| Visible answers | Size, use, colours, tests, packing, files in the HTML before script | Built |
| Structure | One h1, the collection's name; h2 per section; h3 «Το στοιχείο» and the files | Built |
| Metadata | `seo.title` else «<name> · <maker> · Αφοί Δελή»; `seo.description` else `summary` (the tile collection's head) | Built |
| URLs and translations | Canonical without a query, `el`, `en`, `x-default` where both are published | Built |
| Options | `?fin=` is never canonical, never in the sitemap | Built |
| Structured data | `CollectionPage` about the collection and its maker, `BreadcrumbList`, an `ItemList` of the modules; no Product, Offer, price, availability, rating, GTIN or code | Built |
| Media | First picture eager and preloaded, all others lazy, each with `srcset` and the measured `sizes` | Built |

| Customer question | Visible section / field | Evidence | When missing |
| --- | --- | --- | --- |
| What is it, who designed it? | Opener: maker, name, `intro` | The maker's text | The summary |
| Which colours exist? | Range: each documented finish | The maker's colour list | The section is left out |
| Can I see a colour at scale? | Range: the setting beside the module | `finishSettings` | The module alone |
| Why might the tone change? | Range: `facts[]` | Catalogue p. 4 | Left out |
| How big is it, where can I use it? | Opener facts line; the module's facts | Product key facts, the collection's | Left out |
| Which profiles and packing? | The module's facts; Packing | Key facts; `packing` | Left out |
| What does the maker report? | Tests and standards | `technical` | Left out |
| Can I have the files or a sample? | File requests; Request a sample | `downloads[]`; the module's finishes | The request band alone |
| Anchoring, joints, solar performance for my project? | The caution under the files | None: no value is asserted | Always the caution |

## Verification and handoff

| Scenario | Expected result | Actual |
| --- | --- | --- |
| Representative content | The pilot: one module, three colours, Beige's setting, tests, packing, two files | `tests/wp/suites/shading-collection.mjs` |
| Sparse information | No module, no hero, no gallery, no technical table: opener with the card, no range, no empty heading | The suite's sparse copy |
| Greek and English | Both, same structure | The suite |
| Search, categories and enquiry links | The category and the maker's profile link to the page; the band names the module in its colour | The suite |

Next: the owner's archive for the six photographs and their credits (a data pull request), then the lock.
