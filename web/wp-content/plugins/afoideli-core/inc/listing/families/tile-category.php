<?php
/**
 * The listing mapping of the tiles category (docs/locks/tile-category.md, docs/design/pages/TILE_CATEGORY.md): what a
 * tile collection's and a tile product's record gives its card, its search keys, its look and its filters. The rules
 * are the ones the page was approved with (D-093 to D-099); they moved here from the theme unchanged, so that the
 * import prepares them once and the page reads a bounded slice (D-103).
 *
 * The filters keep what a record documents together: a row is one surface with one size and the colours of the codes of
 * that row. Within a group any chosen value will do; across groups one row must hold them all, so a colour that exists
 * only in another size is never offered with this one. The maker is on every row of its card.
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

/**
 * In Greek, plain Matt and Matte are one choice, and plain Gloss and Glossy another: each group is named by the
 * records' own Greek for its first word. English keeps the makers' spellings apart.
 */
const AFOIDELI_LTILES_GREEK_GROUPS = array(
	'matt'  => array( 'matt', 'matte' ),
	'gloss' => array( 'gloss', 'glossy' ),
);

/** The key facts that state a product's size where it has no format table, the first found winning. */
const AFOIDELI_LTILES_SIZE_FACTS = array( 'nominal size', 'size', 'sizes', 'dimensions', 'real size' );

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
 * The evidence of a collection: one group for each surface and size its format tables document, with the base colours
 * of the codes of that row (`colours[].base`, else `name`); the colours no row names, together, with no surface and no
 * size; each surface with no row, alone; and, where the record has no row at all, each size its key facts list, alone.
 *
 * @param array  $record A collection record.
 * @param string $lang   "el" or "en".
 * @param array  $greek  English key → Greek.
 * @return array{rows: array<int, array>, bases: int, swatches: array<string, string>, sizes: int}
 */
function afoideli_ltiles_collection_rows( array $record, string $lang, array $greek ): array {
	$bases    = array();
	$swatches = array();
	foreach ( is_array( $record['colours'] ?? null ) ? $record['colours'] : array() as $colour ) {
		if ( ! is_array( $colour ) || ! is_string( $colour['id'] ?? null ) ) {
			continue;
		}
		$base = afoideli_ltiles_colour( null !== ( $colour['base'] ?? null ) ? $colour['base'] : ( $colour['name'] ?? '' ), $lang );
		if ( null === $base ) {
			continue;
		}
		$bases[ $colour['id'] ] = $base;
		// The first documented swatch of a base is its sample.
		if ( ! isset( $swatches[ $base[0] ] ) && is_string( $colour['swatch'] ?? null ) && '' !== $colour['swatch'] && 'unavailable' !== ( $colour['status'] ?? '' ) ) {
			$swatches[ $base[0] ] = $colour['swatch'];
		}
	}
	$names = array();
	foreach ( is_array( $record['surfaces'] ?? null ) ? $record['surfaces'] : array() as $surface ) {
		if ( is_array( $surface ) && is_string( $surface['id'] ?? null ) ) {
			$names[ $surface['id'] ] = $surface['name'] ?? '';
		}
	}

	$groups    = array();
	$linked    = array();
	$sizes     = array();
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
			if ( null !== $size ) {
				$sizes[ $size[0] ] = true;
			}
			$colours = array();
			foreach ( is_array( $row['codes'] ?? null ) ? $row['codes'] : array() as $colour_id => $code ) {
				if ( isset( $bases[ $colour_id ] ) ) {
					$colours[]                     = $bases[ $colour_id ];
					$linked[ (string) $colour_id ] = true;
				}
				// The row an exact code names (D-185): its colour and surface as the collection page's address writes
				// them, and their words as the page's choices print them.
				$key = is_string( $code ) ? afoideli_ltiles_code_key( $code ) : '';
				if ( '' !== $key && ! isset( $codes[ $key ] ) ) {
					$codes[ $key ] = array( (string) $colour_id, '_' === (string) $surface_id ? '' : (string) $surface_id, $bases[ $colour_id ][1] ?? '', null === $surface ? '' : $surface[1], null === $size ? '' : $size[1], trim( $code ) );
				}
			}
			afoideli_ltiles_add( $groups, $surface, $size, $colours );
		}
	}
	$loose = array();
	foreach ( $bases as $colour_id => $base ) {
		if ( ! isset( $linked[ (string) $colour_id ] ) ) {
			$loose[] = $base;
		}
	}
	if ( array() !== $loose ) {
		afoideli_ltiles_add( $groups, null, null, $loose );
	}
	foreach ( $names as $surface_id => $name ) {
		if ( ! isset( $with_rows[ (string) $surface_id ] ) ) {
			$surface = afoideli_ltiles_surface( $name, $lang, $greek );
			if ( null !== $surface ) {
				afoideli_ltiles_add( $groups, $surface, null, array() );
			}
		}
	}
	if ( array() === $with_rows ) {
		foreach ( afoideli_listing_facts( $record ) as $label => $value ) {
			if ( preg_match( '/\bsizes?\b/', $label ) ) {
				foreach ( preg_split( '/,\s+|\s+·\s+/u', afoideli_listing_text( $value, $lang ) ) as $part ) {
					$size = afoideli_ltiles_size( $part, $lang );
					if ( null !== $size ) {
						afoideli_ltiles_add( $groups, null, $size, array() );
					}
				}
				break;
			}
		}
	}

	$distinct = array();
	foreach ( $bases as $base ) {
		$distinct[ $base[0] ] = true;
	}
	return array(
		'rows'     => array_values( $groups ),
		'codes'    => $codes,
		'bases'    => count( $distinct ),
		'swatches' => $swatches,
		'sizes'    => count( $sizes ),
	);
}

