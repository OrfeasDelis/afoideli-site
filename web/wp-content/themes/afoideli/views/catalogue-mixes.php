<?php
/**
 * What natural materials show under their opener (docs/design/pages/CATALOGUE_CATEGORY.md, "D-224"), included by
 * views/catalogue-surface.php and printed from the model of inc/catalogue-mixes.php: a card for each material; a material's
 * collections on the tiles' cards; its colours by collection, with the close view's empty frame; or two mixes side by side (D-226). Complete without
 * script: a card, a colour, a collection and a view are links, the two selects a GET form, the table a native disclosure.
 *
 * Expects $afoideli_cs, the model, and the closures of catalogue-surface.php that print an address and an icon.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_cm_l     = $afoideli_cs['labels'];
$afoideli_cm_child = null !== $afoideli_cs['sub'];
$afoideli_cm_none  = '<span class="ad-media__msg">' . esc_html( $afoideli_cm_l['pending'] ) . '</span>';

/** A colour's picture in its frame, or «Εικόνα σε αναμονή». */
$afoideli_cm_sample = static function ( $url, $sizes, $eager = false ) use ( $afoideli_cm_none ) {
	return '' === $url ? '<span class="cs-sample cm-none">' . $afoideli_cm_none . '</span>'
		: '<span class="cs-sample"><img src="' . esc_url( $url ) . '"' . afoideli_family_srcset_attrs( $url, 0, $sizes, ! $eager ) . ' alt="" loading="' . ( $eager ? 'eager' : 'lazy' ) . '" decoding="async"></span>';
};
/** The makers, each to its profile, and the counts. */
$afoideli_cm_about = static function ( $makers, $counts ) use ( $afoideli_cs_url ) {
	$parts = array_map( static fn( $maker ) => '<a href="' . $afoideli_cs_url( $maker['path'] ) . '">' . esc_html( $maker['name'] ) . '</a>', $makers );
	return '<p class="cm-about">' . implode( ' <span aria-hidden="true">·</span> ', array_merge( $parts, array_map( static fn( $text ) => '<span>' . esc_html( $text ) . '</span>', $counts ) ) ) . '</p>';
};
/** The views of the page: [ words, path, current ]. */
$afoideli_cm_views = static function ( $views, $in = true ) use ( $afoideli_cs_url, $afoideli_cm_l ) {
	$html = '';
	foreach ( $views as $view ) {
		$html .= '<a' . ( $in ? ' data-in' : '' ) . ' href="' . $afoideli_cs_url( $view[1] ) . '"' . ( ! empty( $view[2] ) ? ' aria-current="true"' : '' ) . '>' . esc_html( $view[0] ) . '</a>';
	}
	return '' === $html ? '' : '<nav class="cm-views' . ( $in ? ' cm-views--in' : '' ) . '" aria-label="' . esc_attr( $afoideli_cm_l['view'] ) . '">' . $html . '</nav>';
};
$afoideli_cm_wide = $afoideli_cm_child && ( $afoideli_cs['wood'] || count( $afoideli_cs['collections'] ) > 1 );
$afoideli_cm_both = array_filter(
	array(
		$afoideli_cm_wide || ! $afoideli_cm_child ? array( $afoideli_cm_l['collections'], $afoideli_cs['path'] . '#browse', 'collections' === $afoideli_cs['view'] ) : null,
		$afoideli_cm_child ? array( $afoideli_cm_l['colours'], $afoideli_cm_wide ? afoideli_catviews_at( $afoideli_cs['path'], array( 'view' => 'colours' ) ) : $afoideli_cs['path'] . '#browse', '' === $afoideli_cs['view'] ) : null,
		$afoideli_cs['settled'] && $afoideli_cm_child ? array( $afoideli_cm_l['rooms'], afoideli_catviews_at( $afoideli_cs['path'], array( 'view' => 'settings' ) ), 'settings' === $afoideli_cs['view'] ) : null,
		$afoideli_cs['wood'] ? null : array( $afoideli_cm_l['compare'], afoideli_catviews_at( $afoideli_cs['path'], array( 'view' => 'compare' ) ), 'compare' === $afoideli_cs['view'] ),
	)
);
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- the closures escape what they print; the icons are fixed markup.
?>
<?php if ( $afoideli_cm_child ) : ?>
	<nav class="td-trail cm-trail type-body-sm" aria-label="<?php echo esc_attr( $afoideli_cs['trail'] ); ?>"><a href="<?php echo $afoideli_cs_url( $afoideli_cs['home']['path'] ); ?>"><?php echo esc_html( $afoideli_cs['home']['label'] ); ?></a> <span aria-hidden="true">/</span> <a href="<?php echo $afoideli_cs_url( $afoideli_cs['base'] ); ?>"><?php echo esc_html( $afoideli_cs['name'] ); ?></a> <span aria-hidden="true">/</span> <span aria-current="page"><?php echo esc_html( $afoideli_cs['sub']['name'] ); ?></span></nav>
