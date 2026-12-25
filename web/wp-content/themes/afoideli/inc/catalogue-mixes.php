<?php
/**
 * Natural materials (docs/design/pages/CATALOGUE_CATEGORY.md, "D-224"): the categories of AFOIDELI_LCAT_BY_MIX, whose makers
 * go collection, colour. The category shows its collections, each a card with a strip of its own colours; a sub-category shows
 * every colour under its collection, with a close view; both compare any two mixes, of one collection or of two.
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

	$model['labels']   = $labels;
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
	} elseif ( array() !== $model['opener'] ) {
		$model['opener'] = array( afoideli_mixes_opener( $model, $sets ) );
	}

	if ( 'compare' === $model['view'] ) {
		$model['compare'] = afoideli_mixes_compare( $model, $toned, $prefix );
		if ( null !== $model['compare'] ) {
			$model['query'] = $model['compare']['query'];
			return $model;
		}
		$model['view'] = '';
	}
	if ( ! $child ) {
		$model['materials'] = afoideli_mixes_materials( $model, $sets, $prefix );
		return $model;
	}

	// The colours: one collection where the address names it, else all of them.
	$of    = afoideli_catviews_ask( 'of' );
	$of    = isset( $toned[ $of ] ) ? $of : '';
	$whole = '' !== $of || $total <= AFOIDELI_MIXES_WHOLE;

	$model['series'] = count( $toned ) < 2 ? array() : array_merge(
		array( array( $labels['all_sets'], $model['path'] . '#browse', '' === $of, $total ) ),
		array_map( static fn( $set ) => array( $set['name'], afoideli_catviews_at( $model['path'], array( 'of' => $set['id'] ) ), $of === $set['id'], (int) $set['tones'] ), array_values( $toned ) )
	);
	$model['ranges'] = array();
	foreach ( '' !== $of ? array( $toned[ $of ] ) : $toned as $set ) {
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
			'shades' => array_map( static fn( $colour ) => afoideli_mixes_shade( $set, $colour, $prefix ), $shown ),
		);
	}
	// The close view an address names, kept by the language link; the script opens it.
	$in  = $toned[ afoideli_catviews_ask( 'in' ) ] ?? null;
	$col = afoideli_catviews_ask( 'col' );

	$model['query'] = array( 'of' => $of ) + ( null !== $in && in_array( $col, array_column( $in['colours'], 'id' ), true ) ? array(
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
 * @return array
 */
function afoideli_mixes_shade( $set, $colour, $prefix ) {
	return array(
		'id'     => $colour['id'],
		'name'   => $colour['name'],
		'note'   => $colour['note'],
		'desc'   => (string) ( $colour['desc'] ?? '' ),
		'swatch' => afoideli_family_media( $colour['swatch'] ),
		'path'   => $prefix . '/collections/' . $set['slug'] . '?col=' . rawurlencode( $colour['id'] ) . '#range',
	);
}

/**
 * The photograph that opens the category: the one the menu shows for it (`frame.menu.pictures`), else what the shared opener found; to
 * the colour its caption names, where it names one.
 *
 * @param array $model The model.
 * @param array $sets  The cards by id.
 * @return array
 */
function afoideli_mixes_opener( $model, $sets ) {
	$first  = $model['opener'][0];
	$chosen = (string) ( afoideli_frame_prepared( $model['lang'] )['pictures'][ $model['id'] ] ?? '' );
	foreach ( '' === $chosen ? array() : $sets as $set ) {
		if ( $chosen === $set['picture']['src'] ) {
			$first = afoideli_catviews_opener( array( 'sets' => array( $set ) ) + $model )[0];
			if ( '' !== $set['shows'] ) {
				break;
			}
		}
	}
	$set    = $sets[ $first['id'] ];
	$colour = array_column( $set['colours'], null, 'id' )[ $set['shows'] ] ?? null;
	return array(
		'name'  => $set['brand']['name'] . ' · ' . $set['name'],
		'maker' => null === $colour ? '' : trim( $colour['note'] . ' ' . $colour['name'] ),
		'href'  => null === $colour ? $first['href'] : afoideli_url( afoideli_mixes_shade( $set, $colour, 'en' === $model['lang'] ? '/en' : '' )['path'] ),
	) + $first;
}

/**
 * The collections of the category under the material (the sub-category) each names, in the taxonomy's order; last those that name none.
 *
 * @param array  $model  The model.
 * @param array  $sets   The cards by id.
 * @param string $prefix "" or "/en".
 * @return array
 */
function afoideli_mixes_materials( $model, $sets, $prefix ) {
	$labels    = $model['labels'];
	$subs      = array_values( afoideli_family_subs( afoideli_family_term( $model['id'], $model['lang'] ), $model['id'] ) );
	$materials = array();
	foreach ( array_merge( $subs, array( null ) ) as $sub ) {
		$own = null === $sub ? $sets : array_filter( $sets, static fn( $set ) => $sub['id'] === $set['sub'] );
		if ( array() === $own ) {
			continue;
		}
		$sets    = array_diff_key( $sets, $own );
		$path    = null === $sub ? '' : $model['base'] . '/' . $sub['id'];
		$colours = array_sum( array_column( $own, 'tones' ) );
		$brands  = array_column( array_column( $own, 'brand' ), 'name', 'id' );
		// «Euval Terrazzo»: the one maker of a material, by both names.
		$after       = 1 === count( $brands ) && null !== $sub ? ' ' . $sub['name'] : '';
		$materials[] = array(
			'name'   => $sub['name'] ?? $labels['collections'],
			'path'   => $path,
			'makers' => array_map(
				static fn( $id, $name ) => array(
					'name' => $name . $after,
					'path' => $prefix . '/brands/' . $id,
				),
				array_keys( $brands ),
				$brands
			),
			'counts' => array_filter( array( afoideli_family_count( $labels, 'coll', count( $own ) ), $colours > 0 ? afoideli_family_count( $labels, 'colour', $colours ) : '' ), 'strlen' ),
			'links'  => '' === $path || 0 === $colours ? array() : array_merge(
				array( array( $labels['every'], $path ) ),
				$colours > 1 ? array( array( $labels['compare'], afoideli_catviews_at( $path, array( 'view' => 'compare' ) ) ) ) : array()
			),
			'cards'  => array_map( static fn( $set ) => afoideli_mixes_card( $set, $labels, $prefix ), array_values( $own ) ),
		);
	}
	return $materials;
}

/**
 * A collection's card: the strip its record chooses, of the colours whose picture is on file; where none is, one frame that says so. A
 * collection without colours shows its own picture.
 *
 * @param array  $set    The card of the listing table.
 * @param array  $labels The labels.
 * @param string $prefix "" or "/en".
 * @return array
 */
function afoideli_mixes_card( $set, $labels, $prefix ) {
	$colours = array_column( $set['colours'], null, 'id' );
	$strip   = array() === $colours ? array( $set['picture']['src'] ) : array_map( static fn( $id ) => $colours[ $id ]['swatch'], $set['cover'] );
	return array(
		'id'    => $set['id'],
		'name'  => $set['name'],
		'path'  => $prefix . '/collections/' . $set['slug'],
		'strip' => array_map( 'afoideli_family_media', array_values( array_filter( $strip, 'strlen' ) ) ),
		'line'  => $set['tones'] > 0 ? afoideli_family_count( $labels, 'colour', $set['tones'] ) : '',
	);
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
