<?php
/**
 * The photograph that opens a sanitary category or collection (afoideli_sanware_opener() in inc/sanitary-shared.php).
 *
 * A category's photographs are printed without an address to load (`data-src`): the few lines of script after them draw
 * the visit's collections and load the first at high priority, before the rest of the page is read. A visit is kept in
 * its history entry, so Back shows the same photograph; a fresh one does not begin where the last began. A visit that
 * arrives with a filter in its address (`#view=…&finish=…`) draws from the collections that hold it, by each slide's
 * `holds`, where one does. Without script the first collection's photograph and link stand alone.
 *
 * Expects $afoideli_sw_slides, $afoideli_sw_title, $afoideli_sw_l, $afoideli_sw_credit.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

$afoideli_sw_series = '' !== $afoideli_sw_credit;
$afoideli_sw_image  = static function ( $slide, $mode ) {
	$srcset = afoideli_family_srcset( $slide['url'], (int) $slide['width'] );
	$held   = 'held' === $mode ? 'data-' : '';
	return '<img ' . $held . 'src="' . esc_url( $slide['url'] ) . '"' . ( '' !== (string) $srcset ? ' ' . $held . 'srcset="' . esc_attr( $srcset ) . '" sizes="100vw"' : '' )
		. ' alt="' . esc_attr( $slide['alt'] ) . '"' . ( $slide['width'] > 0 && $slide['height'] > 0 ? ' width="' . (int) $slide['width'] . '" height="' . (int) $slide['height'] . '"' : '' )
		. ( 'first' === $mode ? ' fetchpriority="high" loading="eager"' : '' ) . ' decoding="async"'
		. ( '' !== (string) ( $slide['position'] ?? '' ) ? ' style="object-position:' . esc_attr( $slide['position'] ) . '"' : '' ) . '>';
};
$afoideli_sw_link   = static function ( $slide, $mode, $hidden ) use ( $afoideli_sw_image ) {
	return '<a class="slide" href="' . esc_url( afoideli_url( $slide['path'] ) ) . '" data-hero="' . esc_attr( $slide['id'] ) . '"' . ( ! empty( $slide['holds'] ) && $hidden ? ' data-holds="' . esc_attr( wp_json_encode( $slide['holds'] ) ) . '"' : '' ) . ( $hidden ? ' hidden' : '' ) . '>' . $afoideli_sw_image( $slide, $mode )
		. '<span class="credit' . ( mb_strlen( $slide['name'] . $slide['brand'] ) > 24 ? ' long' : '' ) . '"><span>' . esc_html( $slide['name'] ) . '</span><i></i>' . esc_html( $slide['brand'] ) . '</span></a>';
};
$afoideli_sw_total  = $afoideli_sw_series ? count( $afoideli_sw_slides ) : min( AFOIDELI_SANWARE_OPENER, count( $afoideli_sw_slides ) );
$afoideli_sw_two    = static fn( $n ) => str_pad( (string) $n, 2, '0', STR_PAD_LEFT );
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped where each part is made.
?>
<section class="feature<?php echo $afoideli_sw_series ? ' series' : ''; ?>" aria-label="<?php echo esc_attr( $afoideli_sw_l[ $afoideli_sw_series ? 'photos' : 'featured' ] ); ?>" data-failed="<?php echo esc_attr( $afoideli_sw_l['photo_fail'] ); ?>">
	<h1><?php echo esc_html( $afoideli_sw_title ); ?></h1>
<?php if ( $afoideli_sw_series ) : ?>
	<?php foreach ( $afoideli_sw_slides as $afoideli_sw_at => $afoideli_sw_slide ) : ?>
	<button type="button" class="slide" data-hero="<?php echo (int) $afoideli_sw_at; ?>" data-label="<?php echo esc_attr( $afoideli_sw_slide['caption'] ?? '' ); ?>" aria-label="<?php echo esc_attr( $afoideli_sw_l['enlarge'] . ': ' . $afoideli_sw_slide['alt'] ); ?>"<?php echo 0 === $afoideli_sw_at ? '' : ' hidden'; ?>><?php echo $afoideli_sw_image( $afoideli_sw_slide, 0 === $afoideli_sw_at ? 'first' : 'held' ); ?><span class="zoom"><?php echo afoideli_sanware_icon( 'expand' ); ?></span></button>
	<?php endforeach; ?>
	<p class="series-credit"><?php echo $afoideli_sw_credit; ?></p>
<?php else : ?>
	<noscript><?php echo $afoideli_sw_link( $afoideli_sw_slides[0], 'first', false ); ?></noscript>
	<?php foreach ( $afoideli_sw_slides as $afoideli_sw_slide ) : ?>
	<?php echo $afoideli_sw_link( $afoideli_sw_slide, 'held', true ); ?>
	<?php endforeach; ?>
<?php endif; ?>
<?php if ( $afoideli_sw_total > 1 ) : ?>
	<div class="slider-controls"><span class="index">01</span><span class="track"><i style="width:<?php echo esc_attr( (string) round( 100 / $afoideli_sw_total, 3 ) ); ?>%"></i></span><span class="of"><?php echo esc_html( $afoideli_sw_two( $afoideli_sw_total ) ); ?></span><?php echo afoideli_sanware_steppers( $afoideli_sw_l ); ?></div>
	<p class="sr" role="status"></p>
<?php endif; ?>
<?php if ( ! $afoideli_sw_series ) : ?>
	<script>
	(function (f) {
		var all = [].slice.call(f.querySelectorAll('a.slide')), ids = all.map(function (a) { return a.dataset.hero; });
		var asked = new URLSearchParams(location.hash.indexOf('#view=') ? '' : location.hash.slice(1));
		var wants = function (group, id) { var list = (asked.get(group) || '').split(',').filter(Boolean); return !list.length || list.indexOf(String(id)) > -1; };
		var pool = all.filter(function (a) {
			var holds = a.dataset.holds && JSON.parse(a.dataset.holds);
			return !holds || wants('maker', holds.maker) && wants('set', holds.set) && Object.keys(holds.line).some(function (line) {
				return wants('line', line) && (wants('finish', '') || holds.line[line].some(function (id) { return wants('finish', id); }));
			});
		}).map(function (a) { return a.dataset.hero; });
		if (!pool.length) pool = ids;
		var most = <?php echo (int) AFOIDELI_SANWARE_OPENER; ?>, max = Math.min(most, pool.length), key = 'afd:sanitary-opener', last = null, visit = null;
		try { last = localStorage.getItem(key); } catch (e) {}
		try {
			var nav = performance.getEntriesByType('navigation')[0], old = history.state && history.state.afdRooms;
			if (nav && nav.type === 'back_forward' && old && old.path === location.pathname && old.ids.length && old.ids.length <= most && old.ids.every(function (id) { return ids.indexOf(id) > -1; })) visit = { path: old.path, ids: old.ids, at: Math.min(Math.max(old.at | 0, 0), old.ids.length - 1) };
		} catch (e) {}
		if (!visit) {
			var rest = pool.slice(), pick = [];
			while (pick.length < max) {
				var from = !pick.length && rest.length > 1 ? rest.filter(function (id) { return id !== last; }) : rest;
				var id = from[Math.floor(Math.random() * from.length)];
				pick.push(id); rest.splice(rest.indexOf(id), 1);
			}
			visit = { path: location.pathname, ids: pick, at: 0 };
			try { localStorage.setItem(key, pick[0]); } catch (e) {}
		}
		var bar = f.querySelector('.slider-controls');
		if (bar && visit.ids.length < 2) bar.remove();
		else if (bar) {
			bar.querySelector('.of').textContent = ('0' + visit.ids.length).slice(-2);
			bar.querySelector('.track i').style.width = 100 / visit.ids.length + '%';
		}
		var first = all[ids.indexOf(visit.ids[visit.at])], img = first.querySelector('img');
		img.setAttribute('fetchpriority', 'high');
		if (img.dataset.srcset) img.srcset = img.dataset.srcset;
		img.src = img.dataset.src;
		first.hidden = false;
		all.forEach(function (a) { if (visit.ids.indexOf(a.dataset.hero) < 0) a.remove(); });
		f.afdVisit = visit;
	})(document.currentScript.parentElement);
	</script>
<?php endif; ?>
</section>
<?php // phpcs:enable ?>
