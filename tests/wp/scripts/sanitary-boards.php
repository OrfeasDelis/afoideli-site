<?php
/**
 * Every selection a sanitary product's page can make, read by the page and by the board (D-126, D-164): the page's
 * verdict from its own model (afoideli_sanprod_model(), what its script saves: the piece whole, or some of its parts),
 * the board's from the selection route's function and from the index's stored choice (the picker's, and what a later
 * visit reads). Prints one JSON line: how many selections were read, how many the
 * board could not place (no picture of a finish), and each disagreement.
 *
 * Run by tests/wp/suites/moodboards.mjs: wp eval-file tests/wp/scripts/sanitary-boards.php
 */

$report = array(
	'products'   => 0,
	'selections' => 0,
	'unplaced'   => 0,
	'disagree'   => array(),
);
$ids    = get_posts(
	array(
		'post_type'   => 'afd_product',
		'post_status' => 'publish',
		'numberposts' => -1,
		'fields'      => 'ids',
		'lang'        => '',
	)
);
$seen = array();
foreach ( $ids as $post ) {
	$uid  = (string) get_post_meta( $post, '_afd_uid', true );
	$lang = (string) get_post_meta( $post, '_afd_lang', true );
	$record = '' === $uid ? null : afoideli_record( 'product', $uid );
	if ( ! is_array( $record ) || ! afoideli_sanprod_is_family( $record ) || isset( $seen[ $uid . $lang ] ) ) {
		continue;
	}
	$seen[ $uid . $lang ] = true;
	$hit = afoideli_sanprod_find( (string) $record['slug'] );
	if ( null === $hit || ! in_array( $lang, $hit['langs'], true ) ) {
		continue;
	}
	++$report['products'];
	$base     = afoideli_sanprod_model( $hit, $lang, array() );
	$palettes = $base['palettes'];
	if ( array() === $palettes ) {
		continue;
	}
	$firsts = array();
	$all    = array();
	foreach ( $palettes as $palette ) {
		foreach ( $palette['groups'] as $group ) {
			foreach ( $group['entries'] as $finish ) {
				$all[] = array( $palette['key'], $finish['id'] );
				if ( ! isset( $firsts[ $palette['key'] ] ) ) {
					$firsts[ $palette['key'] ] = $finish['id'];
				}
			}
		}
	}
	// Each finish alone (some parts, where there are several), and each finish with the first of every other part.
	$selections = array();
	foreach ( $all as list( $key, $id ) ) {
		$selections[] = array( $key => $id );
		if ( count( $palettes ) > 1 ) {
			$whole = array();
			foreach ( $palettes as $palette ) {
				$whole[ $palette['key'] ] = $palette['key'] === $key ? $id : $firsts[ $palette['key'] ];
			}
			$selections[] = $whole;
		}
	}
	foreach ( $selections as $chosen ) {
		++$report['selections'];
		$partial = count( $chosen ) < count( $palettes );
		$asked   = array_map( static fn( $id ) => array( $id ), $chosen );
		if ( $partial ) {
			$asked['sel'] = array( 'part' );
		}
		// The page: what its model chooses, and what its script saves (assets/js/sanitary-product.js, syncSave()).
		$model  = afoideli_sanprod_model( $hit, $lang, $asked );
		$picked = array();
		foreach ( $model['palettes'] as $palette ) {
			if ( isset( $model['chosen'][ $palette['part'] ] ) ) {
				$picked[ $palette['key'] ] = $model['chosen'][ $palette['part'] ];
			}
		}
		$page_whole = count( $picked ) === count( $model['palettes'] );
		$save       = $uid;
		foreach ( $picked as $key => $id ) {
			$save .= '-' . ( $page_whole ? '' : 'part-' . $key . '-' ) . $id;
		}
		$href  = $model['path'] . ( '' === $model['selection_query'] ? '' : '?' . $model['selection_query'] );
		$query = '?' . $model['selection_query'];
		// The board.
		$board = afoideli_moodboards_selection( $lang, $uid, '', $query );
		if ( ! $board['found'] ) {
			++$report['unplaced'];
			continue;
		}
		$parts = count( $model['palettes'] ) > 1;
		if ( ! $page_whole ) {
			$ok = ! $board['exact'] && $board['parts'] && null === $board['combo'];
		} elseif ( $parts ) {
			$ok = $board['exact'] && $board['parts'] && is_array( $board['combo'] ) && $board['combo']['save'] === $save && $board['combo']['href'] === $href && count( $board['choices'] ) === count( $picked );
		} else {
			$ref = $board['choices'][0]['ref'] ?? null;
			$ok  = $board['exact'] && ! $board['parts'] && is_array( $ref ) && $ref['save'] === $save && $ref['href'] === $href;
			if ( $ok ) {
				// A later visit reads the placed choice again, as exact.
				$again  = afoideli_moodboards_resolve( $lang, $uid, (string) reset( $picked ) );
				$stored = afoideli_moodboards_stored_choice( afoideli_moodboards_build( $lang ), $lang, (string) $record['collection'], $uid, (string) reset( $picked ) );
				$ok     = null !== $again && true === $again['choice']['exact'] && $again['choice']['ref']['save'] === $save
					&& ( null === $stored || ( true === $stored['exact'] && $stored['ref']['save'] === $save && $stored['ref']['href'] === $href ) );
			}
		}
		if ( ! $ok ) {
			$report['disagree'][] = array(
				'lang'  => $lang,
				'href'  => $href,
				'page'  => $page_whole ? 'whole' : 'some parts',
				'board' => $board['exact'] ? 'exact' : ( $board['parts'] ? 'parts' : 'reference' ),
			);
		}
	}
}
echo wp_json_encode( $report ), "\n";
