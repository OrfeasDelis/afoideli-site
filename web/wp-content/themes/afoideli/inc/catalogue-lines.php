<?php
/**
 * A category browsed as the tiles are, by the use of a piece (docs/design/pages/CATALOGUE_CATEGORY.md, "D-229"): accessories.
 * The tiles' opener, line, tools, filters and cards (inc/tile-category.php), over the listing tables of the catalogue
 * categories. It opens on its collections; «Προϊόντα» is one tap away, and a group of the line or a filter leads to the
 * matching products at once, with a collection or without one.
 *
 * The groups, the types and the families of finishes are the listing mapping's (AFOIDELI_LCAT_LINES, AFOIDELI_LCAT_FINISHES),
 * and so are the menu's. The address says their keys, the same in both languages: `line`, then `kind`, `finish`, `set` and
 * `maker`, any of a group; and `view`. The words of either language and the earlier addresses are understood too; what the
 * page does not hold is ignored. The server answers every address, and assets/js/tile-category.js fetches the same ones.
 *
 * It adds to inc/catalogue-category.php, whose route and head it uses. No record is read (D-103).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The groups of the filters, in their order. */
const AFOIDELI_CATLINES_FACETS = array( 'kind', 'finish', 'set', 'maker' );

/** The most choices of a group a page offers. */
const AFOIDELI_CATLINES_OPTIONS = 60;

/** The collections whose photograph opens the page, in the approved order, and how each is cut where its record does not say. The rest follow. */
const AFOIDELI_CATLINES_ROOMS = array(
	'decor-walther-crystal' => '45% 60%',
	'decor-walther-stone'   => '50% 60%',
	'decor-walther-brownie' => '30% 60%',
);

/** How much of its frame a cut-out piece fills, and the most it is enlarged. */
const AFOIDELI_CATLINES_FILL = array( .69, 2.5 );

/**
 * Whether a category is browsed by the use of a piece. The mapping that says so is loaded when it is first asked for.
 *
 * @param string $category A category.
 * @return bool
 */
function afoideli_catlines_is( $category ) {
	return function_exists( 'afoideli_listing_family' ) && null !== afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY ) && isset( AFOIDELI_LCAT_LINES[ $category ] );
}

/**
 * The page's own words over those of the tiles and of the catalogue categories.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_catlines_labels( $lang ) {
	$own = 'en' === $lang ? array(
		'lines'     => 'Accessory categories',
		'all_looks' => 'All categories',
		'rooms'     => 'Collections',
		'apply'     => 'Show products',
		'products'  => 'Products',
		'every'     => 'All collections',
		'see'       => 'View products',
		'more'      => 'More products',
		'empty'     => 'No products match this selection.',
		'model'     => 'Model photo',
	) : array(
		'lines'     => 'Κατηγορίες αξεσουάρ',
		'all_looks' => 'Όλες οι κατηγορίες',
		'rooms'     => 'Συλλογές',
		'apply'     => 'Προβολή προϊόντων',
		'products'  => 'Προϊόντα',
		'every'     => 'Όλες οι συλλογές',
		'see'       => 'Δείτε τα προϊόντα',
		'more'      => 'Περισσότερα προϊόντα',
		'empty'     => 'Δεν βρέθηκαν προϊόντα για αυτή την επιλογή.',
		'model'     => 'Φωτογραφία μοντέλου',
	);
	$labels     = array_merge( afoideli_catpage_labels( $lang ), afoideli_tiles_labels( $lang ), $own );
	$definition = afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY );
	foreach ( AFOIDELI_CATLINES_FACETS as $facet ) {
		$labels[ $facet ] = (string) $definition['facets'][ $facet ]['label'][ $lang ];
	}
	$labels['maker'] = 'en' === $lang ? 'Brand' : $labels['maker'];
	return $labels;
}

/**
 * The family's definition as these pages read it: a collection stands while one of its products matches, and each choice
 * says how many products hold it.
 *
 * @return array
 */
function afoideli_catlines_definition() {
	$definition            = afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY );
	$definition['through'] = array( 'collection' => 'product' );
	foreach ( array_merge( array( 'line' ), AFOIDELI_CATLINES_FACETS ) as $facet ) {
		$definition['facets'][ $facet ]['counts'] = true;
	}
	return $definition;
}

