<?php
/**
 * The brand directory (docs/design/pages/BRANDS.md, docs/locks/brands.md): /brands/ and /en/brands/, and the later
 * pages of its list, /brands/page/<n>/, drawn from the listing tables the import prepares (the plugin's
 * inc/listing/families/brands.php), in the design the owner merged (docs/design/proposals/brands/, #75).
 *
 * How it joins the theme: on the shared base (inc/family.php, D-115). Its route answers before the pack, so the pack's
 * /brands record is no longer read where the plugin's tables hold the family; with the plugin inactive or its tables
 * not built, nothing here answers and the pack's page stays. The brand profiles (/brands/<slug>/) are not this family:
 * they stay the pack's until the `brand` family is built.
 *
 * A request reads the list's totals, one batch of 24 cards, the category choices (a short list, at most 60) and the
 * frame's prepared data (the names of the owner's line of brands that have no record: plain text, no link). No record
 * is read. A card's markup is views/brands-card.php, in the first HTML and in every later answer of the listing route.
 *
 * The head tags are the theme's (D-031): title, description, canonical, alternates, Open Graph and the JSON-LD (a
 * CollectionPage whose main entity is the ItemList of the linked makers the page shows, and the trail).
 *
 * Nothing here writes to the database.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it. */
const AFOIDELI_BRANDS_FAMILY = 'brands';

/** The most categories the page prints whole: a short list by nature, bounded all the same. */
const AFOIDELI_BRANDS_SHORT_LIST = 60;

/**
 * The family's interface words (the specification's "Labels"). Content never comes from here: the names, categories,
 * pictures and captions are the records', the invitation's words are the site settings'.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_brands_labels( $lang ) {
	$el = array(
		'title'    => afoideli_word( 'el', 'site.common.brands', 'Brands' ),
		'business' => 'Αφοί Δελή Ε.Ε.',
		'views'    => 'Προβολή',
		'index'    => 'Ευρετήριο Α–Ζ',
		'gallery'  => 'Πλέγμα φωτογραφιών',
		'list'     => 'Ευρετήριο brands',
		'stage'    => 'Συλλογές ανά brand',
		'previous' => 'Προηγούμενη φωτογραφία',
		'next'     => 'Επόμενη φωτογραφία',
		'find'     => 'Αναζήτηση brand',
		'erase'    => 'Καθαρισμός αναζήτησης',
		'kinds'    => 'Κατηγορίες',
		'clear'    => 'Καθαρισμός',
		'close'    => 'Κλείσιμο',
		'none'     => 'Δεν βρέθηκε brand',
		'reset'    => 'Καθαρισμός φίλτρων',
		'pending'  => 'Εικόνα σε αναμονή',
		'more'     => 'Περισσότερα brands',
		'page'     => 'σελίδα %d',
		'one'      => '%d brand',
		'other'    => '%d brands',
		'failed'   => 'Η λίστα δεν φορτώθηκε. Δοκιμάστε ξανά.',
	);
	$en = array(
		'title'    => afoideli_word( 'en', 'site.common.brands', 'Brands' ),
		'business' => 'Afoi Deli Co.',
		'views'    => 'View',
		'index'    => 'A–Z index',
		'gallery'  => 'Photo grid',
		'list'     => 'Brand directory',
		'stage'    => 'Collections by brand',
		'previous' => 'Previous photograph',
		'next'     => 'Next photograph',
		'find'     => 'Find a brand',
		'erase'    => 'Clear search',
		'kinds'    => 'Categories',
		'clear'    => 'Clear',
		'close'    => 'Close',
		'none'     => 'No brands found',
		'reset'    => 'Clear filters',
		'pending'  => 'Image pending',
		'more'     => 'More brands',
		'page'     => 'page %d',
		'one'      => '%d brand',
		'other'    => '%d brands',
		'failed'   => 'The list did not load. Try again.',
	);
	return 'en' === $lang ? $en : $el;
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * The page a request asks for, or null: the plugin's tables hold the family in the language, the path is /brands or
 * /brands/page/<n> (n from 2) and that page of the list exists.
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ list, langs, number, other ].
 */
