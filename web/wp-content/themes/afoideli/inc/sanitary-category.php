<?php
/**
 * The sanitary category page family (docs/design/pages/SANITARY_CATEGORY.md): /categories/sanitary/ and
 * /en/categories/sanitary/, and one page for each sub-category of the taxonomy, /categories/sanitary/<sub>/ (Toilets,
 * Bidets, Washbasins, Bathtubs), drawn from the collections and products whose category is sanitary. A sub-category added
 * to content/taxonomy/categories.json gets its page and its link.
 *
 * How it joins the theme: on the shared base (inc/family.php, D-115), as the tiles category does (D-093, D-105). The
 * base asks afoideli_sanitary_route() for the router's filter afoideli_family_route; it answers where the plugin's
 * listing tables hold the family in the request's language and the whole category holds a collection, and
 * afoideli_sanitary_page() then builds a page record of the shape of a page of the pack, which the router hands to
 * views/pack-page.php. `main` is views/sanitary-category.php, each card views/sanitary-category-card.php; the sheet is
 * built on the tiles category's.
 *
 * What the page reads (D-103, D-107): only the listing tables (the plugin's inc/listing.php, filled at import by the
 * mapping inc/listing/families/sanitary-category.php, where the rules of cards, membership, filters and order now
 * live) and the terms of the category and its sub-categories. No request reads a record. The first HTML holds one
 * batch of each list (the budgets file's `batch`) and a plain link to the next page of each, …/page/<n> for the
 * collections and …/products/page/<n> for the products; a selection, the rest of a list, a group's choices and a
 * product's finish chart are asked of the route GET /wp-json/afd/v1/listing/sanitary-category by the page's script.
 *
 * Every sub-category has a page and a link, by the owner's word ("add a bathtub category"): one that holds nothing says
 * so and is kept out of search engines (D-101). The listing tables hold no list for it; its page is answered from the
 * terms alone.
 *
 * Nothing here writes to the database. No record is named.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it. */
const AFOIDELI_SANITARY_FAMILY = 'sanitary-category';

/** The category this family draws: an id of content/taxonomy/categories.json, not a record. */
const AFOIDELI_SANITARY_CATEGORY = 'sanitary';

/**
 * The family's interface words, from the proposal's "Interface wording for approval". Content never comes from here.
 *
 * @param string $lang "el" or "en".
 * @return array<string, mixed>
 */
