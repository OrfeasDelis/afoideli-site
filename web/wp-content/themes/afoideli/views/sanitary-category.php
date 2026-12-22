<?php
/**
 * The main element of the sanitary category page and of each sub-category's page
 * (docs/design/pages/SANITARY_CATEGORY.md), printed from its model (afoideli_sanitary_model() in
 * inc/sanitary-category.php): the name, the sub-categories, the two views, one row of filters and the cards. Every text
 * comes from the listing tables, every interface word from afoideli_sanitary_labels() or the site's messages. Without
 * script every card of the page is reachable: the first HTML holds a bounded batch of each list (the budgets file's
 * `batch`), and under each list a plain link leads to its next page, …/page/2 and on, which the script turns into
 * «Περισσότερα» (D-103, D-107). Each card is views/sanitary-category-card.php. The filters' choices are fetched when a
 * group is opened: none is in this HTML.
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
$afoideli_san_plus    = '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true"><path d="M10 3.5v13M3.5 10h13"></path></svg>';
$afoideli_san_sub     = $afoideli_san_m['sub'];
$afoideli_san_names   = array(
	'collection' => 'collections',
	'product'    => 'products',
);
$afoideli_san_groups  = array();
foreach ( array( 'line', 'finish', 'maker' ) as $afoideli_san_key ) {
	if ( ! empty( $afoideli_san_offered[ $afoideli_san_key ] ) ) {
		$afoideli_san_groups[ $afoideli_san_key ] = $afoideli_san_l[ $afoideli_san_key ];
	}
}
?><main id="main" class="site-main" data-afd="EnquirySiteProvider" data-afd-i="0"><div class="tiles sanitary ad-wrap" data-remove="<?php echo esc_attr( $afoideli_san_l['remove'] ); ?>" data-columns="<?php echo esc_attr( $afoideli_san_l['columns'] ); ?>" data-failed="<?php echo esc_attr( $afoideli_san_l['failed'] ); ?>" data-listing="<?php echo esc_url( $afoideli_san_m['listing']['url'] ); ?>" data-build="<?php echo esc_attr( (string) $afoideli_san_m['listing']['build'] ); ?>" data-sub="<?php echo esc_attr( $afoideli_san_m['listing']['sub'] ); ?>" data-lang="<?php echo esc_attr( $afoideli_san_m['lang'] ); ?>" data-batch="<?php echo esc_attr( (string) $afoideli_san_m['batch'] ); ?>" data-open="<?php echo esc_attr( 1 < $afoideli_san_m['number'] ? $afoideli_san_m['view'] : $afoideli_san_m['order'][0] ); ?>">
<?php echo afoideli_trail_html( $afoideli_san_m['crumbs'], $afoideli_san_m['lang'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>

<header class="tiles-head">
	<h1 class="type-h1"><?php echo esc_html( null === $afoideli_san_sub ? $afoideli_san_m['name'] : $afoideli_san_sub['name'] ); ?></h1>
</header>
<?php if ( count( $afoideli_san_m['links'] ) > 1 ) : ?>
<nav class="tiles-looks" aria-label="<?php echo esc_attr( $afoideli_san_m['name'] ); ?>">
	<?php foreach ( $afoideli_san_m['links'] as $afoideli_san_link ) : ?>
	<a href="<?php echo esc_url( afoideli_url( $afoideli_san_link['path'] ) ); ?>"<?php echo $afoideli_san_link['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $afoideli_san_link['label'] ); ?></a>
	<?php endforeach; ?>
</nav>
<?php endif; ?>
<?php if ( $afoideli_san_m['empty'] ) : ?>
<section class="empty-range">
	<h2 class="type-h3"><?php echo esc_html( afoideli_sanitary_none( $afoideli_san_m ) ); ?></h2>
	<a class="ad-btn" href="<?php echo esc_url( afoideli_url( $afoideli_san_m['base'] ) ); ?>"><?php echo esc_html( $afoideli_san_l['back_all'] ); ?></a>
</section>
<?php else : ?>
<div class="listing-bar">
<div class="tiles-tools tiles-js">
	<div class="tiles-tabs" role="tablist" aria-label="<?php echo esc_attr( $afoideli_san_l['views'] ); ?>">
	<?php foreach ( $afoideli_san_m['order'] as $afoideli_san_at => $afoideli_san_view ) : ?>
		<button type="button" id="by-<?php echo esc_attr( $afoideli_san_names[ $afoideli_san_view ] ); ?>" role="tab" aria-selected="<?php echo 0 === $afoideli_san_at ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $afoideli_san_names[ $afoideli_san_view ] ); ?>" tabindex="<?php echo 0 === $afoideli_san_at ? '0' : '-1'; ?>"><?php echo esc_html( $afoideli_san_l[ $afoideli_san_names[ $afoideli_san_view ] ] ); ?></button>
	<?php endforeach; ?>
	</div>
	<div class="tiles-sizes" role="group" aria-label="<?php echo esc_attr( $afoideli_san_l['card_size'] ); ?>">
		<button type="button" aria-label="<?php echo esc_attr( $afoideli_san_l['larger'] ); ?>"></button>
		<button type="button" aria-label="<?php echo esc_attr( $afoideli_san_l['smaller'] ); ?>"></button>
		<span class="ad-sr" role="status"></span>
	</div>
</div>
<div class="tiles-active" hidden>
	<div class="ad-chiprow"></div>
	<button type="button" class="ad-btn" data-clear><?php echo esc_html( $afoideli_san_l['clear'] ); ?></button>
</div>
</div>
<div class="tiles-js filter-row" id="criteria" role="group" aria-label="<?php echo esc_attr( $afoideli_san_l['filters'] ); ?>">
	<?php foreach ( $afoideli_san_groups as $afoideli_san_key => $afoideli_san_title ) : ?>
	<div class="inline-group" data-key="<?php echo esc_attr( $afoideli_san_key ); ?>">
		<button type="button" class="facet-toggle" id="fold-<?php echo esc_attr( $afoideli_san_key ); ?>" aria-expanded="false" aria-controls="options-<?php echo esc_attr( $afoideli_san_key ); ?>"><?php echo esc_html( $afoideli_san_title ); ?></button>
		<div id="options-<?php echo esc_attr( $afoideli_san_key ); ?>" role="group" aria-labelledby="fold-<?php echo esc_attr( $afoideli_san_key ); ?>" hidden>
			<div class="tiles-options"></div>
			<p class="none" hidden><?php echo esc_html( $afoideli_san_l['no_options'] ); ?></p>
		</div>
	</div>
	<?php endforeach; ?>
	<input id="query" type="search" autocomplete="off" aria-label="<?php echo esc_attr( $afoideli_san_l['query'] ); ?>" placeholder="<?php echo esc_attr( $afoideli_san_l['query'] ); ?>">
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
	<div class="tiles-more"<?php echo '' === $afoideli_san_list['next'] ? ' hidden' : ''; ?>><a class="ad-btn" <?php echo '' !== $afoideli_san_list['next'] ? 'href="' . esc_url( afoideli_url( $afoideli_san_list['next'] ) ) . '"' : 'role="button" tabindex="0"'; ?>><?php echo esc_html( $afoideli_san_l[ 'collection' === $afoideli_san_view ? 'more_c' : 'more_p' ] ); ?></a><span class="ad-caption"></span></div>
</section>
	<?php endforeach; ?>
<template id="choice"><label class="ad-check"><input type="checkbox"><span class="ad-check__text"></span></label></template>
<template id="sample"><span class="ad-dot" aria-hidden="true"></span></template>
<template id="save"><button type="button" class="ad-savebtn site-savebtn" aria-label="<?php echo esc_attr( $afoideli_san_l['save'] ); ?>" aria-pressed="false"><?php echo $afoideli_san_plus; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button></template>
<?php endif; ?>
</div>
<div class="ad-wrap"><?php echo afoideli_family_assist_html( $afoideli_san_m['assist'] ); ?></div>
</main>
