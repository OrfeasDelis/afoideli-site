<?php
/**
 * The listing mapping of the catalogue category pages (docs/locks/catalogue-category.md, D-216): one page family for
 * every category that has no listing of its own, natural materials, parquet, shading, accessories, wall panels,
 * radiators, wellness, mirrors and kitchens. Each category is one `sub` of the family, named by its id, and holds two
 * lists: its collections, in the listings' order, and its products. A sub-category that a collection names is a page too,
 * `<category>-<sub>`.
 *
 * The same tables hold, under each collection's id, that collection's products in every category. A product's page
 * reads from there the other products of its collection, and never a record (D-103, inc/browse.php of the theme).
 *
 * Pure functions on a record's JSON: tests/php/catalogue-category.test.php runs them without WordPress.
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'AFOIDELI_LISTING_TEST' ) ) {
	exit;
}

/** The categories this family draws: ids of content/taxonomy/categories.json. The others have a listing of their own. */
const AFOIDELI_LCAT_CATEGORIES = array( 'natural-materials', 'parquet', 'shading', 'accessories', 'wall-panels', 'radiators', 'wellness', 'mirrors', 'kitchens' );

/** The most colours a collection's card holds: what its category shows where it has no products to list. */
const AFOIDELI_LCAT_COLOURS = 24;

/**
 * The categories browsed as the tiles are, by the use of a piece (D-229): its groups, in their order, each with its key,
 * its words, and the product types it holds. This one list makes the menu's fold, the page's line, the filter of types
 * and what is marked as current; the keys are the address's and the same in both languages.
 *
 * A type is known by `words`, read in the maker's type line in English; the first that matches holds, in the order below, so
 * that a toothbrush cup is no brush and a handle for a shower box no box. A type that none knows stays under «Όλα» and the
 * import names it for editorial review (afoideli_lcat_review()). The maker's own words stay on the card.
 */
const AFOIDELI_LCAT_LINES = array(
	'accessories' => array(
		'basin'   => array(
			'el'    => 'Νιπτήρας',
			'en'    => 'Basin',
			'kinds' => array(
				'dispensers' => array( 'el' => 'Δοχεία κρεμοσάπουνου', 'en' => 'Soap dispensers', 'words' => 'soap.*dispenser|dispenser.*soap' ),
				'dishes'     => array( 'el' => 'Σαπουνοθήκες', 'en' => 'Soap dishes', 'words' => 'soap' ),
				'cups'       => array( 'el' => 'Ποτήρια και θήκες', 'en' => 'Cups and holders', 'words' => 'tumbler|tooth.?brush|\bcups?\b' ),
			),
		),
		'towels'  => array(
			'el'    => 'Πετσετοθήκες',
			'en'    => 'Towel holders',
			'kinds' => array(
				'rails' => array( 'el' => 'Πετσετοθήκες', 'en' => 'Towel holders', 'words' => '(?<!paper )towel(?! hook)' ),
			),
		),
		'hooks'   => array(
			'el'    => 'Άγκιστρα',
			'en'    => 'Hooks',
			'kinds' => array(
				'hooks' => array( 'el' => 'Άγκιστρα', 'en' => 'Hooks', 'words' => '\bhooks?\b' ),
			),
		),
		'wc'      => array(
			'el'    => 'WC',
			'en'    => 'WC',
			'kinds' => array(
				'paper'   => array( 'el' => 'Χαρτοθήκες', 'en' => 'Toilet roll holders', 'words' => 'toilet.?(?:paper|roll)|paper holder' ),
				'brushes' => array( 'el' => 'Πιγκάλ', 'en' => 'Toilet brushes', 'words' => 'brush' ),
				'plates'  => array( 'el' => 'Πλακέτες καζανακίου', 'en' => 'Flush plates', 'words' => 'flush.?plate' ),
			),
		),
		'storage' => array(
			'el'    => 'Οργάνωση',
			'en'    => 'Storage',
			'kinds' => array(
				'trays'      => array( 'el' => 'Δίσκοι', 'en' => 'Trays', 'words' => '\btrays?\b' ),
				'containers' => array( 'el' => 'Δοχεία και θήκες', 'en' => 'Boxes and containers', 'words' => 'container|kleenex|tissue|(?<!shower )\bbox' ),
				'bins'       => array( 'el' => 'Κάδοι', 'en' => 'Bins', 'words' => '\bbins?\b|trash|waste.?basket' ),
			),
		),
		'handles' => array(
			'el'    => 'Χειρολαβές ντους',
			'en'    => 'Shower handles',
			'kinds' => array(
				'handles' => array( 'el' => 'Χειρολαβές ντους', 'en' => 'Shower handles', 'words' => 'handle' ),
			),
		),
		'wastes'  => array(
			'el'    => 'Βαλβίδες και σιφώνια',
			'en'    => 'Wastes and traps',
			'kinds' => array(
				'wastes' => array( 'el' => 'Βαλβίδες', 'en' => 'Wastes', 'words' => '\bwastes?\b' ),
				'traps'  => array( 'el' => 'Σιφώνια', 'en' => 'Traps', 'words' => '\btraps?\b' ),
			),
		),
	),
);

/**
 * What an earlier address of such a page called a group (`?line=`, D-216), in either language, and the group and type it
 * means now. The groups' and the types' own words are understood without being here.
 */
const AFOIDELI_LCAT_LINE_ALIASES = array(
	'accessories' => array(
		'paper'         => array( 'wc', 'paper' ),
		'Χαρτοθήκες'    => array( 'wc', 'paper' ),
		'Paper holders' => array( 'wc', 'paper' ),
		'Πετσέτες'      => array( 'towels', '' ),
		'Towels'        => array( 'towels', '' ),
		'Basin area'    => array( 'basin', '' ),
		'Λεκάνη'        => array( 'wc', '' ),
	),
);

/**
 * The colours and finishes such a page is filtered by, in the filter's order (D-229): the taps' metals and the shared
 * colours where their meaning fits (inc/listing/groups.php), under this category's own words, and the four its makers add.
 * `metal` and `colour` name the shared family; `words` a maker's own.
 */
const AFOIDELI_LCAT_FINISHES = array(
	'chrome' => array( 'el' => 'Χρώμιο', 'en' => 'Chrome', 'metal' => 'chrome' ),
	'steel'  => array( 'el' => 'Ανοξείδωτο', 'en' => 'Stainless steel', 'metal' => 'steel' ),
	'nickel' => array( 'el' => 'Νίκελ, πλατίνα', 'en' => 'Nickel, platinum', 'metal' => 'nickel' ),
	'gold'   => array( 'el' => 'Χρυσό', 'en' => 'Gold', 'metal' => 'gold' ),
	'copper' => array( 'el' => 'Χαλκός', 'en' => 'Copper', 'metal' => 'copper' ),
	'brown'  => array( 'el' => 'Καφέ', 'en' => 'Brown', 'metal' => 'bronze', 'colour' => 'brown' ),
	'black'  => array( 'el' => 'Μαύρο', 'en' => 'Black', 'metal' => 'black' ),
	'white'  => array( 'el' => 'Λευκό', 'en' => 'White', 'metal' => 'white' ),
	'beige'  => array( 'el' => 'Μπεζ', 'en' => 'Beige', 'colour' => 'beige' ),
	'grey'   => array( 'el' => 'Ανθρακί', 'en' => 'Anthracite', 'words' => '\banthracite\b', 'dot' => '#56585c' ),
	'clear'  => array( 'el' => 'Διάφανο', 'en' => 'Clear', 'words' => '\bclear\b|transparent', 'dot' => 'transparent' ),
	'blue'   => array( 'el' => 'Μπλε', 'en' => 'Blue', 'colour' => 'blue' ),
	'green'  => array( 'el' => 'Πράσινο', 'en' => 'Green', 'colour' => 'green' ),
	'pink'   => array( 'el' => 'Ροζ', 'en' => 'Pink', 'colour' => 'pink' ),
	'purple' => array( 'el' => 'Μωβ', 'en' => 'Purple', 'colour' => 'purple' ),
	'red'    => array( 'el' => 'Μπορντό', 'en' => 'Burgundy', 'words' => '\bburgundy\b|\bbordeaux\b', 'dot' => '#802d3b' ),
	'amber'  => array( 'el' => 'Κεχριμπαρί', 'en' => 'Amber', 'words' => '\bamber\b', 'dot' => '#c18836' ),
);

