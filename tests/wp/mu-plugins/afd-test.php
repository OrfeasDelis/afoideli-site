<?php
/**
 * For the local WordPress test only (tests/wp/README.md): never deployed. It registers the starter mapping as the
 * family "example-category", lets the test make a build fail before it is published, and writes one line of measures
 * for each request.
 */

if ( ! defined( 'SAVEQUERIES' ) ) {
	define( 'SAVEQUERIES', true );
}

add_filter(
	'afoideli_listing_families',
	static function ( $families ) {
		$starter = defined( 'AFOIDELI_CORE_DIR' ) ? AFOIDELI_CORE_DIR . '/inc/listing/starter-family.php.example' : '';
		if ( '' !== $starter && is_readable( $starter ) && ! isset( $families['example-category'] ) ) {
			$families['example-category'] = require $starter;
		}
		return $families;
	}
);

add_action(
	'afoideli_listing_before_publish',
	static function ( $family ) {
		if ( getenv( 'AFD_TEST_FAIL_BUILD' ) === $family ) {
			throw new RuntimeException( 'the test asked this build to fail' );
		}
	}
);

add_action(
	'shutdown',
	static function () {
		global $wpdb;
		$log = getenv( 'AFD_TEST_METRICS' );
		if ( ! $log ) {
			return;
		}
		$records = 0;
		$time    = 0.0;
		foreach ( (array) $wpdb->queries as $query ) {
			$time += $query[1];
			if ( false !== strpos( $query[0], 'afd_records' ) ) {
				++$records;
			}
		}
		file_put_contents( // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
			$log,
			wp_json_encode(
				array(
					'uri'            => isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '', // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
					'queries'        => count( (array) $wpdb->queries ),
					'query_ms'       => round( $time * 1000, 1 ),
					'record_queries' => $records,
					'peak_mb'        => round( memory_get_peak_usage( true ) / 1048576, 1 ),
				)
			) . "\n",
			FILE_APPEND
		);
	},
	9999
);
