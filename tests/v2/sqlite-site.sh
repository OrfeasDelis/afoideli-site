#!/usr/bin/env bash
# Builds a disposable WordPress on SQLite (no MySQL or MariaDB server needed) from a checkout of this repository, for
# the v2 regression tools and the v1 recovery rehearsal (docs/v1-archive.md). The checkout's plugin and theme are
# linked, never copied, and the checkout is not written to. Everything of the site lives in <folder>; to start again,
# delete <folder>. Nothing here is for a live or staging host.
#
#   tests/v2/sqlite-site.sh <folder> <port> <checkout>          AFD_TEST_HELPER=1 adds the WordPress test's helper
#
# Needs PHP 8 with pdo_sqlite, WP-CLI as `wp`, and the internet for wordpress.org (WordPress, Polylang, SQLite Database
# Integration). Polylang is the free plugin: English addresses carry a suffix (-2) where a Greek one has the same slug,
# as `wp afd import` warns; with Polylang Pro they would not.
set -euo pipefail
dir="${1:?a folder for the site}"
port="${2:?a port}"
src="$(cd "${3:?a checkout of the repository}" && pwd)"
wp() { command wp --allow-root --path="$dir" "$@"; }

mkdir -p "$dir"
[ -f "$dir/wp-load.php" ] || wp core download --quiet
if [ ! -d "$dir/wp-content/plugins/sqlite-database-integration" ]; then
  tmp="$(mktemp -d)"
  curl -sSL -o "$tmp/sqlite.zip" https://downloads.wordpress.org/plugin/sqlite-database-integration.latest-stable.zip
  unzip -q "$tmp/sqlite.zip" -d "$dir/wp-content/plugins/"
  rm -rf "$tmp"
fi
plugin="$dir/wp-content/plugins/sqlite-database-integration"
sed -e "s#{SQLITE_IMPLEMENTATION_FOLDER_PATH}#$plugin#" -e "s#{SQLITE_PLUGIN}#sqlite-database-integration/load.php#g" "$plugin/db.copy" > "$dir/wp-content/db.php"
rm -rf "$dir/wp-content/database" "$dir/wp-config.php"
wp config create --dbname=afd --dbuser=none --dbpass=none --dbhost=localhost --skip-check --quiet
wp config set DB_DIR "$dir/wp-content/database" --quiet
wp config set WP_ENVIRONMENT_TYPE staging --quiet
wp config set AFD_CONTENT_DIR "$src/content" --quiet
wp core install --url="http://localhost:$port" --title="Afoi Deli disposable" --admin_user=disposable --admin_email=disposable@example.invalid --admin_password="$(head -c 18 /dev/urandom | base64)" --skip-email --quiet
wp plugin activate sqlite-database-integration --quiet
ln -sfn "$src/web/wp-content/plugins/afoideli-core" "$dir/wp-content/plugins/afoideli-core"
ln -sfn "$src/web/wp-content/themes/afoideli" "$dir/wp-content/themes/afoideli"
# The WordPress test's helper (query counts for scripts/perf/measure.mjs, a test-only listing family) only when asked:
# a baseline crawl or screenshot is taken without it.
mkdir -p "$dir/wp-content/mu-plugins"
# No email leaves a disposable site: each is written to wp-content/afd-mail-capture.jsonl (tests/v2/mu-plugins/).
ln -sfn "$(cd "$(dirname "$0")" && pwd)/mu-plugins/afd-mail-capture.php" "$dir/wp-content/mu-plugins/afd-mail-capture.php"
rm -f "$dir/wp-content/mu-plugins/afd-test.php"
if [ "${AFD_TEST_HELPER:-0}" = 1 ]; then
  mkdir -p "$dir/wp-content/mu-plugins"
  ln -sfn "$src/tests/wp/mu-plugins/afd-test.php" "$dir/wp-content/mu-plugins/afd-test.php"
fi
[ -d "$dir/wp-content/plugins/polylang" ] && wp plugin activate polylang --quiet || wp plugin install polylang --activate --quiet
wp transient delete pll_activation_redirect --quiet || true
wp plugin activate afoideli-core --quiet
wp theme activate afoideli --quiet
wp afd setup
echo "Ready: $dir on SQLite, http://localhost:$port, records from $src/content. Next: wp --path=$dir afd import"
