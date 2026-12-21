<?php
/**
 * The general families of the category filters (the plugin's inc/listing/groups.php, D-209).
 */

return array(
	'a colour goes to the family the owner named: burgundy is red, emerald is green' => static function () {
		foreach ( array( 'Burgundy Red' => 'red', 'Emerald' => 'green', 'Bianco' => 'white', 'Nero' => 'black', 'Walnut' => 'wood', 'Noce Canaletto' => 'wood' ) as $name => $family ) {
			afd_same( $family, afoideli_listing_colour_family( null, $name ), $name );
		}
	},
	'a measured sample wins over the name, and a name that says no one hue has no family' => static function () {
		$known = json_decode( (string) file_get_contents( dirname( __DIR__, 2 ) . '/web/wp-content/plugins/afoideli-core/inc/listing/colour-families.json' ), true );
		$src   = (string) array_search( 'blue', $known, true );
		afd_true( '' !== $src, 'the file has a blue sample' );
		afd_same( 'blue', afoideli_listing_colour_family( $src, 'Emerald' ) );
		afd_same( '', afoideli_listing_colour_family( null, 'Black & White' ) );
		afd_same( '', afoideli_listing_colour_family( null, 'Zeta 04' ) );
		afd_same( null, afoideli_listing_group( AFOIDELI_LISTING_COLOURS, '', 'el' ) );
	},
	'every measured sample is in a family the filter has' => static function () {
		$known = json_decode( (string) file_get_contents( dirname( __DIR__, 2 ) . '/web/wp-content/plugins/afoideli-core/inc/listing/colour-families.json' ), true );
		afd_same( array(), array_values( array_diff( array_unique( $known ), array_keys( AFOIDELI_LISTING_COLOURS ) ) ) );
	},
	'a size goes by its longest side; a long narrow piece is a plank' => static function () {
		foreach ( array( '10x10 cm' => 'small', '20x20 cm' => 'small', '7.5x30 cm' => 'medium', '60x60 cm' => 'medium', '60x120 cm' => 'large', '20x120 cm' => 'plank', '120x120 cm' => 'large', '120x278 cm' => 'slab', '33x120x3 cm' => 'plank', 'mosaic' => '' ) as $size => $family ) {
			afd_same( $family, afoideli_listing_size_family( $size ), $size );
		}
	},
	'a surface and a metal go by the words of their names' => static function () {
		foreach ( array( 'Matte' => 'matt', 'Glossy' => 'gloss', 'Grip R11' => 'grip', 'Silk' => 'satin', 'Zeta' => '' ) as $name => $family ) {
			afd_same( $family, afoideli_listing_worded_family( AFOIDELI_LISTING_SURFACES, $name ), $name );
		}
		foreach ( array( 'Chrome' => 'chrome', 'Brushed Black Chrome' => 'black', 'Matt Gold' => 'gold', 'Raw Metal' => '' ) as $name => $family ) {
			afd_same( $family, afoideli_listing_worded_family( AFOIDELI_LISTING_METALS, $name ), $name );
		}
	},
	'a sanitary piece is one of the general kinds the owner asked for' => static function () {
		$piece = static function ( $kind, $mounting, $type = '' ) {
			return afoideli_listing_piece_families( array( 'kind' => $kind, 'mounting' => $mounting, 'type' => $type ), 'sanitary' );
		};
		afd_same( array( 'wc-wall' ), $piece( 'wc', array( 'wall-hung', 'back-to-wall' ) ) );
		afd_same( array( 'wc-floor' ), $piece( 'wc', array( 'back-to-wall' ) ) );
		afd_same( array( 'bidet-floor' ), $piece( 'bidet', array( 'floor-standing' ) ) );
		afd_same( array( 'basin-top', 'basin-wall' ), $piece( 'basin', array( 'countertop', 'wall-hung' ) ), 'two mountings, both kinds' );
		afd_same( array( 'basin-cabinet' ), $piece( null, null, 'Cabinet with washbasin' ) );
		afd_same( array(), $piece( 'wc', null ), 'a mounting the record does not say is not guessed' );
	},
	'a tap is of the uses its record names; wall and floor only where its type says so' => static function () {
		afd_same( array( 'basin' ), afoideli_listing_tap_families( array( 'use' => array( 'basin' ), 'type' => 'Basin mixer' ) ) );
		afd_same( array( 'basin-wall' ), afoideli_listing_tap_families( array( 'use' => array( 'basin' ), 'type' => 'Wall-mounted basin mixer' ) ) );
		afd_same( array( 'head' ), afoideli_listing_tap_families( array( 'use' => array( 'shower' ), 'type' => 'Shower head' ) ) );
		afd_same( array( 'accessory' ), afoideli_listing_tap_families( array( 'type' => 'Towel holder' ) ) );
	},
);
