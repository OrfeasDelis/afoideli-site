<?php
/**
 * The product sheet family, for tile products (docs/design/pages/PRODUCT_SHEET.md): every product whose record's
 * `category`, or else its collection's, is `tiles`, drawn from its record at /products/<slug>/ and /en/products/<slug>/
 * (D-041). Until their own families are designed, the products of the categories of AFOIDELI_PS_OTHERS use the sheet as
 * well (D-215): most of them had only WordPress's own post, a name and a date.
 *
 * How it joins the theme: on the shared base (inc/family.php, D-115), which joins it to the router's filter
 * `afoideli_family_route` before the pack is looked in (D-042), gives it its sheet and script, and keeps the chosen
 * code in the other language's link. afoideli_ps_page() returns a page record of the shape of a page of the pack, and
 * views/pack-page.php prints it. The frame is the language's /__frame from the pack; `main` is views/product-sheet.php;
 * the request band is views/enquiry-band.php. With the plugin inactive, or no published tile product at the address,
 * nothing here answers.
 *
 * The record is read with the base's readers (text in a language, numbers, units, picture addresses, the posts of a
 * record) and the tile collection's own (inc/tile-collection.php: the room gallery and the size tables of a
 * collection), which this file calls and never changes.
 *
 * The head tags are the theme's (D-031, D-044): title, description, canonical, alternates, Open Graph, robots and the
 * JSON-LD are built here from the record and printed by inc/head.php.
 *
 * Nothing here writes to the database. A template names no record: what differs between two pages comes from the record.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it. */
const AFOIDELI_PS_FAMILY = 'product-sheet';

/** The categories whose products use this sheet until each has a page of its own design (D-215). */
const AFOIDELI_PS_OTHERS = array( 'furniture', 'wall-panels', 'accessories', 'radiators', 'wellness', 'shading', 'mirrors' );

/**
 * The lock's slots (docs/locks/product-sheet.md, D-046): the products whose front views were reviewed by the designer,
 * so that the sheet frames the whole piece within the picture's studio margin and draws the size guides beside it, as
 * the approved proposal draws the pilot. Every other product's picture is contained with the system's inset. No field
 * of the record says that a picture was reviewed; until the owner decides one, this list does.
 */
const AFOIDELI_PS_REVIEWED = array( 'florim-sensiterre-modulo-listello' );

/**
 * The family's interface words, from the specification's "Labels" table. Content never comes from here.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_ps_labels( $lang ) {
	$el = array(
		'room_jump'   => 'Στον χώρο',
		'options'     => 'Χρώματα και κωδικοί',
		'colour'      => 'Χρώμα',
		'code_of'     => 'Κωδικός %s',
		'legend'      => 'Χρώμα · Κωδικός %s',
		'spec'        => 'Στοιχεία για όλα τα χρώματα',
		'more'        => 'Άλλα στοιχεία',
		'size'        => 'Μέγεθος',
		'thickness'   => 'Πάχος',
		'samples'     => 'Ζητήστε δείγματα',
		'enquiry'     => 'Αίτημα',
		'save'        => 'Προσθήκη στη λίστα επιλογών',
		'save_short'  => 'Αποθήκευση',
		'saved_short' => 'Στη λίστα',
		'copy'        => 'Αντιγραφή',
		'copy_object' => ' στοιχείων',
		'copied'      => 'Τα στοιχεία αντιγράφηκαν.',
		'manual'      => 'Επιλέξτε το κείμενο για αντιγραφή.',
		'files'       => 'Αρχεία συλλογής',
		'room'        => 'Στον χώρο',
		'pictured'    => 'Στη φωτογραφία της %s',
		'enlarge'     => 'Μεγέθυνση εικόνας',
		'prev'        => 'Προηγούμενο χρώμα',
		'next'        => 'Επόμενο χρώμα',
		'close'       => 'Κλείσιμο',
		'pending'     => 'Εικόνα σε αναμονή',
		'model_photo' => 'Φωτογραφία μοντέλου',
		'not_found'   => 'Ο κωδικός δεν βρέθηκε. Εμφανίζεται το %s.',
		'colours'     => 'Χρώματα',
		'business'    => 'Αφοί Δελή',
	);
	$en = array(
		'room_jump'   => 'In the room',
		'options'     => 'Colours and codes',
		'colour'      => 'Colour',
		'code_of'     => '%s code',
		'legend'      => 'Colour · %s code',
		'spec'        => 'Specifications for all colours',
		'more'        => 'Further specifications',
		'size'        => 'Size',
		'thickness'   => 'Thickness',
		'samples'     => 'Request samples',
		'enquiry'     => 'Enquiry',
		'save'        => 'Add to shortlist',
		'save_short'  => 'Save to list',
		'saved_short' => 'In your list',
		'copy'        => 'Copy',
		'copy_object' => ' specifications',
		'copied'      => 'Specifications copied.',
		'manual'      => 'Select the text to copy.',
		'files'       => 'Collection files',
		'room'        => 'In the room',
		'pictured'    => 'In %s’s photograph',
		'enlarge'     => 'Enlarge image',
		'prev'        => 'Previous colour',
		'next'        => 'Next colour',
		'close'       => 'Close',
		'pending'     => 'Image pending',
		'model_photo' => 'Model photo',
		'not_found'   => 'Code not found. Showing %s.',
		'colours'     => 'Colours',
		'business'    => 'Afoi Deli',
	);
	return 'en' === $lang ? $en : $el;
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * Whether a product record draws on this family (D-041): its own `category`, or else its collection's, is `tiles`.
 *
 * @param array $record A product record.
 * @return bool
 */
