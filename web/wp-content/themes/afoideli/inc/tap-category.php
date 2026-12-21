<?php
/**
 * The taps category page family (docs/design/pages/TAP_CATEGORY.md): /categories/taps/ and /en/categories/taps/, drawn
 * from the records of the collections and products whose category is taps, and the later pages of its two lists,
 * /categories/taps/page/<n>/ for the collections and /categories/taps/products/page/<n>/ for the products (D-106).
 *
 * How it joins the theme: on the shared base (inc/family.php, D-115), which joins it to the router's filter
 * afoideli_family_route (after the tile collection and before the pack), gives it its sheet and its scripts, and prints
 * its cards in the listing route's answers; afoideli_tcat_page() builds a page record of the shape of a page of the
 * pack (key, lang, head, css, pre, main, post, islands), which the router hands to views/pack-page.php. The frame is the
 * language's /__frame from the pack; `main` is views/tap-category.php; the assistance band under the lists is from
 * the shared frame settings (afoideli_family_assist()). With the plugin inactive, its listing tables
 * not built, or no term of the category in the language asked, nothing here answers and the pack's page stays.
 *
 * What the page lists is read from the shared listing system (D-103, D-104): the family's mapping in the plugin,
 * inc/listing/families/tap-category.php, holds the rules of the cards, the filters, the search and the order, run once
 * at import. A request reads the page's totals, a bounded batch of each list and the short lists of makers and uses;
 * no record is read. A card's markup is views/tap-category-card.php, printed in the first HTML and in every later
 * answer of the listing route.
 *
 * The head tags are the theme's, as for the tile collection (D-031): title, description, canonical, alternates, Open
 * Graph, robots and the JSON-LD are built here and printed by inc/head.php.
 *
 * Nothing here writes to the database.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it. */
const AFOIDELI_TCAT_FAMILY = 'tap-category';

/** The category this family draws: an id of content/taxonomy/categories.json, not a record. */
const AFOIDELI_TCAT_CATEGORY = 'taps';

/** The most makers and uses the page prints whole: short lists by nature, bounded here all the same. */
const AFOIDELI_TCAT_SHORT_LIST = 60;

/**
 * The family's interface words, from the specification's "Labels" table. Content never comes from here. The names of
 * the filter groups are the listing mapping's, written once; a use's word is its choice's.
 *
 * @param string $lang "el" or "en".
 * @return array<string, mixed>
 */
