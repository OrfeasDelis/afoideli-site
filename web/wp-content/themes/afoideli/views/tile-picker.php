<?php
/**
 * The main element of a tile collection's page (D-221): one large photograph beside every choice, printed from
 * afoideli_picker_model() (inc/tile-picker.php). Every choice is a link to its own address, so the page is whole without
 * script; assets/js/tile-picker.js reads the same links and makes them one selection.
 *
 * Expects $afoideli_picker, the model.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$pk       = $afoideli_picker;
$pk_l     = $pk['labels'];
$pk_lang  = $pk['lang'];
$pk_r     = $pk['range'];
$pk_sizes = afoideli_picker_sizes();
$pk_url   = afoideli_url( $pk['path'] );
$pk_many  = count( $pk['rooms'] ) > 1;
// A natural material's one photograph is the page's opening already: it is not shown a second time under the choices (D-226).
$pk_again = $pk_many || ( array() !== $pk['rooms'] && ! $pk['mixes'] && ! $pk['wood'] );

$pk_paths = array(
	'expand' => 'M3 9V3h6M15 3h6v6M21 15v6h-6M9 21H3v-6',
	'left'   => 'M15 5l-7 7 7 7',
	'right'  => 'M9 5l7 7-7 7',
	'grid'   => 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z',
	'plus'   => 'M12 3v18M3 12h18',
	'close'  => 'M4 4l16 16M20 4L4 20',
	'file'   => 'M5 2h9l5 5v15H5zM14 2v6h5M8 16h8M8 12h6',
);
$pk_icon  = static function ( $name ) use ( $pk_paths ) {
	return '<svg class="pk-ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="' . $pk_paths[ $name ] . '"/></svg>';
};

/** The attributes that carry a picture to the script: its address, its widths, its words. */
$pk_pic = static function ( $picture ) {
	return null === $picture || '' === $picture['url'] ? '' : ' data-src="' . esc_url( $picture['url'] ) . '"' . afoideli_family_srcset_data( 'set', $picture['url'], $picture['width'] ) . ' data-alt="' . esc_attr( $picture['alt'] ) . '"';
};
$pk_on  = static function ( $yes ) {
	return $yes ? ' aria-current="true"' : '';
};
$pk_steps = static function ( $class, $hidden = false ) use ( $pk_l, $pk_icon ) {
	return '<div class="pk-steps ' . $class . '"' . ( $hidden ? ' hidden' : '' ) . '><button type="button" data-step="-1" aria-label="' . esc_attr( $pk_l['prev'] ) . '">' . $pk_icon( 'left' ) . '</button><button type="button" data-step="1" aria-label="' . esc_attr( $pk_l['next'] ) . '">' . $pk_icon( 'right' ) . '</button></div>';
};

/** What a photograph shows: each row as the maker prints it, a link where the page holds the article. */
$pk_shown = static function ( $photo ) use ( $pk_l ) {
	$out = array();
	foreach ( $photo['rows'] as $row ) {
		if ( '' !== ( $row['own'] ?? '' ) ) {
			$out[] = '<a href="?' . esc_attr( $row['own'] ) . '" data-own="' . esc_attr( $row['own'] ) . '" title="' . esc_attr( $pk_l['choose'] . ' · ' . $row['text'] ) . '">' . esc_html( $row['text'] ) . '</a>';
			continue;
		}
		if ( '' !== ( $row['col'] ?? '' ) ) {
			$out[] = '<a href="?col=' . esc_attr( rawurlencode( $row['col'] ) ) . '&amp;mode=settings" data-col="' . esc_attr( $row['col'] ) . '" title="' . esc_attr( $pk_l['choose'] . ' · ' . $row['text'] ) . '">' . esc_html( $row['text'] ) . '</a>';
			continue;
		}
		$out[] = '' !== $row['code']
			? '<a href="?cod=' . esc_attr( rawurlencode( $row['code'] ) ) . '" data-code="' . esc_attr( $row['code'] ) . '" title="' . esc_attr( $pk_l['choose'] . ' · ' . $row['code'] ) . '">' . esc_html( $row['text'] ) . '</a>'
			: '<span>' . esc_html( $row['text'] ) . '</span>';
	}
	return implode( ' ', $out );
};

