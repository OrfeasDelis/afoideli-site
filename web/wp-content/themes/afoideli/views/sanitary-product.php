<?php
/**
 * The main element of a sanitary product's page (inc/sanitary-product.php, D-222): the stage with its photographs and,
 * where the record holds an approved tracing, the «Try finishes» illustration; the maker, the name and the type; the
 * finishes, one control for each real part; the dimensions, the details, the optional pieces and the files, each a fold
 * that stands only where the record fills it; the request and the plus; the collection's rooms; the pieces that go with
 * it; the request band.
 *
 * Without script the page reads whole: the opening picture, every other one as a link, the finishes as a form that
 * opens the same page on the choice, the folds and the request form. The script (assets/js/sanitary-product.js) makes
 * the choice in place.
 *
 * Set by the caller: $afoideli_sanprod (afoideli_sanprod_model()). Reads no record.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_m      = $afoideli_sanprod;
$afoideli_l      = $afoideli_m['labels'];
$afoideli_sizes  = afoideli_sanprod_sizes();
$afoideli_shots  = $afoideli_m['gallery'];
$afoideli_shot   = $afoideli_shots[ $afoideli_m['start'] ] ?? null;
$afoideli_plus   = afoideli_sanware_icon( 'plus' );
$afoideli_joined = static fn( $finishes ) => implode( ' / ', array_column( $finishes, 'name' ) );
$afoideli_dots   = static fn( $finishes ) => implode( '', array_map( static fn( $finish ) => '' !== $finish['sample'] ? afoideli_sanware_dot( $finish['sample'], 26 ) : '', $finishes ) );
$afoideli_json   = static fn( $value ) => esc_attr( (string) wp_json_encode( $value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
$afoideli_ruled  = static fn( $shot ) => 'studio' === $shot['look'] ? '--wall:' . $shot['wall'][0] . ';--floor:' . $shot['wall'][1] : '';

// What the script needs of each photograph. The modes are those the photographs and the tracing hold.
$afoideli_data  = array();
$afoideli_modes = array();
foreach ( $afoideli_shots as $afoideli_one ) {
	$afoideli_modes[ $afoideli_one['room'] ? 'room' : 'product' ] = true;
	$afoideli_data[] = array(
		'src'      => $afoideli_one['url'],
		'srcset'   => (string) afoideli_family_srcset( $afoideli_one['url'], $afoideli_one['width'] ),
		'alt'      => $afoideli_one['alt'],
		'room'     => $afoideli_one['room'],
		'look'     => $afoideli_one['look'],
		'wall'     => $afoideli_one['wall'],
		'position' => $afoideli_one['position'],
		'shows'    => (object) $afoideli_one['shows'],
		'subject'  => $afoideli_one['subject'],
	);
}
if ( null !== $afoideli_m['preview'] ) {
	$afoideli_modes['try'] = true;
}
$afoideli_modes = array_values( array_intersect( array( 'room', 'product', 'try' ), array_keys( $afoideli_modes ) ) );
$afoideli_mode  = $afoideli_m['trial'] ? 'try' : ( null !== $afoideli_shot && $afoideli_shot['room'] ? 'room' : 'product' );

// The words under the opening picture, as the script writes them for every other.
$afoideli_true = null !== $afoideli_shot && array() !== $afoideli_shot['shows'] && $afoideli_shot['shows'] === array_intersect_key( $afoideli_m['chosen'], $afoideli_shot['shows'] ) && count( $afoideli_shot['shows'] ) === count( $afoideli_m['palettes'] );
$afoideli_aside = array() !== $afoideli_m['picks'] && ( $afoideli_m['trial'] || ! $afoideli_true );
if ( null === $afoideli_shot ) {
	$afoideli_words = '';
} elseif ( $afoideli_m['trial'] ) {
	$afoideli_words = $afoideli_l['illustrative'];
} elseif ( $afoideli_true || array() === $afoideli_m['palettes'] ) {
	$afoideli_words = $afoideli_shot['subject'];
} else {
	$afoideli_words = ( array() !== $afoideli_shot['shows'] ? $afoideli_shot['subject'] . ' · ' : '' ) . $afoideli_l['reference'];
}

// A piece that takes this one's finishes: its address with them, and what the script needs to follow a change.
$afoideli_takes = static fn( $piece ) => ' data-takes="' . $afoideli_json( (object) $piece['takes'] ) . '" data-parts="' . (int) $piece['parts'] . '"';
$afoideli_item  = static fn( $piece ) => array(
	'id'    => $piece['id'],
	'name'  => $piece['title'],
	'brand' => $piece['brand'],
	'href'  => $piece['path'],
	'image' => $piece['picture']['url'],
);
$afoideli_small = static fn( $picture, $sizes ) => '' === (string) $picture['url'] ? '' : '<img src="' . esc_url( $picture['url'] ) . '"' . afoideli_family_srcset_attrs( $picture['url'], (int) $picture['width'], $sizes ) . ' width="' . (int) $picture['width'] . '" height="' . (int) $picture['height'] . '" alt="" loading="lazy" decoding="async">';

// A finish as a radio: its maker's round sample, its name for assistive technology and on hover, beside it as text below.
$afoideli_radio = static function ( $finish, $key, $checked, $hidden = false ) {
	return '<label title="' . esc_attr( $finish['name'] ) . '"' . ( $hidden ? ' hidden' : '' ) . '><input type="radio" name="' . esc_attr( $key ) . '" value="' . esc_attr( $finish['id'] ) . '" data-name="' . esc_attr( $finish['name'] ) . '" data-code="' . esc_attr( $finish['code'] ) . '" data-sample="' . esc_url( $finish['sample'] ) . '" data-material="' . esc_attr( $finish['material'] ?? '' ) . '"' . ( $checked ? ' checked' : '' ) . '>' . afoideli_sanware_dot( $finish['sample'], 50 ) . '<span class="sr">' . esc_html( $finish['name'] ) . '</span></label>';
};
$afoideli_multi  = count( $afoideli_m['palettes'] ) > 1;
$afoideli_open   = '';
$afoideli_single = array();
foreach ( $afoideli_m['palettes'] as $afoideli_palette ) {
	if ( $afoideli_palette['count'] > 1 && ( '' === $afoideli_open || ( ! isset( $afoideli_m['chosen'][ $afoideli_palette['part'] ] ) && ! isset( $afoideli_first_open ) ) ) ) {
		// The palette that stands open: the first part still undecided, else the first with a choice to make.
		$afoideli_open = $afoideli_palette['key'];
		if ( ! isset( $afoideli_m['chosen'][ $afoideli_palette['part'] ] ) ) {
			$afoideli_first_open = true;
		}
	}
}
$afoideli_by_id   = array_column( $afoideli_m['picks'], null, 'id' );
$afoideli_details = '' !== $afoideli_m['note'] || '' !== $afoideli_m['code'] || '' !== $afoideli_m['designer'] || array() !== $afoideli_m['rows'] || array() !== $afoideli_m['features'];
$afoideli_seats   = array() !== $afoideli_m['options'] && array() === array_filter( $afoideli_m['options'], static fn( $piece ) => ! in_array( 'seat', $piece['kinds'], true ) );
$afoideli_picked  = null;
foreach ( $afoideli_m['options'] as $afoideli_option ) {
	$afoideli_picked = $afoideli_option['id'] === $afoideli_m['option'] ? $afoideli_option : $afoideli_picked;
}
$afoideli_coll = null !== $afoideli_m['coll'] && null !== $afoideli_m['coll']['path'] ? $afoideli_m['coll'] : null;
$afoideli_long = mb_strlen( $afoideli_m['heading'], 'UTF-8' ) > 16;
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped where each part is made.
?>
<main id="main" class="site-main" data-afd="EnquirySiteProvider" data-afd-i="0" data-id="<?php echo esc_attr( $afoideli_m['id'] ); ?>"><div class="sw sw-product" data-product="<?php echo $afoideli_json( array( 'id' => $afoideli_m['id'], 'name' => $afoideli_m['title'], 'brand' => $afoideli_m['brand']['name'], 'href' => $afoideli_m['path'], 'image' => null !== $afoideli_m['picture'] ? $afoideli_m['picture']['url'] : null, 'code' => $afoideli_m['base_code'] ) ); ?>" data-words="<?php echo $afoideli_json( array_intersect_key( $afoideli_l, array_flip( array( 'enlarge', 'illustrative', 'reference', 'choose', 'undecided', 'request', 'requested' ) ) ) ); ?>">
<section class="configure">
	<nav class="trail" aria-label="<?php echo esc_attr( afoideli_word( $afoideli_m['lang'], 'site.shell.breadcrumb', 'en' === $afoideli_m['lang'] ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' ) ); ?>"><?php
	$afoideli_steps = array();
	foreach ( array_slice( $afoideli_m['crumbs'], 1, -1 ) as $afoideli_crumb ) {
		$afoideli_steps[] = '<a href="' . esc_url( afoideli_url( $afoideli_crumb['path'] ) ) . '">' . esc_html( $afoideli_crumb['label'] ) . '</a>';
	}
	echo implode( '<span aria-hidden="true">/</span>', $afoideli_steps );
	?></nav>
<?php if ( null !== $afoideli_shot ) : ?>
	<div class="stagebox">
		<div class="stage<?php echo '' !== $afoideli_shot['look'] ? ' is-' . esc_attr( $afoideli_shot['look'] ) : ''; ?>" data-mode="<?php echo esc_attr( $afoideli_mode ); ?>" data-shot="<?php echo (int) $afoideli_m['start']; ?>" data-gallery="<?php echo $afoideli_json( $afoideli_data ); ?>" data-sizes="<?php echo esc_attr( $afoideli_sizes['stage'] ); ?>" style="<?php echo esc_attr( $afoideli_ruled( $afoideli_shot ) ); ?>">
			<a class="enlarge" href="<?php echo esc_url( $afoideli_shot['url'] ); ?>" aria-label="<?php echo esc_attr( $afoideli_l['enlarge'] . ': ' . ( $afoideli_m['trial'] ? $afoideli_l['illustrative'] : $afoideli_shot['alt'] ) ); ?>">
				<span id="picture"<?php echo $afoideli_m['trial'] ? ' hidden' : ''; ?>><img src="<?php echo esc_url( $afoideli_shot['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_shot['url'], $afoideli_shot['width'], $afoideli_sizes['stage'], false ); ?> alt="<?php echo esc_attr( $afoideli_shot['alt'] ); ?>"<?php echo $afoideli_shot['width'] > 0 && $afoideli_shot['height'] > 0 ? ' width="' . (int) $afoideli_shot['width'] . '" height="' . (int) $afoideli_shot['height'] . '"' : ''; ?><?php echo '' !== $afoideli_shot['position'] ? ' style="object-position:' . esc_attr( $afoideli_shot['position'] ) . '"' : ''; ?> fetchpriority="high" decoding="async"></span>
	<?php
	if ( null !== $afoideli_m['preview'] ) :
		$afoideli_base = $afoideli_shots[ $afoideli_m['preview']['image'] ];
		?>
				<span class="elevation" data-image="<?php echo (int) $afoideli_m['preview']['image']; ?>"<?php echo $afoideli_m['trial'] ? '' : ' hidden'; ?>><span class="drawing" style="--ra:<?php echo esc_attr( (string) round( $afoideli_base['width'] / $afoideli_base['height'], 4 ) ); ?>"><img src="<?php echo esc_url( $afoideli_base['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_base['url'], $afoideli_base['width'], $afoideli_sizes['stage'], ! $afoideli_m['trial'] ); ?> width="<?php echo (int) $afoideli_base['width']; ?>" height="<?php echo (int) $afoideli_base['height']; ?>" alt=""<?php echo $afoideli_m['trial'] ? '' : ' loading="lazy"'; ?> decoding="async"><?php
		foreach ( $afoideli_m['preview']['layers'] as $afoideli_layer ) {
			$afoideli_finish = null;
			foreach ( $afoideli_m['palettes'] as $afoideli_palette ) {
				$afoideli_finish = $afoideli_palette['key'] === $afoideli_layer['key'] ? ( $afoideli_by_id[ $afoideli_m['chosen'][ $afoideli_palette['part'] ] ?? '' ] ?? null ) : $afoideli_finish;
			}
			$afoideli_wood = $afoideli_m['trial'] && 'wood' === $afoideli_finish['material'] && array() !== $afoideli_layer['panels'];
			echo '<span class="trace' . ( $afoideli_wood ? ' veneers' : '' ) . '" data-key="' . esc_attr( $afoideli_layer['key'] ) . '" data-panels="' . $afoideli_json( $afoideli_layer['panels'] ) . '" style="' . esc_attr( $afoideli_layer['style'] . ( array() !== $afoideli_layer['panels'] ? ';--panels:' . implode( ' ', array_map( static fn( $panel ) => $panel[0] . '%', $afoideli_layer['panels'] ) ) : '' ) ) . '">';
			if ( $afoideli_m['trial'] ) {
				foreach ( $afoideli_wood ? $afoideli_layer['panels'] : array( null ) as $afoideli_panel ) {
					$afoideli_paint = '<img src="' . esc_url( $afoideli_finish['sample'] ) . '" alt="" decoding="async">';
					echo null === $afoideli_panel ? $afoideli_paint : '<span style="--at:' . esc_attr( $afoideli_panel[1] ) . '%">' . $afoideli_paint . '</span>';
				}
			}
			echo ( '' !== $afoideli_layer['shade'] ? '<i class="shade" style="' . esc_attr( $afoideli_layer['shade'] ) . '"></i>' : '' ) . '</span>';
		}
		?></span></span>
	<?php endif; ?>
				<span class="zoom"><?php echo afoideli_sanware_icon( 'expand' ); ?></span>
			</a>
	<?php if ( count( $afoideli_modes ) > 1 || count( $afoideli_shots ) > 1 ) : ?>
			<div class="stage-ui">
		<?php if ( count( $afoideli_modes ) > 1 ) : ?>
				<div class="mode" role="group" aria-label="<?php echo esc_attr( $afoideli_l['views'] ); ?>"><?php foreach ( $afoideli_modes as $afoideli_name ) : ?><button type="button" data-mode="<?php echo esc_attr( $afoideli_name ); ?>" aria-pressed="<?php echo $afoideli_name === $afoideli_mode ? 'true' : 'false'; ?>"<?php echo 'try' === $afoideli_name && count( $afoideli_m['picks'] ) < count( $afoideli_m['palettes'] ) ? ' hidden' : ''; ?>><?php echo esc_html( $afoideli_l[ $afoideli_name ] ); ?></button><?php endforeach; ?></div>
		<?php endif; ?>
		<?php echo count( $afoideli_shots ) > 1 ? afoideli_sanware_steppers( $afoideli_l ) : ''; ?>
			</div>
	<?php endif; ?>
		</div>
		<div class="below">
	<?php if ( count( $afoideli_shots ) > 1 ) : ?>
			<div class="thumbnav"><?php foreach ( $afoideli_shots as $afoideli_at => $afoideli_one ) : ?><a href="<?php echo esc_url( $afoideli_one['url'] ); ?>" data-shot="<?php echo (int) $afoideli_at; ?>" aria-label="<?php echo esc_attr( $afoideli_one['alt'] ); ?>"<?php echo ! $afoideli_m['trial'] && $afoideli_at === $afoideli_m['start'] ? ' aria-current="true"' : ''; ?>><?php echo $afoideli_small( $afoideli_one, $afoideli_sizes['thumb'] ); ?></a><?php endforeach; ?></div>
	<?php endif; ?>
			<p class="caption"><span class="mini"><?php echo $afoideli_aside ? $afoideli_dots( $afoideli_m['picks'] ) : ''; ?></span><span role="status"><?php echo esc_html( $afoideli_words ); ?></span></p>
		</div>
	</div>
<?php endif; ?>
	<div class="intro"><p class="eyebrow"><a href="<?php echo esc_url( afoideli_url( $afoideli_m['brand']['path'] ) ); ?>"><?php echo esc_html( $afoideli_m['brand']['name'] ); ?></a></p><h1<?php echo $afoideli_long ? ' class="long"' : ''; ?>><?php echo esc_html( $afoideli_m['heading'] ); ?></h1><?php if ( '' !== $afoideli_m['kind_line'] && $afoideli_m['kind_line'] !== $afoideli_m['heading'] ) : ?><p class="product-type"><?php echo esc_html( $afoideli_m['kind_line'] ); ?></p><?php endif; ?></div>
	<form class="config" method="get" action="<?php echo esc_url( afoideli_url( $afoideli_m['path'] ) ); ?>" autocomplete="off">
	<p id="badlink" role="status"<?php echo $afoideli_m['unknown'] ? '' : ' hidden'; ?>><?php echo esc_html( $afoideli_l['not_found'] ); ?></p>
<?php if ( array() !== $afoideli_m['palettes'] ) : ?>
	<div class="choice<?php echo $afoideli_multi ? ' multi' : ''; ?>">
	<?php if ( $afoideli_multi ) : ?>
		<div class="part-tabs">
		<?php
		foreach ( $afoideli_m['palettes'] as $afoideli_palette ) :
			$afoideli_finish = $afoideli_by_id[ $afoideli_m['chosen'][ $afoideli_palette['part'] ] ?? '' ] ?? null;
			$afoideli_tag    = $afoideli_palette['count'] > 1 ? 'button' : 'div';
			?>
			<<?php echo $afoideli_tag; ?> class="part" data-part="<?php echo esc_attr( $afoideli_palette['key'] ); ?>"<?php echo 'button' === $afoideli_tag ? ' type="button" aria-controls="palette-' . esc_attr( $afoideli_palette['key'] ) . '" aria-expanded="' . ( $afoideli_palette['key'] === $afoideli_open ? 'true' : 'false' ) . '"' : ''; ?>><?php echo afoideli_sanware_dot( $afoideli_finish['sample'] ?? '', 48 ); ?><span><b><?php echo esc_html( $afoideli_palette['title'] ); ?></b><span class="live-name"><?php echo esc_html( $afoideli_finish['name'] ?? $afoideli_l['choose'] ); ?></span></span></<?php echo $afoideli_tag; ?>>
		<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<?php
	foreach ( $afoideli_m['palettes'] as $afoideli_palette ) :
		$afoideli_now    = $afoideli_m['chosen'][ $afoideli_palette['part'] ] ?? '';
		$afoideli_finish = $afoideli_by_id[ $afoideli_now ] ?? null;
		$afoideli_attrs  = ' data-key="' . esc_attr( $afoideli_palette['key'] ) . '" data-for="' . esc_attr( $afoideli_palette['part'] ) . '" data-title="' . esc_attr( $afoideli_palette['title'] ) . '"';
		if ( $afoideli_palette['count'] < 2 ) :
			// Nothing to choose: the finish named, with its sample.
			?>
		<div class="fixed"<?php echo $afoideli_attrs; ?>><?php echo $afoideli_radio( $afoideli_finish, $afoideli_palette['key'], true, true ); ?><?php echo $afoideli_multi ? '' : ( '' !== $afoideli_finish['sample'] ? afoideli_sanware_dot( $afoideli_finish['sample'], 37 ) : '' ) . '<span><span class="sr">' . esc_html( $afoideli_palette['title'] ) . ': </span>' . esc_html( $afoideli_finish['name'] ) . '</span>'; ?></div>
			<?php
			continue;
		endif;
		?>
		<fieldset class="finish-picker" id="palette-<?php echo esc_attr( $afoideli_palette['key'] ); ?>"<?php echo $afoideli_attrs; ?><?php echo $afoideli_multi && $afoideli_palette['key'] !== $afoideli_open ? ' hidden' : ''; ?>>
			<legend<?php echo $afoideli_multi ? ' class="sr"' : ' class="single" data-part="' . esc_attr( $afoideli_palette['key'] ) . '"'; ?>><?php echo $afoideli_multi ? esc_html( $afoideli_palette['title'] ) : '<b>' . esc_html( $afoideli_palette['title'] ) . '</b> <span class="live-name">' . esc_html( $afoideli_finish['name'] ?? $afoideli_l['choose'] ) . '</span>'; ?></legend>
		<?php
		$afoideli_groups = $afoideli_palette['groups'];
		if ( array() === array_filter( array_column( $afoideli_groups, 'name' ), 'strlen' ) ) {
			// One material: one grid, whatever ranges its maker prints it in.
			$afoideli_groups = array(
				array(
					'name'    => '',
					'entries' => array_merge( ...array_column( $afoideli_groups, 'entries' ) ),
				),
			);
		}
		foreach ( $afoideli_groups as $afoideli_group ) :
			?>
			<div class="swatch-set"<?php echo '' !== $afoideli_group['name'] ? ' role="group" aria-label="' . esc_attr( $afoideli_group['name'] ) . '" data-name="' . esc_attr( $afoideli_group['name'] ) . '"' : ''; ?>><?php if ( '' !== $afoideli_group['name'] ) : ?><p><?php echo esc_html( $afoideli_group['name'] ); ?></p><?php endif; ?><div class="real-grid"><?php
			foreach ( $afoideli_group['entries'] as $afoideli_entry ) {
				echo $afoideli_radio( $afoideli_entry, $afoideli_palette['key'], $afoideli_entry['id'] === $afoideli_now );
			}
			?></div></div>
		<?php endforeach; ?>
		</fieldset>
	<?php endforeach; ?>
	</div>
<?php endif; ?>
<?php if ( array() !== $afoideli_m['sizes'] || $afoideli_details || array() !== $afoideli_m['options'] || array() !== $afoideli_m['files'] ) : ?>
	<div class="folds">
	<?php
	if ( array() !== $afoideli_m['sizes'] ) :
		// Closed, the largest piece measured, by its own label; open, every one.
		$afoideli_main = $afoideli_m['sizes'][0];
		foreach ( $afoideli_m['sizes'] as $afoideli_size ) {
			$afoideli_main = (float) strtr( $afoideli_size['width'], ',', '.' ) > (float) strtr( $afoideli_main['width'], ',', '.' ) ? $afoideli_size : $afoideli_main;
		}
		$afoideli_one_size = 1 === count( $afoideli_m['sizes'] );
		$afoideli_front    = $afoideli_shots[0] ?? null;
		?>
		<details class="fold" id="dimensions" name="sw-fold"><summary><?php echo esc_html( $afoideli_one_size ? $afoideli_main['label'] : $afoideli_l['dimensions'] ); ?><span class="value"><?php echo esc_html( ( $afoideli_one_size ? '' : $afoideli_main['label'] . ' ' ) . $afoideli_main['value'] ); ?></span><?php echo $afoideli_plus; ?></summary>
			<div class="fold-body">
				<div class="sizing"><?php echo null !== $afoideli_front ? $afoideli_small( $afoideli_front, $afoideli_sizes['tile'] ) : ''; ?><dl><?php foreach ( $afoideli_m['sizes'] as $afoideli_size ) : ?><div><dt><?php echo esc_html( $afoideli_size['label'] ); ?></dt><dd><?php echo esc_html( $afoideli_size['value'] ); ?></dd></div><?php endforeach; ?></dl></div>
		<?php if ( array() !== $afoideli_m['alternatives'] ) : ?>
				<p class="fold-head"><?php echo esc_html( $afoideli_l['alternatives'] ); ?></p>
				<div class="configurations"><?php foreach ( $afoideli_m['alternatives'] as $afoideli_piece ) : ?><a href="<?php echo esc_url( afoideli_url( afoideli_sanprod_carry( $afoideli_piece, $afoideli_m['picks'] )[0] ) ); ?>"<?php echo $afoideli_takes( $afoideli_piece ); ?>><?php echo $afoideli_small( $afoideli_piece['picture'], $afoideli_sizes['tile'] ); ?><span><?php echo esc_html( '' !== $afoideli_piece['type'] ? $afoideli_piece['type'] : $afoideli_piece['name'] ); ?><b><?php echo esc_html( $afoideli_piece['width'] ); ?></b></span></a><?php endforeach; ?></div>
		<?php endif; ?>
			</div></details>
	<?php endif; ?>
	<?php if ( $afoideli_details ) : ?>
		<details class="fold" id="details" name="sw-fold"><summary><?php echo esc_html( $afoideli_l['details'] ); ?><?php echo $afoideli_plus; ?></summary>
			<div class="fold-body">
		<?php if ( '' !== $afoideli_m['note'] ) : ?>
				<p><?php echo esc_html( $afoideli_m['note'] ); ?></p>
		<?php endif; ?>
		<?php foreach ( $afoideli_m['features'] as $afoideli_line ) : ?>
				<p><?php echo esc_html( $afoideli_line ); ?></p>
		<?php endforeach; ?>
				<dl class="facts"><?php if ( '' !== $afoideli_m['code'] ) : ?><div><dt><?php echo esc_html( $afoideli_l['code'] ); ?></dt><dd id="sku"><?php echo esc_html( $afoideli_m['code'] ); ?></dd></div><?php endif; ?><?php foreach ( $afoideli_m['rows'] as $afoideli_row ) : ?><div><dt><?php echo esc_html( $afoideli_row['label'] ); ?></dt><dd><?php echo esc_html( $afoideli_row['value'] ); ?></dd></div><?php endforeach; ?><?php if ( '' !== $afoideli_m['designer'] ) : ?><div><dt><?php echo esc_html( $afoideli_l['design'] ); ?></dt><dd><?php echo esc_html( $afoideli_m['designer'] ); ?></dd></div><?php endif; ?></dl>
			</div></details>
	<?php endif; ?>
	<?php if ( array() !== $afoideli_m['options'] ) : ?>
		<details class="fold" id="options" name="sw-fold"<?php echo null !== $afoideli_picked ? ' open' : ''; ?>><summary><?php echo esc_html( $afoideli_l[ $afoideli_seats ? 'seat' : 'pieces' ] ); ?><span class="value"><?php echo esc_html( $afoideli_picked['code'] ?? '' ); ?></span><?php echo $afoideli_plus; ?></summary>
			<div class="fold-body">
				<div class="pieces" role="radiogroup" aria-label="<?php echo esc_attr( $afoideli_l[ $afoideli_seats ? 'seat' : 'pieces' ] ); ?>">
		<?php foreach ( $afoideli_m['options'] as $afoideli_option ) : ?>
					<label><input type="radio" name="opt" value="<?php echo esc_attr( $afoideli_option['id'] ); ?>" data-item="<?php echo $afoideli_json( $afoideli_item( $afoideli_option ) + array( 'code' => $afoideli_option['code'] ) ); ?>"<?php echo $afoideli_takes( $afoideli_option ); ?><?php echo $afoideli_option['id'] === $afoideli_m['option'] ? ' checked' : ''; ?>><?php echo $afoideli_small( $afoideli_option['picture'], $afoideli_sizes['tile'] ); ?><span><?php echo esc_html( '' !== $afoideli_option['type'] ? $afoideli_option['type'] : $afoideli_option['name'] ); ?></span><?php if ( '' !== $afoideli_option['code'] ) : ?><small><?php echo esc_html( $afoideli_option['code'] ); ?></small><?php endif; ?></label>
		<?php endforeach; ?>
				</div>
		<?php
		foreach ( $afoideli_m['options'] as $afoideli_option ) :
			$afoideli_on = $afoideli_option['id'] === $afoideli_m['option'];
			if ( array() === $afoideli_option['finishes'] ) {
				continue;
			}
			$afoideli_now = $afoideli_on ? $afoideli_m['option_finish'] : ( 1 === count( $afoideli_option['finishes'] ) ? $afoideli_option['finishes'][0]['id'] : '' );
			$afoideli_say = array_column( $afoideli_option['finishes'], 'name', 'id' )[ $afoideli_now ] ?? $afoideli_l['choose'];
			?>
				<fieldset class="piece-finish" data-piece="<?php echo esc_attr( $afoideli_option['id'] ); ?>"<?php echo $afoideli_on ? '' : ' hidden disabled'; ?>><legend class="single"><b><?php echo esc_html( $afoideli_l['finish'] ); ?></b> <span class="live-name"><?php echo esc_html( $afoideli_say ); ?></span></legend><div class="real-grid"><?php
			foreach ( $afoideli_option['finishes'] as $afoideli_entry ) {
				echo $afoideli_radio( $afoideli_entry, 'opf', $afoideli_entry['id'] === $afoideli_now );
			}
			?></div></fieldset>
		<?php endforeach; ?>
				<div class="piece-note"><span><?php echo esc_html( $afoideli_l['separate'] ); ?></span><span class="piece-links"<?php echo null === $afoideli_picked ? ' hidden' : ''; ?>><button type="button" class="link piece-save site-savebtn" aria-pressed="false" hidden><span><?php echo esc_html( $afoideli_l['keep'] ); ?></span></button><a class="link" data-remove href="<?php echo esc_url( afoideli_url( $afoideli_m['path'] ) . ( array() !== $afoideli_m['chosen'] ? '?' . preg_replace( '/&?op[tf]=[^&]*/', '', $afoideli_m['selection_query'] ) : '' ) ); ?>"><?php echo esc_html( $afoideli_l[ $afoideli_seats ? 'no_seat' : 'remove' ] ); ?></a></span></div>
			</div></details>
	<?php endif; ?>
	<?php if ( array() !== $afoideli_m['files'] ) : ?>
		<details class="fold" id="files" name="sw-fold"><summary><?php echo esc_html( $afoideli_l['files'] ); ?><?php echo $afoideli_plus; ?></summary>
			<ul class="file-links">
		<?php foreach ( $afoideli_m['files'] as $afoideli_file ) : ?>
			<?php if ( '' !== $afoideli_file['url'] ) : ?>
				<li><a href="<?php echo esc_url( $afoideli_file['url'] ); ?>" download><?php echo afoideli_sanware_icon( 'file' ); ?><span><?php echo esc_html( $afoideli_file['label'] ); ?></span><small><?php echo esc_html( trim( $afoideli_l['download'] . ' ' . $afoideli_file['type'] ) ); ?></small></a></li>
			<?php else : ?>
				<li><a href="#enquiry" data-doc="<?php echo esc_attr( $afoideli_file['key'] ); ?>"><?php echo afoideli_sanware_icon( 'file' ); ?><span><?php echo esc_html( $afoideli_file['label'] ); ?></span><small><?php echo esc_html( $afoideli_l['request'] ); ?></small></a><button type="button" class="i-btn" data-undoc aria-label="<?php echo esc_attr( $afoideli_l['remove'] . ': ' . $afoideli_file['label'] ); ?>" hidden><?php echo afoideli_sanware_icon( 'close' ); ?></button></li>
			<?php endif; ?>
		<?php endforeach; ?>
				<li><a href="#enquiry" class="other" data-doc="<?php echo esc_attr( AFOIDELI_SANPROD_OTHER_DATA ); ?>"><span class="link"><?php echo esc_html( $afoideli_l['other_data'] ); ?></span><small><?php echo esc_html( $afoideli_l['request'] ); ?></small></a><button type="button" class="i-btn" data-undoc aria-label="<?php echo esc_attr( $afoideli_l['remove'] . ': ' . $afoideli_l['other_data'] ); ?>" hidden><?php echo afoideli_sanware_icon( 'close' ); ?></button></li>
			</ul></details>
	<?php endif; ?>
	</div>
