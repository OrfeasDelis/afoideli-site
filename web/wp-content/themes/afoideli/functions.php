<?php
/**
 * Afoi Deli Floor + Bath: loads the theme's parts from inc/.
 *
 * The site's pages come from the pack in data/ (SPEC.md, section 3); inc/router.php decides which requests are pack
 * pages, views/pack-page.php prints them, and the templates at the theme's root print WordPress's own pages in the
 * site's frame; inc/enquiry.php sends the enquiry form's email; inc/tile-collection.php builds the pages of the tile
 * collections from their records, which views/pack-page.php prints like a page of the pack (D-030), and
 * inc/tap-category.php the taps category, and inc/product-sheet.php the pages of the tile products, the same way
 * (D-060, D-042). Nothing here writes
 * to the database but the enquiry's counts, as transients (inc/enquiry/store.php).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

foreach ( array( 'pack', 'render', 'router', 'head', 'enqueue', 'frame', 'setup', 'compat', 'enquiry', 'tile-collection', 'tap-category', 'product-sheet' ) as $afoideli_part ) {
	require_once __DIR__ . '/inc/' . $afoideli_part . '.php';
}
unset( $afoideli_part );
