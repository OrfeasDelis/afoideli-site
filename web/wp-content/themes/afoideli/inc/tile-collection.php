<?php
/**
 * The tile collection page family (docs/design/pages/TILE_COLLECTION.md): every collection whose record has
 * `category: tiles`, drawn from its record at /collections/<slug>/ and /en/collections/<slug>/.
 *
 * How it joins the theme (D-030): the router asks afoideli_tc_route() before it looks in the pack. When the plugin holds
 * a published tile collection at that address, this file builds a page record of the same shape as a page of the pack
 * (key, lang, head, css, pre, main, post, islands) and the router hands it to views/pack-page.php, exactly as it hands a
 * page of the pack. So the head (inc/head.php), the stylesheets and scripts (inc/enqueue.php), the two JSON blocks
 * (inc/render.php) and the form posted without scripts (inc/enquiry/nojs.php) keep one road. The frame (header, menu,
 * footer, saved list) is the language's /__frame from the pack; `main` is views/tile-collection.php, printed from the
 * record; the request band is views/enquiry-band.php. With the plugin inactive, or no published record at the address,
 * nothing here answers and the theme behaves as before.
 *
 * The head tags are the theme's (D-031): title, description, canonical, alternates, Open Graph, robots and the JSON-LD
 * are built here from the record and printed by inc/head.php.
 *
 * Nothing here writes to the database. A template names no record: what differs between two pages comes from the record.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it. */
const AFOIDELI_TC_FAMILY = 'tile-collection';

/**
 * The family's interface words, from the specification's "Labels" table. Content never comes from here.
 *
 * @param string $lang "el" or "en".
 * @return array<string, mixed>
 */
function afoideli_tc_labels( $lang ) {
	$el = array(
		'gallery'       => 'Φωτογραφίες της συλλογής',
		'view'          => 'Προβολή φωτογραφίας',
		'prev'          => 'Προηγούμενη φωτογραφία',
		'next'          => 'Επόμενη φωτογραφία',
		'close'         => 'Κλείσιμο',
		'pending'       => 'Εικόνα σε αναμονή',
		'thickness'     => 'Πάχος',
		'uses'          => 'Χρήσεις συλλογής',
		'apps'          => array(
			'floor'   => 'Δάπεδα',
			'wall'    => 'Τοίχοι',
			'pool'    => 'Πισίνες',
			'worktop' => 'Πάγκοι',
			'outdoor' => 'Εξωτερικοί χώροι',
		),
		'samples'       => 'Ζητήστε δείγματα',
		'save'          => 'Προσθήκη στη λίστα επιλογών',
		'enquiry'       => 'Αίτημα',
		'nav'           => 'Σε αυτή τη σελίδα',
		'nav_range'     => 'Χρώματα',
		'nav_sizes'     => 'Μεγέθη και κωδικοί',
		'nav_products'  => 'Προϊόντα',
		'nav_documents' => 'Τεχνικά στοιχεία',
		'nav_enquiry'   => 'Αίτημα',
		'range'         => 'Χρώματα και υφές',
		'colour'        => 'Χρώμα',
		'texture'       => 'Υφή',
		'detail_view'   => 'Λεπτομέρεια υλικού',
		'reset'         => 'Επαναφορά',
		'compare'       => 'Σύγκριση μεγεθών',
		'sizes'         => 'Μεγέθη και κωδικοί',
		'size'          => 'Μέγεθος',
		'all_sizes'     => 'Όλα τα μεγέθη',
		'surface'       => 'Επιφάνεια',
		'code'          => 'Κωδικός',
		'code_colour'   => 'Κωδικός · Χρώμα',
		'back'          => 'Πίσω στην επιλογή',
		'choose'        => 'Επιλέξτε κωδικό για να δείτε το αντίστοιχο πλακάκι.',
		'changed'       => 'Το μέγεθος ή το πάχος άλλαξε. Ελέγξτε τη νέα επιλογή πριν ζητήσετε δείγμα.',
		'ask'           => 'Ρωτήστε μας',
		'advice'        => 'Για άλλους συνδυασμούς μεγέθους, πάχους και επιφάνειας, %s.',
		'advice_link'   => 'ρωτήστε μας',
		'unavailable'   => 'Δεν διατίθεται',
		'on_request'    => 'Κατόπιν ερωτήματος',
		'products'      => 'Διακοσμητικά και ειδικά τεμάχια',
		'count_one'     => '%d προϊόν',
		'count_other'   => '%d προϊόντα',
		'show_all'      => 'Εμφάνιση όλων (%d)',
		'show_fewer'    => 'Εμφάνιση λιγότερων',
		'technical'     => 'Τεχνικά στοιχεία και αρχεία',
		'specs'         => 'Τεχνικά χαρακτηριστικά',
		'property'      => 'Ιδιότητα',
		'request_pdf'   => 'Ζητήστε το PDF',
		'and'           => 'και',
		'business'      => 'Αφοί Δελή',
	);
	$en = array(
		'gallery'       => 'Collection photography',
		'view'          => 'View photograph',
		'prev'          => 'Previous photograph',
		'next'          => 'Next photograph',
		'close'         => 'Close',
		'pending'       => 'Image pending',
		'thickness'     => 'Thickness',
		'uses'          => 'Collection uses',
		'apps'          => array(
			'floor'   => 'Floors',
			'wall'    => 'Walls',
			'pool'    => 'Pools',
			'worktop' => 'Worktops',
			'outdoor' => 'Outdoors',
		),
		'samples'       => 'Request samples',
		'save'          => 'Add to shortlist',
		'enquiry'       => 'Enquiry',
		'nav'           => 'On this page',
		'nav_range'     => 'Colours',
		'nav_sizes'     => 'Sizes and codes',
		'nav_products'  => 'Products',
		'nav_documents' => 'Technical data',
		'nav_enquiry'   => 'Enquiry',
		'range'         => 'Colours and textures',
		'colour'        => 'Colour',
		'texture'       => 'Texture',
		'detail_view'   => 'Material detail',
		'reset'         => 'Reset',
		'compare'       => 'Compare sizes',
		'sizes'         => 'Sizes and codes',
		'size'          => 'Size',
		'all_sizes'     => 'All sizes',
		'surface'       => 'Surface',
		'code'          => 'Code',
		'code_colour'   => 'Code · Colour',
		'back'          => 'Back to selection',
		'choose'        => 'Choose a code to view the corresponding tile.',
		'changed'       => 'The size or thickness has changed. Check the new selection before requesting a sample.',
		'ask'           => 'Ask us',
		'advice'        => 'For other combinations of size, thickness and surface, %s.',
		'advice_link'   => 'ask us',
		'unavailable'   => 'Not available',
		'on_request'    => 'On request',
		'products'      => 'Decors and special pieces',
		'count_one'     => '%d product',
		'count_other'   => '%d products',
		'show_all'      => 'Show all (%d)',
		'show_fewer'    => 'Show fewer',
		'technical'     => 'Technical data and files',
		'specs'         => 'Technical specifications',
		'property'      => 'Property',
		'request_pdf'   => 'Request PDF',
		'and'           => 'and',
		'business'      => 'Afoi Deli',
	);
	return 'en' === $lang ? $en : $el;
}

// ------------------------------------------------------------------------------------------------- reading the record

/**
 * A record's value in one language: a pair { el, en } gives its language; anything else comes back unchanged.
 *
 * @param mixed  $value A record's value.
 * @param string $lang  "el" or "en".
 * @return mixed
 */
function afoideli_tc_l10n( $value, $lang ) {
	if ( is_array( $value ) && array_key_exists( 'el', $value ) && array_key_exists( 'en', $value ) ) {
		return null !== $value[ $lang ] ? $value[ $lang ] : $value['el'];
	}
	return $value;
}

