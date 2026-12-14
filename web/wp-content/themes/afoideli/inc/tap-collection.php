<?php
/**
 * The tap collection page family (docs/design/pages/TAP_COLLECTION.md): every collection whose record has
 * `category: taps`, drawn from its record and its products' records at /collections/<slug>/ and /en/collections/<slug>/.
 *
 * It joins the theme as the tile collection family does (D-030, D-050): the router's filter afoideli_family_route
 * asks afoideli_tapcoll_route() where afoideli_tc_route() found nothing, before the pack; the hit names afoideli_tapcoll_page(), which builds a page record of the
 * pack's shape (key, lang, head, css, pre, main, post, islands), printed by views/pack-page.php. The frame is the
 * language's /__frame; `main` is views/tap-collection.php; the request band is views/enquiry-band.php. The head tags are
 * the theme's, built here (D-031's road, D-053).
 *
 * What the tile collection family already does is called, not copied: the reading helpers, the trail, the head, the
 * request band's island, the file keys (inc/tile-collection.php). That file is locked; nothing here changes it.
 *
 * Nothing here writes to the database. A template names no record: what differs between two pages comes from the
 * records.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it. */
const AFOIDELI_TAPCOLL_FAMILY = 'tap-collection';

/**
 * The family's interface words, from the specification's "Labels" table. Content never comes from here.
 *
 * @param string $lang "el" or "en".
 * @return array<string, mixed>
 */
function afoideli_tapcoll_labels( $lang ) {
	$el = array(
		'gallery'      => 'Φωτογραφίες της συλλογής',
		'enlarge'      => 'Μεγέθυνση εικόνας',
		'prev'         => 'Προηγούμενη φωτογραφία',
		'next'         => 'Επόμενη φωτογραφία',
		'close'        => 'Κλείσιμο',
		'pending'      => 'Εικόνα σε αναμονή',
		'save'         => 'Προσθήκη στη λίστα επιλογών',
		'save_short'   => 'Αποθήκευση',
		'saved'        => 'Στη λίστα',
		'finishes'     => 'Φινιρίσματα',
		'finish'       => 'Φινίρισμα',
		'all'          => 'Όλα',
		'explore'      => 'Δείτε τα ',
		'models_word'  => 'μοντέλα',
		'ask'          => 'Ρωτήστε μας',
		'nav'          => 'Σε αυτή τη σελίδα',
		'nav_finishes' => 'Φινιρίσματα',
		'nav_models'   => 'Μοντέλα',
		'nav_files'    => 'Αρχεία',
		'nav_enquiry'  => 'Αίτημα',
		'models'       => 'Μοντέλα',
		'find'         => 'Αναζήτηση κωδικού',
		'clear'        => 'Καθαρισμός',
		'type'         => 'Τύπος',
		'mount'        => 'Τοποθέτηση',
		'projection'   => 'Προβολή στομίου',
		'mounts'       => array(
			'deck'    => 'Επιτραπέζια',
			'wall'    => 'Επίτοιχη',
			'floor'   => 'Δαπέδου',
			'ceiling' => 'Οροφής',
		),
		'kinds'        => array(
			'basin-mixer'   => 'Μπαταρίες νιπτήρα',
			'basin-spout'   => 'Στόμια νιπτήρα',
			'bidet-mixer'   => 'Μπαταρίες μπιντέ',
			'bidet-spout'   => 'Στόμια μπιντέ',
			'bath-mixer'    => 'Μπαταρίες μπανιέρας',
			'bath-spout'    => 'Στόμια μπανιέρας',
			'shower-mixer'  => 'Μπαταρίες ντους',
			'shower-spout'  => 'Στόμια ντους',
			'kitchen-mixer' => 'Μπαταρίες κουζίνας',
			'kitchen-spout' => 'Στόμια κουζίνας',
		),
		'one'          => 'μοντέλο',
		'many'         => 'μοντέλα',
		'finish_one'   => '%d φινίρισμα',
		'finish_many'  => '%d φινιρίσματα',
		'photo_finish' => 'Οι φωτογραφίες των μοντέλων δείχνουν το φινίρισμα %s.',
		'empty'        => 'Δεν βρέθηκε μοντέλο με αυτές τις επιλογές.',
		'show_all'     => 'Εμφάνιση όλων',
		'show_fewer'   => 'Εμφάνιση λιγότερων',
		'in_photo'     => 'Στη φωτογραφία · %s',
		'maker_code'   => 'Κωδικός %s',
		'enquire'      => 'Ζητήστε πληροφορίες',
		'copy'         => 'Αντιγραφή',
		'copied'       => 'Τα στοιχεία αντιγράφηκαν.',
		'manual'       => 'Επιλέξτε το κείμενο για αντιγραφή.',
		'details'      => 'Στοιχεία και αρχεία',
		'technical'    => 'Τεχνικά στοιχεία',
		'property'     => 'Ιδιότητα',
		'request'      => 'Αίτημα',
		'business'     => 'Αφοί Δελή',
	);
	$en = array(
		'gallery'      => 'Collection photographs',
		'enlarge'      => 'Enlarge photograph',
		'prev'         => 'Previous photograph',
		'next'         => 'Next photograph',
		'close'        => 'Close',
		'pending'      => 'Image pending',
		'save'         => 'Add to shortlist',
		'save_short'   => 'Save',
		'saved'        => 'Saved',
		'finishes'     => 'Finishes',
		'finish'       => 'Finish',
		'all'          => 'All',
		'explore'      => 'Explore ',
		'models_word'  => 'models',
		'ask'          => 'Ask us',
		'nav'          => 'On this page',
		'nav_finishes' => 'Finishes',
		'nav_models'   => 'Models',
		'nav_files'    => 'Files',
		'nav_enquiry'  => 'Enquiry',
		'models'       => 'Models',
		'find'         => 'Find a code',
		'clear'        => 'Clear filters',
		'type'         => 'Type',
		'mount'        => 'Mounting',
		'projection'   => 'Spout projection',
		'mounts'       => array(
			'deck'    => 'Deck-mount',
			'wall'    => 'Wall-mount',
			'floor'   => 'Floor-mount',
			'ceiling' => 'Ceiling-mount',
		),
		'kinds'        => array(
			'basin-mixer'   => 'Basin mixers',
			'basin-spout'   => 'Basin spouts',
			'bidet-mixer'   => 'Bidet mixers',
			'bidet-spout'   => 'Bidet spouts',
			'bath-mixer'    => 'Bath mixers',
			'bath-spout'    => 'Bath spouts',
			'shower-mixer'  => 'Shower mixers',
			'shower-spout'  => 'Shower spouts',
			'kitchen-mixer' => 'Kitchen mixers',
			'kitchen-spout' => 'Kitchen spouts',
		),
		'one'          => 'model',
		'many'         => 'models',
		'finish_one'   => '%d finish',
		'finish_many'  => '%d finishes',
		'photo_finish' => 'Model photographs show the %s finish.',
		'empty'        => 'No models match these choices.',
		'show_all'     => 'Show all',
		'show_fewer'   => 'Show fewer',
		'in_photo'     => 'Shown in %s',
		'maker_code'   => '%s code',
		'enquire'      => 'Enquire',
		'copy'         => 'Copy details',
		'copied'       => 'Details copied.',
		'manual'       => 'Select the text to copy.',
		'details'      => 'Details and files',
		'technical'    => 'Technical data',
		'property'     => 'Property',
		'request'      => 'Enquiry',
		'business'     => 'Afoi Deli',
	);
	return 'en' === $lang ? $en : $el;
}

