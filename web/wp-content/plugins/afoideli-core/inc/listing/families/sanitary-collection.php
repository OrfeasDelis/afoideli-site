<?php
/**
 * The listing mapping of the sanitary collection page (docs/locks/sanitary-collection.md,
 * docs/design/pages/SANITARY_COLLECTION.md): what the import prepares so that a collection's page reads its products
 * as a bounded slice of the listing tables and never their records (D-103, D-109).
 *
 * Each sanitary collection is a page of this family: its products are the page's cards, `sub` being the collection's
 * id, and the collection itself is one card of the kind `collection`, which holds what the page needs of its products
 * as a whole: the order of its finish palette and the products' room photographs it shows beside its own. The page of
 * the whole category (`sub` empty) holds every sanitary product: the page's script asks it which other collections and
 * makers have a product of the chosen installation and finish.
 *
 * The approved browsing (the proposal of #49): installation first, then finish, then collection, then maker.
 *   - Installation (`fit`): each product's fixture (WCs, washbasins, bidets, bathtubs) and the ways it is installed,
 *     read from its `kind` and `mounting` (D-100) and never from a picture; a piece of another kind is a complementary
 *     piece (`extra`). A washbasin with its cabinet is «Με έπιπλο», whatever the cabinet's own mounting.
 *   - Finish (`finish`): one choice for each finish name within a material: ceramic, lacquer, wood, towel rail, read
 *     from the heading the maker prints over it (`group`); a finish under no such heading is the piece's own ceramic.
 *     So Cielo's ceramic Talco and lacquered Talco are two choices, and a selection names one part.
 *   - Colour (`tone`): the family of a finish's colour, one of the shared families the category filters by (D-211,
 *     D-222), so that a broad colour chosen there holds here until an exact sample replaces it. A finish whose colour
 *     neither its sample nor its name says has none.
 *   - Collection (`set`) and maker (`maker`): on the whole category's page only, each with its page's path as the
 *     choice's sample, so that the script can lead to it.
 * The rule is card-wide, as the approved script compared them: a product has one row for each of its finishes, and
 * every row holds all its installations, its collection and its maker.
 *
 * Pure functions on a record's JSON: tests/php/sanitary-collection.test.php runs them without WordPress. No record is
 * named here.
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'AFOIDELI_LISTING_TEST' ) ) {
	exit;
}

/** The category this family's collections belong to: an id of content/taxonomy/categories.json. */
const AFOIDELI_LSCOL_CATEGORY = 'sanitary';

/** The installations, in the order the page shows them: each fixture, then its ways of being installed. */
const AFOIDELI_LSCOL_FITS = array( 'wc', 'wc-floor', 'wc-wall', 'wc-back', 'basin', 'basin-furniture', 'basin-floor', 'basin-wall', 'basin-top', 'basin-under', 'basin-semi', 'bidet', 'bidet-wall', 'bidet-floor', 'bidet-back', 'bath', 'bath-built', 'bath-free', 'extra' );

/** The fixtures, each a row of the page, in order. */
const AFOIDELI_LSCOL_FIXTURES = array( 'wc', 'basin', 'bidet', 'bath' );

/** The materials of a finish, in the palette's order. */
const AFOIDELI_LSCOL_MATERIALS = array( 'ceramic', 'lacquer', 'wood', 'towel-rail' );

/** How many of its products' room photographs a collection's gallery shows after its own (the proposal's three). */
const AFOIDELI_LSCOL_SCENES = 3;

/** The key facts that state a product's code, by their English label in lower case, the first found winning. */
const AFOIDELI_LSCOL_CODE_FACTS = array( 'code', 'article codes' );

/** The key facts that state a product's size, as printed, the first found winning: a cabinet's is named as such. */
const AFOIDELI_LSCOL_SIZE_FACTS = array( 'dimensions', 'cabinet dimensions' );

/**
 * The words of the installations and the materials, the approved ones (the proposal's "Greek labels" and "English
 * labels", section 5): a fixture by its row's name, an installation by its own.
 *
 * @return array{fits: array<string, array{el: string, en: string}>, materials: array<string, array{el: string, en: string}>}
 */
function afoideli_lscol_words(): array {
	return array(
		'fits'      => array(
			'wc'              => array( 'el' => 'Λεκάνες', 'en' => 'WCs' ),
			'wc-floor'        => array( 'el' => 'Δαπέδου', 'en' => 'Floor-mounted' ),
			'wc-wall'         => array( 'el' => 'Κρεμαστές', 'en' => 'Wall-mounted' ),
			'wc-back'         => array( 'el' => 'Σε επαφή με τον τοίχο', 'en' => 'Back to wall' ),
			'basin'           => array( 'el' => 'Νιπτήρες', 'en' => 'Washbasins' ),
			'basin-furniture' => array( 'el' => 'Με έπιπλο', 'en' => 'With furniture' ),
			'basin-floor'     => array( 'el' => 'Δαπέδου', 'en' => 'Floor-mounted' ),
			'basin-wall'      => array( 'el' => 'Κρεμαστοί', 'en' => 'Wall-hung' ),
			'basin-top'       => array( 'el' => 'Επικαθήμενοι', 'en' => 'On top' ),
			'basin-under'     => array( 'el' => 'Υποκαθήμενοι', 'en' => 'Undermount' ),
			'basin-semi'      => array( 'el' => 'Ημιένθετοι', 'en' => 'Semi-recessed' ),
			'bidet'           => array( 'el' => 'Μπιντέ', 'en' => 'Bidets' ),
			'bidet-wall'      => array( 'el' => 'Κρεμαστά', 'en' => 'Wall-hung' ),
			'bidet-floor'     => array( 'el' => 'Δαπέδου', 'en' => 'Floor-mounted' ),
			'bidet-back'      => array( 'el' => 'Σε επαφή με τον τοίχο', 'en' => 'Back to wall' ),
			'bath'            => array( 'el' => 'Μπανιέρες', 'en' => 'Bathtubs' ),
			'bath-built'      => array( 'el' => 'Εντοιχιζόμενες', 'en' => 'Built-in' ),
			'bath-free'       => array( 'el' => 'Ελεύθερες', 'en' => 'Freestanding' ),
			'extra'           => array( 'el' => 'Συμπληρωματικά είδη', 'en' => 'Complementary pieces' ),
		),
		'materials' => array(
			'ceramic'    => array( 'el' => 'Κεραμικό', 'en' => 'Ceramic' ),
			'lacquer'    => array( 'el' => 'Λάκα', 'en' => 'Lacquer' ),
			'wood'       => array( 'el' => 'Ξύλο', 'en' => 'Wood' ),
			'towel-rail' => array( 'el' => 'Πετσετοκρεμάστρα', 'en' => 'Towel rail' ),
		),
	);
}

