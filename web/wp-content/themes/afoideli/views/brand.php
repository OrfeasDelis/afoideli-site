<?php
/**
 * A maker's page (docs/design/pages/BRAND.md), in the merged design's markup (docs/design/proposals/brand/): the trail,
 * the name and its introduction beside the rooms (a manual gallery, each room a link to its collection), then the
 * maker's collections with their controls (categories or looks, a search, two views), a plain link to the next page
 * of the list, and the shared request band.
 *
 * Without script every collection is a plain link and every page of the list is reached by «Περισσότερες συλλογές»;
 * the controls stay hidden until assets/js/brand.js shows them.
 *
 * Expects $afoideli_brand (afoideli_brand_model()).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_brand_m = $afoideli_brand;
$afoideli_brand_l = $afoideli_brand_m['labels'];
$afoideli_brand_x = '<svg class="ad-icon ad-icon--sm" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M4.5 4.5l11 11m0-11-11 11"/></svg>';
$afoideli_brand_n = count( $afoideli_brand_m['rooms'] );
?><main id="main" class="site-main maker-single" data-afd="EnquirySiteProvider" data-afd-i="0">
<div class="shell maker" data-listing="<?php echo esc_url( $afoideli_brand_m['listing']['url'] ); ?>" data-build="<?php echo esc_attr( (string) $afoideli_brand_m['listing']['build'] ); ?>" data-lang="<?php echo esc_attr( $afoideli_brand_m['lang'] ); ?>" data-sub="<?php echo esc_attr( $afoideli_brand_m['slug'] ); ?>" data-total="<?php echo esc_attr( (string) $afoideli_brand_m['total'] ); ?>" data-offset="<?php echo esc_attr( (string) $afoideli_brand_m['offset'] ); ?>" data-batch="<?php echo esc_attr( (string) $afoideli_brand_m['batch'] ); ?>">
	<template id="maker-pending"><span class="ad-media--empty"><span class="ad-media__msg"><?php echo esc_html( $afoideli_brand_l['pending'] ); ?></span></span></template>
	<div class="maker-opening<?php echo '' !== $afoideli_brand_m['size'] ? ' ' . esc_attr( $afoideli_brand_m['size'] ) : ''; ?>">
		<nav class="crumb" aria-label="<?php echo esc_attr( $afoideli_brand_m['trail']['label'] ); ?>"><ol><li class="crumb-more"><button type="button" class="hbtn" aria-label="<?php echo esc_attr( $afoideli_brand_l['trail'] ); ?>">…</button></li>
<?php
foreach ( $afoideli_brand_m['trail']['crumbs'] as $afoideli_brand_i => $afoideli_brand_crumb ) {
	$afoideli_brand_last = null === $afoideli_brand_crumb['path'];
	$afoideli_brand_cls  = $afoideli_brand_i === count( $afoideli_brand_m['trail']['crumbs'] ) - 2 ? ' class="crumb-parent"' : '';
	echo $afoideli_brand_last
		? '<li aria-current="page"><span>' . esc_html( $afoideli_brand_crumb['label'] ) . '</span></li>'
		: '<li' . $afoideli_brand_cls . '><a href="' . esc_url( afoideli_url( $afoideli_brand_crumb['path'] ) ) . '">' . esc_html( $afoideli_brand_crumb['label'] ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed attribute.
}
?>
		</ol></nav>
		<div class="maker-identity">
			<h1 class="type-h1"><?php echo esc_html( $afoideli_brand_m['name'] ); ?></h1>
<?php if ( '' !== $afoideli_brand_m['summary'] ) : ?>
			<p class="type-body-lg"><?php echo esc_html( $afoideli_brand_m['summary'] ); ?></p>
<?php endif; ?>
		</div>
<?php if ( $afoideli_brand_n > 0 ) : ?>
		<div class="maker-stage">
<?php
foreach ( $afoideli_brand_m['rooms'] as $afoideli_brand_i => $afoideli_brand_room ) :
	$afoideli_brand_p = $afoideli_brand_room['picture'];
	?>
			<a class="maker-slide" href="<?php echo esc_url( afoideli_url( $afoideli_brand_room['path'] ) ); ?>" data-kind="<?php echo esc_attr( $afoideli_brand_room['category'] ); ?>" data-collection="<?php echo esc_attr( $afoideli_brand_room['id'] ); ?>"<?php echo 0 === $afoideli_brand_i ? '' : ' hidden'; ?>><span class="maker-photo"><?php
	echo '<img' . ( 0 === $afoideli_brand_i ? ' fetchpriority="high"' : ' loading="lazy"' ) . ' decoding="async" src="' . esc_url( $afoideli_brand_p['url'] ) . '"';
	echo afoideli_family_srcset_attrs( $afoideli_brand_p['url'], $afoideli_brand_p['width'], afoideli_brand_sizes()['stage'], 0 !== $afoideli_brand_i ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
	if ( $afoideli_brand_p['width'] > 0 && $afoideli_brand_p['height'] > 0 ) {
		echo ' width="' . esc_attr( (string) $afoideli_brand_p['width'] ) . '" height="' . esc_attr( (string) $afoideli_brand_p['height'] ) . '"';
	}
	echo ' alt="' . esc_attr( $afoideli_brand_p['alt'] ) . '"';
	if ( '' !== $afoideli_brand_p['position'] ) {
		echo ' style="object-position:' . esc_attr( $afoideli_brand_p['position'] ) . '"';
	}
	echo '>';
	?></span><span class="maker-caption"><span class="type-body"><?php echo esc_html( $afoideli_brand_room['name'] ); ?> <i class="fb-go" aria-hidden="true"></i></span><?php if ( '' !== $afoideli_brand_room['caption'] ) : ?><span class="type-body-sm"><?php echo esc_html( $afoideli_brand_room['caption'] ); ?></span><?php endif; ?></span></a>
<?php endforeach; ?>
<?php if ( $afoideli_brand_n > 1 ) : ?>
			<div class="maker-arrows" hidden>
				<button type="button" value="-1" aria-label="<?php echo esc_attr( $afoideli_brand_l['previous'] ); ?>"><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M18 10H2m6-6-6 6 6 6"/></svg></button>
				<button type="button" value="1" aria-label="<?php echo esc_attr( $afoideli_brand_l['next'] ); ?>"><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M2 10h16m-6-6 6 6-6 6"/></svg></button>
			</div>
<?php endif; ?>
			<span class="ad-sr" role="status"></span>
		</div>
<?php endif; ?>
	</div>
<?php if ( ! $afoideli_brand_m['single'] && $afoideli_brand_m['total'] > 0 ) : ?>
	<section id="collections" class="maker-collections" aria-labelledby="range-name" tabindex="-1">
		<div class="maker-toolbar">
			<h2 class="type-h2" id="range-name"><?php echo esc_html( $afoideli_brand_l['collections'] ); ?></h2>
<?php if ( array() !== $afoideli_brand_m['kinds'] ) : ?>
			<div class="maker-categories type-body-sm" role="radiogroup" aria-label="<?php echo esc_attr( $afoideli_brand_l['kinds'] ); ?>" hidden>
				<button type="button" value="" data-choice="" role="radio" aria-checked="true"><?php echo esc_html( $afoideli_brand_l['all'] ); ?></button>
<?php foreach ( $afoideli_brand_m['kinds'] as $afoideli_brand_k ) : ?>
				<button type="button" value="<?php echo esc_attr( $afoideli_brand_k['id'] ); ?>" data-choice="<?php echo esc_attr( (string) $afoideli_brand_k['choice'] ); ?>" role="radio" aria-checked="false"><?php echo esc_html( $afoideli_brand_k['label'] ); ?></button>
<?php endforeach; ?>
			</div>
<?php endif; ?>
<?php if ( $afoideli_brand_m['total'] > 8 || array() !== $afoideli_brand_m['looks'] ) : // The design hides the search up to eight collections. ?>
			<div class="maker-filters" hidden>
				<div class="maker-find">
					<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><circle cx="8.5" cy="8.5" r="5.75"/><path d="M13 13l4.25 4.25"/></svg>
					<label class="type-body-sm" for="find-range"><?php echo esc_html( $afoideli_brand_l['find'] ); ?></label>
					<input type="search" class="type-body" id="find-range" placeholder=" " autocomplete="off" spellcheck="false" maxlength="80" enterkeyhint="go" aria-controls="range-list">
					<button type="button" aria-label="<?php echo esc_attr( $afoideli_brand_l['erase'] ); ?>" hidden><?php echo $afoideli_brand_x; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></button>
				</div>
<?php if ( array() !== $afoideli_brand_m['looks'] ) : ?>
				<label class="maker-look type-body-sm">
					<select aria-label="<?php echo esc_attr( $afoideli_brand_l['look'] ); ?>">
						<option value="" data-choice=""><?php echo esc_html( $afoideli_brand_l['looks'] ); ?></option>
<?php foreach ( $afoideli_brand_m['looks'] as $afoideli_brand_k ) : ?>
						<option value="<?php echo esc_attr( $afoideli_brand_k['id'] ); ?>" data-choice="<?php echo esc_attr( (string) $afoideli_brand_k['choice'] ); ?>"><?php echo esc_html( $afoideli_brand_k['label'] ); ?></option>
<?php endforeach; ?>
					</select>
					<svg class="ad-icon ad-icon--sm" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M4 7l6 6 6-6"/></svg>
				</label>
<?php endif; ?>
			</div>
<?php endif; ?>
<?php if ( $afoideli_brand_m['total'] > 2 ) : // And the index switch up to two. ?>
			<div class="maker-views" role="radiogroup" aria-label="<?php echo esc_attr( $afoideli_brand_l['views'] ); ?>" hidden>
				<button type="button" value="gallery" role="radio" aria-checked="true" aria-label="<?php echo esc_attr( $afoideli_brand_l['gallery'] ); ?>" title="<?php echo esc_attr( $afoideli_brand_l['gallery'] ); ?>"><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path stroke="none" fill="currentColor" d="M2 2h6.5v6.5H2zm9.5 0H18v6.5h-6.5zM2 11.5h6.5V18H2zm9.5 0H18V18h-6.5z"/></svg></button>
				<button type="button" value="index" role="radio" aria-checked="false" aria-label="<?php echo esc_attr( $afoideli_brand_l['index'] ); ?>" title="<?php echo esc_attr( $afoideli_brand_l['index'] ); ?>"><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M2 4h16M2 10h16M2 16h16"/></svg></button>
			</div>
<?php endif; ?>
		</div>
		<div class="ad-sr" role="status" data-label="<?php echo esc_attr( $afoideli_brand_l['collections'] ); ?>"></div>
		<ul class="maker-range" id="range-list">
<?php afoideli_brand_print_cards( $afoideli_brand_m['cards'], $afoideli_brand_l, $afoideli_brand_m['name'] ); ?>
		</ul>
		<div class="maker-empty" hidden>
			<p class="type-body"><?php echo esc_html( $afoideli_brand_l['none'] ); ?></p>
			<button class="type-body" type="button"><?php echo esc_html( $afoideli_brand_l['reset'] ); ?></button>
		</div>
<?php if ( '' !== $afoideli_brand_m['next'] ) : ?>
		<div class="maker-next">
			<a class="type-body" href="<?php echo esc_url( afoideli_url( $afoideli_brand_m['next'] ) ); ?>" rel="next"><?php echo esc_html( $afoideli_brand_l['more'] ); ?> <svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M10 2v16m6-6-6 6-6-6"/></svg></a>
			<span class="type-caption"><?php echo esc_html( ( $afoideli_brand_m['offset'] + count( $afoideli_brand_m['cards'] ) ) . ' / ' . $afoideli_brand_m['total'] ); ?></span>
		</div>
<?php endif; ?>
	</section>
<?php endif; ?>
</div>
<?php
$afoideli_band = $afoideli_brand_m['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
