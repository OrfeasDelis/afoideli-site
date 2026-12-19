<?php
/**
 * The picture widths (D-121): which smaller copies of a store picture exist and their addresses, by the rule of
 * inc/pictures.json, the one file npm run media:widths reads to make them (scripts/lib/media/widths.ts). Pure
 * functions, no WordPress: tests/php/pictures.test.php and tests/scripts/media/widths.test.ts hold the two sides in
 * step. Nothing here looks anything up at a request: a candidate's address comes from the picture's own address and
 * width alone.
 *
 * @package afoideli
 */

/**
 * The rule, read once.
 *
 * @return array{widths: int[], smaller: float, always: int[], unknownWidth: int}
 */
function afoideli_picture_rule() {
	static $rule = null;
	if ( null === $rule ) {
		$data = json_decode( (string) file_get_contents( __DIR__ . '/pictures.json' ), true );
		$rule = array(
			'widths'       => array_map( 'intval', $data['widths'] ),
			'smaller'      => (float) $data['smaller'],
			'always'       => array_map( 'intval', $data['always'] ),
			'unknownWidth' => (int) $data['unknownWidth'],
		);
	}
	return $rule;
}

/**
 * The widths made from a picture of this width by resizing it: those at most `smaller` times its width.
 *
 * @param int $width The picture's own width in pixels.
 * @return int[]
 */
function afoideli_picture_widths( $width ) {
	$rule = afoideli_picture_rule();
	$made = array();
	foreach ( $rule['widths'] as $candidate ) {
		if ( $width > 0 && $candidate <= $rule['smaller'] * $width ) {
			$made[] = $candidate;
		}
	}
	return $made;
}

/**
 * A width's address: `.w<width>` inserted before the extension of the picture's address (a path or a whole URL).
 *
 * @param string $address The picture's address.
 * @param int    $width   The width.
 * @return string
 */
function afoideli_picture_width_address( $address, $width ) {
	return (string) preg_replace( '/\.([A-Za-z0-9]+)$/', '.w' . (int) $width . '.$1', $address );
}

/**
 * Whether a record's picture path is a picture of the store, which has widths: an address under /media/ with an
 * extension.
 *
 * @param mixed $src A record's picture path.
 * @return bool
 */
function afoideli_picture_has_widths( $src ) {
	return is_string( $src ) && 1 === preg_match( '#^/media/[^?\#]+\.[A-Za-z0-9]+$#', $src );
}

/**
 * The srcset of a store picture: each width made from it and the picture itself, each with its width; where the page
 * does not know the picture's width (0), the widths every picture has and the picture as `unknownWidth`. "" for a
 * picture that is not the store's, or that has no width smaller than itself.
 *
 * @param string $src   The record's path ("/media/…").
 * @param string $url   The picture's address as the page prints it (the store's origin and the path).
 * @param int    $width The picture's own width, or 0 when the record does not give it.
 * @return string
 */
function afoideli_picture_srcset( $src, $url, $width ) {
	if ( ! afoideli_picture_has_widths( $src ) || '' === $url ) {
		return '';
	}
	$rule  = afoideli_picture_rule();
	$width = (int) $width;
	$made  = $width > 0 ? afoideli_picture_widths( $width ) : $rule['always'];
	if ( array() === $made ) {
		return '';
	}
	$parts = array();
	foreach ( $made as $candidate ) {
		$parts[] = afoideli_picture_width_address( $url, $candidate ) . ' ' . $candidate . 'w';
	}
	$parts[] = $url . ' ' . ( $width > 0 ? $width : $rule['unknownWidth'] ) . 'w';
	return implode( ', ', $parts );
}
