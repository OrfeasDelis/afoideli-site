<?php
/**
 * The kitchen collection page's mapping (the plugin's inc/listing/families/kitchen-collection.php) on small records:
 * the layout read from the maker's caption, the doors and the worktop as their key facts print them, the rest of the
 * legend for the disclosure, the colours a composition's doors name, the order of a page, and a composition of a
 * collection not published in a language (D-196, D-197).
 */

$kitchen = array( 'id' => 'fx-kit-arco', 'slug' => 'fx-kit-arco', 'name' => 'Arco', 'brand' => 'fx-kit', 'category' => 'kitchens' );
$tiles   = array( 'id' => 'fx-kit-tile', 'slug' => 'fx-kit-tile', 'name' => 'Tile', 'brand' => 'fx-kit', 'category' => 'tiles' );
$compose = static function ( string $id, string $name, string $type_en, array $extra = array() ): array {
	return array_merge(
		array(
			'id'         => $id,
			'slug'       => $id,
			'name'       => $name,
			'collection' => 'fx-kit-arco',
			'category'   => 'kitchens',
			'type'       => array( 'el' => 'Σύνθεση', 'en' => $type_en ),
			'media'      => array( 'card' => array( 'src' => '/media/fx/' . $id . '.webp', 'width' => 1200, 'height' => 800, 'alt' => array( 'el' => 'Κουζίνα', 'en' => 'Kitchen' ) ) ),
		),
		$extra
	);
};
$one   = $compose(
	'fx-kit-arco-1',
	'Arco 1',
	'Composition with island',
	array(
		'doors'    => array( 'oak', 'oak-glass' ),
		'keyFacts' => array(
			array( 'label' => array( 'el' => 'Υλικό πορτών', 'en' => 'Door material' ), 'value' => array( 'el' => 'Πόρτα: Oak', 'en' => 'DOOR: Oak' ) ),
			array( 'label' => array( 'el' => 'Σκελετός', 'en' => 'Carcass' ), 'value' => 'Grey SCAV 1' ),
			array( 'label' => array( 'el' => 'Πάγκος εργασίας', 'en' => 'Worktop' ), 'value' => array( 'el' => 'Πάχος 2 cm', 'en' => '2 cm thick' ) ),
			array( 'label' => array( 'el' => 'Κενό', 'en' => 'Empty' ), 'value' => null ),
		),
		'features' => array( array( 'el' => 'Οβάλ πάγκος πρωινού: πάχος 4 cm', 'en' => 'OVAL BREAKFAST BENCH: 4 cm thick' ) ),
	)
);
$two   = $compose( 'fx-kit-arco-2', 'Arco 2', 'Linear composition' );
$four  = $compose( 'fx-kit-arco-4', 'Arco 4', 'Linear composition' );
$four1 = $compose( 'fx-kit-arco-4-1', 'Arco 4.1', 'Linear composition' );
$u     = $compose( 'fx-kit-arco-7', 'Arco 7', 'U-shaped composition' );
$plain = $compose( 'fx-kit-arco-9', 'Arco 9', 'Composition' );
$tile  = array_merge( $compose( 'fx-kit-tile-1', 'Tile 1', 'Composition with island' ), array( 'collection' => 'fx-kit-tile', 'category' => 'tiles' ) );

$definition = afoideli_listing_family( 'kitchen-collection' );
$context    = static function ( array $unpublished = array() ) use ( $definition, $kitchen, $tiles ) {
	return call_user_func( $definition['prepare'], new Afd_Test_Source( array( 'collection' => array( $kitchen, $tiles ) ), $unpublished ), 'kitchen-collection' );
};

return array(
	'the mapping is valid, a collection page with no filter group' => static function () use ( $definition ) {
		afd_same( array(), afoideli_listing_definition_problems( $definition ) );
		afd_same( 'collection', $definition['page_type'] );
		afd_same( array(), $definition['facets'] );
	},
	'the layout is read from the maker\'s caption; none of the four is ""' => static function () use ( $one, $two, $u, $plain ) {
		afd_same( 'island', afoideli_lkit_layout( $one ) );
		afd_same( 'linear', afoideli_lkit_layout( $two ) );
		afd_same( 'u', afoideli_lkit_layout( $u ) );
		afd_same( 'corner', afoideli_lkit_layout( array( 'type' => array( 'el' => 'Γωνιακή', 'en' => 'Corner composition' ) ) ) );
		afd_same( '', afoideli_lkit_layout( $plain ) );
	},
	'the doors and the worktop as printed; the rest of the legend in the disclosure; a fact with no value left out' => static function () use ( $definition, $context, $one ) {
		$card = call_user_func( $definition['project'], 'product', $one, 'el', $context() )['card'];
		afd_same( 'Πόρτα: Oak', $card['doors'] );
		afd_same( 'Πάχος 2 cm', $card['top'] );
		afd_same( array( array( 'Σκελετός', 'Grey SCAV 1' ), array( 'Οβάλ πάγκος πρωινού', 'πάχος 4 cm' ) ), $card['rows'] );
		$en = call_user_func( $definition['project'], 'product', $one, 'en', $context() )['card'];
		afd_same( array( 'Oval breakfast bench', '4 cm thick' ), $en['rows'][1] );
		afd_same( array( 'oak', 'oak-glass' ), $card['colours'] );
		afd_same( 'island', $card['layout'] );
	},
	'a card is on its collection\'s page only, and only where the collection is published in the language' => static function () use ( $definition, $context, $one, $tile ) {
		$projected = call_user_func( $definition['project'], 'product', $one, 'en', $context() );
		afd_same( array( 'fx-kit-arco' ), $projected['subs'] );
		afd_same( null, call_user_func( $definition['project'], 'product', $tile, 'el', $context() ) );
		afd_same( null, call_user_func( $definition['project'], 'product', $one, 'en', $context( array( 'collection:fx-kit-arco:en' ) ) ) );
		afd_same( null, call_user_func( $definition['project'], 'collection', $one, 'el', $context() ) );
	},
	'the order: layout, then the name as numbers read' => static function () use ( $definition, $context, $one, $two, $four, $four1, $u, $plain ) {
		$members = array();
		foreach ( array( $plain, $u, $four1, $four, $two, $one ) as $record ) {
			$members['product'][ $record['id'] ] = call_user_func( $definition['project'], 'product', $record, 'el', $context() )['sort'];
		}
		afd_same(
			array( 'fx-kit-arco-1', 'fx-kit-arco-2', 'fx-kit-arco-4', 'fx-kit-arco-4-1', 'fx-kit-arco-7', 'fx-kit-arco-9' ),
			call_user_func( $definition['rank'], $members, 'el' )['product']
		);
	},
);
