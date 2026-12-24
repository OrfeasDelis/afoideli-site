<?php
/**
 * The listing mapping of the sanitary category (docs/locks/sanitary-category.md, docs/design/pages/SANITARY_CATEGORY.md):
 * which collection and product records are its cards, what a card prints, what its filters read, what its search
 * matches, which sub-categories list a card and in what order. The rules are the ones the page was approved with
 * (D-100 to D-102); they moved here from the theme's inc/sanitary-category.php unchanged, so that the import prepares
 * them once and the page reads a bounded slice (D-103, D-107).
 *
 * The filters are card-wide, as the approved script compared them: within a group any chosen value, across groups one
 * product must hold them all. A product's rows are one for each family of colour its finishes hold (D-211), and every
 * row holds all its other values: maker, collection and kinds of piece.
 * So one row holds a finish together with everything else of the card, which is the card-wide rule, and the rows keep
 * the order of the record's finishes for the swatches a selection shows. A product with no finish has one row. A
 * collection has no row of its own: it is matched through its products (the definition's `through`), as the approved
 * script showed a collection while one of its products matched, with the count of those.
 *
 * The page opens on a room (D-222): each collection's card carries its own wide photograph, cleared, with its position
 * (`room`), and which choices its products hold together on each page (`holds`), so that a visit that begins with a
 * filter in its address opens on a collection that matches. The colours of the palette are shown by a maker's sample.
 *
 * The same functions make the bathroom furniture page's cards (furniture-category.php), by the context's `category`.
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

/** The key facts that state a product's code, by their English label in lower case, the first found winning. */
const AFOIDELI_LSAN_CODE_FACTS = array( 'code', 'article codes' );

/** How many samples a card's strip shows, spread over its list. */
const AFOIDELI_LSAN_STRIP = 5;

/** How many samples a sanitary collection's card shows, each of another family of colour. */
const AFOIDELI_LSAN_MINI       = 4;
const AFOIDELI_LSAN_MINI_FIRST = array( 'beige', 'brown', 'green', 'blue' );

/** The narrowest photograph that may open a page, in pixels. */
const AFOIDELI_LSAN_ROOM = 1200;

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
 * A finish as the filter offers it: the family of its colour (D-211), or null where neither its sample nor its name
 * says one.
 *
 * @param array  $finish A finish of a record.
 * @param string $lang   "el" or "en".
 * @return array{0: string, 1: string, 2: string}|null
 */
function afoideli_lsan_tone( array $finish, string $lang ): ?array {
	return afoideli_listing_group( AFOIDELI_LISTING_COLOURS, afoideli_listing_colour_family( $finish['swatch'] ?? null, $finish['name'] ?? '' ), $lang );
}

/**
 * Whether a photograph of a record may be shown large: its rights are cleared, it says in the language what it shows,
 * and its size is known.
 *
 * @param mixed  $picture A picture of the record.
 * @param string $lang    "el" or "en".
 */
function afoideli_lsan_cleared( $picture, string $lang ): bool {
	return is_array( $picture ) && 'cleared' === ( $picture['rights'] ?? '' ) && is_string( $picture['src'] ?? null ) && '' !== $picture['src']
		&& '' !== trim( afoideli_listing_text( $picture['alt'] ?? '', $lang ) ) && (int) ( $picture['width'] ?? 0 ) > 0 && (int) ( $picture['height'] ?? 0 ) > 0;
}

/**
 * The photograph with which a collection may open a page (D-222): the first cleared one of its hero, its wide
 * picture and its gallery that is wide enough and no taller than it is wide; null where it has none.
 *
 * @param array  $record A collection record.
 * @param string $lang   "el" or "en".
 * @return array{src: string, width: int, height: int, alt: string, position: string}|null
 */
function afoideli_lsan_room( array $record, string $lang ): ?array {
	$media = is_array( $record['media'] ?? null ) ? $record['media'] : array();
	foreach ( array_merge( array( $media['hero'] ?? null, $media['wide'] ?? null ), (array) ( $media['gallery'] ?? array() ) ) as $picture ) {
		if ( afoideli_lsan_cleared( $picture, $lang ) && (int) $picture['width'] >= AFOIDELI_LSAN_ROOM && (int) $picture['width'] >= (int) $picture['height'] ) {
			return afoideli_listing_picture( array( 'media' => array( 'card' => $picture ) ), $lang );
		}
	}
	return null;
}

