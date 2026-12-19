<?php
/**
 * The tiles category page family (docs/design/pages/TILE_CATEGORY.md): /categories/tiles/ and /en/categories/tiles/,
 * and one page for each look of the category that has a collection, /categories/tiles/<look>/, drawn from the records
 * of the collections and products whose category is tiles. Every tile collection and product the plugin holds is on it,
 * and a look added to content/taxonomy/categories.json gets its page with its first collection.
 *
 * How it joins the theme: on the shared base (inc/family.php, D-115), as the taps category does (D-060). The base asks
 * afoideli_tiles_route() for the router's filter afoideli_family_route; it answers where the plugin holds the category,
 * the look and at least one collection of the page, and afoideli_tiles_page() then builds a page record of the shape of
 * a page of the pack (key, lang, head, css, pre, main, post, islands), which the router hands to views/pack-page.php.
 * The frame is the language's /__frame from the pack; `main` is views/tile-category.php, printed from the records. With
 * the plugin inactive, no term of the category or the look in the language asked, or no collection on the page,
 * nothing here answers: the pack's page stays where it has one, the address of a look with no collection is Not found,
 * and WordPress answers the rest.
 *
 * What the filters read is worked out here, never in the script: each card carries its maker and its evidence, one group
 * for each combination of surface and size the record documents with the colours that belong to it (`data-options`),
 * as numbers into the page's own lists of choices (the specification, "The filters"). A product whose finishes have
 * photographs of their own carries them in one JSON block (`tiles-photos`), so that a chosen colour shows the piece in
 * it.
 *
 * The head tags are the theme's, as for the tile collection (D-031): title, description, canonical, alternates, Open
 * Graph, robots and the JSON-LD are built here and printed by inc/head.php.
 *
 * Nothing here writes to the database. No record is named: what the page lists comes from the category's records. The
 * small readers of a record's values are the base's (afoideli_family_text(), afoideli_family_media(),
 * afoideli_family_nbsp(), afoideli_family_mm()), called, not copied.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The family's name, as the page record carries it. */
const AFOIDELI_TILES_FAMILY = 'tile-category';

/** The category this family draws: an id of content/taxonomy/categories.json, not a record. */
const AFOIDELI_TILES_CATEGORY = 'tiles';

/** The four groups of the filter sheet, in their order. */
const AFOIDELI_TILES_FACETS = array( 'maker', 'colour', 'surface', 'size' );

