<?php
/**
 * The taps category page family (docs/design/pages/TAP_CATEGORY.md): /categories/taps/ and /en/categories/taps/, drawn
 * from the records of the collections and products whose category is taps, and the later pages of its two lists,
 * /categories/taps/page/<n>/ for the collections and /categories/taps/products/page/<n>/ for the products (D-106).
 *
 * How it joins the theme: as the tile collection does (D-030). The router asks the filter afoideli_family_route after
 * the tile collection and before the pack, and afoideli_tcat_family_route() answers it; this file builds a page record
 * of the shape of a page of the pack (key, lang, head, css, pre, main, post, islands) and the router hands it to
 * views/pack-page.php. The frame is the language's /__frame from the pack; `main` is views/tap-category.php; the
 * assistance band under the lists is the one the pack's own page of this category carries (afoideli_tcat_assist()).
 * With the plugin inactive, its listing tables not built, or no term of the category in the language asked, nothing
 * here answers and the pack's page stays.
 *
 * What the page lists is read from the shared listing system (D-103, D-104): the family's mapping in the plugin,
 * inc/listing/families/tap-category.php, holds the rules of the cards, the filters, the search and the order, run once
 * at import. A request reads the page's totals, a bounded batch of each list and the short lists of makers and uses;
 * no record is read. A card's markup is views/tap-category-card.php, printed in the first HTML and in every later
 * answer of the listing route.
 *
 * The head tags are the theme's, as for the tile collection (D-031): title, description, canonical, alternates, Open
 * Graph, robots and the JSON-LD are built here and printed by inc/head.php.
 *
 * Nothing here writes to the database.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it. */
const AFOIDELI_TCAT_FAMILY = 'tap-category';

/** The category this family draws: an id of content/taxonomy/categories.json, not a record. */
const AFOIDELI_TCAT_CATEGORY = 'taps';

/** The most makers and uses the page prints whole: short lists by nature, bounded here all the same. */
const AFOIDELI_TCAT_SHORT_LIST = 60;

/**
 * The family's interface words, from the specification's "Labels" table. Content never comes from here. The names of
 * the filter groups are the listing mapping's, written once; a use's word is its choice's.
 *
 * @param string $lang "el" or "en".
 * @return array<string, mixed>
 */
function afoideli_tcat_labels( $lang ) {
	$el = array(
		'intro'          => 'Οι Αφοί Δελή παρουσιάζουν συλλογές μπάνιου των %s.',
		'and'            => 'και',
		'views'          => 'Προβολή καταλόγου',
		'collections'    => 'Συλλογές',
		'products'       => 'Προϊόντα',
		'filters'        => 'Φίλτρα',
		'all'            => 'Όλες οι συλλογές',
		'reference'      => 'Κωδικός ή φινίρισμα',
		'example'        => 'π.χ. %s',
		'apply'          => 'Εμφάνιση',
		'clear'          => 'Καθαρισμός',
		'remove'         => 'Αφαίρεση',
		'more'           => 'Περισσότερα προϊόντα',
		'more_c'         => 'Περισσότερες συλλογές',
		'of'             => 'από',
		'projection'     => 'Προβολή',
		'options_one'    => '%d επιλογή',
		'options_other'  => '%d επιλογές',
		'finishes_one'   => '%s φινίρισμα',
		'finishes_other' => '%s φινιρίσματα',
		'products_one'   => '%d προϊόν',
		'products_other' => '%d προϊόντα',
		'empty'          => 'Δεν βρέθηκαν αποτελέσματα. Αφαιρέστε ένα φίλτρο ή αλλάξτε τον κωδικό.',
		'unassigned'     => 'Τα προϊόντα που βρέθηκαν δεν ανήκουν σε συλλογή.',
		'see_products'   => 'Δείτε τα προϊόντα',
		'pending'        => 'Εικόνα σε αναμονή',
		'page'           => 'σελίδα %d',
		'failed'         => 'Η φόρτωση δεν ολοκληρώθηκε. Δοκιμάστε ξανά.',
		'save'           => 'Προσθήκη στη λίστα επιλογών',
		'business'       => 'Αφοί Δελή',
	);
	$en = array(
		'intro'          => 'Explore bathroom fittings by %s at Afoi Deli.',
		'and'            => 'and',
		'views'          => 'Catalogue view',
		'collections'    => 'Collections',
		'products'       => 'Products',
		'filters'        => 'Filters',
		'all'            => 'All collections',
		'reference'      => 'Code or finish',
		'example'        => 'e.g. %s',
		'apply'          => 'Show results',
		'clear'          => 'Clear all',
		'remove'         => 'Remove',
		'more'           => 'More products',
		'more_c'         => 'More collections',
		'of'             => 'of',
		'projection'     => 'Projection',
		'options_one'    => '%d option',
		'options_other'  => '%d options',
		'finishes_one'   => '%s finish',
		'finishes_other' => '%s finishes',
		'products_one'   => '%d product',
		'products_other' => '%d products',
		'empty'          => 'No matches. Remove a filter or change the code.',
		'unassigned'     => 'The matching products are listed individually.',
		'see_products'   => 'View products',
		'pending'        => 'Image pending',
		'page'           => 'page %d',
		'failed'         => 'Loading did not finish. Try again.',
		'save'           => 'Add to shortlist',
		'business'       => 'Afoi Deli',
	);
	$labels = 'en' === $lang ? $en : $el;
	// The names of the filter groups: the listing mapping's (the plugin's inc/listing/families/tap-category.php).
	$definition = afoideli_tcat_definition();
	foreach ( array(
		'brand'      => 'maker',
		'collection' => 'set',
		'uses'       => 'use',
	) as $key => $facet ) {
		$labels[ $key ] = (string) ( $definition['facets'][ $facet ]['label'][ 'en' === $lang ? 'en' : 'el' ] ?? $facet );
	}
	// The site's own words where the theme already has them.
	$labels['save']    = afoideli_word( $lang, 'ds.save', $labels['save'] );
	$labels['pending'] = afoideli_word( $lang, 'ds.imagePending', $labels['pending'] );
	return $labels;
}