/**
 * A text of the record in one language, as a string ("" when it is not text).
 *
 * @param mixed  $value A record's value.
 * @param string $lang  "el" or "en".
 * @return string
 */
function afoideli_tc_text( $value, $lang ) {
	$value = afoideli_tc_l10n( $value, $lang );
	return is_string( $value ) || is_int( $value ) || is_float( $value ) ? (string) $value : '';
}

/**
 * A number the site writes itself: the decimal comma in Greek, the point in English (docs/rules/content.md, units).
 * A value stored as text is a maker's printed value and comes back as stored.
 *
 * @param mixed  $value A number, or a printed value.
 * @param string $lang  "el" or "en".
 * @return string
 */
function afoideli_tc_number( $value, $lang ) {
	if ( is_string( $value ) ) {
		return $value;
	}
	if ( ! is_int( $value ) && ! is_float( $value ) ) {
		return '';
	}
	$text = is_int( $value ) ? (string) $value : rtrim( rtrim( sprintf( '%.4F', $value ), '0' ), '.' );
	return 'el' === $lang ? str_replace( '.', ',', $text ) : $text;
}

/**
 * A thickness with its unit, joined by a non-breaking space. Text is shown as stored.
 *
 * @param mixed  $value A number of millimetres, or a printed value.
 * @param string $lang  "el" or "en".
 * @return string "" when there is none.
 */
function afoideli_tc_mm( $value, $lang ) {
	if ( is_string( $value ) ) {
		return afoideli_tc_nbsp( $value );
	}
	$number = afoideli_tc_number( $value, $lang );
	return '' === $number ? '' : $number . "\u{00A0}mm";
}

/**
 * Joins a number and the unit after it with a non-breaking space (docs/rules/content.md: units take one). Nothing else
 * of a printed value changes.
 *
 * @param string $text A printed value.
 * @return string
 */
function afoideli_tc_nbsp( $text ) {
	return (string) preg_replace( '#(\d) (?=(?:N/mm2|mm3|mm2|mm|cm|m|N)(?![\p{L}\d]))#u', "\$1\u{00A0}", (string) $text );
}

/**
 * A list joined as a sentence: "a, b και c" / "a, b and c".
 *
 * @param string[] $items The items.
 * @param string   $lang  "el" or "en".
 * @return string
 */
function afoideli_tc_series( $items, $lang ) {
	$items = array_values( $items );
	if ( count( $items ) < 2 ) {
		return implode( '', $items );
	}
	$last = array_pop( $items );
	return implode( ', ', $items ) . ' ' . afoideli_tc_labels( $lang )['and'] . ' ' . $last;
}

/**
 * The address of a picture of the store, from a record's site path ("/media/…"); an address is kept as it is.
 *
 * @param mixed $src A record's picture path.
 * @return string "" when there is none.
 */
function afoideli_tc_media( $src ) {
	if ( ! is_string( $src ) || '' === $src ) {
		return '';
	}
	if ( preg_match( '#^https?://#', $src ) ) {
		return $src;
	}
	return afoideli_media_base() . '/' . ltrim( $src, '/' );
}

/**
 * Whether a line of the record's `facts` is a count («6 χρώματα») or only a measure («6 mm, 9 mm και 20 mm»): the
 * lines the facts list does not show (the specification, "The facts list", point 4).
 *
 * @param string $line A fact line.
 * @return bool
 */
function afoideli_tc_is_count_or_measure( $line ) {
	$line = trim( $line );
	if ( '' === $line ) {
		return true;
	}
	if ( preg_match( '/^\d+(?:[.,]\d+)?\s/u', $line ) ) {
		return true;
	}
	return (bool) preg_match( '#^(?:[\d\s.,x×/]|mm|cm|m|και|and)+$#u', $line );
}

/**
 * A file's key in `?doc=`: the slug of its English label («sensiterre-catalogue»), cut to the 60 characters an address's
 * value may hold.
 *
 * @param array $file A file of the record's `downloads`.
 * @return string
 */
function afoideli_tc_file_key( $file ) {
	return substr( afoideli_tc_key( afoideli_tc_text( $file['label'] ?? '', 'en' ) ), 0, 60 );
}

/**
 * The key of a printed size or thickness in a selection's address (`siz`, `thk`): lower case, every run of characters
 * other than a-z, 0-9 and "." made one "-", none at either end. «60x120 cm» gives 60x120-cm, «20 mm» 20-mm. The site's
 * addresses allow a query only keys of one to three letters and values of A-Z, a-z, 0-9, ".", "_" and "-"
 * (inc/enquiry/rules.php), so a printed value with a space, a comma or an inch mark cannot travel as it is printed.
 * The server derives the key and prints it into the page; the script never derives one. A thickness's key is made from
 * its English text («8.5 mm»), so that it is the same in both languages. On 13 December 2026 no surface of the 148 tile
 * records had two rows with the same two keys, and no key was longer than 60 characters.
 *
 * @param string $text A printed value.
 * @return string
 */
function afoideli_tc_key( $text ) {
	return trim( (string) preg_replace( '/[^a-z0-9.]+/', '-', strtolower( (string) $text ) ), '-' );
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * The tile collection a request asks for, or null: the plugin is active, the path is /collections/<slug>, a published
 * post of the catalogue carries that slug, its record is a tile collection with that slug, and the record has a
 * published post in the request's language. Without Polylang Pro the English post's slug has a suffix, so the record
 * is found by the slug its Greek post carries and the English post only by the record's id (docs/STATE.md).
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ record, langs ]: the record, and the languages that have a published post of it.
 */
function afoideli_tc_route( $request ) {
	static $found = array();
	if ( ! function_exists( 'afoideli_record' ) || ! post_type_exists( 'afd_collection' ) ) {
		return null;
	}
	if ( ! is_array( $request ) || ! preg_match( '#^/collections/([a-z0-9][a-z0-9-]*)$#', $request['key'], $match ) ) {
		return null;
	}
	$slug = $match[1];
	if ( array_key_exists( $slug, $found ) ) {
		$hit = $found[ $slug ];
	} else {
		$hit            = afoideli_tc_find( $slug );
		$found[ $slug ] = $hit;
	}
	return null !== $hit && in_array( $request['lang'], $hit['langs'], true ) ? $hit : null;
}

/**
 * The record a slug names and the languages it is published in; null when it is not a published tile collection.
 *
 * @param string $slug A collection's slug.
 * @return array|null
 */
function afoideli_tc_find( $slug ) {
	$posts = get_posts(
		array(
			'post_type'              => 'afd_collection',
			'name'                   => $slug,
			'post_status'            => 'publish',
			'numberposts'            => 1,
			'fields'                 => 'ids',
			'lang'                   => '',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		)
	);
	if ( array() === $posts ) {
		return null;
	}
	$uid = get_post_meta( (int) $posts[0], '_afd_uid', true );
	if ( ! is_string( $uid ) || '' === $uid ) {
		return null;
	}
	$record = afoideli_record( 'collection', $uid );
	if ( ! is_array( $record ) || 'tiles' !== ( $record['category'] ?? null ) || $slug !== ( $record['slug'] ?? null ) ) {
		return null;
	}
	$langs = array();
	foreach ( afoideli_tc_posts( 'afd_collection', '_afd_uid', $uid ) as $post_id ) {
		$lang = get_post_meta( $post_id, '_afd_lang', true );
		if ( in_array( $lang, array( 'el', 'en' ), true ) && ! in_array( $lang, $langs, true ) ) {
			$langs[] = $lang;
		}
	}
	return array(
		'record' => $record,
		'langs'  => $langs,
	);
}

/**
 * The published posts of a type whose meta key holds a value, in every language, by id.
 *
 * @param string      $post_type A post type of the catalogue.
 * @param string      $key       A meta key the importer writes.
 * @param string      $value     Its value.
 * @param string|null $lang      Only the posts of this language (the `_afd_lang` meta), or all.
 * @return int[]
 */
