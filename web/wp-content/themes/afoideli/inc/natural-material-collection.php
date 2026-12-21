<?php
/**
 * The natural material collection page family (docs/design/pages/NATURAL_MATERIAL_COLLECTION.md, D-187): every
 * collection whose record has `category: natural-materials`, drawn from its record at /collections/<slug>/ and
 * /en/collections/<slug>/. A range of named colours, each a code and a name: its sample, its large view, a comparison of
 * two, the maker's measured values per colour, the whole slabs and the sheets.
 *
 * It is built on the shared base (inc/family.php, D-115), which joins it to the router's filter afoideli_family_route
 * (before the pack) and gives it its sheet and script; afoideli_nm_page() builds a page record of the pack's shape,
 * printed by views/pack-page.php. `main` is views/natural-material-collection.php; the request band is
 * views/enquiry-band.php. The head tags are the tile collection's (afoideli_tc_head(), D-031's road): the collection's
 * CollectionPage and trail, nothing sold.
 *
 * Nothing here writes to the database. A template names no record: what differs between two pages comes from the
 * records.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it, and its lock's id. */
const AFOIDELI_NM_FAMILY = 'natural-material-collection';

/** The category whose collections this family draws. */
const AFOIDELI_NM_CATEGORY = 'natural-materials';

/**
 * What each picture of the page asks for (D-121): the `sizes` of each slot, what the sheet draws it at for each width of
 * the screen (the proposal's grid: the opener's photograph 100vw on a phone, 58% of the frame from 761 px and 59% from
 * 1051 px; a sample a third of the samples' column; the large view and the slab half the frame or less).
 *
 * @return array<string, string>
 */
function afoideli_nm_sizes() {
	return array(
		'gallery' => '(max-width: 760px) 100vw, (max-width: 1050px) 55vw, 840px',
		'chip'    => '(max-width: 760px) 30vw, (max-width: 1560px) 13vw, 200px',
		'view'    => '(max-width: 760px) 100vw, (max-width: 1560px) 50vw, 780px',
		'slab'    => '(max-width: 760px) 100vw, (max-width: 1560px) 50vw, 780px',
	);
}

/**
 * The family's interface words, from the specification's "Labels" table. Content never comes from here: `%s` is the
 * maker's name.
 *
 * @param string $lang "el" or "en".
 * @return array<string, mixed>
 */
function afoideli_nm_labels( $lang ) {
	$el = array(
		'gallery'    => 'Φωτογραφίες της συλλογής',
		'enlarge'    => 'Μεγέθυνση εικόνας',
		'prev'       => 'Προηγούμενη φωτογραφία',
		'next'       => 'Επόμενη φωτογραφία',
		'close'      => 'Κλείσιμο',
		'pending'    => 'Εικόνα σε αναμονή',
		'colours'    => 'Χρώματα',
		'explore'    => 'Δείτε τα χρώματα',
		'compare'    => 'Σύγκριση δύο χρωμάτων',
		'single'     => 'Ένα χρώμα',
		'hint'       => 'Επιλέξτε χρώμα για τη δεξιά πλευρά. Επιλέξτε ξανά την αριστερή για να αλλάξουν θέση.',
		'sample'     => 'Ζητήστε δείγμα',
		'board'      => 'Στο moodboard',
		'specs'      => 'Πλάκες και τεχνικά στοιχεία',
		'specs_only' => 'Τεχνικά στοιχεία',
		'results'    => 'Μετρήσεις της %s ανά χρώμα',
		'property'   => 'Ιδιότητα',
		'sheet'      => 'Ζητήστε το τεχνικό φυλλάδιο (PDF)',
		'request'    => 'Αίτημα',
		'request_pdf' => 'Ζητήστε το PDF',
		'documents'  => 'Έντυπα της %s',
		'source'     => 'Πηγή',
		'business'   => 'Αφοί Δελή',
	);
	$en = array(
		'gallery'    => 'Collection photographs',
		'enlarge'    => 'Enlarge photograph',
		'prev'       => 'Previous photograph',
		'next'       => 'Next photograph',
		'close'      => 'Close',
		'pending'    => 'Image pending',
		'colours'    => 'Colours',
		'explore'    => 'Explore the colours',
		'compare'    => 'Compare two colours',
		'single'     => 'Show one colour',
		'hint'       => 'Choose a colour for the right side. Select the left colour again to swap sides.',
		'sample'     => 'Request a sample',
		'board'      => 'Add to board',
		'specs'      => 'Slabs and technical data',
		'specs_only' => 'Technical data',
		'results'    => '%s test results by colour',
		'property'   => 'Property',
		'sheet'      => 'Request data sheet (PDF)',
		'request'    => 'Request',
		'request_pdf' => 'Request the PDF',
		'documents'  => '%s documents',
		'source'     => 'Source',
		'business'   => 'Afoi Deli',
	);
	return 'en' === $lang ? $en : $el;
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * The natural material collection a request asks for, or null.
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ record, langs ]: the record and the languages it has a published post in.
 */
