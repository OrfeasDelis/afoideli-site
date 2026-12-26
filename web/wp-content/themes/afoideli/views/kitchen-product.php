<?php
/**
 * The main element of a kitchen variation's page (inc/kitchen-product.php), in the structure and class names of the final
 * design (docs/design/proposals/catalogue-category/kitchens/poetica-3-1.html, #159). Every text comes from the records or
 * from afoideli_kp_labels(). Without script the photograph stands whole, with the finishes in words beside it.
 *
 * Expects $afoideli_kp, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_kp_l     = $afoideli_kp['labels'];
$afoideli_kp_lang  = $afoideli_kp['lang'];
$afoideli_kp_sizes = afoideli_kp_sizes();
$afoideli_kp_trail = afoideli_word( $afoideli_kp_lang, 'site.shell.breadcrumb', 'en' === $afoideli_kp_lang ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' );
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- afoideli_kc_img(), afoideli_kc_icon(), afoideli_kc_save_button() and afoideli_kc_materials() escape what they print.
?><main id="main" class="site-main k-page" data-page="variation" data-afd="EnquirySiteProvider" data-afd-i="0" data-id="<?php echo esc_attr( $afoideli_kp['id'] ); ?>" data-name="<?php echo esc_attr( $afoideli_kp['label'] ); ?>" data-brand="<?php echo esc_attr( $afoideli_kp['brand']['name'] ); ?>">
<div class="k">
<div class="k-pad k-product">
	<div class="k-navigate"><nav class="k-trail" aria-label="<?php echo esc_attr( $afoideli_kp_trail ); ?>">
<?php foreach ( array_slice( $afoideli_kp['crumbs'], 1 ) as $afoideli_kp_crumb ) : ?>
	<?php if ( null === $afoideli_kp_crumb['path'] ) : ?>
		<span aria-current="page"><?php echo esc_html( $afoideli_kp_crumb['label'] ); ?></span>
	<?php else : ?>
		<a href="<?php echo esc_url( afoideli_url( $afoideli_kp_crumb['path'] ) ); ?>"><?php echo esc_html( $afoideli_kp_crumb['label'] ); ?></a><i aria-hidden="true">/</i>
	<?php endif; ?>
<?php endforeach; ?>
	</nav>
<?php if ( null !== $afoideli_kp['near'] ) : ?>
	<div class="k-siblings">
		<a href="<?php echo esc_url( afoideli_url( $afoideli_kp['near']['before'] ) ); ?>" aria-label="<?php echo esc_attr( $afoideli_kp_l['before'] ); ?>"><?php echo afoideli_kc_icon( 'prev' ); ?></a>
		<span><?php echo esc_html( $afoideli_kp['near']['at'] . ' / ' . $afoideli_kp['near']['total'] ); ?></span>
		<a href="<?php echo esc_url( afoideli_url( $afoideli_kp['near']['after'] ) ); ?>" aria-label="<?php echo esc_attr( $afoideli_kp_l['after'] ); ?>"><?php echo afoideli_kc_icon( 'next' ); ?></a>
	</div>
<?php endif; ?>
	</div>
	<div class="k-present">
	<div class="k-inspector">
		<div class="k-scene"><?php echo afoideli_kc_img( $afoideli_kp['photo'], $afoideli_kp_sizes['scene'], array( 'lazy' => false, 'pending' => $afoideli_kp_l['pending'] ) ); ?>
<?php foreach ( $afoideli_kp['points'] as $afoideli_kp_i => $afoideli_kp_point ) : ?>
			<button type="button" class="k-dot k-js" data-focus="<?php echo esc_attr( (string) $afoideli_kp_i ); ?>" style="left:<?php echo esc_attr( (string) $afoideli_kp_point['x'] ); ?>%;top:<?php echo esc_attr( (string) $afoideli_kp_point['y'] ); ?>%" aria-label="<?php echo esc_attr( $afoideli_kp_point['part'] . ' · ' . $afoideli_kp_point['material'] ); ?>" aria-pressed="false" aria-controls="k-inspect"><span></span></button>
<?php endforeach; ?>
<?php if ( null !== $afoideli_kp['photo'] ) : ?>
			<button type="button" class="k-icon k-js" data-expand aria-haspopup="dialog" aria-label="<?php echo esc_attr( $afoideli_kp_l['enlarge'] ); ?>"><?php echo afoideli_kc_icon( 'expand' ); ?></button>
<?php endif; ?>
		</div>
<?php if ( array() !== $afoideli_kp['points'] ) : ?>
		<div id="k-inspect" class="k-inspect k-js" aria-live="polite">
			<p><?php echo esc_html( $afoideli_kp_l['hint'] ); ?></p>
	<?php foreach ( $afoideli_kp['points'] as $afoideli_kp_i => $afoideli_kp_point ) : ?>
			<div data-tip="<?php echo esc_attr( (string) $afoideli_kp_i ); ?>" hidden><span class="k-label"><?php echo esc_html( $afoideli_kp_point['part'] ); ?></span><strong><?php echo esc_html( $afoideli_kp_point['material'] ); ?></strong></div>
	<?php endforeach; ?>
			<button type="button" class="k-clear" hidden><?php echo esc_html( $afoideli_kp_l['whole'] ); ?></button>
		</div>
<?php endif; ?>
	</div>
	<div class="k-copy k-title">
		<p class="k-rule"><a class="k-brand k-label" href="<?php echo esc_url( afoideli_url( $afoideli_kp['brand']['path'] ) ); ?>"><?php echo esc_html( $afoideli_kp['brand']['name'] ); ?></a></p>
		<h1><?php echo esc_html( $afoideli_kp['name'] ); ?></h1>
<?php if ( '' !== $afoideli_kp['type'] ) : ?>
		<div class="k-type"><?php echo afoideli_kc_icon( $afoideli_kp['layout'] ); ?><?php echo esc_html( $afoideli_kp['type'] ); ?></div>
<?php endif; ?>
<?php if ( '' !== $afoideli_kp['palette'] ) : ?>
		<p><?php echo esc_html( $afoideli_kp['palette'] ); ?></p>
<?php endif; ?>
		<div class="k-actions"><a class="k-link" href="#enquiry" data-ask="<?php echo $afoideli_kp['showroom'] ? 'showroom' : 'info'; ?>"><?php echo esc_html( $afoideli_kp['showroom'] ? $afoideli_kp_l['appointment'] : $afoideli_kp['band']['title'] ); ?></a><?php echo afoideli_kc_save_button( 0, $afoideli_kp['label'], $afoideli_kp_l, $afoideli_kp_lang ); ?></div>
	</div>
	</div>
</div>
<?php echo afoideli_kc_materials( $afoideli_kp['highlights'], $afoideli_kp_l ); ?>
<?php $afoideli_kp_also = $afoideli_kp['also']; ?>
<?php if ( null !== $afoideli_kp_also ) : ?>
<section class="k-next k-pad" aria-labelledby="k-next-title">
	<div><p class="k-rule k-label"><?php echo esc_html( $afoideli_kp_l['also'] ); ?></p>
		<h2 id="k-next-title"><a href="<?php echo esc_url( afoideli_url( $afoideli_kp_also['path'] ) ); ?>"><?php echo esc_html( $afoideli_kp_also['model'] ); ?></a></h2>
	<?php if ( '' !== $afoideli_kp_also['setting'] ) : ?>
		<p><?php echo esc_html( $afoideli_kp_also['setting'] ); ?></p>
	<?php endif; ?>
		<a class="k-link" href="<?php echo esc_url( afoideli_url( $afoideli_kp['all'] ) . '#rooms' ); ?>"><?php echo esc_html( $afoideli_kp_l['every'] ); ?></a></div>
	<a class="k-photo" href="<?php echo esc_url( afoideli_url( $afoideli_kp_also['path'] ) ); ?>" aria-label="<?php echo esc_attr( $afoideli_kp_also['label'] ); ?>"><?php echo afoideli_kc_img( $afoideli_kp_also['picture'], $afoideli_kp_sizes['next'], array( 'pending' => $afoideli_kp_l['pending'] ) ); ?></a>
</section>
<?php elseif ( null !== $afoideli_kp['all'] ) : ?>
<section class="k-pad"><a class="k-link" href="<?php echo esc_url( afoideli_url( $afoideli_kp['all'] ) ); ?>"><?php echo esc_html( $afoideli_kp['name'] ); ?></a></section>
<?php endif; ?>
</div>
<?php if ( null !== $afoideli_kp['photo'] ) : ?>
<dialog class="k k-full" aria-label="<?php echo esc_attr( $afoideli_kp['label'] ); ?>"><button type="button" class="k-icon" data-close aria-label="<?php echo esc_attr( $afoideli_kp_l['close'] ); ?>"><?php echo afoideli_kc_icon( 'close' ); ?></button><img alt="<?php echo esc_attr( $afoideli_kp['photo']['alt'] ); ?>" data-src="<?php echo esc_url( $afoideli_kp['photo']['url'] ); ?>"><p><?php echo esc_html( $afoideli_kp['label'] ); ?></p></dialog>
<?php endif; ?>
<?php
// phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
$afoideli_band = $afoideli_kp['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
