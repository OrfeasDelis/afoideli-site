<?php
/**
 * The radiator collection page family (docs/design/pages/RADIATOR_COLLECTION.md, D-199): every collection whose record
 * has `category: radiators`, drawn from its record at /collections/<slug>/ and /en/collections/<slug>/. The opener and
 * its photographs; the collection's finishes (TERRE's glazes), one chosen at a time; its heating bodies side by side
 * with their measures and the links to each version's page (D-200); the other products grouped by their printed type;
 * the products' codes and the collection's files; the request band.
 *
 * It is built on the shared base (inc/family.php, D-115), which joins it to the router's filter afoideli_family_route
 * (before the pack) and gives it its sheet and script; afoideli_rc_page() builds a page record of the pack's shape,
 * printed by views/pack-page.php. `main` is views/radiator-collection.php; the request band is views/enquiry-band.php.
 *
 * The products are read once, together (afoideli_rc_products()): the published product posts of the collection, then
 * their records in one query of the records table, bounded by the collection (AFOIDELI_RC_MAX_PRODUCTS). There is no
 * radiator product family yet: each product links to its page as it stands (the pack's).
 *
 * Nothing here writes to the database. A template names no record: what differs between two pages comes from the
 * records.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it, and its lock's id. */
const AFOIDELI_RC_FAMILY = 'radiator-collection';

/** The category whose collections this family draws. */
const AFOIDELI_RC_CATEGORY = 'radiators';

/** The most products the page reads and shows of one collection (its lock, part 4). */
const AFOIDELI_RC_MAX_PRODUCTS = 60;

/**
 * What each picture of the page asks for (D-121): the `sizes` of each slot, as the sheet draws it.
 *
 * @return array<string, string>
 */
function afoideli_rc_sizes() {
	return array(
		'gallery' => '(max-width: 760px) 100vw, (max-width: 1050px) 55vw, 840px',
		'scene'   => '(max-width: 760px) 100vw, (max-width: 1560px) 58vw, 900px',
		'chip'    => '(max-width: 760px) 18vw, 120px',
		'body'    => '(max-width: 760px) 50vw, (max-width: 1560px) 40vw, 620px',
		'extra'   => '(max-width: 760px) 100vw, (max-width: 1560px) 30vw, 460px',
	);
}

/**
 * The family's interface words, from the specification's "Labels" table. Content never comes from here.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_rc_labels( $lang ) {
	$el = array(
		'gallery'     => 'Φωτογραφίες της συλλογής',
		'enlarge'     => 'Μεγέθυνση εικόνας',
		'prev'        => 'Προηγούμενη φωτογραφία',
		'next'        => 'Επόμενη φωτογραφία',
		'close'       => 'Κλείσιμο',
		'pending'     => 'Εικόνα σε αναμονή',
		'finishes'    => 'Φινιρίσματα',
		'sample'      => 'Δείγμα του κατασκευαστή',
		'board'       => 'Στο moodboard',
		'ask'         => 'Ρωτήστε για αυτό το φινίρισμα',
		'models'      => 'Τα σώματα',
		'extras'      => 'Προαιρετικά εξαρτήματα',
		'products'    => 'Προϊόντα',
		'refs'        => 'Κωδικοί και αρχεία',
		'codes'       => 'Κωδικοί της %s',
		'codes_note'  => 'Οι κωδικοί τυπώνονται όπως τους δίνει η %s. Επιβεβαιώστε την τελική αναφορά μαζί μας.',
		'files'       => 'Έντυπα της %s',
		'request'     => 'Ζητήστε το',
		'request_pdf' => 'Ζητήστε το PDF',
		'save'        => 'Προσθήκη στη λίστα επιλογών',
		'save_short'  => 'Αποθήκευση',
		'view'        => 'Σελίδα προϊόντος',
		'business'    => 'Αφοί Δελή',
	);
	$en = array(
		'gallery'     => 'Collection photographs',
		'enlarge'     => 'Enlarge photograph',
		'prev'        => 'Previous photograph',
		'next'        => 'Next photograph',
		'close'       => 'Close',
		'pending'     => 'Image pending',
		'finishes'    => 'Finishes',
		'sample'      => "Maker's sample",
		'board'       => 'Add to board',
		'ask'         => 'Ask about this finish',
		'models'      => 'The radiators',
		'extras'      => 'Optional accessories',
		'products'    => 'Products',
		'refs'        => 'References and files',
		'codes'       => '%s codes',
		'codes_note'  => 'Codes are printed as %s gives them. Confirm the final reference with us.',
		'files'       => '%s documents',
		'request'     => 'Request it',
		'request_pdf' => 'Request the PDF',
		'save'        => 'Add to shortlist',
		'save_short'  => 'Save',
		'view'        => 'Product page',
		'business'    => 'Afoi Deli',
	);
	return 'en' === $lang ? $en : $el;
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * The radiator collection a request asks for, or null.
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ record, langs ].
 */
