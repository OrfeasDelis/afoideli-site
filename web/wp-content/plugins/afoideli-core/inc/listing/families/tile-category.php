<?php
/**
 * The listing mapping of the tiles category (docs/locks/tile-category.md, docs/design/pages/TILE_CATEGORY.md): what a
 * tile collection's record gives its card, its search keys, its look and its filters (D-093 to D-099, D-103). The page
 * lists collections only: a tile product is part of its collection and is shown on that page, and its name and codes
 * find the collection (D-211). The filters offer general families of colour, surface and size, not each maker's words.
 *
 * The filters keep what a record documents together: a row is one surface with one size and the colours of the codes of
 * that row. Within a group any chosen value will do; across groups one row must hold them all, so a colour that exists
 * only in another size is never offered with this one. The maker is on every row of its card.
 *
 * From version 5 (D-221) a card also holds its bands, the maker's own swatches the page shows as «Υφές», and the family
 * has a second kind, `room`: one light entry for each collection whose opener is a cleared, wide photograph. The rooms of
 * a page are its deck, the photographs its opener draws from. They are kept in order in the listing tables like any other
 * cards, so a page reads a bounded window of them and a new build replaces them with the rest. A room is no card of the
 * list: it has no row, no search key and no place in a count of collections.
 *
 * Pure functions on a record's JSON: tests/php/tile-category.test.php runs them without WordPress.
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'AFOIDELI_LISTING_TEST' ) ) {
	exit;
}

/** The category this family lists: an id of content/taxonomy/categories.json. */
const AFOIDELI_LTILES_CATEGORY = 'tiles';

/**
 * The longest text taken as the name of a surface or as a size on a card: a key fact longer than this is a sentence
 * about the finish or a tolerance paragraph, not a choice (the specification, "The filters").
 */
const AFOIDELI_LTILES_SHORT = 40;

/** The most swatches a card holds as bands (D-221). */
const AFOIDELI_LTILES_BANDS = 10;

/** The narrowest photograph the page opens on, in pixels: it is shown across the whole window (D-221). */
const AFOIDELI_LTILES_ROOM = 1200;

/**
 * In Greek, plain Matt and Matte are one choice, and plain Gloss and Glossy another: each group is named by the
 * records' own Greek for its first word. English keeps the makers' spellings apart.
 */
const AFOIDELI_LTILES_GREEK_GROUPS = array(
	'matt'  => array( 'matt', 'matte' ),
	'gloss' => array( 'gloss', 'glossy' ),
);

/**
 * The search key of a tile name: as afoideli_listing_plain_key(), with the multiplication sign and the Greek chi of a
 * size typed on a Greek keyboard read as "x" («60χ120», «60×120», «60x120»).
 *
 * @param string $text A text.
 */
function afoideli_ltiles_key( string $text ): string {
	$text = mb_strtolower( $text, 'UTF-8' );
	if ( class_exists( 'Normalizer' ) ) {
		$normal = Normalizer::normalize( $text, Normalizer::FORM_D );
		$text   = is_string( $normal ) ? $normal : $text;
	}
	$text = str_replace( array( '×', 'χ', 'ς' ), array( 'x', 'x', 'σ' ), $text );
	return (string) preg_replace( '/[^\p{L}\p{N}]+/u', '', $text );
}

/**
 * A surface as a choice: its key and its words in a language; null where the value is empty or a sentence. English
 * keeps the maker's spelling, case variants being one choice. Greek takes the record's own Greek, else the Greek the
 * records give the same English, else the maker's words; plain Matt and Matte are one choice there, Gloss and Glossy
 * another.
 *
 * @param mixed  $value A surface as stored: text, or { el, en }.
 * @param string $lang  "el" or "en".
 * @param array  $greek English key → Greek, from afoideli_ltiles_prepare().
 * @return array{0: string, 1: string}|null
 */