function afoideli_tcat_labels( $lang ) {
	$el = array(
		'intro'          => 'Οι Αφοί Δελή παρουσιάζουν συλλογές μπάνιου των %s.',
		'and'            => 'και',
		'views'          => 'Προβολή καταλόγου',
		'collections'    => 'Συλλογές',
		'products'       => 'Προϊόντα',
		'filters'        => 'Φίλτρα',
		'all'            => 'Όλες οι συλλογές',
		'reference'      => 'Κωδικός ή φινίρισμα',
		'example'        => 'π.χ. %s',
		'search_options' => 'Αναζήτηση στις επιλογές',
		'no_options'     => 'Δεν βρέθηκαν επιλογές.',
		'next_options'   => 'Περισσότερες επιλογές',
		'apply'          => 'Εμφάνιση',
		'clear'          => 'Καθαρισμός',
		'remove'         => 'Αφαίρεση',
		'more'           => 'Περισσότερα προϊόντα',
		'more_c'         => 'Περισσότερες συλλογές',
		'of'             => 'από',
		'projection'     => 'Προβολή',
		'options_one'    => '%d επιλογή',
		'options_other'  => '%d επιλογές',
		'finishes_one'   => '%s φινίρισμα',
		'finishes_other' => '%s φινιρίσματα',
		'products_one'   => '%d προϊόν',
		'products_other' => '%d προϊόντα',
		'empty'          => 'Δεν βρέθηκαν αποτελέσματα. Αφαιρέστε ένα φίλτρο ή αλλάξτε τον κωδικό.',
		'unassigned'     => 'Τα προϊόντα που βρέθηκαν δεν ανήκουν σε συλλογή.',
		'see_products'   => 'Δείτε τα προϊόντα',
		'pending'        => 'Εικόνα σε αναμονή',
		'page'           => 'σελίδα %d',
		'failed'         => 'Η φόρτωση δεν ολοκληρώθηκε. Δοκιμάστε ξανά.',
		'save'           => 'Προσθήκη στη λίστα επιλογών',
		'business'       => 'Αφοί Δελή',
	);
	$en = array(
		'intro'          => 'Explore bathroom fittings by %s at Afoi Deli.',
		'and'            => 'and',
		'views'          => 'Catalogue view',
		'collections'    => 'Collections',
		'products'       => 'Products',
		'filters'        => 'Filters',
		'all'            => 'All collections',
		'reference'      => 'Code or finish',
		'example'        => 'e.g. %s',
		'search_options' => 'Search options',
		'no_options'     => 'No matching options.',
		'next_options'   => 'More options',
		'apply'          => 'Show results',
		'clear'          => 'Clear all',
		'remove'         => 'Remove',
		'more'           => 'More products',
		'more_c'         => 'More collections',
		'of'             => 'of',
		'projection'     => 'Projection',
		'options_one'    => '%d option',
		'options_other'  => '%d options',
		'finishes_one'   => '%s finish',
		'finishes_other' => '%s finishes',
		'products_one'   => '%d product',
		'products_other' => '%d products',
		'empty'          => 'No matches. Remove a filter or change the code.',
		'unassigned'     => 'The matching products are listed individually.',
		'see_products'   => 'View products',
		'pending'        => 'Image pending',
		'page'           => 'page %d',
		'failed'         => 'Loading did not finish. Try again.',
		'save'           => 'Add to shortlist',
		'business'       => 'Afoi Deli',
	);
	$labels = 'en' === $lang ? $en : $el;
	// The names of the filter groups: the listing mapping's (the plugin's inc/listing/families/tap-category.php).
	$definition = afoideli_family_definition( AFOIDELI_TCAT_FAMILY );
	foreach ( array(
		'brand'      => 'maker',
		'collection' => 'set',
		'uses'       => 'use',
		'type'       => 'type',
		'finish'     => 'finish',
	) as $key => $facet ) {
		$labels[ $key ] = (string) ( $definition['facets'][ $facet ]['label'][ 'en' === $lang ? 'en' : 'el' ] ?? $facet );
	}
	// The site's own words where the theme already has them.
	$labels['save']    = afoideli_word( $lang, 'ds.save', $labels['save'] );
	$labels['pending'] = afoideli_word( $lang, 'ds.imagePending', $labels['pending'] );
	return $labels;
}

// ------------------------------------------------------------------------------------------------- the listing

/**
 * The small facts a choice carries in its sample (the mapping's afoideli_ltaps_sample()), or an empty array.
 *
 * @param string $sample A choice's sample.
 * @return array
 */
function afoideli_tcat_sample( $sample ) {
	$facts = '' !== (string) $sample ? json_decode( (string) $sample, true ) : null;
	return is_array( $facts ) ? $facts : array();
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * The page a request asks for, or null: the plugin is active and its listing tables hold the family in the request's
 * language; the path is /categories/taps, alone or followed by a later page of one of its two lists (…/page/<n> for
 * the collections, …/products/page/<n> for the products, n from 2); the category has a term in the language; and the
 * page of the list exists. Nothing here reads a record.
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ term, list, langs, view, number, other ].
 */
