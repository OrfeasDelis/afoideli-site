<?php
/**
 * The sanitary product page (docs/design/pages/SANITARY_PRODUCT.md, docs/locks/sanitary-product.md, D-111, D-222): every
 * product whose record has `category: sanitary` (or, without a category of its own, whose collection has), drawn from
 * its record at /products/<slug> and /en/products/<slug>, and printed by views/pack-page.php like a page of the pack, in
 * the frame of the language's /__frame. The look is the owner's reference of 24 December 2026, shared with the category
 * and the collection (inc/sanitary-shared.php). The page follows its record: no finish, one, several, several parts, sizes
 * or none, one photograph or many, optional pieces, files; what the record lacks leaves no heading and no control.
 *
 * A piece whose finishes belong to more than one part (a washbasin and its cabinet) is chosen part by part: each part
 * has its own palette and its own key in the address (`?bas=`, `?cab=`, `?tow=`). A piece of one part has `?fin=`. A
 * separately sold piece the maker names as fitting this one (`options`) is `?opt=<product id>`, its finish `?opf=`: it is
 * a product of its own, asked for and saved on its own line, never part of this piece's id.
 *
 * What the page reads (D-103): the product's own record; its collection, maker and designer from the cards the listing
 * tables hold (the sanitary collection's and the sanitary category's mappings); the pieces that go with it and its
 * optional pieces from the same cards; and the request band's two showrooms. No other record is read where the tables
 * hold the cards.
 *
 * A photograph is tied to a finish only where the record says so (`finishes[].image`); a photograph of a pair names one
 * finish of the other part in its caption as well (Itaca 128's «Avena / Rovere sbiancato»). A choice without evidence for
 * every part is shown on Afoi Deli's tracing where an approved one exists (`preview`), labelled as an illustration, else
 * on the original photograph, labelled as a reference, with the maker's own samples beside it.
 *
 * It is built on the shared base (inc/family.php, D-115). Nothing here writes to the database. A template names no record.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as its lock's. */
const AFOIDELI_SANPROD_FAMILY = 'sanitary-product';

/** The category of its products: an id of content/taxonomy/categories.json. */
const AFOIDELI_SANPROD_CATEGORY = 'sanitary';

/** The key each part's choice has in the address: three letters at most, as the request band's rules allow. */
const AFOIDELI_SANPROD_KEYS = array(
	'basin'      => 'bas',
	'cabinet'    => 'cab',
	'towel-rail' => 'tow',
);

/** The address's keys of an optional piece and of its finish. */
const AFOIDELI_SANPROD_OPTION        = 'opt';
const AFOIDELI_SANPROD_OPTION_FINISH = 'opf';

/** What a request for drawings, certificates and other data is called in its address (`?doc=`), beside a file's own key. */
const AFOIDELI_SANPROD_OTHER_DATA = 'more';

/** The most photographs of the collection the page shows. */
const AFOIDELI_SANPROD_ROOMS = 8;

/** The listing families whose cards the page reads. */
const AFOIDELI_SANPROD_SET_FAMILY = 'sanitary-collection';
const AFOIDELI_SANPROD_CAT_FAMILY = 'sanitary-category';

/**
 * What each picture of the page asks for (D-121): the `sizes` of each slot, what the sheet draws it at.
 *
 * @return array<string, string>
 */
function afoideli_sanprod_sizes() {
	return array(
		'stage' => '(max-width: 760px) 100vw, (max-width: 1050px) 47vw, 50vw',
		'thumb' => '66px',
		'room'  => '(max-width: 760px) 71vw, (max-width: 1050px) 42vw, 30vw',
		'tile'  => '(max-width: 760px) 44vw, 260px',
	);
}

/**
 * The page's words, beside those the three sanitary pages share (afoideli_sanware_labels()). A word the page shows from
 * a record is the record's.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_sanprod_labels( $lang ) {
	$el = array(
		'room'            => 'Χώρος',
		'product'         => 'Προϊόν',
		'try'             => 'Δοκιμή',
		'views'           => 'Προβολή',
		'in_context'      => 'Στον χώρο',
		'front'           => 'Όψη προϊόντος',
		'reference'       => 'Ενδεικτική φωτογραφία',
		'illustrative'    => 'Ενδεικτική απεικόνιση',
		'code'            => 'Κωδικός',
		'design'          => 'Σχεδιασμός',
		'finish'          => 'Φινίρισμα',
		'choose'          => 'Επιλέξτε',
		'undecided'       => 'Χωρίς επιλογή',
		'not_found'       => 'Κάποια επιλογή του συνδέσμου δεν βρέθηκε. Ελέγξτε τις επιλογές σας.',
		'apply'           => 'Εφαρμογή επιλογών',
		'basin'           => 'Νιπτήρας',
		'cabinet'         => 'Έπιπλο',
		'towel-rail'      => 'Πετσετοκρεμάστρα',
		'certainty'       => 'Επιβεβαιώνουμε τον συνδυασμό με το εργοστάσιο.',
		'dimensions'      => 'Διαστάσεις',
		'alternatives'    => 'Άλλες διαστάσεις και τοποθετήσεις',
		'details'         => 'Λεπτομέρειες',
		'seat'            => 'Προαιρετικό κάθισμα',
		'pieces'          => 'Προαιρετικά εξαρτήματα',
		'separate'        => 'Προστίθεται στο αίτημα ως ξεχωριστό προϊόν.',
		'no_seat'         => 'Χωρίς κάθισμα',
		'keep'            => 'Αποθήκευση',
		'files'           => 'Αρχεία και πιστοποιήσεις',
		'request'         => 'Αίτημα',
		'requested'       => 'Στο αίτημα',
		'download'        => 'Λήψη',
		'other_data'      => 'Σχέδια, πιστοποιητικά και άλλα στοιχεία',
		'enquire'         => 'Ρωτήστε μας',
		'rooms'           => 'Η συλλογή στον χώρο',
		'from_collection' => 'Από τη συλλογή %s',
		'view_collection' => 'Όλη η συλλογή',
		'business'        => 'Αφοί Δελή',
	);
	$en = array(
		'room'            => 'Room',
		'product'         => 'Product',
		'try'             => 'Try finishes',
		'views'           => 'View',
		'in_context'      => 'In context',
		'front'           => 'Product view',
		'reference'       => 'Reference photograph',
		'illustrative'    => 'Illustrative preview',
		'code'            => 'Code',
		'design'          => 'Design',
		'finish'          => 'Finish',
		'choose'          => 'Choose',
		'undecided'       => 'Undecided',
		'not_found'       => 'A choice in the link was not found. Please check your selection.',
		'apply'           => 'Apply choices',
		'basin'           => 'Washbasin',
		'cabinet'         => 'Cabinet',
		'towel-rail'      => 'Towel rail',
		'certainty'       => 'We confirm the combination with the manufacturer.',
		'dimensions'      => 'Dimensions',
		'alternatives'    => 'Other sizes and mountings',
		'details'         => 'Details',
		'seat'            => 'Optional seat',
		'pieces'          => 'Optional pieces',
		'separate'        => 'Added to the enquiry as a separate product.',
		'no_seat'         => 'No seat',
		'keep'            => 'Save',
		'files'           => 'Files and certificates',
		'request'         => 'Request',
		'requested'       => 'In your enquiry',
		'download'        => 'Download',
		'other_data'      => 'Drawings, certificates and other data',
		'enquire'         => 'Enquire',
		'rooms'           => 'The collection in rooms',
		'from_collection' => 'From the collection %s',
		'view_collection' => 'View collection',
		'business'        => 'Afoi Deli',
	);
	return array_merge( afoideli_sanware_labels( $lang ), 'en' === $lang ? $en : $el );
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * Whether a record is one of this family's: a product of the sanitary category, its own or its collection's.
 *
 * @param mixed $record A record.
 * @return bool
 */
function afoideli_sanprod_is_family( $record ) {
	return AFOIDELI_SANPROD_CATEGORY === afoideli_family_product_category( $record );
}

/**
 * The sanitary product a request asks for, or null: /products/<slug>, a published product of the category, in the
 * request's language.
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ record, uid, langs ].
 */
function afoideli_sanprod_route( $request ) {
	return afoideli_family_record_route( $request, 'product', 'afoideli_sanprod_is_family', '[a-z0-9]+(?:-[a-z0-9]+)*' );
}

afoideli_family_register(
	AFOIDELI_SANPROD_FAMILY,
	array(
		'route' => 'afoideli_sanprod_route',
		'page'  => 'afoideli_sanprod_page',
		'keep'  => '',
		'after' => 'sanitary',
	)
);

/**
 * The record a slug names and the languages it is published in; null when it is not a published sanitary product.
 *
 * @param string $slug A product's slug.
 * @return array|null [ record, uid, langs ].
 */
