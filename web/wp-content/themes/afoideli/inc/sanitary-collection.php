<?php
/**
 * The sanitary collection page (docs/design/pages/SANITARY_COLLECTION.md, docs/locks/sanitary-collection.md, D-109):
 * /collections/<slug> and /en/collections/<slug> of a collection of the `sanitary` category, built by the theme from
 * its record and printed by views/pack-page.php like a page of the pack, in the frame of the language's /__frame. The
 * design is the owner's, merged as GPT's proposal of pull request #49 (docs/design/proposals/sanitary-collection/):
 * installation first, then finish, then collection, then maker.
 *
 * What the page reads (D-103): the collection's own record, for its words and photographs; its products and their
 * choices from the listing tables that the import prepared with the family's mapping (the plugin's
 * inc/listing/families/sanitary-collection.php), one bounded slice; and the request band's two showrooms. No product
 * record is read. Each later selection, batch or list of other collections is asked of the plugin's route by the
 * page's script (assets/js/sanitary-collection.js) and answered from the same tables.
 *
 * `main` is views/sanitary-collection.php, a product card views/sanitary-collection-card.php, the request band
 * views/enquiry-band.php. With the plugin inactive, the family's tables not built, or no published sanitary collection
 * at the address, the router goes on as before.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family: its lock's id and its listing mapping's name. */
const AFOIDELI_SANCOL_FAMILY = 'sanitary-collection';

/** The category of its collections: an id of content/taxonomy/categories.json. */
const AFOIDELI_SANCOL_CATEGORY = 'sanitary';

/** How many products the page shows before «Εμφάνιση όλων», the approved proposal's eight. */
const AFOIDELI_SANCOL_SHOWN = 8;

/**
 * The page's words: the approved proposal's wording tables (its notes, section 5) and the site's own messages where it
 * has them. A word the page shows from a record is the record's.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_sancol_labels( $lang ) {
	$el = array(
		'design'          => 'Σχεδιασμός',
		'installation'    => 'Τοποθέτηση',
		'all_sanitary'    => 'Όλα τα είδη υγιεινής',
		'enquire'         => 'Ρωτήστε μας',
		'finish'          => 'Φινίρισμα',
		'set'             => 'Συλλογή',
		'maker'           => 'Εργοστάσιο',
		'all_sets'        => 'Όλες',
		'all_makers'      => 'Όλα',
		'clear'           => 'Καθαρισμός',
		'finishes'        => 'Φινιρίσματα',
		'all_finishes'    => 'Όλα τα φινιρίσματα',
		'single'          => 'προϊόν',
		'plural'          => 'προϊόντα',
		'by_code'         => 'Αναζήτηση με κωδικό',
		'code'            => 'Κωδικός',
		'cabinet'         => 'Έπιπλο',
		'show_all'        => 'Εμφάνιση όλων',
		'show_fewer'      => 'Εμφάνιση λιγότερων',
		'more'            => 'Περισσότερα προϊόντα',
		'extra'           => 'Συμπληρωματικά είδη',
		'none'            => 'Δεν βρέθηκαν προϊόντα.',
		'no_baths'        => 'Δεν υπάρχουν ακόμη μπανιέρες στον κατάλογο.',
		'ask_files'       => 'Αίτημα & αρχεία',
		'codes_files'     => 'Κωδικοί & αρχεία',
		'request_file'    => 'Ζητήστε αρχείο',
		'about'           => 'Η συλλογή & ο κατάλογος PDF',
		'the_collection'  => 'Η συλλογή',
		'files'           => 'Αρχεία',
		'request'         => 'Ζητήστε το αρχείο',
		'visit'           => 'Κλείστε ραντεβού',
		'reference'       => 'Ενδεικτική φωτογραφία',
		'pending'         => 'Εικόνα σε αναμονή',
		'save'            => 'Αποθήκευση',
		'saved'           => 'Στη λίστα',
		'save_card'       => 'Προσθήκη στη λίστα επιλογών',
		'photos'          => 'Φωτογραφίες της συλλογής',
		'in_context'      => 'Η συλλογή %s',
		'enlarge'         => 'Μεγέθυνση',
		'previous'        => 'Προηγούμενη φωτογραφία',
		'next'            => 'Επόμενη φωτογραφία',
		'close'           => 'Κλείσιμο',
		'products'        => 'Προϊόντα',
		'page'            => 'σελίδα %d',
		'business'        => 'Αφοί Δελή',
		'failed'          => 'Η φόρτωση δεν ολοκληρώθηκε. Δοκιμάστε ξανά.',
	);
	$en = array(
		'design'          => 'Design',
		'installation'    => 'Installation',
		'all_sanitary'    => 'All sanitary ware',
		'enquire'         => 'Enquire',
		'finish'          => 'Finish',
		'set'             => 'Collection',
		'maker'           => 'Brand',
		'all_sets'        => 'All',
		'all_makers'      => 'All',
		'clear'           => 'Clear',
		'finishes'        => 'Finishes',
		'all_finishes'    => 'All finishes',
		'single'          => 'product',
		'plural'          => 'products',
		'by_code'         => 'Search by code',
		'code'            => 'Code',
		'cabinet'         => 'Cabinet',
		'show_all'        => 'Show all',
		'show_fewer'      => 'Show fewer',
		'more'            => 'More products',
		'extra'           => 'Complementary pieces',
		'none'            => 'No matching products.',
		'no_baths'        => 'There are no bathtubs in the catalogue yet.',
		'ask_files'       => 'Enquiry & files',
		'codes_files'     => 'Codes & files',
		'request_file'    => 'Request a file',
		'about'           => 'Collection & PDF catalogue',
		'the_collection'  => 'The collection',
		'files'           => 'Files',
		'request'         => 'Request file',
		'visit'           => 'Book an appointment',
		'reference'       => 'Reference photo',
		'pending'         => 'Image pending',
		'save'            => 'Save',
		'saved'           => 'Saved',
		'save_card'       => 'Add to shortlist',
		'photos'          => 'Collection photos',
		'in_context'      => '%s in context',
		'enlarge'         => 'Enlarge',
		'previous'        => 'Previous photo',
		'next'            => 'Next photo',
		'close'           => 'Close',
		'products'        => 'Products',
		'page'            => 'page %d',
		'business'        => 'Afoi Deli',
		'failed'          => 'Loading did not finish. Try again.',
	);
	$labels = 'en' === $lang ? $en : $el;
	// The names of the groups are the listing mapping's, written once.
	$definition = afoideli_sancol_definition();
	foreach ( array( 'installation' => 'fit', 'finish' => 'finish', 'set' => 'set', 'maker' => 'maker' ) as $key => $facet ) {
		if ( isset( $definition['facets'][ $facet ]['label'][ 'en' === $lang ? 'en' : 'el' ] ) ) {
			$labels[ $key ] = (string) $definition['facets'][ $facet ]['label'][ 'en' === $lang ? 'en' : 'el' ];
		}
	}
	$labels['pending'] = afoideli_word( $lang, 'ds.imagePending', $labels['pending'] );
	return $labels;
}

/**
 * The family's listing mapping, or null when the plugin is inactive.
 *
 * @return array|null
 */
