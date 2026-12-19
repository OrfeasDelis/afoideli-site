<?php
/**
 * The home page (D-120), drawn from the records: `/` and `/en/` leave the pack. Its data is prepared by `wp afd import`
 * with the frame's (the plugin's inc/frame-build.php, the option `afd_frame`, `home`): the categories as tiles with their
 * brands and pictures, the opener's worlds, the spaces, the line of brands and the counts, by the rules of
 * content/site/navigation.json's `home` and `frame`. A request reads that option, the theme's messages and its own
 * assets/pictures.json, never a record. The page is the pack's record of the same shape (key, head, css, pre, main,
 * post, islands), so views/pack-page.php prints it as it printed the pack's `/`. Its frame is the solid paper header
 * (D-131) until the home's v2 body brings the full-viewport opener the transparent header («over») is drawn for.
 *
 * What differs from the pack's `/` on purpose: the opener's photographs carry width, height, srcset and sizes, the first
 * one fetchpriority="high"; the head preloads that photograph by imagesrcset and imagesizes, and no longer the brand
 * logos, which lie far below the first screen. The catalogue's pictures keep one file each until the pictures' own
 * widths are settled (D-121).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The id React's useId gave the two ways in on the pack's home, kept so that the page's HTML is unchanged. */
const AFOIDELI_HOME_BROWSE_ID = '_R_195fjknmivb_';

/** The services of «Τι κάνουμε», in order: keys of site.home.services (ServicesSection.tsx). */
const AFOIDELI_HOME_SERVICES = array( 'selection', 'samples', 'specification', 'coordination' );

/** A fill picture's inline style, as next/image wrote it. */
const AFOIDELI_HOME_FILL = 'position:absolute;height:100%;width:100%;left:0;top:0;right:0;bottom:0;';

/**
 * Text for an attribute as the pack printed it: &, ", < and > escaped, a quote as it is, a no-break space as &nbsp;.
 *
 * @param string $text Plain text.
 * @return string
 */
function afoideli_home_attr( $text ) {
	return str_replace( "\u{00A0}", '&nbsp;', htmlspecialchars( (string) $text, ENT_COMPAT | ENT_SUBSTITUTE, 'UTF-8' ) );
}

/**
 * A site path as the pack's address token, its query and fragment kept after it: "/contact?type=info&category=x#enquiry"
 * becomes "%%URL:/contact%%?type=info&amp;category=x#enquiry", as the pack printed the tile of a category that holds
 * nothing.
 *
 * @param string $site_path A path of the site, as the prepared data holds it.
 * @return string
 */
function afoideli_home_href( $site_path ) {
	$site_path = (string) $site_path;
	if ( ! preg_match( '/^([^?#]*)([?#].*)?$/s', $site_path, $match ) || '' === $match[1] ) {
		return afoideli_home_attr( $site_path );
	}
	return afoideli_frame_href( $match[1] ) . afoideli_home_attr( $match[2] ?? '' );
}

/**
 * The theme's list of its own pictures (assets/pictures.json, written by scripts/theme-pictures.mjs): path → { width,
 * height, widths? }.
 *
 * @return array
 */
function afoideli_home_pictures() {
	static $list = null;
	if ( null === $list ) {
		$file = get_template_directory() . '/assets/pictures.json';
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file of the theme.
		$data = is_readable( $file ) ? afoideli_json_decode( file_get_contents( $file ), true ) : null;
		$list = is_array( $data['pictures'] ?? null ) ? $data['pictures'] : array();
	}
	return $list;
}

/**
 * A theme picture's address token and, where its widths exist, its srcset.
 *
 * @param string $path A path under assets/img/, as public/ names it: "/floor-bath/landing-surfaces.jpg".
 * @return array { src, srcset, width, height } srcset "" when the picture has no other width.
 */
function afoideli_home_theme_picture( $path ) {
	$path   = '/' . ltrim( (string) $path, '/' );
	$info   = afoideli_home_pictures()[ $path ] ?? array();
	$base   = '%%THEME%%/assets/img' . $path;
	$width  = (int) ( $info['width'] ?? 0 );
	$set    = array();
	foreach ( (array) ( $info['widths'] ?? array() ) as $w ) {
		$set[] = '%%THEME%%/assets/img' . preg_replace( '/\.(jpe?g|webp)$/', '-' . (int) $w . '.$1', $path ) . ' ' . (int) $w . 'w';
	}
	if ( array() !== $set && $width > 0 ) {
		$set[] = $base . ' ' . $width . 'w';
	}
	return array(
		'src'    => $base,
		'srcset' => implode( ', ', $set ),
		'width'  => $width,
		'height' => (int) ( $info['height'] ?? 0 ),
	);
}

