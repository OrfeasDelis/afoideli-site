<?php
/**
 * The listing mapping of the catalogue category pages (docs/locks/catalogue-category.md, D-216): one page family for
 * every category that has no listing of its own, natural materials, parquet, shading, accessories, wall panels,
 * radiators, wellness, mirrors and kitchens. Each category is one `sub` of the family, named by its id, and holds two
 * lists: its collections, in the listings' order, and its products. A sub-category that a collection names is a page too,
 * `<category>-<sub>`.
 *
 * The same tables hold, under each collection's id, that collection's products in every category. A product's page
 * reads from there the other products of its collection, and never a record (D-103, inc/browse.php of the theme).
 *
 * Pure functions on a record's JSON: tests/php/catalogue-category.test.php runs them without WordPress.
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'AFOIDELI_LISTING_TEST' ) ) {
	exit;
}

/** The categories this family draws: ids of content/taxonomy/categories.json. The others have a listing of their own. */
const AFOIDELI_LCAT_CATEGORIES = array( 'natural-materials', 'parquet', 'shading', 'accessories', 'wall-panels', 'radiators', 'wellness', 'mirrors', 'kitchens' );

/** The most colours a collection's card holds: what its category shows where it has no products to list. */
const AFOIDELI_LCAT_COLOURS = 24;

/**
 * General kinds for the two categories whose makers print a type of their own for nearly every piece: a word of the
 * type line in English, and the kind it is shown under. The first that matches holds. Within a collection the products
 * stand in the order of these kinds. Other categories print few
 * types, and their own words are the choices.
 */
const AFOIDELI_LCAT_KINDS = array(
	'accessories' => array(
		array( '/toilet.?paper/u', 'paper', 'Χαρτοθήκες', 'Paper holders' ),
		array( '/towel/u', 'towels', 'Πετσέτες', 'Towels' ),
		array( '/\bhook/u', 'hooks', 'Άγκιστρα', 'Hooks' ),
		array( '/soap|tumbler|toothbrush|kleenex|tray|utensil|trash/u', 'basin', 'Νιπτήρας', 'Basin area' ),
		array( '/brush|flush plate/u', 'wc', 'Λεκάνη', 'WC' ),
		array( '/handle/u', 'handles', 'Χειρολαβές ντους', 'Shower handles' ),
		array( '/waste|trap/u', 'wastes', 'Βαλβίδες και σιφώνια', 'Wastes and traps' ),
	),
	'radiators'   => array(
		array( '/radiator/u', 'radiators', 'Σώματα', 'Radiators' ),
		array( '/shelf/u', 'shelves', 'Ράφια', 'Shelves' ),
		array( '/towel/u', 'towels', 'Κρεμάστρες πετσετών', 'Towel rails' ),
		array( '/thermostat/u', 'thermostats', 'Θερμοστάτες', 'Thermostats' ),
	),
);

/** The categories whose makers name a product by its code: such a card leads with the type, the code after it. */
const AFOIDELI_LCAT_CODED = array( 'accessories', 'taps' );

/**
 * What every projection needs of the whole catalogue, read once: the makers' names, and each collection's name,
 * address, category and number of products.
 *
 * @param object $source The builder's source.
 * @param string $family The family.
 */
function afoideli_lcat_prepare( $source, string $family ): array {
	$context = array(
		'family'      => $family,
		'brands'      => array(),
		'collections' => array(),
	);
	foreach ( $source->records( 'brand' ) as $uid => $record ) {
		$context['brands'][ $uid ] = is_string( $record['name'] ?? null ) && '' !== $record['name'] ? $record['name'] : (string) $uid;
	}
	foreach ( $source->records( 'collection' ) as $uid => $record ) {
		$context['collections'][ $uid ] = array(
			'name'     => (string) ( $record['name'] ?? '' ),
			'category' => (string) ( $record['category'] ?? '' ),
			'sub'      => $record['sub'] ?? null,
			'products' => array(),
		);
	}
	foreach ( $source->records( 'product' ) as $uid => $record ) {
		$set = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
		foreach ( $source->langs() as $lang ) {
			if ( isset( $context['collections'][ $set ] ) && $source->published( 'product', (string) $uid, $lang ) ) {
				$context['collections'][ $set ]['products'][ $lang ] = ( $context['collections'][ $set ]['products'][ $lang ] ?? 0 ) + 1;
			}
		}
	}
	return $context;
}

/**
 * The pages of the family a record stands on: its category, and its sub-category where its collection names one.
 *
 * @param string $category A category.
 * @param mixed  $sub      The collection's `sub`.
 * @return string[]
 */
function afoideli_lcat_subs( string $category, $sub ): array {
	if ( ! in_array( $category, AFOIDELI_LCAT_CATEGORIES, true ) ) {
		return array();
	}
	return is_string( $sub ) && '' !== $sub ? array( $category, $category . '-' . $sub ) : array( $category );
}