/**
 * The page's choices of a group, read once for a request: key → { id, key, text }. A choice's sample is its key.
 *
 * @param array  $list  afoideli_listing_list().
 * @param string $facet A group.
 * @return array<string, array{id: int, key: string, text: string}>
 */
function afoideli_catlines_held( $list, $facet ) {
	static $held = array();
	$at = $list['id'] . ':' . $facet;
	if ( ! isset( $held[ $at ] ) ) {
		$held[ $at ] = array();
		foreach ( afoideli_listing_all_choices( afoideli_catlines_definition(), $list, $facet, 200 ) as $choice ) {
			$held[ $at ][ $choice['sample'] ] = array(
				'id'   => (int) $choice['id'],
				'key'  => $choice['sample'],
				'text' => $choice['text'],
			);
		}
	}
	return $held[ $at ];
}

/**
 * What the address asks for, by keys the page holds. A value may be a key or the words of either language; an earlier
 * address's group (`?line=Paper holders`) means the group and the type it stands for now.
 *
 * @param array  $list     afoideli_listing_list().
 * @param string $category The category.
 * @param string $sequence "product" or "collection" where the path is a later page of one, "" on the first.
 * @return array{keys: array<string, string[]>, filters: array<string, int[]>, view: string, asked: string, open: bool, totals: array, total: int}
 */
function afoideli_catlines_state( $list, $category, $sequence ) {
	$asked = afoideli_family_query( array_merge( array( 'line', 'view', 'choose' ), AFOIDELI_CATLINES_FACETS ), false );
	$words = array();
	foreach ( AFOIDELI_LCAT_LINES[ $category ] as $key => $group ) {
		$words['line'][ $key ] = array( $group['el'], $group['en'] );
	}
	foreach ( afoideli_lcat_types( $category ) as $key => $type ) {
		$words['kind'][ $key ] = array( $type['el'], $type['en'] );
	}
	foreach ( AFOIDELI_LCAT_FINISHES as $key => $family ) {
		$words['finish'][ $key ] = array( $family['el'], $family['en'] );
	}
	if ( isset( $asked['line'] ) ) {
		foreach ( AFOIDELI_LCAT_LINE_ALIASES[ $category ] ?? array() as $name => list( $line, $kind ) ) {
			if ( afoideli_listing_plain_key( $asked['line'][0] ) === afoideli_listing_plain_key( (string) $name ) ) {
				$asked['line'] = array( $line );
				$asked['kind'] = array_merge( $asked['kind'] ?? array(), '' !== $kind ? array( $kind ) : array() );
				break;
			}
		}
		$asked['line'] = array_slice( $asked['line'], 0, 1 );
	}
	$keys    = array();
	$filters = array();
	foreach ( array_merge( array( 'line' ), AFOIDELI_CATLINES_FACETS ) as $facet ) {
		$keys[ $facet ] = array();
		if ( empty( $asked[ $facet ] ) || empty( $list['offered'][ $facet ] ) ) {
			continue;
		}
		$given = array_map( 'afoideli_listing_plain_key', array_slice( $asked[ $facet ], 0, 40 ) );
		foreach ( afoideli_catlines_held( $list, $facet ) as $key => $choice ) {
			$names = array_map( 'afoideli_listing_plain_key', array_merge( array( (string) $key, $choice['text'] ), $words[ $facet ][ $key ] ?? array() ) );
			if ( array() !== array_intersect( $names, array_filter( $given, 'strlen' ) ) ) {
				$keys[ $facet ][]    = (string) $key;
				$filters[ $facet ][] = $choice['id'];
			}
		}
	}
	$totals = afoideli_listing_totals( afoideli_catlines_definition(), $list, $filters, '' );
	$want   = (string) ( $asked['view'][0] ?? '' );
	$want   = in_array( $want, array( 'products', 'collections' ), true ) ? $want : '';
	// A choice leads to the products at once; where no collection holds a match they stay.
	$view = '' !== $sequence ? $sequence . 's' : ( '' !== $want ? $want : ( array() !== $filters ? 'products' : 'collections' ) );
	$view = '' === $sequence && 'collections' === $view && 0 === $totals['collection'] ? 'products' : $view;
	return array(
		'keys'    => $keys,
		'filters' => $filters,
		'view'    => $view,
		'asked'   => $want,
		'open'    => isset( $asked['choose'] ),
		'totals'  => $totals,
		'total'   => (int) $totals[ 'products' === $view ? 'product' : 'collection' ],
	);
}

