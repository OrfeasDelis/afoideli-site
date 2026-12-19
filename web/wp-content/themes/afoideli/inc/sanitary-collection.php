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
 * What each picture of the page asks for (D-121): the `sizes` of each slot, what the sheet draws it at for each width of
 * the screen, measured in Chrome from 320 to 1920 px on ceramica-cielo-enjoy (docs/locks/sanitary-collection.md,
 * part 4). The gallery's is the head's preload's too.
 *
 * @return array<string, string>
 */
function afoideli_sancol_sizes() {
	return array(
		'gallery' => '(max-width: 760px) calc(100vw - 36px), (max-width: 1050px) calc(37.9vw + 1px), (max-width: 1556px) calc(37.8vw + 2px), 590px',
		'chip'    => '48px',
		'card'    => '(max-width: 760px) calc(50vw - 23px), (max-width: 1050px) 46.4vw, (max-width: 1560px) calc(22.4vw + 1px), 350px',
	);
}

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
	$definition = afoideli_family_definition( AFOIDELI_SANCOL_FAMILY );
	foreach ( array( 'installation' => 'fit', 'finish' => 'finish', 'set' => 'set', 'maker' => 'maker' ) as $key => $facet ) {
		if ( isset( $definition['facets'][ $facet ]['label'][ 'en' === $lang ? 'en' : 'el' ] ) ) {
			$labels[ $key ] = (string) $definition['facets'][ $facet ]['label'][ 'en' === $lang ? 'en' : 'el' ];
		}
	}
	$labels['pending'] = afoideli_word( $lang, 'ds.imagePending', $labels['pending'] );
	return $labels;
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
	if ( $number > 1 && ( $number - 1 ) * afoideli_family_batch( AFOIDELI_SANCOL_FAMILY ) >= (int) ( $list['totals']['product'] ?? 0 ) ) {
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
	return afoideli_family_find( 'collection', $slug, 'afoideli_sancol_is_family' );
}

/**
 * Whether a collection record is drawn by this family: its `category` is `sanitary`.
 *
 * @param array $record A collection record.
 * @return bool
 */
function afoideli_sancol_is_family( $record ) {
	return AFOIDELI_SANCOL_CATEGORY === ( $record['category'] ?? null );
}

