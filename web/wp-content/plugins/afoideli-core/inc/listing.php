<?php
/**
 * The shared listing system (D-103): what a category, sub-category, brand or search page reads instead of whole records.
 *
 * A listing page family declares itself once, in inc/listing/families/<family>.php: which records it lists, what a card
 * prints, which values its filters read and how its lists are ordered. `wp afd import` then prepares, for each family
 * and language, small indexed tables: one row per card with its prepared, localized values and its search keys; the
 * ordered sequence of each page (the whole category and each sub-category); the filter values of each card, kept
 * together as the record documents them (one "row" per compatible combination); and each page's lists of choices.
 * A page asks for a bounded slice of a sequence and reads only those cards. No template reads a whole record for a
 * card, and nothing here grows with the catalogue but the tables.
 *
 * The tables belong to one "build". A build is written beside the one in use, checked, and published by one write of
 * the option `afd_listing_state`; a build that fails leaves the last good one in use. Nothing here is edited by hand
 * and nothing here is a source: content/ is, and the tables can be dropped and built again at any time
 * (`wp afd listing build --force`).
 *
 * This file is what a request needs: the tables' names, the registry of families, the state, the bounded queries, the
 * REST route the pages' scripts call, the cache keys and the purge. The builder is inc/listing-build.php, loaded for
 * WP-CLI only.
 */

defined( 'ABSPATH' ) || exit;

/** The shape of the listing tables. Rises when a table changes; the next build then installs the tables again. */
const AFOIDELI_LISTING_DB_VERSION = '1';

/** The revision of the engine's own rules (ordering of choices, keys). Part of every build's fingerprint. */
const AFOIDELI_LISTING_ENGINE = 2;

require_once __DIR__ . '/listing/values.php';
require_once __DIR__ . '/listing/groups.php';
require_once __DIR__ . '/kitchens.php';

/**
 * The listing tables' names, with the site's prefix.
 *
 * @return array{lists: string, items: string, scope: string, rows: string, choices: string}
 */
function afoideli_listing_tables(): array {
	global $wpdb;
	return array(
		'lists'   => $wpdb->prefix . 'afd_listing_lists',
		'items'   => $wpdb->prefix . 'afd_listing_items',
		'scope'   => $wpdb->prefix . 'afd_listing_scope',
		'rows'    => $wpdb->prefix . 'afd_listing_rows',
		'choices' => $wpdb->prefix . 'afd_listing_choices',
	);
}

/** Creates or updates the listing tables. Safe to run again: dbDelta changes only what differs. */
function afoideli_install_listing_tables(): void {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$t       = afoideli_listing_tables();
	$charset = $wpdb->get_charset_collate();
	// One page of a family in a language: the whole category (sub "") or one sub-category, with its totals.
	dbDelta(
		"CREATE TABLE {$t['lists']} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			build int(10) unsigned NOT NULL,
			family varchar(40) NOT NULL,
			lang char(2) NOT NULL,
			sub varchar(64) NOT NULL DEFAULT '',
			totals text NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY page (build,family,lang,sub)
		) {$charset};"
	);
	// One card: its prepared values in one language, and its search keys.
	dbDelta(
		"CREATE TABLE {$t['items']} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			build int(10) unsigned NOT NULL,
			family varchar(40) NOT NULL,
			lang char(2) NOT NULL,
			kind varchar(12) NOT NULL,
			uid varchar(64) NOT NULL,
			set_uid varchar(64) NOT NULL DEFAULT '',
			search text NOT NULL,
			card longtext NOT NULL,
			PRIMARY KEY  (id),
			KEY record (build,family,lang,kind,uid)
		) {$charset};"
	);
	// The ordered sequence of a page: which card stands where.
	dbDelta(
		"CREATE TABLE {$t['scope']} (
			list_id bigint(20) unsigned NOT NULL,
			kind varchar(12) NOT NULL,
			pos int(10) unsigned NOT NULL,
			item_id bigint(20) unsigned NOT NULL,
			PRIMARY KEY  (list_id,kind,pos),
			KEY item (item_id,list_id)
		) {$charset};"
	);
	// The filter values of a card, one row per compatible combination: every value of one row_no belongs together.
	dbDelta(
		"CREATE TABLE {$t['rows']} (
			item_id bigint(20) unsigned NOT NULL,
			row_no smallint(5) unsigned NOT NULL,
			facet tinyint(3) unsigned NOT NULL,
			choice bigint(20) unsigned NOT NULL,
			sample varchar(255) NOT NULL DEFAULT '',
			PRIMARY KEY  (item_id,row_no,facet,choice),
			KEY choice (choice,item_id,row_no)
		) {$charset};"
	);
	// The choices a page's filter lists offer, in their order.
	dbDelta(
		"CREATE TABLE {$t['choices']} (
			list_id bigint(20) unsigned NOT NULL,
			facet tinyint(3) unsigned NOT NULL,
			choice bigint(20) unsigned NOT NULL,
			ord int(10) unsigned NOT NULL,
			n int(10) unsigned NOT NULL DEFAULT 0,
			label varchar(191) NOT NULL,
			tkey varchar(191) NOT NULL DEFAULT '',
			sample varchar(255) NOT NULL DEFAULT '',
			PRIMARY KEY  (list_id,facet,choice),
			KEY ord (list_id,facet,ord)
		) {$charset};"
	);
	update_option( 'afd_listing_db_version', AFOIDELI_LISTING_DB_VERSION, false );
}

// ------------------------------------------------------------------------------------------------- the registry

/**
 * The listing families, by name: those of inc/listing/families/ and any a theme or plugin adds through the filter
 * `afoideli_listing_families`. A definition is described in inc/listing/families/README.md and checked by
 * afoideli_listing_definition_problems().
 *
 * @return array<string, array>
 */
function afoideli_listing_families(): array {
	static $families = null;
	if ( null !== $families ) {
		return $families;
	}
	$families = array();
	foreach ( (array) glob( __DIR__ . '/listing/families/*.php' ) as $file ) {
		$definition = require $file;
		if ( is_array( $definition ) && is_string( $definition['family'] ?? null ) ) {
			$families[ $definition['family'] ] = $definition;
		}
	}
	$families = (array) apply_filters( 'afoideli_listing_families', $families );
	ksort( $families );
	return $families;
}

/**
 * One family's definition, or null.
 *
 * @param string $family The family's name, as its lock's: "tile-category".
 */
function afoideli_listing_family( string $family ): ?array {
	$families = afoideli_listing_families();
	return isset( $families[ $family ] ) && is_array( $families[ $family ] ) ? $families[ $family ] : null;
}

/**
 * What is wrong with a family's definition, as sentences; empty when it can be built. A family with a problem is not
 * built and its pages are not served from the index: it is listed by `wp afd listing status` and fails `wp afd verify`.
 *
 * @param array $definition A definition.
 * @return string[]
 */
