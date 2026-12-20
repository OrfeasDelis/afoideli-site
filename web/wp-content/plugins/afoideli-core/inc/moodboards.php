<?php
/**
 * The Moodboards index (docs/moodboards.md, D-140): two prepared tables that `wp afd import` writes from the records
 * table by the import rule of inc/moodboards/derive.php, and the bounded queries the board editor will read them with.
 *
 * - `{prefix}afd_moodboards` holds one row per collection shown under a brand and per language: its place in the
 *   index's order, its brand, its categories and looks, its words as the index compares them, its card.
 * - `{prefix}afd_moodboard_choices` holds the visual choices of each entry: the picture, its kind, the model or
 *   component, whether it is an exact configuration, and, kept on the server only, the source, product, component,
 *   finish and configuration ids (`internal`).
 * - Built beside the build in use, checked, published by one write of the option `afd_moodboards_state`, like the
 *   listing and search tables (inc/moodboards-build.php). Not a source: `wp afd moodboards build --force` makes them
 *   again from the records table.
 * - GET /wp-json/afd/v1/moodboards answers a page of entries (search by text, brand, category; a finish that matches
 *   is named, so that the editor selects it); GET /wp-json/afd/v1/moodboards/<collection> a page of one entry's
 *   choices, fetched when the visitor opens it; GET /wp-json/afd/v1/moodboards/choices?ids= which saved choices still
 *   exist. Public, read-only, bounded, the same for every visitor. No board is ever stored on the server.
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/moodboards/derive.php';
require_once __DIR__ . '/moodboards/selection.php';

/** The shape of the tables. Rises when they change; the next build installs them again. */
const AFOIDELI_MOODBOARDS_DB_VERSION = '1';

/** The most entries or choices one answer gives. */
const AFOIDELI_MOODBOARDS_MAX_LIMIT = 48;

/** The page an answer gives when none is asked (the budgets' batch). */
const AFOIDELI_MOODBOARDS_LIMIT = 24;

/** The most saved choices one lookup reads. */
const AFOIDELI_MOODBOARDS_MAX_IDS = 50;

/** The entries' table, with the site's prefix. */
function afoideli_moodboards_table(): string {
	global $wpdb;
	return $wpdb->prefix . 'afd_moodboards';
}

/** The choices' table, with the site's prefix. */
function afoideli_moodboards_choices_table(): string {
	global $wpdb;
	return $wpdb->prefix . 'afd_moodboard_choices';
}

/** Creates or updates the two tables. Safe to run again. */
function afoideli_install_moodboards_tables(): void {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$entries = afoideli_moodboards_table();
	$choices = afoideli_moodboards_choices_table();
	$charset = $wpdb->get_charset_collate();
	dbDelta(
		"CREATE TABLE {$entries} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			build int(10) unsigned NOT NULL,
			lang char(2) NOT NULL,
			pos int(10) unsigned NOT NULL,
			uid varchar(64) NOT NULL,
			brand varchar(64) NOT NULL,
			cats varchar(255) NOT NULL,
			looks text NOT NULL,
			sig char(64) NOT NULL,
			hay text NOT NULL,
			card text NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY seq (build,lang,pos),
			UNIQUE KEY entry (build,lang,uid),
			KEY brand (build,lang,brand)
		) {$charset};"
	);
	dbDelta(
		"CREATE TABLE {$choices} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			build int(10) unsigned NOT NULL,
			lang char(2) NOT NULL,
			uid varchar(64) NOT NULL,
			pos int(10) unsigned NOT NULL,
			choice varchar(191) NOT NULL,
			exact tinyint(1) unsigned NOT NULL,
			hay text NOT NULL,
			data text NOT NULL,
			internal text NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY seq (build,lang,uid,pos),
			KEY choice (build,lang,choice)
		) {$charset};"
	);
	update_option( 'afd_moodboards_db_version', AFOIDELI_MOODBOARDS_DB_VERSION, false );
}

/**
 * The published build: its number, its languages, its fingerprint, its counts and report, each entry's signature.
 *
 * @return array
 */
function afoideli_moodboards_state(): array {
	$state = get_option( 'afd_moodboards_state', array() );
	return is_array( $state ) ? $state : array();
}