/** The uses a model group stands for, in the order the groups stand; every other model is in «Άλλα είδη». */
const AFOIDELI_TAPCOLL_USES = array( 'basin', 'bidet', 'bath', 'shower', 'kitchen' );

// ------------------------------------------------------------------------------------------------- the route

/**
 * The tap collection a request asks for, or null: as afoideli_tc_route(), for a record with `category: taps`.
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ record, langs, page ]: the record, the languages it has a published post in, and the function
 *                    that builds its page record.
 */
function afoideli_tapcoll_route( $request ) {
	static $found = array();
	if ( ! function_exists( 'afoideli_record' ) || ! function_exists( 'afoideli_tc_posts' ) || ! post_type_exists( 'afd_collection' ) ) {
		return null;
	}
	if ( ! is_array( $request ) || ! preg_match( '#^/collections/([a-z0-9][a-z0-9-]*)$#', (string) $request['key'], $match ) ) {
		return null;
	}
	$slug = $match[1];
	if ( ! array_key_exists( $slug, $found ) ) {
		$found[ $slug ] = afoideli_tapcoll_find( $slug );
	}
	$hit = $found[ $slug ];
	return null !== $hit && in_array( $request['lang'], $hit['langs'], true ) ? $hit : null;
}

/**
 * The router's filter afoideli_family_route (inc/router.php): a tap collection where no family before it answered.
 *
 * @param array|null $family  The answer so far.
 * @param array      $request afoideli_current_request().
 * @return array|null
 */
function afoideli_tapcoll_family_route( $family, $request ) {
	return null !== $family ? $family : afoideli_tapcoll_route( $request );
}
add_filter( 'afoideli_family_route', 'afoideli_tapcoll_family_route', 10, 2 );

/**
 * The record a slug names and the languages it is published in; null when it is not a published tap collection.
 *
 * @param string $slug A collection's slug.
 * @return array|null
 */
function afoideli_tapcoll_find( $slug ) {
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
	if ( ! afoideli_tapcoll_is_family( $record ) || $slug !== ( $record['slug'] ?? null ) ) {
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
		'page'   => 'afoideli_tapcoll_page',
	);
}

/**
 * Whether a collection record is drawn by this family (D-050): its `category` is `taps`.
 *
 * @param mixed $record A collection record.
 * @return bool
 */
function afoideli_tapcoll_is_family( $record ) {
	return is_array( $record ) && 'taps' === ( $record['category'] ?? null );
}

// ------------------------------------------------------------------------------------------------- the page