function afoideli_listing_definition_problems( array $definition ): array {
	$problems = array();
	$name     = is_string( $definition['family'] ?? null ) ? $definition['family'] : '';
	if ( ! preg_match( '/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $name ) || strlen( $name ) > 40 ) {
		$problems[] = 'family: a slug of at most 40 characters, the name of its lock';
	}
	if ( ! is_int( $definition['version'] ?? null ) || $definition['version'] < 1 ) {
		$problems[] = 'version: a whole number, raised with every change to what the mapping writes';
	}
	if ( ! in_array( $definition['page_type'] ?? null, array( 'category', 'brand', 'search', 'list', 'collection' ), true ) ) {
		$problems[] = 'page_type: category, brand, search, list or collection (config/budgets.json has a budget for each)';
	}
	$kinds = $definition['kinds'] ?? null;
	if ( ! is_array( $kinds ) || array() === $kinds ) {
		$problems[] = 'kinds: at least one kind of card, each from a record type';
	} else {
		foreach ( $kinds as $kind => $type ) {
			if ( ! is_string( $kind ) || ! preg_match( '/^[a-z]{1,12}$/', $kind ) || ! in_array( $type, array( 'collection', 'product', 'brand', 'showroom' ), true ) ) {
				$problems[] = 'kinds: "' . ( is_string( $kind ) ? $kind : '?' ) . '" must be a short name mapped to a record type';
			}
		}
	}
	$facets = $definition['facets'] ?? array();
	if ( ! is_array( $facets ) ) {
		$problems[] = 'facets: a map of filter group to its settings';
	} else {
		$numbers = array();
		foreach ( $facets as $facet => $settings ) {
			$number = is_array( $settings ) ? ( $settings['id'] ?? null ) : null;
			if ( ! is_string( $facet ) || ! preg_match( '/^[a-z]{1,20}$/', $facet ) || ! is_int( $number ) || $number < 1 || $number > 255 || isset( $numbers[ $number ] ) ) {
				$problems[] = 'facets: "' . ( is_string( $facet ) ? $facet : '?' ) . '" needs a name of letters and its own id from 1 to 255';
				continue;
			}
			$numbers[ $number ] = true;
			if ( ! in_array( $settings['order'] ?? 'text', array( 'text', 'count', 'given', 'group' ), true ) ) {
				$problems[] = 'facets: "' . $facet . '" order is text, count, given or group';
			}
			if ( isset( $settings['grouped'] ) && ! is_bool( $settings['grouped'] ) ) {
				$problems[] = 'facets: "' . $facet . '" grouped is true or false';
			}
			foreach ( array( 'el', 'en' ) as $lang ) {
				if ( ! is_string( $settings['label'][ $lang ] ?? null ) || '' === trim( $settings['label'][ $lang ] ) ) {
					$problems[] = 'facets: "' . $facet . '" has no label in ' . $lang;
				}
			}
		}
	}
	foreach ( array( 'project', 'rank' ) as $hook ) {
		if ( ! is_callable( $definition[ $hook ] ?? null ) ) {
			$problems[] = $hook . ': a function';
		}
	}
	foreach ( (array) ( $definition['through'] ?? array() ) as $kind => $through ) {
		if ( ! isset( $definition['kinds'][ $kind ], $definition['kinds'][ $through ] ) || $kind === $through ) {
			$problems[] = 'through: a kind of the family, matched through another of its kinds';
		}
	}
	foreach ( (array) ( $definition['facets'] ?? array() ) as $facet => $settings ) {
		if ( is_array( $settings ) && isset( $settings['values_from'] ) && ! is_callable( $settings['values_from'] ) ) {
			$problems[] = 'facets: "' . $facet . '" values_from must be a function';
		}
	}
	foreach ( array( 'prepare', 'term', 'review' ) as $hook ) {
		if ( isset( $definition[ $hook ] ) && ! is_callable( $definition[ $hook ] ) ) {
			$problems[] = $hook . ': a function when given';
		}
	}
	if ( ! is_array( $definition['reads'] ?? null ) || array() === $definition['reads'] ) {
		$problems[] = 'reads: the record fields the mapping reads, by record type (the lock checks them)';
	}
	foreach ( (array) ( $definition['through'] ?? array() ) as $kind => $via ) {
		if ( ! isset( $kinds[ $kind ], $kinds[ $via ] ) || $kind === $via ) {
			$problems[] = 'through: "' . ( is_string( $kind ) ? $kind : '?' ) . '" must name two different kinds of the family';
		}
	}
	foreach ( (array) ( $definition['reserved_subs'] ?? array() ) as $reserved ) {
		if ( ! is_string( $reserved ) ) {
			$problems[] = 'reserved_subs: names';
		}
	}
	return $problems;
}

/** The names a sub-category may not have: they are parts of a page's own addresses (…/products/, …/page/2/). */
const AFOIDELI_LISTING_RESERVED = array( 'page', 'products', 'collections' );

// ------------------------------------------------------------------------------------------------- the state

/**
 * The published builds: for each family its build number, the mapping's version, its languages, its fingerprint and
 * its counts. One option, written once per build: that write is the publication.
 *
 * @return array<string, array>
 */
function afoideli_listing_state(): array {
	$state = get_option( 'afd_listing_state', array() );
	return is_array( $state ) ? $state : array();
}

/**
 * The build of a family that a page may read in a language, or 0: it exists, it was built by this version of the
 * mapping and of the tables, and it holds the language.
 *
 * @param string $family A family.
 * @param string $lang   "el" or "en".
 */
function afoideli_listing_build( string $family, string $lang ): int {
	$definition = afoideli_listing_family( $family );
	$state      = afoideli_listing_state()[ $family ] ?? null;
	if ( null === $definition || ! is_array( $state ) || array() !== afoideli_listing_definition_problems( $definition ) ) {
		return 0;
	}
	if ( (int) ( $state['version'] ?? 0 ) !== (int) $definition['version'] || (string) ( $state['db'] ?? '' ) !== AFOIDELI_LISTING_DB_VERSION || (int) ( $state['engine'] ?? 0 ) !== AFOIDELI_LISTING_ENGINE ) {
		return 0;
	}
	return in_array( $lang, (array) ( $state['langs'] ?? array() ), true ) ? (int) ( $state['build'] ?? 0 ) : 0;
}

/**
 * The catalogue's version, for cache keys: it changes whenever any family's build does.
 */
function afoideli_listing_version(): string {
	$parts = array();
	foreach ( afoideli_listing_state() as $family => $state ) {
		$parts[] = $family . ':' . (int) ( $state['build'] ?? 0 );
	}
	return substr( md5( implode( '|', $parts ) ), 0, 10 );
}

// ------------------------------------------------------------------------------------------------- the budgets

/**
 * The performance budgets and page sizes: config/budgets.json, one versioned file with a default per page type and
 * any family's reviewed exception (docs/rules/performance.md says how one is changed).
 *
 * @return array
 */
function afoideli_listing_budgets(): array {
	static $budgets = null;
	if ( null === $budgets ) {
		$file    = AFOIDELI_CORE_DIR . '/config/budgets.json';
		$decoded = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$budgets = is_array( $decoded ) ? $decoded : array();
	}
	return $budgets;
}

/**
 * One budget of a family: its exception when it has one, else its page type's default, else the fallback given.
 *
 * @param string $family   A family.
 * @param string $key      E.g. "batch".
 * @param int    $fallback The value when the file names none.
 */
function afoideli_listing_budget( string $family, string $key, int $fallback ): int {
	$budgets    = afoideli_listing_budgets();
	$definition = afoideli_listing_family( $family );
	$type       = is_array( $definition ) ? (string) ( $definition['page_type'] ?? '' ) : '';
	$own        = $budgets['families'][ $family ]['budgets'][ $key ] ?? null;
	$default    = $budgets['page_types'][ $type ][ $key ] ?? null;
	$value      = is_int( $own ) ? $own : ( is_int( $default ) ? $default : $fallback );
	return max( 1, $value );
}

// ------------------------------------------------------------------------------------------------- reading a page

/**
 * A page of a family: its list row with its totals, or null when the family has no build, or the page holds nothing
 * and is not listed (a sub-category with no card).
 *
 * @param string $family A family.
 * @param string $lang   "el" or "en".
 * @param string $sub    A sub-category's id, or "" for the whole category.
 * @return array{id: int, build: int, sub: string, totals: array<string, int>, offered: array<string, int>}|null
 */
function afoideli_listing_list( string $family, string $lang, string $sub = '' ): ?array {
	static $found = array();
	$build = afoideli_listing_build( $family, $lang );
	if ( 0 === $build ) {
		return null;
	}
	$key = "{$family}:{$lang}:{$build}:{$sub}";
	if ( array_key_exists( $key, $found ) ) {
		return $found[ $key ];
	}
	$cached = afoideli_listing_cache_get( 'list:' . $key );
	if ( is_array( $cached ) ) {
		$found[ $key ] = array() === $cached ? null : $cached;
		return $found[ $key ];
	}
	global $wpdb;
	$t = afoideli_listing_tables();
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
	$row = $wpdb->get_row( $wpdb->prepare( "SELECT id, totals FROM {$t['lists']} WHERE build = %d AND family = %s AND lang = %s AND sub = %s", $build, $family, $lang, $sub ) );
	if ( ! $row ) {
		$found[ $key ] = null;
		afoideli_listing_cache_set( 'list:' . $key, array() );
		return null;
	}
	$totals        = json_decode( (string) $row->totals, true );
	$found[ $key ] = array(
		'id'      => (int) $row->id,
		'build'   => $build,
		'sub'     => $sub,
		'totals'  => array_map( 'intval', is_array( $totals['kinds'] ?? null ) ? $totals['kinds'] : array() ),
		'offered' => array_map( 'intval', is_array( $totals['facets'] ?? null ) ? $totals['facets'] : array() ),
	);
	afoideli_listing_cache_set( 'list:' . $key, $found[ $key ] );
	return $found[ $key ];
}

/**
 * The sub-categories of a family that hold a card of a kind in a language, each with its totals.
 *
 * @param string $family A family.
 * @param string $lang   "el" or "en".
 * @return array<string, array<string, int>> Sub-category id → totals by kind.
 */
function afoideli_listing_subs( string $family, string $lang ): array {
	static $found = array();
	$build = afoideli_listing_build( $family, $lang );
	if ( 0 === $build ) {
		return array();
	}
	$key = "{$family}:{$lang}:{$build}";
	if ( isset( $found[ $key ] ) ) {
		return $found[ $key ];
	}
	$cached = afoideli_listing_cache_get( 'subs:' . $key );
	if ( is_array( $cached ) ) {
		$found[ $key ] = $cached;
		return $cached;
	}
	global $wpdb;
	$t = afoideli_listing_tables();
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT sub, totals FROM {$t['lists']} WHERE build = %d AND family = %s AND lang = %s AND sub <> ''", $build, $family, $lang ) );
	$subs = array();
	foreach ( (array) $rows as $row ) {
		$totals             = json_decode( (string) $row->totals, true );
		$subs[ $row->sub ] = array_map( 'intval', is_array( $totals['kinds'] ?? null ) ? $totals['kinds'] : array() );
	}
	$found[ $key ] = $subs;
	afoideli_listing_cache_set( 'subs:' . $key, $subs );
	return $subs;
}

/**
 * The filters of a request, made safe and canonical: only the family's groups that the page offers, whole numbers,
 * each group sorted, at most 40 choices in a group.
 *
 * @param array $definition The family's definition.
 * @param array $list       afoideli_listing_list().
 * @param mixed $filters    Group → choices, each a list or a comma-separated text.
 * @return array<string, int[]> Group → choice ids, groups in the definition's order, empty groups left out.
 */
function afoideli_listing_filters( array $definition, array $list, $filters ): array {
	$clean = array();
	foreach ( (array) ( $definition['facets'] ?? array() ) as $facet => $settings ) {
		$given = is_array( $filters ) ? ( $filters[ $facet ] ?? null ) : null;
		if ( null === $given || '' === $given || empty( $list['offered'][ $facet ] ) ) {
			continue;
		}
		$ids = array();
		foreach ( is_array( $given ) ? $given : explode( ',', (string) $given ) as $value ) {
			if ( is_scalar( $value ) && preg_match( '/^[0-9]{1,16}$/', (string) $value ) && (int) $value > 0 ) {
				$ids[ (int) $value ] = true;
			}
		}
		if ( array() !== $ids ) {
			$ids = array_slice( array_keys( $ids ), 0, 40 );
			sort( $ids, SORT_NUMERIC );
			$clean[ $facet ] = $ids;
		}
	}
	return $clean;
}

/**
 * The search key of what a visitor typed, by the family's own rule (the same rule its cards' keys were written with).
 *
 * @param array  $definition The family's definition.
 * @param string $typed      The text.
 */
function afoideli_listing_term( array $definition, string $typed ): string {
	$typed = mb_substr( trim( $typed ), 0, 80, 'UTF-8' );
	if ( '' === $typed ) {
		return '';
	}
	return isset( $definition['term'] ) ? (string) call_user_func( $definition['term'], $typed ) : afoideli_listing_plain_key( $typed );
}

/**
 * The FROM and WHERE of every query of a page: its sequence, the cards that hold a compatible row for every chosen
 * group, and the name typed. Within a group any chosen value will do; across groups one row of the card must hold
 * them all (the record documents that combination). $skip leaves one group out and $want names the group whose values
 * are being listed: both read the same rows, so a list of choices is what the other groups leave possible.
 *
 * @param array       $definition The family's definition.
 * @param array       $list       afoideli_listing_list().
 * @param array       $filters    afoideli_listing_filters().
 * @param string      $term       afoideli_listing_term().
 * @param string|null $want       A group to read values of (alias `w`), or null.
 * @return array{0: string, 1: array} The SQL from FROM on, without ORDER or LIMIT, and its values.
 */
function afoideli_listing_from( array $definition, array $list, array $filters, string $term, ?string $want = null ): array {
	global $wpdb;
	$t      = afoideli_listing_tables();
	$sql    = "FROM {$t['scope']} s";
	$values = array();
	$anchor = null;
	if ( null !== $want ) {
		$sql     .= " JOIN {$t['rows']} w ON w.item_id = s.item_id AND w.facet = %d";
		$values[] = (int) $definition['facets'][ $want ]['id'];
		$anchor   = 'w';
		unset( $filters[ $want ] );
	}
	$at = 0;
	foreach ( $filters as $facet => $ids ) {
		$alias = 'f' . $at++;
		$in    = implode( ',', array_map( 'intval', $ids ) );
		$sql  .= " JOIN {$t['rows']} {$alias} ON {$alias}.item_id = s.item_id AND {$alias}.facet = %d AND {$alias}.choice IN ({$in})";
		if ( null !== $anchor ) {
			$sql .= " AND {$alias}.row_no = {$anchor}.row_no";
		}
		$values[] = (int) $definition['facets'][ $facet ]['id'];
		$anchor   = $anchor ?? $alias;
	}
	if ( '' !== $term ) {
		// A family whose keys are exact (`exact_search`) compares bytes: the table's collation would hold «σ» and «ς», or
		// «ss» and «ß», for one letter, which the family's own rule tells apart.
		$like     = empty( $definition['exact_search'] ) ? 'LIKE' : 'LIKE BINARY';
		$sql     .= " JOIN {$t['items']} i ON i.id = s.item_id AND i.search {$like} %s";
		$values[] = '%' . $wpdb->esc_like( $term ) . '%';
	}
	$sql     .= ' WHERE s.list_id = %d';
	$values[] = (int) $list['id'];
	return array( $sql, $values );
}

/**
 * How many cards of each kind a page holds for a selection.
 *
 * @param array  $definition The family's definition.
 * @param array  $list       afoideli_listing_list().
 * @param array  $filters    afoideli_listing_filters().
 * @param string $term       afoideli_listing_term().
 * @return array<string, int> Kind → count, every kind of the family present.
 */
function afoideli_listing_totals( array $definition, array $list, array $filters, string $term ): array {
	$totals = array();
	foreach ( array_keys( $definition['kinds'] ) as $kind ) {
		$totals[ $kind ] = 0;
	}
	if ( array() === $filters && '' === $term ) {
		return array_merge( $totals, array_intersect_key( $list['totals'], $totals ) );
	}
	global $wpdb;
	list( $from, $values ) = afoideli_listing_from( $definition, $list, $filters, $term );
	// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- built above with placeholders only.
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT s.kind, COUNT(DISTINCT s.item_id) AS n {$from} GROUP BY s.kind", $values ) );
	foreach ( (array) $rows as $row ) {
		if ( isset( $totals[ $row->kind ] ) ) {
			$totals[ $row->kind ] = (int) $row->n;
		}
	}
	// A kind matched through another (`through`) counts the cards of its kind that a matching card names as its set.
	foreach ( (array) ( $definition['through'] ?? array() ) as $kind => $via ) {
		if ( isset( $totals[ $kind ] ) ) {
			list( $where, $values ) = afoideli_listing_through_where( $definition, $list, (string) $kind, (string) $via, $filters, $term );
			// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- built with placeholders only.
			$totals[ $kind ] = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) {$where}", $values ) );
		}
	}
	return $totals;
}

