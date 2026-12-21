<?php
/**
 * The shading collection page family (docs/design/pages/SHADING_COLLECTION.md, D-193): every collection whose record has
 * `category: shading` («Σκίαστρα»), drawn from its record and its products' records at /collections/<slug>/ and
 * /en/collections/<slug>/.
 *
 * It is built on the shared base (inc/family.php, D-115), which joins it to the router's filter afoideli_family_route
 * and gives it its sheet and script; afoideli_shadecoll_page() builds a page record of the pack's shape, printed by
 * views/pack-page.php. The frame is the language's /__frame; `main` is views/shading-collection.php; the request band is
 * views/enquiry-band.php. The trail is the tile collection's (afoideli_tc_crumbs()).
 *
 * Nothing here writes to the database. A template names no record: what differs between two pages comes from the
 * records (the lock's "What may differ").
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it and its lock is named. */
const AFOIDELI_SHADECOLL_FAMILY = 'shading-collection';

/** The most products of one collection the page reads (the lock's bound). */
const AFOIDELI_SHADECOLL_PRODUCTS = 24;

/**
 * What each picture of the page asks for (D-121): the `sizes` of each slot, what the sheet draws it at for each width of
 * the screen, measured in Chrome at 320, 390, 760, 761, 1050, 1051, 1440, 1560 and 1920 px on mutina-emisferi
 * (docs/locks/shading-collection.md, part 4).
 *
 * @return array<string, string>
 */
function afoideli_shadecoll_sizes() {
	return array(
		'gallery'  => '(max-width: 760px) 100vw, 54vw',
		'pair'     => '(max-width: 760px) 46vw, (max-width: 1050px) 28vw, 30vw',
		'chip'     => '(max-width: 760px) 29vw, (max-width: 1050px) 10vw, 9vw',
		// The pattern's two slots, from the sheet's rules (no pilot shows a pattern yet, so not measured).
		'portrait' => '(max-width: 760px) 77vw, (max-width: 1050px) 26vw, 22vw',
		'wide'     => '(max-width: 760px) 100vw, 63vw',
	);
}

/**
 * The family's interface words, from the proposal's label tables (NOTES.md §5 and its common controls). Content never
 * comes from here.
 *
 * @param string $lang "el" or "en".
 * @return array<string, mixed>
 */