/**
 * A count with its word: «42 προϊόντα», «1 προϊόν».
 *
 * @param array  $labels afoideli_tcat_labels().
 * @param string $key    "products", "options".
 * @param int    $count  The count.
 * @return string
 */
function afoideli_tcat_count( $labels, $key, $count ) {
	return sprintf( 1 === $count ? $labels[ $key . '_one' ] : $labels[ $key . '_other' ], $count );
}

// ------------------------------------------------------------------------------------------------- the listing

/**
 * The family's listing definition (the plugin's inc/listing/families/tap-category.php), or null without the plugin.
 *
 * @return array|null
 */
function afoideli_tcat_definition() {
	return function_exists( 'afoideli_listing_family' ) ? afoideli_listing_family( AFOIDELI_TCAT_FAMILY ) : null;
}

/**
 * How many cards of a list the first HTML and each later request hold: the page type's `batch` of the budgets file.
 *
 * @return int
 */
function afoideli_tcat_batch() {
	return afoideli_listing_budget( AFOIDELI_TCAT_FAMILY, 'batch', 24 );
}

/**
 * The small facts a choice carries in its sample (the mapping's afoideli_ltaps_sample()), or an empty array.
 *
 * @param string $sample A choice's sample.
 * @return array
 */
function afoideli_tcat_sample( $sample ) {
	$facts = '' !== (string) $sample ? json_decode( (string) $sample, true ) : null;
	return is_array( $facts ) ? $facts : array();
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * The category's term in a language, or null: the term of afd_category the importer wrote for the category's id.
 *
 * @param string $lang "el" or "en".
 * @return WP_Term|null
 */
function afoideli_tcat_term( $lang ) {
	static $found = array();
	if ( array_key_exists( $lang, $found ) ) {
		return $found[ $lang ];
	}
	$found[ $lang ] = null;
	if ( ! taxonomy_exists( 'afd_category' ) ) {
		return null;
	}
	$terms          = get_terms(
		array(
			'taxonomy'   => 'afd_category',
			'hide_empty' => false,
			'number'     => 1,
			'lang'       => '',
			'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'   => '_afd_uid',
					'value' => AFOIDELI_TCAT_CATEGORY,
				),
				array(
					'key'   => '_afd_lang',
					'value' => $lang,
				),
			),
		)
	);
	$found[ $lang ] = is_array( $terms ) && isset( $terms[0] ) && $terms[0] instanceof WP_Term ? $terms[0] : null;
	return $found[ $lang ];
}

/**
 * The page a request asks for, or null: the plugin is active and its listing tables hold the family in the request's
 * language; the path is /categories/taps, alone or followed by a later page of one of its two lists (…/page/<n> for
 * the collections, …/products/page/<n> for the products, n from 2); the category has a term in the language; and the
 * page of the list exists. Nothing here reads a record.
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ term, list, langs, view, number, other ].
 */
