<?php
/**
 * The catalogue category pages (docs/design/pages/CATALOGUE_CATEGORY.md, D-216): /categories/<category>/ and
 * /en/categories/<category>/ for every category without a listing of its own, natural materials, parquet, shading,
 * accessories, wall panels, radiators, wellness, mirrors and kitchens, whose page is inc/kitchen-category.php. One template on the tiles category's cards and
 * sheet: the collections first, then every product of the category on the same page. A category whose makers sell no
 * separate product (a floor, a terrazzo) shows its colours there instead, each opening its collection on that colour.
 *
 * How it joins the theme: on the shared base (inc/family.php). Everything listed comes from the listing tables the
 * import prepares (the plugin's inc/listing/families/catalogue-category.php); no record is read (D-103).
 *
 * The filters are plain links (`line`, `set`, `maker`, one choice in each, by its words): the server answers them, and
 * assets/js/catalogue-category.js fetches the same addresses. The canonical is the path alone. Later products have
 * their own address, …/products/page/2.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record and the listing mapping carry it. */
const AFOIDELI_CATPAGE_FAMILY = 'catalogue-category';

/** The groups of the filters, in their order. */
const AFOIDELI_CATPAGE_FACETS = array( 'line', 'set', 'maker' );

/** Up to how many products a category still shows its colours too. */
const AFOIDELI_CATPAGE_FEW = 3;

/** The categories that go supplier, collection, colours (D-217): their colours show whatever else they come to hold. */
const AFOIDELI_CATPAGE_BY_COLOUR = array( 'natural-materials', 'parquet' );

/** How many colours of a collection show where the category has several with colours: three rows. The rest are a link away. */
const AFOIDELI_CATPAGE_TONES = 12;

