<?php
/**
 * The tiles category page family, v2 (docs/design/pages/TILE_CATEGORY.md, "v2 (D-185)"): /categories/tiles/ and
 * /en/categories/tiles/, and one page for each look of the category that has a collection, /categories/tiles/<look>/,
 * drawn from the listing tables of the collections whose category is tiles. Every tile collection the plugin holds is
 * on it. A decor, a mosaic or a trim is part of its collection: it is shown on the collection's page and has no list
 * of its own (D-211). A look added to content/taxonomy/categories.json gets its page with its first
 * collection.
 *
 * How it joins the theme: on the shared base (inc/family.php, D-115). The base asks afoideli_tiles_route() for the
 * router's filter afoideli_family_route; it answers where the plugin holds the category, the look and at least one
 * collection of the page, and afoideli_tiles_page() then builds the page record. The frame is the language's; `main` is
 * views/tile-category.php. With the plugin inactive, no term of the category or the look in the language asked, or no
 * collection on the page, nothing here answers: the address of a look with no collection is Not found, and WordPress
 * answers the rest.
 *
 * v2 speaks GET (D-185, 2): the query (`q`), the choices of each group by their words (`maker`, `colour`, `surface`,
 * `size`) and the requested chooser (`choose`, `find`, `offset`) are read from the address,
 * resolved against the page's own lists of choices, and printed as HTML: every result, chooser and later page works
 * without script, and the script fetches the same addresses. The canonical keeps the path only. An exact article code
 * takes precedence over a name (D-185, 3).
 *
 * The head tags are the theme's, as for the tile collection (D-031): built here and printed by inc/head.php.
 *
 * The page opens on a room (D-221): the first page of All and of each look prints a bounded window of the page's deck,
 * the rooms the import kept in order (the mapping's kind `room`), chosen by the day so that a page cache may keep the
 * page. A small script beside it draws up to four of them before the first photograph is asked for. A later page, a
 * search and a look with no room open on the heading.
 *
 * Nothing here writes to the database or reads a record: what the page lists comes from the listing tables (D-103).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it. */
const AFOIDELI_TILES_FAMILY = 'tile-category';

/** The category this family draws: an id of content/taxonomy/categories.json, not a record. */
const AFOIDELI_TILES_CATEGORY = 'tiles';

/** The four groups of the filters, in their order. */
const AFOIDELI_TILES_FACETS = array( 'maker', 'colour', 'surface', 'size' );

/** The choices a requested chooser prints at a time (the notes, §4: "Request up to 48 options"). */
const AFOIDELI_TILES_OPTIONS = 48;

/** How many rooms of the deck a page prints for the script to draw from (D-221). */
const AFOIDELI_TILES_POOL = 12;

/** How many of a card's bands stand as its strip, and on a phone, where more would be too narrow to press. */
const AFOIDELI_TILES_STRIP = 6;

/**
 * The family's interface words, from the specification's "Labels" tables (v1 and v2). Content never comes from here.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_tiles_labels( $lang ) {
	$el = array(
		'looks'        => 'Πλακάκια ανά όψη',
		'all'          => 'Όλα',
		'all_looks'    => 'Όλες οι όψεις',
		'rooms'        => 'Επιλεγμένες συλλογές',
		'room_prev'    => 'Προηγούμενη φωτογραφία',
		'room_next'    => 'Επόμενη φωτογραφία',
		'room_failed'  => 'Η φωτογραφία δεν φορτώθηκε.',
		'views'        => 'Προβολή',
		'spaces'       => 'Χώροι',
		'materials'    => 'Υφές',
		'collections'  => 'Συλλογές',
		'filters'      => 'Φίλτρα',
		'previous'     => 'Προηγούμενες',
		'more_options' => 'Επόμενες επιλογές',
		'clear'        => 'Καθαρισμός',
		'remove'       => 'Αφαίρεση',
		'apply'        => 'Εμφάνιση',
		'empty'        => 'Δεν βρέθηκαν συλλογές για αυτές τις επιλογές.',
		'more_c'       => 'Περισσότερες συλλογές',
		'of'           => 'από',
		'from'         => 'από',
		'coll_one'     => '%d συλλογή',
		'coll_other'   => '%d συλλογές',
		'makers_one'   => '%d εργοστάσιο',
		'makers_other' => '%d εργοστάσια',
		'description'  => '%1$s: %2$s των %3$s.',
		'and'          => 'και',
		'pending'      => 'Εικόνα σε αναμονή',
		'page'         => 'σελίδα %d',
		'failed'       => 'Η φόρτωση δεν ολοκληρώθηκε. Δοκιμάστε ξανά.',
		'retry'        => 'Ξανά',
		'brands'       => 'Εργοστάσια',
		'business'     => 'Αφοί Δελή',
	);
	$en = array(
		'looks'        => 'Tiles by look',
		'all'          => 'All',
		'all_looks'    => 'All looks',
		'rooms'        => 'Selected collections',
		'room_prev'    => 'Previous photograph',
		'room_next'    => 'Next photograph',
		'room_failed'  => 'The photograph could not be loaded.',
		'views'        => 'View',
		'spaces'       => 'Rooms',
		'materials'    => 'Materials',
		'collections'  => 'Collections',
		'filters'      => 'Filters',
		'previous'     => 'Previous',
		'more_options' => 'More options',
		'clear'        => 'Clear all',
		'remove'       => 'Remove',
		'apply'        => 'Show',
		'empty'        => 'No collections match this selection.',
		'more_c'       => 'More collections',
		'of'           => 'of',
		'from'         => 'from',
		'coll_one'     => '%d collection',
		'coll_other'   => '%d collections',
		'makers_one'   => '%d brand',
		'makers_other' => '%d brands',
		'description'  => '%1$s: %2$s by %3$s.',
		'and'          => 'and',
		'pending'      => 'Image pending',
		'page'         => 'page %d',
		'failed'       => 'Could not load the page. Please try again.',
		'retry'        => 'Retry',
		'brands'       => 'Brands',
		'business'     => 'Afoi Deli',
	);
	$labels = 'en' === $lang ? $en : $el;
	// The names of the filter groups are the listing mapping's, written once (the plugin's
	// inc/listing/families/tile-category.php).
	$definition = afoideli_family_definition( AFOIDELI_TILES_FAMILY );
	foreach ( AFOIDELI_TILES_FACETS as $facet ) {
		$labels[ $facet ] = (string) ( $definition['facets'][ $facet ]['label'][ 'en' === $lang ? 'en' : 'el' ] ?? $facet );
	}
	// The site's own words where the theme already has them.
	$labels['pending'] = afoideli_word( $lang, 'ds.imagePending', $labels['pending'] );
	return $labels;
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * Whether a request names a look of the tree in its language, whatever it holds: the address of a look.
 *
 * @param array $request afoideli_current_request().
 * @return bool
 */
