<?php
/**
 * The search page from the records (D-116): /search and /search?q=… (and /en/search) prints its field and what the
 * plugin's search table finds (afoideli_search_find(), the plugin's inc/search.php) in the first HTML, with plain links,
 * so that it works with script off: the brands found by their logos, then the collections and the products, each group's
 * first eight and the rest of its first batch behind «Εμφάνιση όλων», or the words that say nothing was found.
 *
 * Bounded (docs/rules/performance.md): a group prints one batch (the budgets' `search` batch, 24 today); a longer group
 * ends with a plain link to its next page, ?q=…&kind=<kind>&pg=2, which prints that group alone, a batch at a time. The
 * page reads no record: each card prints the few values the import prepared for it. The head is the pack's /search's.
 *
 * Without the plugin's search, or before its first build, the page is the pack's /search as it stands.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The results' kinds, the group each is drawn as, and the id of its heading. The showrooms are not found (D-118). */
const AFOIDELI_SEARCH_GROUPS = array(
	'brand'      => array( 'grid' => '', 'heading' => 'search-brands' ),
	'collection' => array( 'grid' => 'collections', 'heading' => 'search-collections' ),
	'product'    => array( 'grid' => 'models', 'heading' => 'search-products' ),
);

/** A group's first cards, before «Εμφάνιση όλων». */
const AFOIDELI_SEARCH_FIRST = 8;

/** The collection cards that load their picture at once. */
const AFOIDELI_SEARCH_EAGER = 3;

/**
 * The router's filter afoideli_family_route (inc/router.php): the search page, when the plugin's search is built.
 *
 * @param array|null $family  What an earlier family answered, or null.
 * @param array      $request afoideli_current_request().
 * @return array|null
 */
function afoideli_search_family_route( $family, $request ) {
	if ( null !== $family || ! is_array( $request ) || '/search' !== ( $request['key'] ?? '' ) || ! function_exists( 'afoideli_search_find' ) ) {
		return $family;
	}
	$query = afoideli_search_clean_query( isset( $_GET['q'] ) ? wp_unslash( $_GET['q'] ) : '' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput -- read as text, printed escaped.
	if ( 0 === afoideli_search_build( $request['lang'] ) ) {
		return null;
	}
	return array(
		'query' => $query,
		'page'  => 'afoideli_search_page',
	);
}
add_filter( 'afoideli_family_route', 'afoideli_search_family_route', 10, 2 );

/** The page's own sheet, after the theme's. */
add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( afoideli_family_is_current( 'search' ) ) {
			wp_enqueue_style( 'afoideli-search', get_template_directory_uri() . '/assets/css/search.css', array( 'afoideli-menu' ), afoideli_asset_version( 'assets/css/search.css' ) );
		}
	},
	21
);

/**
 * The config the scripts read: the search route and the build it answers for (assets/js/search.js).
 *
 * @param array $config The config.
 * @return array
 */
function afoideli_search_config( $config ) {
	if ( function_exists( 'afoideli_search_build' ) ) {
		$config['search'] = array(
			'url'   => rest_url( 'afd/v1/search' ),
			'build' => afoideli_search_build( afoideli_lang() ),
		);
	}
	return $config;
}
add_filter( 'afoideli_config', 'afoideli_search_config' );

/**
 * One of the site's interface words with its values put in: {name}, and {count, plural, one {…} other {…}} with #.
 *
 * @param string $lang     "el" or "en".
 * @param string $key      E.g. "site.searchPage.kicker".
 * @param string $fallback When the pack has no such word.
 * @param array  $values   Name → value.
 * @return string Plain text.
 */