function afoideli_brands_route( $request ) {
	if ( ! function_exists( 'afoideli_listing_list' ) || ! is_array( $request ) || ! isset( $request['key'], $request['lang'] ) ) {
		return null;
	}
	if ( ! preg_match( '#^/brands(?:/page/([1-9][0-9]{0,4}))?$#', (string) $request['key'], $match ) ) {
		return null;
	}
	$number = isset( $match[1] ) ? (int) $match[1] : 1;
	if ( isset( $match[1] ) && 1 === $number ) {
		return null;
	}
	$lang = (string) $request['lang'];
	$list = afoideli_listing_list( AFOIDELI_BRANDS_FAMILY, $lang );
	if ( null === $list || ( $number > 1 && ( $number - 1 ) * afoideli_family_batch( AFOIDELI_BRANDS_FAMILY ) >= (int) ( $list['totals']['brand'] ?? 0 ) ) ) {
		return null;
	}
	$other = afoideli_listing_list( AFOIDELI_BRANDS_FAMILY, 'el' === $lang ? 'en' : 'el' );
	$langs = null !== $other ? array( 'el', 'en' ) : array( $lang );
	return array(
		'list'   => $list,
		'langs'  => $langs,
		'number' => $number,
		'other'  => $other,
	);
}

afoideli_family_register(
	AFOIDELI_BRANDS_FAMILY,
	array(
		'route'   => 'afoideli_brands_route',
		'page'    => 'afoideli_brands_page',
		// A page of the list past its end, or the first page under a second address, is Not found.
		'missing' => static function ( $request ) {
			return function_exists( 'afoideli_listing_list' ) && is_array( $request ) && preg_match( '#^/brands/page/[0-9]+$#', (string) ( $request['key'] ?? '' ) );
		},
		'cards'   => 'afoideli_brands_cards_html',
	)
);

// ------------------------------------------------------------------------------------------------- the page

/**
 * The page record of the directory, of the shape of a pack page; null when the frame cannot be read.
 *
 * @param array $hit     afoideli_brands_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_brands_page( $hit, $request ) {
	return afoideli_family_page(
		AFOIDELI_BRANDS_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit ) {
			$model = afoideli_brands_model( $hit, $lang );
			return array(
				'main'    => afoideli_family_view( 'brands', array( 'afoideli_brands' => $model ) ),
				'head'    => afoideli_brands_head( $model, $frame ),
				'islands' => (object) array(),
			);
		}
	);
}

/** The sizes of the two picture slots, measured on the page from 320 to 1920 px (the lock, part 4). */
function afoideli_brands_sizes() {
	return array(
		'stage' => '(max-width: 760px) calc(100vw - 32px), (max-width: 1560px) 45vw, 710px',
		'card'  => '(max-width: 760px) 46vw, (max-width: 1050px) 30vw, (max-width: 1560px) 22.5vw, 350px',
	);
}

/**
 * The brand logos the theme holds, by brand id (assets/img/brands/<id>.svg|png|webp), read once per request.
 *
 * @return array<string, string> id → address.
 */
function afoideli_brands_logos() {
	static $logos = null;
	if ( null === $logos ) {
		$logos = array();
		foreach ( afoideli_home_logos() as $id => $file ) {
			$logos[ $id ] = get_template_directory_uri() . '/assets/img/brands/' . $file;
		}
	}
	return $logos;
}

/**
 * Cards of the listing tables as the view prints them: the address of the brand's page, the picture's address, the
 * logo, the categories' ids and words.
 *
 * @param array  $cards afoideli_listing_slice().
 * @param string $lang  "el" or "en".
 * @return array
 */