/**
 * The sub-category of the category whose page lists a fixture's products: where «Όλα τα είδη υγιεινής» leads while a
 * fixture is chosen (D-109). Ids of content/taxonomy/categories.json.
 *
 * @return array<string, string> Fixture → sub-category id.
 */
function afoideli_lscol_fixture_subs(): array {
	return array(
		'wc'    => 'wc',
		'basin' => 'washbasins',
		'bidet' => 'bidets',
		'bath'  => 'baths',
	);
}

/**
 * The search key of a code, the approved script's rule (`tidy`): capitals, and nothing but letters and digits, so that
 * «IT VSK», «it-vsk» and «ITVSK.» are one code.
 *
 * @param string $text A code or what was typed.
 */
function afoideli_lscol_code_key( string $text ): string {
	return strtoupper( (string) preg_replace( '/[^A-Za-z0-9]+/', '', $text ) );
}

/**
 * The finishes of a product that are finishes (an article sold separately is not) and have a name, in the record's
 * order.
 *
 * @param array $record A product record.
 * @return array<int, array>
 */
function afoideli_lscol_finishes( array $record ): array {
	$list = array();
	foreach ( is_array( $record['finishes'] ?? null ) ? $record['finishes'] : array() as $finish ) {
		if ( is_array( $finish ) && is_string( $finish['id'] ?? null ) && '' !== $finish['id'] && true !== ( $finish['separate'] ?? null ) && '' !== trim( afoideli_listing_text( $finish['name'] ?? '', 'en' ) ) ) {
			$list[] = $finish;
		}
	}
	return $list;
}

/**
 * A finish's material, from the heading its maker prints over it (`group`, in either language): lacquer, wood or a
 * towel rail where the heading says so; anything else (a ceramic heading, a series of the maker's such as «Le Terre di
 * Cielo», or no heading) is the piece's own ceramic.
 *
 * @param array $finish A finish of a record.
 */
function afoideli_lscol_material( array $finish ): string {
	$heading = mb_strtolower( afoideli_listing_text( $finish['group'] ?? '', 'en' ) . ' ' . afoideli_listing_text( $finish['group'] ?? '', 'el' ), 'UTF-8' );
	if ( preg_match( '/towel rail|πετσετοκρεμ/u', $heading ) ) {
		return 'towel-rail';
	}
	if ( preg_match( '/lacquer|laquer|λακαρ|λάκα/u', $heading ) ) {
		return 'lacquer';
	}
	if ( preg_match( '/wood|ξύλ/u', $heading ) ) {
		return 'wood';
	}
	return 'ceramic';
}

/**
 * A finish's key in the palette: its material and its English name folded. Language-free, so that a selection keeps
 * its finish on another collection's page and in the other language.
 *
 * @param array $finish A finish of a record.
 */
function afoideli_lscol_finish_key( array $finish ): string {
	return afoideli_lscol_material( $finish ) . ':' . afoideli_listing_value_key( afoideli_listing_text( $finish['name'] ?? '', 'en' ) );
}

/**
 * The collection a product belongs to, where that collection is a sanitary one: its entry in the context, or [].
 *
 * @param array $record  A product record.
 * @param array $context afoideli_lscol_prepare().
 */
function afoideli_lscol_parent( array $record, array $context ): array {
	$set = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
	return '' !== $set && is_array( $context['collections'][ $set ] ?? null ) ? $context['collections'][ $set ] : array();
}

/**
 * Whether a product is one of the family's cards in a language: a sanitary product (its own `category`, or none and a
 * sanitary collection's) with a slug, whose collection is a sanitary collection published in that language.
 *
 * @param array  $record  A product record.
 * @param string $lang    "el" or "en".
 * @param array  $context afoideli_lscol_prepare().
 */
function afoideli_lscol_is_card( array $record, string $lang, array $context ): bool {
	if ( ! is_string( $record['slug'] ?? null ) || '' === $record['slug'] || ! is_string( $record['id'] ?? null ) ) {
		return false;
	}
	$category = $record['category'] ?? null;
	if ( is_string( $category ) && '' !== $category && AFOIDELI_LSCOL_CATEGORY !== $category ) {
		return false;
	}
	$parent = afoideli_lscol_parent( $record, $context );
	return array() !== $parent && ! empty( $parent['on'][ $lang ] );
}

/**
 * A product's fixture: by its `kind` (a washbasin with its cabinet is a washbasin; a seat or a fitting is a
 * complementary piece); with no kind, by the sub-category it is listed under (its `subs`, else its collection's `sub`,
 * as the category does, D-100); with neither, a complementary piece.
 *
 * @param array $record  A product record.
 * @param array $context afoideli_lscol_prepare().
 */
