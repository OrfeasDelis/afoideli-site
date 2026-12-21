<?php
/**
 * The main element of a radiator collection's page (docs/design/pages/RADIATOR_COLLECTION.md), printed from its model
 * (afoideli_rc_model() in inc/radiator-collection.php). The structure and class names are those of the approved v2
 * proposal (docs/design/proposals/radiator-collection/, D-199); every text and number comes from the records, every
 * interface word from afoideli_rc_labels() or the site's messages. Without script the page is complete: every finish is
 * a native radio with its view in this HTML, one after another; every product is a plain link; every file a request.
 *
 * Expects $afoideli_rc, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_rc_m     = $afoideli_rc;
$afoideli_rc_l     = $afoideli_rc_m['labels'];
$afoideli_rc_lang  = $afoideli_rc_m['lang'];
$afoideli_rc_en    = 'en' === $afoideli_rc_lang;
$afoideli_rc_sizes = afoideli_rc_sizes();
$afoideli_rc_maker = $afoideli_rc_m['brand']['name'];

$afoideli_rc_icons = array(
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
 * @param array       $picture url, width, height, alt, position.
 * @param string      $sizes   The slot's sizes.
 * @param bool        $lazy    Lazy, or the page's first picture.
 * @param string|null $alt     Overrides the picture's alternative text when given.
 * @return string HTML.
 */
$afoideli_rc_img = static function ( $picture, $sizes, $lazy = true, $alt = null ) {
	$width    = (int) ( $picture['width'] ?? 0 );
	$position = (string) ( $picture['position'] ?? '' );
	return '<img src="' . esc_url( $picture['url'] ) . '"' . afoideli_family_srcset_attrs( $picture['url'], $width, $sizes, $lazy )
		. ( $width > 0 ? ' width="' . esc_attr( (string) $width ) . '" height="' . esc_attr( (string) (int) ( $picture['height'] ?? 0 ) ) . '"' : '' )
		. ' alt="' . esc_attr( null !== $alt ? $alt : (string) ( $picture['alt'] ?? '' ) ) . '" decoding="async"' . ( $lazy ? ' loading="lazy"' : ' fetchpriority="high"' )
		. ( '' !== $position ? ' style="object-position:' . esc_attr( $position ) . '"' : '' ) . '>';
};

/** The theme's frame for a picture the record lacks. */
$afoideli_rc_empty = '<span class="ad-media--empty"><span class="ad-media__msg">' . esc_html( $afoideli_rc_l['pending'] ) . '</span></span>';

/**
 * A request link: to the band with its item in the address (a plain link without script), its words for the script.
 *
 * @param string $query The item's query («col=ocean-blue»).
 * @param string $type  The band's type.
 * @param string $label The item's words in the band.
 * @param string $text  The link's words.
 * @param string $more  What a screen reader hears after them.
 * @return string HTML.
 */
$afoideli_rc_ask = static function ( $query, $type, $label, $text, $more ) use ( $afoideli_rc_m ) {
	return '<a class="s-link" href="' . esc_url( afoideli_url( $afoideli_rc_m['path'] . '?' . $query . '#enquiry' ) ) . '" data-action="enquire" data-type="' . esc_attr( $type ) . '" data-label="'
		. esc_attr( $label ) . '">' . esc_html( $text ) . '<span class="ad-sr"> · ' . esc_html( $more ) . '</span></a>';
};

/**
 * A product's link and its save toggle (shown by the script when the saved list works).
 *
 * @param array $item An item of the model.
 * @return string HTML.
 */
$afoideli_rc_link = static function ( $item ) use ( $afoideli_rc_l ) {
	return '<div class="rc-row"><a class="rc-link" href="' . esc_url( afoideli_url( $item['path'] ) ) . '">' . esc_html( $item['name'] ) . '</a>'
		. '<button type="button" class="s-link rc-save" aria-pressed="false" aria-label="' . esc_attr( $afoideli_rc_l['save'] . ' · ' . $item['name'] ) . '" data-afd="SaveToggle" data-afd-i="' . esc_attr( (string) $item['save'] ) . '" hidden><span>'
		. esc_html( $afoideli_rc_l['save_short'] ) . '</span></button></div>';
};