/**
 * General kinds for the radiators, whose makers print a type of their own for nearly every piece: a word of the
 * type line in English, and the kind it is shown under. The first that matches holds. Within a collection the products
 * stand in the order of these kinds, an accessory's in that of its groups. Other categories print few
 * types, and their own words are the choices.
 */
const AFOIDELI_LCAT_KINDS = array(
	'radiators'   => array(
		array( '/radiator/u', 'radiators', 'Σώματα', 'Radiators' ),
		array( '/shelf/u', 'shelves', 'Ράφια', 'Shelves' ),
		array( '/towel/u', 'towels', 'Κρεμάστρες πετσετών', 'Towel rails' ),
		array( '/thermostat/u', 'thermostats', 'Θερμοστάτες', 'Thermostats' ),
	),
);

/** The categories whose collections are chosen by colour (D-217): their cards carry what the colours are compared and ordered by (D-223). */
const AFOIDELI_LCAT_BY_COLOUR = array( 'natural-materials', 'parquet' );

/**
 * The categories chosen by mix (D-224): every colour is listed, with a picture or without, and any two are compared, of one
 * collection or of two.
 */
const AFOIDELI_LCAT_BY_MIX = array( 'natural-materials' );

/** The categories whose families are their makers (D-227): the category shows its makers, `/categories/<category>/<maker>/` the collections. */
const AFOIDELI_LCAT_BY_MAKER = array( 'parquet' );

/**
 * The categories whose collections are chosen by model and finish (D-228): the category shows its collections alone, on the
 * tiles' cards, a card holds each documented variant, and the filters ask for one variant that has every choice.
 */
const AFOIDELI_LCAT_BY_MODEL = array( 'shading' );

/**
 * The categories listed by collection and by model under kinds of their own (D-233): the kinds and the filters are
 * AFOIDELI_LISTING_PIECES and AFOIDELI_LISTING_MIRRORS, a model's rows its documented versions, a collection's rows those of its models.
 */
const AFOIDELI_LCAT_BY_KIND = array( 'mirrors' );

/** The most variants such a card holds, and so the most it is filtered by. */
const AFOIDELI_LCAT_VARIANTS = 96;

/** The most colours the card of such a collection holds: all of the longest range by far, bounded all the same. */
const AFOIDELI_LCAT_MIXES = 96;

/** The narrowest photograph, in pixels, that opens a category as a room (D-221, D-223). */
const AFOIDELI_LCAT_ROOM = 1200;

/** The categories whose makers name a product by its code: such a card leads with the type, the code after it. */
const AFOIDELI_LCAT_CODED = array( 'accessories', 'taps' );

/**
 * What every projection needs of the whole catalogue, read once: the makers' names, and each collection's name,
 * address, category and number of products.
 *
 * @param object $source The builder's source.
 * @param string $family The family.
 */
function afoideli_lcat_prepare( $source, string $family ): array {
	$context = array(
		'family'      => $family,
		'brands'      => array(),
		'collections' => array(),
		'open'        => array(),
	);
	foreach ( $source->records( 'brand' ) as $uid => $record ) {
		$context['brands'][ $uid ] = is_string( $record['name'] ?? null ) && '' !== $record['name'] ? $record['name'] : (string) $uid;
	}
	$modelled = array();
	foreach ( $source->records( 'collection' ) as $uid => $record ) {
		$context['collections'][ $uid ] = array(
			'name'     => (string) ( $record['name'] ?? '' ),
			'category' => (string) ( $record['category'] ?? '' ),
			'sub'      => $record['sub'] ?? null,
			'products' => array(),
			'uses'     => array(),
			'models'   => array(),
			'mirrors'  => array(),
		);
		if ( array() !== array_intersect( afoideli_listing_categories( $record ), AFOIDELI_LCAT_BY_MODEL ) ) {
			$modelled[ $uid ] = true;
		}
		$context['open'] += afoideli_lcat_open_widths( $record );
	}
	foreach ( $source->records( 'product' ) as $uid => $record ) {
		$set = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
		if ( in_array( $record['category'] ?? $context['collections'][ $set ]['category'] ?? '', AFOIDELI_LCAT_BY_KIND, true ) ) {
			$context['open'] += afoideli_lcat_open_widths( $record );
			foreach ( isset( $context['collections'][ $set ] ) ? $source->langs() : array() as $lang ) {
				if ( $source->published( 'product', (string) $uid, $lang ) ) {
					$context['collections'][ $set ]['mirrors'][ $lang ][] = array_intersect_key( $record, array( 'mirror' => true ) );
				}
			}
		}
		foreach ( $source->langs() as $lang ) {
			if ( isset( $context['collections'][ $set ] ) && $source->published( 'product', (string) $uid, $lang ) ) {
				$context['collections'][ $set ]['products'][ $lang ] = ( $context['collections'][ $set ]['products'][ $lang ] ?? 0 ) + 1;
				if ( isset( $modelled[ $set ] ) ) {
					$context['collections'][ $set ]['models'][ $lang ][] = afoideli_lcat_model( $record, $lang );
				}
				if ( ( $record['category'] ?? $context['collections'][ $set ]['category'] ) === $context['collections'][ $set ]['category'] ) {
					foreach ( afoideli_lcat_uses( $record, null ) as $use ) {
						$context['collections'][ $set ]['uses'][ $lang ][ $use ] = true;
					}
				}
			}
		}
	}
	return $context;
}

/**
 * The groups of widths whose plain words («51–70 cm») would leave a documented width out: one between two whole centimetres.
 *
 * @param array $record A record.
 * @return array<string, true>
 */
function afoideli_lcat_open_widths( array $record ): array {
	$open = array();
	foreach ( isset( $record['mirror'] ) ? afoideli_listing_mirror_versions( $record ) : array() as $version ) {
		$mm = afoideli_listing_mirror_mm( $version['size'] ?? null );
		if ( null !== $mm && ( ( $mm > 500 && $mm < 510 ) || ( $mm > 700 && $mm < 710 ) ) ) {
			$open[ afoideli_listing_mirror_band( $mm ) ] = true;
		}
	}
	return $open;
}

/**
 * The rows a mirror is filtered by (D-233): one for each documented version, with its kind, maker and collection, so that
 * every choice is met by one version of one model. A trait its maker does not state is in no row.
 *
 * @param array  $record  A record with its `mirror`, or without.
 * @param array  $always  What every row holds: `maker`, `set`.
 * @param string $lang    "el" or "en".
 * @param array  $context afoideli_lcat_prepare().
 * @return array<int, array>
 */
function afoideli_lcat_mirror_rows( array $record, array $always, string $lang, array $context ): array {
	$kind = afoideli_listing_mirror_kind( $record );
	if ( '' !== $kind ) {
		$always['line'] = array( array( $kind, AFOIDELI_LISTING_PIECES['mirrors'][ $kind ][ $lang ], $kind ) );
	}
	$rows = array();
	foreach ( afoideli_listing_mirror_versions( $record ) as $version ) {
		$row = $always;
		$mm  = afoideli_listing_mirror_mm( $version['size'] ?? null );
		if ( null !== $mm ) {
			$version['width'] = afoideli_listing_mirror_band( $mm );
		}
		foreach ( AFOIDELI_LISTING_MIRRORS as $facet => $groups ) {
			foreach ( (array) ( $version[ $facet ] ?? array() ) as $key ) {
				if ( isset( $groups[ $key ] ) ) {
					$words           = 'width' === $facet && isset( $context['open'][ $key ] ) ? $groups[ $key ]['open'] : $groups[ $key ];
					$row[ $facet ][] = array( $key, $words[ $lang ], $key );
				}
			}
		}
		$rows[] = $row;
	}
	return $rows;
}

/**
 * The widths a mirror is made in, as a line of its card: «40 cm», «Ø 90 cm», «60, 80 cm», or the first and last of many.
 *
 * @param array  $record A record.
 * @param string $lang   "el" or "en".
 */
