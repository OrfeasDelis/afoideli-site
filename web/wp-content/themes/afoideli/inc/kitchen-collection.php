<?php
/**
 * The kitchen collection page family (docs/design/pages/KITCHEN_COLLECTION.md, D-196, D-230): every collection whose record
 * has `category: kitchens`, drawn from its record and its listing tables at /collections/<slug>/ and
 * /en/collections/<slug>/. The model's name, its maker and designer and Afoi Deli's introduction; its variations, each
 * told by its photograph, its layout and its two finishes, with a filter by layout; the model's selected materials; the
 * request band.
 *
 * It also holds what the kitchens' three pages share: their words, their drawings, the selected materials, a kitchen's
 * saved item and its name in an enquiry. The Kitchens page (inc/kitchen-category.php) and a variation's page
 * (inc/kitchen-product.php) build on it.
 *
 * It is built on the shared base (inc/family.php, D-115). The variations are read from the listing tables the import
 * prepares (the plugin's inc/listing/families/kitchen-collection.php): the page reads its own record and no product's
 * (D-103). One batch of variations per page; a longer collection continues at /collections/<slug>/page/<n>, linked
 * plainly. `main` is views/kitchen-collection.php; the request band is views/enquiry-band.php.
 *
 * Nothing here writes to the database. A template names no record: what differs between two pages comes from the
 * records.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it, and its lock's id. */
const AFOIDELI_KC_FAMILY = 'kitchen-collection';

// ------------------------------------------------------------------------------------------------- what the kitchens share

/**
 * The kitchens' interface words, from the proposal's wording table (#159). Content never comes from here.
 *
 * @param string $lang "el" or "en".
 * @return array<string, mixed>
 */
function afoideli_kc_labels( $lang ) {
	$el = array(
		'variations'  => 'Παραλλαγές',
		'materials'   => 'Ενδεικτικά υλικά',
		'layout'      => 'Διάταξη',
		'all'         => 'Όλες',
		'save'        => 'Λίστα',
		'saved'       => 'Στη λίστα',
		'study'       => 'Αφοί Δελή · Μελέτη κουζίνας',
		'plan_title'  => 'Έχετε ήδη κάτοψη;',
		'plan_text'   => 'Φέρτε τη μαζί σας στην έκθεση για να εξετάσουμε ποια διάταξη ταιριάζει στον χώρο σας.',
		'together'    => 'Να το δούμε μαζί;',
		'appointment' => 'Ζητήστε ραντεβού',
		'pending'     => 'Εικόνα σε αναμονή',
		'more'        => 'Περισσότερες παραλλαγές',
		'previous'    => 'Προηγούμενες παραλλαγές',
		'page'        => 'σελίδα %d',
		'business'    => 'Αφοί Δελή',
	);
	$en = array(
		'variations'  => 'Variations',
		'materials'   => 'Selected materials',
		'layout'      => 'Layout',
		'all'         => 'All',
		'save'        => 'Save',
		'saved'       => 'Saved',
		'study'       => 'Afoi Deli · Kitchen planning',
		'plan_title'  => 'Have a floor plan?',
		'plan_text'   => 'Bring it to the showroom and we’ll look at which layout works best for your space.',
		'together'    => 'Shall we look together?',
		'appointment' => 'Request an appointment',
		'pending'     => 'Image pending',
		'more'        => 'More variations',
		'previous'    => 'Earlier variations',
		'page'        => 'page %d',
		'business'    => 'Afoi Deli',
	);
	$labels            = 'en' === $lang ? $en : $el;
	$labels['pending'] = afoideli_word( $lang, 'ds.imagePending', $labels['pending'] );
	return $labels;
}

/**
 * The script the kitchens' pages share, before each one's own.
 *
 * @param string[]   $files  Paths such as "assets/js/collection.js".
 * @param array|null $record The page's record.
 * @return string[]
 */
function afoideli_kc_scripts( $files, $record ) {
	if ( is_array( $record ) && in_array( $record['family'] ?? '', array( AFOIDELI_KC_FAMILY, 'kitchen-category', 'kitchen-product' ), true ) ) {
		$files[] = 'assets/js/kitchens.js';
	}
	return $files;
}
add_filter( 'afoideli_page_scripts', 'afoideli_kc_scripts', 9, 2 );

