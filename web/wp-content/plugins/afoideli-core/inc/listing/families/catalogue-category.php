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

/** The categories whose collections are chosen by colour (D-217): their cards carry what the colours are compared and ordered by (D-223). */
const AFOIDELI_LCAT_BY_COLOUR = array( 'natural-materials', 'parquet' );

/** The narrowest photograph, in pixels, that opens a category as a room (D-221, D-223). */
const AFOIDELI_LCAT_ROOM = 1200;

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
			'uses'     => array(),
		);
	}
	foreach ( $source->records( 'product' ) as $uid => $record ) {
		$set = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
		foreach ( $source->langs() as $lang ) {
			if ( isset( $context['collections'][ $set ] ) && $source->published( 'product', (string) $uid, $lang ) ) {
				$context['collections'][ $set ]['products'][ $lang ] = ( $context['collections'][ $set ]['products'][ $lang ] ?? 0 ) + 1;
				if ( ( $record['category'] ?? $context['collections'][ $set ]['category'] ) === $context['collections'][ $set ]['category'] ) {
					foreach ( afoideli_lcat_uses( $record, null ) as $use ) {
						$context['collections'][ $set ]['uses'][ $lang ][ $use ] = true;
					}
				}
			}
		}
	}
	return $context;
}

/**
 * The sub-categories a product stands on: its own `subs` (a cabin that is a sauna and a hammam has both, D-223), else
 * its collection's `sub`.
 *
 * @param array $record A product.
 * @param mixed $sub    Its collection's `sub`.
 * @return string[]
 */
function afoideli_lcat_uses( array $record, $sub ): array {
	$own = is_array( $record['subs'] ?? null ) ? array_filter( $record['subs'], static fn( $id ) => is_string( $id ) && '' !== $id ) : array();
	return array() !== $own ? array_values( array_unique( $own ) ) : ( is_string( $sub ) && '' !== $sub ? array( $sub ) : array() );
}

/**
 * The pages of the family a record stands on: its category, and each of its sub-categories.
 *
 * @param string   $category A category.
 * @param string[] $uses     Its sub-categories.
 * @return string[]
 */
function afoideli_lcat_subs( string $category, array $uses ): array {
	if ( ! in_array( $category, AFOIDELI_LCAT_CATEGORIES, true ) ) {
		return array();
	}
	return array_merge( array( $category ), array_map( static fn( $use ) => $category . '-' . $use, array_values( array_unique( $uses ) ) ) );
}

/**
 * The colours of a collection side by side, from its technical table: each row with the value of each colour, joined by
 * the colour's own code and name in the column's heading and never by its place. A heading that is no colour is the
 * requirement. Null unless two colours or more have a column of their own, each named by one heading alone.
 *
 * @param array  $record  A collection.
 * @param array  $colours The colours of its card.
 * @param string $lang    "el" or "en".
 * @return array|null { columns: string[] (colour ids), rows: [ { label, norm, need, values: { id: text } } ] }
 */
function afoideli_lcat_compare( array $record, array $colours, string $lang ): ?array {
	$table = is_array( $record['technical'] ?? null ) ? $record['technical'] : array();
	$heads = is_array( $table['columns'] ?? null ) ? $table['columns'] : array();
	$at    = array();
	foreach ( $colours as $colour ) {
		$key  = afoideli_listing_plain_key( $colour['note'] . ' ' . $colour['name'] );
		$hits = array_keys( array_filter( $heads, static fn( $head ) => afoideli_listing_plain_key( afoideli_listing_text( $head, $lang ) ) === $key ) );
		if ( 1 === count( $hits ) ) {
			$at[ $colour['id'] ] = (int) $hits[0];
		}
	}
	if ( count( $at ) < 2 || count( array_unique( $at ) ) !== count( $at ) ) {
		return null;
	}
	$need = array_values( array_diff( array_keys( $heads ), $at ) );
	$need = 1 === count( $need ) ? (int) $need[0] : null;
	$rows = array();
	foreach ( is_array( $table['rows'] ?? null ) ? $table['rows'] : array() as $row ) {
		$values = is_array( $row['values'] ?? null ) ? array_values( $row['values'] ) : array();
		if ( count( $values ) !== count( $heads ) ) {
			continue; // A row that does not fill its columns says nothing certain of any colour.
		}
		$rows[] = array(
			'label'  => afoideli_listing_text( $row['label'] ?? '', $lang ),
			'norm'   => afoideli_listing_text( $row['norm'] ?? '', $lang ),
			'need'   => null === $need ? '' : afoideli_listing_text( $values[ $need ], $lang ),
			'values' => array_map( static fn( $i ) => afoideli_listing_text( $values[ $i ], $lang ), $at ),
		);
	}
	return array() === $rows ? null : array(
		'columns' => array_keys( $at ),
		'need'    => null === $need ? '' : afoideli_listing_text( $heads[ $need ], $lang ),
		'rows'    => $rows,
	);
}

