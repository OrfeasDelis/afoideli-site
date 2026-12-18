<?php
/**
 * The site search's reading of words (D-116): the rules of the Node site's matcher (lib/search/ of this repository,
 * which the theme ran in the browser as assets/js/gen/search.js until D-116), written again in PHP so that the server
 * answers every query over every record. Pure: no WordPress, no database; tests/php/search.test.php holds it to the
 * same answers as lib/search/ on the same document.
 *
 * - foldText: no accents, lower case, «ς» as «σ»: how every text and every word is compared.
 * - A word is a code when it holds a figure, or Greek and Latin letters at once («100Ε», «ZOX5515»): it is looked for
 *   by its skeleton, each Greek letter that looks like a Latin one read as that letter («100E» finds «100Ε»).
 * - Any other word is looked for by its stem («κουζίνα» finds «Κουζίνες») and by the stems of the words the owner
 *   lists as its synonyms (content/site/synonyms.json).
 * - A word that finds nothing is read again as typed on the keyboard's other layout («koyzina» finds «Κουζίνες»).
 */

defined( 'ABSPATH' ) || exit;

/** The shortest stem a Greek ending leaves (forms.ts, MIN_STEM). */
const AFOIDELI_SEARCH_MIN_STEM = 3;

/** The shortest stem that belongs to a synonym group by beginning one of its words (match.ts, MIN_RELATED). */
const AFOIDELI_SEARCH_MIN_RELATED = 3;

/** Greek endings, longest first, as forms.ts lists them. */
const AFOIDELI_SEARCH_GREEK_ENDINGS = array( 'ατων', 'ατοσ', 'ατα', 'ουσ', 'εισ', 'εων', 'ων', 'ου', 'οι', 'οσ', 'ησ', 'εσ', 'ασ', 'ει', 'α', 'η', 'ο', 'ε', 'ι', 'υ', 'ω' );

/** Greek letters that look like Latin ones, and the multiplication sign as «x» (letters.ts, LOOK_ALIKE). */
const AFOIDELI_SEARCH_LOOK_ALIKE = array(
	'α' => 'a',
	'β' => 'b',
	'ε' => 'e',
	'ζ' => 'z',
	'η' => 'h',
	'ι' => 'i',
	'κ' => 'k',
	'μ' => 'm',
	'ν' => 'n',
	'ο' => 'o',
	'ρ' => 'p',
	'τ' => 't',
	'υ' => 'y',
	'χ' => 'x',
	'×' => 'x',
);

/** The Greek keyboard: the letter each Latin key gives (letters.ts, LATIN_TO_GREEK). */
const AFOIDELI_SEARCH_LATIN_TO_GREEK = array(
	'a' => 'α',
	'b' => 'β',
	'c' => 'ψ',
	'd' => 'δ',
	'e' => 'ε',
	'f' => 'φ',
	'g' => 'γ',
	'h' => 'η',
	'i' => 'ι',
	'j' => 'ξ',
	'k' => 'κ',
	'l' => 'λ',
	'm' => 'μ',
	'n' => 'ν',
	'o' => 'ο',
	'p' => 'π',
	'r' => 'ρ',
	's' => 'σ',
	't' => 'τ',
	'u' => 'θ',
	'v' => 'ω',
	'w' => 'ς',
	'x' => 'χ',
	'y' => 'υ',
	'z' => 'ζ',
);

/**
 * The characters of a text, one code point each.
 *
 * @param string $text UTF-8.
 * @return string[]
 */
function afoideli_search_chars( string $text ): array {
	if ( '' === $text ) {
		return array();
	}
	$chars = preg_split( '//u', $text, -1, PREG_SPLIT_NO_EMPTY );
	return is_array( $chars ) ? $chars : array();
}

/**
 * The text with its accents taken off: decomposed (NFD) and stripped of the combining marks U+0300–U+036F.
 *
 * @param string $text UTF-8.
 */
function afoideli_search_unaccent( string $text ): string {
	if ( class_exists( 'Normalizer' ) ) {
		$decomposed = Normalizer::normalize( $text, Normalizer::FORM_D );
		$text       = is_string( $decomposed ) ? $decomposed : $text;
	}
	return (string) preg_replace( '/[\x{0300}-\x{036F}]/u', '', $text );
}

/**
 * Lower case, one character at a time, as JavaScript lowers one character: a capital sigma always becomes «σ».
 *
 * @param string $text UTF-8.
 */
function afoideli_search_lower( string $text ): string {
	$out = '';
	foreach ( afoideli_search_chars( $text ) as $char ) {
		$out .= mb_strtolower( $char, 'UTF-8' );
	}
	return $out;
}

/**
 * How every text is compared (text.ts, foldText): no accents, lower case, «ς» as «σ».
 *
 * @param string $text UTF-8.
 */
