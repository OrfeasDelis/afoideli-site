<?php
/**
 * Natural materials (docs/design/pages/CATALOGUE_CATEGORY.md, "D-224"): the categories of AFOIDELI_LCAT_BY_MIX, whose makers
 * go material, collection, colour (D-226). The category shows its materials, the sub-categories that hold something, one large card
 * each; parquet's families are its makers (D-227); a material shows its collections on the tiles' own cards, or every colour under its collection (`view=colours`), with a close
 * view; both compare any two mixes, of one collection or of two.
 *
 * It adds to the model of inc/catalogue-category.php. Everything comes from the cards of the listing tables: no record is read
 * (D-103), and no maker or collection is named here. Which two mixes an address asks for and what they may be compared by are the
 * plugin's (afoideli_lcat_pair(), afoideli_lcat_pair_rows()). Every view has an address the server answers; the script
 * (assets/js/catalogue-category.js) fetches the same ones.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** Up to how many colours a sub-category shows whole. Over that: AFOIDELI_CATPAGE_TONES of each collection and a link to all of it. */
const AFOIDELI_MIXES_WHOLE = 96;

/**
 * The words these pages add to the family's.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_mixes_labels( $lang ) {
	return 'en' === $lang ? array(
		'rooms'     => 'Settings',
		'all_sets'  => 'All',
		'technical' => 'Technical characteristics',
		'prev'      => 'Previous',
		'next'      => 'Next',
		'sample'    => 'Request a sample',
		'samples'   => 'Request both samples',
		'close'     => 'Close',
		'no_rows'   => 'The two sheets hold no measurement in common.',
		'ask_rows'  => 'Ask for technical information',
		'unstated'  => 'Not stated',
	) : array(
		'rooms'     => 'Χώροι',
		'all_sets'  => 'Όλες',
		'technical' => 'Τεχνικά χαρακτηριστικά',
		'prev'      => 'Προηγούμενο',
		'next'      => 'Επόμενο',
		'sample'    => 'Ζητήστε δείγμα',
		'samples'   => 'Ζητήστε τα δύο δείγματα',
		'close'     => 'Κλείσιμο',
		'no_rows'   => 'Τα δύο φυλλάδια δεν έχουν κοινή μέτρηση.',
		'ask_rows'  => 'Ζητήστε τεχνικές πληροφορίες',
		'unstated'  => 'Δεν αναφέρεται',
	);
}

/**
 * The address of the form with one or two mixes named (inc/enquiry/site.php reads it).
 *
 * @param string $lang  "el" or "en".
 * @param string $type  "samples" or "info".
 * @param array  $sides [ collection, colour ] each.
 * @return string A site path.
 */
function afoideli_mixes_contact( $lang, $type, $sides ) {
	return ( 'en' === $lang ? '/en' : '' ) . '/contact?type=' . $type . '&items=' . implode( ',', array_map( static fn( $side ) => $side[0] . '.' . $side[1], $sides ) ) . '#enquiry';
}

/**
 * One value of the address: ids, and for a side of a form sent without script `<collection>.<colour>`; or "".
 *
 * @param string $name A query name.
 * @return string
 */
function afoideli_mixes_ask( $name ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- compared with the page's own ids, never printed.
	$value = isset( $_GET[ $name ] ) && is_string( $_GET[ $name ] ) ? sanitize_text_field( wp_unslash( $_GET[ $name ] ) ) : '';
	return 1 === preg_match( '/^[a-z0-9-]{1,80}(?:\.[a-z0-9-]{1,80})?$/', $value ) ? $value : '';
}

/**
 * The page's model with its collections, its colours or its two mixes.
 *
 * @param array $model The model, with its opener and neighbours (inc/catalogue-views.php).
 * @return array
 */