function afoideli_rc_route( $request ) {
	return afoideli_family_record_route( $request, 'collection', 'afoideli_rc_is_family' );
}

afoideli_family_register(
	AFOIDELI_RC_FAMILY,
	array(
		'route' => 'afoideli_rc_route',
		'page'  => 'afoideli_rc_page',
	)
);

/**
 * Whether a collection record is drawn by this family (D-199): its `category` is `radiators`.
 *
 * @param mixed $record A collection record.
 * @return bool
 */
function afoideli_rc_is_family( $record ) {
	return is_array( $record ) && AFOIDELI_RC_CATEGORY === ( $record['category'] ?? null );
}

// ------------------------------------------------------------------------------------------------- the page

/**
 * The page record of a radiator collection, of the shape of a page of the pack; null when the language's frame cannot be
 * read (the router then goes on as before).
 *
 * @param array $hit     afoideli_rc_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_rc_page( $hit, $request ) {
	return afoideli_family_page(
		AFOIDELI_RC_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit ) {
			$model = afoideli_rc_model( $hit['record'], $lang, $hit['langs'] );
			return array(
				'main'    => afoideli_family_view( 'radiator-collection', array( 'afoideli_rc' => $model ) ),
				'head'    => afoideli_rc_head( $model, $frame ),
				'islands' => (object) $model['islands'],
				'query'   => '',
			);
		}
	);
}

/**
 * Everything the template prints, worked out from the records: no HTML here, only values.
 *
 * @param array  $record The collection's record.
 * @param string $lang   "el" or "en".
 * @param array  $langs  The languages the record is published in.
 * @return array
 */
function afoideli_rc_model( $record, $lang, $langs ) {
	$labels   = afoideli_rc_labels( $lang );
	$prefix   = 'en' === $lang ? '/en' : '';
	$brand    = afoideli_rc_brand( $record, $prefix );
	$category = afoideli_family_category_name( (string) $record['category'], $lang );
	$types    = array_values( array_intersect( (array) ( $record['enquiry']['types'] ?? array() ), array( 'samples', 'info', 'project', 'showroom' ) ) );

	$model = array(
		'lang'     => $lang,
		'langs'    => $langs,
		'labels'   => $labels,
		'record'   => $record,
		'id'       => (string) $record['id'],
		'name'     => (string) $record['name'],
		'path'     => $prefix . '/collections/' . $record['slug'],
		'brand'    => $brand,
		'category' => null !== $category ? array(
			'name' => $category,
			'path' => $prefix . '/categories/' . $record['category'],
		) : null,
		'summary'  => afoideli_family_text( $record['summary'] ?? '', $lang ),
		'crumbs'   => afoideli_tc_crumbs( $record, $lang, $prefix ),
		'request'  => array() !== $types ? $types[0] : 'info',
		'lead'     => afoideli_rc_lead( $record, $lang ),
		'gallery'  => afoideli_rc_gallery( $record, $lang ),
	);

	$model['group']  = afoideli_rc_group( $record, $labels, $lang );
	$model['glazes'] = afoideli_rc_glazes( $record, $lang );
	$model['first']  = afoideli_rc_first( $record, $model['glazes'] );

	$products        = afoideli_rc_products( $record );
	$model['bodies'] = afoideli_rc_bodies( $record, $products, $lang, $prefix );
	$model['extras'] = afoideli_rc_extras( $record, $products, $model['bodies'], $lang, $prefix );
	$model['codes']  = afoideli_rc_codes( $model['bodies'], $model['extras'] );
	$model['glazes'] = afoideli_rc_glaze_owners( $model['glazes'], $products, $model['bodies'], $model['extras'] );
	$model['files']  = array_values(
		array_map(
			static function ( $file ) use ( $lang ) {
				return afoideli_rc_file( $file, $lang );
			},
			array_filter( is_array( $record['downloads'] ?? null ) ? $record['downloads'] : array(), 'is_array' )
		)
	);

	// Every product link has a save toggle; their indexes follow the order the page prints them.
	$saves  = array();
	$parent = $brand['name'] . ' · ' . $model['name'];
	$add    = static function ( &$item ) use ( &$saves, $parent ) {
		$item['save'] = count( $saves );
		$saves[]      = array(
			'item' => array(
				'id'    => $item['id'],
				'kind'  => 'model',
				'name'  => $item['name'],
				'brand' => $parent,
				'href'  => $item['path'],
				'image' => null !== $item['picture'] ? $item['picture']['url'] : null,
			),
		);
	};
	foreach ( $model['bodies'] as $b => $body ) {
		foreach ( $body['products'] as $p => $item ) {
			$add( $model['bodies'][ $b ]['products'][ $p ] );
		}
	}
	foreach ( $model['extras'] as $g => $group ) {
		foreach ( $group['items'] as $i => $item ) {
			$add( $model['extras'][ $g ]['items'][ $i ] );
		}
	}

	$model['band']    = afoideli_family_band( $model );
	$model['islands'] = array(
		'SaveToggle'      => $saves,
		'LiveEnquiryForm' => array( $model['band']['props'] ),
	);
	return $model;
}

