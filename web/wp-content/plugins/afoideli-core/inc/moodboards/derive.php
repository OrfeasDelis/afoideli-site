<?php
/**
 * The Moodboards import rule (docs/moodboards.md, D-140): how one collection becomes one searchable entry of the
 * Moodboards index, with the visual choices a board can place. Pure: no WordPress and no database. The builder
 * (inc/moodboards-build.php) calls it for every collection `wp afd import` publishes; the pipeline's check
 * (scripts/moodboards-check.php) calls it on content/ itself; tests/php/moodboards.test.php holds it to its cases.
 *
 * - One entry per collection that the site shows under a brand, in each language its page is published in: the
 *   collection's record id is the entry's id, the id the brand pages and the listings use. Translations are one id in
 *   two languages; a redirect's old address is no record and never an entry; a collection filed in several categories
 *   is still one entry, carrying every category and look.
 * - A choice is a picture a board can place, read from the records only: a product's finish with the photograph its
 *   record names for that finish, else the finish's own sample; a collection's colour sample not already shown. Never a
 *   room photograph read as a finish, never one product's finish offered for another.
 * - A choice is an exact configuration (a saved item, a list or quote line) only when the records prove one article:
 *   one product, one finish of it, one group of finishes, and at most one format whose code for that finish is
 *   printed. Everything else is a visual reference, which carries no product reference at all, so that it can never
 *   become a list or quote line.
 * - Dimensions, codes and formats never enter the picker's labels or words: one picture of a finish stands for all its
 *   formats. Tile steps, skirtings and other special pieces (D-125) are left out, as the content check already does.
 * - A collection whose records give no finish picture keeps its entry, on its collection photograph (photo only).
 */

defined( 'ABSPATH' ) || exit;

/** The revision of the rule. Part of every build's fingerprint: a change here rebuilds the index. */
const AFOIDELI_MOODBOARDS_RULE = 9;

/** The kinds of picture a choice or a cover can be. A labelled kind is named as such wherever it is shown. */
const AFOIDELI_MOODBOARDS_TYPES = array(
	'tile-sample'      => array( 'labelled' => false ), // A surface material's sample, edge to edge: a tile, a panel, a board.
	'isolated-product' => array( 'labelled' => false ), // The product alone on its ground, in the finish named.
	'chip'             => array( 'labelled' => false ), // The maker's sample of a finish (a metal, a lacquer, a wood).
	'detail'           => array( 'labelled' => false ), // The record's own photograph of this product in this finish.
	'collection-photo' => array( 'labelled' => true ),  // The collection's photograph: never a finish.
	'illustration'     => array( 'labelled' => true ),  // An approved illustration: none is produced until one is approved.
);

/** Categories whose finish samples are the material's face: a sample is placed edge to edge (D-141). */
const AFOIDELI_MOODBOARDS_SURFACES = array( 'tiles', 'wall-panels', 'parquet', 'natural-materials' );

/** The tile collections (D-166): their default choice is the field tile's sample; every other collection's, its photograph. */
const AFOIDELI_MOODBOARDS_TILES = 'tiles';

/**
 * The tile trims of lib/content/tile-trims.ts (D-125), word for word: steps, skirtings and other finishing pieces.
 * A safety net: the content check already refuses them in a record.
 */
const AFOIDELI_MOODBOARDS_TRIMS = array(
	'/(?:^| )(?:gradon[ei]|gradin[oi]|battiscopa|zoccolin[oi]|elemento (?:ad? )?(?:elle|l)|bordo piscina|pezzo speciale|pezzi speciali)(?: |$)/u',
	'/(?:^| )(?:rodapies?|peldanos?|piezas? especial(?:es)?|zocalos?)(?: |$)/u',
	'/(?:^| )(?:skirtings?|baseboards?|steps?|stairs?|treads?|risers?|nosings?|bull ?noses?|trims?|coping|edging|special pieces?)(?: |$)/u',
	'/(?:^| )(?:rounded edge|edge (?:corner|piece|profile|strip)|corner (?:piece|profile)|l (?:shaped )?element)(?: |$)/u',
	'/(?:^| )(?:σοβατεπι|σκαλοπατ(?:ι|ια)|ειδικ[οα] τεμαχι[οα]|γωνιακ[οα] τεμαχι[οα]|τελειωμα(?:τα)?)(?: |$)/u',
	'/^(?:edge(?: xl)?|special|corner|profile|angolo)$/u',
);

/**
 * Text of one language: a plain string, or the language's text of { el, en } (Greek when English is missing).
 *
 * @param mixed  $value A record's text.
 * @param string $lang  "el" or "en".
 */
