<?php
/**
 * What the three sanitary page families draw the same way (D-222): the photograph that opens a page, the catalogue
 * cards, the round samples, the icons, the photograph viewer and the words they share. The category
 * (inc/sanitary-category.php), the collection (inc/sanitary-collection.php) and the product (inc/sanitary-product.php)
 * call it; each keeps its own route, model, head and view. The bathroom furniture category, which is drawn from the same
 * listing rules, keeps its earlier look and uses none of this.
 *
 * Loaded with it: assets/css/sanitary.css (every rule under `.sw`, the root element of a sanitary page) and
 * assets/js/sanitary.js, before each family's own.
 *
 * Nothing here reads a record or writes to the database. No record is named.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The page families that share the look. */
const AFOIDELI_SANWARE_FAMILIES = array( 'sanitary-category', 'sanitary-collection', 'sanitary-product' );

/** The most collections one visit's opener shows, and the most the page offers it to draw from. */
const AFOIDELI_SANWARE_OPENER = 4;
const AFOIDELI_SANWARE_POOL   = 12;

/**
 * The words the three pages share.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_sanware_labels( $lang ) {
	$el = array(
		'featured'   => 'Επιλεγμένες συλλογές',
		'photos'     => 'Φωτογραφίες συλλογής',
		'previous'   => 'Προηγούμενη φωτογραφία',
		'next'       => 'Επόμενη φωτογραφία',
		'enlarge'    => 'Μεγέθυνση',
		'close'      => 'Κλείσιμο',
		'filters'    => 'Φίλτρα',
		'palette'    => 'Παλέτα',
		'finish'     => 'Φινίρισμα',
		'clear'      => 'Καθαρισμός',
		'show'       => 'Εμφάνιση',
		'remove'     => 'Αφαίρεση',
		'all'        => 'Όλα',
		'extras'     => 'Συμπληρωματικά',
		'catalogue'  => 'Κατάλογος',
		'more'       => 'Περισσότερα προϊόντα',
		'none'       => 'Δεν βρέθηκαν προϊόντα για αυτές τις επιλογές.',
		'view_set'   => 'Στη συλλογή',
		'failed'     => 'Η φόρτωση δεν ολοκληρώθηκε. Δοκιμάστε ξανά.',
		'photo_fail' => 'Η εικόνα δεν φορτώθηκε.',
		'save'       => 'Προσθήκη στη λίστα επιλογών',
		'pending'    => 'Εικόνα σε αναμονή',
	);
	$en = array(
		'featured'   => 'Featured collections',
		'photos'     => 'Collection photos',
		'previous'   => 'Previous photo',
		'next'       => 'Next photo',
		'enlarge'    => 'Enlarge',
		'close'      => 'Close',
		'filters'    => 'Filters',
		'palette'    => 'Palette',
		'finish'     => 'Finish',
		'clear'      => 'Clear',
		'show'       => 'Show',
		'remove'     => 'Remove',
		'all'        => 'All',
		'extras'     => 'Accessories',
		'catalogue'  => 'Catalogue',
		'more'       => 'More products',
		'none'       => 'No products match these choices.',
		'view_set'   => 'View collection',
		'failed'     => 'Loading did not finish. Try again.',
		'photo_fail' => 'The image could not load.',
		'save'       => 'Add to shortlist',
		'pending'    => 'Image pending',
	);
	$labels            = 'en' === $lang ? $en : $el;
	$labels['save']    = afoideli_word( $lang, 'ds.save', $labels['save'] );
	$labels['pending'] = afoideli_word( $lang, 'ds.imagePending', $labels['pending'] );
	return $labels;
}

/**
 * An icon of the sanitary pages, inline, in the text's colour; decorative, its button carries the words.
 *
 * @param string $name left, right, expand, filter, photo, grid, plus, check, close, file.
 * @return string
 */
function afoideli_sanware_icon( $name ) {
	$paths = array(
		'left'   => 'M15 5l-7 7 7 7',
		'right'  => 'M9 5l7 7-7 7',
		'expand' => 'M3 9V3h6M15 3h6v6M21 15v6h-6M9 21H3v-6',
		'filter' => 'M2 7h3m5 0h12M2 17h12m5 0h3M10 7a2.5 2.5 0 1 1-5 0 2.5 2.5 0 1 1 5 0M19 17a2.5 2.5 0 1 1-5 0 2.5 2.5 0 1 1 5 0',
		'photo'  => 'M2 4h20v16H2zM2 16l5-5 5 5 5-6 5 5M14 8a1.2 1.2 0 1 1-2.4 0a1.2 1.2 0 1 1 2.4 0',
		'grid'   => 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z',
		'plus'   => 'M12 4v16M4 12h16',
		'check'  => 'M4 12.5l5.5 5.5L20 6.5',
		'close'  => 'M5 5l14 14M19 5L5 19',
		'file'   => 'M6 2h8l5 5v15H6zM14 2v5h5M9 13h7M9 17h7',
	);
	return '<svg class="ic ic-' . $name . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . $paths[ $name ] . '"/></svg>';
}

/**
 * A maker's round sample: its own picture of the finish, never a painted colour. Decorative: the name stands beside it
 * or on its control. An empty address draws the dashed ring of a part not yet chosen.
 *
 * @param string $url  The sample's address, or "".
 * @param int    $size The widest it is drawn, in CSS pixels.
 * @return string
 */