function afoideli_nm_route( $request ) {
	return afoideli_family_record_route( $request, 'collection', 'afoideli_nm_is_family' );
}

afoideli_family_register(
	AFOIDELI_NM_FAMILY,
	array(
		'route' => 'afoideli_nm_route',
		'page'  => 'afoideli_nm_page',
	)
);

/**
 * Whether a collection record is drawn by this family (D-187): its `category` is `natural-materials`.
 *
 * @param mixed $record A collection record.
 * @return bool
 */
function afoideli_nm_is_family( $record ) {
	return is_array( $record ) && AFOIDELI_NM_CATEGORY === ( $record['category'] ?? null );
}

// ------------------------------------------------------------------------------------------------- the page

/**
 * The page record of a natural material collection, of the shape of a page of the pack. Null when the language's frame
 * cannot be read: the router then goes on as before.
 *
 * @param array $hit     afoideli_nm_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_nm_page( $hit, $request ) {
	return afoideli_family_page(
		AFOIDELI_NM_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit ) {
			$model = afoideli_nm_model( $hit['record'], $lang, $hit['langs'] );
			return array(
				'main'    => afoideli_family_view( 'natural-material-collection', array( 'afoideli_nm' => $model ) ),
				'head'    => afoideli_tc_head( $model, $frame ),
				'islands' => (object) $model['islands'],
				'query'   => '',
			);
		}
	);
}

/**
 * Everything the template prints, worked out from the record: no HTML here, only values.
 *
 * @param array  $record The collection's record.
 * @param string $lang   "el" or "en".
 * @param array  $langs  The languages the record is published in.
 * @return array
 */
function afoideli_nm_model( $record, $lang, $langs ) {
	$labels   = afoideli_nm_labels( $lang );
	$prefix   = 'en' === $lang ? '/en' : '';
	$brand    = afoideli_nm_brand( $record, $prefix );
	$category = afoideli_family_category_name( (string) $record['category'], $lang );
	$types    = array_values( array_intersect( (array) ( $record['enquiry']['types'] ?? array() ), array( 'samples', 'info', 'project', 'showroom' ) ) );

	$model = array(
		'lang'     => $lang,
		'langs'    => $langs,
		'labels'   => $labels,
		'record'   => $record,
		'id'       => (string) $record['id'],
		'name'     => (string) $record['name'],
		'path'     => $prefix . '/collections/' . $record['slug'],
		'brand'    => $brand,
		'category' => null !== $category ? array(
			'name' => $category,
			'path' => $prefix . '/categories/' . $record['category'],
		) : null,
		'summary'  => afoideli_family_text( $record['summary'] ?? '', $lang ),
		'crumbs'   => afoideli_tc_crumbs( $record, $lang, $prefix ),
		'request'  => array() !== $types ? $types[0] : 'info',
		'lead'     => afoideli_nm_lead( $record, $lang ),
	);

	$model['colours'] = afoideli_nm_colours( $record, $lang );
	$model['gallery'] = afoideli_nm_gallery( $record, $lang );
	$model['first']   = afoideli_nm_first( $record, $model['colours'] );
	$model['group']   = afoideli_nm_group( $record, $labels, $lang );
	$model['table']   = afoideli_nm_table( $record, $model['colours'], $lang );
	$sheets           = afoideli_nm_sheets( $record, $model['colours'] );
	foreach ( $model['colours'] as $index => $colour ) {
		$model['colours'][ $index ]['sheet'] = $sheets['by'][ $colour['id'] ] ?? null;
		if ( null !== $model['colours'][ $index ]['sheet'] ) {
			$model['colours'][ $index ]['sheet'] = afoideli_nm_file( $model['colours'][ $index ]['sheet'], $lang );
		}
	}
	$model['files'] = array_map(
		static function ( $file ) use ( $lang ) {
			return afoideli_nm_file( $file, $lang );
		},
		$sheets['rest']
	);
	$model['slabs'] = 0;
	foreach ( $model['colours'] as $colour ) {
		$model['slabs'] += null !== $colour['slab'] ? 1 : 0;
	}
	$model['specs'] = null !== $model['table'] || $model['slabs'] > 0 || array() !== array_filter( array_column( $model['colours'], 'sheet' ) );

	$model['band']    = afoideli_family_band( $model );
	$model['islands'] = array( 'LiveEnquiryForm' => array( $model['band']['props'] ) );
	return $model;
}