/**
 * The family's interface words, from the specification's "Labels" table. Content never comes from here.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_tiles_labels( $lang ) {
	$el = array(
		'looks'          => 'Πλακάκια ανά όψη',
		'all'            => 'Όλα',
		'all_label'      => 'Όλα τα πλακάκια',
		'all_looks'      => 'Όλες οι όψεις',
		'card_size'      => 'Μέγεθος καρτών',
		'larger'         => 'Μεγαλύτερες κάρτες',
		'smaller'        => 'Μικρότερες κάρτες',
		'columns'        => 'Στήλες: ',
		'views'          => 'Προβολή καταλόγου',
		'collections'    => 'Συλλογές',
		'products'       => 'Προϊόντα',
		'filters'        => 'Φίλτρα',
		'query'          => 'Συλλογή ή προϊόν',
		'example'        => 'π.χ. %s',
		'search_options' => 'Αναζήτηση στις επιλογές',
		'clear'          => 'Καθαρισμός',
		'remove'         => 'Αφαίρεση ',
		'apply'          => 'Εμφάνιση',
		'close'          => 'Κλείσιμο',
		'no_options'     => 'Δεν βρέθηκαν επιλογές.',
		'empty'          => 'Δεν βρέθηκαν αποτελέσματα για αυτές τις επιλογές.',
		'more_c'         => 'Περισσότερες συλλογές',
		'more_p'         => 'Περισσότερα προϊόντα',
		'of'             => ' από ',
		'colours_one'    => '%d χρώμα',
		'colours_other'  => '%d χρώματα',
		'sizes_one'      => '%d διάσταση',
		'sizes_other'    => '%d διαστάσεις',
		'products_one'   => '%d προϊόν',
		'products_other' => '%d προϊόντα',
		'coll_one'       => '%d συλλογή',
		'coll_other'     => '%d συλλογές',
		'description'    => '%1$s: %2$s των %3$s.',
		'and'            => 'και',
		'pending'        => 'Εικόνα σε αναμονή',
		'page'           => 'σελίδα %d',
		'failed'         => 'Η φόρτωση δεν ολοκληρώθηκε. Δοκιμάστε ξανά.',
		'save'           => 'Προσθήκη στη λίστα επιλογών',
		'business'       => 'Αφοί Δελή',
	);
	$en = array(
		'looks'          => 'Tiles by look',
		'all'            => 'All',
		'all_label'      => 'All tiles',
		'all_looks'      => 'All looks',
		'card_size'      => 'Card size',
		'larger'         => 'Larger cards',
		'smaller'        => 'Smaller cards',
		'columns'        => 'Columns: ',
		'views'          => 'Catalogue view',
		'collections'    => 'Collections',
		'products'       => 'Products',
		'filters'        => 'Filters',
		'query'          => 'Collection or product',
		'example'        => 'e.g. %s',
		'search_options' => 'Search options',
		'clear'          => 'Clear all',
		'remove'         => 'Remove ',
		'apply'          => 'Show results',
		'close'          => 'Close',
		'no_options'     => 'No options found.',
		'empty'          => 'No results for this selection.',
		'more_c'         => 'More collections',
		'more_p'         => 'More products',
		'of'             => ' of ',
		'colours_one'    => '%d colour',
		'colours_other'  => '%d colours',
		'sizes_one'      => '%d size',
		'sizes_other'    => '%d sizes',
		'products_one'   => '%d product',
		'products_other' => '%d products',
		'coll_one'       => '%d collection',
		'coll_other'     => '%d collections',
		'description'    => '%1$s: %2$s by %3$s.',
		'and'            => 'and',
		'pending'        => 'Image pending',
		'page'           => 'page %d',
		'failed'         => 'Loading did not finish. Try again.',
		'save'           => 'Add to shortlist',
		'business'       => 'Afoi Deli',
	);
	$labels = 'en' === $lang ? $en : $el;
	// The names of the filter groups are the listing mapping's, written once (the plugin's
	// inc/listing/families/tile-category.php).
	$definition = afoideli_family_definition( AFOIDELI_TILES_FAMILY );
	foreach ( AFOIDELI_TILES_FACETS as $facet ) {
		$labels[ $facet ] = (string) ( $definition['facets'][ $facet ]['label'][ 'en' === $lang ? 'en' : 'el' ] ?? $facet );
	}
	// The site's own words where the theme already has them.
	$labels['save']    = afoideli_word( $lang, 'ds.save', $labels['save'] );
	$labels['pending'] = afoideli_word( $lang, 'ds.imagePending', $labels['pending'] );
	return $labels;
}

// ------------------------------------------------------------------------------------------------- small readers

/**
 * The key of a printed value in a list of choices: lower case, every run of space (the non-breaking one too) one space.
 * Two values with one key are one choice: «Gloss, Matt» and «GLOSS, MATT», «60x120 cm» with either space.
 *
 * @param string $text A printed value.
 * @return string
 */
function afoideli_tiles_key( $text ) {
	$text = str_replace( "\u{00A0}", ' ', (string) $text );
	return trim( (string) preg_replace( '/\s+/u', ' ', mb_strtolower( $text, 'UTF-8' ) ) );
}

/**
 * Compares two texts in the page's language's collation, numbers by value.
 *
 * @param string $a    A text.
 * @param string $b    Another.
 * @param string $lang "el" or "en".
 * @return int
 */
function afoideli_tiles_compare( $a, $b, $lang ) {
	static $collators = array();
	if ( ! array_key_exists( $lang, $collators ) ) {
		$collators[ $lang ] = class_exists( 'Collator' ) ? new Collator( 'en' === $lang ? 'en' : 'el' ) : null;
		if ( null !== $collators[ $lang ] ) {
			$collators[ $lang ]->setAttribute( Collator::NUMERIC_COLLATION, Collator::ON );
		}
	}
	return null !== $collators[ $lang ] ? (int) $collators[ $lang ]->compare( $a, $b ) : strnatcasecmp( $a, $b );
}

/**
 * The key facts of a record by their English label in lower case, each with its value as stored (the first of a label).
 *
 * @param array $record A record.
 * @return array<string, mixed>
 */
