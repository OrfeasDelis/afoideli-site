<?php
/**
 * The large cards of a category's uses (D-223): each one link, with its photograph or its name alone on paper.
 *
 * Expects $afoideli_uses, afoideli_catviews_use_cards(), $afoideli_uses_l, the labels, $afoideli_uses_name, the
 * category's name and $afoideli_uses_lang.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_uses_wait = afoideli_frame_word( $afoideli_uses_lang, afoideli_frame_prepared( $afoideli_uses_lang )['menu']['tabs']['request'] ?? null );
?><nav class="cu-grid cu-grid--<?php echo (int) count( $afoideli_uses ); ?>" aria-label="<?php echo esc_attr( sprintf( $afoideli_uses_l['uses'], $afoideli_uses_name ) ); ?>">
<?php foreach ( $afoideli_uses as $afoideli_use ) : ?>
	<a class="cu-card<?php echo null === $afoideli_use['picture'] ? '' : ' cu-card--photo'; ?>" data-use="<?php echo esc_attr( $afoideli_use['id'] ); ?>" href="<?php echo esc_url( afoideli_url( $afoideli_use['href'] ) ); ?>"><?php
	if ( null !== $afoideli_use['picture'] ) {
		echo '<img src="' . esc_url( $afoideli_use['picture']['url'] ) . '"' . afoideli_family_srcset_attrs( $afoideli_use['picture']['url'], (int) $afoideli_use['picture']['width'], '(max-width: 760px) 100vw, 46vw', false ) . ' width="' . (int) $afoideli_use['picture']['width'] . '" height="' . (int) $afoideli_use['picture']['height'] . '" alt="" decoding="async">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
	}
	?><h2><?php echo esc_html( $afoideli_use['label'] ); ?></h2><span><?php echo esc_html( $afoideli_use['holds'] ? $afoideli_uses_l['browse'] : $afoideli_uses_wait ); ?><svg class="ad-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M3 12h17m-7-7 7 7-7 7"/></svg></span></a>
<?php endforeach; ?>
</nav>
