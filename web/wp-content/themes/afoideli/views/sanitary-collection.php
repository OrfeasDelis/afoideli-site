<?php
/**
 * The main element of a sanitary collection's page (inc/sanitary-collection.php, D-222): the collection's own
 * photographs; one toolbar with its fixtures, the filters and the maker's samples by material; its products; a quiet
 * block of its detail, words and files; other collections; the request band.
 *
 * Without script the photograph, the first batch of products, a plain link to the next one, the words, the files and
 * the form are all here; the tabs, the filters and the samples need the script (assets/js/sanitary-collection.js), which
 * asks the server, and are not shown.
 *
 * Set by the caller: $afoideli_sancol (afoideli_sancol_model()). Reads no record.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_scm     = $afoideli_sancol;
$afoideli_scl     = $afoideli_scm['labels'];
$afoideli_scredit = '<a href="' . esc_url( afoideli_url( $afoideli_scm['brand']['path'] ) ) . '">' . esc_html( $afoideli_scm['brand']['name'] ) . '</a>'
	. ( null !== $afoideli_scm['designer'] ? '<i></i><span>' . esc_html( $afoideli_scm['designer']['value'] ) . '</span>' : '' );
$afoideli_sopener = afoideli_sanware_opener( $afoideli_scm['gallery'], $afoideli_scm['name'], $afoideli_scm['lang'], $afoideli_scredit );

// Three of the maker's samples, spread over the first material that has them, stand for the palette on its button.
$afoideli_ssamples = array();
$afoideli_scount   = 0;
foreach ( $afoideli_scm['palette'] as $afoideli_sgroup ) {
	$afoideli_scount += count( $afoideli_sgroup['entries'] );
	if ( array() === $afoideli_ssamples ) {
		$afoideli_ssamples = array_values( array_filter( array_column( $afoideli_sgroup['entries'], 'sample' ), 'strlen' ) );
	}
}
$afoideli_smini = array();
foreach ( array( 0.25, 0.5, 0.75 ) as $afoideli_sat ) {
	if ( count( $afoideli_ssamples ) > 1 ) {
		$afoideli_smini[] = $afoideli_ssamples[ (int) floor( $afoideli_sat * count( $afoideli_ssamples ) ) ];
	}
}
$afoideli_smini   = array_unique( $afoideli_smini );
$afoideli_schoose = $afoideli_scount > 1;
$afoideli_sfilter = $afoideli_scm['total'] > 1;
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- the icons, samples and opener are escaped where they are made.
?><main id="main" class="site-main" data-afd="EnquirySiteProvider" data-afd-i="0"><div class="sw sw-collection">
<?php if ( '' !== $afoideli_sopener ) : ?>
<?php echo $afoideli_sopener; ?>
<?php else : ?>
<header class="series-title"><h1><?php echo esc_html( $afoideli_scm['name'] ); ?></h1><p class="series-by"><?php echo $afoideli_scredit; ?></p></header>
<?php endif; ?>
<section id="browse" aria-labelledby="browse-heading" data-listing="<?php echo esc_url( $afoideli_scm['listing']['url'] ); ?>" data-lang="<?php echo esc_attr( $afoideli_scm['lang'] ); ?>" data-sub="<?php echo esc_attr( $afoideli_scm['id'] ); ?>" data-build="<?php echo esc_attr( (string) $afoideli_scm['listing']['build'] ); ?>" data-batch="<?php echo esc_attr( (string) $afoideli_scm['batch'] ); ?>" data-total="<?php echo esc_attr( (string) $afoideli_scm['total'] ); ?>" data-offset="<?php echo esc_attr( (string) $afoideli_scm['offset'] ); ?>" data-tones="<?php echo esc_attr( (string) wp_json_encode( (object) $afoideli_scm['tones'], JSON_UNESCAPED_UNICODE ) ); ?>" data-one="<?php echo esc_attr( $afoideli_scl['single'] ); ?>" data-many="<?php echo esc_attr( $afoideli_scl['plural'] ); ?>" data-code="<?php echo esc_attr( $afoideli_scl['code'] ); ?>" data-remove="<?php echo esc_attr( $afoideli_scl['remove'] ); ?>">
	<h2 class="sr" id="browse-heading"><?php echo esc_html( $afoideli_scl['catalogue'] ); ?></h2>
	<noscript><style>.ad-page .sw :is(.looks, .view) { display:none; }</style></noscript>
	<div class="catalog-bar">
		<a class="series-back" href="<?php echo esc_url( afoideli_url( $afoideli_scm['back']['path'] ) ); ?>"><?php echo afoideli_sanware_icon( 'left' ); ?><?php echo esc_html( $afoideli_scm['back']['text'] ); ?></a>
<?php if ( array() !== $afoideli_scm['tabs'] ) : ?>
		<nav class="looks" aria-label="<?php echo esc_attr( $afoideli_scl['kinds'] ); ?>">
			<a href="#browse" data-kind="" aria-current="true"><?php echo esc_html( $afoideli_scl['all'] ); ?></a>
	<?php foreach ( $afoideli_scm['tabs'] as $afoideli_stab ) : ?>
			<a href="#fit=<?php echo esc_attr( $afoideli_stab['key'] ); ?>" data-kind="<?php echo esc_attr( $afoideli_stab['key'] ); ?>" data-id="<?php echo esc_attr( (string) $afoideli_stab['id'] ); ?>"><?php echo esc_html( $afoideli_stab['text'] ); ?></a>
	<?php endforeach; ?>
		</nav>
<?php endif; ?>
<?php if ( $afoideli_sfilter || $afoideli_schoose ) : ?>
		<div class="view">
	<?php if ( $afoideli_sfilter ) : ?>
			<button type="button" id="openfilters" aria-expanded="false" aria-controls="filters"><?php echo afoideli_sanware_icon( 'filter' ); ?><span><?php echo esc_html( $afoideli_scl['filters'] ); ?></span><span id="activecount" hidden></span></button>
	<?php endif; ?>
	<?php if ( $afoideli_schoose ) : ?>
			<button type="button" id="openpalette" aria-expanded="false" aria-controls="palette" aria-label="<?php echo esc_attr( $afoideli_scl['palette'] ); ?>"><span class="mini"><?php
			foreach ( $afoideli_smini as $afoideli_ssample ) {
				echo afoideli_sanware_dot( $afoideli_ssample, 24 );
			}
			?></span><span><?php echo esc_html( $afoideli_scl['palette'] ); ?></span></button>
	<?php endif; ?>
		</div>
<?php endif; ?>
	</div>
<?php if ( $afoideli_sfilter ) : ?>
	<form id="filters" hidden>
		<div class="options">
	<?php if ( count( $afoideli_scm['types'] ) > 1 ) : ?>
			<fieldset class="type"><legend><?php echo esc_html( $afoideli_scl['types'] ); ?></legend><div>
		<?php foreach ( $afoideli_scm['types'] as $afoideli_stype ) : ?>
				<label><input type="checkbox" name="fit" value="<?php echo esc_attr( $afoideli_stype['key'] ); ?>" data-id="<?php echo esc_attr( (string) $afoideli_stype['id'] ); ?>"><span><?php echo esc_html( $afoideli_stype['text'] ); ?></span></label>
		<?php endforeach; ?>
			</div></fieldset>
	<?php endif; ?>
			<label class="code"><span><?php echo esc_html( $afoideli_scl['code'] ); ?></span><input type="search" name="code" maxlength="80" autocomplete="off" autocapitalize="characters" spellcheck="false"></label>
		</div>
		<div class="toolbar"><button type="reset" class="link"><?php echo esc_html( $afoideli_scl['clear'] ); ?></button><button type="submit" class="solid"><?php echo esc_html( $afoideli_scl['show'] ); ?> <span class="total">(<?php echo esc_html( (string) $afoideli_scm['total'] ); ?>)</span></button></div>
	</form>
<?php endif; ?>
<?php if ( $afoideli_schoose ) : ?>
	<div id="palette" class="specific" role="group" aria-label="<?php echo esc_attr( $afoideli_scl['finish'] ); ?>" hidden>
		<div class="p-head"><b><?php echo esc_html( $afoideli_scl['finish'] ); ?></b><span aria-hidden="true"></span><button type="button" class="link" data-unset hidden><?php echo esc_html( $afoideli_scl['clear'] ); ?></button></div>
		<div class="palette-options">
	<?php foreach ( $afoideli_scm['palette'] as $afoideli_sgroup ) : ?>
			<div class="palette-group"><h3 id="material-<?php echo esc_attr( $afoideli_sgroup['key'] ); ?>"><?php echo esc_html( $afoideli_sgroup['label'] ); ?></h3><div role="group" aria-labelledby="material-<?php echo esc_attr( $afoideli_sgroup['key'] ); ?>">
		<?php foreach ( $afoideli_sgroup['entries'] as $afoideli_sentry ) : ?>
				<button type="button" data-finish="<?php echo esc_attr( $afoideli_sentry['key'] ); ?>" data-id="<?php echo esc_attr( (string) $afoideli_sentry['id'] ); ?>" aria-pressed="false" aria-label="<?php echo esc_attr( $afoideli_sgroup['label'] . ' · ' . $afoideli_sentry['text'] ); ?>"><?php
				echo '' !== $afoideli_sentry['sample'] ? afoideli_sanware_dot( $afoideli_sentry['sample'], 38 ) : '<span class="dot named">' . esc_html( mb_substr( $afoideli_sentry['text'], 0, 2 ) ) . '</span>';
				?></button>
		<?php endforeach; ?>
			</div></div>
	<?php endforeach; ?>
		</div>
	</div>
<?php endif; ?>
	<p class="sr" role="status"></p>
	<div class="applied" hidden><span data-count></span><div></div><button type="button" class="link" data-clear><?php echo esc_html( $afoideli_scl['clear'] ); ?></button></div>
	<p class="trouble" hidden><button type="button" class="link"><?php echo esc_html( $afoideli_scl['failed'] ); ?></button></p>
	<div class="catalog" id="product-list">
<?php
foreach ( $afoideli_scm['cards'] as $afoideli_scard ) {
	afoideli_sanware_print_product( $afoideli_scard, $afoideli_scl );
}
?>
	</div>
	<div id="nothing"<?php echo $afoideli_scm['total'] > 0 ? ' hidden' : ''; ?>><p><?php echo esc_html( $afoideli_scl['none'] ); ?></p><button type="button" class="link" data-clear<?php echo $afoideli_scm['total'] > 0 ? '' : ' hidden'; ?>><?php echo esc_html( $afoideli_scl['clear'] ); ?></button></div>
<?php if ( '' !== $afoideli_scm['next'] ) : ?>
	<p class="more"><a class="link" href="<?php echo esc_url( afoideli_url( $afoideli_scm['next'] ) ); ?>"><?php echo esc_html( $afoideli_scl['more'] ); ?></a></p>
<?php endif; ?>
</section>
<section class="series-foot<?php echo null === $afoideli_scm['detail'] ? ' plain' : ''; ?>" aria-labelledby="series-name">
<?php if ( null !== $afoideli_scm['detail'] ) : ?>
	<div><img src="<?php echo esc_url( $afoideli_scm['detail']['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_scm['detail']['url'], $afoideli_scm['detail']['width'], '(max-width: 760px) 100vw, 40vw' ); ?><?php echo $afoideli_scm['detail']['width'] > 0 && $afoideli_scm['detail']['height'] > 0 ? ' width="' . esc_attr( (string) $afoideli_scm['detail']['width'] ) . '" height="' . esc_attr( (string) $afoideli_scm['detail']['height'] ) . '"' : ''; ?> alt="<?php echo esc_attr( $afoideli_scm['detail']['alt'] ); ?>" loading="lazy" decoding="async"></div>
<?php endif; ?>
	<div>
		<p class="eyebrow"><?php echo esc_html( $afoideli_scm['brand']['name'] ); ?></p>
		<h2 id="series-name"><?php echo esc_html( $afoideli_scm['name'] ); ?></h2>
<?php if ( '' !== $afoideli_scm['intro'] || '' !== $afoideli_scm['summary'] ) : ?>
		<p><?php echo esc_html( '' !== $afoideli_scm['intro'] ? $afoideli_scm['intro'] : $afoideli_scm['summary'] ); ?></p>
<?php endif; ?>
<?php if ( array() !== $afoideli_scm['facts'] ) : ?>
		<ul class="series-facts">
	<?php foreach ( $afoideli_scm['facts'] as $afoideli_sfact ) : ?>
			<li><?php echo esc_html( $afoideli_sfact ); ?></li>
	<?php endforeach; ?>
		</ul>
<?php endif; ?>
<?php if ( array() !== $afoideli_scm['documents'] ) : ?>
		<ul class="file-links">
	<?php foreach ( $afoideli_scm['documents'] as $afoideli_sdoc ) : ?>
		<?php $afoideli_sfile = $afoideli_sdoc['label'] . ( '' !== $afoideli_sdoc['type'] ? ' · ' . $afoideli_sdoc['type'] : '' ); ?>
		<?php if ( '' !== $afoideli_sdoc['url'] ) : ?>
			<li><a href="<?php echo esc_url( $afoideli_sdoc['url'] ); ?>" download><?php echo afoideli_sanware_icon( 'file' ); ?><span><?php echo esc_html( $afoideli_sfile ); ?></span></a></li>
		<?php else : ?>
			<li><a href="#enquiry" data-ask="<?php echo esc_attr( $afoideli_sfile ); ?>"><?php echo afoideli_sanware_icon( 'file' ); ?><span><?php echo esc_html( $afoideli_sfile ); ?> <small><?php echo esc_html( $afoideli_scl['request'] ); ?></small></span></a></li>
		<?php endif; ?>
	<?php endforeach; ?>
		</ul>
<?php endif; ?>
	</div>
</section>
<?php echo afoideli_browse_html( $afoideli_scm['related'], $afoideli_scm['lang'] ); ?>
<?php echo array() !== $afoideli_scm['gallery'] ? afoideli_sanware_viewer( $afoideli_scl ) : ''; ?>
</div>
<?php
// phpcs:enable
$afoideli_band = $afoideli_scm['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
