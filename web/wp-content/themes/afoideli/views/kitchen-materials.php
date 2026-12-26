<?php
/**
 * A kitchen's selected materials (D-230), the same section on the model's page and on every variation's: four across on a
 * wide screen, two on a phone, each a close-up and its name. Printed by afoideli_kc_materials().
 *
 * Expects $afoideli_km_items (afoideli_kc_highlights()) and $afoideli_km_labels.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="k-materials k-pad" id="materials" aria-labelledby="k-materials-title">
	<h2 id="k-materials-title"><?php echo esc_html( $afoideli_km_labels['materials'] ); ?></h2>
	<ul class="k-doors">
<?php foreach ( $afoideli_km_items as $afoideli_km_item ) : ?>
		<li><?php echo afoideli_kc_img( $afoideli_km_item['picture'], afoideli_kc_sizes()['material'], array( 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?><h3><?php echo esc_html( $afoideli_km_item['name'] ); ?></h3></li>
<?php endforeach; ?>
	</ul>
</section>
