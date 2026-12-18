<?php
/**
 * The listing mapping of the taps category (docs/locks/tap-category.md, docs/design/pages/TAP_CATEGORY.md): which tap
 * collections and products are the page's cards, what each card prints, what the filters and the field «Κωδικός ή
 * φινίρισμα» read, and the order of both lists. The rules are the ones the page was approved with (D-060 to D-068);
 * they moved here from the theme's model (inc/tap-category.php) unchanged, so that the import prepares them once and
 * the page reads a bounded slice (D-103, D-106).
 *
 * The filters are the page's approved ones, card-wide: a product has one row holding its maker, its collection and all
 * its uses, type, documented finish names and stated mounting, so that several uses chosen take any of them, a maker and a use meet on the product, and the collection is
 * one value. A collection is never matched by its own values: under a selection it shows when a product of it matches
 * (the family's `through`), with how many do. The search keys of a product are its `data-find` terms and its reference,
 * each in the script's own normalisation (afoideli_ltaps_key()).
 *
 * Two choices carry small facts of their own in their sample, the same on every card that holds them: a maker its
 * record's id and slug (the sentence's link to its page), a use the picture of its shortcut.
 *
 * Pure functions on a record's JSON: tests/php/tap-category.test.php runs them without WordPress.
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'AFOIDELI_LISTING_TEST' ) ) {
	exit;
}

/** The category this family lists: an id of content/taxonomy/categories.json. */
const AFOIDELI_LTAPS_CATEGORY = 'taps';

/** The uses a product may name (the product schema's `use`), in the order the shortcuts stand, with their words. */
const AFOIDELI_LTAPS_USES = array(
	'basin'   => array(
		'el' => 'Νιπτήρας',
		'en' => 'Basin',
	),
	'shower'  => array(
		'el' => 'Ντους',
		'en' => 'Shower',
	),
	'bath'    => array(
		'el' => 'Μπανιέρα',
		'en' => 'Bath',
	),
	'bidet'   => array(
		'el' => 'Μπιντέ',
		'en' => 'Bidet',
	),
	'kitchen' => array(
		'el' => 'Κουζίνα',
		'en' => 'Kitchen',
	),
);

/**
 * The search key of a text, as the page's script made it before (D-065): lower case, decomposed, without marks,
 * punctuation, symbols or spaces. A pasted maker's code is found with or without its spaces and punctuation, accents
 * and case. The same rule makes a card's keys and the typed text's.
 *
 * @param string $text A text.
 */
function afoideli_ltaps_key( string $text ): string {
	$text = mb_strtolower( $text, 'UTF-8' );
	if ( class_exists( 'Normalizer' ) ) {
		$normal = Normalizer::normalize( $text, Normalizer::FORM_D );
		$text   = is_string( $normal ) ? $normal : $text;
	}
	return (string) preg_replace( '/[\p{M}\p{P}\p{S}\p{Z}\s]/u', '', $text );
}

/**
 * The value of a record's key fact whose English label is one of the names given (case and spacing ignored), in a
 * language; "" when the record has none. A row with an empty value gives way to the next row of the same name.
 *
 * @param array    $record A record.
 * @param string[] $names  English labels, lower case.
 * @param string   $lang   "el" or "en".
 */
function afoideli_ltaps_fact( array $record, array $names, string $lang ): string {
	foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$label = strtolower( trim( (string) preg_replace( '/\s+/u', ' ', afoideli_listing_text( $row['label'] ?? '', 'en' ) ) ) );
		if ( in_array( $label, $names, true ) ) {
			$value = trim( afoideli_listing_text( $row['value'] ?? '', $lang ) );
			if ( '' !== $value ) {
				return $value;
			}
		}
	}
	return '';
}

/**
 * The category a product belongs to: its own, else its collection's when it names one.
 *
 * @param array $record  A product record.
 * @param array $context afoideli_ltaps_prepare().
 * @return mixed
 */
function afoideli_ltaps_product_category( array $record, array $context ) {
	$category = $record['category'] ?? null;
	if ( ! is_string( $category ) && is_string( $record['collection'] ?? null ) ) {
		$category = $context['categories'][ $record['collection'] ] ?? null;
	}
	return $category;
}

