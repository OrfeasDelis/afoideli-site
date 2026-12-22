<?php
/**
 * The pages the pack still draws, under the interface rules of D-218: Contact and the showrooms are printed again from
 * the frame's prepared data with the pack's own form; the collections index, the spaces, a category without products,
 * the credits and Not found keep the pack's markup without its eyebrows, counts, numbers and repeated lines.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/**
 * The showrooms' facts: name, address with its map, phones, hours; a field the record lacks is left out. One markup for
 * the footer's lines, the home's photographs, the Showrooms page and Contact.
 *
 * @param string $lang  "el" or "en".
 * @param array  $rooms Showrooms of the frame's prepared data.
 * @param array  $with  { photo: bool, visit: bool, level: "h2"|"h3" (absent: no name) }.
 * @return string HTML with the pack's address tokens.
 */
function afoideli_rooms_html( $lang, $rooms, $with ) {
	$prefix  = 'en' === $lang ? '/en' : '';
	$company = (string) ( afoideli_frame_prepared( $lang )['company'] ?? '' );
	$html    = '';
	foreach ( $rooms as $room ) {
		$name  = (string) $room['name'];
		$html .= '<article class="fx-store">';
		$photo = empty( $with['photo'] ) ? null : afoideli_rooms_photo( (string) $room['id'] );
		if ( null !== $photo ) {
			$html .= '<img alt="' . esc_attr( $company . ', ' . $name ) . '" loading="lazy" decoding="async" width="' . (int) $photo['width'] . '" height="' . (int) $photo['height'] . '" src="' . $photo['src'] . '"'
				. ( '' !== $photo['srcset'] ? ' srcset="' . $photo['srcset'] . '" sizes="auto, (max-width: 760px) 100vw, 50vw"' : '' ) . '/>';
		}
		$html .= '<div class="fx-facts">';
		if ( isset( $with['level'] ) ) {
			$html .= '<' . $with['level'] . '><a href="' . afoideli_frame_href( (string) $room['href'] ) . '">' . afoideli_frame_text( $name ) . '</a></' . $with['level'] . '>';
		}
		// A postal code stays on one line.
		$address = (string) preg_replace( '/(\d{3}) (\d{2})\b/', "$1\u{00A0}$2", implode( ', ', (array) $room['address'] ) );
		$maps    = (string) ( $room['maps'] ?? '' );
		if ( '' !== $address ) {
			$html .= '' !== $maps
				? '<a class="fx-map" href="' . esc_url( $maps ) . '" target="_blank" rel="noopener">' . afoideli_frame_text( $address ) . afoideli_frame_icon( 'pin' ) . '</a>'
				: '<p class="fx-map">' . afoideli_frame_text( $address ) . '</p>';
		}
		$calls = '';
		foreach ( (array) ( $room['phones'] ?? array() ) as $phone ) {
			$calls .= '<a href="' . esc_attr( (string) $phone['href'] ) . '">' . afoideli_frame_text( (string) $phone['label'] ) . '</a>';
		}
		$html .= '' !== $calls ? '<p class="fx-calls">' . $calls . '</p>' : '';
		if ( array() !== (array) ( $room['hours'] ?? array() ) ) {
			$html .= '<dl class="fx-hours" aria-label="' . esc_attr( afoideli_word( $lang, 'ds.hours', '' ) ) . '">';
			foreach ( (array) $room['hours'] as $row ) {
				$html .= '<dt>' . afoideli_frame_text( (string) $row['days'] ) . '</dt><dd>' . afoideli_frame_text( (string) $row['time'] ) . '</dd>';
			}
			$html .= '</dl>';
		}
		if ( ! empty( $with['visit'] ) ) {
			$html .= '<a class="fx-text-link" data-showroom="' . esc_attr( (string) $room['id'] ) . '" href="' . afoideli_frame_href( $prefix . '/contact' ) . '?type=showroom&amp;showroom=' . rawurlencode( (string) $room['id'] ) . '#enquiry" aria-label="' . esc_attr( afoideli_word( $lang, 'ds.visit', '' ) . ', ' . $name ) . '">' . afoideli_frame_text( afoideli_word( $lang, 'ds.visit', '' ) ) . '</a>';
		}
		$html .= '</div></article>';
	}
	return $html;
}

/**
 * A showroom's photograph, of the theme.
 *
 * @param string $id The showroom's id.
 * @return array|null afoideli_home_theme_picture().
 */
