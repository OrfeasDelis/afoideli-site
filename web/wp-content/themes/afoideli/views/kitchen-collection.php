<?php
/**
 * The main element of a kitchen collection's page (docs/design/pages/KITCHEN_COLLECTION.md), printed from its model
 * (afoideli_kc_model() in inc/kitchen-collection.php). The structure and class names are those of the approved v2
 * proposal (docs/design/proposals/kitchen-collection/); every text and number comes from the record or the listing
 * tables, every interface word from afoideli_kc_labels() or the site's messages. Without script the page is complete:
 * every composition of the page with its legend (its address, /products/<slug>, answers with this page at the
 * composition, so its card is no link), every door in the maker's words, the finishes, the cabinets
 * and the files; the script groups the compositions by layout or door.
 *
 * Expects $afoideli_kc, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_kc_m     = $afoideli_kc;
$afoideli_kc_l     = $afoideli_kc_m['labels'];
$afoideli_kc_lang  = $afoideli_kc_m['lang'];
$afoideli_kc_en    = 'en' === $afoideli_kc_lang;
$afoideli_kc_sizes = afoideli_kc_sizes();
$afoideli_kc_maker = $afoideli_kc_m['brand']['name'];

$afoideli_kc_icons = array(
	'prev'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M3 12H21M11 4L3 12L11 20"/></svg>',
	'next'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M3 12H21M13 4L21 12L13 20"/></svg>',
	'close'  => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M4 4L20 20M4 20L20 4"/></svg>',
	'expand' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M4 10V4H10 M14 4H20V10 M20 14V20H14 M10 20H4V14"/></svg>',
	'plus'   => '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M10 3.5v13M3.5 10h13"></path></svg>',
);

/**
 * An <img> of a picture of the store, with its widths, sizes, dimensions and alternative text.
 *
 * @param array  $picture url, width, height, alt, position.
 * @param string $sizes   The slot's sizes.
 * @param bool   $lazy    Lazy, or the page's first picture.
 * @return string HTML.
 */
$afoideli_kc_img = static function ( $picture, $sizes, $lazy = true ) {
	$width    = (int) ( $picture['width'] ?? 0 );
	$position = (string) ( $picture['position'] ?? '' );
	return '<img src="' . esc_url( $picture['url'] ) . '"' . afoideli_family_srcset_attrs( $picture['url'], $width, $sizes, $lazy )
		. ( $width > 0 ? ' width="' . esc_attr( (string) $width ) . '" height="' . esc_attr( (string) (int) ( $picture['height'] ?? 0 ) ) . '"' : '' )
		. ' alt="' . esc_attr( (string) ( $picture['alt'] ?? '' ) ) . '" decoding="async"' . ( $lazy ? ' loading="lazy"' : ' fetchpriority="high"' )
		. ( '' !== $position ? ' style="object-position:' . esc_attr( $position ) . '"' : '' ) . '>';
};

/** The theme's frame for a picture the record lacks. */
$afoideli_kc_empty = '<span class="ad-media--empty"><span class="ad-media__msg">' . esc_html( $afoideli_kc_l['pending'] ) . '</span></span>';