<?php endif; ?>
<?php if ( array_sum( array_map( static fn( $palette ) => $palette['count'] > 1 ? 1 : 0, $afoideli_m['palettes'] ) ) + count( $afoideli_m['options'] ) > 0 ) : ?>
	<noscript><?php echo count( $afoideli_m['chosen'] ) < count( $afoideli_m['palettes'] ) ? '<input type="hidden" name="sel" value="part">' : ''; ?><button type="submit" class="link apply"><?php echo esc_html( $afoideli_l['apply'] ); ?></button></noscript>
<?php endif; ?>
<?php foreach ( $afoideli_m['notes'] as $afoideli_note ) : ?>
	<p class="notice caution"><?php echo esc_html( $afoideli_note ); ?></p>
<?php endforeach; ?>
	<div class="actions sp-actions"><a class="solid" href="#enquiry" data-request><?php echo esc_html( $afoideli_l['enquire'] ); ?></a><button type="button" class="plus-btn sp-save site-savebtn" aria-pressed="false" aria-label="<?php echo esc_attr( $afoideli_l['save'] . ': ' . $afoideli_m['title'] ); ?>" hidden><?php echo str_replace( 'class="ic', 'class="ad-icon ic', $afoideli_plus ); ?></button></div>
<?php if ( $afoideli_multi ) : ?>
	<p class="notice"><?php echo esc_html( $afoideli_l['certainty'] ); ?></p>
