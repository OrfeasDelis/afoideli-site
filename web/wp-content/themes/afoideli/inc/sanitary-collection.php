<?php
/**
 * The sanitary collection page (docs/design/pages/SANITARY_COLLECTION.md, docs/locks/sanitary-collection.md, D-109,
 * D-222): /collections/<slug> and /en/collections/<slug> of a collection of the `sanitary` category, built by the theme
 * from its record and printed by views/pack-page.php like a page of the pack, in the frame of the language's /__frame.
 * The look is the owner's reference of 24 December 2026, shared with the category and the product
 * (inc/sanitary-shared.php): the collection's own photographs, one toolbar, its products, then a few words on it.
 *
 * What the page reads (D-103): the collection's own record, for its words and photographs; its products and their
 * choices from the listing tables that the import prepared with the family's mapping (the plugin's
 * inc/listing/families/sanitary-collection.php), one bounded slice; and the request band's two showrooms. No product
 * record is read. Each later selection or batch is asked of the plugin's route by the page's script
 * (assets/js/sanitary-collection.js) and answered from the same tables, its cards printed here with the finish chosen.
 *
 * `main` is views/sanitary-collection.php, a product card views/sanitary-product-card.php, the request band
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

/** The fixtures' tabs, in the order the three sanitary pages show them; the complementary pieces' comes after. */
const AFOIDELI_SANCOL_TABS = array( 'wc', 'bidet', 'basin', 'bath' );

/** How many samples of a broad colour a card shows. */
const AFOIDELI_SANCOL_DOTS = 4;

/**
 * The page's words, over those the three pages share (afoideli_sanware_labels()). A word the page shows from a record
 * is the record's.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_sancol_labels( $lang ) {
	$el = array(
		'kinds'       => 'Είδος',
		'types'       => 'Τύπος εγκατάστασης',
		'code'        => 'Κωδικός προϊόντος',
		'single'      => 'προϊόν',
		'plural'      => 'προϊόντα',
		'request'     => 'κατόπιν αιτήματος',
		'in_context'  => 'Η συλλογή %s',
		'products'    => 'Προϊόντα',
		'page'        => 'σελίδα %d',
		'business'    => 'Αφοί Δελή',
		'missing_bas' => 'Επιλέξτε φινίρισμα νιπτήρα',
		'missing_cab' => 'Επιλέξτε φινίρισμα επίπλου',
		'missing_tow' => 'Επιλέξτε φινίρισμα πετσετοκρεμάστρας',
	);
	$en = array(
		'kinds'       => 'Fixture',
		'types'       => 'Installation type',
		'code'        => 'Product code',
		'single'      => 'product',
		'plural'      => 'products',
		'request'     => 'on request',
		'in_context'  => '%s in context',
		'products'    => 'Products',
		'page'        => 'page %d',
		'business'    => 'Afoi Deli',
		'missing_bas' => 'Choose washbasin finish',
		'missing_cab' => 'Choose cabinet finish',
		'missing_tow' => 'Choose towel rail finish',
	);
	return array_merge( afoideli_sanware_labels( $lang ), 'en' === $lang ? $en : $el );
}

/**
 * The installations in full, as the filters and the chips name them away from their fixture's tab. The keys are the
 * mapping's.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_sancol_types( $lang ) {
	return 'en' === $lang ? array(
		'wc-floor'        => 'Floor-standing WC',
		'wc-wall'         => 'Wall-hung WC',
		'wc-back'         => 'Back-to-wall WC',
		'basin-furniture' => 'Washbasin with cabinet',
		'basin-floor'     => 'Floor-standing washbasin',
		'basin-wall'      => 'Wall-hung washbasin',
		'basin-top'       => 'Countertop washbasin',
		'basin-under'     => 'Undermount washbasin',
		'basin-semi'      => 'Semi-recessed washbasin',
		'bidet-wall'      => 'Wall-hung bidet',
		'bidet-floor'     => 'Floor-standing bidet',
		'bidet-back'      => 'Back-to-wall bidet',
		'bath-built'      => 'Built-in bathtub',
		'bath-free'       => 'Freestanding bathtub',
	) : array(
		'wc-floor'        => 'Επιδαπέδια λεκάνη',
		'wc-wall'         => 'Κρεμαστή λεκάνη',
		'wc-back'         => 'Λεκάνη σε επαφή με τον τοίχο',
		'basin-furniture' => 'Νιπτήρας με έπιπλο',
		'basin-floor'     => 'Επιδαπέδιος νιπτήρας',
		'basin-wall'      => 'Κρεμαστός νιπτήρας',
		'basin-top'       => 'Επικαθήμενος νιπτήρας',
		'basin-under'     => 'Υποκαθήμενος νιπτήρας',
		'basin-semi'      => 'Ημιένθετος νιπτήρας',
		'bidet-wall'      => 'Κρεμαστό μπιντέ',
		'bidet-floor'     => 'Επιδαπέδιο μπιντέ',
		'bidet-back'      => 'Μπιντέ σε επαφή με τον τοίχο',
		'bath-built'      => 'Εντοιχιζόμενη μπανιέρα',
		'bath-free'       => 'Ελεύθερη μπανιέρα',
	);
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
		'after'   => 'sanitary',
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
	$over = false;
	$page = afoideli_family_page(
		AFOIDELI_SANCOL_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit, &$over ) {
			$model = afoideli_sancol_model( $hit, $lang );
			$over  = array() !== $model['gallery'];
			return array(
				'main'    => afoideli_family_view( 'sanitary-collection', array( 'afoideli_sancol' => $model ) ),
				'head'    => afoideli_sancol_head( $model, $frame ),
				'islands' => (object) $model['islands'],
				'query'   => '',
			);
		}
	);
	return $over ? afoideli_sanware_over( $page ) : $page;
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
 * A card's two lines (D-222): the short name (its collection's, or the model's of its own) and what it is. Where the
 * collection's types tell its products apart the type says it; else the product's name does, taken apart: «Teseo 75 With
 * Wall-Mounted Cabinet» is Teseo 75, with wall-mounted cabinet, and «APP gosilent wall-hung wc» is APP. A name
 * without the collection's or a model's (Enjoy's «Wall-hung toilet») is itself what the piece is.
 *
 * @param array  $card A card of afoideli_listing_slice().
 * @param string $lang "el" or "en".
 * @return array{0: string, 1: string}
 */
