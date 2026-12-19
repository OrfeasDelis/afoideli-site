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
	'enlarge' => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M11.5 3h5.5v5.5M17 3 9 11M9 5H3.5v11.5H15V11"></path></svg>',
	'close'   => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M4.5 4.5l11 11M15.5 4.5l-11 11"></path></svg>',
	'check'   => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M3.75 10.25 8 14.5l8.25-8.75"></path></svg>',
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

$afoideli_tpr_trail   = afoideli_word( $afoideli_tpr_lang, 'site.shell.breadcrumb', $afoideli_tpr_en ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' );
$afoideli_tpr_more    = afoideli_word( $afoideli_tpr_lang, 'site.shell.breadcrumbMore', $afoideli_tpr_en ? 'Show full path' : 'Εμφάνιση πλήρους διαδρομής' );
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
$afoideli_tpr_line    = $afoideli_tpr_m['siblings']['line'];
$afoideli_tpr_table   = $afoideli_tpr_m['siblings']['table'];
$afoideli_tpr_coll    = $afoideli_tpr_m['coll'];
$afoideli_tpr_files   = $afoideli_tpr_m['downloads'];
$afoideli_tpr_ask     = array_filter(
	$afoideli_tpr_files,
	static function ( $file ) {
		return '' === $file['url'];
	}
);
$afoideli_tpr_caption = null !== $afoideli_tpr_chosen && null !== $afoideli_tpr_pic
	? ( $afoideli_tpr_m['own'] ? sprintf( $afoideli_tpr_l['finish_of'], $afoideli_tpr_chosen['name'] ) : $afoideli_tpr_l['model_photo'] )
	: '';
$afoideli_tpr_general_attr = null !== $afoideli_tpr_general ? ' data-general="' . esc_url( $afoideli_tpr_general['url'] ) . '" data-general-width="' . esc_attr( (string) $afoideli_tpr_general['width'] ) . '" data-general-height="' . esc_attr( (string) $afoideli_tpr_general['height'] ) . '" data-general-alt="' . esc_attr( $afoideli_tpr_general['alt'] ) . '"' . afoideli_family_srcset_data( 'general-srcset', $afoideli_tpr_general['url'], $afoideli_tpr_general['width'] ) : '';
?><main id="main" class="site-main tp" data-afd="EnquirySiteProvider" data-afd-i="0">
<div class="tp-wrap shell" data-model-id="<?php echo esc_attr( $afoideli_tpr_m['id'] ); ?>" data-path="<?php echo esc_attr( $afoideli_tpr_m['path'] ); ?>" data-pending="<?php echo esc_attr( $afoideli_tpr_l['pending'] ); ?>" data-brand="<?php echo esc_attr( $afoideli_tpr_m['brand']['name'] ); ?>" data-title="<?php echo esc_attr( $afoideli_tpr_m['title'] ); ?>" data-chip="<?php echo esc_attr( $afoideli_tpr_m['chip'] ); ?>" data-name="<?php echo esc_attr( $afoideli_tpr_m['ref'] ); ?>" data-built="<?php echo esc_attr( $afoideli_tpr_built ); ?>" data-reach="<?php echo esc_attr( null !== $afoideli_tpr_reach ? $afoideli_tpr_reach['value'] : '' ); ?>" data-model-photo="<?php echo esc_attr( $afoideli_tpr_l['model_photo'] ); ?>" data-finish-of="<?php echo esc_attr( $afoideli_tpr_l['finish_of'] ); ?>"<?php echo $afoideli_tpr_general_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts. ?>>
	<div class="tp-way">
		<nav class="crumb" aria-label="<?php echo esc_attr( $afoideli_tpr_trail ); ?>"><ol><li class="crumb-more"><button type="button" class="hbtn" aria-label="<?php echo esc_attr( $afoideli_tpr_more ); ?>">…</button></li>
<?php
$afoideli_tpr_last = count( $afoideli_tpr_m['crumbs'] ) - 2;
foreach ( $afoideli_tpr_m['crumbs'] as $afoideli_tpr_i => $afoideli_tpr_crumb ) :
	if ( null === $afoideli_tpr_crumb['path'] ) :
		?>
<li aria-current="page"><span><?php echo esc_html( $afoideli_tpr_crumb['label'] ); ?></span></li>
		<?php
	else :
		?>
<li<?php echo $afoideli_tpr_i === $afoideli_tpr_last ? ' class="crumb-parent"' : ''; ?>><a href="<?php echo esc_url( afoideli_url( $afoideli_tpr_crumb['path'] ) ); ?>"><?php echo esc_html( $afoideli_tpr_crumb['label'] ); ?></a></li>
		<?php
	endif;
endforeach;
?>
</ol></nav>
<?php if ( array() !== $afoideli_tpr_m['jumps'] ) : ?>
		<div class="tp-jumps type-body-sm">
	<?php foreach ( $afoideli_tpr_m['jumps'] as $afoideli_tpr_jump ) : ?>
			<a class="ad-link" href="#<?php echo esc_attr( $afoideli_tpr_jump[0] ); ?>"><?php echo esc_html( $afoideli_tpr_jump[1] ); ?></a>
	<?php endforeach; ?>
		</div>
<?php endif; ?>
	</div>

	<div class="tp-sheet">
		<figure class="tp-studio">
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
			<figcaption class="type-caption">
				<span class="tp-shown"<?php echo '' === $afoideli_tpr_caption ? ' hidden' : ''; ?>><?php echo esc_html( $afoideli_tpr_caption ); ?></span>
<?php if ( null !== $afoideli_tpr_table ) : ?>
				<a class="ad-link" href="#models"><?php echo esc_html( $afoideli_tpr_l['other'] ); ?></a>
<?php endif; ?>
			</figcaption>
		</figure>

		<div class="tp-panel">
			<div class="tp-line">
				<div class="tp-brand type-brand-label"><a class="ad-link" href="<?php echo esc_url( afoideli_url( $afoideli_tpr_m['brand']['path'] ) ); ?>"><?php echo esc_html( $afoideli_tpr_m['brand']['name'] ); ?></a></div>
				<button type="button" class="ad-btn ad-btn--secondary tp-save" aria-pressed="false" data-afd="SaveToggle" data-afd-i="0" hidden>
					<span><?php echo esc_html( $afoideli_tpr_l['save'] ); ?></span><span class="tp-add"><?php echo esc_html( $afoideli_tpr_l['save_short'] ); ?></span><span class="tp-added"><?php echo esc_html( $afoideli_tpr_l['saved'] ); ?></span>
				</button>
			</div>
			<h1 class="type-h1"><?php echo esc_html( $afoideli_tpr_m['title'] ); ?>
<?php if ( '' !== $afoideli_tpr_m['type'] || '' !== $afoideli_tpr_m['arrange'] ) : ?>
				<span class="tp-type type-h3"><?php echo esc_html( implode( ' · ', array_filter( array( $afoideli_tpr_m['type'], $afoideli_tpr_m['arrange'] ), 'strlen' ) ) ); ?></span>
<?php endif; ?>
<?php if ( null !== $afoideli_tpr_reach ) : ?>
				<span class="ad-sr"> · <?php echo esc_html( afoideli_family_nbsp( $afoideli_tpr_reach['value'] ) ); ?></span>
<?php endif; ?>
			</h1>
<?php foreach ( $afoideli_tpr_m['measures'] as $afoideli_tpr_measure ) : ?>
			<p class="tp-dimension tp-line"><span class="type-brand-label"><?php echo esc_html( $afoideli_tpr_measure['label'] ); ?></span> <?php echo esc_html( afoideli_family_nbsp( $afoideli_tpr_measure['value'] ) ); ?></p>
<?php endforeach; ?>
<?php if ( null !== $afoideli_tpr_reach ) : ?>
			<div class="tp-reach tp-line">
				<span class="type-brand-label" id="projection"><?php echo esc_html( $afoideli_tpr_reach['label'] ); ?></span>
				<div aria-labelledby="projection" role="group">
	<?php if ( array() === $afoideli_tpr_line ) : ?>
					<span aria-current="page"><?php echo esc_html( afoideli_family_nbsp( $afoideli_tpr_reach['value'] ) ); ?></span>
	<?php else : ?>
		<?php foreach ( $afoideli_tpr_line as $afoideli_tpr_cell ) : ?>
			<?php if ( $afoideli_tpr_cell['current'] ) : ?>
					<span aria-current="page"><?php echo esc_html( afoideli_family_nbsp( $afoideli_tpr_cell['value'] ) ); ?></span>
			<?php else : ?>
					<a data-model class="ad-link" href="<?php echo esc_url( afoideli_url( $afoideli_tpr_cell['path'] ) ); ?>" data-fins="<?php echo esc_attr( $afoideli_tpr_cell['fins'] ); ?>"><?php echo esc_html( afoideli_family_nbsp( $afoideli_tpr_cell['value'] ) ); ?></a>
			<?php endif; ?>
		<?php endforeach; ?>
	<?php endif; ?>
				</div>
			</div>
<?php endif; ?>

<?php if ( array() !== $afoideli_tpr_fin ) : ?>
			<div class="tp-line tp-finish">
				<p><span class="type-brand-label" id="finish"><?php echo esc_html( $afoideli_tpr_l['finish'] ); ?></span> <span class="tp-picked" aria-live="polite" hidden><?php echo esc_html( null !== $afoideli_tpr_chosen ? $afoideli_tpr_chosen['name'] : '' ); ?></span></p>
	<?php if ( $afoideli_tpr_compare ) : ?>
				<button type="button" class="tp-compare ad-btn ad-btn--secondary" aria-haspopup="dialog" hidden><?php echo esc_html( $afoideli_tpr_l['compare'] ); ?></button>
	<?php endif; ?>
			</div>
			<fieldset class="tp-palette" aria-labelledby="finish">
	<?php
	foreach ( $afoideli_tpr_fin as $afoideli_tpr_i => $afoideli_tpr_finish ) :
		$afoideli_tpr_photo = $afoideli_tpr_finish['photo'];
		$afoideli_tpr_title = $afoideli_tpr_finish['name'] . ( '' !== $afoideli_tpr_finish['code'] ? ' · ' . $afoideli_tpr_finish['code'] : '' );
		?>
				<label class="tp-choice" title="<?php echo esc_attr( $afoideli_tpr_title ); ?>">
					<input type="radio" name="fin" value="<?php echo esc_attr( $afoideli_tpr_finish['id'] ); ?>" data-code="<?php echo esc_attr( $afoideli_tpr_finish['code'] ); ?>" data-swatch="<?php echo esc_url( $afoideli_tpr_finish['swatch'] ); ?>"<?php echo null !== $afoideli_tpr_photo ? ' data-photo="' . esc_url( $afoideli_tpr_photo['url'] ) . '" data-width="' . esc_attr( (string) $afoideli_tpr_photo['width'] ) . '" data-height="' . esc_attr( (string) $afoideli_tpr_photo['height'] ) . '" data-alt="' . esc_attr( $afoideli_tpr_photo['alt'] ) . '"' . afoideli_family_srcset_data( 'photo-srcset', $afoideli_tpr_photo['url'], $afoideli_tpr_photo['width'] ) : ''; ?><?php echo null !== $afoideli_tpr_chosen && $afoideli_tpr_chosen['id'] === $afoideli_tpr_finish['id'] ? ' checked' : ''; ?><?php echo 'unavailable' === $afoideli_tpr_finish['status'] ? ' disabled' : ''; ?> hidden>
					<span class="tp-disc<?php echo '' === $afoideli_tpr_finish['swatch'] ? ' ad-media--empty' : ''; ?>"><?php echo '' !== $afoideli_tpr_finish['swatch'] ? '<img src="' . esc_url( $afoideli_tpr_finish['swatch'] ) . '"' . afoideli_family_srcset_attrs( $afoideli_tpr_finish['swatch'], 0, $afoideli_tpr_sizes['disc'] ) . ' width="300" height="300" alt="" decoding="async" loading="lazy">' : '<span class="ad-sr">' . esc_html( $afoideli_tpr_l['pending'] ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped parts. ?></span>
					<span class="tp-description type-body-sm<?php echo '' === $afoideli_tpr_finish['swatch'] ? ' tp-named' : ''; ?>"><span class="tp-name"><?php echo esc_html( $afoideli_tpr_finish['name'] ); ?></span> <span class="tp-ref"><?php echo esc_html( '' !== $afoideli_tpr_finish['code'] ? $afoideli_tpr_finish['code'] : $afoideli_tpr_m['ref'] ); ?></span></span>
		<?php if ( '' !== $afoideli_tpr_finish['mark'] ) : ?>
					<span class="tp-key type-caption" aria-hidden="true"><?php echo esc_html( $afoideli_tpr_finish['mark'] ); ?></span>
		<?php endif; ?>
					<span class="tp-check"><?php echo $afoideli_tpr_icons['check']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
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
<?php if ( null !== $afoideli_tpr_parts['built'] && null !== $afoideli_tpr_parts['external'] ) : ?>
				<p class="type-body-sm"><?php echo esc_html( $afoideli_tpr_l['both'] ); ?></p>
<?php endif; ?>
<?php foreach ( $afoideli_tpr_m['separate'] as $afoideli_tpr_part ) : ?>
				<p class="type-body-sm tp-separate"><?php echo esc_html( $afoideli_tpr_part ); ?></p>
<?php endforeach; ?>
			</div>
			<div class="tp-line tp-actions">
				<a class="ad-btn ad-btn--primary tp-ask" href="#enquiry"><?php echo esc_html( $afoideli_tpr_l['enquire'] ); ?></a>
				<button type="button" class="ad-btn ad-btn--secondary tp-copy" hidden><?php echo esc_html( $afoideli_tpr_l['copy'] ); ?></button>
			</div>
			<div class="tp-copied type-body-sm" role="status" hidden><?php echo $afoideli_tpr_icons['check']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $afoideli_tpr_l['copied'] ); ?></div>
			<label class="tp-manual type-body-sm" hidden><?php echo esc_html( $afoideli_tpr_l['manual'] ); ?><textarea readonly rows="3"></textarea></label>
<?php if ( null !== $afoideli_tpr_m['designer'] ) : ?>
			<p class="tp-by type-body-sm"><?php echo esc_html( $afoideli_tpr_l['designer'] ); ?> <span><?php echo esc_html( $afoideli_tpr_m['designer']['value'] ); ?></span></p>
<?php endif; ?>
		</div>
	</div>

<?php if ( $afoideli_tpr_m['specs'] || array() !== $afoideli_tpr_files ) : ?>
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
			$afoideli_tpr_cols   = array_values( (array) ( $afoideli_tpr_tech['columns'] ?? array() ) );
			$afoideli_tpr_source = afoideli_family_text( $afoideli_tpr_tech['source'] ?? '', $afoideli_tpr_lang );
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
			<?php if ( '' !== $afoideli_tpr_source ) : ?>
			<p class="tp-source type-caption"><?php echo esc_html( $afoideli_tpr_l['source'] . ' · ' . $afoideli_tpr_source ); ?></p>
			<?php endif; ?>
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
			<summary><h2 id="files-heading" class="type-h3"><?php echo esc_html( $afoideli_tpr_l['files'] ); ?> <span class="type-body-sm">(<?php echo esc_html( (string) count( $afoideli_tpr_files ) ); ?>)</span></h2></summary>
			<div id="files">
			<fieldset class="tp-files" aria-labelledby="files-heading">
				<ul>
		<?php foreach ( $afoideli_tpr_files as $afoideli_tpr_i => $afoideli_tpr_file ) : ?>
					<li>
			<?php if ( '' !== $afoideli_tpr_file['url'] ) : ?>
						<span class="tp-direct"><span class="tp-file-name"><?php echo esc_html( $afoideli_tpr_file['label'] ); ?></span><span class="type-caption"><?php echo esc_html( $afoideli_tpr_file['type'] ); ?></span><a class="ad-link" href="<?php echo esc_url( $afoideli_tpr_file['url'] ); ?>"><?php echo esc_html( $afoideli_tpr_l['download'] ); ?><span class="ad-sr"> · <?php echo esc_html( $afoideli_tpr_file['label'] ); ?></span></a></span>
			<?php else : ?>
						<label><input type="checkbox" name="file" value="<?php echo esc_attr( $afoideli_tpr_file['key'] ); ?>" hidden><span class="tp-file-name"><?php echo esc_html( $afoideli_tpr_file['label'] ); ?></span><span class="type-caption"><?php echo esc_html( $afoideli_tpr_file['type'] ); ?></span></label>
			<?php endif; ?>
					</li>
		<?php endforeach; ?>
				</ul>
			</fieldset>
		<?php if ( array() !== $afoideli_tpr_ask ) : ?>
			<div class="tp-line tp-send">
				<a class="ad-btn tp-files-ask" href="#enquiry"><span><?php echo esc_html( $afoideli_tpr_l['ask_all'] ); ?></span><span hidden><?php echo esc_html( $afoideli_tpr_l['ask_some'] ); ?> (<span></span>)</span></a>
			<?php if ( count( $afoideli_tpr_ask ) > 1 ) : ?>
				<label class="tp-all type-body-sm" hidden><input type="checkbox"><?php echo esc_html( $afoideli_tpr_l['select_all'] ); ?></label>
			<?php endif; ?>
			</div>
		<?php endif; ?>
			</div>
		</details>
	<?php endif; ?>
	</div>
<?php endif; ?>

<?php if ( $afoideli_tpr_m['more'] ) : ?>
	<details class="catalogue-fold tp-versions">
		<summary><h2 class="type-h3"><?php echo esc_html( null !== $afoideli_tpr_table ? $afoideli_tpr_l['versions'] : sprintf( $afoideli_tpr_l['context'], $afoideli_tpr_coll['name'] ) ); ?></h2></summary>
	<div id="models" class="tp-models">
		<div class="tp-family">
	<?php if ( null !== $afoideli_tpr_table ) : ?>
			<div class="tp-chart" role="region" tabindex="0" aria-label="<?php echo esc_attr( sprintf( $afoideli_tpr_l['versions_by'], function_exists( 'mb_strtolower' ) ? mb_strtolower( $afoideli_tpr_table['label'] ) : strtolower( $afoideli_tpr_table['label'] ) ) ); ?>">
				<table class="ad-table">
					<thead><tr><th scope="col"><?php echo esc_html( implode( ' · ', array_filter( array( $afoideli_tpr_m['title'], $afoideli_tpr_m['type'] ), 'strlen' ) ) ); ?></th><th colspan="<?php echo esc_attr( (string) count( $afoideli_tpr_table['columns'] ) ); ?>" scope="colgroup"><?php echo esc_html( $afoideli_tpr_table['label'] ); ?></th></tr></thead>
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
								echo '<a class="ad-link" data-model href="' . esc_url( afoideli_url( $afoideli_tpr_cell['path'] ) ) . '" data-fins="' . esc_attr( $afoideli_tpr_cell['fins'] ) . '" aria-label="' . esc_attr( ( '' !== $afoideli_tpr_row['label'] ? $afoideli_tpr_row['label'] . ' · ' : '' ) . $afoideli_tpr_cell['value'] ) . '">' . esc_html( afoideli_family_nbsp( $afoideli_tpr_cell['value'] ) ) . '</a>';
							}
							?></td>
			<?php endforeach; ?>
						</tr>
		<?php endforeach; ?>
					</tbody>
				</table>
			</div>
	<?php endif; ?>
	<?php if ( null !== $afoideli_tpr_coll && null !== $afoideli_tpr_coll['path'] ) : ?>
			<a class="ad-btn tp-collection" href="<?php echo esc_url( afoideli_url( $afoideli_tpr_coll['path'] ) ); ?>"><?php echo esc_html( sprintf( $afoideli_tpr_l['collection'], $afoideli_tpr_coll['name'] ) ); ?></a>
	<?php endif; ?>
		</div>
	<?php if ( null !== $afoideli_tpr_coll && null !== $afoideli_tpr_coll['room'] ) : ?>
		<figure>
			<div class="tp-room"><?php echo $afoideli_tpr_img( $afoideli_tpr_coll['room'], ' loading="lazy"', null, $afoideli_tpr_sizes['room'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<?php if ( '' !== $afoideli_tpr_coll['caption'] ) : ?>
			<figcaption class="type-caption"><?php echo esc_html( $afoideli_tpr_coll['caption'] ); ?></figcaption>
		<?php endif; ?>
		</figure>
	<?php endif; ?>
	</div>
	</details>
<?php endif; ?>

<?php if ( null !== $afoideli_tpr_pic || null !== $afoideli_tpr_general || array() !== array_filter( array_column( $afoideli_tpr_fin, 'photo' ) ) ) : ?>
	<dialog class="tp-lightbox" aria-label="<?php echo esc_attr( $afoideli_tpr_l['enlarge'] ); ?>" aria-modal="true">
		<div class="tp-line">
			<p class="type-brand-label"><?php echo esc_html( implode( ' · ', array_filter( array( $afoideli_tpr_m['brand']['name'], $afoideli_tpr_m['title'] ), 'strlen' ) ) ); ?></p>
			<button type="button" class="tp-close" aria-label="<?php echo esc_attr( $afoideli_tpr_l['close'] ); ?>" autofocus><?php echo $afoideli_tpr_icons['close']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		</div>
		<div class="tp-zoomed"><span class="tp-product"></span></div>
		<p class="type-caption tp-shown"<?php echo '' === $afoideli_tpr_caption ? ' hidden' : ''; ?>><?php echo esc_html( $afoideli_tpr_caption ); ?></p>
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
		<?php if ( null !== $afoideli_tpr_parts['built'] ) : ?>
		<p class="tp-fixed type-body-sm"><?php echo esc_html( $afoideli_tpr_parts['built']['label'] . ' · ' . $afoideli_tpr_parts['built']['code'] ); ?></p>
		<?php endif; ?>
	</dialog>
<?php endif; ?>
</div>
<?php
$afoideli_band = $afoideli_tpr_m['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
