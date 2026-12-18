<?php
/**
 * One card of the sanitary category page (docs/design/pages/SANITARY_CATEGORY.md): a collection's or a product's,
 * printed from a card of the listing tables made ready by afoideli_sanitary_dress() (inc/sanitary-category.php). The one
 * markup of a card: views/sanitary-category.php prints the first batch with it, and every batch the page's script asks
 * for later is printed with it too (D-103, D-107), so a card is the same whenever it arrives. The class names are the
 * approved proposal's.
 *
 * A product's finish chart is asked when it is opened: without script its disclosure holds a link to the product's own
 * page, where the chart is printed whole (D-107). While finishes are chosen, a card shows the swatches of the chosen
 * ones it holds in place of its strip, as the approved script did.
 *
 * Expects $afoideli_san_card (the card), $afoideli_san_l (the labels) and $afoideli_san_eager (whether its picture is
 * the page's first).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_san_k   = 'product' === $afoideli_san_card['kind'];
$afoideli_san_pic = $afoideli_san_card['picture'];
$afoideli_san_box = $afoideli_san_k ? 'ad-media--1x1' . ( $afoideli_san_card['contain'] ? ' ad-media--contain' : '' ) : 'ad-media--4x5';
$afoideli_san_id  = (string) $afoideli_san_card['id'];

/**
 * The swatches a card shows: its strip, hidden while chosen ones are shown after it.
 *
 * @param array      $strip  Addresses of its strip.
 * @param array|null $picked Addresses of the chosen ones it holds, or null.
 * @param int        $size   The strip's size.
 */
$afoideli_san_swatches = static function ( $strip, $picked, $size, $always = false ) {
	if ( array() !== $strip || $always ) {
		echo '<span class="swatches" aria-hidden="true"' . ( null !== $picked ? ' hidden' : '' ) . '>';
		foreach ( $strip as $afoideli_san_src ) {
			afoideli_sanitary_tone( $afoideli_san_src, $size );
		}
		echo '</span>';
	}
	if ( null !== $picked ) {
		echo '<span class="swatches picked" aria-hidden="true">';
		foreach ( $picked as $afoideli_san_src ) {
			afoideli_sanitary_tone( $afoideli_san_src, 44 );
		}
		echo '</span>';
	}
};
?>
<article class="ad-card <?php echo $afoideli_san_k ? 'ad-card--model' : 'ad-card--collection'; ?>" data-id="<?php echo esc_attr( $afoideli_san_id ); ?>" data-set="<?php echo esc_attr( $afoideli_san_k ? (string) $afoideli_san_card['set'] : $afoideli_san_id ); ?>" data-maker="<?php echo esc_attr( (string) $afoideli_san_card['brand']['id'] ); ?>"<?php echo $afoideli_san_k && '' !== $afoideli_san_card['kind_value'] ? ' data-kind="' . esc_attr( $afoideli_san_card['kind_value'] ) . '"' : ''; ?><?php echo $afoideli_san_k && array() !== $afoideli_san_card['mounting'] ? ' data-mount="' . esc_attr( implode( ' ', $afoideli_san_card['mounting'] ) ) . '"' : ''; ?>>
	<div class="ad-card__media"><?php
	if ( '' === $afoideli_san_pic['url'] ) {
		echo '<div class="ad-media ' . esc_attr( $afoideli_san_box ) . ' ad-media--empty"><span class="ad-media__msg">' . esc_html( $afoideli_san_l['pending'] ) . '</span></div>';
	} else {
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
<?php if ( ! $afoideli_san_k ) : ?>
	<div class="ad-card__body"><p class="ad-card__brand" id="brand-<?php echo esc_attr( $afoideli_san_id ); ?>"><?php echo esc_html( $afoideli_san_card['brand']['name'] ); ?></p><h3 class="ad-card__name" id="title-<?php echo esc_attr( $afoideli_san_id ); ?>"><a href="<?php echo esc_url( afoideli_url( $afoideli_san_card['path'] ) ); ?>" aria-describedby="brand-<?php echo esc_attr( $afoideli_san_id ); ?>"><?php echo esc_html( $afoideli_san_card['name'] ); ?></a></h3><?php if ( '' !== $afoideli_san_card['designer'] ) : ?><p class="ad-caption designer"><?php echo esc_html( $afoideli_san_card['designer'] ); ?></p><?php endif; ?><?php if ( '' !== $afoideli_san_card['summary'] ) : ?><p class="ad-card__desc"><?php echo esc_html( $afoideli_san_card['summary'] ); ?></p><?php endif; ?>
		<div class="range-action">
	<?php if ( $afoideli_san_card['count'] > 0 ) : ?>
			<button type="button" class="view-range tiles-js" aria-describedby="title-<?php echo esc_attr( $afoideli_san_id ); ?>" data-choice="<?php echo esc_attr( (string) $afoideli_san_card['choice'] ); ?>"><span><?php echo esc_html( afoideli_family_count( $afoideli_san_l, 'products', $afoideli_san_card['count'] ) ); ?></span></button>
			<noscript><span class="ad-caption"><?php echo esc_html( afoideli_family_count( $afoideli_san_l, 'products', $afoideli_san_card['count'] ) ); ?></span></noscript>
	<?php endif; ?>
	<?php $afoideli_san_swatches( $afoideli_san_card['swatches'], $afoideli_san_card['picked'], 24 ); ?>
		</div>
	</div>
<?php else : ?>
	<div class="ad-card__body"><p class="ad-card__brand" id="brand-<?php echo esc_attr( $afoideli_san_id ); ?>"><?php echo esc_html( $afoideli_san_card['line'] ); ?></p><h3 class="ad-card__name" id="title-<?php echo esc_attr( $afoideli_san_id ); ?>"><a href="<?php echo esc_url( afoideli_url( $afoideli_san_card['path'] ) ); ?>" aria-describedby="brand-<?php echo esc_attr( $afoideli_san_id ); ?>"><?php echo esc_html( $afoideli_san_card['name'] ); ?></a></h3><?php if ( '' !== $afoideli_san_card['type'] ) : ?><p class="ad-card__type"><?php echo esc_html( $afoideli_san_card['type'] ); ?></p><?php endif; ?><?php if ( '' !== $afoideli_san_card['facts'] ) : ?><p class="ad-caption product-facts"><?php echo esc_html( $afoideli_san_card['facts'] ); ?></p><?php endif; ?>
	<?php if ( $afoideli_san_card['finishes'] > 0 ) : ?>
		<?php $afoideli_san_n = afoideli_family_count( $afoideli_san_l, 'finish', (int) $afoideli_san_card['finishes'] ); ?>
		<details class="finishes">
			<summary aria-label="<?php echo esc_attr( $afoideli_san_n . ' · ' . $afoideli_san_card['name'] ); ?>"><span><?php echo esc_html( $afoideli_san_n ); ?></span><?php $afoideli_san_swatches( $afoideli_san_card['strip'], $afoideli_san_card['picked'], 24, true ); ?></summary>
			<div class="options"><a class="ad-btn" href="<?php echo esc_url( afoideli_url( $afoideli_san_card['path'] ) ); ?>"><?php echo esc_html( $afoideli_san_l['view_product'] ); ?></a></div>
		</details>
	<?php endif; ?>
	</div>
<?php endif; ?>
</article>
