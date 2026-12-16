<?php
/**
 * Prints the listing families as JSON, without WordPress: each family's name, category, version, page type, kinds,
 * filter groups, the record fields it reads, and what is wrong with its definition. `npm run locks:check` reads this
 * (scripts/lib/locks/listing.ts) to hold each family against its lock and the record schemas, so a mapping that
 * reads a field no schema has, or that cannot be built, fails the check before it reaches a site.
 *
 * Usage: php bin/listing-definitions.php [--also=<definition file>]…
 * `--also` adds a definition from outside inc/listing/families/ (a test's broken mapping, a starter being tried).
 */

if ( 'cli' !== PHP_SAPI ) {
	exit( 1 );
}
define( 'ABSPATH', __DIR__ . '/' );
define( 'AFOIDELI_LISTING_TEST', true );
define( 'AFOIDELI_CORE_DIR', dirname( __DIR__ ) );

$afoideli_extra = array();
foreach ( array_slice( $argv, 1 ) as $afoideli_arg ) {
	if ( preg_match( '/^--also=(.+)$/', $afoideli_arg, $afoideli_match ) ) {
		$afoideli_extra[] = $afoideli_match[1];
	}
}

// The few WordPress functions the registry touches when it is only read.
function add_action() {}
function add_filter() {}
function apply_filters( $hook, $value ) {
	global $afoideli_extra;
	if ( 'afoideli_listing_families' === $hook ) {
		foreach ( $afoideli_extra as $file ) {
			$definition = require $file;
			if ( is_array( $definition ) ) {
				$value[ (string) ( $definition['family'] ?? basename( $file, '.php' ) ) ] = $definition;
			}
		}
	}
	return $value;
}

require dirname( __DIR__ ) . '/inc/listing.php';

$afoideli_out = array();
foreach ( afoideli_listing_families() as $afoideli_name => $afoideli_definition ) {
	$afoideli_facets = array();
	foreach ( (array) ( $afoideli_definition['facets'] ?? array() ) as $afoideli_facet => $afoideli_settings ) {
		$afoideli_facets[ $afoideli_facet ] = array(
			'id'    => $afoideli_settings['id'] ?? null,
			'order' => $afoideli_settings['order'] ?? 'text',
			'label' => $afoideli_settings['label'] ?? null,
		);
	}
	$afoideli_out[] = array(
		'family'    => (string) $afoideli_name,
		'category'  => $afoideli_definition['category'] ?? null,
		'version'   => $afoideli_definition['version'] ?? null,
		'page_type' => $afoideli_definition['page_type'] ?? null,
		'kinds'     => $afoideli_definition['kinds'] ?? null,
		'facets'    => $afoideli_facets,
		'reads'     => $afoideli_definition['reads'] ?? null,
		'problems'  => afoideli_listing_definition_problems( $afoideli_definition ),
	);
}
echo json_encode(
	array(
		'budgets'  => afoideli_listing_budgets(),
		'families' => $afoideli_out,
	),
	JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT
), "\n";