function afoideli_tcat_route( $request ) {
	static $hits = array();
	if ( ! function_exists( 'afoideli_listing_list' ) || ! is_array( $request ) || ! isset( $request['key'], $request['lang'] ) ) {
		return null;
	}
	if ( ! preg_match( '#^/categories/' . AFOIDELI_TCAT_CATEGORY . '(?:/(products))?(?:/page/([1-9][0-9]{0,4}))?$#', (string) $request['key'], $match ) ) {
		return null;
	}
	$lang   = (string) $request['lang'];
	$view   = isset( $match[1] ) && '' !== $match[1] ? 'product' : 'collection';
	$number = isset( $match[2] ) && '' !== $match[2] ? (int) $match[2] : 1;
	// The first page of a list has one address, the page's own.
	if ( ( isset( $match[2] ) && 1 === $number ) || ( 'product' === $view && ! isset( $match[2] ) ) ) {
		return null;
	}
	$key = $lang . ':' . $view . ':' . $number;
	if ( array_key_exists( $key, $hits ) ) {
		return $hits[ $key ];
	}
	$hits[ $key ] = null;
	$list         = afoideli_listing_list( AFOIDELI_TCAT_FAMILY, $lang );
	$term         = afoideli_family_term( AFOIDELI_TCAT_CATEGORY, $lang );
	if ( null === $list || null === $term ) {
		return null;
	}
	if ( $number > 1 && ( $number - 1 ) * afoideli_family_batch( AFOIDELI_TCAT_FAMILY ) >= (int) ( $list['totals'][ $view ] ?? 0 ) ) {
		return null;
	}
	// The other language: its term and its list.
	$langs = array( $lang );
	$other = 'el' === $lang ? 'en' : 'el';
	$there = afoideli_listing_list( AFOIDELI_TCAT_FAMILY, $other );
	if ( null !== $there && null !== afoideli_family_term( AFOIDELI_TCAT_CATEGORY, $other ) ) {
		$langs[] = $other;
	}
	sort( $langs );
	$hits[ $key ] = array(
		'term'   => $term,
		'list'   => $list,
		'langs'  => $langs,
		'view'   => $view,
		'number' => $number,
		'other'  => $there,
	);
	return $hits[ $key ];
}

afoideli_family_register(
	AFOIDELI_TCAT_FAMILY,
	array(
		'route'   => 'afoideli_tcat_route',
		'page'    => 'afoideli_tcat_page',
		// A page of a list that does not exist (past its end, or the first page under a second address) is Not found
		// too, rather than WordPress's own paged archive of the term.
		'missing' => static function ( $request ) {
			return function_exists( 'afoideli_listing_list' ) && is_array( $request ) && preg_match( '#^/categories/' . AFOIDELI_TCAT_CATEGORY . '(?:/products(?:/page/[0-9]+)?|/page/[0-9]+)$#', (string) ( $request['key'] ?? '' ) );
		},
		'listing' => true,
		'cards'   => 'afoideli_tcat_cards_html',
	)
);

// ------------------------------------------------------------------------------------------------- the page

/**
 * Hooks the router calls: the page record of the category, of the shape of a page of the pack. Null when the frame of
 * the language cannot be read: the router then goes on as before.
 *
 * @param array $hit     afoideli_tcat_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_tcat_page( $hit, $request ) {
	return afoideli_family_page(
		AFOIDELI_TCAT_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit ) {
			$model = afoideli_tcat_model( $hit, $lang );
			return array(
				'main'    => afoideli_family_view( 'tap-category', array( 'afoideli_tcat' => $model ) ),
				'head'    => afoideli_tcat_head( $model, $frame ),
				'islands' => (object) $model['islands'],
			);
		}
	);
}

/**
 * A model can have a descriptive name alongside its code. In that case the printed type
 * may describe only the fixture served by the tap. Keep any numeric designation as printed.
 */
