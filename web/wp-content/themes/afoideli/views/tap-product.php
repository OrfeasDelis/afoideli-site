<?php
/**
 * The main element of a tap product's page (docs/design/pages/TAP_PRODUCT.md), printed from its model
 * (afoideli_tp_model() in inc/tap-product.php). The structure and class names are the approved proposal's
 * (docs/design/proposals/tap-product/), so that its script could be ported without changing this markup; every text and
 * number comes from the records, every interface word from afoideli_tp_labels() or the site's messages. Without script
 * the page is complete: every finish with its name and reference, the parts, the specifications, the files, the
 * variations and the request band are in this HTML.
 *
 * Expects $afoideli_tprod, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_tpr_m    = $afoideli_tprod;
$afoideli_tpr_l    = $afoideli_tpr_m['labels'];
$afoideli_tpr_lang = $afoideli_tpr_m['lang'];
$afoideli_tpr_en   = 'en' === $afoideli_tpr_lang;

// The theme's icons (the proposal's, which are the design system's).
$afoideli_tpr_icons = array(
	'enlarge' => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M12 3.5h4.5V8M8 16.5H3.5V12M3.5 8V3.5H8M16.5 12v4.5H12"></path></svg>',
	'close'   => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M4.5 4.5l11 11M15.5 4.5l-11 11"></path></svg>',
	'alert'   => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M10 2.75 18 16.75H2zM10 8v4M10 14.25v.5"></path></svg>',
	'chev'    => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M5 7.75 10 12.75 15 7.75"></path></svg>',
);

/**
 * An img element with its size and alternative text, escaped.
 *
 * @param array  $picture url, width, height, alt.
 * @param string $extra   Further attributes, already escaped.
 * @param string $alt     The alternative text to use in place of the picture's own, or null.
 * @param string $sizes   The slot's sizes (D-121), with which the picture's widths are printed; "" for none.
 * @return string HTML.
 */
$afoideli_tpr_img = static function ( $picture, $extra = '', $alt = null, $sizes = '' ) {
	$size = $picture['width'] > 0 && $picture['height'] > 0 ? ' width="' . esc_attr( (string) $picture['width'] ) . '" height="' . esc_attr( (string) $picture['height'] ) . '"' : ' width="1200" height="1200"';
	return '<img src="' . esc_url( $picture['url'] ) . '"' . ( '' !== $sizes ? afoideli_family_srcset_attrs( $picture['url'], $picture['width'], $sizes, str_contains( $extra, 'loading="lazy"' ) ) : '' ) . $size . ' alt="' . esc_attr( null !== $alt ? $alt : $picture['alt'] ) . '" decoding="async"' . $extra . '>';
};

/**
 * The theme's placeholder in a frame: the dot grid with «Εικόνα σε αναμονή».
 *
 * @return string HTML.
 */
$afoideli_tpr_empty = static function () use ( $afoideli_tpr_l ) {
	return '<span class="ad-media__msg">' . esc_html( $afoideli_tpr_l['pending'] ) . '</span>';
};

