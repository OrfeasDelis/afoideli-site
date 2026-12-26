<?php
/**
 * The site search (D-116): one prepared table that `wp afd import` writes from the records table, and the bounded
 * queries a request reads it with. It replaces the theme's static search document (data/search-<lang>.json, 154
 * entries exported on 11 December), which could never hold a record added after it.
 *
 * - The table `{prefix}afd_search` holds one row per record and language the import publishes: its kind, its place in
 *   the order of the results (brands, collections, products, each in the catalogue's order; not the showrooms, D-118), its name, its
 *   line, its address, its text as the search compares it (folded, and as a skeleton for codes) and the few values its
 *   result card prints. It is built by inc/search-build.php, like the listing tables: beside the build in use, checked,
 *   published by one write of the option `afd_search_state`. It is not a source: `wp afd search build --force` makes
 *   it again from the records table and the synonyms `wp afd import` stored.
 * - A query is read word by word with the Node site's rules (inc/search/text.php). The database compares each word's
 *   reading with every row's text (a scan of the prepared table, the one thing that grows with the catalogue: the
 *   rule of docs/rules/performance.md), then reads only the rows of each page of results, in the order: three queries
 *   at most, however many words.
 * - GET /wp-json/afd/v1/search answers the header's and the menu's fields (the first eight and the count) and any page
 *   of a group of results. Public, read-only, bounded, the same for every visitor.
 *
 * Nothing here ships the catalogue to a browser.
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/search/text.php';
require_once __DIR__ . '/search/entries.php';

/** The shape of the search table. Rises when the table changes; the next build installs it again. */
const AFOIDELI_SEARCH_DB_VERSION = '1';

/** The revision of what an entry holds (inc/search/entries.php). Part of every build's fingerprint. 2: no showrooms (D-118). 4: the codes of the tile collections (D-221). 5: the colours of natural materials (D-224). */
const AFOIDELI_SEARCH_ENGINE = 8;

/** The longest query read, in characters (the Node site's results page, MAX_QUERY_LENGTH). */
const AFOIDELI_SEARCH_MAX_QUERY = 100;

/** The most words of a query read: the rest are left out. */
const AFOIDELI_SEARCH_MAX_WORDS = 12;

/** The most results one answer gives. */
const AFOIDELI_SEARCH_MAX_LIMIT = 48;

/** The search table's name, with the site's prefix. */
function afoideli_search_table(): string {
	global $wpdb;
	return $wpdb->prefix . 'afd_search';
}

/** Creates or updates the search table. Safe to run again. */
function afoideli_install_search_table(): void {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table   = afoideli_search_table();
	$charset = $wpdb->get_charset_collate();
	dbDelta(
		"CREATE TABLE {$table} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			build int(10) unsigned NOT NULL,
			lang char(2) NOT NULL,
			pos int(10) unsigned NOT NULL,
			kind varchar(12) NOT NULL,
			uid varchar(64) NOT NULL,
			href varchar(255) NOT NULL,
			name varchar(255) NOT NULL,
			meta text NOT NULL,
			hay mediumtext NOT NULL,
			bones mediumtext NOT NULL,
			card text NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY seq (build,lang,pos),
			KEY record (build,lang,kind,uid)
		) {$charset};"
	);
	update_option( 'afd_search_db_version', AFOIDELI_SEARCH_DB_VERSION, false );
}

/**
 * The published build: its number, its languages, its fingerprint, its counts and each language's synonym groups as
 * the search compares them.
 *
 * @return array
 */
function afoideli_search_state(): array {
	$state = get_option( 'afd_search_state', array() );
	return is_array( $state ) ? $state : array();
}

/**
 * The build a request may read in a language, or 0.
 *
 * @param string $lang "el" or "en".
 */
function afoideli_search_build( string $lang ): int {
	$state = afoideli_search_state();
	if ( (string) ( $state['db'] ?? '' ) !== AFOIDELI_SEARCH_DB_VERSION || (int) ( $state['engine'] ?? 0 ) !== AFOIDELI_SEARCH_ENGINE ) {
		return 0;
	}
	return in_array( $lang, (array) ( $state['langs'] ?? array() ), true ) ? (int) ( $state['build'] ?? 0 ) : 0;
}

