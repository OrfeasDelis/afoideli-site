# Lock: The frame

The frame draws the header, the menu's data, the footer, the saved list's drawer and the toast around every page of the
site, in Greek and English: the pack's pages, WordPress's own pages and the families built from the records. It was
not designed on a collection: it is the frame the pack drew until D-119, now drawn from the records.

| Item | Entry |
| --- | --- |
| Pages | Every address of the site, `/…` and `/en/…`; the route `GET /wp-json/afd/v1/frame?lang=el|en` |
| Records | None of its own (`records: null`). It reads the taxonomy, the showroom records, the sub-categories and card pictures of collections and products, and `content/site/navigation.json` and `settings.json`, as prepared by `wp afd import` |
| Pilot | None: the whole catalogue |
| Specification | `docs/design/pages/FRAME.md` |
| Approved | Built on D-119 on the owner's brief of 18 December 2026 ("The frame (header, menu, footer) drawn from the records, not the pack. […] The look stays exactly as it is today"); merged before it had a lock, so written and pinned in its own pull request (`docs/locks/README.md`) |

The home belongs to this family (`docs/locks/README.md`: "The frame is the header, the menu, the footer, the home and
the contact page"). On D-119 the home is still a page of the pack; when it leaves the pack (D-120) its files join this
lock and it is pinned again. The contact page stays a page of the pack and is not covered here.

## 1. What to collect

The frame shows no record of its own: nothing is collected for it.

| The frame shows | From | When it is silent |
| --- | --- | --- |
| A category's label | `content/taxonomy/categories.json` | The category's id |
| A sub-category in the menu | The taxonomy's sub-category, listed when a published collection (`sub`) or product (`subs`, else its collection's `sub`) is filed under it, for the categories of `frame.subPages` | Not listed |
| A category's menu picture | `media.card.src` of the collection named in `frame.menu.pictures` | `core.js`'s own picture |
| A showroom's name, address, phones | The showroom's record (`name`, `address`, `phones`), in its `order` | Not listed |
| The company's name, web address, email, the consent line | `content/site/settings.json` | Left out |

### Never collected

Prices, stock, delivery times, discounts and ratings; counts (the Node site showed none, "because the site holds no
real number for a category's rows").

## 2. How the page is laid out

One template draws the frame on every page: `views/frame-header.php`, `views/frame-footer.php`, with the theme's
`inc/frame.php`; the plugin's `inc/frame.php` and `inc/frame-build.php` prepare its data; `assets/css/menu.css` styles
the menu panel, which `assets/js/core.js` draws.

### Sections

| Order | Section | Shows when | On a phone | On a wide screen |
| --- | --- | --- | --- | --- |
| 1 | Skip link | Always, visible on focus | As the pack | As the pack |
| 2 | Header | Always | As the pack | As the pack |
| 3 | Menu panel | When «Μενού» is opened | Sections by buttons, no picture | Two groups and the picture |
| 4 | Footer | Always | As the pack | As the pack |
| 5 | Drawer, toast | When opened, when a message is shown | As the pack | As the pack |

### What may differ between two pages of the family

| Difference | Decided by | Values |
| --- | --- | --- |
| The header's variant | The page's address: the home (`/`, `/en/`) | `header--over header--light` with the white (Greek) or paper (English) logo; elsewhere the paper header |
| The logo | The page's language | Greek lockup (PNG), Latin lockup (SVG) |
| The language links | The page's alternates | The page in each language, else that language's home |

### Shared parts

This lock is the shared parts. The families' locks do not restate them.

## 3. How it is published and found

### The road

A change to the menu or the footer is a pull request that changes `content/site/navigation.json` (or the taxonomy, or
a showroom's record); `npm run content:check` holds every id it names (rule `frame`); after the merge and the deploy,
`wp afd import` prepares the frame again and `wp afd verify` fails while it is out of date.

### What the page gives a search engine

| Output | Rule | Built from | State |
| --- | --- | --- | --- |
| Links to the page and from it | Every category, the library pages and the showrooms are plain links in the footer of every page | The prepared frame | built |
| Language links | The page's own address in the other language | `%%ALT%%`, the record's alternates | built |
| Headings | No `h1`; the footer's headline is an `h2` | Words | built |
| Structured data | None of its own | | decided |

## 4. What loads when, and its budgets

### The data it reads

At a request: the option `afd_frame` (autoloaded) and the theme's messages. No record, no table. At import: the
category terms, the records table, which pages are published, the option `afd_site`.

### The first HTML, and what comes later

| In the first HTML | Fetched when asked |
| --- | --- |
| The skip link, the header, the opening `<main>`, the footer with every category, library page and showroom, the drawer, the toast; the config's `frame`, the route's address | The menu's data (`GET /wp-json/afd/v1/frame`), once, when the menu is first opened or an enquiry form first needs the contacts |

### When data is missing

| Missing | The page |
| --- | --- |
| The option (no import yet) | The header and the footer's words print; the lists are empty; the menu does not open; `wp afd verify` fails ("frame: missing") |
| A category's picture | `core.js`'s own picture for it |
| The route fails | The menu does not open; the next click asks again |

### Caches

The option is prepared again when its fingerprint changes: the records' hashes and where each is published, the
category terms, the hash of `content/site/`, the builder's revision. The route's address carries that fingerprint, so a
kept answer is never the wrong version; `afoideli_frame_published` fires for a host's page cache. Nothing personal
enters the frame: the saved list's count is drawn in the browser.

### Budgets and tests

The `editorial` page type's budgets. The frame adds no query to a page that has its option autoloaded.

| Test | Holds |
| --- | --- |
| `tests/wp/suites/frame.mjs` | The frame on a pack page, a WordPress page, a family's page and the home, in both languages; the menu's data; a category added to the taxonomy appears after an import; verify fails while the frame is out of date |
| `tests/content/frame-navigation.test.ts` | `navigation.json`'s `frame` and the rule that holds its ids |

## Changing this lock

Only by the owner's decision, recorded in `docs/DECISIONS.md`. Then change this document and the files, and run
`npm run locks:pin -- frame --decision=D-NNN --note="what changed"`. The data file keeps the history.
