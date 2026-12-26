<?php
/**
 * What the site search holds of a record (D-116): one entry per record and language, projected from the record's JSON
 * and a small context of names the builder reads once. Pure, like a listing mapping: tests/php/search.test.php runs it
 * on small records.
 *
 * An entry is what the Node site's search document held (lib/content/resolve/indexes.ts, lib/search/words.ts), for every
 * brand, collection and product the import publishes. The showrooms are not found (D-118).
 * - a brand: its name; its summary as the line; no extra words;
 * - a collection: its name; its brand as the line; its summary, its category, its sub-category and, for tiles, the names
 *   of its decors and the article codes of its tiles and decors as extra words, so that a code or a decor's name leads to
 *   its choice on the collection's page (D-221; afoideli_search_land()). A special piece is not searched for. For natural
 *   materials, the names and codes of its colours, each of which is where a query that names it leads (D-224;
 *   afoideli_search_shades());
 * - a product, but not a tile product, which is part of its collection and is found there (D-211): its name (its code); its brand and its type as the line; its collection's name, its summary, its
 *   category, its sub-categories and the names of the finishes its record documents as extra words. A kitchen's name is its
 *   model's and its line its layout and two finishes (D-230).
 * Each also carries the few values its result card prints (`card`), so that a results page reads no record.
 */

defined( 'ABSPATH' ) || exit;

/** The kinds the search finds, in the order its results are grouped and its entries are kept. Not the showrooms (D-118). */
const AFOIDELI_SEARCH_KINDS = array(
	'brand'      => 'brand',
	'collection' => 'collection',
	'product'    => 'product',
);

/** The address folder of each kind. */
const AFOIDELI_SEARCH_FOLDERS = array(
	'brand'      => 'brands',
	'collection' => 'collections',
	'product'    => 'products',
);

/** The categories whose colours are results of their own (D-224): a mix is known by its printed name and code. */
const AFOIDELI_SEARCH_BY_COLOUR = array( 'natural-materials' );

/** The most colours a query may name at once: more are the collection's own page to show. */
const AFOIDELI_SEARCH_CHOICES = 8;

/** The separator of the parts of a line (lib/content/resolve/common.ts, LIST_SEPARATOR). */
const AFOIDELI_SEARCH_SEPARATOR = ' · ';

/**
 * A record's site path in a language: /<folder>/<slug>, under /en in English.
 *
 * @param string $kind A kind of AFOIDELI_SEARCH_KINDS.
 * @param string $slug The record's slug.
 * @param string $lang "el" or "en".
 */
function afoideli_search_href( string $kind, string $slug, string $lang ): string {
	return ( 'en' === $lang ? '/en' : '' ) . '/' . AFOIDELI_SEARCH_FOLDERS[ $kind ] . '/' . $slug;
}

/**
 * A picture of a record as a card prints it, or null when it has none.
 *
 * @param mixed  $image A record's picture ({ src, width, height, alt }).
 * @param string $lang  "el" or "en".
 * @return array{src: string, width: int, height: int, alt: string}|null
 */
function afoideli_search_image( $image, string $lang ): ?array {
	if ( ! is_array( $image ) || ! is_string( $image['src'] ?? null ) || '' === $image['src'] ) {
		return null;
	}
	return array(
		'src'    => $image['src'],
		'width'  => (int) ( $image['width'] ?? 0 ),
		'height' => (int) ( $image['height'] ?? 0 ),
		'alt'    => afoideli_listing_text( $image['alt'] ?? '', $lang ),
	);
}

/**
 * Whether a product is found through its collection only and is no result of its own: a tile product (D-211).
 *
 * @param array $product A product record.
 * @param mixed $parent  Its collection's category, or null.
 */
function afoideli_search_nested( array $product, $parent ): bool {
	return 'tiles' === ( $product['category'] ?? $parent );
}

/**
 * The labels of a category and of sub-categories, in a language, as they are filed.
 *
 * @param array  $context The builder's context (afoideli_search_context's shape).
 * @param mixed  $category A category id.
 * @param array  $subs     Sub-category ids of that category.
 * @param string $lang     "el" or "en".
 * @return array{category: string, subs: string[]}
 */
function afoideli_search_filed( array $context, $category, array $subs, string $lang ): array {
	$category = is_string( $category ) ? $category : '';
	$labels   = array();
	foreach ( $subs as $sub ) {
		$label = (string) ( $context['categories'][ $category . '/' . $sub ][ $lang ] ?? '' );
		if ( '' !== $label ) {
			$labels[] = $label;
		}
	}
	return array(
		'category' => (string) ( $context['categories'][ $category ][ $lang ] ?? '' ),
		'subs'     => $labels,
	);
}

