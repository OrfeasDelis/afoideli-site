# Reviewing a pull request

For Claude when it reviews a pull request of this repository (`/code-review`, `/security-review`, or a review
session the owner starts). The reviewer is a fresh session: it has not seen the work being made. It reports; the
session that made the pull request fixes; the owner merges (D-114).

The site is the catalogue of Afoi Deli Floor + Bath, in Greek and English, for architects, designers and clients.
One person runs it. A mistake that reaches `main` is published on the next deploy, so the review is there to catch
what would be wrong on the site, not to polish the code.

## What counts as a failure here

Report these first, each with the file and line that shows it:

1. **An invented fact.** A size, finish, code, material, certification or any specification that no maker's document
   in `scraping/` states. What no document says stays unknown.
2. **Something the site never shows**: a price, stock, a delivery time, a discount or a rating, in a record, a
   template or the structured data.
3. **A second road into the database.** Anything that writes WordPress other than `wp afd import` (and `retire`,
   `setup`, `listing build`), or a specification edited in wp-admin.
4. **A locked family changed without the owner's decision**: a pinned file changed with no new entry in
   `docs/DECISIONS.md` and no `npm run locks:pin`. Or a lock, a budget or a test loosened to make a check pass.
5. **A build that changes `docs/design/proposals/`**, or text and numbers taken from a proposal instead of the
   records.
6. **A page that reads more than it shows** (`docs/rules/performance.md`): a whole record read for a card, a list
   fetched whole to slice it, a catalogue shipped to the browser, a list not reachable by plain links without script.
7. **Search and language mistakes**: more than one `h1`, a missing or wrong canonical or language link, structured
   data that states what the page does not show, a Greek page with English text or the reverse.
8. **A secret** in any file, or a picture whose rights the picture list does not state as cleared.
9. **A generated file edited by hand**: `schema/`, `generated/`, `package-lock.json`, a lock's `.json`, the theme's
   `data/`, `assets/css/site.css`, `assets/js/gen/`.
10. **A claim in the pull request or in `docs/STATE.md` that a check ran when it did not.**

## How to report

- Every finding gives the file and the line, and says what would be wrong on the site because of it.
- One pattern found in many places is one finding, with the places listed.
- Skip `package-lock.json`, `schema/`, `generated/`, `docs/coverage/` and the theme's generated files, except to
  say they were edited by hand (point 9).
- At most five nits, after everything else. Wording, naming and style are nits. Do not ask for a nit to be fixed
  before merging: each fix is another round of review.
- If nothing above is found, say so in one line. Do not invent findings to have something to say.