/**
 * Where any page's saved list asks what its kitchens are called (the plugin's inc/kitchens.php).
 *
 * @param array $config The scripts' config.
 * @return array
 */
function afoideli_kc_config( $config ) {
	if ( function_exists( 'afoideli_kitchens_rest' ) ) {
		$config['kitchens'] = rest_url( 'afd/v1/kitchens' );
	}
	return $config;
}
add_filter( 'afoideli_config', 'afoideli_kc_config' );

/**
 * What each picture of the kitchens' pages asks for (D-121), from the proposal's grid.
 *
 * @return array<string, string>
 */
function afoideli_kc_sizes() {
	return array(
		'card'     => '(max-width: 760px) 92vw, 46vw',
		'material' => '(max-width: 760px) 45vw, 22vw',
	);
}

/**
 * A drawing of the kitchens' pages: an icon, or the plan of a layout, a symbol beside its word and never a drawing to
 * measure.
 *
 * @param string $name An icon's name, or a layout's.
 * @return string HTML.
 */
function afoideli_kc_icon( $name ) {
	$icons = array(
		'prev'   => 'M16 4l-8 8 8 8',
		'next'   => 'M8 4l8 8-8 8',
		'plus'   => 'M3 12h18M12 3v18',
		'check'  => 'M3 12l6 6L21 5',
		'close'  => 'M4 4l16 16M20 4L4 20',
		'expand' => 'M3 9V3h6M15 3h6v6M21 15v6h-6M9 21H3v-6',
	);
	$plans = array(
		'island' => 'M3 4H43V11H3Z M10 22H36V30H10Z M15 4V11M30 4V11M22 22V30',
		'linear' => 'M3 12H43V21H3Z M13 12V21M23 12V21M33 12V21',
		'corner' => 'M3 4H43V11H10V30H3Z M16 4V11M29 4V11M3 20H10',
		'u'      => 'M3 4H43V30H36V11H10V30H3Z M16 4V11M29 4V11M3 20H10M36 20H43',
	);
	if ( isset( $plans[ $name ] ) ) {
		return '<svg class="k-plan" aria-hidden="true" focusable="false" viewBox="0 0 46 34" fill="none" stroke="currentColor" stroke-width="1.4"><path d="' . $plans[ $name ] . '"/></svg>';
	}
	return isset( $icons[ $name ] ) ? '<svg aria-hidden="true" focusable="false" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.45"><path d="' . $icons[ $name ] . '"/></svg>' : '';
}

/**
 * An <img> of a picture of the store, with its widths, sizes, dimensions and alternative text; the pending frame where
 * there is none.
 *
 * @param array|null $picture url (or src), width, height, alt.
 * @param string     $sizes   The slot's sizes.
 * @param array      $with    `lazy` (true unless said), `alt` in place of the picture's, `position`, `pending`: the frame's words.
 * @return string HTML.
 */
function afoideli_kc_img( $picture, $sizes, $with = array() ) {
	$url = is_array( $picture ) ? (string) ( $picture['url'] ?? afoideli_family_media( $picture['src'] ?? '' ) ) : '';
	if ( '' === $url ) {
		return '<span class="ad-media--empty k-empty"><span class="ad-media__msg">' . esc_html( $with['pending'] ?? '' ) . '</span></span>';
	}
	$lazy  = $with['lazy'] ?? true;
	$width = (int) ( $picture['width'] ?? 0 );
	return '<img src="' . esc_url( $url ) . '"' . afoideli_family_srcset_attrs( $url, $width, $sizes, $lazy )
		. ( $width > 0 ? ' width="' . esc_attr( (string) $width ) . '" height="' . esc_attr( (string) (int) $picture['height'] ) . '"' : '' )
		. ' alt="' . esc_attr( (string) ( $with['alt'] ?? $picture['alt'] ?? '' ) ) . '" decoding="async"' . ( $lazy ? ' loading="lazy"' : ' fetchpriority="high"' )
		. ( ! empty( $with['position'] ) ? ' style="object-position:' . esc_attr( $with['position'] ) . '"' : '' ) . '>';
}

/**
 * The model's selected materials (D-230): the maker's doors shown close up (`doorDetails`), in the record's order, each its
 * photograph and its short name. One without a cleared photograph or a name is left out.
 *
 * @param array  $record A kitchen collection.
 * @param string $lang   "el" or "en".
 * @return array<int, array{id: string, name: string, picture: array}>
 */
