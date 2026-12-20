# The v2 regression tools

Tools that measured v1 (the WordPress baseline at `975d2ed`, `docs/v1-archive.md`) so that v2 can be compared with it:
the same addresses, the same head tags and headings, the same interactions, side by side with the owner's reference
design. They never change a site, a record or a lock. Large output (screenshots, crawls) is kept outside Git; only the
crawl fixture is here.

| Tool | What it does |
| --- | --- |
| `sqlite-site.sh <folder> <port> <checkout>` | a disposable WordPress on SQLite (no MySQL needed) from a checkout, its plugin and theme linked; free Polylang; every email captured to a file (`mu-plugins/afd-mail-capture.php`), never sent. `AFD_TEST_HELPER=1` adds the WordPress test's helper (query counts for `scripts/perf/measure.mjs`) |
| `crawl.mjs` | crawls a site by its plain links and its head's canonical and alternates, with no script, from both home pages; records status, redirect, title, description, canonical, alternates, robots, headings, JSON-LD types; checks every redirect of `content/site/redirects.json`. `--seeds` adds addresses the links did not reach, marked `via: seed` |
| `parity.mjs` | compares a later crawl with the fixture: missing addresses, status and redirect changes, changed canonicals and alternates, lost headings and JSON-LD types; titles and descriptions reported |
| `screens.mjs` | screenshots in Greek and English at 350, 390, 768 and 1440 px: home, a category, collection and product of each built family, brands, showrooms, contact, search; the home with reduced motion and with script off |
| `interactions.mjs` | the interaction smoke list (its header lists each check), each in a fresh browser context, recorded pass or fail |
| `a11y.mjs` | axe-core's WCAG A and AA rules (contrast included) when axe-core is found (`--axe=<axe.min.js>`), the Tab order with visible focus, 44 px targets at 390 px, and animations left running under reduced motion; Greek and English, 390 and 1440 px |
| `moodboards-shots.mjs` | the Moodboards page in the reference's states: empty, picker open, Florim Earthtech in Desert Flakes and Carbon Ground, Compare, enlarged; el/en at 350–1440 px |
| `frame-shots.mjs` | the v2 frame (D-131): header, menu dialog on Category, with «More categories» open and on Feel, and the footer, el/en at 350–1440 px |
| `reference.mjs` | the owner's reference (#76, frame proposal at `69dc020`) as `npm run preview` serves it: home, menu (Category, Feel), `#brands`, `#brands/florim`, a product, `#moodboards` (picker, Earthtech in Desert Flakes and Carbon Ground, enlarged) |

Playwright comes from the repository if installed there, else from the global npm folder; Chrome from
`/usr/bin/google-chrome` (or `CHROME_PATH`). Nothing here is part of `npm run check` except `lib.test.ts`.

## The baseline v2 must keep: `fixtures/pre-v2-crawl.json.gz`

The crawl of `release/v2` at `a8ec0b1` (v1 with #74's listing fix and #76's proposal files; no page code of v2 yet),
built the same way, 20 December 2026: 2,279 addresses (200: 2,269, el 1,135, en 1,134; 301: 9; 404: 1), of which
1,950 are reached by plain links alone (169 collections and 703 products per language); all 414 redirects pass. The
listings build here, so this is the fixture a v2 build is compared with:

```
node tests/v2/parity.mjs --before=tests/v2/fixtures/pre-v2-crawl.json.gz --after=<v2 crawl>
```

What it already lacks, and v2 must not make worse: 367 pages without a meta description; 7 term pages without
language alternates and 8 without a canonical; 12 collections and 137 products per language that no plain link
reaches and that WordPress serves with its generic template (the families not built: 4Design, Decor Walther and
others); `/categories/tiles/wallpaper/` answers 404; the tap pages' whole-record reads (46 on Nostromo's collection and
product) and SensiTerre's 12.

## The v1 fixture

`fixtures/v1-crawl.json.gz`: the crawl of v1 on 19 December 2026, on WordPress 7.2 with SQLite Database Integration
3.2.1 and Polylang 3.9.3 (free), seeded with every Greek record and term address (`wp eval` of every published
`afd_*` post and term permalink), 2,197 addresses. It is a same-environment baseline: compare a v2 site built the same
way (`sqlite-site.sh`, free Polylang, the same seeds) so that the environment's own effects cancel out:

- English slugs: with free Polylang, WordPress gives English posts a suffix (`-2`) while the theme serves the English
  page at the Greek slug; the Greek pages' `en` alternate names which address is the English page, and the crawl
  follows it. With Polylang Pro the suffixes go.
- Listings: v1's listing builder fails on SQLite (the defect #74 fixed, D-127), so no category listing was built: the
  category pages show their pre-listing state, the tile looks' and two sanitary sub-categories' pages answer 404, and
  only 14 collections and 107 products per language are reachable by plain links. v2 includes #74's fix, so v2 will
  reach more by links; `parity.mjs` lists those as added, and the 404s that now answer as status changes.

```
tests/v2/sqlite-site.sh ~/wp-v2 8094 <v2 checkout>
wp --path=~/wp-v2 afd import && wp --path=~/wp-v2 afd import
(cd ~/wp-v2 && PHP_CLI_SERVER_WORKERS=3 php -S 127.0.0.1:8094 -t .) &
wp --path=~/wp-v2 eval '…'  > seeds.txt        # the Greek addresses: see the command in docs/v1-archive.md's evidence
node tests/v2/crawl.mjs --base=http://localhost:8094 --out=v2-crawl.json --seeds=seeds.txt --redirects=content/site/redirects.json
node tests/v2/parity.mjs --before=tests/v2/fixtures/v1-crawl.json.gz --after=v2-crawl.json --out=parity.json
```

The seed command used for v1 (Greek addresses only; the English ones come from each page's alternates):

```
wp eval '$o=[];foreach(get_post_types(["public"=>true])as$t){if(strpos($t,"afd_")!==0)continue;foreach(get_posts(["post_type"=>$t,"post_status"=>"publish","numberposts"=>-1,"fields"=>"ids","lang"=>""])as$i)$o[]=wp_make_link_relative(get_permalink($i));}foreach(get_taxonomies(["public"=>true])as$x){if(strpos($x,"afd_")!==0)continue;foreach(get_terms(["taxonomy"=>$x,"hide_empty"=>false,"lang"=>""])as$m){$l=get_term_link($m);if(!is_wp_error($l))$o[]=wp_make_link_relative($l);}}echo implode("\n",array_unique($o));' | grep -v '^/en/' > seeds.txt
```
