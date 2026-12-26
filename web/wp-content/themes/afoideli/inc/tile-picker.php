<?php
/**
 * The tile collection's page: one picker (D-221; docs/design/pages/TILE_COLLECTION.md, "Tiles: one picker"). Drawn for
 * every collection of the categories AFOIDELI_TC_PICKED names: tiles and, since D-226, natural materials, whose colour is a choice by itself, and, since D-227, parquet, whose colour has a strip of grain and a room. The
 * other categories keep the page of inc/tile-collection.php.
 *
 * This file turns the collection's record and its decors' records into choices: tiles, decors and special pieces, each a
 * row the maker prints, never one put together from separate lists. views/tile-picker.php prints them as links, and
 * assets/js/tile-picker.js makes them one selection. What a page shows comes from what its record holds: no record, code
 * or page number is named here.
 *
 * The words "tile picker" are `afoideli_picker_…` in PHP and `pk-…` in the sheet: `afoideli_tp_…` and `tp-…` are the tap
 * product's.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The page's name in its page record: its sheet and script follow from it (inc/family.php). */
const AFOIDELI_PICKER_FAMILY = 'tile-picker';

/** From how many colours a palette is long: smaller samples with their names, a name to look for, its own scroll. */
const AFOIDELI_PICKER_LONG = 18;

/** The paperwork a visitor can ask for on every tile collection, by its key in `?doc=`. The first two have a place of their own. */
const AFOIDELI_PICKER_PAPERS = array(
	'catalogue'    => array( 'Κατάλογος', 'Catalogue' ),
	'technical'    => array( 'Γενικά τεχνικά χαρακτηριστικά', 'General technical properties' ),
	'certificates' => array( 'Πιστοποιήσεις', 'Certifications' ),
	'dop'          => array( 'Δήλωση επιδόσεων (DoP)', 'Declaration of Performance (DoP)' ),
	'leed'         => array( 'Τεκμηρίωση LEED', 'LEED documentation' ),
	'other'        => array( 'Άλλο έγγραφο', 'Other document' ),
);

afoideli_family_register( AFOIDELI_PICKER_FAMILY, array( 'keep' => '#range' ) );

/**
 * The page's own words; the rest are afoideli_tc_labels().
 *
 * @param string $lang  "el" or "en".
 * @param bool   $mixes Whether the page is a natural material's (D-226): a colour, not a tile, and two papers.
 * @param bool   $wood  Whether it is a floor's (D-227): each colour as its grain and in its room, a pattern and a grade.
 * @return array<string, string>
 */
function afoideli_picker_labels( $lang, $mixes = false, $wood = false ) {
	$el = array(
		'choices'     => 'Επιλογές της συλλογής',
		'kind'        => 'Είδος',
		'tile'        => 'Πλακάκια',
		'decor'       => 'Ντεκόρ',
		'element'     => 'Στοιχεία',
		'piece'       => 'Ειδικά τεμάχια',
		'design'      => 'Σχέδιο',
		'pairing'     => 'Συνδυασμός',
		'mode'        => 'Εικόνα',
		'mode_room'   => 'Χώρος',
		'mode_tile'   => 'Πλακάκι',
		'mode_decor'  => 'Ντεκόρ',
		'mode_part'   => 'Στοιχείο',
		'mode_piece'  => 'Τεμάχιο',
		'mode_laid'   => 'Τοποθέτηση',
		'enlarge'     => 'Μεγέθυνση εικόνας',
		'all_images'  => 'Όλες οι εικόνες (%d)',
		'example'     => 'Ενδεικτική απόχρωση',
		'page'        => 'σελ. %d',
		'catalogue'   => 'Κατάλογος',
		'photo'       => 'Φωτογραφία',
		'other'       => 'Η εικόνα δείχνει άλλη απόχρωση',
		'designer'    => 'Design',
		'dimensions'  => 'Διαστάσεις',
		'size_group'  => 'Διαστάσεις σε εκατοστά',
		'size_kinds'  => 'Επιφάνεια και πάχος',
		'hexagon'     => 'Εξάγωνο',
		'diamond'     => 'Ρόμβος',
		'triangle'    => 'Τρίγωνο',
		'round'       => 'Στρογγυλό',
		'irregular'   => 'Ακανόνιστο σχήμα',
		'files'       => 'Αρχεία και πιστοποιήσεις',
		'ask_files'   => 'Ζητήστε πιστοποιήσεις ή άλλα έγγραφα',
		'papers'      => 'Τεχνικά έγγραφα',
		'papers_what' => 'Ποια έγγραφα χρειάζεστε;',
		'papers_none' => 'Επιλέξτε τουλάχιστον ένα έγγραφο ή γράψτε μήνυμα.',
		'message'     => 'Μήνυμα (προαιρετικό)',
		'continue'    => 'Συνέχεια στο αίτημα',
		'sample'      => 'Ζητήστε δείγμα',
		'ask_piece'   => 'Αίτημα για το τεμάχιο',
		'ask'         => 'Αίτημα',
		'rooms'       => 'Η συλλογή στον χώρο',
		'choose'      => 'Επιλογή προϊόντος',
		'about'       => 'Η συλλογή',
		'invalid'     => 'Η επιλογή του συνδέσμου δεν βρέθηκε. Εμφανίζεται η αρχική επιλογή.',
		'changed'     => 'Νέα επιλογή: %s',
	);
	$en = array(
		'choices'     => 'Collection options',
		'kind'        => 'Type',
		'tile'        => 'Tiles',
		'decor'       => 'Décors',
		'element'     => 'Elements',
		'piece'       => 'Special pieces',
		'design'      => 'Design',
		'pairing'     => 'Pairing',
		'mode'        => 'Picture',
		'mode_room'   => 'Room',
		'mode_tile'   => 'Tile',
		'mode_decor'  => 'Décor',
		'mode_part'   => 'Element',
		'mode_piece'  => 'Piece',
		'mode_laid'   => 'Installation',
		'enlarge'     => 'Enlarge picture',
		'all_images'  => 'All images (%d)',
		'example'     => 'Example colour',
		'page'        => 'p. %d',
		'catalogue'   => 'Catalogue',
		'photo'       => 'Photograph',
		'other'       => 'The picture shows another colour',
		'designer'    => 'Design',
		'dimensions'  => 'Dimensions',
		'size_group'  => 'Dimensions in centimetres',
		'size_kinds'  => 'Surface and thickness',
		'hexagon'     => 'Hexagon',
		'diamond'     => 'Diamond',
		'triangle'    => 'Triangle',
		'round'       => 'Round',
		'irregular'   => 'Irregular shape',
		'files'       => 'Files & certifications',
		'ask_files'   => 'Request certificates or other documents',
		'papers'      => 'Technical documents',
		'papers_what' => 'Which documents do you need?',
		'papers_none' => 'Choose at least one document or write a message.',
		'message'     => 'Message (optional)',
		'continue'    => 'Continue to your enquiry',
		'sample'      => 'Request a sample',
		'ask_piece'   => 'Enquire about this piece',
		'ask'         => 'Enquire',
		'rooms'       => 'The collection in rooms',
		'choose'      => 'Choose this product',
		'about'       => 'The collection',
		'invalid'     => 'We couldn’t find the linked choice. The original selection is shown.',
		'changed'     => 'New selection: %s',
	);
	if ( $mixes ) {
		$el = array_merge( $el, array( 'mode_tile' => 'Χρώμα', 'files' => 'Τεχνικά έγγραφα', 'ask_files' => 'Ζητήστε τεχνικό φυλλάδιο ή προδιαγραφή' ) );
		$en = array_merge( $en, array( 'mode_tile' => 'Colour', 'files' => 'Technical documents', 'ask_files' => 'Request a data sheet or the specification' ) );
	}
	if ( $wood ) {
		$el = array_merge(
			$el,
			array(
				'mode_tile'  => 'Χρώματα',
				'mode_room'  => 'Χώροι',
				'rooms'      => 'Χώροι',
				'all_images' => 'Όλοι οι χώροι (%d)',
				'dimensions' => 'Διαστάσεις και διαλογή',
				'files'      => 'Τεχνικά στοιχεία και έγγραφα',
				'adjusted'   => 'Η προηγούμενη επιλογή δεν διατίθεται σε αυτόν τον συνδυασμό. Η επιλογή ενημερώθηκε.',
				'request'    => 'Αίτημα',
				'choose'     => 'Επιλογή χρώματος',
			)
		);
		$en = array_merge(
			$en,
			array(
				'mode_tile'  => 'Colours',
				'mode_room'  => 'Settings',
				'rooms'      => 'Settings',
				'all_images' => 'All settings (%d)',
				'dimensions' => 'Size and grade',
				'files'      => 'Technical details and documents',
				'adjusted'   => 'The previous combination is unavailable. The selection has been updated.',
				'request'    => 'Request',
				'choose'     => 'Select colour',
			)
		);
	}
	return 'en' === $lang ? $en : $el;
}

