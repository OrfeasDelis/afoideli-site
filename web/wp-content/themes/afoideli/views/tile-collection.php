<?php
/**
 * The main element of a tile collection's page (docs/design/pages/TILE_COLLECTION.md), printed from its model
 * (afoideli_tc_model() in inc/tile-collection.php). The structure, class names and data attributes are those of the
 * approved v2 proposal (docs/design/proposals/tile-collection/, pull request #103, D-180), so that its script runs on
 * this markup; every text and number comes from the record, every interface word from afoideli_tc_labels() or the site's
 * messages. Without script the page is complete: every colour, texture, size row and code, the product links, the
 * technical table and the files are in this HTML.
 *
 * Expects $afoideli_tc, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_tc_m    = $afoideli_tc;
$afoideli_tc_l    = $afoideli_tc_m['labels'];
$afoideli_tc_lang = $afoideli_tc_m['lang'];
$afoideli_tc_r    = $afoideli_tc_m['range'];
$afoideli_tc_sel  = null !== $afoideli_tc_r ? $afoideli_tc_r['selection'] : null;
$afoideli_tc_sizes = afoideli_tc_sizes();
$afoideli_tc_ask  = 'samples' === $afoideli_tc_m['request'] ? $afoideli_tc_l['samples'] : $afoideli_tc_l['enquiry'];

// The theme's icons (the proposal's, which are the design system's).
$afoideli_tc_icons = array(
	'enlarge' => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M11.5 3h5.5v5.5M17 3 9 11M9 5H3.5v11.5H15V11"></path></svg>',
	'prev'    => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M17 10H3.5M8.5 5l-5 5 5 5"></path></svg>',
	'next'    => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M3 10h13.5M11.5 5l5 5-5 5"></path></svg>',
	'close'   => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M4.5 4.5l11 11M15.5 4.5l-11 11"></path></svg>',
	'check'   => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M3.75 10.25 8 14.5l8.25-8.75"></path></svg>',
	'plus'    => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M10 3.5v13M3.5 10h13"></path></svg>',
	'info'    => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true"><circle cx="10" cy="10" r="7.25"></circle><path d="M10 9v5M10 6.25v.5"></path></svg>',
	'arrow'   => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M3 10h13.5M11.5 5l5 5-5 5"></path></svg>',
	'layers'  => '<svg class="fx-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m2 8 10-5 10 5-10 5zM2 12l10 5 10-5M2 16l10 5 10-5"></path></svg>',
);

/**
 * The address of a site path of this page with a query and a hash, escaped for an attribute.
 *
 * @param string $path  The page's site path.
 * @param array  $query Query parameters, in order.
 * @param string $hash  The fragment, without "#".
 * @return string
 */
$afoideli_tc_href = static function ( $path, $query, $hash ) {
	$query = array_filter(
		$query,
		static function ( $value ) {
			return '' !== (string) $value;
		}
	);
	$built = array() === $query ? '' : '?' . http_build_query( $query, '', '&', PHP_QUERY_RFC3986 );
	return esc_url( afoideli_url( $path . $built . ( '' !== $hash ? '#' . $hash : '' ) ) );
};

/**
 * The caption under a photograph: its caption, else its rows of what it shows, each as printed. A row naming an
 * article of this collection links to that selection; one naming a product's article links to the product.
 *
 * @param array $photo One photograph of the gallery.
 * @return string HTML.
 */
$afoideli_tc_caption = static function ( $photo ) use ( $afoideli_tc_m, $afoideli_tc_r, $afoideli_tc_href ) {
	if ( '' !== $photo['caption'] ) {
		return esc_html( $photo['caption'] );
	}
	$roles = afoideli_messages( $afoideli_tc_m['lang'] );
	$roles = is_array( $roles['ds']['roles'] ?? null ) ? $roles['ds']['roles'] : array();
	$parts = array();
	foreach ( $photo['shown'] as $row ) {
		$text = trim( (string) ( $row['product'] ?? '' ) . ( is_string( $row['size'] ?? null ) && '' !== $row['size'] ? ' ' . $row['size'] : '' ) );
		if ( '' === $text ) {
			continue;
		}
		$role = is_string( $row['role'] ?? null ) ? ( isset( $roles[ $row['role'] ] ) && is_string( $roles[ $row['role'] ] ) ? $roles[ $row['role'] ] : $row['role'] ) : '';
		$text = afoideli_family_nbsp( ( '' !== $role ? $role . ' · ' : '' ) . $text );
		$code = is_string( $row['code'] ?? null ) ? $row['code'] : '';
		$html = esc_html( $text );
		if ( '' !== $code && empty( $row['ref'] ) && null !== $afoideli_tc_r ) {
			$at = afoideli_tc_locate( $afoideli_tc_r['tables'], $code );
			if ( null !== $at ) {
				$html = '<a class="tc-floor" href="' . $afoideli_tc_href(
					$afoideli_tc_m['path'],
					array(
						'col'  => $at['colour'],
						'sur'  => $at['surface'],
						'cod'  => $code,
					),
					'sizes'
				) . '">' . $html . '</a>';
			}
		} elseif ( '' !== $code && is_array( $row['ref'] ?? null ) && 'product' === ( $row['ref']['type'] ?? '' ) ) {
			foreach ( $afoideli_tc_m['products'] as $product ) {
				if ( $product['id'] === ( $row['ref']['id'] ?? null ) ) {
					$html = '<a class="tc-shown-link" href="' . esc_url( afoideli_url( $product['path'] ) ) . '">' . $html . '</a>';
					break;
				}
			}
		}
		$parts[] = $html;
	}
	return implode( '<span aria-hidden="true"> · </span>', $parts );
};

/**
 * The plain text of a caption, for the viewer's bar.
 *
 * @param string $html A caption.
 * @return string
 */
$afoideli_tc_plain = static function ( $html ) {
	return trim( html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES, 'UTF-8' ) );
};