function afoideli_ltiles_surface( $value, string $lang, array $greek ): ?array {
	$en = trim( afoideli_listing_text( $value, 'en' ) );
	if ( '' === $en || mb_strlen( $en, 'UTF-8' ) > AFOIDELI_LTILES_SHORT ) {
		return null;
	}
	$key = afoideli_listing_value_key( $en );
	if ( 'el' !== $lang ) {
		return array( $key, $en );
	}
	$own = is_array( $value ) ? trim( afoideli_listing_text( $value, 'el' ) ) : '';
	foreach ( AFOIDELI_LTILES_GREEK_GROUPS as $group => $members ) {
		if ( in_array( $key, $members, true ) ) {
			return array( $group, $greek[ $group ] ?? ( '' !== $own ? $own : $en ) );
		}
	}
	return array( $key, '' !== $own ? $own : ( $greek[ $key ] ?? $en ) );
}

/**
 * The size filter indexes a single nominal format in centimetres. A maker may omit cm, repeat the format in inches,
 * prefix it with a name or append a finish. Only the filter uses this common size. The card line, articles and detail
 * tables keep the maker's words, and a surface still comes from the same row's documented surface or finish.
 * Keep axis order, all dimensions and exact decimals. Leave other units, tolerances and ambiguous text as supplied.
 *
 * @param mixed  $value A size as stored: text, or { el, en }.
 * @param string $lang  "el" or "en".
 * @return array{0: string, 1: string}|null
 */
function afoideli_ltiles_size( $value, string $lang ): ?array {
	$text = trim( afoideli_listing_nbsp( afoideli_listing_text( $value, $lang ) ) );
	$key  = afoideli_listing_value_key( $text );
	if ( '' === $key ) {
		return null;
	}

	// Match the entire format. In particular, never extract just the first pair from a list of sizes.
	$axis    = '[0-9]+(?:[.,][0-9]+)?';
	$join    = ' *[xχ×·] *';
	$cm      = $axis . '(?: *cm)?';
	$inch    = $axis . '(?: [0-9]+/[0-9]+|[¼½¾])? *["”″]';
	$inches  = $inch . '(?:' . $join . $inch . '){1,2}';
	$second  = '(?: *(?:[-–—/] */? *' . $inches . '|\( *' . $inches . ' *\)))?';
	$name    = '(?:\p{L}[\p{L}0-9 -]*: *)?';
	$finish  = '(?: (?:grip|honed|spakko|konfort|heritage|vintage|block)){0,2}';
	$pattern = '~^' . $name . '(' . $cm . '(?:' . $join . $cm . '){1,2})' . $second . $finish . '$~u';
	if ( ! preg_match( $pattern, $key, $match ) ) {
		// Descriptive sizes have localized wording, but one underlying format.
		if ( is_array( $value ) && ! empty( $value['en'] ) ) {
			$key = afoideli_listing_value_key( afoideli_listing_text( $value, 'en' ) );
		}
		return array( $key, $text );
	}

	preg_match_all( '~' . $axis . '~', $match[1], $parts );
	$axes = array();
	foreach ( $parts[0] as $part ) {
		$number = str_replace( ',', '.', $part );
		$axes[] = false === strpos( $number, '.' ) ? $number : rtrim( rtrim( $number, '0' ), '.' );
	}
	$size  = implode( 'x', $axes );
	$label = 'el' === $lang ? str_replace( '.', ',', $size ) : $size;
	return array( $size . ' cm', $label . "\u{00A0}cm" );
}

/**
 * A colour as a choice: its key and its name in a language; null when empty.
 *
 * @param mixed  $value A name as stored: text, or { el, en }.
 * @param string $lang  "el" or "en".
 * @return array{0: string, 1: string}|null
 */
function afoideli_ltiles_colour( $value, string $lang ): ?array {
	$text = trim( afoideli_listing_text( $value, $lang ) );
	return '' === $text ? null : array( afoideli_listing_value_key( $text ), $text );
}

/**
 * Adds a group of evidence: one surface, one size, the colours that belong to them.
 *
 * @param array      $groups  The groups so far, by surface and size.
 * @param array|null $surface A surface, or null where the record does not say.
 * @param array|null $size    A size, or null.
 * @param array      $colours Colours.
 */
