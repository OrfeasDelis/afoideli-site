<?php
/**
 * The main element of a tap collection's page (docs/design/pages/TAP_COLLECTION.md), printed from its model
 * (afoideli_tapcoll_model() in inc/tap-collection.php). v2 (D-182): the structure and class names are those of the
 * approved v2 proposal (docs/design/proposals/tap-collection/, pull request #109); every text and number comes from the
 * records, every interface word from afoideli_tapcoll_labels() or the site's messages. Without script the page is
 * complete: the finishes with the featured model's codes, every model with its type, its facts and its table of
 * finishes and codes, the files and their requests are in this HTML.
 *
 * Expects $afoideli_tapcoll, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_tp_m     = $afoideli_tapcoll;
$afoideli_tp_l     = $afoideli_tp_m['labels'];
$afoideli_tp_lang  = $afoideli_tp_m['lang'];
$afoideli_tp_en    = 'en' === $afoideli_tp_lang;
$afoideli_tp_sizes = afoideli_tp_sizes();
$afoideli_tp_study = $afoideli_tp_m['study'];
$afoideli_tp_lead  = $afoideli_tp_m['lead'];

$afoideli_tp_icons = array(
	'prev'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M19 12H5M11 6l-6 6 6 6"></path></svg>',
	'next'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>',
	'close'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 6l12 12M18 6 6 18"></path></svg>',
	'expand' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M14 4h6v6M20 4l-7 7M10 20H4v-6M4 20l7-7"></path></svg>',
	'out'    => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M7 17 17 7M9 7h8v8"></path></svg>',
	'down'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 5v14M6 13l6 6 6-6"></path></svg>',
);

/**
 * A reference with a break opportunity before each «+» («5002E013B<wbr> + 4400M111A»), escaped.
 *
 * @param string $name A reference.
 * @return string HTML.
 */
$afoideli_tp_ref = static function ( $name ) {
	return implode( '<wbr> + ', array_map( 'esc_html', array_map( 'trim', explode( '+', $name ) ) ) );
};

/**
 * An <img> of a picture of the store, with its widths, sizes, dimensions and alternative text.
 *
 * @param array  $picture url, width, height, alt.
 * @param string $sizes   The slot's sizes.
 * @param bool   $lazy    Lazy, or the page's first picture.
 * @param string $alt     Overrides the picture's alternative text when given.
 * @return string HTML.
 */
$afoideli_tp_img = static function ( $picture, $sizes, $lazy = true, $alt = null ) {
	$width = (int) ( $picture['width'] ?? 0 );
	return '<img src="' . esc_url( $picture['url'] ) . '"' . afoideli_family_srcset_attrs( $picture['url'], $width, $sizes, $lazy )
		. ( $width > 0 ? ' width="' . esc_attr( (string) $width ) . '" height="' . esc_attr( (string) (int) ( $picture['height'] ?? 0 ) ) . '"' : '' )
		. ' alt="' . esc_attr( null !== $alt ? $alt : (string) ( $picture['alt'] ?? '' ) ) . '" decoding="async"' . ( $lazy ? ' loading="lazy"' : ' fetchpriority="high"' ) . '>';
};