/**
 * The build a request may read in a language, or 0.
 *
 * @param string $lang "el" or "en".
 */
function afoideli_moodboards_build( string $lang ): int {
	// The small option every request reads, loaded with the site's options: no query of its own.
	$state = get_option( 'afd_moodboards_live', array() );
	$state = is_array( $state ) ? $state : array();
	if ( (string) ( $state['db'] ?? '' ) !== AFOIDELI_MOODBOARDS_DB_VERSION || (int) ( $state['rule'] ?? 0 ) !== AFOIDELI_MOODBOARDS_RULE ) {
		return 0;
	}
	return in_array( $lang, (array) ( $state['langs'] ?? array() ), true ) ? (int) ( $state['build'] ?? 0 ) : 0;
}

/**
 * The filters' choices of a language, as the build stored them: the makers and the categories the index holds, each
 * with its count of entries. Bounded by the brands and the categories, never by the collections.
 *
 * @param string $lang "el" or "en".
 * @return array{brands: array[], categories: array[]}
 */
function afoideli_moodboards_facets( string $lang ): array {
	$live   = get_option( 'afd_moodboards_live', array() );
	$facets = afoideli_moodboards_build( $lang ) > 0 && is_array( $live ) ? ( $live['facets'][ $lang ] ?? array() ) : array();
	return array(
		'brands'     => array_values( (array) ( $facets['brands'] ?? array() ) ),
		'categories' => array_values( (array) ( $facets['categories'] ?? array() ) ),
	);
}

/**
 * The words of a query as the index compares them: folded, at most twelve, of the first hundred characters.
 *
 * @param mixed $typed What was typed.
 * @return string[]
 */
function afoideli_moodboards_words( $typed ): array {
	$typed = is_string( $typed ) ? mb_substr( trim( $typed ), 0, 100, 'UTF-8' ) : '';
	$words = preg_split( '/\s+/u', afoideli_moodboards_fold( $typed ), -1, PREG_SPLIT_NO_EMPTY );
	return array_slice( is_array( $words ) ? array_values( array_unique( $words ) ) : array(), 0, 12 );
}

/**
 * The SQL condition that a column holds every word, with its values. Byte comparison, as the search's.
 *
 * @param string   $column The column.
 * @param string[] $words  Folded words.
 * @return array{0: string, 1: array}
 */
function afoideli_moodboards_holds( string $column, array $words ): array {
	global $wpdb;
	$parts  = array();
	$values = array();
	foreach ( $words as $word ) {
		$parts[]  = "{$column} LIKE BINARY %s";
		$values[] = '%' . $wpdb->esc_like( $word ) . '%';
	}
	return array( array() === $parts ? '1=1' : '(' . implode( ' AND ', $parts ) . ')', $values );
}

/**
 * A page of the index: the entries that hold every word (in their own words or in one of their choices'), of a brand
 * and of a category when asked, in the index's order. An entry found by a choice names its first matching choice
 * (`match`; one whose own name holds the words first), so that the editor opens on that finish. Four queries at most, whatever the catalogue's size: the count,
 * the page's cards, the matching choices of those cards: two queries without words, three with them (the build is read
 * from an option the site loads with its others).
 *
 * @param string $lang "el" or "en".
 * @param array  $ask  q, brand, category, offset, limit.
 * @return array{ready: bool, build: int, total: int, entries: array[]}
 */