/**
 * The article codes of a list of size rows, each once, in the record's order.
 *
 * @param array $rows Rows of `formats`.
 * @return string[]
 */
function afoideli_search_codes( array $rows ): array {
	$codes = array();
	foreach ( $rows as $row ) {
		foreach ( is_array( $row['codes'] ?? null ) ? $row['codes'] : array() as $code ) {
			if ( is_string( $code ) && '' !== $code ) {
				$codes[ $code ] = true;
			}
		}
	}
	return array_map( 'strval', array_keys( $codes ) );
}

/**
 * Where a query leads inside a tile collection (D-221): the article whose code it names, else the decor it names, by its
 * whole name or by words that only one decor of the collection holds. "" where it names the collection alone.
 *
 * @param array    $entry A search entry: its name, its line and its card.
 * @param string[] $words afoideli_search_typed_words() of the query.
 * @return string A code, or "".
 */
function afoideli_search_land( array $entry, array $words ): string {
	$pieces = (array) ( $entry['card']['pieces'] ?? array() );
	$fold   = static fn( $text ) => afoideli_search_skeleton( afoideli_search_fold( (string) $text ) );
	$words  = array_map( $fold, $words );
	foreach ( array_merge( (array) ( $entry['card']['codes'] ?? array() ), ...array_values( $pieces ) ) as $code ) {
		if ( in_array( $fold( $code ), $words, true ) ) {
			return (string) $code;
		}
	}
	$split = static fn( $text ) => preg_split( '/\s+/u', $fold( $text ), -1, PREG_SPLIT_NO_EMPTY ) ?: array();
	$known = $split( $entry['name'] . ' ' . $entry['meta'] );
	$best  = '';
	$long  = 0;
	$some  = array();
	$left  = array_filter( $words, static fn( $word ) => ! in_array( $word, $known, true ) );
	foreach ( $pieces as $name => $codes ) {
		$own = $split( $name );
		if ( array() === (array) $codes || array() === $own ) {
			continue;
		}
		if ( count( $own ) > $long && array() === array_diff( $own, $words ) ) {
			$best = (string) $codes[0];
			$long = count( $own );
		}
		if ( array() !== $left && array() === array_filter( $left, static fn( $word ) => array() === array_filter( $own, static fn( $one ) => str_starts_with( $one, $word ) ) ) ) {
			$some[] = (string) $codes[0];
		}
	}
	return '' !== $best ? $best : ( 1 === count( $some ) ? $some[0] : '' );
}

/**
 * The colours of a collection a query names (D-224): by their code or whole name first, else by how these begin. A word that is
 * the collection's or its maker's says nothing of a colour, nor does one no colour has. Empty where the query names the
 * collection alone, or more than AFOIDELI_SEARCH_CHOICES of its colours.
 *
 * @param array    $entry A search entry: its name, its line and its card.
 * @param string[] $words afoideli_search_typed_words() of the query.
 * @return array<int, array> Of the card's `shades`: [ id, name, code, swatch ].
 */
function afoideli_search_shades( array $entry, array $words ): array {
	$shades = (array) ( $entry['card']['shades'] ?? array() );
	if ( array() === $shades || array() === $words ) {
		return array();
	}
	$fold  = static fn( $text ) => (string) preg_replace( '/^[^\p{L}\p{N}]+|[^\p{L}\p{N}]+$/u', '', afoideli_search_skeleton( afoideli_search_fold( (string) $text ) ) );
	$split = static fn( $text ) => array_values( array_filter( array_map( $fold, preg_split( '/\s+/u', (string) $text, -1, PREG_SPLIT_NO_EMPTY ) ?: array() ), 'strlen' ) );
	$known = $split( $entry['name'] . ' ' . $entry['meta'] );
	$own   = array_map( static fn( $shade ) => $split( $shade[1] . ' ' . $shade[2] ), $shades );
	// Each word as typed, or as typed on the keyboard's other layout; those that begin a word of a colour say which.
	$asked = array();
	foreach ( $words as $typed ) {
		$reads = array_filter( array_unique( array( $fold( $typed ), $fold( afoideli_search_other_layout( $typed ) ) ) ), 'strlen' );
		$is    = static fn( $tokens, $whole ) => array() !== array_filter( $tokens, static fn( $one ) => array() !== array_filter( $reads, static fn( $word ) => $whole ? $one === $word : str_starts_with( $one, $word ) ) );
		if ( ! $is( $known, false ) && array() !== array_filter( $own, static fn( $tokens ) => $is( $tokens, false ) ) ) {
			$asked[] = $is;
		}
	}
	$found = array();
	foreach ( array() === $asked ? array() : array( true, false ) as $whole ) {
		$found = array_keys( array_filter( $own, static fn( $tokens ) => array() === array_filter( $asked, static fn( $is ) => ! $is( $tokens, $whole ) ) ) );
		if ( array() !== $found ) {
			break;
		}
	}
	return count( $found ) > AFOIDELI_SEARCH_CHOICES ? array() : array_map( static fn( $i ) => (array) $shades[ $i ], $found );
}

