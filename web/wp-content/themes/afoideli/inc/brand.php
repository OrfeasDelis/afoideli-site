<?php
/**
 * The brand profiles (docs/design/pages/BRAND.md, docs/locks/brand.md): /brands/<slug>/ and /en/brands/<slug>/, and the
 * later pages of a maker's collections, /brands/<slug>/page/<n>/, drawn from the listing tables the import prepares (the
 * plugin's inc/listing/families/brand.php), in the design the owner merged (docs/design/proposals/brand/, #77).
 *
 * How it joins the theme: on the shared base (inc/family.php, D-115). Its route answers before the pack, so the pack's
 * /brands/<slug> records are no longer read where the plugin's tables hold the maker; with the plugin inactive or its
 * tables not built, nothing here answers and the pack's page stays.
 *
 * A request reads the page's totals, the maker's card (its name, introduction and rooms), one batch of 24 collection
 * cards, the category and look choices (short lists, at most 60) and the frame's prepared data (the showrooms for the
 * request band). No record is read.
 *
 * Every collection card is a plain link to its collection's page. A card is for browsing (D-125): no plus, no save. It
 * carries its collection's record id (`data-collection`), the id the Moodboards index uses, for the «Add to board»
 * action a later pull request attaches through window.AFD.moodboards.add (assets/js/brand.js, `AFD.brand.entry`).
 *
 * Nothing here writes to the database.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it. */
const AFOIDELI_BRAND_FAMILY = 'brand';

/** The most categories and looks a page prints whole: short lists by nature, bounded all the same. */
const AFOIDELI_BRAND_SHORT_LIST = 60;

/**
 * The family's interface words (the specification's "Labels", the proposal's table). Content never comes from here.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_brand_labels( $lang ) {
	$el = array(
		'business'    => 'Αφοί Δελή Ε.Ε.',
		'brands'      => afoideli_word( 'el', 'site.common.brands', 'Brands' ),
		'collections' => 'Συλλογές',
		'previous'    => 'Προηγούμενη φωτογραφία',
		'next'        => 'Επόμενη φωτογραφία',
		'kinds'       => 'Κατηγορίες',
		'all'         => 'Όλες',
		'find'        => 'Αναζήτηση συλλογής',
		'erase'       => 'Καθαρισμός αναζήτησης',
		'look'        => 'Όψη',
		'looks'       => 'Όλες οι όψεις',
		'views'       => 'Προβολή συλλογών',
		'gallery'     => 'Πλέγμα φωτογραφιών',
		'index'       => 'Ευρετήριο Α–Ζ',
		'more'        => 'Περισσότερες συλλογές',
		'none'        => 'Δεν βρέθηκαν συλλογές.',
		'reset'       => 'Καθαρισμός φίλτρων',
		'pending'     => 'Εικόνα σε αναμονή',
		'page'        => 'σελίδα %d',
		'trail'       => afoideli_word( 'el', 'site.shell.breadcrumbMore', 'Εμφάνιση πλήρους διαδρομής' ),
	);
	$en = array(
		'business'    => 'Afoi Deli Co.',
		'brands'      => afoideli_word( 'en', 'site.common.brands', 'Brands' ),
		'collections' => 'Collections',
		'previous'    => 'Previous photograph',
		'next'        => 'Next photograph',
		'kinds'       => 'Categories',
		'all'         => 'All',
		'find'        => 'Find a collection',
		'erase'       => 'Clear search',
		'look'        => 'Look',
		'looks'       => 'All looks',
		'views'       => 'Collection view',
		'gallery'     => 'Photo grid',
		'index'       => 'A–Z index',
		'more'        => 'More collections',
		'none'        => 'No collections found.',
		'reset'       => 'Clear filters',
		'pending'     => 'Image pending',
		'page'        => 'page %d',
		'trail'       => afoideli_word( 'en', 'site.shell.breadcrumbMore', 'Show full path' ),
	);
	return 'en' === $lang ? $en : $el;
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * The page a request asks for, or null: the plugin's tables hold a page of the family for the slug in the language,
 * the path is /brands/<slug> or /brands/<slug>/page/<n> (n from 2), and that page of the list exists.
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ slug, list, langs, number, other ].
 */
