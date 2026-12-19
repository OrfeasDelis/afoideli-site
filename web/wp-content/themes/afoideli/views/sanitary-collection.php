<?php
/**
 * The main element of a sanitary collection's page (inc/sanitary-collection.php): the approved proposal's markup
 * (docs/design/proposals/sanitary-collection/, #49) on the record and the listing tables. The room and the collection's
 * identity; the installation rows; the products with the finish palette, the collection and maker choices and the
 * search by code; the collection and its catalogue; the request band.
 *
 * Without script the page reads whole: every photograph and its caption, every installation's name, the finishes by
 * material, the first batch of products with their codes and files, a plain link to the next batch, the collection's
 * words and the form. The script (assets/js/sanitary-collection.js) adds the choices, which the server answers.
 *
 * Set by the caller: $afoideli_sancol (afoideli_sancol_model()). Reads no record.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_scm   = $afoideli_sancol;
$afoideli_scl   = $afoideli_scm['labels'];
$afoideli_slang = $afoideli_scm['lang'];
$afoideli_sen   = 'en' === $afoideli_slang;
$afoideli_ssizes = afoideli_sancol_sizes();
$afoideli_sic   = array(
	'enlarge' => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M11.5 3h5.5v5.5M17 3 9 11M9 5H3.5v11.5H15V11"></path></svg>',
	'prev'    => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M17 10H3.5M8.5 5l-5 5 5 5"></path></svg>',
	'next'    => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M3 10h13.5M11.5 5l5 5-5 5"></path></svg>',
	'close'   => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M4 4l12 12M4 16 16 4"></path></svg>',
	'search'  => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M14.5 8.5a6 6 0 1 1-12 0 6 6 0 1 1 12 0ZM13 13l4.5 4.5"></path></svg>',
);
$afoideli_strail   = afoideli_word( $afoideli_slang, 'site.shell.breadcrumb', $afoideli_sen ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' );
$afoideli_smore    = afoideli_word( $afoideli_slang, 'site.shell.breadcrumbMore', $afoideli_sen ? 'Show full path' : 'Εμφάνιση πλήρους διαδρομής' );
$afoideli_sgallery = $afoideli_scm['gallery'];
$afoideli_scount   = count( $afoideli_sgallery );
$afoideli_ssteps   = static function () use ( $afoideli_scl, $afoideli_sic, $afoideli_scount ) {
	?>
<div class="ic-steps" hidden><button type="button" class="ic-icon" data-step="-1" aria-label="<?php echo esc_attr( $afoideli_scl['previous'] ); ?>"><?php echo $afoideli_sic['prev']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></button><span class="type-caption ad-tech" role="status" aria-atomic="true"><?php echo esc_html( sprintf( '01 / %02d', $afoideli_scount ) ); ?></span><button type="button" class="ic-icon" data-step="1" aria-label="<?php echo esc_attr( $afoideli_scl['next'] ); ?>"><?php echo $afoideli_sic['next']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></button></div>
	<?php
};
$afoideli_sfirst = array() === $afoideli_scm['cards'] ? '' : (string) $afoideli_scm['cards'][0]['line'];
?><main id="main" class="site-main fb-collection fb-collection--fittings ic" data-afd="EnquirySiteProvider" data-afd-i="0" data-brand="<?php echo esc_attr( $afoideli_scm['brand']['name'] ); ?>" data-name="<?php echo esc_attr( $afoideli_scm['name'] ); ?>" data-listing="<?php echo esc_url( $afoideli_scm['listing']['url'] ); ?>" data-lang="<?php echo esc_attr( $afoideli_slang ); ?>" data-sub="<?php echo esc_attr( $afoideli_scm['id'] ); ?>" data-build="<?php echo esc_attr( (string) $afoideli_scm['listing']['build'] ); ?>" data-batch="<?php echo esc_attr( (string) $afoideli_scm['batch'] ); ?>" data-shown="<?php echo esc_attr( (string) $afoideli_scm['shown'] ); ?>" data-total="<?php echo esc_attr( (string) $afoideli_scm['total'] ); ?>" data-offset="<?php echo esc_attr( (string) $afoideli_scm['offset'] ); ?>" data-prefix="<?php echo $afoideli_sen ? '/en' : ''; ?>" data-category="<?php echo esc_url( afoideli_url( $afoideli_scm['base'] ) ); ?>" data-failed="<?php echo esc_attr( $afoideli_scl['failed'] ); ?>"><div class="shell ic-trail"><nav class="crumb" aria-label="<?php echo esc_attr( $afoideli_strail ); ?>"><ol><li class="crumb-more"><button type="button" class="hbtn" aria-label="<?php echo esc_attr( $afoideli_smore ); ?>">…</button></li>
<?php
$afoideli_slast = count( $afoideli_scm['crumbs'] ) - 2;
foreach ( $afoideli_scm['crumbs'] as $afoideli_si => $afoideli_scrumb ) :
	if ( null === $afoideli_scrumb['path'] ) :
		?>
<li aria-current="page"><span><?php echo esc_html( $afoideli_scrumb['label'] ); ?></span></li>
		<?php
	else :
		?>
<li<?php echo $afoideli_si === $afoideli_slast ? ' class="crumb-parent"' : ''; ?>><a href="<?php echo esc_url( afoideli_url( $afoideli_scrumb['path'] ) ); ?>"><?php echo esc_html( $afoideli_scrumb['label'] ); ?></a></li>
		<?php
	endif;
endforeach;
?>
</ol></nav></div>
<div class="shell ic-intro" data-pending="<?php echo esc_attr( $afoideli_scl['pending'] ); ?>">
<?php if ( array() !== $afoideli_sgallery ) : ?>
	<figure class="ic-gallery" aria-label="<?php echo esc_attr( $afoideli_scl['photos'] ); ?>">
		<div class="ic-track">
	<?php foreach ( $afoideli_sgallery as $afoideli_si => $afoideli_sphoto ) : ?>
			<a class="ic-photo" href="<?php echo esc_url( $afoideli_sphoto['url'] ); ?>"><img src="<?php echo esc_url( $afoideli_sphoto['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_sphoto['url'], $afoideli_sphoto['width'], $afoideli_ssizes['gallery'], 0 !== $afoideli_si ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> alt="<?php echo esc_attr( $afoideli_sphoto['alt'] ); ?>"<?php echo $afoideli_sphoto['width'] > 0 && $afoideli_sphoto['height'] > 0 ? ' width="' . esc_attr( (string) $afoideli_sphoto['width'] ) . '" height="' . esc_attr( (string) $afoideli_sphoto['height'] ) . '"' : ''; ?><?php echo 0 === $afoideli_si ? ' fetchpriority="high"' : ' loading="lazy" decoding="async"'; ?>><span class="ic-zoom"><span class="ad-sr"><?php echo esc_html( $afoideli_scl['enlarge'] ); ?></span><?php echo $afoideli_sic['enlarge']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></span></a>
	<?php endforeach; ?>
		</div>
		<figcaption class="ic-line">
			<div class="ic-captions type-body-sm">
	<?php foreach ( $afoideli_sgallery as $afoideli_sphoto ) : ?>
		<?php if ( '' !== $afoideli_sphoto['path'] ) : ?>
				<span data-caption><a href="<?php echo esc_url( afoideli_url( $afoideli_sphoto['path'] ) ); ?>"><?php echo esc_html( $afoideli_sphoto['caption'] ); ?></a></span>
		<?php else : ?>
				<span data-caption><?php echo esc_html( $afoideli_sphoto['caption'] ); ?></span>
		<?php endif; ?>
	<?php endforeach; ?>
			</div>
	<?php
	if ( $afoideli_scount > 1 ) {
		$afoideli_ssteps();
	}
	?>
		</figcaption>
		<dialog class="ic-viewer" aria-label="<?php echo esc_attr( $afoideli_scl['photos'] ); ?>" aria-modal="true">
			<div class="ic-line"><span class="type-body-sm" data-subject></span><button type="button" data-close class="ic-icon" aria-label="<?php echo esc_attr( $afoideli_scl['close'] ); ?>" autofocus><?php echo $afoideli_sic['close']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></button></div>
			<div class="ic-full"></div>
	<?php
	if ( $afoideli_scount > 1 ) {
		$afoideli_ssteps();
	}
	?>
		</dialog>
	</figure>
<?php endif; ?>
	<section class="ic-story" aria-labelledby="collection-title">
		<div class="ic-line">
			<p class="type-brand-label"><a href="<?php echo esc_url( afoideli_url( $afoideli_scm['brand']['path'] ) ); ?>"><?php echo esc_html( $afoideli_scm['brand']['name'] ); ?></a></p>
			<button type="button" class="ad-btn ad-btn--secondary ic-save site-savebtn" data-afd="SaveToggle" data-afd-i="0" aria-pressed="false" hidden><span hidden></span><span class="ic-add"><?php echo esc_html( $afoideli_scl['save'] ); ?></span><span class="ic-saved"><?php echo esc_html( $afoideli_scl['saved'] ); ?></span><span class="ad-sr"> <?php echo esc_html( $afoideli_scm['name'] ); ?></span><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M10 3.5v13M3.5 10h13"></path></svg></button>
		</div>
		<div class="ic-title"><h1 class="type-h1" id="collection-title"><?php echo esc_html( $afoideli_scm['name'] ); ?></h1><?php if ( null !== $afoideli_scm['designer'] ) : ?><p class="type-body-sm"><?php echo esc_html( $afoideli_scl['design'] . ' · ' . $afoideli_scm['designer']['value'] ); ?></p><?php endif; ?></div>
<?php if ( array() !== $afoideli_scm['rows'] ) : ?>
		<div class="ic-mounts" aria-label="<?php echo esc_attr( $afoideli_scl['installation'] ); ?>" role="group" hidden>
	<?php foreach ( $afoideli_scm['rows'] as $afoideli_srow ) : ?>
			<div class="ic-row" role="group" aria-labelledby="by-<?php echo esc_attr( $afoideli_srow['key'] ); ?>">
				<button type="button" class="type-product-name" id="by-<?php echo esc_attr( $afoideli_srow['key'] ); ?>" data-choice="<?php echo esc_attr( (string) $afoideli_srow['id'] ); ?>" data-key="<?php echo esc_attr( $afoideli_srow['key'] ); ?>" data-browse="<?php echo esc_url( afoideli_url( $afoideli_srow['browse'] ) ); ?>" aria-pressed="false"><?php echo esc_html( $afoideli_srow['text'] ); ?></button>
		<?php if ( array() !== $afoideli_srow['items'] ) : ?>
				<div class="ic-options type-nav">
			<?php foreach ( $afoideli_srow['items'] as $afoideli_sitem ) : ?>
					<button type="button" data-choice="<?php echo esc_attr( (string) $afoideli_sitem['id'] ); ?>" data-key="<?php echo esc_attr( $afoideli_sitem['key'] ); ?>" data-browse="<?php echo esc_url( afoideli_url( $afoideli_sitem['browse'] ) ); ?>" aria-pressed="false"><?php echo esc_html( $afoideli_sitem['text'] ); ?></button>
			<?php endforeach; ?>
				</div>
		<?php endif; ?>
			</div>
	<?php endforeach; ?>
		</div>
<?php endif; ?>
		<div class="ic-links"><a href="#enquiry" class="ad-btn" data-ask><?php echo esc_html( $afoideli_scl['enquire'] ); ?></a>
			<a class="ad-btn ad-btn--secondary" data-compare href="<?php echo esc_url( afoideli_url( $afoideli_scm['base'] ) ); ?>"><?php echo esc_html( $afoideli_scl['all_sanitary'] ); ?></a></div>
	</section>
</div>
<section class="shell ic-range" id="products" aria-labelledby="range-title">
	<div class="ic-toolbar">
		<h2 class="type-nav" id="range-title"><span role="status" aria-atomic="true" data-one="<?php echo esc_attr( $afoideli_scl['single'] ); ?>" data-many="<?php echo esc_attr( $afoideli_scl['plural'] ); ?>"><?php echo esc_html( $afoideli_scm['total'] . ' ' . ( 1 === $afoideli_scm['total'] ? $afoideli_scl['single'] : $afoideli_scl['plural'] ) ); ?></span></h2>
		<button type="button" class="ic-reset type-body-sm" hidden><?php echo esc_html( $afoideli_scl['clear'] ); ?></button>
		<div class="ic-picks type-nav" hidden>
<?php if ( array() !== $afoideli_scm['palette'] ) : ?>
			<button type="button" data-toggle="finishes" aria-expanded="false" aria-controls="finishes"><span><?php echo esc_html( $afoideli_scl['finish'] ); ?></span><span class="ic-strip" aria-hidden="true"></span><span class="ic-chosen"></span></button>
<?php endif; ?>
			<label class="ic-select"><span><?php echo esc_html( $afoideli_scl['set'] ); ?></span><select name="collection" aria-label="<?php echo esc_attr( $afoideli_scl['set'] ); ?>"><option value="" data-path="<?php echo esc_url( afoideli_url( $afoideli_scm['base'] ) ); ?>"><?php echo esc_html( $afoideli_scl['all_sets'] ); ?></option><option value="<?php echo esc_attr( (string) afoideli_listing_choice_id( AFOIDELI_SANCOL_FAMILY, $afoideli_slang, 'set', $afoideli_scm['id'] ) ); ?>" data-path="<?php echo esc_url( afoideli_url( $afoideli_scm['path'] ) ); ?>" selected><?php echo esc_html( $afoideli_scm['name'] ); ?></option></select></label>
			<label class="ic-select"><span><?php echo esc_html( $afoideli_scl['maker'] ); ?></span><select name="brand" aria-label="<?php echo esc_attr( $afoideli_scl['maker'] ); ?>"><option value="" data-path="<?php echo esc_url( afoideli_url( $afoideli_scm['base'] ) ); ?>"><?php echo esc_html( $afoideli_scl['all_makers'] ); ?></option><option value="<?php echo esc_attr( (string) afoideli_listing_choice_id( AFOIDELI_SANCOL_FAMILY, $afoideli_slang, 'maker', $afoideli_scm['brand']['id'] ) ); ?>" data-path="<?php echo esc_url( afoideli_url( $afoideli_scm['brand']['path'] ) ); ?>" selected><?php echo esc_html( $afoideli_scm['brand']['name'] ); ?></option></select></label>
		</div>
		<button type="button" class="ic-icon ic-search" data-toggle="by-code" aria-expanded="false" aria-controls="by-code" aria-label="<?php echo esc_attr( $afoideli_scl['by_code'] ); ?>" hidden><?php echo $afoideli_sic['search']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></button>
	</div>
	<div id="by-code" hidden><label class="type-body-sm"><?php echo esc_html( $afoideli_scl['by_code'] ); ?><input type="search" name="code" autocomplete="off"></label></div>
<?php if ( array() !== $afoideli_scm['palette'] ) : ?>
	<div id="finishes">
		<div class="ic-line"><h3 class="type-nav"><?php echo esc_html( $afoideli_scl['finishes'] ); ?></h3><button class="ad-btn" data-clear-finish type="button" hidden><?php echo esc_html( $afoideli_scl['all_finishes'] ); ?></button></div>
	<?php foreach ( $afoideli_scm['palette'] as $afoideli_sgroup ) : ?>
		<div class="ic-group">
			<p class="type-brand-label" id="label-<?php echo esc_attr( $afoideli_sgroup['key'] ); ?>"><?php echo esc_html( $afoideli_sgroup['label'] ); ?></p>
			<div class="ic-palette type-body-sm" role="group" aria-labelledby="label-<?php echo esc_attr( $afoideli_sgroup['key'] ); ?>">
		<?php foreach ( $afoideli_sgroup['entries'] as $afoideli_sentry ) : ?>
				<label><input type="radio" name="finish" value="<?php echo esc_attr( (string) $afoideli_sentry['id'] ); ?>" data-key="<?php echo esc_attr( $afoideli_sentry['key'] ); ?>" hidden><span class="ic-chip"><?php if ( '' !== $afoideli_sentry['sample'] ) : ?><img src="<?php echo esc_url( $afoideli_sentry['sample'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_sentry['sample'], 0, $afoideli_ssizes['chip'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> alt="" loading="lazy" decoding="async" width="96" height="96"><?php endif; ?></span><span><?php echo esc_html( $afoideli_sentry['text'] ); ?></span></label>
		<?php endforeach; ?>
			</div>
		</div>
	<?php endforeach; ?>
	</div>
<?php endif; ?>
	<div class="ic-empty type-body" hidden>
		<p><?php echo esc_html( $afoideli_scl['none'] ); ?></p>
		<a class="ad-btn" href="<?php echo esc_url( afoideli_url( ( $afoideli_sen ? '/en' : '' ) . '/contact?type=info&category=' . AFOIDELI_SANCOL_CATEGORY ) ); ?>"><?php echo esc_html( $afoideli_scl['enquire'] ); ?></a>
	</div>
	<ul class="ic-grid" id="pieces">
<?php afoideli_sancol_print_cards( $afoideli_scm['cards'], $afoideli_scl, array( 'sub' => $afoideli_scm['id'] ) ); ?>
	</ul>
	<div class="ic-bottom">
		<button type="button" hidden class="ad-btn" aria-expanded="false" aria-controls="pieces" data-more><span><?php echo esc_html( $afoideli_scl['show_all'] ); ?> <span data-total>(<?php echo esc_html( (string) $afoideli_scm['total'] ); ?>)</span></span><span hidden><?php echo esc_html( $afoideli_scl['show_fewer'] ); ?></span></button>
<?php if ( null !== $afoideli_scm['extra'] ) : ?>
		<button type="button" hidden class="ad-btn ad-btn--secondary" data-choice="<?php echo esc_attr( (string) $afoideli_scm['extra']['id'] ); ?>" data-key="extra" aria-pressed="false"><?php echo esc_html( $afoideli_scm['extra']['text'] ); ?></button>
<?php endif; ?>
<?php if ( '' !== $afoideli_scm['next'] ) : ?>
		<a class="ad-btn ic-next" href="<?php echo esc_url( afoideli_url( $afoideli_scm['next'] ) ); ?>"><?php echo esc_html( $afoideli_scl['more'] ); ?></a>
<?php endif; ?>
	</div>
</section>
<details class="shell ic-about">
	<summary class="type-nav"><?php echo esc_html( $afoideli_scl['about'] ); ?></summary>
	<div class="ic-info">
<?php if ( null !== $afoideli_scm['detail'] ) : ?>
		<div class="ic-detail"><img src="<?php echo esc_url( $afoideli_scm['detail']['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_scm['detail']['url'], $afoideli_scm['detail']['width'], $afoideli_ssizes['gallery'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> alt="<?php echo esc_attr( $afoideli_scm['detail']['alt'] ); ?>"<?php echo $afoideli_scm['detail']['width'] > 0 && $afoideli_scm['detail']['height'] > 0 ? ' width="' . esc_attr( (string) $afoideli_scm['detail']['width'] ) . '" height="' . esc_attr( (string) $afoideli_scm['detail']['height'] ) . '"' : ''; ?> loading="lazy" decoding="async"></div>
<?php endif; ?>
		<div>
<?php if ( null !== $afoideli_scm['designer'] ) : ?>
			<p class="kicker"><?php echo esc_html( $afoideli_scm['designer']['label'] . ' · ' . $afoideli_scm['designer']['value'] ); ?></p>
<?php endif; ?>
			<h2 id="about-title" class="type-h3"><?php echo esc_html( $afoideli_scl['the_collection'] ); ?></h2>
<?php if ( '' !== $afoideli_scm['intro'] ) : ?>
			<p class="type-body"><?php echo esc_html( $afoideli_scm['intro'] ); ?></p>
<?php elseif ( '' !== $afoideli_scm['summary'] ) : ?>
			<p class="type-body"><?php echo esc_html( $afoideli_scm['summary'] ); ?></p>
<?php endif; ?>
<?php if ( array() !== $afoideli_scm['facts'] ) : ?>
			<ul class="type-body-sm">
	<?php foreach ( $afoideli_scm['facts'] as $afoideli_sfact ) : ?>
				<li><?php echo esc_html( $afoideli_sfact ); ?></li>
	<?php endforeach; ?>
			</ul>
<?php endif; ?>
<?php if ( array() !== $afoideli_scm['documents'] ) : ?>
			<section id="documents" aria-labelledby="files-title">
				<h3 id="files-title" class="type-h3"><?php echo esc_html( $afoideli_scl['files'] ); ?></h3>
	<?php foreach ( $afoideli_scm['documents'] as $afoideli_si => $afoideli_sdoc ) : ?>
				<div class="ic-line">
					<p class="type-body" id="document-<?php echo esc_attr( (string) $afoideli_si ); ?>"><?php echo esc_html( $afoideli_sdoc['label'] . ( '' !== $afoideli_sdoc['type'] ? ' · ' . $afoideli_sdoc['type'] : '' ) ); ?></p>
		<?php if ( '' !== $afoideli_sdoc['url'] ) : ?>
					<a class="ad-btn" href="<?php echo esc_url( $afoideli_sdoc['url'] ); ?>" download aria-describedby="document-<?php echo esc_attr( (string) $afoideli_si ); ?>"><?php echo esc_html( afoideli_word( $afoideli_slang, 'site.common.download', $afoideli_sen ? 'Download' : 'Λήψη' ) ); ?></a>
		<?php else : ?>
					<a class="ad-btn" href="#enquiry" data-ask data-catalogue="document-<?php echo esc_attr( (string) $afoideli_si ); ?>" aria-describedby="document-<?php echo esc_attr( (string) $afoideli_si ); ?>"><?php echo esc_html( $afoideli_scl['request'] ); ?></a>
		<?php endif; ?>
				</div>
	<?php endforeach; ?>
			</section>
<?php endif; ?>
			<a class="ad-btn ad-btn--secondary" href="<?php echo esc_url( afoideli_url( $afoideli_scm['showrooms'] ) ); ?>"><?php echo esc_html( $afoideli_scl['visit'] ); ?></a>
		</div>
	</div>
</details>
<?php
$afoideli_band = $afoideli_scm['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