function afoideli_sanware_dot( $url, $size = 44 ) {
	if ( '' === (string) $url ) {
		return '<span class="dot blank"></span>';
	}
	return '<span class="dot"><img src="' . esc_url( $url ) . '"' . afoideli_family_srcset_attrs( $url, 0, $size . 'px' ) . ' width="' . (int) $size . '" height="' . (int) $size . '" alt="" loading="lazy" decoding="async"></span>';
}

/**
 * Gives a page record the transparent header over its opening photograph, as the home has it (D-131, D-136). A page
 * without an opener keeps the paper header.
 *
 * @param array|null $page afoideli_family_page().
 * @return array|null
 */
function afoideli_sanware_over( $page ) {
	if ( is_array( $page ) ) {
		$page['pre'] = afoideli_frame_record( $page['lang'], 'over' )['pre'];
	}
	return $page;
}

/**
 * The photograph that opens a page. Of a category: one room each of several collections, of which a visit is shown up to
 * four, drawn in the browser so that the page itself can be cached; the script stands beside the photographs, so the
 * one drawn is asked for at once and no other is. Of a collection: its own photographs, in order, each opening the
 * viewer. One photograph has no arrows; none prints nothing.
 *
 * @param array  $slides Each: id, url, width, height, alt, position, and for a category path, name, brand and
 *                       `holds`, the listing choices its products hold: { maker, set, line: { type: [colours] } }.
 * @param string $title  The page's h1, as plain text.
 * @param string $lang   "el" or "en".
 * @param string $credit For a collection, the line under its name, as HTML already escaped; "" for a category.
 * @return string
 */
function afoideli_sanware_opener( $slides, $title, $lang, $credit = '' ) {
	$slides = array_values( array_filter( $slides, static fn( $slide ) => '' !== (string) ( $slide['url'] ?? '' ) ) );
	return array() === $slides ? '' : afoideli_family_view(
		'sanitary-opener',
		array(
			'afoideli_sw_slides' => array_slice( $slides, 0, AFOIDELI_SANWARE_POOL ),
			'afoideli_sw_title'  => $title,
			'afoideli_sw_l'      => afoideli_sanware_labels( $lang ),
			'afoideli_sw_credit' => $credit,
		)
	);
}

/**
 * A product's card, the same on the three pages (views/sanitary-product-card.php).
 *
 * @param array  $card {
 *     @type string $id       The product's id.
 *     @type string $path     Its address, with the choice it opens on.
 *     @type string $brand    Its maker.
 *     @type string $name     Its short name: its collection's or its own.
 *     @type string $type     What it is.
 *     @type array  $picture  url, width, height, alt, position.
 *     @type bool   $contain  Whether the whole piece is kept in the frame (every isolated photograph).
 *     @type array  $picks    The finishes chosen on it: { name, sample }.
 *     @type array  $data     Further data attributes of the article, name → value.
 * }
 * @param array  $labels afoideli_sanware_labels().
 * @param string $level  The heading's element.
 */
function afoideli_sanware_print_product( $card, $labels, $level = 'h3' ) {
	$afoideli_sw_card  = $card;
	$afoideli_sw_l     = $labels;
	$afoideli_sw_level = 'h2' === $level ? 'h2' : 'h3';
	include get_template_directory() . '/views/sanitary-product-card.php';
}

/** What a product card's photograph asks for at each width of the screen (D-121). */
function afoideli_sanware_card_sizes() {
	return '(max-width: 1050px) 47vw, (max-width: 1160px) 30vw, 23vw';
}

/**
 * The full-screen viewer of the page's photographs, closed. assets/js/sanitary.js fills it.
 *
 * @param array $labels afoideli_sanware_labels().
 * @return string
 */
function afoideli_sanware_viewer( $labels ) {
	return '<dialog id="viewer" aria-label="' . esc_attr( $labels['photos'] ) . '"><div class="light-top"><span></span><button type="button" class="i-btn" data-close autofocus aria-label="' . esc_attr( $labels['close'] ) . '">' . afoideli_sanware_icon( 'close' ) . '</button></div>'
		. '<div class="light"><div id="large"></div>' . afoideli_sanware_steppers( $labels ) . '</div>'
		. '<div class="light-bottom"><div aria-live="polite"></div><a hidden>' . esc_html( $labels['view_set'] ) . '</a></div></dialog>';
}

/**
 * The two arrows of a set of photographs.
 *
 * @param array $labels afoideli_sanware_labels().
 * @return string
 */
function afoideli_sanware_steppers( $labels ) {
	return '<div class="steppers"><button type="button" class="i-btn" data-move="-1" aria-label="' . esc_attr( $labels['previous'] ) . '">' . afoideli_sanware_icon( 'left' ) . '</button><button type="button" class="i-btn" data-move="1" aria-label="' . esc_attr( $labels['next'] ) . '">' . afoideli_sanware_icon( 'right' ) . '</button></div>';
}

// The shared sheet stands before the family's (each registers `after => 'sanitary'`), the shared script before its
// script. The two sheets that restyle the earlier collection and product pages from outside do not reach these pages.
add_filter(
	'afoideli_page_scripts',
	static function ( $files, $record ) {
		if ( is_array( $record ) && in_array( $record['family'] ?? null, AFOIDELI_SANWARE_FAMILIES, true ) ) {
			array_unshift( $files, 'assets/js/sanitary.js' );
		}
		return $files;
	},
	20,
	2
);
add_action(
	'wp_enqueue_scripts',
	static function () {
		foreach ( AFOIDELI_SANWARE_FAMILIES as $family ) {
			if ( afoideli_family_is_current( $family ) ) {
				wp_dequeue_style( 'afoideli-editorial' );
				wp_dequeue_style( 'afoideli-legacy-catalogue' );
			}
		}
	},
	99
);
