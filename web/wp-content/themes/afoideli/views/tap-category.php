<?php
/**
 * The main element of the taps category page (docs/design/pages/TAP_CATEGORY.md), printed from its model
 * (afoideli_tcat_model() in inc/tap-category.php). The structure, class names and data attributes are those of the
 * approved proposal (docs/design/proposals/tap-category/), with its prefix `tc` written `tcat`, so that its script ports
 * without changing this markup; every text and number comes from the records, every interface word from
 * afoideli_tcat_labels() or the site's messages. Without script the page is complete: every collection and every
 * product is a card with a link to its own page, in this HTML.
 *
 * Expects $afoideli_tcat, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_tcat_m = $afoideli_tcat;
$afoideli_tcat_l = $afoideli_tcat_m['labels'];

$afoideli_tcat_plus = '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M10 3.5v13M3.5 10h13"></path></svg>';
$afoideli_tcat_cal  = '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M3 4.75h14v12.5H3zM3 8.25h14M6.75 2.5v4M13.25 2.5v4"></path></svg>';

/**
 * A card's picture in its frame, or the frame's placeholder with its words.
 *
 * @param array  $picture afoideli_tcat_picture().
 * @param string $frame   The frame's classes.
 * @param bool   $first   Whether it is the first picture of the page (loaded at once).
 * @param string $pending «Εικόνα σε αναμονή».
 */
$afoideli_tcat_media = static function ( $picture, $frame, $first, $pending ) {
	if ( '' === $picture['url'] ) {
		echo '<div class="ad-media ' . esc_attr( $frame ) . ' ad-media--empty"><span class="ad-media__msg">' . esc_html( $pending ) . '</span></div>';
		return;
	}
	echo '<div class="ad-media ' . esc_attr( $frame ) . '"><img src="' . esc_url( $picture['url'] ) . '"';
	if ( $picture['width'] > 0 && $picture['height'] > 0 ) {
		echo ' width="' . esc_attr( (string) $picture['width'] ) . '" height="' . esc_attr( (string) $picture['height'] ) . '"';
	}
	echo ' alt="' . esc_attr( $picture['alt'] ) . '"';
	echo $first ? ' loading="eager" fetchpriority="high"' : ' loading="lazy"';
	echo ' decoding="async"';
	if ( '' !== $picture['position'] ) {
		echo ' style="object-position:' . esc_attr( $picture['position'] ) . '"';
	}
	echo '></div>';
};