function afoideli_kc_highlights( $record, $lang ) {
	$found = array();
	foreach ( is_array( $record['doorDetails'] ?? null ) ? $record['doorDetails'] : array() as $door ) {
		$picture = is_array( $door ) && 'cleared' === ( $door['image']['rights'] ?? '' ) ? afoideli_family_picture( $door['image'], $lang ) : null;
		$name    = is_array( $door ) ? afoideli_lkit_door( $door, $lang ) : '';
		if ( null !== $picture && '' !== $name ) {
			$found[] = array(
				'id'      => (string) $door['id'],
				'name'    => $name,
				'picture' => $picture,
			);
		}
	}
	return $found;
}

/**
 * The section of the selected materials, the same on the model's page and on every variation's; "" where there is none.
 *
 * @param array $highlights afoideli_kc_highlights().
 * @param array $labels     afoideli_kc_labels().
 * @return string HTML.
 */
function afoideli_kc_materials( $highlights, $labels ) {
	return array() === $highlights ? '' : afoideli_family_view(
		'kitchen-materials',
		array(
			'afoideli_km_items'  => $highlights,
			'afoideli_km_labels' => $labels,
		)
	);
}

/**
 * A variation's saved item: its stable id and its page, shown by its model and what tells it apart (D-230).
 *
 * @param array  $card  A variation's card of the listing tables.
 * @param string $path  Its page.
 * @param string $maker Its maker's name.
 * @return array SaveToggle's props.
 */
function afoideli_kc_save( $card, $path, $maker ) {
	$item = array(
		'id'    => (string) $card['id'],
		'kind'  => 'model',
		'name'  => (string) $card['model'],
		'brand' => $maker,
		'sel'   => (string) $card['setting'],
		'href'  => $path,
		'image' => isset( $card['picture']['src'] ) ? afoideli_family_media( $card['picture']['src'] ) : null,
	);
	return array( 'item' => array_filter( $item, static fn( $value ) => '' !== $value ) );
}

/**
 * The «+» of a variation: a mark, and beside it the words where the place has room for them.
 *
 * @param int    $index  Its place among the page's saved items.
 * @param string $name   The variation's whole name.
 * @param array  $labels afoideli_kc_labels().
 * @param string $lang   "el" or "en".
 * @return string HTML.
 */
function afoideli_kc_save_button( $index, $name, $labels, $lang ) {
	return '<button type="button" class="k-save k-js" aria-pressed="false" aria-label="' . esc_attr( afoideli_word( $lang, 'ds.save', 'en' === $lang ? 'Add to shortlist' : 'Προσθήκη στη λίστα επιλογών' ) . ': ' . $name ) . '" data-afd="SaveToggle" data-afd-i="' . esc_attr( (string) $index ) . '">'
		. afoideli_kc_icon( 'plus' ) . afoideli_kc_icon( 'check' ) . '<span class="k-off">' . esc_html( $labels['save'] ) . '</span><span class="k-kept">' . esc_html( $labels['saved'] ) . '</span></button>';
}

/**
 * The request band of a kitchens' page: information, or an appointment at a showroom, as the record offers them.
 *
 * @param array  $model  { lang, name, path } of afoideli_family_band().
 * @param array  $record The record whose `enquiry.types` are offered; none given, the two.
 * @return array
 */
function afoideli_kc_band( $model, $record = array() ) {
	$types         = array_values( array_intersect( array( 'info', 'showroom' ), (array) ( $record['enquiry']['types'] ?? array( 'info', 'showroom' ) ) ) );
	$types         = array() !== $types ? $types : array( 'info' );
	$band          = afoideli_family_band( $model + array( 'request' => $types[0] ) );
	$band['types'] = $types;
	$band['heading'] = afoideli_kc_labels( $model['lang'] )['together'];
	return $band;
}

/**
 * A layout an address asks for (`?layout=corner`), or "".
 *
 * @return string
 */