/**
 * The finishes of a product that are finishes (an article sold separately is not), by id.
 *
 * @param array $record A product record.
 * @return array<string, array>
 */
function afoideli_ltiles_finishes( array $record ): array {
	$list = array();
	foreach ( is_array( $record['finishes'] ?? null ) ? $record['finishes'] : array() as $finish ) {
		if ( is_array( $finish ) && is_string( $finish['id'] ?? null ) && '' !== $finish['id'] && true !== ( $finish['separate'] ?? null ) ) {
			$list[ $finish['id'] ] = $finish;
		}
	}
	return $list;
}

/**
 * The sizes a product states where it has no format table: its first key fact of AFOIDELI_LTILES_SIZE_FACTS, «Sizes»
 * split into each size.
 *
 * @param array  $facts afoideli_listing_facts() of the product.
 * @param string $lang  "el" or "en".
 * @return array<int, array{0: string, 1: string}>
 */
function afoideli_ltiles_size_facts( array $facts, string $lang ): array {
	foreach ( AFOIDELI_LTILES_SIZE_FACTS as $label ) {
		if ( ! array_key_exists( $label, $facts ) ) {
			continue;
		}
		$parts = 'sizes' === $label ? preg_split( '/\s+·\s+/u', afoideli_listing_text( $facts[ $label ], $lang ) ) : array( $facts[ $label ] );
		$sizes = array();
		foreach ( $parts as $part ) {
			$size = afoideli_ltiles_size( $part, $lang );
			if ( null !== $size ) {
				$sizes[ $size[0] ] = $size;
			}
		}
		if ( array() !== $sizes ) {
			return array_values( $sizes );
		}
	}
	return array();
}

/**
 * The surface a product's key facts state: «Surface», else «Finish».
 *
 * @param array  $facts afoideli_listing_facts() of the product.
 * @param string $lang  "el" or "en".
 * @param array  $greek English key → Greek.
 * @return array{0: string, 1: string}|null
 */
function afoideli_ltiles_fact_surface( array $facts, string $lang, array $greek ): ?array {
	if ( array_key_exists( 'surface', $facts ) ) {
		return afoideli_ltiles_surface( $facts['surface'], $lang, $greek );
	}
	return array_key_exists( 'finish', $facts ) ? afoideli_ltiles_surface( $facts['finish'], $lang, $greek ) : null;
}