$afoideli_tc_gallery  = $afoideli_tc_m['gallery'];
$afoideli_tc_captions = array_map( $afoideli_tc_caption, $afoideli_tc_gallery );
$afoideli_tc_many     = count( $afoideli_tc_gallery ) > 1;
$afoideli_tc_count    = sprintf( '01 / %02d', count( $afoideli_tc_gallery ) );
$afoideli_tc_trail    = afoideli_word( $afoideli_tc_lang, 'site.shell.breadcrumb', 'en' === $afoideli_tc_lang ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' );
$afoideli_tc_more     = afoideli_word( $afoideli_tc_lang, 'site.shell.breadcrumbMore', 'en' === $afoideli_tc_lang ? 'Show full path' : 'Εμφάνιση πλήρους διαδρομής' );
// A long name keeps one h1 at a smaller size (v2, D-180): the frame's sizes for long titles.
$afoideli_tc_len  = function_exists( 'mb_strlen' ) ? mb_strlen( $afoideli_tc_m['name'] ) : strlen( $afoideli_tc_m['name'] );
$afoideli_tc_long = $afoideli_tc_len > 28 ? ' very-long' : ( $afoideli_tc_len > 16 ? ' long-name' : '' );
?><main id="main" class="site-main fb-collection fb-collection--tile tc" data-afd="EnquirySiteProvider" data-afd-i="0" data-id="<?php echo esc_attr( $afoideli_tc_m['id'] ); ?>">
<section class="tc-intro shell<?php echo esc_attr( $afoideli_tc_long ); ?>" aria-labelledby="collection-title"><div class="tc-trail"><nav class="crumb" aria-label="<?php echo esc_attr( $afoideli_tc_trail ); ?>"><ol><li class="crumb-more"><button type="button" class="hbtn" aria-label="<?php echo esc_attr( $afoideli_tc_more ); ?>">…</button></li>
<?php
$afoideli_tc_last = count( $afoideli_tc_m['crumbs'] ) - 2;
foreach ( $afoideli_tc_m['crumbs'] as $afoideli_tc_i => $afoideli_tc_crumb ) :
	if ( null === $afoideli_tc_crumb['path'] ) :
		?>
<li aria-current="page"><span><?php echo esc_html( $afoideli_tc_crumb['label'] ); ?></span></li>
		<?php
	else :
		?>
<li<?php echo $afoideli_tc_i === $afoideli_tc_last ? ' class="crumb-parent"' : ''; ?>><a href="<?php echo esc_url( afoideli_url( $afoideli_tc_crumb['path'] ) ); ?>"><?php echo esc_html( $afoideli_tc_crumb['label'] ); ?></a></li>
		<?php
	endif;
endforeach;
?>
</ol></nav></div>
	<div class="tc-edition">
		<div class="identity"><p class="type-brand-label tc-brand"><a href="<?php echo esc_url( afoideli_url( $afoideli_tc_m['brand']['path'] ) ); ?>"><?php echo esc_html( $afoideli_tc_m['brand']['name'] ); ?></a></p><h1 class="type-h1" id="collection-title"><?php echo esc_html( $afoideli_tc_m['name'] ); ?></h1></div>
		<figure class="tc-room" aria-label="<?php echo esc_attr( $afoideli_tc_l['gallery'] ); ?>" data-pending="<?php echo esc_attr( $afoideli_tc_l['pending'] ); ?>">
			<div class="tc-track"<?php echo array() !== $afoideli_tc_gallery ? ' tabindex="0"' : ''; ?> role="group" aria-label="<?php echo esc_attr( $afoideli_tc_l['gallery'] ); ?>">
<?php if ( array() === $afoideli_tc_gallery ) : ?>
				<span class="tc-photo ad-media--empty"><span class="ad-media__msg"><?php echo esc_html( $afoideli_tc_l['pending'] ); ?></span></span>
<?php endif; ?>
<?php foreach ( $afoideli_tc_gallery as $afoideli_tc_i => $afoideli_tc_photo ) : ?>
				<a href="<?php echo esc_url( $afoideli_tc_photo['url'] ); ?>" class="tc-photo" aria-label="<?php echo esc_attr( $afoideli_tc_l['view'] . ( '' !== $afoideli_tc_photo['alt'] ? ' · ' . $afoideli_tc_photo['alt'] : '' ) ); ?>">
					<img src="<?php echo esc_url( $afoideli_tc_photo['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_tc_photo['url'], $afoideli_tc_photo['width'], $afoideli_tc_sizes['gallery'], 0 !== $afoideli_tc_i ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?><?php echo $afoideli_tc_photo['width'] > 0 ? ' width="' . esc_attr( (string) $afoideli_tc_photo['width'] ) . '" height="' . esc_attr( (string) $afoideli_tc_photo['height'] ) . '"' : ''; ?> alt="<?php echo esc_attr( $afoideli_tc_photo['alt'] ); ?>"<?php echo 0 === $afoideli_tc_i ? ' fetchpriority="high"' : ' loading="lazy"'; ?><?php echo '' !== $afoideli_tc_photo['position'] ? ' style="object-position:' . esc_attr( $afoideli_tc_photo['position'] ) . '"' : ''; ?>>
				</a>
<?php endforeach; ?>
			</div>
<?php if ( $afoideli_tc_many || '' !== implode( '', $afoideli_tc_captions ) ) : ?>
			<figcaption class="tc-key">
				<span class="tc-captions">
	<?php foreach ( $afoideli_tc_captions as $afoideli_tc_i => $afoideli_tc_text ) : ?>
					<span class="type-fact tc-caption" data-photo="<?php echo esc_attr( (string) $afoideli_tc_i ); ?>"<?php echo 0 === $afoideli_tc_i ? '' : ' hidden'; ?>><?php echo $afoideli_tc_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts. ?></span>
	<?php endforeach; ?>
				</span>
	<?php if ( $afoideli_tc_many ) : ?>
				<div class="tc-arrows" hidden><span class="type-caption ad-tech" role="status" aria-atomic="true"><?php echo esc_html( $afoideli_tc_count ); ?></span>
					<button type="button" data-step="-1" aria-label="<?php echo esc_attr( $afoideli_tc_l['prev'] ); ?>"><?php echo $afoideli_tc_icons['prev']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
					<button type="button" data-step="1" aria-label="<?php echo esc_attr( $afoideli_tc_l['next'] ); ?>"><?php echo $afoideli_tc_icons['next']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				</div>
	<?php endif; ?>
			</figcaption>
<?php endif; ?>
<?php if ( array() !== $afoideli_tc_gallery ) : ?>
			<dialog class="tc-viewer" aria-modal="true" aria-label="<?php echo esc_attr( $afoideli_tc_l['gallery'] ); ?>">
				<div class="tc-bar">
					<span class="type-fact"><?php echo esc_html( $afoideli_tc_plain( $afoideli_tc_captions[0] ) ); ?></span>
					<button type="button" class="tc-close" aria-label="<?php echo esc_attr( $afoideli_tc_l['close'] ); ?>" autofocus><?php echo $afoideli_tc_icons['close']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				</div>
				<div class="tc-stage"></div>
	<?php if ( $afoideli_tc_many ) : ?>
				<div class="tc-arrows" hidden><span class="type-caption ad-tech" role="status" aria-atomic="true"><?php echo esc_html( $afoideli_tc_count ); ?></span>
					<button type="button" data-step="-1" aria-label="<?php echo esc_attr( $afoideli_tc_l['prev'] ); ?>"><?php echo $afoideli_tc_icons['prev']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
					<button type="button" data-step="1" aria-label="<?php echo esc_attr( $afoideli_tc_l['next'] ); ?>"><?php echo $afoideli_tc_icons['next']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				</div>
	<?php endif; ?>
			</dialog>
<?php endif; ?>
		</figure>
		<p class="type-body-lg tc-lead"><?php echo esc_html( $afoideli_tc_m['summary'] ); ?></p>
<?php if ( array() !== $afoideli_tc_m['facts'] ) : ?>
		<dl class="tc-facts ad-tech">
	<?php foreach ( $afoideli_tc_m['facts'] as $afoideli_tc_fact ) : ?>
			<div><dt class="type-caption ad-muted"><?php echo esc_html( $afoideli_tc_fact['label'] ); ?></dt><dd class="type-fact"><?php echo esc_html( $afoideli_tc_fact['value'] ); ?></dd></div>
	<?php endforeach; ?>
		</dl>
<?php endif; ?>
	</div>
</section>
<nav class="tc-index shell" aria-label="<?php echo esc_attr( $afoideli_tc_l['nav'] ); ?>">
<?php foreach ( $afoideli_tc_m['nav'] as $afoideli_tc_link ) : ?>
	<a href="#<?php echo esc_attr( $afoideli_tc_link[0] ); ?>"><?php echo esc_html( $afoideli_tc_link[1] ); ?></a>
<?php endforeach; ?>
	<a class="ask-collection" href="#enquiry" data-request="collection"><?php echo esc_html( $afoideli_tc_l['ask_collection'] ); ?> <i class="fb-go" aria-hidden="true"></i></a>
</nav>
<?php
if ( null !== $afoideli_tc_r ) :
	$afoideli_tc_chosen  = $afoideli_tc_r['chosen'];
	$afoideli_tc_grouped = $afoideli_tc_r['grouped'];
	$afoideli_tc_slab    = $afoideli_tc_chosen['tone'];
	$afoideli_tc_pic     = $afoideli_tc_r['picture'];
	// A long palette gets its name filter and a bounded, scrolling grid (v2: more than eight choices).
	$afoideli_tc_extended = count( $afoideli_tc_r['slabs'] ) > ( $afoideli_tc_m['tiles'] ? 8 : 18 );
	// The surfaces the tables show, in their order, for the surface choice; none where the record has no surfaces.
	$afoideli_tc_finishes = array_filter(
		(array) $afoideli_tc_r['surfaces'],
		static function ( $name ) {
			return '' !== (string) $name;
		}
	);
	$afoideli_tc_noformats = array() === $afoideli_tc_r['tables'];
	?>
<section id="range" class="tc-range" aria-labelledby="range-title"<?php echo $afoideli_tc_r['by_colour'] ? ' data-by-colour' : ''; ?><?php echo $afoideli_tc_r['strip'] ? ' data-strip' : ''; ?> data-collection="<?php echo esc_attr( $afoideli_tc_m['id'] ); ?>" data-pending="<?php echo esc_attr( $afoideli_tc_l['pending'] ); ?>"<?php echo null !== $afoideli_tc_sel ? ' data-first="' . esc_attr( $afoideli_tc_sel['first'] ) . '"' : ''; ?>><h2 class="ad-sr" id="range-title"><?php echo esc_html( $afoideli_tc_grouped ? $afoideli_tc_l['range'] : $afoideli_tc_l['range_plain'] ); ?></h2>
	<div class="shell">
		<div class="tc-work<?php echo $afoideli_tc_noformats ? ( $afoideli_tc_m['tiles'] ? ' no-formats' : ' by-colour' ) : ''; ?>"><div class="specimen-options"><p class="type-brand-label"><?php echo esc_html( $afoideli_tc_l['colour'] ); ?></p><div class="tc-key">
				<h3 class="type-h2" id="tone-title"><?php echo esc_html( $afoideli_tc_grouped ? $afoideli_tc_chosen['base'] : $afoideli_tc_chosen['name'] ); ?></h3>
				<div class="tc-key">
					<button type="button" class="ad-btn ad-btn--secondary tc-reset" hidden><?php echo esc_html( $afoideli_tc_l['reset'] ); ?></button>
				</div>
			</div><fieldset class="tc-palette<?php echo $afoideli_tc_extended ? ' extended' : ''; ?>">
				<legend class="ad-sr"><?php echo esc_html( $afoideli_tc_l['colour'] ); ?></legend>
	<?php if ( $afoideli_tc_extended ) : ?>
				<label class="find-colour" hidden><span><?php echo esc_html( $afoideli_tc_l['find'] ); ?></span><input type="search" autocomplete="off" spellcheck="false"></label>
				<p class="type-body-sm empty-palette" role="status" hidden><?php echo esc_html( $afoideli_tc_l['no_match'] ); ?></p>
	<?php endif; ?>
				<div class="tc-slabs">
	<?php foreach ( $afoideli_tc_r['slabs'] as $afoideli_tc_s ) : ?>
					<label class="tc-slab<?php echo 'unavailable' === $afoideli_tc_s['status'] ? ' tc-slab--unavailable' : ''; ?>">
						<input type="radio" name="colour" value="<?php echo esc_attr( $afoideli_tc_s['value'] ); ?>"<?php echo $afoideli_tc_s['value'] === $afoideli_tc_slab ? ' checked' : ''; ?><?php echo 'unavailable' === $afoideli_tc_s['status'] ? ' disabled' : ''; ?><?php echo '' !== $afoideli_tc_r['colours'][ $afoideli_tc_s['first'] ]['about'] ? ' data-about="' . esc_attr( $afoideli_tc_r['colours'][ $afoideli_tc_s['first'] ]['about'] ) . '"' : ''; ?>>
		<?php if ( '' !== $afoideli_tc_s['swatch'] ) : ?>
						<span class="tc-cut"><img alt="" src="<?php echo esc_url( $afoideli_tc_s['swatch'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_tc_s['swatch'], 0, $afoideli_tc_sizes['slab'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> width="216" height="270" loading="lazy"></span>
		<?php else : ?>
						<span class="tc-cut ad-media--empty"></span>
		<?php endif; ?>
						<span class="tc-name type-fact"><?php echo esc_html( $afoideli_tc_s['name'] ); ?><?php echo $afoideli_tc_icons['check']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		<?php if ( 'documented' !== $afoideli_tc_s['status'] ) : ?>
						<span class="type-caption tc-state"><?php echo esc_html( 'unavailable' === $afoideli_tc_s['status'] ? $afoideli_tc_l['unavailable'] : $afoideli_tc_l['on_request'] ); ?></span>
		<?php endif; ?>
					</label>
	<?php endforeach; ?>
				</div>
			</fieldset>
			<div class="tc-patterns">
	<?php if ( array() !== array_filter( array_column( $afoideli_tc_r['colours'], 'about' ) ) ) : ?><p class="tc-about type-body-sm"><?php echo esc_html( $afoideli_tc_chosen['about'] ); ?></p><?php endif; ?>
	<?php if ( $afoideli_tc_grouped ) : ?>
				<fieldset>
					<legend class="type-label"><?php echo esc_html( $afoideli_tc_l['texture'] ); ?></legend>
					<div class="tc-grains">
		<?php foreach ( $afoideli_tc_r['colours'] as $afoideli_tc_c ) : ?>
						<label class="tc-grain<?php echo 'unavailable' === $afoideli_tc_c['status'] ? ' tc-grain--unavailable' : ''; ?>" data-base="<?php echo esc_attr( $afoideli_tc_c['tone'] ); ?>" data-name="<?php echo esc_attr( $afoideli_tc_c['base'] ); ?>"<?php echo $afoideli_tc_c['tone'] !== $afoideli_tc_slab ? ' hidden' : ''; ?>>
							<input type="radio" name="texture" value="<?php echo esc_attr( $afoideli_tc_c['id'] ); ?>" data-pattern="<?php echo esc_attr( $afoideli_tc_c['texture'] ); ?>"<?php echo $afoideli_tc_c['id'] === $afoideli_tc_chosen['id'] ? ' checked' : ''; ?><?php echo 'unavailable' === $afoideli_tc_c['status'] ? ' disabled' : ''; ?>>
			<?php if ( '' !== $afoideli_tc_c['swatch'] ) : ?>
							<span class="tc-round"><img alt="" src="<?php echo esc_url( $afoideli_tc_c['swatch'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_tc_c['swatch'], 0, $afoideli_tc_sizes['grain'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> width="64" height="64" loading="lazy"></span>
			<?php else : ?>
							<span class="tc-round ad-media--empty"></span>
			<?php endif; ?>
							<span class="type-caption"><?php echo esc_html( $afoideli_tc_c['texture'] ); ?></span>
			<?php if ( 'documented' !== $afoideli_tc_c['status'] ) : ?>
							<span class="type-caption tc-state"><?php echo esc_html( 'unavailable' === $afoideli_tc_c['status'] ? $afoideli_tc_l['unavailable'] : $afoideli_tc_l['on_request'] ); ?></span>
			<?php endif; ?>
						</label>
		<?php endforeach; ?>
					</div>
				</fieldset>
	<?php endif; ?>
			</div></div>
			<div class="tc-material">
	<?php if ( '' !== $afoideli_tc_pic['url'] ) : ?>
				<div class="specimen"<?php echo $afoideli_tc_r['strip'] ? ' style="--strip:url(' . esc_url( $afoideli_tc_pic['url'] ) . ')"' : ''; ?>><a class="tc-sample" href="<?php echo esc_url( $afoideli_tc_pic['url'] ); ?>" aria-label="<?php echo esc_attr( $afoideli_tc_l['detail_view'] ); ?>">
					<span class="cutout"><img src="<?php echo esc_url( $afoideli_tc_pic['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_tc_pic['url'], $afoideli_tc_pic['width'], $afoideli_tc_sizes['sample'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> width="480" height="600" alt="<?php echo esc_attr( $afoideli_tc_pic['alt'] ); ?>" loading="lazy"></span>
					<span class="tc-enlarge"><?php echo $afoideli_tc_icons['enlarge']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</a></div>
		<?php if ( $afoideli_tc_r['board'] ) : ?>
				<div class="board-action" hidden>
					<button type="button" class="board-open" aria-haspopup="dialog"<?php echo $afoideli_tc_r['by_colour'] ? ' data-choices="' . esc_url( rest_url( 'afd/v1/moodboards/choices' ) ) . '"' : ''; ?>><?php echo $afoideli_tc_icons['layers']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( $afoideli_tc_l['board_add'] ); ?></button>
				</div>
		<?php endif; ?>
	<?php else : ?>
				<div class="specimen"><span class="tc-sample ad-media--empty"><span class="ad-media__msg"><?php echo esc_html( $afoideli_tc_l['pending'] ); ?></span></span></div>
	<?php endif; ?>
			</div>
	<?php
	// The choices below the colour (D-211): the surface, the size, the thickness and the decor. Each is a list of plain
	// choices the script narrows to the chosen colour; the codes stay in the table under the page's fold.
	$afoideli_tc_gauges = array();
	foreach ( $afoideli_tc_r['tables'] as $afoideli_tc_t ) {
		foreach ( $afoideli_tc_t['bodies'] as $afoideli_tc_b ) {
			foreach ( $afoideli_tc_b['rows'] as $afoideli_tc_row ) {
				if ( '' !== $afoideli_tc_row['thk'] ) {
					$afoideli_tc_gauges[ $afoideli_tc_row['thk'] ] = $afoideli_tc_row['thickness'];
				}
			}
		}
	}
	// The sizes from the smallest, by their surface; a named shape keeps the record's order after them.
	$afoideli_tc_chips = $afoideli_tc_r['sizes'];
	$afoideli_tc_area  = static function ( $size ) {
		return preg_match( '/^([0-9]+(?:[.,][0-9]+)?)\s*[xX×]\s*([0-9]+(?:[.,][0-9]+)?)/u', $size, $match ) ? (float) str_replace( ',', '.', $match[1] ) * (float) str_replace( ',', '.', $match[2] ) : PHP_INT_MAX;
	};
	uasort( $afoideli_tc_chips, static fn( $a, $b ) => $afoideli_tc_area( $a ) <=> $afoideli_tc_area( $b ) );
	$afoideli_tc_decors = array_slice(
		array_values(
			array_filter(
				$afoideli_tc_m['products'],
				static function ( $product ) {
					return '' !== $product['image']['url'] && $product['contain'];
				}
			)
		),
		0,
		12
	);
	?>
	<?php if ( ! $afoideli_tc_noformats || array() !== $afoideli_tc_decors || $afoideli_tc_r['by_colour'] ) : ?>
			<div class="tc-data">
		<?php if ( array() !== $afoideli_tc_finishes ) : ?>
				<fieldset class="tc-pick finish-picker" hidden><legend class="type-label"><?php echo esc_html( $afoideli_tc_l['surface'] ); ?></legend><div>
			<?php foreach ( $afoideli_tc_finishes as $afoideli_tc_fid => $afoideli_tc_fname ) : ?>
					<label><input type="radio" name="surface" value="<?php echo esc_attr( (string) $afoideli_tc_fid ); ?>"><span><?php echo esc_html( $afoideli_tc_fname ); ?></span></label>
			<?php endforeach; ?>
				</div></fieldset>
		<?php endif; ?>
		<?php if ( array() !== $afoideli_tc_r['sizes'] ) : ?>
				<fieldset class="tc-pick size-picker" id="sizes" hidden><legend class="type-label"><?php echo esc_html( $afoideli_tc_l['size'] ); ?></legend><div>
			<?php foreach ( $afoideli_tc_chips as $afoideli_tc_siz => $afoideli_tc_size ) : ?>
					<label><input type="radio" name="size" value="<?php echo esc_attr( (string) $afoideli_tc_siz ); ?>"><span><?php echo esc_html( afoideli_family_nbsp( afoideli_tc_short_size( $afoideli_tc_size ) ) ); ?></span></label>
			<?php endforeach; ?>
				</div></fieldset>
		<?php endif; ?>
		<?php if ( count( $afoideli_tc_gauges ) > 1 ) : ?>
				<fieldset class="tc-pick gauge-picker" hidden><legend class="type-label"><?php echo esc_html( $afoideli_tc_l['thickness'] ); ?></legend><div>
			<?php foreach ( $afoideli_tc_gauges as $afoideli_tc_thk => $afoideli_tc_gauge ) : ?>
					<label><input type="radio" name="gauge" value="<?php echo esc_attr( (string) $afoideli_tc_thk ); ?>"><span><?php echo esc_html( $afoideli_tc_gauge ); ?></span></label>
			<?php endforeach; ?>
				</div></fieldset>
		<?php endif; ?>
		<?php if ( array() !== $afoideli_tc_decors && $afoideli_tc_m['tiles'] && '' !== $afoideli_tc_pic['url'] ) : ?>
				<fieldset class="tc-pick decor-picker" hidden><legend class="type-label"><?php echo esc_html( $afoideli_tc_l['decor'] ); ?></legend><div>
					<label class="tc-decor tc-decor--none"><input type="radio" name="decor" value="" checked><span class="tc-decor__none" aria-hidden="true"></span><span class="ad-sr"><?php echo esc_html( $afoideli_tc_l['no_decor'] ); ?></span></label>
			<?php foreach ( $afoideli_tc_decors as $afoideli_tc_decor ) : ?>
					<label class="tc-decor" title="<?php echo esc_attr( $afoideli_tc_decor['name'] ); ?>"><input type="radio" name="decor" value="<?php echo esc_attr( $afoideli_tc_decor['id'] ); ?>" data-href="<?php echo esc_url( afoideli_url( $afoideli_tc_decor['path'] ) ); ?>" data-tones="<?php echo esc_attr( (string) wp_json_encode( (object) $afoideli_tc_decor['tones'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ); ?>"><img src="<?php echo esc_url( $afoideli_tc_decor['image']['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_tc_decor['image']['url'], $afoideli_tc_decor['image']['width'], '64px' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> width="64" height="64" alt="" loading="lazy" decoding="async"><span class="ad-sr"><?php echo esc_html( $afoideli_tc_decor['name'] ); ?></span></label>
			<?php endforeach; ?>
				</div></fieldset>
				<p class="tc-shows type-body-sm" data-other="<?php echo esc_attr( $afoideli_tc_l['decor_other'] ); ?>" role="status" hidden><span></span> <a href="#products"><?php echo esc_html( $afoideli_tc_l['see_decor'] ); ?></a></p>
		<?php endif; ?>
				<p class="ad-notice invalid-link" role="status" hidden><?php echo $afoideli_tc_icons['info']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $afoideli_tc_l['invalid'] ); ?></span></p>
				<p class="ad-notice tc-changed" role="status" hidden>
					<?php echo $afoideli_tc_icons['info']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html( $afoideli_tc_l['changed'] ); ?></span>
				</p>
		<?php if ( $afoideli_tc_r['by_colour'] ) : ?>
				<div class="tc-order" hidden>
					<div class="fb-actions tc-actions">
						<a class="ad-btn ad-btn--primary" href="#enquiry" data-request="tile" data-type="<?php echo esc_attr( $afoideli_tc_m['request'] ); ?>"><?php echo esc_html( $afoideli_tc_ask ); ?></a>
					</div>
				</div>
		<?php elseif ( null !== $afoideli_tc_sel ) : ?>
				<div class="tc-order" hidden>
					<p class="tc-summary type-body-sm" data-article-status role="status" aria-live="polite" aria-atomic="true"><?php echo esc_html( afoideli_tc_selection_line( $afoideli_tc_r, $afoideli_tc_sel ) ); ?></p>
					<div class="fb-actions tc-actions">
						<a class="ad-btn ad-btn--primary" href="#enquiry" data-request="tile" data-type="<?php echo esc_attr( $afoideli_tc_m['request'] ); ?>"><?php echo esc_html( $afoideli_tc_ask ); ?></a>
						<button class="ad-btn ad-btn--secondary tc-save" type="button" aria-pressed="false"><?php echo $afoideli_tc_icons['plus']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $afoideli_tc_l['save'] ); ?></span></button>
					</div>
				</div>
		<?php endif; ?>
			</div>
	<?php endif; ?>
		</div>
	<?php if ( ! $afoideli_tc_noformats ) : ?>
		<details class="tc-codes catalogue-fold"<?php echo null === $afoideli_tc_sel ? ' open' : ''; ?>><summary><?php echo esc_html( $afoideli_tc_l['sizes'] ); ?></summary>
		<?php if ( count( $afoideli_tc_r['sizes'] ) > 1 ) : ?>
				<label class="tc-sizefilter type-fact" hidden><?php echo esc_html( $afoideli_tc_l['size'] ); ?>
					<select><option value=""><?php echo esc_html( $afoideli_tc_l['all_sizes'] ); ?></option><?php foreach ( $afoideli_tc_r['sizes'] as $afoideli_tc_siz => $afoideli_tc_size ) : ?><option value="<?php echo esc_attr( (string) $afoideli_tc_siz ); ?>"><?php echo esc_html( afoideli_family_nbsp( afoideli_tc_short_size( $afoideli_tc_size ) ) ); ?></option><?php endforeach; ?></select>
				</label>
		<?php endif; ?>
				<div class="tc-tables">
		<?php
		foreach ( $afoideli_tc_r['tables'] as $afoideli_tc_t ) :
			$afoideli_tc_name = '' !== $afoideli_tc_t['texture'] ? $afoideli_tc_t['texture'] . ' · ' . $afoideli_tc_l['sizes'] : $afoideli_tc_l['sizes'];
			$afoideli_tc_span = 2 + count( $afoideli_tc_t['colours'] );
			?>
					<div class="tc-matrix" data-pattern="<?php echo esc_attr( $afoideli_tc_t['texture'] ); ?>">
			<?php if ( '' !== $afoideli_tc_t['texture'] ) : ?>
						<h4 class="type-h3"><?php echo esc_html( $afoideli_tc_t['texture'] ); ?></h4>
			<?php endif; ?>
						<div class="ad-tablewrap" role="region" aria-label="<?php echo esc_attr( $afoideli_tc_name ); ?>" tabindex="0">
							<table class="ad-table">
								<caption class="ad-sr"><?php echo esc_html( $afoideli_tc_name ); ?></caption>
								<thead><tr><th scope="col"><?php echo esc_html( $afoideli_tc_l['size'] ); ?></th><th scope="col"><?php echo esc_html( $afoideli_tc_l['thickness'] ); ?></th><?php foreach ( $afoideli_tc_t['colours'] as $afoideli_tc_cid ) : ?><th scope="col" data-tone="<?php echo esc_attr( $afoideli_tc_r['colours'][ $afoideli_tc_cid ]['tone'] ); ?>"><?php echo esc_html( $afoideli_tc_grouped ? $afoideli_tc_r['colours'][ $afoideli_tc_cid ]['base'] : $afoideli_tc_r['colours'][ $afoideli_tc_cid ]['name'] ); ?></th><?php endforeach; ?></tr></thead>
			<?php foreach ( $afoideli_tc_t['bodies'] as $afoideli_tc_b ) : ?>
								<tbody data-surface="<?php echo esc_attr( (string) $afoideli_tc_b['id'] ); ?>">
				<?php if ( '' !== $afoideli_tc_b['name'] ) : ?>
									<tr class="tc-finish"><th scope="rowgroup" colspan="<?php echo esc_attr( (string) $afoideli_tc_span ); ?>"><span><span class="ad-sr"><?php echo esc_html( $afoideli_tc_l['surface'] ); ?> </span><?php echo esc_html( $afoideli_tc_b['name'] ); ?></span></th></tr>
				<?php endif; ?>
				<?php foreach ( $afoideli_tc_b['rows'] as $afoideli_tc_row ) : ?>
									<tr data-size="<?php echo esc_attr( afoideli_tc_row_size( $afoideli_tc_row ) ); ?>" data-siz="<?php echo esc_attr( $afoideli_tc_row['siz'] ); ?>" data-thk="<?php echo esc_attr( $afoideli_tc_row['thk'] ); ?>">
										<th scope="row"><?php echo esc_html( afoideli_family_nbsp( $afoideli_tc_row['format'] ) ); ?><?php echo '' !== $afoideli_tc_row['label'] ? ' <span class="ad-badge">' . esc_html( $afoideli_tc_row['label'] ) . '</span>' : ''; ?><?php echo '' !== $afoideli_tc_row['note'] ? '<span class="ad-table__norm tc-rownote">' . esc_html( $afoideli_tc_row['note'] ) . '</span>' : ''; ?></th><td><?php echo esc_html( $afoideli_tc_row['thickness'] ); ?></td>
					<?php
					foreach ( $afoideli_tc_row['cells'] as $afoideli_tc_cid => $afoideli_tc_code ) :
						$afoideli_tc_c      = $afoideli_tc_r['colours'][ $afoideli_tc_cid ];
						$afoideli_tc_detail = implode(
							' · ',
							array_filter(
								array( $afoideli_tc_c['full'], $afoideli_tc_b['name'], afoideli_family_nbsp( $afoideli_tc_row['format'] ), $afoideli_tc_row['thickness'] ),
								'strlen'
							)
						);
						if ( null !== $afoideli_tc_code ) :
							$afoideli_tc_on = null !== $afoideli_tc_sel && $afoideli_tc_sel['code'] === $afoideli_tc_code && $afoideli_tc_sel['colour'] === (string) $afoideli_tc_cid && $afoideli_tc_sel['surface'] === (string) $afoideli_tc_b['id'] && $afoideli_tc_sel['row']['index'] === $afoideli_tc_row['index'];
							// The tile picture of this colour in this surface, where the record holds one that is not the swatch (D-038).
							$afoideli_tc_own = $afoideli_tc_r['pictures'][ (string) $afoideli_tc_cid ][ (string) $afoideli_tc_b['id'] ] ?? null;
							$afoideli_tc_pa  = null !== $afoideli_tc_own ? ' data-picture="' . esc_url( $afoideli_tc_own['url'] ) . '"' . afoideli_family_srcset_data( 'picture-srcset', $afoideli_tc_own['url'], $afoideli_tc_own['width'] ) . ' data-picture-alt="' . esc_attr( $afoideli_tc_own['alt'] ) . '"' : '';
							?>
										<td data-tone="<?php echo esc_attr( $afoideli_tc_c['tone'] ); ?>"><label><input type="radio" name="article" value="<?php echo esc_attr( $afoideli_tc_code ); ?>" data-colour="<?php echo esc_attr( (string) $afoideli_tc_cid ); ?>"<?php echo $afoideli_tc_pa; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?> aria-label="<?php echo esc_attr( $afoideli_tc_detail . ' · ' . $afoideli_tc_l['code'] . ' ' . $afoideli_tc_code ); ?>"<?php echo $afoideli_tc_on ? ' checked' : ''; ?>><span><?php echo esc_html( $afoideli_tc_code ); ?></span></label></td>
							<?php
						else :
							$afoideli_tc_question = array(
								'col' => (string) $afoideli_tc_cid,
								'sur' => (string) $afoideli_tc_b['id'],
								'siz' => $afoideli_tc_row['siz'],
								'thk' => $afoideli_tc_row['thk'],
							);
							?>
										<td data-tone="<?php echo esc_attr( $afoideli_tc_c['tone'] ); ?>"><a class="tc-query" data-request="unknown" data-colour="<?php echo esc_attr( (string) $afoideli_tc_cid ); ?>" data-question="<?php echo esc_attr( $afoideli_tc_detail ); ?>" href="<?php echo $afoideli_tc_href( $afoideli_tc_m['path'], $afoideli_tc_question, 'enquiry' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the helper. ?>"><?php echo esc_html( $afoideli_tc_l['ask'] ); ?><span class="ad-sr"> · <?php echo esc_html( $afoideli_tc_detail ); ?></span></a></td>
							<?php
						endif;
					endforeach;
					?>
									</tr>
				<?php endforeach; ?>
								</tbody>
			<?php endforeach; ?>
							</table>
						</div>
					</div>
		<?php endforeach; ?>
				</div>
		<?php if ( array() !== $afoideli_tc_r['legend'] ) : ?>
				<dl class="tc-legend ad-caption">
			<?php foreach ( $afoideli_tc_r['legend'] as $afoideli_tc_entry ) : ?>
					<div><dt><span class="ad-badge"><?php echo esc_html( $afoideli_tc_entry['badge'] ); ?></span></dt><dd><?php echo esc_html( $afoideli_tc_entry['meaning'] ); ?></dd></div>
			<?php endforeach; ?>
				</dl>
		<?php endif; ?>
		</details>
	<?php endif; ?>
	<?php if ( '' !== $afoideli_tc_pic['url'] ) : ?>
		<dialog class="tc-viewer tc-detail-view" aria-modal="true" aria-label="<?php echo esc_attr( $afoideli_tc_l['detail_view'] ); ?>">
			<div class="tc-bar">
				<span class="type-fact"><?php echo esc_html( $afoideli_tc_pic['alt'] ); ?></span>
				<button type="button" class="tc-close" aria-label="<?php echo esc_attr( $afoideli_tc_l['close'] ); ?>" autofocus><?php echo $afoideli_tc_icons['close']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			</div>
			<div class="tc-stage"></div>
		</dialog>
	<?php endif; ?>
	</div>
	<?php if ( '' !== $afoideli_tc_pic['url'] && $afoideli_tc_r['board'] ) : ?>
	<dialog class="board-dialog" aria-modal="true" aria-labelledby="board-title">
		<div class="tc-key"><h3 class="type-h3" id="board-title"><?php echo esc_html( $afoideli_tc_l['board_add'] ); ?></h3>
			<button type="button" class="tc-close" aria-label="<?php echo esc_attr( $afoideli_tc_l['close'] ); ?>" autofocus><?php echo $afoideli_tc_icons['close']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button></div>
		<figure><img alt="" width="80" height="80"><figcaption><span class="type-brand-label"><?php echo esc_html( $afoideli_tc_m['name'] ); ?></span><b class="type-body"></b></figcaption></figure>
		<p class="reference type-body-sm" hidden><?php echo esc_html( $afoideli_tc_l['board_visual'] ); ?></p>
		<div class="board-pair" hidden><button type="button" data-board="0"><?php echo esc_html( $afoideli_tc_l['board_a'] ); ?></button><button type="button" data-board="1"><?php echo esc_html( $afoideli_tc_l['board_b'] ); ?></button></div>
		<p class="type-body" role="status" data-added="<?php echo esc_attr( $afoideli_tc_l['board_added'] ); ?>" data-full="<?php echo esc_attr( $afoideli_tc_l['board_full'] ); ?>"></p>
		<a class="board-link" href="<?php echo esc_url( afoideli_url( ( 'en' === $afoideli_tc_lang ? '/en' : '' ) . '/moodboards/' ) ); ?>" hidden><?php echo esc_html( $afoideli_tc_l['board_view'] ); ?> <i class="fb-go" aria-hidden="true"></i></a>
	</dialog>
	<?php endif; ?>
