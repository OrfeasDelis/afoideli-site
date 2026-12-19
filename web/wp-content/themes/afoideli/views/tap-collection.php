<?php
/**
 * The main element of a tap collection's page (docs/design/pages/TAP_COLLECTION.md), printed from its model
 * (afoideli_tapcoll_model() in inc/tap-collection.php). The structure, class names and data attributes are those of
 * the approved proposal (docs/design/proposals/tap-collection/), so that its script could be ported without changing
 * this markup; every text and number comes from the records, every interface word from afoideli_tapcoll_labels() or
 * the site's messages. Without script the page is complete: every finish, every model with its type, its facts and
 * its table of finishes and codes, the files and the showrooms are in this HTML.
 *
 * Expects $afoideli_tapcoll, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_tp_m    = $afoideli_tapcoll;
$afoideli_tp_l    = $afoideli_tp_m['labels'];
$afoideli_tp_lang = $afoideli_tp_m['lang'];
$afoideli_tp_en   = 'en' === $afoideli_tp_lang;
$afoideli_tp_sizes = afoideli_tp_sizes();

// The theme's icons (the proposal's, which are the design system's).
$afoideli_tp_icons = array(
	'enlarge' => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M11.5 3h5.5v5.5M17 3 9 11M9 5H3.5v11.5H15V11"></path></svg>',
	'prev'    => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M17 10H3.5M8.5 5l-5 5 5 5"></path></svg>',
	'next'    => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M3 10h13.5M11.5 5l5 5-5 5"></path></svg>',
	'close'   => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M4.5 4.5l11 11M15.5 4.5l-11 11"></path></svg>',
	'check'   => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M3.75 10.25 8 14.5l8.25-8.75"></path></svg>',
	'plus'    => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M10 3.5v13M3.5 10h13"></path></svg>',
	'info'    => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true"><circle cx="10" cy="10" r="7.25"></circle><path d="M10 9v5M10 6.25v.5"></path></svg>',
	'arrow'   => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M3 10h13.5M11.5 5l5 5-5 5"></path></svg>',
	'search'  => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M17.5 17.5 13 13 M14.5 8.5a6 6 0 1 1-12 0 6 6 0 1 1 12 0"></path></svg>',
	'chev'    => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="m4.5 7 5.5 5.5L15.5 7"></path></svg>',
);

/**
 * A model's name with a break opportunity before each «+» («5002E013B<wbr>+4400M111A»), escaped.
 *
 * @param string $name A model's name.
 * @return string HTML.
 */
$afoideli_tp_name = static function ( $name ) {
	return implode( '<wbr>+', array_map( 'esc_html', explode( '+', $name ) ) );
};

