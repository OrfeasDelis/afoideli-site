<?php
// wp eval-file scripts/perf/explain.php: the query plans of the listing queries of the tiles category (docs/perf/), on
// the site it is run on. It reads; it changes nothing.
global $wpdb; $d = afoideli_listing_family( 'tile-category' ); $l = afoideli_listing_list( 'tile-category', 'el', '' ); $t = afoideli_listing_tables();
$c = afoideli_listing_choices( $d, $l, 'colour', array(), '', '', 0, 5 )['choices']; $m = afoideli_listing_choices( $d, $l, 'maker' )['choices']; $z = afoideli_listing_choices( $d, $l, 'size', array(), '', '', 0, 3 )['choices'];
$f = array( 'maker' => array( $m[1]['id'] ), 'colour' => array( $c[0]['id'], $c[1]['id'] ), 'size' => array( $z[0]['id'] ) );
$show = function ( $name, $sql ) use ( $wpdb ) { echo "\n-- {$name}\n"; foreach ( $wpdb->get_results( 'EXPLAIN ' . $sql ) as $r ) { echo sprintf( "%-8s %-7s key=%-8s ref=%-28s rows=%-5s %s\n", $r->table, $r->type, $r->key, $r->ref, $r->rows, $r->Extra ); } };
$show( 'a plain slice: 24 products from position 240', $wpdb->prepare( "SELECT item_id FROM {$t['scope']} WHERE list_id = %d AND kind = %s AND pos >= %d ORDER BY pos LIMIT %d", $l['id'], 'product', 240, 24 ) );
list( $from, $v ) = afoideli_listing_from( $d, $l, $f, '' );
$show( 'totals of a selection of three groups', $wpdb->prepare( "SELECT s.kind, COUNT(DISTINCT s.item_id) AS n {$from} GROUP BY s.kind", $v ) );
$v2 = array_merge( $v, array( 'product', 24, 0 ) );
$show( 'a slice of that selection', $wpdb->prepare( "SELECT s.item_id {$from} AND s.kind = %s GROUP BY s.pos, s.item_id ORDER BY s.pos LIMIT %d OFFSET %d", $v2 ) );
list( $from, $v ) = afoideli_listing_from( $d, $l, $f, '', 'surface' );
$show( 'what the surface group still offers under it', $wpdb->prepare( "SELECT w.choice, COUNT(DISTINCT w.sample), MIN(w.sample), COUNT(DISTINCT s.item_id) {$from} GROUP BY w.choice", $v ) );
list( $from, $v ) = afoideli_listing_from( $d, $l, array(), 'mattone' );
$show( 'a typed name', $wpdb->prepare( "SELECT s.kind, COUNT(DISTINCT s.item_id) AS n {$from} GROUP BY s.kind", $v ) );
$show( 'the cards of a slice', "SELECT id, card FROM {$t['items']} WHERE id IN (1,2,3,4,5,6,7,8,9,10,11,12)" );
$show( 'a page of a group\'s choices', $wpdb->prepare( "SELECT choice, label, sample, n FROM {$t['choices']} WHERE list_id = %d AND facet = %d ORDER BY ord LIMIT 200 OFFSET 0", $l['id'], 2 ) );