function afoideli_sanitary_labels( $lang ) {
	$el = array(
		'all'            => 'Όλα',
		'card_size'      => 'Μέγεθος καρτών',
		'larger'         => 'Μεγαλύτερες κάρτες',
		'smaller'        => 'Μικρότερες κάρτες',
		'columns'        => 'Στήλες',
		'views'          => 'Προβολή καταλόγου',
		'collections'    => 'Συλλογές',
		'products'       => 'Προϊόντα',
		'filters'        => 'Φίλτρα',
		'more'           => 'Περισσότερα ',
		'search'         => 'Αναζήτηση',
		'line'           => 'Τύπος',
		'maker'          => 'Εργοστάσιο',
		'set'            => 'Συλλογή',
		'all_sets'       => 'Όλες οι συλλογές',
		'finish'         => 'Φινίρισμα',
		'kind'           => 'Είδος',
		'mount'          => 'Τοποθέτηση',
		'query'          => 'Όνομα, τύπος ή κωδικός',
		'example'        => 'π.χ. %s',
		'search_line'    => 'Αναζήτηση στον τύπο',
		'search_finish'  => 'Αναζήτηση φινιρίσματος',
		'apply'          => 'Προβολή αποτελεσμάτων',
		'clear'          => 'Καθαρισμός',
		'remove'         => 'Αφαίρεση',
		'close'          => 'Κλείσιμο',
		'no_options'     => 'Δεν βρέθηκαν επιλογές.',
		'empty'          => 'Δεν βρέθηκαν προϊόντα για αυτές τις επιλογές.',
		'single'         => 'προϊόν',
		'plural'         => 'προϊόντα',
		'finish_one'     => '%d φινίρισμα',
		'finish_other'   => '%d φινιρίσματα',
		'products_one'   => '%d προϊόν',
		'products_other' => '%d προϊόντα',
		'coll_one'       => '%d συλλογή',
		'coll_other'     => '%d συλλογές',
		'more_c'         => 'Περισσότερες συλλογές',
		'more_p'         => 'Περισσότερα προϊόντα',
		'view_product'   => 'Δείτε το προϊόν',
		'view_set'       => 'Δείτε τη συλλογή',
		'set_products'   => 'Προϊόντα συλλογής',
		'finish_note'    => 'Τα δείγματα δείχνουν την επιλογή σας. Οι φωτογραφίες μπορεί να δείχνουν άλλο φινίρισμα.',
		'none_yet'       => 'Δεν υπάρχουν ακόμη %s στον κατάλογο.',
		'back_all'       => 'Όλα τα είδη υγιεινής',
		'description'    => '%1$s: %2$s των %3$s.',
		'and'            => 'και',
		'pending'        => 'Εικόνα σε αναμονή',
		'save'           => 'Προσθήκη στη λίστα επιλογών',
		'business'       => 'Αφοί Δελή',
		'page'           => 'σελίδα %d',
		'failed'         => 'Η φόρτωση δεν ολοκληρώθηκε. Δοκιμάστε ξανά.',
	);
	$en = array(
		'all'            => 'All',
		'card_size'      => 'Card size',
		'larger'         => 'Larger cards',
		'smaller'        => 'Smaller cards',
		'columns'        => 'Columns',
		'views'          => 'Catalogue view',
		'collections'    => 'Collections',
		'products'       => 'Products',
		'filters'        => 'Filters',
		'more'           => 'More ',
		'search'         => 'Search',
		'line'           => 'Type',
		'maker'          => 'Maker',
		'set'            => 'Collection',
		'all_sets'       => 'All collections',
		'finish'         => 'Finish',
		'kind'           => 'Kind',
		'mount'          => 'Mounting',
		'query'          => 'Name, type or code',
		'example'        => 'e.g. %s',
		'search_line'    => 'Search type lines',
		'search_finish'  => 'Search finishes',
		'apply'          => 'Show results',
		'clear'          => 'Clear all',
		'remove'         => 'Remove',
		'close'          => 'Close',
		'no_options'     => 'No matching options.',
		'empty'          => 'No products match these choices.',
		'single'         => 'product',
		'plural'         => 'products',
		'finish_one'     => '%d finish',
		'finish_other'   => '%d finishes',
		'products_one'   => '%d product',
		'products_other' => '%d products',
		'coll_one'       => '%d collection',
		'coll_other'     => '%d collections',
		'more_c'         => 'More collections',
		'more_p'         => 'More products',
		'view_product'   => 'View product',
		'view_set'       => 'View collection',
		'set_products'   => 'Collection products',
		'finish_note'    => 'Swatches show your selection. Photos may show another finish.',
		'none_yet'       => 'There are no %s in the catalogue yet.',
		'back_all'       => 'All sanitary ware',
		'description'    => '%1$s: %2$s by %3$s.',
		'and'            => 'and',
		'pending'        => 'Image pending',
		'save'           => 'Add to saved list',
		'business'       => 'Afoi Deli',
		'page'           => 'page %d',
		'failed'         => 'Loading did not finish. Try again.',
	);
	$labels = 'en' === $lang ? $en : $el;
	// The names of the filter groups are the listing mapping's, written once (the plugin's
	// inc/listing/families/sanitary-category.php).
	$definition = afoideli_family_definition( AFOIDELI_SANITARY_FAMILY );
	foreach ( array( 'line' => 'line', 'finish' => 'finish', 'kind' => 'kind', 'mount' => 'mount', 'maker' => 'maker', 'set' => 'set' ) as $key => $facet ) {
		if ( isset( $definition['facets'][ $facet ]['label'][ 'en' === $lang ? 'en' : 'el' ] ) ) {
			$labels[ $key ] = (string) $definition['facets'][ $facet ]['label'][ 'en' === $lang ? 'en' : 'el' ];
		}
	}
	// The site's own words where the theme already has them.
	$labels['save']    = afoideli_word( $lang, 'ds.save', $labels['save'] );
	$labels['pending'] = afoideli_word( $lang, 'ds.imagePending', $labels['pending'] );
	return $labels;
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * The page a request asks for, or null: the plugin is active and its listing tables hold the family in the request's
 * language; the path is /categories/sanitary or /categories/sanitary/<sub>, alone or followed by a page of one of its
 * two lists (…/page/<n> for the collections, …/products/page/<n> for the products, n from 2); the category (and the
 * sub-category) has a term in the language; the whole category holds a collection; and the page of the list exists. A
 * sub-category's page answers whatever it holds (D-101): one that holds nothing has no list in the tables and no later
 * page.
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ category, sub, subs, list, langs, view, number, other ].
 */
