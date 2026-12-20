<?php
/**
 * The main element of a shading collection's page (docs/design/pages/SHADING_COLLECTION.md, D-193), printed from its
 * model (afoideli_shadecoll_model() in inc/shading-collection.php). The structure is the approved proposal's
 * (docs/design/proposals/shading-collection/, pull request #107), its classes named for the family; every text and
 * number comes from the records, every interface word from afoideli_shadecoll_labels() or the site's messages. Without
 * script the page is complete: every colour's panel, the pattern, the facts, the tests, the packing and the files are in
 * this HTML, and the chosen colour's panel is shown by CSS.
 *
 * Expects $afoideli_shadecoll, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_sh_m     = $afoideli_shadecoll;
$afoideli_sh_l     = $afoideli_sh_m['labels'];
$afoideli_sh_lang  = $afoideli_sh_m['lang'];
$afoideli_sh_en    = 'en' === $afoideli_sh_lang;
$afoideli_sh_sizes = afoideli_shadecoll_sizes();

$afoideli_sh_icons = array(
	'prev'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M3 12H21M11 4L3 12L11 20"></path></svg>',
	'next'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M3 12H21M13 4L21 12L13 20"></path></svg>',
	'close'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M4 4L20 20M4 20L20 4"></path></svg>',
	'expand' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M4 10V4H10 M14 4H20V10 M20 14V20H14 M10 20H4V14"></path></svg>',
	'zoom'   => '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><path d="M11 3h6v6m0-6-6 6M9 17H3v-6m0 6 6-6"></path></svg>',
	'out'    => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M4 20L20 4M5 4H20V19"></path></svg>',
	'down'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M12 2V22M4 14L12 22L20 14"></path></svg>',
);

/**
 * An <img> of a picture of the store, with its widths, sizes, dimensions and alternative text.
 *
 * @param array       $picture url, width, height, alt, position.
 * @param string      $sizes   The slot's sizes.
 * @param bool        $lazy    Lazy, or the page's first picture.
 * @param string|null $alt     Overrides the picture's alternative text when given.
 * @return string HTML.
 */
$afoideli_sh_img = static function ( $picture, $sizes, $lazy = true, $alt = null ) {
	$width    = (int) ( $picture['width'] ?? 0 );
	$position = (string) ( $picture['position'] ?? '' );
	return '<img src="' . esc_url( $picture['url'] ) . '"' . afoideli_family_srcset_attrs( $picture['url'], $width, $sizes, $lazy )
		. ( $width > 0 ? ' width="' . esc_attr( (string) $width ) . '" height="' . esc_attr( (string) (int) ( $picture['height'] ?? 0 ) ) . '"' : '' )
		. ' alt="' . esc_attr( null !== $alt ? $alt : (string) ( $picture['alt'] ?? '' ) ) . '" decoding="async"' . ( $lazy ? ' loading="lazy"' : ' fetchpriority="high"' )
		. ( '' !== $position ? ' style="object-position:' . esc_attr( $position ) . '"' : '' ) . '>';
};

/**
 * A figure's caption: its words, then its credit in a span; "" when it has neither.
 *
 * @param string $words  The caption.
 * @param string $credit The credit.
 * @return string HTML.
 */
$afoideli_sh_caption = static function ( $words, $credit ) {
	if ( '' === $words && '' === $credit ) {
		return '';
	}
	return '<figcaption>' . esc_html( $words ) . ( '' !== $credit ? '<span>' . esc_html( $credit ) . '</span>' : '' ) . '</figcaption>';
};

