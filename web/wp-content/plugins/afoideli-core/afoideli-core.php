<?php
/**
 * Plugin Name:       Afoi Deli Core
 * Description:       The catalogue's post types, taxonomies and records table, and the importer that loads the records of content/ into WordPress.
 * Version:           0.9.0
 * Requires at least: 6.8
 * Requires PHP:      8.0
 * Author:            Afoi Deli
 * Text Domain:       afoideli
 *
 * The catalogue's source of truth is the repository's content/ folder: one JSON record per brand, collection, product
 * and showroom. This plugin gives WordPress the shapes those records land in and the one command that loads them,
 * `wp afd import`. Nothing here edits a record: a record changes in Git, and the import follows.
 */

defined( 'ABSPATH' ) || exit;

define( 'AFOIDELI_CORE_VERSION', '0.9.0' );
define( 'AFOIDELI_CORE_DIR', __DIR__ );

/** The version of the record contract this plugin reads: schema/VERSION in the repository. */
define( 'AFOIDELI_SCHEMA_VERSION', '4' );

require_once __DIR__ . '/inc/model.php';
require_once __DIR__ . '/inc/records.php';
require_once __DIR__ . '/inc/lang.php';
require_once __DIR__ . '/inc/redirects.php';
require_once __DIR__ . '/inc/listing.php';
require_once __DIR__ . '/inc/search.php';
require_once __DIR__ . '/inc/moodboards.php';
require_once __DIR__ . '/inc/frame.php';
require_once __DIR__ . '/inc/business.php';
require_once __DIR__ . '/inc/exposure.php';

register_activation_hook( __FILE__, 'afoideli_activate' );

/** On activation: the records table, then the rewrite rules of the post types and taxonomies. */
function afoideli_activate() {
	afoideli_install_records_table();
	afoideli_install_listing_tables();
	afoideli_install_search_table();
	afoideli_install_moodboards_tables();
	afoideli_register_model();
	flush_rewrite_rules();
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once __DIR__ . '/inc/importer.php';
	require_once __DIR__ . '/inc/listing-build.php';
	require_once __DIR__ . '/inc/search-build.php';
	require_once __DIR__ . '/inc/moodboards-build.php';
	require_once __DIR__ . '/inc/frame-build.php';
	require_once __DIR__ . '/inc/verify.php';
	require_once __DIR__ . '/inc/cli.php';
}