function afoideli_sancol_names( $card, $lang ) {
	$set  = (string) $card['set_name'];
	$name = (string) $card['name'];
	$type = (string) $card['type'];
	if ( $card['line'] !== $name && '' !== $type ) {
		return array( $set, $type );
	}
	$title = afoideli_sanitary_card_title( $name, $type, $set, $lang );
	if ( str_contains( $title, ' · ' ) ) {
		return explode( ' · ', $title, 2 );
	}
	if ( $title !== $name ) {
		return array( $set, $title );
	}
	$rest = '' !== $set && str_starts_with( $name, $set . ' ' ) ? substr( $name, strlen( $set ) + 1 ) : '';
	if ( preg_match( '/^(?:(\d+) )?(\D.*)$/u', $rest, $match ) ) {
		return array( trim( $set . ' ' . $match[1] ), mb_strtoupper( mb_substr( $match[2], 0, 1 ) ) . mb_substr( $match[2], 1 ) );
	}
	// The maker's model in capitals, then a description that is not.
	if ( '' === $rest && preg_match( '/^(\p{Lu}[\p{Lu}\d]+(?: (?:[\p{Lu}\d]+|\/)(?= ))*) (\p{Ll}.*)$/u', $name, $match ) ) {
		return array( $match[1], mb_strtoupper( mb_substr( $match[2], 0, 1 ) ) . mb_substr( $match[2], 1 ) );
	}
	return '' === $rest ? array( $set, $name ) : array( $name, $type );
}

/**
 * The finishes a selection asks of each card: the exact sample; else the family of colour; else the finish whose own
 * code was typed. Words and samples come from the page's finish choices, one query for a whole answer.
 *
 * @param array  $filters Group → choice ids, as the route made them safe.
 * @param string $term    The typed code's key.
 * @param string $uid     The collection.
 * @param string $lang    "el" or "en".
 * @return array { finish, tone, term, words: choice id → { name, sample, part } }.
 */
