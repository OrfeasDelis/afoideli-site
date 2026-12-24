<?php
/**
 * The tiles category's mapping (the plugin's inc/listing/families/tile-category.php) on small records: what a card
 * holds, how its filter values stay together, what happens when a record is silent, the order, the bands and the rooms
 * the page opens on (D-221).
 */

$brand = array( 'id' => 'fx-maker', 'name' => 'Fx Maker' );
$collection = array(
	'id'       => 'fx-terra',
	'slug'     => 'fx-terra',
	'name'     => 'Terra',
	'brand'    => 'fx-maker',
	'category' => 'tiles',
	'sub'      => 'terracotta',
	'summary'  => array( 'el' => 'Περίληψη', 'en' => 'Summary' ),
	'media'    => array( 'card' => array( 'src' => '/media/fx/terra.webp', 'width' => 800, 'height' => 1000, 'alt' => array( 'el' => 'Εικόνα', 'en' => 'Picture' ) ) ),
	'colours'  => array(
		array( 'id' => 'rosso', 'name' => 'Rosso', 'swatch' => '/media/fx/rosso.webp' ),
		array( 'id' => 'bianco', 'name' => 'Bianco' ),
		array( 'id' => 'nero', 'name' => 'Nero', 'swatch' => '/media/fx/nero.webp', 'status' => 'unavailable' ),
	),
	'surfaces' => array(
		array( 'id' => 'matt', 'name' => 'Matt' ),
		array( 'id' => 'gloss', 'name' => 'Glossy' ),
	),
	'formats'  => array(
		'matt'  => array( array( 'format' => '60x60 cm', 'codes' => array( 'rosso' => 'A1' ) ) ),
		'gloss' => array( array( 'format' => '30x60 cm', 'codes' => array( 'bianco' => 'B1' ) ) ),
	),
);
$product = array(
	'id'         => 'fx-terra-decor',
	'slug'       => 'fx-terra-decor',
	'name'       => 'Decor',
	'brand'      => 'fx-maker',
	'collection' => 'fx-terra',
	'type'       => array( 'el' => 'Διακοσμητικό', 'en' => 'Decor' ),
	'media'      => array( 'card' => array( 'src' => '/media/fx/decor.webp', 'width' => 600, 'height' => 600, 'alt' => array( 'el' => 'Ντεκόρ', 'en' => 'Decor' ) ) ),
	'gallery'    => array( array( 'src' => '/media/fx/decor-rosso.webp' ) ),
	'finishes'   => array(
		array( 'id' => 'rosso', 'name' => 'Rosso', 'group' => array( 'el' => 'Ματ', 'en' => 'Matt' ), 'image' => 0 ),
		array( 'id' => 'bianco', 'name' => 'Bianco', 'group' => array( 'el' => 'Γυαλιστερό', 'en' => 'Glossy' ) ),
		array( 'id' => 'trim', 'name' => 'Trim', 'separate' => true ),
	),
	'formats'    => array(
		array( 'format' => '60x60 cm', 'thickness' => 8.5, 'codes' => array( 'rosso' => '700001' ) ),
		array( 'format' => '30x60 cm', 'thickness' => 9, 'codes' => array( 'bianco' => '700002' ) ),
	),
);
$bare = array( 'id' => 'fx-bare', 'slug' => 'fx-bare', 'name' => 'Bare', 'brand' => 'fx-maker', 'category' => 'tiles' );

$definition = afoideli_listing_family( 'tile-category' );
$context    = static function ( array $products ) use ( $definition, $brand, $collection ) {
	return call_user_func( $definition['prepare'], new Afd_Test_Source( array( 'brand' => array( $brand ), 'collection' => array( $collection ), 'product' => $products ) ), 'tile-category' );
};
$values     = static function ( array $row, string $facet ): array {
	return array_map(
		static function ( $value ) {
			return $value[1];
		},
		$row[ $facet ] ?? array()
	);
};

