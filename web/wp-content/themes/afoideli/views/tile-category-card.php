<?php
/**
 * One card of the tiles category page (docs/design/pages/TILE_CATEGORY.md): a collection's or a product's, printed from
 * a card of the listing tables made ready by afoideli_tiles_dress() (inc/tile-category.php). The one markup of a card:
 * views/tile-category.php prints the first batch with it, and every batch the page's script asks for later is printed
 * with it too (D-103), so a card is the same whenever it arrives. The class names are the approved proposal's.
 *
 * A card carries its record's id and its collection's; what the filters read stays on the server.
 *
 * Expects $afoideli_tiles_card (the card), $afoideli_tiles_l (the labels) and $afoideli_tiles_eager (whether its
 * picture is the page's first).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_tiles_k   = 'product' === $afoideli_tiles_card['kind'];
$afoideli_tiles_pic = $afoideli_tiles_card['picture'];
$afoideli_tiles_box = $afoideli_tiles_k ? 'ad-media--1x1' . ( $afoideli_tiles_card['contain'] ? ' ad-media--contain' : '' ) : 'ad-media--4x5';
?>
<article class="ad-card <?php echo $afoideli_tiles_k ? 'ad-card--model' : 'ad-card--collection'; ?>" data-id="<?php echo esc_attr( $afoideli_tiles_card['id'] ); ?>" data-set="<?php echo esc_attr( $afoideli_tiles_k ? $afoideli_tiles_card['set'] : $afoideli_tiles_card['id'] ); ?>">
	<div class="ad-card__media"><?php
	if ( '' === $afoideli_tiles_pic['url'] ) {
		echo '<div class="ad-media ' . esc_attr( $afoideli_tiles_box ) . ' ad-media--empty"><span class="ad-media__msg">' . esc_html( $afoideli_tiles_l['pending'] ) . '</span></div>';
	} else {
		echo '<div class="ad-media ' . esc_attr( $afoideli_tiles_box ) . '"><img src="' . esc_url( $afoideli_tiles_pic['url'] ) . '"';
		echo afoideli_family_srcset_attrs( $afoideli_tiles_pic['url'], $afoideli_tiles_pic['width'], afoideli_tiles_sizes(), ! $afoideli_tiles_eager ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
		if ( $afoideli_tiles_pic['width'] > 0 && $afoideli_tiles_pic['height'] > 0 ) {
			echo ' width="' . esc_attr( (string) $afoideli_tiles_pic['width'] ) . '" height="' . esc_attr( (string) $afoideli_tiles_pic['height'] ) . '"';
		}
		echo ' alt="' . esc_attr( $afoideli_tiles_pic['alt'] ) . '"';
		echo $afoideli_tiles_eager ? ' fetchpriority="high" loading="eager"' : ' loading="lazy"';
		echo ' decoding="async"';
		if ( '' !== $afoideli_tiles_pic['position'] ) {
			echo ' style="object-position:' . esc_attr( $afoideli_tiles_pic['position'] ) . '"';
		}
		echo '></div>';
	}
	?></div>
<?php if ( $afoideli_tiles_k ) : ?>
	<div class="ad-card__body"><p class="ad-card__brand" id="brand-<?php echo esc_attr( $afoideli_tiles_card['id'] ); ?>"><?php echo esc_html( $afoideli_tiles_card['line'] ); ?></p><h3 class="ad-card__name"><a aria-describedby="brand-<?php echo esc_attr( $afoideli_tiles_card['id'] ); ?>" href="<?php echo esc_url( afoideli_url( $afoideli_tiles_card['path'] ) ); ?>"><?php echo esc_html( $afoideli_tiles_card['name'] ); ?></a></h3><?php if ( '' !== $afoideli_tiles_card['type'] ) : ?><p class="ad-card__type ad-tech"><?php echo esc_html( $afoideli_tiles_card['type'] ); ?></p><?php endif; ?></div>
<?php else : ?>
	<div class="ad-card__body"><p class="ad-card__brand" id="brand-<?php echo esc_attr( $afoideli_tiles_card['id'] ); ?>"><?php echo esc_html( $afoideli_tiles_card['brand']['name'] ); ?></p><h3 class="ad-card__name"><a aria-describedby="brand-<?php echo esc_attr( $afoideli_tiles_card['id'] ); ?>" href="<?php echo esc_url( afoideli_url( $afoideli_tiles_card['path'] ) ); ?>"><?php echo esc_html( $afoideli_tiles_card['name'] ); ?></a></h3><?php if ( '' !== $afoideli_tiles_card['summary'] ) : ?><p class="ad-card__desc"><?php echo esc_html( $afoideli_tiles_card['summary'] ); ?></p><?php endif; ?><?php if ( array() !== $afoideli_tiles_card['facts'] ) : ?><ul class="ad-facts"><?php foreach ( $afoideli_tiles_card['facts'] as $afoideli_tiles_f ) : ?><li><?php echo esc_html( $afoideli_tiles_f ); ?></li><?php endforeach; ?></ul><?php endif; ?></div>
<?php endif; ?>
</article>
