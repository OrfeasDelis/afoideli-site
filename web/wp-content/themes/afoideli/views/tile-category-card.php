<?php
/**
 * One card of the tiles category page, v2 (docs/design/pages/TILE_CATEGORY.md, "v2 (D-185)"): a collection's or a
 * product's, printed from a card of the listing tables made ready by afoideli_tiles_dress() (inc/tile-category.php). The
 * one markup of a card, in the first HTML, on every later page and in every listing answer. The class names are the
 * approved proposal's (`.td-card`).
 *
 * A collection: its room, its maker linked to the maker's profile and its name linked to its page, two links side by
 * side (never one inside the other), the summary, and an exact code's row. No count line, no Save plus. A product: its
 * picture, «Maker · Collection», its name linked to its sheet, its line, the Save plus and «Add to board» where the
 * picture shows one finish; both are buttons the script reveals.
 *
 * Expects $afoideli_tiles_card (the card), $afoideli_tiles_l (the labels) and $afoideli_tiles_eager (whether its
 * picture is the page's first).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_tiles_pic = $afoideli_tiles_card['picture'];
$afoideli_tiles_id  = $afoideli_tiles_card['id'];
$afoideli_tiles_has = '' !== $afoideli_tiles_pic['url'];
$afoideli_tiles_cls = 'td-picture' . ( '' !== ( $afoideli_tiles_pic['position'] ?? '' ) ? ' td-position' : '' ) . ( $afoideli_tiles_has ? '' : ' ad-media--empty' );
$afoideli_tiles_det = '' !== $afoideli_tiles_card['code'];
?>
<article class="td-card" data-id="<?php echo esc_attr( $afoideli_tiles_id ); ?>">
	<div class="<?php echo esc_attr( $afoideli_tiles_cls ); ?>"><?php
	if ( $afoideli_tiles_has ) {
		echo '<img src="' . esc_url( $afoideli_tiles_pic['url'] ) . '"';
		if ( $afoideli_tiles_pic['width'] > 0 && $afoideli_tiles_pic['height'] > 0 ) {
			echo ' width="' . esc_attr( (string) $afoideli_tiles_pic['width'] ) . '" height="' . esc_attr( (string) $afoideli_tiles_pic['height'] ) . '"';
		}
		echo ' alt="' . esc_attr( $afoideli_tiles_pic['alt'] ) . '"';
		echo afoideli_family_srcset_attrs( $afoideli_tiles_pic['url'], $afoideli_tiles_pic['width'], afoideli_tiles_sizes(), ! $afoideli_tiles_eager ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
		echo ' decoding="async"' . ( $afoideli_tiles_eager ? ' fetchpriority="high"' : ' loading="lazy"' );
		if ( '' !== ( $afoideli_tiles_pic['position'] ?? '' ) ) {
			echo ' style="object-position:' . esc_attr( $afoideli_tiles_pic['position'] ) . '"';
		}
		echo '>';
	}
	echo '<span class="ad-media__msg"' . ( $afoideli_tiles_has ? ' hidden' : '' ) . '>' . esc_html( $afoideli_tiles_l['pending'] ) . '</span>';
	?></div>
	<div class="td-owner type-brand-label" id="owner-<?php echo esc_attr( $afoideli_tiles_id ); ?>"><a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_card['brand']['path'] ) ); ?>"><?php echo esc_html( $afoideli_tiles_card['brand']['name'] ); ?></a></div>
	<h3 class="type-h3"><a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_card['path'] ) ); ?>" aria-describedby="owner-<?php echo esc_attr( $afoideli_tiles_id ); ?><?php echo $afoideli_tiles_det ? ' facts-' . esc_attr( $afoideli_tiles_id ) : ''; ?>"><?php echo esc_html( $afoideli_tiles_card['name'] ); ?><svg class="ad-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M5 19 19 5M6 5h13v13"/></svg></a></h3>
	<?php if ( $afoideli_tiles_det ) : ?><div class="td-info type-body-sm" id="facts-<?php echo esc_attr( $afoideli_tiles_id ); ?>"><p class="td-code"><?php echo esc_html( $afoideli_tiles_card['code'] ); ?></p></div><?php endif; ?>
</article>