/**
 * The page record of a tap collection, of the shape of a page of the pack. Null when the language's frame cannot be
 * read: the router then goes on as before.
 *
 * @param array $hit     afoideli_tapcoll_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_tapcoll_page( $hit, $request ) {
	$lang  = $request['lang'];
	$frame = afoideli_pack_page( $lang, '/__frame' );
	if ( null === $frame ) {
		return null;
	}
	$model = afoideli_tapcoll_model( $hit['record'], $lang, $hit['langs'] );

	ob_start();
	$afoideli_tapcoll = $model;
	include get_template_directory() . '/views/tap-collection.php';
	$main = (string) ob_get_clean();

	$head       = afoideli_tc_head( $model, $frame );
	$head['ld'] = afoideli_tapcoll_structured_data( $model, $head );
	return array(
		'key'     => $request['key'],
		'lang'    => $lang,
		'status'  => 200,
		'head'    => $head,
		'css'     => $frame['css'],
		'pre'     => $frame['pre'],
		'main'    => $main,
		'post'    => $frame['post'],
		'islands' => (object) $model['islands'],
		'family'  => AFOIDELI_TAPCOLL_FAMILY,
		'query'   => '',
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
function afoideli_tapcoll_model( $record, $lang, $langs ) {
	$labels    = afoideli_tapcoll_labels( $lang );
	$name      = (string) $record['name'];
	$id        = (string) $record['id'];
	$prefix    = 'en' === $lang ? '/en' : '';
	$path      = $prefix . '/collections/' . $record['slug'];
	$brand_rec = afoideli_record( 'brand', (string) $record['brand'] );
	$brand     = array(
		'name' => is_array( $brand_rec ) && isset( $brand_rec['name'] ) ? (string) $brand_rec['name'] : (string) $record['brand'],
		'path' => $prefix . '/brands/' . ( is_array( $brand_rec ) && isset( $brand_rec['slug'] ) ? $brand_rec['slug'] : $record['brand'] ),
	);
	$category = afoideli_tc_category_name( (string) $record['category'], $lang );

	$model = array(
		'lang'      => $lang,
		'langs'     => $langs,
		'labels'    => $labels,
		'record'    => $record,
		'id'        => $id,
		'name'      => $name,
		'path'      => $path,
		'brand'     => $brand,
		'category'  => null !== $category ? array(
			'name' => $category,
			'path' => $prefix . '/categories/' . $record['category'],
		) : null,
		'summary'   => afoideli_tc_text( $record['summary'] ?? '', $lang ),
		'review'    => 'production' !== afoideli_stage(),
		// The trail: Home › the category › the name. A tap collection's sub-category is its maker's name, which the
		// line above the name already gives; the approved design leaves it out of the trail (D-051).
		'crumbs'    => afoideli_tc_crumbs( array_merge( $record, array( 'sub' => null ) ), $lang, $prefix ),
		'gallery'   => afoideli_tapcoll_gallery( $record, $lang ),
		'request'   => 'info',
		'facts'     => afoideli_tapcoll_facts( $record, $lang ),
		'technical' => is_array( $record['technical'] ?? null ) && array() !== ( $record['technical']['rows'] ?? array() ) ? $record['technical'] : null,
		'downloads' => array_values( array_filter( (array) ( $record['downloads'] ?? array() ), 'is_array' ) ),
	);

	$finishes          = afoideli_tapcoll_finishes( $record, $lang );
	$model['models']   = afoideli_tapcoll_models( $record, $lang, $prefix, $brand['name'], $finishes );
	$model['finishes'] = afoideli_tapcoll_marks( $finishes, $model['models'] );
	$model['groups']   = afoideli_tapcoll_groups( $model['models'], $lang );
	$model['filters']  = afoideli_tapcoll_filters( $model['models'], $model['finishes'], $lang );
	$model['photo']    = afoideli_tapcoll_photo_finish( $model['models'] );
	$model['count']    = count( $model['models'] );

	// The page links: each when its section shows; the row when two or more remain.
	$nav = array();
	if ( array() !== $model['finishes']['list'] ) {
		$nav[] = array( 'finishes', $labels['nav_finishes'] );
	}
	if ( array() !== $model['models'] ) {
		$nav[] = array( 'products', $labels['nav_models'] );
	}
	if ( array() !== $model['facts'] || null !== $model['technical'] || array() !== $model['downloads'] ) {
		$nav[] = array( 'documents', $labels['nav_files'] );
	}
	$nav[]        = array( 'enquiry', $labels['nav_enquiry'] );
	$model['nav'] = count( $nav ) >= 2 ? $nav : array();

	// The islands the theme's scripts read: the save toggles in the order they stand on the page, the page links, the form.
	$saves = array(
		array(
			'variant' => 'secondary',
			'item'    => array(
				'id'    => $id,
				'kind'  => 'collection',
				'name'  => $name,
				'brand' => $brand['name'],
				'href'  => $path,
				'image' => array() !== $model['gallery'] ? $model['gallery'][0]['url'] : null,
			),
		),
	);
	foreach ( $model['groups'] as $group ) {
		foreach ( $group['models'] as $index ) {
			$item                                = $model['models'][ $index ];
			$model['models'][ $index ]['save'] = count( $saves );
			$saves[]                             = array(
				'item' => array(
					'id'    => $item['id'],
					'kind'  => 'model',
					'name'  => $item['name'],
					'brand' => $brand['name'],
					'href'  => $item['path'],
					'image' => '' !== $item['image']['url'] ? $item['image']['url'] : null,
				),
			);
		}
	}
	$islands = array( 'SaveToggle' => $saves );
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
	$model['band']              = afoideli_tc_band( $model );
	$islands['LiveEnquiryForm'] = array( $model['band']['props'] );
	$model['islands']           = $islands;
	return $model;
}

/**
 * The collection's photographs: the card first (the close view of the fitting), then the hero, the portraits, the wide
 * photograph and the gallery, leaving out a picture with no file and one whose file an earlier one showed.
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @return array<int, array> Each: url, width, height, alt, position, caption.
 */