/**
 * The family's interface words. Content never comes from here.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_catpage_labels( $lang ) {
	$el = array(
		'collections'   => 'Συλλογές',
		'collection'    => 'Η συλλογή',
		'products'      => 'Προϊόντα',
		'colours'       => 'Χρώματα',
		'every'         => 'Όλα τα χρώματα',
		'all'           => 'Όλα',
		'filters'       => 'Φίλτρα',
		'see'           => 'Δείτε τη συλλογή',
		'more'          => 'Περισσότερα προϊόντα',
		'of'            => 'από',
		'brands'        => 'Εργοστάσια',
		'empty'         => 'Δεν βρέθηκαν προϊόντα για αυτές τις επιλογές.',
		'clear'         => 'Καθαρισμός',
		'failed'        => 'Η φόρτωση δεν ολοκληρώθηκε. Δοκιμάστε ξανά.',
		'coll_one'      => '%d συλλογή',
		'coll_other'    => '%d συλλογές',
		'prod_one'      => '%d προϊόν',
		'prod_other'    => '%d προϊόντα',
		'colour_one'    => '%d χρώμα',
		'colour_other'  => '%d χρώματα',
		'and'           => 'και',
		'page'          => 'σελίδα %d',
		'compare'       => 'Σύγκριση',
		'formats'       => 'Διαστάσεις',
		'format'        => 'Διάσταση',
		'grade'         => 'Ποιότητα',
		'mix'           => 'Μείγμα',
		'property'      => 'Ιδιότητα',
		'designs'       => 'Σχέδια',
		'design_one'    => '%d σχέδιο',
		'design_other'  => '%d σχέδια',
		'view'          => 'Προβολή',
		'textures'      => 'Υφές',
		'settings'      => 'Εφαρμογές',
		'find'          => 'Αναζήτηση σχεδίου',
		'show'          => 'Εμφάνιση',
		'more_designs'  => 'Περισσότερα σχέδια',
		'reset'         => 'Καθαρισμός',
		'series'        => 'Σειρά',
		'none_found'    => 'Δεν βρέθηκε σχέδιο. Δοκιμάστε άλλη αναζήτηση.',
		'whole'         => 'Η συλλογή %s',
		'also'          => 'Δείτε επίσης',
		'models'        => 'Μοντέλα',
		'browse'        => 'Δείτε τις συλλογές',
		'uses'          => 'Κατηγορίες %s',
		'pending'       => 'Εικόνα σε αναμονή',
		'business'      => 'Αφοί Δελή',
	);
	$en = array(
		'collections'   => 'Collections',
		'collection'    => 'The collection',
		'products'      => 'Products',
		'colours'       => 'Colours',
		'every'         => 'All colours',
		'all'           => 'All',
		'filters'       => 'Filters',
		'see'           => 'View collection',
		'more'          => 'More products',
		'of'            => 'of',
		'brands'        => 'Brands',
		'empty'         => 'No products for this selection.',
		'clear'         => 'Clear all',
		'failed'        => 'Could not load results. Please try again.',
		'coll_one'      => '%d collection',
		'coll_other'    => '%d collections',
		'prod_one'      => '%d product',
		'prod_other'    => '%d products',
		'colour_one'    => '%d colour',
		'colour_other'  => '%d colours',
		'and'           => 'and',
		'page'          => 'page %d',
		'compare'       => 'Compare',
		'formats'       => 'Formats',
		'format'        => 'Format',
		'grade'         => 'Grade',
		'mix'           => 'Mix',
		'property'      => 'Property',
		'designs'       => 'Designs',
		'design_one'    => '%d design',
		'design_other'  => '%d designs',
		'view'          => 'View',
		'textures'      => 'Textures',
		'settings'      => 'Settings',
		'find'          => 'Find a design',
		'show'          => 'Show',
		'more_designs'  => 'More designs',
		'reset'         => 'Reset',
		'series'        => 'Line',
		'none_found'    => 'No designs found. Try a different search.',
		'whole'         => 'The %s collection',
		'also'          => 'See also',
		'models'        => 'Models',
		'browse'        => 'Browse collections',
		'uses'          => '%s categories',
		'pending'       => 'Image pending',
		'business'      => 'Afoi Deli',
	);
	$labels     = 'en' === $lang ? $en : $el;
	$definition = afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY );
	foreach ( AFOIDELI_CATPAGE_FACETS as $facet ) {
		$labels[ $facet ] = (string) ( $definition['facets'][ $facet ]['label'][ 'en' === $lang ? 'en' : 'el' ] ?? $facet );
	}
	$labels['pending'] = afoideli_word( $lang, 'ds.imagePending', $labels['pending'] );
	return $labels;
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * The page a request asks for, or null: a category of the family, or a sub-category one of its collections names, with
 * a term in the language and something to list; alone, or followed by a later page of its products.
 *
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_catpage_route( $request ) {
	static $hits = array();
	if ( ! function_exists( 'afoideli_listing_list' ) || ! defined( 'AFOIDELI_LCAT_CATEGORIES' ) && null === afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY ) || ! is_array( $request ) ) {
		return null;
	}
	if ( ! preg_match( '#^/categories/([a-z0-9-]+)(?:/(?!products(?:/|$)|page(?:/|$))([a-z0-9-]+))?(?:/(products/)?page/([1-9][0-9]{0,3}))?$#', (string) ( $request['key'] ?? '' ), $match ) || ! in_array( $match[1], AFOIDELI_LCAT_CATEGORIES, true ) ) {
		return null;
	}
	$lang = (string) $request['lang'];
	$sub  = $match[2] ?? '';
	$page = isset( $match[4] ) ? (int) $match[4] : 1;
	// Later pages are the products', …/products/page/2; of a category that lists its collections alone they are its own, …/page/2 (D-228).
	// One browsed by use has both (D-229).
	$by_model = in_array( $match[1], AFOIDELI_LCAT_BY_MODEL, true );
	// Accessories and the mirrors have both: their products' or models', and their collections' (D-229, D-233).
	$by_kind  = in_array( $match[1], AFOIDELI_LCAT_BY_KIND, true );
	$by_use   = afoideli_catlines_is( $match[1] );
	if ( isset( $match[4] ) && ( 1 === $page || ! $by_use && ! $by_kind && $by_model === ( '' !== $match[3] ) ) ) {
		return null;
	}
	// The kitchens' variations are on their models' pages: the category has no later page (D-231).
	if ( $page > 1 && AFOIDELI_KITCHENS === $match[1] ) {
		return null;
	}
	$kind = ! isset( $match[4] ) ? '' : ( '' !== $match[3] ? 'product' : 'collection' );
	$key  = $lang . ':' . $match[1] . '/' . $sub . ':' . $kind . $page;
	if ( array_key_exists( $key, $hits ) ) {
		return $hits[ $key ];
	}
	$hits[ $key ] = null;
	$at           = $match[1] . ( '' !== $sub ? '-' . $sub : '' );
	$by_maker     = '' !== $sub && in_array( $match[1], AFOIDELI_LCAT_BY_MAKER, true );
	if ( $by_maker ) {
		// A maker's page lists from the category's own table (D-227); it has no later pages.
		$at = $match[1];
		if ( $page > 1 ) {
			return null;
		}
	}
	$list         = afoideli_listing_list( AFOIDELI_CATPAGE_FAMILY, $lang, $at );
	$category     = afoideli_family_term( $match[1], $lang );
	$maker        = $by_maker && null !== $list ? afoideli_catpage_maker( $list, $sub ) : array();
	if ( $by_maker && array() === $maker ) {
		return null;
	}
	$term         = '' === $sub || $by_maker ? $category : afoideli_family_term( $match[1] . '/' . $sub, $lang );
	if ( null === $list || null === $category || null === $term || 0 === array_sum( $list['totals'] ) ) {
		return null;
	}
	if ( $by_use ) {
		$state = afoideli_catlines_state( $list, $match[1], $kind );
	} elseif ( $by_kind ) {
		$state = afoideli_mirrors_state( $list, $kind );
	} else {
		$state = $by_model ? afoideli_catmodels_state( $list, $lang ) : afoideli_catpage_state( $list, 'wall-panels' === $match[1] );
	}
	if ( $page > 1 && ( $page - 1 ) * afoideli_family_batch( AFOIDELI_CATPAGE_FAMILY ) >= $state['total'] ) {
		return null;
	}
	$other = 'el' === $lang ? 'en' : 'el';
	$there = afoideli_listing_list( AFOIDELI_CATPAGE_FAMILY, $other, $at );
	$both  = null !== $there && array_sum( $there['totals'] ) > 0 && null !== afoideli_family_term( $match[1] . ( '' !== $sub && ! $by_maker ? '/' . $sub : '' ), $other ) && ( ! $by_maker || array() !== afoideli_catpage_maker( $there, $sub ) );

	$hits[ $key ] = array(
		'id'       => $match[1],
		'category' => $category,
		'sub'      => '' === $sub ? null : array(
			'id'   => $sub,
			'name' => $by_maker ? $maker[0]['brand']['name'] : $term->name,
		),
		'maker'    => $maker,
		'list'     => $list,
		'state'    => $state,
		'number'   => $page,
		'langs'    => $both ? array( $lang, $other ) : array( $lang ),
		'other'    => $there,
	);
	return $hits[ $key ];
}

/**
 * A maker's collections in a category (D-227), from the category's list: bounded, and read once for a request.
 *
 * @param array  $list  afoideli_listing_list().
 * @param string $brand A brand's id.
 * @return array Cards.
 */
