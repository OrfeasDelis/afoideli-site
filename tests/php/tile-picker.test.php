<?php
/**
 * How the tile picker reads what a maker prints (the theme's inc/tile-picker.php, D-221): a size with its inches, its
 * shape and its qualifier; the colours a decor's finish names, in their order.
 */

// The two functions of inc/family.php the file calls, which needs WordPress itself.
if ( ! function_exists( 'afoideli_family_register' ) ) {
	function afoideli_family_register() {}
}
if ( ! function_exists( 'afoideli_family_key' ) ) {
	function afoideli_family_key( $text ) {
		return trim( (string) preg_replace( '/[^a-z0-9.]+/', '-', strtolower( (string) $text ) ), '-' );
	}
}
require_once dirname( __DIR__, 2 ) . '/web/wp-content/themes/afoideli/inc/tile-picker.php';
$size = static function ( string $format, string $lang = 'el', string $shape = '' ): array {
	$read = afoideli_picker_size( $format, $lang, $shape );
	return array( str_replace( "\u{00A0}", ' ', $read['full'] ), $read['kind'], $read['shape'], $read['w'] + 0.0, $read['h'] + 0.0 );
};
$names = array( 'cotone' => 'cotone', 'mattone' => 'mattone', 'rosato' => 'rosato', 'raw-white' => 'raw-white' );

return array(
	'a size: the inches repeat it and are not shown; the decimals are the language\'s' => function () use ( $size ) {
		afd_same( array( '60×120 cm', '', '', 60.0, 120.0 ), $size( "60x120\u{00A0}cm" ) );
		afd_same( array( '60×120 cm', 'Grip', '', 60.0, 120.0 ), $size( '60x120 - 24"x48" Grip' ) );
		afd_same( array( '22,5×39,5 cm', '', '', 22.5, 39.5 ), $size( '22,5x39,5 - 8 7/8"x15 1/2"' ) );
		afd_same( array( '22.5×39.5 cm', '', '', 22.5, 39.5 ), $size( '22,5x39,5 - 8 7/8"x15 1/2"', 'en' ) );
		afd_same( array( '6,2×12,5 cm', '', '', 6.2, 12.5 ), $size( '6,2x12,5 cm / / 2.5”x5”' ) );
		afd_same( array( '15×15 cm', '', '', 15.0, 15.0 ), $size( '15·15 cm (6”·6”)' ) );
		afd_same( array( '10×20×10 cm', '', '', 10.0, 20.0 ), $size( '10x20x10 cm / 4”x8”x4”' ) );
	},
	'the maker\'s other words stay: a cut, a line, a body'                             => function () use ( $size ) {
		afd_same( array( '11×22 cm', 'Halo M', '', 11.0, 22.0 ), $size( 'Halo M: 11x22 cm / 4.3"x8.6"' ) );
		afd_same( array( '160×320 cm', 'Glazed porcelain stoneware', '', 160.0, 320.0 ), $size( 'Glazed porcelain stoneware: 160x320 cm' ) );
		afd_same( array( '20×20 cm', 'Grip', '', 20.0, 20.0 ), $size( '20x20 - 8”x8” GRIP' ) );
	},
	'a format without two dimensions is a name, and its variants are its kinds'        => function () use ( $size ) {
		afd_same( array( 'Modulo 120', 'Grip Heritage', '', 0.0, 0.0 ), $size( 'modulo 120 Grip Heritage' ) );
		afd_same( afoideli_picker_size( 'MODULO 120', 'el' )['key'], afoideli_picker_size( 'modulo 120 Grip', 'el' )['key'] );
	},
	'a shape: the record\'s first, else the word the maker prints'                     => function () use ( $size ) {
		afd_same( array( '22×20 cm', '', 'hexagon', 22.0, 20.0 ), $size( "Esagono 22x20\u{00A0}cm" ) );
		afd_same( array( '20×23 cm', 'Petra Hexagon', 'hexagon', 20.0, 23.0 ), $size( 'Petra Hexagon: 20x23 cm / 8"x9"' ) );
		afd_same( array( '10,8×12,4 cm', '', 'hexagon', 10.8, 12.4 ), $size( '10.8x12.4 cm / 4"x5"', 'el', 'hexagon' ) );
		afd_true( afoideli_picker_size( 'Esagono 22x20 cm', 'el' )['key'] !== afoideli_picker_size( '22x20 cm', 'el' )['key'], 'a hexagon is not the rectangle of its size' );
	},
	'a decor\'s colours in the printed order, and the word that is left'               => function () use ( $names ) {
		afd_same( array( 'colours' => array( 'cotone', 'mattone' ), 'finish' => '' ), afoideli_picker_read_colours( 'Cotone-Mattone', $names ) );
		afd_same( array( 'colours' => array( 'mattone', 'cotone' ), 'finish' => '' ), afoideli_picker_read_colours( 'Mattone-Cotone', $names ) );
		afd_same( array( 'colours' => array( 'mattone' ), 'finish' => 'Mix' ), afoideli_picker_read_colours( 'Mattone Mix', $names ) );
		afd_same( array( 'colours' => array( 'raw-white' ), 'finish' => '' ), afoideli_picker_read_colours( 'Raw-White', $names ) );
		afd_same( array( 'colours' => array(), 'finish' => '' ), afoideli_picker_read_colours( 'Mattone-Oro', $names ) );
	},
	'a model finds its own column of the technical table by the heading\'s words, never by its place (D-228)' => function () {
		$reef = array( 'REEF', 'NARROW REEF' );
		afd_same( 0, afoideli_picker_model_column( $reef, 'Reef', 'Sand' ) );
		afd_same( 1, afoideli_picker_model_column( $reef, 'Reef Narrow', 'Sand' ) );
		$icon = array( 'IPN-UPN INOUT COTTO', 'IPN-UPN INOUT SAND' );
		afd_same( 1, afoideli_picker_model_column( $icon, 'UPN INOUT', 'Sand' ) );
		afd_same( 0, afoideli_picker_model_column( $icon, 'IPN INOUT', 'Cotto' ) );
		afd_same( null, afoideli_picker_model_column( $icon, 'IPN INOUT', 'Grey' ) );
		afd_same( 1, afoideli_picker_model_column( array( 'Value required', 'Emisferi' ), 'Emisferi', 'Beige' ) );
	},
);