/**
 * A maker as the page names it: its id, its record's name (the id where there is no record) and its record's slug.
 *
 * @param string $id      The brand's id.
 * @param array  $context afoideli_ltaps_prepare().
 * @return array{id: string, name: string, slug: string}
 */
function afoideli_ltaps_brand( string $id, array $context ): array {
	return array(
		'id'   => $id,
		'name' => (string) ( $context['brands'][ $id ]['name'] ?? $id ),
		'slug' => (string) ( $context['brands'][ $id ]['slug'] ?? '' ),
	);
}

/**
 * The uses a product names, in the shortcuts' order.
 *
 * @param array $record A product record.
 * @return string[]
 */
function afoideli_ltaps_uses( array $record ): array {
	return array_values( array_intersect( array_keys( AFOIDELI_LTAPS_USES ), array_filter( (array) ( $record['use'] ?? array() ), 'is_string' ) ) );
}

/**
 * A product's reference: its key fact «Code», else its name (D-061).
 *
 * @param array  $record A product record.
 * @param string $lang   "el" or "en".
 */
function afoideli_ltaps_reference( array $record, string $lang ): string {
	$code = afoideli_ltaps_fact( $record, array( 'code' ), $lang );
	return '' !== $code ? $code : (string) ( $record['name'] ?? '' );
}

/**
 * Compares two collections as the page orders them: `order` (smallest first, records without one after), then the
 * maker's name, then the name, in the language's collation, then the id.
 *
 * @param array  $a    A collection's sort values: id, order, brand, name.
 * @param array  $b    Another.
 * @param string $lang "el" or "en".
 */
function afoideli_ltaps_compare_collections( array $a, array $b, string $lang ): int {
	return $a['order'] <=> $b['order']
		?: afoideli_listing_compare( $a['brand']['name'], $b['brand']['name'], $lang )
		?: afoideli_listing_compare( $a['name'], $b['name'], $lang )
		?: strcmp( $a['id'], $b['id'] );
}

/**
 * The groups of a page's products (D-063): one for each collection, in the collections' order, then one for each
 * maker's products of no collection of the page, by maker; inside a group `order`, then the reference in natural
 * order, then the id.
 *
 * @param string[] $collections The page's collections, in order.
 * @param array    $products    uid → sort values: set, brand, reference, order.
 * @param string   $lang        "el" or "en".
 * @return array<string, string[]> Group → product ids, in order.
 */
function afoideli_ltaps_groups( array $collections, array $products, string $lang ): array {
	$groups = array();
	foreach ( $collections as $id ) {
		$groups[ 'c:' . $id ] = array();
	}
	$loose = array();
	foreach ( $products as $id => $sort ) {
		if ( '' !== $sort['set'] && isset( $groups[ 'c:' . $sort['set'] ] ) ) {
			$groups[ 'c:' . $sort['set'] ][] = (string) $id;
		} else {
			$loose[ $sort['brand']['name'] . "\0" . $sort['brand']['id'] ][] = (string) $id;
		}
	}
	uksort(
		$loose,
		static function ( $a, $b ) use ( $lang ) {
			return afoideli_listing_compare( (string) $a, (string) $b, $lang );
		}
	);
	foreach ( $loose as $key => $ids ) {
		$groups[ 'b:' . $key ] = $ids;
	}
	foreach ( $groups as $key => $ids ) {
		usort(
			$ids,
			static function ( $a, $b ) use ( $products, $lang ) {
				return $products[ $a ]['order'] <=> $products[ $b ]['order']
					?: afoideli_listing_compare( $products[ $a ]['reference'], $products[ $b ]['reference'], $lang )
					?: strcmp( $a, $b );
			}
		);
		$groups[ $key ] = $ids;
	}
	return $groups;
}

/**
 * The order of a page's collections.
 *
 * @param array  $collections uid → sort values: order, brand, name.
 * @param string $lang        "el" or "en".
 * @return string[]
 */
function afoideli_ltaps_collection_order( array $collections, string $lang ): array {
	$list = array();
	foreach ( $collections as $id => $sort ) {
		$list[] = array( 'id' => (string) $id ) + $sort;
	}
	usort(
		$list,
		static function ( $a, $b ) use ( $lang ) {
			return afoideli_ltaps_compare_collections( $a, $b, $lang );
		}
	);
	return array_column( $list, 'id' );
}