$afoideli_tp_gallery = $afoideli_tp_m['gallery'];
$afoideli_tp_many    = count( $afoideli_tp_gallery ) > 1;
$afoideli_tp_trail   = afoideli_word( $afoideli_tp_lang, 'site.shell.breadcrumb', $afoideli_tp_en ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' );
$afoideli_tp_filters = $afoideli_tp_m['filters'];
$afoideli_tp_names   = array(
	'kind'   => $afoideli_tp_l['type'],
	'mount'  => $afoideli_tp_l['mount'],
	'reach'  => $afoideli_tp_l['projection'],
	'finish' => $afoideli_tp_l['finish'],
);
$afoideli_tp_counter = static function ( $index, $total ) use ( $afoideli_tp_l, $afoideli_tp_icons ) {
	return '<span class="s-counter"><button type="button" data-step="-1" aria-label="' . esc_attr( $afoideli_tp_l['prev'] ) . '">' . $afoideli_tp_icons['prev'] . '</button>'
		. '<span><span class="s-index">' . esc_html( (string) ( $index + 1 ) ) . '</span> / ' . esc_html( (string) $total ) . '</span>'
		. '<button type="button" data-step="1" aria-label="' . esc_attr( $afoideli_tp_l['next'] ) . '">' . $afoideli_tp_icons['next'] . '</button></span>';
};
$afoideli_tp_jump = array() !== $afoideli_tp_study['list'] ? array( '#range', $afoideli_tp_l['explore_fin'] ) : ( array() !== $afoideli_tp_m['models'] ? array( '#products', $afoideli_tp_l['explore'] . $afoideli_tp_l['models_word'] ) : null );
?><main id="main" class="site-main fb-collection fb-collection--fittings nt" data-afd="EnquirySiteProvider" data-afd-i="0" data-brand="<?php echo esc_attr( $afoideli_tp_m['brand']['name'] ); ?>" data-id="<?php echo esc_attr( $afoideli_tp_m['id'] ); ?>">
<div class="study">
	<div class="s-opening" data-pending="<?php echo esc_attr( $afoideli_tp_l['pending'] ); ?>">
		<nav class="s-crumb" aria-label="<?php echo esc_attr( $afoideli_tp_trail ); ?>">
<?php
foreach ( $afoideli_tp_m['crumbs'] as $afoideli_tp_i => $afoideli_tp_crumb ) :
	if ( null === $afoideli_tp_crumb['path'] ) :
		?>
			<span aria-current="page"><?php echo esc_html( $afoideli_tp_crumb['label'] ); ?></span>
		<?php
	else :
		?>
			<a href="<?php echo esc_url( afoideli_url( $afoideli_tp_crumb['path'] ) ); ?>"><?php echo esc_html( $afoideli_tp_crumb['label'] ); ?></a><span aria-hidden="true">/</span>
		<?php
	endif;
endforeach;
?>
		</nav>
		<div class="s-hero">
			<div class="s-name">
				<a class="s-maker s-label" href="<?php echo esc_url( afoideli_url( $afoideli_tp_m['brand']['path'] ) ); ?>"><?php echo esc_html( $afoideli_tp_m['brand']['name'] ); ?> <?php echo $afoideli_tp_icons['out']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></a>
				<h1 id="collection-title"><?php echo esc_html( $afoideli_tp_m['name'] ); ?></h1>
			</div>
			<div class="s-gallery" role="group" aria-label="<?php echo esc_attr( $afoideli_tp_l['gallery'] ); ?>">
<?php if ( array() === $afoideli_tp_gallery ) : ?>
				<figure><span class="s-view ad-media--empty"><span class="ad-media__msg"><?php echo esc_html( $afoideli_tp_l['pending'] ); ?></span></span></figure>
<?php endif; ?>
<?php foreach ( $afoideli_tp_gallery as $afoideli_tp_i => $afoideli_tp_photo ) : ?>
				<figure>
					<a class="s-view" href="<?php echo esc_url( $afoideli_tp_photo['url'] ); ?>" aria-haspopup="dialog" aria-label="<?php echo esc_attr( $afoideli_tp_l['enlarge'] . ( '' !== $afoideli_tp_photo['alt'] ? ' · ' . $afoideli_tp_photo['alt'] : '' ) ); ?>">
						<?php echo $afoideli_tp_img( $afoideli_tp_photo, $afoideli_tp_sizes['gallery'], 0 !== $afoideli_tp_i ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
						<span class="s-expand"><?php echo $afoideli_tp_icons['expand']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</a>
	<?php if ( $afoideli_tp_many || '' !== $afoideli_tp_photo['caption'] ) : ?>
					<figcaption class="s-caption"><span class="s-line"><?php echo esc_html( $afoideli_tp_photo['caption'] ); ?></span><?php echo $afoideli_tp_many ? $afoideli_tp_counter( $afoideli_tp_i, count( $afoideli_tp_gallery ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts. ?></figcaption>
	<?php endif; ?>
				</figure>
<?php endforeach; ?>
				<span class="s-live ad-sr" aria-live="polite"></span>
			</div>
			<div class="s-copy">
<?php if ( '' !== $afoideli_tp_m['summary'] ) : ?>
				<p class="s-description"><?php echo esc_html( afoideli_family_nbsp( $afoideli_tp_m['summary'] ) ); ?></p>
<?php endif; ?>
<?php if ( array() !== $afoideli_tp_lead ) : ?>
				<div class="s-facts"><?php foreach ( $afoideli_tp_lead as $afoideli_tp_line ) : ?><span><?php echo esc_html( $afoideli_tp_line ); ?></span><?php endforeach; ?></div>
<?php endif; ?>
<?php if ( null !== $afoideli_tp_jump ) : ?>
				<a class="s-jump" href="<?php echo esc_attr( $afoideli_tp_jump[0] ); ?>"><?php echo esc_html( $afoideli_tp_jump[1] ); ?> <?php echo $afoideli_tp_icons['down']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
<?php endif; ?>
			</div>
		</div>
	</div>
<?php if ( array() !== $afoideli_tp_gallery ) : ?>
	<dialog class="s-dialog s-full" id="s-full" aria-label="<?php echo esc_attr( $afoideli_tp_l['gallery'] ); ?>">
		<button type="button" class="s-close" aria-label="<?php echo esc_attr( $afoideli_tp_l['close'] ); ?>" data-close autofocus><?php echo $afoideli_tp_icons['close']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button><div class="s-plate"></div><div class="s-caption"><span class="s-line" aria-live="polite"></span><?php echo $afoideli_tp_many ? $afoideli_tp_counter( 0, count( $afoideli_tp_gallery ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts. ?></div>
	</dialog>
<?php endif; ?>
<?php
if ( array() !== $afoideli_tp_study['list'] ) :
	$afoideli_tp_item   = $afoideli_tp_study['model'];
	$afoideli_tp_chosen = null;
	foreach ( $afoideli_tp_study['list'] as $afoideli_tp_entry ) {
		if ( $afoideli_tp_entry['id'] === $afoideli_tp_study['finish'] ) {
			$afoideli_tp_chosen = $afoideli_tp_entry;
		}
	}
	?>
	<section id="range" class="s-section no-study" aria-labelledby="finishes-title">
	<?php if ( array() !== $afoideli_tp_m['nav'] ) : ?>
		<nav class="no-jumps" aria-label="<?php echo esc_attr( $afoideli_tp_l['nav'] ); ?>"><?php foreach ( $afoideli_tp_m['nav'] as $afoideli_tp_link ) : ?><a href="#<?php echo esc_attr( $afoideli_tp_link[0] ); ?>"><?php echo esc_html( $afoideli_tp_link[1] ); ?></a><?php endforeach; ?></nav>
	<?php endif; ?>
		<div class="no-stage<?php echo null === $afoideli_tp_item ? ' no-plain' : ''; ?>" id="finishes">
			<div class="no-name"><h2 id="finishes-title"><?php echo esc_html( $afoideli_tp_l['finishes'] ); ?></h2><?php echo '' !== $afoideli_tp_study['title'] ? '<p>' . esc_html( $afoideli_tp_study['title'] ) . '</p>' : ''; ?></div>
	<?php if ( null !== $afoideli_tp_item ) : ?>
			<div class="no-display" data-sizes="<?php echo esc_attr( $afoideli_tp_sizes['display'] ); ?>">
		<?php
		if ( null !== $afoideli_tp_chosen['photo'] ) {
			echo $afoideli_tp_img( $afoideli_tp_chosen['photo'], $afoideli_tp_sizes['display'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
		} elseif ( '' !== $afoideli_tp_chosen['swatch'] ) {
			echo '<span class="no-sample">' . $afoideli_tp_img( array( 'url' => $afoideli_tp_chosen['swatch'] ), $afoideli_tp_sizes['display'], true, $afoideli_tp_chosen['sample'] ?? '' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
		}
		?>
			</div>
	<?php endif; ?>
			<div class="no-tools">
	<?php if ( null === $afoideli_tp_item ) : ?>
				<ul class="no-swatches">
		<?php foreach ( $afoideli_tp_study['list'] as $afoideli_tp_entry ) : ?>
					<li data-finish="<?php echo esc_attr( $afoideli_tp_entry['id'] ); ?>"><?php if ( '' !== $afoideli_tp_entry['swatch'] ) : ?><img src="<?php echo esc_url( $afoideli_tp_entry['swatch'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_tp_entry['swatch'], 0, $afoideli_tp_sizes['disc'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> width="300" height="300" alt="" decoding="async" loading="lazy"><?php else : ?><span class="no-disc ad-media--empty"></span><?php endif; ?><span><?php echo esc_html( $afoideli_tp_entry['name'] ); ?><?php echo '' !== $afoideli_tp_entry['mark'] ? ' <small>' . esc_html( $afoideli_tp_entry['mark'] ) . '</small>' : ''; ?></span></li>
		<?php endforeach; ?>
				</ul>
	<?php else : ?>
				<fieldset><legend><?php echo esc_html( $afoideli_tp_l['finish'] ); ?></legend>
	<?php
	foreach ( $afoideli_tp_study['list'] as $afoideli_tp_entry ) :
		$afoideli_tp_photo = $afoideli_tp_entry['photo'];
		$afoideli_tp_data  = '';
		if ( null !== $afoideli_tp_item ) {
			$afoideli_tp_data .= ' data-code="' . esc_attr( $afoideli_tp_entry['code'] ) . '" data-href="' . esc_url( afoideli_url( $afoideli_tp_entry['href'] ) ) . '"';
			if ( null !== $afoideli_tp_photo ) {
				$afoideli_tp_data .= ' data-photo="' . esc_url( $afoideli_tp_photo['url'] ) . '"' . afoideli_family_srcset_data( 'photo-srcset', $afoideli_tp_photo['url'], (int) $afoideli_tp_photo['width'] ) . ' data-width="' . esc_attr( (string) (int) $afoideli_tp_photo['width'] ) . '" data-height="' . esc_attr( (string) (int) $afoideli_tp_photo['height'] ) . '" data-alt="' . esc_attr( $afoideli_tp_photo['alt'] ) . '"';
			} else {
				$afoideli_tp_data .= ' data-sample="' . esc_attr( $afoideli_tp_entry['sample'] ?? '' ) . '"';
			}
		}
		?>
					<label title="<?php echo esc_attr( $afoideli_tp_entry['name'] ); ?>"><input type="radio" name="no-finish" value="<?php echo esc_attr( $afoideli_tp_entry['id'] ); ?>" aria-label="<?php echo esc_attr( $afoideli_tp_entry['name'] . ( '' !== $afoideli_tp_entry['mark'] ? ' · ' . $afoideli_tp_entry['mark'] : '' ) ); ?>"<?php echo $afoideli_tp_entry['id'] === $afoideli_tp_study['finish'] ? ' checked' : ''; ?><?php echo $afoideli_tp_data; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>>
		<?php if ( '' !== $afoideli_tp_entry['swatch'] ) : ?>
						<img src="<?php echo esc_url( $afoideli_tp_entry['swatch'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_tp_entry['swatch'], 0, $afoideli_tp_sizes['disc'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> width="300" height="300" alt="" decoding="async" loading="lazy">
		<?php else : ?>
						<span class="no-disc ad-media--empty"></span>
		<?php endif; ?>
						<span><?php echo esc_html( '' !== $afoideli_tp_entry['mark'] ? $afoideli_tp_entry['mark'] : $afoideli_tp_entry['name'] ); ?></span></label>
	<?php endforeach; ?>
				</fieldset>
	<?php endif; ?>
	<?php if ( null !== $afoideli_tp_item ) : ?>
				<div role="status" aria-atomic="true">
					<p class="no-current"><?php echo esc_html( $afoideli_tp_chosen['name'] ); ?></p>
					<dl class="no-spec"><div><dt><?php echo esc_html( null !== $afoideli_tp_item['external'] ? $afoideli_tp_item['external']['label'] : $afoideli_tp_item['code_head'] ); ?></dt><dd class="no-code"><?php echo esc_html( $afoideli_tp_chosen['code'] ); ?></dd></div><?php if ( null !== $afoideli_tp_item['built'] ) : ?><div><dt><?php echo esc_html( $afoideli_tp_item['built']['label'] ); ?></dt><dd><?php echo esc_html( $afoideli_tp_item['built']['code'] ); ?></dd></div><?php endif; ?></dl>
				</div>
				<div class="no-actions">
					<a class="s-link no-article" href="<?php echo esc_url( afoideli_url( $afoideli_tp_chosen['href'] ) ); ?>" data-product="<?php echo esc_attr( $afoideli_tp_item['id'] ); ?>"><?php echo esc_html( sprintf( $afoideli_tp_l['view_model'], $afoideli_tp_item['mark'] ) ); ?></a>
					<button type="button" class="s-link no-board" hidden><?php echo esc_html( $afoideli_tp_l['board'] ); ?></button>
					<a class="s-link no-see" href="<?php echo esc_url( afoideli_url( $afoideli_tp_m['path'] . '?' . http_build_query( array( 'fin' => $afoideli_tp_study['finish'] ), '', '&', PHP_QUERY_RFC3986 ) . '#products' ) ); ?>"><?php echo esc_html( $afoideli_tp_l['apply_fin'] ); ?></a>
				</div>
				<p class="no-board-status type-body-sm" role="status" hidden></p>
	<?php endif; ?>
			</div>
		</div>
	</section>
<?php elseif ( array() !== $afoideli_tp_m['nav'] ) : ?>
	<nav class="no-jumps s-section" aria-label="<?php echo esc_attr( $afoideli_tp_l['nav'] ); ?>"><?php foreach ( $afoideli_tp_m['nav'] as $afoideli_tp_link ) : ?><a href="#<?php echo esc_attr( $afoideli_tp_link[0] ); ?>"><?php echo esc_html( $afoideli_tp_link[1] ); ?></a><?php endforeach; ?></nav>
<?php endif; ?>
<?php
if ( array() !== $afoideli_tp_m['models'] ) :
	$afoideli_tp_total = $afoideli_tp_m['count'];
	?>
	<section id="products" class="s-section no-models" aria-labelledby="products-title" data-card-sizes="auto, <?php echo esc_attr( $afoideli_tp_sizes['card'] ); ?>">
		<div class="no-head"><h2 id="products-title"><?php echo esc_html( $afoideli_tp_l['models'] ); ?></h2>
			<p role="status" aria-atomic="true" data-one="<?php echo esc_attr( $afoideli_tp_l['count_one'] ); ?>" data-many="<?php echo esc_attr( $afoideli_tp_l['count'] ); ?>"><span class="no-count"><?php echo esc_html( sprintf( 1 === $afoideli_tp_total ? $afoideli_tp_l['count_one'] : $afoideli_tp_l['count'], $afoideli_tp_total ) ); ?></span><span class="no-miss" hidden><?php echo esc_html( $afoideli_tp_l['empty'] ); ?></span></p></div>
		<div class="no-search" hidden>
			<label><?php echo esc_html( $afoideli_tp_l['find'] ); ?><input type="search" name="cod" autocomplete="off" spellcheck="false" aria-controls="nt-results"></label>
	<?php
	foreach ( array( 'kind' => 'typ', 'mount' => 'mnt', 'reach' => 'prj', 'finish' => 'fin' ) as $afoideli_tp_filter => $afoideli_tp_key ) :
		if ( array() === $afoideli_tp_filters[ $afoideli_tp_filter ] ) {
			continue;
		}
		?>
			<label><?php echo esc_html( $afoideli_tp_names[ $afoideli_tp_filter ] ); ?><select name="<?php echo esc_attr( $afoideli_tp_key ); ?>" data-filter="<?php echo esc_attr( $afoideli_tp_filter ); ?>" aria-controls="nt-results"><option value=""><?php echo esc_html( $afoideli_tp_l['all'] ); ?></option><?php foreach ( $afoideli_tp_filters[ $afoideli_tp_filter ] as $afoideli_tp_option ) : ?><option value="<?php echo esc_attr( $afoideli_tp_option['value'] ); ?>"><?php echo esc_html( $afoideli_tp_option['label'] ); ?></option><?php endforeach; ?></select></label>
	<?php endforeach; ?>
			<button class="s-link no-clear" type="button" hidden><?php echo esc_html( $afoideli_tp_l['clear'] ); ?></button>
		</div>
		<div class="no-groups" id="nt-results">
	<?php
	foreach ( $afoideli_tp_m['groups'] as $afoideli_tp_group ) :
		$afoideli_tp_size = count( $afoideli_tp_group['models'] );
		?>
			<section class="no-group nt-<?php echo esc_attr( $afoideli_tp_group['id'] ); ?>" id="products-<?php echo esc_attr( $afoideli_tp_group['id'] ); ?>" aria-labelledby="products-<?php echo esc_attr( $afoideli_tp_group['id'] ); ?>-title">
				<h3 id="products-<?php echo esc_attr( $afoideli_tp_group['id'] ); ?>-title"><?php echo esc_html( $afoideli_tp_group['name'] ); ?> <span><?php echo esc_html( (string) $afoideli_tp_size ); ?></span></h3>
				<ul id="grid-<?php echo esc_attr( $afoideli_tp_group['id'] ); ?>">
		<?php
		foreach ( $afoideli_tp_group['models'] as $afoideli_tp_index ) :
			$afoideli_tp_item  = $afoideli_tp_m['models'][ $afoideli_tp_index ];
			$afoideli_tp_count = count( $afoideli_tp_item['finishes'] );
			$afoideli_tp_tally = sprintf( 1 === $afoideli_tp_count ? $afoideli_tp_l['finish_one'] : $afoideli_tp_l['finish_many'], $afoideli_tp_count );
			?>
					<li class="no-card" id="<?php echo esc_attr( $afoideli_tp_item['id'] ); ?>" data-kind="<?php echo esc_attr( $afoideli_tp_item['kind'] ); ?>" data-mount="<?php echo esc_attr( $afoideli_tp_item['mount'] ); ?>" data-reach="<?php echo esc_attr( $afoideli_tp_item['reach'] ); ?>"<?php echo '' !== $afoideli_tp_item['shown_name'] ? ' data-shown="' . esc_attr( $afoideli_tp_item['shown_name'] ) . '"' : ''; ?>>
						<a class="no-product" href="<?php echo esc_url( afoideli_url( $afoideli_tp_item['path'] ) ); ?>">
							<figure><div<?php echo $afoideli_tp_item['contain'] ? '' : ' class="no-context"'; ?>>
			<?php if ( '' !== $afoideli_tp_item['image']['url'] ) : ?>
								<?php echo $afoideli_tp_img( $afoideli_tp_item['image'], $afoideli_tp_sizes['card'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
			<?php else : ?>
								<span class="ad-media__msg"><?php echo esc_html( $afoideli_tp_l['pending'] ); ?></span>
			<?php endif; ?>
							</div><?php echo '' !== $afoideli_tp_item['shown_name'] ? '<figcaption hidden>' . esc_html( sprintf( $afoideli_tp_l['in_photo'], $afoideli_tp_item['shown_name'] ) ) . '</figcaption>' : ''; ?></figure>
							<h4><?php echo esc_html( $afoideli_tp_item['type'] ); ?><?php echo '' !== $afoideli_tp_item['mark'] && $afoideli_tp_item['mark'] !== $afoideli_tp_item['type'] ? ' <span>' . esc_html( $afoideli_tp_item['mark'] ) . '</span>' : ''; ?></h4>
							<span class="no-ref"><?php echo $afoideli_tp_ref( $afoideli_tp_item['reference'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the helper. ?></span>
			<?php if ( null !== $afoideli_tp_item['projection'] ) : ?>
							<span class="no-proj"><?php echo esc_html( $afoideli_tp_item['projection']['label'] . ' · ' . afoideli_family_nbsp( $afoideli_tp_item['projection']['value'] ) ); ?></span>
			<?php elseif ( null !== $afoideli_tp_item['length'] ) : ?>
							<span class="no-proj"><?php echo esc_html( $afoideli_tp_item['length']['label'] . ' · ' . afoideli_family_nbsp( $afoideli_tp_item['length']['value'] ) ); ?></span>
			<?php endif; ?>
						</a>
						<div class="no-options">
			<?php if ( $afoideli_tp_count > 0 ) : ?>
							<button type="button" class="no-open" aria-haspopup="dialog" aria-controls="quick" hidden><span class="nt-default"><?php echo esc_html( $afoideli_tp_tally ); ?></span><span class="nt-match" hidden></span><span class="ad-sr"> · <?php echo esc_html( $afoideli_tp_item['reference'] ); ?></span></button>
			<?php endif; ?>
							<button type="button" class="s-link no-save" aria-pressed="false" aria-label="<?php echo esc_attr( $afoideli_tp_l['save'] . ' · ' . $afoideli_tp_item['reference'] ); ?>" data-afd="SaveToggle" data-afd-i="<?php echo esc_attr( (string) $afoideli_tp_item['save'] ); ?>" hidden><span><?php echo esc_html( $afoideli_tp_l['save_short'] ); ?></span></button>
						</div>
			<?php if ( $afoideli_tp_count > 0 || null !== $afoideli_tp_item['built'] || null !== $afoideli_tp_item['waste'] || null !== $afoideli_tp_item['designer'] ) : ?>
						<details>
							<summary><?php echo esc_html( $afoideli_tp_count > 0 ? $afoideli_tp_tally : $afoideli_tp_l['technical'] ); ?></summary>
							<dl class="no-spec">
				<?php
				$afoideli_tp_rows = array();
				if ( '' !== $afoideli_tp_item['mount'] && isset( $afoideli_tp_l['mounts'][ $afoideli_tp_item['mount'] ] ) ) {
					$afoideli_tp_rows[] = array( $afoideli_tp_l['mount'], $afoideli_tp_l['mounts'][ $afoideli_tp_item['mount'] ], '' );
				}
				if ( null !== $afoideli_tp_item['projection'] ) {
					$afoideli_tp_rows[] = array( $afoideli_tp_item['projection']['label'], afoideli_family_nbsp( $afoideli_tp_item['projection']['value'] ), 'nt-projection' );
				}
				if ( null !== $afoideli_tp_item['waste'] ) {
					$afoideli_tp_rows[] = array( $afoideli_tp_item['waste']['label'], $afoideli_tp_item['waste']['value'], 'nt-waste' );
				}
				if ( null !== $afoideli_tp_item['designer'] ) {
					$afoideli_tp_rows[] = array( $afoideli_tp_item['designer']['label'], $afoideli_tp_item['designer']['value'], 'nt-design' );
				}
				if ( null !== $afoideli_tp_item['built'] ) {
					$afoideli_tp_rows[] = array( $afoideli_tp_item['built']['label'], $afoideli_tp_item['built']['code'], 'nt-built' );
				}
				foreach ( $afoideli_tp_rows as $afoideli_tp_row ) :
					?>
								<div<?php echo '' !== $afoideli_tp_row[2] ? ' class="' . esc_attr( $afoideli_tp_row[2] ) . '"' : ''; ?>><dt><?php echo esc_html( $afoideli_tp_row[0] ); ?></dt><dd><?php echo esc_html( $afoideli_tp_row[1] ); ?></dd></div>
				<?php endforeach; ?>
							</dl>
				<?php if ( $afoideli_tp_count > 0 ) : ?>
							<div class="no-scroll" role="region" aria-label="<?php echo esc_attr( $afoideli_tp_item['code_head'] . ' · ' . $afoideli_tp_item['reference'] ); ?>" tabindex="0">
								<table><caption class="ad-sr"><?php echo esc_html( $afoideli_tp_item['reference'] . ' · ' . $afoideli_tp_l['finishes'] ); ?></caption><thead><tr><th scope="col"><?php echo esc_html( $afoideli_tp_l['finish'] ); ?></th><th scope="col"><?php echo esc_html( $afoideli_tp_item['code_head'] ); ?></th></tr></thead><tbody>
					<?php
					foreach ( $afoideli_tp_item['finishes'] as $afoideli_tp_option ) :
						$afoideli_tp_variant = $afoideli_tp_option['photo'];
						?>
									<tr data-finish="<?php echo esc_attr( $afoideli_tp_option['id'] ); ?>"<?php
									if ( null !== $afoideli_tp_variant ) {
										echo ' data-photo="' . esc_url( $afoideli_tp_variant['url'] ) . '"';
										echo afoideli_family_srcset_data( 'photo-srcset', $afoideli_tp_variant['url'], $afoideli_tp_variant['width'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
										echo ' data-width="' . esc_attr( (string) $afoideli_tp_variant['width'] ) . '" data-height="' . esc_attr( (string) $afoideli_tp_variant['height'] ) . '"';
										echo ' data-alt="' . esc_attr( $afoideli_tp_variant['alt'] ) . '"';
									}
									?>><th scope="row"><?php echo esc_html( $afoideli_tp_option['name'] ); ?></th><td><?php echo esc_html( $afoideli_tp_option['code'] ); ?></td></tr>
					<?php endforeach; ?>
								</tbody></table>
							</div>
				<?php endif; ?>
						</details>
			<?php endif; ?>
					</li>
		<?php endforeach; ?>
				</ul>
				<button class="s-link no-more" type="button" aria-controls="grid-<?php echo esc_attr( $afoideli_tp_group['id'] ); ?>" aria-expanded="false" hidden><span class="nt-show"><?php echo esc_html( $afoideli_tp_l['show_all'] ); ?> (<span><?php echo esc_html( (string) $afoideli_tp_size ); ?></span>)</span><span class="nt-less"><?php echo esc_html( $afoideli_tp_l['show_fewer'] ); ?></span></button>
			</section>
	<?php endforeach; ?>
		</div>
		<dialog id="quick" class="no-quick" aria-labelledby="no-title">
			<button type="button" class="no-close s-link" data-close autofocus><?php echo esc_html( $afoideli_tp_l['close'] ); ?></button>
			<div class="no-pane">
				<figure><div></div><figcaption data-pattern="<?php echo esc_attr( $afoideli_tp_l['in_photo'] ); ?>" hidden></figcaption></figure>
				<div><p id="no-title"></p><a class="s-link no-quicklink" href="#products"><?php echo esc_html( $afoideli_tp_l['open_model'] ); ?></a>
					<dl class="no-spec no-meta"></dl>
					<label><?php echo esc_html( $afoideli_tp_l['finish'] ); ?><select name="variant"></select></label>
					<dl class="no-spec no-codes" aria-live="polite" aria-atomic="true"><div><dt></dt><dd></dd></div><div><dt></dt><dd></dd></div></dl>
					<div class="no-actions">
						<a class="s-link no-ask" href="#enquiry"><?php echo esc_html( $afoideli_tp_l['enquire'] ); ?></a>
						<button type="button" class="s-link no-board" hidden><?php echo esc_html( $afoideli_tp_l['board'] ); ?></button>
						<button type="button" class="s-link no-copy"><?php echo esc_html( $afoideli_tp_l['copy'] ); ?></button>
					</div>
					<div role="status" class="type-body-sm">
						<p class="no-done" hidden><?php echo esc_html( $afoideli_tp_l['copied'] ); ?></p>
						<p class="no-board-status" hidden></p>
						<label class="no-manual" hidden><?php echo esc_html( $afoideli_tp_l['manual'] ); ?><textarea readonly rows="3"></textarea></label>
					</div>
				</div>
			</div>
		</dialog>
	</section>
<?php endif; ?>
<?php
if ( array() !== $afoideli_tp_m['facts'] || null !== $afoideli_tp_m['technical'] || array() !== $afoideli_tp_m['downloads'] ) :
	$afoideli_tp_tech = $afoideli_tp_m['technical'];
	?>
	<section id="documents" class="s-section no-doc" aria-labelledby="documents-title">
		<div><h2 id="documents-title"><?php echo esc_html( $afoideli_tp_l['details'] ); ?></h2>
	<?php if ( array() !== $afoideli_tp_m['facts'] ) : ?>
			<ul><?php foreach ( $afoideli_tp_m['facts'] as $afoideli_tp_line ) : ?><li><?php echo esc_html( afoideli_family_nbsp( $afoideli_tp_line ) ); ?></li><?php endforeach; ?></ul>
	<?php endif; ?>
	<?php
	if ( null !== $afoideli_tp_tech ) :
		$afoideli_tp_cols   = array_values( (array) ( $afoideli_tp_tech['columns'] ?? array() ) );
		$afoideli_tp_source = afoideli_family_text( $afoideli_tp_tech['source'] ?? '', $afoideli_tp_lang );
		?>
			<details class="no-tech"><summary><?php echo esc_html( $afoideli_tp_l['technical'] ); ?></summary>
			<div class="no-scroll" tabindex="0" role="region" aria-label="<?php echo esc_attr( $afoideli_tp_l['technical'] ); ?>"><table><caption class="ad-sr"><?php echo esc_html( $afoideli_tp_l['technical'] ); ?></caption><thead><tr><th scope="col"><?php echo esc_html( $afoideli_tp_l['property'] ); ?></th><?php foreach ( $afoideli_tp_cols as $afoideli_tp_col ) : ?><th scope="col"><?php echo esc_html( afoideli_family_nbsp( afoideli_family_text( $afoideli_tp_col, $afoideli_tp_lang ) ) ); ?></th><?php endforeach; ?></tr></thead><tbody>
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
			</details>
	<?php endif; ?>
	<?php
	foreach ( $afoideli_tp_m['downloads'] as $afoideli_tp_file ) :
		$afoideli_tp_label = afoideli_family_text( $afoideli_tp_file['label'] ?? '', $afoideli_tp_lang );
		$afoideli_tp_type  = is_string( $afoideli_tp_file['type'] ?? null ) ? $afoideli_tp_file['type'] : '';
		$afoideli_tp_meta  = implode( ' · ', array_filter( array( $afoideli_tp_type, is_string( $afoideli_tp_file['source'] ?? null ) ? $afoideli_tp_file['source'] : '' ), 'strlen' ) );
		$afoideli_tp_key   = afoideli_family_file_key( $afoideli_tp_file );
		$afoideli_tp_url   = is_string( $afoideli_tp_file['file'] ?? null ) && '' !== $afoideli_tp_file['file'] ? afoideli_family_media( $afoideli_tp_file['file'] ) : '';
		?>
			<div class="no-file"><span><?php echo esc_html( $afoideli_tp_label ); ?><?php echo '' !== $afoideli_tp_meta ? '<small>' . esc_html( $afoideli_tp_meta ) . '</small>' : ''; ?></span>
		<?php if ( '' !== $afoideli_tp_url && 'request' !== ( $afoideli_tp_file['status'] ?? '' ) ) : ?>
				<a class="s-link" href="<?php echo esc_url( $afoideli_tp_url ); ?>"><?php echo esc_html( afoideli_word( $afoideli_tp_lang, 'ds.download', $afoideli_tp_en ? 'Download' : 'Λήψη' ) ); ?><span class="ad-sr"> · <?php echo esc_html( $afoideli_tp_label ); ?></span></a>
		<?php else : ?>
				<a class="s-link" href="<?php echo esc_url( afoideli_url( $afoideli_tp_m['path'] . '?' . http_build_query( array( 'doc' => $afoideli_tp_key ), '', '&', PHP_QUERY_RFC3986 ) . '#enquiry' ) ); ?>" data-file="<?php echo esc_attr( $afoideli_tp_key ); ?>" data-label="<?php echo esc_attr( $afoideli_tp_label . ( '' !== $afoideli_tp_type ? ' (' . $afoideli_tp_type . ')' : '' ) ); ?>"><?php echo esc_html( 'PDF' === strtoupper( $afoideli_tp_type ) ? $afoideli_tp_l['request_pdf'] : $afoideli_tp_l['request'] ); ?><span class="ad-sr"> · <?php echo esc_html( $afoideli_tp_label ); ?></span></a>
		<?php endif; ?>
			</div>
	<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>
</div>
<?php
$afoideli_band = $afoideli_tp_m['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