function afoideli_lscol_fixture( array $record, array $context ): string {
	$kinds = array(
		'wc'      => 'wc',
		'bidet'   => 'bidet',
		'basin'   => 'basin',
		'vanity'  => 'basin',
		'bath'    => 'bath',
		'seat'    => 'extra',
		'fitting' => 'extra',
	);
	$kind  = is_string( $record['kind'] ?? null ) ? $record['kind'] : '';
	if ( isset( $kinds[ $kind ] ) ) {
		return $kinds[ $kind ];
	}
	$subs   = is_array( $record['subs'] ?? null ) ? $record['subs'] : array();
	$parent = afoideli_lscol_parent( $record, $context );
	if ( ! is_array( $record['subs'] ?? null ) && '' !== (string) ( $parent['sub'] ?? '' ) ) {
		$subs = array( $parent['sub'] );
	}
	$by_sub = array_flip( afoideli_lscol_fixture_subs() );
	foreach ( $subs as $sub ) {
		if ( is_string( $sub ) && isset( $by_sub[ $sub ] ) ) {
			return $by_sub[ $sub ];
		}
	}
	return 'extra';
}

/**
 * A product's installations, in the page's order: its fixture, then each way its maker states it is installed. A
 * washbasin with its cabinet is «Με έπιπλο» and takes no mounting of its own (the cabinet's is not the basin's, D-100).
 * A complementary piece is that alone.
 *
 * @param array  $record  A product record.
 * @param string $fixture afoideli_lscol_fixture().
 * @return string[]
 */
function afoideli_lscol_fits( array $record, string $fixture ): array {
	if ( 'extra' === $fixture ) {
		return array( 'extra' );
	}
	$keys = array( $fixture );
	if ( 'vanity' === ( $record['kind'] ?? null ) ) {
		$keys[] = 'basin-furniture';
		return $keys;
	}
	$ways = array(
		'wc'    => array(
			'floor-standing' => 'wc-floor',
			'wall-hung'      => 'wc-wall',
			'back-to-wall'   => 'wc-back',
		),
		'basin' => array(
			'floor-standing' => 'basin-floor',
			'pedestal'       => 'basin-floor',
			'freestanding'   => 'basin-floor',
			'wall-hung'      => 'basin-wall',
			'countertop'     => 'basin-top',
			'undercounter'   => 'basin-under',
			'semi-recessed'  => 'basin-semi',
		),
		'bidet' => array(
			'wall-hung'      => 'bidet-wall',
			'floor-standing' => 'bidet-floor',
			'back-to-wall'   => 'bidet-back',
		),
		'bath'  => array(
			'freestanding' => 'bath-free',
		),
	);
	foreach ( is_array( $record['mounting'] ?? null ) ? $record['mounting'] : array() as $mounting ) {
		if ( is_string( $mounting ) && isset( $ways[ $fixture ][ $mounting ] ) ) {
			$keys[] = $ways[ $fixture ][ $mounting ];
		}
	}
	$order = array_flip( AFOIDELI_LSCOL_FITS );
	$keys  = array_values( array_unique( $keys ) );
	usort(
		$keys,
		static function ( $a, $b ) use ( $order ) {
			return $order[ $a ] <=> $order[ $b ];
		}
	);
	return $keys;
}

/**
 * A product's size as printed, with what it measures: its «Dimensions», else its cabinet's («Cabinet dimensions»),
 * which the page names as the cabinet's. Never a sum or a conversion.
 *
 * @param array  $record A product record.
 * @param string $lang   "el" or "en".
 * @return array{0: string, 1: string} [ the size, "" or "cabinet" ].
 */
function afoideli_lscol_size( array $record, string $lang ): array {
	$facts = afoideli_listing_facts( $record );
	foreach ( AFOIDELI_LSCOL_SIZE_FACTS as $label ) {
		if ( array_key_exists( $label, $facts ) ) {
			$value = trim( afoideli_listing_text( $facts[ $label ], $lang ) );
			if ( '' !== $value ) {
				return array( $value, 'cabinet dimensions' === $label ? 'cabinet' : '' );
			}
		}
	}
	return array( '', '' );
}

/**
 * A product's codes: the one its card prints beside its size (a «Code», else «Article codes», where it is one code as
 * printed), and the rows its card's disclosure lists (the same fact where it holds more than one code, and every other
 * key fact that names codes: «Left, article codes»), each as printed.
 *
 * @param array  $record A product record.
 * @param string $lang   "el" or "en".
 * @return array{0: string, 1: array<int, array{0: string, 1: string}>} [ the code, the rows ].
 */
function afoideli_lscol_codes( array $record, string $lang ): array {
	$code  = '';
	$main  = '';
	$facts = afoideli_listing_facts( $record );
	foreach ( AFOIDELI_LSCOL_CODE_FACTS as $label ) {
		if ( array_key_exists( $label, $facts ) ) {
			$main  = $label;
			$value = trim( afoideli_listing_text( $facts[ $label ], $lang ) );
			if ( '' !== $value && ! preg_match( '/[\s;,·\/()]/u', $value ) ) {
				$code = $value;
			}
			break;
		}
	}
	$rows = array();
	$seen = array();
	foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $row ) {
		if ( ! is_array( $row ) || null === ( $row['value'] ?? null ) ) {
			continue;
		}
		$label = afoideli_listing_value_key( afoideli_listing_text( $row['label'] ?? '', 'en' ) );
		if ( isset( $seen[ $label ] ) || ( $label === $main && '' !== $code ) || ( $label !== $main && ! str_contains( $label, 'code' ) ) ) {
			continue;
		}
		$seen[ $label ] = true;
		$value          = trim( afoideli_listing_text( $row['value'], $lang ) );
		if ( '' !== $value ) {
			$rows[] = array( trim( afoideli_listing_text( $row['label'] ?? '', $lang ) ), $value );
		}
	}
	return array( $code, $rows );
}