function afoideli_search_words( $lang, $key, $fallback, $values = array() ) {
	$text = afoideli_word( $lang, $key, $fallback );
	$text = (string) preg_replace_callback(
		'/\{(\w+),\s*plural,\s*((?:[=\w]+\s*\{[^{}]*\}\s*)+)\}/u',
		static function ( $match ) use ( $values, $lang ) {
			$count = (int) ( $values[ $match[1] ] ?? 0 );
			preg_match_all( '/([=\w]+)\s*\{([^{}]*)\}/u', $match[2], $forms, PREG_SET_ORDER );
			$chosen = '';
			foreach ( $forms as $form ) {
				if ( '=' . $count === $form[1] ) {
					$chosen = $form[2];
					break;
				}
			}
			if ( '' === $chosen ) {
				$want = 1 === $count ? 'one' : 'other';
				foreach ( $forms as $form ) {
					if ( $want === $form[1] || ( '' === $chosen && 'other' === $form[1] ) ) {
						$chosen = $form[2];
					}
				}
			}
			return str_replace( '#', number_format_i18n( $count ), $chosen );
		},
		$text
	);
	foreach ( $values as $name => $value ) {
		$text = str_replace( '{' . $name . '}', (string) $value, $text );
	}
	return $text;
}

/**
 * A picture's address, as core.js's AFD.media gives it: a record's /media/… on the picture store, any other path in
 * the theme's assets/img.
 *
 * @param string $src The picture's path.
 */
function afoideli_search_media( $src ) {
	if ( str_starts_with( $src, '/media/' ) ) {
		return afoideli_family_media_base() . $src;
	}
	return str_starts_with( $src, '/' ) && ! str_starts_with( $src, '//' ) ? get_template_directory_uri() . '/assets/img' . $src : $src;
}

/**
 * The page's state from its address: the query, and the group and page asked for (?kind=…&pg=…), or none.
 *
 * @param string $query The query.
 * @return array{query: string, kind: string, page: int}
 */
function afoideli_search_request( $query ) {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- a page's own address, read only.
	$kind = isset( $_GET['kind'] ) && is_string( $_GET['kind'] ) ? sanitize_key( wp_unslash( $_GET['kind'] ) ) : '';
	$page = isset( $_GET['pg'] ) && is_string( $_GET['pg'] ) && preg_match( '/^[0-9]{1,5}$/', wp_unslash( $_GET['pg'] ) ) ? (int) $_GET['pg'] : 1;
	// phpcs:enable
	return array(
		'query' => $query,
		'kind'  => isset( AFOIDELI_SEARCH_GROUPS[ $kind ] ) ? $kind : '',
		'page'  => max( 1, $page ),
	);
}

/**
 * The address of a group's page of results.
 *
 * @param string $lang  "el" or "en".
 * @param string $query The query.
 * @param string $kind  The group.
 * @param int    $page  The page, from 2.
 */
function afoideli_search_page_url( $lang, $query, $kind, $page ) {
	return afoideli_search_url( $lang, $query ) . '&kind=' . rawurlencode( $kind ) . '&pg=' . $page;
}

/**
 * Hooks the router calls: the search page with its results, of the shape of a page of the pack. Null when the pack's
 * /search cannot be read: the router then goes on as before.
 *
 * @param array $hit     afoideli_search_family_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_search_page( $hit, $request ) {
	$lang = $request['lang'];
	$base = afoideli_pack_page( $lang, '/search' );
	if ( null === $base ) {
		return null;
	}
	$state = afoideli_search_request( $hit['query'] );
	$batch = function_exists( 'afoideli_listing_budgets' ) ? (int) ( afoideli_listing_budgets()['page_types']['search']['batch'] ?? 24 ) : 24;
	$batch = max( 1, min( 48, $batch ) );
	$kinds = '' !== $state['kind'] ? array( $state['kind'] ) : array_keys( AFOIDELI_SEARCH_GROUPS );
	$found = '' === $state['query'] ? null : afoideli_search_find( $lang, $state['query'], $kinds, ( $state['page'] - 1 ) * $batch, $batch );

	$saves = array();
	ob_start();
	afoideli_search_print_field( $lang, $state['query'], $found );
	if ( null !== $found ) {
		afoideli_search_print_results( $lang, $state, $found, $batch, $saves );
	}
	// A %% in a record's text is printed as it is, never read as a token.
	$main = '<main id="main" class="site-main sr" data-afd="EnquirySiteProvider" data-afd-i="0">' . str_replace( '%%', '%&#37;', (string) ob_get_clean() ) . '</main>';

	$islands = $base['islands'] instanceof \stdClass ? clone $base['islands'] : new \stdClass();
	if ( array() !== $saves ) {
		$islands->SaveToggle = $saves; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- the island's name.
	}
	$head            = $base['head'];
	$head['noindex'] = true;
	return array_merge(
		$base,
		array(
			'key'     => $request['key'],
			'family'  => 'search',
			'main'    => $main,
			'head'    => $head,
			'islands' => $islands,
		)
	);
}

/**
 * Prints the page's name and its one field, holding the query; the number of results is said to a screen reader.
 *
 * @param string     $lang  "el" or "en".
 * @param string     $query The query, or "".
 * @param array|null $found afoideli_search_find(), or null without a query.
 */