function afoideli_lcat_mirror_width( array $record, string $lang ): string {
	$sizes = array();
	foreach ( afoideli_listing_mirror_versions( $record ) as $version ) {
		$mm = afoideli_listing_mirror_mm( $version['size'] ?? null );
		if ( null !== $mm ) {
			$sizes[ ( 'diameter' === $version['size']['of'] ? 'Ø ' : '' ) . '|' . $version['size']['unit'] ][ (string) $mm ] = $version['size']['value'];
		}
	}
	$texts = array();
	foreach ( $sizes as $key => $values ) {
		list( $sign, $unit ) = explode( '|', $key );
		ksort( $values, SORT_NUMERIC );
		$values  = array_map( static fn( $value ) => 'el' === $lang ? str_replace( '.', ',', (string) $value ) : (string) $value, array_values( $values ) );
		$texts[] = str_replace( ' ', "\u{00A0}", $sign ) . ( count( $values ) > 3 ? $values[0] . '–' . end( $values ) : implode( ', ', $values ) ) . "\u{00A0}" . $unit;
	}
	return implode( ' · ', $texts );
}

/**
 * A record's card picture where its rights are cleared and it is described; else the empty one, for the dotted frame.
 *
 * @param array  $record A record.
 * @param string $lang   "el" or "en".
 */
function afoideli_lcat_cleared( array $record, string $lang ): array {
	$card = $record['media']['card'] ?? null;
	return afoideli_listing_picture( is_array( $card ) && 'cleared' === ( $card['rights'] ?? '' ) ? $record : array(), $lang );
}

/**
 * A module as its collection's card holds it (D-228): its name and each variant the record documents, one finish in one
 * size with the code printed for the two. A finish the maker does not offer is left out; so is one with no code in a row
 * that has codes. Where no row is printed the size is the key facts' own. The picture is the finish's in this product's
 * gallery: two modules may share a swatch, never a photograph.
 *
 * @param array  $record A product.
 * @param string $lang   "el" or "en".
 * @return array{order: int|float|null, name: string, id: string, variants: array}
 */
function afoideli_lcat_model( array $record, string $lang ): array {
	$facts = afoideli_listing_facts( $record );
	$rows  = array_values( array_filter( is_array( $record['formats'] ?? null ) ? $record['formats'] : array(), 'is_array' ) );
	$rows  = array() !== $rows ? $rows : array( array( 'format' => $facts['nominal size'] ?? $facts['size'] ?? '' ) );
	$found = array();
	foreach ( $rows as $row ) {
		$codes = array_filter( is_array( $row['codes'] ?? null ) ? $row['codes'] : array(), static fn( $code ) => is_string( $code ) && '' !== $code );
		$size  = afoideli_listing_module( afoideli_listing_text( $row['format'] ?? '', $lang ), $lang );
		foreach ( is_array( $record['finishes'] ?? null ) ? $record['finishes'] : array() as $finish ) {
			if ( ! is_array( $finish ) || ! is_string( $finish['id'] ?? null ) || 'unavailable' === ( $finish['status'] ?? '' ) || true === ( $finish['separate'] ?? null ) ) {
				continue;
			}
			$code = (string) ( $codes[ $finish['id'] ] ?? '' );
			if ( array() !== $codes && '' === $code ) {
				continue;
			}
			$photo   = is_int( $finish['image'] ?? null ) ? ( $record['gallery'][ $finish['image'] ] ?? null ) : null;
			$found[] = array(
				'model'   => afoideli_listing_text( $record['name'] ?? '', $lang ),
				'colour'  => array( trim( (string) preg_replace( '/[^\p{L}\p{N}]+/u', '-', afoideli_listing_value_key( afoideli_listing_text( $finish['name'] ?? '', 'en' ) ) ), '-' ), afoideli_listing_text( $finish['name'] ?? '', $lang ) ),
				'size'    => $size,
				'code'    => $code,
				'query'   => '' !== $code ? 'cod=' . rawurlencode( $code ) : 'dec=' . rawurlencode( (string) $record['id'] ) . '&fin=' . rawurlencode( $finish['id'] ),
				'picture' => is_array( $photo ) && 'cleared' === ( $photo['rights'] ?? '' ) ? afoideli_listing_picture( array( 'media' => array( 'card' => $photo ) ), $lang ) : null,
			);
		}
	}
	return array(
		'order'    => is_int( $record['order'] ?? null ) || is_float( $record['order'] ?? null ) ? $record['order'] : null,
		'name'     => afoideli_listing_text( $record['name'] ?? '', $lang ),
		'id'       => (string) $record['id'],
		'variants' => $found,
	);
}

/**
 * The variants of a card in its models' order, bounded.
 *
 * @param array  $models afoideli_lcat_model() of each product.
 * @param string $lang   "el" or "en".
 * @return array
 */
function afoideli_lcat_variants( array $models, string $lang ): array {
	usort(
		$models,
		static fn( $a, $b ) => ( ( null === $a['order'] ) <=> ( null === $b['order'] ) ) ?: ( $a['order'] <=> $b['order'] ) ?: afoideli_listing_compare( $a['name'], $b['name'], $lang ) ?: strcmp( $a['id'], $b['id'] )
	);
	return array_slice( array_merge( array(), ...array_column( $models, 'variants' ) ), 0, AFOIDELI_LCAT_VARIANTS );
}

/**
 * The first variant of a card that has one of the colours and one of the sizes asked for: the one that made the filter
 * keep the card, so that the card opens on it. The first of all where nothing is asked; null where none matches.
 *
 * @param array    $variants Of the card.
 * @param string[] $colours  Colour keys, or none.
 * @param string[] $sizes    Size keys, or none.
 */
function afoideli_lcat_match( array $variants, array $colours, array $sizes ): ?array {
	foreach ( $variants as $variant ) {
		if ( ( array() === $colours || in_array( $variant['colour'][0], $colours, true ) ) && ( array() === $sizes || in_array( $variant['size'][0] ?? '', $sizes, true ) ) ) {
			return $variant;
		}
	}
	return null;
}

/**
 * The sub-categories a product stands on: its own `subs` (a cabin that is a sauna and a hammam has both, D-223), else
 * its collection's `sub`.
 *
 * @param array $record A product.
 * @param mixed $sub    Its collection's `sub`.
 * @return string[]
 */
function afoideli_lcat_uses( array $record, $sub ): array {
	$own = is_array( $record['subs'] ?? null ) ? array_filter( $record['subs'], static fn( $id ) => is_string( $id ) && '' !== $id ) : array();
	return array() !== $own ? array_values( array_unique( $own ) ) : ( is_string( $sub ) && '' !== $sub ? array( $sub ) : array() );
}

/**
 * The pages of the family a record stands on: its category, and each of its sub-categories.
 *
 * @param string   $category A category.
 * @param string[] $uses     Its sub-categories.
 * @return string[]
 */
function afoideli_lcat_subs( string $category, array $uses ): array {
	if ( ! in_array( $category, AFOIDELI_LCAT_CATEGORIES, true ) ) {
		return array();
	}
	return array_merge( array( $category ), array_map( static fn( $use ) => $category . '-' . $use, array_values( array_unique( $uses ) ) ) );
}

/**
 * What a collection's technical table measures of each colour: each row with the value of each colour, joined by the
 * colour's own code and name in the column's heading and never by its place. A heading that is no colour (the requirement)
 * is not here. Null unless a colour has a column of its own, named by one heading alone.
 *
 * @param array  $record  A collection.
 * @param array  $colours The colours of its card.
 * @param string $lang    "el" or "en".
 * @return array|null { columns: string[] (colour ids), rows: [ { key, label, norm, values: { id: text } } ] }; `key` is the
 *                    property's English label, the same in both languages.
 */
function afoideli_lcat_compare( array $record, array $colours, string $lang ): ?array {
	$table = is_array( $record['technical'] ?? null ) ? $record['technical'] : array();
	$heads = is_array( $table['columns'] ?? null ) ? $table['columns'] : array();
	$at    = array();
	foreach ( $colours as $colour ) {
		$key  = afoideli_listing_plain_key( $colour['note'] . ' ' . $colour['name'] );
		$hits = array_keys( array_filter( $heads, static fn( $head ) => afoideli_listing_plain_key( afoideli_listing_text( $head, $lang ) ) === $key ) );
		if ( 1 === count( $hits ) ) {
			$at[ $colour['id'] ] = (int) $hits[0];
		}
	}
	// Two colours of one printed code and name have no column of their own.
	$at = array_filter( $at, static fn( $i ) => 1 === count( array_keys( $at, $i, true ) ) );
	if ( array() === $at ) {
		return null;
	}
	$rows = array();
	foreach ( is_array( $table['rows'] ?? null ) ? $table['rows'] : array() as $row ) {
		$values = is_array( $row['values'] ?? null ) ? array_values( $row['values'] ) : array();
		if ( count( $values ) !== count( $heads ) ) {
			continue; // A row that does not fill its columns says nothing certain of any colour.
		}
		$rows[] = array(
			'key'    => afoideli_listing_plain_key( afoideli_listing_text( $row['label'] ?? '', 'en' ) ),
			'label'  => afoideli_listing_text( $row['label'] ?? '', $lang ),
			'norm'   => afoideli_listing_text( $row['norm'] ?? '', $lang ),
			'values' => array_map( static fn( $i ) => afoideli_listing_text( $values[ $i ], $lang ), $at ),
		);
	}
	return array() === $rows ? null : array(
		'columns' => array_map( 'strval', array_keys( $at ) ),
		'rows'    => $rows,
	);
}