/**
 * The photograph of a product that shows one of its finishes, where the record names one (`image`, a place in the
 * product's own gallery): its address, size and alternative text. Null where it names none or a place that holds no
 * picture: the page then keeps the product's own picture, labelled as a reference.
 *
 * @param array  $record A product record.
 * @param array  $finish One of its finishes.
 * @param string $lang   "el" or "en".
 * @return array{0: string, 1: int, 2: int, 3: string}|null
 */
function afoideli_lscol_finish_photo( array $record, array $finish, string $lang ): ?array {
	$at = $finish['image'] ?? null;
	if ( ! is_int( $at ) ) {
		return null;
	}
	$picture = is_array( $record['gallery'][ $at ] ?? null ) ? $record['gallery'][ $at ] : null;
	if ( null === $picture || ! is_string( $picture['src'] ?? null ) || '' === $picture['src'] ) {
		return null;
	}
	return array( $picture['src'], (int) ( $picture['width'] ?? 0 ), (int) ( $picture['height'] ?? 0 ), afoideli_listing_text( $picture['alt'] ?? '', $lang ) );
}

/**
 * A product's room photograph for its collection's gallery: the first picture of its gallery that is not its card's,
 * whose caption names the piece and none of its finishes (Itaca's «Νιπτήρας με κολώνα»; a photograph of one finish
 * belongs to that finish). Null where none qualifies.
 *
 * @param array $record A product record.
 * @return array|null The gallery entry.
 */
function afoideli_lscol_scene( array $record ): ?array {
	$card  = is_string( $record['media']['card']['src'] ?? null ) ? $record['media']['card']['src'] : '';
	$names = array();
	foreach ( afoideli_lscol_finishes( $record ) as $finish ) {
		foreach ( array( 'el', 'en' ) as $lang ) {
			$name = mb_strtolower( trim( afoideli_listing_text( $finish['name'] ?? '', $lang ) ), 'UTF-8' );
			if ( '' !== $name ) {
				$names[ $name ] = true;
			}
		}
	}
	foreach ( is_array( $record['gallery'] ?? null ) ? $record['gallery'] : array() as $picture ) {
		if ( ! is_array( $picture ) || ! is_string( $picture['src'] ?? null ) || '' === $picture['src'] || $picture['src'] === $card ) {
			continue;
		}
		$caption = mb_strtolower( afoideli_listing_text( $picture['caption'] ?? '', 'en' ) . ' | ' . afoideli_listing_text( $picture['caption'] ?? '', 'el' ), 'UTF-8' );
		if ( '' === trim( $caption, ' |' ) ) {
			continue;
		}
		$named = false;
		foreach ( array_keys( $names ) as $name ) {
			if ( preg_match( '/(^|[\s,·|])' . preg_quote( (string) $name, '/' ) . '($|[\s,·|])/u', $caption ) ) {
				$named = true;
				break;
			}
		}
		if ( ! $named ) {
			return $picture;
		}
	}
	return null;
}

/**
 * A product's place among its collection's products (the build's rule, D-109): its first installation that is not the
 * fixture alone, else its fixture; a complementary piece last.
 *
 * @param string[] $fits afoideli_lscol_fits().
 */
function afoideli_lscol_lead( array $fits ): string {
	foreach ( $fits as $key ) {
		if ( ! in_array( $key, AFOIDELI_LSCOL_FIXTURES, true ) ) {
			return $key;
		}
	}
	return $fits[0] ?? 'extra';
}

/**
 * The order of a collection's products (D-109): one product of each installation in turn, in the page's order of
 * installations, so that the first cards show every installation the collection has; within an installation `order`
 * first, a missing one last, then those that print one code, then the name (numbers by value) and the id; the
 * complementary pieces after.
 *
 * @param array<string, array> $products Product id → { lead, order, code, name }.
 * @return string[]
 */
function afoideli_lscol_order( array $products ): array {
	// Each fixture's installations in the page's order, then its pieces that document none (Teseo's shelves).
	$groups = array();
	foreach ( AFOIDELI_LSCOL_FIXTURES as $fixture ) {
		foreach ( AFOIDELI_LSCOL_FITS as $key ) {
			if ( str_starts_with( $key, $fixture . '-' ) ) {
				$groups[ $key ] = array();
			}
		}
		$groups[ $fixture ] = array();
	}
	$groups['extra'] = array();
	foreach ( $products as $id => $sort ) {
		$groups[ $sort['lead'] ][] = (string) $id;
	}
	foreach ( $groups as $key => $ids ) {
		usort(
			$ids,
			static function ( $a, $b ) use ( $products ) {
				$x = $products[ $a ]['order'];
				$y = $products[ $b ]['order'];
				if ( $x !== $y && ( null === $x || null === $y ) ) {
					return null === $x ? 1 : -1;
				}
				return ( $x <=> $y )
					?: ( (int) $products[ $b ]['code'] <=> (int) $products[ $a ]['code'] )
					?: afoideli_listing_compare( mb_strtolower( $products[ $a ]['name'], 'UTF-8' ), mb_strtolower( $products[ $b ]['name'], 'UTF-8' ), 'en' )
					?: strcmp( $a, $b );
			}
		);
		$groups[ $key ] = $ids;
	}
	$extra = $groups['extra'];
	unset( $groups['extra'] );
	return array_merge( afoideli_listing_round_robin( array_values( array_filter( $groups ) ) ), $extra );
}