function afoideli_rooms_photo( $id ) {
	foreach ( array( 'jpg', 'jpeg', 'webp', 'png' ) as $type ) {
		$path = '/showrooms/' . $id . '.' . $type;
		if ( isset( afoideli_home_pictures()[ $path ] ) ) {
			return afoideli_home_theme_picture( $path );
		}
	}
	return null;
}

/**
 * The pack's enquiry form of a page as the theme prints its own (views/enquiry-band.php): one label for each input.
 *
 * @param string $main The page's main element.
 * @return string
 */
function afoideli_page_form( $main ) {
	$main = preg_replace( '~<span class="ad-choice__desc">[^<]*</span>~u', '', $main ) ?? $main;
	$main = preg_replace( '~<p class="ad-field__hint" id="[^"]*-email-hint">[^<]*</p>~u', '', $main ) ?? $main;
	$main = preg_replace( '~ aria-describedby="[^"]*-email-hint"~', '', $main ) ?? $main;
	return str_replace( '<fieldset class="ad-fieldset"><legend>', '<fieldset class="ad-fieldset"><legend class="ad-sr">', $main );
}

/**
 * A page of the pack without what D-218 takes off every page.
 *
 * @param array  $record The pack's record.
 * @param string $lang   "el" or "en".
 * @param string $key    Its key.
 * @return array
 */
