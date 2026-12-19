<?php
/**
 * The main element of the taps category page and of the later pages of its lists (docs/design/pages/TAP_CATEGORY.md),
 * printed from its model (afoideli_tcat_model() in inc/tap-category.php). The structure, class names and data attributes
 * are those of the approved proposal (docs/design/proposals/tap-category/), with its prefix `tc` written `tcat`; every
 * text and number comes from the records, every interface word from afoideli_tcat_labels() or the site's messages.
 * Without script the page is complete: the first HTML holds a bounded batch of each list (the budgets file's `batch`),
 * each card with a link to its own page, and under each list a plain link to its next page, …/page/2 and on, which the
 * script turns into the design's «Περισσότερα» (D-103, D-106). The collection filter's list is fetched when the filters
 * open: none of its options is in this HTML.
 *
 * Expects $afoideli_tcat, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_tcat_m = $afoideli_tcat;
$afoideli_tcat_l = $afoideli_tcat_m['labels'];

$afoideli_tcat_v = $afoideli_tcat_m['views'];

/**
 * A shortcut's picture in its frame, or the frame without one.
 *
 * @param array|null $picture The use's picture: url, width, height, position.
 */
$afoideli_tcat_media = static function ( $picture ) {
	if ( null === $picture ) {
		echo '<span class="ad-media ad-media--1x1 ad-media--empty"></span>';
		return;
	}
	echo '<div class="ad-media ad-media--1x1 ad-media--contain"><img src="' . esc_url( $picture['url'] ) . '"';
	echo afoideli_family_srcset_attrs( $picture['url'], $picture['width'], afoideli_tcat_sizes()['use'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
	if ( $picture['width'] > 0 && $picture['height'] > 0 ) {
		echo ' width="' . esc_attr( (string) $picture['width'] ) . '" height="' . esc_attr( (string) $picture['height'] ) . '"';
	}
	echo ' alt="" loading="lazy" decoding="async"';
	if ( '' !== $picture['position'] ) {
		echo ' style="object-position:' . esc_attr( $picture['position'] ) . '"';
	}
	echo '></div>';
};

$afoideli_tcat_brands = array();
foreach ( $afoideli_tcat_m['brands'] as $afoideli_tcat_b ) {
	$afoideli_tcat_brands[] = null !== $afoideli_tcat_b['path']
		? '<a href="' . esc_url( afoideli_url( $afoideli_tcat_b['path'] ) ) . '">' . esc_html( $afoideli_tcat_b['name'] ) . '</a>'
		: esc_html( $afoideli_tcat_b['name'] );
}
?><main id="main" class="site-main" data-afd="EnquirySiteProvider" data-afd-i="0">
<div class="tcat ad-wrap" data-listing="<?php echo esc_url( $afoideli_tcat_m['listing']['url'] ); ?>" data-build="<?php echo esc_attr( (string) $afoideli_tcat_m['listing']['build'] ); ?>" data-sub="" data-lang="<?php echo esc_attr( $afoideli_tcat_m['lang'] ); ?>" data-batch="<?php echo esc_attr( (string) $afoideli_tcat_m['batch'] ); ?>" data-failed="<?php echo esc_attr( $afoideli_tcat_l['failed'] ); ?>">
<nav class="crumb" aria-label="<?php echo esc_attr( $afoideli_tcat_m['trail'] ); ?>"><ol><li class="crumb-parent"><a href="<?php echo esc_url( afoideli_url( $afoideli_tcat_m['home']['path'] ) ); ?>"><?php echo esc_html( $afoideli_tcat_m['home']['label'] ); ?></a></li><li aria-current="page"><span><?php echo esc_html( $afoideli_tcat_m['name'] ); ?></span></li></ol></nav>
<header class="tcat-intro">
	<div class="tcat-heading">
		<h1 class="ad-h1"><?php echo esc_html( $afoideli_tcat_m['name'] ); ?></h1>
		<noscript><p><?php echo wp_kses( afoideli_family_series( $afoideli_tcat_brands, $afoideli_tcat_l['and'] ), array( 'a' => array( 'href' => true ) ) ); ?></p></noscript>
	</div>
	<?php if ( array() !== $afoideli_tcat_m['uses'] ) : ?>
	<div class="tcat-uses tcat-js" role="group" aria-label="<?php echo esc_attr( $afoideli_tcat_l['uses'] ); ?>">
		<?php foreach ( $afoideli_tcat_m['uses'] as $afoideli_tcat_u ) : ?>
		<button type="button" class="tcat-use" data-use="<?php echo esc_attr( $afoideli_tcat_u['id'] ); ?>" data-choice="<?php echo esc_attr( (string) $afoideli_tcat_u['choice'] ); ?>" aria-pressed="false" aria-controls="products">
			<?php $afoideli_tcat_media( $afoideli_tcat_u['picture'] ); ?>
			<span class="tcat-label"><?php echo esc_html( $afoideli_tcat_u['label'] ); ?></span>
		</button>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
</header>
<div class="listing-bar">
<div class="tcat-tools tcat-js">
	<div class="tcat-views" role="tablist" aria-label="<?php echo esc_attr( $afoideli_tcat_l['views'] ); ?>">
		<button type="button" id="by-collection" role="tab" title="<?php echo esc_attr( 'en' === $afoideli_tcat_m['lang'] ? 'Inspiration · Collections' : 'Έμπνευση · Συλλογές' ); ?>" aria-selected="true" aria-controls="collections"><?php echo esc_html( $afoideli_tcat_l['collections'] ); ?></button>
		<button type="button" id="by-product" role="tab" title="<?php echo esc_attr( 'en' === $afoideli_tcat_m['lang'] ? 'Products · Details' : 'Προϊόντα · Λεπτομέρειες' ); ?>" aria-selected="false" aria-controls="products" tabindex="-1"><?php echo esc_html( $afoideli_tcat_l['products'] ); ?></button>
	</div>
	<button type="button" class="ad-btn" id="filters" aria-expanded="false" aria-controls="criteria"><?php echo esc_html( $afoideli_tcat_l['filters'] ); ?><small data-filter-count></small></button>
</div>
<div class="tcat-active" hidden>
	<div class="ad-chiprow"></div>
	<button type="button" class="ad-btn ad-btn--secondary" id="clear" data-remove="<?php echo esc_attr( $afoideli_tcat_l['remove'] ); ?>"><?php echo esc_html( $afoideli_tcat_l['clear'] ); ?></button>
</div>
</div>
<div id="criteria" hidden>
	<?php if ( ! empty( $afoideli_tcat_m['offered']['maker'] ) ) : ?>
	<fieldset class="ad-fieldset">
		<legend><?php echo esc_html( $afoideli_tcat_l['brand'] ); ?></legend>
		<div class="tcat-makers">
			<?php foreach ( $afoideli_tcat_m['brands'] as $afoideli_tcat_b ) : ?>
			<label class="ad-check"><input type="checkbox" name="maker" value="<?php echo esc_attr( (string) $afoideli_tcat_b['choice'] ); ?>"><span><?php echo esc_html( $afoideli_tcat_b['name'] ); ?></span></label>
			<?php endforeach; ?>
		</div>
	</fieldset>
	<?php endif; ?>
	<?php if ( ! empty( $afoideli_tcat_m['offered']['set'] ) ) : ?>
	<label class="ad-field"><span class="ad-field__label"><?php echo esc_html( $afoideli_tcat_l['collection'] ); ?></span>
		<select class="ad-input" id="series"><option value=""><?php echo esc_html( $afoideli_tcat_l['all'] ); ?></option></select>
	</label>
	<?php endif; ?>
	<label class="ad-field"><span class="ad-field__label"><?php echo esc_html( $afoideli_tcat_l['reference'] ); ?></span>
		<input id="reference" type="text" class="ad-input" autocomplete="off" spellcheck="false"<?php echo '' !== $afoideli_tcat_m['example'] ? ' placeholder="' . esc_attr( $afoideli_tcat_m['example'] ) . '"' : ''; ?>>
	</label>
	<button type="button" class="ad-btn" id="apply"><?php echo esc_html( $afoideli_tcat_l['apply'] ); ?></button>
</div>

<div class="tcat-quick tcat-js listing-quick" role="group" aria-label="<?php echo esc_attr( $afoideli_tcat_l['filters'] ); ?>">
	<?php foreach ( array( 'type', 'finish', 'mount' ) as $afoideli_tcat_key ) : ?>
		<?php if ( ! empty( $afoideli_tcat_m['offered'][ $afoideli_tcat_key ] ) ) : ?>
	<button type="button" id="fold-<?php echo esc_attr( $afoideli_tcat_key ); ?>" data-facet="<?php echo esc_attr( $afoideli_tcat_key ); ?>" aria-expanded="false" aria-controls="tap-options"><?php echo esc_html( $afoideli_tcat_l[ $afoideli_tcat_key ] ); ?><small></small></button>
		<?php endif; ?>
	<?php endforeach; ?>
</div>
<div id="tap-options" role="group" hidden>
	<label class="ad-field"><span class="ad-field__label"><?php echo esc_html( $afoideli_tcat_l['search_options'] ); ?></span><input type="search" class="ad-input" autocomplete="off"></label>
	<div class="tcat-options"></div>
	<p role="status" class="ad-body-sm" data-none hidden><?php echo esc_html( $afoideli_tcat_l['no_options'] ); ?></p>
	<p role="status" class="ad-body-sm" data-failed hidden><?php echo esc_html( $afoideli_tcat_l['failed'] ); ?></p>
	<button type="button" class="ad-btn" data-more hidden><?php echo esc_html( $afoideli_tcat_l['next_options'] ); ?></button>
	<button type="button" class="ad-btn" data-done><?php echo esc_html( $afoideli_tcat_l['apply'] ); ?></button>
</div>
<p role="status" aria-atomic="true" class="ad-sr" id="count"></p>
<p id="empty" class="ad-body-lg" hidden><?php echo esc_html( $afoideli_tcat_l['empty'] ); ?></p>
<p id="unassigned" class="ad-body-lg" hidden><?php echo esc_html( $afoideli_tcat_l['unassigned'] ); ?> <button type="button" class="ad-btn"><?php echo esc_html( $afoideli_tcat_l['see_products'] ); ?></button></p>
<section id="collections" class="tcat-panel" data-total="<?php echo esc_attr( (string) $afoideli_tcat_v['collection']['total'] ); ?>" data-offset="<?php echo esc_attr( (string) $afoideli_tcat_v['collection']['offset'] ); ?>" aria-labelledby="collections-name">
	<h2 class="ad-h3" id="collections-name"><?php echo esc_html( $afoideli_tcat_l['collections'] ); ?></h2>
	<div class="ad-grid ad-grid--collections">
<?php afoideli_tcat_print_cards( $afoideli_tcat_v['collection']['cards'], $afoideli_tcat_l, true ); ?>
	</div>
	<div class="tcat-bottom" data-kind="collection" data-of="<?php echo esc_attr( $afoideli_tcat_l['of'] ); ?>"<?php echo '' === $afoideli_tcat_v['collection']['next'] ? ' hidden' : ''; ?>>
		<a class="ad-btn" <?php echo '' !== $afoideli_tcat_v['collection']['next'] ? 'href="' . esc_url( afoideli_url( $afoideli_tcat_v['collection']['next'] ) ) . '"' : 'role="button" tabindex="0"'; ?>><?php echo esc_html( $afoideli_tcat_l['more_c'] ); ?></a>
		<span class="ad-caption"><?php echo esc_html( ( $afoideli_tcat_v['collection']['offset'] + count( $afoideli_tcat_v['collection']['cards'] ) ) . ' ' . $afoideli_tcat_l['of'] . ' ' . $afoideli_tcat_v['collection']['total'] ); ?></span>
	</div>
</section>
<section id="products" class="tcat-panel" data-total="<?php echo esc_attr( (string) $afoideli_tcat_v['product']['total'] ); ?>" data-offset="<?php echo esc_attr( (string) $afoideli_tcat_v['product']['offset'] ); ?>" aria-labelledby="products-name">
	<h2 class="ad-h3" id="products-name"><?php echo esc_html( $afoideli_tcat_l['products'] ); ?></h2>
	<div class="ad-grid ad-grid--models">
<?php afoideli_tcat_print_cards( $afoideli_tcat_v['product']['cards'], $afoideli_tcat_l ); ?>
	</div>
	<div class="tcat-bottom" data-kind="product" data-of="<?php echo esc_attr( $afoideli_tcat_l['of'] ); ?>"<?php echo '' === $afoideli_tcat_v['product']['next'] ? ' hidden' : ''; ?>>
		<a class="ad-btn" id="more" <?php echo '' !== $afoideli_tcat_v['product']['next'] ? 'href="' . esc_url( afoideli_url( $afoideli_tcat_v['product']['next'] ) ) . '"' : 'role="button" tabindex="0"'; ?>><?php echo esc_html( $afoideli_tcat_l['more'] ); ?></a>
		<span class="ad-caption"><?php echo esc_html( ( $afoideli_tcat_v['product']['offset'] + count( $afoideli_tcat_v['product']['cards'] ) ) . ' ' . $afoideli_tcat_l['of'] . ' ' . $afoideli_tcat_v['product']['total'] ); ?></span>
	</div>
</section>
<template id="pending"><span class="ad-media__msg"><?php echo esc_html( $afoideli_tcat_l['pending'] ); ?></span></template>
</div>
<div class="ad-wrap"><?php echo afoideli_family_assist_html( $afoideli_tcat_m['assist'] ); ?></div>
</main>
