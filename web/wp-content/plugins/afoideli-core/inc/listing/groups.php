<?php
/**
 * The general families the category filters offer in place of every name a maker prints (D-211): a colour («Burgundy»
 * is red, «Emerald» is green), a tap's metal, and a kind of sanitary, furniture or tap piece («Κρεμαστή λεκάνη»). A
 * listing mapping puts a record's value in its family at import; the maker's own words stay on the collection's and the
 * product's pages and in what the search matches.
 *
 * A value that says nothing a family can hold gets none: it is left out of that filter, never guessed.
 *
 * Pure functions, but for the two files of the colours, read once: tests/php/listing-groups.test.php.
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'AFOIDELI_LISTING_TEST' ) ) {
	exit;
}

/** The colour families, in the filter's order: their names and the dot printed beside each. */
const AFOIDELI_LISTING_COLOURS = array(
	'white'  => array( 'el' => 'Λευκό', 'en' => 'White', 'dot' => '#f7f5f0' ),
	'beige'  => array( 'el' => 'Μπεζ', 'en' => 'Beige', 'dot' => '#d8c7ab' ),
	'brown'  => array( 'el' => 'Καφέ', 'en' => 'Brown', 'dot' => '#7a5a41' ),
	'grey'   => array( 'el' => 'Γκρι', 'en' => 'Grey', 'dot' => '#9a9a97' ),
	'black'  => array( 'el' => 'Μαύρο', 'en' => 'Black', 'dot' => '#1f1f1f' ),
	'red'    => array( 'el' => 'Κόκκινο', 'en' => 'Red', 'dot' => '#9e2b2b' ),
	'pink'   => array( 'el' => 'Ροζ', 'en' => 'Pink', 'dot' => '#dba6a0' ),
	'orange' => array( 'el' => 'Τερακότα', 'en' => 'Terracotta', 'dot' => '#bf6a45' ),
	'yellow' => array( 'el' => 'Κίτρινο', 'en' => 'Yellow', 'dot' => '#d9a93a' ),
	'green'  => array( 'el' => 'Πράσινο', 'en' => 'Green', 'dot' => '#4f7a5b' ),
	'blue'   => array( 'el' => 'Μπλε', 'en' => 'Blue', 'dot' => '#3a6287' ),
	'purple' => array( 'el' => 'Μωβ', 'en' => 'Purple', 'dot' => '#7b5a83' ),
	'wood'   => array( 'el' => 'Ξύλο', 'en' => 'Wood', 'dot' => '#a9793f' ),
);

/** The surface families of a tile, in the filter's order; a name belongs to the first whose words it holds. */
const AFOIDELI_LISTING_SURFACES = array(
	'grip'   => array( 'el' => 'Αντιολισθητικό', 'en' => 'Anti-slip', 'words' => 'grip|non-?slip|anti-?slip|\br1[1-3]\b|in&out' ),
	'gloss'  => array( 'el' => 'Γυαλιστερό', 'en' => 'Glossy', 'words' => 'gloss|polished|mirror|lucid' ),
	'relief' => array( 'el' => 'Ανάγλυφο', 'en' => 'Textured', 'words' => 'cannet|groove|pliss|carved|structured|relief' ),
	'satin'  => array( 'el' => 'Σατινέ', 'en' => 'Satin', 'words' => 'satin|silk|soft|honed|lappat' ),
	'matt'   => array( 'el' => 'Ματ', 'en' => 'Matte', 'words' => 'matt|natural' ),
);

/** The size families of a tile, in the filter's order, by its longest side. */
const AFOIDELI_LISTING_SIZES = array(
	'small'  => array( 'el' => 'Μικρά, έως 20 cm', 'en' => 'Small, up to 20 cm' ),
	'medium' => array( 'el' => 'Μεσαία, 20–60 cm', 'en' => 'Medium, 20–60 cm' ),
	'large'  => array( 'el' => 'Μεγάλα, 60–120 cm', 'en' => 'Large, 60–120 cm' ),
	'plank'  => array( 'el' => 'Σανίδες', 'en' => 'Planks' ),
	'slab'   => array( 'el' => 'Μεγάλες πλάκες, πάνω από 120 cm', 'en' => 'Slabs, over 120 cm' ),
);