/**
 * The kind a product is filtered by: its category's general kind, else its own type line. Null where neither says one.
 *
 * @param array  $record   A product.
 * @param string $category Its category.
 * @param string $lang     "el" or "en".
 * @return array{0: string, 1: string}|null The key and the words.
 */
function afoideli_lcat_kind( array $record, string $category, string $lang ): ?array {
	$type = trim( afoideli_listing_text( $record['type'] ?? '', 'en' ) );
	if ( '' === $type ) {
		return null;
	}
	if ( isset( AFOIDELI_LCAT_KINDS[ $category ] ) ) {
		foreach ( AFOIDELI_LCAT_KINDS[ $category ] as list( $words, $key, $el, $en ) ) {
			if ( preg_match( $words, mb_strtolower( $type, 'UTF-8' ) ) ) {
				return array( $key, 'en' === $lang ? $en : $el );
			}
		}
		return null;
	}
	return array( afoideli_listing_value_key( $type ), trim( afoideli_listing_text( $record['type'], $lang ) ) );
}

/**
 * A record as a card, or null when it stands on none of the family's pages.
 *
 * @param string $kind    "collection" or "product".
 * @param array  $record  The record.
 * @param string $lang    "el" or "en".
 * @param array  $context afoideli_lcat_prepare().
 */
function afoideli_lcat_project( string $kind, array $record, string $lang, array $context ): ?array {
	if ( ! is_string( $record['slug'] ?? null ) || '' === $record['slug'] || ! is_string( $record['id'] ?? null ) ) {
		return null;
	}
	$name     = afoideli_listing_text( $record['name'] ?? '', $lang );
	$brand_id = (string) ( $record['brand'] ?? '' );
	$brand    = array(
		'id'   => $brand_id,
		'name' => (string) ( $context['brands'][ $brand_id ] ?? $brand_id ),
	);
	$order    = is_int( $record['order'] ?? null ) || is_float( $record['order'] ?? null ) ? $record['order'] : null;

	if ( 'collection' === $kind ) {
		$category = (string) ( $record['category'] ?? '' );
		if ( ! in_array( $category, AFOIDELI_LCAT_CATEGORIES, true ) ) {
			return null;
		}
		$picture = afoideli_listing_room_picture( $record, $lang );
		$colours = array();
		$tones   = 0;
		foreach ( is_array( $record['colours'] ?? null ) ? $record['colours'] : array() as $colour ) {
			if ( ! is_array( $colour ) || 'unavailable' === ( $colour['status'] ?? '' ) || ! is_string( $colour['swatch'] ?? null ) || '' === $colour['swatch'] || ! is_string( $colour['id'] ?? null ) ) {
				continue;
			}
			if ( ++$tones > AFOIDELI_LCAT_COLOURS ) {
				continue;
			}
			$colours[] = array(
				'id'     => $colour['id'],
				'name'   => afoideli_listing_text( $colour['name'] ?? '', $lang ),
				'note'   => afoideli_listing_text( $colour['note'] ?? '', $lang ),
				'swatch' => $colour['swatch'],
			);
		}
		return array(
			'card'   => array(
				'id'       => $record['id'],
				'slug'     => $record['slug'],
				'name'     => $name,
				'brand'    => $brand,
				'category' => $category,
				'summary'  => afoideli_listing_text( $record['summary'] ?? '', $lang ),
				'picture'  => $picture,
				'products' => (int) ( $context['collections'][ $record['id'] ]['products'][ $lang ] ?? 0 ),
				'colours'  => $colours,
				'tones'    => $tones,
			),
			'set'    => $record['id'],
			'subs'   => afoideli_lcat_subs( $category, $record['sub'] ?? null ),
			'search' => array( afoideli_listing_plain_key( $brand['name'] . ' ' . $name ) ),
			'rows'   => array(),
			'sort'   => array(
				'order'    => $order,
				'name'     => $name,
				'pictured' => '' !== $picture['src'],
			),
		);
	}

	$set      = is_string( $record['collection'] ?? null ) && isset( $context['collections'][ $record['collection'] ] ) ? $record['collection'] : '';
	$parent   = '' !== $set ? $context['collections'][ $set ] : array();
	$category = is_string( $record['category'] ?? null ) && '' !== $record['category'] ? $record['category'] : (string) ( $parent['category'] ?? '' );
	$listed   = in_array( $category, AFOIDELI_LCAT_CATEGORIES, true );
	if ( ! $listed && '' === $set ) {
		return null;
	}
	$picture = afoideli_listing_picture( $record, $lang );
	$type    = trim( afoideli_listing_text( $record['type'] ?? '', $lang ) );
	$row     = array( 'maker' => array( array( $brand_id, $brand['name'] ) ) );
	if ( '' !== $set ) {
		$row['set'] = array( array( $set, $parent['name'] ) );
	}
	$own = afoideli_lcat_kind( $record, $category, $lang );
	if ( null !== $own ) {
		$row['line'] = array( $own );
	}
	$coded = '' !== $type && in_array( $category, AFOIDELI_LCAT_CODED, true ) && 1 !== preg_match( '/\p{Ll}/u', $name );
	return array(
		'card'   => array(
			'id'      => $record['id'],
			'slug'    => $record['slug'],
			'name'    => $coded ? $type : $name,
			'brand'   => $brand,
			'type'    => $coded ? $name : $type,
			'set'     => (string) ( $parent['name'] ?? '' ),
			'contain' => 'context' !== ( $record['imageMode'] ?? 'isolated' ),
			'picture' => $picture,
		),
		'set'    => $set,
		'subs'   => array_merge( afoideli_lcat_subs( $category, $parent['sub'] ?? null ), '' !== $set ? array( $set ) : array() ),
		'search' => array( afoideli_listing_plain_key( implode( ' ', array( $brand['name'], $parent['name'] ?? '', $name, $type ) ) ) ),
		'rows'   => $listed ? array( $row ) : array(),
		'sort'   => array(
			'order'    => $order,
			'name'     => $name,
			'pictured' => '' !== $picture['src'],
			'set'      => $set,
			'kind'     => null === $own ? 99 : array_search( $own[0], array_column( AFOIDELI_LCAT_KINDS[ $category ] ?? array(), 1 ), true ),
		),
	);
}

