<?php
/**
 * The tap product page family (docs/design/pages/TAP_PRODUCT.md): every product whose record has `category: taps` (or,
 * without a category of its own, whose collection has), drawn from its record at /products/<slug>/ and
 * /en/products/<slug>/.
 *
 * It joins the theme as the tile product sheet and the tap collection do (D-042, D-050): the router's filter
 * afoideli_family_route asks afoideli_tp_family_route() where no family before it answered; the hit names
 * afoideli_tp_page(), which builds a page record of the pack's shape (key, lang, head, css, pre, main, post, islands),
 * printed by views/pack-page.php. `main` is views/tap-product.php; the request band is views/enquiry-band.php. The head
 * tags are the theme's, built here (D-024, D-031's road).
 *
 * The finish selection (the specification, "The finish selection"): one finish is chosen at a time, from `?fin=<finish
 * id>` where the address holds exactly one value the record lists, else the finish whose own photograph is the product's
 * card, else the first finish with a photograph of its own, else the first finish. A finish shows its own photograph
 * (`finishes[].image`, a position in `gallery`), else the product's own picture that no finish names, else the theme's
 * placeholder: one finish's photograph is never shown under another finish's name.
 *
 * What other families already do is called, not copied: the reading helpers, the request band's island and the file key
 * (inc/tile-collection.php), a tap collection's route (inc/tap-collection.php). Those files are locked; nothing here
 * changes them. Nothing here writes to the database. A template names no record.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it. */
const AFOIDELI_TP_FAMILY = 'tap-product';

/**
 * The family's interface words, from the specification's "Labels" table. Content never comes from here.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_tp_labels( $lang ) {
	$el = array(
		'specs'        => 'Τεχνικά χαρακτηριστικά',
		'files'        => 'Σχέδια και οδηγίες',
		'versions'     => 'Εκδόσεις',
		'versions_by'  => 'Εκδόσεις ανά %s',
		'enlarge'      => 'Μεγέθυνση εικόνας',
		'close'        => 'Κλείσιμο',
		'pending'      => 'Εικόνα σε αναμονή',
		'finish'       => 'Φινίρισμα',
		'finish_of'    => 'Φινίρισμα · %s',
		'other'        => 'Άλλες εκδόσεις',
		'save'         => 'Προσθήκη στη λίστα επιλογών',
		'save_short'   => 'Αποθήκευση',
		'saved'        => 'Στη λίστα',
		'designer'     => 'Σχεδιασμός',
		'compare'      => 'Σύγκριση',
		'compare_t'    => 'Σύγκριση φινιρισμάτων',
		'first'        => 'Πρώτο φινίρισμα',
		'second'       => 'Δεύτερο φινίρισμα',
		'select'       => 'Επιλογή',
		'maker_code'   => 'Κωδικός %s',
		'both'         => 'Το σετ περιλαμβάνει και τα δύο μέρη.',
		'per_finish'   => '%s: ο κωδικός δίπλα σε κάθε φινίρισμα.',
		'enquire'      => 'Ζητήστε πληροφορίες',
		'copy'         => 'Αντιγραφή κωδικών',
		'copied'       => 'Οι κωδικοί αντιγράφηκαν.',
		'manual'       => 'Αντιγράψτε τους κωδικούς από εδώ',
		'not_found'    => 'Το φινίρισμα του συνδέσμου δεν αναγνωρίστηκε. Εμφανίζεται το φινίρισμα %s.',
		'flow'         => 'Παροχή νερού σε διαφορετικές πιέσεις',
		'source'       => 'Πηγή',
		'ask_all'      => 'Ζητήστε όλα τα αρχεία',
		'ask_some'     => 'Ζητήστε αρχεία',
		'select_all'   => 'Επιλογή όλων',
		'download'     => 'Λήψη',
		'collection'   => 'Όλη η συλλογή %s',
		'business'     => 'Αφοί Δελή',
		'finishes'     => 'Φινιρίσματα',
	);
	$en = array(
		'specs'        => 'Specifications',
		'files'        => 'Files',
		'versions'     => 'Variations',
		'versions_by'  => 'Versions by %s',
		'enlarge'      => 'Enlarge photograph',
		'close'        => 'Close',
		'pending'      => 'Image pending',
		'finish'       => 'Finish',
		'finish_of'    => 'Shown in %s',
		'other'        => 'Other versions',
		'save'         => 'Add to shortlist',
		'save_short'   => 'Save',
		'saved'        => 'Saved',
		'designer'     => 'Design by',
		'compare'      => 'Compare',
		'compare_t'    => 'Compare finishes',
		'first'        => 'First finish',
		'second'       => 'Second finish',
		'select'       => 'Select',
		'maker_code'   => '%s code',
		'both'         => 'Both pieces are included.',
		'per_finish'   => '%s: the reference beside each finish.',
		'enquire'      => 'Enquire',
		'copy'         => 'Copy references',
		'copied'       => 'References copied.',
		'manual'       => 'Copy the references from here',
		'not_found'    => 'This finish link is invalid. The %s finish is shown.',
		'flow'         => 'Flow rate by pressure',
		'source'       => 'Source',
		'ask_all'      => 'Request all files',
		'ask_some'     => 'Request files',
		'select_all'   => 'Select all',
		'download'     => 'Download',
		'collection'   => 'Explore the %s collection',
		'business'     => 'Afoi Deli',
		'finishes'     => 'Finishes',
	);
	return 'en' === $lang ? $en : $el;
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * Whether a product record is drawn by this family: its own `category`, or else its collection's, is `taps` (the rule
 * of docs/locks/README.md for a product without a category of its own).
 *
 * @param mixed $record A product record.
 * @return bool
 */
function afoideli_tp_is_family( $record ) {
	if ( ! is_array( $record ) ) {
		return false;
	}
	$category = $record['category'] ?? null;
	if ( ! is_string( $category ) || '' === $category ) {
		$collection = is_string( $record['collection'] ?? null ) ? afoideli_record( 'collection', $record['collection'] ) : null;
		$category   = is_array( $collection ) ? ( $collection['category'] ?? null ) : null;
	}
	return 'taps' === $category;
}