/**
 * The articles of a collection by format, grade and colour, as the maker's rows document them: a combination without a
 * code is not there. Null without a code.
 *
 * @param array  $record  A collection.
 * @param array  $colours The colours of its card.
 * @param string $lang    "el" or "en".
 * @return array|null { sizes: [ { id, name, text, thickness } ], grades: [ { id, name } ], codes: { size: { grade: { colour: code } } }, legend }
 */
function afoideli_lcat_formats( array $record, array $colours, string $lang ): ?array {
	$grades = array();
	foreach ( is_array( $record['grades'] ?? null ) ? $record['grades'] : array() as $grade ) {
		$grades[ (string) ( $grade['id'] ?? '' ) ] = afoideli_listing_text( $grade['name'] ?? '', $lang );
	}
	$known = array_flip( array_column( $colours, 'id' ) );
	$sizes = array();
	$codes = array();
	$used  = array();
	foreach ( is_array( $record['formats'] ?? null ) ? $record['formats'] : array() as $rows ) {
		foreach ( is_array( $rows ) ? $rows : array() as $row ) {
			$grade = (string) ( $row['grade'] ?? '' );
			$found = array_filter( array_intersect_key( is_array( $row['codes'] ?? null ) ? $row['codes'] : array(), $known ), static fn( $code ) => is_string( $code ) && '' !== $code );
			if ( ! isset( $grades[ $grade ] ) || array() === $found ) {
				continue;
			}
			$plain = afoideli_listing_text( $row['format'] ?? '', 'en' );
			$text  = afoideli_listing_text( $row['format'] ?? '', $lang );
			$id    = trim( (string) preg_replace( '/[^a-z0-9]+/', '-', strtolower( explode( ':', $plain, 2 )[0] ) ), '-' );
			if ( '' === $id ) {
				continue;
			}
			$sizes[ $id ] = array(
				'id'        => $id,
				'name'      => trim( explode( ':', $text, 2 )[0] ),
				'text'      => trim( explode( ':', $text, 2 )[1] ?? '' ),
				'thickness' => afoideli_listing_text( $row['thickness'] ?? '', $lang ),
			);
			$codes[ $id ][ $grade ] = ( $codes[ $id ][ $grade ] ?? array() ) + $found;
			$used[ $grade ]         = true;
		}
	}
	if ( array() === $sizes ) {
		return null;
	}
	$legend = array();
	foreach ( is_array( $record['formatLegend'] ?? null ) ? $record['formatLegend'] : array() as $note ) {
		$legend[] = array(
			'badge'   => (string) ( $note['badge'] ?? '' ),
			'meaning' => afoideli_listing_text( $note['meaning'] ?? '', $lang ),
		);
	}
	$kept = array();
	foreach ( array_intersect_key( $grades, $used ) as $id => $name ) {
		$kept[] = array(
			'id'   => (string) $id,
			'name' => $name,
		);
	}
	return array(
		'sizes'  => array_values( $sizes ),
		'grades' => $kept,
		'codes'  => $codes,
		'legend' => $legend,
	);
}

/**
 * The photograph that opens a category as a room: a collection's cleared hero, wide enough and lying, that no word of
 * the record says is something else (`view`). Null otherwise.
 *
 * @param array  $record A collection.
 * @param string $lang   "el" or "en".
 */