function afoideli_ltiles_add( array &$groups, ?array $surface, ?array $size, array $colours ): void {
	$key = ( null === $surface ? '' : $surface[0] ) . "\0" . ( null === $size ? '' : $size[0] );
	if ( ! isset( $groups[ $key ] ) ) {
		$groups[ $key ] = array(
			'surface' => $surface,
			'size'    => $size,
			'colours' => array(),
		);
	}
	foreach ( $colours as $colour ) {
		$groups[ $key ]['colours'][ $colour[0] ] = $colour;
	}
}

/**
 * The key of an article code for an exact match (D-185): the whole reference, trimmed, in lower case; punctuation and
 * leading zeroes kept. Two codes with one key are one reference.
 *
 * @param string $code A printed code, or what a visitor typed.
 */
function afoideli_ltiles_code_key( string $code ): string {
	return mb_strtolower( trim( str_replace( "\u{00A0}", ' ', $code ) ), 'UTF-8' );
}

/**
 * A code as a line of a card's search keys: its characters apart («{7|8|1}»), so that a name typed (letters and digits
 * only, afoideli_ltiles_key()) never meets two characters of a code together, and between a mark of its start and one
 * of its end, so that only the whole code, written the same way, matches it: «{7|8|1}» is not part of «{7|8|1|5}».
 *
 * @param string $key afoideli_ltiles_code_key().
 */
function afoideli_ltiles_code_token( string $key ): string {
	return '' === $key ? '' : '{' . implode( '|', mb_str_split( $key, 1, 'UTF-8' ) ) . '}';
}

/**
 * A size as the filter offers it: its family (D-211); null where it is not a format in centimetres.
 *
 * @param array|null $size afoideli_ltiles_size().
 * @param string     $lang "el" or "en".
 * @return array{0: string, 1: string, 2: string}|null
 */
function afoideli_ltiles_size_choice( ?array $size, string $lang ): ?array {
	return null === $size ? null : afoideli_listing_group( AFOIDELI_LISTING_SIZES, afoideli_listing_size_family( $size[0] ), $lang );
}

/**
 * The evidence of a collection, every colour, surface and size in its general family (D-211): one group for each surface and size its format tables document, with the base colours
 * of the codes of that row (`colours[].base`, else `name`); the colours no row names, together, with no surface and no
 * size; each surface with no row, alone; and, where the record has no row at all, each size its key facts list, alone.
 *
 * @param array  $record A collection record.
 * @param string $lang   "el" or "en".
 * @param array  $greek  English key → Greek.
 * @return array{rows: array<int, array>, codes: array<string, array>}
 */
