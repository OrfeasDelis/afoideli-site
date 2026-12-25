<?php
/**
 * The main element of natural materials, parquet and wall panels (docs/design/pages/CATALOGUE_CATEGORY.md, "D-223"),
 * printed from its model (afoideli_catviews_model() in inc/catalogue-views.php): the opener of the tiles category, one
 * line of views, the choices, the neighbours. Complete without script: every view, choice and later page is a link or a
 * GET form the server answers. The opener's classes are the tiles' (`tl-`), what is these pages' alone is `cs-`.
 *
 * Expects $afoideli_cc, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_cs      = $afoideli_cc;
$afoideli_cs_l    = $afoideli_cs['labels'];
$afoideli_cs_deck = $afoideli_cs['opener'];
$afoideli_cs_url  = static fn( $path ) => esc_url( afoideli_url( $path ) );
$afoideli_cs_svg  = static fn( $path ) => '<svg class="ad-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . esc_attr( $path ) . '"/></svg>';
$afoideli_cs_go   = $afoideli_cs_svg( 'M3 12h17m-7-7 7 7-7 7' );
$afoideli_cs_h1   = static fn( $class ) => '<h1 class="' . $class . '">' . esc_html( $afoideli_cs['name'] ) . ( null !== $afoideli_cs['sub'] ? ' <span>' . esc_html( $afoideli_cs['sub']['name'] ) . '</span>' : '' ) . '</h1>';

/** A sample or a board: the picture of one colour, its name and its code, one link. */
$afoideli_cs_shade = static function ( $picture, $name, $note, $path ) use ( $afoideli_cs_url, $afoideli_cs_go ) {
	return '<a class="cs-shade" href="' . $afoideli_cs_url( $path ) . '"><span class="cs-sample"><img src="' . esc_url( $picture ) . '"' . afoideli_family_srcset_attrs( $picture, 0, '(max-width: 760px) 50vw, 30vw' ) . ' alt="" loading="lazy" decoding="async"></span>'
		. '<span class="cs-name"><b>' . esc_html( $name ) . '</b>' . ( '' !== $note ? ' <small>' . esc_html( $note ) . '</small>' : '' ) . $afoideli_cs_go . '</span></a>';
};
/** A picture of a card, with its widths and its size. */
$afoideli_cs_img = static function ( $picture, $sizes, $alt = true ) {
	return '<img src="' . esc_url( $picture['url'] ) . '"' . afoideli_family_srcset_attrs( $picture['url'], (int) $picture['width'], $sizes ) . ( $picture['width'] > 0 ? ' width="' . (int) $picture['width'] . '" height="' . (int) $picture['height'] . '"' : '' )
		. ' alt="' . esc_attr( $alt ? $picture['alt'] : '' ) . '" loading="lazy" decoding="async"' . ( '' !== ( $picture['position'] ?? '' ) ? ' style="object-position:' . esc_attr( $picture['position'] ) . '"' : '' ) . '>';
};
/** A select of a form: the options as { value, words, chosen, off }. */
$afoideli_cs_select = static function ( $name, $label, $options ) {
	$html = '<label><span>' . esc_html( $label ) . '</span><select name="' . esc_attr( $name ) . '">';
	foreach ( $options as list( $value, $words, $chosen, $off ) ) {
		$html .= '<option value="' . esc_attr( $value ) . '"' . ( $chosen ? ' selected' : '' ) . ( $off ? ' disabled' : '' ) . '>' . esc_html( $words ) . '</option>';
	}
	return $html . '</select></label>';
};
$afoideli_cs_form = '<form class="cs-form" method="get" action="' . $afoideli_cs_url( $afoideli_cs['path'] . '#browse' ) . '">';
$afoideli_cs_send = '<button type="submit" class="cs-send">' . esc_html( $afoideli_cs_l['show'] ) . '</button>';
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- the closures above escape what they print; the icons are fixed markup.
?><main id="main" class="site-main td tl cc cs cs--<?php echo esc_attr( $afoideli_cs['id'] ); ?>" data-afd="EnquirySiteProvider" data-afd-i="0">
<?php if ( array() !== $afoideli_cs_deck ) : ?>
	<?php
	$afoideli_cs_first = $afoideli_cs_deck[0];
	$afoideli_cs_many  = count( $afoideli_cs_deck ) > 1;
	$afoideli_cs_words = afoideli_tiles_labels( $afoideli_cs['lang'] );
	$afoideli_cs_room  = '<a class="tl-room" data-current data-first href="' . esc_url( $afoideli_cs_first['href'] ) . '"><img src="' . esc_url( $afoideli_cs_first['src'] ) . '"' . afoideli_family_srcset_attrs( $afoideli_cs_first['src'], $afoideli_cs_first['width'], afoideli_tiles_room_sizes(), false ) . ' width="' . (int) $afoideli_cs_first['width'] . '" height="' . (int) $afoideli_cs_first['height'] . '" alt="' . esc_attr( $afoideli_cs_first['alt'] ) . '" fetchpriority="high"' . ( '' !== $afoideli_cs_first['at'] ? ' style="object-position:' . esc_attr( $afoideli_cs_first['at'] ) . '"' : '' ) . '><span class="tl-credit"><b>' . esc_html( $afoideli_cs_first['name'] ) . '</b> <i aria-hidden="true"></i><span>' . esc_html( $afoideli_cs_first['maker'] ) . '</span></span></a>';
	?>
