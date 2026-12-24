<?php
/**
 * The main element of the tiles category page and of each look's page (docs/design/pages/TILE_CATEGORY.md, "Rooms first
 * (D-221)"), printed from its model (afoideli_tiles_model() in inc/tile-category.php): the opener, the line of looks with
 * the filters and the two views, the filters when asked, the collections, the makers and the band. Every text and number
 * comes from the listing tables, every interface word from afoideli_tiles_labels(). The cards, the grid and the makers
 * keep the class names of the shared part of assets/css/tile-category.css (`td-`); what is this page's alone is `tl-`.
 *
 * Without script the page is complete: one room as a plain linked photograph, and the looks, the filters, the views,
 * the paging and every card are links and a GET form the server answers (D-185, 2).
 *
 * Expects $afoideli_tiles, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_tiles_m    = $afoideli_tiles;
$afoideli_tiles_l    = $afoideli_tiles_m['labels'];
$afoideli_tiles_s    = $afoideli_tiles_m['state'];
$afoideli_tiles_v    = $afoideli_tiles_m['shown'];
$afoideli_tiles_c    = $afoideli_tiles_m['chooser'];
$afoideli_tiles_deck = $afoideli_tiles_m['deck'];
$afoideli_tiles_path = $afoideli_tiles_m['path'];

/**
 * An icon of the page.
 *
 * @param string $path The SVG path.
 * @return string
 */
$afoideli_tiles_svg = static function ( $path ) {
	return '<svg class="ad-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . esc_attr( $path ) . '"/></svg>';
};
$afoideli_tiles_go    = $afoideli_tiles_svg( 'M5 19 19 5M6 5h13v13' );
$afoideli_tiles_close = $afoideli_tiles_svg( 'm5 5 14 14m0-14L5 19' );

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
$afoideli_tiles_h1  = static function ( $class ) use ( $afoideli_tiles_m ) {
	return '<h1 class="' . $class . '">' . esc_html( $afoideli_tiles_m['name'] ) . ( null !== $afoideli_tiles_m['look'] ? ' <span>' . esc_html( $afoideli_tiles_m['look']['name'] ) . '</span>' : '' ) . '</h1>';
};
$afoideli_tiles_scope = '<p class="td-totals ad-sr">' . esc_html( afoideli_tiles_scope_sentence( $afoideli_tiles_m ) ) . '</p>';
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- the closures above escape what they print; the icons are fixed markup.
?><main id="main" class="site-main td tl" data-afd="EnquirySiteProvider" data-afd-i="0">
<?php if ( array() !== $afoideli_tiles_deck ) : ?>
<section class="tl-opener" aria-label="<?php echo esc_attr( $afoideli_tiles_l['rooms'] ); ?>" data-sizes="<?php echo esc_attr( afoideli_tiles_room_sizes() ); ?>" data-failed="<?php echo esc_attr( $afoideli_tiles_l['room_failed'] ); ?>" data-of="<?php echo esc_attr( $afoideli_tiles_l['of'] ); ?>">
	<?php echo $afoideli_tiles_h1( 'tl-title' ) . $afoideli_tiles_scope; ?>

	<noscript><?php $afoideli_tiles_room = $afoideli_tiles_deck[0]; ?><a class="tl-room" data-current href="<?php echo esc_url( $afoideli_tiles_room['href'] ); ?>"><img src="<?php echo esc_url( $afoideli_tiles_room['src'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_tiles_room['src'], $afoideli_tiles_room['width'], afoideli_tiles_room_sizes(), false ); ?> width="<?php echo esc_attr( (string) $afoideli_tiles_room['width'] ); ?>" height="<?php echo esc_attr( (string) $afoideli_tiles_room['height'] ); ?>" alt="<?php echo esc_attr( $afoideli_tiles_room['alt'] ); ?>" fetchpriority="high"<?php echo '' !== $afoideli_tiles_room['at'] ? ' style="object-position:' . esc_attr( $afoideli_tiles_room['at'] ) . '"' : ''; ?>><span class="tl-credit"><b><?php echo esc_html( $afoideli_tiles_room['name'] ); ?></b> <i aria-hidden="true"></i><span><?php echo esc_html( $afoideli_tiles_room['maker'] ); ?></span></span></a><style>.ad-page .header.fh.header--over{position:absolute}</style></noscript>
	<div class="tl-steps" hidden><span class="tl-count" aria-hidden="true"><span class="tl-at">01</span><span class="tl-track"><i></i></span><span class="tl-all">01</span></span><button type="button" data-move="-1" aria-label="<?php echo esc_attr( $afoideli_tiles_l['room_prev'] ); ?>"><?php echo $afoideli_tiles_svg( 'm15 5-7 7 7 7' ); ?></button><button type="button" data-move="1" aria-label="<?php echo esc_attr( $afoideli_tiles_l['room_next'] ); ?>"><?php echo $afoideli_tiles_svg( 'm9 5 7 7-7 7' ); ?></button></div>
	<p class="ad-sr" role="status"></p>
	<script type="application/json"><?php echo wp_json_encode( $afoideli_tiles_deck, AFOIDELI_JSON_FLAGS ); ?></script>
	<script><?php echo afoideli_tiles_draw_script(); ?></script>
