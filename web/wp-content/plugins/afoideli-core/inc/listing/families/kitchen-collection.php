<?php
/**
 * The listing mapping of the kitchens (docs/locks/kitchen-collection.md, docs/design/pages/KITCHEN_COLLECTION.md): what the
 * import prepares so that a kitchen's pages read their variations as a bounded slice of the listing tables and never their
 * records (D-103, D-196, D-230).
 *
 * Each kitchen collection is a page of this family, `sub` being the collection's id: its variations (the collection's
 * products) are the page's cards, in the order the maker numbers them. The page of every kitchen (`sub` empty) is what
 * the Kitchens category reads: each model as one card, and every variation after its model's.
 *
 * A variation's card holds its model's name, its layout and its two finishes (inc/kitchens.php), never the maker's number,
 * its photograph, and the upright and the closer view where the record has one. A model's card holds its maker, Afoi
 * Deli's paragraph, its room, the close-up laid over it, and how many variations it has of each layout.
 *
 * The one filter group is the layout, read from the maker's caption (`type`), never from a picture.
 *
 * Pure functions on a record's JSON: tests/php/kitchen-collection.test.php runs them without WordPress. No record is
 * named here.
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'AFOIDELI_LISTING_TEST' ) ) {
	exit;
}

/**
 * A picture as a card holds it, or null where the record gives none.
 *
 * @param mixed  $image An ImageRef.
 * @param string $lang  "el" or "en".
 */
function afoideli_lkit_picture( $image, string $lang ): ?array {
	$picture = is_array( $image ) ? afoideli_listing_picture( array( 'media' => array( 'card' => $image ) ), $lang ) : array( 'src' => '' );
	return '' === $picture['src'] ? null : $picture;
}

/**
 * The words under a close-up: its short name, else the maker's.
 *
 * @param array  $door Of a collection's `doorDetails`.
 * @param string $lang "el" or "en".
 */
function afoideli_lkit_door( array $door, string $lang ): string {
	$label = trim( afoideli_listing_text( $door['label'] ?? '', $lang ) );
	return '' !== $label ? $label : trim( afoideli_listing_text( $door['name'] ?? '', $lang ) );
}

/**
 * What every projection needs of the whole catalogue, read once: the makers' names; the kitchen collections, the
 * languages each is published in and how many variations it has of each layout.
 *
 * @param object $source The builder's source: records(), published(), langs().
 * @param string $family The family.
 * @return array
 */
function afoideli_lkit_prepare( $source, string $family ): array {
	$context = array(
		'family'      => $family,
		'brands'      => array(),
		'collections' => array(),
	);
	foreach ( $source->records( 'brand' ) as $uid => $record ) {
		$context['brands'][ (string) $uid ] = array(
			'name' => (string) ( $record['name'] ?? $uid ),
			'slug' => (string) ( $record['slug'] ?? $uid ),
		);
	}
	foreach ( $source->records( 'collection' ) as $uid => $record ) {
		if ( AFOIDELI_KITCHENS !== ( $record['category'] ?? null ) || ! is_string( $record['slug'] ?? null ) || '' === $record['slug'] ) {
			continue;
		}
		$on = array();
		foreach ( $source->langs() as $lang ) {
			if ( $source->published( 'collection', (string) $uid, $lang ) ) {
				$on[ $lang ] = true;
			}
		}
		$context['collections'][ (string) $uid ] = array(
			'on'      => $on,
			'name'    => $record['name'] ?? '',
			'order'   => is_int( $record['order'] ?? null ) || is_float( $record['order'] ?? null ) ? $record['order'] : PHP_INT_MAX,
			'layouts' => array(),
		);
	}
	foreach ( $source->records( 'product' ) as $uid => $record ) {
		$set = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
		if ( ! isset( $context['collections'][ $set ] ) ) {
			continue;
		}
		$layout = afoideli_kitchen_layout( $record );
		foreach ( $source->langs() as $lang ) {
			if ( $source->published( 'product', (string) $uid, $lang ) ) {
				$context['collections'][ $set ]['layouts'][ $lang ][ $layout ] = ( $context['collections'][ $set ]['layouts'][ $lang ][ $layout ] ?? 0 ) + 1;
			}
		}
	}
	return $context;
}

/**
 * A model as the Kitchens page shows it.
 *
 * @param array  $record  A kitchen collection.
 * @param string $lang    "el" or "en".
 * @param array  $context afoideli_lkit_prepare().
 * @return array
 */
function afoideli_lkit_model( array $record, string $lang, array $context ): array {
	$own    = is_array( $record['kitchen'] ?? null ) ? $record['kitchen'] : array();
	$brand  = (string) ( $record['brand'] ?? '' );
	$lead   = trim( afoideli_listing_text( $own['lead'] ?? '', $lang ) );
	$detail = null;
	foreach ( is_array( $record['doorDetails'] ?? null ) ? $record['doorDetails'] : array() as $door ) {
		if ( is_array( $door ) && isset( $own['detail'] ) && $own['detail'] === ( $door['id'] ?? null ) ) {
			$detail = afoideli_lkit_picture( $door['image'] ?? null, $lang );
			if ( null !== $detail ) {
				$detail['name'] = afoideli_lkit_door( $door, $lang );
			}
		}
	}
	return array(
		'id'      => $record['id'],
		'slug'    => $record['slug'],
		'name'    => afoideli_listing_text( $record['name'] ?? '', $lang ),
		'brand'   => array( 'id' => $brand ) + ( $context['brands'][ $brand ] ?? array(
			'name' => $brand,
			'slug' => $brand,
		) ),
		'lead'    => '' !== $lead ? $lead : trim( afoideli_listing_text( $record['summary'] ?? '', $lang ) ),
		'picture' => afoideli_lkit_picture( $own['image'] ?? null, $lang ) ?? afoideli_lkit_picture( $record['media']['hero'] ?? null, $lang ) ?? afoideli_lkit_picture( $record['media']['card'] ?? null, $lang ),
		'detail'  => $detail,
		'layouts' => (object) ( $context['collections'][ $record['id'] ]['layouts'][ $lang ] ?? array() ),
	);
}

