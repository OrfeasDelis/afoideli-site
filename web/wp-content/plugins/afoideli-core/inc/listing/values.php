<?php
/**
 * Small readers of a record's values that every listing mapping shares. Pure functions: they need no WordPress, so a
 * mapping can be tested on a record's JSON alone (tests/php/).
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'AFOIDELI_LISTING_TEST' ) ) {
	exit;
}

/**
 * A value of a record in one language, as text. Copy is stored as { el, en }; a name or a printed value as plain text.
 * Anything that is not text or a number is "".
 *
 * @param mixed  $value A record's value.
 * @param string $lang  "el" or "en".
 */
function afoideli_listing_text( $value, string $lang ): string {
	if ( is_array( $value ) && array_key_exists( 'el', $value ) && array_key_exists( 'en', $value ) ) {
		$value = null !== ( $value[ $lang ] ?? null ) ? $value[ $lang ] : $value['el'];
	}
	return is_string( $value ) || is_int( $value ) || is_float( $value ) ? (string) $value : '';
}

/**
 * Joins a number and the unit after it with a non-breaking space (docs/rules/content.md: units take one).
 *
 * @param string $text A printed value.
 */
function afoideli_listing_nbsp( string $text ): string {
	return (string) preg_replace( '#(\d) (?=(?:N/mm2|mm3|mm2|mm|cm|m|N)(?![\p{L}\d]))#u', "\$1\u{00A0}", $text );
}

/**
 * A thickness in millimetres as the site prints it: a maker's printed value as stored, a number with the decimal comma
 * in Greek and the point in English.
 *
 * @param mixed  $value A number, or a printed value.
 * @param string $lang  "el" or "en".
 */
function afoideli_listing_mm( $value, string $lang ): string {
	if ( is_string( $value ) ) {
		return afoideli_listing_nbsp( $value );
	}
	if ( ! is_int( $value ) && ! is_float( $value ) ) {
		return '';
	}
	$text = is_int( $value ) ? (string) $value : rtrim( rtrim( sprintf( '%.4F', $value ), '0' ), '.' );
	return ( 'el' === $lang ? str_replace( '.', ',', $text ) : $text ) . "\u{00A0}mm";
}

/**
 * The key of a printed value in a list of choices: lower case, every run of space (the non-breaking one too) one space.
 * Two values with one key are one choice: «Gloss, Matt» and «GLOSS, MATT», «60x120 cm» with either space.
 *
 * @param string $text A printed value.
 */
function afoideli_listing_value_key( string $text ): string {
	$text = str_replace( "\u{00A0}", ' ', $text );
	return trim( (string) preg_replace( '/\s+/u', ' ', mb_strtolower( $text, 'UTF-8' ) ) );
}

/**
 * The search key of a text, for a name typed with or without accents, capitals, spaces or punctuation: lower case,
 * accents dropped, the final sigma as any other, nothing but letters and digits. The original wording stays in the
 * card; this key is only compared.
 *
 * @param string $text A text.
 */
function afoideli_listing_plain_key( string $text ): string {
	$text = mb_strtolower( $text, 'UTF-8' );
	if ( class_exists( 'Normalizer' ) ) {
		$normal = Normalizer::normalize( $text, Normalizer::FORM_D );
		$text   = is_string( $normal ) ? $normal : $text;
	}
	$text = str_replace( 'ς', 'σ', $text );
	return (string) preg_replace( '/[^\p{L}\p{N}]+/u', '', $text );
}

/**
 * Compares two texts in a language's collation, numbers by value.
 *
 * @param string $a    A text.
 * @param string $b    Another.
 * @param string $lang "el" or "en".
 */
function afoideli_listing_compare( string $a, string $b, string $lang ): int {
	static $collators = array();
	if ( ! array_key_exists( $lang, $collators ) ) {
		$collators[ $lang ] = class_exists( 'Collator' ) ? new Collator( 'en' === $lang ? 'en' : 'el' ) : null;
		if ( null !== $collators[ $lang ] ) {
			$collators[ $lang ]->setAttribute( Collator::NUMERIC_COLLATION, Collator::ON );
		}
	}
	return null !== $collators[ $lang ] ? (int) $collators[ $lang ]->compare( $a, $b ) : strnatcasecmp( $a, $b );
}

/**
 * The key facts of a record by their English label in lower case, each with its value as stored (the first of a label).
 *
 * @param array $record A record.
 * @return array<string, mixed>
 */
function afoideli_listing_facts( array $record ): array {
	$facts = array();
	foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$label = afoideli_listing_value_key( afoideli_listing_text( $row['label'] ?? '', 'en' ) );
		if ( '' !== $label && ! array_key_exists( $label, $facts ) && null !== ( $row['value'] ?? null ) ) {
			$facts[ $label ] = $row['value'];
		}
	}
	return $facts;
}