function afoideli_sanprod_find( $slug ) {
	return afoideli_family_find( 'product', $slug, 'afoideli_sanprod_is_family' );
}

/**
 * Every value of each of the page's keys in the address as it came (a key given twice is two values; an array value,
 * `fin[]=…`, is an unknown one). Read only to be compared with the record's finish ids.
 *
 * @return array<string, string[]> Key → values, for the keys present.
 */
function afoideli_sanprod_query() {
	return afoideli_family_query( array_merge( array( 'fin', 'sel', AFOIDELI_SANPROD_OPTION, AFOIDELI_SANPROD_OPTION_FINISH ), array_values( AFOIDELI_SANPROD_KEYS ) ), true );
}

// ------------------------------------------------------------------------------------------------- the page

/**
 * The page record, of the shape of a page of the pack. Null when the frame of the language cannot be read: the router
 * then goes on as before.
 *
 * @param array $hit     afoideli_sanprod_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_sanprod_page( $hit, $request ) {
	return afoideli_family_page(
		AFOIDELI_SANPROD_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit ) {
			$model = afoideli_sanprod_model( $hit, $lang, afoideli_sanprod_query() );
			return array(
				'main'    => afoideli_family_view( 'sanitary-product', array( 'afoideli_sanprod' => $model ) ),
				'head'    => afoideli_sanprod_head( $model, $frame ),
				'islands' => (object) $model['islands'],
				'query'   => $model['selection_query'],
			);
		}
	);
}

/**
 * The cards of the listing tables the page reads, once per request: a family's list and one of its cards.
 *
 * @param string $family A listing family.
 * @param string $lang   "el" or "en".
 * @param string $sub    The list: a collection's id for the collection family, "" for the category.
 * @param string $kind   "collection" or "product".
 * @param string $uid    The record's id.
 * @return array|null
 */
function afoideli_sanprod_card( $family, $lang, $sub, $kind, $uid ) {
	static $cards = array();
	if ( ! function_exists( 'afoideli_listing_list' ) || '' === $uid ) {
		return null;
	}
	$key = implode( "\0", array( $family, $lang, $sub, $kind, $uid ) );
	if ( ! array_key_exists( $key, $cards ) ) {
		$list          = afoideli_listing_list( $family, $lang, $sub );
		$card          = null === $list ? null : afoideli_listing_card( $family, $list, $lang, $kind, $uid );
		$cards[ $key ] = is_array( $card ) ? $card : null;
	}
	return $cards[ $key ];
}

/**
 * A picture of the record as the page prints it, or null when it has no file.
 *
 * @param mixed  $picture An ImageRef.
 * @param string $lang    "el" or "en".
 * @return array|null src, url, width, height, alt, caption, position.
 */
function afoideli_sanprod_picture( $picture, $lang ) {
	if ( ! is_array( $picture ) || ! is_string( $picture['src'] ?? null ) || '' === $picture['src'] ) {
		return null;
	}
	return array(
		'src'      => $picture['src'],
		'url'      => afoideli_family_media( $picture['src'] ),
		'width'    => (int) ( $picture['width'] ?? 0 ),
		'height'   => (int) ( $picture['height'] ?? 0 ),
		'alt'      => afoideli_family_text( $picture['alt'] ?? '', $lang ),
		'caption'  => afoideli_family_text( $picture['caption'] ?? '', $lang ),
		'position' => is_string( $picture['position'] ?? null ) && preg_match( '/^[a-z0-9.%\s-]+$/i', $picture['position'] ) ? $picture['position'] : '',
	);
}

/**
 * The part of the piece a finish belongs to, from its material (the heading its maker prints over it): the ceramic is
 * the basin's, lacquer and wood the cabinet's, a towel rail's metal its own.
 *
 * @param string $material afoideli_lscol_material().
 * @return string A key of AFOIDELI_SANPROD_KEYS.
 */
function afoideli_sanprod_part_of( $material ) {
	if ( 'towel-rail' === $material ) {
		return 'towel-rail';
	}
	return in_array( $material, array( 'lacquer', 'wood' ), true ) ? 'cabinet' : 'basin';
}

/**
 * A finish's material: the sanitary collection's rule where the plugin is loaded, else the piece's ceramic.
 *
 * @param array $finish A finish of a record.
 * @return string
 */
function afoideli_sanprod_material( $finish ) {
	if ( function_exists( 'afoideli_listing_family' ) ) {
		afoideli_listing_family( AFOIDELI_SANPROD_SET_FAMILY );
	}
	return function_exists( 'afoideli_lscol_material' ) ? afoideli_lscol_material( $finish ) : 'ceramic';
}

/**
 * The record's finishes as the page shows them: each with its id, name, round sample, the heading its maker prints over
 * it, its material and part, its own code (a note that is one code, as Flaminia prints them) and its own photograph's
 * place in the gallery. An article sold separately is not a finish.
 *
 * @param array  $record The product's record.
 * @param string $lang   "el" or "en".
 * @return array<int, array>
 */
function afoideli_sanprod_finishes( $record, $lang ) {
	$finishes = array();
	$count    = count( is_array( $record['gallery'] ?? null ) ? $record['gallery'] : array() );
	foreach ( is_array( $record['finishes'] ?? null ) ? $record['finishes'] : array() as $finish ) {
		if ( ! is_array( $finish ) || ! is_string( $finish['id'] ?? null ) || '' === $finish['id'] || true === ( $finish['separate'] ?? null ) ) {
			continue;
		}
		$name = trim( afoideli_family_text( $finish['name'] ?? '', $lang ) );
		if ( '' === $name ) {
			$name = trim( afoideli_family_text( $finish['name'] ?? '', 'en' ) );
		}
		if ( '' === $name ) {
			continue;
		}
		$note     = trim( afoideli_family_text( $finish['note'] ?? '', $lang ) );
		$material = afoideli_sanprod_material( $finish );
		$image    = $finish['image'] ?? null;
		$finishes[] = array(
			'id'       => $finish['id'],
			'name'     => $name,
			'english'  => trim( afoideli_family_text( $finish['name'] ?? '', 'en' ) ),
			'swatch'   => is_string( $finish['swatch'] ?? null ) && '' !== $finish['swatch'] ? $finish['swatch'] : '',
			'sample'   => is_string( $finish['swatch'] ?? null ) && '' !== $finish['swatch'] ? afoideli_family_media( $finish['swatch'] ) : '',
			'group'    => trim( afoideli_family_text( $finish['group'] ?? '', $lang ) ),
			'material' => $material,
			'part'     => afoideli_sanprod_part_of( $material ),
			'code'     => '' !== $note && preg_match( '/^[A-Za-z0-9][A-Za-z0-9.\-]*$/', $note ) ? rtrim( $note, '.' ) : '',
			'image'    => is_int( $image ) && $image >= 0 && $image < $count ? $image : null,
		);
	}
	return $finishes;
}

/**
 * Whether a caption names a finish: its English name, as whole words, in the caption's English.
 *
 * @param string $caption A caption in English.
 * @param array  $finish  An entry of afoideli_sanprod_finishes().
 * @return bool
 */
function afoideli_sanprod_names( $caption, $finish ) {
	$name = trim( (string) $finish['english'] );
	return '' !== $name && '' !== $caption && 1 === preg_match( '/(?<![\p{L}\p{N}])' . preg_quote( $name, '/' ) . '(?![\p{L}\p{N}])/iu', $caption );
}

/**
 * What each picture of the gallery shows, by its place: the finishes the record ties to it, and, for a piece of several
 * parts, the one finish of each other part its caption names besides the tied finish's own words, where exactly one
 * does. A picture that holds one finish of every part is a photographed pair: Itaca 128's «Avena / Rovere sbiancato»
 * is; its «Arenaria», tied to the ceramic, is not, though a lacquer bears that name too.
 *
 * @param array $record   The product's record.
 * @param array $finishes afoideli_sanprod_finishes().
 * @param array $parts    The parts of the piece, in order.
 * @return array<int, array<string, string>> Place → part → finish id.
 */