function afoideli_moodboards_find( string $lang, array $ask ): array {
	global $wpdb;
	$build = afoideli_moodboards_build( $lang );
	$out   = array(
		'ready'   => $build > 0,
		'build'   => $build,
		'total'   => 0,
		'entries' => array(),
	);
	if ( 0 === $build ) {
		return $out;
	}
	$entries  = afoideli_moodboards_table();
	$choices  = afoideli_moodboards_choices_table();
	$words    = afoideli_moodboards_words( $ask['q'] ?? '' );
	$brand    = is_string( $ask['brand'] ?? null ) ? sanitize_key( $ask['brand'] ) : '';
	$category = is_string( $ask['category'] ?? null ) ? sanitize_key( $ask['category'] ) : '';
	$offset   = max( 0, (int) ( $ask['offset'] ?? 0 ) );
	$limit    = min( AFOIDELI_MOODBOARDS_MAX_LIMIT, max( 1, (int) ( $ask['limit'] ?? AFOIDELI_MOODBOARDS_LIMIT ) ) );

	$where  = array( 'e.build = %d', 'e.lang = %s' );
	$values = array( $build, $lang );
	if ( '' !== $brand ) {
		$where[]  = 'e.brand = %s';
		$values[] = $brand;
	}
	if ( '' !== $category ) {
		$where[]  = 'e.cats LIKE %s';
		$values[] = '%,' . $wpdb->esc_like( $category ) . ',%';
	}
	$by_choice = array( '1=1', array() );
	if ( array() !== $words ) {
		$own       = afoideli_moodboards_holds( 'e.hay', $words );
		$by_choice = afoideli_moodboards_holds( 'c.hay', $words );
		$where[]   = "({$own[0]} OR EXISTS (SELECT 1 FROM {$choices} c WHERE c.build = e.build AND c.lang = e.lang AND c.uid = e.uid AND {$by_choice[0]}))";
		$values    = array_merge( $values, $own[1], $by_choice[1] );
	}
	$sql = implode( ' AND ', $where );
	// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table names are the site's own.
	$out['total'] = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$entries} e WHERE {$sql}", $values ) );
	if ( 0 === $out['total'] || $offset >= $out['total'] ) {
		return $out;
	}
	$rows  = (array) $wpdb->get_results( $wpdb->prepare( "SELECT e.uid, e.card FROM {$entries} e WHERE {$sql} ORDER BY e.pos LIMIT %d, %d", array_merge( $values, array( $offset, $limit ) ) ) );
	$found = array();
	if ( array() !== $words && array() !== $rows ) {
		$uids    = array_map( static fn( $row ) => (string) $row->uid, $rows );
		$holders = implode( ', ', array_fill( 0, count( $uids ), '%s' ) );
		$matches = (array) $wpdb->get_results(
			$wpdb->prepare(
				"SELECT c.uid, c.pos, c.data FROM {$choices} c WHERE c.build = %d AND c.lang = %s AND c.uid IN ({$holders}) AND {$by_choice[0]} ORDER BY c.uid, c.pos",
				array_merge( array( $build, $lang ), $uids, $by_choice[1] )
			)
		);
		// A choice whose own name holds the words wins over one found by its model or its collection's name.
		$named = array();
		foreach ( $matches as $match ) {
			$uid  = (string) $match->uid;
			$data = json_decode( (string) $match->data, true );
			if ( isset( $named[ $uid ] ) || ! is_array( $data ) ) {
				continue;
			}
			$label = afoideli_moodboards_fold( (string) ( $data['label'] ?? '' ) );
			if ( array() === array_filter( $words, static fn( $word ) => ! str_contains( $label, $word ) ) ) {
				$named[ $uid ] = true;
				$found[ $uid ] = $data;
			} elseif ( ! isset( $found[ $uid ] ) ) {
				$found[ $uid ] = $data;
			}
		}
	}
	// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	foreach ( $rows as $row ) {
		$card             = json_decode( (string) $row->card, true );
		$card['match']    = $found[ (string) $row->uid ] ?? null;
		$out['entries'][] = $card;
	}
	return $out;
}

/**
 * A page of one entry's choices, in their order: what the editor fetches when the visitor opens a collection.
 *
 * @param string $lang   "el" or "en".
 * @param string $uid    The collection's id.
 * @param int    $offset Where the page starts.
 * @param int    $limit  How many.
 * @return array{ready: bool, build: int, found: bool, total: int, choices: array[]}
 */