/**
 * The FROM and WHERE of the cards of a kind that is matched through another (the definition's `through`, kind → the
 * kind it is matched through): with a selection, a card of the kind stands when a card of the other kind on the same
 * page matches the selection and names it as its set (the `set` its mapping gave both). Its rows are not read: a
 * collection shows while one of its products matches.
 *
 * @param array  $definition The family's definition.
 * @param array  $list       afoideli_listing_list().
 * @param string $kind       The kind matched through another (alias `c`).
 * @param string $via        The kind it is matched through.
 * @param array  $filters    afoideli_listing_filters().
 * @param string $term       afoideli_listing_term().
 * @return array{0: string, 1: array} The SQL from FROM on, without ORDER or LIMIT, and its values.
 */
function afoideli_listing_through_where( array $definition, array $list, string $kind, string $via, array $filters, string $term ): array {
	$t                     = afoideli_listing_tables();
	list( $from, $values ) = afoideli_listing_from( $definition, $list, $filters, $term );
	$sql                   = "FROM {$t['scope']} c JOIN {$t['items']} ci ON ci.id = c.item_id WHERE c.list_id = %d AND c.kind = %s AND ci.set_uid <> '' AND ci.set_uid IN (SELECT ti.set_uid FROM {$t['items']} ti JOIN (SELECT DISTINCT s.item_id {$from} AND s.kind = %s) m ON m.item_id = ti.id)";
	return array( $sql, array_merge( array( (int) $list['id'], $kind ), $values, array( $via ) ) );
}