function afoideli_sanprod_shown( $record, $finishes, $parts ) {
	$shown = array();
	foreach ( $finishes as $finish ) {
		if ( null !== $finish['image'] && ! isset( $shown[ $finish['image'] ][ $finish['part'] ] ) ) {
			$shown[ $finish['image'] ][ $finish['part'] ] = $finish['id'];
		}
	}
	if ( count( $parts ) < 2 ) {
		return $shown;
	}
	$by_id = array();
	foreach ( $finishes as $finish ) {
		$by_id[ $finish['id'] ] = $finish;
	}
	foreach ( $shown as $at => $tied ) {
		$caption = trim( afoideli_family_text( $record['gallery'][ $at ]['caption'] ?? '', 'en' ) . ' ' . afoideli_family_text( $record['gallery'][ $at ]['alt'] ?? '', 'en' ) );
		// The tied finishes' own words are theirs: «Arenaria» names the ceramic it is tied to, not a lacquer of that name.
		foreach ( $tied as $id ) {
			$name = trim( (string) ( $by_id[ $id ]['english'] ?? '' ) );
			if ( '' !== $name ) {
				$caption = (string) preg_replace( '/(?<![\p{L}\p{N}])' . preg_quote( $name, '/' ) . '(?![\p{L}\p{N}])/iu', ' ', $caption );
			}
		}
		foreach ( $parts as $part ) {
			if ( isset( $tied[ $part ] ) ) {
				continue;
			}
			$named = array();
			foreach ( $finishes as $finish ) {
				if ( $part === $finish['part'] && afoideli_sanprod_names( $caption, $finish ) ) {
					$named[] = $finish['id'];
				}
			}
			if ( 1 === count( $named ) ) {
				$shown[ $at ][ $part ] = $named[0];
			}
		}
		// In the parts' order, so that a pair reads «Avena / Rovere sbiancato».
		$ordered = array();
		foreach ( $parts as $part ) {
			if ( isset( $shown[ $at ][ $part ] ) ) {
				$ordered[ $part ] = $shown[ $at ][ $part ];
			}
		}
		$shown[ $at ] = $ordered;
	}
	return $shown;
}

/**
 * The palettes: one for a piece of one part (its maker's groups, in the record's order), one for each part of a piece
 * of several (each part's materials as its groups). Each with its key in the address.
 *
 * @param array  $finishes afoideli_sanprod_finishes().
 * @param array  $parts    The parts of the piece, in order.
 * @param array  $record   The product's record.
 * @param string $lang     "el" or "en".
 * @param array  $labels   afoideli_sanprod_labels().
 * @return array<int, array> Each: part, key, title, count, groups (name, entries).
 */
function afoideli_sanprod_palettes( $finishes, $parts, $record, $lang, $labels ) {
	$words     = function_exists( 'afoideli_lscol_words' ) ? afoideli_lscol_words() : array( 'materials' => array() );
	$palettes  = array();
	$parted    = count( $parts ) > 1;
	foreach ( $parted ? $parts : array( '' ) as $part ) {
		$groups = array();
		$count  = 0;
		foreach ( $finishes as $finish ) {
			if ( $parted && $part !== $finish['part'] ) {
				continue;
			}
			$name = $parted ? (string) ( $words['materials'][ $finish['material'] ][ $lang ] ?? $finish['group'] ) : $finish['group'];
			$key  = $parted ? $finish['material'] : $finish['group'];
			if ( ! isset( $groups[ $key ] ) ) {
				$groups[ $key ] = array(
					'name'    => $name,
					'entries' => array(),
				);
			}
			$groups[ $key ]['entries'][] = $finish;
			++$count;
		}
		$title = $labels['finish'];
		if ( $parted ) {
			// The ceramic part is the washbasin where the piece is one; else it is named by its material.
			$kind  = (string) ( $record['kind'] ?? '' );
			$title = 'basin' === $part && ! in_array( $kind, array( 'basin', 'vanity' ), true ) ? (string) ( $words['materials']['ceramic'][ $lang ] ?? $labels['basin'] ) : $labels[ $part ];
		}
		// A heading tells materials apart: a cabinet's lacquer and wood. A palette of one material needs none.
		$materials = array();
		foreach ( $groups as $group ) {
			foreach ( $group['entries'] as $finish ) {
				$materials[ $finish['material'] ] = true;
			}
		}
		if ( count( $materials ) < 2 ) {
			foreach ( array_keys( $groups ) as $key ) {
				$groups[ $key ]['name'] = '';
			}
		}
		$palettes[] = array(
			'part'   => $part,
			'key'    => $parted ? AFOIDELI_SANPROD_KEYS[ $part ] : 'fin',
			'title'  => $title,
			'count'  => $count,
			'groups' => array_values( $groups ),
		);
	}
	return $palettes;
}

/**
 * The opening selection, part by part: the address's, where it names exactly one finish of the part; else the
 * gallery's first photographed pair (or a piece of one part's first finish with its own photograph); else the first
 * finish with its own photograph; else the first. `sel=part` leaves every part the address does not name open. A part of
 * one finish has nothing to choose. Whether the address asked for something the page does not hold.
 *
 * @param array $palettes afoideli_sanprod_palettes().
 * @param array $shown    afoideli_sanprod_shown().
 * @param array $asked    afoideli_sanprod_query().
 * @return array{0: array<string, string>, 1: bool} [ part → finish id, unknown ].
 */
function afoideli_sanprod_selection( $palettes, $shown, $asked ) {
	$chosen  = array();
	$parts   = array();
	$keys    = array();
	foreach ( $palettes as $palette ) {
		$parts[] = $palette['part'];
		$keys[]  = $palette['key'];
	}
	$partial = count( $palettes ) > 1 && in_array( 'part', (array) ( $asked['sel'] ?? array() ), true );
	// An obsolete key (one of another kind of piece), a repeated or an array value is said, never silently dropped.
	$unknown = array() !== array_diff( array_intersect( array_keys( $asked ), array_merge( array( 'fin' ), array_values( AFOIDELI_SANPROD_KEYS ) ) ), $keys )
		|| ( isset( $asked['sel'] ) && array( 'part' ) !== $asked['sel'] )
		|| ( $partial && array() === array_intersect( array_keys( $asked ), $keys ) );
	// The gallery's first picture that holds one finish of every part.
	$pair = array();
	foreach ( $shown as $tied ) {
		if ( count( array_intersect_key( $tied, array_flip( $parts ) ) ) === count( $parts ) || ( array( '' ) === $parts && array() !== $tied ) ) {
			$pair = $tied;
			break;
		}
	}
	foreach ( $palettes as $palette ) {
		$ids   = array();
		$photo = '';
		foreach ( $palette['groups'] as $group ) {
			foreach ( $group['entries'] as $finish ) {
				$ids[] = $finish['id'];
				if ( '' === $photo && null !== $finish['image'] ) {
					$photo = $finish['id'];
				}
			}
		}
		if ( array() === $ids ) {
			continue;
		}
		$values = $asked[ $palette['key'] ] ?? array();
		if ( 1 === count( $values ) && in_array( $values[0], $ids, true ) ) {
			$chosen[ $palette['part'] ] = $values[0];
			continue;
		}
		if ( array() !== $values ) {
			$unknown = true;
		}
		// Collection cards can specify one part without selecting its partner on the visitor's behalf.
		if ( $partial && count( $ids ) > 1 ) {
			continue;
		}
		$from_pair = '' === $palette['part'] ? reset( $pair ) : ( $pair[ $palette['part'] ] ?? false );
		if ( is_string( $from_pair ) && in_array( $from_pair, $ids, true ) ) {
			$chosen[ $palette['part'] ] = $from_pair;
		} else {
			$chosen[ $palette['part'] ] = '' !== $photo ? $photo : $ids[0];
		}
	}
	return array( $chosen, $unknown );
}

/**
 * The gallery as the page shows it, each file once: the front view (the card) first, then the record's order. Each
 * picture with the finishes it shows, the words it is named by, whether it shows a room or the piece alone (by its card
 * and by what was measured of it, inc/piece-frames.php), and how it stands in its frame.
 *
 * @param array  $record   The product's record.
 * @param array  $finishes afoideli_sanprod_finishes().
 * @param array  $shown    afoideli_sanprod_shown().
 * @param string $lang     "el" or "en".
 * @param array  $labels   afoideli_sanprod_labels().
 * @return array<int, array>
 */
function afoideli_sanprod_gallery( $record, $finishes, $shown, $lang, $labels ) {
	$names = array_column( $finishes, 'name', 'id' );
	$card  = afoideli_sanprod_picture( $record['media']['card'] ?? null, $lang );
	$apart = 'context' !== ( $record['imageMode'] ?? 'isolated' );
	$front = array();
	$rest  = array();
	$seen  = array();
	$all   = is_array( $record['gallery'] ?? null ) ? $record['gallery'] : array();
	if ( null !== $card ) {
		// The card is a picture of the gallery; where a record leaves it out, it is shown all the same.
		$all[-1] = $record['media']['card'];
	}
	foreach ( $all as $at => $picture ) {
		$shot = afoideli_sanprod_picture( $picture, $lang );
		if ( null === $shot || isset( $seen[ $shot['src'] ] ) ) {
			continue;
		}
		$seen[ $shot['src'] ] = true;
		$is_card         = null !== $card && $card['src'] === $shot['src'];
		$frame           = afoideli_look_frame( $shot['url'] );
		$shot['shows']   = $shown[ $at ] ?? array();
		$shot['room']    = null === $frame && ! ( $is_card && $apart );
		$words           = array_filter( array_map( static fn( $id ) => $names[ $id ] ?? '', $shot['shows'] ), 'strlen' );
		$shot['subject'] = array() !== $words ? implode( ' / ', $words ) : $labels[ $shot['room'] ? 'in_context' : 'front' ];
		$shot['look']    = $shot['room'] ? '' : ( null !== $frame && 's' === $frame[0] ? 'studio' : 'cut' );
		$shot['wall']    = 'studio' === $shot['look'] ? array( $frame[1], $frame[2] ) : array();
		if ( $is_card && $apart ) {
			$front[] = $shot;
		} else {
			$rest[] = $shot;
		}
	}
	return array_merge( $front, $rest );
}

