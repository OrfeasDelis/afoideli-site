<?php
/**
 * The kitchens' listing mapping (the plugin's inc/listing/families/kitchen-collection.php) on small records: a variation's
 * card without the maker's number, the layout as the one filter, the order of a page, a model's card with its paragraph,
 * its close-up and its layouts, and what is not published in a language (D-196, D-230).
 */

$image   = static fn( string $name ): array => array( 'src' => '/media/fx/' . $name . '.webp', 'width' => 1200, 'height' => 800, 'alt' => array( 'el' => 'Κουζίνα', 'en' => 'Kitchen' ), 'rights' => 'cleared' );
$maker   = array( 'id' => 'fx-kit', 'slug' => 'fx-kit', 'name' => 'Fixture' );
$kitchen = array(
	'id'          => 'fx-kit-arco',
	'slug'        => 'fx-kit-arco',
	'name'        => 'Arco',
	'brand'       => 'fx-kit',
	'category'    => 'kitchens',
	'summary'     => array( 'el' => 'Σύντομο', 'en' => 'Short' ),
	'media'       => array( 'card' => $image( 'card' ) ),
	'doorDetails' => array(
		array( 'id' => 'glass', 'name' => array( 'el' => 'Γυαλί μεγάλο', 'en' => 'Long glass' ), 'label' => array( 'el' => 'Γυαλί', 'en' => 'Glass' ), 'colours' => array( 'c' ), 'image' => $image( 'glass' ) ),
		array( 'id' => 'oak', 'name' => array( 'el' => 'Oak', 'en' => 'Oak' ), 'colours' => array( 'c' ) ),
	),
	'kitchen'     => array( 'lead' => array( 'el' => 'Παράγραφος', 'en' => 'Paragraph' ), 'intro' => array( 'el' => 'Εισαγωγή', 'en' => 'Introduction' ), 'image' => $image( 'room' ), 'detail' => 'glass' ),
);
$bare    = array( 'id' => 'fx-kit-bare', 'slug' => 'fx-kit-bare', 'name' => 'Bare', 'brand' => 'fx-kit', 'category' => 'kitchens', 'summary' => array( 'el' => 'Σύντομο', 'en' => 'Short' ), 'media' => array( 'card' => array( 'src' => null ) ) );
$tiles   = array( 'id' => 'fx-kit-tile', 'slug' => 'fx-kit-tile', 'name' => 'Tile', 'brand' => 'fx-kit', 'category' => 'tiles' );
$compose = static function ( string $id, string $name, string $type_en, array $extra = array() ) use ( $image ): array {
	return array_merge(
		array(
			'id'         => $id,
			'slug'       => $id,
			'name'       => $name,
			'brand'      => 'fx-kit',
			'collection' => 'fx-kit-arco',
			'category'   => 'kitchens',
			'type'       => array( 'el' => 'Σύνθεση', 'en' => $type_en ),
			'media'      => array( 'card' => $image( $id ) ),
		),
		$extra
	);
};
$one     = $compose( 'fx-kit-arco-1', 'Arco 1', 'Composition with island', array( 'kitchen' => array( 'palette' => array( 'Oak', 'Marble' ), 'portrait' => $image( 'up' ) ) ) );
$two     = $compose( 'fx-kit-arco-2', 'Arco 2', 'Linear composition' );
$three   = $compose( 'fx-kit-arco-3', 'Arco 3', 'Corner composition' );
$three1  = $compose( 'fx-kit-arco-3-1', 'Arco 3.1', 'Corner composition' );
$ten     = $compose( 'fx-kit-arco-10', 'Arco 10', 'U-shaped composition' );
$plain   = $compose( 'fx-kit-arco-9', 'Arco 9', 'Composition' );
$tile    = array_merge( $compose( 'fx-kit-tile-1', 'Tile 1', 'Composition with island' ), array( 'collection' => 'fx-kit-tile', 'category' => 'tiles' ) );

$definition = afoideli_listing_family( 'kitchen-collection' );
$context    = static function ( array $unpublished = array() ) use ( $definition, $maker, $kitchen, $bare, $tiles, $one, $two, $three, $three1, $ten, $plain, $tile ) {
	return call_user_func( $definition['prepare'], new Afd_Test_Source( array( 'brand' => array( $maker ), 'collection' => array( $kitchen, $bare, $tiles ), 'product' => array( $one, $two, $three, $three1, $ten, $plain, $tile ) ), $unpublished ), 'kitchen-collection' );
};
$project    = static fn( string $kind, array $record, string $lang, array $unpublished = array() ) => call_user_func( $definition['project'], $kind, $record, $lang, $context( $unpublished ) );