<?php elseif ( array() === $afoideli_cs_deck ) : ?>
	<div class="td-intro cs-intro"><?php echo $afoideli_cs_h1( 'type-h1' ); ?></div>
<?php endif; ?>
<section id="browse" class="cs-browse cm" aria-label="<?php echo esc_attr( $afoideli_cm_child ? $afoideli_cs['sub']['name'] : $afoideli_cs['name'] ); ?>">
<?php if ( $afoideli_cm_child ) : ?>
	<div class="cm-head cm-head--page"><div><h1><?php echo esc_html( $afoideli_cs['sub']['name'] ); ?></h1>
		<?php echo $afoideli_cm_about( $afoideli_cs['wood'] ? array() : $afoideli_cs['makers'], $afoideli_cs['told'] ); ?></div>
		<?php echo $afoideli_cs['total'] > 1 ? $afoideli_cm_views( $afoideli_cm_both ) : ''; ?></div>
<?php elseif ( isset( $afoideli_cs['compare'] ) ) : ?>
	<div class="cm-head"><h2><?php echo esc_html( $afoideli_cm_l['compare'] ); ?></h2><?php echo $afoideli_cm_views( $afoideli_cm_both ); ?></div>
<?php endif; ?>
	<p class="td-error" role="alert" hidden><?php echo esc_html( $afoideli_cm_l['failed'] ); ?></p>