/**
 * The «Try finishes» illustration (D-111, D-222), where the record holds Afoi Deli's tracing of exactly the picture its
 * gallery holds at that place (`src`), looked at and approved (`review` left out), and every part of the piece is traced:
 * the front view and each part's layer. Null otherwise: the page then has photographs and samples only.
 *
 * @param array  $record  The product's record.
 * @param array  $parts   The parts of the piece, in order.
 * @param array  $gallery afoideli_sanprod_gallery().
 * @return array|null image (its place in the gallery), layers: key, style, shade, panels.
 */
function afoideli_sanprod_preview( $record, $parts, $gallery ) {
	$preview = is_array( $record['preview'] ?? null ) ? $record['preview'] : null;
	if ( null === $preview || array() === $parts || isset( $preview['review'] ) || ! is_int( $preview['image'] ?? null ) ) {
		return null;
	}
	$src = $record['gallery'][ $preview['image'] ]['src'] ?? null;
	$at  = is_string( $src ) && ( $preview['src'] ?? null ) === $src ? array_search( $src, array_column( $gallery, 'src' ), true ) : false;
	if ( false === $at || $gallery[ $at ]['width'] < 1 || $gallery[ $at ]['height'] < 1 ) {
		return null;
	}
	$number = static fn( $value ) => rtrim( rtrim( sprintf( '%.3F', (float) $value ), '0' ), '.' );
	$layers = array();
	foreach ( is_array( $preview['parts'] ?? null ) ? $preview['parts'] : array() as $entry ) {
		$part = is_array( $entry ) ? (string) ( $entry['part'] ?? '' ) : '';
		if ( ! in_array( $part, $parts, true ) || isset( $layers[ $part ] ) || ! is_array( $entry['outline'] ?? null ) || count( $entry['outline'] ) < 3 ) {
			return null;
		}
		$points = array();
		foreach ( $entry['outline'] as $point ) {
			$points[] = $number( $point[0] ?? 0 ) . '% ' . $number( $point[1] ?? 0 ) . '%';
		}
		$sample = is_array( $entry['sample'] ?? null ) ? $entry['sample'] : array();
		$shade  = is_array( $entry['shade'] ?? null ) ? $entry['shade'] : null;
		$panels = array();
		foreach ( is_array( $entry['panels'] ?? null ) ? $entry['panels'] : array() as $panel ) {
			$panels[] = array( $number( $panel['width'] ?? 0 ), $number( $panel['x'] ?? 50 ) );
		}
		$layers[ $part ] = array(
			'key'    => count( $parts ) > 1 ? AFOIDELI_SANPROD_KEYS[ $part ] : 'fin',
			'style'  => 'clip-path:polygon(' . implode( ',', $points ) . ');--x:' . $number( $sample['x'] ?? 0 ) . '%;--y:' . $number( $sample['y'] ?? 0 ) . '%;--scale:' . $number( $sample['scale'] ?? 1 ),
			'shade'  => null === $shade ? '' : 'clip-path:ellipse(' . $number( $shade['rx'] ?? 0 ) . '% ' . $number( $shade['ry'] ?? 0 ) . '% at ' . $number( $shade['x'] ?? 0 ) . '% ' . $number( $shade['y'] ?? 0 ) . '%)',
			'panels' => $panels,
		);
	}
	return count( $layers ) !== count( $parts ) ? null : array(
		'image'  => $at,
		'layers' => array_values( $layers ),
	);
}

/**
 * What the stage opens on: the confirmed photograph of the whole choice; else the illustration, where there is one and
 * every part is chosen and has a sample; else the original photograph (a room first where the address asked for nothing).
 *
 * @param array      $gallery afoideli_sanprod_gallery().
 * @param array|null $preview afoideli_sanprod_preview().
 * @param array      $chosen  Part → finish id.
 * @param int        $count   How many parts the piece has.
 * @param bool       $samples Whether every chosen finish has a sample.
 * @param bool       $asked   Whether the address names a choice.
 * @return array{0: int, 1: bool} [ the picture's place, whether it is the illustration ].
 */
function afoideli_sanprod_start( $gallery, $preview, $chosen, $count, $samples, $asked ) {
	$whole = $count > 0 && count( $chosen ) === $count;
	foreach ( $gallery as $at => $shot ) {
		if ( $whole && count( $shot['shows'] ) === $count && array() === array_diff_assoc( $chosen, $shot['shows'] ) ) {
			return array( $at, false );
		}
	}
	if ( null !== $preview && $whole && $samples ) {
		return array( $preview['image'], true );
	}
	$rooms = array_keys( array_filter( array_column( $gallery, 'room' ) ) );
	return array( ! $asked && array() !== $rooms ? $rooms[0] : 0, false );
}

/**
 * A measurement as the page prints it: «cm 128 x 33,5 x 85 h» as «128 × 33,5 × 85 cm», with the language's decimal
 * mark. What is not plainly figures with a unit stays as printed.
 *
 * @param string $value A key fact's value.
 * @param string $lang  "el" or "en".
 * @return array{0: string, 1: string} [ the whole, the first figure (the width) with its unit, or "" ].
 */
function afoideli_sanprod_measure( $value, $lang ) {
	$value = trim( (string) preg_replace( '/[\s\x{A0}]+/u', ' ', (string) $value ) );
	if ( ! preg_match( '/\d\s*(?:h\s*)?[x×]\s*\d/iu', $value ) || ! preg_match( '/\b(cm|mm)\b/iu', $value, $unit ) ) {
		return array( $value, '' );
	}
	$figures = trim( (string) preg_replace( '/\b(?:cm|mm|h)\b/iu', ' ', $value ) );
	if ( ! preg_match( '/^(?:Ø\s*)?\d+(?:[.,]\d+)?(?:\s*[x×]\s*\d+(?:[.,]\d+)?)+$/iu', $figures ) ) {
		return array( $value, '' );
	}
	$figures = (array) preg_split( '/\s*[x×]\s*/iu', strtr( $figures, 'en' === $lang ? array( ',' => '.' ) : array( '.' => ',' ) ) );
	return array( implode( ' × ', $figures ) . ' ' . strtolower( $unit[1] ), $figures[0] . ' ' . strtolower( $unit[1] ) );
}

/**
 * The facts beside the piece: its size, as the sanitary pages print it, under its record's label; its code, where it is
 * one code as printed, and every other key fact that names codes; its designer, from its collection; its other key
 * facts; and, apart, its maker's cautions and its features. `facts` is the whole list, for the description; `sizes` and
 * `rows` are the same facts as the page's two folds show them, each measure under its record's own label.
 *
 * @param array  $record   The product's record.
 * @param string $designer The collection's designer, or "".
 * @param string $lang     "el" or "en".
 * @param array  $labels   afoideli_sanprod_labels().
 * @return array{facts: array, sizes: array, rows: array, code: string, notes: string[], features: string[]}
 */