function afoideli_tc_posts( $post_type, $key, $value, $lang = null ) {
	$meta = array(
		array(
			'key'   => $key,
			'value' => $value,
		),
	);
	if ( null !== $lang ) {
		$meta[] = array(
			'key'   => '_afd_lang',
			'value' => $lang,
		);
	}
	return array_map(
		'intval',
		get_posts(
			array(
				'post_type'              => $post_type,
				'post_status'            => 'publish',
				'numberposts'            => -1,
				'fields'                 => 'ids',
				'orderby'                => 'ID',
				'order'                  => 'ASC',
				'lang'                   => '',
				'no_found_rows'          => true,
				'update_post_term_cache' => false,
				'meta_query'             => $meta, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			)
		)
	);
}

/**
 * The name of a category or sub-category in a language, from its term ("tiles", "tiles/terracotta"); null when it
 * has no term in that language, that is no page.
 *
 * @param string $uid  The category's id as the importer writes it.
 * @param string $lang "el" or "en".
 * @return string|null
 */
function afoideli_tc_category_name( $uid, $lang ) {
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
	return is_array( $terms ) && isset( $terms[0] ) && $terms[0] instanceof WP_Term ? $terms[0]->name : null;
}

// ------------------------------------------------------------------------------------------------- the page

/**
 * Hooks the router calls: the page record of a tile collection, built from its record, of the shape of a page of the
 * pack (afoideli_pack_get()). Null when the frame of the language cannot be read: the router then goes on as before.
 *
 * @param array  $hit     afoideli_tc_route().
 * @param array  $request afoideli_current_request().
 * @return array|null
 */
function afoideli_tc_page( $hit, $request ) {
	$lang  = $request['lang'];
	$frame = afoideli_pack_page( $lang, '/__frame' );
	if ( null === $frame ) {
		return null;
	}
	$model = afoideli_tc_model( $hit['record'], $lang, $hit['langs'], afoideli_tc_query() );

	ob_start();
	afoideli_tc_print_main( $model );
	$main = (string) ob_get_clean();

	return array(
		'key'     => $request['key'],
		'lang'    => $lang,
		'status'  => 200,
		'head'    => afoideli_tc_head( $model, $frame ),
		'css'     => $frame['css'],
		'pre'     => $frame['pre'],
		'main'    => $main,
		'post'    => $frame['post'],
		'islands' => (object) $model['islands'],
		'family'  => AFOIDELI_TC_FAMILY,
		'query'   => $model['selection_query'],
	);
}

/**
 * The selection the address asks for: the query parameters of the specification, as strings ("" when absent or not
 * text). Read only to be compared with the record's own values.
 *
 * @return array{col: string, sur: string, code: string}
 */
function afoideli_tc_query() {
	$query = array();
	foreach ( array( 'col', 'sur', 'cod' ) as $name ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- compared with the record's values only, never printed.
		$query[ $name ] = isset( $_GET[ $name ] ) && is_string( $_GET[ $name ] ) ? sanitize_text_field( wp_unslash( $_GET[ $name ] ) ) : '';
	}
	return $query;
}

/**
 * Prints the page's main element from its model (views/tile-collection.php).
 *
 * @param array $model afoideli_tc_model().
 */
function afoideli_tc_print_main( $model ) {
	$afoideli_tc = $model;
	include get_template_directory() . '/views/tile-collection.php';
}

/**
 * Everything the template prints, worked out from the record: no HTML here, only values.
 *
 * @param array  $record The collection's record.
 * @param string $lang   "el" or "en".
 * @param array  $langs  The languages the record is published in.
 * @param array  $query  afoideli_tc_query().
 * @return array
 */
function afoideli_tc_model( $record, $lang, $langs, $query ) {
	$labels    = afoideli_tc_labels( $lang );
	$name      = (string) $record['name'];
	$id        = (string) $record['id'];
	$prefix    = 'en' === $lang ? '/en' : '';
	$path      = $prefix . '/collections/' . $record['slug'];
	$brand_rec = afoideli_record( 'brand', (string) $record['brand'] );
	$brand     = array(
		'name' => is_array( $brand_rec ) && isset( $brand_rec['name'] ) ? (string) $brand_rec['name'] : (string) $record['brand'],
		'path' => $prefix . '/brands/' . ( is_array( $brand_rec ) && isset( $brand_rec['slug'] ) ? $brand_rec['slug'] : $record['brand'] ),
	);

	$model = array(
		'lang'      => $lang,
		'langs'     => $langs,
		'labels'    => $labels,
		'record'    => $record,
		'id'        => $id,
		'name'      => $name,
		'path'      => $path,
		'brand'     => $brand,
		'summary'   => afoideli_tc_text( $record['summary'] ?? '', $lang ),
		'review'    => 'production' !== afoideli_stage(),
		'crumbs'    => afoideli_tc_crumbs( $record, $lang, $prefix ),
		'gallery'   => afoideli_tc_gallery( $record, $lang ),
		'request'   => in_array( 'samples', (array) ( $record['enquiry']['types'] ?? array() ), true ) ? 'samples' : 'info',
		'products'  => afoideli_tc_products( $record, $lang, $prefix ),
		'technical' => is_array( $record['technical'] ?? null ) && array() !== ( $record['technical']['rows'] ?? array() ) ? $record['technical'] : null,
		'downloads' => array_values( array_filter( (array) ( $record['downloads'] ?? array() ), 'is_array' ) ),
	);

	$model['range'] = afoideli_tc_range( $record, $lang, $model['gallery'], $query );
	$model['facts'] = afoideli_tc_facts( $record, $lang, null !== $model['range'] && array() !== $model['range']['tables'] );

	$selection               = null !== $model['range'] ? $model['range']['selection'] : null;
	$model['selection_query'] = null !== $selection && $selection['from_query'] ? $selection['query'] : '';

	// The page links: each when its section shows; the row when two or more remain.
	$nav = array();
	if ( null !== $model['range'] ) {
		$nav[] = array( 'range', $labels['nav_range'] );
		if ( array() !== $model['range']['tables'] ) {
			$nav[] = array( 'sizes', $labels['nav_sizes'] );
		}
	}
	if ( array() !== $model['products'] ) {
		$nav[] = array( 'products', $labels['nav_products'] );
	}
	if ( null !== $model['technical'] || array() !== $model['downloads'] ) {
		$nav[] = array( 'documents', $labels['nav_documents'] );
	}
	$nav[]        = array( 'enquiry', $labels['nav_enquiry'] );
	$model['nav'] = count( $nav ) >= 2 ? $nav : array();

	// The islands the theme's scripts read: the save toggles in the order they stand on the page, the page links, the form.
	$first   = array() !== $model['gallery'] ? $model['gallery'][0]['url'] : '';
	$saves   = array(
		array(
			'variant' => 'secondary',
			'item'    => array(
				'id'    => $id,
				'kind'  => 'collection',
				'name'  => $name,
				'brand' => $brand['name'],
				'href'  => $path,
				'image' => '' !== $first ? $first : null,
			),
		),
	);
	foreach ( $model['products'] as $index => $product ) {
		$model['products'][ $index ]['save'] = count( $saves );
		$saves[]                             = array(
			'item' => array(
				'id'    => $product['id'],
				'kind'  => 'model',
				'name'  => $product['name'],
				'brand' => $product['brand'],
				'href'  => $product['path'],
				'image' => '' !== $product['image']['url'] ? $product['image']['url'] : null,
			),
		);
	}
	$islands =array( 'SaveToggle' => $saves );
	if ( array() !== $model['nav'] ) {
		$islands['SectionNav'] = array(
			array(
				'sections' => array_map(
					static function ( $link ) {
						return array(
							'id'    => $link[0],
							'label' => $link[1],
						);
					},
					$model['nav']
				),
			),
		);
	}
	$model['band']                 = afoideli_tc_band( $model );
	$islands['LiveEnquiryForm']    = array( $model['band']['props'] );
	$model['islands']              = $islands;
	return $model;
}

