<?php
/**
 * The catalogue category pages' mapping (the plugin's inc/listing/families/catalogue-category.php, D-216): which records
 * stand on which page, what leads a card, the filters' kinds, and the order of the products.
 */

$text    = static fn( string $el, string $en ) => array( 'el' => $el, 'en' => $en );
$picture = static fn( string $src ) => array( 'card' => array( 'src' => $src, 'width' => 900, 'height' => 900, 'alt' => array( 'el' => 'α', 'en' => 'a' ) ) );
$wood    = array( 'id' => 'fx-oak', 'slug' => 'fx-oak', 'name' => 'Oak', 'brand' => 'fx', 'category' => 'parquet', 'media' => $picture( '/m/oak.webp' ), 'colours' => array(
	array( 'id' => 'honey', 'name' => 'Honey', 'swatch' => '/m/honey.webp', 'status' => 'documented' ),
	array( 'id' => 'bare', 'name' => 'Bare', 'swatch' => null, 'status' => 'documented' ),
	array( 'id' => 'gone', 'name' => 'Gone', 'swatch' => '/m/gone.webp', 'status' => 'unavailable' ),
) );
$bath    = array( 'id' => 'fx-bath', 'slug' => 'fx-bath', 'name' => 'Bath', 'brand' => 'fx', 'category' => 'accessories', 'media' => $picture( '/m/bath.webp' ) );
$stone   = array( 'id' => 'fx-stone', 'slug' => 'fx-stone', 'name' => 'Stone', 'brand' => 'fx', 'category' => 'natural-materials', 'sub' => 'natural-terrazzo' );
$tile    = array( 'id' => 'fx-tile', 'slug' => 'fx-tile', 'name' => 'Tile', 'brand' => 'fx', 'category' => 'tiles' );
$trap    = array( 'id' => 'fx-1', 'slug' => 'fx-1', 'name' => 'ZX100', 'brand' => 'fx', 'collection' => 'fx-bath', 'category' => 'accessories', 'type' => $text( 'Σιφώνι', 'Bottle trap' ), 'media' => $picture( '/m/1.webp' ) );
$rail    = array( 'id' => 'fx-2', 'slug' => 'fx-2', 'name' => 'ZX200', 'brand' => 'fx', 'collection' => 'fx-bath', 'category' => 'accessories', 'type' => $text( 'Πετσετοθήκη', 'Towel holder' ), 'media' => $picture( '/m/2.webp' ) );
$plain   = array( 'id' => 'fx-3', 'slug' => 'fx-3', 'name' => 'Paper', 'brand' => 'fx', 'collection' => 'fx-bath', 'category' => 'accessories', 'type' => $text( 'Χαρτοθήκη', 'Toilet paper holder' ) );
$decor   = array( 'id' => 'fx-4', 'slug' => 'fx-4', 'name' => 'Decor', 'brand' => 'fx', 'collection' => 'fx-tile', 'type' => $text( 'Ντεκόρ', 'Decor' ) );
$alone   = array( 'id' => 'fx-5', 'slug' => 'fx-5', 'name' => 'Alone', 'brand' => 'fx', 'category' => 'taps' );

$definition = afoideli_listing_family( 'catalogue-category' );
$context    = call_user_func( $definition['prepare'], new Afd_Test_Source( array( 'brand' => array( array( 'id' => 'fx', 'name' => 'Fx' ) ), 'collection' => array( $wood, $bath, $stone, $tile ), 'product' => array( $trap, $rail, $plain, $decor, $alone ) ) ), 'catalogue-category' );
$project    = static fn( string $kind, array $record, string $lang = 'el' ) => call_user_func( $definition['project'], $kind, $record, $lang, $context );

