<?php
/**
 * The parquet collection page family (docs/design/pages/PARQUET_COLLECTION.md, D-190): every collection whose record
 * has `category: parquet`, drawn from its record at /collections/<slug>/ and /en/collections/<slug>/.
 *
 * It is built on the shared base (inc/family.php, D-115), which joins it to the router's filter afoideli_family_route
 * and gives it its sheet and script; afoideli_pc_page() builds a page record of the pack's shape, printed by
 * views/pack-page.php. `main` is views/parquet-collection.php; the request band is views/enquiry-band.php.
 *
 * The page shows the record's shades (their strips and room photographs), its formats and grades of wood, and every
 * article code the maker prints by shade, format and grade (D-191), all in the first HTML. A choice has an address,
 * ?col=<shade>&fmt=<format key>&grd=<grade>, checked whole against the record; the request band names a shade, an
 * article, a pair with no code and a file (afoideli_pc_enquiry_resolve(), D-192).
 *
 * Nothing here writes to the database. A template names no record: what differs between two pages comes from the
 * records.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it. */
const AFOIDELI_PC_FAMILY = 'parquet-collection';

/** The category whose collections this family draws. */
const AFOIDELI_PC_CATEGORY = 'parquet';

/**
 * What each picture of the page asks for (D-121): the `sizes` of each slot, what the sheet draws it at for each width of
 * the screen, worked out from the sheet's grid (docs/locks/parquet-collection.md, part 4) and to be measured.
 *
 * @return array<string, string>
 */
function afoideli_pc_sizes() {
	return array(
		'gallery' => '(max-width: 760px) 100vw, 54vw',
		'setting' => '(max-width: 760px) 92vw, 40vw',
		'strip'   => '(max-width: 760px) 30vw, 16vw',
		'copy'    => '(max-width: 760px) 92vw, 46vw',
		'grade'   => '(max-width: 1048px) 109px, (max-width: 1730px) 10.4vw, 180px',
	);
}

/**
 * The family's interface words, from the specification's "Labels" table. Content never comes from here.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_pc_labels( $lang ) {
	$el = array(
		'gallery'      => 'Φωτογραφίες της συλλογής',
		'enlarge'      => 'Μεγέθυνση εικόνας',
		'prev'         => 'Προηγούμενη φωτογραφία',
		'next'         => 'Επόμενη φωτογραφία',
		'close'        => 'Κλείσιμο',
		'pending'      => 'Εικόνα σε αναμονή',
		'explore'      => 'Δείτε τις αποχρώσεις',
		'count_shades' => '%d αποχρώσεις',
		'one_shade'    => '%d απόχρωση',
		'count_grades' => '%d διαλογές ξύλου',
		'one_grade'    => '%d διαλογή ξύλου',
		'range'        => 'Αποχρώσεις δρυός',
		'shade'        => 'Απόχρωση',
		'grain'        => 'Νερά ξύλου',
		'grain_alt'    => 'Νερά δρυός στην απόχρωση %s',
		'sample'       => 'Ζητήστε δείγμα',
		'range_note'   => 'Οι φωτογραφίες δείχνουν την απόχρωση του ξύλου. Οι διαστάσεις και η διαλογή επιλέγονται χωριστά.',
		'formats'      => 'Διαστάσεις και διαλογή',
		'pattern'      => 'Σχέδιο τοποθέτησης',
		'grade'        => 'Διαλογή ξύλου',
		'grade_note'   => 'Ενδεικτικά δείγματα διαλογής, ανεξάρτητα από την απόχρωση.',
		'details'      => 'Τεχνικά στοιχεία',
		'codes'        => 'Κωδικοί ανά απόχρωση, διάσταση και διαλογή',
		'code'         => 'Κωδικός είδους',
		'format'       => 'Διάσταση',
		'save'         => 'Αποθήκευση',
		'ask_article'  => 'Ρωτήστε για το είδος',
		'ask_pair'     => 'Ρωτήστε για τον συνδυασμό',
		'no_code'      => 'Χωρίς δημοσιευμένο κωδικό',
		'question'     => 'Ερώτηση',
		'thickness'    => 'Πάχος',
		'files'        => 'Έγγραφα της %s',
		'request_file' => 'Ζητήστε το αρχείο',
		'business'     => 'Αφοί Δελή',
	);
	$en = array(
		'gallery'      => 'Collection photographs',
		'enlarge'      => 'Enlarge photograph',
		'prev'         => 'Previous photograph',
		'next'         => 'Next photograph',
		'close'        => 'Close',
		'pending'      => 'Image pending',
		'explore'      => 'Explore the colours',
		'count_shades' => '%d colours',
		'one_shade'    => '%d colour',
		'count_grades' => '%d wood grades',
		'one_grade'    => '%d wood grade',
		'range'        => 'Shades of oak',
		'shade'        => 'Colour',
		'grain'        => 'Grain detail',
		'grain_alt'    => 'Oak grain in %s',
		'sample'       => 'Request a sample',
		'range_note'   => 'The photographs show the colour of the wood. Format and grade are chosen separately.',
		'formats'      => 'Format and grade',
		'pattern'      => 'Laying pattern',
		'grade'        => 'Wood grade',
		'grade_note'   => 'Grade references, independent of the colour.',
		'details'      => 'Technical details',
		'codes'        => 'Codes by colour, format and grade',
		'code'         => 'Article code',
		'format'       => 'Format',
		'save'         => 'Save',
		'ask_article'  => 'Ask about this article',
		'ask_pair'     => 'Ask about the combination',
		'no_code'      => 'No published code',
		'question'     => 'Question',
		'thickness'    => 'Thickness',
		'files'        => '%s documents',
		'request_file' => 'Request file',
		'business'     => 'Afoi Deli',
	);
	return 'en' === $lang ? $en : $el;
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * Whether a collection record is drawn by this family: its `category` is `parquet`.
 *
 * @param mixed $record A collection record.
 * @return bool
 */