function afoideli_tapcoll_gallery( $record, $lang ) {
	$media    = is_array( $record['media'] ?? null ) ? $record['media'] : array();
	$pictures = array( $media['card'] ?? null, $media['hero'] ?? null );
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
		);
	}
	return $gallery;
}

/**
 * The collection's fact lines, every one, in the record's order (the disclosure «Τεχνικά στοιχεία»).
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @return string[]
 */
function afoideli_tapcoll_facts( $record, $lang ) {
	$lines = array();
	foreach ( is_array( $record['facts'] ?? null ) ? $record['facts'] : array() as $fact ) {
		$line = trim( afoideli_tc_text( $fact, $lang ) );
		if ( '' !== $line ) {
			$lines[] = $line;
		}
	}
	return $lines;
}

/**
 * The collection's finishes, in the record's order: `colours[]` with an id.
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @return array<int, array{id: string, name: string, swatch: string}>
 */
function afoideli_tapcoll_finishes( $record, $lang ) {
	$list = array();
	foreach ( is_array( $record['colours'] ?? null ) ? $record['colours'] : array() as $colour ) {
		if ( ! is_array( $colour ) || ! is_string( $colour['id'] ?? null ) || '' === $colour['id'] ) {
			continue;
		}
		$list[] = array(
			'id'     => $colour['id'],
			'name'   => '' !== afoideli_tc_text( $colour['name'] ?? '', $lang ) ? afoideli_tc_text( $colour['name'], $lang ) : $colour['id'],
			'swatch' => afoideli_tc_media( $colour['swatch'] ?? null ),
		);
	}
	return $list;
}

/**
 * The finishes with their identifying mark (D-052): where every model that lists a finish prints its code in three
 * parts and the middle part is the same on all of them («50 P6 E013B», «42 P6 1806WF»: «P6»), that part; otherwise none.
 * Whether a choice of finish filters the models: when at least one model lists a finish of the collection.
 *
 * @param array $finishes afoideli_tapcoll_finishes().
 * @param array $models   afoideli_tapcoll_models().
 * @return array{list: array, filter: bool}
 */
function afoideli_tapcoll_marks( $finishes, $models ) {
	$filter = false;
	foreach ( $finishes as $index => $finish ) {
		$marks = array();
		$whole = true;
		foreach ( $models as $item ) {
			foreach ( $item['finishes'] as $option ) {
				if ( $option['id'] !== $finish['id'] ) {
					continue;
				}
				$filter = true;
				$parts  = preg_split( '/\s+/u', trim( $option['code_el'] ) );
				if ( 3 === count( $parts ) ) {
					$marks[ $parts[1] ] = true;
				} else {
					$whole = false;
				}
			}
		}
		$finishes[ $index ]['mark'] = $whole && 1 === count( $marks ) ? (string) array_key_first( $marks ) : '';
	}
	return array(
		'list'   => $finishes,
		'filter' => $filter,
	);
}

/**
 * A value of a product's key facts whose English label is one of these, in the page's language; "" when it has none.
 *
 * @param array    $product The product record.
 * @param string[] $names   English labels.
 * @param string   $lang    "el" or "en".
 * @return array{label: string, value: string}|null
 */
function afoideli_tapcoll_key_fact( $product, $names, $lang ) {
	foreach ( is_array( $product['keyFacts'] ?? null ) ? $product['keyFacts'] : array() as $fact ) {
		if ( ! is_array( $fact ) || ! in_array( afoideli_tc_text( $fact['label'] ?? '', 'en' ), $names, true ) ) {
			continue;
		}
		$value = trim( afoideli_tc_text( $fact['value'] ?? '', $lang ) );
		if ( '' !== $value ) {
			return array(
				'label' => afoideli_tc_text( $fact['label'], $lang ),
				'value' => $value,
				'en'    => trim( afoideli_tc_text( $fact['value'], 'en' ) ),
			);
		}
	}
	return null;
}

/**
 * The models: every published product of the collection in the page's language, with what the cards, the finder and
 * the model details read (D-051).
 *
 * @param array  $record   The collection's record.
 * @param string $lang     "el" or "en".
 * @param string $prefix   "" or "/en".
 * @param string $brand    The maker's name.
 * @param array  $finishes afoideli_tapcoll_finishes().
 * @return array<int, array>
 */
