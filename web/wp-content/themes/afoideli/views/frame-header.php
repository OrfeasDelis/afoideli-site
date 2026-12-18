<?php
/**
 * The frame's opening (D-119): the page's wrapper, the skip link and the header with its three buttons, as the Node
 * site's components/shell/Header and Wordmark drew it and the pack's fragments held it. Printed to a string by
 * afoideli_frame_record() and printed through afoideli_render(), so its addresses are the pack's tokens.
 *
 * Variables:
 *   $afoideli_frame_lang    "el" or "en".
 *   $afoideli_frame_variant "plain", the paper header, or "over", the light header over the home's opener photograph.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_frame_light = 'over' === $afoideli_frame_variant;
$afoideli_frame_w     = static function ( $key ) use ( $afoideli_frame_lang ) {
	return afoideli_word( $afoideli_frame_lang, $key, '' );
};
$afoideli_frame_plus  = ' <i class="xplus" aria-hidden="true">+</i>';
// The Greek lockup is the layouts' own PNG; the English one the supplied Latin SVG (Wordmark.tsx): black or ink on paper,
// white or paper over a photograph.
if ( 'en' === $afoideli_frame_lang ) {
	$afoideli_frame_logo = $afoideli_frame_light
		? array( 'assets/media/afoideli-logo-en-paper.0sr0i8hxuvuqh.svg', 874, 227 )
		: array( 'assets/media/afoideli-logo-en-ink.11frwe-jontiz.svg', 874, 227 );
} else {
	$afoideli_frame_logo = $afoideli_frame_light
		? array( 'assets/img/floor-bath/logo-white.png', 1600, 396 )
		: array( 'assets/img/floor-bath/logo-black.png', 1600, 396 );
}
$afoideli_frame_logo_class = trim( 'logo' . ( $afoideli_frame_light ? ' logo--light' : '' ) . ( 'en' === $afoideli_frame_lang ? ' logo--latin' : '' ) );

echo '<div class="ad-page"><a class="ad-skip" href="#main">' . afoideli_frame_text( $afoideli_frame_w( 'tpl.header.skipLink' ) ) . '</a>'
	. '<header class="header' . ( $afoideli_frame_light ? ' header--over header--light' : '' ) . '" data-afd="FrameNav" data-afd-i="0"><div class="shell header-in">'
	. '<a class="' . esc_attr( $afoideli_frame_logo_class ) . '" aria-label="' . esc_attr( $afoideli_frame_w( 'site.shell.logoLabel' ) ) . '" href="' . afoideli_frame_href( 'en' === $afoideli_frame_lang ? '/en' : '/' ) . '">'
	. '<img alt="" width="' . (int) $afoideli_frame_logo[1] . '" height="' . (int) $afoideli_frame_logo[2] . '" decoding="async" data-nimg="1" style="color:transparent" src="%%THEME%%/' . esc_attr( $afoideli_frame_logo[0] ) . '"/></a>'
	. '<div class="header-cluster">'
	. '<button type="button" class="hbtn hbtn--search" aria-expanded="false" aria-controls="header-search">' . afoideli_frame_text( $afoideli_frame_w( 'ds.search' ) ) . $afoideli_frame_plus . '</button>'
	. '<button type="button" class="hbtn" aria-haspopup="dialog" aria-expanded="false" aria-label="' . esc_attr( $afoideli_frame_w( 'ds.shortlist' ) ) . '">' . afoideli_frame_text( $afoideli_frame_w( 'site.shell.listShort' ) ) . $afoideli_frame_plus . '</button>'
	. '<button type="button" class="hbtn" id="menu-toggle" aria-expanded="false" aria-controls="menu-panel">' . afoideli_frame_text( $afoideli_frame_w( 'ds.menu' ) ) . $afoideli_frame_plus . '</button>'
	. '</div></div></header>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
