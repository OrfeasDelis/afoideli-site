<?php
/**
 * The home page's main element, v2 (D-136), from the merged design of #76: the opener, a manual sequence of product
 * categories that fills the first viewport under the transparent header; the product families with «More categories»;
 * the company section with its figures; the rolling brand ribbon. The showrooms are the footer's (D-131). Printed to a
 * string by afoideli_home_page() and printed through afoideli_render(), so its addresses are the pack's tokens. Every
 * word is the theme's messages, navigation.json's or the records'; nothing is written here.
 *
 * Without script the opener shows its first slide and every category stays a plain link (the families, «More
 * categories», the menu and the footer); home.js adds the previous and next buttons, swipe, the arrow keys and the
 * ribbon's pause.
 *
 * Variables:
 *   $afoideli_home The model of afoideli_home_model().
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_home_lang = $afoideli_home['lang'];
$afoideli_home_w    = static fn( $key ) => afoideli_word( $afoideli_home_lang, $key, '' );
$afoideli_home_t    = static fn( $text ) => afoideli_frame_text( $text );
$afoideli_home_a    = static fn( $text ) => afoideli_home_attr( $text );
$afoideli_home_pad  = static fn( $n ) => str_pad( (string) (int) $n, 2, '0', STR_PAD_LEFT );

/**
 * A picture of the page: its widths and size where known. The first slide's is fetched first; a family's lazily; a
 * later slide's address waits in data attributes until home.js shows that slide (a hidden slide lies inside the
 * viewport, where a lazy picture would load at once).
 */
$afoideli_home_img = static function ( $picture, $class, $sizes, $mode ) use ( $afoideli_home_a ) {
	if ( ! is_array( $picture ) ) {
		return '';
	}
	$first = 'first' === $mode;
	$later = 'later' === $mode;
	$html  = '<img class="' . $class . '" alt="' . $afoideli_home_a( (string) $picture['alt'] ) . '"'
		. ( $first ? ' fetchpriority="high"' : ' loading="lazy"' ) . ' decoding="async"';
	if ( $picture['width'] > 0 && $picture['height'] > 0 ) {
		$html .= ' width="' . (int) $picture['width'] . '" height="' . (int) $picture['height'] . '"';
	}
	if ( '' !== (string) $picture['srcset'] ) {
		$html .= ' ' . ( $later ? 'data-srcset' : 'srcset' ) . '="' . esc_attr( $picture['srcset'] ) . '" sizes="' . ( $first || $later ? '' : 'auto, ' ) . $sizes . '"';
	}
	if ( ! empty( $picture['position'] ) ) {
		$html .= ' style="object-position:' . $afoideli_home_a( (string) $picture['position'] ) . '"';
	}
	return $html . ' ' . ( $later ? 'data-src' : 'src' ) . '="' . esc_attr( $picture['src'] ) . '">';
};

$afoideli_home_html = '<main id="main" class="site-main hv" data-afd="EnquirySiteProvider" data-afd-i="0">'
	. '<h1 class="sr-only">' . $afoideli_home_t( $afoideli_home['title'] ) . '</h1>';

// The opener: one slide per category of navigation.json's `home.worlds`, the first shown.
$afoideli_home_slides = $afoideli_home['worlds'];
$afoideli_home_count  = count( $afoideli_home_slides );
$afoideli_home_html  .= '<section class="hv-hero" id="home-opener" aria-roledescription="carousel" aria-label="' . $afoideli_home_a( $afoideli_home_w( 'site.home.countCategories' ) ) . '" data-afd="Hero" data-afd-i="0">';
foreach ( $afoideli_home_slides as $afoideli_home_i => $afoideli_home_slide ) {
	$afoideli_home_first = 0 === $afoideli_home_i;
	$afoideli_home_html .= '<article class="hv-slide" id="home-slide-' . (int) $afoideli_home_i . '" aria-roledescription="slide" aria-label="' . (int) ( $afoideli_home_i + 1 ) . ' / ' . (int) $afoideli_home_count . '"'
		. ( $afoideli_home_first ? ' data-active="true"' : ' data-active="false" aria-hidden="true" inert' ) . '>'
		. '<div class="hv-scene">' . $afoideli_home_img( $afoideli_home_slide['picture'], 'hv-scene__img', 'max(100vw, 160vh)', $afoideli_home_first ? 'first' : 'later' ) . '</div>'
		. '<div class="hv-feature"><h2>' . $afoideli_home_t( $afoideli_home_slide['label'] ) . '</h2>'
		. '<a class="hv-link hv-link--light" href="' . afoideli_home_href( $afoideli_home_slide['href'] ) . '">' . $afoideli_home_t( $afoideli_home_w( 'site.nav.seeCategory' ) ) . '</a></div></article>';
}
if ( $afoideli_home_count > 1 ) {
	$afoideli_home_html .= '<div class="hv-pager" hidden>'
		. '<p class="hv-progress" aria-hidden="true"><span class="hv-progress__now">01</span><i style="--hv-n:' . (int) $afoideli_home_count . '"></i><span>' . $afoideli_home_pad( $afoideli_home_count ) . '</span></p>'
		. '<button type="button" class="hv-round" data-dir="-1" aria-controls="home-opener" aria-label="' . $afoideli_home_a( $afoideli_home_w( 'ds.prev' ) ) . '">' . afoideli_frame_icon( 'next' ) . '</button>'
		. '<button type="button" class="hv-round" data-dir="1" aria-controls="home-opener" aria-label="' . $afoideli_home_a( $afoideli_home_w( 'ds.next' ) ) . '">' . afoideli_frame_icon( 'next' ) . '</button></div>'
		. '<p class="sr-only" aria-live="polite" data-hv-announce></p>';
}
$afoideli_home_html .= '<a class="hv-down" href="#categories" aria-label="' . $afoideli_home_a( $afoideli_home_w( 'site.common.categories' ) ) . '">' . afoideli_frame_icon( 'down' ) . '</a></section>';