function afoideli_moodboards_text( $value, string $lang ): string {
	if ( is_string( $value ) ) {
		return $value;
	}
	if ( is_array( $value ) ) {
		$text = $value[ $lang ] ?? $value['el'] ?? '';
		return is_string( $text ) ? $text : '';
	}
	return '';
}

/**
 * Both languages' texts of a value, each once.
 *
 * @param mixed $value A record's text.
 * @return string[]
 */
function afoideli_moodboards_texts( $value ): array {
	return array_values( array_unique( array_filter( array( afoideli_moodboards_text( $value, 'el' ), afoideli_moodboards_text( $value, 'en' ) ) ) ) );
}

/**
 * A text as the index compares it: the search's folding (inc/search/text.php) when it is loaded, else lower case
 * without accents and «ς» as «σ», the same rule.
 *
 * @param string $text UTF-8.
 */
function afoideli_moodboards_fold( string $text ): string {
	if ( function_exists( 'afoideli_search_fold' ) ) {
		$folded = afoideli_search_fold( $text );
	} else {
		$plain  = class_exists( 'Normalizer' ) ? (string) Normalizer::normalize( $text, Normalizer::FORM_D ) : $text;
		$folded = str_replace( 'ς', 'σ', mb_strtolower( (string) preg_replace( '/\p{M}/u', '', $plain ), 'UTF-8' ) );
	}
	// A maker's «Desert_Flakes» is found as «desert flakes».
	return trim( (string) preg_replace( '/[\s_]+/u', ' ', $folded ) );
}

/** A size as makers print it: 60x120, 60 × 120 cm, 4.3"x4.3", 9 mm, 6mm. */
const AFOIDELI_MOODBOARDS_MEASURE = array(
	'/\d+(?:[.,]\d+)?\s*["″]?\s*(?:[x×]\s*\d+(?:[.,]\d+)?\s*["″]?\s*)+(?:mm|cm|m)?(?![\p{L}\p{N}])/iu',
	'/\d+(?:[.,]\d+)?\s*(?:mm|cm)(?![\p{L}\p{N}])/iu',
	'/\d+(?:[.,]\d+)?\s*["″]/u',
);

/** Whether a word is an article code: four characters or more, three of them digits («24028436», «ZOX5760», «170Ε»). */
function afoideli_moodboards_is_code( string $word ): bool {
	$word = (string) preg_replace( '/^[^\p{L}\p{N}]+|[^\p{L}\p{N}]+$/u', '', $word );
	return mb_strlen( $word, 'UTF-8' ) >= 4 && preg_match_all( '/\p{N}/u', $word ) >= 3;
}

/**
 * Whether a text shows a size or an article code: the test every shown word of the index passes (the owner's rule,
 * «hide dimensions, codes, duplicate formats and special pieces»).
 */
