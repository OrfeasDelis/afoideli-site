<?php
/**
 * The bathroom furniture category's mapping (the plugin's inc/listing/families/furniture-category.php, D-211): its own
 * records, the washbasins with a cabinet that are sanitary ware too, and nothing else of the sanitary category.
 */

$brand     = array( 'id' => 'fx', 'name' => 'Fx' );
$set       = array( 'id' => 'fx-uno', 'slug' => 'fx-uno', 'name' => 'Uno', 'brand' => 'fx', 'category' => 'furniture' );
$sani      = array( 'id' => 'fx-due', 'slug' => 'fx-due', 'name' => 'Due', 'brand' => 'fx', 'category' => 'sanitary' );
$furniture = array( 'id' => 'fx-uno-100', 'slug' => 'fx-uno-100', 'name' => 'Uno 100', 'brand' => 'fx', 'collection' => 'fx-uno', 'category' => 'furniture', 'type' => array( 'el' => 'Έπιπλο μπάνιου', 'en' => 'Bathroom furniture' ), 'finishes' => array( array( 'id' => 'oak', 'name' => 'Oak' ) ) );
$vanity    = array( 'id' => 'fx-due-90', 'slug' => 'fx-due-90', 'name' => 'Due 90', 'brand' => 'fx', 'collection' => 'fx-due', 'category' => 'sanitary', 'kind' => 'vanity' );
$wc        = array( 'id' => 'fx-due-wc', 'slug' => 'fx-due-wc', 'name' => 'Due WC', 'brand' => 'fx', 'collection' => 'fx-due', 'category' => 'sanitary', 'kind' => 'wc', 'mounting' => array( 'wall-hung' ) );

$definition = afoideli_listing_family( 'furniture-category' );
$context    = call_user_func( $definition['prepare'], new Afd_Test_Source( array( 'brand' => array( $brand ), 'collection' => array( $set, $sani ), 'product' => array( $furniture, $vanity, $wc ) ) ), 'furniture-category' );
$project    = static function ( string $kind, array $record ) use ( $definition, $context ) {
	return call_user_func( $definition['project'], $kind, $record, 'en', $context );
};

return array(
	'the mapping is valid, with three general types' => static function () use ( $definition ) {
		afd_same( array(), afoideli_listing_definition_problems( $definition ) );
		afd_same( array( 'set', 'cabinet', 'top' ), $definition['facets']['line']['values'] );
	},
	'a furniture piece has its type and its colour' => static function () use ( $project, $furniture ) {
		$row = $project( 'product', $furniture )['rows'][0];
		afd_same( 'set', $row['line'][0][0] );
		afd_same( 'wood', $row['finish'][0][0] );
	},
	'a washbasin with its cabinet is on this page as well, and a WC is not (D-113)' => static function () use ( $project, $vanity, $wc ) {
		afd_same( 'cabinet', $project( 'product', $vanity )['rows'][0]['line'][0][0] );
		afd_same( null, $project( 'product', $wc ) );
	},
	'the page lists the furniture collections only' => static function () use ( $project, $set, $sani ) {
		afd_same( 1, $project( 'collection', $set )['card']['counts']->{''} );
		afd_same( null, $project( 'collection', $sani ) );
	},
);