function afoideli_pc_is_family( $record ) {
	return is_array( $record ) && AFOIDELI_PC_CATEGORY === ( $record['category'] ?? null );
}

/**
 * The parquet collection a request asks for, or null.
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ record, langs, page ].
 */
function afoideli_pc_route( $request ) {
	return afoideli_family_record_route( $request, 'collection', 'afoideli_pc_is_family' );
}

afoideli_family_register(
	AFOIDELI_PC_FAMILY,
	array(
		'route' => 'afoideli_pc_route',
		'page'  => 'afoideli_pc_page',
		'keep'  => '',
	)
);

// ------------------------------------------------------------------------------------------------- the range

/**
 * The record's range as the page and the request band read it, in one language: its shades, formats, grades and every
 * article (a code the maker prints for a shade, a format and a grade), and the pairs a shade lacks that others have.
 * A format is the printed name before «: » of its rows' text, its size the rest; its key the slug of its English name.
 *
 * @param array  $record The collection's record.
 * @param string $lang   "el" or "en".
 * @return array{colours: array, formats: array, grades: array, articles: array, gaps: array}
 */
function afoideli_pc_range( $record, $lang ) {
	$colours = array();
	foreach ( is_array( $record['colours'] ?? null ) ? $record['colours'] : array() as $colour ) {
		if ( ! is_array( $colour ) || ! is_string( $colour['id'] ?? null ) || '' === $colour['id'] ) {
			continue;
		}
		$colours[ $colour['id'] ] = array(
			'id'       => $colour['id'],
			'name'     => afoideli_family_text( $colour['name'] ?? '', $lang ),
			'swatch'   => is_string( $colour['swatch'] ?? null ) ? afoideli_family_media( $colour['swatch'] ) : '',
			'setting'  => afoideli_family_picture( $colour['setting'] ?? null, $lang ),
			'position' => is_string( $colour['setting']['position'] ?? null ) && preg_match( '/^[0-9.]+% [0-9.]+%$/', $colour['setting']['position'] ) ? $colour['setting']['position'] : '',
		);
	}

	$grades = array();
	foreach ( is_array( $record['grades'] ?? null ) ? $record['grades'] : array() as $grade ) {
		if ( ! is_array( $grade ) || ! is_string( $grade['id'] ?? null ) ) {
			continue;
		}
		$grades[ $grade['id'] ] = array(
			'id'     => $grade['id'],
			'name'   => (string) ( $grade['name'] ?? '' ),
			'symbol' => is_string( $grade['symbol'] ?? null ) ? $grade['symbol'] : '',
			'image'  => afoideli_family_picture( $grade['image'] ?? null, $lang ),
		);
	}

	$formats  = array();
	$articles = array();
	$pairs    = array();
	foreach ( is_array( $record['formats'] ?? null ) ? $record['formats'] : array() as $rows ) {
		foreach ( is_array( $rows ) ? $rows : array() as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$printed = afoideli_family_text( $row['format'] ?? '', $lang );
			$english = afoideli_family_text( $row['format'] ?? '', 'en' );
			$at      = strpos( $printed, ': ' );
			$name    = false === $at ? $printed : substr( $printed, 0, $at );
			$size    = false === $at ? '' : substr( $printed, $at + 2 );
			$cut     = strpos( $english, ': ' );
			$key     = afoideli_family_key( false === $cut ? $english : substr( $english, 0, $cut ) );
			if ( '' === $key ) {
				continue;
			}
			if ( ! isset( $formats[ $key ] ) ) {
				$formats[ $key ] = array(
					'key'  => $key,
					'name' => $name,
					'size' => $size,
				);
			}
			$grade = is_string( $row['grade'] ?? null ) && isset( $grades[ $row['grade'] ] ) ? $row['grade'] : '';
			if ( '' !== $grade ) {
				$pairs[ $key . '|' . $grade ] = array( $key, $grade );
			}
			foreach ( is_array( $row['codes'] ?? null ) ? $row['codes'] : array() as $colour => $code ) {
				if ( ! is_string( $code ) || '' === $code || ! isset( $colours[ $colour ] ) ) {
					continue;
				}
				$articles[ $colour . '|' . $key . '|' . $grade ] = array(
					'colour' => (string) $colour,
					'format' => $key,
					'grade'  => $grade,
					'code'   => $code,
				);
			}
		}
	}

	// Every article in the order of the shades, then the formats, then the grades.
	$ordered = array();
	$gaps    = array();
	foreach ( $colours as $colour ) {
		foreach ( $formats as $format ) {
			foreach ( array() === $grades ? array( '' ) : array_keys( $grades ) as $grade ) {
				$id = $colour['id'] . '|' . $format['key'] . '|' . $grade;
				if ( isset( $articles[ $id ] ) ) {
					$ordered[] = $articles[ $id ];
				} elseif ( '' !== $grade && isset( $pairs[ $format['key'] . '|' . $grade ] ) ) {
					$gaps[] = array(
						'colour' => $colour['id'],
						'format' => $format['key'],
						'grade'  => $grade,
					);
				}
			}
		}
	}

	return array(
		'colours'  => $colours,
		'formats'  => $formats,
		'grades'   => $grades,
		'articles' => $ordered,
		'gaps'     => $gaps,
	);
}

