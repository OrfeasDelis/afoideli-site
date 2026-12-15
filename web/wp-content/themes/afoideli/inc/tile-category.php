<?php
/**
 * The tiles category page family (docs/design/pages/TILE_CATEGORY.md): /categories/tiles/ and /en/categories/tiles/,
 * and one page for each look of the category that has a collection, /categories/tiles/<look>/, drawn from the records
 * of the collections and products whose category is tiles. Every tile collection and product the plugin holds is on it,
 * and a look added to content/taxonomy/categories.json gets its page with its first collection.
 *
 * How it joins the theme: as the taps category does (D-060). The router asks the filter afoideli_family_route, and
 * afoideli_tiles_family_route() answers it where the plugin holds the category, the look and at least one collection of
 * the page; this file then builds a page record of the shape of a page of the pack (key, lang, head, css, pre, main,
 * post, islands) and the router hands it to views/pack-page.php. The frame is the language's /__frame from the pack;
 * `main` is views/tile-category.php, printed from the records. With the plugin inactive, no term of the category or the
 * look in the language asked, or no collection on the page, nothing here answers: the pack's page stays where it has
 * one, the address of a look with no collection is Not found (afoideli_tiles_family_route()), and WordPress answers the
 * rest.
 *
 * What the filters read is worked out here, never in the script: each card carries its maker and its evidence, one group
 * for each combination of surface and size the record documents with the colours that belong to it (`data-options`),
 * as numbers into the page's own lists of choices (the specification, "The filters"). A product whose finishes have
 * photographs of their own carries them in one JSON block (`tiles-photos`), so that a chosen colour shows the piece in
 * it.
 *
 * The head tags are the theme's, as for the tile collection (D-031): title, description, canonical, alternates, Open
 * Graph, robots and the JSON-LD are built here and printed by inc/head.php.
 *
 * Nothing here writes to the database. No record is named: what the page lists comes from the category's records. The
 * small readers of a record's values are the tile collection's (afoideli_tc_text(), afoideli_tc_media(),
 * afoideli_tc_nbsp(), afoideli_tc_mm() in inc/tile-collection.php), called, not copied.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it. */
const AFOIDELI_TILES_FAMILY = 'tile-category';

/** The category this family draws: an id of content/taxonomy/categories.json, not a record. */
const AFOIDELI_TILES_CATEGORY = 'tiles';

/**
 * The longest text taken as the name of a surface or as a size on a card: a key fact longer than this is a sentence
 * about the finish or a tolerance paragraph («με επικάλυψη από ματ υάλωμα, σε τέσσερις χρωματικές εκδοχές…»), not a
 * choice (the specification, "The filters").
 */
const AFOIDELI_TILES_SHORT = 40;

/**
 * In Greek, plain Matt and Matte are one choice, and plain Gloss and Glossy another (the proposal's rule): each group is
 * named by the records' own Greek for its first word. English keeps the makers' spellings apart.
 */
const AFOIDELI_TILES_GREEK_GROUPS = array(
	'matt'  => array( 'matt', 'matte' ),
	'gloss' => array( 'gloss', 'glossy' ),
);

/** The key facts that state a product's size where it has no format table, the first found winning. */
const AFOIDELI_TILES_SIZE_FACTS = array( 'nominal size', 'size', 'sizes', 'dimensions', 'real size' );

/** The four groups of the filter sheet, in their order. */
const AFOIDELI_TILES_FACETS = array( 'maker', 'colour', 'surface', 'size' );

/**
 * The family's interface words, from the specification's "Labels" table. Content never comes from here.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_tiles_labels( $lang ) {
	$el = array(
		'looks'          => 'Πλακάκια ανά όψη',
		'all'            => 'Όλα',
		'all_label'      => 'Όλα τα πλακάκια',
		'all_looks'      => 'Όλες οι όψεις',
		'card_size'      => 'Μέγεθος καρτών',
		'larger'         => 'Μεγαλύτερες κάρτες',
		'smaller'        => 'Μικρότερες κάρτες',
		'columns'        => 'Στήλες: ',
		'views'          => 'Προβολή καταλόγου',
		'collections'    => 'Συλλογές',
		'products'       => 'Προϊόντα',
		'filters'        => 'Φίλτρα',
		'query'          => 'Συλλογή ή προϊόν',
		'example'        => 'π.χ. %s',
		'search_options' => 'Αναζήτηση στις επιλογές',
		'maker'          => 'Εργοστάσιο',
		'colour'         => 'Χρώμα',
		'surface'        => 'Επιφάνεια',
		'size'           => 'Διάσταση',
		'clear'          => 'Καθαρισμός',
		'remove'         => 'Αφαίρεση ',
		'apply'          => 'Εμφάνιση',
		'close'          => 'Κλείσιμο',
		'no_options'     => 'Δεν βρέθηκαν επιλογές.',
		'empty'          => 'Δεν βρέθηκαν αποτελέσματα για αυτές τις επιλογές.',
		'more_c'         => 'Περισσότερες συλλογές',
		'more_p'         => 'Περισσότερα προϊόντα',
		'of'             => ' από ',
		'colours_one'    => '%d χρώμα',
		'colours_other'  => '%d χρώματα',
		'sizes_one'      => '%d διάσταση',
		'sizes_other'    => '%d διαστάσεις',
		'products_one'   => '%d προϊόν',
		'products_other' => '%d προϊόντα',
		'coll_one'       => '%d συλλογή',
		'coll_other'     => '%d συλλογές',
		'description'    => '%1$s: %2$s των %3$s.',
		'and'            => 'και',
		'pending'        => 'Εικόνα σε αναμονή',
		'save'           => 'Προσθήκη στη λίστα επιλογών',
		'business'       => 'Αφοί Δελή',
	);
	$en = array(
		'looks'          => 'Tiles by look',
		'all'            => 'All',
		'all_label'      => 'All tiles',
		'all_looks'      => 'All looks',
		'card_size'      => 'Card size',
		'larger'         => 'Larger cards',
		'smaller'        => 'Smaller cards',
		'columns'        => 'Columns: ',
		'views'          => 'Catalogue view',
		'collections'    => 'Collections',
		'products'       => 'Products',
		'filters'        => 'Filters',
		'query'          => 'Collection or product',
		'example'        => 'e.g. %s',
		'search_options' => 'Search options',
		'maker'          => 'Brand',
		'colour'         => 'Colour',
		'surface'        => 'Surface',
		'size'           => 'Size',
		'clear'          => 'Clear all',
		'remove'         => 'Remove ',
		'apply'          => 'Show results',
		'close'          => 'Close',
		'no_options'     => 'No options found.',
		'empty'          => 'No results for this selection.',
		'more_c'         => 'More collections',
		'more_p'         => 'More products',
		'of'             => ' of ',
		'colours_one'    => '%d colour',
		'colours_other'  => '%d colours',
		'sizes_one'      => '%d size',
		'sizes_other'    => '%d sizes',
		'products_one'   => '%d product',
		'products_other' => '%d products',
		'coll_one'       => '%d collection',
		'coll_other'     => '%d collections',
		'description'    => '%1$s: %2$s by %3$s.',
		'and'            => 'and',
		'pending'        => 'Image pending',
		'save'           => 'Add to shortlist',
		'business'       => 'Afoi Deli',
	);
	$labels = 'en' === $lang ? $en : $el;
	// The site's own words where the theme already has them.
	$labels['save']    = afoideli_word( $lang, 'ds.save', $labels['save'] );
	$labels['pending'] = afoideli_word( $lang, 'ds.imagePending', $labels['pending'] );
	return $labels;
}

/**
 * A count with its word: «6 χρώματα», «1 χρώμα».
 *
 * @param array  $labels afoideli_tiles_labels().
 * @param string $key    "colours", "sizes", "products", "coll".
 * @param int    $count  The count.
 * @return string
 */
function afoideli_tiles_count( $labels, $key, $count ) {
	return sprintf( 1 === $count ? $labels[ $key . '_one' ] : $labels[ $key . '_other' ], $count );
}

// ------------------------------------------------------------------------------------------------- small readers

/**
 * The key of a printed value in a list of choices: lower case, every run of space (the non-breaking one too) one space.
 * Two values with one key are one choice: «Gloss, Matt» and «GLOSS, MATT», «60x120 cm» with either space.
 *
 * @param string $text A printed value.
 * @return string
 */
