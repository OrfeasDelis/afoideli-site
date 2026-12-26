<?php
/**
 * The kitchen variation page family (docs/design/pages/KITCHEN_PRODUCT.md, D-232): every product of a kitchen collection,
 * at /products/<slug>/ and /en/products/<slug>/. Its whole photograph, with the points where a material can be looked at
 * closely; its layout and its two finishes; the appointment and the saved list; its model's selected materials; another
 * variation, of the same layout where there is one; the way back to all.
 *
 * What the kitchens' pages share is in inc/kitchen-collection.php. It reads its own record, its model's, and one bounded
 * slice of the listing tables for its siblings. The page takes its address over from the frozen pack, which sends it to
 * the model's page (inc/router.php, `native`); an address of a kitchen that has no published record is the pack's still.
 *
 * No legend, code, measurement or file is printed: they stay in the record.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it, and its lock's id. */
const AFOIDELI_KP_FAMILY = 'kitchen-product';

/**
 * The page's own words, beside those the kitchens share.
 *
 * @param string $lang "el" or "en".
 * @return array<string, mixed>
 */
function afoideli_kp_labels( $lang ) {
	return afoideli_kc_labels( $lang ) + ( 'en' === $lang ? array(
		'before'  => 'Previous variation',
		'after'   => 'Next variation',
		'enlarge' => 'Enlarge photograph',
		'whole'   => 'Full view',
		'close'   => 'Close',
		'hint'    => 'Select a point to explore the materials.',
		'also'    => 'Explore further',
		'every'   => 'All variations',
		'parts'   => array(
			'door'      => 'Door',
			'doors'     => 'Door finishes',
			'worktop'   => 'Worktop',
			'breakfast' => 'Breakfast counter',
		),
	) : array(
		'before'  => 'Προηγούμενη παραλλαγή',
		'after'   => 'Επόμενη παραλλαγή',
		'enlarge' => 'Μεγέθυνση φωτογραφίας',
		'whole'   => 'Πλήρης εικόνα',
		'close'   => 'Κλείσιμο',
		'hint'    => 'Αγγίξτε τα σημεία για να δείτε τα υλικά.',
		'also'    => 'Δείτε επίσης',
		'every'   => 'Όλες οι παραλλαγές',
		'parts'   => array(
			'door'      => 'Πόρτα',
			'doors'     => 'Υλικά πορτών',
			'worktop'   => 'Πάγκος εργασίας',
			'breakfast' => 'Πάγκος πρωινού',
		),
	) );
}

/**
 * What each picture of the page asks for (D-121).
 *
 * @return array<string, string>
 */
