# Decisions

Newest first. Each entry says what was decided, why, and who decided it. The owner's words are quoted where he
gave them. An entry marked **awaiting the owner** was made by a build session so that work could continue, and he
can overturn it.

A decision is changed by a new entry that names the one it replaces. Old entries are not edited.

The decisions of the earlier Next.js build are in the `afoideli-web` repository (`docs/DECISIONS.md`). Those that
still bind were carried into `docs/rules/standing-decisions.md`.

---

## D-011 · 2026-12-13 · `wp afd setup` empties the rewrite rules and does not write them

**Decided.** The setup command ends with `delete_option( 'rewrite_rules' )`, not `flush_rewrite_rules()`.

**Why.** Polylang builds its `/en/` rules from the languages it loaded when the process started. The setup command
adds the languages in that same process, so rules written there had no English part: every English address
answered 404 while Greek ones worked. An empty set is rebuilt by WordPress on the next request, which starts with
both languages. The fault was found by requesting pages over HTTP on a test site; `get_permalink()` had shown
correct English addresses all along.

**Keep.** Do not turn this back into a flush. After any change to the setup command, request one Greek and one
English address and see a page for each.

**Who.** The build session.

## D-010 · 2026-12-13 · Commits carry the owner's name as author

**Decided.** The rule of the earlier repositories holds here: "Commits are authored as OrfeasDelis, with no
attribution or co-author lines. Small commits with plain messages." A build session sets the author field to
OrfeasDelis and leaves the committer field as its own identity, so `git log --format='%an | %cn'` shows who made
each commit.

**Who.** The owner's rule, from `afoideli-wp-theme/SPEC.md` §10. The committer detail is the session's, **awaiting
the owner**.

## D-009 · 2026-12-13 · A record with a broken reference is refused whole

**Decided.** `wp afd import` writes nothing for a collection or product whose brand, collection or category does
not exist in `content/`. It lists the refusal and ends with an error.

**Why.** A page with no brand or in no category is worse than a missing page, and the failure is loud this way.
`npm run content:check` catches the same fault before a merge; the importer is the second lock.

**Who.** The build session.

## D-008 · 2026-12-13 · An unlabelled site counts as production

**Decided.** `wp afd import` takes its stage from WordPress: `production` on a production environment, `review`
anywhere else. At `production` only records whose status is `published` become pages; the rest are drafts.
WordPress treats a site with no `WP_ENVIRONMENT_TYPE` as production, so a site nobody labelled publishes nothing
that was not approved. Staging sets `WP_ENVIRONMENT_TYPE` to `staging`.

**Why.** All 1,247 records have the status `review`. The mistake to make impossible is unreviewed pages going live.

**Who.** The build session, applying the blueprint's two stages.

## D-007 · 2026-12-13 · What came from the earlier build and what stayed behind

**Decided.** Copied from `afoideli-web` at commit `241fcdc4` without editing a file: `content/` (1,252 files),
`scraping/`, `public/` (34 pictures the records point to), `generated/media-manifest.json`, the pipeline's code in
`lib/` and `scripts/`, and the tests of that code. Sections 3, 4, 6 and 7 of its `CLAUDE.md` became `docs/rules/`.
The one addition is a note at the top of `scraping/README.md` saying what differs here.

Left behind: the Next.js application, the agent API, the scripts that serve and verify the Node site, the command
that uploads pictures to the Vercel store, and 38 test files that test those. They remain in `afoideli-web`, which
stays the reference for design and behaviour until the WordPress theme matches it.

`npm run media:pull`, which downloads the pictures of the list from a store's public address, did come along: the
digest needs every picture on disk before it rewrites the picture list. `scripts/lib/media/upload.ts` came with it
because the download code uses one helper from that file; the upload command itself did not.

**Why.** The records, the rules and the pipeline are the asset. The rebuild changes where they are published.

**Who.** The build session, following D-002.

## D-006 · 2026-12-13 · Layout of the repository

**Decided.** Four points differ from the tree drawn in the blueprint:

1. The pipeline sits at the root (`scripts/`, `lib/`, `tests/`), not in a `pipeline/` folder. Its scripts and its
   1,237 tests resolve paths from the root, and moving them would have meant editing every one.
2. WordPress lives under `web/`, the web root. Only the plugin and the theme folders under it are in Git.
3. The exported schemas are in `schema/` at the root, not inside `content/`, so that `content/` stays exactly what
   the earlier build had and generated files stay apart from records.
4. The blueprint remains a linked document. `docs/architecture.md` is its short form and is kept up to date; the
   blueprint is not.

**Who.** The build session. **Awaiting the owner.**

## D-005 · 2026-12-13 · Names

**Decided.** `afd_` for post types, taxonomies and the table; `_afd_` for meta; `afoideli_` for PHP functions and
`Afoideli_` for classes; `afoideli` as the text domain. The short prefix is for names WordPress limits in length
(a post type has 20 characters) and for things stored in the database. Functions take the long one so that they
cannot collide with another plugin's.

**Who.** The build session.

## D-004 · 2026-12-13 · Hosting

**Decided.** The server is taken to offer SSH, WP-CLI, PHP 8.3 or later and a staging site.

**The owner's words.** "The server supports all of the above"

**Still unknown.** The host's name and plan, who holds DNS and mail, and how a session reaches the server. Nothing
has been deployed. The deploy job in `.github/workflows/deploy.yml` has never run.

## D-003 · 2026-12-13 · The stack

**Decided.** The blueprint's stack is the working plan:

- A hybrid theme: PHP templates with `theme.json`. The block editor is for editorial pages only.
- Custom post types and taxonomies, with each record stored whole in one custom table. No WooCommerce, no ACF or
  Meta Box, no page builder.
- Polylang Pro for the two languages, SEOPress (free) for head tags and sitemaps, Complianz for consent,
  Two-Factor for sign-in, and the host's page cache or WP Rocket.
- Filters as plain links and GET forms over real taxonomies. The enquiry form as a small REST route with `wp_mail`.
- Structured data as `ProductModel`, never `Product` with an offer, because there are no prices.
- DDEV for local work. GitHub Actions for checks and deploys.

**Who.** Proposed in the blueprint. The owner told the session to build from it ("Create everything yourself") and
has not commented on the individual choices.

## D-002 · 2026-12-13 · Four confirmations

**Decided.**

1. Records in Git stay the catalogue's source.
2. A pull request replaces the agent API.
3. The Next.js site's addresses are kept.
4. No specification is edited in wp-admin.

**The owner's words.** "I confirm section 5 decisions"

**Note.** Section 5 of the blueprint also asked him to approve the title patterns of its section 2. The session
reads his sentence as covering the four confirmations, which that section lists as such. The title patterns are
used as drafted until he says otherwise; nothing depends on them before Phase 4.

## D-001 · 2026-12-13 · The site is rebuilt as native WordPress

**Decided.** The website becomes one standalone WordPress site with its own theme and plugin. The earlier plan,
a WordPress theme that would serve an export of the Next.js build (`afoideli-wp-theme`), is dropped. The Vercel
hosting, the agent API and the Vercel picture store leave the design: the WordPress site reads nothing from them.

**The owner's words.** "Standalone WordPress only (standard managed/VPS WordPress hosting). No Vercel, no headless
frontend, no fragile multi-service syncs."

**Consequence.** The 4,945 picture masters are still in the Vercel store today. They must be copied out before
that store is closed. Where they go is an open question in `docs/STATE.md`.