$afoideli_sh_gallery = $afoideli_sh_m['gallery'];
$afoideli_sh_many    = count( $afoideli_sh_gallery ) > 1;
$afoideli_sh_trail   = afoideli_word( $afoideli_sh_lang, 'site.shell.breadcrumb', $afoideli_sh_en ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' );
$afoideli_sh_counter = static function ( $index, $total ) use ( $afoideli_sh_l, $afoideli_sh_icons ) {
	return '<span class="s-counter"><button type="button" data-step="-1" aria-label="' . esc_attr( $afoideli_sh_l['prev'] ) . '">' . $afoideli_sh_icons['prev'] . '</button>'
		. '<span><span class="s-index">' . esc_html( (string) ( $index + 1 ) ) . '</span> / ' . esc_html( (string) $total ) . '</span>'
		. '<button type="button" data-step="1" aria-label="' . esc_attr( $afoideli_sh_l['next'] ) . '">' . $afoideli_sh_icons['next'] . '</button></span>';
};
$afoideli_sh_choices = $afoideli_sh_m['choices'];
?><main id="main" class="site-main fb-collection sh" data-afd="EnquirySiteProvider" data-afd-i="0" data-brand="<?php echo esc_attr( $afoideli_sh_m['brand']['name'] ); ?>" data-id="<?php echo esc_attr( $afoideli_sh_m['id'] ); ?>">
<div class="study">
	<div class="s-opening" data-pending="<?php echo esc_attr( $afoideli_sh_l['pending'] ); ?>">
		<nav class="s-crumb" aria-label="<?php echo esc_attr( $afoideli_sh_trail ); ?>">
<?php
foreach ( $afoideli_sh_m['crumbs'] as $afoideli_sh_crumb ) :
	if ( null === $afoideli_sh_crumb['path'] ) :
		?>
			<span aria-current="page"><?php echo esc_html( $afoideli_sh_crumb['label'] ); ?></span>
		<?php
	else :
		?>
			<a href="<?php echo esc_url( afoideli_url( $afoideli_sh_crumb['path'] ) ); ?>"><?php echo esc_html( $afoideli_sh_crumb['label'] ); ?></a><span aria-hidden="true">/</span>
		<?php
	endif;
endforeach;
?>
		</nav>
		<div class="s-hero">
			<div class="s-name">
				<a class="s-maker s-label" href="<?php echo esc_url( afoideli_url( $afoideli_sh_m['brand']['path'] ) ); ?>"><?php echo esc_html( $afoideli_sh_m['brand']['name'] ); ?> <?php echo $afoideli_sh_icons['out']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></a>
				<h1 id="collection-title"><?php echo esc_html( $afoideli_sh_m['name'] ); ?></h1>
			</div>
			<div class="s-gallery" role="group" aria-label="<?php echo esc_attr( $afoideli_sh_l['gallery'] ); ?>">
<?php if ( array() === $afoideli_sh_gallery ) : ?>
				<figure><span class="s-view ad-media--empty"><span class="ad-media__msg"><?php echo esc_html( $afoideli_sh_l['pending'] ); ?></span></span></figure>
<?php endif; ?>
<?php foreach ( $afoideli_sh_gallery as $afoideli_sh_i => $afoideli_sh_photo ) : ?>
				<figure>
					<a class="s-view" href="<?php echo esc_url( $afoideli_sh_photo['url'] ); ?>" aria-haspopup="dialog" aria-label="<?php echo esc_attr( $afoideli_sh_l['enlarge'] . ( '' !== $afoideli_sh_photo['alt'] ? ' · ' . $afoideli_sh_photo['alt'] : '' ) ); ?>">
						<?php echo $afoideli_sh_img( $afoideli_sh_photo, $afoideli_sh_sizes['gallery'], 0 !== $afoideli_sh_i ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
						<span class="s-expand"><?php echo $afoideli_sh_icons['expand']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</a>
	<?php
	$afoideli_sh_line = implode( ' · ', array_filter( array( $afoideli_sh_photo['caption'], $afoideli_sh_photo['credit'] ), 'strlen' ) );
	if ( $afoideli_sh_many || '' !== $afoideli_sh_line ) :
		?>
					<figcaption class="s-caption"><span class="s-line"><?php echo esc_html( $afoideli_sh_line ); ?></span><?php echo $afoideli_sh_many ? $afoideli_sh_counter( $afoideli_sh_i, count( $afoideli_sh_gallery ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts. ?></figcaption>
	<?php endif; ?>
				</figure>
<?php endforeach; ?>
				<span class="s-live ad-sr" aria-live="polite"></span>
			</div>
			<div class="s-copy">
<?php if ( '' !== $afoideli_sh_m['description'] ) : ?>
				<p class="s-description"><?php echo esc_html( afoideli_family_nbsp( $afoideli_sh_m['description'] ) ); ?></p>
<?php endif; ?>
<?php if ( array() !== $afoideli_sh_m['lead'] ) : ?>
				<div class="s-facts"><?php foreach ( $afoideli_sh_m['lead'] as $afoideli_sh_line ) : ?><span><?php echo esc_html( $afoideli_sh_line ); ?></span><?php endforeach; ?></div>
<?php endif; ?>
<?php if ( array() !== $afoideli_sh_choices ) : ?>
				<a class="s-jump" href="#range"><?php echo esc_html( $afoideli_sh_l['explore'] ); ?> <?php echo $afoideli_sh_icons['down']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
<?php endif; ?>
			</div>
		</div>
	</div>
<?php if ( array() !== $afoideli_sh_gallery ) : ?>
	<dialog class="s-dialog s-full" id="s-full" aria-label="<?php echo esc_attr( $afoideli_sh_l['gallery'] ); ?>">
		<button type="button" class="s-close" aria-label="<?php echo esc_attr( $afoideli_sh_l['close'] ); ?>" data-close autofocus><?php echo $afoideli_sh_icons['close']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button><div class="s-plate"></div><div class="s-caption"><span class="s-line" aria-live="polite"></span><?php echo $afoideli_sh_many ? $afoideli_sh_counter( 0, count( $afoideli_sh_gallery ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts. ?></div>
	</dialog>
<?php endif; ?>
<?php if ( array() !== $afoideli_sh_choices ) : ?>
	<section id="range" class="s-section sh-range" aria-labelledby="range-title">
		<div class="sh-selector<?php echo count( $afoideli_sh_choices ) > 12 ? ' sh-many' : ''; ?>">
			<h2 id="range-title"><?php echo esc_html( $afoideli_sh_m['heading'] ); ?></h2>
	<?php foreach ( $afoideli_sh_m['facts'] as $afoideli_sh_fact ) : ?>
			<p><?php echo esc_html( afoideli_family_nbsp( $afoideli_sh_fact ) ); ?></p>
	<?php endforeach; ?>
			<fieldset class="sh-swatches">
				<legend class="sh-hidden"><?php echo esc_html( $afoideli_sh_l['colour'] ); ?></legend>
				<div class="sh-options">
	<?php foreach ( $afoideli_sh_choices as $afoideli_sh_i => $afoideli_sh_choice ) : ?>
					<label class="sh-pick">
						<input type="radio" name="fin" value="<?php echo esc_attr( $afoideli_sh_choice['finish'] ); ?>" data-product="<?php echo esc_attr( $afoideli_sh_choice['product'] ); ?>"<?php echo $afoideli_sh_m['chosen'] === $afoideli_sh_i ? ' checked' : ''; ?>>
						<span class="sh-chip"><?php echo '' !== $afoideli_sh_choice['swatch'] ? $afoideli_sh_img( array( 'url' => $afoideli_sh_choice['swatch'] ), $afoideli_sh_sizes['chip'], true, '' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></span>
						<span><?php echo esc_html( $afoideli_sh_choice['label'] ); ?></span>
					</label>
	<?php endforeach; ?>
				</div>
			</fieldset>
	<?php foreach ( $afoideli_sh_choices as $afoideli_sh_choice ) : ?>
			<div class="sh-choice" data-product="<?php echo esc_attr( $afoideli_sh_choice['product'] ); ?>" data-finish="<?php echo esc_attr( $afoideli_sh_choice['finish'] ); ?>">
				<div class="sh-pair<?php echo null === $afoideli_sh_choice['setting'] ? ' sh-pair--one' : ''; ?>">
		<?php
		$afoideli_sh_setting = $afoideli_sh_choice['setting'];
		if ( null !== $afoideli_sh_setting ) :
			// A caption is the record's; the alternative text is never repeated under the picture (SEO_MEDIA.md, Captions).
			$afoideli_sh_words = $afoideli_sh_setting['caption'];
			?>
					<figure class="sh-photo sh-setting">
						<div class="sh-frame">
							<?php echo $afoideli_sh_img( $afoideli_sh_setting, $afoideli_sh_sizes['pair'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
							<button type="button" class="sh-zoom" hidden aria-haspopup="dialog" aria-label="<?php echo esc_attr( $afoideli_sh_l['enlarge'] . ' · ' . ( '' !== $afoideli_sh_words ? $afoideli_sh_words : $afoideli_sh_setting['alt'] ) ); ?>" data-full="<?php echo esc_url( $afoideli_sh_setting['url'] ); ?>"><?php echo $afoideli_sh_icons['zoom']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
						</div>
						<?php echo $afoideli_sh_caption( $afoideli_sh_words, $afoideli_sh_setting['credit'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
					</figure>
		<?php endif; ?>
		<?php $afoideli_sh_module = $afoideli_sh_choice['module']; ?>
					<figure class="sh-photo sh-isolated">
						<div class="sh-frame<?php echo null === $afoideli_sh_module ? ' ad-media--empty' : ''; ?>">
		<?php if ( null !== $afoideli_sh_module ) : ?>
							<?php echo $afoideli_sh_img( $afoideli_sh_module, $afoideli_sh_sizes['pair'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
							<button type="button" class="sh-zoom" hidden aria-haspopup="dialog" aria-label="<?php echo esc_attr( $afoideli_sh_l['enlarge'] . ' · ' . $afoideli_sh_choice['title'] ); ?>" data-full="<?php echo esc_url( $afoideli_sh_module['url'] ); ?>"><?php echo $afoideli_sh_icons['zoom']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		<?php else : ?>
							<span class="ad-media__msg"><?php echo esc_html( $afoideli_sh_l['pending'] ); ?></span>
		<?php endif; ?>
						</div>
						<?php echo $afoideli_sh_caption( $afoideli_sh_choice['title'], null !== $afoideli_sh_module ? $afoideli_sh_module['credit'] : '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
					</figure>
				</div>
				<div class="sh-actions">
					<a class="s-link" href="<?php echo esc_url( afoideli_url( $afoideli_sh_choice['href'] ) ); ?>" aria-label="<?php echo esc_attr( $afoideli_sh_l['view'] . ' · ' . $afoideli_sh_choice['title'] ); ?>"><?php echo esc_html( $afoideli_sh_l['view'] ); ?></a>
					<button type="button" class="s-link sh-save" aria-pressed="false" aria-label="<?php echo esc_attr( $afoideli_sh_l['save_name'] . ': ' . $afoideli_sh_choice['title'] ); ?>" data-afd="SaveToggle" data-afd-i="<?php echo esc_attr( (string) $afoideli_sh_choice['save'] ); ?>" hidden>+ <?php echo esc_html( $afoideli_sh_l['save'] ); ?></button>
					<button type="button" class="s-link sh-board" data-product="<?php echo esc_attr( $afoideli_sh_choice['product'] ); ?>" data-finish="<?php echo esc_attr( $afoideli_sh_choice['finish'] ); ?>" aria-label="<?php echo esc_attr( $afoideli_sh_l['board'] . ' · ' . $afoideli_sh_choice['title'] ); ?>" hidden><?php echo esc_html( $afoideli_sh_l['board'] ); ?></button>
					<a class="s-link sh-sample" href="#enquiry" data-href="<?php echo esc_attr( ( $afoideli_sh_en ? '/en' : '' ) . $afoideli_sh_choice['enquiry'] ); ?>" data-label="<?php echo esc_attr( $afoideli_sh_choice['brand'] . ' · ' . $afoideli_sh_choice['title'] ); ?>" aria-label="<?php echo esc_attr( $afoideli_sh_l['sample'] . ' · ' . $afoideli_sh_choice['title'] ); ?>"><?php echo esc_html( $afoideli_sh_l['sample'] ); ?></a>
				</div>
				<p class="sh-board-status" role="status" hidden></p>
			</div><!-- /choice -->
	<?php endforeach; ?>
		</div>
		<span class="sh-hidden" data-sh-status role="status" aria-atomic="true"></span>
		<dialog class="sh-enlarged" aria-labelledby="sh-caption" aria-modal="true">
			<div class="sh-toolbar">
				<p id="sh-caption"></p>
				<button type="button" class="s-link" data-close autofocus><?php echo esc_html( $afoideli_sh_l['close'] ); ?></button>
			</div>
			<div class="sh-full"></div>
		</dialog>
	</section>
<?php endif; ?>
<?php
$afoideli_sh_pattern = $afoideli_sh_m['pattern'];
if ( null !== $afoideli_sh_pattern ) :
	$afoideli_sh_wide  = $afoideli_sh_pattern['pictures'][ count( $afoideli_sh_pattern['pictures'] ) - 1 ];
	$afoideli_sh_small = count( $afoideli_sh_pattern['pictures'] ) > 1 ? $afoideli_sh_pattern['pictures'][0] : null;
	?>
	<section id="pattern" class="s-section sh-pattern" aria-labelledby="pattern-title">
		<div class="sh-orientation">
			<h2 id="pattern-title"><?php echo esc_html( $afoideli_sh_pattern['title'] ); ?></h2>
	<?php if ( '' !== $afoideli_sh_pattern['body'] ) : ?>
			<p><?php echo esc_html( afoideli_family_nbsp( $afoideli_sh_pattern['body'] ) ); ?></p>
	<?php endif; ?>
	<?php if ( null !== $afoideli_sh_small ) : ?>
			<figure>
				<?php echo $afoideli_sh_img( $afoideli_sh_small, $afoideli_sh_sizes['portrait'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
				<?php echo $afoideli_sh_caption( $afoideli_sh_small['caption'], $afoideli_sh_small['credit'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
			</figure>
	<?php endif; ?>
		</div>
		<figure class="sh-repeat">
			<?php echo $afoideli_sh_img( $afoideli_sh_wide, $afoideli_sh_sizes['wide'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
			<?php echo $afoideli_sh_caption( $afoideli_sh_wide['caption'], $afoideli_sh_wide['credit'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
		</figure>
	</section>
<?php endif; ?>
<?php
$afoideli_sh_tech    = $afoideli_sh_m['technical'];
$afoideli_sh_packing = $afoideli_sh_m['packing'];
$afoideli_sh_files   = $afoideli_sh_m['downloads'];
if ( array() !== $afoideli_sh_m['specs'] || null !== $afoideli_sh_tech || null !== $afoideli_sh_packing || array() !== $afoideli_sh_files ) :
	?>
	<section id="documents" class="s-section sh-tech" aria-labelledby="documents-title">
		<h2 id="documents-title"><?php echo esc_html( $afoideli_sh_l['technical'] ); ?></h2>
		<div class="sh-spec">
			<div class="sh-record">
	<?php foreach ( $afoideli_sh_m['specs'] as $afoideli_sh_block ) : ?>
				<h3><?php echo esc_html( $afoideli_sh_block['title'] ); ?></h3>
				<dl>
		<?php foreach ( $afoideli_sh_block['facts'] as $afoideli_sh_fact ) : ?>
					<div><dt><?php echo esc_html( $afoideli_sh_fact['label'] ); ?></dt><dd><?php echo esc_html( afoideli_family_nbsp( $afoideli_sh_fact['value'] ) ); ?></dd></div>
		<?php endforeach; ?>
				</dl>
	<?php endforeach; ?>
	<?php
	if ( null !== $afoideli_sh_tech ) :
		$afoideli_sh_cols   = array_values( (array) ( $afoideli_sh_tech['columns'] ?? array() ) );
		$afoideli_sh_source = afoideli_family_text( $afoideli_sh_tech['source'] ?? '', $afoideli_sh_lang );
		?>
				<details class="sh-tests"><summary><?php echo esc_html( $afoideli_sh_l['tests'] ); ?></summary>
					<div class="sh-table" tabindex="0" role="region" aria-label="<?php echo esc_attr( $afoideli_sh_l['tests'] ); ?>">
						<table>
							<caption class="sh-hidden"><?php echo esc_html( $afoideli_sh_m['brand']['name'] . ' · ' . $afoideli_sh_m['name'] . ' · ' . $afoideli_sh_l['tests'] ); ?></caption>
							<thead><tr><th scope="col"><?php echo esc_html( $afoideli_sh_l['property'] ); ?></th><th scope="col"><?php echo esc_html( $afoideli_sh_l['standard'] ); ?></th><?php foreach ( $afoideli_sh_cols as $afoideli_sh_col ) : ?><th scope="col"><?php echo esc_html( afoideli_family_nbsp( afoideli_family_text( $afoideli_sh_col, $afoideli_sh_lang ) ) ); ?></th><?php endforeach; ?></tr></thead>
							<tbody>
		<?php
		foreach ( (array) $afoideli_sh_tech['rows'] as $afoideli_sh_row ) :
			if ( ! is_array( $afoideli_sh_row ) ) {
				continue;
			}
			$afoideli_sh_values = array_values( (array) ( $afoideli_sh_row['values'] ?? array() ) );
			?>
							<tr><th scope="row"><?php echo esc_html( afoideli_family_text( $afoideli_sh_row['label'] ?? '', $afoideli_sh_lang ) ); ?></th><td><?php echo esc_html( is_string( $afoideli_sh_row['norm'] ?? null ) ? $afoideli_sh_row['norm'] : '' ); ?></td>
			<?php if ( ! empty( $afoideli_sh_row['span'] ) ) : ?>
								<td colspan="<?php echo esc_attr( (string) max( 1, count( $afoideli_sh_cols ) ) ); ?>"><?php echo esc_html( afoideli_family_nbsp( afoideli_family_text( $afoideli_sh_values[0] ?? '', $afoideli_sh_lang ) ) ); ?></td>
			<?php else : ?>
								<?php foreach ( $afoideli_sh_cols as $afoideli_sh_c => $afoideli_sh_col ) : ?><td><?php echo esc_html( afoideli_family_nbsp( afoideli_family_text( $afoideli_sh_values[ $afoideli_sh_c ] ?? '', $afoideli_sh_lang ) ) ); ?></td><?php endforeach; ?>
			<?php endif; ?>
							</tr>
		<?php endforeach; ?>
							</tbody>
						</table>
					</div>
		<?php if ( '' !== $afoideli_sh_source ) : ?>
					<p><?php echo esc_html( $afoideli_sh_l['source'] . ' · ' . afoideli_family_nbsp( $afoideli_sh_source ) ); ?></p>
		<?php endif; ?>
				</details>
	<?php endif; ?>
	<?php if ( null !== $afoideli_sh_packing ) : ?>
				<details class="sh-packing"><summary><?php echo esc_html( $afoideli_sh_l['packing'] ); ?></summary>
		<?php if ( 1 === count( $afoideli_sh_packing['rows'] ) ) : ?>
					<dl>
			<?php foreach ( $afoideli_sh_packing['columns'] as $afoideli_sh_c => $afoideli_sh_col ) : ?>
						<div><dt><?php echo esc_html( $afoideli_sh_col['label'] ); ?></dt><dd><?php echo esc_html( $afoideli_sh_packing['rows'][0][ $afoideli_sh_c ] ); ?></dd></div>
			<?php endforeach; ?>
					</dl>
		<?php else : ?>
					<div class="sh-table" tabindex="0" role="region" aria-label="<?php echo esc_attr( $afoideli_sh_l['packing'] ); ?>">
						<table>
							<caption class="sh-hidden"><?php echo esc_html( $afoideli_sh_m['brand']['name'] . ' · ' . $afoideli_sh_m['name'] . ' · ' . $afoideli_sh_l['packing'] ); ?></caption>
							<thead><tr><?php foreach ( $afoideli_sh_packing['columns'] as $afoideli_sh_col ) : ?><th scope="col"><?php echo esc_html( $afoideli_sh_col['label'] ); ?></th><?php endforeach; ?></tr></thead>
							<tbody>
			<?php foreach ( $afoideli_sh_packing['rows'] as $afoideli_sh_cells ) : ?>
								<tr><?php foreach ( $afoideli_sh_cells as $afoideli_sh_c => $afoideli_sh_cell ) : ?><?php echo 0 === $afoideli_sh_c ? '<th scope="row">' . esc_html( $afoideli_sh_cell ) . '</th>' : '<td>' . esc_html( $afoideli_sh_cell ) . '</td>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped. ?><?php endforeach; ?></tr>
			<?php endforeach; ?>
							</tbody>
						</table>
					</div>
		<?php endif; ?>
		<?php if ( '' !== $afoideli_sh_packing['source'] ) : ?>
					<p><?php echo esc_html( $afoideli_sh_l['source'] . ' · ' . $afoideli_sh_packing['source'] ); ?></p>
		<?php endif; ?>
				</details>
	<?php endif; ?>
			</div>
			<div class="sh-files">
	<?php if ( array() !== $afoideli_sh_files ) : ?>
				<h3><?php echo esc_html( sprintf( $afoideli_sh_l['files'], $afoideli_sh_m['brand']['name'] ) ); ?></h3>
		<?php
		foreach ( $afoideli_sh_files as $afoideli_sh_file ) :
			$afoideli_sh_label = afoideli_family_text( $afoideli_sh_file['label'] ?? '', $afoideli_sh_lang );
			$afoideli_sh_type  = is_string( $afoideli_sh_file['type'] ?? null ) ? $afoideli_sh_file['type'] : '';
			$afoideli_sh_meta  = implode( ' · ', array_filter( array_merge( array( $afoideli_sh_type ), array_map( 'strtoupper', array_filter( (array) ( $afoideli_sh_file['languages'] ?? array() ), 'is_string' ) ) ), 'strlen' ) );
			$afoideli_sh_key   = afoideli_family_file_key( $afoideli_sh_file );
			$afoideli_sh_url   = is_string( $afoideli_sh_file['file'] ?? null ) && '' !== $afoideli_sh_file['file'] ? afoideli_family_media( $afoideli_sh_file['file'] ) : '';
			?>
				<div class="sh-file">
					<p><?php echo esc_html( $afoideli_sh_label ); ?><?php echo '' !== $afoideli_sh_meta ? '<span>' . esc_html( $afoideli_sh_meta ) . '</span>' : ''; ?></p>
			<?php if ( '' !== $afoideli_sh_url && 'request' !== ( $afoideli_sh_file['status'] ?? '' ) ) : ?>
					<a class="s-link" href="<?php echo esc_url( $afoideli_sh_url ); ?>"><?php echo esc_html( afoideli_word( $afoideli_sh_lang, 'ds.download', $afoideli_sh_en ? 'Download' : 'Λήψη' ) ); ?><span class="ad-sr"> · <?php echo esc_html( $afoideli_sh_label ); ?></span></a>
			<?php else : ?>
					<a class="s-link" href="<?php echo esc_url( afoideli_url( $afoideli_sh_m['path'] . '?' . http_build_query( array( 'doc' => $afoideli_sh_key ), '', '&', PHP_QUERY_RFC3986 ) . '#enquiry' ) ); ?>" data-file="<?php echo esc_attr( $afoideli_sh_key ); ?>" data-label="<?php echo esc_attr( $afoideli_sh_label . ( '' !== $afoideli_sh_type ? ' (' . $afoideli_sh_type . ')' : '' ) ); ?>"><?php echo esc_html( $afoideli_sh_l['request'] ); ?><span class="ad-sr"> · <?php echo esc_html( $afoideli_sh_label ); ?></span></a>
			<?php endif; ?>
				</div>
		<?php endforeach; ?>
	<?php endif; ?>
				<p class="sh-caution"><?php echo esc_html( $afoideli_sh_l['caution'] ); ?></p>
			</div>
		</div>
	</section>
<?php endif; ?>
</div>
<?php
$afoideli_band = $afoideli_sh_m['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
