<?php
/**
 * The main element of a tile product's page (docs/design/pages/PRODUCT_SHEET.md), printed from its model
 * (afoideli_ps_model() in inc/product-sheet.php). The structure, class names and data attributes are those of the
 * approved proposal (docs/design/proposals/product-sheet/), so that its script could be ported without changing this
 * markup; every text and number comes from the record, every interface word from afoideli_ps_labels() or the site's
 * messages. Without script the page is complete: the name, the maker, every finish with its name and code, the facts,
 * the room's links and the request band are in this HTML.
 *
 * Expects $afoideli_ps, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_ps_m    = $afoideli_ps;
$afoideli_ps_l    = $afoideli_ps_m['labels'];
$afoideli_ps_lang = $afoideli_ps_m['lang'];
$afoideli_ps_sel  = $afoideli_ps_m['selection'];
$afoideli_ps_ch   = $afoideli_ps_m['chosen'];
$afoideli_ps_pic  = $afoideli_ps_m['picture'];
$afoideli_ps_room = $afoideli_ps_m['room'];
$afoideli_ps_f    = $afoideli_ps_m['facts'];
$afoideli_ps_gen  = $afoideli_ps_m['general'];
$afoideli_ps_sizes = afoideli_ps_sizes();

// The theme's icons (the proposal's, which are the design system's).
$afoideli_ps_icons = array(
	'enlarge' => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M12 3.5h4.5V8M8 16.5H3.5V12M3.5 8V3.5H8M16.5 12v4.5H12"></path></svg>',
	'info'    => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true"><circle cx="10" cy="10" r="7.25"></circle><path d="M10 9v5M10 6.25v.5"></path></svg>',
	'save'    => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M10 3.5v13M3.5 10h13"></path></svg>',
	'close'   => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M4.5 4.5l11 11M15.5 4.5l-11 11"></path></svg>',
	'prev'    => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M17 10H3.5M8.5 5l-5 5 5 5"></path></svg>',
	'next'    => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M3 10h13.5M11.5 5l5 5-5 5"></path></svg>',
);

$afoideli_ps_ask   = 'samples' === $afoideli_ps_m['request'] ? $afoideli_ps_l['samples'] : $afoideli_ps_l['enquiry'];
$afoideli_ps_query = null !== $afoideli_ps_ch ? afoideli_ps_finish_query( $afoideli_ps_ch ) : '';
$afoideli_ps_photos = array_values(
	array_filter(
		$afoideli_ps_m['finishes'],
		static function ( $finish ) {
			return null !== $finish['photo'];
		}
	)
);
$afoideli_ps_states = array(
	'unavailable' => afoideli_word( $afoideli_ps_lang, 'ds.unavailable', 'en' === $afoideli_ps_lang ? 'Not available' : 'Δεν διατίθεται' ),
	'unknown'     => afoideli_word( $afoideli_ps_lang, 'ds.onRequest', 'en' === $afoideli_ps_lang ? 'On request' : 'Κατόπιν ερωτήματος' ),
);
?><main id="main" class="site-main fb-product ps" data-afd="EnquirySiteProvider" data-afd-i="0"><div class="shell ps-wrap" data-product="<?php echo esc_attr( $afoideli_ps_m['id'] ); ?>" data-pending="<?php echo esc_attr( $afoideli_ps_l['pending'] ); ?>" data-collection="<?php echo esc_attr( null !== $afoideli_ps_m['coll'] ? $afoideli_ps_m['coll']['name'] : '' ); ?>"<?php echo null !== $afoideli_ps_gen ? ' data-general="' . esc_url( $afoideli_ps_gen['url'] ) . '" data-general-alt="' . esc_attr( $afoideli_ps_gen['alt'] ) . '" data-general-width="' . esc_attr( (string) $afoideli_ps_gen['width'] ) . '" data-general-height="' . esc_attr( (string) $afoideli_ps_gen['height'] ) . '"' . afoideli_family_srcset_data( 'general-srcset', $afoideli_ps_gen['url'], $afoideli_ps_gen['width'] ) : ''; ?>>
<?php echo afoideli_trail_html( $afoideli_ps_m['crumbs'], $afoideli_ps_lang ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>

	<div class="ps-title" data-block="title">
		<h1 class="type-h1<?php echo esc_attr( afoideli_look_name( $afoideli_ps_m['name'] ) ); ?>"><?php echo esc_html( $afoideli_ps_m['name'] ); ?></h1>
		<?php echo '' !== $afoideli_ps_m['type'] ? '<p class="ps-type">' . esc_html( $afoideli_ps_m['type'] ) . '</p>' : ''; ?>
		<a class="ps-maker" href="<?php echo esc_url( afoideli_url( $afoideli_ps_m['brand']['path'] ) ); ?>"><?php echo afoideli_brand_mark( (string) $afoideli_ps_m['record']['brand'], $afoideli_ps_m['brand']['name'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></a>
	</div>

	<div class="ps-sheet" data-block="sheet" id="sheet">
		<figure class="ps-stage<?php echo esc_attr( $afoideli_ps_m['stage']['class'] ); ?>"<?php echo '' !== $afoideli_ps_m['stage']['style'] ? ' style="' . esc_attr( $afoideli_ps_m['stage']['style'] ) . '"' : ''; ?>>
<?php if ( null !== $afoideli_ps_pic ) : ?>
			<a class="ps-open<?php echo null !== $afoideli_ps_m['guides'] ? ' is-reviewed' : ''; ?>" href="<?php echo esc_url( $afoideli_ps_pic['url'] ); ?>" aria-haspopup="dialog">
				<span class="ps-piece" data-sizes="<?php echo esc_attr( $afoideli_ps_sizes['piece'] ); ?>">
					<img src="<?php echo esc_url( $afoideli_ps_pic['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_ps_pic['url'], $afoideli_ps_pic['width'], $afoideli_ps_sizes['piece'], false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> alt="<?php echo esc_attr( $afoideli_ps_pic['alt'] ); ?>"<?php echo $afoideli_ps_pic['width'] > 0 ? ' width="' . esc_attr( (string) $afoideli_ps_pic['width'] ) . '" height="' . esc_attr( (string) $afoideli_ps_pic['height'] ) . '"' : ''; ?> decoding="async" fetchpriority="high">
				</span>
				<span class="ps-expand"><span class="ad-sr"><?php echo esc_html( $afoideli_ps_l['enlarge'] ); ?></span><?php echo $afoideli_ps_icons['enlarge']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></span>
			</a>
<?php else : ?>
			<a class="ps-open" aria-haspopup="dialog">
				<span class="ps-piece ad-media--empty" data-sizes="<?php echo esc_attr( $afoideli_ps_sizes['piece'] ); ?>"><span class="ad-media__msg"><?php echo esc_html( $afoideli_ps_l['pending'] ); ?></span></span>
				<span class="ps-expand"><span class="ad-sr"><?php echo esc_html( $afoideli_ps_l['enlarge'] ); ?></span><?php echo $afoideli_ps_icons['enlarge']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</a>
<?php endif; ?>
<?php if ( count( $afoideli_ps_photos ) > 1 ) : ?>
			<figcaption><noscript><span class="ps-originals type-body-sm"><?php foreach ( $afoideli_ps_photos as $afoideli_ps_finish ) : ?><a class="ad-link" href="<?php echo esc_url( $afoideli_ps_finish['photo']['url'] ); ?>"><?php echo esc_html( implode( ', ', array_filter( array( $afoideli_ps_finish['name'], $afoideli_ps_finish['group'] ), 'strlen' ) ) ); ?></a><?php endforeach; ?></span></noscript></figcaption>
<?php endif; ?>
<?php if ( array() !== $afoideli_ps_m['shots'] ) : ?>
			<div class="ps-shots">
	<?php foreach ( $afoideli_ps_m['shots'] as $afoideli_ps_shot ) : ?>
				<span class="ps-shot<?php echo esc_attr( $afoideli_ps_shot['stage']['class'] ); ?>" style="<?php echo esc_attr( $afoideli_ps_shot['stage']['style'] ); ?>"><img src="<?php echo esc_url( $afoideli_ps_shot['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_ps_shot['url'], $afoideli_ps_shot['width'], '(max-width: 760px) 100vw, 50vw' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> alt="<?php echo esc_attr( $afoideli_ps_shot['alt'] ); ?>" width="<?php echo esc_attr( (string) $afoideli_ps_shot['width'] ); ?>" height="<?php echo esc_attr( (string) $afoideli_ps_shot['height'] ); ?>" loading="lazy" decoding="async"></span>
	<?php endforeach; ?>
			</div>
<?php endif; ?>
		</figure>

		<section class="ps-panel" aria-labelledby="options">
			<h2 class="ad-sr" id="options"><?php echo esc_html( $afoideli_ps_l['options'] ); ?></h2>
			<p role="status" class="ps-warning type-body-sm"<?php echo '' === $afoideli_ps_m['notice'] ? ' hidden' : ''; ?> data-text="<?php echo esc_attr( $afoideli_ps_l['not_found'] ); ?>"><?php echo $afoideli_ps_icons['info']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $afoideli_ps_m['notice'] ); ?></span></p>
<?php if ( ! $afoideli_ps_m['tile'] && '' !== $afoideli_ps_m['note'] ) : ?>
			<p class="ps-intro type-body"><?php echo esc_html( $afoideli_ps_m['note'] ); ?></p>
<?php endif; ?>
<?php if ( null !== $afoideli_ps_ch ) : ?>
			<fieldset class="ps-chooser">
				<legend><?php echo esc_html( $afoideli_ps_l['colour'] ); ?></legend>
				<div class="ps-palette">
	<?php foreach ( $afoideli_ps_m['finishes'] as $afoideli_ps_index => $afoideli_ps_finish ) : ?>
					<label class="ps-choice<?php echo 'documented' !== $afoideli_ps_finish['status'] ? ' is-' . esc_attr( $afoideli_ps_finish['status'] ) : ''; ?>">
						<input class="ad-sr" type="radio" name="article" value="<?php echo esc_attr( $afoideli_ps_finish['id'] ); ?>" data-code="<?php echo esc_attr( (string) $afoideli_ps_finish['code'] ); ?>"<?php echo '' !== $afoideli_ps_finish['fin'] ? ' data-fin="' . esc_attr( $afoideli_ps_finish['fin'] ) . '"' : ''; ?> data-row="<?php echo esc_attr( null === $afoideli_ps_finish['row'] ? '' : (string) $afoideli_ps_finish['row'] ); ?>"<?php echo null !== $afoideli_ps_finish['photo'] ? ' data-photo="' . esc_url( $afoideli_ps_finish['photo']['url'] ) . '" data-alt="' . esc_attr( $afoideli_ps_finish['photo']['alt'] ) . '" data-width="' . esc_attr( (string) $afoideli_ps_finish['photo']['width'] ) . '" data-height="' . esc_attr( (string) $afoideli_ps_finish['photo']['height'] ) . '"' . afoideli_family_srcset_data( 'photo-srcset', $afoideli_ps_finish['photo']['url'], $afoideli_ps_finish['photo']['width'] ) : ''; ?><?php echo $afoideli_ps_index === $afoideli_ps_sel['index'] ? ' checked' : ''; ?><?php echo $afoideli_ps_index === $afoideli_ps_sel['first'] ? ' data-first' : ''; ?><?php echo 'unavailable' === $afoideli_ps_finish['status'] ? ' disabled' : ''; ?> hidden>
		<?php if ( '' !== $afoideli_ps_finish['swatch'] ) : ?>
						<span class="ps-square"<?php echo null !== $afoideli_ps_finish['photo'] ? ' data-sizes="' . esc_attr( $afoideli_ps_sizes['thumbnail'] ) . '"' : ''; ?>><img src="<?php echo esc_url( $afoideli_ps_finish['swatch'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_ps_finish['swatch'], 0, $afoideli_ps_sizes['square'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> alt="" width="1600" height="1600" loading="lazy" decoding="async"></span>
		<?php elseif ( ! empty( $afoideli_ps_finish['photo']['url'] ) ) : ?>
						<span class="ps-square ps-thumbnail"><img src="<?php echo esc_url( $afoideli_ps_finish['photo']['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_ps_finish['photo']['url'], $afoideli_ps_finish['photo']['width'], $afoideli_ps_sizes['thumbnail'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> alt="" width="<?php echo esc_attr( (string) ( $afoideli_ps_finish['photo']['width'] ?: 96 ) ); ?>" height="<?php echo esc_attr( (string) ( $afoideli_ps_finish['photo']['height'] ?: 96 ) ); ?>" loading="lazy" decoding="async"></span>
		<?php endif; ?>
						<span class="ps-colour type-body-sm"><?php echo esc_html( $afoideli_ps_finish['name'] ); ?></span>
		<?php if ( '' !== $afoideli_ps_finish['group'] ) : ?>
						<span class="ps-group type-caption"><?php echo esc_html( $afoideli_ps_finish['group'] ); ?></span>
		<?php endif; ?>
		<?php if ( null !== $afoideli_ps_finish['code'] ) : ?>
						<span class="ps-number type-caption ad-tech"><?php echo esc_html( $afoideli_ps_finish['code'] ); ?></span>
		<?php endif; ?>
		<?php if ( 'documented' !== $afoideli_ps_finish['status'] ) : ?>
						<span class="ps-state type-caption"><?php echo esc_html( $afoideli_ps_states[ $afoideli_ps_finish['status'] ] ); ?></span>
		<?php endif; ?>
					</label>
	<?php endforeach; ?>
				</div>
			</fieldset>
<?php endif; ?>
<?php
$afoideli_ps_fact = static function ( $label, $value, $class = '' ) {
	return '<div' . ( '' !== $class ? ' class="' . $class . '"' : '' ) . '><dt>' . esc_html( $label ) . '</dt><dd>' . nl2br( esc_html( $value ) ) . '</dd></div>';
};
// The facts of one row of the record's sizes; where finishes have rows of their own, the chosen finish's shows.
$afoideli_ps_code = null !== $afoideli_ps_ch ? (string) $afoideli_ps_ch['code'] : '';
$afoideli_ps_any  = array() !== array_filter( array_column( $afoideli_ps_m['finishes'], 'code' ) );
$afoideli_ps_at   = afoideli_ps_row_facts( $afoideli_ps_f, $afoideli_ps_ch['row'] ?? null );
?>
			<dl class="ps-facts">
<?php if ( $afoideli_ps_any ) : ?>
				<div class="ps-code-wrap"<?php echo '' === $afoideli_ps_code ? ' hidden' : ''; ?>><dt><?php echo esc_html( $afoideli_ps_l['code'] ); ?></dt><dd class="ps-code"><?php echo esc_html( $afoideli_ps_code ); ?></dd></div>
<?php endif; ?>
<?php foreach ( $afoideli_ps_f['rows'] as $afoideli_ps_row ) : ?>
	<?php foreach ( $afoideli_ps_f['columns'] as $afoideli_ps_key => $afoideli_ps_label ) : ?>
		<?php if ( '' !== $afoideli_ps_row[ $afoideli_ps_key ] ) : ?>
				<div class="ps-spec" data-row="<?php echo esc_attr( null === $afoideli_ps_row['index'] ? '' : (string) $afoideli_ps_row['index'] ); ?>"<?php echo $afoideli_ps_row === $afoideli_ps_at ? '' : ' hidden'; ?>><dt><?php echo esc_html( $afoideli_ps_label ); ?></dt><dd><?php echo esc_html( $afoideli_ps_row[ $afoideli_ps_key ] ); ?></dd></div>
		<?php endif; ?>
	<?php endforeach; ?>
<?php endforeach; ?>
<?php
foreach ( $afoideli_ps_f['uses'] as $afoideli_ps_use ) {
	echo $afoideli_ps_fact( $afoideli_ps_use['label'], $afoideli_ps_use['value'], 'ps-use' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
}
foreach ( $afoideli_ps_m['tile'] ? array() : $afoideli_ps_f['more'] as $afoideli_ps_one ) {
	echo $afoideli_ps_fact( $afoideli_ps_one['label'], $afoideli_ps_one['value'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
}
?>
			</dl>
<?php foreach ( $afoideli_ps_m['features'] as $afoideli_ps_feature ) : ?>
			<p class="ps-feature"><?php echo esc_html( $afoideli_ps_feature ); ?></p>
<?php endforeach; ?>
			<div class="ps-actions" data-block="action">
				<a class="ad-btn ad-btn--primary ps-request" data-request="<?php echo esc_attr( $afoideli_ps_m['request'] ); ?>" href="<?php echo esc_url( afoideli_url( $afoideli_ps_m['path'] ) . ( '' !== $afoideli_ps_query ? '?' . $afoideli_ps_query : '' ) . '#enquiry' ); ?>"><?php echo esc_html( $afoideli_ps_ask ); ?></a>
				<button type="button" class="ad-btn ad-btn--secondary ps-save" aria-pressed="false" hidden><?php echo $afoideli_ps_icons['save']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $afoideli_ps_l['save'] ); ?></span></button>
			</div>
<?php if ( array() !== $afoideli_ps_m['downloads'] ) : ?>
			<ul class="ps-files" id="files">
	<?php foreach ( $afoideli_ps_m['downloads'] as $afoideli_ps_file ) : ?>
				<li><a href="#enquiry"><span><?php echo esc_html( $afoideli_ps_file['label'] ); ?></span><span><?php echo esc_html( sprintf( $afoideli_ps_l['request_file'], $afoideli_ps_file['type'] ) ); ?></span></a></li>
	<?php endforeach; ?>
			</ul>
<?php endif; ?>
<?php if ( $afoideli_ps_m['tile'] && ( '' !== $afoideli_ps_m['note'] || array() !== $afoideli_ps_f['more'] ) ) : ?>
			<details class="catalogue-fold ps-details">
				<summary><h2 class="type-h3"><?php echo esc_html( $afoideli_ps_l['more'] ); ?></h2></summary>
	<?php if ( '' !== $afoideli_ps_m['note'] ) : ?>
				<p class="ps-lead"><?php echo esc_html( $afoideli_ps_m['note'] ); ?></p>
	<?php endif; ?>
	<?php if ( array() !== $afoideli_ps_f['more'] ) : ?>
				<dl class="ps-facts ps-more">
		<?php
		foreach ( $afoideli_ps_f['more'] as $afoideli_ps_one ) {
			echo $afoideli_ps_fact( $afoideli_ps_one['label'], $afoideli_ps_one['value'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
		}
		?>
				</dl>
	<?php endif; ?>
			</details>
<?php endif; ?>
		</section>
	</div>
<?php if ( null !== $afoideli_ps_room ) : ?>

	<section class="ps-room" id="room" aria-labelledby="room-title">
		<h2 class="type-h2" id="room-title"><?php echo esc_html( $afoideli_ps_l['room'] ); ?></h2>
		<a class="ps-room-photo" aria-haspopup="dialog" href="<?php echo esc_url( $afoideli_ps_room['photo']['url'] ); ?>">
			<img src="<?php echo esc_url( $afoideli_ps_room['photo']['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_ps_room['photo']['url'], $afoideli_ps_room['photo']['width'], $afoideli_ps_sizes['room'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?><?php echo $afoideli_ps_room['photo']['width'] > 0 ? ' width="' . esc_attr( (string) $afoideli_ps_room['photo']['width'] ) . '" height="' . esc_attr( (string) $afoideli_ps_room['photo']['height'] ) . '"' : ''; ?> alt="<?php echo esc_attr( $afoideli_ps_room['photo']['alt'] ); ?>"<?php echo '' !== $afoideli_ps_room['photo']['position'] ? ' style="object-position:' . esc_attr( $afoideli_ps_room['photo']['position'] ) . '"' : ''; ?> loading="lazy" decoding="async">
			<span class="ps-expand"><span class="ad-sr"><?php echo esc_html( $afoideli_ps_l['enlarge'] ); ?></span><?php echo $afoideli_ps_icons['enlarge']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		</a>
		<div class="ps-caption">
	<?php foreach ( $afoideli_ps_room['rows'] as $afoideli_ps_row ) : ?>
			<a<?php echo $afoideli_ps_row['own'] ? ' class="ps-match" data-code="' . esc_attr( $afoideli_ps_row['code'] ) . '"' : ''; ?> href="<?php echo esc_url( $afoideli_ps_row['href'] ); ?>">
				<span class="ps-chip"><?php if ( '' !== $afoideli_ps_row['swatch'] ) : ?><img src="<?php echo esc_url( $afoideli_ps_row['swatch'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_ps_row['swatch'], 0, $afoideli_ps_sizes['chip'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> alt="" width="1600" height="1600" loading="lazy" decoding="async"><?php endif; ?></span>
				<span><span class="type-body"><?php echo esc_html( $afoideli_ps_row['title'] ); ?></span><span class="ps-line"><?php foreach ( $afoideli_ps_row['facts'] as $afoideli_ps_one ) : ?><span><?php echo esc_html( $afoideli_ps_one ); ?></span><?php endforeach; ?></span></span>
			</a>
	<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>

	<?php echo afoideli_browse_html( $afoideli_ps_m['siblings'], $afoideli_ps_lang ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
	<?php echo afoideli_look_room_html( $afoideli_ps_m['closing'], $afoideli_ps_lang ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>

	<dialog class="ps-viewer" aria-modal="true" aria-labelledby="view-title">
		<div class="ps-bar">
			<p class="type-body" id="view-title"><?php echo esc_html( $afoideli_ps_m['name'] ); ?></p>
			<button type="button" class="ps-close" aria-label="<?php echo esc_attr( $afoideli_ps_l['close'] ); ?>" autofocus><?php echo $afoideli_ps_icons['close']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		</div>
		<div class="ps-zoom"></div>
		<div class="ps-controls"<?php echo count( $afoideli_ps_m['finishes'] ) < 2 ? ' hidden' : ''; ?>>
			<button type="button" data-step="-1" aria-label="<?php echo esc_attr( $afoideli_ps_l['prev'] ); ?>"><?php echo $afoideli_ps_icons['prev']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			<p class="ad-tech type-body" role="status"></p>
			<button type="button" data-step="1" aria-label="<?php echo esc_attr( $afoideli_ps_l['next'] ); ?>"><?php echo $afoideli_ps_icons['next']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		</div>
	</dialog>
</div>
<?php
$afoideli_band = $afoideli_ps_m['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