/**
 * The collection's maker as the page names and links it: from the brand term the import attached to the collection's
 * Greek post, else the base's reader (as the natural material collection does).
 *
 * @param array  $record The collection's record.
 * @param string $prefix "" or "/en".
 * @return array{name: string, path: string}
 */
function afoideli_rc_brand( $record, $prefix ) {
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
 * The opener's facts line: the record's facts, each once.
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @return string[]
 */
function afoideli_rc_lead( $record, $lang ) {
	$lines = array();
	foreach ( is_array( $record['facts'] ?? null ) ? $record['facts'] : array() as $fact ) {
		$line = trim( afoideli_family_text( $fact, $lang ) );
		if ( '' !== $line ) {
			$lines[] = $line;
		}
	}
	return array_values( array_unique( $lines ) );
}

/**
 * A picture of the record as the page prints it, with its position and caption; null when it has no file.
 *
 * @param mixed  $picture An ImageRef, or a product card of the import.
 * @param string $lang    "el" or "en".
 * @return array|null url, width, height, alt, position, caption, credit.
 */
function afoideli_rc_picture( $picture, $lang ) {
	$base = afoideli_family_picture( $picture, $lang );
	if ( null === $base ) {
		return null;
	}
	$base['position'] = is_string( $picture['position'] ?? null ) && preg_match( '/^[0-9.]+% [0-9.]+%$/', $picture['position'] ) ? $picture['position'] : '';
	$base['caption']  = afoideli_family_plain( afoideli_family_text( $picture['caption'] ?? '', $lang ) );
	$base['key']      = afoideli_family_plain( afoideli_family_text( $picture['caption'] ?? '', 'en' ) );
	$base['credit']   = is_string( $picture['credit'] ?? null ) ? $picture['credit'] : '';
	return $base;
}

/**
 * The opener's photographs: the hero, the card, the portraits, the wide photograph, then the gallery, leaving out a
 * picture with no file and one whose file an earlier one showed.
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @return array<int, array>
 */
function afoideli_rc_gallery( $record, $lang ) {
	$media    = is_array( $record['media'] ?? null ) ? $record['media'] : array();
	$pictures = array( $media['hero'] ?? null, $media['card'] ?? null );
	foreach ( is_array( $media['portraits'] ?? null ) ? $media['portraits'] : array() as $portrait ) {
		$pictures[] = $portrait;
	}
	$pictures[] = $media['wide'] ?? null;
	foreach ( is_array( $media['gallery'] ?? null ) ? $media['gallery'] : array() as $picture ) {
		$pictures[] = $picture;
	}
	$seen    = array();
	$gallery = array();
	foreach ( $pictures as $picture ) {
		$one = afoideli_rc_picture( $picture, $lang );
		if ( null === $one || isset( $seen[ $one['url'] ] ) ) {
			continue;
		}
		$seen[ $one['url'] ] = true;
		$gallery[]           = $one;
	}
	return $gallery;
}

/**
 * The finishes' heading: the word the record's colours are grouped under («Υαλώματα»), else the family's.
 *
 * @param array  $record The record.
 * @param array  $labels afoideli_rc_labels().
 * @param string $lang   "el" or "en".
 * @return string
 */
function afoideli_rc_group( $record, $labels, $lang ) {
	foreach ( is_array( $record['colours'] ?? null ) ? $record['colours'] : array() as $colour ) {
		if ( is_array( $colour ) && isset( $colour['group'] ) ) {
			$group = afoideli_family_plain( afoideli_family_text( $colour['group'], $lang ) );
			if ( '' !== $group ) {
				return $group;
			}
		}
	}
	return $labels['finishes'];
}

/**
 * The collection's documented finishes (its `colours`), in the record's order, each with its sample and, where the record
 * ties one to it, its setting: a photograph of the record whose caption is the finish's code and name exactly as printed
 * («S570 Bark Brown», the specification's "Decided by the build", 3). A finish without a setting shows its sample.
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @return array<int, array> Each: id, name, code, key, title, swatch, setting.
 */
function afoideli_rc_glazes( $record, $lang ) {
	$settings = array();
	foreach ( afoideli_rc_gallery( $record, $lang ) as $picture ) {
		if ( '' !== $picture['key'] && ! isset( $settings[ $picture['key'] ] ) ) {
			$settings[ $picture['key'] ] = $picture;
		}
	}
	$glazes = array();
	foreach ( is_array( $record['colours'] ?? null ) ? $record['colours'] : array() as $colour ) {
		if ( ! is_array( $colour ) || 'documented' !== ( $colour['status'] ?? '' ) || ! is_string( $colour['id'] ?? null ) || '' === $colour['id'] ) {
			continue;
		}
		$name     = afoideli_family_plain( afoideli_family_text( $colour['name'] ?? '', $lang ) );
		$code     = afoideli_family_plain( afoideli_family_text( $colour['note'] ?? '', $lang ) );
		$key      = afoideli_family_plain( afoideli_family_text( $colour['note'] ?? '', 'en' ) . ' ' . afoideli_family_text( $colour['name'] ?? '', 'en' ) );
		$glazes[] = array(
			'id'      => $colour['id'],
			'name'    => $name,
			'code'    => $code,
			'key'     => $key,
			'title'   => trim( $name . ( '' !== $code ? ' · ' . $code : '' ) ),
			'swatch'  => is_string( $colour['swatch'] ?? null ) && '' !== $colour['swatch'] ? afoideli_family_media( $colour['swatch'] ) : '',
			'setting' => $settings[ $key ] ?? null,
		);
	}
	return $glazes;
}

/**
 * The finish the page opens on: the one the card's caption names by its code and name, else the first.
 *
 * @param array $record The record.
 * @param array $glazes afoideli_rc_glazes().
 * @return string The finish's id; "" without finishes.
 */
function afoideli_rc_first( $record, $glazes ) {
	$caption = afoideli_family_plain( afoideli_family_text( $record['media']['card']['caption'] ?? '', 'en' ) );
	foreach ( $glazes as $glaze ) {
		if ( '' !== $caption && $glaze['key'] === $caption ) {
			return $glaze['id'];
		}
	}
	return array() !== $glazes ? $glazes[0]['id'] : '';
}

/**
 * The product each finish is placed on a board with (D-201): the first product, in the order the page shows them, whose
 * documented finishes hold the finish's id; "" when none does (the finish then offers no board action).
 *
 * @param array $glazes   afoideli_rc_glazes().
 * @param array $products afoideli_rc_products().
 * @param array $bodies   afoideli_rc_bodies().
 * @param array $extras   afoideli_rc_extras().
 * @return array The finishes, each with `product`.
 */
function afoideli_rc_glaze_owners( $glazes, $products, $bodies, $extras ) {
	$order = array();
	foreach ( $bodies as $body ) {
		foreach ( $body['products'] as $item ) {
			$order[] = $item['id'];
		}
	}
	foreach ( $extras as $group ) {
		foreach ( $group['items'] as $item ) {
			$order[] = $item['id'];
		}
	}
	foreach ( $glazes as $index => $glaze ) {
		$glazes[ $index ]['product'] = '';
		foreach ( $order as $id ) {
			foreach ( (array) ( $products[ $id ]['finishes'] ?? array() ) as $finish ) {
				if ( is_array( $finish ) && ( $finish['id'] ?? null ) === $glaze['id'] && 'documented' === ( $finish['status'] ?? '' ) ) {
					$glazes[ $index ]['product'] = $id;
					break 2;
				}
			}
		}
	}
	return $glazes;
}

// ------------------------------------------------------------------------------------------------- the products

/**
 * The collection's published products, read together: the product posts of the collection in Greek, their ids from one
 * meta query, then their records in one query of the records table, at most AFOIDELI_RC_MAX_PRODUCTS. The same query
 * reads the records of the request band's showrooms, which the band (afoideli_family_band()) then finds in the request's
 * cache: the page reads two records' rows in all, the collection's and these. Each record is kept in the request's cache
 * as afoideli_record() keeps it.
 *
 * @param array $record The collection's record.
 * @return array<string, array> The product records by id, in the order of their ids.
 */
function afoideli_rc_products( $record ) {
	if ( ! function_exists( 'afoideli_records_table' ) || ! post_type_exists( 'afd_product' ) ) {
		return array();
	}
	$posts = array_slice( afoideli_family_posts( 'afd_product', '_afd_collection', (string) $record['id'], 'el' ), 0, AFOIDELI_RC_MAX_PRODUCTS );
	if ( array() === $posts ) {
		return array();
	}
	update_meta_cache( 'post', $posts );
	$uids = array();
	foreach ( $posts as $post ) {
		$uid = get_post_meta( $post, '_afd_uid', true );
		if ( is_string( $uid ) && '' !== $uid ) {
			$uids[ $uid ] = true;
		}
	}
	$uids = array_keys( $uids );
	if ( array() === $uids ) {
		return array();
	}
	$site  = function_exists( 'afoideli_enquiry_site' ) ? afoideli_enquiry_site() : null;
	$rooms = array();
	foreach ( array_keys( is_array( $site['showrooms'] ?? null ) ? $site['showrooms'] : array() ) as $room ) {
		if ( false === wp_cache_get( 'showroom:' . $room, 'afd_records' ) ) {
			$rooms[] = (string) $room;
		}
	}
	global $wpdb;
	$table = afoideli_records_table();
	$marks = implode( ', ', array_fill( 0, count( $uids ), '%s' ) );
	$where = "( type = 'product' AND uid IN ( {$marks} ) )";
	if ( array() !== $rooms ) {
		$where .= " OR ( type = 'showroom' AND uid IN ( " . implode( ', ', array_fill( 0, count( $rooms ), '%s' ) ) . ' ) )';
	}
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- the table is the site's own; one placeholder per id.
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT type, uid, json FROM {$table} WHERE {$where}", array_merge( $uids, $rooms ) ), ARRAY_A );
	$read = array();
	foreach ( is_array( $rows ) ? $rows : array() as $row ) {
		$one = json_decode( (string) $row['json'], true );
		if ( ! is_array( $one ) ) {
			continue;
		}
		if ( 'showroom' === $row['type'] ) {
			wp_cache_set( 'showroom:' . $row['uid'], $one, 'afd_records' );
		} elseif ( ( $one['collection'] ?? null ) === $record['id'] ) {
			$read[ (string) $row['uid'] ] = $one;
			wp_cache_set( 'product:' . $row['uid'], $one, 'afd_records' );
		}
	}
	ksort( $read, SORT_STRING );
	return $read;
}

/**
 * A key fact of a product by its printed English label, or null.
 *
 * @param array    $product A product record.
 * @param string[] $labels  English labels.
 * @param string   $lang    "el" or "en".
 * @return array{label: string, value: string}|null
 */
function afoideli_rc_key_fact( $product, $labels, $lang ) {
	foreach ( is_array( $product['keyFacts'] ?? null ) ? $product['keyFacts'] : array() as $fact ) {
		if ( is_array( $fact ) && in_array( afoideli_family_text( $fact['label'] ?? '', 'en' ), $labels, true ) ) {
			$value = afoideli_family_plain( afoideli_family_text( $fact['value'] ?? '', $lang ) );
			if ( '' !== $value ) {
				return array(
					'label' => afoideli_family_text( $fact['label'], $lang ),
					'value' => $value,
				);
			}
		}
	}
	return null;
}

/**
 * A product as the page links it: its name, page, type, card picture and printed code.
 *
 * @param array  $product A product record.
 * @param string $lang    "el" or "en".
 * @param string $prefix  "" or "/en".
 * @return array
 */
function afoideli_rc_item( $product, $lang, $prefix ) {
	$code = afoideli_rc_key_fact( $product, array( 'Code' ), $lang );
	return array(
		'id'      => (string) $product['id'],
		'name'    => (string) $product['name'],
		'path'    => $prefix . '/products/' . $product['slug'],
		'type'    => afoideli_family_plain( afoideli_family_text( $product['type'] ?? '', $lang ) ),
		'picture' => afoideli_rc_picture( $product['media']['card'] ?? null, $lang ),
		'code'    => null !== $code ? $code['value'] : '',
		'save'    => 0,
	);
}

/**
 * The record's heating bodies (D-200), each with its products as the page links them, the facts all its products share
 * (every key fact but the code, with the same value on each), and the first picture one of its products has. A product
 * that is not published, or not read, is left out; a body left with none is left out.
 *
 * @param array  $record   The collection's record.
 * @param array  $products afoideli_rc_products().
 * @param string $lang     "el" or "en".
 * @param string $prefix   "" or "/en".
 * @return array<int, array> Each: name, note, products, facts, picture.
 */
function afoideli_rc_bodies( $record, $products, $lang, $prefix ) {
	$bodies = array();
	foreach ( is_array( $record['bodies'] ?? null ) ? $record['bodies'] : array() as $body ) {
		if ( ! is_array( $body ) ) {
			continue;
		}
		$items = array();
		$facts = null;
		foreach ( (array) ( $body['products'] ?? array() ) as $id ) {
			if ( ! is_string( $id ) || ! isset( $products[ $id ] ) ) {
				continue;
			}
			$product = $products[ $id ];
			$items[] = afoideli_rc_item( $product, $lang, $prefix );
			$own     = array();
			foreach ( is_array( $product['keyFacts'] ?? null ) ? $product['keyFacts'] : array() as $fact ) {
				if ( ! is_array( $fact ) || 'Code' === afoideli_family_text( $fact['label'] ?? '', 'en' ) ) {
					continue;
				}
				$label = afoideli_family_text( $fact['label'] ?? '', $lang );
				$value = afoideli_family_plain( afoideli_family_text( $fact['value'] ?? '', $lang ) );
				if ( '' !== $label && '' !== $value ) {
					$own[ $label ] = $value;
				}
			}
			$facts = null === $facts ? $own : array_intersect_assoc( $facts, $own );
		}
		if ( array() === $items ) {
			continue;
		}
		$picture = null;
		foreach ( $items as $item ) {
			if ( null !== $item['picture'] ) {
				$picture = $item['picture'];
				break;
			}
		}
		$bodies[] = array(
			'name'     => (string) ( $body['name'] ?? '' ),
			'note'     => afoideli_family_text( $body['note'] ?? '', $lang ),
			'products' => $items,
			'facts'    => (array) $facts,
			'picture'  => $picture,
		);
	}
	return $bodies;
}

/**
 * The collection's other products, grouped by their printed type: the groups and their products in the order the
 * bodies' products name them as related (the maker's order of what goes with them), then the rest by name.
 *
 * @param array  $record   The collection's record.
 * @param array  $products afoideli_rc_products().
 * @param array  $bodies   afoideli_rc_bodies().
 * @param string $lang     "el" or "en".
 * @param string $prefix   "" or "/en".
 * @return array<int, array> Each: type, picture, items.
 */
function afoideli_rc_extras( $record, $products, $bodies, $lang, $prefix ) {
	$in_body = array();
	foreach ( $bodies as $body ) {
		foreach ( $body['products'] as $item ) {
			$in_body[ $item['id'] ] = true;
		}
	}
	$order = array();
	foreach ( $bodies as $body ) {
		foreach ( $body['products'] as $item ) {
			foreach ( (array) ( $products[ $item['id'] ]['related'] ?? array() ) as $ref ) {
				$id = is_array( $ref ) && 'product' === ( $ref['type'] ?? '' ) ? (string) ( $ref['id'] ?? '' ) : '';
				if ( isset( $products[ $id ] ) && ! isset( $in_body[ $id ] ) && ! in_array( $id, $order, true ) ) {
					$order[] = $id;
				}
			}
		}
	}
	$rest = array_diff( array_keys( $products ), array_keys( $in_body ), $order );
	usort(
		$rest,
		static function ( $a, $b ) use ( $products ) {
			return strcmp( (string) $products[ $a ]['name'], (string) $products[ $b ]['name'] );
		}
	);
	$groups = array();
	foreach ( array_merge( $order, $rest ) as $id ) {
		$item = afoideli_rc_item( $products[ $id ], $lang, $prefix );
		$key  = afoideli_family_text( $products[ $id ]['type'] ?? '', 'en' );
		if ( ! isset( $groups[ $key ] ) ) {
			$groups[ $key ] = array(
				'type'    => $item['type'],
				'picture' => null,
				'items'   => array(),
			);
		}
		$groups[ $key ]['items'][] = $item;
		if ( null === $groups[ $key ]['picture'] && null !== $item['picture'] ) {
			$groups[ $key ]['picture'] = $item['picture'];
		}
	}
	return array_values( $groups );
}

/**
 * Every printed code of the page's products, in the order the page shows them: each with its product's name.
 *
 * @param array $bodies afoideli_rc_bodies().
 * @param array $extras afoideli_rc_extras().
 * @return array<int, array{name: string, code: string}>
 */
function afoideli_rc_codes( $bodies, $extras ) {
	$codes = array();
	foreach ( $bodies as $body ) {
		foreach ( $body['products'] as $item ) {
			if ( '' !== $item['code'] ) {
				$codes[] = array(
					'name' => $item['name'],
					'code' => $item['code'],
				);
			}
		}
	}
	foreach ( $extras as $group ) {
		foreach ( $group['items'] as $item ) {
			if ( '' !== $item['code'] ) {
				$codes[] = array(
					'name' => $item['name'],
					'code' => $item['code'],
				);
			}
		}
	}
	return $codes;
}

/**
 * A file as the page offers it: its label, type, key (`?doc=`), and its address where it is published, else none (a
 * request).
 *
 * @param array  $file A file of the record's `downloads`.
 * @param string $lang "el" or "en".
 * @return array{label: string, type: string, key: string, url: string}
 */
function afoideli_rc_file( $file, $lang ) {
	$url = is_string( $file['file'] ?? null ) && '' !== $file['file'] && 'request' !== ( $file['status'] ?? '' ) ? afoideli_family_media( $file['file'] ) : '';
	return array(
		'label' => afoideli_family_text( $file['label'] ?? '', $lang ),
		'type'  => is_string( $file['type'] ?? null ) ? $file['type'] : '',
		'key'   => afoideli_family_file_key( $file ),
		'url'   => $url,
	);
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * The page's head (afoideli_family_head()): the tile collection's title and description, and its structured data with
 * the list of the products the page links to, by name and page (nothing sold).
 *
 * @param array $model afoideli_rc_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_rc_head( $model, $frame ) {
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
	$entries = array();
	foreach ( $model['bodies'] as $body ) {
		foreach ( $body['products'] as $item ) {
			$entries[] = $item;
		}
	}
	foreach ( $model['extras'] as $group ) {
		foreach ( $group['items'] as $item ) {
			$entries[] = $item;
		}
	}

	$el = '/collections/' . $record['slug'];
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
			'preload_sizes' => afoideli_rc_sizes()['gallery'],
			'hidden'        => ! afoideli_family_published( $record ),
			'ld'            => static function ( $description, $canonical, $picture ) use ( $model, $entries ) {
				$graph = afoideli_family_collection_ld( $model, $description, $canonical, $picture );
				if ( array() !== $entries ) {
					$graph['@graph'][0]['mainEntity'] = array(
						'@type'           => 'ItemList',
						'numberOfItems'   => count( $entries ),
						'itemListElement' => afoideli_family_list_items( $entries, 0 ),
					);
				}
				return $graph;
			},
		)
	);
}

