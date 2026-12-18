<?php
/**
 * The listing mapping of the sanitary category (docs/locks/sanitary-category.md, docs/design/pages/SANITARY_CATEGORY.md):
 * which collection and product records are its cards, what a card prints, what its filters read, what its search
 * matches, which sub-categories list a card and in what order. The rules are the ones the page was approved with
 * (D-100 to D-102); they moved here from the theme's inc/sanitary-category.php unchanged, so that the import prepares
 * them once and the page reads a bounded slice (D-103, D-107).
 *
 * The filters are card-wide, as the approved script compared them: within a group any chosen value, across groups one
 * product must hold them all. A product's rows are one for each of its finishes (each distinct name within its maker,
 * in the record's order), and every row holds all its other values: maker, collection, type line, kind and mountings.
 * So one row holds a finish together with everything else of the card, which is the card-wide rule, and the rows keep
 * the order of the record's finishes for the swatches a selection shows. A product with no finish has one row. A
 * collection has no row of its own: it is matched through its products (the definition's `through`), as the approved
 * script showed a collection while one of its products matched, with the count of those.
 *
 * Membership of a sub-category (D-100): a product's own `subs` first; where it has none, its collection's `sub`. A
 * collection is on a sub-category's page when one of its products is, or its own `sub` is the sub-category.
 *
 * Itaca's finishes carry their headings in `group` (D-100, point 6), a hand-kept exception of the catalogue: the finish
 * chart prints them as they are. No record is named here.
 *
 * Pure functions on a record's JSON: tests/php/sanitary-category.test.php runs them without WordPress.
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'AFOIDELI_LISTING_TEST' ) ) {
	exit;
}

/** The category this family lists: an id of content/taxonomy/categories.json. */
const AFOIDELI_LSAN_CATEGORY = 'sanitary';

/** The kinds of piece, in the filter's order (lib/content/constants.ts, SANITARY_KINDS). */
const AFOIDELI_SANITARY_KINDS = array( 'wc', 'bidet', 'basin', 'seat', 'vanity', 'fitting', 'bath' );

/** The mountings, in the filter's order (lib/content/constants.ts, MOUNTINGS). */
const AFOIDELI_SANITARY_MOUNTINGS = array( 'wall-hung', 'floor-standing', 'back-to-wall', 'freestanding', 'countertop', 'semi-recessed', 'undercounter', 'pedestal' );

/** The key facts that state a product's code, by their English label in lower case, the first found winning. */
const AFOIDELI_LSAN_CODE_FACTS = array( 'code', 'article codes' );

/** How many samples a card's strip shows, spread over its list. */
const AFOIDELI_LSAN_STRIP = 5;

/**
 * The words of the kinds and mountings, the approved ones (the proposal's "Interface wording for approval", with the
 * values D-100 added).
 *
 * @return array{kinds: array<string, array{el: string, en: string}>, mountings: array<string, array{el: string, en: string}>}
 */
function afoideli_lsan_words(): array {
	return array(
		'kinds'     => array(
			'wc'      => array( 'el' => 'Λεκάνη', 'en' => 'WC' ),
			'bidet'   => array( 'el' => 'Μπιντέ', 'en' => 'Bidet' ),
			'basin'   => array( 'el' => 'Νιπτήρας', 'en' => 'Washbasin' ),
			'seat'    => array( 'el' => 'Κάθισμα', 'en' => 'Seat' ),
			'vanity'  => array( 'el' => 'Νιπτήρας με έπιπλο', 'en' => 'Washbasin with cabinet' ),
			'fitting' => array( 'el' => 'Αξεσουάρ', 'en' => 'Fitting' ),
			'bath'    => array( 'el' => 'Μπανιέρα', 'en' => 'Bathtub' ),
		),
		'mountings' => array(
			'wall-hung'      => array( 'el' => 'Κρεμαστή', 'en' => 'Wall-hung' ),
			'floor-standing' => array( 'el' => 'Δαπέδου', 'en' => 'Floor-standing' ),
			'back-to-wall'   => array( 'el' => 'Σε επαφή με τον τοίχο', 'en' => 'Back to wall' ),
			'freestanding'   => array( 'el' => 'Ελεύθερη', 'en' => 'Freestanding' ),
			'countertop'     => array( 'el' => 'Επικαθήμενη', 'en' => 'On top' ),
			'semi-recessed'  => array( 'el' => 'Ημιεντοιχισμένη', 'en' => 'Semi-recessed' ),
			'undercounter'   => array( 'el' => 'Κάτω από πάγκο', 'en' => 'Undercounter' ),
			'pedestal'       => array( 'el' => 'Με κολώνα', 'en' => 'Pedestal' ),
		),
	);
}