function afoideli_tcat_card_heading( $name, $type, $reference, $lang ) {
	$fallback = '' !== $type ? $type : $reference;
	if ( '' === $name || $name === $reference ) {
		return $fallback;
	}
	$name = str_replace( 'bathub mixer', 'bathtub mixer', $name );
	if ( 'en' === $lang ) {
		return '4 hole deck-mounted bathtub' === $name ? '4-hole deck-mounted bathtub tap' : $name;
	}
	$terms = array(
		'Washbasin mixer'                            => 'Μπαταρία νιπτήρα',
		'Bidet mixer'                                => 'Μπαταρία μπιντέ',
		'Wall-mtd spout'                             => 'Επίτοιχο στόμιο',
		'4 hole deck-mounted bathtub'                => 'Επιχείλια μπαταρία μπανιέρας τεσσάρων οπών',
		'Concealed shower-head'                      => 'Χωνευτή κεφαλή ντους',
		'Floor standing bathtub mixer'               => 'Επιδαπέδια μπαταρία μπανιέρας',
		'Floor standing washbasin mixer'             => 'Επιδαπέδια μπαταρία νιπτήρα',
		'Deck mounted control mixer'                 => 'Επιτραπέζιο χειριστήριο ανάμειξης',
		'Concealed washbasin mixer'                  => 'Εντοιχιζόμενη μπαταρία νιπτήρα',
		'Concealed bath/shower mixer'                => 'Εντοιχιζόμενη μπαταρία μπανιέρας και ντους',
		'Concealed thermostatic with 2 ways diverter' => 'Εντοιχιζόμενη θερμοστατική μπαταρία με εκτροπέα δύο εξόδων',
	);
	$term = preg_replace( '/ [0-9]+$/', '', $name );
	return isset( $terms[ $term ] ) ? $terms[ $term ] . substr( $name, strlen( $term ) ) : $fallback;
}

/**
 * Prepare the listing cards with links, pictures, facts and, for products, the save data. A filtered collection
 * carries `_n`, the number of its products matching the selection. Its first fact reads «N από M προϊόντα» when
 * only some match.
 *
 * @param array  $cards Cards of afoideli_listing_slice().
 * @param string $kind  "collection" or "product".
 * @param string $lang  "el" or "en".
 * @return array
 */