/**
 * The query of a choice's address: col, fmt and grd, as an address encodes them.
 *
 * @param array $pick { colour, format, grade }.
 * @return string Without "?".
 */
function afoideli_pc_query_of( $pick ) {
	return http_build_query(
		array(
			'col' => $pick['colour'],
			'fmt' => $pick['format'],
			'grd' => $pick['grade'],
		),
		'',
		'&',
		PHP_QUERY_RFC3986
	);
}

/**
 * The choice the page opens on: the address's, when it names one article of the record whole (col, fmt and grd), or
 * its shade's first article (col alone), else the first article. A wrong or partial address is never repaired.
 *
 * @param array $range afoideli_pc_range().
 * @return array{colour: string, article: array|null, from_query: bool}
 */
function afoideli_pc_selection( $range ) {
	$asked = afoideli_family_query( array( 'col', 'fmt', 'grd' ), true );
	$one   = static function ( $key ) use ( $asked ) {
		return isset( $asked[ $key ] ) && 1 === count( $asked[ $key ] ) ? (string) $asked[ $key ][0] : '';
	};
	$col   = $one( 'col' );
	$first = $range['articles'][0] ?? null;
	if ( '' !== $col && isset( $range['colours'][ $col ] ) ) {
		$keys = array_keys( $asked );
		sort( $keys );
		if ( array( 'col', 'fmt', 'grd' ) === $keys ) {
			foreach ( $range['articles'] as $article ) {
				if ( $article['colour'] === $col && $article['format'] === $one( 'fmt' ) && $article['grade'] === $one( 'grd' ) ) {
					return array(
						'colour'     => $col,
						'article'    => $article,
						'from_query' => true,
					);
				}
			}
		} elseif ( array( 'col' ) === $keys ) {
			foreach ( $range['articles'] as $article ) {
				if ( $article['colour'] === $col ) {
					return array(
						'colour'     => $col,
						'article'    => $article,
						'from_query' => true,
					);
				}
			}
			return array(
				'colour'     => $col,
				'article'    => null,
				'from_query' => true,
			);
		}
	}
	return array(
		'colour'     => null !== $first ? $first['colour'] : (string) ( array_key_first( $range['colours'] ) ?? '' ),
		'article'    => $first,
		'from_query' => false,
	);
}