function afoideli_shadecoll_labels( $lang ) {
	$el = array(
		'gallery'    => 'Φωτογραφίες της συλλογής',
		'enlarge'    => 'Μεγέθυνση',
		'prev'       => 'Προηγούμενη φωτογραφία',
		'next'       => 'Επόμενη φωτογραφία',
		'close'      => 'Κλείσιμο',
		'pending'    => 'Εικόνα σε αναμονή',
		'explore'    => 'Δείτε τα χρώματα',
		'colour'     => 'Χρώμα',
		'view'       => 'Δείτε το προϊόν',
		'save'       => 'Αποθήκευση',
		'save_name'  => 'Προσθήκη στη λίστα επιλογών',
		'board'      => 'Στο moodboard',
		'sample'     => 'Ζητήστε δείγμα',
		'technical'  => 'Τεχνικά στοιχεία και αρχεία',
		'module'     => 'Το στοιχείο',
		'collection' => 'Η συλλογή',
		'files'      => 'Αρχεία της %s',
		'tests'      => 'Δοκιμές και πρότυπα',
		'property'   => 'Ιδιότητα',
		'standard'   => 'Πρότυπο',
		'source'     => 'Πηγή',
		'packing'    => 'Συσκευασία',
		'request'    => 'Ζητήστε το αρχείο',
		'caution'    => 'Τη στήριξη και τις απαιτήσεις του τόπου εγκατάστασης τις επιβεβαιώνει ο μελετητής του έργου.',
		'models'     => 'Στοιχεία',
		'business'   => 'Αφοί Δελή',
		'range'      => array(
			'one'   => array( 'στοιχείο', 'στοιχεία' ),
			'other' => array( 'χρώμα', 'χρώματα' ),
			'words' => array( 1 => 'ένα', 'δύο', 'τρία', 'τέσσερα', 'πέντε', 'έξι', 'επτά', 'οκτώ', 'εννέα', 'δέκα' ),
		),
	);
	$en = array(
		'gallery'    => 'Collection photographs',
		'enlarge'    => 'Enlarge',
		'prev'       => 'Previous image',
		'next'       => 'Next image',
		'close'      => 'Close',
		'pending'    => 'Image pending',
		'explore'    => 'Explore the colours',
		'colour'     => 'Colour',
		'view'       => 'View product',
		'save'       => 'Save',
		'save_name'  => 'Add to shortlist',
		'board'      => 'Add to board',
		'sample'     => 'Request a sample',
		'technical'  => 'Technical details and files',
		'module'     => 'The module',
		'collection' => 'The collection',
		'files'      => 'Files from %s',
		'tests'      => 'Tests and standards',
		'property'   => 'Property',
		'standard'   => 'Standard',
		'source'     => 'Source',
		'packing'    => 'Packing',
		'request'    => 'Request file',
		'caution'    => 'The project designer confirms the anchoring and the requirements of the place of installation.',
		'models'     => 'Modules',
		'business'   => 'Afoi Deli',
		'range'      => array(
			'one'   => array( 'module', 'modules' ),
			'other' => array( 'colour', 'colours' ),
			'words' => array( 1 => 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten' ),
		),
	);
	return 'en' === $lang ? $en : $el;
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * The shading collection a request asks for, or null.
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ record, langs, page ].
 */
function afoideli_shadecoll_route( $request ) {
	return afoideli_family_record_route( $request, 'collection', 'afoideli_shadecoll_is_family' );
}

afoideli_family_register(
	AFOIDELI_SHADECOLL_FAMILY,
	array(
		'route' => 'afoideli_shadecoll_route',
		'page'  => 'afoideli_shadecoll_page',
		'keep'  => '',
	)
);

/**
 * Whether a collection record is drawn by this family: its `category` is `shading`.
 *
 * @param mixed $record A collection record.
 * @return bool
 */
function afoideli_shadecoll_is_family( $record ) {
	return is_array( $record ) && 'shading' === ( $record['category'] ?? null );
}

// ------------------------------------------------------------------------------------------------- the page

/**
 * The page record of a shading collection, of the shape of a page of the pack; null when the frame cannot be read.
 *
 * @param array $hit     afoideli_shadecoll_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_shadecoll_page( $hit, $request ) {
	return afoideli_family_page(
		AFOIDELI_SHADECOLL_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit ) {
			$model = afoideli_shadecoll_model( $hit['record'], $lang, $hit['langs'] );
			// A colour the address names (?fin=), when it is one of the page's: its panel is the one shown, without script
			// too, and the other language's link keeps it. Anything else names nothing and the first colour is shown.
			$asked = afoideli_family_query( array( 'fin' ), true );
			$query = '';
			if ( isset( $asked['fin'] ) && 1 === count( $asked['fin'] ) ) {
				foreach ( $model['choices'] as $index => $choice ) {
					if ( $choice['finish'] === $asked['fin'][0] ) {
						$model['chosen'] = $index;
						$query           = http_build_query( array( 'fin' => $choice['finish'] ), '', '&', PHP_QUERY_RFC3986 );
						break;
					}
				}
			}
			return array(
				'main'    => afoideli_family_view( 'shading-collection', array( 'afoideli_shadecoll' => $model ) ),
				'head'    => afoideli_shadecoll_head( $model, $frame ),
				'islands' => (object) $model['islands'],
				'query'   => $query,
			);
		}
	);
}

/**
 * Everything the template prints, worked out from the records: no HTML here, only values.
 *
 * @param array  $record The collection's record.
 * @param string $lang   "el" or "en".
 * @param array  $langs  The languages the record is published in.
 * @return array
 */
function afoideli_shadecoll_model( $record, $lang, $langs ) {
	$labels = afoideli_shadecoll_labels( $lang );
	$prefix = 'en' === $lang ? '/en' : '';
	$brand  = afoideli_family_brand( $record['brand'], $prefix );
	$intro  = afoideli_family_text( $record['intro'] ?? '', $lang );

	$model = array(
		'lang'      => $lang,
		'langs'     => $langs,
		'labels'    => $labels,
		'record'    => $record,
		'id'        => (string) $record['id'],
		'name'      => (string) $record['name'],
		'path'      => $prefix . '/collections/' . $record['slug'],
		'brand'     => $brand,
		'summary'   => afoideli_family_text( $record['summary'] ?? '', $lang ),
		'request'   => 'info',
		'crumbs'    => afoideli_tc_crumbs( array_merge( $record, array( 'sub' => null ) ), $lang, $prefix ),
		'technical' => is_array( $record['technical'] ?? null ) && array() !== ( $record['technical']['rows'] ?? array() ) ? $record['technical'] : null,
		'packing'   => afoideli_shadecoll_packing( $record, $lang ),
		'downloads' => array_values( array_filter( (array) ( $record['downloads'] ?? array() ), 'is_array' ) ),
	);
	$model['description'] = '' !== trim( $intro ) ? $intro : $model['summary'];

	$products          = afoideli_shadecoll_products( $record, $lang );
	$model['products'] = array();
	foreach ( $products as $product ) {
		$model['products'][] = array(
			'id'   => (string) $product['id'],
			'name' => (string) $product['name'],
			'path' => $prefix . '/products/' . $product['slug'],
		);
	}

	// The pictures the range and the pattern show are not repeated in the opener.
	$taken             = array();
	$model['choices']  = afoideli_shadecoll_choices( $record, $products, $lang, $prefix, $brand, $taken );
	$model['pattern']  = afoideli_shadecoll_pattern( $record, $lang, $taken );
	$model['gallery']  = afoideli_shadecoll_gallery( $record, $lang, $taken );
	$model['lead']     = afoideli_shadecoll_lead( $products, $lang );
	$model['heading']  = afoideli_shadecoll_heading( count( $products ), count( $model['choices'] ), $labels );
	$model['facts']    = array_values( array_filter( array_map( static function ( $fact ) use ( $lang ) {
		return trim( afoideli_family_text( $fact, $lang ) );
	}, is_array( $record['facts'] ?? null ) ? $record['facts'] : array() ), 'strlen' ) );
	$model['specs']    = afoideli_shadecoll_specs( $record, $products, $lang, $labels );
	$model['multiple'] = count( $products ) > 1;
	$model['chosen']   = 0;

	$saves = array();
	foreach ( $model['choices'] as $index => $choice ) {
		$model['choices'][ $index ]['save'] = count( $saves );
		$saves[]                            = array(
			'variant' => 'secondary',
			'item'    => array_filter(
				array(
					'id'    => $choice['product'] . '-' . $choice['finish'],
					'kind'  => 'selection',
					'name'  => $choice['title'],
					'brand' => $brand['name'],
					'href'  => $choice['saved'],
					'sel'   => $choice['finish_name'],
					'image' => null !== $choice['module'] ? $choice['module']['url'] : ( '' !== $choice['swatch'] ? $choice['swatch'] : null ),
				),
				static function ( $value ) {
					return null !== $value;
				}
			),
		);
	}
	$model['band']    = afoideli_family_band( $model );
	$model['islands'] = array(
		'SaveToggle'      => $saves,
		'LiveEnquiryForm' => array( $model['band']['props'] ),
	);
	return $model;
}

/**
 * The published products of the collection in the page's language, at most AFOIDELI_SHADECOLL_PRODUCTS, in the records'
 * `order`, then by name.
 *
 * @param array  $record The collection's record.
 * @param string $lang   "el" or "en".
 * @return array<int, array> The product records.
 */
function afoideli_shadecoll_products( $record, $lang ) {
	$products = array();
	$seen     = array();
	foreach ( array_slice( afoideli_family_posts( 'afd_product', '_afd_collection', (string) $record['id'], $lang ), 0, AFOIDELI_SHADECOLL_PRODUCTS ) as $post_id ) {
		$uid = get_post_meta( $post_id, '_afd_uid', true );
		if ( ! is_string( $uid ) || isset( $seen[ $uid ] ) ) {
			continue;
		}
		$seen[ $uid ] = true;
		$product      = afoideli_record( 'product', $uid );
		if ( is_array( $product ) && ( $product['collection'] ?? null ) === $record['id'] ) {
			$products[] = $product;
		}
	}
	usort(
		$products,
		static function ( $a, $b ) {
			return ( $a['order'] ?? PHP_INT_MAX ) <=> ( $b['order'] ?? PHP_INT_MAX ) ?: strnatcasecmp( (string) $a['name'], (string) $b['name'] ) ?: strcmp( (string) $a['id'], (string) $b['id'] );
		}
	);
	return $products;
}

/**
 * A picture of the collection by its slot ("card", "hero", "wide" or a position of `media.gallery`), as the page prints
 * it, with its caption and credit; null when the slot holds no picture with a file.
 *
 * @param array      $record The collection's record.
 * @param string|int $slot   The slot.
 * @param string     $lang   "el" or "en".
 * @return array|null
 */
function afoideli_shadecoll_slot( $record, $slot, $lang ) {
	$media   = is_array( $record['media'] ?? null ) ? $record['media'] : array();
	$picture = is_int( $slot ) ? ( $media['gallery'][ $slot ] ?? null ) : ( in_array( $slot, array( 'card', 'hero', 'wide' ), true ) ? ( $media[ $slot ] ?? null ) : null );
	return afoideli_shadecoll_picture( $picture, $lang );
}

/**
 * A picture as the page prints it: address, size, alternative text, position, caption and credit; null without a file.
 *
 * @param mixed  $picture An ImageRef.
 * @param string $lang    "el" or "en".
 * @return array|null
 */
function afoideli_shadecoll_picture( $picture, $lang ) {
	$base = afoideli_family_picture( $picture, $lang );
	if ( null === $base ) {
		return null;
	}
	return array_merge(
		$base,
		array(
			'src'      => (string) $picture['src'],
			'position' => is_string( $picture['position'] ?? null ) && preg_match( '/^[0-9.]+% [0-9.]+%$/', $picture['position'] ) ? $picture['position'] : '',
			'caption'  => afoideli_family_text( $picture['caption'] ?? '', $lang ),
			'credit'   => is_string( $picture['credit'] ?? null ) ? trim( $picture['credit'] ) : '',
		)
	);
}

/**
 * Every documented colour of every product: the product in that finish, its own photograph, the setting Afoi Deli chose
 * for it (`finishSettings`), its swatch and its address.
 *
 * @param array  $record   The collection's record.
 * @param array  $products afoideli_shadecoll_products().
 * @param string $lang     "el" or "en".
 * @param string $prefix   "" or "/en".
 * @param array  $brand    afoideli_family_brand().
 * @param array  $taken    The pictures the page shows outside the opener, by file; added to.
 * @return array<int, array>
 */
function afoideli_shadecoll_choices( $record, $products, $lang, $prefix, $brand, &$taken ) {
	$settings = array();
	foreach ( is_array( $record['finishSettings'] ?? null ) ? $record['finishSettings'] : array() as $setting ) {
		if ( is_array( $setting ) && isset( $setting['product'], $setting['finish'], $setting['picture'] ) ) {
			$settings[ $setting['product'] . ' ' . $setting['finish'] ] = $setting['picture'];
		}
	}
	$several = count( $products ) > 1;
	$choices = array();
	foreach ( $products as $product ) {
		$gallery = is_array( $product['gallery'] ?? null ) ? $product['gallery'] : array();
		foreach ( is_array( $product['finishes'] ?? null ) ? $product['finishes'] : array() as $finish ) {
			if ( ! is_array( $finish ) || ! is_string( $finish['id'] ?? null ) || '' === $finish['id'] || ! empty( $finish['separate'] ) || 'documented' !== ( $finish['status'] ?? '' ) ) {
				continue;
			}
			$name    = afoideli_family_text( $finish['name'] ?? '', $lang );
			$name    = '' !== $name ? $name : $finish['id'];
			$module  = is_int( $finish['image'] ?? null ) ? afoideli_shadecoll_picture( $gallery[ $finish['image'] ] ?? null, $lang ) : null;
			$key     = $product['id'] . ' ' . $finish['id'];
			$setting = isset( $settings[ $key ] ) ? afoideli_shadecoll_slot( $record, $settings[ $key ], $lang ) : null;
			if ( null !== $setting ) {
				$taken[ $setting['src'] ] = true;
			}
			$href      = $prefix . '/products/' . $product['slug'] . '/?' . http_build_query( array( 'fin' => $finish['id'] ), '', '&', PHP_QUERY_RFC3986 );
			$choices[] = array(
				'product'      => (string) $product['id'],
				'product_name' => (string) $product['name'],
				'finish'       => $finish['id'],
				'finish_name'  => $name,
				'label'        => $several ? $product['name'] . ' · ' . $name : $name,
				'title'        => $product['name'] . ' ' . $name,
				'swatch'       => afoideli_family_media( $finish['swatch'] ?? null ),
				'module'       => $module,
				'setting'      => $setting,
				'href'         => $href,
				// The address a save and a request name, without the final slash, as the request band resolves it (D-195).
				'enquiry'      => '/products/' . $product['slug'] . '?' . http_build_query( array( 'fin' => $finish['id'] ), '', '&', PHP_QUERY_RFC3986 ),
				'saved'        => $prefix . '/products/' . $product['slug'] . '?' . http_build_query( array( 'fin' => $finish['id'] ), '', '&', PHP_QUERY_RFC3986 ),
				'brand'        => $brand['name'],
				'save'         => 0,
			);
		}
	}
	return $choices;
}

/**
 * The pattern (`patterns`): its heading, its text and its pictures with a file; null when it has none.
 *
 * @param array  $record The collection's record.
 * @param string $lang   "el" or "en".
 * @param array  $taken  The pictures the page shows outside the opener; added to.
 * @return array|null
 */
function afoideli_shadecoll_pattern( $record, $lang, &$taken ) {
	$pattern = is_array( $record['patterns'] ?? null ) ? $record['patterns'] : null;
	if ( null === $pattern ) {
		return null;
	}
	$pictures = array();
	foreach ( is_array( $pattern['pictures'] ?? null ) ? $pattern['pictures'] : array() as $slot ) {
		$picture = 'hero' === $slot ? null : afoideli_shadecoll_slot( $record, $slot, $lang );
		if ( null !== $picture ) {
			$pictures[]               = $picture;
			$taken[ $picture['src'] ] = true;
		}
	}
	$title = afoideli_family_text( $pattern['title'] ?? '', $lang );
	if ( array() === $pictures || '' === $title ) {
		return null;
	}
	return array(
		'title'    => $title,
		'body'     => afoideli_family_text( $pattern['body'] ?? '', $lang ),
		'pictures' => $pictures,
	);
}

/**
 * The opener's photographs: the hero, the wide photograph, the portraits and the gallery, without those the range or
 * the pattern shows and without a file shown already; the card when nothing else remains.
 *
 * @param array  $record The collection's record.
 * @param string $lang   "el" or "en".
 * @param array  $taken  The pictures the page shows outside the opener.
 * @return array<int, array>
 */
function afoideli_shadecoll_gallery( $record, $lang, $taken ) {
	$media    = is_array( $record['media'] ?? null ) ? $record['media'] : array();
	$pictures = array( $media['hero'] ?? null, $media['wide'] ?? null );
	foreach ( array( 'portraits', 'gallery' ) as $slot ) {
		foreach ( is_array( $media[ $slot ] ?? null ) ? $media[ $slot ] : array() as $picture ) {
			$pictures[] = $picture;
		}
	}
	$gallery = array();
	$seen    = $taken;
	foreach ( $pictures as $picture ) {
		$shown = afoideli_shadecoll_picture( $picture, $lang );
		if ( null === $shown || isset( $seen[ $shown['src'] ] ) ) {
			continue;
		}
		$seen[ $shown['src'] ] = true;
		$gallery[]             = $shown;
	}
	if ( array() === $gallery ) {
		$card = afoideli_shadecoll_picture( $media['card'] ?? null, $lang );
		if ( null !== $card ) {
			$gallery[] = $card;
		}
	}
	return $gallery;
}

/**
 * A product's key fact whose English label is one of these; null when it has none.
 *
 * @param array    $product A product record.
 * @param string[] $names   English labels.
 * @param string   $lang    "el" or "en".
 * @return string|null The value in the language.
 */
function afoideli_shadecoll_key_fact( $product, $names, $lang ) {
	foreach ( is_array( $product['keyFacts'] ?? null ) ? $product['keyFacts'] : array() as $fact ) {
		if ( is_array( $fact ) && in_array( afoideli_family_text( $fact['label'] ?? '', 'en' ), $names, true ) ) {
			$value = trim( afoideli_family_text( $fact['value'] ?? '', $lang ) );
			if ( '' !== $value ) {
				return $value;
			}
		}
	}
	return null;
}

/**
 * The opener's facts line: the modules' nominal size and their use, each where every module states the same, as printed
 * (a closing full stop left out).
 *
 * @param array  $products afoideli_shadecoll_products().
 * @param string $lang     "el" or "en".
 * @return string[]
 */
function afoideli_shadecoll_lead( $products, $lang ) {
	$lead = array();
	foreach ( array( array( 'Nominal size', 'Nominal sizes', 'Size' ), array( 'Use' ) ) as $names ) {
		$values = array();
		foreach ( $products as $product ) {
			$values[ (string) afoideli_shadecoll_key_fact( $product, $names, $lang ) ] = true;
		}
		$value = 1 === count( $values ) ? (string) array_key_first( $values ) : '';
		if ( '' !== $value ) {
			$lead[] = rtrim( $value, '.' );
		}
	}
	return $lead;
}

/**
 * The range's heading from its counts: «Ένα στοιχείο, τρία χρώματα» / "One module, three colours", the numbers one to
 * ten as words, larger as figures.
 *
 * @param int   $modules The products.
 * @param int   $colours The documented colours of all of them.
 * @param array $labels  afoideli_shadecoll_labels().
 * @return string
 */
function afoideli_shadecoll_heading( $modules, $colours, $labels ) {
	$range = $labels['range'];
	$say   = static function ( $count, $nouns ) use ( $range ) {
		return ( $range['words'][ $count ] ?? (string) $count ) . ' ' . $nouns[ 1 === $count ? 0 : 1 ];
	};
	$line = $say( $modules, $range['one'] ) . ', ' . $say( $colours, $range['other'] );
	return mb_strtoupper( mb_substr( $line, 0, 1 ) ) . mb_substr( $line, 1 );
}

/**
 * The technical section's facts: each product's key facts, then the collection's, a value already shown left out. One
 * product: one list under «Το στοιχείο»; several: one list per product, by its name, then the collection's.
 *
 * @param array  $record   The collection's record.
 * @param array  $products afoideli_shadecoll_products().
 * @param string $lang     "el" or "en".
 * @param array  $labels   afoideli_shadecoll_labels().
 * @return array<int, array{title: string, facts: array<int, array{label: string, value: string}>}>
 */
function afoideli_shadecoll_specs( $record, $products, $lang, $labels ) {
	$shown  = array();
	$blocks = array();
	$facts  = static function ( $list ) use ( $lang, &$shown ) {
		$out = array();
		foreach ( is_array( $list ) ? $list : array() as $fact ) {
			if ( ! is_array( $fact ) ) {
				continue;
			}
			$label = trim( afoideli_family_text( $fact['label'] ?? '', $lang ) );
			$value = trim( afoideli_family_text( $fact['value'] ?? '', $lang ) );
			$key   = afoideli_family_plain( $value );
			if ( '' === $label || '' === $value || isset( $shown[ $key ] ) ) {
				continue;
			}
			$shown[ $key ] = true;
			$out[]         = array(
				'label' => $label,
				'value' => $value,
			);
		}
		return $out;
	};
	foreach ( $products as $product ) {
		$blocks[] = array(
			'title' => count( $products ) > 1 ? (string) $product['name'] : $labels['module'],
			'facts' => $facts( $product['keyFacts'] ?? array() ),
		);
	}
	$own = $facts( $record['keyFacts'] ?? array() );
	if ( 1 === count( $blocks ) ) {
		$blocks[0]['facts'] = array_merge( $blocks[0]['facts'], $own );
	} elseif ( array() !== $own ) {
		$blocks[] = array(
			'title' => $labels['collection'],
			'facts' => $own,
		);
	}
	return array_values(
		array_filter(
			$blocks,
			static function ( $block ) {
				return array() !== $block['facts'];
			}
		)
	);
}

/**
 * The maker's packing table (`packing`): its source, its columns and its rows of printed cells; null when it has none.
 *
 * @param array  $record The collection's record.
 * @param string $lang   "el" or "en".
 * @return array|null { source, columns: { key, label }[], rows: string[][] }
 */
function afoideli_shadecoll_packing( $record, $lang ) {
	$table = is_array( $record['packing'] ?? null ) ? $record['packing'] : null;
	if ( null === $table || array() === (array) ( $table['rows'] ?? array() ) ) {
		return null;
	}
	$columns = array();
	foreach ( (array) ( $table['columns'] ?? array() ) as $column ) {
		if ( is_array( $column ) && is_string( $column['key'] ?? null ) ) {
			$columns[] = array(
				'key'   => $column['key'],
				'label' => afoideli_family_text( $column['label'] ?? '', $lang ),
			);
		}
	}
	$rows = array();
	foreach ( (array) $table['rows'] as $row ) {
		$cells = array();
		foreach ( $columns as $column ) {
			$cells[] = afoideli_family_text( $row['cells'][ $column['key'] ] ?? '', $lang );
		}
		$rows[] = $cells;
	}
	return array(
		'source'  => afoideli_family_text( $table['source'] ?? '', $lang ),
		'columns' => $columns,
		'rows'    => $rows,
	);
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * The page's head (afoideli_family_head()): the title and the description of the tile collection's rule, the opener's
 * first picture preloaded in its slot's sizes, and the structured data.
 *
 * @param array $model afoideli_shadecoll_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_shadecoll_head( $model, $frame ) {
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
	$el    = '/collections/' . $record['slug'];
	$first = $model['gallery'][0] ?? null;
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
			'preload'       => null !== $first ? $first['url'] : null,
			'preload_width' => null !== $first ? $first['width'] : 0,
			'preload_sizes' => afoideli_shadecoll_sizes()['gallery'],
			'priority'      => true,
			'hidden'        => ! afoideli_family_published( $record ),
			'ld'            => static function ( $description, $canonical, $picture ) use ( $model ) {
				return afoideli_shadecoll_structured_data( $model, $description, $canonical, $picture );
			},
		)
	);
}

