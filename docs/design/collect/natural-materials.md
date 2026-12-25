# What to collect: natural materials

Part 1 of the former lock `natural-material-collection`, unchanged, moved here when the category took the one collection template
(D-216). `docs/locks/tile-collection.md` is the page's lock. Where a line below names a part of the former page, the
record field and the collecting rule still hold; the page shows what `docs/design/pages/TILE_COLLECTION.md`, "One template
for every material (D-216)", says.

**Supplier, collection, colours (D-217, the owner's word).** A colour is an entry of its collection's `colours[]`. It is never
collected as a product record of its own.

For every later natural material collection. A collector reads this before opening a maker's site.

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| Name | `name` | The collection's page | `collection.name` | – | yes | Not published |
| Maker | `brand` | – | – | – (`brand:name`) | yes | Not published |
| Summary | `summary` | The collection's page | `collection.intro[].text` | `copy.summary` | yes | Not published |
| Place among the maker's collections (D-224) | `order` | – | – | `order` | no | After the ordered ones, by name |
| The small strip of its card (D-224, D-226) | `coverColours[]` | – | – | `coverColours[]`, one to three colours by their printed names | no | The first three colours |
| The line over its colours (D-224) | `lead` | – | – | `copy.lead`, one short line, no count | no | No line |
| Facts line | `facts[]`, `applications[]` | The collection's page | `collection.applications[].text` | `facts[]`, `applications[]` | no | Left out |
| Each colour: code and name | `colours[].note`, `colours[].name` | The collection's page and each colour's own page | `collection.colours[].name`, `.code` | `options`, `optionsGroup` | yes | A colour without a printed name is not collected |
| Each colour: sample | `colours[].swatch` | The colour's card | `collection.colours[].swatch` | `optionImages[]` with its proof | no | The pending frame, name and code kept |
| Each colour: short description | `colours[].desc` | Afoi Deli's, checked against the colour's own page | – | `optionDetails[].desc`, `.source` | no | No paragraph |
| Each colour: whole slab | `colours[].slab` | The colour's own page | `collection.images[].file` | `optionDetails[].slab` (file and alt) | no | No slab; never another colour's |
| Each colour: still life | `colours[].still` | The colour's own page | `collection.images[].file` | `optionDetails[].still` (file and alt) | no | Not in the opener |
| Measured values per colour | `technical` | One data sheet per colour | `collection.technical[]` | `technical` | no | No table |
| Files | `downloads[]` | The maker's downloads | `collection.documents[].title` | `downloads[]` | no | Left out |

**The rule learned on Matheria.** A colour's column of the technical table is headed by its printed code and name
(«83.10 KOREN»), and its sheet's English label ends with them («Technical data sheet 83.10 KOREN»): the page ties them
by those words, so a collector keeps them exactly as printed. Codes are strings («83.10», never 83.1).

**Two collections are compared (D-224)** by the rows that name the same property and the same standard and give a measured number in the same
unit. Give one property one printed name in every collection of a maker, its glossary Greek the same, and keep the standard in `norm` and the unit in the value.

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| `media.card` | A still life of one colour, named in its caption | Square or near it | 1,200 px | One | The colour and what lies around it |
| `colours[].swatch` | The colour's sample, flat, unframed | Square | 1,200 px | One per colour | Empty on the sample; the view's is written by the page |
| `colours[].slab` | The colour's whole slab | 3:2, uncropped | 1,200 px | One per colour, where the maker prints it | The colour and the setting; never a size read from it |
| `colours[].still` | A still life of the colour | Square | 1,200 px | One per colour, where the maker prints it | As the card's |

### Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| A colour's data sheet | Its column of the table | On request, beside its slab |
| The maker's specification, catalogue, laying and care sheets | Facts the record cites | On request, under the maker's documents, where the record lists them |

### Never collected

Prices, stock, delivery times, discounts and ratings. A size, thickness, finish, slip class or compressive strength
that no source ties to one colour (Euval prints them for all its terrazzo; Matheria's record holds none).