function afoideli_moodboards_choices( string $lang, string $uid, int $offset = 0, int $limit = AFOIDELI_MOODBOARDS_LIMIT ): array {
	global $wpdb;
	$build = afoideli_moodboards_build( $lang );
	$out   = array(
		'ready'   => $build > 0,
		'build'   => $build,
		'found'   => false,
		'total'   => 0,
		'choices' => array(),
	);
	if ( 0 === $build ) {
		return $out;
	}
	$offset = max( 0, $offset );
	$limit  = min( AFOIDELI_MOODBOARDS_MAX_LIMIT, max( 1, $limit ) );
	$table  = afoideli_moodboards_choices_table();
	$entry  = afoideli_moodboards_table();
	// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table names are the site's own.
	// One query: whether the entry exists, and how many choices it has.
	$row = $wpdb->get_row( $wpdb->prepare( "SELECT e.card, (SELECT COUNT(*) FROM {$table} c WHERE c.build = e.build AND c.lang = e.lang AND c.uid = e.uid) AS total FROM {$entry} e WHERE e.build = %d AND e.lang = %s AND e.uid = %s", $build, $lang, $uid ) );
	$out['found'] = null !== $row;
	if ( ! $out['found'] ) {
		return $out;
	}
	$out['total']   = (int) $row->total;
	$rows           = (array) $wpdb->get_col( $wpdb->prepare( "SELECT data FROM {$table} WHERE build = %d AND lang = %s AND uid = %s AND pos >= %d ORDER BY pos LIMIT %d", $build, $lang, $uid, $offset, $limit ) );
	$out['choices'] = array_map( static fn( $data ) => json_decode( (string) $data, true ), $rows );
	// The collection's photograph, labelled, beside its choices: the one picture a photo-only collection has.
	$card         = json_decode( (string) $row->card, true );
	$out['cover'] = is_array( $card ) ? afoideli_moodboards_cover_choice( $card ) : null;
	$out['entry'] = is_array( $card ) ? array_intersect_key( $card, array_flip( array( 'id', 'name', 'brand', 'brandName', 'href', 'photoOnly' ) ) ) : null;
	// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	return $out;
}

/**
 * An entry's photograph as a choice a board can place: always labelled as the collection's photograph, never a
 * finish and never an article (no product reference). Null when the entry has no photograph.
 *
 * @param array $card An entry's card.
 * @return array|null
 */
function afoideli_moodboards_cover_choice( array $card ): ?array {
	if ( ! is_array( $card['cover'] ?? null ) ) {
		return null;
	}
	$image = $card['cover'];
	unset( $image['type'], $image['labelled'] );
	return array(
		'id'        => 'cover',
		'label'     => (string) ( $card['name'] ?? '' ),
		'model'     => null,
		'component' => null,
		'image'     => $image,
		'type'      => 'collection-photo',
		'labelled'  => true,
		'exact'     => false,
		'ref'       => null,
	);
}

/**
 * Which saved choices still exist, by "<collection>|<choice>": a board flags the others as retired and never puts
 * another finish in their place.
 *
 * @param string   $lang "el" or "en".
 * @param string[] $keys At most AFOIDELI_MOODBOARDS_MAX_IDS keys; the rest are left out.
 * @return array{ready: bool, build: int, choices: array<string, array|null>}
 */
