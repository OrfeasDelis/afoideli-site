<?php
/**
 * The search results page from the records (D-116): /search?q=… (and /en/search?q=…) prints what the plugin's search
 * table finds (afoideli_search_find(), the plugin's inc/search.php) in the first HTML, with plain links, so that it works
 * with script off. The page around the results is the pack's /search (its hero, its form); the results are printed in
 * the markup assets/js/search-page.js drew in the browser until D-116 (the Node site's SearchResultsView): the count and
 * the query as the hero's kicker, the field holding the query, then a section per kind, each group's first eight and
 * the rest of its first batch behind «Εμφάνιση όλων (n)», or the words that say nothing was found.
 *
 * Bounded (docs/rules/performance.md): a group prints one batch (the budgets' `search` batch, 24 today); a longer group
 * ends with a plain link to its next page, ?q=…&kind=<kind>&pg=2, which prints that group alone, a batch at a time. The
 * page reads no record: each card prints the few values the import prepared for it.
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

/** A group's first cards, before «Εμφάνιση όλων» (the Node site's GROUP_FIRST). */
const AFOIDELI_SEARCH_FIRST = 8;

/** The collection cards that load their picture at once. */
const AFOIDELI_SEARCH_EAGER = 3;

/**
 * The router's filter afoideli_family_route (inc/router.php): the search page, when it is asked a query and the
 * plugin's search is built.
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
	if ( '' === $query || 0 === afoideli_search_build( $request['lang'] ) ) {
		return null;
	}
	return array(
		'query' => $query,
		'page'  => 'afoideli_search_page',
	);
}
add_filter( 'afoideli_family_route', 'afoideli_search_family_route', 10, 2 );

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
 * A count with its unit (site.units.<unit>.one or .other), as the site writes it: «42 προϊόντα».
 *
 * @param string $lang  "el" or "en".
 * @param int    $count The count.
 * @param string $unit  A unit of site.units.
 */
function afoideli_search_count( $lang, $count, $unit ) {
	return $count . ' ' . afoideli_word( $lang, 'site.units.' . $unit . '.' . ( 1 === $count ? 'one' : 'other' ), $unit );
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
	$found = afoideli_search_find( $lang, $state['query'], $kinds, ( $state['page'] - 1 ) * $batch, $batch );

	$saves = array();
	ob_start();
	afoideli_search_print_results( $lang, $state, $found, $batch, $saves );
	$results = (string) ob_get_clean();

	// The hero: the count and the query as the kicker over the h1, and the field holding the query.
	$kicker = afoideli_search_words(
		$lang,
		'site.searchPage.kicker',
		'en' === $lang ? '{count} results for «{query}»' : '{count} αποτελέσματα για «{query}»',
		array(
			'count' => $found['total'],
			'query' => $state['query'],
		)
	);
	$main = (string) preg_replace( '#<h1>#', '<p class="kicker">' . esc_html( $kicker ) . '</p><h1>', $base['main'], 1 );
	$main = (string) preg_replace_callback(
		'#<input\b[^>]*\bid="search-page-query"[^>]*>#',
		static function ( $match ) use ( $state ) {
			return (string) preg_replace( '#\bvalue="[^"]*"#', 'value="' . esc_attr( $state['query'] ) . '"', $match[0], 1 );
		},
		$main
	);
	// The results follow the hero, inside main. A %% in a record's text is printed as it is, never read as a token.
	$results = str_replace( '%%', '%&#37;', $results );
	$at      = strrpos( $main, '</main>' );
	$main    = false === $at ? $main . $results : substr( $main, 0, $at ) . $results . substr( $main, $at );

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
			'main'    => $main,
			'head'    => $head,
			'islands' => $islands,
		)
	);
}

/**
 * Prints the results after the hero.
 *
 * @param string $lang  "el" or "en".
 * @param array  $state afoideli_search_request().
 * @param array  $found afoideli_search_find().
 * @param int    $batch The cards of a group's page.
 * @param array  $saves The save toggles' props, in the order the cards are printed (filled).
 */
