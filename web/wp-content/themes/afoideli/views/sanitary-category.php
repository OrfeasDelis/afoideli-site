<?php
/**
 * The main element of the sanitary category page and of each fixture's page (docs/design/pages/SANITARY_CATEGORY.md,
 * "Rooms first", D-222), printed from its model (afoideli_sanitary_model() in inc/sanitary-category.php): the room it
 * opens on, one toolbar (the fixtures; filters, palette and the two views), and the two lists. Every text and number
 * comes from the listing tables, every interface word from afoideli_sanitary_labels().
 *
 * Without script the toolbar is the fixtures' links and both lists stand one under the other, each a bounded batch with
 * a plain link to its next page, …/page/2 and on (D-103, D-107). The script opens the page on one of them. The choices
 * of the filters and of the palette are fetched when they are opened: none is in this HTML.
 *
 * `.listing-bar` and `[data-filter-count]` are read by assets/js/catalogue-listing.js.
 *
 * Expects $afoideli_sanitary, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_san_m       = $afoideli_sanitary;
$afoideli_san_l       = $afoideli_san_m['labels'];
$afoideli_san_offered = $afoideli_san_m['offered'];
$afoideli_san_title   = null === $afoideli_san_m['sub'] ? $afoideli_san_m['name'] : $afoideli_san_m['sub']['name'];
$afoideli_san_names   = array(
	'collection' => array( 'collections', 'photo' ),
	'product'    => array( 'products', 'grid' ),
);
$afoideli_san_groups  = array(
	'line'  => 'type',
	'set'   => 'collection',
	'maker' => 'brand',
);
$afoideli_san_config  = array(
	'listing' => esc_url_raw( $afoideli_san_m['listing']['url'] ),
	'build'   => $afoideli_san_m['listing']['build'],
	'sub'     => $afoideli_san_m['listing']['sub'],
	'lang'    => $afoideli_san_m['lang'],
	'batch'   => $afoideli_san_m['batch'],
	'open'    => 1 < $afoideli_san_m['number'] ? $afoideli_san_m['view'] : $afoideli_san_m['order'][0],
	'media'   => afoideli_family_media_base(),
	'failed'  => $afoideli_san_l['failed'],
	'remove'  => $afoideli_san_l['remove'],
	'pending' => $afoideli_san_l['pending'],
	'words'   => wp_json_encode(
		array(
			'collection' => array( $afoideli_san_l['coll_one'], $afoideli_san_l['coll_other'] ),
			'product'    => array( $afoideli_san_l['products_one'], $afoideli_san_l['products_other'] ),
		),
		JSON_UNESCAPED_UNICODE
	),
);
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- the icons, the samples and the opener are escaped where they are made.
?><main id="main" class="site-main" data-afd="EnquirySiteProvider" data-afd-i="0"><div class="sw sw-category"<?php
foreach ( $afoideli_san_m['empty'] ? array() : $afoideli_san_config as $afoideli_san_key => $afoideli_san_value ) {
	echo ' data-' . $afoideli_san_key . '="' . esc_attr( (string) $afoideli_san_value ) . '"';
}
?>>
<?php if ( $afoideli_san_m['empty'] ) : ?>
<section class="empty-range">
	<h1><?php echo esc_html( $afoideli_san_title ); ?></h1>
	<p><?php echo esc_html( afoideli_sanitary_none( $afoideli_san_m ) ); ?></p>
	<a class="link" href="<?php echo esc_url( afoideli_url( $afoideli_san_m['base'] ) ); ?>"><?php echo esc_html( $afoideli_san_l['back_all'] ); ?></a>
</section>
<?php else : ?>
<script>document.currentScript.parentElement.classList.add("js")</script>
<?php echo afoideli_sanware_opener( $afoideli_san_m['rooms'], $afoideli_san_title, $afoideli_san_m['lang'] ); ?>
<?php if ( array() === $afoideli_san_m['rooms'] ) : ?>
<header class="plain-head"><h1><?php echo esc_html( $afoideli_san_title ); ?></h1></header>
<?php endif; ?>
<div id="browse">
<h2 class="sr"><?php echo esc_html( $afoideli_san_l['catalogue'] ); ?></h2>
<div class="listing-bar"><div class="catalog-bar">
	<nav class="looks" aria-label="<?php echo esc_attr( $afoideli_san_l['kinds'] ); ?>">
	<?php foreach ( $afoideli_san_m['links'] as $afoideli_san_link ) : ?>
		<a href="<?php echo esc_url( afoideli_url( $afoideli_san_link['path'] ) ); ?>"<?php echo $afoideli_san_link['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $afoideli_san_link['label'] ); ?></a>
	<?php endforeach; ?>
	</nav>
	<div class="view">
		<button type="button" id="openfilters" aria-expanded="false" aria-controls="filters"><?php echo afoideli_sanware_icon( 'filter' ); ?><span><?php echo esc_html( $afoideli_san_l['filters'] ); ?></span><small data-filter-count></small></button>
		<?php if ( ! empty( $afoideli_san_offered['finish'] ) ) : ?>
		<button type="button" id="openpalette" aria-expanded="false" aria-controls="palette" aria-label="<?php echo esc_attr( $afoideli_san_l['palette'] ); ?>"><span class="mini"><?php
			foreach ( $afoideli_san_m['mini'] as $afoideli_san_src ) {
				echo afoideli_sanware_dot( $afoideli_san_src, 19 );
			}
		?></span><span><?php echo esc_html( $afoideli_san_l['palette'] ); ?></span></button>
		<?php endif; ?>
		<span class="vline"></span>
		<?php foreach ( array( 'collection', 'product' ) as $afoideli_san_view ) : ?>
		<button type="button" data-view="<?php echo esc_attr( $afoideli_san_view ); ?>" aria-pressed="<?php echo $afoideli_san_config['open'] === $afoideli_san_view ? 'true' : 'false'; ?>"><?php echo afoideli_sanware_icon( $afoideli_san_names[ $afoideli_san_view ][1] ); ?><span><?php echo esc_html( $afoideli_san_l[ $afoideli_san_names[ $afoideli_san_view ][0] ] ); ?></span></button>
		<?php endforeach; ?>
	</div>
</div></div>
<form id="filters" aria-labelledby="openfilters" hidden>
	<div class="options">
		<?php foreach ( $afoideli_san_groups as $afoideli_san_key => $afoideli_san_class ) : ?>
			<?php if ( ! empty( $afoideli_san_offered[ $afoideli_san_key ] ) ) : ?>
		<fieldset class="<?php echo esc_attr( $afoideli_san_class ); ?>" data-group="<?php echo esc_attr( $afoideli_san_key ); ?>"><legend><?php echo esc_html( $afoideli_san_l[ $afoideli_san_key ] ); ?></legend><div></div></fieldset>
			<?php endif; ?>
		<?php endforeach; ?>
		<label class="find"><b><?php echo esc_html( $afoideli_san_l['query'] ); ?></b><input id="query" type="search" maxlength="80" autocomplete="off" enterkeyhint="search"></label>
	</div>
	<div class="toolbar"><button type="reset" class="link"><?php echo esc_html( $afoideli_san_l['clear'] ); ?></button><button type="submit" class="solid"><?php echo esc_html( $afoideli_san_l['show'] ); ?> <span class="total" role="status"></span></button></div>
</form>
<?php if ( ! empty( $afoideli_san_offered['finish'] ) ) : ?>
<div id="palette" class="families" role="group" aria-label="<?php echo esc_attr( $afoideli_san_l['palette'] ); ?>" hidden>
	<div class="p-head"><b><?php echo esc_html( $afoideli_san_l['finish'] ); ?></b><span></span><button type="button" class="link" data-unset hidden><?php echo esc_html( $afoideli_san_l['clear'] ); ?></button></div>
	<div class="palette-options"></div>
</div>
<?php endif; ?>
<div class="applied" hidden><span></span><div></div><button type="button" class="link" data-clear><?php echo esc_html( $afoideli_san_l['clear'] ); ?></button></div>
<p class="sr" id="updates" role="status" aria-atomic="true"></p>
	<?php
	foreach ( $afoideli_san_m['order'] as $afoideli_san_view ) :
		$afoideli_san_name = $afoideli_san_names[ $afoideli_san_view ][0];
		$afoideli_san_list = $afoideli_san_m['views'][ $afoideli_san_view ];
		?>
<section class="list<?php echo $afoideli_san_config['open'] === $afoideli_san_view ? '' : ' second'; ?>" id="<?php echo esc_attr( $afoideli_san_name ); ?>" aria-labelledby="<?php echo esc_attr( $afoideli_san_name ); ?>-heading" data-kind="<?php echo esc_attr( $afoideli_san_view ); ?>" data-total="<?php echo esc_attr( (string) $afoideli_san_list['total'] ); ?>" data-offset="<?php echo esc_attr( (string) $afoideli_san_list['offset'] ); ?>">
	<h2 class="list-name" id="<?php echo esc_attr( $afoideli_san_name ); ?>-heading"><?php echo esc_html( $afoideli_san_l[ $afoideli_san_name ] ); ?></h2>
	<div class="catalog">
<?php afoideli_sanitary_print_shown( $afoideli_san_list['cards'], $afoideli_san_view, $afoideli_san_l ); ?>
	</div>
	<div class="more list-more"<?php echo '' === $afoideli_san_list['next'] ? ' hidden' : ''; ?>><a class="ad-btn"<?php echo '' !== $afoideli_san_list['next'] ? ' href="' . esc_url( afoideli_url( $afoideli_san_list['next'] ) ) . '"' : ' role="button" tabindex="0"'; ?>><?php echo esc_html( $afoideli_san_l[ 'collection' === $afoideli_san_view ? 'more_c' : 'more_p' ] ); ?></a></div>
</section>
	<?php endforeach; ?>
<div id="nothing" hidden><p><?php echo esc_html( $afoideli_san_l['none'] ); ?></p><button type="button" class="link" data-clear><?php echo esc_html( $afoideli_san_l['clear'] ); ?></button></div>
</div>
<?php endif; ?>
</div></main>
<?php // phpcs:enable ?>