/**
 * How many matching cards of the kind a `through` kind is matched through name each of some sets: the count a
 * collection card shows of its products that match a selection.
 *
 * @param array    $definition The family's definition.
 * @param array    $list       afoideli_listing_list().
 * @param string   $via        The kind matched.
 * @param string[] $sets       Set ids.
 * @param array    $filters    afoideli_listing_filters().
 * @param string   $term       afoideli_listing_term().
 * @return array<string, int> Set → count; a set with none is left out.
 */
function afoideli_listing_through_counts( array $definition, array $list, string $via, array $sets, array $filters, string $term ): array {
	global $wpdb;
	$sets = array_values( array_filter( array_map( 'strval', $sets ), 'strlen' ) );
	if ( array() === $sets ) {
		return array();
	}
	$t                     = afoideli_listing_tables();
	list( $from, $values ) = afoideli_listing_from( $definition, $list, $filters, $term );
	$marks                 = implode( ',', array_fill( 0, count( $sets ), '%s' ) );
	$values                = array_merge( $values, array( $via ), $sets );
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- placeholders only.
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT ti.set_uid AS set_uid, COUNT(*) AS n FROM {$t['items']} ti JOIN (SELECT DISTINCT s.item_id {$from} AND s.kind = %s) m ON m.item_id = ti.id WHERE ti.set_uid IN ({$marks}) GROUP BY ti.set_uid", $values ) );
	$out  = array();
	foreach ( (array) $rows as $row ) {
		$out[ (string) $row->set_uid ] = (int) $row->n;
	}
	return $out;
}

/**
 * The values of one group that some cards hold among some choices, each card's in the order of its rows: for a card
 * that shows which of its values a selection chose (the swatches of the chosen finishes). Bounded by the cards and the
 * choices given.
 *
 * @param array  $definition The family's definition.
 * @param int[]  $ids        Item ids.
 * @param string $facet      The group.
 * @param int[]  $choices    Choice ids.
 * @return array<int, array<int, array{0: int, 1: string}>> Item id → [ choice, sample ] in row order, each choice once.
 */