function afoideli_sanprod_facts( $record, $designer, $lang, $labels ) {
	if ( function_exists( 'afoideli_listing_family' ) ) {
		afoideli_listing_family( AFOIDELI_SANPROD_SET_FAMILY );
	}
	$facts = array();
	$notes = array();
	$used  = array();
	$size  = function_exists( 'afoideli_lscol_size' ) ? afoideli_lscol_size( $record, $lang ) : array( '', '' );
	if ( '' !== $size[0] ) {
		$label = 'cabinet' === $size[1] ? 'cabinet dimensions' : 'dimensions';
		$fact  = afoideli_sancol_fact( $record, array( $label ), $lang );
		if ( null !== $fact ) {
			$used[]  = $fact['at'];
			$facts[] = array(
				'label' => $fact['label'],
				'value' => afoideli_sancol_size( $size[0] ),
			);
		}
	}
	$codes = function_exists( 'afoideli_lscol_codes' ) ? afoideli_lscol_codes( $record, $lang ) : array( '', array() );
	if ( '' !== $codes[0] ) {
		$fact = afoideli_sancol_fact( $record, array( 'code', 'article codes' ), $lang );
		if ( null !== $fact ) {
			$used[] = $fact['at'];
		}
		$facts[] = array(
			'label' => $labels['code'],
			'value' => $codes[0],
		);
	}
	$sizes = array();
	$rows  = array();
	foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $at => $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$english = strtolower( trim( afoideli_family_text( $row['label'] ?? '', 'en' ) ) );
		$label   = trim( afoideli_family_text( $row['label'] ?? '', $lang ) );
		$value   = trim( afoideli_family_text( $row['value'] ?? '', $lang ) );
		if ( '' === $label || '' === $value ) {
			continue;
		}
		if ( 'note' === $english ) {
			$notes[] = $value;
			continue;
		}
		list( $measure, $width ) = afoideli_sanprod_measure( $value, $lang );
		if ( '' !== $width || in_array( $english, array( 'size', 'dimensions', 'cabinet dimensions', 'width', 'height', 'depth', 'diameter', 'length' ), true ) ) {
			$sizes[] = array(
				'label' => $label,
				'value' => $measure,
				'width' => $width,
			);
		} elseif ( ! in_array( $at, $used, true ) ) {
			$rows[] = array(
				'label' => $label,
				'value' => $value,
			);
		}
		if ( ! in_array( $at, $used, true ) ) {
			$facts[] = array(
				'label' => $label,
				'value' => $value,
			);
		}
	}
	if ( '' !== $designer ) {
		$facts[] = array(
			'label' => $labels['design'],
			'value' => $designer,
		);
	}
	$features = array();
	foreach ( is_array( $record['features'] ?? null ) ? $record['features'] : array() as $feature ) {
		$text = trim( afoideli_family_text( $feature, $lang ) );
		if ( '' !== $text ) {
			$features[] = $text;
		}
	}
	return array(
		'facts'    => $facts,
		'sizes'    => $sizes,
		'rows'     => $rows,
		'code'     => $codes[0],
		'notes'    => $notes,
		'features' => $features,
	);
}

/**
 * The files: each with its label, its type and, where the record holds the file and calls it available, its address;
 * the technical sheet first, as the approved design orders them, then the record's order.
 *
 * @param array  $record The product's record.
 * @param string $lang   "el" or "en".
 * @return array<int, array> Each: key, label, type, url.
 */
function afoideli_sanprod_files( $record, $lang ) {
	$first = array();
	$rest  = array();
	foreach ( is_array( $record['downloads'] ?? null ) ? $record['downloads'] : array() as $file ) {
		$label = is_array( $file ) ? trim( afoideli_family_text( $file['label'] ?? '', $lang ) ) : '';
		if ( '' === $label ) {
			continue;
		}
		$entry = array(
			'key'   => afoideli_family_file_key( $file ),
			'label' => $label,
			'type'  => is_string( $file['type'] ?? null ) ? $file['type'] : '',
			'url'   => 'available' === ( $file['status'] ?? '' ) && is_string( $file['file'] ?? null ) && '' !== $file['file'] ? afoideli_family_media( $file['file'] ) : '',
		);
		if ( 'technical sheet' === strtolower( trim( afoideli_family_text( $file['label'] ?? '', 'en' ) ) ) ) {
			$first[] = $entry;
		} else {
			$rest[] = $entry;
		}
	}
	return array_merge( $first, $rest );
}

/**
 * Another product of the category as this page shows it, from the cards of the listing tables: the category's card (its
 * picture, its type, its finishes) and its collection's card (its size, its code, whether its types tell its products
 * apart). Null when it is not a published card. `takes` says which of this piece's finishes it documents too: the same
 * finish by its id, its material, its part and its sample, so that its link can carry the choice.
 *
 * @param string $id       The product's id.
 * @param array  $finishes afoideli_sanprod_finishes().
 * @param string $lang     "el" or "en".
 * @return array|null id, name, type, title, brand, path, size, width, code, kinds, picture, contain, parts, finishes, takes.
 */
function afoideli_sanprod_piece( $id, $finishes, $lang ) {
	$card = '' === $id ? null : afoideli_sanprod_card( AFOIDELI_SANPROD_CAT_FAMILY, $lang, '', 'product', $id );
	if ( null === $card || ! is_string( $card['slug'] ?? null ) || '' === $card['slug'] ) {
		return null;
	}
	$set      = is_string( $card['set'] ?? null ) ? $card['set'] : '';
	$entry    = '' !== $set ? afoideli_sanprod_card( AFOIDELI_SANPROD_SET_FAMILY, $lang, $set, 'product', $id ) : null;
	$own      = array_column( $finishes, null, 'id' );
	$parts    = array();
	$carried  = array();
	$chart    = array();
	foreach ( (array) ( $card['chart'] ?? array() ) as $row ) {
		if ( ! is_array( $row ) || '' === (string) ( $row[1] ?? '' ) ) {
			continue;
		}
		$material       = afoideli_sanprod_material( array( 'group' => $row[6] ?? ( $row[4] ?? '' ) ) );
		$part           = afoideli_sanprod_part_of( $material );
		$parts[ $part ] = true;
		$note           = trim( (string) ( $row[5] ?? '' ), " ." );
		$finish         = array(
			'id'     => (string) $row[1],
			'name'   => (string) ( $row[2] ?? '' ),
			'sample' => '' !== (string) ( $row[3] ?? '' ) ? afoideli_family_media( $row[3] ) : '',
			'code'   => preg_match( '/^[A-Za-z0-9][A-Za-z0-9.\-]*$/', $note ) ? $note : '',
			'part'   => $part,
		);
		$chart[]        = $finish;
		$mine           = $own[ $finish['id'] ] ?? null;
		if ( null !== $mine && $mine['material'] === $material && $mine['part'] === $part && '' !== $mine['swatch'] && $mine['swatch'] === (string) ( $row[3] ?? '' ) ) {
			$carried[] = $finish;
		}
	}
	$takes = array();
	foreach ( $carried as $finish ) {
		$takes[ $finish['id'] ] = array( count( $parts ) > 1 ? AFOIDELI_SANPROD_KEYS[ $finish['part'] ] : 'fin', $finish['code'] );
	}
	$picture = is_array( $card['picture'] ?? null ) ? $card['picture'] : array();
	$type    = trim( (string) ( $card['type'] ?? '' ) );
	$line    = null !== $entry ? trim( (string) ( $entry['line'] ?? '' ) ) : '';
	$typed   = '' !== $line && $line === $type && '' !== (string) ( $entry['set_name'] ?? '' );
	// A maker's name ends in its type in English: a Greek page reads it from the piece's English card.
	$print   = $typed || 'en' === $lang ? '' : (string) ( afoideli_sanprod_card( AFOIDELI_SANPROD_CAT_FAMILY, 'en', '', 'product', $id )['type'] ?? '' );
	$full    = '' !== $line ? $line : ( '' !== $type ? $type : (string) ( $card['name'] ?? '' ) );
	return array(
		'id'       => $id,
		'name'     => $typed ? (string) $entry['set_name'] : afoideli_sanprod_short( (string) ( $card['name'] ?? '' ), $type, $print ),
		'type'     => $type,
		'title'    => implode( ' · ', array_filter( array( null !== $entry ? (string) ( $entry['set_name'] ?? '' ) : '', $full ), 'strlen' ) ),
		'brand'    => is_array( $card['brand'] ?? null ) ? (string) ( $card['brand']['name'] ?? '' ) : '',
		'path'     => ( 'en' === $lang ? '/en' : '' ) . '/products/' . $card['slug'],
		'width'    => null !== $entry ? afoideli_sanprod_measure( (string) ( $entry['size'] ?? '' ), $lang )[1] : '',
		'part'     => null !== $entry ? (string) ( $entry['part'] ?? '' ) : '',
		'code'     => null !== $entry ? (string) ( $entry['code'] ?? '' ) : '',
		'kinds'    => array_map( 'strval', (array) ( $card['kinds'] ?? array() ) ),
		'picture'  => array(
			'url'    => afoideli_family_media( '' !== ( $picture['src'] ?? '' ) ? $picture['src'] : null ),
			'width'  => (int) ( $picture['width'] ?? 0 ),
			'height' => (int) ( $picture['height'] ?? 0 ),
			'alt'    => (string) ( $picture['alt'] ?? '' ),
		),
		'contain'  => ! empty( $card['contain'] ),
		'parts'    => count( $parts ),
		'finishes' => $chart,
		'takes'    => $takes,
	);
}

/**
 * A product's name without the words of its type that end it, when the type is shown beside it («APP wall hung wc» with
 * «wall hung wc» is «APP»): the same rule for every maker, by the words themselves. The type in English is the one a
 * maker's name repeats.
 *
 * @param string $name  The product's name.
 * @param string $type  Its type in the page's language.
 * @param string $print Its type in English, where known.
 * @return string
 */