function afoideli_tiles_key( $text ) {
	$text = str_replace( "\u{00A0}", ' ', (string) $text );
	return trim( (string) preg_replace( '/\s+/u', ' ', mb_strtolower( $text, 'UTF-8' ) ) );
}

/**
 * Compares two texts in the page's language's collation, numbers by value.
 *
 * @param string $a    A text.
 * @param string $b    Another.
 * @param string $lang "el" or "en".
 * @return int
 */
function afoideli_tiles_compare( $a, $b, $lang ) {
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
function afoideli_tiles_facts( $record ) {
	$facts = array();
	foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$label = afoideli_tiles_key( afoideli_tc_text( $row['label'] ?? '', 'en' ) );
		if ( '' !== $label && ! array_key_exists( $label, $facts ) && null !== ( $row['value'] ?? null ) ) {
			$facts[ $label ] = $row['value'];
		}
	}
	return $facts;
}

/**
 * A record's card picture: address, size, alt and position; an empty address when it has none.
 *
 * @param array  $record A record.
 * @param string $lang   "el" or "en".
 * @return array{url: string, src: string, width: int, height: int, alt: string, position: string}
 */
function afoideli_tiles_picture( $record, $lang ) {
	$card = is_array( $record['media']['card'] ?? null ) ? $record['media']['card'] : array();
	$src  = is_string( $card['src'] ?? null ) ? $card['src'] : '';
	return array(
		'url'      => afoideli_tc_media( $src ),
		'src'      => $src,
		'width'    => (int) ( $card['width'] ?? 0 ),
		'height'   => (int) ( $card['height'] ?? 0 ),
		'alt'      => afoideli_tc_text( $card['alt'] ?? '', $lang ),
		'position' => is_string( $card['position'] ?? null ) && preg_match( '/^[a-z0-9.%\s-]+$/', $card['position'] ) ? $card['position'] : '',
	);
}

/**
 * The Greek the records give an English surface, from every surface they print in both languages (a product's finish
 * groups, its key facts «Surface» and «Finish»): «Matte - R10» → «Ματ - R10». The most frequent wins. A collection's
 * surfaces are printed in the maker's words only, and take their Greek from here.
 *
 * @param array $products The product records of the category.
 * @return array<string, string> English key → Greek.
 */
function afoideli_tiles_greek_surfaces( $products ) {
	$counts = array();
	$add    = static function ( $value ) use ( &$counts ) {
		if ( ! is_array( $value ) || ! is_string( $value['en'] ?? null ) || ! is_string( $value['el'] ?? null ) ) {
			return;
		}
		$en = afoideli_tiles_key( $value['en'] );
		$el = trim( $value['el'] );
		if ( '' !== $en && '' !== $el ) {
			$counts[ $en ][ $el ] = ( $counts[ $en ][ $el ] ?? 0 ) + 1;
		}
	};
	foreach ( $products as $record ) {
		foreach ( is_array( $record['finishes'] ?? null ) ? $record['finishes'] : array() as $finish ) {
			if ( is_array( $finish ) ) {
				$add( $finish['group'] ?? null );
			}
		}
		$facts = afoideli_tiles_facts( $record );
		$add( $facts['surface'] ?? null );
		$add( $facts['finish'] ?? null );
	}
	$greek = array();
	foreach ( $counts as $en => $list ) {
		arsort( $list );
		$greek[ $en ] = (string) array_key_first( $list );
	}
	return $greek;
}

/**
 * A surface as a choice of the page: its key and its words in the page's language; null where the value is empty or a
 * sentence (longer than AFOIDELI_TILES_SHORT). English keeps the maker's spelling, case variants being one choice. Greek
 * takes the record's own Greek, else the Greek the records give the same English, else the maker's words; plain Matt and
 * Matte are one choice there, and Gloss and Glossy another (AFOIDELI_TILES_GREEK_GROUPS).
 *
 * @param mixed  $value A surface as stored: text, or { el, en }.
 * @param string $lang  "el" or "en".
 * @param array  $greek afoideli_tiles_greek_surfaces().
 * @return array{0: string, 1: string}|null
 */
function afoideli_tiles_surface( $value, $lang, $greek ) {
	$en = trim( afoideli_tc_text( $value, 'en' ) );
	if ( '' === $en || mb_strlen( $en, 'UTF-8' ) > AFOIDELI_TILES_SHORT ) {
		return null;
	}
	$key = afoideli_tiles_key( $en );
	if ( 'el' !== $lang ) {
		return array( $key, $en );
	}
	foreach ( AFOIDELI_TILES_GREEK_GROUPS as $group => $members ) {
		if ( in_array( $key, $members, true ) ) {
			$own = is_array( $value ) ? trim( afoideli_tc_text( $value, 'el' ) ) : '';
			return array( $group, $greek[ $group ] ?? ( '' !== $own ? $own : $en ) );
		}
	}
	$own = is_array( $value ) ? trim( afoideli_tc_text( $value, 'el' ) ) : '';
	return array( $key, '' !== $own ? $own : ( $greek[ $key ] ?? $en ) );
}

/**
 * A size as a choice of the page: its key and the size as printed in the page's language, a number and its unit joined
 * by a non-breaking space; null when empty.
 *
 * @param mixed  $value A size as stored: text, or { el, en }.
 * @param string $lang  "el" or "en".
 * @return array{0: string, 1: string}|null
 */
function afoideli_tiles_size( $value, $lang ) {
	$text = trim( afoideli_tc_nbsp( afoideli_tc_text( $value, $lang ) ) );
	return '' === $text ? null : array( afoideli_tiles_key( $text ), $text );
}

/**
 * A colour as a choice of the page: its key and its name in the page's language; null when empty.
 *
 * @param mixed  $value A name as stored: text, or { el, en }.
 * @param string $lang  "el" or "en".
 * @return array{0: string, 1: string}|null
 */
function afoideli_tiles_colour( $value, $lang ) {
	$text = trim( afoideli_tc_text( $value, $lang ) );
	return '' === $text ? null : array( afoideli_tiles_key( $text ), $text );
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * A term of the category tree in a language, or null: the term of afd_category the importer wrote for an id of the
 * tree, "tiles" or "tiles/<look>".
 *
 * @param string $uid  The id in the tree.
 * @param string $lang "el" or "en".
 * @return WP_Term|null
 */
function afoideli_tiles_term( $uid, $lang ) {
	static $found = array();
	$key = $lang . ':' . $uid;
	if ( array_key_exists( $key, $found ) ) {
		return $found[ $key ];
	}
	$found[ $key ] = null;
	if ( ! taxonomy_exists( 'afd_category' ) ) {
		return null;
	}
	$terms = get_terms(
		array(
			'taxonomy'   => 'afd_category',
			'hide_empty' => false,
			'number'     => 1,
			'lang'       => '',
			'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'   => '_afd_uid',
					'value' => $uid,
				),
				array(
					'key'   => '_afd_lang',
					'value' => $lang,
				),
			),
		)
	);
	$found[ $key ] = is_array( $terms ) && isset( $terms[0] ) && $terms[0] instanceof WP_Term ? $terms[0] : null;
	return $found[ $key ];
}

/**
 * The looks of the category in a language, in the tree's order (`_afd_order`): each with its id, its name (the
 * taxonomy's label) and its short name (the taxonomy's `short`, which the importer writes as `_afd_short`; the name
 * where there is none).
 *
 * @param WP_Term $category The category's term in the language.
 * @return array<string, array{id: string, name: string, short: string, term: WP_Term}>
 */
