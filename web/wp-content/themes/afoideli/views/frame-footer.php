<?php
/**
 * The frame's end (D-119, v2 by D-131): the footer led by both showrooms, then its bar with the wordmark, the menu's side
 * links, the footer's columns as plain links and the language links; the menu's dialog; the saved list's drawer and the
 * toast, as the Node site's components/shell/Footer, components/ui/Shortlist and Toast drew them and the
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

// The showrooms lead the footer (D-131): each record's name, address with its map, phones, email, hours and a visit's
// enquiry; the theme's photograph of it, lazily. A field the record lacks is left out.
$afoideli_frame_prefix = 'en' === $afoideli_frame_lang ? '/en' : '';
$afoideli_frame_html   = '<footer class="footer">';
$afoideli_frame_rooms  = (array) ( $afoideli_frame_data['showrooms'] ?? array() );
if ( array() !== $afoideli_frame_rooms ) {
	$afoideli_frame_html .= '<section class="fx-rooms" aria-labelledby="fx-rooms-title"><div class="fx-rooms-top"><h2 id="fx-rooms-title">' . afoideli_frame_text( $afoideli_frame_w( 'ds.showrooms' ) ) . '</h2>'
		. '<a class="fx-text-link" href="' . afoideli_frame_href( $afoideli_frame_prefix . '/contact' ) . '">' . afoideli_frame_text( $afoideli_frame_w( 'ds.contact' ) ) . '</a></div><div class="fx-stores">';
	foreach ( $afoideli_frame_rooms as $afoideli_frame_room ) {
		$afoideli_frame_photo = null;
		foreach ( array( 'jpg', 'jpeg', 'webp', 'png' ) as $afoideli_frame_ext ) {
			if ( isset( afoideli_home_pictures()[ '/showrooms/' . $afoideli_frame_room['id'] . '.' . $afoideli_frame_ext ] ) ) {
				$afoideli_frame_photo = afoideli_home_theme_picture( '/showrooms/' . $afoideli_frame_room['id'] . '.' . $afoideli_frame_ext );
				break;
			}
		}
		$afoideli_frame_name  = (string) $afoideli_frame_room['name'];
		$afoideli_frame_html .= '<article class="fx-store">';
		if ( null !== $afoideli_frame_photo ) {
			$afoideli_frame_html .= '<img alt="' . esc_attr( (string) ( $afoideli_frame_data['company'] ?? '' ) . ', ' . $afoideli_frame_name ) . '" loading="lazy" decoding="async" width="' . (int) $afoideli_frame_photo['width'] . '" height="' . (int) $afoideli_frame_photo['height'] . '" src="' . $afoideli_frame_photo['src'] . '"'
				. ( '' !== $afoideli_frame_photo['srcset'] ? ' srcset="' . $afoideli_frame_photo['srcset'] . '" sizes="auto, (max-width: 760px) 100vw, 50vw"' : '' ) . '/>';
		}
		$afoideli_frame_html   .= '<h3><a href="' . afoideli_frame_href( (string) $afoideli_frame_room['href'] ) . '">' . afoideli_frame_text( $afoideli_frame_name ) . '</a></h3>';
		$afoideli_frame_address = implode( ', ', (array) $afoideli_frame_room['address'] );
		if ( '' !== $afoideli_frame_address ) {
			$afoideli_frame_maps  = (string) ( $afoideli_frame_room['maps'] ?? '' );
			$afoideli_frame_html .= '' !== $afoideli_frame_maps
				? '<a class="fx-map" href="' . esc_url( $afoideli_frame_maps ) . '" target="_blank" rel="noopener">' . afoideli_frame_text( $afoideli_frame_address ) . afoideli_frame_icon( 'pin' ) . '</a>'
				: '<p class="fx-map">' . afoideli_frame_text( $afoideli_frame_address ) . '</p>';
		}
		$afoideli_frame_calls = array();
		foreach ( (array) ( $afoideli_frame_room['phones'] ?? array() ) as $afoideli_frame_phone ) {
			$afoideli_frame_calls[] = '<a href="' . esc_attr( (string) $afoideli_frame_phone['href'] ) . '">' . afoideli_frame_text( (string) $afoideli_frame_phone['label'] ) . '</a>';
		}
		$afoideli_frame_email = (string) ( $afoideli_frame_room['email'] ?? '' );
		if ( '' !== $afoideli_frame_email ) {
			$afoideli_frame_calls[] = '<a href="mailto:' . esc_attr( $afoideli_frame_email ) . '">' . afoideli_frame_text( $afoideli_frame_email ) . '</a>';
		}
		if ( array() !== $afoideli_frame_calls ) {
			$afoideli_frame_html .= '<p class="fx-calls">' . implode( '<span aria-hidden="true">·</span>', $afoideli_frame_calls ) . '</p>';
		}
		$afoideli_frame_hours = (array) ( $afoideli_frame_room['hours'] ?? array() );
		if ( array() !== $afoideli_frame_hours ) {
			$afoideli_frame_html .= '<details class="fx-hours"><summary>' . afoideli_frame_text( $afoideli_frame_w( 'ds.hours' ) ) . afoideli_frame_icon( 'down' ) . '</summary><dl>';
			foreach ( $afoideli_frame_hours as $afoideli_frame_row ) {
				$afoideli_frame_html .= '<div><dt>' . afoideli_frame_text( (string) $afoideli_frame_row['days'] ) . '</dt><dd>' . afoideli_frame_text( (string) $afoideli_frame_row['time'] ) . '</dd></div>';
			}
			$afoideli_frame_html .= '</dl></details>';
		}
		$afoideli_frame_html .= '<a class="fx-text-link" href="' . afoideli_frame_href( $afoideli_frame_prefix . '/contact' ) . '?type=showroom&amp;showroom=' . rawurlencode( (string) $afoideli_frame_room['id'] ) . '#enquiry">' . afoideli_frame_text( $afoideli_frame_w( 'ds.visit' ) ) . '</a></article>';
	}
	$afoideli_frame_html .= '</div></section>';
}

// The bar: the wordmark, the side links of the menu, the footer's columns of navigation.json as plain links (every
// category, the library pages, the showrooms: every destination reachable without script), the company line and the
// language links.
$afoideli_frame_html .= '<div class="fx-bar"><a class="fx-logo" href="' . afoideli_frame_href( 'en' === $afoideli_frame_lang ? '/en' : '/' ) . '" aria-label="' . esc_attr( $afoideli_frame_w( 'site.shell.logoLabel' ) ) . '">'
	. '<img alt="" loading="lazy" decoding="async" src="%%THEME%%/' . ( 'en' === $afoideli_frame_lang ? 'assets/media/afoideli-logo-en-paper.0sr0i8hxuvuqh.svg" width="874" height="227"' : 'assets/img/floor-bath/logo-white.png" width="1600" height="396"' ) . '/></a>'
	. '<nav class="fx-nav" aria-label="' . esc_attr( $afoideli_frame_w( 'site.shell.library' ) ) . '">';
foreach ( (array) ( $afoideli_frame_data['menu']['side'] ?? array() ) as $afoideli_frame_side ) {
	if ( 'page' === ( $afoideli_frame_side['kind'] ?? '' ) ) {
		$afoideli_frame_html .= '<a href="' . afoideli_frame_href( (string) $afoideli_frame_side['href'] ) . '">' . afoideli_frame_text( afoideli_frame_word( $afoideli_frame_lang, $afoideli_frame_side ) ) . '</a>';
	}
}
$afoideli_frame_html .= '</nav><nav class="fx-map-links footer-cols" aria-label="' . esc_attr( $afoideli_frame_w( 'site.shell.footerMap' ) ) . '">';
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
				foreach ( $afoideli_frame_rooms as $afoideli_frame_room ) {
					$afoideli_frame_html .= $afoideli_frame_link( (string) $afoideli_frame_room['href'], (string) $afoideli_frame_room['name'] );
				}
				break;
			case 'spaces':
				// The spaces' pages (D-136): the menu's data names them; the home no longer does.
				foreach ( (array) ( $afoideli_frame_data['menu']['spaces']['links'] ?? array() ) as $afoideli_frame_space ) {
					$afoideli_frame_html .= $afoideli_frame_link( (string) $afoideli_frame_space['href'], $afoideli_frame_w( (string) $afoideli_frame_space['words'] ) );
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
$afoideli_frame_html .= '</nav><div class="fx-bottom footer-bottom">'
	. '<span>' . afoideli_frame_text( '© ' . wp_date( 'Y' ) . ' ' . (string) ( $afoideli_frame_data['company'] ?? '' ) ) . '</span>'
	. '<span class="fb-footer-lang" data-afd="FooterLanguages" data-afd-i="0">';
foreach ( array( 'el' => 'El', 'en' => 'En' ) as $afoideli_frame_code => $afoideli_frame_key ) {
	$afoideli_frame_html .= '<a lang="' . $afoideli_frame_code . '" hrefLang="' . $afoideli_frame_code . '" aria-label="' . esc_attr( afoideli_frame_lang_name( $afoideli_frame_lang, $afoideli_frame_code ) ) . '"'
		. ( $afoideli_frame_code === $afoideli_frame_lang ? ' aria-current="true"' : '' ) . ' href="%%ALT:' . $afoideli_frame_code . '%%">'
		. afoideli_frame_text( $afoideli_frame_w( 'tpl.header.langCode' . $afoideli_frame_key ) ) . '</a>';
}
$afoideli_frame_html .= '</span></div></div></footer>' . afoideli_frame_menu_html( $afoideli_frame_lang, $afoideli_frame_data );
$afoideli_frame_shortlist = $afoideli_frame_w( 'ds.shortlist' );
$afoideli_frame_close     = $afoideli_frame_w( 'ds.close' );
$afoideli_frame_html     .= '<div class="ad-drawer" aria-label="' . esc_attr( $afoideli_frame_shortlist ) . '" id="list-drawer" role="dialog" aria-modal="true" hidden="" data-afd="Shortlist" data-afd-i="0">'
	. '<button type="button" class="ad-drawer__scrim" aria-label="' . esc_attr( $afoideli_frame_close ) . '" tabindex="-1"></button>'
	. '<div class="ad-drawer__panel"><div class="ad-drawer__head"><span class="ad-h3">' . afoideli_frame_text( $afoideli_frame_shortlist ) . ' (<span data-count="0" data-afd="SavedCount" data-afd-i="0">0</span>)</span>'
	. '<button type="button" class="ad-iconbtn" aria-label="' . esc_attr( $afoideli_frame_close ) . '"><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M4.5 4.5l11 11M15.5 4.5l-11 11"></path></svg></button></div>'
	. '<div class="ad-drawer__body"><div><p class="ad-shortlist__empty">' . afoideli_frame_text( $afoideli_frame_w( 'site.enquiry.listEmpty' ) ) . '</p></div></div>'
	. '<div class="ad-drawer__foot"><a class="ad-btn ad-btn--primary ad-btn--block" href="' . afoideli_frame_href( 'en' === $afoideli_frame_lang ? '/en/contact' : '/contact' ) . '?type=project&amp;quote=1#enquiry">' . afoideli_frame_text( 'en' === $afoideli_frame_lang ? 'Request a quotation' : 'Ζητήστε προσφορά' ) . '</a>'
	. '<p class="ad-caption" style="margin-top:8px">' . afoideli_frame_text( $afoideli_frame_w( 'tpl.shortlistDrawer.notAnOrder' ) ) . '</p></div></div></div>'
	. '<div role="status" aria-live="polite" data-afd="Toast" data-afd-i="0"><div class="ad-toast" hidden=""></div></div></div>';
echo $afoideli_frame_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