function afoideli_brands_dress( $cards, $lang ) {
	$prefix = 'en' === $lang ? '/en' : '';
	$logos  = afoideli_brands_logos();
	$out    = array();
	foreach ( $cards as $card ) {
		$picture = is_array( $card['picture'] ?? null ) ? $card['picture'] : array();
		$src     = (string) ( $picture['src'] ?? '' );
		$id      = (string) ( $card['id'] ?? '' );
		$kinds   = is_array( $card['kinds'] ?? null ) ? $card['kinds'] : array();
		$out[]   = array(
			'id'      => $id,
			'name'    => (string) ( $card['name'] ?? '' ),
			'initial' => (string) ( $card['initial'] ?? '' ),
			'path'    => $prefix . '/brands/' . (string) ( $card['slug'] ?? $id ),
			'kinds'   => array_map( 'strval', array_column( $kinds, 0 ) ),
			'words'   => array_map( 'strval', array_column( $kinds, 1 ) ),
			'work'    => (string) ( $card['work'] ?? '' ),
			'logo'    => $logos[ $id ] ?? '',
			'picture' => array(
				'url'      => '' !== $src ? afoideli_family_media( $src ) : '',
				'width'    => (int) ( $picture['width'] ?? 0 ),
				'height'   => (int) ( $picture['height'] ?? 0 ),
				'alt'      => (string) ( $picture['alt'] ?? '' ),
				'position' => (string) ( $picture['position'] ?? '' ),
			),
		);
	}
	return $out;
}

/**
 * The names of the owner's line of brands that have no brand record (D-120): plain text, no link, no category, no
 * picture; the logo where the theme holds one. From the frame's prepared data, never from a list in code.
 *
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_brands_unlinked( $lang ) {
	$home  = afoideli_frame_prepared( $lang )['home'] ?? array();
	$logos = afoideli_brands_logos();
	$out   = array();
	foreach ( (array) ( $home['brands'] ?? array() ) as $brand ) {
		if ( ! is_array( $brand ) || isset( $brand['href'] ) || '' === trim( (string) ( $brand['name'] ?? '' ) ) ) {
			continue;
		}
		$name  = (string) $brand['name'];
		$out[] = array(
			'id'      => (string) ( $brand['id'] ?? '' ),
			'name'    => $name,
			'initial' => mb_strtoupper( mb_substr( afoideli_listing_plain_key( $name ), 0, 1, 'UTF-8' ), 'UTF-8' ),
			'path'    => '',
			'kinds'   => array(),
			'words'   => array(),
			'work'    => '',
			'logo'    => $logos[ (string) ( $brand['id'] ?? '' ) ] ?? '',
			'picture' => array(
				'url'      => '',
				'width'    => 0,
				'height'   => 0,
				'alt'      => '',
				'position' => '',
			),
		);
	}
	return $out;
}

/**
 * Prints the caption of an entry's picture: the maker's logo where the theme holds one (decorative: the name stays in
 * the HTML beside it), else its written name; and the name of the collection the picture comes from, where known.
 *
 * @param array $entry afoideli_brands_dress().
 */
function afoideli_brands_credit( $entry ) {
	echo '<span class="makers-credit">';
	if ( '' !== $entry['logo'] ) {
		echo '<img loading="lazy" src="' . esc_url( $entry['logo'] ) . '" alt="" class="makers-mark">';
	}
	echo '<span class="makers-credit-name' . ( '' !== $entry['logo'] ? ' ad-sr' : '' ) . '">' . esc_html( $entry['name'] ) . '</span>';
	if ( '' !== $entry['work'] ) {
		echo '<span class="makers-work type-body-sm">' . esc_html( $entry['work'] ) . '</span>';
	}
	echo '</span>';
}

/**
 * Prints some entries (views/brands-card.php): the one markup of an entry, in the first HTML and in later answers.
 * The initial is printed only where it changes from the entry before.
 *
 * @param array  $entries afoideli_brands_dress() or afoideli_brands_unlinked().
 * @param array  $labels  afoideli_brands_labels().
 * @param string $last    The initial of the entry before the first.
 */
