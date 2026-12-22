<?php
/**
 * The frame's opening (D-119, v2 by D-131): the page's wrapper, the skip link and the header of the merged design of
 * #76: Menu and Search on the left, the centred wordmark, Showrooms, the saved list with its count and the other
 * language on the right, on paper on every page (D-218). Printed to a string by
 * afoideli_frame_record() and printed through afoideli_render(), so its addresses are the pack's tokens.
 *
 * Variables:
 *   $afoideli_frame_lang    "el" or "en".
 *   $afoideli_frame_data    The language's prepared data (afoideli_frame_data()), or an empty array.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_frame_w     = static function ( $key ) use ( $afoideli_frame_lang ) {
	return afoideli_word( $afoideli_frame_lang, $key, '' );
};

// The Greek lockup is the layouts' own PNG; the English one the supplied Latin SVG (Wordmark.tsx).
$afoideli_frame_logo_html = 'en' === $afoideli_frame_lang
	? '<img class="logo-ink" alt="" width="874" height="227" decoding="async" src="%%THEME%%/assets/media/afoideli-logo-en-ink.11frwe-jontiz.svg"/>'
	: '<img class="logo-ink" alt="" width="1600" height="396" decoding="async" src="%%THEME%%/assets/img/floor-bath/logo-black.png"/>';
$afoideli_frame_logo_class = 'en' === $afoideli_frame_lang ? 'logo logo--latin' : 'logo';

$afoideli_frame_other  = 'en' === $afoideli_frame_lang ? 'el' : 'en';
// The saved list's accessible name holds its visible word (WCAG 2.5.3): the full name where it begins with that word
// («Λίστα»), else the word itself («List»).
$afoideli_frame_short      = $afoideli_frame_w( 'site.shell.listShort' );
$afoideli_frame_full       = $afoideli_frame_w( 'ds.shortlist' );
$afoideli_frame_saved_name = '' !== $afoideli_frame_short && 0 !== mb_stripos( $afoideli_frame_full, $afoideli_frame_short ) ? $afoideli_frame_short : $afoideli_frame_full;
$afoideli_frame_rooms  = '';
foreach ( (array) ( $afoideli_frame_data['menu']['side'] ?? array() ) as $afoideli_frame_side ) {
	if ( 'page' === ( $afoideli_frame_side['kind'] ?? '' ) && preg_match( '#^(/en)?/showrooms$#', (string) $afoideli_frame_side['href'] ) ) {
		$afoideli_frame_rooms = '<a class="fh-link" href="' . afoideli_frame_href( (string) $afoideli_frame_side['href'] ) . '">' . afoideli_frame_text( afoideli_frame_word( $afoideli_frame_lang, $afoideli_frame_side ) ) . '</a>';
	}
}

echo '<div class="ad-page"><a class="ad-skip" href="#main">' . afoideli_frame_text( $afoideli_frame_w( 'tpl.header.skipLink' ) ) . '</a>'
	. '<header class="header fh" data-afd="FrameNav" data-afd-i="0"><div class="fh-bar">'
	. '<div class="fh-tools fh-tools--start">'
	. '<button type="button" class="hbtn fh-menu" id="menu-toggle" aria-label="' . esc_attr( $afoideli_frame_w( 'ds.menu' ) ) . '" aria-haspopup="dialog" aria-expanded="false" aria-controls="menu-panel">' . afoideli_frame_icon( 'menu' ) . '<span class="fh-label">' . afoideli_frame_text( $afoideli_frame_w( 'ds.menu' ) ) . '</span></button>'
	. '<button type="button" class="hbtn hbtn--search" aria-expanded="false" aria-controls="header-search" aria-label="' . esc_attr( $afoideli_frame_w( 'ds.search' ) ) . '">' . afoideli_frame_icon( 'search' ) . '<span class="fh-label">' . afoideli_frame_text( $afoideli_frame_w( 'ds.search' ) ) . '</span></button>'
	. '</div>'
	. '<a class="' . esc_attr( $afoideli_frame_logo_class ) . '" aria-label="' . esc_attr( $afoideli_frame_w( 'site.shell.logoLabel' ) ) . '" href="' . afoideli_frame_href( 'en' === $afoideli_frame_lang ? '/en' : '/' ) . '">' . $afoideli_frame_logo_html . '</a>'
	. '<div class="fh-tools fh-tools--end header-cluster">'
	. $afoideli_frame_rooms
	. '<button type="button" class="hbtn fh-saved" aria-haspopup="dialog" aria-expanded="false" aria-label="' . esc_attr( $afoideli_frame_saved_name ) . '">' . afoideli_frame_icon( 'list' ) . '<span class="fh-label">' . afoideli_frame_text( $afoideli_frame_w( 'site.shell.listShort' ) ) . '</span></button>'
	. '<a class="fh-lang" lang="' . $afoideli_frame_other . '" hreflang="' . $afoideli_frame_other . '" aria-label="' . esc_attr( afoideli_frame_lang_name( $afoideli_frame_lang, $afoideli_frame_other ) ) . '" href="%%ALT:' . $afoideli_frame_other . '%%">' . afoideli_frame_text( $afoideli_frame_w( 'tpl.header.langCode' . ucfirst( $afoideli_frame_other ) ) ) . '</a>'
	. '</div></div></header>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