/**
 * The structured data: the collection page's CollectionPage and BreadcrumbList, and an ItemList of the modules the page
 * links to, each by its name and its page. Nothing sold: no Product, Offer, price, availability, rating, GTIN or code.
 *
 * @param array      $model       afoideli_shadecoll_model().
 * @param string     $description The page's description.
 * @param string     $canonical   The page's address.
 * @param array|null $picture     The social picture.
 * @return array
 */
function afoideli_shadecoll_structured_data( $model, $description, $canonical, $picture ) {
	$ld = afoideli_family_collection_ld( $model, $description, $canonical, $picture );
	if ( array() === $model['products'] ) {
		return $ld;
	}
	$ld['@graph'][0]['mainEntity'] = array( '@id' => $canonical . '#models' );
	$ld['@graph'][]                = array(
		'@type'           => 'ItemList',
		'@id'             => $canonical . '#models',
		'name'            => $model['labels']['models'],
		'numberOfItems'   => count( $model['products'] ),
		'itemListElement' => afoideli_family_list_items( $model['products'], 0 ),
	);
	return $ld;
}

// ------------------------------------------------------------------------------------------------- the request band

/**
 * What a request names when it comes from this family (inc/enquiry/site.php asks it, D-195): a shading collection's
 * page, a file of it (?doc=<key>), a product of it, and a product in one of its documented finishes (?fin=<finish id>).
 * The words are the email's, in Greek: «Mutina Emisferi», «Mutina Emisferi · Emisferi · Light Blue». Any other query
 * names nothing; nothing is repaired.
 *
 * @param string      $greek   The Greek path, without query.
 * @param string|null $query   The query as it came, without "?"; null for none.
 * @param bool        $english Whether the address was the English one.
 * @return array|false|null { key, label }; false when the path is this family's and the query names nothing; null when
 *                          the path is not this family's.
 */