/**
 * The trail: Home, the category, the sub-category where it has a page, the name.
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @param string $prefix "" or "/en".
 * @return array<int, array{label: string, path: string|null}>
 */
function afoideli_tc_crumbs( $record, $lang, $prefix ) {
	$crumbs   = array(
		array(
			'label' => afoideli_word( $lang, 'site.common.home', 'en' === $lang ? 'Home' : 'Αρχική' ),
			'path'  => '' === $prefix ? '/' : '/en',
		),
	);
	$category = (string) $record['category'];
	$label    = afoideli_tc_category_name( $category, $lang );
	if ( null !== $label ) {
		$crumbs[] = array(
			'label' => $label,
			'path'  => $prefix . '/categories/' . $category,
		);
	}
	if ( is_string( $record['sub'] ?? null ) && '' !== $record['sub'] ) {
		$sub = afoideli_tc_category_name( $category . '/' . $record['sub'], $lang );
		if ( null !== $sub ) {
			$crumbs[] = array(
				'label' => $sub,
				'path'  => $prefix . '/categories/' . $category . '/' . $record['sub'],
			);
		}
	}
	$crumbs[] = array(
		'label' => (string) $record['name'],
		'path'  => null,
	);
	return $crumbs;
}

/**
 * The room gallery: the hero, the card, the first two portraits, the wide photograph, then the gallery, leaving out a
 * picture with no file and one whose file an earlier one showed.
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @return array<int, array> Each: url, width, height, alt, position, caption, shown.
 */
function afoideli_tc_gallery( $record, $lang ) {
	$media    = is_array( $record['media'] ?? null ) ? $record['media'] : array();
	$pictures = array( $media['hero'] ?? null, $media['card'] ?? null );
	foreach ( array_slice( is_array( $media['portraits'] ?? null ) ? $media['portraits'] : array(), 0, 2 ) as $portrait ) {
		$pictures[] = $portrait;
	}
	$pictures[] = $media['wide'] ?? null;
	foreach ( is_array( $media['gallery'] ?? null ) ? $media['gallery'] : array() as $picture ) {
		$pictures[] = $picture;
	}
	$seen    = array();
	$gallery = array();
	foreach ( $pictures as $picture ) {
		if ( ! is_array( $picture ) || ! is_string( $picture['src'] ?? null ) || '' === $picture['src'] || isset( $seen[ $picture['src'] ] ) ) {
			continue;
		}
		$seen[ $picture['src'] ] = true;
		$gallery[]               = array(
			'url'      => afoideli_tc_media( $picture['src'] ),
			'width'    => (int) ( $picture['width'] ?? 0 ),
			'height'   => (int) ( $picture['height'] ?? 0 ),
			'alt'      => afoideli_tc_text( $picture['alt'] ?? '', $lang ),
			'position' => is_string( $picture['position'] ?? null ) && preg_match( '/^[0-9.]+% [0-9.]+%$/', $picture['position'] ) ? $picture['position'] : '',
			'caption'  => afoideli_tc_text( $picture['caption'] ?? '', $lang ),
			'shown'    => array_values( array_filter( is_array( $picture['shown'] ?? null ) ? $picture['shown'] : array(), 'is_array' ) ),
		);
	}
	return $gallery;
}

/**
 * The facts list: the key facts (but the sizes row where the size tables say it), the thickness, the uses; and the
 * fact lines that are sentences.
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @param bool   $tables Whether the size tables show.
 * @return array{rows: array<int, array{label: string, value: string}>, lines: string[]}
 */
function afoideli_tc_facts( $record, $lang, $tables ) {
	$labels = afoideli_tc_labels( $lang );
	$rows   = array();
	foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $fact ) {
		if ( ! is_array( $fact ) ) {
			continue;
		}
		$label = afoideli_tc_text( $fact['label'] ?? '', $lang );
		$value = afoideli_tc_text( $fact['value'] ?? '', $lang );
		$names = array( afoideli_tc_text( $fact['label'] ?? '', 'el' ), afoideli_tc_text( $fact['label'] ?? '', 'en' ) );
		if ( $tables && array() !== array_intersect( $names, array( 'Μεγέθη', 'Μέγεθος', 'Sizes', 'Size' ) ) ) {
			continue;
		}
		if ( '' !== $label && '' !== $value ) {
			$rows[] = array(
				'label' => $label,
				'value' => $value,
			);
		}
	}

	$thickness = array_values( array_filter( is_array( $record['thickness'] ?? null ) ? $record['thickness'] : array(), static function ( $value ) {
		return is_int( $value ) || is_float( $value ) || ( is_string( $value ) && '' !== $value );
	} ) );
	usort(
		$thickness,
		static function ( $a, $b ) {
			if ( is_string( $a ) || is_string( $b ) ) {
				return is_string( $a ) <=> is_string( $b );
			}
			return $a <=> $b;
		}
	);
	if ( array() !== $thickness ) {
		$rows[] = array(
			'label' => $labels['thickness'],
			'value' => afoideli_tc_series(
				array_map(
					static function ( $value ) use ( $lang ) {
						return afoideli_tc_mm( $value, $lang );
					},
					$thickness
				),
				$lang
			),
		);
	}

	$uses = array();
	foreach ( is_array( $record['applications'] ?? null ) ? $record['applications'] : array() as $use ) {
		if ( is_string( $use ) && isset( $labels['apps'][ $use ] ) ) {
			$uses[] = $labels['apps'][ $use ];
		}
	}
	if ( array() !== $uses ) {
		$rows[] = array(
			'label' => $labels['uses'],
			'value' => implode( ' · ', $uses ),
		);
	}

	$lines = array();
	foreach ( is_array( $record['facts'] ?? null ) ? $record['facts'] : array() as $fact ) {
		$line = afoideli_tc_text( $fact, $lang );
		if ( ! afoideli_tc_is_count_or_measure( $line ) ) {
			$lines[] = $line;
		}
	}
	return array(
		'rows'  => $rows,
		'lines' => $lines,
	);
}

/**
 * The colours and the size tables, with the selection the page opens on. Null when the record has no colour.
 *
 * @param array  $record  The record.
 * @param string $lang    "el" or "en".
 * @param array  $gallery afoideli_tc_gallery().
 * @param array  $query   afoideli_tc_query().
 * @return array|null
 */