function afoideli_kc_asked() {
	$asked = afoideli_family_query( array( 'layout' ), false )['layout'][0] ?? '';
	return isset( AFOIDELI_KITCHEN_LAYOUTS[ $asked ] ) ? $asked : '';
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * Whether a collection record is drawn by this family (D-196): its `category` is `kitchens`.
 *
 * @param mixed $record A collection record.
 * @return bool
 */
function afoideli_kc_is_family( $record ) {
	return is_array( $record ) && defined( 'AFOIDELI_KITCHENS' ) && AFOIDELI_KITCHENS === ( $record['category'] ?? null );
}

/**
 * The page a request asks for, or null: /collections/<slug>, or /collections/<slug>/page/<n> (n from 2) for a later batch
 * of its variations; the slug names a kitchen collection published in the request's language. With `?layout=` a longer
 * collection's batches are of that layout. A collection whose tables hold no variation is drawn with none.
 *
 * @param array $request afoideli_current_request().
 * @return array|null { record, uid, list, langs, number, asked, total, scope, filters }.
 */
function afoideli_kc_route( $request ) {
	static $hits = array();
	if ( ! function_exists( 'afoideli_record' ) || ! post_type_exists( 'afd_collection' ) ) {
		return null;
	}
	if ( ! is_array( $request ) || ! isset( $request['key'], $request['lang'] ) || ! preg_match( '#^/collections/([a-z0-9]+(?:-[a-z0-9]+)*)(?:/page/([1-9][0-9]{0,4}))?$#', (string) $request['key'], $match ) ) {
		return null;
	}
	$slug   = $match[1];
	$paged  = isset( $match[2] ) && '' !== $match[2];
	$number = $paged ? (int) $match[2] : 1;
	if ( $paged && 1 === $number ) {
		return null;
	}
	$lang = (string) $request['lang'];
	$key  = $lang . ':' . $slug . ':' . $number;
	if ( array_key_exists( $key, $hits ) ) {
		return $hits[ $key ];
	}
	$hits[ $key ] = null;
	$found        = afoideli_family_find( 'collection', $slug, 'afoideli_kc_is_family' );
	if ( null === $found || ! in_array( $lang, $found['langs'], true ) ) {
		return null;
	}
	$batch = afoideli_family_batch( AFOIDELI_KC_FAMILY );
	$pages = static fn( $total ) => max( 1, (int) ceil( $total / $batch ) );
	$list  = afoideli_listing_list( AFOIDELI_KC_FAMILY, $lang, $found['uid'] );
	$scope = null !== $list ? (int) ( $list['totals']['product'] ?? 0 ) : 0;
	$asked = afoideli_kc_asked();
	$total = $scope;
	$only  = array();
	if ( '' !== $asked && $scope > $batch ) {
		$definition = afoideli_family_definition( AFOIDELI_KC_FAMILY );
		foreach ( afoideli_listing_all_choices( $definition, $list, 'layout', count( AFOIDELI_KITCHEN_LAYOUTS ) ) as $choice ) {
			if ( AFOIDELI_KITCHEN_LAYOUTS[ $asked ][ $lang ] === $choice['text'] ) {
				$only  = array( 'layout' => array( (int) $choice['id'] ) );
				$total = (int) ( afoideli_listing_totals( $definition, $list, $only, '' )['product'] ?? 0 );
			}
		}
	}
	if ( $number > $pages( $total ) ) {
		return null;
	}
	$other = 'el' === $lang ? 'en' : 'el';
	$langs = $found['langs'];
	if ( $number > 1 && in_array( $other, $langs, true ) ) {
		$there = afoideli_listing_list( AFOIDELI_KC_FAMILY, $other, $found['uid'] );
		$langs = null !== $there && $number <= $pages( (int) ( $there['totals']['product'] ?? 0 ) ) ? $langs : array( $lang );
	}
	$hits[ $key ] = array(
		'record'  => $found['record'],
		'uid'     => $found['uid'],
		'list'    => $list,
		'langs'   => $langs,
		'number'  => $number,
		'asked'   => $asked,
		'total'   => $total,
		'scope'   => $scope,
		'filters' => $only,
	);
	return $hits[ $key ];
}

afoideli_family_register(
	AFOIDELI_KC_FAMILY,
	array(
		'route'   => 'afoideli_kc_route',
		'page'    => 'afoideli_kc_page',
		'keep'    => '',
		// A later batch past the end, or the first batch under a second address, is Not found.
		'missing' => static function ( $request ) {
			return preg_match( '#^/collections/([a-z0-9]+(?:-[a-z0-9]+)*)/page/[0-9]+$#', (string) ( $request['key'] ?? '' ), $match ) && null !== afoideli_family_find( 'collection', $match[1], 'afoideli_kc_is_family' );
		},
	)
);

// ------------------------------------------------------------------------------------------------- the page

/**
 * The page record of a kitchen collection, of the shape of a page of the pack. Null when the language's frame cannot be
 * read: the router then goes on as before.
 *
 * @param array $hit     afoideli_kc_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_kc_page( $hit, $request ) {
	return afoideli_family_page(
		AFOIDELI_KC_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit ) {
			$model = afoideli_kc_model( $hit, $lang );
			return array(
				'main'    => afoideli_family_view( 'kitchen-collection', array( 'afoideli_kc' => $model ) ),
				'head'    => afoideli_kc_head( $model, $frame ),
				'islands' => (object) $model['islands'],
				'query'   => '' !== $model['asked'] ? 'layout=' . $model['asked'] : '',
			);
		}
	);
}

/**
 * Everything the template prints, worked out from the record and the page's slice of variations: no HTML here.
 *
 * @param array  $hit  afoideli_kc_route().
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_kc_model( $hit, $lang ) {
	$record = $hit['record'];
	$labels = afoideli_kc_labels( $lang );
	$prefix = 'en' === $lang ? '/en' : '';
	$brand  = afoideli_kc_brand( $record, $prefix );
	$batch  = afoideli_family_batch( AFOIDELI_KC_FAMILY );
	$offset = ( $hit['number'] - 1 ) * $batch;
	$base   = $prefix . '/collections/' . $record['slug'];
	$intro  = afoideli_family_text( $record['kitchen']['intro'] ?? '', $lang );
	$model  = array(
		'lang'       => $lang,
		'langs'      => $hit['langs'],
		'labels'     => $labels,
		'record'     => $record,
		'id'         => (string) $record['id'],
		'name'       => (string) $record['name'],
		'base'       => $base,
		'path'       => afoideli_family_sequence_path( $base, 'collection', $hit['number'] ),
		'number'     => $hit['number'],
		'total'      => $hit['total'],
		'offset'     => $offset,
		'brand'      => $brand,
		'intro'      => '' !== $intro ? $intro : afoideli_family_text( $record['summary'] ?? '', $lang ),
		'credit'     => afoideli_kc_credit( $record, $lang ),
		'crumbs'     => afoideli_tc_crumbs( $record, $lang, $prefix ),
		'highlights' => afoideli_kc_highlights( $record, $lang ),
	);

	$cards = null !== $hit['list'] && $hit['total'] > $offset ? afoideli_listing_slice( afoideli_family_definition( AFOIDELI_KC_FAMILY ), $hit['list'], 'product', $offset, $batch, $hit['filters'] ) : array();
	$saves = array();
	$rooms = array();
	foreach ( $cards as $card ) {
		$path    = $prefix . '/products/' . $card['slug'];
		$rooms[] = array(
			'id'      => (string) $card['id'],
			'name'    => (string) $card['model'],
			'label'   => implode( ' · ', array_filter( array( $card['model'], $card['setting'] ), 'strlen' ) ),
			'path'    => $path,
			'layout'  => (string) $card['layout'],
			'type'    => (string) $card['type'],
			'palette' => implode( ' · ', (array) $card['palette'] ),
			'picture' => $card['picture'],
			'save'    => count( $saves ),
		);
		$saves[] = afoideli_kc_save( $card, $path, $brand['name'] );
	}

	// One page holds them all: the choice only shows and hides them. A longer collection's choices are addresses.
	$model['whole'] = $hit['scope'] <= $batch;
	$held           = array_column( $rooms, 'layout' );
	if ( ! $model['whole'] ) {
		$words = array_column( afoideli_listing_all_choices( afoideli_family_definition( AFOIDELI_KC_FAMILY ), $hit['list'], 'layout', count( AFOIDELI_KITCHEN_LAYOUTS ) ), 'text' );
		$held  = array_keys( array_filter( AFOIDELI_KITCHEN_LAYOUTS, static fn( $word ) => in_array( $word[ $lang ], $words, true ) ) );
	}
	$layouts          = array_values( array_intersect( array_keys( AFOIDELI_KITCHEN_LAYOUTS ), $held ) );
	$model['layouts'] = count( $layouts ) > 1 ? $layouts : array();
	$model['asked']   = in_array( $hit['asked'], $model['layouts'], true ) ? $hit['asked'] : '';
	foreach ( $rooms as $at => $room ) {
		$rooms[ $at ]['shown'] = '' === $model['asked'] || $model['asked'] === $room['layout'];
	}
	$model['rooms'] = $rooms;
	$model['shown'] = $model['whole'] ? count( array_filter( array_column( $rooms, 'shown' ) ) ) : $hit['total'];
	$model['alone'] = 1 === count( array_filter( array_column( $rooms, 'shown' ) ) ) % 2;

	$query          = '' !== $model['asked'] && ! $model['whole'] ? '?layout=' . $model['asked'] : '';
	$model['pages'] = array(
		'previous' => $hit['number'] > 1 ? afoideli_family_sequence_path( $base, 'collection', $hit['number'] - 1 ) . $query : null,
		'next'     => $offset + $batch < $hit['total'] ? afoideli_family_sequence_path( $base, 'collection', $hit['number'] + 1 ) . $query : null,
	);

	$model['band']     = afoideli_kc_band(
		array(
			'lang' => $lang,
			'name' => $model['name'],
			'path' => $base,
		),
		$record
	);
	$model['showroom'] = in_array( 'showroom', $model['band']['types'], true );
	$model['islands']  = array(
		'SaveToggle'      => $saves,
		'LiveEnquiryForm' => array( $model['band']['props'] ),
	);
	return $model;
}

/**
 * Who designed the model, as its record credits it (the key fact «Design»); "" where it does not.
 *
 * @param array  $record The record.
 * @param string $lang   "el" or "en".
 * @return string
 */
function afoideli_kc_credit( $record, $lang ) {
	foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $fact ) {
		if ( is_array( $fact ) && in_array( strtolower( afoideli_family_text( $fact['label'] ?? '', 'en' ) ), array( 'design', 'designer' ), true ) ) {
			return afoideli_family_text( $fact['value'] ?? '', $lang );
		}
	}
	return '';
}