/**
 * An article, or a pair with no code, as one line: «Noce Miele · DOGHE TOSCANE 190 · Standard Prime · DT/RO/2/SX».
 *
 * @param array       $range The range.
 * @param string      $colour A shade's id.
 * @param string      $format A format's key.
 * @param string      $grade  A grade's id, or "".
 * @param string|null $code   Its code, or null for a pair with no code.
 * @return string
 */
function afoideli_pc_line( $range, $colour, $format, $grade, $code ) {
	return implode(
		' · ',
		array_filter(
			array(
				$range['colours'][ $colour ]['name'] ?? '',
				$range['formats'][ $format ]['name'] ?? '',
				'' !== $grade ? ( $range['grades'][ $grade ]['name'] ?? '' ) : '',
				null !== $code ? $code : '',
			),
			'strlen'
		)
	);
}

// ------------------------------------------------------------------------------------------------- the page

/**
 * The page record of a parquet collection, of the shape of a page of the pack. Null when the language's frame cannot be
 * read: the router then goes on as before.
 *
 * @param array $hit     afoideli_pc_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_pc_page( $hit, $request ) {
	return afoideli_family_page(
		AFOIDELI_PC_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit ) {
			$model = afoideli_pc_model( $hit['record'], $lang, $hit['langs'] );
			return array(
				'main'    => afoideli_family_view( 'parquet-collection', array( 'afoideli_pc' => $model ) ),
				'head'    => afoideli_pc_head( $model, $frame ),
				'islands' => (object) $model['islands'],
				'query'   => $model['query'],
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
function afoideli_pc_model( $record, $lang, $langs ) {
	$labels = afoideli_pc_labels( $lang );
	$prefix = 'en' === $lang ? '/en' : '';
	$path   = $prefix . '/collections/' . $record['slug'];
	$brand  = afoideli_pc_maker( (string) $record['brand'], $lang, $prefix );
	$range  = afoideli_pc_range( $record, $lang );
	$pick   = afoideli_pc_selection( $range );

	$model = array(
		'lang'      => $lang,
		'langs'     => $langs,
		'labels'    => $labels,
		'record'    => $record,
		'id'        => (string) $record['id'],
		'name'      => (string) $record['name'],
		'path'      => $path,
		'brand'     => $brand,
		'summary'   => afoideli_family_text( $record['summary'] ?? '', $lang ),
		'crumbs'    => afoideli_family_trail( $lang, $prefix, array( afoideli_family_category_step( (string) $record['category'], $lang, $prefix ) ), $record['name'] ),
		'gallery'   => afoideli_pc_gallery( $record, $lang ),
		'request'   => in_array( 'samples', (array) ( $record['enquiry']['types'] ?? array() ), true ) ? 'samples' : 'info',
		'range'     => $range,
		'pick'      => $pick,
		'query'     => $pick['from_query'] && null !== $pick['article'] ? afoideli_pc_query_of( $pick['article'] ) : '',
		'legend'    => array(),
		'facts'     => array(),
		'lines'     => array(),
		'downloads' => array_values( array_filter( (array) ( $record['downloads'] ?? array() ), 'is_array' ) ),
	);

	// The opener's facts line: how many shades and grades (D-190, 3).
	$shades         = count( $range['colours'] );
	$grades         = count( $range['grades'] );
	$model['lead']  = array_values(
		array_filter(
			array(
				$shades > 0 ? sprintf( 1 === $shades ? $labels['one_shade'] : $labels['count_shades'], $shades ) : '',
				$grades > 0 ? sprintf( 1 === $grades ? $labels['one_grade'] : $labels['count_grades'], $grades ) : '',
			),
			'strlen'
		)
	);

	foreach ( is_array( $record['formatLegend'] ?? null ) ? $record['formatLegend'] : array() as $entry ) {
		if ( is_array( $entry ) && is_string( $entry['badge'] ?? null ) ) {
			$model['legend'][] = array( $entry['badge'], afoideli_family_text( $entry['meaning'] ?? '', $lang ) );
		}
	}
	foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $fact ) {
		$value = is_array( $fact ) ? afoideli_family_text( $fact['value'] ?? '', $lang ) : '';
		if ( '' !== $value ) {
			$model['facts'][] = array( afoideli_family_text( $fact['label'] ?? '', $lang ), $value );
		}
	}
	$thickness = array_filter( array_map( 'strval', is_array( $record['thickness'] ?? null ) ? $record['thickness'] : array() ), 'strlen' );
	if ( array() !== $thickness ) {
		$model['facts'][] = array( $labels['thickness'], implode( ' / ', $thickness ) );
	}
	foreach ( is_array( $record['facts'] ?? null ) ? $record['facts'] : array() as $fact ) {
		$line = trim( afoideli_family_text( $fact, $lang ) );
		if ( '' !== $line ) {
			$model['lines'][] = $line;
		}
	}

	$model['band']     = afoideli_family_band( $model );
	$model['islands']  = array( 'LiveEnquiryForm' => array( $model['band']['props'] ) );
	return $model;
}

/**
 * The collection's maker as the page names and links it, from its term of `afd_brand` in the language (the page reads
 * only the maker's name, so no record is read for it, docs/rules/performance.md); its page is /brands/<id>/, a brand's
 * id being its slug. Without the term, the record's name, as the other families read it.
 *
 * @param string $id     The brand's id.
 * @param string $lang   "el" or "en".
 * @param string $prefix "" or "/en".
 * @return array{name: string, path: string}
 */
