<?php
/**
 * A collection's card on the sanitary category (docs/design/pages/SANITARY_CATEGORY.md, "Rooms first"): its upright
 * photograph, its maker, its name and a few of its makers' samples. A collection is opened, never saved: it has no plus.
 * The one markup of the card, in the first HTML and in every later answer; a product's card is the three pages' own
 * (views/sanitary-product-card.php).
 *
 * Expects $afoideli_san_card, a collection of afoideli_sanitary_shown(), and $afoideli_san_l, the labels.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_san_pic = $afoideli_san_card['picture'];
// What the photograph asks for at each width of the screen (D-121): two across on a phone and on a tablet, then four.
$afoideli_san_sizes = '(max-width: 1160px) 47vw, 23vw';
?>
<article class="card collection-card" data-id="<?php echo esc_attr( $afoideli_san_card['id'] ); ?>">
	<div class="cover"><?php if ( '' !== $afoideli_san_pic['url'] ) : ?><img class="setting" src="<?php echo esc_url( $afoideli_san_pic['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_san_pic['url'], $afoideli_san_pic['width'], $afoideli_san_sizes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> width="<?php echo (int) $afoideli_san_pic['width']; ?>" height="<?php echo (int) $afoideli_san_pic['height']; ?>" alt="<?php echo esc_attr( $afoideli_san_pic['alt'] ); ?>" loading="lazy" decoding="async"<?php echo '' !== $afoideli_san_pic['position'] ? ' style="object-position:' . esc_attr( $afoideli_san_pic['position'] ) . '"' : ''; ?>><?php else : ?><span class="cover-none"><?php echo esc_html( $afoideli_san_l['pending'] ); ?></span><?php endif; ?></div>
	<div class="card-info"><div><p class="eyebrow"><?php echo esc_html( $afoideli_san_card['brand']['name'] ); ?></p><h3><a href="<?php echo esc_url( afoideli_url( $afoideli_san_card['path'] ) . $afoideli_san_card['carry'] ); ?>"><?php echo esc_html( $afoideli_san_card['name'] ); ?></a></h3></div>
	<?php if ( array() !== $afoideli_san_card['samples'] ) : ?><div class="mini"><?php foreach ( $afoideli_san_card['samples'] as $afoideli_san_src ) { echo afoideli_sanware_dot( $afoideli_san_src, 25 ); } // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div><?php endif; ?></div>
</article>
