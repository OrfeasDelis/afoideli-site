<?php
/**
 * The taps category page family (docs/design/pages/TAP_CATEGORY.md): /categories/taps/ and /en/categories/taps/, drawn
 * from the records of the collections and products whose category is taps.
 *
 * How it joins the theme: as the tile collection does (D-030). The router asks the filter afoideli_family_route after
 * the tile collection and before the pack, and afoideli_tcat_family_route() answers it; when the plugin holds the
 * category, this file builds a page record of the shape of a page of the pack (key, lang, head, css, pre, main, post,
 * islands) and the router hands it to views/pack-page.php. The frame is the language's /__frame from the pack; `main` is views/tap-category.php, printed from the records; the
 * assistance band under the lists is the one the pack's own page of this category carries (afoideli_tcat_assist()).
 * With the plugin inactive, or no term of the category in the language asked, nothing here answers and the pack's page
 * stays.
 *
 * The head tags are the theme's, as for the tile collection (D-031): title, description, canonical, alternates, Open
 * Graph, robots and the JSON-LD are built here and printed by inc/head.php.
 *
 * Nothing here writes to the database. No record is named: what the page lists comes from the category's records. The
 * small readers of a record's values are the tile collection's (afoideli_tc_text(), afoideli_tc_media() and others in
 * inc/tile-collection.php), called, not copied.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it. */
const AFOIDELI_TCAT_FAMILY = 'tap-category';

/** The category this family draws: an id of content/taxonomy/categories.json, not a record. */
const AFOIDELI_TCAT_CATEGORY = 'taps';

/** The uses a product may name (the product schema's `use`), in the order the shortcuts stand. */
const AFOIDELI_TCAT_USES = array( 'basin', 'shower', 'bath', 'bidet', 'kitchen' );

/**
 * The family's interface words, from the specification's "Labels" table. Content never comes from here.
 *
 * @param string $lang "el" or "en".
 * @return array<string, mixed>
 */