function afoideli_listing_card_rows( array $definition, array $ids, string $facet, array $choices ): array {
	global $wpdb;
	$ids     = array_values( array_filter( array_map( 'intval', $ids ) ) );
	$choices = array_values( array_filter( array_map( 'intval', $choices ) ) );
	if ( array() === $ids || array() === $choices || ! isset( $definition['facets'][ $facet ] ) ) {
		return array();
	}
	$t = afoideli_listing_tables();
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared -- whole numbers only.
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT item_id, row_no, choice, sample FROM {$t['rows']} WHERE item_id IN (" . implode( ',', $ids ) . ') AND facet = %d AND choice IN (' . implode( ',', $choices ) . ') ORDER BY item_id, row_no', (int) $definition['facets'][ $facet ]['id'] ) );
	$out  = array();
	foreach ( (array) $rows as $row ) {
		$id = (int) $row->item_id;
		if ( ! isset( $out[ $id ][ (int) $row->choice ] ) ) {
			$out[ $id ][ (int) $row->choice ] = array( (int) $row->choice, (string) $row->sample );
		}
	}
	return array_map( 'array_values', $out );
}

/**
 * For some sets, the values of one group among some choices that the matching cards of a `through` kind's other kind
 * hold, in the page's order of those cards and each card's row order, each choice once and at most $per of them: what a
 * collection card shows of its matching products' chosen finishes.
 *
 * @param array    $definition The family's definition.
 * @param array    $list       afoideli_listing_list().
 * @param string   $via        The kind matched.
 * @param string[] $sets       Set ids.
 * @param string   $facet      The group.
 * @param int[]    $choices    Choice ids.
 * @param array    $filters    afoideli_listing_filters().
 * @param string   $term       afoideli_listing_term().
 * @param int      $per        The most to keep for a set.
 * @return array<string, array<int, array{0: int, 1: string}>> Set → [ choice, sample ].
 */
function afoideli_listing_through_rows( array $definition, array $list, string $via, array $sets, string $facet, array $choices, array $filters, string $term, int $per ): array {
	global $wpdb;
	$sets    = array_values( array_filter( array_map( 'strval', $sets ), 'strlen' ) );
	$choices = array_values( array_filter( array_map( 'intval', $choices ) ) );
	if ( array() === $sets || array() === $choices || ! isset( $definition['facets'][ $facet ] ) ) {
		return array();
	}
	$t                     = afoideli_listing_tables();
	list( $from, $values ) = afoideli_listing_from( $definition, $list, $filters, $term );
	$marks                 = implode( ',', array_fill( 0, count( $sets ), '%s' ) );
	$values                = array_merge( $values, array( $via, (int) $definition['facets'][ $facet ]['id'] ), $sets );
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- placeholders and whole numbers only.
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT ti.set_uid AS set_uid, r.choice AS choice, r.sample AS sample FROM (SELECT s.item_id, MIN(s.pos) AS pos {$from} AND s.kind = %s GROUP BY s.item_id) m JOIN {$t['items']} ti ON ti.id = m.item_id JOIN {$t['rows']} r ON r.item_id = m.item_id AND r.facet = %d AND r.choice IN (" . implode( ',', $choices ) . ") WHERE ti.set_uid IN ({$marks}) ORDER BY m.pos, r.row_no", $values ) );
	$out  = array();
	foreach ( (array) $rows as $row ) {
		$set = (string) $row->set_uid;
		if ( ! isset( $out[ $set ][ (int) $row->choice ] ) && count( $out[ $set ] ?? array() ) < $per ) {
			$out[ $set ][ (int) $row->choice ] = array( (int) $row->choice, (string) $row->sample );
		}
	}
	return array_map( 'array_values', $out );
}

/**
 * A bounded slice of a page's sequence for a selection: the cards from $offset on, at most $limit, in the page's order.
 * The ids are chosen first, by the index; only those cards are then read.
 *
 * @param array  $definition The family's definition.
 * @param array  $list       afoideli_listing_list().
 * @param string $kind       A kind of the family.
 * @param int    $offset     How many matching cards to pass over.
 * @param int    $limit      How many to return.
 * @param array  $filters    afoideli_listing_filters().
 * @param string $term       afoideli_listing_term().
 * @return array<int, array> The cards, each its prepared values with `_id`, `_kind` and `_pos`.
 */
function afoideli_listing_slice( array $definition, array $list, string $kind, int $offset, int $limit, array $filters = array(), string $term = '' ): array {
	global $wpdb;
	if ( ! isset( $definition['kinds'][ $kind ] ) ) {
		return array();
	}
	$t      = afoideli_listing_tables();
	$offset = max( 0, $offset );
	$limit  = max( 1, min( 96, $limit ) );
	$via    = (string) ( $definition['through'][ $kind ] ?? '' );
	if ( array() === $filters && '' === $term ) {
		// The plain sequence: a range of the primary key.
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
		$ids = $wpdb->get_col( $wpdb->prepare( "SELECT item_id FROM {$t['scope']} WHERE list_id = %d AND kind = %s AND pos >= %d ORDER BY pos LIMIT %d", $list['id'], $kind, $offset, $limit ) );
	} elseif ( '' !== $via ) {
		// A kind matched through another: its cards whose set a matching card names, in the page's order, each with how
		// many matching cards name it (`_n`).
		list( $where, $values ) = afoideli_listing_through_where( $definition, $list, $kind, $via, $filters, $term );
		$values[]               = $limit;
		$values[]               = $offset;
		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- built with placeholders only.
		$ids   = $wpdb->get_col( $wpdb->prepare( "SELECT c.item_id {$where} ORDER BY c.pos LIMIT %d OFFSET %d", $values ) );
		$cards = afoideli_listing_cards( array_map( 'intval', (array) $ids ), $kind );
		$sets  = array();
		foreach ( $cards as $card ) {
			$sets[] = (string) ( $card['_set'] ?? '' );
		}
		$counts = afoideli_listing_through_counts( $definition, $list, $via, $sets, $filters, $term );
		foreach ( $cards as $at => $card ) {
			$cards[ $at ]['_n'] = (int) ( $counts[ (string) ( $card['_set'] ?? '' ) ] ?? 0 );
		}
		return $cards;
	} else {
		list( $from, $values ) = afoideli_listing_from( $definition, $list, $filters, $term );
		$values[]              = $kind;
		$values[]              = $limit;
		$values[]              = $offset;
		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- built above with placeholders only.
		$ids = $wpdb->get_col( $wpdb->prepare( "SELECT s.item_id {$from} AND s.kind = %s GROUP BY s.pos, s.item_id ORDER BY s.pos LIMIT %d OFFSET %d", $values ) );
	}
	return afoideli_listing_cards( array_map( 'intval', (array) $ids ), $kind );
}

/**
 * The cards of some items, in the order given: one query, however many.
 *
 * @param int[]  $ids  Item ids.
 * @param string $kind Their kind.
 * @return array<int, array>
 */
function afoideli_listing_cards( array $ids, string $kind ): array {
	global $wpdb;
	if ( array() === $ids ) {
		return array();
	}
	$t  = afoideli_listing_tables();
	$in = implode( ',', array_map( 'intval', $ids ) );
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared -- whole numbers only.
	$rows  = $wpdb->get_results( "SELECT id, set_uid, card FROM {$t['items']} WHERE id IN ({$in})" );
	$cards = array();
	foreach ( (array) $rows as $row ) {
		$card = json_decode( (string) $row->card, true );
		if ( is_array( $card ) ) {
			$card['_id']               = (int) $row->id;
			$card['_kind']             = $kind;
			$card['_set']              = (string) $row->set_uid;
			$cards[ (int) $row->id ] = $card;
		}
	}
	$ordered = array();
	foreach ( $ids as $id ) {
		if ( isset( $cards[ $id ] ) ) {
			$ordered[] = $cards[ $id ];
		}
	}
	return $ordered;
}

/**
 * One card of a family's build in a language, by its record's id: its prepared values with `_id`, `_kind` and `_set`,
 * or null. One read of the index.
 *
 * @param string $family A family.
 * @param array  $list   afoideli_listing_list() of a page of it.
 * @param string $lang   "el" or "en".
 * @param string $kind   A kind of the family.
 * @param string $uid    The record's id.
 * @return array|null
 */
function afoideli_listing_card( string $family, array $list, string $lang, string $kind, string $uid ): ?array {
	global $wpdb;
	$t = afoideli_listing_tables();
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
	$id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$t['items']} WHERE build = %d AND family = %s AND lang = %s AND kind = %s AND uid = %s", (int) $list['build'], $family, $lang, $kind, $uid ) );
	if ( $id < 1 ) {
		return null;
	}
	return afoideli_listing_cards( array( $id ), $kind )[0] ?? null;
}

/**
 * Several cards of a family's build in a language by their records' ids, in the order of the ids; those it does not hold
 * are left out. Two reads, however many are asked (D-230: the saved list's kitchens).
 *
 * @param string   $family A family.
 * @param array    $list   afoideli_listing_list() of a page of it.
 * @param string   $lang   "el" or "en".
 * @param string   $kind   A kind of the family.
 * @param string[] $uids   The records' ids, at most 96.
 * @return array<int, array>
 */
function afoideli_listing_cards_by_uid( string $family, array $list, string $lang, string $kind, array $uids ): array {
	global $wpdb;
	$uids = array_slice( array_values( array_unique( array_map( 'strval', $uids ) ) ), 0, 96 );
	if ( array() === $uids ) {
		return array();
	}
	$t     = afoideli_listing_tables();
	$marks = implode( ',', array_fill( 0, count( $uids ), '%s' ) );
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders -- the table name is the site's own; the rest are placeholders.
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT id, uid FROM {$t['items']} WHERE build = %d AND family = %s AND lang = %s AND kind = %s AND uid IN ({$marks})", array_merge( array( (int) $list['build'], $family, $lang, $kind ), $uids ) ) );
	$ids  = array();
	foreach ( (array) $rows as $row ) {
		$ids[ (string) $row->uid ] = (int) $row->id;
	}
	return afoideli_listing_cards( array_values( array_filter( array_map( static fn( $uid ) => $ids[ $uid ] ?? 0, $uids ) ) ), $kind );
}

/**
 * The choices of one group of a page for a selection: the values the other groups leave possible, in the list's order,
 * a bounded page of them, with the chosen ones of the group kept in whatever the rest allows. Each has its id, its
 * words, how many cards of each kind hold it under the selection, and its sample when every card that holds it agrees
 * on one.
 *
 * @param array  $definition The family's definition.
 * @param array  $list       afoideli_listing_list().
 * @param string $facet      The group.
 * @param array  $filters    afoideli_listing_filters().
 * @param string $term       afoideli_listing_term().
 * @param string $find       What the visitor typed in the group's own search box.
 * @param int    $offset     How many to pass over.
 * @param int    $limit      How many to return.
 * @return array{choices: array<int, array>, total: int}
 */