/**
 * The collection's maker as the page names and links it, from the brand term the import attached to the collection's
 * Greek post (its name, and the brand record's slug, which the Greek term carries): the page then reads no record but its
 * own, within the collection's budget of record reads, the request band's showrooms being the base's. Where the term
 * cannot be read, the base's reader (afoideli_family_brand(), which reads the brand's record).
 *
 * @param array  $record The collection's record.
 * @param string $prefix "" or "/en".
 * @return array{name: string, path: string}
 */
function afoideli_nm_brand( $record, $prefix ) {
	$id    = (string) $record['brand'];
	$posts = afoideli_family_posts( 'afd_collection', '_afd_uid', (string) $record['id'], 'el' );
	if ( array() !== $posts ) {
		$terms = wp_get_object_terms( (int) $posts[0], 'afd_brand' );
		foreach ( is_array( $terms ) ? $terms : array() as $term ) {
			if ( $term instanceof WP_Term && get_term_meta( $term->term_id, '_afd_uid', true ) === $id && '' !== $term->name && '' !== $term->slug ) {
				return array(
					'name' => $term->name,
					'path' => $prefix . '/brands/' . $term->slug,
				);
			}
		}
	}
	return afoideli_family_brand( $id, $prefix );
}

/**
 * The opener's facts line: the record's facts, then the uses in the tile collection's words («9 χρώματα», «Δάπεδα»).
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @return string[]
 */
function afoideli_nm_lead( $record, $lang ) {
	$lines = array();
	foreach ( is_array( $record['facts'] ?? null ) ? $record['facts'] : array() as $fact ) {
		$line = trim( afoideli_family_text( $fact, $lang ) );
		if ( '' !== $line ) {
			$lines[] = $line;
		}
	}
	$apps = afoideli_tc_labels( $lang )['apps'];
	foreach ( is_array( $record['applications'] ?? null ) ? $record['applications'] : array() as $use ) {
		if ( is_string( $use ) && isset( $apps[ $use ] ) ) {
			$lines[] = $apps[ $use ];
		}
	}
	return array_values( array_unique( $lines ) );
}

/**
 * A picture of the record as the page prints it, with its position and caption; null when it has no file.
 *
 * @param mixed  $picture An ImageRef.
 * @param string $lang    "el" or "en".
 * @return array|null url, width, height, alt, position, caption.
 */
function afoideli_nm_picture( $picture, $lang ) {
	$base = afoideli_family_picture( $picture, $lang );
	if ( null === $base ) {
		return null;
	}
	$base['position'] = is_string( $picture['position'] ?? null ) && preg_match( '/^[0-9.]+% [0-9.]+%$/', $picture['position'] ) ? $picture['position'] : '';
	$base['caption']  = afoideli_family_text( $picture['caption'] ?? '', $lang );
	return $base;
}

/**
 * The record's documented colours, in its order, each with what the page prints of it.
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @return array<int, array> Each: id, name, code, key («83.10 KOREN», as the table and the files print it), title (the
 *                           same in the page's language), swatch, desc, alt, slab, still.
 */