function afoideli_sanitary_route( $request ) {
	static $hits = array();
	if ( ! function_exists( 'afoideli_listing_list' ) || ! is_array( $request ) || ! isset( $request['key'], $request['lang'] ) ) {
		return null;
	}
	$slug = '[a-z0-9]+(?:-[a-z0-9]+)*';
	if ( ! preg_match( '#^/categories/' . AFOIDELI_SANITARY_CATEGORY . '(?:/(?!(?:page|products|collections)(?:/|$))(' . $slug . '))?(?:/(products))?(?:/page/([1-9][0-9]{0,4}))?$#', (string) $request['key'], $match ) ) {
		return null;
	}
	$lang   = (string) $request['lang'];
	$sub    = isset( $match[1] ) && '' !== $match[1] ? $match[1] : null;
	$view   = isset( $match[2] ) && '' !== $match[2] ? 'product' : 'collection';
	$number = isset( $match[3] ) && '' !== $match[3] ? (int) $match[3] : 1;
	// The first page of a list has one address, the page's own.
	if ( ( isset( $match[3] ) && 1 === $number ) || ( 'product' === $view && ! isset( $match[3] ) ) ) {
		return null;
	}
	$key = $lang . ':' . ( $sub ?? '' ) . ':' . $view . ':' . $number;
	if ( array_key_exists( $key, $hits ) ) {
		return $hits[ $key ];
	}
	$hits[ $key ] = null;
	$home         = afoideli_listing_list( AFOIDELI_SANITARY_FAMILY, $lang, '' );
	if ( null === $home || empty( $home['totals']['collection'] ) ) {
		return null;
	}
	$category = afoideli_family_term( AFOIDELI_SANITARY_CATEGORY, $lang );
	if ( null === $category ) {
		return null;
	}
	$subs = afoideli_family_subs( $category, AFOIDELI_SANITARY_CATEGORY );
	if ( null !== $sub && ! isset( $subs[ $sub ] ) ) {
		return null;
	}
	$list = null === $sub ? $home : afoideli_listing_list( AFOIDELI_SANITARY_FAMILY, $lang, $sub );
	if ( null !== $list && empty( $list['totals']['product'] ) && empty( $list['totals']['collection'] ) ) {
		$list = null;
	}
	if ( $number > 1 && ( null === $list || ( $number - 1 ) * afoideli_family_batch( AFOIDELI_SANITARY_FAMILY ) >= (int) ( $list['totals'][ $view ] ?? 0 ) ) ) {
		return null;
	}
	// The other language: its term of the page, and a collection in the whole category.
	$langs = array( $lang );
	$other = 'el' === $lang ? 'en' : 'el';
	$there = afoideli_listing_list( AFOIDELI_SANITARY_FAMILY, $other, '' );
	if ( null !== $there && ! empty( $there['totals']['collection'] ) && null !== afoideli_family_term( null === $sub ? AFOIDELI_SANITARY_CATEGORY : AFOIDELI_SANITARY_CATEGORY . '/' . $sub, $other ) ) {
		$langs[] = $other;
	}
	$hits[ $key ] = array(
		'category' => $category,
		'sub'      => $sub,
		'subs'     => $subs,
		'list'     => $list,
		'langs'    => $langs,
		'view'     => $view,
		'number'   => $number,
		'other'    => null === $sub ? $there : ( null !== $there ? afoideli_listing_list( AFOIDELI_SANITARY_FAMILY, $other, $sub ) : null ),
	);
	return $hits[ $key ];
}

afoideli_family_register(
	AFOIDELI_SANITARY_FAMILY,
	array(
		'route'   => 'afoideli_sanitary_route',
		'page'    => 'afoideli_sanitary_page',
		// A page of a list that does not exist (past its end, or the first page under a second address) is Not found.
		'missing' => static function ( $request ) {
			return function_exists( 'afoideli_listing_list' ) && preg_match( '#^/categories/' . AFOIDELI_SANITARY_CATEGORY . '(?:/[a-z0-9-]+(?:/products(?:/page/[0-9]+)?|/page/[0-9]+)?|/products(?:/page/[0-9]+)?|/page/[0-9]+)$#', (string) ( $request['key'] ?? '' ) );
		},
		// The tiles category's sheet first: the sanitary pages are built on it.
		'after'   => 'tile-category',
		'listing' => true,
		'cards'   => 'afoideli_sanitary_cards_html',
	)
);

// ------------------------------------------------------------------------------------------------- the page

/**
 * Hooks the router calls: the page record, of the shape of a page of the pack. Null when the frame of the language cannot
 * be read: the router then goes on as before.
 *
 * @param array $hit     afoideli_sanitary_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_sanitary_page( $hit, $request ) {
	return afoideli_family_page(
		AFOIDELI_SANITARY_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit ) {
			$model = afoideli_sanitary_model( $hit, $lang );
			return array(
				'main'    => afoideli_family_view( 'sanitary-category', array( 'afoideli_sanitary' => $model ) ),
				'head'    => afoideli_sanitary_head( $model, $frame ),
				'islands' => new \stdClass(),
			);
		}
	);
}

/**
 * A Greek card should not repeat its type in English. Keep model tokens, numbers and named systems,
 * translating only recognisable descriptions. A broad type such as "wall-hung washbasins" cannot
 * distinguish a basin with a shelf from its sibling. Keep the original name if a phrase is unknown.
 *
 * @param string $name Product name.
 * @param string $type Product's localised type.
 * @param string $collection Collection already named by the page or the card.
 * @param string $lang Card language.
 * @return string
 */