function afoideli_search_print_results( $lang, $state, $found, $batch, &$saves ) {
	if ( 0 === $found['total'] ) {
		$contact = afoideli_url( 'en' === $lang ? '/en/contact' : '/contact' );
		$help    = afoideli_word( $lang, 'tpl.searchPanel.noResultsHelp', 'en' === $lang ? 'Check the spelling or search by brand or category. Or <link>ask an adviser</link>.' : 'Ελέγξτε την ορθογραφία ή αναζητήστε brand ή κατηγορία. Ή <link>ρωτήστε έναν σύμβουλο</link>.' );
		$help    = preg_split( '#<link>(.*?)</link>#u', $help, 2, PREG_SPLIT_DELIM_CAPTURE );
		echo '<section class="shell fb-brand-section"><p>' . esc_html( afoideli_search_words( $lang, 'tpl.searchPanel.noResults', 'en' === $lang ? 'No results for «{query}».' : 'Κανένα αποτέλεσμα για «{query}».', array( 'query' => $state['query'] ) ) ) . '</p><p>';
		echo esc_html( $help[0] ?? '' );
		if ( isset( $help[1] ) ) {
			echo '<a class="ad-link" href="' . esc_url( $contact ) . '">' . esc_html( $help[1] ) . '</a>' . esc_html( $help[2] ?? '' );
		}
		echo '</p></section>';
		return;
	}
	foreach ( $found['groups'] as $kind => $entries ) {
		if ( '' === $kind || array() === $entries ) {
			continue;
		}
		$total = (int) $found['totals'][ $kind ];
		$next  = $state['page'] * $batch < $total ? afoideli_search_page_url( $lang, $state['query'], $kind, $state['page'] + 1 ) : '';
		afoideli_search_print_group( $lang, $kind, $entries, $total, ( $state['page'] - 1 ) * $batch, '' === $state['kind'], $next, $saves );
	}
}

/**
 * Prints one group: its heading (the count over the h2) and its cards.
 *
 * @param string  $lang    "el" or "en".
 * @param string  $kind    The kind.
 * @param array[] $entries Its page of results.
 * @param int     $total   How many it has in all.
 * @param int     $offset  The place of the first.
 * @param bool    $split   The first eight in a grid and the rest behind «Εμφάνιση όλων» (the page of every group).
 * @param string  $next    The address of its next page, or "".
 * @param array   $saves   The save toggles' props (filled).
 */