/** The families of a tap's finish, in the filter's order; a name belongs to the first whose words it holds. */
const AFOIDELI_LISTING_METALS = array(
	'chrome' => array( 'el' => 'Χρώμιο', 'en' => 'Chrome', 'dot' => '#cfd3d6', 'words' => '(?<!black )chrome' ),
	'steel'  => array( 'el' => 'Ανοξείδωτο', 'en' => 'Stainless steel', 'dot' => '#a7a9a8', 'words' => 'stainless' ),
	'nickel' => array( 'el' => 'Νίκελ, πλατίνα', 'en' => 'Nickel, platinum', 'dot' => '#b9b2a6', 'words' => 'nickel|platinum' ),
	'gold'   => array( 'el' => 'Χρυσό, ορείχαλκος', 'en' => 'Gold, brass', 'dot' => '#c6a052', 'words' => 'gold|brass|champagne' ),
	'copper' => array( 'el' => 'Χαλκός', 'en' => 'Copper', 'dot' => '#b0694a', 'words' => 'copper' ),
	'bronze' => array( 'el' => 'Μπρονζέ, καφέ', 'en' => 'Bronze, brown', 'dot' => '#6d5440', 'words' => 'bronze|mokk?a|chocolate' ),
	'black'  => array( 'el' => 'Μαύρο', 'en' => 'Black', 'dot' => '#1f1f1f', 'words' => 'black|gun ?metal' ),
	'white'  => array( 'el' => 'Λευκό', 'en' => 'White', 'dot' => '#f7f5f0', 'words' => 'white' ),
);

/** The general kinds of a piece, by category, in the filter's order. */
const AFOIDELI_LISTING_PIECES = array(
	'sanitary'  => array(
		'wc-wall'       => array( 'el' => 'Κρεμαστές λεκάνες', 'en' => 'Wall-hung WCs' ),
		'wc-floor'      => array( 'el' => 'Επιδαπέδιες λεκάνες', 'en' => 'Floor-standing WCs' ),
		'bidet-wall'    => array( 'el' => 'Κρεμαστά μπιντέ', 'en' => 'Wall-hung bidets' ),
		'bidet-floor'   => array( 'el' => 'Επιδαπέδια μπιντέ', 'en' => 'Floor-standing bidets' ),
		'basin-wall'    => array( 'el' => 'Κρεμαστοί νιπτήρες', 'en' => 'Wall-hung washbasins' ),
		'basin-top'     => array( 'el' => 'Επιτραπέζιοι νιπτήρες', 'en' => 'Countertop washbasins' ),
		'basin-inset'   => array( 'el' => 'Ένθετοι νιπτήρες', 'en' => 'Inset washbasins' ),
		'basin-floor'   => array( 'el' => 'Επιδαπέδιοι νιπτήρες', 'en' => 'Freestanding washbasins' ),
		'basin-cabinet' => array( 'el' => 'Νιπτήρες με έπιπλο', 'en' => 'Washbasins with cabinet' ),
		'bath'          => array( 'el' => 'Μπανιέρες', 'en' => 'Bathtubs' ),
		'seat'          => array( 'el' => 'Καθίσματα και καπάκια', 'en' => 'Seats and covers' ),
		'fitting'       => array( 'el' => 'Αξεσουάρ', 'en' => 'Fittings' ),
	),
	'furniture' => array(
		'set'     => array( 'el' => 'Συνθέσεις μπάνιου', 'en' => 'Bathroom sets' ),
		'cabinet' => array( 'el' => 'Έπιπλα με νιπτήρα', 'en' => 'Cabinets with washbasin' ),
		'top'     => array( 'el' => 'Πάγκοι με νιπτήρα', 'en' => 'Tops with washbasin' ),
	),
	'taps'      => array(
		'basin'       => array( 'el' => 'Νιπτήρα', 'en' => 'Washbasin' ),
		'basin-wall'  => array( 'el' => 'Νιπτήρα, τοίχου', 'en' => 'Washbasin, wall-mounted' ),
		'basin-floor' => array( 'el' => 'Νιπτήρα, δαπέδου', 'en' => 'Washbasin, floor-mounted' ),
		'shower'      => array( 'el' => 'Ντους', 'en' => 'Shower' ),
		'bath'        => array( 'el' => 'Μπανιέρας', 'en' => 'Bathtub' ),
		'bidet'       => array( 'el' => 'Μπιντέ', 'en' => 'Bidet' ),
		'head'        => array( 'el' => 'Κεφαλές και τηλέφωνα ντους', 'en' => 'Shower heads and handshowers' ),
		'part'        => array( 'el' => 'Μίκτες, διανομείς και εξαρτήματα', 'en' => 'Mixers, diverters and parts' ),
		'accessory'   => array( 'el' => 'Αξεσουάρ μπάνιου', 'en' => 'Bathroom accessories' ),
	),
	// The menu, the line under the opener and the address of the mirrors say these, in this order (D-230).
	'mirrors'   => array(
		'wall'       => array( 'el' => 'Τοίχου', 'en' => 'Wall mirrors' ),
		'ceiling'    => array( 'el' => 'Οροφής', 'en' => 'Ceiling mirrors' ),
		'cabinet'    => array( 'el' => 'Με ερμάριο', 'en' => 'Mirror cabinets' ),
		'shelf'      => array( 'el' => 'Με ράφι', 'en' => 'With shelf' ),
		'decorative' => array( 'el' => 'Διακοσμητικοί', 'en' => 'Decorative' ),
	),
);

