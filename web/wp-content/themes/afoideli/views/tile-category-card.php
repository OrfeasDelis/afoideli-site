<?php
/**
 * One card of the tiles category page (docs/design/pages/TILE_CATEGORY.md): a collection's, printed from a card of the
 * listing tables made ready by afoideli_tiles_dress() (inc/tile-category.php). The one markup of a card, in the first
 * HTML, on every later page and in every listing answer.
 *
 * Its room, or in «Υφές» its bands: the maker's own swatches, each a link that opens the collection in that colour
 * (D-221); a collection with no swatch shows its room there too. Its maker linked to the maker's profile and its name
 * linked to its page, side by side (never one inside the other); beside a room, a small strip of the same swatches, a
 * picture for the eye only; and, when an exact code was typed, that code's row. No plus: a piece is saved from its
 * collection's page.
 *
 * Expects $afoideli_tiles_card (the card), $afoideli_tiles_l (the labels), $afoideli_tiles_eager (whether its picture is
 * the page's first) and $afoideli_tiles_bands (whether it shows its bands).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_tiles_pic = $afoideli_tiles_card['picture'];
$afoideli_tiles_id  = $afoideli_tiles_card['id'];
$afoideli_tiles_has = '' !== $afoideli_tiles_pic['url'];
$afoideli_tiles_det = '' !== $afoideli_tiles_card['code'];
?>
<article class="td-card" data-id="<?php echo esc_attr( $afoideli_tiles_id ); ?>">
	<?php if ( $afoideli_tiles_bands ) : ?>
	<div class="tl-bands"><?php
	foreach ( $afoideli_tiles_card['bands'] as $afoideli_tiles_band ) {
		// A band is a narrow cut of a square swatch as high as the frame: the height decides the width asked for.
		echo '<a class="tl-band' . ( $afoideli_tiles_band['strip'] ? '' : ' tl-band--more' ) . '" href="' . esc_url( afoideli_url( $afoideli_tiles_band['path'] ) ) . '" title="' . esc_attr( $afoideli_tiles_band['name'] ) . '"><img src="' . esc_url( $afoideli_tiles_band['url'] ) . '"' . afoideli_family_srcset_attrs( $afoideli_tiles_band['url'], 0, '(max-width: 760px) 210px, 320px', false ) . ' alt="' . esc_attr( $afoideli_tiles_card['name'] . ', ' . $afoideli_tiles_band['name'] ) . '" loading="lazy" decoding="async"></a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
	}
	?></div>
	<?php else : ?>
	<div class="td-picture<?php echo $afoideli_tiles_has ? '' : ' ad-media--empty'; ?>"><?php
	if ( $afoideli_tiles_has ) {
		echo '<img src="' . esc_url( $afoideli_tiles_pic['url'] ) . '"';
		if ( $afoideli_tiles_pic['width'] > 0 && $afoideli_tiles_pic['height'] > 0 ) {
			echo ' width="' . esc_attr( (string) $afoideli_tiles_pic['width'] ) . '" height="' . esc_attr( (string) $afoideli_tiles_pic['height'] ) . '"';
		}
		echo ' alt="' . esc_attr( $afoideli_tiles_pic['alt'] ) . '"';
		echo afoideli_family_srcset_attrs( $afoideli_tiles_pic['url'], $afoideli_tiles_pic['width'], afoideli_tiles_card_sizes(), ! $afoideli_tiles_eager ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
		echo ' decoding="async"' . ( $afoideli_tiles_eager ? ' fetchpriority="high"' : ' loading="lazy"' );
		if ( '' !== ( $afoideli_tiles_pic['position'] ?? '' ) ) {
			echo ' style="object-position:' . esc_attr( $afoideli_tiles_pic['position'] ) . '"';
		}
		echo '>';
	}
	echo '<span class="ad-media__msg"' . ( $afoideli_tiles_has ? ' hidden' : '' ) . '>' . esc_html( $afoideli_tiles_l['pending'] ) . '</span>';
	?></div>
	<?php endif; ?>
	<div class="tl-words"><div>
		<div class="td-owner type-brand-label" id="owner-<?php echo esc_attr( $afoideli_tiles_id ); ?>"><a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_card['brand']['path'] ) ); ?>"><?php echo esc_html( $afoideli_tiles_card['brand']['name'] ); ?></a></div>
		<h3 class="type-h3"><a href="<?php echo esc_url( afoideli_url( $afoideli_tiles_card['path'] ) ); ?>" aria-describedby="owner-<?php echo esc_attr( $afoideli_tiles_id ); ?><?php echo $afoideli_tiles_det ? ' facts-' . esc_attr( $afoideli_tiles_id ) : ''; ?>"><?php echo esc_html( $afoideli_tiles_card['name'] ); ?></a></h3>
	</div><?php
	if ( ! $afoideli_tiles_bands && array() !== $afoideli_tiles_card['bands'] ) {
		echo '<div class="tl-strip" aria-hidden="true">';
		foreach ( $afoideli_tiles_card['bands'] as $afoideli_tiles_band ) {
			if ( $afoideli_tiles_band['strip'] ) {
				echo '<img src="' . esc_url( $afoideli_tiles_band['url'] ) . '"' . afoideli_family_srcset_attrs( $afoideli_tiles_band['url'], 0, '20px', false ) . ' alt="" loading="lazy" decoding="async">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
			}
		}
		echo '</div>';
	}
	?></div>
	<?php if ( $afoideli_tiles_det ) : ?><div class="td-info type-body-sm" id="facts-<?php echo esc_attr( $afoideli_tiles_id ); ?>"><p class="td-code"><?php echo esc_html( $afoideli_tiles_card['code'] ); ?></p></div><?php endif; ?>
</article>
