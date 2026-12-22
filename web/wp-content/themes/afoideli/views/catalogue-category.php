<?php
/**
 * The main element of a catalogue category page (docs/design/pages/CATALOGUE_CATEGORY.md, D-216), printed from its model
 * (afoideli_catpage_model() in inc/catalogue-category.php), on the tiles category's structure and classes. Complete
 * without script: the filters, the later pages and every card are links.
 *
 * Expects $afoideli_cc, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_cc_l     = $afoideli_cc['labels'];
$afoideli_cc_p     = $afoideli_cc['products'];
$afoideli_cc_sets  = $afoideli_cc['collections'];
$afoideli_cc_n     = count( $afoideli_cc_sets );
$afoideli_cc_shape = 1 === $afoideli_cc_n ? 'one' : ( $afoideli_cc_n < 4 ? 'few' : 'many' );
?><main id="main" class="site-main td cc" data-afd="EnquirySiteProvider" data-afd-i="0">
<div class="td-in">
	<div class="td-top"><nav class="td-trail type-body-sm" aria-label="<?php echo esc_attr( $afoideli_cc['trail'] ); ?>">
		<a href="<?php echo esc_url( afoideli_url( $afoideli_cc['home']['path'] ) ); ?>"><?php echo esc_html( $afoideli_cc['home']['label'] ); ?></a> <span aria-hidden="true">/</span>
		<?php if ( null !== $afoideli_cc['sub'] ) : ?><a href="<?php echo esc_url( afoideli_url( $afoideli_cc['base'] ) ); ?>"><?php echo esc_html( $afoideli_cc['name'] ); ?></a> <span aria-hidden="true">/</span><?php endif; ?><span aria-current="page"><?php echo esc_html( null === $afoideli_cc['sub'] ? $afoideli_cc['name'] : $afoideli_cc['sub']['name'] ); ?></span>
	</nav></div>
	<div class="td-intro">
		<h1 class="type-h1"><?php echo esc_html( $afoideli_cc['name'] ); ?><?php if ( null !== $afoideli_cc['sub'] ) : ?> <span><?php echo esc_html( $afoideli_cc['sub']['name'] ); ?></span><?php endif; ?></h1>
		<nav class="cc-jump" aria-label="<?php echo esc_attr( afoideli_word( $afoideli_cc['lang'], 'site.common.onThisPage', 'en' === $afoideli_cc['lang'] ? 'On this page' : 'Σε αυτή τη σελίδα' ) ); ?>"><?php foreach ( afoideli_catpage_counts( $afoideli_cc ) as $afoideli_cc_i => $afoideli_cc_count ) : ?><a href="#<?php echo 0 === $afoideli_cc_i && $afoideli_cc_n > 0 ? 'collections' : ( $afoideli_cc_p['scope'] > 0 ? 'products' : 'colours' ); ?>"><?php echo esc_html( $afoideli_cc_count ); ?></a><?php endforeach; ?></nav>
	</div>
<?php if ( $afoideli_cc_n > 0 ) : ?>
	<section id="collections" class="td-set cc-sets cc-sets--<?php echo esc_attr( $afoideli_cc_shape ); ?>" aria-labelledby="collections-title">
		<h2 id="collections-title" class="cc-title type-h2"><?php echo esc_html( 1 === $afoideli_cc_n ? $afoideli_cc_l['collection'] : $afoideli_cc_l['collections'] ); ?></h2>
		<div class="td-grid" style="--n:<?php echo esc_attr( (string) $afoideli_cc_n ); ?>">
<?php afoideli_catpage_print( $afoideli_cc_sets, $afoideli_cc_l, afoideli_catpage_sizes( $afoideli_cc_n ), true ); ?>
		</div>
	</section>
<?php endif; ?>
<?php if ( array() !== $afoideli_cc['colours'] ) : ?>
	<section id="colours" class="td-set cc-colours" aria-labelledby="colours-title">
		<h2 id="colours-title" class="cc-title type-h2"><?php echo esc_html( $afoideli_cc_l['colours'] ); ?></h2>
	<?php foreach ( $afoideli_cc['colours'] as $afoideli_cc_t ) : ?>
		<?php if ( count( $afoideli_cc['colours'] ) > 1 ) : ?>
		<div class="cc-tone">
			<div class="td-owner type-brand-label"><a href="<?php echo esc_url( afoideli_url( $afoideli_cc_t['brand']['path'] ) ); ?>"><?php echo esc_html( $afoideli_cc_t['brand']['name'] ); ?></a></div>
			<h3 class="type-h3"><a href="<?php echo esc_url( afoideli_url( $afoideli_cc_t['path'] ) ); ?>"><?php echo esc_html( $afoideli_cc_t['name'] ); ?></a></h3>
			<?php if ( $afoideli_cc_t['total'] > count( $afoideli_cc_t['cards'] ) ) : ?><a class="cc-every" aria-label="<?php echo esc_attr( $afoideli_cc_l['every'] . ' (' . $afoideli_cc_t['total'] . '), ' . $afoideli_cc_t['name'] ); ?>" href="<?php echo esc_url( afoideli_url( $afoideli_cc_t['path'] . '#range' ) ); ?>"><?php echo esc_html( $afoideli_cc_l['every'] . ' (' . $afoideli_cc_t['total'] . ')' ); ?></a><?php else : ?><p><?php echo esc_html( afoideli_family_count( $afoideli_cc_l, 'colour', $afoideli_cc_t['total'] ) ); ?></p><?php endif; ?>
		</div>
		<?php endif; ?>
		<div class="td-grid"<?php echo 0 === count( $afoideli_cc_t['cards'] ) % 3 && 0 !== count( $afoideli_cc_t['cards'] ) % 4 ? ' data-threes' : ''; ?>>
<?php afoideli_catpage_print( $afoideli_cc_t['cards'], $afoideli_cc_l, afoideli_tiles_sizes() ); ?>
		</div>
	<?php endforeach; ?>
	</section>
<?php endif; ?>
<?php if ( $afoideli_cc_p['scope'] > 0 ) : ?>
	<section id="products" class="td-set cc-products" aria-labelledby="products-title">
		<div class="cc-head">
			<h2 id="products-title" class="cc-title type-h2"><?php echo esc_html( $afoideli_cc_l['products'] ); ?></h2>
			<p class="cc-count" role="status"><?php echo esc_html( afoideli_family_count( $afoideli_cc_l, 'prod', $afoideli_cc_p['total'] ) ); ?></p>
		</div>
	<?php if ( array() !== $afoideli_cc['groups'] ) : ?>
		<nav class="cc-filters" aria-label="<?php echo esc_attr( $afoideli_cc_l['filters'] ); ?>">
		<?php foreach ( $afoideli_cc['groups'] as $afoideli_cc_g ) : ?>
			<div class="cc-group" role="group" aria-label="<?php echo esc_attr( $afoideli_cc_g['label'] ); ?>"><span class="cc-label" aria-hidden="true"><?php echo esc_html( $afoideli_cc_g['label'] ); ?></span><div class="cc-chips">
			<?php foreach ( $afoideli_cc_g['choices'] as $afoideli_cc_c ) : ?>
				<a href="<?php echo esc_url( afoideli_url( $afoideli_cc_c['path'] ) ); ?>"<?php echo $afoideli_cc_c['current'] ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $afoideli_cc_c['text'] ); ?></a>
			<?php endforeach; ?>
			</div></div>
		<?php endforeach; ?>
		</nav>
	<?php endif; ?>
		<p class="td-error" role="alert" hidden><?php echo esc_html( $afoideli_cc_l['failed'] ); ?></p>
	<?php if ( array() !== $afoideli_cc_p['cards'] ) : ?>
		<div class="td-grid">
<?php afoideli_catpage_print( $afoideli_cc_p['cards'], $afoideli_cc_l, afoideli_tiles_sizes(), 0 === $afoideli_cc_n ); ?>
		</div>
	<?php else : ?>
		<p class="td-empty"><?php echo esc_html( $afoideli_cc_l['empty'] ); ?> <a href="<?php echo esc_url( afoideli_url( $afoideli_cc['path'] . '#products' ) ); ?>"><?php echo esc_html( $afoideli_cc_l['clear'] ); ?></a></p>
	<?php endif; ?>
		<div class="td-page"><?php if ( '' !== $afoideli_cc_p['next'] ) : ?><a href="<?php echo esc_url( afoideli_url( $afoideli_cc_p['next'] ) ); ?>"><?php echo esc_html( $afoideli_cc_l['more'] ); ?> <svg class="ad-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 3v18m-7-7 7 7 7-7"/></svg></a><?php endif; ?>
			<?php if ( $afoideli_cc_p['total'] > $afoideli_cc['batch'] ) : ?><span class="type-body-sm"><?php echo esc_html( ( $afoideli_cc_p['offset'] + count( $afoideli_cc_p['cards'] ) ) . ' ' . $afoideli_cc_l['of'] . ' ' . $afoideli_cc_p['total'] ); ?></span><?php endif; ?></div>
	</section>
<?php endif; ?>
	<section class="td-makers" id="makers">
		<h2 class="type-h3"><?php echo esc_html( $afoideli_cc_l['brands'] ); ?></h2>
		<div><?php foreach ( $afoideli_cc['makers'] as $afoideli_cc_maker ) : ?><a href="<?php echo esc_url( afoideli_url( $afoideli_cc_maker['path'] ) ); ?>"><?php echo esc_html( $afoideli_cc_maker['name'] ); ?> <svg class="ad-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M5 19 19 5M6 5h13v13"/></svg></a>
		<?php endforeach; ?></div>
	</section>
</div>
<div class="ad-wrap"><?php echo afoideli_family_assist_html( $afoideli_cc['assist'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div>
</main>