/** What the mirrors are filtered by beside their kind, maker and collection, in the filters' order (D-230). */
const AFOIDELI_LISTING_MIRRORS = array(
	'shape' => array(
		'round'     => array( 'el' => 'Στρογγυλό', 'en' => 'Round' ),
		'oval'      => array( 'el' => 'Οβάλ', 'en' => 'Oval' ),
		'rectangle' => array( 'el' => 'Ορθογώνιο', 'en' => 'Rectangular' ),
	),
	'mount' => array(
		'wall'    => array( 'el' => 'Τοίχος', 'en' => 'Wall' ),
		'ceiling' => array( 'el' => 'Οροφή', 'en' => 'Ceiling' ),
	),
	'light' => array(
		'led'   => array( 'el' => 'Με LED', 'en' => 'With LED' ),
		'unlit' => array( 'el' => 'Χωρίς φωτισμό', 'en' => 'Without lighting' ),
	),
	'frame' => array(
		'metal'   => array( 'el' => 'Μέταλλο', 'en' => 'Metal' ),
		'glass'   => array( 'el' => 'Γυαλί', 'en' => 'Glass' ),
		'wood'    => array( 'el' => 'Ξύλο', 'en' => 'Wood' ),
		'ceramic' => array( 'el' => 'Κεραμικό', 'en' => 'Ceramic' ),
	),
	// By the nominal width or the diameter; `to` is the widest that belongs, in millimetres. `open` are the words of a group
	// that holds a width between two whole centimetres (50.5 cm), which the plain words would leave out.
	'width' => array(
		'small'  => array( 'el' => 'Έως 50 cm', 'en' => 'Up to 50 cm', 'to' => 500 ),
		'medium' => array( 'el' => '51–70 cm', 'en' => '51–70 cm', 'to' => 700, 'open' => array( 'el' => 'Πάνω από 50 έως 70 cm', 'en' => 'Over 50 to 70 cm' ) ),
		'large'  => array( 'el' => '71–90 cm', 'en' => '71–90 cm', 'to' => 900, 'open' => array( 'el' => 'Πάνω από 70 έως 90 cm', 'en' => 'Over 70 to 90 cm' ) ),
		'wide'   => array( 'el' => 'Πάνω από 90 cm', 'en' => 'Over 90 cm', 'to' => PHP_INT_MAX ),
	),
);

/**
 * A file of this folder, read once.
 *
 * @param string $name Its name.
 */
function afoideli_listing_group_file( string $name ): array {
	static $files = array();
	if ( ! isset( $files[ $name ] ) ) {
		$data           = json_decode( (string) file_get_contents( __DIR__ . '/' . $name ), true );
		$files[ $name ] = is_array( $data ) ? $data : array();
	}
	return $files[ $name ];
}

/**
 * The family of a colour: the one its sample was measured in (scripts/colour-families.mjs), else the one hue its
 * English name states; "" where neither says.
 *
 * @param mixed $swatch The colour's sample as stored, or null.
 * @param mixed $name   Its name as stored: text, or { el, en }.
 */
function afoideli_listing_colour_family( $swatch, $name ): string {
	$text = mb_strtolower( str_replace( '_', ' ', afoideli_listing_text( $name, 'en' ) ), 'UTF-8' );
	$known = is_string( $swatch ) ? ( afoideli_listing_group_file( 'colour-families.json' )[ $swatch ] ?? '' ) : '';
	if ( isset( AFOIDELI_LISTING_COLOURS[ $known ] ) ) {
		return $known;
	}
	if ( preg_match( '/\b(?:rovere|oak|noce|walnut|eucalipto|teak)\b/u', $text ) ) {
		return 'wood';
	}
	$hits = array();
	foreach ( afoideli_listing_group_file( 'colour-words.json' )['words'] ?? array() as $family => $words ) {
		if ( preg_match( '/' . $words . '/u', $text ) ) {
			$hits[] = (string) $family;
		}
	}
	return 1 === count( $hits ) && isset( AFOIDELI_LISTING_COLOURS[ $hits[0] ] ) ? $hits[0] : '';
}