return array(
	'the mapping is valid' => static function () use ( $definition ) {
		afd_same( array(), afoideli_listing_definition_problems( $definition ) );
	},
	'a collection stands on its category, and on the sub-category it names; a tile collection on none' => static function () use ( $project, $wood, $stone, $tile ) {
		afd_same( array( 'parquet' ), $project( 'collection', $wood )['subs'] );
		afd_same( array( 'natural-materials', 'natural-materials-natural-terrazzo' ), $project( 'collection', $stone )['subs'] );
		afd_same( null, $project( 'collection', $tile ) );
	},
	'its card holds the colours that have a sample and are available, and counts its products' => static function () use ( $project, $wood, $bath ) {
		afd_same( array( 'honey' ), array_column( $project( 'collection', $wood )['card']['colours'], 'id' ) );
		$many = array( 'colours' => array_map( static fn( $i ) => array( 'id' => "c$i", 'name' => "C$i", 'swatch' => "/m/$i.webp" ), range( 1, 30 ) ) ) + $wood;
		$card = $project( 'collection', $many )['card'];
		afd_same( array( 24, 30 ), array( count( $card['colours'] ), $card['tones'] ) );
		afd_same( 0, $project( 'collection', $wood )['card']['products'] );
		afd_same( 3, $project( 'collection', $bath )['card']['products'] );
	},
	'a product stands on its category and under its collection; one of a listed category elsewhere only under its collection' => static function () use ( $project, $rail, $decor, $alone ) {
		afd_same( array( 'accessories', 'fx-bath' ), $project( 'product', $rail )['subs'] );
		afd_same( array( 'fx-tile' ), $project( 'product', $decor )['subs'] );
		afd_same( array(), $project( 'product', $decor )['rows'] );
		afd_same( null, $project( 'product', $alone ) );
	},
	'an accessory named by a code leads with its type, in the language; one with a name keeps it' => static function () use ( $project, $rail, $plain ) {
		afd_same( array( 'Πετσετοθήκη', 'ZX200' ), array( $project( 'product', $rail )['card']['name'], $project( 'product', $rail )['card']['type'] ) );
		afd_same( 'Towel holder', $project( 'product', $rail, 'en' )['card']['name'] );
		afd_same( 'Paper', $project( 'product', $plain )['card']['name'] );
	},
	'two mixes are compared by the name in the column, never by its place; a value that is missing is not shifted' => static function () use ( $text ) {
		$colours = array( array( 'id' => 'a', 'name' => 'ALFA', 'note' => '1.0' ), array( 'id' => 'b', 'name' => 'BETA', 'note' => '2.0' ), array( 'id' => 'c', 'name' => 'GAMA', 'note' => '3.0' ) );
		$record  = array( 'technical' => array( 'columns' => array( '2.0 BETA', $text( 'Απαίτηση', 'Required' ), '1.0 ALFA' ), 'rows' => array(
			array( 'label' => $text( 'Αντοχή', 'Strength' ), 'norm' => 'EN 1', 'values' => array( '7,6 N', '≥ 5 N', '' ) ),
			array( 'label' => $text( 'Μισή', 'Half' ), 'values' => array( '1', '2' ) ),
		) ) );
		$found   = afoideli_lcat_compare( $record, $colours, 'en' );
		afd_same( array( 'a', 'b' ), $found['columns'] );
		afd_same( array( array( 'label' => 'Strength', 'norm' => 'EN 1', 'need' => '≥ 5 N', 'values' => array( 'a' => '', 'b' => '7,6 N' ) ) ), $found['rows'] );
		afd_same( null, afoideli_lcat_compare( $record, array( $colours[0], $colours[2] ), 'en' ) );
	},
	'every colour of the real terrazzo has its own column, and every pair its six properties' => static function () {
		$record = json_decode( file_get_contents( dirname( __DIR__, 2 ) . '/content/collections/euval-matheria.json' ), true );
		foreach ( array( 'el', 'en' ) as $lang ) {
			$colours = array_map( static fn( $one ) => array( 'id' => $one['id'], 'name' => $one['name'], 'note' => $one['note'][ $lang ] ), $record['colours'] );
			$found   = afoideli_lcat_compare( $record, $colours, $lang );
			afd_same( array( 9, 6 ), array( count( $found['columns'] ), count( $found['rows'] ) ) );
			foreach ( $found['rows'] as $r => $row ) {
				foreach ( $record['colours'] as $j => $colour ) {
					afd_same( afoideli_listing_text( $record['technical']['rows'][ $r ]['values'][ $j + 1 ], $lang ), $row['values'][ $colour['id'] ] );
				}
			}
		}
	},
	'the articles of the real floor: 121 codes, and none where the maker prints none' => static function () {
		$record  = json_decode( file_get_contents( dirname( __DIR__, 2 ) . '/content/collections/original-parquet-impregnati.json' ), true );
		$colours = array_map( static fn( $one ) => array( 'id' => $one['id'] ), $record['colours'] );
		$found   = afoideli_lcat_formats( $record, $colours, 'en' );
		$codes   = array();
		foreach ( $found['codes'] as $grades ) {
			foreach ( $grades as $of ) {
				$codes = array_merge( $codes, array_values( $of ) );
			}
		}
		afd_same( array( 7, 2, 121, 121 ), array( count( $found['sizes'] ), count( $found['grades'] ), count( $codes ), count( array_unique( $codes ) ) ) );
		afd_same( false, isset( $found['codes']['tre-formati-260-90-190']['standard-prime']['noce-scuro'] ) );
		afd_same( 'TR/RO/U/RX', $found['codes']['tre-formati-260-90-190']['rustic-select']['noce-scuro'] );
	},
	'a model stands on each of its own uses, and takes its collection there with it' => static function () use ( $definition, $picture, $text ) {
		$set     = array( 'id' => 'fx-cabin', 'slug' => 'fx-cabin', 'name' => 'Cabin', 'brand' => 'fx', 'category' => 'wellness' );
		$both    = array( 'id' => 'fx-sh', 'slug' => 'fx-sh', 'name' => 'SH', 'brand' => 'fx', 'collection' => 'fx-cabin', 'category' => 'wellness', 'subs' => array( 'hammams', 'saunas' ), 'type' => $text( 'α', 'a' ), 'media' => $picture( '/m/sh.webp' ) );
		$context = call_user_func( $definition['prepare'], new Afd_Test_Source( array( 'brand' => array(), 'collection' => array( $set ), 'product' => array( $both ) ) ), 'catalogue-category' );
		afd_same( array( 'wellness', 'wellness-hammams', 'wellness-saunas', 'fx-cabin' ), call_user_func( $definition['project'], 'product', $both, 'el', $context )['subs'] );
		afd_same( array( 'wellness', 'wellness-hammams', 'wellness-saunas' ), call_user_func( $definition['project'], 'collection', $set, 'el', $context )['subs'] );
	},
	'its type is filtered by a general kind' => static function () use ( $project, $rail ) {
		afd_same( array( array( 'towels', 'Πετσέτες' ) ), $project( 'product', $rail )['rows'][0]['line'] );
	},
	'the order: the kinds in turn, and a product without a photograph last' => static function () use ( $definition, $project, $trap, $rail, $plain ) {
		$sorts = array();
		foreach ( array( $trap, $rail, $plain ) as $record ) {
			$sorts[ $record['id'] ] = $project( 'product', $record )['sort'];
		}
		afd_same( array( 'fx-2', 'fx-1', 'fx-3' ), call_user_func( $definition['rank'], array( 'product' => $sorts ), 'el' )['product'] );
	},
);
