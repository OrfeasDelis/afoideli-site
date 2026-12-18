# The WordPress test

`npm run test:wp -- --wp=<site folder>` runs the listing system on a real WordPress (D-103,
`docs/rules/performance.md`). It is apart from `npm run check` on purpose: it takes minutes and needs a database, and
a routine change to the catalogue does not need it. Run it after a change to a template, to the importer, to a listing
mapping or to the shared listing code, and before the pull request.

It never touches the real catalogue. It copies `content/` to a temporary folder, changes the copy and imports the copy
(`wp afd import --dir`). The site it uses is disposable.

```
tests/wp/setup.sh ~/afd-test afd_test 8090     once: WordPress, Polylang, the plugin and theme by link, an empty database
npm run test:wp -- --wp=$HOME/afd-test         about three minutes
```

`setup.sh` needs PHP 8 with mysqli, WP-CLI, a MySQL or MariaDB server (`DB_HOST`, `DB_USER`, `DB_PASSWORD`; default
localhost, root, no password) and the internet for wordpress.org. The database it is given is dropped and made again,
so it accepts only a name that begins `afd_test` or `afd_scale`. The GitHub check runs both, in the job "WordPress".

What it checks is listed at the top of `run.mjs`. `mu-plugins/afd-test.php` is the test's helper: it registers the
starter mapping as a family, lets a build be made to fail, and writes each request's query counts. It is never deployed.

Where the site folder is missing the command says the test was NOT RUN and fails.

## The page corpus

`tests/wp/corpus.mjs` proves that a change which must not change any page did not (D-115): a refactor of the
families' shared base (`web/wp-content/themes/afoideli/inc/family.php`) or of what every family calls. On a site
holding the catalogue (`wp afd import`), served with several workers (`PHP_CLI_SERVER_WORKERS=8 wp server`):

```
node tests/wp/corpus.mjs capture --wp=<site folder> --base=http://localhost:<port> --out=<folder>   before the change
node tests/wp/corpus.mjs compare --wp=<site folder> --base=http://localhost:<port> --out=<folder>   after it
```

It fetches every category, sub-category, collection and product page of the families built from the records, in both
languages, with the later pages and the queries their addresses accept (and those the pages link to), every listing
answer a page asks for, and what the request band names for each address; it fails on any byte that differs, but an
asset's version. About four minutes each way. It is not part of `npm run test:wp`: it needs the real catalogue, and
`test:wp` imports a changed copy into its site.