return array(
	'the mapping is valid, with the layout as its one filter' => static function () use ( $definition ) {
		afd_same( array(), afoideli_listing_definition_problems( $definition ) );
		afd_same( 'collection', $definition['page_type'] );
		afd_same( array( 'layout' ), array_keys( $definition['facets'] ) );
	},
	'a variation is its model, its layout and its two finishes; the maker\'s number is not on its card' => static function () use ( $project, $one, $plain ) {
		$card = $project( 'product', $one, 'el' )['card'];
		afd_same( array( 'Arco', 'Fixture', 'Με νησίδα · Oak · Marble', 'island', 'Με νησίδα' ), array( $card['model'], $card['maker'], $card['setting'], $card['layout'], $card['type'] ) );
		afd_same( '/media/fx/up.webp', $card['portrait']['src'] );
		afd_true( ! str_contains( json_encode( $card, JSON_UNESCAPED_UNICODE ), 'Arco 1' ), 'the number stays out' );
		afd_same( 'Island · Oak · Marble', $project( 'product', $one, 'en' )['card']['setting'] );
		$bare = $project( 'product', $plain, 'el' );
		afd_same( array( '', 'Σύνθεση', 'Σύνθεση', array() ), array( $bare['card']['layout'], $bare['card']['type'], $bare['card']['setting'], $bare['rows'] ) );
	},
	'a variation is filtered by the layout its record gives' => static function () use ( $project, $three ) {
		afd_same( array( array( 'layout' => array( array( 'corner', 'Γωνιακή' ) ) ) ), $project( 'product', $three, 'el' )['rows'] );
	},
	'a card is on its own model\'s page, and only where the model is published in the language' => static function () use ( $project, $one, $tile, $tiles, $kitchen ) {
		afd_same( array( 'fx-kit-arco' ), $project( 'product', $one, 'en' )['subs'] );
		afd_same( null, $project( 'product', $tile, 'el' ) );
		afd_same( null, $project( 'collection', $tiles, 'el' ) );
		afd_same( null, $project( 'product', $one, 'en', array( 'collection:fx-kit-arco:en' ) ) );
		afd_same( null, $project( 'collection', $kitchen, 'en', array( 'collection:fx-kit-arco:en' ) ) );
	},
	'a model has its paragraph, its room, the short name of its close-up and how many of each layout' => static function () use ( $project, $kitchen, $bare ) {
		$card = $project( 'collection', $kitchen, 'el' )['card'];
		afd_same( array( 'Arco', 'Fixture', 'Παράγραφος', '/media/fx/room.webp', 'Γυαλί' ), array( $card['name'], $card['brand']['name'], $card['lead'], $card['picture']['src'], $card['detail']['name'] ) );
		afd_same( array( 'island' => 1, 'linear' => 1, 'corner' => 2, 'u' => 1, '' => 1 ), $card['layouts'] );
		afd_same( 1, ( (array) $project( 'collection', $kitchen, 'el', array( 'product:fx-kit-arco-3-1:el' ) )['card']['layouts'] )['corner'] );
		$little = $project( 'collection', $bare, 'el' )['card'];
		afd_same( array( 'Σύντομο', null, null ), array( $little['lead'], $little['picture'], $little['detail'] ) );
	},
	'the order: the model, then the maker\'s name as numbers read' => static function () use ( $definition, $project, $one, $two, $three, $three1, $ten, $plain ) {
		$members = array();
		foreach ( array( $ten, $plain, $three1, $three, $two, $one ) as $record ) {
			$members['product'][ $record['id'] ] = $project( 'product', $record, 'el' )['sort'];
		}
		afd_same(
			array( 'fx-kit-arco-1', 'fx-kit-arco-2', 'fx-kit-arco-3', 'fx-kit-arco-3-1', 'fx-kit-arco-9', 'fx-kit-arco-10' ),
			call_user_func( $definition['rank'], $members, 'el' )['product']
		);
	},
);