/**
 * The words of a collection chosen by model (D-228), over the page's own.
 *
 * @param string $lang "el" or "en".
 * @param bool   $many Whether it has several models: its pictures are models, else colours.
 * @return array<string, string>
 */
function afoideli_picker_model_labels( $lang, $many ) {
	return 'en' === $lang ? array(
		'mode_decor' => $many ? 'Models' : 'Colours',
		'mode_room'  => 'Settings',
		'rooms'      => 'Settings',
		'all_images' => 'All settings (%d)',
		'design'     => 'Model',
		'files'      => 'Technical details and documents',
		'request'    => 'Request',
		'code_short' => 'Code',
		'product'    => 'View product',
		'whole'      => 'The %s collection',
		'room_none'  => 'Setting image pending for %s',
		'item_none'  => 'Finish image pending for %s',
		'choose'     => 'Select',
		'dimension'  => 'Dimensions',
	) : array(
		'mode_decor' => $many ? 'Μοντέλα' : 'Χρώματα',
		'mode_room'  => 'Χώροι',
		'rooms'      => 'Χώροι',
		'all_images' => 'Όλοι οι χώροι (%d)',
		'design'     => 'Μοντέλο',
		'files'      => 'Τεχνικά στοιχεία και έγγραφα',
		'request'    => 'Αίτημα',
		'code_short' => 'Κωδ.',
		'product'    => 'Το προϊόν',
		'whole'      => 'Η συλλογή %s',
		'room_none'  => 'Εικόνα χώρου σε αναμονή για %s',
		'item_none'  => 'Εικόνα απόχρωσης σε αναμονή για %s',
		'choose'     => 'Επιλογή',
		'dimension'  => 'Διαστάσεις',
	);
}

// ------------------------------------------------------------------------------------------------- models (D-228)

/** The words of a name, in capitals, each once and in one order: «Reef Narrow» and «NARROW REEF» are the same. */
function afoideli_picker_name_words( $text ) {
	$words = array_values( array_unique( preg_split( '/[^\p{L}\p{N}]+/u', mb_strtoupper( (string) $text, 'UTF-8' ), -1, PREG_SPLIT_NO_EMPTY ) ) );
	sort( $words, SORT_STRING );
	return $words;
}

/**
 * The column of the maker's technical table that is a model's in a finish, by its heading and never by its place: the one
 * that names the model alone, else the one that names the model and the finish among others («IPN-UPN INOUT COTTO»).
 *
 * @param array  $heads The columns' headings, in English.
 * @param string $model The model's name.
 * @param string $tone  The finish's name.
 * @return int|null Null where no heading, or more than one, is its own.
 */
function afoideli_picker_model_column( $heads, $model, $tone ) {
	$name = afoideli_picker_name_words( $model );
	$both = afoideli_picker_name_words( $model . ' ' . $tone );
	$own  = array_keys( array_filter( $heads, static fn( $head ) => $name === afoideli_picker_name_words( $head ) ) );
	$own  = array() !== $own ? $own : array_keys( array_filter( $heads, static fn( $head ) => array() === array_diff( $both, afoideli_picker_name_words( $head ) ) ) );
	return 1 === count( $own ) ? (int) $own[0] : null;
}

/**
 * The maker's tests by column, each only with a value of its own. A row without a standard is no test but paperwork («VOC
 * Emission: available upon request»): it stays in the record and is asked for (D-226).
 *
 * @param array  $record The collection's record.
 * @param string $lang   "el" or "en".
 * @return array<int, array<int, array{label: string, norm: string, value: string}>>
 */
function afoideli_picker_model_tests( $record, $lang ) {
	$table = is_array( $record['technical'] ?? null ) ? $record['technical'] : array();
	$tests = array();
	foreach ( is_array( $table['rows'] ?? null ) ? $table['rows'] : array() as $row ) {
		foreach ( is_array( $row['values'] ?? null ) ? array_values( $row['values'] ) : array() as $at => $value ) {
			$text = afoideli_family_text( $value, $lang );
			if ( '' !== $text && isset( $table['columns'][ $at ] ) && '' !== afoideli_family_text( $row['norm'] ?? '', $lang ) ) {
				$tests[ $at ][] = array(
					'label' => rtrim( afoideli_family_text( $row['label'] ?? '', $lang ), '.' ),
					'norm'  => afoideli_family_text( $row['norm'] ?? '', $lang ),
					'value' => $text,
				);
			}
		}
	}
	return $tests;
}

/**
 * The models of a collection as the page's choices: afoideli_picker_decors(), each finish under its own photograph in its
 * own product, with its size read whole, its technical column, and the product's page where it has one of its own (a tile's
 * product leads back to this page, so none is offered for it).
 *
 * @param array  $designs afoideli_picker_decors().
 * @param array  $record  The collection's record.
 * @param string $lang    "el" or "en".
 * @return array
 */
function afoideli_picker_models( $designs, $record, $lang ) {
	$heads = array_map( static fn( $head ) => afoideli_family_text( $head, 'en' ), (array) ( $record['technical']['columns'] ?? array() ) );
	foreach ( $designs as $at => $design ) {
		$product = afoideli_record( 'product', $design['id'] );
		$facts   = afoideli_listing_facts( (array) $product );
		$own     = afoideli_listing_module( afoideli_family_text( $facts['nominal size'] ?? $facts['size'] ?? '', $lang ), $lang );
		$sizes   = array();
		foreach ( is_array( $product['formats'] ?? null ) ? $product['formats'] : array() as $row ) {
			foreach ( is_array( $row['codes'] ?? null ) ? $row['codes'] : array() as $code ) {
				$sizes[ (string) $code ] = afoideli_listing_module( afoideli_family_text( $row['format'] ?? '', $lang ), $lang );
			}
		}
		foreach ( $design['choices'] as $index => $choice ) {
			$size = $sizes[ $choice['code'] ] ?? $own;
			$designs[ $at ]['choices'][ $index ] = array_merge(
				$choice,
				array(
					'size'      => null !== $size ? $size[1] : $choice['size'],
					'thickness' => null !== $size ? '' : $choice['thickness'], // The third side says it.
					// Another finish's photograph is never shown for one that has none.
					'picture'   => $choice['other'] ? null : $choice['picture'],
					'other'     => false,
					'chips'     => ! $choice['other'] && null !== $choice['picture'] ? array( afoideli_picker_small( $choice['picture']['url'] ) ) : array(),
					'column'    => afoideli_picker_model_column( $heads, $design['name'], $choice['tone'] ),
				)
			);
		}
		$designs[ $at ]['page'] = is_array( $product ) && ! afoideli_ps_is_tile( $product ) ? ( 'en' === $lang ? '/en' : '' ) . '/products/' . $product['slug'] : '';
	}
	return $designs;
}

/**
 * The rooms of such a collection: the photographs with an association first (`finishSettings`), the card's before the
 * others, each captioned with every model and finish it shows and linked to it. A photograph without one says the
 * collection's name: no model is guessed.
 *
 * @param array  $gallery afoideli_tc_gallery().
 * @param array  $record  The collection's record.
 * @param array  $designs afoideli_picker_models().
 * @param string $whole   «Η συλλογή %s».
 * @return array
 */
function afoideli_picker_model_rooms( $gallery, $record, $designs, $whole ) {
	$named = array_column( $designs, null, 'id' );
	$shows = array();
	foreach ( is_array( $record['finishSettings'] ?? null ) ? $record['finishSettings'] : array() as $setting ) {
		$slot    = $setting['picture'] ?? '';
		$picture = is_int( $slot ) ? ( $record['media']['gallery'][ $slot ] ?? null ) : ( $record['media'][ $slot ] ?? null );
		foreach ( $named[ $setting['product'] ?? '' ]['choices'] ?? array() as $choice ) {
			if ( is_string( $picture['src'] ?? null ) && $choice['fin'] === ( $setting['finish'] ?? null ) ) {
				$shows[ $picture['src'] ][] = array(
					'text' => $named[ $setting['product'] ]['name'] . ' · ' . $choice['tone'],
					'code' => '',
					'own'  => $choice['query'],
				);
			}
		}
	}
	$card  = $record['media']['card']['src'] ?? '';
	$rooms = array();
	foreach ( $gallery as $at => $photo ) {
		$photo['rows'] = $shows[ $photo['src'] ] ?? array(
			array(
				'text' => '' !== $photo['caption'] ? $photo['caption'] : sprintf( $whole, $record['name'] ),
				'code' => '',
			),
		);
		$photo['caption'] = '';
		$rooms[ ( isset( $shows[ $photo['src'] ] ) ? 0 : 1000 ) + ( $card === $photo['src'] ? 0 : 1 + $at ) ] = $photo;
	}
	ksort( $rooms, SORT_NUMERIC );
	return array_values( $rooms );
}

