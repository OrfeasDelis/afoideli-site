<?php
/**
 * The listing mapping of the brand profiles (docs/locks/brand.md, docs/design/pages/BRAND.md): /brands/<slug>/ and
 * /en/brands/<slug>/, from the owner's merged design (docs/design/proposals/brand/, #77).
 *
 * Each brand is one page of the family: its `sub` is the brand's slug. A page holds two lists, prepared here at import
 * so that a request reads a bounded slice and no record (D-103):
 *   - `maker`: one card, the brand itself: its name and its introduction (`summary`, #78), and up to four featured
 *     rooms. The rooms are derived: the brand's published collections in the listings' order (`order`, name, id), the
 *     first of each category first, then the rest, each with its cleared, described hero (else its card), its name, its
 *     credit and its category;
 *   - `collection`: one card per published collection of the brand: name, page, card picture, category, the tile look
 *     (`sub`, tiles only) and the credit the record documents (Designer, Author or Line, as a key fact).
 * Its filter groups are the category and, for tiles, the look. Its search keys are the name and the credit. A brand
 * with no published collection still has its page: its `maker` card and an empty list.
 *
 * Pure functions on a record's JSON: tests/php/brand.test.php runs them without WordPress.
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'AFOIDELI_LISTING_TEST' ) ) {
	exit;
}

/** How many rooms the opening shows at most (the design's four). */
const AFOIDELI_LBRAND_ROOMS = 4;

/** The key facts that credit a collection, in the order the page prefers them (their English labels, folded). */
const AFOIDELI_LBRAND_CREDITS = array( 'designer', 'author', 'line' );

/**
 * The categories and their sub-categories as the import wrote them: id → { labels: { el, en }, subs: { sub: { el, en } } }.
 *
 * @param object $source The builder's source.
 * @return array
 */
function afoideli_lbrand_categories( $source ): array {
	if ( method_exists( $source, 'categories' ) ) {
		return (array) $source->categories();
	}
	return class_exists( 'Afoideli_Frame_Builder' ) ? Afoideli_Frame_Builder::categories() : array();
}

/**
 * Whether a picture may be shown in a language: cleared, with a file, a size and a description.
 *
 * @param mixed  $picture An ImageRef.
 * @param string $lang    "el" or "en".
 */
function afoideli_lbrand_usable( $picture, string $lang ): bool {
	return is_array( $picture ) && 'cleared' === ( $picture['rights'] ?? '' )
		&& is_string( $picture['src'] ?? null ) && '' !== trim( $picture['src'] )
		&& (int) ( $picture['width'] ?? 0 ) > 0 && (int) ( $picture['height'] ?? 0 ) > 0
		&& '' !== trim( afoideli_listing_text( $picture['alt'] ?? '', $lang ) );
}

/**
 * The credit a collection's record documents: its first key fact labelled Designer, Author or Line; "" where none.
 *
 * @param array $record A collection record.
 */
function afoideli_lbrand_credit( array $record ): string {
	$facts = afoideli_listing_facts( $record );
	foreach ( AFOIDELI_LBRAND_CREDITS as $label ) {
		$value = $facts[ $label ] ?? null;
		if ( is_string( $value ) && '' !== trim( $value ) ) {
			return trim( $value );
		}
	}
	return '';
}

/**
 * What every page needs of the catalogue, read once: the categories' labels and order, each brand's slug, and each
 * brand's featured rooms by language.
 *
 * @param object $source The builder's source: records( type ), published( type, uid, lang ), langs().
 * @param string $family The family's name.
 * @return array
 */