/**
 * The collection's maker as the page names and links it, from the brand term the import attached to the collection's
 * Greek post: the page then reads no record but its own (the natural material collection's road, D-187). Where the term
 * cannot be read, the base's reader.
 *
 * @param array  $record The collection's record.
 * @param string $prefix "" or "/en".
 * @return array{name: string, path: string}
 */
function afoideli_kc_brand( $record, $prefix ) {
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

// ------------------------------------------------------------------------------------------------- the head

/**
 * The head tags: the title and description of the record (its `seo`, else «{name} · {maker} · Αφοί Δελή» and the
 * introduction), the page's own address and its other language's, the social picture, and the structured data: the
 * CollectionPage, its trail, and the list of the page's variations. A choice of layout is never an address of its own here.
 *
 * @param array $model afoideli_kc_model().
 * @param array $frame The language's frame.
 * @return array
 */
function afoideli_kc_head( $model, $frame ) {
	$record = $model['record'];
	$lang   = $model['lang'];
	$title  = afoideli_family_seo( $record, 'title', $lang );
	if ( '' === $title ) {
		$title = $model['name'] . ' · ' . $model['brand']['name'] . ' · ' . $model['labels']['business'];
	}
	if ( $model['number'] > 1 ) {
		$title .= ' · ' . sprintf( $model['labels']['page'], $model['number'] );
	}
	$description = afoideli_family_seo( $record, 'description', $lang );
	if ( '' === $description ) {
		$description = $model['intro'];
	}
	$el = afoideli_family_sequence_path( '/collections/' . $record['slug'], 'collection', $model['number'] );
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
			'picture'     => afoideli_family_social_picture( $record, $lang ),
			'hidden'      => ! afoideli_family_published( $record ),
			'ld'          => static function ( $description, $canonical, $picture ) use ( $model ) {
				$graph = afoideli_family_collection_ld( $model, $description, $canonical, $picture );
				if ( array() !== $model['rooms'] ) {
					$graph['@graph'][0]['mainEntity'] = array(
						'@type'           => 'ItemList',
						'numberOfItems'   => $model['total'],
						'itemListElement' => afoideli_family_list_items(
							array_map(
								static fn( $room ) => array(
									'name' => $model['brand']['name'] . ' ' . $room['label'],
									'path' => $room['path'],
								),
								$model['rooms']
							),
							$model['offset']
						),
					);
				}
				return $graph;
			},
		)
	);
}