// ------------------------------------------------------------------------------------------------- the request band

/**
 * What a request names when it comes from this family (inc/enquiry/site.php asks it): the page, a finish of it
 * (?col=<id>) and a file of it (?doc=<key>). The words are the email's, in Greek: «Tubes TERRE», «Tubes TERRE · Ocean
 * Blue · S758», «Tubes TERRE · Τεχνικό φύλλο TERRE (αγγλικά) (PDF)». Any other query names nothing; nothing is repaired.
 *
 * @param string      $greek   The Greek path, without query.
 * @param string|null $query   The query as it came, without "?"; null for none.
 * @param bool        $english Whether the address was the English one.
 * @return array|false|null { key, label }; false when the path is this family's and the query names nothing; null when
 *                          the path is not this family's.
 */
function afoideli_rc_enquiry_resolve( $greek, $query, $english ) {
	if ( ! is_string( $greek ) || ! preg_match( '#^/collections/([a-z0-9][a-z0-9-]*)$#', $greek ) ) {
		return null;
	}
	$hit = afoideli_rc_route(
		array(
			'key'  => $greek,
			'lang' => $english ? 'en' : 'el',
		)
	);
	if ( null === $hit ) {
		return null;
	}
	$record = $hit['record'];
	$title  = trim( afoideli_rc_brand( $record, '' )['name'] . ' ' . $record['name'] );
	if ( null === $query ) {
		return array(
			'key'   => $greek,
			'label' => $title,
		);
	}
	$parts = explode( '=', $query, 2 );
	if ( 2 !== count( $parts ) || str_contains( $parts[1], '&' ) || '' === $parts[1] ) {
		return false;
	}
	list( $key, $value ) = array( urldecode( $parts[0] ), urldecode( $parts[1] ) );
	if ( 'col' === $key ) {
		foreach ( afoideli_rc_glazes( $record, 'el' ) as $glaze ) {
			if ( $glaze['id'] === $value ) {
				return array(
					'key'   => $greek . '?' . http_build_query( array( 'col' => $value ), '', '&', PHP_QUERY_RFC3986 ),
					'label' => $title . ' · ' . $glaze['title'],
				);
			}
		}
		return false;
	}
	if ( 'doc' === $key ) {
		foreach ( (array) ( $record['downloads'] ?? array() ) as $file ) {
			if ( is_array( $file ) && afoideli_family_file_key( $file ) === $value ) {
				$type = is_string( $file['type'] ?? null ) && '' !== $file['type'] ? ' (' . $file['type'] . ')' : '';
				return array(
					'key'   => $greek . '?' . http_build_query( array( 'doc' => $value ), '', '&', PHP_QUERY_RFC3986 ),
					'label' => $title . ' · ' . afoideli_family_text( $file['label'] ?? '', 'el' ) . $type,
				);
			}
		}
	}
	return false;
}

