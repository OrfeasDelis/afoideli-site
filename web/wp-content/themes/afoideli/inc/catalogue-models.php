<?php
/**
 * A category whose collections are chosen by model and finish (docs/design/pages/CATALOGUE_CATEGORY.md, "D-228"): sunbreaks.
 * Its page is the collections of every maker at once, on the tiles' cards, from the first screen: no opener, no maker's
 * step, no list of products. «Χώροι» shows each collection's photograph and «Μοντέλα» a whole module on the same card.
 *
 * The filters are the address (`colour`, `size`, any of a group, by keys that are the same in both languages): the server
 * answers them, and a card stays only where one documented variant has every choice (the listing's rows). The card then
 * opens its collection on that very variant. The canonical is the path alone, and a selection is kept from search engines.
 *
 * It adds to inc/catalogue-category.php, whose route, head and words it uses. Everything comes from the listing tables;
 * no record is read (D-103).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The groups of the filters, in their order. */
const AFOIDELI_CATMODELS_FACETS = array( 'colour', 'size' );

/** The most choices of a group a page offers. */
const AFOIDELI_CATMODELS_OPTIONS = 60;

/**
 * The page's own words; the rest are afoideli_catpage_labels().
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_catmodels_labels( $lang ) {
	$own = 'en' === $lang ? array(
		'settings' => 'Settings',
		'apply'    => 'Apply',
		'more_c'   => 'More collections',
		'empty'    => 'No collections for this selection.',
		'retry'    => 'Try again',
		'failed'   => 'Could not load results.',
	) : array(
		'settings' => 'Χώροι',
		'apply'    => 'Εφαρμογή',
		'more_c'   => 'Περισσότερες συλλογές',
		'empty'    => 'Δεν βρέθηκαν συλλογές για αυτές τις επιλογές.',
		'retry'    => 'Δοκιμάστε ξανά',
		'failed'   => 'Η φόρτωση δεν ολοκληρώθηκε.',
	);
	$labels     = array_merge( afoideli_catpage_labels( $lang ), $own );
	$definition = afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY );
	foreach ( AFOIDELI_CATMODELS_FACETS as $facet ) {
		$labels[ $facet ] = (string) $definition['facets'][ $facet ]['label'][ $lang ];
	}
	return $labels;
}

/**
 * What the address asks for: the choices of each group the page holds, the view, and whether the filters stand open.
 *
 * @param array  $list afoideli_listing_list().
 * @param string $lang "el" or "en".
 * @return array{choices: array, keys: array<string, string[]>, filters: array<string, int[]>, view: string, open: bool, total: int}
 */
function afoideli_catmodels_state( $list, $lang ) {
	$definition = afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY );
	$asked      = afoideli_family_query( array_merge( AFOIDELI_CATMODELS_FACETS, array( 'view', 'choose' ) ), false );
	$choices    = array();
	$keys       = array();
	$filters    = array();
	foreach ( AFOIDELI_CATMODELS_FACETS as $facet ) {
		$keys[ $facet ] = array();
		if ( empty( $list['offered'][ $facet ] ) ) {
			continue;
		}
		foreach ( afoideli_listing_all_choices( $definition, $list, $facet, AFOIDELI_CATMODELS_OPTIONS ) as $choice ) {
			$on = in_array( $choice['sample'], $asked[ $facet ] ?? array(), true );
			$choices[ $facet ][] = array(
				'key'  => $choice['sample'],
				'text' => $choice['text'],
				'on'   => $on,
			);
			if ( $on ) {
				$keys[ $facet ][]    = $choice['sample'];
				$filters[ $facet ][] = $choice['id'];
			}
		}
	}
	return array(
		'choices' => $choices,
		'keys'    => $keys,
		'filters' => $filters,
		'view'    => 'models' === ( $asked['view'][0] ?? '' ) ? 'models' : '',
		'open'    => array() !== $choices && isset( $asked['choose'] ),
		'total'   => (int) ( afoideli_listing_totals( $definition, $list, $filters, '' )['collection'] ?? 0 ),
	);
}

/**
 * An address of the page with a selection and a view.
 *
 * @param string                  $path A site path.
 * @param array<string, string[]> $keys Group → keys.
 * @param string                  $view "models" or "".
 * @return string
 */
function afoideli_catmodels_at( $path, $keys, $view ) {
	$pairs = array();
	foreach ( $keys as $facet => $chosen ) {
		foreach ( $chosen as $key ) {
			$pairs[] = $facet . '=' . rawurlencode( $key );
		}
	}
	if ( '' !== $view ) {
		$pairs[] = 'view=' . $view;
	}
	return $path . ( array() === $pairs ? '' : '?' . implode( '&', $pairs ) );
}

/**
 * The listing's cards made ready to print: the photograph or the module, the finishes' small pictures, and the address,
 * on the variant the filters found where there is one to name.
 *
 * @param array  $cards  Cards of afoideli_listing_slice().
 * @param string $id     The category.
 * @param array  $state  afoideli_catmodels_state().
 * @param string $prefix "" or "/en".
 * @return array
 */