/**
 * What every projection needs of the whole catalogue, read once: each maker's name and slug; each sanitary collection's
 * name, slug, own `sub`, order, maker, the languages its page is published in, the order of its products, the order of
 * its finish palette (material, then the order of the collection's own colour chart where it names the finish, then
 * the order the products give), the products' room photographs it shows, and whether its products' types tell them
 * apart in each language (then a card is named by its type, as Itaca's; otherwise by its name).
 *
 * @param object $source The builder's source: records(), published(), langs().
 * @param string $family The family.
 * @return array
 */
function afoideli_lscol_prepare( $source, string $family ): array {
	$context = array(
		'family'      => $family,
		'brands'      => array(),
		'collections' => array(),
	);
	foreach ( $source->records( 'brand' ) as $uid => $record ) {
		$context['brands'][ $uid ] = array(
			'name' => is_string( $record['name'] ?? null ) && '' !== $record['name'] ? $record['name'] : (string) $uid,
			'slug' => is_string( $record['slug'] ?? null ) && '' !== $record['slug'] ? $record['slug'] : (string) $uid,
		);
	}
	$charts = array();
	foreach ( $source->records( 'collection' ) as $uid => $record ) {
		if ( AFOIDELI_LSCOL_CATEGORY !== ( $record['category'] ?? null ) || ! is_string( $record['slug'] ?? null ) || '' === $record['slug'] ) {
			continue;
		}
		$entry = array(
			'name'  => (string) ( $record['name'] ?? '' ),
			'slug'  => (string) $record['slug'],
			'sub'   => is_string( $record['sub'] ?? null ) ? $record['sub'] : '',
			'order' => is_int( $record['order'] ?? null ) || is_float( $record['order'] ?? null ) ? $record['order'] : null,
			'brand' => (string) ( $record['brand'] ?? '' ),
			'on'    => array(),
		);
		foreach ( $source->langs() as $lang ) {
			if ( $source->published( 'collection', (string) $uid, $lang ) ) {
				$entry['on'][ $lang ] = true;
			}
		}
		$context['collections'][ $uid ] = $entry;
		// The collection's own chart: where it names a finish of a material (its heading, `note`, read as a product's
		// `group` is), its place gives the palette's order; Itaca's chart of ceramics orders no lacquer.
		$charts[ $uid ] = array();
		foreach ( is_array( $record['colours'] ?? null ) ? $record['colours'] : array() as $at => $colour ) {
			$name = is_array( $colour ) ? afoideli_listing_value_key( afoideli_listing_text( $colour['name'] ?? '', 'en' ) ) : '';
			$key  = '' === $name ? '' : afoideli_lscol_material( array( 'group' => $colour['note'] ?? '' ) ) . ':' . $name;
			if ( '' !== $key && ! isset( $charts[ $uid ][ $key ] ) ) {
				$charts[ $uid ][ $key ] = $at;
			}
		}
	}

	// Each collection's products: their places, their palette, their types and room photographs, in every language.
	$sorts  = array();
	$walk   = array();
	$types  = array();
	foreach ( $source->records( 'product' ) as $uid => $record ) {
		// A product of a sanitary collection, in whichever language it is published: each page keeps its own.
		$parent   = afoideli_lscol_parent( $record, $context );
		$category = $record['category'] ?? null;
		if ( array() === $parent || ! is_string( $record['slug'] ?? null ) || '' === $record['slug'] || ( is_string( $category ) && '' !== $category && AFOIDELI_LSCOL_CATEGORY !== $category ) ) {
			continue;
		}
		$set              = (string) $record['collection'];
		$fits             = afoideli_lscol_fits( $record, afoideli_lscol_fixture( $record, $context ) );
		$sorts[ $set ][ $uid ] = array(
			'lead'  => afoideli_lscol_lead( $fits ),
			'order' => is_int( $record['order'] ?? null ) || is_float( $record['order'] ?? null ) ? $record['order'] : null,
			'code'  => '' !== afoideli_lscol_codes( $record, 'en' )[0],
			'name'  => (string) ( $record['name'] ?? '' ),
		);
		$walk[ $set ][ $uid ]  = $record;
		foreach ( $source->langs() as $lang ) {
			$types[ $set ][ $lang ][] = trim( afoideli_listing_text( $record['type'] ?? '', $lang ) );
		}
	}
	foreach ( $context['collections'] as $set => $entry ) {
		$order                                     = afoideli_lscol_order( $sorts[ $set ] ?? array() );
		$context['collections'][ $set ]['order_of'] = $order;
		// Named by type where every type is printed and no two are the same.
		$context['collections'][ $set ]['typed'] = array();
		foreach ( $source->langs() as $lang ) {
			$list = $types[ $set ][ $lang ] ?? array();
			$context['collections'][ $set ]['typed'][ $lang ] = array() !== $list && ! in_array( '', $list, true ) && count( array_unique( array_map( 'afoideli_listing_value_key', $list ) ) ) === count( $list );
		}
		// The palette: one key for each finish, in the products' order, each product's finishes in its record's order.
		$first = array();
		$scenes = array();
		foreach ( $order as $product_id ) {
			$record = $walk[ $set ][ $product_id ];
			foreach ( afoideli_lscol_finishes( $record ) as $finish ) {
				$key = afoideli_lscol_finish_key( $finish );
				if ( ! isset( $first[ $key ] ) ) {
					$first[ $key ] = count( $first );
				}
			}
			$scene = count( $scenes ) < AFOIDELI_LSCOL_SCENES ? afoideli_lscol_scene( $record ) : null;
			if ( null !== $scene && ! isset( $scenes[ $scene['src'] ] ) ) {
				$scenes[ $scene['src'] ] = array( $scene, (string) $record['slug'] );
			}
		}
		$keys      = array_keys( $first );
		$materials = array_flip( AFOIDELI_LSCOL_MATERIALS );
		$chart     = $charts[ $set ] ?? array();
		usort(
			$keys,
			static function ( $a, $b ) use ( $materials, $chart, $first ) {
				$ma = strstr( $a, ':', true );
				$mb = strstr( $b, ':', true );
				return ( $materials[ $ma ] <=> $materials[ $mb ] )
					?: ( ( $chart[ $a ] ?? PHP_INT_MAX ) <=> ( $chart[ $b ] ?? PHP_INT_MAX ) )
					?: ( $first[ $a ] <=> $first[ $b ] );
			}
		);
		$context['collections'][ $set ]['palette'] = $keys;
		$context['collections'][ $set ]['scenes']  = array_values( $scenes );
	}
	return $context;
}

