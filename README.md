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

WordPress core, third-party plugins, uploads, the database, the picture masters and every secret stay out of Git.

Start with [`CLAUDE.md`](CLAUDE.md) for the rules and [`docs/STATE.md`](docs/STATE.md) for where things stand.

Status: Phase 1 (foundation) in progress, December 2026.
