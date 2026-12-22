<?php
/**
 * The two settings a server gives the site (D-220): its stage, which decides whether search engines may list it, and
 * whether it serves the pictures itself.
 */

$theme = dirname( __DIR__, 2 ) . '/web/wp-content/themes/afoideli/inc/';
require_once $theme . 'pack.php';
require_once $theme . 'head.php';

$page = static fn( $key, $head = array() ) => array( 'key' => $key, 'head' => $head );

return array(
	'a site is in production only where its server says so in words' => static function () {
		putenv( 'WP_ENVIRONMENT_TYPE' );
		afd_same( 'review', afoideli_stage(), 'nobody said' );
		putenv( 'WP_ENVIRONMENT_TYPE=staging' );
		afd_same( 'review', afoideli_stage(), 'staging' );
		putenv( 'WP_ENVIRONMENT_TYPE=production' );
		afd_same( 'production', afoideli_stage(), 'production' );
		putenv( 'WP_ENVIRONMENT_TYPE' );
	},
	'before production every page is kept from search engines' => static function () use ( $page ) {
		afd_true( afoideli_hidden( $page( '/', array( 'noindex' => false ) ) ), 'the home' );
	},
	'in production a page is hidden by its record, and an old catalogue page that no record vouches for' => static function () use ( $page ) {
		putenv( 'WP_ENVIRONMENT_TYPE=production' );
		$hidden = array_map(
			'afoideli_hidden',
			array(
				$page( '/collections/a', array( 'noindex' => false ) ),
				$page( '/collections/a', array( 'noindex' => true ) ),
				$page( '/products/a' ),
				$page( '/showrooms' ),
				$page( '/collections' ),
			)
		);
		putenv( 'WP_ENVIRONMENT_TYPE' );
		afd_same( array( false, true, true, false, false ), $hidden );
	},
);
