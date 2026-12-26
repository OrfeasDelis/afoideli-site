<?php
/**
 * The main element of a category browsed by the use of a piece (docs/design/pages/CATALOGUE_CATEGORY.md, D-229), printed from
 * afoideli_catlines_model() (inc/catalogue-lines.php) on the tiles' opener, line, tools, filters and cards, under the names
 * assets/js/tile-category.js reads. Complete without script: the groups, the views, the filters, the later pages and every
 * card are links and a GET form the server answers.
 *
 * Expects $afoideli_cc, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$ac       = $afoideli_cc;
$ac_l     = $ac['labels'];
$ac_state = $ac['state'];
$ac_now   = $ac_state['view'];
$ac_deck  = $ac['opener'];
$ac_url   = static fn( $path ) => esc_url( afoideli_url( $path ) );
$ac_icon  = static fn( $path ) => '<svg class="ad-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . $path . '"/></svg>';
$ac_close = $ac_icon( 'm5 5 14 14m0-14L5 19' );
$ac_go    = $ac_icon( 'M5 19 19 5M6 5h13v13' );
$ac_open  = array() !== $ac['chooser'];
$ac_ask   = $ac['here_now'] . ( str_contains( $ac['here_now'], '?' ) ? '&' : '?' ) . 'choose=filters#filters';
$ac_scope = '<p class="td-totals ad-sr">' . esc_html( afoideli_family_series( afoideli_catpage_counts( $ac ), $ac_l['and'] ) . '. ' . afoideli_family_series( array_column( $ac['makers'], 'name' ), $ac_l['and'] ) . '.' ) . '</p>';
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- the closures above escape what they print; the icons are fixed markup.
?><main id="main" class="site-main td tl ac" data-afd="EnquirySiteProvider" data-afd-i="0">
<?php if ( array() !== $ac_deck ) : ?>
<section class="tl-opener" data-order aria-label="<?php echo esc_attr( $ac_l['rooms'] ); ?>" data-sizes="<?php echo esc_attr( afoideli_tiles_room_sizes() ); ?>" data-failed="<?php echo esc_attr( $ac_l['room_failed'] ); ?>" data-of="<?php echo esc_attr( $ac_l['of'] ); ?>">
	<h1 class="tl-title"><?php echo esc_html( $ac['name'] ); ?></h1><?php echo $ac_scope; ?>

	<noscript><?php $ac_room = $ac_deck[0]; ?><a class="tl-room" data-current href="<?php echo esc_url( $ac_room['href'] ); ?>"><img src="<?php echo esc_url( $ac_room['src'] ); ?>"<?php echo afoideli_family_srcset_attrs( $ac_room['src'], $ac_room['width'], afoideli_tiles_room_sizes(), false ); ?> width="<?php echo esc_attr( (string) $ac_room['width'] ); ?>" height="<?php echo esc_attr( (string) $ac_room['height'] ); ?>" alt="<?php echo esc_attr( $ac_room['alt'] ); ?>" fetchpriority="high"<?php echo '' !== $ac_room['at'] ? ' style="object-position:' . esc_attr( $ac_room['at'] ) . '"' : ''; ?>><span class="tl-credit"><b><?php echo esc_html( $ac_room['name'] ); ?></b> <i aria-hidden="true"></i><span><?php echo esc_html( $ac_room['maker'] ); ?></span></span></a><style>.ad-page .header.fh.header--over{position:absolute}</style></noscript>
	<div class="tl-steps" hidden><span class="tl-count" aria-hidden="true"><span class="tl-at">01</span><span class="tl-track"><i></i></span><span class="tl-all">01</span></span><button type="button" data-move="-1" aria-label="<?php echo esc_attr( $ac_l['room_prev'] ); ?>"><?php echo $ac_icon( 'm15 5-7 7 7 7' ); ?></button><button type="button" data-move="1" aria-label="<?php echo esc_attr( $ac_l['room_next'] ); ?>"><?php echo $ac_icon( 'm9 5 7 7-7 7' ); ?></button></div>
	<p class="ad-sr" role="status"></p>
	<script type="application/json"><?php echo wp_json_encode( array_map( static fn( $room ) => array_diff_key( $room, array( 'picture' => true ) ), $ac_deck ), AFOIDELI_JSON_FLAGS ); ?></script>
	<script><?php echo afoideli_tiles_draw_script(); ?></script>
</section>
<?php endif; ?>
<div class="td-in">
<?php if ( array() === $ac_deck ) : ?>
	<div class="td-top"><nav class="td-trail type-body-sm" aria-label="<?php echo esc_attr( $ac['trail'] ); ?>">
		<a href="<?php echo $ac_url( $ac['home']['path'] ); ?>"><?php echo esc_html( $ac['home']['label'] ); ?></a> <span aria-hidden="true">/</span>
		<?php if ( $ac['number'] > 1 ) : ?><a href="<?php echo $ac_url( $ac['base'] ); ?>"><?php echo esc_html( $ac['name'] ); ?></a><?php else : ?><span aria-current="page"><?php echo esc_html( $ac['name'] ); ?></span><?php endif; ?>

	</nav></div>
	<div class="td-intro"><h1 class="type-h1"><?php echo esc_html( $ac['name'] ); ?></h1><?php echo $ac_scope; ?></div>
<?php endif; ?>
	<section id="browse" class="tl-browse" aria-labelledby="<?php echo esc_attr( $ac_now ); ?>-title">
		<h2 id="<?php echo esc_attr( $ac_now ); ?>-title" class="ad-sr"><?php echo esc_html( $ac_l[ $ac_now ] ); ?></h2>
		<div class="tl-bar">
			<div class="tl-line"><nav class="tl-looks" id="looks" aria-label="<?php echo esc_attr( $ac_l['lines'] ); ?>">
				<?php foreach ( $ac['line'] as $ac_line ) : ?>
				<a data-swap data-look="<?php echo esc_attr( $ac_line['id'] ); ?>" href="<?php echo $ac_url( $ac_line['path'] ); ?>"<?php echo $ac_line['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $ac_line['label'] ); ?><span class="ad-sr">, <?php echo esc_html( afoideli_family_count( $ac_l, 'prod', $ac_line['count'] ) ); ?></span></a>
				<?php endforeach; ?>
			</nav>
			<button hidden class="tl-expand" type="button" aria-controls="looks" aria-expanded="false" aria-label="<?php echo esc_attr( $ac_l['all_looks'] ); ?>"><?php echo $ac_icon( 'm5 9 7 7 7-7' ); ?></button></div>
			<div class="tl-tools" id="tools">
				<a class="tl-filter" data-options href="<?php echo $ac_url( $ac_open ? $ac['here_now'] . '#browse' : $ac_ask ); ?>"<?php echo $ac_open ? ' aria-expanded="true"' : ''; ?>><?php echo $ac_icon( 'M2 7h3m5 0h12M2 17h12m5 0h3M10 7a2.5 2.5 0 1 1-5 0 2.5 2.5 0 1 1 5 0M19 17a2.5 2.5 0 1 1-5 0 2.5 2.5 0 1 1 5 0' ) . esc_html( $ac_l['filters'] . ( $ac['count'] > 0 ? ' (' . $ac['count'] . ')' : '' ) ); ?></a>
				<nav class="tl-views" aria-label="<?php echo esc_attr( $ac_l['views'] ); ?>"><?php foreach ( $ac['views'] as $ac_view => $ac_path ) : ?><a data-swap data-view="<?php echo esc_attr( $ac_view ); ?>" href="<?php echo $ac_url( $ac_path ); ?>"<?php echo $ac_view === $ac_now ? ' aria-current="true"' : ''; ?><?php echo 'collections' === $ac_view && 0 === $ac_state['totals']['collection'] ? ' aria-label="' . esc_attr( $ac_l['every'] ) . '"' : ''; ?>><?php echo $ac_icon( 'products' === $ac_view ? 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z' : 'M2 4h20v16H2zM2 16l5-5 5 5 5-6 5 5M14 8a1.2 1.2 0 1 1-2.4 0 1.2 1.2 0 1 1 2.4 0' ) . esc_html( $ac_l[ $ac_view ] ); ?></a><?php endforeach; ?></nav>
			</div>
		</div>
		<p role="status" class="ad-sr" id="announce"></p>
		<p class="td-error" role="alert" hidden><?php echo esc_html( $ac_l['failed'] ); ?> <a href="<?php echo $ac_url( $ac['here_now'] . '#browse' ); ?>"><?php echo esc_html( $ac_l['retry'] ); ?></a></p>
		<div id="filters"><?php if ( $ac_open ) : ?><form class="tl-panel" action="<?php echo $ac_url( $ac['path'] . '#browse' ); ?>" method="get" aria-label="<?php echo esc_attr( $ac_l['filters'] ); ?>">
			<?php foreach ( $ac_state['keys']['line'] as $ac_key ) : ?><input type="hidden" name="line" value="<?php echo esc_attr( $ac_key ); ?>"><?php endforeach; ?><input type="hidden" name="view" value="products">
			<div class="tl-groups" data-groups="<?php echo esc_attr( implode( ' ', array_keys( $ac['chooser'] ) ) ); ?>"><?php foreach ( $ac['chooser'] as $ac_facet => $ac_choices ) : ?>

				<fieldset class="tl-group ac-<?php echo esc_attr( $ac_facet ); ?>"><legend><?php echo esc_html( $ac_l[ $ac_facet ] ); ?></legend><div><?php foreach ( $ac_choices as $ac_choice ) : ?><label><input type="checkbox" name="<?php echo esc_attr( $ac_facet ); ?>" value="<?php echo esc_attr( $ac_choice['key'] ); ?>"<?php echo $ac_choice['on'] ? ' checked' : ( 0 === $ac_choice['n'] ? ' disabled' : '' ); ?>><?php if ( '' !== $ac_choice['dot'] ) : ?><span class="ad-dot" aria-hidden="true" style="--dot:<?php echo esc_attr( $ac_choice['dot'] ); ?>"></span><?php endif; ?><span><?php echo esc_html( $ac_choice['text'] ); ?> <small><?php echo esc_html( (string) $ac_choice['n'] ); ?></small></span></label><?php endforeach; ?></div></fieldset><?php endforeach; ?>

			</div>
			<div class="tl-confirm"><a data-reset href="<?php echo $ac_url( afoideli_catlines_at( $ac['path'], array( 'line' => $ac_state['keys']['line'] ), 'products' ) ); ?>"><?php echo esc_html( $ac_l['clear'] ); ?></a><button type="submit"><?php echo esc_html( $ac_l['apply'] ); ?> <output>(<?php echo esc_html( (string) $ac_state['totals']['product'] ); ?>)</output></button></div>
		</form><?php endif; ?></div>
		<div id="results">
			<div class="tl-applied"<?php echo $ac['filtered'] ? '' : ' hidden'; ?>><span id="totals"><?php echo esc_html( $ac['status'] ); ?></span><?php foreach ( $ac['applied'] as $ac_chip ) : ?><a data-swap data-chip href="<?php echo $ac_url( $ac_chip['path'] ); ?>" aria-label="<?php echo esc_attr( $ac_l['remove'] . ' · ' . $ac_chip['text'] ); ?>"><?php echo esc_html( $ac_chip['text'] ) . ' ' . $ac_close; ?></a><?php endforeach; ?><a class="tl-clear" data-swap href="<?php echo $ac_url( $ac['clean'] ); ?>"><?php echo esc_html( $ac_l['clear'] ); ?></a></div>
			<section id="<?php echo esc_attr( $ac_now ); ?>" class="td-set" aria-labelledby="<?php echo esc_attr( $ac_now ); ?>-title" data-total="<?php echo esc_attr( (string) $ac_state['total'] ); ?>">
			<?php if ( 0 === $ac_state['total'] ) : ?>
				<p class="td-empty"><?php echo esc_html( $ac_l['empty'] ); ?> <a data-swap href="<?php echo $ac_url( $ac['clean'] ); ?>"><?php echo esc_html( $ac_l['clear'] ); ?></a></p>
			<?php else : ?>
				<div class="td-grid">
<?php afoideli_tiles_print_cards( $ac['sets'], $ac_l, array() === $ac_deck ); ?>
				<?php foreach ( $ac['pieces'] as $ac_at => $ac_piece ) : ?>
					<?php
					$ac_pic   = $ac_piece['picture'];
					$ac_has   = '' !== $ac_pic['url'];
					$ac_eager = 0 === $ac_at && array() === $ac_deck;
					?>
					<article class="td-card" data-id="<?php echo esc_attr( $ac_piece['id'] ); ?>"<?php echo '' !== $ac_piece['style'] ? ' style="' . esc_attr( $ac_piece['style'] ) . '"' : ''; ?>>
						<div class="td-picture<?php echo $ac_piece['contain'] ? ' ac-piece' : ''; ?><?php echo $ac_has ? '' : ' ad-media--empty'; ?>"><?php if ( $ac_has ) : ?><img src="<?php echo esc_url( $ac_pic['url'] ); ?>" width="<?php echo esc_attr( (string) $ac_pic['width'] ); ?>" height="<?php echo esc_attr( (string) $ac_pic['height'] ); ?>" alt="<?php echo esc_attr( $ac_pic['alt'] ); ?>"<?php echo afoideli_family_srcset_attrs( $ac_pic['url'], $ac_pic['width'], afoideli_catlines_sizes( $ac_piece['style'] ), false ); ?> decoding="async"<?php echo $ac_eager ? ' fetchpriority="high"' : ' loading="lazy"'; ?>><?php endif; ?><span class="ad-media__msg"<?php echo $ac_has ? ' hidden' : ''; ?>><?php echo esc_html( $ac_l['pending'] ); ?></span></div>
						<div class="tl-words"><div>
							<div class="td-owner type-brand-label" id="owner-<?php echo esc_attr( $ac_piece['id'] ); ?>"><?php echo '' !== $ac_piece['brand']['path'] ? '<a href="' . $ac_url( $ac_piece['brand']['path'] ) . '">' . esc_html( $ac_piece['brand']['name'] ) . '</a>' : esc_html( $ac_piece['brand']['name'] ); ?></div>
							<h3 class="type-h3"><a href="<?php echo $ac_url( $ac_piece['path'] ); ?>" aria-describedby="owner-<?php echo esc_attr( $ac_piece['id'] ); ?> facts-<?php echo esc_attr( $ac_piece['id'] ); ?>"><?php echo esc_html( $ac_piece['name'] ); ?></a></h3>
						</div></div>
						<div class="ac-facts" id="facts-<?php echo esc_attr( $ac_piece['id'] ); ?>"><p><?php echo esc_html( $ac_piece['code'] ); ?></p><?php if ( '' !== $ac_piece['finish'] ) : ?><p class="ac-match"><?php echo esc_html( $ac_piece['finish'] ); ?></p><?php endif; ?><?php if ( $ac_piece['generic'] ) : ?><p class="ac-generic"><?php echo esc_html( $ac_l['model'] ); ?></p><?php endif; ?></div>
					</article>
				<?php endforeach; ?>
				</div>
			<?php endif; ?>
				<?php if ( 'collections' === $ac_now && 1 === $ac['number'] && '' === $ac['next'] ) : ?>
				<div class="ac-on" id="products"><a data-swap data-view="products" href="<?php echo $ac_url( $ac['views']['products'] ); ?>"><?php echo esc_html( $ac_l['see'] ); ?> <?php echo $ac_icon( 'M3 12h18m-7-7 7 7-7 7' ); ?></a></div>
				<?php endif; ?>
				<?php if ( $ac_state['total'] > $ac['batch'] ) : ?><div class="td-page"><?php if ( '' !== $ac['next'] ) : ?><a href="<?php echo $ac_url( $ac['next'] ); ?>"><?php echo esc_html( $ac_l[ 'products' === $ac_now ? 'more' : 'more_c' ] ); ?> <?php echo $ac_icon( 'M12 3v18m-7-7 7 7 7-7' ); ?></a><?php endif; ?>
					<span class="type-body-sm"><?php echo esc_html( ( $ac['offset'] + count( $ac['sets'] ) + count( $ac['pieces'] ) ) . ' ' . $ac_l['of'] . ' ' . $ac_state['total'] ); ?></span></div><?php endif; ?>

			</section>
		</div>
	</section>
	<section class="td-makers" id="makers">
		<h2 class="type-h3"><?php echo esc_html( $ac_l['brands'] ); ?></h2>
		<div><?php foreach ( $ac['makers'] as $ac_maker ) : ?><a href="<?php echo $ac_url( $ac_maker['path'] ); ?>"><?php echo esc_html( $ac_maker['name'] ); ?> <?php echo $ac_go; ?></a>
		<?php endforeach; ?></div>
	</section>
</div>
<div class="ad-wrap"><?php echo afoideli_family_assist_html( $ac['assist'] ); ?></div>
</main>