function afoideli_page_tidy( $record, $lang, $key ) {
	$main = $record['main'];
	$cut  = static function ( $pattern, $to = '' ) use ( &$main ) {
		$main = preg_replace( $pattern, $to, $main ) ?? $main;
	};
	$main = afoideli_page_form( $main );

	$rooms = (array) ( afoideli_frame_prepared( $lang )['showrooms'] ?? array() );
	$head  = static fn( $name ) => '<h1>' . afoideli_frame_text( $name ) . '</h1>';
	$open  = '<main id="main" class="site-main" data-afd="EnquirySiteProvider" data-afd-i="0">';
	if ( '/contact' === $key && preg_match( '~<form class="ad-form".*?</form>~s', $main, $form ) ) {
		$email = (string) ( afoideli_frame_prepared( $lang )['email'] ?? '' );
		$form  = str_replace( '<form class="ad-form"', '<form class="ad-form" id="enquiry"', $form[0] );
		$form  = preg_replace( '~(<h2 class="ad-h2"[^>]*>)[^<]*~u', '$1' . esc_html( afoideli_word( $lang, 'site.common.yourEnquiry', '' ) ), $form, 1 ) ?? $form;
		$main  = $open . '<div class="room-page room-page--contact"><div class="room-side">' . $head( afoideli_word( $lang, 'ds.contact', '' ) )
			. ( '' !== $email ? '<a class="room-mail" href="mailto:' . esc_attr( $email ) . '">' . afoideli_frame_text( $email ) . '</a>' : '' )
			. '</div>' . $form . '<section class="room-list" id="showrooms" aria-label="' . esc_attr( afoideli_word( $lang, 'ds.showrooms', '' ) ) . '">'
			. afoideli_rooms_html( $lang, $rooms, array( 'photo' => true, 'visit' => true, 'level' => 'h2' ) ) . '</section></div></main>';
	} elseif ( '/showrooms' === $key && array() !== $rooms ) {
		$main = $open . '<div class="room-page">' . $head( afoideli_word( $lang, 'ds.showrooms', '' ) ) . '<div class="fx-stores">'
			. afoideli_rooms_html( $lang, $rooms, array( 'photo' => true, 'visit' => true, 'level' => 'h2' ) ) . '</div></div></main>';
	} elseif ( str_starts_with( $key, '/showrooms/' ) ) {
		$room  = array_values( array_filter( $rooms, static fn( $one ) => '/showrooms/' . $one['id'] === $key ) )[0] ?? null;
		$photo = null === $room ? null : afoideli_rooms_photo( (string) $room['id'] );
		if ( null !== $photo && preg_match( '~<section class="ad-section site-section--request".*?</section>~s', $main, $band ) ) {
			$band = preg_replace( '~<p class="ad-eyebrow">[^<]*</p>~u', '', $band[0], 1 ) ?? $band[0];
			$band = preg_replace( '~(<h2 class="ad-h2">)[^<]*~u', '$1' . esc_html( afoideli_word( $lang, 'ds.visit', '' ) ), $band, 1 ) ?? $band;
			$band = preg_replace( '~<h2 class="ad-h2" id=~', '<h2 class="ad-sr" id=', $band, 1 ) ?? $band;
			$main = $open . '<section class="room-open"><div class="room-side"><nav class="trail"><ol><li><a href="' . afoideli_frame_href( ( 'en' === $lang ? '/en' : '' ) . '/showrooms' ) . '">' . afoideli_frame_text( afoideli_word( $lang, 'ds.showrooms', '' ) ) . '</a></li></ol></nav>'
				. $head( (string) $room['name'] ) . afoideli_rooms_html( $lang, array( $room ), array() ) . '</div>'
				. '<img alt="' . esc_attr( str_replace( '{name}', (string) $room['name'], afoideli_word( $lang, 'site.common.showroomAlt', '' ) ) ) . '" fetchpriority="high" decoding="async" width="' . (int) $photo['width'] . '" height="' . (int) $photo['height'] . '" src="' . $photo['src'] . '"' . ( '' !== $photo['srcset'] ? ' srcset="' . $photo['srcset'] . '" sizes="(max-width: 1050px) 100vw, 60vw"' : '' ) . '/></section>' . $band . '</main>';
		}
	}

	$cut( '~<nav class="crumb"[^>]*>.*?</nav>~s' );
	$cut( '~<p class="(?:kicker|ad-eyebrow)">[^<]*</p>~u' );
	$cut( '~<div class="fb-page-hero__deck">.*?</div>~s' );
	// Cards: the name, then the brand; the counts and the descriptions go.
	$cut( '~<p class="ad-card__desc">.*?</p>~s' );
	$cut( '~<ul class="ad-facts">.*?</ul>~s' );
	$cut( '~(<p class="ad-card__brand">[^<]*</p>)(<h3 class="ad-card__name">.*?</h3>)~su', '$2$1' );
	$cut( '~<span class="ad-check__n">\d*</span>~' );
	$main = str_replace( '<p class="ad-resultcount"', '<p class="ad-resultcount ad-sr"', $main );
	if ( str_starts_with( $key, '/spaces/' ) ) {
		// The categories as the home shows them.
		$cut( '~<div class="fb-home-grid">~', '<div class="hv-gallery">' );
		$cut( '~<a class="fb-home-tile[^"]*"[^>]*(href="[^"]*")>(<img [^>]*>).*?<b>([^<]*)</b>.*?</a>~su', '<a class="hv-family" $1><span class="hv-family__photo">$2</span><h3><span>$3</span></h3></a>' );
		$cut( '~class="fb-home-tile__image" style="[^"]*"~', 'class="hv-family__img"' );
	} elseif ( '/__not-found' === $key ) {
		$cut( '~<div class="ad-wrap"><aside class="ad-assist">.*?</aside></div>~s' );
		$all = afoideli_word( $lang, 'ds.allProducts', '' );
		$cut( '~(<a class="ad-btn ad-btn--secondary"[^>]*>)[^<]*(</a>)~u', '$1' . esc_html( $all ) . '$2' );
		$cut( '~(<a class="ad-btn ad-btn--primary"[^>]*>)[^<]*(</a>)~u', '$1' . esc_html( 'en' === $lang ? 'Home page' : 'Αρχική σελίδα' ) . '$2' );
	} elseif ( '/credits' === $key ) {
		// Each photograph: its maker and product as the link to the source.
		$cut( '~<p class="ad-caption"><a href="[^"]*/categories/[^"]*">[^<]*</a></p><p class="ad-caption">([^<]*)</p><p class="ad-caption">(<a [^>]*>)[^<]*</a></p>~u', '<p class="ad-caption">$2$1</a></p>' );
		$main = preg_replace_callback( '~(<p class="ad-caption"><a [^>]*>)([^<]*)~u', static fn( $hit ) => $hit[1] . str_replace( ' · ', ', ', $hit[2] ), $main ) ?? $main;
	} elseif ( '/categories/enclosures' === $key ) {
		$cut( '~<p class="ad-caption">([^<]*?) · (<a [^>]*>)[^<]*</a></p>~u', '<p class="ad-caption">$2$1</a></p>' );
		$cut( '~(<div class="ad-btnrow"><a class="ad-btn) ad-btn--secondary("[^>]*>)[^<]*(</a>)~u', '$1 ad-btn--primary$2' . esc_html( 'en' === $lang ? 'Request information' : 'Ζητήστε πληροφορίες' ) . '$3' );
	}
	$record['main'] = $main;
	return $record;
}
