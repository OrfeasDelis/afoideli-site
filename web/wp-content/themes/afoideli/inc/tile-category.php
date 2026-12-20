<?php
/**
 * The tiles category page family, v2 (docs/design/pages/TILE_CATEGORY.md, "v2 (D-185)"): /categories/tiles/ and
 * /en/categories/tiles/, and one page for each look of the category that has a collection, /categories/tiles/<look>/,
 * drawn from the listing tables of the collections and products whose category is tiles. Every tile collection and
 * product the plugin holds is on it, and a look added to content/taxonomy/categories.json gets its page with its first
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
 * `size`), the view (`view=products`) and the requested chooser (`choose`, `find`, `offset`) are read from the address,
 * resolved against the page's own lists of choices, and printed as HTML: every result, chooser and later page works
 * without script, and the script fetches the same addresses. The canonical keeps the path only. An exact article code
 * takes precedence over a name (D-185, 3).
 *
 * The head tags are the theme's, as for the tile collection (D-031): built here and printed by inc/head.php.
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

/**
 * The family's interface words, from the specification's "Labels" tables (v1 and v2). Content never comes from here.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_tiles_labels( $lang ) {
	$el = array(
		'looks'          => 'Πλακάκια ανά όψη',
		'all'            => 'Όλα',
		'all_looks'      => 'Όλες οι όψεις',
		'larger'         => 'Μεγαλύτερες κάρτες',
		'smaller'        => 'Μικρότερες κάρτες',
		'columns'        => 'Στήλες',
		'views'          => 'Προβολή καταλόγου',
		'views_help'     => 'Δείτε τα πλακάκια σε χώρους στις Συλλογές. Στα Προϊόντα θα βρείτε ντεκόρ, ψηφίδες και μεμονωμένα τεμάχια.',
		'collections'    => 'Συλλογές',
		'products'       => 'Προϊόντα',
		'filters'        => 'Φίλτρα',
		'query'          => 'Όνομα ή κωδικός',
		'search'         => 'Αναζήτηση',
		'search_options' => 'Αναζήτηση στις επιλογές',
		'previous'       => 'Προηγούμενες',
		'more_options'   => 'Επόμενες επιλογές',
		'clear'          => 'Καθαρισμός',
		'remove'         => 'Αφαίρεση',
		'apply'          => 'Εμφάνιση',
		'close'          => 'Κλείσιμο',
		'no_options'     => 'Δεν βρέθηκαν επιλογές.',
		'empty'          => 'Δεν βρέθηκαν αποτελέσματα για αυτές τις επιλογές.',
		'more_c'         => 'Περισσότερες συλλογές',
		'more_p'         => 'Περισσότερα προϊόντα',
		'of'             => 'από',
		'from'           => 'από',
		'products_one'   => '%d προϊόν',
		'products_other' => '%d προϊόντα',
		'coll_one'       => '%d συλλογή',
		'coll_other'     => '%d συλλογές',
		'makers_one'     => '%d εργοστάσιο',
		'makers_other'   => '%d εργοστάσια',
		'description'    => '%1$s: %2$s των %3$s.',
		'and'            => 'και',
		'pending'        => 'Εικόνα σε αναμονή',
		'page'           => 'σελίδα %d',
		'failed'         => 'Η φόρτωση δεν ολοκληρώθηκε. Δοκιμάστε ξανά.',
		'retry'          => 'Ξανά',
		'save'           => 'Προσθήκη στη λίστα επιλογών',
		'brands'         => 'Εργοστάσια',
		'board'          => 'Προσθήκη σε πίνακα',
		'board_a'        => 'Πίνακας Α',
		'board_b'        => 'Πίνακας Β',
		'added'          => 'Προστέθηκε στον πίνακα',
		'full'           => 'Ο πίνακας είναι γεμάτος.',
		'business'       => 'Αφοί Δελή',
	);
	$en = array(
		'looks'          => 'Tiles by look',
		'all'            => 'All',
		'all_looks'      => 'All looks',
		'larger'         => 'Larger cards',
		'smaller'        => 'Smaller cards',
		'columns'        => 'Columns',
		'views'          => 'Catalogue view',
		'views_help'     => 'Browse Collections to see tiles in rooms. Open Products for decors, mosaics and individual pieces.',
		'collections'    => 'Collections',
		'products'       => 'Products',
		'filters'        => 'Filters',
		'query'          => 'Name or code',
		'search'         => 'Search',
		'search_options' => 'Search options',
		'previous'       => 'Previous',
		'more_options'   => 'More options',
		'clear'          => 'Clear all',
		'remove'         => 'Remove',
		'apply'          => 'Show results',
		'close'          => 'Close',
		'no_options'     => 'No options found.',
		'empty'          => 'No results for this selection.',
		'more_c'         => 'More collections',
		'more_p'         => 'More products',
		'of'             => 'of',
		'from'           => 'from',
		'products_one'   => '%d product',
		'products_other' => '%d products',
		'coll_one'       => '%d collection',
		'coll_other'     => '%d collections',
		'makers_one'     => '%d brand',
		'makers_other'   => '%d brands',
		'description'    => '%1$s: %2$s by %3$s.',
		'and'            => 'and',
		'pending'        => 'Image pending',
		'page'           => 'page %d',
		'failed'         => 'Could not load results. Please try again.',
		'retry'          => 'Retry',
		'save'           => 'Add to shortlist',
		'brands'         => 'Brands',
		'board'          => 'Add to board',
		'board_a'        => 'Board A',
		'board_b'        => 'Board B',
		'added'          => 'Added to board',
		'full'           => 'This board is full.',
		'business'       => 'Afoi Deli',
	);
	$labels = 'en' === $lang ? $en : $el;
	// The names of the filter groups are the listing mapping's, written once (the plugin's
	// inc/listing/families/tile-category.php).
	$definition = afoideli_family_definition( AFOIDELI_TILES_FAMILY );
	foreach ( AFOIDELI_TILES_FACETS as $facet ) {
		$labels[ $facet ] = (string) ( $definition['facets'][ $facet ]['label'][ 'en' === $lang ? 'en' : 'el' ] ?? $facet );
	}
	// The site's own words where the theme already has them.
	$labels['save']    = afoideli_word( $lang, 'ds.save', $labels['save'] );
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
 * language; the path is /categories/tiles or /categories/tiles/<look>, alone or followed by a page of one of its two
 * sequences (…/page/<n> for the collections, …/products/page/<n> for the products, n from 2); the category (and the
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
	if ( ! preg_match( '#^/categories/' . AFOIDELI_TILES_CATEGORY . '(?:/(?!(?:page|products|collections)(?:/|$))(' . $slug . '))?(?:/(products))?(?:/page/([1-9][0-9]{0,4}))?$#', (string) $request['key'], $match ) ) {
		return null;
	}
	$lang = (string) $request['lang'];
	$look = isset( $match[1] ) && '' !== $match[1] ? $match[1] : null;
	$view = isset( $match[2] ) && '' !== $match[2] ? 'product' : 'collection';
	$page = isset( $match[3] ) && '' !== $match[3] ? (int) $match[3] : 1;
	// The first page of a sequence has one address, the page's own.
	if ( ( isset( $match[3] ) && 1 === $page ) || ( 'product' === $view && ! isset( $match[3] ) ) ) {
		return null;
	}
	$key = $lang . ':' . ( $look ?? '' ) . ':' . $view . ':' . $page;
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

// ------------------------------------------------------------------------------------------------- the address

/**
 * What the address asks of the page (D-185, 2): the text typed, the choices of each group by their words, resolved to
 * the page's own choices (words the page does not hold, or a group it does not offer, are ignored), the view, and the
 * requested chooser. Whether the text is an exact article code is decided here: a code any card of the page prints
 * whole is one, and it then takes precedence over a name (D-185, 3). The totals are the selection's.
 *
 * @param array  $list afoideli_listing_list().
 * @param string $lang "el" or "en".
 * @return array{q: string, term: string, exact: string, words: array, filters: array, applied: int, view: string, choose: string, find: string, offset: int, totals: array}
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

	$scope = (int) ( $list['totals']['product'] ?? 0 );
	$want  = (string) ( $asked['view'][0] ?? '' );
	$view  = $scope > 0 && ( ( 'products' === $want && ( '' === $q || $totals['product'] > 0 ) ) || ( 0 === $totals['collection'] && $totals['product'] > 0 ) ) ? 'product' : 'collection';

	$choose = (string) ( $asked['choose'][0] ?? '' );
	$choose = in_array( $choose, AFOIDELI_TILES_FACETS, true ) && ! empty( $list['offered'][ $choose ] ) ? $choose : '';

	$states[ $list['id'] ] = array(
		'q'       => $q,
		'term'    => $term,
		'exact'   => $exact,
		'words'   => $words,
		'filters' => $filters,
		'applied' => array_sum( array_map( 'count', $words ) ) + ( '' !== $q ? 1 : 0 ),
		'view'    => $view,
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
 * The query of an address that keeps the page's selection, in the proposal's order (view, q, the groups), with some
 * keys added or left out.
 *
 * @param array $state afoideli_tiles_state().
 * @param array $with  Extra key → value pairs, appended in order.
 * @param array $skip  Keys to leave out ("view", "q", or "<group>=<words>" for one choice).
 * @return string The query, without "?"; "" for none.
 */