function afoideli_sancol_definition() {
	return function_exists( 'afoideli_listing_family' ) ? afoideli_listing_family( AFOIDELI_SANCOL_FAMILY ) : null;
}

/**
 * How many products the first HTML and each later request hold: the page type's `batch` (config/budgets.json), 24
 * where the collection page type names none.
 *
 * @return int
 */
function afoideli_sancol_batch() {
	return afoideli_listing_budget( AFOIDELI_SANCOL_FAMILY, 'batch', 24 );
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * The page a request asks for, or null: the plugin is active and the family's tables hold the collection in the
 * request's language; the path is /collections/<slug>, or /collections/<slug>/page/<n> (n from 2) for a later batch of
 * its products, whose plain link the first batch ends with; the slug names a published collection of the category.
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ record, uid, list, other, langs, number ].
 */
function afoideli_sancol_route( $request ) {
	static $hits = array();
	if ( ! function_exists( 'afoideli_listing_list' ) || ! function_exists( 'afoideli_record' ) || ! post_type_exists( 'afd_collection' ) ) {
		return null;
	}
	if ( ! is_array( $request ) || ! isset( $request['key'], $request['lang'] ) || ! preg_match( '#^/collections/([a-z0-9]+(?:-[a-z0-9]+)*)(?:/page/([1-9][0-9]{0,4}))?$#', (string) $request['key'], $match ) ) {
		return null;
	}
	$slug   = $match[1];
	$number = isset( $match[2] ) && '' !== $match[2] ? (int) $match[2] : 1;
	// The first batch has one address, the page's own.
	if ( isset( $match[2] ) && '' !== $match[2] && 1 === $number ) {
		return null;
	}
	$lang = (string) $request['lang'];
	$key  = $lang . ':' . $slug . ':' . $number;
	if ( array_key_exists( $key, $hits ) ) {
		return $hits[ $key ];
	}
	$hits[ $key ] = null;
	$found        = afoideli_sancol_find( $slug );
	if ( null === $found || ! in_array( $lang, $found['langs'], true ) ) {
		return null;
	}
	$list = afoideli_listing_list( AFOIDELI_SANCOL_FAMILY, $lang, $found['uid'] );
	if ( null === $list || empty( $list['totals']['collection'] ) ) {
		return null;
	}
	if ( $number > 1 && ( $number - 1 ) * afoideli_sancol_batch() >= (int) ( $list['totals']['product'] ?? 0 ) ) {
		return null;
	}
	// The other language: the collection published there, and its page in that language's tables.
	$other = 'el' === $lang ? 'en' : 'el';
	$there = in_array( $other, $found['langs'], true ) ? afoideli_listing_list( AFOIDELI_SANCOL_FAMILY, $other, $found['uid'] ) : null;
	$langs = array( $lang );
	if ( null !== $there && ! empty( $there['totals']['collection'] ) ) {
		$langs[] = $other;
	} else {
		$there = null;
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

/**
 * The record a slug names and the languages it is published in; null when it is not a published sanitary collection.
 *
 * @param string $slug A collection's slug.
 * @return array|null [ record, uid, langs ].
 */
function afoideli_sancol_find( $slug ) {
	static $found = array();
	if ( array_key_exists( $slug, $found ) ) {
		return $found[ $slug ];
	}
	$found[ $slug ] = null;
	$posts          = get_posts(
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
	if ( ! is_array( $record ) || AFOIDELI_SANCOL_CATEGORY !== ( $record['category'] ?? null ) || $slug !== ( $record['slug'] ?? null ) ) {
		return null;
	}
	$langs = array();
	foreach ( afoideli_tc_posts( 'afd_collection', '_afd_uid', $uid ) as $post_id ) {
		$lang = get_post_meta( $post_id, '_afd_lang', true );
		if ( in_array( $lang, array( 'el', 'en' ), true ) && ! in_array( $lang, $langs, true ) ) {
			$langs[] = $lang;
		}
	}
	$found[ $slug ] = array(
		'record' => $record,
		'uid'    => $uid,
		'langs'  => $langs,
	);
	return $found[ $slug ];
}

/**
 * The router's filter afoideli_family_route (inc/router.php): a sanitary collection where no family before it answered.
 * A later batch of a sanitary collection that does not exist (past its end, or the first under a second address) is
 * Not found, rather than WordPress's own page.
 *
 * @param array|null $family  What an earlier family answered, or null.
 * @param array      $request afoideli_current_request().
 * @return array|null
 */
function afoideli_sancol_family_route( $family, $request ) {
	if ( null !== $family ) {
		return $family;
	}
	$hit = afoideli_sancol_route( $request );
	if ( null === $hit ) {
		if ( function_exists( 'afoideli_listing_list' ) && preg_match( '#^/collections/([a-z0-9]+(?:-[a-z0-9]+)*)/page/[0-9]+$#', (string) ( $request['key'] ?? '' ), $match ) && null !== afoideli_sancol_find( $match[1] ) ) {
			add_filter( 'request', 'afoideli_tiles_not_found' );
		}
		return null;
	}
	return array_merge( $hit, array( 'page' => 'afoideli_sancol_page' ) );
}
add_filter( 'afoideli_family_route', 'afoideli_sancol_family_route', 10, 2 );

// ------------------------------------------------------------------------------------------------- the page

/**
 * The page record, of the shape of a page of the pack. Null when the frame of the language cannot be read: the router
 * then goes on as before.
 *
 * @param array $hit     afoideli_sancol_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_sancol_page( $hit, $request ) {
	$lang  = $request['lang'];
	$frame = afoideli_pack_page( $lang, '/__frame' );
	if ( null === $frame ) {
		return null;
	}
	$model = afoideli_sancol_model( $hit, $lang );

	ob_start();
	$afoideli_sancol = $model;
	include get_template_directory() . '/views/sanitary-collection.php';
	$main = (string) ob_get_clean();

	return array(
		'key'     => $request['key'],
		'lang'    => $lang,
		'status'  => 200,
		'head'    => afoideli_sancol_head( $model, $frame ),
		'css'     => $frame['css'],
		'pre'     => $frame['pre'],
		'main'    => $main,
		'post'    => $frame['post'],
		'islands' => $model['islands'],
		'family'  => AFOIDELI_SANCOL_FAMILY,
		'query'   => '',
	);
}

/**
 * The site path of a batch of the page's products: the page's own path for the first, then …/page/<n>.
 *
 * @param string $path   The page's path, with /en in front in English.
 * @param int    $number The batch, from 1.
 * @return string
 */
function afoideli_sancol_sequence_path( $path, $number ) {
	return $number <= 1 ? $path : $path . '/page/' . $number;
}

/**
 * A size as the approved design prints it: «cm 53 x 37 x 26 h» → «53 × 37 × 26 cm». The record's numbers and their
 * decimal marks are kept; a value of any other shape is printed as it is.
 *
 * @param string $size A size as the record prints it.
 * @return string
 */
function afoideli_sancol_size( $size ) {
	$size = trim( (string) $size );
	if ( preg_match( '/^cm\s+(\d+(?:[.,]\d+)?(?:\s*[x×]\s*\d+(?:[.,]\d+)?)+)\s*h?$/iu', $size, $match ) ) {
		return implode( ' × ', preg_split( '/\s*[x×]\s*/u', $match[1] ) ) . ' cm';
	}
	return $size;
}

/**
 * Some product cards of the listing tables made ready to print: each with its address, its picture's address, its
 * size as printed, the keys its installation and finish choices are known by, and its finishes' own photographs
 * and codes by choice.
 *
 * @param array  $cards Cards of afoideli_listing_slice().
 * @param string $lang  "el" or "en".
 * @return array
 */
function afoideli_sancol_dress( $cards, $lang ) {
	$prefix = 'en' === $lang ? '/en' : '';
	foreach ( $cards as $at => $card ) {
		$card['path']           = $prefix . '/products/' . $card['slug'];
		$card['picture']        = is_array( $card['picture'] ?? null ) ? $card['picture'] : array();
		$card['picture']['url'] = afoideli_tc_media( $card['picture']['src'] ?? null );
		$card['size_text']      = afoideli_sancol_size( (string) ( $card['size'] ?? '' ) );
		$card['fit_ids']        = array();
		foreach ( (array) ( $card['fits'] ?? array() ) as $fit ) {
			$card['fit_ids'][] = afoideli_listing_choice_id( AFOIDELI_SANCOL_FAMILY, $lang, 'fit', (string) $fit );
		}
		$photos = array();
		foreach ( (array) ( $card['photos'] ?? array() ) as $choice => $photo ) {
			if ( is_array( $photo ) && isset( $photo[0] ) && '' !== (string) $photo[0] ) {
				$photos[ (string) $choice ] = array( afoideli_tc_media( (string) $photo[0] ), (int) ( $photo[1] ?? 0 ), (int) ( $photo[2] ?? 0 ), (string) ( $photo[3] ?? '' ) );
			}
		}
		$card['photo_map'] = $photos;
		$card['ref_map']   = array();
		foreach ( (array) ( $card['refs'] ?? array() ) as $choice => $ref ) {
			$card['ref_map'][ (string) $choice ] = (string) $ref;
		}
		$cards[ $at ] = $card;
	}
	return $cards;
}

/**
 * Prints some dressed cards (views/sanitary-collection-card.php): the one markup of a card, in the first HTML and in
 * every later answer.
 *
 * @param array $cards  afoideli_sancol_dress().
 * @param array $labels afoideli_sancol_labels().
 * @param array $page   collection, brand: what every card of the page names.
 */
function afoideli_sancol_print_cards( $cards, $labels, $page ) {
	foreach ( $cards as $afoideli_sc_card ) {
		$afoideli_sc_l    = $labels;
		$afoideli_sc_page = $page;
		include get_template_directory() . '/views/sanitary-collection-card.php';
	}
}

/**
 * The plugin's filter afoideli_listing_cards_html: the cards the page's script asks for after the first HTML (a
 * selection, the next batch), printed by the same template.
 *
 * @param string|null $html  What an earlier family answered.
 * @param array       $cards The cards.
 * @param array       $args  family, lang, sub, kind, filters, offset, term.
 * @return string|null
 */
function afoideli_sancol_cards_html( $html, $cards, $args ) {
	if ( AFOIDELI_SANCOL_FAMILY !== ( $args['family'] ?? null ) || 'product' !== ( $args['kind'] ?? null ) ) {
		return $html;
	}
	$lang = 'en' === ( $args['lang'] ?? '' ) ? 'en' : 'el';
	ob_start();
	afoideli_sancol_print_cards( afoideli_sancol_dress( $cards, $lang ), afoideli_sancol_labels( $lang ), array( 'sub' => (string) ( $args['sub'] ?? '' ) ) );
	return (string) ob_get_clean();
}
add_filter( 'afoideli_listing_cards_html', 'afoideli_sancol_cards_html', 10, 3 );

/**
 * A picture of the record as the page prints it, or null when it has no file.
 *
 * @param mixed  $picture A record's picture.
 * @param string $lang    "el" or "en".
 * @return array|null url, width, height, alt, caption.
 */
function afoideli_sancol_picture( $picture, $lang ) {
	if ( ! is_array( $picture ) || ! is_string( $picture['src'] ?? null ) || '' === $picture['src'] ) {
		return null;
	}
	return array(
		'url'     => afoideli_tc_media( $picture['src'] ),
		'src'     => $picture['src'],
		'width'   => (int) ( $picture['width'] ?? 0 ),
		'height'  => (int) ( $picture['height'] ?? 0 ),
		'alt'     => afoideli_tc_text( $picture['alt'] ?? '', $lang ),
		'caption' => afoideli_tc_text( $picture['caption'] ?? '', $lang ),
	);
}

/**
 * The room gallery: the collection's own photographs (the hero, the portraits, the wide photograph, the gallery), then
 * the room photographs of its products that the import chose (the mapping's `scenes`: a captioned photograph naming no
 * finish, three at most), each with its caption linking its product. A picture whose file an earlier one showed is
 * left out.
 *
 * @param array  $record The collection's record.
 * @param array  $scenes The collection card's scenes.
 * @param string $lang   "el" or "en".
 * @param array  $labels afoideli_sancol_labels().
 * @return array<int, array> Each: url, width, height, alt, caption, path.
 */
function afoideli_sancol_gallery( $record, $scenes, $lang, $labels ) {
	$media    = is_array( $record['media'] ?? null ) ? $record['media'] : array();
	$pictures = array( $media['hero'] ?? null );
	foreach ( is_array( $media['portraits'] ?? null ) ? $media['portraits'] : array() as $portrait ) {
		$pictures[] = $portrait;
	}
	$pictures[] = $media['wide'] ?? null;
	foreach ( is_array( $media['gallery'] ?? null ) ? $media['gallery'] : array() as $picture ) {
		$pictures[] = $picture;
	}
	$prefix  = 'en' === $lang ? '/en' : '';
	$gallery = array();
	$seen    = array();
	foreach ( $pictures as $picture ) {
		$shown = afoideli_sancol_picture( $picture, $lang );
		if ( null === $shown || isset( $seen[ $shown['src'] ] ) ) {
			continue;
		}
		$seen[ $shown['src'] ] = true;
		$shown['path']         = '';
		if ( '' === $shown['caption'] ) {
			$shown['caption'] = sprintf( $labels['in_context'], (string) $record['name'] );
		}
		$gallery[] = $shown;
	}
	foreach ( $scenes as $scene ) {
		if ( ! is_array( $scene ) || ! is_string( $scene['src'] ?? null ) || isset( $seen[ $scene['src'] ] ) ) {
			continue;
		}
		$seen[ $scene['src'] ] = true;
		$gallery[]             = array(
			'url'     => afoideli_tc_media( $scene['src'] ),
			'src'     => $scene['src'],
			'width'   => (int) ( $scene['width'] ?? 0 ),
			'height'  => (int) ( $scene['height'] ?? 0 ),
			'alt'     => (string) ( $scene['alt'] ?? '' ),
			'caption' => (string) ( $scene['caption'] ?? '' ),
			'path'    => $prefix . '/products/' . (string) ( $scene['slug'] ?? '' ),
		);
	}
	return $gallery;
}

/**
 * The record's key fact whose English label is one of those given, in the page's language, or null.
 *
 * @param array    $record The record.
 * @param string[] $names  English labels, in lower case.
 * @param string   $lang   "el" or "en".
 * @return array|null label, value, at.
 */
function afoideli_sancol_fact( $record, $names, $lang ) {
	foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $at => $fact ) {
		if ( ! is_array( $fact ) ) {
			continue;
		}
		$english = strtolower( trim( afoideli_tc_text( $fact['label'] ?? '', 'en' ) ) );
		$value   = trim( afoideli_tc_text( $fact['value'] ?? '', $lang ) );
		if ( in_array( $english, $names, true ) && '' !== $value ) {
			return array(
				'label' => trim( afoideli_tc_text( $fact['label'] ?? '', $lang ) ),
				'value' => $value,
				'at'    => $at,
			);
		}
	}
	return null;
}

/**
 * Everything the template prints: the record's words and photographs, the page's installation rows and finish
 * palette, and its first batch of products, from the listing tables. No product record is read.
 *
 * @param array  $hit  afoideli_sancol_route().
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_sancol_model( $hit, $lang ) {
	$record     = $hit['record'];
	$labels     = afoideli_sancol_labels( $lang );
	$definition = afoideli_sancol_definition();
	$list       = $hit['list'];
	$uid        = (string) $hit['uid'];
	$prefix     = 'en' === $lang ? '/en' : '';
	$path       = $prefix . '/collections/' . $record['slug'];
	$batch      = afoideli_sancol_batch();
	$number     = (int) $hit['number'];
	$offset     = ( $number - 1 ) * $batch;
	$name       = (string) $record['name'];

	// The collection's own card: its maker, the order of its palette, its products' room photographs.
	$own   = afoideli_listing_card( AFOIDELI_SANCOL_FAMILY, $list, $lang, 'collection', $uid );
	$own   = is_array( $own ) ? $own : array();
	$maker = is_array( $own['brand'] ?? null ) ? $own['brand'] : array(
		'id'   => (string) $record['brand'],
		'name' => (string) $record['brand'],
		'slug' => (string) $record['brand'],
	);
	$brand = array(
		'id'   => (string) $maker['id'],
		'name' => (string) $maker['name'],
		'path' => $prefix . '/brands/' . $maker['slug'],
	);

	// The products: the batch the address asks for.
	$total = (int) ( $list['totals']['product'] ?? 0 );
	$cards = $total > 0 ? afoideli_sancol_dress( afoideli_listing_slice( $definition, $list, 'product', $offset, $batch ), $lang ) : array();

	// The installation rows: each fixture the collection has a product of, with the installations it documents, in the
	// mapping's order; complementary pieces apart.
	$offered = array();
	foreach ( $total > 0 ? afoideli_listing_all_choices( $definition, $list, 'fit', 100 ) : array() as $choice ) {
		if ( $choice['n'] > 0 ) {
			$offered[ (int) $choice['id'] ] = $choice;
		}
	}
	$keys  = array_map( 'strval', (array) ( $definition['facets']['fit']['values'] ?? array() ) );
	$subs  = function_exists( 'afoideli_lscol_fixture_subs' ) ? afoideli_lscol_fixture_subs() : array();
	$base  = $prefix . '/categories/' . AFOIDELI_SANCOL_CATEGORY;
	$rows  = array();
	$extra = null;
	foreach ( $keys as $key ) {
		$id = afoideli_listing_choice_id( AFOIDELI_SANCOL_FAMILY, $lang, 'fit', $key );
		if ( ! isset( $offered[ $id ] ) ) {
			continue;
		}
		$entry = array(
			'key'  => $key,
			'id'   => $id,
			'text' => $offered[ $id ]['text'],
			'n'    => $offered[ $id ]['n'],
		);
		if ( 'extra' === $key ) {
			$extra = $entry;
			continue;
		}
		$fixture = strstr( $key, '-', true );
		if ( false === $fixture ) {
			$entry['browse'] = isset( $subs[ $key ] ) ? $base . '/' . $subs[ $key ] : $base;
			$entry['items']  = array();
			$rows[ $key ]    = $entry;
		} elseif ( isset( $rows[ $fixture ] ) ) {
			$entry['browse']                = $rows[ $fixture ]['browse'];
			$rows[ $fixture ]['items'][] = $entry;
		}
	}

	// The finish palette: the collection's finishes, in its card's order, grouped by material.
	$finishes = array();
	foreach ( $total > 0 ? afoideli_listing_all_choices( $definition, $list, 'finish', 200 ) : array() as $choice ) {
		$finishes[ (int) $choice['id'] ] = $choice;
	}
	$palette = array();
	foreach ( (array) ( $own['palette'] ?? array() ) as $key ) {
		$id = afoideli_listing_choice_id( AFOIDELI_SANCOL_FAMILY, $lang, 'finish', (string) $key );
		if ( ! isset( $finishes[ $id ] ) ) {
			continue;
		}
		$material = strstr( (string) $key, ':', true );
		$material = false === $material ? '' : $material;
		if ( ! isset( $palette[ $material ] ) ) {
			$palette[ $material ] = array(
				'key'     => $material,
				'label'   => $finishes[ $id ]['group'],
				'entries' => array(),
			);
		}
		$palette[ $material ]['entries'][] = array(
			'key'    => (string) $key,
			'id'     => $id,
			'text'   => $finishes[ $id ]['text'],
			'sample' => afoideli_tc_media( '' !== $finishes[ $id ]['sample'] ? $finishes[ $id ]['sample'] : null ),
		);
	}

	$designer = afoideli_sancol_fact( $record, array( 'designer' ), $lang );
	$facts    = array();
	foreach ( is_array( $record['facts'] ?? null ) ? $record['facts'] : array() as $fact ) {
		$text = trim( afoideli_tc_text( $fact, $lang ) );
		if ( '' !== $text ) {
			$facts[] = $text;
		}
	}
	foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $at => $fact ) {
		if ( null !== $designer && $at === $designer['at'] ) {
			continue;
		}
		$label = is_array( $fact ) ? trim( afoideli_tc_text( $fact['label'] ?? '', $lang ) ) : '';
		$value = is_array( $fact ) ? trim( afoideli_tc_text( $fact['value'] ?? '', $lang ) ) : '';
		if ( '' !== $label && '' !== $value ) {
			$facts[] = $label . ' · ' . $value;
		}
	}
	$documents = array();
	foreach ( is_array( $record['downloads'] ?? null ) ? $record['downloads'] : array() as $file ) {
		$label = is_array( $file ) ? trim( afoideli_tc_text( $file['label'] ?? '', $lang ) ) : '';
		if ( '' === $label ) {
			continue;
		}
		$documents[] = array(
			'label' => $label,
			'type'  => is_string( $file['type'] ?? null ) ? $file['type'] : '',
			'url'   => 'available' === ( $file['status'] ?? '' ) && is_string( $file['file'] ?? null ) && '' !== $file['file'] ? afoideli_tc_media( $file['file'] ) : '',
		);
	}

	$model = array(
		'lang'      => $lang,
		'langs'     => $hit['langs'],
		'other'     => $hit['other'],
		'labels'    => $labels,
		'record'    => $record,
		'id'        => $uid,
		'name'      => $name,
		'path'      => $path,
		'here'      => afoideli_sancol_sequence_path( $path, $number ),
		'number'    => $number,
		'batch'     => $batch,
		'shown'     => AFOIDELI_SANCOL_SHOWN,
		'offset'    => $offset,
		'brand'     => $brand,
		'summary'   => afoideli_tc_text( $record['summary'] ?? '', $lang ),
		'intro'     => afoideli_tc_text( $record['intro'] ?? '', $lang ),
		'designer'  => $designer,
		'facts'     => $facts,
		'documents' => $documents,
		'detail'    => afoideli_sancol_picture( $record['media']['card'] ?? null, $lang ),
		'crumbs'    => afoideli_tc_crumbs( $record, $lang, $prefix ),
		'base'      => $base,
		'gallery'   => afoideli_sancol_gallery( $record, (array) ( $own['scenes'] ?? array() ), $lang, $labels ),
		'rows'      => array_values( $rows ),
		'extra'     => $extra,
		'palette'   => array_values( $palette ),
		'cards'     => $cards,
		'total'     => $total,
		'next'      => $offset + count( $cards ) < $total ? afoideli_sancol_sequence_path( $path, $number + 1 ) : '',
		'request'   => 'info',
		'listing'   => array(
			'url'   => rest_url( 'afd/v1/listing/' . AFOIDELI_SANCOL_FAMILY ),
			'build' => (int) $list['build'],
		),
		'showrooms' => $prefix . '/showrooms',
	);

	// The islands the theme's scripts read: the collection's save toggle and the form.
	$first            = array() !== $model['gallery'] ? $model['gallery'][0]['url'] : ( null !== $model['detail'] ? $model['detail']['url'] : null );
	$model['band']    = afoideli_tc_band( $model );
	$model['islands'] = array(
		'SaveToggle'      => array(
			array(
				'variant' => 'secondary',
				'item'    => array(
					'id'    => $uid,
					'kind'  => 'collection',
					'name'  => $name,
					'brand' => $brand['name'],
					'href'  => $path,
					'image' => $first,
				),
			),
		),
		'LiveEnquiryForm' => array( $model['band']['props'] ),
	);
	return $model;
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * The page's title: its name, its maker and the business; a later batch says which it is.
 *
 * @param array $model afoideli_sancol_model().
 * @return string
 */
function afoideli_sancol_title( $model ) {
	$labels = $model['labels'];
	$page   = $model['number'] > 1 ? ' · ' . $labels['products'] . ', ' . sprintf( $labels['page'], $model['number'] ) : '';
	return $model['name'] . ' · ' . $model['brand']['name'] . $page . ' · ' . $labels['business'];
}

/**
 * The page's head, of the shape of a pack page's (inc/head.php prints it): title, description, canonical, the other
 * language, Open Graph, preloads, `noindex` and `ld`. A later batch is its own page, with its own canonical address and
 * title, and the other language's same batch where that language's list is as long (D-103). A collection that is not
 * published (its status, or a flag) is not indexed, and no page is before production.
 *
 * @param array $model afoideli_sancol_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_sancol_head( $model, $frame ) {
	$record      = $model['record'];
	$seo         = is_array( $record['seo'] ?? null ) ? $record['seo'] : array();
	$title       = afoideli_tc_text( $seo['title'] ?? '', $model['lang'] );
	$title       = '' !== $title && 1 === $model['number'] ? $title : afoideli_sancol_title( $model );
	$description = afoideli_tc_text( $seo['description'] ?? '', $model['lang'] );
	if ( '' === $description ) {
		$description = $model['summary'];
	}
	if ( $model['number'] > 1 ) {
		$description = trim( $description . ' ' . $model['labels']['products'] . ', ' . sprintf( $model['labels']['page'], $model['number'] ) . '.' );
	}

	$el    = '/collections/' . $record['slug'];
	$there = is_array( $model['other'] ) ? (int) ( $model['other']['totals']['product'] ?? 0 ) : 0;
	$both  = count( $model['langs'] ) > 1 && ( 1 === $model['number'] || ( $model['number'] - 1 ) * $model['batch'] < $there );
	$paths = array(
		'el' => afoideli_sancol_sequence_path( $el, $model['number'] ),
		'en' => afoideli_sancol_sequence_path( '/en' . $el, $model['number'] ),
	);
	$alternates = $both ? $paths : array( $model['lang'] => $paths[ $model['lang'] ] );
	if ( isset( $alternates['el'] ) && count( $alternates ) > 1 ) {
		$alternates['x-default'] = $alternates['el'];
	}

	$canonical = afoideli_url( $model['here'] );
	$picture   = afoideli_tc_social_picture( $record, $model['lang'] );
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

	// The first photograph of the room is the page's largest picture.
	$preload = is_array( $frame['head']['preload'] ?? null ) ? $frame['head']['preload'] : array();
	if ( array() !== $model['gallery'] ) {
		$preload[] = array(
			'as'            => 'image',
			'href'          => $model['gallery'][0]['url'],
			'fetchpriority' => 'high',
		);
	}

	$published = 'published' === ( $record['status'] ?? '' ) && array() === (array) ( $record['flags'] ?? array() );
	return array(
		'title'       => $title,
		'description' => $description,
		'canonical'   => $model['here'],
		'alternates'  => $alternates,
		'og'          => $og,
		'preload'     => $preload,
		'noindex'     => 'production' !== afoideli_stage() || ! $published,
		'ld'          => afoideli_sancol_structured_data( $model, $description, $canonical, $picture ),
	);
}

/**
 * The structured data: the shared CollectionPage of a collection (its name, its maker, the trail), whose main entity is
 * the list of the products this page shows, each by its name and address and its place in the whole list, with the
 * list's length as `numberOfItems`. Nothing sold: no Product, Offer, price, availability, rating, GTIN or code.
 *
 * @param array      $model       afoideli_sancol_model().
 * @param string     $description The page's description.
 * @param string     $canonical   The page's address.
 * @param array|null $picture     The social picture.
 * @return array
 */
function afoideli_sancol_structured_data( $model, $description, $canonical, $picture ) {
	$ld = afoideli_tc_structured_data( $model, $description, $canonical, $picture );
	if ( array() === $model['cards'] ) {
		return $ld;
	}
	$items = array();
	foreach ( $model['cards'] as $index => $card ) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $model['offset'] + $index + 1,
			'name'     => (string) $card['line'],
			'url'      => afoideli_url( $card['path'] ),
		);
	}
	$ld['@graph'][0]['mainEntity'] = array( '@id' => $canonical . '#products' );
	$ld['@graph'][]                = array(
		'@type'           => 'ItemList',
		'@id'             => $canonical . '#products',
		'name'            => $model['labels']['products'],
		'numberOfItems'   => $model['total'],
		'itemListElement' => $items,
	);
	return $ld;
}