function afoideli_moodboards_lookup( string $lang, array $keys ): array {
	global $wpdb;
	$build = afoideli_moodboards_build( $lang );
	$out   = array(
		'ready'   => $build > 0,
		'build'   => $build,
		'choices' => array(),
	);
	$pairs = array();
	foreach ( array_slice( array_values( array_unique( $keys ) ), 0, AFOIDELI_MOODBOARDS_MAX_IDS ) as $key ) {
		$parts = explode( '|', (string) $key, 2 );
		if ( 2 === count( $parts ) && '' !== $parts[0] && '' !== $parts[1] ) {
			$pairs[]                         = $parts;
			$out['choices'][ (string) $key ] = null;
		}
	}
	if ( 0 === $build || array() === $pairs ) {
		return $out;
	}
	// A collection's photograph placed on a board: it stands while its entry does.
	$covers = array_values( array_unique( array_map( static fn( $pair ) => $pair[0], array_filter( $pairs, static fn( $pair ) => 'cover' === $pair[1] ) ) ) );
	if ( array() !== $covers ) {
		$entries = afoideli_moodboards_table();
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
		$rows = (array) $wpdb->get_results( $wpdb->prepare( "SELECT uid, card FROM {$entries} WHERE build = %d AND lang = %s AND uid IN (" . implode( ', ', array_fill( 0, count( $covers ), '%s' ) ) . ')', array_merge( array( $build, $lang ), $covers ) ) );
		foreach ( $rows as $row ) {
			$cover = afoideli_moodboards_cover_choice( (array) json_decode( (string) $row->card, true ) );
			if ( null !== $cover ) {
				$out['choices'][ $row->uid . '|cover' ] = $cover;
			}
		}
		$pairs = array_values( array_filter( $pairs, static fn( $pair ) => 'cover' !== $pair[1] ) );
		if ( array() === $pairs ) {
			return $out;
		}
	}
	$table   = afoideli_moodboards_choices_table();
	$holders = implode( ' OR ', array_fill( 0, count( $pairs ), '(uid = %s AND choice = %s)' ) );
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
	$rows = (array) $wpdb->get_results( $wpdb->prepare( "SELECT uid, choice, data FROM {$table} WHERE build = %d AND lang = %s AND ({$holders})", array_merge( array( $build, $lang ), array_merge( ...$pairs ) ) ) );
	foreach ( $rows as $row ) {
		$out['choices'][ $row->uid . '|' . $row->choice ] = json_decode( (string) $row->data, true );
	}
	// A product's finish placed from its page (D-160) that the index stores under another id (one sample of several
	// formats, or an article named by its code): resolved again from its record, never replaced by another finish.
	foreach ( $pairs as $pair ) {
		$key = $pair[0] . '|' . $pair[1];
		if ( null === $out['choices'][ $key ] && preg_match( '/^k:([a-z0-9-]+):([a-z0-9_-]+):(.+)$/', $pair[1], $k ) ) {
			$one = afoideli_moodboards_article( $lang, $pair[0], $k[3] );
			if ( null !== $one && $one['choice']['id'] === $pair[1] ) {
				$out['choices'][ $key ] = $one['choice'];
			}
			continue;
		}
		if ( null === $out['choices'][ $key ] && preg_match( '/^p:([a-z0-9-]+)(?::([a-z0-9-]+))?(?::(.+))?$/', $pair[1], $m ) ) {
			$one = afoideli_moodboards_resolve( $lang, $m[1], isset( $m[2] ) && '' !== $m[2] ? $m[2] : null, isset( $m[3] ) && '' !== $m[3] ? $m[3] : null );
			if ( null !== $one && $one['entry']['id'] === $pair[0] && $one['choice']['id'] === $pair[1] ) {
				$out['choices'][ $key ] = $one['choice'];
			}
		}
	}
	return $out;
}

/**
 * The response of a route: 503 before the first build, public and cacheable after it, with the build in a header so
 * that the editor can tell a newer catalogue.
 *
 * @param array $body   The answer.
 * @param bool  $ready  Whether a build exists.
 * @param int   $status The status when ready.
 */
function afoideli_moodboards_response( array $body, bool $ready, int $status = 200 ): WP_REST_Response {
	/**
	 * Filters an answer before it is sent: the theme gives each picture its address and its widths (D-121).
	 *
	 * @param array $body The answer.
	 */
	$body     = (array) apply_filters( 'afoideli_moodboards_answer', $body );
	$response = new WP_REST_Response( $body, $ready ? $status : 503 );
	$response->header( 'Cache-Control', ( $ready && 200 === $status ) ? 'public, max-age=300, s-maxage=3600' : 'no-store' );
	$response->header( 'X-AFD-Build', (string) ( $body['build'] ?? 0 ) );
	return $response;
}

/** The language a request asks for: English or Greek. */
function afoideli_moodboards_lang( $request ): string {
	return 'en' === $request->get_param( 'lang' ) ? 'en' : 'el';
}

/** Answers GET /moodboards. */
function afoideli_moodboards_rest_find( $request ): WP_REST_Response {
	$answer = afoideli_moodboards_find(
		afoideli_moodboards_lang( $request ),
		array(
			'q'        => (string) $request->get_param( 'q' ),
			'brand'    => (string) $request->get_param( 'brand' ),
			'category' => (string) $request->get_param( 'category' ),
			'offset'   => (int) $request->get_param( 'offset' ),
			'limit'    => (int) ( $request->get_param( 'limit' ) ?? AFOIDELI_MOODBOARDS_LIMIT ),
		)
	);
	return afoideli_moodboards_response( $answer, $answer['ready'] );
}