function afoideli_ltiles_collection_rows( array $record, string $lang, array $greek ): array {
	$bases  = array();
	$shades = array();
	foreach ( is_array( $record['colours'] ?? null ) ? $record['colours'] : array() as $colour ) {
		if ( ! is_array( $colour ) || ! is_string( $colour['id'] ?? null ) ) {
			continue;
		}
		$base = afoideli_ltiles_colour( null !== ( $colour['base'] ?? null ) ? $colour['base'] : ( $colour['name'] ?? '' ), $lang );
		if ( null === $base ) {
			continue;
		}
		$bases[ $colour['id'] ] = $base;
		// The filter offers the colour's family (D-211); the maker's name stays with the article's code.
		$shade = afoideli_listing_group( AFOIDELI_LISTING_COLOURS, afoideli_listing_colour_family( $colour['swatch'] ?? null, null !== ( $colour['base'] ?? null ) ? $colour['base'] : ( $colour['name'] ?? '' ) ), $lang );
		if ( null !== $shade ) {
			$shades[ $colour['id'] ] = array( $shade[0], $shade[1] );
		}
	}
	$names = array();
	foreach ( is_array( $record['surfaces'] ?? null ) ? $record['surfaces'] : array() as $surface ) {
		if ( is_array( $surface ) && is_string( $surface['id'] ?? null ) ) {
			$names[ $surface['id'] ] = $surface['name'] ?? '';
		}
	}

	$family = static function ( $surface_id ) use ( $names, $lang ) {
		return isset( $names[ $surface_id ] ) ? afoideli_listing_group( AFOIDELI_LISTING_SURFACES, afoideli_listing_worded_family( AFOIDELI_LISTING_SURFACES, $names[ $surface_id ] ), $lang ) : null;
	};

	$groups    = array();
	$linked    = array();
	$with_rows = array();
	$codes     = array();
	foreach ( is_array( $record['formats'] ?? null ) ? $record['formats'] : array() as $surface_id => $rows ) {
		$surface = '_' === (string) $surface_id || ! isset( $names[ $surface_id ] ) ? null : afoideli_ltiles_surface( $names[ $surface_id ], $lang, $greek );
		foreach ( is_array( $rows ) ? $rows : array() as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$with_rows[ (string) $surface_id ] = true;
			$size                              = afoideli_ltiles_size( $row['format'] ?? '', $lang );
			$colours                           = array();
			foreach ( is_array( $row['codes'] ?? null ) ? $row['codes'] : array() as $colour_id => $code ) {
				if ( isset( $bases[ $colour_id ] ) ) {
					$linked[ (string) $colour_id ] = true;
					if ( isset( $shades[ $colour_id ] ) ) {
						$colours[] = $shades[ $colour_id ];
					}
				}
				// The row an exact code names (D-185): its colour and surface as the collection page's address writes
				// them, and their words as the page's choices print them.
				$key = is_string( $code ) ? afoideli_ltiles_code_key( $code ) : '';
				if ( '' !== $key && ! isset( $codes[ $key ] ) ) {
					$codes[ $key ] = array( (string) $colour_id, '_' === (string) $surface_id ? '' : (string) $surface_id, $bases[ $colour_id ][1] ?? '', null === $surface ? '' : $surface[1], null === $size ? '' : $size[1], trim( $code ) );
				}
			}
			afoideli_ltiles_add( $groups, $family( $surface_id ), afoideli_ltiles_size_choice( $size, $lang ), $colours );
		}
	}
	$loose = array();
	foreach ( $shades as $colour_id => $shade ) {
		if ( ! isset( $linked[ (string) $colour_id ] ) ) {
			$loose[] = $shade;
		}
	}
	if ( array() !== $loose ) {
		afoideli_ltiles_add( $groups, null, null, $loose );
	}
	foreach ( array_keys( $names ) as $surface_id ) {
		if ( ! isset( $with_rows[ (string) $surface_id ] ) ) {
			$surface = $family( $surface_id );
			if ( null !== $surface ) {
				afoideli_ltiles_add( $groups, $surface, null, array() );
			}
		}
	}
	if ( array() === $with_rows ) {
		foreach ( afoideli_listing_facts( $record ) as $label => $value ) {
			if ( preg_match( '/\bsizes?\b/', $label ) ) {
				foreach ( preg_split( '/,\s+|\s+·\s+/u', afoideli_listing_text( $value, $lang ) ) as $part ) {
					$size = afoideli_ltiles_size_choice( afoideli_ltiles_size( $part, $lang ), $lang );
					if ( null !== $size ) {
						afoideli_ltiles_add( $groups, null, $size, array() );
					}
				}
				break;
			}
		}
	}

	return array(
		'rows'  => array_values( $groups ),
		'codes' => $codes,
	);
}

/**
 * The category a product belongs to: its own, else its collection's.
 *
 * @param array $record  A product record.
 * @param array $context afoideli_ltiles_prepare().
 */
function afoideli_ltiles_product_category( array $record, array $context ): string {
	$category = $record['category'] ?? null;
	if ( is_string( $category ) && '' !== $category ) {
		return $category;
	}
	$set = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
	return (string) ( $context['collections'][ $set ]['category'] ?? '' );
}