function afoideli_catpage_maker( $list, $brand ) {
	return array_values( array_filter( afoideli_listing_slice( afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY ), $list, 'collection', 0, 96 ), static fn( $set ) => $brand === $set['brand']['id'] ) );
}

afoideli_family_register(
	AFOIDELI_CATPAGE_FAMILY,
	array(
		'route'   => 'afoideli_catpage_route',
		'page'    => 'afoideli_catpage_page',
		'missing' => static function ( $request ) {
			return defined( 'AFOIDELI_LCAT_CATEGORIES' ) && preg_match( '#^/categories/([a-z0-9-]+)(?:/[a-z0-9-]+)?/(?:products|page)(?:/|$)#', (string) ( $request['key'] ?? '' ), $match ) && in_array( $match[1], AFOIDELI_LCAT_CATEGORIES, true );
		},
		'after'   => 'tile-category',
		'keep'    => '',
		'cards'   => 'afoideli_catpage_cards_html',
	)
);

/**
 * The filters of the address: one choice in each group the page offers, by its words. Words the page does not hold are
 * ignored. With them, how many products the selection leaves.
 *
 * @param array $list afoideli_listing_list().
 * @param bool  $searches Whether the page has a search by name (the wall panels' designs, D-223).
 * @return array{words: array<string, string>, filters: array<string, int[]>, q: string, term: string, total: int}
 */