/**
 * The search key of a text, the approved script's rule (`norm`): lower case, accents dropped, nothing but letters and
 * digits. A field matches when its key holds the key of what was typed.
 *
 * @param string $text A text.
 */
function afoideli_lsan_key( string $text ): string {
	$text = mb_strtolower( $text, 'UTF-8' );
	if ( class_exists( 'Normalizer' ) ) {
		$normal = Normalizer::normalize( $text, Normalizer::FORM_D );
		$text   = is_string( $normal ) ? $normal : $text;
	}
	return (string) preg_replace( '/[^\p{L}\p{N}]+/u', '', $text );
}

/**
 * Up to $n entries of a list, evenly spaced, first and last included, in the list's order.
 *
 * @param array $list The list.
 * @param int   $n    How many.
 */
function afoideli_lsan_spaced( array $list, int $n ): array {
	$list  = array_values( $list );
	$count = count( $list );
	if ( $count <= $n ) {
		return $list;
	}
	$out = array();
	for ( $i = 0; $i < $n; ++$i ) {
		$out[] = $list[ (int) round( $i * ( $count - 1 ) / ( $n - 1 ) ) ];
	}
	return $out;
}

/**
 * A number as an order, or null where the record gives none.
 *
 * @param mixed $value The record's `order`.
 * @return int|float|null
 */
function afoideli_lsan_order_value( $value ) {
	return is_int( $value ) || is_float( $value ) ? $value : null;
}

/**
 * Two orders compared, a missing one last.
 *
 * @param int|float|null $a An order.
 * @param int|float|null $b Another.
 */
function afoideli_lsan_by_order( $a, $b ): int {
	if ( $a === $b ) {
		return 0;
	}
	if ( null === $a || null === $b ) {
		return null === $a ? 1 : -1;
	}
	return $a <=> $b;
}

/**
 * A swatch as stored: a path of the picture store, or "".
 *
 * @param mixed $src A swatch.
 */
function afoideli_lsan_swatch( $src ): string {
	return is_string( $src ) && '' !== $src ? $src : '';
}

/**
 * The finishes of a product, in the record's order, that are finishes (an article sold separately is not) and have a
 * name.
 *
 * @param array $record A product record.
 * @return array<int, array>
 */
function afoideli_lsan_finishes( array $record ): array {
	$list = array();
	foreach ( is_array( $record['finishes'] ?? null ) ? $record['finishes'] : array() as $finish ) {
		if ( is_array( $finish ) && is_string( $finish['id'] ?? null ) && '' !== $finish['id'] && true !== ( $finish['separate'] ?? null ) && '' !== trim( afoideli_listing_text( $finish['name'] ?? '', 'en' ) ) ) {
			$list[] = $finish;
		}
	}
	return $list;
}

/**
 * A finish's key in the page's finish list: its maker and its English name folded (the proposal: complete names
 * compared case folded within a maker, one string being both languages when untranslated).
 *
 * @param string $maker  The maker's id.
 * @param array  $finish A finish of a record.
 */
function afoideli_lsan_finish_key( string $maker, array $finish ): string {
	return $maker . "\0" . afoideli_listing_value_key( afoideli_listing_text( $finish['name'] ?? '', 'en' ) );
}