// ------------------------------------------------------------------------------------------------- the request band

/**
 * What a request names when it comes from this family (inc/enquiry/site.php asks this after the tap collection's): a
 * sanitary collection's page, «Ceramica Cielo Itaca», and a product of one, «Ceramica Cielo Itaca wall-hung - rimless»,
 * the words of the pack's answers. A query on the collection's page names nothing; a product's query is left to the
 * pages that answer it.
 *
 * @param string      $greek   The Greek path, without query.
 * @param string|null $query   The query as it came, without "?"; null for none.
 * @param bool        $english Whether the address was the English one.
 * @return array|false|null { key, label }; false when the path is this family's and the query names nothing; null when
 *                          the path is not this family's.
 */
function afoideli_sancol_enquiry_resolve( $greek, $query, $english ) {
	unset( $english );
	if ( ! function_exists( 'afoideli_record' ) ) {
		return null;
	}
	if ( preg_match( '#^/collections/([a-z0-9]+(?:-[a-z0-9]+)*)$#', (string) $greek, $match ) ) {
		$found = afoideli_sancol_find( $match[1] );
		if ( null === $found ) {
			return null;
		}
		if ( null !== $query ) {
			return false;
		}
		return array(
			'key'   => $greek,
			'label' => trim( afoideli_sancol_maker_name( (string) ( $found['record']['brand'] ?? '' ) ) . ' ' . $found['record']['name'] ),
		);
	}
	if ( null === $query && preg_match( '#^/products/([a-z0-9]+(?:-[a-z0-9]+)*)$#', (string) $greek, $match ) ) {
		$posts = get_posts(
			array(
				'post_type'              => 'afd_product',
				'name'                   => $match[1],
				'post_status'            => 'publish',
				'numberposts'            => 1,
				'fields'                 => 'ids',
				'lang'                   => '',
				'no_found_rows'          => true,
				'update_post_term_cache' => false,
			)
		);
		$uid     = array() === $posts ? '' : get_post_meta( (int) $posts[0], '_afd_uid', true );
		$product = is_string( $uid ) && '' !== $uid ? afoideli_record( 'product', $uid ) : null;
		if ( ! is_array( $product ) || $match[1] !== ( $product['slug'] ?? null ) ) {
			return null;
		}
		$parent   = is_string( $product['collection'] ?? null ) ? afoideli_record( 'collection', $product['collection'] ) : null;
		$category = is_string( $product['category'] ?? null ) && '' !== $product['category'] ? $product['category'] : ( is_array( $parent ) ? ( $parent['category'] ?? null ) : null );
		if ( AFOIDELI_SANCOL_CATEGORY !== $category ) {
			return null;
		}
		return array(
			'key'   => $greek,
			'label' => trim( afoideli_sancol_maker_name( (string) ( $product['brand'] ?? '' ) ) . ' ' . (string) ( $product['name'] ?? '' ) ),
		);
	}
	return null;
}

