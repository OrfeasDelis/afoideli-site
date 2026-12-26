<?php
/**
 * The listing mapping of the brand directory (docs/locks/brands.md, docs/design/pages/BRANDS.md): /brands/ and
 * /en/brands/, from the owner's merged design (docs/design/proposals/brands/, #75).
 *
 * One card per brand record. What a card holds is prepared here, at import, so that the page reads a bounded slice
 * and no record (D-103):
 *   - its name, its page's slug, its initial;
 *   - its categories, derived: the categories of its collections published in the language, and of its products of no
 *     collection published in the language, in the taxonomy's order. A brand record names no category;
 *   - one picture: the brand record's own `media.card` where its rights are cleared (a permanent editorial choice can
 *     be held there), else the first of its published collections in the listings' order (`order`, name, id) whose
 *     hero is cleared and described in the language, else whose card is; with that collection's name as the caption.
 *     No picture is invented: a brand with none shows the theme's "image pending" treatment.
 *
 * Its one filter group is the category, in the taxonomy's order; a brand without a category matches no category but
 * stays in the unfiltered directory. Its search key is the name, folded as the listing system folds every name.
 * The order is alphabetical, in the language's collation.
 *
 * Pure functions on a record's JSON: tests/php/brands.test.php runs them without WordPress.
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'AFOIDELI_LISTING_TEST' ) ) {
	exit;
}

/**
 * The categories as the import wrote them from content/taxonomy/categories.json: id → { labels: { el, en } }, in the
 * tree's order. From the source when it offers them (the tests), else from the frame builder, which reads the terms.
 *
 * @param object $source The builder's source.
 * @return array
 */
