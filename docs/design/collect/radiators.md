# What to collect: radiators

Part 1 of the former lock `radiator-collection`, unchanged, moved here when the category took the one collection template
(D-216). `docs/locks/tile-collection.md` is the page's lock. Where a line below names a part of the former page, the
record field and the collecting rule still hold; the page shows what `docs/design/pages/TILE_COLLECTION.md`, "One template
for every material (D-216)", says.

For every later radiator collection. A collector reads this before opening a maker's site. **The owner's requirement**
(the proposal's notes, "Owner requirement for Opus"): Tubes TERRE is the reference for every later radiator import.

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| Name | `name` | The collection's page | `collection.name` | – | yes | Not published |
| Maker | `brand` | – | – | – (`brand:name`) | yes | Not published |
| Summary | `summary` | The collection's page and data sheet | `collection.intro[].text` | `copy.summary` | yes | Not published |
| Facts line | `facts[]` | – | – | `facts[]` | no | Left out |
| Each finish: code and name | `colours[].note`, `colours[].name` | The colour chart | `collection.colours[].name`, `.code` | `options`, `optionsGroup` | no | No finishes section |
| Each finish: sample | `colours[].swatch` | The colour chart's page of the finish | `collection.colours[].swatch` | `optionImages[]` with its proof | no | The pending frame, name and code kept |
| Each finish: setting photograph | A collection photograph captioned with the finish's code and name | The maker's gallery | `collection.images[].file` | the picture's `caption`, once Afoi Deli approves the association | no | The sample, labelled as the maker's |
| Heating bodies | `bodies[]` | The data sheet's tables (one per body) | – | `bodies[]`: the name the maker prints, Afoi Deli's note, the products by slug | no | No bodies section; every product under its type |
| Each product: name, type, key facts, code, picture | The product records | The data sheet, the product pages | `products[]` | `products.items`, `products.specs` | no | Left out one by one |
| What goes with what | Each product's `related` | The data sheet («How to compose…», the controls' page) | – | `products.items.*.related` with its proof | no | The accessories by name |
| Files | `downloads[]` | The maker's downloads | `collection.documents[].title` | `downloads[]` | no | Left out |

**The rule learned on TERRE.** The versions of one radiator that differ by an included part (TERRE Bathroom with a
painted or a galvanic rail) are separate products, one body. A body's measures are printed once, as the data sheet
prints them, with the label that says what they include («L (cm), including towel rail»). A code is printed as the
maker's pattern («TE# 1400 tttt»): never composed or completed by the page, and never read from a picture.

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| `media.hero`, `media.card`, `media.portraits`, `media.gallery` | The radiators installed | Any; the opener crops to 1.1, .86 and 1.32 | 1,200 px | Four to eight | The setting, the number of units, the visible rail or shelf; never a glaze from a file name alone |
| `colours[].swatch` | The finish's chart field, flat | Square | 600 px | One per finish | Empty on the radio; the view's is written by the page |
| A product's `media.card` | The product, or a close room photograph of it | 4:5 for a body, 1:1 or 3:2 for an accessory | 1,000 px | One per product | The product and its finish where its own record names it |

### Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| Data sheet | The bodies' facts, the codes, what goes with what | On request |
| Colour chart | The finishes and their samples | On request |
| Installation manuals, 3D files | – | On request, where the record lists them |

### Never collected

Prices, stock, delivery times, discounts and ratings; a heat output or room size the maker does not print; a code
completed for a finish.
