# Kitchen variation page

The page of one kitchen of a model (a product of a collection with `category: kitchens`), the third of the kitchens' three
levels (D-232). What a kitchen may be called, and what the three pages share, is in `KITCHEN_COLLECTION.md`.

## Identity and status

| Item | Entry |
| --- | --- |
| Page family and visitor task | `kitchen-product`. Look at one kitchen closely, know its two finishes, keep it, ask for an appointment, go to the next |
| Routes and languages | `/products/<slug>/` and `/en/products/<slug>/`. The frozen pack redirects these addresses to the model's page: the family says it answers first (`native`) and the router obeys. `/kitchens/<slug>/` still leads to `#<id>` there |
| Primary action | «Ζητήστε ραντεβού» |
| Pilot | `scavolini-poetica-3-1` (Greek), `scavolini-poetica-1` (English) |
| Design status | Approved: `docs/design/proposals/catalogue-category/kitchens/poetica-3-1.html`, `poetica-1-en.html` (#159) |
| Implementation status | Built (D-232); the lock is a draft until it is merged |

## Layout and information

The page's root is `main.k-page[data-page="variation"]`.

| Section in reading order | Field keys | Behaviour when absent |
| --- | --- | --- |
| 1. Trail: Κουζίνες / Poetica / Γωνιακή; previous and next around the end, «4 / 9» | `category`, `collection`, `type`; the listing's order | A kitchen alone has no neighbours |
| 2. The photograph, whole, with its points | `media.card`, `kitchen.points` | The pending frame, with nothing to touch; no points, no line of help |
| 3. Maker, H1 the model's name, the layout with its plan, the two finishes, the appointment, the save | `brand`, the collection's `name`, `type`, `kitchen.palette`, `enquiry.types` | Each left out. No showroom visit offered: the action asks for information |
| 4. The selected materials, the same as the model's | the collection's `doorDetails[]` | Left out |
| 5. «Δείτε επίσης»: the first other of the same layout, else the first other; «Όλες οι παραλλαγές» | The listing | A link to the model |
| 6. The request band | `enquiry.types` | – |

**A point** brings its place two and a half times closer and says its part and material. «Πλήρης εικόνα», Escape or a tap on the photograph
brings the whole back; focus returns to the point. **The full view** is a dialog over the page; Escape closes it and focus returns to its
button. Reduced motion moves nothing. **Without script** there are no points and no save: the photograph, the finishes in words, every link.

## Heading outline

H1 the model's name · H2 «Ενδεικτικά υλικά», H3 each · H2 the other variation's model · H2 the band's.

## Data, loading and budgets

| Item | Entry |
| --- | --- |
| Page type | `product`: 300,000 bytes, 75,000 gzip, 4 record queries, 60 queries |
| Reads | Its record, its model's, one slice of the listing tables, the two showrooms |
| On demand | The photograph itself, for the full view |
| Tests | `tests/wp/suites/kitchen-product.mjs`, `tests/browser/kitchens.mjs`, `tests/content/kitchen-doors.test.ts` |

## Search and publication

Title, description, canonical, languages, indexing and structured data: `docs/locks/kitchen-product.md`, part 3. All built.

## Sparse records to test on

`zz-test-kitchen-sparse-1` (alone, no photograph, finishes or points) and `zz-test-kitchen-moved` (points of another photograph).