function afoideli_tiles_facts( $record ) {
	$facts = array();
	foreach ( is_array( $record['keyFacts'] ?? null ) ? $record['keyFacts'] : array() as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$label = afoideli_tiles_key( afoideli_family_text( $row['label'] ?? '', 'en' ) );
		if ( '' !== $label && ! array_key_exists( $label, $facts ) && null !== ( $row['value'] ?? null ) ) {
			$facts[ $label ] = $row['value'];
		}
	}
	return $facts;
}

/**
 * A record's card picture: address, size, alt and position; an empty address when it has none.
 *
 * @param array  $record A record.
 * @param string $lang   "el" or "en".
 * @return array{url: string, src: string, width: int, height: int, alt: string, position: string}
 */
function afoideli_tiles_picture( $record, $lang ) {
	$card = is_array( $record['media']['card'] ?? null ) ? $record['media']['card'] : array();
	$src  = is_string( $card['src'] ?? null ) ? $card['src'] : '';
	return array(
		'url'      => afoideli_family_media( $src ),
		'src'      => $src,
		'width'    => (int) ( $card['width'] ?? 0 ),
		'height'   => (int) ( $card['height'] ?? 0 ),
		'alt'      => afoideli_family_text( $card['alt'] ?? '', $lang ),
		'position' => is_string( $card['position'] ?? null ) && preg_match( '/^[a-z0-9.%\s-]+$/', $card['position'] ) ? $card['position'] : '',
	);
}

// ------------------------------------------------------------------------------------------------- the route

/**
 * Whether a request names a look of the tree in its language, whatever it holds: the address of a look.
 *
 * @param array $request afoideli_current_request().
 * @return bool
 */
function afoideli_tiles_is_look( $request ) {
	if ( ! function_exists( 'afoideli_record' ) || ! preg_match( '#^/categories/' . AFOIDELI_TILES_CATEGORY . '/([a-z0-9]+(?:-[a-z0-9]+)*)$#', (string) ( $request['key'] ?? '' ), $match ) ) {
		return false;
	}
	$category = afoideli_family_term( AFOIDELI_TILES_CATEGORY, (string) ( $request['lang'] ?? '' ) );
	return null !== $category && isset( afoideli_tiles_looks( $category )[ $match[1] ] );
}

/**
 * The category's looks, its sub-categories, in their order, each with its name in a line of looks (D-095).
 *
 * @param WP_Term $category The category's term.
 * @return array<string, array> id → { id, name, short, order, term }.
 */
function afoideli_tiles_looks( $category ) {
	return afoideli_family_subs( $category, AFOIDELI_TILES_CATEGORY, true );
}

// ------------------------------------------------------------------------------------------------- the listing

/**
 * The page a request asks for, or null: the plugin is active and its listing tables hold the family in the request's
 * language; the path is /categories/tiles or /categories/tiles/<look>, alone or followed by a page of one of its two
 * sequences (…/page/<n> for the collections, …/products/page/<n> for the products, n from 2); the category (and the
 * look) has a term in the language; the page holds at least one collection (a look without one gets no page); and the
 * page of the sequence exists.
 *
 * Nothing here reads a record: the page's totals and its looks come from the listing tables (D-103).
 *
 * @param array $request afoideli_current_request().
 * @return array|null [ category, look, looks, list, langs, view, page ].
 */
