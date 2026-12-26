<?php
/**
 * The collection page family (docs/design/pages/TILE_COLLECTION.md): every collection of tiles and, since D-216, of
 * the other categories of AFOIDELI_TC_CATEGORIES, drawn from its record at /collections/<slug>/ and
 * /en/collections/<slug>/. One template: a material has its colours beside one large picture, whatever it is made of,
 * then its products, its documents and the collections to look at next.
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

/** The categories whose collections this template draws (D-216). The others have a template of their own. */
const AFOIDELI_TC_CATEGORIES = array( 'tiles', 'natural-materials', 'parquet', 'shading', 'accessories', 'wall-panels', 'furniture', 'wellness', 'mirrors', 'radiators' );

/** The categories whose colours are mixes known by a name and a code (D-224): each a choice, with a picture or without, among those beside it. */
const AFOIDELI_TC_BY_MIX = array( 'natural-materials' );

/** The categories whose collections stand under their maker's listing (D-227): the plugin's AFOIDELI_LCAT_BY_MAKER, which these pages do not load. */
const AFOIDELI_TC_BY_MAKER = array( 'parquet' );

/** The categories whose collections open on the picker, one photograph beside every choice (inc/tile-picker.php; D-221, D-226). */
const AFOIDELI_TC_PICKED = array( 'tiles', 'natural-materials', 'parquet' );

/** The categories whose collections are chosen by model and finish (D-228): the plugin's AFOIDELI_LCAT_BY_MODEL. A collection they only list too is one. */
const AFOIDELI_TC_BY_MODEL = array( 'shading' );

/**
 * Whether a collection is chosen by model and finish: its own category, or one that lists it too, is such a category.
 *
 * @param array $record A collection record.
 * @return bool
 */
function afoideli_tc_is_modelled( $record ) {
	return array() !== array_intersect( afoideli_listing_categories( $record ), AFOIDELI_TC_BY_MODEL );
}

/**
 * Whether a collection opens on the picker.
 *
 * @param array $record A collection record.
 * @return bool
 */
function afoideli_tc_is_picked( $record ) {
	return in_array( $record['category'] ?? null, AFOIDELI_TC_PICKED, true ) || afoideli_tc_is_modelled( $record );
}

/**
 * The category the visitor came from, where it lists the collection beside its own (`?from=`, D-228): the way back is to
 * it. "" for every other address: the collection's own category.
 *
 * @param array $record A collection record.
 * @return string
 */
function afoideli_tc_from( $record ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- compared with the record's own categories.
	$from = isset( $_GET['from'] ) && is_string( $_GET['from'] ) ? sanitize_key( wp_unslash( $_GET['from'] ) ) : '';
	return in_array( $from, array_slice( afoideli_listing_categories( $record ), 1 ), true ) ? $from : '';
}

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
		'ask_collection' => 'Ρωτήστε για τη συλλογή',
		'range_plain'   => 'Χρώματα',
		'find'          => 'Αναζήτηση χρώματος',
		'no_match'      => 'Δεν βρέθηκε χρώμα.',
		'board_add'     => 'Προσθήκη σε σύνθεση',
		'board_a'       => 'Σύνθεση Α',
		'board_b'       => 'Σύνθεση Β',
		'board_visual'  => 'Οπτική αναφορά χωρίς κωδικό προϊόντος.',
		'board_added'   => 'Προστέθηκε στη σύνθεση',
		'board_full'    => 'Η σύνθεση είναι γεμάτη.',
		'board_view'    => 'Δείτε τη σύνθεση',
		'invalid'       => 'Η επιλογή του συνδέσμου δεν βρέθηκε. Εμφανίζεται η αρχική επιλογή.',
		'nav_products'  => 'Ντεκόρ και τεμάχια',
		'nav_documents' => 'Τεχνικά στοιχεία',
		'range'         => 'Χρώματα και υφές',
		'colour'        => 'Χρώμα',
		'texture'       => 'Υφή',
		'detail_view'   => 'Λεπτομέρεια υλικού',
		'reset'         => 'Επαναφορά',
		'sizes'         => 'Όλα τα μεγέθη και οι κωδικοί',
		'size'          => 'Μέγεθος',
		'all_sizes'     => 'Όλα τα μεγέθη',
		'surface'       => 'Επιφάνεια',
		'code'          => 'Κωδικός',
		'changed'       => 'Το μέγεθος ή το πάχος άλλαξε. Ελέγξτε τη νέα επιλογή πριν ζητήσετε δείγμα.',
		'ask'           => 'Ρωτήστε μας',
		'unavailable'   => 'Δεν διατίθεται',
		'on_request'    => 'Κατόπιν ερωτήματος',
		'products'      => 'Ντεκόρ και τεμάχια',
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
		'ask_collection' => 'Ask about the collection',
		'range_plain'   => 'Colours',
		'find'          => 'Find a colour',
		'no_match'      => 'No matching colour.',
		'board_add'     => 'Add to board',
		'board_a'       => 'Board A',
		'board_b'       => 'Board B',
		'board_visual'  => 'Visual reference without a product code.',
		'board_added'   => 'Added to board',
		'board_full'    => 'This board is full.',
		'board_view'    => 'View board',
		'invalid'       => 'We couldn’t find the linked tile. The original selection is shown.',
		'nav_products'  => 'Decors and pieces',
		'nav_documents' => 'Technical data',
		'range'         => 'Colours and textures',
		'colour'        => 'Colour',
		'texture'       => 'Texture',
		'detail_view'   => 'Material detail',
		'reset'         => 'Reset',
		'sizes'         => 'All sizes and codes',
		'size'          => 'Size',
		'all_sizes'     => 'All sizes',
		'surface'       => 'Surface',
		'code'          => 'Code',
		'changed'       => 'The size or thickness has changed. Check the new selection before requesting a sample.',
		'ask'           => 'Ask us',
		'unavailable'   => 'Not available',
		'on_request'    => 'On request',
		'products'      => 'Decors and pieces',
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

