<?php
/**
 * The printed references of a collection (inc/collection-references.php, D-233), a section of views/tile-collection.php.
 *
 * Expects $afoideli_ref (afoideli_references()) and $afoideli_ref_path (the collection's path).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="tc-reference shell">
	<section id="references" class="tc-codes-printed" aria-labelledby="references-title">
		<div class="tc-head">
			<h2 class="type-h2" id="references-title"><?php echo esc_html( $afoideli_ref['title'] ); ?></h2>
		</div>
		<div>
	<?php if ( '' !== $afoideli_ref['chosen'] ) : ?>
			<p class="tc-code-chosen" role="status"><b><?php echo esc_html( $afoideli_ref['chosen'] ); ?></b> <span class="type-body-sm"><?php echo esc_html( $afoideli_ref['shared'] ); ?></span></p>
	<?php endif; ?>
			<ul class="tc-code-list">
	<?php foreach ( $afoideli_ref['codes'] as $afoideli_ref_code ) : ?>
				<li><a href="<?php echo esc_url( afoideli_url( $afoideli_ref_path . '?cod=' . rawurlencode( $afoideli_ref_code ) . '#references' ) ); ?>"<?php echo $afoideli_ref_code === $afoideli_ref['chosen'] ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $afoideli_ref_code ); ?></a></li>
	<?php endforeach; ?>
			</ul>
	<?php if ( '' !== $afoideli_ref['note'] ) : ?>
			<p class="type-body-sm tc-code-note"><?php echo esc_html( $afoideli_ref['note'] ); ?></p>
	<?php endif; ?>
	<?php if ( array() !== $afoideli_ref['builds'] ) : ?>
			<h3 class="type-h3"><?php echo esc_html( $afoideli_ref['builds_title'] ); ?></h3>
			<dl class="tc-builds">
		<?php foreach ( $afoideli_ref['builds'] as $afoideli_ref_build ) : ?>
				<div><dt><?php echo esc_html( $afoideli_ref_build['name'] ); ?></dt><?php foreach ( $afoideli_ref_build['facts'] as $afoideli_ref_fact ) : ?><dd><?php echo esc_html( $afoideli_ref_fact ); ?></dd><?php endforeach; ?></div>
		<?php endforeach; ?>
			</dl>
	<?php endif; ?>
		</div>
	</section>
</div>