/**
 * The unit of a measured value, its spaces left out and its exponents plain («17,3 cm³/ 50 cm²» → «cm3/50cm2»). Null where the text is no plain number
 * with a unit: a threshold («≥ 5 N/mm²»), a range, a class («R9 - R10 - R11», «A1fl») or nothing.
 *
 * @param string $value A value as printed.
 */
function afoideli_lcat_unit( string $value ): ?string {
	return 1 === preg_match( '/^[0-9]+(?:[.,][0-9]+)*[\s\x{00A0}\x{202F}]*([^\s0-9.,–—\-].*)$/u', trim( $value ), $match ) ? strtr( (string) preg_replace( '/[\s\x{00A0}\x{202F}]+/u', '', $match[1] ), array( '²' => '2', '³' => '3' ) ) : null;
}

/**
 * What two mixes may be compared by (D-224). Of one collection: every row of its table that gives either a value. Of two: a row of the
 * first stays when each table has exactly one row of that property under that printed standard, and both values are a measured number in
 * the same unit. Nothing is converted, filled in or ranked.
 *
 * @param array  $one The first card: `id`, `compare` (afoideli_lcat_compare()).
 * @param string $a   Its colour.
 * @param array  $two The second card.
 * @param string $b   Its colour.
 * @return array<int, array{label: string, norm: string, values: string[]}>
 */
function afoideli_lcat_pair_rows( array $one, string $a, array $two, string $b ): array {
	$first  = $one['compare'] ?? null;
	$second = $two['compare'] ?? null;
	if ( null === $first || null === $second || ! in_array( $a, $first['columns'], true ) || ! in_array( $b, $second['columns'], true ) ) {
		return array();
	}
	$same = $one['id'] === $two['id'];
	$name = static fn( $row ) => $row['key'] . '|' . str_replace( ' ', '', afoideli_listing_value_key( $row['norm'] ) );
	$ours = array_count_values( array_map( $name, $first['rows'] ) );
	$held = array();
	foreach ( $second['rows'] as $row ) {
		$held[ $name( $row ) ][] = $row;
	}
	$rows = array();
	foreach ( $first['rows'] as $row ) {
		$left  = (string) ( $row['values'][ $a ] ?? '' );
		$right = (string) ( $row['values'][ $b ] ?? '' );
		if ( ! $same ) {
			$others = $held[ $name( $row ) ] ?? array();
			if ( '' === $row['key'] || '' === trim( $row['norm'] ) || 1 !== $ours[ $name( $row ) ] || 1 !== count( $others ) ) {
				continue;
			}
			$right = (string) ( $others[0]['values'][ $b ] ?? '' );
			$unit  = afoideli_lcat_unit( $left );
			if ( null === $unit || afoideli_lcat_unit( $right ) !== $unit ) {
				continue;
			}
		} elseif ( '' === $left && '' === $right ) {
			continue;
		}
		$rows[] = array(
			'label'  => $row['label'],
			'norm'   => $row['norm'],
			'values' => array( $left, $right ),
		);
	}
	return $rows;
}

/**
 * Which two mixes an address asks for: each a collection and a colour of it, never a colour's id alone (D-224). `of` is the
 * collection of `a`, and of `b` where `with` names no other; a form sent without script gives a side whole, `<collection>.<colour>`.
 * Without a collection a colour is looked for in all of them, first where both stand together. What the page does not hold, or the
 * same mix twice, falls to the first mix, or to the one that follows the other side's.
 *
 * @param array                 $sets The page's cards, in order: `id`, `colours`.
 * @param array<string, string> $asked of, a, with, b.
 * @return array<int, array{0: string, 1: string}>|null Two of [ collection, colour ]; null where the page holds fewer than two.
 */
function afoideli_lcat_pair( array $sets, array $asked ): ?array {
	$all  = array();
	$held = array();
	foreach ( $sets as $set ) {
		foreach ( $set['colours'] as $colour ) {
			$all[] = array( (string) $set['id'], (string) $colour['id'] );

			$held[ $set['id'] ][ $colour['id'] ] = true;
		}
	}
	if ( count( $all ) < 2 ) {
		return null;
	}
	$whole = static function ( $value, $set ) {
		$parts = explode( '.', (string) $value, 2 );
		return 2 === count( $parts ) ? $parts : array( (string) $set, $parts[0] );
	};
	$a     = $whole( $asked['a'] ?? '', $asked['of'] ?? '' );
	$b     = $whole( $asked['b'] ?? '', '' !== ( $asked['with'] ?? '' ) ? $asked['with'] : ( $asked['of'] ?? '' ) );
	if ( '' === $a[0] && '' === $b[0] ) {
		$both = array_filter( array_keys( $held ), static fn( $id ) => isset( $held[ $id ][ $a[1] ], $held[ $id ][ $b[1] ] ) );
		$a[0] = $b[0] = (string) ( reset( $both ) ?: '' );
	}
	$find = static function ( $side ) use ( $held ) {
		if ( '' === $side[0] && '' !== $side[1] ) {
			foreach ( $held as $id => $own ) {
				if ( isset( $own[ $side[1] ] ) ) {
					return array( (string) $id, $side[1] );
				}
			}
		}
		return isset( $held[ $side[0] ][ $side[1] ] ) ? $side : null;
	};
	$next = static function ( $side ) use ( $all ) {
		$own = array_values( array_filter( $all, static fn( $one ) => $one[0] === $side[0] ) );
		$own = count( $own ) > 1 ? $own : $all;
		return $own[ ( array_search( $side, $own, true ) + 1 ) % count( $own ) ];
	};
	$one = $find( $a );
	$two = $find( $b );
	if ( null === $one ) {
		// A collection named without its colour opens on its own first.
		$own = array_values( array_filter( $all, static fn( $side ) => $side[0] === $a[0] && $side !== $two ) );
		$one = $own[0] ?? array_values( array_filter( $all, static fn( $side ) => $side !== $two ) )[0];
	}
	return array( $one, null === $two || $one === $two ? $next( $one ) : $two );
}

/**
 * The colour a photograph's caption names whole, by its code and its name, or "".
 *
 * @param mixed  $caption The caption.
 * @param array  $colours The colours of the card.
 * @param string $lang    "el" or "en".
 */
function afoideli_lcat_named( $caption, array $colours, string $lang ): string {
	$words = afoideli_listing_plain_key( afoideli_listing_text( $caption ?? '', $lang ) );
	foreach ( '' === $words ? array() : $colours as $colour ) {
		if ( afoideli_listing_plain_key( $colour['note'] . ' ' . $colour['name'] ) === $words ) {
			return (string) $colour['id'];
		}
	}
	return '';
}

/**
 * The articles of a collection by format, grade and colour, as the maker's rows document them: a combination without a
 * code is not there. Null without a code.
 *
 * @param array  $record  A collection.
 * @param array  $colours The colours of its card.
 * @param string $lang    "el" or "en".
 * @return array|null { sizes: [ { id, name, text, thickness } ], grades: [ { id, name } ], codes: { size: { grade: { colour: code } } }, legend }
 */