/**
 * The order of a page's finish choices: on a collection's page its palette; on the whole category's, every
 * collection's palette in turn.
 *
 * @param array  $context afoideli_lscol_prepare().
 * @param string $lang    "el" or "en".
 * @param string $sub     The page: a collection's id, or "".
 * @return string[] The keys, in order.
 */
function afoideli_lscol_palette_order( array $context, string $lang, string $sub ): array {
	if ( '' !== $sub ) {
		return (array) ( $context['collections'][ $sub ]['palette'] ?? array() );
	}
	$keys = array();
	foreach ( $context['collections'] as $entry ) {
		foreach ( (array) ( $entry['palette'] ?? array() ) as $key ) {
			$keys[ $key ] = true;
		}
	}
	return array_keys( $keys );
}

/**
 * The order of the whole category's collections in the Collection choice, the sanitary category's (its mapping's
 * afoideli_lsan_rank()): `order` first, a missing one last, then the most products first, then the name.
 *
 * @param array  $context afoideli_lscol_prepare().
 * @param string $lang    "el" or "en".
 * @param string $sub     The page.
 * @return string[] Collection ids.
 */
function afoideli_lscol_set_order( array $context, string $lang, string $sub ): array {
	$sets = $context['collections'];
	$ids  = array_map( 'strval', array_keys( $sets ) );
	usort(
		$ids,
		static function ( $a, $b ) use ( $sets, $lang ) {
			$x = $sets[ $a ]['order'];
			$y = $sets[ $b ]['order'];
			if ( $x !== $y && ( null === $x || null === $y ) ) {
				return null === $x ? 1 : -1;
			}
			return ( $x <=> $y ) ?: ( count( (array) ( $sets[ $b ]['order_of'] ?? array() ) ) <=> count( (array) ( $sets[ $a ]['order_of'] ?? array() ) ) ) ?: afoideli_listing_compare( mb_strtolower( $sets[ $a ]['name'], 'UTF-8' ), mb_strtolower( $sets[ $b ]['name'], 'UTF-8' ), $lang ) ?: strcmp( $a, $b );
		}
	);
	return $ids;
}

/**
 * The collection's own photographs large enough to close a product's page (D-215), so that page reads no whole record
 * for one picture: the first of its record's hero, first eight gallery pictures and card, in that order.
 *
 * @param array  $record The collection's record.
 * @param string $lang   A language.
 * @return array[] src, width, height, alt.
 */
function afoideli_lscol_rooms( array $record, string $lang ): array {
	$media = is_array( $record['media'] ?? null ) ? $record['media'] : array();
	$rooms = array();
	foreach ( array_merge( array( $media['hero'] ?? null ), array_slice( (array) ( $media['gallery'] ?? array() ), 0, 8 ), array( $media['card'] ?? null ) ) as $picture ) {
		if ( ! is_array( $picture ) || ! is_string( $picture['src'] ?? null ) || (int) ( $picture['width'] ?? 0 ) < 900 || (int) ( $picture['height'] ?? 0 ) < 1 ) {
			continue;
		}
		$rooms[ $picture['src'] ] = $rooms[ $picture['src'] ] ?? array(
			'src'    => $picture['src'],
			'width'  => (int) $picture['width'],
			'height' => (int) $picture['height'],
			'alt'    => afoideli_listing_text( $picture['alt'] ?? '', $lang ),
		);
	}
	return array_values( $rooms );
}

/**
 * A record as a card of the family in a language, or null when it is not one.
 *
 * @param string $kind    "collection" or "product".
 * @param array  $record  The record.
 * @param string $lang    "el" or "en".
 * @param array  $context afoideli_lscol_prepare().
 * @return array|null [ card, set, subs, search, rows, sort ].
 */
