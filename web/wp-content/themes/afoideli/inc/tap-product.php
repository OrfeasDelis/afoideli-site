<?php
/**
 * The tap product page family (docs/design/pages/TAP_PRODUCT.md): every product whose record has `category: taps` (or,
 * without a category of its own, whose collection has), drawn from its record at /products/<slug>/ and
 * /en/products/<slug>/.
 *
 * It is built on the shared base (inc/family.php, D-115): the base joins it to the router's filter
 * afoideli_family_route, gives it its sheet and script, and keeps the chosen finish in the other language's link;
 * afoideli_tp_page() builds a page record of the pack's shape, printed by views/pack-page.php. `main` is
 * views/tap-product.php; the request band is views/enquiry-band.php. The head tags are the theme's (D-024, D-031's road).
 *
 * The finish selection (the specification, "The finish selection"): one finish is chosen at a time, from `?fin=<finish
 * id>` where the address holds exactly one value the record lists, else the finish whose own photograph is the product's
 * card, else the first finish with a photograph of its own, else the first finish. A finish shows its own photograph
 * (`finishes[].image`, a position in `gallery`), else the product's own picture that no finish names, else the theme's
 * placeholder: one finish's photograph is never shown under another finish's name.
 *
 * What other families already do is called, not copied: a tap collection's route (inc/tap-collection.php). Nothing
 * here writes to the database. A template names no record.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/**
 * What each picture of the page asks for (D-121): the `sizes` of each slot, what the sheet draws it at for each width of
 * the screen, measured in Chrome from 320 to 1920 px on zucchetti-veloce-zve5804 (docs/locks/tap-product.md, part 4).
 * The product's is the head's preload's too.
 *
 * @return array<string, string>
 */
function afoideli_tpr_sizes() {
	return array(
		'product' => '(max-width: 760px) calc(82vw - 23px), (max-width: 1050px) calc(38.1vw + 2px), (max-width: 1555px) calc(41.1vw - 1px), 637px',
		'disc'    => '64px',
		'shape'   => '96px',
		'room'    => '(max-width: 760px) calc(100vw - 36px), (max-width: 1050px) 45.6vw, (max-width: 1555px) calc(52.5vw + 1px), 817px',
	);
}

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
		'context'      => 'Η συλλογή %s',
		'versions_by'  => 'Εκδόσεις ανά %s',
		'enlarge'      => 'Μεγέθυνση εικόνας',
		'close'        => 'Κλείσιμο',
		'pending'      => 'Εικόνα σε αναμονή',
		'finish'       => 'Φινίρισμα',
		'finish_of'    => 'Φινίρισμα · %s',
		'model_photo'  => 'Φωτογραφία μοντέλου · Το φινίρισμα μπορεί να διαφέρει',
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
		'context'      => 'The %s collection',
		'versions_by'  => 'Versions by %s',
		'enlarge'      => 'Enlarge photograph',
		'close'        => 'Close',
		'pending'      => 'Image pending',
		'finish'       => 'Finish',
		'finish_of'    => 'Shown in %s',
		'model_photo'  => 'Model photo · Finish may differ',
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
	return 'taps' === afoideli_family_product_category( $record );
}

/**
 * The tap product a request asks for, or null: as afoideli_ps_route(), for a record of this family.
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ record, langs, page ]
 */
function afoideli_tp_route( $request ) {
	return afoideli_family_record_route( $request, 'product', 'afoideli_tp_is_family' );
}

afoideli_family_register(
	AFOIDELI_TP_FAMILY,
	array(
		'route' => 'afoideli_tp_route',
		'page'  => 'afoideli_tp_page',
		'keep'  => '',
	)
);

// ------------------------------------------------------------------------------------------------- the page

/**
 * The page record of a tap product, of the shape of a page of the pack. Null when the frame cannot be read.
 *
 * @param array $hit     afoideli_tp_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_tp_page( $hit, $request ) {
	return afoideli_family_page(
		AFOIDELI_TP_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit ) {
			$model = afoideli_tp_model( $hit['record'], $lang, $hit['langs'], afoideli_tp_query() );
			return array(
				'main'    => afoideli_family_view( 'tap-product', array( 'afoideli_tprod' => $model ) ),
				'head'    => afoideli_tp_head( $model, $frame ),
				'islands' => (object) $model['islands'],
				'query'   => $model['selection_query'],
			);
		}
	);
}

/**
 * Every value of `fin` in the address as it came (a key given twice is two values). Read only to be compared with the
 * record's finish ids.
 *
 * @return string[]
 */