function afoideli_tcat_dress( $cards, $kind, $lang, $filters = array() ) {
	$tones = array_values( $filters['finish'] ?? array() );
	$labels = afoideli_tcat_labels( $lang );
	$prefix = 'en' === $lang ? '/en' : '';
	foreach ( $cards as $at => $card ) {
		$card['kind']           = $kind;
		$card['path']           = $prefix . ( 'product' === $kind ? '/products/' : '/collections/' ) . $card['slug'];
		$card['picture']['url'] = afoideli_family_media( $card['picture']['src'] );
		if ( 'collection' === $kind ) {
			$total = (int) $card['count'];
			$first = afoideli_family_count( $labels, 'products', $total );
			$n     = (int) ( $card['_n'] ?? 0 );
			$facts = array( $n > 0 && $n < $total ? $n . ' ' . $labels['of'] . ' ' . $first : $first );
			if ( '' !== $card['finishes'] ) {
				$facts[] = sprintf( '1' === $card['finishes'] ? $labels['finishes_one'] : $labels['finishes_other'], $card['finishes'] );
			} elseif ( '' !== $card['designer'] ) {
				$facts[] = $card['designer'];
			}
			$card['facts'] = $facts;
		} else {
			$facts = array();
			if ( '' !== $card['reach'] ) {
				$facts[] = $labels['projection'] . ' ' . $card['reach'];
			}
			if ( $card['options'] > 0 ) {
				$facts[] = afoideli_family_count( $labels, 'options', (int) $card['options'] );
			}
			// A code still identifies a specific mixer. Read its type before the reference, both in the
			// grid and in the shortlist. An uncoded record can still have a meaningful name.
			$card['facts']   = $facts;
			$card['heading'] = afoideli_tcat_card_heading( $card['name'], $card['type'], $card['reference'], $lang );
			$name = $card['heading'] === $card['reference'] ? $card['heading'] : $card['heading'] . ' · ' . $card['reference'];
			$card['saved'] = array(
				'item' => array(
					'id'    => $card['id'],
					'kind'  => 'model',
					'name'  => $name,
					'brand' => $card['line'],
					'href'  => $card['path'],
					'image' => '' !== $card['picture']['url'] ? $card['picture']['url'] : null,
				),
			);
		}
		// A family can cover several of a product's finishes. Only a single one is an orderable selection.
		$options = 1 === count( $tones ) ? ( $card['links'][ $tones[0] ] ?? array() ) : array();
		if ( 'product' === $kind && count( $options ) > 1 ) {
			// Of several, the card shows and opens the first, a photographed one before the rest (D-211). What the plus saves
			// stays the model: the visitor has not chosen between them.
			$pictured      = array_filter( $options, static fn( $option ) => ! empty( $option[2]['src'] ) );
			$first         = array() !== $pictured ? $pictured : $options;
			$card['path'] .= '?fin=' . rawurlencode( (string) array_key_first( $first ) );
			if ( array() !== $pictured ) {
				$photo           = reset( $pictured )[2];
				$photo['url']    = afoideli_family_media( $photo['src'] );
				$card['picture'] = $photo;
			}
		}
		if ( 1 === count( $options ) ) {
			$id            = (string) array_key_first( $options );
			$card['path'] .= '?fin=' . rawurlencode( $id );
			if ( 'product' === $kind ) {
				list( $label, $sample, $photo ) = array_pad( reset( $options ), 3, null );
				if ( ! empty( $photo['src'] ) ) {
					$photo['url']                   = afoideli_family_media( $photo['src'] );
					$card['picture']                = $photo;
					$card['saved']['item']['image'] = $photo['url'];
				}
				// A selected finish replaces the generic option count in a filtered grid.
				if ( $card['options'] > 0 ) {
					array_pop( $card['facts'] );
				}
				$card['facts'][] = $label;
				if ( empty( $photo['src'] ) && '' !== $card['picture']['url'] ) {
					$card['facts'][] = 'en' === $lang ? 'Model photo' : 'Φωτογραφία μοντέλου';
				}
				$card['saved']['item']['kind'] = 'selection';
				$card['saved']['item']['id']  .= '-' . $id;
				$card['saved']['item']['href'] = $card['path'];
				$card['saved']['item']['sel']  = $label;
				if ( $sample ) {
					if ( empty( $photo['src'] ) ) {
						$card['saved']['item']['image'] = afoideli_family_media( $sample );
					}
					$card['saved']['swatches'] = array( array( 'name' => $label, 'src' => afoideli_family_media( $sample ) ) );
				}
			}
		}
		$cards[ $at ] = $card;
	}
	return $cards;
}

/**
 * What each picture of the page asks for (D-121): the `sizes` of a collection's card, a product's card and a use's
 * shortcut, as the sheet draws them for each width of the screen, measured in Chrome from 320 to 1920 px on
 * /categories/taps/ (docs/locks/tap-category.md, part 4). The collection card's is the head's preload's too.
 *
 * @return array<string, string>
 */
function afoideli_tcat_sizes() {
	return array(
		'collection' => '(max-width: 760px) calc(50vw - 23px), (max-width: 1023px) 46.4vw, (max-width: 1553px) calc(30.4vw + 1px), 473px',
		'product'    => '(max-width: 760px) calc(50vw - 23px), (max-width: 1023px) 46.4vw, (max-width: 1050px) 30.4vw, (max-width: 1560px) calc(22.4vw + 1px), 350px',
		'use'        => '(max-width: 760px) calc(24.5vw - 13px), (max-width: 1320px) 10.4vw, 137px',
	);
}

/**
 * Prints some dressed cards (views/tap-category-card.php): the one markup of a card, in the first HTML and in every
 * later answer. Only product batches carry saves. Their indices start at zero in each batch.
 *
 * @param array $cards  afoideli_tcat_dress().
 * @param array $labels afoideli_tcat_labels().
 * @param bool  $eager  Whether the first picture printed is the page's first (loaded at once).
 */