/**
 * What every projection needs of the whole catalogue, read once: each maker's name and slug; each collection's
 * category; for each language, the tap collections published in it with what their order needs, how many of the page's
 * products each holds, the order of the collections (the list of the collection filter) and, for each use, the picture
 * of its shortcut: the first product with that use and a picture, going through the groups in their order (D-063).
 *
 * @param object $source The builder's source: records(), published(), langs().
 * @param string $family The family.
 * @return array
 */
function afoideli_ltaps_prepare( $source, string $family ): array {
	$context = array(
		'family'      => $family,
		'brands'      => array(),
		'categories'  => array(),
		'collections' => array(),
		'counts'      => array(),
		'order'       => array(),
		'uses'        => array(),
	);
	foreach ( $source->records( 'brand' ) as $uid => $record ) {
		$context['brands'][ $uid ] = array(
			'name' => is_string( $record['name'] ?? null ) ? $record['name'] : $uid,
			'slug' => is_string( $record['slug'] ?? null ) ? $record['slug'] : '',
		);
	}
	$sorts = array();
	foreach ( $source->records( 'collection' ) as $uid => $record ) {
		$context['categories'][ $uid ] = $record['category'] ?? null;
		if ( AFOIDELI_LTAPS_CATEGORY !== ( $record['category'] ?? null ) || ! is_string( $record['slug'] ?? null ) ) {
			continue;
		}
		$entry = array(
			'name' => (string) ( $record['name'] ?? '' ),
			'on'   => array(),
		);
		foreach ( $source->langs() as $lang ) {
			if ( $source->published( 'collection', $uid, $lang ) ) {
				$entry['on'][ $lang ] = true;
				$sorts[ $lang ][ $uid ] = array(
					'order' => is_int( $record['order'] ?? null ) ? $record['order'] : PHP_INT_MAX,
					'brand' => afoideli_ltaps_brand( (string) ( $record['brand'] ?? '' ), $context ),
					'name'  => $entry['name'],
				);
			}
		}
		$context['collections'][ $uid ] = $entry;
	}
	$products = array();
	$pictures = array();
	foreach ( $source->records( 'product' ) as $uid => $record ) {
		if ( AFOIDELI_LTAPS_CATEGORY !== afoideli_ltaps_product_category( $record, $context ) || ! is_string( $record['slug'] ?? null ) ) {
			continue;
		}
		foreach ( $source->langs() as $lang ) {
			if ( ! $source->published( 'product', $uid, $lang ) ) {
				continue;
			}
			// Keep collection links only when the models agree on a single option id.
			$set = afoideli_ltaps_set( $record, $lang, $context );
			if ( '' !== $set ) {
				foreach ( (array) ( $record['finishes'] ?? array() ) as $finish ) {
					if ( empty( $finish['separate'] ) && 'documented' === ( $finish['status'] ?? '' ) && ! empty( $finish['id'] ) ) {
						$context['options'][ $lang ][ $set ][] = array( $finish['name'] ?? '', $finish['id'] );
					}
				}
			}
			// Share an unambiguous Greek translation across makers that print the same finish.
			// Keep the maker's original words on product pages and in free-text search.
			if ( 'el' === $lang ) {
				foreach ( (array) ( $record['finishes'] ?? array() ) as $finish ) {
					if ( ! empty( $finish['separate'] ) || 'documented' !== ( $finish['status'] ?? '' ) ) {
						continue;
					}
					$en = afoideli_listing_value_key( afoideli_listing_text( $finish['name'] ?? '', 'en' ) );
					$el = trim( afoideli_listing_text( $finish['name'] ?? '', 'el' ) );
					if ( '' !== $en && preg_match( '/\p{Greek}/u', $el ) ) {
						$context['finish_names'][ $en ][ $el ] = true;
					}
				}
			}
			if ( '' !== $set ) {
				$context['counts'][ $lang ][ $set ] = ( $context['counts'][ $lang ][ $set ] ?? 0 ) + 1;
			}
			$products[ $lang ][ $uid ] = afoideli_ltaps_product_sort( $record, $lang, $context ) + array( 'uses' => afoideli_ltaps_uses( $record ) );
			$picture                   = afoideli_listing_picture( $record, $lang );
			if ( '' !== $picture['src'] ) {
				$pictures[ $lang ][ $uid ] = $picture;
			}
		}
	}
	foreach ( $source->langs() as $lang ) {
		$order                     = afoideli_ltaps_collection_order( $sorts[ $lang ] ?? array(), $lang );
		$context['order'][ $lang ] = $order;
		$groups                    = afoideli_ltaps_groups( $order, $products[ $lang ] ?? array(), $lang );
		foreach ( array_keys( AFOIDELI_LTAPS_USES ) as $use ) {
			$found = null;
			foreach ( $groups as $ids ) {
				foreach ( $ids as $id ) {
					if ( in_array( $use, $products[ $lang ][ $id ]['uses'], true ) && isset( $pictures[ $lang ][ $id ] ) ) {
						$found = $pictures[ $lang ][ $id ];
						break 2;
					}
				}
			}
			$context['uses'][ $lang ][ $use ] = afoideli_ltaps_sample(
				array(
					'use'     => $use,
					'picture' => null === $found ? null : array(
						'src'      => $found['src'],
						'width'    => $found['width'],
						'height'   => $found['height'],
						'position' => $found['position'],
					),
				)
			);
		}
	}
	return $context;
}