function afoideli_tp_query() {
	return afoideli_family_query( array( 'fin' ), true )['fin'] ?? array();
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
		$en = afoideli_family_text( $part, 'en' );
		$at = afoideli_family_text( $part, $lang );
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
			$names[ $colour['id'] ]    = afoideli_family_text( $colour['name'] ?? '', $lang );
			$swatches[ $colour['id'] ] = afoideli_family_media( $colour['swatch'] ?? null );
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
		$name        = '' !== ( $names[ $id ] ?? '' ) ? $names[ $id ] : afoideli_family_text( $finish['name'] ?? '', $lang );
		$image       = $finish['image'] ?? null;
		$photo       = is_int( $image ) ? afoideli_family_picture( $gallery[ $image ] ?? null, $lang ) : null;
		$swatch      = afoideli_family_media( $finish['swatch'] ?? null );
		$list[]      = array(
			'id'     => $id,
			'name'   => '' !== $name ? $name : $id,
			'code'   => trim( afoideli_family_text( $finish['note'] ?? '', $lang ) ),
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
		$found = afoideli_family_picture( $picture, $lang );
		if ( ! isset( $named[ $index ] ) && null !== $found && ! isset( $files[ $found['url'] ] ) ) {
			return $found;
		}
	}
	$card = afoideli_family_picture( $record['media']['card'] ?? null, $lang );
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
	$card  = is_string( $record['media']['card']['src'] ?? null ) ? afoideli_family_media( $record['media']['card']['src'] ) : '';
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
		$en = trim( afoideli_family_text( $feature, 'en' ) );
		if ( '' !== $en && ! preg_match( '/\d/u', $en ) ) {
			$label = trim( afoideli_family_text( $feature, $lang ) );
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
				afoideli_family_text( $product['type'] ?? '', 'en' ),
				null !== $mount ? $mount['en'] : '',
				null !== $parts['built'] ? $parts['built']['code'] : '',
			)
		);
	};
	$mine  = $signature( $record );
	$lines = array();
	$seen  = array();
	foreach ( afoideli_family_posts( 'afd_product', '_afd_collection', (string) $record['collection'], $lang ) as $post_id ) {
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
		$key = afoideli_family_key( $reach['en'] );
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
			'picture' => afoideli_family_picture( $product['media']['card'] ?? null, $lang ),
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
	$brand     = afoideli_family_brand( $record['brand'], $prefix );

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
		$room = afoideli_family_picture( $collection['media']['hero'] ?? null, $lang );
		$coll = array(
			'record'  => $collection,
			'name'    => (string) ( $collection['name'] ?? '' ),
			'path'    => null !== $hit ? $prefix . '/collections/' . $collection['slug'] : null,
			'room'    => $room,
			'caption' => afoideli_family_text( $collection['media']['hero']['caption'] ?? '', $lang ),
		);
	}

	$finishes  = afoideli_tp_finishes( $record, $collection, $lang );
	$general   = afoideli_tp_general_picture( $record, $finishes, $lang );
	$selection = afoideli_tp_selection( $finishes, $record, $asked );
	$chosen    = null !== $selection ? $finishes[ $selection['index'] ] : null;
	$first     = null !== $selection ? $finishes[ $selection['first'] ] : null;
	$parts     = afoideli_tp_parts( $record, $lang );
	$type      = afoideli_family_text( $record['type'] ?? '', $lang );
	$reach     = afoideli_tp_fact( $record, array( 'Spout projection' ), $lang );
	$designer  = afoideli_tp_fact( $record, array( 'Designer' ), $lang );
	$siblings  = afoideli_tp_siblings( $record, $lang, $prefix );
	$arr       = $siblings['arrangement'];

	// The specifications: every key fact but those the identity shows, then the features that are not the arrangement.
	$shown     = array( 'Designer', 'Spout projection' );
	$facts     = array();
	$measures  = array();
	$code_fact = afoideli_tp_fact( $record, array( 'Code' ), $lang );
	foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $fact ) {
		if ( ! is_array( $fact ) || in_array( afoideli_family_text( $fact['label'] ?? '', 'en' ), $shown, true ) ) {
			continue;
		}
		$label = trim( afoideli_family_text( $fact['label'] ?? '', $lang ) );
		$value = trim( afoideli_family_text( $fact['value'] ?? '', $lang ) );
		if ( '' !== $label && '' !== $value ) {
			$entry = array(
				'label' => $label,
				'value' => $value,
			);
			$key = strtolower( trim( afoideli_family_text( $fact['label'] ?? '', 'en' ) ) );
			if ( 'code' === $key && $value === ( $code_fact['value'] ?? '' ) && ! array_filter( array_column( $finishes, 'code' ), static fn( $code ) => '' !== $code && $value !== $code ) ) {
				// The same reference is printed above the enquiry on every finish.
				continue;
			}
			if ( in_array( $key, array( 'spout length', 'length', 'diameter', 'thickness', 'dimensions', 'size' ), true ) ) {
				$measures[] = $entry;
			} else {
				$facts[] = $entry;
			}
		}
	}
	$features = array();
	foreach ( is_array( $record['features'] ?? null ) ? $record['features'] : array() as $feature ) {
		$line = trim( afoideli_family_text( $feature, $lang ) );
		if ( '' !== $line && ( '' === $arr['key'] || strtolower( trim( afoideli_family_text( $feature, 'en' ) ) ) !== $arr['key'] ) && ! in_array( $line, $features, true ) ) {
			$features[] = $line;
		}
	}
	$technical = is_array( $record['technical'] ?? null ) && array() !== (array) ( $record['technical']['rows'] ?? array() ) ? $record['technical'] : null;
	$separate  = array();
	foreach ( is_array( $record['scope']['separate'] ?? null ) ? $record['scope']['separate'] : array() as $part ) {
		$line = trim( afoideli_family_text( $part, $lang ) );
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
		$group = trim( afoideli_family_text( $finish['group'] ?? '', $lang ) );
		if ( ! isset( $extras[ $group ] ) ) {
			$extras[ $group ] = array(
				'label' => $group,
				'items' => array(),
			);
		}
		$extras[ $group ]['items'][] = array(
			'name' => afoideli_family_text( $finish['name'] ?? '', $lang ),
			'code' => trim( afoideli_family_text( $finish['note'] ?? '', $lang ) ),
		);
	}
	$downloads = array();
	foreach ( is_array( $record['downloads'] ?? null ) ? $record['downloads'] : array() as $file ) {
		if ( ! is_array( $file ) ) {
			continue;
		}
		$label = afoideli_family_text( $file['label'] ?? '', $lang );
		if ( '' === $label ) {
			continue;
		}
		$url         = is_string( $file['file'] ?? null ) && '' !== $file['file'] && 'request' !== ( $file['status'] ?? '' ) ? afoideli_family_media( $file['file'] ) : '';
		$downloads[] = array(
			'label' => $label,
			'type'  => is_string( $file['type'] ?? null ) ? $file['type'] : '',
			'key'   => afoideli_family_file_key( $file ),
			'url'   => $url,
		);
	}

	$title = null !== $coll && '' !== $coll['name'] ? $coll['name'] : $name;
	// The product's own reference where no finish prints one: its key fact «Code» (Treemme), else its name.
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
		'summary'   => afoideli_family_text( $record['summary'] ?? '', $lang ),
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
		'measures'  => $measures,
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
	$identity = array( $title, $type, $title . ' ' . $type, $type . ' ' . $arr['label'] );
	foreach ( array_filter( array_merge( array( $reach ), $measures ) ) as $measure ) {
		$identity[] = $type . ' ' . $measure['label'] . ' ' . $measure['value'];
		$identity[] = $type . ' ' . $measure['value'];
	}
	$model['note']  = afoideli_family_product_note( $model['summary'], $identity );
	$model['specs'] = '' !== $model['note'] || array() !== $facts || array() !== $features || null !== $technical || array() !== $extras;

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
	$band             = afoideli_family_band(
		array(
			'lang'    => $lang,
			'name'    => $title,
			'path'    => $path,
			'request' => 'info',
		)
	);
	// The product reference travels with the selected finish in the request.
	$chip = implode( ' ', array_filter( array( $brand['name'], null !== $coll ? $coll['name'] : '', $name ), 'strlen' ) );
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
	$category = is_string( $record['category'] ?? null ) && '' !== $record['category'] ? $record['category'] : ( is_array( $coll['record'] ?? null ) ? (string) ( $coll['record']['category'] ?? '' ) : '' );
	return afoideli_family_trail(
		$lang,
		$prefix,
		array(
			afoideli_family_category_step( $category, $lang, $prefix ),
			array(
				'label' => null !== $coll && null !== $coll['path'] ? $coll['name'] : null,
				'path'  => null !== $coll ? $coll['path'] : null,
			),
		),
		$record['name']
	);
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
	$coll   = null !== $model['coll'] ? $model['coll']['name'] : '';

	$title = afoideli_family_seo( $record, 'title', $lang );
	if ( '' === $title ) {
		$title = implode( ' · ', array_filter( array( $model['name'], $coll, $model['brand']['name'], $model['labels']['business'] ), 'strlen' ) );
	}
	$description = afoideli_family_seo( $record, 'description', $lang );
	if ( '' === $description ) {
		$description = afoideli_tp_description( $model );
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
			// The picture of the page without a query: the opening finish's own, else the product's own.
			'picture'     => null !== $model['first'] && null !== $model['first']['photo'] ? $model['first']['photo'] : $model['general'],
			'preload'       => null !== $model['picture'] ? $model['picture']['url'] : null,
			'preload_width' => null !== $model['picture'] ? $model['picture']['width'] : 0,
			'preload_sizes' => afoideli_tpr_sizes()['product'],
			'hidden'      => ! afoideli_family_published( $record ),
			'ld'          => static function ( $description, $canonical, $picture ) use ( $model ) {
				return afoideli_tp_structured_data( $model, $description, $canonical, $picture );
			},
		)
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
	if ( '' !== $model['summary'] ) {
		return afoideli_family_plain( $model['summary'] );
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
	return afoideli_family_plain( implode( '. ', $parts ) . '.' );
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
	return afoideli_family_product_ld( $model, $description, $canonical, $picture, $model['name'], trim( $model['title'] . ( $model['title'] !== $model['name'] ? ' ' . $model['name'] : '' ) ) );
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