function afoideli_ps_is_tile( $record ) {
	return 'tiles' === afoideli_family_product_category( $record );
}

/**
 * Whether a product record is drawn on this sheet: a tile product, or one of a category without a page of its own.
 *
 * @param array $record A product record.
 * @return bool
 */
function afoideli_ps_accepts( $record ) {
	return afoideli_ps_is_tile( $record ) || in_array( afoideli_family_product_category( $record ), AFOIDELI_PS_OTHERS, true );
}

/**
 * The tile product a request asks for, or null: the plugin is active, the path is /products/<slug>, a published post of
 * the catalogue carries that slug, its record is a tile product with that slug, and the record has a published post in
 * the request's language. As for the tile collection, the record is found by its Greek post's slug and the English post
 * by the record's id (without Polylang Pro the English slug has a suffix).
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ record, langs, page ]: the record, its languages, and this family's page builder.
 */
function afoideli_ps_route( $request ) {
	return afoideli_family_record_route( $request, 'product', 'afoideli_ps_accepts' );
}

afoideli_family_register(
	AFOIDELI_PS_FAMILY,
	array(
		'route' => 'afoideli_ps_route',
		'page'  => 'afoideli_ps_page',
		'keep'  => '#sheet',
	)
);

// ------------------------------------------------------------------------------------------------- the page

/**
 * The page record of a tile product, of the shape of a page of the pack. Null when the frame cannot be read.
 *
 * @param array $hit     afoideli_ps_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_ps_page( $hit, $request ) {
	return afoideli_family_page(
		AFOIDELI_PS_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit ) {
			$model = afoideli_ps_model( $hit['record'], $lang, $hit['langs'], afoideli_ps_query() );
			return array(
				'main'    => afoideli_family_view( 'product-sheet', array( 'afoideli_ps' => $model ) ),
				'head'    => afoideli_ps_head( $model, $frame ),
				'islands' => (object) $model['islands'],
				'query'   => $model['selection_query'],
			);
		}
	);
}

/**
 * The codes the address asks for: every value of `cod` in the query as it came (a key given twice is two values).
 * Read only to be compared with the record's codes. A finish whose maker prints no code is named by its id, `fin`
 * (D-216), and stands here as "fin:<id>".
 *
 * @return string[]
 */
function afoideli_ps_query() {
	$asked = afoideli_family_query( array( 'cod', 'fin' ), false );
	return array_merge( $asked['cod'] ?? array(), array_map( static fn( $id ) => 'fin:' . $id, $asked['fin'] ?? array() ) );
}

/**
 * The finishes of a product as the sheet shows them, in the collection's colour order where a finish has a colour's
 * id, then in the record's order; each with its code and the row of `formats` that holds it, its swatch and its own
 * photograph (`finishes[].image`, a position in `gallery`). An article sold separately (`separate`) is not a finish.
 *
 * @param array      $record     The product record.
 * @param array|null $collection Its collection's record.
 * @param string     $lang       "el" or "en".
 * @return array<int, array>
 */
function afoideli_ps_finishes( $record, $collection, $lang ) {
	$gallery = is_array( $record['gallery'] ?? null ) ? $record['gallery'] : array();
	$formats = is_array( $record['formats'] ?? null ) ? array_values( $record['formats'] ) : array();
	$place   = array();
	foreach ( is_array( $collection['colours'] ?? null ) ? $collection['colours'] : array() as $index => $colour ) {
		if ( is_array( $colour ) && is_string( $colour['id'] ?? null ) && ! isset( $place[ $colour['id'] ] ) ) {
			$place[ $colour['id'] ] = $index;
		}
	}
	$tile = afoideli_ps_is_tile( $record );
	$list = array();
	foreach ( is_array( $record['finishes'] ?? null ) ? $record['finishes'] : array() as $index => $finish ) {
		if ( ! is_array( $finish ) || ! is_string( $finish['id'] ?? null ) || '' === $finish['id'] || true === ( $finish['separate'] ?? null ) ) {
			continue;
		}
		$id   = $finish['id'];
		$code = null;
		$row  = null;
		foreach ( $formats as $at => $format ) {
			$value = is_array( $format ) && is_array( $format['codes'] ?? null ) ? ( $format['codes'][ $id ] ?? null ) : null;
			if ( is_string( $value ) && '' !== $value ) {
				$code = $value;
				$row  = $at;
				break;
			}
		}
		// Outside the tiles a maker's code stands beside the finish.
		$note = afoideli_family_text( $finish['note'] ?? '', 'en' );
		if ( null === $code && array() === $formats && preg_match( '/^(?=.*\d)[A-Za-z0-9][A-Za-z0-9._-]{2,39}$/', $note ) ) {
			$code = $note;
		}
		$photo = null;
		$image = $finish['image'] ?? null;
		if ( is_int( $image ) && is_array( $gallery[ $image ] ?? null ) && is_string( $gallery[ $image ]['src'] ?? null ) && '' !== $gallery[ $image ]['src'] ) {
			$photo = afoideli_ps_picture( $gallery[ $image ], $lang );
		}
		$list[] = array(
			'id'     => $id,
			'name'   => afoideli_family_text( $finish['name'] ?? $id, $lang ),
			'group'  => afoideli_family_text( $finish['group'] ?? '', $lang ),
			'swatch' => afoideli_family_media( $finish['swatch'] ?? null ),
			'status' => in_array( $finish['status'] ?? 'documented', array( 'unavailable', 'unknown' ), true ) ? $finish['status'] : 'documented',
			'code'   => $code,
			'fin'    => null === $code && ! $tile ? $id : '',
			'row'    => $row,
			'image'  => is_int( $image ) ? $image : null,
			'photo'  => $photo,
			'order'  => array( isset( $place[ $id ] ) ? 0 : 1, isset( $place[ $id ] ) ? $place[ $id ] : $index, $index ),
		);
	}
	usort(
		$list,
		static function ( $a, $b ) {
			return $a['order'] <=> $b['order'];
		}
	);
	foreach ( $list as $at => $finish ) {
		unset( $list[ $at ]['order'] );
	}
	return $list;
}