/**
 * What the fold of dimensions says: each model's size where there are several, then the collection's and the one module's
 * own facts, each label once. The maker's note on the glaze closes it.
 *
 * @param array  $model   afoideli_tc_model().
 * @param array  $designs afoideli_picker_models().
 * @param string $lang    "el" or "en".
 * @param string $word    «Διαστάσεις».
 * @return array{rows: array<string, string>, notes: string[]}
 */
function afoideli_picker_model_facts( $model, $designs, $lang, $word ) {
	$rows = array();
	foreach ( $designs as $design ) {
		$rows[ count( $designs ) > 1 ? $design['name'] : $word ] = implode( ', ', array_unique( array_filter( array_column( $design['choices'], 'size' ), 'strlen' ) ) );
	}
	$facts = (array) ( $model['record']['keyFacts'] ?? array() );
	if ( 1 === count( $designs ) ) {
		$facts = array_merge( $facts, (array) ( afoideli_record( 'product', $designs[0]['id'] )['keyFacts'] ?? array() ) );
	}
	foreach ( $facts as $fact ) {
		$label = afoideli_family_text( $fact['label'] ?? '', $lang );
		// The designer stands under the name, the size and its depth above.
		if ( '' !== $label && ! isset( $rows[ $label ] ) && ! in_array( afoideli_family_text( $fact['label'] ?? '', 'en' ), array( 'Designer', 'Author', 'Size', 'Nominal size', 'Thickness' ), true ) ) {
			$rows[ $label ] = afoideli_family_text( $fact['value'] ?? '', $lang );
		}
	}
	return array(
		'rows'  => array_filter( $rows, 'strlen' ),
		'notes' => $model['notes'],
	);
}

// ------------------------------------------------------------------------------------------------- a floor's printed values (D-227)

/**
 * A floor's printed format, read: «DOGHE TOSCANE 190: πλάτος 190 mm. – μήκος 1.900 mm**» is the pattern Doghe Toscane 190,
 * 190 × 1900 mm, with the maker's mark «**». A name's own list of widths («260 – 90 – 190») is its widths' and is left to them; a
 * format of several widths or lengths names both lists. Text that is not such a format stays as it is printed.
 *
 * @param string $format A printed format.
 * @param string $lang   "el" or "en".
 * @return array The shape of afoideli_picker_size(), with the mark in the last place.
 */
function afoideli_picker_floor( $format, $lang ) {
	$none = array( 'w' => 0.0, 'h' => 0.0, 'shape' => '', 'kind' => '', 'mark' => '' );
	if ( ! preg_match( '/^([^:]{2,40}):\s*(?:πλάτος|width)\s+(.+?)\s[–-]\s+(?:μήκος|length)\s+(.+)$/u', $format, $match ) ) {
		return array( 'key' => afoideli_family_key( $format ), 'label' => $format, 'full' => $format ) + $none;
	}
	$name  = trim( (string) preg_replace( '/\s+[0-9]+(?:\s*[–-]\s*[0-9]+)+$/u', '', $match[1] ) );
	$sides = array_map(
		static function ( $text ) {
			preg_match_all( '/[0-9]+/', str_replace( '.', '', (string) preg_replace( '/\.(?=\s|\*|$)/u', '', $text ) ), $found );
			return $found[0];
		},
		array( $match[2], $match[3] )
	);
	$unit = "\u{00A0}mm";
	return array(
		'key'   => afoideli_family_key( $match[1] ),
		'label' => mb_convert_case( mb_strtolower( $name, 'UTF-8' ), MB_CASE_TITLE, 'UTF-8' ),
		'full'  => 1 === count( $sides[0] ) && 1 === count( $sides[1] )
			? $sides[0][0] . ' × ' . $sides[1][0] . $unit
			: ( 'en' === $lang ? 'Widths ' : 'Πλάτη ' ) . implode( ', ', $sides[0] ) . $unit . ' · ' . ( 'en' === $lang ? 'Lengths ' : 'Μήκη ' ) . implode( ', ', $sides[1] ) . $unit,
		'mark'  => preg_match( '/\*\*/', $match[3] ) ? '**' : '',
	) + $none;
}

/**
 * A floor's printed thickness, read: «mm. 15 (nobile 4 mm.)*» is 15 mm, of which 4 the top layer of the named wood.
 *
 * @param mixed $raw As the record holds it.
 * @return array{0: string, 1: string}|null The whole and the top layer, or null where it says neither.
 */
function afoideli_picker_floor_thickness( $raw ) {
	return is_string( $raw ) && preg_match( '/^mm\.?\s*([0-9.,]+)\s*\(nobile\s+([0-9.,]+)\s*mm/u', $raw, $match ) ? array( $match[1] . "\u{00A0}mm", $match[2] . "\u{00A0}mm" ) : null;
}

/**
 * What the fold of a floor's technical details says: its thickness with the maker's tolerance, then the record's own facts.
 *
 * @param array  $model  afoideli_tc_model().
 * @param string $lang   "el" or "en".
 * @return string[]
 */
function afoideli_picker_floor_facts( $model, $lang ) {
	$lines = array();
	foreach ( (array) ( $model['record']['thickness'] ?? array() ) as $raw ) {
		$read = afoideli_picker_floor_thickness( $raw );
		if ( null !== $read ) {
			$lines[] = 'en' === $lang ? "Total thickness {$read[0]}, with a top layer of {$read[1]}" : "Συνολικό πάχος {$read[0]}, με ευγενή στρώση {$read[1]}";
		}
	}
	foreach ( null !== $model['range'] ? $model['range']['legend'] : array() as $entry ) {
		if ( '*' === $entry['badge'] ) {
			$lines[] = $entry['meaning'];
		}
	}
	return array_merge( $lines, $model['notes'] );
}

/**
 * A floor's rooms (D-227): the photographs of its colours in the palette's order, each named by its colour and linked to it. A
 * photograph that is no colour's own comes after them.
 *
 * @param array $gallery afoideli_tc_gallery().
 * @param array $record  The collection's record.
 * @param array $colours afoideli_tc_range()['colours'].
 * @return array
 */
function afoideli_picker_floor_rooms( $gallery, $record, $colours ) {
	$own = array();
	foreach ( (array) ( $record['colours'] ?? array() ) as $colour ) {
		if ( is_string( $colour['setting']['src'] ?? null ) && isset( $colours[ $colour['id'] ] ) ) {
			$own[ $colour['setting']['src'] ] = array( (string) $colour['id'], $colour['setting'] );
		}
	}
	$rooms = array();
	$rest  = array();
	foreach ( $gallery as $photo ) {
		$photo['colour'] = $own[ $photo['src'] ][0] ?? '';
		$photo['rows']   = array();
		if ( '' === $photo['colour'] ) {
			$rest[] = $photo;
			continue;
		}
		$photo['caption']           = '';
		$photo['rows'][]            = array(
			'text' => $colours[ $photo['colour'] ]['name'],
			'code' => '',
			'col'  => $photo['colour'],
		);
		$rooms[ $photo['colour'] ] = $photo;
	}
	return array_merge( array_values( array_filter( array_map( static fn( $id ) => $rooms[ $id ] ?? null, array_keys( $colours ) ) ) ), $rest );
}

// ------------------------------------------------------------------------------------------------- printed values

/**
 * A printed size, read: what the shape is drawn from and what the visitor reads. «Esagono 22x20 cm», «60x120 -
 * 24"x48" Grip», «Halo M: 11x22 cm / 4.3"x8.6"», «modulo 120 Heritage». The inches repeat the centimetres and are not
 * shown; any other word stays, as the qualifier. A format that prints no two dimensions is a name.
 *
 * @param string $format A printed format.
 * @param string $lang   "el" or "en".
 * @param string $shape  The record's `shape`, or "".
 * @return array{key: string, label: string, full: string, w: float, h: float, shape: string, kind: string}
 */