function afoideli_tcat_labels( $lang ) {
	$el = array(
		'intro'          => 'Οι Αφοί Δελή παρουσιάζουν συλλογές μπάνιου των %s.',
		'and'            => 'και',
		'uses'           => 'Προϊόντα ανά χρήση',
		'use'            => array(
			'basin'   => 'Νιπτήρας',
			'shower'  => 'Ντους',
			'bath'    => 'Μπανιέρα',
			'bidet'   => 'Μπιντέ',
			'kitchen' => 'Κουζίνα',
		),
		'views'          => 'Προβολή καταλόγου',
		'collections'    => 'Συλλογές',
		'products'       => 'Προϊόντα',
		'filters'        => 'Φίλτρα',
		'brand'          => 'Κατασκευαστής',
		'collection'     => 'Συλλογή',
		'all'            => 'Όλες οι συλλογές',
		'reference'      => 'Κωδικός ή φινίρισμα',
		'example'        => 'π.χ. %s',
		'apply'          => 'Εμφάνιση',
		'clear'          => 'Καθαρισμός',
		'remove'         => 'Αφαίρεση',
		'more'           => 'Περισσότερα προϊόντα',
		'of'             => 'από',
		'projection'     => 'Προβολή',
		'options_one'    => '%d επιλογή',
		'options_other'  => '%d επιλογές',
		'finishes_one'   => '%s φινίρισμα',
		'finishes_other' => '%s φινιρίσματα',
		'products_one'   => '%d προϊόν',
		'products_other' => '%d προϊόντα',
		'empty'          => 'Δεν βρέθηκαν αποτελέσματα. Αφαιρέστε ένα φίλτρο ή αλλάξτε τον κωδικό.',
		'unassigned'     => 'Τα προϊόντα που βρέθηκαν δεν ανήκουν σε συλλογή.',
		'see_products'   => 'Δείτε τα προϊόντα',
		'pending'        => 'Εικόνα σε αναμονή',
		'save'           => 'Προσθήκη στη λίστα επιλογών',
		'business'       => 'Αφοί Δελή',
	);
	$en = array(
		'intro'          => 'Explore bathroom fittings by %s at Afoi Deli.',
		'and'            => 'and',
		'uses'           => 'Products by use',
		'use'            => array(
			'basin'   => 'Basin',
			'shower'  => 'Shower',
			'bath'    => 'Bath',
			'bidet'   => 'Bidet',
			'kitchen' => 'Kitchen',
		),
		'views'          => 'Catalogue view',
		'collections'    => 'Collections',
		'products'       => 'Products',
		'filters'        => 'Filters',
		'brand'          => 'Brand',
		'collection'     => 'Collection',
		'all'            => 'All collections',
		'reference'      => 'Code or finish',
		'example'        => 'e.g. %s',
		'apply'          => 'Show results',
		'clear'          => 'Clear all',
		'remove'         => 'Remove',
		'more'           => 'More products',
		'of'             => 'of',
		'projection'     => 'Projection',
		'options_one'    => '%d option',
		'options_other'  => '%d options',
		'finishes_one'   => '%s finish',
		'finishes_other' => '%s finishes',
		'products_one'   => '%d product',
		'products_other' => '%d products',
		'empty'          => 'No matches. Remove a filter or change the code.',
		'unassigned'     => 'The matching products are listed individually.',
		'see_products'   => 'View products',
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
 * A count with its word: «42 προϊόντα», «1 προϊόν».
 *
 * @param array  $labels afoideli_tcat_labels().
 * @param string $key    "products", "options".
 * @param int    $count  The count.
 * @return string
 */
function afoideli_tcat_count( $labels, $key, $count ) {
	return sprintf( 1 === $count ? $labels[ $key . '_one' ] : $labels[ $key . '_other' ], $count );
}

/**
 * The value of a record's key fact whose English label is one of the names given (case and spacing ignored), in a
 * language; "" when the record has none.
 *
 * @param array    $record A record.
 * @param string[] $names  English labels, lower case.
 * @param string   $lang   "el" or "en".
 * @return string
 */
function afoideli_tcat_key_fact( $record, $names, $lang ) {
	foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$label = strtolower( trim( (string) preg_replace( '/\s+/u', ' ', afoideli_tc_text( $row['label'] ?? '', 'en' ) ) ) );
		if ( in_array( $label, $names, true ) ) {
			$value = trim( afoideli_tc_text( $row['value'] ?? '', $lang ) );
			if ( '' !== $value ) {
				return $value;
			}
		}
	}
	return '';
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * The category's term in a language, or null: the term of afd_category the importer wrote for the category's id.
 *
 * @param string $lang "el" or "en".
 * @return WP_Term|null
 */
function afoideli_tcat_term( $lang ) {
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
					'value' => AFOIDELI_TCAT_CATEGORY,
				),
				array(
					'key'   => '_afd_lang',
					'value' => $lang,
				),
			),
		)
	);
	return is_array( $terms ) && isset( $terms[0] ) && $terms[0] instanceof WP_Term ? $terms[0] : null;
}

/**
 * The taps category a request asks for, or null: the plugin is active, the path is /categories/taps, and the category
 * has a term in the request's language.
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ term, langs ]: the language's term, and the languages the category has a term in.
 */
function afoideli_tcat_route( $request ) {
	static $found = null;
	if ( ! function_exists( 'afoideli_record' ) || ! is_array( $request ) || '/categories/' . AFOIDELI_TCAT_CATEGORY !== ( $request['key'] ?? null ) ) {
		return null;
	}
	if ( null === $found ) {
		$found = array();
		foreach ( array( 'el', 'en' ) as $lang ) {
			$term = afoideli_tcat_term( $lang );
			if ( null !== $term ) {
				$found[ $lang ] = $term;
			}
		}
	}
	if ( ! isset( $found[ $request['lang'] ] ) ) {
		return null;
	}
	return array(
		'term'  => $found[ $request['lang'] ],
		'langs' => array_keys( $found ),
	);
}

/**
 * The router's filter afoideli_family_route (inc/router.php): the taps category where no family before it answered.
 *
 * @param array|null $family  What an earlier family answered, or null.
 * @param array      $request afoideli_current_request().
 * @return array|null
 */
function afoideli_tcat_family_route( $family, $request ) {
	if ( null !== $family ) {
		return $family;
	}
	$hit = afoideli_tcat_route( $request );
	return null === $hit ? null : array_merge( $hit, array( 'page' => 'afoideli_tcat_page' ) );
}
add_filter( 'afoideli_family_route', 'afoideli_tcat_family_route', 10, 2 );