/**
 * An address of the page.
 *
 * @param string                  $path A site path.
 * @param array<string, string[]> $keys Group → keys.
 * @param string                  $view "products", "collections" or "".
 * @param string                  $hash A fragment, with "#".
 * @return string
 */
function afoideli_catlines_at( $path, $keys, $view = '', $hash = '#browse' ) {
	$pairs = array();
	foreach ( array_merge( array( 'line' ), AFOIDELI_CATLINES_FACETS ) as $facet ) {
		foreach ( $keys[ $facet ] ?? array() as $key ) {
			$pairs[] = $facet . '=' . rawurlencode( $key );
		}
	}
	if ( '' !== $view ) {
		$pairs[] = 'view=' . $view;
	}
	return $path . ( array() === $pairs ? '' : '?' . implode( '&', $pairs ) ) . $hash;
}

/**
 * The line: «Όλα» and each group that holds a piece, in the mapping's order. A group keeps the finish, the collection and the
 * maker chosen while they leave it something, and never a type of another group.
 *
 * @param array  $list     afoideli_listing_list().
 * @param array  $state    afoideli_catlines_state().
 * @param string $category The category.
 * @param string $lang     "el" or "en".
 * @param string $path     The page's path.
 * @param array  $labels   The words.
 * @return array<int, array{id: string, label: string, path: string, current: bool, count: int}>
 */
function afoideli_catlines_line( $list, $state, $category, $lang, $path, $labels ) {
	$definition = afoideli_catlines_definition();
	$others     = array_diff_key( $state['filters'], array( 'line' => true, 'kind' => true ) );
	$kept       = array_diff_key( $state['keys'], array( 'line' => true, 'kind' => true ) );
	$whole      = array_column( afoideli_listing_choices( $definition, $list, 'line' )['choices'], 'n', 'sample' );
	$left       = array() === $others ? $whole : array_column( afoideli_listing_choices( $definition, $list, 'line', $others )['choices'], 'n', 'sample' );
	$line       = array(
		array(
			'id'      => 'all',
			'label'   => $labels['all'],
			'path'    => array() === array_filter( $kept ) ? $path . '?view=products#browse' : afoideli_catlines_at( $path, $kept, 'products' ),
			'current' => array() === $state['keys']['line'],
			'count'   => (int) ( $list['totals']['product'] ?? 0 ),
		),
	);
	foreach ( AFOIDELI_LCAT_LINES[ $category ] as $id => $group ) {
		if ( empty( $whole[ $id ] ) ) {
			continue;
		}
		$line[] = array(
			'id'      => $id,
			'label'   => $group[ $lang ],
			'path'    => afoideli_catlines_at( $path, array( 'line' => array( $id ) ) + ( empty( $left[ $id ] ) ? array() : $kept ), 'products' ),
			'current' => in_array( $id, $state['keys']['line'], true ),
			'count'   => (int) $whole[ $id ],
		);
	}
	return $line;
}

/**
 * The filters when the address asks for them: each group with the choices the line shown holds, each with how many products
 * it keeps under the other groups, whatever is chosen in its own. One that keeps none cannot be ticked; a chosen one stays.
 * A group with one choice says nothing and is left out.
 *
 * @param array  $list     afoideli_listing_list().
 * @param array  $state    afoideli_catlines_state().
 * @return array<string, array<int, array{key: string, text: string, n: int, on: bool, dot: string}>>
 */