/**
 * A picture of the record as the page prints it: its address, pixel size and alternative text in one language.
 *
 * @param array  $picture An ImageRef.
 * @param string $lang    "el" or "en".
 * @return array{url: string, width: int, height: int, alt: string}
 */
function afoideli_ps_picture( $picture, $lang ) {
	return array(
		'url'    => afoideli_family_media( $picture['src'] ?? null ),
		'width'  => (int) ( $picture['width'] ?? 0 ),
		'height' => (int) ( $picture['height'] ?? 0 ),
		'alt'    => afoideli_family_text( $picture['alt'] ?? '', $lang ),
	);
}

/**
 * What each picture of the page asks for (D-121): the `sizes` of each slot, what the sheet draws it at for each width of
 * the screen, measured in Chrome from 320 to 1920 px on florim-sensiterre-modulo-listello (docs/locks/product-sheet.md,
 * part 4). The piece's is the head's preload's too.
 *
 * @return array<string, string>
 */
function afoideli_ps_sizes() {
	return array(
		'piece'  => '(max-width: 760px) calc(108vw - 32px), (max-width: 1050px) 75.1vw, (max-width: 1560px) 58.4vw, 910px',
		'square' => '(max-width: 760px) calc(24.4vw - 14px), (max-width: 1050px) 10.4vw, (max-width: 1550px) 7.75vw, 120px',
		'thumbnail' => '(max-width: 760px) calc(24.4vw - 14px), (max-width: 1050px) 10.4vw, (max-width: 1550px) 7.75vw, 120px',
		'room'   => '(max-width: 760px) calc(100vw - 36px), (max-width: 1050px) 53.1vw, (max-width: 1555px) 59.3vw, 922px',
		'chip'   => '48px',
	);
}

/**
 * The product's own picture, shown where the chosen finish has none, or where there is no finish: the first picture of
 * `gallery` that no finish names as its own, else the card where the gallery is empty. Null when there is none: the
 * page then shows the placeholder. A picture of one finish never stands for another (the proposal's notes).
 *
 * @param array  $record   The product record.
 * @param array  $finishes afoideli_ps_finishes().
 * @param string $lang     "el" or "en".
 * @return array|null
 */
function afoideli_ps_general_picture( $record, $finishes, $lang ) {
	$gallery = is_array( $record['gallery'] ?? null ) ? $record['gallery'] : array();
	$named   = array();
	foreach ( $finishes as $finish ) {
		if ( null !== $finish['image'] ) {
			$named[ $finish['image'] ] = true;
		}
	}
	foreach ( $gallery as $index => $picture ) {
		if ( ! isset( $named[ $index ] ) && is_array( $picture ) && is_string( $picture['src'] ?? null ) && '' !== $picture['src'] ) {
			return afoideli_ps_picture( $picture, $lang );
		}
	}
	$card = $record['media']['card'] ?? null;
	if ( array() === $gallery && is_array( $card ) && is_string( $card['src'] ?? null ) && '' !== $card['src'] ) {
		return afoideli_ps_picture( $card, $lang );
	}
	return null;
}

/**
 * The facts table: one row for each row of `formats` that holds a code of a finish (every row where none holds a code),
 * with its size and thickness; the surface from the key facts. Where the record has no row, the key facts' size and
 * thickness make the one row. The other key facts are listed under it. A column shows where a row has a value.
 *
 * @param array  $record   The product record.
 * @param array  $finishes afoideli_ps_finishes().
 * @param string $lang     "el" or "en".
 * @return array{columns: array, rows: array, uses: array, more: array}
 */