/**
 * The evidence of a product: for each row of its format table, its size and, by the row's codes, its finishes, grouped
 * by surface (the finish's `group`, else the product's key fact «Surface» or «Finish»). A row that names no finish
 * keeps its size and the product's surface. Where there is no table, the product's own size fact holds every finish. A
 * finish no row names stands with its surface and no size.
 *
 * @param array  $record A product record.
 * @param string $lang   "el" or "en".
 * @param array  $greek  English key → Greek.
 * @return array<int, array>
 */
function afoideli_ltiles_product_rows( array $record, string $lang, array $greek ): array {
	$facts    = afoideli_listing_facts( $record );
	$fallback = afoideli_ltiles_fact_surface( $facts, $lang, $greek );
	$finishes = afoideli_ltiles_finishes( $record );
	$surface  = static function ( $finish ) use ( $fallback, $lang, $greek ) {
		return null !== ( $finish['group'] ?? null ) ? afoideli_ltiles_surface( $finish['group'], $lang, $greek ) : $fallback;
	};

	$groups = array();
	$linked = array();
	$rows   = is_array( $record['formats'] ?? null ) ? array_values( array_filter( $record['formats'], 'is_array' ) ) : array();
	foreach ( $rows as $row ) {
		$size  = afoideli_ltiles_size( $row['format'] ?? '', $lang );
		$named = false;
		foreach ( array_keys( is_array( $row['codes'] ?? null ) ? $row['codes'] : array() ) as $finish_id ) {
			if ( ! isset( $finishes[ $finish_id ] ) ) {
				continue;
			}
			$named                         = true;
			$linked[ (string) $finish_id ] = true;
			$colour                        = afoideli_ltiles_colour( $finishes[ $finish_id ]['name'] ?? '', $lang );
			afoideli_ltiles_add( $groups, $surface( $finishes[ $finish_id ] ), $size, null === $colour ? array() : array( $colour ) );
		}
		if ( ! $named ) {
			afoideli_ltiles_add( $groups, $fallback, $size, array() );
		}
	}
	if ( array() === $rows ) {
		$sizes = afoideli_ltiles_size_facts( $facts, $lang );
		foreach ( array() !== $sizes ? $sizes : array( null ) as $size ) {
			if ( array() === $finishes ) {
				if ( null !== $fallback || null !== $size ) {
					afoideli_ltiles_add( $groups, $fallback, $size, array() );
				}
				continue;
			}
			foreach ( $finishes as $finish ) {
				$colour = afoideli_ltiles_colour( $finish['name'] ?? '', $lang );
				afoideli_ltiles_add( $groups, $surface( $finish ), $size, null === $colour ? array() : array( $colour ) );
			}
		}
	} else {
		foreach ( $finishes as $finish_id => $finish ) {
			if ( ! isset( $linked[ (string) $finish_id ] ) ) {
				$colour = afoideli_ltiles_colour( $finish['name'] ?? '', $lang );
				afoideli_ltiles_add( $groups, $surface( $finish ), null, null === $colour ? array() : array( $colour ) );
			}
		}
	}
	return array_values( $groups );
}

/**
 * A product card's line: its type, its sizes and its thicknesses («Διακοσμητικό · 37x46 · 9 mm»). The sizes and
 * thicknesses of the rows that hold a code of a finish (every row where none does), each once, in the record's order;
 * where there is no row, the key facts' size and thickness when they are short.
 *
 * @param array  $record A product record.
 * @param string $lang   "el" or "en".
 */