function afoideli_lcat_formats( array $record, array $colours, string $lang ): ?array {
	$grades = array();
	foreach ( is_array( $record['grades'] ?? null ) ? $record['grades'] : array() as $grade ) {
		$grades[ (string) ( $grade['id'] ?? '' ) ] = afoideli_listing_text( $grade['name'] ?? '', $lang );
	}
	$known = array_flip( array_column( $colours, 'id' ) );
	$sizes = array();
	$codes = array();
	$used  = array();
	foreach ( is_array( $record['formats'] ?? null ) ? $record['formats'] : array() as $rows ) {
		foreach ( is_array( $rows ) ? $rows : array() as $row ) {
			$grade = (string) ( $row['grade'] ?? '' );
			$found = array_filter( array_intersect_key( is_array( $row['codes'] ?? null ) ? $row['codes'] : array(), $known ), static fn( $code ) => is_string( $code ) && '' !== $code );
			if ( ! isset( $grades[ $grade ] ) || array() === $found ) {
				continue;
			}
			$plain = afoideli_listing_text( $row['format'] ?? '', 'en' );
			$text  = afoideli_listing_text( $row['format'] ?? '', $lang );
			$id    = trim( (string) preg_replace( '/[^a-z0-9]+/', '-', strtolower( explode( ':', $plain, 2 )[0] ) ), '-' );
			if ( '' === $id ) {
				continue;
			}
			$sizes[ $id ] = array(
				'id'        => $id,
				'name'      => trim( explode( ':', $text, 2 )[0] ),
				'text'      => trim( explode( ':', $text, 2 )[1] ?? '' ),
				'thickness' => afoideli_listing_text( $row['thickness'] ?? '', $lang ),
			);
			$codes[ $id ][ $grade ] = ( $codes[ $id ][ $grade ] ?? array() ) + $found;
			$used[ $grade ]         = true;
		}
	}
	if ( array() === $sizes ) {
		return null;
	}
	$legend = array();
	foreach ( is_array( $record['formatLegend'] ?? null ) ? $record['formatLegend'] : array() as $note ) {
		$legend[] = array(
			'badge'   => (string) ( $note['badge'] ?? '' ),
			'meaning' => afoideli_listing_text( $note['meaning'] ?? '', $lang ),
		);
	}
	$kept = array();
	foreach ( array_intersect_key( $grades, $used ) as $id => $name ) {
		$kept[] = array(
			'id'   => (string) $id,
			'name' => $name,
		);
	}
	return array(
		'sizes'  => array_values( $sizes ),
		'grades' => $kept,
		'codes'  => $codes,
		'legend' => $legend,
	);
}

/**
 * The photograph that opens a category as a room: a collection's cleared hero, wide enough and lying, that no word of
 * the record says is something else (`view`). Null otherwise.
 *
 * @param array  $record A collection.
 * @param string $lang   "el" or "en".
 */
function afoideli_lcat_room( array $record, string $lang ): ?array {
	$hero = $record['media']['hero'] ?? null;
	if ( ! is_array( $hero ) || 'cleared' !== ( $hero['rights'] ?? '' ) || isset( $hero['view'] ) ) {
		return null;
	}
	$room = afoideli_listing_picture( array( 'media' => array( 'card' => $hero ) ), $lang );
	return '' !== $room['src'] && '' !== trim( $room['alt'] ) && $room['width'] >= AFOIDELI_LCAT_ROOM && $room['width'] > $room['height'] ? $room : null;
}

/**
 * The photograph of a floor in one colour (`colours[].setting`), where it is cleared and described; null for every other colour (D-227).
 *
 * @param array  $colour A colour of the record.
 * @param string $lang   "el" or "en".
 * @return array|null
 */
function afoideli_lcat_setting( array $colour, string $lang ): ?array {
	$setting = $colour['setting'] ?? null;
	if ( ! is_array( $setting ) || 'cleared' !== ( $setting['rights'] ?? '' ) ) {
		return null;
	}
	$picture = afoideli_listing_picture( array( 'media' => array( 'card' => $setting ) ), $lang );
	return '' !== $picture['src'] && '' !== trim( $picture['alt'] ) ? $picture : null;
}

/**
 * Where a piece stands in a category of groups (D-229): its group and its product type, by the maker's type line. Null in
 * every other category, and for a type no group knows.
 *
 * @param array  $record   A product.
 * @param string $category Its category.
 * @return array{line: string, kind: string}|null
 */
function afoideli_lcat_piece( array $record, string $category ): ?array {
	$type = mb_strtolower( trim( afoideli_listing_text( $record['type'] ?? '', 'en' ) ), 'UTF-8' );
	foreach ( '' === $type ? array() : AFOIDELI_LCAT_LINES[ $category ] ?? array() as $line => $group ) {
		foreach ( $group['kinds'] as $kind => $own ) {
			if ( preg_match( '/' . $own['words'] . '/u', $type ) ) {
				return array(
					'line' => $line,
					'kind' => $kind,
				);
			}
		}
	}
	return null;
}

/**
 * The product types of a category of groups, in their order: key → its words and its group.
 *
 * @param string $category A category.
 * @return array<string, array{el: string, en: string, line: string}>
 */
function afoideli_lcat_types( string $category ): array {
	$types = array();
	foreach ( AFOIDELI_LCAT_LINES[ $category ] ?? array() as $line => $group ) {
		foreach ( $group['kinds'] as $kind => $own ) {
			$types[ $kind ] = array(
				'el'   => $own['el'],
				'en'   => $own['en'],
				'line' => $line,
			);
		}
	}
	return $types;
}

/**
 * What the import says of a record an editor has to look at: a piece of a category of groups that none of them knows. "" for
 * every other.
 *
 * @param string $kind    "collection" or "product".
 * @param array  $record  The record.
 * @param array  $context afoideli_lcat_prepare().
 */
function afoideli_lcat_review( string $kind, array $record, array $context ): string {
	$category = (string) ( $record['category'] ?? $context['collections'][ $record['collection'] ?? '' ]['category'] ?? '' );
	if ( 'product' !== $kind || ! isset( AFOIDELI_LCAT_LINES[ $category ] ) || null !== afoideli_lcat_piece( $record, $category ) ) {
		return '';
	}
	return $record['id'] . ' (' . ( afoideli_listing_text( $record['type'] ?? '', 'en' ) ?: 'no type' ) . ')';
}

/**
 * The families of a finish (AFOIDELI_LCAT_FINISHES), by its printed name in English: each part between slashes is of one, a
 * width («30 cm») of none. A name that says nothing certain gives none: it stays a choice on the product's own page.
 *
 * @param string $name A finish's name.
 * @return string[] In the filter's order.
 */
function afoideli_lcat_finish_families( string $name ): array {
	$found = array();
	foreach ( explode( '/', mb_strtolower( $name, 'UTF-8' ) ) as $part ) {
		$part = trim( str_replace( "\u{00A0}", ' ', $part ) );
		if ( '' === $part || preg_match( '/^[0-9]+(?:[.,][0-9]+)? ?(?:mm|cm|m)$/', $part ) ) {
			continue;
		}
		$metal  = afoideli_listing_worded_family( AFOIDELI_LISTING_METALS, $part );
		$colour = '' === $metal ? afoideli_listing_colour_family( null, $part ) : '';
		foreach ( AFOIDELI_LCAT_FINISHES as $key => $family ) {
			if ( '' !== $metal ? ( $family['metal'] ?? '' ) === $metal : ( isset( $family['words'] ) ? preg_match( '/' . $family['words'] . '/u', $part ) : '' !== $colour && ( $family['colour'] ?? '' ) === $colour ) ) {
				$found[ $key ] = true;
				break;
			}
		}
	}
	return array_keys( array_intersect_key( AFOIDELI_LCAT_FINISHES, $found ) );
}

/** The dot printed beside a family of finishes. */
function afoideli_lcat_finish_dot( string $key ): string {
	$family = AFOIDELI_LCAT_FINISHES[ $key ] ?? array();
	return $family['dot'] ?? AFOIDELI_LISTING_METALS[ $family['metal'] ?? '' ]['dot'] ?? AFOIDELI_LISTING_COLOURS[ $family['colour'] ?? '' ]['dot'] ?? '';
}

/**
 * What a piece's card keeps of its finishes (D-229): for each family the first documented finish that is of it, with its exact
 * name, its place in the record, the query that opens the product's page on it, and its own photograph, the one its `image`
 * names in the gallery and no other; and every such photograph's path, by which the card keeps one scale in all of them.
 * A finish the maker does not offer, or sells apart, is not there. The code is the one the product's page reads.
 *
 * @param array  $record A product.
 * @param string $lang   "el" or "en".
 * @return array{finishes: array<string, array>, shots: string[]}
 */
