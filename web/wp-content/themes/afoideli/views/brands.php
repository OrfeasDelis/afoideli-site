<?php
/**
 * The brand directory's main element (docs/design/pages/BRANDS.md), in the merged design's markup
 * (docs/design/proposals/brands/): the trail and the h1 with the two view buttons, the opening picture with its caption
 * and its two controls, the name and category filters, the one labelled list of entries (the A–Z index and the photo
 * grid are two views of it), a plain link to the next page of the list, and the showroom invitation.
 *
 * Without script the index and every link are there: the view buttons, the stage controls and the filters stay hidden
 * until assets/js/brands.js shows them.
 *
 * Expects $afoideli_brands (afoideli_brands_model()).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_brands_m = $afoideli_brands;
$afoideli_brands_l = $afoideli_brands_m['labels'];
$afoideli_brands_f = $afoideli_brands_m['feature'];
$afoideli_brands_x = '<svg class="ad-icon ad-icon--sm" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M4.5 4.5l11 11m0-11-11 11"/></svg>';
?><main id="main" class="site-main makers-page" data-afd="EnquirySiteProvider" data-afd-i="0">
<div class="shell makers" data-view="index" data-listing="<?php echo esc_url( $afoideli_brands_m['listing']['url'] ); ?>" data-build="<?php echo esc_attr( (string) $afoideli_brands_m['listing']['build'] ); ?>" data-lang="<?php echo esc_attr( $afoideli_brands_m['lang'] ); ?>" data-total="<?php echo esc_attr( (string) $afoideli_brands_m['total'] ); ?>" data-shown="<?php echo esc_attr( (string) count( $afoideli_brands_m['cards'] ) ); ?>" data-one="<?php echo esc_attr( $afoideli_brands_l['one'] ); ?>" data-other="<?php echo esc_attr( $afoideli_brands_l['other'] ); ?>">
	<div class="makers-head">
		<nav class="crumb" aria-label="<?php echo esc_attr( $afoideli_brands_m['trail'] ); ?>"><ol><li class="crumb-parent"><a href="<?php echo esc_url( afoideli_url( $afoideli_brands_m['home']['path'] ) ); ?>"><?php echo esc_html( $afoideli_brands_m['home']['label'] ); ?></a></li><li aria-current="page"><span><?php echo esc_html( $afoideli_brands_m['name'] ); ?></span></li></ol></nav>
		<div class="makers-title">
			<h1 class="type-h1"><?php echo esc_html( $afoideli_brands_m['name'] ); ?></h1>
			<div class="makers-views" role="group" aria-label="<?php echo esc_attr( $afoideli_brands_l['views'] ); ?>" hidden>
				<button type="button" value="index" aria-pressed="true" aria-label="<?php echo esc_attr( $afoideli_brands_l['index'] ); ?>" title="<?php echo esc_attr( $afoideli_brands_l['index'] ); ?>"><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M2 4h16M2 10h16M2 16h16"/></svg></button>
				<button type="button" value="gallery" aria-pressed="false" aria-label="<?php echo esc_attr( $afoideli_brands_l['gallery'] ); ?>" title="<?php echo esc_attr( $afoideli_brands_l['gallery'] ); ?>"><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path stroke="none" fill="currentColor" d="M2 2h6.5v6.5H2zm9.5 0H18v6.5h-6.5zM2 11.5h6.5V18H2zm9.5 0H18V18h-6.5z"/></svg></button>
			</div>
		</div>
	</div>
<?php if ( null !== $afoideli_brands_f ) : ?>
	<div class="makers-stage" role="group" aria-label="<?php echo esc_attr( $afoideli_brands_l['stage'] ); ?>">
		<a class="makers-feature" href="<?php echo esc_url( afoideli_url( $afoideli_brands_f['path'] ) ); ?>"><span class="makers-frame"><?php
			$afoideli_brands_p = $afoideli_brands_f['picture'];
			echo '<img fetchpriority="high" decoding="async" src="' . esc_url( $afoideli_brands_p['url'] ) . '"';
			echo afoideli_family_srcset_attrs( $afoideli_brands_p['url'], $afoideli_brands_p['width'], afoideli_brands_sizes()['stage'], false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
			if ( $afoideli_brands_p['width'] > 0 && $afoideli_brands_p['height'] > 0 ) {
				echo ' width="' . esc_attr( (string) $afoideli_brands_p['width'] ) . '" height="' . esc_attr( (string) $afoideli_brands_p['height'] ) . '"';
			}
			echo ' alt="' . esc_attr( $afoideli_brands_p['alt'] ) . '"';
			if ( '' !== $afoideli_brands_p['position'] ) {
				echo ' style="object-position:' . esc_attr( $afoideli_brands_p['position'] ) . '"';
			}
			echo '>';
		?></span><?php afoideli_brands_credit( $afoideli_brands_f ); ?></a>
		<div class="makers-step" hidden>
			<button type="button" value="-1" aria-label="<?php echo esc_attr( $afoideli_brands_l['previous'] ); ?>"><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M18 10H2m6-6-6 6 6 6"/></svg></button>
			<button type="button" value="1" aria-label="<?php echo esc_attr( $afoideli_brands_l['next'] ); ?>"><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M2 10h16m-6-6 6 6-6 6"/></svg></button>
		</div>
		<span class="ad-sr" role="status" aria-atomic="true"></span>
	</div>
<?php endif; ?>
	<template id="maker-pending"><span class="ad-media--empty"><span class="ad-media__msg"><?php echo esc_html( $afoideli_brands_l['pending'] ); ?></span></span></template>
	<div class="makers-tools" hidden>
		<div class="makers-bar">
			<div class="makers-search">
				<label for="maker-query"><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><circle cx="8.5" cy="8.5" r="5.75"/><path d="M13 13l4.25 4.25"/></svg><span class="type-body"><?php echo esc_html( $afoideli_brands_l['find'] ); ?></span></label>
				<input class="type-body" id="maker-query" type="search" enterkeyhint="go" autocomplete="off" spellcheck="false" aria-controls="maker-list" maxlength="80">
				<button type="button" aria-label="<?php echo esc_attr( $afoideli_brands_l['erase'] ); ?>" hidden><?php echo $afoideli_brands_x; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></button>
			</div>
<?php if ( array() !== $afoideli_brands_m['kinds'] ) : ?>
			<button class="makers-filter type-label" type="button" aria-controls="maker-kinds" aria-expanded="false"><?php echo esc_html( $afoideli_brands_l['kinds'] ); ?><span hidden></span><svg class="ad-icon ad-icon--sm" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M4 7l6 6 6-6"/></svg></button>
			<div class="makers-options" id="maker-kinds" role="group" aria-label="<?php echo esc_attr( $afoideli_brands_l['kinds'] ); ?>" hidden>
				<div class="makers-choices type-body-sm">
<?php foreach ( $afoideli_brands_m['kinds'] as $afoideli_brands_k ) : ?>
					<label><input type="checkbox" value="<?php echo esc_attr( $afoideli_brands_k['id'] ); ?>" data-choice="<?php echo esc_attr( (string) $afoideli_brands_k['choice'] ); ?>"><span><?php echo esc_html( $afoideli_brands_k['label'] ); ?></span></label>
<?php endforeach; ?>
				</div>
				<div class="makers-apply">
					<button class="type-label" type="button" value="clear" disabled><?php echo esc_html( $afoideli_brands_l['clear'] ); ?></button>
					<button class="type-label" type="button" value="done"><?php echo esc_html( $afoideli_brands_l['close'] ); ?></button>
				</div>
			</div>
<?php endif; ?>
		</div>
		<div class="makers-chips type-body-sm" hidden><template><button type="button"><span></span><?php echo $afoideli_brands_x; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></button></template></div>
	</div>
	<div class="makers-results">
		<span class="ad-sr makers-status" role="status" aria-atomic="true"></span>
		<ul id="maker-list" aria-label="<?php echo esc_attr( $afoideli_brands_l['list'] ); ?>">
<?php afoideli_brands_print_cards( $afoideli_brands_m['entries'], $afoideli_brands_l ); ?>
		</ul>
<?php if ( '' !== $afoideli_brands_m['next'] ) : ?>
		<p class="makers-next"><a class="type-label" href="<?php echo esc_url( afoideli_url( $afoideli_brands_m['next'] ) ); ?>" rel="next"><?php echo esc_html( $afoideli_brands_l['more'] ); ?></a></p>
<?php endif; ?>
		<div class="makers-empty" hidden>
			<p class="type-h3"><?php echo esc_html( $afoideli_brands_l['none'] ); ?></p>
			<button class="type-body" type="button"><?php echo esc_html( $afoideli_brands_l['reset'] ); ?></button>
		</div>
	</div>
</div>
<div class="ad-wrap"><?php echo afoideli_family_assist_html( $afoideli_brands_m['assist'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div>
</main>