function afoideli_tiles_looks( $category ) {
	$terms = get_terms(
		array(
			'taxonomy'   => 'afd_category',
			'hide_empty' => false,
			'parent'     => (int) $category->term_id,
			'lang'       => '',
		)
	);
	$looks = array();
	foreach ( is_array( $terms ) ? $terms : array() as $term ) {
		if ( ! $term instanceof WP_Term ) {
			continue;
		}
		$uid = (string) get_term_meta( $term->term_id, '_afd_uid', true );
		if ( ! str_starts_with( $uid, AFOIDELI_TILES_CATEGORY . '/' ) ) {
			continue;
		}
		$id    = substr( $uid, strlen( AFOIDELI_TILES_CATEGORY ) + 1 );
		$short = trim( (string) get_term_meta( $term->term_id, '_afd_short', true ) );
		if ( '' === $id || ! preg_match( '/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $id ) ) {
			continue;
		}
		$looks[ $id ] = array(
			'id'    => $id,
			'name'  => $term->name,
			'short' => '' !== $short ? $short : $term->name,
			'order' => (int) get_term_meta( $term->term_id, '_afd_order', true ),
			'term'  => $term,
		);
	}
	uasort(
		$looks,
		static function ( $a, $b ) {
			return $a['order'] <=> $b['order'] ?: strcmp( $a['id'], $b['id'] );
		}
	);
	return $looks;
}

/**
 * The records of the category published in a language: its collections and its products, each once, in no order.
 *
 * @param WP_Term $term The category's term in the language.
 * @param string  $lang "el" or "en".
 * @return array{collection: array<string, array>, product: array<string, array>}
 */
function afoideli_tiles_records( $term, $lang ) {
	static $cache = array();
	if ( isset( $cache[ $lang ] ) ) {
		return $cache[ $lang ];
	}
	$found = array(
		'collection' => array(),
		'product'    => array(),
	);
	$posts = get_posts(
		array(
			'post_type'              => array( 'afd_collection', 'afd_product' ),
			'post_status'            => 'publish',
			'numberposts'            => -1,
			'fields'                 => 'ids',
			'orderby'                => 'ID',
			'order'                  => 'ASC',
			'lang'                   => '',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
			'tax_query'              => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy'         => 'afd_category',
					'field'            => 'term_id',
					'terms'            => array( (int) $term->term_id ),
					'include_children' => true,
				),
			),
			'meta_query'             => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'   => '_afd_lang',
					'value' => $lang,
				),
			),
		)
	);
	// One query for the meta of every post, not one for each.
	update_meta_cache( 'post', array_map( 'intval', $posts ) );
	foreach ( $posts as $post_id ) {
		$type = get_post_meta( (int) $post_id, '_afd_type', true );
		$uid  = get_post_meta( (int) $post_id, '_afd_uid', true );
		if ( ! isset( $found[ $type ] ) || ! is_string( $uid ) || '' === $uid || isset( $found[ $type ][ $uid ] ) ) {
			continue;
		}
		$record = afoideli_record( $type, $uid );
		if ( is_array( $record ) && ( $record['id'] ?? null ) === $uid && is_string( $record['slug'] ?? null ) && '' !== $record['slug'] ) {
			$found[ $type ][ $uid ] = $record;
		}
	}
	// A record whose own category is another is not this page's (a product takes its collection's when it has none).
	foreach ( $found['collection'] as $uid => $record ) {
		if ( AFOIDELI_TILES_CATEGORY !== ( $record['category'] ?? null ) ) {
			unset( $found['collection'][ $uid ] );
		}
	}
	foreach ( $found['product'] as $uid => $record ) {
		$category = $record['category'] ?? null;
		if ( ! is_string( $category ) || '' === $category ) {
			$parent   = is_string( $record['collection'] ?? null ) ? ( $found['collection'][ $record['collection'] ] ?? afoideli_record( 'collection', $record['collection'] ) ) : null;
			$category = is_array( $parent ) ? ( $parent['category'] ?? null ) : null;
		}
		if ( AFOIDELI_TILES_CATEGORY !== $category ) {
			unset( $found['product'][ $uid ] );
		}
	}
	$cache[ $lang ] = $found;
	return $found;
}

/**
 * The records of one page: all of the category's, or a look's: the collections whose `sub` is the look and the products
 * of those collections (the proposal's membership).
 *
 * @param array       $records afoideli_tiles_records().
 * @param string|null $look    A look's id, or null for the whole category.
 * @return array{collection: array<string, array>, product: array<string, array>}
 */
function afoideli_tiles_members( $records, $look ) {
	if ( null === $look ) {
		return $records;
	}
	$collections = array();
	foreach ( $records['collection'] as $uid => $record ) {
		if ( $look === ( $record['sub'] ?? null ) ) {
			$collections[ $uid ] = $record;
		}
	}
	$products = array();
	foreach ( $records['product'] as $uid => $record ) {
		if ( is_string( $record['collection'] ?? null ) && isset( $collections[ $record['collection'] ] ) ) {
			$products[ $uid ] = $record;
		}
	}
	return array(
		'collection' => $collections,
		'product'    => $products,
	);
}

/**
 * Whether a term of the tree has a published collection in its language: the test for the page's other language.
 *
 * @param WP_Term $term A term of afd_category.
 * @return bool
 */
function afoideli_tiles_has_collection( $term ) {
	$posts = get_posts(
		array(
			'post_type'              => 'afd_collection',
			'post_status'            => 'publish',
			'numberposts'            => 1,
			'fields'                 => 'ids',
			'lang'                   => '',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
			'update_post_meta_cache' => false,
			'tax_query'              => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy'         => 'afd_category',
					'field'            => 'term_id',
					'terms'            => array( (int) $term->term_id ),
					'include_children' => true,
				),
			),
		)
	);
	return array() !== $posts;
}

/**
 * The page a request asks for, or null: the plugin is active, the path is /categories/tiles or /categories/tiles/<look>,
 * the category (and the look) has a term in the request's language, and the page holds at least one collection: a
 * look without a collection gets no page (the proposal).
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ category, look, looks, records, langs ].
 */
function afoideli_tiles_route( $request ) {
	static $hits = array();
	if ( ! function_exists( 'afoideli_record' ) || ! is_array( $request ) || ! isset( $request['key'], $request['lang'] ) ) {
		return null;
	}
	if ( ! preg_match( '#^/categories/' . AFOIDELI_TILES_CATEGORY . '(?:/([a-z0-9]+(?:-[a-z0-9]+)*))?$#', (string) $request['key'], $match ) ) {
		return null;
	}
	$lang = (string) $request['lang'];
	$look = isset( $match[1] ) && '' !== $match[1] ? $match[1] : null;
	$key  = $lang . ':' . ( $look ?? '' );
	if ( array_key_exists( $key, $hits ) ) {
		return $hits[ $key ];
	}
	$hits[ $key ] = null;
	$category     = afoideli_tiles_term( AFOIDELI_TILES_CATEGORY, $lang );
	if ( null === $category ) {
		return null;
	}
	$looks = afoideli_tiles_looks( $category );
	if ( null !== $look && ! isset( $looks[ $look ] ) ) {
		return null;
	}
	$records = afoideli_tiles_records( $category, $lang );
	if ( array() === afoideli_tiles_members( $records, $look )['collection'] ) {
		return null;
	}
	// The other language: its term of the page, holding a published collection.
	$langs = array( $lang );
	$other = 'el' === $lang ? 'en' : 'el';
	$term  = afoideli_tiles_term( null === $look ? AFOIDELI_TILES_CATEGORY : AFOIDELI_TILES_CATEGORY . '/' . $look, $other );
	if ( null !== $term && afoideli_tiles_has_collection( $term ) ) {
		$langs[] = $other;
	}
	$hits[ $key ] = array(
		'category' => $category,
		'look'     => $look,
		'looks'    => $looks,
		'records'  => $records,
		'langs'    => $langs,
	);
	return $hits[ $key ];
}

/**
 * Whether a request names a look of the tree in its language, whatever it holds: the address of a look.
 *
 * @param array $request afoideli_current_request().
 * @return bool
 */
function afoideli_tiles_is_look( $request ) {
	if ( ! function_exists( 'afoideli_record' ) || ! preg_match( '#^/categories/' . AFOIDELI_TILES_CATEGORY . '/([a-z0-9]+(?:-[a-z0-9]+)*)$#', (string) ( $request['key'] ?? '' ), $match ) ) {
		return false;
	}
	$category = afoideli_tiles_term( AFOIDELI_TILES_CATEGORY, (string) ( $request['lang'] ?? '' ) );
	return null !== $category && isset( afoideli_tiles_looks( $category )[ $match[1] ] );
}

/**
 * WordPress's request filter for the address of a hidden look: its 404 and nothing else WordPress read from the address.
 * The router's afoideli_request_not_found keeps the term WordPress found, and Polylang would then send an English
 * address to the Greek term's.
 *
 * @param array $vars The query variables WordPress parsed.
 * @return array
 */
function afoideli_tiles_not_found( $vars ) {
	return array( 'error' => '404' ) + array_intersect_key( (array) $vars, array( 'lang' => true ) );
}