function afoideli_tiles_route( $request ) {
	static $hits = array();
	if ( ! function_exists( 'afoideli_listing_list' ) || ! is_array( $request ) || ! isset( $request['key'], $request['lang'] ) ) {
		return null;
	}
	$slug = '[a-z0-9]+(?:-[a-z0-9]+)*';
	if ( ! preg_match( '#^/categories/' . AFOIDELI_TILES_CATEGORY . '(?:/(?!(?:page|products|collections)(?:/|$))(' . $slug . '))?(?:/(products))?(?:/page/([1-9][0-9]{0,4}))?$#', (string) $request['key'], $match ) ) {
		return null;
	}
	$lang = (string) $request['lang'];
	$look = isset( $match[1] ) && '' !== $match[1] ? $match[1] : null;
	$view = isset( $match[2] ) && '' !== $match[2] ? 'product' : 'collection';
	$page = isset( $match[3] ) && '' !== $match[3] ? (int) $match[3] : 1;
	// The first page of a sequence has one address, the page's own.
	if ( ( isset( $match[3] ) && 1 === $page ) || ( 'product' === $view && ! isset( $match[3] ) ) ) {
		return null;
	}
	$key = $lang . ':' . ( $look ?? '' ) . ':' . $view . ':' . $page;
	if ( array_key_exists( $key, $hits ) ) {
		return $hits[ $key ];
	}
	$hits[ $key ] = null;
	$list         = afoideli_listing_list( AFOIDELI_TILES_FAMILY, $lang, $look ?? '' );
	if ( null === $list || empty( $list['totals']['collection'] ) ) {
		return null;
	}
	$category = afoideli_family_term( AFOIDELI_TILES_CATEGORY, $lang );
	if ( null === $category ) {
		return null;
	}
	$looks = afoideli_tiles_looks( $category );
	if ( null !== $look && ! isset( $looks[ $look ] ) ) {
		return null;
	}
	if ( $page > 1 && ( $page - 1 ) * afoideli_family_batch( AFOIDELI_TILES_FAMILY ) >= (int) ( $list['totals'][ $view ] ?? 0 ) ) {
		return null;
	}
	// The other language: its term of the page, and a collection on its page.
	$langs = array( $lang );
	$other = 'el' === $lang ? 'en' : 'el';
	$there = afoideli_listing_list( AFOIDELI_TILES_FAMILY, $other, $look ?? '' );
	if ( null !== $there && ! empty( $there['totals']['collection'] ) && null !== afoideli_family_term( null === $look ? AFOIDELI_TILES_CATEGORY : AFOIDELI_TILES_CATEGORY . '/' . $look, $other ) ) {
		$langs[] = $other;
	}
	$hits[ $key ] = array(
		'category' => $category,
		'look'     => $look,
		'looks'    => $looks,
		'list'     => $list,
		'langs'    => $langs,
		'view'     => $view,
		'number'   => $page,
		'other'    => $there,
	);
	return $hits[ $key ];
}

afoideli_family_register(
	AFOIDELI_TILES_FAMILY,
	array(
		'route'   => 'afoideli_tiles_route',
		'page'    => 'afoideli_tiles_page',
		// A look that has no page, or a page of a sequence that does not exist (past its end, or the first page under a
		// second address), is Not found too, rather than WordPress's own paged archive of the term.
		'missing' => static function ( $request ) {
			return afoideli_tiles_is_look( $request ) || preg_match( '#^/categories/' . AFOIDELI_TILES_CATEGORY . '(?:/[a-z0-9-]+)?(?:/products(?:/page/[0-9]+)?|/page/[0-9]+)$#', (string) ( $request['key'] ?? '' ) );
		},
		'listing' => true,
		'cards'   => 'afoideli_tiles_cards_html',
	)
);

/**
 * Hooks the router calls: the page record, of the shape of a page of the pack. Null when the frame of the language cannot
 * be read: the router then goes on as before.
 *
 * @param array $hit     afoideli_tiles_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_tiles_page( $hit, $request ) {
	return afoideli_family_page(
		AFOIDELI_TILES_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit ) {
			$model = afoideli_tiles_model( $hit, $lang );
			return array(
				'main'    => afoideli_family_view( 'tile-category', array( 'afoideli_tiles' => $model ) ),
				'head'    => afoideli_tiles_head( $model, $frame ),
				'islands' => new \stdClass(),
			);
		}
	);
}

/**
 * Where an English name consists only of a piece type and an optional measure, lead with its Greek type.
 * Keep the maker's distinguishing suffix, every figure and the order of the records. Names of designs stay intact.
 * The collection's own product grid uses this same pair of lines.
 *
 * @param string $name Product name.
 * @param string $line Type and technical details.
 * @param string $lang Card language.
 * @return string[] Heading, then detail line.
 */
function afoideli_tiles_card_terms( $name, $line, $lang ) {
	$terms = explode( ' · ', $line, 2 );
	if ( 'el' === $lang && preg_match( '/\p{Greek}/u', $terms[0] )
		&& preg_match( '~^(3D )?(?:Skirting Board|(?:Left |Right |Right/Left )?Corner Step|Step|L-Shaped Element|Mosaic|Rounded Edge(?: Corner)?|Edge(?: Corner)?)( [0-9.,x× ]+(?:mm|cm)?)?$~iu', $name, $match ) ) {
		$name = ( $match[1] ?? '' ) . $terms[0] . ( $match[2] ?? '' );
		$line = $terms[1] ?? '';
	}
	return array( $name, $line );
}

