<?php
/**
 * The main element of a parquet collection's page (docs/design/pages/PARQUET_COLLECTION.md), printed from its model
 * (afoideli_pc_model() in inc/parquet-collection.php). The structure and class names are those of the approved
 * proposal (docs/design/proposals/parquet-collection/, pull request #105); every text and number comes from the record,
 * every interface word from afoideli_pc_labels() or the site's messages. Without script the page is complete: every
 * shade with its strip and room photograph, every format and grade, every code in its table, the facts and the files
 * are in this HTML; the radios, the sample request and the article's actions are shown when the script is ready.
 *
 * Expects $afoideli_pc, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_pc_m      = $afoideli_pc;
$afoideli_pc_l      = $afoideli_pc_m['labels'];
$afoideli_pc_lang   = $afoideli_pc_m['lang'];
$afoideli_pc_en     = 'en' === $afoideli_pc_lang;
$afoideli_pc_sizes  = afoideli_pc_sizes();
$afoideli_pc_r      = $afoideli_pc_m['range'];
$afoideli_pc_pick   = $afoideli_pc_m['pick'];
$afoideli_pc_chosen = $afoideli_pc_pick['article'];
$afoideli_pc_tone   = $afoideli_pc_pick['colour'];
$afoideli_pc_page   = $afoideli_pc_m['path'];

$afoideli_pc_icons = array(
	'prev'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M3 12H21M11 4L3 12L11 20"></path></svg>',
	'next'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M3 12H21M13 4L21 12L13 20"></path></svg>',
	'close'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M6 6l12 12M18 6 6 18"></path></svg>',
	'expand' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M4 10V4H10 M14 4H20V10 M20 14V20H14 M10 20H4V14"></path></svg>',
	'out'    => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M4 20L20 4M5 4H20V19"></path></svg>',
	'down'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M12 2V22M4 14L12 22L20 14"></path></svg>',
);

/**
 * An <img> of a picture of the store, with its widths, sizes, dimensions and alternative text.
 *
 * @param array       $picture url, width, height, alt.
 * @param string      $sizes   The slot's sizes.
 * @param bool        $lazy    Lazy, or the page's first picture.
 * @param string|null $alt     Overrides the picture's alternative text when given.
 * @param string      $style   An object-position, or "".
 * @return string HTML.
 */
$afoideli_pc_img = static function ( $picture, $sizes, $lazy = true, $alt = null, $style = '' ) {
	$width = (int) ( $picture['width'] ?? 0 );
	return '<img src="' . esc_url( $picture['url'] ) . '"' . afoideli_family_srcset_attrs( $picture['url'], $width, $sizes, $lazy )
		. ( $width > 0 ? ' width="' . esc_attr( (string) $width ) . '" height="' . esc_attr( (string) (int) ( $picture['height'] ?? 0 ) ) . '"' : '' )
		. ' alt="' . esc_attr( null !== $alt ? $alt : (string) ( $picture['alt'] ?? '' ) ) . '" decoding="async"' . ( $lazy ? ' loading="lazy"' : ' fetchpriority="high"' )
		. ( '' !== $style ? ' style="object-position:' . esc_attr( $style ) . '"' : '' ) . '>';
};

/** A strip of the store, whole, at the maker's own ratio. */
$afoideli_pc_strip = static function ( $url, $alt, $sizes ) {
	return '<img src="' . esc_url( $url ) . '"' . afoideli_family_srcset_attrs( $url, 0, $sizes, true ) . ' width="1000" height="227" alt="' . esc_attr( $alt ) . '" decoding="async" loading="lazy">';
};

/** The address of a choice of this page, with the request band as its target. */
$afoideli_pc_ask = static function ( $pairs ) use ( $afoideli_pc_page ) {
	return afoideli_url( $afoideli_pc_page . '?' . http_build_query( $pairs, '', '&', PHP_QUERY_RFC3986 ) . '#enquiry' );
};