/** The designs of one kind (decors, special pieces) with every article of each. */
$pk_designs = static function ( $designs, $type ) use ( $pk, $pk_l, $pk_pic, $pk_on ) {
	$chosen = null !== $pk['design'] && $type === $pk['design']['type'] ? $pk['design']['id'] : $designs[0]['id'];
	echo '<div class="pk-pieces" data-kind="' . esc_attr( $type ) . '"' . ( $pk['modelled'] && count( $designs ) < 2 ? ' hidden' : '' ) . ' role="group" aria-label="' . esc_attr( $pk_l['design'] ) . '">';
	foreach ( $designs as $design ) {
		$own  = $design['id'] === $chosen && null !== $pk['choice'] && null !== $pk['design'] && $type === $pk['design']['type'] ? $pk['choice'] : $design['choices'][0];
		$laid = array_map(
			static fn( $example ) => array(
				'finish' => $example['finish'],
				'src'    => $example['picture']['url'],
				'set'    => afoideli_family_srcset( $example['picture']['url'], $example['picture']['width'] ),
				'alt'    => $example['picture']['alt'],
				'pdf'    => $example['pdf'],
			),
			$design['laid']
		);
		echo '<a class="pk-piece' . ( $design['cut'] ? ' pk-piece--cut' : ( $design['whole'] ? '' : ' pk-piece--room' ) ) . '" href="?' . esc_attr( $own['query'] ) . '" data-design="' . esc_attr( $design['id'] ) . '"' . ( '' !== $design['slug'] ? ' data-slug="' . esc_attr( $design['slug'] ) . '"' : '' ) . ( $design['sample'] ? ' data-sample' : '' ) . ( '' !== ( $design['page'] ?? '' ) ? ' data-page="' . esc_url( afoideli_url( $design['page'] ) ) . '"' : '' ) . ( array() !== $laid ? ' data-laid="' . esc_attr( (string) wp_json_encode( $laid, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ) . '"' : '' ) . $pk_on( $design['id'] === $chosen ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		echo null !== $own['picture'] ? '<img src="' . esc_url( afoideli_picker_small( $own['picture']['url'] ) ) . '" alt="" width="160" height="160" loading="lazy" decoding="async">' : '<i class="pk-none"></i>';
		echo '<span>' . esc_html( $design['name'] ) . '</span></a>';
	}
	echo '</div>';
	foreach ( $designs as $design ) {
		$here   = $design['id'] === $chosen;
		$single = $here && null !== $pk['choice'] && null !== $pk['design'] && $type === $pk['design']['type'] ? $pk['choice'] : $design['choices'][0];
		echo '<div class="pk-variants" data-of="' . esc_attr( $design['id'] ) . '"' . ( $here ? '' : ' hidden' ) . '><p class="pk-heading"><b>' . esc_html( str_contains( $single['tone'], ' / ' ) ? $pk_l['pairing'] : $pk_l['colour'] ) . '</b> <span class="pk-tone">' . esc_html( $single['tone'] ) . '</span>' . ( $pk['modelled'] ? '<span class="pk-article">' . esc_html( '' !== $single['code'] ? $pk_l['code_short'] . ' ' . $single['code'] : '' ) . '</span>' : '' ) . '</p><div class="pk-chips" role="group" aria-label="' . esc_attr( $pk_l['colour'] ) . '">';
		foreach ( $design['choices'] as $choice ) {
			$chips = '';
			foreach ( $choice['chips'] as $chip ) {
				$chips .= '<img src="' . esc_url( $chip ) . '" alt="" loading="lazy" decoding="async">';
			}
			$words = array_filter( array( $choice['tone'], $choice['finish'] ), 'strlen' );
			$facts = array_filter( array( $choice['size'], $choice['thickness'], $choice['surface'], $choice['code'] ), 'strlen' );
			echo '<a class="pk-chip" href="?' . esc_attr( $choice['query'] ) . '" title="' . esc_attr( implode( ' · ', $words ) ) . '" data-code="' . esc_attr( $choice['code'] ) . '" data-tone="' . esc_attr( $choice['tone'] ) . '" data-finish="' . esc_attr( $choice['finish'] ) . '" data-size="' . esc_attr( implode( ' · ', array_filter( array( $choice['size'], $choice['thickness'] ), 'strlen' ) ) ) . '" data-surface="' . esc_attr( $choice['surface'] ) . '"'
				. ( '' !== $choice['limited'] ? ' data-limited="' . esc_attr( $choice['limited'] ) . '" data-pdf="' . esc_attr( (string) $choice['pdf'] ) . '"' : '' ) . ( $choice['other'] ? ' data-other' : '' ) . ( isset( $choice['column'] ) ? ' data-column="' . esc_attr( (string) $choice['column'] ) . '"' : '' ) . $pk_pic( $choice['picture'] ) . $pk_on( $here && $choice['query'] === $single['query'] ) . '><span class="pk-round">' . $chips . '</span>' . ( $pk['modelled'] ? '<span class="pk-name" aria-hidden="true">' . esc_html( $choice['tone'] ) . '</span>' : '' ) . '<span class="pk-words">' . esc_html( implode( ' · ', array_merge( $words, $facts ) ) ) . '</span></a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		}
		echo '</div><div class="pk-finishes" role="group" aria-label="' . esc_attr( $pk_l['surface'] ) . '" hidden></div><p class="pk-detail"><b>' . esc_html( implode( ' · ', array_filter( array( $single['size'], $single['thickness'] ), 'strlen' ) ) ) . '</b> <span>' . esc_html( implode( ' · ', array_filter( array( $single['surface'], $single['code'] ), 'strlen' ) ) ) . '</span></p><p class="pk-note"' . ( '' === $single['limited'] && ! $single['other'] ? ' hidden' : '' ) . '>' . esc_html( $single['other'] ? $pk_l['other'] : $single['limited'] ) . '</p></div>';
	}
};

$pk_length = mb_strlen( $pk['name'], 'UTF-8' );
$pk_words  = array_intersect_key( $pk_l, array_flip( array( 'pairing', 'colour', 'mode_tile', 'mode_decor', 'mode_piece', 'example', 'page', 'catalogue', 'photo', 'other', 'sample', 'ask_piece', 'ask', 'changed', 'size_group', 'size_kinds', 'hexagon', 'diamond', 'triangle', 'round', 'irregular', 'code', 'pending', 'on_request', 'adjusted', 'size', 'surface', 'code_short', 'room_none', 'item_none' ) ) );
$pk_first  = 'room' === $pk['mode'] ? $pk['opening'] : $pk['item'];
$pk_small  = null !== $pk['choice'] && '' !== $pk['choice']['limited'];
$pk_look   = 'room' === $pk['mode'] ? '' : ( $pk['wood'] ? 'strip' : ( null === $pk['choice'] ? ( array() === $pk['articles'] && ! $pk['mixes'] ? 'packshot' : '' ) : ( 'piece' === $pk['design']['type'] ? 'drawing' : ( $pk_small ? 'small' : ( $pk['design']['cut'] ? 'cutout' : ( $pk['design']['whole'] ? 'packshot' : '' ) ) ) ) ) );
$pk_doc    = $pk['papers']['files']['catalogue']['url'] ?? '';
?><main id="main" class="site-main tp pk<?php echo $pk['wood'] ? ' pk--wood' : ''; ?><?php echo $pk['modelled'] ? ' pk--models' : ''; ?>" data-id="<?php echo esc_attr( $pk['id'] ); ?>">
<section class="pk-configure" id="range" data-collection="<?php echo esc_attr( $pk['id'] ); ?>" data-name="<?php echo esc_attr( $pk['name'] ); ?>" data-brand="<?php echo esc_attr( $pk['brand']['name'] ); ?>" data-path="<?php echo esc_attr( $pk['path'] ); ?>" data-group="<?php echo esc_attr( $pk['group'] ); ?>" data-open="<?php echo esc_attr( $pk['mode'] ); ?>" data-type="<?php echo esc_attr( $pk['request'] ); ?>"<?php echo $pk['mixes'] ? ' data-mixes' : ''; ?><?php echo $pk['wood'] ? ' data-wood' : ''; ?><?php echo $pk['modelled'] ? ' data-models' : ''; ?><?php echo '' !== $pk_doc ? ' data-doc="' . esc_url( $pk_doc ) . '"' : ''; ?> aria-labelledby="collection-title">
	<nav class="pk-crumb" aria-label="<?php echo esc_attr( afoideli_word( $pk_lang, 'site.shell.breadcrumb', 'en' === $pk_lang ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' ) ); ?>"><ol>
<?php foreach ( $pk['crumbs'] as $pk_crumb ) : ?>
		<li<?php echo null === $pk_crumb['path'] ? ' aria-current="page"' : ''; ?>><?php echo null === $pk_crumb['path'] ? '<span>' . esc_html( $pk_crumb['label'] ) . '</span>' : '<a href="' . esc_url( afoideli_url( $pk_crumb['path'] ) ) . '">' . esc_html( $pk_crumb['label'] ) . '</a>'; ?></li>
<?php endforeach; ?>
	</ol></nav>
	<div class="pk-stagebox">
		<div class="pk-stage" role="group" aria-label="<?php echo esc_attr( $pk_l['gallery'] ); ?>"<?php echo '' !== $pk_look ? ' data-look="' . esc_attr( $pk_look ) . '"' : ''; ?><?php echo 'strip' === $pk_look && '' !== $pk['item']['url'] ? ' style="--strip:url(' . esc_url( $pk['item']['url'] ) . ')"' : ''; ?>>
<?php if ( null !== $pk_first && '' !== $pk_first['url'] ) : ?>
			<a class="pk-enlarge" href="<?php echo esc_url( $pk_first['url'] ); ?>" aria-label="<?php echo esc_attr( $pk_l['enlarge'] ); ?>"><img class="pk-img" src="<?php echo esc_url( $pk_first['url'] ); ?>"<?php echo $pk_small ? '' : afoideli_family_srcset_attrs( $pk_first['url'], $pk_first['width'], $pk_sizes['stage'], false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?> width="<?php echo esc_attr( (string) ( $pk_first['width'] > 0 ? $pk_first['width'] : 1600 ) ); ?>" height="<?php echo esc_attr( (string) ( $pk_first['height'] > 0 ? $pk_first['height'] : 1600 ) ); ?>" alt="<?php echo esc_attr( $pk_first['alt'] ); ?>" fetchpriority="high" decoding="async"<?php echo '' !== ( $pk_first['position'] ?? '' ) ? ' style="object-position:' . esc_attr( $pk_first['position'] ) . '"' : ''; ?>></a>
<?php else : ?>
			<span class="pk-enlarge pk-pending"><?php echo esc_html( $pk_l['pending'] ); ?></span>
<?php endif; ?>
			<span class="pk-zoom" aria-hidden="true"><?php echo $pk_icon( 'expand' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- a fixed icon. ?></span>
			<div class="pk-ui" hidden>
				<div class="pk-mode" role="group" aria-label="<?php echo esc_attr( $pk_l['mode'] ); ?>"><button type="button" data-mode="room"><?php echo esc_html( $pk_l['mode_room'] ); ?></button><button type="button" data-mode="item"><?php echo esc_html( $pk_l['mode_tile'] ); ?></button><button type="button" data-mode="laid" hidden><?php echo esc_html( $pk_l['mode_laid'] ); ?></button></div>
				<?php echo $pk_steps( 'pk-turn' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
			</div>
		</div>
		<div class="pk-below">
<?php if ( $pk_again ) : ?>
			<a class="pk-all" href="#gallery"><?php echo $pk_icon( 'grid' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( sprintf( $pk_l['all_images'], count( $pk['rooms'] ) ) ); ?></a>
<?php endif; ?>
			<div class="pk-caption"><?php
			if ( $pk['wood'] ) {
				echo '<span>' . esc_html( ( 1 + (int) array_search( $pk['colour']['id'], array_keys( $pk_r['colours'] ), true ) ) . ' / ' . count( $pk_r['colours'] ) ) . '</span>';
			} elseif ( 'room' === $pk['mode'] && array() !== $pk['rooms'] ) {
				$pk_now = $pk['rooms'][ $pk['modelled'] ? $pk['at'] : 0 ];
				if ( $pk['modelled'] ) {
					echo $pk_shown( $pk_now ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
				} else {
					echo array() !== $pk['rooms'][0]['rows'] ? $pk_shown( array( 'rows' => array_slice( $pk['rooms'][0]['rows'], 0, 1 ) ) ) : '<span>1 / ' . esc_html( (string) count( $pk['rooms'] ) ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside.
				}
			} elseif ( null !== $pk['choice'] ) {
				echo '<span>' . esc_html( implode( ' · ', array_filter( array( $pk['design']['name'], $pk['choice']['code'], $pk['choice']['other'] ? $pk_l['other'] : '' ), 'strlen' ) ) ) . '</span>';
			} elseif ( null !== $pk['colour'] ) {
				echo '<span>' . esc_html( implode( ' · ', array_filter( array( $pk['item']['alt'], $pk['article']['code'] ?? '' ), 'strlen' ) ) ) . '</span>';
			}
			?></div>
		</div>
	</div>
	<div class="pk-intro<?php echo $pk_length > 28 ? ' pk-longer' : ( $pk_length > 13 ? ' pk-long' : '' ); ?>"><p class="pk-brand"><a href="<?php echo esc_url( afoideli_url( $pk['brand']['path'] ) ); ?>"><?php echo esc_html( $pk['brand']['name'] ); ?></a></p><h1 id="collection-title"><?php echo esc_html( $pk['name'] ); ?></h1><?php echo '' !== $pk['designer'] ? '<p class="pk-designer">' . esc_html( $pk_l['designer'] . ' · ' . $pk['designer'] ) . '</p>' : ''; ?></div>
	<div class="pk-config">
		<h2 class="ad-sr"><?php echo esc_html( $pk_l['choices'] ); ?></h2>
		<p class="pk-invalid" role="status"<?php echo $pk['bad'] ? '' : ' hidden'; ?>><?php echo esc_html( $pk_l['invalid'] ); ?></p>
<?php if ( count( $pk['groups'] ) > 1 ) : ?>
		<div class="pk-tabs" role="group" aria-label="<?php echo esc_attr( $pk_l['kind'] ); ?>">
	<?php
	foreach ( $pk['groups'] as $pk_group ) :
		$pk_query = 'tile' === $pk_group ? ( null !== $pk['base'] ? $pk['base']['query'] : 'col=' . rawurlencode( (string) $pk['colour']['id'] ) ) : $pk[ $pk_group . 's' ][0]['choices'][0]['query'];
		?>
			<a href="?<?php echo esc_attr( $pk_query ); ?>" data-to="<?php echo esc_attr( $pk_group ); ?>"<?php echo $pk_on( $pk_group === $pk['group'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $pk_l[ $pk_group ] ); ?></a>
	<?php endforeach; ?>
		</div>
<?php endif; ?>
<?php if ( null !== $pk_r ) : ?>
		<div class="pk-group" data-kind="tile"<?php echo 'tile' === $pk['group'] ? '' : ' hidden'; ?>>
	<?php
	$pk_c     = $pk['colour'];
	$pk_large = count( $pk_r['slabs'] ) > AFOIDELI_PICKER_LONG;
	?>
			<p class="pk-heading"><b><?php echo esc_html( $pk_l['colour'] ); ?></b> <span class="pk-tone"><?php echo esc_html( $pk_r['grouped'] ? $pk_c['base'] : $pk_c['name'] ); ?></span></p>
	<?php if ( $pk['mixes'] ) : ?>
			<p class="pk-mix"><?php echo esc_html( $pk_c['about'] ); ?></p>
	<?php endif; ?>
	<?php if ( $pk_large ) : ?>
			<label class="pk-find" hidden><span class="ad-sr"><?php echo esc_html( $pk_l['find'] ); ?></span><input type="search" placeholder="<?php echo esc_attr( $pk_l['find'] ); ?>" autocomplete="off" spellcheck="false"></label>
			<p class="pk-nomatch" role="status" hidden><?php echo esc_html( $pk_l['no_match'] ); ?></p>
	<?php endif; ?>
			<div class="pk-swatches<?php echo array() === array_filter( array_column( $pk_r['slabs'], 'swatch' ) ) ? ' pk-swatches--words' : ( $pk_large ? ' pk-swatches--long' : '' ); ?>" role="group" aria-label="<?php echo esc_attr( $pk_l['colour'] ); ?>">
	<?php
	foreach ( $pk_r['slabs'] as $pk_slab ) :
		$pk_state = 'unavailable' === $pk_slab['status'] ? $pk_l['unavailable'] : ( 'unknown' === $pk_slab['status'] ? $pk_l['on_request'] : '' );
		$pk_label = $pk_slab['name'] . ( '' !== $pk_state ? ' · ' . $pk_state : '' );
		?>
				<a<?php echo 'unavailable' === $pk_slab['status'] ? ' aria-disabled="true"' : ' href="?col=' . esc_attr( rawurlencode( (string) $pk_slab['first'] ) ) . '"'; ?> class="pk-swatch" data-tone="<?php echo esc_attr( (string) $pk_slab['value'] ); ?>" data-label="<?php echo esc_attr( $pk_slab['name'] ); ?>"<?php echo $pk['mixes'] ? ' data-note="' . esc_attr( $pk_r['colours'][ $pk_slab['first'] ]['note'] ) . '"' : ''; ?> title="<?php echo esc_attr( $pk_label ); ?>"<?php echo $pk_on( (string) $pk_slab['value'] === (string) $pk_c['tone'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><span class="pk-round"><?php echo '' !== $pk_slab['swatch'] ? '<img src="' . esc_url( afoideli_picker_small( $pk_slab['swatch'] ) ) . '" alt="" width="69" height="69" loading="lazy" decoding="async">' : ''; ?></span><span class="pk-name"><?php echo esc_html( $pk_label ); ?></span></a>
	<?php endforeach; ?>
			</div>
	<?php
	// A colour's own data: one entry for each colour of the record (a base colour in one texture, where it has both).
	?>
			<div class="pk-textures"<?php echo $pk_r['grouped'] ? '' : ' hidden'; ?> role="group" aria-label="<?php echo esc_attr( $pk_l['texture'] ); ?>">
	<?php
	foreach ( $pk_r['colours'] as $pk_id => $pk_one ) :
		$pk_own = array();
		foreach ( $pk_r['pictures'][ $pk_id ] ?? array() as $pk_sur => $pk_picture ) {
			$pk_own[ $pk_sur ] = array(
				'src' => $pk_picture['url'],
				'set' => afoideli_family_srcset( $pk_picture['url'], $pk_picture['width'] ),
				'alt' => $pk_picture['alt'],
			);
		}
		?>
				<a<?php echo 'unavailable' === $pk_one['status'] ? ' aria-disabled="true"' : ' href="?col=' . esc_attr( rawurlencode( (string) $pk_id ) ) . '"'; ?> data-col="<?php echo esc_attr( (string) $pk_id ); ?>" data-tone="<?php echo esc_attr( (string) $pk_one['tone'] ); ?>" data-words="<?php echo esc_attr( $pk_one['alt'] ); ?>"<?php echo $pk['mixes'] ? ' data-about="' . esc_attr( $pk_one['about'] ) . '"' : ''; ?><?php echo $pk_pic( array( 'url' => $pk_one['swatch'], 'width' => 0, 'alt' => $pk_one['alt'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?><?php echo array() !== $pk_own ? ' data-own="' . esc_attr( (string) wp_json_encode( $pk_own, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ) . '"' : ''; ?><?php echo $pk_on( (string) $pk_id === (string) $pk_c['id'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo $pk_one['tone'] !== $pk_c['tone'] ? ' hidden' : ''; ?>><?php echo esc_html( $pk_r['grouped'] ? $pk_one['texture'] : $pk_one['name'] ); ?></a>
	<?php endforeach; ?>
			</div>
	<?php
	// A surface is a choice of its own where the record holds a picture of the colour in it (Lunaris in Kry); elsewhere
	// it stands under each size.
	if ( ! $pk_r['grouped'] && array() !== $pk_r['pictures'] && count( $pk_r['surfaces'] ) > 1 ) :
		?>
			<div class="pk-surfaces" role="group" aria-label="<?php echo esc_attr( $pk_l['surface'] ); ?>">
		<?php foreach ( $pk_r['surfaces'] as $pk_sur => $pk_name ) : ?>
				<a href="?col=<?php echo esc_attr( rawurlencode( (string) $pk_c['id'] ) ); ?>&amp;sur=<?php echo esc_attr( rawurlencode( (string) $pk_sur ) ); ?>" data-sur="<?php echo esc_attr( (string) $pk_sur ); ?>"<?php echo $pk_on( null !== $pk['base'] && (string) $pk_sur === $pk['base']['surface'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $pk_name ); ?></a>
		<?php endforeach; ?>
			</div>
	<?php endif; ?>
			<p class="pk-note" role="status" hidden></p>
		</div>
<?php endif; ?>
<?php foreach ( array( 'decor', 'piece' ) as $pk_group ) : ?>
	<?php if ( in_array( $pk_group, $pk['groups'], true ) ) : ?>
		<div class="pk-group pk-group--parts" <?php echo 'decor' === $pk_group ? 'id="products" ' : ''; ?>data-kind="<?php echo esc_attr( $pk_group ); ?>"<?php echo $pk_group === $pk['group'] ? '' : ' hidden'; ?>><?php $pk_designs( $pk[ $pk_group . 's' ], $pk_group ); ?></div>
	<?php endif; ?>
<?php endforeach; ?>
		<div class="pk-folds">
<?php if ( array() !== $pk['articles'] ) : ?>
			<details class="pk-fold" id="sizes"<?php echo 'tile' === $pk['group'] ? '' : ' hidden'; ?>><summary><?php echo esc_html( $pk_l['dimensions'] ); ?><span class="pk-value"><?php echo null !== $pk['base'] ? esc_html( implode( ' · ', array_filter( array( $pk['base']['size']['full'], $pk['base']['thickness'] ), 'strlen' ) ) ) : ''; ?></span><?php echo $pk_icon( 'plus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
				<div class="pk-articles">
	<?php
	$pk_by = array();
	foreach ( $pk['articles'] as $pk_article ) {
		$pk_by[ $pk_article['colour'] ][] = $pk_article;
	}
	foreach ( $pk_by as $pk_id => $pk_list ) :
		?>
				<ul data-col="<?php echo esc_attr( (string) $pk_id ); ?>" aria-label="<?php echo esc_attr( $pk_r['colours'][ $pk_id ]['full'] ); ?>"<?php echo (string) $pk_id === (string) $pk_c['id'] ? '' : ' hidden'; ?>>
		<?php
		foreach ( $pk_list as $pk_article ) :
			$pk_z = $pk_article['size'];
			?>
					<li><a href="?<?php echo esc_attr( $pk_article['query'] ); ?>" data-code="<?php echo esc_attr( $pk_article['code'] ); ?>" data-sur="<?php echo esc_attr( $pk_article['surface'] ); ?>" data-key="<?php echo esc_attr( $pk_z['key'] ); ?>"<?php echo $pk_z['w'] > 0 ? ' data-w="' . esc_attr( (string) $pk_z['w'] ) . '" data-h="' . esc_attr( (string) $pk_z['h'] ) . '"' : ''; ?><?php echo '' !== $pk_z['shape'] ? ' data-shape="' . esc_attr( $pk_z['shape'] ) . '"' : ''; ?><?php echo $pk_on( null !== $pk['base'] && $pk['base']['query'] === $pk_article['query'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo $pk['wood'] ? ' data-name="' . esc_attr( $pk_z['label'] ) . '" data-mark="' . esc_attr( $pk_z['mark'] ) . '"' : ''; ?>><b><?php echo esc_html( $pk_z['full'] ); ?></b> <i><?php echo esc_html( $pk['wood'] ? $pk_z['label'] : $pk_z['kind'] ); ?></i> <span><?php echo esc_html( $pk_article['finish'] ); ?></span> <span><?php echo esc_html( $pk_article['thickness'] ); ?></span><?php echo '' !== $pk_article['note'] ? ' <em>' . esc_html( $pk_article['note'] ) . '</em>' : ''; ?> <small><?php echo esc_html( $pk_article['code'] ); ?></small></a></li>
		<?php endforeach; ?>
				</ul>
	<?php endforeach; ?>
				</div>
	<?php
	// The maker's marks beside a size, with what each says (D-227).
	foreach ( $pk['wood'] ? $pk_r['legend'] : array() as $pk_entry ) :
		if ( in_array( $pk_entry['badge'], array_column( array_column( $pk['articles'], 'size' ), 'mark' ), true ) ) :
			?>
				<p class="pk-legend"><?php echo esc_html( $pk_entry['badge'] . ' ' . $pk_entry['meaning'] ); ?></p>
			<?php
		endif;
	endforeach;
	?>
			</details>
<?php endif; ?>
<?php if ( $pk['modelled'] ) : ?>
			<details class="pk-fold" id="sizes"><summary><?php echo esc_html( $pk_l['dimension'] ); ?><span class="pk-value"><?php echo esc_html( $pk['choice']['size'] ); ?></span><?php echo $pk_icon( 'plus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
				<dl class="pk-specs"><?php foreach ( $pk['about']['rows'] as $pk_key => $pk_line ) : ?><div><dt><?php echo esc_html( (string) $pk_key ); ?></dt><dd><?php echo esc_html( $pk_line ); ?></dd></div><?php endforeach; ?></dl>
	<?php foreach ( $pk['about']['notes'] as $pk_line ) : ?>
				<p class="pk-legend"><?php echo esc_html( $pk_line ); ?></p>
	<?php endforeach; ?>
			</details>
	<?php if ( array() !== $pk['tests'] || array() !== $pk['papers']['asks'] ) : ?>
			<details class="pk-fold" id="files"><summary id="documents"><?php echo esc_html( $pk_l['files'] ); ?><?php echo $pk_icon( 'plus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
		<?php foreach ( array_intersect_key( $pk['tests'], array_flip( array_filter( array_merge( ...array_map( static fn( $one ) => array_column( $one['choices'], 'column' ), $pk['decors'] ) ), 'is_int' ) ) ) as $pk_key => $pk_tests ) : ?>
				<dl class="pk-specs pk-tests" data-column="<?php echo esc_attr( (string) $pk_key ); ?>"<?php echo $pk_key === $pk['choice']['column'] ? '' : ' hidden'; ?>><?php foreach ( $pk_tests as $pk_test ) : ?><div><dt><?php echo esc_html( $pk_test['label'] ); ?><?php echo '' !== $pk_test['norm'] ? ' <small>' . esc_html( $pk_test['norm'] ) . '</small>' : ''; ?></dt><dd><?php echo esc_html( $pk_test['value'] ); ?></dd></div><?php endforeach; ?></dl>
		<?php endforeach; ?>
				<div class="pk-files">
		<?php foreach ( $pk['papers']['asks'] as $pk_key => $pk_label ) : ?>
					<a class="pk-askone" href="#enquiry" data-doc="<?php echo esc_attr( (string) $pk_key ); ?>"><span><?php echo esc_html( $pk_label ); ?></span><small><?php echo esc_html( $pk_l['request'] ); ?></small></a>
		<?php endforeach; ?>
				</div>
			</details>
	<?php endif; ?>
<?php elseif ( $pk['wood'] ) : ?>
			<details class="pk-fold" id="files"><summary id="documents"><?php echo esc_html( $pk_l['files'] ); ?><?php echo $pk_icon( 'plus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
	<?php if ( array() !== $pk['told'] ) : ?>
				<ul class="pk-told"><?php foreach ( $pk['told'] as $pk_line ) : ?><li><?php echo esc_html( $pk_line ); ?></li><?php endforeach; ?></ul>
	<?php endif; ?>
				<div class="pk-files">
	<?php foreach ( $pk['papers']['asks'] as $pk_key => $pk_label ) : ?>
					<a class="pk-askone" href="#enquiry" data-doc="<?php echo esc_attr( (string) $pk_key ); ?>"><span><?php echo esc_html( $pk_label ); ?></span><small><?php echo esc_html( $pk_l['request'] ); ?></small></a>
	<?php endforeach; ?>
				</div>
			</details>
<?php elseif ( ! $pk['mixes'] || array() !== $pk['papers']['asks'] ) : ?>
			<details class="pk-fold" id="files"><summary id="documents"><?php echo esc_html( $pk_l['files'] ); ?><?php echo $pk_icon( 'plus' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></summary>
				<div class="pk-files">
<?php foreach ( array( 'catalogue', 'technical' ) as $pk_slot ) : ?>
	<?php if ( isset( $pk['papers']['files'][ $pk_slot ] ) ) : ?>
					<a href="<?php echo esc_url( $pk['papers']['files'][ $pk_slot ]['url'] ); ?>" target="_blank" rel="noopener"><?php echo $pk_icon( 'file' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $pk['papers']['files'][ $pk_slot ]['label'] ); ?><small><?php echo esc_html( implode( ' · ', array_filter( array( $pk['papers']['files'][ $pk_slot ]['type'], $pk['papers']['files'][ $pk_slot ]['version'] ), 'strlen' ) ) ); ?></small></a>
	<?php endif; ?>
<?php endforeach; ?>
					<a class="pk-askfiles" href="#enquiry" aria-haspopup="dialog"><span><?php echo esc_html( $pk['mixes'] || isset( $pk['papers']['files']['catalogue'], $pk['papers']['files']['technical'] ) ? $pk_l['ask_files'] : ( 'en' === $pk_lang ? 'Request a catalogue, technical data or certificates' : 'Ζητήστε κατάλογο, τεχνικά στοιχεία ή πιστοποιήσεις' ) ); ?></span></a>
				</div>
			</details>
<?php endif; ?>
		</div>
		<div class="pk-actions"><a class="pk-solid pk-request" href="#enquiry"><?php echo esc_html( null !== $pk['design'] ? ( 'piece' === $pk['design']['type'] ? $pk_l['ask_piece'] : ( $pk['design']['sample'] ? $pk_l['sample'] : $pk_l['ask'] ) ) : ( 'samples' === $pk['request'] ? $pk_l['sample'] : $pk_l['ask'] ) ); ?></a><button type="button" class="tc-save pk-save" aria-pressed="false" aria-label="<?php echo esc_attr( $pk_l['save'] ); ?>" hidden><svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M10 3.5v13M3.5 10h13"></path></svg></button></div>
		<div class="pk-board" hidden></div>
<?php if ( $pk['modelled'] ) : ?>
		<a class="pk-product" href="<?php echo '' !== $pk['design']['page'] ? esc_url( afoideli_url( $pk['design']['page'] ) . '?fin=' . rawurlencode( $pk['choice']['fin'] ) ) : '#range'; ?>"<?php echo '' === $pk['design']['page'] ? ' hidden' : ''; ?>><?php echo esc_html( $pk_l['product'] ); ?><svg class="pk-ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 12h17m-7-7 7 7-7 7"/></svg></a>
<?php endif; ?>
<?php if ( '' !== $pk['compare'] ) : ?>
		<a class="pk-compare" href="<?php echo esc_url( afoideli_url( $pk['compare'] . $pk['colour']['id'] . '#browse' ) ); ?>"><?php echo esc_html( $pk_l['compare'] ); ?></a>
<?php endif; ?>
		<p class="ad-sr pk-said" role="status" aria-live="polite" aria-atomic="true"></p>
	</div>
</section>
<?php if ( array() !== $pk['rooms'] ) : ?>
<section class="pk-rooms" id="gallery" aria-labelledby="gallery-title"<?php echo $pk_again ? '' : ' hidden'; ?>>
	<div class="pk-roomtop"><h2 id="gallery-title"><?php echo esc_html( $pk_l['rooms'] ); ?></h2><?php echo $pk_many ? $pk_steps( 'pk-slide', true ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div>
	<div class="pk-rail<?php echo count( $pk['rooms'] ) < 3 ? ' pk-rail--few' : ''; ?>">
	<?php foreach ( $pk['rooms'] as $pk_i => $pk_photo ) : ?>
		<figure><a class="pk-shot" href="<?php echo esc_url( $pk_photo['url'] ); ?>" aria-label="<?php echo esc_attr( $pk_l['view'] . ( '' !== $pk_photo['alt'] ? ' · ' . $pk_photo['alt'] : '' ) ); ?>"<?php echo $pk_photo['pdf'] > 0 ? ' data-pdf="' . esc_attr( (string) $pk_photo['pdf'] ) . '"' : ''; ?><?php echo '' !== $pk_photo['credit'] ? ' data-credit="' . esc_attr( $pk_photo['credit'] ) . '"' : ''; ?><?php echo '' !== $pk_photo['caption'] ? ' data-place="' . esc_attr( $pk_photo['caption'] ) . '"' : ''; ?>><img src="<?php echo esc_url( $pk_photo['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $pk_photo['url'], $pk_photo['width'], $pk_sizes['rail'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?><?php echo $pk_photo['width'] > 0 ? ' width="' . esc_attr( (string) $pk_photo['width'] ) . '" height="' . esc_attr( (string) $pk_photo['height'] ) . '"' : ''; ?> alt="<?php echo esc_attr( $pk_photo['alt'] ); ?>" loading="lazy" decoding="async"<?php echo '' !== $pk_photo['position'] ? ' style="object-position:' . esc_attr( $pk_photo['position'] ) . '"' : ''; ?>><span aria-hidden="true"><?php echo $pk_icon( 'expand' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></a>
		<?php if ( array() !== $pk_photo['rows'] || '' !== $pk_photo['caption'] || '' !== $pk_photo['credit'] || $pk_photo['pdf'] > 0 ) : ?>
			<figcaption><span class="pk-shown"><?php echo $pk_shown( $pk_photo ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></span><?php echo '' !== $pk_photo['caption'] || $pk['wood'] ? '<span class="pk-place">' . esc_html( $pk['wood'] ? sprintf( '%02d / %02d', $pk_i + 1, count( $pk['rooms'] ) ) : $pk_photo['caption'] ) . '</span>' : ''; ?></figcaption>
		<?php endif; ?></figure>
	<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>
<section class="pk-about" aria-labelledby="about-title">
	<h2 id="about-title"><?php echo esc_html( $pk_l['about'] ); ?></h2>
	<p class="pk-text"><?php echo esc_html( $pk['intro'] ); ?></p>
<?php if ( array() !== $pk['facts'] ) : ?>
	<dl>
	<?php foreach ( $pk['facts'] as $pk_fact ) : ?>
		<div><dt><?php echo esc_html( $pk_fact['label'] ); ?></dt><dd><?php echo esc_html( $pk_fact['value'] ); ?></dd></div>
	<?php endforeach; ?>
	</dl>
<?php endif; ?>
</section>
<?php if ( array() !== $pk['rooms'] || '' !== $pk['item']['url'] ) : ?>
<dialog class="pk-viewer" aria-modal="true" aria-label="<?php echo esc_attr( $pk_l['gallery'] ); ?>">
	<div class="pk-viewtop"><span role="status" aria-atomic="true"></span><button type="button" class="pk-close" aria-label="<?php echo esc_attr( $pk_l['close'] ); ?>" autofocus><?php echo $pk_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button></div>
	<div class="pk-light"><?php echo $pk_steps( 'pk-page' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?></div>
	<div class="pk-viewfoot"><div class="pk-viewshown"></div><div class="pk-source"></div></div>
</dialog>
<?php endif; ?>
<?php if ( ! $pk['wood'] && ! $pk['modelled'] ) : ?>
<dialog class="pk-papers" aria-modal="true" aria-labelledby="papers-title"><form method="dialog" novalidate>
	<div class="pk-papershead"><h2 id="papers-title"><?php echo esc_html( $pk_l['papers'] ); ?></h2><button type="button" class="pk-close" aria-label="<?php echo esc_attr( $pk_l['close'] ); ?>"><?php echo $pk_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button></div>
	<p class="pk-subject"></p>
	<fieldset><legend class="ad-sr"><?php echo esc_html( $pk_l['papers_what'] ); ?></legend>
<?php foreach ( $pk['papers']['asks'] as $pk_key => $pk_label ) : ?>
		<label><input type="checkbox" name="doc" value="<?php echo esc_attr( (string) $pk_key ); ?>"><span><?php echo esc_html( $pk_label ); ?></span></label>
<?php endforeach; ?>
	</fieldset>
	<label class="pk-message"><span><?php echo esc_html( $pk_l['message'] ); ?></span><textarea rows="4" maxlength="3000"></textarea></label>
	<p class="pk-papersnote" role="alert" hidden><?php echo esc_html( $pk_l['papers_none'] ); ?></p>
	<button type="submit" class="pk-solid"><?php echo esc_html( $pk_l['continue'] ); ?></button>
</form></dialog>
<?php endif; ?>
<script type="application/json" class="pk-data"><?php echo wp_json_encode( $pk_words, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP ); ?></script>
<?php echo afoideli_browse_html( $pk['related'], $pk_lang ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
<?php
$afoideli_band = $pk['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