function afoideli_tcat_route( $request ) {
	static $hits = array();
	if ( ! function_exists( 'afoideli_listing_list' ) || ! is_array( $request ) || ! isset( $request['key'], $request['lang'] ) ) {
		return null;
	}
	if ( ! preg_match( '#^/categories/' . AFOIDELI_TCAT_CATEGORY . '(?:/(products))?(?:/page/([1-9][0-9]{0,4}))?$#', (string) $request['key'], $match ) ) {
		return null;
	}
	$lang   = (string) $request['lang'];
	$view   = isset( $match[1] ) && '' !== $match[1] ? 'product' : 'collection';
	$number = isset( $match[2] ) && '' !== $match[2] ? (int) $match[2] : 1;
	// The first page of a list has one address, the page's own.
	if ( ( isset( $match[2] ) && 1 === $number ) || ( 'product' === $view && ! isset( $match[2] ) ) ) {
		return null;
	}
	$key = $lang . ':' . $view . ':' . $number;
	if ( array_key_exists( $key, $hits ) ) {
		return $hits[ $key ];
	}
	$hits[ $key ] = null;
	$list         = afoideli_listing_list( AFOIDELI_TCAT_FAMILY, $lang );
	$term         = afoideli_tcat_term( $lang );
	if ( null === $list || null === $term ) {
		return null;
	}
	if ( $number > 1 && ( $number - 1 ) * afoideli_tcat_batch() >= (int) ( $list['totals'][ $view ] ?? 0 ) ) {
		return null;
	}
	// The other language: its term and its list.
	$langs = array( $lang );
	$other = 'el' === $lang ? 'en' : 'el';
	$there = afoideli_listing_list( AFOIDELI_TCAT_FAMILY, $other );
	if ( null !== $there && null !== afoideli_tcat_term( $other ) ) {
		$langs[] = $other;
	}
	sort( $langs );
	$hits[ $key ] = array(
		'term'   => $term,
		'list'   => $list,
		'langs'  => $langs,
		'view'   => $view,
		'number' => $number,
		'other'  => $there,
	);
	return $hits[ $key ];
}

/**
 * WordPress's request filter for an address of the family that names no page (past the end of a list, or the first
 * page under a second address): its 404 and nothing else WordPress read from the address, so that WordPress's own
 * paged archive of the term does not answer it.
 *
 * @param array $vars The query variables WordPress parsed.
 * @return array
 */
function afoideli_tcat_not_found( $vars ) {
	return array( 'error' => '404' ) + array_intersect_key( (array) $vars, array( 'lang' => true ) );
}

/**
 * The router's filter afoideli_family_route (inc/router.php): the taps category where no family before it answered.
 *
 * @param array|null $family  What an earlier family answered, or null.
 * @param array      $request afoideli_current_request().
 * @return array|null
 */
function afoideli_tcat_family_route( $family, $request ) {
	if ( null !== $family ) {
		return $family;
	}
	$hit = afoideli_tcat_route( $request );
	if ( null === $hit ) {
		if ( function_exists( 'afoideli_listing_list' ) && is_array( $request ) && preg_match( '#^/categories/' . AFOIDELI_TCAT_CATEGORY . '(?:/products(?:/page/[0-9]+)?|/page/[0-9]+)$#', (string) ( $request['key'] ?? '' ) ) ) {
			add_filter( 'request', 'afoideli_tcat_not_found' );
		}
		return null;
	}
	return array_merge( $hit, array( 'page' => 'afoideli_tcat_page' ) );
}
add_filter( 'afoideli_family_route', 'afoideli_tcat_family_route', 10, 2 );

// ------------------------------------------------------------------------------------------------- the page

/**
 * Hooks the router calls: the page record of the category, of the shape of a page of the pack. Null when the frame of
 * the language cannot be read: the router then goes on as before.
 *
 * @param array $hit     afoideli_tcat_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_tcat_page( $hit, $request ) {
	$lang  = $request['lang'];
	$frame = afoideli_pack_page( $lang, '/__frame' );
	if ( null === $frame ) {
		return null;
	}
	$model = afoideli_tcat_model( $hit, $lang );

	ob_start();
	afoideli_tcat_print_main( $model );
	$main = (string) ob_get_clean();

	return array(
		'key'     => $request['key'],
		'lang'    => $lang,
		'status'  => 200,
		'head'    => afoideli_tcat_head( $model, $frame ),
		'css'     => $frame['css'],
		'pre'     => $frame['pre'],
		'main'    => $main,
		'post'    => $frame['post'],
		'islands' => (object) $model['islands'],
		'family'  => AFOIDELI_TCAT_FAMILY,
	);
}

/**
 * Prints the page's main element from its model (views/tap-category.php).
 *
 * @param array $model afoideli_tcat_model().
 */