function afoideli_tiles_is_look( $request ) {
	if ( ! function_exists( 'afoideli_record' ) || ! preg_match( '#^/categories/' . AFOIDELI_TILES_CATEGORY . '/([a-z0-9]+(?:-[a-z0-9]+)*)$#', (string) ( $request['key'] ?? '' ), $match ) ) {
		return false;
	}
	$category = afoideli_family_term( AFOIDELI_TILES_CATEGORY, (string) ( $request['lang'] ?? '' ) );
	return null !== $category && isset( afoideli_tiles_looks( $category )[ $match[1] ] );
}

/**
 * The category's looks, its sub-categories, in their order, each with its name in the line of looks (D-095).
 *
 * @param WP_Term $category The category's term.
 * @return array<string, array> id → { id, name, short, order, term }.
 */
function afoideli_tiles_looks( $category ) {
	return afoideli_family_subs( $category, AFOIDELI_TILES_CATEGORY, true );
}

/**
 * The page a request asks for, or null: the plugin is active and its listing tables hold the family in the request's
 * language; the path is /categories/tiles or /categories/tiles/<look>, alone or followed by a later page, …/page/<n>,
 * n from 2; the category (and the
 * look) has a term in the language; the page holds at least one collection (a look without one gets no page); and the
 * page of the sequence exists for the address's selection (D-185: a later page past the end of a filtered list is Not
 * found).
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ category, look, looks, list, langs, view, number, other, state ].
 */
function afoideli_tiles_route( $request ) {
	static $hits = array();
	if ( ! function_exists( 'afoideli_listing_list' ) || ! is_array( $request ) || ! isset( $request['key'], $request['lang'] ) ) {
		return null;
	}
	$slug = '[a-z0-9]+(?:-[a-z0-9]+)*';
	if ( ! preg_match( '#^/categories/' . AFOIDELI_TILES_CATEGORY . '(?:/(?!(?:page|products|collections)(?:/|$))(' . $slug . '))?(?:/page/([1-9][0-9]{0,4}))?$#', (string) $request['key'], $match ) ) {
		return null;
	}
	$lang = (string) $request['lang'];
	$look = isset( $match[1] ) && '' !== $match[1] ? $match[1] : null;
	$view = 'collection';
	$page = isset( $match[2] ) && '' !== $match[2] ? (int) $match[2] : 1;
	// The first page of a sequence has one address, the page's own.
	if ( isset( $match[2] ) && 1 === $page ) {
		return null;
	}
	$key = $lang . ':' . ( $look ?? '' ) . ':' . $page;
	if ( array_key_exists( $key, $hits ) ) {
		return $hits[ $key ];
	}
	$hits[ $key ] = null;
	$list         = afoideli_listing_list( AFOIDELI_TILES_FAMILY, $lang, $look ?? '' );
	if ( null === $list || empty( $list['totals']['collection'] ) ) {
		return null;
	}
	$category = afoideli_family_term( AFOIDELI_TILES_CATEGORY, $lang );
	if ( null === $category ) {
		return null;
	}
	$looks = afoideli_tiles_looks( $category );
	if ( null !== $look && ! isset( $looks[ $look ] ) ) {
		return null;
	}
	$state = afoideli_tiles_state( $list, $lang );
	if ( $page > 1 && ( $page - 1 ) * afoideli_family_batch( AFOIDELI_TILES_FAMILY ) >= (int) ( $state['totals'][ $view ] ?? 0 ) ) {
		return null;
	}
	// The other language: its term of the page, and a collection on its page.
	$langs = array( $lang );
	$other = 'el' === $lang ? 'en' : 'el';
	$there = afoideli_listing_list( AFOIDELI_TILES_FAMILY, $other, $look ?? '' );
	if ( null !== $there && ! empty( $there['totals']['collection'] ) && null !== afoideli_family_term( null === $look ? AFOIDELI_TILES_CATEGORY : AFOIDELI_TILES_CATEGORY . '/' . $look, $other ) ) {
		$langs[] = $other;
	}
	$hits[ $key ] = array(
		'category' => $category,
		'look'     => $look,
		'looks'    => $looks,
		'list'     => $list,
		'langs'    => $langs,
		'view'     => $view,
		'number'   => $page,
		'other'    => $there,
		'state'    => $state,
	);
	return $hits[ $key ];
}

afoideli_family_register(
	AFOIDELI_TILES_FAMILY,
	array(
		'route'   => 'afoideli_tiles_route',
		'page'    => 'afoideli_tiles_page',
		// A look that has no page, or a page of a sequence that does not exist (past its end, or the first page under a
		// second address), is Not found too, rather than WordPress's own paged archive of the term.
		'missing' => static function ( $request ) {
			return afoideli_tiles_is_look( $request ) || preg_match( '#^/categories/' . AFOIDELI_TILES_CATEGORY . '(?:/[a-z0-9-]+)?(?:/products(?:/page/[0-9]+)?|/page/[0-9]+)$#', (string) ( $request['key'] ?? '' ) );
		},
		// v2's script fetches the family's own addresses (D-185, 2); the listing route keeps answering the family's
		// cards for the JSON clients.
		'listing' => false,
		'cards'   => 'afoideli_tiles_cards_html',
	)
);

/**
 * The tiles category had a second list, of its products, until D-211: an address of it leads to the collections.
 */
function afoideli_tiles_old_products() {
	$request = afoideli_current_request();
	if ( is_array( $request ) && preg_match( '#^(/categories/' . AFOIDELI_TILES_CATEGORY . '(?:/(?!products(?:/|$))[a-z0-9-]+)?)/products(?:/page/[0-9]+)?$#', (string) ( $request['key'] ?? '' ), $match ) ) {
		wp_safe_redirect( afoideli_url( ( 'en' === ( $request['lang'] ?? '' ) ? '/en' : '' ) . $match[1] ), 301, 'Afoi Deli' );
		exit;
	}
}
add_action( 'template_redirect', 'afoideli_tiles_old_products', 1 );

// ------------------------------------------------------------------------------------------------- the address