function afoideli_search_fold( string $text ): string {
	return str_replace( 'ς', 'σ', afoideli_search_lower( afoideli_search_unaccent( $text ) ) );
}

/**
 * The words a visitor typed (text.ts, typedWords): no accents, lower case, split at white space; «ς» kept, so that the
 * other layout reads it as the key it is on.
 *
 * @param string $query The query.
 * @return string[]
 */
function afoideli_search_typed_words( string $query ): array {
	$text  = afoideli_search_lower( afoideli_search_unaccent( trim( $query ) ) );
	$words = preg_split( '/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY );
	return is_array( $words ) ? $words : array();
}

/** Whether a word holds Greek letters. */
function afoideli_search_has_greek( string $word ): bool {
	return 1 === preg_match( '/\p{Greek}/u', $word );
}

/** Whether a word is a code: a figure in it, or Greek and Latin letters at once (letters.ts, isCodeLike). */
function afoideli_search_is_code( string $word ): bool {
	return 1 === preg_match( '/\p{Nd}/u', $word ) || ( afoideli_search_has_greek( $word ) && 1 === preg_match( '/\p{Latin}/u', $word ) );
}

/** A text's skeleton: each Greek look-alike as its Latin twin (letters.ts, skeleton). */
function afoideli_search_skeleton( string $text ): string {
	return strtr( $text, AFOIDELI_SEARCH_LOOK_ALIKE );
}

/** A word as typed on the keyboard's other layout (letters.ts, otherLayout). */
function afoideli_search_other_layout( string $word ): string {
	static $greek_to_latin = null;
	if ( null === $greek_to_latin ) {
		$greek_to_latin = array_flip( AFOIDELI_SEARCH_LATIN_TO_GREEK );
	}
	return strtr( $word, afoideli_search_has_greek( $word ) ? $greek_to_latin : AFOIDELI_SEARCH_LATIN_TO_GREEK );
}

/** A Greek word's stem: the longest ending that leaves three letters, taken off (forms.ts, greekStem). */
function afoideli_search_greek_stem( string $word ): string {
	$length = mb_strlen( $word, 'UTF-8' );
	foreach ( AFOIDELI_SEARCH_GREEK_ENDINGS as $ending ) {
		$cut = mb_strlen( $ending, 'UTF-8' );
		if ( str_ends_with( $word, $ending ) && $length - $cut >= AFOIDELI_SEARCH_MIN_STEM ) {
			return mb_substr( $word, 0, $length - $cut, 'UTF-8' );
		}
	}
	return $word;
}

/** An English word's stem: a plural's «ies» or «s» off (forms.ts, englishStem). */
function afoideli_search_english_stem( string $word ): string {
	$length = strlen( $word );
	if ( str_ends_with( $word, 'ies' ) && $length - 3 >= 4 ) {
		return substr( $word, 0, -3 );
	}
	if ( str_ends_with( $word, 's' ) && ! preg_match( '/(?:ss|us|is)$/', $word ) && $length - 1 >= AFOIDELI_SEARCH_MIN_STEM ) {
		return substr( $word, 0, -1 );
	}
	return $word;
}

/** A folded word's stem (forms.ts, wordStem): a code as it is, Greek and Latin by their rules, anything else as it is. */
function afoideli_search_stem( string $word ): string {
	if ( afoideli_search_is_code( $word ) ) {
		return $word;
	}
	if ( afoideli_search_has_greek( $word ) ) {
		return afoideli_search_greek_stem( $word );
	}
	return 1 === preg_match( '/^\p{Latin}+$/u', $word ) ? afoideli_search_english_stem( $word ) : $word;
}

/**
 * The owner's synonym groups of a language as the search compares them: each word folded and stemmed, once.
 *
 * @param array $groups Lists of words (content/site/synonyms.json, one language).
 * @return string[][]
 */
function afoideli_search_prepare_groups( array $groups ): array {
	$prepared = array();
	foreach ( $groups as $group ) {
		if ( ! is_array( $group ) ) {
			continue;
		}
		$stems = array();
		foreach ( $group as $word ) {
			if ( is_string( $word ) ) {
				$stems[] = afoideli_search_stem( afoideli_search_fold( $word ) );
			}
		}
		$stems = array_values( array_unique( $stems ) );
		if ( count( $stems ) >= 1 ) {
			$prepared[] = $stems;
		}
	}
	return $prepared;
}

/**
 * How one folded word is looked for (match.ts, readingOf): a code by its skeleton, any other word by its stem and the
 * stems of its synonyms.
 *
 * @param string     $word   A folded word.
 * @param string[][] $groups afoideli_search_prepare_groups().
 * @return array{words: string[], codes: string[]}
 */
function afoideli_search_reading_of( string $word, array $groups ): array {
	if ( afoideli_search_is_code( $word ) ) {
		return array(
			'words' => array(),
			'codes' => array( afoideli_search_skeleton( $word ) ),
		);
	}
	$stem  = afoideli_search_stem( $word );
	$words = array( $stem );
	foreach ( $groups as $group ) {
		foreach ( $group as $other ) {
			if ( $stem === $other || ( mb_strlen( $stem, 'UTF-8' ) >= AFOIDELI_SEARCH_MIN_RELATED && str_starts_with( $other, $stem ) ) ) {
				$words = array_merge( $words, $group );
				break;
			}
		}
	}
	return array(
		'words' => array_values( array_unique( $words ) ),
		'codes' => array(),
	);
}

/**
 * The two readings of a typed word: as typed, and as typed on the other layout (null when that reads the same). The
 * search keeps the first when it finds anything, else the second when that does (match.ts, readingFor).
 *
 * @param string     $typed  A word of afoideli_search_typed_words().
 * @param string[][] $groups afoideli_search_prepare_groups().
 * @return array{own: array, other: array|null}
 */
function afoideli_search_readings( string $typed, array $groups ): array {
	$word    = afoideli_search_fold( $typed );
	$swapped = afoideli_search_fold( afoideli_search_other_layout( $typed ) );
	return array(
		'own'   => afoideli_search_reading_of( $word, $groups ),
		'other' => $swapped === $word ? null : afoideli_search_reading_of( $swapped, $groups ),
	);
}

/**
 * Whether a prepared text holds a reading: one of its words in the folded text, or one of its codes in the skeleton.
 *
 * @param array  $reading afoideli_search_reading_of().
 * @param string $hay     The folded text.
 * @param string $bones   Its skeleton.
 */
function afoideli_search_holds( array $reading, string $hay, string $bones ): bool {
	foreach ( $reading['words'] as $word ) {
		if ( '' !== $word && str_contains( $hay, $word ) ) {
			return true;
		}
	}
	foreach ( $reading['codes'] as $code ) {
		if ( '' !== $code && str_contains( $bones, $code ) ) {
			return true;
		}
	}
	return false;
}

/**
 * The matcher on a list in memory, the reference the database's queries are held to (tests): every entry whose text
 * holds every word of the query, in the list's order.
 *
 * @param array<int, array{hay: string, bones: string}> $entries Prepared entries.
 * @param string                                         $query  The query.
 * @param string[][]                                     $groups afoideli_search_prepare_groups().
 * @return int[] The keys of the entries found.
 */
function afoideli_search_match_all( array $entries, string $query, array $groups ): array {
	$words = afoideli_search_typed_words( $query );
	if ( array() === $words ) {
		return array();
	}
	$readings = array();
	foreach ( $words as $typed ) {
		$both    = afoideli_search_readings( $typed, $groups );
		$reading = $both['own'];
		if ( null !== $both['other'] && ! afoideli_search_finds_any( $entries, $both['own'] ) && afoideli_search_finds_any( $entries, $both['other'] ) ) {
			$reading = $both['other'];
		}
		$readings[] = $reading;
	}
	$found = array();
	foreach ( $entries as $key => $entry ) {
		foreach ( $readings as $reading ) {
			if ( ! afoideli_search_holds( $reading, $entry['hay'], $entry['bones'] ) ) {
				continue 2;
			}
		}
		$found[] = $key;
	}
	return $found;
}

/**
 * Whether any entry holds a reading.
 *
 * @param array $entries Prepared entries.
 * @param array $reading A reading.
 */
function afoideli_search_finds_any( array $entries, array $reading ): bool {
	foreach ( $entries as $entry ) {
		if ( afoideli_search_holds( $reading, $entry['hay'], $entry['bones'] ) ) {
			return true;
		}
	}
	return false;
}

/**
 * An entry's text as the search compares it: its name, its line and its words that are never shown, folded, with each
 * word of $more it does not hold yet added once (words.ts, withWords: finishes and categories find a product).
 *
 * @param string   $name  The name.
 * @param string   $meta  The line under the name.
 * @param string   $extra Words that find it and are not shown.
 * @param string[] $more  Names whose words join the extra words.
 * @return array{hay: string, bones: string}
 */
function afoideli_search_haystack( string $name, string $meta, string $extra, array $more = array() ): array {
	$hay  = afoideli_search_fold( trim( $name . ' ' . $meta . ' ' . $extra ) );
	$held = array_flip( preg_split( '/\s+/u', $hay, -1, PREG_SPLIT_NO_EMPTY ) ?: array() );
	foreach ( $more as $text ) {
		foreach ( preg_split( '/\s+/u', (string) $text, -1, PREG_SPLIT_NO_EMPTY ) ?: array() as $word ) {
			$folded = afoideli_search_fold( $word );
			if ( ! isset( $held[ $folded ] ) ) {
				$held[ $folded ] = true;
				$hay            .= ' ' . $folded;
			}
		}
	}
	return array(
		'hay'   => $hay,
		'bones' => afoideli_search_skeleton( $hay ),
	);
}