/**
 * A query as the search reads it: the first 100 characters, trimmed (the Node site's readQuery).
 *
 * @param mixed $typed What was typed.
 */
function afoideli_search_clean_query( $typed ): string {
	$typed = is_string( $typed ) ? $typed : '';
	$typed = (string) wp_check_invalid_utf8( $typed );
	$typed = (string) preg_replace( '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $typed );
	return trim( mb_substr( trim( $typed ), 0, AFOIDELI_SEARCH_MAX_QUERY, 'UTF-8' ) );
}

/**
 * The SQL condition of one reading, with its values: one of its words in the row's text, or one of its codes in its
 * skeleton. Byte comparison: the table's collation would hold «σ» and «ς», or accented and plain letters, for one.
 *
 * @param array $reading afoideli_search_reading_of().
 * @return array{0: string, 1: array}
 */
function afoideli_search_condition( array $reading ): array {
	global $wpdb;
	$parts  = array();
	$values = array();
	foreach ( $reading['words'] as $word ) {
		$parts[]  = 'hay LIKE BINARY %s';
		$values[] = '%' . $wpdb->esc_like( $word ) . '%';
	}
	foreach ( $reading['codes'] as $code ) {
		$parts[]  = 'bones LIKE BINARY %s';
		$values[] = '%' . $wpdb->esc_like( $code ) . '%';
	}
	return array( array() === $parts ? '0' : '(' . implode( ' OR ', $parts ) . ')', $values );
}

/**
 * A query made ready for the table: the build to read, and the WHERE that holds every word of it. A word read as typed
 * that finds nothing is read on the keyboard's other layout when that finds something: one query answers, for every
 * word at once, whether each of its readings finds anything. Null when there is no build or no word.
 *
 * @param string $lang  "el" or "en".
 * @param string $query afoideli_search_clean_query().
 * @return array{build: int, where: string, values: array, words: string[]}|null
 */
function afoideli_search_prepare_query( string $lang, string $query ): ?array {
	global $wpdb;
	$build = afoideli_search_build( $lang );
	$words = array_slice( afoideli_search_typed_words( $query ), 0, AFOIDELI_SEARCH_MAX_WORDS );
	if ( 0 === $build || array() === $words ) {
		return null;
	}
	$table  = afoideli_search_table();
	$groups = (array) ( afoideli_search_state()['synonyms'][ $lang ] ?? array() );
	$both   = array();
	foreach ( $words as $typed ) {
		$both[] = afoideli_search_readings( $typed, $groups );
	}
	$probes = array();
	$values = array();
	foreach ( $both as $at => $pair ) {
		if ( null === $pair['other'] ) {
			continue;
		}
		foreach ( array( 'own', 'other' ) as $which ) {
			list( $sql, $more ) = afoideli_search_condition( $pair[ $which ] );
			$probes[]           = "MAX({$sql}) AS w{$at}_{$which}";
			$values             = array_merge( $values, $more );
		}
	}
	$found = array();
	if ( array() !== $probes ) {
		$values[] = $build;
		$values[] = $lang;
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- the table name is the site's own; the conditions are placeholders.
		$found = (array) $wpdb->get_row( $wpdb->prepare( 'SELECT ' . implode( ', ', $probes ) . " FROM {$table} WHERE build = %d AND lang = %s", $values ), ARRAY_A );
	}
	$where  = array( 'build = %d', 'lang = %s' );
	$values = array( $build, $lang );
	foreach ( $both as $at => $pair ) {
		$reading = $pair['own'];
		if ( null !== $pair['other'] && empty( $found[ "w{$at}_own" ] ) && ! empty( $found[ "w{$at}_other" ] ) ) {
			$reading = $pair['other'];
		}
		list( $sql, $more ) = afoideli_search_condition( $reading );
		$where[]            = $sql;
		$values             = array_merge( $values, $more );
	}
	return array(
		'build'  => $build,
		'where'  => implode( ' AND ', $where ),
		'values' => $values,
		'words'  => $words,
	);
}

/**
 * How many results of each kind a prepared query has: one query.
 *
 * @param array $prepared afoideli_search_prepare_query().
 * @return array<string, int> Every kind, in the results' order.
 */
function afoideli_search_totals( array $prepared ): array {
	global $wpdb;
	$table  = afoideli_search_table();
	$totals = array_fill_keys( array_keys( AFOIDELI_SEARCH_KINDS ), 0 );
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- as above.
	foreach ( (array) $wpdb->get_results( $wpdb->prepare( "SELECT kind, COUNT(*) AS n FROM {$table} WHERE {$prepared['where']} GROUP BY kind", $prepared['values'] ) ) as $row ) {
		if ( isset( $totals[ $row->kind ] ) ) {
			$totals[ $row->kind ] = (int) $row->n;
		}
	}
	return $totals;
}

/**
 * One page of the results of a prepared query, in their order: one query, which reads only the rows of the page.
 *
 * @param array  $prepared afoideli_search_prepare_query().
 * @param string $kind     One kind, or "" for every kind.
 * @param int    $offset   The first result.
 * @param int    $limit    How many, at most AFOIDELI_SEARCH_MAX_LIMIT.
 * @return array[] Each: kind, uid, href, name, meta, card.
 */
function afoideli_search_slice( array $prepared, string $kind, int $offset, int $limit ): array {
	global $wpdb;
	$table  = afoideli_search_table();
	$where  = $prepared['where'];
	$values = $prepared['values'];
	if ( isset( AFOIDELI_SEARCH_KINDS[ $kind ] ) ) {
		$where   .= ' AND kind = %s';
		$values[] = $kind;
	}
	$values[] = max( 1, min( AFOIDELI_SEARCH_MAX_LIMIT, $limit ) );
	$values[] = max( 0, $offset );
	$entries  = array();
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- as above.
	foreach ( (array) $wpdb->get_results( $wpdb->prepare( "SELECT kind, uid, href, name, meta, card FROM {$table} WHERE {$where} ORDER BY pos LIMIT %d OFFSET %d", $values ) ) as $row ) {
		$card      = json_decode( (string) $row->card, true );
		$entries[] = array(
			'kind' => (string) $row->kind,
			'uid'  => (string) $row->uid,
			'href' => (string) $row->href,
			'name' => (string) $row->name,
			'meta' => (string) $row->meta,
			'card' => is_array( $card ) ? $card : array(),
		);
	}
	return $entries;
}

/**
 * What a query finds in a language: how many of each kind, and for each kind asked one page of its results, in the
 * results' order. At most 2 + one query per kind that has results.
 *
 * @param string   $lang   "el" or "en".
 * @param string   $query  afoideli_search_clean_query().
 * @param string[] $kinds  The kinds to read a page of; [""] reads one page of every kind together.
 * @param int      $offset The first result of each page.
 * @param int      $limit  How many, at most AFOIDELI_SEARCH_MAX_LIMIT.
 * @return array{ready: bool, build: int, query: string, total: int, totals: array<string, int>, groups: array<string, array[]>}
 */
function afoideli_search_find( string $lang, string $query, array $kinds = array( '' ), int $offset = 0, int $limit = 8 ): array {
	$build  = afoideli_search_build( $lang );
	$answer = array(
		'ready'  => $build > 0,
		'build'  => $build,
		'query'  => $query,
		'total'  => 0,
		'totals' => array_fill_keys( array_keys( AFOIDELI_SEARCH_KINDS ), 0 ),
		'groups' => array(),
	);
	$key    = 'find:' . wp_json_encode( array( $lang, $build, $query, $kinds, $offset, $limit ) );
	$cached = $build > 0 ? afoideli_listing_cache_get( $key ) : null;
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$prepared = afoideli_search_prepare_query( $lang, $query );
	if ( null === $prepared ) {
		return $answer;
	}
	$answer['totals'] = afoideli_search_totals( $prepared );
	$answer['total']  = array_sum( $answer['totals'] );
	foreach ( $kinds as $kind ) {
		$kind      = isset( AFOIDELI_SEARCH_KINDS[ $kind ] ) ? $kind : '';
		$available = '' === $kind ? $answer['total'] : $answer['totals'][ $kind ];
		$answer['groups'][ $kind ] = $offset < $available ? afoideli_search_slice( $prepared, $kind, $offset, $limit ) : array();
		// A code or a decor's name opens the tile collection on that choice (D-221).
		foreach ( $answer['groups'][ $kind ] as $at => $entry ) {
			$code = 'collection' === $entry['kind'] ? afoideli_search_land( $entry, afoideli_search_typed_words( $query ) ) : '';
			if ( '' !== $code ) {
				$answer['groups'][ $kind ][ $at ]['href'] .= '?cod=' . rawurlencode( $code ) . ( $entry['card']['at'] ?? '' );
			}
			// A colour's name or code leads to that colour; a name several share offers each (D-224).
			$shades = afoideli_search_shades( $entry, afoideli_search_typed_words( $query ) );
			unset( $answer['groups'][ $kind ][ $at ]['card']['shades'] );
			foreach ( $shades as $shade ) {
				$answer['groups'][ $kind ][ $at ]['choices'][] = array(
					'name'   => trim( $shade[2] . ' ' . $shade[1] ),
					'href'   => $entry['href'] . '?col=' . rawurlencode( $shade[0] ) . '#range',
					'swatch' => $shade[3],
				);
			}
			if ( 1 === count( $shades ) ) {
				$answer['groups'][ $kind ][ $at ]['href'] = $answer['groups'][ $kind ][ $at ]['choices'][0]['href'];
			}
		}
	}
	afoideli_listing_cache_set( $key, $answer );
	return $answer;
}

// ------------------------------------------------------------------------------------------------- the REST route

/**
 * GET /wp-json/afd/v1/search?lang=el&q=…[&kind=product&offset=0&limit=8]: the header's and the menu's fields ask it as
 * the visitor types. Public, read-only, bounded (at most 48 results, three queries), the same for every visitor.
 */
function afoideli_search_register_route(): void {
	register_rest_route(
		'afd/v1',
		'/search',
		array(
			'methods'             => 'GET',
			'callback'            => 'afoideli_search_rest',
			'permission_callback' => '__return_true',
			'args'                => array(
				'lang'   => array( 'type' => 'string' ),
				'q'      => array( 'type' => 'string' ),
				'kind'   => array( 'type' => 'string' ),
				'offset' => array( 'type' => 'integer' ),
				'limit'  => array( 'type' => 'integer' ),
			),
		)
	);
}
add_action( 'rest_api_init', 'afoideli_search_register_route' );

/**
 * Answers the route: the count of every kind and the page of results asked for, each as its kind, name, line and
 * site path, with the colours the query names of it (`choices`, D-224). The cards' values stay on the server: the results page prints them itself.
 *
 * @param WP_REST_Request $request The request.
 * @return WP_REST_Response
 */
function afoideli_search_rest( $request ) {
	$lang   = 'en' === $request->get_param( 'lang' ) ? 'en' : 'el';
	$query  = afoideli_search_clean_query( $request->get_param( 'q' ) );
	$kind   = (string) $request->get_param( 'kind' );
	$kind   = isset( AFOIDELI_SEARCH_KINDS[ $kind ] ) ? $kind : '';
	$answer = afoideli_search_find( $lang, $query, array( $kind ), (int) $request->get_param( 'offset' ), (int) ( $request->get_param( 'limit' ) ?? 8 ) );
	$body   = array(
		'build'   => $answer['build'],
		'query'   => $answer['query'],
		'total'   => $answer['total'],
		'totals'  => $answer['totals'],
		'entries' => array_map(
			static function ( $entry ) {
				return array(
					'kind' => $entry['kind'],
					'name' => $entry['name'],
					'meta' => $entry['meta'],
					'href' => $entry['href'],
				) + ( isset( $entry['choices'] ) ? array(
					'choices' => array_map(
						static fn( $choice ) => array(
							'name' => $choice['name'],
							'href' => $choice['href'],
						),
						$entry['choices']
					),
				) : array() );
			},
			$answer['groups'][ $kind ] ?? array()
		),
	);
	$response = new WP_REST_Response( $body, $answer['ready'] ? 200 : 503 );
	// The same for every visitor: a host's cache or a CDN may keep it. A new build gives the pages a new `v`, which the
	// script sends, so a kept answer is never read for a newer catalogue.
	$response->header( 'Cache-Control', $answer['ready'] ? 'public, max-age=300, s-maxage=3600' : 'no-store' );
	$response->header( 'X-AFD-Build', (string) $answer['build'] );
	return $response;
}