/**
 * The small facts a choice carries, as its sample: JSON, at most 255 bytes (the tables' column); a picture's position
 * is dropped first, then the picture, where they would not fit.
 *
 * @param array $facts The facts.
 */
function afoideli_ltaps_sample( array $facts ): string {
	$json = (string) json_encode( $facts, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	if ( strlen( $json ) > 255 && isset( $facts['picture']['position'] ) ) {
		$facts['picture']['position'] = '';
		$json                         = (string) json_encode( $facts, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	}
	if ( strlen( $json ) > 255 && isset( $facts['picture'] ) ) {
		$facts['picture'] = null;
		$json             = (string) json_encode( $facts, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	}
	return strlen( $json ) > 255 ? '' : $json;
}

/**
 * The collection of the page a product stands in, in a language: its `collection` where that is a tap collection
 * published in the language, else "".
 *
 * @param array  $record  A product record.
 * @param string $lang    "el" or "en".
 * @param array  $context afoideli_ltaps_prepare().
 */
function afoideli_ltaps_set( array $record, string $lang, array $context ): string {
	$set = $record['collection'] ?? null;
	return is_string( $set ) && ! empty( $context['collections'][ $set ]['on'][ $lang ] ) ? $set : '';
}

/**
 * What a product's place in the order needs.
 *
 * @param array  $record  A product record.
 * @param string $lang    "el" or "en".
 * @param array  $context afoideli_ltaps_prepare().
 * @return array{set: string, brand: array, reference: string, order: int}
 */
function afoideli_ltaps_product_sort( array $record, string $lang, array $context ): array {
	return array(
		'set'       => afoideli_ltaps_set( $record, $lang, $context ),
		'brand'     => afoideli_ltaps_brand( (string) ( $record['brand'] ?? '' ), $context ),
		'reference' => afoideli_ltaps_reference( $record, $lang ),
		'order'     => is_int( $record['order'] ?? null ) ? $record['order'] : PHP_INT_MAX,
	);
}

/**
 * What the field «Κωδικός ή φινίρισμα» finds of a product, as the card's `data-find` printed it (D-065): the name, the
 * code, and each option's name and note in both languages, trimmed, each once, joined by « | ».
 *
 * @param array  $record A product record.
 * @param string $lang   "el" or "en".
 */
function afoideli_ltaps_find( array $record, string $lang ): string {
	$find = array( (string) ( $record['name'] ?? '' ), afoideli_ltaps_fact( $record, array( 'code' ), $lang ) );
	foreach ( array_values( array_filter( (array) ( $record['finishes'] ?? array() ), 'is_array' ) ) as $option ) {
		foreach ( array( 'name', 'note' ) as $key ) {
			foreach ( array( 'el', 'en' ) as $in ) {
				$find[] = afoideli_listing_text( $option[ $key ] ?? '', $in );
			}
		}
	}
	return implode( ' | ', array_values( array_unique( array_filter( array_map( 'trim', $find ), 'strlen' ) ) ) );
}

/**
 * The search keys of a product: each term of its `data-find` and its reference, in the script's normalisation, each
 * once; the engine stores them one to a line and finds a typed text inside any of them.
 *
 * @param string $find      afoideli_ltaps_find().
 * @param string $reference The card's heading.
 * @return string[]
 */
function afoideli_ltaps_terms( string $find, string $reference ): array {
	$terms = array();
	foreach ( array_merge( explode( ' | ', $find ), array( $reference ) ) as $text ) {
		$key = afoideli_ltaps_key( $text );
		if ( '' !== $key ) {
			$terms[ $key ] = true;
		}
	}
	return array_map( 'strval', array_keys( $terms ) );
}

/** One finish label for the option index and all its links. */
function afoideli_ltaps_finish_text( $name, string $lang, array $context ): string {
	$text = trim( afoideli_listing_text( $name, $lang ) );
	if ( 'el' === $lang && '' !== $text && ! preg_match( '/\p{Greek}/u', $text ) ) {
		$names = $context['finish_names'][ afoideli_listing_value_key( $text ) ] ?? array();
		if ( 1 === count( $names ) ) {
			$text = (string) array_key_first( $names );
		}
	}
	return $text;
}

/**
 * A record as a card of the taps category in a language, or null when it is not one of its cards.
 *
 * @param string $kind    "collection" or "product".
 * @param array  $record  The record.
 * @param string $lang    "el" or "en".
 * @param array  $context afoideli_ltaps_prepare().
 * @return array|null [ card, set, subs, search, rows, sort ].
 */
function afoideli_ltaps_project( string $kind, array $record, string $lang, array $context ): ?array {
	if ( ! is_string( $record['slug'] ?? null ) || ! is_string( $record['id'] ?? null ) ) {
		return null;
	}
	$uid   = $record['id'];
	$brand = afoideli_ltaps_brand( (string) ( $record['brand'] ?? '' ), $context );
	$maker = array( $brand['id'], $brand['name'], afoideli_ltaps_sample( array( 'id' => $brand['id'], 'slug' => $brand['slug'] ) ) );
	$name  = (string) ( $record['name'] ?? '' );

	if ( 'collection' === $kind ) {
		if ( AFOIDELI_LTAPS_CATEGORY !== ( $record['category'] ?? null ) ) {
			return null;
		}
		$links   = array();
		$colours = array_column( (array) ( $record['colours'] ?? array() ), 'id' );
		foreach ( $context['options'][ $lang ][ $uid ] ?? array() as $pair ) {
			$text = afoideli_ltaps_finish_text( $pair[0], $lang, $context );
			$id   = afoideli_listing_choice_id( $context['family'], $lang, 'finish', afoideli_listing_value_key( $text ) );
			if ( in_array( $pair[1], $colours, true ) ) {
				$links[ $id ][ $pair[1] ] = array( $text, '' );
			}
		}
		return array(
			'card'   => array(
				'links'    => $links,
				'id'       => $uid,
				'name'     => $name,
				'brand'    => array(
					'id'   => $brand['id'],
					'name' => $brand['name'],
				),
				'slug'     => $record['slug'],
				'summary'  => afoideli_listing_text( $record['summary'] ?? '', $lang ),
				'picture'  => afoideli_listing_room_picture( $record, $lang ),
				'count'    => (int) ( $context['counts'][ $lang ][ $uid ] ?? 0 ),
				'finishes' => afoideli_ltaps_fact( $record, array( 'finishes' ), $lang ),
				'designer' => afoideli_ltaps_fact( $record, array( 'designer' ), $lang ),
			),
			'set'    => $uid,
			'subs'   => array(),
			'search' => array(),
			// Its maker and its own name, for the lists of choices; a collection is matched through its products.
			'rows'   => array(
				array(
					'maker' => array( $maker ),
					'set'   => array( array( $uid, $brand['name'] . ' · ' . $name ) ),
				),
			),
			'sort'   => array(
				'order' => is_int( $record['order'] ?? null ) ? $record['order'] : PHP_INT_MAX,
				'brand' => $brand,
				'name'  => $name,
			),
		);
	}

	if ( AFOIDELI_LTAPS_CATEGORY !== afoideli_ltaps_product_category( $record, $context ) ) {
		return null;
	}
	$sort      = afoideli_ltaps_product_sort( $record, $lang, $context );
	$set       = $sort['set'];
	$uses      = afoideli_ltaps_uses( $record );
	$find      = afoideli_ltaps_find( $record, $lang );
	$reference = $sort['reference'];
	$row       = array( 'maker' => array( $maker ) );
	if ( '' !== $set ) {
		$row['set'] = array( array( $set, $brand['name'] . ' · ' . (string) $context['collections'][ $set ]['name'] ) );
	}
	foreach ( $uses as $use ) {
		$row['use'][] = array( $use, AFOIDELI_LTAPS_USES[ $use ][ 'en' === $lang ? 'en' : 'el' ], (string) ( $context['uses'][ $lang ][ $use ] ?? '' ) );
	}
	$translations = array();
	// Filter only by a stated value. A wall spout in the title is not a mounting declaration.
	$type  = trim( afoideli_listing_text( $record['type'] ?? '', $lang ) );
	$mount = afoideli_ltaps_fact( $record, array( 'mounting', 'installation' ), $lang );
	foreach ( array( 'type' => $type, 'mount' => $mount ) as $facet => $text ) {
		if ( '' !== $text ) {
			$translations[ $facet ][] = afoideli_listing_value_key( $text );
			$row[ $facet ] = array( array( afoideli_listing_value_key( $text ), $text ) );
		}
	}
	// A maker may repeat a finish for different handle codes. Count the product once for that finish.
	$finishes = array();
	$links    = array();
	foreach ( (array) ( $record['finishes'] ?? array() ) as $at => $finish ) {
		if ( ! empty( $finish['separate'] ) || 'documented' !== ( $finish['status'] ?? '' ) ) {
			continue;
		}
		$text = afoideli_ltaps_finish_text( $finish['name'] ?? '', $lang, $context );
		if ( '' !== $text ) {
			$key              = afoideli_listing_value_key( $text );
			$finishes[ $key ] = array( $key, $text );
			$translations['finish'][ $at ] = $key;
			if ( ! empty( $finish['id'] ) ) {
				$id = afoideli_listing_choice_id( $context['family'], $lang, 'finish', $key );
				// Only the documented image of this finish can replace a general model photograph.
				$image = $finish['image'] ?? null;
				$asset = is_int( $image ) ? ( $record['gallery'][ $image ] ?? null ) : null;
				$photo = null;
				if ( is_array( $asset ) && 'cleared' === ( $asset['rights'] ?? '' ) && ! empty( $asset['src'] ) ) {
					$photo = afoideli_listing_picture( array( 'media' => array( 'card' => $asset ) ), $lang );
				}
				$links[ $id ][ $finish['id'] ] = array( $text, $finish['swatch'] ?? '', $photo );
			}
		}
	}
	if ( $finishes ) {
		$row['finish'] = array_values( $finishes );
	}
	return array(
		'translations' => $translations,
		'card'   => array(
			'links'     => $links,
			'id'        => $uid,
			'name'      => $name,
			'reference' => $reference,
			'brand'     => array(
				'id'   => $brand['id'],
				'name' => $brand['name'],
			),
			'set'       => $set,
			'line'      => '' !== $set ? $brand['name'] . ' · ' . (string) $context['collections'][ $set ]['name'] : $brand['name'],
			'slug'      => $record['slug'],
			'type'      => $type,
			'uses'      => $uses,
			'find'      => $find,
			'reach'     => afoideli_listing_nbsp( afoideli_ltaps_fact( $record, array( 'spout projection' ), $lang ) ),
			'options'   => count( array_filter( (array) ( $record['finishes'] ?? array() ), 'is_array' ) ),
			'picture'   => afoideli_listing_picture( $record, $lang ),
			'contain'   => 'context' !== ( $record['imageMode'] ?? 'isolated' ),
		),
		'set'    => $set,
		'subs'   => array(),
		'search' => afoideli_ltaps_terms( $find, $reference ),
		'rows'   => array( $row ),
		'sort'   => $sort,
	);
}

/**
 * The order of a page's two lists (D-063).
 *
 * Collections: `order`, then the maker's name, then the name.
 *
 * Products: one group for each collection in that order, then one for each maker's products of no collection, by
 * maker; inside a group `order`, then the reference in natural order; then one of each group in turn, so that the first
 * rows show every range and maker.
 *
 * @param array  $members kind → uid → what its order needs.
 * @param string $lang    "el" or "en".
 * @return array{collection: string[], product: string[]}
 */
function afoideli_ltaps_rank( array $members, string $lang ): array {
	$collections = afoideli_ltaps_collection_order( $members['collection'] ?? array(), $lang );
	return array(
		'collection' => $collections,
		'product'    => afoideli_listing_round_robin( afoideli_ltaps_groups( $collections, $members['product'] ?? array(), $lang ) ),
	);
}

/**
 * The collection filter's list in the collections' order: the keys of its choices.
 *
 * @param array  $context afoideli_ltaps_prepare().
 * @param string $lang    "el" or "en".
 * @return string[]
 */
function afoideli_ltaps_set_order( array $context, string $lang ): array {
	return $context['order'][ $lang ] ?? array();
}

return array(
	'family'    => 'tap-category',
	'category'  => AFOIDELI_LTAPS_CATEGORY,
	'version'   => 4,
	'page_type' => 'category',
	'kinds'     => array(
		'collection' => 'collection',
		'product'    => 'product',
	),
	// Under a selection a collection shows when one of its products matches, with how many do (the page's rule).
	'through'   => array(
		'collection' => 'product',
	),
	// The page's filters. The makers and the collection list are offered with two values or more; a use shortcut
	// stands for every use a product names, one alone too.
	'facets'    => array(
		'maker' => array(
			'id'    => 1,
			'order' => 'text',
			'label' => array(
				'el' => 'Κατασκευαστής',
				'en' => 'Brand',
			),
		),
		'set'   => array(
			'id'          => 2,
			'order'       => 'given',
			'values_from' => 'afoideli_ltaps_set_order',
			'label'       => array(
				'el' => 'Συλλογή',
				'en' => 'Collection',
			),
		),
		'use'   => array(
			'id'        => 3,
			'order'     => 'given',
			'values'    => array_keys( AFOIDELI_LTAPS_USES ),
			'offer_min' => 1,
			'label'     => array(
				'el' => 'Προϊόντα ανά χρήση',
				'en' => 'Products by use',
			),
		),
		'type'   => array(
			'id'     => 4,
			'order'  => 'count',
			'counts' => true,
			'label'  => array( 'el' => 'Τύπος', 'en' => 'Type' ),
		),
		'finish' => array(
			'id'     => 5,
			'order'  => 'count',
			'counts' => true,
			'label'  => array( 'el' => 'Φινίρισμα', 'en' => 'Finish' ),
		),
		'mount'  => array(
			'id'     => 6,
			'order'  => 'text',
			'counts' => true,
			'label'  => array( 'el' => 'Τοποθέτηση', 'en' => 'Mounting' ),
		),
	),
	// The record fields the mapping reads: `npm run locks:check` holds them against the schemas and the family's lock.
	'reads'     => array(
		'brand'      => array( 'name', 'slug' ),
		'collection' => array( 'id', 'slug', 'name', 'brand', 'category', 'order', 'summary', 'media.card', 'colours[].id', 'media.hero', 'keyFacts[].label', 'keyFacts[].value' ),
		'product'    => array( 'id', 'slug', 'name', 'brand', 'category', 'collection', 'type', 'use', 'order', 'imageMode', 'media.card', 'finishes[].name', 'finishes[].note', 'finishes[].status', 'finishes[].id', 'finishes[].swatch', 'finishes[].separate', 'finishes[].image', 'gallery[].src', 'gallery[].alt.el', 'gallery[].alt.en', 'gallery[].rights', 'gallery[].width', 'gallery[].height', 'gallery[].position', 'keyFacts[].label', 'keyFacts[].value' ),
	),
	'prepare'   => 'afoideli_ltaps_prepare',
	'project'   => 'afoideli_ltaps_project',
	'rank'      => 'afoideli_ltaps_rank',
	'term'      => 'afoideli_ltaps_key',
	// The keys are the script's own normalisation, compared as they are (the script found «σις» only as «σις»).
	'exact_search' => true,
);