/**
 * A product card's facts line: its code («Code», else «Article codes») and its whole dimensions («Dimensions»), each as
 * stored, complete; never a part's measure («Cabinet dimensions»).
 *
 * @param array  $record A product record.
 * @param string $lang   "el" or "en".
 */
function afoideli_lsan_facts_line( array $record, string $lang ): string {
	$facts = afoideli_listing_facts( $record );
	$parts = array();
	foreach ( AFOIDELI_LSAN_CODE_FACTS as $label ) {
		if ( array_key_exists( $label, $facts ) ) {
			$parts[] = trim( afoideli_listing_text( $facts[ $label ], $lang ) );
			break;
		}
	}
	if ( array_key_exists( 'dimensions', $facts ) ) {
		$parts[] = trim( afoideli_listing_text( $facts['dimensions'], $lang ) );
	}
	return implode( ' · ', array_filter( $parts, 'strlen' ) );
}

/**
 * Whether a product states a code: a key fact «Code» or «Article codes».
 *
 * @param array $record A product record.
 */
function afoideli_lsan_has_code( array $record ): bool {
	return array() !== array_intersect_key( afoideli_listing_facts( $record ), array_flip( AFOIDELI_LSAN_CODE_FACTS ) );
}

/**
 * The parent of a product in the context: its collection's entry where that collection is a sanitary collection, or
 * an empty array.
 *
 * @param array $record  A product record.
 * @param array $context afoideli_lsan_prepare().
 */
function afoideli_lsan_parent( array $record, array $context ): array {
	$set = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
	return '' !== $set && is_array( $context['collections'][ $set ] ?? null ) && ! empty( $context['collections'][ $set ]['sanitary'] ) ? $context['collections'][ $set ] : array();
}

/**
 * Whether a product is one of the category's cards in a language: its `category` is sanitary, or it has none and its
 * collection is a sanitary collection published in that language (Itaca's fittings: the proposal's "Which records
 * count"). It needs a slug.
 *
 * @param array  $record  A product record.
 * @param string $lang    "el" or "en".
 * @param array  $context afoideli_lsan_prepare().
 */
function afoideli_lsan_is_card( array $record, string $lang, array $context ): bool {
	if ( ! is_string( $record['slug'] ?? null ) || '' === $record['slug'] || ! is_string( $record['id'] ?? null ) ) {
		return false;
	}
	$category = $record['category'] ?? null;
	if ( is_string( $category ) && '' !== $category ) {
		return AFOIDELI_LSAN_CATEGORY === $category;
	}
	$parent = afoideli_lsan_parent( $record, $context );
	return array() !== $parent && ! empty( $parent['on'][ $lang ] );
}

/**
 * The sub-categories whose pages list a product in a language (D-100): its own `subs` when it has the field, else its
 * collection's `sub` where that collection is on the page in the language.
 *
 * @param array  $record  A product record.
 * @param string $lang    "el" or "en".
 * @param array  $context afoideli_lsan_prepare().
 * @return string[]
 */
function afoideli_lsan_product_subs( array $record, string $lang, array $context ): array {
	if ( is_array( $record['subs'] ?? null ) ) {
		return array_values( array_unique( array_filter( $record['subs'], 'is_string' ) ) );
	}
	$parent = afoideli_lsan_parent( $record, $context );
	return array() !== $parent && ! empty( $parent['on'][ $lang ] ) && '' !== $parent['sub'] ? array( $parent['sub'] ) : array();
}

/**
 * What every projection needs of the whole catalogue, read once: each maker's name; each collection's category and,
 * for a sanitary collection, its name, its own `sub` and the languages its page is published in; and, for each
 * language, how many of the category's products each collection holds on each page (the whole category's "" and each
 * sub-category's), and the sub-categories its products are listed under.
 *
 * @param object $source The builder's source: records(), published(), langs().
 * @param string $family The family.
 * @return array
 */