function afoideli_catpage_state( $list, $searches = false ) {
	$definition = afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY );
	$asked      = afoideli_family_query( AFOIDELI_CATPAGE_FACETS, false );
	$words      = array();
	$filters    = array();
	foreach ( AFOIDELI_CATPAGE_FACETS as $facet ) {
		$text = trim( (string) ( $asked[ $facet ][0] ?? '' ) );
		if ( '' === $text || empty( $list['offered'][ $facet ] ) ) {
			continue;
		}
		foreach ( afoideli_listing_all_choices( $definition, $list, $facet, 60 ) as $choice ) {
			if ( afoideli_listing_value_key( $choice['text'] ) === afoideli_listing_value_key( $text ) ) {
				$words[ $facet ]   = $choice['text'];
				$filters[ $facet ] = array( (int) $choice['id'] );
				break;
			}
		}
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- compared with the listing's keys, printed escaped.
	$typed = $searches && isset( $_GET['q'] ) && is_string( $_GET['q'] ) ? mb_substr( trim( sanitize_text_field( wp_unslash( $_GET['q'] ) ) ), 0, 80 ) : '';
	$term  = afoideli_listing_term( $definition, $typed );
	return array(
		'words'   => $words,
		'filters' => $filters,
		'q'       => '' === $term ? '' : $typed,
		'term'    => $term,
		'total'   => array() === $filters && '' === $term ? (int) ( $list['totals']['product'] ?? 0 ) : (int) ( afoideli_listing_totals( $definition, $list, $filters, $term )['product'] ?? 0 ),
	);
}

/**
 * A path with a selection.
 *
 * @param string                $path  A site path.
 * @param array<string, string> $words The choice of each group.
 * @param string                $hash  A fragment, with "#".
 * @return string
 */
function afoideli_catpage_at( $path, $words, $hash = '' ) {
	$pairs = array();
	foreach ( AFOIDELI_CATPAGE_FACETS as $facet ) {
		if ( isset( $words[ $facet ] ) && '' !== $words[ $facet ] ) {
			$pairs[] = $facet . '=' . rawurlencode( $words[ $facet ] );
		}
	}
	if ( isset( $words['q'] ) && '' !== $words['q'] ) {
		$pairs[] = 'q=' . rawurlencode( $words['q'] );
	}
	return $path . ( array() === $pairs ? '' : '?' . implode( '&', $pairs ) ) . $hash;
}

/**
 * A category browsed by use is the tiles' page and runs the tiles' script, not this family's (D-229).
 *
 * @param string[]   $files  The page's scripts.
 * @param array|null $record The page record.
 * @return string[]
 */
function afoideli_catpage_scripts( $files, $record ) {
	if ( is_array( $record ) && AFOIDELI_CATPAGE_FAMILY === ( $record['family'] ?? null ) && preg_match( '#^/categories/([a-z0-9-]+)(?:/|$)#', (string) $record['key'], $match ) && afoideli_catlines_is( $match[1] ) ) {
		return array_map( static fn( $file ) => 'assets/js/catalogue-category.js' === $file ? 'assets/js/tile-category.js' : $file, $files );
	}
	return $files;
}
add_filter( 'afoideli_page_scripts', 'afoideli_catpage_scripts', 20, 2 );

// ------------------------------------------------------------------------------------------------- the page

