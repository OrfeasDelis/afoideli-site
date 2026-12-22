<?php
/**
 * The main element of a tap collection's page (docs/design/pages/TAP_COLLECTION.md), printed from its model
 * (afoideli_tapcoll_model() in inc/tap-collection.php). v2 (D-182): the structure and class names are those of the
 * approved v2 proposal (docs/design/proposals/tap-collection/, pull request #109); every text and number comes from the
 * records, every interface word from afoideli_tapcoll_labels() or the site's messages. Without script the page is
 * complete: the finishes, every product with its type, its code and its link, the files and their requests are in this
 * HTML. Each product carries its finishes and their codes for the finish row and the code search (D-218: a card is one
 * link and a «+»; what a product's own page says is said there).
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
$afoideli_tp_fin   = $afoideli_tp_m['finishes'];

$afoideli_tp_icons = array(
	'prev'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M19 12H5M11 6l-6 6 6 6"></path></svg>',
	'next'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>',
	'close'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 6l12 12M18 6 6 18"></path></svg>',
	'plus'   => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M10 3.5v13M3.5 10h13"></path></svg>',
	'expand' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 10V4H10 M14 4H20V10 M20 14V20H14 M10 20H4V14"></path></svg>',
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
$afoideli_tp_filters = $afoideli_tp_m['filters'];
$afoideli_tp_names   = array(
	'kind'   => $afoideli_tp_l['type'],
	'mount'  => $afoideli_tp_l['mount'],
	'reach'  => $afoideli_tp_l['projection'],
);
$afoideli_tp_counter = static function ( $index, $total ) use ( $afoideli_tp_l, $afoideli_tp_icons ) {
	return '<span class="s-counter"><button type="button" data-step="-1" aria-label="' . esc_attr( $afoideli_tp_l['prev'] ) . '">' . $afoideli_tp_icons['prev'] . '</button>'
		. '<span class="ad-sr"><span class="s-index">' . esc_html( (string) ( $index + 1 ) ) . '</span> ' . esc_html( $afoideli_tp_l['of'] . ' ' . $total ) . '</span>'
		. '<button type="button" data-step="1" aria-label="' . esc_attr( $afoideli_tp_l['next'] ) . '">' . $afoideli_tp_icons['next'] . '</button></span>';
};
?><main id="main" class="site-main fb-collection fb-collection--fittings nt" data-afd="EnquirySiteProvider" data-afd-i="0" data-brand="<?php echo esc_attr( $afoideli_tp_m['brand']['name'] ); ?>" data-id="<?php echo esc_attr( $afoideli_tp_m['id'] ); ?>">
<div class="study">
	<div class="s-opening" data-pending="<?php echo esc_attr( $afoideli_tp_l['pending'] ); ?>">
		<?php echo afoideli_trail_html( $afoideli_tp_m['crumbs'], $afoideli_tp_lang ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>

		<div class="s-hero">
			<div class="s-name">
				<h1 id="collection-title"><?php echo esc_html( $afoideli_tp_m['name'] ); ?></h1>
				<a class="s-maker" href="<?php echo esc_url( afoideli_url( $afoideli_tp_m['brand']['path'] ) ); ?>"><?php echo afoideli_brand_mark( (string) $afoideli_tp_m['record']['brand'], $afoideli_tp_m['brand']['name'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></a>
			</div>
			<div class="s-gallery" role="group" aria-label="<?php echo esc_attr( $afoideli_tp_l['gallery'] ); ?>">
<?php if ( array() === $afoideli_tp_gallery ) : ?>
				<figure><span class="s-view ad-media--empty"><span class="ad-media__msg"><?php echo esc_html( $afoideli_tp_l['pending'] ); ?></span></span></figure>
<?php endif; ?>
<?php foreach ( $afoideli_tp_gallery as $afoideli_tp_i => $afoideli_tp_photo ) : ?>
				<figure>
					<a class="s-view" href="<?php echo esc_url( $afoideli_tp_photo['url'] ); ?>" aria-haspopup="dialog" aria-label="<?php echo esc_attr( $afoideli_tp_l['enlarge'] . ( '' !== $afoideli_tp_photo['alt'] ? ': ' . $afoideli_tp_photo['alt'] : '' ) ); ?>">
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
<?php if ( '' !== $afoideli_tp_m['summary'] ) : ?>
			<div class="s-copy">
				<p class="s-description"><?php echo esc_html( afoideli_family_nbsp( $afoideli_tp_m['summary'] ) ); ?></p>
			</div>
<?php endif; ?>
		</div>
	</div>
<?php if ( array() !== $afoideli_tp_gallery ) : ?>
	<dialog class="s-dialog s-full" id="s-full" aria-label="<?php echo esc_attr( $afoideli_tp_l['gallery'] ); ?>">
		<button type="button" class="s-close" aria-label="<?php echo esc_attr( $afoideli_tp_l['close'] ); ?>" data-close autofocus><?php echo $afoideli_tp_icons['close']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button><div class="s-plate"></div><div class="s-caption"><span class="s-line" aria-live="polite"></span><?php echo $afoideli_tp_many ? $afoideli_tp_counter( 0, count( $afoideli_tp_gallery ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts. ?></div>
	</dialog>
<?php endif; ?>
<?php
if ( array() !== $afoideli_tp_m['models'] ) :
	?>
	<section id="products" class="s-section no-models" aria-labelledby="products-title" data-card-sizes="auto, <?php echo esc_attr( $afoideli_tp_sizes['card'] ); ?>">
		<h2 id="products-title"><?php echo esc_html( $afoideli_tp_l['products'] ); ?></h2>
		<p class="no-status ad-sr" role="status" aria-atomic="true" data-one="<?php echo esc_attr( $afoideli_tp_l['count_one'] ); ?>" data-many="<?php echo esc_attr( $afoideli_tp_l['count'] ); ?>"></p>
	<?php if ( array() !== $afoideli_tp_fin['list'] && ! $afoideli_tp_fin['filter'] && array() === array_filter( array_column( $afoideli_tp_fin['list'], 'swatch' ) ) ) : ?>
		<p class="no-finishes" id="finishes"><span><?php echo esc_html( $afoideli_tp_l['finishes'] ); ?></span> <?php echo esc_html( implode( ', ', array_column( $afoideli_tp_fin['list'], 'name' ) ) ); ?></p>
	<?php elseif ( array() !== $afoideli_tp_fin['list'] ) : ?>
		<fieldset class="no-finishes<?php echo array() === array_filter( array_column( $afoideli_tp_fin['list'], 'swatch' ) ) ? ' is-named' : ''; ?>" id="finishes"<?php echo $afoideli_tp_fin['filter'] ? '' : ' disabled'; ?>>
			<legend><?php echo esc_html( $afoideli_tp_l['finishes'] ); ?></legend>
			<div>
		<?php if ( $afoideli_tp_fin['filter'] ) : ?>
				<label class="no-all"><input type="radio" name="fin" value="" checked><span><?php echo esc_html( $afoideli_tp_l['all'] ); ?></span></label>
		<?php endif; ?>
		<?php foreach ( $afoideli_tp_fin['list'] as $afoideli_tp_finish ) : ?>
				<label><?php if ( $afoideli_tp_fin['filter'] ) : ?><input type="radio" name="fin" value="<?php echo esc_attr( $afoideli_tp_finish['id'] ); ?>" aria-label="<?php echo esc_attr( $afoideli_tp_finish['name'] ); ?>"><?php endif; ?><?php if ( '' !== $afoideli_tp_finish['swatch'] ) : ?><img src="<?php echo esc_url( $afoideli_tp_finish['swatch'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_tp_finish['swatch'], 0, $afoideli_tp_sizes['disc'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> width="300" height="300" alt="" decoding="async" loading="lazy"><?php else : ?><span class="no-disc ad-media--empty"></span><?php endif; ?><span class="no-mark"><?php echo esc_html( $afoideli_tp_finish['name'] ); ?></span></label>
		<?php endforeach; ?>
			</div>
		</fieldset>
	<?php endif; ?>
		<div class="no-search" hidden>
			<label><?php echo esc_html( $afoideli_tp_l['find'] ); ?><input type="search" name="cod" autocomplete="off" spellcheck="false" aria-controls="nt-results"></label>
	<?php
	foreach ( array( 'kind' => 'typ', 'mount' => 'mnt', 'reach' => 'prj' ) as $afoideli_tp_filter => $afoideli_tp_key ) :
		if ( array() === $afoideli_tp_filters[ $afoideli_tp_filter ] ) {
			continue;
		}
		?>
			<label><?php echo esc_html( $afoideli_tp_names[ $afoideli_tp_filter ] ); ?><select name="<?php echo esc_attr( $afoideli_tp_key ); ?>" data-filter="<?php echo esc_attr( $afoideli_tp_filter ); ?>" aria-controls="nt-results"><option value=""><?php echo esc_html( $afoideli_tp_l['all'] ); ?></option><?php foreach ( $afoideli_tp_filters[ $afoideli_tp_filter ] as $afoideli_tp_option ) : ?><option value="<?php echo esc_attr( $afoideli_tp_option['value'] ); ?>"><?php echo esc_html( $afoideli_tp_option['label'] ); ?></option><?php endforeach; ?></select></label>
	<?php endforeach; ?>
			<button class="s-link no-clear" type="button" disabled><?php echo esc_html( $afoideli_tp_l['clear'] ); ?></button>
		</div>
		<p class="no-miss" hidden><?php echo esc_html( $afoideli_tp_l['empty'] ); ?></p>
		<div class="no-groups" id="nt-results">
	<?php
	foreach ( $afoideli_tp_m['groups'] as $afoideli_tp_group ) :
		?>
			<section class="no-group nt-<?php echo esc_attr( $afoideli_tp_group['id'] ); ?>" id="products-<?php echo esc_attr( $afoideli_tp_group['id'] ); ?>" aria-labelledby="products-<?php echo esc_attr( $afoideli_tp_group['id'] ); ?>-title">
				<h3 id="products-<?php echo esc_attr( $afoideli_tp_group['id'] ); ?>-title"><?php echo esc_html( $afoideli_tp_group['name'] ); ?></h3>
				<ul id="grid-<?php echo esc_attr( $afoideli_tp_group['id'] ); ?>">
		<?php
		foreach ( $afoideli_tp_group['models'] as $afoideli_tp_index ) :
			$afoideli_tp_item  = $afoideli_tp_m['models'][ $afoideli_tp_index ];
			?>
					<li class="no-card" id="<?php echo esc_attr( $afoideli_tp_item['id'] ); ?>" data-kind="<?php echo esc_attr( $afoideli_tp_item['kind'] ); ?>" data-mount="<?php echo esc_attr( $afoideli_tp_item['mount'] ); ?>" data-reach="<?php echo esc_attr( $afoideli_tp_item['reach'] ); ?>"<?php echo '' !== $afoideli_tp_item['shown_name'] ? ' data-shown="' . esc_attr( $afoideli_tp_item['shown_name'] ) . '"' : ''; ?><?php echo null !== $afoideli_tp_item['built'] ? ' data-built="' . esc_attr( $afoideli_tp_item['built']['code'] ) . '"' : ''; ?>>
						<a class="no-product" href="<?php echo esc_url( afoideli_url( $afoideli_tp_item['path'] ) ); ?>">
							<figure><div<?php echo $afoideli_tp_item['contain'] ? '' : ' class="no-context"'; ?>>
			<?php if ( '' !== $afoideli_tp_item['image']['url'] ) : ?>
								<?php echo $afoideli_tp_img( $afoideli_tp_item['image'], $afoideli_tp_sizes['card'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
			<?php else : ?>
								<span class="ad-media__msg"><?php echo esc_html( $afoideli_tp_l['pending'] ); ?></span>
			<?php endif; ?>
							</div></figure>
							<h4><?php echo esc_html( $afoideli_tp_item['heading'] ); ?></h4>
			<?php if ( $afoideli_tp_item['heading'] !== $afoideli_tp_item['reference'] ) : ?>
							<span class="no-ref"><?php echo $afoideli_tp_ref( $afoideli_tp_item['reference'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the helper. ?></span>
			<?php endif; ?>
			<?php $afoideli_tp_reach = $afoideli_tp_item['projection'] ?? $afoideli_tp_item['length']; ?>
			<?php if ( null !== $afoideli_tp_reach ) : ?>
							<span class="no-proj"><span><?php echo esc_html( $afoideli_tp_reach['label'] ); ?></span> <?php echo esc_html( afoideli_family_nbsp( $afoideli_tp_reach['value'] ) ); ?></span>
			<?php endif; ?>
						</a>
						<button type="button" class="ad-savebtn site-savebtn no-save" aria-pressed="false" aria-label="<?php echo esc_attr( $afoideli_tp_l['save'] . ': ' . $afoideli_tp_item['reference'] ); ?>" data-afd="SaveToggle" data-afd-i="<?php echo esc_attr( (string) $afoideli_tp_item['save'] ); ?>" hidden><?php echo $afoideli_tp_icons['plus']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></button>
			<?php if ( array() !== $afoideli_tp_item['finishes'] ) : ?>
						<ul class="no-codes" hidden>
				<?php
				foreach ( $afoideli_tp_item['finishes'] as $afoideli_tp_option ) :
					$afoideli_tp_variant = $afoideli_tp_option['photo'];
					?>
							<li data-finish="<?php echo esc_attr( $afoideli_tp_option['id'] ); ?>" data-name="<?php echo esc_attr( $afoideli_tp_option['name'] ); ?>"<?php
							if ( null !== $afoideli_tp_variant ) {
								echo ' data-photo="' . esc_url( $afoideli_tp_variant['url'] ) . '"';
								echo afoideli_family_srcset_data( 'photo-srcset', $afoideli_tp_variant['url'], $afoideli_tp_variant['width'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
								echo ' data-width="' . esc_attr( (string) $afoideli_tp_variant['width'] ) . '" data-height="' . esc_attr( (string) $afoideli_tp_variant['height'] ) . '"';
								echo ' data-alt="' . esc_attr( $afoideli_tp_variant['alt'] ) . '"';
							}
							?>><?php echo esc_html( $afoideli_tp_option['code'] ); ?></li>
				<?php endforeach; ?>
						</ul>
			<?php endif; ?>
					</li>
		<?php endforeach; ?>
				</ul>
				<button class="s-link no-more" type="button" aria-controls="grid-<?php echo esc_attr( $afoideli_tp_group['id'] ); ?>" aria-expanded="false" hidden><span class="nt-show"><?php echo esc_html( $afoideli_tp_l['show_all'] ); ?></span><span class="nt-less"><?php echo esc_html( $afoideli_tp_l['show_fewer'] ); ?></span></button>
			</section>
	<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>
<?php
$afoideli_tp_tech = $afoideli_tp_m['technical'];
if ( array() !== $afoideli_tp_m['facts'] || null !== $afoideli_tp_tech || array() !== $afoideli_tp_m['downloads'] ) :
	?>
	<div id="documents" class="s-section no-doc">
	<?php if ( array() !== $afoideli_tp_m['facts'] || null !== $afoideli_tp_tech ) : ?>
		<section aria-labelledby="technical-title">
			<h2 id="technical-title"><?php echo esc_html( $afoideli_tp_l['technical'] ); ?></h2>
		<?php if ( array() !== $afoideli_tp_m['facts'] ) : ?>
			<ul><?php foreach ( $afoideli_tp_m['facts'] as $afoideli_tp_line ) : ?><li><?php echo esc_html( afoideli_family_nbsp( $afoideli_tp_line ) ); ?></li><?php endforeach; ?></ul>
		<?php endif; ?>
		<?php
		if ( null !== $afoideli_tp_tech ) :
			$afoideli_tp_cols = array_values( (array) ( $afoideli_tp_tech['columns'] ?? array() ) );
			?>
			<div class="no-scroll" tabindex="0" role="region" aria-labelledby="technical-title"><table><thead><tr><th scope="col"><?php echo esc_html( $afoideli_tp_l['property'] ); ?></th><?php foreach ( $afoideli_tp_cols as $afoideli_tp_col ) : ?><th scope="col"><?php echo esc_html( afoideli_family_nbsp( afoideli_family_text( $afoideli_tp_col, $afoideli_tp_lang ) ) ); ?></th><?php endforeach; ?></tr></thead><tbody>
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
		<?php endif; ?>
		</section>
	<?php endif; ?>
	<?php if ( array() !== $afoideli_tp_m['downloads'] ) : ?>
		<section aria-labelledby="files-title">
			<h2 id="files-title"><?php echo esc_html( $afoideli_tp_l['files'] ); ?></h2>
		<?php
		foreach ( $afoideli_tp_m['downloads'] as $afoideli_tp_file ) :
			$afoideli_tp_label = afoideli_family_text( $afoideli_tp_file['label'] ?? '', $afoideli_tp_lang );
			$afoideli_tp_type  = is_string( $afoideli_tp_file['type'] ?? null ) ? $afoideli_tp_file['type'] : '';
			$afoideli_tp_key   = afoideli_family_file_key( $afoideli_tp_file );
			$afoideli_tp_url   = is_string( $afoideli_tp_file['file'] ?? null ) && '' !== $afoideli_tp_file['file'] && 'request' !== ( $afoideli_tp_file['status'] ?? '' ) ? afoideli_family_media( $afoideli_tp_file['file'] ) : '';
			?>
			<?php if ( '' !== $afoideli_tp_url ) : ?>
			<a class="no-file" href="<?php echo esc_url( $afoideli_tp_url ); ?>"><span><?php echo esc_html( $afoideli_tp_label ); ?></span> <span class="s-link"><?php echo esc_html( trim( $afoideli_tp_l['download'] . ' ' . $afoideli_tp_type ) ); ?></span></a>
			<?php else : ?>
			<a class="no-file" href="<?php echo esc_url( afoideli_url( $afoideli_tp_m['path'] . '?' . http_build_query( array( 'doc' => $afoideli_tp_key ), '', '&', PHP_QUERY_RFC3986 ) . '#enquiry' ) ); ?>" data-file="<?php echo esc_attr( $afoideli_tp_key ); ?>" data-label="<?php echo esc_attr( $afoideli_tp_label . ( '' !== $afoideli_tp_type ? ' (' . $afoideli_tp_type . ')' : '' ) ); ?>"><span><?php echo esc_html( $afoideli_tp_label ); ?></span> <span class="s-link"><?php echo esc_html( '' !== $afoideli_tp_type ? sprintf( $afoideli_tp_l['request_file'], $afoideli_tp_type ) : $afoideli_tp_l['request'] ); ?></span></a>
			<?php endif; ?>
		<?php endforeach; ?>
		</section>
	<?php endif; ?>
	</div>
<?php endif; ?>
</div>
<?php echo afoideli_browse_html( $afoideli_tp_m['related'], $afoideli_tp_lang ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
<?php
$afoideli_band = $afoideli_tp_m['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