function afoideli_sanprod_short( $name, $type, $print = '' ) {
	foreach ( array( $type, $print ) as $words ) {
		$words = trim( (string) $words );
		if ( '' !== $words && preg_match( '/^(.*\S)\s+' . preg_quote( $words, '/' ) . '$/iu', $name, $match ) ) {
			return $match[1];
		}
	}
	return $name;
}

/**
 * The pieces that go with this one (`related`), in the record's order, each once.
 *
 * @param array  $record   The product's record.
 * @param array  $finishes afoideli_sanprod_finishes().
 * @param string $lang     "el" or "en".
 * @return array<int, array> afoideli_sanprod_piece().
 */
function afoideli_sanprod_related( $record, $finishes, $lang ) {
	$related = array();
	foreach ( is_array( $record['related'] ?? null ) ? $record['related'] : array() as $ref ) {
		$id    = is_array( $ref ) && 'product' === ( $ref['type'] ?? null ) && is_string( $ref['id'] ?? null ) ? $ref['id'] : '';
		$piece = isset( $related[ $id ] ) ? null : afoideli_sanprod_piece( $id, $finishes, $lang );
		if ( null !== $piece ) {
			$related[ $id ] = $piece;
		}
	}
	return array_values( $related );
}

/**
 * The separately sold pieces the maker names as fitting this one (`options`, D-222), in the record's order. Only these
 * are offered: a seat seen in a photograph, or only related, is none.
 *
 * @param array  $record   The product's record.
 * @param array  $finishes afoideli_sanprod_finishes().
 * @param string $lang     "el" or "en".
 * @return array<int, array> afoideli_sanprod_piece().
 */
function afoideli_sanprod_options( $record, $finishes, $lang ) {
	$options = array();
	foreach ( is_array( $record['options'] ?? null ) ? $record['options'] : array() as $option ) {
		$ref   = is_array( $option ) && is_array( $option['product'] ?? null ) ? $option['product'] : array();
		$id    = 'product' === ( $ref['type'] ?? null ) && is_string( $ref['id'] ?? null ) ? $ref['id'] : '';
		$piece = isset( $options[ $id ] ) || $id === ( $record['id'] ?? null ) ? null : afoideli_sanprod_piece( $id, $finishes, $lang );
		if ( null !== $piece && 1 >= $piece['parts'] ) {
			$options[ $id ] = $piece;
		}
	}
	return array_values( $options );
}

/**
 * The optional piece the address names, and its finish: one id of the record's `options`, given once; one of that piece's
 * finishes, given once. A piece of one finish is in it. An undecided finish is "".
 *
 * @param array $options afoideli_sanprod_options().
 * @param array $asked   afoideli_sanprod_query().
 * @return array{0: string, 1: string, 2: bool} [ product id or "", finish id or "", unknown ].
 */
function afoideli_sanprod_option( $options, $asked ) {
	$ids    = $asked[ AFOIDELI_SANPROD_OPTION ] ?? array();
	$wanted = $asked[ AFOIDELI_SANPROD_OPTION_FINISH ] ?? array();
	foreach ( $options as $option ) {
		if ( array( $option['id'] ) !== $ids ) {
			continue;
		}
		$own = array_column( $option['finishes'], 'id' );
		if ( 1 === count( $wanted ) && in_array( $wanted[0], $own, true ) ) {
			return array( $option['id'], $wanted[0], false );
		}
		return array( $option['id'], 1 === count( $own ) ? $own[0] : '', array() !== $wanted );
	}
	return array( '', '', array() !== $ids || array() !== $wanted );
}

/**
 * The products of this one's own kind among its related ones, for its dimensions: the same fixture in another width or
 * mounting, each with a measured width of the same part.
 *
 * @param array  $record  The product's record.
 * @param array  $related afoideli_sanprod_related().
 * @param string $part    What the measured size is of: "cabinet" or "".
 * @return array<int, array>
 */
function afoideli_sanprod_alternatives( $record, $related, $part ) {
	if ( ! function_exists( 'afoideli_listing_piece_families' ) ) {
		return array();
	}
	$fixture = static fn( $kinds ) => array_unique( array_map( static fn( $kind ) => preg_replace( '/-(?:wall|floor|top|inset)$/', '', (string) $kind ), $kinds ) );
	$own     = $fixture( afoideli_listing_piece_families( $record, AFOIDELI_SANPROD_CATEGORY ) );
	return array_values( array_filter( $related, static fn( $piece ) => '' !== $piece['width'] && $part === $piece['part'] && array() !== array_intersect( $own, $fixture( $piece['kinds'] ) ) ) );
}

/**
 * What of the choice another product takes: its address with the finishes it documents too, and those finishes.
 *
 * @param array $piece  afoideli_sanprod_piece().
 * @param array $chosen The chosen finishes, of afoideli_sanprod_finishes().
 * @return array{0: string, 1: array} [ the address, the finishes ].
 */
function afoideli_sanprod_carry( $piece, $chosen ) {
	$query = array();
	$picks = array();
	foreach ( $chosen as $finish ) {
		if ( isset( $piece['takes'][ $finish['id'] ] ) ) {
			$query[ $piece['takes'][ $finish['id'] ][0] ] = $finish['id'];
			$picks[]                                      = $finish;
		}
	}
	if ( array() !== $query && count( $query ) < $piece['parts'] ) {
		$query['sel'] = 'part';
	}
	return array( $piece['path'] . ( array() === $query ? '' : '?' . http_build_query( $query, '', '&', PHP_QUERY_RFC3986 ) ), $picks );
}

/**
 * The collection's photographs in rooms, from its prepared card: its own, then those of its products, none the page
 * shows above. A picture of a piece on a plain ground (inc/piece-frames.php) is no room.
 *
 * @param array|null $card  The collection's card of the sanitary collection family.
 * @param string[]   $shown The addresses the stage holds.
 * @param string     $lang  "el" or "en".
 * @return array<int, array> Each: url, width, height, alt.
 */
function afoideli_sanprod_rooms( $card, $shown, $lang ) {
	$rooms = array();
	foreach ( null === $card ? array() : array_merge( (array) ( $card['rooms'] ?? array() ), (array) ( $card['scenes'] ?? array() ) ) as $picture ) {
		$room = afoideli_family_picture( is_array( $picture ) ? $picture : null, $lang );
		if ( null !== $room && $room['width'] >= 900 && ! in_array( $room['url'], $shown, true ) && null === afoideli_look_frame( $room['url'] ) ) {
			$rooms[ $room['url'] ] = $rooms[ $room['url'] ] ?? $room;
		}
	}
	return array_slice( array_values( $rooms ), 0, AFOIDELI_SANPROD_ROOMS );
}

/**
 * Everything the template prints.
 *
 * @param array  $hit   afoideli_sanprod_route().
 * @param string $lang  "el" or "en".
 * @param array  $asked afoideli_sanprod_query().
 * @return array
 */
