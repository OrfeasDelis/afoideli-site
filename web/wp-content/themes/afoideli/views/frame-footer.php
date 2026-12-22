<?php
/**
 * The frame's end (D-119, v2 by D-131, D-218): the footer's bar with every destination as a plain link and the showrooms'
 * lines (on the home, the showrooms with their photographs before it); the menu's dialog; the saved list's drawer and the
 * toast, as the Node site's components/shell/Footer, components/ui/Shortlist and Toast drew them and the
 * pack's fragments held them. What it lists comes from the frame's prepared data (the plugin's inc/frame.php: the
 * categories in navigation.json's order with the taxonomy's labels, the showroom records, the settings), its words from
 * the theme's messages. Printed to a string by afoideli_frame_record() and printed through afoideli_render(), so its
 * addresses are the pack's tokens.
 *
 * Variables:
 *   $afoideli_frame_lang "el" or "en".
 *   $afoideli_frame_variant "plain"; "home" on the home; "bare" on a page about the showrooms; "but:<id>" on one's own.
 *   $afoideli_frame_data The language's prepared data (afoideli_frame_data()), or an empty array.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_frame_w = static function ( $key ) use ( $afoideli_frame_lang ) {
	return afoideli_word( $afoideli_frame_lang, $key, '' );
};
$afoideli_frame_link = static function ( $href, $label ) {
	return '<li><a href="' . afoideli_frame_href( $href ) . '">' . afoideli_frame_text( $label ) . '</a></li>';
};

// The showrooms: each record's name, address with its map, phones and hours. A field the record lacks is left out. The
// home shows them on paper with their photographs and a visit's enquiry (D-131); every other page as lines of the bar;
// a page about the showrooms holds them itself and has none here, a showroom's own page has the others (D-218).
$afoideli_frame_photos = 'home' === $afoideli_frame_variant;
$afoideli_frame_stores = 'bare' === $afoideli_frame_variant ? '' : afoideli_rooms_html(
	$afoideli_frame_lang,
	array_filter(
		(array) ( $afoideli_frame_data['showrooms'] ?? array() ),
		static fn( $room ) => 'but:' . $room['id'] !== $afoideli_frame_variant
	),
	array(
		'photo' => $afoideli_frame_photos,
		'visit' => $afoideli_frame_photos,
		'level' => 'h3',
	)
);
$afoideli_frame_showrooms = '' === $afoideli_frame_stores ? '' : '<section class="fx-rooms" aria-labelledby="fx-rooms-title"><h2 id="fx-rooms-title"' . ( $afoideli_frame_photos ? '' : ' class="ad-sr"' ) . '>' . afoideli_frame_text( $afoideli_frame_w( 'ds.showrooms' ) ) . '</h2><div class="fx-stores">' . $afoideli_frame_stores . '</div></section>';

// The bar: the footer's columns of navigation.json as plain links (every category, the site's pages, the spaces: every
// destination reachable without script), the showrooms' lines, then the wordmark, the email and the company's line.
$afoideli_frame_html = '<footer class="footer">' . ( $afoideli_frame_photos ? $afoideli_frame_showrooms : '' ) . '<div class="fx-bar"><div class="fx-top"><nav class="fx-map-links footer-cols" aria-label="' . esc_attr( $afoideli_frame_w( 'site.shell.footerMap' ) ) . '">';
foreach ( (array) ( $afoideli_frame_data['footer'] ?? array() ) as $afoideli_frame_column ) {
	$afoideli_frame_html .= '<ul class="footer-col" aria-label="' . esc_attr( $afoideli_frame_w( (string) ( $afoideli_frame_column['words'] ?? '' ) ) ) . '">';
	foreach ( (array) ( $afoideli_frame_column['links'] ?? array() ) as $afoideli_frame_entry ) {
		switch ( $afoideli_frame_entry['kind'] ?? '' ) {
			case 'categories':
				foreach ( (array) ( $afoideli_frame_data['categories'] ?? array() ) as $afoideli_frame_category ) {
					$afoideli_frame_html .= $afoideli_frame_link( (string) $afoideli_frame_category['href'], (string) $afoideli_frame_category['label'] );
				}
				break;
			case 'spaces':
				// The spaces' pages (D-136): the menu's data names them; the home no longer does.
				foreach ( (array) ( $afoideli_frame_data['menu']['spaces']['links'] ?? array() ) as $afoideli_frame_space ) {
					$afoideli_frame_html .= $afoideli_frame_link( (string) $afoideli_frame_space['href'], $afoideli_frame_w( (string) $afoideli_frame_space['words'] ) );
				}
				break;
			case 'page':
				$afoideli_frame_html .= $afoideli_frame_link( (string) $afoideli_frame_entry['href'], $afoideli_frame_w( (string) $afoideli_frame_entry['words'] ) );
				break;
		}
	}
	$afoideli_frame_html .= '</ul>';
}
$afoideli_frame_email = (string) ( $afoideli_frame_data['email'] ?? '' );
$afoideli_frame_html .= '</nav>' . ( $afoideli_frame_photos ? '' : $afoideli_frame_showrooms ) . '</div><div class="fx-bottom footer-bottom">'
	. '<img class="fx-logo" alt="" loading="lazy" decoding="async" src="%%THEME%%/' . ( 'en' === $afoideli_frame_lang ? 'assets/media/afoideli-logo-en-paper.0sr0i8hxuvuqh.svg" width="874" height="227"' : 'assets/img/floor-bath/logo-white.png" width="1600" height="396"' ) . '/>'
	. ( '' !== $afoideli_frame_email ? '<a href="mailto:' . esc_attr( $afoideli_frame_email ) . '">' . afoideli_frame_text( $afoideli_frame_email ) . '</a>' : '' )
	. '<span>' . afoideli_frame_text( '© ' . wp_date( 'Y' ) . ' ' . (string) ( $afoideli_frame_data['company'] ?? '' ) ) . '</span>'
	. '</div></div></footer>' . afoideli_frame_menu_html( $afoideli_frame_lang, $afoideli_frame_data );
$afoideli_frame_shortlist = $afoideli_frame_w( 'ds.shortlist' );
$afoideli_frame_close     = $afoideli_frame_w( 'ds.close' );
$afoideli_frame_html     .= '<div class="ad-drawer" aria-label="' . esc_attr( $afoideli_frame_shortlist ) . '" id="list-drawer" role="dialog" aria-modal="true" hidden="" data-afd="Shortlist" data-afd-i="0">'
	. '<button type="button" class="ad-drawer__scrim" aria-label="' . esc_attr( $afoideli_frame_close ) . '" tabindex="-1"></button>'
	. '<div class="ad-drawer__panel"><div class="ad-drawer__head"><span class="ad-h3">' . afoideli_frame_text( $afoideli_frame_shortlist ) . ' (<span data-count="0" data-afd="SavedCount" data-afd-i="0">0</span>)</span>'
	. '<button type="button" class="ad-iconbtn" aria-label="' . esc_attr( $afoideli_frame_close ) . '"><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M4.5 4.5l11 11M15.5 4.5l-11 11"></path></svg></button></div>'
	. '<div class="ad-drawer__body"><div><p class="ad-shortlist__empty">' . afoideli_frame_text( $afoideli_frame_w( 'site.enquiry.listEmpty' ) ) . '</p></div></div>'
	. '<div class="ad-drawer__foot"><a class="ad-btn ad-btn--primary ad-btn--block" href="' . afoideli_frame_href( 'en' === $afoideli_frame_lang ? '/en/contact' : '/contact' ) . '?type=project&amp;quote=1#enquiry">' . afoideli_frame_text( 'en' === $afoideli_frame_lang ? 'Request a quotation' : 'Ζητήστε προσφορά' ) . '</a>'
	. '</div></div></div>'
	. '<div role="status" aria-live="polite" data-afd="Toast" data-afd-i="0"><div class="ad-toast" hidden=""></div></div></div>';
echo $afoideli_frame_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
