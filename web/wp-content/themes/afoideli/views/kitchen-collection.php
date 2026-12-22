<?php
/**
 * The main element of a kitchen collection's page (docs/design/pages/KITCHEN_COLLECTION.md), printed from its model
 * (afoideli_kc_model() in inc/kitchen-collection.php). The structure and class names are those of the approved v2
 * proposal (docs/design/proposals/kitchen-collection/); every text and number comes from the record or the listing
 * tables, every interface word from afoideli_kc_labels() or the site's messages. Without script the page is complete:
 * every composition of the page with its legend and its link, every door close-up, the finishes, the cabinets and the
 * files; the script groups the compositions by layout or door.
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
	'out'    => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M4 20L20 4M5 4H20V19"/></svg>',
	'down'   => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.45"><path d="M12 2V22M4 14L12 22L20 14"/></svg>',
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
$afoideli_kc_trail   = afoideli_word( $afoideli_kc_lang, 'site.shell.breadcrumb', $afoideli_kc_en ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' );
$afoideli_kc_counter = static function ( $index, $total ) use ( $afoideli_kc_l, $afoideli_kc_icons ) {
	return '<span class="s-counter"><button type="button" data-step="-1" aria-label="' . esc_attr( $afoideli_kc_l['prev'] ) . '">' . $afoideli_kc_icons['prev'] . '</button>'
		. '<span><span class="s-index">' . esc_html( (string) ( $index + 1 ) ) . '</span> / ' . esc_html( (string) $total ) . '</span>'
		. '<button type="button" data-step="1" aria-label="' . esc_attr( $afoideli_kc_l['next'] ) . '">' . $afoideli_kc_icons['next'] . '</button></span>';
};
$afoideli_kc_rooms = $afoideli_kc_m['rooms'];
$afoideli_kc_doors = $afoideli_kc_m['doors'];
$afoideli_kc_band  = '#enquiry';
?><main id="main" class="site-main kc" data-afd="EnquirySiteProvider" data-afd-i="0" data-id="<?php echo esc_attr( $afoideli_kc_m['id'] ); ?>" data-name="<?php echo esc_attr( $afoideli_kc_m['name'] ); ?>" data-brand="<?php echo esc_attr( $afoideli_kc_maker ); ?>">
<div class="study">
	<div class="s-opening" data-pending="<?php echo esc_attr( $afoideli_kc_l['pending'] ); ?>">
		<nav class="s-crumb" aria-label="<?php echo esc_attr( $afoideli_kc_trail ); ?>">
<?php
foreach ( $afoideli_kc_m['crumbs'] as $afoideli_kc_crumb ) :
	if ( null === $afoideli_kc_crumb['path'] ) :
		?>
			<span aria-current="page"><?php echo esc_html( $afoideli_kc_crumb['label'] ); ?></span>
		<?php
	else :
		?>
			<a href="<?php echo esc_url( afoideli_url( $afoideli_kc_crumb['path'] ) ); ?>"><?php echo esc_html( $afoideli_kc_crumb['label'] ); ?></a><span aria-hidden="true">/</span>
		<?php
	endif;
endforeach;
?>
		</nav>
		<div class="s-hero">
			<div class="s-name">
				<a class="s-maker s-label" href="<?php echo esc_url( afoideli_url( $afoideli_kc_m['brand']['path'] ) ); ?>"><?php echo esc_html( $afoideli_kc_maker ); ?> <?php echo $afoideli_kc_icons['out']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></a>
				<h1 id="collection-title"><?php echo esc_html( $afoideli_kc_m['name'] ); ?></h1>
			</div>
			<div class="s-gallery" role="group" aria-label="<?php echo esc_attr( $afoideli_kc_l['gallery'] ); ?>">
<?php if ( array() === $afoideli_kc_gallery ) : ?>
				<figure><span class="s-view ad-media--empty"><span class="ad-media__msg"><?php echo esc_html( $afoideli_kc_l['pending'] ); ?></span></span></figure>
<?php endif; ?>
<?php foreach ( $afoideli_kc_gallery as $afoideli_kc_i => $afoideli_kc_photo ) : ?>
				<figure>
					<a class="s-view" href="<?php echo esc_url( $afoideli_kc_photo['url'] ); ?>" aria-haspopup="dialog" aria-label="<?php echo esc_attr( $afoideli_kc_l['enlarge'] . ( '' !== $afoideli_kc_photo['alt'] ? ' · ' . $afoideli_kc_photo['alt'] : '' ) ); ?>">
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
			<div class="s-copy">
<?php if ( '' !== $afoideli_kc_m['summary'] ) : ?>
				<p class="s-description"><?php echo esc_html( afoideli_family_nbsp( $afoideli_kc_m['summary'] ) ); ?></p>
<?php endif; ?>
<?php if ( '' !== $afoideli_kc_m['intro'] ) : ?>
				<p class="s-intro"><?php echo esc_html( afoideli_family_nbsp( $afoideli_kc_m['intro'] ) ); ?></p>
<?php endif; ?>
<?php if ( array() !== $afoideli_kc_m['lead'] ) : ?>
				<div class="s-facts"><?php foreach ( $afoideli_kc_m['lead'] as $afoideli_kc_line ) : ?><span><?php echo esc_html( $afoideli_kc_line ); ?></span><?php endforeach; ?></div>
<?php endif; ?>
<?php if ( array() !== $afoideli_kc_rooms ) : ?>
				<a class="s-jump" href="#range"><?php echo esc_html( $afoideli_kc_l['explore'] ); ?> <?php echo $afoideli_kc_icons['down']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
<?php endif; ?>
			</div>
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
				<div class="po-visual">
					<a href="<?php echo esc_url( afoideli_url( $afoideli_kc_room['path'] ) ); ?>" aria-labelledby="<?php echo esc_attr( $afoideli_kc_head ); ?>"><div class="po-frame">
		<?php if ( '' !== $afoideli_kc_room['picture']['url'] ) : ?>
						<?php echo $afoideli_kc_img( $afoideli_kc_room['picture'], $afoideli_kc_sizes['room'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
		<?php else : ?>
						<?php echo $afoideli_kc_empty; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>
		<?php endif; ?>
					</div>
					<h3 id="<?php echo esc_attr( $afoideli_kc_head ); ?>"><?php echo esc_html( $afoideli_kc_room['name'] ); ?></h3></a>
		<?php if ( '' !== $afoideli_kc_room['layout_word'] ) : ?>
					<span><?php echo esc_html( $afoideli_kc_room['layout_word'] ); ?></span>
		<?php endif; ?>
				</div>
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
					<div class="po-tools">
		<?php if ( $afoideli_kc_m['showroom'] ) : ?>
						<a class="s-link" href="<?php echo esc_url( $afoideli_kc_band ); ?>" data-action="appointment" data-href="<?php echo esc_attr( preg_replace( '#^/en(?=/)#', '', $afoideli_kc_room['path'] ) ); ?>" data-label="<?php echo esc_attr( $afoideli_kc_maker . ' ' . $afoideli_kc_room['name'] . ( '' !== $afoideli_kc_room['layout_word'] ? ' · ' . $afoideli_kc_room['layout_word'] : '' ) . ' · ' . $afoideli_kc_l['showroom'] ); ?>"><?php echo esc_html( $afoideli_kc_l['appointment'] ); ?><span class="ad-sr"> · <?php echo esc_html( $afoideli_kc_room['name'] ); ?></span></a>
		<?php endif; ?>
						<button type="button" class="s-link po-save" aria-pressed="false" aria-label="<?php echo esc_attr( $afoideli_kc_l['save'] . ' · ' . $afoideli_kc_room['name'] ); ?>" data-afd="SaveToggle" data-afd-i="<?php echo esc_attr( (string) $afoideli_kc_room['save'] ); ?>" hidden><span><?php echo esc_html( $afoideli_kc_l['save_short'] ); ?></span></button>
					</div>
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

<?php if ( array() !== $afoideli_kc_doors || array() !== $afoideli_kc_m['finishes'] || null !== $afoideli_kc_m['modules'] || array() !== $afoideli_kc_m['files'] ) : ?>
	<section class="s-section po-materials" aria-labelledby="po-materials-title">
		<div class="po-context">
			<h2 id="po-materials-title"><?php echo esc_html( $afoideli_kc_l['materials'] ); ?></h2>
		</div>
	<?php if ( array() !== $afoideli_kc_doors ) : ?>
		<div class="po-doors">
		<?php foreach ( $afoideli_kc_doors as $afoideli_kc_door ) : ?>
			<div class="po-door" id="door-<?php echo esc_attr( $afoideli_kc_door['id'] ); ?>">
				<div class="po-detail">
			<?php if ( null !== $afoideli_kc_door['image'] ) : ?>
					<?php echo $afoideli_kc_img( $afoideli_kc_door['image'], $afoideli_kc_sizes['door'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
			<?php else : ?>
					<?php echo $afoideli_kc_empty; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>
			<?php endif; ?>
				</div>
				<h3><?php echo esc_html( $afoideli_kc_door['name'] ); ?></h3>
			<?php if ( '' !== $afoideli_kc_door['text'] ) : ?>
				<p><?php echo esc_html( afoideli_family_nbsp( $afoideli_kc_door['text'] ) ); ?></p>
			<?php endif; ?>
			<?php if ( $afoideli_kc_m['filter'] && $afoideli_kc_door['count'] > 0 ) : ?>
				<?php $afoideli_kc_see = sprintf( $afoideli_kc_l['see'], $afoideli_kc_door['count'] ); ?>
				<button type="button" class="s-link" data-door-filter="door:<?php echo esc_attr( $afoideli_kc_door['id'] ); ?>" aria-label="<?php echo esc_attr( $afoideli_kc_door['name'] . ' · ' . $afoideli_kc_see ); ?>" hidden><?php echo esc_html( $afoideli_kc_see ); ?></button>
			<?php endif; ?>
			<?php if ( $afoideli_kc_door['count'] > 0 ) : ?>
				<ul class="po-uses">
				<?php foreach ( $afoideli_kc_rooms as $afoideli_kc_room ) : ?>
					<?php if ( array() !== array_intersect( $afoideli_kc_room['colours'], $afoideli_kc_door['colours'] ) ) : ?>
					<li><a href="#<?php echo esc_attr( $afoideli_kc_room['id'] ); ?>"><?php echo esc_html( $afoideli_kc_room['name'] ); ?></a></li>
					<?php endif; ?>
				<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			</div>
		<?php endforeach; ?>
		</div>
	<?php endif; ?>
		<div class="po-info">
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
		<?php if ( '' !== $afoideli_kc_m['modules']['note'] ) : ?>
				<p><?php echo esc_html( afoideli_family_nbsp( $afoideli_kc_m['modules']['note'] ) ); ?></p>
		<?php endif; ?>
				<div class="po-scroll" role="region" aria-label="<?php echo esc_attr( $afoideli_kc_l['dimensions'] ); ?>" tabindex="0"><table><caption><?php echo esc_html( $afoideli_kc_l['all_mm'] ); ?></caption><thead><tr><th scope="col"><?php echo esc_html( $afoideli_kc_l['unit'] ); ?></th><th scope="col"><?php echo esc_html( $afoideli_kc_l['height'] ); ?></th><th scope="col"><?php echo esc_html( $afoideli_kc_l['depth'] ); ?></th><th scope="col"><?php echo esc_html( $afoideli_kc_l['widths'] ); ?></th><th scope="col"><?php echo esc_html( $afoideli_kc_l['base'] ); ?></th></tr></thead><tbody>
		<?php foreach ( $afoideli_kc_m['modules']['rows'] as $afoideli_kc_row ) : ?>
					<tr><th scope="row"><?php echo esc_html( $afoideli_kc_row['name'] ); ?></th><td><?php echo esc_html( $afoideli_kc_row['height'] ); ?></td><td><?php echo esc_html( $afoideli_kc_row['depth'] ); ?></td><td><?php echo esc_html( $afoideli_kc_row['widths'] ); ?></td><td><?php echo esc_html( $afoideli_kc_row['base'] ); ?></td></tr>
		<?php endforeach; ?>
				</tbody></table></div>
		<?php if ( '' !== $afoideli_kc_m['modules']['source'] ) : ?>
				<p class="po-source"><?php echo esc_html( $afoideli_kc_m['modules']['source'] ); ?></p>
		<?php endif; ?>
			</details>
	<?php endif; ?>
		</div>
	<?php if ( array() !== $afoideli_kc_m['files'] ) : ?>
		<div class="po-docs" aria-label="<?php echo esc_attr( sprintf( $afoideli_kc_l['documents'], $afoideli_kc_maker ) ); ?>" role="group">
		<?php foreach ( $afoideli_kc_m['files'] as $afoideli_kc_file ) : ?>
			<div>
				<span class="po-doc"><?php echo esc_html( $afoideli_kc_file['label'] ); ?></span>
			<?php if ( '' !== $afoideli_kc_file['url'] ) : ?>
				<a class="s-link" href="<?php echo esc_url( $afoideli_kc_file['url'] ); ?>"><?php echo esc_html( afoideli_word( $afoideli_kc_lang, 'ds.download', $afoideli_kc_en ? 'Download' : 'Λήψη' ) ); ?><span class="ad-sr"> · <?php echo esc_html( $afoideli_kc_file['label'] ); ?></span></a>
			<?php else : ?>
				<?php $afoideli_kc_type = '' !== $afoideli_kc_file['type'] ? ' (' . $afoideli_kc_file['type'] . ')' : ''; ?>
				<a class="s-link" href="<?php echo esc_url( afoideli_url( $afoideli_kc_m['base'] . '?' . http_build_query( array( 'doc' => $afoideli_kc_file['key'] ), '', '&', PHP_QUERY_RFC3986 ) . '#enquiry' ) ); ?>" data-action="enquire" data-type="info" data-label="<?php echo esc_attr( $afoideli_kc_maker . ' ' . $afoideli_kc_m['name'] . ' · ' . $afoideli_kc_file['label'] . $afoideli_kc_type ); ?>"><?php echo esc_html( 'PDF' === strtoupper( $afoideli_kc_file['type'] ) ? $afoideli_kc_l['request_pdf'] : $afoideli_kc_l['request'] ); ?><span class="ad-sr"> · <?php echo esc_html( $afoideli_kc_file['label'] ); ?></span></a>
			<?php endif; ?>
				<span><?php echo esc_html( implode( ' · ', array_filter( array( $afoideli_kc_file['type'], $afoideli_kc_file['languages'] ), 'strlen' ) ) ); ?></span>
			</div>
		<?php endforeach; ?>
		</div>
	<?php endif; ?>
	</section>
<?php endif; ?>
</div>
<?php echo afoideli_browse_html( $afoideli_kc_m['related'], $afoideli_kc_lang ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
<?php
$afoideli_band = $afoideli_kc_m['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
