<?php
/**
 * The listing mapping of the kitchen collection page (docs/locks/kitchen-collection.md,
 * docs/design/pages/KITCHEN_COLLECTION.md): what the import prepares so that a kitchen collection's page reads its
 * compositions as a bounded slice of the listing tables and never their records (D-103, D-196).
 *
 * Each kitchen collection is a page of this family, `sub` being the collection's id; its compositions (the collection's
 * products) are the page's cards, in the order of their layout (island, linear, corner, U-shaped, then any other) and
 * then of their names. A card holds what the page prints of the composition: its name, its layout, its photograph, the
 * doors and the worktop its maker's legend names (its key facts «Door material» and «Worktop», as printed), the rest of
 * its legend for the disclosure, and the collection's colours its `doors` name, which tie it to the page's door
 * close-ups (D-197). The layout is read from the maker's caption, the product's `type` («Composition with island»,
 * «Linear composition», «Corner composition», «U-shaped composition»), never from a picture.
 *
 * The page filters its cards in the browser among those its first HTML holds (at most one batch); the mapping offers
 * no filter group of its own.
 *
 * Pure functions on a record's JSON: tests/php/kitchen-collection.test.php runs them without WordPress. No record is
 * named here.
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'AFOIDELI_LISTING_TEST' ) ) {
	exit;
}

/** The category this family's collections belong to: an id of content/taxonomy/categories.json. */
const AFOIDELI_LKIT_CATEGORY = 'kitchens';

/** The layouts, in the order the page shows them. */
const AFOIDELI_LKIT_LAYOUTS = array( 'island', 'linear', 'corner', 'u' );

/** The key facts the card shows at once, by their English label: the doors and the worktop. */
const AFOIDELI_LKIT_DOORS = 'door material';
const AFOIDELI_LKIT_TOP   = 'worktop';

/**
 * A composition's layout, read from the maker's caption as the record's English `type` prints it; "" for none of the
 * four.
 *
 * @param array $record A product record.
 * @return string
 */
function afoideli_lkit_layout( array $record ): string {
	$type = strtolower( afoideli_listing_text( $record['type'] ?? '', 'en' ) );
	if ( preg_match( '/\bisland\b/', $type ) ) {
		return 'island';
	}
	if ( preg_match( '/\bu-shaped\b/', $type ) ) {
		return 'u';
	}
	if ( preg_match( '/\bcorner\b/', $type ) ) {
		return 'corner';
	}
	if ( preg_match( '/\blinear\b/', $type ) ) {
		return 'linear';
	}
	return '';
}

/**
 * The legend of a composition as the card prints it: the doors and the worktop (each its key fact's value, as
 * printed), and every other key fact and feature as a row of the disclosure, a feature split at its first colon
 * («Οβάλ πάγκος πρωινού: πάχος 4 cm…»). A fact with no value is left out.
 *
 * @param array  $record A product record.
 * @param string $lang   "el" or "en".
 * @return array{doors: string, top: string, rows: array<int, array{0: string, 1: string}>}
 */
function afoideli_lkit_legend( array $record, string $lang ): array {
	$out = array(
		'doors' => '',
		'top'   => '',
		'rows'  => array(),
	);
	foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $fact ) {
		if ( ! is_array( $fact ) ) {
			continue;
		}
		$label = trim( afoideli_listing_text( $fact['label'] ?? '', $lang ) );
		$value = trim( afoideli_listing_text( $fact['value'] ?? '', $lang ) );
		if ( '' === $value ) {
			continue;
		}
		$key = strtolower( trim( afoideli_listing_text( $fact['label'] ?? '', 'en' ) ) );
		if ( AFOIDELI_LKIT_DOORS === $key && '' === $out['doors'] ) {
			$out['doors'] = $value;
		} elseif ( AFOIDELI_LKIT_TOP === $key && '' === $out['top'] ) {
			$out['top'] = $value;
		} elseif ( '' !== $label ) {
			$out['rows'][] = array( $label, $value );
		}
	}
	foreach ( is_array( $record['features'] ?? null ) ? $record['features'] : array() as $feature ) {
		$text = trim( afoideli_listing_text( $feature, $lang ) );
		if ( '' === $text ) {
			continue;
		}
		$cut = strpos( $text, ':' );
		if ( false !== $cut && $cut > 0 && $cut < strlen( $text ) - 1 ) {
			$head = trim( substr( $text, 0, $cut ) );
			// The maker prints some headings in capitals («OVAL BREAKFAST BENCH»): the card writes them as a sentence.
			if ( mb_strtoupper( $head, 'UTF-8' ) === $head ) {
				$head = mb_strtoupper( mb_substr( $head, 0, 1, 'UTF-8' ), 'UTF-8' ) . mb_strtolower( mb_substr( $head, 1, null, 'UTF-8' ), 'UTF-8' );
			}
			$out['rows'][] = array( $head, trim( substr( $text, $cut + 1 ) ) );
		} else {
			$out['rows'][] = array( '', $text );
		}
	}
	return $out;
}