/**
 * The page record.
 *
 * @param array $hit     afoideli_catpage_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_catpage_page( $hit, $request ) {
	// The kitchens open on a room (inc/kitchen-category.php, D-231).
	$kitchens = AFOIDELI_KITCHENS === $hit['id'] ? afoideli_kitcat_page( $hit, $request ) : null;
	if ( null !== $kitchens ) {
		return $kitchens;
	}
	$over   = false;
	$script = null;
	$use    = afoideli_catlines_is( $hit['id'] );
	$page   = afoideli_family_page(
		AFOIDELI_CATPAGE_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit, $use, &$over, &$script ) {
			$model  = $use ? afoideli_catlines_model( $hit, $lang ) : ( in_array( $hit['id'], AFOIDELI_LCAT_BY_KIND, true ) ? afoideli_mirrors_model( $hit, $lang ) : null );
			$model  = $model ?? ( in_array( $hit['id'], AFOIDELI_LCAT_BY_MODEL, true ) ? afoideli_catmodels_model( $hit, $lang ) : afoideli_catviews_model( afoideli_catpage_model( $hit, $lang ), $hit ) );
			$over   = array() !== ( $model['opener'] ?? array() );
			$script = $model['script'] ?? null;
			return array(
				'main'    => afoideli_family_view( $model['template'], array( 'afoideli_cc' => $model ) ),
				'head'    => afoideli_catpage_head( $model, $frame ),
				'islands' => new \stdClass(),
				'query'   => $model['keep'] ?? afoideli_catviews_query( $model, $hit ),
			);
		}
	);
	if ( null !== $page && null !== $script ) {
		$page['script'] = $script;
	}
	$page = $over ? afoideli_sanware_over( $page ) : $page;
	// The group or the kind shown is marked in the menu (D-229, D-233); no other category's state has a `line`.
	return afoideli_catlines_marked( $page, $use ? $hit['state']['keys']['line'][0] ?? '' : $hit['state']['line'] ?? '' );
}

/**
 * Cards of the listing tables made ready to print (views/catalogue-card.php): the address, the picture and the words.
 *
 * @param array  $cards  Cards of afoideli_listing_slice().
 * @param string $kind   "collection" or "product".
 * @param string $lang   "el" or "en".
 * @param array  $labels afoideli_catpage_labels().
 * @param bool   $set    Whether a product's line names its collection.
 * @return array
 */
function afoideli_catpage_dress( $cards, $kind, $lang, $labels, $set = true ) {
	$prefix = 'en' === $lang ? '/en' : '';
	$ready  = array();
	$kind   = 'reference' === $kind ? 'collection' : $kind;
	foreach ( $cards as $card ) {
		$picture        = $card['picture'];
		$picture['url'] = afoideli_family_media( $picture['src'] );
		$line           = '';
		if ( 'collection' === $kind ) {
			$line = $card['products'] > 0 ? afoideli_family_count( $labels, 'prod', $card['products'] )
				: ( array() !== $card['colours'] ? afoideli_family_count( $labels, 'colour', $card['tones'] ) : '' );
		} else {
			$line = implode( ' · ', array_filter( array( $card['type'], $set && ! str_contains( $card['type'], $card['set'] ) ? $card['set'] : '' ), 'strlen' ) );
		}
		$ready[] = array(
			'id'      => $card['id'],
			'kind'    => $kind,
			'name'    => $card['name'],
			'path'    => $prefix . ( 'collection' === $kind ? '/collections/' : '/products/' ) . $card['slug'],
			'brand'   => array(
				'name' => $card['brand']['name'],
				'path' => $prefix . '/brands/' . $card['brand']['id'],
			),
			'line'    => $line,
			'summary' => $card['summary'] ?? '',
			'contain' => ! empty( $card['contain'] ),
			'uses'    => $card['uses'] ?? array(),
			'picture' => $picture,
		);
	}
	return $ready;
}

/**
 * Prints dressed cards.
 *
 * @param array  $cards  afoideli_catpage_dress().
 * @param array  $labels The labels.
 * @param string $sizes  The `sizes` of their pictures.
 * @param bool   $eager  Whether the first picture is the page's first.
 */
function afoideli_catpage_print( $cards, $labels, $sizes, $eager = false ) {
	foreach ( $cards as $afoideli_card ) {
		$afoideli_card_l     = $labels;
		$afoideli_card_sizes = $sizes;
		$afoideli_card_eager = $eager;
		include get_template_directory() . '/views/catalogue-card.php';
		$eager = false;
	}
}

/**
 * The plugin's filter afoideli_listing_cards_html: the cards the listing route answers, by the same template.
 *
 * @param string|null $html  What an earlier family answered.
 * @param array       $cards The cards.
 * @param array       $args  family, lang, sub, kind, filters, offset, term.
 * @return string
 */
function afoideli_catpage_cards_html( $html, $cards, $args ) {
	unset( $html );
	$labels = afoideli_catpage_labels( (string) $args['lang'] );
	ob_start();
	afoideli_catpage_print( afoideli_catpage_dress( $cards, (string) $args['kind'], (string) $args['lang'], $labels ), $labels, afoideli_tiles_sizes() );
	return (string) ob_get_clean();
}