function afoideli_sanitary_card_title( $name, $type, $collection, $lang ) {
	if ( 'el' !== $lang || ! preg_match( '/\p{Greek}/u', $type ) ) {
		return $name;
	}
	$prefix = $collection . ' ';
	$part   = '' !== $collection && 0 === strpos( $name, $prefix ) ? substr( $name, strlen( $prefix ) ) : $name;
	$terms  = array(
		'back to wall one hole bidet'               => 'Επιδαπέδιο μπιντέ μίας οπής',
		'wall-hung one hole bidet'                  => 'Κρεμαστό μπιντέ μίας οπής',
		'semi-recessed square washbasin'            => 'Τετράγωνος ημιεντοιχιζόμενος νιπτήρας',
		'semi-recessed round washbasin'             => 'Στρογγυλός ημιεντοιχιζόμενος νιπτήρας',
		'undercounter oval washbasin'               => 'Οβάλ υποκαθήμενος νιπτήρας',
		'undercounter rectangular washbasin'        => 'Ορθογώνιος υποκαθήμενος νιπτήρας',
		'back to wall toilet'                       => 'Επιδαπέδια λεκάνη',
		'wall-hung toilet'                          => 'Κρεμαστή λεκάνη',
		'wall-hung toilet - rimless'                => 'Κρεμαστή λεκάνη χωρίς χείλος',
		'ceramic shelf with basins'                 => 'Κεραμικό ράφι νιπτήρα',
		'wall-hung single-hole washbasin'           => 'Κρεμαστός νιπτήρας μίας οπής',
		'wall-hung single-hole washbasin with shelf' => 'Κρεμαστός νιπτήρας μίας οπής με ράφι',
		'with floor-standing cabinet'               => 'Με επιδαπέδιο έπιπλο',
		'with wall-mounted cabinet'                 => 'Με κρεμαστό έπιπλο',
	);
	if ( preg_match( '/^(?:(\d+) )?(.+)$/u', $part, $match ) && isset( $terms[ strtolower( $match[2] ) ] ) ) {
		$label = $terms[ strtolower( $match[2] ) ];
		return '' === $match[1] ? $label : trim( $collection . ' ' . $match[1] ) . ' · ' . $label;
	}
	if ( preg_match( '/^(on top or )?wall-hung rectangular washbasin (\d+)$/i', $part, $match ) ) {
		return ( '' === $match[1] ? 'Κρεμαστός' : 'Επικαθήμενος ή κρεμαστός' ) . ' ορθογώνιος νιπτήρας ' . $match[2];
	}
	if ( preg_match( '/^wall-hung wc (\d+) - rimless$/i', $part, $match ) ) {
		return 'Κρεμαστή λεκάνη ' . $match[1] . ' χωρίς χείλος';
	}
	if ( preg_match( '/^(.+?) (?:back to wall wc|wall[- ]hung (?:wc|bidet)|countertop (?:– wall hung )?basin|kit monoblock wc(?: \w+)?|soft-close cover for urinal|soft-closing (?:wrapping|slim) seat & cover)$/iu', $part, $match ) ) {
		return $match[1] . ' · ' . $type;
	}
	if ( preg_match( '/^(?:(?:integrated )?fitting for |floor module \d+ |freestanding washbasin with |(?:floor-standing|wall-hung) (?:bidet|wc|-)(?: |$)|(?:oval|pedestal|round freestanding) washbasin$)/i', $part ) ) {
		return $type;
	}
	return $name;
}

/**
 * A category finish is broader than a product option. Carry a unique match, never assume
 * an unchosen part of a pair, and only open a collection at a known palette key.
 *
 * @param array $card Listing card.
 * @return array URL suffixes by category choice id.
 */
function afoideli_sanitary_variants( $card ) {
	$links = array();
	foreach ( $card['links'] ?? array() as $id => $options ) {
		if ( 1 === count( $options ) ) {
			$links[ $id ] = '#finish=' . rawurlencode( (string) array_key_first( $options ) );
		}
	}
	$choices = array();
	$parts   = array();
	foreach ( $card['chart'] ?? array() as $entry ) {
		$part = afoideli_sanprod_part_of( afoideli_sanprod_material( array( 'group' => $entry[6] ?? $entry[4] ) ) );
		$key  = AFOIDELI_SANPROD_KEYS[ $part ];
		$parts[ $key ]          = true;
		$choices[ $entry[0] ][] = array( $key, rawurlencode( $entry[1] ) );
	}
	foreach ( $choices as $id => $options ) {
		if ( 1 === count( $options ) ) {
			list( $key, $option ) = $options[0];
			$links[ $id ]         = count( $parts ) > 1 ? '?' . $key . '=' . $option . '&sel=part' : '?fin=' . $option;
		}
	}
	return $links;
}

/**
 * Some cards of the listing tables made ready to print: each with its address and its pictures' addresses; a
 * collection with the count of its products on the page (or, for a selection, of those that match it); and, while
 * finishes are chosen, the swatches of the chosen ones a card holds: a product's own, in its chart's order, and a
 * collection's from its matching products, in the page's order, five at most (the approved script's rule, worked out
 * here since D-107).
 *
 * @param array  $cards   Cards of afoideli_listing_slice().
 * @param string $kind    "collection" or "product".
 * @param string $lang    "el" or "en".
 * @param array  $list    afoideli_listing_list() of the page.
 * @param array  $filters The chosen ids by group; empty on a page as first sent.
 * @param string $term    The search key of what was typed; empty on a page as first sent.
 * @return array
 */