<?php if ( isset( $afoideli_cs['compare'] ) ) : ?>
	<?php
	$afoideli_cm_c = $afoideli_cs['compare'];
	if ( $afoideli_cm_child ) {
		echo '<h2 class="ad-sr">' . esc_html( $afoideli_cm_l['compare'] ) . '</h2>';
	}
	?>
	<div class="cs-compare">
		<form class="cs-form cm-form" method="get" action="<?php echo $afoideli_cs_url( $afoideli_cs['path'] . '#browse' ); ?>"><input type="hidden" name="view" value="compare">
		<div class="cs-pair">
		<?php foreach ( $afoideli_cm_c['sides'] as $afoideli_cm_i => $afoideli_cm_side ) : ?>
			<div><label><span><?php echo esc_html( $afoideli_cm_l['mix'] . ' ' . ( $afoideli_cm_i + 1 ) ); ?></span><select name="<?php echo 0 === $afoideli_cm_i ? 'a' : 'b'; ?>">
			<?php
			foreach ( $afoideli_cm_c['choices'] as $afoideli_cm_set ) {
				$afoideli_cm_options = '';
				foreach ( $afoideli_cm_set['options'] as list( $afoideli_cm_key, $afoideli_cm_text ) ) {
					$afoideli_cm_options .= '<option value="' . esc_attr( $afoideli_cm_key ) . '"' . ( $afoideli_cm_key === $afoideli_cm_side['key'] ? ' selected' : '' ) . ( $afoideli_cm_key === $afoideli_cm_c['sides'][ 1 - $afoideli_cm_i ]['key'] ? ' disabled' : '' ) . '>' . esc_html( $afoideli_cm_text ) . '</option>';
				}
				echo '<optgroup label="' . esc_attr( $afoideli_cm_set['name'] ) . '">' . $afoideli_cm_options . '</optgroup>';
			}
			?>
				</select></label>
				<a class="cs-side" href="<?php echo $afoideli_cs_url( $afoideli_cm_side['path'] ); ?>"><?php echo $afoideli_cm_sample( $afoideli_cm_side['swatch'], '46vw', true ); ?><span class="cs-name"><b><span class="ad-sr"><?php echo esc_html( $afoideli_cm_side['full'] ); ?>, </span><?php echo esc_html( $afoideli_cm_side['set'] ); ?></b><?php echo $afoideli_cs_go; ?></span></a>
				<?php echo '' !== $afoideli_cm_side['desc'] ? '<p class="cs-desc">' . esc_html( $afoideli_cm_side['desc'] ) . '</p>' : ''; ?></div>
		<?php endforeach; ?>
		</div><button type="submit" class="cs-send"><?php echo esc_html( $afoideli_cm_l['show'] ); ?></button></form>
	<?php if ( array() !== $afoideli_cm_c['rows'] ) : ?>
		<details class="cm-technical"><summary><?php echo esc_html( $afoideli_cm_l['technical'] ) . $afoideli_cs_svg( 'm5 9 7 7 7-7' ); ?></summary>
		<div class="cm-scroll" tabindex="0" role="region" aria-label="<?php echo esc_attr( $afoideli_cm_l['technical'] ); ?>"><table class="cs-table"><caption class="ad-sr"><?php echo esc_html( $afoideli_cm_l['compare'] . ': ' . $afoideli_cm_c['sides'][0]['full'] . ', ' . $afoideli_cm_c['sides'][1]['full'] ); ?></caption>
			<thead><tr><th scope="col"><?php echo esc_html( $afoideli_cm_l['property'] ); ?></th><?php foreach ( $afoideli_cm_c['sides'] as $afoideli_cm_side ) : ?><th scope="col"><?php echo esc_html( $afoideli_cm_side['full'] ); ?></th><?php endforeach; ?></tr></thead>
			<tbody><?php foreach ( $afoideli_cm_c['rows'] as $afoideli_cm_row ) : ?><tr><th scope="row"><?php echo esc_html( $afoideli_cm_row['label'] ); ?><?php echo '' !== $afoideli_cm_row['norm'] ? ' <small>' . esc_html( $afoideli_cm_row['norm'] ) . '</small>' : ''; ?></th><?php foreach ( $afoideli_cm_row['values'] as $afoideli_cm_value ) : ?><td><?php echo '' !== $afoideli_cm_value ? esc_html( $afoideli_cm_value ) : '<span aria-hidden="true">–</span><span class="ad-sr">' . esc_html( $afoideli_cm_l['unstated'] ) . '</span>'; ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></div></details>
	<?php else : ?>
		<p class="cm-no-rows"><?php echo esc_html( $afoideli_cm_l['no_rows'] ); ?> <a href="<?php echo $afoideli_cs_url( $afoideli_cm_c['ask'] ); ?>"><?php echo esc_html( $afoideli_cm_l['ask_rows'] ); ?></a></p>
	<?php endif; ?>
		<a class="cm-ask" href="<?php echo $afoideli_cs_url( $afoideli_cm_c['samples'] ); ?>"><?php echo esc_html( $afoideli_cm_l['samples'] ) . $afoideli_cs_go; ?></a>
	</div>