/**
 * The address token of a picture a record or navigation.json names: the picture store's for /media/…, the theme's for
 * its own (/categories/…).
 *
 * @param string $src The path as named.
 * @return string
 */
function afoideli_home_src( $src ) {
	$src = (string) $src;
	if ( preg_match( '#^https?://#', $src ) ) {
		return $src;
	}
	return str_starts_with( $src, '/media/' ) ? '%%MEDIA%%' . $src : '%%THEME%%/assets/img' . $src;
}

/**
 * The address a script reads in an island, as the pack's islands gave it: the picture store's full address for /media/…,
 * the path as named for the theme's.
 *
 * @param string $src The path as named.
 * @return string
 */
function afoideli_home_island_src( $src ) {
	$src = (string) $src;
	return str_starts_with( $src, '/media/' ) ? afoideli_media_base() . $src : $src;
}

/**
 * The brand logos the theme holds (assets/img/brands/<slug>.svg, .png or .webp), by slug, read once per request
 * (lib/brand-logos.ts).
 *
 * @return array<string, string> slug → file name.
 */
function afoideli_home_logos() {
	static $logos = null;
	if ( null === $logos ) {
		$logos = array();
		$names = scandir( get_template_directory() . '/assets/img/brands' );
		foreach ( is_array( $names ) ? $names : array() as $name ) {
			if ( preg_match( '/^([a-z0-9-]+)\.(svg|png|webp)$/', $name, $match ) ) {
				$logos[ $match[1] ] = $name;
			}
		}
	}
	return $logos;
}

/**
 * The home's model in a language: what views/home.php prints and the islands its script reads.
 *
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_home_model( $lang ) {
	$frame   = afoideli_frame_prepared( $lang );
	$home    = is_array( $frame['home'] ?? null ) ? $frame['home'] : array();
	$w       = static fn( $key ) => afoideli_word( $lang, $key, '' );
	$prefix  = 'en' === $lang ? '/en' : '';
	$company = (string) ( $frame['company'] ?? '' );

	$picture = static function ( $image ) {
		if ( ! is_array( $image ) || ! is_string( $image['src'] ?? null ) ) {
			return null;
		}
		$image['alt'] = afoideli_family_nbsp( (string) ( $image['alt'] ?? '' ) );
		return $image;
	};

	$categories = array();
	foreach ( (array) ( $home['categories'] ?? array() ) as $entry ) {
		$entry['image'] = $picture( $entry['image'] ?? null );
		// Prefer a real editorial page to the direct enquiry when the category has no products yet.
		$path = '/categories/' . $entry['id'];
		if ( str_starts_with( $entry['href'], $prefix . '/contact?' ) && afoideli_pack_has( $lang, $path ) ) {
			$entry['href'] = $prefix . $path;
		}
		$categories[] = $entry;
	}
	$spaces = array();
	foreach ( (array) ( $home['spaces'] ?? array() ) as $entry ) {
		$entry['label'] = $w( (string) ( $entry['words'] ?? '' ) );
		$entry['image'] = $picture( $entry['image'] ?? null );
		$spaces[]       = $entry;
	}
	$worlds = array();
	foreach ( (array) ( $home['worlds'] ?? array() ) as $world ) {
		if ( isset( $world['picture'] ) ) {
			$world['theme'] = afoideli_home_theme_picture( $world['picture'] );
			$world['alt']   = $w( (string) $world['words'] );
			$world['src']   = '/' . ltrim( (string) $world['picture'], '/' );
		} else {
			$image          = $picture( $world['image'] ?? null );
			$world['src']   = null === $image ? null : $image['src'];
			$world['alt']   = null === $image ? '' : $image['alt'];
			$world['theme'] = null;
		}
		$worlds[] = $world;
	}
	$logos  = afoideli_home_logos();
	$brands = array();
	foreach ( (array) ( $home['brands'] ?? array() ) as $brand ) {
		$entry = array(
			'id'   => (string) $brand['id'],
			'name' => (string) $brand['name'],
		);
		if ( isset( $brand['href'] ) ) {
			$entry['href'] = (string) $brand['href'];
		}
		if ( ! empty( $brand['ink'] ) && isset( $logos[ $entry['id'] ] ) ) {
			$entry['logo'] = '/brands/' . $logos[ $entry['id'] ];
		}
		$brands[] = $entry;
	}
	$showrooms = array();
	foreach ( (array) ( $frame['showrooms'] ?? array() ) as $room ) {
		$photo = null;
		foreach ( array( 'jpg', 'jpeg', 'webp', 'png' ) as $extension ) {
			$info = afoideli_home_pictures()[ '/showrooms/' . $room['id'] . '.' . $extension ] ?? null;
			if ( is_array( $info ) ) {
				$photo = array(
					'src'    => '/showrooms/' . $room['id'] . '.' . $extension,
					'width'  => (int) $info['width'],
					'height' => (int) $info['height'],
				);
				break;
			}
		}
		$room['photo'] = $photo;
		$showrooms[]   = $room;
	}

	return array(
		'lang'        => $lang,
		'title'       => str_replace( '{company}', $company, $w( 'site.home.title' ) ),
		'company'     => $company,
		'appointment' => $prefix . '/contact?type=showroom#enquiry',
		'brandsPage'  => $prefix . '/brands',
		'worlds'      => $worlds,
		'links'       => array(
			array(
				'label' => $w( 'site.home.seeCategories' ),
				'href'  => '#categories',
			),
		),
		'categories'  => $categories,
		'spaces'      => $spaces,
		'brands'      => array_slice( $brands, 0, 6 ),
		'counts'      => array(
			array( (int) ( $home['counts']['showrooms'] ?? count( $showrooms ) ), $w( 'site.home.countShowrooms' ) ),
			array( (int) ( $home['counts']['categories'] ?? count( $categories ) ), $w( 'site.home.countCategories' ) ),
			array( (int) ( $home['counts']['brands'] ?? count( $brands ) ), $w( 'site.home.countBrands' ) ),
		),
		'showrooms'   => $showrooms,
	);
}

/**
 * The islands the home's script reads (assets/js/home.js), in the pack's shape: Hero and HomeBrowse.
 *
 * @param array $model afoideli_home_model().
 * @return \stdClass
 */
