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
/** The real accessories by id, and the context of the real makers and collections. */
$accessories = static function () use ( $definition ): array {
	$read = static fn( string $folder ) => array_map( static fn( $file ) => json_decode( file_get_contents( $file ), true ), glob( dirname( __DIR__, 2 ) . '/content/' . $folder . '/*.json' ) );
	$own  = array_filter( $read( 'products' ), static fn( $record ) => 'accessories' === ( $record['category'] ?? '' ) );
	return array( array_column( $own, null, 'id' ), call_user_func( $definition['prepare'], new Afd_Test_Source( array( 'brand' => $read( 'brands' ), 'collection' => $read( 'collections' ), 'product' => $own ) ), 'catalogue-category' ) );
};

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
		afd_same( array( array( 'key' => 'strength', 'label' => 'Strength', 'norm' => 'EN 1', 'values' => array( 'a' => '', 'b' => '7,6 N' ) ) ), $found['rows'] );
		// One colour with a column is enough since D-224: the other mix may be another collection's. None is nothing to compare.
		afd_same( array( 'a' ), afoideli_lcat_compare( $record, array( $colours[0], $colours[2] ), 'en' )['columns'] );
		afd_same( null, afoideli_lcat_compare( $record, array( $colours[2] ), 'en' ) );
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
	'a natural material lists every colour, with a picture or without, names its strip, and keeps its place without a photograph (D-224)' => static function () use ( $definition, $project, $stone, $picture ) {
		$tones = array_map( static fn( $i ) => array( 'id' => "c$i", 'name' => "C$i", 'note' => array( 'el' => "9.$i", 'en' => "9.$i" ), 'swatch' => $i % 2 ? "/m/$i.webp" : null, 'status' => 'documented' ), range( 1, 28 ) );
		$card  = $project( 'collection', array( 'colours' => $tones, 'coverColours' => array( 'c5', 'c2' ), 'lead' => array( 'el' => 'Λεπτό.', 'en' => 'Fine.' ) ) + $stone, 'en' )['card'];
		afd_same( array( 28, 28, '', array( 'c5', 'c2' ), 'Fine.' ), array( count( $card['colours'] ), $card['tones'], $card['colours'][1]['swatch'], $card['cover'], $card['lead'] ) );
		afd_same( array( 'c1', 'c2', 'c3' ), $project( 'collection', array( 'colours' => $tones ) + $stone )['card']['cover'] );
		afd_same( array(), $project( 'collection', $stone )['card']['colours'] );
		$sorts = array();
		foreach ( array( array( 'id' => 'late', 'slug' => 'late', 'order' => 2, 'media' => $picture( '/m/x.webp' ) ), array( 'id' => 'soon', 'slug' => 'soon', 'order' => 1 ), array( 'id' => 'none', 'slug' => 'none', 'media' => $picture( '/m/y.webp' ) ) ) as $own ) {
			$sorts[ $own['id'] ] = $project( 'collection', $own + $stone )['sort'];
		}
		afd_same( array( 'soon', 'late', 'none' ), call_user_func( $definition['rank'], array( 'collection' => $sorts ), 'el' )['collection'] );
	},
	'a unit is what follows a plain measured number; a threshold, a range and a class have none' => static function () {
		afd_same( array( 'N/mm2', 'cm3/50cm2', '%', 'kg/m3' ), array_map( 'afoideli_lcat_unit', array( "7\u{00A0}N/mm²", '17,3 cm³/ 50 cm²', '3,3%', '2.600 kg/m³' ) ) );
		foreach ( array( '≥ 5 N/mm²', '≤ 8 %', '< 1 %', 'R9 - R10 - R11', '10 - 12 %', 'A1fl NOT FLAMMABLE', '', '7' ) as $value ) {
			afd_same( null, afoideli_lcat_unit( $value ) );
		}
	},
	'every one of the 1,275 pairs of a range of 51 mixes, in both orders: its own two mixes, its own values, whatever the order of the columns' => static function () use ( $definition, $project, $stone, $text ) {
		$real = json_decode( file_get_contents( dirname( __DIR__, 2 ) . '/content/collections/euval-matheria.json' ), true );
		$sets = array();
		$told = array();
		foreach ( array( 'long' => 28, 'tone' => 6, 'pair' => 2, 'hard' => 6 ) as $id => $count ) {
			// The ids repeat from one collection to the next, and one repeats the real collection's.
			$tones = array_map( static fn( $i ) => array( 'id' => 1 === $i ? 'koren' : "c$i", 'name' => "TONE $i", 'note' => $text( "$count.$i" . '0', "$count.$i" . '0' ), 'swatch' => null, 'status' => 'documented' ), range( 1, $count ) );
			$heads = array( $text( 'Απαιτούμενη τιμή', 'Value required' ) );
			$rows  = array( array( '≥ 5 N/mm²' ), array( '≤ 8 %' ), array( '' ) );
			foreach ( $tones as $i => $tone ) {
				$told[ $id ][ $tone['id'] ] = array( "$i,$count N/mm²", "$count,$i %" );
				$heads[]                    = $tone['note']['en'] . ' ' . $tone['name'];
				$rows[0][]                  = "$i,$count N/mm²";
				$rows[1][]                  = "$count,$i %";
				$rows[2][]                  = 'R9 - R10';
			}
			// The columns in another order than the colours, another in each collection.
			$at = range( 0, $count );
			usort( $at, static fn( $x, $y ) => strcmp( md5( "$id$x" ), md5( "$id$y" ) ) );
			$turn   = static fn( $list ) => array_map( static fn( $i ) => $list[ $i ], $at );
			$sets[] = $project( 'collection', array( 'id' => $id, 'slug' => $id, 'colours' => $tones, 'technical' => array( 'columns' => $turn( $heads ), 'rows' => array(
				array( 'label' => $text( 'Υδαταπορρόφηση', 'Water absorption' ), 'norm' => 'EN 13748-1', 'values' => $turn( $rows[1] ) ),
				array( 'label' => $text( 'Αντοχή σε κάμψη', 'Flexion resistance' ), 'norm' => 'EN 13748-1', 'values' => $turn( $rows[0] ) ),
				array( 'label' => $text( 'Κατάταξη', 'Classification of anti slip properties' ), 'norm' => 'DIN 51130', 'values' => $turn( $rows[2] ) ),
			) ) ) + $stone )['card'];
		}
		$sets[] = $project( 'collection', $real )['card'];
		foreach ( $real['colours'] as $i => $colour ) {
			$told['euval-matheria'][ $colour['id'] ] = array( $real['technical']['rows'][0]['values'][ $i + 1 ], $real['technical']['rows'][2]['values'][ $i + 1 ] );
		}
		$cards = array_column( $sets, null, 'id' );
		$all   = array();
		foreach ( $sets as $set ) {
			foreach ( $set['colours'] as $colour ) {
				$all[] = array( $set['id'], $colour['id'] );
			}
		}
		afd_same( 51, count( $all ) );
		$pairs = 0;
		foreach ( $all as $i => $one ) {
			foreach ( $all as $j => $two ) {
				$found = afoideli_lcat_pair( $sets, array( 'of' => $one[0], 'a' => $one[1], 'with' => $two[0], 'b' => $two[1] ) );
				if ( $i === $j ) {
					afd_same( true, $found[0] === $one && $found[1] !== $one );
					continue;
				}
				++$pairs;
				afd_same( array( $one, $two ), $found );
				$rows = afoideli_lcat_pair_rows( $cards[ $one[0] ], $one[1], $cards[ $two[0] ], $two[1] );
				if ( $one[0] === $two[0] ) {
					afd_same( 'euval-matheria' === $one[0] ? 6 : 3, count( $rows ) );
				} else {
					afd_same( 2, count( $rows ) );
					$by = array_column( $rows, 'values', 'label' );
					afd_same( array( $told[ $one[0] ][ $one[1] ][0], $told[ $two[0] ][ $two[1] ][0] ), $by['Αντοχή σε κάμψη'] );
					afd_same( array( $told[ $one[0] ][ $one[1] ][1], $told[ $two[0] ][ $two[1] ][1] ), $by['Υδαταπορρόφηση'] );
				}
			}
		}
		afd_same( 1275 * 2, $pairs );
	},
	'82.90 KREOS beside 83.10 KOREN: the three measurements of EN 13748-1, and nothing else both tables hold' => static function () use ( $project, $stone ) {
		$real  = json_decode( file_get_contents( dirname( __DIR__, 2 ) . '/content/collections/euval-matheria.json' ), true );
		$rows  = $real['technical']['rows'];
		$own   = static fn( $row, $value ) => array( 'values' => array( $value ) ) + $row;
		$kreos = array( 'id' => 'fx-frag', 'slug' => 'fx-frag', 'colours' => array( array( 'id' => 'kreos', 'name' => 'KREOS', 'note' => array( 'el' => '82.90', 'en' => '82.90' ), 'swatch' => null ) ),
			'technical' => array( 'columns' => array( '82.90 KREOS' ), 'rows' => array( $own( $rows[0], '8,0 N/mm²' ), $own( $rows[1], '17,3 cm³/ 50 cm²' ), $own( $rows[2], '3,3 %' ), $own( $rows[3], 'R9 - R10 - R11' ), $own( $rows[4], 'A1fl NOT FLAMMABLE' ), $own( $rows[5], '2.600 kg/m³' ) ) ) ) + $stone;
		foreach ( array( 'el', 'en' ) as $lang ) {
			$one = $project( 'collection', $kreos, $lang )['card'];
			$two = $project( 'collection', $real, $lang )['card'];
			afd_same( array( array( '8,0 N/mm²', '7,7 N/mm²' ), array( '17,3 cm³/ 50 cm²', '16,3 cm³/ 50 cm²' ), array( '3,3 %', '3,7 %' ) ), array_map( static fn( $row ) => str_replace( "\u{00A0}", ' ', $row['values'] ), afoideli_lcat_pair_rows( $one, 'kreos', $two, 'koren' ) ) );
			afd_same( array( 'EN 13748-1' ), array_values( array_unique( array_column( afoideli_lcat_pair_rows( $two, 'koren', $one, 'kreos' ), 'norm' ) ) ) );
		}
		// Another standard, another unit, a value that is missing, or a property printed twice: not compared.
		foreach ( array( array( 'norm' => 'EN 999' ), array( 'values' => array( '8,0 kN' ) ), array( 'values' => array( '' ) ), array( 'norm' => '' ) ) as $other ) {
			$odd                      = $kreos;
			$odd['technical']['rows'] = array( $other + $kreos['technical']['rows'][0] );
			afd_same( array(), afoideli_lcat_pair_rows( $project( 'collection', $odd )['card'], 'kreos', $project( 'collection', $real )['card'], 'koren' ) );
		}
		$twice                        = $kreos;
		$twice['technical']['rows'][] = $kreos['technical']['rows'][0];
		afd_same( 2, count( afoideli_lcat_pair_rows( $project( 'collection', $twice )['card'], 'kreos', $project( 'collection', $real )['card'], 'koren' ) ) );
		unset( $kreos['technical'] );
		afd_same( array(), afoideli_lcat_pair_rows( $project( 'collection', $kreos )['card'], 'kreos', $project( 'collection', $real )['card'], 'koren' ) );
	},
	'an address names two mixes; what it does not name falls to the first, or the next, and never to one mix twice' => static function () {
		$sets = array( array( 'id' => 'one', 'colours' => array( array( 'id' => 'a' ), array( 'id' => 'b' ) ) ), array( 'id' => 'two', 'colours' => array( array( 'id' => 'b' ), array( 'id' => 'c' ), array( 'id' => 'd' ) ) ), array( 'id' => 'nil', 'colours' => array() ) );
		$pair = static fn( $query ) => implode( ' ', array_map( static fn( $side ) => implode( '.', $side ), afoideli_lcat_pair( $sets, $query ) ) );
		afd_same( 'one.a one.b', $pair( array() ) );
		afd_same( 'two.d two.b', $pair( array( 'a' => 'd', 'b' => 'b' ) ) ); // Both stand in the second: no collection was named.
		afd_same( 'one.b two.c', $pair( array( 'a' => 'b', 'b' => 'c', 'of' => 'one', 'with' => 'two' ) ) );
		afd_same( 'one.b two.b', $pair( array( 'a' => 'one.b', 'b' => 'two.b' ) ) );
		afd_same( 'two.c two.d', $pair( array( 'of' => 'two', 'a' => 'c' ) ) );
		afd_same( 'two.b two.c', $pair( array( 'of' => 'two' ) ) );
		afd_same( 'one.a one.b', $pair( array( 'of' => 'one', 'a' => 'a', 'b' => 'a' ) ) );
		afd_same( 'one.a one.b', $pair( array( 'of' => 'one', 'a' => 'a', 'b' => 'd' ) ) );
		afd_same( 'one.a one.b', $pair( array( 'of' => '<x>', 'a' => 'q.q.q', 'with' => 'nil', 'b' => 'a' ) ) );
		afd_same( null, afoideli_lcat_pair( array( array( 'id' => 'one', 'colours' => array( array( 'id' => 'a' ) ) ) ), array() ) );
		afd_same( null, afoideli_lcat_pair( array(), array( 'a' => 'a' ) ) );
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
		afd_same( array( array( 'towels', 'Πετσετοθήκες', 'towels' ) ), $project( 'product', $rail )['rows'][0]['line'] );
		afd_same( array( array( 'rails', 'Towel holders', 'rails' ) ), $project( 'product', $rail, 'en' )['rows'][0]['kind'] );
	},
	'the real accessories: 29 products in seven groups and fourteen types, each once, with a collection or without (D-229)' => static function () use ( $definition, $accessories ) {
		list( $records, $context ) = $accessories();
		$counts = array( 'line' => array(), 'kind' => array(), 'set' => array(), 'maker' => array() );
		foreach ( $records as $record ) {
			$found = call_user_func( $definition['project'], 'product', $record, 'en', $context );
			afd_same( 1, count( $found['rows'] ), $record['id'] );
			afd_same( '', afoideli_lcat_review( 'product', $record, $context ) );
			foreach ( $counts as $facet => $held ) {
				$key                      = $found['rows'][0][ $facet ][0][0] ?? 'none';
				$counts[ $facet ][ $key ] = ( $held[ $key ] ?? 0 ) + 1;
			}
		}
		array_walk( $counts, static function ( &$held ) { ksort( $held ); } );
		afd_same( 29, count( $records ) );
		afd_same( array( 'basin' => 5, 'handles' => 2, 'hooks' => 2, 'storage' => 4, 'towels' => 5, 'wastes' => 2, 'wc' => 9 ), $counts['line'] );
		afd_same( array( 'bins' => 1, 'brushes' => 3, 'containers' => 2, 'cups' => 2, 'dishes' => 1, 'dispensers' => 2, 'handles' => 2, 'hooks' => 2, 'paper' => 4, 'plates' => 2, 'rails' => 5, 'traps' => 1, 'trays' => 1, 'wastes' => 1 ), $counts['kind'] );
		afd_same( array( 'decor-walther-brownie' => 4, 'decor-walther-crystal' => 3, 'decor-walther-stone' => 3, 'none' => 19 ), $counts['set'] );
		afd_same( array( 'decor-walther' => 10, 'zucchetti' => 19 ), $counts['maker'] );
	},
	'a type is known by its words: a toothbrush cup is no brush, a handle for a shower box no box; one that none knows is named for review' => static function () use ( $text, $context, $project ) {
		$at = static fn( string $type ) => afoideli_lcat_piece( array( 'type' => array( 'el' => 'α', 'en' => $type ) ), 'accessories' )['kind'] ?? null;
		foreach ( array( 'Toothbrush cup' => 'cups', 'Tooth brush holder' => 'cups', 'Toilet Brush Set' => 'brushes', 'WC brush set, wall mounted' => 'brushes', 'Double toilet-paper holder' => 'paper', 'Toilet paper holder' => 'paper', 'Toilet roll holder' => 'paper', 'Handle for shower box with internal knob' => 'handles', 'Kleenex box' => 'containers', 'Trash can' => 'bins', 'Waste bin' => 'bins', 'Pop-up waste' => 'wastes', 'Towel hook' => 'hooks', 'Magnifying mirror' => null, '' => null ) as $type => $kind ) {
			afd_same( $kind, $at( $type ), $type );
		}
		$odd   = array( 'id' => 'fx-9', 'slug' => 'fx-9', 'name' => 'ZX900', 'brand' => 'fx', 'category' => 'accessories', 'type' => $text( 'Καθρέπτης', 'Magnifying mirror' ) );
		$found = $project( 'product', $odd );
		afd_same( array( array( 'accessories' ), false, false ), array( $found['subs'], isset( $found['rows'][0]['line'] ), isset( $found['rows'][0]['kind'] ) ) );
		afd_same( 'fx-9 (Magnifying mirror)', afoideli_lcat_review( 'product', $odd, $context ) );
	},
	'every real finish has the families the approved design gave it, and the four it left without one have none' => static function () use ( $accessories ) {
		$html = file_get_contents( dirname( __DIR__, 2 ) . '/docs/design/proposals/catalogue-category/accessories/en.html' );
		preg_match_all( '/<option\b([^>]*)>([^<]*)</', $html, $options, PREG_SET_ORDER );
		$told = array();
		foreach ( $options as $option ) {
			preg_match( '/data-finishes="([^"]*)"/', $option[1], $keys );
			$told[ html_entity_decode( trim( $option[2] ) ) ] = array_values( array_filter( explode( ' ', $keys[1] ) ) );
		}
		$rows  = 0;
		$bare  = array();
		$linked = 0;
		foreach ( $accessories()[0] as $record ) {
			foreach ( $record['finishes'] as $finish ) {
				++$rows;
				$linked += is_int( $finish['image'] ?? null ) ? 1 : 0;
				$name    = afoideli_listing_text( $finish['name'], 'en' );
				$found   = afoideli_lcat_finish_families( $name );
				$expect  = $told[ $name ];
				sort( $found );
				sort( $expect );
				afd_same( $expect, $found, $name );
				if ( array() === $found ) {
					$bare[ $name ] = true;
				}
			}
		}
		afd_same( array( 317, 221, 101 ), array( $rows, $linked, count( $told ) ) );
		afd_same( array( 'Glossy Gesso', 'Pearl Cipria', 'Pearl Chili', 'Matt Mirto' ), array_keys( $bare ) );
	},
	'a card opens on the first finish of a family, with its own code and photograph; without a photograph it has none' => static function () use ( $definition, $accessories ) {
		list( $records, $context ) = $accessories();
		$card = static fn( string $id ) => call_user_func( $definition['project'], 'product', $records[ $id ], 'en', $context )['card'];
		$hook = $card( 'zucchetti-zaf150' )['finishes'];
		afd_same( array( 'PVD Brushed British Gold', 'ZAF150.XP31', 'cod=ZAF150.XP31', '/media/zucchetti/zucchetti-zaf150/zaf150-xp31.webp' ), array( $hook['gold']['name'], $hook['gold']['code'], $hook['gold']['query'], $hook['gold']['picture']['src'] ) );
		// The first picture of a gallery is a picture too.
		afd_same( array( 'ZAF150.X', '/media/zucchetti/zucchetti-zaf150/zaf150-x.webp' ), array( $hook['steel']['code'], $hook['steel']['picture']['src'] ) );
		$bare = $records['zucchetti-zaf126'];
		$bare['finishes'] = array_values( array_filter( $bare['finishes'], static fn( $finish ) => 'xsp21' !== $finish['id'] ) );
		$bare = afoideli_lcat_finishes( $bare, 'en' )['finishes']['brown'];
		afd_same( array( 'PVD Brushed Chocolate', 'ZAF126.XP21', null ), array( $bare['name'], $bare['code'], $bare['picture'] ) );
		// A leading zero stays; a width is no finish; many combinations are one model.
		afd_same( array( '0975054', array( 'chrome', 'white', 'steel', 'black' ) ), array( $card( 'decor-walther-accessories-stone-hte' )['finishes']['chrome']['code'], array_keys( $card( 'decor-walther-accessories-stone-hte' )['finishes'] ) ) );
		afd_same( array( 36, 1 ), array( count( $records['decor-walther-accessories-kr-tab']['finishes'] ), count( call_user_func( $definition['project'], 'product', $records['decor-walther-accessories-kr-tab'], 'el', $context )['rows'] ) ) );
		$gone = $records['zucchetti-zaf150'];
		$gone['finishes'][2]['status'] = 'unavailable';
		afd_same( 'ZAF150.XP41', afoideli_lcat_finishes( $gone, 'en' )['finishes']['gold']['code'] );
	},
	'the order: the kinds in turn, and a product without a photograph last' => static function () use ( $definition, $project, $trap, $rail, $plain ) {
		$sorts = array();
		foreach ( array( $trap, $rail, $plain ) as $record ) {
			$sorts[ $record['id'] ] = $project( 'product', $record )['sort'];
		}
		afd_same( array( 'fx-2', 'fx-1', 'fx-3' ), call_user_func( $definition['rank'], array( 'product' => $sorts ), 'el' )['product'] );
	},
	'a collection listed in a second category stands there too, once, on that page alone, with a row for each documented variant (D-228)' => static function () use ( $picture, $definition ) {
		$photo   = static fn( string $src ) => array( 'src' => $src, 'width' => 9, 'height' => 9, 'alt' => array( 'el' => 'α', 'en' => 'a' ), 'rights' => 'cleared' );
		$finish  = static fn( string $name, int $image, string $status = 'documented' ) => array( 'id' => strtolower( $name ), 'name' => $name, 'status' => $status, 'image' => $image );
		$screen  = array( 'id' => 'fx-screen', 'slug' => 'fx-screen', 'name' => 'Screen', 'brand' => 'fx', 'category' => 'tiles', 'sub' => 'stone', 'alsoIn' => array( 'shading' ), 'media' => $picture( '/m/room.webp' ) );
		$base    = array( 'brand' => 'fx', 'collection' => 'fx-screen', 'category' => 'tiles', 'gallery' => array( $photo( '/m/a.webp' ), $photo( '/m/b.webp' ) ) );
		$deep    = array( 'id' => 'fx-deep', 'slug' => 'fx-deep', 'name' => 'Deep', 'formats' => array( array( 'format' => '10x20x10 cm / 4”x8”x4”', 'codes' => array( 'sand' => '1', 'cotto' => '2' ) ) ), 'finishes' => array( $finish( 'Sand', 0 ), $finish( 'Cotto', 1 ), $finish( 'Grey', 1 ) ) ) + $base;
		$thin    = array( 'id' => 'fx-thin', 'slug' => 'fx-thin', 'name' => 'Thin', 'formats' => array( array( 'format' => '6x20x10,5 cm', 'codes' => array( 'sand' => '3' ) ) ), 'finishes' => array( $finish( 'Sand', 0 ) ) ) + $base;
		$source  = new Afd_Test_Source( array( 'brand' => array( array( 'id' => 'fx', 'name' => 'Fx' ) ), 'collection' => array( $screen ), 'product' => array( $thin, $deep ) ) );
		$context = call_user_func( $definition['prepare'], $source, 'catalogue-category' );
		$found   = call_user_func( $definition['project'], 'collection', $screen, 'el', $context );
		afd_same( array( 'shading' ), $found['subs'] );
		afd_same( array( 'shading', 'tiles', '/m/room.webp' ), array( $found['card']['category'], $found['card']['filed'], $found['card']['picture']['src'] ) );
		afd_same( array( 'cod=1', 'cod=2', 'cod=3' ), array_column( $found['card']['variants'], 'query' ) );
		afd_same( array( "6\u{00A0}×\u{00A0}20\u{00A0}×\u{00A0}10,5\u{00A0}cm", '6x20x10.5' ), array( $found['rows'][2]['size'][0][1], $found['rows'][2]['size'][0][0] ) );
		afd_same( 'cod=3', afoideli_lcat_match( $found['card']['variants'], array( 'sand' ), array( '6x20x10.5' ) )['query'] );
		afd_same( null, afoideli_lcat_match( $found['card']['variants'], array( 'cotto' ), array( '6x20x10.5' ) ) );
	},
	'a module\'s size is its three centimetres, whatever stands between them; a tile\'s two are none' => static function () {
		afd_same( '33x33x10', afoideli_listing_module( '33·33·10 cm (13’’·13’’·4’’)', 'el' )[0] );
		afd_same( '11.2x11.2x4.5', afoideli_listing_module( '11,2x11,2x4,5 cm / 4.3”x4.3”x1.8”', 'en' )[0] );
		afd_same( null, afoideli_listing_module( '60x120 cm', 'el' ) );
	},
	'a mirror has one kind, by its evidence: a cabinet, a shelf, a decorative piece, else its one way of mounting (D-233)' => static function () {
		$kind = static fn( ?array $mirror ) => afoideli_listing_mirror_kind( null === $mirror ? array() : array( 'mirror' => $mirror ) );
		afd_same( 'cabinet', $kind( array( 'storage' => 'cabinet', 'decorative' => true, 'mounting' => 'wall' ) ) );
		afd_same( 'shelf', $kind( array( 'storage' => 'shelf', 'decorative' => true, 'mounting' => 'ceiling' ) ) );
		afd_same( 'decorative', $kind( array( 'decorative' => true, 'mounting' => 'wall' ) ) );
		afd_same( 'ceiling', $kind( array( 'versions' => array( array( 'mounting' => 'ceiling' ), array() ) ) ) );
		afd_same( '', $kind( array( 'versions' => array( array( 'mounting' => 'ceiling' ), array( 'mounting' => 'wall' ) ) ) ) );
		afd_same( '', $kind( array( 'shape' => 'round' ) ) );
		afd_same( '', $kind( null ) );
		afd_same( array( 'Τοίχου', 'Οροφής', 'Με ερμάριο', 'Με ράφι', 'Διακοσμητικοί' ), array_column( array_values( AFOIDELI_LISTING_PIECES['mirrors'] ), 'el' ) );
		afd_same( array( 'Wall mirrors', 'Ceiling mirrors', 'Mirror cabinets', 'With shelf', 'Decorative' ), array_column( array_values( AFOIDELI_LISTING_PIECES['mirrors'] ), 'en' ) );
	},
	'a mirror\'s width is compared in millimetres, each bound its own group\'s, and printed as documented (D-233)' => static function () {
		$band = static fn( $value, string $unit ) => afoideli_listing_mirror_band( afoideli_listing_mirror_mm( array( 'value' => $value, 'unit' => $unit ) ) );
		afd_same( array( 'small', 'medium', 'medium', 'large', 'large', 'wide' ), array( $band( 50, 'cm' ), $band( 500.5, 'mm' ), $band( 700, 'mm' ), $band( 70.1, 'cm' ), $band( 90, 'cm' ), $band( 901, 'mm' ) ) );
		afd_same( null, afoideli_listing_mirror_mm( null ) );
		$of = static fn( array $sizes, string $lang ) => str_replace( "\u{00A0}", ' ', afoideli_lcat_mirror_width( array( 'mirror' => array( 'versions' => array_map( static fn( $size ) => array( 'size' => $size ), $sizes ) ) ), $lang ) );
		$cm = static fn( $value, string $what = 'width' ) => array( 'of' => $what, 'value' => $value, 'unit' => 'cm' );
		afd_same( '95,5 cm', $of( array( $cm( 95.5 ), $cm( 95.5 ) ), 'el' ) );
		afd_same( 'Ø 90 cm', $of( array( $cm( 90, 'diameter' ) ), 'en' ) );
		afd_same( '40, 60, 80 cm', $of( array( $cm( 80 ), $cm( 40 ), $cm( 60 ) ), 'en' ) );
		afd_same( '40–100 cm', $of( array( $cm( 80 ), $cm( 40 ), $cm( 60 ), $cm( 100 ) ), 'en' ) );
	},
	'a mirror has a row for each documented version; what its maker leaves out is in none; a collection without a model is one of the models (D-233)' => static function () use ( $picture, $definition, $text ) {
		$cleared = $picture( '/m/mirror.webp' );
		$cleared['card']['rights'] = 'cleared';
		$range   = array( 'id' => 'fx-lit', 'slug' => 'fx-lit', 'name' => 'Lit', 'brand' => 'fx', 'category' => 'mirrors', 'media' => $picture( '/m/uncleared.webp' ) );
		$print   = array( 'id' => 'fx-print', 'slug' => 'fx-print', 'name' => 'Print', 'brand' => 'fx', 'category' => 'mirrors', 'media' => $cleared, 'mirror' => array( 'decorative' => true ), 'codes' => array( 'codes' => array( array( 'code' => 'p1' ), array( 'code' => 'P1W' ) ) ) );
		$bath    = array( 'id' => 'fx-set', 'slug' => 'fx-set', 'name' => 'Set', 'brand' => 'fx', 'category' => 'furniture' );
		$one     = array( 'id' => 'fx-lit-1', 'slug' => 'fx-lit-1', 'name' => 'One', 'brand' => 'fx', 'collection' => 'fx-lit', 'type' => $text( 'Καθρέπτης', 'Mirror' ), 'media' => $cleared, 'mirror' => array( 'shape' => 'round', 'mounting' => 'wall', 'versions' => array( array( 'lighting' => 'led', 'size' => array( 'of' => 'width', 'value' => 50.5, 'unit' => 'cm' ) ), array( 'frame' => array( 'wood', 'metal' ) ) ) ) );
		$vanity  = array( 'id' => 'fx-vanity', 'slug' => 'fx-vanity', 'name' => 'Vanity with mirror', 'brand' => 'fx', 'collection' => 'fx-set', 'type' => $text( 'Έπιπλο με καθρέπτη', 'Cabinet with mirror' ) );
		$context = call_user_func( $definition['prepare'], new Afd_Test_Source( array( 'brand' => array( array( 'id' => 'fx', 'name' => 'Fx' ) ), 'collection' => array( $range, $print, $bath ), 'product' => array( $one, $vanity ) ) ), 'catalogue-category' );
		$project = static fn( string $kind, array $record, string $lang = 'el' ) => call_user_func( $definition['project'], $kind, $record, $lang, $context );
		$keys    = static fn( array $row ) => array_map( static fn( $values ) => implode( '+', array_column( $values, 0 ) ), $row );
		$found   = $project( 'product', $one );
		afd_same( array(
			array( 'maker' => 'fx', 'set' => 'fx-lit', 'line' => 'wall', 'shape' => 'round', 'mount' => 'wall', 'light' => 'led', 'width' => 'medium' ),
			array( 'maker' => 'fx', 'set' => 'fx-lit', 'line' => 'wall', 'shape' => 'round', 'mount' => 'wall', 'frame' => 'wood+metal' ),
		), array_map( $keys, $found['rows'] ) );
		afd_same( 'Πάνω από 50 έως 70 cm', $found['rows'][0]['width'][0][1] );
		afd_same( array_map( $keys, $found['rows'] ), array_map( $keys, $project( 'collection', $range )['rows'] ) );
		afd_same( '', $project( 'collection', $range )['card']['picture']['src'] );
		afd_same( null, $project( 'reference', $range ) );
		$alone = $project( 'reference', $print );
		afd_same( array( array( 'maker' => 'fx', 'set' => 'fx-print', 'line' => 'decorative' ) ), array_map( $keys, $alone['rows'] ) );
		afd_same( array( 2, 'Διακοσμητικοί', '/m/mirror.webp' ), array( $alone['card']['codes'], $alone['card']['kind'], $alone['card']['picture']['src'] ) );
		afd_same( null, $project( 'reference', $bath ) );
		afd_same( false, in_array( 'mirrors', $project( 'product', $vanity )['subs'], true ) );
	},
);