/**
 * What the address asks of the page (D-185, 2): the text typed, the choices of each group by their words, resolved to
 * the page's own choices (words the page does not hold, or a group it does not offer, are ignored), and the
 * requested chooser, and the view: «Υφές» (`view=materials`), else the rooms (D-221). Whether the text is an exact article code is decided here: a code any card of the page prints
 * whole is one, and it then takes precedence over a name (D-185, 3). The totals are the selection's.
 *
 * @param array  $list afoideli_listing_list().
 * @param string $lang "el" or "en".
 * @return array{q: string, view: string, term: string, exact: string, words: array, filters: array, applied: int, choose: string, find: string, offset: int, totals: array}
 */
function afoideli_tiles_state( $list, $lang ) {
	static $states = array();
	if ( isset( $states[ $list['id'] ] ) ) {
		return $states[ $list['id'] ];
	}
	$definition = afoideli_family_definition( AFOIDELI_TILES_FAMILY );
	$asked      = afoideli_family_query( array_merge( array( 'q', 'view', 'choose', 'find', 'offset' ), AFOIDELI_TILES_FACETS ), false );
	$q          = trim( mb_substr( (string) ( $asked['q'][0] ?? '' ), 0, 120, 'UTF-8' ) );

	// The choices, by their words.
	$words   = array();
	$filters = array();
	foreach ( AFOIDELI_TILES_FACETS as $facet ) {
		if ( empty( $list['offered'][ $facet ] ) || empty( $asked[ $facet ] ) ) {
			continue;
		}
		foreach ( array_slice( array_values( array_unique( $asked[ $facet ] ) ), 0, 40 ) as $text ) {
			$choice = afoideli_tiles_resolve( $definition, $list, $facet, (string) $text );
			if ( null !== $choice && ! isset( $filters[ $facet ][ $choice['id'] ] ) ) {
				$filters[ $facet ][ $choice['id'] ] = $choice['text'];
			}
		}
	}
	foreach ( $filters as $facet => $chosen ) {
		$words[ $facet ] = array_values( $chosen );
		$ids             = array_keys( $chosen );
		sort( $ids, SORT_NUMERIC );
		$filters[ $facet ] = $ids;
	}

	// The text: an exact code first, else a name.
	$term  = '';
	$exact = '';
	if ( '' !== $q ) {
		$key    = afoideli_ltiles_code_key( $q );
		$token  = afoideli_ltiles_code_token( $key );
		$totals = afoideli_listing_totals( $definition, $list, array(), $token );
		if ( array_sum( $totals ) > 0 ) {
			$term  = $token;
			$exact = $key;
		} else {
			$term = afoideli_listing_term( $definition, $q );
		}
	}
	$totals = afoideli_listing_totals( $definition, $list, $filters, $term );

	$choose = (string) ( $asked['choose'][0] ?? '' );
	$choose = in_array( $choose, AFOIDELI_TILES_FACETS, true ) && ! empty( $list['offered'][ $choose ] ) ? $choose : '';

	$states[ $list['id'] ] = array(
		'q'       => $q,
		'view'    => 'materials' === ( $asked['view'][0] ?? '' ) ? 'materials' : '',
		'term'    => $term,
		'exact'   => $exact,
		'words'   => $words,
		'filters' => $filters,
		'applied' => array_sum( array_map( 'count', $words ) ) + ( '' !== $q ? 1 : 0 ),
		'choose'  => $choose,
		'find'    => mb_substr( trim( (string) ( $asked['find'][0] ?? '' ) ), 0, 80, 'UTF-8' ),
		'offset'  => max( 0, min( 100000, (int) ( $asked['offset'][0] ?? 0 ) ) ),
		'totals'  => $totals,
	);
	return $states[ $list['id'] ];
}

/**
 * One choice of a group of the page, from its words as the page prints them (case and spaces aside): its id and its
 * words. Bounded: one indexed read of the page's choices of that group.
 *
 * @param array  $definition The family's definition.
 * @param array  $list       afoideli_listing_list().
 * @param string $facet      The group.
 * @param string $text       The words.
 * @return array{id: int, text: string}|null
 */
function afoideli_tiles_resolve( $definition, $list, $facet, $text ) {
	global $wpdb;
	$text = trim( $text );
	$key  = afoideli_listing_term( $definition, $text );
	if ( '' === $key || ! isset( $definition['facets'][ $facet ] ) ) {
		return null;
	}
	$t = afoideli_listing_tables();
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT choice, label FROM {$t['choices']} WHERE list_id = %d AND facet = %d AND tkey = %s LIMIT 20", (int) $list['id'], (int) $definition['facets'][ $facet ]['id'], $key ) );
	$wanted = afoideli_listing_value_key( $text );
	$found  = null;
	foreach ( (array) $rows as $row ) {
		$words = afoideli_listing_label( (string) $row->label )[1];
		$entry = array(
			'id'   => (int) $row->choice,
			'text' => $words,
		);
		if ( afoideli_listing_value_key( $words ) === $wanted ) {
			return $entry;
		}
		$found = $found ?? $entry;
	}
	return 1 === count( (array) $rows ) ? $found : null;
}

/**
 * The query of an address that keeps the page's selection, in one order (q, the groups, the view), with some
 * keys added or left out.
 *
 * @param array $state afoideli_tiles_state().
 * @param array $with  Extra key → value pairs, appended in order.
 * @param array $skip  Keys to leave out ("q", "view", a group, or "<group>=<words>" for one choice).
 * @return string The query, without "?"; "" for none.
 */
function afoideli_tiles_query( $state, $with = array(), $skip = array() ) {
	$pairs = array();
	if ( '' !== $state['q'] && ! in_array( 'q', $skip, true ) ) {
		$pairs[] = array( 'q', $state['q'] );
	}
	foreach ( AFOIDELI_TILES_FACETS as $facet ) {
		foreach ( $state['words'][ $facet ] ?? array() as $text ) {
			if ( ! in_array( $facet, $skip, true ) && ! in_array( $facet . '=' . $text, $skip, true ) ) {
				$pairs[] = array( $facet, $text );
			}
		}
	}
	if ( '' !== $state['view'] && ! in_array( 'view', $skip, true ) ) {
		$pairs[] = array( 'view', $state['view'] );
	}
	foreach ( $with as $key => $value ) {
		$pairs[] = array( $key, (string) $value );
	}
	return implode(
		'&',
		array_map(
			static function ( $pair ) {
				return rawurlencode( $pair[0] ) . '=' . rawurlencode( $pair[1] );
			},
			$pairs
		)
	);
}