function afoideli_tapcoll_models( $record, $lang, $prefix, $brand, $finishes ) {
	$labels = afoideli_tapcoll_labels( $lang );
	$names  = array();
	foreach ( $finishes as $finish ) {
		$names[ $finish['id'] ] = $finish['name'];
	}
	$models = array();
	$seen   = array();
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
		$card    = is_array( $product['media']['card'] ?? null ) ? $product['media']['card'] : array();
		$type_en = afoideli_tc_text( $product['type'] ?? '', 'en' );

		// The model group: the first use the page groups by, else «Άλλα είδη».
		$group = 'other';
		foreach ( is_array( $product['use'] ?? null ) ? $product['use'] : array() as $use ) {
			if ( in_array( $use, AFOIDELI_TAPCOLL_USES, true ) ) {
				$group = $use;
				break;
			}
		}
		// The form, read from the maker's printed type: a mixer, a spout, or neither.
		$form = preg_match( '/\bmixers?\b/i', $type_en ) ? 'mixer' : ( preg_match( '/\bspouts?\b/i', $type_en ) ? 'spout' : '' );

		// The mounting: the key fact, else the type where it names one of the four («Ceiling-mount washbasin spout»).
		$mounting = afoideli_tapcoll_key_fact( $product, array( 'Mounting' ), $lang );
		$mount    = '';
		foreach ( array( null !== $mounting ? $mounting['en'] : '', $type_en ) as $text ) {
			if ( preg_match( '/\b(deck|wall|floor|ceiling)[- ]?mount/i', $text, $found ) ) {
				$mount = strtolower( $found[1] );
				break;
			}
		}

		$projection = afoideli_tapcoll_key_fact( $product, array( 'Spout projection' ), $lang );
		$length     = afoideli_tapcoll_key_fact( $product, array( 'Spout length' ), $lang );
		$waste      = afoideli_tapcoll_key_fact( $product, array( 'Waste' ), $lang );
		$designer   = afoideli_tapcoll_key_fact( $product, array( 'Designer' ), $lang );

		// The parts the product includes: «Εξωτερικό τμήμα: 5002E013B», «Εντοιχιζόμενο τμήμα: 4400M111A».
		$external = null;
		$built    = null;
		foreach ( is_array( $product['scope']['included'] ?? null ) ? $product['scope']['included'] : array() as $part ) {
			$en = afoideli_tc_text( $part, 'en' );
			$at = afoideli_tc_text( $part, $lang );
			if ( ! preg_match( '/^(External piece|Built-in piece):\s*(\S.*)$/', $en, $m_en ) || ! preg_match( '/^(.+?):\s*(\S.*)$/u', $at, $m_at ) ) {
				continue;
			}
			$entry = array(
				'label' => $m_at[1],
				'code'  => trim( $m_en[2] ),
			);
			if ( 'External piece' === $m_en[1] ) {
				$external = $entry;
			} else {
				$built = $entry;
			}
		}

		// The model's own finishes and codes, as its record lists them.
		$options = array();
		$images  = is_array( $product['gallery'] ?? null ) ? $product['gallery'] : array();
		$shown   = '';
		foreach ( is_array( $product['finishes'] ?? null ) ? $product['finishes'] : array() as $finish ) {
			if ( ! is_array( $finish ) || ! is_string( $finish['id'] ?? null ) || '' === $finish['id'] ) {
				continue;
			}
			$label = afoideli_tc_text( $finish['name'] ?? '', $lang );
			if ( isset( $names[ $finish['id'] ] ) ) {
				$label = $names[ $finish['id'] ];
			}
			$options[] = array(
				'id'      => $finish['id'],
				'name'    => '' !== $label ? $label : $finish['id'],
				'code'    => afoideli_tc_text( $finish['note'] ?? '', $lang ),
				'code_el' => afoideli_tc_text( $finish['note'] ?? '', 'el' ),
			);
			// The finish of the card's picture: the finish whose picture is the card's file.
			$image = $finish['image'] ?? null;
			if ( is_int( $image ) && isset( $images[ $image ]['src'] ) && isset( $card['src'] ) && $images[ $image ]['src'] === $card['src'] && '' === $shown ) {
				$shown = $finish['id'];
			}
		}
		$shown_name = '';
		foreach ( $options as $option ) {
			if ( $option['id'] === $shown ) {
				$shown_name = $option['name'];
			}
		}

		$models[] = array(
			'id'         => (string) $product['id'],
			'name'       => (string) $product['name'],
			'path'       => $prefix . '/products/' . $product['slug'],
			'type'       => afoideli_tc_text( $product['type'] ?? '', $lang ),
			'type_en'    => $type_en,
			'group'      => $group,
			'form'       => $form,
			'kind'       => '',
			'mount'      => $mount,
			'projection' => $projection,
			'reach'      => null !== $projection ? afoideli_tc_key( $projection['value'] ) : '',
			'length'     => $length,
			'waste'      => $waste,
			'designer'   => $designer,
			'external'   => $external,
			'built'      => $built,
			'code_head'  => null !== $external ? $external['label'] : sprintf( $labels['maker_code'], $brand ),
			'finishes'   => $options,
			'shown'      => $shown,
			'shown_name' => $shown_name,
			'image'      => array(
				'url'    => afoideli_tc_media( $card['src'] ?? null ),
				'width'  => (int) ( $card['width'] ?? 0 ),
				'height' => (int) ( $card['height'] ?? 0 ),
				'alt'    => afoideli_tc_text( $card['alt'] ?? '', $lang ),
			),
			'contain'    => 'context' !== ( $product['imageMode'] ?? 'isolated' ),
			'save'       => 0,
		);
	}

	// The type a model is filtered by: its group's mixers or spouts where the group holds both, else its group.
	$forms = array();
	foreach ( $models as $item ) {
		if ( '' !== $item['form'] ) {
			$forms[ $item['group'] ][ $item['form'] ] = true;
		}
	}
	foreach ( $models as $index => $item ) {
		$split                     = 'other' !== $item['group'] && 2 === count( $forms[ $item['group'] ] ?? array() ) && '' !== $item['form'];
		$models[ $index ]['kind'] = $split ? $item['group'] . '-' . $item['form'] : $item['group'];
	}
	return $models;
}

