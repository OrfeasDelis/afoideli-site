<?php
/**
 * The main element of the tiles category page and of each look's page (docs/design/pages/TILE_CATEGORY.md), printed
 * from its model (afoideli_tiles_model() in inc/tile-category.php). The structure, class names and data attributes are
 * those of the approved proposal (docs/design/proposals/tile-category/), so that its script ports without changing this
 * markup; every text and number comes from the records, every interface word from afoideli_tiles_labels() or the site's
 * messages. Without script the page is complete: every collection and every product of the page is a card with a link
 * to its own page, and the looks are plain links. The first HTML holds a bounded batch of each list (the budgets file's
 * `batch`); the rest of a list is behind the plain link under it, …/page/2 and on, which the script turns into the
 * «Περισσότερα» of the design (D-103). The filter sheet's choices are fetched when a group is opened: none is in this
 * HTML.
 *
 * The proposal's review dialog is not printed: in WordPress every card opens its own page (as D-060 for the taps).
 *
 * Expects $afoideli_tiles, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_tiles_m = $afoideli_tiles;
$afoideli_tiles_l = $afoideli_tiles_m['labels'];

$afoideli_tiles_v     = $afoideli_tiles_m['views'];
$afoideli_tiles_lists = $afoideli_tiles_m['offered'];
$afoideli_tiles_close = '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M4.5 4.5l11 11M15.5 4.5l-11 11"></path></svg>';
$afoideli_tiles_plus  = '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M10 3.5v13M3.5 10h13"></path></svg>';
?><main id="main" class="site-main" data-afd="EnquirySiteProvider" data-afd-i="0"><div class="tiles ad-wrap" data-of="<?php echo esc_attr( $afoideli_tiles_l['of'] ); ?>" data-columns="<?php echo esc_attr( $afoideli_tiles_l['columns'] ); ?>" data-remove="<?php echo esc_attr( $afoideli_tiles_l['remove'] ); ?>" data-failed="<?php echo esc_attr( $afoideli_tiles_l['failed'] ); ?>" data-listing="<?php echo esc_url( $afoideli_tiles_m['listing']['url'] ); ?>" data-build="<?php echo esc_attr( (string) $afoideli_tiles_m['listing']['build'] ); ?>" data-sub="<?php echo esc_attr( $afoideli_tiles_m['listing']['sub'] ); ?>" data-lang="<?php echo esc_attr( $afoideli_tiles_m['lang'] ); ?>" data-batch="<?php echo esc_attr( (string) $afoideli_tiles_m['batch'] ); ?>">
<nav class="crumb" aria-label="<?php echo esc_attr( $afoideli_tiles_m['trail'] ); ?>"><ol>
	<li class="crumb-parent"><a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_m['home']['path'] ) ); ?>"><?php echo esc_html( $afoideli_tiles_m['home']['label'] ); ?></a></li><?php if ( null !== $afoideli_tiles_m['look'] ) : ?><li class="crumb-parent"><a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_m['base'] ) ); ?>"><?php echo esc_html( $afoideli_tiles_m['name'] ); ?></a></li><?php endif; ?>
	<li aria-current="page"><span><?php echo esc_html( null === $afoideli_tiles_m['look'] ? $afoideli_tiles_m['name'] : $afoideli_tiles_m['look']['name'] ); ?></span></li>
</ol></nav>
<header class="tiles-head">
	<h1 class="type-h1"><?php echo esc_html( $afoideli_tiles_m['name'] ); ?><?php if ( null !== $afoideli_tiles_m['look'] ) : ?> <span><?php echo esc_html( $afoideli_tiles_m['look']['name'] ); ?></span><?php endif; ?></h1>
	<div class="tiles-sizes tiles-js" role="group" aria-label="<?php echo esc_attr( $afoideli_tiles_l['card_size'] ); ?>">
		<button type="button" aria-label="<?php echo esc_attr( $afoideli_tiles_l['larger'] ); ?>" title="<?php echo esc_attr( $afoideli_tiles_l['larger'] ); ?>"></button>
		<button type="button" aria-label="<?php echo esc_attr( $afoideli_tiles_l['smaller'] ); ?>" title="<?php echo esc_attr( $afoideli_tiles_l['smaller'] ); ?>"></button>
		<span class="ad-sr" role="status"></span>
	</div>
</header>
<div class="tiles-index">
	<button type="button" class="tiles-toggle ad-iconbtn tiles-js" aria-label="<?php echo esc_attr( $afoideli_tiles_l['all_looks'] ); ?>" aria-expanded="false" aria-controls="looks" hidden>
		<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M4 7l6 6 6-6"></path></svg>
	</button>
	<nav class="tiles-looks" id="looks" aria-label="<?php echo esc_attr( $afoideli_tiles_l['looks'] ); ?>">
		<?php foreach ( $afoideli_tiles_m['looks'] as $afoideli_tiles_look ) : ?>
		<a class="type-caption" href="<?php echo esc_url( afoideli_url( $afoideli_tiles_look['path'] ) ); ?>"<?php echo $afoideli_tiles_look['current'] ? ' aria-current="page"' : ''; ?><?php echo '' !== $afoideli_tiles_look['aria'] ? ' aria-label="' . esc_attr( $afoideli_tiles_look['aria'] ) . '"' : ''; ?>><?php echo esc_html( $afoideli_tiles_look['label'] ); ?></a>
		<?php endforeach; ?>
	</nav>
</div>
<div class="tiles-tools tiles-js">
	<div class="tiles-tabs" role="tablist" aria-label="<?php echo esc_attr( $afoideli_tiles_l['views'] ); ?>">
		<button type="button" id="by-collections" role="tab" aria-selected="true" aria-controls="collections" tabindex="0"><?php echo esc_html( $afoideli_tiles_l['collections'] ); ?> <span class="type-caption"><?php echo esc_html( (string) $afoideli_tiles_v['collection']['total'] ); ?></span></button>
		<?php if ( $afoideli_tiles_v['product']['total'] > 0 ) : ?>
		<button type="button" id="by-products" role="tab" aria-selected="false" aria-controls="products" tabindex="-1"><?php echo esc_html( $afoideli_tiles_l['products'] ); ?> <span class="type-caption"><?php echo esc_html( (string) $afoideli_tiles_v['product']['total'] ); ?></span></button>
		<?php endif; ?>
	</div>
	<div class="tiles-shortcuts">
		<?php foreach ( AFOIDELI_TILES_FACETS as $afoideli_tiles_facet ) : ?>
			<?php if ( ! empty( $afoideli_tiles_lists[ $afoideli_tiles_facet ] ) ) : ?>
		<button type="button" class="ad-btn" data-open="<?php echo esc_attr( $afoideli_tiles_facet ); ?>" aria-controls="criteria" aria-expanded="false" aria-haspopup="dialog"><?php echo esc_html( $afoideli_tiles_l[ $afoideli_tiles_facet ] ); ?></button>
			<?php endif; ?>
		<?php endforeach; ?>
		<button type="button" class="ad-btn" data-open="" aria-controls="criteria" aria-haspopup="dialog" aria-expanded="false"><?php echo esc_html( $afoideli_tiles_l['filters'] ); ?></button>
	</div>
</div>
<div class="tiles-active" hidden>
	<div class="ad-chiprow"></div>
	<button type="button" class="ad-btn ad-btn--secondary" data-clear><?php echo esc_html( $afoideli_tiles_l['clear'] ); ?></button>
</div>
<p id="updates" role="status" aria-atomic="true" class="ad-sr"></p>
<div id="empty" hidden>
	<p class="type-body-lg"><?php echo esc_html( $afoideli_tiles_l['empty'] ); ?></p>
	<button type="button" class="ad-btn" hidden></button>
</div>
<section class="tiles-panel" id="collections" aria-labelledby="collections-heading" data-kind="collection" data-total="<?php echo esc_attr( (string) $afoideli_tiles_v['collection']['total'] ); ?>" data-offset="<?php echo esc_attr( (string) $afoideli_tiles_v['collection']['offset'] ); ?>">
	<h2 class="ad-h3" id="collections-heading"><?php echo esc_html( $afoideli_tiles_l['collections'] ); ?></h2>
	<div class="ad-grid ad-grid--collections">
<?php afoideli_tiles_print_cards( $afoideli_tiles_v['collection']['cards'], $afoideli_tiles_l, true ); ?>
	</div>
	<div class="tiles-more"<?php echo '' === $afoideli_tiles_v['collection']['next'] ? ' hidden' : ''; ?>><a class="ad-btn" <?php echo '' !== $afoideli_tiles_v['collection']['next'] ? 'href="' . esc_url( afoideli_url( $afoideli_tiles_v['collection']['next'] ) ) . '"' : 'role="button" tabindex="0"'; ?>><?php echo esc_html( $afoideli_tiles_l['more_c'] ); ?></a><span class="ad-caption"><?php echo esc_html( ( $afoideli_tiles_v['collection']['offset'] + count( $afoideli_tiles_v['collection']['cards'] ) ) . $afoideli_tiles_l['of'] . $afoideli_tiles_v['collection']['total'] ); ?></span></div>
</section>
<?php if ( $afoideli_tiles_v['product']['total'] > 0 ) : ?>
<section class="tiles-panel" id="products" aria-labelledby="products-heading" data-kind="product" data-total="<?php echo esc_attr( (string) $afoideli_tiles_v['product']['total'] ); ?>" data-offset="<?php echo esc_attr( (string) $afoideli_tiles_v['product']['offset'] ); ?>">
	<h2 class="ad-h3" id="products-heading"><?php echo esc_html( $afoideli_tiles_l['products'] ); ?></h2>
	<div class="ad-grid ad-grid--models">
<?php afoideli_tiles_print_cards( $afoideli_tiles_v['product']['cards'], $afoideli_tiles_l ); ?>
	</div>
	<div class="tiles-more"<?php echo '' === $afoideli_tiles_v['product']['next'] ? ' hidden' : ''; ?>><a class="ad-btn" <?php echo '' !== $afoideli_tiles_v['product']['next'] ? 'href="' . esc_url( afoideli_url( $afoideli_tiles_v['product']['next'] ) ) . '"' : 'role="button" tabindex="0"'; ?>><?php echo esc_html( $afoideli_tiles_l['more_p'] ); ?></a><span class="ad-caption"><?php echo esc_html( ( $afoideli_tiles_v['product']['offset'] + count( $afoideli_tiles_v['product']['cards'] ) ) . $afoideli_tiles_l['of'] . $afoideli_tiles_v['product']['total'] ); ?></span></div>
</section>
<?php endif; ?>
<dialog class="tiles-sheet" id="criteria" aria-modal="true" aria-labelledby="filters-title">
	<div class="tiles-bar">
		<h2 class="type-h3" id="filters-title"><?php echo esc_html( $afoideli_tiles_l['filters'] ); ?></h2>
		<button type="button" class="ad-iconbtn" data-close aria-label="<?php echo esc_attr( $afoideli_tiles_l['close'] ); ?>" autofocus><?php echo $afoideli_tiles_close; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	</div>
	<div class="tiles-scroll">
		<label class="ad-field"><span class="ad-field__label"><?php echo esc_html( $afoideli_tiles_l['query'] ); ?></span>
			<input id="query" type="search" class="ad-input" autocomplete="off"<?php echo '' !== $afoideli_tiles_m['example'] ? ' placeholder="' . esc_attr( $afoideli_tiles_m['example'] ) . '"' : ''; ?>>
		</label>
		<?php foreach ( AFOIDELI_TILES_FACETS as $afoideli_tiles_facet ) : ?>
			<?php
			if ( empty( $afoideli_tiles_lists[ $afoideli_tiles_facet ] ) ) {
				continue;
			}
			?>
		<div class="tiles-group" data-key="<?php echo esc_attr( $afoideli_tiles_facet ); ?>">
			<button type="button" class="tiles-fold" aria-expanded="false" aria-controls="options-<?php echo esc_attr( $afoideli_tiles_facet ); ?>"><span><?php echo esc_html( $afoideli_tiles_l[ $afoideli_tiles_facet ] ); ?></span><small class="type-caption"></small></button>
			<div id="options-<?php echo esc_attr( $afoideli_tiles_facet ); ?>" role="group" aria-label="<?php echo esc_attr( $afoideli_tiles_l[ $afoideli_tiles_facet ] ); ?>" hidden>
				<?php if ( 'maker' !== $afoideli_tiles_facet ) : ?>
				<label class="ad-field"><span class="ad-field__label"><?php echo esc_html( $afoideli_tiles_l['search_options'] ); ?></span><input class="ad-input" type="search" autocomplete="off"></label>
				<?php endif; ?>
				<div class="tiles-options"></div>
				<p class="ad-body-sm" hidden><?php echo esc_html( $afoideli_tiles_l['no_options'] ); ?></p>
			</div>
		</div>
		<?php endforeach; ?>
	</div>
	<div class="tiles-actions">
		<p class="type-body-sm" role="status" aria-atomic="true"></p>
		<button type="button" class="ad-btn ad-btn--secondary" data-clear><?php echo esc_html( $afoideli_tiles_l['clear'] ); ?></button>
		<button type="button" class="ad-btn" data-apply><?php echo esc_html( $afoideli_tiles_l['apply'] ); ?></button>
	</div>
</dialog>
<template id="choice"><label class="ad-check"><input type="checkbox"><span></span></label></template>
<template id="pending"><span class="ad-media__msg"><?php echo esc_html( $afoideli_tiles_l['pending'] ); ?></span></template>
<template id="save"><button type="button" class="ad-savebtn site-savebtn" aria-label="<?php echo esc_attr( $afoideli_tiles_l['save'] ); ?>" aria-pressed="false"><?php echo $afoideli_tiles_plus; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button></template>
</div>
<div class="ad-wrap"><aside class="ad-assist"><?php if ( '' !== $afoideli_tiles_m['assist']['title'] || '' !== $afoideli_tiles_m['assist']['body'] ) : ?><div class="ad-stack" style="--ad-stack:8px"><?php if ( '' !== $afoideli_tiles_m['assist']['title'] ) : ?><h2 class="ad-h3"><?php echo esc_html( $afoideli_tiles_m['assist']['title'] ); ?></h2><?php endif; ?><?php if ( '' !== $afoideli_tiles_m['assist']['body'] ) : ?><p class="ad-body-sm ad-measure"><?php echo esc_html( $afoideli_tiles_m['assist']['body'] ); ?></p><?php endif; ?></div><?php endif; ?><div class="ad-btnrow"><a class="ad-btn ad-btn--secondary" href="<?php echo esc_url( afoideli_url( $afoideli_tiles_m['assist']['path'] ) ); ?>"><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M3 4.75h14v12.5H3zM3 8.25h14M6.75 2.5v4M13.25 2.5v4"></path></svg><span><?php echo esc_html( $afoideli_tiles_m['assist']['action'] ); ?></span></a></div></aside></div>
</main>