</section>
<?php endif; ?>
<?php
if ( array() !== $afoideli_tc_m['products'] ) :
	$afoideli_tc_total = count( $afoideli_tc_m['products'] );
	$tiles             = $afoideli_tc_m['tiles'];
	$afoideli_tc_cards = static function ( $products ) use ( $afoideli_tc_l, $afoideli_tc_icons, $afoideli_tc_sizes, $tiles ) {
		foreach ( $products as $product ) {
			?>
			<article class="ad-card ad-card--model">
			<?php if ( '' !== $product['image']['url'] ) : ?>
				<?php $afoideli_tc_look = $product['contain'] ? afoideli_look_card( $product['image'] ) : array( 'class' => '', 'style' => '' ); ?>
				<div class="ad-card__media"><div class="ad-media ad-media--1x1<?php echo $product['contain'] ? ' ad-media--contain' : ''; ?><?php echo esc_attr( $afoideli_tc_look['class'] ); ?>"<?php echo '' !== $afoideli_tc_look['style'] ? ' style="' . esc_attr( $afoideli_tc_look['style'] ) . '"' : ''; ?>><img alt="<?php echo esc_attr( $product['image']['alt'] ); ?>" loading="lazy"<?php echo $product['image']['width'] > 0 ? ' width="' . esc_attr( (string) $product['image']['width'] ) . '" height="' . esc_attr( (string) $product['image']['height'] ) . '"' : ''; ?> decoding="async" src="<?php echo esc_url( $product['image']['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $product['image']['url'], $product['image']['width'], $afoideli_tc_sizes['card'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>></div>
					<button type="button" class="ad-savebtn site-savebtn" aria-pressed="false" aria-label="<?php echo esc_attr( $afoideli_tc_l['save'] . ': ' . $product['name'] ); ?>" data-afd="SaveToggle" data-afd-i="<?php echo esc_attr( (string) $product['save'] ); ?>"><?php echo $afoideli_tc_icons['plus']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button></div>
			<?php elseif ( ! $tiles ) : ?>
				<div class="ad-card__media"><div class="ad-media ad-media--1x1 ad-media--empty"><span class="ad-media__msg"><?php echo esc_html( $afoideli_tc_l['pending'] ); ?></span></div>
					<button type="button" class="ad-savebtn site-savebtn" aria-pressed="false" aria-label="<?php echo esc_attr( $afoideli_tc_l['save'] . ': ' . $product['name'] ); ?>" data-afd="SaveToggle" data-afd-i="<?php echo esc_attr( (string) $product['save'] ); ?>"><?php echo $afoideli_tc_icons['plus']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button></div>
			<?php endif; ?>
				<div class="ad-card__body"><?php echo '' !== $product['brand'] ? '<p class="ad-card__brand">' . esc_html( $product['brand'] ) . '</p>' : ''; ?><h3 class="ad-card__name"><a href="<?php echo esc_url( afoideli_url( $product['path'] ) ); ?>"><?php echo esc_html( $product['name'] ); ?><i class="fb-go" aria-hidden="true"></i></a></h3><?php echo '' !== $product['line'] ? '<p class="ad-card__type ad-tech">' . esc_html( $product['line'] ) . '</p>' : ''; ?>
				<?php if ( $tiles && '' === $product['image']['url'] ) : ?>
					<button type="button" class="ad-btn ad-btn--secondary tc-cardsave" aria-pressed="false" data-afd="SaveToggle" data-afd-i="<?php echo esc_attr( (string) $product['save'] ); ?>"><span><?php echo esc_html( $afoideli_tc_l['save'] ); ?></span></button>
				<?php endif; ?>
				</div>
			</article>
			<?php
		}
	};
	?>