$afoideli_tp_gallery = $afoideli_tp_m['gallery'];
$afoideli_tp_many    = count( $afoideli_tp_gallery ) > 1;
$afoideli_tp_count   = sprintf( '01 / %02d', count( $afoideli_tp_gallery ) );
$afoideli_tp_trail   = afoideli_word( $afoideli_tp_lang, 'site.shell.breadcrumb', $afoideli_tp_en ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' );
$afoideli_tp_more    = afoideli_word( $afoideli_tp_lang, 'site.shell.breadcrumbMore', $afoideli_tp_en ? 'Show full path' : 'Εμφάνιση πλήρους διαδρομής' );
$afoideli_tp_fin     = $afoideli_tp_m['finishes'];
$afoideli_tp_filters = $afoideli_tp_m['filters'];
$afoideli_tp_finder  = array() !== array_filter( $afoideli_tp_filters );
$afoideli_tp_names   = array(
	'kind'   => $afoideli_tp_l['type'],
	'mount'  => $afoideli_tp_l['mount'],
	'reach'  => $afoideli_tp_l['projection'],
	'finish' => $afoideli_tp_l['finish'],
);
$afoideli_tp_caption = array() !== $afoideli_tp_gallery ? $afoideli_tp_gallery[0]['caption'] : '';
?><main id="main" class="site-main fb-collection fb-collection--fittings nt" data-afd="EnquirySiteProvider" data-afd-i="0" data-brand="<?php echo esc_attr( $afoideli_tp_m['brand']['name'] ); ?>"><div class="shell nt-trail"><nav class="crumb" aria-label="<?php echo esc_attr( $afoideli_tp_trail ); ?>"><ol><li class="crumb-more"><button type="button" class="hbtn" aria-label="<?php echo esc_attr( $afoideli_tp_more ); ?>">…</button></li>
<?php
$afoideli_tp_last = count( $afoideli_tp_m['crumbs'] ) - 2;
foreach ( $afoideli_tp_m['crumbs'] as $afoideli_tp_i => $afoideli_tp_crumb ) :
	if ( null === $afoideli_tp_crumb['path'] ) :
		?>
<li aria-current="page"><span><?php echo esc_html( $afoideli_tp_crumb['label'] ); ?></span></li>
		<?php
	else :
		?>
<li<?php echo $afoideli_tp_i === $afoideli_tp_last ? ' class="crumb-parent"' : ''; ?>><a href="<?php echo esc_url( afoideli_url( $afoideli_tp_crumb['path'] ) ); ?>"><?php echo esc_html( $afoideli_tp_crumb['label'] ); ?></a></li>
		<?php
	endif;
endforeach;
?>
</ol></nav></div>
<div class="nt-intro" data-pending="<?php echo esc_attr( $afoideli_tp_l['pending'] ); ?>">
	<figure class="nt-gallery" aria-label="<?php echo esc_attr( $afoideli_tp_l['gallery'] ); ?>">
		<div class="nt-track" role="group" aria-label="<?php echo esc_attr( $afoideli_tp_l['gallery'] ); ?>">
<?php if ( array() === $afoideli_tp_gallery ) : ?>
			<span class="nt-photo ad-media--empty"><span class="ad-media__msg"><?php echo esc_html( $afoideli_tp_l['pending'] ); ?></span></span>
<?php endif; ?>
<?php foreach ( $afoideli_tp_gallery as $afoideli_tp_i => $afoideli_tp_photo ) : ?>
			<a class="nt-photo" href="<?php echo esc_url( $afoideli_tp_photo['url'] ); ?>" aria-haspopup="dialog" data-caption="<?php echo esc_attr( $afoideli_tp_photo['caption'] ); ?>">
				<img src="<?php echo esc_url( $afoideli_tp_photo['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_tp_photo['url'], $afoideli_tp_photo['width'], $afoideli_tp_sizes['gallery'], 0 !== $afoideli_tp_i ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?><?php echo $afoideli_tp_photo['width'] > 0 ? ' width="' . esc_attr( (string) $afoideli_tp_photo['width'] ) . '" height="' . esc_attr( (string) $afoideli_tp_photo['height'] ) . '"' : ''; ?> alt="<?php echo esc_attr( $afoideli_tp_photo['alt'] ); ?>" decoding="async"<?php echo 0 === $afoideli_tp_i ? ' fetchpriority="high"' : ' loading="lazy"'; ?><?php echo '' !== $afoideli_tp_photo['position'] ? ' style="object-position:' . esc_attr( $afoideli_tp_photo['position'] ) . '"' : ''; ?>>
				<span class="nt-zoom"><span class="ad-sr"><?php echo esc_html( $afoideli_tp_l['enlarge'] ); ?></span><?php echo $afoideli_tp_icons['enlarge']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></span>
			</a>
<?php endforeach; ?>
		</div>
<?php if ( $afoideli_tp_many || '' !== $afoideli_tp_caption ) : ?>
		<figcaption class="nt-bar">
	<?php if ( $afoideli_tp_many ) : ?>
			<div class="nt-thumbs" hidden><?php foreach ( $afoideli_tp_gallery as $afoideli_tp_i => $afoideli_tp_photo ) : ?><button type="button" aria-label="<?php echo esc_attr( '' !== $afoideli_tp_photo['alt'] ? $afoideli_tp_photo['alt'] : sprintf( '%02d', $afoideli_tp_i + 1 ) ); ?>" aria-current="<?php echo 0 === $afoideli_tp_i ? 'true' : 'false'; ?>" data-slide="<?php echo esc_attr( (string) $afoideli_tp_i ); ?>"><img src="<?php echo esc_url( $afoideli_tp_photo['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_tp_photo['url'], $afoideli_tp_photo['width'], $afoideli_tp_sizes['thumb'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?><?php echo $afoideli_tp_photo['width'] > 0 ? ' width="' . esc_attr( (string) $afoideli_tp_photo['width'] ) . '" height="' . esc_attr( (string) $afoideli_tp_photo['height'] ) . '"' : ''; ?> alt="" decoding="async" loading="lazy"></button><?php endforeach; ?></div>
	<?php endif; ?>
			<span class="type-caption nt-subject"><?php echo esc_html( $afoideli_tp_caption ); ?></span>
	<?php if ( $afoideli_tp_many ) : ?>
			<div class="nt-arrows" hidden>
				<button type="button" class="nt-icon" aria-label="<?php echo esc_attr( $afoideli_tp_l['prev'] ); ?>" data-step="-1"><?php echo $afoideli_tp_icons['prev']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				<span class="type-caption ad-tech" role="status" aria-atomic="true"><?php echo esc_html( $afoideli_tp_count ); ?></span>
				<button type="button" class="nt-icon" aria-label="<?php echo esc_attr( $afoideli_tp_l['next'] ); ?>" data-step="1"><?php echo $afoideli_tp_icons['next']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			</div>
	<?php endif; ?>
		</figcaption>
<?php endif; ?>
<?php if ( array() !== $afoideli_tp_gallery ) : ?>
		<dialog class="nt-viewer" aria-label="<?php echo esc_attr( $afoideli_tp_l['gallery'] ); ?>" aria-modal="true">
			<div class="nt-bar"><span class="type-body nt-subject"><?php echo esc_html( $afoideli_tp_caption ); ?></span><button type="button" class="nt-icon" aria-label="<?php echo esc_attr( $afoideli_tp_l['close'] ); ?>" data-close autofocus><?php echo $afoideli_tp_icons['close']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button></div>
			<div class="nt-plate"></div>
	<?php if ( $afoideli_tp_many ) : ?>
			<div class="nt-arrows" hidden>
				<button type="button" class="nt-icon" aria-label="<?php echo esc_attr( $afoideli_tp_l['prev'] ); ?>" data-step="-1"><?php echo $afoideli_tp_icons['prev']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				<span class="type-caption ad-tech" role="status" aria-atomic="true"><?php echo esc_html( $afoideli_tp_count ); ?></span>
				<button type="button" class="nt-icon" aria-label="<?php echo esc_attr( $afoideli_tp_l['next'] ); ?>" data-step="1"><?php echo $afoideli_tp_icons['next']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			</div>
	<?php endif; ?>
		</dialog>
<?php endif; ?>
	</figure>
	<div class="nt-story">
		<div class="nt-bar">
			<p class="type-brand-label nt-maker"><a href="<?php echo esc_url( afoideli_url( $afoideli_tp_m['brand']['path'] ) ); ?>"><?php echo esc_html( $afoideli_tp_m['brand']['name'] ); ?></a><?php echo null !== $afoideli_tp_m['category'] ? ' · ' . esc_html( $afoideli_tp_m['category']['name'] ) : ''; ?></p>
		</div>
		<h1 class="type-h1" id="collection-title"><?php echo esc_html( $afoideli_tp_m['name'] ); ?></h1>
<?php if ( '' !== $afoideli_tp_m['summary'] ) : ?>
		<p class="type-body-lg nt-summary"><?php echo esc_html( afoideli_family_nbsp( $afoideli_tp_m['summary'] ) ); ?></p>
<?php endif; ?>
<?php if ( array() !== $afoideli_tp_fin['list'] ) : ?>
		<section id="finishes" aria-labelledby="finishes-title">
			<div class="nt-bar nt-selected">
				<h2 class="type-eyebrow" id="finishes-title"><?php echo esc_html( $afoideli_tp_l['finishes'] ); ?> <span class="ad-tech">(<?php echo esc_html( (string) count( $afoideli_tp_fin['list'] ) ); ?>)</span></h2>
				<span class="type-body-sm nt-metal" role="status"></span>
			</div>
			<fieldset class="nt-metals"<?php echo $afoideli_tp_fin['filter'] ? '' : ' disabled'; ?>>
				<legend class="ad-sr"><?php echo esc_html( $afoideli_tp_l['finish'] ); ?></legend>
	<?php if ( $afoideli_tp_fin['filter'] ) : ?>
				<label class="nt-all" hidden><input type="radio" name="metal" value="" checked><span class="type-eyebrow"><?php echo esc_html( $afoideli_tp_l['all'] ); ?></span></label>
	<?php endif; ?>
	<?php foreach ( $afoideli_tp_fin['list'] as $afoideli_tp_finish ) : ?>
				<label title="<?php echo esc_attr( $afoideli_tp_finish['name'] ); ?>">
		<?php if ( $afoideli_tp_fin['filter'] ) : ?>
					<input type="radio" name="metal" value="<?php echo esc_attr( $afoideli_tp_finish['id'] ); ?>" hidden>
		<?php endif; ?>
					<span class="nt-disc<?php echo '' === $afoideli_tp_finish['swatch'] ? ' ad-media--empty' : ''; ?>"><?php if ( '' !== $afoideli_tp_finish['swatch'] ) : ?><img src="<?php echo esc_url( $afoideli_tp_finish['swatch'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_tp_finish['swatch'], 0, $afoideli_tp_sizes['disc'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> width="300" height="300" alt="" decoding="async" loading="lazy"><?php else : ?><span class="ad-media__msg"><?php echo esc_html( $afoideli_tp_l['pending'] ); ?></span><?php endif; ?></span>
					<span class="nt-alias"><?php echo esc_html( $afoideli_tp_finish['name'] ); ?></span>
		<?php if ( '' !== $afoideli_tp_finish['mark'] ) : ?>
					<span class="type-caption ad-tech nt-key"><?php echo esc_html( $afoideli_tp_finish['mark'] ); ?></span>
		<?php endif; ?>
					<span class="nt-tick"><?php echo $afoideli_tp_icons['check']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</label>
	<?php endforeach; ?>
			</fieldset>
		</section>
<?php endif; ?>
<?php if ( array() !== $afoideli_tp_m['models'] ) : ?>
		<div class="nt-bar nt-actions">
			<a class="ad-btn ad-btn--primary" href="#products"><span><span class="nt-verb"><?php echo esc_html( $afoideli_tp_l['explore'] ); ?></span><?php echo esc_html( $afoideli_tp_l['models_word'] ); ?> (<span class="nt-total"><?php echo esc_html( (string) $afoideli_tp_m['count'] ); ?></span>)</span></a>
		</div>
<?php endif; ?>
	</div>
</div>
<?php if ( array() !== $afoideli_tp_m['nav'] ) : ?>
<nav class="section-nav nt-nav" aria-label="<?php echo esc_attr( $afoideli_tp_l['nav'] ); ?>" data-afd="SectionNav" data-afd-i="0">
	<?php foreach ( $afoideli_tp_m['nav'] as $afoideli_tp_i => $afoideli_tp_link ) : ?>
	<a href="#<?php echo esc_attr( $afoideli_tp_link[0] ); ?>"<?php echo 0 === $afoideli_tp_i ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $afoideli_tp_link[1] ); ?></a>
	<?php endforeach; ?>
