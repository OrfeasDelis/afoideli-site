<?php
/**
 * The kitchen collection page family (docs/design/pages/KITCHEN_COLLECTION.md, D-196): every collection whose record
 * has `category: kitchens`, drawn from its record and its listing tables at /collections/<slug>/ and
 * /en/collections/<slug>/. The maker's compositions grouped by layout, each with its photograph, its doors, its worktop
 * and the rest of its legend; the doors the maker shows close up, each leading back to the compositions that use it; the
 * collection's door and cabinet finishes; example cabinet dimensions; the maker's documents; the request band.
 *
 * It is built on the shared base (inc/family.php, D-115). The compositions are read from the listing tables the import
 * prepares (the plugin's inc/listing/families/kitchen-collection.php): the page reads its own record and no product's
 * (D-103). One batch of compositions per page; a longer collection continues at /collections/<slug>/page/<n>, linked
 * plainly. `main` is views/kitchen-collection.php; the request band is views/enquiry-band.php.
 *
 * Nothing here writes to the database. A template names no record: what differs between two pages comes from the
 * records.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it, and its lock's id. */
const AFOIDELI_KC_FAMILY = 'kitchen-collection';

/** The category whose collections this family draws. */
const AFOIDELI_KC_CATEGORY = 'kitchens';

/** The layouts in the order the page offers them (the mapping's). */
const AFOIDELI_KC_LAYOUTS = array( 'island', 'linear', 'corner', 'u' );

/**
 * What each picture of the page asks for (D-121), from the proposal's grid: the opener's photograph 100vw on a phone,
 * about 58% of the frame from 761 px; a composition half the frame from 761 px; a door close-up half the frame on a
 * phone, a quarter from 761 px.
 *
 * @return array<string, string>
 */
function afoideli_kc_sizes() {
	return array(
		'gallery' => '(max-width: 760px) 100vw, (max-width: 1050px) 55vw, 840px',
		'room'    => '(max-width: 760px) 100vw, (max-width: 1920px) 46vw, 900px',
		'single'  => '(max-width: 760px) 100vw, (max-width: 1920px) 58vw, 1100px',
		'door'    => '(max-width: 760px) 46vw, (max-width: 1920px) 22vw, 430px',
	);
}

/**
 * The family's interface words, from the proposal's wording table. Content never comes from here: `%s` is the maker's
 * name or a count.
 *
 * @param string $lang "el" or "en".
 * @return array<string, mixed>
 */