function afoideli_picker_size( $format, $lang, $shape = '' ) {
	$text = trim( (string) preg_replace( '/\s+/u', ' ', str_replace( "\u{00A0}", ' ', (string) $format ) ) );
	$inch = '[0-9]+(?:[.,][0-9]+)?(?: [0-9]+\/[0-9]+)?\s?["”″]';
	$text = trim( (string) preg_replace( '~[\s\-–/(]*' . $inch . '(?:\s*[xX×·]\s*' . $inch . '){1,2}\s*\)?~u', ' ', $text ) );
	$one  = '([0-9]+(?:[.,][0-9]+)?)';
	if ( ! preg_match( '~' . $one . '\s*[xX×·]\s*' . $one . '(?:\s*[xX×·]\s*' . $one . ')?(?:\s*(?:cm|εκ\.?)(?![\p{L}]))?~u', $text, $match, PREG_OFFSET_CAPTURE ) ) {
		$name = $text;
		$kind = '';
		if ( preg_match( '/^(modulo\s+[0-9]+)\b\s*(.*)$/iu', $text, $parts ) ) {
			$name = 'Modulo ' . trim( substr( $parts[1], 6 ) );
			$kind = afoideli_picker_case( $parts[2] );
		}
		return array(
			'key'   => afoideli_family_key( $name ),
			'label' => $name,
			'full'  => $name,
			'w'     => 0.0,
			'h'     => 0.0,
			'shape' => $shape,
			'kind'  => $kind,
		);
	}
	$kind = trim( substr( $text, 0, $match[0][1] ) . ' ' . substr( $text, $match[0][1] + strlen( $match[0][0] ) ) );
	$kind = trim( (string) preg_replace( '/\s+/u', ' ', $kind ), " :-–/\t" );
	if ( '' === $shape ) {
		foreach ( array( 'hexagon' => 'esagon|hexag|hexa\b', 'triangle' => 'triang', 'diamond' => 'losang|rombo|rhomb|diamond' ) as $id => $word ) {
			if ( preg_match( '/' . $word . '/iu', $kind ) ) {
				$shape = $id;
				break;
			}
		}
	}
	// The maker's word for the shape alone is the shape's name in the page's language.
	if ( '' !== $shape && preg_match( '/^(?:esagono|hexagon|triangolo|triangle|losanga|rombo|diamond)$/iu', $kind ) ) {
		$kind = '';
	}
	$sides = array();
	foreach ( array( 1, 2, 3 ) as $at ) {
		if ( isset( $match[ $at ] ) && '' !== $match[ $at ][0] ) {
			$sides[] = str_replace( ',', '.', $match[ $at ][0] );
		}
	}
	$shown = 'el' === $lang ? str_replace( '.', ',', $sides ) : $sides;
	return array(
		'key'   => $shape . implode( 'x', array_map( static fn( $side ) => (string) (float) $side, $sides ) ),
		'label' => implode( ' × ', $shown ),
		'full'  => implode( '×', $shown ) . "\u{00A0}cm",
		'w'     => (float) $sides[0],
		'h'     => (float) $sides[1],
		'shape' => $shape,
		'kind'  => afoideli_picker_case( $kind ),
	);
}

/**
 * A maker's qualifier in capitals written as a word: «GRIP» is «Grip», as the same maker prints it elsewhere.
 *
 * @param string $text A qualifier.
 * @return string
 */
function afoideli_picker_case( $text ) {
	$text = trim( $text );
	return preg_match( '/^\p{Lu}{4,}$/u', $text ) ? mb_convert_case( $text, MB_CASE_TITLE, 'UTF-8' ) : $text;
}

/**
 * A size as one line, with the shape's name and the maker's qualifier: «Εξάγωνο 22×20 cm», «60×120 cm Grip».
 *
 * @param array $size   afoideli_picker_size().
 * @param array $labels The page's words.
 * @return string
 */
function afoideli_picker_size_line( $size, $labels ) {
	return implode( ' ', array_filter( array( '' !== $size['shape'] && '' === $size['kind'] ? $labels[ $size['shape'] ] : '', $size['full'], $size['kind'] ), 'strlen' ) );
}

/**
 * What a photograph shows, as its maker prints it, with the page's multiplication sign.
 *
 * @param array $row A row of `shown`.
 * @return string
 */
function afoideli_picker_shown( $row ) {
	$text = trim( (string) ( $row['product'] ?? '' ) . ( is_string( $row['size'] ?? null ) ? ' ' . $row['size'] : '' ) );
	return afoideli_family_nbsp( (string) preg_replace( '/(?<=\d)\s*x\s*(?=\d)/iu', '×', $text ) );
}

/**
 * The small copy of a picture (D-121): what a sample or a miniature needs. Every picture of the store has it.
 *
 * @param string $url A picture's address.
 * @param int    $to  A width of inc/pictures.json's `always`.
 * @return string
 */
function afoideli_picker_small( $url, $to = 320 ) {
	return '' !== afoideli_family_srcset( $url, 0 ) ? afoideli_picture_width_address( $url, $to ) : $url;
}

/**
 * What each picture of the page asks for. The large one covers its frame, so a landscape photograph is wider than it.
 *
 * @return array<string, string>
 */
function afoideli_picker_sizes() {
	return array(
		'stage' => '(max-width: 760px) 125vw, 68vw',
		'rail'  => '(max-width: 760px) 77vw, (max-width: 1050px) 45vw, 31vw',
		'full'  => '100vw',
	);
}

// ------------------------------------------------------------------------------------------------- the choices

/**
 * The collection's colours by every name a maker calls them, so that «Cotone-Mattone» is read as two of them.
 *
 * @param array|null $range afoideli_tc_range().
 * @return array{names: array<string, string>, rank: array<string, int>}
 */
function afoideli_picker_colour_names( $range ) {
	$names = array();
	$rank  = array();
	foreach ( null !== $range ? $range['colours'] : array() as $id => $colour ) {
		$rank[ $id ] = count( $rank );
		foreach ( array( $colour['name'], $colour['full'], (string) $colour['base'], (string) $id ) as $name ) {
			$key = mb_strtolower( trim( $name ), 'UTF-8' );
			if ( '' !== $key && ! isset( $names[ $key ] ) ) {
				$names[ $key ] = (string) $id;
			}
		}
	}
	return array(
		'names' => $names,
		'rank'  => $rank,
	);
}

/**
 * The colours a printed finish names, in the printed order, and the word that is left: «Amaranto Mix» is Amaranto in
 * the finish Mix. No colour of the collection in the name: none, and the name stands whole.
 *
 * @param string $name  A finish as the maker prints it.
 * @param array  $names afoideli_picker_colour_names()['names'].
 * @return array{colours: string[], finish: string}
 */
function afoideli_picker_read_colours( $name, $names ) {
	$words = preg_split( '/\s+/u', trim( $name ) );
	foreach ( array( array( trim( $name ), '' ), array( implode( ' ', array_slice( $words, 0, -1 ) ), (string) end( $words ) ) ) as $try ) {
		$whole = mb_strtolower( $try[0], 'UTF-8' );
		if ( '' === $whole ) {
			continue;
		}
		if ( isset( $names[ $whole ] ) ) {
			return array(
				'colours' => array( $names[ $whole ] ),
				'finish'  => $try[1],
			);
		}
		$parts = preg_split( '#\s*[-–/+]\s*#u', $whole );
		if ( count( $parts ) > 1 && count( $parts ) === count( array_filter( $parts, static fn( $part ) => isset( $names[ $part ] ) ) ) ) {
			return array(
				'colours' => array_map( static fn( $part ) => $names[ $part ], $parts ),
				'finish'  => $try[1],
			);
		}
	}
	return array(
		'colours' => array(),
		'finish'  => '',
	);
}

/**
 * A choice's colours as the page shows them: their names joined, and a sample of each.
 *
 * @param string[]   $ids   Colour ids of the collection.
 * @param array|null $range afoideli_tc_range().
 * @return array{tone: string, chips: string[]}
 */
function afoideli_picker_tones( $ids, $range ) {
	$names = array();
	$chips = array();
	foreach ( $ids as $id ) {
		$colour = $range['colours'][ $id ] ?? null;
		if ( null !== $colour ) {
			$names[] = $range['grouped'] ? (string) $colour['base'] : $colour['name'];
			$chips[] = afoideli_picker_small( $colour['swatch'] );
		}
	}
	return array(
		'tone'  => implode( ' / ', $names ),
		'chips' => array_values( array_filter( $chips, 'strlen' ) ),
	);
}

/**
 * The decors of a collection as choices. A record with `variants` gives its articles as they are; another gives each
 * finish with its own code and its own photograph. A finish without a photograph shows the decor's and says so.
 *
 * @param array      $cards  afoideli_tc_products(): the decors in the page's order.
 * @param array|null $range  afoideli_tc_range().
 * @param string     $lang   "el" or "en".
 * @param array      $labels The page's words.
 * @return array<int, array>
 */