function afoideli_nm_colours( $record, $lang ) {
	$colours = array();
	foreach ( is_array( $record['colours'] ?? null ) ? $record['colours'] : array() as $colour ) {
		if ( ! is_array( $colour ) || 'documented' !== ( $colour['status'] ?? '' ) || ! is_string( $colour['id'] ?? null ) || '' === $colour['id'] ) {
			continue;
		}
		$name = afoideli_family_plain( afoideli_family_text( $colour['name'] ?? '', $lang ) );
		$code = afoideli_family_plain( afoideli_family_text( $colour['note'] ?? '', $lang ) );
		$desc = afoideli_family_plain( afoideli_family_text( $colour['desc'] ?? '', $lang ) );
		$colours[] = array(
			'id'     => $colour['id'],
			'name'   => $name,
			'code'   => $code,
			'key'    => afoideli_family_plain( afoideli_family_text( $colour['note'] ?? '', 'en' ) . ' ' . afoideli_family_text( $colour['name'] ?? '', 'en' ) ),
			'title'  => trim( $code . ' ' . $name ),
			'swatch' => is_string( $colour['swatch'] ?? null ) && '' !== $colour['swatch'] ? afoideli_family_media( $colour['swatch'] ) : '',
			'desc'   => $desc,
			'alt'    => implode( ' · ', array_filter( array( trim( $code . ' ' . $name ), $desc ), 'strlen' ) ),
			'slab'   => afoideli_nm_picture( $colour['slab'] ?? null, $lang ),
			'still'  => afoideli_nm_picture( $colour['still'] ?? null, $lang ),
		);
	}
	return $colours;
}

/**
 * The opener's photographs: the hero, the card, then each colour's still life in the record's order, each file once.
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @return array<int, array>
 */
function afoideli_nm_gallery( $record, $lang ) {
	$media    = is_array( $record['media'] ?? null ) ? $record['media'] : array();
	$pictures = array( $media['hero'] ?? null, $media['card'] ?? null );
	foreach ( is_array( $record['colours'] ?? null ) ? $record['colours'] : array() as $colour ) {
		if ( is_array( $colour ) && 'documented' === ( $colour['status'] ?? '' ) ) {
			$pictures[] = $colour['still'] ?? null;
		}
	}
	$seen    = array();
	$gallery = array();
	foreach ( $pictures as $picture ) {
		$one = afoideli_nm_picture( $picture, $lang );
		if ( null === $one || isset( $seen[ $picture['src'] ] ) ) {
			continue;
		}
		$seen[ $picture['src'] ] = true;
		$gallery[]               = $one;
	}
	return $gallery;
}

/**
 * The colour the page opens on (the specification's "Decided by the build", 2): the one the card's caption names by its
 * code and name, else the first.
 *
 * @param array $record  The record.
 * @param array $colours afoideli_nm_colours().
 * @return string The colour's id; "" without colours.
 */
function afoideli_nm_first( $record, $colours ) {
	$caption = afoideli_family_plain( afoideli_family_text( $record['media']['card']['caption'] ?? '', 'en' ) );
	foreach ( $colours as $colour ) {
		if ( '' !== $caption && $colour['key'] === $caption ) {
			return $colour['id'];
		}
	}
	return array() !== $colours ? $colours[0]['id'] : '';
}

/**
 * The colours' heading: the word the record's colours are grouped under («Χρώματα»), else the family's.
 *
 * @param array  $record The record.
 * @param array  $labels afoideli_nm_labels().
 * @param string $lang   "el" or "en".
 * @return string
 */
function afoideli_nm_group( $record, $labels, $lang ) {
	foreach ( is_array( $record['colours'] ?? null ) ? $record['colours'] : array() as $colour ) {
		if ( is_array( $colour ) && isset( $colour['group'] ) ) {
			$group = afoideli_family_plain( afoideli_family_text( $colour['group'], $lang ) );
			if ( '' !== $group ) {
				return $group;
			}
		}
	}
	return $labels['colours'];
}

/**
 * The technical table as the page prints it: a column per colour whose code and name head one of the record's columns
 * (the specification's "Decided by the build", 3), in the colours' order; then every other column in the record's order,
 * under its own heading (the required value). A row with no value left out; an empty or unread cell «–».
 *
 * @param array  $record  The record.
 * @param array  $colours afoideli_nm_colours().
 * @param string $lang    "el" or "en".
 * @return array|null { columns: [ { mix, head, code, index } ], rows: [ { label, norm, cells: [ { mix, value } ] } ], source }
 */
