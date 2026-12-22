<?php
/**
 * One entry of the brand directory (docs/design/pages/BRANDS.md): a brand with a page is a link with its logo, its name
 * and its categories, and, kept aside for the page's script, the photograph the page shows while the entry is in hand; a
 * brand with no page is its logo or name, with no link. The logos view shows the logo, or the name where the theme holds
 * none; the names view shows the name and the categories. views/brands.php prints the first batch with it and every
 * later answer of the listing route is printed with it too.
 *
 * Expects $afoideli_brands_card (afoideli_brands_dress()).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_brands_c   = $afoideli_brands_card;
$afoideli_brands_tag = '' !== $afoideli_brands_c['path'] ? 'a' : 'div';
?>
<li data-kinds="<?php echo esc_attr( implode( ' ', $afoideli_brands_c['kinds'] ) ); ?>">
	<<?php echo $afoideli_brands_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- one of two words. ?><?php echo '' !== $afoideli_brands_c['path'] ? ' href="' . esc_url( afoideli_url( $afoideli_brands_c['path'] ) ) . '"' : ''; ?> class="makers-entry">
<?php if ( '' !== $afoideli_brands_c['logo'] ) : ?>
		<img class="makers-mark" src="<?php echo esc_url( $afoideli_brands_c['logo'] ); ?>" alt="" decoding="async">
<?php endif; ?>
		<span class="makers-name type-h3"><?php echo esc_html( $afoideli_brands_c['name'] ); ?></span>
<?php if ( array() !== $afoideli_brands_c['words'] ) : ?>
		<span class="makers-kinds"><?php echo esc_html( implode( ', ', $afoideli_brands_c['words'] ) ); ?></span>
<?php endif; ?>
<?php if ( '' !== $afoideli_brands_c['picture']['url'] ) : ?>
		<template><?php afoideli_brands_picture( $afoideli_brands_c, false ); ?><?php afoideli_brands_credit( $afoideli_brands_c ); ?></template>
<?php endif; ?>
	</<?php echo $afoideli_brands_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- one of two words. ?>>
</li>
