<?php
/**
 * The main element of wellness and of each of its uses (docs/design/pages/CATALOGUE_CATEGORY.md, "D-223"), printed from
 * its model (afoideli_catviews_wellness()): the category opens on its uses, then its models; a use on its collections,
 * then its models, then the other uses. Complete without script.
 *
 * Expects $afoideli_cc, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_cu      = $afoideli_cc;
$afoideli_cu_l    = $afoideli_cu['labels'];
$afoideli_cu_p    = $afoideli_cu['products'];
$afoideli_cu_go   = '<svg class="ad-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M3 12h17m-7-7 7 7-7 7"/></svg>';
$afoideli_uses      = $afoideli_cu['uses'];
$afoideli_uses_l    = $afoideli_cu_l;
$afoideli_uses_name = $afoideli_cu['name'];
$afoideli_uses_lang = $afoideli_cu['lang'];
?><main id="main" class="site-main td cc cu" data-afd="EnquirySiteProvider" data-afd-i="0">
<div class="td-in">
	<div class="td-top"><nav class="td-trail type-body-sm" aria-label="<?php echo esc_attr( $afoideli_cu['trail'] ); ?>"><a href="<?php echo esc_url( afoideli_url( $afoideli_cu['home']['path'] ) ); ?>"><?php echo esc_html( $afoideli_cu['home']['label'] ); ?></a> <span aria-hidden="true">/</span> <?php if ( null !== $afoideli_cu['sub'] ) : ?><a href="<?php echo esc_url( afoideli_url( $afoideli_cu['base'] ) ); ?>"><?php echo esc_html( $afoideli_cu['name'] ); ?></a> <span aria-hidden="true">/</span> <?php endif; ?><span aria-current="page"><?php echo esc_html( null === $afoideli_cu['sub'] ? $afoideli_cu['name'] : $afoideli_cu['sub']['name'] ); ?></span></nav></div>
	<h1 class="cu-title"><?php echo esc_html( null === $afoideli_cu['sub'] ? $afoideli_cu['name'] : $afoideli_cu['sub']['name'] ); ?></h1>
<?php
if ( null === $afoideli_cu['sub'] && array() !== $afoideli_uses ) {
	include get_template_directory() . '/views/use-cards.php';
}
?>
<?php if ( null !== $afoideli_cu['sub'] && array() !== $afoideli_cu['collections'] ) : ?>
	<section id="collections" aria-labelledby="collections-title">
		<h2 id="collections-title" class="cc-title type-h2"><?php echo esc_html( $afoideli_cu_l['collections'] ); ?></h2>
		<div class="cu-sets">
		<?php foreach ( $afoideli_cu['collections'] as $afoideli_cu_i => $afoideli_cu_set ) : ?>
			<a class="cu-set" data-id="<?php echo esc_attr( $afoideli_cu_set['id'] ); ?>" href="<?php echo esc_url( afoideli_url( $afoideli_cu_set['open'] ) ); ?>"><span class="cu-photo"><?php if ( '' !== $afoideli_cu_set['picture']['url'] ) : ?><img src="<?php echo esc_url( $afoideli_cu_set['picture']['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_cu_set['picture']['url'], (int) $afoideli_cu_set['picture']['width'], '(max-width: 760px) 100vw, 56vw', 0 !== $afoideli_cu_i ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> width="<?php echo (int) $afoideli_cu_set['picture']['width']; ?>" height="<?php echo (int) $afoideli_cu_set['picture']['height']; ?>" alt="<?php echo esc_attr( $afoideli_cu_set['picture']['alt'] ); ?>" decoding="async"<?php echo 0 === $afoideli_cu_i ? ' fetchpriority="high"' : ' loading="lazy"'; ?>><?php else : ?><span class="ad-media__msg"><?php echo esc_html( $afoideli_cu_l['pending'] ); ?></span><?php endif; ?></span>
				<span class="cu-info"><span><?php echo esc_html( $afoideli_cu_set['brand']['name'] ); ?></span><h3><?php echo esc_html( $afoideli_cu_set['name'] ); ?></h3><span class="cu-go"><?php echo esc_html( $afoideli_cu_l['see'] ) . $afoideli_cu_go; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></span></span></a>
		<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>
<?php if ( $afoideli_cu_p['scope'] > 0 ) : ?>
	<section id="products" class="td-set cc-products" aria-labelledby="products-title">
		<h2 id="products-title" class="cc-title type-h2"><?php echo esc_html( $afoideli_cu_l['models'] ); ?></h2>
	<?php if ( null === $afoideli_cu['sub'] ) : ?>
		<?php foreach ( $afoideli_cu['collections'] as $afoideli_cu_set ) : ?>
		<p class="cs-whole"><a href="<?php echo esc_url( afoideli_url( $afoideli_cu_set['brand']['path'] ) ); ?>"><?php echo esc_html( $afoideli_cu_set['brand']['name'] ); ?></a><i aria-hidden="true"></i><a data-id="<?php echo esc_attr( $afoideli_cu_set['id'] ); ?>" href="<?php echo esc_url( afoideli_url( $afoideli_cu_set['path'] ) ); ?>"><?php echo esc_html( $afoideli_cu_set['name'] ) . $afoideli_cu_go; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></a></p>
		<?php endforeach; ?>
	<?php endif; ?>
	<?php if ( count( $afoideli_cu['groups'] ) > 0 && $afoideli_cu_p['scope'] > $afoideli_cu['batch'] ) : ?>
		<nav class="cc-filters" aria-label="<?php echo esc_attr( $afoideli_cu_l['filters'] ); ?>"><?php foreach ( $afoideli_cu['groups'] as $afoideli_cu_g ) : ?><div class="cc-group" role="group" aria-label="<?php echo esc_attr( $afoideli_cu_g['label'] ); ?>"><span class="cc-label" aria-hidden="true"><?php echo esc_html( $afoideli_cu_g['label'] ); ?></span><div class="cc-chips"><?php foreach ( $afoideli_cu_g['choices'] as $afoideli_cu_c ) : ?><a href="<?php echo esc_url( afoideli_url( $afoideli_cu_c['path'] ) ); ?>"<?php echo $afoideli_cu_c['current'] ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $afoideli_cu_c['text'] ); ?></a><?php endforeach; ?></div></div><?php endforeach; ?></nav>
	<?php endif; ?>
		<p class="td-error" role="alert" hidden><?php echo esc_html( $afoideli_cu_l['failed'] ); ?></p>
		<div class="td-grid cu-models"><?php afoideli_catpage_print( $afoideli_cu_p['cards'], $afoideli_cu_l, afoideli_tiles_sizes() ); ?></div>
		<div class="td-page"><?php if ( '' !== $afoideli_cu_p['next'] ) : ?><a href="<?php echo esc_url( afoideli_url( $afoideli_cu_p['next'] ) ); ?>"><?php echo esc_html( $afoideli_cu_l['more'] ); ?></a><?php endif; ?></div>
	</section>
<?php endif; ?>
<?php
if ( null !== $afoideli_cu['sub'] && array() !== $afoideli_uses ) {
	include get_template_directory() . '/views/use-cards.php';
}
?>
</div>
<div class="ad-wrap"><?php echo afoideli_family_assist_html( $afoideli_cu['assist'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div>
</main>