function afoideli_tcat_print_main( $model ) {
	$afoideli_tcat = $model;
	include get_template_directory() . '/views/tap-category.php';
}

/**
 * The site path of a page of one of the two lists: the page's own path for the first, then …/page/<n> for the
 * collections and …/products/page/<n> for the products.
 *
 * @param string $path   The page's path: /categories/taps, with /en in front in English.
 * @param string $view   "collection" or "product".
 * @param int    $number The page of the list, from 1.
 * @return string
 */
function afoideli_tcat_sequence_path( $path, $view, $number ) {
	if ( $number <= 1 ) {
		return $path;
	}
	return $path . ( 'product' === $view ? '/products' : '' ) . '/page/' . $number;
}

/**
 * Some cards of the listing tables made ready to print: each with its address, its picture's address, its facts in
 * words and what the save toggle keeps. Under a selection a collection card carries `_n`, how many of its products
 * match: its first fact then reads «N από M προϊόντα» where only some do (the approved script's rule, now the
 * server's).
 *
 * @param array  $cards Cards of afoideli_listing_slice().
 * @param string $kind  "collection" or "product".
 * @param string $lang  "el" or "en".
 * @return array
 */
function afoideli_tcat_dress( $cards, $kind, $lang ) {
	$labels = afoideli_tcat_labels( $lang );
	$prefix = 'en' === $lang ? '/en' : '';
	foreach ( $cards as $at => $card ) {
		$card['kind']           = $kind;
		$card['path']           = $prefix . ( 'product' === $kind ? '/products/' : '/collections/' ) . $card['slug'];
		$card['picture']['url'] = afoideli_tc_media( $card['picture']['src'] );
		if ( 'collection' === $kind ) {
			$total = (int) $card['count'];
			$first = afoideli_tcat_count( $labels, 'products', $total );
			$n     = (int) ( $card['_n'] ?? 0 );
			$facts = array( $n > 0 && $n < $total ? $n . ' ' . $labels['of'] . ' ' . $first : $first );
			if ( '' !== $card['finishes'] ) {
				$facts[] = sprintf( '1' === $card['finishes'] ? $labels['finishes_one'] : $labels['finishes_other'], $card['finishes'] );
			} elseif ( '' !== $card['designer'] ) {
				$facts[] = $card['designer'];
			}
			$card['facts'] = $facts;
			$name          = $card['name'];
		} else {
			$facts = array();
			if ( '' !== $card['reach'] ) {
				$facts[] = $labels['projection'] . ' ' . $card['reach'];
			}
			if ( $card['options'] > 0 ) {
				$facts[] = afoideli_tcat_count( $labels, 'options', (int) $card['options'] );
			}
			$card['facts'] = $facts;
			$name          = $card['reference'];
		}
		$card['saved'] = array(
			'item' => array(
				'id'    => $card['id'],
				'kind'  => 'product' === $kind ? 'model' : 'collection',
				'name'  => $name,
				'brand' => $card['brand']['name'],
				'href'  => $card['path'],
				'image' => '' !== $card['picture']['url'] ? $card['picture']['url'] : null,
			),
		);
		$cards[ $at ]  = $card;
	}
	return $cards;
}

/**
 * Prints some dressed cards (views/tap-category-card.php): the one markup of a card, in the first HTML and in every
 * later answer. Each card's save toggle names its place in the list of save toggles given, from $first on.
 *
 * @param array $cards  afoideli_tcat_dress().
 * @param array $labels afoideli_tcat_labels().
 * @param int   $first  The index of the first card's save toggle.
 * @param bool  $eager  Whether the first picture printed is the page's first (loaded at once).
 */
function afoideli_tcat_print_cards( $cards, $labels, $first, $eager = false ) {
	foreach ( $cards as $index => $afoideli_tcat_card ) {
		$afoideli_tcat_l     = $labels;
		$afoideli_tcat_eager = $eager && '' !== $afoideli_tcat_card['picture']['url'];
		$afoideli_tcat_save  = $first + $index;
		include get_template_directory() . '/views/tap-category-card.php';
		$eager = $eager && '' === $afoideli_tcat_card['picture']['url'];
	}
}

/**
 * The plugin's filter afoideli_listing_cards_html: the cards a page's script asks for after the first HTML, printed by
 * the same template, followed by the props of their save toggles in a JSON block (`tcat-saves`) that the script reads:
 * a card fetched later has no place in the page's islands.
 *
 * @param string|null $html  What an earlier family answered.
 * @param array       $cards The cards.
 * @param array       $args  family, lang, sub, kind, filters, offset.
 * @return string|null
 */
