<?php
/**
 * The main element of the sanitary category page and of each sub-category's page
 * (docs/design/pages/SANITARY_CATEGORY.md), printed from its model (afoideli_sanitary_model() in
 * inc/sanitary-category.php). The structure, class names and data attributes are those of the approved proposal
 * (docs/design/proposals/sanitary-category/); every text and number comes from the listing tables, every interface word
 * from afoideli_sanitary_labels() or the site's messages. Without script every card of the page is reachable: the first
 * HTML holds a bounded batch of each list (the budgets file's `batch`), and under each list a plain link leads to its
 * next page, …/page/2 and on, which the script turns into the design's «Περισσότερα» (D-103, D-107). Each card is
 * views/sanitary-category-card.php. The filters' choices are fetched when a group is opened: none is in this HTML.
 *
 * Expects $afoideli_sanitary, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_san_m       = $afoideli_sanitary;
$afoideli_san_l       = $afoideli_san_m['labels'];
$afoideli_san_offered = $afoideli_san_m['offered'];
$afoideli_san_v       = $afoideli_san_m['views'];
$afoideli_san_close   = '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M4.5 4.5l11 11M15.5 4.5l-11 11"></path></svg>';
$afoideli_san_plus    = '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M10 3.5v13M3.5 10h13"></path></svg>';
$afoideli_san_sub     = $afoideli_san_m['sub'];
$afoideli_san_names   = array(
	'collection' => 'collections',
	'product'    => 'products',
);
$afoideli_san_main    = array();
foreach ( array( 'line', 'finish', 'kind', 'mount' ) as $afoideli_san_key ) {
	if ( ! empty( $afoideli_san_offered[ $afoideli_san_key ] ) ) {
		$afoideli_san_main[ $afoideli_san_key ] = $afoideli_san_l[ $afoideli_san_key ];
	}
}
$afoideli_san_extra = ! empty( $afoideli_san_offered['maker'] ) || ! empty( $afoideli_san_offered['set'] );
?><main id="main" class="site-main" data-afd="EnquirySiteProvider" data-afd-i="0"><div class="tiles sanitary ad-wrap" data-plural="<?php echo esc_attr( $afoideli_san_l['plural'] ); ?>" data-single="<?php echo esc_attr( $afoideli_san_l['single'] ); ?>" data-remove="<?php echo esc_attr( $afoideli_san_l['remove'] ); ?>" data-columns="<?php echo esc_attr( $afoideli_san_l['columns'] ); ?>" data-failed="<?php echo esc_attr( $afoideli_san_l['failed'] ); ?>" data-listing="<?php echo esc_url( $afoideli_san_m['listing']['url'] ); ?>" data-build="<?php echo esc_attr( (string) $afoideli_san_m['listing']['build'] ); ?>" data-sub="<?php echo esc_attr( $afoideli_san_m['listing']['sub'] ); ?>" data-lang="<?php echo esc_attr( $afoideli_san_m['lang'] ); ?>" data-batch="<?php echo esc_attr( (string) $afoideli_san_m['batch'] ); ?>" data-open="<?php echo esc_attr( 1 < $afoideli_san_m['number'] ? $afoideli_san_m['view'] : $afoideli_san_m['order'][0] ); ?>">
<nav class="crumb" aria-label="<?php echo esc_attr( $afoideli_san_m['trail'] ); ?>"><ol>
	<li class="crumb-parent"><a href="<?php echo esc_url( afoideli_url( $afoideli_san_m['home']['path'] ) ); ?>"><?php echo esc_html( $afoideli_san_m['home']['label'] ); ?></a></li><?php if ( null !== $afoideli_san_sub ) : ?><li class="crumb-parent"><a href="<?php echo esc_url( afoideli_url( $afoideli_san_m['base'] ) ); ?>"><?php echo esc_html( $afoideli_san_m['name'] ); ?></a></li><?php endif; ?>
	<li aria-current="page"><span><?php echo esc_html( null === $afoideli_san_sub ? $afoideli_san_m['name'] : $afoideli_san_sub['name'] ); ?></span></li>
</ol></nav>
<header class="tiles-head">
	<h1 class="type-h1"><?php echo esc_html( $afoideli_san_m['name'] ); ?><?php if ( null !== $afoideli_san_sub ) : ?> <span><?php echo esc_html( $afoideli_san_sub['name'] ); ?></span><?php endif; ?></h1>
	<?php if ( ! $afoideli_san_m['empty'] ) : ?>
	<div class="tiles-sizes tiles-js" role="group" aria-label="<?php echo esc_attr( $afoideli_san_l['card_size'] ); ?>">
		<button type="button" aria-label="<?php echo esc_attr( $afoideli_san_l['larger'] ); ?>" title="<?php echo esc_attr( $afoideli_san_l['larger'] ); ?>"></button>
		<button type="button" aria-label="<?php echo esc_attr( $afoideli_san_l['smaller'] ); ?>" title="<?php echo esc_attr( $afoideli_san_l['smaller'] ); ?>"></button>
		<span class="ad-sr" role="status"></span>
	</div>
	<?php endif; ?>
</header>
<div class="tiles-index">
	<nav class="tiles-looks" aria-label="<?php echo esc_attr( $afoideli_san_m['name'] ); ?>">
		<?php foreach ( $afoideli_san_m['links'] as $afoideli_san_link ) : ?>
		<a class="type-caption" href="<?php echo esc_url( afoideli_url( $afoideli_san_link['path'] ) ); ?>"<?php echo $afoideli_san_link['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $afoideli_san_link['label'] ); ?></a>
		<?php endforeach; ?>
	</nav>
</div>
<?php if ( $afoideli_san_m['empty'] ) : ?>
<section class="empty-range">
	<h2 class="type-h3"><?php echo esc_html( afoideli_sanitary_none( $afoideli_san_m ) ); ?></h2>
	<a class="ad-btn" href="<?php echo esc_url( afoideli_url( $afoideli_san_m['base'] ) ); ?>"><?php echo esc_html( $afoideli_san_l['back_all'] ); ?></a>
</section>
<?php else : ?>
<div class="tiles-tools tiles-js">
	<div class="tiles-tabs" role="tablist" aria-label="<?php echo esc_attr( $afoideli_san_l['views'] ); ?>">
	<?php foreach ( $afoideli_san_m['order'] as $afoideli_san_at => $afoideli_san_view ) : ?>
		<button type="button" id="by-<?php echo esc_attr( $afoideli_san_names[ $afoideli_san_view ] ); ?>" role="tab" aria-selected="<?php echo 0 === $afoideli_san_at ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $afoideli_san_names[ $afoideli_san_view ] ); ?>" tabindex="<?php echo 0 === $afoideli_san_at ? '0' : '-1'; ?>"><?php echo esc_html( $afoideli_san_l[ $afoideli_san_names[ $afoideli_san_view ] ] ); ?> <span class="type-caption"><?php echo esc_html( (string) $afoideli_san_v[ $afoideli_san_view ]['total'] ); ?></span></button>
	<?php endforeach; ?>
	</div>
	<button type="button" class="ad-btn" id="filters" aria-expanded="false" aria-controls="advanced"><?php if ( $afoideli_san_extra ) : ?><span><?php echo esc_html( $afoideli_san_l['more'] ); ?></span><?php echo esc_html( mb_strtolower( $afoideli_san_l['filters'], 'UTF-8' ) ); ?><?php else : ?><?php echo esc_html( $afoideli_san_l['search'] ); ?><?php endif; ?></button>
</div>
<div class="tiles-js" id="criteria" role="region" aria-label="<?php echo esc_attr( $afoideli_san_l['filters'] ); ?>">
	<div class="filter-main" id="advanced" aria-labelledby="filters" role="group" hidden>
		<?php if ( ! empty( $afoideli_san_offered['maker'] ) ) : ?>
		<fieldset class="ad-fieldset" data-key="maker">
			<legend><?php echo esc_html( $afoideli_san_l['maker'] ); ?></legend>
			<div id="options-maker">
				<div class="tiles-options"></div>
				<p class="ad-caption none" hidden><?php echo esc_html( $afoideli_san_l['no_options'] ); ?></p>
			</div>
		</fieldset>
		<?php endif; ?>
		<?php if ( ! empty( $afoideli_san_offered['set'] ) ) : ?>
		<div class="collection-picker" data-key="set">
			<button type="button" class="ad-field" id="fold-set" aria-expanded="false" aria-controls="options-set"><span class="ad-field__label"><?php echo esc_html( $afoideli_san_l['set'] ); ?></span> <span class="ad-input"><span data-default="<?php echo esc_attr( $afoideli_san_l['all_sets'] ); ?>"><?php echo esc_html( $afoideli_san_l['all_sets'] ); ?></span><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M5 8l5 5 5-5"></path></svg></span></button>
			<div id="options-set" role="group" aria-labelledby="fold-set" hidden>
				<div class="tiles-options"></div>
				<p class="ad-caption none" hidden><?php echo esc_html( $afoideli_san_l['no_options'] ); ?></p>
			</div>
		</div>
		<?php endif; ?>
		<label class="ad-field"><span class="ad-field__label"><?php echo esc_html( $afoideli_san_l['query'] ); ?></span><input id="query" type="search" class="ad-input" autocomplete="off"<?php echo '' !== $afoideli_san_m['example'] ? ' placeholder="' . esc_attr( $afoideli_san_m['example'] ) . '"' : ''; ?>></label>
		<button type="button" class="ad-btn" data-apply><?php echo esc_html( $afoideli_san_l['apply'] ); ?></button>
	</div>
	<?php if ( array() !== $afoideli_san_main ) : ?>
	<div class="filter-extra">
		<?php foreach ( $afoideli_san_main as $afoideli_san_key => $afoideli_san_title ) : ?>
		<div class="inline-group" data-key="<?php echo esc_attr( $afoideli_san_key ); ?>">
			<button type="button" class="facet-toggle" id="fold-<?php echo esc_attr( $afoideli_san_key ); ?>" aria-expanded="false" aria-controls="options-<?php echo esc_attr( $afoideli_san_key ); ?>"><span><?php echo esc_html( $afoideli_san_title ); ?></span><?php
			if ( 'finish' === $afoideli_san_key ) {
				echo '<span class="swatches hint" aria-hidden="true">';
				foreach ( $afoideli_san_m['hint'] as $afoideli_san_src ) {
					afoideli_sanitary_tone( $afoideli_san_src, 32 );
				}
				echo '</span>';
			}
			?><small class="type-caption"></small></button>
			<div id="options-<?php echo esc_attr( $afoideli_san_key ); ?>" role="group" aria-labelledby="fold-<?php echo esc_attr( $afoideli_san_key ); ?>" hidden>
				<?php if ( 'line' === $afoideli_san_key || 'finish' === $afoideli_san_key ) : ?>
				<label class="ad-field"><span class="ad-field__label"><?php echo esc_html( $afoideli_san_l[ 'search_' . $afoideli_san_key ] ); ?></span><input type="search" class="ad-input" autocomplete="off"></label>
				<?php endif; ?>
				<div class="tiles-options"></div>
				<p class="ad-caption none" hidden><?php echo esc_html( $afoideli_san_l['no_options'] ); ?></p>
				<button type="button" class="ad-btn" data-done><?php echo esc_html( $afoideli_san_l['apply'] ); ?></button>
			</div>
		</div>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
</div>
<div class="tiles-active" hidden>
	<div class="ad-chiprow"></div>
	<span class="ad-caption finish-note" hidden><?php echo esc_html( $afoideli_san_l['finish_note'] ); ?></span>
	<button type="button" class="ad-btn" data-clear><?php echo esc_html( $afoideli_san_l['clear'] ); ?></button>
</div>
<p class="ad-sr" id="updates" role="status" aria-atomic="true"></p>
<div id="empty" hidden><p class="type-body-lg"><?php echo esc_html( $afoideli_san_l['empty'] ); ?></p></div>
	<?php
	$afoideli_san_eager = true;
	foreach ( $afoideli_san_m['order'] as $afoideli_san_at => $afoideli_san_view ) :
		$afoideli_san_name = $afoideli_san_names[ $afoideli_san_view ];
		$afoideli_san_list = $afoideli_san_v[ $afoideli_san_view ];
		?>
<section class="tiles-panel" id="<?php echo esc_attr( $afoideli_san_name ); ?>" aria-labelledby="<?php echo esc_attr( $afoideli_san_name ); ?>-heading" data-kind="<?php echo esc_attr( $afoideli_san_view ); ?>" data-total="<?php echo esc_attr( (string) $afoideli_san_list['total'] ); ?>" data-offset="<?php echo esc_attr( (string) $afoideli_san_list['offset'] ); ?>">
	<h2 class="ad-h3" id="<?php echo esc_attr( $afoideli_san_name ); ?>-heading"><?php echo esc_html( $afoideli_san_l[ $afoideli_san_name ] ); ?></h2>
	<div class="ad-grid ad-grid--<?php echo 'collection' === $afoideli_san_view ? 'collections' : 'models'; ?>">
<?php
		// The page's first picture is loaded at once: the first list's, or on a sub-category's page the collections'
		// where no product has one (the approved rule). All's products never take it.
		$afoideli_san_eager = afoideli_sanitary_print_cards( $afoideli_san_list['cards'], $afoideli_san_l, $afoideli_san_eager && ( 0 === $afoideli_san_at || null !== $afoideli_san_sub ) );
?>
	</div>
	<div class="tiles-more"<?php echo '' === $afoideli_san_list['next'] ? ' hidden' : ''; ?>><a class="ad-btn" <?php echo '' !== $afoideli_san_list['next'] ? 'href="' . esc_url( afoideli_url( $afoideli_san_list['next'] ) ) . '"' : 'role="button" tabindex="0"'; ?>><?php echo esc_html( $afoideli_san_l[ 'collection' === $afoideli_san_view ? 'more_c' : 'more_p' ] ); ?></a><span class="ad-caption"><?php echo esc_html( ( $afoideli_san_list['offset'] + count( $afoideli_san_list['cards'] ) ) . ' / ' . $afoideli_san_list['total'] ); ?></span></div>
</section>
	<?php endforeach; ?>
<dialog class="tiles-sheet detail" id="detail" aria-modal="true" aria-labelledby="detail-title">
	<div class="tiles-bar">
		<h2 class="type-h3" id="detail-title"></h2>
		<button type="button" class="ad-iconbtn" data-close aria-label="<?php echo esc_attr( $afoideli_san_l['close'] ); ?>" autofocus><?php echo $afoideli_san_close; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	</div>
	<div class="tiles-scroll" tabindex="0">
		<div class="detail-body"></div>
		<div class="detail-items"></div>
	</div>
	<div class="tiles-actions">
		<a class="ad-btn" data-product><?php echo esc_html( $afoideli_san_l['view_product'] ); ?></a>
		<a class="ad-btn" data-collection><?php echo esc_html( $afoideli_san_l['view_set'] ); ?></a>
	</div>
</dialog>
<template id="choice"><label class="ad-check"><input type="checkbox"><span class="ad-check__text"></span><span class="ad-check__n"></span></label></template>
<template id="sample"><span class="samples"><picture class="tone"><img width="32" height="32" alt="" loading="lazy"></picture></span></template>
<template id="maker"><p class="type-brand-label maker"></p></template>
<template id="pending"><span class="ad-media__msg"><?php echo esc_html( $afoideli_san_l['pending'] ); ?></span></template>
<template id="save"><button type="button" class="ad-savebtn site-savebtn" aria-label="<?php echo esc_attr( $afoideli_san_l['save'] ); ?>" aria-pressed="false"><?php echo $afoideli_san_plus; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button></template>
<?php endif; ?>
</div>
<div class="ad-wrap"><aside class="ad-assist"><?php if ( '' !== $afoideli_san_m['assist']['title'] || '' !== $afoideli_san_m['assist']['body'] ) : ?><div class="ad-stack" style="--ad-stack:8px"><?php if ( '' !== $afoideli_san_m['assist']['title'] ) : ?><h2 class="ad-h3"><?php echo esc_html( $afoideli_san_m['assist']['title'] ); ?></h2><?php endif; ?><?php if ( '' !== $afoideli_san_m['assist']['body'] ) : ?><p class="ad-body-sm ad-measure"><?php echo esc_html( $afoideli_san_m['assist']['body'] ); ?></p><?php endif; ?></div><?php endif; ?><div class="ad-btnrow"><a class="ad-btn ad-btn--secondary" href="<?php echo esc_url( afoideli_url( $afoideli_san_m['assist']['path'] ) ); ?>"><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M3 4.75h14v12.5H3zM3 8.25h14M6.75 2.5v4M13.25 2.5v4"></path></svg><span><?php echo esc_html( $afoideli_san_m['assist']['action'] ); ?></span></a></div></aside></div>
</main>