function afoideli_lbrands_categories( $source ): array {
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
function afoideli_lbrands_usable( $picture, string $lang ): bool {
	return is_array( $picture ) && 'cleared' === ( $picture['rights'] ?? '' )
		&& is_string( $picture['src'] ?? null ) && '' !== trim( $picture['src'] )
		&& (int) ( $picture['width'] ?? 0 ) > 0 && (int) ( $picture['height'] ?? 0 ) > 0
		&& '' !== trim( afoideli_listing_text( $picture['alt'] ?? '', $lang ) );
}

/**
 * A picture as a card holds it.
 *
 * @param array  $picture An ImageRef that afoideli_lbrands_usable() accepts.
 * @param string $lang    "el" or "en".
 */
function afoideli_lbrands_picture( array $picture, string $lang ): array {
	return afoideli_listing_picture( array( 'media' => array( 'card' => $picture ) ), $lang );
}

/**
 * What every brand's card needs of the rest of the catalogue, read once: the categories' labels and order, each
 * brand's categories and its picture, by language.
 *
 * @param object $source The builder's source: records( type ), published( type, uid, lang ), langs().
 * @param string $family The family's name.
 * @return array
 */
function afoideli_lbrands_prepare( $source, string $family ): array {
	$context = array(
		'family'     => $family,
		'categories' => array(),
		'kinds'      => array(),
		'pictures'   => array(),
	);
	$at      = 0;
	foreach ( afoideli_lbrands_categories( $source ) as $id => $entry ) {
		$context['categories'][ (string) $id ] = array(
			'at'     => $at++,
			'labels' => (array) ( $entry['labels'] ?? array() ),
		);
	}

	$candidates = array();
	foreach ( $source->records( 'collection' ) as $uid => $record ) {
		$brand    = (string) ( $record['brand'] ?? '' );
		$category = (string) ( $record['category'] ?? '' );
		if ( '' === $brand ) {
			continue;
		}
		foreach ( $source->langs() as $lang ) {
			if ( ! $source->published( 'collection', (string) $uid, $lang ) ) {
				continue;
			}
			foreach ( afoideli_listing_categories( $record ) as $place ) {
				$context['kinds'][ $brand ][ $lang ][ $place ] = true;
			}
			$hero    = $record['media']['hero'] ?? null;
			$card    = $record['media']['card'] ?? null;
			$picture = afoideli_lbrands_usable( $hero, $lang ) ? $hero : ( afoideli_lbrands_usable( $card, $lang ) ? $card : null );
			if ( null === $picture ) {
				continue;
			}
			$order                           = $record['order'] ?? null;
			$candidates[ $brand ][ $lang ][] = array(
				'order'   => is_int( $order ) || is_float( $order ) ? (float) $order : PHP_FLOAT_MAX,
				'name'    => afoideli_listing_text( $record['name'] ?? '', $lang ),
				'id'      => (string) $uid,
				'picture' => afoideli_lbrands_picture( $picture, $lang ),
			);
		}
	}
	foreach ( $source->records( 'product' ) as $uid => $record ) {
		$brand    = (string) ( $record['brand'] ?? '' );
		$category = (string) ( $record['category'] ?? '' );
		if ( '' === $brand || '' === $category || ( is_string( $record['collection'] ?? null ) && '' !== $record['collection'] ) ) {
			continue;
		}
		foreach ( $source->langs() as $lang ) {
			if ( $source->published( 'product', (string) $uid, $lang ) ) {
				$context['kinds'][ $brand ][ $lang ][ $category ] = true;
			}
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
			$context['pictures'][ $brand ][ $lang ] = array(
				'work'    => $list[0]['name'],
				'picture' => $list[0]['picture'],
			);
		}
	}
	return $context;
}

/**
 * A brand record as a card of the directory in a language, or null when it is not one.
 *
 * @param string $kind    "brand".
 * @param array  $record  The brand's record.
 * @param string $lang    "el" or "en".
 * @param array  $context afoideli_lbrands_prepare().
 * @return array|null
 */
function afoideli_lbrands_project( string $kind, array $record, string $lang, array $context ): ?array {
	$name = trim( afoideli_listing_text( $record['name'] ?? '', $lang ) );
	$slug = is_string( $record['slug'] ?? null ) ? $record['slug'] : '';
	if ( 'brand' !== $kind || '' === $name || '' === $slug || str_contains( $name, '[PLACEHOLDER]' ) ) {
		return null;
	}
	$id = (string) ( $record['id'] ?? '' );

	// Its categories, in the taxonomy's order; a category the terms do not name is not shown.
	$kinds = array();
	foreach ( array_keys( (array) ( $context['kinds'][ $id ][ $lang ] ?? array() ) ) as $category ) {
		$label = trim( (string) ( $context['categories'][ $category ]['labels'][ $lang ] ?? '' ) );
		if ( '' !== $label ) {
			// The sample is the category's id, so the page's choices name it in both languages.
			$kinds[ (string) $category ] = array( (string) $category, $label, (string) $category );
		}
	}
	uksort(
		$kinds,
		static function ( $a, $b ) use ( $context ) {
			return ( $context['categories'][ $a ]['at'] ?? PHP_INT_MAX ) <=> ( $context['categories'][ $b ]['at'] ?? PHP_INT_MAX ) ?: strcmp( (string) $a, (string) $b );
		}
	);
	$kinds = array_values( $kinds );

	// Its picture: its own where cleared, else its first collection's.
	$own  = $record['media']['card'] ?? null;
	$work = '';
	if ( afoideli_lbrands_usable( $own, $lang ) ) {
		$picture = afoideli_lbrands_picture( $own, $lang );
	} elseif ( isset( $context['pictures'][ $id ][ $lang ] ) ) {
		$picture = $context['pictures'][ $id ][ $lang ]['picture'];
		$work    = $context['pictures'][ $id ][ $lang ]['work'];
	} else {
		$picture = afoideli_listing_picture( array(), $lang );
	}

	$folded = afoideli_listing_plain_key( $name );
	return array(
		'card'   => array(
			'id'      => $id,
			'name'    => $name,
			'slug'    => $slug,
			'initial' => mb_strtoupper( mb_substr( $folded, 0, 1, 'UTF-8' ), 'UTF-8' ),
			'kinds'   => $kinds,
			'picture' => $picture,
			'work'    => $work,
		),
		'set'    => '',
		'subs'   => array(),
		'search' => array( $folded ),
		'rows'   => array( array() !== $kinds ? array( 'category' => $kinds ) : array() ),
		'sort'   => array( 'name' => $name ),
	);
}

/**
 * The order of the directory: by name, in the language's collation, then by id.
 *
 * @param array  $members kind → uid → the `sort` of its projection.
 * @param string $lang    "el" or "en".
 * @return array<string, string[]>
 */
function afoideli_lbrands_rank( array $members, string $lang ): array {
	$order = array();
	foreach ( $members as $kind => $sorts ) {
		$ids = array_map( 'strval', array_keys( $sorts ) );
		usort(
			$ids,
			static function ( $a, $b ) use ( $sorts, $lang ) {
				return afoideli_listing_compare( $sorts[ $a ]['name'], $sorts[ $b ]['name'], $lang ) ?: strcmp( $a, $b );
			}
		);
		$order[ $kind ] = $ids;
	}
	return $order;
}

/**
 * The categories' ids in the taxonomy's order: the filter group's `given` order.
 *
 * @param mixed $context afoideli_lbrands_prepare().
 * @return string[]
 */
function afoideli_lbrands_category_order( $context ): array {
	return array_map( 'strval', array_keys( (array) ( $context['categories'] ?? array() ) ) );
}

return array(
	'family'    => 'brands',
	// The directory lists the makers of every category: it belongs to none (D-130).
	'category'  => 'all',
	'version'   => 2,
	'page_type' => 'list',
	'kinds'     => array( 'brand' => 'brand' ),
	'facets'    => array(
		'category' => array(
			'id'          => 1,
			'order'       => 'given',
			'values_from' => 'afoideli_lbrands_category_order',
			'label'       => array(
				'el' => 'Κατηγορίες',
				'en' => 'Categories',
			),
		),
	),
	'reads'     => array(
		'brand'      => array( 'id', 'slug', 'name', 'media.card' ),
		'collection' => array( 'brand', 'category', 'alsoIn', 'order', 'name', 'media.hero', 'media.card' ),
		'product'    => array( 'brand', 'category', 'collection' ),
	),
	'prepare'   => 'afoideli_lbrands_prepare',
	'project'   => 'afoideli_lbrands_project',
	'rank'      => 'afoideli_lbrands_rank',
);
