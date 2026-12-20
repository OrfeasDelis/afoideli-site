<?php
/**
 * One entry of the brand directory (docs/design/pages/BRANDS.md), in the merged design's markup: a brand with a page
 * is a link with its photograph (shown in the photo grid), its initial, its name, its categories and the caption the
 * opening picture takes when the entry is previewed; a name with no page is text, with no mark and no photograph.
 * views/brands.php prints the first batch with it and every later answer of the listing route is printed with it too.
 *
 * Expects $afoideli_brands_card (afoideli_brands_dress()), $afoideli_brands_l (the labels) and $afoideli_brands_letter
 * (the initial to print, "" where it repeats).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_brands_c   = $afoideli_brands_card;
$afoideli_brands_pic = $afoideli_brands_c['picture'];
?>
<li data-kinds="<?php echo esc_attr( implode( ' ', $afoideli_brands_c['kinds'] ) ); ?>">
<?php if ( '' !== $afoideli_brands_c['path'] ) : ?>
	<a href="<?php echo esc_url( afoideli_url( $afoideli_brands_c['path'] ) ); ?>" class="makers-entry">
		<span class="makers-shot"><?php
		if ( '' === $afoideli_brands_pic['url'] ) {
			echo '<span class="ad-media--empty"><span class="ad-media__msg">' . esc_html( $afoideli_brands_l['pending'] ) . '</span></span>';
		} else {
			echo '<img loading="lazy" decoding="async" src="' . esc_url( $afoideli_brands_pic['url'] ) . '"';
			echo afoideli_family_srcset_attrs( $afoideli_brands_pic['url'], $afoideli_brands_pic['width'], afoideli_brands_sizes()['card'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
			echo afoideli_family_srcset_data( 'stage', $afoideli_brands_pic['url'], $afoideli_brands_pic['width'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
			if ( $afoideli_brands_pic['width'] > 0 && $afoideli_brands_pic['height'] > 0 ) {
				echo ' width="' . esc_attr( (string) $afoideli_brands_pic['width'] ) . '" height="' . esc_attr( (string) $afoideli_brands_pic['height'] ) . '"';
			}
			echo ' alt="' . esc_attr( $afoideli_brands_pic['alt'] ) . '"';
			if ( '' !== $afoideli_brands_pic['position'] ) {
				echo ' style="object-position:' . esc_attr( $afoideli_brands_pic['position'] ) . '"';
			}
			echo '>';
		}
		?></span>
		<span class="makers-letter type-caption" aria-hidden="true"><?php echo esc_html( $afoideli_brands_letter ); ?></span>
		<span class="makers-name type-h3"><?php echo esc_html( $afoideli_brands_c['name'] ); ?></span>
		<?php if ( array() !== $afoideli_brands_c['words'] ) : ?><span class="makers-kinds type-body-sm"><?php echo implode( '<span aria-hidden="true"> · </span><wbr>', array_map( 'esc_html', $afoideli_brands_c['words'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- each word escaped. ?></span><?php endif; ?>
		<i class="fb-go" aria-hidden="true"></i>
		<template><?php afoideli_brands_credit( $afoideli_brands_c ); ?></template>
	</a>
<?php else : ?>
	<div class="makers-entry">
		<span class="makers-letter type-caption" aria-hidden="true"><?php echo esc_html( $afoideli_brands_letter ); ?></span>
		<span class="makers-name type-h3"><?php echo esc_html( $afoideli_brands_c['name'] ); ?></span>
		<?php if ( array() !== $afoideli_brands_c['words'] ) : ?><span class="makers-kinds type-body-sm"><?php echo esc_html( implode( ' · ', $afoideli_brands_c['words'] ) ); ?></span><?php endif; ?>
	</div>
<?php endif; ?>
</li>