/**
 * Some cards of the listing tables made ready to print: each with its address, its picture's address, its facts in
 * words and, for a product while exactly one colour is chosen, the photograph of the piece in that colour, the words
 * of that photograph and the address of the one article the choice names (D-103: worked out here, where it was the
 * script's work before; the rule is the proposal's).
 *
 * A single colour may span more than one surface: the photograph is the first documented one of the colour that the
 * chosen surfaces and sizes allow, and the address names an article (?cod=) only where exactly one row is left.
 *
 * @param array  $cards   Cards of afoideli_listing_slice().
 * @param string $kind    "collection" or "product".
 * @param string $lang    "el" or "en".
 * @param array  $filters The chosen ids by group; empty on a page as first sent.
 * @param array  $list    afoideli_listing_list() of the page.
 * @return array
 */
function afoideli_tiles_dress( $cards, $kind, $lang, $filters, $list ) {
	$labels = afoideli_tiles_labels( $lang );
	$prefix = 'en' === $lang ? '/en' : '';
	$tone   = 1 === count( $filters['colour'] ?? array() ) ? (int) $filters['colour'][0] : 0;
	$chosen = array();
	$words  = array();
	// With a single size every matched collection has that format. Resolve its label once per batch.
	$format = '';
	if ( 'collection' === $kind && array() !== $cards && 1 === count( $filters['size'] ?? array() ) ) {
		$definition = afoideli_family_definition( AFOIDELI_TILES_FAMILY );
		if ( null !== $definition ) {
			$size   = (int) $filters['size'][0];
			$choice = afoideli_listing_choice_words( $definition, $list, array( 'size' => array( $size ) ) );
			$format = $choice['size'][ $size ] ?? '';
		}
	}
	if ( 'product' === $kind && 0 !== $tone ) {
		$surfaces = array_flip( $filters['surface'] ?? array() );
		$sizes    = array_flip( $filters['size'] ?? array() );
		$wanted   = array();
		foreach ( $cards as $at => $card ) {
			if ( empty( $card['photos'] ) || '' === $card['picture']['src'] ) {
				continue;
			}
			$options = array();
			foreach ( $card['photos'] as $photo ) {
				if ( (int) $photo[0] === $tone && ( ! $photo[3] || array() === $surfaces || isset( $surfaces[ (int) $photo[3] ] ) ) && ( ! $photo[4] || array() === $sizes || isset( $sizes[ (int) $photo[4] ] ) ) ) {
					$options[] = $photo;
				}
			}
			$shown = null;
			foreach ( $options as $photo ) {
				if ( is_string( $photo[1] ) && '' !== $photo[1] ) {
					$shown = $photo;
					break;
				}
			}
			$chosen[ $at ] = array( $options, $shown );
			if ( null !== $shown && $shown[3] && ! empty( $list['offered']['surface'] ) ) {
				$wanted[ (int) $shown[3] ] = true;
			}
		}
		$definition = afoideli_family_definition( AFOIDELI_TILES_FAMILY );
		if ( array() !== $chosen && null !== $definition ) {
			$ask = array( 'colour' => array( $tone ) );
			if ( array() !== $wanted ) {
				$ask['surface'] = array_keys( $wanted );
			}
			$words = afoideli_listing_choice_words( $definition, $list, $ask );
		}
	}
	foreach ( $cards as $at => $card ) {
		$card['kind']           = $kind;
		$card['path']           = $prefix . ( 'product' === $kind ? '/products/' : '/collections/' ) . $card['slug'];
		$card['picture']['url'] = afoideli_family_media( $card['picture']['src'] );
		if ( 'collection' === $kind ) {
			$facts = array();
			if ( $card['facts']['colours'] > 0 ) {
				$facts[] = afoideli_family_count( $labels, 'colours', (int) $card['facts']['colours'] );
			}
			if ( '' !== $format ) {
				$facts[] = $format;
			} elseif ( $card['facts']['sizes'] > 0 ) {
				$facts[] = afoideli_family_count( $labels, 'sizes', (int) $card['facts']['sizes'] );
			} elseif ( $card['facts']['products'] > 0 ) {
				$facts[] = afoideli_family_count( $labels, 'products', (int) $card['facts']['products'] );
			}
			$card['facts'] = $facts;
		} elseif ( isset( $chosen[ $at ] ) ) {
			list( $options, $shown ) = $chosen[ $at ];
			if ( 1 === count( $options ) && '' !== (string) $options[0][2] ) {
				$card['path'] .= '?cod=' . rawurlencode( (string) $options[0][2] );
			}
			if ( null === $shown ) {
				// This model has photographs of other finishes only.
				$card['picture']['url'] = '';
			} else {
				$card['picture']['url'] = afoideli_family_media( $shown[1] );
				$card['picture']['alt'] = implode( ' · ', array_filter( array( $card['name'], $words['colour'][ $tone ] ?? '', $shown[3] ? ( $words['surface'][ (int) $shown[3] ] ?? '' ) : '' ), 'strlen' ) );
				// The photograph of a finish is not the card picture's file: its size is not the card's.
				$card['picture']['width']    = 0;
				$card['picture']['height']   = 0;
				$card['picture']['position'] = '';
				$card['picture']['finish']   = true;
			}
		}
		if ( 'product' === $kind ) {
			list( $card['name'], $card['type'] ) = afoideli_tiles_card_terms( $card['name'], $card['type'], $lang );
		}
		unset( $card['photos'] );
		$cards[ $at ] = $card;
	}
	return $cards;
}

