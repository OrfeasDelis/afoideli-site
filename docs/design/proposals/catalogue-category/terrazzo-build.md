# Claude build brief · Natural materials → Terrazzo

Build the approved Greek and English Terrazzo experience on the latest main in a separate build pull request. Read [the design notes](NOTES.md), [the source index](euval-reference.json), the catalogue-category specification and lock, D-217 and D-223, and [the natural materials collecting guide](../../collect/natural-materials.md). Use the existing collection family and enquiry system. This folder contains a static review example. Keep the final WordPress build independent of its markup, data files, external image URLs and email drafts.

## 1. Reconcile the supplier data

Keep the existing IDs `natural-materials`, `natural-terrazzo`, `euval` and `euval-matheria`. The chosen display label in both languages is **Terrazzo**. Distinguish real terrazzo from the terrazzo look under porcelain tiles. Keep the master category in its current homepage and primary menu position. Under it, expose this child in both menus. Preserve any other material families and the order of the other primary categories.

| Order | Collection | Expected colours on 25 Dec 2026 | Editorial distinction |
| --- | --- | ---: | --- |
| 1 | [Standard](https://euval.com/en/collections/standard/) | 28 | Range of grain and contrast |
| 2 | [Matheria](https://euval.com/en/collections/matheria/) | 9 | Large marble chips |
| 3 | [Essential](https://euval.com/en/collections/essential/) | 6 | Tone on tone |
| 4 | [Fragmenta](https://euval.com/en/collections/fragmenta/) | 2 | Marble and a natural conglomerate with a Ceppo texture |
| 5 | [Abrasion](https://euval.com/en/collections/abrasion/) | 6 | High foot traffic |

Use [Euval](https://euval.com/en/) as the primary maker, with Afoi Deli as distributor. Check the current collection pages against the reference before import. Count from eligible records at runtime. If the source changes, document the difference. The older company totals and older catalogue are unreliable for this count.

- Add the four missing collections through the usual collecting, evidence and review process. Keep the current Matheria record and its nine colour IDs, descriptions, media and technical links. Check changes before updating anything. Never create a second brand to display “Euval Terrazzo”.
- Keep 51 entries in their respective `colours[]` arrays. No separate product pages for mixes. Store codes as strings in both languages' `note` fields. Preserve casing and registered marks. Check 82.80 VEKRA under Standard, 82.70 CEPPO 130 and 82.90 KREOS under Fragmenta, and 83.00 NUREK under Matheria. Keep the supplied KREOS URL with `8290-kreos`.
- Treat `euval-reference.json` as a research index. It supplies the original URL, sample presented in review, colour detail page, technical sheet, measurements and proposed EL/EN copy for every mix. Independently validate the four new IDs, media, translated text and source evidence. Match each sheet by **code and printed name**. For Matheria compare against its current record. The source index itself is never an import payload.
- Preserve the existing brand profile, logo and relationship to all five collections. A short profile can explain how the size and colour of marble chips change across the collections. Keep the actual name and ownership from the existing record. Use the existing editorial review path for publication.
- Verify picture clearance, dimensions, credit, collection and colour. Prepare local responsive derivatives in the normal image store, including the full swatch for detail. Never hotlink supplier images in production. Keep the distinction between texture, full slab, still life and installed scene. Missing media gets the regular pending state. No fabricated colours, room photos or mix simulations.

## 2. Connect browsing to selection

| Destination | Required result |
| --- | --- |
| `/categories/natural-materials/` | Current KOREN still and exact caption. Terrazzo links to the child. Brand links to the Euval profile. Five whole-card links in the requested order plus a visually distinct text action for a bespoke sample. |
| `/categories/natural-materials/natural-terrazzo/` | H1 Terrazzo. All 51 colours grouped by collection, with collection navigation that remains reachable as visitors scroll. Keep any abbreviated overview to 12 swatches per collection and provide an explicit all-colours route. The dedicated all-colours view can expose the whole range. |
| `/collections/euval-<collection>/` | Each master card opens the corresponding real collection with its full range. The prototype's `?of=euval-…` state demonstrates the choices until the pages exist. Preserve the collection template, including its evidence-backed technical and document sections. |
| `?col=<id>#range` on a collection | Open the exact mix. Provide an ordinary URL even if a quick view opens over the grid. Previous and next stay in that collection. Close restores focus and the reader's place. Support keyboard use, browser history and language changes. |
| `/brands/euval/` | All five collections, linked back to their category. Verify the brand index, brand ribbon, search, collection neighbours, language switch and Moodboards wherever records qualify. |
| Search | A code like 82.90 or a unique name like KREOS resolves to its exact colour. Do not send a colour code through the article parameter `cod`. Ambiguous names must present choices. |

Mirror the paths under `/en/` using the existing localized routing functions. Preserve real slugs including language-specific suffixes. Use a single visible heading per page at level one. Give the master and child distinct copy and content. Keep canonical links on the relevant language path without state parameters. Generate reciprocal alternates and visible breadcrumbs, collection lists and item counts from the same published records. No offers, aggregate ratings, stock, price or sales claims. Keep review data out of public sitemaps and indexes.

Use the current listing tables and projections. Inspect `inc/catalogue-category.php`, `inc/catalogue-views.php` and the corresponding listing family before building. Avoid per-card record reads. Load only the first required images eagerly. Keep the overview small and the full selector addressable. New suppliers and collections must appear from records without template edits.

## 3. Compare two mixes

Keep the existing `?view=compare&of=<collection>&a=<id>&b=<id>` links working. For a cross-collection pair, resolve each side by collection and colour ID. Extend the existing state with a second collection key if needed. The prototype can use short keys because all 51 are distinct today. The published implementation must also handle duplicate names in different collections.

- Join each mix to its own technical column using printed code plus name. Reorder columns in a test. Keep declared thresholds separate from measured values.
- Use only rows matching the same property, standard and unit on both sides. The reviewed three are flexion resistance in N/mm², abrasion resistance in cm³ per 50 cm² and water absorption in %, all from the EN 13748-1 rows. Matheria pairs retain their six existing rows. Missing values stay missing. Do not infer a finish, compressive strength, slip class, slab size or thickness from the supplier's general material pages.
- A pair of identical references is invalid. If two mixes have no compatible rows, offer a visual look and a request for technical information. The ordinary comparison requires measured columns. Do not score or rank mixes.
- Preserve selected labels and units at 320 px. Pin row headings in a labelled overflow region if needed. Keep both thumbnail links usable. A request for both samples carries both triples of maker, collection and printed code/name.

## 4. Bespoke sample

Use [Euval's special mixture page](https://euval.com/en/special-mixture-request/) as evidence for the design inputs. This is a sample service. Give it no collection count, SKU, product page, invented rendering, delivery promise or structured offer.

1. Make it reachable from the master, the child and a selected colour. A reference is optional. When selected, show its image, name and printed code. Clarify that it is the starting colour.
2. Collect the background, the desired marble chips or pebbles, and the size in mm and proportion in % per material when known. Accept a free description if someone needs assistance. Keep the project message editable.
3. Route through Afoi Deli’s existing `samples` request, including the bespoke intent, locale, reference ID if present, printed code/name and brief. Confirm the recipient, validation, privacy and error handling through the existing form. Never post visitors' data to the manufacturer. Do not put typed details into a URL, analytics or a public cache.
4. The design opens an email draft to info@afoideli.gr. Use the real server-side enquiry workflow in the build. Do not send live requests during tests.

## 5. Acceptance

- Import twice in a disposable environment. Compare counts, IDs, images, technical documents and links before and after the second import. Verify 28 + 9 + 6 + 2 + 6 colours and one bespoke route.
- Exercise 82.90 KREOS against 83.10 KOREN. The values in order are 8,0 and 7,7 N/mm², 17,3 and 16,3 cm³ per 50 cm², and 3,3 and 3,7 %. Switch sides and switch languages. Check a Matheria-only pair, an invalid pair, a missing image, absent technical data and a future repeated colour key.
- Test direct entry, Back, deep links, blank search, keyboard focus, touch, reduced motion and operation without JavaScript. Check desktop, tablet and phones in both languages. Test the reference-free request as well as a request seeded by 82.30 MEDAS. Confirm both sample codes reach the simulated handler in a pair request.
- Update the affected specification and locks through the project's normal build workflow. Run the repository checks, relevant WordPress tests, page budgets and rendered link checks. Include only changes justified by this scope, attach evidence and leave the merge to Orfeas.