function afoideli_catlines_chooser( $list, $state ) {
	if ( ! $state['open'] ) {
		return array();
	}
	$definition = afoideli_catlines_definition();
	$scope      = array_intersect_key( $state['filters'], array( 'line' => true ) );
	$groups     = array();
	foreach ( AFOIDELI_CATLINES_FACETS as $facet ) {
		$others  = array_diff_key( $state['filters'], array( $facet => true ) );
		$shown   = array_column( afoideli_listing_choices( $definition, $list, $facet, $scope, '', '', 0, AFOIDELI_CATLINES_OPTIONS )['choices'], null, 'sample' );
		$counts  = $others === $scope ? array_column( $shown, 'n', 'sample' ) : array_column( afoideli_listing_choices( $definition, $list, $facet, $others )['choices'], 'n', 'sample' );
		$choices = array();
		foreach ( afoideli_catlines_held( $list, $facet ) as $key => $choice ) {
			$on = in_array( (string) $key, $state['keys'][ $facet ], true );
			if ( $on || isset( $shown[ $key ] ) ) {
				$choices[] = array(
					'key'  => (string) $key,
					'text' => $choice['text'],
					'n'    => (int) ( $counts[ $key ] ?? 0 ),
					'on'   => $on,
					'dot'  => 'finish' === $facet ? afoideli_lcat_finish_dot( (string) $key ) : '',
				);
			}
		}
		if ( count( $choices ) > 1 || array() !== $state['keys'][ $facet ] ) {
			$groups[ $facet ] = $choices;
		}
	}
	return $groups;
}

/**
 * How a cut-out piece stands in its frame: at one size and in one place in every photograph of its finishes, by the box that
 * holds it in all of them (inc/piece-frames.php, D-215). "" where a photograph was not measured.
 *
 * @param string[] $shots The paths of its photographs.
 * @return string A style.
 */
function afoideli_catlines_scale( $shots ) {
	$box = null;
	foreach ( $shots as $src ) {
		$at = afoideli_look_frame( $src );
		if ( null === $at || 'c' !== $at[0] ) {
			return '';
		}
		$own = array( $at[1], $at[2], $at[1] + $at[3], $at[2] + $at[4] );
		$box = null === $box ? $own : array( min( $box[0], $own[0] ), min( $box[1], $own[1] ), max( $box[2], $own[2] ), max( $box[3], $own[3] ) );
	}
	$side = null === $box ? 0 : max( $box[2] - $box[0], $box[3] - $box[1] ) / 1000;
	if ( $side <= 0 ) {
		return '';
	}
	list( $fill, $most ) = AFOIDELI_CATLINES_FILL;
	return '--scale:' . round( min( $most, $fill / $side ), 3 ) . ';--x:' . round( 50 - ( $box[0] + $box[2] ) / 20, 2 ) . '%;--y:' . round( 50 - ( $box[1] + $box[3] ) / 20, 2 ) . '%';
}

/**
 * What a piece's photograph asks for: its square's width, two across to 1,050 px and four from there, as many times larger as
 * the piece is drawn.
 *
 * @param string $style afoideli_catlines_scale().
 * @return string
 */
function afoideli_catlines_sizes( $style ) {
	$times = 1 === preg_match( '/--scale:([0-9.]+)/', $style, $match ) ? max( 1, (float) $match[1] ) : 1;
	return '(max-width: 760px) ' . round( 44 * $times ) . 'vw, (max-width: 1050px) ' . round( 45 * $times ) . 'vw, ' . round( 22 * $times ) . 'vw';
}

/**
 * The products' cards made ready to print. With a finish chosen, the card is that finish: the first documented one of the
 * families chosen, its name, its own photograph and the product's page open on its article. A finish without a photograph
 * of its own shows the model's, and says so.
 *
 * @param array    $cards    Cards of afoideli_listing_slice().
 * @param string[] $families The families chosen.
 * @param string   $prefix   "" or "/en".
 * @return array
 */
function afoideli_catlines_dress( $cards, $families, $prefix ) {
	$ready = array();
	foreach ( $cards as $card ) {
		$match = null;
		foreach ( array_intersect_key( $card['finishes'], array_flip( $families ) ) as $finish ) {
			$match = null === $match || $finish['at'] < $match['at'] ? $finish : $match;
		}
		$picture        = $match['picture'] ?? $card['picture'];
		$picture['url'] = afoideli_family_media( $picture['src'] );
		$plain          = $prefix . '/products/' . $card['slug'];
		$ready[]        = array(
			'id'      => $card['id'],
			'name'    => $card['name'],
			'code'    => $card['type'],
			'plain'   => $plain,
			'path'    => $plain . ( null === $match ? '' : '?' . $match['query'] . '#sheet' ),
			'brand'   => array(
				'name' => $card['brand']['name'],
				'path' => ! empty( $card['profile'] ) ? $prefix . '/brands/' . $card['brand']['id'] : '',
			),
			'finish'  => null === $match ? '' : $match['name'],
			'generic' => null !== $match && null === $match['picture'] && '' !== $picture['src'],
			'contain' => $card['contain'],
			'style'   => $card['contain'] ? afoideli_catlines_scale( array_unique( array_merge( $card['shots'], '' !== $card['picture']['src'] ? array( $card['picture']['src'] ) : array() ) ) ) : '',
			'picture' => $picture,
		);
	}
	return $ready;
}