function afoideli_tcat_cards_html( $html, $cards, $args ) {
	if ( AFOIDELI_TCAT_FAMILY !== ( $args['family'] ?? null ) ) {
		return $html;
	}
	$lang  = (string) $args['lang'];
	$cards = afoideli_tcat_dress( $cards, (string) $args['kind'], $lang );
	ob_start();
	afoideli_tcat_print_cards( $cards, afoideli_tcat_labels( $lang ), 0 );
	$json = wp_json_encode( array_column( $cards, 'saved' ), AFOIDELI_JSON_FLAGS );
	echo '<script type="application/json" class="tcat-saves">' . ( false === $json ? '[]' : $json ) . '</script>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON with its tags escaped.
	return (string) ob_get_clean();
}
add_filter( 'afoideli_listing_cards_html', 'afoideli_tcat_cards_html', 10, 3 );

/**
 * The makers of the page, by name: each with its choice's id, its record's id and, where its brand's term exists in the
 * language, the path of its page. One query for the terms of all of them.
 *
 * @param array  $choices afoideli_listing_all_choices() of the group `maker`.
 * @param string $lang    "el" or "en".
 * @return array<int, array{choice: int, id: string, name: string, path: string|null}>
 */
function afoideli_tcat_makers( $choices, $lang ) {
	$makers = array();
	foreach ( $choices as $choice ) {
		$facts    = afoideli_tcat_sample( $choice['sample'] );
		$makers[] = array(
			'choice' => (int) $choice['id'],
			'id'     => (string) ( $facts['id'] ?? '' ),
			'slug'   => (string) ( $facts['slug'] ?? '' ),
			'name'   => (string) $choice['text'],
			'path'   => null,
		);
	}
	$ids = array_values( array_filter( array_column( $makers, 'id' ), 'strlen' ) );
	if ( array() === $ids || ! taxonomy_exists( 'afd_brand' ) ) {
		return $makers;
	}
	// A brand is a term of afd_brand, not a post: its page is linked where the term exists in the language.
	$terms = get_terms(
		array(
			'taxonomy'   => 'afd_brand',
			'hide_empty' => false,
			'lang'       => '',
			'number'     => count( $ids ),
			'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => '_afd_uid',
					'value'   => $ids,
					'compare' => 'IN',
				),
				array(
					'key'   => '_afd_lang',
					'value' => $lang,
				),
			),
		)
	);
	$there = array();
	foreach ( is_array( $terms ) ? $terms : array() as $term ) {
		if ( $term instanceof WP_Term ) {
			$there[ (string) get_term_meta( $term->term_id, '_afd_uid', true ) ] = true;
		}
	}
	$prefix = 'en' === $lang ? '/en' : '';
	foreach ( $makers as $at => $maker ) {
		if ( '' !== $maker['slug'] && isset( $there[ $maker['id'] ] ) ) {
			$makers[ $at ]['path'] = $prefix . '/brands/' . $maker['slug'];
		}
	}
	return $makers;
}

