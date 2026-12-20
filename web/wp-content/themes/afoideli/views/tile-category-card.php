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

$afoideli_tiles_k   = 'product' === $afoideli_tiles_card['kind'];
$afoideli_tiles_pic = $afoideli_tiles_card['picture'];
$afoideli_tiles_id  = $afoideli_tiles_card['id'];
$afoideli_tiles_has = '' !== $afoideli_tiles_pic['url'];
$afoideli_tiles_cls = 'td-picture' . ( $afoideli_tiles_k && ! empty( $afoideli_tiles_card['contain'] ) ? ' td-cutout' : '' ) . ( '' !== ( $afoideli_tiles_pic['position'] ?? '' ) ? ' td-position' : '' ) . ( $afoideli_tiles_has ? '' : ' ad-media--empty' );
$afoideli_tiles_inf = $afoideli_tiles_k ? (string) $afoideli_tiles_card['type'] : (string) $afoideli_tiles_card['summary'];
$afoideli_tiles_det = '' !== $afoideli_tiles_card['code'] || '' !== $afoideli_tiles_inf;
$afoideli_tiles_box = $afoideli_tiles_k && $afoideli_tiles_has && '' !== $afoideli_tiles_card['finish'];
?>
<article class="td-card<?php echo $afoideli_tiles_k ? ' td-product' : ''; ?>" data-id="<?php echo esc_attr( $afoideli_tiles_id ); ?>"<?php if ( $afoideli_tiles_k ) : ?> data-parent="<?php echo esc_attr( (string) $afoideli_tiles_card['set'] ); ?>" data-collection="<?php echo esc_attr( (string) $afoideli_tiles_card['collection'] ); ?>" data-maker="<?php echo esc_attr( $afoideli_tiles_card['brand']['name'] ); ?>" data-finish="<?php echo esc_attr( $afoideli_tiles_card['finish'] ); ?>" data-tone="<?php echo esc_attr( $afoideli_tiles_card['tone'] ); ?>"<?php endif; ?>>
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
	<div class="td-owner type-brand-label" id="owner-<?php echo esc_attr( $afoideli_tiles_id ); ?>"><?php
	if ( $afoideli_tiles_k ) {
		echo esc_html( $afoideli_tiles_card['line'] );
	} else {
		echo '<a href="' . esc_url( afoideli_url( $afoideli_tiles_card['brand']['path'] ) ) . '">' . esc_html( $afoideli_tiles_card['brand']['name'] ) . '</a>';
	}
	?></div>
	<h3 class="type-h3"><a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_card['path'] ) ); ?>" aria-describedby="owner-<?php echo esc_attr( $afoideli_tiles_id ); ?><?php echo $afoideli_tiles_det ? ' facts-' . esc_attr( $afoideli_tiles_id ) : ''; ?>"><?php echo esc_html( $afoideli_tiles_card['name'] ); ?><svg class="ad-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M5 19 19 5M6 5h13v13"/></svg></a></h3>
	<?php if ( $afoideli_tiles_det ) : ?><div class="td-info type-body-sm" id="facts-<?php echo esc_attr( $afoideli_tiles_id ); ?>"><?php if ( '' !== $afoideli_tiles_card['code'] ) : ?><p class="td-code"><?php echo esc_html( $afoideli_tiles_card['code'] ); ?></p><?php endif; ?><?php echo $afoideli_tiles_k ? esc_html( $afoideli_tiles_inf ) : ( '' !== $afoideli_tiles_inf ? '<p class="td-note">' . esc_html( $afoideli_tiles_inf ) . '</p>' : '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div><?php endif; ?>
<?php if ( $afoideli_tiles_k ) : ?>
	<button hidden class="td-save" type="button" aria-label="<?php echo esc_attr( $afoideli_tiles_l['save'] . ' · ' . $afoideli_tiles_card['name'] ); ?>" aria-pressed="false"><svg class="ad-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M12 3v18M3 12h18"/></svg></button>
	<?php if ( $afoideli_tiles_box ) : ?><button hidden type="button" class="td-board type-body-sm" aria-haspopup="dialog" aria-controls="boards"><svg class="ad-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M3 3h12v12H3zm6 12v6h12V9h-6"/></svg><?php echo esc_html( $afoideli_tiles_l['board'] ); ?></button><?php endif; ?>
<?php endif; ?>
</article>