function afoideli_search_print_field( $lang, $query, $found ) {
	$en    = 'en' === $lang;
	$label = $en ? 'Search products, collections and brands' : 'Αναζήτηση προϊόντων, συλλογών και brands';
	echo '<section class="shell sr-open"><h1>' . esc_html( $en ? 'Search' : 'Αναζήτηση' ) . '</h1>'
		. '<form class="sr-form" role="search" method="get" action="' . esc_url( afoideli_url( $en ? '/en/search' : '/search' ) ) . '">'
		. '<input type="search" name="q" id="search-page-query" value="' . esc_attr( $query ) . '" aria-label="' . esc_attr( $label ) . '" placeholder="' . esc_attr( $label ) . '" autocomplete="off" maxlength="200">'
		. '<button type="submit" class="ad-btn">' . esc_html( $en ? 'Search' : 'Αναζήτηση' ) . '</button></form>';
	if ( null !== $found ) {
		echo '<p class="ad-sr" role="status">' . esc_html(
			afoideli_search_words(
				$lang,
				'site.searchPage.kicker',
				$en ? '{count} results for «{query}»' : '{count} αποτελέσματα για «{query}»',
				array(
					'count' => $found['total'],
					'query' => $query,
				)
			)
		) . '</p>';
	}
	echo '</section>';
}

/**
 * Prints the results after the field.
 *
 * @param string $lang  "el" or "en".
 * @param array  $state afoideli_search_request().
 * @param array  $found afoideli_search_find().
 * @param int    $batch The cards of a group's page.
 * @param array  $saves The save toggles' props, in the order the cards are printed (filled).
 */
function afoideli_search_print_results( $lang, $state, $found, $batch, &$saves ) {
	if ( 0 === $found['total'] ) {
		echo '<section class="shell sr-group"><p>' . esc_html( afoideli_search_words( $lang, 'tpl.searchPanel.noResults', 'en' === $lang ? 'No results for «{query}».' : 'Κανένα αποτέλεσμα για «{query}».', array( 'query' => $state['query'] ) ) ) . '</p>';
		echo '<p><a class="ad-btn" href="' . esc_url( afoideli_url( 'en' === $lang ? '/en/contact' : '/contact' ) ) . '">' . esc_html( 'en' === $lang ? 'Request information' : 'Ζητήστε πληροφορίες' ) . '</a></p></section>';
		return;
	}
	foreach ( $found['groups'] as $kind => $entries ) {
		if ( '' === $kind || array() === $entries ) {
			continue;
		}
		$total = (int) $found['totals'][ $kind ];
		$next  = $state['page'] * $batch < $total ? afoideli_search_page_url( $lang, $state['query'], $kind, $state['page'] + 1 ) : '';
		afoideli_search_print_group( $lang, $kind, $entries, ( $state['page'] - 1 ) * $batch, '' === $state['kind'], $next, $saves );
	}
}