/**
 * The tap product a request asks for, or null: as afoideli_ps_route(), for a record of this family.
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ record, langs, page ]
 */
function afoideli_tp_route( $request ) {
	static $found = array();
	if ( ! function_exists( 'afoideli_record' ) || ! function_exists( 'afoideli_tc_posts' ) || ! post_type_exists( 'afd_product' ) ) {
		return null;
	}
	if ( ! is_array( $request ) || ! preg_match( '#^/products/([a-z0-9][a-z0-9-]*)$#', (string) ( $request['key'] ?? '' ), $match ) ) {
		return null;
	}
	$slug = $match[1];
	if ( ! array_key_exists( $slug, $found ) ) {
		$found[ $slug ] = afoideli_tp_find( $slug );
	}
	$hit = $found[ $slug ];
	return null !== $hit && in_array( $request['lang'], $hit['langs'], true ) ? $hit : null;
}

/**
 * The router's filter afoideli_family_route (inc/router.php): a tap product where no family before it answered.
 *
 * @param array|null $family  The answer so far.
 * @param array      $request afoideli_current_request().
 * @return array|null
 */
function afoideli_tp_family_route( $family, $request ) {
	return null !== $family ? $family : afoideli_tp_route( $request );
}
add_filter( 'afoideli_family_route', 'afoideli_tp_family_route', 10, 2 );

/**
 * The record a slug names and the languages it is published in; null when it is not a published tap product.
 *
 * @param string $slug A product's slug.
 * @return array|null
 */
function afoideli_tp_find( $slug ) {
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
	$uid = get_post_meta( (int) $posts[0], '_afd_uid', true );
	if ( ! is_string( $uid ) || '' === $uid ) {
		return null;
	}
	$record = afoideli_record( 'product', $uid );
	if ( ! afoideli_tp_is_family( $record ) || $slug !== ( $record['slug'] ?? null ) ) {
		return null;
	}
	$langs = array();
	foreach ( afoideli_tc_posts( 'afd_product', '_afd_uid', $uid ) as $post_id ) {
		$lang = get_post_meta( $post_id, '_afd_lang', true );
		if ( in_array( $lang, array( 'el', 'en' ), true ) && ! in_array( $lang, $langs, true ) ) {
			$langs[] = $lang;
		}
	}
	return array(
		'record' => $record,
		'langs'  => $langs,
		'page'   => 'afoideli_tp_page',
	);
}

// ------------------------------------------------------------------------------------------------- the page

/**
 * The page record of a tap product, of the shape of a page of the pack. Null when the frame cannot be read.
 *
 * @param array $hit     afoideli_tp_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_tp_page( $hit, $request ) {
	$lang  = $request['lang'];
	$frame = afoideli_pack_page( $lang, '/__frame' );
	if ( null === $frame ) {
		return null;
	}
	$model = afoideli_tp_model( $hit['record'], $lang, $hit['langs'], afoideli_tp_query() );

	ob_start();
	$afoideli_tprod = $model;
	include get_template_directory() . '/views/tap-product.php';
	$main = (string) ob_get_clean();

	return array(
		'key'     => $request['key'],
		'lang'    => $lang,
		'status'  => 200,
		'head'    => afoideli_tp_head( $model, $frame ),
		'css'     => $frame['css'],
		'pre'     => $frame['pre'],
		'main'    => $main,
		'post'    => $frame['post'],
		'islands' => (object) $model['islands'],
		'family'  => AFOIDELI_TP_FAMILY,
		'query'   => $model['selection_query'],
	);
}

/**
 * Every value of `fin` in the address as it came (a key given twice is two values). Read only to be compared with the
 * record's finish ids.
 *
 * @return string[]
 */
function afoideli_tp_query() {
	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- compared with the record's ids only, never printed.
	$query = isset( $_SERVER['QUERY_STRING'] ) ? (string) wp_unslash( $_SERVER['QUERY_STRING'] ) : '';
	$asked = array();
	foreach ( '' === $query ? array() : explode( '&', $query ) as $pair ) {
		$parts = explode( '=', $pair, 2 );
		$key = urldecode( $parts[0] );
		if ( 'fin' === $key ) {
			$asked[] = isset( $parts[1] ) ? sanitize_text_field( urldecode( $parts[1] ) ) : '';
		} elseif ( str_starts_with( $key, 'fin[' ) ) {
			// An array value (`fin[]=chrome`) names no finish: it is answered as an unknown one, with the notice.
			$asked[] = '';
		}
	}
	return $asked;
}

/**
 * A picture of the record as the page prints it.
 *
 * @param mixed  $picture An ImageRef.
 * @param string $lang    "el" or "en".
 * @return array{url: string, width: int, height: int, alt: string}|null
 */
function afoideli_tp_picture( $picture, $lang ) {
	if ( ! is_array( $picture ) || ! is_string( $picture['src'] ?? null ) || '' === $picture['src'] ) {
		return null;
	}
	return array(
		'url'    => afoideli_tc_media( $picture['src'] ),
		'width'  => (int) ( $picture['width'] ?? 0 ),
		'height' => (int) ( $picture['height'] ?? 0 ),
		'alt'    => afoideli_tc_text( $picture['alt'] ?? '', $lang ),
	);
}

/**
 * A key fact by its English label: its label and value in the page's language, and the English value; null when the
 * record has none.
 *
 * @param array    $record The product record.
 * @param string[] $names  English labels.
 * @param string   $lang   "el" or "en".
 * @return array{label: string, value: string, en: string}|null
 */
