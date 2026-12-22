<?php
/**
 * The main element of a catalogue category page (docs/design/pages/CATALOGUE_CATEGORY.md, D-216), printed from its model
 * (afoideli_catpage_model() in inc/catalogue-category.php), on the tiles category's structure and classes. Complete
 * without script: the filters, the later pages and every card are links. The first group of filters is a line of links,
 * the others open beside it.
 *
 * Expects $afoideli_cc, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_cc_l     = $afoideli_cc['labels'];
$afoideli_cc_p     = $afoideli_cc['products'];
$afoideli_cc_sets  = $afoideli_cc['collections'];
$afoideli_cc_n     = count( $afoideli_cc_sets );
$afoideli_cc_shape = 1 === $afoideli_cc_n ? 'one' : ( $afoideli_cc_n < 4 ? 'few' : 'many' );
?><main id="main" class="site-main td cc" data-afd="EnquirySiteProvider" data-afd-i="0">
<div class="td-in">
	<?php echo afoideli_trail_html( $afoideli_cc['crumbs'], $afoideli_cc['lang'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
	<div class="td-intro">
		<h1 class="type-h1"><?php echo esc_html( $afoideli_cc['name'] ); ?><?php if ( null !== $afoideli_cc['sub'] ) : ?> <span><?php echo esc_html( $afoideli_cc['sub']['name'] ); ?></span><?php endif; ?></h1>
	</div>
<?php if ( $afoideli_cc_n > 0 ) : ?>
	<section id="collections" class="td-set cc-sets cc-sets--<?php echo esc_attr( $afoideli_cc_shape ); ?>" aria-labelledby="collections-title">
		<h2 id="collections-title" class="ad-sr"><?php echo esc_html( $afoideli_cc_l['collections'] ); ?></h2>
		<div class="td-grid" style="--n:<?php echo esc_attr( (string) $afoideli_cc_n ); ?>">
<?php afoideli_catpage_print( $afoideli_cc_sets, $afoideli_cc_l, afoideli_catpage_sizes( $afoideli_cc_n ), true ); ?>
		</div>
	</section>
<?php endif; ?>
<?php if ( array() !== $afoideli_cc['colours'] ) : ?>
	<section id="colours" class="td-set cc-colours" aria-labelledby="colours-title">
		<h2 id="colours-title" class="cc-title type-h2"><?php echo esc_html( $afoideli_cc_l['colours'] ); ?></h2>
	<?php foreach ( $afoideli_cc['colours'] as $afoideli_cc_t ) : ?>
		<?php if ( count( $afoideli_cc['colours'] ) > 1 ) : ?>
		<div class="cc-tone">
			<h3 class="type-h3"><a href="<?php echo esc_url( afoideli_url( $afoideli_cc_t['path'] ) ); ?>"><?php echo esc_html( $afoideli_cc_t['name'] ); ?></a></h3>
			<p class="td-owner"><a href="<?php echo esc_url( afoideli_url( $afoideli_cc_t['brand']['path'] ) ); ?>"><?php echo esc_html( $afoideli_cc_t['brand']['name'] ); ?></a></p>
			<?php if ( $afoideli_cc_t['total'] > count( $afoideli_cc_t['cards'] ) ) : ?><a class="cc-every" aria-label="<?php echo esc_attr( $afoideli_cc_l['every'] . ', ' . $afoideli_cc_t['name'] ); ?>" href="<?php echo esc_url( afoideli_url( $afoideli_cc_t['path'] . '#range' ) ); ?>"><?php echo esc_html( $afoideli_cc_l['every'] ); ?></a><?php endif; ?>
		</div>
		<?php endif; ?>
		<div class="td-grid"<?php echo 0 === count( $afoideli_cc_t['cards'] ) % 3 && 0 !== count( $afoideli_cc_t['cards'] ) % 4 ? ' data-threes' : ''; ?>>
<?php afoideli_catpage_print( $afoideli_cc_t['cards'], $afoideli_cc_l, afoideli_tiles_sizes() ); ?>
		</div>
	<?php endforeach; ?>
	</section>
<?php endif; ?>
<?php if ( $afoideli_cc_p['scope'] > 0 ) : ?>
	<section id="products" class="td-set cc-products" aria-labelledby="products-title">
		<h2 id="products-title" class="cc-title type-h2"><?php echo esc_html( $afoideli_cc_l['products'] ); ?></h2>
	<?php
	if ( array() !== $afoideli_cc['groups'] ) :
		$afoideli_cc_links = static function ( $group ) {
			foreach ( $group['choices'] as $choice ) {
				echo '<a href="' . esc_url( afoideli_url( $choice['path'] ) ) . '"' . ( $choice['current'] ? ' aria-current="true"' : '' ) . '>' . esc_html( $choice['text'] ) . '</a>';
			}
		};
		$afoideli_cc_line = 'line' === $afoideli_cc['groups'][0]['id'] ? array_shift( $afoideli_cc['groups'] ) : null;
		?>
		<nav class="cc-filters" aria-label="<?php echo esc_attr( $afoideli_cc_l['filters'] ); ?>">
		<?php if ( null !== $afoideli_cc_line ) : ?>
			<div class="cc-group cc-chips" role="group" aria-label="<?php echo esc_attr( $afoideli_cc_line['label'] ); ?>"><?php $afoideli_cc_links( $afoideli_cc_line ); ?></div>
		<?php endif; ?>
		<?php if ( array() !== $afoideli_cc['groups'] ) : ?>
			<div class="cc-menus">
			<?php
			foreach ( $afoideli_cc['groups'] as $afoideli_cc_g ) :
				$afoideli_cc_on = array_column( array_filter( $afoideli_cc_g['choices'], static fn( $choice ) => $choice['current'] ), 'text' )[0] ?? '';
				$afoideli_cc_on = $afoideli_cc_on === $afoideli_cc_g['choices'][0]['text'] ? '' : $afoideli_cc_on;
				?>
				<details class="cc-group cc-menu" aria-label="<?php echo esc_attr( $afoideli_cc_g['label'] ); ?>"><summary><?php echo esc_html( $afoideli_cc_g['label'] . ( '' !== $afoideli_cc_on ? ': ' . $afoideli_cc_on : '' ) ); ?></summary><div><?php $afoideli_cc_links( $afoideli_cc_g ); ?></div></details>
			<?php endforeach; ?>
			</div>
		<?php endif; ?>
		</nav>
	<?php endif; ?>
		<p class="ad-sr" role="status"><?php echo esc_html( afoideli_family_count( $afoideli_cc_l, 'prod', $afoideli_cc_p['total'] ) ); ?></p>
		<p class="td-error" role="alert" hidden><?php echo esc_html( $afoideli_cc_l['failed'] ); ?></p>
	<?php if ( array() !== $afoideli_cc_p['cards'] ) : ?>
		<div class="td-grid">
<?php afoideli_catpage_print( $afoideli_cc_p['cards'], $afoideli_cc_l, afoideli_tiles_sizes(), 0 === $afoideli_cc_n ); ?>
		</div>
	<?php else : ?>
		<p class="td-empty"><?php echo esc_html( $afoideli_cc_l['empty'] ); ?> <a href="<?php echo esc_url( afoideli_url( $afoideli_cc['path'] . '#products' ) ); ?>"><?php echo esc_html( $afoideli_cc_l['clear'] ); ?></a></p>
	<?php endif; ?>
		<div class="td-page"><?php if ( '' !== $afoideli_cc_p['next'] ) : ?><a href="<?php echo esc_url( afoideli_url( $afoideli_cc_p['next'] ) ); ?>"><?php echo esc_html( $afoideli_cc_l['more'] ); ?></a><?php endif; ?></div>
	</section>
<?php endif; ?>
	<section class="td-makers" id="makers">
		<h2 class="type-h3"><?php echo esc_html( $afoideli_cc_l['brands'] ); ?></h2>
		<div><?php foreach ( $afoideli_cc['makers'] as $afoideli_cc_maker ) : ?><a href="<?php echo esc_url( afoideli_url( $afoideli_cc_maker['path'] ) ); ?>"><?php echo afoideli_brand_mark( (string) $afoideli_cc_maker['id'], $afoideli_cc_maker['name'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></a>
		<?php endforeach; ?></div>
	</section>
</div>
<div class="ad-wrap"><?php echo afoideli_family_assist_html( $afoideli_cc['assist'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div>
</main>