/**
 * Prints one group: its heading and its cards.
 *
 * @param string  $lang    "el" or "en".
 * @param string  $kind    The kind.
 * @param array[] $entries Its page of results.
 * @param int     $offset  The place of the first.
 * @param bool    $split   The first eight in a grid and the rest behind «Εμφάνιση όλων» (the page of every group).
 * @param string  $next    The address of its next page, or "".
 * @param array   $saves   The save toggles' props (filled).
 */
function afoideli_search_print_group( $lang, $kind, $entries, $offset, $split, $next, &$saves ) {
	$group = AFOIDELI_SEARCH_GROUPS[ $kind ];
	$en    = 'en' === $lang;
	$title = array(
		'brand'      => 'Brands',
		'collection' => $en ? 'Collections' : 'Συλλογές',
		'product'    => $en ? 'Products' : 'Προϊόντα',
	)[ $kind ];
	$more  = '' === $next ? '' : '<p class="sr-more"><a class="ad-btn" href="' . esc_url( $next ) . '">' . esc_html( afoideli_search_more_label( $lang, $kind ) ) . '</a></p>';
	echo '<section class="shell sr-group" aria-labelledby="' . esc_attr( $group['heading'] ) . '"><h2 id="' . esc_attr( $group['heading'] ) . '">' . esc_html( $title ) . '</h2>';

	if ( 'brand' === $kind ) {
		echo '<ul class="sr-brands">';
		foreach ( $entries as $entry ) {
			echo '<li><a href="' . esc_url( afoideli_url( $entry['href'] ) ) . '">' . afoideli_brand_mark( (string) $entry['uid'], $entry['name'] ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
		}
		echo '</ul>' . $more . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
		return;
	}

	$cards = array();
	foreach ( $entries as $at => $entry ) {
		ob_start();
		afoideli_search_print_card( $lang, $entry, 'collection' === $kind && 0 === $offset ? $at < AFOIDELI_SEARCH_EAGER : null, $saves );
		$cards[] = (string) ob_get_clean();
	}
	$grid = 'ad-grid ad-grid--' . $group['grid'];
	$first = $split ? array_slice( $cards, 0, AFOIDELI_SEARCH_FIRST ) : $cards;
	echo '<div class="' . esc_attr( $grid ) . '">' . implode( '', $first ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- printed escaped by afoideli_search_print_card().
	if ( $split && count( $cards ) > AFOIDELI_SEARCH_FIRST ) {
		echo '<details class="sr-rest"><summary class="ad-btn">' . esc_html( $en ? 'Show all' : 'Εμφάνιση όλων' ) . '</summary><div class="' . esc_attr( $grid ) . '">' . implode( '', array_slice( $cards, AFOIDELI_SEARCH_FIRST ) ) . '</div>' . $more . '</details>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- as above.
	} else {
		echo $more; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
	}
	echo '</section>';
}

/**
 * The words of a group's link to its next page.
 *
 * @param string $lang "el" or "en".
 * @param string $kind The kind.
 */
function afoideli_search_more_label( $lang, $kind ) {
	$labels = array(
		'el' => array(
			'brand'      => 'Περισσότερα brands',
			'collection' => 'Περισσότερες συλλογές',
			'product'    => 'Περισσότερα προϊόντα',
		),
		'en' => array(
			'brand'      => 'More brands',
			'collection' => 'More collections',
			'product'    => 'More products',
		),
	);
	return $labels[ 'en' === $lang ? 'en' : 'el' ][ $kind ];
}

/**
 * What a card's picture asks for (D-121): the `sizes` of the collections' and the products' grids of the results page,
 * as the sheet draws them for each width of the screen, measured in Chrome from 320 to 1920 px on /search/?q=florim
 * (docs/locks/search.md, part 4).
 *
 * @return array<string, string>
 */
function afoideli_search_sizes() {
	return array(
		'collections' => '(max-width: 760px) calc(50vw - 27px), (max-width: 1023px) calc(45.4vw + 1px), (max-width: 1553px) calc(29.3vw + 1px), 456px',
		'models'      => '(max-width: 760px) calc(50vw - 27px), (max-width: 1023px) calc(45.4vw + 1px), (max-width: 1050px) calc(29.3vw + 1px), (max-width: 1542px) 21.4vw, 330px',
	);
}

/**
 * Prints a result's picture, linked name, type and facts, then its collection and brand. Only a product
 * gets a save toggle. Its index is counted among the products, even in mixed search results.
 *
 * @param string    $lang  "el" or "en".
 * @param array     $entry The result.
 * @param bool|null $eager Whether its picture loads at once (the first collections); null leaves it lazy.
 * @param array     $saves The save toggles' props (filled).
 */
function afoideli_search_print_card( $lang, $entry, $eager, &$saves ) {
	$card    = $entry['card'];
	$kind    = $entry['kind'];
	$product = 'product' === $kind;
	$image   = is_array( $card['image'] ?? null ) ? $card['image'] : null;
	$ratio   = $product ? 'ad-media ad-media--1x1' . ( 'isolated' === ( $card['mode'] ?? '' ) || null === $image ? ' ad-media--contain' : '' ) : 'ad-media ad-media--4x5';
	$href    = afoideli_url( $entry['href'] );

	$lines   = array();
	$of      = array();
	if ( $product ) {
		$facts = array_filter( (array) ( $card['facts'] ?? array() ), 'is_string' );
		$lines = array_filter( array( (string) ( $card['type'] ?? '' ), implode( ', ', $facts ) ), 'strlen' );
		$of[]  = (string) ( $card['collection'] ?? '' );
	}
	$of[] = (string) ( $card['brand'] ?? '' );
	$of   = array_filter( $of, static fn( $text ) => '' !== $text && $text !== $entry['name'] );

	echo '<article class="ad-card ad-card--' . ( $product ? 'model' : 'collection' ) . '"><div class="ad-card__media">';
	if ( null !== $image ) {
		$size = $image['width'] > 0 && $image['height'] > 0 ? ' width="' . (int) $image['width'] . '" height="' . (int) $image['height'] . '"' : '';
		$url = afoideli_search_media( $image['src'] );
		echo '<div class="' . esc_attr( $ratio ) . '"><img alt="' . esc_attr( $image['alt'] ) . '" loading="' . ( true === $eager ? 'eager' : 'lazy' ) . '"' . $size . ' decoding="async" data-nimg="1" style="color:transparent" src="' . esc_url( $url ) . '"' . afoideli_family_srcset_attrs( $url, (int) $image['width'], afoideli_search_sizes()[ $product ? 'models' : 'collections' ], true !== $eager ) . '/></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- whole numbers, and escaped inside.
	}
	if ( $product ) {
		$save    = count( $saves );
		$saves[] = array(
			'item' => array(
				'id'    => $entry['uid'],
				'kind'  => 'model',
				'name'  => $entry['name'],
				'brand' => (string) ( $card['brand'] ?? '' ),
				'href'  => $entry['href'],
				'image' => null !== $image ? afoideli_search_media( $image['src'] ) : null,
			),
		);
		echo '<button type="button" class="ad-savebtn site-savebtn" aria-pressed="false" aria-label="' . esc_attr( afoideli_word( $lang, 'ds.save', 'en' === $lang ? 'Add to list' : 'Προσθήκη στη λίστα' ) . ': ' . $entry['name'] ) . '" data-afd="SaveToggle" data-afd-i="' . (int) $save . '"><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M10 3.5v13M3.5 10h13"></path></svg></button>';
	}
	echo '</div><div class="ad-card__body"><h3 class="ad-card__name"><a href="' . esc_url( $href ) . '">' . esc_html( $entry['name'] ) . '</a></h3>';
	foreach ( $lines as $text ) {
		echo '<p class="ad-card__type">' . esc_html( $text ) . '</p>';
	}
	echo '<p class="ad-card__brand"><span>' . implode( '</span> <span>', array_map( 'esc_html', $of ) ) . '</span></p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- each escaped.
	echo '</div></article>';
}