$afoideli_tcat_brands = array();
foreach ( $afoideli_tcat_m['brands'] as $afoideli_tcat_b ) {
	$afoideli_tcat_brands[] = null !== $afoideli_tcat_b['path']
		? '<a href="' . esc_url( afoideli_url( $afoideli_tcat_b['path'] ) ) . '">' . esc_html( $afoideli_tcat_b['name'] ) . '</a>'
		: esc_html( $afoideli_tcat_b['name'] );
}
$afoideli_tcat_sets = array();
foreach ( $afoideli_tcat_m['collections'] as $afoideli_tcat_c ) {
	$afoideli_tcat_sets[ $afoideli_tcat_c['id'] ] = $afoideli_tcat_c['brand']['name'] . ' · ' . $afoideli_tcat_c['name'];
}
$afoideli_tcat_first = true;
?><main id="main" class="site-main" data-afd="EnquirySiteProvider" data-afd-i="0">
<div class="tcat ad-wrap">
<nav class="crumb" aria-label="<?php echo esc_attr( $afoideli_tcat_m['trail'] ); ?>"><ol><li class="crumb-parent"><a href="<?php echo esc_url( afoideli_url( $afoideli_tcat_m['home']['path'] ) ); ?>"><?php echo esc_html( $afoideli_tcat_m['home']['label'] ); ?></a></li><li aria-current="page"><span><?php echo esc_html( $afoideli_tcat_m['name'] ); ?></span></li></ol></nav>
<header class="tcat-intro">
	<div class="tcat-heading">
		<h1 class="ad-h1"><?php echo esc_html( $afoideli_tcat_m['name'] ); ?></h1>
		<?php if ( '' !== $afoideli_tcat_m['intro'] ) : ?>
		<p class="ad-body-lg"><?php echo wp_kses( sprintf( esc_html( $afoideli_tcat_m['intro'] ), afoideli_tcat_series( $afoideli_tcat_brands, $afoideli_tcat_l ) ), array( 'a' => array( 'href' => true ) ) ); ?></p>
		<?php endif; ?>
	</div>
	<?php if ( array() !== $afoideli_tcat_m['uses'] ) : ?>
	<div class="tcat-uses tcat-js" role="group" aria-label="<?php echo esc_attr( $afoideli_tcat_l['uses'] ); ?>">
		<?php foreach ( $afoideli_tcat_m['uses'] as $afoideli_tcat_u ) : ?>
		<button type="button" class="tcat-use" data-use="<?php echo esc_attr( $afoideli_tcat_u['id'] ); ?>" aria-pressed="false" aria-controls="products">
			<?php
			if ( null !== $afoideli_tcat_u['picture'] ) {
				$afoideli_tcat_media( array_merge( $afoideli_tcat_u['picture'], array( 'alt' => '' ) ), 'ad-media--1x1 ad-media--contain', false, '' );
			} else {
				echo '<span class="ad-media ad-media--1x1 ad-media--empty"></span>';
			}
			?>
			<span class="tcat-label"><?php echo esc_html( $afoideli_tcat_u['label'] ); ?></span>
		</button>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
</header>
<div class="tcat-tools tcat-js">
	<div class="tcat-views" role="tablist" aria-label="<?php echo esc_attr( $afoideli_tcat_l['views'] ); ?>">
		<button type="button" id="by-collection" role="tab" aria-selected="true" aria-controls="collections"><?php echo esc_html( $afoideli_tcat_l['collections'] ); ?> <span class="ad-caption"><?php echo esc_html( (string) count( $afoideli_tcat_m['collections'] ) ); ?></span></button>
		<button type="button" id="by-product" role="tab" aria-selected="false" aria-controls="products" tabindex="-1"><?php echo esc_html( $afoideli_tcat_l['products'] ); ?> <span class="ad-caption"><?php echo esc_html( (string) count( $afoideli_tcat_m['products'] ) ); ?></span></button>
	</div>
	<button type="button" class="ad-btn" id="filters" aria-expanded="false" aria-controls="criteria"><?php echo esc_html( $afoideli_tcat_l['filters'] ); ?></button>
</div>
<div id="criteria" hidden>
	<?php if ( count( $afoideli_tcat_m['brands'] ) >= 2 ) : ?>
	<fieldset class="ad-fieldset">
		<legend><?php echo esc_html( $afoideli_tcat_l['brand'] ); ?></legend>
		<div class="tcat-makers">
			<?php foreach ( $afoideli_tcat_m['brands'] as $afoideli_tcat_b ) : ?>
			<label class="ad-check"><input type="checkbox" name="maker" value="<?php echo esc_attr( $afoideli_tcat_b['id'] ); ?>"><span><?php echo esc_html( $afoideli_tcat_b['name'] ); ?></span></label>
			<?php endforeach; ?>
		</div>
	</fieldset>
	<?php endif; ?>
	<?php if ( count( $afoideli_tcat_sets ) >= 2 ) : ?>
	<label class="ad-field"><span class="ad-field__label"><?php echo esc_html( $afoideli_tcat_l['collection'] ); ?></span>
		<select class="ad-input" id="series"><option value=""><?php echo esc_html( $afoideli_tcat_l['all'] ); ?></option><?php foreach ( $afoideli_tcat_sets as $afoideli_tcat_id => $afoideli_tcat_label ) : ?><option value="<?php echo esc_attr( $afoideli_tcat_id ); ?>"><?php echo esc_html( $afoideli_tcat_label ); ?></option><?php endforeach; ?></select>
	</label>
	<?php endif; ?>
	<label class="ad-field"><span class="ad-field__label"><?php echo esc_html( $afoideli_tcat_l['reference'] ); ?></span>
		<input id="reference" type="text" class="ad-input" autocomplete="off" spellcheck="false"<?php echo '' !== $afoideli_tcat_m['example'] ? ' placeholder="' . esc_attr( $afoideli_tcat_m['example'] ) . '"' : ''; ?>>
	</label>
	<button type="button" class="ad-btn" id="apply"><?php echo esc_html( $afoideli_tcat_l['apply'] ); ?></button>