function afoideli_sancol_pick( $filters, $term, $uid, $lang ) {
	$pick = array(
		'finish' => (int) ( $filters['finish'][0] ?? 0 ),
		'tone'   => '',
		'term'   => (string) $term,
		'words'  => array(),
	);
	foreach ( isset( $filters['tone'][0] ) ? array_keys( AFOIDELI_LISTING_COLOURS ) : array() as $tone ) {
		if ( (int) $filters['tone'][0] === afoideli_listing_choice_id( AFOIDELI_SANCOL_FAMILY, $lang, 'tone', $tone ) ) {
			$pick['tone'] = $tone;
		}
	}
	// A choice's group is its material's word, which says the part.
	$parts = array();
	foreach ( afoideli_lscol_words()['materials'] as $material => $word ) {
		$parts[ $word[ $lang ] ] = AFOIDELI_SANPROD_KEYS[ afoideli_sanprod_part_of( $material ) ];
	}
	$list = 0 !== $pick['finish'] || '' !== $pick['tone'] || '' !== $pick['term'] ? afoideli_listing_list( AFOIDELI_SANCOL_FAMILY, $lang, $uid ) : null;
	foreach ( null === $list ? array() : afoideli_listing_all_choices( afoideli_family_definition( AFOIDELI_SANCOL_FAMILY ), $list, 'finish', 200 ) as $choice ) {
		$pick['words'][ $choice['id'] ] = array(
			'name'   => $choice['text'],
			'sample' => '' !== $choice['sample'] ? afoideli_family_media( $choice['sample'] ) : '',
			'part'   => $parts[ $choice['group'] ] ?? 'bas',
		);
	}
	return $pick;
}

/**
 * Some product cards of the listing tables made ready to print (views/sanitary-product-card.php): each with its address,
 * its whole photograph and its two lines; and, where a finish is chosen, its sample, its name, its own photograph where
 * the record ties one, the address that opens the product on it, and what the plus saves. A finish is taken to its own
 * part: a piece of several parts opens with the others undecided (`sel=part`).
 *
 * @param array  $cards  Cards of afoideli_listing_slice().
 * @param string $lang   "el" or "en".
 * @param array  $labels afoideli_sancol_labels().
 * @param array  $pick   afoideli_sancol_pick(), or [] where nothing is chosen.
 * @return array
 */