/**
 * Everything the template prints: the page's totals, the makers, the shortcuts by use, which filters the page offers
 * and the first batch of each of its two lists (or the page of a list the address asks for). Read from the listing
 * tables: no record is read, and what is read does not grow with the catalogue.
 *
 * @param array  $hit  afoideli_tcat_route().
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_tcat_model( $hit, $lang ) {
	$labels     = afoideli_tcat_labels( $lang );
	$definition = afoideli_tcat_definition();
	$list       = $hit['list'];
	$prefix     = 'en' === $lang ? '/en' : '';
	$path       = $prefix . '/categories/' . AFOIDELI_TCAT_CATEGORY;
	$batch      = afoideli_tcat_batch();

	// The two lists: each from its first card, but the one whose page the address names.
	$views = array();
	foreach ( array( 'collection', 'product' ) as $view ) {
		$total          = (int) ( $list['totals'][ $view ] ?? 0 );
		$number         = $view === $hit['view'] ? (int) $hit['number'] : 1;
		$offset         = ( $number - 1 ) * $batch;
		$cards          = $total > 0 ? afoideli_listing_slice( $definition, $list, $view, $offset, $batch ) : array();
		$views[ $view ] = array(
			'cards'  => afoideli_tcat_dress( $cards, $view, $lang ),
			'total'  => $total,
			'offset' => $offset,
			'number' => $number,
			'next'   => $offset + count( $cards ) < $total ? afoideli_tcat_sequence_path( $path, $view, $number + 1 ) : '',
		);
	}

	$makers = afoideli_tcat_makers( afoideli_listing_all_choices( $definition, $list, 'maker', AFOIDELI_TCAT_SHORT_LIST ), $lang );

	// The shortcuts: each use some product names, in the given order, with the picture the import chose for it.
	$uses = array();
	foreach ( afoideli_listing_all_choices( $definition, $list, 'use', AFOIDELI_TCAT_SHORT_LIST ) as $choice ) {
		$facts   = afoideli_tcat_sample( $choice['sample'] );
		$picture = is_array( $facts['picture'] ?? null ) ? $facts['picture'] : null;
		$uses[]  = array(
			'id'      => (string) ( $facts['use'] ?? '' ),
			'choice'  => (int) $choice['id'],
			'label'   => (string) $choice['text'],
			'picture' => null === $picture || '' === (string) ( $picture['src'] ?? '' ) ? null : array(
				'url'      => afoideli_tc_media( (string) $picture['src'] ),
				'width'    => (int) ( $picture['width'] ?? 0 ),
				'height'   => (int) ( $picture['height'] ?? 0 ),
				'alt'      => '',
				'position' => (string) ( $picture['position'] ?? '' ),
			),
		);
	}

	// The field's example: the reference of the products' first card.
	$first = $views['product']['cards'][0] ?? null;
	if ( 1 !== $views['product']['number'] && $views['product']['total'] > 0 ) {
		$first = afoideli_tcat_dress( afoideli_listing_slice( $definition, $list, 'product', 0, 1 ), 'product', $lang )[0] ?? null;
	}

	$model = array(
		'lang'    => $lang,
		'langs'   => $hit['langs'],
		'labels'  => $labels,
		'name'    => $hit['term']->name,
		'path'    => $path,
		'view'    => $hit['view'],
		'number'  => (int) $hit['number'],
		'here'    => afoideli_tcat_sequence_path( $path, $hit['view'], (int) $hit['number'] ),
		'other'   => $hit['other'],
		'batch'   => $batch,
		'home'    => array(
			'label' => afoideli_word( $lang, 'site.common.home', 'en' === $lang ? 'Home' : 'Αρχική' ),
			'path'  => '' === $prefix ? '/' : '/en',
		),
		'trail'   => afoideli_word( $lang, 'site.shell.breadcrumb', 'en' === $lang ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' ),
		'brands'  => $makers,
		'intro'   => array() !== $makers ? $labels['intro'] : '',
		'uses'    => $uses,
		'offered' => $list['offered'],
		'views'   => $views,
		'listing' => array(
			'url'   => rest_url( 'afd/v1/listing/' . AFOIDELI_TCAT_FAMILY ),
			'build' => (int) $list['build'],
		),
		'example' => null !== $first ? sprintf( $labels['example'], $first['reference'] ) : '',
		'assist'  => afoideli_tcat_assist( $lang ),
	);

	// The save toggles of the cards this page prints, in the order they stand: the collections, then the products.
	$saves = array_merge( array_column( $views['collection']['cards'], 'saved' ), array_column( $views['product']['cards'], 'saved' ) );
	$model['islands'] = array() !== $saves ? array( 'SaveToggle' => $saves ) : array();
	return $model;
}

/**
 * The sentence under the h1, without its links: «Οι Αφοί Δελή παρουσιάζουν συλλογές μπάνιου των Fantini, Fima, Treemme
 * και Zucchetti.» "" when the page lists no maker.
 *
 * @param array $model afoideli_tcat_model().
 * @return string
 */
function afoideli_tcat_intro_text( $model ) {
	if ( '' === $model['intro'] ) {
		return '';
	}
	return sprintf( $model['intro'], afoideli_tcat_series( array_column( $model['brands'], 'name' ), $model['labels'] ) );
}

/**
 * A list joined as a sentence: "a, b και c" / "a, b and c". The items are given as they are to print.
 *
 * @param string[] $items  The items.
 * @param array    $labels afoideli_tcat_labels().
 * @return string
 */
function afoideli_tcat_series( $items, $labels ) {
	$items = array_values( $items );
	if ( count( $items ) < 2 ) {
		return implode( '', $items );
	}
	$last = array_pop( $items );
	return implode( ', ', $items ) . ' ' . $labels['and'] . ' ' . $last;
}