/**
 * A family as a choice of a filter: its id, its words, its dot; null for "".
 *
 * @param array  $families AFOIDELI_LISTING_COLOURS, AFOIDELI_LISTING_METALS or a category of AFOIDELI_LISTING_PIECES.
 * @param string $id       The family.
 * @param string $lang     "el" or "en".
 * @return array{0: string, 1: string, 2: string}|null
 */
function afoideli_listing_group( array $families, string $id, string $lang ): ?array {
	return isset( $families[ $id ] ) ? array( $id, $families[ $id ][ 'en' === $lang ? 'en' : 'el' ], (string) ( $families[ $id ]['dot'] ?? '' ) ) : null;
}

/**
 * The family whose words a name holds; "" where none.
 *
 * @param array $families AFOIDELI_LISTING_SURFACES or AFOIDELI_LISTING_METALS.
 * @param mixed $name     The name as stored.
 */
function afoideli_listing_worded_family( array $families, $name ): string {
	$text = mb_strtolower( afoideli_listing_text( $name, 'en' ), 'UTF-8' );
	foreach ( $families as $id => $family ) {
		if ( preg_match( '/' . $family['words'] . '/u', $text ) ) {
			return $id;
		}
	}
	return '';
}

/**
 * The size family of a format in centimetres («60x120 cm»): a plank is at least 90 cm long and three times as long as
 * wide; the rest go by their longest side. "" for a text that is not two or three measures.
 *
 * @param string $size A size's key, as afoideli_ltiles_size() gives it.
 */
function afoideli_listing_size_family( string $size ): string {
	if ( ! preg_match( '/^([0-9.]+)x([0-9.]+)(?:x[0-9.]+)? cm$/', $size, $match ) ) {
		return '';
	}
	$long  = max( (float) $match[1], (float) $match[2] );
	$short = min( (float) $match[1], (float) $match[2] );
	if ( $long >= 90 && $long >= 3 * $short ) {
		return 'plank';
	}
	return $long <= 20 ? 'small' : ( $long <= 60 ? 'medium' : ( $long <= 120 ? 'large' : 'slab' ) );
}

/**
 * The general kinds of a sanitary or furniture product: from its `kind` and its `mounting`, else from its type line in
 * English. A piece with two mountings is of both kinds.
 *
 * @param array  $record   A product record.
 * @param string $category "sanitary" or "furniture".
 * @return string[]
 */
function afoideli_listing_piece_families( array $record, string $category ): array {
	$type = mb_strtolower( afoideli_listing_text( $record['type'] ?? '', 'en' ), 'UTF-8' );
	if ( 'furniture' === $category ) {
		if ( 'bathroom furniture' === $type ) {
			return array( 'set' );
		}
		return preg_match( '/cabinet/u', $type ) ? array( 'cabinet' ) : ( preg_match( '/basin/u', $type ) ? array( 'top' ) : array() );
	}
	$kind   = is_string( $record['kind'] ?? null ) ? $record['kind'] : '';
	$mounts = array_filter( (array) ( $record['mounting'] ?? array() ), 'is_string' );
	if ( 'wc' === $kind || 'bidet' === $kind ) {
		if ( in_array( 'wall-hung', $mounts, true ) ) {
			return array( $kind . '-wall' );
		}
		return array() !== array_intersect( array( 'floor-standing', 'back-to-wall', 'freestanding' ), $mounts ) ? array( $kind . '-floor' ) : array();
	}
	if ( 'basin' === $kind ) {
		$to  = array(
			'wall-hung'      => 'basin-wall',
			'countertop'     => 'basin-top',
			'semi-recessed'  => 'basin-inset',
			'undercounter'   => 'basin-inset',
			'pedestal'       => 'basin-floor',
			'freestanding'   => 'basin-floor',
			'floor-standing' => 'basin-floor',
		);
		$out = array();
		foreach ( $mounts as $mount ) {
			if ( isset( $to[ $mount ] ) ) {
				$out[ $to[ $mount ] ] = true;
			}
		}
		return array_keys( $out );
	}
	$kinds = array(
		'vanity'  => 'basin-cabinet',
		'seat'    => 'seat',
		'fitting' => 'fitting',
		'bath'    => 'bath',
	);
	if ( isset( $kinds[ $kind ] ) ) {
		return array( $kinds[ $kind ] );
	}
	foreach ( array( 'cabinets? with washbasin' => 'basin-cabinet', '\b(?:seat|cover)\b' => 'seat', '\b(?:module|fitting)\b' => 'fitting' ) as $words => $family ) {
		if ( preg_match( '/' . $words . '/u', $type ) ) {
			return array( $family );
		}
	}
	return array();
}