function afoideli_kc_labels( $lang ) {
	$el = array(
		'gallery'     => 'Φωτογραφίες της συλλογής',
		'enlarge'     => 'Μεγέθυνση εικόνας',
		'prev'        => 'Προηγούμενη φωτογραφία',
		'next'        => 'Επόμενη φωτογραφία',
		'close'       => 'Κλείσιμο',
		'pending'     => 'Εικόνα σε αναμονή',
		'explore'     => 'Δείτε τις συνθέσεις',
		'one'         => 'σύνθεση',
		'many'        => 'συνθέσεις',
		'layout_one'  => 'διάταξη',
		'layout_many' => 'διατάξεις',
		'range'       => 'Συνθέσεις',
		'by'          => 'Συνθέσεις ανά διάταξη ή πόρτα',
		'layouts'     => array(
			'island' => 'Με νησίδα',
			'linear' => 'Γραμμική',
			'corner' => 'Γωνιακή',
			'u'      => 'Σε σχήμα Π',
		),
		'all'         => 'Όλες',
		'doors'       => 'Πόρτες',
		'top'         => 'Πάγκος',
		'specific'    => 'Υλικά και προφίλ',
		'appointment' => 'Ζητήστε ραντεβού',
		'showroom'    => 'Ραντεβού στην έκθεση',
		'save'        => 'Προσθήκη στη λίστα επιλογών',
		'save_short'  => '+ Αποθήκευση',
		'materials'   => 'Πόρτες και υλικά',
		'see'         => 'Δείτε τις συνθέσεις (%d)',
		'finishes'    => 'Φινιρίσματα πόρτας και σκελετού',
		'dimensions'  => 'Ενδεικτικές διαστάσεις μονάδων',
		'all_mm'      => 'Όλες οι διαστάσεις σε mm',
		'unit'        => 'Μονάδα',
		'height'      => 'Ύψος',
		'depth'       => 'Βάθος',
		'widths'      => 'Πλάτη',
		'base'        => 'Βάση',
		'documents'   => 'Έντυπα της %s',
		'request_pdf' => 'Ζητήστε το PDF',
		'request'     => 'Αίτημα',
		'more'        => 'Περισσότερες συνθέσεις',
		'previous'    => 'Προηγούμενες συνθέσεις',
		'page'        => 'σελίδα %d',
		'business'    => 'Αφοί Δελή',
	);
	$en = array(
		'gallery'     => 'Collection photographs',
		'enlarge'     => 'Enlarge photograph',
		'prev'        => 'Previous photograph',
		'next'        => 'Next photograph',
		'close'       => 'Close',
		'pending'     => 'Image pending',
		'explore'     => 'Explore compositions',
		'one'         => 'composition',
		'many'        => 'compositions',
		'layout_one'  => 'layout',
		'layout_many' => 'layouts',
		'range'       => 'Compositions',
		'by'          => 'Compositions by layout or door',
		'layouts'     => array(
			'island' => 'Island',
			'linear' => 'Linear',
			'corner' => 'Corner',
			'u'      => 'U-shaped',
		),
		'all'         => 'All',
		'doors'       => 'Doors',
		'top'         => 'Worktop',
		'specific'    => 'Materials and profiles',
		'appointment' => 'Request an appointment',
		'showroom'    => 'Showroom appointment',
		'save'        => 'Add to shortlist',
		'save_short'  => '+ Save',
		'materials'   => 'Doors and materials',
		'see'         => 'See compositions (%d)',
		'finishes'    => 'Door and cabinet finishes',
		'dimensions'  => 'Example cabinet dimensions',
		'all_mm'      => 'All measurements in mm',
		'unit'        => 'Cabinet',
		'height'      => 'Height',
		'depth'       => 'Depth',
		'widths'      => 'Widths',
		'base'        => 'Base',
		'documents'   => '%s documents',
		'request_pdf' => 'Request the PDF',
		'request'     => 'Request',
		'more'        => 'More compositions',
		'previous'    => 'Earlier compositions',
		'page'        => 'page %d',
		'business'    => 'Afoi Deli',
	);
	$labels            = 'en' === $lang ? $en : $el;
	$labels['pending'] = afoideli_word( $lang, 'ds.imagePending', $labels['pending'] );
	return $labels;
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * Whether a collection record is drawn by this family (D-196): its `category` is `kitchens`.
 *
 * @param mixed $record A collection record.
 * @return bool
 */
function afoideli_kc_is_family( $record ) {
	return is_array( $record ) && AFOIDELI_KC_CATEGORY === ( $record['category'] ?? null );
}

/**
 * The page a request asks for, or null: /collections/<slug>, or /collections/<slug>/page/<n> (n from 2) for a later batch
 * of its compositions; the slug names a kitchen collection published in the request's language. A collection whose
 * tables hold no composition (none, or tables not built) is drawn with none.
 *
 * @param array $request afoideli_current_request().
 * @return array|null { record, uid, list, other, langs, number }.
 */
function afoideli_kc_route( $request ) {
	static $hits = array();
	if ( ! function_exists( 'afoideli_record' ) || ! post_type_exists( 'afd_collection' ) ) {
		return null;
	}
	if ( ! is_array( $request ) || ! isset( $request['key'], $request['lang'] ) || ! preg_match( '#^/collections/([a-z0-9]+(?:-[a-z0-9]+)*)(?:/page/([1-9][0-9]{0,4}))?$#', (string) $request['key'], $match ) ) {
		return null;
	}
	$slug   = $match[1];
	$paged  = isset( $match[2] ) && '' !== $match[2];
	$number = $paged ? (int) $match[2] : 1;
	if ( $paged && 1 === $number ) {
		return null;
	}
	$lang = (string) $request['lang'];
	$key  = $lang . ':' . $slug . ':' . $number;
	if ( array_key_exists( $key, $hits ) ) {
		return $hits[ $key ];
	}
	$hits[ $key ] = null;
	$found        = afoideli_family_find( 'collection', $slug, 'afoideli_kc_is_family' );
	if ( null === $found || ! in_array( $lang, $found['langs'], true ) ) {
		return null;
	}
	$list  = function_exists( 'afoideli_listing_list' ) ? afoideli_listing_list( AFOIDELI_KC_FAMILY, $lang, $found['uid'] ) : null;
	$total = null !== $list ? (int) ( $list['totals']['product'] ?? 0 ) : 0;
	if ( $number > 1 && ( $number - 1 ) * afoideli_family_batch( AFOIDELI_KC_FAMILY ) >= $total ) {
		return null;
	}
	$other = 'el' === $lang ? 'en' : 'el';
	$there = in_array( $other, $found['langs'], true ) && function_exists( 'afoideli_listing_list' ) ? afoideli_listing_list( AFOIDELI_KC_FAMILY, $other, $found['uid'] ) : null;
	$langs = $found['langs'];
	if ( $number > 1 ) {
		$langs = ( null !== $there && ( $number - 1 ) * afoideli_family_batch( AFOIDELI_KC_FAMILY ) < (int) ( $there['totals']['product'] ?? 0 ) ) ? $found['langs'] : array( $lang );
	}
	$hits[ $key ] = array(
		'record' => $found['record'],
		'uid'    => $found['uid'],
		'list'   => $list,
		'other'  => $there,
		'langs'  => $langs,
		'number' => $number,
	);
	return $hits[ $key ];
}

afoideli_family_register(
	AFOIDELI_KC_FAMILY,
	array(
		'route'   => 'afoideli_kc_route',
		'page'    => 'afoideli_kc_page',
		// A later batch past the end, or the first batch under a second address, is Not found.
		'missing' => static function ( $request ) {
			return preg_match( '#^/collections/([a-z0-9]+(?:-[a-z0-9]+)*)/page/[0-9]+$#', (string) ( $request['key'] ?? '' ), $match ) && null !== afoideli_family_find( 'collection', $match[1], 'afoideli_kc_is_family' );
		},
	)
);

// ------------------------------------------------------------------------------------------------- the page

/**
 * The page record of a kitchen collection, of the shape of a page of the pack. Null when the language's frame cannot be
 * read: the router then goes on as before.
 *
 * @param array $hit     afoideli_kc_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_kc_page( $hit, $request ) {
	return afoideli_family_page(
		AFOIDELI_KC_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit ) {
			$model = afoideli_kc_model( $hit, $lang );
			return array(
				'main'    => afoideli_family_view( 'kitchen-collection', array( 'afoideli_kc' => $model ) ),
				'head'    => afoideli_kc_head( $model, $frame ),
				'islands' => (object) $model['islands'],
				'query'   => '',
			);
		}
	);
}

/**
 * Everything the template prints, worked out from the record and the page's slice of compositions: no HTML here.
 *
 * @param array  $hit  afoideli_kc_route().
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_kc_model( $hit, $lang ) {
	$record = $hit['record'];
	$labels = afoideli_kc_labels( $lang );
	$prefix = 'en' === $lang ? '/en' : '';
	$brand  = afoideli_kc_brand( $record, $prefix );
	$types  = array_values( array_intersect( (array) ( $record['enquiry']['types'] ?? array() ), array( 'samples', 'info', 'project', 'showroom' ) ) );
	$batch  = afoideli_family_batch( AFOIDELI_KC_FAMILY );
	$list   = $hit['list'];
	$total  = null !== $list ? (int) ( $list['totals']['product'] ?? 0 ) : 0;
	$offset = ( $hit['number'] - 1 ) * $batch;
	$base   = $prefix . '/collections/' . $record['slug'];

	$model = array(
		'lang'     => $lang,
		'langs'    => $hit['langs'],
		'labels'   => $labels,
		'record'   => $record,
		'id'       => (string) $record['id'],
		'name'     => (string) $record['name'],
		'base'     => $base,
		'path'     => afoideli_family_sequence_path( $base, 'collection', $hit['number'] ),
		'number'   => $hit['number'],
		'batch'    => $batch,
		'total'    => $total,
		'offset'   => $offset,
		'brand'    => $brand,
		'summary'  => afoideli_family_text( $record['summary'] ?? '', $lang ),
		'intro'    => afoideli_family_text( $record['intro'] ?? '', $lang ),
		'crumbs'   => afoideli_tc_crumbs( $record, $lang, $prefix ),
		'request'  => array() !== $types ? $types[0] : 'info',
		'showroom' => in_array( 'showroom', $types, true ),
		'gallery'  => afoideli_kc_gallery( $record, $lang ),
	);

	$cards = array();
	if ( null !== $list && $total > $offset && function_exists( 'afoideli_listing_slice' ) ) {
		$cards = afoideli_listing_slice( afoideli_family_definition( AFOIDELI_KC_FAMILY ), $list, 'product', $offset, $batch );
	}
	$model['rooms'] = afoideli_kc_rooms( $cards, $lang, $prefix, $labels );
	// The filter works on the compositions the HTML holds: offered only when it holds them all, and two layouts or more.
	$model['whole']   = $total > 0 && $total <= $batch;
	$model['layouts'] = afoideli_kc_layouts( $model['rooms'] );
	$model['lead']    = afoideli_kc_lead( $model, $labels );
	$model['doors']   = afoideli_kc_doors( $record, $model['rooms'], $model['whole'], $lang );
	$model['filter']  = $model['whole'] && ( count( $model['layouts'] ) >= 2 || array() !== array_filter( array_column( $model['doors'], 'count' ) ) );
	$model['first']   = $model['filter'] && array() !== $model['layouts'] ? $model['layouts'][0]['key'] : 'all';
	$model['finishes'] = afoideli_kc_finishes( $record, $lang );
	$model['modules']  = afoideli_kc_modules( $record, $lang );
	$model['files']    = afoideli_kc_files( $record, $lang );
	$model['pages']    = array(
		'previous' => $hit['number'] > 1 ? afoideli_family_sequence_path( $base, 'collection', $hit['number'] - 1 ) : null,
		'next'     => $offset + $batch < $total ? afoideli_family_sequence_path( $base, 'collection', $hit['number'] + 1 ) : null,
	);

	// Each composition has its save; the indexes follow the printed order.
	$saves = array();
	foreach ( $model['rooms'] as $index => $room ) {
		$model['rooms'][ $index ]['save'] = count( $saves );
		$saves[]                          = array(
			'item' => array(
				'id'    => $room['id'],
				'kind'  => 'model',
				'name'  => $room['name'] . ( '' !== $room['layout_word'] ? ' · ' . $room['layout_word'] : '' ),
				'brand' => $brand['name'] . ' · ' . $model['name'],
				'href'  => $room['path'],
				'image' => '' !== $room['picture']['url'] ? $room['picture']['url'] : null,
			),
		);
	}
	$model['related'] = afoideli_browse_collections( $record, $lang, $model['brand'] );
	$model['band']    = afoideli_family_band(
		array(
			'lang'    => $lang,
			'name'    => $model['name'],
			'path'    => $base,
			'request' => $model['request'],
		)
	);
	$model['islands'] = array(
		'SaveToggle'      => $saves,
		'LiveEnquiryForm' => array( $model['band']['props'] ),
	);
	return $model;
}

/**
 * The collection's maker as the page names and links it, from the brand term the import attached to the collection's
 * Greek post: the page then reads no record but its own (the natural material collection's road, D-187). Where the term
 * cannot be read, the base's reader.
 *
 * @param array  $record The collection's record.
 * @param string $prefix "" or "/en".
 * @return array{name: string, path: string}
 */
function afoideli_kc_brand( $record, $prefix ) {
	$id    = (string) $record['brand'];
	$posts = afoideli_family_posts( 'afd_collection', '_afd_uid', (string) $record['id'], 'el' );
	if ( array() !== $posts ) {
		$terms = wp_get_object_terms( (int) $posts[0], 'afd_brand' );
		foreach ( is_array( $terms ) ? $terms : array() as $term ) {
			if ( $term instanceof WP_Term && get_term_meta( $term->term_id, '_afd_uid', true ) === $id && '' !== $term->name && '' !== $term->slug ) {
				return array(
					'name' => $term->name,
					'path' => $prefix . '/brands/' . $term->slug,
				);
			}
		}
	}
	return afoideli_family_brand( $id, $prefix );
}

/**
 * A picture of the record as the page prints it, with its position and caption; null when it has no file.
 *
 * @param mixed  $picture An ImageRef.
 * @param string $lang    "el" or "en".
 * @return array|null url, width, height, alt, position, caption.
 */
function afoideli_kc_picture( $picture, $lang ) {
	$base = afoideli_family_picture( $picture, $lang );
	if ( null === $base ) {
		return null;
	}
	$base['position'] = is_string( $picture['position'] ?? null ) && preg_match( '/^[0-9.]+% [0-9.]+%$/', $picture['position'] ) ? $picture['position'] : '';
	$base['caption']  = afoideli_family_text( $picture['caption'] ?? '', $lang );
	return $base;
}

/**
 * The opener's photographs: the hero, the card, the portraits, the wide photograph, the gallery, then the editorial
 * block's picture; each file once.
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @return array<int, array>
 */
function afoideli_kc_gallery( $record, $lang ) {
	$media    = is_array( $record['media'] ?? null ) ? $record['media'] : array();
	$pictures = array( $media['hero'] ?? null, $media['card'] ?? null );
	foreach ( is_array( $media['portraits'] ?? null ) ? $media['portraits'] : array() as $picture ) {
		$pictures[] = $picture;
	}
	$pictures[] = $media['wide'] ?? null;
	foreach ( is_array( $media['gallery'] ?? null ) ? $media['gallery'] : array() as $picture ) {
		$pictures[] = $picture;
	}
	$pictures[] = $record['editorial']['image'] ?? null;
	$seen       = array();
	$gallery    = array();
	foreach ( $pictures as $picture ) {
		$one = afoideli_kc_picture( $picture, $lang );
		if ( null === $one || isset( $seen[ $picture['src'] ] ) ) {
			continue;
		}
		$seen[ $picture['src'] ] = true;
		$gallery[]               = $one;
	}
	return $gallery;
}

/**
 * The page's compositions as the view prints them, from the listing's cards.
 *
 * @param array  $cards  Cards of afoideli_listing_slice().
 * @param string $lang   "el" or "en".
 * @param string $prefix "" or "/en".
 * @param array  $labels afoideli_kc_labels().
 * @return array<int, array>
 */
function afoideli_kc_rooms( $cards, $lang, $prefix, $labels ) {
	$rooms = array();
	foreach ( $cards as $card ) {
		if ( ! is_array( $card ) || ! is_string( $card['slug'] ?? null ) ) {
			continue;
		}
		$layout  = in_array( $card['layout'] ?? '', AFOIDELI_KC_LAYOUTS, true ) ? (string) $card['layout'] : '';
		$picture = is_array( $card['picture'] ?? null ) ? $card['picture'] : array();
		$rows    = array();
		foreach ( is_array( $card['rows'] ?? null ) ? $card['rows'] : array() as $row ) {
			if ( is_array( $row ) && isset( $row[1] ) && '' !== (string) $row[1] ) {
				$rows[] = array( (string) ( $row[0] ?? '' ), (string) $row[1] );
			}
		}
		$rooms[] = array(
			'id'          => (string) $card['id'],
			'name'        => (string) ( $card['name'] ?? '' ),
			'path'        => $prefix . '/products/' . $card['slug'],
			'layout'      => $layout,
			'layout_word' => '' !== $layout ? $labels['layouts'][ $layout ] : (string) ( $card['type'] ?? '' ),
			'picture'     => array(
				'url'      => is_string( $picture['src'] ?? null ) && '' !== $picture['src'] ? afoideli_family_media( $picture['src'] ) : '',
				'width'    => (int) ( $picture['width'] ?? 0 ),
				'height'   => (int) ( $picture['height'] ?? 0 ),
				'alt'      => (string) ( $picture['alt'] ?? '' ),
				'position' => (string) ( $picture['position'] ?? '' ),
			),
			'doors'       => (string) ( $card['doors'] ?? '' ),
			'top'         => (string) ( $card['top'] ?? '' ),
			'rows'        => $rows,
			'colours'     => array_values( array_filter( (array) ( $card['colours'] ?? array() ), 'is_string' ) ),
		);
	}
	return $rooms;
}

/**
 * The layouts the page's compositions have, in the page's order, each with how many.
 *
 * @param array $rooms afoideli_kc_rooms().
 * @return array<int, array{key: string, count: int}>
 */
function afoideli_kc_layouts( $rooms ) {
	$counts = array();
	foreach ( $rooms as $room ) {
		if ( '' !== $room['layout'] ) {
			$counts[ $room['layout'] ] = ( $counts[ $room['layout'] ] ?? 0 ) + 1;
		}
	}
	$out = array();
	foreach ( AFOIDELI_KC_LAYOUTS as $layout ) {
		if ( isset( $counts[ $layout ] ) ) {
			$out[] = array(
				'key'   => $layout,
				'count' => $counts[ $layout ],
			);
		}
	}
	return $out;
}

/**
 * The opener's facts line: how many compositions, how many layouts («9 συνθέσεις», «4 διατάξεις»), from the tables.
 *
 * @param array $model  The model so far.
 * @param array $labels afoideli_kc_labels().
 * @return string[]
 */
function afoideli_kc_lead( $model, $labels ) {
	$lines = array();
	if ( $model['total'] > 0 ) {
		$lines[] = $model['total'] . ' ' . ( 1 === $model['total'] ? $labels['one'] : $labels['many'] );
	}
	$count = count( $model['layouts'] );
	if ( $model['whole'] && $count > 0 ) {
		$lines[] = $count . ' ' . ( 1 === $count ? $labels['layout_one'] : $labels['layout_many'] );
	}
	return $lines;
}

/**
 * The doors the maker shows close up (`doorDetails`, D-197), each with the compositions of the page whose `doors` name
 * one of its colours. The count and the filter only when the page holds every composition.
 *
 * @param array  $record The record.
 * @param array  $rooms  afoideli_kc_rooms().
 * @param bool   $whole  Whether the page holds every composition.
 * @param string $lang   "el" or "en".
 * @return array<int, array>
 */
function afoideli_kc_doors( $record, $rooms, $whole, $lang ) {
	$doors = array();
	foreach ( is_array( $record['doorDetails'] ?? null ) ? $record['doorDetails'] : array() as $door ) {
		if ( ! is_array( $door ) || ! is_string( $door['id'] ?? null ) || '' === $door['id'] ) {
			continue;
		}
		$colours = array_values( array_filter( (array) ( $door['colours'] ?? array() ), 'is_string' ) );
		$count   = 0;
		foreach ( $rooms as $room ) {
			if ( array() !== array_intersect( $room['colours'], $colours ) ) {
				++$count;
			}
		}
		$doors[] = array(
			'id'      => $door['id'],
			'name'    => afoideli_family_text( $door['name'] ?? '', $lang ),
			'text'    => afoideli_family_text( $door['text'] ?? '', $lang ),
			'image'   => afoideli_kc_picture( $door['image'] ?? null, $lang ),
			'colours' => $colours,
			'count'   => $whole ? $count : 0,
		);
	}
	return $doors;
}

/**
 * The collection's documented colours grouped as the record groups them (its door types and the structure), in the
 * record's order: each name and, where the record gives one, its code.
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @return array<int, array{group: string, items: array<int, array{name: string, code: string}>}>
 */
function afoideli_kc_finishes( $record, $lang ) {
	$groups = array();
	foreach ( is_array( $record['colours'] ?? null ) ? $record['colours'] : array() as $colour ) {
		if ( ! is_array( $colour ) || 'documented' !== ( $colour['status'] ?? 'documented' ) ) {
			continue;
		}
		$name = afoideli_family_plain( afoideli_family_text( $colour['name'] ?? '', $lang ) );
		if ( '' === $name ) {
			continue;
		}
		$group = afoideli_family_plain( afoideli_family_text( $colour['group'] ?? '', $lang ) );
		if ( ! isset( $groups[ $group ] ) ) {
			$groups[ $group ] = array(
				'group' => $group,
				'items' => array(),
			);
		}
		$groups[ $group ]['items'][] = array(
			'name' => $name,
			'code' => afoideli_family_plain( afoideli_family_text( $colour['note'] ?? '', $lang ) ),
		);
	}
	return array_values( $groups );
}

/**
 * The example cabinets (`moduleExamples`, D-197), or null: each row's name, height, depth, widths and base heights as
 * the record gives them, in millimetres; «—» where the drawing gives no base.
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @return array|null { note, source, rows: [ { name, height, depth, widths, base } ] }
 */
function afoideli_kc_modules( $record, $lang ) {
	$table = is_array( $record['moduleExamples'] ?? null ) ? $record['moduleExamples'] : null;
	if ( null === $table ) {
		return null;
	}
	$number = static function ( $value ) use ( $lang ) {
		return afoideli_family_number( $value, $lang );
	};
	$rows = array();
	foreach ( is_array( $table['rows'] ?? null ) ? $table['rows'] : array() as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$name = afoideli_family_text( $row['name'] ?? '', $lang );
		if ( '' === $name ) {
			continue;
		}
		$rows[] = array(
			'name'   => $name,
			'height' => isset( $row['heightMm'] ) ? $number( $row['heightMm'] ) : '—',
			'depth'  => isset( $row['depthMm'] ) ? $number( $row['depthMm'] ) : '—',
			'widths' => implode( ' / ', array_map( $number, (array) ( $row['widthsMm'] ?? array() ) ) ),
			'base'   => array() !== (array) ( $row['baseHeightsMm'] ?? array() ) ? implode( ' / ', array_map( $number, (array) $row['baseHeightsMm'] ) ) : '—',
		);
	}
	return array() === $rows ? null : array(
		'note'   => afoideli_family_text( $table['note'] ?? '', $lang ),
		'source' => afoideli_family_text( $table['source'] ?? '', $lang ),
		'rows'   => $rows,
	);
}

/**
 * The record's files as the page offers them: label, type, languages, key (`?doc=`) and, where one is published, its
 * address; else it is requested.
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @return array<int, array{label: string, type: string, languages: string, key: string, url: string}>
 */
function afoideli_kc_files( $record, $lang ) {
	$files = array();
	foreach ( is_array( $record['downloads'] ?? null ) ? $record['downloads'] : array() as $file ) {
		if ( ! is_array( $file ) ) {
			continue;
		}
		$files[] = array(
			'label'     => afoideli_family_text( $file['label'] ?? '', $lang ),
			'type'      => is_string( $file['type'] ?? null ) ? $file['type'] : '',
			'languages' => implode( ', ', array_map( 'strtoupper', array_filter( (array) ( $file['languages'] ?? array() ), 'is_string' ) ) ),
			'key'       => afoideli_family_file_key( $file ),
			'url'       => is_string( $file['file'] ?? null ) && '' !== $file['file'] && 'request' !== ( $file['status'] ?? '' ) ? afoideli_family_media( $file['file'] ) : '',
		);
	}
	return $files;
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * The head tags: the title and description of the record (its `seo`, else «{name} · {maker} · Αφοί Δελή» and the
 * summary), the page's own address and its other language's, the social picture, the first photograph preloaded, and the
 * structured data: the CollectionPage, its trail, and the list of the page's compositions.
 *
 * @param array $model afoideli_kc_model().
 * @param array $frame The language's frame.
 * @return array
 */
function afoideli_kc_head( $model, $frame ) {
	$record = $model['record'];
	$lang   = $model['lang'];
	$title  = afoideli_family_seo( $record, 'title', $lang );
	if ( '' === $title ) {
		$title = $model['name'] . ' · ' . $model['brand']['name'] . ' · ' . $model['labels']['business'];
	}
	if ( $model['number'] > 1 ) {
		$title .= ' · ' . sprintf( $model['labels']['page'], $model['number'] );
	}
	$description = afoideli_family_seo( $record, 'description', $lang );
	if ( '' === $description ) {
		$description = $model['summary'];
	}
	$el = afoideli_family_sequence_path( '/collections/' . $record['slug'], 'collection', $model['number'] );
	return afoideli_family_head(
		$frame,
		array(
			'title'         => $title,
			'description'   => $description,
			'path'          => $model['path'],
			'alternates'    => afoideli_family_alternates(
				array(
					'el' => $el,
					'en' => '/en' . $el,
				),
				$model['langs']
			),
			'picture'       => afoideli_family_social_picture( $record, $lang ),
			'preload'       => array() !== $model['gallery'] ? $model['gallery'][0]['url'] : null,
			'preload_width' => array() !== $model['gallery'] ? $model['gallery'][0]['width'] : 0,
			'preload_sizes' => afoideli_kc_sizes()['gallery'],
			'hidden'        => ! afoideli_family_published( $record ),
			'ld'            => static function ( $description, $canonical, $picture ) use ( $model ) {
				$graph = afoideli_family_collection_ld( $model, $description, $canonical, $picture );
				if ( array() !== $model['rooms'] ) {
					$entries = array();
					foreach ( $model['rooms'] as $room ) {
						$entries[] = array(
							'name' => $model['brand']['name'] . ' ' . $room['name'],
							'path' => $room['path'],
						);
					}
					$graph['@graph'][0]['mainEntity'] = array(
						'@type'           => 'ItemList',
						'numberOfItems'   => $model['total'],
						'itemListElement' => afoideli_family_list_items( $entries, $model['offset'] ),
					);
				}
				return $graph;
			},
		)
	);
}

// ------------------------------------------------------------------------------------------------- the request band

/**
 * What a request names when it comes from this family (inc/enquiry/site.php asks it): the page, and a file of it
 * (?doc=<key>). The words are the email's, in Greek: «Scavolini Poetica», «Scavolini Poetica · Λήψη του καταλόγου
 * (PDF)». A composition is named by its own page (/products/<slug>). Any other query names nothing; nothing is repaired.
 *
 * @param string      $greek   The Greek path, without query.
 * @param string|null $query   The query as it came, without "?"; null for none.
 * @param bool        $english Whether the address was the English one.
 * @return array|false|null { key, label }; false when the path is this family's and the query names nothing; null when
 *                          the path is not this family's.
 */
function afoideli_kc_enquiry_resolve( $greek, $query, $english ) {
	if ( ! is_string( $greek ) || ! preg_match( '#^/collections/([a-z0-9][a-z0-9-]*)$#', $greek, $match ) ) {
		return null;
	}
	$found = afoideli_family_find( 'collection', $match[1], 'afoideli_kc_is_family' );
	if ( null === $found || ! in_array( $english ? 'en' : 'el', $found['langs'], true ) ) {
		return null;
	}
	$record = $found['record'];
	$title  = trim( afoideli_kc_brand( $record, '' )['name'] . ' ' . $record['name'] );
	if ( null === $query ) {
		return array(
			'key'   => $greek,
			'label' => $title,
		);
	}
	$parts = explode( '=', $query, 2 );
	if ( 2 !== count( $parts ) || str_contains( $parts[1], '&' ) || '' === $parts[1] || 'doc' !== urldecode( $parts[0] ) ) {
		return false;
	}
	$value = urldecode( $parts[1] );
	foreach ( (array) ( $record['downloads'] ?? array() ) as $file ) {
		if ( is_array( $file ) && afoideli_family_file_key( $file ) === $value ) {
			$type = is_string( $file['type'] ?? null ) && '' !== $file['type'] ? ' (' . $file['type'] . ')' : '';
			return array(
				'key'   => $greek . '?' . http_build_query( array( 'doc' => $value ), '', '&', PHP_QUERY_RFC3986 ),
				'label' => $title . ' · ' . afoideli_family_text( $file['label'] ?? '', 'el' ) . $type,
			);
		}
	}
	return false;
}