afoideli_family_register(
	AFOIDELI_SANCOL_FAMILY,
	array(
		'route'   => 'afoideli_sancol_route',
		'page'    => 'afoideli_sancol_page',
		// A page of a sequence that does not exist (past its end, or the first page under a second address) is Not found.
		'missing' => static function ( $request ) {
			return function_exists( 'afoideli_listing_list' ) && preg_match( '#^/collections/([a-z0-9]+(?:-[a-z0-9]+)*)/page/[0-9]+$#', (string) ( $request['key'] ?? '' ), $match ) && null !== afoideli_sancol_find( $match[1] );
		},
		'listing' => true,
		'cards'   => 'afoideli_sancol_cards_html',
	)
);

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
	return afoideli_family_page(
		AFOIDELI_SANCOL_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit ) {
			$model = afoideli_sancol_model( $hit, $lang );
			return array(
				'main'    => afoideli_family_view( 'sanitary-collection', array( 'afoideli_sancol' => $model ) ),
				'head'    => afoideli_sancol_head( $model, $frame ),
				'islands' => (object) $model['islands'],
				'query'   => '',
			);
		}
	);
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
		if ( $card['line'] === $card['name'] ) {
			$card['line'] = afoideli_sanitary_card_title( $card['name'], $card['type'], $card['set_name'], $lang );
		}
		$card['path']           = $prefix . '/products/' . $card['slug'];
		$card['picture']        = is_array( $card['picture'] ?? null ) ? $card['picture'] : array();
		$card['picture']['url'] = afoideli_family_media( $card['picture']['src'] ?? null );
		$card['size_text']      = afoideli_sancol_size( (string) ( $card['size'] ?? '' ) );
		$card['fit_ids']        = array();
		foreach ( (array) ( $card['fits'] ?? array() ) as $fit ) {
			$card['fit_ids'][] = afoideli_listing_choice_id( AFOIDELI_SANCOL_FAMILY, $lang, 'fit', (string) $fit );
		}
		$photos = array();
		foreach ( (array) ( $card['photos'] ?? array() ) as $choice => $photo ) {
			if ( is_array( $photo ) && isset( $photo[0] ) && '' !== (string) $photo[0] ) {
				$url                        = afoideli_family_media( (string) $photo[0] );
				$photos[ (string) $choice ] = array( $url, (int) ( $photo[1] ?? 0 ), (int) ( $photo[2] ?? 0 ), (string) ( $photo[3] ?? '' ), afoideli_family_srcset( $url, (int) ( $photo[1] ?? 0 ) ) );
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
	if ( 'product' !== ( $args['kind'] ?? null ) ) {
		return $html;
	}
	$lang = 'en' === ( $args['lang'] ?? '' ) ? 'en' : 'el';
	ob_start();
	afoideli_sancol_print_cards( afoideli_sancol_dress( $cards, $lang ), afoideli_sancol_labels( $lang ), array( 'sub' => (string) ( $args['sub'] ?? '' ) ) );
	return (string) ob_get_clean();
}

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
		'url'     => afoideli_family_media( $picture['src'] ),
		'src'     => $picture['src'],
		'width'   => (int) ( $picture['width'] ?? 0 ),
		'height'  => (int) ( $picture['height'] ?? 0 ),
		'alt'     => afoideli_family_text( $picture['alt'] ?? '', $lang ),
		'caption' => afoideli_family_text( $picture['caption'] ?? '', $lang ),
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
			'url'     => afoideli_family_media( $scene['src'] ),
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
		$english = strtolower( trim( afoideli_family_text( $fact['label'] ?? '', 'en' ) ) );
		$value   = trim( afoideli_family_text( $fact['value'] ?? '', $lang ) );
		if ( in_array( $english, $names, true ) && '' !== $value ) {
			return array(
				'label' => trim( afoideli_family_text( $fact['label'] ?? '', $lang ) ),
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
	$definition = afoideli_family_definition( AFOIDELI_SANCOL_FAMILY );
	$list       = $hit['list'];
	$uid        = (string) $hit['uid'];
	$prefix     = 'en' === $lang ? '/en' : '';
	$path       = $prefix . '/collections/' . $record['slug'];
	$batch      = afoideli_family_batch( AFOIDELI_SANCOL_FAMILY );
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
			'sample' => afoideli_family_media( '' !== $finishes[ $id ]['sample'] ? $finishes[ $id ]['sample'] : null ),
		);
	}

	$designer = afoideli_sancol_fact( $record, array( 'designer' ), $lang );
	$facts    = array();
	foreach ( is_array( $record['facts'] ?? null ) ? $record['facts'] : array() as $fact ) {
		$text = trim( afoideli_family_text( $fact, $lang ) );
		if ( '' !== $text ) {
			$facts[] = $text;
		}
	}
	foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $at => $fact ) {
		if ( null !== $designer && $at === $designer['at'] ) {
			continue;
		}
		$label = is_array( $fact ) ? trim( afoideli_family_text( $fact['label'] ?? '', $lang ) ) : '';
		$value = is_array( $fact ) ? trim( afoideli_family_text( $fact['value'] ?? '', $lang ) ) : '';
		if ( '' !== $label && '' !== $value ) {
			$facts[] = $label . ' · ' . $value;
		}
	}
	$documents = array();
	foreach ( is_array( $record['downloads'] ?? null ) ? $record['downloads'] : array() as $file ) {
		$label = is_array( $file ) ? trim( afoideli_family_text( $file['label'] ?? '', $lang ) ) : '';
		if ( '' === $label ) {
			continue;
		}
		$documents[] = array(
			'label' => $label,
			'type'  => is_string( $file['type'] ?? null ) ? $file['type'] : '',
			'url'   => 'available' === ( $file['status'] ?? '' ) && is_string( $file['file'] ?? null ) && '' !== $file['file'] ? afoideli_family_media( $file['file'] ) : '',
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
		'here'      => afoideli_family_sequence_path( $path, 'collection', $number ),
		'number'    => $number,
		'batch'     => $batch,
		'shown'     => AFOIDELI_SANCOL_SHOWN,
		'offset'    => $offset,
		'brand'     => $brand,
		'summary'   => afoideli_family_text( $record['summary'] ?? '', $lang ),
		'intro'     => afoideli_family_text( $record['intro'] ?? '', $lang ),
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
		'next'      => $offset + count( $cards ) < $total ? afoideli_family_sequence_path( $path, 'collection', $number + 1 ) : '',
		'request'   => 'info',
		'listing'   => array(
			'url'   => rest_url( 'afd/v1/listing/' . AFOIDELI_SANCOL_FAMILY ),
			'build' => (int) $list['build'],
		),
		'showrooms' => $prefix . '/showrooms',
	);

	// The islands the theme's scripts read: the collection's save toggle and the form.
	$first            = array() !== $model['gallery'] ? $model['gallery'][0]['url'] : ( null !== $model['detail'] ? $model['detail']['url'] : null );
	$model['band']    = afoideli_family_band( $model );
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
	$title       = afoideli_family_seo( $record, 'title', $model['lang'] );
	$title       = '' !== $title && 1 === $model['number'] ? $title : afoideli_sancol_title( $model );
	$description = afoideli_family_seo( $record, 'description', $model['lang'] );
	if ( '' === $description ) {
		$description = $model['summary'];
	}
	if ( $model['number'] > 1 ) {
		$description = trim( $description . ' ' . $model['labels']['products'] . ', ' . sprintf( $model['labels']['page'], $model['number'] ) . '.' );
	}

	$el = '/collections/' . $record['slug'];
	return afoideli_family_head(
		$frame,
		array(
			'title'       => $title,
			'description' => $description,
			'path'        => $model['here'],
			'alternates'  => afoideli_family_alternates(
				array(
					'el' => afoideli_family_sequence_path( $el, 'collection', $model['number'] ),
					'en' => afoideli_family_sequence_path( '/en' . $el, 'collection', $model['number'] ),
				),
				afoideli_family_sequence_langs( $model, 'product' )
			),
			'picture'     => afoideli_family_social_picture( $record, $model['lang'] ),
			// The first photograph of the room is the page's largest picture.
			'preload'       => array() !== $model['gallery'] ? $model['gallery'][0]['url'] : null,
			'preload_width' => array() !== $model['gallery'] ? $model['gallery'][0]['width'] : 0,
			'preload_sizes' => afoideli_sancol_sizes()['gallery'],
			'priority'    => true,
			'hidden'      => ! afoideli_family_published( $record ),
			'ld'          => static function ( $description, $canonical, $picture ) use ( $model ) {
				return afoideli_sancol_structured_data( $model, $description, $canonical, $picture );
			},
		)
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
	$ld = afoideli_family_collection_ld( $model, $description, $canonical, $picture );
	if ( array() === $model['cards'] ) {
		return $ld;
	}
	$entries = array();
	foreach ( $model['cards'] as $card ) {
		$entries[] = array(
			'name' => (string) $card['line'],
			'path' => $card['path'],
		);
	}
	$ld['@graph'][0]['mainEntity'] = array( '@id' => $canonical . '#products' );
	$ld['@graph'][]                = array(
		'@type'           => 'ItemList',
		'@id'             => $canonical . '#products',
		'name'            => $model['labels']['products'],
		'numberOfItems'   => $model['total'],
		'itemListElement' => afoideli_family_list_items( $entries, $model['offset'] ),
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