/**
 * The general kinds of a tap or a tap's accessory: from the uses its record names and its type line in English. Wall
 * and floor are said only where the type line says them.
 *
 * @param array $record A product record.
 * @return string[]
 */
function afoideli_listing_tap_families( array $record ): array {
	$type = mb_strtolower( afoideli_listing_text( $record['type'] ?? '', 'en' ), 'UTF-8' );
	$uses = array_filter( (array) ( $record['use'] ?? array() ), 'is_string' );
	if ( preg_match( '/holder|\bhook\b|handle for|toothbrush/u', $type ) && ! preg_match( '/shower support/u', $type ) ) {
		return array( 'accessory' );
	}
	if ( preg_match( '/shower ?heads?|hand ?shower|slide rail|shower arm|shower support/u', $type ) ) {
		return array( 'head' );
	}
	$out = array();
	if ( in_array( 'basin', $uses, true ) ) {
		$out[] = preg_match( '/\bfloor/u', $type ) ? 'basin-floor' : ( preg_match( '/\bwall|built-in|concealed/u', $type ) ? 'basin-wall' : 'basin' );
	}
	foreach ( array( 'shower', 'bath', 'bidet' ) as $use ) {
		if ( in_array( $use, $uses, true ) ) {
			$out[] = $use;
		}
	}
	return array() !== $out || '' === $type ? $out : array( 'part' );
}

/**
 * The versions of a mirror as its record documents them (D-230): one for each entry of `mirror.versions`, what the entry
 * says over what holds of the whole mirror; one alone where it lists none. A trait nobody states is left out of it.
 *
 * @param array $record A product, or a collection without products.
 * @return array<int, array{shape?: string, mount?: string, light?: string, frame?: string[], size?: array}>
 */
function afoideli_listing_mirror_versions( array $record ): array {
	$mirror = is_array( $record['mirror'] ?? null ) ? $record['mirror'] : array();
	$found  = array();
	foreach ( is_array( $mirror['versions'] ?? null ) && array() !== $mirror['versions'] ? $mirror['versions'] : array( array() ) as $version ) {
		$one = array();
		foreach ( array( 'shape' => 'shape', 'mount' => 'mounting', 'light' => 'lighting', 'frame' => 'frame', 'size' => 'size' ) as $trait => $field ) {
			$value = $version[ $field ] ?? $mirror[ $field ] ?? null;
			if ( null !== $value ) {
				$one[ $trait ] = $value;
			}
		}
		$found[] = $one;
	}
	return $found;
}

/**
 * The one kind a mirror is listed under (D-230), from its evidence: a cabinet, then a shelf of its own, then a decorative
 * piece, else how every version that says so is mounted. "" where that names none or more than one: it stands in All.
 *
 * @param array $record A product, or a collection without products.
 * @return string A key of AFOIDELI_LISTING_PIECES['mirrors'], or "".
 */
function afoideli_listing_mirror_kind( array $record ): string {
	$mirror = is_array( $record['mirror'] ?? null ) ? $record['mirror'] : array();
	if ( isset( $mirror['storage'] ) || ! empty( $mirror['decorative'] ) ) {
		$kind = (string) ( $mirror['storage'] ?? 'decorative' );
	} else {
		$ways = array_values( array_unique( array_column( afoideli_listing_mirror_versions( $record ), 'mount' ) ) );
		$kind = 1 === count( $ways ) ? (string) $ways[0] : '';
	}
	return isset( AFOIDELI_LISTING_PIECES['mirrors'][ $kind ] ) ? $kind : '';
}

/**
 * A documented size in millimetres, or null.
 *
 * @param mixed $size { of, value, unit }.
 */
function afoideli_listing_mirror_mm( $size ): ?float {
	$value = is_array( $size ) ? ( $size['value'] ?? null ) : null;
	return is_int( $value ) || is_float( $value ) ? round( $value * ( 'cm' === ( $size['unit'] ?? '' ) ? 10 : 1 ), 3 ) : null;
}

/**
 * The group of widths a size belongs to.
 *
 * @param float $mm Millimetres.
 */
function afoideli_listing_mirror_band( float $mm ): string {
	foreach ( AFOIDELI_LISTING_MIRRORS['width'] as $band => $words ) {
		if ( $mm <= $words['to'] ) {
			return $band;
		}
	}
	return 'wide';
}