$afoideli_tpr_fin     = $afoideli_tpr_m['finishes'];
$afoideli_tpr_chosen  = $afoideli_tpr_m['chosen'];
$afoideli_tpr_pic     = $afoideli_tpr_m['picture'];
$afoideli_tpr_general = $afoideli_tpr_m['general'];
$afoideli_tpr_sizes   = afoideli_tpr_sizes();
$afoideli_tpr_parts   = $afoideli_tpr_m['parts'];
$afoideli_tpr_built   = null !== $afoideli_tpr_parts['built'] ? $afoideli_tpr_parts['built']['code'] : '';
$afoideli_tpr_code    = null !== $afoideli_tpr_chosen && '' !== $afoideli_tpr_chosen['code'] ? $afoideli_tpr_chosen['code'] : $afoideli_tpr_m['ref'];
$afoideli_tpr_compare = count( $afoideli_tpr_fin ) >= 2;
$afoideli_tpr_reach   = $afoideli_tpr_m['reach'];
$afoideli_tpr_line    = $afoideli_tpr_m['versions']['line'];
$afoideli_tpr_table   = $afoideli_tpr_m['versions']['table'];
$afoideli_tpr_files   = $afoideli_tpr_m['downloads'];
$afoideli_tpr_ask     = array_filter(
	$afoideli_tpr_files,
	static function ( $file ) {
		return '' === $file['url'];
	}
);
// Only where the picture is not known to show the chosen finish.
$afoideli_tpr_other   = null !== $afoideli_tpr_chosen && null !== $afoideli_tpr_pic && ! $afoideli_tpr_m['own'];
$afoideli_tpr_general_attr = null !== $afoideli_tpr_general ? ' data-general="' . esc_url( $afoideli_tpr_general['url'] ) . '" data-general-width="' . esc_attr( (string) $afoideli_tpr_general['width'] ) . '" data-general-height="' . esc_attr( (string) $afoideli_tpr_general['height'] ) . '" data-general-alt="' . esc_attr( $afoideli_tpr_general['alt'] ) . '"' . afoideli_family_srcset_data( 'general-srcset', $afoideli_tpr_general['url'], $afoideli_tpr_general['width'] ) : '';
?><main id="main" class="site-main tp" data-afd="EnquirySiteProvider" data-afd-i="0">
<div class="tp-wrap shell" data-model-id="<?php echo esc_attr( $afoideli_tpr_m['id'] ); ?>" data-path="<?php echo esc_attr( $afoideli_tpr_m['path'] ); ?>" data-pending="<?php echo esc_attr( $afoideli_tpr_l['pending'] ); ?>" data-brand="<?php echo esc_attr( $afoideli_tpr_m['brand']['name'] ); ?>" data-title="<?php echo esc_attr( $afoideli_tpr_m['title'] ); ?>" data-chip="<?php echo esc_attr( $afoideli_tpr_m['chip'] ); ?>" data-name="<?php echo esc_attr( $afoideli_tpr_m['ref'] ); ?>" data-built="<?php echo esc_attr( $afoideli_tpr_built ); ?>" data-reach="<?php echo esc_attr( null !== $afoideli_tpr_reach ? $afoideli_tpr_reach['value'] : '' ); ?>"<?php echo $afoideli_tpr_general_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts. ?>>
	<div class="tp-way">
		<?php echo afoideli_trail_html( $afoideli_tpr_m['crumbs'], $afoideli_tpr_lang ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>

	</div>

	<div class="tp-sheet">
		<figure class="tp-studio<?php echo esc_attr( $afoideli_tpr_m['stage']['class'] ); ?>"<?php echo '' !== $afoideli_tpr_m['stage']['style'] ? ' style="' . esc_attr( $afoideli_tpr_m['stage']['style'] ) . '"' : ''; ?>>
<?php if ( null !== $afoideli_tpr_pic ) : ?>
			<a class="tp-view" href="<?php echo esc_url( $afoideli_tpr_pic['url'] ); ?>" aria-haspopup="dialog">
				<span class="tp-product" data-finish="<?php echo esc_attr( null !== $afoideli_tpr_chosen ? $afoideli_tpr_chosen['id'] : '' ); ?>" data-sizes="<?php echo esc_attr( $afoideli_tpr_sizes['product'] ); ?>"><?php echo $afoideli_tpr_img( $afoideli_tpr_pic, ' fetchpriority="high"', null, $afoideli_tpr_sizes['product'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts. ?></span>
				<span class="tp-zoom"><span class="ad-sr"><?php echo esc_html( $afoideli_tpr_l['enlarge'] ); ?></span><?php echo $afoideli_tpr_icons['enlarge']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></span>
			</a>
<?php else : ?>
			<a class="tp-view">
				<span class="tp-product ad-media--empty" data-finish="<?php echo esc_attr( null !== $afoideli_tpr_chosen ? $afoideli_tpr_chosen['id'] : '' ); ?>" data-sizes="<?php echo esc_attr( $afoideli_tpr_sizes['product'] ); ?>"><?php echo $afoideli_tpr_empty(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="tp-zoom"><span class="ad-sr"><?php echo esc_html( $afoideli_tpr_l['enlarge'] ); ?></span><?php echo $afoideli_tpr_icons['enlarge']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</a>
<?php endif; ?>
			<figcaption class="tp-shown"<?php echo $afoideli_tpr_other ? '' : ' hidden'; ?>><?php echo esc_html( $afoideli_tpr_l['other_finish'] ); ?></figcaption>
		</figure>

		<div class="tp-panel">
			<h1 class="type-h1<?php echo esc_attr( afoideli_look_name( $afoideli_tpr_m['title'] ) ); ?>"><?php echo esc_html( $afoideli_tpr_m['title'] ); ?>
<?php if ( '' !== $afoideli_tpr_m['kind'] ) : ?>
				<span class="tp-type type-h3"><?php echo esc_html( $afoideli_tpr_m['kind'] ); ?></span>
<?php endif; ?>
<?php if ( null !== $afoideli_tpr_reach ) : ?>
				<span class="ad-sr"><?php echo esc_html( afoideli_family_nbsp( $afoideli_tpr_reach['value'] ) ); ?></span>
<?php endif; ?>
			</h1>
			<a class="tp-maker" href="<?php echo esc_url( afoideli_url( $afoideli_tpr_m['brand']['path'] ) ); ?>"><?php echo afoideli_brand_mark( (string) $afoideli_tpr_m['record']['brand'], $afoideli_tpr_m['brand']['name'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></a>
<?php if ( array() !== $afoideli_tpr_m['measures'] || null !== $afoideli_tpr_reach ) : ?>
			<dl class="tp-measures">
	<?php foreach ( $afoideli_tpr_m['measures'] as $afoideli_tpr_measure ) : ?>
				<div class="tp-dimension"><dt><?php echo esc_html( $afoideli_tpr_measure['label'] ); ?></dt><dd><?php echo esc_html( afoideli_family_nbsp( $afoideli_tpr_measure['value'] ) ); ?></dd></div>
	<?php endforeach; ?>
	<?php if ( null !== $afoideli_tpr_reach ) : ?>
				<div class="tp-reach"><dt><?php echo esc_html( $afoideli_tpr_reach['label'] ); ?></dt><dd>
		<?php if ( array() === $afoideli_tpr_line ) : ?>
					<span><?php echo esc_html( afoideli_family_nbsp( $afoideli_tpr_reach['value'] ) ); ?></span>
		<?php else : ?>
			<?php foreach ( $afoideli_tpr_line as $afoideli_tpr_cell ) : ?>
				<?php if ( $afoideli_tpr_cell['current'] ) : ?>
					<span aria-current="page"><?php echo esc_html( afoideli_family_nbsp( $afoideli_tpr_cell['value'] ) ); ?></span>
				<?php else : ?>
					<a data-model href="<?php echo esc_url( afoideli_url( $afoideli_tpr_cell['path'] ) ); ?>" data-fins="<?php echo esc_attr( $afoideli_tpr_cell['fins'] ); ?>"><?php echo esc_html( afoideli_family_nbsp( $afoideli_tpr_cell['value'] ) ); ?></a>
				<?php endif; ?>
			<?php endforeach; ?>
		<?php endif; ?>
				</dd></div>
	<?php endif; ?>
			</dl>
<?php endif; ?>

<?php if ( array() !== $afoideli_tpr_fin ) : ?>
			<div class="tp-line tp-finish">
				<p class="type-brand-label" id="finish"><?php echo esc_html( $afoideli_tpr_l['finish'] ); ?></p>
	<?php if ( $afoideli_tpr_compare ) : ?>
				<button type="button" class="tp-compare ad-btn ad-btn--secondary" aria-haspopup="dialog" hidden><?php echo esc_html( $afoideli_tpr_l['compare'] ); ?></button>
	<?php endif; ?>
			</div>
			<fieldset class="tp-palette" aria-labelledby="finish">
	<?php
	foreach ( $afoideli_tpr_fin as $afoideli_tpr_i => $afoideli_tpr_finish ) :
		$afoideli_tpr_photo = $afoideli_tpr_finish['photo'];
		?>
				<label class="tp-choice">
					<input type="radio" name="fin" value="<?php echo esc_attr( $afoideli_tpr_finish['id'] ); ?>" data-code="<?php echo esc_attr( $afoideli_tpr_finish['code'] ); ?>" data-swatch="<?php echo esc_url( $afoideli_tpr_finish['swatch'] ); ?>"<?php echo null !== $afoideli_tpr_photo ? ' data-photo="' . esc_url( $afoideli_tpr_photo['url'] ) . '" data-width="' . esc_attr( (string) $afoideli_tpr_photo['width'] ) . '" data-height="' . esc_attr( (string) $afoideli_tpr_photo['height'] ) . '" data-alt="' . esc_attr( $afoideli_tpr_photo['alt'] ) . '"' . afoideli_family_srcset_data( 'photo-srcset', $afoideli_tpr_photo['url'], $afoideli_tpr_photo['width'] ) : ''; ?><?php echo null !== $afoideli_tpr_chosen && $afoideli_tpr_chosen['id'] === $afoideli_tpr_finish['id'] ? ' checked' : ''; ?><?php echo 'unavailable' === $afoideli_tpr_finish['status'] ? ' disabled' : ''; ?> hidden>
					<span class="tp-disc<?php echo '' === $afoideli_tpr_finish['swatch'] ? ' ad-media--empty' : ''; ?>"><?php echo '' !== $afoideli_tpr_finish['swatch'] ? '<img src="' . esc_url( $afoideli_tpr_finish['swatch'] ) . '"' . afoideli_family_srcset_attrs( $afoideli_tpr_finish['swatch'], 0, $afoideli_tpr_sizes['disc'] ) . ' width="300" height="300" alt="" decoding="async" loading="lazy">' : '<span class="ad-sr">' . esc_html( $afoideli_tpr_l['pending'] ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped parts. ?></span>
					<span class="tp-description type-body-sm tp-named"><span class="tp-name"><?php echo esc_html( $afoideli_tpr_finish['name'] ); ?></span> <span class="tp-ref"><?php echo esc_html( '' !== $afoideli_tpr_finish['code'] ? $afoideli_tpr_finish['code'] : $afoideli_tpr_m['ref'] ); ?></span></span>
				</label>
	<?php endforeach; ?>
			</fieldset>
			<div class="tp-alert type-body-sm" role="status"<?php echo '' === $afoideli_tpr_m['notice'] ? ' hidden' : ''; ?>><?php echo $afoideli_tpr_icons['alert']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span data-pattern="<?php echo esc_attr( $afoideli_tpr_l['not_found'] ); ?>"><?php echo esc_html( $afoideli_tpr_m['notice'] ); ?></span></div>
<?php endif; ?>

			<div class="tp-order" aria-live="polite" aria-atomic="true">
<?php if ( null !== $afoideli_tpr_parts['built'] && count( $afoideli_tpr_fin ) > 1 ) : ?>
				<noscript><p><?php echo esc_html( sprintf( $afoideli_tpr_l['per_finish'], $afoideli_tpr_m['code_of'] ) ); ?></p></noscript>
<?php endif; ?>
				<dl class="tp-pair<?php echo null === $afoideli_tpr_parts['built'] ? ' tp-pair--one' : ''; ?>">
					<div class="tp-outer"><dt class="type-brand-label"><?php echo esc_html( $afoideli_tpr_m['code_of'] ); ?></dt><dd class="type-h3"><?php echo esc_html( $afoideli_tpr_code ); ?></dd></div>
<?php if ( null !== $afoideli_tpr_parts['built'] ) : ?>
					<div class="tp-built"><dt class="type-brand-label"><?php echo esc_html( $afoideli_tpr_parts['built']['label'] ); ?></dt><dd class="type-h3"><?php echo esc_html( $afoideli_tpr_parts['built']['code'] ); ?></dd></div>
<?php endif; ?>
				</dl>
<?php foreach ( $afoideli_tpr_m['separate'] as $afoideli_tpr_part ) : ?>
				<p class="type-body-sm tp-separate"><?php echo esc_html( $afoideli_tpr_part ); ?></p>
<?php endforeach; ?>
			</div>
			<div class="tp-line tp-actions">
				<a class="ad-btn ad-btn--primary tp-ask" href="#enquiry"><?php echo esc_html( $afoideli_tpr_l['enquire'] ); ?></a>
				<button type="button" class="ad-btn ad-btn--secondary tp-save" aria-pressed="false" data-afd="SaveToggle" data-afd-i="0" hidden>
					<span class="tp-add"><?php echo esc_html( $afoideli_tpr_l['save'] ); ?></span><span class="tp-added"><?php echo esc_html( $afoideli_tpr_l['saved'] ); ?></span>
				</button>
			</div>
		</div>
	</div>

<?php if ( $afoideli_tpr_m['specs'] || array() !== $afoideli_tpr_files || null !== $afoideli_tpr_table ) : ?>
	<div class="tp-info">
	<?php
	if ( $afoideli_tpr_m['specs'] ) :
		$afoideli_tpr_tech = $afoideli_tpr_m['technical'];
		?>
		<details class="catalogue-fold tp-specs">
			<summary><h2 class="type-h3"><?php echo esc_html( $afoideli_tpr_l['specs'] ); ?></h2></summary>
			<div id="specs">
		<?php if ( '' !== $afoideli_tpr_m['note'] ) : ?>
			<p class="tp-summary type-body"><?php echo esc_html( afoideli_family_nbsp( $afoideli_tpr_m['note'] ) ); ?></p>
		<?php endif; ?>
		<?php if ( array() !== $afoideli_tpr_m['facts'] ) : ?>
			<dl class="tp-facts type-body">
			<?php foreach ( $afoideli_tpr_m['facts'] as $afoideli_tpr_fact ) : ?>
				<div><dt><?php echo esc_html( $afoideli_tpr_fact['label'] ); ?></dt><dd><?php echo esc_html( afoideli_family_nbsp( $afoideli_tpr_fact['value'] ) ); ?></dd></div>
			<?php endforeach; ?>
			</dl>
		<?php endif; ?>
		<?php if ( array() !== $afoideli_tpr_m['features'] ) : ?>
			<ul class="tp-features type-body">
			<?php foreach ( $afoideli_tpr_m['features'] as $afoideli_tpr_feature ) : ?>
				<li><?php echo esc_html( afoideli_family_nbsp( $afoideli_tpr_feature ) ); ?></li>
			<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php
		if ( null !== $afoideli_tpr_tech ) :
			$afoideli_tpr_cols = array_values( (array) ( $afoideli_tpr_tech['columns'] ?? array() ) );
			?>
			<div class="tp-flow" tabindex="0" role="region" aria-labelledby="flow-title">
				<table class="ad-table">
					<caption id="flow-title" class="type-brand-label"><?php echo esc_html( $afoideli_tpr_l['flow'] ); ?></caption>
					<thead><tr><td></td><?php foreach ( $afoideli_tpr_cols as $afoideli_tpr_col ) : ?><th scope="col"><?php echo esc_html( afoideli_family_nbsp( afoideli_family_text( $afoideli_tpr_col, $afoideli_tpr_lang ) ) ); ?></th><?php endforeach; ?></tr></thead>
					<tbody>
			<?php
			foreach ( (array) $afoideli_tpr_tech['rows'] as $afoideli_tpr_row ) :
				if ( ! is_array( $afoideli_tpr_row ) ) {
					continue;
				}
				$afoideli_tpr_values = array_values( (array) ( $afoideli_tpr_row['values'] ?? array() ) );
				?>
						<tr><th scope="row"><?php echo esc_html( afoideli_family_text( $afoideli_tpr_row['label'] ?? '', $afoideli_tpr_lang ) ); ?></th><?php foreach ( $afoideli_tpr_cols as $afoideli_tpr_i => $afoideli_tpr_col ) : ?><td><?php echo esc_html( afoideli_family_nbsp( afoideli_family_text( $afoideli_tpr_values[ $afoideli_tpr_i ] ?? '', $afoideli_tpr_lang ) ) ); ?></td><?php endforeach; ?></tr>
			<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
<?php foreach ( $afoideli_tpr_m['extras'] as $afoideli_tpr_extra ) : ?>
				<div class="tp-extras type-body-sm">
	<?php if ( '' !== $afoideli_tpr_extra['label'] ) : ?>
					<p class="tp-separate"><?php echo esc_html( $afoideli_tpr_extra['label'] ); ?></p>
	<?php endif; ?>
					<ul>
	<?php foreach ( $afoideli_tpr_extra['items'] as $afoideli_tpr_item ) : ?>
						<li><span><?php echo esc_html( $afoideli_tpr_item['name'] ); ?></span><?php echo '' !== $afoideli_tpr_item['code'] && $afoideli_tpr_item['code'] !== $afoideli_tpr_item['name'] ? ' <span class="tp-ref">' . esc_html( $afoideli_tpr_item['code'] ) . '</span>' : ''; ?></li>
	<?php endforeach; ?>
					</ul>
				</div>
<?php endforeach; ?>
			</div>
		</details>
	<?php endif; ?>
	<?php if ( array() !== $afoideli_tpr_files ) : ?>
		<details class="catalogue-fold tp-drawings">
			<summary><h2 id="files-heading" class="type-h3"><?php echo esc_html( $afoideli_tpr_l['files'] ); ?></h2></summary>
			<div id="files">
			<fieldset class="tp-files" aria-labelledby="files-heading">
				<ul>
		<?php foreach ( $afoideli_tpr_files as $afoideli_tpr_i => $afoideli_tpr_file ) : ?>
					<li>
			<?php if ( '' !== $afoideli_tpr_file['url'] ) : ?>
						<span class="tp-direct"><span class="tp-file-name"><?php echo esc_html( $afoideli_tpr_file['label'] ); ?></span><a class="ad-link" href="<?php echo esc_url( $afoideli_tpr_file['url'] ); ?>" aria-label="<?php echo esc_attr( trim( $afoideli_tpr_l['download'] . ' ' . $afoideli_tpr_file['type'] ) . ': ' . $afoideli_tpr_file['label'] ); ?>"><?php echo esc_html( trim( $afoideli_tpr_l['download'] . ' ' . $afoideli_tpr_file['type'] ) ); ?></a></span>
			<?php else : ?>
						<label><input type="checkbox" name="file" value="<?php echo esc_attr( $afoideli_tpr_file['key'] ); ?>" hidden><span class="tp-file-name"><?php echo esc_html( $afoideli_tpr_file['label'] ); ?></span><span class="type-caption"><?php echo esc_html( $afoideli_tpr_file['type'] ); ?></span></label>
			<?php endif; ?>
					</li>
		<?php endforeach; ?>
				</ul>
			</fieldset>
		<?php if ( array() !== $afoideli_tpr_ask ) : ?>
			<div class="tp-line tp-send">
				<a class="ad-btn tp-files-ask" href="#enquiry"><span><?php echo esc_html( $afoideli_tpr_l['ask_all'] ); ?></span><span hidden><?php echo esc_html( $afoideli_tpr_l['ask_some'] ); ?></span></a>
			</div>
		<?php endif; ?>
			</div>
		</details>
	<?php endif; ?>
	<?php if ( null !== $afoideli_tpr_table ) : ?>
		<details class="catalogue-fold tp-versions">
			<summary><h2 class="type-h3"><?php echo esc_html( $afoideli_tpr_l['versions'] ); ?></h2></summary>
			<div id="models" class="tp-chart" role="region" tabindex="0" aria-label="<?php echo esc_attr( $afoideli_tpr_l['versions'] ); ?>">
				<table class="ad-table">
					<thead><tr><td></td><th colspan="<?php echo esc_attr( (string) count( $afoideli_tpr_table['columns'] ) ); ?>" scope="colgroup"><?php echo esc_html( $afoideli_tpr_table['label'] ); ?></th></tr></thead>
					<tbody>
		<?php foreach ( $afoideli_tpr_table['rows'] as $afoideli_tpr_row ) : ?>
						<tr>
							<th scope="row"><span class="tp-shape"><span<?php echo null === $afoideli_tpr_row['picture'] ? ' class="ad-media--empty"' : ''; ?>><?php echo null !== $afoideli_tpr_row['picture'] ? $afoideli_tpr_img( $afoideli_tpr_row['picture'], ' loading="lazy"', '', $afoideli_tpr_sizes['shape'] ) : $afoideli_tpr_empty(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><?php echo esc_html( '' !== $afoideli_tpr_row['label'] ? $afoideli_tpr_row['label'] : $afoideli_tpr_m['type'] ); ?></span></th>
			<?php
			foreach ( $afoideli_tpr_table['columns'] as $afoideli_tpr_key => $afoideli_tpr_col ) :
				$afoideli_tpr_cell = $afoideli_tpr_row['cells'][ $afoideli_tpr_key ] ?? null;
				?>
							<td><?php
							if ( null === $afoideli_tpr_cell ) {
								echo '';
							} elseif ( $afoideli_tpr_cell['current'] ) {
								echo '<span aria-current="page">' . esc_html( afoideli_family_nbsp( $afoideli_tpr_cell['value'] ) ) . '</span>';
							} else {
								echo '<a class="ad-link" data-model href="' . esc_url( afoideli_url( $afoideli_tpr_cell['path'] ) ) . '" data-fins="' . esc_attr( $afoideli_tpr_cell['fins'] ) . '" aria-label="' . esc_attr( ( '' !== $afoideli_tpr_row['label'] ? $afoideli_tpr_row['label'] . ', ' : '' ) . $afoideli_tpr_cell['value'] ) . '">' . esc_html( afoideli_family_nbsp( $afoideli_tpr_cell['value'] ) ) . '</a>';
							}
							?></td>
			<?php endforeach; ?>
						</tr>
		<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</details>
	<?php endif; ?>
	</div>
<?php endif; ?>

<?php echo afoideli_browse_html( $afoideli_tpr_m['related'], $afoideli_tpr_lang ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
<?php echo afoideli_look_room_html( $afoideli_tpr_m['closing'], $afoideli_tpr_lang ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>

<?php if ( null !== $afoideli_tpr_pic || null !== $afoideli_tpr_general || array() !== array_filter( array_column( $afoideli_tpr_fin, 'photo' ) ) ) : ?>
	<dialog class="tp-lightbox" aria-label="<?php echo esc_attr( $afoideli_tpr_l['enlarge'] ); ?>" aria-modal="true">
		<button type="button" class="tp-close" aria-label="<?php echo esc_attr( $afoideli_tpr_l['close'] ); ?>" autofocus><?php echo $afoideli_tpr_icons['close']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		<div class="tp-zoomed"><span class="tp-product"></span></div>
		<p class="tp-shown"<?php echo $afoideli_tpr_other ? '' : ' hidden'; ?>><?php echo esc_html( $afoideli_tpr_l['other_finish'] ); ?></p>
	</dialog>
<?php endif; ?>

<?php if ( $afoideli_tpr_compare ) : ?>
	<dialog class="tp-compare-box" aria-labelledby="compare-title" aria-modal="true">
		<div class="tp-line">
			<h2 class="type-h3" id="compare-title"><?php echo esc_html( $afoideli_tpr_l['compare_t'] ); ?></h2>
			<button type="button" class="tp-close" aria-label="<?php echo esc_attr( $afoideli_tpr_l['close'] ); ?>" autofocus><?php echo $afoideli_tpr_icons['close']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		</div>
		<div class="tp-samples">
	<?php foreach ( array( $afoideli_tpr_l['first'], $afoideli_tpr_l['second'] ) as $afoideli_tpr_side ) : ?>
			<div class="tp-sample">
				<div class="tp-field"><span class="tp-product"></span></div>
				<label>
					<span class="type-brand-label"><?php echo esc_html( $afoideli_tpr_side ); ?></span>
					<span class="tp-dropdown">
						<span class="tp-value" aria-hidden="true"></span><?php echo $afoideli_tpr_icons['chev']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<select>
		<?php foreach ( $afoideli_tpr_fin as $afoideli_tpr_finish ) : ?>
							<option value="<?php echo esc_attr( $afoideli_tpr_finish['id'] ); ?>"<?php echo 'unavailable' === $afoideli_tpr_finish['status'] ? ' disabled' : ''; ?>><?php echo esc_html( $afoideli_tpr_finish['name'] ); ?></option>
		<?php endforeach; ?>
						</select>
					</span>
				</label>
				<p class="tp-sample-code type-body" aria-live="polite"><span class="tp-swatch"></span><span></span></p>
				<button type="button" class="ad-btn tp-use"><?php echo esc_html( $afoideli_tpr_l['select'] ); ?> <span class="ad-sr"></span></button>
			</div>
	<?php endforeach; ?>
		</div>
	</dialog>
<?php endif; ?>
</div>
<?php
$afoideli_band = $afoideli_tpr_m['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