function afoideli_nm_table( $record, $colours, $lang ) {
	$tech = is_array( $record['technical'] ?? null ) ? $record['technical'] : null;
	if ( null === $tech || ! is_array( $tech['rows'] ?? null ) || array() === $tech['rows'] ) {
		return null;
	}
	$heads = array();
	foreach ( array_values( (array) ( $tech['columns'] ?? array() ) ) as $index => $column ) {
		$heads[ $index ] = afoideli_family_plain( afoideli_family_text( $column, 'en' ) );
	}
	$columns = array();
	$taken   = array();
	foreach ( $colours as $colour ) {
		$index = array_search( $colour['key'], $heads, true );
		if ( false !== $index && ! isset( $taken[ $index ] ) ) {
			$taken[ $index ] = true;
			$columns[]       = array(
				'mix'   => $colour['id'],
				'head'  => $colour['name'],
				'code'  => $colour['code'],
				'index' => $index,
			);
		}
	}
	foreach ( array_values( (array) ( $tech['columns'] ?? array() ) ) as $index => $column ) {
		if ( ! isset( $taken[ $index ] ) ) {
			$columns[] = array(
				'mix'   => '',
				'head'  => afoideli_family_plain( afoideli_family_text( $column, $lang ) ),
				'code'  => '',
				'index' => $index,
			);
		}
	}
	$rows = array();
	foreach ( $tech['rows'] as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$values = array_values( (array) ( $row['values'] ?? array() ) );
		$cells  = array();
		$filled = false;
		foreach ( $columns as $column ) {
			$value   = afoideli_family_plain( afoideli_family_text( $values[ $column['index'] ] ?? '', $lang ) );
			$filled  = $filled || '' !== $value;
			$cells[] = array(
				'mix'   => $column['mix'],
				'value' => $value,
			);
		}
		if ( $filled ) {
			$rows[] = array(
				'label' => afoideli_family_text( $row['label'] ?? '', $lang ),
				'norm'  => is_string( $row['norm'] ?? null ) ? $row['norm'] : '',
				'cells' => $cells,
			);
		}
	}
	return array() === $rows ? null : array(
		'columns' => $columns,
		'rows'    => $rows,
		'source'  => afoideli_family_text( $tech['source'] ?? '', $lang ),
	);
}

/**
 * The record's files: each colour's sheet, the file whose English label ends with the colour's code and name (the
 * specification's "Decided by the build", 3); and the rest, in the record's order.
 *
 * @param array $record  The record.
 * @param array $colours afoideli_nm_colours().
 * @return array{by: array<string, array>, rest: array<int, array>}
 */
function afoideli_nm_sheets( $record, $colours ) {
	$by   = array();
	$rest = array();
	foreach ( is_array( $record['downloads'] ?? null ) ? $record['downloads'] : array() as $file ) {
		if ( ! is_array( $file ) ) {
			continue;
		}
		$label = afoideli_family_plain( afoideli_family_text( $file['label'] ?? '', 'en' ) );
		$owner = null;
		foreach ( $colours as $colour ) {
			$tail = ' ' . $colour['key'];
			if ( '' !== $colour['key'] && ! isset( $by[ $colour['id'] ] ) && strlen( $label ) > strlen( $tail ) && substr( $label, -strlen( $tail ) ) === $tail ) {
				$owner = $colour['id'];
				break;
			}
		}
		if ( null !== $owner ) {
			$by[ $owner ] = $file;
		} else {
			$rest[] = $file;
		}
	}
	return array(
		'by'   => $by,
		'rest' => $rest,
	);
}

/**
 * A file as the page offers it: its label, type, key (`?doc=`), and its address where it is published, else none (a
 * request).
 *
 * @param array  $file A file of the record's `downloads`.
 * @param string $lang "el" or "en".
 * @return array{label: string, type: string, key: string, url: string}
 */
function afoideli_nm_file( $file, $lang ) {
	$url = is_string( $file['file'] ?? null ) && '' !== $file['file'] && 'request' !== ( $file['status'] ?? '' ) ? afoideli_family_media( $file['file'] ) : '';
	return array(
		'label' => afoideli_family_text( $file['label'] ?? '', $lang ),
		'type'  => is_string( $file['type'] ?? null ) ? $file['type'] : '',
		'key'   => afoideli_family_file_key( $file ),
		'url'   => $url,
	);
}

// ------------------------------------------------------------------------------------------------- the request band

/**
 * What a request names when it comes from this family (inc/enquiry/site.php asks it): the page, a colour of it
 * (?col=<id>) and a file of it (?doc=<key>). The words are the email's, in Greek: «Euval Matheria», «Euval Matheria ·
 * 83.10 KOREN», «Euval Matheria · Τεχνικό φυλλάδιο 83.10 KOREN (PDF)». Any other query names nothing; nothing is
 * repaired.
 *
 * @param string      $greek   The Greek path, without query.
 * @param string|null $query   The query as it came, without "?"; null for none.
 * @param bool        $english Whether the address was the English one.
 * @return array|false|null { key, label }; false when the path is this family's and the query names nothing; null when
 *                          the path is not this family's.
 */