/**
 * A record as a card, or null when it is not one of the family.
 *
 * @param string $kind    "collection" or "product".
 * @param array  $record  The record.
 * @param string $lang    "el" or "en".
 * @param array  $context afoideli_lkit_prepare().
 * @return array|null
 */
function afoideli_lkit_project( string $kind, array $record, string $lang, array $context ): ?array {
	if ( ! is_string( $record['slug'] ?? null ) || '' === $record['slug'] || ! is_string( $record['id'] ?? null ) ) {
		return null;
	}
	$set    = 'collection' === $kind ? $record['id'] : ( is_string( $record['collection'] ?? null ) ? $record['collection'] : '' );
	$parent = $context['collections'][ $set ] ?? null;
	if ( null === $parent || empty( $parent['on'][ $lang ] ) ) {
		return null;
	}
	$sort = array(
		'order' => $parent['order'],
		'model' => afoideli_listing_text( $parent['name'], $lang ),
		'set'   => $set,
		// The maker's own name, for the order alone: it never leaves the tables.
		'name'  => afoideli_listing_text( $record['name'] ?? '', $lang ),
	);
	if ( 'collection' === $kind ) {
		return array(
			'card'   => afoideli_lkit_model( $record, $lang, $context ),
			'set'    => $set,
			'subs'   => array(),
			'search' => array(),
			'rows'   => array(),
			'sort'   => $sort,
		);
	}
	if ( 'product' !== $kind ) {
		return null;
	}
	$layout = afoideli_kitchen_layout( $record );
	return array(
		'card'   => array(
			'id'       => $record['id'],
			'slug'     => $record['slug'],
			'model'    => afoideli_kitchen_model( $record, $parent['name'], $lang ),
			'maker'    => $context['brands'][ (string) ( $record['brand'] ?? '' ) ]['name'] ?? '',
			'setting'  => afoideli_kitchen_setting( $record, $lang ),
			'layout'   => $layout,
			'type'     => afoideli_kitchen_layout_word( $record, $lang ),
			'palette'  => afoideli_kitchen_palette( $record ),
			'picture'  => afoideli_lkit_picture( $record['media']['card'] ?? null, $lang ),
			'portrait' => afoideli_lkit_picture( $record['kitchen']['portrait'] ?? null, $lang ),
			'detail'   => afoideli_lkit_picture( $record['kitchen']['detail'] ?? null, $lang ),
		),
		'set'    => $set,
		'subs'   => array( $set ),
		'search' => array(),
		'rows'   => '' === $layout ? array() : array( array( 'layout' => array( array( $layout, AFOIDELI_KITCHEN_LAYOUTS[ $layout ][ $lang ] ) ) ) ),
		'sort'   => $sort,
	);
}

/**
 * The order of a page's cards: the models in the catalogue's order, then by name; under each its variations by the
 * maker's name as numbers read («3» before «3.1» before «4»), then by id.
 *
 * @param array  $members kind → uid → the `sort` of its projection.
 * @param string $lang    "el" or "en".
 * @return array<string, string[]>
 */
function afoideli_lkit_rank( array $members, string $lang ): array {
	$order = array();
	foreach ( $members as $kind => $sorts ) {
		$ids = array_map( 'strval', array_keys( $sorts ) );
		usort(
			$ids,
			static function ( $a, $b ) use ( $sorts, $lang ) {
				$one = $sorts[ $a ];
				$two = $sorts[ $b ];
				return ( $one['order'] <=> $two['order'] )
					?: afoideli_listing_compare( (string) $one['model'], (string) $two['model'], $lang )
					?: strcmp( (string) $one['set'], (string) $two['set'] )
					?: strnatcasecmp( (string) $one['name'], (string) $two['name'] )
					?: strcmp( $a, $b );
			}
		);
		$order[ $kind ] = $ids;
	}
	return $order;
}

return array(
	'family'    => 'kitchen-collection',
	'category'  => AFOIDELI_KITCHENS,
	'version'   => 2,
	'page_type' => 'collection',
	'kinds'     => array(
		'collection' => 'collection',
		'product'    => 'product',
	),
	'facets'    => array(
		'layout' => array(
			'id'     => 1,
			'order'  => 'given',
			'values' => array_keys( AFOIDELI_KITCHEN_LAYOUTS ),
			'label'  => array(
				'el' => 'Διάταξη',
				'en' => 'Layout',
			),
		),
	),
	// The record fields the mapping reads: `npm run locks:check` holds them against the schemas and the family's lock.
	'reads'     => array(
		'brand'      => array( 'name', 'slug' ),
		'collection' => array( 'id', 'slug', 'name', 'brand', 'category', 'order', 'summary', 'media.hero', 'media.card', 'kitchen.lead', 'kitchen.image', 'kitchen.detail', 'doorDetails[].id', 'doorDetails[].name', 'doorDetails[].label', 'doorDetails[].image' ),
		'product'    => array( 'id', 'slug', 'name', 'brand', 'collection', 'type', 'media.card', 'kitchen.palette', 'kitchen.portrait', 'kitchen.detail' ),
	),
	'prepare'   => 'afoideli_lkit_prepare',
	'project'   => 'afoideli_lkit_project',
	'rank'      => 'afoideli_lkit_rank',
);