/**
 * A record's entry in a language, or null when the record cannot have one (no name or no slug).
 *
 * @param string $kind    A kind of AFOIDELI_SEARCH_KINDS.
 * @param array  $record  The record.
 * @param string $lang    "el" or "en".
 * @param array  $context brands: uid → [name, slug, status]; collections: uid → [name, sub, category]; categories: id or
 *                        "id/sub" → lang → label; pieces: tile collection uid → lang → its products' names, each with
 *                        its article codes;
 *                        brand_categories: brand
 *                        uid → lang → category labels in the tree's order.
 * @return array{kind: string, uid: string, href: string, name: string, meta: string, hay: string, bones: string, card: array}|null
 */
function afoideli_search_entry( string $kind, array $record, string $lang, array $context ): ?array {
	$uid  = (string) ( $record['id'] ?? '' );
	$slug = (string) ( $record['slug'] ?? '' );
	$name = trim( afoideli_listing_text( $record['name'] ?? '', $lang ) );
	if ( '' === $uid || '' === $slug || '' === $name || ! isset( AFOIDELI_SEARCH_KINDS[ $kind ] ) ) {
		return null;
	}
	$summary = trim( afoideli_listing_text( $record['summary'] ?? '', $lang ) );
	$brand   = afoideli_listing_text( $context['brands'][ (string) ( $record['brand'] ?? '' ) ]['name'] ?? '', $lang );
	$more    = array();
	$card    = array();

	switch ( $kind ) {
		case 'brand':
			$meta  = $summary;
			$extra = '';
			$card  = array(
				'categories' => implode( AFOIDELI_SEARCH_SEPARATOR, (array) ( $context['brand_categories'][ $uid ][ $lang ] ?? array() ) ),
			);
			break;
		case 'collection':
			$filed = afoideli_search_filed( $context, $record['category'] ?? null, is_string( $record['sub'] ?? null ) ? array( $record['sub'] ) : array(), $lang );
			$meta  = $brand;
			$extra = $summary;
			$pieces = array_map( static fn( $codes ) => is_array( $codes ) ? $codes : array(), (array) ( $context['pieces'][ $uid ][ $lang ] ?? array() ) );
			$codes  = 'tiles' === ( $record['category'] ?? '' ) ? afoideli_search_codes( array_merge( ...array_values( array_filter( (array) ( $record['formats'] ?? array() ), 'is_array' ) ) ) ) : array();
			// The codes a maker prints only as references of the collection (D-233): each finds the collection, on that code.
			foreach ( is_array( $record['codes']['codes'] ?? null ) ? $record['codes']['codes'] : array() as $reference ) {
				if ( is_string( $reference['code'] ?? null ) && '' !== $reference['code'] ) {
					$codes[] = $reference['code'];
				}
			}
			// The other categories that list it (D-228) find it too, as one result.
			$places = array_map( static fn( $id ) => (string) ( $context['categories'][ $id ][ $lang ] ?? '' ), array_slice( afoideli_listing_categories( $record ), 1 ) );
			$more   = array_merge( array( $filed['category'] ), $places, $filed['subs'], array_map( 'strval', array_keys( $pieces ) ), $codes, ...array_values( $pieces ) );
			$card   = array(
				'brand'    => $brand,
				'image'    => afoideli_search_image( $record['media']['card'] ?? null, $lang ),
			);
			if ( array() !== ( $record['codes']['codes'] ?? array() ) ) {
				$card['at'] = '#references'; // Where the page lists them.
			}
			if ( array() !== $codes || array() !== $pieces ) {
				$card['codes']  = $codes;
				$card['pieces'] = (object) $pieces;
			}
			foreach ( in_array( $record['category'] ?? '', AFOIDELI_SEARCH_BY_COLOUR, true ) && is_array( $record['colours'] ?? null ) ? $record['colours'] : array() as $colour ) {
				if ( ! is_array( $colour ) || ! is_string( $colour['id'] ?? null ) || 'unavailable' === ( $colour['status'] ?? '' ) ) {
					continue;
				}
				$shade            = array( $colour['id'], afoideli_listing_text( $colour['name'] ?? '', $lang ), afoideli_listing_text( $colour['note'] ?? '', $lang ), is_string( $colour['swatch'] ?? null ) ? $colour['swatch'] : '' );
				$card['shades'][] = $shade;
				array_push( $more, $shade[1], $shade[2] );
			}
			break;
		case 'product':
			$collection = (string) ( $record['collection'] ?? '' );
			if ( afoideli_search_nested( $record, $context['collections'][ $collection ]['category'] ?? null ) ) {
				return null;
			}
			$range      = '' !== $collection ? afoideli_listing_text( $context['collections'][ $collection ]['name'] ?? '', $lang ) : '';
			$subs       = is_array( $record['subs'] ?? null ) ? $record['subs'] : ( is_string( $context['collections'][ $collection ]['sub'] ?? null ) ? array( $context['collections'][ $collection ]['sub'] ) : array() );
			$filed      = afoideli_search_filed( $context, $record['category'] ?? null, $subs, $lang );
			$type       = trim( afoideli_listing_text( $record['type'] ?? '', $lang ) );
			$finishes   = array();
			foreach ( (array) ( $record['finishes'] ?? array() ) as $finish ) {
				if ( is_array( $finish ) && true !== ( $finish['separate'] ?? false ) && 'documented' === ( $finish['status'] ?? '' ) ) {
					$finishes[] = afoideli_listing_text( $finish['name'] ?? '', $lang );
				}
			}
			$facts = array();
			foreach ( (array) ( $record['cardFacts'] ?? array() ) as $fact ) {
				$text = trim( afoideli_listing_text( $fact, $lang ) );
				if ( '' !== $text ) {
					$facts[] = $text;
				}
			}
			$meta  = implode( AFOIDELI_SEARCH_SEPARATOR, array_filter( array( $brand, $type ), 'strlen' ) );
			$extra = trim( $range . ' ' . $summary );
			$more  = array_merge( array( $filed['category'] ), $filed['subs'], $finishes );
			// A kitchen is found and shown by its model, its layout and its two finishes, never by the maker's number (D-230).
			if ( afoideli_kitchen_is( $record, $context['collections'][ $collection ]['category'] ?? null ) ) {
				$name  = afoideli_kitchen_model( $record, $range, $lang );
				$type  = afoideli_kitchen_setting( $record, $lang );
				$meta  = implode( AFOIDELI_SEARCH_SEPARATOR, array_filter( array( $brand, $type ), 'strlen' ) );
				$facts = array();
			}
			$card  = array(
				'brand'      => $brand,
				'collection' => $range,
				'type'       => $type,
				'image'      => afoideli_search_image( $record['media']['card'] ?? null, $lang ),
				'mode'       => (string) ( $record['imageMode'] ?? '' ),
				'facts'      => $facts,
				'finishes'   => count( $finishes ),
			);
			break;
	}

	$text = afoideli_search_haystack( $name, $meta, $extra, $more );
	return array(
		'kind'  => $kind,
		'uid'   => $uid,
		'href'  => afoideli_search_href( $kind, $slug, $lang ),
		'name'  => $name,
		'meta'  => $meta,
		'hay'   => $text['hay'],
		'bones' => $text['bones'],
		'card'  => $card,
		'order' => is_int( $record['order'] ?? null ) ? $record['order'] : PHP_INT_MAX,
	);
}

/**
 * The order of the entries of one kind (lib/content/resolve/context.ts, recommended): the record's `order` first, then
 * the name in the language's collation, then the id.
 *
 * @param array[] $entries Entries of one kind and language.
 * @param string  $lang    "el" or "en".
 * @return array[]
 */
function afoideli_search_sort( array $entries, string $lang ): array {
	$collator = class_exists( 'Collator' ) ? new Collator( 'en' === $lang ? 'en' : 'el' ) : null;
	$compare  = static function ( string $a, string $b ) use ( $collator ): int {
		if ( null !== $collator ) {
			$result = $collator->compare( $a, $b );
			return is_int( $result ) ? $result : strcmp( $a, $b );
		}
		return strcmp( mb_strtolower( $a, 'UTF-8' ), mb_strtolower( $b, 'UTF-8' ) );
	};
	usort(
		$entries,
		static function ( $a, $b ) use ( $compare ) {
			return ( $a['order'] <=> $b['order'] ) ?: ( $compare( $a['name'], $b['name'] ) ?: $compare( $a['uid'], $b['uid'] ) );
		}
	);
	return $entries;
}
