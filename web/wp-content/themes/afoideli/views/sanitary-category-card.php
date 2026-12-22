<?php
/**
 * One card of the sanitary category page (docs/design/pages/SANITARY_CATEGORY.md): a collection's or a product's,
 * printed from a card of the listing tables made ready by afoideli_sanitary_dress() (inc/sanitary-category.php). The one
 * markup of a card: views/sanitary-category.php prints the first batch with it, and every batch the page's script asks
 * for later is printed with it too (D-103, D-107), so a card is the same whenever it arrives.
 *
 * The card is one link: its picture, its name, what it is, its size, its collection and brand. Its swatches are its own
 * finishes; while colours are chosen, the ones of those colours it holds stand in their place.
 *
 * Expects $afoideli_san_card (the card), $afoideli_san_l (the labels) and $afoideli_san_eager (whether its picture is
 * the page's first).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_san_k       = 'product' === $afoideli_san_card['kind'];
$afoideli_san_pic     = $afoideli_san_card['picture'];
$afoideli_san_box     = $afoideli_san_k ? 'ad-media--1x1' . ( $afoideli_san_card['contain'] ? ' ad-media--contain' : '' ) : 'ad-media--4x5';
$afoideli_san_id      = (string) $afoideli_san_card['id'];
$afoideli_san_samples = $afoideli_san_card['picked'] ?? $afoideli_san_card['swatches'];
?>
<article class="ad-card <?php echo $afoideli_san_k ? 'ad-card--model' : 'ad-card--collection'; ?>" data-id="<?php echo esc_attr( $afoideli_san_id ); ?>"<?php echo '' !== ( $afoideli_san_card['finish'] ?? '' ) ? ' data-finish="' . esc_attr( $afoideli_san_card['finish'] ) . '"' : ''; ?> data-brand="<?php echo esc_attr( (string) $afoideli_san_card['brand']['name'] ); ?>">
	<div class="ad-card__media"><?php
	if ( '' !== $afoideli_san_pic['url'] ) {
		echo '<div class="ad-media ' . esc_attr( $afoideli_san_box ) . '"><img src="' . esc_url( $afoideli_san_pic['url'] ) . '"';
		echo afoideli_family_srcset_attrs( $afoideli_san_pic['url'], $afoideli_san_pic['width'], afoideli_sanitary_sizes(), ! $afoideli_san_eager ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
		if ( $afoideli_san_pic['width'] > 0 && $afoideli_san_pic['height'] > 0 ) {
			echo ' width="' . esc_attr( (string) $afoideli_san_pic['width'] ) . '" height="' . esc_attr( (string) $afoideli_san_pic['height'] ) . '"';
		}
		echo ' alt="' . esc_attr( $afoideli_san_pic['alt'] ) . '"';
		echo $afoideli_san_eager ? ' fetchpriority="high" loading="eager"' : ' loading="lazy"';
		echo ' decoding="async"';
		if ( '' !== $afoideli_san_pic['position'] ) {
			echo ' style="object-position:' . esc_attr( $afoideli_san_pic['position'] ) . '"';
		}
		echo '></div>';
	}
	?></div>
	<div class="ad-card__body">
		<h3 class="ad-card__name"><a href="<?php echo esc_url( afoideli_url( $afoideli_san_card['path'] ) ); ?>"><?php echo esc_html( $afoideli_san_card['name'] ); ?></a></h3>
<?php if ( $afoideli_san_k && '' !== $afoideli_san_card['type'] ) : ?>
		<p class="ad-card__type"><?php echo esc_html( $afoideli_san_card['type'] ); ?></p>
<?php endif; ?>
<?php if ( $afoideli_san_k && '' !== $afoideli_san_card['facts'] ) : ?>
		<p class="ad-card__type"><?php echo esc_html( $afoideli_san_card['facts'] ); ?></p>
<?php endif; ?>
		<p class="ad-card__brand"><?php if ( $afoideli_san_k && '' !== $afoideli_san_card['of'] ) : ?><span><?php echo esc_html( $afoideli_san_card['of'] ); ?></span> <?php endif; ?><span><?php echo esc_html( $afoideli_san_card['brand']['name'] ); ?></span></p>
<?php if ( array() !== $afoideli_san_samples ) : ?>
		<span class="swatches<?php echo null !== $afoideli_san_card['picked'] ? ' picked' : ''; ?>" aria-hidden="true"><?php
		foreach ( $afoideli_san_samples as $afoideli_san_src ) {
			afoideli_sanitary_tone( $afoideli_san_src, 24 );
		}
		?></span>
<?php endif; ?>
	</div>
</article>
