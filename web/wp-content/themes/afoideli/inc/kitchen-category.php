<?php
/**
 * The Kitchens page, /categories/kitchens/ and /en/categories/kitchens/ (docs/design/pages/CATALOGUE_CATEGORY.md, "D-231"): of
 * the catalogue's category pages the one that opens on a room and not on a list. Four photographs turned by hand, each
 * credited to the kitchen it shows; every model with its room, its close-up and its maker; how a layout is chosen, with
 * a plan, a kitchen and Afoi Deli's advice for each; the invitation to bring a floor plan; the request band.
 *
 * inc/catalogue-category.php asks it for this category alone. It reads two bounded slices of the kitchens' listing tables
 * and Afoi Deli's picks and words of content/site/navigation.json (`kitchens`), and no record. A pick that is not published
 * is passed over. What the kitchens' pages share is in inc/kitchen-collection.php; `main` is views/kitchen-category.php.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The page record's family: its own sheet and script. Its lock is catalogue-category's. */
const AFOIDELI_KITCAT_FAMILY = 'kitchen-category';

/** The most photographs the page opens on. */
const AFOIDELI_KITCAT_VIEWS = 4;

afoideli_family_register( AFOIDELI_KITCAT_FAMILY, array( 'after' => 'kitchen-collection' ) );

/**
 * The page's own words, beside those the kitchens share.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_kitcat_labels( $lang ) {
	return afoideli_kc_labels( $lang ) + ( 'en' === $lang ? array(
		'explore'   => 'Explore variations',
		'discover'  => 'Discover %s',
		'which'     => 'Which layout fits your space?',
		'view'      => 'View variations',
		'prev'      => 'Previous photograph',
		'next'      => 'Next photograph',
		'of'        => '%1$s by %2$s',
	) : array(
		'explore'   => 'Δείτε τις παραλλαγές',
		'discover'  => 'Ανακαλύψτε την %s',
		'which'     => 'Ποια διάταξη ταιριάζει στον χώρο σας;',
		'view'      => 'Δείτε τις παραλλαγές',
		'prev'      => 'Προηγούμενη φωτογραφία',
		'next'      => 'Επόμενη φωτογραφία',
		'of'        => '%1$s της %2$s',
	) );
}

/**
 * What each picture of the page asks for (D-121).
 *
 * @return array<string, string>
 */
function afoideli_kitcat_sizes() {
	return array(
		// The cover is filled: on a screen less wide than the photograph its height decides.
		'cover'    => 'max(100vw, 173vh)',
		'portrait' => 'max(100vw, 90vh)',
		'room'     => '(max-width: 760px) 76vw, 36vw',
		'detail'   => '(max-width: 760px) 48vw, 24vw',
		'plan'     => '(max-width: 760px) 92vw, 56vw',
	);
}

/**
 * The page record, or null where the tables hold no kitchen in the language: the category page then answers as it does
 * for any other category.
 *
 * @param array $hit     afoideli_catpage_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_kitcat_page( $hit, $request ) {
	$model = afoideli_kitcat_model( $hit, (string) $request['lang'] );
	if ( null === $model ) {
		return null;
	}
	$page = afoideli_family_page(
		AFOIDELI_KITCAT_FAMILY,
		$request,
		static fn( $lang, $frame ) => array(
			'main'    => afoideli_family_view( 'kitchen-category', array( 'afoideli_ka' => $model ) ),
			'head'    => afoideli_kitcat_head( $model, $frame ),
			'islands' => (object) array( 'LiveEnquiryForm' => array( $model['band']['props'] ) ),
		)
	);
	return array() === $model['cover'] ? $page : afoideli_sanware_over( $page );
}

/**
 * Everything the template prints.
 *
 * @param array  $hit  afoideli_catpage_route().
 * @param string $lang "el" or "en".
 * @return array|null
 */