function afoideli_home_islands( $model ) {
	$tile = static function ( $entry ) {
		$image = $entry['image'];
		if ( is_array( $image ) ) {
			$image['src'] = afoideli_home_island_src( $image['src'] );
		}
		return array(
			'id'    => $entry['id'],
			'label' => $entry['label'],
			'href'  => $entry['href'],
			'line'  => $entry['line'],
			'image' => $image,
		);
	};
	$worlds = array();
	foreach ( $model['worlds'] as $world ) {
		$worlds[] = array(
			'id'    => $world['id'],
			'label' => $world['label'],
			'href'  => $world['href'],
			'src'   => null === $world['src'] ? null : afoideli_home_island_src( $world['src'] ),
			'alt'   => $world['alt'],
		);
	}
	$islands             = new \stdClass();
	$islands->Hero       = array( // phpcs:ignore WordPress.NamingConventions.ValidVariableName -- the island's name.
		array(
			'title'  => $model['title'],
			'worlds' => $worlds,
			'links'  => $model['links'],
		),
	);
	$islands->HomeBrowse = array( // phpcs:ignore WordPress.NamingConventions.ValidVariableName
		array(
			'categories' => array_map( $tile, $model['categories'] ),
			'spaces'     => array_map( $tile, $model['spaces'] ),
		),
	);
	return $islands;
}

/**
 * The home's page record in the pack's shape, for views/pack-page.php: the frame over the opener, the home's main and
 * islands, and its head (the company's name as the title, no description of its own, so that the plugin's
 * inc/business.php prints the description and Open Graph once, as on the pack's home).
 *
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_home_page( $lang ) {
	static $pages = array();
	$lang = 'en' === $lang ? 'en' : 'el';
	if ( isset( $pages[ $lang ] ) ) {
		return $pages[ $lang ];
	}
	// The v2 frame's transparent header belongs over a full-viewport photograph; this opener is half paper (D-131).
	$frame = afoideli_frame_record( $lang, 'home' );
	$model = afoideli_home_model( $lang );

	$preload = $frame['head']['preload'];
	$first   = $model['worlds'][0]['theme'] ?? null;
	if ( is_array( $first ) ) {
		$hero = array(
			'as'            => 'image',
			'href'          => $first['src'],
			'fetchpriority' => 'high',
		);
		if ( '' !== $first['srcset'] ) {
			$hero['imagesrcset'] = $first['srcset'];
			$hero['imagesizes']  = '100vw';
		}
		$preload[] = $hero;
	}

	$pages[ $lang ] = array(
		'key'     => '/',
		'lang'    => $lang,
		'status'  => 200,
		'head'    => array(
			'title'       => '' !== $model['company'] ? $model['company'] : null,
			'description' => null,
			'canonical'   => 'en' === $lang ? '/en' : '/',
			'alternates'  => array(
				'el'        => '/',
				'en'        => '/en',
				'x-default' => '/',
			),
			'og'          => array(),
			'preload'     => $preload,
		),
		'css'     => $frame['css'],
		'pre'     => $frame['pre'],
		'main'    => afoideli_frame_view( 'home', array( 'afoideli_home' => $model ) ),
		'post'    => $frame['post'],
		'islands' => afoideli_home_islands( $model ),
	);
	return $pages[ $lang ];
}