function afoideli_lcat_finishes( array $record, string $lang ): array {
	$rows  = array_values( array_filter( is_array( $record['formats'] ?? null ) ? $record['formats'] : array(), 'is_array' ) );
	$first = array();
	$shots = array();
	foreach ( array_values( is_array( $record['finishes'] ?? null ) ? $record['finishes'] : array() ) as $at => $finish ) {
		if ( ! is_array( $finish ) || ! is_string( $finish['id'] ?? null ) || '' === $finish['id'] || 'unavailable' === ( $finish['status'] ?? '' ) || true === ( $finish['separate'] ?? null ) ) {
			continue;
		}
		$photo   = is_int( $finish['image'] ?? null ) ? ( $record['gallery'][ $finish['image'] ] ?? null ) : null;
		$picture = is_array( $photo ) && 'cleared' === ( $photo['rights'] ?? '' ) ? afoideli_listing_picture( array( 'media' => array( 'card' => $photo ) ), $lang ) : null;
		$picture = null !== $picture && '' !== $picture['src'] ? $picture : null;
		if ( null !== $picture ) {
			$shots[ $picture['src'] ] = true;
		}
		$code = '';
		foreach ( $rows as $row ) {
			$code = '' !== $code ? $code : (string) ( is_array( $row['codes'] ?? null ) ? $row['codes'][ $finish['id'] ] ?? '' : '' );
		}
		$note = afoideli_listing_text( $finish['note'] ?? '', 'en' );
		if ( '' === $code && array() === $rows && preg_match( '/^(?=.*\d)[A-Za-z0-9][A-Za-z0-9._-]{2,39}$/', $note ) ) {
			$code = $note;
		}
		foreach ( afoideli_lcat_finish_families( afoideli_listing_text( $finish['name'] ?? '', 'en' ) ) as $family ) {
			$first[ $family ] ??= array(
				'at'      => $at,
				'name'    => afoideli_listing_text( $finish['name'] ?? '', $lang ),
				'code'    => $code,
				'query'   => '' !== $code ? 'cod=' . rawurlencode( $code ) : 'fin=' . rawurlencode( $finish['id'] ),
				'picture' => $picture,
			);
		}
	}
	return array(
		'finishes' => $first,
		'shots'    => array_slice( array_map( 'strval', array_keys( $shots ) ), 0, AFOIDELI_LCAT_VARIANTS ),
	);
}

/**
 * The kind a product is filtered by: its category's general kind, else its own type line. Null where neither says one.
 *
 * @param array  $record   A product.
 * @param string $category Its category.
 * @param string $lang     "el" or "en".
 * @return array{0: string, 1: string, 2?: string}|null The key, the words, and where the address says the key, the key again.
 */
function afoideli_lcat_kind( array $record, string $category, string $lang ): ?array {
	$type = trim( afoideli_listing_text( $record['type'] ?? '', 'en' ) );
	if ( '' === $type ) {
		return null;
	}
	if ( isset( AFOIDELI_LCAT_LINES[ $category ] ) ) {
		$line = afoideli_lcat_piece( $record, $category )['line'] ?? null;
		return null === $line ? null : array( $line, AFOIDELI_LCAT_LINES[ $category ][ $line ][ 'en' === $lang ? 'en' : 'el' ], $line );
	}
	if ( isset( AFOIDELI_LCAT_KINDS[ $category ] ) ) {
		foreach ( AFOIDELI_LCAT_KINDS[ $category ] as list( $words, $key, $el, $en ) ) {
			if ( preg_match( $words, mb_strtolower( $type, 'UTF-8' ) ) ) {
				return array( $key, 'en' === $lang ? $en : $el );
			}
		}
		return null;
	}
	return array( afoideli_listing_value_key( $type ), trim( afoideli_listing_text( $record['type'], $lang ) ) );
}

/**
 * A filter's choice in the other language's words, so that a language link keeps it: found by the choice's key, which is
 * the same in both. "" where the other page does not hold it.
 *
 * @param string             $facet    "line", "set" or "maker".
 * @param string             $category The category.
 * @param string             $lang     The language of the choice.
 * @param int                $id       The choice.
 * @param array<int, string> $here     The page's choices: id → words.
 * @param array<int, string> $there    The other page's.
 * @return string
 */
function afoideli_lcat_translate( string $facet, string $category, string $lang, int $id, array $here, array $there ): string {
	if ( 'line' !== $facet ) {
		return in_array( $here[ $id ] ?? '', $there, true ) ? (string) $here[ $id ] : '';
	}
	$other = 'en' === $lang ? 'el' : 'en';
	$keys  = isset( AFOIDELI_LCAT_LINES[ $category ] ) ? array_keys( AFOIDELI_LCAT_LINES[ $category ] ) : ( isset( AFOIDELI_LCAT_KINDS[ $category ] ) ? array_column( AFOIDELI_LCAT_KINDS[ $category ], 1 )
		: array_map( 'afoideli_listing_value_key', 'en' === $lang ? $here : $there ) );
	foreach ( $keys as $key ) {
		if ( afoideli_listing_choice_id( 'catalogue-category', $lang, 'line', (string) $key ) === $id ) {
			return (string) ( $there[ afoideli_listing_choice_id( 'catalogue-category', $other, 'line', (string) $key ) ] ?? '' );
		}
	}
	return '';
}

/**
 * A record as a card, or null when it stands on none of the family's pages.
 *
 * @param string $kind    "collection" or "product".
 * @param array  $record  The record.
 * @param string $lang    "el" or "en".
 * @param array  $context afoideli_lcat_prepare().
 */