/**
 * What every projection needs of the whole catalogue, read once: the kitchen collections and the languages each is
 * published in.
 *
 * @param object $source The builder's source: records(), published(), langs().
 * @param string $family The family.
 * @return array
 */
function afoideli_lkit_prepare( $source, string $family ): array {
	$context = array(
		'family'      => $family,
		'collections' => array(),
	);
	foreach ( $source->records( 'collection' ) as $uid => $record ) {
		if ( AFOIDELI_LKIT_CATEGORY !== ( $record['category'] ?? null ) || ! is_string( $record['slug'] ?? null ) || '' === $record['slug'] ) {
			continue;
		}
		$on = array();
		foreach ( $source->langs() as $lang ) {
			if ( $source->published( 'collection', (string) $uid, $lang ) ) {
				$on[ $lang ] = true;
			}
		}
		$context['collections'][ (string) $uid ] = array( 'on' => $on );
	}
	return $context;
}

/**
 * A composition as a card of its collection's page, or null when the record is not one.
 *
 * @param string $kind    "product".
 * @param array  $record  The record.
 * @param string $lang    "el" or "en".
 * @param array  $context afoideli_lkit_prepare().
 * @return array|null
 */
function afoideli_lkit_project( string $kind, array $record, string $lang, array $context ): ?array {
	if ( 'product' !== $kind || ! is_string( $record['slug'] ?? null ) || '' === $record['slug'] || ! is_string( $record['id'] ?? null ) ) {
		return null;
	}
	$set = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
	if ( '' === $set || empty( $context['collections'][ $set ]['on'][ $lang ] ) ) {
		return null;
	}
	$layout = afoideli_lkit_layout( $record );
	$legend = afoideli_lkit_legend( $record, $lang );
	$name   = (string) ( $record['name'] ?? '' );
	$doors  = array();
	foreach ( is_array( $record['doors'] ?? null ) ? $record['doors'] : array() as $door ) {
		if ( is_string( $door ) && '' !== $door ) {
			$doors[] = $door;
		}
	}
	return array(
		'card'   => array(
			'id'      => $record['id'],
			'slug'    => $record['slug'],
			'name'    => $name,
			'layout'  => $layout,
			'type'    => trim( afoideli_listing_text( $record['type'] ?? '', $lang ) ),
			'picture' => afoideli_listing_picture( $record, $lang ),
			'doors'   => $legend['doors'],
			'top'     => $legend['top'],
			'rows'    => $legend['rows'],
			'colours' => array_values( array_unique( $doors ) ),
		),
		'set'    => $set,
		'subs'   => array( $set ),
		'search' => array(),
		'rows'   => array(),
		'sort'   => array(
			'layout' => $layout,
			'name'   => $name,
		),
	);
}

/**
 * The order of a page's compositions: by layout (AFOIDELI_LKIT_LAYOUTS, any other last), then by name as numbers read
 * («Poetica 4» before «Poetica 4.1» before «Poetica 5»), then by id.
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
			static function ( $a, $b ) use ( $sorts ) {
				$la = array_search( (string) ( $sorts[ $a ]['layout'] ?? '' ), AFOIDELI_LKIT_LAYOUTS, true );
				$lb = array_search( (string) ( $sorts[ $b ]['layout'] ?? '' ), AFOIDELI_LKIT_LAYOUTS, true );
				$la = false === $la ? count( AFOIDELI_LKIT_LAYOUTS ) : $la;
				$lb = false === $lb ? count( AFOIDELI_LKIT_LAYOUTS ) : $lb;
				return ( $la <=> $lb ) ?: strnatcasecmp( (string) ( $sorts[ $a ]['name'] ?? '' ), (string) ( $sorts[ $b ]['name'] ?? '' ) ) ?: strcmp( $a, $b );
			}
		);
		$order[ $kind ] = $ids;
	}
	return $order;
}

return array(
	'family'    => 'kitchen-collection',
	'category'  => AFOIDELI_LKIT_CATEGORY,
	'version'   => 1,
	'page_type' => 'collection',
	'kinds'     => array( 'product' => 'product' ),
	'facets'    => array(),
	// The record fields the mapping reads: `npm run locks:check` holds them against the schemas and the family's lock.
	'reads'     => array(
		'collection' => array( 'slug', 'category' ),
		'product'    => array( 'id', 'slug', 'name', 'collection', 'type', 'media.card', 'keyFacts[].label', 'keyFacts[].value', 'features[]', 'doors[]' ),
	),
	'prepare'   => 'afoideli_lkit_prepare',
	'project'   => 'afoideli_lkit_project',
	'rank'      => 'afoideli_lkit_rank',
);