function afoideli_brand_route( $request ) {
	if ( ! function_exists( 'afoideli_listing_list' ) || ! is_array( $request ) || ! isset( $request['key'], $request['lang'] ) ) {
		return null;
	}
	if ( ! preg_match( '#^/brands/([a-z0-9][a-z0-9-]{0,63})(?:/page/([1-9][0-9]{0,4}))?$#', (string) $request['key'], $match ) || 'page' === $match[1] ) {
		return null;
	}
	$slug   = $match[1];
	$number = isset( $match[2] ) ? (int) $match[2] : 1;
	if ( isset( $match[2] ) && 1 === $number ) {
		return null;
	}
	$lang = (string) $request['lang'];
	$list = afoideli_listing_list( AFOIDELI_BRAND_FAMILY, $lang, $slug );
	if ( null === $list || (int) ( $list['totals']['maker'] ?? 0 ) < 1 ) {
		return null;
	}
	if ( $number > 1 && ( $number - 1 ) * afoideli_family_batch( AFOIDELI_BRAND_FAMILY ) >= (int) ( $list['totals']['collection'] ?? 0 ) ) {
		return null;
	}
	$other = afoideli_listing_list( AFOIDELI_BRAND_FAMILY, 'el' === $lang ? 'en' : 'el', $slug );
	return array(
		'slug'   => $slug,
		'list'   => $list,
		'langs'  => null !== $other ? array( 'el', 'en' ) : array( $lang ),
		'number' => $number,
		'other'  => $other,
	);
}

afoideli_family_register(
	AFOIDELI_BRAND_FAMILY,
	array(
		'route'   => 'afoideli_brand_route',
		'page'    => 'afoideli_brand_page',
		// A page of a maker's list past its end, or its first page under a second address, is Not found.
		'missing' => static function ( $request ) {
			return function_exists( 'afoideli_listing_list' ) && is_array( $request ) && preg_match( '#^/brands/[a-z0-9][a-z0-9-]*/page/[0-9]+$#', (string) ( $request['key'] ?? '' ) );
		},
		'cards'   => 'afoideli_brand_cards_html',
	)
);

// ------------------------------------------------------------------------------------------------- the page

/**
 * The page record of a maker, of the shape of a pack page; null when the frame cannot be read.
 *
 * @param array $hit     afoideli_brand_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_brand_page( $hit, $request ) {
	return afoideli_family_page(
		AFOIDELI_BRAND_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit ) {
			$model = afoideli_brand_model( $hit, $lang );
			return array(
				'main'    => afoideli_family_view( 'brand', array( 'afoideli_brand' => $model ) ),
				'head'    => afoideli_brand_head( $model, $frame ),
				'islands' => (object) array( 'LiveEnquiryForm' => array( $model['band']['props'] ) ),
			);
		}
	);
}

/** The sizes of the two picture slots, as the design's (the lock, part 4). */
function afoideli_brand_sizes() {
	return array(
		'stage' => '(max-width: 760px) 94vw, (max-width: 1560px) 54vw, 840px',
		'card'  => '(max-width: 1050px) 46vw, (max-width: 1560px) 30vw, 480px',
	);
}

/**
 * A picture of a card as the view prints it.
 *
 * @param mixed $picture { src, width, height, alt, position } of the listing tables.
 * @return array{url: string, width: int, height: int, alt: string, position: string}
 */
function afoideli_brand_picture( $picture ) {
	$picture = is_array( $picture ) ? $picture : array();
	$src     = (string) ( $picture['src'] ?? '' );
	return array(
		'url'      => '' !== $src ? afoideli_family_media( $src ) : '',
		'width'    => (int) ( $picture['width'] ?? 0 ),
		'height'   => (int) ( $picture['height'] ?? 0 ),
		'alt'      => (string) ( $picture['alt'] ?? '' ),
		'position' => (string) ( $picture['position'] ?? '' ),
	);
}

/**
 * Collection cards as the view prints them.
 *
 * @param array  $cards afoideli_listing_slice() of the kind `collection`.
 * @param string $lang  "el" or "en".
 * @return array
 */
function afoideli_brand_dress( $cards, $lang ) {
	$prefix = 'en' === $lang ? '/en' : '';
	$out    = array();
	foreach ( $cards as $card ) {
		$lead  = '' !== (string) ( $card['words'] ?? '' ) ? (string) $card['words'] : (string) ( $card['label'] ?? '' );
		$meta  = array_values( array_filter( array( $lead, (string) ( $card['credit'] ?? '' ) ), 'strlen' ) );
		$out[] = array(
			'id'       => (string) ( $card['id'] ?? '' ),
			'name'     => (string) ( $card['name'] ?? '' ),
			'path'     => $prefix . '/collections/' . (string) ( $card['slug'] ?? '' ),
			'category' => (string) ( $card['category'] ?? '' ),
			'also'     => implode( ' ', (array) ( $card['also'] ?? array() ) ),
			'look'     => (string) ( $card['look'] ?? '' ),
			'meta'     => implode( ' · ', $meta ),
			'picture'  => afoideli_brand_picture( $card['picture'] ?? null ),
		);
	}
	return $out;
}