<section id="products" class="tc-pieces shell" aria-labelledby="products-title">
	<div class="tc-head">
		<h2 class="type-h2" id="products-title"><?php echo esc_html( $afoideli_tc_l['products'] ); ?></h2>
	</div>
	<div class="fb-collection-grid">
	<?php $afoideli_tc_cards( array_slice( $afoideli_tc_m['products'], 0, 8 ) ); ?>
	</div>
	<?php if ( $afoideli_tc_total > 8 ) : ?>
	<details class="fb-rest">
		<summary class="ad-btn fb-rest__summary"><span><?php echo esc_html( sprintf( $afoideli_tc_l['show_all'], $afoideli_tc_total ) ); ?></span><span><?php echo esc_html( $afoideli_tc_l['show_fewer'] ); ?></span></summary>
		<div class="fb-collection-grid">
		<?php $afoideli_tc_cards( array_slice( $afoideli_tc_m['products'], 8 ) ); ?>
		</div>
	</details>
	<?php endif; ?>
</section>
<?php endif; ?>
<?php
if ( null !== $afoideli_tc_m['technical'] || array() !== $afoideli_tc_m['downloads'] || null !== $afoideli_tc_m['packing'] || array() !== $afoideli_tc_m['names'] || array() !== $afoideli_tc_m['notes'] ) :
	$afoideli_tc_tech = $afoideli_tc_m['technical'];
	?>