function afoideli_mixes_model( $model ) {
	$labels = $model['labels'] + afoideli_mixes_labels( $model['lang'] );
	$prefix = 'en' === $model['lang'] ? '/en' : '';
	$sets   = array_column( $model['sets'], null, 'id' );
	$toned  = array_filter( $sets, static fn( $set ) => array() !== $set['colours'] );
	$total  = array_sum( array_column( $toned, 'tones' ) );
	$child  = null !== $model['sub'];
	$wood   = in_array( $model['id'], AFOIDELI_LCAT_BY_MAKER, true );

	$model['labels']   = $labels;
	$model['wood']     = $wood;
	$model['settled']  = $wood && array() !== array_filter( array_merge( array(), ...array_values( array_column( $toned, 'colours' ) ) ), static fn( $colour ) => null !== ( $colour['setting'] ?? null ) );
	$model['mixes']    = true; // views/catalogue-mixes.php, inside the shared surface.
	$model['view']     = 'compare' === afoideli_catviews_ask( 'view' ) ? 'compare' : '';
	$model['query']    = array();
	$model['total']    = $total;
	$model['told']     = array_filter( array( count( $sets ) > 0 ? afoideli_family_count( $labels, 'coll', count( $sets ) ) : '', $total > 0 ? afoideli_family_count( $labels, 'colour', $total ) : '' ), 'strlen' );
	if ( $child ) {
		// Its colours are its picture: nothing opens the page, and nothing is fetched ahead.
		$model['opener'] = array();
		$model['opens']  = false;
		$model['head']   = afoideli_mixes_head( $model, $toned );
	}

	if ( 'compare' === $model['view'] && ! $wood ) {
		$model['compare'] = afoideli_mixes_compare( $model, $toned, $prefix );
		if ( null !== $model['compare'] ) {
			$model['query'] = $model['compare']['query'];
			return $model;
		}
		$model['view'] = '';
	}
	$model['view'] = '';
	if ( ! $child ) {
		list( $model['materials'], $model['loose'] ) = afoideli_mixes_materials( $model, $sets, $prefix );
		if ( 1 === $model['number'] ) {
			$model['opener'] = afoideli_mixes_opener( $model, $sets );
			$model['opens']  = 1 === count( $model['opener'] );
		}
		return $model;
	}

	// The material's collections; its colours at `view=colours`, or at an address that names a collection or a colour of them. A
	// material of one collection has nothing to choose between and shows its colours.
	$asked = afoideli_catviews_ask( 'view' );
	$rooms = $model['settled'] && 'settings' === $asked;
	if ( ( $wood || count( $sets ) > 1 ) && ! $rooms && array() === array_filter( array( isset( $toned[ afoideli_catviews_ask( 'of' ) ] ), isset( $toned[ afoideli_catviews_ask( 'in' ) ] ), 'colours' === $asked ) ) || array() === $toned ) {
		$model['view']  = 'collections';
		$model['cards'] = afoideli_mixes_cards( $sets, $prefix );
		$model['query'] = array();
		return $model;
	}

	// The colours: one collection where the address names it, else all of them.
	$of    = afoideli_catviews_ask( 'of' );
	$of    = isset( $toned[ $of ] ) ? $of : '';
	$whole = '' !== $of || $total <= AFOIDELI_MIXES_WHOLE;

	$model['series'] = count( $toned ) < 2 ? array() : array_merge(
		array( array( $labels['all_sets'], afoideli_catviews_at( $model['path'], array( 'view' => $rooms ? 'settings' : 'colours' ) ), '' === $of, $total ) ),
		array_map( static fn( $set ) => array( $set['name'], afoideli_catviews_at( $model['path'], array( 'view' => $rooms ? 'settings' : '', 'of' => $set['id'] ) ), $of === $set['id'], (int) $set['tones'] ), array_values( $toned ) )
	);
	$model['view']   = $rooms ? 'settings' : '';
	$model['ranges'] = array();
	foreach ( '' !== $of ? array( $toned[ $of ] ) : $toned as $set ) {
		if ( $rooms ) {
			// Only a colour that has its own room is shown in one.
			$set['colours'] = array_values( array_filter( $set['colours'], static fn( $colour ) => null !== ( $colour['setting'] ?? null ) ) );
			$set['tones']   = count( $set['colours'] );
			if ( 0 === $set['tones'] ) {
				continue;
			}
		}
		$shown = $whole ? $set['colours'] : array_slice( $set['colours'], 0, AFOIDELI_CATPAGE_TONES );
		$rest  = count( $shown ) < (int) $set['tones'];

		$model['ranges'][] = array(
			'id'     => $set['id'],
			'name'   => $set['name'],
			'path'   => $prefix . '/collections/' . $set['slug'],
			'lead'   => $set['lead'],
			'maker'  => $set['brand']['name'],
			// The link to the rest: this page on that collection alone, else the collection's own page. The close view steps
			// through a whole collection or is not offered.
			'every'  => ! $rest ? '' : ( $whole ? $prefix . '/collections/' . $set['slug'] . '#range' : afoideli_catviews_at( $model['path'], array( 'of' => $set['id'] ) ) ),
			'total'  => (int) $set['tones'],
			'shades' => array_map( static fn( $colour ) => afoideli_mixes_shade( $set, $colour, $prefix, $rooms ), $shown ),
		);
	}
	// The close view an address names, kept by the language link; the script opens it.
	$in  = $toned[ afoideli_catviews_ask( 'in' ) ] ?? null;
	$col = afoideli_catviews_ask( 'col' );

	$model['query'] = array( 'view' => $rooms ? 'settings' : ( '' === $of && ( $wood || count( $sets ) > 1 ) ? 'colours' : '' ), 'of' => $of ) + ( null !== $in && in_array( $col, array_column( $in['colours'], 'id' ), true ) ? array(
		'in'  => $in['id'],
		'col' => $col,
	) : array() );
	return $model;
}

