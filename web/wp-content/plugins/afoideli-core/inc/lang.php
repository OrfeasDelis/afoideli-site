<?php
/**
 * Languages. Greek is served at the root and English under /en; every record carries both.
 *
 * Polylang keeps the two versions of a post or term apart and links them. This file is the only place that names
 * Polylang: the rest of the plugin asks these functions. Without Polylang the site runs in Greek alone, which is how
 * the importer can still be tried on a bare WordPress.
 */

defined( 'ABSPATH' ) || exit;

/** The site's languages, the default first. */
function afoideli_languages(): array {
	return array( 'el', 'en' );
}

function afoideli_default_language(): string {
	return 'el';
}

/** Whether Polylang is active with its programming interface loaded. */
function afoideli_has_polylang(): bool {
	return function_exists( 'pll_set_post_language' ) && function_exists( 'pll_languages_list' ) && function_exists( 'PLL' );
}

/**
 * Whether the two versions of a page can share one slug (/collections/x/ and /en/collections/x/). That is a feature of
 * Polylang Pro. Without it WordPress gives the second version a suffix, and the importer says so.
 */
function afoideli_shared_slugs(): bool {
	return defined( 'POLYLANG_PRO' ) && POLYLANG_PRO;
}

/** The languages the importer writes: both when Polylang knows both, else Greek alone. */
function afoideli_import_languages(): array {
	if ( ! afoideli_has_polylang() ) {
		return array( afoideli_default_language() );
	}
	$known = pll_languages_list( array( 'fields' => 'slug' ) );
	$langs = array_values( array_intersect( afoideli_languages(), is_array( $known ) ? $known : array() ) );
	return $langs ? $langs : array( afoideli_default_language() );
}

/** The language of the page being served. */
function afoideli_current_language(): string {
	if ( function_exists( 'pll_current_language' ) ) {
		$lang = pll_current_language( 'slug' );
		if ( is_string( $lang ) && in_array( $lang, afoideli_languages(), true ) ) {
			return $lang;
		}
	}
	return afoideli_default_language();
}

/**
 * The catalogue's post types are translated, with no box to tick in Polylang's settings: named here, they are hidden
 * from its settings list and always on.
 */
function afoideli_pll_post_types( $types, $is_settings ) {
	foreach ( array_keys( afoideli_post_types() ) as $type ) {
		if ( $is_settings ) {
			unset( $types[ $type ] );
		} else {
			$types[ $type ] = $type;
		}
	}
	return $types;
}
add_filter( 'pll_get_post_types', 'afoideli_pll_post_types', 10, 2 );

/** The same for the catalogue's taxonomies. */
function afoideli_pll_taxonomies( $taxonomies, $is_settings ) {
	foreach ( afoideli_taxonomy_names() as $taxonomy ) {
		if ( $is_settings ) {
			unset( $taxonomies[ $taxonomy ] );
		} else {
			$taxonomies[ $taxonomy ] = $taxonomy;
		}
	}
	return $taxonomies;
}
add_filter( 'pll_get_taxonomies', 'afoideli_pll_taxonomies', 10, 2 );