function afoideli_picker_decors( $cards, $range, $lang, $labels ) {
	$known   = afoideli_picker_colour_names( $range );
	$designs = array();
	foreach ( $cards as $card ) {
		$record = afoideli_record( 'product', $card['id'] );
		if ( ! is_array( $record ) ) {
			continue;
		}
		$rows    = array();
		$surface = '';
		foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $fact ) {
			if ( 'Surface' === afoideli_family_text( $fact['label'] ?? '', 'en' ) ) {
				$surface = afoideli_family_text( $fact['value'] ?? '', $lang );
			}
		}
		foreach ( is_array( $record['formats'] ?? null ) ? $record['formats'] : array() as $row ) {
			foreach ( is_array( $row['codes'] ?? null ) ? $row['codes'] : array() as $finish => $code ) {
				if ( is_string( $code ) && '' !== $code ) {
					$rows[ $code ] = array( $row, (string) $finish );
				}
			}
		}
		$names = array();
		foreach ( is_array( $record['finishes'] ?? null ) ? $record['finishes'] : array() as $finish ) {
			if ( is_array( $finish ) && true !== ( $finish['separate'] ?? null ) && is_string( $finish['id'] ?? null ) ) {
				$names[ $finish['id'] ] = $finish;
			}
		}
		$own     = afoideli_family_picture( $record['media']['card'] ?? null, $lang );
		$choices = array();
		if ( is_array( $record['variants'] ?? null ) && array() !== $record['variants'] ) {
			foreach ( $record['variants'] as $variant ) {
				$tones     = afoideli_picker_tones( (array) ( $variant['colours'] ?? array() ), $range );
				$at        = $rows[ $variant['code'] ] ?? null;
				$choices[] = array(
					'code'    => (string) $variant['code'],
					'finish'  => (string) ( $variant['finish'] ?? '' ),
					'colours' => (array) ( $variant['colours'] ?? array() ),
					'picture' => afoideli_family_picture( $variant['image'] ?? null, $lang ),
					'limited' => afoideli_family_text( $variant['limited'] ?? '', $lang ),
					'pdf'     => (int) ( $variant['image']['pdfPage'] ?? 0 ),
					'other'   => false,
					'row'     => $at[0] ?? null,
					'fin'     => $at[1] ?? '',
				) + $tones;
			}
		} else {
			$codes = array();
			foreach ( $rows as $code => $at ) {
				$codes[ $at[1] ] = array( (string) $code, $at[0] );
			}
			// A decor without a size table may have its code beside the finish, as the product sheet reads it.
			foreach ( array() === ( $record['formats'] ?? array() ) ? $names : array() as $id => $finish ) {
				$note = afoideli_family_text( $finish['note'] ?? '', 'en' );
				if ( preg_match( '/^(?=.*\d)[A-Za-z0-9][A-Za-z0-9._-]{2,39}$/', $note ) ) {
					$codes[ $id ] = array( $note, null );
				}
			}
			foreach ( $names as $id => $finish ) {
				$name = afoideli_family_text( $finish['name'] ?? '', $lang );
				$read = isset( $known['rank'][ $id ] )
					? array(
						'colours' => array( $id ),
						'finish'  => '',
					)
					: afoideli_picker_read_colours( $name, $known['names'] );
				$tones = afoideli_picker_tones( $read['colours'], $range );
				if ( '' === $tones['tone'] ) {
					$swatch = afoideli_family_media( $finish['swatch'] ?? null );
					$tones  = array(
						'tone'  => $name,
						'chips' => '' !== $swatch ? array( afoideli_picker_small( $swatch ) ) : array(),
					);
				}
				$group     = afoideli_family_text( $finish['group'] ?? '', $lang );
				$photo     = is_int( $finish['image'] ?? null ) ? afoideli_family_picture( $record['gallery'][ $finish['image'] ] ?? null, $lang ) : null;
				$choices[] = array(
					'code'    => $codes[ $id ][0] ?? '',
					'finish'  => '' !== $read['finish'] ? $read['finish'] : $group,
					'colours' => $read['colours'],
					'picture' => null !== $photo ? $photo : $own,
					'limited' => '',
					'pdf'     => 0,
					'other'   => null === $photo && null !== $own && count( $names ) > 1,
					'row'     => $codes[ $id ][1] ?? null,
					'fin'     => $id,
				) + $tones;
			}
		}
		if ( array() === $choices ) {
			continue;
		}
		$printed = afoideli_family_text( ( $record['formats'][0] ?? array() )['format'] ?? '', $lang );
		foreach ( $choices as $index => $choice ) {
			$row  = $choice['row'];
			$size = is_array( $row ) ? afoideli_picker_size( afoideli_family_text( $row['format'] ?? '', $lang ), $lang, (string) ( $row['shape'] ?? '' ) ) : ( '' !== $printed ? afoideli_picker_size( $printed, $lang ) : null );
			if ( array() === $choice['chips'] && null !== $choice['picture'] ) {
				$choice['chips'] = array( afoideli_picker_small( $choice['picture']['url'] ) );
			}
			$choices[ $index ] = array_merge(
				$choice,
				array(
					'size'      => null !== $size ? afoideli_picker_size_line( $size, $labels ) : '',
					'thickness' => is_array( $row ) ? afoideli_family_mm( $row['thickness'] ?? null, $lang ) : '',
					'surface'   => $surface,
					'query'     => '' !== $choice['code'] ? 'cod=' . rawurlencode( $choice['code'] ) : 'dec=' . rawurlencode( $card['id'] ) . '&fin=' . rawurlencode( $choice['fin'] ),
				)
			);
			unset( $choices[ $index ]['row'] );
		}
		$choices = afoideli_picker_in_order( $choices, $known['rank'] );
		$laid    = array();
		foreach ( is_array( $record['installations'] ?? null ) ? $record['installations'] : array() as $example ) {
			$picture = afoideli_family_picture( $example['image'] ?? null, $lang );
			if ( null !== $picture ) {
				$laid[] = array(
					'finish'  => (string) ( $example['finish'] ?? '' ),
					'picture' => $picture,
					'pdf'     => (int) ( $example['image']['pdfPage'] ?? 0 ),
				);
			}
		}
		$designs[] = array(
			'id'      => $card['id'],
			'slug'    => (string) $record['slug'],
			'name'    => $card['name'],
			'type'    => 'decor',
			'whole'   => $card['contain'],
			// Its articles' own pictures are cut out; a packshot keeps its white ground, which the page multiplies away.
			'cut'     => is_array( $record['variants'] ?? null ) && array() !== $record['variants'],
			'word'    => afoideli_family_text( $record['type'] ?? '', 'en' ),
			'sample'  => in_array( 'samples', (array) ( $record['enquiry']['types'] ?? array() ), true ),
			'choices' => $choices,
			'laid'    => $laid,
		);
	}
	return $designs;
}

/**
 * The special pieces of a collection as choices: every article the maker prints, with the piece's drawing.
 *
 * @param array      $record The collection's record.
 * @param array|null $range  afoideli_tc_range().
 * @param string     $lang   "el" or "en".
 * @param array      $labels The page's words.
 * @return array<int, array>
 */
function afoideli_picker_pieces( $record, $range, $lang, $labels ) {
	$known  = afoideli_picker_colour_names( $range );
	$pieces = array();
	foreach ( is_array( $record['pieces'] ?? null ) ? $record['pieces'] : array() as $piece ) {
		$drawing = afoideli_family_picture( $piece['drawing'] ?? null, $lang );
		$choices = array();
		foreach ( is_array( $piece['articles'] ?? null ) ? $piece['articles'] : array() as $article ) {
			$colour  = (string) ( $article['colour'] ?? '' );
			$tones   = afoideli_picker_tones( array( $colour ), $range );
			$surface = (string) ( $article['surface'] ?? '' );
			// A surface the record names by its id is read by its name.
			foreach ( is_array( $record['surfaces'] ?? null ) ? $record['surfaces'] : array() as $one ) {
				if ( $surface === ( $one['id'] ?? null ) ) {
					$surface = (string) ( $one['name'] ?? $surface );
				}
			}
			$choices[] = array(
				'code'      => (string) $article['code'],
				'finish'    => null !== $range && $range['grouped'] ? (string) ( $range['colours'][ $colour ]['texture'] ?? '' ) : $surface,
				'colours'   => array( $colour ),
				'picture'   => $drawing,
				'limited'   => '',
				'pdf'       => 0,
				'other'     => false,
				'fin'       => '',
				'size'      => afoideli_picker_size_line( afoideli_picker_size( afoideli_family_text( $article['size'] ?? '', $lang ), $lang ), $labels ),
				'thickness' => afoideli_family_mm( $article['thickness'] ?? null, $lang ),
				'surface'   => $surface,
				'query'     => 'cod=' . rawurlencode( (string) $article['code'] ),
			) + $tones;
		}
		if ( array() !== $choices ) {
			$pieces[] = array(
				'id'      => (string) $piece['id'],
				'slug'    => '',
				'name'    => afoideli_family_text( $piece['name'] ?? '', $lang ),
				'type'    => 'piece',
				'whole'   => true,
				'cut'     => false,
				'word'    => '',
				'sample'  => false,
				'choices' => afoideli_picker_in_order( $choices, $known['rank'] ),
				'laid'    => array(),
			);
		}
	}
	return $pieces;
}