function afoideli_nm_enquiry_resolve( $greek, $query, $english ) {
	if ( ! is_string( $greek ) || ! preg_match( '#^/collections/([a-z0-9][a-z0-9-]*)$#', $greek ) ) {
		return null;
	}
	$hit = afoideli_nm_route(
		array(
			'key'  => $greek,
			'lang' => $english ? 'en' : 'el',
		)
	);
	if ( null === $hit ) {
		return null;
	}
	$record = $hit['record'];
	$title  = trim( afoideli_nm_brand( $record, '' )['name'] . ' ' . $record['name'] );
	if ( null === $query ) {
		return array(
			'key'   => $greek,
			'label' => $title,
		);
	}
	$parts = explode( '=', $query, 2 );
	if ( 2 !== count( $parts ) || str_contains( $parts[1], '&' ) || '' === $parts[1] ) {
		return false;
	}
	list( $key, $value ) = array( urldecode( $parts[0] ), urldecode( $parts[1] ) );
	$colours             = afoideli_nm_colours( $record, 'el' );
	if ( 'col' === $key ) {
		foreach ( $colours as $colour ) {
			if ( $colour['id'] === $value ) {
				return array(
					'key'   => $greek . '?' . http_build_query( array( 'col' => $value ), '', '&', PHP_QUERY_RFC3986 ),
					'label' => $title . ' · ' . $colour['title'],
				);
			}
		}
		return false;
	}
	if ( 'doc' === $key ) {
		foreach ( (array) ( $record['downloads'] ?? array() ) as $file ) {
			if ( is_array( $file ) && afoideli_family_file_key( $file ) === $value ) {
				$type = is_string( $file['type'] ?? null ) && '' !== $file['type'] ? ' (' . $file['type'] . ')' : '';
				return array(
					'key'   => $greek . '?' . http_build_query( array( 'doc' => $value ), '', '&', PHP_QUERY_RFC3986 ),
					'label' => $title . ' · ' . afoideli_family_text( $file['label'] ?? '', 'el' ) . $type,
				);
			}
		}
	}
	return false;
}

// ------------------------------------------------------------------------------------------------- Add to board (D-189)

/**
 * Whether this page is a natural material collection that offers «Add to board»: the Moodboards build of the language
 * exists. The choice is read from the Moodboards choices route (D-189); the store is the Moodboards page's.
 *
 * @param array|null $record The page record.
 * @return bool
 */
function afoideli_nm_board_here( $record = null ) {
	$record = null === $record ? afoideli_page() : $record;
	return is_array( $record ) && AFOIDELI_NM_FAMILY === ( $record['family'] ?? null ) && function_exists( 'afoideli_moodboards_build' ) && function_exists( 'afoideli_mbpage_add_words' ) && afoideli_moodboards_build( (string) ( $record['lang'] ?? 'el' ) ) > 0;
}

/**
 * The boards' storage on those pages, after the family's own script.
 *
 * @param string[]   $files  The page's scripts.
 * @param array|null $record The page record.
 * @return string[]
 */
function afoideli_nm_board_scripts( $files, $record ) {
	if ( afoideli_nm_board_here( $record ) && ! in_array( 'assets/js/moodboards-store.js', $files, true ) ) {
		$files[] = 'assets/js/moodboards-store.js';
	}
	return $files;
}
add_filter( 'afoideli_page_scripts', 'afoideli_nm_board_scripts', 30, 2 );

/**
 * What the action reads: the Moodboards words, the choices route, the build, the board's address.
 *
 * @param array $config The config.
 * @return array
 */
function afoideli_nm_board_config( $config ) {
	if ( afoideli_nm_board_here() ) {
		$lang                 = afoideli_lang();
		$config['moodboards'] = array(
			'lang'    => $lang,
			'build'   => afoideli_moodboards_build( $lang ),
			'choices' => rest_url( 'afd/v1/moodboards/choices' ),
			'board'   => afoideli_url( ( 'en' === $lang ? '/en' : '' ) . '/moodboards' ),
			'words'   => afoideli_mbpage_add_words( $lang ),
		);
	}
	return $config;
}
add_filter( 'afoideli_config', 'afoideli_nm_board_config' );