/**
 * What every projection needs of the whole catalogue, read once: each maker's name; the tile collections; what each
 * collection's card is also found by, the names and exact article codes of its own products, which have no card here
 * (D-211); and the Greek the records give an English surface, from every surface the Greek pages' tile products print
 * in both languages (a finish's `group`, the key facts «Surface» and «Finish»), the most frequent winning.
 *
 * @param object $source The builder's source: records(), published(), langs().
 * @param string $family The family.
 * @return array
 */
function afoideli_ltiles_prepare( $source, string $family ): array {
	$context = array(
		'family'      => $family,
		'brands'      => array(),
		'collections' => array(),
		'pieces'      => array(),
		'greek'       => array(),
	);
	foreach ( $source->records( 'brand' ) as $uid => $record ) {
		$context['brands'][ $uid ] = is_string( $record['name'] ?? null ) && '' !== $record['name'] ? $record['name'] : $uid;
	}
	foreach ( $source->records( 'collection' ) as $uid => $record ) {
		$context['collections'][ $uid ] = array( 'category' => is_string( $record['category'] ?? null ) ? $record['category'] : '' );
	}
	$counts = array();
	foreach ( $source->records( 'product' ) as $uid => $record ) {
		if ( AFOIDELI_LTILES_CATEGORY !== afoideli_ltiles_product_category( $record, $context ) || ! is_string( $record['slug'] ?? null ) || '' === $record['slug'] ) {
			continue;
		}
		$set  = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
		$find = array( afoideli_ltiles_key( (string) ( $record['name'] ?? '' ) ) => true );
		foreach ( is_array( $record['formats'] ?? null ) ? $record['formats'] : array() as $row ) {
			foreach ( is_array( $row['codes'] ?? null ) ? $row['codes'] : array() as $code ) {
				$token = is_string( $code ) ? afoideli_ltiles_code_token( afoideli_ltiles_code_key( $code ) ) : '';
				if ( '' !== $token ) {
					$find[ $token ] = true;
				}
			}
		}
		foreach ( $source->langs() as $lang ) {
			if ( $source->published( 'product', $uid, $lang ) ) {
				$context['pieces'][ $lang ][ $set ] = ( $context['pieces'][ $lang ][ $set ] ?? array() ) + $find;
			}
		}
		if ( ! $source->published( 'product', $uid, 'el' ) ) {
			continue;
		}
		$facts  = afoideli_listing_facts( $record );
		$values = array( $facts['surface'] ?? null, $facts['finish'] ?? null );
		foreach ( is_array( $record['finishes'] ?? null ) ? $record['finishes'] : array() as $finish ) {
			if ( is_array( $finish ) ) {
				$values[] = $finish['group'] ?? null;
			}
		}
		foreach ( $values as $value ) {
			if ( ! is_array( $value ) || ! is_string( $value['en'] ?? null ) || ! is_string( $value['el'] ?? null ) ) {
				continue;
			}
			$en = afoideli_listing_value_key( $value['en'] );
			$el = trim( $value['el'] );
			if ( '' !== $en && '' !== $el ) {
				$counts[ $en ][ $el ] = ( $counts[ $en ][ $el ] ?? 0 ) + 1;
			}
		}
	}
	foreach ( $counts as $en => $list ) {
		arsort( $list );
		$context['greek'][ $en ] = (string) array_key_first( $list );
	}
	return $context;
}

/**
 * The rows of the listing tables from a card's groups of evidence: the maker on every row (its id as its sample) and a
 * colour's family with its dot. A card that documents nothing has one row with its maker alone: it shows until a
 * colour, a surface or a size is chosen.
 *
 * @param array $groups Groups of evidence.
 * @param array $maker  [ id, name ].
 * @return array<int, array<string, array>>
 */
function afoideli_ltiles_rows( array $groups, array $maker ): array {
	// The maker's sample is its id, the address of its profile (/brands/<id>/): the page's directory of makers reads it
	// from the choices (D-185).
	$maker = array( $maker[0], $maker[1], $maker[0] );
	$rows  = array();
	foreach ( $groups as $group ) {
		$row = array( 'maker' => array( $maker ) );
		if ( null !== $group['surface'] ) {
			$row['surface'] = array( $group['surface'] );
		}
		if ( null !== $group['size'] ) {
			$row['size'] = array( $group['size'] );
		}
		foreach ( $group['colours'] as $colour ) {
			$row['colour'][] = array( $colour[0], $colour[1], AFOIDELI_LISTING_COLOURS[ $colour[0] ]['dot'] );
		}
		$rows[] = $row;
	}
	return array() !== $rows ? $rows : array( array( 'maker' => array( $maker ) ) );
}