// ------------------------------------------------------------------------------------------------- the request band

/**
 * Whether a product record is a variation of a kitchen: by its own category, else its collection's.
 *
 * @param mixed $record A product record.
 * @return bool
 */
function afoideli_kc_is_variation( $record ) {
	return is_array( $record ) && defined( 'AFOIDELI_KITCHENS' ) && AFOIDELI_KITCHENS === afoideli_family_product_category( $record );
}

/**
 * What a request names when it comes from the kitchens (inc/enquiry/site.php asks it), from the records and never from the
 * pack's frozen words (D-230). The words are the email's, in Greek:
 *
 *   /collections/<slug>           «Scavolini Poetica»
 *   /collections/<slug>?doc=<key> «Scavolini Poetica · Λήψη του καταλόγου (PDF)»: no page offers it any more, an address
 *                                 kept from before still names it
 *   /products/<slug>              «Scavolini Poetica · Γωνιακή · Dust · Pietra Avorio Abitum»
 *   /products/<slug>?fin=<id>     the same, with the finish: a board's choice
 *
 * Any other query names nothing; nothing is repaired.
 *
 * @param string      $greek   The Greek path, without query.
 * @param string|null $query   The query as it came, without "?"; null for none.
 * @param bool        $english Whether the address was the English one.
 * @return array|false|null { key, label }; false when the path is the kitchens' and names nothing; null when the path is
 *                          not theirs.
 */