function afoideli_ltiles_type_line( array $record, string $lang ): string {
	$parts    = array( trim( afoideli_listing_text( $record['type'] ?? '', $lang ) ) );
	$finishes = afoideli_ltiles_finishes( $record );
	$rows     = is_array( $record['formats'] ?? null ) ? array_values( array_filter( $record['formats'], 'is_array' ) ) : array();
	$coded    = array_values(
		array_filter(
			$rows,
			static function ( $row ) use ( $finishes ) {
				return array() !== array_intersect_key( is_array( $row['codes'] ?? null ) ? $row['codes'] : array(), $finishes );
			}
		)
	);
	$rows     = array() !== $coded ? $coded : $rows;
	$sizes    = array();
	$thick    = array();
	foreach ( $rows as $row ) {
		$size = trim( afoideli_listing_nbsp( afoideli_listing_text( $row['format'] ?? '', $lang ) ) );
		if ( '' !== $size && ! in_array( $size, $sizes, true ) ) {
			$sizes[] = $size;
		}
		$mm = afoideli_listing_mm( $row['thickness'] ?? null, $lang );
		if ( '' !== $mm && ! in_array( $mm, $thick, true ) ) {
			$thick[] = $mm;
		}
	}
	if ( array() === $rows ) {
		$facts = afoideli_listing_facts( $record );
		foreach ( array( 'nominal size', 'size', 'sizes' ) as $label ) {
			if ( array_key_exists( $label, $facts ) ) {
				$size = trim( afoideli_listing_nbsp( afoideli_listing_text( $facts[ $label ], $lang ) ) );
				if ( '' !== $size && mb_strlen( $size, 'UTF-8' ) <= AFOIDELI_LTILES_SHORT ) {
					$sizes[] = $size;
				}
				break;
			}
		}
		if ( array_key_exists( 'thickness', $facts ) ) {
			$mm = trim( afoideli_listing_nbsp( afoideli_listing_text( $facts['thickness'], $lang ) ) );
			if ( '' !== $mm && mb_strlen( $mm, 'UTF-8' ) <= AFOIDELI_LTILES_SHORT ) {
				$thick[] = $mm;
			}
		}
	}
	if ( array() !== $sizes ) {
		$parts[] = implode( ' / ', $sizes );
	}
	if ( array() !== $thick ) {
		$parts[] = implode( ' / ', $thick );
	}
	return implode( ' · ', array_filter( $parts, 'strlen' ) );
}

/**
 * The finishes of a product that have photographs of their own, each row of the format table that holds the finish
 * once: its colour, its photograph (0 where it has none), its code, its surface and its size, the last two and the
 * colour as the stable ids of the page's choices (0 where unknown), and the finish's id. Empty where no finish has a photograph: the card
 * then keeps its own picture whatever is chosen. The card keeps this small list; a chosen colour's photograph, its
 * alternative text and the article's address are worked out when the card is printed, never in the visitor's browser.
 *
 * @param array  $record A product record.
 * @param string $lang   "el" or "en".
 * @param array  $greek  English key → Greek.
 * @param string $family The family, for the choices' ids.
 * @return array<int, array{0: int, 1: string|int, 2: string, 3: int, 4: int, 5: string}>
 */
function afoideli_ltiles_photos( array $record, string $lang, array $greek, string $family ): array {
	$gallery  = is_array( $record['gallery'] ?? null ) ? $record['gallery'] : array();
	$finishes = afoideli_ltiles_finishes( $record );
	$source   = static function ( $finish ) use ( $gallery ) {
		$image = $finish['image'] ?? null;
		return is_int( $image ) && is_string( $gallery[ $image ]['src'] ?? null ) && '' !== $gallery[ $image ]['src'] ? $gallery[ $image ]['src'] : 0;
	};
	$any = false;
	foreach ( $finishes as $finish ) {
		if ( 0 !== $source( $finish ) ) {
			$any = true;
			break;
		}
	}
	if ( ! $any ) {
		return array();
	}
	$fallback = afoideli_ltiles_fact_surface( afoideli_listing_facts( $record ), $lang, $greek );
	$rows     = is_array( $record['formats'] ?? null ) ? array_values( array_filter( $record['formats'], 'is_array' ) ) : array();
	$id       = static function ( $facet, $choice ) use ( $family, $lang ) {
		return null === $choice ? 0 : afoideli_listing_choice_id( $family, $lang, $facet, $choice[0] );
	};
	$list     = array();
	foreach ( $finishes as $finish_id => $finish ) {
		$colour = afoideli_ltiles_colour( $finish['name'] ?? '', $lang );
		if ( null === $colour ) {
			continue;
		}
		$surface = null !== ( $finish['group'] ?? null ) ? afoideli_ltiles_surface( $finish['group'], $lang, $greek ) : $fallback;
		$found   = false;
		foreach ( $rows as $row ) {
			$code = $row['codes'][ $finish_id ] ?? null;
			if ( is_string( $code ) && '' !== $code ) {
				$list[] = array( $id( 'colour', $colour ), $source( $finish ), $code, $id( 'surface', $surface ), $id( 'size', afoideli_ltiles_size( $row['format'] ?? '', $lang ) ), (string) $finish_id );
				$found  = true;
			}
		}
		if ( ! $found ) {
			$list[] = array( $id( 'colour', $colour ), $source( $finish ), '', $id( 'surface', $surface ), 0, (string) $finish_id );
		}
	}
	return $list;
}