function afoideli_lsan_prepare( $source, string $family ): array {
	$context = array(
		'family'      => $family,
		'brands'      => array(),
		'collections' => array(),
		'counts'      => array(),
	);
	foreach ( $source->records( 'brand' ) as $uid => $record ) {
		$context['brands'][ $uid ] = is_string( $record['name'] ?? null ) && '' !== $record['name'] ? $record['name'] : $uid;
	}
	foreach ( $source->records( 'collection' ) as $uid => $record ) {
		$entry = array( 'sanitary' => AFOIDELI_LSAN_CATEGORY === ( $record['category'] ?? null ) && is_string( $record['slug'] ?? null ) && '' !== $record['slug'] );
		if ( $entry['sanitary'] ) {
			$entry['name'] = (string) ( $record['name'] ?? '' );
			$entry['sub']  = is_string( $record['sub'] ?? null ) ? $record['sub'] : '';
			$entry['slug'] = (string) $record['slug'];
			$entry['on']   = array();
			foreach ( $source->langs() as $lang ) {
				if ( $source->published( 'collection', $uid, $lang ) ) {
					$entry['on'][ $lang ] = true;
				}
			}
		}
		$context['collections'][ $uid ] = $entry;
	}
	foreach ( $source->records( 'product' ) as $uid => $record ) {
		$set = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
		foreach ( $source->langs() as $lang ) {
			if ( ! $source->published( 'product', $uid, $lang ) || ! afoideli_lsan_is_card( $record, $lang, $context ) ) {
				continue;
			}
			if ( '' !== $set && function_exists( 'afoideli_lscol_finish_key' ) ) {
				foreach ( afoideli_lsan_finishes( $record ) as $finish ) {
					$key = afoideli_lsan_finish_key( (string) ( $record['brand'] ?? '' ), $finish );
					$id  = afoideli_listing_choice_id( $family, $lang, 'finish', $key );
					$context['links'][ $lang ][ $set ][ $id ][ afoideli_lscol_finish_key( $finish ) ] = true;
				}
			}
			foreach ( array_merge( array( '' ), afoideli_lsan_product_subs( $record, $lang, $context ) ) as $sub ) {
				$context['counts'][ $lang ][ $set ][ $sub ] = ( $context['counts'][ $lang ][ $set ][ $sub ] ?? 0 ) + 1;
			}
		}
	}
	return $context;
}

/**
 * A product's finish chart as its card keeps it for the dialog that opens on demand: every finish of the record in its
 * order, with the id of its choice in the Finish filter, its option id, its name, its swatch, its heading (`group`, as
 * Itaca's) and its note (Flaminia's codes).
 *
 * @param array  $record The product record.
 * @param string $lang   "el" or "en".
 * @param string $maker  The maker's id.
 * @param string $family The family, for the choices' ids.
 * @return array<int, array{0: int, 1: string, 2: string, 3: string, 4: string, 5: string, 6: mixed}>
 */
function afoideli_lsan_chart( array $record, string $lang, string $maker, string $family ): array {
	$chart = array();
	foreach ( afoideli_lsan_finishes( $record ) as $finish ) {
		$name    = trim( afoideli_listing_text( $finish['name'], $lang ) );
		$chart[] = array(
			afoideli_listing_choice_id( $family, $lang, 'finish', afoideli_lsan_finish_key( $maker, $finish ) ),
			(string) $finish['id'],
			'' !== $name ? $name : trim( afoideli_listing_text( $finish['name'], 'en' ) ),
			afoideli_lsan_swatch( $finish['swatch'] ?? null ),
			trim( afoideli_listing_text( $finish['group'] ?? '', $lang ) ),
			trim( afoideli_listing_text( $finish['note'] ?? '', $lang ) ),
			$finish['group'] ?? '',
		);
	}
	return $chart;
}

