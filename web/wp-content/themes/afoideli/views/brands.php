<?php
/**
 * The brand directory's main element (docs/design/pages/BRANDS.md): the h1 with the two views, the search and the
 * categories, the one list of entries (logos or names, the same links) beside a photograph of the brand in hand, a plain
 * link to the next page of the list, and the showroom invitation.
 *
 * Without script the logos and every link are there: the views and the filters stay hidden until assets/js/brands.js
 * shows them.
 *
 * Expects $afoideli_brands (afoideli_brands_model()).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_brands_m = $afoideli_brands;
$afoideli_brands_l = $afoideli_brands_m['labels'];
$afoideli_brands_f = $afoideli_brands_m['feature'];
?><main id="main" class="site-main makers-page" data-afd="EnquirySiteProvider" data-afd-i="0">
<div class="shell makers" data-view="logos" data-listing="<?php echo esc_url( $afoideli_brands_m['listing']['url'] ); ?>" data-build="<?php echo esc_attr( (string) $afoideli_brands_m['listing']['build'] ); ?>" data-lang="<?php echo esc_attr( $afoideli_brands_m['lang'] ); ?>" data-total="<?php echo esc_attr( (string) $afoideli_brands_m['total'] ); ?>" data-shown="<?php echo esc_attr( (string) count( $afoideli_brands_m['cards'] ) ); ?>" data-one="<?php echo esc_attr( $afoideli_brands_l['one'] ); ?>" data-other="<?php echo esc_attr( $afoideli_brands_l['other'] ); ?>">
	<div class="makers-head">
		<div class="makers-title">
			<h1 class="type-h1"><?php echo esc_html( $afoideli_brands_m['name'] ); ?></h1>
			<div class="makers-views" role="group" aria-label="<?php echo esc_attr( $afoideli_brands_l['views'] ); ?>" hidden>
				<button type="button" value="logos" aria-pressed="true"><?php echo esc_html( $afoideli_brands_l['logos'] ); ?></button>
				<button type="button" value="names" aria-pressed="false"><?php echo esc_html( $afoideli_brands_l['names'] ); ?></button>
			</div>
		</div>
	</div>
<?php if ( null !== $afoideli_brands_f ) : ?>
	<div class="makers-stage">
		<a class="makers-feature" href="<?php echo esc_url( afoideli_url( $afoideli_brands_f['path'] ) ); ?>"><span class="makers-frame"><?php afoideli_brands_picture( $afoideli_brands_f, true ); ?></span><?php afoideli_brands_credit( $afoideli_brands_f ); ?></a>
	</div>
<?php endif; ?>
	<div class="makers-tools" hidden>
		<div class="makers-bar">
			<div class="makers-search">
				<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><circle cx="8.5" cy="8.5" r="5.75"/><path d="M13 13l4.25 4.25"/></svg>
				<input id="maker-query" type="search" enterkeyhint="go" autocomplete="off" spellcheck="false" aria-controls="maker-list" maxlength="80" aria-label="<?php echo esc_attr( $afoideli_brands_l['find'] ); ?>" placeholder="<?php echo esc_attr( $afoideli_brands_l['find'] ); ?>">
			</div>
<?php if ( array() !== $afoideli_brands_m['kinds'] ) : ?>
			<button class="makers-filter" type="button" aria-controls="maker-kinds" aria-expanded="false" data-label="<?php echo esc_attr( $afoideli_brands_l['kinds'] ); ?>"><span><?php echo esc_html( $afoideli_brands_l['kinds'] ); ?></span><svg class="ad-icon ad-icon--sm" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M4 7l6 6 6-6"/></svg></button>
			<div class="makers-options" id="maker-kinds" role="group" aria-label="<?php echo esc_attr( $afoideli_brands_l['kinds'] ); ?>" hidden>
				<div class="makers-choices">
<?php foreach ( $afoideli_brands_m['kinds'] as $afoideli_brands_k ) : ?>
					<label><input type="checkbox" value="<?php echo esc_attr( $afoideli_brands_k['id'] ); ?>" data-choice="<?php echo esc_attr( (string) $afoideli_brands_k['choice'] ); ?>"><span><?php echo esc_html( $afoideli_brands_k['label'] ); ?></span></label>
<?php endforeach; ?>
				</div>
				<button type="button" value="clear" hidden><?php echo esc_html( $afoideli_brands_l['clear'] ); ?></button>
			</div>
<?php endif; ?>
		</div>
	</div>
	<div class="makers-results">
		<span class="ad-sr makers-status" role="status" aria-atomic="true"></span>
		<ul id="maker-list" aria-label="<?php echo esc_attr( $afoideli_brands_l['list'] ); ?>">
<?php afoideli_brands_print_cards( $afoideli_brands_m['entries'] ); ?>
		</ul>
<?php if ( '' !== $afoideli_brands_m['next'] ) : ?>
		<p class="makers-next"><a href="<?php echo esc_url( afoideli_url( $afoideli_brands_m['next'] ) ); ?>" rel="next"><?php echo esc_html( $afoideli_brands_l['more'] ); ?></a></p>
<?php endif; ?>
		<div class="makers-empty" hidden>
			<p><?php echo esc_html( $afoideli_brands_l['none'] ); ?></p>
			<button type="button"><?php echo esc_html( $afoideli_brands_l['reset'] ); ?></button>
		</div>
	</div>
</div>
<div class="ad-wrap"><?php echo afoideli_family_assist_html( $afoideli_brands_m['assist'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div>
</main>