/**
 * A maker's name, from its record, else its id.
 *
 * @param string $id A brand's id.
 * @return string
 */
function afoideli_sancol_maker_name( $id ) {
	$record = '' !== $id ? afoideli_record( 'brand', $id ) : null;
	return is_array( $record ) && is_string( $record['name'] ?? null ) && '' !== $record['name'] ? $record['name'] : $id;
}

// ------------------------------------------------------------------------------------------------- hooks

/**
 * Whether the current page is one of this family.
 *
 * @return bool
 */
function afoideli_sancol_is_current() {
	$page = afoideli_page();
	return is_array( $page ) && AFOIDELI_SANCOL_FAMILY === ( $page['family'] ?? null );
}

/**
 * The family's sheet, after the theme's own, on this family's pages only.
 */
function afoideli_sancol_enqueue() {
	if ( ! afoideli_sancol_is_current() ) {
		return;
	}
	$file = 'assets/css/sanitary-collection.css';
	wp_enqueue_style( 'afoideli-sanitary-collection', get_template_directory_uri() . '/' . $file, array( 'afoideli-menu' ), afoideli_asset_version( $file ) );
}
add_action( 'wp_enqueue_scripts', 'afoideli_sancol_enqueue', 21 );

/**
 * The family's scripts, after the theme's own, on this family's pages only (inc/enqueue.php, afoideli_page_scripts):
 * the shared listing client, then the family's own script.
 *
 * @param string[]   $files  Paths relative to the theme.
 * @param array|null $record The page record.
 * @return string[]
 */
function afoideli_sancol_scripts( $files, $record ) {
	if ( is_array( $record ) && AFOIDELI_SANCOL_FAMILY === ( $record['family'] ?? null ) ) {
		if ( ! in_array( 'assets/js/catalogue-listing.js', $files, true ) ) {
			$files[] = 'assets/js/catalogue-listing.js';
		}
		$files[] = 'assets/js/sanitary-collection.js';
	}
	return $files;
}
add_filter( 'afoideli_page_scripts', 'afoideli_sancol_scripts', 10, 2 );