function afoideli_kitcat_model( $hit, $lang ) {
	$list = afoideli_listing_list( AFOIDELI_KC_FAMILY, $lang );
	if ( null === $list || empty( $list['totals']['collection'] ) ) {
		return null;
	}
	$definition = afoideli_family_definition( AFOIDELI_KC_FAMILY );
	$prefix     = 'en' === $lang ? '/en' : '';
	$labels     = afoideli_kitcat_labels( $lang );
	$site       = get_option( 'afd_site', array() );
	$own        = is_array( $site['navigation']['kitchens'] ?? null ) ? $site['navigation']['kitchens'] : array();

	$models = array();
	foreach ( afoideli_listing_slice( $definition, $list, 'collection', 0, 24 ) as $card ) {
		$models[ $card['id'] ] = array(
			'path'    => $prefix . '/collections/' . $card['slug'],
			'maker'   => array(
				'name' => $card['brand']['name'],
				'path' => $prefix . '/brands/' . $card['brand']['slug'],
			),
			'layouts' => array_filter( (array) $card['layouts'] ),
		) + $card;
	}
	$rooms = array();
	foreach ( afoideli_listing_slice( $definition, $list, 'product', 0, 96 ) as $card ) {
		$rooms[ $card['id'] ] = array(
			'path'  => $prefix . '/products/' . $card['slug'],
			'label' => implode( ' · ', array_filter( array( $card['model'], $card['setting'] ), 'strlen' ) ),
		) + $card;
	}
	$pictured = array_filter( $rooms, static fn( $room ) => null !== $room['picture'] );

	// The photographs it opens on: Afoi Deli's, in order; where none of them is published, the first of the catalogue.
	$cover = array();
	foreach ( (array) ( $own['cover'] ?? array() ) as $view ) {
		$room = $pictured[ (string) ( $view['product'] ?? '' ) ] ?? null;
		if ( null !== $room ) {
			$cover[] = array(
				'at' => (string) ( $view['position'] ?? '' ),
				'up' => (string) ( $view['portraitPosition'] ?? '' ),
			) + $room;
		}
	}
	if ( array() === $cover ) {
		$cover = array_map( static fn( $room ) => array( 'at' => '', 'up' => '' ) + $room, array_values( $pictured ) );
	}

	// Each layout some kitchen has: a kitchen of it, the advice, and the models that offer it.
	$plans = array();
	foreach ( AFOIDELI_KITCHEN_LAYOUTS as $layout => $word ) {
		$of     = array_filter( $rooms, static fn( $room ) => $layout === $room['layout'] );
		$offers = array_filter( $models, static fn( $model ) => isset( $model['layouts'][ $layout ] ) );
		if ( array() === $of || array() === $offers ) {
			continue;
		}
		$pick    = (string) ( $own['layouts'][ $layout ]['product'] ?? '' );
		$shown   = array_intersect_key( $of, $pictured );
		$links   = array_map(
			static fn( $model ) => array(
				// One model needs no name: the heading above says it.
				'label' => 1 === count( $models ) ? $labels['view'] : sprintf( $labels['of'], $model['name'], $model['maker']['name'] ),
				'path'  => $model['path'] . '?layout=' . $layout . '#rooms',
			),
			array_values( $offers )
		);
		$plans[] = array(
			'layout' => $layout,
			'word'   => $word[ $lang ],
			'room'   => $of[ $pick ] ?? reset( $shown ) ?: reset( $of ),
			'note'   => afoideli_family_text( $own['layouts'][ $layout ]['note'] ?? '', $lang ),
			'links'  => $links,
		);
	}

	$asks   = is_array( $own['invitation'] ?? null ) ? $own['invitation'] : array();
	$beside = $rooms[ (string) ( $asks['product'] ?? '' ) ] ?? null;
	$name   = $hit['category']->name;
	$path   = $prefix . '/categories/' . $hit['id'];
	// Nothing a request could be about is attached, and the showrooms' names come prepared: the page reads no record.
	$band            = afoideli_brand_band( $lang, $name, $path );
	$band['types']   = array( 'info', 'showroom' );
	$band['heading'] = $labels['together'];
	return array(
		'lang'   => $lang,
		'langs'  => $hit['langs'],
		'labels' => $labels,
		'name'   => $name,
		'path'   => $path,
		'id'     => $hit['id'],
		'cover'  => array_slice( $cover, 0, AFOIDELI_KITCAT_VIEWS ),
		'models' => array_values( $models ),
		'plans'  => $plans,
		'invite' => array(
			'label' => afoideli_family_text( $asks['label'] ?? '', $lang ),
			'title' => afoideli_family_text( $asks['title'] ?? $labels['plan_title'], $lang ),
			'text'  => afoideli_family_text( $asks['text'] ?? $labels['plan_text'], $lang ),
			'room'  => null !== $beside && null !== $beside['detail'] ? $beside : null,
		),
		'band'   => $band,
	);
}

/**
 * The page's head: its title, its models and what the first says of itself, its picture, and the list of its models.
 *
 * @param array $model afoideli_kitcat_model().
 * @param array $frame The language's frame.
 * @return array
 */
function afoideli_kitcat_head( $model, $frame ) {
	$labels = $model['labels'];
	$cards  = array_map(
		static fn( $one ) => array(
			'brand' => $one['maker'],
			'name'  => $one['name'],
			'path'  => $one['path'],
		),
		$model['models']
	);
	$named  = implode( ', ', array_map( static fn( $card ) => $card['name'] . ' (' . $card['brand']['name'] . ')', array_slice( $cards, 0, 6 ) ) );
	$view   = $model['cover'][0]['picture'] ?? $model['models'][0]['picture'] ?? null;
	$el     = '/categories/' . $model['id'];
	return afoideli_family_head(
		$frame,
		array(
			'title'       => $model['name'] . ' · ' . $labels['business'],
			'description' => $model['name'] . ': ' . $named . '. ' . $model['models'][0]['lead'],
			'path'        => $model['path'],
			'alternates'  => afoideli_family_alternates(
				array(
					'el' => $el,
					'en' => '/en' . $el,
				),
				$model['langs']
			),
			'picture'     => null === $view ? null : array( 'url' => afoideli_family_media( $view['src'] ) ) + $view,
			'og'          => 'list',
			'ld'          => static function ( $description, $canonical, $picture ) use ( $model, $cards ) {
				$page = array(
					'@type'       => 'CollectionPage',
					'@id'         => $canonical . '#page',
					'url'         => $canonical,
					'name'        => $model['name'],
					'description' => $description,
					'inLanguage'  => $model['lang'],
					'breadcrumb'  => array( '@id' => $canonical . '#breadcrumb' ),
					'mainEntity'  => afoideli_family_collection_list(
						array(
							'cards'  => $cards,
							'total'  => count( $cards ),
							'offset' => 0,
						)
					),
				);
				if ( null !== $picture ) {
					$page['image'] = $picture['url'];
				}
				$trail = afoideli_family_trail( $model['lang'], 'en' === $model['lang'] ? '/en' : '', array(), $model['name'] );
				return afoideli_family_graph( array( $page, afoideli_family_breadcrumb( $trail, $canonical ) ) );
			},
		)
	);
}