/** Answers GET /moodboards/choices. */
function afoideli_moodboards_rest_lookup( $request ): WP_REST_Response {
	$ids    = array_filter( array_map( 'trim', explode( ',', (string) $request->get_param( 'ids' ) ) ) );
	$answer = afoideli_moodboards_lookup( afoideli_moodboards_lang( $request ), $ids );
	return afoideli_moodboards_response( $answer, $answer['ready'] );
}

/** Answers GET /moodboards/selection: what a product page's selection places on a board (D-160), or a collection's preview (D-165, `preview=1`). */
function afoideli_moodboards_rest_selection( $request ): WP_REST_Response {
	if ( '1' === (string) $request->get_param( 'preview' ) ) {
		// A collection's preview on its maker's page (D-165): the entry's default choice.
		$answer = afoideli_moodboards_preview( afoideli_moodboards_lang( $request ), sanitize_key( (string) $request->get_param( 'collection' ) ) );
		return afoideli_moodboards_response( $answer, $answer['ready'], $answer['found'] ? 200 : 404 );
	}
	$answer = afoideli_moodboards_selection(
		afoideli_moodboards_lang( $request ),
		sanitize_key( (string) $request->get_param( 'product' ) ),
		sanitize_key( (string) $request->get_param( 'collection' ) ),
		mb_substr( (string) $request->get_param( 'sel' ), 0, 400, 'UTF-8' )
	);
	return afoideli_moodboards_response( $answer, $answer['ready'], $answer['found'] ? 200 : 404 );
}

/** Answers GET /moodboards/<collection>. */
function afoideli_moodboards_rest_choices( $request ): WP_REST_Response {
	$answer = afoideli_moodboards_choices( afoideli_moodboards_lang( $request ), (string) $request->get_param( 'collection' ), (int) $request->get_param( 'offset' ), (int) ( $request->get_param( 'limit' ) ?? AFOIDELI_MOODBOARDS_LIMIT ) );
	return afoideli_moodboards_response( $answer, $answer['ready'], $answer['found'] ? 200 : 404 );
}

/** The routes: /moodboards, /moodboards/choices, /moodboards/<collection>. */
function afoideli_moodboards_register_routes(): void {
	$page = array(
		'lang'   => array( 'type' => 'string' ),
		'offset' => array( 'type' => 'integer' ),
		'limit'  => array( 'type' => 'integer' ),
	);
	register_rest_route(
		'afd/v1',
		'/moodboards',
		array(
			'methods'             => 'GET',
			'callback'            => 'afoideli_moodboards_rest_find',
			'permission_callback' => '__return_true',
			'args'                => array_merge(
				$page,
				array(
					'q'        => array( 'type' => 'string' ),
					'brand'    => array( 'type' => 'string' ),
					'category' => array( 'type' => 'string' ),
				)
			),
		)
	);
	register_rest_route(
		'afd/v1',
		'/moodboards/choices',
		array(
			'methods'             => 'GET',
			'callback'            => 'afoideli_moodboards_rest_lookup',
			'permission_callback' => '__return_true',
			'args'                => array(
				'lang' => array( 'type' => 'string' ),
				'ids'  => array( 'type' => 'string' ),
			),
		)
	);
	register_rest_route(
		'afd/v1',
		'/moodboards/selection',
		array(
			'methods'             => 'GET',
			'callback'            => 'afoideli_moodboards_rest_selection',
			'permission_callback' => '__return_true',
			'args'                => array(
				'lang'       => array( 'type' => 'string' ),
				'product'    => array( 'type' => 'string' ),
				'collection' => array( 'type' => 'string' ),
				'sel'        => array( 'type' => 'string' ),
				'preview'    => array( 'type' => 'string' ),
			),
		)
	);
	register_rest_route(
		'afd/v1',
		'/moodboards/(?P<collection>[a-z0-9-]{1,64})',
		array(
			'methods'             => 'GET',
			'callback'            => 'afoideli_moodboards_rest_choices',
			'permission_callback' => '__return_true',
			'args'                => $page,
		)
	);
}
add_action( 'rest_api_init', 'afoideli_moodboards_register_routes' );
