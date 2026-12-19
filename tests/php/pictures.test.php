<?php
/**
 * The picture widths (D-121, web/wp-content/themes/afoideli/inc/pictures.php): the theme's side of the rule of
 * inc/pictures.json, on small made-up pictures. tests/scripts/media/widths.test.ts holds the theme's answers to the
 * script's for every picture of the list.
 */

require_once dirname( __DIR__, 2 ) . '/web/wp-content/themes/afoideli/inc/pictures.php';

return array(
	'a width is made only where it is a fifth smaller'   => static function () {
		afd_same( array( 320, 640, 960, 1280 ), afoideli_picture_widths( 1600 ) );
		afd_same( array( 320, 640, 960 ), afoideli_picture_widths( 1599 ) );
		afd_same( array( 320, 640, 960 ), afoideli_picture_widths( 1200 ) );
		afd_same( array( 320 ), afoideli_picture_widths( 400 ) );
		afd_same( array(), afoideli_picture_widths( 399 ) );
		afd_same( array(), afoideli_picture_widths( 0 ) );
	},
	'a width sits beside its picture'                   => static function () {
		afd_same( '/media/x/y.w640.webp', afoideli_picture_width_address( '/media/x/y.webp', 640 ) );
		afd_same( 'https://s.example/media/x/a.b-c.w320.jpg', afoideli_picture_width_address( 'https://s.example/media/x/a.b-c.jpg', 320 ) );
	},
	'only the store has widths'                         => static function () {
		afd_true( afoideli_picture_has_widths( '/media/x/y.webp' ), 'a store picture' );
		afd_true( ! afoideli_picture_has_widths( 'https://elsewhere.example/y.webp' ), 'an address elsewhere' );
		afd_true( ! afoideli_picture_has_widths( '/wp-content/themes/afoideli/assets/img/logo.png' ), "the theme's own" );
		afd_true( ! afoideli_picture_has_widths( null ), 'none' );
		afd_same( '', afoideli_picture_srcset( '/wp-content/x.png', '/wp-content/x.png', 1600 ) );
	},
	'the srcset of a picture whose width is known'      => static function () {
		afd_same(
			'B/media/x/y.w320.webp 320w, B/media/x/y.w640.webp 640w, B/media/x/y.w960.webp 960w, B/media/x/y.webp 1200w',
			afoideli_picture_srcset( '/media/x/y.webp', 'B/media/x/y.webp', 1200 )
		);
		afd_same( '', afoideli_picture_srcset( '/media/x/y.webp', 'B/media/x/y.webp', 300 ) );
	},
	'the srcset of a picture whose width is not known'  => static function () {
		afd_same(
			'B/media/x/s.w320.webp 320w, B/media/x/s.w640.webp 640w, B/media/x/s.webp 1600w',
			afoideli_picture_srcset( '/media/x/s.webp', 'B/media/x/s.webp', 0 )
		);
	},
);