<section class="tl-opener" aria-label="<?php echo esc_attr( $afoideli_cs_words['rooms'] ); ?>" data-sizes="<?php echo esc_attr( afoideli_tiles_room_sizes() ); ?>" data-failed="<?php echo esc_attr( $afoideli_cs_words['room_failed'] ); ?>" data-of="<?php echo esc_attr( $afoideli_cs_words['of'] ); ?>">
	<?php echo $afoideli_cs_h1( 'tl-title' ); ?>

	<?php if ( ! $afoideli_cs_many ) : ?>
	<?php echo $afoideli_cs_room; ?>

	<?php else : ?>
	<noscript><?php echo $afoideli_cs_room; ?></noscript>
	<div class="tl-steps" hidden><span class="tl-count" aria-hidden="true"><span class="tl-at">01</span><span class="tl-track"><i></i></span><span class="tl-all">01</span></span><button type="button" data-move="-1" aria-label="<?php echo esc_attr( $afoideli_cs_words['room_prev'] ); ?>"><?php echo $afoideli_cs_svg( 'm15 5-7 7 7 7' ); ?></button><button type="button" data-move="1" aria-label="<?php echo esc_attr( $afoideli_cs_words['room_next'] ); ?>"><?php echo $afoideli_cs_svg( 'm9 5 7 7-7 7' ); ?></button></div>
	<p class="ad-sr" role="status"></p>
	<script type="application/json"><?php echo wp_json_encode( array_map( static fn( $room ) => array_diff_key( $room, array( 'picture' => 1 ) ), $afoideli_cs_deck ), AFOIDELI_JSON_FLAGS ); ?></script>
	<script><?php echo afoideli_tiles_draw_script(); ?></script>
	<?php endif; ?>
</section>
<noscript><style>.ad-page .header.fh.header--over{position:absolute}</style></noscript>
<?php endif; ?>
<div class="td-in">
<?php if ( array() === $afoideli_cs_deck ) : ?>
	<div class="td-intro cs-intro"><?php echo $afoideli_cs_h1( 'type-h1' ); ?></div>
<?php endif; ?>
<section id="browse" class="cs-browse" aria-labelledby="browse-title">
	<div class="cs-bar">
		<div><h2 id="browse-title"><?php echo '' !== $afoideli_cs['heading']['path'] ? '<a href="' . $afoideli_cs_url( $afoideli_cs['heading']['path'] ) . '">' . esc_html( $afoideli_cs['heading']['text'] ) . '</a>' : esc_html( $afoideli_cs['heading']['text'] ); ?></h2>
		<?php if ( '' !== $afoideli_cs['line'] ) : ?><p class="cs-line" role="status"><?php echo esc_html( $afoideli_cs['line'] ); ?></p><?php endif; ?></div>
		<?php if ( count( $afoideli_cs['modes'] ) > 1 ) : ?>
		<nav class="cs-modes" aria-label="<?php echo esc_attr( $afoideli_cs_l['view'] ); ?>"><?php foreach ( $afoideli_cs['modes'] as list( $afoideli_cs_text, $afoideli_cs_path, $afoideli_cs_on, $afoideli_cs_n ) ) : ?><a data-in href="<?php echo $afoideli_cs_url( $afoideli_cs_path ); ?>"<?php echo $afoideli_cs_on ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $afoideli_cs_text ); ?><?php echo null !== $afoideli_cs_n ? ' <small>' . (int) $afoideli_cs_n . '</small>' : ''; ?></a><?php endforeach; ?></nav>
		<?php endif; ?>
	</div>
	<p class="td-error" role="alert" hidden><?php echo esc_html( $afoideli_cs_l['failed'] ); ?></p>