/**
 * A colour as the pages print it.
 *
 * @param array  $set    Its collection's card.
 * @param array  $colour The colour.
 * @param string $prefix "" or "/en".
 * @param bool   $room   Whether it stands for its floor in a room (D-227), and opens on it.
 * @return array
 */
function afoideli_mixes_shade( $set, $colour, $prefix, $room = false ) {
	return array(
		'id'     => $colour['id'],
		'name'   => $colour['name'],
		'note'   => $colour['note'],
		'desc'   => (string) ( $colour['desc'] ?? '' ),
		'swatch' => afoideli_family_media( $colour['swatch'] ),
		'path'   => $prefix . '/collections/' . $set['slug'] . '?col=' . rawurlencode( $colour['id'] ) . ( $room ? '&mode=settings' : '' ) . '#range',
		'room'   => $room && null !== ( $colour['setting'] ?? null ) ? array( 'url' => afoideli_family_media( $colour['setting']['src'] ) ) + $colour['setting'] : null,
	);
}

/**
 * The photographs that open the category, as the tiles' (D-221): one of each collection, with its name and its maker, to its page. The
 * ones on the cards under them are left out, while two or more others remain.
 *
 * @param array $model The model, with its materials.
 * @param array $sets  The cards by id.
 * @return array
 */
function afoideli_mixes_opener( $model, $sets ) {
	if ( $model['wood'] ) {
		return afoideli_mixes_floors( $model, $sets );
	}
	$sets  = array_filter( $sets, static fn( $set ) => '' !== $set['picture']['src'] );
	$under = array_column( $model['materials'], 'shows', 'shows' );
	$rest  = array_diff_key( $sets, $under );
	$deck  = array();
	foreach ( count( $rest ) > 1 ? $rest : $sets as $set ) {
		$deck = array_merge( $deck, afoideli_catviews_opener( array( 'sets' => array( $set ) ) + $model ) );
	}
	return $deck;
}

/**
 * The floors that open parquet (D-227): each colour that has its photograph in a room, with its collection and maker, to that colour
 * in that room; without the ones on the cards below while another remains. A collection without any opens by its own picture.
 *
 * @param array $model The model, with its makers' cards.
 * @param array $sets  The cards by id.
 * @return array
 */