function afoideli_tc_range( $record, $lang, $gallery, $query ) {
	$labels  = afoideli_tc_labels( $lang );
	$colours = array_values(
		array_filter(
			is_array( $record['colours'] ?? null ) ? $record['colours'] : array(),
			static function ( $colour ) {
				return is_array( $colour ) && is_string( $colour['id'] ?? null ) && '' !== $colour['id'];
			}
		)
	);
	if ( array() === $colours ) {
		return null;
	}

	// Grouped by base colour and texture only when every colour has both.
	$grouped = true;
	foreach ( $colours as $colour ) {
		if ( ! is_string( $colour['base'] ?? null ) || '' === $colour['base'] || ! is_string( $colour['texture'] ?? null ) || '' === $colour['texture'] ) {
			$grouped = false;
			break;
		}
	}

	$by_id = array();
	foreach ( $colours as $colour ) {
		$by_id[ $colour['id'] ] = array(
			'id'       => $colour['id'],
			'name'     => (string) ( $colour['name'] ?? $colour['id'] ),
			'swatch'   => afoideli_tc_media( $colour['swatch'] ?? null ),
			'status'   => in_array( $colour['status'] ?? 'documented', array( 'unavailable', 'unknown' ), true ) ? $colour['status'] : 'documented',
			'base'     => $grouped ? (string) $colour['base'] : null,
			'texture'  => $grouped ? (string) $colour['texture'] : null,
			// The column a colour stands in: its base colour's, or its own.
			'tone'     => $grouped ? sanitize_title( $colour['base'] ) : $colour['id'],
			// The colour as one name: «Sabbia Naturale», or the colour's name.
			'full'     => $grouped ? $colour['base'] . ' ' . $colour['texture'] : (string) ( $colour['name'] ?? $colour['id'] ),
			// The tile picture's alternative text: «Sabbia · Naturale», or the colour's name.
			'alt'      => $grouped ? $colour['base'] . ' · ' . $colour['texture'] : (string) ( $colour['name'] ?? $colour['id'] ),
		);
	}

	// The palette: one slab per base colour (with the first colour of that base's swatch), or one per colour.
	$slabs = array();
	foreach ( $by_id as $colour ) {
		$value = $colour['tone'];
		if ( ! isset( $slabs[ $value ] ) ) {
			$slabs[ $value ] = array(
				'value'  => $value,
				'name'   => $grouped ? $colour['base'] : $colour['name'],
				'swatch' => $colour['swatch'],
				'status' => $grouped ? 'documented' : $colour['status'],
				'first'  => $colour['id'],
			);
		}
	}

	// The surfaces in their order; a record without surfaces keys its rows by "_" and has one group without a heading.
	$formats  = is_array( $record['formats'] ?? null ) ? $record['formats'] : array();
	$surfaces = array();
	foreach ( is_array( $record['surfaces'] ?? null ) ? $record['surfaces'] : array() as $surface ) {
		if ( is_array( $surface ) && is_string( $surface['id'] ?? null ) && isset( $formats[ $surface['id'] ] ) ) {
			$surfaces[ $surface['id'] ] = (string) ( $surface['name'] ?? $surface['id'] );
		}
	}
	if ( array() === $surfaces && isset( $formats['_'] ) ) {
		$surfaces['_'] = '';
	}

	// The tables: one per texture in the order textures first appear, or one.
	$groups = array();
	foreach ( $by_id as $colour ) {
		$key = $grouped ? $colour['texture'] : '';
		if ( ! isset( $groups[ $key ] ) ) {
			$groups[ $key ] = array();
		}
		$groups[ $key ][] = $colour['id'];
	}
	$tables = array();
	$sizes  = array();
	foreach ( $groups as $texture => $ids ) {
		$bodies = array();
		foreach ( $surfaces as $surface_id => $surface_name ) {
			$rows = array();
			foreach ( is_array( $formats[ $surface_id ] ) ? $formats[ $surface_id ] : array() as $index => $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$codes = is_array( $row['codes'] ?? null ) ? $row['codes'] : array();
				$cells = array();
				$any   = false;
				$all   = false;
				foreach ( $codes as $code ) {
					if ( is_string( $code ) && '' !== $code ) {
						$all = true;
					}
				}
				foreach ( $ids as $colour_id ) {
					$code               = isset( $codes[ $colour_id ] ) && is_string( $codes[ $colour_id ] ) && '' !== $codes[ $colour_id ] ? $codes[ $colour_id ] : null;
					$cells[ $colour_id ] = $code;
					$any                = $any || null !== $code;
				}
				// A row shows where it holds a code for a colour of this table; a row with no code at all, in the table
				// without textures, with a question in every cell.
				if ( ! $any && ( $grouped || $all ) ) {
					continue;
				}
				$format = is_scalar( $row['format'] ?? null ) ? (string) $row['format'] : '';
				$rows[] = array(
					'index'     => (int) $index,
					'format'    => $format,
					'thickness' => afoideli_tc_mm( $row['thickness'] ?? null, $lang ),
					'raw'       => $row['thickness'] ?? null,
					'siz'       => afoideli_tc_key( $format ),
					'thk'       => afoideli_tc_key( str_replace( "\u{00A0}", ' ', afoideli_tc_mm( $row['thickness'] ?? null, 'en' ) ) ),
					'label'     => is_string( $row['label'] ?? null ) ? $row['label'] : '',
					'note'      => afoideli_tc_text( $row['note'] ?? '', $lang ),
					'cells'     => $cells,
				);
				// The comparison's filter: each printed size once, by its key.
				if ( '' !== $format && ! isset( $sizes[ afoideli_tc_key( $format ) ] ) ) {
					$sizes[ afoideli_tc_key( $format ) ] = $format;
				}
			}
			if ( array() !== $rows ) {
				$bodies[] = array(
					'id'   => $surface_id,
					'name' => $surface_name,
					'rows' => $rows,
				);
			}
		}
		if ( array() !== $bodies ) {
			$tables[] = array(
				'texture' => $grouped ? (string) $texture : '',
				'colours' => $ids,
				'bodies'  => $bodies,
			);
		}
	}

	$legend = array();
	foreach ( is_array( $record['formatLegend'] ?? null ) ? $record['formatLegend'] : array() as $entry ) {
		if ( is_array( $entry ) && is_string( $entry['badge'] ?? null ) ) {
			$legend[] = array(
				'badge'   => $entry['badge'],
				'meaning' => afoideli_tc_text( $entry['meaning'] ?? '', $lang ),
			);
		}
	}

	$pictures  = afoideli_tc_pictures( $record, $by_id, $surfaces );
	$selection = afoideli_tc_selection( $tables, $by_id, $gallery, $query, $lang );
	$chosen    = $by_id[ null !== $selection ? $selection['colour'] : $colours[0]['id'] ];

	// The tile picture the page opens on (D-038): the chosen article's colour in its surface where the record holds that
	// picture, else the colour's swatch («Εικόνα σε αναμονή» where it has none).
	$picture = array(
		'url' => $chosen['swatch'],
		'alt' => $chosen['alt'],
	);
	if ( null !== $selection && isset( $pictures[ $selection['colour'] ][ $selection['surface'] ] ) ) {
		$picture = $pictures[ $selection['colour'] ][ $selection['surface'] ];
	}

	return array(
		'grouped'   => $grouped,
		'colours'   => $by_id,
		'slabs'     => array_values( $slabs ),
		'tables'    => $tables,
		'surfaces'  => $surfaces,
		'sizes'     => $sizes,
		'legend'    => $legend,
		'selection' => $selection,
		'chosen'    => $chosen,
		'pictures'  => $pictures,
		'picture'   => $picture,
		'labels'    => $labels,
	);
}

/**
 * The record's pictures of a colour in a surface that are not the colour's swatch (D-038): `material[colour][surface]
 * .src`, for the surfaces the tables show. Where the record holds none, or holds the swatch's own file, the page shows
 * the colour's swatch and nothing is listed here. Each with its alternative text: the colour's («Sabbia · Naturale», or
 * the colour's name), then the surface's printed name where the record has surfaces («White · Kry»).
 *
 * @param array $record   The record.
 * @param array $colours  The colours by id, as afoideli_tc_range() makes them.
 * @param array $surfaces The surfaces the tables show, id => printed name ("" for a record without surfaces).
 * @return array<string, array<string, array{url: string, alt: string}>> By colour id, then surface id.
 */
function afoideli_tc_pictures( $record, $colours, $surfaces ) {
	$material = is_array( $record['material'] ?? null ) ? $record['material'] : array();
	$pictures = array();
	foreach ( $colours as $colour_id => $colour ) {
		$own = is_array( $material[ $colour_id ] ?? null ) ? $material[ $colour_id ] : array();
		foreach ( $surfaces as $surface_id => $surface_name ) {
			$entry = $own[ $surface_id ] ?? null;
			$url   = is_array( $entry ) ? afoideli_tc_media( $entry['src'] ?? null ) : '';
			if ( '' === $url || $url === $colour['swatch'] ) {
				continue;
			}
			$pictures[ (string) $colour_id ][ (string) $surface_id ] = array(
				'url' => $url,
				'alt' => implode( ' · ', array_filter( array( $colour['alt'], (string) $surface_name ), 'strlen' ) ),
			);
		}
	}
	return $pictures;
}

