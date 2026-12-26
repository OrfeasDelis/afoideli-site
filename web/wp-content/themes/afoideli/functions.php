<?php
/**
 * Afoi Deli Floor + Bath: loads the theme's parts from inc/.
 *
 * The site's pages come from the pack in data/ (SPEC.md, section 3); inc/router.php decides which requests are pack
 * pages, views/pack-page.php prints them, and the templates at the theme's root print WordPress's own pages in the
 * site's frame; inc/enquiry.php sends the enquiry form's email; inc/tile-collection.php builds the pages of the tile
 * collections from their records, which views/pack-page.php prints like a page of the pack (D-030), and
 * inc/tap-category.php the taps category, inc/product-sheet.php the pages of the tile products and
 * inc/tap-collection.php the tap collections' and inc/tap-product.php the tap products' the same way (D-060, D-042,
 * D-050, D-074), inc/tile-category.php the tiles category and its looks (D-093), inc/sanitary-category.php the
 * sanitary category and its sub-categories (D-100), inc/sanitary-collection.php the sanitary collections (D-109) and
 * inc/sanitary-product.php the sanitary products (D-111); inc/tile-picker.php the tile collections' picker (D-221); inc/tile-collection.php also draws the collections of the other materials and inc/catalogue-category.php their categories, with inc/catalogue-views.php what the three surface categories, wellness and a category that holds nothing show (D-223) and inc/catalogue-models.php the one whose collections are chosen by model (D-228) and inc/catalogue-lines.php the one browsed by the use of a piece (D-229), with inc/browse.php what to look at next (D-216); inc/search.php the search results from the records (D-116); inc/home.php the home page from the records (D-120); inc/finish.php the finish and motion over every page (D-214). Nothing here writes
 * to the database but the enquiry's counts, as transients (inc/enquiry/store.php).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

foreach ( array( 'pack', 'render', 'router', 'head', 'enqueue', 'frame', 'home', 'setup', 'compat', 'enquiry', 'family', 'product-look', 'browse', 'collection-references', 'tile-collection', 'tap-category', 'product-sheet', 'tile-picker', 'tap-collection', 'tap-product', 'tile-category', 'catalogue-category', 'catalogue-models', 'catalogue-mirrors', 'catalogue-lines', 'catalogue-views', 'catalogue-mixes', 'sanitary-shared', 'sanitary-category', 'sanitary-collection', 'sanitary-product', 'kitchen-collection', 'kitchen-category', 'kitchen-product', 'search', 'brands', 'moodboards', 'brand', 'finish' ) as $afoideli_part ) {
	require_once __DIR__ . '/inc/' . $afoideli_part . '.php';
}
unset( $afoideli_part );
