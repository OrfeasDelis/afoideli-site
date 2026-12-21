#!/usr/bin/env bash
# Replay the first non-empty listing in blueprint.json with the WordPress SQLite driver.
set -euo pipefail
root="$(cd "$(dirname "$0")/../.." && pwd)"
dir="$(mktemp -d)"
trap 'rm -rf "$dir"' EXIT
wp() { command wp --allow-root --path="$dir" "$@"; }

if [[ -n "${AFD_WP_TARBALL:-}" ]]; then
  tar xzf "$AFD_WP_TARBALL" -C "$dir" --strip-components=1
else
  wp core download --quiet
fi
sqlite="${AFD_SQLITE_ZIP:-$dir/sqlite.zip}"
if [[ -z "${AFD_SQLITE_ZIP:-}" ]]; then
  curl -fsSL https://downloads.wordpress.org/plugin/sqlite-database-integration.3.2.1.zip -o "$sqlite"
  echo "931fb6767b8296e69eb6e681725f4b194cc7faabb9b0976150553d14277bf798  $sqlite" | sha256sum --check
fi
unzip -q "$sqlite" -d "$dir/wp-content/plugins"
cp "$dir/wp-content/plugins/sqlite-database-integration/db.copy" "$dir/wp-content/db.php"
wp config create --dbname=sqlite --dbuser=wp --skip-check --skip-salts --quiet
wp config set WP_ENVIRONMENT_TYPE staging --quiet
wp config set AFD_CONTENT_DIR "$root/content" --quiet
wp core install --url=http://localhost --title="Playground test" --admin_user=test --admin_email=test@example.com --skip-email --quiet
wp plugin install "${AFD_POLYLANG_ZIP:-polylang}" --activate --quiet
ln -s "$root/web/wp-content/plugins/afoideli-core" "$dir/wp-content/plugins/afoideli-core"
wp plugin activate afoideli-core --quiet
wp afd setup
wp afd import --type=taxonomy,site,showroom
wp afd import --collection=florim-sensiterre
wp afd listing build --family=tile-category --force
wp eval '
if ( ! defined( "DB_ENGINE" ) || "sqlite" !== DB_ENGINE ) {
    WP_CLI::error( "The SQLite driver was not loaded." );
}
foreach ( array( "el", "en" ) as $lang ) {
    $list = afoideli_listing_list( "tile-category", $lang );
    if ( ! $list || 1 !== $list["totals"]["collection"] || ! empty( $list["totals"]["product"] )
        || ! afoideli_listing_card( "tile-category", $list, $lang, "collection", "florim-sensiterre" ) ) {
        WP_CLI::error( "Missing SensiTerre listing in " . $lang );
    }
}
WP_CLI::success( "SensiTerre is listed in Greek and English, its products through it (D-211)." );'
