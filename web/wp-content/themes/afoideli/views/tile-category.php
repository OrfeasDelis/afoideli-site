<?php
/**
 * The main element of the tiles category page and of each look's page, v2 (docs/design/pages/TILE_CATEGORY.md,
 * "v2 (D-185)"), printed from its model (afoideli_tiles_model() in inc/tile-category.php). The structure, class names
 * and data attributes are those of the approved proposal (docs/design/proposals/tile-category/), so that its script
 * ports without changing this markup; every text and number comes from the listing tables, every interface word from
 * afoideli_tiles_labels().
 *
 * Without script the page is complete: the looks, the views, the filters and their chooser, the query, the paging and
 * every card are links and GET forms the server answers (D-185, 2).
 *
 * Expects $afoideli_tiles, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_tiles_m = $afoideli_tiles;
$afoideli_tiles_l = $afoideli_tiles_m['labels'];
$afoideli_tiles_s = $afoideli_tiles_m['state'];
$afoideli_tiles_v = $afoideli_tiles_m['views'];

/**
 * One of the proposal's icons.
 *
 * @param string $path The SVG path.
 * @return string
 */
$afoideli_tiles_svg = static function ( $path ) {
	return '<svg class="ad-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="' . esc_attr( $path ) . '"/></svg>';
};
$afoideli_tiles_next  = $afoideli_tiles_svg( 'M4 12h16m-7-7 7 7-7 7' );
$afoideli_tiles_go    = $afoideli_tiles_svg( 'M5 19 19 5M6 5h13v13' );
$afoideli_tiles_close = $afoideli_tiles_svg( 'm5 5 14 14m0-14L5 19' );
$afoideli_tiles_down  = $afoideli_tiles_svg( 'm5 9 7 7 7-7' );

/**
 * Hidden fields for a form that keeps some of the selection.
 *
 * @param string $query A query without "?".
 * @return string
 */
