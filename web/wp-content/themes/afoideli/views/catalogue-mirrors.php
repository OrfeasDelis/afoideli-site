<?php
/**
 * The main element of the mirrors (docs/design/pages/CATALOGUE_CATEGORY.md, D-229), printed from afoideli_mirrors_model()
 * (inc/catalogue-mirrors.php) on the tiles category's markup, which its sheet and its script work on: the opener, the line
 * of kinds with the filters and the two views, the filters when asked, the cards, the makers and the band. Each part is
 * printed only where it offers something. Without script the page is complete: links and a GET form the server answers.
 *
 * Expects $afoideli_cc, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$mi       = $afoideli_cc;
$mi_l     = $mi['labels'];
$mi_s     = $mi['state'];
$mi_url   = static fn( $path ) => esc_url( afoideli_url( $path ) );
$mi_icon  = static fn( $path ) => '<svg class="ad-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . $path . '"/></svg>';
$mi_next  = $mi_icon( 'M4 12h16m-7-7 7 7-7 7' );
$mi_deck  = $mi['deck'];
$mi_works = '' !== $mi['script'];
$mi_open  = $mi_s['open'] && array() !== $mi['groups'];
$mi_n     = count( $mi['applied'] );
$mi_ask   = $mi['here_now'] . ( str_contains( $mi['here_now'], '?' ) ? '&' : '?' ) . 'choose=filters#filters';
$mi_room  = static function ( $scene ) {
	return '<a class="tl-room" data-current href="' . esc_url( $scene['href'] ) . '"><img src="' . esc_url( $scene['src'] ) . '"' . afoideli_family_srcset_attrs( $scene['src'], $scene['width'], afoideli_tiles_room_sizes(), false ) . ' width="' . esc_attr( (string) $scene['width'] ) . '" height="' . esc_attr( (string) $scene['height'] ) . '" alt="' . esc_attr( $scene['alt'] ) . '" fetchpriority="high"' . ( '' !== $scene['at'] ? ' style="object-position:' . esc_attr( $scene['at'] ) . '"' : '' ) . '><span class="tl-credit"><b>' . esc_html( $scene['name'] ) . '</b> <i aria-hidden="true"></i><span>' . esc_html( $scene['maker'] ) . '</span></span></a>';
};
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- the closures above escape what they print; the icons are fixed markup.
?><main id="main" class="site-main td tl mi" data-afd="EnquirySiteProvider" data-afd-i="0">
<?php if ( array() !== $mi_deck ) : ?>
<section class="tl-opener" aria-label="<?php echo esc_attr( $mi_l['rooms'] ); ?>" data-sizes="<?php echo esc_attr( afoideli_tiles_room_sizes() ); ?>" data-failed="<?php echo esc_attr( $mi_l['room_failed'] ); ?>" data-of="<?php echo esc_attr( $mi_l['of'] ); ?>">
	<h1 class="tl-title"><?php echo esc_html( $mi['name'] ); ?></h1>
	<?php if ( 1 === count( $mi_deck ) ) : ?>
	<?php echo $mi_room( $mi_deck[0] ); ?>

	<?php else : ?>
	<noscript><?php echo $mi_room( $mi_deck[0] ); ?><style>.ad-page .header.fh.header--over{position:absolute}</style></noscript>
	<div class="tl-steps" hidden><span class="tl-count" aria-hidden="true"><span class="tl-at">01</span><span class="tl-track"><i></i></span><span class="tl-all">01</span></span><button type="button" data-move="-1" aria-label="<?php echo esc_attr( $mi_l['room_prev'] ); ?>"><?php echo $mi_icon( 'm15 5-7 7 7 7' ); ?></button><button type="button" data-move="1" aria-label="<?php echo esc_attr( $mi_l['room_next'] ); ?>"><?php echo $mi_icon( 'm9 5 7 7-7 7' ); ?></button></div>
	<p class="ad-sr" role="status"></p>
	<script type="application/json"><?php echo wp_json_encode( $mi_deck, AFOIDELI_JSON_FLAGS ); ?></script>
	<script><?php echo afoideli_tiles_draw_script(); ?></script>
	<?php endif; ?>
</section>
<?php endif; ?>
<div class="td-in">
<?php if ( array() === $mi_deck ) : ?>
	<div class="td-top"><nav class="td-trail type-body-sm" aria-label="<?php echo esc_attr( $mi['trail'] ); ?>">
		<a href="<?php echo $mi_url( $mi['home']['path'] ); ?>"><?php echo esc_html( $mi['home']['label'] ); ?></a> <span aria-hidden="true">/</span> <span aria-current="page"><?php echo esc_html( $mi['name'] ); ?></span>
	</nav></div>
	<div class="td-intro"><h1 class="type-h1"><?php echo esc_html( $mi['name'] ); ?></h1></div>
<?php endif; ?>
<?php if ( null !== $mi['lone'] ) : ?>
	<?php $mi_c = $mi['lone']; ?>
	<section id="browse" class="tl-browse mi-lone" aria-labelledby="collections-title">
		<div>
			<p class="td-owner type-brand-label"><?php echo '' !== $mi_c['brand']['path'] ? '<a href="' . $mi_url( $mi_c['brand']['path'] ) . '">' . esc_html( $mi_c['brand']['name'] ) . '</a>' : esc_html( $mi_c['brand']['name'] ); ?></p>
			<h2 id="collections-title"><a href="<?php echo $mi_url( $mi_c['path'] ); ?>"><?php echo esc_html( $mi_c['name'] ); ?></a></h2>
		</div>
		<div>
			<p><?php echo esc_html( $mi_c['summary'] ); ?></p>
			<p class="mi-links"><a href="<?php echo $mi_url( $mi_c['path'] ); ?>"><?php echo esc_html( $mi_l['see'] ); ?> <?php echo $mi_next; ?></a><?php if ( '' !== $mi_c['codes'] ) : ?><a href="<?php echo $mi_url( $mi_c['path'] . '#references' ); ?>"><?php echo esc_html( $mi_c['codes'] ); ?></a><?php endif; ?></p>
		</div>
	</section>
<?php else : ?>
	<section id="browse" class="tl-browse" aria-labelledby="collections-title">
		<h2 id="collections-title" class="ad-sr"><?php echo esc_html( $mi_l['collections'] ); ?></h2>
		<?php if ( $mi_works ) : ?>
		<div class="tl-bar">
			<div class="tl-line"<?php echo array() === $mi['line'] ? ' hidden' : ''; ?>><nav class="tl-looks" id="looks" aria-label="<?php echo esc_attr( $mi_l['looks'] ); ?>">
				<?php foreach ( $mi['line'] as $mi_kind ) : ?>
				<a href="<?php echo $mi_url( $mi_kind['path'] ); ?>" data-look="<?php echo esc_attr( $mi_kind['id'] ); ?>"<?php echo $mi_kind['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $mi_kind['text'] ); ?></a>
				<?php endforeach; ?>
			</nav>
			<button hidden class="tl-expand" type="button" aria-controls="looks" aria-expanded="false" aria-label="<?php echo esc_attr( $mi_l['all_looks'] ); ?>"><?php echo $mi_icon( 'm5 9 7 7 7-7' ); ?></button></div>
			<div class="tl-tools" id="tools">
				<?php if ( array() !== $mi['groups'] ) : ?><a class="tl-filter" data-options href="<?php echo $mi_url( $mi_open ? $mi['here_now'] . '#browse' : $mi_ask ); ?>"<?php echo $mi_open ? ' aria-expanded="true"' : ''; ?>><?php echo $mi_icon( 'M2 7h3m5 0h12M2 17h12m5 0h3M10 7a2.5 2.5 0 1 1-5 0 2.5 2.5 0 1 1 5 0M19 17a2.5 2.5 0 1 1-5 0 2.5 2.5 0 1 1 5 0' ) . esc_html( $mi_l['filters'] . ( $mi_n > 0 ? ' (' . $mi_n . ')' : '' ) ); ?></a><?php endif; ?>

				<?php if ( array() !== $mi['views'] ) : ?><nav class="tl-views" aria-label="<?php echo esc_attr( $mi_l['views'] ); ?>"><?php foreach ( $mi['views'] as $mi_view => $mi_at ) : ?><a data-swap data-view="<?php echo esc_attr( $mi_view ); ?>" href="<?php echo $mi_url( $mi_at['path'] ); ?>"<?php echo $mi_at['current'] ? ' aria-current="true"' : ''; ?>><?php echo $mi_icon( 'products' === $mi_view ? 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z' : 'M2 4h20v16H2zM2 16l5-5 5 5 5-6 5 5M14 8a1.2 1.2 0 1 1-2.4 0 1.2 1.2 0 1 1 2.4 0' ) . esc_html( $mi_l[ 'products' === $mi_view ? 'models' : 'collections' ] ); ?></a><?php endforeach; ?></nav><?php endif; ?>

			</div>
		</div>
		<p role="status" class="ad-sr" id="announce"></p>
		<p class="td-error" role="alert" hidden><?php echo esc_html( $mi_l['failed'] ); ?> <a href="<?php echo $mi_url( $mi['here_now'] . '#browse' ); ?>"><?php echo esc_html( $mi_l['retry'] ); ?></a></p>
		<div id="filters"><?php if ( $mi_open ) : ?><form class="tl-panel" action="<?php echo $mi_url( $mi['path'] . '#browse' ); ?>" method="get" aria-label="<?php echo esc_attr( $mi_l['filters'] ); ?>">
			<?php if ( '' !== $mi_s['line'] ) : ?><input name="line" value="<?php echo esc_attr( $mi_s['line'] ); ?>" readonly hidden><?php // Not of type "hidden": the script's «Καθαρισμός» takes those out, and the kind is no filter. ?><?php endif; ?>

			<input type="hidden" name="view" value="products">
			<div class="tl-groups"><?php foreach ( array( array( 'shape', 'mount' ), array( 'light', 'frame' ), array( 'width', 'maker' ), array( 'set' ) ) as $mi_column ) : ?><?php if ( array() !== array_intersect( $mi_column, array_keys( $mi['groups'] ) ) ) : ?>

				<div class="mi-group"><?php foreach ( $mi_column as $mi_facet ) : ?><?php if ( isset( $mi['groups'][ $mi_facet ] ) ) : ?>

					<fieldset class="tl-group tl-group--<?php echo esc_attr( $mi_facet ); ?>"><legend><?php echo esc_html( $mi_l[ $mi_facet ] ); ?></legend>
					<div><?php foreach ( $mi['groups'][ $mi_facet ] as $mi_choice ) : ?><label><input type="checkbox" name="<?php echo esc_attr( $mi_facet ); ?>" value="<?php echo esc_attr( $mi_choice['key'] ); ?>"<?php echo $mi_choice['on'] ? ' checked' : ( 0 === $mi_choice['n'] ? ' disabled' : '' ); ?>><span><?php echo esc_html( $mi_choice['text'] ); ?> <small><?php echo esc_html( (string) $mi_choice['n'] ); ?></small></span></label>
					<?php endforeach; ?></div></fieldset><?php endif; ?><?php endforeach; ?></div><?php endif; ?><?php endforeach; ?>

			</div>
			<div class="tl-confirm"><a data-reset href="<?php echo $mi_url( $mi['clean'] ); ?>"><?php echo esc_html( $mi_l['clear'] ); ?></a><button type="submit"><?php echo esc_html( $mi_l['apply'] ); ?> <output>(<?php echo esc_html( (string) $mi_s['models'] ); ?>)</output></button></div>
		</form><?php endif; ?></div>
		<?php endif; ?>
		<div id="results">
			<div class="tl-applied"<?php echo $mi['filtered'] ? '' : ' hidden'; ?>><span id="totals"><?php echo esc_html( $mi['status'] ); ?></span><?php foreach ( $mi['applied'] as $mi_a ) : ?><a data-swap data-chip href="<?php echo $mi_url( $mi_a['path'] ); ?>" aria-label="<?php echo esc_attr( $mi_l['remove'] . ' · ' . $mi_a['text'] ); ?>"><?php echo esc_html( $mi_a['text'] ); ?> <?php echo $mi_icon( 'm5 5 14 14m0-14L5 19' ); ?></a><?php endforeach; ?><a class="tl-clear"<?php echo '' === $mi_s['line'] ? ' data-swap' : ''; // Another kind is another page: its line is drawn again. ?> href="<?php echo $mi_url( $mi['clean'] ); ?>"><?php echo esc_html( $mi_l['clear'] ); ?></a></div>
			<?php if ( $mi['models'] ) : ?><h2 id="models-title" class="ad-sr"><?php echo esc_html( $mi_l['models'] ); ?></h2><?php endif; ?>

			<section id="collections" class="td-set<?php echo $mi['models'] ? ' mi-models' : ''; ?>" aria-labelledby="<?php echo $mi['models'] ? 'models-title' : 'collections-title'; ?>">
				<?php if ( array() !== $mi['cards'] ) : ?>
				<div class="td-grid">
				<?php
				foreach ( $mi['cards'] as $mi_i => $afoideli_mi_card ) {
					$afoideli_mi_l     = $mi_l;
					$afoideli_mi_sizes = $mi['models'] ? afoideli_mirrors_sizes() : afoideli_tiles_card_sizes();
					$afoideli_mi_eager = 0 === $mi_i && array() === $mi_deck;
					include __DIR__ . '/catalogue-mirror-card.php';
				}
				?>
				</div>
				<?php else : ?>
				<p class="td-empty"><?php echo esc_html( $mi_l['empty'] ); ?> <a href="<?php echo $mi_url( $mi['clean'] ); ?>"><?php echo esc_html( $mi_l['clear'] ); ?></a></p>
				<?php endif; ?>
				<div class="td-page"><?php if ( '' !== $mi['next'] ) : ?><a href="<?php echo $mi_url( $mi['next'] ); ?>"><?php echo esc_html( $mi_l[ $mi['models'] ? 'more_m' : 'more_c' ] ); ?> <?php echo $mi_icon( 'M12 3v18m-7-7 7 7 7-7' ); ?></a><?php endif; ?><?php if ( $mi_s['total'] > $mi['batch'] ) : ?><span class="type-body-sm"><?php echo esc_html( ( $mi['offset'] + count( $mi['cards'] ) ) . ' ' . $mi_l['of'] . ' ' . $mi_s['total'] ); ?></span><?php endif; ?></div>
				<?php if ( array() !== $mi['views'] && array() !== $mi['cards'] ) : ?><p class="mi-links mi-across"><a data-swap href="<?php echo $mi_url( $mi['views'][ $mi['models'] ? 'collections' : 'products' ]['path'] ); ?>"><?php echo esc_html( $mi_l[ $mi['models'] ? 'to_sets' : 'to_models' ] ); ?> <?php echo $mi_next; ?></a></p><?php endif; ?>

			</section>
		</div>
	</section>
	<?php if ( array() !== $mi['makers'] ) : ?>
	<section class="td-makers" id="makers">
		<h2 class="type-h3"><?php echo esc_html( $mi_l['brands'] ); ?></h2>
		<div><?php foreach ( $mi['makers'] as $mi_maker ) : ?><a href="<?php echo $mi_url( $mi_maker['path'] ); ?>"><?php echo esc_html( $mi_maker['name'] ); ?> <?php echo $mi_icon( 'M5 19 19 5M6 5h13v13' ); ?></a>
		<?php endforeach; ?></div>
	</section>
	<?php endif; ?>
<?php endif; ?>
</div>
<div class="ad-wrap"><?php echo afoideli_family_assist_html( $mi['assist'] ); ?></div>
</main>