/**
 * The photographs the page opens on: the rooms of its collections in the approved order, all in turn, from the first.
 *
 * @param array  $sets   Collection cards.
 * @param string $prefix "" or "/en".
 * @return array As afoideli_catviews_opener() gives them.
 */
function afoideli_catlines_opener( $sets, $prefix ) {
	$deck  = afoideli_catviews_opener( array( 'lang' => '' === $prefix ? 'el' : 'en', 'sets' => array_values( array_filter( $sets, static fn( $set ) => ! empty( $set['room'] ) ) ) ) );
	$order = array_flip( array_keys( AFOIDELI_CATLINES_ROOMS ) );
	usort( $deck, static fn( $a, $b ) => ( $order[ $a['id'] ] ?? PHP_INT_MAX ) <=> ( $order[ $b['id'] ] ?? PHP_INT_MAX ) );
	foreach ( $deck as $at => $room ) {
		$deck[ $at ]['at'] = '' !== $room['at'] ? $room['at'] : ( AFOIDELI_CATLINES_ROOMS[ $room['id'] ] ?? '' );
	}
	return $deck;
}

/**
 * Everything the view and the head print.
 *
 * @param array  $hit  afoideli_catpage_route().
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_catlines_model( $hit, $lang ) {
	$definition = afoideli_catlines_definition();
	$list       = $hit['list'];
	$state      = $hit['state'];
	$labels     = afoideli_catlines_labels( $lang );
	$prefix     = 'en' === $lang ? '/en' : '';
	$path       = $prefix . '/categories/' . $hit['id'];
	$batch      = afoideli_family_batch( AFOIDELI_CATPAGE_FAMILY );
	$number     = (int) $hit['number'];
	$offset     = ( $number - 1 ) * $batch;
	$products   = 'products' === $state['view'];
	$kind       = $products ? 'product' : 'collection';
	$keys       = $state['keys'];
	$filtered   = array() !== $state['filters'];

	$cards = $state['total'] > $offset ? afoideli_listing_slice( $definition, $list, $kind, $offset, $batch, $state['filters'] ) : array();
	$first = 1 === $number;
	$sets  = $products || $filtered || ! $first ? ( $first ? afoideli_listing_slice( $definition, $list, 'collection', 0, $batch ) : array() ) : $cards;

	// A collection's card shows its own card's picture; its room is the opener's.
	$shown = array();
	foreach ( $products ? array() : $cards as $card ) {
		$picture        = $card['close'] ?? $card['picture'];
		$picture['url'] = afoideli_family_media( $picture['src'] );
		$shown[]        = array(
			'id'      => $card['id'],
			'name'    => $card['name'],
			'path'    => $prefix . '/collections/' . $card['slug'],
			'brand'   => array(
				'name' => $card['brand']['name'],
				'path' => $prefix . '/brands/' . $card['brand']['id'],
			),
			'picture' => $picture,
			'bands'   => array(),
			'code'    => '',
		);
	}
	$pieces = $products ? afoideli_catlines_dress( $cards, $keys['finish'], $prefix ) : array();

	$applied = array();
	foreach ( AFOIDELI_CATLINES_FACETS as $facet ) {
		foreach ( $keys[ $facet ] as $key ) {
			$applied[] = array(
				'text' => afoideli_catlines_held( $list, $facet )[ $key ]['text'],
				'path' => afoideli_catlines_at( $path, array( $facet => array_values( array_diff( $keys[ $facet ], array( $key ) ) ) ) + $keys, $state['view'] ),
			);
		}
	}
	$makers = array();
	foreach ( afoideli_catlines_held( $list, 'maker' ) as $id => $maker ) {
		// A maker without a record of its own is named by its id and has no profile to open.
		if ( $maker['text'] !== (string) $id ) {
			$makers[] = array(
				'name' => $maker['text'],
				'path' => $prefix . '/brands/' . $id,
			);
		}
	}
	$opener = $first ? afoideli_catlines_opener( $sets, $prefix ) : array();
	$next   = $offset + count( $cards ) < $state['total'] ? afoideli_catlines_at( afoideli_family_sequence_path( $path, $kind, $number + 1 ), $keys, '', '' ) : '';

	return array(
		'lang'         => $lang,
		'langs'        => $hit['langs'],
		'labels'       => $labels,
		'id'           => $hit['id'],
		'name'         => $hit['category']->name,
		'sub'          => null,
		'base'         => $path,
		'path'         => $path,
		'number'       => $number,
		'sequence'     => $kind,
		'here'         => afoideli_family_sequence_path( $path, $kind, $number ),
		'other'        => $hit['other'],
		'batch'        => $batch,
		'offset'       => $offset,
		'home'         => array(
			'label' => afoideli_word( $lang, 'site.common.home', 'en' === $lang ? 'Home' : 'Αρχική' ),
			'path'  => '' === $prefix ? '/' : '/en',
		),
		'trail'        => afoideli_word( $lang, 'site.shell.breadcrumb', 'en' === $lang ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' ),
		'opener'       => $opener,
		'opens'        => array() !== $opener,
		'opener_sizes' => array() !== $opener ? afoideli_tiles_room_sizes() : ( $products ? afoideli_catlines_sizes( $pieces[0]['style'] ?? '' ) : afoideli_tiles_card_sizes() ),
		'line'         => afoideli_catlines_line( $list, $state, $hit['id'], $lang, $path, $labels ),
		'state'        => $state,
		'chooser'      => afoideli_catlines_chooser( $list, $state ),
		'count'        => count( $applied ),
		'applied'      => $applied,
		'filtered'     => $filtered,
		'status'       => afoideli_family_count( $labels, $products ? 'prod' : 'coll', $state['total'] ),
		'views'        => array(
			// Where every match stands alone, «Συλλογές» leads back to all of them.
			'collections' => $state['totals']['collection'] > 0 ? afoideli_catlines_at( $path, $keys, $filtered ? 'collections' : '' ) : $path . '#browse',
			'products'    => afoideli_catlines_at( $path, $keys, 'products' ),
		),
		'here_now'     => afoideli_catlines_at( $path, $keys, $products ? 'products' : ( $filtered ? 'collections' : '' ), '' ),
		'clean'        => $products ? $path . '?view=products#browse' : $path . '#browse',
		'sets'         => $shown,
		'pieces'       => $pieces,
		'next'         => $next,
		// What the head says of the page: what it lists, by its own addresses.
		'collections'  => $shown,
		'listed'       => $state['total'],
		'products'     => array(
			'cards'  => array_map( static fn( $piece ) => array_merge( $piece, array( 'path' => $piece['plain'] ) ), $pieces ),
			'total'  => $state['total'],
			'offset' => $offset,
		),
		'colours'      => array(),
		'counts'       => array(
			'coll' => (int) ( $list['totals']['collection'] ?? 0 ),
			'prod' => (int) ( $list['totals']['product'] ?? 0 ),
		),
		'makers'       => $makers,
		'assist'       => afoideli_family_assist( $lang ),
		'template'     => 'catalogue-lines',
		'keep'         => ltrim( afoideli_catlines_at( '', $keys, $first && ( $filtered || $products ) ? $state['view'] : '', '' ), '?' ),
		'hidden'       => $filtered || $state['open'] || '' !== $state['asked'],
	);
}

/**
 * The frame with the menu's own link of the group shown marked as the page's.
 *
 * @param array|null $page The page record.
 * @param string     $line A group's key, or "".
 * @return array|null
 */
function afoideli_catlines_marked( $page, $line ) {
	if ( is_array( $page ) && '' !== $line ) {
		$page['pre'] = str_replace( ' data-line="' . $line . '"', ' data-line="' . $line . '" aria-current="page"', $page['pre'] );
	}
	return $page;
}