/**
 * A site path with a query and a fragment.
 *
 * @param string $path  A site path.
 * @param string $query A query without "?", or "".
 * @param string $hash  A fragment with "#", or "".
 * @return string
 */
function afoideli_tiles_at( $path, $query, $hash = '' ) {
	return $path . ( '' !== $query ? '?' . $query : '' ) . $hash;
}

// ------------------------------------------------------------------------------------------------- the page

/**
 * Hooks the router calls: the page record. Null when the frame of the language cannot be read: the router then goes on
 * as before. A page that opens on a room has the frame's transparent header over it, as the home does (D-136, D-221).
 *
 * @param array $hit     afoideli_tiles_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_tiles_page( $hit, $request ) {
	$over = null;
	$page = afoideli_family_page(
		AFOIDELI_TILES_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit, &$over ) {
			$model = afoideli_tiles_model( $hit, $lang );
			$over  = array() !== $model['deck'] ? afoideli_frame_record( $lang, 'over' ) : null;
			return array(
				'main'    => afoideli_family_view( 'tile-category', array( 'afoideli_tiles' => $model ) ),
				'head'    => afoideli_tiles_head( $model, $over ?? $frame ),
				'islands' => new \stdClass(),
				'query'   => afoideli_tiles_query( afoideli_tiles_translated( $hit, 'el' === $lang ? 'en' : 'el' ) ),
			);
		}
	);
	if ( null !== $page && null !== $over ) {
		$page['pre'] = $over['pre'];
	}
	return $page;
}

/**
 * The page's selection in the other language: each choice by that language's words, from the listing tables' own index of
 * the two languages. A choice the other page does not hold is left out.
 *
 * @param array  $hit   afoideli_tiles_route().
 * @param string $other The other language.
 * @return array The state afoideli_tiles_query() reads.
 */
function afoideli_tiles_translated( $hit, $other ) {
	global $wpdb;
	$state          = $hit['state'];
	$there          = $hit['other'];
	$state['words'] = array();
	if ( array() === $state['filters'] || null === $there || ! in_array( $other, $hit['langs'], true ) ) {
		return $state;
	}
	$t   = afoideli_listing_tables();
	$ids = implode( ',', array_map( 'intval', array_merge( ...array_values( $state['filters'] ) ) ) );
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own, the ids are whole numbers.
	$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT choice, label FROM {$t['choices']} WHERE list_id = %d AND facet = 0 AND choice IN ({$ids})", (int) $hit['list']['id'] ) );
	$pairs = array();
	foreach ( (array) $rows as $row ) {
		$pairs[ (int) $row->choice ] = array_map( 'intval', explode( ',', (string) $row->label ) );
	}
	$filters = array();
	foreach ( $state['filters'] as $facet => $chosen ) {
		$kept = array_merge( array(), ...array_map( static fn( $id ) => $pairs[ $id ] ?? array(), $chosen ) );
		if ( array() !== $kept ) {
			$filters[ $facet ] = $kept;
		}
	}
	$state['words'] = array_map( 'array_values', afoideli_listing_choice_words( afoideli_family_definition( AFOIDELI_TILES_FAMILY ), $there, $filters ) );
	return $state;
}

/** The language links keep the selection and the view, in the other language's words (D-221). */
function afoideli_tiles_alt_url( $url, $lang, $record ) {
	if ( ! is_array( $record ) || AFOIDELI_TILES_FAMILY !== ( $record['family'] ?? null ) || $lang === $record['lang'] || '' === ( $record['query'] ?? '' ) || ! isset( $record['head']['alternates'][ $lang ] ) ) {
		return $url;
	}
	return $url . '?' . $record['query'] . '#browse';
}
add_filter( 'afoideli_alt_url', 'afoideli_tiles_alt_url', 10, 3 );

/**
 * The window of the deck a page prints on a day: the next AFOIDELI_TILES_POOL rooms each day, going round to the start.
 *
 * @param int $total How many rooms the page's deck holds.
 * @param int $day   The day, as a whole number.
 * @param int $size  How many to print.
 * @return array<int, array{0: int, 1: int}> One or two [ offset, count ].
 */
function afoideli_tiles_window( $total, $day, $size = AFOIDELI_TILES_POOL ) {
	if ( $total < 1 ) {
		return array();
	}
	if ( $total <= $size ) {
		return array( array( 0, $total ) );
	}
	$from  = ( $day * $size ) % $total;
	$first = min( $size, $total - $from );
	return $first === $size ? array( array( $from, $size ) ) : array( array( $from, $first ), array( 0, $size - $first ) );
}

/**
 * The rooms a page prints for its opener, as the script reads them: address, name, maker, the photograph with its words,
 * its size, its candidates and its position. Empty where the page opens on its heading: a later page, a search, or a page
 * with no room.
 *
 * @param array  $hit  afoideli_tiles_route().
 * @param string $lang "el" or "en".
 * @return array<int, array>
 */
function afoideli_tiles_deck( $hit, $lang ) {
	if ( (int) $hit['number'] > 1 || '' !== $hit['state']['q'] ) {
		return array();
	}
	$definition = afoideli_family_definition( AFOIDELI_TILES_FAMILY );
	$prefix     = 'en' === $lang ? '/en' : '';
	$deck       = array();
	foreach ( afoideli_tiles_window( (int) ( $hit['list']['totals']['room'] ?? 0 ), intdiv( time(), DAY_IN_SECONDS ) ) as $part ) {
		foreach ( afoideli_listing_slice( $definition, $hit['list'], 'room', $part[0], $part[1] ) as $room ) {
			$url    = afoideli_family_media( $room['picture']['src'] );
			$deck[] = array(
				'id'     => $room['id'],
				'href'   => afoideli_url( $prefix . '/collections/' . $room['slug'] ),
				'name'   => $room['name'],
				'maker'  => $room['brand'],
				'alt'    => $room['picture']['alt'],
				'src'    => $url,
				'srcset' => afoideli_family_srcset( $url, $room['picture']['width'] ),
				'width'  => $room['picture']['width'],
				'height' => $room['picture']['height'],
				'at'     => $room['picture']['position'],
			);
		}
	}
	return $deck;
}