function afoideli_tcat_print_cards( $cards, $labels, $eager = false ) {
	foreach ( $cards as $index => $afoideli_tcat_card ) {
		$afoideli_tcat_l     = $labels;
		$afoideli_tcat_eager = $eager && '' !== $afoideli_tcat_card['picture']['url'];
		$afoideli_tcat_save  = $index;
		include get_template_directory() . '/views/tap-category-card.php';
		$eager = $eager && '' === $afoideli_tcat_card['picture']['url'];
	}
}

/**
 * The plugin's filter afoideli_listing_cards_html: the cards a page's script asks for after the first HTML, printed by
 * the same template, followed by the props of their save toggles in a JSON block (`tcat-saves`) that the script reads:
 * a card fetched later has no place in the page's islands.
 *
 * @param string|null $html  What an earlier family answered.
 * @param array       $cards The cards.
 * @param array       $args  family, lang, sub, kind, filters, offset.
 * @return string|null
 */
function afoideli_tcat_cards_html( $html, $cards, $args ) {
	unset( $html );
	$lang  = (string) $args['lang'];
	$cards = afoideli_tcat_dress( $cards, (string) $args['kind'], $lang, $args['filters'] ?? array() );
	ob_start();
	afoideli_tcat_print_cards( $cards, afoideli_tcat_labels( $lang ) );
	if ( 'product' === $args['kind'] ) {
		$json = wp_json_encode( array_column( $cards, 'saved' ), AFOIDELI_JSON_FLAGS );
		echo '<script type="application/json" class="tcat-saves">' . ( false === $json ? '[]' : $json ) . '</script>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON with its tags escaped.
	}
	return (string) ob_get_clean();
}

/**
 * The makers of the page, by name: each with its choice's id, its record's id and, where its brand's term exists in the
 * language, the path of its page. One query for the terms of all of them.
 *
 * @param array  $choices afoideli_listing_all_choices() of the group `maker`.
 * @param string $lang    "el" or "en".
 * @return array<int, array{choice: int, id: string, name: string, path: string|null}>
 */
function afoideli_tcat_makers( $choices, $lang ) {
	$makers = array();
	foreach ( $choices as $choice ) {
		$facts    = afoideli_tcat_sample( $choice['sample'] );
		$makers[] = array(
			'choice' => (int) $choice['id'],
			'id'     => (string) ( $facts['id'] ?? '' ),
			'slug'   => (string) ( $facts['slug'] ?? '' ),
			'name'   => (string) $choice['text'],
			'path'   => null,
		);
	}
	$ids = array_values( array_filter( array_column( $makers, 'id' ), 'strlen' ) );
	if ( array() === $ids || ! taxonomy_exists( 'afd_brand' ) ) {
		return $makers;
	}
	// A brand is a term of afd_brand, not a post: its page is linked where the term exists in the language.
	$terms = get_terms(
		array(
			'taxonomy'   => 'afd_brand',
			'hide_empty' => false,
			'lang'       => '',
			'number'     => count( $ids ),
			'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => '_afd_uid',
					'value'   => $ids,
					'compare' => 'IN',
				),
				array(
					'key'   => '_afd_lang',
					'value' => $lang,
				),
			),
		)
	);
	$there = array();
	foreach ( is_array( $terms ) ? $terms : array() as $term ) {
		if ( $term instanceof WP_Term ) {
			$there[ (string) get_term_meta( $term->term_id, '_afd_uid', true ) ] = true;
		}
	}
	$prefix = 'en' === $lang ? '/en' : '';
	foreach ( $makers as $at => $maker ) {
		if ( '' !== $maker['slug'] && isset( $there[ $maker['id'] ] ) ) {
			$makers[ $at ]['path'] = $prefix . '/brands/' . $maker['slug'];
		}
	}
	return $makers;
}

