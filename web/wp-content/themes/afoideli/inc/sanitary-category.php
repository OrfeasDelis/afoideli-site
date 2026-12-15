<?php
/**
 * The sanitary category page family (docs/design/pages/SANITARY_CATEGORY.md): /categories/sanitary/ and
 * /en/categories/sanitary/, and one page for each sub-category of the taxonomy, /categories/sanitary/<sub>/ (Toilets,
 * Bidets, Washbasins, Bathtubs), drawn from the records of the collections and products whose category is sanitary.
 * Every sanitary collection and product the plugin holds is on it, and a sub-category added to
 * content/taxonomy/categories.json gets its page and its link.
 *
 * How it joins the theme: as the tiles category does (D-093). The router asks the filter afoideli_family_route, and
 * afoideli_sanitary_family_route() answers it where the plugin holds the category and, on the whole category's page, at
 * least one collection; this file then builds a page record of the shape of a page of the pack and the router hands it
 * to views/pack-page.php. `main` is views/sanitary-category.php, printed from the records.
 *
 * Membership of a sub-category (D-100): a product's own `subs` first; where it has none, its collection's `sub`. A
 * collection is on a sub-category's page when one of its products is, or when its own `sub` is the sub-category. Every
 * sub-category has a page and a link, by the owner's word ("add a bathtub category"): one that holds nothing says so and
 * is kept out of search engines (D-101).
 *
 * What the filters read is worked out here, never in the script: each product card carries its maker, collection, type
 * line, kind and mountings as values, and its finishes as numbers into the page's finish list (`data-tone`), so that
 * the script compares values and never words (the specification, "The filters").
 *
 * Nothing here writes to the database. No record is named. The small readers of a record's values are the tile
 * collection's and the tiles category's (afoideli_tc_text(), afoideli_tc_media(), afoideli_tiles_term(),
 * afoideli_tiles_compare(), afoideli_tiles_facts(), afoideli_tiles_picture(), afoideli_tiles_brand(),
 * afoideli_tiles_key(), afoideli_tiles_has_collection(), afoideli_tiles_not_found(), afoideli_tiles_series()), called,
 * not copied: those files are locked.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it. */
const AFOIDELI_SANITARY_FAMILY = 'sanitary-category';

/** The category this family draws: an id of content/taxonomy/categories.json, not a record. */
const AFOIDELI_SANITARY_CATEGORY = 'sanitary';

/** The kinds of piece, in the filter's order (lib/content/constants.ts, SANITARY_KINDS). */
const AFOIDELI_SANITARY_KINDS = array( 'wc', 'bidet', 'basin', 'seat', 'vanity', 'fitting', 'bath' );

/** The mountings, in the filter's order (lib/content/constants.ts, MOUNTINGS). */
const AFOIDELI_SANITARY_MOUNTINGS = array( 'wall-hung', 'floor-standing', 'back-to-wall', 'freestanding', 'countertop', 'semi-recessed', 'undercounter', 'pedestal' );

/** The key facts a product card states, by their English label in lower case: its code, then its whole dimensions. */
const AFOIDELI_SANITARY_CODE_FACTS = array( 'code', 'article codes' );

/**
 * The family's interface words, from the proposal's "Interface wording for approval". Content never comes from here.
 *
 * @param string $lang "el" or "en".
 * @return array<string, mixed>
 */