/**
 * The key under which a collection's own page filters what a kind of this page shows of it (`fit` of
 * sanitary-collection.php): the kind's own where every such product of the collection has it, else another they share,
 * else their fixture. So a visitor who filtered finds there every piece he saw here.
 *
 * @param string     $kind A kind of AFOIDELI_LISTING_PIECES['sanitary'].
 * @param string[][] $fits The installations of each such product, its fixture first.
 */
function afoideli_lsan_fit( string $kind, array $fits ): string {
	$shared = array_values( array_intersect( ...$fits ) );
	if ( in_array( $kind, $shared, true ) ) {
		return $kind;
	}
	return $shared[1] ?? $shared[0] ?? '';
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
 * The parent of a product in the context: its collection's entry where that collection is of the page's category or a
 * sanitary one, or
 * an empty array.
 *
 * @param array $record  A product record.
 * @param array $context afoideli_lsan_prepare().
 */
function afoideli_lsan_parent( array $record, array $context ): array {
	$set = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
	return '' !== $set && is_array( $context['collections'][ $set ] ?? null ) && ! empty( $context['collections'][ $set ]['known'] ) ? $context['collections'][ $set ] : array();
}

/**
 * Whether a product is one of the category's cards in a language: its `category` is the page's, or it has none and its
 * collection is one of the page's, published in that language (Itaca's fittings: the proposal's "Which records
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
	$parent   = afoideli_lsan_parent( $record, $context );
	if ( ! is_string( $category ) || '' === $category ) {
		$category = array() !== $parent && ! empty( $parent['on'][ $lang ] ) ? $parent['category'] : '';
	}
	if ( $context['category'] === $category ) {
		return true;
	}
	// A washbasin with its cabinet is sanitary ware and bathroom furniture: it is on both pages (D-113).
	return 'furniture' === $context['category'] && AFOIDELI_LSAN_CATEGORY === $category && in_array( 'basin-cabinet', afoideli_listing_piece_families( $record, $category ), true );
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
 * @param string $family   The family.
 * @param string $category The category it lists: "sanitary" or "furniture" (furniture-category.php).
 * @return array
 */
function afoideli_lsan_prepare( $source, string $family, string $category = AFOIDELI_LSAN_CATEGORY ): array {
	$context = array(
		'family'      => $family,
		'category'    => $category,
		'brands'      => array(),
		'collections' => array(),
		'counts'      => array(),
	);
	foreach ( $source->records( 'brand' ) as $uid => $record ) {
		$context['brands'][ $uid ] = is_string( $record['name'] ?? null ) && '' !== $record['name'] ? $record['name'] : $uid;
	}
	foreach ( $source->records( 'collection' ) as $uid => $record ) {
		$own   = (string) ( is_string( $record['category'] ?? null ) ? $record['category'] : '' );
		$entry = array( 'known' => in_array( $own, array( $category, AFOIDELI_LSAN_CATEGORY ), true ) && is_string( $record['slug'] ?? null ) && '' !== $record['slug'] );
		if ( $entry['known'] ) {
			$entry['category'] = $own;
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
			$subs = array_merge( array( '' ), afoideli_lsan_product_subs( $record, $lang, $context ) );
			if ( '' !== $set && AFOIDELI_LSAN_CATEGORY === $category ) {
				$tones = array();
				foreach ( afoideli_lsan_finishes( $record ) as $finish ) {
					$tone = afoideli_lsan_tone( $finish, $lang );
					if ( null !== $tone ) {
						$tones[ afoideli_listing_choice_id( $family, $lang, 'finish', $tone[0] ) ] = true;
					}
				}
				$kinds = afoideli_listing_piece_families( $record, $category );
				foreach ( $kinds as $kind ) {
					if ( function_exists( 'afoideli_lscol_fits' ) ) {
						$context['fits'][ $lang ][ $set ][ $kind ][] = afoideli_lscol_fits( $record, afoideli_lscol_fixture( $record, $context ) );
					}
				}
				foreach ( $subs as $sub ) {
					foreach ( array() === $kinds ? array( '' ) : $kinds as $kind ) {
						$key = '' === $kind ? 0 : afoideli_listing_choice_id( $family, $lang, 'line', $kind );
						$context['holds'][ $lang ][ $set ][ $sub ][ $key ] = ( $context['holds'][ $lang ][ $set ][ $sub ][ $key ] ?? array() ) + $tones;
					}
				}
			}
			if ( '' !== $set ) {
				foreach ( afoideli_lsan_finishes( $record ) as $finish ) {
					$tone = afoideli_lsan_tone( $finish, $lang );
					if ( null === $tone ) {
						continue;
					}
					$id = afoideli_listing_choice_id( $family, $lang, 'finish', $tone[0] );
					if ( function_exists( 'afoideli_lscol_finish_key' ) ) {
						$context['links'][ $lang ][ $set ][ $id ][ afoideli_lscol_finish_key( $finish ) ] = true;
					}
					// The makers' own samples of a family that a chosen family shows on the collection's card.
					$swatch = afoideli_lsan_swatch( $finish['swatch'] ?? null );
					if ( '' !== $swatch && count( $context['tones'][ $lang ][ $set ][ $id ] ?? array() ) < AFOIDELI_LSAN_STRIP ) {
						$context['tones'][ $lang ][ $set ][ $id ][ $swatch ] = true;
					}
				}
			}
			foreach ( $subs as $sub ) {
				$context['counts'][ $lang ][ $set ][ $sub ] = ( $context['counts'][ $lang ][ $set ][ $sub ] ?? 0 ) + 1;
			}
		}
	}
	// The sample each colour is shown by: of the collection with the most products that has one.
	foreach ( AFOIDELI_LSAN_CATEGORY === $category ? $context['tones'] ?? array() : array() as $lang => $sets ) {
		uksort( $sets, static fn( $a, $b ) => ( $context['counts'][ $lang ][ $b ][''] ?? 0 ) <=> ( $context['counts'][ $lang ][ $a ][''] ?? 0 ) ?: strcmp( $a, $b ) );
		foreach ( $sets as $tones ) {
			foreach ( $tones as $id => $swatches ) {
				$context['samples'][ $lang ][ $id ] = $context['samples'][ $lang ][ $id ] ?? (string) array_key_first( $swatches );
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
 * @param string $family The family, for the choices' ids.
 * @return array<int, array{0: int, 1: string, 2: string, 3: string, 4: string, 5: string, 6: mixed}>
 */
function afoideli_lsan_chart( array $record, string $lang, string $family ): array {
	$chart = array();
	foreach ( afoideli_lsan_finishes( $record ) as $finish ) {
		$name    = trim( afoideli_listing_text( $finish['name'], $lang ) );
		$tone    = afoideli_lsan_tone( $finish, $lang );
		$chart[] = array(
			null === $tone ? 0 : afoideli_listing_choice_id( $family, $lang, 'finish', $tone[0] ),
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
		if ( $context['category'] !== ( $record['category'] ?? null ) ) {
			return null;
		}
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
		$more = array();
		if ( AFOIDELI_LSAN_CATEGORY === $context['category'] ) {
			// The card's frame stands upright: the collection's own upright photograph fills it, else its room (D-222).
			$upright = $record['media']['card'] ?? null;
			if ( afoideli_lsan_cleared( $upright, $lang ) && (int) $upright['height'] > (int) $upright['width'] ) {
				$picture = afoideli_listing_picture( $record, $lang );
			}
			$fits = array();
			foreach ( $context['fits'][ $lang ][ $uid ] ?? array() as $kind => $list ) {
				$fits[ afoideli_listing_choice_id( (string) $context['family'], $lang, 'line', (string) $kind ) ] = afoideli_lsan_fit( (string) $kind, $list );
			}
			// One sample of each family of colour, the ones that tell the range apart first; white only where few are left.
			$mini  = array();
			$tones = $context['tones'][ $lang ][ $uid ] ?? array();
			foreach ( array_unique( array_merge( AFOIDELI_LSAN_MINI_FIRST, array_keys( AFOIDELI_LISTING_COLOURS ) ) ) as $colour ) {
				$own = $tones[ afoideli_listing_choice_id( (string) $context['family'], $lang, 'finish', $colour ) ] ?? array();
				if ( array() !== $own ) {
					$mini[ $colour ] = (string) array_key_first( $own );
				}
			}
			if ( count( $mini ) > AFOIDELI_LSAN_MINI ) {
				unset( $mini['white'] );
			}
			$more = array(
				'room'  => afoideli_lsan_room( $record, $lang ),
				'mini'  => array_slice( array_values( $mini ), 0, AFOIDELI_LSAN_MINI ),
				'fits'  => $fits,
				'holds' => array_map( static fn( $kinds ) => array_map( 'array_keys', $kinds ), $context['holds'][ $lang ][ $uid ] ?? array() ),
			);
		}
		return array(
			'card'   => $more + array(
				'id'       => $uid,
				'name'     => $name,
				'brand'    => $brand,
				'slug'     => $record['slug'],
				'picture'  => $picture,
				'counts'   => (object) array_map( 'intval', $counts ),
				'swatches' => afoideli_lsan_spaced( $swatches, AFOIDELI_LSAN_STRIP ),
				'links'    => $context['links'][ $lang ][ $uid ] ?? array(),
				'tones'    => array_map( 'array_keys', $context['tones'][ $lang ][ $uid ] ?? array() ),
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
	$set    = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
	$parent = afoideli_lsan_parent( $record, $context );
	$on     = array() !== $parent && ! empty( $parent['on'][ $lang ] ) && '' !== $parent['slug'];
	$line   = $on && '' !== $parent['name'] ? $brand['name'] . ' · ' . $parent['name'] : $brand['name'];
	$type   = trim( afoideli_listing_text( $record['type'] ?? '', $lang ) );
	$facts  = afoideli_lsan_facts_line( $record, $lang );
	$pieces = AFOIDELI_LISTING_PIECES[ $context['category'] ];
	$own    = is_string( $record['category'] ?? null ) && '' !== $record['category'] ? $record['category'] : (string) ( $parent['category'] ?? $context['category'] );
	$kinds  = afoideli_listing_piece_families( $record, $own );
	if ( 'furniture' === $context['category'] && AFOIDELI_LSAN_CATEGORY === $own ) {
		$kinds = array( 'cabinet' );
	}
	$chart = afoideli_lsan_chart( $record, $lang, (string) $context['family'] );

	// The values every row holds: the card-wide ones.
	$base = '' !== $brand['id'] ? array( 'maker' => array( array( $brand['id'], $brand['name'] ) ) ) : array();
	if ( $on && '' !== $parent['name'] ) {
		$base['set'] = array( array( $set, $parent['name'] ) );
	}
	foreach ( $kinds as $id ) {
		$base['line'][] = afoideli_listing_group( $pieces, $id, $lang );
	}
	// One row for each family of colour its finishes hold, in the record's order.
	$rows = array();
	foreach ( afoideli_lsan_finishes( $record ) as $finish ) {
		$tone = afoideli_lsan_tone( $finish, $lang );
		if ( null !== $tone && ! isset( $rows[ $tone[0] ] ) ) {
			if ( AFOIDELI_LSAN_CATEGORY === $context['category'] ) {
				// A colour is shown by a maker's own sample, the same on every page (D-222).
				$tone[2] = (string) ( $context['samples'][ $lang ][ afoideli_listing_choice_id( (string) $context['family'], $lang, 'finish', $tone[0] ) ] ?? '' );
			}
			$rows[ $tone[0] ] = $base + array( 'finish' => array( $tone ) );
		}
	}
	$rows = array_values( $rows );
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
			'kinds'    => $kinds,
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
	'version'   => 4,
	'page_type' => 'category',
	'kinds'     => array(
		'collection' => 'collection',
		'product'    => 'product',
	),
	// A collection is matched through its products: it shows while one of its products on the page matches.
	'through'   => array( 'collection' => 'product' ),
	// The groups of the filters, as the page shows them: Type and Colour above the cards, Maker and Collection beside
	// them, each of general families (D-211: groups.php). A group is offered where a page has at least two of its
	// values. Each shows the number of products that hold a choice under the other groups' selection.
	'facets'    => array(
		'line'   => array(
			'id'     => 1,
			'order'  => 'given',
			'values' => array_keys( AFOIDELI_LISTING_PIECES['sanitary'] ),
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
		'collection' => array( 'id', 'slug', 'name', 'brand', 'category', 'sub', 'order', 'media.card', 'media.hero', 'media.wide', 'media.gallery', 'colours[].swatch', 'colours[].status' ),
		'product'    => array( 'id', 'slug', 'name', 'brand', 'category', 'collection', 'type', 'order', 'imageMode', 'media.card', 'kind', 'mounting', 'subs', 'finishes[].id', 'finishes[].name', 'finishes[].swatch', 'finishes[].group', 'finishes[].note', 'finishes[].separate', 'keyFacts[].label', 'keyFacts[].value' ),
	),
	'prepare'   => 'afoideli_lsan_prepare',
	'project'   => 'afoideli_lsan_project',
	'rank'      => 'afoideli_lsan_rank',
	'term'      => 'afoideli_lsan_key',
);