function afoideli_lcat_room( array $record, string $lang ): ?array {
	$hero = $record['media']['hero'] ?? null;
	if ( ! is_array( $hero ) || 'cleared' !== ( $hero['rights'] ?? '' ) || isset( $hero['view'] ) ) {
		return null;
	}
	$room = afoideli_listing_picture( array( 'media' => array( 'card' => $hero ) ), $lang );
	return '' !== $room['src'] && '' !== trim( $room['alt'] ) && $room['width'] >= AFOIDELI_LCAT_ROOM && $room['width'] > $room['height'] ? $room : null;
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
 * A filter's choice in the other language's words, so that a language link keeps it: found by the choice's key, which is
 * the same in both. "" where the other page does not hold it.
 *
 * @param string             $facet    "line", "set" or "maker".
 * @param string             $category The category.
 * @param string             $lang     The language of the choice.
 * @param int                $id       The choice.
 * @param array<int, string> $here     The page's choices: id → words.
 * @param array<int, string> $there    The other page's.
 * @return string
 */
function afoideli_lcat_translate( string $facet, string $category, string $lang, int $id, array $here, array $there ): string {
	if ( 'line' !== $facet ) {
		return in_array( $here[ $id ] ?? '', $there, true ) ? (string) $here[ $id ] : '';
	}
	$other = 'en' === $lang ? 'el' : 'en';
	$keys  = isset( AFOIDELI_LCAT_KINDS[ $category ] ) ? array_column( AFOIDELI_LCAT_KINDS[ $category ], 1 )
		: array_map( 'afoideli_listing_value_key', 'en' === $lang ? $here : $there );
	foreach ( $keys as $key ) {
		if ( afoideli_listing_choice_id( 'catalogue-category', $lang, 'line', (string) $key ) === $id ) {
			return (string) ( $there[ afoideli_listing_choice_id( 'catalogue-category', $other, 'line', (string) $key ) ] ?? '' );
		}
	}
	return '';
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
			) + ( in_array( $category, AFOIDELI_LCAT_BY_COLOUR, true ) ? array( 'desc' => afoideli_listing_text( $colour['desc'] ?? '', $lang ) ) : array() );
		}
		$uses  = array_keys( ( $context['collections'][ $record['id'] ]['uses'][ $lang ] ?? array() ) + ( is_string( $record['sub'] ?? null ) && '' !== $record['sub'] ? array( $record['sub'] => true ) : array() ) );
		$close = afoideli_listing_picture( $record, $lang );
		$more  = array( 'close' => $close['src'] !== $picture['src'] ? $close : null, 'room' => null !== afoideli_lcat_room( $record, $lang ) );
		if ( in_array( $category, AFOIDELI_LCAT_BY_COLOUR, true ) ) {
			$species          = afoideli_listing_facts( $record )['wood species'] ?? '';
			$more['compare']  = afoideli_lcat_compare( $record, $colours, $lang );
			$more['articles'] = afoideli_lcat_formats( $record, $colours, $lang );
			$more['species']  = trim( (string) preg_replace( '/\s*\([^)]*\)/u', '', afoideli_listing_text( $species, $lang ) ) );
		}
		return array(
			'card'   => $more + array(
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
			'subs'   => afoideli_lcat_subs( $category, $uses ),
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
	$uses  = afoideli_lcat_uses( $record, $parent['sub'] ?? null );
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
		) + ( array() !== $uses ? array(
			'uses'   => $uses,
			'detail' => $listed ? afoideli_lcat_detail( $record, $lang ) : null,
		) : array() ),
		'set'    => $set,
		'subs'   => array_merge( afoideli_lcat_subs( $category, $uses ), '' !== $set ? array( $set ) : array() ),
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
 * A product's first gallery photograph whose rights are cleared: what the card of its use shows (D-223). Null without one.
 *
 * @param array  $record A product.
 * @param string $lang   "el" or "en".
 */
function afoideli_lcat_detail( array $record, string $lang ): ?array {
	$first = is_array( $record['gallery'] ?? null ) ? ( $record['gallery'][0] ?? null ) : null;
	if ( ! is_array( $first ) || 'cleared' !== ( $first['rights'] ?? '' ) ) {
		return null;
	}
	$picture = afoideli_listing_picture( array( 'media' => array( 'card' => $first ) ), $lang );
	return '' !== $picture['src'] ? $picture : null;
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
	'version'   => 3,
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
		'collection' => array( 'id', 'slug', 'name', 'brand', 'category', 'sub', 'order', 'summary', 'media.card', 'media.hero', 'colours[].id', 'colours[].name', 'colours[].note', 'colours[].swatch', 'colours[].status', 'colours[].desc', 'technical', 'formats', 'formatLegend', 'grades', 'keyFacts' ),
		'product'    => array( 'id', 'slug', 'name', 'brand', 'category', 'collection', 'type', 'order', 'imageMode', 'media.card', 'subs', 'gallery' ),
	),
	'prepare'   => 'afoideli_lcat_prepare',
	'project'   => 'afoideli_lcat_project',
	'rank'      => 'afoideli_lcat_rank',
);