</div>
<div class="tcat-active" hidden>
	<div class="ad-chiprow"></div>
	<button type="button" class="ad-btn ad-btn--secondary" id="clear" data-remove="<?php echo esc_attr( $afoideli_tcat_l['remove'] ); ?>"><?php echo esc_html( $afoideli_tcat_l['clear'] ); ?></button>
</div>
<p role="status" aria-atomic="true" class="ad-sr" id="count"></p>
<p id="empty" class="ad-body-lg" hidden><?php echo esc_html( $afoideli_tcat_l['empty'] ); ?></p>
<p id="unassigned" class="ad-body-lg" hidden><?php echo esc_html( $afoideli_tcat_l['unassigned'] ); ?> <button type="button" class="ad-btn"><?php echo esc_html( $afoideli_tcat_l['see_products'] ); ?></button></p>
<section id="collections" class="tcat-panel" aria-labelledby="collections-name">
	<h2 class="ad-h3" id="collections-name"><?php echo esc_html( $afoideli_tcat_l['collections'] ); ?></h2>
	<div class="ad-grid ad-grid--collections">
		<?php foreach ( $afoideli_tcat_m['collections'] as $afoideli_tcat_c ) : ?>
		<article class="ad-card ad-card--collection" data-brand="<?php echo esc_attr( $afoideli_tcat_c['brand']['id'] ); ?>" data-set="<?php echo esc_attr( $afoideli_tcat_c['id'] ); ?>">
			<div class="ad-card__media">
				<?php
				$afoideli_tcat_media( $afoideli_tcat_c['picture'], 'ad-media--4x5', $afoideli_tcat_first && '' !== $afoideli_tcat_c['picture']['url'], $afoideli_tcat_l['pending'] );
				$afoideli_tcat_first = $afoideli_tcat_first && '' === $afoideli_tcat_c['picture']['url'];
				?>
				<button type="button" class="ad-savebtn site-savebtn" aria-pressed="false" aria-label="<?php echo esc_attr( $afoideli_tcat_l['save'] . ': ' . $afoideli_tcat_c['name'] ); ?>" data-afd="SaveToggle" data-afd-i="<?php echo esc_attr( (string) $afoideli_tcat_c['save'] ); ?>"><?php echo $afoideli_tcat_plus; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			</div>
			<div class="ad-card__body">
				<p class="ad-card__brand"><?php echo esc_html( $afoideli_tcat_c['brand']['name'] ); ?></p>
				<h3 class="ad-card__name"><a href="<?php echo esc_url( afoideli_url( $afoideli_tcat_c['path'] ) ); ?>"><?php echo esc_html( $afoideli_tcat_c['name'] ); ?></a></h3>
				<?php if ( '' !== $afoideli_tcat_c['summary'] ) : ?>
				<p class="ad-card__desc"><?php echo esc_html( $afoideli_tcat_c['summary'] ); ?></p>
				<?php endif; ?>
				<ul class="ad-facts"><?php foreach ( $afoideli_tcat_c['facts'] as $afoideli_tcat_f ) : ?><li><?php echo esc_html( $afoideli_tcat_f ); ?></li><?php endforeach; ?></ul>
			</div>
		</article>
		<?php endforeach; ?>
	</div>