/**
 * The model groups in their order (basin, bidet, bath, shower, kitchen, then «Άλλα είδη»), each with its models in the
 * order the cards stand (D-051): the printed types in turn, the type with the most models first, so that the first
 * cards show different forms; within a type by name.
 *
 * @param array  $models afoideli_tapcoll_models().
 * @param string $lang   "el" or "en".
 * @return array<int, array{id: string, name: string, models: int[]}>
 */
function afoideli_tapcoll_groups( $models, $lang ) {
	$collator = class_exists( 'Collator' ) ? new Collator( 'en' === $lang ? 'en' : 'el' ) : null;
	$compare  = static function ( $a, $b ) use ( $collator ) {
		return null !== $collator ? (int) $collator->compare( $a, $b ) : strnatcasecmp( $a, $b );
	};
	$groups = array();
	foreach ( array_merge( AFOIDELI_TAPCOLL_USES, array( 'other' ) ) as $use ) {
		$types = array();
		foreach ( $models as $index => $item ) {
			if ( $item['group'] === $use ) {
				$types[ $item['type_en'] ][] = $index;
			}
		}
		if ( array() === $types ) {
			continue;
		}
		foreach ( $types as $type => $indexes ) {
			usort(
				$indexes,
				static function ( $a, $b ) use ( $models, $compare ) {
					return $compare( $models[ $a ]['name'], $models[ $b ]['name'] ) ?: strcmp( $models[ $a ]['id'], $models[ $b ]['id'] );
				}
			);
			$types[ $type ] = $indexes;
		}
		$keys = array_keys( $types );
		usort(
			$keys,
			static function ( $a, $b ) use ( $types, $compare ) {
				return count( $types[ $b ] ) <=> count( $types[ $a ] ) ?: $compare( (string) $a, (string) $b );
			}
		);
		$order = array();
		for ( $round = 0; count( $order ) < array_sum( array_map( 'count', $types ) ); $round++ ) {
			foreach ( $keys as $key ) {
				if ( isset( $types[ $key ][ $round ] ) ) {
					$order[] = $types[ $key ][ $round ];
				}
			}
		}
		$groups[] = array(
			'id'     => $use,
			'name'   => afoideli_word( $lang, 'site.collection.uses.' . $use, $use ),
			'models' => $order,
		);
	}
	return $groups;
}

/**
 * The finder's choices. A filter is offered only where the models hold at least two of its values
 * (docs/rules/content.md, filters).
 *
 * @param array  $models   afoideli_tapcoll_models().
 * @param array  $finishes afoideli_tapcoll_marks().
 * @param string $lang     "el" or "en".
 * @return array<string, array<int, array{value: string, label: string}>> kind, mount, reach, finish.
 */
function afoideli_tapcoll_filters( $models, $finishes, $lang ) {
	$labels = afoideli_tapcoll_labels( $lang );

	$kinds = array();
	foreach ( array_merge( AFOIDELI_TAPCOLL_USES, array( 'other' ) ) as $use ) {
		foreach ( array( $use . '-mixer', $use . '-spout', $use ) as $kind ) {
			foreach ( $models as $item ) {
				if ( $item['kind'] === $kind ) {
					$kinds[ $kind ] = array(
						'value' => $kind,
						'label' => $labels['kinds'][ $kind ] ?? afoideli_word( $lang, 'site.collection.uses.' . $use, $use ),
					);
					break;
				}
			}
		}
	}

	$mounts = array();
	foreach ( $labels['mounts'] as $mount => $label ) {
		foreach ( $models as $item ) {
			if ( $item['mount'] === $mount ) {
				$mounts[] = array(
					'value' => $mount,
					'label' => $label,
				);
				break;
			}
		}
	}

	$reach = array();
	foreach ( $models as $item ) {
		if ( null !== $item['projection'] && '' !== $item['reach'] && ! isset( $reach[ $item['reach'] ] ) ) {
			$reach[ $item['reach'] ] = array(
				'value' => $item['reach'],
				'label' => afoideli_tc_nbsp( $item['projection']['value'] ),
				'sort'  => (float) str_replace( ',', '.', (string) preg_replace( '/[^0-9,.].*$/u', '', $item['projection']['value'] ) ),
			);
		}
	}
	uasort(
		$reach,
		static function ( $a, $b ) {
			return $a['sort'] <=> $b['sort'] ?: strcmp( $a['label'], $b['label'] );
		}
	);

	$finish = array();
	if ( $finishes['filter'] ) {
		foreach ( $finishes['list'] as $entry ) {
			$finish[] = array(
				'value' => $entry['id'],
				'label' => $entry['name'],
			);
		}
	}

	$filters = array(
		'kind'   => array_values( $kinds ),
		'mount'  => $mounts,
		'reach'  => array_values( $reach ),
		'finish' => $finish,
	);
	foreach ( $filters as $name => $options ) {
		if ( count( $options ) < 2 ) {
			$filters[ $name ] = array();
		}
	}
	return $filters;
}