/**
 * Prints some collection cards (views/brand-card.php): the one markup of a card, in the first HTML and in later answers.
 *
 * @param array  $cards  afoideli_brand_dress().
 * @param array  $labels afoideli_brand_labels().
 * @param string $brand  The maker's name, for the card's data.
 */
function afoideli_brand_print_cards( $cards, $labels, $brand ) {
	foreach ( $cards as $afoideli_brand_card ) {
		$afoideli_brand_l     = $labels;
		$afoideli_brand_maker = $brand;
		include get_template_directory() . '/views/brand-card.php';
	}
}

/**
 * The plugin's filter afoideli_listing_cards_html: the collection cards the page's script asks for after the first
 * HTML (the next batch, a search, a category or a look), printed by the same view.
 *
 * @param string|null $html  What an earlier family answered.
 * @param array       $cards The cards.
 * @param array       $args  family, lang, sub, kind, filters, offset.
 * @return string|null
 */
function afoideli_brand_cards_html( $html, $cards, $args ) {
	unset( $html );
	if ( 'collection' !== ( $args['kind'] ?? '' ) ) {
		return '';
	}
	$lang       = (string) $args['lang'];
	$definition = afoideli_family_definition( AFOIDELI_BRAND_FAMILY );
	$list       = afoideli_listing_list( AFOIDELI_BRAND_FAMILY, $lang, (string) $args['sub'] );
	$maker      = null !== $list && null !== $definition ? ( afoideli_listing_slice( $definition, $list, 'maker', 0, 1 )[0] ?? array() ) : array();
	ob_start();
	afoideli_brand_print_cards( afoideli_brand_dress( $cards, $lang ), afoideli_brand_labels( $lang ), (string) ( $maker['name'] ?? '' ) );
	return (string) ob_get_clean();
}

/**
 * A group's choices the page offers, each with its key (the category's or the look's id), its listing choice and words.
 *
 * @param array  $definition The family's definition.
 * @param array  $list       The page's list.
 * @param string $facet      "category" or "look".
 * @return array<int, array{id: string, choice: int, label: string}>
 */
function afoideli_brand_choices( $definition, $list, $facet ) {
	if ( empty( $list['offered'][ $facet ] ) ) {
		return array();
	}
	$out = array();
	foreach ( afoideli_listing_all_choices( $definition, $list, $facet, AFOIDELI_BRAND_SHORT_LIST ) as $choice ) {
		if ( '' !== $choice['sample'] ) {
			$out[] = array(
				'id'     => $choice['sample'],
				'choice' => (int) $choice['id'],
				'label'  => $choice['text'],
			);
		}
	}
	return $out;
}

/**
 * The request band's data, as afoideli_family_band() gives it, with the showrooms' names from the frame's prepared data
 * rather than their records (the page reads no record). A maker's page is a browsing page: nothing is attached.
 *
 * @param string $lang "el" or "en".
 * @param string $name The maker's name.
 * @param string $path The page's path.
 * @return array
 */
function afoideli_brand_band( $lang, $name, $path ) {
	$frame     = afoideli_frame_prepared( $lang );
	$site      = function_exists( 'afoideli_enquiry_site' ) ? afoideli_enquiry_site() : null;
	$names     = array();
	foreach ( (array) ( $frame['showrooms'] ?? array() ) as $room ) {
		if ( is_array( $room ) && '' !== (string) ( $room['name'] ?? '' ) ) {
			$names[ (string) ( $room['id'] ?? '' ) ] = (string) $room['name'];
		}
	}
	$showrooms = array();
	foreach ( is_array( $site['showrooms'] ?? null ) ? $site['showrooms'] : array() as $id => $fallback ) {
		$showrooms[] = array(
			'id'   => (string) $id,
			'name' => $names[ (string) $id ] ?? (string) $fallback,
		);
	}
	$consent = is_string( $site['consent'][ $lang ] ?? null ) ? $site['consent'][ $lang ] : '';
	$title   = afoideli_word( $lang, 'site.common.yourEnquiry', 'en' === $lang ? 'Your enquiry' : 'Το αίτημά σας' );
	return array(
		'lang'      => $lang,
		'name'      => $name,
		'page'      => $path,
		'showrooms' => $showrooms,
		'consent'   => $consent,
		'title'     => $title,
		'props'     => array(
			'title'     => $title,
			'type'      => 'info',
			'context'   => array(),
			'showrooms' => $showrooms,
			'consent'   => '' !== $consent ? array( (string) preg_replace( '/^\[PLACEHOLDER\]\s*/', '', $consent ) ) : array(),
			'live'      => array(
				'token'   => '',
				'sending' => true,
				'lang'    => $lang,
				'compact' => true,
			),
		),
	);
}