/**
 * The router's filter afoideli_family_route (inc/router.php): the tiles category where no family before it answered.
 * A look without a collection is hidden (docs/rules/standing-decisions.md: "empty sub-categories hidden"): the look line
 * leaves it out and its address is Not found, rather than WordPress's archive of the term. A page of the pack at that
 * address still answers before it.
 *
 * @param array|null $family  What an earlier family answered, or null.
 * @param array      $request afoideli_current_request().
 * @return array|null
 */
function afoideli_tiles_family_route( $family, $request ) {
	if ( null !== $family ) {
		return $family;
	}
	$hit = afoideli_tiles_route( $request );
	if ( null === $hit ) {
		if ( afoideli_tiles_is_look( $request ) ) {
			add_filter( 'request', 'afoideli_tiles_not_found' );
		}
		return null;
	}
	return array_merge( $hit, array( 'page' => 'afoideli_tiles_page' ) );
}
add_filter( 'afoideli_family_route', 'afoideli_tiles_family_route', 10, 2 );

// ------------------------------------------------------------------------------------------------- the page

/**
 * Hooks the router calls: the page record, of the shape of a page of the pack. Null when the frame of the language cannot
 * be read: the router then goes on as before.
 *
 * @param array $hit     afoideli_tiles_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_tiles_page( $hit, $request ) {
	$lang  = $request['lang'];
	$frame = afoideli_pack_page( $lang, '/__frame' );
	if ( null === $frame ) {
		return null;
	}
	$model = afoideli_tiles_model( $hit, $lang );

	ob_start();
	afoideli_tiles_print_main( $model );
	$main = (string) ob_get_clean();

	return array(
		'key'     => $request['key'],
		'lang'    => $lang,
		'status'  => 200,
		'head'    => afoideli_tiles_head( $model, $frame ),
		'css'     => $frame['css'],
		'pre'     => $frame['pre'],
		'main'    => $main,
		'post'    => $frame['post'],
		'islands' => new \stdClass(),
		'family'  => AFOIDELI_TILES_FAMILY,
	);
}

/**
 * Prints the page's main element from its model (views/tile-category.php).
 *
 * @param array $model afoideli_tiles_model().
 */
function afoideli_tiles_print_main( $model ) {
	$afoideli_tiles = $model;
	include get_template_directory() . '/views/tile-category.php';
}

/**
 * A maker of the page: its id and its name as its record writes it.
 *
 * @param string $id The brand's id.
 * @return array{id: string, name: string}
 */
function afoideli_tiles_brand( $id ) {
	static $brands = array();
	if ( ! isset( $brands[ $id ] ) ) {
		$record        = afoideli_record( 'brand', $id );
		$brands[ $id ] = array(
			'id'   => $id,
			'name' => is_array( $record ) && is_string( $record['name'] ?? null ) && '' !== $record['name'] ? $record['name'] : $id,
		);
	}
	return $brands[ $id ];
}

/**
 * The order of the collections: those with `order` first, by it; then one of each maker in turn, the makers by name and
 * each maker's collections by name, so that the first rows mix every maker (the proposal's opening view, whose exact
 * order was chosen by hand and is in no record). A collection without a picture goes last. A look keeps this order.
 *
 * @param array  $collections Collection records by id.
 * @param string $lang        "el" or "en".
 * @return string[] The ids, in order.
 */
function afoideli_tiles_collection_order( $collections, $lang ) {
	$ordered = array();
	$makers  = array();
	foreach ( $collections as $id => $record ) {
		if ( is_int( $record['order'] ?? null ) || is_float( $record['order'] ?? null ) ) {
			$ordered[ $id ] = $record['order'];
			continue;
		}
		$brand                                   = afoideli_tiles_brand( (string) ( $record['brand'] ?? '' ) );
		$makers[ $brand['name'] . "\0" . $brand['id'] ][] = $id;
	}
	asort( $ordered );
	uksort(
		$makers,
		static function ( $a, $b ) use ( $lang ) {
			return afoideli_tiles_compare( $a, $b, $lang );
		}
	);
	foreach ( $makers as $key => $ids ) {
		usort(
			$ids,
			static function ( $a, $b ) use ( $collections, $lang ) {
				return afoideli_tiles_compare( (string) $collections[ $a ]['name'], (string) $collections[ $b ]['name'], $lang ) ?: strcmp( $a, $b );
			}
		);
		$makers[ $key ] = $ids;
	}
	$list = array_keys( $ordered );
	for ( $round = 0, $left = true; $left; ++$round ) {
		$left = false;
		foreach ( $makers as $ids ) {
			if ( isset( $ids[ $round ] ) ) {
				$list[] = $ids[ $round ];
				$left   = true;
			}
		}
	}
	return afoideli_tiles_pictured_first( $list, $collections );
}

/**
 * The order of the products: one group for each collection, in the collections' order; inside a group the tile
 * collection page's order (the largest group of a type first, then `order`, then the name); then one of each group in
 * turn, so that the first rows show the makers and ranges of the opening view. A product without a picture goes last.
 *
 * @param array    $products    Product records by id.
 * @param string[] $collections The collections' ids, in order.
 * @param string   $lang        "el" or "en".
 * @return string[] The ids, in order.
 */
function afoideli_tiles_product_order( $products, $collections, $lang ) {
	$groups = array();
	foreach ( $collections as $id ) {
		$groups[ $id ] = array();
	}
	$loose = array();
	foreach ( $products as $id => $record ) {
		$set = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
		if ( isset( $groups[ $set ] ) ) {
			$groups[ $set ][] = $id;
		} else {
			$loose[] = $id;
		}
	}
	if ( array() !== $loose ) {
		$groups[''] = $loose;
	}
	foreach ( $groups as $set => $ids ) {
		$sizes = array();
		foreach ( $ids as $id ) {
			$type           = afoideli_tc_text( $products[ $id ]['type'] ?? '', 'en' );
			$sizes[ $type ] = ( $sizes[ $type ] ?? 0 ) + 1;
		}
		usort(
			$ids,
			static function ( $a, $b ) use ( $products, $sizes, $lang ) {
				$ta = afoideli_tc_text( $products[ $a ]['type'] ?? '', 'en' );
				$tb = afoideli_tc_text( $products[ $b ]['type'] ?? '', 'en' );
				if ( $ta !== $tb ) {
					return $sizes[ $tb ] <=> $sizes[ $ta ] ?: afoideli_tiles_compare( $ta, $tb, 'en' );
				}
				$oa = $products[ $a ]['order'] ?? null;
				$ob = $products[ $b ]['order'] ?? null;
				$oa = is_int( $oa ) || is_float( $oa ) ? $oa : null;
				$ob = is_int( $ob ) || is_float( $ob ) ? $ob : null;
				if ( $oa !== $ob ) {
					if ( null === $oa || null === $ob ) {
						return null === $oa ? 1 : -1;
					}
					return $oa <=> $ob;
				}
				return afoideli_tiles_compare( (string) $products[ $a ]['name'], (string) $products[ $b ]['name'], $lang ) ?: strcmp( $a, $b );
			}
		);
		$groups[ $set ] = $ids;
	}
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
	return afoideli_tiles_pictured_first( $list, $products );
}

/**
 * A list with the records that have a card picture first, each part in the order given.
 *
 * @param string[] $ids     Ids, in order.
 * @param array    $records The records by id.
 * @return string[]
 */
function afoideli_tiles_pictured_first( $ids, $records ) {
	$with    = array();
	$without = array();
	foreach ( $ids as $id ) {
		$src = $records[ $id ]['media']['card']['src'] ?? null;
		if ( is_string( $src ) && '' !== $src ) {
			$with[] = $id;
		} else {
			$without[] = $id;
		}
	}
	return array_merge( $with, $without );
}

/**
 * The evidence of a collection, as groups of the filters: one for each surface and size its format tables document, with
 * the base colours of the codes of that row (`colours[].base`, else `name`); the colours no row names, together, with no
 * surface and no size; each surface with no row, alone; and, where the record has no row at all, each size its key
 * facts list, alone. A group's surface or size is null where the record does not say it.
 *
 * @param array  $record A collection record.
 * @param string $lang   "el" or "en".
 * @param array  $greek  afoideli_tiles_greek_surfaces().
 * @return array{rows: array<int, array>, bases: array<string, string>, swatches: array<string, string>, sizes: int}
 */