function afoideli_tp_fact( $record, $names, $lang ) {
	foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $fact ) {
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
 * The parts the record says the product includes, from `scope.included`: «Εξωτερικό τμήμα: 5002E013B» and
 * «Εντοιχισμένος μηχανισμός: 4400M111A», each with its label in the page's language and its code. The record's
 * English names the part.
 *
 * @param array  $record The product record.
 * @param string $lang   "el" or "en".
 * @return array{external: array|null, built: array|null}
 */
function afoideli_tp_parts( $record, $lang ) {
	$parts = array(
		'external' => null,
		'built'    => null,
	);
	foreach ( is_array( $record['scope']['included'] ?? null ) ? $record['scope']['included'] : array() as $part ) {
		$en = afoideli_tc_text( $part, 'en' );
		$at = afoideli_tc_text( $part, $lang );
		if ( ! preg_match( '/^(External piece|Built-in piece):\s*(\S.*)$/', $en, $m_en ) || ! preg_match( '/^(.+?):\s*(\S.*)$/u', $at, $m_at ) ) {
			continue;
		}
		$parts[ 'External piece' === $m_en[1] ? 'external' : 'built' ] = array(
			'label' => $m_at[1],
			'code'  => trim( $m_en[2] ),
		);
	}
	return $parts;
}

/**
 * The product's finishes, in the record's order: id, name (the collection's name for that id where it has one, as on
 * the collection page), the code printed for it (`note`), its swatch (its own, else the collection's for that id), its
 * own photograph and the mark under its swatch. The mark is the middle part of the code where every finish of the
 * product prints its code in three parts and those middle parts differ («50 P6 E013B»: «P6»); else none.
 *
 * @param array      $record     The product record.
 * @param array|null $collection Its collection's record.
 * @param string     $lang       "el" or "en".
 * @return array<int, array>
 */
function afoideli_tp_finishes( $record, $collection, $lang ) {
	$names    = array();
	$swatches = array();
	foreach ( is_array( $collection['colours'] ?? null ) ? $collection['colours'] : array() as $colour ) {
		if ( is_array( $colour ) && is_string( $colour['id'] ?? null ) ) {
			$names[ $colour['id'] ]    = afoideli_tc_text( $colour['name'] ?? '', $lang );
			$swatches[ $colour['id'] ] = afoideli_tc_media( $colour['swatch'] ?? null );
		}
	}
	$gallery = is_array( $record['gallery'] ?? null ) ? $record['gallery'] : array();
	$list    = array();
	$seen    = array();
	foreach ( is_array( $record['finishes'] ?? null ) ? $record['finishes'] : array() as $finish ) {
		if ( ! is_array( $finish ) || ! is_string( $finish['id'] ?? null ) || '' === $finish['id'] || isset( $seen[ $finish['id'] ] ) || true === ( $finish['separate'] ?? null ) ) {
			continue;
		}
		$id          = $finish['id'];
		$seen[ $id ] = true;
		$name        = '' !== ( $names[ $id ] ?? '' ) ? $names[ $id ] : afoideli_tc_text( $finish['name'] ?? '', $lang );
		$image       = $finish['image'] ?? null;
		$photo       = is_int( $image ) ? afoideli_tp_picture( $gallery[ $image ] ?? null, $lang ) : null;
		$swatch      = afoideli_tc_media( $finish['swatch'] ?? null );
		$list[]      = array(
			'id'     => $id,
			'name'   => '' !== $name ? $name : $id,
			'code'   => trim( afoideli_tc_text( $finish['note'] ?? '', $lang ) ),
			'swatch' => '' !== $swatch ? $swatch : ( $swatches[ $id ] ?? '' ),
			'image'  => null !== $photo ? $image : null,
			'photo'  => $photo,
			'status' => in_array( $finish['status'] ?? 'documented', array( 'unavailable', 'unknown' ), true ) ? $finish['status'] : 'documented',
			'mark'   => '',
		);
	}
	$marks = array();
	foreach ( $list as $finish ) {
		$parts = preg_split( '/\s+/u', $finish['code'] );
		if ( 3 !== count( $parts ) ) {
			$marks = array();
			break;
		}
		$marks[] = $parts[1];
	}
	if ( array() !== $marks && count( array_unique( $marks ) ) === count( $marks ) ) {
		foreach ( $list as $index => $finish ) {
			$list[ $index ]['mark'] = $marks[ $index ];
		}
	}
	return $list;
}

/**
 * The product's own picture, for a finish without one and for a product without finishes: the first `gallery` picture
 * no finish names, else the card where no finish names the card's file. Null when there is none: the page then shows
 * the placeholder. A picture of one finish never stands for another.
 *
 * @param array  $record   The product record.
 * @param array  $finishes afoideli_tp_finishes().
 * @param string $lang     "el" or "en".
 * @return array|null
 */
function afoideli_tp_general_picture( $record, $finishes, $lang ) {
	$gallery = is_array( $record['gallery'] ?? null ) ? $record['gallery'] : array();
	$named   = array();
	$files   = array();
	foreach ( $finishes as $finish ) {
		if ( null !== $finish['image'] ) {
			$named[ $finish['image'] ] = true;
			$files[ $finish['photo']['url'] ] = true;
		}
	}
	foreach ( $gallery as $index => $picture ) {
		$found = afoideli_tp_picture( $picture, $lang );
		if ( ! isset( $named[ $index ] ) && null !== $found && ! isset( $files[ $found['url'] ] ) ) {
			return $found;
		}
	}
	$card = afoideli_tp_picture( $record['media']['card'] ?? null, $lang );
	return null !== $card && ! isset( $files[ $card['url'] ] ) ? $card : null;
}

/**
 * The finish chosen when the page opens (the specification, "The finish selection").
 *
 * @param array    $finishes afoideli_tp_finishes().
 * @param array    $record   The product record.
 * @param string[] $asked    afoideli_tp_query().
 * @return array{index: int, first: int, notice: bool, from_query: bool}|null Null without finishes.
 */
function afoideli_tp_selection( $finishes, $record, $asked ) {
	if ( array() === $finishes ) {
		return null;
	}
	$card  = is_string( $record['media']['card']['src'] ?? null ) ? afoideli_tc_media( $record['media']['card']['src'] ) : '';
	$first = null;
	foreach ( $finishes as $index => $finish ) {
		if ( null !== $finish['photo'] && '' !== $card && $finish['photo']['url'] === $card ) {
			$first = $index;
			break;
		}
	}
	if ( null === $first ) {
		foreach ( $finishes as $index => $finish ) {
			if ( null !== $finish['photo'] ) {
				$first = $index;
				break;
			}
		}
	}
	if ( null === $first ) {
		$first = 0;
	}
	$chosen = $first;
	$valid  = false;
	if ( 1 === count( $asked ) ) {
		foreach ( $finishes as $index => $finish ) {
			if ( $finish['id'] === $asked[0] && 'unavailable' !== $finish['status'] ) {
				$chosen = $index;
				$valid  = true;
				break;
			}
		}
	}
	return array(
		'index'      => $chosen,
		'first'      => $first,
		'notice'     => array() !== $asked && ! $valid,
		'from_query' => $valid,
	);
}

/**
 * The first feature of a product that names no number («Με πλακέτα», «Με ροζέτες»): the key that splits a family of
 * siblings into lines (D-079). It is shown only where afoideli_tp_siblings() establishes it as what distinguishes the
 * product (D-085). Measures and codes («E013B+M111A - 20 cm», «h. 26,1 cm») are never one. "" when there is none.
 *
 * @param array  $record A product record.
 * @param string $lang   "el" or "en".
 * @return array{key: string, label: string}
 */
function afoideli_tp_arrangement( $record, $lang ) {
	foreach ( is_array( $record['features'] ?? null ) ? $record['features'] : array() as $feature ) {
		$en = trim( afoideli_tc_text( $feature, 'en' ) );
		if ( '' !== $en && ! preg_match( '/\d/u', $en ) ) {
			$label = trim( afoideli_tc_text( $feature, $lang ) );
			return array(
				'key'   => strtolower( $en ),
				'label' => function_exists( 'mb_strtoupper' ) && '' !== $label ? mb_strtoupper( mb_substr( $label, 0, 1 ) ) . mb_substr( $label, 1 ) : $label,
			);
		}
	}
	return array(
		'key'   => '',
		'label' => '',
	);
}

/**
 * The product's siblings by spout projection, and its variations (the specification, "Projection" and "Variations").
 *
 * A family is the published products of the same collection, printed type, mounting and built-in part. A line is the
 * products of a family with the same arrangement. A line is offered only where it is certain: two or more products,
 * each with a spout projection, no two with the same one. The projection row links the product's own line; the
 * variations table shows every certain line of the family, one row each, the projections as columns. Nothing is shown
 * where the records do not support it: a different projection is a different product, and an uncertain family is left
 * out (the proposal's notes: "Omit the variations table on uncertain families").
 *
 * @param array  $record The product record.
 * @param string $lang   "el" or "en".
 * @param string $prefix "" or "/en".
 * @return array{line: array, table: array|null}
 */
function afoideli_tp_siblings( $record, $lang, $prefix ) {
	$none = array(
		'line'        => array(),
		'table'       => null,
		'arrangement' => array(
			'key'   => '',
			'label' => '',
		),
	);
	$own = afoideli_tp_fact( $record, array( 'Spout projection' ), $lang );
	if ( null === $own || ! is_string( $record['collection'] ?? null ) ) {
		return $none;
	}
	$signature = static function ( $product ) {
		$mount = afoideli_tp_fact( $product, array( 'Mounting' ), 'en' );
		$parts = afoideli_tp_parts( $product, 'en' );
		return implode(
			'|',
			array(
				afoideli_tc_text( $product['type'] ?? '', 'en' ),
				null !== $mount ? $mount['en'] : '',
				null !== $parts['built'] ? $parts['built']['code'] : '',
			)
		);
	};
	$mine  = $signature( $record );
	$lines = array();
	$seen  = array();
	foreach ( afoideli_tc_posts( 'afd_product', '_afd_collection', (string) $record['collection'], $lang ) as $post_id ) {
		$uid = get_post_meta( $post_id, '_afd_uid', true );
		if ( ! is_string( $uid ) || isset( $seen[ $uid ] ) ) {
			continue;
		}
		$seen[ $uid ] = true;
		$product      = $uid === $record['id'] ? $record : afoideli_record( 'product', $uid );
		if ( ! is_array( $product ) || ( $product['collection'] ?? null ) !== $record['collection'] || $signature( $product ) !== $mine ) {
			continue;
		}
		$reach = afoideli_tp_fact( $product, array( 'Spout projection' ), $lang );
		$arr   = afoideli_tp_arrangement( $product, $lang );
		if ( null === $reach ) {
			$lines[ $arr['key'] ]['broken'] = true;
			continue;
		}
		$key = afoideli_tc_key( $reach['en'] );
		if ( isset( $lines[ $arr['key'] ]['cells'][ $key ] ) ) {
			$lines[ $arr['key'] ]['broken'] = true;
		}
		$lines[ $arr['key'] ]['label']           = $arr['label'];
		$lines[ $arr['key'] ]['cells'][ $key ] = array(
			'id'      => (string) $product['id'],
			'value'   => $reach['value'],
			'sort'    => (float) str_replace( ',', '.', (string) preg_replace( '/[^0-9,.].*$/u', '', $reach['en'] ) ),
			'path'    => $prefix . '/products/' . $product['slug'],
			'current' => $product['id'] === $record['id'],
			'picture' => afoideli_tp_picture( $product['media']['card'] ?? null, $lang ),
			'fins'    => implode( ' ', array_column( afoideli_tp_finishes( $product, null, 'en' ), 'id' ) ),
		);
	}
	$certain = array();
	foreach ( $lines as $key => $line ) {
		if ( empty( $line['broken'] ) && count( $line['cells'] ?? array() ) >= 2 ) {
			uasort(
				$line['cells'],
				static function ( $a, $b ) {
					return $a['sort'] <=> $b['sort'];
				}
			);
			$line['key']     = (string) $key;
			$certain[ $key ] = $line;
		}
	}
	$arr = afoideli_tp_arrangement( $record, $lang );
	if ( ! isset( $certain[ $arr['key'] ] ) ) {
		return $none;
	}
	// The table: every certain line, the product's own first, then by arrangement; the columns every projection.
	$rows = array( $certain[ $arr['key'] ] );
	foreach ( $certain as $key => $line ) {
		if ( (string) $key !== $arr['key'] ) {
			$rows[] = $line;
		}
	}
	$columns = array();
	foreach ( $rows as $line ) {
		foreach ( $line['cells'] as $key => $cell ) {
			$columns[ $key ] = array(
				'value' => $cell['value'],
				'sort'  => $cell['sort'],
			);
		}
	}
	uasort(
		$columns,
		static function ( $a, $b ) {
			return $a['sort'] <=> $b['sort'];
		}
	);
	foreach ( $rows as $index => $line ) {
		$picture = null;
		foreach ( $line['cells'] as $cell ) {
			if ( $cell['current'] && null !== $cell['picture'] ) {
				$picture = $cell['picture'];
			}
		}
		if ( null === $picture ) {
			foreach ( $line['cells'] as $cell ) {
				if ( null !== $cell['picture'] ) {
					$picture = $cell['picture'];
					break;
				}
			}
		}
		$rows[ $index ]['picture'] = $picture;
	}
	// The arrangement is established only where two or more certain lines of the family differ by it (D-085): then it is
	// what distinguishes the product from its siblings of the same type, and the table shows the lines. One line alone:
	// the projection row says it all, and nothing is added to the title.
	$distinct = count( $rows ) >= 2;
	foreach ( $rows as $line ) {
		if ( '' === $line['label'] ) {
			$distinct = false;
		}
	}
	return array(
		'line'        => array_values( $certain[ $arr['key'] ]['cells'] ),
		'table'       => $distinct ? array(
			'label'   => $own['label'],
			'columns' => $columns,
			'rows'    => $rows,
		) : null,
		'arrangement' => $distinct ? $arr : array(
			'key'   => '',
			'label' => '',
		),
	);
}

/**
 * Everything the template prints, worked out from the records: no HTML here, only values.
 *
 * @param array    $record The product's record.
 * @param string   $lang   "el" or "en".
 * @param array    $langs  The languages the record is published in.
 * @param string[] $asked  afoideli_tp_query().
 * @return array
 */
function afoideli_tp_model( $record, $lang, $langs, $asked ) {
	$labels    = afoideli_tp_labels( $lang );
	$id        = (string) $record['id'];
	$name      = (string) $record['name'];
	$prefix    = 'en' === $lang ? '/en' : '';
	$path      = $prefix . '/products/' . $record['slug'];
	$brand_rec = afoideli_record( 'brand', (string) $record['brand'] );
	$brand     = array(
		'name' => is_array( $brand_rec ) && isset( $brand_rec['name'] ) ? (string) $brand_rec['name'] : (string) $record['brand'],
		'path' => $prefix . '/brands/' . ( is_array( $brand_rec ) && isset( $brand_rec['slug'] ) ? $brand_rec['slug'] : $record['brand'] ),
	);

	// The collection, and its page where it is a published tap collection of this language.
	$collection = is_string( $record['collection'] ?? null ) ? afoideli_record( 'collection', $record['collection'] ) : null;
	$coll       = null;
	if ( is_array( $collection ) ) {
		$hit  = function_exists( 'afoideli_tapcoll_route' ) ? afoideli_tapcoll_route(
			array(
				'key'  => '/collections/' . ( $collection['slug'] ?? '' ),
				'lang' => $lang,
			)
		) : null;
		$room = afoideli_tp_picture( $collection['media']['hero'] ?? null, $lang );
		$coll = array(
			'record'  => $collection,
			'name'    => (string) ( $collection['name'] ?? '' ),
			'path'    => null !== $hit ? $prefix . '/collections/' . $collection['slug'] : null,
			'room'    => $room,
			'caption' => afoideli_tc_text( $collection['media']['hero']['caption'] ?? '', $lang ),
		);
	}

	$finishes  = afoideli_tp_finishes( $record, $collection, $lang );
	$general   = afoideli_tp_general_picture( $record, $finishes, $lang );
	$selection = afoideli_tp_selection( $finishes, $record, $asked );
	$chosen    = null !== $selection ? $finishes[ $selection['index'] ] : null;
	$first     = null !== $selection ? $finishes[ $selection['first'] ] : null;
	$parts     = afoideli_tp_parts( $record, $lang );
	$type      = afoideli_tc_text( $record['type'] ?? '', $lang );
	$reach     = afoideli_tp_fact( $record, array( 'Spout projection' ), $lang );
	$designer  = afoideli_tp_fact( $record, array( 'Designer' ), $lang );
	$siblings  = afoideli_tp_siblings( $record, $lang, $prefix );
	$arr       = $siblings['arrangement'];

	// The specifications: every key fact but those the identity shows, then the features that are not the arrangement.
	$shown = array( 'Designer', 'Spout projection' );
	$facts = array();
	foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $fact ) {
		if ( ! is_array( $fact ) || in_array( afoideli_tc_text( $fact['label'] ?? '', 'en' ), $shown, true ) ) {
			continue;
		}
		$label = trim( afoideli_tc_text( $fact['label'] ?? '', $lang ) );
		$value = trim( afoideli_tc_text( $fact['value'] ?? '', $lang ) );
		if ( '' !== $label && '' !== $value ) {
			$facts[] = array(
				'label' => $label,
				'value' => $value,
			);
		}
	}
	$features = array();
	foreach ( is_array( $record['features'] ?? null ) ? $record['features'] : array() as $feature ) {
		$line = trim( afoideli_tc_text( $feature, $lang ) );
		if ( '' !== $line && ( '' === $arr['key'] || strtolower( trim( afoideli_tc_text( $feature, 'en' ) ) ) !== $arr['key'] ) && ! in_array( $line, $features, true ) ) {
			$features[] = $line;
		}
	}
	$technical = is_array( $record['technical'] ?? null ) && array() !== (array) ( $record['technical']['rows'] ?? array() ) ? $record['technical'] : null;
	$separate  = array();
	foreach ( is_array( $record['scope']['separate'] ?? null ) ? $record['scope']['separate'] : array() as $part ) {
		$line = trim( afoideli_tc_text( $part, $lang ) );
		if ( '' !== $line ) {
			$separate[] = $line;
		}
	}
	// The articles sold separately (`finishes[].separate`: another handle, a rosette): not finishes of the product, listed
	// under its parts by the record's own group line, each with its name and code.
	$extras = array();
	foreach ( is_array( $record['finishes'] ?? null ) ? $record['finishes'] : array() as $finish ) {
		if ( ! is_array( $finish ) || true !== ( $finish['separate'] ?? null ) ) {
			continue;
		}
		$group = trim( afoideli_tc_text( $finish['group'] ?? '', $lang ) );
		if ( ! isset( $extras[ $group ] ) ) {
			$extras[ $group ] = array(
				'label' => $group,
				'items' => array(),
			);
		}
		$extras[ $group ]['items'][] = array(
			'name' => afoideli_tc_text( $finish['name'] ?? '', $lang ),
			'code' => trim( afoideli_tc_text( $finish['note'] ?? '', $lang ) ),
		);
	}
	$downloads = array();
	foreach ( is_array( $record['downloads'] ?? null ) ? $record['downloads'] : array() as $file ) {
		if ( ! is_array( $file ) ) {
			continue;
		}
		$label = afoideli_tc_text( $file['label'] ?? '', $lang );
		if ( '' === $label ) {
			continue;
		}
		$url         = is_string( $file['file'] ?? null ) && '' !== $file['file'] && 'request' !== ( $file['status'] ?? '' ) ? afoideli_tc_media( $file['file'] ) : '';
		$downloads[] = array(
			'label' => $label,
			'type'  => is_string( $file['type'] ?? null ) ? $file['type'] : '',
			'key'   => afoideli_tc_file_key( $file ),
			'url'   => $url,
		);
	}

	$title = null !== $coll && '' !== $coll['name'] ? $coll['name'] : $name;
	// The product's own reference where no finish prints one: its key fact «Code» (Treemme), else its name.
	$code_fact = afoideli_tp_fact( $record, array( 'Code' ), $lang );
	$model = array(
		'lang'      => $lang,
		'langs'     => $langs,
		'labels'    => $labels,
		'record'    => $record,
		'id'        => $id,
		'name'      => $name,
		'title'     => $title,
		'ref'       => null !== $code_fact ? $code_fact['value'] : $name,
		'path'      => $path,
		'brand'     => $brand,
		'type'      => $type,
		'arrange'   => $arr['label'],
		'summary'   => afoideli_tc_text( $record['summary'] ?? '', $lang ),
		'review'    => 'production' !== afoideli_stage(),
		'coll'      => $coll,
		'finishes'  => $finishes,
		'general'   => $general,
		'selection' => $selection,
		'chosen'    => $chosen,
		'first'     => $first,
		'picture'   => null !== $chosen ? $chosen['photo'] ?? $general : $general,
		'own'       => null !== $chosen && null !== $chosen['photo'],
		'parts'     => $parts,
		'reach'     => $reach,
		'designer'  => $designer,
		'siblings'  => $siblings,
		'facts'     => $facts,
		'features'  => $features,
		'technical' => $technical,
		'separate'  => $separate,
		'extras'    => array_values( $extras ),
		'downloads' => $downloads,
		'request'   => 'info',
		'code_of'   => null !== $parts['external'] ? $parts['external']['label'] : sprintf( $labels['maker_code'], $brand['name'] ),
		'notice'    => null !== $selection && $selection['notice'] && null !== $first ? sprintf( $labels['not_found'], $first['name'] ) : '',
	);
	if ( null === $chosen ) {
		$model['picture'] = $general;
	}
	$model['crumbs'] = afoideli_tp_crumbs( $record, $lang, $prefix, $coll );
	$model['specs']  = array() !== $facts || array() !== $features || null !== $technical;

	// The page links beside the trail, each where its section shows.
	$jumps = array();
	if ( $model['specs'] ) {
		$jumps[] = array( 'specs', $labels['specs'] );
	}
	if ( array() !== $downloads ) {
		$jumps[] = array( 'files', $labels['files'] );
	}
	$model['jumps'] = $jumps;
	$model['more']  = null !== $siblings['table'] || ( null !== $coll && ( null !== $coll['path'] || null !== $coll['room'] ) );

	$model['selection_query'] = null !== $chosen && $selection['from_query'] ? http_build_query( array( 'fin' => $chosen['id'] ), '', '&', PHP_QUERY_RFC3986 ) : '';

	// The save toggle names the product in its chosen finish; the script keeps it in step with the choice.
	$model['saves'] = array( afoideli_tp_save_item( $model, $chosen ) );

	// The request band: «Ρωτήστε για το <title>», type «Πληροφορίες».
	$band             = afoideli_tc_band(
		array(
			'lang'    => $lang,
			'name'    => $title,
			'path'    => $path,
			'request' => 'info',
		)
	);
	// The page's chip names the product as the email does («Fantini Nostromo 5002E013B+4400M111A»); the title asks about
	// the collection (D-086).
	$chip                                  = implode( ' ', array_filter( array( $brand['name'], null !== $coll ? $coll['name'] : '', $name ), 'strlen' ) );
	$band['chip']                          = $chip;
	$band['props']['context'][0]['id']    = $chip;
	$band['props']['context'][0]['label'] = $chip;
	$model['chip']                         = $chip;
	$model['band']    = $band;
	$model['islands'] = array(
		'SaveToggle'      => $model['saves'],
		'LiveEnquiryForm' => array( $band['props'] ),
	);
	return $model;
}