<?php if ( isset( $afoideli_cs['compare'] ) ) : ?>
	<?php $afoideli_cs_c = $afoideli_cs['compare']; ?>
	<div class="cs-compare">
		<?php echo $afoideli_cs_form; ?><input type="hidden" name="view" value="compare">
		<?php echo array() !== $afoideli_cs['of'] ? $afoideli_cs_select( 'of', $afoideli_cs_l['collection'], array_map( static fn( $one ) => array( $one['id'], $one['text'], $one['current'], false ), $afoideli_cs['of'] ) ) : ''; ?>
		<div class="cs-pair">
		<?php foreach ( $afoideli_cs_c['sides'] as $afoideli_cs_i => $afoideli_cs_side ) : ?>
			<div><?php echo $afoideli_cs_select( 0 === $afoideli_cs_i ? 'a' : 'b', $afoideli_cs_l['mix'] . ' ' . ( $afoideli_cs_i + 1 ), array_map( static fn( $one ) => array( $one[0], $one[1], $one[0] === $afoideli_cs_side['id'], $one[0] === $afoideli_cs_c['sides'][ 1 - $afoideli_cs_i ]['id'] ), $afoideli_cs_c['all'] ) ); ?>
				<a class="cs-side" href="<?php echo $afoideli_cs_url( $afoideli_cs_side['path'] ); ?>"><span class="cs-sample"><img src="<?php echo esc_url( $afoideli_cs_side['swatch'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_cs_side['swatch'], 0, '(max-width: 760px) 50vw, 45vw' ); ?> alt="" loading="lazy" decoding="async"></span><span class="cs-name"><b><?php echo esc_html( $afoideli_cs_side['name'] ); ?></b> <small><?php echo esc_html( $afoideli_cs_side['note'] ); ?></small><?php echo $afoideli_cs_go; ?></span><?php echo '' !== $afoideli_cs_side['desc'] ? '<span class="cs-desc">' . esc_html( $afoideli_cs_side['desc'] ) . '</span>' : ''; ?></a></div>
		<?php endforeach; ?>
		</div><?php echo $afoideli_cs_send; ?></form>
		<table class="cs-table"><caption class="ad-sr"><?php echo esc_html( $afoideli_cs_l['compare'] . ': ' . $afoideli_cs_c['sides'][0]['name'] . ', ' . $afoideli_cs_c['sides'][1]['name'] ); ?></caption>
			<thead><tr><th scope="col"><?php echo esc_html( $afoideli_cs_l['property'] ); ?></th><?php echo '' !== $afoideli_cs_c['need'] ? '<th scope="col" class="cs-need">' . esc_html( $afoideli_cs_c['need'] ) . '</th>' : ''; ?><?php foreach ( $afoideli_cs_c['sides'] as $afoideli_cs_side ) : ?><th scope="col"><?php echo esc_html( $afoideli_cs_side['name'] ); ?></th><?php endforeach; ?></tr></thead>
			<tbody><?php foreach ( $afoideli_cs_c['rows'] as $afoideli_cs_row ) : ?><tr><th scope="row"><?php echo esc_html( $afoideli_cs_row['label'] ); ?><?php echo '' !== $afoideli_cs_row['norm'] ? ' <small>' . esc_html( $afoideli_cs_row['norm'] ) . '</small>' : ''; ?></th><?php echo '' !== $afoideli_cs_c['need'] ? '<td class="cs-need">' . esc_html( $afoideli_cs_row['need'] ) . '</td>' : ''; ?><?php foreach ( $afoideli_cs_c['sides'] as $afoideli_cs_side ) : ?><td><?php echo esc_html( $afoideli_cs_row['values'][ $afoideli_cs_side['id'] ] ); ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table>
	</div>