/**
 * Where a code stands in the tables: its colour, surface and row. Null when no table shows it.
 *
 * @param array  $tables The tables of afoideli_tc_range().
 * @param string $code   An article code.
 * @param string $colour Only in this colour's column, or "" for any.
 * @param string $sur    Only in this surface, or "" for any.
 * @return array|null [ colour, surface, row ]
 */
function afoideli_tc_locate( $tables, $code, $colour = '', $sur = '' ) {
	foreach ( $tables as $table ) {
		foreach ( $table['bodies'] as $body ) {
			if ( '' !== $sur && $sur !== (string) $body['id'] ) {
				continue;
			}
			foreach ( $body['rows'] as $row ) {
				foreach ( $row['cells'] as $colour_id => $cell ) {
					if ( null !== $cell && $code === $cell && ( '' === $colour || $colour === (string) $colour_id ) ) {
						return array(
							'colour'  => (string) $colour_id,
							'surface' => (string) $body['id'],
							'row'     => $row,
						);
					}
				}
			}
		}
	}
	return null;
}

/**
 * The selection the page opens on (the specification, "The selection, as rules" and "Query parameters"): the address's
 * col, sur and code where all three name one cell of the record; otherwise the first selection, which is the first
 * photograph's first named article of this collection, else the first code in reading order. Null without codes.
 *
 * @param array  $tables  The tables.
 * @param array  $colours The colours by id.
 * @param array  $gallery The room gallery.
 * @param array  $query   afoideli_tc_query().
 * @param string $lang    "el" or "en".
 * @return array|null
 */
function afoideli_tc_selection( $tables, $colours, $gallery, $query, $lang ) {
	if ( array() === $tables ) {
		return null;
	}
	$first = null;
	if ( array() !== $gallery ) {
		foreach ( $gallery[0]['shown'] as $row ) {
			if ( is_string( $row['code'] ?? null ) && '' !== $row['code'] && empty( $row['ref'] ) ) {
				$first = afoideli_tc_locate( $tables, $row['code'] );
				if ( null !== $first ) {
					break;
				}
			}
		}
	}
	if ( null === $first ) {
		foreach ( $tables as $table ) {
			foreach ( $table['bodies'] as $body ) {
				foreach ( $body['rows'] as $row ) {
					foreach ( $row['cells'] as $colour_id => $cell ) {
						if ( null !== $cell ) {
							$first = array(
								'colour'  => (string) $colour_id,
								'surface' => (string) $body['id'],
								'row'     => $row,
							);
							break 4;
						}
					}
				}
			}
		}
	}
	if ( null === $first ) {
		return null;
	}

	// The address's choice, checked whole against the record. A wrong or half-right address never guesses.
	$asked = null;
	if ( '' !== $query['col'] && '' !== $query['sur'] && '' !== $query['cod'] && isset( $colours[ $query['col'] ] ) ) {
		$asked = afoideli_tc_locate( $tables, $query['cod'], $query['col'], $query['sur'] );
	}
	$pick = null !== $asked ? $asked : $first;
	$code = (string) $pick['row']['cells'][ $pick['colour'] ];

	return array(
		'colour'     => $pick['colour'],
		'surface'    => $pick['surface'],
		'row'        => $pick['row'],
		'code'       => $code,
		'first'      => (string) $first['row']['cells'][ $first['colour'] ],
		'from_query' => null !== $asked,
		'query'      => afoideli_tc_selection_query( $pick['colour'], $pick['surface'], $code ),
	);
}

/**
 * The query of a selection's address: col, sur and code, encoded as an address encodes them.
 *
 * @param string $colour  A colour's id.
 * @param string $surface A surface's id.
 * @param string $code    An article code.
 * @return string Without "?".
 */
function afoideli_tc_selection_query( $colour, $surface, $code ) {
	return http_build_query(
		array(
			'col'  => $colour,
			'sur'  => $surface,
			'cod'  => $code,
		),
		'',
		'&',
		PHP_QUERY_RFC3986
	);
}

/**
 * The selection as one line: «Sabbia · Naturale · Matte - R10 + PTV · 120x120 cm · 9 mm · 781531»; without textures
 * it begins with the colour's name, and without surfaces it names none.
 *
 * @param array $range     afoideli_tc_range().
 * @param array $selection Its selection.
 * @return string
 */
function afoideli_tc_selection_line( $range, $selection ) {
	$colour = $range['colours'][ $selection['colour'] ];
	$parts  = array( $colour['alt'] );
	if ( '' !== ( $range['surfaces'][ $selection['surface'] ] ?? '' ) ) {
		$parts[] = $range['surfaces'][ $selection['surface'] ];
	}
	$parts[] = afoideli_tc_nbsp( $selection['row']['format'] );
	if ( '' !== $selection['row']['thickness'] ) {
		$parts[] = $selection['row']['thickness'];
	}
	$parts[] = $selection['code'];
	return implode( ' · ', array_filter( $parts, 'strlen' ) );
}

/**
 * The product cards: every published product of the collection in the page's language, grouped by type (the largest
 * group first, equal groups by the type's English name), inside a group by `order`, then the name, then the id.
 *
 * @param array  $record The collection's record.
 * @param string $lang   "el" or "en".
 * @param string $prefix "" or "/en".
 * @return array<int, array>
 */
function afoideli_tc_products( $record, $lang, $prefix ) {
	$products = array();
	$seen     = array();
	foreach ( afoideli_tc_posts( 'afd_product', '_afd_collection', (string) $record['id'], $lang ) as $post_id ) {
		$uid = get_post_meta( $post_id, '_afd_uid', true );
		if ( ! is_string( $uid ) || isset( $seen[ $uid ] ) ) {
			continue;
		}
		$seen[ $uid ] = true;
		$product      = afoideli_record( 'product', $uid );
		if ( ! is_array( $product ) || ( $product['collection'] ?? null ) !== $record['id'] ) {
			continue;
		}
		$brand     = afoideli_record( 'brand', (string) ( $product['brand'] ?? '' ) );
		$card      = is_array( $product['media']['card'] ?? null ) ? $product['media']['card'] : array();
		$thickness = is_array( $product['formats'][0] ?? null ) ? afoideli_tc_mm( $product['formats'][0]['thickness'] ?? null, $lang ) : '';
		$type      = afoideli_tc_text( $product['type'] ?? '', $lang );
		$products[] = array(
			'id'      => (string) $product['id'],
			'name'    => (string) $product['name'],
			'brand'   => is_array( $brand ) && isset( $brand['name'] ) ? (string) $brand['name'] : '',
			'path'    => $prefix . '/products/' . $product['slug'],
			'type'    => $type,
			'group'   => afoideli_tc_text( $product['type'] ?? '', 'en' ),
			'line'    => implode( ' · ', array_filter( array( $type, $thickness ), 'strlen' ) ),
			'order'   => is_int( $product['order'] ?? null ) ? $product['order'] : null,
			'contain' => 'context' !== ( $product['imageMode'] ?? 'isolated' ),
			'image'   => array(
				'url'    => afoideli_tc_media( $card['src'] ?? null ),
				'width'  => (int) ( $card['width'] ?? 0 ),
				'height' => (int) ( $card['height'] ?? 0 ),
				'alt'    => afoideli_tc_text( $card['alt'] ?? '', $lang ),
			),
		);
	}

	$sizes = array();
	foreach ( $products as $product ) {
		$sizes[ $product['group'] ] = ( $sizes[ $product['group'] ] ?? 0 ) + 1;
	}
	$collator = class_exists( 'Collator' ) ? new Collator( 'en' === $lang ? 'en' : 'el' ) : null;
	$compare  = static function ( $a, $b ) use ( $collator ) {
		return null !== $collator ? (int) $collator->compare( $a, $b ) : strcasecmp( $a, $b );
	};
	usort(
		$products,
		static function ( $a, $b ) use ( $sizes, $compare ) {
			if ( $a['group'] !== $b['group'] ) {
				return $sizes[ $b['group'] ] <=> $sizes[ $a['group'] ] ?: $compare( $a['group'], $b['group'] );
			}
			if ( $a['order'] !== $b['order'] ) {
				if ( null === $a['order'] || null === $b['order'] ) {
					return null === $a['order'] ? 1 : -1;
				}
				return $a['order'] <=> $b['order'];
			}
			return $compare( $a['name'], $b['name'] ) ?: strcmp( $a['id'], $b['id'] );
		}
	);
	return $products;
}