</nav>
<?php endif; ?>
<?php if ( array() !== $afoideli_tp_m['models'] ) : ?>
<section id="products" class="shell nt-catalogue" aria-labelledby="products-title" data-card-sizes="auto, <?php echo esc_attr( $afoideli_tp_sizes['card'] ); ?>">
	<div class="nt-bar nt-heading">
		<h2 class="type-h2" id="products-title"><?php echo esc_html( $afoideli_tp_l['models'] ); ?> <span class="nt-total ad-tech"><?php echo esc_html( (string) $afoideli_tp_m['count'] ); ?></span></h2>
		<label class="nt-search" hidden>
			<?php echo $afoideli_tp_icons['search']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="ad-sr"><?php echo esc_html( $afoideli_tp_l['find'] ); ?></span>
			<input type="search" class="type-body" placeholder="<?php echo esc_attr( $afoideli_tp_l['find'] ); ?>" name="cod" aria-controls="nt-results" spellcheck="false" autocomplete="off">
		</label>
	</div>
	<?php if ( $afoideli_tp_finder ) : ?>
	<div class="nt-filters" hidden>
		<?php
		foreach ( array( 'kind' => 'typ', 'mount' => 'mnt', 'reach' => 'prj', 'finish' => 'fin' ) as $afoideli_tp_filter => $afoideli_tp_key ) :
			if ( array() === $afoideli_tp_filters[ $afoideli_tp_filter ] ) {
				continue;
			}
			?>
		<label class="nt-select">
			<span class="ad-sr"><?php echo esc_html( $afoideli_tp_names[ $afoideli_tp_filter ] ); ?></span>
			<select name="<?php echo esc_attr( $afoideli_tp_key ); ?>" data-filter="<?php echo esc_attr( $afoideli_tp_filter ); ?>" class="type-body-sm" aria-controls="nt-results"><option value=""><?php echo esc_html( $afoideli_tp_names[ $afoideli_tp_filter ] ); ?></option><?php foreach ( $afoideli_tp_filters[ $afoideli_tp_filter ] as $afoideli_tp_option ) : ?><option value="<?php echo esc_attr( $afoideli_tp_option['value'] ); ?>"><?php echo esc_html( $afoideli_tp_option['label'] ); ?></option><?php endforeach; ?></select>
			<?php echo $afoideli_tp_icons['chev']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</label>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
	<div class="nt-bar nt-state">
		<p role="status" aria-atomic="true" class="type-body-sm" data-one="<?php echo esc_attr( $afoideli_tp_l['one'] ); ?>" data-many="<?php echo esc_attr( $afoideli_tp_l['many'] ); ?>">
			<span class="nt-count"></span><?php if ( '' !== $afoideli_tp_m['photo'] ) : ?><span class="nt-chrome"><?php echo esc_html( sprintf( $afoideli_tp_l['photo_finish'], $afoideli_tp_m['photo'] ) ); ?></span><?php endif; ?>
		</p>
		<button type="button" class="ad-btn nt-clear" hidden><?php echo esc_html( $afoideli_tp_l['clear'] ); ?></button>
	</div>
	<p class="type-body nt-empty" role="status" hidden><?php echo $afoideli_tp_icons['info']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( $afoideli_tp_l['empty'] ); ?></p>
	<div id="nt-results">
	<?php
	foreach ( $afoideli_tp_m['groups'] as $afoideli_tp_group ) :
		$afoideli_tp_size = count( $afoideli_tp_group['models'] );
		?>
		<section class="nt-group nt-<?php echo esc_attr( $afoideli_tp_group['id'] ); ?><?php echo $afoideli_tp_size <= 2 ? ' nt-pair' : ''; ?>" id="products-<?php echo esc_attr( $afoideli_tp_group['id'] ); ?>" aria-labelledby="products-<?php echo esc_attr( $afoideli_tp_group['id'] ); ?>-title">
			<h3 class="type-h3" id="products-<?php echo esc_attr( $afoideli_tp_group['id'] ); ?>-title"><?php echo esc_html( $afoideli_tp_group['name'] ); ?> <span class="type-body-sm ad-tech"><?php echo esc_html( (string) $afoideli_tp_size ); ?></span></h3>
			<ul class="nt-grid" id="grid-<?php echo esc_attr( $afoideli_tp_group['id'] ); ?>">
		<?php
		foreach ( $afoideli_tp_group['models'] as $afoideli_tp_index ) :
			$afoideli_tp_item  = $afoideli_tp_m['models'][ $afoideli_tp_index ];
			$afoideli_tp_codes = array_filter(
				array_merge(
					array( $afoideli_tp_item['reference'] ),
					null !== $afoideli_tp_item['built'] ? array( $afoideli_tp_item['built']['code'] ) : array()
				),
				'strlen'
			);
			$afoideli_tp_total = count( $afoideli_tp_item['finishes'] );
			$afoideli_tp_tally = sprintf( 1 === $afoideli_tp_total ? $afoideli_tp_l['finish_one'] : $afoideli_tp_l['finish_many'], $afoideli_tp_total );
			?>
				<li class="nt-item" id="<?php echo esc_attr( $afoideli_tp_item['id'] ); ?>" data-kind="<?php echo esc_attr( $afoideli_tp_item['kind'] ); ?>" data-mount="<?php echo esc_attr( $afoideli_tp_item['mount'] ); ?>" data-reach="<?php echo esc_attr( $afoideli_tp_item['reach'] ); ?>"<?php echo '' !== $afoideli_tp_item['shown_name'] ? ' data-shown="' . esc_attr( $afoideli_tp_item['shown_name'] ) . '"' : ''; ?>>
					<article class="ad-card ad-card--model">
			<?php if ( '' !== $afoideli_tp_item['image']['url'] ) : ?>
						<div class="ad-card__media">
							<div class="ad-media ad-media--1x1<?php echo $afoideli_tp_item['contain'] ? ' ad-media--contain' : ''; ?>"><img src="<?php echo esc_url( $afoideli_tp_item['image']['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_tp_item['image']['url'], $afoideli_tp_item['image']['width'], $afoideli_tp_sizes['card'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?><?php echo $afoideli_tp_item['image']['width'] > 0 ? ' width="' . esc_attr( (string) $afoideli_tp_item['image']['width'] ) . '" height="' . esc_attr( (string) $afoideli_tp_item['image']['height'] ) . '"' : ''; ?> alt="<?php echo esc_attr( $afoideli_tp_item['image']['alt'] ); ?>" decoding="async" loading="lazy"></div>
							<button type="button" class="ad-savebtn site-savebtn" aria-pressed="false" aria-label="<?php echo esc_attr( $afoideli_tp_l['save'] . ' · ' . $afoideli_tp_item['reference'] ); ?>" data-afd="SaveToggle" data-afd-i="<?php echo esc_attr( (string) $afoideli_tp_item['save'] ); ?>" hidden><?php echo $afoideli_tp_icons['plus']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
						</div>
			<?php endif; ?>
						<div class="ad-card__body">
							<h4 class="ad-card__name">
			<?php if ( '' !== $afoideli_tp_item['heading'] && $afoideli_tp_item['heading'] !== $afoideli_tp_item['reference'] ) : ?>
								<span class="nt-type"><?php echo esc_html( $afoideli_tp_item['heading'] ); ?></span>
			<?php endif; ?>
								<a href="<?php echo esc_url( afoideli_url( $afoideli_tp_item['path'] ) ); ?>" class="ad-tech ad-card__reference"><?php echo $afoideli_tp_name( $afoideli_tp_item['reference'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the helper. ?></a>
							</h4>
			<?php if ( null !== $afoideli_tp_item['projection'] ) : ?>
							<p class="type-caption nt-projection"><?php echo esc_html( $afoideli_tp_item['projection']['label'] ); ?> <span class="ad-tech"><?php echo esc_html( afoideli_family_nbsp( $afoideli_tp_item['projection']['value'] ) ); ?></span></p>
			<?php elseif ( null !== $afoideli_tp_item['length'] ) : ?>
							<p class="type-caption nt-projection"><?php echo esc_html( $afoideli_tp_item['length']['label'] ); ?> <span class="ad-tech"><?php echo esc_html( afoideli_family_nbsp( $afoideli_tp_item['length']['value'] ) ); ?></span></p>
			<?php endif; ?>
			<?php if ( '' === $afoideli_tp_item['image']['url'] ) : ?>
							<button type="button" class="ad-btn ad-btn--secondary nt-cardsave" aria-pressed="false" data-afd="SaveToggle" data-afd-i="<?php echo esc_attr( (string) $afoideli_tp_item['save'] ); ?>" hidden><span><?php echo esc_html( $afoideli_tp_l['save'] ); ?></span></button>
			<?php endif; ?>
						</div>
					</article>
			<?php if ( $afoideli_tp_total > 0 || null !== $afoideli_tp_item['built'] || null !== $afoideli_tp_item['waste'] || null !== $afoideli_tp_item['designer'] ) : ?>
					<details class="nt-list">
						<summary class="type-body-sm"><?php echo esc_html( $afoideli_tp_total > 0 ? $afoideli_tp_tally : $afoideli_tp_l['technical'] ); ?></summary>
						<div class="type-body-sm nt-extra"><?php
						if ( null !== $afoideli_tp_item['built'] ) {
							echo '<p class="nt-built">' . esc_html( $afoideli_tp_item['built']['label'] ) . ' <span>' . esc_html( $afoideli_tp_item['built']['code'] ) . '</span></p>';
						}
						if ( null !== $afoideli_tp_item['waste'] ) {
							echo '<p class="nt-waste">' . esc_html( $afoideli_tp_item['waste']['value'] ) . '</p>';
						}
						if ( null !== $afoideli_tp_item['designer'] ) {
							echo '<p class="nt-design">' . esc_html( $afoideli_tp_item['designer']['label'] . ' · ' . $afoideli_tp_item['designer']['value'] ) . '</p>';
						}
						?></div>
				<?php if ( $afoideli_tp_total > 0 ) : ?>
						<div class="ad-tablewrap" role="region" aria-label="<?php echo esc_attr( $afoideli_tp_item['code_head'] . ' · ' . $afoideli_tp_item['reference'] ); ?>" tabindex="0">
							<table class="ad-table">
								<caption class="ad-sr"><?php echo esc_html( $afoideli_tp_item['reference'] . ' · ' . $afoideli_tp_l['finishes'] ); ?></caption>
								<thead><tr><th scope="col"><?php echo esc_html( $afoideli_tp_l['finish'] ); ?></th><th scope="col"><?php echo esc_html( $afoideli_tp_item['code_head'] ); ?></th></tr></thead>
								<tbody>
					<?php foreach ( $afoideli_tp_item['finishes'] as $afoideli_tp_option ) : ?>
									<tr data-finish="<?php echo esc_attr( $afoideli_tp_option['id'] ); ?>"<?php
									$afoideli_tp_variant = $afoideli_tp_option['photo'];
									if ( null !== $afoideli_tp_variant ) {
										echo ' data-photo="' . esc_url( $afoideli_tp_variant['url'] ) . '"';
										echo afoideli_family_srcset_data( 'photo-srcset', $afoideli_tp_variant['url'], $afoideli_tp_variant['width'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
										echo ' data-width="' . esc_attr( (string) $afoideli_tp_variant['width'] ) . '" data-height="' . esc_attr( (string) $afoideli_tp_variant['height'] ) . '"';
										echo ' data-alt="' . esc_attr( $afoideli_tp_variant['alt'] ) . '"';
									}
									?>><th scope="row"><?php echo esc_html( $afoideli_tp_option['name'] ); ?></th><td><?php echo esc_html( $afoideli_tp_option['code'] ); ?></td></tr>
					<?php endforeach; ?>
								</tbody>
							</table>
						</div>
				<?php endif; ?>
					</details>
				<?php if ( $afoideli_tp_total > 0 ) : ?>
					<button type="button" class="nt-quick type-body-sm" aria-haspopup="dialog" aria-controls="quick" hidden>
						<span class="nt-default"><?php echo esc_html( $afoideli_tp_tally ); ?></span><span class="nt-match ad-tech" hidden></span><span class="ad-sr"> · <?php echo esc_html( $afoideli_tp_item['reference'] ); ?></span><?php echo $afoideli_tp_icons['plus']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
				<?php endif; ?>
			<?php endif; ?>
				</li>
		<?php endforeach; ?>
			</ul>
			<button type="button" class="ad-btn nt-more" aria-controls="grid-<?php echo esc_attr( $afoideli_tp_group['id'] ); ?>" aria-expanded="false" hidden>
				<span class="nt-show"><?php echo esc_html( $afoideli_tp_l['show_all'] ); ?> (<span><?php echo esc_html( (string) $afoideli_tp_size ); ?></span>)</span>
				<span class="nt-less"><?php echo esc_html( $afoideli_tp_l['show_fewer'] ); ?></span>
			</button>
		</section>
	<?php endforeach; ?>
	</div>
</section>
<dialog id="quick" class="nt-quickview" aria-modal="true" aria-labelledby="quick-title">
	<div class="nt-bar nt-qbar">
		<span class="type-brand-label"><?php echo esc_html( $afoideli_tp_m['brand']['name'] . ' · ' . $afoideli_tp_m['name'] ); ?></span><button type="button" class="nt-icon" aria-label="<?php echo esc_attr( $afoideli_tp_l['close'] ); ?>" data-close autofocus><?php echo $afoideli_tp_icons['close']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	</div>
	<div class="nt-qgrid">
		<div class="nt-qmedia">
			<div class="ad-media ad-media--1x1 ad-media--contain"></div>
			<p class="type-caption" data-pattern="<?php echo esc_attr( $afoideli_tp_l['in_photo'] ); ?>" hidden></p>
		</div>
		<div class="nt-info">
			<p class="type-h3" id="quick-title"></p>
			<a class="nt-product ad-arrowlink ad-tech" href="#products"></a>
			<div class="nt-meta type-body-sm"></div>
			<label class="nt-picker">
				<span class="type-eyebrow"><?php echo esc_html( $afoideli_tp_l['finish'] ); ?></span>
				<span class="nt-select"><span class="nt-pickimg"></span><select name="variant" class="type-body"></select><?php echo $afoideli_tp_icons['chev']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</label>
			<dl class="nt-codes" aria-live="polite" aria-atomic="true">
				<div><dt class="type-caption"></dt><dd class="type-fact ad-tech"></dd></div>
				<div><dt class="type-caption"></dt><dd class="type-fact ad-tech"></dd></div>
			</dl>
			<div class="nt-bar nt-qactions">
				<a class="ad-btn ad-btn--primary" href="#enquiry"><?php echo esc_html( $afoideli_tp_l['enquire'] ); ?></a>
				<button type="button" class="ad-btn ad-btn--secondary nt-copy"><?php echo esc_html( $afoideli_tp_l['copy'] ); ?></button>
			</div>
			<div role="status" class="type-body-sm">
				<p class="nt-done" hidden><?php echo $afoideli_tp_icons['check']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $afoideli_tp_l['copied'] ); ?></p>
				<label class="nt-manual" hidden><?php echo esc_html( $afoideli_tp_l['manual'] ); ?><textarea readonly rows="3"></textarea></label>
			</div>
		</div>
	</div>
</dialog>
<?php endif; ?>
<div class="shell nt-end">
<?php
if ( array() !== $afoideli_tp_m['facts'] || null !== $afoideli_tp_m['technical'] || array() !== $afoideli_tp_m['downloads'] ) :
	$afoideli_tp_tech = $afoideli_tp_m['technical'];
	?>
	<section id="documents" aria-labelledby="documents-title">
		<h2 class="type-h2" id="documents-title"><?php echo esc_html( $afoideli_tp_l['details'] ); ?></h2>
	<?php if ( array() !== $afoideli_tp_m['facts'] || null !== $afoideli_tp_tech ) : ?>
		<details class="nt-facts">
			<summary class="type-body"><?php echo esc_html( $afoideli_tp_l['technical'] ); ?><?php echo $afoideli_tp_icons['plus']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
		<?php if ( array() !== $afoideli_tp_m['facts'] ) : ?>
			<ul class="type-body-sm">
			<?php foreach ( $afoideli_tp_m['facts'] as $afoideli_tp_line ) : ?>
				<li><?php echo esc_html( afoideli_family_nbsp( $afoideli_tp_line ) ); ?></li>
			<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<?php
		if ( null !== $afoideli_tp_tech ) :
			$afoideli_tp_cols   = array_values( (array) ( $afoideli_tp_tech['columns'] ?? array() ) );
			$afoideli_tp_source = afoideli_family_text( $afoideli_tp_tech['source'] ?? '', $afoideli_tp_lang );
			?>
			<div class="ad-tablewrap" tabindex="0" role="region" aria-label="<?php echo esc_attr( $afoideli_tp_l['technical'] ); ?>"><table class="ad-table ad-table--tech"><caption class="ad-sr"><?php echo esc_html( $afoideli_tp_l['technical'] ); ?></caption><thead><tr><th scope="col"><?php echo esc_html( $afoideli_tp_l['property'] ); ?></th><?php foreach ( $afoideli_tp_cols as $afoideli_tp_col ) : ?><th scope="col"><?php echo esc_html( afoideli_family_nbsp( afoideli_family_text( $afoideli_tp_col, $afoideli_tp_lang ) ) ); ?></th><?php endforeach; ?></tr></thead><tbody>
			<?php
			foreach ( (array) $afoideli_tp_tech['rows'] as $afoideli_tp_row ) :
				if ( ! is_array( $afoideli_tp_row ) ) {
					continue;
				}
				$afoideli_tp_values = array_values( (array) ( $afoideli_tp_row['values'] ?? array() ) );
				?>
				<tr><th scope="row"><?php echo esc_html( afoideli_family_text( $afoideli_tp_row['label'] ?? '', $afoideli_tp_lang ) ); ?></th>
				<?php if ( ! empty( $afoideli_tp_row['span'] ) ) : ?>
					<td colspan="<?php echo esc_attr( (string) max( 1, count( $afoideli_tp_cols ) ) ); ?>"><?php echo esc_html( afoideli_family_nbsp( afoideli_family_text( $afoideli_tp_values[0] ?? '', $afoideli_tp_lang ) ) ); ?></td>
				<?php else : ?>
					<?php foreach ( $afoideli_tp_cols as $afoideli_tp_i => $afoideli_tp_col ) : ?><td><?php echo esc_html( afoideli_family_nbsp( afoideli_family_text( $afoideli_tp_values[ $afoideli_tp_i ] ?? '', $afoideli_tp_lang ) ) ); ?></td><?php endforeach; ?>
				<?php endif; ?>
				</tr>
			<?php endforeach; ?>
			</tbody></table></div>
			<?php if ( '' !== $afoideli_tp_source ) : ?>
			<p class="ad-caption"><?php echo esc_html( afoideli_word( $afoideli_tp_lang, 'site.common.source', $afoideli_tp_en ? 'Source' : 'Πηγή' ) . ': ' . afoideli_family_nbsp( $afoideli_tp_source ) ); ?></p>
			<?php endif; ?>
		<?php endif; ?>
		</details>
	<?php endif; ?>
	<?php if ( array() !== $afoideli_tp_m['downloads'] ) : ?>
		<ul class="ad-downloads">
		<?php
		foreach ( $afoideli_tp_m['downloads'] as $afoideli_tp_file ) :
			$afoideli_tp_label = afoideli_family_text( $afoideli_tp_file['label'] ?? '', $afoideli_tp_lang );
			$afoideli_tp_type  = is_string( $afoideli_tp_file['type'] ?? null ) ? $afoideli_tp_file['type'] : '';
			$afoideli_tp_meta  = implode( ' · ', array_filter( array( $afoideli_tp_type, is_string( $afoideli_tp_file['source'] ?? null ) ? $afoideli_tp_file['source'] : '' ), 'strlen' ) );
			$afoideli_tp_key   = afoideli_family_file_key( $afoideli_tp_file );
			$afoideli_tp_url   = is_string( $afoideli_tp_file['file'] ?? null ) && '' !== $afoideli_tp_file['file'] ? afoideli_family_media( $afoideli_tp_file['file'] ) : '';
			?>
			<li class="ad-download">
				<div><p class="ad-download__name"><?php echo esc_html( $afoideli_tp_label ); ?></p><?php echo '' !== $afoideli_tp_meta ? '<p class="ad-download__meta">' . esc_html( $afoideli_tp_meta ) . '</p>' : ''; ?></div>
			<?php if ( '' !== $afoideli_tp_url && 'request' !== ( $afoideli_tp_file['status'] ?? '' ) ) : ?>
				<a class="ad-btn ad-btn--ghost" href="<?php echo esc_url( $afoideli_tp_url ); ?>"><?php echo esc_html( afoideli_word( $afoideli_tp_lang, 'ds.download', $afoideli_tp_en ? 'Download' : 'Λήψη' ) ); ?><span class="ad-sr"> · <?php echo esc_html( $afoideli_tp_label ); ?></span></a>
			<?php else : ?>
				<a class="ad-btn ad-btn--ghost" href="<?php echo esc_url( afoideli_url( $afoideli_tp_m['path'] . '?' . http_build_query( array( 'doc' => $afoideli_tp_key ), '', '&', PHP_QUERY_RFC3986 ) . '#enquiry' ) ); ?>" data-file="<?php echo esc_attr( $afoideli_tp_key ); ?>" data-label="<?php echo esc_attr( $afoideli_tp_label . ( '' !== $afoideli_tp_type ? ' (' . $afoideli_tp_type . ')' : '' ) ); ?>"><?php echo esc_html( $afoideli_tp_l['request'] ); ?><span class="ad-sr"> · <?php echo esc_html( $afoideli_tp_label ); ?></span></a>
			<?php endif; ?>
			</li>
		<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	</section>
<?php endif; ?>
	<section id="showrooms" class="fb-tile-help__col fb-tile-help__col--showrooms" aria-labelledby="showrooms-title"><p class="kicker"><?php echo esc_html( afoideli_word( $afoideli_tp_lang, 'site.showrooms.destinations', $afoideli_tp_en ? 'Two destinations in Athens' : 'Δύο προορισμοί στην Αθήνα' ) ); ?></p><h2 id="showrooms-title"><?php echo esc_html( afoideli_word( $afoideli_tp_lang, 'site.common.showrooms', 'Showrooms' ) ); ?></h2><a class="ad-arrowlink" href="<?php echo esc_url( afoideli_url( $afoideli_tp_en ? '/en/showrooms' : '/showrooms' ) ); ?>"><span><?php echo esc_html( afoideli_word( $afoideli_tp_lang, 'site.showrooms.planVisit', $afoideli_tp_en ? 'Book a visit' : 'Κλείστε ραντεβού' ) ); ?></span><?php echo $afoideli_tp_icons['arrow']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></section>
</div>
<?php
$afoideli_band = $afoideli_tp_m['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