/**
 * Everything the template prints: the page's totals, the makers, the shortcuts by use, which filters the page offers
 * and the first batch of each of its two lists (or the page of a list the address asks for). Read from the listing
 * tables: no record is read, and what is read does not grow with the catalogue.
 *
 * @param array  $hit  afoideli_tcat_route().
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_tcat_model( $hit, $lang ) {
	$labels     = afoideli_tcat_labels( $lang );
	$definition = afoideli_family_definition( AFOIDELI_TCAT_FAMILY );
	$list       = $hit['list'];
	$prefix     = 'en' === $lang ? '/en' : '';
	$path       = $prefix . '/categories/' . AFOIDELI_TCAT_CATEGORY;
	$batch      = afoideli_family_batch( AFOIDELI_TCAT_FAMILY );

	// The two lists: each from its first card, but the one whose page the address names.
	$views = array();
	foreach ( array( 'collection', 'product' ) as $view ) {
		$total          = (int) ( $list['totals'][ $view ] ?? 0 );
		$number         = $view === $hit['view'] ? (int) $hit['number'] : 1;
		$offset         = ( $number - 1 ) * $batch;
		$cards          = $total > 0 ? afoideli_listing_slice( $definition, $list, $view, $offset, $batch ) : array();
		$views[ $view ] = array(
			'cards'  => afoideli_tcat_dress( $cards, $view, $lang ),
			'total'  => $total,
			'offset' => $offset,
			'number' => $number,
			'next'   => $offset + count( $cards ) < $total ? afoideli_family_sequence_path( $path, $view, $number + 1 ) : '',
		);
	}

	$makers = afoideli_tcat_makers( afoideli_listing_all_choices( $definition, $list, 'maker', AFOIDELI_TCAT_SHORT_LIST ), $lang );

	// The shortcuts: each use some product names, in the given order, with the picture the import chose for it.
	$uses = array();
	foreach ( afoideli_listing_all_choices( $definition, $list, 'use', AFOIDELI_TCAT_SHORT_LIST ) as $choice ) {
		$facts   = afoideli_tcat_sample( $choice['sample'] );
		$picture = is_array( $facts['picture'] ?? null ) ? $facts['picture'] : null;
		$uses[]  = array(
			'id'      => (string) ( $facts['use'] ?? '' ),
			'choice'  => (int) $choice['id'],
			'label'   => (string) $choice['text'],
			'picture' => null === $picture || '' === (string) ( $picture['src'] ?? '' ) ? null : array(
				'url'      => afoideli_family_media( (string) $picture['src'] ),
				'width'    => (int) ( $picture['width'] ?? 0 ),
				'height'   => (int) ( $picture['height'] ?? 0 ),
				'alt'      => '',
				'position' => (string) ( $picture['position'] ?? '' ),
			),
		);
	}

	// The field's example: the reference of the products' first card.
	$first = $views['product']['cards'][0] ?? null;
	if ( 1 !== $views['product']['number'] && $views['product']['total'] > 0 ) {
		$first = afoideli_tcat_dress( afoideli_listing_slice( $definition, $list, 'product', 0, 1 ), 'product', $lang )[0] ?? null;
	}

	$model = array(
		'lang'    => $lang,
		'langs'   => $hit['langs'],
		'labels'  => $labels,
		'name'    => $hit['term']->name,
		'path'    => $path,
		'view'    => $hit['view'],
		'number'  => (int) $hit['number'],
		'here'    => afoideli_family_sequence_path( $path, $hit['view'], (int) $hit['number'] ),
		'other'   => $hit['other'],
		'batch'   => $batch,
		'home'    => array(
			'label' => afoideli_word( $lang, 'site.common.home', 'en' === $lang ? 'Home' : 'Αρχική' ),
			'path'  => '' === $prefix ? '/' : '/en',
		),
		'trail'   => afoideli_word( $lang, 'site.shell.breadcrumb', 'en' === $lang ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' ),
		'brands'  => $makers,
		'intro'   => array() !== $makers ? $labels['intro'] : '',
		'uses'    => $uses,
		'offered' => $list['offered'],
		'views'   => $views,
		'listing' => array(
			'url'   => rest_url( 'afd/v1/listing/' . AFOIDELI_TCAT_FAMILY ),
			'build' => (int) $list['build'],
		),
		'example' => null !== $first ? sprintf( $labels['example'], $first['reference'] ) : '',
		'assist'  => afoideli_family_assist( $lang ),
	);

	$saves = array_column( $views['product']['cards'], 'saved' );
	$model['islands'] = array() !== $saves ? array( 'SaveToggle' => $saves ) : array();
	return $model;
}

/**
 * The sentence under the h1, without its links: «Οι Αφοί Δελή παρουσιάζουν συλλογές μπάνιου των Fantini, Fima, Treemme
 * και Zucchetti.» "" when the page lists no maker.
 *
 * @param array $model afoideli_tcat_model().
 * @return string
 */