<?php endif; ?>
	</form>
</section>
<?php if ( array() !== $afoideli_m['rooms'] ) : ?>
<section class="rooms" aria-labelledby="rooms-title">
	<div class="room-top"><h2 id="rooms-title"><?php echo esc_html( $afoideli_l['rooms'] ); ?></h2><?php echo count( $afoideli_m['rooms'] ) > 1 ? str_replace( '<div class="steppers"', '<div class="steppers" hidden', afoideli_sanware_steppers( $afoideli_l ) ) : ''; ?></div>
	<div class="rail">
	<?php foreach ( $afoideli_m['rooms'] as $afoideli_room ) : ?>
		<figure><a class="shot" href="<?php echo esc_url( $afoideli_room['url'] ); ?>" aria-label="<?php echo esc_attr( $afoideli_l['enlarge'] . ': ' . $afoideli_room['alt'] ); ?>"><img src="<?php echo esc_url( $afoideli_room['url'] ); ?>"<?php echo afoideli_family_srcset_attrs( $afoideli_room['url'], $afoideli_room['width'], $afoideli_sizes['room'] ); ?> width="<?php echo (int) $afoideli_room['width']; ?>" height="<?php echo (int) $afoideli_room['height']; ?>" alt="<?php echo esc_attr( $afoideli_room['alt'] ); ?>" loading="lazy" decoding="async"><span><?php echo afoideli_sanware_icon( 'expand' ); ?></span></a><figcaption><?php echo esc_html( null !== $afoideli_m['coll'] ? $afoideli_m['coll']['name'] : '' ); ?></figcaption></figure>
	<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>