$afoideli_rc_gallery = $afoideli_rc_m['gallery'];
$afoideli_rc_many    = count( $afoideli_rc_gallery ) > 1;
$afoideli_rc_trail   = afoideli_word( $afoideli_rc_lang, 'site.shell.breadcrumb', $afoideli_rc_en ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' );
$afoideli_rc_counter = static function ( $index, $total ) use ( $afoideli_rc_l, $afoideli_rc_icons ) {
	return '<span class="s-counter"><button type="button" data-step="-1" aria-label="' . esc_attr( $afoideli_rc_l['prev'] ) . '">' . $afoideli_rc_icons['prev'] . '</button>'
		. '<span><span class="s-index">' . esc_html( (string) ( $index + 1 ) ) . '</span> / ' . esc_html( (string) $total ) . '</span>'
		. '<button type="button" data-step="1" aria-label="' . esc_attr( $afoideli_rc_l['next'] ) . '">' . $afoideli_rc_icons['next'] . '</button></span>';
};
$afoideli_rc_glazes = $afoideli_rc_m['glazes'];
$afoideli_rc_bodies = $afoideli_rc_m['bodies'];
$afoideli_rc_extras = $afoideli_rc_m['extras'];
$afoideli_rc_file   = static function ( $file ) use ( $afoideli_rc_m, $afoideli_rc_l, $afoideli_rc_ask, $afoideli_rc_lang ) {
	$type = '' !== $file['type'] ? ' (' . $file['type'] . ')' : '';
	if ( '' !== $file['url'] ) {
		return '<a class="s-link" href="' . esc_url( $file['url'] ) . '">' . esc_html( afoideli_word( $afoideli_rc_lang, 'ds.download', 'en' === $afoideli_rc_lang ? 'Download' : 'Λήψη' ) ) . '<span class="ad-sr"> · ' . esc_html( $file['label'] ) . '</span></a>';
	}
	return $afoideli_rc_ask( http_build_query( array( 'doc' => $file['key'] ), '', '&', PHP_QUERY_RFC3986 ), 'info', $afoideli_rc_m['name'] . ' · ' . $file['label'] . $type, 'PDF' === strtoupper( $file['type'] ) ? $afoideli_rc_l['request_pdf'] : $afoideli_rc_l['request'], $file['label'] );
};
?><main id="main" class="site-main rc" data-afd="EnquirySiteProvider" data-afd-i="0" data-id="<?php echo esc_attr( $afoideli_rc_m['id'] ); ?>" data-name="<?php echo esc_attr( $afoideli_rc_m['name'] ); ?>" data-brand="<?php echo esc_attr( $afoideli_rc_maker ); ?>" data-href="<?php echo esc_attr( preg_replace( '#^/en(?=/)#', '', $afoideli_rc_m['path'] ) ); ?>">
<div class="study">
	<div class="s-opening" data-pending="<?php echo esc_attr( $afoideli_rc_l['pending'] ); ?>">
		<nav class="s-crumb" aria-label="<?php echo esc_attr( $afoideli_rc_trail ); ?>">
<?php
foreach ( $afoideli_rc_m['crumbs'] as $afoideli_rc_crumb ) :
	if ( null === $afoideli_rc_crumb['path'] ) :
		?>
			<span aria-current="page"><?php echo esc_html( $afoideli_rc_crumb['label'] ); ?></span>
		<?php
	else :
		?>
			<a href="<?php echo esc_url( afoideli_url( $afoideli_rc_crumb['path'] ) ); ?>"><?php echo esc_html( $afoideli_rc_crumb['label'] ); ?></a><span aria-hidden="true">/</span>
		<?php
	endif;
endforeach;
?>
		</nav>
		<div class="s-hero">
			<div class="s-name">
				<a class="s-maker s-label" href="<?php echo esc_url( afoideli_url( $afoideli_rc_m['brand']['path'] ) ); ?>"><?php echo esc_html( $afoideli_rc_maker ); ?> <?php echo $afoideli_rc_icons['out']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></a>
				<h1 id="collection-title"><?php echo esc_html( $afoideli_rc_m['name'] ); ?></h1>
			</div>
			<div class="s-gallery" role="group" aria-label="<?php echo esc_attr( $afoideli_rc_l['gallery'] ); ?>">
<?php if ( array() === $afoideli_rc_gallery ) : ?>
				<figure><span class="s-view ad-media--empty"><span class="ad-media__msg"><?php echo esc_html( $afoideli_rc_l['pending'] ); ?></span></span></figure>
<?php endif; ?>
<?php foreach ( $afoideli_rc_gallery as $afoideli_rc_i => $afoideli_rc_photo ) : ?>
	<?php $afoideli_rc_line = implode( ' · ', array_filter( array( $afoideli_rc_photo['caption'], $afoideli_rc_photo['credit'] ), 'strlen' ) ); ?>
				<figure>
					<a class="s-view" href="<?php echo esc_url( $afoideli_rc_photo['url'] ); ?>" aria-haspopup="dialog" aria-label="<?php echo esc_attr( $afoideli_rc_l['enlarge'] . ( '' !== $afoideli_rc_photo['alt'] ? ' · ' . $afoideli_rc_photo['alt'] : '' ) ); ?>">
						<?php echo $afoideli_rc_img( $afoideli_rc_photo, $afoideli_rc_sizes['gallery'], 0 !== $afoideli_rc_i ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
						<span class="s-expand"><?php echo $afoideli_rc_icons['expand']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</a>
	<?php if ( $afoideli_rc_many || '' !== $afoideli_rc_line ) : ?>
					<figcaption class="s-caption"><span class="s-line"><?php echo esc_html( $afoideli_rc_line ); ?></span><?php echo $afoideli_rc_many ? $afoideli_rc_counter( $afoideli_rc_i, count( $afoideli_rc_gallery ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts. ?></figcaption>
	<?php endif; ?>
				</figure>
<?php endforeach; ?>
				<span class="s-live ad-sr" aria-live="polite"></span>
			</div>
			<div class="s-copy">
<?php if ( '' !== $afoideli_rc_m['summary'] ) : ?>
				<p class="s-description"><?php echo esc_html( afoideli_family_nbsp( $afoideli_rc_m['summary'] ) ); ?></p>
<?php endif; ?>
<?php if ( array() !== $afoideli_rc_m['lead'] ) : ?>
				<div class="s-facts"><?php foreach ( $afoideli_rc_m['lead'] as $afoideli_rc_fact ) : ?><span><?php echo esc_html( $afoideli_rc_fact ); ?></span><?php endforeach; ?></div>
<?php endif; ?>
<?php if ( array() !== $afoideli_rc_glazes ) : ?>
				<a class="s-jump" href="#range"><?php echo esc_html( $afoideli_rc_m['group'] ); ?> <?php echo $afoideli_rc_icons['down']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
<?php endif; ?>
			</div>
		</div>
	</div>
<?php if ( array() !== $afoideli_rc_gallery ) : ?>
	<dialog class="s-dialog s-full" id="s-full" aria-label="<?php echo esc_attr( $afoideli_rc_l['gallery'] ); ?>">
		<button type="button" class="s-close" aria-label="<?php echo esc_attr( $afoideli_rc_l['close'] ); ?>" data-close autofocus><?php echo $afoideli_rc_icons['close']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button><div class="s-plate"></div><div class="s-caption"><span class="s-line" aria-live="polite"></span><?php echo $afoideli_rc_many ? $afoideli_rc_counter( 0, count( $afoideli_rc_gallery ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts. ?></div>
	</dialog>
<?php endif; ?>
<?php if ( array() !== $afoideli_rc_glazes ) : ?>
	<section id="range" class="s-section tr-range" aria-labelledby="tr-glaze-heading" data-first="<?php echo esc_attr( $afoideli_rc_m['first'] ); ?>" data-collection="<?php echo esc_attr( $afoideli_rc_m['id'] ); ?>">
		<div class="tr-overview">
			<h2 id="tr-glaze-heading"><?php echo esc_html( $afoideli_rc_m['group'] ); ?></h2>
		</div>
		<div class="tr-scenes">
	<?php foreach ( $afoideli_rc_glazes as $afoideli_rc_g ) : ?>
			<figure class="tr-scene" id="tr-<?php echo esc_attr( $afoideli_rc_g['id'] ); ?>" data-glaze="<?php echo esc_attr( $afoideli_rc_g['id'] ); ?>">
				<div class="tr-window<?php echo null === $afoideli_rc_g['setting'] ? ' tr-window--sample' : ''; ?>">
		<?php
		if ( null !== $afoideli_rc_g['setting'] ) {
			echo $afoideli_rc_img( $afoideli_rc_g['setting'], $afoideli_rc_sizes['scene'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
		} elseif ( '' !== $afoideli_rc_g['swatch'] ) {
			echo $afoideli_rc_img( array( 'url' => $afoideli_rc_g['swatch'] ), $afoideli_rc_sizes['scene'], true, $afoideli_rc_maker . ' ' . $afoideli_rc_m['name'] . ' · ' . $afoideli_rc_g['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
		} else {
			echo $afoideli_rc_empty; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
		}
		?>
				</div>
				<figcaption><span class="tr-caption-name"><?php echo esc_html( $afoideli_rc_g['title'] ); ?></span><?php echo null === $afoideli_rc_g['setting'] && '' !== $afoideli_rc_g['swatch'] ? esc_html( $afoideli_rc_l['sample'] ) : esc_html( null !== $afoideli_rc_g['setting'] ? $afoideli_rc_g['setting']['credit'] : '' ); ?></figcaption>
				<div class="tr-actions">
					<?php echo $afoideli_rc_ask( 'col=' . rawurlencode( $afoideli_rc_g['id'] ), $afoideli_rc_m['request'], $afoideli_rc_m['name'] . ' · ' . $afoideli_rc_g['title'], $afoideli_rc_l['ask'], $afoideli_rc_g['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
		<?php if ( '' !== $afoideli_rc_g['swatch'] && '' !== $afoideli_rc_g['product'] ) : ?>
					<button type="button" class="s-link" data-action="board" data-product="<?php echo esc_attr( $afoideli_rc_g['product'] ); ?>" data-finish="<?php echo esc_attr( $afoideli_rc_g['id'] ); ?>" hidden><?php echo esc_html( $afoideli_rc_l['board'] ); ?><span class="ad-sr"> · <?php echo esc_html( $afoideli_rc_g['title'] ); ?></span></button>
		<?php endif; ?>
				</div>
		<?php if ( '' !== $afoideli_rc_g['swatch'] && '' !== $afoideli_rc_g['product'] ) : ?>
				<p class="tr-board-status" role="status" hidden></p>
		<?php endif; ?>
			</figure>
	<?php endforeach; ?>
		</div>
		<div class="tr-options">
			<div role="radiogroup" aria-labelledby="tr-glaze-heading" class="tr-palette">
	<?php foreach ( $afoideli_rc_glazes as $afoideli_rc_g ) : ?>
				<label class="tr-surface">
					<input type="radio" name="tr-glaze" value="<?php echo esc_attr( $afoideli_rc_g['id'] ); ?>"<?php echo $afoideli_rc_g['id'] === $afoideli_rc_m['first'] ? ' checked' : ''; ?>>
					<span class="tr-chip"><?php echo '' !== $afoideli_rc_g['swatch'] ? $afoideli_rc_img( array( 'url' => $afoideli_rc_g['swatch'] ), $afoideli_rc_sizes['chip'], true, '' ) : $afoideli_rc_empty; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></span>
					<span class="tr-name"><?php echo esc_html( $afoideli_rc_g['name'] ); ?></span>
		<?php if ( '' !== $afoideli_rc_g['code'] ) : ?>
					<span class="tr-code"><?php echo esc_html( $afoideli_rc_g['code'] ); ?></span>
		<?php endif; ?>
				</label>
	<?php endforeach; ?>
			</div>
		</div>
		<p class="tr-live ad-sr" aria-live="polite" aria-atomic="true"></p>
	</section>
<?php endif; ?>
<?php if ( array() !== $afoideli_rc_bodies ) : ?>
	<section class="s-section tr-models" id="models" aria-labelledby="tr-heading-models">
		<div class="tr-lead">
			<h2 id="tr-heading-models"><?php echo esc_html( $afoideli_rc_l['models'] ); ?></h2>
		</div>
		<div class="tr-pair<?php echo 1 === count( $afoideli_rc_bodies ) ? ' tr-pair--one' : ''; ?>">
	<?php foreach ( $afoideli_rc_bodies as $afoideli_rc_b ) : ?>
			<article>
				<figure><div class="tr-panel"><?php echo null !== $afoideli_rc_b['picture'] ? $afoideli_rc_img( $afoideli_rc_b['picture'], $afoideli_rc_sizes['body'] ) : $afoideli_rc_empty; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div></figure>
				<h3><?php echo esc_html( $afoideli_rc_b['name'] ); ?></h3>
		<?php if ( '' !== $afoideli_rc_b['note'] ) : ?>
				<p><?php echo esc_html( $afoideli_rc_b['note'] ); ?></p>
		<?php endif; ?>
		<?php if ( array() !== $afoideli_rc_b['facts'] ) : ?>
				<dl>
			<?php foreach ( $afoideli_rc_b['facts'] as $afoideli_rc_label => $afoideli_rc_value ) : ?>
					<div><dt><?php echo esc_html( (string) $afoideli_rc_label ); ?></dt><dd><?php echo esc_html( afoideli_family_nbsp( $afoideli_rc_value ) ); ?></dd></div>
			<?php endforeach; ?>
				</dl>
		<?php endif; ?>
		<?php
		foreach ( $afoideli_rc_b['products'] as $afoideli_rc_item ) {
			echo $afoideli_rc_link( $afoideli_rc_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
		}
		?>
			</article>
	<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>
<?php if ( array() !== $afoideli_rc_extras ) : ?>
	<section class="s-section tr-additions" id="extras" aria-labelledby="tr-extras">
		<h2 id="tr-extras"><?php echo esc_html( array() !== $afoideli_rc_bodies ? $afoideli_rc_l['extras'] : $afoideli_rc_l['products'] ); ?></h2>
		<div class="tr-extras-grid">
	<?php foreach ( $afoideli_rc_extras as $afoideli_rc_group ) : ?>
			<article class="tr-extra">
				<figure><div class="tr-extra-image"><?php echo null !== $afoideli_rc_group['picture'] ? $afoideli_rc_img( $afoideli_rc_group['picture'], $afoideli_rc_sizes['extra'] ) : $afoideli_rc_empty; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div></figure>
				<h3><?php echo esc_html( $afoideli_rc_group['type'] ); ?></h3>
				<div class="tr-items">
		<?php
		foreach ( $afoideli_rc_group['items'] as $afoideli_rc_item ) {
			echo $afoideli_rc_link( $afoideli_rc_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
		}
		?>
				</div>
			</article>
	<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>
<?php if ( array() !== $afoideli_rc_m['codes'] || array() !== $afoideli_rc_m['files'] ) : ?>
	<section class="s-section tr-technical" id="references" aria-labelledby="tr-technical-heading">
		<h2 id="tr-technical-heading"><?php echo esc_html( $afoideli_rc_l['refs'] ); ?></h2>
		<div>
	<?php if ( array() !== $afoideli_rc_m['codes'] ) : ?>
			<details class="tr-detail" open>
				<summary><?php echo esc_html( sprintf( $afoideli_rc_l['codes'], $afoideli_rc_maker ) ); ?></summary>
				<dl class="tr-patterns">
		<?php foreach ( $afoideli_rc_m['codes'] as $afoideli_rc_code ) : ?>
					<div><dt><?php echo esc_html( $afoideli_rc_code['name'] ); ?></dt><dd><?php echo esc_html( $afoideli_rc_code['code'] ); ?></dd></div>
		<?php endforeach; ?>
				</dl>
				<p><?php echo esc_html( sprintf( $afoideli_rc_l['codes_note'], $afoideli_rc_maker ) ); ?></p>
			</details>
	<?php endif; ?>
	<?php if ( array() !== $afoideli_rc_m['files'] ) : ?>
			<details class="tr-detail">
				<summary><?php echo esc_html( sprintf( $afoideli_rc_l['files'], $afoideli_rc_maker ) ); ?></summary>
		<?php foreach ( $afoideli_rc_m['files'] as $afoideli_rc_f ) : ?>
				<div class="tr-file"><span><?php echo esc_html( $afoideli_rc_f['label'] ); ?><?php echo '' !== $afoideli_rc_f['type'] ? '<small>' . esc_html( $afoideli_rc_f['type'] ) . '</small>' : ''; ?></span><?php echo $afoideli_rc_file( $afoideli_rc_f ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div>
		<?php endforeach; ?>
			</details>
	<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
</div>
<?php
$afoideli_band = $afoideli_rc_m['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