function afoideli_sanitary_labels( $lang ) {
	$el = array(
		'all'            => 'Όλα',
		'card_size'      => 'Μέγεθος καρτών',
		'larger'         => 'Μεγαλύτερες κάρτες',
		'smaller'        => 'Μικρότερες κάρτες',
		'columns'        => 'Στήλες',
		'views'          => 'Προβολή καταλόγου',
		'collections'    => 'Συλλογές',
		'products'       => 'Προϊόντα',
		'filters'        => 'Φίλτρα',
		'more'           => 'Περισσότερα ',
		'search'         => 'Αναζήτηση',
		'line'           => 'Τύπος',
		'maker'          => 'Εργοστάσιο',
		'set'            => 'Συλλογή',
		'all_sets'       => 'Όλες οι συλλογές',
		'finish'         => 'Φινίρισμα',
		'kind'           => 'Είδος',
		'mount'          => 'Τοποθέτηση',
		'query'          => 'Όνομα, τύπος ή κωδικός',
		'example'        => 'π.χ. %s',
		'search_line'    => 'Αναζήτηση στον τύπο',
		'search_finish'  => 'Αναζήτηση φινιρίσματος',
		'apply'          => 'Προβολή αποτελεσμάτων',
		'clear'          => 'Καθαρισμός',
		'remove'         => 'Αφαίρεση',
		'close'          => 'Κλείσιμο',
		'no_options'     => 'Δεν βρέθηκαν επιλογές.',
		'empty'          => 'Δεν βρέθηκαν προϊόντα για αυτές τις επιλογές.',
		'single'         => 'προϊόν',
		'plural'         => 'προϊόντα',
		'finish_one'     => '%d φινίρισμα',
		'finish_other'   => '%d φινιρίσματα',
		'products_one'   => '%d προϊόν',
		'products_other' => '%d προϊόντα',
		'coll_one'       => '%d συλλογή',
		'coll_other'     => '%d συλλογές',
		'more_c'         => 'Περισσότερες συλλογές',
		'more_p'         => 'Περισσότερα προϊόντα',
		'view_product'   => 'Δείτε το προϊόν',
		'view_set'       => 'Δείτε τη συλλογή',
		'set_products'   => 'Προϊόντα συλλογής',
		'finish_note'    => 'Τα δείγματα δείχνουν την επιλογή σας. Οι φωτογραφίες μπορεί να δείχνουν άλλο φινίρισμα.',
		'none_yet'       => 'Δεν υπάρχουν ακόμη %s στον κατάλογο.',
		'back_all'       => 'Όλα τα είδη υγιεινής',
		'description'    => '%1$s: %2$s των %3$s.',
		'and'            => 'και',
		'pending'        => 'Εικόνα σε αναμονή',
		'save'           => 'Προσθήκη στη λίστα επιλογών',
		'business'       => 'Αφοί Δελή',
		'kinds'          => array(
			'wc'      => 'Λεκάνη',
			'bidet'   => 'Μπιντέ',
			'basin'   => 'Νιπτήρας',
			'seat'    => 'Κάθισμα',
			'vanity'  => 'Νιπτήρας με έπιπλο',
			'fitting' => 'Αξεσουάρ',
			'bath'    => 'Μπανιέρα',
		),
		'mountings'      => array(
			'wall-hung'      => 'Κρεμαστή',
			'floor-standing' => 'Δαπέδου',
			'back-to-wall'   => 'Σε επαφή με τον τοίχο',
			'freestanding'   => 'Ελεύθερη',
			'countertop'     => 'Επικαθήμενη',
			'semi-recessed'  => 'Ημιεντοιχισμένη',
			'undercounter'   => 'Κάτω από πάγκο',
			'pedestal'       => 'Με κολώνα',
		),
	);
	$en = array(
		'all'            => 'All',
		'card_size'      => 'Card size',
		'larger'         => 'Larger cards',
		'smaller'        => 'Smaller cards',
		'columns'        => 'Columns',
		'views'          => 'Catalogue view',
		'collections'    => 'Collections',
		'products'       => 'Products',
		'filters'        => 'Filters',
		'more'           => 'More ',
		'search'         => 'Search',
		'line'           => 'Type',
		'maker'          => 'Maker',
		'set'            => 'Collection',
		'all_sets'       => 'All collections',
		'finish'         => 'Finish',
		'kind'           => 'Kind',
		'mount'          => 'Mounting',
		'query'          => 'Name, type or code',
		'example'        => 'e.g. %s',
		'search_line'    => 'Search type lines',
		'search_finish'  => 'Search finishes',
		'apply'          => 'Show results',
		'clear'          => 'Clear all',
		'remove'         => 'Remove',
		'close'          => 'Close',
		'no_options'     => 'No matching options.',
		'empty'          => 'No products match these choices.',
		'single'         => 'product',
		'plural'         => 'products',
		'finish_one'     => '%d finish',
		'finish_other'   => '%d finishes',
		'products_one'   => '%d product',
		'products_other' => '%d products',
		'coll_one'       => '%d collection',
		'coll_other'     => '%d collections',
		'more_c'         => 'More collections',
		'more_p'         => 'More products',
		'view_product'   => 'View product',
		'view_set'       => 'View collection',
		'set_products'   => 'Collection products',
		'finish_note'    => 'Swatches show your selection. Photos may show another finish.',
		'none_yet'       => 'There are no %s in the catalogue yet.',
		'back_all'       => 'All sanitary ware',
		'description'    => '%1$s: %2$s by %3$s.',
		'and'            => 'and',
		'pending'        => 'Image pending',
		'save'           => 'Add to saved list',
		'business'       => 'Afoi Deli',
		'kinds'          => array(
			'wc'      => 'WC',
			'bidet'   => 'Bidet',
			'basin'   => 'Washbasin',
			'seat'    => 'Seat',
			'vanity'  => 'Washbasin with cabinet',
			'fitting' => 'Fitting',
			'bath'    => 'Bathtub',
		),
		'mountings'      => array(
			'wall-hung'      => 'Wall-hung',
			'floor-standing' => 'Floor-standing',
			'back-to-wall'   => 'Back to wall',
			'freestanding'   => 'Freestanding',
			'countertop'     => 'On top',
			'semi-recessed'  => 'Semi-recessed',
			'undercounter'   => 'Undercounter',
			'pedestal'       => 'Pedestal',
		),
	);
	$labels = 'en' === $lang ? $en : $el;
	// The site's own words where the theme already has them.
	$labels['save']    = afoideli_word( $lang, 'ds.save', $labels['save'] );
	$labels['pending'] = afoideli_word( $lang, 'ds.imagePending', $labels['pending'] );
	return $labels;
}

/**
 * A count with its word: «21 φινιρίσματα», «1 προϊόν».
 *
 * @param array  $labels afoideli_sanitary_labels().
 * @param string $key    "finish", "products", "coll".
 * @param int    $count  The count.
 * @return string
 */
function afoideli_sanitary_count( $labels, $key, $count ) {
	return sprintf( 1 === $count ? $labels[ $key . '_one' ] : $labels[ $key . '_other' ], $count );
}

/**
 * Up to $n entries of a list, evenly spaced, first and last included, in the list's order.
 *
 * @param array $list The list.
 * @param int   $n    How many.
 * @return array
 */