function afoideli_mixes_floors( $model, $sets ) {
	$deck = array();
	foreach ( $sets as $set ) {
		$own = array_filter( $set['colours'], static fn( $colour ) => null !== ( $colour['setting'] ?? null ) );
		foreach ( array() === $own ? array( null ) : $own as $colour ) {
			if ( null === $colour && '' === $set['picture']['src'] ) {
				continue;
			}
			$room   = afoideli_catviews_opener( array( 'sets' => array( null === $colour ? $set : array( 'picture' => $colour['setting'] ) + $set ) ) + $model )[0];
			$deck[] = null === $colour ? $room : array(
				'id'   => $set['id'] . '-' . $colour['id'],
				'href' => afoideli_url( afoideli_mixes_shade( $set, $colour, 'en' === $model['lang'] ? '/en' : '', true )['path'] ),
			) + $room;
		}
	}
	$under = array_filter( array_column( array_column( $model['materials'], 'picture' ), 'src' ) );
	$rest  = array_values( array_filter( $deck, static fn( $room ) => ! in_array( $room['picture']['src'], $under, true ) ) );
	return array() !== $rest ? $rest : $deck;
}

/**
 * The materials of the category: each sub-category that holds a collection, in the taxonomy's order, with its counts and the
 * photograph of its first collection that has one; and the collections that name no material, as cards.
 *
 * @param array  $model  The model.
 * @param array  $sets   The cards by id.
 * @param string $prefix "" or "/en".
 * @return array{0: array, 1: array}
 */
function afoideli_mixes_materials( $model, $sets, $prefix ) {
	$labels    = $model['labels'];
	$materials = array();
	$families  = $model['wood'] ? array_column( array_column( $sets, 'brand' ), null, 'id' ) : afoideli_family_subs( afoideli_family_term( $model['id'], $model['lang'] ), $model['id'] );
	foreach ( $families as $sub ) {
		$own = array_filter( $sets, static fn( $set ) => $sub['id'] === ( $model['wood'] ? $set['brand']['id'] : $set['sub'] ) );
		if ( array() === $own ) {
			continue;
		}
		$sets    = array_diff_key( $sets, $own );
		$colours = array_sum( array_column( $own, 'tones' ) );
		$shown   = array_values( array_filter( $own, static fn( $set ) => '' !== $set['picture']['src'] ) )[0] ?? null;

		$picture = null === $shown ? null : $shown['picture'];
		if ( $model['wood'] ) {
			// A maker's card shows a floor that is not its collection's own cover, where it has one.
			$floors  = array_filter( array_column( array_merge( array(), ...array_values( array_column( $own, 'colours' ) ) ), 'setting' ), static fn( $floor ) => null !== $floor && $floor['src'] !== ( $picture['src'] ?? '' ) );
			$picture = array_values( $floors )[0] ?? $picture;
		}

		$materials[] = array(
			'id'      => $sub['id'],
			'name'    => $sub['name'],
			'path'    => $model['base'] . '/' . $sub['id'],
			'line'    => implode( ' · ', array_filter( array( afoideli_family_count( $labels, 'coll', count( $own ) ), $colours > 0 ? afoideli_family_count( $labels, 'colour', $colours ) : '' ), 'strlen' ) ),
			'shows'   => $shown['id'] ?? '',
			'picture' => null === $picture ? null : array( 'url' => afoideli_family_media( $picture['src'] ) ) + $picture,
		);
	}
	return array( $materials, afoideli_mixes_cards( $sets, $prefix ) );
}

/**
 * Collections as the tiles' cards (views/tile-category-card.php): the photograph, the maker, the name, and the colours the record
 * chooses as its small strip.
 *
 * @param array  $sets   Cards of the listing table.
 * @param string $prefix "" or "/en".
 * @return array
 */