<?php elseif ( 'collections' === $afoideli_cs['view'] ) : ?>
	<?php if ( $afoideli_cs['wood'] && 1 === count( $afoideli_cs['cards'] ) ) : // A maker's one collection, whole width (D-227). ?>
		<?php $afoideli_cm_one = $afoideli_cs['cards'][0]; ?>
	<a class="cm-one" data-id="<?php echo esc_attr( $afoideli_cm_one['id'] ); ?>" href="<?php echo $afoideli_cs_url( $afoideli_cm_one['path'] ); ?>"><span class="cm-one-photo"><?php echo '' !== $afoideli_cm_one['picture']['url'] ? str_replace( ' loading="lazy"', ' fetchpriority="high"', $afoideli_cs_img( $afoideli_cm_one['picture'], '(max-width: 760px) 100vw, 56vw' ) ) : $afoideli_cm_none; ?></span>
		<span class="cm-one-words"><span class="cm-one-name" role="heading" aria-level="2"><?php echo esc_html( $afoideli_cm_one['name'] ) . $afoideli_cs_go; ?></span><?php echo '' !== $afoideli_cm_one['species'] ? '<small>' . esc_html( $afoideli_cm_one['species'] ) . '</small>' : ''; ?><span class="cm-one-told"><?php echo esc_html( $afoideli_cm_one['summary'] ); ?></span><span class="cm-one-strip" aria-hidden="true"><?php
		foreach ( $afoideli_cm_one['bands'] as $afoideli_cm_band ) {
			echo '<img src="' . esc_url( $afoideli_cm_band['url'] ) . '"' . afoideli_family_srcset_attrs( $afoideli_cm_band['url'], 0, '80px' ) . ' alt="" loading="lazy" decoding="async">';
		}
		?></span></span></a>
	<?php else : ?>
	<div class="td-grid cm-collections"><?php afoideli_tiles_print_cards( $afoideli_cs['cards'], afoideli_tiles_labels( $afoideli_cs['lang'] ), true ); ?></div>
	<?php endif; ?>
<?php elseif ( $afoideli_cm_child ) : ?>
	<?php if ( array() !== $afoideli_cs['series'] ) : ?>
	<nav class="cm-series" aria-label="<?php echo esc_attr( $afoideli_cm_l['collections'] ); ?>"><?php foreach ( $afoideli_cs['series'] as list( $afoideli_cm_text, $afoideli_cm_path, $afoideli_cm_on, $afoideli_cm_n ) ) : ?><a data-in href="<?php echo $afoideli_cs_url( $afoideli_cm_path ); ?>"<?php echo $afoideli_cm_on ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $afoideli_cm_text ); ?> <small><?php echo (int) $afoideli_cm_n; ?></small></a><?php endforeach; ?></nav>
	<?php endif; ?>
	<?php
	$afoideli_cm_at = 0;
	foreach ( $afoideli_cs['ranges'] as $afoideli_cm_range ) :
		?>
	<section class="cm-range" data-set="<?php echo esc_attr( $afoideli_cm_range['id'] ); ?>" data-title="<?php echo esc_attr( $afoideli_cm_range['maker'] . ' · ' . $afoideli_cm_range['name'] ); ?>"<?php echo '' === $afoideli_cm_range['every'] && ! $afoideli_cs['wood'] ? ' data-whole' : ''; ?>>
		<div class="cm-intro"><h2><a href="<?php echo $afoideli_cs_url( $afoideli_cm_range['path'] ); ?>"><?php echo esc_html( $afoideli_cm_range['name'] ); ?></a></h2><?php echo '' !== $afoideli_cm_range['lead'] ? '<p>' . esc_html( $afoideli_cm_range['lead'] ) . '</p>' : ''; ?></div>
		<div class="cm-shades<?php echo $afoideli_cs['wood'] ? ( 'settings' === $afoideli_cs['view'] ? ' cm-shades--rooms' : ' cm-shades--strips' ) : ''; ?>">
		<?php foreach ( $afoideli_cm_range['shades'] as $afoideli_cm_shade ) : ?>
			<a class="cs-shade" data-col="<?php echo esc_attr( $afoideli_cm_shade['id'] ); ?>" href="<?php echo $afoideli_cs_url( $afoideli_cm_shade['path'] ); ?>"><?php echo 'settings' === $afoideli_cs['view'] ? '<span class="cs-sample">' . $afoideli_cs_img( $afoideli_cm_shade['room'], '(max-width: 760px) 46vw, 30vw' ) . '</span>' : $afoideli_cm_sample( $afoideli_cm_shade['swatch'], $afoideli_cs['wood'] ? '(max-width: 760px) 100vw, 46vw' : ( count( $afoideli_cm_range['shades'] ) === 2 ? '46vw' : '(max-width: 760px) 46vw, (max-width: 1050px) 30vw, 22vw' ), ++$afoideli_cm_at < 3 ); ?><span class="cs-name"><b><?php echo esc_html( $afoideli_cm_shade['name'] ); ?></b> <small><?php echo esc_html( $afoideli_cm_shade['note'] ); ?></small><?php echo $afoideli_cs_go; ?></span><?php echo '' !== $afoideli_cm_shade['desc'] ? '<span class="cm-words">' . esc_html( $afoideli_cm_shade['desc'] ) . '</span>' : ''; ?></a>
		<?php endforeach; ?>
		</div>
		<?php echo '' !== $afoideli_cm_range['every'] ? '<a class="cm-every" href="' . $afoideli_cs_url( $afoideli_cm_range['every'] ) . '">' . esc_html( $afoideli_cm_l['every'] . ' (' . $afoideli_cm_range['total'] . ')' ) . '</a>' : ''; ?>
	</section>
	<?php endforeach; ?>