/**
 * The order of a page's two lists. Collections and the products of one collection: a pictured one first, then the
 * record's kind where the category has general kinds, its `order`, then its name. A category's products: the same order within each collection, and one collection's
 * after another in turn, so that the first cards show them all.
 *
 * @param array  $members kind → uid → the `sort` of its projection.
 * @param string $lang    "el" or "en".
 */
function afoideli_lcat_rank( array $members, string $lang ): array {
	$order = array();
	foreach ( $members as $kind => $sorts ) {
		$ids = array_map( 'strval', array_keys( $sorts ) );
		usort(
			$ids,
			static function ( $a, $b ) use ( $sorts, $lang ) {
				$one = $sorts[ $a ];
				$two = $sorts[ $b ];
				return ( $two['pictured'] <=> $one['pictured'] )
					?: ( (int) ( $one['kind'] ?? 0 ) <=> (int) ( $two['kind'] ?? 0 ) )
					?: ( ( null === $one['order'] ) <=> ( null === $two['order'] ) )
					?: ( $one['order'] <=> $two['order'] )
					?: afoideli_listing_compare( $one['name'], $two['name'], $lang )
					?: strcmp( $a, $b );
			}
		);
		if ( 'product' === $kind ) {
			$pictured = array();
			$plain    = array();
			foreach ( $ids as $id ) {
				if ( $sorts[ $id ]['pictured'] ) {
					$pictured[ (string) $sorts[ $id ]['set'] ][] = $id;
				} else {
					$plain[] = $id;
				}
			}
			ksort( $pictured );
			$ids = array_merge( afoideli_listing_round_robin( $pictured ), $plain );
		}
		$order[ $kind ] = $ids;
	}
	return $order;
}

return array(
	'family'    => 'catalogue-category',
	'category'  => 'all',
	'version'   => 2,
	'page_type' => 'list',
	'kinds'     => array(
		'collection' => 'collection',
		'product'    => 'product',
	),
	'facets'    => array(
		'line'  => array(
			'id'         => 1,
			'order'      => 'count',
			'count_kind' => 'product',
			'label'      => array(
				'el' => 'Είδος',
				'en' => 'Type',
			),
		),
		'set'   => array(
			'id'    => 2,
			'order' => 'text',
			'label' => array(
				'el' => 'Συλλογή',
				'en' => 'Collection',
			),
		),
		'maker' => array(
			'id'    => 3,
			'order' => 'text',
			'label' => array(
				'el' => 'Εργοστάσιο',
				'en' => 'Maker',
			),
		),
	),
	'reads'     => array(
		'brand'      => array( 'name' ),
		'collection' => array( 'id', 'slug', 'name', 'brand', 'category', 'sub', 'order', 'summary', 'media.card', 'media.hero', 'colours[].id', 'colours[].name', 'colours[].note', 'colours[].swatch', 'colours[].status' ),
		'product'    => array( 'id', 'slug', 'name', 'brand', 'category', 'collection', 'type', 'order', 'imageMode', 'media.card' ),
	),
	'prepare'   => 'afoideli_lcat_prepare',
	'project'   => 'afoideli_lcat_project',
	'rank'      => 'afoideli_lcat_rank',
);