function afoideli_sanitary_dress( $cards, $kind, $lang, $list, $filters = array(), $term = '' ) {
	$prefix     = 'en' === $lang ? '/en' : '';
	$definition = afoideli_family_definition( AFOIDELI_SANITARY_FAMILY );
	$tones      = array_map( 'intval', $filters['finish'] ?? array() );
	$picked     = array();
	if ( array() !== $tones && null !== $definition && array() !== $cards ) {
		if ( 'product' === $kind ) {
			$picked = afoideli_listing_card_rows( $definition, array_column( $cards, '_id' ), 'finish', $tones );
		} else {
			$picked = afoideli_listing_through_rows( $definition, $list, 'product', array_column( $cards, 'id' ), 'finish', $tones, $filters, (string) $term, 5 );
		}
	}
	$filtered = array() !== $filters || '' !== $term;
	foreach ( $cards as $at => $card ) {
		$card['kind_value']     = 'product' === $kind ? (string) ( $card['kind'] ?? '' ) : '';
		$card['kind']           = $kind;
		$card['path']           = $prefix . ( 'product' === $kind ? '/products/' : '/collections/' ) . $card['slug'];
		$card['picture']['url'] = afoideli_family_media( $card['picture']['src'] );
		if ( 1 === count( $tones ) ) {
			$card['path'] .= afoideli_sanitary_variants( $card )[ reset( $tones ) ] ?? '';
		}
		if ( 'collection' === $kind ) {
			$counts           = (array) ( $card['counts'] ?? array() );
			$card['count']    = $filtered ? (int) ( $card['_n'] ?? 0 ) : (int) ( $counts[ (string) $list['sub'] ] ?? 0 );
			$card['swatches'] = array_values( array_filter( array_map( 'afoideli_family_media', (array) $card['swatches'] ), 'strlen' ) );
			$card['choice']   = afoideli_listing_choice_id( AFOIDELI_SANITARY_FAMILY, $lang, 'set', (string) $card['id'] );
			$rows             = $picked[ (string) $card['id'] ] ?? array();
		} else {
			$parts = explode( ' · ', $card['line'], 2 );
			$title = afoideli_sanitary_card_title( $card['name'], $card['type'], $parts[1] ?? '', $lang );
			if ( $title !== $card['name'] ) {
				$card['name'] = $title;
				$card['type'] = '';
			}
			$card['facts'] = implode( ' · ', array_map( 'afoideli_sancol_size', explode( ' · ', $card['facts'] ) ) );
			$card['strip'] = array_values( array_filter( array_map( 'afoideli_family_media', (array) $card['strip'] ), 'strlen' ) );
			$rows          = array_slice( $picked[ (int) $card['_id'] ] ?? array(), 0, 5 );
			unset( $card['chart'] );
		}
		$card['picked'] = null;
		if ( array() !== $rows ) {
			$card['picked'] = array();
			foreach ( $rows as $row ) {
				$card['picked'][] = afoideli_family_media( $row[1] );
			}
		}
		$cards[ $at ] = $card;
	}
	return $cards;
}

/**
 * Prints some dressed cards (views/sanitary-category-card.php): the one markup of a card, in the first HTML and in every
 * later answer. Returns whether the first picture is still to come.
 *
 * @param array $cards  afoideli_sanitary_dress().
 * @param array $labels afoideli_sanitary_labels().
 * @param bool  $eager  Whether the first picture printed is the page's first (loaded at once).
 * @return bool
 */
function afoideli_sanitary_print_cards( $cards, $labels, $eager = false ) {
	foreach ( $cards as $afoideli_san_card ) {
		$afoideli_san_l     = $labels;
		$afoideli_san_eager = $eager && '' !== $afoideli_san_card['picture']['url'];
		include get_template_directory() . '/views/sanitary-category-card.php';
		$eager = $eager && '' === $afoideli_san_card['picture']['url'];
	}
	return $eager;
}

/**
 * The plugin's filter afoideli_listing_cards_html: the cards a page's script asks for after the first HTML, printed by
 * the same template.
 *
 * @param string|null $html  What an earlier family answered.
 * @param array       $cards The cards.
 * @param array       $args  family, lang, sub, kind, filters, offset, term.
 * @return string|null
 */
function afoideli_sanitary_cards_html( $html, $cards, $args ) {
	unset( $html );
	$list = afoideli_listing_list( AFOIDELI_SANITARY_FAMILY, (string) $args['lang'], (string) $args['sub'] );
	if ( null === $list ) {
		return '';
	}
	ob_start();
	afoideli_sanitary_print_cards( afoideli_sanitary_dress( $cards, (string) $args['kind'], (string) $args['lang'], $list, (array) $args['filters'], (string) ( $args['term'] ?? '' ) ), afoideli_sanitary_labels( (string) $args['lang'] ) );
	return (string) ob_get_clean();
}

/**
 * A product's finish chart, as its card's disclosure and the chart's dialog show it: each finish in the record's order
 * with its swatch, its name and its note, under its heading (`group`) where it has one. The approved markup; asked when
 * a visitor opens the chart (D-107), so the first HTML does not carry every chart of the page.
 *
 * @param array  $chart      The card's `chart`: [ choice, option, name, swatch, group, note ].
 * @param string $collection The site path of the product's collection, for the dialog's link; "" without one.
 */