</section>
<section id="products" class="tcat-panel" aria-labelledby="products-name">
	<h2 class="ad-h3" id="products-name"><?php echo esc_html( $afoideli_tcat_l['products'] ); ?></h2>
	<div class="ad-grid ad-grid--models">
		<?php foreach ( $afoideli_tcat_m['products'] as $afoideli_tcat_p ) : ?>
		<article class="ad-card ad-card--model" data-brand="<?php echo esc_attr( $afoideli_tcat_p['brand']['id'] ); ?>" data-set="<?php echo esc_attr( $afoideli_tcat_p['set'] ); ?>" data-uses="<?php echo esc_attr( implode( ' ', $afoideli_tcat_p['uses'] ) ); ?>" data-find="<?php echo esc_attr( $afoideli_tcat_p['find'] ); ?>">
			<div class="ad-card__media">
				<?php $afoideli_tcat_media( $afoideli_tcat_p['picture'], 'ad-media--1x1' . ( $afoideli_tcat_p['contain'] ? ' ad-media--contain' : '' ), false, $afoideli_tcat_l['pending'] ); ?>
				<button type="button" class="ad-savebtn site-savebtn" aria-pressed="false" aria-label="<?php echo esc_attr( $afoideli_tcat_l['save'] . ': ' . $afoideli_tcat_p['reference'] ); ?>" data-afd="SaveToggle" data-afd-i="<?php echo esc_attr( (string) $afoideli_tcat_p['save'] ); ?>"><?php echo $afoideli_tcat_plus; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			</div>
			<div class="ad-card__body">
				<p class="ad-card__brand"><?php echo esc_html( $afoideli_tcat_p['line'] ); ?></p>
				<h3 class="ad-card__name"><a href="<?php echo esc_url( afoideli_url( $afoideli_tcat_p['path'] ) ); ?>"><?php echo esc_html( $afoideli_tcat_p['reference'] ); ?></a></h3>
				<?php if ( '' !== $afoideli_tcat_p['type'] ) : ?>
				<p class="ad-card__desc"><?php echo esc_html( $afoideli_tcat_p['type'] ); ?></p>
				<?php endif; ?>
				<?php if ( array() !== $afoideli_tcat_p['facts'] ) : ?>
				<ul class="ad-facts"><?php foreach ( $afoideli_tcat_p['facts'] as $afoideli_tcat_f ) : ?><li><?php echo esc_html( $afoideli_tcat_f ); ?></li><?php endforeach; ?></ul>
				<?php endif; ?>
			</div>
		</article>
		<?php endforeach; ?>
	</div>
	<div class="tcat-bottom" hidden data-of="<?php echo esc_attr( $afoideli_tcat_l['of'] ); ?>">
		<button type="button" class="ad-btn" id="more"><?php echo esc_html( $afoideli_tcat_l['more'] ); ?></button>
		<span class="ad-caption"></span>
	</div>
</section>
<template id="pending"><span class="ad-media__msg"><?php echo esc_html( $afoideli_tcat_l['pending'] ); ?></span></template>
</div>
<div class="ad-wrap"><aside class="ad-assist"><?php if ( '' !== $afoideli_tcat_m['assist']['title'] || '' !== $afoideli_tcat_m['assist']['body'] ) : ?><div class="ad-stack" style="--ad-stack:8px"><?php if ( '' !== $afoideli_tcat_m['assist']['title'] ) : ?><h2 class="ad-h3"><?php echo esc_html( $afoideli_tcat_m['assist']['title'] ); ?></h2><?php endif; ?><?php if ( '' !== $afoideli_tcat_m['assist']['body'] ) : ?><p class="ad-body-sm ad-measure"><?php echo esc_html( $afoideli_tcat_m['assist']['body'] ); ?></p><?php endif; ?></div><?php endif; ?><div class="ad-btnrow"><a class="ad-btn ad-btn--secondary" href="<?php echo esc_url( afoideli_url( $afoideli_tcat_m['assist']['path'] ) ); ?>"><?php echo $afoideli_tcat_cal; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $afoideli_tcat_m['assist']['action'] ); ?></span></a></div></aside></div>
</main>
