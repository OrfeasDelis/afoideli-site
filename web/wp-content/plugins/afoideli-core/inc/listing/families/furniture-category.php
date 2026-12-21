<?php
/**
 * The listing mapping of the bathroom furniture category (docs/locks/furniture-category.md, D-209): the furniture
 * collections and products, and the washbasins with their cabinet that are sanitary ware too (D-113). Its cards, search
 * and order are the sanitary category's (sanitary-category.php, whose functions it calls for its own category); its
 * types are the three general kinds of groups.php: bathroom sets, cabinets with a washbasin and tops with a washbasin.
 *
 * Pure functions on a record's JSON: tests/php/furniture-category.test.php runs them without WordPress.
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'AFOIDELI_LISTING_TEST' ) ) {
	exit;
}

/** The category this family lists: an id of content/taxonomy/categories.json. */
const AFOIDELI_LFURN_CATEGORY = 'furniture';

/**
 * What every projection needs, as the sanitary category prepares it, for this category.
 *
 * @param object $source The builder's source.
 * @param string $family The family.
 */
function afoideli_lfurn_prepare( $source, string $family ): array {
	return afoideli_lsan_prepare( $source, $family, AFOIDELI_LFURN_CATEGORY );
}

/**
 * A card, as the sanitary category makes it.
 *
 * @param string $kind    "collection" or "product".
 * @param array  $record  The record.
 * @param string $lang    "el" or "en".
 * @param array  $context afoideli_lfurn_prepare().
 */
function afoideli_lfurn_project( string $kind, array $record, string $lang, array $context ): ?array {
	return afoideli_lsan_project( $kind, $record, $lang, $context );
}

/**
 * The order of the two lists.
 *
 * @param array  $members kind → uid → what its order needs.
 * @param string $lang    "el" or "en".
 */
function afoideli_lfurn_rank( array $members, string $lang ): array {
	return afoideli_lsan_rank( $members, $lang );
}

/**
 * The search key of a typed text.
 *
 * @param string $text A text.
 */
function afoideli_lfurn_key( string $text ): string {
	return afoideli_lsan_key( $text );
}

return array(
	'family'    => 'furniture-category',
	'category'  => AFOIDELI_LFURN_CATEGORY,
	'version'   => 1,
	'page_type' => 'category',
	'kinds'     => array(
		'collection' => 'collection',
		'product'    => 'product',
	),
	// A collection is matched through its products: it shows while one of its products on the page matches.
	'through'   => array( 'collection' => 'product' ),
	'facets'    => array(
		'line'   => array(
			'id'     => 1,
			'order'  => 'given',
			'values' => array_keys( AFOIDELI_LISTING_PIECES['furniture'] ),
			'counts' => true,
			'label'  => array(
				'el' => 'Τύπος',
				'en' => 'Type',
			),
		),
		'finish' => array(
			'id'     => 2,
			'order'  => 'given',
			'values' => array_keys( AFOIDELI_LISTING_COLOURS ),
			'counts' => true,
			'label'  => array(
				'el' => 'Χρώμα',
				'en' => 'Colour',
			),
		),
		'maker'  => array(
			'id'     => 5,
			'order'  => 'text',
			'counts' => true,
			'label'  => array(
				'el' => 'Εργοστάσιο',
				'en' => 'Maker',
			),
		),
		'set'    => array(
			'id'     => 6,
			'order'  => 'text',
			'counts' => true,
			'label'  => array(
				'el' => 'Συλλογή',
				'en' => 'Collection',
			),
		),
	),
	// The record fields the mapping reads: `npm run locks:check` holds them against the schemas and the family's lock.
	'reads'     => array(
		'brand'      => array( 'name' ),
		'collection' => array( 'id', 'slug', 'name', 'brand', 'category', 'sub', 'order', 'summary', 'media.card', 'media.hero', 'colours[].swatch', 'colours[].status', 'keyFacts[].label', 'keyFacts[].value' ),
		'product'    => array( 'id', 'slug', 'name', 'brand', 'category', 'collection', 'type', 'order', 'imageMode', 'media.card', 'kind', 'mounting', 'subs', 'finishes[].id', 'finishes[].name', 'finishes[].swatch', 'finishes[].group', 'finishes[].note', 'finishes[].separate', 'keyFacts[].label', 'keyFacts[].value' ),
	),
	'prepare'   => 'afoideli_lfurn_prepare',
	'project'   => 'afoideli_lfurn_project',
	'rank'      => 'afoideli_lfurn_rank',
	'term'      => 'afoideli_lfurn_key',
);
