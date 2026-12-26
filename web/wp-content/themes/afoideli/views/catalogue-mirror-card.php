<?php
/**
 * One card of the mirrors (docs/design/pages/CATALOGUE_CATEGORY.md, D-230): a collection, or a model with its kind and its
 * width. The picture, the maker to its profile and the name to its own page, as the tiles' cards. Nothing is saved from here.
 *
 * Expects $afoideli_mi_card (afoideli_mirrors_dress()), $afoideli_mi_l (the labels), $afoideli_mi_sizes (its picture's
 * `sizes`) and $afoideli_mi_eager (whether its picture is the page's first).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_mi_pic = $afoideli_mi_card['picture'];
$afoideli_mi_has = '' !== $afoideli_mi_pic['url'];
$afoideli_mi_id  = 'owner-' . $afoideli_mi_card['id'];
?>
<article class="td-card" data-id="<?php echo esc_attr( $afoideli_mi_card['id'] ); ?>">
	<div class="td-picture<?php echo $afoideli_mi_has ? '' : ' ad-media--empty'; ?>"><?php if ( $afoideli_mi_has ) : ?><img src="<?php echo esc_url( $afoideli_mi_pic['url'] ); ?>" width="<?php echo esc_attr( (string) $afoideli_mi_pic['width'] ); ?>" height="<?php echo esc_attr( (string) $afoideli_mi_pic['height'] ); ?>" alt="<?php echo esc_attr( $afoideli_mi_pic['alt'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_mi_pic['url'], $afoideli_mi_pic['width'], $afoideli_mi_sizes, ! $afoideli_mi_eager ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> decoding="async"<?php echo $afoideli_mi_eager ? ' fetchpriority="high"' : ' loading="lazy"'; ?><?php echo '' !== $afoideli_mi_pic['position'] ? ' style="object-position:' . esc_attr( $afoideli_mi_pic['position'] ) . '"' : ''; ?>><?php endif; ?><span class="ad-media__msg"<?php echo $afoideli_mi_has ? ' hidden' : ''; ?>><?php echo esc_html( $afoideli_mi_l['pending'] ); ?></span></div>
	<div class="tl-words"><div>
		<div class="td-owner type-brand-label" id="<?php echo esc_attr( $afoideli_mi_id ); ?>"><?php if ( '' !== $afoideli_mi_card['brand']['path'] ) : ?><a href="<?php echo esc_url( afoideli_url( $afoideli_mi_card['brand']['path'] ) ); ?>"><?php echo esc_html( $afoideli_mi_card['brand']['name'] ); ?></a><?php else : ?><?php echo esc_html( $afoideli_mi_card['brand']['name'] ); ?><?php endif; ?></div>
		<h3 class="type-h3"><a href="<?php echo esc_url( afoideli_url( $afoideli_mi_card['path'] ) ); ?>" aria-describedby="<?php echo esc_attr( $afoideli_mi_id ); ?>"><?php echo esc_html( $afoideli_mi_card['name'] ); ?></a></h3>
	</div></div>
	<?php if ( '' !== $afoideli_mi_card['line'] ) : ?><p class="mi-line"><?php echo esc_html( $afoideli_mi_card['line'] ); ?></p><?php endif; ?>

</article>