/**
 * A record as a card of the sanitary category in a language, or null when it is not one of its cards.
 *
 * @param string $kind    "collection" or "product".
 * @param array  $record  The record.
 * @param string $lang    "el" or "en".
 * @param array  $context afoideli_lsan_prepare().
 * @return array|null [ card, set, subs, search, rows, sort ].
 */
function afoideli_lsan_project( string $kind, array $record, string $lang, array $context ): ?array {
	if ( ! is_string( $record['slug'] ?? null ) || '' === $record['slug'] || ! is_string( $record['id'] ?? null ) ) {
		return null;
	}
	$uid      = $record['id'];
	$brand_id = (string) ( $record['brand'] ?? '' );
	$brand    = array(
		'id'   => $brand_id,
		'name' => (string) ( $context['brands'][ $brand_id ] ?? $brand_id ),
	);
	$name     = (string) ( $record['name'] ?? '' );
	$picture  = 'collection' === $kind ? afoideli_listing_room_picture( $record, $lang ) : afoideli_listing_picture( $record, $lang );

	if ( 'collection' === $kind ) {
		if ( AFOIDELI_LSAN_CATEGORY !== ( $record['category'] ?? null ) ) {
			return null;
		}
		$facts    = afoideli_listing_facts( $record );
		$swatches = array();
		foreach ( is_array( $record['colours'] ?? null ) ? $record['colours'] : array() as $colour ) {
			$src = is_array( $colour ) && 'unavailable' !== ( $colour['status'] ?? '' ) ? afoideli_lsan_swatch( $colour['swatch'] ?? null ) : '';
			if ( '' !== $src && ! in_array( $src, $swatches, true ) ) {
				$swatches[] = $src;
			}
		}
		$counts = (array) ( $context['counts'][ $lang ][ $uid ] ?? array() );
		$own    = is_string( $record['sub'] ?? null ) ? $record['sub'] : '';
		$subs   = array_keys( $counts );
		if ( '' !== $own ) {
			$subs[] = $own;
		}
		return array(
			'card'   => array(
				'id'       => $uid,
				'name'     => $name,
				'brand'    => $brand,
				'slug'     => $record['slug'],
				'designer' => array_key_exists( 'designer', $facts ) ? trim( afoideli_listing_text( $facts['designer'], $lang ) ) : '',
				'summary'  => trim( afoideli_listing_text( $record['summary'] ?? '', $lang ) ),
				'picture'  => $picture,
				'counts'   => (object) array_map( 'intval', $counts ),
				'swatches' => afoideli_lsan_spaced( $swatches, AFOIDELI_LSAN_STRIP ),
				'links'    => $context['links'][ $lang ][ $uid ] ?? array(),
			),
			'set'    => $uid,
			'subs'   => array_values( array_unique( array_filter( array_map( 'strval', $subs ), 'strlen' ) ) ),
			'search' => array(),
			'rows'   => array(),
			'sort'   => array(
				'order' => afoideli_lsan_order_value( $record['order'] ?? null ),
				'count' => (int) ( $counts[''] ?? 0 ),
				'name'  => $name,
			),
		);
	}

	if ( ! afoideli_lsan_is_card( $record, $lang, $context ) ) {
		return null;
	}
	$words  = afoideli_lsan_words();
	$set    = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
	$parent = afoideli_lsan_parent( $record, $context );
	$on     = array() !== $parent && ! empty( $parent['on'][ $lang ] ) && '' !== $parent['slug'];
	$line   = $on && '' !== $parent['name'] ? $brand['name'] . ' · ' . $parent['name'] : $brand['name'];
	$type   = trim( afoideli_listing_text( $record['type'] ?? '', $lang ) );
	$facts  = afoideli_lsan_facts_line( $record, $lang );
	$kind_v = is_string( $record['kind'] ?? null ) && in_array( $record['kind'], AFOIDELI_SANITARY_KINDS, true ) ? $record['kind'] : '';
	$mounts = array();
	foreach ( is_array( $record['mounting'] ?? null ) ? $record['mounting'] : array() as $value ) {
		if ( is_string( $value ) && in_array( $value, AFOIDELI_SANITARY_MOUNTINGS, true ) && ! in_array( $value, $mounts, true ) ) {
			$mounts[] = $value;
		}
	}
	$chart = afoideli_lsan_chart( $record, $lang, $brand_id, (string) $context['family'] );

	// The values every row holds: the card-wide ones.
	$base = '' !== $brand['id'] ? array( 'maker' => array( array( $brand['id'], $brand['name'] ) ) ) : array();
	if ( $on && '' !== $parent['name'] ) {
		$base['set'] = array( array( $set, $parent['name'] ) );
	}
	if ( '' !== $type ) {
		$base['line'] = array( array( $type, $type ) );
	}
	if ( '' !== $kind_v ) {
		$base['kind'] = array( array( $kind_v, $words['kinds'][ $kind_v ][ $lang ] ) );
	}
	foreach ( $mounts as $value ) {
		$base['mount'][] = array( $value, $words['mountings'][ $value ][ $lang ] );
	}
	// One row for each distinct finish, in the record's order, with the first swatch the record gives it.
	$rows = array();
	$seen = array();
	foreach ( afoideli_lsan_finishes( $record ) as $at => $finish ) {
		$key = afoideli_lsan_finish_key( $brand_id, $finish );
		if ( isset( $seen[ $key ] ) ) {
			continue;
		}
		$seen[ $key ] = true;
		$rows[]       = $base + array( 'finish' => array( array( $key, $chart[ $at ][2], $chart[ $at ][3], $brand['name'] ) ) );
	}
	if ( array() === $rows ) {
		$rows[] = $base;
	}

	$search = array( $line, $name, $type, $facts );
	foreach ( $chart as $entry ) {
		if ( '' !== $entry[5] ) {
			$search[] = $entry[5];
		}
	}
	$strip = array();
	foreach ( $chart as $entry ) {
		if ( '' !== $entry[3] ) {
			$strip[] = $entry[3];
		}
	}
	return array(
		'translations' => '' === $type ? array() : array( 'line' => array( $type ) ),
		'card'   => array(
			'id'       => $uid,
			'name'     => $name,
			'brand'    => $brand,
			'set'      => $set,
			'set_slug' => $on ? $parent['slug'] : '',
			'line'     => $line,
			'slug'     => $record['slug'],
			'type'     => $type,
			'facts'    => $facts,
			'picture'  => $picture,
			'contain'  => 'context' !== ( $record['imageMode'] ?? 'isolated' ),
			'kind'     => $kind_v,
			'mounting' => $mounts,
			'finishes' => count( $chart ),
			'strip'    => afoideli_lsan_spaced( $strip, AFOIDELI_LSAN_STRIP ),
			'chart'    => $chart,
		),
		'set'    => $set,
		'subs'   => afoideli_lsan_product_subs( $record, $lang, $context ),
		'search' => array_values( array_filter( array_map( 'afoideli_lsan_key', $search ), 'strlen' ) ),
		'rows'   => $rows,
		'sort'   => array(
			'set'   => $on ? $set : '',
			'order' => afoideli_lsan_order_value( $record['order'] ?? null ),
			'code'  => afoideli_lsan_has_code( $record ),
			'name'  => $name,
		),
	);
}

