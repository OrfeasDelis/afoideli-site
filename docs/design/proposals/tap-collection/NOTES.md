# Octo X by Zucchetti

## 1. Summary

**Tap collection** · Greek and English · GPT · 25 December 2026 · based on main at `eff8bda`.

> take the octo-x as the dominant collection.
> Redesign it in a visually pleasing way, to also help with ux and directness with the faucet picks.

Use the two mixers in Zucchetti’s own photograph as the first choices. Touch either reference to see that exact model and finish, or go straight to the range. Choosing a sample changes the actual product photographs, article references, full product links and save actions together.

[Greek proposal](index.html) · [English proposal](en.html) · [Greek quick view](screens/pick-phone.jpg) · [English quick view](screens/pick-desktop.jpg)

| Phone, Greek | Phone, English |
| --- | --- |
| ![Greek phone](screens/phone-el.jpg) | ![English phone](screens/phone-en.jpg) |

![Greek desktop](screens/desktop-el.jpg)

## 2. The visitor

A visitor recognises a tap from the photograph, knows the use, or already has a Zucchetti reference. The main action is to **save a specific faucet in a specific finish**. A visitor can also take that exact choice to the product page or a request.

![ZOX5516 in PVD Brushed Gold](screens/pick-desktop.jpg)

## 3. Sections in reading order

| Section | Visitor question | Content and source | When absent | Phone |
| --- | --- | --- | --- | --- |
| Name and trail | What am I looking at? | Category, linked maker, one collection name, material and jump. Collection `category`, `brand`, `name`, `summary`, `keyFacts` and distinct product count. | Omit unverified material and empty jump. | Compact name and jump above the photograph. Full material detail follows the models. |
| Two photographs | Can I pick the actual tap I see? | Preserve the full 2:1 hero. Its bilingual `media.hero.caption` supports **ZOX5515.XP31** at left and **ZOX5516.XP41** at right. The second photograph is `media.card`, without article links. Both have a full-image viewer. | Use only cleared photos. Omit a marker if a link or its coordinates are uncertain. Hide the pager for a single photo. Use the existing placeholder without imagery. | Keep the two markers on screen with 44 px hit areas. Swipe or step between images. |
| Use and filters | What suits my fixture? | All, Basin, Shower, Bath, Bidet, Parts. Filter on each product’s entire `use[]`. The 4 bath/shower mixers appear under both uses. The 3 unassigned parts are the valve and 2 diverters. A secondary panel covers code, controls, hole count and documented dimensions from `type`, `summary`, `keyFacts` and `finishes[].note`. | Omit unused options. A missing measurement never matches a numeric filter. A zero result offers reset. | All six choices remain visible in two rows on narrow screens. Filters expand locally. |
| Finishes | How does this range look in one metal? | Six official circular samples from `colours[].swatch`. Steel is the opening choice. The selected name is printed once. Change all visible cards together. On tall screens the row stays below the header as the grid scrolls. | Without a matching photo in another collection, show the selected swatch and label a reference photo explicitly. Never tint an image. Hide a redundant one-option control. | One row of samples, the active name and count below. |
| Models | What distinguishes these pieces? | The first twelve show a mix of basin, shower, bath and bidet fittings. The two pictured models lead. Expand for all 31, or pick a use directly. Show `type`, a supported distinguishing fact, exact article and photo. Use the source’s distinction between length and projection. | No inferred mounting or reach. Preserve ZOX575 and ZOX576 separately because no difference is stated. | Two per row. The photo and name link to full details. Expand opens a quick view and + saves the pictured article. |
| Quick view | Can I keep this finish or try another? | Native modal with the product’s `type`, optional distinguishing fact, exact photo, six options, reference, copy, save, enquiry and full details. A local choice stays local to the dialog. `finishes[].image` indexes `gallery[]`. A separate Save key includes slug and finish. | Without script the markers and individual table rows are ordinary product links. Every model retains its article table. | A bottom sheet with a large cutout and the same actions. Escape returns focus to the opener. |
| Material and request | Who designed it and how do I request information? | `keyFacts`, `facts`, `intro` and `media.card` support the designer, steel grade and PVD statement. The catalogue request opens an email draft. The preview retains the faucet reference’s showroom footer. | No promised file or download without a cleared document. | Image followed by copy and request. |

Use the [collection](../../../../content/collections/zucchetti-octo-x.json), [maker](../../../../content/brands/zucchetti.json) and [products](../../../../content/products/) from main. Design assets and the demonstration frame come from the owner’s 24 December faucet reference. For this private preview only, put Octo X first in the faucet category carousel and collection cards, keeping other ranges available. Preserve Back navigation. The category belongs to its own family, so carry this ordering through in the build. No change to a shared template is committed here.

## 4. Search and answers

The structure is H1 Octo X, H2 Μοντέλα / Models (visually hidden), H3 for each printed product type, then H2 Σχεδιασμός και υλικό / Design and material. A separate dialog heading names the open model. The short page has real links to category, maker and all product articles.

| Question | Answer location | Evidence | Before script | Missing evidence |
| --- | --- | --- | --- | --- |
| What is it and who makes it? | Trail, heading and material text | Collection name, brand, category, summary | Yes | Hold publication without identity |
| Which faucet is in this picture? | Hero markers and caption | Hero caption, article notes, gallery | Yes | No speculative marker |
| Can I use this mixer over a bath or in a shower? | Use selector and each matching type | Product use and type | Type and summary yes, filtering interactive | Keep unassigned fittings under Parts when confirmed |
| How long is the spout? | Card, details and numeric filter | Product key facts for spout length or projection | Yes | No dimension shown |
| What is its exact reference in this finish? | Per-model tables and quick view | Finish ID, note, gallery index | All 186 references per language | Exclude unsupported choices |
| How do I save or request that article? | Card, quick view and list | Slug, finish ID, translated type, article note | Article links yes, save interactive | Direct product route remains available |
| What distinguishes ZOX575 and ZOX576? | Separate cards | Supplier gives the same written specification | References yes | Show both references without claiming a difference |
| Who designed the collection? | Design and material | Designer and material key facts | Yes | Omit missing credit |

