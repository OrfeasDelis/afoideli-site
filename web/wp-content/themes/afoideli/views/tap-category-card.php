<?php
/**
 * One card of the taps category page (docs/design/pages/TAP_CATEGORY.md): a collection's or a product's, printed from a
 * card of the listing tables made ready by afoideli_tcat_dress() (inc/tap-category.php). The one markup of a card:
 * views/tap-category.php prints the first batch with it, and every batch the page's script asks for later is printed
 * with it too (D-106), so a card is the same whenever it arrives. The markup, class names and data attributes are the
 * approved proposal's, as the page printed them before.
 *
 * Expects $afoideli_tcat_card (the card), $afoideli_tcat_l (the labels), $afoideli_tcat_eager (whether its picture is
 * the page's first) and $afoideli_tcat_save (the product index in this batch).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_tcat_k   = 'product' === $afoideli_tcat_card['kind'];
$afoideli_tcat_pic = $afoideli_tcat_card['picture'];
$afoideli_tcat_box = $afoideli_tcat_k ? 'ad-media--1x1' . ( $afoideli_tcat_card['contain'] ? ' ad-media--contain' : '' ) : 'ad-media--4x5';
$afoideli_tcat_plus = '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M10 3.5v13M3.5 10h13"></path></svg>';
?>
		<article class="ad-card <?php echo $afoideli_tcat_k ? 'ad-card--model' : 'ad-card--collection'; ?>" data-brand="<?php echo esc_attr( $afoideli_tcat_card['brand']['id'] ); ?>" data-set="<?php echo esc_attr( $afoideli_tcat_k ? $afoideli_tcat_card['set'] : $afoideli_tcat_card['id'] ); ?>"<?php if ( $afoideli_tcat_k ) : ?> data-uses="<?php echo esc_attr( implode( ' ', $afoideli_tcat_card['uses'] ) ); ?>" data-find="<?php echo esc_attr( $afoideli_tcat_card['find'] ); ?>"<?php endif; ?>>
			<div class="ad-card__media">
				<?php
				if ( '' === $afoideli_tcat_pic['url'] ) {
					echo '<div class="ad-media ' . esc_attr( $afoideli_tcat_box ) . ' ad-media--empty"><span class="ad-media__msg">' . esc_html( $afoideli_tcat_l['pending'] ) . '</span></div>';
				} else {
					$afoideli_tcat_look = $afoideli_tcat_k && $afoideli_tcat_card['contain'] ? afoideli_look_card( $afoideli_tcat_pic ) : array( 'class' => '', 'style' => '' );
					echo '<div class="ad-media ' . esc_attr( $afoideli_tcat_box . $afoideli_tcat_look['class'] ) . '"' . ( '' !== $afoideli_tcat_look['style'] ? ' style="' . esc_attr( $afoideli_tcat_look['style'] ) . '"' : '' ) . '><img src="' . esc_url( $afoideli_tcat_pic['url'] ) . '"';
					echo afoideli_family_srcset_attrs( $afoideli_tcat_pic['url'], $afoideli_tcat_pic['width'], afoideli_tcat_sizes()[ $afoideli_tcat_k ? 'product' : 'collection' ], ! $afoideli_tcat_eager ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
					if ( $afoideli_tcat_pic['width'] > 0 && $afoideli_tcat_pic['height'] > 0 ) {
						echo ' width="' . esc_attr( (string) $afoideli_tcat_pic['width'] ) . '" height="' . esc_attr( (string) $afoideli_tcat_pic['height'] ) . '"';
					}
					echo ' alt="' . esc_attr( $afoideli_tcat_pic['alt'] ) . '"';
					echo $afoideli_tcat_eager ? ' loading="eager" fetchpriority="high"' : ' loading="lazy"';
					echo ' decoding="async"';
					if ( '' !== $afoideli_tcat_pic['position'] ) {
						echo ' style="object-position:' . esc_attr( $afoideli_tcat_pic['position'] ) . '"';
					}
					echo '></div>';
				}
				?>
				<?php if ( $afoideli_tcat_k ) : ?>
				<button type="button" class="ad-savebtn site-savebtn" aria-pressed="false" aria-label="<?php echo esc_attr( $afoideli_tcat_l['save'] . ': ' . $afoideli_tcat_card['reference'] ); ?>" data-afd="SaveToggle" data-afd-i="<?php echo esc_attr( (string) $afoideli_tcat_save ); ?>"><?php echo $afoideli_tcat_plus; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				<?php endif; ?>
			</div>
			<div class="ad-card__body">
<?php if ( $afoideli_tcat_k ) : ?>
				<p class="ad-card__brand"><?php echo esc_html( $afoideli_tcat_card['line'] ); ?></p>
				<h3 class="ad-card__name"><a href="<?php echo esc_url( afoideli_url( $afoideli_tcat_card['path'] ) ); ?>" aria-label="<?php echo esc_attr( $afoideli_tcat_card['saved']['item']['name'] ); ?>"><?php echo esc_html( $afoideli_tcat_card['heading'] ); ?></a></h3>
				<?php if ( $afoideli_tcat_card['reference'] !== $afoideli_tcat_card['heading'] ) : ?>
				<p class="ad-card__desc ad-tech ad-card__reference"><?php echo str_replace( '+', '<wbr>+', esc_html( $afoideli_tcat_card['reference'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- only the break is markup. ?></p>
				<?php endif; ?>
				<?php if ( array() !== $afoideli_tcat_card['facts'] ) : ?>
				<ul class="ad-facts"><?php foreach ( $afoideli_tcat_card['facts'] as $afoideli_tcat_f ) : ?><li><?php echo esc_html( $afoideli_tcat_f ); ?></li><?php endforeach; ?></ul>
				<?php endif; ?>
<?php else : ?>
				<p class="ad-card__brand"><?php echo esc_html( $afoideli_tcat_card['brand']['name'] ); ?></p>
				<h3 class="ad-card__name"><a href="<?php echo esc_url( afoideli_url( $afoideli_tcat_card['path'] ) ); ?>"><?php echo esc_html( $afoideli_tcat_card['name'] ); ?></a></h3>
				<?php if ( '' !== $afoideli_tcat_card['summary'] ) : ?>
				<p class="ad-card__desc"><?php echo esc_html( $afoideli_tcat_card['summary'] ); ?></p>
				<?php endif; ?>
				<ul class="ad-facts"><?php foreach ( $afoideli_tcat_card['facts'] as $afoideli_tcat_f ) : ?><li><?php echo esc_html( $afoideli_tcat_f ); ?></li><?php endforeach; ?></ul>
<?php endif; ?>
			</div>
		</article>
