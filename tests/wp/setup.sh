#!/usr/bin/env bash
# Builds a disposable WordPress for `npm run test:wp` (tests/wp/README.md): WordPress, Polylang, this repository's
# plugin and theme by link, the test's helper as a must-use plugin, and an empty database. Nothing of it is in Git.
#
#   tests/wp/setup.sh <folder> [database] [port]
#
# Needs: PHP 8 with mysqli, WP-CLI as `wp`, a MySQL or MariaDB server reached with the variables DB_HOST, DB_USER and
# DB_PASSWORD (default localhost, root, no password), and the internet for wordpress.org. The database named is dropped
# and made again: never name one that holds anything.
set -euo pipefail
dir="${1:?a folder for the test site}"
db="${2:-afd_test}"
port="${3:-8090}"
root="$(cd "$(dirname "$0")/../.." && pwd)"
host="${DB_HOST:-localhost}"; user="${DB_USER:-root}"; pass="${DB_PASSWORD:-}"
wp() { command wp --allow-root --path="$dir" "$@"; }

case "$db" in afd_test*|afd_scale*) ;; *) echo "The test database must be named afd_test… or afd_scale…: it is dropped." >&2; exit 1;; esac
mkdir -p "$dir"
if [ ! -f "$dir/wp-load.php" ]; then
  if [ -n "${AFD_WP_TARBALL:-}" ]; then tar xzf "$AFD_WP_TARBALL" -C "$dir" --strip-components=1; else wp core download --quiet; fi
fi
mysql -h"$host" -u"$user" ${pass:+-p"$pass"} -e "DROP DATABASE IF EXISTS \`$db\`; CREATE DATABASE \`$db\`"
rm -f "$dir/wp-config.php"
wp config create --dbname="$db" --dbuser="$user" --dbpass="$pass" --dbhost="$host" --skip-check --quiet
wp config set WP_ENVIRONMENT_TYPE staging --quiet
wp config set AFD_CONTENT_DIR "$root/content" --quiet
wp core install --url="http://localhost:$port" --title="Afoi Deli test" --admin_user=test --admin_email=test@example.com --admin_password="$(head -c 18 /dev/urandom | base64)" --skip-email --quiet
mkdir -p "$dir/wp-content/mu-plugins"
ln -sfn "$root/web/wp-content/plugins/afoideli-core" "$dir/wp-content/plugins/afoideli-core"
ln -sfn "$root/web/wp-content/themes/afoideli" "$dir/wp-content/themes/afoideli"
ln -sfn "$root/tests/wp/mu-plugins/afd-test.php" "$dir/wp-content/mu-plugins/afd-test.php"
if [ -n "${AFD_POLYLANG_ZIP:-}" ]; then wp plugin install "$AFD_POLYLANG_ZIP" --activate --quiet; else wp plugin install polylang --activate --quiet; fi
wp transient delete pll_activation_redirect --quiet || true
wp plugin activate afoideli-core --quiet
wp theme activate afoideli --quiet
wp afd setup
echo "Ready: $dir, database $db, http://localhost:$port"