/**
 * Choices in the palette's order, by their first colour; choices of the same colours, and of none, as the record lists them.
 *
 * @param array         $choices Choices.
 * @param array<string, int> $rank Colour id → its place in the palette.
 * @return array
 */
function afoideli_picker_in_order( $choices, $rank ) {
	$last = count( $rank );
	usort( $choices, static fn( $a, $b ) => ( $rank[ $a['colours'][0] ?? '' ] ?? $last ) <=> ( $rank[ $b['colours'][0] ?? '' ] ?? $last ) );
	return $choices;
}

/**
 * The collection's own articles, one for each printed code of a colour in a surface, a size and a thickness; where the
 * maker prints no code for a row, one for each colour, asked about by its size (`siz`, `thk`).
 *
 * @param array|null $range  afoideli_tc_range().
 * @param array      $record The collection's record.
 * @param string     $lang   "el" or "en".
 * @return array<int, array>
 */
function afoideli_picker_articles( $range, $record, $lang ) {
	$articles = array();
	foreach ( null !== $range ? $range['tables'] : array() as $table ) {
		foreach ( $table['bodies'] as $body ) {
			foreach ( $body['rows'] as $row ) {
				$bare = array() === array_filter( $row['cells'], static fn( $code ) => null !== $code );
				$raw  = $record['formats'][ $body['id'] ][ $row['index'] ] ?? array();
				$size = $range['strip'] ? afoideli_picker_floor( $row['format'], $lang ) : afoideli_picker_size( $row['format'], $lang, (string) ( $raw['shape'] ?? '' ) );
				$deep = $range['strip'] ? afoideli_picker_floor_thickness( $row['raw'] ) : null;
				foreach ( $row['cells'] as $colour => $code ) {
					if ( null === $code && ! $bare ) {
						continue;
					}
					$articles[] = array(
						'code'      => (string) $code,
						'colour'    => (string) $colour,
						'surface'   => (string) $body['id'],
						'finish'    => $body['name'],
						'size'      => $size,
						'printed'   => $row['format'],
						'thickness' => null !== $deep ? $deep[0] : $row['thickness'],
						'note'      => implode( ' · ', array_filter( array( $row['label'], $row['note'] ), 'strlen' ) ),
						'query'     => null !== $code ? 'cod=' . rawurlencode( $code ) : http_build_query(
							array(
								'col' => (string) $colour,
								'sur' => (string) $body['id'],
								'siz' => $row['siz'],
								'thk' => $row['thk'],
							),
							'',
							'&',
							PHP_QUERY_RFC3986
						),
					);
				}
			}
		}
	}
	return $articles;
}

/**
 * The paperwork of the page: the two files with a place of their own, and what one request may ask for. A file is
 * offered only when its record says it is available and names it; anything else is a choice of the request. A record that
 * does not say a file's place yet is read by its label.
 *
 * @param array  $record The collection's record.
 * @param string $lang   "el" or "en".
 * @return array{files: array, asks: array}
 */
function afoideli_picker_papers( $record, $lang ) {
	if ( in_array( $record['category'] ?? null, AFOIDELI_TC_BY_MIX, true ) ) {
		return array(
			'files' => array(),
			'asks'  => afoideli_picker_mix_papers( $record, $lang ),
		);
	}
	// A floor's papers are the record's own, each asked for by its name (D-227); so are a screen's (D-228).
	if ( 'parquet' === ( $record['category'] ?? null ) || afoideli_tc_is_modelled( $record ) ) {
		$asks = array();
		foreach ( array_filter( (array) ( $record['downloads'] ?? array() ), 'is_array' ) as $file ) {
			$asks[ afoideli_family_file_key( $file ) ] = afoideli_family_text( $file['label'] ?? '', $lang );
		}
		return array(
			'files' => array(),
			'asks'  => $asks,
		);
	}
	$at    = 'en' === $lang ? 1 : 0;
	$slots = array();
	$rest  = array();
	foreach ( is_array( $record['downloads'] ?? null ) ? $record['downloads'] : array() as $file ) {
		if ( ! is_array( $file ) ) {
			continue;
		}
		$label = afoideli_family_text( $file['label'] ?? '', 'en' );
		$slot  = $file['slot'] ?? ( preg_match( '/\bcatalogue\b/i', $label ) ? 'catalogue' : ( preg_match( '/\btechnical (?:features|characteristics|data|properties|sheet)\b/i', $label ) ? 'technical' : '' ) );
		if ( isset( AFOIDELI_PICKER_PAPERS[ $slot ] ) && ! isset( $slots[ $slot ] ) ) {
			$slots[ $slot ] = $file;
		} elseif ( '' === $slot ) {
			$rest[] = $file;
		}
	}
	$files = array();
	$asks  = array();
	foreach ( AFOIDELI_PICKER_PAPERS as $key => $names ) {
		$file = $slots[ $key ] ?? null;
		$url  = null !== $file && 'available' === ( $file['status'] ?? '' ) ? afoideli_family_media( $file['file'] ?? null ) : '';
		if ( '' !== $url ) {
			$files[ $key ] = array(
				'label'   => $names[ $at ],
				'url'     => $url,
				'type'    => (string) ( $file['type'] ?? 'PDF' ),
				'version' => (string) ( $file['version'] ?? '' ),
			);
			continue;
		}
		if ( 'certificates' === $key ) {
			foreach ( $rest as $other ) {
				$asks[ afoideli_family_file_key( $other ) ] = afoideli_family_text( $other['label'] ?? '', $lang );
			}
		}
		$asks[ null !== $file ? afoideli_family_file_key( $file ) : $key ] = $names[ $at ];
	}
	return array(
		'files' => $files,
		'asks'  => $asks,
	);
}

/**
 * The paperwork of a natural material (D-226), two at most: the data sheet of the colour chosen, once for all the sheets of the
 * record, which has one for each colour; and the maker's specification, the first document that is neither a sheet nor a catalogue.
 *
 * @param array  $record The collection's record.
 * @param string $lang   "el" or "en".
 * @return array<string, string> The key in `?doc=` → its words.
 */
function afoideli_picker_mix_papers( $record, $lang ) {
	$codes = array_filter( array_map( static fn( $colour ) => afoideli_family_text( $colour['note'] ?? '', 'en' ), (array) ( $record['colours'] ?? array() ) ), 'strlen' );
	$sheet = array();
	$other = array();
	foreach ( array_filter( (array) ( $record['downloads'] ?? array() ), 'is_array' ) as $file ) {
		$label = afoideli_family_text( $file['label'] ?? '', 'en' );
		if ( array() !== array_intersect( explode( ' ', $label ), $codes ) ) {
			$sheet = array( 'technical' => 'en' === $lang ? 'Technical data sheet of the colour' : 'Τεχνικό φυλλάδιο του χρώματος' );
		} elseif ( array() === $other && ! preg_match( '/\bcatalogue\b/i', $label ) ) {
			$other = array( afoideli_family_file_key( $file ) => afoideli_family_text( $file['label'] ?? '', $lang ) );
		}
	}
	return $sheet + $other;
}

// ------------------------------------------------------------------------------------------------- the page

/**
 * The choice an address names besides `col`, `sur` and `cod`: a decor without a code, by its record and its finish.
 *
 * @return array{dec: string, fin: string, siz: string, mode: string} `mode=settings`: a floor's colour in its room (D-227).
 */
function afoideli_picker_query() {
	$query = array();
	foreach ( array( 'dec', 'fin', 'siz', 'mode' ) as $name ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- compared with the record's values only, never printed.
		$query[ $name ] = isset( $_GET[ $name ] ) && is_string( $_GET[ $name ] ) ? sanitize_text_field( wp_unslash( $_GET[ $name ] ) ) : '';
	}
	return $query;
}

/**
 * Everything views/tile-picker.php prints.
 *
 * @param array $model afoideli_tc_model() of a tile collection.
 * @param array $asked afoideli_tc_query() and afoideli_picker_query(), merged.
 * @return array The model, with the picker's parts.
 */