function afoideli_pc_maker( $id, $lang, $prefix ) {
	$terms = '' !== $id && taxonomy_exists( 'afd_brand' ) ? get_terms(
		array(
			'taxonomy'   => 'afd_brand',
			'hide_empty' => false,
			'number'     => 1,
			'lang'       => '',
			'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'   => '_afd_uid',
					'value' => $id,
				),
				array(
					'key'   => '_afd_lang',
					'value' => $lang,
				),
			),
		)
	) : array();
	if ( is_array( $terms ) && isset( $terms[0] ) && $terms[0] instanceof WP_Term && '' !== $terms[0]->name ) {
		return array(
			'name' => html_entity_decode( $terms[0]->name, ENT_QUOTES, 'UTF-8' ),
			'path' => $prefix . '/brands/' . $id,
		);
	}
	return afoideli_family_brand( $id, $prefix );
}

/**
 * The opener's photographs: the hero, the card, then the gallery, leaving out a picture with no file and one whose file
 * an earlier one showed.
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @return array<int, array> Each: url, width, height, alt, position, caption.
 */
function afoideli_pc_gallery( $record, $lang ) {
	$media    = is_array( $record['media'] ?? null ) ? $record['media'] : array();
	$pictures = array_merge( array( $media['hero'] ?? null, $media['card'] ?? null ), is_array( $media['gallery'] ?? null ) ? $media['gallery'] : array() );
	$seen     = array();
	$gallery  = array();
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
 * The page's head: its title and description from the record, its other language, its picture, its structured data.
 *
 * @param array $model afoideli_pc_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_pc_head( $model, $frame ) {
	$record = $model['record'];
	$lang   = $model['lang'];
	$title  = afoideli_family_seo( $record, 'title', $lang );
	if ( '' === $title ) {
		$title = $model['name'] . ' · ' . $model['brand']['name'] . ' · ' . $model['labels']['business'];
	}
	$description = afoideli_family_seo( $record, 'description', $lang );
	if ( '' === $description ) {
		$description = $model['summary'];
	}
	$el = '/collections/' . $record['slug'];
	return afoideli_family_head(
		$frame,
		array(
			'title'         => $title,
			'description'   => $description,
			'path'          => $model['path'],
			'alternates'    => afoideli_family_alternates(
				array(
					'el' => $el,
					'en' => '/en' . $el,
				),
				$model['langs']
			),
			'picture'       => afoideli_family_social_picture( $record, $lang ),
			'preload'       => array() !== $model['gallery'] ? $model['gallery'][0]['url'] : null,
			'preload_width' => array() !== $model['gallery'] ? $model['gallery'][0]['width'] : 0,
			'preload_sizes' => afoideli_pc_sizes()['gallery'],
			'hidden'        => ! afoideli_family_published( $record ),
			'ld'            => static function ( $description, $canonical, $picture ) use ( $model ) {
				return afoideli_family_collection_ld( $model, $description, $canonical, $picture );
			},
		)
	);
}

// ------------------------------------------------------------------------------------------------- the request band

/**
 * What a request names when it comes from this family (inc/enquiry/site.php asks this, D-192): the page; a shade
 * (?col, a sample); an exact article (?col&fmt&grd, checked whole: «Original Parquet Impregnati · Noce Miele ·
 * DOGHE TOSCANE 190 · Standard Prime · DT/RO/2/SX»); a pair the record holds for other shades but not this one (the same
 * keys, with the word «Ερώτηση» and no code); a file (?doc=<key>). The words are the email's, in Greek. Any other query
 * names nothing; nothing is repaired.
 *
 * @param string      $greek   The Greek path, without query.
 * @param string|null $query   The query as it came, without "?"; null for none.
 * @param bool        $english Whether the address was the English one.
 * @return array|false|null { key, label }; false when the path is this family's and the query names nothing; null when
 *                          the path is not this family's.
 */
function afoideli_pc_enquiry_resolve( $greek, $query, $english ) {
	if ( ! is_string( $greek ) || ! preg_match( '#^/collections/([a-z0-9][a-z0-9-]*)$#', $greek ) ) {
		return null;
	}
	$hit = afoideli_pc_route(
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
	$asked = array();
	foreach ( explode( '&', $query ) as $pair ) {
		$parts = explode( '=', $pair, 2 );
		$key   = urldecode( $parts[0] );
		if ( '' === $key || isset( $asked[ $key ] ) || ! isset( $parts[1] ) ) {
			return false;
		}
		$asked[ $key ] = urldecode( $parts[1] );
	}
	$keys = array_keys( $asked );
	sort( $keys, SORT_STRING );
	$range = afoideli_pc_range( $record, 'el' );
	$canon = static function ( $pairs ) use ( $greek ) {
		return $greek . '?' . http_build_query( $pairs, '', '&', PHP_QUERY_RFC3986 );
	};

	if ( array( 'col' ) === $keys && isset( $range['colours'][ $asked['col'] ] ) ) {
		return array(
			'key'   => $canon( array( 'col' => $asked['col'] ) ),
			'label' => $title . ' · ' . $range['colours'][ $asked['col'] ]['name'],
		);
	}
	if ( array( 'col', 'fmt', 'grd' ) === $keys && isset( $range['colours'][ $asked['col'] ] ) ) {
		$pairs = array(
			'col' => $asked['col'],
			'fmt' => $asked['fmt'],
			'grd' => $asked['grd'],
		);
		foreach ( $range['articles'] as $article ) {
			if ( $article['colour'] === $asked['col'] && $article['format'] === $asked['fmt'] && $article['grade'] === $asked['grd'] ) {
				return array(
					'key'   => $canon( $pairs ),
					'label' => $title . ' · ' . afoideli_pc_line( $range, $article['colour'], $article['format'], $article['grade'], $article['code'] ),
				);
			}
		}
		foreach ( $range['gaps'] as $gap ) {
			if ( $gap['colour'] === $asked['col'] && $gap['format'] === $asked['fmt'] && $gap['grade'] === $asked['grd'] ) {
				return array(
					'key'   => $canon( $pairs ),
					'label' => $title . ' · ' . afoideli_pc_line( $range, $gap['colour'], $gap['format'], $gap['grade'], null ) . ' · ' . afoideli_pc_labels( 'el' )['question'],
				);
			}
		}
		return false;
	}
	if ( array( 'doc' ) === $keys ) {
		foreach ( (array) ( $record['downloads'] ?? array() ) as $file ) {
			if ( is_array( $file ) && '' !== $asked['doc'] && afoideli_family_file_key( $file ) === $asked['doc'] ) {
				$type = is_string( $file['type'] ?? null ) && '' !== $file['type'] ? ' (' . $file['type'] . ')' : '';
				return array(
					'key'   => $canon( array( 'doc' => $asked['doc'] ) ),
					'label' => $title . ' · ' . afoideli_family_text( $file['label'] ?? '', 'el' ) . $type,
				);
			}
		}
	}
	return false;
}
