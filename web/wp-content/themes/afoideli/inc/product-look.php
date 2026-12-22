<?php
/**
 * What every product page's look takes from its photographs (D-215): how its stage frames the piece, and the room of its
 * collection that closes the page. The tile, tap and sanitary products and the sheet of every other product use it. It
 * chooses among the record's own pictures and prints classes and measures; the sheet is assets/css/editorial.css.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/**
 * What scripts/piece-frames.mjs measured of a picture; null for one it did not, or that is no cut-out and no studio
 * photograph.
 *
 * @param string $url A picture's address, as afoideli_family_media() gives it.
 * @return array|null [ "c", left, top, width, height ] in thousandths, or [ "s", upper colour, lower colour, left, width ].
 */
function afoideli_look_frame( $url ) {
	static $frames = null;
	if ( null === $frames ) {
		$frames = include __DIR__ . '/piece-frames.php';
	}
	$base = afoideli_family_media_base();
	$src  = '' !== $base && str_starts_with( (string) $url, $base . '/' ) ? substr( $url, strlen( $base ) ) : (string) $url;
	return $frames[ $src ] ?? null;
}

/**
 * How a stage frames what it shows. Cut-outs: one box that holds the piece in every picture of the product, so that a
 * change of finish does not move it. A studio photograph: the colours of its wall and floor, which the stage continues.
 * Otherwise a photograph, at its own shape.
 *
 * @param array   $picture The picture shown: { url, width, height }.
 * @param array[] $others  The pictures that may take its place.
 * @return array{class: string, style: string}
 */
function afoideli_look_stage( $picture, $others = array() ) {
	$plain = array(
		'class' => '',
		'style' => '',
	);
	if ( ! is_array( $picture ) || $picture['width'] < 1 || $picture['height'] < 1 ) {
		return $plain;
	}
	$ratio = $picture['width'] / $picture['height'];
	$frame = afoideli_look_frame( $picture['url'] );
	if ( null === $frame ) {
		return array(
			'class' => ' is-photo',
			'style' => '--ra:' . round( $ratio, 4 ),
		);
	}
	if ( 's' === $frame[0] ) {
		$card = $frame[4] > 860 ? afoideli_look_card( $picture ) : $plain;
		if ( '' !== $card['style'] ) {
			// A drawing to its picture's edges, on one light ground: whole, with the stage's ground around it (D-218).
			return array(
				'class' => ' is-studio is-flat',
				'style' => '--ra:' . round( $ratio, 4 ) . ';' . $card['style'],
			);
		}
		return array(
			'class' => ' is-studio',
			'style' => '--ra:' . round( $ratio, 4 ) . ';--wall:' . $frame[1] . ';--floor:' . $frame[2] . ';--bx:' . $frame[3] / 1000 . ';--bw:' . max( .1, $frame[4] / 1000 ),
		);
	}
	$box   = array( $frame[1], $frame[2], $frame[1] + $frame[3], $frame[2] + $frame[4] );
	$width = $picture['width'];
	foreach ( $others as $other ) {
		$at = is_array( $other ) ? afoideli_look_frame( $other['url'] ) : null;
		// A picture of another shape or kind cannot share the box: the stage keeps the system's inset for all of them.
		if ( null === $at || 'c' !== $at[0] || $other['height'] < 1 || abs( $other['width'] / $other['height'] - $ratio ) > .02 * $ratio ) {
			return $plain;
		}
		$box   = array( min( $box[0], $at[1] ), min( $box[1], $at[2] ), max( $box[2], $at[1] + $at[3] ), max( $box[3], $at[2] + $at[4] ) );
		$width = min( $width, $other['width'] );
	}
	return array(
		'class' => ' is-cut',
		'style' => '--ra:' . round( $ratio, 4 ) . ';--bx:' . $box[0] / 1000 . ';--by:' . $box[1] / 1000 . ';--bw:' . ( $box[2] - $box[0] ) / 1000 . ';--bh:' . ( $box[3] - $box[1] ) / 1000 . ';--nw:' . $width,
	);
}

/**
 * How a card frames a product's photograph (D-218), from the same measures as its page's stage: a cut-out stands at one size
 * whatever margin its maker left, and a drawing or photograph on a plain light ground loses that ground's box. Anything else
 * stays as the card draws it.
 *
 * @param array $picture { url, width, height }.
 * @return array{class: string, style: string} The class begins with a space; both are "" where nothing was measured.
 */
function afoideli_look_card( $picture ) {
	$plain = array(
		'class' => '',
		'style' => '',
	);
	$frame = ( $picture['width'] ?? 0 ) > 0 && ( $picture['height'] ?? 0 ) > 0 ? afoideli_look_frame( $picture['url'] ) : null;
	if ( null === $frame ) {
		return $plain;
	}
	if ( 'c' === $frame[0] ) {
		$stage = afoideli_look_stage( $picture );
		return array(
			'class' => ' pf-cut',
			'style' => $stage['style'],
		);
	}
	$wall  = array_map( 'hexdec', str_split( substr( $frame[1], 1 ), 2 ) );
	$floor = array_map( 'hexdec', str_split( substr( $frame[2], 1 ), 2 ) );
	if ( min( $wall ) < 224 || max( array_map( static fn( $a, $b ) => abs( $a - $b ), $wall, $floor ) ) > 14 ) {
		return $plain;
	}
	return array(
		'class' => ' pf-flat',
		'style' => '--lift:' . round( 256 / min( min( $wall ), min( $floor ) ), 3 ),
	);
}