/**
 * What the request band shows and its form's island: the title «Ρωτήστε για το <name>», the page, the type.
 *
 * @param array $model The model so far.
 * @return array
 */
function afoideli_tc_band( $model ) {
	$lang      = $model['lang'];
	$site      = function_exists( 'afoideli_enquiry_site' ) ? afoideli_enquiry_site() : null;
	$showrooms = array();
	foreach ( is_array( $site['showrooms'] ?? null ) ? $site['showrooms'] : array() as $id => $fallback ) {
		$room        = afoideli_record( 'showroom', (string) $id );
		$showrooms[] = array(
			'id'   => (string) $id,
			'name' => is_array( $room ) && '' !== afoideli_tc_text( $room['name'] ?? '', $lang ) ? afoideli_tc_text( $room['name'], $lang ) : (string) $fallback,
		);
	}
	$consent = is_string( $site['consent'][ $lang ] ?? null ) ? $site['consent'][ $lang ] : '';
	$title   = afoideli_word( $lang, 'site.common.yourEnquiry', 'en' === $lang ? 'Your enquiry' : 'Το αίτημά σας' );
	return array(
		'lang'      => $lang,
		'name'      => $model['name'],
		'page'      => $model['path'],
		'showrooms' => $showrooms,
		'consent'   => $consent,
		'title'     => $title,
		'props'     => array(
			'title'     => $title,
			'type'      => $model['request'],
			'context'   => array(
				array(
					'id'    => $model['name'],
					'label' => $model['name'],
				),
			),
			'showrooms' => $showrooms,
			// The island carries the sentence without the review stage's marker, as the pack's pages do.
			'consent'   => '' !== $consent ? array( (string) preg_replace( '/^\[PLACEHOLDER\]\s*/', '', $consent ) ) : array(),
			'live'      => array(
				'token'   => '',
				'sending' => true,
				'lang'    => $lang,
				'compact' => true,
			),
		),
	);
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * The page's head, of the shape of a pack page's (inc/head.php prints it): title, description, canonical, the other
 * language, Open Graph, preloads; and two keys only this family sets: `noindex` and `ld` (the JSON-LD).
 *
 * @param array $model afoideli_tc_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_tc_head( $model, $frame ) {
	$record = $model['record'];
	$lang   = $model['lang'];
	$labels = $model['labels'];
	$seo    = is_array( $record['seo'] ?? null ) ? $record['seo'] : array();

	$title = afoideli_tc_text( $seo['title'] ?? '', $lang );
	if ( '' === $title ) {
		$title = $model['name'] . ' · ' . $model['brand']['name'] . ' · ' . $labels['business'];
	}
	$description = afoideli_tc_text( $seo['description'] ?? '', $lang );
	if ( '' === $description ) {
		$description = $model['summary'];
		$facts       = is_array( $record['facts'] ?? null ) ? $record['facts'] : array();
		$first       = isset( $facts[0] ) ? afoideli_tc_text( $facts[0], $lang ) : '';
		if ( '' !== $first && ! afoideli_tc_is_count_or_measure( $first ) ) {
			$description .= ' ' . $first;
		}
	}

	$el         = '/collections/' . $record['slug'];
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
	$picture   = afoideli_tc_social_picture( $record, $lang );
	$og        = array(
		'og:type'        => 'website',
		'og:title'       => $title,
		'og:description' => $description,
		'og:url'         => $canonical,
	);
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
	if ( array() !== $model['gallery'] ) {
		$preload[] = array(
			'as'   => 'image',
			'href' => $model['gallery'][0]['url'],
		);
	}

	$published = 'published' === ( $record['status'] ?? '' ) && array() === (array) ( $record['flags'] ?? array() );
	return array(
		'title'       => $title,
		'description' => $description,
		'canonical'   => $model['path'],
		'alternates'  => $alternates,
		'og'          => $og,
		'preload'     => $preload,
		'noindex'     => 'production' !== afoideli_stage() || ! $published,
		'ld'          => afoideli_tc_structured_data( $model, $description, $canonical, $picture ),
	);
}

/**
 * The social picture: the hero, else the card.
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @return array|null url, width, height, alt.
 */
function afoideli_tc_social_picture( $record, $lang ) {
	foreach ( array( 'hero', 'card' ) as $slot ) {
		$picture = $record['media'][ $slot ] ?? null;
		if ( is_array( $picture ) && is_string( $picture['src'] ?? null ) && '' !== $picture['src'] ) {
			return array(
				'url'    => afoideli_tc_media( $picture['src'] ),
				'width'  => (int) ( $picture['width'] ?? 0 ),
				'height' => (int) ( $picture['height'] ?? 0 ),
				'alt'    => afoideli_tc_text( $picture['alt'] ?? '', $lang ),
			);
		}
	}
	return null;
}

/**
 * The structured data: a CollectionPage about the collection and its maker, and a BreadcrumbList matching the trail.
 * Nothing sold: no Product, Offer, price, availability, rating or GTIN, and no article code.
 *
 * @param array      $model       afoideli_tc_model().
 * @param string     $description The page's description.
 * @param string     $canonical   The page's address.
 * @param array|null $picture     The social picture.
 * @return array
 */
function afoideli_tc_structured_data( $model, $description, $canonical, $picture ) {
	$page = array(
		'@type'       => 'CollectionPage',
		'@id'         => $canonical . '#page',
		'url'         => $canonical,
		'name'        => $model['name'] . ' · ' . $model['brand']['name'],
		'description' => $description,
		'inLanguage'  => $model['lang'],
		'about'       => array(
			array(
				'@type' => 'Thing',
				'name'  => $model['name'],
			),
			array(
				'@type' => 'Brand',
				'name'  => $model['brand']['name'],
				'url'   => afoideli_url( $model['brand']['path'] ),
			),
		),
		'breadcrumb'  => array( '@id' => $canonical . '#breadcrumb' ),
	);
	if ( null !== $picture ) {
		$page['image'] = $picture['url'];
	}
	$items = array();
	foreach ( $model['crumbs'] as $index => $crumb ) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $index + 1,
			'name'     => $crumb['label'],
			'item'     => null === $crumb['path'] ? $canonical : afoideli_url( $crumb['path'] ),
		);
	}
	return array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			$page,
			array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $canonical . '#breadcrumb',
				'itemListElement' => $items,
			),
		),
	);
}

// ------------------------------------------------------------------------------------------------- the request band