function afoideli_sanitary_spaced( $list, $n ) {
	$list  = array_values( $list );
	$count = count( $list );
	if ( $count <= $n ) {
		return $list;
	}
	$out = array();
	for ( $i = 0; $i < $n; ++$i ) {
		$out[] = $list[ (int) round( $i * ( $count - 1 ) / ( $n - 1 ) ) ];
	}
	return $out;
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * The sub-categories of the category in a language, in the tree's order: each with its id and its name.
 *
 * @param WP_Term $category The category's term in the language.
 * @return array<string, array{id: string, name: string, order: int, term: WP_Term}>
 */
function afoideli_sanitary_subs( $category ) {
	$terms = get_terms(
		array(
			'taxonomy'   => 'afd_category',
			'hide_empty' => false,
			'parent'     => (int) $category->term_id,
			'lang'       => '',
		)
	);
	$subs = array();
	foreach ( is_array( $terms ) ? $terms : array() as $term ) {
		if ( ! $term instanceof WP_Term ) {
			continue;
		}
		$uid = (string) get_term_meta( $term->term_id, '_afd_uid', true );
		if ( ! str_starts_with( $uid, AFOIDELI_SANITARY_CATEGORY . '/' ) ) {
			continue;
		}
		$id = substr( $uid, strlen( AFOIDELI_SANITARY_CATEGORY ) + 1 );
		if ( '' === $id || ! preg_match( '/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $id ) ) {
			continue;
		}
		$subs[ $id ] = array(
			'id'    => $id,
			'name'  => $term->name,
			'order' => (int) get_term_meta( $term->term_id, '_afd_order', true ),
			'term'  => $term,
		);
	}
	uasort(
		$subs,
		static function ( $a, $b ) {
			return $a['order'] <=> $b['order'] ?: strcmp( $a['id'], $b['id'] );
		}
	);
	return $subs;
}

/**
 * The records of the category published in a language: its collections, and its products, each once, in no order. A
 * product counts when its own category is sanitary or, having none, its collection's is (Itaca's fittings: the
 * proposal's "Which records count"); a product of a sanitary collection is found by its collection even when the plugin
 * gave it no term.
 *
 * @param WP_Term $term The category's term in the language.
 * @param string  $lang "el" or "en".
 * @return array{collection: array<string, array>, product: array<string, array>}
 */
function afoideli_sanitary_records( $term, $lang ) {
	static $cache = array();
	if ( isset( $cache[ $lang ] ) ) {
		return $cache[ $lang ];
	}
	$found = array(
		'collection' => array(),
		'product'    => array(),
	);
	$query = static function ( $extra ) use ( $lang ) {
		return get_posts(
			array_merge(
				array(
					'post_status'            => 'publish',
					'numberposts'            => -1,
					'fields'                 => 'ids',
					'orderby'                => 'ID',
					'order'                  => 'ASC',
					'lang'                   => '',
					'no_found_rows'          => true,
					'update_post_term_cache' => false,
				),
				$extra,
				array(
					'meta_query' => array_merge( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
						array(
							array(
								'key'   => '_afd_lang',
								'value' => $lang,
							),
						),
						$extra['meta_query'] ?? array()
					),
				)
			)
		);
	};
	$read  = static function ( $posts ) use ( &$found ) {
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
	};
	$read(
		$query(
			array(
				'post_type' => array( 'afd_collection', 'afd_product' ),
				'tax_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
					array(
						'taxonomy'         => 'afd_category',
						'field'            => 'term_id',
						'terms'            => array( (int) $term->term_id ),
						'include_children' => true,
					),
				),
			)
		)
	);
	foreach ( $found['collection'] as $uid => $record ) {
		if ( AFOIDELI_SANITARY_CATEGORY !== ( $record['category'] ?? null ) ) {
			unset( $found['collection'][ $uid ] );
		}
	}
	// The products of those collections that no term found.
	if ( array() !== $found['collection'] ) {
		$read(
			$query(
				array(
					'post_type'  => 'afd_product',
					'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
						array(
							'key'     => '_afd_collection',
							'value'   => array_map( 'strval', array_keys( $found['collection'] ) ),
							'compare' => 'IN',
						),
					),
				)
			)
		);
	}
	foreach ( $found['product'] as $uid => $record ) {
		$category = $record['category'] ?? null;
		if ( ! is_string( $category ) || '' === $category ) {
			$parent   = is_string( $record['collection'] ?? null ) ? ( $found['collection'][ $record['collection'] ] ?? null ) : null;
			$category = is_array( $parent ) ? ( $parent['category'] ?? null ) : null;
		}
		if ( AFOIDELI_SANITARY_CATEGORY !== $category ) {
			unset( $found['product'][ $uid ] );
		}
	}
	$cache[ $lang ] = $found;
	return $found;
}

/**
 * The records of one page: all of the category's, or a sub-category's (D-100): the products whose own `subs` hold it,
 * or, having none, whose collection's `sub` is it; and the collections of those products, with each collection whose own
 * `sub` is it.
 *
 * @param array       $records afoideli_sanitary_records().
 * @param string|null $sub     A sub-category's id, or null for the whole category.
 * @return array{collection: array<string, array>, product: array<string, array>}
 */
function afoideli_sanitary_members( $records, $sub ) {
	if ( null === $sub ) {
		return $records;
	}
	$products = array();
	$sets     = array();
	foreach ( $records['product'] as $uid => $record ) {
		$set  = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
		$subs = is_array( $record['subs'] ?? null ) ? $record['subs'] : null;
		$in   = null !== $subs ? in_array( $sub, $subs, true ) : ( '' !== $set && $sub === ( $records['collection'][ $set ]['sub'] ?? null ) );
		if ( $in ) {
			$products[ $uid ] = $record;
			$sets[ $set ]     = true;
		}
	}
	$collections = array();
	foreach ( $records['collection'] as $uid => $record ) {
		if ( isset( $sets[ $uid ] ) || $sub === ( $record['sub'] ?? null ) ) {
			$collections[ $uid ] = $record;
		}
	}
	return array(
		'collection' => $collections,
		'product'    => $products,
	);
}

/**
 * The page a request asks for, or null: the plugin is active, the path is /categories/sanitary or
 * /categories/sanitary/<sub>, the category (and the sub-category) has a term in the request's language, and the whole
 * category holds at least one collection. A sub-category's page answers whatever it holds (D-101).
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ category, sub, subs, records, langs ].
 */