/**
 * The articles of a product by their exact code (D-185): for each code its finish, the finish's words, surface, size and
 * thickness as the page's choices and card print them, and the finish's own photograph where it has one. Separate
 * articles are not the product's finishes and are left out (D-125).
 *
 * @param array  $record A product record.
 * @param string $lang   "el" or "en".
 * @param array  $greek  English key → Greek.
 * @return array<string, array{0: string, 1: string, 2: string, 3: string, 4: string, 5: string, 6: string}>
 */
function afoideli_ltiles_product_codes( array $record, string $lang, array $greek ): array {
	$gallery  = is_array( $record['gallery'] ?? null ) ? $record['gallery'] : array();
	$finishes = afoideli_ltiles_finishes( $record );
	$fallback = afoideli_ltiles_fact_surface( afoideli_listing_facts( $record ), $lang, $greek );
	$codes    = array();
	foreach ( is_array( $record['formats'] ?? null ) ? $record['formats'] : array() as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$size = trim( afoideli_listing_nbsp( afoideli_listing_text( $row['format'] ?? '', $lang ) ) );
		$mm   = afoideli_listing_mm( $row['thickness'] ?? null, $lang );
		foreach ( is_array( $row['codes'] ?? null ) ? $row['codes'] : array() as $finish_id => $code ) {
			$key = is_string( $code ) ? afoideli_ltiles_code_key( $code ) : '';
			if ( '' === $key || isset( $codes[ $key ] ) || ! isset( $finishes[ $finish_id ] ) ) {
				continue;
			}
			$finish  = $finishes[ $finish_id ];
			$colour  = afoideli_ltiles_colour( $finish['name'] ?? '', $lang );
			$surface = null !== ( $finish['group'] ?? null ) ? afoideli_ltiles_surface( $finish['group'], $lang, $greek ) : $fallback;
			$image   = $finish['image'] ?? null;
			$photo   = is_int( $image ) && is_string( $gallery[ $image ]['src'] ?? null ) ? $gallery[ $image ]['src'] : '';
			$codes[ $key ] = array( (string) $finish_id, null === $colour ? '' : $colour[1], null === $surface ? '' : $surface[1], $size, $mm, $photo, trim( $code ) );
		}
	}
	return $codes;
}

/**
 * The finish a product's card picture shows: the finish whose own photograph is the card's picture, else the one finish
 * of a product that has one; "" where the picture shows no single finish. «Add to board» places this finish (D-185, 4).
 *
 * @param array $record A product record.
 */