/**
 * Everything the template prints, from the listing tables.
 *
 * @param array  $hit  afoideli_catpage_route().
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_catpage_model( $hit, $lang ) {
	$labels     = afoideli_catpage_labels( $lang );
	$definition = afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY );
	$list       = $hit['list'];
	$state      = $hit['state'];
	$prefix     = 'en' === $lang ? '/en' : '';
	$base       = $prefix . '/categories/' . $hit['id'];
	$path       = null === $hit['sub'] ? $base : $base . '/' . $hit['sub']['id'];
	$batch      = afoideli_family_batch( AFOIDELI_CATPAGE_FAMILY );
	$number     = (int) $hit['number'];
	$offset     = ( $number - 1 ) * $batch;
	$by_maker   = array() !== $hit['maker'];
	$scope      = $by_maker ? 0 : (int) ( $list['totals']['product'] ?? 0 );

	$sets  = $by_maker ? $hit['maker'] : ( 1 === $number ? afoideli_listing_slice( $definition, $list, 'collection', 0, 24 ) : array() );
	$cards = ! $by_maker && $state['total'] > $offset ? afoideli_listing_slice( $definition, $list, 'product', $offset, $batch, $state['filters'], $state['term'] ) : array();

	// The colours, where the category has few products or none, by supplier and collection (D-217): each opens its
	// collection on that colour. One collection stands without a heading of its own: it is the photograph above.
	$colours = array();
	$toned   = $scope <= AFOIDELI_CATPAGE_FEW || in_array( $hit['id'], AFOIDELI_CATPAGE_BY_COLOUR, true )
		? array_filter( $sets, static fn( $set ) => array() !== $set['colours'] ) : array();
	if ( array() !== $toned ) {
		$owners = array_flip( array_values( array_unique( array_map( static fn( $set ) => $set['brand']['id'], $toned ) ) ) );
		usort( $toned, static fn( $a, $b ) => $owners[ $a['brand']['id'] ] <=> $owners[ $b['brand']['id'] ] );
		foreach ( $toned as $set ) {
			$cards_of = array();
			foreach ( 1 === count( $toned ) ? $set['colours'] : array_slice( $set['colours'], 0, AFOIDELI_CATPAGE_TONES ) as $colour ) {
				$cards_of[] = array(
					'id'      => $set['id'] . '-' . $colour['id'],
					'kind'    => 'colour',
					'name'    => $colour['name'],
					'path'    => $prefix . '/collections/' . $set['slug'] . '?col=' . rawurlencode( $colour['id'] ) . '#range',
					'brand'   => null,
					'line'    => $colour['note'],
					'summary' => '',
					'contain' => false,
					'picture' => array(
						'url'      => afoideli_family_media( $colour['swatch'] ),
						'width'    => 0,
						'height'   => 0,
						'alt'      => '',
						'position' => '',
					),
				);
			}
			$colours[] = array(
				'id'    => $set['id'],
				'name'  => $set['name'],
				'path'  => $prefix . '/collections/' . $set['slug'],
				'brand' => array(
					'name' => $set['brand']['name'],
					'path' => $prefix . '/brands/' . $set['brand']['id'],
				),
				'total' => (int) $set['tones'],
				'cards' => $cards_of,
			);
		}
	}

	// The filters: one line of links for each group, the chosen one marked, and «Όλα» to leave it.
	$groups = array();
	foreach ( AFOIDELI_CATPAGE_FACETS as $facet ) {
		if ( empty( $list['offered'][ $facet ] ) ) {
			continue;
		}
		$words = $state['words'] + array( 'q' => $state['q'] );
		unset( $words[ $facet ] );
		$rest    = $state['filters'];
		unset( $rest[ $facet ] );
		$choices = array(
			array(
				'text'    => $labels['all'],
				'n'       => null,
				'path'    => afoideli_catpage_at( $path, $words, '#products' ),
				'current' => ! isset( $state['words'][ $facet ] ),
			),
		);
		$found   = afoideli_listing_choices( $definition, $list, $facet, $rest, $state['term'], '', 0, 60 )['choices'];
		foreach ( $found as $choice ) {
			$choices[] = array(
				'text'    => $choice['text'],
				'path'    => afoideli_catpage_at( $path, array_merge( $words, array( $facet => $choice['text'] ) ), '#products' ),
				'current' => ( $state['words'][ $facet ] ?? null ) === $choice['text'],
			);
		}
		if ( count( $choices ) > 2 || isset( $state['words'][ $facet ] ) ) {
			$groups[] = array(
				'id'      => $facet,
				'label'   => $labels[ $facet ],
				'choices' => $choices,
			);
		}
	}

	$makers = array();
	foreach ( $sets as $set ) {
		$makers[ $set['brand']['id'] ] = $set['brand']['name'];
	}
	foreach ( $by_maker ? array() : afoideli_listing_all_choices( $definition, $list, 'maker', 60 ) as $maker ) {
		if ( ! in_array( $maker['text'], $makers, true ) ) {
			$makers[ '' !== $maker['sample'] ? $maker['sample'] : $maker['text'] ] = $maker['text'];
		}
	}
	uasort( $makers, static fn( $a, $b ) => afoideli_listing_compare( $a, $b, $lang ) );

	return array(
		'lang'        => $lang,
		'langs'       => $hit['langs'],
		'labels'      => $labels,
		'id'          => $hit['id'],
		'name'        => $hit['category']->name,
		'sub'         => $hit['sub'],
		'base'        => $base,
		'path'        => $path,
		'number'      => $number,
		'here'        => afoideli_family_sequence_path( $path, 'product', $number ),
		'other'       => $hit['other'],
		'batch'       => $batch,
		'home'        => array(
			'label' => afoideli_word( $lang, 'site.common.home', 'en' === $lang ? 'Home' : 'Αρχική' ),
			'path'  => '' === $prefix ? '/' : '/en',
		),
		'trail'       => afoideli_word( $lang, 'site.shell.breadcrumb', 'en' === $lang ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' ),
		'collections' => afoideli_catpage_dress( $sets, 'collection', $lang, $labels ),
		'products'    => array(
			'cards'  => afoideli_catpage_dress( $cards, 'product', $lang, $labels, (int) ( $list['totals']['collection'] ?? 0 ) !== 1 ),
			'total'  => $state['total'],
			'scope'  => $scope,
			'offset' => $offset,
			'next'   => ! $by_maker && $offset + count( $cards ) < $state['total'] ? afoideli_catpage_at( afoideli_family_sequence_path( $path, 'product', $number + 1 ), $state['words'] + array( 'q' => $state['q'] ) ) : '',
		),
		'colours'     => $colours,
		'counts'      => array(
			'coll' => $by_maker ? count( $sets ) : (int) ( $list['totals']['collection'] ?? 0 ),
			'prod' => $scope,
		),
		'groups'      => $groups,
		'filtered'    => array() !== $state['words'] || '' !== $state['q'],
		'state'       => $state,
		'sets'        => $sets,
		'template'    => 'catalogue-category',
		'makers'      => array_map(
			static function ( $id, $name ) use ( $prefix ) {
				return array(
					'name' => $name,
					'path' => $prefix . '/brands/' . $id,
				);
			},
			array_keys( $makers ),
			$makers
		),
		'assist'      => afoideli_family_assist( $lang ),
	);
}

/**
 * «3 συλλογές · 29 προϊόντα», or the colours where there is no product.
 *
 * @param array $model afoideli_catpage_model().
 * @return string[]
 */