// ------------------------------------------------------------------------------------------------- the page

/**
 * Hooks the router calls: the page record of the category, of the shape of a page of the pack. Null when the frame of
 * the language cannot be read: the router then goes on as before.
 *
 * @param array $hit     afoideli_tcat_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_tcat_page( $hit, $request ) {
	$lang  = $request['lang'];
	$frame = afoideli_pack_page( $lang, '/__frame' );
	if ( null === $frame ) {
		return null;
	}
	$model = afoideli_tcat_model( $hit, $lang );

	ob_start();
	afoideli_tcat_print_main( $model );
	$main = (string) ob_get_clean();

	return array(
		'key'     => $request['key'],
		'lang'    => $lang,
		'status'  => 200,
		'head'    => afoideli_tcat_head( $model, $frame ),
		'css'     => $frame['css'],
		'pre'     => $frame['pre'],
		'main'    => $main,
		'post'    => $frame['post'],
		'islands' => (object) $model['islands'],
		'family'  => AFOIDELI_TCAT_FAMILY,
	);
}

/**
 * Prints the page's main element from its model (views/tap-category.php).
 *
 * @param array $model afoideli_tcat_model().
 */
function afoideli_tcat_print_main( $model ) {
	$afoideli_tcat = $model;
	include get_template_directory() . '/views/tap-category.php';
}

/**
 * The records of the category published in a language: its collections and its products, each once.
 *
 * @param WP_Term $term The category's term in the language.
 * @param string  $lang "el" or "en".
 * @return array{collection: array<string, array>, product: array<string, array>}
 */
function afoideli_tcat_records( $term, $lang ) {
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
	foreach ( $posts as $post_id ) {
		$type = get_post_meta( (int) $post_id, '_afd_type', true );
		$uid  = get_post_meta( (int) $post_id, '_afd_uid', true );
		if ( ! isset( $found[ $type ] ) || ! is_string( $uid ) || '' === $uid || isset( $found[ $type ][ $uid ] ) ) {
			continue;
		}
		$record = afoideli_record( $type, $uid );
		if ( is_array( $record ) && ( $record['id'] ?? null ) === $uid && is_string( $record['slug'] ?? null ) ) {
			$found[ $type ][ $uid ] = $record;
		}
	}
	// A record whose own category is another is not this page's (a product takes its collection's when it has none).
	foreach ( $found['collection'] as $uid => $record ) {
		if ( AFOIDELI_TCAT_CATEGORY !== ( $record['category'] ?? null ) ) {
			unset( $found['collection'][ $uid ] );
		}
	}
	foreach ( $found['product'] as $uid => $record ) {
		$category = $record['category'] ?? null;
		if ( ! is_string( $category ) && is_string( $record['collection'] ?? null ) ) {
			$parent   = afoideli_record( 'collection', $record['collection'] );
			$category = is_array( $parent ) ? ( $parent['category'] ?? null ) : null;
		}
		if ( AFOIDELI_TCAT_CATEGORY !== $category ) {
			unset( $found['product'][ $uid ] );
		}
	}
	return $found;
}

/**
 * A brand of the page: its name, and its page's address where it has a published page in the language.
 *
 * @param string $id     The brand's id.
 * @param string $lang   "el" or "en".
 * @param string $prefix "" or "/en".
 * @return array{id: string, name: string, path: string|null}
 */
function afoideli_tcat_brand( $id, $lang, $prefix ) {
	static $brands = array();
	$key = $lang . ':' . $id;
	if ( isset( $brands[ $key ] ) ) {
		return $brands[ $key ];
	}
	$record = afoideli_record( 'brand', $id );
	$name   = is_array( $record ) && is_string( $record['name'] ?? null ) ? $record['name'] : $id;
	$path   = null;
	// A brand is a term of afd_brand, not a post: its page is linked where the term exists in the language.
	if ( is_array( $record ) && is_string( $record['slug'] ?? null ) && taxonomy_exists( 'afd_brand' ) ) {
		$terms = get_terms(
			array(
				'taxonomy'   => 'afd_brand',
				'hide_empty' => false,
				'number'     => 1,
				'fields'     => 'ids',
				'lang'       => '',
				'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'   => '_afd_uid',
						'value' => $id,
					),
					array(
						'key'   => '_afd_lang',
						'value' => $lang,
					),
				),
			)
		);
		if ( is_array( $terms ) && array() !== $terms ) {
			$path = $prefix . '/brands/' . $record['slug'];
		}
	}
	$brands[ $key ] = array(
		'id'   => $id,
		'name' => $name,
		'path' => $path,
	);
	return $brands[ $key ];
}