function afoideli_sanitary_route( $request ) {
	static $hits = array();
	if ( ! function_exists( 'afoideli_record' ) || ! is_array( $request ) || ! isset( $request['key'], $request['lang'] ) ) {
		return null;
	}
	if ( ! preg_match( '#^/categories/' . AFOIDELI_SANITARY_CATEGORY . '(?:/([a-z0-9]+(?:-[a-z0-9]+)*))?$#', (string) $request['key'], $match ) ) {
		return null;
	}
	$lang = (string) $request['lang'];
	$sub  = isset( $match[1] ) && '' !== $match[1] ? $match[1] : null;
	$key  = $lang . ':' . ( $sub ?? '' );
	if ( array_key_exists( $key, $hits ) ) {
		return $hits[ $key ];
	}
	$hits[ $key ] = null;
	$category     = afoideli_tiles_term( AFOIDELI_SANITARY_CATEGORY, $lang );
	if ( null === $category ) {
		return null;
	}
	$subs = afoideli_sanitary_subs( $category );
	if ( null !== $sub && ! isset( $subs[ $sub ] ) ) {
		return null;
	}
	$records = afoideli_sanitary_records( $category, $lang );
	if ( array() === $records['collection'] ) {
		return null;
	}
	// The other language: its term of the page, and a published collection in the category.
	$langs = array( $lang );
	$other = 'el' === $lang ? 'en' : 'el';
	$home  = afoideli_tiles_term( AFOIDELI_SANITARY_CATEGORY, $other );
	$term  = null === $sub ? $home : afoideli_tiles_term( AFOIDELI_SANITARY_CATEGORY . '/' . $sub, $other );
	if ( null !== $term && null !== $home && afoideli_tiles_has_collection( $home ) ) {
		$langs[] = $other;
	}
	$hits[ $key ] = array(
		'category' => $category,
		'sub'      => $sub,
		'subs'     => $subs,
		'records'  => $records,
		'langs'    => $langs,
	);
	return $hits[ $key ];
}

/**
 * The router's filter afoideli_family_route (inc/router.php): the sanitary category where no family before it answered.
 * A path under the category that names no sub-category of the tree is left to WordPress (Not found).
 *
 * @param array|null $family  What an earlier family answered, or null.
 * @param array      $request afoideli_current_request().
 * @return array|null
 */
function afoideli_sanitary_family_route( $family, $request ) {
	if ( null !== $family ) {
		return $family;
	}
	$hit = afoideli_sanitary_route( $request );
	if ( null === $hit ) {
		if ( function_exists( 'afoideli_record' ) && preg_match( '#^/categories/' . AFOIDELI_SANITARY_CATEGORY . '/[a-z0-9-]+$#', (string) ( $request['key'] ?? '' ) ) ) {
			add_filter( 'request', 'afoideli_tiles_not_found' );
		}
		return null;
	}
	return array_merge( $hit, array( 'page' => 'afoideli_sanitary_page' ) );
}
add_filter( 'afoideli_family_route', 'afoideli_sanitary_family_route', 10, 2 );

// ------------------------------------------------------------------------------------------------- the page

/**
 * Hooks the router calls: the page record, of the shape of a page of the pack. Null when the frame of the language cannot
 * be read: the router then goes on as before.
 *
 * @param array $hit     afoideli_sanitary_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_sanitary_page( $hit, $request ) {
	$lang  = $request['lang'];
	$frame = afoideli_pack_page( $lang, '/__frame' );
	if ( null === $frame ) {
		return null;
	}
	$model = afoideli_sanitary_model( $hit, $lang );

	ob_start();
	$afoideli_sanitary = $model;
	include get_template_directory() . '/views/sanitary-category.php';
	$main = (string) ob_get_clean();

	return array(
		'key'     => $request['key'],
		'lang'    => $lang,
		'status'  => 200,
		'head'    => afoideli_sanitary_head( $model, $frame ),
		'css'     => $frame['css'],
		'pre'     => $frame['pre'],
		'main'    => $main,
		'post'    => $frame['post'],
		'islands' => new \stdClass(),
		'family'  => AFOIDELI_SANITARY_FAMILY,
	);
}

/**
 * A number as an order, or null where the record gives none.
 *
 * @param mixed $value The record's `order`.
 * @return int|float|null
 */
function afoideli_sanitary_order_value( $value ) {
	return is_int( $value ) || is_float( $value ) ? $value : null;
}

/**
 * Two orders compared, a missing one last.
 *
 * @param int|float|null $a An order.
 * @param int|float|null $b Another.
 * @return int
 */
function afoideli_sanitary_by_order( $a, $b ) {
	if ( $a === $b ) {
		return 0;
	}
	if ( null === $a || null === $b ) {
		return null === $a ? 1 : -1;
	}
	return $a <=> $b;
}

/**
 * The order of the collections (the proposal's "Order and layout", 1): `order` first, a missing one last; then the most
 * products in the whole category first (before any filter or sub-category); then the name in the page's collation, then
 * the id.
 *
 * @param array  $collections Collection records by id.
 * @param array  $counts      Products in the whole category, by collection id.
 * @param string $lang        "el" or "en".
 * @return string[]
 */
function afoideli_sanitary_collection_order( $collections, $counts, $lang ) {
	$ids = array_map( 'strval', array_keys( $collections ) );
	usort(
		$ids,
		static function ( $a, $b ) use ( $collections, $counts, $lang ) {
			return afoideli_sanitary_by_order( afoideli_sanitary_order_value( $collections[ $a ]['order'] ?? null ), afoideli_sanitary_order_value( $collections[ $b ]['order'] ?? null ) )
				?: ( ( $counts[ $b ] ?? 0 ) <=> ( $counts[ $a ] ?? 0 ) )
				?: afoideli_tiles_compare( mb_strtolower( (string) $collections[ $a ]['name'], 'UTF-8' ), mb_strtolower( (string) $collections[ $b ]['name'], 'UTF-8' ), $lang )
				?: strcmp( $a, $b );
		}
	);
	return $ids;
}