function afoideli_picker_model( $model, $asked ) {
	$lang   = $model['lang'];
	$record = $model['record'];
	$range  = $model['range'];
	$mixes  = in_array( $record['category'], AFOIDELI_TC_BY_MIX, true );
	$wood   = null !== $range && $range['strip'];
	$labels = array_merge( $model['labels'], afoideli_picker_labels( $lang, $mixes, $wood ) );
	// A collection chosen by model has no palette of its own: a finish is a model's (D-228).
	$modelled = afoideli_tc_is_modelled( $record ) && array() !== $model['products'];
	$range    = $modelled ? null : $range;
	// A natural material's colour is asked for by its code too: «92.02 GV25».
	foreach ( $mixes && null !== $range ? $range['colours'] : array() as $id => $one ) {
		$range['colours'][ $id ]['alt'] = trim( $one['note'] . ' ' . $one['name'] );
	}

	$articles = afoideli_picker_articles( $range, $record, $lang );
	$decors   = afoideli_picker_decors( $model['products'], $range, $lang, $labels );
	$pieces   = afoideli_picker_pieces( $record, $range, $lang, $labels );
	if ( $modelled ) {
		$decors   = afoideli_picker_models( $decors, $record, $lang );
		$modelled = array() !== $decors;
	}
	$named    = array_filter( $decors, static fn( $design ) => 1 === preg_match( '/decor|mosaic|strip/i', $design['word'] ) );
	if ( array() !== $decors && array() === $named ) {
		$labels['decor']      = $labels['element'];
		$labels['mode_decor'] = $labels['mode_part'];
	}
	if ( $modelled ) {
		$labels = array_merge( $labels, afoideli_picker_model_labels( $lang, count( $decors ) > 1 ) );
	}

	// Every code of the page, and where it stands.
	$codes = array();
	foreach ( $articles as $index => $article ) {
		if ( '' !== $article['code'] ) {
			$codes[ $article['code'] ] = array( 'tile', $index, 0 );
		}
	}
	foreach ( array( 'decor' => $decors, 'piece' => $pieces ) as $group => $designs ) {
		foreach ( $designs as $at => $design ) {
			foreach ( $design['choices'] as $index => $choice ) {
				if ( '' !== $choice['code'] && ! isset( $codes[ $choice['code'] ] ) ) {
					$codes[ $choice['code'] ] = array( $group, $index, $at );
				}
			}
		}
	}

	// The selection. A code wins over every other word of the address; a half-right address is said to be wrong.
	$first = null !== $range && null !== $range['selection'] ? $codes[ $range['selection']['code'] ] ?? null : null;
	$pick  = null;
	$bad   = false;
	if ( '' !== $asked['cod'] ) {
		$pick = $codes[ $asked['cod'] ] ?? null;
		$bad  = null === $pick;
	} elseif ( '' !== $asked['dec'] ) {
		foreach ( $decors as $at => $design ) {
			foreach ( $design['id'] === $asked['dec'] ? $design['choices'] : array() as $index => $choice ) {
				if ( null === $pick || $choice['fin'] === $asked['fin'] ) {
					$pick = array( 'decor', $index, $at );
				}
			}
		}
		$bad = null === $pick;
	} elseif ( $modelled && '' !== $asked['fin'] . $asked['col'] ) {
		// A finish by itself, as an older address or the product's page names it: the first model that comes in it.
		foreach ( $decors as $at => $design ) {
			foreach ( null === $pick ? $design['choices'] : array() as $index => $choice ) {
				if ( null === $pick && $choice['fin'] === ( '' !== $asked['fin'] ? $asked['fin'] : $asked['col'] ) ) {
					$pick = array( 'decor', $index, $at );
				}
			}
		}
		$bad = null === $pick;
	} elseif ( '' !== $asked['col'] || '' !== $asked['sur'] || '' !== $asked['siz'] ) {
		foreach ( $articles as $index => $article ) {
			if ( ( '' === $asked['col'] || $article['colour'] === $asked['col'] ) && ( '' === $asked['sur'] || $article['surface'] === $asked['sur'] ) && ( '' === $asked['siz'] || afoideli_family_key( $article['printed'] ) === $asked['siz'] ) ) {
				// The colour's article nearest the page's own: its first one, but the page's own where it is of that colour.
				$pick = null !== $first && 'tile' === $first[0] && $articles[ $first[1] ]['colour'] === $article['colour'] && '' === $asked['sur'] . $asked['siz'] ? $first : array( 'tile', $index, 0 );
				break;
			}
		}
		$bad = null === $pick && ( null === $range || ! isset( $range['colours'][ $asked['col'] ] ) || '' !== $asked['sur'] );
	}
	$from  = null !== $pick;
	$group = null !== $pick ? $pick[0] : ( null !== $range || ( array() === $decors && array() === $pieces ) ? 'tile' : ( array() !== $decors ? 'decor' : 'piece' ) );
	if ( null === $pick ) {
		$pick = 'tile' === $group ? ( $first ?? null ) : array( $group, 0, 0 );
		if ( 'tile' === $group && null === $pick && null !== $range ) {
			foreach ( $articles as $index => $article ) {
				if ( $article['colour'] === (string) $range['chosen']['id'] ) {
					$pick = array( 'tile', $index, 0 );
					break;
				}
			}
		}
	}

	$groups = array_filter(
		array(
			'tile'  => null !== $range,
			'decor' => array() !== $decors,
			'piece' => array() !== $pieces,
		)
	);
	$article = null !== $pick && 'tile' === $pick[0] ? $articles[ $pick[1] ] : null;
	$design  = null !== $pick && 'tile' !== $pick[0] ? ( 'decor' === $pick[0] ? $decors : $pieces )[ $pick[2] ] : null;
	$choice  = null !== $design ? $design['choices'][ $pick[1] ] : null;
	// Behind a decor the palette keeps the page's own tile.
	$base   = $article ?? ( null !== $first && 'tile' === $first[0] ? $articles[ $first[1] ] : null );
	$colour = null === $range ? null : $range['colours'][ null !== $base ? $base['colour'] : (string) $range['chosen']['id'] ];

	$rooms = $modelled ? afoideli_picker_model_rooms( $model['gallery'], $record, $decors, $labels['whole'] ) : ( $wood ? afoideli_picker_floor_rooms( $model['gallery'], $record, $range['colours'] ) : afoideli_picker_rooms( $model['gallery'], $codes ) );
	// The room of the colour chosen, a floor's only one: another colour's is never shown for it.
	$room = $wood ? array_search( $colour['id'], array_column( $rooms, 'colour' ), true ) : ( array() !== $rooms ? 0 : false );
	// Its photograph's caption names the colour shown.
	foreach ( $mixes ? $rooms : array() as $index => $photo ) {
		if ( array() === $photo['rows'] && '' !== $photo['caption'] ) {
			$rooms[ $index ]['rows']    = array(
				array(
					'text' => $photo['caption'],
					'code' => '',
				),
			);
			$rooms[ $index ]['caption'] = '';
		}
	}
	$tile  = array(
		'url'    => '',
		'width'  => 0,
		'height' => 0,
		'alt'    => '',
	);
	if ( null !== $choice && null !== $choice['picture'] ) {
		$tile = $choice['picture'];
	} elseif ( null === $choice && null !== $colour ) {
		$tile = array_merge(
			$tile,
			array(
				'url' => $colour['swatch'],
				'alt' => $colour['alt'],
			),
			null !== $base ? ( $range['pictures'][ $base['colour'] ][ $base['surface'] ] ?? array() ) : array()
		);
	}
	// An address that names a choice opens on its own picture; any other on the first room.
	$mode = array() !== $rooms && ! ( ( $from || '' !== $asked['col'] && ! $bad ) || null !== $design ) ? 'room' : ( '' !== $tile['url'] || array() === $rooms ? 'item' : 'room' );

	if ( $wood ) {
		$named = ( $from || '' !== $asked['col'] ) && ! $bad;
		$mode  = false !== $room && ( ! $named || 'settings' === $asked['mode'] ) ? 'room' : 'item';
	}

	// Several models open on the module, to be told apart; one module on its room. An address that names a choice opens on it.
	if ( $modelled ) {
		$mode = array() !== $rooms && ( 'settings' === $asked['mode'] || '' === $tile['url'] || ( ! $from && 1 === count( $decors ) ) ) ? 'room' : 'item';
		foreach ( $rooms as $index => $photo ) {
			if ( null !== $choice && in_array( $choice['query'], array_column( $photo['rows'], 'own' ), true ) ) {
				$room = $index;
				break;
			}
		}
	}

	// The designer has a line of its own under the name.
	$design_line = '';
	$facts       = array();
	foreach ( $model['facts'] as $fact ) {
		// A floor's thickness is told with its technical details.
		if ( $wood && $fact['label'] === $labels['thickness'] ) {
			continue;
		}
		if ( '' === $design_line && in_array( $fact['label'], array( 'Σχεδιαστής', 'Designer', 'Δημιουργός', 'Author' ), true ) ) {
			$design_line = $fact['value'];
		} else {
			$facts[] = $fact;
		}
	}

	$intro = afoideli_family_text( $record['intro'] ?? '', $lang );
	$query = null === $pick || ! $from ? '' : ( null !== $choice ? $choice['query'] : ( '' !== $article['code'] ? afoideli_tc_selection_query( $article['colour'], $article['surface'], $article['code'] ) : $article['query'] ) );
	if ( '' === $query && ! $from && null !== $range && '' !== $asked['col'] && isset( $range['colours'][ $asked['col'] ] ) && ! $bad ) {
		$query = 'col=' . rawurlencode( $asked['col'] );
	}

	return array_merge(
		$model,
		array(
			'labels'          => $labels,
			'range'           => $range,
			'mixes'           => $mixes,
			'wood'            => $wood,
			'modelled'        => $modelled,
			'tests'           => $modelled ? afoideli_picker_model_tests( $record, $lang ) : array(),
			'about'           => $modelled ? afoideli_picker_model_facts( $model, $decors, $lang, $labels['dimension'] ) : null,
			'told'            => $wood ? afoideli_picker_floor_facts( $model, $lang ) : array(),
			'at'              => false !== $room ? $room : 0,
			'articles'        => $articles,
			'decors'          => $decors,
			'pieces'          => $pieces,
			'groups'          => array_keys( $groups ),
			'group'           => $group,
			'article'         => $article,
			'base'            => $base,
			'colour'          => $colour,
			'design'          => $design,
			'choice'          => $choice,
			'bad'             => $bad,
			'mode'            => $mode,
			'rooms'           => $rooms,
			'item'            => $tile,
			'papers'          => afoideli_picker_papers( $record, $lang ),
			'designer'        => $design_line,
			'facts'           => $modelled ? array() : $facts,
			'intro'           => '' !== $intro ? $intro : $model['summary'],
			'selection_query' => $query,
			'opening'         => 'room' === $mode ? ( $rooms[ (int) $room ] ?? null ) : $tile,
			'islands'         => array( 'LiveEnquiryForm' => array( $model['band']['props'] ) ),
		)
	);
}