function afoideli_mixes_cards( $sets, $prefix ) {
	$cards = array();
	foreach ( $sets as $set ) {
		$colours = array_column( $set['colours'], null, 'id' );
		$bands   = array();
		foreach ( $set['cover'] as $id ) {
			if ( '' !== $colours[ $id ]['swatch'] ) {
				$bands[] = array(
					'url'   => afoideli_family_media( $colours[ $id ]['swatch'] ),
					'strip' => true,
				);
			}
		}
		$cards[] = array(
			'id'      => $set['id'],
			'name'    => $set['name'],
			'path'    => $prefix . '/collections/' . $set['slug'],
			'brand'   => array( 'path' => $prefix . '/brands/' . $set['brand']['id'] ) + $set['brand'],
			'picture' => array( 'url' => '' !== $set['picture']['src'] ? afoideli_family_media( $set['picture']['src'] ) : '' ) + $set['picture'],
			'bands'   => $bands,
			'species' => (string) ( $set['species'] ?? '' ),
			'summary' => $set['summary'],
			'code'    => '',
		);
	}
	return $cards;
}

/**
 * The two mixes of the address side by side.
 *
 * @param array  $model  The model.
 * @param array  $toned  The cards that have colours, by id.
 * @param string $prefix "" or "/en".
 * @return array|null Null where the page holds fewer than two colours.
 */
function afoideli_mixes_compare( $model, $toned, $prefix ) {
	$pair = afoideli_lcat_pair(
		$toned,
		array(
			'of'   => afoideli_catviews_ask( 'of' ),
			'with' => afoideli_catviews_ask( 'with' ),
			'a'    => afoideli_mixes_ask( 'a' ),
			'b'    => afoideli_mixes_ask( 'b' ),
		)
	);
	if ( null === $pair ) {
		return null;
	}
	$sides = array();
	foreach ( $pair as $side ) {
		$set     = $toned[ $side[0] ];
		$colour  = array_column( $set['colours'], null, 'id' )[ $side[1] ];
		$sides[] = array(
			'key'  => implode( '.', $side ),
			'set'  => $set['name'],
			'full' => trim( $colour['note'] . ' ' . $colour['name'] ),
		) + afoideli_mixes_shade( $set, $colour, $prefix );
	}
	return array(
		'sides'   => $sides,
		'choices' => array_map(
			static fn( $set ) => array(
				'name'    => $set['name'],
				'options' => array_map( static fn( $colour ) => array( $set['id'] . '.' . $colour['id'], trim( $colour['note'] . ' ' . $colour['name'] ) ), $set['colours'] ),
			),
			array_values( $toned )
		),
		'rows'    => afoideli_lcat_pair_rows( $toned[ $pair[0][0] ], $pair[0][1], $toned[ $pair[1][0] ], $pair[1][1] ),
		'samples' => afoideli_mixes_contact( $model['lang'], 'samples', $pair ),
		'ask'     => afoideli_mixes_contact( $model['lang'], 'info', $pair ),
		'query'   => array(
			'view' => 'compare',
			'of'   => $pair[0][0],
			'a'    => $pair[0][1],
			'with' => $pair[0][0] === $pair[1][0] ? '' : $pair[1][0],
			'b'    => $pair[1][1],
		),
	);
}

/**
 * A sub-category's own words for a search engine: its name, then its category's; its makers and each collection with its count.
 *
 * @param array $model The model.
 * @param array $toned The cards that have colours.
 * @return array{heading: string, title: string, description: string}
 */
function afoideli_mixes_head( $model, $toned ) {
	$labels = $model['labels'];
	$name   = $model['sub']['name'];
	$sets   = array_map( static fn( $set ) => $set['name'] . ' (' . afoideli_family_count( $labels, 'colour', $set['tones'] ) . ')', array_slice( array_values( $toned ), 0, 8 ) );
	return array(
		'heading'     => $name,
		'title'       => implode( ' · ', array( $name, $model['name'], $labels['business'] ) ),
		'description' => $name . ' ' . afoideli_family_series( array_column( $model['makers'], 'name' ), $labels['and'] ) . ': ' . afoideli_family_series( array() !== $sets ? $sets : array_column( $model['collections'], 'name' ), $labels['and'] ) . '.',
	);
}