function afoideli_search_print_group( $lang, $kind, $entries, $total, $offset, $split, $next, &$saves ) {
	$group = AFOIDELI_SEARCH_GROUPS[ $kind ];
	$en    = 'en' === $lang;
	switch ( $kind ) {
		case 'brand':
			$title  = afoideli_word( $lang, 'site.common.brands', 'Brands' );
			$kicker = afoideli_search_count( $lang, $total, 'brands' );
			break;
		case 'collection':
			$title  = afoideli_word( $lang, 'site.common.collections', $en ? 'Collections' : 'Συλλογές' );
			$kicker = afoideli_search_count( $lang, $total, 'collections' );
			break;
		default:
			$title  = afoideli_word( $lang, 'site.common.products', $en ? 'Products' : 'Προϊόντα' );
			$kicker = afoideli_search_count( $lang, $total, 'products' );
	}
	$heading = '<div class="compact-heading fb-section-heading"><div><p class="kicker">' . esc_html( $kicker ) . '</p><h2 id="' . esc_attr( $group['heading'] ) . '">' . esc_html( $title ) . '</h2></div></div>';
	$more    = '' === $next ? '' : '<p class="fb-search-more"><a class="ad-btn" href="' . esc_url( $next ) . '">' . esc_html( afoideli_search_more_label( $lang, $kind ) ) . '</a></p>';

	if ( 'brand' === $kind ) {
		echo '<div class="shell fb-brand-section">' . $heading . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
		echo '<section class="shell brand-directory fb-brand-directory" aria-label="' . esc_attr( $title ) . '">';
		foreach ( $entries as $at => $entry ) {
			afoideli_search_print_brand( $lang, $entry, $offset + $at, $total );
		}
		echo '</section>';
		if ( '' !== $more ) {
			echo '<div class="shell fb-brand-section">' . $more . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
		}
		return;
	}

	$cards = array();
	foreach ( $entries as $at => $entry ) {
		ob_start();
		afoideli_search_print_card( $lang, $entry, 'collection' === $kind && 0 === $offset ? $at < AFOIDELI_SEARCH_EAGER : null, $saves );
		$cards[] = (string) ob_get_clean();
	}
	$grid = 'ad-grid ad-grid--' . $group['grid'];
	echo '<section class="shell fb-brand-section" aria-labelledby="' . esc_attr( $group['heading'] ) . '">' . $heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
	$first = $split ? array_slice( $cards, 0, AFOIDELI_SEARCH_FIRST ) : $cards;
	echo '<div class="' . esc_attr( $grid ) . '">' . implode( '', $first ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- printed escaped by afoideli_search_print_card().
	if ( $split && count( $cards ) > AFOIDELI_SEARCH_FIRST ) {
		$label = afoideli_search_words( $lang, 'tpl.swatchGroup.showAll', $en ? 'Show all ({count})' : 'Εμφάνιση όλων ({count})', array( 'count' => $total ) );
		echo '<details class="fb-rest"><summary class="ad-btn ad-btn--ghost fb-rest__summary">' . esc_html( $label ) . '</summary><div class="' . esc_attr( $grid ) . '">' . implode( '', array_slice( $cards, AFOIDELI_SEARCH_FIRST ) ) . '</div>' . $more . '</details>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- as above.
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
 * Prints a brand's cell of the brand directory: its logo when the theme has one, its number among the brands found,
 * its categories, its name and «Δείτε τη σελίδα».
 *
 * @param string $lang  "el" or "en".
 * @param array  $entry The result.
 * @param int    $index Its place among the brands found.
 * @param int    $total How many brands were found.
 */
function afoideli_search_print_brand( $lang, $entry, $index, $total ) {
	$slug = basename( $entry['href'] );
	$logo = '';
	foreach ( array( 'svg', 'png', 'webp' ) as $extension ) {
		if ( is_file( get_template_directory() . '/assets/img/brands/' . $slug . '.' . $extension ) ) {
			$logo = get_template_directory_uri() . '/assets/img/brands/' . $slug . '.' . $extension;
			break;
		}
	}
	$number = str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) . ' / ' . str_pad( (string) $total, 2, '0', STR_PAD_LEFT );
	echo '<a class="brand-card fb-brand-card" href="' . esc_url( afoideli_url( $entry['href'] ) ) . '">';
	if ( '' !== $logo ) {
		echo '<div class="brand-card-logo fb-brand-logo" aria-hidden="true"><img alt="" loading="lazy" src="' . esc_url( $logo ) . '"/></div>';
	}
	echo '<div class="brand-card-copy"><div class="brand-card-meta"><span>' . esc_html( $number ) . '</span><span>' . esc_html( (string) ( $entry['card']['categories'] ?? '' ) ) . '</span></div><h2>' . esc_html( $entry['name'] ) . '</h2><span class="brand-card-link">' . esc_html( afoideli_word( $lang, 'site.common.viewPage', 'en' === $lang ? 'See the page' : 'Δείτε τη σελίδα' ) ) . ' <b><i class="fb-go" aria-hidden="true"></i></b></span></div></a>';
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
 * Prints the card of a collection or a product, as the Node site's results page drew it: its picture (or
 * «Εικόνα σε αναμονή»), its save toggle, its brand line, its name as the link, its description or type, its facts.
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
	$pending = afoideli_word( $lang, 'ds.imagePending', 'en' === $lang ? 'Image pending' : 'Εικόνα σε αναμονή' );

	if ( $product ) {
		$line  = implode( ' · ', array_filter( array( (string) ( $card['brand'] ?? '' ), (string) ( $card['collection'] ?? '' ) ), 'strlen' ) );
		$text  = '<p class="ad-card__type">' . esc_html( (string) ( $card['type'] ?? '' ) ) . '</p>';
		$facts = array_values( array_filter( (array) ( $card['facts'] ?? array() ), 'is_string' ) );
		if ( array() === $facts && (int) ( $card['finishes'] ?? 0 ) > 0 ) {
			$facts[] = afoideli_search_count( $lang, (int) $card['finishes'], 'finishes' );
		}
	} else {
		$line  = (string) ( $card['brand'] ?? '' );
		$text  = '<p class="ad-card__desc">' . esc_html( (string) ( $card['summary'] ?? '' ) ) . '</p>';
		$facts = array();
		if ( (int) ( $card['products'] ?? 0 ) > 0 ) {
			$facts[] = afoideli_search_count( $lang, (int) $card['products'], 'products' );
		}
	}

	$save    = count( $saves );
	$saves[] = array(
		'item' => array(
			'id'    => $entry['uid'],
			'kind'  => $product ? 'model' : $kind,
			'name'  => $entry['name'],
			'brand' => (string) ( $card['brand'] ?? '' ),
			'href'  => $entry['href'],
			'image' => null !== $image ? afoideli_search_media( $image['src'] ) : null,
		),
	);

	echo '<article class="ad-card ad-card--' . ( $product ? 'model' : 'collection' ) . '"><div class="ad-card__media">';
	if ( null !== $image ) {
		$size = $image['width'] > 0 && $image['height'] > 0 ? ' width="' . (int) $image['width'] . '" height="' . (int) $image['height'] . '"' : '';
		$url = afoideli_search_media( $image['src'] );
		echo '<div class="' . esc_attr( $ratio ) . '"><img alt="' . esc_attr( $image['alt'] ) . '" loading="' . ( true === $eager ? 'eager' : 'lazy' ) . '"' . $size . ' decoding="async" data-nimg="1" style="color:transparent" src="' . esc_url( $url ) . '"' . afoideli_family_srcset_attrs( $url, (int) $image['width'], afoideli_search_sizes()[ $product ? 'models' : 'collections' ], true !== $eager ) . '/></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- whole numbers, and escaped inside.
	} else {
		echo '<div class="' . esc_attr( $ratio . ' ad-media--empty' ) . '" role="img" aria-label="' . esc_attr( $pending ) . '"><span class="ad-media__msg"><svg class="ad-icon ad-icon--sm" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M2.75 3.75h14.5v12.5H2.75z"></path><path d="M2.75 13.25l4-4 3.5 3.5 2.25-2.25 4.75 4.75"></path><circle cx="13" cy="7.25" r="1.25"></circle></svg>' . esc_html( $pending ) . '</span></div>';
	}
	echo '<button type="button" class="ad-savebtn site-savebtn" aria-pressed="false" aria-label="' . esc_attr( afoideli_word( $lang, 'ds.save', 'en' === $lang ? 'Add to shortlist' : 'Προσθήκη στη λίστα επιλογών' ) . ': ' . $entry['name'] ) . '" data-afd="SaveToggle" data-afd-i="' . (int) $save . '"><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M10 3.5v13M3.5 10h13"></path></svg></button>';
	echo '</div><div class="ad-card__body"><p class="ad-card__brand">' . esc_html( $line ) . '</p><h3 class="ad-card__name"><a href="' . esc_url( $href ) . '">' . esc_html( $entry['name'] ) . '</a></h3>' . $text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
	if ( array() !== $facts ) {
		echo '<ul class="ad-facts"><li>' . implode( '</li><li>', array_map( 'esc_html', $facts ) ) . '</li></ul>';
	}
	echo '</div></article>';
}