// ------------------------------------------------------------------------------------------------- Add to board (D-201)

/**
 * Whether this page is a radiator collection that offers «Add to board»: the Moodboards build of the language exists.
 * What a finish places is read from the Moodboards selection route (D-160, D-201): the product that carries the finish,
 * in that finish; the store is the Moodboards page's.
 *
 * @param array|null $record The page record.
 * @return bool
 */
function afoideli_rc_board_here( $record = null ) {
	$record = null === $record ? afoideli_page() : $record;
	return is_array( $record ) && AFOIDELI_RC_FAMILY === ( $record['family'] ?? null ) && function_exists( 'afoideli_moodboards_build' ) && function_exists( 'afoideli_mbpage_add_words' ) && afoideli_moodboards_build( (string) ( $record['lang'] ?? 'el' ) ) > 0;
}

/**
 * The boards' storage on those pages, after the family's own script.
 *
 * @param string[]   $files  The page's scripts.
 * @param array|null $record The page record.
 * @return string[]
 */
function afoideli_rc_board_scripts( $files, $record ) {
	if ( afoideli_rc_board_here( $record ) && ! in_array( 'assets/js/moodboards-store.js', $files, true ) ) {
		$files[] = 'assets/js/moodboards-store.js';
	}
	return $files;
}
add_filter( 'afoideli_page_scripts', 'afoideli_rc_board_scripts', 30, 2 );

/**
 * What the action reads: the Moodboards words, the selection route, the build, the board's address.
 *
 * @param array $config The config.
 * @return array
 */
function afoideli_rc_board_config( $config ) {
	if ( afoideli_rc_board_here() ) {
		$lang                 = afoideli_lang();
		$config['moodboards'] = array(
			'lang'    => $lang,
			'build'   => afoideli_moodboards_build( $lang ),
			'route'   => rest_url( 'afd/v1/moodboards/selection' ),
			'board'   => afoideli_url( ( 'en' === $lang ? '/en' : '' ) . '/moodboards' ),
			'words'   => afoideli_mbpage_add_words( $lang ),
		);
	}
	return $config;
}
add_filter( 'afoideli_config', 'afoideli_rc_board_config' );