/**
 * A record's card picture: address, size, alt and position; an empty address when it has none.
 *
 * @param array  $record A record.
 * @param string $lang   "el" or "en".
 * @return array{url: string, width: int, height: int, alt: string, position: string}
 */
function afoideli_tcat_picture( $record, $lang ) {
	$card = is_array( $record['media']['card'] ?? null ) ? $record['media']['card'] : array();
	return array(
		'url'      => afoideli_tc_media( $card['src'] ?? null ),
		'width'    => (int) ( $card['width'] ?? 0 ),
		'height'   => (int) ( $card['height'] ?? 0 ),
		'alt'      => afoideli_tc_text( $card['alt'] ?? '', $lang ),
		'position' => is_string( $card['position'] ?? null ) && preg_match( '/^[a-z0-9.%\s-]+$/', $card['position'] ) ? $card['position'] : '',
	);
}

/**
 * Compares two texts in the page's language's collation.
 *
 * @param string $a    A text.
 * @param string $b    Another.
 * @param string $lang "el" or "en".
 * @return int
 */
function afoideli_tcat_compare( $a, $b, $lang ) {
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
 * Everything the template prints, worked out from the records: no HTML here, only values.
 *
 * @param array  $hit  afoideli_tcat_route().
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_tcat_model( $hit, $lang ) {
	$labels  = afoideli_tcat_labels( $lang );
	$prefix  = 'en' === $lang ? '/en' : '';
	$records = afoideli_tcat_records( $hit['term'], $lang );
	$order   = static function ( $record ) {
		return is_int( $record['order'] ?? null ) ? $record['order'] : PHP_INT_MAX;
	};

	// The collections: by `order` (records without one after), then the maker's name, then the name.
	$collections = array();
	foreach ( $records['collection'] as $id => $record ) {
		$brand              = afoideli_tcat_brand( (string) $record['brand'], $lang, $prefix );
		$collections[ $id ] = array(
			'id'      => (string) $id,
			'name'    => (string) $record['name'],
			'brand'   => $brand,
			'path'    => $prefix . '/collections/' . $record['slug'],
			'summary' => afoideli_tc_text( $record['summary'] ?? '', $lang ),
			'picture' => afoideli_tcat_picture( $record, $lang ),
			'order'   => $order( $record ),
			'record'  => $record,
			'count'   => 0,
		);
	}
	uasort(
		$collections,
		static function ( $a, $b ) use ( $lang ) {
			return $a['order'] <=> $b['order']
				?: afoideli_tcat_compare( $a['brand']['name'], $b['brand']['name'], $lang )
				?: afoideli_tcat_compare( $a['name'], $b['name'], $lang )
				?: strcmp( $a['id'], $b['id'] );
		}
	);

	// The products, in groups: one for each collection, in the collections' order, then one for each maker's products
	// that belong to no collection of the page. Inside a group: `order`, then the reference in natural order.
	$groups = array();
	foreach ( array_keys( $collections ) as $id ) {
		$groups[ 'c:' . $id ] = array();
	}
	$loose = array();
	foreach ( $records['product'] as $id => $record ) {
		$set     = is_string( $record['collection'] ?? null ) && isset( $collections[ $record['collection'] ] ) ? $record['collection'] : '';
		$brand   = afoideli_tcat_brand( (string) $record['brand'], $lang, $prefix );
		$code    = afoideli_tcat_key_fact( $record, array( 'code' ), $lang );
		$name    = (string) $record['name'];
		$finish  = array_values( array_filter( (array) ( $record['finishes'] ?? array() ), 'is_array' ) );
		$uses    = array_values( array_intersect( AFOIDELI_TCAT_USES, array_filter( (array) ( $record['use'] ?? array() ), 'is_string' ) ) );
		$facts   = array();
		$reach   = afoideli_tcat_key_fact( $record, array( 'spout projection' ), $lang );
		if ( '' !== $reach ) {
			$facts[] = $labels['projection'] . ' ' . afoideli_tc_nbsp( $reach );
		}
		if ( array() !== $finish ) {
			$facts[] = afoideli_tcat_count( $labels, 'options', count( $finish ) );
		}
		// What the field «Κωδικός ή φινίρισμα» finds: the name, the code, and each option's name in both languages and
		// its printed code.
		$find = array( $name, $code );
		foreach ( $finish as $option ) {
			foreach ( array( 'name', 'note' ) as $key ) {
				foreach ( array( 'el', 'en' ) as $in ) {
					$find[] = afoideli_tc_text( $option[ $key ] ?? '', $in );
				}
			}
		}
		$product = array(
			'id'        => (string) $id,
			'name'      => $name,
			'reference' => '' !== $code ? $code : $name,
			'brand'     => $brand,
			'set'       => $set,
			'line'      => '' !== $set ? $brand['name'] . ' · ' . $collections[ $set ]['name'] : $brand['name'],
			'path'      => $prefix . '/products/' . $record['slug'],
			'type'      => afoideli_tc_text( $record['type'] ?? '', $lang ),
			'uses'      => $uses,
			'facts'     => $facts,
			'find'      => implode( ' | ', array_values( array_unique( array_filter( array_map( 'trim', $find ), 'strlen' ) ) ) ),
			'picture'   => afoideli_tcat_picture( $record, $lang ),
			'contain'   => 'context' !== ( $record['imageMode'] ?? 'isolated' ),
			'order'     => $order( $record ),
		);
		if ( '' !== $set ) {
			$groups[ 'c:' . $set ][] = $product;
			++$collections[ $set ]['count'];
		} else {
			$loose[ $brand['name'] . "\0" . $brand['id'] ][] = $product;
		}
	}
	uksort(
		$loose,
		static function ( $a, $b ) use ( $lang ) {
			return afoideli_tcat_compare( $a, $b, $lang );
		}
	);
	foreach ( $loose as $key => $list ) {
		$groups[ 'b:' . $key ] = $list;
	}
	foreach ( $groups as $key => $list ) {
		usort(
			$list,
			static function ( $a, $b ) use ( $lang ) {
				return $a['order'] <=> $b['order']
					?: afoideli_tcat_compare( $a['reference'], $b['reference'], $lang )
					?: strcmp( $a['id'], $b['id'] );
			}
		);
		$groups[ $key ] = $list;
	}
	// One of each group in turn, so that the first rows show several makers and ranges (the proposal's opening view).
	$products = array();
	for ( $round = 0, $left = true; $left; ++$round ) {
		$left = false;
		foreach ( $groups as $list ) {
			if ( isset( $list[ $round ] ) ) {
				$products[] = $list[ $round ];
				$left       = true;
			}
		}
	}

	// The collection cards' facts: the count of their products on this page; then the finishes the record states as a
	// key fact, else its designer.
	foreach ( $collections as $id => $collection ) {
		$facts    = array( afoideli_tcat_count( $labels, 'products', $collection['count'] ) );
		$finishes = afoideli_tcat_key_fact( $collection['record'], array( 'finishes' ), $lang );
		if ( '' !== $finishes ) {
			$facts[] = sprintf( '1' === $finishes ? $labels['finishes_one'] : $labels['finishes_other'], $finishes );
		} else {
			$designer = afoideli_tcat_key_fact( $collection['record'], array( 'designer' ), $lang );
			if ( '' !== $designer ) {
				$facts[] = $designer;
			}
		}
		$collections[ $id ]['facts'] = $facts;
		unset( $collections[ $id ]['record'] );
	}
	$collections = array_values( $collections );

	// The makers, by name: every maker of a collection or a product of the page.
	$brands = array();
	foreach ( array_merge( $collections, $products ) as $item ) {
		$brands[ $item['brand']['id'] ] = $item['brand'];
	}
	uasort(
		$brands,
		static function ( $a, $b ) use ( $lang ) {
			return afoideli_tcat_compare( $a['name'], $b['name'], $lang );
		}
	);
	$brands = array_values( $brands );

	// The shortcuts: each use some product names, pictured by the first product with that use and a picture, going
	// through the groups in their order (the collections' order, then the products of no collection), each in its own.
	$uses = array();
	foreach ( AFOIDELI_TCAT_USES as $use ) {
		$picture = null;
		$any     = false;
		foreach ( $groups as $list ) {
			foreach ( $list as $product ) {
				if ( in_array( $use, $product['uses'], true ) ) {
					$any = true;
					if ( '' !== $product['picture']['url'] ) {
						$picture = $product['picture'];
						break 2;
					}
				}
			}
		}
		if ( $any ) {
			$uses[] = array(
				'id'      => $use,
				'label'   => $labels['use'][ $use ],
				'picture' => $picture,
			);
		}
	}

	$name  = $hit['term']->name;
	$model = array(
		'lang'        => $lang,
		'langs'       => $hit['langs'],
		'labels'      => $labels,
		'name'        => $name,
		'path'        => $prefix . '/categories/' . AFOIDELI_TCAT_CATEGORY,
		'home'        => array(
			'label' => afoideli_word( $lang, 'site.common.home', 'en' === $lang ? 'Home' : 'Αρχική' ),
			'path'  => '' === $prefix ? '/' : '/en',
		),
		'trail'       => afoideli_word( $lang, 'site.shell.breadcrumb', 'en' === $lang ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' ),
		'brands'      => $brands,
		'intro'       => array() !== $brands ? $labels['intro'] : '',
		'uses'        => $uses,
		'collections' => $collections,
		'products'    => $products,
		'example'     => array() !== $products ? sprintf( $labels['example'], $products[0]['reference'] ) : '',
		'assist'      => afoideli_tcat_assist( $lang ),
	);

	// The save toggles, in the order they stand on the page: the collections, then the products.
	$saves = array();
	foreach ( $model['collections'] as $index => $collection ) {
		$model['collections'][ $index ]['save'] = count( $saves );
		$saves[]                                 = array(
			'item' => array(
				'id'    => $collection['id'],
				'kind'  => 'collection',
				'name'  => $collection['name'],
				'brand' => $collection['brand']['name'],
				'href'  => $collection['path'],
				'image' => '' !== $collection['picture']['url'] ? $collection['picture']['url'] : null,
			),
		);
	}
	foreach ( $model['products'] as $index => $product ) {
		$model['products'][ $index ]['save'] = count( $saves );
		$saves[]                              = array(
			'item' => array(
				'id'    => $product['id'],
				'kind'  => 'model',
				'name'  => $product['reference'],
				'brand' => $product['brand']['name'],
				'href'  => $product['path'],
				'image' => '' !== $product['picture']['url'] ? $product['picture']['url'] : null,
			),
		);
	}
	$model['islands'] = array() !== $saves ? array( 'SaveToggle' => $saves ) : array();
	return $model;
}

/**
 * The sentence under the h1, without its links: «Οι Αφοί Δελή παρουσιάζουν συλλογές μπάνιου των Fantini, Fima, Treemme
 * και Zucchetti.» "" when the page lists no maker.
 *
 * @param array $model afoideli_tcat_model().
 * @return string
 */
function afoideli_tcat_intro_text( $model ) {
	if ( '' === $model['intro'] ) {
		return '';
	}
	$names = array_map(
		static function ( $brand ) {
			return $brand['name'];
		},
		$model['brands']
	);
	return sprintf( $model['intro'], afoideli_tcat_series( $names, $model['labels'] ) );
}

/**
 * A list joined as a sentence: "a, b και c" / "a, b and c". The items are given as they are to print.
 *
 * @param string[] $items  The items.
 * @param array    $labels afoideli_tcat_labels().
 * @return string
 */
function afoideli_tcat_series( $items, $labels ) {
	$items = array_values( $items );
	if ( count( $items ) < 2 ) {
		return implode( '', $items );
	}
	$last = array_pop( $items );
	return implode( ', ', $items ) . ' ' . $labels['and'] . ' ' . $last;
}

/**
 * The assistance band under the lists, as the pack's own page of this category carries it: its title and sentence are
 * the site's settings (`assist.title`, `assist.body`), which the pack holds and WordPress does not import. At the
 * production stage a line that is still «[PLACEHOLDER] …» is left out (docs/rules/content.md). The link to the contact
 * page is the site's own words.
 *
 * @param string $lang "el" or "en".
 * @return array{title: string, body: string, action: string, path: string}
 */
function afoideli_tcat_assist( $lang ) {
	$band = array(
		'title'  => '',
		'body'   => '',
		'action' => afoideli_word( $lang, 'ds.book', 'en' === $lang ? 'Book a visit' : 'Κλείστε ραντεβού' ),
		'path'   => 'en' === $lang ? '/en/contact' : '/contact',
	);
	$page = afoideli_pack_page( $lang, '/categories/' . AFOIDELI_TCAT_CATEGORY );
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
 * The page's head, of the shape of a pack page's (inc/head.php prints it): title, description, canonical, the other
 * language, Open Graph, preloads, `noindex` and `ld` (the JSON-LD), as the tile collection's (D-031).
 *
 * @param array $model afoideli_tcat_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_tcat_head( $model, $frame ) {
	$labels      = $model['labels'];
	$title       = $model['name'] . ' · ' . $labels['business'];
	$description = afoideli_tcat_intro_text( $model );

	$el         = '/categories/' . AFOIDELI_TCAT_CATEGORY;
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
		'og:type'  => 'website',
		'og:title' => $title,
		'og:url'   => $canonical,
	);
	if ( '' !== $description ) {
		$og['og:description'] = $description;
	}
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
			'as'   => 'image',
			'href' => $picture['url'],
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
		'ld'          => afoideli_tcat_structured_data( $model, $description, $canonical, $picture ),
	);
}

/**
 * The structured data: a CollectionPage whose main entity is the list of the collections it shows first, each by its
 * name and address, and a BreadcrumbList matching the trail. Nothing sold: no Product, Offer, price, availability,
 * rating or GTIN.
 *
 * @param array      $model       afoideli_tcat_model().
 * @param string     $description The page's description.
 * @param string     $canonical   The page's address.
 * @param array|null $picture     The social picture.
 * @return array
 */
function afoideli_tcat_structured_data( $model, $description, $canonical, $picture ) {
	$page = array(
		'@type'      => 'CollectionPage',
		'@id'        => $canonical . '#page',
		'url'        => $canonical,
		'name'       => $model['name'],
		'inLanguage' => $model['lang'],
		'breadcrumb' => array( '@id' => $canonical . '#breadcrumb' ),
	);
	if ( '' !== $description ) {
		$page['description'] = $description;
	}
	if ( null !== $picture ) {
		$page['image'] = $picture['url'];
	}
	if ( array() !== $model['collections'] ) {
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
	return array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			$page,
			array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $canonical . '#breadcrumb',
				'itemListElement' => array(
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
						'item'     => $canonical,
					),
				),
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
function afoideli_tcat_is_current() {
	$page = afoideli_page();
	return is_array( $page ) && AFOIDELI_TCAT_FAMILY === ( $page['family'] ?? null );
}

/**
 * The family's sheet, after the theme's own, on this family's pages only.
 */
function afoideli_tcat_enqueue() {
	if ( ! afoideli_tcat_is_current() ) {
		return;
	}
	$file = 'assets/css/tap-category.css';
	wp_enqueue_style( 'afoideli-tap-category', get_template_directory_uri() . '/' . $file, array( 'afoideli-menu' ), afoideli_asset_version( $file ) );
}
add_action( 'wp_enqueue_scripts', 'afoideli_tcat_enqueue', 21 );

/**
 * The family's script, after the theme's own, on this family's pages only (inc/enqueue.php, afoideli_page_scripts).
 *
 * @param string[]   $files  Paths relative to the theme.
 * @param array|null $record The page record.
 * @return string[]
 */
function afoideli_tcat_scripts( $files, $record ) {
	if ( is_array( $record ) && AFOIDELI_TCAT_FAMILY === ( $record['family'] ?? null ) ) {
		$files[] = 'assets/js/tap-category.js';
	}
	return $files;
}
add_filter( 'afoideli_page_scripts', 'afoideli_tcat_scripts', 10, 2 );