<?php else : ?>
	<?php if ( array() !== $afoideli_cs['materials'] ) : ?>
	<div class="cm-materials">
		<?php foreach ( $afoideli_cs['materials'] as $afoideli_cm_material ) : ?>
		<a class="cu-card<?php echo null === $afoideli_cm_material['picture'] ? '' : ' cu-card--photo'; ?>" data-id="<?php echo esc_attr( $afoideli_cm_material['id'] ); ?>" href="<?php echo $afoideli_cs_url( $afoideli_cm_material['path'] ); ?>"><?php echo null === $afoideli_cm_material['picture'] ? '' : $afoideli_cs_img( $afoideli_cm_material['picture'], '100vw', false ); ?><h2><?php echo esc_html( $afoideli_cm_material['name'] ); ?></h2><span><?php echo esc_html( $afoideli_cm_material['line'] ) . $afoideli_cs_go; ?></span></a>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
	<?php if ( array() !== $afoideli_cs['loose'] ) : ?>
	<div class="td-grid cm-collections"><?php afoideli_tiles_print_cards( $afoideli_cs['loose'], afoideli_tiles_labels( $afoideli_cs['lang'] ) ); ?></div>
	<?php endif; ?>
<?php endif; ?>
</section>
<p class="ad-sr" role="status" id="cm-status" data-pending="<?php echo esc_attr( $afoideli_cm_l['pending'] ); ?>"></p>
<?php if ( $afoideli_cm_child && ! $afoideli_cs['wood'] ) : ?>
<dialog class="cm-panel" aria-labelledby="cm-mix" data-samples="<?php echo $afoideli_cs_url( afoideli_mixes_contact( $afoideli_cs['lang'], 'samples', array( array( 'SET', 'COL' ) ) ) ); ?>" data-compare="<?php echo $afoideli_cs_url( $afoideli_cs['path'] ); ?>">
	<div class="cm-top"><div aria-live="polite"><h2 id="cm-mix"></h2><p></p></div><button type="button" class="cm-close" aria-label="<?php echo esc_attr( $afoideli_cm_l['close'] ); ?>"><?php echo $afoideli_cs_svg( 'm5 5 14 14M19 5 5 19' ); ?></button></div>
	<div class="cs-sample"></div>
	<div class="cm-steps"><button type="button" data-step="-1"><?php echo $afoideli_cs_svg( 'M21 12H4m7-7-7 7 7 7' ) . esc_html( $afoideli_cm_l['prev'] ); ?></button><button type="button" data-step="1"><?php echo esc_html( $afoideli_cm_l['next'] ) . $afoideli_cs_go; ?></button></div>
	<p class="cs-desc"></p>
	<a class="cm-ask"><?php echo esc_html( $afoideli_cm_l['sample'] ) . $afoideli_cs_go; ?></a>
	<a class="cm-compare"><?php echo esc_html( $afoideli_cm_l['compare'] ); ?></a>
</dialog>
<?php endif; ?>