function afoideli_listing_choices( array $definition, array $list, string $facet, array $filters = array(), string $term = '', string $find = '', int $offset = 0, int $limit = 200 ): array {
	global $wpdb;
	if ( ! isset( $definition['facets'][ $facet ] ) || empty( $list['offered'][ $facet ] ) ) {
		return array(
			'choices' => array(),
			'total'   => 0,
		);
	}
	$t      = afoideli_listing_tables();
	$number = (int) $definition['facets'][ $facet ]['id'];
	$chosen = array_map( 'intval', $filters[ $facet ] ?? array() );
	$others = $filters;
	unset( $others[ $facet ] );
	$find   = afoideli_listing_term( $definition, mb_substr( $find, 0, 60, 'UTF-8' ) );
	$limit  = max( 1, min( 500, $limit ) );
	$offset = max( 0, $offset );
	$counts = ! empty( $definition['facets'][ $facet ]['counts'] );

	if ( array() === $others && '' === $term ) {
		// Nothing narrows the group: its list as built.
		$where  = 'list_id = %d AND facet = %d';
		$values = array( (int) $list['id'], $number );
		if ( '' !== $find ) {
			$keep     = array() !== $chosen ? ' OR choice IN (' . implode( ',', $chosen ) . ')' : '';
			$where   .= " AND (tkey LIKE %s{$keep})";
			$values[] = '%' . $wpdb->esc_like( $find ) . '%';
		}
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- placeholders and whole numbers only.
		$total    = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$t['choices']} WHERE {$where}", $values ) );
		$values[] = $limit;
		$values[] = $offset;
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- placeholders and whole numbers only.
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT choice, label, sample, n FROM {$t['choices']} WHERE {$where} ORDER BY ord LIMIT %d OFFSET %d", $values ) );
		$out  = array();
		foreach ( (array) $rows as $row ) {
			list( $group, $text ) = afoideli_listing_label( (string) $row->label );
			$out[]                = array(
				'id'     => (int) $row->choice,
				'text'   => $text,
				'group'  => $group,
				'sample' => (string) $row->sample,
				'n'      => $counts ? (int) $row->n : null,
			);
		}
		return array(
			'choices' => $out,
			'total'   => $total,
		);
	}

	list( $from, $values ) = afoideli_listing_from( $definition, $list, $filters, $term, $facet );
	// A group in `first` mode shows a choice with the sample of the first card in the page's order that holds it.
	$first = ! empty( $definition['facets'][ $facet ]['first'] );
	$pick  = $first ? "SUBSTRING_INDEX(GROUP_CONCAT(w.sample ORDER BY s.pos, w.row_no SEPARATOR '\n'), '\n', 1)" : 'MIN(w.sample)';
	// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- built with placeholders only.
	$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT w.choice AS choice, COUNT(DISTINCT w.sample) AS samples, {$pick} AS sample, COUNT(DISTINCT s.item_id) AS n {$from} GROUP BY w.choice", $values ) );
	$avail = array();
	foreach ( (array) $rows as $row ) {
		$avail[ (int) $row->choice ] = array(
			'sample' => 1 === (int) $row->samples || $first ? (string) $row->sample : '',
			'n'      => (int) $row->n,
		);
	}
	foreach ( $chosen as $id ) {
		$avail[ $id ] = $avail[ $id ] ?? array(
			'sample' => '',
			'n'      => 0,
		);
	}
	if ( array() === $avail ) {
		return array(
			'choices' => array(),
			'total'   => 0,
		);
	}
	// Their words and order come from the page's list; a long list is read in pieces, by id.
	$out = array();
	foreach ( array_chunk( array_keys( $avail ), 1000 ) as $chunk ) {
		$in     = implode( ',', array_map( 'intval', $chunk ) );
		$where  = "list_id = %d AND facet = %d AND choice IN ({$in})";
		$values = array( (int) $list['id'], $number );
		if ( '' !== $find ) {
			$keep     = array() !== $chosen ? ' OR choice IN (' . implode( ',', $chosen ) . ')' : '';
			$where   .= " AND (tkey LIKE %s{$keep})";
			$values[] = '%' . $wpdb->esc_like( $find ) . '%';
		}
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- placeholders and whole numbers only.
		foreach ( (array) $wpdb->get_results( $wpdb->prepare( "SELECT choice, label, ord, sample FROM {$t['choices']} WHERE {$where}", $values ) ) as $row ) {
			$id                   = (int) $row->choice;
			list( $group, $text ) = afoideli_listing_label( (string) $row->label );
			// In `first` mode a choice no matching card holds keeps the page's own sample.
			$sample                 = $first && '' === $avail[ $id ]['sample'] ? (string) $row->sample : $avail[ $id ]['sample'];
			$out[ (int) $row->ord ] = array(
				'id'     => $id,
				'text'   => $text,
				'group'  => $group,
				'sample' => $sample,
				'n'      => $counts ? $avail[ $id ]['n'] : null,
			);
		}
	}
	ksort( $out, SORT_NUMERIC );
	return array(
		'choices' => array_slice( array_values( $out ), $offset, $limit ),
		'total'   => count( $out ),
	);
}

/**
 * The words of some choices of a page, by id: for the chips of a selection restored from an address or a saved state.
 *
 * @param array  $definition The family's definition.
 * @param array  $list       afoideli_listing_list().
 * @param array  $filters    afoideli_listing_filters().
 * @return array<string, array<int, string>> Group → choice id → words.
 */
function afoideli_listing_choice_words( array $definition, array $list, array $filters ): array {
	global $wpdb;
	$t     = afoideli_listing_tables();
	$words = array();
	foreach ( $filters as $facet => $ids ) {
		$in = implode( ',', array_map( 'intval', $ids ) );
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- whole numbers only.
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT choice, label FROM {$t['choices']} WHERE list_id = %d AND facet = %d AND choice IN ({$in})", $list['id'], (int) $definition['facets'][ $facet ]['id'] ) );
		foreach ( (array) $rows as $row ) {
			$words[ $facet ][ (int) $row->choice ] = afoideli_listing_label( (string) $row->label )[1];
		}
	}
	return $words;
}

/**
 * Every choice of one group of a page, in order, without paging: for a short list a template prints whole (the makers
 * of a page, a row of shortcuts). Bounded by the caller's knowledge of the group: use afoideli_listing_choices() for a
 * list that grows with the catalogue.
 *
 * @param array  $definition The family's definition.
 * @param array  $list       afoideli_listing_list().
 * @param string $facet      The group.
 * @param int    $limit      The most to read.
 * @return array<int, array{id: int, text: string, sample: string, n: int}>
 */
function afoideli_listing_all_choices( array $definition, array $list, string $facet, int $limit = 500 ): array {
	global $wpdb;
	if ( ! isset( $definition['facets'][ $facet ] ) ) {
		return array();
	}
	$key    = 'all:' . $list['id'] . ':' . $facet . ':' . $limit;
	$cached = afoideli_listing_cache_get( $key );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$t = afoideli_listing_tables();
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT choice, label, sample, n FROM {$t['choices']} WHERE list_id = %d AND facet = %d ORDER BY ord LIMIT %d", $list['id'], (int) $definition['facets'][ $facet ]['id'], $limit ) );
	$out  = array();
	foreach ( (array) $rows as $row ) {
		list( $group, $text ) = afoideli_listing_label( (string) $row->label );
		$out[]                = array(
			'id'     => (int) $row->choice,
			'text'   => $text,
			'group'  => $group,
			'sample' => (string) $row->sample,
			'n'      => (int) $row->n,
		);
	}
	afoideli_listing_cache_set( $key, $out );
	return $out;
}