function afoideli_sancol_dress( $cards, $lang, $labels, $pick = array() ) {
	$prefix = 'en' === $lang ? '/en' : '';
	foreach ( $cards as $at => $card ) {
		list( $name, $type ) = afoideli_sancol_names( $card, $lang );
		$path    = $prefix . '/products/' . $card['slug'];
		$picture = is_array( $card['picture'] ?? null ) ? $card['picture'] : array();
		$picture = array(
			'url'    => afoideli_family_media( $picture['src'] ?? null ),
			'width'  => (int) ( $picture['width'] ?? 0 ),
			'height' => (int) ( $picture['height'] ?? 0 ),
			'alt'    => (string) ( $picture['alt'] ?? '' ),
		);
		$item    = array(
			'id'    => (string) $card['id'],
			'kind'  => 'model',
			'name'  => (string) $card['name'],
			'brand' => (string) ( $card['brand']['name'] ?? '' ),
			'href'  => $path,
			'image' => $picture['url'],
		);

		// The finishes of this piece that the selection means.
		$refs = (array) ( $card['refs'] ?? array() );
		$hits = array();
		if ( ! empty( $pick['finish'] ) ) {
			$hits = array( $pick['finish'] );
		} elseif ( ! empty( $pick['tone'] ) ) {
			$hits = (array) ( ( (array) ( $card['tones'] ?? array() ) )[ $pick['tone'] ] ?? array() );
		} elseif ( ! empty( $pick['term'] ) ) {
			$hits = array_keys( array_filter( $refs, static fn( $ref ) => afoideli_lscol_code_key( (string) $ref ) === $pick['term'] ) );
			$hits = 1 === count( $hits ) ? $hits : array();
		}
		$hits  = array_values( array_filter( $hits, static fn( $hit ) => isset( $pick['words'][ (int) $hit ] ) ) );
		$picks = array();
		foreach ( array_slice( $hits, 0, AFOIDELI_SANCOL_DOTS ) as $hit ) {
			$picks[] = array(
				'name'   => 1 === count( $hits ) ? $pick['words'][ (int) $hit ]['name'] : '',
				'sample' => $pick['words'][ (int) $hit ]['sample'],
			);
		}
		if ( 1 === count( $hits ) ) {
			$hit     = (string) $hits[0];
			$photo   = ( (array) ( $card['photos'] ?? array() ) )[ $hit ] ?? null;
			$finish  = (string) ( ( (array) ( $card['choices'] ?? array() ) )[ $hit ] ?? '' );
			$parts   = array_values( array_intersect_key( AFOIDELI_SANPROD_KEYS, array_flip( array_map( 'afoideli_sanprod_part_of', (array) ( $card['materials'] ?? array() ) ) ) ) );
			$part    = $pick['words'][ $hits[0] ]['part'];
			$pending = array_values( array_diff( $parts, array( $part ) ) );
			$tied    = is_array( $photo ) && '' !== (string) ( $photo[0] ?? '' );
			if ( $tied ) {
				$picture = array(
					'url'    => afoideli_family_media( (string) $photo[0] ),
					'width'  => (int) ( $photo[1] ?? 0 ),
					'height' => (int) ( $photo[2] ?? 0 ),
					'alt'    => (string) ( $photo[3] ?? '' ),
				);
			}
			if ( '' !== $finish && in_array( $part, $parts, true ) ) {
				$path .= '?' . ( array() === $pending ? 'fin=' . $finish : $part . '=' . $finish . '&sel=part' );
				$words = array( (string) ( $refs[ $hit ] ?? ( $card['code'] ?? '' ) ), $picks[0]['name'] );
				foreach ( $pending as $key ) {
					$words[] = $labels[ 'missing_' . $key ];
				}
				$item['id']   .= ( array() === $pending ? '-' : '-part-' . $part . '-' ) . $finish;
				$item['kind']  = 'selection';
				$item['href']  = $path;
				$item['sel']   = implode( ' · ', array_filter( $words, 'strlen' ) );
				$item['image'] = array() === $pending && $tied ? $picture['url'] : ( '' !== $picks[0]['sample'] ? $picks[0]['sample'] : $item['image'] );
			}
		}
		$save         = array( 'item' => $item );
		if ( 'selection' === $item['kind'] && '' !== $picks[0]['sample'] ) {
			$save['swatches'] = array(
				array(
					'name' => $picks[0]['name'],
					'src'  => $picks[0]['sample'],
				),
			);
		}
		$cards[ $at ] = array(
			'id'      => (string) $card['id'],
			'path'    => $path,
			'brand'   => $item['brand'],
			'name'    => $name,
			'type'    => $type,
			'line'    => trim( $name . ' ' . $type ),
			'picture' => $picture,
			'contain' => true,
			'picks'   => $picks,
			'data'    => array( 'save' => (string) wp_json_encode( $save, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ),
		);
	}
	return $cards;
}

/**
 * The plugin's filter afoideli_listing_cards_html: the cards the page's script asks for after the first HTML (a
 * selection, the next batch), printed by the shared card.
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
	$lang   = 'en' === ( $args['lang'] ?? '' ) ? 'en' : 'el';
	$labels = afoideli_sancol_labels( $lang );
	$pick   = afoideli_sancol_pick( (array) ( $args['filters'] ?? array() ), (string) ( $args['term'] ?? '' ), (string) ( $args['sub'] ?? '' ), $lang );
	ob_start();
	foreach ( afoideli_sancol_dress( $cards, $lang, $labels, $pick ) as $card ) {
		afoideli_sanware_print_product( $card, $labels );
	}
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
 * What a list of the collection's facts adds to what the page has said: a line that only repeats its name, its maker or
 * its designer is left out («Design Karim Rashid», «App and AppLight»).
 *
 * @param string[] $facts The lines.
 * @param string[] $said  What the page says already.
 * @return string[]
 */
function afoideli_sancol_telling( $facts, $said ) {
	$words = static fn( $text ) => preg_split( '/[^\p{L}\p{N}]+/u', mb_strtolower( $text, 'UTF-8' ), -1, PREG_SPLIT_NO_EMPTY );
	$known = array_merge( $words( implode( ' ', $said ) ), array( 'design', 'designer', 'by', 'and', 'σχέδιο', 'σχεδιασμός', 'του', 'της', 'και' ) );
	return array_values( array_filter( $facts, static fn( $fact ) => array() !== array_diff( $words( $fact ), $known ) ) );
}

/**
 * Everything the template prints: the record's words and photographs, the page's tabs, installations and finish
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
	$cards = $total > 0 ? afoideli_sancol_dress( afoideli_listing_slice( $definition, $list, 'product', $offset, $batch ), $lang, $labels ) : array();

	// The tabs: each fixture the collection has a product of, then its complementary pieces; under them the installations
	// its products document. The mapping's choices, a count above none.
	$offered = array();
	foreach ( $total > 0 ? afoideli_listing_all_choices( $definition, $list, 'fit', 100 ) : array() as $choice ) {
		if ( $choice['n'] > 0 ) {
			$offered[ (int) $choice['id'] ] = $choice;
		}
	}
	$find  = static function ( $key ) use ( $offered, $lang ) {
		$id = afoideli_listing_choice_id( AFOIDELI_SANCOL_FAMILY, $lang, 'fit', $key );
		return isset( $offered[ $id ] ) ? array(
			'key'  => $key,
			'id'   => $id,
			'text' => $offered[ $id ]['text'],
		) : null;
	};
	$named = afoideli_sancol_types( $lang );
	$tabs  = array();
	$types = array();
	foreach ( AFOIDELI_SANCOL_TABS as $key ) {
		$tab = $find( $key );
		if ( null === $tab ) {
			continue;
		}
		$tabs[] = $tab;
		foreach ( (array) ( $definition['facets']['fit']['values'] ?? array() ) as $way ) {
			$entry = str_starts_with( (string) $way, $key . '-' ) ? $find( (string) $way ) : null;
			if ( null !== $entry ) {
				$types[] = array( 'text' => $named[ $way ] ?? $entry['text'] ) + $entry;
			}
		}
	}
	$extra = $find( 'extra' );
	if ( null !== $extra ) {
		$tabs[] = array( 'text' => $labels['extras'] ) + $extra;
	}

	// The families of colour its finishes hold, by the id the category's address names them with.
	$tones = array();
	$held  = array();
	foreach ( $total > 0 ? afoideli_listing_all_choices( $definition, $list, 'tone', 40 ) : array() as $choice ) {
		$held[ (int) $choice['id'] ] = $choice['text'];
	}
	foreach ( (array) ( $definition['facets']['tone']['values'] ?? array() ) as $key ) {
		$id = afoideli_listing_choice_id( AFOIDELI_SANCOL_FAMILY, $lang, 'tone', (string) $key );
		if ( isset( $held[ $id ] ) ) {
			$tones[ $key ] = array( $id, $held[ $id ] );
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
	$facts     = afoideli_sancol_telling( $facts, array( $name, $brand['name'], null === $designer ? '' : $designer['value'] ) );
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
		'offset'    => $offset,
		'brand'     => $brand,
		'summary'   => afoideli_family_text( $record['summary'] ?? '', $lang ),
		'intro'     => afoideli_family_text( $record['intro'] ?? '', $lang ),
		'designer'  => $designer,
		'facts'     => $facts,
		'documents' => $documents,
		'detail'    => afoideli_sancol_picture( $record['media']['card'] ?? null, $lang ),
		'crumbs'    => afoideli_tc_crumbs( $record, $lang, $prefix ),
		'back'      => array(
			'path' => $prefix . '/categories/' . AFOIDELI_SANCOL_CATEGORY,
			'text' => (string) afoideli_family_category_name( AFOIDELI_SANCOL_CATEGORY, $lang ),
		),
		'gallery'   => afoideli_sancol_gallery( $record, (array) ( $own['scenes'] ?? array() ), $lang, $labels ),
		'tabs'      => $tabs,
		'types'     => $types,
		'tones'     => $tones,
		'palette'   => array_values( $palette ),
		'cards'     => $cards,
		'total'     => $total,
		'next'      => $offset + count( $cards ) < $total ? afoideli_family_sequence_path( $path, 'collection', $number + 1 ) : '',
		'request'   => 'info',
		'listing'   => array(
			'url'   => rest_url( 'afd/v1/listing/' . AFOIDELI_SANCOL_FAMILY ),
			'build' => (int) $list['build'],
		),
	);

	$model['related'] = afoideli_browse_collections( $record, $lang, $model['brand'] );
	$model['band']    = afoideli_family_band( $model );
	$model['islands'] = array(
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
			'preload_sizes' => '100vw',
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