<?php elseif ( isset( $afoideli_cs['formats'] ) ) : ?>
	<?php $afoideli_cs_f = $afoideli_cs['formats']; ?>
	<div class="cs-formats">
		<?php echo $afoideli_cs_form; ?><input type="hidden" name="view" value="formats">
		<?php echo array() !== $afoideli_cs['of'] ? $afoideli_cs_select( 'of', $afoideli_cs_l['collection'], array_map( static fn( $one ) => array( $one['id'], $one['text'], $one['current'], false ), $afoideli_cs['of'] ) ) : ''; ?>
		<div class="cs-pair"><?php echo $afoideli_cs_select( 'size', $afoideli_cs_l['format'], array_map( static fn( $one ) => array( $one['id'], $one['name'], $one['id'] === $afoideli_cs_f['size']['id'], false ), $afoideli_cs_f['sizes'] ) ) . $afoideli_cs_select( 'grade', $afoideli_cs_l['grade'], array_map( static fn( $one ) => array( $one['id'], $one['name'], $one['id'] === $afoideli_cs_f['grade'], $one['off'] ), $afoideli_cs_f['grades'] ) ); ?></div><?php echo $afoideli_cs_send; ?></form>
		<h3><?php echo esc_html( $afoideli_cs_f['size']['name'] ); ?></h3>
		<p><?php echo esc_html( implode( ' · ', array_filter( array( $afoideli_cs_f['size']['text'], $afoideli_cs_f['size']['thickness'] ), 'strlen' ) ) ); ?></p>
		<div class="cs-palette"><?php foreach ( $afoideli_cs_f['cards'] as $afoideli_cs_card ) : ?><?php echo $afoideli_cs_shade( $afoideli_cs_card['swatch'], $afoideli_cs_card['name'], $afoideli_cs_card['note'], $afoideli_cs_card['path'] ); ?>
		<?php endforeach; ?></div>
		<?php foreach ( $afoideli_cs_f['legend'] as $afoideli_cs_note ) : ?><p class="cs-foot"><?php echo esc_html( $afoideli_cs_note['badge'] . ' ' . $afoideli_cs_note['meaning'] ); ?></p><?php endforeach; ?>
	</div>
<?php elseif ( 'designs' === $afoideli_cs['view'] ) : ?>
	<?php $afoideli_cs_p = $afoideli_cs['products']; ?>
	<?php echo $afoideli_cs_form; ?><input type="hidden" name="view" value="designs"><div class="cs-filters">
	<?php
	foreach ( $afoideli_cs['groups'] as $afoideli_cs_g ) {
		echo $afoideli_cs_select( $afoideli_cs_g['id'], 'line' === $afoideli_cs_g['id'] ? $afoideli_cs_l['series'] : $afoideli_cs_g['label'], array_map( static fn( $one ) => array( 0 === $one[0] ? '' : $one[1]['text'], $one[1]['text'], $one[1]['current'], false ), array_map( null, array_keys( $afoideli_cs_g['choices'] ), $afoideli_cs_g['choices'] ) ) );
	}
	?>
		<label><span><?php echo esc_html( $afoideli_cs_l['find'] ); ?></span><input type="search" name="q" value="<?php echo esc_attr( $afoideli_cs['state']['q'] ); ?>" maxlength="80" autocomplete="off" enterkeyhint="search"></label>
		<a class="cs-reset" data-in href="<?php echo $afoideli_cs_url( $afoideli_cs['path'] . '?view=designs#browse' ); ?>"><?php echo esc_html( $afoideli_cs_l['reset'] ); ?></a></div><?php echo $afoideli_cs_send; ?></form>
	<p class="cs-found" role="status"><?php echo esc_html( 0 === $afoideli_cs_p['total'] ? $afoideli_cs_l['none_found'] : ( $afoideli_cs_p['offset'] + count( $afoideli_cs_p['cards'] ) ) . ' ' . $afoideli_cs_l['of'] . ' ' . afoideli_family_count( $afoideli_cs_l, 'design', $afoideli_cs_p['total'] ) ); ?></p>
	<div id="products" class="cs-designs">
	<?php foreach ( $afoideli_cs_p['cards'] as $afoideli_cs_card ) : ?>
		<a class="cs-design" data-id="<?php echo esc_attr( $afoideli_cs_card['id'] ); ?>" href="<?php echo $afoideli_cs_url( $afoideli_cs_card['path'] ); ?>"><span class="cs-sheet<?php echo $afoideli_cs_card['contain'] ? ' cs-sheet--whole' : ''; ?>"><?php echo '' !== $afoideli_cs_card['picture']['url'] ? $afoideli_cs_img( $afoideli_cs_card['picture'], '(max-width: 760px) 50vw, 24vw' ) : '<span class="ad-media__msg">' . esc_html( $afoideli_cs_l['pending'] ) . '</span>'; ?></span><h3><span><?php echo esc_html( $afoideli_cs_card['name'] ); ?></span><?php echo $afoideli_cs_go; ?></h3><small><?php echo esc_html( $afoideli_cs_card['line'] ); ?></small></a>
	<?php endforeach; ?>
	</div>
	<div class="td-page"><?php if ( '' !== $afoideli_cs_p['next'] ) : ?><a href="<?php echo $afoideli_cs_url( $afoideli_cs_p['next'] ); ?>"><?php echo esc_html( $afoideli_cs_l['more_designs'] ); ?> <?php echo $afoideli_cs_svg( 'M12 3v18m-7-7 7 7 7-7' ); ?></a><?php endif; ?></div>