/**
 * A choice's stored label as its group's name and its own words. A group in `group` order stores both, the group's
 * first, apart by AFOIDELI_LISTING_GROUP_MARK; any other stores its words alone.
 *
 * @param string $label The stored label.
 * @return array{0: string, 1: string} [ group, words ].
 */
function afoideli_listing_label( string $label ): array {
	$at = strpos( $label, AFOIDELI_LISTING_GROUP_MARK );
	return false === $at ? array( '', $label ) : array( substr( $label, 0, $at ), substr( $label, $at + strlen( AFOIDELI_LISTING_GROUP_MARK ) ) );
}

/** What parts a stored label into its group and its words: a character no printed name holds. */
const AFOIDELI_LISTING_GROUP_MARK = "\u{1F}";

/**
 * Up to $count choices of a group spread evenly over a list, the first and the last included: over the group's chosen
 * choices when it has any, else over the choices the selection leaves possible, in the list's order. Each with its id,
 * words and sample: a group's heading shows a few of its samples (the sanitary category's Finish).
 *
 * @param array  $definition The family's definition.
 * @param array  $list       afoideli_listing_list().
 * @param string $facet      The group.
 * @param array  $filters    afoideli_listing_filters().
 * @param string $term       afoideli_listing_term().
 * @param int    $count      How many, 1 to 8.
 * @return array<int, array{id: int, text: string, sample: string}>
 */