function afoideli_catmodels_dress( $cards, $id, $state, $prefix ) {
	$chosen = array() !== $state['filters'];
	$ready  = array();
	foreach ( $cards as $card ) {
		$variant = afoideli_lcat_match( $card['variants'], $state['keys']['colour'], $state['keys']['size'] );
		$module  = 'models' === $state['view'];
		$picture = $module ? $variant['picture'] ?? null : $card['picture'];
		$picture = $picture ?? array( 'src' => '', 'width' => 0, 'height' => 0, 'alt' => '', 'position' => '' );

		$picture['url'] = afoideli_family_media( $picture['src'] );
		$strip          = array();
		foreach ( $card['variants'] as $one ) {
			if ( null !== $one['picture'] && ! isset( $strip[ $one['colour'][0] ] ) ) {
				$strip[ $one['colour'][0] ] = afoideli_picker_small( afoideli_family_media( $one['picture']['src'] ) );
			}
		}
		// The way back is this category's also where the collection is filed under another (D-228).
		$query   = array_filter( array( $card['filed'] !== $id ? 'from=' . $id : '', ( $chosen || $module ) && null !== $variant ? $variant['query'] : '' ), 'strlen' );
		$ready[] = array(
			'id'      => $card['id'],
			'name'    => $card['name'],
			'plain'   => $prefix . '/collections/' . $card['slug'],
			'path'    => $prefix . '/collections/' . $card['slug'] . ( array() === $query ? '' : '?' . implode( '&', $query ) ),
			'brand'   => array(
				'name' => $card['brand']['name'],
				'path' => $card['profile'] ? $prefix . '/brands/' . $card['brand']['id'] : '',
			),
			'module'  => $module,
			'picture' => $picture,
			'strip'   => array_slice( $strip, 0, AFOIDELI_TILES_STRIP ),
		);
	}
	return $ready;
}

/**
 * Everything the view and the head print.
 *
 * @param array  $hit  afoideli_catpage_route().
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_catmodels_model( $hit, $lang ) {
	$definition = afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY );
	$state      = $hit['state'];
	$prefix     = 'en' === $lang ? '/en' : '';
	$path       = $prefix . '/categories/' . $hit['id'];
	$batch      = afoideli_family_batch( AFOIDELI_CATPAGE_FAMILY );
	$offset     = ( $hit['number'] - 1 ) * $batch;
	$cards      = $state['total'] > $offset ? afoideli_listing_slice( $definition, $hit['list'], 'collection', $offset, $batch, $state['filters'] ) : array();
	$ready      = afoideli_catmodels_dress( $cards, $hit['id'], $state, $prefix );
	$labels     = afoideli_catmodels_labels( $lang );
	$makers     = array();
	foreach ( $ready as $card ) {
		$makers[ $card['brand']['name'] ] = $card['brand'];
	}
	$filtered = array() !== $state['filters'];
	return array(
		'lang'        => $lang,
		'langs'       => $hit['langs'],
		'labels'      => $labels,
		'id'          => $hit['id'],
		'name'        => $hit['category']->name,
		'sub'         => null,
		'base'        => $path,
		'path'        => $path,
		'number'      => (int) $hit['number'],
		'sequence'    => 'collection',
		'here'        => afoideli_family_sequence_path( $path, 'collection', (int) $hit['number'] ),
		'other'       => $hit['other'],
		'batch'       => $batch,
		'offset'      => $offset,
		'home'        => array(
			'label' => afoideli_word( $lang, 'site.common.home', 'en' === $lang ? 'Home' : 'Αρχική' ),
			'path'  => '' === $prefix ? '/' : '/en',
		),
		'cards'       => $ready,
		// What the head says of the page: a card's own address, whatever the visitor has chosen.
		'collections' => array_map( static fn( $card ) => array_merge( $card, array( 'path' => $card['plain'] ) ), $ready ),
		'products'    => array( 'cards' => array() ),
		'colours'     => array(),
		'counts'      => array(
			'coll' => (int) ( $hit['list']['totals']['collection'] ?? 0 ),
			'prod' => 0,
		),
		'makers'      => array_values( $makers ),
		'state'       => $state,
		'total'       => $state['total'],
		'filtered'    => $filtered,
		'status'      => afoideli_family_count( $labels, 'coll', $state['total'] ),
		'views'       => array(
			'settings' => afoideli_catmodels_at( $path, $state['keys'], '' ),
			'models'   => afoideli_catmodels_at( $path, $state['keys'], 'models' ),
		),
		'here_now'    => afoideli_catmodels_at( $path, $state['keys'], $state['view'] ),
		'clean'       => afoideli_catmodels_at( $path, array(), $state['view'] ),
		'next'        => $offset + count( $cards ) < $state['total'] ? afoideli_catmodels_at( afoideli_family_sequence_path( $path, 'collection', (int) $hit['number'] + 1 ), $state['keys'], $state['view'] ) : '',
		'template'    => 'catalogue-models',
		'keep'        => ltrim( afoideli_catmodels_at( '', $state['keys'], $state['view'] ), '?' ),
		'hidden'      => $filtered || '' !== $state['view'] || $state['open'],
		'opener_sizes' => afoideli_tiles_card_sizes(),
	);
}