function afoideli_moodboards_has_measure( string $text ): bool {
	foreach ( AFOIDELI_MOODBOARDS_MEASURE as $pattern ) {
		if ( preg_match( $pattern, $text ) ) {
			return true;
		}
	}
	foreach ( preg_split( '/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY ) ?: array() as $word ) {
		if ( afoideli_moodboards_is_code( $word ) ) {
			return true;
		}
	}
	return false;
}

/**
 * A shown text without its sizes and article codes, and without the separators they leave: «Decoro Fronds 120x240»
 * becomes «Decoro Fronds», «24028436» becomes "". The record keeps every word; only the board's words are shorter.
 */
function afoideli_moodboards_clean( string $text ): string {
	foreach ( AFOIDELI_MOODBOARDS_MEASURE as $pattern ) {
		$text = (string) preg_replace( $pattern, ' ', $text );
	}
	$words = array_filter( preg_split( '/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY ) ?: array(), static fn( $word ) => ! afoideli_moodboards_is_code( $word ) );
	$text  = implode( ' ', $words );
	$text  = (string) preg_replace( '/\(\s*\)|\[\s*\]/u', ' ', $text );
	// Separators left with nothing on one side.
	do {
		$before = $text;
		$text   = (string) preg_replace( '/\s*([·,\-–\/+&])\s*(?=[·,\-–\/+&]|$)/u', '', $text );
		$text   = (string) preg_replace( '/^\s*[·,\-–\/+&:]\s*/u', '', $text );
		$text   = (string) preg_replace( '/\s+(?:x|×|in|and|και|σε|with|με)\s*$/iu', '', $text );
	} while ( $before !== $text );
	$text = (string) preg_replace( '/\s+([,;:.])/u', '$1', $text );
	return trim( (string) preg_replace( '/\s+/u', ' ', $text ), " \t\n\r\0\x0B,·-" );
}

/**
 * Whether a label names a tile step, skirting or other finishing piece (lib/content/tile-trims.ts, isTileTrim).
 *
 * @param mixed ...$labels Names, labels, printed sizes.
 */
function afoideli_moodboards_is_trim( ...$labels ): bool {
	foreach ( $labels as $label ) {
		if ( ! is_string( $label ) ) {
			continue;
		}
		$plain = class_exists( 'Normalizer' ) ? (string) Normalizer::normalize( $label, Normalizer::FORM_D ) : $label;
		$plain = (string) preg_replace( '/\p{M}/u', '', $plain );
		$words = trim( (string) preg_replace( '/[^\p{L}]+/u', ' ', mb_strtolower( $plain, 'UTF-8' ) ) );
		foreach ( AFOIDELI_MOODBOARDS_TRIMS as $pattern ) {
			if ( preg_match( $pattern, $words ) ) {
				return true;
			}
		}
	}
	return false;
}

/**
 * Whether a product is a special piece the picker leaves out: in a surface category, by its name, its type or a
 * format row's label or printed size. Its record stays as it is.
 *
 * @param array  $product  The product's record.
 * @param string $category Its category (its own, else its collection's).
 */
function afoideli_moodboards_is_special_piece( array $product, string $category ): bool {
	if ( ! in_array( $category, AFOIDELI_MOODBOARDS_SURFACES, true ) ) {
		return false;
	}
	$labels = array_merge( array( $product['name'] ?? null ), afoideli_moodboards_texts( $product['type'] ?? null ) );
	foreach ( (array) ( $product['formats'] ?? array() ) as $row ) {
		$labels[] = $row['label'] ?? null;
		$labels   = array_merge( $labels, afoideli_moodboards_texts( $row['format'] ?? null ) );
	}
	return afoideli_moodboards_is_trim( ...$labels );
}

/**
 * A picture as a choice shows it, or null when the record holds no file for it.
 *
 * @param mixed  $image A record's ImageRef, or a sample's path.
 * @param string $lang  "el" or "en".
 * @param string $alt   The text when the picture has none of its own.
 * @return array{src: string, width: int, height: int, alt: string}|null
 */
function afoideli_moodboards_picture( $image, string $lang, string $alt = '' ): ?array {
	if ( is_string( $image ) ) {
		return ( '' !== $image && '/' === $image[0] ) ? array(
			'src'    => $image,
			'width'  => 0,
			'height' => 0,
			'alt'    => $alt,
		) : null;
	}
	if ( ! is_array( $image ) || ! is_string( $image['src'] ?? null ) || '' === $image['src'] ) {
		return null;
	}
	$text = afoideli_moodboards_text( $image['alt'] ?? '', $lang );
	return array(
		'src'    => $image['src'],
		'width'  => (int) ( $image['width'] ?? 0 ),
		'height' => (int) ( $image['height'] ?? 0 ),
		'alt'    => '' !== $text ? $text : $alt,
	);
}

/** A record's first source address, kept internally beside each choice; empty when it names none. */
function afoideli_moodboards_source( array $record ): string {
	foreach ( (array) ( $record['sources'] ?? array() ) as $source ) {
		if ( is_array( $source ) && is_string( $source['url'] ?? null ) && '' !== $source['url'] ) {
			return $source['url'];
		}
	}
	return '';
}

/**
 * Whether a collection is shown under its brand in a language: the visibility rule the index, its checks and the brand
 * pages share (docs/moodboards.md). Its record is not retired, its brand has a record, and its page is published in
 * that language at the import's stage: at the stage `review` every record's page is, at `production` only a record
 * whose status is `published`. The page's status is the importer's: this rule never publishes anything.
 *
 * @param bool $retired        The records table marks it retired.
 * @param bool $brand_exists   Its brand has a record that is not retired.
 * @param bool $page_published Its page in that language has the status publish.
 */
function afoideli_moodboards_shown( bool $retired, bool $brand_exists, bool $page_published ): bool {
	return ! $retired && $brand_exists && $page_published;
}

/**
 * Whether a record's page is published at a stage, as the importer decides it (Afoideli_Importer::post_status_for):
 * for the pipeline's check, which has no WordPress to ask.
 *
 * @param array  $record A record.
 * @param string $stage  review or production.
 */
function afoideli_moodboards_published_at( array $record, string $stage ): bool {
	return 'production' !== $stage || 'published' === ( $record['status'] ?? '' );
}

/**
 * A product's finishes that are finishes of it: documented, not an article sold separately; in the record's order.
 *
 * @param array $product The product's record.
 * @return array[]
 */
function afoideli_moodboards_finishes( array $product ): array {
	$out = array();
	foreach ( (array) ( $product['finishes'] ?? array() ) as $finish ) {
		if ( ! is_array( $finish ) || ! empty( $finish['separate'] ) || 'documented' !== ( $finish['status'] ?? '' ) || ! is_string( $finish['id'] ?? null ) ) {
			continue;
		}
		$out[] = $finish;
	}
	return $out;
}

/**
 * The article a product's finish names, when the records prove exactly one: the product has a single group of
 * finishes (a finish of one part of several does not fix the article) and at most one format, whose code for that
 * finish is printed when there is one. Returns that code ('' when the product has no format), or null.
 *
 * @param array $product The product's record.
 * @param array $finish  One of its finishes.
 * @param int   $groups  How many groups its finishes are in.
 */
function afoideli_moodboards_configuration( array $product, array $finish, int $groups ): ?string {
	if ( $groups > 1 ) {
		return null;
	}
	$formats = array_values( (array) ( $product['formats'] ?? array() ) );
	if ( array() === $formats ) {
		return '';
	}
	if ( 1 !== count( $formats ) ) {
		return null;
	}
	$code = $formats[0]['codes'][ $finish['id'] ] ?? null;
	return ( is_string( $code ) && '' !== $code ) ? $code : null;
}

/**
 * What an exact choice gives a saved item and an enquiry: the product page's address with the selection its family
 * reads (`?cod=` the article code of a tile product's sheet, `?fin=` the finish of a tap or sanitary product), and the
 * saved item's id as that page writes it (`<product>-<code>` or `<product>-<finish>`), so that the same article saved
 * from the board and from its page is one item of the list.
 *
 * @param array       $product The product's record.
 * @param string|null $finish  The finish id, or null for a product offered in no finish.
 * @param string      $code    The article's code, or ''.
 * @param string      $lang    "el" or "en".
 * @return array{product: string, finish: string|null, code: string|null, href: string, save: string, name: string}
 */
function afoideli_moodboards_ref( array $product, ?string $finish, string $code, string $lang ): array {
	$pid   = (string) $product['id'];
	$path  = ( 'en' === $lang ? '/en' : '' ) . '/products/' . (string) ( $product['slug'] ?? $pid );
	$model = (string) ( $product['name'] ?? $pid );
	if ( '' !== $code && null !== $finish ) {
		$query = '?cod=' . rawurlencode( $code );
		$save  = $pid . '-' . $code;
	} elseif ( null !== $finish ) {
		$query = '?fin=' . rawurlencode( $finish );
		$save  = $pid . '-' . $finish;
	} else {
		$query = '';
		$save  = $pid;
	}
	return array(
		'product' => $pid,
		'finish'  => $finish,
		'code'    => '' !== $code ? $code : null,
		'href'    => $path . $query,
		'save'    => $save,
		'name'    => '' !== $code ? $model . ' ' . $code : $model,
	);
}

/**
 * One collection's entry in a language, with its choices and what the report needs.
 *
 * @param array  $collection The collection's record.
 * @param array  $brand      Its brand's record.
 * @param array  $products   Its products published in this language: uid → record.
 * @param string $lang       "el" or "en".
 * @param array  $categories Category labels: id, or "id/sub", → lang → label.
 * @return array{entry: array, choices: array[], report: array}
 */
function afoideli_moodboards_derive( array $collection, array $brand, array $products, string $lang, array $categories ): array {
	$uid        = (string) $collection['id'];
	$name       = (string) ( $collection['name'] ?? $uid );
	$brand_name = (string) ( $brand['name'] ?? '' );
	$category   = is_string( $collection['category'] ?? null ) ? $collection['category'] : '';
	ksort( $products, SORT_STRING );
	// A kitchen's choices name it as the rest of the site does, without the maker's number (D-230); its ids stay.
	foreach ( $products as $pid => $product ) {
		$products[ $pid ]['name'] = afoideli_public_product_name( $product, $collection, $lang );
	}

	// Every category and look the collection is filed under: its own, and each of its products'.
	$cats  = '' !== $category ? array( $category => true ) : array();
	$looks = array();
	if ( '' !== $category && is_string( $collection['sub'] ?? null ) && '' !== $collection['sub'] ) {
		$looks[ $category . '/' . $collection['sub'] ] = true;
	}
	foreach ( $products as $product ) {
		$own = ( is_string( $product['category'] ?? null ) && '' !== $product['category'] ) ? $product['category'] : $category;
		if ( '' === $own ) {
			continue;
		}
		$cats[ $own ] = true;
		foreach ( (array) ( $product['subs'] ?? array() ) as $sub ) {
			if ( is_string( $sub ) ) {
				$looks[ $own . '/' . $sub ] = true;
			}
		}
	}
	$cats  = array_keys( $cats );
	$looks = array_keys( $looks );
	sort( $cats );
	sort( $looks );
	$labels = static function ( array $ids ) use ( $categories, $lang ): array {
		$out = array();
		foreach ( $ids as $id ) {
			$out[] = array(
				'id'    => $id,
				'label' => (string) ( $categories[ $id ][ $lang ] ?? $id ),
			);
		}
		return $out;
	};

	$unmapped = array();
	$special  = array();
	$choices  = array();
	$by_src   = array();
	// One picture is one choice: a surface's sample shared by its formats (products of one colour) is placed once; any
	// other product's picture stays its own model's, so that one model's finish is never offered for another's.
	$add      = static function ( array $choice, string $key ) use ( &$choices, &$by_src ): void {
		$src = $key;
		if ( ! isset( $by_src[ $src ] ) ) {
			$by_src[ $src ] = count( $choices );
			$choices[]      = $choice;
			return;
		}
		// The same picture again: another format, or another product, of the same finish. One choice stands for them,
		// and it no longer names one article.
		$kept                         = $choices[ $by_src[ $src ] ];
		$kept['internal']['products'] = array_values( array_unique( array_merge( $kept['internal']['products'], $choice['internal']['products'] ) ) );
		$kept['internal']['finishes'] = array_values( array_unique( array_merge( $kept['internal']['finishes'], $choice['internal']['finishes'] ) ) );
		if ( count( $kept['internal']['products'] ) > 1 ) {
			$kept['model'] = null;
		}
		if ( count( $kept['internal']['products'] ) > 1 || count( $kept['internal']['finishes'] ) > 1 ) {
			$kept['exact']              = false;
			$kept['ref']                = null;
			$kept['internal']['config'] = null;
		}
		$choices[ $by_src[ $src ] ] = $kept;
	};

	// A tap's finish has its maker's own name in both languages (D-212).
	$words        = 'taps' === $category ? 'en' : $lang;
	$colour_names = array();
	foreach ( (array) ( $collection['colours'] ?? array() ) as $colour ) {
		if ( is_array( $colour ) && is_string( $colour['id'] ?? null ) ) {
			$colour_names[ $colour['id'] ] = afoideli_moodboards_text( $colour['name'] ?? '', $words );
		}
	}
	foreach ( $products as $pid => $product ) {
		$pid = (string) $pid;
		$own = ( is_string( $product['category'] ?? null ) && '' !== $product['category'] ) ? $product['category'] : $category;
		if ( afoideli_moodboards_is_special_piece( $product, $own ) ) {
			$special[] = $pid;
			continue;
		}
		$surface  = in_array( $own, AFOIDELI_MOODBOARDS_SURFACES, true );
		$finishes = afoideli_moodboards_finishes( $product );
		$groups   = array();
		foreach ( $finishes as $finish ) {
			$groups[ (string) json_encode( $finish['group'] ?? null, JSON_UNESCAPED_UNICODE ) ] = true;
		}
		$gallery = array_values( (array) ( $product['gallery'] ?? array() ) );
		$model   = (string) ( $product['name'] ?? $pid );
		if ( array() === $finishes ) {
			// A product offered in no finish is one article: its own photograph, where it is photographed alone, is its
			// choice (a wall panel, a mixer body). A photograph in a setting stays the product page's.
			$image = 'isolated' === ( $product['imageMode'] ?? '' ) ? afoideli_moodboards_picture( $product['media']['card'] ?? null, $lang, trim( $brand_name . ' ' . $model ) ) : null;
			if ( null === $image ) {
				continue;
			}
			$type   = $surface ? 'tile-sample' : 'isolated-product';
			$single = afoideli_moodboards_configuration( $product, array( 'id' => '' ), 1 );
			$codes  = array_values( array_filter( (array) ( $product['formats'][0]['codes'] ?? array() ), 'is_string' ) );
			$config = '' === $single ? '' : ( 1 === count( (array) ( $product['formats'] ?? array() ) ) && 1 === count( $codes ) ? $codes[0] : null );
			$exact  = null !== $config;
			$add(
				array(
					'id'        => 'p:' . $pid,
					'label'     => $model,
					'labels'    => array( $model ),
					'model'     => $surface ? null : $model,
					'_type'     => afoideli_moodboards_text( $product['type'] ?? '', $lang ),
					'_names'    => array( afoideli_moodboards_text( $product['type'] ?? '', $lang ), $name ),
					'component' => null,
					'image'     => $image,
					'type'      => $type,
					'labelled'  => false,
					'exact'     => $exact,
					'ref'       => $exact ? afoideli_moodboards_ref( $product, null, (string) $config, $lang ) : null,
					'internal'  => array(
						'source'    => afoideli_moodboards_source( $product ),
						'products'  => array( $pid ),
						'finishes'  => array(),
						'component' => null,
						'config'    => $exact ? ( '' !== $config ? $config : $pid ) : null,
					),
				),
				$pid . '|' . $image['src']
			);
			continue;
		}
		foreach ( $finishes as $finish ) {
			$label = afoideli_moodboards_text( $finish['name'] ?? '', $words );
			$alt   = trim( $brand_name . ' ' . $model . ' · ' . $label );
			$image = null;
			$type  = '';
			if ( isset( $finish['image'] ) && is_int( $finish['image'] ) ) {
				// The photograph the record names for this finish of this product: never another product's.
				$image = afoideli_moodboards_picture( $gallery[ $finish['image'] ] ?? null, $lang, $alt );
				if ( null !== $image ) {
					$type = 'isolated' === ( $product['imageMode'] ?? '' ) ? ( $surface ? 'tile-sample' : 'isolated-product' ) : 'detail';
				}
			}
			if ( null === $image ) {
				$image = afoideli_moodboards_picture( $finish['swatch'] ?? null, $lang, $alt );
				$type  = $surface ? 'tile-sample' : 'chip';
			}
			if ( null === $image ) {
				$unmapped[] = $pid . '/' . $finish['id'];
				continue;
			}
			$config = afoideli_moodboards_configuration( $product, $finish, count( $groups ) );
			$exact  = null !== $config;
			$ref    = $exact ? afoideli_moodboards_ref( $product, (string) $finish['id'], (string) $config, $lang ) : null;
			// A family whose page saves its own selections decides (D-164), inside WordPress: a sanitary product's finish
			// alone is the product its page saves where the piece is one part, and a part of it where it has several.
			$page = function_exists( 'afoideli_moodboards_page_selection' ) && function_exists( 'apply_filters' ) ? afoideli_moodboards_page_selection( $product, array( array( null, (string) $finish['id'] ) ), $lang ) : null;
			if ( is_array( $page ) ) {
				$exact  = ! $page['partial'] && 1 === $page['palettes'];
				$ref    = $exact ? afoideli_moodboards_page_ref( $product, $page, $lang, (string) $finish['id'] ) : null;
				$config = $exact ? '' : null;
			}
			$add(
				array(
					'id'        => 'p:' . $pid . ':' . $finish['id'],
					'label'     => $label,
					'labels'    => afoideli_moodboards_texts( $finish['name'] ?? '' ),
					// A surface's product name holds its size: the picker names its finish alone (the saved item names both).
					'model'     => $surface ? null : $model,
					'_type'     => afoideli_moodboards_text( $product['type'] ?? '', $lang ),
					'_names'    => array( $colour_names[ $finish['id'] ] ?? '', $name ),
					'component' => isset( $finish['group'] ) ? afoideli_moodboards_text( $finish['group'], $lang ) : null,
					'image'     => $image,
					'type'      => $type,
					'labelled'  => AFOIDELI_MOODBOARDS_TYPES[ $type ]['labelled'],
					'exact'     => $exact,
					'ref'       => $ref,
					'internal'  => array(
						'source'    => afoideli_moodboards_source( $product ),
						'products'  => array( $pid ),
						'finishes'  => array( (string) $finish['id'] ),
						'component' => isset( $finish['group'] ) ? afoideli_moodboards_text( $finish['group'], 'en' ) : null,
						'config'    => $exact ? ( '' !== $config ? $config : $pid . ':' . $finish['id'] ) : null,
					),
				),
				$surface ? $image['src'] : $pid . '|' . $image['src']
			);
		}
	}

	// The collection's colours that no product's choice shows: visual references of the range.
	$covered = array();
	$shown   = array();
	foreach ( $choices as $choice ) {
		$shown[ $choice['image']['src'] ] = true;
		foreach ( $choice['internal']['finishes'] as $finish ) {
			$covered[ $finish ] = true;
		}
	}
	$surface = in_array( $category, AFOIDELI_MOODBOARDS_SURFACES, true );
	foreach ( (array) ( $collection['colours'] ?? array() ) as $colour ) {
		if ( ! is_array( $colour ) || 'documented' !== ( $colour['status'] ?? '' ) || ! is_string( $colour['id'] ?? null ) ) {
			continue;
		}
		$label = afoideli_moodboards_text( $colour['name'] ?? '', $words );
		$image = afoideli_moodboards_picture( $colour['swatch'] ?? null, $lang, trim( $brand_name . ' ' . $name . ' · ' . $label ) );
		if ( null === $image ) {
			if ( ! isset( $covered[ $colour['id'] ] ) ) {
				$unmapped[] = $uid . '/' . $colour['id'];
			}
			continue;
		}
		if ( isset( $shown[ $image['src'] ] ) || isset( $by_src[ $image['src'] ] ) ) {
			continue;
		}
		$add(
			array(
				'id'        => 'c:' . $colour['id'],
				'label'     => $label,
				'labels'    => afoideli_moodboards_texts( $colour['name'] ?? '' ),
				'model'     => null,
				'component' => isset( $colour['group'] ) ? afoideli_moodboards_text( $colour['group'], $lang ) : null,
				'image'     => $image,
				'type'      => $surface ? 'tile-sample' : 'chip',
				'labelled'  => false,
				'exact'     => false,
				'ref'       => null,
				'internal'  => array(
					'source'    => afoideli_moodboards_source( $collection ),
					'products'  => array(),
					'finishes'  => array( (string) $colour['id'] ),
					'component' => isset( $colour['group'] ) ? afoideli_moodboards_text( $colour['group'], 'en' ) : null,
					'config'    => null,
				),
			),
			$image['src']
		);
	}

	// A surface's field samples first: the collection's own colour samples, in its order, before decors and mosaics, so
	// that a search or a card opens on the material itself (the order is stored; the ids do not change).
	if ( $surface ) {
		$field = array();
		foreach ( (array) ( $collection['colours'] ?? array() ) as $at => $colour ) {
			if ( is_array( $colour ) && is_string( $colour['swatch'] ?? null ) && ! isset( $field[ $colour['swatch'] ] ) ) {
				$field[ $colour['swatch'] ] = $at;
			}
		}
		$order = array();
		foreach ( $choices as $i => $choice ) {
			$order[ $i ] = isset( $field[ $choice['image']['src'] ] ) ? $field[ $choice['image']['src'] ] : 100000 + $i;
		}
		uksort( $choices, static fn( $a, $b ) => $order[ $a ] <=> $order[ $b ] );
		$choices = array_values( $choices );
	}

	// What a visitor reads holds no size and no article code (the owner's rule): the model falls back to the product's
	// type; a finish named only by a size or a code takes the colour or the collection name its record holds.
	$renamed = array();
	foreach ( $choices as $i => $choice ) {
		$model = null === $choice['model'] ? null : afoideli_moodboards_clean( (string) $choice['model'] );
		if ( '' === $model ) {
			$model = afoideli_moodboards_clean( (string) ( $choice['_type'] ?? '' ) );
		}
		$label = afoideli_moodboards_clean( (string) $choice['label'] );
		if ( '' === $label ) {
			foreach ( (array) ( $choice['_names'] ?? array( $name ) ) as $other ) {
				$other = afoideli_moodboards_clean( (string) $other );
				if ( '' !== $other && '' === $label ) {
					$label = $other;
				}
			}
			$renamed[] = $choice['id'];
		}
		$component = null === $choice['component'] ? null : afoideli_moodboards_clean( (string) $choice['component'] );
		$alt       = afoideli_moodboards_clean( (string) $choice['image']['alt'] );
		$choices[ $i ]['model']        = '' === (string) $model ? null : $model;
		$choices[ $i ]['label']        = $label;
		$choices[ $i ]['component']    = '' === (string) $component ? null : $component;
		$choices[ $i ]['image']['alt'] = '' !== $alt ? $alt : afoideli_moodboards_clean( trim( $brand_name . ' ' . $name . ' · ' . $label ) );
		unset( $choices[ $i ]['_type'], $choices[ $i ]['_names'] );
	}

	$cover = afoideli_moodboards_picture( $collection['media']['card'] ?? null, $lang, trim( $brand_name . ' ' . $name ) );
	if ( null !== $cover ) {
		$cover['alt']      = afoideli_moodboards_clean( $cover['alt'] );
		$cover['type']     = 'collection-photo';
		$cover['labelled'] = true;
	}
	$exact = count( array_filter( array_column( $choices, 'exact' ) ) );

	// The entry's default choice (D-166): a tile collection's first choice, its field tile's sample edge to edge; for
	// every other collection its labelled collection photograph, where it has one. One that has none keeps its first
	// choice and is reported (`default_no_photo`): a photograph is never borrowed.
	$tiles   = AFOIDELI_MOODBOARDS_TILES === $category;
	$default = array() === $choices ? ( null !== $cover ? 'cover' : null ) : ( ! $tiles && null !== $cover ? 'cover' : (string) $choices[0]['id'] );

	// The words that find the entry, in both languages: its name, its maker, its categories and looks.
	$words = array( $name, $brand_name );
	foreach ( array_merge( $cats, $looks ) as $id ) {
		foreach ( (array) ( $categories[ $id ] ?? array() ) as $text ) {
			$words[] = (string) $text;
		}
	}
	foreach ( $choices as $i => $choice ) {
		$choices[ $i ]['hay'] = afoideli_moodboards_fold( implode( ' ', array_merge( $choice['labels'], array( (string) $choice['model'], (string) $choice['component'], $name, $brand_name ) ) ) );
		unset( $choices[ $i ]['labels'] );
	}

	return array(
		'entry'   => array(
			'uid'        => $uid,
			'brand'      => (string) ( $brand['id'] ?? '' ),
			'categories' => $cats,
			'looks'      => $looks,
			'hay'        => afoideli_moodboards_fold( implode( ' ', $words ) ),
			'card'       => array(
				'id'         => $uid,
				'name'       => $name,
				'brand'      => (string) ( $brand['id'] ?? '' ),
				'brandName'  => $brand_name,
				'href'       => ( 'en' === $lang ? '/en' : '' ) . '/collections/' . (string) ( $collection['slug'] ?? $uid ),
				'cover'      => $cover,
				'categories' => $labels( $cats ),
				'looks'      => $labels( $looks ),
				'choices'    => count( $choices ),
				'exact'      => $exact,
				'photoOnly'  => array() === $choices,
				'default'    => $default,
			),
		),
		'choices' => $choices,
		'report'  => array(
			'choices'       => count( $choices ),
			'exact'         => $exact,
			'photo_only'    => array() === $choices,
			'missing_photo' => null === $cover,
			'default_no_photo' => ! $tiles && null === $cover && array() !== $choices,
			'unmapped'      => $unmapped,
			'special'       => $special,
			'renamed'       => $renamed,
		),
	);
}

/**
 * The order of the index: by maker, then by name, then by id, as the folded names compare.
 *
 * @param array[] $derived Results of afoideli_moodboards_derive().
 * @return array[]
 */
function afoideli_moodboards_sort( array $derived ): array {
	usort(
		$derived,
		static function ( $a, $b ) {
			$ka = array( afoideli_moodboards_fold( $a['entry']['card']['brandName'] ), afoideli_moodboards_fold( $a['entry']['card']['name'] ), $a['entry']['uid'] );
			$kb = array( afoideli_moodboards_fold( $b['entry']['card']['brandName'] ), afoideli_moodboards_fold( $b['entry']['card']['name'] ), $b['entry']['uid'] );
			return $ka <=> $kb;
		}
	);
	return $derived;
}

/**
 * Compares the collections shown under the brands with the index's ids in each language: the check of every build.
 *
 * @param array<string, string[]> $shown   lang → ids of the collections shown under a brand.
 * @param array<string, string[]> $indexed lang → ids of the index's entries, as written (duplicates kept).
 * @return array<string, array{missing: string[], duplicates: string[], extra: string[]}>
 */
function afoideli_moodboards_compare( array $shown, array $indexed ): array {
	$out = array();
	foreach ( array_unique( array_merge( array_keys( $shown ), array_keys( $indexed ) ) ) as $lang ) {
		$want   = array_values( array_unique( $shown[ $lang ] ?? array() ) );
		$have   = $indexed[ $lang ] ?? array();
		$counts = array_count_values( $have );
		$dupes  = array_keys( array_filter( $counts, static fn( $n ) => $n > 1 ) );
		$miss   = array_values( array_diff( $want, $have ) );
		$extra  = array_values( array_diff( array_keys( $counts ), $want ) );
		sort( $miss );
		sort( $dupes );
		sort( $extra );
		$out[ $lang ] = array(
			'missing'    => $miss,
			'duplicates' => $dupes,
			'extra'      => $extra,
		);
	}
	ksort( $out );
	return $out;
}