function afoideli_ps_facts( $record, $finishes, $lang ) {
	$labels  = afoideli_ps_labels( $lang );
	$formats = is_array( $record['formats'] ?? null ) ? array_values( $record['formats'] ) : array();
	$used    = array();
	foreach ( $finishes as $finish ) {
		if ( null !== $finish['row'] ) {
			$used[ $finish['row'] ] = true;
		}
	}

	// The key facts, by their English label.
	$facts = array();
	foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $fact ) {
		if ( is_array( $fact ) ) {
			$key = afoideli_family_text( $fact['label'] ?? '', 'en' );
			if ( '' !== $key && ! isset( $facts[ $key ] ) ) {
				$facts[ $key ] = array(
					'label' => afoideli_family_text( $fact['label'] ?? '', $lang ),
					'value' => afoideli_family_nbsp( afoideli_family_text( $fact['value'] ?? '', $lang ) ),
				);
			}
		}
	}
	$surface_key = isset( $facts['Surface'] ) ? 'Surface' : ( isset( $facts['Finish'] ) ? 'Finish' : null );
	$surface     = null !== $surface_key ? $facts[ $surface_key ]['value'] : '';
	// Keep longer finish notes in the disclosure and use a printed size even when no format row exists.
	if ( mb_strlen( $surface, 'UTF-8' ) > 48 ) {
		$surface     = '';
		$surface_key = null;
	}
	$size_label = $labels['size'];

	$rows = array();
	foreach ( $formats as $at => $format ) {
		if ( ! is_array( $format ) || ( array() !== $used && ! isset( $used[ $at ] ) ) ) {
			continue;
		}
		$rows[] = array(
			'index'     => $at,
			'size'      => afoideli_family_nbsp( afoideli_family_text( $format['format'] ?? '', $lang ) ),
			'thickness' => afoideli_family_mm( $format['thickness'] ?? null, $lang ),
			'surface'   => $surface,
		);
	}
	$taken = array( 'Size', 'Sizes', $surface_key );
	if ( array() === $rows ) {
		$size = '';
		foreach ( array( 'Size', 'Sizes', 'Dimensions', 'Real size', 'Nominal size' ) as $key ) {
			if ( '' !== ( $facts[ $key ]['value'] ?? '' ) ) {
				$size       = $facts[ $key ]['value'];
				$size_label = $facts[ $key ]['label'] ?: $labels['size'];
				$taken[]    = $key;
				break;
			}
		}
		$thickness = $facts['Thickness']['value'] ?? '';
		if ( '' !== $size || '' !== $thickness || '' !== $surface ) {
			$rows[]  = array(
				'index'     => null,
				'size'      => $size,
				'thickness' => $thickness,
				'surface'   => $surface,
			);
			$taken[] = 'Thickness';
		}
	} else {
		$any = false;
		foreach ( $rows as $row ) {
			$any = $any || '' !== $row['thickness'];
		}
		if ( $any ) {
			$taken[] = 'Thickness';
		}
	}

	$columns = array();
	foreach ( array(
		'size'      => $size_label,
		'thickness' => $labels['thickness'],
		'surface'   => null !== $surface_key ? $facts[ $surface_key ]['label'] : '',
	) as $key => $label ) {
		foreach ( $rows as $row ) {
			if ( '' !== $row[ $key ] ) {
				$columns[ $key ] = $label;
				break;
			}
		}
	}
	if ( array() === $columns ) {
		$rows = array();
	}

	$more = array();
	$uses = array();
	foreach ( $facts as $key => $fact ) {
		if ( ! in_array( $key, $taken, true ) && '' !== $fact['label'] && '' !== $fact['value'] ) {
			if ( in_array( $key, array( 'Use', 'Intended use' ), true ) ) {
				$uses[] = $fact;
			} else {
				$more[] = $fact;
			}
		}
	}
	return array(
		'columns' => $columns,
		'rows'    => $rows,
		'uses'    => $uses,
		'more'    => $more,
	);
}

/**
 * The finish the page opens on (the specification, "The selection"): the one whose code the address names, where it
 * names exactly one code and a finish has it; else the one article of this product that the collection's lead
 * photograph names; else the first finish with a code; else the first finish. Null without finishes.
 *
 * @param array    $finishes afoideli_ps_finishes().
 * @param array    $lead     The rows of the collection's lead photograph's `shown`.
 * @param string   $id       The product's id.
 * @param string[] $asked    afoideli_ps_query().
 * @return array|null { index, first, from_query, notice }
 */
function afoideli_ps_selection( $finishes, $lead, $id, $asked ) {
	if ( array() === $finishes ) {
		return null;
	}
	$by_code = array();
	foreach ( $finishes as $index => $finish ) {
		if ( null !== $finish['code'] && ! isset( $by_code[ $finish['code'] ] ) ) {
			$by_code[ $finish['code'] ] = $index;
		} elseif ( '' !== $finish['fin'] ) {
			$by_code[ 'fin:' . $finish['fin'] ] = $index;
		}
	}
	$named = array();
	foreach ( $lead as $row ) {
		if ( is_array( $row ) && is_array( $row['ref'] ?? null ) && 'product' === ( $row['ref']['type'] ?? '' ) && $id === ( $row['ref']['id'] ?? null )
			&& is_string( $row['code'] ?? null ) && isset( $by_code[ $row['code'] ] ) ) {
			$named[ $by_code[ $row['code'] ] ] = true;
		}
	}
	if ( 1 === count( $named ) ) {
		$first = (int) array_key_first( $named );
	} elseif ( array() !== $by_code ) {
		$first = min( $by_code );
	} else {
		$first = 0;
	}
	$from = 1 === count( $asked ) && isset( $by_code[ $asked[0] ] ) ? $by_code[ $asked[0] ] : null;
	return array(
		'index'      => null !== $from ? $from : $first,
		'first'      => $first,
		'from_query' => null !== $from,
		'notice'     => array() !== $asked && null === $from,
	);
}

/**
 * Everything the template prints, worked out from the record: no HTML here, only values.
 *
 * @param array    $record The product's record.
 * @param string   $lang   "el" or "en".
 * @param array    $langs  The languages the record is published in.
 * @param string[] $asked  afoideli_ps_query().
 * @return array
 */