function afoideli_sanitary_print_chart( $chart, $collection = '' ) {
	$group = null;
	$open  = false;
	echo '<div class="options"' . ( '' !== $collection ? ' data-collection="' . esc_url( afoideli_url( $collection ) ) . '"' : '' ) . '>';
	foreach ( $chart as $finish ) {
		if ( ! $open || $finish[4] !== $group ) {
			if ( $open ) {
				echo '</ul>';
			}
			$group = $finish[4];
			if ( '' !== $group ) {
				echo '<p class="palette-group">' . esc_html( $group ) . '</p>';
			}
			echo '<ul class="palette">';
			$open = true;
		}
		echo '<li data-tone="' . esc_attr( (string) $finish[0] ) . '" data-option="' . esc_attr( $finish[1] ) . '">';
		afoideli_sanitary_tone( afoideli_family_media( $finish[3] ), 44 );
		echo '<span>' . esc_html( $finish[2] );
		if ( '' !== $finish[5] ) {
			echo '<span class="ad-caption">' . esc_html( $finish[5] ) . '</span>';
		}
		echo '</span></li>';
	}
	if ( $open ) {
		echo '</ul>';
	}
	echo '</div>';
}

/**
 * A sample in its square frame (the proposal's `.tone`): decorative, its name printed beside it.
 *
 * @param string $src  The sample's address.
 * @param int    $size Its width and height.
 */
function afoideli_sanitary_tone( $src, $size ) {
	if ( '' === $src ) {
		return;
	}
	echo '<picture class="tone"><img src="' . esc_url( $src ) . '"' . afoideli_family_srcset_attrs( $src, 0, $size . 'px' ) . ' width="' . esc_attr( (string) $size ) . '" height="' . esc_attr( (string) $size ) . '" alt="" loading="lazy"></picture>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
}

/**
 * What a card's picture asks for (D-121): the `sizes` of the collections' and the products' cards, the same grid, as the
 * sheet draws them for each width of the screen, measured in Chrome from 320 to 1920 px on /categories/sanitary/
 * (docs/locks/sanitary-category.md, part 4). A sample asks for the size it is printed at, which is never less than
 * what the sheet draws. The first card's is the head's preload's too.
 *
 * @return string
 */
function afoideli_sanitary_sizes() {
	return '(max-width: 599px) calc(50vw - 23px), (max-width: 1050px) calc(30.9vw - 5px), (max-width: 1560px) calc(22.4vw + 1px), 350px';
}

/**
 * The plugin's filter afoideli_listing_detail_html: a product's finish chart, asked by the page's script.
 *
 * @param string|null $html What an earlier family answered.
 * @param array       $card The card's prepared values.
 * @param array       $args family, lang, sub, kind.
 * @return string|null
 */
function afoideli_sanitary_detail_html( $html, $card, $args ) {
	if ( AFOIDELI_SANITARY_FAMILY !== ( $args['family'] ?? null ) || 'product' !== ( $args['kind'] ?? null ) ) {
		return $html;
	}
	ob_start();
	$prefix = 'en' === ( $args['lang'] ?? 'el' ) ? '/en' : '';
	afoideli_sanitary_print_chart( (array) ( $card['chart'] ?? array() ), '' !== (string) ( $card['set_slug'] ?? '' ) ? $prefix . '/collections/' . $card['set_slug'] : '' );
	return (string) ob_get_clean();
}
add_filter( 'afoideli_listing_detail_html', 'afoideli_sanitary_detail_html', 10, 3 );

