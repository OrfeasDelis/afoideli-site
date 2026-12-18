<?php
/**
 * The home page's main element (D-120), as the Node site's components/templates/home/ drew it and the pack's `/` record
 * held it: the opener with the product worlds, the categories and the spaces as tiles, the dark company band with its
 * counts and the line of brands, «Τι κάνουμε», and the two showrooms. Printed to a string by afoideli_home_page() and
 * printed through afoideli_render(), so its addresses are the pack's tokens. Every word is the theme's messages
 * (site.home, site.nav, site.showrooms, site.common, ds) or the prepared data's; nothing is written here.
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
$afoideli_home_go   = '<i class="fb-go" aria-hidden="true"></i>';
// A label that ends in " ↗" is drawn with the go mark (Mark.tsx, withGo).
$afoideli_home_with_go = static function ( $label ) use ( $afoideli_home_t, $afoideli_home_go ) {
	$label = (string) $label;
	return str_ends_with( $label, ' ↗' ) ? $afoideli_home_t( substr( $label, 0, -strlen( ' ↗' ) ) ) . ' ' . $afoideli_home_go : $afoideli_home_t( $label );
};
$afoideli_home_pad = static fn( $n ) => str_pad( (string) (int) $n, 2, '0', STR_PAD_LEFT );
// The column span (of six) of the i-th tile of n (tile-span.ts): rows of 3 + 2 + 2 per five, the last rows reshaped.
$afoideli_home_span = static function ( $i, $n ) {
	$r         = $i % 5;
	$remaining = $n - ( $i - $r );
	if ( 3 === $remaining ) {
		return 2;
	}
	if ( 4 === $remaining ) {
		return 3;
	}
	if ( 1 === $remaining ) {
		return 6;
	}
	return $r < 2 ? 3 : 2;
};
// A tile of the six-column grid (CategoriesSection.tsx, Tile): a store picture keeps the size the pack printed.
$afoideli_home_tile = static function ( $entry, $index, $count, $sized ) use ( $afoideli_home_t, $afoideli_home_a, $afoideli_home_go, $afoideli_home_pad, $afoideli_home_span ) {
	$image = $entry['image'];
	$html  = '<a class="fb-home-tile fb-home-tile--' . $afoideli_home_span( $index, $count ) . '" style="--tile-i:' . (int) $index . '" href="' . afoideli_home_href( $entry['href'] ) . '">';
	if ( is_array( $image ) ) {
		$store = str_starts_with( (string) $image['src'], '/media/' );
		$html .= '<img alt="' . $afoideli_home_a( $image['alt'] ) . '" loading="lazy" decoding="async" data-nimg="fill" class="fb-home-tile__image" style="' . AFOIDELI_HOME_FILL
			. ( isset( $image['position'] ) ? 'object-position:' . $afoideli_home_a( $image['position'] ) . ';' : '' ) . 'color:transparent" src="' . afoideli_home_src( $image['src'] ) . '"'
			. ( $sized && $store && $image['width'] > 0 && $image['height'] > 0 ? ' width="' . (int) $image['width'] . '" height="' . (int) $image['height'] . '"' : '' ) . '>';
	}
	$html .= '<span class="fb-home-tile__veil" aria-hidden="true"></span><span class="fb-home-tile__number" aria-hidden="true">' . $afoideli_home_pad( $index + 1 ) . '</span>'
		. '<span class="fb-home-tile__plus" aria-hidden="true">' . $afoideli_home_go . '</span>'
		. '<span class="fb-home-tile__text"><b>' . $afoideli_home_t( $entry['label'] ) . '</b>' . ( '' === (string) $entry['line'] ? '' : '<i>' . $afoideli_home_t( $entry['line'] ) . '</i>' ) . '</span></a>';
	return $html;
};
$afoideli_home_grid = static function ( $entries, $sized ) use ( $afoideli_home_tile ) {
	$html = '<div class="fb-home-grid">';
	foreach ( array_values( $entries ) as $index => $entry ) {
		$html .= $afoideli_home_tile( $entry, $index, count( $entries ), $sized );
	}
	return $html . '</div>';
};
// A brand of the line (BrandLine.tsx): its logo where the band can draw one, else its name; a link where it has a page.
$afoideli_home_brand = static function ( $brand, $copy ) use ( $afoideli_home_t, $afoideli_home_a ) {
	$face = isset( $brand['logo'] )
		? '<img class="fb-home-brand__logo" src="%%THEME%%/assets/img' . $afoideli_home_a( $brand['logo'] ) . '" alt="' . ( $copy ? '' : $afoideli_home_a( $brand['name'] ) ) . '">'
		: '<span class="fb-home-brand__name">' . $afoideli_home_t( $brand['name'] ) . '</span>';
	$cell = isset( $brand['href'] )
		? '<a class="fb-home-brand__cell"' . ( $copy ? ' tabindex="-1"' : '' ) . ' href="' . afoideli_home_href( $brand['href'] ) . '">' . $face . '</a>'
		: '<span class="fb-home-brand__cell">' . $face . '</span>';
	return '<li class="fb-home-brand">' . $cell . '</li>';
};

$afoideli_home_html = '<main id="main" class="site-main" data-afd="EnquirySiteProvider" data-afd-i="0">';

// The opener (Hero.tsx): the photographs stacked, the worlds as links, the two small links.
$afoideli_home_html .= '<section class="fb-home-hero" data-afd="Hero" data-afd-i="0">';
$afoideli_home_first = true;
foreach ( $afoideli_home['worlds'] as $afoideli_home_world ) {
	if ( null === $afoideli_home_world['src'] ) {
		continue;
	}
	$afoideli_home_theme = $afoideli_home_world['theme'];
	$afoideli_home_html .= '<img data-active="' . ( $afoideli_home_first ? 'true' : 'false' ) . '" alt="' . ( $afoideli_home_first ? $afoideli_home_a( $afoideli_home_world['alt'] ) : '' ) . '"'
		. ( $afoideli_home_first ? ( is_array( $afoideli_home_theme ) ? ' fetchpriority="high"' : '' ) : ' aria-hidden="true" loading="lazy"' )
		. ' decoding="async" data-nimg="fill" class="fb-home-hero__image" style="' . AFOIDELI_HOME_FILL . 'color:transparent"';
	if ( is_array( $afoideli_home_theme ) ) {
		$afoideli_home_html .= ( '' !== $afoideli_home_theme['srcset'] ? ' sizes="100vw" srcset="' . $afoideli_home_theme['srcset'] . '"' : '' )
			. ' src="' . $afoideli_home_theme['src'] . '"'
			. ( $afoideli_home_theme['width'] > 0 ? ' width="' . (int) $afoideli_home_theme['width'] . '" height="' . (int) $afoideli_home_theme['height'] . '"' : '' ) . '>';
	} else {
		$afoideli_home_html .= ' src="' . afoideli_home_src( $afoideli_home_world['src'] ) . '">';
	}
	$afoideli_home_first = false;
}
$afoideli_home_html .= '<span class="fb-home-hero__veil" aria-hidden="true"></span><div class="shell fb-home-hero__content">'
	. '<h1 class="sr-only">' . $afoideli_home_t( $afoideli_home['title'] ) . '</h1>'
	. '<nav aria-label="' . $afoideli_home_a( $afoideli_home_w( 'site.nav.worlds' ) ) . '" class="fb-home-worlds">';
foreach ( $afoideli_home['worlds'] as $afoideli_home_i => $afoideli_home_world ) {
	$afoideli_home_html .= '<a class="fb-home-world" data-active="' . ( 0 === $afoideli_home_i ? 'true' : 'false' ) . '" style="--world-i:' . (int) $afoideli_home_i . '" href="' . afoideli_home_href( $afoideli_home_world['href'] ) . '">' . $afoideli_home_t( $afoideli_home_world['label'] ) . '</a>';
}
$afoideli_home_links = $afoideli_home['links'];
$afoideli_home_html .= '</nav><div class="fb-home-hero__links">'
	. '<a class="fb-home-hero__link fb-home-hero__link--first" href="' . afoideli_home_href( $afoideli_home_links[0]['href'] ) . '">' . $afoideli_home_with_go( $afoideli_home_links[0]['label'] ) . '</a>'
	. '<a href="' . afoideli_home_attr( $afoideli_home_links[1]['href'] ) . '" class="fb-home-hero__link fb-home-hero__link--second">' . $afoideli_home_with_go( $afoideli_home_links[1]['label'] ) . '</a>'
	. '</div></div></section>';

// The categories, and the spaces behind «Ανά χώρο» (CategoriesSection.tsx, HomeBrowse.tsx).
$afoideli_home_id    = AFOIDELI_HOME_BROWSE_ID;
$afoideli_home_html .= '<section class="home-categories rule fb-home-categories" id="categories" aria-labelledby="home-categories-title"><div class="shell"><div class="fb-home-categories__head">'
	. '<div><p class="kicker">' . $afoideli_home_t( $afoideli_home_w( 'site.home.categoriesKicker' ) ) . '</p><h2 id="home-categories-title">' . $afoideli_home_t( $afoideli_home_w( 'site.home.categoriesTitle' ) ) . '</h2></div>'
	. '<div><p>' . $afoideli_home_t( $afoideli_home_w( 'site.home.categoriesText' ) ) . '</p><a href="' . afoideli_home_href( $afoideli_home['collections'] ) . '">' . $afoideli_home_t( $afoideli_home_w( 'site.home.categoriesAll' ) ) . ' ' . $afoideli_home_go . '</a></div></div>';
if ( array() === $afoideli_home['spaces'] ) {
	$afoideli_home_html .= $afoideli_home_grid( $afoideli_home['categories'], true );
} else {
	$afoideli_home_html .= '<div class="fb-home-browse ad-segmented" aria-label="' . $afoideli_home_a( $afoideli_home_w( 'site.home.browseLabel' ) ) . '" role="radiogroup" data-afd="HomeBrowse" data-afd-i="0">'
		. '<button type="button" aria-controls="' . $afoideli_home_id . '-type" role="radio" aria-checked="true" tabindex="0">' . $afoideli_home_t( $afoideli_home_w( 'site.home.byType' ) ) . '</button>'
		. '<button type="button" aria-controls="' . $afoideli_home_id . '-space" role="radio" aria-checked="false" tabindex="-1">' . $afoideli_home_t( $afoideli_home_w( 'site.home.bySpace' ) ) . '</button></div>'
		. '<div id="' . $afoideli_home_id . '-type">' . $afoideli_home_grid( $afoideli_home['categories'], true ) . '</div>'
		. '<div id="' . $afoideli_home_id . '-space" hidden="">' . $afoideli_home_grid( $afoideli_home['spaces'], false ) . '</div>';
}
$afoideli_home_html .= '</div></section>';

// The company band with its counts and the line of brands (CompanyBand.tsx, BrandLine.tsx).
$afoideli_home_html .= '<section class="company-band fb-home-band" aria-labelledby="home-company-title"><div class="shell company-band-grid">'
	. '<p class="kicker">' . $afoideli_home_t( $afoideli_home_w( 'site.home.companyKicker' ) ) . '</p>'
	. '<div><h2 id="home-company-title">' . $afoideli_home_t( $afoideli_home_w( 'site.home.companyTitle' ) ) . '</h2><p>' . $afoideli_home_t( $afoideli_home_w( 'site.home.companyText' ) ) . '</p>'
	. '<a class="button button-light" href="' . afoideli_home_href( $afoideli_home['brandsPage'] ) . '">' . $afoideli_home_t( $afoideli_home_w( 'site.home.partners' ) ) . '</a></div><dl>';
foreach ( $afoideli_home['counts'] as $afoideli_home_count ) {
	$afoideli_home_html .= '<div><dt>' . $afoideli_home_pad( $afoideli_home_count[0] ) . '</dt><dd>' . $afoideli_home_t( $afoideli_home_count[1] ) . '</dd></div>';
}
$afoideli_home_html .= '</dl></div>';
if ( array() !== $afoideli_home['brands'] ) {
	$afoideli_home_html .= '<div class="fb-home-brands" data-afd="BrandLine" data-afd-i="0"><div class="shell fb-home-brands__head">'
		. '<p class="kicker" id="home-brands-title">' . $afoideli_home_t( $afoideli_home_w( 'site.common.brands' ) ) . '</p>'
		. '<button type="button" class="hbtn fb-home-brands__toggle" aria-controls="home-brands-line">' . $afoideli_home_t( $afoideli_home_w( 'site.common.pause' ) ) . '</button></div>'
		. '<div class="fb-home-brands__viewport"><div class="fb-home-brands__track" style="--fb-brands-count:' . count( $afoideli_home['brands'] ) . '">'
		. '<ul class="fb-home-brands__line" id="home-brands-line" aria-labelledby="home-brands-title">';
	foreach ( $afoideli_home['brands'] as $afoideli_home_b ) {
		$afoideli_home_html .= $afoideli_home_brand( $afoideli_home_b, false );
	}
	$afoideli_home_html .= '</ul><ul class="fb-home-brands__line" aria-hidden="true">';
	foreach ( $afoideli_home['brands'] as $afoideli_home_b ) {
		$afoideli_home_html .= $afoideli_home_brand( $afoideli_home_b, true );
	}
	$afoideli_home_html .= '</ul></div></div></div>';
}
$afoideli_home_html .= '</section>';

// «Τι κάνουμε» (ServicesSection.tsx).
$afoideli_home_html .= '<section class="home-services rule fb-home-services" aria-labelledby="home-services-title"><div class="shell fb-home-services__grid">'
	. '<div><p class="kicker">' . $afoideli_home_t( $afoideli_home_w( 'site.home.servicesKicker' ) ) . '</p><h2 id="home-services-title">' . $afoideli_home_t( $afoideli_home_w( 'site.home.servicesTitle' ) ) . '</h2></div><div class="fb-home-services__items">';
foreach ( AFOIDELI_HOME_SERVICES as $afoideli_home_i => $afoideli_home_service ) {
	$afoideli_home_html .= '<article><span>' . $afoideli_home_pad( $afoideli_home_i + 1 ) . '</span><div><h3>' . $afoideli_home_t( $afoideli_home_w( 'site.home.services.' . $afoideli_home_service . '.title' ) ) . '</h3>'
		. '<p>' . $afoideli_home_t( $afoideli_home_w( 'site.home.services.' . $afoideli_home_service . '.line' ) ) . '</p></div></article>';
}
$afoideli_home_html .= '</div></div></section>';

// The showrooms (ShowroomsSection.tsx): each with its photograph, or the pending frame until one is supplied.
$afoideli_home_html .= '<section class="home-showrooms rule fb-home-showrooms" aria-labelledby="home-showrooms-title"><div class="shell"><div class="compact-heading">'
	. '<div><p class="kicker">' . $afoideli_home_t( $afoideli_home_w( 'site.showrooms.destinations' ) ) . '</p><h2 id="home-showrooms-title">' . $afoideli_home_t( $afoideli_home_w( 'site.home.showroomsTitle' ) ) . '</h2></div>'
	. '<p>' . $afoideli_home_t( $afoideli_home_w( 'site.home.showroomsText' ) ) . '</p></div><div class="home-showroom-grid">';
foreach ( $afoideli_home['showrooms'] as $afoideli_home_i => $afoideli_home_room ) {
	$afoideli_home_photo = $afoideli_home_room['photo'];
	$afoideli_home_html .= '<a href="' . afoideli_home_href( $afoideli_home_room['href'] ) . '"><div class="image">'
		. ( null === $afoideli_home_photo
			? '<div class="fb-home-pending" role="img" aria-label="' . $afoideli_home_a( $afoideli_home_w( 'ds.imagePending' ) ) . '">' . $afoideli_home_t( $afoideli_home_w( 'ds.imagePending' ) ) . '</div>'
			: '<img alt="' . $afoideli_home_a( str_replace( '{name}', $afoideli_home_room['name'], $afoideli_home_w( 'site.common.showroomAlt' ) ) ) . '" loading="lazy" width="' . (int) $afoideli_home_photo['width'] . '" height="' . (int) $afoideli_home_photo['height']
				. '" decoding="async" data-nimg="1" style="color:transparent" src="%%THEME%%/assets/img' . $afoideli_home_a( $afoideli_home_photo['src'] ) . '">' )
		. '</div><div><span>' . $afoideli_home_t( str_replace( '{number}', $afoideli_home_pad( $afoideli_home_i + 1 ), $afoideli_home_w( 'site.common.showroomNumber' ) ) ) . '</span>'
		. '<h3>' . $afoideli_home_t( $afoideli_home_room['name'] ) . '</h3>'
		. '<p class="fb-home-showroom__address">' . $afoideli_home_t( implode( ', ', (array) $afoideli_home_room['address'] ) ) . '</p>'
		. '<b>' . $afoideli_home_t( $afoideli_home_w( 'site.showrooms.planVisit' ) ) . ' ' . $afoideli_home_go . '</b></div></a>';
}
$afoideli_home_html .= '</div></div></section></main>';

echo $afoideli_home_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
