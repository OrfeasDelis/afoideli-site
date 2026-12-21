<?php
/**
 * The main element of a natural material collection's page (docs/design/pages/NATURAL_MATERIAL_COLLECTION.md), printed
 * from its model (afoideli_nm_model() in inc/natural-material-collection.php). The structure and class names are those
 * of the approved v2 proposal (docs/design/proposals/natural-material-collection/, pull request #106); every text and
 * number comes from the record, every interface word from afoideli_nm_labels() or the site's messages. Without script
 * the page is complete: every colour's view, description and actions, every slab, the whole table and the files are in
 * this HTML, one after another; the script shows the chosen one or two.
 *
 * Expects $afoideli_nm, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_nm_m     = $afoideli_nm;
$afoideli_nm_l     = $afoideli_nm_m['labels'];
$afoideli_nm_lang  = $afoideli_nm_m['lang'];
$afoideli_nm_en    = 'en' === $afoideli_nm_lang;
$afoideli_nm_sizes = afoideli_nm_sizes();
$afoideli_nm_maker = $afoideli_nm_m['brand']['name'];

$afoideli_nm_icons = array(
	'prev'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M3 12H21M11 4L3 12L11 20"/></svg>',
	'next'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M3 12H21M13 4L21 12L13 20"/></svg>',
	'close'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M4 4L20 20M4 20L20 4"/></svg>',
	'expand' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M4 10V4H10 M14 4H20V10 M20 14V20H14 M10 20H4V14"/></svg>',
	'out'    => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M4 20L20 4M5 4H20V19"/></svg>',
	'down'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M12 2V22M4 14L12 22L20 14"/></svg>',
);

/**
 * An <img> of a picture of the store, with its widths, sizes, dimensions and alternative text.
 *
 * @param array  $picture url, width, height, alt, position.
 * @param string $sizes   The slot's sizes.
 * @param bool   $lazy    Lazy, or the page's first picture.
 * @param string $alt     Overrides the picture's alternative text when given.
 * @return string HTML.
 */
$afoideli_nm_img = static function ( $picture, $sizes, $lazy = true, $alt = null ) {
	$width    = (int) ( $picture['width'] ?? 0 );
	$position = (string) ( $picture['position'] ?? '' );
	return '<img src="' . esc_url( $picture['url'] ) . '"' . afoideli_family_srcset_attrs( $picture['url'], $width, $sizes, $lazy )
		. ( $width > 0 ? ' width="' . esc_attr( (string) $width ) . '" height="' . esc_attr( (string) (int) ( $picture['height'] ?? 0 ) ) . '"' : '' )
		. ' alt="' . esc_attr( null !== $alt ? $alt : (string) ( $picture['alt'] ?? '' ) ) . '" decoding="async"' . ( $lazy ? ' loading="lazy"' : ' fetchpriority="high"' )
		. ( '' !== $position ? ' style="object-position:' . esc_attr( $position ) . '"' : '' ) . '>';
};

/** The theme's frame for a picture the record lacks. */
$afoideli_nm_empty = '<span class="ad-media--empty"><span class="ad-media__msg">' . esc_html( $afoideli_nm_l['pending'] ) . '</span></span>';

/**
 * A request link: to the band with its item in the address (a plain link without script), its words for the script.
 *
 * @param string $query The item's query («col=koren»).
 * @param string $type  The band's type.
 * @param string $label The item's words in the band.
 * @param string $text  The link's words.
 * @param string $more  What a screen reader hears after them.
 * @return string HTML.
 */
$afoideli_nm_ask = static function ( $query, $type, $label, $text, $more ) use ( $afoideli_nm_m ) {
	return '<a class="s-link" href="' . esc_url( afoideli_url( $afoideli_nm_m['path'] . '?' . $query . '#enquiry' ) ) . '" data-action="enquire" data-type="' . esc_attr( $type ) . '" data-label="'
		. esc_attr( $label ) . '">' . esc_html( $text ) . '<span class="ad-sr"> · ' . esc_html( $more ) . '</span></a>';
};