function afoideli_tiles_query( $state, $with = array(), $skip = array() ) {
	$pairs = array();
	if ( 'product' === $state['view'] && ! in_array( 'view', $skip, true ) ) {
		$pairs[] = array( 'view', 'products' );
	}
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
 * as before.
 *
 * @param array $hit     afoideli_tiles_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_tiles_page( $hit, $request ) {
	return afoideli_family_page(
		AFOIDELI_TILES_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit ) {
			$model = afoideli_tiles_model( $hit, $lang );
			return array(
				'main'    => afoideli_family_view( 'tile-category', array( 'afoideli_tiles' => $model ) ),
				'head'    => afoideli_tiles_head( $model, $frame ),
				'islands' => new \stdClass(),
			);
		}
	);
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
 * Some cards of the listing tables made ready to print: each with its address, its picture, its words and, for a
 * product, the finish its picture shows (for «Add to board»).
 *
 * - An exact code (D-185, 3): the card shows the row the code names («Sabbia · Grana · 60x120 cm · 781549») and links to
 *   it: a collection's `?col=&sur=&cod=#sizes`, a product's `?cod=#sheet`, with that finish's own photograph where the
 *   record has one.
 * - Exactly one colour chosen (the v1 rule, D-103): a product whose finishes have photographs shows the first one of
 *   that colour the chosen surfaces and sizes allow; the address names an article (?cod=) only where exactly one row is
 *   left.
 *
 * @param array  $cards   Cards of afoideli_listing_slice().
 * @param string $kind    "collection" or "product".
 * @param string $lang    "el" or "en".
 * @param array  $filters The chosen ids by group; empty on a page as first sent.
 * @param array  $list    afoideli_listing_list() of the page.
 * @param string $exact   afoideli_ltiles_code_key() of an exact code, or "".
 * @return array
 */
function afoideli_tiles_dress( $cards, $kind, $lang, $filters, $list, $exact = '' ) {
	$prefix = 'en' === $lang ? '/en' : '';
	$tone   = '' === $exact && 1 === count( $filters['colour'] ?? array() ) ? (int) $filters['colour'][0] : 0;
	$chosen = array();
	$words  = array();
	if ( 'product' === $kind && 0 !== $tone ) {
		$surfaces = array_flip( $filters['surface'] ?? array() );
		$sizes    = array_flip( $filters['size'] ?? array() );
		$wanted   = array();
		foreach ( $cards as $at => $card ) {
			if ( empty( $card['photos'] ) || '' === $card['picture']['src'] ) {
				continue;
			}
			$options = array();
			foreach ( $card['photos'] as $photo ) {
				if ( (int) $photo[0] === $tone && ( ! $photo[3] || array() === $surfaces || isset( $surfaces[ (int) $photo[3] ] ) ) && ( ! $photo[4] || array() === $sizes || isset( $sizes[ (int) $photo[4] ] ) ) ) {
					$options[] = $photo;
				}
			}
			$shown = null;
			foreach ( $options as $photo ) {
				if ( is_string( $photo[1] ) && '' !== $photo[1] ) {
					$shown = $photo;
					break;
				}
			}
			$chosen[ $at ] = array( $options, $shown );
			if ( null !== $shown && $shown[3] && ! empty( $list['offered']['surface'] ) ) {
				$wanted[ (int) $shown[3] ] = true;
			}
		}
		$definition = afoideli_family_definition( AFOIDELI_TILES_FAMILY );
		if ( null !== $definition ) {
			$ask = array( 'colour' => array( $tone ) );
			$own = array_values( array_unique( array_merge( array_keys( $wanted ), $filters['surface'] ?? array() ) ) );
			if ( array() !== $own ) {
				$ask['surface'] = $own;
			}
			if ( ! empty( $filters['size'] ) ) {
				$ask['size'] = $filters['size'];
			}
			$words = afoideli_listing_choice_words( $definition, $list, $ask );
		}
	}
	foreach ( $cards as $at => $card ) {
		$card['kind']           = $kind;
		$card['path']           = $prefix . ( 'product' === $kind ? '/products/' : '/collections/' ) . $card['slug'];
		$card['clean']          = $card['path'];
		$card['picture']['url'] = afoideli_family_media( $card['picture']['src'] );
		$card['code']           = '';
		$card['tone']           = '';
		$card['finish']         = 'product' === $kind ? (string) ( $card['finish'] ?? '' ) : '';
		$row                    = '' !== $exact ? ( $card['codes'][ $exact ] ?? null ) : null;
		if ( 'collection' === $kind && is_array( $row ) ) {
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
		} elseif ( 'product' === $kind && is_array( $row ) ) {
			$card['path']  .= '?cod=' . rawurlencode( $row[6] ) . '#sheet';
			$card['code']   = implode( ' · ', array_filter( array( $row[1], $row[2], $row[6] ), 'strlen' ) );
			$card['finish'] = $row[0];
			$card['tone']   = $row[1];
			$card['type']   = implode( ' · ', array_filter( array( (string) ( $card['piece'] ?? '' ), $row[3], $row[4] ), 'strlen' ) );
			if ( '' !== $row[5] && '' !== $card['picture']['src'] ) {
				$card['picture'] = array(
					'src'      => $row[5],
					'url'      => afoideli_family_media( $row[5] ),
					'width'    => 0,
					'height'   => 0,
					'alt'      => implode( ' · ', array_filter( array( $card['name'], $row[1], $row[2] ), 'strlen' ) ),
					'position' => '',
					'finish'   => true,
				);
			} elseif ( ! empty( $card['photos'] ) ) {
				// Other finishes have photographs of their own; this one has none.
				$card['picture']['url'] = '';
				$card['finish']         = '';
			}
		}
		if ( 'product' === $kind && 0 !== $tone && ! is_array( $row ) ) {
			// One colour chosen (the proposal's rule): the card names the article of the colour in the chosen surfaces
			// and sizes where exactly one is left, with that row's size and thickness.
			$rows = afoideli_tiles_rows_of( $card['codes'] ?? array(), $words, $filters, $tone, $lang );
			if ( 1 === count( array_unique( array_column( $rows, 6 ) ) ) ) {
				$one          = $rows[0];
				$card['code'] = implode( ' · ', array_filter( array( $one[1], $one[2], $one[6] ), 'strlen' ) );
				$card['type'] = implode( ' · ', array_filter( array( (string) ( $card['piece'] ?? '' ), $one[3], $one[4] ), 'strlen' ) );
				$card['path'] .= '?cod=' . rawurlencode( $one[6] ) . '#sheet';
				$card['finish'] = '' !== $card['finish'] ? $card['finish'] : $one[0];
				$card['tone']   = $one[1];
			}
		}
		if ( ! is_array( $row ) && isset( $chosen[ $at ] ) ) {
			list( , $shown ) = $chosen[ $at ];
			if ( null === $shown ) {
				// This model has photographs of other finishes only.
				$card['picture']['url'] = '';
				$card['finish']         = '';
			} else {
				$card['picture']['url'] = afoideli_family_media( $shown[1] );
				$card['picture']['alt'] = implode( ' · ', array_filter( array( $card['name'], $words['colour'][ $tone ] ?? '', $shown[3] ? ( $words['surface'][ (int) $shown[3] ] ?? '' ) : '' ), 'strlen' ) );
				// The photograph of a finish is not the card picture's file: its size is not the card's.
				$card['picture']['width']    = 0;
				$card['picture']['height']   = 0;
				$card['picture']['position'] = '';
				$card['picture']['finish']   = true;
				$card['finish']              = (string) ( $shown[5] ?? '' );
				$card['tone']                = (string) ( $words['colour'][ $tone ] ?? '' );
			}
		}
		if ( 'product' === $kind ) {
			list( $card['name'], $card['type'] ) = afoideli_tiles_card_terms( $card['name'], $card['type'], $lang );
			$card['collection'] = str_starts_with( (string) $card['line'], $card['brand']['name'] . ' · ' ) ? substr( (string) $card['line'], strlen( $card['brand']['name'] . ' · ' ) ) : '';
		}
		$card['brand']['path'] = $prefix . '/brands/' . $card['brand']['id'];
		unset( $card['photos'], $card['codes'] );
		$cards[ $at ] = $card;
	}
	return $cards;
}

/**
 * The articles of a product card that a single chosen colour leaves, with the chosen surfaces and sizes: the rows of the
 * card's codes (afoideli_ltiles_product_codes()) whose colour, surface and size are those words. Compared as the page's
 * choices compare them (case and spaces aside; a size by its choice's key).
 *
 * @param array  $codes   The card's codes.
 * @param array  $words   afoideli_listing_choice_words() of the chosen colour, surfaces and sizes.
 * @param array  $filters The chosen ids by group.
 * @param int    $tone    The chosen colour's id.
 * @param string $lang    "el" or "en".
 * @return array<int, array> The rows, in the record's order.
 */
function afoideli_tiles_rows_of( $codes, $words, $filters, $tone, $lang ) {
	$colour   = afoideli_listing_value_key( (string) ( $words['colour'][ $tone ] ?? '' ) );
	$surfaces = array();
	foreach ( $filters['surface'] ?? array() as $id ) {
		$surfaces[ afoideli_listing_value_key( (string) ( $words['surface'][ $id ] ?? '' ) ) ] = true;
	}
	$sizes = array();
	foreach ( $filters['size'] ?? array() as $id ) {
		$size = afoideli_ltiles_size( (string) ( $words['size'][ $id ] ?? '' ), $lang );
		if ( null !== $size ) {
			$sizes[ $size[0] ] = true;
		}
	}
	$rows = array();
	foreach ( $codes as $row ) {
		if ( '' === $colour || afoideli_listing_value_key( (string) $row[1] ) !== $colour ) {
			continue;
		}
		if ( array() !== $surfaces && ! isset( $surfaces[ afoideli_listing_value_key( (string) $row[2] ) ] ) ) {
			continue;
		}
		$size = afoideli_ltiles_size( (string) $row[3], $lang );
		if ( array() !== $sizes && ( null === $size || ! isset( $sizes[ $size[0] ] ) ) ) {
			continue;
		}
		$rows[] = $row;
	}
	return $rows;
}

/**
 * Prints some dressed cards (views/tile-category-card.php): the one markup of a card, in every page and later answer.
 *
 * @param array $cards  afoideli_tiles_dress().
 * @param array $labels afoideli_tiles_labels().
 * @param bool  $eager  Whether the first picture printed is the page's first (loaded at once).
 */
function afoideli_tiles_print_cards( $cards, $labels, $eager = false ) {
	foreach ( $cards as $afoideli_tiles_card ) {
		$afoideli_tiles_l     = $labels;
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
	unset( $html );
	$list = afoideli_listing_list( AFOIDELI_TILES_FAMILY, (string) $args['lang'], (string) $args['sub'] );
	if ( null === $list ) {
		return '';
	}
	ob_start();
	afoideli_tiles_print_cards( afoideli_tiles_dress( $cards, (string) $args['kind'], (string) $args['lang'], (array) $args['filters'], $list ), afoideli_tiles_labels( (string) $args['lang'] ) );
	return (string) ob_get_clean();
}

/**
 * The requested chooser (D-185; the notes' §2.4 and §2.7): the group's choices the rest of the selection leaves
 * possible (and the chosen ones), narrowed by the words typed over them, 48 at a time, each with the number of distinct
 * cards of both lists it keeps and a colour's sample. Bounded: one page of choices and one count of those choices.
 *
 * @param array $definition The family's definition.
 * @param array $list       afoideli_listing_list().
 * @param array $state      afoideli_tiles_state().
 * @return array{facet: string, choices: array, total: int, offset: int}|null
 */
function afoideli_tiles_chooser( $definition, $list, $state ) {
	global $wpdb;
	$facet = $state['choose'];
	if ( '' === $facet ) {
		return null;
	}
	$find   = 'maker' === $facet ? '' : $state['find'];
	$found  = afoideli_listing_choices( $definition, $list, $facet, $state['filters'], $state['term'], $find, $state['offset'], AFOIDELI_TILES_OPTIONS );
	$counts = array();
	$ids    = array_map( static fn( $choice ) => (int) $choice['id'], $found['choices'] );
	if ( array() !== $ids ) {
		list( $from, $values ) = afoideli_listing_from( $definition, $list, $state['filters'], $state['term'], $facet );
		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- built with placeholders and whole numbers only.
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT w.choice AS choice, COUNT(DISTINCT s.item_id) AS n {$from} AND w.choice IN (" . implode( ',', $ids ) . ') GROUP BY w.choice', $values ) );
		foreach ( (array) $rows as $row ) {
			$counts[ (int) $row->choice ] = (int) $row->n;
		}
	}
	$chosen  = array_flip( $state['filters'][ $facet ] ?? array() );
	$choices = array();
	foreach ( $found['choices'] as $choice ) {
		$choices[] = array(
			'text'    => $choice['text'],
			'n'       => $counts[ (int) $choice['id'] ] ?? 0,
			'checked' => isset( $chosen[ (int) $choice['id'] ] ),
			'sample'  => 'colour' === $facet && '' !== (string) $choice['sample'] ? afoideli_family_media( (string) $choice['sample'] ) : '',
		);
	}
	return array(
		'facet'   => $facet,
		'choices' => $choices,
		'total'   => (int) $found['total'],
		'offset'  => $state['offset'],
		'find'    => $find,
	);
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
	// On a later page the address names the view; on the first the selection does.
	$active = $later ? $hit['view'] : $state['view'];
	$scope  = array(
		'collection' => (int) ( $list['totals']['collection'] ?? 0 ),
		'product'    => (int) ( $list['totals']['product'] ?? 0 ),
	);
	$filtered = $state['applied'] > 0;

	// The two lists: a later page holds only the list its address names.
	$views = array();
	foreach ( array( 'collection', 'product' ) as $view ) {
		if ( ( $later && $view !== $hit['view'] ) || ( 'product' === $view && 0 === $scope['product'] ) ) {
			continue;
		}
		$number = $later ? (int) $hit['number'] : 1;
		$offset = ( $number - 1 ) * $batch;
		$total  = (int) $state['totals'][ $view ];
		$cards  = $total > $offset ? afoideli_listing_slice( $definition, $list, $view, $offset, $batch, $state['filters'], $state['term'] ) : array();
		$next   = $offset + count( $cards ) < $total ? afoideli_tiles_at( afoideli_family_sequence_path( $path, $view, $number + 1 ), afoideli_tiles_query( $state, array(), array( 'view' ) ) ) : '';
		$views[ $view ] = array(
			'cards'  => afoideli_tiles_dress( $cards, $view, $lang, $state['filters'], $list, $state['exact'] ),
			'total'  => $total,
			'offset' => $offset,
			'number' => $number,
			'next'   => $next,
		);
	}

	// The line of looks: All, then each look that has a collection in this language, in the tree's order.
	$subs  = afoideli_listing_subs( AFOIDELI_TILES_FAMILY, $lang );
	$looks = array(
		array(
			'id'      => '',
			'label'   => $labels['all'],
			'path'    => $base,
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
			'path'    => $base . '/' . $id,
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
			'path' => afoideli_tiles_at( $path, afoideli_tiles_query( $state, array(), array( 'q' ) ), '#results' ),
		);
	}
	foreach ( AFOIDELI_TILES_FACETS as $facet ) {
		foreach ( $state['words'][ $facet ] ?? array() as $text ) {
			$applied[] = array(
				'text' => $text,
				'path' => afoideli_tiles_at( $path, afoideli_tiles_query( $state, array(), array( $facet . '=' . $text ) ), '#results' ),
			);
		}
	}

	$status = afoideli_family_count( $labels, 'coll', (int) $state['totals']['collection'] );
	if ( $scope['product'] > 0 ) {
		$status .= ' · ' . afoideli_family_count( $labels, 'products', (int) $state['totals']['product'] );
	}

	$first = $views['collection']['cards'][0] ?? null;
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
		'active'   => $active,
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
		'views'    => $views,
		'state'    => $state,
		'filtered' => $filtered,
		'applied'  => $applied,
		'status'   => $status,
		'clean'    => afoideli_tiles_at( $path, 'product' === $active ? 'view=products' : '', '#results' ),
		'offered'  => array_values( array_filter( AFOIDELI_TILES_FACETS, static fn( $facet ) => ! empty( $list['offered'][ $facet ] ) ) ),
		'chooser'  => afoideli_tiles_chooser( $definition, $list, $state ),
		'makers'   => $makers,
		'batch'    => $batch,
		'first'    => $first,
		'assist'   => afoideli_family_assist( $lang ),
		'boards'   => $prefix . '/moodboards',
	);
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * What a card's picture asks for (D-121): the `sizes` of the cards at the number of columns the page opens with, as the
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
 * The scope's sentence for screen readers (D-185): «148 συλλογές και 357 προϊόντα από 6 εργοστάσια.», the unfiltered
 * counts of the page, whatever the selection.
 *
 * @param array $model afoideli_tiles_model().
 * @return string
 */
function afoideli_tiles_scope_sentence( $model ) {
	$labels = $model['labels'];
	$counts = array( afoideli_family_count( $labels, 'coll', $model['scope']['collection'] ) );
	if ( $model['scope']['product'] > 0 ) {
		$counts[] = afoideli_family_count( $labels, 'products', $model['scope']['product'] );
	}
	return afoideli_family_series( $counts, $labels['and'] ) . ' ' . $labels['from'] . ' ' . afoideli_family_count( $labels, 'makers', count( $model['makers'] ) ) . '.';
}

/**
 * The page's description, from what the page holds: its heading, the counts of its two lists and its makers. «Πλακάκια:
 * 148 συλλογές και 357 προϊόντα των Ceramica Sant'Agostino, Florim, Kronos, Mutina, Provenza και WOW Design.» A later
 * page of a sequence says which page it is.
 *
 * @param array $model afoideli_tiles_model().
 * @return string
 */
function afoideli_tiles_description( $model ) {
	$labels = $model['labels'];
	$counts = array( afoideli_family_count( $labels, 'coll', $model['scope']['collection'] ) );
	if ( $model['scope']['product'] > 0 ) {
		$counts[] = afoideli_family_count( $labels, 'products', $model['scope']['product'] );
	}
	$text = sprintf( $labels['description'], afoideli_tiles_heading( $model ), afoideli_family_series( $counts, $labels['and'] ), afoideli_family_series( array_column( $model['makers'], 'name' ), $labels['and'] ) );
	return $model['number'] > 1 ? $text . ' ' . afoideli_tiles_page_words( $model ) . '.' : $text;
}

/**
 * The words that tell a later page of a sequence from the first: «Συλλογές, σελίδα 2», «Products, page 3».
 *
 * @param array $model afoideli_tiles_model().
 * @return string
 */
function afoideli_tiles_page_words( $model ) {
	$labels = $model['labels'];
	return $labels[ 'product' === $model['view'] ? 'products' : 'collections' ] . ', ' . sprintf( $labels['page'], $model['number'] );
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

	// The social picture, and the first picture the page shows: the first card's of the list it opens on.
	$picture = null;
	foreach ( $model['views'][ $model['active'] ]['cards'] ?? array() as $card ) {
		if ( '' !== $card['picture']['url'] ) {
			$picture = $card['picture'];
			break;
		}
	}
	$el = '/categories/' . AFOIDELI_TILES_CATEGORY . ( null === $model['look'] ? '' : '/' . $model['look']['id'] );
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
			'preload'       => null !== $picture ? $picture['url'] : null,
			'preload_width' => null !== $picture ? $picture['width'] : 0,
			'preload_sizes' => afoideli_tiles_sizes(),
			'priority'      => true,
			'ld'            => static function ( $description, $canonical, $picture ) use ( $model ) {
				return afoideli_tiles_structured_data( $model, $description, $canonical, $picture );
			},
		)
	);
}

/**
 * The structured data: a CollectionPage whose main entity is the list of the collections this page shows, each by its
 * maker, name and clean address and its place in the whole list, and a BreadcrumbList matching the trail. No list where
 * the page shows no collection link (a later page of the products). Nothing sold: no Product, Offer, price,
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
	$collections = $model['views']['collection'] ?? null;
	if ( null !== $collections && array() !== $collections['cards'] ) {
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

// ------------------------------------------------------------------------------------------------- Add to board (v2)

/**
 * Whether this page is a tiles category page that offers «Add to board» (D-185, 4): the Moodboards build of the
 * language exists. The action is the board dialog's own (assets/js/tile-category.js), on the Moodboards selection route
 * (D-160); the store and the route's settings are those inc/moodboards.php gives the product pages, so nothing of the
 * Moodboards lock changes.
 *
 * @param array|null $record The page record.
 * @return bool
 */
function afoideli_tiles_board_here( $record = null ) {
	$record = null === $record ? afoideli_page() : $record;
	return is_array( $record ) && AFOIDELI_TILES_FAMILY === ( $record['family'] ?? null ) && function_exists( 'afoideli_moodboards_build' ) && function_exists( 'afoideli_mbpage_add_words' ) && afoideli_moodboards_build( (string) ( $record['lang'] ?? 'el' ) ) > 0;
}

/**
 * The boards' storage on those pages, after the family's own script.
 *
 * @param string[]   $files  The page's scripts.
 * @param array|null $record The page record.
 * @return string[]
 */
function afoideli_tiles_board_scripts( $files, $record ) {
	if ( afoideli_tiles_board_here( $record ) ) {
		$files[] = 'assets/js/moodboards-store.js';
	}
	return $files;
}
add_filter( 'afoideli_page_scripts', 'afoideli_tiles_board_scripts', 30, 2 );

/**
 * What the action reads: the Moodboards words, the route, the build, the board's address.
 *
 * @param array $config The config.
 * @return array
 */
function afoideli_tiles_board_config( $config ) {
	if ( afoideli_tiles_board_here() ) {
		$lang                 = afoideli_lang();
		$config['moodboards'] = array(
			'lang'  => $lang,
			'build' => afoideli_moodboards_build( $lang ),
			'route' => rest_url( 'afd/v1/moodboards/selection' ),
			'board' => afoideli_url( ( 'en' === $lang ? '/en' : '' ) . '/moodboards' ),
			'words' => afoideli_mbpage_add_words( $lang ),
		);
	}
	return $config;
}
add_filter( 'afoideli_config', 'afoideli_tiles_board_config' );