function afoideli_lscol_project( string $kind, array $record, string $lang, array $context ): ?array {
	if ( ! is_string( $record['slug'] ?? null ) || '' === $record['slug'] || ! is_string( $record['id'] ?? null ) ) {
		return null;
	}
	$uid      = $record['id'];
	$family   = (string) $context['family'];
	$brand_id = (string) ( $record['brand'] ?? '' );
	$brand    = array(
		'id'   => $brand_id,
		'name' => (string) ( $context['brands'][ $brand_id ]['name'] ?? $brand_id ),
		'slug' => (string) ( $context['brands'][ $brand_id ]['slug'] ?? $brand_id ),
	);

	if ( 'collection' === $kind ) {
		$entry = $context['collections'][ $uid ] ?? null;
		if ( ! is_array( $entry ) || empty( $entry['on'][ $lang ] ) ) {
			return null;
		}
		$scenes = array();
		foreach ( (array) ( $entry['scenes'] ?? array() ) as $scene ) {
			list( $picture, $slug ) = $scene;
			$scenes[]               = array(
				'src'     => (string) $picture['src'],
				'width'   => (int) ( $picture['width'] ?? 0 ),
				'height'  => (int) ( $picture['height'] ?? 0 ),
				'alt'     => afoideli_listing_text( $picture['alt'] ?? '', $lang ),
				'caption' => afoideli_listing_text( $picture['caption'] ?? '', $lang ),
				'slug'    => $slug,
			);
		}
		return array(
			'card'   => array(
				'id'      => $uid,
				'slug'    => $record['slug'],
				'name'    => (string) ( $record['name'] ?? '' ),
				'brand'   => $brand,
				'palette' => (array) ( $entry['palette'] ?? array() ),
				'scenes'  => $scenes,
				'typed'   => ! empty( $entry['typed'][ $lang ] ),
				'rooms'   => afoideli_lscol_rooms( $record, $lang ),
			),
			'set'    => $uid,
			'subs'   => array( $uid ),
			'search' => array(),
			'rows'   => array(),
			'sort'   => array(),
		);
	}

	if ( ! afoideli_lscol_is_card( $record, $lang, $context ) ) {
		return null;
	}
	$words   = afoideli_lscol_words();
	$set     = (string) $record['collection'];
	$parent  = afoideli_lscol_parent( $record, $context );
	$name    = (string) ( $record['name'] ?? '' );
	$type    = trim( afoideli_listing_text( $record['type'] ?? '', $lang ) );
	$fixture = afoideli_lscol_fixture( $record, $context );
	$fits    = afoideli_lscol_fits( $record, $fixture );
	list( $size, $part ) = afoideli_lscol_size( $record, $lang );
	list( $code, $code_rows ) = afoideli_lscol_codes( $record, $lang );

	// The values every row holds: the card-wide ones.
	$base = array(
		'fit' => array_map(
			static function ( $key ) use ( $words, $lang ) {
				return array( $key, $words['fits'][ $key ][ $lang ] );
			},
			$fits
		),
		'set' => array( array( $set, (string) $parent['name'], '/collections/' . $parent['slug'] ) ),
	);
	if ( '' !== $brand_id ) {
		$base['maker'] = array( array( $brand_id, $brand['name'], '/brands/' . $brand['slug'] ) );
	}
	// One row for each distinct finish, in the record's order, with its sample, named under its material.
	$rows   = array();
	$seen   = array();
	$photos = array();
	$refs   = array();
	$choices   = array();
	$materials = array();
	$tones     = array();
	$search = array();
	foreach ( afoideli_lscol_finishes( $record ) as $finish ) {
		$key      = afoideli_lscol_finish_key( $finish );
		$choice   = (string) afoideli_listing_choice_id( $family, $lang, 'finish', $key );
		$material = afoideli_lscol_material( $finish );
		$label    = trim( afoideli_listing_text( $finish['name'], $lang ) );
		$sample   = is_string( $finish['swatch'] ?? null ) ? $finish['swatch'] : '';
		// A collection groups finishes by material and name. Only a unique article id can travel to a product.
		$materials[ $material ] = true;
		$choices[ $choice ] = array_key_exists( $choice, $choices ) && $choices[ $choice ] !== $finish['id'] ? '' : $finish['id'];
		$photo    = afoideli_lscol_finish_photo( $record, $finish, $lang );
		if ( null !== $photo && ! isset( $photos[ $choice ] ) ) {
			$photos[ $choice ] = $photo;
		}
		// A finish's note is its own article code where it is one code, as Flaminia prints them («AP118GARG»).
		$note = trim( afoideli_listing_text( $finish['note'] ?? '', $lang ) );
		if ( '' !== $note && preg_match( '/^[A-Za-z0-9][A-Za-z0-9.\-]*$/', $note ) ) {
			if ( ! isset( $refs[ $choice ] ) ) {
				$refs[ $choice ] = $note;
			}
			$search[] = $note;
		}
		if ( isset( $seen[ $key ] ) ) {
			continue;
		}
		$seen[ $key ] = true;
		$tone         = afoideli_listing_group( AFOIDELI_LISTING_COLOURS, afoideli_listing_colour_family( $finish['swatch'] ?? null, $finish['name'] ), $lang );
		if ( null !== $tone ) {
			$tones[ $tone[0] ][] = (int) $choice;
		}
		$rows[]       = $base + ( null === $tone ? array() : array( 'tone' => array( $tone ) ) ) + array( 'finish' => array( array( $key, '' !== $label ? $label : trim( afoideli_listing_text( $finish['name'], 'en' ) ), $sample, $words['materials'][ $material ][ $lang ] ) ) );
	}
	if ( array() === $rows ) {
		$rows[] = $base;
	}
	if ( '' !== $code ) {
		$search[] = $code;
	}
	foreach ( $code_rows as $row ) {
		$search[] = $row[1];
	}

	$files = array();
	foreach ( is_array( $record['downloads'] ?? null ) ? $record['downloads'] : array() as $file ) {
		if ( is_array( $file ) && '' !== trim( afoideli_listing_text( $file['label'] ?? '', $lang ) ) ) {
			$files[] = array(
				trim( afoideli_listing_text( $file['label'], $lang ) ),
				is_string( $file['type'] ?? null ) ? $file['type'] : '',
				'available' === ( $file['status'] ?? '' ) && is_string( $file['file'] ?? null ) ? $file['file'] : '',
				trim( afoideli_listing_text( $file['label'], 'el' ) ),
			);
		}
	}

	return array(
		'card'   => array(
			'id'        => $uid,
			'slug'      => $record['slug'],
			'name'      => $name,
			'type'      => $type,
			// The card's name: its type where its collection's types tell its products apart, as Itaca's; else its name.
			'line'      => ! empty( $parent['typed'][ $lang ] ) && '' !== $type ? $type : $name,
			'brand'     => $brand,
			'set'       => $set,
			'set_name'  => (string) $parent['name'],
			'picture'   => afoideli_listing_picture( $record, $lang ),
			'contain'   => 'context' !== ( $record['imageMode'] ?? 'isolated' ),
			'size'      => $size,
			'part'      => $part,
			'code'      => $code,
			'codes'     => $code_rows,
			'files'     => $files,
			'choices'   => (object) array_filter( $choices, 'strlen' ),
			'materials' => array_keys( $materials ),
			'photos'    => (object) $photos,
			'refs'      => (object) $refs,
			// Each family of colour with the choices of its finishes, so that a card under a broad colour shows its samples.
			'tones'     => (object) $tones,
			'fits'      => $fits,
		),
		'set'    => $set,
		'subs'   => array( $set ),
		'search' => array_values( array_unique( array_filter( array_map( 'afoideli_lscol_code_key', $search ), 'strlen' ) ) ),
		'rows'   => $rows,
		'sort'   => array(),
	);
}