/**
 * Where an English name consists only of a piece type and an optional measure, lead with its Greek type.
 * Keep the maker's distinguishing suffix, every figure and the order of the records. Names of designs stay intact.
 * The collection's own product grid uses this same pair of lines.
 *
 * @param string $name Product name.
 * @param string $line Type and technical details.
 * @param string $lang Card language.
 * @return string[] Heading, then detail line.
 */
function afoideli_tiles_card_terms( $name, $line, $lang ) {
	$terms = explode( ' · ', $line, 2 );
	if ( 'el' === $lang && preg_match( '/\p{Greek}/u', $terms[0] )
		&& preg_match( '~^(3D )?(?:Skirting Board|(?:Left |Right |Right/Left )?Corner Step|Step|L-Shaped Element|Mosaic|Rounded Edge(?: Corner)?|Edge(?: Corner)?)( [0-9.,x× ]+(?:mm|cm)?)?$~iu', $name, $match ) ) {
		$name = ( $match[1] ?? '' ) . $terms[0] . ( $match[2] ?? '' );
		$line = $terms[1] ?? '';
	}
	return array( $name, $line );
}

/**
 * Some cards of the listing tables made ready to print: each with its address, its picture and its words. An exact code
 * (D-185, 3) that is one of the collection's own rows is named on the card («Sabbia · Grana · 60x120 cm · 781549») and
 * the card links to it, `?col=&sur=&cod=#sizes`; the code of a decor finds its collection's card as it is.
 *
 * @param array  $cards Cards of afoideli_listing_slice().
 * @param string $lang  "el" or "en".
 * @param string $exact afoideli_ltiles_code_key() of an exact code, or "".
 * @return array
 */
function afoideli_tiles_dress( $cards, $lang, $exact = '' ) {
	$prefix = 'en' === $lang ? '/en' : '';
	foreach ( $cards as $at => $card ) {
		$card['path']           = $prefix . '/collections/' . $card['slug'];
		$card['clean']          = $card['path'];
		$card['picture']['url'] = afoideli_family_media( $card['picture']['src'] );
		$card['brand']['path']  = $prefix . '/brands/' . $card['brand']['id'];
		$card['code']           = '';
		$row                    = '' !== $exact ? ( $card['codes'][ $exact ] ?? null ) : null;
		if ( is_array( $row ) ) {
			$query = array_filter(
				array(
					'col' => $row[0],
					'sur' => $row[1],
					'cod' => $row[5],
				),
				'strlen'
			);
			$card['path'] .= '?' . implode( '&', array_map( static fn( $k, $v ) => $k . '=' . rawurlencode( $v ), array_keys( $query ), $query ) ) . '#sizes';
			$card['code']  = implode( ' · ', array_filter( array( $row[2], $row[3], $row[4], $row[5] ), 'strlen' ) );
		}
		$strip = array_column( afoideli_ltiles_spread( $card['bands'], AFOIDELI_TILES_STRIP ), 'id' );
		foreach ( $card['bands'] as $n => $band ) {
			$card['bands'][ $n ]['url']   = afoideli_family_media( $band['src'] );
			$card['bands'][ $n ]['path']  = $card['clean'] . '?col=' . rawurlencode( $band['id'] );
			$card['bands'][ $n ]['strip'] = in_array( $band['id'], $strip, true );
		}
		unset( $card['codes'] );
		$cards[ $at ] = $card;
	}
	return $cards;
}

/**
 * Prints some dressed cards (views/tile-category-card.php): the one markup of a card, in every page and later answer.
 *
 * @param array  $cards  afoideli_tiles_dress().
 * @param array  $labels afoideli_tiles_labels().
 * @param bool   $eager  Whether the first picture printed is the page's first (loaded at once).
 * @param string $view   "materials" for the bands, "" for the rooms.
 */
function afoideli_tiles_print_cards( $cards, $labels, $eager = false, $view = '' ) {
	foreach ( $cards as $afoideli_tiles_card ) {
		$afoideli_tiles_l     = $labels;
		$afoideli_tiles_bands = 'materials' === $view && array() !== $afoideli_tiles_card['bands'];
		$afoideli_tiles_eager = $eager && '' !== $afoideli_tiles_card['picture']['url'];
		include get_template_directory() . '/views/tile-category-card.php';
		$eager = $eager && '' === $afoideli_tiles_card['picture']['url'];
	}
}

/**
 * The plugin's filter afoideli_listing_cards_html: the cards the listing route answers, printed by the same template.
 *
 * @param string|null $html  What an earlier family answered.
 * @param array       $cards The cards.
 * @param array       $args  family, lang, sub, kind, filters, offset, term.
 * @return string|null
 */
function afoideli_tiles_cards_html( $html, $cards, $args ) {
	if ( 'collection' !== ( $args['kind'] ?? '' ) ) {
		return $html;
	}
	ob_start();
	afoideli_tiles_print_cards( afoideli_tiles_dress( $cards, (string) $args['lang'] ), afoideli_tiles_labels( (string) $args['lang'] ) );
	return (string) ob_get_clean();
}

/**
 * The requested chooser (D-185, D-221): every group the page offers, together, so that several are chosen at once. Each
 * lists the page's own choices in their order, at most AFOIDELI_TILES_OPTIONS at a time, each with the number of
 * collections it keeps under the rest of the selection, by the listing's one rule (one documented row holds the choices of
 * all groups). A choice that keeps none cannot be ticked; a chosen one stays. The group the address names may be narrowed
 * by its words (`find`) and paged (`offset`). Bounded: one list of choices and one count for each group.
 *
 * @param array $definition The family's definition.
 * @param array $list       afoideli_listing_list().
 * @param array $state      afoideli_tiles_state().
 * @return array<string, array{choices: array, total: int, offset: int, find: string}> By group; empty when none is asked.
 */
