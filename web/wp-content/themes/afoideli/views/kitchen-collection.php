<?php
/**
 * The main element of a kitchen collection's page (docs/design/pages/KITCHEN_COLLECTION.md), printed from its model
 * (afoideli_kc_model() in inc/kitchen-collection.php). The structure and class names are those of the final design
 * (docs/design/proposals/catalogue-category/kitchens/poetica.html, #159); every text comes from the record or the listing
 * tables, every interface word from afoideli_kc_labels(). Without script every variation is on the page with its link,
 * and the layouts are plain links; the script turns them into one choice.
 *
 * Expects $afoideli_kc, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_kc_m     = $afoideli_kc;
$afoideli_kc_l     = $afoideli_kc_m['labels'];
$afoideli_kc_lang  = $afoideli_kc_m['lang'];
$afoideli_kc_trail = afoideli_word( $afoideli_kc_lang, 'site.shell.breadcrumb', 'en' === $afoideli_kc_lang ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' );
$afoideli_kc_here  = afoideli_url( $afoideli_kc_m['base'] );
?><main id="main" class="site-main k-page" data-page="model" data-afd="EnquirySiteProvider" data-afd-i="0" data-id="<?php echo esc_attr( $afoideli_kc_m['id'] ); ?>" data-name="<?php echo esc_attr( $afoideli_kc_m['name'] ); ?>" data-brand="<?php echo esc_attr( $afoideli_kc_m['brand']['name'] ); ?>">
<div class="k">
<div class="k-pad k-model-top">
	<nav class="k-trail" aria-label="<?php echo esc_attr( $afoideli_kc_trail ); ?>">
<?php foreach ( array_slice( $afoideli_kc_m['crumbs'], 1 ) as $afoideli_kc_crumb ) : ?>
	<?php if ( null === $afoideli_kc_crumb['path'] ) : ?>
		<span aria-current="page"><?php echo esc_html( $afoideli_kc_crumb['label'] ); ?></span>
	<?php else : ?>
		<a href="<?php echo esc_url( afoideli_url( $afoideli_kc_crumb['path'] ) ); ?>"><?php echo esc_html( $afoideli_kc_crumb['label'] ); ?></a><i aria-hidden="true">/</i>
	<?php endif; ?>
<?php endforeach; ?>
	</nav>
	<div class="k-model-intro">
		<div>
			<p class="k-rule"><a class="k-brand k-label" href="<?php echo esc_url( afoideli_url( $afoideli_kc_m['brand']['path'] ) ); ?>"><?php echo esc_html( $afoideli_kc_m['brand']['name'] ); ?></a></p>
			<h1><?php echo esc_html( $afoideli_kc_m['name'] ); ?></h1>
		</div>
		<div>
<?php if ( '' !== $afoideli_kc_m['intro'] ) : ?>
			<p><?php echo esc_html( afoideli_family_nbsp( $afoideli_kc_m['intro'] ) ); ?></p>
<?php endif; ?>
<?php if ( '' !== $afoideli_kc_m['credit'] || array() !== $afoideli_kc_m['highlights'] ) : ?>
			<div class="k-meta">
	<?php if ( '' !== $afoideli_kc_m['credit'] ) : ?>
				<span><?php echo esc_html( $afoideli_kc_m['credit'] ); ?></span>
	<?php endif; ?>
	<?php if ( array() !== $afoideli_kc_m['highlights'] ) : ?>
				<a href="#materials"><?php echo esc_html( $afoideli_kc_l['materials'] ); ?></a>
	<?php endif; ?>
			</div>
<?php endif; ?>
		</div>
	</div>
</div>
<?php if ( array() !== $afoideli_kc_m['rooms'] ) : ?>
<section class="k-range k-pad" id="rooms" aria-labelledby="k-rooms-title">
	<div class="k-tools">
		<h2 id="k-rooms-title"><?php echo esc_html( $afoideli_kc_l['variations'] ); ?> <span class="k-total" role="status"><?php echo esc_html( (string) $afoideli_kc_m['shown'] ); ?></span></h2>
	<?php if ( array() !== $afoideli_kc_m['layouts'] ) : ?>
		<fieldset class="k-filter k-js"<?php echo $afoideli_kc_m['whole'] ? '' : ' data-goes'; ?>><legend class="ad-sr"><?php echo esc_html( $afoideli_kc_l['layout'] ); ?></legend>
			<label><input type="radio" name="layout" value="all" autocomplete="off"<?php echo '' === $afoideli_kc_m['asked'] ? ' checked' : ''; ?>><span><?php echo esc_html( $afoideli_kc_l['all'] ); ?></span></label>
		<?php foreach ( $afoideli_kc_m['layouts'] as $afoideli_kc_layout ) : ?>
			<label><input type="radio" name="layout" value="<?php echo esc_attr( $afoideli_kc_layout ); ?>" autocomplete="off"<?php echo $afoideli_kc_layout === $afoideli_kc_m['asked'] ? ' checked' : ''; ?>><span><?php echo afoideli_kc_icon( $afoideli_kc_layout ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed drawing. ?><?php echo esc_html( AFOIDELI_KITCHEN_LAYOUTS[ $afoideli_kc_layout ][ $afoideli_kc_lang ] ); ?></span></label>
		<?php endforeach; ?>
		</fieldset>
		<noscript><nav class="k-filter" aria-label="<?php echo esc_attr( $afoideli_kc_l['layout'] ); ?>">
			<a href="<?php echo esc_url( $afoideli_kc_here . '#rooms' ); ?>"<?php echo '' === $afoideli_kc_m['asked'] ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $afoideli_kc_l['all'] ); ?></a>
		<?php foreach ( $afoideli_kc_m['layouts'] as $afoideli_kc_layout ) : ?>
			<a href="<?php echo esc_url( $afoideli_kc_here . '?layout=' . $afoideli_kc_layout . '#rooms' ); ?>"<?php echo $afoideli_kc_layout === $afoideli_kc_m['asked'] ? ' aria-current="true"' : ''; ?>><?php echo esc_html( AFOIDELI_KITCHEN_LAYOUTS[ $afoideli_kc_layout ][ $afoideli_kc_lang ] ); ?></a>
		<?php endforeach; ?>
		</nav></noscript>
	<?php endif; ?>
	</div>
	<div class="k-grid">
	<?php foreach ( $afoideli_kc_m['rooms'] as $afoideli_kc_room ) : ?>
		<article class="k-card" id="<?php echo esc_attr( $afoideli_kc_room['id'] ); ?>" data-plan="<?php echo esc_attr( $afoideli_kc_room['layout'] ); ?>"<?php echo $afoideli_kc_room['shown'] ? '' : ' hidden'; ?>>
			<a href="<?php echo esc_url( afoideli_url( $afoideli_kc_room['path'] ) ); ?>">
				<div class="k-photo"><?php echo afoideli_kc_img( $afoideli_kc_room['picture'], afoideli_kc_sizes()['card'], array( 'pending' => $afoideli_kc_l['pending'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div>
				<div class="k-caption"><h3><?php echo esc_html( $afoideli_kc_room['name'] ); ?></h3><?php if ( '' !== $afoideli_kc_room['type'] ) : ?><span><?php echo esc_html( $afoideli_kc_room['type'] ); ?></span><?php endif; ?></div>
		<?php if ( '' !== $afoideli_kc_room['palette'] ) : ?>
				<p><?php echo esc_html( $afoideli_kc_room['palette'] ); ?></p>
		<?php endif; ?>
			</a>
			<?php echo afoideli_kc_save_button( $afoideli_kc_room['save'], $afoideli_kc_room['label'], $afoideli_kc_l, $afoideli_kc_lang ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
		</article>
	<?php endforeach; ?>
	<?php if ( $afoideli_kc_m['showroom'] ) : ?>
		<aside class="k-browse-invite"<?php echo $afoideli_kc_m['alone'] ? '' : ' hidden'; ?>><p class="k-rule k-label"><?php echo esc_html( $afoideli_kc_l['study'] ); ?></p>
			<h3><?php echo esc_html( $afoideli_kc_l['plan_title'] ); ?></h3>
			<p><?php echo esc_html( afoideli_family_nbsp( $afoideli_kc_l['plan_text'] ) ); ?></p>
			<a class="k-link" href="#enquiry" data-ask="showroom"><?php echo esc_html( $afoideli_kc_l['appointment'] ); ?></a></aside>
	<?php endif; ?>
	</div>
	<?php if ( null !== $afoideli_kc_m['pages']['previous'] || null !== $afoideli_kc_m['pages']['next'] ) : ?>
	<nav class="k-pages" aria-label="<?php echo esc_attr( $afoideli_kc_l['variations'] ); ?>">
		<?php if ( null !== $afoideli_kc_m['pages']['previous'] ) : ?>
		<a class="k-link" href="<?php echo esc_url( afoideli_url( $afoideli_kc_m['pages']['previous'] ) ); ?>" rel="prev"><?php echo esc_html( $afoideli_kc_l['previous'] ); ?></a>
		<?php endif; ?>
		<?php if ( null !== $afoideli_kc_m['pages']['next'] ) : ?>
		<a class="k-link" href="<?php echo esc_url( afoideli_url( $afoideli_kc_m['pages']['next'] ) ); ?>" rel="next"><?php echo esc_html( $afoideli_kc_l['more'] ); ?></a>
		<?php endif; ?>
	</nav>
	<?php endif; ?>
</section>
<?php endif; ?>
<?php echo afoideli_kc_materials( $afoideli_kc_m['highlights'], $afoideli_kc_l ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
</div>
<?php
$afoideli_band = $afoideli_kc_m['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