</section>
<?php endif; ?>
<div class="td-in">
<?php if ( array() === $afoideli_tiles_deck ) : ?>
	<div class="td-top"><nav class="td-trail type-body-sm" aria-label="<?php echo esc_attr( $afoideli_tiles_m['trail'] ); ?>">
		<a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_m['home']['path'] ) ); ?>"><?php echo esc_html( $afoideli_tiles_m['home']['label'] ); ?></a> <span aria-hidden="true">/</span>
		<?php if ( null !== $afoideli_tiles_m['look'] ) : ?><a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_m['base'] ) ); ?>"><?php echo esc_html( $afoideli_tiles_m['name'] ); ?></a> <span aria-hidden="true">/</span><?php endif; ?><span aria-current="page"><?php echo esc_html( null === $afoideli_tiles_m['look'] ? $afoideli_tiles_m['name'] : $afoideli_tiles_m['look']['name'] ); ?></span>
	</nav></div>
	<div class="td-intro"><?php echo $afoideli_tiles_h1( 'type-h1' ) . $afoideli_tiles_scope; ?></div>
<?php endif; ?>
	<section id="browse" class="tl-browse" aria-labelledby="collections-title">
		<h2 id="collections-title" class="ad-sr"><?php echo esc_html( $afoideli_tiles_l['collections'] ); ?></h2>
		<div class="tl-bar">
			<div class="tl-line"><nav class="tl-looks" id="looks" aria-label="<?php echo esc_attr( $afoideli_tiles_l['looks'] ); ?>">
				<?php foreach ( $afoideli_tiles_m['looks'] as $afoideli_tiles_look ) : ?>
				<a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_look['path'] ) ); ?>" data-look="<?php echo esc_attr( '' === $afoideli_tiles_look['id'] ? 'all' : $afoideli_tiles_look['id'] ); ?>"<?php echo $afoideli_tiles_look['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $afoideli_tiles_look['label'] ); ?><span class="ad-sr">, <?php echo esc_html( afoideli_family_count( $afoideli_tiles_l, 'coll', $afoideli_tiles_look['count'] ) ); ?></span></a>
				<?php endforeach; ?>
			</nav>
			<button hidden class="tl-expand" type="button" aria-controls="looks" aria-expanded="false" aria-label="<?php echo esc_attr( $afoideli_tiles_l['all_looks'] ); ?>"><?php echo $afoideli_tiles_svg( 'm5 9 7 7 7-7' ); ?></button></div>
			<div class="tl-tools" id="tools">
				<?php if ( array() !== $afoideli_tiles_m['offered'] ) : ?><a class="tl-filter" data-options href="<?php echo $afoideli_tiles_url( $afoideli_tiles_path, afoideli_tiles_query( $afoideli_tiles_s, array() === $afoideli_tiles_c ? array( 'choose' => $afoideli_tiles_m['offered'][0] ) : array() ), array() === $afoideli_tiles_c ? '#filters' : '#browse' ); ?>"<?php echo array() !== $afoideli_tiles_c ? ' aria-expanded="true"' : ''; ?>><?php echo $afoideli_tiles_svg( 'M2 7h3m5 0h12M2 17h12m5 0h3M10 7a2.5 2.5 0 1 1-5 0 2.5 2.5 0 1 1 5 0M19 17a2.5 2.5 0 1 1-5 0 2.5 2.5 0 1 1 5 0' ); ?><?php echo esc_html( $afoideli_tiles_l['filters'] . ( $afoideli_tiles_s['applied'] > 0 ? ' (' . $afoideli_tiles_s['applied'] . ')' : '' ) ); ?></a><?php endif; ?>
				<nav class="tl-views" aria-label="<?php echo esc_attr( $afoideli_tiles_l['views'] ); ?>"><?php foreach ( $afoideli_tiles_m['views'] as $afoideli_tiles_name => $afoideli_tiles_view ) : ?><a data-swap data-view="<?php echo esc_attr( $afoideli_tiles_name ); ?>" href="<?php echo esc_url( afoideli_url( $afoideli_tiles_view['path'] ) ); ?>"<?php echo $afoideli_tiles_view['current'] ? ' aria-current="true"' : ''; ?>><?php echo $afoideli_tiles_svg( 'spaces' === $afoideli_tiles_name ? 'M2 4h20v16H2zM2 16l5-5 5 5 5-6 5 5M14 8a1.2 1.2 0 1 1-2.4 0 1.2 1.2 0 1 1 2.4 0' : 'M2 4h5v16H2zM9.5 4h5v16h-5zM17 4h5v16h-5z' ); ?><?php echo esc_html( $afoideli_tiles_l[ $afoideli_tiles_name ] ); ?></a><?php endforeach; ?></nav>
			</div>
		</div>
		<p role="status" class="ad-sr" id="announce"></p>
		<p class="td-error" role="alert" hidden><?php echo esc_html( $afoideli_tiles_l['failed'] ); ?> <a href="<?php echo $afoideli_tiles_url( $afoideli_tiles_path, afoideli_tiles_query( $afoideli_tiles_s ), '#browse' ); ?>"><?php echo esc_html( $afoideli_tiles_l['retry'] ); ?></a></p>
		<div id="filters"><?php
		if ( array() !== $afoideli_tiles_c ) :
			// The choices printed here are the form's checkboxes: its hidden fields keep the rest of the selection.
			$afoideli_tiles_skip = array();
			foreach ( $afoideli_tiles_c as $afoideli_tiles_facet => $afoideli_tiles_group ) {
				foreach ( $afoideli_tiles_group['choices'] as $afoideli_tiles_choice ) {
					$afoideli_tiles_skip[] = $afoideli_tiles_facet . '=' . $afoideli_tiles_choice['text'];
				}
			}
			$afoideli_tiles_page = static function ( $facet, $group, $offset, $text ) use ( $afoideli_tiles_s, $afoideli_tiles_url, $afoideli_tiles_path ) {
				$query = afoideli_tiles_query( $afoideli_tiles_s, array_filter( array( 'choose' => $facet, 'find' => $group['find'] ), 'strlen' ) + array( 'offset' => $offset ) );
				return '<a data-options href="' . $afoideli_tiles_url( $afoideli_tiles_path, $query, '#filters' ) . '">' . esc_html( $text ) . '</a>';
			};
			?><form class="tl-panel" action="<?php echo $afoideli_tiles_url( $afoideli_tiles_path, '', '#browse' ); ?>" method="get" aria-label="<?php echo esc_attr( $afoideli_tiles_l['filters'] ); ?>">
			<?php echo $afoideli_tiles_hidden( afoideli_tiles_query( $afoideli_tiles_s, array(), $afoideli_tiles_skip ) ); ?>

			<div class="tl-groups"><?php foreach ( $afoideli_tiles_c as $afoideli_tiles_facet => $afoideli_tiles_group ) : ?>

				<fieldset class="tl-group tl-group--<?php echo esc_attr( $afoideli_tiles_facet ); ?>"><legend><?php echo esc_html( $afoideli_tiles_l[ $afoideli_tiles_facet ] ); ?></legend>
				<div><?php foreach ( $afoideli_tiles_group['choices'] as $afoideli_tiles_choice ) : ?><label><input type="checkbox" name="<?php echo esc_attr( $afoideli_tiles_facet ); ?>" value="<?php echo esc_attr( $afoideli_tiles_choice['text'] ); ?>"<?php echo $afoideli_tiles_choice['checked'] ? ' checked' : ( 0 === $afoideli_tiles_choice['n'] ? ' disabled' : '' ); ?>><?php if ( '' !== $afoideli_tiles_choice['dot'] ) : ?><span class="ad-dot" aria-hidden="true" style="--dot:<?php echo esc_attr( $afoideli_tiles_choice['dot'] ); ?>"></span><?php endif; ?><span><?php echo esc_html( $afoideli_tiles_choice['text'] ); ?> <small><?php echo esc_html( (string) $afoideli_tiles_choice['n'] ); ?></small></span></label>
				<?php endforeach; ?></div><?php
				if ( $afoideli_tiles_group['offset'] > 0 ) {
					echo $afoideli_tiles_page( $afoideli_tiles_facet, $afoideli_tiles_group, max( 0, $afoideli_tiles_group['offset'] - AFOIDELI_TILES_OPTIONS ), $afoideli_tiles_l['previous'] );
				}
				if ( $afoideli_tiles_group['offset'] + AFOIDELI_TILES_OPTIONS < $afoideli_tiles_group['total'] ) {
					echo $afoideli_tiles_page( $afoideli_tiles_facet, $afoideli_tiles_group, $afoideli_tiles_group['offset'] + AFOIDELI_TILES_OPTIONS, $afoideli_tiles_l['more_options'] );
				}
				?></fieldset><?php endforeach; ?></div>
			<div class="tl-confirm"><a data-reset href="<?php echo esc_url( afoideli_url( $afoideli_tiles_m['clean'] ) ); ?>"><?php echo esc_html( $afoideli_tiles_l['clear'] ); ?></a><button type="submit"><?php echo esc_html( $afoideli_tiles_l['apply'] ); ?> <output>(<?php echo esc_html( (string) $afoideli_tiles_v['total'] ); ?>)</output></button></div>
			</form><?php endif; ?></div>
		<div id="results">
			<div class="tl-applied"<?php echo $afoideli_tiles_m['filtered'] ? '' : ' hidden'; ?>><span id="totals"><?php echo esc_html( $afoideli_tiles_m['status'] ); ?></span><?php foreach ( $afoideli_tiles_m['applied'] as $afoideli_tiles_a ) : ?><a data-swap data-chip href="<?php echo esc_url( afoideli_url( $afoideli_tiles_a['path'] ) ); ?>" aria-label="<?php echo esc_attr( $afoideli_tiles_l['remove'] . ' · ' . $afoideli_tiles_a['text'] ); ?>"><?php echo esc_html( $afoideli_tiles_a['text'] ); ?> <?php echo $afoideli_tiles_close; ?></a><?php endforeach; ?><a class="tl-clear" data-swap href="<?php echo esc_url( afoideli_url( $afoideli_tiles_m['clean'] ) ); ?>"><?php echo esc_html( $afoideli_tiles_l['clear'] ); ?></a></div>
			<section id="collections" class="td-set" aria-labelledby="collections-title" data-count="<?php echo esc_attr( (string) $afoideli_tiles_v['total'] ); ?>" data-total="<?php echo esc_attr( (string) $afoideli_tiles_m['scope'] ); ?>">
				<?php if ( $afoideli_tiles_v['total'] > 0 ) : ?>
				<div class="td-grid">