/**
 * The assistance band under the lists, as the pack's own page of this category carries it: its title and sentence are
 * the site's settings (`assist.title`, `assist.body`), which the pack holds and WordPress does not import. At the
 * production stage a line that is still «[PLACEHOLDER] …» is left out (docs/rules/content.md). The link to the contact
 * page is the site's own words.
 *
 * @param string $lang "el" or "en".
 * @return array{title: string, body: string, action: string, path: string}
 */
function afoideli_tcat_assist( $lang ) {
	$band = array(
		'title'  => '',
		'body'   => '',
		'action' => afoideli_word( $lang, 'ds.book', 'en' === $lang ? 'Book a visit' : 'Κλείστε ραντεβού' ),
		'path'   => 'en' === $lang ? '/en/contact' : '/contact',
	);
	$page = afoideli_pack_page( $lang, '/categories/' . AFOIDELI_TCAT_CATEGORY );
	$main = is_array( $page ) && is_string( $page['main'] ?? null ) ? $page['main'] : '';
	if ( preg_match( '#<aside class="ad-assist"\s*>(.*?)</aside\s*>#s', $main, $aside ) ) {
		$plain = static function ( $html ) {
			return trim( html_entity_decode( wp_strip_all_tags( (string) $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		};
		if ( preg_match( '#<h2[^>]*>(.*?)</h2\s*>#s', $aside[1], $match ) ) {
			$band['title'] = $plain( $match[1] );
		}
		if ( preg_match( '#<p[^>]*>(.*?)</p\s*>#s', $aside[1], $match ) ) {
			$band['body'] = $plain( $match[1] );
		}
	}
	if ( 'production' === afoideli_stage() ) {
		foreach ( array( 'title', 'body' ) as $key ) {
			if ( str_starts_with( $band[ $key ], '[PLACEHOLDER]' ) ) {
				$band[ $key ] = '';
			}
		}
	}
	return $band;
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * The words that tell a later page of a list from the first: «Συλλογές, σελίδα 2», «Products, page 3».
 *
 * @param array $model afoideli_tcat_model().
 * @return string
 */
function afoideli_tcat_page_words( $model ) {
	$labels = $model['labels'];
	return $labels[ 'product' === $model['view'] ? 'products' : 'collections' ] . ', ' . sprintf( $labels['page'], $model['number'] );
}

/**
 * The page's head, of the shape of a pack page's (inc/head.php prints it): title, description, canonical, the other
 * language, Open Graph, preloads, `noindex` and `ld` (the JSON-LD), as the tile collection's (D-031). Each page of a
 * list is its own page: its own canonical address, its own title, and the same page of the other language where that
 * language's list is as long (D-103, D-106).
 *
 * @param array $model afoideli_tcat_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_tcat_head( $model, $frame ) {
	$labels      = $model['labels'];
	$later       = $model['number'] > 1;
	$title       = $model['name'] . ( $later ? ' · ' . afoideli_tcat_page_words( $model ) : '' ) . ' · ' . $labels['business'];
	$description = afoideli_tcat_intro_text( $model );
	if ( $later && '' !== $description ) {
		$description .= ' ' . afoideli_tcat_page_words( $model ) . '.';
	}

	$el    = '/categories/' . AFOIDELI_TCAT_CATEGORY;
	$there = is_array( $model['other'] ) ? (int) ( $model['other']['totals'][ $model['view'] ] ?? 0 ) : 0;
	$both  = count( $model['langs'] ) > 1 && ( ! $later || ( $model['number'] - 1 ) * $model['batch'] < $there );
	$paths = array(
		'el' => afoideli_tcat_sequence_path( $el, $model['view'], $model['number'] ),
		'en' => afoideli_tcat_sequence_path( '/en' . $el, $model['view'], $model['number'] ),
	);
	$alternates = $both ? $paths : array( $model['lang'] => $paths[ $model['lang'] ] );
	if ( isset( $alternates['el'] ) && count( $alternates ) > 1 ) {
		$alternates['x-default'] = $alternates['el'];
	}

	$canonical = afoideli_url( $model['here'] );
	$og        = array(
		'og:type'  => 'website',
		'og:title' => $title,
		'og:url'   => $canonical,
	);
	if ( '' !== $description ) {
		$og['og:description'] = $description;
	}
	// The social picture: the first collection's card, the first picture the page shows.
	$picture = null;
	foreach ( $model['views']['collection']['cards'] as $collection ) {
		if ( '' !== $collection['picture']['url'] ) {
			$picture = $collection['picture'];
			break;
		}
	}
	if ( null !== $picture ) {
		$og['og:image'] = $picture['url'];
		if ( $picture['width'] > 0 && $picture['height'] > 0 ) {
			$og['og:image:width']  = (string) $picture['width'];
			$og['og:image:height'] = (string) $picture['height'];
		}
		if ( '' !== $picture['alt'] ) {
			$og['og:image:alt'] = $picture['alt'];
		}
	}

	$preload = is_array( $frame['head']['preload'] ?? null ) ? $frame['head']['preload'] : array();
	if ( null !== $picture ) {
		$preload[] = array(
			'as'   => 'image',
			'href' => $picture['url'],
		);
	}

	return array(
		'title'       => $title,
		'description' => $description,
		'canonical'   => $model['here'],
		'alternates'  => $alternates,
		'og'          => $og,
		'preload'     => $preload,
		'noindex'     => 'production' !== afoideli_stage(),
		'ld'          => afoideli_tcat_structured_data( $model, $description, $canonical, $picture ),
	);
}

/**
 * The structured data: a CollectionPage whose main entity is the list of the collections this page shows, each by its
 * name and address and its place in the whole list, with the whole list's length as `numberOfItems` (D-103, D-106);
 * and a BreadcrumbList matching the trail. Nothing sold: no Product, Offer, price, availability, rating or GTIN.
 *
 * @param array      $model       afoideli_tcat_model().
 * @param string     $description The page's description.
 * @param string     $canonical   The page's address.
 * @param array|null $picture     The social picture.
 * @return array
 */
function afoideli_tcat_structured_data( $model, $description, $canonical, $picture ) {
	$page = array(
		'@type'      => 'CollectionPage',
		'@id'        => $canonical . '#page',
		'url'        => $canonical,
		'name'       => $model['name'],
		'inLanguage' => $model['lang'],
		'breadcrumb' => array( '@id' => $canonical . '#breadcrumb' ),
	);
	if ( '' !== $description ) {
		$page['description'] = $description;
	}
	if ( null !== $picture ) {
		$page['image'] = $picture['url'];
	}
	$collections = $model['views']['collection'];
	if ( array() !== $collections['cards'] ) {
		$items = array();
		foreach ( $collections['cards'] as $index => $collection ) {
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => $collections['offset'] + $index + 1,
				'name'     => $collection['brand']['name'] . ' ' . $collection['name'],
				'url'      => afoideli_url( $collection['path'] ),
			);
		}
		$page['mainEntity'] = array(
			'@type'           => 'ItemList',
			'numberOfItems'   => $collections['total'],
			'itemListElement' => $items,
		);
	}
	return array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			$page,
			array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $canonical . '#breadcrumb',
				'itemListElement' => array(
					array(
						'@type'    => 'ListItem',
						'position' => 1,
						'name'     => $model['home']['label'],
						'item'     => afoideli_url( $model['home']['path'] ),
					),
					array(
						'@type'    => 'ListItem',
						'position' => 2,
						'name'     => $model['name'],
						'item'     => afoideli_url( $model['path'] ),
					),
				),
			),
		),
	);
}