function afoideli_tiles_chooser( $definition, $list, $state ) {
	global $wpdb;
	if ( '' === $state['choose'] ) {
		return array();
	}
	$groups = array();
	foreach ( AFOIDELI_TILES_FACETS as $facet ) {
		if ( empty( $list['offered'][ $facet ] ) ) {
			continue;
		}
		$asked  = $facet === $state['choose'];
		$find   = $asked && 'maker' !== $facet ? $state['find'] : '';
		$offset = $asked ? $state['offset'] : 0;
		$chosen = array_flip( $state['filters'][ $facet ] ?? array() );
		$others = array_diff_key( $state['filters'], array( $facet => true ) );
		$all    = afoideli_listing_all_choices( $definition, $list, $facet );
		if ( '' !== $find ) {
			$key = afoideli_listing_term( $definition, $find );
			$all = array_values( array_filter( $all, static fn( $choice ) => isset( $chosen[ $choice['id'] ] ) || ( '' !== $key && str_contains( afoideli_listing_term( $definition, $choice['text'] ), $key ) ) ) );
		}
		$counts = array_column( $all, 'n', 'id' );
		if ( array() !== $others || '' !== $state['term'] ) {
			list( $from, $values ) = afoideli_listing_from( $definition, $list, $state['filters'], $state['term'], $facet );
			// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- built with placeholders and whole numbers only.
			$rows   = $wpdb->get_results( $wpdb->prepare( "SELECT w.choice AS choice, COUNT(DISTINCT s.item_id) AS n {$from} GROUP BY w.choice", $values ) );
			$counts = array();
			foreach ( (array) $rows as $row ) {
				$counts[ (int) $row->choice ] = (int) $row->n;
			}
		}
		$choices = array();
		foreach ( array_slice( $all, $offset, AFOIDELI_TILES_OPTIONS ) as $choice ) {
			$choices[] = array(
				'text'    => $choice['text'],
				'n'       => $counts[ $choice['id'] ] ?? 0,
				'checked' => isset( $chosen[ $choice['id'] ] ),
				'dot'     => 'colour' === $facet ? $choice['sample'] : '',
			);
		}
		$groups[ $facet ] = array(
			'choices' => $choices,
			'total'   => count( $all ),
			'offset'  => $offset,
			'find'    => $find,
		);
	}
	return $groups;
}

/**
 * Everything the template prints. Read from the listing tables: no record is read, and what is read does not grow with
 * the catalogue.
 *
 * @param array  $hit  afoideli_tiles_route().
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_tiles_model( $hit, $lang ) {
	$labels     = afoideli_tiles_labels( $lang );
	$definition = afoideli_family_definition( AFOIDELI_TILES_FAMILY );
	$list       = $hit['list'];
	$state      = $hit['state'];
	$prefix     = 'en' === $lang ? '/en' : '';
	$base       = $prefix . '/categories/' . AFOIDELI_TILES_CATEGORY;
	$look       = null !== $hit['look'] ? $hit['looks'][ $hit['look'] ] : null;
	$path       = null === $look ? $base : $base . '/' . $look['id'];
	$batch      = afoideli_family_batch( AFOIDELI_TILES_FAMILY );
	$later      = (int) $hit['number'] > 1;
	$scope      = (int) ( $list['totals']['collection'] ?? 0 );
	$filtered   = $state['applied'] > 0;

	$number = $later ? (int) $hit['number'] : 1;
	$offset = ( $number - 1 ) * $batch;
	$total  = (int) $state['totals']['collection'];
	$cards  = $total > $offset ? afoideli_listing_slice( $definition, $list, 'collection', $offset, $batch, $state['filters'], $state['term'] ) : array();
	$shown  = array(
		'cards'  => afoideli_tiles_dress( $cards, $lang, $state['exact'] ),
		'total'  => $total,
		'offset' => $offset,
		'number' => $number,
		'next'   => $offset + count( $cards ) < $total ? afoideli_tiles_at( afoideli_family_sequence_path( $path, 'collection', $number + 1 ), afoideli_tiles_query( $state ) ) : '',
	);

	// The line of looks: All, then each look that has a collection in this language, in the tree's order.
	$subs  = afoideli_listing_subs( AFOIDELI_TILES_FAMILY, $lang );
	// A look keeps the selection and the view (D-221); a typed name or code is this page's.
	$keep  = afoideli_tiles_query( $state, array(), array( 'q' ) );
	$hash  = '' !== $keep ? '#browse' : '';
	$looks = array(
		array(
			'id'      => '',
			'label'   => $labels['all'],
			'path'    => afoideli_tiles_at( $base, $keep, $hash ),
			'current' => null === $look,
			'count'   => (int) ( $hit['list']['totals']['collection'] ?? 0 ),
		),
	);
	if ( null !== $look ) {
		$all              = afoideli_listing_list( AFOIDELI_TILES_FAMILY, $lang, '' );
		$looks[0]['count'] = (int) ( $all['totals']['collection'] ?? 0 );
	}
	foreach ( $hit['looks'] as $id => $entry ) {
		if ( empty( $subs[ $id ]['collection'] ) ) {
			continue;
		}
		$looks[] = array(
			'id'      => $id,
			'label'   => $entry['short'],
			'path'    => afoideli_tiles_at( $base . '/' . $id, $keep, $hash ),
			'current' => null !== $look && $look['id'] === $id,
			'count'   => (int) $subs[ $id ]['collection'],
		);
	}

	// The makers of the scope, by name: the directory, the scope sentence and the description.
	$makers = array();
	foreach ( afoideli_listing_all_choices( $definition, $list, 'maker', 200 ) as $maker ) {
		$makers[] = array(
			'name' => $maker['text'],
			'path' => '' !== $maker['sample'] ? $prefix . '/brands/' . $maker['sample'] : '',
		);
	}
	usort( $makers, static fn( $a, $b ) => afoideli_listing_compare( $a['name'], $b['name'], $lang ) );

	// The words of the selection, for the applied choices and their links.
	$applied = array();
	if ( '' !== $state['q'] ) {
		$applied[] = array(
			'text' => $state['q'],
			'path' => afoideli_tiles_at( $path, afoideli_tiles_query( $state, array(), array( 'q' ) ), '#browse' ),
		);
	}
	foreach ( AFOIDELI_TILES_FACETS as $facet ) {
		foreach ( $state['words'][ $facet ] ?? array() as $text ) {
			$applied[] = array(
				'text' => $text,
				'path' => afoideli_tiles_at( $path, afoideli_tiles_query( $state, array(), array( $facet . '=' . $text ) ), '#browse' ),
			);
		}
	}

	// The two views (D-221): each a link that keeps the selection.
	$views = array();
	foreach ( array( 'spaces' => array(), 'materials' => array( 'view' => 'materials' ) ) as $name => $with ) {
		$views[ $name ] = array(
			'path'    => afoideli_tiles_at( $path, afoideli_tiles_query( $state, $with, array( 'view' ) ), '#browse' ),
			'current' => ( 'materials' === $name ) === ( 'materials' === $state['view'] ),
		);
	}

	$status = afoideli_family_count( $labels, 'coll', (int) $state['totals']['collection'] );
	return array(
		'lang'     => $lang,
		'langs'    => $hit['langs'],
		'labels'   => $labels,
		'name'     => $hit['category']->name,
		'look'     => null === $look ? null : array(
			'id'   => $look['id'],
			'name' => $look['name'],
		),
		'base'     => $base,
		'path'     => $path,
		'view'     => $hit['view'],
		'number'   => (int) $hit['number'],
		'here'     => afoideli_family_sequence_path( $path, $hit['view'], (int) $hit['number'] ),
		'other'    => $hit['other'],
		'home'     => array(
			'label' => afoideli_word( $lang, 'site.common.home', 'en' === $lang ? 'Home' : 'Αρχική' ),
			'path'  => '' === $prefix ? '/' : '/en',
		),
		'trail'    => afoideli_word( $lang, 'site.shell.breadcrumb', 'en' === $lang ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' ),
		'looks'    => $looks,
		'scope'    => $scope,
		'shown'    => $shown,
		'state'    => $state,
		'filtered' => $filtered,
		'applied'  => $applied,
		'status'   => $status,
		'clean'    => afoideli_tiles_at( $path, '' !== $state['view'] ? 'view=' . $state['view'] : '', '#browse' ),
		'deck'     => afoideli_tiles_deck( $hit, $lang ),
		'views'    => $views,
		'offered'  => array_values( array_filter( AFOIDELI_TILES_FACETS, static fn( $facet ) => ! empty( $list['offered'][ $facet ] ) ) ),
		'chooser'  => afoideli_tiles_chooser( $definition, $list, $state ),
		'makers'   => $makers,
		'batch'    => $batch,
		'assist'   => afoideli_family_assist( $lang ),
	);
}

/**
 * The opener's draw, printed beside the rooms it draws from, so that it runs before any photograph is asked for (D-221):
 * up to four different collections without repetition, the last visit's opener left out of the first place where another
 * room exists. Going back or forward restores the deck and the photograph the visitor left (`history.state`), and the
 * other language opens on the same rooms (`sessionStorage`, written as its link is followed). Only the first photograph is
 * put in the page; the page's script (assets/js/tile-category.js) makes the others with the same function. The page itself
 * is the same for every visitor, so a page cache may keep it. An opener that says `data-order` shows its rooms as they
 * stand, all of them, from the first (accessories, D-229).
 *
 * @return string JavaScript.
 */