function afoideli_lcat_project( string $kind, array $record, string $lang, array $context ): ?array {
	if ( ! is_string( $record['slug'] ?? null ) || '' === $record['slug'] || ! is_string( $record['id'] ?? null ) ) {
		return null;
	}
	$name     = afoideli_listing_text( $record['name'] ?? '', $lang );
	$brand_id = (string) ( $record['brand'] ?? '' );
	$brand    = array(
		'id'   => $brand_id,
		'name' => (string) ( $context['brands'][ $brand_id ] ?? $brand_id ),
	);
	$order    = is_int( $record['order'] ?? null ) || is_float( $record['order'] ?? null ) ? $record['order'] : null;

	// A collection of mirrors without a model of its own stands among the models too, as a collection (D-233).
	if ( 'reference' === $kind ) {
		if ( array() === array_intersect( afoideli_listing_categories( $record ), AFOIDELI_LCAT_BY_KIND ) || array() !== ( $context['collections'][ $record['id'] ]['mirrors'][ $lang ] ?? array() ) ) {
			return null;
		}
	}

	if ( 'collection' === $kind || 'reference' === $kind ) {
		$places = array_values( array_intersect( afoideli_listing_categories( $record ), AFOIDELI_LCAT_CATEGORIES ) );
		if ( array() === $places ) {
			return null;
		}
		// Of a collection filed elsewhere this is the category that lists it too (D-228).
		$category = $places[0];
		$by_model = in_array( $category, AFOIDELI_LCAT_BY_MODEL, true );
		$picture  = $by_model ? afoideli_listing_picture( $record, $lang ) : afoideli_listing_room_picture( $record, $lang );
		$colours = array();
		$tones   = 0;
		$by_mix  = in_array( $category, AFOIDELI_LCAT_BY_MIX, true );
		foreach ( is_array( $record['colours'] ?? null ) ? $record['colours'] : array() as $colour ) {
			if ( ! is_array( $colour ) || 'unavailable' === ( $colour['status'] ?? '' ) || ! is_string( $colour['id'] ?? null ) ) {
				continue;
			}
			$swatch = is_string( $colour['swatch'] ?? null ) ? $colour['swatch'] : '';
			if ( '' === $swatch && ! $by_mix ) {
				continue;
			}
			if ( ++$tones > ( $by_mix ? AFOIDELI_LCAT_MIXES : AFOIDELI_LCAT_COLOURS ) ) {
				continue;
			}
			$colours[] = array(
				'id'     => $colour['id'],
				'name'   => afoideli_listing_text( $colour['name'] ?? '', $lang ),
				'note'   => afoideli_listing_text( $colour['note'] ?? '', $lang ),
				'swatch' => $swatch,
			) + ( in_array( $category, AFOIDELI_LCAT_BY_COLOUR, true ) ? array(
				'desc'    => afoideli_listing_text( $colour['desc'] ?? '', $lang ),
				'setting' => afoideli_lcat_setting( $colour, $lang ),
			) : array() );
		}
		$uses  = array_keys( ( $context['collections'][ $record['id'] ]['uses'][ $lang ] ?? array() ) + ( is_string( $record['sub'] ?? null ) && '' !== $record['sub'] ? array( $record['sub'] => true ) : array() ) );
		$close = afoideli_listing_picture( $record, $lang );
		// Where the card and the room are one photograph, a category browsed by use still cuts each as the record says (D-229).
		$more  = array( 'close' => $close['src'] !== $picture['src'] || '' !== $close['src'] && isset( AFOIDELI_LCAT_LINES[ $category ] ) ? $close : null, 'room' => null !== afoideli_lcat_room( $record, $lang ) );
		if ( in_array( $category, AFOIDELI_LCAT_BY_COLOUR, true ) ) {
			$species          = afoideli_listing_facts( $record )['wood species'] ?? '';
			$more['compare']  = afoideli_lcat_compare( $record, $colours, $lang );
			$more['articles'] = afoideli_lcat_formats( $record, $colours, $lang );
			$more['species']  = trim( (string) preg_replace( '/\s*\([^)]*\)/u', '', afoideli_listing_text( $species, $lang ) ) );
		}
		if ( in_array( $category, AFOIDELI_LCAT_BY_COLOUR, true ) ) {
			$ids           = array_column( $colours, 'id' );
			$cover         = array_values( array_intersect( is_array( $record['coverColours'] ?? null ) ? $record['coverColours'] : array(), $ids ) );
			$more['cover'] = array_slice( array() !== $cover ? $cover : $ids, 0, 3 );
			$more['lead']  = afoideli_listing_text( $record['lead'] ?? '', $lang );
			$more['sub']   = is_string( $record['sub'] ?? null ) ? $record['sub'] : '';
			$more['shows'] = afoideli_lcat_named( $record['media']['card']['caption'] ?? null, $colours, $lang );
		}
		$rows = array();
		if ( $by_model ) {
			$more['filed']    = (string) ( $record['category'] ?? '' );
			$more['profile']  = isset( $context['brands'][ $brand_id ] );
			$more['variants'] = afoideli_lcat_variants( $context['collections'][ $record['id'] ]['models'][ $lang ] ?? array(), $lang );
			foreach ( $more['variants'] as $variant ) {
				// A choice's sample is its key, the same in both languages: the page's address says it (?size=6x20x10).
				$rows[] = array_map(
					static fn( $pair ) => array( array( $pair[0], $pair[1], $pair[0] ) ),
					array_filter( array( 'colour' => $variant['colour'], 'size' => $variant['size'] ) )
				);
			}
		}
		if ( in_array( $category, AFOIDELI_LCAT_BY_KIND, true ) ) {
			$models          = $context['collections'][ $record['id'] ]['mirrors'][ $lang ] ?? array();
			$always          = array( 'maker' => array( array( $brand_id, $brand['name'], $brand_id ) ), 'set' => array( array( $record['id'], $name, $record['id'] ) ) );
			$rows            = array_merge( array(), ...array_map( static fn( $model ) => afoideli_lcat_mirror_rows( $model, $always, $lang, $context ), array() === $models ? array( $record ) : $models ) );
			$more['scene']   = $more['room'] ? afoideli_lcat_room( $record, $lang ) : null;
			$more['profile'] = isset( $context['brands'][ $brand_id ] );
			$more['models']  = count( $models );
			$more['codes']   = count( is_array( $record['codes']['codes'] ?? null ) ? $record['codes']['codes'] : array() );
			$more['kind']    = AFOIDELI_LISTING_PIECES['mirrors'][ afoideli_listing_mirror_kind( $record ) ][ $lang ] ?? '';
			$more['width']   = afoideli_lcat_mirror_width( $record, $lang );
			$picture         = afoideli_lcat_cleared( $record, $lang );
		}
		// Its own sub-categories are its own category's: elsewhere it stands on the category's page alone.
		$subs = $category === ( $record['category'] ?? '' ) ? afoideli_lcat_subs( $category, $uses ) : array();
		return array(
			'card'   => $more + array(
				'id'       => $record['id'],
				'slug'     => $record['slug'],
				'name'     => $name,
				'brand'    => $brand,
				'category' => $category,
				'summary'  => afoideli_listing_text( $record['summary'] ?? '', $lang ),
				'picture'  => $picture,
				'products' => (int) ( $context['collections'][ $record['id'] ]['products'][ $lang ] ?? 0 ),
				'colours'  => $colours,
				'tones'    => $tones,
			),
			'set'    => $record['id'],
			'subs'   => array_values( array_unique( array_merge( $subs, $places ) ) ),
			'search' => array( afoideli_listing_plain_key( $brand['name'] . ' ' . $name ) ),
			'rows'   => $rows,
			'sort'   => array(
				'order'    => $order,
				'name'     => $name,
				// A mix's collection keeps its place whether its picture is on file or not (D-224).
				'pictured' => $by_mix || '' !== $picture['src'],
			),
		);
	}

	$set      = is_string( $record['collection'] ?? null ) && isset( $context['collections'][ $record['collection'] ] ) ? $record['collection'] : '';
	$parent   = '' !== $set ? $context['collections'][ $set ] : array();
	$category = is_string( $record['category'] ?? null ) && '' !== $record['category'] ? $record['category'] : (string) ( $parent['category'] ?? '' );
	$listed   = in_array( $category, AFOIDELI_LCAT_CATEGORIES, true );
	if ( ! $listed && '' === $set ) {
		return null;
	}
	$picture = afoideli_listing_picture( $record, $lang );
	$type    = trim( afoideli_listing_text( $record['type'] ?? '', $lang ) );
	$by_kind = in_array( $category, AFOIDELI_LCAT_BY_KIND, true );
	if ( $by_kind ) {
		$picture = afoideli_lcat_cleared( $record, $lang );
	}
	// Of a category under kinds of its own a choice's sample is its key, the same in both languages, as its address says it (D-233).
	$row     = array( 'maker' => array( $by_kind ? array( $brand_id, $brand['name'], $brand_id ) : array( $brand_id, $brand['name'] ) ) );
	if ( '' !== $set ) {
		$row['set'] = array( $by_kind ? array( $set, $parent['name'], $set ) : array( $set, $parent['name'] ) );
	}
	$own = $by_kind ? null : afoideli_lcat_kind( $record, $category, $lang );
	if ( null !== $own ) {
		$row['line'] = array( $own );
	}
	$places = array_column( AFOIDELI_LCAT_KINDS[ $category ] ?? array(), 1 );
	$more   = array();
	if ( isset( AFOIDELI_LCAT_LINES[ $category ] ) ) {
		// The address of these pages says keys (D-229): a choice's sample is its key, the same in both languages.
		$word   = 'en' === $lang ? 'en' : 'el';
		$types  = afoideli_lcat_types( $category );
		$piece  = afoideli_lcat_piece( $record, $category );
		$more   = afoideli_lcat_finishes( $record, $lang ) + array( 'profile' => isset( $context['brands'][ $brand_id ] ) );
		$places = array_keys( AFOIDELI_LCAT_LINES[ $category ] );
		foreach ( $row as $facet => $values ) {
			$row[ $facet ][0][2] = $values[0][0];
		}
		if ( null !== $piece ) {
			$row['kind'] = array( array( $piece['kind'], $types[ $piece['kind'] ][ $word ], $piece['kind'] ) );
		}
		foreach ( array_keys( $more['finishes'] ) as $family ) {
			$row['finish'][] = array( $family, AFOIDELI_LCAT_FINISHES[ $family ][ $word ], $family );
		}
	}
	$uses  = afoideli_lcat_uses( $record, $parent['sub'] ?? null );
	// A kitchen shows its model, and its layout with its two finishes; the maker's number only orders it (D-230).
	$title = $name;
	if ( AFOIDELI_KITCHENS === $category ) {
		$title = afoideli_kitchen_model( $record, $parent['name'] ?? '', $lang );
		$type  = afoideli_kitchen_setting( $record, $lang );
	}
	$coded = '' !== $type && in_array( $category, AFOIDELI_LCAT_CODED, true ) && 1 !== preg_match( '/\p{Ll}/u', $name );
	return array(
		'card'   => $more + array(
			'id'      => $record['id'],
			'slug'    => $record['slug'],
			'name'    => $coded ? $type : $title,
			'brand'   => $brand,
			'type'    => $coded ? $name : $type,
			'set'     => (string) ( $parent['name'] ?? '' ),
			'contain' => 'context' !== ( $record['imageMode'] ?? 'isolated' ),
			'picture' => $picture,
		) + ( array() !== $uses ? array(
			'uses'   => $uses,
			'detail' => $listed ? afoideli_lcat_detail( $record, $lang ) : null,
		) : array() ) + ( $by_kind ? array(
			'profile' => isset( $context['brands'][ $brand_id ] ),
			'kind'    => AFOIDELI_LISTING_PIECES['mirrors'][ afoideli_listing_mirror_kind( $record ) ][ $lang ] ?? '',
			'width'   => afoideli_lcat_mirror_width( $record, $lang ),
		) : array() ),
		'set'    => $set,
		'subs'   => array_merge( afoideli_lcat_subs( $category, $uses ), '' !== $set ? array( $set ) : array() ),
		'search' => array( afoideli_listing_plain_key( implode( ' ', array( $brand['name'], $parent['name'] ?? '', $title, $type ) ) ) ),
		'rows'   => $by_kind ? afoideli_lcat_mirror_rows( $record, $row, $lang, $context ) : ( $listed ? array( $row ) : array() ),
		'sort'   => array(
			'order'    => $order,
			'name'     => $name,
			'pictured' => '' !== $picture['src'],
			'set'      => $set,
			'kind'     => null === $own ? 99 : array_search( $own[0], $places, true ),
		),
	);
}