function afoideli_lbrand_prepare( $source, string $family ): array {
	$context = array(
		'family'     => $family,
		'categories' => array(),
		'slugs'      => array(),
		'rooms'      => array(),
	);
	$at      = 0;
	foreach ( afoideli_lbrand_categories( $source ) as $id => $entry ) {
		$context['categories'][ (string) $id ] = array(
			'at'     => $at++,
			'labels' => (array) ( $entry['labels'] ?? array() ),
			'subs'   => (array) ( $entry['subs'] ?? array() ),
		);
	}
	foreach ( $source->records( 'brand' ) as $uid => $record ) {
		if ( is_string( $record['slug'] ?? null ) && '' !== $record['slug'] ) {
			$context['slugs'][ (string) $uid ] = $record['slug'];
		}
	}

	// Each brand's published collections with a picture for a room, by language, in the listings' order.
	$candidates = array();
	foreach ( $source->records( 'collection' ) as $uid => $record ) {
		$brand = (string) ( $record['brand'] ?? '' );
		if ( '' === $brand || ! is_string( $record['slug'] ?? null ) ) {
			continue;
		}
		foreach ( $source->langs() as $lang ) {
			if ( ! $source->published( 'collection', (string) $uid, $lang ) ) {
				continue;
			}
			$hero    = $record['media']['hero'] ?? null;
			$card    = $record['media']['card'] ?? null;
			$picture = afoideli_lbrand_usable( $hero, $lang ) ? $hero : ( afoideli_lbrand_usable( $card, $lang ) ? $card : null );
			if ( null === $picture ) {
				continue;
			}
			$order                           = $record['order'] ?? null;
			$category                        = (string) ( $record['category'] ?? '' );
			$candidates[ $brand ][ $lang ][] = array(
				'order'    => is_int( $order ) || is_float( $order ) ? (float) $order : PHP_FLOAT_MAX,
				'id'       => (string) $uid,
				'slug'     => $record['slug'],
				'name'     => afoideli_listing_text( $record['name'] ?? '', $lang ),
				'category' => $category,
				'label'    => (string) ( $context['categories'][ $category ]['labels'][ $lang ] ?? '' ),
				'credit'   => afoideli_lbrand_credit( $record ),
				'picture'  => afoideli_listing_picture( array( 'media' => array( 'card' => $picture ) ), $lang ),
			);
		}
	}
	foreach ( $candidates as $brand => $by_lang ) {
		foreach ( $by_lang as $lang => $list ) {
			usort(
				$list,
				static function ( $a, $b ) use ( $lang ) {
					return ( $a['order'] <=> $b['order'] ) ?: afoideli_listing_compare( $a['name'], $b['name'], $lang ) ?: strcmp( $a['id'], $b['id'] );
				}
			);
			// The first of each category first, so that a maker of several categories shows each; then the rest.
			$rooms = array();
			$seen  = array();
			foreach ( $list as $entry ) {
				if ( ! isset( $seen[ $entry['category'] ] ) && count( $rooms ) < AFOIDELI_LBRAND_ROOMS ) {
					$seen[ $entry['category'] ] = true;
					$rooms[ $entry['id'] ]      = $entry;
				}
			}
			foreach ( $list as $entry ) {
				if ( count( $rooms ) < AFOIDELI_LBRAND_ROOMS && ! isset( $rooms[ $entry['id'] ] ) ) {
					$rooms[ $entry['id'] ] = $entry;
				}
			}
			$rooms = array_values( $rooms );
			usort(
				$rooms,
				static function ( $a, $b ) use ( $lang ) {
					return ( $a['order'] <=> $b['order'] ) ?: afoideli_listing_compare( $a['name'], $b['name'], $lang ) ?: strcmp( $a['id'], $b['id'] );
				}
			);
			$context['rooms'][ $brand ][ $lang ] = array_map(
				static function ( $room ) {
					unset( $room['order'] );
					return $room;
				},
				$rooms
			);
		}
	}
	return $context;
}

/**
 * A record as a card of a brand's page in a language, or null when it is not one.
 *
 * @param string $kind    "maker" or "collection".
 * @param array  $record  The record.
 * @param string $lang    "el" or "en".
 * @param array  $context afoideli_lbrand_prepare().
 * @return array|null
 */