/**
 * The saved list's entry for the product in a finish: a selection of this product, its picture the finish's own
 * photograph, else its swatch (never another finish's photograph); without finishes, the product itself.
 *
 * @param array      $model  The model so far.
 * @param array|null $finish The chosen finish.
 * @return array SaveToggle's props.
 */
function afoideli_tp_save_item( $model, $finish ) {
	$codes = afoideli_tp_codes( $model, $finish );
	$image = null;
	if ( null !== $finish && null !== $finish['photo'] ) {
		$image = $finish['photo']['url'];
	} elseif ( null !== $finish && '' !== $finish['swatch'] ) {
		$image = $finish['swatch'];
	} elseif ( null === $finish && null !== $model['general'] ) {
		$image = $model['general']['url'];
	}
	$item = array(
		'id'    => null !== $finish ? $model['id'] . '-' . $finish['id'] : $model['id'],
		'kind'  => null !== $finish ? 'selection' : 'model',
		'name'  => $model['title'] . ' · ' . $codes,
		'brand' => $model['brand']['name'],
		'href'  => $model['path'] . ( null !== $finish ? '?' . http_build_query( array( 'fin' => $finish['id'] ), '', '&', PHP_QUERY_RFC3986 ) : '' ),
	);
	if ( null !== $finish ) {
		$item['sel'] = implode( ' · ', array_filter( array( $model['type'], null !== $model['reach'] ? $model['reach']['value'] : '', $finish['name'] ), 'strlen' ) );
	}
	if ( null !== $image ) {
		$item['image'] = $image;
	}
	return array(
		'variant' => 'secondary',
		'item'    => $item,
	);
}