/**
 * The maker's photographs with what each shows, each row with its choice on this page where it is one.
 *
 * @param array $gallery afoideli_tc_gallery().
 * @param array $codes   Every code of the page.
 * @return array
 */
function afoideli_picker_rooms( $gallery, $codes ) {
	foreach ( $gallery as $index => $photo ) {
		$rows = array();
		foreach ( $photo['shown'] as $row ) {
			$text = afoideli_picker_shown( $row );
			if ( '' !== $text ) {
				$code   = is_string( $row['code'] ?? null ) ? $row['code'] : '';
				$rows[] = array(
					'text' => $text,
					'code' => isset( $codes[ $code ] ) ? $code : '',
				);
			}
		}
		$gallery[ $index ]['rows'] = $rows;
	}
	return $gallery;
}

/**
 * What a request names on a tile collection's page beyond inc/tile-collection.php's answers: any article by its code
 * alone (`?cod=`: a tile, a decor, a special piece), a decor's finish without a code (`?dec=&fin=`), a colour (`?col=`),
 * and paperwork every collection may be asked for (`?doc=`). The words are the email's, in Greek.
 *
 * @param array      $record The collection's record.
 * @param array      $asked  The query, key → value.
 * @param array|null $range  afoideli_tc_range() in Greek.
 * @param bool       $english Whether the address was the English one.
 * @return array{query: array, parts: string[]}|null Null when it names nothing.
 */
function afoideli_picker_resolve( $record, $asked, $range, $english ) {
	$keys = array_keys( $asked );
	if ( array( 'doc' ) === $keys ) {
		$mixes = in_array( $record['category'] ?? null, AFOIDELI_TC_BY_MIX, true );
		$paper = $mixes ? ( afoideli_picker_mix_papers( $record, 'el' )[ $asked['doc'] ] ?? null ) : ( AFOIDELI_PICKER_PAPERS[ $asked['doc'] ][0] ?? null );
		return null === $paper ? null : array(
			'query' => array( 'doc' => $asked['doc'] ),
			'parts' => array( $paper ),
		);
	}
	if ( array( 'col' ) === $keys ) {
		$colour = $range['colours'][ $asked['col'] ] ?? null;
		return null === $colour || 'unavailable' === $colour['status'] ? null : array(
			'query' => array( 'col' => $asked['col'] ),
			'parts' => array( $colour['full'] ),
		);
	}
	$code = array( 'cod' ) === $keys ? $asked['cod'] : '';
	if ( '' === $code && array( 'dec', 'fin' ) !== $keys ) {
		return null;
	}
	$labels = array_merge( afoideli_tc_labels( 'el' ), afoideli_picker_labels( 'el' ) );
	$at     = null !== $range && '' !== $code ? afoideli_tc_locate( $range['tables'], $code ) : null;
	if ( null !== $at ) {
		return array(
			'query' => array(
				'col' => $at['colour'],
				'sur' => $at['surface'],
				'cod' => $asked['cod'],
			),
			'parts' => array(
				afoideli_tc_selection_line(
					$range,
					array(
						'colour'  => $at['colour'],
						'surface' => $at['surface'],
						'row'     => $at['row'],
						'code'    => $asked['cod'],
					)
				),
			),
		);
	}
	// The pieces are in the record at hand; the decors' records are read only when it is not one of them.
	$find = static function ( $designs ) use ( $asked, $code ) {
		foreach ( $designs as $design ) {
			foreach ( $design['choices'] as $choice ) {
				if ( '' !== $code ? $code === $choice['code'] : ( '' === $choice['code'] && $design['id'] === $asked['dec'] && $choice['fin'] === $asked['fin'] ) ) {
					return array(
						'query' => $asked,
						'parts' => array( $design['name'], $choice['tone'], 'piece' === $design['type'] && $choice['finish'] === $choice['surface'] ? '' : $choice['finish'], $choice['surface'], $choice['size'], $choice['thickness'], $choice['code'] ),
					);
				}
			}
		}
		return null;
	};
	$found = $find( afoideli_picker_pieces( $record, $range, 'el', $labels ) );
	if ( null !== $found ) {
		return $found;
	}
	$modelled = afoideli_tc_is_modelled( $record );
	$decors   = afoideli_picker_decors( afoideli_tc_products( $record, $english ? 'en' : 'el', '' ), $modelled ? null : $range, 'el', $labels );
	return $find( $modelled ? afoideli_picker_models( $decors, $record, 'el' ) : $decors );
}

// ------------------------------------------------------------------------------------------------- the decors' own addresses

/**
 * A decor's own address leads to its choice on the collection's page (D-221): the finish it asks for, else its first.
 * Saved lists and boards that hold such an address go on working. 302 while the site is in review, 301 at production.
 *
 * @param array|null $family  The page found for the request.
 * @param array      $request afoideli_current_request().
 * @return array|null The hit, with `redirect` (a site path with its query) and `status`.
 */
function afoideli_picker_lead( $family, $request ) {
	$record = is_array( $family ) && 'afoideli_ps_page' === ( $family['page'] ?? null ) ? $family['record'] : null;
	if ( null === $record || ! afoideli_ps_is_tile( $record ) || ! is_string( $record['collection'] ?? null ) ) {
		return $family;
	}
	$collection = afoideli_record( 'collection', $record['collection'] );
	$hit        = is_array( $collection ) ? afoideli_tc_find( (string) $collection['slug'] ) : null;
	if ( null === $hit || 'tiles' !== ( $collection['category'] ?? null ) || ! in_array( $request['lang'], $hit['langs'], true ) ) {
		return $family;
	}
	$query    = '';
	$wanted   = afoideli_ps_query();
	$finishes = afoideli_ps_finishes( $record, $collection, $request['lang'] );
	foreach ( $finishes as $index => $finish ) {
		$own = in_array( (string) $finish['code'], $wanted, true ) || in_array( 'fin:' . $finish['id'], $wanted, true );
		if ( 0 === $index || $own ) {
			$query = null !== $finish['code'] ? 'cod=' . rawurlencode( $finish['code'] ) : 'dec=' . rawurlencode( (string) $record['id'] ) . '&fin=' . rawurlencode( (string) $finish['id'] );
		}
		if ( $own ) {
			break;
		}
	}
	return array_merge(
		$family,
		array(
			'redirect' => ( 'en' === $request['lang'] ? '/en' : '' ) . '/collections/' . $collection['slug'] . ( '' !== $query ? '?' . $query : '' ),
			'status'   => 'production' === afoideli_stage() ? 301 : 302,
		)
	);
}
add_filter( 'afoideli_family_route', 'afoideli_picker_lead', 90, 2 );
