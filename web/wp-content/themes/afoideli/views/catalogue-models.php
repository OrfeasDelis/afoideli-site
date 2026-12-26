<?php
/**
 * The main element of a category whose collections are chosen by model (docs/design/pages/CATALOGUE_CATEGORY.md, D-228),
 * printed from afoideli_catmodels_model() (inc/catalogue-models.php) on the tiles' tools, cards and grid. Complete without
 * script: the views, the filters, the later pages and every card are links and a GET form the server answers.
 *
 * Expects $afoideli_cc, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$sb       = $afoideli_cc;
$sb_l     = $sb['labels'];
$sb_state = $sb['state'];
$sb_url   = static fn( $path ) => esc_url( afoideli_url( $path ) );
$sb_icon  = static fn( $path ) => '<svg class="ad-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . $path . '"/></svg>';
$sb_n     = array_sum( array_map( 'count', $sb_state['keys'] ) );
$sb_open  = $sb['here_now'] . ( str_contains( $sb['here_now'], '?' ) ? '&' : '?' ) . 'choose=filters#filters';
$sb_eager = true;
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- the closures above escape what they print; the icons are fixed markup.
?><main id="main" class="site-main td tl sb">
<div class="td-in">
	<section id="browse" class="tl-browse" aria-labelledby="collections-title">
		<div class="tl-bar">
			<h1><?php echo esc_html( $sb['name'] ); ?></h1>
			<div class="tl-tools" id="tools">
				<?php if ( array() !== $sb_state['choices'] ) : ?><a class="tl-filter" href="<?php echo $sb_url( $sb_state['open'] ? $sb['here_now'] : $sb_open ); ?>" data-open="<?php echo $sb_url( $sb_open ); ?>" aria-controls="filters" aria-expanded="<?php echo $sb_state['open'] ? 'true' : 'false'; ?>"><?php echo $sb_icon( 'M2 7h3m5 0h12M2 17h12m5 0h3M10 7a2.5 2.5 0 1 1-5 0 2.5 2.5 0 1 1 5 0M19 17a2.5 2.5 0 1 1-5 0 2.5 2.5 0 1 1 5 0' ) . esc_html( $sb_l['filters'] . ( $sb_n > 0 ? ' (' . $sb_n . ')' : '' ) ); ?></a><?php endif; ?>
				<nav class="tl-views" aria-label="<?php echo esc_attr( $sb_l['view'] ); ?>"><?php foreach ( $sb['views'] as $sb_view => $sb_path ) : ?><a data-swap data-view="<?php echo esc_attr( $sb_view ); ?>" href="<?php echo $sb_url( $sb_path ); ?>"<?php echo ( 'models' === $sb_view ) === ( 'models' === $sb_state['view'] ) ? ' aria-current="true"' : ''; ?>><?php echo $sb_icon( 'models' === $sb_view ? 'M3 3h8v8H3zM14 3h7v8h-7zM3 14h8v7H3zM14 14h7v7h-7z' : 'M2 4h20v16H2zM2 16l5-5 5 5 5-6 5 5M14 8a1.2 1.2 0 1 1-2.4 0 1.2 1.2 0 1 1 2.4 0' ) . esc_html( $sb_l[ $sb_view ] ); ?></a><?php endforeach; ?></nav>
			</div>
		</div>
		<h2 id="collections-title" class="ad-sr"><?php echo esc_html( $sb_l['collections'] ); ?></h2>
		<p role="status" class="ad-sr" id="announce"></p>
		<p class="td-error" role="alert" hidden><?php echo esc_html( $sb_l['failed'] ); ?> <a href="<?php echo $sb_url( $sb['here_now'] ); ?>"><?php echo esc_html( $sb_l['retry'] ); ?></a></p>
		<div id="filters"><?php if ( $sb_state['open'] ) : ?><form class="tl-panel" action="<?php echo $sb_url( $sb['path'] ); ?>" method="get" aria-label="<?php echo esc_attr( $sb_l['filters'] ); ?>">
			<div class="tl-groups"><?php foreach ( $sb_state['choices'] as $sb_facet => $sb_choices ) : ?>

				<fieldset class="tl-group"><legend><?php echo esc_html( $sb_l[ $sb_facet ] ); ?></legend><div><?php foreach ( $sb_choices as $sb_choice ) : ?><label><input type="checkbox" name="<?php echo esc_attr( $sb_facet ); ?>" value="<?php echo esc_attr( $sb_choice['key'] ); ?>"<?php echo $sb_choice['on'] ? ' checked' : ''; ?>><span><?php echo esc_html( $sb_choice['text'] ); ?></span></label><?php endforeach; ?></div></fieldset><?php endforeach; ?>

			</div>
			<?php if ( '' !== $sb_state['view'] ) : ?><input type="hidden" name="view" value="<?php echo esc_attr( $sb_state['view'] ); ?>"><?php endif; ?>

			<div class="tl-confirm"><a data-reset href="<?php echo $sb_url( $sb['clean'] ); ?>"><?php echo esc_html( $sb_l['clear'] ); ?></a><button type="submit"><?php echo esc_html( $sb_l['apply'] ); ?> <output>(<?php echo esc_html( (string) $sb['total'] ); ?>)</output></button></div>
		</form><?php endif; ?></div>
		<div id="results">
			<div class="tl-applied"<?php echo $sb['filtered'] ? '' : ' hidden'; ?>><span id="totals"><?php echo esc_html( $sb['status'] ); ?></span><a data-swap href="<?php echo $sb_url( $sb['clean'] ); ?>"><?php echo esc_html( $sb_l['clear'] ); ?></a></div>
			<div id="collections" class="td-set">
			<?php if ( array() !== $sb['cards'] ) : ?>
				<div class="td-grid">
				<?php foreach ( $sb['cards'] as $sb_card ) : ?>
					<?php
					$sb_pic = $sb_card['picture'];
					$sb_has = '' !== $sb_pic['url'];
					$sb_id  = 'owner-' . $sb_card['id'];
					?>
					<article class="td-card" data-id="<?php echo esc_attr( $sb_card['id'] ); ?>">
						<div class="td-picture<?php echo $sb_card['module'] ? ' sb-piece' : ''; ?><?php echo $sb_has ? '' : ' ad-media--empty'; ?>"><?php if ( $sb_has ) : ?><img src="<?php echo esc_url( $sb_pic['url'] ); ?>" width="<?php echo esc_attr( (string) $sb_pic['width'] ); ?>" height="<?php echo esc_attr( (string) $sb_pic['height'] ); ?>" alt="<?php echo esc_attr( $sb_pic['alt'] ); ?>"<?php echo afoideli_family_srcset_attrs( $sb_pic['url'], $sb_pic['width'], afoideli_tiles_card_sizes(), ! $sb_eager ); ?> decoding="async"<?php echo $sb_eager ? ' fetchpriority="high"' : ' loading="lazy"'; ?><?php echo '' !== $sb_pic['position'] ? ' style="object-position:' . esc_attr( $sb_pic['position'] ) . '"' : ''; ?>><?php endif; ?><span class="ad-media__msg"<?php echo $sb_has ? ' hidden' : ''; ?>><?php echo esc_html( $sb_l['pending'] ); ?></span></div>
						<div class="tl-words"><div>
							<div class="td-owner type-brand-label" id="<?php echo esc_attr( $sb_id ); ?>"><?php echo '' !== $sb_card['brand']['path'] ? '<a href="' . $sb_url( $sb_card['brand']['path'] ) . '">' . esc_html( $sb_card['brand']['name'] ) . '</a>' : esc_html( $sb_card['brand']['name'] ); ?></div>
							<h3 class="type-h3"><a href="<?php echo $sb_url( $sb_card['path'] ); ?>" aria-describedby="<?php echo esc_attr( $sb_id ); ?>"><?php echo esc_html( $sb_card['name'] ); ?></a></h3>
						</div><?php if ( array() !== $sb_card['strip'] ) : ?><div class="tl-strip" aria-hidden="true"><?php foreach ( $sb_card['strip'] as $sb_small ) : ?><img src="<?php echo esc_url( $sb_small ); ?>" alt="" loading="lazy" decoding="async"><?php endforeach; ?></div><?php endif; ?></div>
					</article>
					<?php $sb_eager = false; ?>
				<?php endforeach; ?>
				</div>
			<?php else : ?>
				<p class="td-empty"><?php echo esc_html( $sb_l['empty'] ); ?> <a data-swap href="<?php echo $sb_url( $sb['clean'] ); ?>"><?php echo esc_html( $sb_l['clear'] ); ?></a></p>
			<?php endif; ?>
				<div class="td-page"><?php if ( '' !== $sb['next'] ) : ?><a href="<?php echo $sb_url( $sb['next'] ); ?>"><?php echo esc_html( $sb_l['more_c'] ); ?> <?php echo $sb_icon( 'M12 3v18m-7-7 7 7 7-7' ); ?></a><?php endif; ?></div>
			</div>
		</div>
	</section>
</div>
</main>
