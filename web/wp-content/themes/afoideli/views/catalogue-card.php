<?php
/**
 * One card of the catalogue: a collection, a product or a colour, on the tiles category's card (.td-card), printed from
 * afoideli_catpage_dress() (inc/catalogue-category.php) and by the strips of related items (inc/browse.php).
 *
 * Expects $afoideli_card, $afoideli_card_l (the labels), $afoideli_card_sizes and $afoideli_card_eager.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_card_pic = $afoideli_card['picture'];
$afoideli_card_has = '' !== $afoideli_card_pic['url'];
$afoideli_card_look = 'product' === $afoideli_card['kind'] && $afoideli_card['contain'] ? afoideli_look_card( $afoideli_card_pic ) : array( 'class' => '', 'style' => '' );
?>
<article class="td-card td-card--<?php echo esc_attr( $afoideli_card['kind'] ); ?>" data-id="<?php echo esc_attr( $afoideli_card['id'] ); ?>">
	<div class="td-picture<?php echo $afoideli_card['contain'] ? ' td-contain' : ''; ?><?php echo $afoideli_card_has ? '' : ' ad-media--empty'; ?><?php echo esc_attr( $afoideli_card_look['class'] ); ?>"<?php echo '' !== $afoideli_card_look['style'] ? ' style="' . esc_attr( $afoideli_card_look['style'] ) . '"' : ''; ?>><?php
	if ( $afoideli_card_has ) {
		echo '<img src="' . esc_url( $afoideli_card_pic['url'] ) . '"';
		if ( $afoideli_card_pic['width'] > 0 && $afoideli_card_pic['height'] > 0 ) {
			echo ' width="' . esc_attr( (string) $afoideli_card_pic['width'] ) . '" height="' . esc_attr( (string) $afoideli_card_pic['height'] ) . '"';
		}
		echo ' alt="' . esc_attr( $afoideli_card_pic['alt'] ) . '"';
		echo afoideli_family_srcset_attrs( $afoideli_card_pic['url'], $afoideli_card_pic['width'], $afoideli_card_sizes, ! $afoideli_card_eager ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
		echo ' decoding="async"' . ( $afoideli_card_eager ? ' fetchpriority="high"' : ' loading="lazy"' );
		if ( '' !== ( $afoideli_card_pic['position'] ?? '' ) ) {
			echo ' style="object-position:' . esc_attr( $afoideli_card_pic['position'] ) . '"';
		}
		echo '>';
	}
	echo '<span class="ad-media__msg"' . ( $afoideli_card_has ? ' hidden' : '' ) . '>' . esc_html( $afoideli_card_l['pending'] ) . '</span>';
	?></div>
	<div class="td-words">
<?php if ( null !== $afoideli_card['brand'] ) : ?>
		<div class="td-owner type-brand-label"><a href="<?php echo esc_url( afoideli_url( $afoideli_card['brand']['path'] ) ); ?>"><?php echo esc_html( $afoideli_card['brand']['name'] ); ?></a></div>
<?php endif; ?>
		<h3 class="type-h3"><a href="<?php echo esc_url( afoideli_url( $afoideli_card['path'] ) ); ?>"><?php echo esc_html( $afoideli_card['name'] ); ?><svg class="ad-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M5 19 19 5M6 5h13v13"/></svg></a></h3>
<?php if ( '' !== $afoideli_card['summary'] ) : ?>
		<p class="td-summary"><?php echo esc_html( $afoideli_card['summary'] ); ?></p>
<?php endif; ?>
<?php if ( '' !== $afoideli_card['line'] ) : ?>
		<p class="td-line"><?php echo esc_html( $afoideli_card['line'] ); ?></p>
<?php endif; ?>
	</div>
</article>
