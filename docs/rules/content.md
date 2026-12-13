# Content rules

> Carried over unchanged from `afoideli-web/CLAUDE.md` (section 4), as frozen on 2026-11-26. Where a rule names a folder of the Node site (`components/`, `styles/`, `messages/`, `app/`), read it as the reference implementation; `docs/architecture.md` says where the same thing lives in WordPress. A rule changes only on the owner's instruction.


- **Greek first.** English carries the same content, not a summary. Every copy field of a record has both languages. The site serves Greek at the root and English under `/en`; the interface's words are in `messages/el.json` and `messages/en.json`, with the same keys (a test fails otherwise), never in a component.
- **Names** of manufacturers, collections and models are written exactly as the manufacturer writes them.
- **Never invent specifications.** Publish only what a source document states: codes, sizes, thicknesses, finishes, combinations. Separate lists of colours and sizes do not prove that every combination exists. Do not invent certifications, company claims, designer quotations or image credits either.
- **Unknown facts stay off the page.** They go to the record's `unknown` list. Where a source contradicts itself, record the conflict in the record's `flags`; a record with `flags` is not published until the conflict is resolved. This is stricter than the design system, which shows the majority value marked for checking in drafts (the plan's 2.7 item 18, 2.8).
- **Supplier values are stored and shown as printed.** Never round or convert them.
- **No prices, stock, delivery times, discounts or ratings**, and no cart wording. Availability reads «Η διαθεσιμότητα επιβεβαιώνεται με το αίτημά σας».
- **No promises the business has not confirmed**: response times, sample delivery, shipping.
- **Describe material and use, not prestige.** No «premium», «luxury», «exclusive», no superlatives, no emoji.
- **Buttons** keep the first design system's Greek labels, which are nouns («Αίτημα», «Προσθήκη στη λίστα»); links are imperatives. A button names the product when it sits away from it (the owner's word of 2026-11-22: keep the buttons, correct this rule).
- **Units** take a non-breaking space. Greek uses the decimal comma, English the decimal point, for the site's own numbers; a maker's printed value keeps the mark it is printed with, on the pages of both languages (the owner's word of 2026-11-22: figures exactly as printed, in both languages). Phones are written as the brand book shows.
- **Placeholders are labelled.** Seed copy for brands, collections, products, pages and stories begins with the literal `[PLACEHOLDER]` in both languages and never imitates real copy. A missing value is null, never a plausible number. Showroom and company details are the exception the plan proposes: the values the design system recorded from afoideli.gr, with a named source and status `review`; founding year null and footer line `[PLACEHOLDER]` (the plan's 2.10). This is the plan's default and awaits the client's confirmation (the plan's section 5); the alternative is `[PLACEHOLDER]`. In the review stage the markers show; at the production stage copy that begins with `[PLACEHOLDER]` renders nothing and the block it empties is left out. Every form sends one email when the mail settings are present (`lib/mail`); without `SMTP_HOST` it says that nothing was sent.
- **Alt text** describes the scene and names the product. Captions list what the photograph shows, by role.
- **One canonical page** per collection and per product. A colour, a size or a finish is never its own page or card.
- **A string that carries a fact is content, not interface.** It belongs in `content/`, with a source, not in `messages/`. The search's synonyms are content too: `content/site/synonyms.json`, a list the owner edits, checked by `content:check`.
- **Options have three states**: documented (a source lists this exact option), unavailable (the source says the combination does not exist) and unknown (the source is silent: «Κατόπιν ερωτήματος», selectable, and it becomes a question in the enquiry). Show combinations only from code or availability tables.
- **Filters**: offer a facet only when the listing holds at least two values for it; never import manufacturer-only filters (designer, «new», proprietary technologies, sustainability programmes); no price or popularity sort.
- **Every control works or states its limitation next to it.**