/**
 * The order of a page's two lists (the proposal's "Order and layout").
 *
 * Collections: `order` first, a missing one last; then the most products in the whole category first (before any
 * filter or sub-category, so that a sub-category keeps the order of All); then the name in the page's collation, then
 * the id.
 *
 * Products: within each collection `order` first, a missing one last, then those that state a code, then the name and
 * the id; then one of each collection in turn, in the collections' order, until all are taken. A product whose
 * collection is not on the page comes after, in the same order.
 *
 * @param array  $members kind → uid → what its order needs.
 * @param string $lang    "el" or "en".
 * @return array{collection: string[], product: string[]}
 */
function afoideli_lsan_rank( array $members, string $lang ): array {
	$collections = $members['collection'] ?? array();
	$order       = array_map( 'strval', array_keys( $collections ) );
	usort(
		$order,
		static function ( $a, $b ) use ( $collections, $lang ) {
			return afoideli_lsan_by_order( $collections[ $a ]['order'], $collections[ $b ]['order'] )
				?: ( $collections[ $b ]['count'] <=> $collections[ $a ]['count'] )
				?: afoideli_listing_compare( mb_strtolower( $collections[ $a ]['name'], 'UTF-8' ), mb_strtolower( $collections[ $b ]['name'], 'UTF-8' ), $lang )
				?: strcmp( $a, $b );
		}
	);

	$products = $members['product'] ?? array();
	$groups   = array();
	foreach ( $order as $id ) {
		$groups[ $id ] = array();
	}
	$loose = array();
	foreach ( $products as $id => $sort ) {
		if ( '' !== $sort['set'] && isset( $groups[ $sort['set'] ] ) ) {
			$groups[ $sort['set'] ][] = (string) $id;
		} else {
			$loose[] = (string) $id;
		}
	}
	if ( array() !== $loose ) {
		$groups[''] = $loose;
	}
	foreach ( $groups as $set => $ids ) {
		usort(
			$ids,
			static function ( $a, $b ) use ( $products, $lang ) {
				return afoideli_lsan_by_order( $products[ $a ]['order'], $products[ $b ]['order'] )
					?: ( (int) $products[ $b ]['code'] <=> (int) $products[ $a ]['code'] )
					?: afoideli_listing_compare( mb_strtolower( $products[ $a ]['name'], 'UTF-8' ), mb_strtolower( $products[ $b ]['name'], 'UTF-8' ), $lang )
					?: strcmp( $a, $b );
			}
		);
		$groups[ $set ] = $ids;
	}
	return array(
		'collection' => $order,
		'product'    => afoideli_listing_round_robin( $groups ),
	);
}