/**
 * What a request names on a tile collection's page, from its record (inc/enquiry/site.php asks this before the pack):
 * the page itself, a chosen article (?col&sur&cod, checked together as the page checks them), a question about a cell
 * with no code (?col&sur&siz&thk, the keys of afoideli_tc_key()) or a file (?doc=<key>). Its words are the email's, in Greek, as the
 * pack's answers are: «Florim SensiTerre», «Florim SensiTerre · Sabbia · Grana · Smart In&Out - R11 + PTV · 60x120 cm ·
 * 20 mm · 781549». A query of any other shape, or one the record does not hold whole, names nothing: nothing is
 * repaired.
 *
 * @param string      $greek The page's Greek path, without query: "/collections/<slug>".
 * @param string|null $query The query as it came, without "?"; null for none.
 * @param bool        $english Whether the address was the English one.
 * @return array|false|null An answer { key, label }; false when the path is a tile collection's page and the query
 *                          names nothing (refused); null when the path is not a tile collection's page (ask the pack).
 */
function afoideli_tc_enquiry_resolve( $greek, $query, $english ) {
	if ( ! is_string( $greek ) || ! preg_match( '#^/collections/([a-z0-9][a-z0-9-]*)$#', $greek, $match ) ) {
		return null;
	}
	$hit = afoideli_tc_route(
		array(
			'key'  => $greek,
			'lang' => $english ? 'en' : 'el',
		)
	);
	if ( null === $hit ) {
		return null;
	}
	$record = $hit['record'];
	$brand  = afoideli_record( 'brand', (string) $record['brand'] );
	$title  = trim( ( is_array( $brand ) && isset( $brand['name'] ) ? $brand['name'] . ' ' : '' ) . $record['name'] );
	if ( null === $query ) {
		return array(
			'key'   => $greek,
			'label' => $title,
		);
	}

	// The query, every key once, in no particular order.
	$asked = array();
	foreach ( explode( '&', $query ) as $pair ) {
		$parts = explode( '=', $pair, 2 );
		$key   = urldecode( $parts[0] );
		if ( '' === $key || isset( $asked[ $key ] ) || ! isset( $parts[1] ) ) {
			return false;
		}
		$asked[ $key ] = urldecode( $parts[1] );
	}
	$keys = array_keys( $asked );
	sort( $keys, SORT_STRING );
	$labels = afoideli_tc_labels( 'el' );
	$range  = afoideli_tc_range(
		$record,
		'el',
		afoideli_tc_gallery( $record, 'el' ),
		array(
			'col'  => '',
			'sur'  => '',
			'code' => '',
		)
	);
	$plain  = static function ( $text ) {
		return trim( (string) preg_replace( '/\s+/u', ' ', str_replace( "\u{00A0}", ' ', (string) $text ) ) );
	};
	$name   = static function ( $parts ) use ( $plain ) {
		return implode( ' · ', array_filter( array_map( $plain, $parts ), 'strlen' ) );
	};
	$canon  = static function ( $pairs ) use ( $greek ) {
		return $greek . '?' . http_build_query( $pairs, '', '&', PHP_QUERY_RFC3986 );
	};

	// A chosen article: the colour, the surface and the code name one cell of the size tables.
	if ( array( 'cod', 'col', 'sur' ) === $keys && null !== $range && isset( $range['colours'][ $asked['col'] ] ) ) {
		$at = afoideli_tc_locate( $range['tables'], $asked['cod'], $asked['col'], $asked['sur'] );
		if ( null === $at ) {
			return false;
		}
		$line = afoideli_tc_selection_line(
			$range,
			array(
				'colour'  => $at['colour'],
				'surface' => $at['surface'],
				'row'     => $at['row'],
				'code'    => $asked['cod'],
			)
		);
		return array(
			'key'   => $canon(
				array(
					'col' => $at['colour'],
					'sur' => $at['surface'],
					'cod' => $asked['cod'],
				)
			),
			'label' => $name( array( $title, $line ) ),
		);
	}

	// A question: exactly one row the tables show, in that surface, with that size and thickness key, where that colour
	// has no code.
	if ( array( 'col', 'siz', 'sur', 'thk' ) === $keys && null !== $range && isset( $range['colours'][ $asked['col'] ] ) ) {
		$found = array();
		foreach ( $range['tables'] as $table ) {
			foreach ( $table['bodies'] as $body ) {
				if ( (string) $body['id'] !== $asked['sur'] ) {
					continue;
				}
				foreach ( $body['rows'] as $row ) {
					if ( $row['siz'] === $asked['siz'] && $row['thk'] === $asked['thk'] && array_key_exists( $asked['col'], $row['cells'] ) ) {
						$found[] = array( $body, $row );
					}
				}
			}
		}
		if ( 1 !== count( $found ) || null !== $found[0][1]['cells'][ $asked['col'] ] ) {
			return false;
		}
		list( $body, $row ) = $found[0];
		return array(
			'key'   => $canon(
				array(
					'col' => $asked['col'],
					'sur' => (string) $body['id'],
					'siz' => $row['siz'],
					'thk' => $row['thk'],
				)
			),
			'label' => $name( array( $title, $range['colours'][ $asked['col'] ]['full'], $range['surfaces'][ $body['id'] ] ?? '', $row['format'], $row['thickness'], $labels['ask'] ) ),
		);
	}

	// A file the page offers on request, by its key (the slug of its English label).
	if ( array( 'doc' ) === $keys ) {
		foreach ( (array) ( $record['downloads'] ?? array() ) as $file ) {
			if ( ! is_array( $file ) || '' === $asked['doc'] || afoideli_tc_file_key( $file ) !== $asked['doc'] ) {
				continue;
			}
			$type = is_string( $file['type'] ?? null ) && '' !== $file['type'] ? ' (' . $file['type'] . ')' : '';
			return array(
				'key'   => $canon( array( 'doc' => $asked['doc'] ) ),
				'label' => $name( array( $title, afoideli_tc_text( $file['label'] ?? '', 'el' ) . $type ) ),
			);
		}
		return false;
	}
	return false;
}

// ------------------------------------------------------------------------------------------------- hooks

/**
 * Whether the current page is one of this family.
 *
 * @return bool
 */
function afoideli_tc_is_current() {
	$page = afoideli_page();
	return is_array( $page ) && AFOIDELI_TC_FAMILY === ( $page['family'] ?? null );
}

/**
 * The family's sheet, after the theme's own, on this family's pages only.
 */
function afoideli_tc_enqueue() {
	if ( ! afoideli_tc_is_current() ) {
		return;
	}
	$file = 'assets/css/tile-collection.css';
	wp_enqueue_style( 'afoideli-tile-collection', get_template_directory_uri() . '/' . $file, array( 'afoideli-menu' ), afoideli_asset_version( $file ) );
}
add_action( 'wp_enqueue_scripts', 'afoideli_tc_enqueue', 21 );

/**
 * The family's script, after the theme's own, on this family's pages only (inc/enqueue.php, afoideli_page_scripts).
 *
 * @param string[]   $files  Paths relative to the theme.
 * @param array|null $record The page record.
 * @return string[]
 */
function afoideli_tc_scripts( $files, $record ) {
	if ( is_array( $record ) && AFOIDELI_TC_FAMILY === ( $record['family'] ?? null ) ) {
		$files[] = 'assets/js/tile-collection.js';
	}
	return $files;
}
add_filter( 'afoideli_page_scripts', 'afoideli_tc_scripts', 10, 2 );

/**
 * The language links of the footer keep the selection of the address: /en/collections/x/?col=…&sur=…&code=…#range.
 *
 * @param string     $url    The page's address in that language.
 * @param string     $lang   The language.
 * @param array|null $record The page record.
 * @return string
 */
function afoideli_tc_alt_url( $url, $lang, $record ) {
	if ( ! is_array( $record ) || AFOIDELI_TC_FAMILY !== ( $record['family'] ?? null ) || '' === ( $record['query'] ?? '' ) ) {
		return $url;
	}
	if ( ! isset( $record['head']['alternates'][ $lang ] ) ) {
		return $url;
	}
	return $url . '?' . $record['query'] . '#range';
}
add_filter( 'afoideli_alt_url', 'afoideli_tc_alt_url', 10, 3 );