/**
 * Prints some dressed cards (views/tile-category-card.php): the one markup of a card, in the first HTML and in every
 * later answer.
 *
 * @param array  $cards  afoideli_tiles_dress().
 * @param array  $labels afoideli_tiles_labels().
 * @param bool   $eager  Whether the first picture printed is the page's first (loaded at once).
 */
function afoideli_tiles_print_cards( $cards, $labels, $eager = false ) {
	foreach ( $cards as $afoideli_tiles_card ) {
		$afoideli_tiles_l     = $labels;
		$afoideli_tiles_eager = $eager && '' !== $afoideli_tiles_card['picture']['url'];
		include get_template_directory() . '/views/tile-category-card.php';
		$eager = $eager && '' === $afoideli_tiles_card['picture']['url'];
	}
}

/**
 * The plugin's filter afoideli_listing_cards_html: the cards a page's script asks for after the first HTML, printed by
 * the same template.
 *
 * @param string|null $html  What an earlier family answered.
 * @param array       $cards The cards.
 * @param array       $args  family, lang, sub, kind, filters, offset.
 * @return string|null
 */
function afoideli_tiles_cards_html( $html, $cards, $args ) {
	unset( $html );
	$list = afoideli_listing_list( AFOIDELI_TILES_FAMILY, (string) $args['lang'], (string) $args['sub'] );
	if ( null === $list ) {
		return '';
	}
	ob_start();
	afoideli_tiles_print_cards( afoideli_tiles_dress( $cards, (string) $args['kind'], (string) $args['lang'], (array) $args['filters'], $list ), afoideli_tiles_labels( (string) $args['lang'] ) );
	return (string) ob_get_clean();
}