function afoideli_shadecoll_enquiry_resolve( $greek, $query, $english ) {
	if ( ! is_string( $greek ) || ! preg_match( '#^/(collections|products)/([a-z0-9][a-z0-9-]*)$#', $greek, $match ) ) {
		return null;
	}
	$lang  = $english ? 'en' : 'el';
	$asked = array();
	if ( null !== $query ) {
		foreach ( explode( '&', $query ) as $pair ) {
			$parts = explode( '=', $pair, 2 );
			$key   = urldecode( $parts[0] );
			if ( '' === $key || isset( $asked[ $key ] ) || ! isset( $parts[1] ) ) {
				return false;
			}
			$asked[ $key ] = urldecode( $parts[1] );
		}
	}

	if ( 'collections' === $match[1] ) {
		$hit = afoideli_shadecoll_route(
			array(
				'key'  => $greek,
				'lang' => $lang,
			)
		);
		if ( null === $hit ) {
			return null;
		}
		$record = $hit['record'];
		$title  = afoideli_shadecoll_title( $record );
		if ( array() === $asked ) {
			return array(
				'key'   => $greek,
				'label' => $title,
			);
		}
		if ( array( 'doc' ) === array_keys( $asked ) && '' !== $asked['doc'] ) {
			foreach ( (array) ( $record['downloads'] ?? array() ) as $file ) {
				if ( is_array( $file ) && afoideli_family_file_key( $file ) === $asked['doc'] ) {
					$type = is_string( $file['type'] ?? null ) && '' !== $file['type'] ? ' (' . $file['type'] . ')' : '';
					return array(
						'key'   => $greek . '?' . http_build_query( array( 'doc' => $asked['doc'] ), '', '&', PHP_QUERY_RFC3986 ),
						'label' => $title . ' · ' . afoideli_family_text( $file['label'] ?? '', 'el' ) . $type,
					);
				}
			}
		}
		return false;
	}

	$found = afoideli_shadecoll_product( $match[2], $lang );
	if ( null === $found ) {
		return null;
	}
	list( $product, $record ) = $found;
	$title                    = afoideli_shadecoll_title( $record );
	if ( array() === $asked ) {
		return array(
			'key'   => $greek,
			'label' => $title . ' · ' . $product['name'],
		);
	}
	if ( array( 'fin' ) !== array_keys( $asked ) ) {
		return false;
	}
	foreach ( is_array( $product['finishes'] ?? null ) ? $product['finishes'] : array() as $finish ) {
		if ( is_array( $finish ) && ( $finish['id'] ?? null ) === $asked['fin'] && empty( $finish['separate'] ) && 'documented' === ( $finish['status'] ?? '' ) ) {
			return array(
				'key'   => $greek . '?' . http_build_query( array( 'fin' => $asked['fin'] ), '', '&', PHP_QUERY_RFC3986 ),
				'label' => $title . ' · ' . $product['name'] . ' · ' . afoideli_family_text( $finish['name'] ?? '', 'el' ),
			);
		}
	}
	return false;
}