/**
 * A record's card picture as a card keeps it: the store's path, its size, its alternative text in a language and its
 * position. The address is made when the card is printed, from the path. An empty path when the record has none.
 *
 * @param array  $record A record.
 * @param string $lang   "el" or "en".
 * @return array{src: string, width: int, height: int, alt: string, position: string}
 */
function afoideli_listing_picture( array $record, string $lang ): array {
	$card = is_array( $record['media']['card'] ?? null ) ? $record['media']['card'] : array();
	return array(
		'src'      => is_string( $card['src'] ?? null ) ? $card['src'] : '',
		'width'    => (int) ( $card['width'] ?? 0 ),
		'height'   => (int) ( $card['height'] ?? 0 ),
		'alt'      => afoideli_listing_text( $card['alt'] ?? '', $lang ),
		'position' => is_string( $card['position'] ?? null ) && preg_match( '/^[a-z0-9.%\s-]+$/', $card['position'] ) ? $card['position'] : '',
	);
}

/**
 * The collection view shows the range in use. Use an approved, localised room photograph
 * where available. Product cards always use their own pictures, even in the same list.
 */
function afoideli_listing_room_picture( array $record, string $lang ): array {
	$hero = $record['media']['hero'] ?? null;
	if ( is_array( $hero ) && 'cleared' === ( $hero['rights'] ?? '' )
		&& is_string( $hero['src'] ?? null ) && '' !== trim( $hero['src'] )
		&& '' !== trim( afoideli_listing_text( $hero['alt'] ?? '', $lang ) )
		&& (int) ( $hero['width'] ?? 0 ) > 0 && (int) ( $hero['height'] ?? 0 ) > 0 ) {
		$record['media']['card'] = $hero;
	}
	return afoideli_listing_picture( $record, $lang );
}

/**
 * The stable id of a choice of a filter group: the same on every page, in every build and for every visitor, so that a
 * selection survives a new import and a saved address. 48 bits of a hash of the family, the language, the group and
 * the value's key.
 *
 * @param string $family The family.
 * @param string $lang   "el" or "en".
 * @param string $facet  The group.
 * @param string $key    The value's key.
 */
function afoideli_listing_choice_id( string $family, string $lang, string $facet, string $key ): int {
	return (int) hexdec( substr( md5( $family . "\0" . $lang . "\0" . $facet . "\0" . $key ), 0, 12 ) ) ?: 1;
}

/**
 * One item in turn from each group, group after group, until none is left: the order that shows every group early.
 *
 * @param array<int|string, array> $groups Lists of ids.
 * @return array The ids, in order.
 */
function afoideli_listing_round_robin( array $groups ): array {
	$list = array();
	for ( $round = 0, $left = true; $left; ++$round ) {
		$left = false;
		foreach ( $groups as $ids ) {
			if ( isset( $ids[ $round ] ) ) {
				$list[] = $ids[ $round ];
				$left   = true;
			}
		}
	}
	return $list;
}

/**
 * The categories a collection is listed in: its own, then those it is listed in too (`alsoIn`, D-228). Its page, its
 * address and its products are the same in each.
 *
 * @param array $record A collection record.
 * @return string[]
 */
function afoideli_listing_categories( array $record ): array {
	$list = array_merge( array( $record['category'] ?? '' ), is_array( $record['alsoIn'] ?? null ) ? $record['alsoIn'] : array() );
	return array_values( array_unique( array_filter( $list, static fn( $id ) => is_string( $id ) && '' !== $id ) ) );
}

/**
 * The size of a module as a choice (D-228): its three printed centimetres, whatever sign stands between them and however
 * the maker repeats them in inches. «6x20x10 cm / 2”x8”x4”» is 6 × 20 × 10 cm. Null where the text prints no three.
 *
 * @param string $text A printed size.
 * @param string $lang "el" or "en".
 * @return array{0: string, 1: string}|null The key, the same in both languages, and the words.
 */
function afoideli_listing_module( string $text, string $lang ): ?array {
	$one  = '([0-9]+(?:[.,][0-9]+)?)';
	$join = '[\s\x{00A0}]*[xXχ×·][\s\x{00A0}]*';
	if ( ! preg_match( '/^[\s\x{00A0}]*' . $one . $join . $one . $join . $one . '[\s\x{00A0}]*(?:cm|εκ)(?![\p{L}])/u', $text, $match ) ) {
		return null;
	}
	$sides = array_map( static fn( $side ) => (string) (float) str_replace( ',', '.', $side ), array_slice( $match, 1, 3 ) );
	$words = implode( ' × ', $sides ) . ' cm';
	return array( implode( 'x', $sides ), str_replace( ' ', "\u{00A0}", 'el' === $lang ? str_replace( '.', ',', $words ) : $words ) );
}
