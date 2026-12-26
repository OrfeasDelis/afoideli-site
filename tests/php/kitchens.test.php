<?php
/**
 * How a kitchen is named in public (the plugin's inc/kitchens.php, D-230): its model, its layout and its two finishes,
 * without the maker's number, in the search, on the boards and wherever a product's name is printed; and no other
 * product's name touched.
 */

require_once AFOIDELI_CORE_DIR . '/inc/search/text.php';
require_once AFOIDELI_CORE_DIR . '/inc/search/entries.php';
require_once AFOIDELI_CORE_DIR . '/inc/moodboards/derive.php';

$kitchen = array(
	'id'         => 'fx-kit-arco-3-1',
	'slug'       => 'fx-kit-arco-3-1',
	'name'       => 'Arco 3.1',
	'brand'      => 'fx-kit',
	'category'   => 'kitchens',
	'collection' => 'fx-kit-arco',
	'type'       => array( 'el' => 'Γωνιακή σύνθεση', 'en' => 'Corner composition' ),
	'cardFacts'  => array( 'Arco 3.1' ),
	'finishes'   => array( array( 'id' => 'dust', 'name' => 'Dust', 'swatch' => '/media/fx/dust.webp', 'status' => 'documented' ) ),
	'kitchen'    => array( 'palette' => array( 'Dust', 'Pietra' ) ),
);
$parent  = array( 'id' => 'fx-kit-arco', 'slug' => 'fx-kit-arco', 'name' => 'Arco', 'category' => 'kitchens', 'brand' => 'fx-kit' );
$tap     = array( 'id' => 'fx-tap-21', 'slug' => 'fx-tap-21', 'name' => 'Milano 21.1', 'category' => 'taps', 'type' => array( 'el' => 'Μπαταρία', 'en' => 'Mixer' ) );

return array(
	'a kitchen: the model, the layout and the two finishes' => static function () use ( $kitchen, $parent ) {
		afd_same( 'Arco · Γωνιακή · Dust · Pietra', afoideli_public_product_name( $kitchen, $parent, 'el' ) );
		afd_same( 'Arco · Corner · Dust · Pietra', afoideli_public_product_name( $kitchen, $parent, 'en' ) );
	},
	'without its collection the number alone is taken off' => static function () use ( $kitchen ) {
		afd_same( 'Arco · Corner · Dust · Pietra', afoideli_public_product_name( $kitchen, null, 'en' ) );
		afd_same( 'Arco 2 Due', afoideli_kitchen_model( array( 'name' => 'Arco 2 Due' ), '', 'en' ) );
	},
	'a category it takes from its collection counts as its own' => static function () use ( $kitchen, $parent ) {
		unset( $kitchen['category'] );
		afd_same( 'Arco · Corner · Dust · Pietra', afoideli_public_product_name( $kitchen, $parent, 'en' ) );
	},
	'a kitchen that says neither layout nor finishes keeps its caption, or its model alone' => static function () use ( $parent ) {
		afd_same( 'Arco · Σύνθεση', afoideli_public_product_name( array( 'name' => 'Arco 9', 'category' => 'kitchens', 'type' => array( 'el' => 'Σύνθεση', 'en' => 'Composition' ) ), $parent, 'el' ) );
		afd_same( 'Arco', afoideli_public_product_name( array( 'name' => 'Arco 9', 'category' => 'kitchens' ), $parent, 'el' ) );
	},
	'any other product keeps its name, number and all' => static function () use ( $tap ) {
		afd_same( 'Milano 21.1', afoideli_public_product_name( $tap, array( 'name' => 'Milano', 'category' => 'taps' ), 'el' ) );
	},
	'the search shows and finds a kitchen by them' => static function () use ( $kitchen ) {
		$context = array( 'brands' => array( 'fx-kit' => array( 'name' => 'Fixture' ) ), 'collections' => array( 'fx-kit-arco' => array( 'name' => 'Arco', 'category' => 'kitchens' ) ), 'categories' => array() );
		$entry   = afoideli_search_entry( 'product', $kitchen, 'el', $context );
		afd_same( array( 'Arco', 'Fixture · Γωνιακή · Dust · Pietra', array() ), array( $entry['name'], $entry['meta'], $entry['card']['facts'] ) );
		afd_true( ! str_contains( json_encode( $entry, JSON_UNESCAPED_UNICODE ), '3.1' ), 'no number in the entry' );
	},
	'a board names a kitchen\'s finish by them' => static function () use ( $kitchen, $parent ) {
		$found = json_encode( afoideli_moodboards_derive( $parent, array( 'id' => 'fx-kit', 'name' => 'Fixture' ), array( 'fx-kit-arco-3-1' => $kitchen ), 'en', array() ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
		afd_true( ! str_contains( $found, 'Arco 3.1' ), 'no number on the board' );
	},
);