/**
 * A product's first gallery photograph whose rights are cleared: what the card of its use shows (D-223). Null without one.
 *
 * @param array  $record A product.
 * @param string $lang   "el" or "en".
 */
function afoideli_lcat_detail( array $record, string $lang ): ?array {
	$first = is_array( $record['gallery'] ?? null ) ? ( $record['gallery'][0] ?? null ) : null;
	if ( ! is_array( $first ) || 'cleared' !== ( $first['rights'] ?? '' ) ) {
		return null;
	}
	$picture = afoideli_listing_picture( array( 'media' => array( 'card' => $first ) ), $lang );
	return '' !== $picture['src'] ? $picture : null;
}

/**
 * The order of a page's two lists. Collections and the products of one collection: a pictured one first, then the
 * record's kind where the category has general kinds, its `order`, then its name. A category's products: the same order within each collection, and one collection's
 * after another in turn, so that the first cards show them all.
 *
 * @param array  $members kind → uid → the `sort` of its projection.
 * @param string $lang    "el" or "en".
 */
function afoideli_lcat_rank( array $members, string $lang ): array {
	$order = array();
	foreach ( $members as $kind => $sorts ) {
		$ids = array_map( 'strval', array_keys( $sorts ) );
		usort(
			$ids,
			static function ( $a, $b ) use ( $sorts, $lang ) {
				$one = $sorts[ $a ];
				$two = $sorts[ $b ];
				return ( $two['pictured'] <=> $one['pictured'] )
					?: ( (int) ( $one['kind'] ?? 0 ) <=> (int) ( $two['kind'] ?? 0 ) )
					?: ( ( null === $one['order'] ) <=> ( null === $two['order'] ) )
					?: ( $one['order'] <=> $two['order'] )
					?: afoideli_listing_compare( $one['name'], $two['name'], $lang )
					?: strcmp( $a, $b );
			}
		);
		if ( 'product' === $kind ) {
			$pictured = array();
			$plain    = array();
			foreach ( $ids as $id ) {
				if ( $sorts[ $id ]['pictured'] ) {
					$pictured[ (string) $sorts[ $id ]['set'] ][] = $id;
				} else {
					$plain[] = $id;
				}
			}
			ksort( $pictured );
			$ids = array_merge( afoideli_listing_round_robin( $pictured ), $plain );
		}
		$order[ $kind ] = $ids;
	}
	return $order;
}

return array(
	'family'    => 'catalogue-category',
	'category'  => 'all',
	'version'   => 9,
	'page_type' => 'list',
	'kinds'     => array(
		'collection' => 'collection',
		'product'    => 'product',
		// A collection of mirrors with no model of its own, among the models (D-233). No other category has one.
		'reference'  => 'collection',
	),
	'facets'    => array(
		'line'  => array(
			'id'         => 1,
			'order'      => 'count',
			'count_kind' => 'product',
			'label'      => array(
				'el' => 'Είδος',
				'en' => 'Type',
			),
		),
		'set'   => array(
			'id'    => 2,
			'order' => 'text',
			'label' => array(
				'el' => 'Συλλογή',
				'en' => 'Collection',
			),
		),
		'maker' => array(
			'id'    => 3,
			'order' => 'text',
			'label' => array(
				'el' => 'Εργοστάσιο',
				'en' => 'Maker',
			),
		),
		// What a collection of modules is filtered by (D-228): each row is one documented variant.
		'colour' => array(
			'id'         => 4,
			'order'      => 'text',
			'count_kind' => 'collection',
			'label'      => array(
				'el' => 'Χρώμα',
				'en' => 'Colour',
			),
		),
		'size'   => array(
			'id'         => 5,
			'order'      => 'text',
			'count_kind' => 'collection',
			'label'      => array(
				'el' => 'Διαστάσεις',
				'en' => 'Dimensions',
			),
		),
		// What a category of groups is filtered by besides (D-229): a piece's type, and every family its finishes are of.
		'kind'   => array(
			'id'         => 6,
			'order'      => 'given',
			'values'     => array_merge( array(), ...array_map( static fn( $id ) => array_keys( afoideli_lcat_types( $id ) ), array_keys( AFOIDELI_LCAT_LINES ) ) ),
			'count_kind' => 'product',
			'label'      => array(
				'el' => 'Είδος',
				'en' => 'Product type',
			),
		),
		'finish' => array(
			'id'         => 7,
			'order'      => 'given',
			'values'     => array_keys( AFOIDELI_LCAT_FINISHES ),
			'count_kind' => 'product',
			'label'      => array(
				'el' => 'Χρώμα και φινίρισμα',
				'en' => 'Colour and finish',
			),
		),
		// What a mirror is filtered by (D-233): each row is one documented version. The page orders the choices as
		// AFOIDELI_LISTING_MIRRORS does.
		'shape'  => array(
			'id'         => 11,
			'order'      => 'text',
			'count_kind' => 'product',
			'label'      => array(
				'el' => 'Σχήμα',
				'en' => 'Shape',
			),
		),
		'mount'  => array(
			'id'         => 12,
			'order'      => 'text',
			'count_kind' => 'product',
			'label'      => array(
				'el' => 'Τοποθέτηση',
				'en' => 'Mounting',
			),
		),
		'light'  => array(
			'id'         => 13,
			'order'      => 'text',
			'count_kind' => 'product',
			'label'      => array(
				'el' => 'Φωτισμός',
				'en' => 'Lighting',
			),
		),
		'frame'  => array(
			'id'         => 14,
			'order'      => 'text',
			'count_kind' => 'product',
			'label'      => array(
				'el' => 'Υλικό πλαισίου',
				'en' => 'Frame material',
			),
		),
		'width'  => array(
			'id'         => 15,
			'order'      => 'text',
			'count_kind' => 'product',
			'label'      => array(
				'el' => 'Πλάτος',
				'en' => 'Width',
			),
		),
	),
	'reads'     => array(
		'brand'      => array( 'name' ),
		'collection' => array( 'id', 'slug', 'name', 'brand', 'category', 'sub', 'alsoIn', 'order', 'summary', 'media.card', 'media.hero', 'colours[].id', 'colours[].name', 'colours[].note', 'colours[].swatch', 'colours[].status', 'colours[].desc', 'coverColours', 'lead', 'technical', 'formats', 'formatLegend', 'grades', 'keyFacts', 'codes', 'mirror' ),
		'product'    => array( 'id', 'slug', 'name', 'brand', 'category', 'collection', 'type', 'order', 'imageMode', 'media.card', 'subs', 'gallery', 'finishes[].id', 'finishes[].name', 'finishes[].status', 'finishes[].separate', 'finishes[].image', 'finishes[].note', 'formats[].format', 'formats[].codes', 'keyFacts[].label', 'keyFacts[].value', 'kitchen.palette', 'mirror' ),
	),
	'prepare'   => 'afoideli_lcat_prepare',
	'project'   => 'afoideli_lcat_project',
	'rank'      => 'afoideli_lcat_rank',
	'review'    => 'afoideli_lcat_review',
);