/**
 * Everything the template prints: the page's totals, its looks, the first batch of each of its two sequences (or the
 * page of a sequence the address asks for) and which groups of filters it offers. Read from the listing tables: no
 * record is read, and what is read does not grow with the catalogue.
 *
 * @param array  $hit  afoideli_tiles_route().
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_tiles_model( $hit, $lang ) {
	$labels     = afoideli_tiles_labels( $lang );
	$definition = afoideli_family_definition( AFOIDELI_TILES_FAMILY );
	$list       = $hit['list'];
	$prefix     = 'en' === $lang ? '/en' : '';
	$base       = $prefix . '/categories/' . AFOIDELI_TILES_CATEGORY;
	$look       = null !== $hit['look'] ? $hit['looks'][ $hit['look'] ] : null;
	$path       = null === $look ? $base : $base . '/' . $look['id'];
	$batch      = afoideli_family_batch( AFOIDELI_TILES_FAMILY );
	$totals     = array(
		'collection' => (int) ( $list['totals']['collection'] ?? 0 ),
		'product'    => (int) ( $list['totals']['product'] ?? 0 ),
	);

	// The two sequences: each from its first card, but the one whose page the address names.
	$views = array();
	foreach ( array( 'collection', 'product' ) as $view ) {
		$number = $view === $hit['view'] ? (int) $hit['number'] : 1;
		$offset = ( $number - 1 ) * $batch;
		$cards  = $totals[ $view ] > 0 ? afoideli_listing_slice( $definition, $list, $view, $offset, $batch ) : array();
		$views[ $view ] = array(
			'cards'  => afoideli_tiles_dress( $cards, $view, $lang, array(), $list ),
			'total'  => $totals[ $view ],
			'offset' => $offset,
			'number' => $number,
			'next'   => $offset + count( $cards ) < $totals[ $view ] ? afoideli_family_sequence_path( $path, $view, $number + 1 ) : '',
			'prev'   => $number > 1 ? afoideli_family_sequence_path( $path, $view, $number - 1 ) : '',
		);
	}

	// The line of looks: All, then each look that has a collection in this language, in the tree's order.
	$subs  = afoideli_listing_subs( AFOIDELI_TILES_FAMILY, $lang );
	$looks = array(
		array(
			'id'      => '',
			'label'   => $labels['all'],
			'aria'    => $labels['all_label'],
			'path'    => $base,
			'current' => null === $look,
		),
	);
	foreach ( $hit['looks'] as $id => $entry ) {
		if ( empty( $subs[ $id ]['collection'] ) ) {
			continue;
		}
		$looks[] = array(
			'id'      => $id,
			'label'   => $entry['short'],
			'aria'    => '',
			'path'    => $base . '/' . $id,
			'current' => null !== $look && $look['id'] === $id,
		);
	}

	// The makers of the page, by name, for its description: a short list, one row for each maker.
	$makers = array();
	foreach ( afoideli_listing_all_choices( $definition, $list, 'maker', 200 ) as $maker ) {
		$makers[] = $maker['text'];
	}

	$first = $views['collection']['cards'][0] ?? null;
	return array(
		'lang'    => $lang,
		'langs'   => $hit['langs'],
		'labels'  => $labels,
		'name'    => $hit['category']->name,
		'look'    => null === $look ? null : array(
			'id'   => $look['id'],
			'name' => $look['name'],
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
		'looks'   => $looks,
		'views'   => $views,
		'offered' => $list['offered'],
		'makers'  => $makers,
		'batch'   => $batch,
		'listing' => array(
			'url'   => rest_url( 'afd/v1/listing/' . AFOIDELI_TILES_FAMILY ),
			'build' => (int) $list['build'],
			'sub'   => null === $look ? '' : $look['id'],
		),
		'example' => null !== $first ? sprintf( $labels['example'], $first['name'] ) : '',
		'assist'  => afoideli_family_assist( $lang ),
	);
}

// ------------------------------------------------------------------------------------------------- the page

/**
 * A maker of the page: its id and its name as its record writes it.
 *
 * @param string $id The brand's id.
 * @return array{id: string, name: string}
 */