/**
 * The words a category other than tiles says differently (D-216).
 *
 * @param array  $labels afoideli_tc_labels().
 * @param array  $record The collection's record.
 * @param string $lang   "el" or "en".
 * @return array
 */
function afoideli_tc_words( $labels, $record, $lang ) {
	if ( 'tiles' === ( $record['category'] ?? null ) ) {
		return $labels;
	}
	$english = 'en' === $lang;
	$labels  = array_merge(
		$labels,
		$english
			? array( 'products' => 'Products', 'nav_products' => 'Products', 'invalid' => 'We couldn’t find the linked choice. The original selection is shown.' )
			: array( 'products' => 'Προϊόντα', 'nav_products' => 'Προϊόντα' )
	);
	// The maker's own word for the choices: «Υαλώματα», «Υλικά».
	$group = afoideli_family_text( $record['colours'][0]['group'] ?? '', $lang );
	if ( '' !== $group && ! in_array( $group, array( 'Χρώματα', 'Colours' ), true ) ) {
		$labels['colour']      = $group;
		$labels['range_plain'] = $group;
	}
	if ( in_array( $record['category'], AFOIDELI_TC_BY_MIX, true ) ) {
		$labels = array_merge(
			$labels,
			$english
				? array( 'samples' => 'Request a sample', 'compare' => 'Compare with another colour' )
				: array( 'samples' => 'Ζητήστε δείγμα', 'compare' => 'Σύγκριση με άλλο χρώμα' )
		);
	}
	if ( 'parquet' === $record['category'] ) {
		$labels['changed'] = $english ? 'The format or grade has changed. Check the new selection before requesting a sample.' : 'Η διάσταση ή η ποιότητα άλλαξε. Ελέγξτε τη νέα επιλογή πριν ζητήσετε δείγμα.';
		$labels = array_merge(
			$labels,
			$english
				? array( 'surface' => 'Wood grade', 'size' => 'Laying pattern', 'sizes' => 'All patterns, sizes and codes', 'all_sizes' => 'All patterns' )
				: array( 'surface' => 'Διαλογή ξύλου', 'size' => 'Σχέδιο τοποθέτησης', 'sizes' => 'Όλα τα σχέδια, οι διαστάσεις και οι κωδικοί', 'all_sizes' => 'Όλα τα σχέδια' )
		);
	}
	return $labels;
}

// ------------------------------------------------------------------------------------------------- reading the record

/**
 * A record in the shape the range is read from (D-216). A tile's is as it stands. Elsewhere: a parquet's grades are its
 * surfaces, each with its own rows, and a row's printed name before the colon is its short name; rows for which the
 * maker prints no code are left out, since they are one size and not a choice.
 *
 * @param array  $record A collection record.
 * @param string $lang   "el" or "en".
 * @return array
 */
function afoideli_tc_adapt( $record, $lang ) {
	if ( 'tiles' === ( $record['category'] ?? null ) ) {
		return $record;
	}
	$grades  = array_filter( is_array( $record['grades'] ?? null ) ? $record['grades'] : array(), 'is_array' );
	$formats = array();
	foreach ( is_array( $record['formats'] ?? null ) ? $record['formats'] : array() as $surface => $rows ) {
		foreach ( is_array( $rows ) ? $rows : array() as $row ) {
			if ( ! is_array( $row ) || ! is_array( $row['codes'] ?? null ) || array() === array_filter( $row['codes'] ) ) {
				continue;
			}
			$row['key']    = afoideli_family_text( $row['format'] ?? '', 'en' );
			$row['format'] = afoideli_family_text( $row['format'] ?? '', $lang );
			$row['short']  = preg_match( '/^([^:]{2,40}):\s/u', $row['format'], $match ) ? $match[1] : '';
			$formats[ array() !== $grades && is_string( $row['grade'] ?? null ) ? $row['grade'] : $surface ][] = $row;
		}
	}
	$record['formats'] = $formats;
	if ( array() !== $grades ) {
		$record['surfaces'] = $grades;
	}
	return $record;
}

/**
 * What a row's size is called where one line names the choice: its short name, else the printed format.
 *
 * @param array $row A row of afoideli_tc_range().
 * @return string
 */