function afoideli_ps_model( $record, $lang, $langs, $asked ) {
	$labels    = afoideli_ps_labels( $lang );
	$tile      = afoideli_ps_is_tile( $record );
	if ( ! $tile ) {
		$labels = array_merge(
			$labels,
			'en' === $lang
				? array( 'options' => 'Finishes and codes', 'colour' => 'Finish', 'legend' => 'Finish · %s code', 'colours' => 'Finishes', 'prev' => 'Previous finish', 'next' => 'Next finish' )
				: array( 'options' => 'Φινιρίσματα και κωδικοί', 'colour' => 'Φινίρισμα', 'legend' => 'Φινίρισμα · Κωδικός %s', 'colours' => 'Φινιρίσματα', 'prev' => 'Προηγούμενο φινίρισμα', 'next' => 'Επόμενο φινίρισμα' )
		);
	}
	$id        = (string) $record['id'];
	$name      = (string) $record['name'];
	$prefix    = 'en' === $lang ? '/en' : '';
	$path      = $prefix . '/products/' . $record['slug'];
	$brand     = afoideli_family_brand( $record['brand'], $prefix );

	// The collection, and its page where it is a tile collection published in this language.
	$collection = is_string( $record['collection'] ?? null ) ? afoideli_record( 'collection', $record['collection'] ) : null;
	$coll       = null;
	if ( is_array( $collection ) ) {
		$slug = (string) ( $collection['slug'] ?? '' );
		$hit  = $tile ? afoideli_tc_find( $slug ) : afoideli_family_find( 'collection', $slug, '__return_true' );
		$coll = array(
			'record'  => $collection,
			'name'    => (string) ( $collection['name'] ?? '' ),
			'path'    => null !== $hit && in_array( $lang, $hit['langs'], true ) ? $prefix . '/collections/' . $collection['slug'] : null,
			'gallery' => afoideli_tc_gallery( $collection, $lang ),
		);
	}

	$finishes  = afoideli_ps_finishes( $record, $collection, $lang );
	$general   = afoideli_ps_general_picture( $record, $finishes, $lang );
	// A piece browsed by use shows its model where the finish has no photograph, and says so (D-229); where every photograph
	// is some finish's own, the model's is the one of its card.
	$modelled = afoideli_catlines_is( afoideli_family_product_category( $record ) );
	$borrowed = $modelled && null === $general && is_array( $record['media']['card'] ?? null ) && is_string( $record['media']['card']['src'] ?? null ) && '' !== $record['media']['card']['src'];
	$general  = $borrowed ? afoideli_ps_picture( $record['media']['card'], $lang ) : $general;
	$lead      = null !== $coll && array() !== $coll['gallery'] ? $coll['gallery'][0]['shown'] : array();
	$selection = afoideli_ps_selection( $finishes, $lead, $id, $asked );
	$chosen    = null !== $selection ? $finishes[ $selection['index'] ] : null;
	$first     = null !== $selection ? $finishes[ $selection['first'] ] : null;

	$model = array(
		'lang'      => $lang,
		'langs'     => $langs,
		'labels'    => $labels,
		'record'    => $record,
		'id'        => $id,
		'name'      => $name,
		'path'      => $path,
		'brand'     => $brand,
		'type'      => afoideli_family_text( $record['type'] ?? '', $lang ),
		'summary'   => afoideli_family_text( $record['summary'] ?? '', $lang ),
		'review'    => 'production' !== afoideli_stage(),
		'coll'      => $coll,
		'crumbs'    => afoideli_ps_crumbs( $record, $lang, $prefix, $coll ),
		'finishes'  => $finishes,
		'general'   => $general,
		'selection' => $selection,
		'chosen'    => $chosen,
		'picture'   => null !== $chosen && null !== $chosen['photo'] ? $chosen['photo'] : $general,
		'modelled'  => $modelled && null !== $general && array() !== $finishes,
		'borrowed'  => $borrowed,
		'facts'     => afoideli_ps_facts( $record, $finishes, $lang ),
		'request'   => in_array( 'samples', (array) ( $record['enquiry']['types'] ?? array() ), true ) ? 'samples' : 'info',
		'code_of'   => sprintf( $labels['code_of'], $brand['name'] ),
		'legend'    => sprintf( $labels['legend'], $brand['name'] ),
		'notice'    => null !== $selection && $selection['notice'] && null !== $first ? sprintf( $labels['not_found'], $first['name'] ) : '',
	);
	$model['note']   = afoideli_family_product_note( $model['summary'], array( $name, $model['type'], $name . ' ' . $model['type'] ) );
	$model['guides'] = afoideli_ps_guides( $model );
	$model['room']   = afoideli_ps_room( $model, $lang, $prefix );
	$model['tile']   = $tile;

	// The stage, the photographs no finish names, and the collection's room (inc/product-look.php, D-215).
	$photos         = array_filter( array_merge( array_column( $finishes, 'photo' ), array( $general ) ) );
	$model['stage'] = afoideli_look_stage( $model['picture'], $photos );
	if ( $tile && ' is-photo' === $model['stage']['class'] ) {
		$model['stage'] = array( 'class' => '', 'style' => '' );
	}
	$model['shots'] = array();
	$seen           = array_column( $photos, 'url' );
	foreach ( is_array( $record['gallery'] ?? null ) ? $record['gallery'] : array() as $picture ) {
		$picture = afoideli_family_picture( $picture, $lang );
		if ( null !== $picture && ! in_array( $picture['url'], $seen, true ) && count( $model['shots'] ) < 6 ) {
			$seen[]           = $picture['url'];
			$model['shots'][] = $picture + array( 'stage' => afoideli_look_stage( $picture ) );
		}
	}
	$model['siblings'] = afoideli_browse_products( $record, $lang );
	$model['closing'] = null === $model['room'] ? afoideli_look_room( $collection, $lang, $prefix, $seen ) : null;

	// What the maker states of a product outside the tiles is read at once, and its files are named.
	$model['features']  = array();
	$model['downloads'] = array();
	if ( ! $tile ) {
		foreach ( (array) ( $record['features'] ?? array() ) as $feature ) {
			$model['features'][] = afoideli_family_text( $feature, $lang );
		}
		foreach ( (array) ( $record['downloads'] ?? array() ) as $file ) {
			$model['downloads'][] = array(
				'label' => afoideli_family_text( $file['label'] ?? '', $lang ),
				'type'  => (string) ( $file['type'] ?? '' ),
			);
		}
	}
	$model['files'] = $tile && null !== $coll && null !== $coll['path'] && ( array() !== (array) ( $collection['downloads'] ?? array() ) || is_array( $collection['technical'] ?? null ) ) ? $coll['path'] . '#documents' : null;

	$model['selection_query'] = null !== $chosen && $selection['from_query'] ? afoideli_ps_finish_query( $chosen ) : '';

	$model['band']    = afoideli_family_band( $model );
	$model['islands'] = array( 'LiveEnquiryForm' => array( $model['band']['props'] ) );
	return $model;
}