function afoideli_tiles_brand( $id ) {
	static $brands = array();
	if ( ! isset( $brands[ $id ] ) ) {
		$record        = afoideli_record( 'brand', $id );
		$brands[ $id ] = array(
			'id'   => $id,
			'name' => is_array( $record ) && is_string( $record['name'] ?? null ) && '' !== $record['name'] ? $record['name'] : $id,
		);
	}
	return $brands[ $id ];
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * What a card's picture asks for (D-121): the `sizes` of the cards at the number of columns the page opens with, as the
 * sheet draws them for each width of the screen, measured in Chrome from 320 to 1920 px on /categories/tiles/
 * (docs/locks/tile-category.md, part 4). A card made larger by the visitor's choice of fewer columns is lazy, and a
 * browser that knows a lazy picture's laid-out width (`sizes="auto"`) asks for that. The first card's is the head's
 * preload's too.
 *
 * @return string
 */
function afoideli_tiles_sizes() {
	return '(max-width: 599px) calc(50vw - 23px), (max-width: 1050px) calc(30.9vw - 5px), (max-width: 1319px) calc(22.4vw + 1px), (max-width: 1550px) calc(18.4vw - 10px), 275px';
}

/**
 * The page's heading as one line: «Πλακάκια», or «Πλακάκια · Όψη terracotta» on a look's page.
 *
 * @param array $model afoideli_tiles_model().
 * @return string
 */
function afoideli_tiles_heading( $model ) {
	return null === $model['look'] ? $model['name'] : $model['name'] . ' · ' . $model['look']['name'];
}

/**
 * The page's description, from what the page shows: its heading, the counts of its two views and its makers. «Πλακάκια:
 * 148 συλλογές και 551 προϊόντα των Ceramica Sant'Agostino, Florim, Kronos, Mutina, Provenza και WOW Design.» A later
 * page of a sequence says which page it is.
 *
 * @param array $model afoideli_tiles_model().
 * @return string
 */
function afoideli_tiles_description( $model ) {
	$labels = $model['labels'];
	$counts = array( afoideli_family_count( $labels, 'coll', $model['views']['collection']['total'] ) );
	if ( $model['views']['product']['total'] > 0 ) {
		$counts[] = afoideli_family_count( $labels, 'products', $model['views']['product']['total'] );
	}
	$text = sprintf( $labels['description'], afoideli_tiles_heading( $model ), afoideli_family_series( $counts, $labels['and'] ), afoideli_family_series( $model['makers'], $labels['and'] ) );
	return $model['number'] > 1 ? $text . ' ' . afoideli_tiles_page_words( $model ) . '.' : $text;
}

/**
 * The words that tell a later page of a sequence from the first: «Συλλογές, σελίδα 2», «Products, page 3».
 *
 * @param array $model afoideli_tiles_model().
 * @return string
 */
function afoideli_tiles_page_words( $model ) {
	$labels = $model['labels'];
	return $labels[ 'product' === $model['view'] ? 'products' : 'collections' ] . ', ' . sprintf( $labels['page'], $model['number'] );
}

/**
 * The page's head, of the shape of a pack page's (inc/head.php prints it): title, description, canonical, the other
 * language, Open Graph, preloads, `noindex` and `ld` (the JSON-LD), as the tile collection's (D-031). Each page of a
 * sequence is its own page: its own canonical address, its own title, and the same page of the other language where
 * that language's sequence is as long (D-103).
 *
 * @param array $model afoideli_tiles_model().
 * @param array $frame The language's /__frame record.
 * @return array
 */
function afoideli_tiles_head( $model, $frame ) {
	$title       = ( null === $model['look'] ? '' : $model['look']['name'] . ' · ' ) . $model['name'] . ( $model['number'] > 1 ? ' · ' . afoideli_tiles_page_words( $model ) : '' ) . ' · ' . $model['labels']['business'];
	$description = afoideli_tiles_description( $model );

	// The social picture: the first collection's card, the first picture the page shows.
	$picture = null;
	foreach ( $model['views']['collection']['cards'] as $collection ) {
		if ( '' !== $collection['picture']['url'] ) {
			$picture = $collection['picture'];
			break;
		}
	}
	$el = '/categories/' . AFOIDELI_TILES_CATEGORY . ( null === $model['look'] ? '' : '/' . $model['look']['id'] );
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
			'preload_sizes' => afoideli_tiles_sizes(),
			'priority'    => true,
			'ld'          => static function ( $description, $canonical, $picture ) use ( $model ) {
				return afoideli_tiles_structured_data( $model, $description, $canonical, $picture );
			},
		)
	);
}

/**
 * The structured data: a CollectionPage whose main entity is the list of the collections this page shows, each by its
 * maker, name and address and its place in the whole sequence, and a BreadcrumbList matching the trail. It states what
 * the page holds and no more: the collections of this page of the sequence, with the sequence's length as the list's
 * `numberOfItems` (D-103). Nothing sold: no Product, Offer, price, availability, rating, GTIN or code. The products are
 * not listed: the page opens on its collections (D-066's rule for the taps).
 *
 * @param array      $model       afoideli_tiles_model().
 * @param string     $description The page's description.
 * @param string     $canonical   The page's address.
 * @param array|null $picture     The social picture.
 * @return array
 */
function afoideli_tiles_structured_data( $model, $description, $canonical, $picture ) {
	$page = array(
		'@type'       => 'CollectionPage',
		'@id'         => $canonical . '#page',
		'url'         => $canonical,
		'name'        => afoideli_tiles_heading( $model ),
		'description' => $description,
		'inLanguage'  => $model['lang'],
		'breadcrumb'  => array( '@id' => $canonical . '#breadcrumb' ),
	);
	if ( null !== $picture ) {
		$page['image'] = $picture['url'];
	}
	$page['mainEntity'] = afoideli_family_collection_list( $model['views']['collection'] );
	$crumbs             = array(
		$model['home'],
		array(
			'label' => $model['name'],
			'path'  => $model['base'],
		),
	);
	if ( null !== $model['look'] ) {
		$crumbs[] = array(
			'label' => $model['look']['name'],
			'path'  => $model['path'],
		);
	}
	return afoideli_family_graph( array( $page, afoideli_family_breadcrumb( $crumbs, $canonical ) ) );
}