/**
 * Some of a list, evenly spread over it and in its order: the whole list where it is short enough.
 *
 * @param array $list A list.
 * @param int   $most How many to keep, at least 2.
 * @return array
 */
function afoideli_ltiles_spread( array $list, int $most ): array {
	$list = array_values( $list );
	$last = count( $list ) - 1;
	if ( $last < $most ) {
		return $list;
	}
	$kept = array();
	for ( $at = 0; $at < $most; ++$at ) {
		$kept[] = $list[ (int) round( $at * $last / ( $most - 1 ) ) ];
	}
	return $kept;
}

/**
 * A collection's colours as bands (D-221): one for each base colour that has the maker's own swatch and is not
 * unavailable, in the record's order, at most AFOIDELI_LTILES_BANDS spread over the range. A colour without a swatch has
 * no band: none is painted for it.
 *
 * @param array  $record A collection record.
 * @param string $lang   "el" or "en".
 * @return array<int, array{id: string, name: string, src: string}>
 */
function afoideli_ltiles_bands( array $record, string $lang ): array {
	$bands = array();
	foreach ( is_array( $record['colours'] ?? null ) ? $record['colours'] : array() as $colour ) {
		if ( ! is_array( $colour ) || ! is_string( $colour['id'] ?? null ) || ! is_string( $colour['swatch'] ?? null ) || '' === $colour['swatch'] || 'unavailable' === ( $colour['status'] ?? '' ) ) {
			continue;
		}
		$name = afoideli_ltiles_colour( $colour['base'] ?? $colour['name'] ?? '', $lang );
		if ( null !== $name && ! isset( $bands[ $name[0] ] ) ) {
			$bands[ $name[0] ] = array(
				'id'   => $colour['id'],
				'name' => $name[1],
				'src'  => $colour['swatch'],
			);
		}
	}
	return afoideli_ltiles_spread( $bands, AFOIDELI_LTILES_BANDS );
}

/**
 * The photograph a collection may open the page with (D-221), or null: its hero, with cleared rights, words in the
 * language, wider than it is high and wide enough for the whole window.
 *
 * @param array  $record A collection record.
 * @param string $lang   "el" or "en".
 * @return array{src: string, width: int, height: int, alt: string, position: string}|null
 */
function afoideli_ltiles_room( array $record, string $lang ): ?array {
	$hero = $record['media']['hero'] ?? null;
	if ( ! is_array( $hero ) || 'cleared' !== ( $hero['rights'] ?? '' ) || isset( $hero['view'] ) ) {
		return null;
	}
	$room = afoideli_listing_picture( array( 'media' => array( 'card' => $hero ) ), $lang );
	return '' !== $room['src'] && '' !== trim( $room['alt'] ) && $room['width'] >= AFOIDELI_LTILES_ROOM && $room['width'] > $room['height'] ? $room : null;
}

/**
 * A record as a card of the tiles category in a language, or null when it is not one of its cards.
 *
 * @param string $kind    "collection", or "room" for its entry in the deck.
 * @param array  $record  The record.
 * @param string $lang    "el" or "en".
 * @param array  $context afoideli_ltiles_prepare().
 * @return array|null [ card, set, subs, search, rows, sort ].
 */