// ------------------------------------------------------------------------------------------------- hooks

/**
 * Whether the current page is one of this family.
 *
 * @return bool
 */
function afoideli_tcat_is_current() {
	$page = afoideli_page();
	return is_array( $page ) && AFOIDELI_TCAT_FAMILY === ( $page['family'] ?? null );
}

/**
 * The family's sheet, after the theme's own, on this family's pages only.
 */
function afoideli_tcat_enqueue() {
	if ( ! afoideli_tcat_is_current() ) {
		return;
	}
	$file = 'assets/css/tap-category.css';
	wp_enqueue_style( 'afoideli-tap-category', get_template_directory_uri() . '/' . $file, array( 'afoideli-menu' ), afoideli_asset_version( $file ) );
}
add_action( 'wp_enqueue_scripts', 'afoideli_tcat_enqueue', 21 );

/**
 * The family's scripts, after the theme's own, on this family's pages only (inc/enqueue.php, afoideli_page_scripts):
 * the shared listing client, then the family's own script.
 *
 * @param string[]   $files  Paths relative to the theme.
 * @param array|null $record The page record.
 * @return string[]
 */
function afoideli_tcat_scripts( $files, $record ) {
	if ( is_array( $record ) && AFOIDELI_TCAT_FAMILY === ( $record['family'] ?? null ) ) {
		if ( ! in_array( 'assets/js/catalogue-listing.js', $files, true ) ) {
			$files[] = 'assets/js/catalogue-listing.js';
		}
		$files[] = 'assets/js/tap-category.js';
	}
	return $files;
}
add_filter( 'afoideli_page_scripts', 'afoideli_tcat_scripts', 10, 2 );
