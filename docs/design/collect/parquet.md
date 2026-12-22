# What to collect: parquet

Part 1 of the former lock `parquet-collection`, unchanged, moved here when the category took the one collection template
(D-216). `docs/locks/tile-collection.md` is the page's lock. Where a line below names a part of the former page, the
record field and the collecting rule still hold; the page shows what `docs/design/pages/TILE_COLLECTION.md`, "One template
for every material (D-216)", says.

**Supplier, collection, colours (D-217, the owner's word).** A colour is an entry of its collection's `colours[]`. It is never
collected as a product record of its own.

For every later parquet collection. A collector reads this before opening a maker's site. The data file lists the
paths: "The collector writes" is a path of `data/collected.json` (`collected:`), "The sidecar decides" a path of
`data/site.json` (`sidecar:`).

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| Name and maker | `name`, `brand` | The collection's page | `collection.name` | – | yes | Not published |
| Summary | `summary` | The collection's page | `collection.intro[].text` | `copy.summary` | yes | Not published |
| Shades | `colours[]` (`name`, `swatch`) | The collection's page, the technical sheet (one page per shade) | `collection.colours[].name`, `.swatch` | `optionImages[]` (the proof that ties a strip to a shade) | – | The section is left out |
| A shade's floor in a room | `colours[].setting` | The collection's page, each room photograph captioned with its shade | `collection.colours[].roomPhoto` | `settings[]`: the shade, the file, its alternative text | – | The pending frame with the shade's name |
| Formats | `formats._[].format`, `thickness`, `formatLegend[]` | The collection's page and the technical sheet | `collection.sizes[].name`, `.size`, `.thickness` | `withheldFormats[]` (a format the maker's sources disagree on), `formatLegend[]`, `sizeWords`, `thickness` | – | The section is left out |
| Grades of wood | `grades[]` (`name`, `symbol`) | The collection's page («Quality grades…»), the sheet's column headings | `collection.grades.grades[].name`, `.symbol` | `grades[]`: id, name, the sheet's column | – | The grade group is left out |
| A grade's photograph | `grades[].image` | The maker's grading page | `collection.images[]` | `grades[].image` | – | The grade's name only |
| Article codes | `formats._[].codes`, by `grade` | The technical sheet: one code per shade, format and grade | `collection.sizes[].sheetCodes.grades` | `withheld[]`: each code that breaks the sheet's own pattern or that another source prints otherwise, with the conflict | – | No table; the sample request stays. Never a code built from a prefix |
| Key facts, thickness, facts | `keyFacts[]`, `thickness[]`, `facts[]` | The page's text and its symbols picture | – | `keyFacts[]`, `facts[]`, `thickness` | – | Left out |
| Files | `downloads[]` | The maker's downloads | `collection.documents[]` | `downloads[]` | – | Left out |

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| Opener (`media.hero`, `media.card`, `media.gallery[]`) | A floor of the collection in a room | 4:3 to 4:5, covered | 900 px | 1 to 4 | The scene and the shade |
| A shade's strip (`colours[].swatch`) | The maker's whole strip of the shade's grain | Whole, at its own ratio (1000 × 227) | 1000 px wide | One per shade | Empty in the radio (its label names it); «Νερά δρυός στην απόχρωση <shade>» where it stands alone |
| A shade's room photograph (`colours[].setting`) | The shade's floor, captioned by the maker with that shade | 4:5 (4:3 on a phone), covered | 900 px | One per shade | The scene and the shade |
| A grade's photograph (`grades[].image`) | The maker's sample of the grade, any shade | Whole, at its own ratio | 400 px wide | One per grade | The grade's name |

No photograph is said to show one exact format or grade.

### Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| The technical sheet | Codes, formats, grades | On request |
| The care manual | – | On request |
| The catalogue, the synoptic sheet | Checking the sheet | No |

### Never collected

Prices, stock, delivery times, discounts and ratings; the figure printed beside each code under no heading (it may be
a price); the maker's surface treatments and finishes where its documents do not tie them to the collection; the
symbols, certification marks and claims printed «a richiesta»; the formats drawing and the grading chart as pictures.