$afoideli_tiles_hidden = static function ( $query ) {
	$html = '';
	foreach ( '' === $query ? array() : explode( '&', $query ) as $pair ) {
		$parts = explode( '=', $pair, 2 );
		$html .= '<input type="hidden" name="' . esc_attr( rawurldecode( $parts[0] ) ) . '" value="' . esc_attr( rawurldecode( $parts[1] ?? '' ) ) . '">';
	}
	return $html;
};
$afoideli_tiles_url = static function ( $path, $query = '', $hash = '' ) {
	return esc_url( afoideli_url( afoideli_tiles_at( $path, $query, $hash ) ) );
};
$afoideli_tiles_path   = $afoideli_tiles_m['path'];
$afoideli_tiles_choose = static function ( $facet ) use ( $afoideli_tiles_s, $afoideli_tiles_url, $afoideli_tiles_path ) {
	return $afoideli_tiles_url( $afoideli_tiles_path, afoideli_tiles_query( $afoideli_tiles_s, array( 'choose' => $facet ) ), '#filters' );
};
$afoideli_tiles_kinds = array(
	'collection' => 'collections',
	'product'    => 'products',
);
$afoideli_tiles_later = $afoideli_tiles_m['number'] > 1;
$afoideli_tiles_help  = null === $afoideli_tiles_m['look'] && $afoideli_tiles_m['scope']['product'] > 0;
?><main id="main" class="site-main td" data-view="<?php echo esc_attr( $afoideli_tiles_kinds[ $afoideli_tiles_m['active'] ] ); ?>" data-columns="<?php echo esc_attr( $afoideli_tiles_l['columns'] ); ?>" data-added="<?php echo esc_attr( $afoideli_tiles_l['added'] ); ?>" data-full="<?php echo esc_attr( $afoideli_tiles_l['full'] ); ?>" data-save="<?php echo esc_attr( $afoideli_tiles_l['save'] ); ?>" data-afd="EnquirySiteProvider" data-afd-i="0">
<div class="td-in">
	<div class="td-top"><nav class="td-trail type-body-sm" aria-label="<?php echo esc_attr( $afoideli_tiles_m['trail'] ); ?>">
		<a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_m['home']['path'] ) ); ?>"><?php echo esc_html( $afoideli_tiles_m['home']['label'] ); ?></a> <span aria-hidden="true">/</span>
		<?php if ( null !== $afoideli_tiles_m['look'] ) : ?><a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_m['base'] ) ); ?>"><?php echo esc_html( $afoideli_tiles_m['name'] ); ?></a> <span aria-hidden="true">/</span><?php endif; ?><span aria-current="page"><?php echo esc_html( null === $afoideli_tiles_m['look'] ? $afoideli_tiles_m['name'] : $afoideli_tiles_m['look']['name'] ); ?></span>
	</nav>
		<button hidden class="td-expand type-body-sm" type="button" aria-controls="looks" aria-expanded="false"><?php echo esc_html( $afoideli_tiles_l['all_looks'] ); ?> <?php echo $afoideli_tiles_down; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup. ?></button>
	</div>
	<div class="td-intro">
		<h1 class="type-h1"><?php echo esc_html( $afoideli_tiles_m['name'] ); ?><?php if ( null !== $afoideli_tiles_m['look'] ) : ?> <span><?php echo esc_html( $afoideli_tiles_m['look']['name'] ); ?></span><?php endif; ?></h1>
		<p class="td-totals ad-sr"><?php echo esc_html( afoideli_tiles_scope_sentence( $afoideli_tiles_m ) ); ?></p>
		<?php if ( $afoideli_tiles_help ) : ?><p id="td-help" class="ad-sr"><?php echo esc_html( $afoideli_tiles_l['views_help'] ); ?></p><?php endif; ?>
		<form class="td-query" action="<?php echo $afoideli_tiles_url( $afoideli_tiles_path, '', '#results' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by esc_url. ?>" method="get" role="search" aria-label="<?php echo esc_attr( $afoideli_tiles_m['name'] ); ?>">
			<label><?php echo $afoideli_tiles_svg( 'M20 20l-5-5M17 10a7 7 0 1 1-14 0 7 7 0 1 1 14 0' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup. ?><span><?php echo esc_html( $afoideli_tiles_l['query'] ); ?></span><input type="search" name="q" maxlength="120" value="<?php echo esc_attr( $afoideli_tiles_s['q'] ); ?>" placeholder=" " autocomplete="off"></label>
			<?php echo $afoideli_tiles_hidden( afoideli_tiles_query( $afoideli_tiles_s, array(), array( 'q' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?><button aria-label="<?php echo esc_attr( $afoideli_tiles_l['search'] ); ?>"><?php echo $afoideli_tiles_next; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup. ?></button>
		</form>
	</div>
	<nav class="td-looks" id="looks" aria-label="<?php echo esc_attr( $afoideli_tiles_l['looks'] ); ?>">
		<?php foreach ( $afoideli_tiles_m['looks'] as $afoideli_tiles_look ) : ?>
		<a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_look['path'] ) ); ?>" data-look="<?php echo esc_attr( '' === $afoideli_tiles_look['id'] ? 'all' : $afoideli_tiles_look['id'] ); ?>"<?php echo $afoideli_tiles_look['current'] ? ' aria-current="page"' : ''; ?>><span class="td-name"><?php echo esc_html( $afoideli_tiles_look['label'] ); ?></span><span class="ad-sr">, <?php echo esc_html( afoideli_family_count( $afoideli_tiles_l, 'coll', $afoideli_tiles_look['count'] ) ); ?></span></a>
		<?php endforeach; ?>
	</nav>
	<div class="td-results" id="results">
		<div class="td-bar">
			<nav class="td-views"<?php echo $afoideli_tiles_help ? ' aria-describedby="td-help"' : ''; ?> aria-label="<?php echo esc_attr( $afoideli_tiles_l['views'] ); ?>">
				<?php foreach ( $afoideli_tiles_kinds as $afoideli_tiles_kind => $afoideli_tiles_id ) : ?>
					<?php
					if ( 'product' === $afoideli_tiles_kind && 0 === $afoideli_tiles_m['scope']['product'] ) {
						continue;
					}
					$afoideli_tiles_to = afoideli_tiles_query( $afoideli_tiles_s, 'product' === $afoideli_tiles_kind ? array( 'view' => 'products' ) : array(), array( 'view' ) );
					?>
				<a data-kind="<?php echo esc_attr( $afoideli_tiles_id ); ?>" href="<?php echo $afoideli_tiles_later ? $afoideli_tiles_url( $afoideli_tiles_path, $afoideli_tiles_to, '#results' ) : '#' . esc_attr( $afoideli_tiles_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by esc_url. ?>"><?php echo esc_html( $afoideli_tiles_l[ $afoideli_tiles_id ] ); ?></a>
				<?php endforeach; ?>
			</nav>
			<?php if ( array() !== $afoideli_tiles_m['offered'] ) : ?>
			<nav class="td-tools" aria-label="<?php echo esc_attr( $afoideli_tiles_l['filters'] ); ?>">
				<?php foreach ( $afoideli_tiles_m['offered'] as $afoideli_tiles_facet ) : ?>
				<a data-options class="td-short" href="<?php echo $afoideli_tiles_choose( $afoideli_tiles_facet ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by esc_url. ?>"><?php echo esc_html( $afoideli_tiles_l[ $afoideli_tiles_facet ] ); ?> <?php echo $afoideli_tiles_down; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup. ?></a>
				<?php endforeach; ?>
				<a data-options class="td-filter" href="<?php echo $afoideli_tiles_choose( $afoideli_tiles_m['offered'][0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by esc_url. ?>"><?php echo $afoideli_tiles_svg( 'M2 7h5m5 0h10M2 17h10m5 0h5M7 4h5v6H7zm5 10h5v6h-5z' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup. ?><?php echo esc_html( $afoideli_tiles_l['filters'] . ( $afoideli_tiles_s['applied'] > 0 ? ' (' . $afoideli_tiles_s['applied'] . ')' : '' ) ); ?></a>
			</nav>
			<?php endif; ?>
			<div class="td-density" hidden><button type="button" aria-label="<?php echo esc_attr( $afoideli_tiles_l['larger'] ); ?>"><?php echo $afoideli_tiles_svg( 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup. ?></button><button type="button" aria-label="<?php echo esc_attr( $afoideli_tiles_l['smaller'] ); ?>"><?php echo $afoideli_tiles_svg( 'M2 2h4v4H2zm8 0h4v4h-4zm8 0h4v4h-4zM2 10h4v4H2zm8 0h4v4h-4zm8 0h4v4h-4zM2 18h4v4H2zm8 0h4v4h-4zm8 0h4v4h-4z' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup. ?></button></div>
		</div>
		<div id="filters"><?php
		$afoideli_tiles_c = $afoideli_tiles_m['chooser'];
		if ( null !== $afoideli_tiles_c ) :
			$afoideli_tiles_f    = $afoideli_tiles_c['facet'];
			$afoideli_tiles_find = afoideli_tiles_query( $afoideli_tiles_s, array( 'choose' => $afoideli_tiles_f ) );
			// The choices of this group shown here are the form's checkboxes: the hidden fields keep every other choice.
			$afoideli_tiles_skip = array();
			foreach ( $afoideli_tiles_c['choices'] as $afoideli_tiles_choice ) {
				$afoideli_tiles_skip[] = $afoideli_tiles_f . '=' . $afoideli_tiles_choice['text'];
			}
			$afoideli_tiles_kept = afoideli_tiles_query( $afoideli_tiles_s, array(), $afoideli_tiles_skip );
			$afoideli_tiles_page = static function ( $skip, $text ) use ( $afoideli_tiles_find, $afoideli_tiles_c, $afoideli_tiles_url, $afoideli_tiles_path ) {
				$query = $afoideli_tiles_find . ( '' !== $afoideli_tiles_c['find'] ? '&find=' . rawurlencode( $afoideli_tiles_c['find'] ) : '' ) . '&offset=' . $skip;
				return '<a data-options href="' . $afoideli_tiles_url( $afoideli_tiles_path, $query, '#filters' ) . '">' . esc_html( $text ) . '</a>';
			};
			?><section class="td-chooser" aria-labelledby="filter-name">
			<div class="td-head"><h2 class="type-h3" id="filter-name"><?php echo esc_html( $afoideli_tiles_l['filters'] ); ?></h2>
			<a data-dismiss aria-label="<?php echo esc_attr( $afoideli_tiles_l['close'] ); ?>" href="<?php echo $afoideli_tiles_url( $afoideli_tiles_path, afoideli_tiles_query( $afoideli_tiles_s ), '#results' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by esc_url. ?>"><?php echo $afoideli_tiles_close; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup. ?></a></div>
			<nav class="td-groups" aria-label="<?php echo esc_attr( $afoideli_tiles_l['filters'] ); ?>"><?php foreach ( $afoideli_tiles_m['offered'] as $afoideli_tiles_facet ) : ?><a data-options href="<?php echo $afoideli_tiles_choose( $afoideli_tiles_facet ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by esc_url. ?>"<?php echo $afoideli_tiles_facet === $afoideli_tiles_f ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $afoideli_tiles_l[ $afoideli_tiles_facet ] . ( ! empty( $afoideli_tiles_s['words'][ $afoideli_tiles_facet ] ) ? ' (' . count( $afoideli_tiles_s['words'][ $afoideli_tiles_facet ] ) . ')' : '' ) ); ?></a><?php endforeach; ?></nav>
			<?php if ( 'maker' !== $afoideli_tiles_f ) : ?>
			<form class="td-find" method="get" action="<?php echo $afoideli_tiles_url( $afoideli_tiles_path, '', '#filters' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by esc_url. ?>"><?php echo $afoideli_tiles_hidden( $afoideli_tiles_find ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
				<label><span><?php echo esc_html( $afoideli_tiles_l['search_options'] ); ?></span><input name="find" type="search" autocomplete="off" value="<?php echo esc_attr( $afoideli_tiles_c['find'] ); ?>" maxlength="80"></label>
				<button aria-label="<?php echo esc_attr( $afoideli_tiles_l['search_options'] ); ?>"><?php echo $afoideli_tiles_next; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup. ?></button></form>
			<?php endif; ?>
			<form class="td-options" action="<?php echo $afoideli_tiles_url( $afoideli_tiles_path, '', '#results' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by esc_url. ?>" method="get">
				<?php echo $afoideli_tiles_hidden( $afoideli_tiles_kept ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?><fieldset><legend class="ad-sr"><?php echo esc_html( $afoideli_tiles_l[ $afoideli_tiles_f ] ); ?></legend>
				<div class="td-checks"><?php if ( array() === $afoideli_tiles_c['choices'] ) : ?><?php echo esc_html( $afoideli_tiles_l['no_options'] ); ?><?php endif; ?><?php foreach ( $afoideli_tiles_c['choices'] as $afoideli_tiles_choice ) : ?><label class="type-body-sm"><input type="checkbox" name="<?php echo esc_attr( $afoideli_tiles_f ); ?>" value="<?php echo esc_attr( $afoideli_tiles_choice['text'] ); ?>"<?php echo $afoideli_tiles_choice['checked'] ? ' checked' : ''; ?>><?php if ( '' !== $afoideli_tiles_choice['sample'] ) : ?><img src="<?php echo esc_url( afoideli_picture_has_widths( wp_parse_url( $afoideli_tiles_choice['sample'], PHP_URL_PATH ) ) ? afoideli_picture_width_address( $afoideli_tiles_choice['sample'], 320 ) : $afoideli_tiles_choice['sample'] ); ?>" width="320" height="320" alt="" loading="lazy" decoding="async"><?php endif; ?><span><?php echo esc_html( $afoideli_tiles_choice['text'] ); ?></span><span class="type-caption"><?php echo esc_html( (string) $afoideli_tiles_choice['n'] ); ?></span></label>
				<?php endforeach; ?></div></fieldset>
				<div class="td-boundary type-body-sm"><?php
				if ( $afoideli_tiles_c['offset'] > 0 ) {
					echo $afoideli_tiles_page( max( 0, $afoideli_tiles_c['offset'] - AFOIDELI_TILES_OPTIONS ), $afoideli_tiles_l['previous'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
				}
				if ( $afoideli_tiles_c['offset'] + AFOIDELI_TILES_OPTIONS < $afoideli_tiles_c['total'] ) {
					echo $afoideli_tiles_page( $afoideli_tiles_c['offset'] + AFOIDELI_TILES_OPTIONS, $afoideli_tiles_l['more_options'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
				}
				?></div>
				<div class="td-confirm"><a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_m['clean'] ) ); ?>"><?php echo esc_html( $afoideli_tiles_l['clear'] ); ?></a><output class="type-body-sm" aria-live="polite"><?php echo esc_html( $afoideli_tiles_m['status'] ); ?></output><button type="submit"><?php echo esc_html( $afoideli_tiles_l['apply'] ); ?> <?php echo $afoideli_tiles_next; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup. ?></button></div>
			</form></section><?php endif; ?></div>
		<?php if ( $afoideli_tiles_m['filtered'] ) : ?>
		<div class="td-tags type-body-sm">
			<span role="status"><?php echo esc_html( $afoideli_tiles_m['status'] ); ?></span>
			<?php foreach ( $afoideli_tiles_m['applied'] as $afoideli_tiles_a ) : ?><a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_a['path'] ) ); ?>" aria-label="<?php echo esc_attr( $afoideli_tiles_l['remove'] . ' · ' . $afoideli_tiles_a['text'] ); ?>"><?php echo esc_html( $afoideli_tiles_a['text'] ); ?> <?php echo $afoideli_tiles_close; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup. ?></a><?php endforeach; ?>
			<a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_m['clean'] ) ); ?>"><?php echo esc_html( $afoideli_tiles_l['clear'] ); ?></a></div>
		<?php endif; ?>
		<span id="totals" hidden><?php echo esc_html( $afoideli_tiles_m['status'] ); ?></span>
		<p role="status" class="ad-sr" id="announce"></p>
		<p class="td-error" role="alert" hidden><?php echo esc_html( $afoideli_tiles_l['failed'] ); ?> <a href="<?php echo $afoideli_tiles_url( $afoideli_tiles_path, afoideli_tiles_query( $afoideli_tiles_s ), '#results' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by esc_url. ?>"><?php echo esc_html( $afoideli_tiles_l['retry'] ); ?></a></p>
		<?php foreach ( $afoideli_tiles_v as $afoideli_tiles_kind => $afoideli_tiles_list ) : ?>
			<?php
			$afoideli_tiles_id    = $afoideli_tiles_kinds[ $afoideli_tiles_kind ];
			$afoideli_tiles_other = 'collection' === $afoideli_tiles_kind ? 'product' : 'collection';
			$afoideli_tiles_end   = $afoideli_tiles_list['offset'] + count( $afoideli_tiles_list['cards'] );
			?>
		<section id="<?php echo esc_attr( $afoideli_tiles_id ); ?>" class="td-set" aria-labelledby="<?php echo esc_attr( $afoideli_tiles_id ); ?>-title" data-count="<?php echo esc_attr( (string) $afoideli_tiles_list['total'] ); ?>" data-total="<?php echo esc_attr( (string) $afoideli_tiles_m['scope'][ $afoideli_tiles_kind ] ); ?>">
			<h2 id="<?php echo esc_attr( $afoideli_tiles_id ); ?>-title" class="type-h3"><?php echo esc_html( $afoideli_tiles_l[ $afoideli_tiles_id ] ); ?></h2>
			<?php if ( $afoideli_tiles_list['total'] > 0 ) : ?>
			<div class="td-grid">
<?php afoideli_tiles_print_cards( $afoideli_tiles_list['cards'], $afoideli_tiles_l, $afoideli_tiles_kind === $afoideli_tiles_m['active'] ); ?>
			</div>
			<?php else : ?>
				<?php $afoideli_tiles_there = (int) ( $afoideli_tiles_s['totals'][ $afoideli_tiles_other ] ?? 0 ); ?>
			<p class="td-empty"><?php echo esc_html( $afoideli_tiles_l['empty'] ); ?> <?php if ( $afoideli_tiles_there > 0 && isset( $afoideli_tiles_v[ $afoideli_tiles_other ] ) ) : ?><a href="#<?php echo esc_attr( $afoideli_tiles_kinds[ $afoideli_tiles_other ] ); ?>"><?php echo esc_html( $afoideli_tiles_l[ $afoideli_tiles_kinds[ $afoideli_tiles_other ] ] . ' (' . $afoideli_tiles_there . ')' ); ?></a><?php else : ?><a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_path ) ); ?>"><?php echo esc_html( $afoideli_tiles_l['clear'] ); ?></a><?php endif; ?></p>
			<?php endif; ?>
			<div class="td-page"><?php if ( '' !== $afoideli_tiles_list['next'] ) : ?><a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_list['next'] ) ); ?>"><?php echo esc_html( $afoideli_tiles_l[ 'collection' === $afoideli_tiles_kind ? 'more_c' : 'more_p' ] ); ?> <?php echo $afoideli_tiles_svg( 'M12 3v18m-7-7 7 7 7-7' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup. ?></a><?php endif; ?>
				<?php if ( $afoideli_tiles_list['total'] > $afoideli_tiles_m['batch'] ) : ?><span class="type-body-sm"><?php echo esc_html( $afoideli_tiles_end . ' ' . $afoideli_tiles_l['of'] . ' ' . $afoideli_tiles_list['total'] ); ?></span><?php endif; ?></div>
		</section>
		<?php endforeach; ?>
	</div>
	<section class="td-makers" id="makers">
		<h2 class="type-h3"><?php echo esc_html( $afoideli_tiles_l['brands'] ); ?></h2>
		<div><?php foreach ( $afoideli_tiles_m['makers'] as $afoideli_tiles_maker ) : ?><?php if ( '' !== $afoideli_tiles_maker['path'] ) : ?><a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_maker['path'] ) ); ?>"><?php echo esc_html( $afoideli_tiles_maker['name'] ); ?> <?php echo $afoideli_tiles_go; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup. ?></a>
		<?php endif; ?><?php endforeach; ?></div>
	</section>
</div>
<div class="ad-wrap"><?php echo afoideli_family_assist_html( $afoideli_tiles_m['assist'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div>
<?php if ( $afoideli_tiles_m['scope']['product'] > 0 ) : ?>
<dialog id="boards" aria-modal="true" aria-labelledby="board-title">
	<div class="td-head"><h2 class="type-h3" id="board-title"><?php echo esc_html( $afoideli_tiles_l['board'] ); ?></h2><form method="dialog"><button aria-label="<?php echo esc_attr( $afoideli_tiles_l['close'] ); ?>"><?php echo $afoideli_tiles_close; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup. ?></button></form></div>
	<figure><figcaption></figcaption></figure>
	<p class="td-reference type-body-sm" hidden></p>
	<div class="td-pair" hidden><button data-board="0"><?php echo esc_html( $afoideli_tiles_l['board_a'] ); ?></button><button data-board="1"><?php echo esc_html( $afoideli_tiles_l['board_b'] ); ?></button></div>
	<p role="status" class="type-body-sm"></p><a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_m['boards'] ) ); ?>">Moodboards <?php echo $afoideli_tiles_go; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup. ?></a>
</dialog>
<?php endif; ?>
</main>