<?php if ( array() !== $afoideli_m['related'] ) : ?>
<section class="others" aria-labelledby="related-title">
	<div class="room-top"><h2 id="related-title"><?php echo esc_html( null !== $afoideli_coll && '' !== $afoideli_coll['name'] ? sprintf( $afoideli_l['from_collection'], $afoideli_coll['name'] ) : $afoideli_l['view_collection'] ); ?></h2><?php if ( null !== $afoideli_coll ) : ?><a class="link" href="<?php echo esc_url( afoideli_url( $afoideli_coll['path'] ) ); ?>"><?php echo esc_html( $afoideli_l['view_collection'] ); ?></a><?php endif; ?></div>
	<div class="catalog">
	<?php
	foreach ( $afoideli_m['related'] as $afoideli_piece ) {
		list( $afoideli_path, $afoideli_carried ) = afoideli_sanprod_carry( $afoideli_piece, $afoideli_m['picks'] );
		afoideli_sanware_print_product(
			array(
				'id'      => $afoideli_piece['id'],
				'path'    => $afoideli_path,
				'brand'   => $afoideli_piece['brand'],
				'name'    => $afoideli_piece['name'],
				'type'    => $afoideli_piece['type'],
				'picture' => $afoideli_piece['picture'],
				'contain' => $afoideli_piece['contain'],
				'picks'   => $afoideli_carried,
				'data'    => array(
					'item'  => (string) wp_json_encode( $afoideli_item( $afoideli_piece ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ),
					'takes' => (string) wp_json_encode( (object) $afoideli_piece['takes'] ),
					'parts' => (string) $afoideli_piece['parts'],
				),
			),
			$afoideli_l
		);
	}
	?>
	</div>
</section>
<?php endif; ?>
<?php echo afoideli_sanware_viewer( $afoideli_l ); ?>
</div>
<?php
// phpcs:enable
$afoideli_band = $afoideli_m['band'];
require get_template_directory() . '/views/enquiry-band.php';
?>
</main>