/**
 * The size guides beside a reviewed front view (D-046): the two sides of the first size of the facts table, «30x30»,
 * each with the unit the maker's collection tables print, cm. Null for a product that is not a slot, or whose picture
 * is not a finish's own.
 *
 * @param array $model The model so far.
 * @return array{across: string, down: string}|null
 */
function afoideli_ps_guides( $model ) {
	if ( ! in_array( $model['id'], AFOIDELI_PS_REVIEWED, true ) || null === $model['chosen'] || null === $model['chosen']['photo'] ) {
		return null;
	}
	$size = isset( $model['facts']['rows'][0] ) ? str_replace( "\u{00A0}", ' ', $model['facts']['rows'][0]['size'] ) : '';
	if ( ! preg_match( '/^(\d+(?:[.,]\d+)?)\s*x\s*(\d+(?:[.,]\d+)?)(?:\s*cm)?$/u', $size, $match ) ) {
		return null;
	}
	return array(
		'across' => $match[1] . "\u{00A0}cm",
		'down'   => $match[2] . "\u{00A0}cm",
	);
}

/**
 * The query of a chosen article's address: `cod`, encoded as an address encodes it.
 *
 * @param string|null $code An article code.
 * @return string Without "?"; "" without a code.
 */
function afoideli_ps_selection_query( $code ) {
	return is_string( $code ) && '' !== $code ? http_build_query( array( 'cod' => $code ), '', '&', PHP_QUERY_RFC3986 ) : '';
}

/**
 * The query of a finish's address: its code, or its id where the maker prints no code.
 *
 * @param array $finish A finish of afoideli_ps_finishes().
 * @return string Without "?"; "" for a tile's finish without a code.
 */
function afoideli_ps_finish_query( $finish ) {
	return '' !== $finish['fin'] ? http_build_query( array( 'fin' => $finish['fin'] ), '', '&', PHP_QUERY_RFC3986 ) : afoideli_ps_selection_query( $finish['code'] );
}

/**
 * The trail: Home, the category, the collection where it has a page, the name (the proposal's: no sub-category).
 *
 * @param array      $record The product record.
 * @param string     $lang   "el" or "en".
 * @param string     $prefix "" or "/en".
 * @param array|null $coll   The collection, as the model holds it.
 * @return array<int, array{label: string, path: string|null}>
 */
