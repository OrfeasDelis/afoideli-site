#!/usr/bin/env bash
# npm run site: the website as this checkout holds it, as a WordPress on this computer (D-207).
#
# Every built page family, the frame, the home, Brands and Moodboards, with the whole catalogue of content/ imported,
# in Greek and in English, at http://localhost:<port>/ (8088 unless PORT is set). The site is built again from the
# checkout on every run (tests/v2/sqlite-site.sh), so it shows exactly the branch you are on: `git switch main` first to
# see the site as merged. The pictures come from the picture store, so it needs the internet. No email leaves it.
# Stop it with Ctrl+C. It writes nothing in the checkout; the site lives in AFD_SITE_DIR (default ~/afoideli-local-site).
#
# Needs PHP 8 with pdo_sqlite and WP-CLI as `wp`. Polylang is the free plugin, so English addresses whose Greek twin has
# the same slug carry a suffix (-2), as they will not with Polylang Pro.
set -euo pipefail
root="$(cd "$(dirname "$0")/.." && pwd)"
port="${PORT:-8088}"
dir="${AFD_SITE_DIR:-$HOME/afoideli-local-site}"
command -v wp > /dev/null || { echo "npm run site needs WP-CLI as \`wp\` (https://wp-cli.org). Without it, open the preview link of docs/runbook.md, \"Preview in the browser\"." >&2; exit 1; }
php -m | grep -qi '^pdo_sqlite$' || { echo "npm run site needs PHP 8 with pdo_sqlite." >&2; exit 1; }
"$root/tests/v2/sqlite-site.sh" "$dir" "$port" "$root"
wp --allow-root --path="$dir" afd import
echo "The site of $(git -C "$root" rev-parse --abbrev-ref HEAD) ($(git -C "$root" rev-parse --short HEAD)): http://localhost:$port/  (English: http://localhost:$port/en/). Ctrl+C stops it."
# PHP's own server, not `wp server`: that one answers 404 for the styles and scripts of a linked theme.
export PHP_CLI_SERVER_WORKERS="${PHP_CLI_SERVER_WORKERS:-3}"
exec php -S "localhost:$port" -t "$dir"