function afoideli_kc_enquiry_resolve( $greek, $query, $english ) {
	// The Kitchens page's own band sends from the category (D-231).
	if ( defined( 'AFOIDELI_KITCHENS' ) && '/categories/' . AFOIDELI_KITCHENS === $greek && null === $query ) {
		return array(
			'key'   => $greek,
			'label' => afoideli_family_category_step( AFOIDELI_KITCHENS, 'el', '' )['label'],
		);
	}
	if ( ! is_string( $greek ) || ! preg_match( '#^/(collection|product)s/([a-z0-9][a-z0-9-]*)$#', $greek, $match ) ) {
		return null;
	}
	$product = 'product' === $match[1];
	$found   = afoideli_family_find( $match[1], $match[2], $product ? 'afoideli_kc_is_variation' : 'afoideli_kc_is_family' );
	if ( null === $found || ! in_array( $english ? 'en' : 'el', $found['langs'], true ) ) {
		// A kitchen with no page of its own must not be named by the pack, which prints the maker's number.
		$leads = $product ? explode( '#', (string) ( afoideli_redirects()[ $greek ] ?? '' ) )[0] : '';
		return preg_match( '#^/collections/([a-z0-9-]+)$#', $leads, $to ) && null !== afoideli_family_find( 'collection', $to[1], 'afoideli_kc_is_family' ) ? false : null;
	}
	$record = $found['record'];
	if ( $product ) {
		$set   = is_string( $record['collection'] ?? null ) ? afoideli_record( 'collection', $record['collection'] ) : null;
		$title = trim( afoideli_family_brand( (string) $record['brand'], '' )['name'] . ' ' . afoideli_public_product_name( $record, $set, 'el' ) );
	} else {
		$title = trim( afoideli_kc_brand( $record, '' )['name'] . ' ' . $record['name'] );
	}
	if ( null === $query ) {
		return array(
			'key'   => $greek,
			'label' => $title,
		);
	}
	$parts = explode( '=', $query, 2 );
	$name  = $product ? 'fin' : 'doc';
	if ( 2 !== count( $parts ) || str_contains( $parts[1], '&' ) || '' === $parts[1] || $name !== urldecode( $parts[0] ) ) {
		return false;
	}
	$value = urldecode( $parts[1] );
	foreach ( (array) ( $record[ $product ? 'finishes' : 'downloads' ] ?? array() ) as $one ) {
		if ( ! is_array( $one ) || $value !== ( $product ? ( $one['id'] ?? null ) : afoideli_family_file_key( $one ) ) ) {
			continue;
		}
		$type = ! $product && is_string( $one['type'] ?? null ) && '' !== $one['type'] ? ' (' . $one['type'] . ')' : '';
		return array(
			'key'   => $greek . '?' . http_build_query( array( $name => $value ), '', '&', PHP_QUERY_RFC3986 ),
			'label' => $title . ' · ' . afoideli_family_text( $one[ $product ? 'name' : 'label' ] ?? '', 'el' ) . $type,
		);
	}
	return false;
}
