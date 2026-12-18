<?php
/**
 * The frame's end (D-119): the footer with its four columns, its bottom row and the language links, the saved list's
 * drawer and the toast, as the Node site's components/shell/Footer, components/ui/Shortlist and Toast drew them and the
 * pack's fragments held them. What it lists comes from the frame's prepared data (the plugin's inc/frame.php: the
 * categories in navigation.json's order with the taxonomy's labels, the showroom records, the settings), its words from
 * the theme's messages. Printed to a string by afoideli_frame_record() and printed through afoideli_render(), so its
 * addresses are the pack's tokens.
 *
 * Variables:
 *   $afoideli_frame_lang "el" or "en".
 *   $afoideli_frame_data The language's prepared data (afoideli_frame_data()), or an empty array.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_frame_w = static function ( $key ) use ( $afoideli_frame_lang ) {
	return afoideli_word( $afoideli_frame_lang, $key, '' );
};
/** A link of a footer column: its label, with «↗» drawn as the go mark (components/shell/Mark, withGo), and its small print. */
$afoideli_frame_link = static function ( $href, $label, $meta = null, $external = false ) {
	$go   = (bool) preg_match( '/\s*↗$/u', $label );
	$text = afoideli_frame_text( (string) preg_replace( '/\s*↗$/u', '', $label ) ) . ( $go ? ' <i class="fb-go" aria-hidden="true"></i>' : '' );
	$text .= null === $meta ? '' : '<small>' . afoideli_frame_text( $meta ) . '</small>';
	return $external
		? '<a href="' . esc_url( $href ) . '" target="_blank" rel="noopener">' . $text . '</a>'
		: '<a href="' . afoideli_frame_href( $href ) . '">' . $text . '</a>';
};

$afoideli_frame_html = '<footer class="footer"><div class="shell"><div class="footer-top footer-sitemap"><h2>' . afoideli_frame_text( $afoideli_frame_w( 'site.shell.footerHeadline' ) ) . '</h2>'
	. '<nav class="footer-cols" aria-label="' . esc_attr( $afoideli_frame_w( 'site.shell.footerMap' ) ) . '">';
foreach ( (array) ( $afoideli_frame_data['footer'] ?? array() ) as $afoideli_frame_column ) {
	$afoideli_frame_html .= '<div class="footer-col"><p class="kicker">' . afoideli_frame_text( $afoideli_frame_w( (string) ( $afoideli_frame_column['words'] ?? '' ) ) ) . '</p>';
	foreach ( (array) ( $afoideli_frame_column['links'] ?? array() ) as $afoideli_frame_entry ) {
		switch ( $afoideli_frame_entry['kind'] ?? '' ) {
			case 'categories':
				foreach ( (array) ( $afoideli_frame_data['categories'] ?? array() ) as $afoideli_frame_category ) {
					$afoideli_frame_html .= $afoideli_frame_link( (string) $afoideli_frame_category['href'], (string) $afoideli_frame_category['label'] );
				}
				break;
			case 'showrooms':
				foreach ( (array) ( $afoideli_frame_data['showrooms'] ?? array() ) as $afoideli_frame_room ) {
					$afoideli_frame_html .= $afoideli_frame_link( (string) $afoideli_frame_room['href'], (string) $afoideli_frame_room['name'], implode( ', ', (array) $afoideli_frame_room['address'] ) );
				}
				break;
			case 'web':
				$afoideli_frame_web = (string) ( $afoideli_frame_data['web'] ?? '' );
				if ( '' !== $afoideli_frame_web ) {
					$afoideli_frame_html .= $afoideli_frame_link( 'https://' . $afoideli_frame_web, $afoideli_frame_web, null, true );
				}
				break;
			case 'page':
				$afoideli_frame_html .= $afoideli_frame_link( (string) $afoideli_frame_entry['href'], $afoideli_frame_w( (string) $afoideli_frame_entry['words'] ) );
				break;
		}
	}
	$afoideli_frame_html .= '</div>';
}
$afoideli_frame_html .= '</nav></div><div class="footer-bottom">'
	. '<span>' . afoideli_frame_text( '© ' . wp_date( 'Y' ) . ' ' . (string) ( $afoideli_frame_data['company'] ?? '' ) ) . '</span>'
	. '<span>' . afoideli_frame_text( $afoideli_frame_w( 'site.shell.location' ) ) . '</span>'
	. '<span class="fb-footer-lang" data-afd="FooterLanguages" data-afd-i="0">';
foreach ( array( 'el' => 'El', 'en' => 'En' ) as $afoideli_frame_code => $afoideli_frame_key ) {
	$afoideli_frame_html .= '<a lang="' . $afoideli_frame_code . '" hrefLang="' . $afoideli_frame_code . '" aria-label="' . esc_attr( $afoideli_frame_w( 'tpl.header.langName' . $afoideli_frame_key ) ) . '"'
		. ( $afoideli_frame_code === $afoideli_frame_lang ? ' aria-current="true"' : '' ) . ' href="%%ALT:' . $afoideli_frame_code . '%%">'
		. afoideli_frame_text( $afoideli_frame_w( 'tpl.header.langCode' . $afoideli_frame_key ) ) . '</a>';
}
$afoideli_frame_shortlist = $afoideli_frame_w( 'ds.shortlist' );
$afoideli_frame_close     = $afoideli_frame_w( 'ds.close' );
$afoideli_frame_html     .= '</span></div></div></footer>'
	. '<div class="ad-drawer" aria-label="' . esc_attr( $afoideli_frame_shortlist ) . '" id="list-drawer" role="dialog" aria-modal="true" hidden="" data-afd="Shortlist" data-afd-i="0">'
	. '<button type="button" class="ad-drawer__scrim" aria-label="' . esc_attr( $afoideli_frame_close ) . '" tabindex="-1"></button>'
	. '<div class="ad-drawer__panel"><div class="ad-drawer__head"><span class="ad-h3">' . afoideli_frame_text( $afoideli_frame_shortlist ) . ' (<span data-count="0" data-afd="SavedCount" data-afd-i="0">0</span>)</span>'
	. '<button type="button" class="ad-iconbtn" aria-label="' . esc_attr( $afoideli_frame_close ) . '"><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M4.5 4.5l11 11M15.5 4.5l-11 11"></path></svg></button></div>'
	. '<div class="ad-drawer__body"><div><p class="ad-shortlist__empty">' . afoideli_frame_text( $afoideli_frame_w( 'site.enquiry.listEmpty' ) ) . '</p></div></div>'
	. '<div class="ad-drawer__foot"><a class="ad-btn ad-btn--primary ad-btn--block" href="' . afoideli_frame_href( 'en' === $afoideli_frame_lang ? '/en/contact' : '/contact' ) . '?type=project&amp;quote=1#enquiry">' . afoideli_frame_text( 'en' === $afoideli_frame_lang ? 'Request a quotation' : 'Ζητήστε προσφορά' ) . '</a>'
	. '<p class="ad-caption" style="margin-top:8px">' . afoideli_frame_text( $afoideli_frame_w( 'tpl.shortlistDrawer.notAnOrder' ) ) . '</p></div></div></div>'
	. '<div role="status" aria-live="polite" data-afd="Toast" data-afd-i="0"><div class="ad-toast" hidden=""></div></div></div>';
echo $afoideli_frame_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
