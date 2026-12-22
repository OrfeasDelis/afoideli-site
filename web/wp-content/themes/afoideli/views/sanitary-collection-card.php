<?php
/**
 * One product of a sanitary collection's page: its picture, the +, its name linking its page, its size and code, and,
 * while a finish is chosen that its picture does not show, that finish. The same markup in the first HTML and in every
 * later answer of the plugin's route (inc/sanitary-collection.php, afoideli_sancol_cards_html).
 *
 * Set by the caller: $afoideli_sc_card (afoideli_sancol_dress()), $afoideli_sc_l (afoideli_sancol_labels()),
 * $afoideli_sc_page. Reads no record.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_sc_c       = $afoideli_sc_card;
$afoideli_sc_name    = (string) $afoideli_sc_c['line'];
$afoideli_sc_picture = $afoideli_sc_c['picture'];
$afoideli_sc_size    = (string) $afoideli_sc_c['size_text'];
$afoideli_sc_code    = (string) ( $afoideli_sc_c['code'] ?? '' );
$afoideli_sc_json    = static function ( $value ) {
	return (string) wp_json_encode( (object) $value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
};
?>
<li class="ic-piece" id="<?php echo esc_attr( (string) $afoideli_sc_c['slug'] ); ?>" data-id="<?php echo esc_attr( (string) $afoideli_sc_c['id'] ); ?>" data-name="<?php echo esc_attr( (string) $afoideli_sc_c['name'] ); ?>" data-parts="<?php echo esc_attr( implode( ' ', $afoideli_sc_c['parts'] ) ); ?>" data-choices="<?php echo esc_attr( $afoideli_sc_json( $afoideli_sc_c['choices'] ) ); ?>" data-fits="<?php echo esc_attr( implode( ' ', $afoideli_sc_c['fit_ids'] ) ); ?>"<?php echo array() !== $afoideli_sc_c['photo_map'] ? ' data-photos="' . esc_attr( $afoideli_sc_json( $afoideli_sc_c['photo_map'] ) ) . '"' : ''; ?><?php echo array() !== $afoideli_sc_c['ref_map'] ? ' data-refs="' . esc_attr( $afoideli_sc_json( $afoideli_sc_c['ref_map'] ) ) . '"' : ''; ?>>
	<article class="ad-card ad-card--model">
		<div class="ad-card__media">
<?php if ( '' !== $afoideli_sc_picture['url'] ) : ?>
			<div class="ad-media ad-media--1x1<?php echo ! empty( $afoideli_sc_c['contain'] ) ? ' ad-media--contain' : ''; ?>"<?php echo ! empty( $afoideli_sc_c['contain'] ) ? ' data-light' : ''; ?>>
				<img src="<?php echo esc_url( $afoideli_sc_picture['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_sc_picture['url'], (int) ( $afoideli_sc_picture['width'] ?? 0 ), afoideli_sancol_sizes()['card'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> alt="<?php echo esc_attr( (string) ( $afoideli_sc_picture['alt'] ?? '' ) ); ?>"<?php echo (int) ( $afoideli_sc_picture['width'] ?? 0 ) > 0 ? ' width="' . esc_attr( (string) (int) $afoideli_sc_picture['width'] ) . '" height="' . esc_attr( (string) (int) $afoideli_sc_picture['height'] ) . '"' : ''; ?> loading="lazy" decoding="async">
			</div>
<?php endif; ?>
			<button type="button" class="ad-savebtn site-savebtn" aria-pressed="false" aria-label="<?php echo esc_attr( $afoideli_sc_l['save_card'] . ': ' . $afoideli_sc_name ); ?>" hidden><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M10 3.5v13M3.5 10h13"></path></svg></button>
		</div>
		<div class="ad-card__body">
			<h3 class="ad-card__name"><a href="<?php echo esc_url( afoideli_url( (string) $afoideli_sc_c['path'] ) ); ?>"><?php echo esc_html( $afoideli_sc_name ); ?></a></h3>
<?php if ( '' !== $afoideli_sc_size || '' !== $afoideli_sc_code || array() !== $afoideli_sc_c['ref_map'] ) : ?>
			<p class="ic-spec"><?php if ( '' !== $afoideli_sc_size ) : ?><span><?php echo esc_html( ( 'cabinet' === ( $afoideli_sc_c['part'] ?? '' ) ? $afoideli_sc_l['cabinet'] . ' ' : '' ) . $afoideli_sc_size ); ?></span><?php endif; ?><?php if ( '' !== $afoideli_sc_code || array() !== $afoideli_sc_c['ref_map'] ) : ?><span class="ic-code"<?php echo '' === $afoideli_sc_code ? ' hidden' : ''; ?>><span class="ad-sr"><?php echo esc_html( $afoideli_sc_l['code'] ); ?> </span><span data-code><?php echo esc_html( $afoideli_sc_code ); ?></span></span><?php endif; ?></p>
<?php endif; ?>
			<p class="ic-match" hidden></p>
		</div>
	</article>
</li>