<div class="tc-reference shell">
	<section id="documents" aria-labelledby="documents-title">
		<div class="tc-head">
			<h2 class="type-h2" id="documents-title"><?php echo esc_html( $afoideli_tc_l['technical'] ); ?></h2>
		</div><div class="spec-files">
	<?php if ( array() !== $afoideli_tc_m['notes'] ) : ?>
		<ul class="tc-notes">
		<?php foreach ( $afoideli_tc_m['notes'] as $afoideli_tc_note ) : ?>
			<li><?php echo esc_html( $afoideli_tc_note ); ?></li>
		<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	<?php
	if ( null !== $afoideli_tc_tech ) :
		$afoideli_tc_cols   = array_values( (array) ( $afoideli_tc_tech['columns'] ?? array() ) );
		$afoideli_tc_source = afoideli_family_text( $afoideli_tc_tech['source'] ?? '', $afoideli_tc_lang );
		$afoideli_tc_value  = static function ( $value ) use ( $afoideli_tc_m ) {
			if ( null === $value ) {
				// A value nobody has read: marked while the site is in review; a record holding one is not published.
				return $afoideli_tc_m['review'] ? '[PLACEHOLDER]' : '';
			}
			return afoideli_family_nbsp( afoideli_family_text( $value, $afoideli_tc_m['lang'] ) );
		};
		?>
		<details class="tc-tests fb-rest">
			<summary class="ad-btn"><?php echo esc_html( $afoideli_tc_l['specs'] ); ?></summary>
			<div class="ad-tablewrap" tabindex="0" role="region" aria-label="<?php echo esc_attr( $afoideli_tc_l['specs'] ); ?>"><table class="ad-table ad-table--tech"><caption class="ad-sr"><?php echo esc_html( $afoideli_tc_l['specs'] ); ?></caption><thead>
				<tr><th scope="col"><?php echo esc_html( $afoideli_tc_l['property'] ); ?></th><?php foreach ( $afoideli_tc_cols as $afoideli_tc_col ) : ?><th scope="col"><?php echo esc_html( afoideli_family_nbsp( afoideli_family_text( $afoideli_tc_col, $afoideli_tc_lang ) ) ); ?></th><?php endforeach; ?></tr></thead><tbody>
		<?php
		foreach ( (array) $afoideli_tc_tech['rows'] as $afoideli_tc_row ) :
			if ( ! is_array( $afoideli_tc_row ) ) {
				continue;
			}
			$afoideli_tc_values = array_values( (array) ( $afoideli_tc_row['values'] ?? array() ) );
			?>
				<tr><th scope="row"><?php echo esc_html( afoideli_family_text( $afoideli_tc_row['label'] ?? '', $afoideli_tc_lang ) ); ?><span class="ad-table__norm"><?php echo esc_html( afoideli_family_text( $afoideli_tc_row['norm'] ?? '', $afoideli_tc_lang ) ); ?></span></th>
			<?php if ( ! empty( $afoideli_tc_row['span'] ) ) : ?>
				<td colspan="<?php echo esc_attr( (string) max( 1, count( $afoideli_tc_cols ) ) ); ?>"><?php echo esc_html( $afoideli_tc_value( $afoideli_tc_values[0] ?? null ) ); ?></td>
			<?php else : ?>
				<?php foreach ( $afoideli_tc_cols as $afoideli_tc_i => $afoideli_tc_col ) : ?><td><?php echo esc_html( $afoideli_tc_value( array_key_exists( $afoideli_tc_i, $afoideli_tc_values ) ? $afoideli_tc_values[ $afoideli_tc_i ] : '' ) ); ?></td><?php endforeach; ?>
			<?php endif; ?>
				</tr>
		<?php endforeach; ?>
			</tbody></table></div>
		<?php if ( '' !== $afoideli_tc_source ) : ?>
			<p class="ad-caption"><?php echo esc_html( afoideli_word( $afoideli_tc_lang, 'site.common.source', 'en' === $afoideli_tc_lang ? 'Source' : 'Πηγή' ) . ': ' . afoideli_family_nbsp( $afoideli_tc_source ) ); ?></p>
		<?php endif; ?>
		</details>
	<?php endif; ?>
	<?php
	if ( null !== $afoideli_tc_m['packing'] ) :
		$afoideli_tc_pack = array_filter( (array) ( $afoideli_tc_m['packing']['columns'] ?? array() ), 'is_array' );
		$afoideli_tc_word = 'en' === $afoideli_tc_lang ? 'Packing' : 'Συσκευασία';
		?>
		<details class="tc-tests fb-rest">
			<summary class="ad-btn"><?php echo esc_html( $afoideli_tc_word ); ?></summary>
			<div class="ad-tablewrap" tabindex="0" role="region" aria-label="<?php echo esc_attr( $afoideli_tc_word ); ?>"><table class="ad-table ad-table--tech"><caption class="ad-sr"><?php echo esc_html( $afoideli_tc_word ); ?></caption><thead>
				<tr><?php foreach ( $afoideli_tc_pack as $afoideli_tc_col ) : ?><th scope="col"><?php echo esc_html( afoideli_family_text( $afoideli_tc_col['label'] ?? '', $afoideli_tc_lang ) ); ?></th><?php endforeach; ?></tr></thead><tbody>
		<?php foreach ( (array) $afoideli_tc_m['packing']['rows'] as $afoideli_tc_row ) : ?>
				<tr><?php foreach ( $afoideli_tc_pack as $afoideli_tc_col ) : ?><td><?php echo esc_html( afoideli_family_nbsp( afoideli_family_text( $afoideli_tc_row['cells'][ $afoideli_tc_col['key'] ?? '' ] ?? '', $afoideli_tc_lang ) ) ); ?></td><?php endforeach; ?></tr>
		<?php endforeach; ?>
			</tbody></table></div>
		</details>
	<?php endif; ?>
	<?php if ( array() !== $afoideli_tc_m['names'] ) : ?>
		<details class="tc-tests fb-rest">
			<summary class="ad-btn"><?php echo esc_html( ( 'en' === $afoideli_tc_lang ? 'Finishes' : 'Φινιρίσματα' ) . ' (' . count( $afoideli_tc_m['names'] ) . ')' ); ?></summary>
			<ul class="tc-namelist">
		<?php foreach ( $afoideli_tc_m['names'] as $afoideli_tc_word ) : ?>
				<li><?php echo esc_html( $afoideli_tc_word ); ?></li>
		<?php endforeach; ?>
			</ul>
		</details>
	<?php endif; ?>
	<?php if ( array() !== $afoideli_tc_m['downloads'] ) : ?>
		<ul class="ad-downloads<?php echo ! $afoideli_tc_m['tiles'] && count( $afoideli_tc_m['downloads'] ) > 4 ? ' tc-many' : ''; ?>">
		<?php
		foreach ( $afoideli_tc_m['downloads'] as $afoideli_tc_file ) :
			$afoideli_tc_label = afoideli_family_text( $afoideli_tc_file['label'] ?? '', $afoideli_tc_lang );
			$afoideli_tc_type  = is_string( $afoideli_tc_file['type'] ?? null ) ? $afoideli_tc_file['type'] : '';
			$afoideli_tc_meta  = implode( ' · ', array_filter( array( $afoideli_tc_type, is_string( $afoideli_tc_file['source'] ?? null ) ? $afoideli_tc_file['source'] : '' ), 'strlen' ) );
			$afoideli_tc_key   = afoideli_family_file_key( $afoideli_tc_file );
			$afoideli_tc_url   = is_string( $afoideli_tc_file['file'] ?? null ) && '' !== $afoideli_tc_file['file'] ? afoideli_family_media( $afoideli_tc_file['file'] ) : '';
			?>
			<li class="ad-download"><span class="ad-download__type" aria-hidden="true"><?php echo esc_html( $afoideli_tc_type ); ?></span><div><p class="ad-download__name"><?php echo esc_html( $afoideli_tc_label ); ?></p><?php echo '' !== $afoideli_tc_meta ? '<p class="ad-download__meta">' . esc_html( $afoideli_tc_meta ) . '</p>' : ''; ?></div>
			<?php if ( '' !== $afoideli_tc_url && 'request' !== ( $afoideli_tc_file['status'] ?? '' ) ) : ?>
				<a class="ad-btn ad-btn--secondary ad-download__action" href="<?php echo esc_url( $afoideli_tc_url ); ?>"><?php echo esc_html( afoideli_word( $afoideli_tc_lang, 'ds.download', 'en' === $afoideli_tc_lang ? 'Download' : 'Λήψη' ) ); ?><span class="ad-sr">: <?php echo esc_html( $afoideli_tc_label ); ?></span></a>
			<?php else : ?>
				<a data-request="document" data-file="<?php echo esc_attr( $afoideli_tc_key ); ?>" class="ad-btn ad-btn--secondary ad-download__action" href="<?php echo $afoideli_tc_href( $afoideli_tc_m['path'], array( 'doc' => $afoideli_tc_key ), 'enquiry' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the helper. ?>"><?php echo esc_html( $afoideli_tc_l['request_pdf'] ); ?><span class="ad-sr">: <?php echo esc_html( $afoideli_tc_label ); ?></span></a>
			<?php endif; ?>
			</li>
		<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	</div></section>
</div>
<?php endif; ?>
<?php echo afoideli_browse_html( $afoideli_tc_m['related'], $afoideli_tc_lang ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
<?php
$afoideli_band = $afoideli_tc_m['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
