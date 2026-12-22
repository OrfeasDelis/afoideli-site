<?php
/**
 * The main element of a sanitary product's page (inc/sanitary-product.php): the approved proposal's markup
 * (docs/design/proposals/sanitary-product/, #50) on the record. The trail; the maker, the save + and the heading; the
 * gallery, with the «Try finishes» preview where the record holds Afoi Deli's tracing; the facts; the palette, one for
 * a piece of one part, one for each part of a piece of several; the request and the files; the pieces that go with it;
 * the request band.
 *
 * Without script the page reads whole: every photograph and its words, every fact, every finish's name and round
 * sample with the opening one chosen, the files and the form. The script (assets/js/sanitary-product.js) adds the
 * gallery's steps and viewer, the finish's photograph, the address, the saved item, the copy and the request.
 *
 * Set by the caller: $afoideli_sanprod (afoideli_sanprod_model()). Reads no record.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_spm   = $afoideli_sanprod;
$afoideli_spl   = $afoideli_spm['labels'];
$afoideli_splng = $afoideli_spm['lang'];
$afoideli_spen  = 'en' === $afoideli_splng;
$afoideli_spsz  = afoideli_sanprod_sizes();
$afoideli_spic  = array(
	'enlarge' => '<svg class="ad-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true" focusable="false"><path d="M3 8V3h5m4 0h5v5M3 12v5h5m4 0h5v-5"></path></svg>',
	'prev'    => '<svg class="ad-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true" focusable="false"><path d="M17 10H3.5M8.5 5l-5 5 5 5"></path></svg>',
	'next'    => '<svg class="ad-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true" focusable="false"><path d="M3 10h13.5M11.5 5l5 5-5 5"></path></svg>',
	'close'   => '<svg class="ad-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true" focusable="false"><path d="M4 4l12 12M4 16 16 4"></path></svg>',
	'copy'    => '<svg class="ad-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true" focusable="false"><path d="M7 6h10v12H7zM4 14H3V2h10v1"></path></svg>',
	'reset'   => '<svg class="ad-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true" focusable="false"><path d="M3 9a7 7 0 1 1 1 5 M3 3v6h6"></path></svg>',
	'plus'    => '<svg class="ad-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true" focusable="false"><path d="M10 3.5v13M3.5 10h13"></path></svg>',
);
$afoideli_sptrail = afoideli_word( $afoideli_splng, 'site.shell.breadcrumb', $afoideli_spen ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' );
$afoideli_spmore  = afoideli_word( $afoideli_splng, 'site.shell.breadcrumbMore', $afoideli_spen ? 'Show full path' : 'Εμφάνιση πλήρους διαδρομής' );
$afoideli_spgal   = $afoideli_spm['gallery'];
$afoideli_spn     = count( $afoideli_spgal );
$afoideli_spcount = sprintf( '01 / %02d', max( 1, $afoideli_spn ) );
$afoideli_spsteps = static function () use ( $afoideli_spl, $afoideli_spic, $afoideli_spcount ) {
	?>
<div class="sp-steps"><button type="button" class="sp-icon" data-step="-1" aria-label="<?php echo esc_attr( $afoideli_spl['previous'] ); ?>"><?php echo $afoideli_spic['prev']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></button><span class="type-caption ad-tech" data-count><?php echo esc_html( $afoideli_spcount ); ?></span><button type="button" class="sp-icon" data-step="1" aria-label="<?php echo esc_attr( $afoideli_spl['next'] ); ?>"><?php echo $afoideli_spic['next']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></button></div>
	<?php
};
$afoideli_spsize = static function ( $picture ) {
	return $picture['width'] > 0 && $picture['height'] > 0 ? ' width="' . esc_attr( (string) $picture['width'] ) . '" height="' . esc_attr( (string) $picture['height'] ) . '"' : '';
};
$afoideli_sppos = static function ( $picture ) {
	return '' !== ( $picture['position'] ?? '' ) ? ' style="object-position:' . esc_attr( $picture['position'] ) . '"' : '';
};
// Each shot's finishes, as the script reads them: data-finish on a piece of one part, data-<part> on a piece of several.
$afoideli_spdata = static function ( $shot, $parted ) {
	$out = '';
	foreach ( $shot['shows'] as $afoideli_part => $afoideli_id ) {
		$out .= $parted ? ' data-' . esc_attr( (string) $afoideli_part ) . '="' . esc_attr( (string) $afoideli_id ) . '"' : ' data-finish="' . esc_attr( (string) $afoideli_id ) . '"';
	}
	if ( ! $parted && array() === $shot['shows'] ) {
		$out .= ' data-finish=""';
	}
	return $out;
};
$afoideli_spsave = 0;
$afoideli_spclass = 'site-main fb-product sp' . ( $afoideli_spm['parted'] ? ' sp-vanity' : '' );
?><main id="main" class="<?php echo esc_attr( $afoideli_spclass ); ?>" data-afd="EnquirySiteProvider" data-afd-i="0" data-id="<?php echo esc_attr( $afoideli_spm['id'] ); ?>" data-name="<?php echo esc_attr( $afoideli_spm['title'] ); ?>" data-brand="<?php echo esc_attr( $afoideli_spm['brand']['name'] ); ?>" data-href="<?php echo esc_attr( $afoideli_spm['path'] ); ?>" data-image="<?php echo esc_url( null !== $afoideli_spm['picture'] ? $afoideli_spm['picture']['url'] : '' ); ?>"><div class="shell sp-trail"><nav class="crumb" aria-label="<?php echo esc_attr( $afoideli_sptrail ); ?>"><ol><li class="crumb-more"><button type="button" class="hbtn" aria-label="<?php echo esc_attr( $afoideli_spmore ); ?>">…</button></li>
<?php
$afoideli_splast = count( $afoideli_spm['crumbs'] ) - 2;
foreach ( $afoideli_spm['crumbs'] as $afoideli_spi => $afoideli_spcrumb ) :
	if ( null === $afoideli_spcrumb['path'] ) :
		?>
<li aria-current="page"><span><?php echo esc_html( $afoideli_spcrumb['label'] ); ?></span></li>
		<?php
	else :
		?>
<li<?php echo $afoideli_spi === $afoideli_splast ? ' class="crumb-parent"' : ''; ?>><a href="<?php echo esc_url( afoideli_url( $afoideli_spcrumb['path'] ) ); ?>"><?php echo esc_html( $afoideli_spcrumb['label'] ); ?></a></li>
		<?php
	endif;
endforeach;
?>
</ol></nav></div>
<div class="shell sp-sheet" data-pending="<?php echo esc_attr( $afoideli_spl['pending'] ); ?>">
	<div class="sp-head">
		<div class="sp-line">
			<a href="<?php echo esc_url( afoideli_url( $afoideli_spm['brand']['path'] ) ); ?>" class="sp-brand type-brand-label"><?php echo esc_html( $afoideli_spm['brand']['name'] ); ?></a>
			<button type="button" class="sp-save site-savebtn type-label" aria-pressed="false" aria-label="<?php echo esc_attr( $afoideli_spl['save'] . ' · ' . $afoideli_spm['title'] ); ?>" data-afd="SaveToggle" data-afd-i="<?php echo esc_attr( (string) $afoideli_spsave++ ); ?>" hidden><span class="sp-save-word" aria-hidden="true"><span><?php echo esc_html( $afoideli_spl['save'] ); ?></span><span><?php echo esc_html( $afoideli_spl['saved'] ); ?></span></span><?php echo $afoideli_spic['plus']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></button>
		</div>
		<h1 id="model-title" class="type-h1<?php echo esc_attr( afoideli_look_name( $afoideli_spm['lead'] ) ); ?>"><?php echo esc_html( $afoideli_spm['lead'] ); ?><?php if ( '' !== $afoideli_spm['type'] && $afoideli_spm['type'] !== $afoideli_spm['lead'] ) : ?> <span><?php echo esc_html( $afoideli_spm['type'] ); ?></span><?php endif; ?></h1>
	</div>
	<figure class="sp-gallery" aria-label="<?php echo esc_attr( $afoideli_spl['photos'] ); ?>" data-reference="<?php echo esc_attr( (string) $afoideli_spm['reference'] ); ?>">
<?php if ( null !== $afoideli_spm['preview'] ) : ?>
		<div class="sp-views sp-line" hidden>
			<button type="button" class="type-nav" data-view="photo" aria-pressed="true"><?php echo esc_html( $afoideli_spl['photos'] ); ?> <span class="type-caption">(<?php echo esc_html( (string) $afoideli_spn ); ?>)</span></button>
			<button type="button" class="type-nav" data-view="fit" aria-pressed="false"><?php echo esc_html( $afoideli_spl['try'] ); ?></button>
		</div>
		<div class="sp-fit" hidden>
			<div class="sp-fit-bar sp-line">
				<span class="type-brand-label"><?php echo esc_html( $afoideli_spl['illustrative'] ); ?></span>
				<button type="button" class="sp-reset type-label"><?php echo $afoideli_spic['reset']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?> <?php echo esc_html( $afoideli_spl['reset'] ); ?></button>
			</div>
			<div class="sp-elevation" aria-hidden="true" style="aspect-ratio:<?php echo esc_attr( $afoideli_spm['preview']['image']['width'] > 0 && $afoideli_spm['preview']['image']['height'] > 0 ? $afoideli_spm['preview']['image']['width'] . ' / ' . $afoideli_spm['preview']['image']['height'] : '4 / 3' ); ?>">
				<img src="<?php echo esc_url( $afoideli_spm['preview']['image']['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_spm['preview']['image']['url'], $afoideli_spm['preview']['image']['width'], $afoideli_spsz['shot'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?><?php echo $afoideli_spsize( $afoideli_spm['preview']['image'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> alt="" loading="lazy" decoding="async">
	<?php foreach ( $afoideli_spm['preview']['layers'] as $afoideli_splayer ) : ?>
				<div class="sp-mask<?php echo $afoideli_splayer['shade'] ? ' sp-shaded' : ''; ?>" data-layer="<?php echo esc_attr( $afoideli_splayer['part'] ); ?>" style="<?php echo esc_attr( $afoideli_splayer['style'] ); ?>"<?php echo array() !== $afoideli_splayer['panels'] ? ' data-panels="' . esc_attr( (string) wp_json_encode( $afoideli_splayer['panels'] ) ) . '"' : ''; ?>></div>
	<?php endforeach; ?>
			</div>
			<dl class="sp-pair" aria-live="polite" aria-atomic="true">
	<?php foreach ( $afoideli_spm['palettes'] as $afoideli_sppal ) : ?>
				<div><dt class="type-brand-label"><?php echo esc_html( $afoideli_sppal['title'] ); ?></dt><dd class="type-product-name" data-value="<?php echo esc_attr( $afoideli_sppal['part'] ); ?>"></dd></div>
	<?php endforeach; ?>
			</dl>
		</div>
<?php endif; ?>
		<div class="sp-track">
<?php foreach ( $afoideli_spgal as $afoideli_spi => $afoideli_spshot ) : ?>
	<?php $afoideli_splook = afoideli_look_stage( $afoideli_spshot ); ?>
			<a class="sp-shot<?php echo $afoideli_spshot['studio'] ? ' sp-studio' : ''; ?><?php echo esc_attr( $afoideli_splook['class'] ); ?>" style="<?php echo esc_attr( $afoideli_splook['style'] ); ?>" href="<?php echo esc_url( $afoideli_spshot['url'] ); ?>"<?php echo $afoideli_spdata( $afoideli_spshot, $afoideli_spm['parted'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> data-subject="<?php echo esc_attr( $afoideli_spshot['subject'] ); ?>" aria-label="<?php echo esc_attr( $afoideli_spl['enlarge'] . ' · ' . $afoideli_spshot['subject'] ); ?>"><img src="<?php echo esc_url( $afoideli_spshot['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_spshot['url'], $afoideli_spshot['width'], $afoideli_spsz['shot'], 0 !== $afoideli_spi ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?><?php echo $afoideli_spsize( $afoideli_spshot ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> alt="<?php echo esc_attr( $afoideli_spshot['alt'] ); ?>"<?php echo $afoideli_sppos( $afoideli_spshot ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?><?php echo 0 === $afoideli_spi ? ' fetchpriority="high"' : ' loading="lazy" decoding="async"'; ?>><?php if ( $afoideli_spshot['studio'] ) : ?><span class="sp-proof" hidden><span class="sp-sample"></span><span class="type-body-sm" data-sample></span> <span class="type-caption"><?php echo esc_html( $afoideli_spl['reference'] ); ?></span></span><?php endif; ?><span class="sp-zoom"><?php echo $afoideli_spic['enlarge']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></span></a>
<?php endforeach; ?>
		</div>
		<figcaption>
			<div class="sp-gallery-bar" hidden>
				<div class="sp-thumbs">
<?php foreach ( $afoideli_spgal as $afoideli_spi => $afoideli_spshot ) : ?>
					<button type="button" class="sp-thumb" aria-current="<?php echo 0 === $afoideli_spi ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( $afoideli_spshot['subject'] ); ?>"><img src="<?php echo esc_url( $afoideli_spshot['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_spshot['url'], $afoideli_spshot['width'], $afoideli_spsz['thumb'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?><?php echo $afoideli_spsize( $afoideli_spshot ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> alt="" loading="lazy" decoding="async"></button>
<?php endforeach; ?>
				</div>
<?php $afoideli_spsteps(); ?>
			</div>
			<p class="type-caption" role="status" hidden data-caption data-fallback="<?php echo esc_attr( $afoideli_spl['reference'] ); ?>"><?php echo esc_html( array() !== $afoideli_spgal ? $afoideli_spgal[0]['subject'] : '' ); ?></p>
		</figcaption>
		<dialog class="sp-dialog" aria-label="<?php echo esc_attr( $afoideli_spl['photos'] ); ?>" aria-modal="true">
			<div class="sp-line">
				<span class="type-body-sm" data-subject-name aria-live="polite"></span>
				<button type="button" data-close class="sp-icon" aria-label="<?php echo esc_attr( $afoideli_spl['close'] ); ?>" autofocus><?php echo $afoideli_spic['close']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></button>
			</div>
			<div class="sp-full"></div>
<?php $afoideli_spsteps(); ?>
		</dialog>
	</figure>
<?php if ( $afoideli_spm['parted'] ) : ?>
	<div class="sp-finish-links type-caption">
	<?php foreach ( $afoideli_spm['palettes'] as $afoideli_spp => $afoideli_sppal ) : ?>
		<a href="#part-<?php echo esc_attr( $afoideli_sppal['part'] ); ?>">
			<span class="sp-sample" data-sizes="<?php echo esc_attr( $afoideli_spsz['link'] ); ?>" hidden></span>
			<span><?php echo esc_html( $afoideli_sppal['title'] ); ?> <span class="sp-link-value"><?php echo esc_html( $afoideli_spm['chosen_names'][ $afoideli_spp ] ?? '' ); ?></span></span>
		</a>
	<?php endforeach; ?>
	</div>
<?php endif; ?>
	<div class="sp-info">
<?php if ( array() !== $afoideli_spm['primary'] ) : ?>
		<dl class="sp-facts">
	<?php foreach ( $afoideli_spm['primary'] as $afoideli_spfact ) : ?>
			<div><dt class="type-brand-label"><?php echo esc_html( $afoideli_spfact['label'] ); ?></dt><dd class="type-product-name ad-tech">
		<?php if ( $afoideli_spfact['code'] ) : ?>
				<span data-code data-base="<?php echo esc_attr( $afoideli_spm['base_code'] ); ?>"><?php echo esc_html( $afoideli_spm['code'] ); ?></span><button class="sp-icon" type="button" hidden data-copy aria-label="<?php echo esc_attr( $afoideli_spl['copy'] ); ?>" data-copied="<?php echo esc_attr( $afoideli_spl['copied'] ); ?>"><?php echo $afoideli_spic['copy']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></button><span class="sp-copied type-caption" role="status"></span>
		<?php else : ?>
				<?php echo esc_html( $afoideli_spfact['value'] ); ?>
		<?php endif; ?>
			</dd></div>
	<?php endforeach; ?>
		</dl>
<?php endif; ?>
<?php if ( '' !== $afoideli_spm['option'] ) : ?>
		<p class="sp-feature type-body-sm"><?php echo esc_html( $afoideli_spm['option'] ); ?></p>
<?php endif; ?>
<?php foreach ( $afoideli_spm['notes'] as $afoideli_spnote ) : ?>
		<p class="sp-note type-body-sm"><?php echo esc_html( $afoideli_spnote ); ?></p>
<?php endforeach; ?>
<?php if ( array() !== $afoideli_spm['palettes'] ) : ?>
	<?php if ( $afoideli_spm['parted'] ) : ?>
		<p class="sp-unavailable type-body-sm" role="status"<?php echo $afoideli_spm['unknown'] ? '' : ' hidden'; ?>><?php echo esc_html( $afoideli_spl['not_found_pair'] ); ?></p>
		<div id="palette">
	<?php endif; ?>
	<?php foreach ( $afoideli_spm['palettes'] as $afoideli_spp => $afoideli_sppal ) : ?>
		<?php
		$afoideli_sphead = $afoideli_spm['parted'] ? 'part-' . $afoideli_sppal['part'] : 'finish-heading';
		$afoideli_spchid = $afoideli_spm['parted'] ? $afoideli_sppal['part'] . '-choices' : 'palette';
		$afoideli_spname = $afoideli_spm['parted'] ? $afoideli_sppal['part'] : 'finish';
		$afoideli_spcur  = $afoideli_spm['chosen'][ $afoideli_sppal['part'] ] ?? '';
		$afoideli_spcurn = '';
		foreach ( $afoideli_sppal['groups'] as $afoideli_spgroup ) {
			foreach ( $afoideli_spgroup['entries'] as $afoideli_spf ) {
				if ( $afoideli_spf['id'] === $afoideli_spcur ) {
					$afoideli_spcurn = $afoideli_spf['name'];
				}
			}
		}
		?>
		<section class="sp-finishes" aria-labelledby="<?php echo esc_attr( $afoideli_sphead ); ?>" data-part="<?php echo esc_attr( $afoideli_sppal['part'] ); ?>" data-key="<?php echo esc_attr( $afoideli_sppal['key'] ); ?>">
			<div class="sp-line">
				<h2 class="type-h3" id="<?php echo esc_attr( $afoideli_sphead ); ?>"><?php echo esc_html( $afoideli_sppal['title'] ); ?><?php if ( ! $afoideli_spm['parted'] ) : ?> <span class="type-caption ad-tech">(<?php echo esc_html( (string) $afoideli_sppal['count'] ); ?>)</span><?php endif; ?></h2>
				<span class="sp-current type-product-name" role="status" aria-atomic="true"<?php echo $afoideli_spm['parted'] ? ' data-value="' . esc_attr( $afoideli_sppal['part'] ) . '"' : ''; ?>><?php echo esc_html( $afoideli_spcurn ); ?></span>
		<?php if ( 0 === $afoideli_spp ) : ?>
				<button class="sp-names type-label" type="button" aria-expanded="false" aria-controls="palette" hidden><?php echo esc_html( $afoideli_spl['names'] ); ?></button>
		<?php endif; ?>
			</div>
		<?php if ( ! $afoideli_spm['parted'] ) : ?>
			<p class="sp-unavailable type-body-sm" role="status"<?php echo $afoideli_spm['unknown'] ? '' : ' hidden'; ?>><?php echo esc_html( $afoideli_spl['not_found'] ); ?></p>
		<?php endif; ?>
			<div id="<?php echo esc_attr( $afoideli_spchid ); ?>" role="radiogroup" aria-labelledby="<?php echo esc_attr( $afoideli_sphead ); ?>">
		<?php foreach ( $afoideli_sppal['groups'] as $afoideli_spg => $afoideli_spgroup ) : ?>
			<?php $afoideli_spgid = $afoideli_sphead . '-' . $afoideli_spg; ?>
				<div class="sp-group"<?php echo '' !== $afoideli_spgroup['name'] ? ' role="group" aria-labelledby="' . esc_attr( $afoideli_spgid ) . '"' : ''; ?>>
			<?php if ( '' !== $afoideli_spgroup['name'] ) : ?>
					<p class="sp-group-name type-body-sm" id="<?php echo esc_attr( $afoideli_spgid ); ?>"><?php echo esc_html( $afoideli_spgroup['name'] ); ?></p>
			<?php endif; ?>
					<div class="sp-options type-body-sm">
			<?php foreach ( $afoideli_spgroup['entries'] as $afoideli_spf ) : ?>
						<label class="sp-option"><input type="radio" name="<?php echo esc_attr( $afoideli_spname ); ?>" value="<?php echo esc_attr( $afoideli_spf['id'] ); ?>" data-code="<?php echo esc_attr( $afoideli_spf['code'] ); ?>" data-material="<?php echo esc_attr( $afoideli_spf['material'] ); ?>"<?php echo $afoideli_spf['id'] === $afoideli_spcur ? ' checked' : ''; ?> hidden><?php if ( '' !== $afoideli_spf['sample'] ) : ?><span class="sp-sample"><img src="<?php echo esc_url( $afoideli_spf['sample'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_spf['sample'], 0, $afoideli_spsz['option'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> loading="lazy" decoding="async" width="96" height="96" alt=""></span><?php endif; ?><span class="sp-name"><?php echo esc_html( $afoideli_spf['name'] ); ?></span></label>
			<?php endforeach; ?>
					</div>
				</div>
		<?php endforeach; ?>
			</div>
		</section>
	<?php endforeach; ?>
	<?php if ( $afoideli_spm['parted'] ) : ?>
		</div>
		<p class="sp-certainty type-body-sm"><?php echo esc_html( $afoideli_spl['certainty'] ); ?></p>
	<?php endif; ?>
<?php endif; ?>
		<div class="sp-actions">
			<a class="ad-btn ad-btn--primary" data-request href="#enquiry"><?php echo esc_html( $afoideli_spl['enquire'] ); ?></a>
		</div>
<?php if ( '' !== $afoideli_spm['designer'] ) : ?>
		<p class="sp-credit type-body-sm"><?php echo esc_html( $afoideli_spl['design'] . ' · ' . $afoideli_spm['designer'] ); ?></p>
<?php endif; ?>
<?php if ( '' !== $afoideli_spm['note'] || array() !== $afoideli_spm['technical'] || array() !== $afoideli_spm['features'] ) : ?>
		<details class="catalogue-fold sp-specs">
			<summary><h2 class="type-h3"><?php echo esc_html( $afoideli_spl['specs'] ); ?></h2></summary>
	<?php if ( '' !== $afoideli_spm['note'] ) : ?>
			<p class="sp-desc type-body-sm"><?php echo esc_html( $afoideli_spm['note'] ); ?></p>
	<?php endif; ?>
	<?php if ( array() !== $afoideli_spm['technical'] ) : ?>
			<dl class="type-body-sm">
		<?php foreach ( $afoideli_spm['technical'] as $afoideli_spfact ) : ?>
				<div><dt><?php echo esc_html( $afoideli_spfact['label'] ); ?></dt><dd class="ad-tech"><?php echo esc_html( $afoideli_spfact['value'] ); ?></dd></div>
		<?php endforeach; ?>
			</dl>
	<?php endif; ?>
	<?php foreach ( $afoideli_spm['features'] as $afoideli_spfeature ) : ?>
			<p class="sp-feature type-body-sm"><?php echo esc_html( $afoideli_spfeature ); ?></p>
	<?php endforeach; ?>
		</details>
<?php endif; ?>
<?php if ( array() !== $afoideli_spm['files'] ) : ?>
			<details class="sp-files catalogue-fold">
				<summary class="type-nav"><?php echo esc_html( $afoideli_spl['files'] ); ?> <span class="type-caption">(<?php echo esc_html( (string) count( $afoideli_spm['files'] ) ); ?>)</span></summary>
				<h2 class="type-body-sm"><?php echo esc_html( $afoideli_spl['choose_file'] ); ?></h2>
				<ul class="type-body">
	<?php foreach ( $afoideli_spm['files'] as $afoideli_spfile ) : ?>
		<?php if ( '' !== $afoideli_spfile['url'] ) : ?>
					<li><a href="<?php echo esc_url( $afoideli_spfile['url'] ); ?>" download><span><?php echo esc_html( $afoideli_spfile['label'] ); ?></span> <span class="type-caption"><?php echo esc_html( $afoideli_spfile['type'] ); ?></span></a></li>
		<?php else : ?>
					<li><a href="#enquiry" data-request><span><?php echo esc_html( $afoideli_spfile['label'] ); ?></span> <span class="type-caption"><?php echo esc_html( $afoideli_spfile['type'] ); ?></span></a></li>
		<?php endif; ?>
	<?php endforeach; ?>
				</ul>
			</details>
<?php endif; ?>
	</div>
</div>
<?php if ( array() !== $afoideli_spm['related'] ) : ?>
<div class="shell sp-related">
	<details class="catalogue-fold">
		<summary><h2 class="type-h3" id="related-title"><?php echo esc_html( null !== $afoideli_spm['coll'] && '' !== $afoideli_spm['coll']['name'] ? sprintf( $afoideli_spl['from_collection'], $afoideli_spm['coll']['name'] ) : $afoideli_spl['view_collection'] ); ?> <span class="type-caption">(<?php echo esc_html( (string) count( $afoideli_spm['related'] ) ); ?>)</span></h2></summary>
	<?php if ( null !== $afoideli_spm['coll'] && null !== $afoideli_spm['coll']['path'] ) : ?>
		<a class="ad-btn ad-btn--secondary" href="<?php echo esc_url( afoideli_url( $afoideli_spm['coll']['path'] ) ); ?>"><?php echo esc_html( $afoideli_spl['view_collection'] ); ?></a>
	<?php endif; ?>
	<ul>
	<?php foreach ( $afoideli_spm['related'] as $afoideli_sppiece ) : ?>
		<li>
			<article class="ad-card ad-card--model">
				<div class="ad-card__media">
					<div class="ad-media ad-media--1x1<?php echo $afoideli_sppiece['contain'] ? ' ad-media--contain' : ''; ?>"><?php if ( '' !== $afoideli_sppiece['picture']['url'] ) : ?><img src="<?php echo esc_url( $afoideli_sppiece['picture']['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_sppiece['picture']['url'], $afoideli_sppiece['picture']['width'], $afoideli_spsz['piece'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?><?php echo $afoideli_spsize( $afoideli_sppiece['picture'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> alt="<?php echo esc_attr( $afoideli_sppiece['picture']['alt'] ); ?>" loading="lazy" decoding="async"><?php else : ?><span class="ad-media__msg"><?php echo esc_html( $afoideli_spl['pending'] ); ?></span><?php endif; ?></div>
					<button type="button" class="ad-savebtn site-savebtn" aria-pressed="false" aria-label="<?php echo esc_attr( $afoideli_spl['save_card'] . ' · ' . ( '' !== $afoideli_sppiece['title'] ? $afoideli_sppiece['title'] : $afoideli_sppiece['name'] ) ); ?>" data-afd="SaveToggle" data-afd-i="<?php echo esc_attr( (string) $afoideli_spsave++ ); ?>" hidden><?php echo $afoideli_spic['plus']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></button>
				</div>
				<div class="ad-card__body">
					<h3 class="ad-card__name"><a data-matches="<?php echo esc_attr( implode( ' ', $afoideli_sppiece['matches'] ) ); ?>" href="<?php echo esc_url( afoideli_url( $afoideli_sppiece['path'] ) ); ?>"><?php echo esc_html( $afoideli_sppiece['name'] ); ?></a></h3>
		<?php $afoideli_spline = implode( ' · ', array_filter( array( $afoideli_sppiece['size'], $afoideli_sppiece['code'] ), 'strlen' ) ); ?>
		<?php if ( '' !== $afoideli_spline ) : ?>
					<p class="type-body-sm ad-tech"><?php echo esc_html( $afoideli_spline ); ?></p>
		<?php endif; ?>
				</div>
			</article>
		</li>
	<?php endforeach; ?>
	</ul>
	</details>
</div>
<?php endif; ?>
<?php echo afoideli_look_room_html( $afoideli_spm['closing'], $afoideli_spm['lang'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
<?php
$afoideli_band = $afoideli_spm['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