return array(
	'family'    => 'sanitary-category',
	'category'  => AFOIDELI_LSAN_CATEGORY,
	'version'   => 2,
	'page_type' => 'category',
	'kinds'     => array(
		'collection' => 'collection',
		'product'    => 'product',
	),
	// A collection is matched through its products: it shows while one of its products on the page matches.
	'through'   => array( 'collection' => 'product' ),
	// The groups of the filters, as the page shows them: Type, Finish, Kind and Mounting above the cards, Maker and
	// Collection under More filters. A group is offered where a page has at least two of its values. Each shows the
	// number of products that hold a choice under the other groups' selection.
	'facets'    => array(
		'line'   => array(
			'id'     => 1,
			'order'  => 'text',
			'counts' => true,
			'label'  => array(
				'el' => 'Τύπος',
				'en' => 'Type',
			),
		),
		'finish' => array(
			'id'     => 2,
			'order'  => 'group',
			'first'  => true,
			'counts' => true,
			'label'  => array(
				'el' => 'Φινίρισμα',
				'en' => 'Finish',
			),
		),
		'kind'   => array(
			'id'     => 3,
			'order'  => 'given',
			'values' => AFOIDELI_SANITARY_KINDS,
			'counts' => true,
			'label'  => array(
				'el' => 'Είδος',
				'en' => 'Kind',
			),
		),
		'mount'  => array(
			'id'     => 4,
			'order'  => 'given',
			'values' => AFOIDELI_SANITARY_MOUNTINGS,
			'counts' => true,
			'label'  => array(
				'el' => 'Τοποθέτηση',
				'en' => 'Mounting',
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
	'prepare'   => 'afoideli_lsan_prepare',
	'project'   => 'afoideli_lsan_project',
	'rank'      => 'afoideli_lsan_rank',
	'term'      => 'afoideli_lsan_key',
);
