<?php
/**
 * The tap collection page family (docs/design/pages/TAP_COLLECTION.md): every collection whose record has
 * `category: taps`, drawn from its record and its products' records at /collections/<slug>/ and /en/collections/<slug>/.
 *
 * It is built on the shared base (inc/family.php, D-115), which joins it to the router's filter afoideli_family_route
 * (asked where afoideli_tc_route() found nothing, before the pack) and gives it its sheet and script;
 * afoideli_tapcoll_page() builds a page record of the pack's shape (key, lang, head, css, pre, main, post, islands),
 * printed by views/pack-page.php. The frame is the language's /__frame; `main` is views/tap-collection.php; the request
 * band is views/enquiry-band.php. The head tags are the theme's (D-031's road, D-053): the tile collection's head
 * (inc/tile-collection.php), with this family's list of models in its structured data.
 *
 * Nothing here writes to the database. A template names no record: what differs between two pages comes from the
 * records.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/**
 * What each picture of the page asks for (D-121): the `sizes` of each slot, what the sheet draws it at for each width of
 * the screen, measured in Chrome from 320 to 1920 px on zucchetti-veloce and fantini-nostromo
 * (docs/locks/tap-collection.md, part 4); the gallery and the finish study's picture measured again for v2 (D-182).
 *
 * @return array<string, string>
 */
function afoideli_tp_sizes() {
	return array(
		'gallery' => '(max-width: 760px) 100vw, (max-width: 1560px) 54vw, 840px',
		'thumb'   => '36px',
		'disc'    => '55px',
		'display' => '(max-width: 760px) calc(100vw - 40px), (max-width: 1560px) 45.2vw, 710px',
		'card'    => '(max-width: 760px) calc(50vw - 23px), (max-width: 1050px) 46.4vw, (max-width: 1542px) 21.4vw, 330px',
	);
}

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
		'finishes'     => 'Φινιρίσματα',
		'finish'       => 'Φινίρισμα',
		'all'          => 'Όλα',
		'explore'      => 'Δείτε τα ',
		'models_word'  => 'μοντέλα',
		'nav'          => 'Σε αυτή τη σελίδα',
		'nav_finishes' => 'Φινιρίσματα',
		'nav_models'   => 'Μοντέλα',
		'nav_files'    => 'Αρχεία',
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
		'explore_fin'  => 'Δείτε τα φινιρίσματα',
		'view_model'   => 'Δείτε το %s',
		'apply_fin'    => 'Μοντέλα με αυτό το φινίρισμα',
		'board'        => 'Στο moodboard',
		'save_short'   => 'Αποθήκευση',
		'open_model'   => 'Δείτε το μοντέλο',
		'request_pdf'  => 'Ζητήστε το PDF',
		'count'        => '%d μοντέλα',
		'count_one'    => '%d μοντέλο',
		'sample'       => 'Δείγμα φινιρίσματος · %s',
	);
	$en = array(
		'gallery'      => 'Collection photographs',
		'enlarge'      => 'Enlarge photograph',
		'prev'         => 'Previous photograph',
		'next'         => 'Next photograph',
		'close'        => 'Close',
		'pending'      => 'Image pending',
		'save'         => 'Add to shortlist',
		'finishes'     => 'Finishes',
		'finish'       => 'Finish',
		'all'          => 'All',
		'explore'      => 'Explore ',
		'models_word'  => 'models',
		'nav'          => 'On this page',
		'nav_finishes' => 'Finishes',
		'nav_models'   => 'Models',
		'nav_files'    => 'Files',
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
		'explore_fin'  => 'Explore finishes',
		'view_model'   => 'View %s',
		'apply_fin'    => 'Models in this finish',
		'board'        => 'Add to board',
		'save_short'   => 'Save',
		'open_model'   => 'View model',
		'request_pdf'  => 'Request PDF',
		'count'        => '%d models',
		'count_one'    => '%d model',
		'sample'       => 'Finish sample · %s',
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
	return afoideli_family_record_route( $request, 'collection', 'afoideli_tapcoll_is_family' );
}