/**
 * The order of a page's lists: on a collection's page its products as afoideli_lscol_prepare() ordered them; on the
 * whole category's, the collections in their order and each one's products after it. The collections' own cards in the
 * same order.
 *
 * @param array  $members kind → uid → what its order needs.
 * @param string $lang    "el" or "en".
 * @param array  $context afoideli_lscol_prepare().
 * @param string $sub     The page: a collection's id, or "".
 * @return array{collection: string[], product: string[]}
 */
function afoideli_lscol_rank( array $members, string $lang, array $context, string $sub ): array {
	$sets     = '' !== $sub ? array( $sub ) : afoideli_lscol_set_order( $context, $lang, '' );
	$products = array();
	foreach ( $sets as $set ) {
		foreach ( (array) ( $context['collections'][ $set ]['order_of'] ?? array() ) as $id ) {
			if ( isset( $members['product'][ $id ] ) ) {
				$products[] = (string) $id;
			}
		}
	}
	// Any product the context did not order (none, while each card's collection is in the context) comes last.
	foreach ( array_keys( $members['product'] ?? array() ) as $id ) {
		if ( ! in_array( (string) $id, $products, true ) ) {
			$products[] = (string) $id;
		}
	}
	$collections = array();
	foreach ( $sets as $set ) {
		if ( isset( $members['collection'][ $set ] ) ) {
			$collections[] = (string) $set;
		}
	}
	foreach ( array_keys( $members['collection'] ?? array() ) as $id ) {
		if ( ! in_array( (string) $id, $collections, true ) ) {
			$collections[] = (string) $id;
		}
	}
	return array(
		'collection' => $collections,
		'product'    => $products,
	);
}

return array(
	'family'    => 'sanitary-collection',
	'category'  => AFOIDELI_LSCOL_CATEGORY,
	'version'   => 4,
	'page_type' => 'collection',
	'kinds'     => array(
		'collection' => 'collection',
		'product'    => 'product',
	),
	// The groups, as the page offers them: installation and finish on a collection's page; collection and maker on the
	// whole category's page, which the script asks where another collection or maker is to be found. Each choice
	// shows the number of products that hold it under the other groups' selection.
	'facets'    => array(
		'fit'    => array(
			'id'     => 1,
			'order'  => 'given',
			'values' => AFOIDELI_LSCOL_FITS,
			'counts' => true,
			'label'  => array(
				'el' => 'Τοποθέτηση',
				'en' => 'Installation',
			),
		),
		'finish' => array(
			'id'          => 2,
			'order'       => 'given',
			'values_from' => 'afoideli_lscol_palette_order',
			'grouped'     => true,
			'first'       => true,
			'counts'      => true,
			'label'       => array(
				'el' => 'Φινίρισμα',
				'en' => 'Finish',
			),
		),
		'set'    => array(
			'id'          => 3,
			'order'       => 'given',
			'values_from' => 'afoideli_lscol_set_order',
			'counts'      => true,
			'label'       => array(
				'el' => 'Συλλογή',
				'en' => 'Collection',
			),
		),
		'maker'  => array(
			'id'     => 4,
			'order'  => 'text',
			'counts' => true,
			'label'  => array(
				'el' => 'Εργοστάσιο',
				'en' => 'Brand',
			),
		),
		'tone'   => array(
			'id'     => 5,
			'order'  => 'given',
			'values' => array_keys( AFOIDELI_LISTING_COLOURS ),
			'counts' => true,
			'label'  => array(
				'el' => 'Χρώμα',
				'en' => 'Colour',
			),
		),
	),
	// The record fields the mapping reads: `npm run locks:check` holds them against the schemas and the family's lock.
	'reads'     => array(
		'brand'      => array( 'name', 'slug' ),
		'collection' => array( 'id', 'slug', 'name', 'brand', 'category', 'sub', 'order', 'colours[].name', 'colours[].note' ),
		'product'    => array( 'id', 'slug', 'name', 'brand', 'category', 'collection', 'type', 'order', 'imageMode', 'media.card', 'kind', 'mounting', 'subs', 'finishes[].id', 'finishes[].name', 'finishes[].swatch', 'finishes[].group', 'finishes[].note', 'finishes[].separate', 'finishes[].image', 'gallery[].src', 'gallery[].width', 'gallery[].height', 'gallery[].alt', 'gallery[].caption', 'keyFacts[].label', 'keyFacts[].value', 'downloads[].label', 'downloads[].type', 'downloads[].status', 'downloads[].file' ),
	),
	'prepare'   => 'afoideli_lscol_prepare',
	'project'   => 'afoideli_lscol_project',
	'rank'      => 'afoideli_lscol_rank',
	'term'      => 'afoideli_lscol_code_key',
);