/**
 * The class of a product's name: a long one is set smaller, so that it does not push the choices off the first screen.
 *
 * @param string $name The name as printed.
 * @return string "", " is-long" or " is-longer".
 */
function afoideli_look_name( $name ) {
	$length = mb_strlen( (string) $name, 'UTF-8' );
	return $length > 40 ? ' is-longer' : ( $length > 20 ? ' is-long' : '' );
}

/**
 * The collection that closes a product's page: a photograph of it in a room, its name and maker, its page. The widest of
 * the hero, the gallery's first pictures and the card that the page does not show already. Null without a collection, a
 * photograph or a page in this language.
 *
 * @param array|null $collection The collection's record.
 * @param string     $lang       "el" or "en".
 * @param string     $prefix     "" or "/en".
 * @param string[]   $shown      The addresses of the pictures the page shows.
 * @return array|null { name, path, maker, picture }
 */
function afoideli_look_room( $collection, $lang, $prefix, $shown = array() ) {
	if ( ! is_array( $collection ) || ! is_string( $collection['slug'] ?? null ) ) {
		return null;
	}
	$hit = afoideli_family_find( 'collection', $collection['slug'], '__return_true' );
	if ( null === $hit || ! in_array( $lang, $hit['langs'], true ) ) {
		return null;
	}
	$media = is_array( $collection['media'] ?? null ) ? $collection['media'] : array();
	return afoideli_look_room_of(
		array_merge( array( $media['hero'] ?? null ), array_slice( (array) ( $media['gallery'] ?? array() ), 0, 8 ), array( $media['card'] ?? null ) ),
		(string) ( $collection['name'] ?? '' ),
		$prefix . '/collections/' . $collection['slug'],
		afoideli_family_brand( (string) ( $collection['brand'] ?? '' ), $prefix )['name'],
		$lang,
		$shown
	);
}

/**
 * The closing room from pictures at hand: a collection's record, or its prepared card where the page has one.
 *
 * @param array    $pictures ImageRefs, the first that suits is taken; one that lies wide goes before one that stands.
 * @param string   $name     The collection's name.
 * @param string   $path     Its page.
 * @param string   $maker    Its maker's name.
 * @param string   $lang     "el" or "en".
 * @param string[] $shown    Addresses of the pictures the page shows already.
 * @return array|null name, path, maker, picture.
 */
function afoideli_look_room_of( $pictures, $name, $path, $maker, $lang, $shown = array() ) {
	$best = null;
	foreach ( $pictures as $picture ) {
		$picture = afoideli_family_picture( $picture, $lang );
		if ( null === $picture || $picture['width'] < 900 || $picture['height'] < 1 || in_array( $picture['url'], $shown, true ) ) {
			continue;
		}
		$ratio = $picture['width'] / $picture['height'];
		if ( null === $best || ( $ratio >= 1.25 && $best['width'] / $best['height'] < 1.25 ) ) {
			$best = $picture;
		}
	}
	return null === $best ? null : array(
		'name'    => $name,
		'path'    => $path,
		'maker'   => $maker,
		'picture' => $best,
	);
}

/**
 * The closing room as HTML; "" for null.
 *
 * @param array|null $room afoideli_look_room().
 * @param string     $lang "el" or "en".
 * @return string
 */
function afoideli_look_room_html( $room, $lang ) {
	if ( null === $room ) {
		return '';
	}
	$picture = $room['picture'];
	return '<section class="pl-room" aria-labelledby="pl-room-title"><a href="' . esc_url( afoideli_url( $room['path'] ) ) . '">'
		. '<span class="pl-room__photo"><img src="' . esc_url( $picture['url'] ) . '"' . afoideli_family_srcset_attrs( $picture['url'], $picture['width'], '100vw' ) . ' width="' . (int) $picture['width'] . '" height="' . (int) $picture['height'] . '" alt="' . esc_attr( $picture['alt'] ) . '" loading="lazy" decoding="async"></span>'
		. '<span class="pl-room__line"><span class="pl-room__name"><span class="pl-room__maker">' . esc_html( $room['maker'] ) . '</span><h2 id="pl-room-title">' . esc_html( $room['name'] ) . '</h2></span>'
		. '<span class="pl-room__go">' . esc_html( 'en' === $lang ? 'See the collection' : 'Δείτε τη συλλογή' ) . '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M3 10h13.5M11.5 5l5 5-5 5"></path></svg></span></span></a></section>';
}