$afoideli_kc_gallery = $afoideli_kc_m['gallery'];
$afoideli_kc_many    = count( $afoideli_kc_gallery ) > 1;
$afoideli_kc_counter = static function ( $index, $total ) use ( $afoideli_kc_l, $afoideli_kc_icons ) {
	return '<span class="s-counter"><button type="button" data-step="-1" aria-label="' . esc_attr( $afoideli_kc_l['prev'] ) . '">' . $afoideli_kc_icons['prev'] . '</button>'
		. '<span class="ad-sr"><span class="s-index">' . esc_html( (string) ( $index + 1 ) ) . '</span> ' . esc_html( $afoideli_kc_l['of'] . ' ' . $total ) . '</span>'
		. '<button type="button" data-step="1" aria-label="' . esc_attr( $afoideli_kc_l['next'] ) . '">' . $afoideli_kc_icons['next'] . '</button></span>';
};
$afoideli_kc_rooms = $afoideli_kc_m['rooms'];
$afoideli_kc_doors = $afoideli_kc_m['doors'];
$afoideli_kc_band  = '#enquiry';
?><main id="main" class="site-main kc" data-afd="EnquirySiteProvider" data-afd-i="0" data-id="<?php echo esc_attr( $afoideli_kc_m['id'] ); ?>" data-name="<?php echo esc_attr( $afoideli_kc_m['name'] ); ?>" data-brand="<?php echo esc_attr( $afoideli_kc_maker ); ?>">
<div class="study">
	<div class="s-opening" data-pending="<?php echo esc_attr( $afoideli_kc_l['pending'] ); ?>">
		<?php echo afoideli_trail_html( $afoideli_kc_m['crumbs'], $afoideli_kc_lang ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>

		<div class="s-hero">
			<div class="s-name">
				<h1 id="collection-title"><?php echo esc_html( $afoideli_kc_m['name'] ); ?></h1>
				<a class="s-maker" href="<?php echo esc_url( afoideli_url( $afoideli_kc_m['brand']['path'] ) ); ?>"><?php echo afoideli_brand_mark( (string) $afoideli_kc_m['record']['brand'], $afoideli_kc_maker ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></a>
			</div>
			<div class="s-gallery" role="group" aria-label="<?php echo esc_attr( $afoideli_kc_l['gallery'] ); ?>">
<?php if ( array() === $afoideli_kc_gallery ) : ?>
				<figure><span class="s-view ad-media--empty"><span class="ad-media__msg"><?php echo esc_html( $afoideli_kc_l['pending'] ); ?></span></span></figure>
<?php endif; ?>
<?php foreach ( $afoideli_kc_gallery as $afoideli_kc_i => $afoideli_kc_photo ) : ?>
				<figure>
					<a class="s-view" href="<?php echo esc_url( $afoideli_kc_photo['url'] ); ?>" aria-haspopup="dialog" aria-label="<?php echo esc_attr( $afoideli_kc_l['enlarge'] . ( '' !== $afoideli_kc_photo['alt'] ? ': ' . $afoideli_kc_photo['alt'] : '' ) ); ?>">
						<?php echo $afoideli_kc_img( $afoideli_kc_photo, $afoideli_kc_sizes['gallery'], 0 !== $afoideli_kc_i ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
						<span class="s-expand"><?php echo $afoideli_kc_icons['expand']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</a>
	<?php if ( $afoideli_kc_many || '' !== $afoideli_kc_photo['caption'] ) : ?>
					<figcaption class="s-caption"><span class="s-line"><?php echo esc_html( $afoideli_kc_photo['caption'] ); ?></span><?php echo $afoideli_kc_many ? $afoideli_kc_counter( $afoideli_kc_i, count( $afoideli_kc_gallery ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts. ?></figcaption>
	<?php endif; ?>
				</figure>
<?php endforeach; ?>
				<span class="s-live ad-sr" aria-live="polite"></span>
			</div>
<?php if ( '' !== $afoideli_kc_m['summary'] ) : ?>
			<div class="s-copy">
				<p class="s-description"><?php echo esc_html( afoideli_family_nbsp( $afoideli_kc_m['summary'] ) ); ?></p>
			</div>
<?php endif; ?>
		</div>
	</div>
<?php if ( array() !== $afoideli_kc_gallery ) : ?>
	<dialog class="s-dialog s-full" id="s-full" aria-label="<?php echo esc_attr( $afoideli_kc_l['gallery'] ); ?>">
		<button type="button" class="s-close" aria-label="<?php echo esc_attr( $afoideli_kc_l['close'] ); ?>" data-close><?php echo $afoideli_kc_icons['close']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button><img alt=""><div class="s-caption"><span class="s-line" aria-live="polite"></span><?php echo $afoideli_kc_many ? $afoideli_kc_counter( 0, count( $afoideli_kc_gallery ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
	</dialog>
<?php endif; ?>

<?php if ( array() !== $afoideli_kc_rooms ) : ?>
	<section id="range" class="s-section po-range" aria-labelledby="po-title">
		<div class="po-heading">
			<h2 id="po-title"><?php echo esc_html( $afoideli_kc_l['range'] ); ?></h2>
	<?php if ( $afoideli_kc_m['filter'] ) : ?>
			<div class="po-layout" role="radiogroup" aria-label="<?php echo esc_attr( $afoideli_kc_l['by'] ); ?>" hidden>
		<?php foreach ( $afoideli_kc_m['layouts'] as $afoideli_kc_layout ) : ?>
				<label><input type="radio" name="po-choice" value="<?php echo esc_attr( $afoideli_kc_layout['key'] ); ?>"<?php echo $afoideli_kc_layout['key'] === $afoideli_kc_m['first'] ? ' checked' : ''; ?>><span><?php echo esc_html( $afoideli_kc_l['layouts'][ $afoideli_kc_layout['key'] ] ); ?></span></label>
		<?php endforeach; ?>
				<label><input type="radio" name="po-choice" value="all"<?php echo 'all' === $afoideli_kc_m['first'] ? ' checked' : ''; ?>><span><?php echo esc_html( $afoideli_kc_l['all'] ); ?></span></label>
		<?php foreach ( $afoideli_kc_doors as $afoideli_kc_door ) : ?>
			<?php if ( $afoideli_kc_door['count'] > 0 ) : ?>
				<label hidden data-door><input type="radio" name="po-choice" value="door:<?php echo esc_attr( $afoideli_kc_door['id'] ); ?>" data-colours="<?php echo esc_attr( implode( ' ', $afoideli_kc_door['colours'] ) ); ?>"><span><?php echo esc_html( $afoideli_kc_door['name'] ); ?></span></label>
			<?php endif; ?>
		<?php endforeach; ?>
			</div>
	<?php endif; ?>
		</div>
		<p class="po-status" role="status" data-one="<?php echo esc_attr( $afoideli_kc_l['one'] ); ?>" data-more="<?php echo esc_attr( $afoideli_kc_l['many'] ); ?>"></p>
		<div class="po-rooms">
	<?php foreach ( $afoideli_kc_rooms as $afoideli_kc_room ) : ?>
		<?php $afoideli_kc_head = 'po-' . $afoideli_kc_room['id']; ?>
			<article class="po-room" id="<?php echo esc_attr( $afoideli_kc_room['id'] ); ?>" data-layout="<?php echo esc_attr( $afoideli_kc_room['layout'] ); ?>" data-colours="<?php echo esc_attr( implode( ' ', $afoideli_kc_room['colours'] ) ); ?>" aria-labelledby="<?php echo esc_attr( $afoideli_kc_head ); ?>">
				<div class="po-visual"><div class="po-frame">
		<?php if ( '' !== $afoideli_kc_room['picture']['url'] ) : ?>
						<?php echo $afoideli_kc_img( $afoideli_kc_room['picture'], $afoideli_kc_sizes['room'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
		<?php else : ?>
						<?php echo $afoideli_kc_empty; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>
		<?php endif; ?>
					</div>
					<h3 id="<?php echo esc_attr( $afoideli_kc_head ); ?>"><?php echo esc_html( $afoideli_kc_room['name'] ); ?></h3>
		<?php if ( '' !== $afoideli_kc_room['layout_word'] ) : ?>
					<span class="po-kind"><?php echo esc_html( $afoideli_kc_room['layout_word'] ); ?></span>
		<?php endif; ?>
				</div>
				<button type="button" class="ad-savebtn site-savebtn" aria-pressed="false" aria-label="<?php echo esc_attr( $afoideli_kc_l['save'] . ': ' . $afoideli_kc_room['name'] ); ?>" data-afd="SaveToggle" data-afd-i="<?php echo esc_attr( (string) $afoideli_kc_room['save'] ); ?>" hidden><?php echo $afoideli_kc_icons['plus']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></button>
				<div class="po-spec">
		<?php if ( '' !== $afoideli_kc_room['doors'] || '' !== $afoideli_kc_room['top'] ) : ?>
					<dl class="po-key">
			<?php if ( '' !== $afoideli_kc_room['doors'] ) : ?>
						<div><dt><?php echo esc_html( $afoideli_kc_l['doors'] ); ?></dt><dd><?php echo esc_html( $afoideli_kc_room['doors'] ); ?></dd></div>
			<?php endif; ?>
			<?php if ( '' !== $afoideli_kc_room['top'] ) : ?>
						<div><dt><?php echo esc_html( $afoideli_kc_l['top'] ); ?></dt><dd><?php echo esc_html( $afoideli_kc_room['top'] ); ?></dd></div>
			<?php endif; ?>
					</dl>
		<?php endif; ?>
		<?php if ( array() !== $afoideli_kc_room['rows'] ) : ?>
					<details class="po-specific">
						<summary><?php echo esc_html( $afoideli_kc_l['specific'] ); ?></summary>
						<dl>
			<?php foreach ( $afoideli_kc_room['rows'] as $afoideli_kc_row ) : ?>
							<div><dt><?php echo esc_html( $afoideli_kc_row[0] ); ?></dt><dd><?php echo esc_html( $afoideli_kc_row[1] ); ?></dd></div>
			<?php endforeach; ?>
						</dl>
					</details>
		<?php endif; ?>
		<?php if ( $afoideli_kc_m['showroom'] ) : ?>
					<a class="s-link" href="<?php echo esc_url( $afoideli_kc_band ); ?>" data-action="appointment" data-href="<?php echo esc_attr( preg_replace( '#^/en(?=/)#', '', $afoideli_kc_room['path'] ) ); ?>" data-label="<?php echo esc_attr( $afoideli_kc_maker . ' ' . $afoideli_kc_room['name'] . ( '' !== $afoideli_kc_room['layout_word'] ? ', ' . $afoideli_kc_room['layout_word'] : '' ) ); ?>" aria-label="<?php echo esc_attr( $afoideli_kc_l['appointment'] . ': ' . $afoideli_kc_room['name'] ); ?>"><?php echo esc_html( $afoideli_kc_l['appointment'] ); ?></a>
		<?php endif; ?>
				</div>
			</article>
	<?php endforeach; ?>
		</div>
	<?php if ( null !== $afoideli_kc_m['pages']['previous'] || null !== $afoideli_kc_m['pages']['next'] ) : ?>
		<nav class="po-pages">
		<?php if ( null !== $afoideli_kc_m['pages']['previous'] ) : ?>
			<a class="s-link" href="<?php echo esc_url( afoideli_url( $afoideli_kc_m['pages']['previous'] ) ); ?>" rel="prev"><?php echo esc_html( $afoideli_kc_l['previous'] ); ?></a>
		<?php endif; ?>
		<?php if ( null !== $afoideli_kc_m['pages']['next'] ) : ?>
			<a class="s-link" href="<?php echo esc_url( afoideli_url( $afoideli_kc_m['pages']['next'] ) ); ?>" rel="next"><?php echo esc_html( $afoideli_kc_l['more'] ); ?></a>
		<?php endif; ?>
		</nav>
	<?php endif; ?>
	</section>
<?php endif; ?>

<?php
// A door shown close up is a card of its photograph; one the record only describes is a row that opens (D-218).
$afoideli_kc_shown = array_filter( $afoideli_kc_doors, static fn( $door ) => null !== $door['image'] );
$afoideli_kc_told  = array_filter( $afoideli_kc_doors, static fn( $door ) => null === $door['image'] );
$afoideli_kc_words = static function ( $door ) use ( $afoideli_kc_m, $afoideli_kc_l, $afoideli_kc_rooms ) {
	?>
				<?php if ( '' !== $door['text'] ) : ?>
				<p><?php echo esc_html( afoideli_family_nbsp( $door['text'] ) ); ?></p>
				<?php endif; ?>
				<?php if ( $door['count'] > 0 ) : ?>
					<?php if ( $afoideli_kc_m['filter'] ) : ?>
				<button type="button" class="s-link" data-door-filter="door:<?php echo esc_attr( $door['id'] ); ?>" aria-label="<?php echo esc_attr( $afoideli_kc_l['see'] . ': ' . $door['name'] ); ?>" hidden><?php echo esc_html( $afoideli_kc_l['see'] ); ?></button>
					<?php endif; ?>
				<ul class="po-uses">
					<?php foreach ( $afoideli_kc_rooms as $room ) : ?>
						<?php if ( array() !== array_intersect( $room['colours'], $door['colours'] ) ) : ?>
					<li><a href="#<?php echo esc_attr( $room['id'] ); ?>"><?php echo esc_html( $room['name'] ); ?></a></li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
				<?php endif; ?>
	<?php
};
if ( array() !== $afoideli_kc_doors || array() !== $afoideli_kc_m['finishes'] || null !== $afoideli_kc_m['modules'] ) :
	?>
	<section class="s-section po-materials" aria-labelledby="po-materials-title">
		<h2 id="po-materials-title"><?php echo esc_html( $afoideli_kc_l['materials'] ); ?></h2>
	<?php if ( array() !== $afoideli_kc_shown ) : ?>
		<div class="po-doors">
		<?php foreach ( $afoideli_kc_shown as $afoideli_kc_door ) : ?>
			<div class="po-door" id="door-<?php echo esc_attr( $afoideli_kc_door['id'] ); ?>">
				<div class="po-detail"><?php echo $afoideli_kc_img( $afoideli_kc_door['image'], $afoideli_kc_sizes['door'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div>
				<h3><?php echo esc_html( $afoideli_kc_door['name'] ); ?></h3>
			<?php $afoideli_kc_words( $afoideli_kc_door ); ?>
			</div>
		<?php endforeach; ?>
		</div>
	<?php endif; ?>
		<div class="po-info">
	<?php foreach ( $afoideli_kc_told as $afoideli_kc_door ) : ?>
			<details class="po-fold po-door" id="door-<?php echo esc_attr( $afoideli_kc_door['id'] ); ?>"><summary><?php echo esc_html( $afoideli_kc_door['name'] ); ?></summary>
			<?php $afoideli_kc_words( $afoideli_kc_door ); ?>
			</details>
	<?php endforeach; ?>
	<?php if ( array() !== $afoideli_kc_m['finishes'] ) : ?>
			<details class="po-fold"><summary><?php echo esc_html( $afoideli_kc_l['finishes'] ); ?></summary><div class="po-catalogue">
		<?php foreach ( $afoideli_kc_m['finishes'] as $afoideli_kc_group ) : ?>
				<details><summary><?php echo esc_html( '' !== $afoideli_kc_group['group'] ? $afoideli_kc_group['group'] : $afoideli_kc_l['finishes'] ); ?></summary><ul>
			<?php foreach ( $afoideli_kc_group['items'] as $afoideli_kc_item ) : ?>
					<li><span><?php echo esc_html( $afoideli_kc_item['name'] ); ?></span><span><?php echo esc_html( $afoideli_kc_item['code'] ); ?></span></li>
			<?php endforeach; ?>
				</ul></details>
		<?php endforeach; ?>
			</div></details>
	<?php endif; ?>
	<?php if ( null !== $afoideli_kc_m['modules'] ) : ?>
			<details class="po-fold"><summary><?php echo esc_html( $afoideli_kc_l['dimensions'] ); ?></summary>
				<div class="po-scroll" role="region" aria-label="<?php echo esc_attr( $afoideli_kc_l['dimensions'] ); ?>" tabindex="0"><table><thead><tr><th scope="col"><?php echo esc_html( $afoideli_kc_l['unit'] ); ?></th><th scope="col"><?php echo esc_html( $afoideli_kc_l['height'] ); ?></th><th scope="col"><?php echo esc_html( $afoideli_kc_l['depth'] ); ?></th><th scope="col"><?php echo esc_html( $afoideli_kc_l['widths'] ); ?></th><th scope="col"><?php echo esc_html( $afoideli_kc_l['base'] ); ?></th></tr></thead><tbody>
		<?php foreach ( $afoideli_kc_m['modules'] as $afoideli_kc_row ) : ?>
					<tr><th scope="row"><?php echo esc_html( $afoideli_kc_row['name'] ); ?></th><td><?php echo esc_html( $afoideli_kc_row['height'] ); ?></td><td><?php echo esc_html( $afoideli_kc_row['depth'] ); ?></td><td><?php echo esc_html( $afoideli_kc_row['widths'] ); ?></td><td><?php echo esc_html( $afoideli_kc_row['base'] ); ?></td></tr>
		<?php endforeach; ?>
				</tbody></table></div>
			</details>
	<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
<?php if ( array() !== $afoideli_kc_m['files'] ) : ?>
	<section class="s-section po-docs" aria-labelledby="po-files-title">
		<h2 id="po-files-title"><?php echo esc_html( $afoideli_kc_l['files'] ); ?></h2>
		<div>
	<?php foreach ( $afoideli_kc_m['files'] as $afoideli_kc_file ) : ?>
		<?php if ( '' !== $afoideli_kc_file['url'] ) : ?>
			<a class="po-file" href="<?php echo esc_url( $afoideli_kc_file['url'] ); ?>"><span><?php echo esc_html( $afoideli_kc_file['label'] ); ?></span> <span class="s-link"><?php echo esc_html( trim( $afoideli_kc_l['download'] . ' ' . $afoideli_kc_file['type'] ) ); ?></span></a>
		<?php else : ?>
			<a class="po-file" href="<?php echo esc_url( afoideli_url( $afoideli_kc_m['base'] . '?' . http_build_query( array( 'doc' => $afoideli_kc_file['key'] ), '', '&', PHP_QUERY_RFC3986 ) . '#enquiry' ) ); ?>" data-action="enquire" data-type="info" data-label="<?php echo esc_attr( $afoideli_kc_maker . ' ' . $afoideli_kc_m['name'] . ', ' . $afoideli_kc_file['label'] . ( '' !== $afoideli_kc_file['type'] ? ' (' . $afoideli_kc_file['type'] . ')' : '' ) ); ?>"><span><?php echo esc_html( $afoideli_kc_file['label'] ); ?></span> <span class="s-link"><?php echo esc_html( '' !== $afoideli_kc_file['type'] ? sprintf( $afoideli_kc_l['request_file'], $afoideli_kc_file['type'] ) : $afoideli_kc_l['request'] ); ?></span></a>
		<?php endif; ?>
	<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>
</div>
<?php echo afoideli_browse_html( $afoideli_kc_m['related'], $afoideli_kc_lang ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
<?php
$afoideli_band = $afoideli_kc_m['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