function afoideli_ltiles_shown_finish( array $record ): string {
	$src      = is_string( $record['media']['card']['src'] ?? null ) ? $record['media']['card']['src'] : '';
	$gallery  = is_array( $record['gallery'] ?? null ) ? $record['gallery'] : array();
	$finishes = afoideli_ltiles_finishes( $record );
	if ( '' === $src ) {
		return '';
	}
	foreach ( $finishes as $finish_id => $finish ) {
		$image = $finish['image'] ?? null;
		if ( is_int( $image ) && ( $gallery[ $image ]['src'] ?? null ) === $src ) {
			return (string) $finish_id;
		}
	}
	return 1 === count( $finishes ) ? (string) array_key_first( $finishes ) : '';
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
 * What every projection needs of the whole catalogue, read once: each maker's name; each collection's category, and,
 * for a tile collection, its look, its name and the languages its page is published in, its samples by colour and how
 * many tile products it holds in each language; and the Greek the records give an English surface, from every surface
 * the Greek pages' tile products print in both languages (a finish's `group`, the key facts «Surface» and «Finish»),
 * the most frequent winning.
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
		'swatches'    => array(),
		'counts'      => array(),
		'greek'       => array(),
	);
	foreach ( $source->records( 'brand' ) as $uid => $record ) {
		$context['brands'][ $uid ] = is_string( $record['name'] ?? null ) && '' !== $record['name'] ? $record['name'] : $uid;
	}
	foreach ( $source->records( 'collection' ) as $uid => $record ) {
		$entry = array( 'category' => is_string( $record['category'] ?? null ) ? $record['category'] : '' );
		if ( AFOIDELI_LTILES_CATEGORY === $entry['category'] && is_string( $record['slug'] ?? null ) && '' !== $record['slug'] ) {
			$entry['sub']  = is_string( $record['sub'] ?? null ) ? $record['sub'] : '';
			$entry['name'] = (string) ( $record['name'] ?? '' );
			$entry['on']   = array();
			foreach ( $source->langs() as $lang ) {
				if ( $source->published( 'collection', $uid, $lang ) ) {
					$entry['on'][ $lang ] = true;
				}
			}
		}
		$context['collections'][ $uid ] = $entry;
	}
	$counts = array();
	foreach ( $source->records( 'product' ) as $uid => $record ) {
		if ( AFOIDELI_LTILES_CATEGORY !== afoideli_ltiles_product_category( $record, $context ) || ! is_string( $record['slug'] ?? null ) || '' === $record['slug'] ) {
			continue;
		}
		$set = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
		foreach ( $source->langs() as $lang ) {
			if ( $source->published( 'product', $uid, $lang ) ) {
				$context['counts'][ $lang ][ $set ] = ( $context['counts'][ $lang ][ $set ] ?? 0 ) + 1;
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
	// The samples of each tile collection, by colour, in each language its page is published in.
	foreach ( $source->records( 'collection' ) as $uid => $record ) {
		foreach ( array_keys( $context['collections'][ $uid ]['on'] ?? array() ) as $lang ) {
			$evidence = afoideli_ltiles_collection_rows( $record, $lang, 'el' === $lang ? $context['greek'] : array() );
			foreach ( $evidence['swatches'] as $key => $swatch ) {
				if ( preg_match( '#^/[^\s:]+$#', $swatch ) ) {
					$context['swatches'][ $lang ][ $uid ][ $key ] = $swatch;
				}
			}
		}
	}
	return $context;
}

/**
 * The rows of the listing tables from a card's groups of evidence: the maker on every row (its id as its sample), and a colour's sample where
 * the card's collection documents one. A card that documents nothing has one row with its maker alone: it shows until
 * a colour, a surface or a size is chosen.
 *
 * @param array  $groups   Groups of evidence.
 * @param array  $maker    [ id, name ].
 * @param array  $swatches Colour key → sample, of the card's collection.
 * @return array<int, array<string, array>>
 */
function afoideli_ltiles_rows( array $groups, array $maker, array $swatches ): array {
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
			$row['colour'][] = array( $colour[0], $colour[1], $swatches[ $colour[0] ] ?? '' );
		}
		$rows[] = $row;
	}
	return array() !== $rows ? $rows : array( array( 'maker' => array( $maker ) ) );
}

/**
 * A record as a card of the tiles category in a language, or null when it is not one of its cards.
 *
 * @param string $kind    "collection" or "product".
 * @param array  $record  The record.
 * @param string $lang    "el" or "en".
 * @param array  $context afoideli_ltiles_prepare().
 * @return array|null [ card, set, subs, search, rows, sort ].
 */
