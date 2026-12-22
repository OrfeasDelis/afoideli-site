<?php
/**
 * The Moodboards import rule (the plugin's inc/moodboards/derive.php, D-140), with no WordPress: what one collection's
 * entry holds, which choices are exact configurations, and the comparison every build makes between the collections
 * shown under a brand and the index's ids. On made-up records only.
 */

require_once AFOIDELI_CORE_DIR . '/inc/search/text.php';
require_once AFOIDELI_CORE_DIR . '/inc/moodboards/derive.php';

$afd_mb_img = static function ( string $src, string $alt = 'x' ): array {
	return array(
		'src'    => $src,
		'width'  => 800,
		'height' => 800,
		'alt'    => array(
			'el' => $alt,
			'en' => $alt,
		),
		'rights' => 'cleared',
	);
};
$afd_mb_brand = static function ( string $id, string $name ): array {
	return array(
		'id'     => $id,
		'name'   => $name,
		'status' => 'review',
	);
};
$afd_mb_collection = static function ( string $id, string $brand, string $name, string $category, array $colours = array(), ?string $card = '/media/c.webp' ) use ( $afd_mb_img ): array {
	return array(
		'id'       => $id,
		'slug'     => $id,
		'status'   => 'review',
		'name'     => $name,
		'brand'    => $brand,
		'category' => $category,
		'sub'      => 'tiles' === $category ? 'stone' : null,
		'colours'  => $colours,
		'media'    => array( 'card' => null === $card ? array( 'src' => null, 'width' => null, 'height' => null, 'alt' => array( 'el' => '', 'en' => '' ), 'rights' => 'none' ) : $afd_mb_img( $card ) ),
		'sources'  => array( array( 'url' => 'https://maker.example/' . $id ) ),
	);
};
$afd_mb_colour = static function ( string $id, ?string $swatch ): array {
	return array(
		'id'     => $id,
		'name'   => ucfirst( $id ),
		'swatch' => $swatch,
		'status' => 'documented',
	);
};
$afd_mb_labels = array(
	'tiles'       => array( 'el' => 'Πλακάκια', 'en' => 'Tiles' ),
	'tiles/stone' => array( 'el' => 'Όψη πέτρας', 'en' => 'Stone look' ),
	'taps'        => array( 'el' => 'Μπαταρίες', 'en' => 'Taps' ),
	'furniture'   => array( 'el' => 'Έπιπλα', 'en' => 'Furniture' ),
);
$afd_mb_ids = static function ( array $derived ): array {
	return array_map( static fn( $choice ) => $choice['id'], $derived['choices'] );
};