function afoideli_tcat_intro_text( $model ) {
	if ( '' === $model['intro'] ) {
		return '';
	}
	return sprintf( $model['intro'], afoideli_family_series( array_column( $model['brands'], 'name' ), $model['labels']['and'] ) );
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * The words that tell a later page of a list from the first: «Συλλογές, σελίδα 2», «Products, page 3».
 *
 * @param array $model afoideli_tcat_model().
 * @return string
 */
function afoideli_tcat_page_words( $model ) {
	$labels = $model['labels'];
	return $labels[ 'product' === $model['view'] ? 'products' : 'collections' ] . ', ' . sprintf( $labels['page'], $model['number'] );
}

/**
 * The page's head, of the shape of a pack page's (inc/head.php prints it): title, description, canonical, the other
 * language, Open Graph, preloads, `noindex` and `ld` (the JSON-LD), as the tile collection's (D-031). Each page of a
 * list is its own page: its own canonical address, its own title, and the same page of the other language where that
 * language's list is as long (D-103, D-106).
 *
 * @param array $model afoideli_tcat_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_tcat_head( $model, $frame ) {
	$labels      = $model['labels'];
	$later       = $model['number'] > 1;
	$title       = $model['name'] . ( $later ? ' · ' . afoideli_tcat_page_words( $model ) : '' ) . ' · ' . $labels['business'];
	$description = afoideli_tcat_intro_text( $model );
	if ( $later && '' !== $description ) {
		$description .= ' ' . afoideli_tcat_page_words( $model ) . '.';
	}

	// The social picture: the first collection's card, the first picture the page shows.
	$picture = null;
	foreach ( $model['views']['collection']['cards'] as $collection ) {
		if ( '' !== $collection['picture']['url'] ) {
			$picture = $collection['picture'];
			break;
		}
	}
	$el = '/categories/' . AFOIDELI_TCAT_CATEGORY;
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
			'og'          => 'list-optional',
			'preload'       => null !== $picture ? $picture['url'] : null,
			'preload_width' => null !== $picture ? $picture['width'] : 0,
			'preload_sizes' => afoideli_tcat_sizes()['collection'],
			'ld'          => static function ( $description, $canonical, $picture ) use ( $model ) {
				return afoideli_tcat_structured_data( $model, $description, $canonical, $picture );
			},
		)
	);
}

/**
 * The structured data: a CollectionPage whose main entity is the list of the collections this page shows, each by its
 * name and address and its place in the whole list, with the whole list's length as `numberOfItems` (D-103, D-106);
 * and a BreadcrumbList matching the trail. Nothing sold: no Product, Offer, price, availability, rating or GTIN.
 *
 * @param array      $model       afoideli_tcat_model().
 * @param string     $description The page's description.
 * @param string     $canonical   The page's address.
 * @param array|null $picture     The social picture.
 * @return array
 */
function afoideli_tcat_structured_data( $model, $description, $canonical, $picture ) {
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
	if ( array() !== $model['views']['collection']['cards'] ) {
		$page['mainEntity'] = afoideli_family_collection_list( $model['views']['collection'] );
	}
	return afoideli_family_graph(
		array(
			$page,
			afoideli_family_breadcrumb(
				array(
					$model['home'],
					array(
						'label' => $model['name'],
						'path'  => $model['path'],
					),
				),
				$canonical
			),
		)
	);
}