function afoideli_ltiles_project( string $kind, array $record, string $lang, array $context ): ?array {
	if ( ! is_string( $record['slug'] ?? null ) || '' === $record['slug'] || ! is_string( $record['id'] ?? null ) ) {
		return null;
	}
	$uid      = $record['id'];
	$greek    = 'el' === $lang ? $context['greek'] : array();
	$brand_id = (string) ( $record['brand'] ?? '' );
	$brand    = array(
		'id'   => $brand_id,
		'name' => (string) ( $context['brands'][ $brand_id ] ?? $brand_id ),
	);
	$picture  = afoideli_listing_picture( $record, $lang );
	$name     = (string) ( $record['name'] ?? '' );

	if ( 'collection' === $kind ) {
		if ( AFOIDELI_LTILES_CATEGORY !== ( $record['category'] ?? null ) ) {
			return null;
		}
		$evidence = afoideli_ltiles_collection_rows( $record, $lang, $greek );
		$order    = $record['order'] ?? null;
		$sub      = is_string( $record['sub'] ?? null ) ? $record['sub'] : '';
		return array(
			'card'   => array(
				'id'      => $uid,
				'name'    => $name,
				'brand'   => $brand,
				'slug'    => $record['slug'],
				'summary' => trim( afoideli_listing_text( $record['summary'] ?? '', $lang ) ),
				'picture' => $picture,
				'codes'   => $evidence['codes'],
			),
			'set'    => $uid,
			'subs'   => '' !== $sub ? array( $sub ) : array(),
			'search' => array_merge( array( afoideli_ltiles_key( $brand['name'] . ' ' . $name ) ), array_map( 'afoideli_ltiles_code_token', array_keys( $evidence['codes'] ) ) ),
			'rows'   => afoideli_ltiles_rows( $evidence['rows'], array( $brand['id'], $brand['name'] ), $context['swatches'][ $lang ][ $uid ] ?? array() ),
			'sort'   => array(
				'brand'    => $brand,
				'name'     => $name,
				'order'    => is_int( $order ) || is_float( $order ) ? $order : null,
				'pictured' => '' !== $picture['src'],
			),
		);
	}

	if ( AFOIDELI_LTILES_CATEGORY !== afoideli_ltiles_product_category( $record, $context ) ) {
		return null;
	}
	$set    = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
	$parent = $context['collections'][ $set ] ?? array();
	$on     = '' !== $set && ! empty( $parent['on'][ $lang ] );
	$line   = $on && '' !== (string) $parent['name'] ? $brand['name'] . ' · ' . $parent['name'] : $brand['name'];
	$order  = $record['order'] ?? null;
	$codes  = afoideli_ltiles_product_codes( $record, $lang, $greek );
	return array(
		'card'   => array(
			'id'      => $uid,
			'name'    => $name,
			'brand'   => $brand,
			'set'     => $set,
			'line'    => $line,
			'slug'    => $record['slug'],
			'type'    => afoideli_ltiles_type_line( $record, $lang ),
			'piece'   => trim( afoideli_listing_text( $record['type'] ?? '', $lang ) ),
			'picture' => $picture,
			'contain' => 'context' !== ( $record['imageMode'] ?? 'isolated' ),
			'photos'  => '' !== $picture['src'] ? afoideli_ltiles_photos( $record, $lang, $greek, (string) $context['family'] ) : array(),
			'finish'  => afoideli_ltiles_shown_finish( $record ),
			'codes'   => $codes,
		),
		'set'    => $set,
		'subs'   => $on && '' !== (string) ( $parent['sub'] ?? '' ) ? array( (string) $parent['sub'] ) : array(),
		'search' => array_merge( array( afoideli_ltiles_key( $line . ' ' . $name ) ), array_map( 'afoideli_ltiles_code_token', array_keys( $codes ) ) ),
		'rows'   => afoideli_ltiles_rows( afoideli_ltiles_product_rows( $record, $lang, $greek ), array( $brand['id'], $brand['name'] ), $on ? ( $context['swatches'][ $lang ][ $set ] ?? array() ) : array() ),
		'sort'   => array(
			'set'      => $on ? $set : '',
			'type'     => afoideli_listing_text( $record['type'] ?? '', 'en' ),
			'order'    => is_int( $order ) || is_float( $order ) ? $order : null,
			'name'     => $name,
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
 * The order of a page's two lists.
 *
 * Collections: those with `order` first, by it; then one of each maker in turn, the makers by name and each maker's
 * collections by name, so that the first rows mix every maker; a collection without a picture goes last.
 *
 * Products: one group for each collection, in the collections' order; inside a group the tile collection page's order
 * (the largest group of a type first, then `order`, then the name); then one of each group in turn; a product without a
 * picture goes last.
 *
 * @param array  $members kind → uid → what its order needs.
 * @param string $lang    "el" or "en".
 * @return array{collection: string[], product: string[]}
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
	$list  = array_merge( array_map( 'strval', array_keys( $ordered ) ), afoideli_listing_round_robin( $makers ) );
	$first = afoideli_ltiles_pictured_first( $list, $collections );

	$products = $members['product'] ?? array();
	$groups   = array();
	foreach ( $first as $id ) {
		$groups[ $id ] = array();
	}
	$loose = array();
	foreach ( $products as $id => $sort ) {
		if ( isset( $groups[ $sort['set'] ] ) ) {
			$groups[ $sort['set'] ][] = (string) $id;
		} else {
			$loose[] = (string) $id;
		}
	}
	if ( array() !== $loose ) {
		$groups[''] = $loose;
	}
	foreach ( $groups as $set => $ids ) {
		$sizes = array();
		foreach ( $ids as $id ) {
			$sizes[ $products[ $id ]['type'] ] = ( $sizes[ $products[ $id ]['type'] ] ?? 0 ) + 1;
		}
		usort(
			$ids,
			static function ( $a, $b ) use ( $products, $sizes, $lang ) {
				$ta = $products[ $a ]['type'];
				$tb = $products[ $b ]['type'];
				if ( $ta !== $tb ) {
					return $sizes[ $tb ] <=> $sizes[ $ta ] ?: afoideli_listing_compare( $ta, $tb, 'en' );
				}
				$oa = $products[ $a ]['order'];
				$ob = $products[ $b ]['order'];
				if ( $oa !== $ob ) {
					if ( null === $oa || null === $ob ) {
						return null === $oa ? 1 : -1;
					}
					return $oa <=> $ob;
				}
				return afoideli_listing_compare( $products[ $a ]['name'], $products[ $b ]['name'], $lang ) ?: strcmp( $a, $b );
			}
		);
		$groups[ $set ] = $ids;
	}
	return array(
		'collection' => $first,
		'product'    => afoideli_ltiles_pictured_first( afoideli_listing_round_robin( $groups ), $products ),
	);
}

return array(
	'family'    => 'tile-category',
	'category'  => AFOIDELI_LTILES_CATEGORY,
	'version'   => 3,
	'page_type' => 'category',
	'kinds'     => array(
		'collection' => 'collection',
		'product'    => 'product',
	),
	// The groups of the filter sheet, in their order. A group is offered where a page has at least two of its values.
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
			'id'         => 2,
			'order'      => 'count',
			'count_kind' => 'collection',
			'label'      => array(
				'el' => 'Χρώμα',
				'en' => 'Colour',
			),
		),
		'surface' => array(
			'id'         => 3,
			'translations' => array(
				'el' => AFOIDELI_LTILES_GREEK_GROUPS,
				'en' => array( 'matte' => array( 'matt' ), 'glossy' => array( 'gloss' ) ),
			),
			'order'      => 'count',
			'count_kind' => 'collection',
			'label'      => array(
				'el' => 'Επιφάνεια',
				'en' => 'Surface',
			),
		),
		'size'    => array(
			'id'         => 4,
			'order'      => 'count',
			'count_kind' => 'collection',
			'label'      => array(
				'el' => 'Διάσταση',
				'en' => 'Size',
			),
		),
	),
	// The record fields the mapping reads: `npm run locks:check` holds them against the schemas and the family's lock.
	'reads'     => array(
		'brand'      => array( 'name' ),
		'collection' => array( 'id', 'slug', 'name', 'brand', 'category', 'sub', 'order', 'summary', 'media.card', 'colours[].id', 'colours[].base', 'colours[].name', 'colours[].swatch', 'colours[].status', 'surfaces[].id', 'surfaces[].name', 'formats', 'keyFacts[].label', 'keyFacts[].value' ),
		'product'    => array( 'id', 'slug', 'name', 'brand', 'category', 'collection', 'type', 'order', 'imageMode', 'media.card', 'finishes[].id', 'finishes[].name', 'finishes[].group', 'finishes[].image', 'finishes[].separate', 'formats[].format', 'formats[].thickness', 'formats[].codes', 'gallery[].src', 'keyFacts[].label', 'keyFacts[].value' ),
	),
	'prepare'   => 'afoideli_ltiles_prepare',
	'project'   => 'afoideli_ltiles_project',
	'rank'      => 'afoideli_ltiles_rank',
	'term'      => 'afoideli_ltiles_key',
);
