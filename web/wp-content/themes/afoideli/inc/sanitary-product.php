<?php
/**
 * The sanitary product page (docs/design/pages/SANITARY_PRODUCT.md, docs/locks/sanitary-product.md, D-111): every
 * product whose record has `category: sanitary` (or, without a category of its own, whose collection has), drawn from
 * its record at /products/<slug> and /en/products/<slug>, and printed by views/pack-page.php like a page of the pack, in
 * the frame of the language's /__frame. The design is the owner's, merged as GPT's proposal of pull request #50
 * (docs/design/proposals/sanitary-product/): the photograph and the installation together, the facts, one palette of
 * the maker's round samples, the files on request, the pieces that go with it and the request band.
 *
 * A piece whose finishes belong to more than one part (a washbasin and its cabinet) is chosen part by part: each part
 * has its own palette and its own key in the address (`?bas=`, `?cab=`, `?tow=`), and where the record holds Afoi
 * Deli's tracing of a front view (`preview`, D-111) the chosen samples can be tried on it. A piece of one part has one
 * palette, its maker's groups, and `?fin=`.
 *
 * What the page reads (D-103): the product's own record; its collection, maker and designer from the cards the listing
 * tables hold (the sanitary collection's and the sanitary category's mappings); the pieces that go with it from the same
 * cards; and the request band's two showrooms. No other record is read where the tables hold the cards.
 *
 * A photograph is tied to a finish only where the record says so (`finishes[].image`); a photograph of a pair names one
 * finish of the other part in its caption as well (Itaca 128's «Avena / Rovere sbiancato»). One finish's photograph is
 * never shown under another's name: without its own, the page shows the front view labelled as a reference, with the
 * maker's own round sample beside it.
 *
 * What other families already do is called, not copied: the reading helpers, the request band's island and the trail's
 * category name (inc/tile-collection.php), a size as the sanitary pages print it (inc/sanitary-collection.php), and the
 * sanitary mappings' material, size and code rules (the plugin's inc/listing/families/). Those files are locked; nothing
 * here changes them. Nothing here writes to the database. A template names no record.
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

/** The listing families whose cards the page reads. */
const AFOIDELI_SANPROD_SET_FAMILY = 'sanitary-collection';
const AFOIDELI_SANPROD_CAT_FAMILY = 'sanitary-category';

/**
 * The page's words: the approved proposal's wording table (its notes, section 5) and the site's own messages where it
 * has them. A word the page shows from a record is the record's.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_sanprod_labels( $lang ) {
	$el = array(
		'save'            => 'Αποθήκευση',
		'saved'           => 'Στη λίστα',
		'save_card'       => 'Αποθήκευση',
		'photos'          => 'Φωτογραφίες',
		'enlarge'         => 'Μεγέθυνση',
		'close'           => 'Κλείσιμο',
		'previous'        => 'Προηγούμενη φωτογραφία',
		'next'            => 'Επόμενη φωτογραφία',
		'in_context'      => 'Στον χώρο',
		'front'           => 'Πρόσοψη',
		'reference'       => 'Ενδεικτική φωτογραφία',
		'pending'         => 'Εικόνα σε αναμονή',
		'code'            => 'Κωδικός',
		'copy'            => 'Αντιγραφή κωδικού',
		'copied'          => 'Αντιγράφηκε',
		'design'          => 'Σχεδιασμός',
		'finish'          => 'Φινίρισμα',
		'names'           => 'Ονόματα',
		'not_found'       => 'Δεν βρέθηκε το φινίρισμα του συνδέσμου. Επιλέξτε από τα παρακάτω.',
		'not_found_pair'  => 'Δεν βρέθηκε κάποιο από τα φινιρίσματα του συνδέσμου. Ελέγξτε την επιλογή σας.',
		'enquire'         => 'Ρωτήστε μας',
		'files'           => 'Τεχνικά αρχεία',
		'choose_file'     => 'Επιλέξτε το αρχείο που θέλετε να ζητήσετε.',
		'download'        => 'Λήψη',
		'from_collection' => 'Από τη συλλογή %s',
		'view_collection' => 'Όλη η συλλογή',
		'basin'           => 'Νιπτήρας',
		'cabinet'         => 'Έπιπλο',
		'towel-rail'      => 'Πετσετοκρεμάστρα',
		'try'             => 'Δοκιμή χρωμάτων',
		'illustrative'    => 'Ενδεικτική απεικόνιση',
		'reset'           => 'Αρχική επιλογή',
		'certainty'       => 'Επιβεβαιώνουμε τον συνδυασμό με το εργοστάσιο κατόπιν αιτήματος.',
		'business'        => 'Αφοί Δελή',
	);
	$en = array(
		'save'            => 'Save',
		'saved'           => 'Saved',
		'save_card'       => 'Save',
		'photos'          => 'Photographs',
		'enlarge'         => 'Enlarge',
		'close'           => 'Close',
		'previous'        => 'Previous photo',
		'next'            => 'Next photo',
		'in_context'      => 'In context',
		'front'           => 'Front view',
		'reference'       => 'Reference photo',
		'pending'         => 'Image pending',
		'code'            => 'Code',
		'copy'            => 'Copy code',
		'copied'          => 'Copied',
		'design'          => 'Design',
		'finish'          => 'Finish',
		'names'           => 'Names',
		'not_found'       => 'The linked finish was not found. Choose a finish below.',
		'not_found_pair'  => 'A linked finish was not found. Please check your selection.',
		'enquire'         => 'Enquire',
		'files'           => 'Technical files',
		'choose_file'     => 'Choose a file to request.',
		'download'        => 'Download',
		'from_collection' => 'From the collection %s',
		'view_collection' => 'View collection',
		'basin'           => 'Washbasin',
		'cabinet'         => 'Cabinet',
		'towel-rail'      => 'Towel rail',
		'try'             => 'Try finishes',
		'illustrative'    => 'Illustrative preview',
		'reset'           => 'Reset finishes',
		'certainty'       => 'We can confirm this pairing with the manufacturer on request.',
		'business'        => 'Afoi Deli',
	);
	$labels            = 'en' === $lang ? $en : $el;
	$labels['pending'] = afoideli_word( $lang, 'ds.imagePending', $labels['pending'] );
	return $labels;
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * Whether a record is one of this family's: a product of the sanitary category, its own or its collection's.
 *
 * @param mixed $record A record.
 * @return bool
 */