<?php afoideli_tiles_print_cards( $afoideli_tiles_v['cards'], $afoideli_tiles_l, array() === $afoideli_tiles_deck, $afoideli_tiles_s['view'] ); ?>
				</div>
				<?php else : ?>
				<p class="td-empty"><?php echo esc_html( $afoideli_tiles_l['empty'] ); ?> <a data-swap href="<?php echo esc_url( afoideli_url( $afoideli_tiles_m['clean'] ) ); ?>"><?php echo esc_html( $afoideli_tiles_l['clear'] ); ?></a></p>
				<?php endif; ?>
				<div class="td-page"><?php if ( '' !== $afoideli_tiles_v['next'] ) : ?><a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_v['next'] ) ); ?>"><?php echo esc_html( $afoideli_tiles_l['more_c'] ); ?> <?php echo $afoideli_tiles_svg( 'M12 3v18m-7-7 7 7 7-7' ); ?></a><?php endif; ?>
					<?php if ( $afoideli_tiles_v['total'] > $afoideli_tiles_m['batch'] ) : ?><span class="type-body-sm"><?php echo esc_html( ( $afoideli_tiles_v['offset'] + count( $afoideli_tiles_v['cards'] ) ) . ' ' . $afoideli_tiles_l['of'] . ' ' . $afoideli_tiles_v['total'] ); ?></span><?php endif; ?></div>
			</section>
		</div>
	</section>
	<section class="td-makers" id="makers">
		<h2 class="type-h3"><?php echo esc_html( $afoideli_tiles_l['brands'] ); ?></h2>
		<div><?php foreach ( $afoideli_tiles_m['makers'] as $afoideli_tiles_maker ) : ?><?php if ( '' !== $afoideli_tiles_maker['path'] ) : ?><a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_maker['path'] ) ); ?>"><?php echo esc_html( $afoideli_tiles_maker['name'] ); ?> <?php echo $afoideli_tiles_go; ?></a>
		<?php endif; ?><?php endforeach; ?></div>
	</section>
</div>
<div class="ad-wrap"><?php echo afoideli_family_assist_html( $afoideli_tiles_m['assist'] ); ?></div>
</main>