$afoideli_pc_gallery = $afoideli_pc_m['gallery'];
$afoideli_pc_many    = count( $afoideli_pc_gallery ) > 1;
$afoideli_pc_trail   = afoideli_word( $afoideli_pc_lang, 'site.shell.breadcrumb', $afoideli_pc_en ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' );
$afoideli_pc_counter = static function ( $index, $total ) use ( $afoideli_pc_l, $afoideli_pc_icons ) {
	return '<span class="s-counter"><button type="button" data-step="-1" aria-label="' . esc_attr( $afoideli_pc_l['prev'] ) . '">' . $afoideli_pc_icons['prev'] . '</button>'
		. '<span><span class="s-index">' . esc_html( (string) ( $index + 1 ) ) . '</span> / ' . esc_html( (string) $total ) . '</span>'
		. '<button type="button" data-step="1" aria-label="' . esc_attr( $afoideli_pc_l['next'] ) . '">' . $afoideli_pc_icons['next'] . '</button></span>';
};
$afoideli_pc_has_grades = array() !== $afoideli_pc_r['grades'];
$afoideli_pc_has_codes  = array() !== $afoideli_pc_r['articles'];
$afoideli_pc_details    = $afoideli_pc_has_codes || array() !== $afoideli_pc_r['gaps'] || array() !== $afoideli_pc_m['facts'] || array() !== $afoideli_pc_m['lines'] || array() !== $afoideli_pc_m['downloads'];
$afoideli_pc_maker      = $afoideli_pc_m['brand']['name'];
?><main id="main" class="site-main pc-page" data-afd="EnquirySiteProvider" data-afd-i="0" data-brand="<?php echo esc_attr( $afoideli_pc_maker ); ?>" data-id="<?php echo esc_attr( $afoideli_pc_m['id'] ); ?>">
<div class="study pc" data-name="<?php echo esc_attr( $afoideli_pc_m['name'] ); ?>" data-path="<?php echo esc_attr( $afoideli_pc_page ); ?>">
	<div class="s-opening">
		<nav class="s-crumb" aria-label="<?php echo esc_attr( $afoideli_pc_trail ); ?>">
<?php foreach ( $afoideli_pc_m['crumbs'] as $afoideli_pc_crumb ) : ?>
	<?php if ( null === $afoideli_pc_crumb['path'] ) : ?>
			<span aria-current="page"><?php echo esc_html( $afoideli_pc_crumb['label'] ); ?></span>
	<?php else : ?>
			<a href="<?php echo esc_url( afoideli_url( $afoideli_pc_crumb['path'] ) ); ?>"><?php echo esc_html( $afoideli_pc_crumb['label'] ); ?></a><span aria-hidden="true">/</span>
	<?php endif; ?>
<?php endforeach; ?>
		</nav>
		<div class="s-hero">
			<div class="s-name">
				<a class="s-maker s-label" href="<?php echo esc_url( afoideli_url( $afoideli_pc_m['brand']['path'] ) ); ?>"><?php echo esc_html( $afoideli_pc_maker ); ?> <?php echo $afoideli_pc_icons['out']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></a>
				<h1 id="collection-title"><?php echo esc_html( $afoideli_pc_m['name'] ); ?></h1>
			</div>
			<div class="s-gallery" role="group" aria-label="<?php echo esc_attr( $afoideli_pc_l['gallery'] . ' · ' . $afoideli_pc_m['name'] ); ?>">
<?php if ( array() === $afoideli_pc_gallery ) : ?>
				<figure><span class="s-view ad-media--empty"><span class="ad-media__msg"><?php echo esc_html( $afoideli_pc_l['pending'] ); ?></span></span></figure>
<?php endif; ?>
<?php foreach ( $afoideli_pc_gallery as $afoideli_pc_i => $afoideli_pc_photo ) : ?>
				<figure>
					<a class="s-view" href="<?php echo esc_url( $afoideli_pc_photo['url'] ); ?>" aria-haspopup="dialog" aria-label="<?php echo esc_attr( $afoideli_pc_l['enlarge'] . ( '' !== $afoideli_pc_photo['alt'] ? ' · ' . $afoideli_pc_photo['alt'] : '' ) ); ?>"><?php echo $afoideli_pc_img( $afoideli_pc_photo, $afoideli_pc_sizes['gallery'], 0 !== $afoideli_pc_i, null, $afoideli_pc_photo['position'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?><span class="s-expand"><?php echo $afoideli_pc_icons['expand']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></a>
	<?php if ( $afoideli_pc_many || '' !== $afoideli_pc_photo['caption'] ) : ?>
					<figcaption class="s-caption"><span class="s-line"><?php echo esc_html( '' !== $afoideli_pc_photo['caption'] ? $afoideli_pc_photo['caption'] : $afoideli_pc_photo['alt'] ); ?></span><?php echo $afoideli_pc_many ? $afoideli_pc_counter( $afoideli_pc_i, count( $afoideli_pc_gallery ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts. ?></figcaption>
	<?php endif; ?>
				</figure>
<?php endforeach; ?>
				<span class="s-live ad-sr" aria-live="polite"></span>
			</div>
			<div class="s-copy">
<?php if ( '' !== $afoideli_pc_m['summary'] ) : ?>
				<p class="s-description"><?php echo esc_html( afoideli_family_nbsp( $afoideli_pc_m['summary'] ) ); ?></p>
<?php endif; ?>
<?php if ( array() !== $afoideli_pc_m['lead'] ) : ?>
				<div class="s-facts"><?php foreach ( $afoideli_pc_m['lead'] as $afoideli_pc_line ) : ?><span><?php echo esc_html( $afoideli_pc_line ); ?></span><?php endforeach; ?></div>
<?php endif; ?>
<?php if ( array() !== $afoideli_pc_r['colours'] ) : ?>
				<a class="s-jump" href="#range"><?php echo esc_html( $afoideli_pc_l['explore'] ); ?> <?php echo $afoideli_pc_icons['down']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
<?php endif; ?>
			</div>
		</div>
	</div>
<?php if ( array() !== $afoideli_pc_gallery ) : ?>
	<dialog class="s-dialog s-full" id="s-full" aria-label="<?php echo esc_attr( $afoideli_pc_l['gallery'] . ' · ' . $afoideli_pc_m['name'] ); ?>">
		<button type="button" class="s-close" aria-label="<?php echo esc_attr( $afoideli_pc_l['close'] ); ?>" data-close autofocus><?php echo $afoideli_pc_icons['close']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button><img alt=""><div class="s-caption"><span class="s-line" aria-live="polite"></span><?php echo $afoideli_pc_many ? $afoideli_pc_counter( 0, count( $afoideli_pc_gallery ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts. ?></div>
	</dialog>
<?php endif; ?>
<?php
if ( array() !== $afoideli_pc_r['colours'] ) :
	$afoideli_pc_first = $afoideli_pc_r['colours'][ $afoideli_pc_tone ] ?? reset( $afoideli_pc_r['colours'] );
	?>
	<section class="s-section wood-shades" id="range" aria-labelledby="range-title">
		<h2 id="range-title"><?php echo esc_html( $afoideli_pc_l['range'] ); ?></h2>
		<div class="wood-library">
			<div class="wood-scenes">
	<?php foreach ( $afoideli_pc_r['colours'] as $afoideli_pc_c ) : ?>
				<figure data-tone="<?php echo esc_attr( $afoideli_pc_c['id'] ); ?>"><?php
		if ( null !== $afoideli_pc_c['setting'] ) :
			?><div class="wood-setting"><?php echo $afoideli_pc_img( $afoideli_pc_c['setting'], $afoideli_pc_sizes['setting'], true, null, $afoideli_pc_c['position'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div><?php
		else :
			?><div class="wood-setting ad-media--empty"><span class="ad-media__msg"><?php echo esc_html( $afoideli_pc_l['pending'] ); ?></span></div><?php
		endif;
		?><figcaption><?php echo esc_html( $afoideli_pc_c['name'] ); ?></figcaption><?php
		if ( '' !== $afoideli_pc_c['swatch'] ) :
			?><div class="wood-board"><?php echo $afoideli_pc_strip( $afoideli_pc_c['swatch'], sprintf( $afoideli_pc_l['grain_alt'], $afoideli_pc_c['name'] ), $afoideli_pc_sizes['copy'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div><?php
		endif;
		?></figure>
	<?php endforeach; ?>
			</div>
			<div class="wood-picker">
				<fieldset class="wood-palette">
					<legend class="wood-sr"><?php echo esc_html( $afoideli_pc_l['shade'] ); ?></legend>
					<div class="wood-swatches">
	<?php foreach ( $afoideli_pc_r['colours'] as $afoideli_pc_c ) : ?>
						<label><input type="radio" name="col" value="<?php echo esc_attr( $afoideli_pc_c['id'] ); ?>"<?php echo $afoideli_pc_c['id'] === $afoideli_pc_first['id'] ? ' checked' : ''; ?>><span><?php echo '' !== $afoideli_pc_c['swatch'] ? $afoideli_pc_strip( $afoideli_pc_c['swatch'], '', $afoideli_pc_sizes['strip'] ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?><span><?php echo esc_html( $afoideli_pc_c['name'] ); ?></span></span></label>
	<?php endforeach; ?>
					</div>
				</fieldset>
				<div class="wood-caption">
					<span class="s-label"><?php echo esc_html( $afoideli_pc_l['grain'] ); ?></span>
					<p aria-live="polite" class="wood-name"><?php echo esc_html( $afoideli_pc_first['name'] ); ?></p>
					<div class="wood-copy"><?php echo '' !== $afoideli_pc_first['swatch'] ? $afoideli_pc_strip( $afoideli_pc_first['swatch'], sprintf( $afoideli_pc_l['grain_alt'], $afoideli_pc_first['name'] ), $afoideli_pc_sizes['copy'] ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div>
					<a class="s-link" href="<?php echo esc_url( $afoideli_pc_ask( array( 'col' => $afoideli_pc_first['id'] ) ) ); ?>" data-request="sample" data-type="samples"><?php echo esc_html( $afoideli_pc_l['sample'] ); ?></a>
				</div>
			</div>
		</div>
		<p class="wood-note"><?php echo esc_html( $afoideli_pc_l['range_note'] ); ?></p>
	</section>
<?php endif; ?>
<?php if ( array() !== $afoideli_pc_r['formats'] ) : ?>
	<section class="s-section wood-options" id="formats" aria-labelledby="formats-title">
		<h2 id="formats-title"><?php echo esc_html( $afoideli_pc_l['formats'] ); ?></h2>
		<div class="wood-split">
			<div>
				<h3 id="pattern-title"><?php echo esc_html( $afoideli_pc_l['pattern'] ); ?></h3>
				<fieldset class="wood-formats" aria-labelledby="pattern-title">
	<?php
	$afoideli_pc_fmt = null !== $afoideli_pc_chosen ? $afoideli_pc_chosen['format'] : (string) array_key_first( $afoideli_pc_r['formats'] );
	foreach ( $afoideli_pc_r['formats'] as $afoideli_pc_f ) :
		?>
					<label data-format="<?php echo esc_attr( $afoideli_pc_f['key'] ); ?>" class="wood-format"><input type="radio" name="fmt" value="<?php echo esc_attr( $afoideli_pc_f['key'] ); ?>"<?php echo $afoideli_pc_f['key'] === $afoideli_pc_fmt ? ' checked' : ''; ?>><span><span><?php echo esc_html( $afoideli_pc_f['name'] ); ?></span><span><?php echo esc_html( $afoideli_pc_f['size'] ); ?></span></span></label>
	<?php endforeach; ?>
				</fieldset>
	<?php foreach ( $afoideli_pc_m['legend'] as $afoideli_pc_entry ) : ?>
				<p class="wood-note wood-plank"><?php echo esc_html( $afoideli_pc_entry[0] . ' ' . $afoideli_pc_entry[1] ); ?></p>
	<?php endforeach; ?>
			</div>
	<?php
	if ( $afoideli_pc_has_grades ) :
		$afoideli_pc_grd     = null !== $afoideli_pc_chosen ? $afoideli_pc_chosen['grade'] : (string) array_key_first( $afoideli_pc_r['grades'] );
		$afoideli_pc_pictured = array() !== array_filter( array_column( $afoideli_pc_r['grades'], 'image' ) );
		?>
			<div>
				<h3 id="grade-title"><?php echo esc_html( $afoideli_pc_l['grade'] ); ?></h3>
		<?php if ( $afoideli_pc_pictured ) : ?>
				<p class="wood-note"><?php echo esc_html( $afoideli_pc_l['grade_note'] ); ?></p>
		<?php endif; ?>
				<fieldset class="wood-grades" aria-labelledby="grade-title">
		<?php foreach ( $afoideli_pc_r['grades'] as $afoideli_pc_g ) : ?>
					<label data-grade="<?php echo esc_attr( $afoideli_pc_g['id'] ); ?>"><input type="radio" name="grd" value="<?php echo esc_attr( $afoideli_pc_g['id'] ); ?>"<?php echo $afoideli_pc_g['id'] === $afoideli_pc_grd ? ' checked' : ''; ?>><span><?php echo null !== $afoideli_pc_g['image'] ? '<span class="wood-panel">' . $afoideli_pc_img( $afoideli_pc_g['image'], $afoideli_pc_sizes['grade'] ) . '</span>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?><span class="wood-grade"><?php echo esc_html( $afoideli_pc_g['name'] ); ?><?php echo '' !== $afoideli_pc_g['symbol'] ? ' <span class="wood-mark" aria-hidden="true">' . esc_html( $afoideli_pc_g['symbol'] ) . '</span>' : ''; ?></span></span></label>
		<?php endforeach; ?>
				</fieldset>
			</div>
	<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
<?php if ( $afoideli_pc_details ) : ?>
	<section class="s-section wood-tech" id="details" aria-labelledby="details-title">
		<h2 id="details-title"><?php echo esc_html( $afoideli_pc_l['details'] ); ?></h2>
		<div class="wood-tech-body">
	<?php if ( $afoideli_pc_has_codes || array() !== $afoideli_pc_r['gaps'] ) : ?>
			<div class="wood-codes">
		<?php if ( $afoideli_pc_has_codes ) : ?>
				<div class="wood-table" role="region" aria-label="<?php echo esc_attr( $afoideli_pc_l['codes'] ); ?>" tabindex="0">
					<table><thead><tr><th scope="col"><?php echo esc_html( $afoideli_pc_l['code'] ); ?></th><th scope="col"><?php echo esc_html( $afoideli_pc_l['shade'] ); ?></th><th scope="col"><?php echo esc_html( $afoideli_pc_l['format'] ); ?></th><?php echo $afoideli_pc_has_grades ? '<th scope="col">' . esc_html( $afoideli_pc_l['grade'] ) . '</th>' : ''; ?></tr></thead><tbody>
			<?php
			foreach ( $afoideli_pc_r['articles'] as $afoideli_pc_a ) :
				$afoideli_pc_current = null !== $afoideli_pc_chosen && $afoideli_pc_a === $afoideli_pc_chosen;
				?>
					<tr data-tone="<?php echo esc_attr( $afoideli_pc_a['colour'] ); ?>" data-format="<?php echo esc_attr( $afoideli_pc_a['format'] ); ?>" data-grade="<?php echo esc_attr( $afoideli_pc_a['grade'] ); ?>"<?php echo $afoideli_pc_current ? ' aria-current="true"' : ''; ?>><th scope="row"><?php echo esc_html( $afoideli_pc_a['code'] ); ?></th><td><?php echo esc_html( $afoideli_pc_r['colours'][ $afoideli_pc_a['colour'] ]['name'] ); ?></td><td><?php echo esc_html( $afoideli_pc_r['formats'][ $afoideli_pc_a['format'] ]['name'] ); ?></td><?php echo $afoideli_pc_has_grades ? '<td>' . esc_html( $afoideli_pc_r['grades'][ $afoideli_pc_a['grade'] ]['name'] ?? '' ) . '</td>' : ''; ?></tr>
			<?php endforeach; ?>
					</tbody></table>
				</div>
				<p class="wood-sr" role="status" aria-atomic="true"><?php echo null !== $afoideli_pc_chosen ? esc_html( $afoideli_pc_m['name'] . ' · ' . afoideli_pc_line( $afoideli_pc_r, $afoideli_pc_chosen['colour'], $afoideli_pc_chosen['format'], $afoideli_pc_chosen['grade'], $afoideli_pc_chosen['code'] ) ) : ''; ?></p>
				<div class="wood-actions">
					<button type="button" class="s-link" data-action="save" aria-pressed="false"><span><?php echo esc_html( '+ ' . $afoideli_pc_l['save'] ); ?></span></button>
					<a class="s-link" href="<?php echo esc_url( null !== $afoideli_pc_chosen ? $afoideli_pc_ask( array( 'col' => $afoideli_pc_chosen['colour'], 'fmt' => $afoideli_pc_chosen['format'], 'grd' => $afoideli_pc_chosen['grade'] ) ) : afoideli_url( $afoideli_pc_page . '#enquiry' ) ); ?>" data-request="article" data-type="info"><?php echo esc_html( $afoideli_pc_l['ask_article'] ); ?></a>
				</div>
		<?php endif; ?>
		<?php if ( array() !== $afoideli_pc_r['gaps'] ) : ?>
				<div class="wood-help">
					<p class="wood-note"><?php echo esc_html( $afoideli_pc_l['no_code'] ); ?></p>
					<ul class="wood-gaps">
			<?php foreach ( $afoideli_pc_r['gaps'] as $afoideli_pc_gap ) : ?>
						<li data-limited="<?php echo esc_attr( $afoideli_pc_gap['colour'] ); ?>" data-format="<?php echo esc_attr( $afoideli_pc_gap['format'] ); ?>" data-grade="<?php echo esc_attr( $afoideli_pc_gap['grade'] ); ?>"><span><?php echo esc_html( afoideli_pc_line( $afoideli_pc_r, $afoideli_pc_gap['colour'], $afoideli_pc_gap['format'], $afoideli_pc_gap['grade'], null ) ); ?></span> <a class="s-link" href="<?php echo esc_url( $afoideli_pc_ask( array( 'col' => $afoideli_pc_gap['colour'], 'fmt' => $afoideli_pc_gap['format'], 'grd' => $afoideli_pc_gap['grade'] ) ) ); ?>" data-request="pair" data-type="info"><?php echo esc_html( $afoideli_pc_l['ask_pair'] ); ?></a></li>
			<?php endforeach; ?>
					</ul>
				</div>
		<?php endif; ?>
			</div>
	<?php endif; ?>
	<?php if ( array() !== $afoideli_pc_m['facts'] || array() !== $afoideli_pc_m['lines'] ) : ?>
			<div class="wood-about">
		<?php if ( array() !== $afoideli_pc_m['facts'] ) : ?>
				<dl class="wood-details">
			<?php foreach ( $afoideli_pc_m['facts'] as $afoideli_pc_fact ) : ?>
					<div><dt><?php echo esc_html( $afoideli_pc_fact[0] ); ?></dt><dd><?php echo esc_html( afoideli_family_nbsp( $afoideli_pc_fact[1] ) ); ?></dd></div>
			<?php endforeach; ?>
				</dl>
		<?php endif; ?>
		<?php if ( array() !== $afoideli_pc_m['lines'] ) : ?>
				<ul class="wood-facts">
			<?php foreach ( $afoideli_pc_m['lines'] as $afoideli_pc_line ) : ?>
					<li><?php echo esc_html( afoideli_family_nbsp( $afoideli_pc_line ) ); ?></li>
			<?php endforeach; ?>
				</ul>
		<?php endif; ?>
			</div>
	<?php endif; ?>
	<?php if ( array() !== $afoideli_pc_m['downloads'] ) : ?>
			<div class="wood-documents">
				<h3 id="files-title"><?php echo esc_html( sprintf( $afoideli_pc_l['files'], $afoideli_pc_maker ) ); ?></h3>
		<?php
		foreach ( $afoideli_pc_m['downloads'] as $afoideli_pc_i => $afoideli_pc_file ) :
			$afoideli_pc_label = afoideli_family_text( $afoideli_pc_file['label'] ?? '', $afoideli_pc_lang );
			$afoideli_pc_type  = is_string( $afoideli_pc_file['type'] ?? null ) ? $afoideli_pc_file['type'] : '';
			$afoideli_pc_key   = afoideli_family_file_key( $afoideli_pc_file );
			$afoideli_pc_url   = is_string( $afoideli_pc_file['file'] ?? null ) && '' !== $afoideli_pc_file['file'] && 'request' !== ( $afoideli_pc_file['status'] ?? '' ) ? afoideli_family_media( $afoideli_pc_file['file'] ) : '';
			?>
				<div class="wood-doc"><p id="pc-doc-<?php echo esc_attr( (string) $afoideli_pc_i ); ?>"><?php echo esc_html( $afoideli_pc_label ); ?><?php echo '' !== $afoideli_pc_type ? ' <span>' . esc_html( $afoideli_pc_type ) . '</span>' : ''; ?></p>
			<?php if ( '' !== $afoideli_pc_url ) : ?>
					<a class="s-link" href="<?php echo esc_url( $afoideli_pc_url ); ?>" aria-describedby="pc-doc-<?php echo esc_attr( (string) $afoideli_pc_i ); ?>"><?php echo esc_html( afoideli_word( $afoideli_pc_lang, 'ds.download', $afoideli_pc_en ? 'Download' : 'Λήψη' ) ); ?></a>
			<?php else : ?>
					<a class="s-link" href="<?php echo esc_url( $afoideli_pc_ask( array( 'doc' => $afoideli_pc_key ) ) ); ?>" data-request="file" data-type="info" data-label="<?php echo esc_attr( $afoideli_pc_label . ( '' !== $afoideli_pc_type ? ' (' . $afoideli_pc_type . ')' : '' ) ); ?>" aria-describedby="pc-doc-<?php echo esc_attr( (string) $afoideli_pc_i ); ?>"><?php echo esc_html( $afoideli_pc_l['request_file'] ); ?></a>
			<?php endif; ?>
				</div>
		<?php endforeach; ?>
			</div>
	<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
</div>
<?php
$afoideli_band = $afoideli_pc_m['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