function afoideli_tiles_draw_script() {
	return <<<'JS'
(() => {
const here = document.currentScript, box = here.parentElement, pool = JSON.parse(here.previousElementSibling.textContent);
const store = (area, key, value) => { try { const s = window[area]; if (value === undefined) return s.getItem(key); if (value === null) s.removeItem(key); else s.setItem(key, value); } catch { return null; } };
const read = text => { try { return JSON.parse(text); } catch { return null; } };
const type = performance.getEntriesByType("navigation")[0]?.type;
const carried = read(store("sessionStorage", "afd.tiles.deck"));
store("sessionStorage", "afd.tiles.deck", null);
let deck = [], at = 0;
if (type === "back_forward" && history.state?.tiles?.deck?.length) ({ deck, at } = history.state.tiles);
else if (carried?.path === location.pathname && type === "navigate") {
  deck = carried.ids.map(id => pool.find(room => room.id === id)).filter(Boolean);
  at = Math.max(0, deck.findIndex(room => room.id === carried.ids[carried.at]));
}
if (!deck.length && "order" in box.dataset) deck = pool.slice();
if (!deck.length) {
  const left = pool.slice(), last = store("localStorage", "afd.tiles.opener");
  while (left.length && deck.length < 4) {
    const from = deck.length || left.length < 2 ? left : left.filter(room => room.id !== last);
    const room = from[Math.floor(Math.random() * from.length)];
    deck.push(room);
    left.splice(left.indexOf(room), 1);
  }
  store("localStorage", "afd.tiles.opener", deck[0].id);
}
const make = (room, first) => {
  const link = document.createElement("a"), img = document.createElement("img"), credit = document.createElement("span"), name = document.createElement("b"), rule = document.createElement("i"), maker = document.createElement("span");
  link.className = "tl-room"; link.href = room.href;
  img.alt = room.alt; img.width = room.width; img.height = room.height; img.decoding = "async";
  if (first) img.fetchPriority = "high";
  if (room.at) img.style.objectPosition = room.at;
  if (room.srcset) { img.sizes = box.dataset.sizes; img.srcset = room.srcset; }
  img.src = room.src;
  credit.className = "tl-credit"; name.textContent = room.name; maker.textContent = room.maker; rule.setAttribute("aria-hidden", "true");
  credit.append(name, " ", rule, maker); link.append(img, credit);
  return link;
};
const room = make(deck[at], true);
room.dataset.current = room.dataset.first = "";
box.querySelector(".tl-steps").before(room);
if (deck.length > 1) {
  box.querySelector(".tl-steps").hidden = false;
  box.querySelector(".tl-at").textContent = "0" + (at + 1);
  box.querySelector(".tl-all").textContent = "0" + deck.length;
  box.style.setProperty("--rooms", deck.length);
  box.style.setProperty("--at", at);
}
box.afdRooms = { deck, at, make };
})();
JS;
}

/**
 * What this page's card pictures ask for (D-221): two columns to 1,050 px and three from there, in the page's own margins.
 *
 * @return string
 */
function afoideli_tiles_card_sizes() {
	return '(max-width: 760px) calc(50vw - 26px), (max-width: 1050px) calc(45.65vw - 7px), 29.6vw';
}

/**
 * What the opener's photograph asks for: it covers a frame as wide as the window and, on a phone, higher than the
 * photograph would be at that width, so that its height decides.
 *
 * @return string
 */
function afoideli_tiles_room_sizes() {
	return '(max-width: 760px) max(100vw, 78vh), max(100vw, 90vh)';
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * What a catalogue category's card picture asks for (D-121; the tiles' own cards are afoideli_tiles_card_sizes() since
 * D-221): the `sizes` of the cards at the number of columns the page opens with, as the
 * grid draws them for each width of the screen (2 below 761 px, 3 to 1,050, 4 from 1,051), measured in Chrome from 320
 * to 1,920 px on /categories/tiles/ (docs/locks/tile-category.md, part 4). A card made larger by the visitor's choice
 * of fewer columns is lazy, and a browser that knows a lazy picture's laid-out width (`sizes="auto"`) asks for that.
 * The first card's is the head's preload's too.
 *
 * @return string
 */