/**
 * Everything the template prints: the page's totals, its sub-categories, the first batch of each of its two lists (or
 * the page of a list the address asks for), which groups of filters it offers and the Finish heading's samples. Read
 * from the listing tables: no record is read, and what is read does not grow with the catalogue.
 *
 * @param array  $hit  afoideli_sanitary_route().
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_sanitary_model( $hit, $lang ) {
	$labels     = afoideli_sanitary_labels( $lang );
	$definition = afoideli_family_definition( AFOIDELI_SANITARY_FAMILY );
	$list       = $hit['list'];
	$prefix     = 'en' === $lang ? '/en' : '';
	$base       = $prefix . '/categories/' . AFOIDELI_SANITARY_CATEGORY;
	$sub        = null !== $hit['sub'] ? $hit['subs'][ $hit['sub'] ] : null;
	$path       = null === $sub ? $base : $base . '/' . $sub['id'];
	$batch      = afoideli_family_batch( AFOIDELI_SANITARY_FAMILY );
	$totals     = array(
		'collection' => null === $list ? 0 : (int) ( $list['totals']['collection'] ?? 0 ),
		'product'    => null === $list ? 0 : (int) ( $list['totals']['product'] ?? 0 ),
	);
	$empty      = 0 === $totals['product'];

	// The two lists, All opening on its collections and a sub-category on its products: each from its first card, but
	// the one whose page the address names.
	$order = null === $sub ? array( 'collection', 'product' ) : array( 'product', 'collection' );
	$views = array();
	foreach ( $order as $view ) {
		$number         = $view === $hit['view'] ? (int) $hit['number'] : 1;
		$offset         = ( $number - 1 ) * $batch;
		$cards          = ! $empty && $totals[ $view ] > 0 ? afoideli_listing_slice( $definition, $list, $view, $offset, $batch ) : array();
		$views[ $view ] = array(
			'cards'  => $empty ? array() : afoideli_sanitary_dress( $cards, $view, $lang, $list ),
			'total'  => $totals[ $view ],
			'offset' => $offset,
			'number' => $number,
			'next'   => $offset + count( $cards ) < $totals[ $view ] ? afoideli_family_sequence_path( $path, $view, $number + 1 ) : '',
		);
	}

	// The line of sub-categories: All, then every sub-category of the tree, in its order (D-101).
	$links = array(
		array(
			'label'   => $labels['all'],
			'path'    => $base,
			'current' => null === $sub,
		),
	);
	foreach ( $hit['subs'] as $id => $entry ) {
		$links[] = array(
			'label'   => $entry['name'],
			'path'    => $base . '/' . $id,
			'current' => null !== $sub && $sub['id'] === $id,
		);
	}

	// The makers of the page, by name, for its description: a short list.
	$makers = array();
	$hint   = array();
	if ( ! $empty ) {
		foreach ( afoideli_listing_all_choices( $definition, $list, 'maker', 200 ) as $maker ) {
			$makers[] = $maker['text'];
		}
		// The Finish heading's samples: four of the page's finishes, spread over its list (the approved script's rule).
		foreach ( afoideli_listing_spread( $definition, $list, 'finish', array(), '', 4 ) as $choice ) {
			$hint[] = afoideli_family_media( $choice['sample'] );
		}
	}

	return array(
		'lang'    => $lang,
		'langs'   => $hit['langs'],
		'labels'  => $labels,
		'name'    => $hit['category']->name,
		'sub'     => null === $sub ? null : array(
			'id'   => $sub['id'],
			'name' => $sub['name'],
		),
		'base'    => $base,
		'path'    => $path,
		'view'    => $hit['view'],
		'number'  => (int) $hit['number'],
		'here'    => afoideli_family_sequence_path( $path, $hit['view'], (int) $hit['number'] ),
		'other'   => $hit['other'],
		'home'    => array(
			'label' => afoideli_word( $lang, 'site.common.home', 'en' === $lang ? 'Home' : 'Αρχική' ),
			'path'  => '' === $prefix ? '/' : '/en',
		),
		'trail'   => afoideli_word( $lang, 'site.shell.breadcrumb', 'en' === $lang ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' ),
		'links'   => $links,
		'empty'   => $empty,
		'order'   => $order,
		'views'   => $views,
		'offered' => null === $list ? array() : $list['offered'],
		'makers'  => $makers,
		'hint'    => array_values( array_filter( $hint, 'strlen' ) ),
		'batch'   => $batch,
		'listing' => array(
			'url'   => rest_url( 'afd/v1/listing/' . AFOIDELI_SANITARY_FAMILY ),
			'build' => null === $list ? 0 : (int) $list['build'],
			'sub'   => null === $sub ? '' : $sub['id'],
		),
		'example' => afoideli_sanitary_example( $views, $labels ),
		'assist'  => afoideli_family_assist( $lang ),
	);
}

/**
 * The search field's example: the first collection's name and the first code among the products the page prints
 * («π.χ. Itaca, ITBI»), as the page prints them.
 *
 * @param array $views  The model's views.
 * @param array $labels afoideli_sanitary_labels().
 * @return string
 */