Alt text identifies the scene and its documented models on the hero. The handles image describes handles, mounting and visible finishes. Each cutout uses its actual gallery alt with model, type and finish. The swatch inputs have text names and the decorative sample images have empty alt text. Preserve intrinsic dimensions and responsive widths, prioritise the hero and defer secondary media. The two small linked cutouts warm after first load.

Keep the canonical collection URLs under `/collections/zucchetti-octo-x/` and `/en/collections/zucchetti-octo-x/`, reciprocal language links and product URLs with `?fin=`. Carry a selection through language changes. The review is noindex. In production generate titles, descriptions, structured data and sitemap entries only from approved records. Keep filter permutations out of the index. Recheck the rendered HTML, query budgets and validators after integration.

## 5. Changes and labels

The previous design opened on Nostromo. Octo X has an unusually useful opening photograph and complete finish photography. Put those two strengths at the point of selection. Keep the existing theme services for menus, search, Moodboards, saving, form delivery and shared request band in WordPress. The static review stores a browser-local list and prepares email drafts. The GitHub stand searches Octo X only. The private catalogue preview also includes the other faucet ranges and routes the maker to its matching category results.

| Ελληνικά | English |
| --- | --- |
| Δείτε τα 31 μοντέλα · Μοντέλα · Περισσότερα μοντέλα | Explore 31 models · Models · More models |
| Χρήση · Όλα · Νιπτήρας · Ντους · Μπανιέρα · Μπιντές · Εξαρτήματα | Use · All · Basin · Shower · Bath · Bidet · Parts |
| Φίλτρα · Αναζήτηση με κωδικό · Τύπος | Filters · Search by code · Type |
| Χωνευτές · Μία λαβή · Θερμοστατικές · Ψηλό στόμιο · 2–5 οπές | Built-in · Single lever · Thermostatic · High spout · 2–5 holes |
| Μήκος ή προβολή στομίου · Καθαρισμός · Εμφάνιση | Spout length or projection · Clear filters / Reset · Show |
| Αυτόματη εκτροπή · Εκτροπή με κουμπί · Περιστροφική εκτροπή 2 οδών · Εκτροπή 2 οδών | Automatic diverter · Push-button diverter · 2-way rotary diverter · 2-way diverter |
| Φινιρίσματα και κωδικοί · Φινίρισμα · Κωδικός | Finishes and codes · Finish · Article |
| Γρήγορη προβολή · Αντιγραφή κωδικού · Αντιγράφηκε · Επιλέχθηκε | Quick view · Copy code · Copied · Selected |
| Προσθήκη στη λίστα · Στη λίστα · Ζητήστε πληροφορίες · Στοιχεία προϊόντος | Add to list · Saved · Enquire · Product details |
| Δεν βρέθηκε μοντέλο με αυτές τις επιλογές. · Όλα τα μοντέλα | No model matches these filters. · Show all models |
| Μη έγκυρο φινίρισμα. Εμφανίζεται το βουρτσισμένο ατσάλι. | Invalid finish. Showing brushed stainless steel. |
| Σχεδιασμός και υλικό · Ζητήστε τον κατάλογο | Design and material · Request catalogue |

## 6. Needs a field

No missing product facts were invented. For repeatable photo links, Afoi Deli should store approved relative marker positions with product slug, exact finish ID and evidence from the maker. This proposal places the two verified links manually. An optional editorial order can express the featured collection and the twelve opening picks. Preserve a deterministic fallback without it.

## 7. Rules this changes

- **v2 (D-131)** uses the warm Manrope frame. The compact typography and grid icon follow this proposal’s local sizes. Map them onto the theme tokens on integration.
- **Tap collection lock §2, D-182 and D-183.** A compact maker/category trail, side-by-side 34/66 opening and direct model jump replace the older full trail and section index. The standing photograph links to two exact choices. Use shortcuts precede finishes. A mixed twelve-item selection replaces the initial eight per group. The extra view control opens the model, while + still saves only a product. In the static stand the dialog prioritises save, enquiry, copy and details. Restore the shared board action and enquiry band in the build.
- **D-212.** Keep all six discs together with one active name and a text name on every input. This replaces a permanent label under each sample and four columns on phones. D-126 still binds every variant.
- **D-051 and D-056.** Use every recorded use, deduplicate model totals and distinguish length from projection. The prototype accepts `typ` or `use`, `fin` or `sample`, `cod`, `prj`, `show` and a form selection under `mnt`. Preserve the legacy mounting codes independently in production. Never infer them from the picture.
- **Accessibility and search.** No intended exception. Keep real product links, modal focus return, native radio keys, dual selection cues, reduced motion and article tables.

## 8. Questions for the owner

None required to review the design.

## 9. Not checked

Chrome review covered the two languages at phone and desktop sizes, narrow Greek layout and the tablet breakpoint. Verified both hero choices, variant changes and reset on ZOX5760, the six bath results, expanded grid of 31, Greek exact-code lookup, local save and the product link in Copper. Static checks matched 31 slugs, 186 references and photographs and both hero URLs in each language. The proposal screenshots used the same maker media from the reference archive.

Physical iOS and Android devices, Safari, Firefox, a screen reader, the complete no-script and reduced-motion flows, production form delivery, WordPress integration, performance budgets and search validators remain unchecked. This proposal changes no runtime or lock.