/**
 * Everything the view prints: the maker's name, introduction and rooms, the category and look choices, one batch of
 * its collections (the page the address names) and the request band. Read from the listing tables and the frame's
 * prepared data: no record is read.
 *
 * @param array  $hit  afoideli_brand_route().
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_brand_model( $hit, $lang ) {
	$labels     = afoideli_brand_labels( $lang );
	$definition = afoideli_family_definition( AFOIDELI_BRAND_FAMILY );
	$list       = $hit['list'];
	$prefix     = 'en' === $lang ? '/en' : '';
	$path       = $prefix . '/brands/' . $hit['slug'];
	$batch      = afoideli_family_batch( AFOIDELI_BRAND_FAMILY );
	$number     = (int) $hit['number'];
	$total      = (int) ( $list['totals']['collection'] ?? 0 );
	$offset     = ( $number - 1 ) * $batch;
	$maker      = afoideli_listing_slice( $definition, $list, 'maker', 0, 1 )[0] ?? array();
	$name       = (string) ( $maker['name'] ?? $hit['slug'] );
	$cards      = afoideli_brand_dress( $total > 0 ? afoideli_listing_slice( $definition, $list, 'collection', $offset, $batch ) : array(), $lang );

	$rooms = array();
	foreach ( (array) ( $maker['rooms'] ?? array() ) as $room ) {
		$picture = afoideli_brand_picture( $room['picture'] ?? null );
		if ( '' === $picture['url'] ) {
			continue;
		}
		$rooms[] = array(
			'id'       => (string) ( $room['id'] ?? '' ),
			'name'     => (string) ( $room['name'] ?? '' ),
			'path'     => $prefix . '/collections/' . (string) ( $room['slug'] ?? '' ),
			'category' => (string) ( $room['category'] ?? '' ),
			'caption'  => '' !== (string) ( $room['credit'] ?? '' ) ? (string) $room['credit'] : (string) ( $room['label'] ?? '' ),
			'picture'  => $picture,
		);
	}

	$length = mb_strlen( $name, 'UTF-8' );
	$model  = array(
		'lang'    => $lang,
		'langs'   => $hit['langs'],
		'labels'  => $labels,
		'name'    => $name,
		'size'    => $length > 18 ? 'maker-longest' : ( $length > 11 ? 'maker-long' : '' ),
		'summary' => (string) ( $maker['summary'] ?? '' ),
		'slug'    => $hit['slug'],
		'path'    => $path,
		'here'    => 1 === $number ? $path : $path . '/page/' . $number,
		'number'  => $number,
		'batch'   => $batch,
		'other'   => $hit['other'],
		'total'   => $total,
		'offset'  => $offset,
		'cards'   => $cards,
		'next'    => $offset + count( $cards ) < $total ? $path . '/page/' . ( $number + 1 ) : '',
		'rooms'   => $rooms,
		// One collection whose room the opening shows: the opening links to it and the range is not repeated.
		'single'  => 1 === $total && 1 === count( $rooms ) && 1 === $number,
		'kinds'   => afoideli_brand_choices( $definition, $list, 'category' ),
		'looks'   => afoideli_brand_choices( $definition, $list, 'look' ),
		'trail'   => array(
			'label'  => afoideli_word( $lang, 'site.shell.breadcrumb', 'en' === $lang ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' ),
			'crumbs' => afoideli_family_trail(
				$lang,
				$prefix,
				array(
					array(
						'label' => $labels['brands'],
						'path'  => $prefix . '/brands',
					),
				),
				$name
			),
		),
		'listing' => array(
			'url'   => rest_url( 'afd/v1/listing/' . AFOIDELI_BRAND_FAMILY ),
			'build' => (int) $list['build'],
		),
	);
	// The look selector serves a maker of one category, as the design's.
	if ( array() !== $model['kinds'] ) {
		$model['looks'] = array();
	}
	$model['band'] = afoideli_brand_band( $lang, $name, $model['here'] );
	return $model;
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * The page's head: title (the pack's: the maker's name and the business), the introduction as its description, the
 * canonical address of each page of the list, the other language where its list is as long, Open Graph with the first
 * room, its preload, and the JSON-LD.
 *
 * @param array $model afoideli_brand_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_brand_head( $model, $frame ) {
	$labels      = $model['labels'];
	$later       = $model['number'] > 1;
	$words       = sprintf( $labels['page'], $model['number'] );
	$title       = $model['name'] . ( $later ? ' · ' . $labels['collections'] . ', ' . $words : '' ) . ' · ' . $labels['business'];
	$description = afoideli_family_plain( $model['summary'] );
	if ( $later && '' !== $description ) {
		$description .= ' ' . $labels['collections'] . ', ' . $words . '.';
	}
	$first   = $model['rooms'][0] ?? null;
	$picture = null === $first ? null : array(
		'url'    => $first['picture']['url'],
		'width'  => $first['picture']['width'],
		'height' => $first['picture']['height'],
		'alt'    => $first['picture']['alt'],
	);
	$tail  = $later ? '/page/' . $model['number'] : '';
	$there = is_array( $model['other'] ) ? (int) ( $model['other']['totals']['collection'] ?? 0 ) : 0;
	$langs = count( $model['langs'] ) > 1 && ( ! $later || ( $model['number'] - 1 ) * $model['batch'] < $there ) ? array( 'el', 'en' ) : array( $model['lang'] );
	return afoideli_family_head(
		$frame,
		array(
			'title'         => $title,
			'description'   => $description,
			'path'          => $model['here'],
			'alternates'    => afoideli_family_alternates(
				array(
					'el' => '/brands/' . $model['slug'] . $tail,
					'en' => '/en/brands/' . $model['slug'] . $tail,
				),
				$langs
			),
			'picture'       => $picture,
			'og'            => 'list-optional',
			'preload'       => null !== $picture ? $picture['url'] : null,
			'preload_width' => null !== $picture ? $picture['width'] : 0,
			'preload_sizes' => afoideli_brand_sizes()['stage'],
			'priority'      => true,
			'ld'            => static function ( $description, $canonical, $picture ) use ( $model ) {
				return afoideli_brand_structured_data( $model, $description, $canonical, $picture );
			},
		)
	);
}

/**
 * The structured data: a CollectionPage about the maker (a Brand, its name and introduction), whose main entity is the
 * ItemList of the collections this page shows, numbered from the page's offset, with the whole list's length; and a
 * BreadcrumbList matching the trail. Nothing sold: no Product, Offer, price, availability, rating or review.
 *
 * @param array      $model       afoideli_brand_model().
 * @param string     $description The page's description.
 * @param string     $canonical   The page's address.
 * @param array|null $picture     The social picture.
 * @return array
 */
function afoideli_brand_structured_data( $model, $description, $canonical, $picture ) {
	$brand = array(
		'@type' => 'Brand',
		'name'  => $model['name'],
	);
	if ( '' !== $model['summary'] ) {
		$brand['description'] = afoideli_family_plain( $model['summary'] );
	}
	$page = array(
		'@type'      => 'CollectionPage',
		'@id'        => $canonical . '#page',
		'url'        => $canonical,
		'name'       => $model['name'],
		'inLanguage' => $model['lang'],
		'about'      => $brand,
		'breadcrumb' => array( '@id' => $canonical . '#breadcrumb' ),
	);
	if ( '' !== $description ) {
		$page['description'] = $description;
	}
	if ( null !== $picture ) {
		$page['image'] = $picture['url'];
	}
	if ( array() !== $model['cards'] ) {
		$page['mainEntity'] = array(
			'@type'           => 'ItemList',
			'numberOfItems'   => $model['total'],
			'itemListElement' => afoideli_family_list_items( $model['cards'], $model['offset'] ),
		);
	}
	return afoideli_family_graph(
		array(
			$page,
			afoideli_family_breadcrumb( $model['trail']['crumbs'], $canonical ),
		)
	);
}