function afoideli_lbrand_project( string $kind, array $record, string $lang, array $context ): ?array {
	$name = trim( afoideli_listing_text( $record['name'] ?? '', $lang ) );
	$id   = (string) ( $record['id'] ?? '' );
	if ( '' === $name || str_contains( $name, '[PLACEHOLDER]' ) || ! is_string( $record['slug'] ?? null ) || '' === $record['slug'] ) {
		return null;
	}

	if ( 'maker' === $kind ) {
		return array(
			'card'   => array(
				'id'      => $id,
				'name'    => $name,
				'slug'    => $record['slug'],
				'summary' => trim( afoideli_listing_text( $record['summary'] ?? '', $lang ) ),
				'rooms'   => array_values( (array) ( $context['rooms'][ $id ][ $lang ] ?? array() ) ),
			),
			'set'    => '',
			'subs'   => array( $record['slug'] ),
			'search' => array(),
			'rows'   => array( array() ),
			'sort'   => array( 'name' => $name ),
		);
	}

	$brand = (string) ( $record['brand'] ?? '' );
	$page  = (string) ( $context['slugs'][ $brand ] ?? '' );
	if ( 'collection' !== $kind || '' === $page ) {
		return null;
	}
	$category = (string) ( $record['category'] ?? '' );
	$label    = trim( (string) ( $context['categories'][ $category ]['labels'][ $lang ] ?? '' ) );
	$look     = 'tiles' === $category && is_string( $record['sub'] ?? null ) ? $record['sub'] : '';
	$words    = '' !== $look ? trim( (string) ( $context['categories'][ $category ]['subs'][ $look ][ $lang ] ?? '' ) ) : '';
	$credit   = afoideli_lbrand_credit( $record );
	$order    = $record['order'] ?? null;

	$row    = array();
	$listed = array();
	if ( '' !== $label ) {
		$row['category'] = array( array( $category, $label, $category ) );
		// The other categories that list it (D-228): the maker's page finds it under each.
		foreach ( array_slice( afoideli_listing_categories( $record ), 1 ) as $other ) {
			$also = trim( (string) ( $context['categories'][ $other ]['labels'][ $lang ] ?? '' ) );
			if ( '' !== $also ) {
				$row['category'][] = array( $other, $also, $other );
				$listed[]          = $other;
			}
		}
	}
	if ( '' !== $words ) {
		$row['look'] = array( array( $look, $words, $look ) );
	}
	$search = array( afoideli_listing_plain_key( $name ) );
	if ( '' !== $credit ) {
		$search[] = afoideli_listing_plain_key( $credit );
	}
	return array(
		'card'   => array(
			'id'       => $id,
			'name'     => $name,
			'slug'     => $record['slug'],
			'brand'    => $brand,
			'category' => '' !== $label ? $category : '',
			'label'    => $label,
			'look'     => '' !== $words ? $look : '',
			'words'    => $words,
			'credit'   => $credit,
			'picture'  => afoideli_listing_picture( $record, $lang ),
		) + ( array() !== $listed ? array( 'also' => $listed ) : array() ),
		'set'    => '',
		'subs'   => array( $page ),
		'search' => $search,
		'rows'   => array( $row ),
		'sort'   => array(
			'order' => is_int( $order ) || is_float( $order ) ? (float) $order : PHP_FLOAT_MAX,
			'name'  => $name,
		),
	);
}

/**
 * The order of a page's lists: the collections by `order`, then name in the language's collation, then id.
 *
 * @param array  $members kind → uid → the `sort` of its projection.
 * @param string $lang    "el" or "en".
 * @return array<string, string[]>
 */
function afoideli_lbrand_rank( array $members, string $lang ): array {
	$order = array();
	foreach ( $members as $kind => $sorts ) {
		$ids = array_map( 'strval', array_keys( $sorts ) );
		usort(
			$ids,
			static function ( $a, $b ) use ( $sorts, $lang ) {
				return ( ( $sorts[ $a ]['order'] ?? 0 ) <=> ( $sorts[ $b ]['order'] ?? 0 ) )
					?: afoideli_listing_compare( $sorts[ $a ]['name'], $sorts[ $b ]['name'], $lang ) ?: strcmp( $a, $b );
			}
		);
		$order[ $kind ] = $ids;
	}
	return $order;
}

/**
 * The categories' ids in the taxonomy's order, for the category group's `given` order.
 *
 * @param mixed $context afoideli_lbrand_prepare().
 * @return string[]
 */
function afoideli_lbrand_category_order( $context ): array {
	return array_map( 'strval', array_keys( (array) ( $context['categories'] ?? array() ) ) );
}

/**
 * The tile looks' ids in the taxonomy's order, for the look group's `given` order.
 *
 * @param mixed $context afoideli_lbrand_prepare().
 * @return string[]
 */
function afoideli_lbrand_look_order( $context ): array {
	return array_map( 'strval', array_keys( (array) ( $context['categories']['tiles']['subs'] ?? array() ) ) );
}

return array(
	'family'    => 'brand',
	// A maker's page lists its collections of every category: it belongs to none (D-130, D-171).
	'category'  => 'all',
	'version'   => 2,
	'page_type' => 'brand',
	'kinds'     => array(
		'maker'      => 'brand',
		'collection' => 'collection',
	),
	'facets'    => array(
		'category' => array(
			'id'          => 1,
			'order'       => 'given',
			'values_from' => 'afoideli_lbrand_category_order',
			'label'       => array(
				'el' => 'Κατηγορίες',
				'en' => 'Categories',
			),
		),
		'look'     => array(
			'id'          => 2,
			'order'       => 'given',
			'values_from' => 'afoideli_lbrand_look_order',
			'label'       => array(
				'el' => 'Όψη',
				'en' => 'Look',
			),
		),
	),
	'reads'     => array(
		'brand'      => array( 'id', 'slug', 'name', 'summary' ),
		'collection' => array( 'id', 'slug', 'name', 'brand', 'category', 'sub', 'alsoIn', 'order', 'media.card', 'media.hero', 'keyFacts[].label', 'keyFacts[].value' ),
	),
	'prepare'   => 'afoideli_lbrand_prepare',
	'project'   => 'afoideli_lbrand_project',
	'rank'      => 'afoideli_lbrand_rank',
);