return array(
	'a new collection gets its entry, its id the record id, with its brand, categories and look' => static function () use ( $afd_mb_brand, $afd_mb_collection, $afd_mb_colour, $afd_mb_labels ) {
		$d = afoideli_moodboards_derive( $afd_mb_collection( 'mk-terra', 'mk', 'Terra', 'tiles', array( $afd_mb_colour( 'sand', '/media/mk/sand.webp' ) ) ), $afd_mb_brand( 'mk', 'Maker' ), array(), 'el', $afd_mb_labels );
		afd_same( 'mk-terra', $d['entry']['uid'] );
		afd_same( 'mk', $d['entry']['brand'] );
		afd_same( array( 'tiles' ), $d['entry']['categories'] );
		afd_same( array( 'tiles/stone' ), $d['entry']['looks'] );
		afd_same( '/collections/mk-terra', $d['entry']['card']['href'] );
		afd_same( 'Όψη πέτρας', $d['entry']['card']['looks'][0]['label'] );
		afd_true( str_contains( $d['entry']['hay'], 'stone' ) && str_contains( $d['entry']['hay'], 'πετρασ' ), 'the entry is found by its look in both languages' );
		afd_same( '/en/collections/mk-terra', afoideli_moodboards_derive( $afd_mb_collection( 'mk-terra', 'mk', 'Terra', 'tiles' ), $afd_mb_brand( 'mk', 'Maker' ), array(), 'en', $afd_mb_labels )['entry']['card']['href'] );
	},
	'a tile colour sample is a visual reference with no product reference' => static function () use ( $afd_mb_brand, $afd_mb_collection, $afd_mb_colour, $afd_mb_labels ) {
		$d = afoideli_moodboards_derive( $afd_mb_collection( 'mk-terra', 'mk', 'Terra', 'tiles', array( $afd_mb_colour( 'sand', '/media/mk/sand.webp' ) ) ), $afd_mb_brand( 'mk', 'Maker' ), array(), 'en', $afd_mb_labels );
		afd_same( 1, count( $d['choices'] ) );
		afd_same( 'tile-sample', $d['choices'][0]['type'] );
		afd_same( false, $d['choices'][0]['exact'] );
		afd_same( null, $d['choices'][0]['ref'] );
		afd_same( 'https://maker.example/mk-terra', $d['choices'][0]['internal']['source'] );
	},
	'a new finish adds one choice; a one-format product with its code is exact' => static function () use ( $afd_mb_brand, $afd_mb_collection, $afd_mb_labels ) {
		$product = array(
			'id'        => 'mk-terra-30',
			'name'      => 'Terra 30x30',
			'collection' => 'mk-terra',
			'imageMode' => 'isolated',
			'formats'   => array( array( 'format' => '30x30 cm', 'thickness' => 9, 'codes' => array( 'sand' => 'T1', 'grey' => 'T2' ) ) ),
			'finishes'  => array( array( 'id' => 'sand', 'name' => 'Sand', 'swatch' => '/media/mk/sand.webp', 'status' => 'documented' ) ),
			'gallery'   => array(),
		);
		$before = afoideli_moodboards_derive( $afd_mb_collection( 'mk-terra', 'mk', 'Terra', 'tiles' ), $afd_mb_brand( 'mk', 'Maker' ), array( 'mk-terra-30' => $product ), 'en', $afd_mb_labels );
		$product['finishes'][] = array( 'id' => 'grey', 'name' => 'Grey', 'swatch' => '/media/mk/grey.webp', 'status' => 'documented' );
		$after = afoideli_moodboards_derive( $afd_mb_collection( 'mk-terra', 'mk', 'Terra', 'tiles' ), $afd_mb_brand( 'mk', 'Maker' ), array( 'mk-terra-30' => $product ), 'en', $afd_mb_labels );
		afd_same( array( 'p:mk-terra-30:sand' ), array_map( static fn( $c ) => $c['id'], $before['choices'] ) );
		afd_same( array( 'p:mk-terra-30:sand', 'p:mk-terra-30:grey' ), array_map( static fn( $c ) => $c['id'], $after['choices'] ) );
		afd_same( array( 'product' => 'mk-terra-30', 'finish' => 'grey', 'code' => 'T2', 'href' => '/en/products/mk-terra-30?cod=T2', 'save' => 'mk-terra-30-T2', 'name' => 'Terra 30x30 T2' ), $after['choices'][1]['ref'] );
		afd_same( null, $after['choices'][1]['model'] );
		afd_same( 'T2', $after['choices'][1]['internal']['config'] );
		afd_true( ! isset( $after['choices'][1]['format'] ), 'a choice carries no format' );
	},
	'the formats of one colour are one choice, which names no article' => static function () use ( $afd_mb_brand, $afd_mb_collection, $afd_mb_labels ) {
		$fmt = static fn( string $id, string $size, string $code ) => array(
			'id'         => $id,
			'name'       => 'Terra ' . $size,
			'collection' => 'mk-terra',
			'imageMode'  => 'isolated',
			'formats'    => array( array( 'format' => $size, 'thickness' => 9, 'codes' => array( 'sand' => $code ) ) ),
			'finishes'   => array( array( 'id' => 'sand', 'name' => 'Sand', 'swatch' => '/media/mk/sand.webp', 'status' => 'documented' ) ),
			'gallery'    => array(),
		);
		$d = afoideli_moodboards_derive( $afd_mb_collection( 'mk-terra', 'mk', 'Terra', 'tiles' ), $afd_mb_brand( 'mk', 'Maker' ), array( 'mk-terra-60' => $fmt( 'mk-terra-60', '60x60', 'T6' ), 'mk-terra-30' => $fmt( 'mk-terra-30', '30x30', 'T3' ) ), 'en', $afd_mb_labels );
		afd_same( 1, count( $d['choices'] ) );
		afd_same( 'p:mk-terra-30:sand', $d['choices'][0]['id'] );
		afd_same( false, $d['choices'][0]['exact'] );
		afd_same( null, $d['choices'][0]['ref'] );
		afd_same( null, $d['choices'][0]['model'] );
		afd_same( array( 'mk-terra-30', 'mk-terra-60' ), $d['choices'][0]['internal']['products'] );
	},
	'a product with two formats, or a finish of one part of several, is a reference' => static function () use ( $afd_mb_brand, $afd_mb_collection, $afd_mb_labels ) {
		$two = array(
			'id'        => 'mk-a',
			'formats'   => array( array( 'codes' => array( 's' => '1' ) ), array( 'codes' => array( 's' => '2' ) ) ),
			'finishes'  => array( array( 'id' => 's', 'name' => 'S', 'swatch' => '/media/s.webp', 'status' => 'documented' ) ),
		);
		$parts = array(
			'id'       => 'mk-b',
			'formats'  => array(),
			'finishes' => array(
				array( 'id' => 'basin-white', 'name' => 'White', 'swatch' => '/media/w.webp', 'status' => 'documented', 'group' => array( 'el' => 'Νιπτήρας', 'en' => 'Basin' ) ),
				array( 'id' => 'cabinet-oak', 'name' => 'Oak', 'swatch' => '/media/o.webp', 'status' => 'documented', 'group' => array( 'el' => 'Έπιπλο', 'en' => 'Cabinet' ) ),
			),
		);
		$d = afoideli_moodboards_derive( $afd_mb_collection( 'mk-x', 'mk', 'X', 'furniture' ), $afd_mb_brand( 'mk', 'Maker' ), array( 'mk-a' => $two, 'mk-b' => $parts ), 'en', $afd_mb_labels );
		afd_same( array( false, false, false ), array_column( $d['choices'], 'exact' ) );
		afd_same( 'Basin', $d['choices'][1]['component'] );
		afd_same( 'chip', $d['choices'][1]['type'] );
	},
	'a tap is placed in its own photographed finish; the others are chips of that model' => static function () use ( $afd_mb_brand, $afd_mb_collection, $afd_mb_img, $afd_mb_labels, $afd_mb_ids ) {
		$tap = static fn( string $id ) => array(
			'id'        => $id,
			'name'      => strtoupper( $id ),
			'imageMode' => 'isolated',
			'formats'   => array(),
			'gallery'   => array( $afd_mb_img( '/media/' . $id . '-chrome.webp' ) ),
			'finishes'  => array(
				array( 'id' => 'chrome', 'name' => 'Chrome', 'swatch' => '/media/f/chrome.webp', 'status' => 'documented', 'image' => 0 ),
				array( 'id' => 'black', 'name' => 'Black', 'swatch' => '/media/f/black.webp', 'status' => 'documented' ),
				array( 'id' => 'gold', 'name' => 'Gold', 'swatch' => null, 'status' => 'documented' ),
				array( 'id' => 'handle', 'name' => 'Handle', 'swatch' => '/media/f/h.webp', 'status' => 'documented', 'separate' => true, 'group' => 'x' ),
				array( 'id' => 'brass', 'name' => 'Brass', 'swatch' => '/media/f/brass.webp', 'status' => 'unknown' ),
			),
		);
		$d = afoideli_moodboards_derive( $afd_mb_collection( 'fx-linea', 'fx', 'Linea', 'taps' ), $afd_mb_brand( 'fx', 'Fx' ), array( 'fx-1' => $tap( 'fx-1' ), 'fx-2' => $tap( 'fx-2' ) ), 'en', $afd_mb_labels );
		afd_same( array( 'p:fx-1:chrome', 'p:fx-1:black', 'p:fx-2:chrome', 'p:fx-2:black' ), $afd_mb_ids( $d ) );
		afd_same( array( 'isolated-product', 'chip', 'isolated-product', 'chip' ), array_column( $d['choices'], 'type' ) );
		afd_same( '/media/fx-1-chrome.webp', $d['choices'][0]['image']['src'] );
		afd_same( 'FX-2', $d['choices'][3]['model'] );
		afd_same( array( 'product' => 'fx-1', 'finish' => 'chrome', 'code' => null, 'href' => '/en/products/fx-1?fin=chrome', 'save' => 'fx-1-chrome', 'name' => 'FX-1' ), $d['choices'][0]['ref'] );
		afd_same( array( 'fx-2' ), $d['choices'][3]['internal']['products'] );
		afd_same( array( 'fx-1/gold', 'fx-2/gold' ), $d['report']['unmapped'] );
	},
	'a product offered in no finish is its own photograph alone, an exact article; in a setting, nothing' => static function () use ( $afd_mb_brand, $afd_mb_collection, $afd_mb_img, $afd_mb_labels ) {
		$panel = array(
			'id'        => 'mk-panel',
			'name'      => 'Panel P1',
			'imageMode' => 'isolated',
			'formats'   => array(),
			'finishes'  => array(),
			'media'     => array( 'card' => $afd_mb_img( '/media/panel.webp' ) ),
		);
		$room = array_merge( $panel, array( 'id' => 'mk-room', 'imageMode' => 'context', 'media' => array( 'card' => $afd_mb_img( '/media/room.webp' ) ) ) );
		$d    = afoideli_moodboards_derive( $afd_mb_collection( 'mk-p', 'mk', 'P', 'wall-panels' ), $afd_mb_brand( 'mk', 'Maker' ), array( 'mk-panel' => $panel, 'mk-room' => $room ), 'en', $afd_mb_labels );
		afd_same( array( 'p:mk-panel' ), array_map( static fn( $c ) => $c['id'], $d['choices'] ) );
		afd_same( 'tile-sample', $d['choices'][0]['type'] );
		afd_same( array( 'product' => 'mk-panel', 'finish' => null, 'code' => null, 'href' => '/en/products/mk-panel', 'save' => 'mk-panel', 'name' => 'Panel P1' ), $d['choices'][0]['ref'] );
	},
	'a room photograph is never read as a finish: only the record names one' => static function () use ( $afd_mb_brand, $afd_mb_collection, $afd_mb_img, $afd_mb_labels ) {
		$p = array(
			'id'        => 'mk-room',
			'imageMode' => 'context',
			'formats'   => array(),
			'gallery'   => array( $afd_mb_img( '/media/room.webp' ) ),
			'finishes'  => array( array( 'id' => 'oak', 'name' => 'Oak', 'swatch' => null, 'status' => 'documented' ) ),
		);
		$d = afoideli_moodboards_derive( $afd_mb_collection( 'mk-x', 'mk', 'X', 'furniture' ), $afd_mb_brand( 'mk', 'Maker' ), array( 'mk-room' => $p ), 'en', $afd_mb_labels );
		afd_same( array(), $d['choices'] );
		afd_same( true, $d['report']['photo_only'] );
		$p['finishes'][0]['image'] = 0;
		$d = afoideli_moodboards_derive( $afd_mb_collection( 'mk-x', 'mk', 'X', 'furniture' ), $afd_mb_brand( 'mk', 'Maker' ), array( 'mk-room' => $p ), 'en', $afd_mb_labels );
		afd_same( 'detail', $d['choices'][0]['type'] );
	},
	'a renamed collection keeps its id; same-named ranges of two brands stay two entries' => static function () use ( $afd_mb_brand, $afd_mb_collection, $afd_mb_labels ) {
		$a = afoideli_moodboards_derive( $afd_mb_collection( 'mk-terra', 'mk', 'Terra Nova', 'tiles' ), $afd_mb_brand( 'mk', 'Maker' ), array(), 'en', $afd_mb_labels );
		afd_same( 'mk-terra', $a['entry']['uid'] );
		afd_same( 'Terra Nova', $a['entry']['card']['name'] );
		$b    = afoideli_moodboards_derive( $afd_mb_collection( 'ot-terra', 'ot', 'Terra Nova', 'tiles' ), $afd_mb_brand( 'ot', 'Other' ), array(), 'en', $afd_mb_labels );
		$sort = afoideli_moodboards_sort( array( $b, $a ) );
		afd_same( array( 'mk-terra', 'ot-terra' ), array( $sort[0]['entry']['uid'], $sort[1]['entry']['uid'] ) );
		afd_same(
			array( 'en' => array( 'missing' => array(), 'duplicates' => array(), 'extra' => array() ) ),
			afoideli_moodboards_compare( array( 'en' => array( 'mk-terra', 'ot-terra' ) ), array( 'en' => array( 'mk-terra', 'ot-terra' ) ) )
		);
	},
	'a collection filed under several categories is one entry carrying each' => static function () use ( $afd_mb_brand, $afd_mb_collection, $afd_mb_labels ) {
		$d = afoideli_moodboards_derive(
			$afd_mb_collection( 'mk-set', 'mk', 'Set', 'furniture' ),
			$afd_mb_brand( 'mk', 'Maker' ),
			array(
				'mk-tap' => array( 'id' => 'mk-tap', 'category' => 'taps', 'finishes' => array() ),
				'mk-cab' => array( 'id' => 'mk-cab', 'finishes' => array(), 'subs' => array( 'vanity' ) ),
			),
			'en',
			$afd_mb_labels
		);
		afd_same( array( 'furniture', 'taps' ), $d['entry']['categories'] );
		afd_same( array( 'furniture/vanity' ), $d['entry']['looks'] );
	},
	'a one-tile collection has its one choice' => static function () use ( $afd_mb_brand, $afd_mb_collection, $afd_mb_colour, $afd_mb_labels ) {
		$d = afoideli_moodboards_derive( $afd_mb_collection( 'mk-one', 'mk', 'One', 'tiles', array( $afd_mb_colour( 'white', '/media/mk/white.webp' ) ) ), $afd_mb_brand( 'mk', 'Maker' ), array(), 'el', $afd_mb_labels );
		afd_same( 1, $d['entry']['card']['choices'] );
		afd_same( false, $d['entry']['card']['photoOnly'] );
	},
	'a missing photograph keeps the entry; no finish picture makes it photo only' => static function () use ( $afd_mb_brand, $afd_mb_collection, $afd_mb_colour, $afd_mb_labels ) {
		$d = afoideli_moodboards_derive( $afd_mb_collection( 'mk-bare', 'mk', 'Bare', 'tiles', array( $afd_mb_colour( 'grey', null ) ), null ), $afd_mb_brand( 'mk', 'Maker' ), array(), 'en', $afd_mb_labels );
		afd_same( 'mk-bare', $d['entry']['uid'] );
		afd_same( null, $d['entry']['card']['cover'] );
		afd_same( true, $d['report']['missing_photo'] );
		afd_same( true, $d['report']['photo_only'] );
		afd_same( array( 'mk-bare/grey' ), $d['report']['unmapped'] );
		$e = afoideli_moodboards_derive( $afd_mb_collection( 'mk-bare', 'mk', 'Bare', 'tiles' ), $afd_mb_brand( 'mk', 'Maker' ), array(), 'en', $afd_mb_labels );
		afd_same( array( 'collection-photo', true ), array( $e['entry']['card']['cover']['type'], $e['entry']['card']['cover']['labelled'] ) );
	},
	'a step, skirting or gradone is left out of the picker' => static function () use ( $afd_mb_brand, $afd_mb_collection, $afd_mb_labels ) {
		afd_true( afoideli_moodboards_is_trim( 'Gradone 33x120' ), 'gradone' );
		afd_true( afoideli_moodboards_is_trim( 'Σοβατεπί' ), 'σοβατεπί' );
		afd_true( ! afoideli_moodboards_is_trim( 'Decor 11x11' ), 'a decor stays' );
		$step = array(
			'id'       => 'mk-step',
			'name'     => 'Gradone',
			'formats'  => array(),
			'finishes' => array( array( 'id' => 's', 'name' => 'S', 'swatch' => '/media/st.webp', 'status' => 'documented' ) ),
		);
		$d = afoideli_moodboards_derive( $afd_mb_collection( 'mk-terra', 'mk', 'Terra', 'tiles' ), $afd_mb_brand( 'mk', 'Maker' ), array( 'mk-step' => $step ), 'en', $afd_mb_labels );
		afd_same( array(), $d['choices'] );
		afd_same( array( 'mk-step' ), $d['report']['special'] );
	},
	'a retired or unpublished collection is not shown; the check finds omissions and duplicates' => static function () {
		afd_same( true, afoideli_moodboards_shown( false, true, true ) );
		afd_same( false, afoideli_moodboards_shown( true, true, true ) );
		afd_same( false, afoideli_moodboards_shown( false, true, false ) );
		afd_same( false, afoideli_moodboards_shown( false, false, true ) );
		afd_same( true, afoideli_moodboards_published_at( array( 'status' => 'review' ), 'review' ) );
		afd_same( false, afoideli_moodboards_published_at( array( 'status' => 'review' ), 'production' ) );
		afd_same( true, afoideli_moodboards_published_at( array( 'status' => 'published' ), 'production' ) );
		afd_same(
			array(
				'el' => array( 'missing' => array( 'b' ), 'duplicates' => array( 'a' ), 'extra' => array( 'z' ) ),
				'en' => array( 'missing' => array(), 'duplicates' => array(), 'extra' => array() ),
			),
			afoideli_moodboards_compare( array( 'el' => array( 'a', 'b' ), 'en' => array( 'a' ) ), array( 'el' => array( 'a', 'a', 'z' ), 'en' => array( 'a' ) ) )
		);
	},
	'a finish is found by its name in either language' => static function () use ( $afd_mb_brand, $afd_mb_collection, $afd_mb_labels ) {
		$p = array(
			'id'       => 'mk-c',
			'name'     => 'C1',
			'formats'  => array(),
			'finishes' => array( array( 'id' => 'copper', 'name' => array( 'el' => 'Χαλκός', 'en' => 'Copper' ), 'swatch' => '/media/cu.webp', 'status' => 'documented' ) ),
		);
		$d = afoideli_moodboards_derive( $afd_mb_collection( 'mk-c', 'mk', 'C', 'taps' ), $afd_mb_brand( 'mk', 'Maker' ), array( 'mk-c' => $p ), 'el', $afd_mb_labels );
		afd_same( 'Copper', $d['choices'][0]['label'], 'a tap finish keeps its maker\'s own name (D-212)' );
		afd_true( str_contains( $d['choices'][0]['hay'], 'χαλκοσ' ) && str_contains( $d['choices'][0]['hay'], 'copper' ), 'both languages find it' );
	},
	'no size and no article code in what a visitor reads; a finish named only by one takes a recorded name' => static function () use ( $afd_mb_brand, $afd_mb_collection, $afd_mb_img, $afd_mb_labels ) {
		afd_same( 'Decoro Fronds', afoideli_moodboards_clean( 'Decoro Fronds 120x240' ) );
		afd_same( 'Decoro Fronds', afoideli_moodboards_clean( 'Decoro Fronds 120 × 240 cm' ) );
		afd_same( '', afoideli_moodboards_clean( '24028436' ) );
		afd_same( 'APPLIGHT', afoideli_moodboards_clean( 'APPLIGHT 5025' ) );
		afd_same( 'Aqua Decor Sand', afoideli_moodboards_clean( 'Aqua Decor Sand 11x11 cm / 4.3"x4.3"' ) );
		afd_same( 'Decoro, decor', afoideli_moodboards_clean( 'Decoro 6mm, decor' ) );
		afd_same( 'Matte - R10', afoideli_moodboards_clean( 'Matte - R10' ) );
		afd_true( afoideli_moodboards_has_measure( 'SMILE 170Ε' ) && afoideli_moodboards_has_measure( '9 mm' ) && afoideli_moodboards_has_measure( 'ZOX5760' ), 'sizes and codes are found' );
		afd_true( ! afoideli_moodboards_has_measure( 'Buildtech 2.0' ) && ! afoideli_moodboards_has_measure( 'Matte - R10' ), 'a name with a figure is not a code' );
		$p = array(
			'id'        => 'fx-24028436',
			'name'      => '24028436',
			'type'      => array( 'el' => 'Στόμιο νιπτήρα', 'en' => 'Washbasin spout' ),
			'imageMode' => 'isolated',
			'formats'   => array(),
			'gallery'   => array( $afd_mb_img( '/media/t.webp', 'Fx 24028436, chrome, 60x60 cm' ) ),
			'finishes'  => array( array( 'id' => '9mm', 'name' => '9 mm', 'swatch' => null, 'status' => 'documented', 'image' => 0 ) ),
		);
		$d = afoideli_moodboards_derive( $afd_mb_collection( 'fx-linea', 'fx', 'Linea', 'taps' ), $afd_mb_brand( 'fx', 'Fx' ), array( 'fx-24028436' => $p ), 'en', $afd_mb_labels );
		afd_same( 'Washbasin spout', $d['choices'][0]['model'] );
		afd_same( 'Linea', $d['choices'][0]['label'] );
		afd_same( 'Fx chrome', $d['choices'][0]['image']['alt'] );
		afd_same( array( 'p:fx-24028436:9mm' ), $d['report']['renamed'] );
		afd_true( null !== $d['choices'][0]['ref'], 'the identifiers stay whole: a saved item still names its article' );
	},
	'the default choice (D-166): a tile collection opens on its field tile, any other on its collection photograph, else its first choice, reported' => static function () use ( $afd_mb_brand, $afd_mb_collection, $afd_mb_colour, $afd_mb_img, $afd_mb_labels ) {
		$tiles = afoideli_moodboards_derive( $afd_mb_collection( 'mk-terra', 'mk', 'Terra', 'tiles', array( $afd_mb_colour( 'sand', '/media/mk/sand.webp' ) ) ), $afd_mb_brand( 'mk', 'Maker' ), array(), 'en', $afd_mb_labels );
		afd_same( 'c:sand', $tiles['entry']['card']['default'] );
		afd_same( false, $tiles['report']['default_no_photo'] );
		$panels = afoideli_moodboards_derive( $afd_mb_collection( 'mk-p', 'mk', 'P', 'wall-panels', array( $afd_mb_colour( 'oak', '/media/mk/oak.webp' ) ) ), $afd_mb_brand( 'mk', 'Maker' ), array(), 'en', $afd_mb_labels );
		afd_same( 'cover', $panels['entry']['card']['default'] );
		$tap = array(
			'id'        => 'fx-1',
			'name'      => 'FX-1',
			'imageMode' => 'isolated',
			'formats'   => array(),
			'gallery'   => array( $afd_mb_img( '/media/fx-1-chrome.webp' ) ),
			'finishes'  => array( array( 'id' => 'chrome', 'name' => 'Chrome', 'swatch' => '/media/f/chrome.webp', 'status' => 'documented', 'image' => 0 ) ),
		);
		$taps = afoideli_moodboards_derive( $afd_mb_collection( 'fx-linea', 'fx', 'Linea', 'taps' ), $afd_mb_brand( 'fx', 'Fx' ), array( 'fx-1' => $tap ), 'en', $afd_mb_labels );
		afd_same( 'cover', $taps['entry']['card']['default'] );
		afd_same( array( 'p:fx-1:chrome' ), array_column( $taps['choices'], 'id' ), 'its product choices stay as they are' );
		$bare = afoideli_moodboards_derive( $afd_mb_collection( 'fx-bare', 'fx', 'Bare', 'taps', array(), null ), $afd_mb_brand( 'fx', 'Fx' ), array( 'fx-1' => $tap ), 'en', $afd_mb_labels );
		afd_same( 'p:fx-1:chrome', $bare['entry']['card']['default'] );
		afd_same( true, $bare['report']['default_no_photo'] );
		$none = afoideli_moodboards_derive( $afd_mb_collection( 'fx-none', 'fx', 'None', 'taps', array(), null ), $afd_mb_brand( 'fx', 'Fx' ), array(), 'en', $afd_mb_labels );
		afd_same( null, $none['entry']['card']['default'] );
	},
);