$afoideli_nm_gallery = $afoideli_nm_m['gallery'];
$afoideli_nm_many    = count( $afoideli_nm_gallery ) > 1;
$afoideli_nm_trail   = afoideli_word( $afoideli_nm_lang, 'site.shell.breadcrumb', $afoideli_nm_en ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' );
$afoideli_nm_counter = static function ( $index, $total ) use ( $afoideli_nm_l, $afoideli_nm_icons ) {
	return '<span class="s-counter"><button type="button" data-step="-1" aria-label="' . esc_attr( $afoideli_nm_l['prev'] ) . '">' . $afoideli_nm_icons['prev'] . '</button>'
		. '<span><span class="s-index">' . esc_html( (string) ( $index + 1 ) ) . '</span> / ' . esc_html( (string) $total ) . '</span>'
		. '<button type="button" data-step="1" aria-label="' . esc_attr( $afoideli_nm_l['next'] ) . '">' . $afoideli_nm_icons['next'] . '</button></span>';
};
$afoideli_nm_colours = $afoideli_nm_m['colours'];
$afoideli_nm_table   = $afoideli_nm_m['table'];
$afoideli_nm_file    = static function ( $file ) use ( $afoideli_nm_m, $afoideli_nm_l, $afoideli_nm_ask, $afoideli_nm_lang ) {
	$type = '' !== $file['type'] ? ' (' . $file['type'] . ')' : '';
	if ( '' !== $file['url'] ) {
		return '<a class="s-link" href="' . esc_url( $file['url'] ) . '">' . esc_html( afoideli_word( $afoideli_nm_lang, 'ds.download', 'en' === $afoideli_nm_lang ? 'Download' : 'Λήψη' ) ) . '<span class="ad-sr"> · ' . esc_html( $file['label'] ) . '</span></a>';
	}
	return $afoideli_nm_ask( http_build_query( array( 'doc' => $file['key'] ), '', '&', PHP_QUERY_RFC3986 ), 'info', $afoideli_nm_m['name'] . ' · ' . $file['label'] . $type, 'PDF' === strtoupper( $file['type'] ) ? $afoideli_nm_l['request_pdf'] : $afoideli_nm_l['request'], $file['label'] );
};
?><main id="main" class="site-main nm" data-afd="EnquirySiteProvider" data-afd-i="0" data-id="<?php echo esc_attr( $afoideli_nm_m['id'] ); ?>" data-name="<?php echo esc_attr( $afoideli_nm_m['name'] ); ?>" data-brand="<?php echo esc_attr( $afoideli_nm_maker ); ?>" data-href="<?php echo esc_attr( preg_replace( '#^/en(?=/)#', '', $afoideli_nm_m['path'] ) ); ?>">
<div class="study">
	<div class="s-opening" data-pending="<?php echo esc_attr( $afoideli_nm_l['pending'] ); ?>">
		<nav class="s-crumb" aria-label="<?php echo esc_attr( $afoideli_nm_trail ); ?>">
<?php
foreach ( $afoideli_nm_m['crumbs'] as $afoideli_nm_crumb ) :
	if ( null === $afoideli_nm_crumb['path'] ) :
		?>
			<span aria-current="page"><?php echo esc_html( $afoideli_nm_crumb['label'] ); ?></span>
		<?php
	else :
		?>
			<a href="<?php echo esc_url( afoideli_url( $afoideli_nm_crumb['path'] ) ); ?>"><?php echo esc_html( $afoideli_nm_crumb['label'] ); ?></a><span aria-hidden="true">/</span>
		<?php
	endif;
endforeach;
?>
		</nav>
		<div class="s-hero">
			<div class="s-name">
				<a class="s-maker s-label" href="<?php echo esc_url( afoideli_url( $afoideli_nm_m['brand']['path'] ) ); ?>"><?php echo esc_html( $afoideli_nm_maker ); ?> <?php echo $afoideli_nm_icons['out']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></a>
				<h1 id="collection-title"><?php echo esc_html( $afoideli_nm_m['name'] ); ?></h1>
			</div>
			<div class="s-gallery" role="group" aria-label="<?php echo esc_attr( $afoideli_nm_l['gallery'] ); ?>">
<?php if ( array() === $afoideli_nm_gallery ) : ?>
				<figure><span class="s-view ad-media--empty"><span class="ad-media__msg"><?php echo esc_html( $afoideli_nm_l['pending'] ); ?></span></span></figure>
<?php endif; ?>
<?php foreach ( $afoideli_nm_gallery as $afoideli_nm_i => $afoideli_nm_photo ) : ?>
				<figure>
					<a class="s-view" href="<?php echo esc_url( $afoideli_nm_photo['url'] ); ?>" aria-haspopup="dialog" aria-label="<?php echo esc_attr( $afoideli_nm_l['enlarge'] . ( '' !== $afoideli_nm_photo['alt'] ? ' · ' . $afoideli_nm_photo['alt'] : '' ) ); ?>">
						<?php echo $afoideli_nm_img( $afoideli_nm_photo, $afoideli_nm_sizes['gallery'], 0 !== $afoideli_nm_i ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
						<span class="s-expand"><?php echo $afoideli_nm_icons['expand']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</a>
	<?php if ( $afoideli_nm_many || '' !== $afoideli_nm_photo['caption'] ) : ?>
					<figcaption class="s-caption"><span class="s-line"><?php echo esc_html( $afoideli_nm_photo['caption'] ); ?></span><?php echo $afoideli_nm_many ? $afoideli_nm_counter( $afoideli_nm_i, count( $afoideli_nm_gallery ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts. ?></figcaption>
	<?php endif; ?>
				</figure>
<?php endforeach; ?>
				<span class="s-live ad-sr" aria-live="polite"></span>
			</div>
			<div class="s-copy">
<?php if ( '' !== $afoideli_nm_m['summary'] ) : ?>
				<p class="s-description"><?php echo esc_html( afoideli_family_nbsp( $afoideli_nm_m['summary'] ) ); ?></p>
<?php endif; ?>
<?php if ( array() !== $afoideli_nm_m['lead'] ) : ?>
				<div class="s-facts"><?php foreach ( $afoideli_nm_m['lead'] as $afoideli_nm_line ) : ?><span><?php echo esc_html( $afoideli_nm_line ); ?></span><?php endforeach; ?></div>
<?php endif; ?>
<?php if ( array() !== $afoideli_nm_colours ) : ?>
				<a class="s-jump" href="#range"><?php echo esc_html( $afoideli_nm_l['explore'] ); ?> <?php echo $afoideli_nm_icons['down']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
<?php endif; ?>
			</div>
		</div>
	</div>
<?php if ( array() !== $afoideli_nm_gallery ) : ?>
	<dialog class="s-dialog s-full" id="s-full" aria-label="<?php echo esc_attr( $afoideli_nm_l['gallery'] ); ?>">
		<button type="button" class="s-close" aria-label="<?php echo esc_attr( $afoideli_nm_l['close'] ); ?>" data-close autofocus><?php echo $afoideli_nm_icons['close']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button><div class="s-plate"></div><div class="s-caption"><span class="s-line" aria-live="polite"></span><?php echo $afoideli_nm_many ? $afoideli_nm_counter( 0, count( $afoideli_nm_gallery ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts. ?></div>
	</dialog>
<?php endif; ?>
<?php if ( array() !== $afoideli_nm_colours ) : ?>
	<section id="range" class="s-section mt-range" aria-labelledby="mt-choices" data-first="<?php echo esc_attr( $afoideli_nm_m['first'] ); ?>">
		<div class="mt-head">
			<h2 id="mt-choices"><?php echo esc_html( $afoideli_nm_m['group'] ); ?></h2>
	<?php if ( count( $afoideli_nm_colours ) > 1 ) : ?>
			<button hidden type="button" class="s-link mt-compare" aria-controls="mt-samples mt-specs"><span><?php echo esc_html( $afoideli_nm_l['compare'] ); ?></span><span hidden><?php echo esc_html( $afoideli_nm_l['single'] ); ?></span></button>
	<?php endif; ?>
		</div>
		<p class="mt-hint" hidden id="mt-hint"><?php echo esc_html( $afoideli_nm_l['hint'] ); ?></p>
		<div class="mt-studio">
			<div class="mt-grid" aria-labelledby="mt-choices">
	<?php foreach ( $afoideli_nm_colours as $afoideli_nm_c ) : ?>
				<a href="#mt-<?php echo esc_attr( $afoideli_nm_c['id'] ); ?>" class="mt-chip" data-mix="<?php echo esc_attr( $afoideli_nm_c['id'] ); ?>">
					<span class="mt-swatch"><?php echo '' !== $afoideli_nm_c['swatch'] ? $afoideli_nm_img( array( 'url' => $afoideli_nm_c['swatch'] ), $afoideli_nm_sizes['chip'], true, '' ) : $afoideli_nm_empty; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></span>
					<span class="mt-legend"><span><?php echo esc_html( $afoideli_nm_c['name'] ); ?></span> <span><?php echo esc_html( $afoideli_nm_c['code'] ); ?></span></span>
				</a>
	<?php endforeach; ?>
			</div>
			<div id="mt-samples" class="mt-samples">
	<?php foreach ( $afoideli_nm_colours as $afoideli_nm_c ) : ?>
				<figure id="mt-<?php echo esc_attr( $afoideli_nm_c['id'] ); ?>" class="mt-study" data-mix="<?php echo esc_attr( $afoideli_nm_c['id'] ); ?>">
					<div class="mt-face"><?php echo '' !== $afoideli_nm_c['swatch'] ? $afoideli_nm_img( array( 'url' => $afoideli_nm_c['swatch'] ), $afoideli_nm_sizes['view'], true, $afoideli_nm_maker . ' ' . $afoideli_nm_m['name'] . ' · ' . $afoideli_nm_c['alt'] ) : $afoideli_nm_empty; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div>
					<figcaption>
						<h3><span><?php echo esc_html( $afoideli_nm_c['code'] ); ?></span> <?php echo esc_html( $afoideli_nm_c['name'] ); ?></h3>
		<?php if ( '' !== $afoideli_nm_c['desc'] ) : ?>
						<p><?php echo esc_html( $afoideli_nm_c['desc'] ); ?></p>
		<?php endif; ?>
						<div class="mt-actions">
							<?php echo $afoideli_nm_ask( 'col=' . rawurlencode( $afoideli_nm_c['id'] ), 'samples', $afoideli_nm_m['name'] . ' · ' . $afoideli_nm_c['title'], $afoideli_nm_l['sample'], $afoideli_nm_c['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
		<?php if ( '' !== $afoideli_nm_c['swatch'] ) : ?>
							<button type="button" class="s-link" data-action="board" data-choice="c:<?php echo esc_attr( $afoideli_nm_c['id'] ); ?>" hidden><?php echo esc_html( $afoideli_nm_l['board'] ); ?><span class="ad-sr"> · <?php echo esc_html( $afoideli_nm_c['title'] ); ?></span></button>
		<?php endif; ?>
						</div>
		<?php if ( '' !== $afoideli_nm_c['swatch'] ) : ?>
						<p class="mt-board-status" role="status" hidden></p>
		<?php endif; ?>
					</figcaption>
				</figure>
	<?php endforeach; ?>
			</div>
		</div>
		<p class="mt-live" aria-live="polite" aria-atomic="true"></p>
	</section>
<?php endif; ?>
<?php if ( $afoideli_nm_m['specs'] ) : ?>
	<section class="s-section mt-spec" id="mt-specs" aria-labelledby="mt-tech">
		<h2 id="mt-tech"><?php echo esc_html( $afoideli_nm_m['slabs'] > 0 ? $afoideli_nm_l['specs'] : $afoideli_nm_l['specs_only'] ); ?></h2>
		<div class="mt-evidence">
			<div class="mt-slabs">
	<?php
	foreach ( $afoideli_nm_colours as $afoideli_nm_c ) :
		if ( null === $afoideli_nm_c['slab'] && null === $afoideli_nm_c['sheet'] ) {
			continue;
		}
		?>
				<figure class="mt-slab<?php echo null === $afoideli_nm_c['slab'] ? ' mt-slab--none' : ''; ?>" data-mix="<?php echo esc_attr( $afoideli_nm_c['id'] ); ?>">
		<?php if ( null !== $afoideli_nm_c['slab'] ) : ?>
					<div><?php echo $afoideli_nm_img( $afoideli_nm_c['slab'], $afoideli_nm_sizes['slab'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div>
		<?php endif; ?>
					<figcaption>
						<span><?php echo esc_html( $afoideli_nm_c['title'] ); ?></span>
		<?php
		if ( null !== $afoideli_nm_c['sheet'] ) :
			$afoideli_nm_s    = $afoideli_nm_c['sheet'];
			$afoideli_nm_type = '' !== $afoideli_nm_s['type'] ? ' (' . $afoideli_nm_s['type'] . ')' : '';
			echo '' !== $afoideli_nm_s['url'] // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
				? $afoideli_nm_file( $afoideli_nm_s )
				: $afoideli_nm_ask( http_build_query( array( 'doc' => $afoideli_nm_s['key'] ), '', '&', PHP_QUERY_RFC3986 ), 'info', $afoideli_nm_m['name'] . ' · ' . $afoideli_nm_s['label'] . $afoideli_nm_type, $afoideli_nm_l['sheet'], $afoideli_nm_c['title'] );
		endif;
		?>
					</figcaption>
				</figure>
	<?php endforeach; ?>
			</div>
	<?php if ( null !== $afoideli_nm_table ) : ?>
			<div class="mt-facts">
				<div role="region" aria-labelledby="mt-values" class="mt-scroll" tabindex="0">
					<table class="mt-table">
						<caption id="mt-values"><?php echo esc_html( sprintf( $afoideli_nm_l['results'], $afoideli_nm_maker ) ); ?></caption>
						<thead>
							<tr>
								<th scope="col"><?php echo esc_html( $afoideli_nm_l['property'] ); ?></th>
		<?php foreach ( $afoideli_nm_table['columns'] as $afoideli_nm_col ) : ?>
			<?php if ( '' !== $afoideli_nm_col['mix'] ) : ?>
								<th scope="col" data-mix="<?php echo esc_attr( $afoideli_nm_col['mix'] ); ?>"><?php echo esc_html( $afoideli_nm_col['head'] ); ?> <span><?php echo esc_html( $afoideli_nm_col['code'] ); ?></span></th>
			<?php else : ?>
								<th scope="col"><?php echo esc_html( $afoideli_nm_col['head'] ); ?></th>
			<?php endif; ?>
		<?php endforeach; ?>
							</tr>
						</thead>
						<tbody>
		<?php foreach ( $afoideli_nm_table['rows'] as $afoideli_nm_row ) : ?>
							<tr>
								<th scope="row"><?php echo esc_html( $afoideli_nm_row['label'] ); ?><?php echo '' !== $afoideli_nm_row['norm'] ? ' <span>' . esc_html( $afoideli_nm_row['norm'] ) . '</span>' : ''; ?></th>
			<?php foreach ( $afoideli_nm_row['cells'] as $afoideli_nm_cell ) : ?>
								<td<?php echo '' !== $afoideli_nm_cell['mix'] ? ' data-mix="' . esc_attr( $afoideli_nm_cell['mix'] ) . '"' : ''; ?>><?php echo esc_html( '' !== $afoideli_nm_cell['value'] ? afoideli_family_nbsp( $afoideli_nm_cell['value'] ) : '–' ); ?></td>
			<?php endforeach; ?>
							</tr>
		<?php endforeach; ?>
						</tbody>
					</table>
				</div>
		<?php if ( '' !== $afoideli_nm_table['source'] ) : ?>
				<p class="mt-note"><?php echo esc_html( $afoideli_nm_l['source'] . ': ' . afoideli_family_nbsp( $afoideli_nm_table['source'] ) ); ?></p>
		<?php endif; ?>
			</div>
	<?php endif; ?>
		</div>
	<?php if ( array() !== $afoideli_nm_m['files'] ) : ?>
		<details class="mt-files">
			<summary><?php echo esc_html( sprintf( $afoideli_nm_l['documents'], $afoideli_nm_maker ) ); ?></summary>
			<ul class="mt-actions">
		<?php foreach ( $afoideli_nm_m['files'] as $afoideli_nm_f ) : ?>
				<li><span><?php echo esc_html( $afoideli_nm_f['label'] ); ?></span> <?php echo $afoideli_nm_file( $afoideli_nm_f ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></li>
		<?php endforeach; ?>
			</ul>
		</details>
	<?php endif; ?>
	</section>
<?php elseif ( array() !== $afoideli_nm_m['files'] ) : ?>
	<section class="s-section mt-spec" id="mt-documents" aria-label="<?php echo esc_attr( sprintf( $afoideli_nm_l['documents'], $afoideli_nm_maker ) ); ?>">
		<details class="mt-files">
			<summary><?php echo esc_html( sprintf( $afoideli_nm_l['documents'], $afoideli_nm_maker ) ); ?></summary>
			<ul class="mt-actions">
		<?php foreach ( $afoideli_nm_m['files'] as $afoideli_nm_f ) : ?>
				<li><span><?php echo esc_html( $afoideli_nm_f['label'] ); ?></span> <?php echo $afoideli_nm_file( $afoideli_nm_f ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></li>
		<?php endforeach; ?>
			</ul>
		</details>
	</section>
<?php endif; ?>
</div>
<?php
$afoideli_band = $afoideli_nm_m['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