function afoideli_tc_row_size( $row ) {
	return '' !== ( $row['short'] ?? '' ) ? $row['short'] : $row['format'];
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * The tile collection a request asks for, or null: the plugin is active, the path is /collections/<slug>, a published
 * post of the catalogue carries that slug, its record is a tile collection with that slug, and the record has a
 * published post in the request's language. Without Polylang Pro the English post's slug has a suffix, so the record
 * is found by the slug its Greek post carries and the English post only by the record's id (docs/STATE.md). The router
 * asks this before any other family (inc/router.php).
 *
 * @param array $request afoideli_current_request().
 * @return array|null afoideli_family_find(): the record, its id, and the languages that have a published post of it.
 */
function afoideli_tc_route( $request ) {
	return afoideli_family_record_route( $request, 'collection', 'afoideli_tc_is_family' );
}

/**
 * The tile collection a slug names, in whatever language (the product sheet reads its collection by it).
 *
 * @param string $slug A collection's slug.
 * @return array|null afoideli_family_find().
 */
function afoideli_tc_find( $slug ) {
	return afoideli_family_find( 'collection', $slug, 'afoideli_tc_is_family' );
}

/**
 * Whether a collection record is drawn by this family.
 *
 * @param array $record A collection record.
 * @return bool
 */
function afoideli_tc_is_family( $record ) {
	return in_array( $record['category'] ?? null, AFOIDELI_TC_CATEGORIES, true );
}

afoideli_family_register(
	AFOIDELI_TC_FAMILY,
	array( 'keep' => '#range' )
);

// ------------------------------------------------------------------------------------------------- the page

/**
 * The page record of a tile collection, built from its record (afoideli_family_page()). The router calls it for a hit
 * that names no page of its own. Null when the frame of the language cannot be read: the router then goes on as before.
 *
 * @param array $hit     afoideli_tc_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_tc_page( $hit, $request ) {
	// Tiles, natural materials and parquet have the picker, with a view, a sheet and a script of its own (D-221, D-226, D-227).
	$picked = afoideli_tc_is_picked( $hit['record'] );
	return afoideli_family_page(
		$picked ? AFOIDELI_PICKER_FAMILY : AFOIDELI_TC_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit, $picked ) {
			$query = afoideli_tc_query();
			$model = afoideli_tc_model( $hit['record'], $lang, $hit['langs'], $query );
			if ( $picked ) {
				$model = afoideli_picker_model( $model, array_merge( $query, afoideli_picker_query() ) );
			}
			return array(
				'main'    => $picked ? afoideli_family_view( 'tile-picker', array( 'afoideli_picker' => $model ) ) : afoideli_family_view( 'tile-collection', array( 'afoideli_tc' => $model ) ),
				'head'    => afoideli_tc_head( $model, $frame ),
				'islands' => (object) $model['islands'],
				'query'   => implode( '&', array_filter( array( '' !== afoideli_tc_from( $hit['record'] ) ? 'from=' . afoideli_tc_from( $hit['record'] ) : '', $model['selection_query'], '' !== ( $model['uses']['chosen'] ?? '' ) ? 'use=' . $model['uses']['chosen'] : '' ), 'strlen' ) ),
			);
		}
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
 * Everything the template prints, worked out from the record: no HTML here, only values.
 *
 * @param array  $record The collection's record.
 * @param string $lang   "el" or "en".
 * @param array  $langs  The languages the record is published in.
 * @param array  $query  afoideli_tc_query().
 * @return array
 */
function afoideli_tc_model( $record, $lang, $langs, $query ) {
	$labels    = afoideli_tc_words( afoideli_tc_labels( $lang ), $record, $lang );
	$tiles     = 'tiles' === $record['category'];
	$name      = (string) $record['name'];
	$id        = (string) $record['id'];
	$prefix    = 'en' === $lang ? '/en' : '';
	$path      = $prefix . '/collections/' . $record['slug'];
	$brand     = afoideli_family_brand( $record['brand'], $prefix );

	$model = array(
		'lang'      => $lang,
		'langs'     => $langs,
		'labels'    => $labels,
		'record'    => $record,
		'id'        => $id,
		'name'      => $name,
		'path'      => $path,
		'brand'     => $brand,
		'summary'   => afoideli_family_text( $record['summary'] ?? '', $lang ),
		'review'    => 'production' !== afoideli_stage(),
		'crumbs'    => afoideli_tc_crumbs( $record, $lang, $prefix ),
		'gallery'   => afoideli_tc_gallery( $record, $lang ),
		'request'   => in_array( 'samples', (array) ( $record['enquiry']['types'] ?? array() ), true ) ? 'samples' : 'info',
		'products'  => $tiles || afoideli_tc_is_modelled( $record ) ? afoideli_tc_products( $record, $lang, $prefix ) : afoideli_tc_listed_products( $record, $lang, $prefix ),
		'technical' => is_array( $record['technical'] ?? null ) && array() !== ( $record['technical']['rows'] ?? array() ) ? $record['technical'] : null,
		'downloads' => array_values( array_filter( (array) ( $record['downloads'] ?? array() ), 'is_array' ) ),
	);

	$model['range'] = afoideli_tc_range( $record, $lang, $model['gallery'], $query );
	$model['compare'] = afoideli_tc_compare( $record, $model['range'], $prefix );
	$model['facts'] = afoideli_tc_facts( $record, $lang, null !== $model['range'] && array() !== $model['range']['tables'] );
	$model['tiles'] = $tiles;
	// Elsewhere than tiles: the record's own short facts, the names of finishes whose maker gives no sample, and the
	// maker's packing. A page with nothing to choose opens with the longer introduction.
	$model['notes']   = array();
	$model['names']   = array();
	$model['packing'] = null;
	if ( ! $tiles ) {
		foreach ( is_array( $record['facts'] ?? null ) ? $record['facts'] : array() as $fact ) {
			$fact = afoideli_family_text( $fact, $lang );
			// A count of what the page shows, or a word its introduction says already, is not said twice.
			$told = afoideli_family_text( $record['summary'] ?? '', $lang ) . ' ' . afoideli_family_text( $record['intro'] ?? '', $lang );
			if ( '' !== $fact && 1 !== preg_match( '/^[0-9]+ /', $fact ) && false === mb_stripos( $told, $fact, 0, 'UTF-8' ) ) {
				$model['notes'][] = $fact;
			}
		}
		$model['packing'] = is_array( $record['packing'] ?? null ) && array() !== ( $record['packing']['rows'] ?? array() ) ? $record['packing'] : null;
		if ( null === $model['range'] ) {
			$intro            = afoideli_family_text( $record['intro'] ?? '', $lang );
			$model['summary'] = '' !== $intro ? $intro : $model['summary'];
			foreach ( is_array( $record['colours'] ?? null ) ? $record['colours'] : array() as $colour ) {
				$word = is_array( $colour ) && 'unavailable' !== ( $colour['status'] ?? '' ) ? afoideli_family_text( $colour['name'] ?? '', $lang ) : '';
				if ( '' !== $word ) {
					$model['names'][] = $word;
				}
			}
		}
	}
	$model['related'] = afoideli_browse_collections( $record, $lang, $model['brand'] );

	$selection               = null !== $model['range'] ? $model['range']['selection'] : null;
	$model['uses']            = $tiles || afoideli_tc_is_modelled( $record ) ? null : afoideli_tc_uses( $record, $model['products'], $lang );
	$model['selection_query'] = null !== $selection && $selection['from_query'] ? $selection['query'] : ( null !== $model['range'] && '' !== $query['col'] && (string) $model['range']['chosen']['id'] === $query['col'] ? 'col=' . rawurlencode( $query['col'] ) : '' );

	// The codes its maker prints of the whole collection alone (D-230).
	$model['references'] = afoideli_references( $record, $lang, $query['cod'] );
	if ( null !== $model['references'] && '' !== $model['references']['chosen'] && '' === $model['selection_query'] ) {
		$model['selection_query'] = 'cod=' . rawurlencode( $model['references']['chosen'] );
	}

	// The page links (v2, D-180): each when its section shows, and the question about the collection always, so the
	// index stands even where fewer than two section links remain. A static row: no section tracking.
	$nav = array();
	if ( array() !== $model['products'] ) {
		$nav[] = array( 'products', $labels['nav_products'] );
	}
	if ( null !== $model['references'] ) {
		$nav[] = array( 'references', $model['references']['title'] );
	}
	if ( null !== $model['technical'] || array() !== $model['downloads'] || null !== $model['packing'] || array() !== $model['names'] || array() !== $model['notes'] ) {
		$nav[] = array( 'documents', $labels['nav_documents'] );
	}
	$model['nav'] = $nav;

	// Only the product cards have save buttons. Their indexes follow the rendered order.
	$saves = array();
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
	$islands = array( 'SaveToggle' => $saves );
	$model['band']                 = afoideli_family_band( $model );
	$islands['LiveEnquiryForm']    = array( $model['band']['props'] );
	$model['islands']              = $islands;
	return $model;
}

/**
 * The trail: Home, the category, the sub-category where it has a page (parquet: the maker's), the name.
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @param string $prefix "" or "/en".
 * @return array<int, array{label: string, path: string|null}>
 */
function afoideli_tc_crumbs( $record, $lang, $prefix ) {
	$from = afoideli_tc_from( $record );
	if ( '' !== $from ) {
		return afoideli_family_trail( $lang, $prefix, array( afoideli_family_category_step( $from, $lang, $prefix ) ), $record['name'] );
	}
	$category = (string) $record['category'];
	$sub      = is_string( $record['sub'] ?? null ) && '' !== $record['sub'] ? $category . '/' . $record['sub'] : '';
	$step     = afoideli_family_category_step( $sub, $lang, $prefix );
	// A floor's family is its maker, whose listing stands under the category (D-227).
	if ( in_array( $category, AFOIDELI_TC_BY_MAKER, true ) ) {
		$step = array(
			'label' => afoideli_family_brand( $record['brand'], $prefix )['name'],
			'path'  => $prefix . '/categories/' . $category . '/' . $record['brand'],
		);
	}
	return afoideli_family_trail(
		$lang,
		$prefix,
		array( afoideli_family_category_step( $category, $lang, $prefix ), $step ),
		$record['name']
	);
}

/**
 * The room gallery: the hero, the card, the first two portraits, the wide photograph, then the gallery, leaving out a
 * picture with no file and one whose file an earlier one showed.
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @return array<int, array> Each: url, width, height, alt, position, caption, credit, pdf, shown.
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
	if ( 'tiles' !== ( $record['category'] ?? null ) ) {
		// A colour's own still life or room is a photograph of the collection (D-216).
		foreach ( is_array( $record['colours'] ?? null ) ? $record['colours'] : array() as $colour ) {
			$pictures[] = $colour['still'] ?? null;
			$pictures[] = $colour['setting'] ?? null;
		}
	}
	$seen    = array();
	$gallery = array();
	foreach ( $pictures as $picture ) {
		if ( ! is_array( $picture ) || ! is_string( $picture['src'] ?? null ) || '' === $picture['src'] || isset( $seen[ $picture['src'] ] ) ) {
			continue;
		}
		$seen[ $picture['src'] ] = true;
		$gallery[]               = array(
			'url'      => afoideli_family_media( $picture['src'] ),
			'width'    => (int) ( $picture['width'] ?? 0 ),
			'height'   => (int) ( $picture['height'] ?? 0 ),
			'alt'      => afoideli_family_text( $picture['alt'] ?? '', $lang ),
			'position' => is_string( $picture['position'] ?? null ) && preg_match( '/^[0-9.]+% [0-9.]+%$/', $picture['position'] ) ? $picture['position'] : '',
			'caption'  => afoideli_family_text( $picture['caption'] ?? '', $lang ),
			'credit'   => is_string( $picture['credit'] ?? null ) ? $picture['credit'] : '',
			'pdf'      => (int) ( $picture['pdfPage'] ?? 0 ),
			'src'      => $picture['src'],
			'shown'    => array_values( array_filter( is_array( $picture['shown'] ?? null ) ? $picture['shown'] : array(), 'is_array' ) ),
		);
	}
	return $gallery;
}

/**
 * The facts list: the key facts (but the sizes row where the size tables say it), the thickness, and the uses.
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @param bool   $tables Whether the size tables show.
 * @return array<int, array{label: string, value: string}>
 */
function afoideli_tc_facts( $record, $lang, $tables ) {
	$labels = afoideli_tc_labels( $lang );
	$rows   = array();
	foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $fact ) {
		if ( ! is_array( $fact ) ) {
			continue;
		}
		$label = afoideli_family_text( $fact['label'] ?? '', $lang );
		$value = afoideli_family_text( $fact['value'] ?? '', $lang );
		$names = array( afoideli_family_text( $fact['label'] ?? '', 'el' ), afoideli_family_text( $fact['label'] ?? '', 'en' ) );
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
			'value' => afoideli_family_series(
				array_map(
					static function ( $value ) use ( $lang ) {
						return afoideli_family_mm( $value, $lang );
					},
					$thickness
				),
				$labels['and']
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

	return $rows;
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
	$labels  = afoideli_tc_words( afoideli_tc_labels( $lang ), $record, $lang );
	$record  = afoideli_tc_adapt( $record, $lang );
	$by_mix  = in_array( $record['category'] ?? null, AFOIDELI_TC_BY_MIX, true );
	$tiles   = 'tiles' === ( $record['category'] ?? null );
	$colours = array_values(
		array_filter(
			is_array( $record['colours'] ?? null ) ? $record['colours'] : array(),
			static function ( $colour ) {
				return is_array( $colour ) && is_string( $colour['id'] ?? null ) && '' !== $colour['id'];
			}
		)
	);
	// Finishes that are names alone, no sample from the maker, are listed as words and are not a palette (D-216). A mix of a
	// natural material is chosen by its name and code, its picture on file or not (D-224); so is a sunbreak's finish (D-228).
	if ( array() === $colours || ( ! $tiles && ! $by_mix && ! afoideli_tc_is_modelled( $record ) && array() === array_filter( array_column( $colours, 'swatch' ) ) ) ) {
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
			'name'     => afoideli_tc_colour_name( $colour, $lang ),
			'note'     => afoideli_family_text( $colour['note'] ?? '', $lang ),
			'desc'     => afoideli_family_text( $colour['desc'] ?? '', $lang ),
			// The maker's code and Afoi Deli's few words on it, where the record holds them.
			'about'    => implode( ' · ', array_filter( array( afoideli_family_text( $colour['note'] ?? '', $lang ), afoideli_family_text( $colour['desc'] ?? '', $lang ) ), 'strlen' ) ),
			'swatch'   => afoideli_family_media( $colour['swatch'] ?? null ),
			'status'   => in_array( $colour['status'] ?? 'documented', array( 'unavailable', 'unknown' ), true ) ? $colour['status'] : 'documented',
			'base'     => $grouped ? (string) $colour['base'] : null,
			'texture'  => $grouped ? (string) $colour['texture'] : null,
			// The column a colour stands in: its base colour's, or its own.
			'tone'     => $grouped ? sanitize_title( $colour['base'] ) : $colour['id'],
			// The colour as one name: «Sabbia Naturale», or the colour's name.
			'full'     => $grouped ? $colour['base'] . ' ' . $colour['texture'] : afoideli_tc_colour_name( $colour, $lang ),
			// The tile picture's alternative text: «Sabbia · Naturale», or the colour's name.
			'alt'      => $grouped ? $colour['base'] . ' · ' . $colour['texture'] : afoideli_tc_colour_name( $colour, $lang ),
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
				$key    = afoideli_family_key( $row['key'] ?? $format );
				$rows[] = array(
					'index'     => (int) $index,
					'format'    => $format,
					'short'     => (string) ( $row['short'] ?? '' ),
					'thickness' => afoideli_family_mm( $row['thickness'] ?? null, $lang ),
					'raw'       => $row['thickness'] ?? null,
					'siz'       => $key,
					'thk'       => afoideli_family_key( str_replace( "\u{00A0}", ' ', afoideli_family_mm( $row['thickness'] ?? null, 'en' ) ) ),
					'label'     => is_string( $row['label'] ?? null ) ? $row['label'] : '',
					'note'      => afoideli_family_text( $row['note'] ?? '', $lang ),
					'cells'     => $cells,
				);
				// The comparison's filter: each printed size once, by its key.
				if ( '' !== $format && ! isset( $sizes[ $key ] ) ) {
					$sizes[ $key ] = '' !== (string) ( $row['short'] ?? '' ) ? $row['short'] : $format;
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
				'meaning' => afoideli_family_text( $entry['meaning'] ?? '', $lang ),
			);
		}
	}

	$pictures  = afoideli_tc_pictures( $record, $by_id, $surfaces );
	$selection = afoideli_tc_selection( $tables, $by_id, $gallery, $query, $lang );
	$chosen    = $by_id[ null !== $selection ? $selection['colour'] : ( isset( $by_id[ $query['col'] ] ) && 'unavailable' !== $by_id[ $query['col'] ]['status'] ? $query['col'] : afoideli_tc_opening( $by_id, $gallery ) ) ];

	// The tile picture the page opens on (D-038): the chosen article's colour in its surface where the record holds that
	// picture, else the colour's swatch («Εικόνα σε αναμονή» where it has none).
	$picture = array(
		'url'   => $chosen['swatch'],
		'width' => 0,
		'alt'   => $chosen['alt'],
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
		// A plank's sample is one long strip: the picture lays it in courses, whole, and never enlarges a corner of it.
		'strip'     => 'parquet' === ( $record['category'] ?? null ),
		// Whether a colour can be asked for by itself, and placed on a board: where the maker prints no code to choose.
		'by_colour' => ! $tiles && null === $selection,
		'board'     => $tiles || in_array( $record['category'], array( 'natural-materials', 'parquet' ), true ),
	);
}

/**
 * The way to compare a natural material's chosen colour with another (D-224), where the collection has another.
 *
 * @param array      $record The record.
 * @param array|null $range  afoideli_tc_range().
 * @param string     $prefix "" or "/en".
 * @return string A site path that ends in the first colour's key, "&a=" for the page to complete; or "".
 */
function afoideli_tc_compare( $record, $range, $prefix ) {
	if ( null === $range || ! in_array( $record['category'], AFOIDELI_TC_BY_MIX, true ) || count( array_filter( $range['colours'], static fn( $colour ) => 'unavailable' !== $colour['status'] ) ) < 2 ) {
		return '';
	}
	return $prefix . '/categories/' . $record['category'] . ( is_string( $record['sub'] ?? null ) && '' !== $record['sub'] ? '/' . $record['sub'] : '' ) . '?view=compare&of=' . $record['id'] . '&a=';
}

/**
 * A colour's name in a language.
 *
 * @param array  $colour A colour of the record.
 * @param string $lang   "el" or "en".
 * @return string
 */
function afoideli_tc_colour_name( $colour, $lang ) {
	$name = afoideli_family_text( $colour['name'] ?? '', $lang );
	return '' !== $name ? $name : (string) $colour['id'];
}

/**
 * The colour a page without codes opens on: the one its first photograph's caption names, else the first.
 *
 * @param array $colours The colours by id.
 * @param array $gallery The room gallery.
 * @return string
 */
function afoideli_tc_opening( $colours, $gallery ) {
	$caption = (string) ( $gallery[0]['caption'] ?? '' );
	foreach ( $colours as $id => $colour ) {
		if ( '' !== $caption && 'documented' === $colour['status'] && preg_match( '/(?<![\p{L}\p{N}])' . preg_quote( $colour['name'], '/' ) . '(?![\p{L}\p{N}])/u', $caption ) ) {
			return (string) $id;
		}
	}
	return (string) array_key_first( $colours );
}

/**
 * What each picture of the page asks for (D-121): the `sizes` of each slot, what the sheet draws it at for each width of
 * the screen, measured in Chrome from 320 to 1920 px on florim-sensiterre (docs/locks/tile-collection.md, part 4). The
 * gallery's is the head's preload's too.
 *
 * @return array<string, string>
 */
function afoideli_tc_sizes() {
	return array(
		'gallery' => '(max-width: 760px) 100vw, (max-width: 1560px) 51.5vw, 800px',
		'slab'    => '(max-width: 760px) 25vw, (max-width: 1050px) 12vw, 80px',
		'sample'  => '(max-width: 760px) 100vw, (max-width: 1050px) 40.6vw, (max-width: 1560px) 47.9vw, 750px',
		'grain'   => '(max-width: 760px) 44px, 52px',
		'card'    => '(max-width: 760px) calc(50vw - 23px), (max-width: 1050px) 46.4vw, (max-width: 1560px) calc(22.4vw + 1px), 350px',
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
			$url   = is_array( $entry ) ? afoideli_family_media( $entry['src'] ?? null ) : '';
			if ( '' === $url || $url === $colour['swatch'] ) {
				continue;
			}
			$pictures[ (string) $colour_id ][ (string) $surface_id ] = array(
				'url'   => $url,
				'width' => (int) ( $entry['width'] ?? 0 ),
				'alt'   => implode( ' · ', array_filter( array( $colour['alt'], (string) $surface_name ), 'strlen' ) ),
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
	// An address that names a colour alone opens on that colour's first article.
	if ( '' !== $query['col'] && '' === $query['cod'] && '' === $query['sur'] && isset( $colours[ $query['col'] ] ) && $first['colour'] !== $query['col'] ) {
		foreach ( $tables as $table ) {
			foreach ( $table['bodies'] as $body ) {
				foreach ( $body['rows'] as $row ) {
					if ( null !== ( $row['cells'][ $query['col'] ] ?? null ) ) {
						$first = array(
							'colour'  => (string) $query['col'],
							'surface' => (string) $body['id'],
							'row'     => $row,
						);
						break 3;
					}
				}
			}
		}
	}

	// The address's choice, checked whole against the record. A wrong or half-right address never guesses.
	$asked = null;
	if ( '' !== $query['col'] && '' !== $query['sur'] && '' !== $query['cod'] && isset( $colours[ $query['col'] ] ) ) {
		$asked = afoideli_tc_locate( $tables, $query['cod'], $query['col'], $query['sur'] );
	} elseif ( '' !== $query['cod'] && '' === $query['col'] && '' === $query['sur'] ) {
		// A code by itself, where one cell of the record alone holds it (D-223): the parquet category's links.
		$times = 0;
		foreach ( $tables as $table ) {
			foreach ( $table['bodies'] as $body ) {
				foreach ( $body['rows'] as $row ) {
					$times += count( array_keys( $row['cells'], $query['cod'], true ) );
				}
			}
		}
		$asked = 1 === $times ? afoideli_tc_locate( $tables, $query['cod'] ) : null;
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
	$parts[] = afoideli_family_nbsp( afoideli_tc_row_size( $selection['row'] ) );
	if ( '' !== $selection['row']['thickness'] ) {
		$parts[] = $selection['row']['thickness'];
	}
	$parts[] = $selection['code'];
	return implode( ' · ', array_filter( $parts, 'strlen' ) );
}

/**
 * A size as the choice of sizes prints it: the maker's format without its repetition in inches («60x120 - 24"x48" Grip»
 * is «60x120 Grip»). The table of codes keeps the format whole.
 *
 * @param string $format A printed format.
 * @return string
 */
function afoideli_tc_short_size( $format ) {
	$inch  = '[0-9]+(?:[.,][0-9]+)?(?: [0-9]+/[0-9]+)?["”″]';
	$short = preg_replace( '~\s*[-–/(]+\s*/?\s*' . $inch . '(?:\s*[xX×]\s*' . $inch . '){1,2}\)?~u', '', $format );
	return is_string( $short ) && '' !== trim( $short ) ? trim( $short ) : $format;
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
	$posts    = afoideli_family_product_posts( $record['id'], $lang );
	// One query for all of them (D-103).
	afoideli_records_ready( 'product', array_map( static fn( $post_id ) => get_post_meta( $post_id, '_afd_uid', true ), $posts ) );
	foreach ( $posts as $post_id ) {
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
		$thickness = is_array( $product['formats'][0] ?? null ) ? afoideli_family_mm( $product['formats'][0]['thickness'] ?? null, $lang ) : '';
		$type      = afoideli_family_text( $product['type'] ?? '', $lang );
		$products[] = array(
			'id'      => (string) $product['id'],
			'name'    => (string) $product['name'],
			'brand'   => is_array( $brand ) && isset( $brand['name'] ) ? (string) $brand['name'] : '',
			'path'    => $prefix . '/products/' . $product['slug'],
			'type'    => $type,
			'group'   => afoideli_family_text( $product['type'] ?? '', 'en' ),
			'line'    => implode( ' · ', array_filter( array( $type, $thickness ), 'strlen' ) ),
			'order'   => is_int( $product['order'] ?? null ) ? $product['order'] : null,
			'contain' => 'context' !== ( $product['imageMode'] ?? 'isolated' ),
			'image'   => array(
				'url'    => afoideli_family_media( $card['src'] ?? null ),
				'width'  => (int) ( $card['width'] ?? 0 ),
				'height' => (int) ( $card['height'] ?? 0 ),
				'alt'    => afoideli_family_text( $card['alt'] ?? '', $lang ),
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
	foreach ( $products as $index => $product ) {
		list( $products[ $index ]['name'], $products[ $index ]['line'] ) = afoideli_tiles_card_terms( $product['name'], $product['line'], $lang );
	}
	return $products;
}

/**
 * The uses the models of a collection serve (a sauna, a hammam, both), as choices over its models: `?use=<id>`. Null
 * where they serve fewer than two. The page keeps its one canonical address (D-223).
 *
 * @param array  $record   The collection's record.
 * @param array  $products afoideli_tc_listed_products().
 * @param string $lang     "el" or "en".
 * @return array{chosen: string, all: array<string, string>}|null
 */
function afoideli_tc_uses( $record, $products, $lang ) {
	$held = array_merge( array(), ...array_column( $products, 'uses' ) );
	if ( count( array_unique( $held ) ) < 2 ) {
		return null;
	}
	$term = afoideli_family_term( $record['category'], $lang );
	$all  = null === $term ? array() : array_column( array_intersect_key( afoideli_family_subs( $term, $record['category'] ), array_flip( $held ) ), 'name', 'id' );
	if ( count( $all ) < 2 ) {
		return null;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- compared with the collection's own uses, never printed as given.
	$asked = isset( $_GET['use'] ) && is_string( $_GET['use'] ) ? sanitize_text_field( wp_unslash( $_GET['use'] ) ) : '';
	return array(
		'chosen' => isset( $all[ $asked ] ) ? $asked : '',
		'all'    => $all,
	);
}

/**
 * The product cards of a collection of another category than tiles, from the listing tables: no record is read (D-103).
 *
 * @param array  $record The collection's record.
 * @param string $lang   "el" or "en".
 * @param string $prefix "" or "/en".
 * @return array<int, array>
 */
function afoideli_tc_listed_products( $record, $lang, $prefix ) {
	$list = function_exists( 'afoideli_listing_list' ) ? afoideli_listing_list( 'catalogue-category', $lang, (string) $record['id'] ) : null;
	if ( null === $list ) {
		return array();
	}
	$products = array();
	foreach ( afoideli_listing_slice( afoideli_family_definition( 'catalogue-category' ), $list, 'product', 0, 96 ) as $card ) {
		$products[] = array(
			'id'      => $card['id'],
			'name'    => $card['name'],
			'brand'   => $card['brand']['name'],
			'path'    => $prefix . '/products/' . $card['slug'],
			'type'    => $card['type'],
			'line'    => $card['type'],
			'contain' => $card['contain'],
			'uses'    => $card['uses'] ?? array(),
			'image'   => array(
				'url'    => afoideli_family_media( $card['picture']['src'] ),
				'width'  => $card['picture']['width'],
				'height' => $card['picture']['height'],
				'alt'    => $card['picture']['alt'],
			),
		);
	}
	return $products;
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * The page's head (afoideli_family_head()). The tap collection's page has the same (inc/tap-collection.php).
 *
 * @param array $model afoideli_tc_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_tc_head( $model, $frame ) {
	$record = $model['record'];
	$lang   = $model['lang'];

	$title = afoideli_family_seo( $record, 'title', $lang );
	if ( '' === $title ) {
		$title = $model['name'] . ' · ' . $model['brand']['name'] . ' · ' . $model['labels']['business'];
	}
	$description = afoideli_family_seo( $record, 'description', $lang );
	if ( '' === $description ) {
		$description = $model['summary'];
	}

	// The picture the page opens on: the first photograph, or the choice a tile's address names (D-221).
	$opening = array_key_exists( 'opening', $model ) ? $model['opening'] : ( $model['gallery'][0] ?? null );
	$opening = null !== $opening && '' !== $opening['url'] ? $opening : null;
	$el      = '/collections/' . $record['slug'];
	return afoideli_family_head(
		$frame,
		array(
			'title'       => $title,
			'description' => $description,
			'path'        => $model['path'],
			'alternates'  => afoideli_family_alternates(
				array(
					'el' => $el,
					'en' => '/en' . $el,
				),
				$model['langs']
			),
			'picture'     => afoideli_family_social_picture( $record, $lang ),
			'preload'       => $opening['url'] ?? null,
			'preload_width' => $opening['width'] ?? 0,
			'preload_sizes' => array_key_exists( 'opening', $model ) ? afoideli_picker_sizes()['stage'] : afoideli_tc_sizes()['gallery'],
			'hidden'      => ! afoideli_family_published( $record ),
			'ld'          => static function ( $description, $canonical, $picture ) use ( $model ) {
				return afoideli_family_collection_ld( $model, $description, $canonical, $picture );
			},
		)
	);
}

// ------------------------------------------------------------------------------------------------- the request band

/**
 * What a request names on a tile collection's page, from its record (inc/enquiry/site.php asks this before the pack):
 * the page itself, a chosen article (?col&sur&cod, checked together as the page checks them), a question about a cell
 * with no code (?col&sur&siz&thk, the keys of afoideli_family_key()) or a file (?doc=<key>). Its words are the email's, in Greek, as the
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
			'col' => '',
			'sur' => '',
			'cod' => '',
		)
	);
	$name   = static function ( $parts ) {
		return implode( ' · ', array_filter( array_map( 'afoideli_family_plain', $parts ), 'strlen' ) );
	};
	$canon  = static function ( $pairs ) use ( $greek ) {
		return $greek . '?' . http_build_query( $pairs, '', '&', PHP_QUERY_RFC3986 );
	};

	// A colour by itself, where the page asks for it by itself (D-216): «Euval Matheria · 83.10 KOREN».
	if ( array( 'col' ) === $keys && null !== $range && isset( $range['colours'][ $asked['col'] ] ) && 'tiles' !== $record['category'] && 'unavailable' !== $range['colours'][ $asked['col'] ]['status'] ) {
		$colour = array_values( array_filter( $record['colours'], static fn( $entry ) => $asked['col'] === ( $entry['id'] ?? null ) ) )[0];
		return array(
			'key'   => $canon( array( 'col' => $asked['col'] ) ),
			'label' => $name( array( $title, trim( afoideli_family_text( $colour['note'] ?? '', 'el' ) . ' ' . $range['colours'][ $asked['col'] ]['name'] ) ) ),
		);
	}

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
			if ( ! is_array( $file ) || '' === $asked['doc'] || afoideli_family_file_key( $file ) !== $asked['doc'] ) {
				continue;
			}
			$type = is_string( $file['type'] ?? null ) && '' !== $file['type'] ? ' (' . $file['type'] . ')' : '';
			return array(
				'key'   => $canon( array( 'doc' => $asked['doc'] ) ),
				'label' => $name( array( $title, afoideli_family_text( $file['label'] ?? '', 'el' ) . $type ) ),
			);
		}
		if ( ! afoideli_tc_is_picked( $record ) ) {
			return false;
		}
	}

	// A collection with the picker answers for it too (D-221): any article by its code alone, and paperwork by its name.
	ksort( $asked, SORT_STRING );
	$found = afoideli_tc_is_picked( $record ) ? afoideli_picker_resolve( $record, $asked, $range, $english ) : null;
	return null === $found ? false : array(
		'key'   => $canon( $found['query'] ),
		'label' => $name( array_merge( array( $title ), $found['parts'] ) ),
	);
}