<?php elseif ( 'wall-panels' === $afoideli_cs['id'] ) : ?>
	<div class="cs-looks"><span><?php echo esc_html( $afoideli_cs_l['view'] ); ?></span><nav class="cs-modes" aria-label="<?php echo esc_attr( $afoideli_cs_l['view'] ); ?>"><?php foreach ( $afoideli_cs['looks'] as list( $afoideli_cs_text, $afoideli_cs_path, $afoideli_cs_on ) ) : ?><a data-in href="<?php echo $afoideli_cs_url( $afoideli_cs_path ); ?>"<?php echo $afoideli_cs_on ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $afoideli_cs_text ); ?></a><?php endforeach; ?></nav></div>
	<div id="collections" class="cs-reliefs">
	<?php foreach ( $afoideli_cs['reliefs'] as $afoideli_cs_card ) : ?>
		<a class="cs-relief" data-id="<?php echo esc_attr( $afoideli_cs_card['id'] ); ?>" href="<?php echo $afoideli_cs_url( $afoideli_cs_card['path'] ); ?>"><span class="cs-sheet"><?php echo '' !== $afoideli_cs_card['picture']['url'] ? $afoideli_cs_img( $afoideli_cs_card['picture'], '(max-width: 760px) 100vw, 46vw' ) : '<span class="ad-media__msg">' . esc_html( $afoideli_cs_l['pending'] ) . '</span>'; ?></span><h3><span><?php echo esc_html( $afoideli_cs_card['name'] ); ?></span><?php echo $afoideli_cs_go; ?></h3><small><?php echo esc_html( $afoideli_cs_card['line'] ); ?></small></a>
	<?php endforeach; ?>
	</div>
<?php else : ?>
	<section id="colours" aria-label="<?php echo esc_attr( $afoideli_cs_l['colours'] ); ?>">
	<?php foreach ( $afoideli_cs['colours'] as $afoideli_cs_t ) : ?>
		<?php if ( count( $afoideli_cs['colours'] ) > 1 ) : ?>
		<div class="cc-tone"><div class="td-owner type-brand-label"><a href="<?php echo $afoideli_cs_url( $afoideli_cs_t['brand']['path'] ); ?>"><?php echo esc_html( $afoideli_cs_t['brand']['name'] ); ?></a></div><h3 class="type-h3"><a href="<?php echo $afoideli_cs_url( $afoideli_cs_t['path'] ); ?>"><?php echo esc_html( $afoideli_cs_t['name'] ); ?></a></h3>
			<?php if ( $afoideli_cs_t['total'] > count( $afoideli_cs_t['cards'] ) ) : ?><a class="cc-every" href="<?php echo $afoideli_cs_url( $afoideli_cs_t['path'] . '#range' ); ?>"><?php echo esc_html( $afoideli_cs_l['every'] . ' (' . $afoideli_cs_t['total'] . ')' ); ?></a><?php endif; ?></div>
		<?php endif; ?>
		<div class="cs-palette"><?php foreach ( $afoideli_cs_t['cards'] as $afoideli_cs_card ) : ?><?php echo $afoideli_cs_shade( $afoideli_cs_card['picture']['url'], $afoideli_cs_card['name'], $afoideli_cs_card['line'], $afoideli_cs_card['path'] ); ?>
		<?php endforeach; ?></div>
	<?php endforeach; ?>
	</section>
