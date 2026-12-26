# What to collect: shading

Part 1 of the former lock `shading-collection`, unchanged, moved here when the category took the one collection template
(D-216). `docs/locks/tile-collection.md` is the page's lock. Where a line below names a part of the former page, the
record field and the collecting rule still hold; the page shows what `docs/design/pages/TILE_COLLECTION.md`, "One template
for every material (D-216)", says, sunbreaks by its line D-228.

For every later collection of this family. A collector reads this before opening a maker's site.

### Since D-228

- **One product for each model** (each profile, depth or size sold on its own), each finish once, with its own photograph in that product's `gallery[]` (`finishes[].image`): a swatch may be
  shared by two models, a photograph never. The code printed for the model and the finish together, in `formats[].codes`; none printed, none written.
- **The size as three measures in centimetres** («6x20x10 cm»), in `formats[].format` or, without codes, in the product's «Size» or «Nominal size»: the category filters by it.
- **`finishSettings[]` ties each room to what it shows**: an entry for each model and finish in it; a room that no source identifies has none.
- **A technical column is headed by the model's name**, or by the model and the finish: the page finds it by those words.
- **`alsoIn: ["shading"]`** in the sidecar for a lattice filed under tiles. Its category, address and codes stay.

### Facts

| The page shows | Record field | Where makers print it | The collector writes | The sidecar decides | Needed to publish | When the source is silent |
| --- | --- | --- | --- | --- | --- | --- |
| Name | `name` | Catalogue cover, page title | `collection.name` | — | Yes | Not published |
| Maker | `brand` | — | — | — | Yes | Not published |
| Description | `intro`, else `summary` | The maker's introduction | `collection.intro[].text` | `copy.summary`, `copy.intro` (both languages) | Summary | Not published |
| Size and use, in the opener | Products' key facts «Nominal size», «Use» | Technical sheet, general information | `products[].specs[]` | `products.specs` | No | Left out of the line |
| The range's line | `facts[]` | Catalogue text on the glaze or the making | — | `facts[]` | No | Left out |
| Each module and its colours | Products' `name`, `finishes[]`, `gallery[]` | The maker's colour list and its isolated photographs | `products[].finishes[].name`, `products[].images[].file` | `products.items.*` | No | The range is left out |
| The setting beside a colour | `finishSettings[]` | A room photograph that shows that colour | `collection.images[]` | `finishSettings[]`, by printed product and finish, picture by slot | No | The module alone |
| The pattern | `patterns` | The laying scheme and photographs of the arrangement | `collection.images[]` | `patterns` | No | Left out |
| Applications, adhesive, profiles, designer | `keyFacts[]`; products' `keyFacts[]` | Technical sheet | `collection.designer`, `products[].specs[]` | `keyFacts[]` | No | Left out |
| Tests and standards | `technical` | Technical sheet, technical features | `collection.technical[]` | `technical` | No | Left out |
| Packing | `packing` | Technical sheet, packing table | — | `packing`, each cell as printed | No | Left out |
| Files | `downloads[]` | The maker's downloads | `collection.documents[]` | `downloads[]` | No | Left out |

### Pictures

| Slot | What it must show | Frame | Smallest side worth collecting | How many | Alternative text |
| --- | --- | --- | --- | --- | --- |
| `media.card` | The collection's module in a room or a built wall | 4:5 cover | 1200 px | 1 | The scene, the colour named |
| `media.hero` | The modules together, the colours side by side | 1.1 / .86 / 1.32 cover, `position` | 1600 px | 1 | The colours and their arrangement |
| `media.gallery[]` | Further photographs: arrangements, a detail of the glaze, the settings of each colour | 4:5 in the range, cover | 1600 px | Any | What it shows; the colours by name |
| Product `gallery[]` | One module in one colour on a plain ground | Square, contained | 800 px | One per colour | The module, its colour, its openings |
| Finish `swatch` | The colour's own picture | Square | 400 px | One per colour | `alt=""` beside the name |

A picture keeps the maker's credit in `credit` where the maker credits it.

### Documents

| Document | Used for | Offered to visitors |
| --- | --- | --- |
| Catalogue | The description, the glaze line | On request |
| Technical sheet | Key facts, tests, packing | On request |
| CAD archive | — | Not yet: awaiting the owner (D-194) |

### Never collected

Prices, stock, delivery times, discounts and ratings; quantities for a project; a solar-shading coefficient no maker
prints; anchoring limits from drawings the maker has not clarified (Emisferi's p. 9).