function afoideli_ltiles_project( string $kind, array $record, string $lang, array $context ): ?array {
	if ( ! in_array( $kind, array( 'collection', 'room' ), true ) || AFOIDELI_LTILES_CATEGORY !== ( $record['category'] ?? null ) || ! is_string( $record['slug'] ?? null ) || '' === $record['slug'] || ! is_string( $record['id'] ?? null ) ) {
		return null;
	}
	$uid      = $record['id'];
	$brand_id = (string) ( $record['brand'] ?? '' );
	$brand    = array(
		'id'   => $brand_id,
		'name' => (string) ( $context['brands'][ $brand_id ] ?? $brand_id ),
	);
	$name     = (string) ( $record['name'] ?? '' );
	$sub      = is_string( $record['sub'] ?? null ) ? $record['sub'] : '';
	if ( 'room' === $kind ) {
		$room = afoideli_ltiles_room( $record, $lang );
		return null === $room ? null : array(
			'card'   => array(
				'id'      => $uid,
				'name'    => $name,
				'brand'   => $brand['name'],
				'slug'    => $record['slug'],
				'picture' => $room,
			),
			'set'    => $uid,
			'subs'   => '' !== $sub ? array( $sub ) : array(),
			'search' => array(),
			'rows'   => array(),
			'sort'   => array( 'brand' => $brand_id ),
		);
	}
	$picture  = afoideli_listing_picture( $record, $lang );
	$evidence = afoideli_ltiles_collection_rows( $record, $lang, 'el' === $lang ? $context['greek'] : array() );
	$order    = $record['order'] ?? null;
	$find     = array_fill_keys( array_map( 'afoideli_ltiles_code_token', array_map( 'strval', array_keys( $evidence['codes'] ) ) ), true ) + ( $context['pieces'][ $lang ][ $uid ] ?? array() );
	return array(
		'card'   => array(
			'id'      => $uid,
			'name'    => $name,
			'brand'   => $brand,
			'slug'    => $record['slug'],
			'picture' => $picture,
			'bands'   => afoideli_ltiles_bands( $record, $lang ),
			'codes'   => $evidence['codes'],
		),
		'set'    => $uid,
		'subs'   => '' !== $sub ? array( $sub ) : array(),
		'search' => array_merge( array( afoideli_ltiles_key( $brand['name'] . ' ' . $name ) ), array_values( array_filter( array_map( 'strval', array_keys( $find ) ), 'strlen' ) ) ),
		'rows'   => afoideli_ltiles_rows( $evidence['rows'], array( $brand['id'], $brand['name'] ) ),
		'sort'   => array(
			'brand'    => $brand,
			'name'     => $name,
			'order'    => is_int( $order ) || is_float( $order ) ? $order : null,
			'pictured' => '' !== $picture['src'],
		),
	);
}

/**
 * A list with the records that have a card picture first, each part in the order given.
 *
 * @param string[] $ids   Ids, in order.
 * @param array    $sorts What each record's order needs, by id.
 * @return string[]
 */
function afoideli_ltiles_pictured_first( array $ids, array $sorts ): array {
	$with    = array();
	$without = array();
	foreach ( $ids as $id ) {
		if ( ! empty( $sorts[ $id ]['pictured'] ) ) {
			$with[] = $id;
		} else {
			$without[] = $id;
		}
	}
	return array_merge( $with, $without );
}

/**
 * The order of a page's deck: each maker's rooms spread evenly over the whole, so that any stretch of it holds the makers
 * in the proportion the page does. By ids alone, so that the two languages have one order.
 *
 * @param array $rooms uid → [ brand ].
 * @return string[]
 */
function afoideli_ltiles_deck( array $rooms ): array {
	$makers = array();
	foreach ( $rooms as $id => $sort ) {
		$makers[ $sort['brand'] ][] = (string) $id;
	}
	$places = array();
	foreach ( $makers as $ids ) {
		sort( $ids, SORT_STRING );
		foreach ( $ids as $at => $id ) {
			$places[ $id ] = ( $at + 0.5 ) / count( $ids );
		}
	}
	$list = array_map( 'strval', array_keys( $places ) );
	usort( $list, static fn( $a, $b ) => $places[ $a ] <=> $places[ $b ] ?: strcmp( $a, $b ) );
	return $list;
}