function afoideli_sanitary_example( $views, $labels ) {
	$parts = array();
	if ( isset( $views['collection']['cards'][0] ) && 1 === $views['collection']['number'] ) {
		$parts[] = $views['collection']['cards'][0]['name'];
	}
	foreach ( $views['product']['cards'] as $product ) {
		$code = trim( (string) strtok( $product['facts'], '·' ) );
		if ( '' !== $code && preg_match( '/^[A-Z0-9]{3,}$/', $code ) ) {
			$parts[] = $code;
			break;
		}
	}
	return array() === $parts ? '' : sprintf( $labels['example'], implode( ', ', $parts ) );
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * The page's heading as one line: «Είδη υγιεινής», or «Είδη υγιεινής · Λεκάνες» on a sub-category's page.
 *
 * @param array $model afoideli_sanitary_model().
 * @return string
 */
function afoideli_sanitary_heading( $model ) {
	return null === $model['sub'] ? $model['name'] : $model['name'] . ' · ' . $model['sub']['name'];
}

/**
 * The sentence of a page that holds nothing: «Δεν υπάρχουν ακόμη μπανιέρες στον κατάλογο.»
 *
 * @param array $model afoideli_sanitary_model().
 * @return string
 */
function afoideli_sanitary_none( $model ) {
	$name = null === $model['sub'] ? $model['name'] : $model['sub']['name'];
	return sprintf( $model['labels']['none_yet'], mb_strtolower( $name, 'UTF-8' ) );
}

/**
 * The words that tell a later page of a list from the first: «Συλλογές, σελίδα 2», «Products, page 3».
 *
 * @param array $model afoideli_sanitary_model().
 * @return string
 */
function afoideli_sanitary_page_words( $model ) {
	$labels = $model['labels'];
	return $labels[ 'product' === $model['view'] ? 'products' : 'collections' ] . ', ' . sprintf( $labels['page'], $model['number'] );
}

/**
 * The page's description, from what the page shows: its heading, the counts of its two lists and its makers; on a page
 * that holds nothing, its sentence. A later page of a list says which page it is.
 *
 * @param array $model afoideli_sanitary_model().
 * @return string
 */
function afoideli_sanitary_description( $model ) {
	if ( $model['empty'] ) {
		return afoideli_sanitary_none( $model );
	}
	$labels = $model['labels'];
	$counts = array( afoideli_family_count( $labels, 'coll', $model['views']['collection']['total'] ), afoideli_family_count( $labels, 'products', $model['views']['product']['total'] ) );
	$text   = sprintf( $labels['description'], afoideli_sanitary_heading( $model ), afoideli_family_series( $counts, $labels['and'] ), afoideli_family_series( $model['makers'], $labels['and'] ) );
	return $model['number'] > 1 ? $text . ' ' . afoideli_sanitary_page_words( $model ) . '.' : $text;
}

/**
 * The page's head, of the shape of a pack page's (inc/head.php prints it): title, description, canonical, the other
 * language, Open Graph, preloads, `noindex` and `ld` (the JSON-LD). Each page of a list is its own page: its own
 * canonical address, its own title, and the same page of the other language where that language's list is as long
 * (D-103). A page that holds nothing is never indexed (D-101).
 *
 * @param array $model afoideli_sanitary_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_sanitary_head( $model, $frame ) {
	$labels      = $model['labels'];
	$title       = ( null === $model['sub'] ? '' : $model['sub']['name'] . ' · ' ) . $model['name'] . ( $model['number'] > 1 ? ' · ' . afoideli_sanitary_page_words( $model ) : '' ) . ' · ' . $labels['business'];
	$description = afoideli_sanitary_description( $model );

	// The social picture: the first picture the page shows, in the order of its lists.
	$picture = null;
	foreach ( $model['order'] as $view ) {
		foreach ( $model['views'][ $view ]['cards'] as $card ) {
			if ( null === $picture && '' !== $card['picture']['url'] ) {
				$picture = $card['picture'];
			}
		}
	}
	$el = '/categories/' . AFOIDELI_SANITARY_CATEGORY . ( null === $model['sub'] ? '' : '/' . $model['sub']['id'] );
	return afoideli_family_head(
		$frame,
		array(
			'title'       => $title,
			'description' => $description,
			'path'        => $model['here'],
			'alternates'  => afoideli_family_alternates(
				array(
					'el' => afoideli_family_sequence_path( $el, $model['view'], $model['number'] ),
					'en' => afoideli_family_sequence_path( '/en' . $el, $model['view'], $model['number'] ),
				),
				afoideli_family_sequence_langs( $model, $model['view'] )
			),
			'picture'     => $picture,
			'og'          => 'list',
			'preload'       => null !== $picture ? $picture['url'] : null,
			'preload_width' => null !== $picture ? $picture['width'] : 0,
			'preload_sizes' => afoideli_sanitary_sizes(),
			'priority'    => true,
			'hidden'      => $model['empty'],
			'ld'          => static function ( $description, $canonical, $picture ) use ( $model ) {
				return afoideli_sanitary_structured_data( $model, $description, $canonical, $picture );
			},
		)
	);
}

/**
 * The structured data: a CollectionPage whose main entity is the list of the collections this page shows, each by its
 * maker, name and address and its place in the whole list, with the list's length as `numberOfItems` (D-103), and a
 * BreadcrumbList matching the trail. Nothing sold: no Product, Offer, price, availability, rating, GTIN or code. A page
 * that holds nothing has no list.
 *
 * @param array      $model       afoideli_sanitary_model().
 * @param string     $description The page's description.
 * @param string     $canonical   The page's address.
 * @param array|null $picture     The social picture.
 * @return array
 */
function afoideli_sanitary_structured_data( $model, $description, $canonical, $picture ) {
	$page = array(
		'@type'       => 'CollectionPage',
		'@id'         => $canonical . '#page',
		'url'         => $canonical,
		'name'        => afoideli_sanitary_heading( $model ),
		'description' => $description,
		'inLanguage'  => $model['lang'],
		'breadcrumb'  => array( '@id' => $canonical . '#breadcrumb' ),
	);
	if ( null !== $picture ) {
		$page['image'] = $picture['url'];
	}
	if ( ! $model['empty'] ) {
		$page['mainEntity'] = afoideli_family_collection_list( $model['views']['collection'] );
	}
	$crumbs = array(
		$model['home'],
		array(
			'label' => $model['name'],
			'path'  => $model['base'],
		),
	);
	if ( null !== $model['sub'] ) {
		$crumbs[] = array(
			'label' => $model['sub']['name'],
			'path'  => $model['path'],
		);
	}
	return afoideli_family_graph( array( $page, afoideli_family_breadcrumb( $crumbs, $canonical ) ) );
}