function afoideli_listing_spread( array $definition, array $list, string $facet, array $filters, string $term, int $count ): array {
	global $wpdb;
	$count  = max( 1, min( 8, $count ) );
	$chosen = array_flip( array_map( 'intval', $filters[ $facet ] ?? array() ) );
	if ( array() === $filters && '' === $term ) {
		// Nothing chosen: the page's own list, read at the places wanted only.
		if ( ! isset( $definition['facets'][ $facet ] ) || empty( $list['offered'][ $facet ] ) ) {
			return array();
		}
		$t      = afoideli_listing_tables();
		$number = (int) $definition['facets'][ $facet ]['id'];
		$total  = (int) $list['offered'][ $facet ];
		$n      = min( $count, $total );
		$at     = array();
		for ( $i = 0; $i < $n; ++$i ) {
			$at[] = 1 + ( 1 === $n ? 0 : (int) round( $i * ( $total - 1 ) / ( $n - 1 ) ) );
		}
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared -- whole numbers only.
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT choice, label, sample FROM {$t['choices']} WHERE list_id = %d AND facet = %d AND ord IN (" . implode( ',', array_unique( $at ) ) . ') ORDER BY ord', (int) $list['id'], $number ) );
		$out  = array();
		foreach ( (array) $rows as $row ) {
			$out[] = array(
				'id'     => (int) $row->choice,
				'text'   => afoideli_listing_label( (string) $row->label )[1],
				'sample' => (string) $row->sample,
			);
		}
		return $out;
	}
	$page   = afoideli_listing_choices( $definition, $list, $facet, $filters, $term, '', 0, 500 );
	$pool   = $page['choices'];
	$total  = $page['total'];
	if ( array() !== $chosen ) {
		$pool = array_values(
			array_filter(
				$pool,
				static function ( $choice ) use ( $chosen ) {
					return isset( $chosen[ $choice['id'] ] );
				}
			)
		);
		$total = count( $pool );
	}
	$n   = min( $count, $total );
	$out = array();
	for ( $i = 0; $i < $n; ++$i ) {
		$at = 1 === $n ? 0 : (int) round( $i * ( $total - 1 ) / ( $n - 1 ) );
		if ( ! isset( $pool[ $at ] ) ) {
			// Past the first page of a long list: that one choice.
			$more = afoideli_listing_choices( $definition, $list, $facet, $filters, $term, '', $at, 1 )['choices'];
			if ( ! isset( $more[0] ) ) {
				continue;
			}
			$pool[ $at ] = $more[0];
		}
		$out[] = array(
			'id'     => $pool[ $at ]['id'],
			'text'   => $pool[ $at ]['text'],
			'sample' => $pool[ $at ]['sample'],
		);
	}
	return $out;
}

// ------------------------------------------------------------------------------------------------- the cache

/**
 * A value of the listing cache, or null. The cache is the site's object cache when the host gives a persistent one;
 * without one every request reads the tables, which is what the budgets are measured on. Keys carry the build through
 * the ids they are made of, so a new build never reads an old value.
 *
 * @param string $key A key.
 * @return mixed
 */
function afoideli_listing_cache_get( string $key ) {
	if ( ! wp_using_ext_object_cache() || ( defined( 'AFD_LISTING_NO_CACHE' ) && AFD_LISTING_NO_CACHE ) ) {
		return null;
	}
	$value = wp_cache_get( md5( $key ), 'afd_listing' );
	return false === $value ? null : $value;
}

/**
 * Keeps a value in the listing cache for a day (a new build makes new keys; the day only bounds what is left behind).
 *
 * @param string $key   A key.
 * @param mixed  $value A value that is not false.
 */
function afoideli_listing_cache_set( string $key, $value ): void {
	if ( wp_using_ext_object_cache() && ! ( defined( 'AFD_LISTING_NO_CACHE' ) && AFD_LISTING_NO_CACHE ) ) {
		wp_cache_set( md5( $key ), $value, 'afd_listing', DAY_IN_SECONDS );
	}
}

/**
 * Empties the page caches a host or a cache plugin keeps, after a build was published: the pages it changed are stale
 * in both languages. Each known cache is asked through its own public function when it is there; a host's own cache
 * joins through the action `afoideli_listing_published`. Returns the names of the caches that were asked.
 *
 * @param string[] $families The families whose build changed.
 * @return string[]
 */
function afoideli_listing_purge( array $families ): array {
	$asked = array();
	wp_cache_flush();
	$asked[] = 'object cache';
	if ( function_exists( 'rocket_clean_domain' ) ) {
		rocket_clean_domain();
		$asked[] = 'WP Rocket';
	}
	if ( has_action( 'litespeed_purge_all' ) ) {
		do_action( 'litespeed_purge_all' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- LiteSpeed Cache's own action.
		$asked[] = 'LiteSpeed Cache';
	}
	if ( function_exists( 'wp_cache_clear_cache' ) ) {
		wp_cache_clear_cache();
		$asked[] = 'WP Super Cache';
	}
	if ( function_exists( 'w3tc_flush_all' ) ) {
		w3tc_flush_all();
		$asked[] = 'W3 Total Cache';
	}
	if ( function_exists( 'sg_cachepress_purge_cache' ) ) {
		sg_cachepress_purge_cache();
		$asked[] = 'SiteGround Optimizer';
	}
	if ( class_exists( 'WpeCommon' ) && method_exists( 'WpeCommon', 'purge_varnish_cache' ) ) {
		WpeCommon::purge_varnish_cache();
		$asked[] = 'WP Engine';
	}
	/**
	 * A build of the listing tables was published. A host whose page cache is not named above purges here.
	 *
	 * @param string[] $families The families whose build changed.
	 */
	do_action( 'afoideli_listing_published', $families );
	return $asked;
}

// ------------------------------------------------------------------------------------------------- the REST route

/**
 * GET /wp-json/afd/v1/listing/<family>: what a page's script asks after the first HTML. Public, read-only, bounded:
 * a slice of each view asked for, the totals, and one group's choices when asked. It reads the same tables by the same
 * functions as the page, so a page with its script and a page without show the same cards in the same order.
 */
function afoideli_listing_register_route(): void {
	register_rest_route(
		'afd/v1',
		'/listing/(?P<family>[a-z0-9-]{1,40})',
		array(
			'methods'             => 'GET',
			'callback'            => 'afoideli_listing_rest',
			'permission_callback' => '__return_true',
			'args'                => array(
				'lang'   => array( 'type' => 'string' ),
				'sub'    => array( 'type' => 'string' ),
				'views'  => array( 'type' => 'string' ),
				'offset' => array( 'type' => 'integer' ),
				'limit'  => array( 'type' => 'integer' ),
				'q'      => array( 'type' => 'string' ),
				'group'  => array( 'type' => 'string' ),
				'find'   => array( 'type' => 'string' ),
				'goff'   => array( 'type' => 'integer' ),
				'card'   => array( 'type' => 'string' ),
				'spread' => array( 'type' => 'string' ),
			),
		)
	);
}
add_action( 'rest_api_init', 'afoideli_listing_register_route' );

/**
 * Answers the route.
 *
 * @param WP_REST_Request $request The request.
 * @return WP_REST_Response|WP_Error
 */
function afoideli_listing_rest( $request ) {
	$family     = (string) $request['family'];
	$definition = afoideli_listing_family( $family );
	$lang       = 'en' === $request->get_param( 'lang' ) ? 'en' : 'el';
	$sub        = (string) $request->get_param( 'sub' );
	if ( null === $definition || ! preg_match( '/^(?:[a-z0-9]+(?:-[a-z0-9]+)*)?$/', $sub ) ) {
		return new WP_Error( 'afd_listing_unknown', 'No such listing.', array( 'status' => 404 ) );
	}
	$list = afoideli_listing_list( $family, $lang, $sub );
	if ( null === $list ) {
		return new WP_Error( 'afd_listing_unknown', 'No such listing.', array( 'status' => 404 ) );
	}
	$filters = array();
	foreach ( array_keys( (array) $definition['facets'] ) as $facet ) {
		$filters[ $facet ] = $request->get_param( $facet );
	}
	$filters = afoideli_listing_filters( $definition, $list, $filters );
	$typed   = (string) $request->get_param( 'q' );
	$term    = afoideli_listing_term( $definition, $typed );
	$batch   = afoideli_listing_budget( $family, 'batch', 24 );
	$limit   = max( 1, min( 2 * $batch, (int) ( $request->get_param( 'limit' ) ?? $batch ) ) );
	$offset  = max( 0, (int) $request->get_param( 'offset' ) );
	$views   = array_values( array_intersect( array_keys( $definition['kinds'] ), array_filter( explode( ',', (string) $request->get_param( 'views' ) ) ) ) );
	$group   = (string) $request->get_param( 'group' );

	// One card's detail, asked when a visitor opens it (the sanitary category's finish chart): read by its record's id,
	// printed by the family's template. Bounded: one row of the items table.
	$card = (string) $request->get_param( 'card' );
	if ( '' !== $card ) {
		$kind = $views[0] ?? '';
		$item = '' !== $kind && preg_match( '/^[a-z0-9][a-z0-9-]{0,63}$/', $card ) ? afoideli_listing_card( $family, $list, $lang, $kind, $card ) : null;
		if ( null === $item ) {
			return new WP_Error( 'afd_listing_unknown', 'No such card.', array( 'status' => 404 ) );
		}
		/**
		 * The HTML of one card's detail, as the family's template prints it. Null leaves the card as values.
		 *
		 * @param string|null $html The HTML.
		 * @param array       $item The card's prepared values.
		 * @param array       $args family, lang, sub, kind.
		 */
		$html     = apply_filters(
			'afoideli_listing_detail_html',
			null,
			$item,
			array(
				'family' => $family,
				'lang'   => $lang,
				'sub'    => $sub,
				'kind'   => $kind,
			)
		);
		$response = new WP_REST_Response(
			array(
				'build' => $list['build'],
				'card'  => array(
					'id'   => $card,
					'html' => is_string( $html ) ? $html : null,
					'card' => is_string( $html ) ? null : $item,
				),
			)
		);
		$response->header( 'Cache-Control', 'public, max-age=300, s-maxage=3600' );
		$response->header( 'X-AFD-Build', (string) $list['build'] );
		return $response;
	}
	$spread = (string) $request->get_param( 'spread' );

	// A selection that is plain enough to come often is kept: nothing typed and at most one choice.
	$plain = '' === $typed && array_sum( array_map( 'count', $filters ) ) <= 1 && '' === (string) $request->get_param( 'find' );
	$key   = 'rest:' . $list['id'] . ':' . wp_json_encode( array( $filters, $views, $offset, $limit, $group, (int) $request->get_param( 'goff' ), $spread, 'chips' === $request->get_param( 'words' ) ) );
	$body  = $plain ? afoideli_listing_cache_get( $key ) : null;
	if ( ! is_array( $body ) ) {
		$body = array(
			'build'  => $list['build'],
			'totals' => afoideli_listing_totals( $definition, $list, $filters, $term ),
			'views'  => array(),
		);
		foreach ( $views as $kind ) {
			$cards = afoideli_listing_slice( $definition, $list, $kind, $offset, $limit, $filters, $term );
			$args  = array(
				'family'  => $family,
				'lang'    => $lang,
				'sub'     => $sub,
				'kind'    => $kind,
				'filters' => $filters,
				'offset'  => $offset,
				'term'    => $term,
			);
			/**
			 * The HTML of some cards, as the family's template prints them: the theme answers, so that a card fetched
			 * later is the card of the first HTML. Null leaves the cards as values.
			 *
			 * @param string|null $html  The HTML.
			 * @param array       $cards The cards' prepared values.
			 * @param array       $args  family, lang, sub, kind, filters, offset, term.
			 */
			$html                   = apply_filters( 'afoideli_listing_cards_html', null, $cards, $args );
			$body['views'][ $kind ] = array(
				'offset' => $offset,
				'count'  => count( $cards ),
				'html'   => is_string( $html ) ? $html : null,
				'cards'  => is_string( $html ) ? null : $cards,
			);
		}
		if ( '' !== $group && isset( $definition['facets'][ $group ] ) ) {
			$body['group'] = array( 'key' => $group ) + afoideli_listing_choices( $definition, $list, $group, $filters, $term, (string) $request->get_param( 'find' ), (int) $request->get_param( 'goff' ) );
		}
		if ( '' !== $spread && isset( $definition['facets'][ $spread ] ) ) {
			$body['spread'] = array(
				'key'     => $spread,
				'choices' => afoideli_listing_spread( $definition, $list, $spread, $filters, $term, 4 ),
			);
		}
		if ( 'chips' === $request->get_param( 'words' ) ) {
			$body['words'] = afoideli_listing_choice_words( $definition, $list, $filters );
			// Only the selected ids, in a single indexed query. These are language-specific
			// ids, so the language switch must never pass the original ids verbatim.
			if ( $filters && 'category' === $definition['page_type'] ) {
				global $wpdb;
				$t   = afoideli_listing_tables();
				$ids = implode( ',', array_map( 'intval', array_merge( ...array_values( $filters ) ) ) );
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- table name and integer ids only.
				$rows = $wpdb->get_results( $wpdb->prepare( "SELECT choice, label FROM {$t['choices']} WHERE list_id = %d AND facet = 0 AND choice IN ({$ids})", $list['id'] ) );
				foreach ( (array) $rows as $row ) {
					$body['alternate'][ (int) $row->choice ] = array_map( 'intval', explode( ',', $row->label ) );
				}
			}
		}
		if ( $plain ) {
			afoideli_listing_cache_set( $key, $body );
		}
	}
	$response = new WP_REST_Response( $body );
	// Public and the same for every visitor: a host's cache or a CDN may keep it. A new build changes the page's own
	// `data-build`, which the script sends as `v`, so a kept answer is never read for a newer catalogue.
	$response->header( 'Cache-Control', 'public, max-age=300, s-maxage=3600' );
	$response->header( 'X-AFD-Build', (string) $list['build'] );
	return $response;
}