/**
 * Whether a product states a code: a key fact «Code» or «Article codes».
 *
 * @param array $record A product record.
 * @return bool
 */
function afoideli_sanitary_has_code( $record ) {
	return array() !== array_intersect_key( afoideli_tiles_facts( $record ), array_flip( AFOIDELI_SANITARY_CODE_FACTS ) );
}

/**
 * The order of the products (the proposal's "Order and layout", 2): within each collection `order` first, a missing one
 * last, then those that state a code, then the name and the id; then one of each collection in turn, in the collections'
 * order, until all are taken. A product whose collection is not on the page comes after, in the same order.
 *
 * @param array    $products    Product records by id.
 * @param string[] $collections The collections' ids, in order.
 * @param string   $lang        "el" or "en".
 * @return string[]
 */
function afoideli_sanitary_product_order( $products, $collections, $lang ) {
	$groups = array();
	foreach ( $collections as $id ) {
		$groups[ $id ] = array();
	}
	$loose = array();
	foreach ( $products as $id => $record ) {
		$set = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
		if ( isset( $groups[ $set ] ) ) {
			$groups[ $set ][] = (string) $id;
		} else {
			$loose[] = (string) $id;
		}
	}
	if ( array() !== $loose ) {
		$groups[''] = $loose;
	}
	foreach ( $groups as $set => $ids ) {
		usort(
			$ids,
			static function ( $a, $b ) use ( $products, $lang ) {
				return afoideli_sanitary_by_order( afoideli_sanitary_order_value( $products[ $a ]['order'] ?? null ), afoideli_sanitary_order_value( $products[ $b ]['order'] ?? null ) )
					?: ( (int) afoideli_sanitary_has_code( $products[ $b ] ) <=> (int) afoideli_sanitary_has_code( $products[ $a ] ) )
					?: afoideli_tiles_compare( mb_strtolower( (string) $products[ $a ]['name'], 'UTF-8' ), mb_strtolower( (string) $products[ $b ]['name'], 'UTF-8' ), $lang )
					?: strcmp( $a, $b );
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
	return $list;
}

/**
 * A product card's facts line: its code («Code», else «Article codes») and its whole dimensions («Dimensions»), each as
 * stored, complete; never a part's measure («Cabinet dimensions»).
 *
 * @param array  $record A product record.
 * @param string $lang   "el" or "en".
 * @return string
 */
function afoideli_sanitary_facts_line( $record, $lang ) {
	$facts = afoideli_tiles_facts( $record );
	$parts = array();
	foreach ( AFOIDELI_SANITARY_CODE_FACTS as $label ) {
		if ( array_key_exists( $label, $facts ) ) {
			$parts[] = trim( afoideli_tc_text( $facts[ $label ], $lang ) );
			break;
		}
	}
	if ( array_key_exists( 'dimensions', $facts ) ) {
		$parts[] = trim( afoideli_tc_text( $facts['dimensions'], $lang ) );
	}
	return implode( ' · ', array_filter( $parts, 'strlen' ) );
}

/**
 * The finishes of a product, in the record's order, that are finishes (an article sold separately is not) and have a
 * name.
 *
 * @param array $record A product record.
 * @return array<int, array>
 */
function afoideli_sanitary_finishes( $record ) {
	$list = array();
	foreach ( is_array( $record['finishes'] ?? null ) ? $record['finishes'] : array() as $finish ) {
		if ( is_array( $finish ) && is_string( $finish['id'] ?? null ) && '' !== $finish['id'] && true !== ( $finish['separate'] ?? null ) && '' !== trim( afoideli_tc_text( $finish['name'] ?? '', 'en' ) ) ) {
			$list[] = $finish;
		}
	}
	return $list;
}

/**
 * A finish's key in the page's finish list: its maker and its English name folded (the proposal: complete names compared
 * case folded within a maker, one string being both languages when untranslated).
 *
 * @param string $maker  The maker's id.
 * @param array  $finish A finish of a record.
 * @return string
 */
function afoideli_sanitary_finish_key( $maker, $finish ) {
	return $maker . "\0" . afoideli_tiles_key( afoideli_tc_text( $finish['name'] ?? '', 'en' ) );
}

/**
 * A swatch as the page prints it: its address, or an empty string.
 *
 * @param mixed $src A swatch as stored.
 * @return string
 */
function afoideli_sanitary_swatch( $src ) {
	return is_string( $src ) && '' !== $src ? afoideli_tc_media( $src ) : '';
}

/**
 * Everything the template prints, worked out from the records: no HTML here, only values.
 *
 * @param array  $hit  afoideli_sanitary_route().
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_sanitary_model( $hit, $lang ) {
	$labels  = afoideli_sanitary_labels( $lang );
	$prefix  = 'en' === $lang ? '/en' : '';
	$base    = $prefix . '/categories/' . AFOIDELI_SANITARY_CATEGORY;
	$sub     = null !== $hit['sub'] ? $hit['subs'][ $hit['sub'] ] : null;
	$records = $hit['records'];
	$page    = afoideli_sanitary_members( $records, $hit['sub'] );

	// Each collection's products on this page (its card's count), and in the whole category (the order's tie-break, so
	// that a sub-category keeps the order of All).
	$counts = array();
	foreach ( $page['product'] as $record ) {
		$set            = (string) ( $record['collection'] ?? '' );
		$counts[ $set ] = ( $counts[ $set ] ?? 0 ) + 1;
	}
	$totals = array();
	foreach ( $records['product'] as $record ) {
		$set            = (string) ( $record['collection'] ?? '' );
		$totals[ $set ] = ( $totals[ $set ] ?? 0 ) + 1;
	}
	$order = afoideli_sanitary_collection_order( $page['collection'], $totals, $lang );

	// The page's lists of choices.
	$makers   = array();
	$sets     = array();
	$lines    = array();
	$finishes = array();
	$kinds    = array();
	$mounts   = array();

	// The products, in their order.
	$products = array();
	foreach ( afoideli_sanitary_product_order( $page['product'], $order, $lang ) as $id ) {
		$record = $page['product'][ $id ];
		$brand  = afoideli_tiles_brand( (string) ( $record['brand'] ?? '' ) );
		$set    = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
		$parent = '' !== $set && isset( $page['collection'][ $set ] ) ? (string) $page['collection'][ $set ]['name'] : '';
		$type   = trim( afoideli_tc_text( $record['type'] ?? '', $lang ) );
		$makers[ $brand['id'] ] = $brand['name'];
		if ( '' !== $type ) {
			$lines[ $type ] = true;
		}
		$kind = is_string( $record['kind'] ?? null ) && in_array( $record['kind'], AFOIDELI_SANITARY_KINDS, true ) ? $record['kind'] : '';
		if ( '' !== $kind ) {
			$kinds[ $kind ] = true;
		}
		$mounting = array();
		foreach ( is_array( $record['mounting'] ?? null ) ? $record['mounting'] : array() as $value ) {
			if ( is_string( $value ) && in_array( $value, AFOIDELI_SANITARY_MOUNTINGS, true ) ) {
				$mounting[]       = $value;
				$mounts[ $value ] = true;
			}
		}
		// Its finishes, each with its key in the page's finish list; the list keeps each name's words and first sample.
		$own = array();
		foreach ( afoideli_sanitary_finishes( $record ) as $finish ) {
			$key  = afoideli_sanitary_finish_key( $brand['id'], $finish );
			$name = trim( afoideli_tc_text( $finish['name'], $lang ) );
			if ( ! isset( $finishes[ $key ] ) ) {
				$finishes[ $key ] = array(
					'maker'  => $brand['id'],
					'words'  => array(),
					'sample' => '',
				);
			}
			$finishes[ $key ]['words'][ $name ] = ( $finishes[ $key ]['words'][ $name ] ?? 0 ) + 1;
			$swatch                             = afoideli_sanitary_swatch( $finish['swatch'] ?? null );
			if ( '' === $finishes[ $key ]['sample'] && '' !== $swatch ) {
				$finishes[ $key ]['sample'] = $swatch;
			}
			$own[] = array(
				'key'    => $key,
				'id'     => (string) $finish['id'],
				'name'   => $name,
				'swatch' => $swatch,
				'group'  => trim( afoideli_tc_text( $finish['group'] ?? '', $lang ) ),
				'note'   => trim( afoideli_tc_text( $finish['note'] ?? '', $lang ) ),
			);
		}
		$products[] = array(
			'id'       => (string) $id,
			'name'     => (string) $record['name'],
			'brand'    => $brand,
			'set'      => $set,
			'line'     => '' !== $parent ? $brand['name'] . ' · ' . $parent : $brand['name'],
			'path'     => $prefix . '/products/' . $record['slug'],
			'type'     => $type,
			'facts'    => afoideli_sanitary_facts_line( $record, $lang ),
			'picture'  => afoideli_tiles_picture( $record, $lang ),
			'contain'  => 'context' !== ( $record['imageMode'] ?? 'isolated' ),
			'kind'     => $kind,
			'mounting' => $mounting,
			'finishes' => $own,
		);
	}

	// The collections, in their order.
	$collections = array();
	foreach ( $order as $id ) {
		$record              = $page['collection'][ $id ];
		$brand               = afoideli_tiles_brand( (string) ( $record['brand'] ?? '' ) );
		$makers[ $brand['id'] ] = $brand['name'];
		$sets[ $id ]         = (string) $record['name'];
		$facts               = afoideli_tiles_facts( $record );
		$swatches            = array();
		foreach ( is_array( $record['colours'] ?? null ) ? $record['colours'] : array() as $colour ) {
			$src = is_array( $colour ) && 'unavailable' !== ( $colour['status'] ?? '' ) ? afoideli_sanitary_swatch( $colour['swatch'] ?? null ) : '';
			if ( '' !== $src && ! in_array( $src, $swatches, true ) ) {
				$swatches[] = $src;
			}
		}
		$collections[] = array(
			'id'       => (string) $id,
			'name'     => (string) $record['name'],
			'brand'    => $brand,
			'path'     => $prefix . '/collections/' . $record['slug'],
			'designer' => array_key_exists( 'designer', $facts ) ? trim( afoideli_tc_text( $facts['designer'], $lang ) ) : '',
			'summary'  => trim( afoideli_tc_text( $record['summary'] ?? '', $lang ) ),
			'picture'  => afoideli_tiles_picture( $record, $lang ),
			'count'    => $counts[ $id ] ?? 0,
			'swatches' => afoideli_sanitary_spaced( $swatches, 5 ),
		);
	}

	// The lists. Type lines, makers and collections by their words; finishes by maker, then their words; kinds and
	// mountings in the vocabulary's order. A list with fewer than two choices is not offered (docs/rules/content.md).
	$sort = static function ( &$list ) use ( $lang ) {
		uasort(
			$list,
			static function ( $a, $b ) use ( $lang ) {
				return afoideli_tiles_compare( (string) $a, (string) $b, $lang );
			}
		);
	};
	$line_list = array();
	foreach ( array_keys( $lines ) as $text ) {
		$line_list[ (string) $text ] = (string) $text;
	}
	$sort( $line_list );
	$line_ids = array();
	$at       = 0;
	foreach ( $line_list as $text ) {
		$line_ids[ $text ] = ++$at;
	}
	$sort( $makers );
	$sort( $sets );

	// A finish is named as the first product of the page that lists it names it (the proposal's choices: Itaca's «Agave»
	// before Enjoy's «agave»).
	$finish_list = array();
	foreach ( $finishes as $key => $entry ) {
		$finish_list[ $key ] = array(
			'maker'  => $entry['maker'],
			'text'   => (string) array_key_first( $entry['words'] ),
			'sample' => $entry['sample'],
		);
	}
	uasort(
		$finish_list,
		static function ( $a, $b ) use ( $makers, $lang ) {
			return afoideli_tiles_compare( $makers[ $a['maker'] ] ?? $a['maker'], $makers[ $b['maker'] ] ?? $b['maker'], $lang )
				?: afoideli_tiles_compare( mb_strtolower( $a['text'], 'UTF-8' ), mb_strtolower( $b['text'], 'UTF-8' ), $lang );
		}
	);
	$finish_ids = array();
	$at         = 0;
	foreach ( $finish_list as $key => $entry ) {
		$finish_ids[ $key ]          = ++$at;
		$finish_list[ $key ]['id']   = $at;
		$finish_list[ $key ]['name'] = $makers[ $entry['maker'] ] ?? $entry['maker'];
	}

	foreach ( $products as $at => $card ) {
		$products[ $at ]['line_id'] = $line_ids[ $card['type'] ] ?? 0;
		foreach ( $card['finishes'] as $f => $finish ) {
			$products[ $at ]['finishes'][ $f ]['tone'] = $finish_ids[ $finish['key'] ];
		}
	}

	$kind_list = array();
	foreach ( AFOIDELI_SANITARY_KINDS as $kind ) {
		if ( isset( $kinds[ $kind ] ) ) {
			$kind_list[ $kind ] = $labels['kinds'][ $kind ];
		}
	}
	$mount_list = array();
	foreach ( AFOIDELI_SANITARY_MOUNTINGS as $mounting ) {
		if ( isset( $mounts[ $mounting ] ) ) {
			$mount_list[ $mounting ] = $labels['mountings'][ $mounting ];
		}
	}

	// The line of sub-categories: All, then every sub-category of the tree, in its order (D-101).
	$links = array(
		array(
			'label'   => $labels['all'],
			'path'    => $base,
			'current' => null === $sub,
		),
	);
	foreach ( $hit['subs'] as $id => $entry ) {
		$links[] = array(
			'label'   => $entry['name'],
			'path'    => $base . '/' . $id,
			'current' => null !== $sub && $sub['id'] === $id,
		);
	}

	$name = $hit['category']->name;
	return array(
		'lang'        => $lang,
		'langs'       => $hit['langs'],
		'labels'      => $labels,
		'name'        => $name,
		'sub'         => null === $sub ? null : array(
			'id'   => $sub['id'],
			'name' => $sub['name'],
		),
		'base'        => $base,
		'path'        => null === $sub ? $base : $base . '/' . $sub['id'],
		'home'        => array(
			'label' => afoideli_word( $lang, 'site.common.home', 'en' === $lang ? 'Home' : 'Αρχική' ),
			'path'  => '' === $prefix ? '/' : '/en',
		),
		'trail'       => afoideli_word( $lang, 'site.shell.breadcrumb', 'en' === $lang ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' ),
		'links'       => $links,
		'empty'       => array() === $products,
		'collections' => $collections,
		'products'    => $products,
		'lists'       => array(
			'maker'  => count( $makers ) >= 2 ? $makers : array(),
			'set'    => count( $sets ) >= 2 ? $sets : array(),
			'line'   => count( $line_list ) >= 2 ? $line_list : array(),
			'finish' => count( $finish_list ) >= 2 ? $finish_list : array(),
			'kind'   => count( $kind_list ) >= 2 ? $kind_list : array(),
			'mount'  => count( $mount_list ) >= 2 ? $mount_list : array(),
		),
		'line_ids'    => $line_ids,
		'example'     => afoideli_sanitary_example( $collections, $products, $labels ),
		'assist'      => afoideli_sanitary_assist( $lang ),
	);
}

/**
 * The search field's example: the first collection's name, the first word of the first product's type line and the
 * first product's code, as the page prints them («π.χ. Itaca, κρεμαστή, ITVSK» in the proposal).
 *
 * @param array $collections The model's collections.
 * @param array $products    The model's products.
 * @param array $labels      afoideli_sanitary_labels().
 * @return string
 */
function afoideli_sanitary_example( $collections, $products, $labels ) {
	$parts = array();
	if ( array() !== $collections ) {
		$parts[] = $collections[0]['name'];
	}
	foreach ( $products as $product ) {
		$code = trim( (string) strtok( $product['facts'], '·' ) );
		if ( '' !== $code && preg_match( '/^[A-Z0-9]{3,}$/', $code ) ) {
			$parts[] = $code;
			break;
		}
	}
	return array() === $parts ? '' : sprintf( $labels['example'], implode( ', ', $parts ) );
}

/**
 * The assistance band under the lists, as the pack's own page of this category carries it: its title and sentence are
 * the site's settings (`assist.title`, `assist.body`), which the pack holds and WordPress does not import (D-064). At
 * the production stage a line that is still «[PLACEHOLDER] …» is left out (docs/rules/content.md).
 *
 * @param string $lang "el" or "en".
 * @return array{title: string, body: string, action: string, path: string}
 */
function afoideli_sanitary_assist( $lang ) {
	$band = array(
		'title'  => '',
		'body'   => '',
		'action' => afoideli_word( $lang, 'ds.book', 'en' === $lang ? 'Book a visit' : 'Κλείστε ραντεβού' ),
		'path'   => 'en' === $lang ? '/en/contact' : '/contact',
	);
	$page = afoideli_pack_page( $lang, '/categories/' . AFOIDELI_SANITARY_CATEGORY );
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
 * The page's heading as one line: «Είδη υγιεινής», or «Είδη υγιεινής · Λεκάνες» on a sub-category's page.
 *
 * @param array $model afoideli_sanitary_model().
 * @return string
 */
function afoideli_sanitary_heading( $model ) {
	return null === $model['sub'] ? $model['name'] : $model['name'] . ' · ' . $model['sub']['name'];
}

/**
 * The sentence of a page that holds nothing: «Δεν υπάρχουν ακόμη μπανιέρες στον κατάλογο.»
 *
 * @param array $model afoideli_sanitary_model().
 * @return string
 */
function afoideli_sanitary_none( $model ) {
	$name = null === $model['sub'] ? $model['name'] : $model['sub']['name'];
	return sprintf( $model['labels']['none_yet'], mb_strtolower( $name, 'UTF-8' ) );
}

/**
 * The page's description, from what the page shows: its heading, the counts of its two views and its makers; on a page
 * that holds nothing, its sentence.
 *
 * @param array $model afoideli_sanitary_model().
 * @return string
 */
function afoideli_sanitary_description( $model ) {
	if ( $model['empty'] ) {
		return afoideli_sanitary_none( $model );
	}
	$labels = $model['labels'];
	$counts = array( afoideli_sanitary_count( $labels, 'coll', count( $model['collections'] ) ), afoideli_sanitary_count( $labels, 'products', count( $model['products'] ) ) );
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
	return sprintf( $labels['description'], afoideli_sanitary_heading( $model ), afoideli_tiles_series( $counts, array( 'and' => $labels['and'] ) ), afoideli_tiles_series( $makers, array( 'and' => $labels['and'] ) ) );
}

/**
 * The page's head, of the shape of a pack page's (inc/head.php prints it): title, description, canonical, the other
 * language, Open Graph, preloads, `noindex` and `ld` (the JSON-LD), as the tiles category's. A page that holds nothing
 * is never indexed (D-101).
 *
 * @param array $model afoideli_sanitary_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_sanitary_head( $model, $frame ) {
	$labels      = $model['labels'];
	$title       = ( null === $model['sub'] ? '' : $model['sub']['name'] . ' · ' ) . $model['name'] . ' · ' . $labels['business'];
	$description = afoideli_sanitary_description( $model );

	$el         = '/categories/' . AFOIDELI_SANITARY_CATEGORY . ( null === $model['sub'] ? '' : '/' . $model['sub']['id'] );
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
	// The social picture: the first picture the page shows, a collection's on the whole category, else a product's.
	$picture = null;
	$cards   = null === $model['sub'] ? array_merge( $model['collections'], $model['products'] ) : array_merge( $model['products'], $model['collections'] );
	foreach ( $model['empty'] ? array() : $cards as $card ) {
		if ( '' !== $card['picture']['url'] ) {
			$picture = $card['picture'];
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
		'noindex'     => 'production' !== afoideli_stage() || $model['empty'],
		'ld'          => afoideli_sanitary_structured_data( $model, $description, $canonical, $picture ),
	);
}

/**
 * The structured data: a CollectionPage whose main entity is the list of the page's collections, each by its maker,
 * name and address, and a BreadcrumbList matching the trail. Nothing sold: no Product, Offer, price, availability,
 * rating, GTIN or code. A page that holds nothing has no list.
 *
 * @param array      $model       afoideli_sanitary_model().
 * @param string     $description The page's description.
 * @param string     $canonical   The page's address.
 * @param array|null $picture     The social picture.
 * @return array
 */
function afoideli_sanitary_structured_data( $model, $description, $canonical, $picture ) {
	$page = array(
		'@type'       => 'CollectionPage',
		'@id'         => $canonical . '#page',
		'url'         => $canonical,
		'name'        => afoideli_sanitary_heading( $model ),
		'description' => $description,
		'inLanguage'  => $model['lang'],
		'breadcrumb'  => array( '@id' => $canonical . '#breadcrumb' ),
	);
	if ( null !== $picture ) {
		$page['image'] = $picture['url'];
	}
	if ( ! $model['empty'] ) {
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
	}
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
	if ( null !== $model['sub'] ) {
		$trail[] = array(
			'@type'    => 'ListItem',
			'position' => 3,
			'name'     => $model['sub']['name'],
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
function afoideli_sanitary_is_current() {
	$page = afoideli_page();
	return is_array( $page ) && AFOIDELI_SANITARY_FAMILY === ( $page['family'] ?? null );
}

/**
 * The family's sheets, after the theme's own, on this family's pages only: the tiles category's, whose header, sizes,
 * tabs and cards the proposal reuses, then its own.
 */
function afoideli_sanitary_enqueue() {
	if ( ! afoideli_sanitary_is_current() ) {
		return;
	}
	$tiles = 'assets/css/tile-category.css';
	$own   = 'assets/css/sanitary-category.css';
	wp_enqueue_style( 'afoideli-tile-category', get_template_directory_uri() . '/' . $tiles, array( 'afoideli-menu' ), afoideli_asset_version( $tiles ) );
	wp_enqueue_style( 'afoideli-sanitary-category', get_template_directory_uri() . '/' . $own, array( 'afoideli-tile-category' ), afoideli_asset_version( $own ) );
}
add_action( 'wp_enqueue_scripts', 'afoideli_sanitary_enqueue', 21 );

/**
 * The family's script, after the theme's own, on this family's pages only (inc/enqueue.php, afoideli_page_scripts).
 *
 * @param string[]   $files  Paths relative to the theme.
 * @param array|null $record The page record.
 * @return string[]
 */
function afoideli_sanitary_scripts( $files, $record ) {
	if ( is_array( $record ) && AFOIDELI_SANITARY_FAMILY === ( $record['family'] ?? null ) ) {
		$files[] = 'assets/js/sanitary-category.js';
	}
	return $files;
}
add_filter( 'afoideli_page_scripts', 'afoideli_sanitary_scripts', 10, 2 );