// The product families: the featured categories with their pictures, then «More categories».
$afoideli_home_html .= '<section class="hv-section hv-families" id="categories" aria-labelledby="home-categories-title"><div class="hv-top">'
	. '<h2 id="home-categories-title">' . $afoideli_home_t( $afoideli_home_w( 'site.common.categories' ) ) . '</h2>';
if ( null !== $afoideli_home['moodboards'] ) {
	$afoideli_home_html .= '<a class="hv-link" href="' . afoideli_home_href( $afoideli_home['moodboards']['href'] ) . '">' . $afoideli_home_t( $afoideli_home['moodboards']['label'] ) . '</a>';
}
$afoideli_home_html .= '</div><div class="hv-gallery">';
foreach ( $afoideli_home['families'] as $afoideli_home_family ) {
	$afoideli_home_html .= '<a class="hv-family' . ( null === $afoideli_home_family['picture'] ? ' hv-family--plain' : '' ) . '" data-category="' . esc_attr( $afoideli_home_family['id'] ) . '" href="' . afoideli_home_href( $afoideli_home_family['href'] ) . '"' . '>'
		. $afoideli_home_img( $afoideli_home_family['picture'], 'hv-family__img', '(max-width: 760px) 50vw, 33vw', 'lazy' )
		. '<h3><span>' . $afoideli_home_t( $afoideli_home_family['label'] ) . ( $afoideli_home_family['holds'] ? '' : '<small>' . $afoideli_home_t( $afoideli_home['requestWord'] ) . '</small>' ) . '</span>' . afoideli_frame_icon( 'next' ) . '</h3></a>';
}
$afoideli_home_html .= '</div>';
if ( array() !== $afoideli_home['more'] ) {
	$afoideli_home_html .= '<details class="hv-more"><summary>' . $afoideli_home_t( $afoideli_home['moreWord'] ) . afoideli_frame_icon( 'plus' ) . '</summary><ul>';
	foreach ( $afoideli_home['more'] as $afoideli_home_entry ) {
		$afoideli_home_html .= '<li><a href="' . afoideli_home_href( $afoideli_home_entry['href'] ) . '">' . $afoideli_home_t( $afoideli_home_entry['label'] ) . afoideli_frame_icon( 'next' ) . '</a></li>';
	}
	$afoideli_home_html .= '</ul></details>';
}
$afoideli_home_html .= '</section>';

// The company section: its statement and figures, as the home has them (site.home, the prepared counts).
$afoideli_home_html .= '<section class="hv-company" aria-labelledby="home-company-title">'
	. '<p class="hv-kicker">' . $afoideli_home_t( $afoideli_home_w( 'site.home.companyKicker' ) ) . '</p>'
	. '<h2 id="home-company-title">' . $afoideli_home_t( $afoideli_home_w( 'site.home.companyTitle' ) ) . '</h2><dl>';
foreach ( $afoideli_home['counts'] as $afoideli_home_figure ) {
	$afoideli_home_html .= '<div><dt>' . $afoideli_home_pad( $afoideli_home_figure[0] ) . '</dt><dd>' . $afoideli_home_t( $afoideli_home_figure[1] ) . '</dd></div>';
}
$afoideli_home_html .= '</dl></section>';

// The brand ribbon: every brand of the line in its editorial order, one copy of each link for the keyboard and
// assistive technology; a second, hidden and inert copy closes the loop of the motion.
if ( array() !== $afoideli_home['brands'] ) {
	$afoideli_home_marks = '';
	foreach ( $afoideli_home['brands'] as $afoideli_home_b ) {
		$afoideli_home_face = isset( $afoideli_home_b['logo'] )
			? '<img loading="lazy" decoding="async" src="%%THEME%%/assets/img' . $afoideli_home_a( $afoideli_home_b['logo'] ) . '" alt="' . $afoideli_home_a( $afoideli_home_b['name'] ) . '">'
			: '<span class="hv-brand__name">' . $afoideli_home_t( $afoideli_home_b['name'] ) . '</span>';
		$afoideli_home_marks .= '<li>' . ( isset( $afoideli_home_b['href'] )
			? '<a href="' . afoideli_home_href( $afoideli_home_b['href'] ) . '">' . $afoideli_home_face . '</a>'
			: '<span>' . $afoideli_home_face . '</span>' ) . '</li>';
	}
	$afoideli_home_html .= '<section class="hv-section hv-brands" aria-labelledby="home-brands-title" data-afd="BrandLine" data-afd-i="0"><div class="hv-top">'
		. '<h2 id="home-brands-title">' . $afoideli_home_t( $afoideli_home_w( 'site.common.brands' ) ) . '</h2><div class="hv-top__tools">'
		. '<a class="hv-link" href="' . afoideli_home_href( $afoideli_home['brandsPage'] ) . '">' . $afoideli_home_t( $afoideli_home_w( 'ds.allBrands' ) ) . '</a></div></div>'
		. '<div class="hv-ribbon" style="--hv-brands:' . count( $afoideli_home['brands'] ) . '"><div class="hv-track">'
		. '<ul class="hv-marks" id="home-brands-line">' . $afoideli_home_marks . '</ul>'
		. '<ul class="hv-marks hv-marks--echo" aria-hidden="true" inert>' . $afoideli_home_marks . '</ul>'
		. '</div></div></section>';
}

$afoideli_home_html .= '</main>';

echo $afoideli_home_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