/**
 * The references of the product in a finish: the finish's code (else the product's name) and the built-in part's
 * code, «50 P6 E013B + 4400M111A». Without a finish code, the product's own reference.
 *
 * @param array      $model  The model.
 * @param array|null $finish A finish, or null.
 * @return string
 */
function afoideli_tp_codes( $model, $finish ) {
	$codes = array( null !== $finish && '' !== $finish['code'] ? $finish['code'] : $model['ref'] );
	if ( null !== $model['parts']['built'] ) {
		$codes[] = $model['parts']['built']['code'];
	}
	return implode( ' + ', $codes );
}

/**
 * The trail: Home, the category, the collection where it has a page, the product's name.
 *
 * @param array      $record The product record.
 * @param string     $lang   "el" or "en".
 * @param string     $prefix "" or "/en".
 * @param array|null $coll   The collection, as the model holds it.
 * @return array<int, array{label: string, path: string|null}>
 */
function afoideli_tp_crumbs( $record, $lang, $prefix, $coll ) {
	$crumbs   = array(
		array(
			'label' => afoideli_word( $lang, 'site.common.home', 'en' === $lang ? 'Home' : 'Αρχική' ),
			'path'  => '' === $prefix ? '/' : '/en',
		),
	);
	$category = is_string( $record['category'] ?? null ) && '' !== $record['category'] ? $record['category'] : ( is_array( $coll['record'] ?? null ) ? (string) ( $coll['record']['category'] ?? '' ) : '' );
	$label    = '' !== $category ? afoideli_tc_category_name( $category, $lang ) : null;
	if ( null !== $label ) {
		$crumbs[] = array(
			'label' => $label,
			'path'  => $prefix . '/categories/' . $category,
		);
	}
	if ( null !== $coll && null !== $coll['path'] ) {
		$crumbs[] = array(
			'label' => $coll['name'],
			'path'  => $coll['path'],
		);
	}
	$crumbs[] = array(
		'label' => (string) $record['name'],
		'path'  => null,
	);
	return $crumbs;
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * The page's head, of the shape of a pack page's, with `noindex` and `ld` as the other families' (D-031, D-044). It does
 * not depend on the address's query: a finish is a selection on the same page.
 *
 * @param array $model afoideli_tp_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_tp_head( $model, $frame ) {
	$record = $model['record'];
	$lang   = $model['lang'];
	$labels = $model['labels'];
	$seo    = is_array( $record['seo'] ?? null ) ? $record['seo'] : array();
	$coll   = null !== $model['coll'] ? $model['coll']['name'] : '';

	$title = afoideli_tc_text( $seo['title'] ?? '', $lang );
	if ( '' === $title ) {
		$title = implode( ' · ', array_filter( array( $model['name'], $coll, $model['brand']['name'], $labels['business'] ), 'strlen' ) );
	}
	$description = afoideli_tc_text( $seo['description'] ?? '', $lang );
	if ( '' === $description ) {
		$description = afoideli_tp_description( $model );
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

	// The picture of the page without a query: the opening finish's own, else the product's own.
	$picture   = null !== $model['first'] && null !== $model['first']['photo'] ? $model['first']['photo'] : $model['general'];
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

	$preload = is_array( $frame['head']['preload'] ?? null ) ? $frame['head']['preload'] : array();
	if ( null !== $model['picture'] ) {
		$preload[] = array(
			'as'   => 'image',
			'href' => $model['picture']['url'],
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
		'ld'          => afoideli_tp_structured_data( $model, $description, $canonical, $picture ),
	);
}

/**
 * The description: the record's `summary` where it has one; else a line of what the page shows, «5002E013B+4400M111A ·
 * Επίτοιχη μπαταρία νιπτήρα · Nostromo · Fantini. Προβολή στομίου 20 cm. Φινιρίσματα: Chrome, Matt Black, …». Each part
 * only where the record holds it. No sentence is composed, so no Greek grammar is guessed.
 *
 * @param array $model afoideli_tp_model().
 * @return string
 */
function afoideli_tp_description( $model ) {
	$plain = static function ( $text ) {
		return trim( (string) preg_replace( '/\s+/u', ' ', str_replace( "\u{00A0}", ' ', (string) $text ) ) );
	};
	if ( '' !== $model['summary'] ) {
		return $plain( $model['summary'] );
	}
	$parts = array( implode( ' · ', array_filter( array( $model['name'], $model['type'], null !== $model['coll'] ? $model['coll']['name'] : '', $model['brand']['name'] ), 'strlen' ) ) );
	if ( null !== $model['reach'] ) {
		$parts[] = $model['reach']['label'] . ' ' . $model['reach']['value'];
	}
	$names = array();
	foreach ( $model['finishes'] as $finish ) {
		$names[] = $finish['name'];
	}
	if ( array() !== $names ) {
		$parts[] = $model['labels']['finishes'] . ': ' . implode( ', ', array_unique( $names ) );
	}
	return $plain( implode( '. ', $parts ) . '.' );
}

/**
 * The structured data: an ItemPage whose main entity is the Product, named with its maker as a Brand, its picture and
 * its type; and a BreadcrumbList matching the trail. Nothing sold: no Offer, price, availability, rating, GTIN, finish
 * code or ProductGroup.
 *
 * @param array      $model       afoideli_tp_model().
 * @param string     $description The page's description.
 * @param string     $canonical   The page's address.
 * @param array|null $picture     The page's picture without a query.
 * @return array
 */
function afoideli_tp_structured_data( $model, $description, $canonical, $picture ) {
	$product = array(
		'@type' => 'Product',
		'@id'   => $canonical . '#product',
		'name'  => $model['name'],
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
	$page  = array(
		'@type'       => 'ItemPage',
		'@id'         => $canonical . '#page',
		'url'         => $canonical,
		'name'        => trim( $model['title'] . ( $model['title'] !== $model['name'] ? ' ' . $model['name'] : '' ) ),
		'description' => $description,
		'inLanguage'  => $model['lang'],
		'mainEntity'  => array( '@id' => $canonical . '#product' ),
		'breadcrumb'  => array( '@id' => $canonical . '#breadcrumb' ),
	);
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
 * What a request names on a tap product's page, from its record (inc/enquiry/site.php asks this before the tap
 * collection's resolver): the page itself, «Fantini Nostromo 5002E013B+4400M111A», as the tap collection names a model
 * (D-054); or the product in one of its own finishes, `?fin=<finish id>`: «Fantini Nostromo 5002E013B+4400M111A · Matt
 * British Gold PVD · 50 P6 E013B + 4400M111A», in Greek as the pack's answers are. Any other query names nothing:
 * nothing is repaired.
 *
 * @param string      $greek   The page's Greek path, without query: "/products/<slug>".
 * @param string|null $query   The query as it came, without "?"; null for none.
 * @param bool        $english Whether the address was the English one.
 * @return array|false|null { key, label }; false when the path is a tap product's page and the query names nothing;
 *                          null when the path is not a tap product's page.
 */
function afoideli_tp_enquiry_resolve( $greek, $query, $english ) {
	if ( ! is_string( $greek ) || ! preg_match( '#^/products/[a-z0-9][a-z0-9-]*$#', $greek ) ) {
		return null;
	}
	$hit = afoideli_tp_route(
		array(
			'key'  => $greek,
			'lang' => $english ? 'en' : 'el',
		)
	);
	if ( null === $hit ) {
		return null;
	}
	$record     = $hit['record'];
	$brand      = afoideli_record( 'brand', (string) $record['brand'] );
	$collection = is_string( $record['collection'] ?? null ) ? afoideli_record( 'collection', $record['collection'] ) : null;
	$title      = implode( ' ', array_filter( array( is_array( $brand ) && isset( $brand['name'] ) ? (string) $brand['name'] : '', is_array( $collection ) ? (string) ( $collection['name'] ?? '' ) : '', (string) $record['name'] ), 'strlen' ) );
	if ( null === $query ) {
		return array(
			'key'   => $greek,
			'label' => $title,
		);
	}
	$parts = explode( '=', $query, 2 );
	if ( str_contains( $query, '&' ) || 'fin' !== urldecode( $parts[0] ) || ! isset( $parts[1] ) ) {
		return false;
	}
	$asked = urldecode( $parts[1] );
	foreach ( afoideli_tp_finishes( $record, $collection, 'el' ) as $finish ) {
		if ( '' === $asked || $finish['id'] !== $asked || 'unavailable' === $finish['status'] ) {
			continue;
		}
		$built = afoideli_tp_parts( $record, 'el' )['built'];
		$codes = implode( ' + ', array_filter( array( $finish['code'], null !== $built ? $built['code'] : '' ), 'strlen' ) );
		return array(
			'key'   => $greek . '?' . http_build_query( array( 'fin' => $finish['id'] ), '', '&', PHP_QUERY_RFC3986 ),
			'label' => implode( ' · ', array_filter( array( $title, $finish['name'], $codes ), 'strlen' ) ),
		);
	}
	return false;
}

// ------------------------------------------------------------------------------------------------- hooks

/**
 * Whether the current page is one of this family.
 *
 * @return bool
 */
function afoideli_tp_is_current() {
	$page = afoideli_page();
	return is_array( $page ) && AFOIDELI_TP_FAMILY === ( $page['family'] ?? null );
}

/**
 * The family's sheet, after the theme's own, on this family's pages only.
 */
function afoideli_tp_enqueue() {
	if ( ! afoideli_tp_is_current() ) {
		return;
	}
	$file = 'assets/css/tap-product.css';
	wp_enqueue_style( 'afoideli-tap-product', get_template_directory_uri() . '/' . $file, array( 'afoideli-menu' ), afoideli_asset_version( $file ) );
}
add_action( 'wp_enqueue_scripts', 'afoideli_tp_enqueue', 21 );

/**
 * The family's script, after the theme's own, on this family's pages only.
 *
 * @param string[]   $files  Paths relative to the theme.
 * @param array|null $record The page record.
 * @return string[]
 */
function afoideli_tp_scripts( $files, $record ) {
	if ( is_array( $record ) && AFOIDELI_TP_FAMILY === ( $record['family'] ?? null ) ) {
		$files[] = 'assets/js/tap-product.js';
	}
	return $files;
}
add_filter( 'afoideli_page_scripts', 'afoideli_tp_scripts', 10, 2 );

/**
 * The language links of the footer keep the chosen finish of the address: /en/products/x/?fin=….
 *
 * @param string     $url    The page's address in that language.
 * @param string     $lang   The language.
 * @param array|null $record The page record.
 * @return string
 */
function afoideli_tp_alt_url( $url, $lang, $record ) {
	if ( ! is_array( $record ) || AFOIDELI_TP_FAMILY !== ( $record['family'] ?? null ) || '' === ( $record['query'] ?? '' ) ) {
		return $url;
	}
	if ( ! isset( $record['head']['alternates'][ $lang ] ) ) {
		return $url;
	}
	return $url . '?' . $record['query'];
}
add_filter( 'afoideli_alt_url', 'afoideli_tp_alt_url', 10, 3 );