/**
 * «Mutina Emisferi»: the maker's name and the collection's, as the email names a page.
 *
 * @param array $record A collection record.
 * @return string
 */
function afoideli_shadecoll_title( $record ) {
	$brand = afoideli_record( 'brand', (string) $record['brand'] );
	return trim( ( is_array( $brand ) && isset( $brand['name'] ) ? $brand['name'] . ' ' : '' ) . $record['name'] );
}

/**
 * The product a slug names, with its collection, when the product is published in the language and its collection is a
 * published shading collection of that language; null otherwise.
 *
 * @param string $slug A product's slug.
 * @param string $lang "el" or "en".
 * @return array|null [ product, collection ]
 */
function afoideli_shadecoll_product( $slug, $lang ) {
	if ( ! function_exists( 'afoideli_record' ) || ! post_type_exists( 'afd_product' ) ) {
		return null;
	}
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
	$uid     = get_post_meta( (int) $posts[0], '_afd_uid', true );
	$product = is_string( $uid ) && '' !== $uid ? afoideli_record( 'product', $uid ) : null;
	if ( ! is_array( $product ) || $slug !== ( $product['slug'] ?? null ) || array() === afoideli_family_posts( 'afd_product', '_afd_uid', $uid, $lang ) ) {
		return null;
	}
	$record = afoideli_record( 'collection', (string) ( $product['collection'] ?? '' ) );
	if ( ! afoideli_shadecoll_is_family( $record ) ) {
		return null;
	}
	$hit = afoideli_shadecoll_route(
		array(
			'key'  => '/collections/' . $record['slug'],
			'lang' => $lang,
		)
	);
	return null !== $hit ? array( $product, $record ) : null;
}

