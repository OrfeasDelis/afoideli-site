<?php
/**
 * One collection of a maker's page (docs/design/pages/BRAND.md), in the merged design's markup: a plain link to the
 * collection's page with its card picture, its name and one line of what the record documents (its look or category,
 * and its credit). For browsing only (D-125): no plus, no save. `data-collection` is the collection's record id, the
 * id the Moodboards index uses; `AFD.brand.entry()` (assets/js/brand.js) reads it for a later «Add to board».
 *
 * Expects $afoideli_brand_card (afoideli_brand_dress()), $afoideli_brand_l (the labels) and $afoideli_brand_maker.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_brand_c   = $afoideli_brand_card;
$afoideli_brand_pic = $afoideli_brand_c['picture'];
?>
<li data-kind="<?php echo esc_attr( $afoideli_brand_c['category'] ); ?>" data-look="<?php echo esc_attr( $afoideli_brand_c['look'] ); ?>" data-collection="<?php echo esc_attr( $afoideli_brand_c['id'] ); ?>" data-brand-name="<?php echo esc_attr( $afoideli_brand_maker ); ?>"<?php echo '' !== $afoideli_brand_c['also'] ? ' data-also="' . esc_attr( $afoideli_brand_c['also'] ) . '"' : ''; ?>>
	<a href="<?php echo esc_url( afoideli_url( $afoideli_brand_c['path'] ) ); ?>">
		<span class="maker-tile"><?php
		if ( '' === $afoideli_brand_pic['url'] ) {
			echo '<span class="ad-media--empty"><span class="ad-media__msg">' . esc_html( $afoideli_brand_l['pending'] ) . '</span></span>';
		} else {
			echo '<img loading="lazy" decoding="async" src="' . esc_url( $afoideli_brand_pic['url'] ) . '"';
			echo afoideli_family_srcset_attrs( $afoideli_brand_pic['url'], $afoideli_brand_pic['width'], afoideli_brand_sizes()['card'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
			if ( $afoideli_brand_pic['width'] > 0 && $afoideli_brand_pic['height'] > 0 ) {
				echo ' width="' . esc_attr( (string) $afoideli_brand_pic['width'] ) . '" height="' . esc_attr( (string) $afoideli_brand_pic['height'] ) . '"';
			}
			echo ' alt="' . esc_attr( $afoideli_brand_pic['alt'] ) . '"';
			if ( '' !== $afoideli_brand_pic['position'] ) {
				echo ' style="object-position:' . esc_attr( $afoideli_brand_pic['position'] ) . '"';
			}
			echo '>';
		}
		?></span>
		<h3 class="type-h3"><?php echo esc_html( $afoideli_brand_c['name'] ); ?></h3>
		<?php if ( '' !== $afoideli_brand_c['meta'] ) : ?><span class="maker-meta type-body-sm"><?php echo esc_html( $afoideli_brand_c['meta'] ); ?></span><?php endif; ?>
		<i class="fb-go" aria-hidden="true"></i>
	</a>
</li>