function afoideli_sanprod_is_family( $record ) {
	if ( ! is_array( $record ) ) {
		return false;
	}
	$category = $record['category'] ?? null;
	if ( ! is_string( $category ) || '' === $category ) {
		$collection = is_string( $record['collection'] ?? null ) ? afoideli_record( 'collection', $record['collection'] ) : null;
		$category   = is_array( $collection ) ? ( $collection['category'] ?? null ) : null;
	}
	return AFOIDELI_SANPROD_CATEGORY === $category;
}

/**
 * The sanitary product a request asks for, or null: /products/<slug>, a published product of the category, in the
 * request's language.
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ record, uid, langs ].
 */
function afoideli_sanprod_route( $request ) {
	static $hits = array();
	if ( ! function_exists( 'afoideli_record' ) || ! function_exists( 'afoideli_tc_posts' ) || ! post_type_exists( 'afd_product' ) ) {
		return null;
	}
	if ( ! is_array( $request ) || ! isset( $request['lang'] ) || ! preg_match( '#^/products/([a-z0-9]+(?:-[a-z0-9]+)*)$#', (string) ( $request['key'] ?? '' ), $match ) ) {
		return null;
	}
	$key = (string) $request['lang'] . ':' . $match[1];
	if ( array_key_exists( $key, $hits ) ) {
		return $hits[ $key ];
	}
	$hits[ $key ] = null;
	$found        = afoideli_sanprod_find( $match[1] );
	if ( null !== $found && in_array( (string) $request['lang'], $found['langs'], true ) ) {
		$hits[ $key ] = $found;
	}
	return $hits[ $key ];
}

/**
 * The record a slug names and the languages it is published in; null when it is not a published sanitary product.
 *
 * @param string $slug A product's slug.
 * @return array|null [ record, uid, langs ].
 */