function afoideli_brands_print_cards( $entries, $labels, $last = '' ) {
	foreach ( $entries as $afoideli_brands_card ) {
		$afoideli_brands_l      = $labels;
		$afoideli_brands_letter = $afoideli_brands_card['initial'] === $last ? '' : $afoideli_brands_card['initial'];
		$last                   = $afoideli_brands_card['initial'];
		include get_template_directory() . '/views/brands-card.php';
	}
}

/**
 * The plugin's filter afoideli_listing_cards_html: the entries the page's script asks for after the first HTML (a
 * search or a category over a list longer than one page), printed by the same view.
 *
 * @param string|null $html  What an earlier family answered.
 * @param array       $cards The cards.
 * @param array       $args  family, lang, sub, kind, filters, offset.
 * @return string|null
 */
function afoideli_brands_cards_html( $html, $cards, $args ) {
	unset( $html );
	$lang = (string) $args['lang'];
	ob_start();
	afoideli_brands_print_cards( afoideli_brands_dress( $cards, $lang ), afoideli_brands_labels( $lang ) );
	return (string) ob_get_clean();
}

/**
 * Everything the view prints: one batch of the list (the page the address names), the unlinked names on the first
 * page, the category choices, the opening picture and the invitation. Read from the listing tables and the frame's
 * prepared data: no record is read.
 *
 * @param array  $hit  afoideli_brands_route().
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_brands_model( $hit, $lang ) {
	$labels     = afoideli_brands_labels( $lang );
	$definition = afoideli_family_definition( AFOIDELI_BRANDS_FAMILY );
	$list       = $hit['list'];
	$prefix     = 'en' === $lang ? '/en' : '';
	$path       = $prefix . '/brands';
	$batch      = afoideli_family_batch( AFOIDELI_BRANDS_FAMILY );
	$number     = (int) $hit['number'];
	$total      = (int) ( $list['totals']['brand'] ?? 0 );
	$offset     = ( $number - 1 ) * $batch;
	$cards      = afoideli_brands_dress( $total > 0 ? afoideli_listing_slice( $definition, $list, 'brand', $offset, $batch ) : array(), $lang );
	$next       = $offset + count( $cards ) < $total ? $path . '/page/' . ( $number + 1 ) : '';

	// The unlinked names: on the first page, in the alphabet when the whole list is on it, else after it.
	$entries  = $cards;
	$unlinked = 1 === $number ? afoideli_brands_unlinked( $lang ) : array();
	if ( array() !== $unlinked ) {
		$entries = array_merge( $cards, $unlinked );
		if ( '' === $next ) {
			usort(
				$entries,
				static function ( $a, $b ) use ( $lang ) {
					return afoideli_listing_compare( $a['name'], $b['name'], $lang ) ?: strcmp( $a['id'], $b['id'] );
				}
			);
		}
	}

	// The categories: those the listing offers (two or more), in the taxonomy's order, each with its id and choice.
	$kinds = array();
	if ( ! empty( $list['offered']['category'] ) ) {
		foreach ( afoideli_listing_all_choices( $definition, $list, 'category', AFOIDELI_BRANDS_SHORT_LIST ) as $choice ) {
			if ( '' !== $choice['sample'] ) {
				$kinds[] = array(
					'id'     => $choice['sample'],
					'choice' => (int) $choice['id'],
					'label'  => $choice['text'],
				);
			}
		}
	}

	// The opening picture: the first entry of the page that has one. It gives no maker priority in the alphabet.
	$feature = null;
	foreach ( $cards as $card ) {
		if ( '' !== $card['picture']['url'] ) {
			$feature = $card;
			break;
		}
	}

	return array(
		'lang'     => $lang,
		'langs'    => $hit['langs'],
		'labels'   => $labels,
		'name'     => $labels['title'],
		'path'     => $path,
		'here'     => 1 === $number ? $path : $path . '/page/' . $number,
		'number'   => $number,
		'batch'    => $batch,
		'other'    => $hit['other'],
		'total'    => $total,
		'offset'   => $offset,
		'cards'    => $cards,
		'entries'  => $entries,
		'next'     => $next,
		'kinds'    => $kinds,
		'feature'  => $feature,
		'home'     => array(
			'label' => afoideli_word( $lang, 'site.common.home', 'en' === $lang ? 'Home' : 'Αρχική' ),
			'path'  => '' === $prefix ? '/' : '/en',
		),
		'trail'    => afoideli_word( $lang, 'site.shell.breadcrumb', 'en' === $lang ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' ),
		'listing'  => array(
			'url'   => rest_url( 'afd/v1/listing/' . AFOIDELI_BRANDS_FAMILY ),
			'build' => (int) $list['build'],
		),
		'assist'   => afoideli_family_assist( $lang ),
	);
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * The page's head: title and description (the existing site words), the canonical address of each page of the list,
 * the other language where its list is as long, Open Graph with the opening picture, its preload, and the JSON-LD.
 *
 * @param array $model afoideli_brands_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_brands_head( $model, $frame ) {
	$labels      = $model['labels'];
	$later       = $model['number'] > 1;
	$page_words  = sprintf( $labels['page'], $model['number'] );
	$title       = $model['name'] . ( $later ? ' · ' . $page_words : '' ) . ' · ' . $labels['business'];
	$description = afoideli_word( $model['lang'], 'site.brandsPage.deck', '' );
	if ( $later && '' !== $description ) {
		$description .= ' ' . ucfirst( $page_words ) . '.';
	}
	$picture = null;
	if ( null !== $model['feature'] ) {
		$picture = array(
			'url'    => $model['feature']['picture']['url'],
			'width'  => $model['feature']['picture']['width'],
			'height' => $model['feature']['picture']['height'],
			'alt'    => $model['feature']['picture']['alt'],
		);
	}
	$paths = array(
		'el' => '/brands' . ( $later ? '/page/' . $model['number'] : '' ),
		'en' => '/en/brands' . ( $later ? '/page/' . $model['number'] : '' ),
	);
	$there = is_array( $model['other'] ) ? (int) ( $model['other']['totals']['brand'] ?? 0 ) : 0;
	$langs = count( $model['langs'] ) > 1 && ( ! $later || ( $model['number'] - 1 ) * $model['batch'] < $there ) ? array( 'el', 'en' ) : array( $model['lang'] );
	return afoideli_family_head(
		$frame,
		array(
			'title'         => $title,
			'description'   => $description,
			'path'          => $model['here'],
			'alternates'    => afoideli_family_alternates( $paths, $langs ),
			'picture'       => $picture,
			'og'            => 'list-optional',
			'preload'       => null !== $picture ? $picture['url'] : null,
			'preload_width' => null !== $picture ? $picture['width'] : 0,
			'preload_sizes' => afoideli_brands_sizes()['stage'],
			'priority'      => true,
			'ld'            => static function ( $description, $canonical, $picture ) use ( $model ) {
				return afoideli_brands_structured_data( $model, $description, $canonical, $picture );
			},
		)
	);
}

/**
 * The structured data: a CollectionPage whose main entity is the ItemList of the makers this page links, each by its
 * name and page, numbered from the page's offset, with the whole list's length; and a BreadcrumbList matching the trail.
 * Nothing sold: no Product, Offer, price, availability, rating or review.
 *
 * @param array      $model       afoideli_brands_model().
 * @param string     $description The page's description.
 * @param string     $canonical   The page's address.
 * @param array|null $picture     The social picture.
 * @return array
 */
function afoideli_brands_structured_data( $model, $description, $canonical, $picture ) {
	$page = array(
		'@type'      => 'CollectionPage',
		'@id'        => $canonical . '#page',
		'url'        => $canonical,
		'name'       => $model['name'],
		'inLanguage' => $model['lang'],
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
			afoideli_family_breadcrumb(
				array(
					$model['home'],
					array(
						'label' => $model['name'],
						'path'  => null,
					),
				),
				$canonical
			),
		)
	);
}
