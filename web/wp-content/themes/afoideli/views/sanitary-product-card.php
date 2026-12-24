<?php
/**
 * A product's card on every sanitary page (afoideli_sanware_print_product() in inc/sanitary-shared.php): the whole
 * piece, its maker, its short name and what it is; the plus that saves it; and, when a finish is chosen, its samples
 * and names. The plus is shown by the script that can save.
 *
 * Expects $afoideli_sw_card, $afoideli_sw_l, $afoideli_sw_level.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_sw_pic   = $afoideli_sw_card['picture'];
$afoideli_sw_picks = (array) ( $afoideli_sw_card['picks'] ?? array() );
// How the photograph stands in its frame, from what was measured of it (inc/piece-frames.php): a room crops to the frame,
// a cut-out lies on the page's warm ground, a studio photograph on its own wall's colour.
$afoideli_sw_frame = '' !== (string) $afoideli_sw_pic['url'] ? afoideli_look_frame( $afoideli_sw_pic['url'] ) : null;
$afoideli_sw_look  = empty( $afoideli_sw_card['contain'] ) ? ' interior' : ( null !== $afoideli_sw_frame && 's' === $afoideli_sw_frame[0] ? ' studio' : ' cut' );
$afoideli_sw_wall  = ' studio' === $afoideli_sw_look ? ' style="--wall:' . esc_attr( $afoideli_sw_frame[1] ) . ';--floor:' . esc_attr( $afoideli_sw_frame[2] ) . '"' : '';
$afoideli_sw_names = implode( ' / ', array_filter( array_column( $afoideli_sw_picks, 'name' ), 'strlen' ) );
$afoideli_sw_extra = '';
foreach ( (array) ( $afoideli_sw_card['data'] ?? array() ) as $afoideli_sw_key => $afoideli_sw_value ) {
	$afoideli_sw_extra .= ' data-' . $afoideli_sw_key . '="' . esc_attr( (string) $afoideli_sw_value ) . '"';
}
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped where each part is made.
?>
<article class="card product-card<?php echo $afoideli_sw_look; ?>" data-product="<?php echo esc_attr( $afoideli_sw_card['id'] ); ?>"<?php echo $afoideli_sw_extra; ?>>
	<div class="cover"<?php echo $afoideli_sw_wall; ?>><?php if ( '' !== (string) $afoideli_sw_pic['url'] ) : ?><img class="setting" src="<?php echo esc_url( $afoideli_sw_pic['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_sw_pic['url'], (int) $afoideli_sw_pic['width'], afoideli_sanware_card_sizes() ); ?> width="<?php echo (int) $afoideli_sw_pic['width']; ?>" height="<?php echo (int) $afoideli_sw_pic['height']; ?>" alt="<?php echo esc_attr( $afoideli_sw_pic['alt'] ); ?>" loading="lazy" decoding="async"><?php else : ?><span class="cover-none"><?php echo esc_html( $afoideli_sw_l['pending'] ); ?></span><?php endif; ?><span class="selected-dots"><?php
	foreach ( $afoideli_sw_picks as $afoideli_sw_pick ) {
		echo '' !== $afoideli_sw_pick['sample'] ? afoideli_sanware_dot( $afoideli_sw_pick['sample'], 26 ) : '';
	}
	?></span></div>
	<div class="card-info"><div><p class="eyebrow"><?php echo esc_html( $afoideli_sw_card['brand'] ); ?></p><<?php echo $afoideli_sw_level; ?>><a href="<?php echo esc_url( afoideli_url( $afoideli_sw_card['path'] ) ); ?>"><?php echo esc_html( $afoideli_sw_card['name'] ); ?><?php if ( '' !== $afoideli_sw_card['type'] ) : ?><span class="sr"> · <?php echo esc_html( $afoideli_sw_card['type'] ); ?></span><?php endif; ?></a></<?php echo $afoideli_sw_level; ?>></div></div>
	<?php if ( '' !== $afoideli_sw_card['type'] ) : ?><p class="card-type" aria-hidden="true"><?php echo esc_html( $afoideli_sw_card['type'] ); ?></p><?php endif; ?>
	<p class="card-spec"<?php echo '' === $afoideli_sw_names ? ' hidden' : ''; ?>><?php echo esc_html( $afoideli_sw_names ); ?></p>
	<button type="button" class="plus-btn site-savebtn" aria-pressed="false" aria-label="<?php echo esc_attr( $afoideli_sw_l['save'] . ': ' . trim( $afoideli_sw_card['name'] . ' ' . $afoideli_sw_card['type'] ) ); ?>" hidden><?php echo str_replace( 'class="ic', 'class="ad-icon ic', afoideli_sanware_icon( 'plus' ) ); ?></button>
</article>
<?php // phpcs:enable ?>