/**
 * The order of a page's collections: those with `order` first, by it; then one of each maker in turn, the makers by
 * name and each maker's collections by name, so that the first rows mix every maker; a collection without a picture
 * goes last.
 *
 * @param array  $members kind → uid → what its order needs.
 * @param string $lang    "el" or "en".
 * @return array{collection: string[], room: string[]}
 */
function afoideli_ltiles_rank( array $members, string $lang ): array {
	$collections = $members['collection'] ?? array();
	$ordered     = array();
	$makers      = array();
	foreach ( $collections as $id => $sort ) {
		if ( null !== $sort['order'] ) {
			$ordered[ $id ] = $sort['order'];
			continue;
		}
		$makers[ $sort['brand']['name'] . "\0" . $sort['brand']['id'] ][] = (string) $id;
	}
	asort( $ordered );
	uksort(
		$makers,
		static function ( $a, $b ) use ( $lang ) {
			return afoideli_listing_compare( (string) $a, (string) $b, $lang );
		}
	);
	foreach ( $makers as $key => $ids ) {
		usort(
			$ids,
			static function ( $a, $b ) use ( $collections, $lang ) {
				return afoideli_listing_compare( $collections[ $a ]['name'], $collections[ $b ]['name'], $lang ) ?: strcmp( $a, $b );
			}
		);
		$makers[ $key ] = $ids;
	}
	$list = array_merge( array_map( 'strval', array_keys( $ordered ) ), afoideli_listing_round_robin( $makers ) );
	return array(
		'collection' => afoideli_ltiles_pictured_first( $list, $collections ),
		'room'       => afoideli_ltiles_deck( $members['room'] ?? array() ),
	);
}

return array(
	'family'    => 'tile-category',
	'category'  => AFOIDELI_LTILES_CATEGORY,
	'version'   => 5,
	'page_type' => 'category',
	'kinds'     => array(
		'collection' => 'collection',
		'room'       => 'collection',
	),
	// A room has no filter values of its own: with a selection it stands while its collection does.
	'through'   => array( 'room' => 'collection' ),
	// The groups of the filter sheet, in their order, each of general families (D-211: groups.php). A group is offered
	// where a page has at least two of its values.
	'facets'    => array(
		'maker'   => array(
			'id'    => 1,
			'order' => 'text',
			'label' => array(
				'el' => 'Εργοστάσιο',
				'en' => 'Brand',
			),
		),
		'colour'  => array(
			'id'     => 2,
			'order'  => 'given',
			'values' => array_keys( AFOIDELI_LISTING_COLOURS ),
			'label'  => array(
				'el' => 'Χρώμα',
				'en' => 'Colour',
			),
		),
		'surface' => array(
			'id'     => 3,
			'order'  => 'given',
			'values' => array( 'matt', 'gloss', 'satin', 'relief', 'grip' ),
			'label'  => array(
				'el' => 'Επιφάνεια',
				'en' => 'Surface',
			),
		),
		'size'    => array(
			'id'     => 4,
			'order'  => 'given',
			'values' => array_keys( AFOIDELI_LISTING_SIZES ),
			'label'  => array(
				'el' => 'Μέγεθος',
				'en' => 'Size',
			),
		),
	),
	// The record fields the mapping reads: `npm run locks:check` holds them against the schemas and the family's lock.
	'reads'     => array(
		'brand'      => array( 'name' ),
		'collection' => array( 'id', 'slug', 'name', 'brand', 'category', 'sub', 'order', 'media.card', 'media.hero', 'colours[].id', 'colours[].base', 'colours[].name', 'colours[].swatch', 'colours[].status', 'surfaces[].id', 'surfaces[].name', 'formats', 'keyFacts[].label', 'keyFacts[].value' ),
		'product'    => array( 'id', 'slug', 'name', 'category', 'collection', 'finishes[].group', 'formats[].codes', 'keyFacts[].label', 'keyFacts[].value' ),
	),
	'prepare'   => 'afoideli_ltiles_prepare',
	'project'   => 'afoideli_ltiles_project',
	'rank'      => 'afoideli_ltiles_rank',
	'term'      => 'afoideli_ltiles_key',
);