function afoideli_sanprod_model( $hit, $lang, $asked ) {
	$record = $hit['record'];
	$uid    = (string) $hit['uid'];
	$labels = afoideli_sanprod_labels( $lang );
	$prefix = 'en' === $lang ? '/en' : '';
	$path   = $prefix . '/products/' . $record['slug'];

	// Its collection, maker and designer, from the cards of the listing tables; the records where no card holds them.
	$set      = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
	$set_card = '' !== $set ? afoideli_sanprod_card( AFOIDELI_SANPROD_SET_FAMILY, $lang, $set, 'collection', $set ) : null;
	$cat_card = '' !== $set ? afoideli_sanprod_card( AFOIDELI_SANPROD_CAT_FAMILY, $lang, '', 'collection', $set ) : null;
	if ( null !== $set_card ) {
		$coll  = array(
			'name' => (string) $set_card['name'],
			'path' => $prefix . '/collections/' . $set_card['slug'],
		);
		$typed = ! empty( $set_card['typed'] );
		$maker = is_array( $set_card['brand'] ?? null ) ? $set_card['brand'] : array();
	} else {
		$parent = '' !== $set ? afoideli_record( 'collection', $set ) : null;
		$coll   = is_array( $parent ) ? array(
			'name' => (string) ( $parent['name'] ?? '' ),
			'path' => null,
		) : null;
		$typed  = false;
		$maker  = array();
	}
	if ( '' === (string) ( $maker['name'] ?? '' ) ) {
		$brand_id = (string) ( $record['brand'] ?? '' );
		$brand    = '' !== $brand_id ? afoideli_record( 'brand', $brand_id ) : null;
		$maker    = array(
			'name' => is_array( $brand ) && '' !== (string) ( $brand['name'] ?? '' ) ? (string) $brand['name'] : $brand_id,
			'slug' => is_array( $brand ) && is_string( $brand['slug'] ?? null ) ? $brand['slug'] : $brand_id,
		);
	}
	$brand    = array(
		'name' => (string) $maker['name'],
		'path' => $prefix . '/brands/' . (string) ( $maker['slug'] ?? $maker['id'] ?? '' ),
	);
	$designer = null !== $cat_card ? trim( (string) ( $cat_card['designer'] ?? '' ) ) : '';

	// The heading: its collection's name where that collection's types tell its products apart (Itaca's), else its own
	// name; then its type.
	$name = (string) ( $record['name'] ?? '' );
	$type = trim( afoideli_family_text( $record['type'] ?? '', $lang ) );
	$lead = $typed && null !== $coll && '' !== $coll['name'] && '' !== $type ? $coll['name'] : $name;
	$line = '' !== $type ? $lead . ' · ' . $type : $lead;

	// The finishes, their parts and palettes, what the gallery shows and the opening selection.
	$finishes = afoideli_sanprod_finishes( $record, $lang );
	$parts    = array();
	foreach ( $finishes as $finish ) {
		if ( ! in_array( $finish['part'], $parts, true ) ) {
			$parts[] = $finish['part'];
		}
	}
	$order = array_keys( AFOIDELI_SANPROD_KEYS );
	usort(
		$parts,
		static function ( $a, $b ) use ( $order ) {
			return array_search( $a, $order, true ) <=> array_search( $b, $order, true );
		}
	);
	$parted   = count( $parts ) > 1;
	$palettes = array() === $finishes ? array() : afoideli_sanprod_palettes( $finishes, $parted ? $parts : array( '' ), $record, $lang, $labels );
	$shown    = afoideli_sanprod_shown( $record, $finishes, $parted ? $parts : array() );
	if ( ! $parted ) {
		foreach ( $shown as $at => $tied ) {
			$shown[ $at ] = array( '' => reset( $tied ) );
		}
	}
	list( $chosen, $unknown ) = afoideli_sanprod_selection( $palettes, $shown, $asked );
	$gallery = afoideli_sanprod_gallery( $record, $finishes, $shown, $lang, $labels );
	$preview = afoideli_sanprod_preview( $record, $parts, $gallery );
	$related = afoideli_sanprod_related( $record, $finishes, $lang );
	$options = afoideli_sanprod_options( $record, $finishes, $lang );
	list( $option, $option_finish, $lost ) = afoideli_sanprod_option( $options, $asked );
	$unknown = $unknown || $lost;

	$by_id = array_column( $finishes, null, 'id' );
	$picks = array_values( array_intersect_key( $by_id, array_flip( $chosen ) ) );
	$named = array() !== array_intersect_key( $asked, array_flip( array_column( $palettes, 'key' ) ) );
	list( $start, $trial ) = afoideli_sanprod_start( $gallery, $preview, $chosen, count( $palettes ), ! in_array( '', array_column( $picks, 'sample' ), true ), $named );
	$query = array();
	foreach ( $palettes as $palette ) {
		if ( isset( $chosen[ $palette['part'] ] ) ) {
			$query[ $palette['key'] ] = $chosen[ $palette['part'] ];
		}
	}
	if ( count( $query ) > 0 && count( $query ) < count( $palettes ) ) {
		$query['sel'] = 'part';
	}
	if ( '' !== $option ) {
		$query[ AFOIDELI_SANPROD_OPTION ] = $option;
		if ( '' !== $option_finish ) {
			$query[ AFOIDELI_SANPROD_OPTION_FINISH ] = $option_finish;
		}
	}
	// The code the page opens on: the chosen finish's own, where it has one, else the product's.
	$facts = afoideli_sanprod_facts( $record, $designer, $lang, $labels );
	$first = isset( $chosen[''] ) ? $by_id[ $chosen[''] ] : null;
	$code  = null !== $first && '' !== $first['code'] ? $first['code'] : $facts['code'];

	// The summary's own words about the piece: not its collection's credit, nor its type, which stand elsewhere.
	$summary = trim( afoideli_family_text( $record['summary'] ?? '', $lang ) );
	$note    = $summary;
	if ( '' !== $designer && null !== $coll && '' !== $coll['name'] ) {
		$credit = 'en' === $lang ? 'from the ' . $coll['name'] . ' collection by ' . $designer : 'της συλλογής ' . $coll['name'] . ' του ' . $designer;
		$note   = preg_replace( '/,?\s+' . preg_quote( $credit, '/' ) . '\.?$/iu', '.', $note );
	}
	if ( count( $finishes ) > 1 ) {
		$note = preg_replace( '/,?\s+(?:available (?:on|in) different finishes|σε διάφορα φινιρίσματα)\.?$/iu', '.', $note );
	}
	if ( '' !== $type ) {
		$note = preg_replace( '/^' . preg_quote( $type, '/' ) . '\.\s+/iu', '', $note );
	}
	$note = afoideli_family_product_note( $note, array_merge( array( $lead, $type, $line ), $facts['features'] ) );
	$card_picture = afoideli_sanprod_picture( $record['media']['card'] ?? null, $lang );
	$model        = array(
		'lang'            => $lang,
		'langs'           => $hit['langs'],
		'labels'          => $labels,
		'record'          => $record,
		'id'              => $uid,
		'name'            => $line,
		'title'           => $line,
		'lead'            => $lead,
		'heading'         => $lead === $name ? afoideli_sanprod_short( $name, $type, afoideli_family_text( $record['type'] ?? '', 'en' ) ) : $lead,
		'type'            => $type,
		'path'            => $path,
		'brand'           => $brand,
		'coll'            => $coll,
		'summary'         => $summary,
		'note'            => $note,
		'designer'        => $designer,
		'facts'           => $facts['facts'],
		'sizes'           => $facts['sizes'],
		'rows'            => $facts['rows'],
		'code'            => $code,
		'base_code'       => $facts['code'],
		'notes'           => $facts['notes'],
		'features'        => $facts['features'],
		'parted'          => $parted,
		'parts'           => $parts,
		'palettes'        => $palettes,
		'finish_count'    => count( $finishes ),
		'chosen'          => $chosen,
		'picks'           => $picks,
		'unknown'         => $unknown,
		'gallery'         => $gallery,
		'start'           => $start,
		'trial'           => $trial,
		'preview'         => $preview,
		'options'         => $options,
		'option'          => $option,
		'option_finish'   => $option_finish,
		'alternatives'    => array() === $facts['sizes'] ? array() : afoideli_sanprod_alternatives( $record, $related, function_exists( 'afoideli_lscol_size' ) ? afoideli_lscol_size( $record, $lang )[1] : '' ),
		'rooms'           => afoideli_sanprod_rooms( $set_card, array_column( $gallery, 'url' ), $lang ),
		'files'           => afoideli_sanprod_files( $record, $lang ),
		'related'         => $related,
		'picture'         => $card_picture,
		'crumbs'          => afoideli_sanprod_crumbs( $record, $lang, $prefix, $coll, '' !== $type ? $type : $name ),
		'request'         => 'info',
		// The address's own selection, kept on the other language's link: what of it the record holds.
		'selection_query' => array() === $query || array() === $asked ? '' : http_build_query( $query, '', '&', PHP_QUERY_RFC3986 ),
	);

	// The island the theme's scripts read: the form. The page's script makes the save buttons (AFD.saved.toggle()).
	$model['band']    = afoideli_family_band( $model );
	$model['islands'] = array( 'LiveEnquiryForm' => array( $model['band']['props'] ) );
	return $model;
}

/**
 * The trail: Home, the category, the collection where its page is published, and the piece by its type.
 *
 * @param array       $record  The product's record.
 * @param string      $lang    "el" or "en".
 * @param string      $prefix  "" or "/en".
 * @param array|null  $coll    name, path (null where its page is not published).
 * @param string      $current The piece's words.
 * @return array<int, array{label: string, path: string|null}>
 */
function afoideli_sanprod_crumbs( $record, $lang, $prefix, $coll, $current ) {
	unset( $record );
	return afoideli_family_trail(
		$lang,
		$prefix,
		array(
			afoideli_family_category_step( AFOIDELI_SANPROD_CATEGORY, $lang, $prefix ),
			array(
				'label' => null !== $coll && null !== $coll['path'] && '' !== $coll['name'] ? $coll['name'] : null,
				'path'  => null !== $coll ? $coll['path'] : null,
			),
		),
		$current
	);
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * The page's head, of the shape of a pack page's: title, description, canonical, the other language, Open Graph,
 * preloads, `noindex` and `ld`. It does not depend on the address's query: a finish is a selection on the same page,
 * with one canonical address per language. No page is indexed before production, nor one that is not published.
 *
 * @param array $model afoideli_sanprod_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_sanprod_head( $model, $frame ) {
	$record = $model['record'];
	$lang   = $model['lang'];

	$title = afoideli_family_seo( $record, 'title', $lang );
	if ( '' === $title ) {
		$title = implode( ' · ', array_filter( array( $model['title'], $model['brand']['name'], $model['labels']['business'] ), 'strlen' ) );
	}
	$description = afoideli_family_seo( $record, 'description', $lang );
	if ( '' === $description ) {
		$description = afoideli_sanprod_description( $model );
	}

	$el = '/products/' . $record['slug'];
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
			'picture'     => $model['picture'],
			// The opening photograph is the page's largest picture.
			'preload'       => array() !== $model['gallery'] ? $model['gallery'][ $model['start'] ]['url'] : null,
			'preload_width' => array() !== $model['gallery'] ? $model['gallery'][ $model['start'] ]['width'] : 0,
			'preload_sizes' => afoideli_sanprod_sizes()['stage'],
			'priority'    => true,
			'hidden'      => ! afoideli_family_published( $record ),
			'ld'          => static function ( $description, $canonical, $picture ) use ( $model ) {
				return afoideli_sanprod_structured_data( $model, $description, $canonical, $picture );
			},
		)
	);
}