function afoideli_tiles_collection_rows( $record, $lang, $greek ) {
	$bases    = array();
	$swatches = array();
	foreach ( is_array( $record['colours'] ?? null ) ? $record['colours'] : array() as $colour ) {
		if ( ! is_array( $colour ) || ! is_string( $colour['id'] ?? null ) ) {
			continue;
		}
		$base = afoideli_tiles_colour( null !== ( $colour['base'] ?? null ) ? $colour['base'] : ( $colour['name'] ?? '' ), $lang );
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

	$groups = array();
	$linked = array();
	$sizes  = array();
	$add    = static function ( $surface, $size, $colours ) use ( &$groups ) {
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
	};
	$with_rows = array();
	foreach ( is_array( $record['formats'] ?? null ) ? $record['formats'] : array() as $surface_id => $rows ) {
		$surface = '_' === (string) $surface_id || ! isset( $names[ $surface_id ] ) ? null : afoideli_tiles_surface( $names[ $surface_id ], $lang, $greek );
		foreach ( is_array( $rows ) ? $rows : array() as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$with_rows[ (string) $surface_id ] = true;
			$size                              = afoideli_tiles_size( $row['format'] ?? '', $lang );
			if ( null !== $size ) {
				$sizes[ $size[0] ] = true;
			}
			$colours = array();
			foreach ( array_keys( is_array( $row['codes'] ?? null ) ? $row['codes'] : array() ) as $colour_id ) {
				if ( isset( $bases[ $colour_id ] ) ) {
					$colours[]                       = $bases[ $colour_id ];
					$linked[ (string) $colour_id ] = true;
				}
			}
			$add( $surface, $size, $colours );
		}
	}
	$loose = array();
	foreach ( $bases as $colour_id => $base ) {
		if ( ! isset( $linked[ (string) $colour_id ] ) ) {
			$loose[] = $base;
		}
	}
	if ( array() !== $loose ) {
		$add( null, null, $loose );
	}
	foreach ( $names as $surface_id => $name ) {
		if ( ! isset( $with_rows[ (string) $surface_id ] ) ) {
			$surface = afoideli_tiles_surface( $name, $lang, $greek );
			if ( null !== $surface ) {
				$add( $surface, null, array() );
			}
		}
	}
	if ( array() === $with_rows ) {
		foreach ( afoideli_tiles_facts( $record ) as $label => $value ) {
			if ( preg_match( '/\bsizes?\b/', $label ) ) {
				foreach ( preg_split( '/,\s+|\s+·\s+/u', afoideli_tc_text( $value, $lang ) ) as $part ) {
					$size = afoideli_tiles_size( $part, $lang );
					if ( null !== $size ) {
						$add( null, $size, array() );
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
		'bases'    => $distinct,
		'swatches' => $swatches,
		'sizes'    => count( $sizes ),
	);
}

/**
 * The finishes of a product that are finishes (an article sold separately is not), by id, with the code of each row that
 * holds it.
 *
 * @param array $record A product record.
 * @return array<string, array>
 */
function afoideli_tiles_finishes( $record ) {
	$list = array();
	foreach ( is_array( $record['finishes'] ?? null ) ? $record['finishes'] : array() as $finish ) {
		if ( is_array( $finish ) && is_string( $finish['id'] ?? null ) && '' !== $finish['id'] && true !== ( $finish['separate'] ?? null ) ) {
			$list[ $finish['id'] ] = $finish;
		}
	}
	return $list;
}

/**
 * The sizes a product states where it has no format table: its first key fact of AFOIDELI_TILES_SIZE_FACTS, «Sizes»
 * split into each size.
 *
 * @param array  $facts afoideli_tiles_facts() of the product.
 * @param string $lang  "el" or "en".
 * @return array<int, array{0: string, 1: string}>
 */
function afoideli_tiles_size_facts( $facts, $lang ) {
	foreach ( AFOIDELI_TILES_SIZE_FACTS as $label ) {
		if ( ! array_key_exists( $label, $facts ) ) {
			continue;
		}
		$parts = 'sizes' === $label ? preg_split( '/\s+·\s+/u', afoideli_tc_text( $facts[ $label ], $lang ) ) : array( $facts[ $label ] );
		$sizes = array();
		foreach ( $parts as $part ) {
			$size = afoideli_tiles_size( $part, $lang );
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
 * The evidence of a product, as groups of the filters: for each row of its format table, its size and, by the row's
 * codes, its finishes, grouped by surface (the finish's `group`, else the product's key fact «Surface» or «Finish»). A
 * row that names no finish keeps its size and the product's surface. Where there is no table, the product's own size
 * fact holds every finish. A finish no row names stands with its surface and no size.
 *
 * @param array  $record A product record.
 * @param string $lang   "el" or "en".
 * @param array  $greek  afoideli_tiles_greek_surfaces().
 * @return array<int, array>
 */
function afoideli_tiles_product_rows( $record, $lang, $greek ) {
	$facts    = afoideli_tiles_facts( $record );
	$fallback = array_key_exists( 'surface', $facts ) ? afoideli_tiles_surface( $facts['surface'], $lang, $greek ) : ( array_key_exists( 'finish', $facts ) ? afoideli_tiles_surface( $facts['finish'], $lang, $greek ) : null );
	$finishes = afoideli_tiles_finishes( $record );
	$surface  = static function ( $finish ) use ( $fallback, $lang, $greek ) {
		return null !== ( $finish['group'] ?? null ) ? afoideli_tiles_surface( $finish['group'], $lang, $greek ) : $fallback;
	};

	$groups = array();
	$add    = static function ( $surface, $size, $colours ) use ( &$groups ) {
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
	};
	$linked = array();
	$rows   = is_array( $record['formats'] ?? null ) ? array_values( array_filter( $record['formats'], 'is_array' ) ) : array();
	foreach ( $rows as $row ) {
		$size  = afoideli_tiles_size( $row['format'] ?? '', $lang );
		$named = false;
		foreach ( array_keys( is_array( $row['codes'] ?? null ) ? $row['codes'] : array() ) as $finish_id ) {
			if ( ! isset( $finishes[ $finish_id ] ) ) {
				continue;
			}
			$named                           = true;
			$linked[ (string) $finish_id ] = true;
			$colour                          = afoideli_tiles_colour( $finishes[ $finish_id ]['name'] ?? '', $lang );
			$add( $surface( $finishes[ $finish_id ] ), $size, null === $colour ? array() : array( $colour ) );
		}
		if ( ! $named ) {
			$add( $fallback, $size, array() );
		}
	}
	if ( array() === $rows ) {
		$sizes = afoideli_tiles_size_facts( $facts, $lang );
		foreach ( array() !== $sizes ? $sizes : array( null ) as $size ) {
			if ( array() === $finishes ) {
				if ( null !== $fallback || null !== $size ) {
					$add( $fallback, $size, array() );
				}
				continue;
			}
			foreach ( $finishes as $finish ) {
				$colour = afoideli_tiles_colour( $finish['name'] ?? '', $lang );
				$add( $surface( $finish ), $size, null === $colour ? array() : array( $colour ) );
			}
		}
	} else {
		foreach ( $finishes as $finish_id => $finish ) {
			if ( ! isset( $linked[ (string) $finish_id ] ) ) {
				$colour = afoideli_tiles_colour( $finish['name'] ?? '', $lang );
				$add( $surface( $finish ), null, null === $colour ? array() : array( $colour ) );
			}
		}
	}
	return array_values( $groups );
}

/**
 * A product card's line: its type, its sizes and its thicknesses, as the proposal draws it («Διακοσμητικό · 37x46 ·
 * 9 mm»). The sizes and thicknesses of the rows that hold a code of a finish (every row where none does), each once, in
 * the record's order; where there is no row, the key facts' size and thickness when they are short.
 *
 * @param array  $record A product record.
 * @param string $lang   "el" or "en".
 * @return string
 */
function afoideli_tiles_type_line( $record, $lang ) {
	$parts    = array( trim( afoideli_tc_text( $record['type'] ?? '', $lang ) ) );
	$finishes = afoideli_tiles_finishes( $record );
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
		$size = trim( afoideli_tc_nbsp( afoideli_tc_text( $row['format'] ?? '', $lang ) ) );
		if ( '' !== $size && ! in_array( $size, $sizes, true ) ) {
			$sizes[] = $size;
		}
		$mm = afoideli_tc_mm( $row['thickness'] ?? null, $lang );
		if ( '' !== $mm && ! in_array( $mm, $thick, true ) ) {
			$thick[] = $mm;
		}
	}
	if ( array() === $rows ) {
		$facts = afoideli_tiles_facts( $record );
		foreach ( array( 'nominal size', 'size', 'sizes' ) as $label ) {
			if ( array_key_exists( $label, $facts ) ) {
				$size = trim( afoideli_tc_nbsp( afoideli_tc_text( $facts[ $label ], $lang ) ) );
				if ( '' !== $size && mb_strlen( $size, 'UTF-8' ) <= AFOIDELI_TILES_SHORT ) {
					$sizes[] = $size;
				}
				break;
			}
		}
		if ( array_key_exists( 'thickness', $facts ) ) {
			$mm = trim( afoideli_tc_nbsp( afoideli_tc_text( $facts['thickness'], $lang ) ) );
			if ( '' !== $mm && mb_strlen( $mm, 'UTF-8' ) <= AFOIDELI_TILES_SHORT ) {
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
 * once: its colour, its photograph (null where it has none), its code, its surface and its size, as keys of the page's
 * choices. Empty where no finish has a photograph: the card then keeps its own picture whatever is chosen (a shared
 * drawing among them).
 *
 * @param array  $record A product record.
 * @param string $lang   "el" or "en".
 * @param array  $greek  afoideli_tiles_greek_surfaces().
 * @return array<int, array{colour: string, src: string|null, code: string, surface: string|null, size: string|null}>
 */
function afoideli_tiles_photos( $record, $lang, $greek ) {
	$gallery  = is_array( $record['gallery'] ?? null ) ? $record['gallery'] : array();
	$finishes = afoideli_tiles_finishes( $record );
	$any      = false;
	foreach ( $finishes as $finish ) {
		$image = $finish['image'] ?? null;
		if ( is_int( $image ) && is_string( $gallery[ $image ]['src'] ?? null ) && '' !== $gallery[ $image ]['src'] ) {
			$any = true;
			break;
		}
	}
	if ( ! $any ) {
		return array();
	}
	$facts    = afoideli_tiles_facts( $record );
	$fallback = array_key_exists( 'surface', $facts ) ? afoideli_tiles_surface( $facts['surface'], $lang, $greek ) : ( array_key_exists( 'finish', $facts ) ? afoideli_tiles_surface( $facts['finish'], $lang, $greek ) : null );
	$rows     = is_array( $record['formats'] ?? null ) ? array_values( array_filter( $record['formats'], 'is_array' ) ) : array();
	$list     = array();
	foreach ( $finishes as $finish_id => $finish ) {
		$colour = afoideli_tiles_colour( $finish['name'] ?? '', $lang );
		if ( null === $colour ) {
			continue;
		}
		$image   = $finish['image'] ?? null;
		$src     = is_int( $image ) && is_string( $gallery[ $image ]['src'] ?? null ) && '' !== $gallery[ $image ]['src'] ? $gallery[ $image ]['src'] : null;
		$surface = null !== ( $finish['group'] ?? null ) ? afoideli_tiles_surface( $finish['group'], $lang, $greek ) : $fallback;
		$found   = false;
		foreach ( $rows as $row ) {
			$code = $row['codes'][ $finish_id ] ?? null;
			if ( is_string( $code ) && '' !== $code ) {
				$size   = afoideli_tiles_size( $row['format'] ?? '', $lang );
				$list[] = array(
					'colour'  => $colour[0],
					'src'     => $src,
					'code'    => $code,
					'surface' => null === $surface ? null : $surface[0],
					'size'    => null === $size ? null : $size[0],
				);
				$found  = true;
			}
		}
		if ( ! $found ) {
			$list[] = array(
				'colour'  => $colour[0],
				'src'     => $src,
				'code'    => '',
				'surface' => null === $surface ? null : $surface[0],
				'size'    => null,
			);
		}
	}
	return $list;
}

/**
 * Everything the template prints, worked out from the records: no HTML here, only values.
 *
 * @param array  $hit  afoideli_tiles_route().
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_tiles_model( $hit, $lang ) {
	$labels  = afoideli_tiles_labels( $lang );
	$prefix  = 'en' === $lang ? '/en' : '';
	$base    = $prefix . '/categories/' . AFOIDELI_TILES_CATEGORY;
	$look    = null !== $hit['look'] ? $hit['looks'][ $hit['look'] ] : null;
	$records = $hit['records'];
	$page    = afoideli_tiles_members( $records, $hit['look'] );
	// The Greek of the surfaces, from every tile product, so that a look shows the words the whole category shows.
	$greek = 'el' === $lang ? afoideli_tiles_greek_surfaces( $records['product'] ) : array();

	// The page's lists of choices: for each key its words, how many collections and products hold it.
	$choices = array(
		'maker'   => array(),
		'colour'  => array(),
		'surface' => array(),
		'size'    => array(),
	);
	$note    = static function ( $facet, $choice, $kind ) use ( &$choices ) {
		list( $key, $text ) = $choice;
		if ( ! isset( $choices[ $facet ][ $key ] ) ) {
			$choices[ $facet ][ $key ] = array(
				'words'      => array(),
				'collection' => array(),
				'product'    => array(),
			);
		}
		$choices[ $facet ][ $key ]['words'][ $text ] = ( $choices[ $facet ][ $key ]['words'][ $text ] ?? 0 ) + 1;
		return $key;
	};
	$hold    = static function ( $facet, $key, $kind, $id ) use ( &$choices ) {
		$choices[ $facet ][ $key ][ $kind ][ $id ] = true;
	};

	// The collections, in their order.
	$collections = array();
	$order       = afoideli_tiles_collection_order( $page['collection'], $lang );
	$counts      = array();
	foreach ( $page['product'] as $record ) {
		$set            = (string) ( $record['collection'] ?? '' );
		$counts[ $set ] = ( $counts[ $set ] ?? 0 ) + 1;
	}
	foreach ( $order as $id ) {
		$record   = $page['collection'][ $id ];
		$brand    = afoideli_tiles_brand( (string) ( $record['brand'] ?? '' ) );
		$evidence = afoideli_tiles_collection_rows( $record, $lang, $greek );
		$facts    = array();
		if ( array() !== $evidence['bases'] ) {
			$facts[] = afoideli_tiles_count( $labels, 'colours', count( $evidence['bases'] ) );
		}
		if ( $evidence['sizes'] > 0 ) {
			$facts[] = afoideli_tiles_count( $labels, 'sizes', $evidence['sizes'] );
		} elseif ( ! empty( $counts[ $id ] ) ) {
			$facts[] = afoideli_tiles_count( $labels, 'products', $counts[ $id ] );
		}
		$note( 'maker', array( $brand['id'], $brand['name'] ), 'collection' );
		$hold( 'maker', $brand['id'], 'collection', $id );
		foreach ( $evidence['rows'] as $row ) {
			foreach ( array( 'surface', 'size' ) as $facet ) {
				if ( null !== $row[ $facet ] ) {
					$hold( $facet, $note( $facet, $row[ $facet ], 'collection' ), 'collection', $id );
				}
			}
			foreach ( $row['colours'] as $colour ) {
				$hold( 'colour', $note( 'colour', $colour, 'collection' ), 'collection', $id );
			}
		}
		$collections[] = array(
			'id'       => (string) $id,
			'name'     => (string) $record['name'],
			'brand'    => $brand,
			'path'     => $prefix . '/collections/' . $record['slug'],
			'summary'  => trim( afoideli_tc_text( $record['summary'] ?? '', $lang ) ),
			'picture'  => afoideli_tiles_picture( $record, $lang ),
			'facts'    => $facts,
			'rows'     => $evidence['rows'],
			'swatches' => $evidence['swatches'],
		);
	}

	// The products, in their order.
	$products = array();
	foreach ( afoideli_tiles_product_order( $page['product'], $order, $lang ) as $id ) {
		$record = $page['product'][ $id ];
		$brand  = afoideli_tiles_brand( (string) ( $record['brand'] ?? '' ) );
		$set    = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
		$parent = '' !== $set && isset( $page['collection'][ $set ] ) ? (string) $page['collection'][ $set ]['name'] : '';
		$rows   = afoideli_tiles_product_rows( $record, $lang, $greek );
		$note( 'maker', array( $brand['id'], $brand['name'] ), 'product' );
		$hold( 'maker', $brand['id'], 'product', $id );
		foreach ( $rows as $row ) {
			foreach ( array( 'surface', 'size' ) as $facet ) {
				if ( null !== $row[ $facet ] ) {
					$hold( $facet, $note( $facet, $row[ $facet ], 'product' ), 'product', $id );
				}
			}
			foreach ( $row['colours'] as $colour ) {
				$hold( 'colour', $note( 'colour', $colour, 'product' ), 'product', $id );
			}
		}
		$picture    = afoideli_tiles_picture( $record, $lang );
		$products[] = array(
			'id'      => (string) $id,
			'name'    => (string) $record['name'],
			'brand'   => $brand,
			'set'     => $set,
			'line'    => '' !== $parent ? $brand['name'] . ' · ' . $parent : $brand['name'],
			'path'    => $prefix . '/products/' . $record['slug'],
			'type'    => afoideli_tiles_type_line( $record, $lang ),
			'picture' => $picture,
			'contain' => 'context' !== ( $record['imageMode'] ?? 'isolated' ),
			'rows'    => $rows,
			'photos'  => '' !== $picture['url'] ? afoideli_tiles_photos( $record, $lang, $greek ) : array(),
		);
	}

	// The lists: makers by name; the others by how many collections document a value, then by its words. Each value is
	// shown in its most frequent words. A list with fewer than two values is not offered (docs/rules/content.md).
	$lists = array();
	$ids   = array();
	foreach ( $choices as $facet => $values ) {
		$entries = array();
		foreach ( $values as $key => $value ) {
			arsort( $value['words'] );
			$entries[] = array(
				'key'         => (string) $key,
				'text'        => (string) array_key_first( $value['words'] ),
				'collections' => count( $value['collection'] ),
			);
		}
		usort(
			$entries,
			static function ( $a, $b ) use ( $facet, $lang ) {
				if ( 'maker' !== $facet && $a['collections'] !== $b['collections'] ) {
					return $b['collections'] <=> $a['collections'];
				}
				return afoideli_tiles_compare( $a['text'], $b['text'], $lang ) ?: strcmp( $a['key'], $b['key'] );
			}
		);
		$ids[ $facet ] = array();
		foreach ( $entries as $at => $entry ) {
			$ids[ $facet ][ $entry['key'] ] = $at + 1;
		}
		$lists[ $facet ] = count( $entries ) >= 2 ? $entries : array();
	}

	// Each card's evidence, as numbers into the lists («surface,size,colour…» for each group, «;» between groups; 0 where
	// the record does not say), its maker's number, and a collection's samples by colour.
	$encode = static function ( $rows ) use ( $ids ) {
		$groups = array();
		foreach ( $rows as $row ) {
			$numbers = array(
				null === $row['surface'] ? 0 : $ids['surface'][ $row['surface'][0] ],
				null === $row['size'] ? 0 : $ids['size'][ $row['size'][0] ],
			);
			foreach ( $row['colours'] as $colour ) {
				$numbers[] = $ids['colour'][ $colour[0] ];
			}
			$groups[] = implode( ',', $numbers );
		}
		return implode( ';', $groups );
	};
	foreach ( $collections as $at => $card ) {
		$samples = array();
		foreach ( $card['swatches'] as $key => $swatch ) {
			if ( isset( $ids['colour'][ $key ] ) && preg_match( '#^/[^\s:]+$#', $swatch ) ) {
				$samples[] = $ids['colour'][ $key ] . ':' . $swatch;
			}
		}
		$collections[ $at ]['maker']   = $ids['maker'][ $card['brand']['id'] ];
		$collections[ $at ]['options'] = $encode( $card['rows'] );
		$collections[ $at ]['samples'] = implode( ' ', $samples );
		unset( $collections[ $at ]['rows'], $collections[ $at ]['swatches'] );
	}
	$photos = array();
	foreach ( $products as $at => $card ) {
		$products[ $at ]['maker']   = $ids['maker'][ $card['brand']['id'] ];
		$products[ $at ]['options'] = $encode( $card['rows'] );
		if ( array() !== $card['photos'] ) {
			// A photograph in the folder of the card's picture is written by its file name, any other by its path.
			$folder = substr( $card['picture']['src'], 0, (int) strrpos( $card['picture']['src'], '/' ) + 1 );
			$list   = array();
			foreach ( $card['photos'] as $photo ) {
				$src    = $photo['src'];
				$list[] = array(
					$ids['colour'][ $photo['colour'] ] ?? 0,
					null === $src ? 0 : ( '' !== $folder && str_starts_with( $src, $folder ) && ! str_contains( substr( $src, strlen( $folder ) ), '/' ) ? substr( $src, strlen( $folder ) ) : $src ),
					$photo['code'],
					null === $photo['surface'] ? 0 : ( $ids['surface'][ $photo['surface'] ] ?? 0 ),
					null === $photo['size'] ? 0 : ( $ids['size'][ $photo['size'] ] ?? 0 ),
				);
			}
			$photos[ $card['id'] ] = $list;
		}
		unset( $products[ $at ]['rows'], $products[ $at ]['photos'] );
	}

	// The line of looks: All, then each look that has a collection in this language, in the tree's order.
	$looks = array(
		array(
			'id'      => '',
			'label'   => $labels['all'],
			'aria'    => $labels['all_label'],
			'path'    => $base,
			'current' => null === $look,
		),
	);
	foreach ( $hit['looks'] as $id => $entry ) {
		if ( array() === afoideli_tiles_members( $records, $id )['collection'] ) {
			continue;
		}
		$looks[] = array(
			'id'      => $id,
			'label'   => $entry['short'],
			'aria'    => '',
			'path'    => $base . '/' . $id,
			'current' => null !== $look && $look['id'] === $id,
		);
	}

	$name = $hit['category']->name;
	return array(
		'lang'        => $lang,
		'langs'       => $hit['langs'],
		'labels'      => $labels,
		'name'        => $name,
		'look'        => null === $look ? null : array(
			'id'   => $look['id'],
			'name' => $look['name'],
		),
		'base'        => $base,
		'path'        => null === $look ? $base : $base . '/' . $look['id'],
		'home'        => array(
			'label' => afoideli_word( $lang, 'site.common.home', 'en' === $lang ? 'Home' : 'Αρχική' ),
			'path'  => '' === $prefix ? '/' : '/en',
		),
		'trail'       => afoideli_word( $lang, 'site.shell.breadcrumb', 'en' === $lang ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' ),
		'looks'       => $looks,
		'collections' => $collections,
		'products'    => $products,
		'lists'       => $lists,
		'photos'      => $photos,
		'example'     => array() !== $collections ? sprintf( $labels['example'], $collections[0]['name'] ) : '',
		'assist'      => afoideli_tiles_assist( $lang ),
	);
}

/**
 * The assistance band under the lists, as the pack's own page of this category carries it: its title and sentence are
 * the site's settings (`assist.title`, `assist.body`), which the pack holds and WordPress does not import (D-064). At
 * the production stage a line that is still «[PLACEHOLDER] …» is left out (docs/rules/content.md). The link to the
 * contact page is the site's own words.
 *
 * @param string $lang "el" or "en".
 * @return array{title: string, body: string, action: string, path: string}
 */
function afoideli_tiles_assist( $lang ) {
	$band = array(
		'title'  => '',
		'body'   => '',
		'action' => afoideli_word( $lang, 'ds.book', 'en' === $lang ? 'Book a visit' : 'Κλείστε ραντεβού' ),
		'path'   => 'en' === $lang ? '/en/contact' : '/contact',
	);
	$page = afoideli_pack_page( $lang, '/categories/' . AFOIDELI_TILES_CATEGORY );
	$main = is_array( $page ) && is_string( $page['main'] ?? null ) ? $page['main'] : '';
	if ( preg_match( '#<aside class="ad-assist"\s*>(.*?)</aside\s*>#s', $main, $aside ) ) {
		$plain = static function ( $html ) {
			return trim( html_entity_decode( wp_strip_all_tags( (string) $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		};
		if ( preg_match( '#<h2[^>]*>(.*?)</h2\s*>#s', $aside[1], $match ) ) {
			$band['title'] = $plain( $match[1] );
		}
		if ( preg_match( '#<p[^>]*>(.*?)</p\s*>#s', $aside[1], $match ) ) {
			$band['body'] = $plain( $match[1] );
		}
	}
	if ( 'production' === afoideli_stage() ) {
		foreach ( array( 'title', 'body' ) as $key ) {
			if ( str_starts_with( $band[ $key ], '[PLACEHOLDER]' ) ) {
				$band[ $key ] = '';
			}
		}
	}
	return $band;
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * A list joined as a sentence: "a, b και c" / "a, b and c".
 *
 * @param string[] $items  The items.
 * @param array    $labels afoideli_tiles_labels().
 * @return string
 */
function afoideli_tiles_series( $items, $labels ) {
	$items = array_values( $items );
	if ( count( $items ) < 2 ) {
		return implode( '', $items );
	}
	$last = array_pop( $items );
	return implode( ', ', $items ) . ' ' . $labels['and'] . ' ' . $last;
}

/**
 * The page's heading as one line: «Πλακάκια», or «Πλακάκια · Όψη terracotta» on a look's page.
 *
 * @param array $model afoideli_tiles_model().
 * @return string
 */
function afoideli_tiles_heading( $model ) {
	return null === $model['look'] ? $model['name'] : $model['name'] . ' · ' . $model['look']['name'];
}

/**
 * The page's description, from what the page shows: its heading, the counts of its two views and its makers. «Πλακάκια:
 * 148 συλλογές και 551 προϊόντα των Ceramica Sant'Agostino, Florim, Kronos, Mutina, Provenza και WOW Design.»
 *
 * @param array $model afoideli_tiles_model().
 * @return string
 */
function afoideli_tiles_description( $model ) {
	$labels = $model['labels'];
	$counts = array( afoideli_tiles_count( $labels, 'coll', count( $model['collections'] ) ) );
	if ( array() !== $model['products'] ) {
		$counts[] = afoideli_tiles_count( $labels, 'products', count( $model['products'] ) );
	}
	$makers = array();
	foreach ( array_merge( $model['collections'], $model['products'] ) as $card ) {
		$makers[ $card['brand']['id'] ] = $card['brand']['name'];
	}
	uasort(
		$makers,
		static function ( $a, $b ) use ( $model ) {
			return afoideli_tiles_compare( $a, $b, $model['lang'] );
		}
	);
	return sprintf( $labels['description'], afoideli_tiles_heading( $model ), afoideli_tiles_series( $counts, $labels ), afoideli_tiles_series( $makers, $labels ) );
}

/**
 * The page's head, of the shape of a pack page's (inc/head.php prints it): title, description, canonical, the other
 * language, Open Graph, preloads, `noindex` and `ld` (the JSON-LD), as the tile collection's (D-031).
 *
 * @param array $model afoideli_tiles_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_tiles_head( $model, $frame ) {
	$labels      = $model['labels'];
	$title       = ( null === $model['look'] ? '' : $model['look']['name'] . ' · ' ) . $model['name'] . ' · ' . $labels['business'];
	$description = afoideli_tiles_description( $model );

	$el         = '/categories/' . AFOIDELI_TILES_CATEGORY . ( null === $model['look'] ? '' : '/' . $model['look']['id'] );
	$alternates = array();
	if ( in_array( 'el', $model['langs'], true ) ) {
		$alternates['el'] = $el;
	}
	if ( in_array( 'en', $model['langs'], true ) ) {
		$alternates['en'] = '/en' . $el;
	}
	if ( isset( $alternates['el'] ) && count( $alternates ) > 1 ) {
		$alternates['x-default'] = $el;
	}

	$canonical = afoideli_url( $model['path'] );
	$og        = array(
		'og:type'        => 'website',
		'og:title'       => $title,
		'og:url'         => $canonical,
		'og:description' => $description,
	);
	// The social picture: the first collection's card, the first picture the page shows.
	$picture = null;
	foreach ( $model['collections'] as $collection ) {
		if ( '' !== $collection['picture']['url'] ) {
			$picture = $collection['picture'];
			break;
		}
	}
	if ( null !== $picture ) {
		$og['og:image'] = $picture['url'];
		if ( $picture['width'] > 0 && $picture['height'] > 0 ) {
			$og['og:image:width']  = (string) $picture['width'];
			$og['og:image:height'] = (string) $picture['height'];
		}
		if ( '' !== $picture['alt'] ) {
			$og['og:image:alt'] = $picture['alt'];
		}
	}

	$preload = is_array( $frame['head']['preload'] ?? null ) ? $frame['head']['preload'] : array();
	if ( null !== $picture ) {
		$preload[] = array(
			'as'            => 'image',
			'href'          => $picture['url'],
			'fetchpriority' => 'high',
		);
	}

	return array(
		'title'       => $title,
		'description' => $description,
		'canonical'   => $model['path'],
		'alternates'  => $alternates,
		'og'          => $og,
		'preload'     => $preload,
		'noindex'     => 'production' !== afoideli_stage(),
		'ld'          => afoideli_tiles_structured_data( $model, $description, $canonical, $picture ),
	);
}

/**
 * The structured data: a CollectionPage whose main entity is the list of the page's collections, each by its maker,
 * name and address, and a BreadcrumbList matching the trail. Nothing sold: no Product, Offer, price, availability,
 * rating, GTIN or code. The products are not listed: the page opens on its collections (D-066's rule for the taps).
 *
 * @param array      $model       afoideli_tiles_model().
 * @param string     $description The page's description.
 * @param string     $canonical   The page's address.
 * @param array|null $picture     The social picture.
 * @return array
 */
function afoideli_tiles_structured_data( $model, $description, $canonical, $picture ) {
	$page = array(
		'@type'       => 'CollectionPage',
		'@id'         => $canonical . '#page',
		'url'         => $canonical,
		'name'        => afoideli_tiles_heading( $model ),
		'description' => $description,
		'inLanguage'  => $model['lang'],
		'breadcrumb'  => array( '@id' => $canonical . '#breadcrumb' ),
	);
	if ( null !== $picture ) {
		$page['image'] = $picture['url'];
	}
	$items = array();
	foreach ( $model['collections'] as $index => $collection ) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $index + 1,
			'name'     => $collection['brand']['name'] . ' ' . $collection['name'],
			'url'      => afoideli_url( $collection['path'] ),
		);
	}
	$page['mainEntity'] = array(
		'@type'           => 'ItemList',
		'numberOfItems'   => count( $items ),
		'itemListElement' => $items,
	);
	$trail = array(
		array(
			'@type'    => 'ListItem',
			'position' => 1,
			'name'     => $model['home']['label'],
			'item'     => afoideli_url( $model['home']['path'] ),
		),
		array(
			'@type'    => 'ListItem',
			'position' => 2,
			'name'     => $model['name'],
			'item'     => afoideli_url( $model['base'] ),
		),
	);
	if ( null !== $model['look'] ) {
		$trail[] = array(
			'@type'    => 'ListItem',
			'position' => 3,
			'name'     => $model['look']['name'],
			'item'     => $canonical,
		);
	}
	return array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			$page,
			array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $canonical . '#breadcrumb',
				'itemListElement' => $trail,
			),
		),
	);
}

// ------------------------------------------------------------------------------------------------- hooks

/**
 * Whether the current page is one of this family.
 *
 * @return bool
 */
function afoideli_tiles_is_current() {
	$page = afoideli_page();
	return is_array( $page ) && AFOIDELI_TILES_FAMILY === ( $page['family'] ?? null );
}

/**
 * The family's sheet, after the theme's own, on this family's pages only.
 */
function afoideli_tiles_enqueue() {
	if ( ! afoideli_tiles_is_current() ) {
		return;
	}
	$file = 'assets/css/tile-category.css';
	wp_enqueue_style( 'afoideli-tile-category', get_template_directory_uri() . '/' . $file, array( 'afoideli-menu' ), afoideli_asset_version( $file ) );
}
add_action( 'wp_enqueue_scripts', 'afoideli_tiles_enqueue', 21 );

/**
 * The family's script, after the theme's own, on this family's pages only (inc/enqueue.php, afoideli_page_scripts).
 *
 * @param string[]   $files  Paths relative to the theme.
 * @param array|null $record The page record.
 * @return string[]
 */
function afoideli_tiles_scripts( $files, $record ) {
	if ( is_array( $record ) && AFOIDELI_TILES_FAMILY === ( $record['family'] ?? null ) ) {
		$files[] = 'assets/js/tile-category.js';
	}
	return $files;
}
add_filter( 'afoideli_page_scripts', 'afoideli_tiles_scripts', 10, 2 );