function afoideli_ps_crumbs( $record, $lang, $prefix, $coll ) {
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

/**
 * The room (the specification, "In the room"): the first of the collection's room photographs whose maker's list names
 * an article of this product (`shown[]` with `ref` this product and the code of one of its finishes). Each row of that
 * list that names an article the site can show becomes a link: an article of this product selects it here; an article
 * of the collection opens the collection on it; an article of another published tile product opens that product on
 * it. A row that names no article, or one the records do not hold, is left out. Null when no photograph names this
 * product.
 *
 * @param array  $model  The model so far.
 * @param string $lang   "el" or "en".
 * @param string $prefix "" or "/en".
 * @return array|null { photo, maker, rows }
 */
function afoideli_ps_room( $model, $lang, $prefix ) {
	$coll = $model['coll'];
	if ( null === $coll ) {
		return null;
	}
	$own = array();
	foreach ( $model['finishes'] as $finish ) {
		if ( null !== $finish['code'] && ! isset( $own[ $finish['code'] ] ) ) {
			$own[ $finish['code'] ] = $finish;
		}
	}
	$photo = null;
	foreach ( $coll['gallery'] as $picture ) {
		foreach ( $picture['shown'] as $row ) {
			if ( is_array( $row['ref'] ?? null ) && 'product' === ( $row['ref']['type'] ?? '' ) && $model['id'] === ( $row['ref']['id'] ?? null ) && is_string( $row['code'] ?? null ) && isset( $own[ $row['code'] ] ) ) {
				$photo = $picture;
				break 2;
			}
		}
	}
	if ( null === $photo ) {
		return null;
	}

	$range = null;
	$rows  = array();
	foreach ( $photo['shown'] as $row ) {
		$code = is_string( $row['code'] ?? null ) ? $row['code'] : '';
		if ( '' === $code ) {
			continue;
		}
		$ref = is_array( $row['ref'] ?? null ) ? $row['ref'] : null;
		if ( null !== $ref && 'product' === ( $ref['type'] ?? '' ) && $model['id'] === ( $ref['id'] ?? null ) ) {
			if ( ! isset( $own[ $code ] ) ) {
				continue;
			}
			$finish = $own[ $code ];
			$fact   = afoideli_ps_row_facts( $model['facts'], $finish['row'] );
			$rows[] = array(
				'href'   => '?' . afoideli_ps_selection_query( $code ) . '#sheet',
				'own'    => true,
				'code'   => $code,
				'swatch' => $finish['swatch'],
				'title'  => implode( ' · ', array_filter( array( $model['name'], $finish['name'], $finish['group'] ), 'strlen' ) ),
				'line'   => implode( ' · ', array_filter( array( $fact['size'], $fact['surface'], $code ), 'strlen' ) ),
			);
		} elseif ( null !== $ref && 'product' === ( $ref['type'] ?? '' ) && is_string( $ref['id'] ?? null ) ) {
			$other = afoideli_record( 'product', $ref['id'] );
			$hit   = is_array( $other ) ? afoideli_ps_find( (string) ( $other['slug'] ?? '' ) ) : null;
			if ( null === $hit || ! in_array( $lang, $hit['langs'], true ) ) {
				continue;
			}
			$others = afoideli_ps_finishes( $other, $coll['record'], $lang );
			foreach ( $others as $finish ) {
				if ( $code === $finish['code'] ) {
					$fact   = afoideli_ps_row_facts( afoideli_ps_facts( $other, $others, $lang ), $finish['row'] );
					$rows[] = array(
						'href'   => afoideli_url( $prefix . '/products/' . $other['slug'] ) . '?' . afoideli_ps_selection_query( $code ) . '#sheet',
						'own'    => false,
						'code'   => $code,
						'swatch' => $finish['swatch'],
						'title'  => implode( ' · ', array_filter( array( (string) $other['name'], $finish['name'], $finish['group'] ), 'strlen' ) ),
						'line'   => implode( ' · ', array_filter( array( $fact['size'], $fact['surface'], $code ), 'strlen' ) ),
					);
					break;
				}
			}
		} elseif ( null === $ref && null !== $coll['path'] ) {
			if ( null === $range ) {
				$range = afoideli_tc_range( $coll['record'], $lang, $coll['gallery'], array( 'col' => '', 'sur' => '', 'cod' => '' ) );
			}
			$at = null !== $range ? afoideli_tc_locate( $range['tables'], $code ) : null;
			if ( null === $at ) {
				continue;
			}
			$colour = $range['colours'][ $at['colour'] ];
			$rows[] = array(
				'href'   => afoideli_url( $coll['path'] ) . '?' . http_build_query(
					array(
						'col' => $at['colour'],
						'sur' => $at['surface'],
						'cod' => $code,
					),
					'',
					'&',
					PHP_QUERY_RFC3986
				) . '#range',
				'own'    => false,
				'code'   => $code,
				'swatch' => $colour['swatch'],
				'title'  => $coll['name'] . ' · ' . $colour['name'],
				'line'   => implode( ' · ', array_filter( array( afoideli_family_nbsp( $at['row']['format'] ), (string) ( $range['surfaces'][ $at['surface'] ] ?? '' ), $code ), 'strlen' ) ),
			);
		}
	}
	// This product's own articles first, then the others in the maker's order (the proposal's).
	usort(
		$rows,
		static function ( $a, $b ) {
			return (int) $b['own'] <=> (int) $a['own'];
		}
	);
	$brand = $model['brand']['name'];
	return array(
		'photo' => $photo,
		'maker' => sprintf( $model['labels']['pictured'], $brand ),
		'rows'  => $rows,
	);
}

/**
 * The size, thickness and surface of a finish's row in the facts table; the table's first row where it names none.
 *
 * @param array    $facts afoideli_ps_facts().
 * @param int|null $row   A finish's row of `formats`.
 * @return array{size: string, thickness: string, surface: string}
 */
function afoideli_ps_row_facts( $facts, $row ) {
	foreach ( $facts['rows'] as $line ) {
		if ( $line['index'] === $row ) {
			return $line;
		}
	}
	return isset( $facts['rows'][0] ) ? $facts['rows'][0] : array(
		'size'      => '',
		'thickness' => '',
		'surface'   => '',
	);
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * The page's head, of the shape of a pack page's, with `noindex` and `ld` as the tile collection's (D-031, D-044).
 * It does not depend on the address's query: a selection is the same page.
 *
 * @param array $model afoideli_ps_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_ps_head( $model, $frame ) {
	$record = $model['record'];
	$lang   = $model['lang'];
	$coll   = null !== $model['coll'] ? $model['coll']['name'] : '';

	$title = afoideli_family_seo( $record, 'title', $lang );
	if ( '' === $title ) {
		$title = implode( ' · ', array_filter( array( $model['name'], $coll, $model['brand']['name'], $model['labels']['business'] ), 'strlen' ) );
	}
	$description = afoideli_family_seo( $record, 'description', $lang );
	if ( '' === $description ) {
		$description = afoideli_ps_description( $model );
	}

	// The picture of the page without a query: the first selection's, else the product's own.
	$first = null !== $model['selection'] ? $model['finishes'][ $model['selection']['first'] ] : null;
	$el    = '/products/' . $record['slug'];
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
			'picture'     => null !== $first && null !== $first['photo'] ? $first['photo'] : $model['general'],
			'preload'       => null !== $model['picture'] ? $model['picture']['url'] : null,
			'preload_width' => null !== $model['picture'] ? $model['picture']['width'] : 0,
			'preload_sizes' => afoideli_ps_sizes()['piece'],
			'hidden'      => ! afoideli_family_published( $record ),
			'ld'          => static function ( $description, $canonical, $picture ) use ( $model ) {
				return afoideli_ps_structured_data( $model, $description, $canonical, $picture );
			},
		)
	);
}