/**
 * The description: the record's `summary` where it has one; else a line of what the page shows, «Teseo 140
 * Wall-Hung Single-Hole Washbasin · Κρεμαστοί νιπτήρες · Teseo · Ceramica Cielo. Φινίρισμα: 27.», each part only where
 * the record holds it. No sentence is composed, so no Greek grammar is guessed.
 *
 * @param array $model afoideli_sanprod_model().
 * @return string
 */
function afoideli_sanprod_description( $model ) {
	if ( '' !== $model['summary'] ) {
		return afoideli_family_plain( $model['summary'] );
	}
	$line  = implode( ' · ', array_unique( array_filter( array( (string) ( $model['record']['name'] ?? '' ), $model['type'], null !== $model['coll'] ? $model['coll']['name'] : '', $model['brand']['name'] ), 'strlen' ) ) );
	$parts = array( $line . '.' );
	foreach ( $model['facts'] as $fact ) {
		$parts[] = $fact['label'] . ': ' . $fact['value'] . '.';
	}
	if ( $model['finish_count'] > 0 ) {
		$parts[] = $model['labels']['finish'] . ': ' . $model['finish_count'] . '.';
	}
	return afoideli_family_plain( implode( ' ', $parts ) );
}

/**
 * The structured data: the page (ItemPage), the piece (Product: its name, maker, type, picture and summary) and the
 * trail. Nothing sold: no Offer, price, availability, rating, GTIN or code; no finish, which is a selection.
 *
 * @param array      $model       afoideli_sanprod_model().
 * @param string     $description The page's description.
 * @param string     $canonical   The page's address.
 * @param array|null $picture     The card picture.
 * @return array
 */
function afoideli_sanprod_structured_data( $model, $description, $canonical, $picture ) {
	return afoideli_family_product_ld( $model, $description, $canonical, $picture, $model['title'], $model['title'] );
}

// ------------------------------------------------------------------------------------------------- the request band

/**
 * What a request names when it comes from a sanitary product's page with a selection (inc/enquiry/site.php asks this
 * before the sanitary collection's resolver, which names the page without one): the piece in its finish, `?fin=<id>`,
 * «Ceramica Cielo Itaca wall-hung - rimless · Agave», with the finish's own code where it has one; or, of a piece of
 * several parts, in one finish of each, `?bas=…&cab=…`, «… · Avena / Rovere sbiancato», in Greek as the pack's answers
 * are. Only an explicit sel=part may leave a component undecided. Resolve all supplied ids against this record.
 *
 * @param string      $greek   The page's Greek path, without query: "/products/<slug>".
 * @param string|null $query   The query as it came, without "?"; null for none.
 * @param bool        $english Whether the address was the English one.
 * @return array|false|null { key, label }; false when the path is this family's and the query names nothing; null when
 *                          the path is not this family's or carries no query.
 */
function afoideli_sanprod_enquiry_resolve( $greek, $query, $english ) {
	if ( null === $query || ! is_string( $greek ) || ! preg_match( '#^/products/([a-z0-9]+(?:-[a-z0-9]+)*)$#', $greek, $match ) || ! function_exists( 'afoideli_record' ) ) {
		return null;
	}
	$found = afoideli_sanprod_find( $match[1] );
	if ( null === $found || ! in_array( $english ? 'en' : 'el', $found['langs'], true ) ) {
		return null;
	}
	$record   = $found['record'];
	$finishes = afoideli_sanprod_finishes( $record, 'el' );
	$parts    = array();
	foreach ( $finishes as $finish ) {
		$parts[ $finish['part'] ] = true;
	}
	$keys = count( $parts ) > 1 ? array_intersect_key( AFOIDELI_SANPROD_KEYS, $parts ) : array( '' => 'fin' );
	$given   = array();
	$partial = false;
	foreach ( explode( '&', $query ) as $pair ) {
		if ( 'sel=part' === $pair && ! $partial ) {
			$partial = true;
			continue;
		}
		$bits = explode( '=', $pair, 2 );
		$key  = urldecode( $bits[0] );
		$part = array_search( $key, $keys, true );
		if ( false === $part || isset( $given[ $part ] ) || ! isset( $bits[1] ) ) {
			return false;
		}
		$given[ $part ] = urldecode( $bits[1] );
	}
	if ( array() === $given || $partial !== ( count( $given ) < count( $keys ) ) ) {
		return false;
	}
	$labels = afoideli_sanprod_labels( 'el' );
	$names = array();
	$code  = '';
	$canon = array();
	foreach ( $keys as $part => $key ) {
		if ( ! isset( $given[ $part ] ) ) {
			$names[] = $labels[ $part ] . ' · χωρίς επιλογή';
			continue;
		}
		$hit = null;
		foreach ( $finishes as $finish ) {
			if ( $finish['id'] === $given[ $part ] && ( '' === $part || $part === $finish['part'] ) ) {
				$hit = $finish;
				break;
			}
		}
		if ( null === $hit ) {
			return false;
		}
		$names[]       = $partial ? $labels[ $part ] . ' · ' . $hit['name'] : $hit['name'];
		$canon[ $key ] = $hit['id'];
		if ( '' === $part ) {
			$code = $hit['code'];
		}
	}
	if ( $partial ) {
		$canon['sel'] = 'part';
	}
	$maker = function_exists( 'afoideli_sancol_maker_name' ) ? afoideli_sancol_maker_name( (string) ( $record['brand'] ?? '' ) ) : (string) ( $record['brand'] ?? '' );
	return array(
		'key'   => $greek . '?' . http_build_query( $canon, '', '&', PHP_QUERY_RFC3986 ),
		'label' => implode( ' · ', array_filter( array( trim( $maker . ' ' . (string) ( $record['name'] ?? '' ) ), implode( ' / ', $names ), $code ), 'strlen' ) ),
	);
}

/**
 * What a request names when it asks for a file of a sanitary product: `?doc=<the file's key>` alone, one of the record's
 * `downloads`, or `?doc=more` for drawings, certificates and other data (inc/enquiry/site.php asks this before the
 * resolver above). The words are the record's, in Greek as the email is, never the browser's.
 *
 * @param string      $greek   The page's Greek path, without query.
 * @param string|null $query   The query as it came, without "?".
 * @param bool        $english Whether the address was the English one.
 * @return array|false|null { key, label }; false when the piece has no such file; null when this is no such address.
 */
function afoideli_sanprod_enquiry_file( $greek, $query, $english ) {
	if ( ! is_string( $query ) || ! str_starts_with( $query, 'doc=' ) || ! is_string( $greek ) || ! preg_match( '#^/products/([a-z0-9]+(?:-[a-z0-9]+)*)$#', $greek, $match ) || ! function_exists( 'afoideli_record' ) ) {
		return null;
	}
	$found = afoideli_sanprod_find( $match[1] );
	if ( null === $found || ! in_array( $english ? 'en' : 'el', $found['langs'], true ) ) {
		return null;
	}
	$record = $found['record'];
	$key    = substr( $query, 4 );
	$label  = AFOIDELI_SANPROD_OTHER_DATA === $key ? afoideli_sanprod_labels( 'el' )['other_data'] : '';
	foreach ( '' === $label ? afoideli_sanprod_files( $record, 'el' ) : array() as $file ) {
		if ( '' !== $key && $key === $file['key'] ) {
			$label = trim( $file['label'] . ' ' . $file['type'] );
			break;
		}
	}
	if ( '' === $label ) {
		return false;
	}
	$maker = function_exists( 'afoideli_sancol_maker_name' ) ? afoideli_sancol_maker_name( (string) ( $record['brand'] ?? '' ) ) : (string) ( $record['brand'] ?? '' );
	return array(
		'key'   => $greek . '?doc=' . $key,
		'label' => trim( $maker . ' ' . (string) ( $record['name'] ?? '' ) ) . ' · ' . $label,
	);
}