<?php endif; ?>
</section>
<?php if ( 1 === count( $afoideli_cs['collections'] ) ) : ?>
	<?php $afoideli_cs_only = $afoideli_cs['collections'][0]; ?>
	<p class="cs-whole"><a href="<?php echo $afoideli_cs_url( $afoideli_cs_only['brand']['path'] ); ?>"><?php echo esc_html( $afoideli_cs_only['brand']['name'] ); ?></a><i aria-hidden="true"></i><a data-id="<?php echo esc_attr( $afoideli_cs_only['id'] ); ?>" href="<?php echo $afoideli_cs_url( $afoideli_cs_only['path'] ); ?>"><?php echo esc_html( sprintf( $afoideli_cs_l['whole'], $afoideli_cs_only['name'] ) ) . $afoideli_cs_go; ?></a></p>
<?php elseif ( count( $afoideli_cs['makers'] ) > 1 ) : ?>
	<section class="td-makers" id="makers"><h2 class="type-h3"><?php echo esc_html( $afoideli_cs_l['brands'] ); ?></h2><div><?php foreach ( $afoideli_cs['makers'] as $afoideli_cs_maker ) : ?><a href="<?php echo $afoideli_cs_url( $afoideli_cs_maker['path'] ); ?>"><?php echo esc_html( $afoideli_cs_maker['name'] ); ?></a> <?php endforeach; ?></div></section>
<?php endif; ?>
<?php if ( array() !== ( $afoideli_cs['bare'] ?? array() ) && count( $afoideli_cs['collections'] ) > 1 ) : ?>
	<section id="collections" class="td-set"><h2 class="cc-title type-h2"><?php echo esc_html( $afoideli_cs_l['collections'] ); ?></h2><div class="td-grid"><?php afoideli_catpage_print( $afoideli_cs['bare'], $afoideli_cs_l, afoideli_tiles_sizes() ); ?></div></section>
<?php endif; ?>
<?php if ( 'wall-panels' !== $afoideli_cs['id'] && $afoideli_cs['products']['scope'] > 0 ) : ?>
	<section id="products" class="td-set cc-products"><h2 class="cc-title type-h2"><?php echo esc_html( $afoideli_cs_l['products'] ); ?></h2><div class="td-grid"><?php afoideli_catpage_print( $afoideli_cs['products']['cards'], $afoideli_cs_l, afoideli_tiles_sizes() ); ?></div>
		<div class="td-page"><?php if ( '' !== $afoideli_cs['products']['next'] ) : ?><a href="<?php echo $afoideli_cs_url( $afoideli_cs['products']['next'] ); ?>"><?php echo esc_html( $afoideli_cs_l['more'] ); ?></a><?php endif; ?></div></section>
<?php endif; ?>
	<nav class="td-trail type-body-sm" aria-label="<?php echo esc_attr( $afoideli_cs['trail'] ); ?>"><a href="<?php echo $afoideli_cs_url( $afoideli_cs['home']['path'] ); ?>"><?php echo esc_html( $afoideli_cs['home']['label'] ); ?></a> <span aria-hidden="true">/</span> <?php if ( null !== $afoideli_cs['sub'] ) : ?><a href="<?php echo $afoideli_cs_url( $afoideli_cs['base'] ); ?>"><?php echo esc_html( $afoideli_cs['name'] ); ?></a> <span aria-hidden="true">/</span> <?php endif; ?><span aria-current="page"><?php echo esc_html( null === $afoideli_cs['sub'] ? $afoideli_cs['name'] : $afoideli_cs['sub']['name'] ); ?></span></nav>
<?php if ( array() !== $afoideli_cs['also'] ) : ?>
	<section class="cs-also" aria-labelledby="also-title"><h2 id="also-title"><?php echo esc_html( $afoideli_cs_l['also'] ); ?></h2><div class="cs-families">
	<?php foreach ( $afoideli_cs['also'] as $afoideli_cs_other ) : ?>
		<a class="cs-relief" href="<?php echo $afoideli_cs_url( $afoideli_cs_other['href'] ); ?>"><span class="cs-sheet"><?php echo null !== $afoideli_cs_other['picture'] ? $afoideli_cs_img( $afoideli_cs_other['picture'], '(max-width: 760px) 50vw, 30vw', false ) : ''; ?></span><h3><span><?php echo esc_html( $afoideli_cs_other['label'] ); ?></span><?php echo $afoideli_cs_go; ?></h3></a>
	<?php endforeach; ?>
	</div></section>
<?php endif; ?>
</div>
<div class="ad-wrap"><?php echo afoideli_family_assist_html( $afoideli_cs['assist'] ); ?></div>
</main>