function afoideli_catpage_counts( $model ) {
	$labels = $model['labels'];
	return array_values(
		array_filter(
			array(
				$model['counts']['coll'] > 0 ? afoideli_family_count( $labels, 'coll', $model['counts']['coll'] ) : '',
				$model['counts']['prod'] > 0 ? afoideli_family_count( $labels, 'prod', $model['counts']['prod'] ) : '',
				0 === $model['counts']['prod'] && array() !== $model['colours'] ? afoideli_family_count( $labels, 'colour', array_sum( array_column( $model['colours'], 'total' ) ) ) : '',
			),
			'strlen'
		)
	);
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * The `sizes` of a category's first picture by how many collections the page has (assets/css/catalogue-category.css).
 *
 * @param int $count The collections.
 * @return string
 */
function afoideli_catpage_sizes( $count ) {
	if ( 1 === $count ) {
		return '(max-width: 760px) 100vw, (max-width: 1560px) 58vw, 900px';
	}
	return $count < 4 ? '(max-width: 760px) 100vw, (max-width: 1560px) ' . ( 2 === $count ? '46vw, 710px' : '31vw, 470px' ) : afoideli_tiles_sizes();
}

/**
 * The page's head: as the tiles category's.
 *
 * @param array $model afoideli_catpage_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_catpage_head( $model, $frame ) {
	$labels      = $model['labels'];
	$own         = $model['head'] ?? array(); // A page may say itself (inc/catalogue-mixes.php).
	$heading     = $own['heading'] ?? $model['name'] . ( null !== $model['sub'] ? ' · ' . $model['sub']['name'] : '' );
	$view_of     = $model['sequence'] ?? 'product';
	$later       = $model['number'] > 1 ? $labels[ 'product' === $view_of ? 'products' : 'collections' ] . ', ' . sprintf( $labels['page'], $model['number'] ) : '';
	$title       = '' === $later && isset( $own['title'] ) ? $own['title'] : implode( ' · ', array_filter( array( $heading, $later, $labels['business'] ), 'strlen' ) );
	$description = '' === $later && isset( $own['description'] ) ? $own['description'] : $heading . ': ' . afoideli_family_series( afoideli_catpage_counts( $model ), $labels['and'] ) . '. ' . afoideli_family_series( array_column( $model['makers'], 'name' ), $labels['and'] ) . '.' . ( '' !== $later ? ' ' . $later . '.' : '' );

	$picture = $model['opener'][0]['picture'] ?? null;
	foreach ( null !== $picture ? array() : array_merge( $model['collections'], $model['products']['cards'] ) as $card ) {
		if ( '' !== $card['picture']['url'] ) {
			$picture = $card['picture'];
			break;
		}
	}
	$el = '/categories/' . $model['id'] . ( null !== $model['sub'] ? '/' . $model['sub']['id'] : '' );
	return afoideli_family_head(
		$frame,
		array(
			'title'         => $title,
			'description'   => $description,
			'path'          => $model['here'],
			'alternates'    => afoideli_family_alternates(
				array(
					'el' => afoideli_family_sequence_path( $el, $view_of, $model['number'] ),
					'en' => afoideli_family_sequence_path( '/en' . $el, $view_of, $model['number'] ),
				),
				afoideli_family_sequence_langs( $model, $view_of )
			),
			'picture'       => $picture,
			'og'            => 'list',
			'preload'       => null !== $picture && ( $model['opens'] ?? true ) ? $picture['url'] : null,
			'preload_width' => null !== $picture ? $picture['width'] : 0,
			'preload_sizes' => $model['opener_sizes'] ?? afoideli_catpage_sizes( count( $model['collections'] ) ),
			'priority'      => true,
			'hidden'        => $model['hidden'] ?? false,
			'ld'            => static function ( $description, $canonical, $picture ) use ( $model, $heading ) {
				$page = array(
					'@type'       => 'CollectionPage',
					'@id'         => $canonical . '#page',
					'url'         => $canonical,
					'name'        => $heading,
					'description' => $description,
					'inLanguage'  => $model['lang'],
					'breadcrumb'  => array( '@id' => $canonical . '#breadcrumb' ),
				);
				if ( null !== $picture ) {
					$page['image'] = $picture['url'];
				}
				$view = array() !== $model['collections'] ? array(
					'cards'  => $model['collections'],
					'total'  => $model['listed'] ?? $model['counts']['coll'],
					'offset' => $model['offset'] ?? 0,
				) : $model['products'];
				if ( array() !== $view['cards'] ) {
					$page['mainEntity'] = afoideli_family_collection_list( $view );
				}
				$crumbs = array(
					$model['home'],
					array(
						'label' => $model['name'],
						'path'  => $model['base'],
					),
				);
				if ( null !== $model['sub'] ) {
					$crumbs[] = array(
						'label' => $model['sub']['name'],
						'path'  => $model['path'],
					);
				}
				return afoideli_family_graph( array( $page, afoideli_family_breadcrumb( $crumbs, $canonical ) ) );
			},
		)
	);
}