return array(
	'a collection becomes a card with its look; its products and their codes find it (D-185, D-211)' => static function () use ( $definition, $context, $collection, $product ) {
		$card = call_user_func( $definition['project'], 'collection', $collection, 'en', $context( array( $product ) ) );
		afd_same( 'Terra', $card['card']['name'] );
		afd_true( ! isset( $card['card']['facts'] ) && ! isset( $card['card']['summary'] ), 'a card carries no count and no summary' );
		afd_same( array( 'terracotta' ), $card['subs'] );
		afd_same( array( 'fxmakerterra', '{a|1}', '{b|1}', 'decor', '{7|0|0|0|0|1}', '{7|0|0|0|0|2}' ), $card['search'] );
	},
	'a tile product is no card of its own, and no kind of the family (D-211)' => static function () use ( $definition, $context, $product ) {
		afd_same( array( 'collection' => 'collection', 'room' => 'collection' ), $definition['kinds'] );
		afd_same( null, call_user_func( $definition['project'], 'product', $product, 'en', $context( array( $product ) ) ) );
	},
	'an exact code names its row: colour, surface, size and the address keys (D-185)' => static function () use ( $definition, $context, $collection, $product ) {
		$card = call_user_func( $definition['project'], 'collection', $collection, 'en', $context( array( $product ) ) );
		afd_same( array( 'rosso', 'matt', 'Rosso', 'Matt', "60x60\u{00A0}cm", 'A1' ), $card['card']['codes']['a1'], 'the maker\'s own words, not the family' );
	},
	'a name typed never meets a code, and a code key keeps punctuation and leading zeroes' => static function () {
		afd_same( '007-ab.1', afoideli_ltiles_code_key( '  007-AB.1 ' ) );
		afd_true( false === strpos( afoideli_ltiles_code_token( '781549' ), afoideli_ltiles_key( '7815' ) ), 'a name key of digits is not part of a code token' );
		afd_true( false === strpos( afoideli_ltiles_code_token( '7815490' ), afoideli_ltiles_code_token( '781549' ) ), 'a code is matched whole' );
	},
	'the filters hold general families: Rosso is red, Matt is matte, 60x60 is a medium size (D-211)' => static function () use ( $definition, $context, $collection ) {
		$rows = call_user_func( $definition['project'], 'collection', $collection, 'el', $context( array() ) )['rows'];
		afd_same( array( array( 'red', 'Κόκκινο', '#9e2b2b' ) ), $rows[0]['colour'] );
		afd_same( 'matt', $rows[0]['surface'][0][0] );
		afd_same( 'medium', $rows[0]['size'][0][0] );
		afd_same( 'white', $rows[1]['colour'][0][0] );
		afd_same( 'gloss', $rows[1]['surface'][0][0] );
	},
	'a colour and a size that exist only on different variants are never one row' => static function () use ( $definition, $context, $collection, $values ) {
		$collection['formats']['gloss'][0]['format'] = '60x120 cm';
		foreach ( call_user_func( $definition['project'], 'collection', $collection, 'en', $context( array() ) )['rows'] as $row ) {
			afd_true( ! ( in_array( 'Red', $values( $row, 'colour' ), true ) && in_array( 'Large, 60–120 cm', $values( $row, 'size' ), true ) ), 'Rosso is documented in 60x60 only' );
			afd_true( ! ( in_array( 'White', $values( $row, 'colour' ), true ) && in_array( 'Medium, 20–60 cm', $values( $row, 'size' ), true ) ), 'Bianco is documented in 60x120 only' );
			afd_same( array( 'Fx Maker' ), $values( $row, 'maker' ), 'the maker is on every row' );
		}
	},
	'a value no family holds is left out of its filter, never guessed' => static function () use ( $definition, $context, $collection ) {
		$collection['colours']  = array( array( 'id' => 'zed', 'name' => 'Zed' ) );
		$collection['surfaces'] = array( array( 'id' => 'matt', 'name' => 'Zeta' ) );
		$collection['formats']  = array( 'matt' => array( array( 'format' => 'mosaic', 'codes' => array( 'zed' => 'Z1' ) ) ) );
		$card = call_user_func( $definition['project'], 'collection', $collection, 'en', $context( array() ) );
		afd_same( array( array( 'maker' => array( array( 'fx-maker', 'Fx Maker', 'fx-maker' ) ) ) ), $card['rows'] );
		afd_same( array( 'zed', 'matt', 'Zed', 'Zeta', 'mosaic', 'Z1' ), $card['card']['codes']['z1'], 'its code is still found' );
	},
	'a record that documents nothing still has a card and one row with its maker' => static function () use ( $definition, $context, $bare ) {
		$card = call_user_func( $definition['project'], 'collection', $bare, 'en', $context( array() ) );
		afd_same( array( array( 'maker' => array( array( 'fx-maker', 'Fx Maker', 'fx-maker' ) ) ) ), $card['rows'] );
		afd_same( '', $card['card']['picture']['src'] );
	},
	'a record of another category, or without a slug, is not a card' => static function () use ( $definition, $context, $collection ) {
		$other             = $collection;
		$other['category'] = 'taps';
		afd_same( null, call_user_func( $definition['project'], 'collection', $other, 'en', $context( array() ) ) );
		unset( $collection['slug'] );
		afd_same( null, call_user_func( $definition['project'], 'collection', $collection, 'en', $context( array() ) ) );
	},
	'the order puts a collection without a picture last and holds every one once' => static function () use ( $definition, $context, $collection, $bare ) {
		$ctx     = $context( array() );
		$members = array(
			'collection' => array(
				'fx-bare'  => call_user_func( $definition['project'], 'collection', $bare, 'en', $ctx )['sort'],
				'fx-terra' => call_user_func( $definition['project'], 'collection', $collection, 'en', $ctx )['sort'],
			),
		);
		afd_same( array( 'collection' => array( 'fx-terra', 'fx-bare' ), 'room' => array() ), call_user_func( $definition['rank'], $members, 'en', $ctx, '' ) );
	},
	'a size typed with the Greek chi or the multiplication sign finds 60x120' => static function () use ( $definition ) {
		afd_same( call_user_func( $definition['term'], '60x120' ), call_user_func( $definition['term'], '60χ120' ) );
		afd_same( call_user_func( $definition['term'], '60x120' ), call_user_func( $definition['term'], '60×120' ) );
	},
	'a nominal tile size has one choice across makers and languages' => static function () {
		foreach ( array( 'el', 'en' ) as $lang ) {
			foreach ( array( '60x120', '60X120 CM', '60 χ 120cm', '60 cm × 120 cm', "60x120\u{00A0}cm", '60x120 - 24"x48" Grip', '60x120 - 24”x48”', 'Fine porcelain stoneware: 60x120 cm' ) as $format ) {
				afd_same( array( '60x120 cm', "60x120\u{00A0}cm" ), afoideli_ltiles_size( $format, $lang ), $format );
			}
		}
		afd_same( array( '7.5x30 cm', "7,5x30\u{00A0}cm" ), afoideli_ltiles_size( '7.50x30 cm / 3"x12"', 'el' ) );
		afd_same( array( '7.5x30 cm', "7.5x30\u{00A0}cm" ), afoideli_ltiles_size( '7,5x30', 'en' ) );
		afd_same( '26.5x180 cm', afoideli_ltiles_size( '26,5x180 - 10 1/2"x72"', 'en' )[0] );
		afd_same( '7.4x7.4 cm', afoideli_ltiles_size( '7,4·7,4 cm (3”·3”)', 'el' )[0] );
	},
	'unknown, reversed, multi-axis and non-cm sizes are never guessed into a pair' => static function () {
		afd_same( null, afoideli_ltiles_size( '', 'el' ) );
		afd_same( '33x120x3 cm', afoideli_ltiles_size( '33x120x3', 'en' )[0] );
		foreach ( array( '120x60', '60x120x3', '60x120 mm', '60x120 cm ±2 mm', '60x120 / 30x60', '60x120 - 24x48', '60"x120"', '60x120 special' ) as $format ) {
			afd_true( '60x120 cm' !== afoideli_ltiles_size( $format, 'en' )[0], $format );
		}
	},
	'one nominal size is one choice, whatever the maker prints after it' => static function () use ( $definition, $context, $collection ) {
		$collection['formats']['matt'][0]['format']  = '60x120 - 24"x48" Grip';
		$collection['formats']['gloss'][0]['format'] = '60 × 120 cm';
		$rows = call_user_func( $definition['project'], 'collection', $collection, 'en', $context( array() ) )['rows'];
		afd_same( $rows[0]['size'], $rows[1]['size'] );
		afd_same( 'large', $rows[0]['size'][0][0] );
	},
	'the bands are the maker\'s own swatches, one for each base colour, none for a colour without one or unavailable (D-221)' => static function () use ( $definition, $context, $collection ) {
		$card = call_user_func( $definition['project'], 'collection', $collection, 'en', $context( array() ) );
		afd_same( array( array( 'id' => 'rosso', 'name' => 'Rosso', 'src' => '/media/fx/rosso.webp' ) ), $card['card']['bands'] );
		$collection['colours'] = array(
			array( 'id' => 'rosso', 'name' => 'Rosso', 'base' => 'Rosso', 'swatch' => '/media/fx/rosso.webp' ),
			array( 'id' => 'rosso-grana', 'name' => 'Rosso Grana', 'base' => 'Rosso', 'swatch' => '/media/fx/grana.webp' ),
			array( 'id' => 'blu', 'name' => 'Blu', 'base' => 'Blu', 'swatch' => '/media/fx/blu.webp' ),
		);
		afd_same( array( 'rosso', 'blu' ), array_column( afoideli_ltiles_bands( $collection, 'el' ), 'id' ) );
	},
	'a long range gives ten bands, spread over it in its order, from the first colour to the last' => static function () {
		$record = array( 'colours' => array_map( static fn( $n ) => array( 'id' => "c-{$n}", 'name' => "C {$n}", 'swatch' => "/media/fx/{$n}.webp" ), range( 1, 34 ) ) );
		$ids    = array_column( afoideli_ltiles_bands( $record, 'el' ), 'id' );
		afd_same( 10, count( array_unique( $ids ) ) );
		afd_same( array( 'c-1', 'c-34' ), array( $ids[0], $ids[9] ) );
		$sorted = $ids;
		natsort( $sorted );
		afd_same( $ids, array_values( $sorted ) );
	},
	'a room is a cleared photograph, wider than high, at least 1,200 px wide, with words in the language (D-221)' => static function () use ( $definition, $context, $collection ) {
		$hero  = array( 'src' => '/media/fx/room.webp', 'width' => 1600, 'height' => 900, 'alt' => array( 'el' => 'Χώρος', 'en' => 'A room' ), 'rights' => 'cleared', 'position' => '50% 40%' );
		$room  = static function ( array $change ) use ( $definition, $context, $collection, $hero ) {
			$collection['media']['hero'] = array_merge( $hero, $change );
			return call_user_func( $definition['project'], 'room', $collection, 'en', $context( array() ) );
		};
		$entry = $room( array() );
		afd_same( array( 'id' => 'fx-terra', 'name' => 'Terra', 'brand' => 'Fx Maker', 'slug' => 'fx-terra', 'picture' => array( 'src' => '/media/fx/room.webp', 'width' => 1600, 'height' => 900, 'alt' => 'A room', 'position' => '50% 40%' ) ), $entry['card'] );
		afd_same( array( array( 'terracotta' ), array(), array() ), array( $entry['subs'], $entry['rows'], $entry['search'] ), 'on its look, with no filter value and no search key' );
		foreach ( array( array( 'rights' => 'review' ), array( 'view' => 'product' ), array( 'width' => 1199 ), array( 'width' => 1600, 'height' => 1600 ), array( 'alt' => array( 'el' => 'Χώρος', 'en' => '' ) ), array( 'src' => null ) ) as $change ) {
			afd_same( null, $room( $change ), json_encode( $change ) );
		}
		afd_same( null, call_user_func( $definition['project'], 'room', $collection, 'en', $context( array() ) ), 'no hero, no room' );
	},
	'the deck holds each room once and spreads every maker over it, by ids alone' => static function () {
		$rooms = array();
		foreach ( array( 'aa' => 12, 'bb' => 4, 'cc' => 2 ) as $brand => $count ) {
			for ( $n = 0; $n < $count; ++$n ) {
				$rooms[ $brand . '-' . chr( 97 + $n ) ] = array( 'brand' => $brand );
			}
		}
		$deck = afoideli_ltiles_deck( $rooms );
		afd_same( array_keys( $rooms ), array_values( array_intersect( array_keys( $rooms ), $deck ) ) );
		afd_same( count( $rooms ), count( $deck ) );
		foreach ( array_chunk( $deck, 9 ) as $half ) {
			afd_same( array( 'aa' => 6, 'bb' => 2, 'cc' => 1 ), array_replace( array( 'aa' => 0, 'bb' => 0, 'cc' => 0 ), array_count_values( array_map( static fn( $id ) => substr( $id, 0, 2 ), $half ) ) ) );
		}
		afd_same( $deck, afoideli_ltiles_deck( array_reverse( $rooms, true ) ) );
	},
);