function afoideli_kp_sizes() {
	return array(
		'scene' => '(max-width: 760px) 100vw, (max-width: 1050px) 50vw, 55vw',
		'next'  => '(max-width: 760px) 92vw, 52vw',
	);
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * The variation a request asks for, or null. `native` tells the router that the page answers before the pack's redirect.
 *
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_kp_route( $request ) {
	$hit = afoideli_family_record_route( $request, 'product', 'afoideli_kc_is_variation' );
	return null === $hit ? null : $hit + array( 'native' => true );
}

afoideli_family_register(
	AFOIDELI_KP_FAMILY,
	array(
		'route' => 'afoideli_kp_route',
		'page'  => 'afoideli_kp_page',
		'after' => 'kitchen-collection',
	)
);

// ------------------------------------------------------------------------------------------------- the page

/**
 * The page record of a variation, of the shape of a page of the pack. Null when the frame cannot be read.
 *
 * @param array $hit     afoideli_kp_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_kp_page( $hit, $request ) {
	return afoideli_family_page(
		AFOIDELI_KP_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit ) {
			$model = afoideli_kp_model( $hit, $lang );
			return array(
				'main'    => afoideli_family_view( 'kitchen-product', array( 'afoideli_kp' => $model ) ),
				'head'    => afoideli_kp_head( $model, $frame ),
				'islands' => (object) $model['islands'],
			);
		}
	);
}

/**
 * Everything the template prints.
 *
 * @param array  $hit  afoideli_kp_route().
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_kp_model( $hit, $lang ) {
	$record = $hit['record'];
	$labels = afoideli_kp_labels( $lang );
	$prefix = 'en' === $lang ? '/en' : '';
	$set    = is_string( $record['collection'] ?? null ) ? afoideli_record( 'collection', $record['collection'] ) : null;
	$set    = afoideli_kc_is_family( $set ) ? $set : null;
	$name   = afoideli_kitchen_model( $record, $set['name'] ?? '', $lang );
	$brand  = null !== $set ? afoideli_kc_brand( $set, $prefix ) : afoideli_family_brand( (string) $record['brand'], $prefix );
	$layout = afoideli_kitchen_layout( $record );
	$photo  = afoideli_family_picture( $record['media']['card'] ?? null, $lang );
	$path   = $prefix . '/products/' . $record['slug'];

	// Its siblings, in the model's order.
	$list  = null !== $set ? afoideli_listing_list( AFOIDELI_KC_FAMILY, $lang, (string) $set['id'] ) : null;
	$cards = null !== $list ? afoideli_listing_slice( afoideli_family_definition( AFOIDELI_KC_FAMILY ), $list, 'product', 0, 96 ) : array();
	$all   = null !== $list ? $prefix . '/collections/' . $set['slug'] : null;
	$at    = array_search( (string) $record['id'], array_column( $cards, 'id' ), true );
	$total = count( $cards );
	$go    = static fn( $card ) => $prefix . '/products/' . $card['slug'];
	$near  = null;
	$also  = null;
	if ( false !== $at && $total > 1 ) {
		$near = array(
			'at'     => $at + 1,
			'total'  => (int) $list['totals']['product'],
			'before' => $go( $cards[ ( $at - 1 + $total ) % $total ] ),
			'after'  => $go( $cards[ ( $at + 1 ) % $total ] ),
		);
	}
	$others = array_values( array_filter( $cards, static fn( $card ) => (string) $record['id'] !== $card['id'] ) );
	if ( array() !== $others ) {
		$same = '' !== $layout ? array_values( array_filter( $others, static fn( $card ) => $layout === $card['layout'] ) ) : array();
		$card = $same[0] ?? $others[0];
		$also = array(
			'path'  => $go( $card ),
			'label' => implode( ' · ', array_filter( array( $card['model'], $card['setting'] ), 'strlen' ) ),
		) + $card;
	}

	$setting = afoideli_kitchen_setting( $record, $lang );
	$label   = afoideli_kitchen_label( $record, $set['name'] ?? '', $lang );
	$crumbs  = array( afoideli_family_category_step( AFOIDELI_KITCHENS, $lang, $prefix ) );
	if ( null !== $all ) {
		$crumbs[] = array(
			'label' => $name,
			'path'  => $all,
		);
	}
	$type  = afoideli_kitchen_layout_word( $record, $lang );
	$band  = afoideli_kc_band(
		array(
			'lang' => $lang,
			'name' => $label,
			'path' => $path,
		),
		$record
	);
	$save  = afoideli_kc_save(
		array(
			'id'      => $record['id'],
			'model'   => $name,
			'setting' => $setting,
			'picture' => $record['media']['card'] ?? null,
		),
		$path,
		$brand['name']
	);
	return array(
		'lang'       => $lang,
		'langs'      => $hit['langs'],
		'labels'     => $labels,
		'record'     => $record,
		'id'         => (string) $record['id'],
		'name'       => $name,
		'label'      => $label,
		'path'       => $path,
		'brand'      => $brand,
		'layout'     => $layout,
		'type'       => $type,
		'summary'    => '',
		'palette'    => implode( ' · ', afoideli_kitchen_palette( $record ) ),
		'intro'      => afoideli_family_text( $set['kitchen']['intro'] ?? $set['summary'] ?? '', $lang ),
		'photo'      => $photo,
		'points'     => null !== $photo ? afoideli_kp_points( $record, $set, $lang, $labels ) : array(),
		'near'       => $near,
		'also'       => $also,
		'all'        => $all,
		'crumbs'     => afoideli_family_trail( $lang, $prefix, $crumbs, '' !== $type ? $type : $name ),
		'highlights' => null !== $set ? afoideli_kc_highlights( $set, $lang ) : array(),
		'band'       => $band,
		'showroom'   => in_array( 'showroom', $band['types'], true ),
		'islands'    => array(
			'SaveToggle'      => array( $save ),
			'LiveEnquiryForm' => array( $band['props'] ),
		),
	);
}

/**
 * The points of the photograph: where each stands, the part it shows and its material, by name alone. None unless they were
 * placed on this very photograph; one whose material has no name is left out.
 *
 * @param array      $record The variation.
 * @param array|null $set    Its model, whose close-ups a point may name.
 * @param string     $lang   "el" or "en".
 * @param array      $labels afoideli_kp_labels().
 * @return array<int, array{x: float, y: float, part: string, material: string}>
 */
function afoideli_kp_points( $record, $set, $lang, $labels ) {
	$points = is_array( $record['kitchen']['points'] ?? null ) ? $record['kitchen']['points'] : array();
	if ( ( $points['image'] ?? null ) !== ( $record['media']['card']['src'] ?? '' ) ) {
		return array();
	}
	$doors = array();
	foreach ( is_array( $set['doorDetails'] ?? null ) ? $set['doorDetails'] : array() as $door ) {
		$doors[ (string) ( $door['id'] ?? '' ) ] = afoideli_lkit_door( $door, $lang );
	}
	$found = array();
	foreach ( is_array( $points['at'] ?? null ) ? $points['at'] : array() as $point ) {
		$names = array_filter( array_map( static fn( $material ) => is_string( $material ) ? $material : ( $doors[ $material['door'] ?? '' ] ?? '' ), (array) ( $point['materials'] ?? array() ) ), 'strlen' );
		$part  = $labels['parts'][ $point['part'] ?? '' ] ?? '';
		if ( array() !== $names && '' !== $part ) {
			$found[] = array(
				'x'        => (float) $point['x'],
				'y'        => (float) $point['y'],
				'part'     => $part,
				'material' => implode( ' · ', $names ),
			);
		}
	}
	return $found;
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * The head: the variation's whole name and its maker's; its layout and finishes, then the model's introduction; its own
 * address and its other language's; its photograph; and the structured data, an ItemPage about it with its trail.
 *
 * @param array $model afoideli_kp_model().
 * @param array $frame The language's frame.
 * @return array
 */
function afoideli_kp_head( $model, $frame ) {
	$record      = $model['record'];
	$title       = afoideli_family_seo( $record, 'title', $model['lang'] );
	$title       = '' !== $title ? $title : $model['label'] . ' · ' . $model['brand']['name'] . ' · ' . $model['labels']['business'];
	$description = afoideli_family_seo( $record, 'description', $model['lang'] );
	$description = '' !== $description ? $description : trim( $model['brand']['name'] . ' ' . $model['label'] . '. ' . $model['intro'] );
	$el          = '/products/' . $record['slug'];
	return afoideli_family_head(
		$frame,
		array(
			'title'         => $title,
			'description'   => $description,
			'path'          => $model['path'],
			'alternates'    => afoideli_family_alternates(
				array(
					'el' => $el,
					'en' => '/en' . $el,
				),
				$model['langs']
			),
			'picture'       => $model['photo'],
			'preload'       => $model['photo']['url'] ?? null,
			'preload_width' => $model['photo']['width'] ?? 0,
			'preload_sizes' => afoideli_kp_sizes()['scene'],
			'priority'      => true,
			'hidden'        => ! afoideli_family_published( $record ),
			'ld'            => static fn( $description, $canonical, $picture ) => afoideli_family_product_ld( $model, $description, $canonical, $picture, $model['label'], $model['label'] ),
		)
	);
}