/**
 * The finish every model's picture shows, where it is one and the same (D-052): «Οι φωτογραφίες των μοντέλων δείχνουν
 * το φινίρισμα Chrome.» Else "".
 *
 * @param array $models afoideli_tapcoll_models().
 * @return string The finish's name.
 */
function afoideli_tapcoll_photo_finish( $models ) {
	$names = array();
	foreach ( $models as $item ) {
		if ( '' === $item['image']['url'] ) {
			continue;
		}
		if ( '' === $item['shown_name'] ) {
			return '';
		}
		$names[ $item['shown_name'] ] = true;
	}
	return 1 === count( $names ) ? (string) array_key_first( $names ) : '';
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * The structured data (D-053): the tile collection's CollectionPage and BreadcrumbList (afoideli_tc_structured_data()),
 * and an ItemList of the models the page links to, each by its name and its page. Nothing sold: no Product, Offer,
 * price, availability, rating or GTIN, and no finish code.
 *
 * @param array $model afoideli_tapcoll_model().
 * @param array $head  The head afoideli_tc_head() built.
 * @return array
 */
function afoideli_tapcoll_structured_data( $model, $head ) {
	$canonical = afoideli_url( $model['path'] );
	$picture   = afoideli_tc_social_picture( $model['record'], $model['lang'] );
	$ld        = afoideli_tc_structured_data( $model, $head['description'], $canonical, $picture );
	if ( array() === $model['models'] ) {
		return $ld;
	}
	$items    = array();
	$position = 0;
	foreach ( $model['groups'] as $group ) {
		foreach ( $group['models'] as $index ) {
			$item    = $model['models'][ $index ];
			$items[] = array(
				'@type'    => 'ListItem',
				'position' => ++$position,
				'name'     => $item['name'],
				'url'      => afoideli_url( $item['path'] ),
			);
		}
	}
	$ld['@graph'][0]['mainEntity'] = array( '@id' => $canonical . '#models' );
	$ld['@graph'][]                = array(
		'@type'           => 'ItemList',
		'@id'             => $canonical . '#models',
		'name'            => $model['labels']['models'],
		'numberOfItems'   => $position,
		'itemListElement' => $items,
	);
	return $ld;
}

// ------------------------------------------------------------------------------------------------- the request band

/**
 * What a request names when it comes from this family (inc/enquiry/site.php asks this after the tile collection's):
 * a tap collection's page, a file of it (?doc=<key>), a model of it, and a model in one of its own finishes
 * (/products/<slug>?fin=<finish id>, D-054). The words are the email's, in Greek, as the pack's are: «Fantini Nostromo»,
 * «Fantini Nostromo 5002E013B+4400M111A · Matt British Gold PVD · 50 P6 E013B + 4400M111A». Any other query names
 * nothing; nothing is repaired.
 *
 * @param string      $greek   The Greek path, without query.
 * @param string|null $query   The query as it came, without "?"; null for none.
 * @param bool        $english Whether the address was the English one.
 * @return array|false|null { key, label }; false when the path is this family's and the query names nothing; null when
 *                          the path is not this family's.
 */
function afoideli_tapcoll_enquiry_resolve( $greek, $query, $english ) {
	if ( ! is_string( $greek ) || ! preg_match( '#^/(collections|products)/([a-z0-9][a-z0-9-]*)$#', $greek, $match ) ) {
		return null;
	}
	$lang  = $english ? 'en' : 'el';
	$asked = array();
	if ( null !== $query ) {
		foreach ( explode( '&', $query ) as $pair ) {
			$parts = explode( '=', $pair, 2 );
			$key   = urldecode( $parts[0] );
			if ( '' === $key || isset( $asked[ $key ] ) || ! isset( $parts[1] ) ) {
				return false;
			}
			$asked[ $key ] = urldecode( $parts[1] );
		}
	}

	if ( 'collections' === $match[1] ) {
		$hit = afoideli_tapcoll_route(
			array(
				'key'  => $greek,
				'lang' => $lang,
			)
		);
		if ( null === $hit ) {
			return null;
		}
		$record = $hit['record'];
		$title  = afoideli_tapcoll_title( $record );
		if ( array() === $asked ) {
			return array(
				'key'   => $greek,
				'label' => $title,
			);
		}
		if ( array( 'doc' ) === array_keys( $asked ) ) {
			foreach ( (array) ( $record['downloads'] ?? array() ) as $file ) {
				if ( is_array( $file ) && '' !== $asked['doc'] && afoideli_tc_file_key( $file ) === $asked['doc'] ) {
					$type = is_string( $file['type'] ?? null ) && '' !== $file['type'] ? ' (' . $file['type'] . ')' : '';
					return array(
						'key'   => $greek . '?' . http_build_query( array( 'doc' => $asked['doc'] ), '', '&', PHP_QUERY_RFC3986 ),
						'label' => $title . ' · ' . afoideli_tc_text( $file['label'] ?? '', 'el' ) . $type,
					);
				}
			}
		}
		return false;
	}

	// A model: a published product of this language whose collection is a tap collection this family draws.
	$found = afoideli_tapcoll_product( $match[2], $lang );
	if ( null === $found ) {
		return null;
	}
	list( $product, $record ) = $found;
	$title                    = afoideli_tapcoll_title( $record ) . ' ' . $product['name'];
	if ( array() === $asked ) {
		return array(
			'key'   => $greek,
			'label' => $title,
		);
	}
	if ( array( 'fin' ) !== array_keys( $asked ) ) {
		return false;
	}
	$names = array();
	foreach ( afoideli_tapcoll_finishes( $record, 'el' ) as $finish ) {
		$names[ $finish['id'] ] = $finish['name'];
	}
	foreach ( is_array( $product['finishes'] ?? null ) ? $product['finishes'] : array() as $finish ) {
		if ( ! is_array( $finish ) || ( $finish['id'] ?? null ) !== $asked['fin'] ) {
			continue;
		}
		$name  = $names[ $finish['id'] ] ?? afoideli_tc_text( $finish['name'] ?? '', 'el' );
		$codes = array( afoideli_tc_text( $finish['note'] ?? '', 'el' ) );
		foreach ( is_array( $product['scope']['included'] ?? null ) ? $product['scope']['included'] : array() as $part ) {
			if ( preg_match( '/^Built-in piece:\s*(\S.*)$/', afoideli_tc_text( $part, 'en' ), $m ) ) {
				$codes[] = trim( $m[1] );
			}
		}
		$codes = implode( ' + ', array_filter( $codes, 'strlen' ) );
		return array(
			'key'   => $greek . '?' . http_build_query( array( 'fin' => $asked['fin'] ), '', '&', PHP_QUERY_RFC3986 ),
			'label' => implode( ' · ', array_filter( array( $title, $name, $codes ), 'strlen' ) ),
		);
	}
	return false;
}

/**
 * «Fantini Nostromo»: the maker's name and the collection's, as the email names a page.
 *
 * @param array $record A collection record.
 * @return string
 */
function afoideli_tapcoll_title( $record ) {
	$brand = afoideli_record( 'brand', (string) $record['brand'] );
	return trim( ( is_array( $brand ) && isset( $brand['name'] ) ? $brand['name'] . ' ' : '' ) . $record['name'] );
}

/**
 * The product a slug names, with its collection, when the product is published in the language and its collection is
 * a published tap collection of that language; null otherwise.
 *
 * @param string $slug A product's slug.
 * @param string $lang "el" or "en".
 * @return array|null [ product, collection ]
 */
function afoideli_tapcoll_product( $slug, $lang ) {
	if ( ! function_exists( 'afoideli_record' ) || ! post_type_exists( 'afd_product' ) ) {
		return null;
	}
	$posts = get_posts(
		array(
			'post_type'              => 'afd_product',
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
	$uid     = get_post_meta( (int) $posts[0], '_afd_uid', true );
	$product = is_string( $uid ) && '' !== $uid ? afoideli_record( 'product', $uid ) : null;
	if ( ! is_array( $product ) || $slug !== ( $product['slug'] ?? null ) || array() === afoideli_tc_posts( 'afd_product', '_afd_uid', $uid, $lang ) ) {
		return null;
	}
	$record = afoideli_record( 'collection', (string) ( $product['collection'] ?? '' ) );
	if ( ! afoideli_tapcoll_is_family( $record ) ) {
		return null;
	}
	$hit = afoideli_tapcoll_route(
		array(
			'key'  => '/collections/' . $record['slug'],
			'lang' => $lang,
		)
	);
	return null !== $hit ? array( $product, $record ) : null;
}

// ------------------------------------------------------------------------------------------------- hooks

/**
 * Whether the current page is one of this family.
 *
 * @return bool
 */
function afoideli_tapcoll_is_current() {
	$page = afoideli_page();
	return is_array( $page ) && AFOIDELI_TAPCOLL_FAMILY === ( $page['family'] ?? null );
}

/**
 * The family's sheet, after the theme's own, on this family's pages only.
 */
function afoideli_tapcoll_enqueue() {
	if ( ! afoideli_tapcoll_is_current() ) {
		return;
	}
	$file = 'assets/css/tap-collection.css';
	wp_enqueue_style( 'afoideli-tap-collection', get_template_directory_uri() . '/' . $file, array( 'afoideli-menu' ), afoideli_asset_version( $file ) );
}
add_action( 'wp_enqueue_scripts', 'afoideli_tapcoll_enqueue', 21 );

/**
 * The family's script, after the theme's own, on this family's pages only (inc/enqueue.php, afoideli_page_scripts).
 *
 * @param string[]   $files  Paths relative to the theme.
 * @param array|null $record The page record.
 * @return string[]
 */
function afoideli_tapcoll_scripts( $files, $record ) {
	if ( is_array( $record ) && AFOIDELI_TAPCOLL_FAMILY === ( $record['family'] ?? null ) ) {
		$files[] = 'assets/js/tap-collection.js';
	}
	return $files;
}
add_filter( 'afoideli_page_scripts', 'afoideli_tapcoll_scripts', 10, 2 );
