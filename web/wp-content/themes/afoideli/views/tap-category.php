<?php
/**
 * The main element of the taps category page and of the later pages of its lists (docs/design/pages/TAP_CATEGORY.md),
 * printed from its model (afoideli_tcat_model() in inc/tap-category.php). The structure, class names and data attributes
 * are those of the approved proposal (docs/design/proposals/tap-category/), with its prefix `tc` written `tcat`; every
 * text and number comes from the records, every interface word from afoideli_tcat_labels() or the site's messages.
 * Without script the page is complete: the first HTML holds a bounded batch of each list (the budgets file's `batch`),
 * each card with a link to its own page, and under each list a plain link to its next page, …/page/2 and on, which the
 * script turns into the design's «Περισσότερα» (D-103, D-106). A filter's choices are fetched when it opens: none is in
 * this HTML.
 *
 * Expects $afoideli_tcat, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_tcat_m = $afoideli_tcat;
$afoideli_tcat_l = $afoideli_tcat_m['labels'];

$afoideli_tcat_v = $afoideli_tcat_m['views'];

?><main id="main" class="site-main" data-afd="EnquirySiteProvider" data-afd-i="0">
<div class="tcat ad-wrap" data-listing="<?php echo esc_url( $afoideli_tcat_m['listing']['url'] ); ?>" data-build="<?php echo esc_attr( (string) $afoideli_tcat_m['listing']['build'] ); ?>" data-sub="" data-lang="<?php echo esc_attr( $afoideli_tcat_m['lang'] ); ?>" data-batch="<?php echo esc_attr( (string) $afoideli_tcat_m['batch'] ); ?>" data-failed="<?php echo esc_attr( $afoideli_tcat_l['failed'] ); ?>">
<header class="tcat-intro">
	<h1 class="ad-h1"><?php echo esc_html( $afoideli_tcat_m['name'] ); ?></h1>
	<?php if ( array() !== $afoideli_tcat_m['uses'] ) : ?>
	<div class="tcat-uses tcat-js" role="group" aria-label="<?php echo esc_attr( $afoideli_tcat_l['uses'] ); ?>">
		<button type="button" data-every aria-pressed="true"><?php echo esc_html( $afoideli_tcat_l['every'] ); ?></button>
		<?php foreach ( $afoideli_tcat_m['uses'] as $afoideli_tcat_u ) : ?>
		<button type="button" class="tcat-use" data-use="<?php echo esc_attr( $afoideli_tcat_u['id'] ); ?>" data-choice="<?php echo esc_attr( (string) $afoideli_tcat_u['choice'] ); ?>" aria-pressed="false" aria-controls="products"><?php echo esc_html( $afoideli_tcat_u['label'] ); ?></button>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
</header>
<div class="listing-bar">
<div class="tcat-tools tcat-js">
	<div class="tcat-views" role="tablist" aria-label="<?php echo esc_attr( $afoideli_tcat_l['views'] ); ?>">
		<button type="button" id="by-collection" role="tab" aria-selected="true" aria-controls="collections"><?php echo esc_html( $afoideli_tcat_l['collections'] ); ?></button>
		<button type="button" id="by-product" role="tab" aria-selected="false" aria-controls="products" tabindex="-1"><?php echo esc_html( $afoideli_tcat_l['products'] ); ?></button>
	</div>
</div>
</div>
<div class="tcat-filters tcat-js" role="group" aria-label="<?php echo esc_attr( $afoideli_tcat_l['filters'] ); ?>">
	<?php foreach ( array( 'type', 'finish', 'maker' ) as $afoideli_tcat_key ) : ?>
		<?php if ( ! empty( $afoideli_tcat_m['offered'][ $afoideli_tcat_key ] ) ) : ?>
	<button type="button" id="fold-<?php echo esc_attr( $afoideli_tcat_key ); ?>" data-facet="<?php echo esc_attr( $afoideli_tcat_key ); ?>" aria-expanded="false" aria-controls="tap-options"><?php echo esc_html( $afoideli_tcat_l[ $afoideli_tcat_key ] ); ?></button>
		<?php endif; ?>
	<?php endforeach; ?>
	<input id="reference" type="search" autocomplete="off" spellcheck="false" aria-label="<?php echo esc_attr( $afoideli_tcat_l['reference'] ); ?>" placeholder="<?php echo esc_attr( $afoideli_tcat_l['reference'] ); ?>">
</div>
<div id="tap-options" role="group" hidden>
	<div class="tcat-options"></div>
	<p role="status" data-none hidden><?php echo esc_html( $afoideli_tcat_l['no_options'] ); ?></p>
	<p role="status" data-failed hidden><?php echo esc_html( $afoideli_tcat_l['failed'] ); ?></p>
	<button type="button" class="ad-btn" data-more hidden><?php echo esc_html( $afoideli_tcat_l['next_options'] ); ?></button>
</div>
<div class="tcat-active" hidden>
	<div class="ad-chiprow"></div>
	<button type="button" class="ad-btn" id="clear" data-remove="<?php echo esc_attr( $afoideli_tcat_l['remove'] ); ?>"><?php echo esc_html( $afoideli_tcat_l['clear'] ); ?></button>
</div>
<p role="status" aria-atomic="true" class="ad-sr" id="count"></p>
<p id="empty" class="ad-body-lg" hidden><?php echo esc_html( $afoideli_tcat_l['empty'] ); ?></p>
<p id="unassigned" class="ad-body-lg" hidden><?php echo esc_html( $afoideli_tcat_l['unassigned'] ); ?> <button type="button" class="ad-btn"><?php echo esc_html( $afoideli_tcat_l['see_products'] ); ?></button></p>
<section id="collections" class="tcat-panel" data-total="<?php echo esc_attr( (string) $afoideli_tcat_v['collection']['total'] ); ?>" data-offset="<?php echo esc_attr( (string) $afoideli_tcat_v['collection']['offset'] ); ?>" aria-labelledby="collections-name">
	<h2 class="ad-h3" id="collections-name"><?php echo esc_html( $afoideli_tcat_l['collections'] ); ?></h2>
	<div class="ad-grid ad-grid--collections">
<?php afoideli_tcat_print_cards( $afoideli_tcat_v['collection']['cards'], $afoideli_tcat_l, true ); ?>
	</div>
	<div class="tcat-bottom" data-kind="collection"<?php echo '' === $afoideli_tcat_v['collection']['next'] ? ' hidden' : ''; ?>>
		<a class="ad-btn" <?php echo '' !== $afoideli_tcat_v['collection']['next'] ? 'href="' . esc_url( afoideli_url( $afoideli_tcat_v['collection']['next'] ) ) . '"' : 'role="button" tabindex="0"'; ?>><?php echo esc_html( $afoideli_tcat_l['more_c'] ); ?></a>
		<span class="tcat-failed" hidden><?php echo esc_html( $afoideli_tcat_l['failed'] ); ?></span>
	</div>
</section>
<section id="products" class="tcat-panel" data-total="<?php echo esc_attr( (string) $afoideli_tcat_v['product']['total'] ); ?>" data-offset="<?php echo esc_attr( (string) $afoideli_tcat_v['product']['offset'] ); ?>" aria-labelledby="products-name">
	<h2 class="ad-h3" id="products-name"><?php echo esc_html( $afoideli_tcat_l['products'] ); ?></h2>
	<div class="ad-grid ad-grid--models">
<?php afoideli_tcat_print_cards( $afoideli_tcat_v['product']['cards'], $afoideli_tcat_l ); ?>
	</div>
	<div class="tcat-bottom" data-kind="product"<?php echo '' === $afoideli_tcat_v['product']['next'] ? ' hidden' : ''; ?>>
		<a class="ad-btn" id="more" <?php echo '' !== $afoideli_tcat_v['product']['next'] ? 'href="' . esc_url( afoideli_url( $afoideli_tcat_v['product']['next'] ) ) . '"' : 'role="button" tabindex="0"'; ?>><?php echo esc_html( $afoideli_tcat_l['more'] ); ?></a>
		<span class="tcat-failed" hidden><?php echo esc_html( $afoideli_tcat_l['failed'] ); ?></span>
	</div>
</section>
<template id="pending"><span class="ad-media__msg"><?php echo esc_html( $afoideli_tcat_l['pending'] ); ?></span></template>
</div>
<div class="ad-wrap"><?php echo afoideli_family_assist_html( $afoideli_tcat_m['assist'] ); ?></div>
</main>