/**
 * The description: the record's `summary` where it has one; else a line of what the page shows (D-044), «Modulo
 * listello · Διακοσμητικό · SensiTerre · Florim. 30x30 · 9 mm · Ματ. Χρώματα: Rosato, Mattone, Amaranto, Carbone.»
 * Each part only where the record holds it.
 *
 * @param array $model afoideli_ps_model().
 * @return string
 */
function afoideli_ps_description( $model ) {
	if ( '' !== $model['summary'] ) {
		return $model['summary'];
	}
	$parts = array( implode( ' · ', array_filter( array( $model['name'], $model['type'], null !== $model['coll'] ? $model['coll']['name'] : '', $model['brand']['name'] ), 'strlen' ) ) );
	$facts = array();
	foreach ( $model['facts']['rows'] as $row ) {
		$line = implode( ' · ', array_filter( array( $row['size'], $row['thickness'], $row['surface'] ), 'strlen' ) );
		if ( '' !== $line && ! in_array( $line, $facts, true ) ) {
			$facts[] = $line;
		}
	}
	if ( array() !== $facts ) {
		$parts[] = implode( ', ', $facts );
	}
	$names = array();
	foreach ( $model['finishes'] as $finish ) {
		if ( ! in_array( $finish['name'], $names, true ) ) {
			$names[] = $finish['name'];
		}
	}
	if ( array() !== $names ) {
		$parts[] = $model['labels']['colours'] . ': ' . implode( ', ', $names );
	}
	return afoideli_family_plain( implode( '. ', $parts ) . '.' );
}

/**
 * The structured data (D-044): an ItemPage whose main entity is the Product, named with its maker as a Brand, its
 * picture and its type; and a BreadcrumbList matching the trail. Nothing sold: no Offer, price, availability, rating,
 * GTIN or article code.
 *
 * @param array      $model       afoideli_ps_model().
 * @param string     $description The page's description.
 * @param string     $canonical   The page's address.
 * @param array|null $picture     The page's picture without a query.
 * @return array
 */
function afoideli_ps_structured_data( $model, $description, $canonical, $picture ) {
	return afoideli_family_product_ld( $model, $description, $canonical, $picture, $model['name'], $model['name'] );
}

// ------------------------------------------------------------------------------------------------- the request band

/**
 * What a request names on a tile product's page, from its record (inc/enquiry/site.php asks this after the tile
 * collection, before the pack; D-045): the page itself, «Florim Modulo listello», as the pack named it; or a chosen
 * article, `?cod=<code>`, where one finish has that code: «Florim Modulo listello · Mattone · 30x30 · 9 mm · Ματ ·
 * 781829», in Greek as the pack's answers are. Any other query names nothing: nothing is repaired.
 *
 * @param string      $greek   The page's Greek path, without query: "/products/<slug>".
 * @param string|null $query   The query as it came, without "?"; null for none.
 * @param bool        $english Whether the address was the English one.
 * @return array|false|null { key, label }; false when the path is a tile product's page and the query names nothing;
 *                          null when the path is not a tile product's page.
 */
function afoideli_ps_enquiry_resolve( $greek, $query, $english ) {
	if ( ! is_string( $greek ) || ! preg_match( '#^/products/[a-z0-9][a-z0-9-]*$#', $greek ) ) {
		return null;
	}
	$hit = afoideli_ps_route(
		array(
			'key'  => $greek,
			'lang' => $english ? 'en' : 'el',
		)
	);
	if ( null === $hit ) {
		return null;
	}
	$record = $hit['record'];
	$brand  = afoideli_record( 'brand', (string) $record['brand'] );
	$title  = trim( ( is_array( $brand ) && isset( $brand['name'] ) ? $brand['name'] . ' ' : '' ) . $record['name'] );
	if ( null === $query ) {
		return array(
			'key'   => $greek,
			'label' => $title,
		);
	}
	$parts = explode( '=', $query, 2 );
	if ( str_contains( $query, '&' ) || ! in_array( urldecode( $parts[0] ), array( 'cod', 'fin' ), true ) || ! isset( $parts[1] ) ) {
		return false;
	}
	$code       = urldecode( $parts[1] );
	$held       = 'fin' === urldecode( $parts[0] ) ? 'fin' : 'code';
	$collection = is_string( $record['collection'] ?? null ) ? afoideli_record( 'collection', $record['collection'] ) : null;
	$finishes   = afoideli_ps_finishes( $record, $collection, 'el' );
	foreach ( $finishes as $finish ) {
		if ( '' !== $code && $code === $finish[ $held ] ) {
			$fact  = afoideli_ps_row_facts( afoideli_ps_facts( $record, $finishes, 'el' ), $finish['row'] );
			return array(
				'key'   => $greek . '?' . afoideli_ps_finish_query( $finish ),
				'label' => implode( ' · ', array_filter( array_map( 'afoideli_family_plain', array( $title, $finish['name'], $finish['group'], $fact['size'], $fact['thickness'], $fact['surface'], (string) $finish['code'] ) ), 'strlen' ) ),
			);
		}
	}
	return false;
}