// ------------------------------------------------------------------------------------------------- Add to board

/**
 * Whether this page is a shading collection that offers «Στο moodboard»: the Moodboards build of the language exists.
 * The action asks the Moodboards selection route (D-160) for the chosen product in the chosen finish; the store and the
 * route's settings are given here, so nothing of the Moodboards lock changes (as D-182 did for the tap collection).
 *
 * @param array|null $record The page record.
 * @return bool
 */
function afoideli_shadecoll_board_here( $record = null ) {
	$record = null === $record ? afoideli_page() : $record;
	return is_array( $record ) && AFOIDELI_SHADECOLL_FAMILY === ( $record['family'] ?? null ) && function_exists( 'afoideli_moodboards_build' ) && function_exists( 'afoideli_mbpage_add_words' ) && afoideli_moodboards_build( (string) ( $record['lang'] ?? 'el' ) ) > 0;
}

/**
 * The boards' storage on those pages, after the family's own script.
 *
 * @param string[]   $files  The page's scripts.
 * @param array|null $record The page record.
 * @return string[]
 */
function afoideli_shadecoll_board_scripts( $files, $record ) {
	if ( afoideli_shadecoll_board_here( $record ) ) {
		$files[] = 'assets/js/moodboards-store.js';
	}
	return $files;
}
add_filter( 'afoideli_page_scripts', 'afoideli_shadecoll_board_scripts', 30, 2 );

/**
 * What the action reads: the Moodboards words, the route, the build, the board's address.
 *
 * @param array $config The config.
 * @return array
 */
function afoideli_shadecoll_board_config( $config ) {
	if ( afoideli_shadecoll_board_here() ) {
		$lang                 = afoideli_lang();
		$config['moodboards'] = array(
			'lang'  => $lang,
			'build' => afoideli_moodboards_build( $lang ),
			'route' => rest_url( 'afd/v1/moodboards/selection' ),
			'board' => afoideli_url( ( 'en' === $lang ? '/en' : '' ) . '/moodboards' ),
			'words' => afoideli_mbpage_add_words( $lang ),
		);
	}
	return $config;
}
add_filter( 'afoideli_config', 'afoideli_shadecoll_board_config' );