function afoideli_tiles_sizes() {
	return '(max-width: 459px) calc(50vw - 26px), (max-width: 760px) calc(45.65vw - 6px), (max-width: 1050px) calc(30.43vw - 11px), (max-width: 1560px) calc(22.825vw - 15px), 341px';
}

/**
 * The page's heading as one line: «Πλακάκια», or «Πλακάκια · Όψη terracotta» on a look's page.
 *
 * @param array $model afoideli_tiles_model().
 * @return string
 */
function afoideli_tiles_heading( $model ) {
	return null === $model['look'] ? $model['name'] : $model['name'] . ' · ' . $model['look']['name'];
}

/**
 * The scope's sentence for screen readers (D-185): «148 συλλογές από 6 εργοστάσια.», the unfiltered
 * counts of the page, whatever the selection.
 *
 * @param array $model afoideli_tiles_model().
 * @return string
 */
function afoideli_tiles_scope_sentence( $model ) {
	$labels = $model['labels'];
	return afoideli_family_count( $labels, 'coll', $model['scope'] ) . ' ' . $labels['from'] . ' ' . afoideli_family_count( $labels, 'makers', count( $model['makers'] ) ) . '.';
}

/**
 * The page's description, from what the page holds: its heading, the count of its collections and its makers. «Πλακάκια:
 * 148 συλλογές των Ceramica Sant'Agostino, Florim, Kronos, Mutina, Provenza και WOW Design.» A later
 * page of a sequence says which page it is.
 *
 * @param array $model afoideli_tiles_model().
 * @return string
 */
function afoideli_tiles_description( $model ) {
	$labels = $model['labels'];
	$text   = sprintf( $labels['description'], afoideli_tiles_heading( $model ), afoideli_family_count( $labels, 'coll', $model['scope'] ), afoideli_family_series( array_column( $model['makers'], 'name' ), $labels['and'] ) );
	return $model['number'] > 1 ? $text . ' ' . afoideli_tiles_page_words( $model ) . '.' : $text;
}

/**
 * The words that tell a later page of a sequence from the first: «Συλλογές, σελίδα 2».
 *
 * @param array $model afoideli_tiles_model().
 * @return string
 */
function afoideli_tiles_page_words( $model ) {
	$labels = $model['labels'];
	return $labels['collections'] . ', ' . sprintf( $labels['page'], $model['number'] );
}

/**
 * The page's head (inc/head.php prints it): title, description, canonical, the other language, Open Graph, preloads,
 * `noindex` and the JSON-LD. Each page of a sequence is its own page: its own canonical address and title, and the same
 * page of the other language where that language's sequence is as long (D-103). The canonical is the path alone: a
 * query, a chooser or a fragment never has its own (D-185, 2).
 *
 * @param array $model afoideli_tiles_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_tiles_head( $model, $frame ) {
	$title       = ( null === $model['look'] ? '' : $model['look']['name'] . ' · ' ) . $model['name'] . ( $model['number'] > 1 ? ' · ' . afoideli_tiles_page_words( $model ) : '' ) . ' · ' . $model['labels']['business'];
	$description = afoideli_tiles_description( $model );

	// The social picture: the first card's, which does not change with the day. It is the first picture shown, and
	// preloaded, only where the page opens on its heading and shows rooms: an opener's photograph is drawn by the script.
	$picture = null;
	foreach ( $model['shown']['cards'] as $card ) {
		if ( '' !== $card['picture']['url'] ) {
			$picture = $card['picture'];
			break;
		}
	}
	$first = array() === $model['deck'] && ( '' === $model['state']['view'] || array() === ( $model['shown']['cards'][0]['bands'] ?? array() ) ) ? $picture : null;
	$el    = '/categories/' . AFOIDELI_TILES_CATEGORY . ( null === $model['look'] ? '' : '/' . $model['look']['id'] );
	return afoideli_family_head(
		$frame,
		array(
			'title'         => $title,
			'description'   => $description,
			'path'          => $model['here'],
			'alternates'    => afoideli_family_alternates(
				array(
					'el' => afoideli_family_sequence_path( $el, $model['view'], $model['number'] ),
					'en' => afoideli_family_sequence_path( '/en' . $el, $model['view'], $model['number'] ),
				),
				afoideli_family_sequence_langs( $model, $model['view'] )
			),
			'picture'       => $picture,
			'og'            => 'list',
			'preload'       => null !== $first ? $first['url'] : null,
			'preload_width' => null !== $first ? $first['width'] : 0,
			'preload_sizes' => afoideli_tiles_card_sizes(),
			'priority'      => true,
			'ld'            => static function ( $description, $canonical, $picture ) use ( $model ) {
				return afoideli_tiles_structured_data( $model, $description, $canonical, $picture );
			},
		)
	);
}

/**
 * The structured data: a CollectionPage whose main entity is the list of the collections this page shows, each by its
 * maker, name and clean address and its place in the whole list, and a BreadcrumbList matching the trail. Nothing sold: no Product, Offer, price,
 * availability, rating, GTIN or code (D-097, D-185).
 *
 * @param array      $model       afoideli_tiles_model().
 * @param string     $description The page's description.
 * @param string     $canonical   The page's address.
 * @param array|null $picture     The social picture.
 * @return array
 */
function afoideli_tiles_structured_data( $model, $description, $canonical, $picture ) {
	$page = array(
		'@type'       => 'CollectionPage',
		'@id'         => $canonical . '#page',
		'url'         => $canonical,
		'name'        => afoideli_tiles_heading( $model ),
		'description' => $description,
		'inLanguage'  => $model['lang'],
		'breadcrumb'  => array( '@id' => $canonical . '#breadcrumb' ),
	);
	if ( null !== $picture ) {
		$page['image'] = $picture['url'];
	}
	$collections = $model['shown'];
	if ( array() !== $collections['cards'] ) {
		$collections['cards'] = array_map(
			static function ( $card ) {
				$card['path'] = $card['clean'];
				return $card;
			},
			$collections['cards']
		);
		$page['mainEntity']   = afoideli_family_collection_list( $collections );
	}
	$crumbs = array(
		$model['home'],
		array(
			'label' => $model['name'],
			'path'  => $model['base'],
		),
	);
	if ( null !== $model['look'] ) {
		$crumbs[] = array(
			'label' => $model['look']['name'],
			'path'  => $model['path'],
		);
	}
	return afoideli_family_graph( array( $page, afoideli_family_breadcrumb( $crumbs, $canonical ) ) );
}