function afoideli_sanprod_find( $slug ) {
	static $found = array();
	if ( array_key_exists( $slug, $found ) ) {
		return $found[ $slug ];
	}
	$found[ $slug ] = null;
	$posts          = get_posts(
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
	$uid = get_post_meta( (int) $posts[0], '_afd_uid', true );
	if ( ! is_string( $uid ) || '' === $uid ) {
		return null;
	}
	$record = afoideli_record( 'product', $uid );
	if ( ! afoideli_sanprod_is_family( $record ) || $slug !== ( $record['slug'] ?? null ) ) {
		return null;
	}
	$langs = array();
	foreach ( afoideli_tc_posts( 'afd_product', '_afd_uid', $uid ) as $post_id ) {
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
 * The router's filter afoideli_family_route (inc/router.php): a sanitary product where no family before it answered.
 *
 * @param array|null $family  What an earlier family answered, or null.
 * @param array      $request afoideli_current_request().
 * @return array|null
 */
function afoideli_sanprod_family_route( $family, $request ) {
	if ( null !== $family ) {
		return $family;
	}
	$hit = afoideli_sanprod_route( $request );
	return null === $hit ? null : array_merge( $hit, array( 'page' => 'afoideli_sanprod_page' ) );
}
add_filter( 'afoideli_family_route', 'afoideli_sanprod_family_route', 10, 2 );

/**
 * Every value of each of the page's keys in the address as it came (a key given twice is two values; an array value,
 * `fin[]=…`, is an unknown one). Read only to be compared with the record's finish ids.
 *
 * @return array<string, string[]> Key → values, for the keys present.
 */
function afoideli_sanprod_query() {
	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- compared with the record's ids only, never printed.
	$query = isset( $_SERVER['QUERY_STRING'] ) ? (string) wp_unslash( $_SERVER['QUERY_STRING'] ) : '';
	$keys  = array_merge( array( 'fin' ), array_values( AFOIDELI_SANPROD_KEYS ) );
	$asked = array();
	foreach ( '' === $query ? array() : explode( '&', $query ) as $pair ) {
		$parts = explode( '=', $pair, 2 );
		$key   = urldecode( $parts[0] );
		foreach ( $keys as $own ) {
			if ( $own === $key ) {
				$asked[ $own ][] = isset( $parts[1] ) ? sanitize_text_field( urldecode( $parts[1] ) ) : '';
			} elseif ( str_starts_with( $key, $own . '[' ) ) {
				$asked[ $own ][] = '';
			}
		}
	}
	return $asked;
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
	$lang  = $request['lang'];
	$frame = afoideli_pack_page( $lang, '/__frame' );
	if ( null === $frame ) {
		return null;
	}
	$model = afoideli_sanprod_model( $hit, $lang, afoideli_sanprod_query() );

	ob_start();
	$afoideli_sanprod = $model;
	include get_template_directory() . '/views/sanitary-product.php';
	$main = (string) ob_get_clean();

	return array(
		'key'     => $request['key'],
		'lang'    => $lang,
		'status'  => 200,
		'head'    => afoideli_sanprod_head( $model, $frame ),
		'css'     => $frame['css'],
		'pre'     => $frame['pre'],
		'main'    => $main,
		'post'    => $frame['post'],
		'islands' => (object) $model['islands'],
		'family'  => AFOIDELI_SANPROD_FAMILY,
		'query'   => $model['selection_query'],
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
		'url'      => afoideli_tc_media( $picture['src'] ),
		'width'    => (int) ( $picture['width'] ?? 0 ),
		'height'   => (int) ( $picture['height'] ?? 0 ),
		'alt'      => afoideli_tc_text( $picture['alt'] ?? '', $lang ),
		'caption'  => afoideli_tc_text( $picture['caption'] ?? '', $lang ),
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
		$name = trim( afoideli_tc_text( $finish['name'] ?? '', $lang ) );
		if ( '' === $name ) {
			$name = trim( afoideli_tc_text( $finish['name'] ?? '', 'en' ) );
		}
		if ( '' === $name ) {
			continue;
		}
		$note     = trim( afoideli_tc_text( $finish['note'] ?? '', $lang ) );
		$material = afoideli_sanprod_material( $finish );
		$image    = $finish['image'] ?? null;
		$finishes[] = array(
			'id'       => $finish['id'],
			'name'     => $name,
			'english'  => trim( afoideli_tc_text( $finish['name'] ?? '', 'en' ) ),
			'swatch'   => is_string( $finish['swatch'] ?? null ) && '' !== $finish['swatch'] ? $finish['swatch'] : '',
			'sample'   => is_string( $finish['swatch'] ?? null ) && '' !== $finish['swatch'] ? afoideli_tc_media( $finish['swatch'] ) : '',
			'group'    => trim( afoideli_tc_text( $finish['group'] ?? '', $lang ) ),
			'material' => $material,
			'part'     => afoideli_sanprod_part_of( $material ),
			'code'     => '' !== $note && preg_match( '/^[A-Za-z0-9][A-Za-z0-9.\-]*$/', $note ) ? $note : '',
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
		$caption = trim( afoideli_tc_text( $record['gallery'][ $at ]['caption'] ?? '', 'en' ) . ' ' . afoideli_tc_text( $record['gallery'][ $at ]['alt'] ?? '', 'en' ) );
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
		// A group named as its palette (a ceramic part's one ceramic, a towel rail's) is not named twice.
		foreach ( $groups as $key => $group ) {
			if ( $parted && 1 === count( $groups ) && mb_strtolower( $group['name'], 'UTF-8' ) === mb_strtolower( $title, 'UTF-8' ) ) {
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
 * finish with its own photograph; else the first. Whether the address asked for one it does not hold.
 *
 * @param array $palettes afoideli_sanprod_palettes().
 * @param array $shown    afoideli_sanprod_shown().
 * @param array $asked    afoideli_sanprod_query().
 * @return array{0: array<string, string>, 1: bool} [ part → finish id, unknown ].
 */
function afoideli_sanprod_selection( $palettes, $shown, $asked ) {
	$chosen  = array();
	$unknown = false;
	$parts   = array();
	foreach ( $palettes as $palette ) {
		$parts[] = $palette['part'];
	}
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
 * The gallery as the page shows it: the photograph of the opening selection first, then the other photographs of
 * finishes, then the other pictures, the front view (the card) last, which a finish without a photograph of its own is
 * shown on, labelled as a reference. Each picture with what it shows and the words it is named by.
 *
 * @param array  $record   The product's record.
 * @param array  $finishes afoideli_sanprod_finishes().
 * @param array  $shown    afoideli_sanprod_shown().
 * @param array  $chosen   afoideli_sanprod_selection()[0].
 * @param string $lang     "el" or "en".
 * @param array  $labels   afoideli_sanprod_labels().
 * @return array{0: array<int, array>, 1: int} [ the pictures, the place of the front view ].
 */
function afoideli_sanprod_gallery( $record, $finishes, $shown, $chosen, $lang, $labels ) {
	$names = array();
	foreach ( $finishes as $finish ) {
		$names[ $finish['id'] ] = $finish['name'];
	}
	$card    = afoideli_sanprod_picture( $record['media']['card'] ?? null, $lang );
	$first   = array();
	$finish  = array();
	$others  = array();
	$front   = null;
	$seen    = array();
	foreach ( is_array( $record['gallery'] ?? null ) ? $record['gallery'] : array() as $at => $picture ) {
		$shot = afoideli_sanprod_picture( $picture, $lang );
		if ( null === $shot || isset( $seen[ $shot['src'] ] ) ) {
			continue;
		}
		$seen[ $shot['src'] ] = true;
		$tied                 = $shown[ $at ] ?? array();
		$shot['at']           = $at;
		$shot['shows']        = $tied;
		$shot['studio']       = null !== $card && $card['src'] === $shot['src'];
		$words                = array();
		foreach ( $tied as $id ) {
			$words[] = $names[ $id ] ?? '';
		}
		$words           = array_filter( $words, 'strlen' );
		$shot['subject'] = array() !== $words ? implode( ' / ', $words ) : ( $shot['studio'] ? $labels['front'] : $labels['in_context'] );
		if ( $shot['studio'] ) {
			$front = $shot;
		} elseif ( array() !== $tied && array() === array_diff_assoc( $tied, $chosen ) && count( $tied ) === count( $chosen ) && array() === $first ) {
			$first[] = $shot;
		} elseif ( array() !== $tied ) {
			$finish[] = $shot;
		} else {
			$others[] = $shot;
		}
	}
	if ( null === $front && null !== $card && ! isset( $seen[ $card['src'] ] ) ) {
		$front = array_merge(
			$card,
			array(
				'at'      => -1,
				'shows'   => array(),
				'studio'  => true,
				'subject' => $labels['front'],
			)
		);
	}
	$gallery = array_merge( $first, $finish, $others, null === $front ? array() : array( $front ) );
	return array( $gallery, null === $front ? 0 : count( $gallery ) - 1 );
}

/**
 * The «Try finishes» preview (D-111), where the record holds Afoi Deli's tracing, every part of the piece is traced
 * and every traced part is one of the piece's: the front view and each part's layer, with its outline, sample placement,
 * wooden panels and shade as CSS. Null otherwise: the page then has photographs and choices only.
 *
 * @param array  $record The product's record.
 * @param array  $parts  The parts of the piece, in order.
 * @param string $lang   "el" or "en".
 * @return array|null image, layers.
 */
function afoideli_sanprod_preview( $record, $parts, $lang ) {
	$preview = is_array( $record['preview'] ?? null ) ? $record['preview'] : null;
	if ( null === $preview || count( $parts ) < 2 || ! is_int( $preview['image'] ?? null ) ) {
		return null;
	}
	$image = afoideli_sanprod_picture( $record['gallery'][ $preview['image'] ] ?? null, $lang );
	if ( null === $image ) {
		return null;
	}
	$number = static function ( $value ) {
		return rtrim( rtrim( sprintf( '%.3F', (float) $value ), '0' ), '.' );
	};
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
		$style  = array(
			'clip-path:polygon(' . implode( ', ', $points ) . ')',
			'--sp-x:' . $number( $sample['x'] ?? 0 ) . '%',
			'--sp-y:' . $number( $sample['y'] ?? 0 ) . '%',
			'--sp-scale:' . $number( $sample['scale'] ?? 1 ),
		);
		if ( is_array( $entry['shade'] ?? null ) ) {
			$shade   = $entry['shade'];
			$style[] = '--sp-shade:ellipse(' . $number( $shade['rx'] ?? 0 ) . '% ' . $number( $shade['ry'] ?? 0 ) . '% at ' . $number( $shade['x'] ?? 0 ) . '% ' . $number( $shade['y'] ?? 0 ) . '%)';
		}
		$panels = array();
		foreach ( is_array( $entry['panels'] ?? null ) ? $entry['panels'] : array() as $panel ) {
			$panels[] = array( $number( $panel['width'] ?? 0 ), $number( $panel['x'] ?? 50 ) );
		}
		$layers[ $part ] = array(
			'part'   => $part,
			'style'  => implode( ';', $style ),
			'shade'  => is_array( $entry['shade'] ?? null ),
			'panels' => $panels,
		);
	}
	if ( count( $layers ) !== count( $parts ) ) {
		return null;
	}
	$ordered = array();
	foreach ( $parts as $part ) {
		$ordered[] = $layers[ $part ];
	}
	return array(
		'image'  => $image,
		'layers' => $ordered,
	);
}

/**
 * The facts beside the piece: its size, as the sanitary pages print it, under its record's label; its code, where it is
 * one code as printed, and every other key fact that names codes; its designer, from its collection; its other key
 * facts; and, apart, a note of its maker's (a caution) and its features.
 *
 * @param array  $record   The product's record.
 * @param string $designer The collection's designer, or "".
 * @param string $lang     "el" or "en".
 * @param array  $labels   afoideli_sanprod_labels().
 * @return array{facts: array<int, array>, code: string, notes: string[], features: string[]}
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
				'code'  => false,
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
			'code'  => true,
		);
	}
	foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $at => $row ) {
		if ( in_array( $at, $used, true ) || ! is_array( $row ) ) {
			continue;
		}
		$english = strtolower( trim( afoideli_tc_text( $row['label'] ?? '', 'en' ) ) );
		$label   = trim( afoideli_tc_text( $row['label'] ?? '', $lang ) );
		$value   = trim( afoideli_tc_text( $row['value'] ?? '', $lang ) );
		if ( '' === $label || '' === $value ) {
			continue;
		}
		if ( 'note' === $english ) {
			$notes[] = $value;
			continue;
		}
		$facts[] = array(
			'label' => $label,
			'value' => $value,
			'code'  => false,
		);
	}
	if ( '' !== $designer ) {
		$facts[] = array(
			'label' => $labels['design'],
			'value' => $designer,
			'code'  => false,
		);
	}
	$features = array();
	foreach ( is_array( $record['features'] ?? null ) ? $record['features'] : array() as $feature ) {
		$text = trim( afoideli_tc_text( $feature, $lang ) );
		if ( '' !== $text ) {
			$features[] = $text;
		}
	}
	return array(
		'facts'    => $facts,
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
 * @return array<int, array> Each: label, type, url.
 */
function afoideli_sanprod_files( $record, $lang ) {
	$first = array();
	$rest  = array();
	foreach ( is_array( $record['downloads'] ?? null ) ? $record['downloads'] : array() as $file ) {
		$label = is_array( $file ) ? trim( afoideli_tc_text( $file['label'] ?? '', $lang ) ) : '';
		if ( '' === $label ) {
			continue;
		}
		$entry = array(
			'label' => $label,
			'type'  => is_string( $file['type'] ?? null ) ? $file['type'] : '',
			'url'   => 'available' === ( $file['status'] ?? '' ) && is_string( $file['file'] ?? null ) && '' !== $file['file'] ? afoideli_tc_media( $file['file'] ) : '',
		);
		if ( 'technical sheet' === strtolower( trim( afoideli_tc_text( $file['label'] ?? '', 'en' ) ) ) ) {
			$first[] = $entry;
		} else {
			$rest[] = $entry;
		}
	}
	return array_merge( $first, $rest );
}

/**
 * The pieces that go with it (`related`), each from the cards of the listing tables: the category's card (its picture,
 * its type, its finishes) and its collection's card (its name on its collection's page, its size and code). A piece
 * that is not a published card of the category is left out. Each says which of this piece's finishes it documents too,
 * the same finish by its id and its sample, so that its link can carry the selection.
 *
 * @param array  $record   The product's record.
 * @param array  $finishes afoideli_sanprod_finishes().
 * @param string $lang     "el" or "en".
 * @return array<int, array> Each: id, name, path, size, code, picture, contain, matches.
 */
function afoideli_sanprod_related( $record, $finishes, $lang ) {
	$prefix  = 'en' === $lang ? '/en' : '';
	$own     = array();
	foreach ( $finishes as $finish ) {
		$own[ $finish['id'] ] = $finish['swatch'];
	}
	$related = array();
	foreach ( is_array( $record['related'] ?? null ) ? $record['related'] : array() as $ref ) {
		$id = is_array( $ref ) && 'product' === ( $ref['type'] ?? null ) && is_string( $ref['id'] ?? null ) ? $ref['id'] : '';
		if ( '' === $id || isset( $related[ $id ] ) ) {
			continue;
		}
		$card = afoideli_sanprod_card( AFOIDELI_SANPROD_CAT_FAMILY, $lang, '', 'product', $id );
		if ( null === $card || ! is_string( $card['slug'] ?? null ) || '' === $card['slug'] ) {
			continue;
		}
		$set     = is_string( $card['set'] ?? null ) ? $card['set'] : '';
		$entry   = '' !== $set ? afoideli_sanprod_card( AFOIDELI_SANPROD_SET_FAMILY, $lang, $set, 'product', $id ) : null;
		$matches = array();
		foreach ( (array) ( $card['chart'] ?? array() ) as $chart ) {
			$finish = is_array( $chart ) ? (string) ( $chart[1] ?? '' ) : '';
			if ( '' !== $finish && array_key_exists( $finish, $own ) && $own[ $finish ] === (string) ( $chart[3] ?? '' ) ) {
				$matches[] = $finish;
			}
		}
		$picture = is_array( $card['picture'] ?? null ) ? $card['picture'] : array();
		$type    = trim( (string) ( $card['type'] ?? '' ) );
		$name    = null !== $entry && '' !== trim( (string) ( $entry['line'] ?? '' ) ) ? (string) $entry['line'] : ( '' !== $type ? $type : (string) ( $card['name'] ?? '' ) );
		$related[ $id ] = array(
			'id'      => $id,
			'name'    => $name,
			'title'   => implode( ' · ', array_filter( array( null !== $entry ? (string) ( $entry['set_name'] ?? '' ) : '', $name ), 'strlen' ) ),
			'brand'   => is_array( $card['brand'] ?? null ) ? (string) ( $card['brand']['name'] ?? '' ) : '',
			'path'    => $prefix . '/products/' . $card['slug'],
			'size'    => null !== $entry ? afoideli_sancol_size( (string) ( $entry['size'] ?? '' ) ) : '',
			'code'    => null !== $entry ? (string) ( $entry['code'] ?? '' ) : '',
			'picture' => array(
				'url'    => afoideli_tc_media( '' !== ( $picture['src'] ?? '' ) ? $picture['src'] : null ),
				'width'  => (int) ( $picture['width'] ?? 0 ),
				'height' => (int) ( $picture['height'] ?? 0 ),
				'alt'    => (string) ( $picture['alt'] ?? '' ),
			),
			'contain' => ! empty( $card['contain'] ),
			'matches' => $matches,
		);
	}
	return array_values( $related );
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
	$type = trim( afoideli_tc_text( $record['type'] ?? '', $lang ) );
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
	list( $gallery, $reference ) = afoideli_sanprod_gallery( $record, $finishes, $shown, $chosen, $lang, $labels );

	$by_id = array();
	foreach ( $finishes as $finish ) {
		$by_id[ $finish['id'] ] = $finish;
	}
	$query = array();
	$names = array();
	foreach ( $palettes as $palette ) {
		if ( isset( $chosen[ $palette['part'] ] ) ) {
			$query[ $palette['key'] ] = $chosen[ $palette['part'] ];
			$names[]                  = $by_id[ $chosen[ $palette['part'] ] ]['name'];
		}
	}
	// The code the page opens on: the chosen finish's own, where it has one, else the product's.
	$facts = afoideli_sanprod_facts( $record, $designer, $lang, $labels );
	$first = isset( $chosen[''] ) ? $by_id[ $chosen[''] ] : null;
	$code  = null !== $first && '' !== $first['code'] ? $first['code'] : $facts['code'];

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
		'type'            => $type,
		'path'            => $path,
		'brand'           => $brand,
		'coll'            => $coll,
		'summary'         => trim( afoideli_tc_text( $record['summary'] ?? '', $lang ) ),
		'facts'           => $facts['facts'],
		'code'            => $code,
		'base_code'       => $facts['code'],
		'notes'           => $facts['notes'],
		'features'        => $facts['features'],
		'parted'          => $parted,
		'parts'           => $parts,
		'palettes'        => $palettes,
		'finish_count'    => count( $finishes ),
		'chosen'          => $chosen,
		'chosen_names'    => $names,
		'unknown'         => $unknown,
		'gallery'         => $gallery,
		'reference'       => $reference,
		'preview'         => $parted ? afoideli_sanprod_preview( $record, $parts, $lang ) : null,
		'files'           => afoideli_sanprod_files( $record, $lang ),
		'related'         => afoideli_sanprod_related( $record, $finishes, $lang ),
		'picture'         => $card_picture,
		'crumbs'          => afoideli_sanprod_crumbs( $record, $lang, $prefix, $coll, '' !== $type ? $type : $name ),
		'request'         => 'info',
		// The address's own selection, kept on the other language's link; none when it asked for none, or for one the
		// record does not hold.
		'selection_query' => array() === $query || array() === $asked || $unknown ? '' : http_build_query( $query, '', '&', PHP_QUERY_RFC3986 ),
	);

	// The islands the theme's scripts read: the save toggles (the piece, then each related piece) and the form.
	$model['band'] = afoideli_tc_band( $model );
	$saves         = array(
		array(
			'variant' => 'secondary',
			'item'    => array(
				'id'    => $uid,
				'kind'  => 'product',
				'name'  => $line,
				'brand' => $brand['name'],
				'href'  => $path,
				'image' => null !== $card_picture ? $card_picture['url'] : null,
			),
		),
	);
	foreach ( $model['related'] as $piece ) {
		$saves[] = array(
			'item' => array(
				'id'    => $piece['id'],
				'kind'  => 'product',
				'name'  => '' !== $piece['title'] ? $piece['title'] : $piece['name'],
				'brand' => $piece['brand'],
				'href'  => $piece['path'],
				'image' => $piece['picture']['url'],
			),
		);
	}
	$model['islands'] = array(
		'SaveToggle'      => $saves,
		'LiveEnquiryForm' => array( $model['band']['props'] ),
	);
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
	$crumbs = array(
		array(
			'label' => afoideli_word( $lang, 'site.common.home', 'en' === $lang ? 'Home' : 'Αρχική' ),
			'path'  => '' === $prefix ? '/' : '/en',
		),
	);
	$label  = afoideli_tc_category_name( AFOIDELI_SANPROD_CATEGORY, $lang );
	if ( null !== $label ) {
		$crumbs[] = array(
			'label' => $label,
			'path'  => $prefix . '/categories/' . AFOIDELI_SANPROD_CATEGORY,
		);
	}
	if ( null !== $coll && null !== $coll['path'] && '' !== $coll['name'] ) {
		$crumbs[] = array(
			'label' => $coll['name'],
			'path'  => $coll['path'],
		);
	}
	$crumbs[] = array(
		'label' => $current,
		'path'  => null,
	);
	unset( $record );
	return $crumbs;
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
	$seo    = is_array( $record['seo'] ?? null ) ? $record['seo'] : array();

	$title = afoideli_tc_text( $seo['title'] ?? '', $lang );
	if ( '' === $title ) {
		$title = implode( ' · ', array_filter( array( $model['title'], $model['brand']['name'], $model['labels']['business'] ), 'strlen' ) );
	}
	$description = afoideli_tc_text( $seo['description'] ?? '', $lang );
	if ( '' === $description ) {
		$description = afoideli_sanprod_description( $model );
	}

	$el         = '/products/' . $record['slug'];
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

	$picture   = $model['picture'];
	$canonical = afoideli_url( $model['path'] );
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

	// The opening photograph is the page's largest picture.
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
		'canonical'   => $model['path'],
		'alternates'  => $alternates,
		'og'          => $og,
		'preload'     => $preload,
		'noindex'     => 'production' !== afoideli_stage() || ! $published,
		'ld'          => afoideli_sanprod_structured_data( $model, $description, $canonical, $picture ),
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
	$plain = static function ( $text ) {
		return trim( (string) preg_replace( '/\s+/u', ' ', str_replace( "\u{00A0}", ' ', (string) $text ) ) );
	};
	if ( '' !== $model['summary'] ) {
		return $plain( $model['summary'] );
	}
	$line  = implode( ' · ', array_unique( array_filter( array( (string) ( $model['record']['name'] ?? '' ), $model['type'], null !== $model['coll'] ? $model['coll']['name'] : '', $model['brand']['name'] ), 'strlen' ) ) );
	$parts = array( $line . '.' );
	foreach ( $model['facts'] as $fact ) {
		$parts[] = $fact['label'] . ': ' . $fact['value'] . '.';
	}
	if ( $model['finish_count'] > 0 ) {
		$parts[] = $model['labels']['finish'] . ': ' . $model['finish_count'] . '.';
	}
	return $plain( implode( ' ', $parts ) );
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
	$product = array(
		'@type' => 'Product',
		'@id'   => $canonical . '#product',
		'name'  => $model['title'],
		'url'   => $canonical,
		'brand' => array(
			'@type' => 'Brand',
			'name'  => $model['brand']['name'],
			'url'   => afoideli_url( $model['brand']['path'] ),
		),
	);
	if ( '' !== $model['type'] ) {
		$product['category'] = $model['type'];
	}
	if ( null !== $picture ) {
		$product['image'] = $picture['url'];
	}
	if ( '' !== $model['summary'] ) {
		$product['description'] = $model['summary'];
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
			array(
				'@type'       => 'ItemPage',
				'@id'         => $canonical . '#page',
				'url'         => $canonical,
				'name'        => $model['title'],
				'description' => $description,
				'inLanguage'  => $model['lang'],
				'mainEntity'  => array( '@id' => $canonical . '#product' ),
				'breadcrumb'  => array( '@id' => $canonical . '#breadcrumb' ),
			),
			$product,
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
 * What a request names when it comes from a sanitary product's page with a selection (inc/enquiry/site.php asks this
 * before the sanitary collection's resolver, which names the page without one): the piece in its finish, `?fin=<id>`,
 * «Ceramica Cielo Itaca wall-hung - rimless · Agave», with the finish's own code where it has one; or, of a piece of
 * several parts, in one finish of each, `?bas=…&cab=…`, «… · Avena / Rovere sbiancato», in Greek as the pack's answers
 * are. A query of any other shape names nothing: nothing is repaired.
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
	$given = array();
	foreach ( explode( '&', $query ) as $pair ) {
		$bits = explode( '=', $pair, 2 );
		$key  = urldecode( $bits[0] );
		$part = array_search( $key, $keys, true );
		if ( false === $part || isset( $given[ $part ] ) || ! isset( $bits[1] ) ) {
			return false;
		}
		$given[ $part ] = urldecode( $bits[1] );
	}
	if ( count( $given ) !== count( $keys ) ) {
		return false;
	}
	$names = array();
	$code  = '';
	$canon = array();
	foreach ( $keys as $part => $key ) {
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
		$names[]       = $hit['name'];
		$canon[ $key ] = $hit['id'];
		if ( '' === $part ) {
			$code = $hit['code'];
		}
	}
	$maker = function_exists( 'afoideli_sancol_maker_name' ) ? afoideli_sancol_maker_name( (string) ( $record['brand'] ?? '' ) ) : (string) ( $record['brand'] ?? '' );
	return array(
		'key'   => $greek . '?' . http_build_query( $canon, '', '&', PHP_QUERY_RFC3986 ),
		'label' => implode( ' · ', array_filter( array( trim( $maker . ' ' . (string) ( $record['name'] ?? '' ) ), implode( ' / ', $names ), $code ), 'strlen' ) ),
	);
}

// ------------------------------------------------------------------------------------------------- hooks

/**
 * Whether the current page is one of this family.
 *
 * @return bool
 */
function afoideli_sanprod_is_current() {
	$page = afoideli_page();
	return is_array( $page ) && AFOIDELI_SANPROD_FAMILY === ( $page['family'] ?? null );
}

/**
 * The family's sheet, after the theme's own, on this family's pages only.
 */
function afoideli_sanprod_enqueue() {
	if ( ! afoideli_sanprod_is_current() ) {
		return;
	}
	$file = 'assets/css/sanitary-product.css';
	wp_enqueue_style( 'afoideli-sanitary-product', get_template_directory_uri() . '/' . $file, array( 'afoideli-menu' ), afoideli_asset_version( $file ) );
}
add_action( 'wp_enqueue_scripts', 'afoideli_sanprod_enqueue', 21 );

/**
 * The family's script, after the theme's own, on this family's pages only.
 *
 * @param string[]   $files  Paths relative to the theme.
 * @param array|null $record The page record.
 * @return string[]
 */
function afoideli_sanprod_scripts( $files, $record ) {
	if ( is_array( $record ) && AFOIDELI_SANPROD_FAMILY === ( $record['family'] ?? null ) ) {
		$files[] = 'assets/js/sanitary-product.js';
	}
	return $files;
}
add_filter( 'afoideli_page_scripts', 'afoideli_sanprod_scripts', 10, 2 );

/**
 * The language links of the footer keep the address's selection: /en/products/x?fin=….
 *
 * @param string     $url    The page's address in that language.
 * @param string     $lang   The language.
 * @param array|null $record The page record.
 * @return string
 */
function afoideli_sanprod_alt_url( $url, $lang, $record ) {
	if ( ! is_array( $record ) || AFOIDELI_SANPROD_FAMILY !== ( $record['family'] ?? null ) || '' === ( $record['query'] ?? '' ) ) {
		return $url;
	}
	if ( ! isset( $record['head']['alternates'][ $lang ] ) ) {
		return $url;
	}
	return $url . '?' . $record['query'];
}
add_filter( 'afoideli_alt_url', 'afoideli_sanprod_alt_url', 10, 3 );
