# Afoi Deli website

The Afoi Deli website as a standalone WordPress site: a catalogue-and-enquiry site for a retailer with showrooms in
Peristeri and Kolonaki, in Greek and English, with no prices and no cart.

This repository holds everything the site is made from:

| Folder | Holds |
| --- | --- |
| `content/` | The catalogue: one JSON record per brand, collection, product and showroom. The source of truth. |
| `scraping/`, `scripts/`, `lib/` | The pipeline that collects a maker's documents, digests them into records and checks them. |
| `web/wp-content/plugins/afoideli-core/` | The WordPress plugin: post types, taxonomies, the records table and `wp afd import`. |
| `web/wp-content/themes/afoideli/` | The theme (Phase 3). |
| `docs/` | Where things stand, what was decided, and how the site works. |
| `docs/design/proposals/` | The designers' proposals: how a page should look, before it is built. |

WordPress core, third-party plugins, uploads, the database, the picture masters and every secret stay out of Git.

Two kinds of model work here, each by its own rules file. Claude builds the site and starts with
[`CLAUDE.md`](CLAUDE.md) and [`docs/STATE.md`](docs/STATE.md), where things stand. A designer model, GPT in Codex or
Gemini in Antigravity, designs a page and starts with [`AGENTS.md`](AGENTS.md).
[`docs/page-workflow.md`](docs/page-workflow.md) says how a page goes from one to the other.

Where things stand is [`docs/STATE.md`](docs/STATE.md): it is kept current at the end of every session, so this file
does not repeat it.