afoideli_family_register(
	AFOIDELI_TAPCOLL_FAMILY,
	array(
		'route' => 'afoideli_tapcoll_route',
		'page'  => 'afoideli_tapcoll_page',
	)
);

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
	return afoideli_family_page(
		AFOIDELI_TAPCOLL_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit ) {
			$model      = afoideli_tapcoll_model( $hit['record'], $lang, $hit['langs'] );
			$main       = afoideli_family_view( 'tap-collection', array( 'afoideli_tapcoll' => $model ) );
			$head       = afoideli_tc_head( $model, $frame );
			$head['ld'] = afoideli_tapcoll_structured_data( $model, $head );
			return array(
				'main'    => $main,
				'head'    => $head,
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
function afoideli_tapcoll_model( $record, $lang, $langs ) {
	$labels    = afoideli_tapcoll_labels( $lang );
	$name      = (string) $record['name'];
	$id        = (string) $record['id'];
	$prefix    = 'en' === $lang ? '/en' : '';
	$path      = $prefix . '/collections/' . $record['slug'];
	$brand     = afoideli_family_brand( $record['brand'], $prefix );
	$category = afoideli_family_category_name( (string) $record['category'], $lang );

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
		'summary'   => afoideli_family_text( $record['summary'] ?? '', $lang ),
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
	$featured          = is_array( $record['featured'] ?? null ) ? (string) ( $record['featured']['product'] ?? '' ) : '';
	$model['groups']   = afoideli_tapcoll_groups( $model['models'], $lang, $featured );
	$model['study']    = afoideli_tapcoll_study( $record, $model, $lang );
	$model['lead']     = afoideli_tapcoll_lead( $record, $model, $lang );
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
	// v2 (D-182): a static row in the flow of the page, no section tracking.
	$model['nav'] = count( $nav ) >= 2 ? $nav : array();

	// Only the product cards have save buttons. Their indexes follow the rendered order.
	$saves = array();
	foreach ( $model['groups'] as $group ) {
		foreach ( $group['models'] as $index ) {
			$item                                = $model['models'][ $index ];
			$model['models'][ $index ]['save'] = count( $saves );
			$saves[]                             = array(
				'item' => array(
					'id'    => $item['id'],
					'kind'  => 'model',
					'name'  => $item['heading'] === $item['reference'] ? $item['reference'] : $item['heading'] . ' · ' . $item['reference'],
					'brand' => $brand['name'] . ' · ' . $name,
					'href'  => $item['path'],
					'image' => '' !== $item['image']['url'] ? $item['image']['url'] : null,
				),
			);
		}
	}
	$islands = array( 'SaveToggle' => $saves );
	$model['band']              = afoideli_family_band( $model );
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
	// v2 (D-182): the room first, then the close view of the fitting.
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
		$line = trim( afoideli_family_text( $fact, $lang ) );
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
			'name'   => '' !== afoideli_family_text( $colour['name'] ?? '', $lang ) ? afoideli_family_text( $colour['name'], $lang ) : $colour['id'],
			'swatch' => afoideli_family_media( $colour['swatch'] ?? null ),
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
		if ( ! is_array( $fact ) || ! in_array( afoideli_family_text( $fact['label'] ?? '', 'en' ), $names, true ) ) {
			continue;
		}
		$value = trim( afoideli_family_text( $fact['value'] ?? '', $lang ) );
		if ( '' !== $value ) {
			return array(
				'label' => afoideli_family_text( $fact['label'], $lang ),
				'value' => $value,
				'en'    => trim( afoideli_family_text( $fact['value'], 'en' ) ),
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
	foreach ( afoideli_family_posts( 'afd_product', '_afd_collection', (string) $record['id'], $lang ) as $post_id ) {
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
		$type_en = afoideli_family_text( $product['type'] ?? '', 'en' );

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
			$en = afoideli_family_text( $part, 'en' );
			$at = afoideli_family_text( $part, $lang );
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
			if ( ! is_array( $finish ) || ! is_string( $finish['id'] ?? null ) || '' === $finish['id'] || ! empty( $finish['separate'] ) || 'documented' !== ( $finish['status'] ?? 'documented' ) ) {
				continue;
			}
			$label = afoideli_family_text( $finish['name'] ?? '', $lang );
			if ( isset( $names[ $finish['id'] ] ) ) {
				$label = $names[ $finish['id'] ];
			}
			$image = $finish['image'] ?? null;
			$asset = is_int( $image ) ? ( $images[ $image ] ?? null ) : null;
			$photo = is_array( $asset ) && 'cleared' === ( $asset['rights'] ?? '' ) ? ( $asset['src'] ?? '' ) : '';
			// A different finish uses its own dimensions and alt text. The default card is already in the HTML.
			$alternate = is_string( $photo ) && str_starts_with( $photo, '/media/' ) && $photo !== ( $card['src'] ?? '' );
			$options[] = array(
				'id'      => $finish['id'],
				'photo'   => $alternate ? afoideli_family_picture( $asset, $lang ) : null,
				'name'    => '' !== $label ? $label : $finish['id'],
				'code'    => afoideli_family_text( $finish['note'] ?? '', $lang ),
				'code_el' => afoideli_family_text( $finish['note'] ?? '', 'el' ),
			);
			// The finish of the card's picture: the finish whose picture is the card's file.
			if ( '' !== $photo && $photo === ( $card['src'] ?? '' ) && '' === $shown ) {
				$shown = $finish['id'];
			}
		}
		$shown_name = '';
		foreach ( $options as $option ) {
			if ( $option['id'] === $shown ) {
				$shown_name = $option['name'];
			}
		}

		$reference = afoideli_tapcoll_key_fact( $product, array( 'Code' ), $lang )['value'] ?? (string) $product['name'];
		// The model's short mark (v2): the last part its finish codes share («50 P6 E013B», «42 02 1804F»: E013B, 1804F),
		// where every code prints three parts with the same last part; else the reference.
		$tails = array();
		foreach ( $options as $option ) {
			$parts                    = preg_split( '/\s+/u', trim( $option['code_el'] ) );
			$tails[ 3 === count( $parts ) ? $parts[2] : '' ] = true;
		}
		$mark = 1 === count( $tails ) && '' !== (string) array_key_first( $tails ) ? (string) array_key_first( $tails ) : $reference;
		$type      = afoideli_family_text( $product['type'] ?? '', $lang );
		$models[]  = array(
			'id'         => (string) $product['id'],
			'reference'  => $reference,
			'mark'       => $mark,
			'heading'    => afoideli_tcat_card_heading( (string) $product['name'], $type, $reference, $lang ),
			'name'       => (string) $product['name'],
			'path'       => $prefix . '/products/' . $product['slug'],
			'type'       => $type,
			'type_en'    => $type_en,
			'group'      => $group,
			'form'       => $form,
			'kind'       => '',
			'mount'      => $mount,
			'projection' => $projection,
			'reach'      => null !== $projection ? afoideli_family_key( $projection['value'] ) : '',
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
				'url'    => afoideli_family_media( $card['src'] ?? null ),
				'width'  => (int) ( $card['width'] ?? 0 ),
				'height' => (int) ( $card['height'] ?? 0 ),
				'alt'    => afoideli_family_text( $card['alt'] ?? '', $lang ),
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
function afoideli_tapcoll_groups( $models, $lang, $featured = '' ) {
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
				static function ( $a, $b ) use ( $models, $compare, $featured ) {
					// The featured model (D-182) leads its own printed type.
					$first = (int) ( $models[ $b ]['id'] === $featured ) <=> (int) ( $models[ $a ]['id'] === $featured );
					return $first ?: ( $compare( $models[ $a ]['name'], $models[ $b ]['name'] ) ?: strcmp( $models[ $a ]['id'], $models[ $b ]['id'] ) );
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
				'label' => afoideli_family_nbsp( $item['projection']['value'] ),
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
 * The structured data (D-053): the collection page's CollectionPage and BreadcrumbList (afoideli_family_collection_ld()),
 * and an ItemList of the models the page links to, each by its name and its page. Nothing sold: no Product, Offer,
 * price, availability, rating or GTIN, and no finish code.
 *
 * @param array $model afoideli_tapcoll_model().
 * @param array $head  The head afoideli_tc_head() built.
 * @return array
 */
function afoideli_tapcoll_structured_data( $model, $head ) {
	$canonical = afoideli_url( $model['path'] );
	$ld        = afoideli_family_collection_ld( $model, $head['description'], $canonical, afoideli_family_social_picture( $model['record'], $model['lang'] ) );
	if ( array() === $model['models'] ) {
		return $ld;
	}
	$entries = array();
	foreach ( $model['groups'] as $group ) {
		foreach ( $group['models'] as $index ) {
			$entries[] = $model['models'][ $index ];
		}
	}
	$ld['@graph'][0]['mainEntity'] = array( '@id' => $canonical . '#models' );
	$ld['@graph'][]                = array(
		'@type'           => 'ItemList',
		'@id'             => $canonical . '#models',
		'name'            => $model['labels']['models'],
		'numberOfItems'   => count( $entries ),
		'itemListElement' => afoideli_family_list_items( $entries, 0 ),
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
				if ( is_array( $file ) && '' !== $asked['doc'] && afoideli_family_file_key( $file ) === $asked['doc'] ) {
					$type = is_string( $file['type'] ?? null ) && '' !== $file['type'] ? ' (' . $file['type'] . ')' : '';
					return array(
						'key'   => $greek . '?' . http_build_query( array( 'doc' => $asked['doc'] ), '', '&', PHP_QUERY_RFC3986 ),
						'label' => $title . ' · ' . afoideli_family_text( $file['label'] ?? '', 'el' ) . $type,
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
		if ( ! is_array( $finish ) || ( $finish['id'] ?? null ) !== $asked['fin'] || ! empty( $finish['separate'] ) || 'documented' !== ( $finish['status'] ?? 'documented' ) ) {
			continue;
		}
		$name  = $names[ $finish['id'] ] ?? afoideli_family_text( $finish['name'] ?? '', 'el' );
		$codes = array( afoideli_family_text( $finish['note'] ?? '', 'el' ) );
		foreach ( is_array( $product['scope']['included'] ?? null ) ? $product['scope']['included'] : array() as $part ) {
			if ( preg_match( '/^Built-in piece:\s*(\S.*)$/', afoideli_family_text( $part, 'en' ), $m ) ) {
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
	if ( ! is_array( $product ) || $slug !== ( $product['slug'] ?? null ) || array() === afoideli_family_posts( 'afd_product', '_afd_uid', $uid, $lang ) ) {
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

/**
 * The finish study (v2, D-182): the collection's finishes, each with the featured model's code, picture and link in
 * that finish. The featured model is the record's `featured` (Afoi Deli's choice); without one, or where it is not a
 * model of the page, the study shows the finishes alone. A finish whose photograph of the featured model the record
 * does not hold shows the finish's own sample: never another finish's photograph.
 *
 * @param array  $record The collection's record.
 * @param array  $model  The page's model so far: models, finishes.
 * @param string $lang   "el" or "en".
 * @return array{model: array|null, finish: string, list: array}
 */
function afoideli_tapcoll_study( $record, $model, $lang ) {
	$labels   = afoideli_tapcoll_labels( $lang );
	$featured = is_array( $record['featured'] ?? null ) ? $record['featured'] : array();
	$item     = null;
	foreach ( $model['models'] as $candidate ) {
		if ( $candidate['id'] === ( $featured['product'] ?? null ) ) {
			$item = $candidate;
		}
	}
	$list  = array();
	$first = '';
	foreach ( $model['finishes']['list'] as $finish ) {
		$entry = array(
			'id'     => $finish['id'],
			'name'   => $finish['name'],
			'mark'   => $finish['mark'],
			'swatch' => $finish['swatch'],
			'code'   => '',
			'photo'  => null,
			'href'   => '',
		);
		if ( null !== $item ) {
			$option = null;
			foreach ( $item['finishes'] as $candidate ) {
				if ( $candidate['id'] === $finish['id'] ) {
					$option = $candidate;
				}
			}
			if ( null === $option ) {
				continue;
			}
			$entry['code'] = $option['code'];
			$entry['href'] = $item['path'] . '?' . http_build_query( array( 'fin' => $finish['id'] ), '', '&', PHP_QUERY_RFC3986 );
			if ( null !== $option['photo'] ) {
				$entry['photo'] = $option['photo'];
			} elseif ( $item['shown'] === $finish['id'] && '' !== $item['image']['url'] ) {
				$entry['photo'] = $item['image'];
			}
		}
		if ( null === $entry['photo'] && '' !== $entry['swatch'] ) {
			$entry['sample'] = sprintf( $labels['sample'], $finish['name'] );
		}
		$list[] = $entry;
	}
	// The finish it opens on: the record's, where the study holds it; else the first.
	foreach ( $list as $entry ) {
		if ( $entry['id'] === ( $featured['finish'] ?? null ) ) {
			$first = $entry['id'];
		}
	}
	if ( '' === $first && array() !== $list ) {
		$first = $list[0]['id'];
	}
	$title = '';
	if ( null !== $item ) {
		$title = implode(
			' · ',
			array_filter(
				array(
					trim( $item['type'] . ' ' . $item['mark'] ),
					null !== $item['projection'] ? afoideli_family_nbsp( $item['projection']['value'] ) : '',
				),
				'strlen'
			)
		);
	}
	return array(
		'model'  => $item,
		'title'  => $title,
		'finish' => $first,
		'list'   => $list,
	);
}

/**
 * The opener's short facts line (v2): the collection's material, as its key fact prints it, and how many finishes it
 * has. The collection's designer is left out of the opener: the products credit their own (D-182).
 *
 * @param array  $record The collection's record.
 * @param array  $model  The page's model so far.
 * @param string $lang   "el" or "en".
 * @return string[]
 */
function afoideli_tapcoll_lead( $record, $model, $lang ) {
	$labels   = afoideli_tapcoll_labels( $lang );
	$material = afoideli_tapcoll_key_fact( $record, array( 'Material' ), $lang );
	$count    = count( $model['finishes']['list'] );
	return array_values(
		array_filter(
			array(
				null !== $material ? $material['value'] : '',
				$count > 0 ? sprintf( 1 === $count ? $labels['finish_one'] : $labels['finish_many'], $count ) : '',
			),
			'strlen'
		)
	);
}

// ------------------------------------------------------------------------------------------------- Add to board (v2)

/**
 * Whether this page is a tap collection that offers «Add to board» (D-182): the Moodboards build of the language exists.
 * The action is the page's own (assets/js/tap-collection.js), on the Moodboards selection route (D-160); the store and
 * the route's settings are those inc/moodboards.php gives the product pages, so nothing of the Moodboards lock changes.
 *
 * @param array|null $record The page record.
 * @return bool
 */
function afoideli_tapcoll_board_here( $record = null ) {
	$record = null === $record ? afoideli_page() : $record;
	return is_array( $record ) && AFOIDELI_TAPCOLL_FAMILY === ( $record['family'] ?? null ) && function_exists( 'afoideli_moodboards_build' ) && function_exists( 'afoideli_mbpage_add_words' ) && afoideli_moodboards_build( (string) ( $record['lang'] ?? 'el' ) ) > 0;
}

/**
 * The boards' storage on those pages, after the family's own script.
 *
 * @param string[]   $files  The page's scripts.
 * @param array|null $record The page record.
 * @return string[]
 */
function afoideli_tapcoll_board_scripts( $files, $record ) {
	if ( afoideli_tapcoll_board_here( $record ) ) {
		$files[] = 'assets/js/moodboards-store.js';
	}
	return $files;
}
add_filter( 'afoideli_page_scripts', 'afoideli_tapcoll_board_scripts', 30, 2 );

/**
 * What the action reads: the Moodboards words, the route, the build, the board's address.
 *
 * @param array $config The config.
 * @return array
 */
function afoideli_tapcoll_board_config( $config ) {
	if ( afoideli_tapcoll_board_here() ) {
		$lang                 = afoideli_lang();
		$config['moodboards'] = array(
			'lang'  => $lang,
			'build' => afoideli_moodboards_build( $lang ),
			'route' => rest_url( 'afd/v1/moodboards/selection' ),
			'board' => afoideli_url( ( 'en' === $lang ? '/en' : '' ) . '/moodboards' ),
			'words' => afoideli_mbpage_add_words( $lang ),
		);
	}
	return $config;
}
add_filter( 'afoideli_config', 'afoideli_tapcoll_board_config' );
