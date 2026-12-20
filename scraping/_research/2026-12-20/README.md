# Six collections for page design

20 December 2026 · Source review · Greek and English

Start with [index.json](index.json). It links the 14 requested URLs, each example selection, both language paths, the 63 existing product IDs and the source file for each family. Each source file keeps the manufacturer's terminology and gives the page or document behind the choices. Editorial copy and proposed labels await review.

The six records are supplementary research. They do not change the live catalogue, the design proposals, the locks or the WordPress import. Keep them outside the digest. A later import needs reviewed mappings into the collection schema and its sidecar. Retain the site IDs, especially on the two legacy collections, Nostromo and Poetica.

## What the visitor chooses

| Family and evidence | Category | Collection | Detail to try |
| --- | --- | --- | --- |
| [Euval Matheria](euval-matheria/source.json) | Natural materials → terrazzo | Nine mixes with an individual sample, full slab and data sheet each | Select Koren 83.10. Compare its slab with the small sample, then switch to an 82 series mix without a still life. |
| [Original Parquet Impregnati](original-parquet-impregnati/source.json) | Oak and laying pattern | Nine paired board samples and settings | Choose Noce Miele, Doghe Toscane 190 and Standard Prime. The row resolves to `DT/RO/2/SX`. Changing to Milano Eleganza removes two disputed formats. |
| [Tubes TERRE](tubes-terre/source.json) | Electric or Bathroom | Five body glazes and the two models | Start with TERRE Electric in M40S. Compare the Bathroom model with its included rail. Choose painted or galvanic, then its finish. Keep the optional shelf separate. |
| [Mutina Emisferi](mutina-emisferi/source.json) | Sunbreaks shown in a built partition | Six studio views show rotation and repetition | One ceramic module changes between Beige, Light Blue and Brown. Keep packing and CAD beside the selected element. |
| [Fantini Nostromo](fantini-nostromo/source.json) | Group by use, then installation | One card per model and built-in pairing | Try E013B with M111A in all 11 finishes and compare with the deck-mounted E904WF. Preserve part references and use only a verified photograph of that finish. |
| [Scavolini Poetica](scavolini-poetica/source.json) | Island, linear, corner or U-shaped | Nine illustrated compositions | Start with the island in Poetica 1. Compare Poetica 2 for the integrated sink and Poetica 4 for the combination of contrasting fronts. |

Use the [category plan](../../../docs/design/CATEGORIES_PLAN.md) and [pilot list](../../../docs/design/PILOTS.md) for the page families. The first two families resolve the selection within their collection. There is no separate product slug for either. For the other four, the linked IDs already exist. Keep labels and selected codes as text on the detail view. A moodboard can use the material swatch or a proven finish photo while carrying identifiers separately. A kitchen setting or general room photograph is a visual reference.

## Decisions for the next design pass

- **Matheria.** The nine printed codes identify mixes. All nine technical sheets match the recorded values. Keep the general dimensions and surfaces in `materialReferenceOnly` out of individual mix selectors. The maker's sources differ on the slip class of a polished surface.
- **Impregnati.** Select rows where `design_code` is present. The two tables provide 162 rows. Of these, 121 are usable. The 41 on hold cover 18 Superdoghe length conflicts, 18 Jumbo angle conflicts, four Milano Eleganza prefixes and one Noce Scuro code. The complete manufacturer catalogue was used for the cross-check. The general surface glossary does not prove which treatments can be paired.
- **TERRE.** Map 11 existing IDs to three radiator configurations, five accessory records and three controls. Use the printed code structures as patterns and preserve the separate rail and shelf palettes. Confirm the STL rail name and the 819P shelf reference. Leave installation measurements with the cited documents where editions differ.
- **Emisferi.** Use the [verified technical sheet](https://www.mutina.it/downloads/16863/1810/TechnicalFeatures_Emisferi.pdf). The previous double-underscore address returned HTML. The anchoring diagram on page 9 needs clarification before any calculation. Website item IDs are not order codes. Preserve the photographic credits in `media`.
- **Nostromo.** The maker credits Davide Mercatali for the series. Keep product-specific designer credits. Of 135 index cards, 42 already exist and 93 are candidates. Keep T904W and G995 under review because their sheets name Nostromo Small. Two Cream White hose codes appear only in documents. Keep them out of the web selector.
- **Poetica.** Use `products[].doorIds` and the worktop actually shown. The current chart repeats 146 labels across 525 entries in 38 groups. This does not establish additional orderable combinations. Separate Pecan Ash SCAV 1029 from the mislabelled Pecan Oak SCAV 996 image. In composition 2, 220 mm is the overall integrated assembly height. Module drawings do not give room dimensions.

## Evidence and files

Each `assets/` path is relative to the collection ID folder in the separate private reference archive. It contains 1,591 image files, 34 PDFs and three CAD archives. Counts include technical extracts and repeated supplier views. Use the references in the JSON for linked-only documents. Keep supplier binaries and cached pages out of Git. Check reuse of the additional catalogue samples and documents before publication. Keep the existing download policy in the meantime.

For Nostromo, [the comparison](fantini-nostromo/nostromo-comparison.json) matches all 434 existing model and finish pairs. [The article evidence](fantini-nostromo/nostromo-evidence.json) joins to the last segment of each variant URL. The 1,271 web selections have 1,242 assigned photographs. Of the 29 held back, 18 reuse identical pixels across two different finishes and 11 fall below 800 px. A null image retains the finish while withholding its photo. [Shared image hashes](fantini-nostromo/nostromo-shared-images.json) also flag identical views across models. Read projection from the specification. Follow the [tap product lock](../../../docs/locks/tap-product.md) for publication.

## Checks performed

All six collection IDs and all 63 current product IDs were reconciled with the main catalogue at `9da0e129`. Every local asset reference resolved in the private pack. File integrity, dimensions and available source hashes were checked. Each faucet variant was joined to its own article and finish evidence. The parquet matrix was checked for unique colour, format and grade triples. The reference guide exercised all 121 eligible parquet rows and all 1,271 faucet states at 390 px and 1,400 px.
