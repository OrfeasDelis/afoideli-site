<?php
/**
 * What the site's content gives an enquiry (EnquirySite, lib/mail/enquiry.ts), from the pack: data/enquiry.json (the
 * email's words and date, the sender's name, the consent sentence of each language, the showrooms and the categories)
 * and the answers the site's own lookup gives every address (sitePage, components/pages/enquiry-pages.ts), which the
 * exporter wrote into data/enquiry-pages.php and data/enquiry-selections.php (SPEC 3). The email writes only these
 * words and addresses, never words the request carries. Read only when an enquiry is handled; the file names are fixed,
 * never taken from a request.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/**
 * data/enquiry.json, read once per request and checked; null when it is missing or not the pack's.
 *
 * @return array|null { sender, consent: {el, en}, showrooms: {id: name}, categories: {el: {…}, en: {…}}, mail: {words, date} }
 */
function afoideli_enquiry_site() {
	static $site = false;
	if ( false !== $site ) {
		return $site;
	}
	$site = null;
	if ( ! afoideli_pack_ready() ) {
		return null;
	}
	$file = afoideli_data_dir() . '/enquiry.json';
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file of the theme.
	$data = is_file( $file ) ? afoideli_json_decode( file_get_contents( $file ), true ) : null;
	if ( ! is_array( $data ) || 1 !== ( $data['format'] ?? null ) || ! is_string( $data['sender'] ?? null ) || ! isset( $data['consent']['el'], $data['consent']['en'], $data['mail']['words'], $data['mail']['date']['parts'], $data['mail']['date']['months'] )
		|| ! is_array( $data['showrooms'] ?? null ) || ! is_array( $data['categories']['el'] ?? null ) ) {
		return null;
	}
	$site = $data;
	return $site;
}

/**
 * One of the two files of the lookup's answers, loaded with include (opcache keeps the array compiled).
 *
 * @param string $name "enquiry-pages" or "enquiry-selections".
 * @return array|null
 */
function afoideli_enquiry_answers( $name ) {
	static $files = array();
	if ( ! in_array( $name, array( 'enquiry-pages', 'enquiry-selections' ), true ) ) {
		return null;
	}
	if ( array_key_exists( $name, $files ) ) {
		return $files[ $name ];
	}
	$files[ $name ] = null;
	$file           = afoideli_data_dir() . '/' . $name . '.php';
	if ( is_file( $file ) ) {
		try {
			$answers = include $file;
		} catch ( \Throwable $error ) {
			$answers = null;
		}
		$files[ $name ] = is_array( $answers ) ? $answers : null;
	}
	return $files[ $name ];
}

/**
 * A path of the site as content serves it, or null (EnquirySite.resolve, sitePage): a record's page, with its Greek
 * words; a selection (a configurator's or a tile range's query), named from its data; a page of the site's own (Home,
 * the indexes, Contact), with no words. `href` is the address the site writes for it in the path's language, `key` its
 * Greek address, which says what it is whatever the language.
 *
 * @param string $path A page's or an item's address.
 * @return array{href: string, key: string, label: string|null}|null
 */
function afoideli_enquiry_resolve( $path ) {
	if ( ! afoideli_enquiry_is_site_path( $path ) && ! afoideli_enquiry_is_item_path( $path ) ) {
		return null;
	}
	$english = '/en' === $path || str_starts_with( $path, '/en/' );
	$greek   = $english ? ( '/en' === $path ? '/' : substr( $path, 3 ) ) : $path;
	$cut     = strpos( $greek, '?' );
	// A radiator collection's page, a finish of it and a file of it are answered from its record
	// (inc/radiator-collection.php, D-199).
	if ( function_exists( 'afoideli_rc_enquiry_resolve' ) ) {
		$found = afoideli_rc_enquiry_resolve( false === $cut ? $greek : substr( $greek, 0, $cut ), false === $cut ? null : substr( $greek, $cut + 1 ), $english );
		if ( false === $found ) {
			return null;
		}
		if ( is_array( $found ) ) {
			return array(
				'href'  => $english ? '/en' . $found['key'] : $found['key'],
				'key'   => $found['key'],
				'label' => $found['label'],
			);
		}
	}
	// A tile collection's page is answered from its record (inc/tile-collection.php), not from the pack: the page, a
	// chosen article, a question about a missing cell, a file. A query it does not hold whole names nothing.
	if ( function_exists( 'afoideli_tc_enquiry_resolve' ) ) {
		$found = afoideli_tc_enquiry_resolve( false === $cut ? $greek : substr( $greek, 0, $cut ), false === $cut ? null : substr( $greek, $cut + 1 ), $english );
		if ( false === $found ) {
			return null;
		}
		if ( is_array( $found ) ) {
			return array(
				'href'  => $english ? '/en' . $found['key'] : $found['key'],
				'key'   => $found['key'],
				'label' => $found['label'],
			);
		}
	}
	// A tap product's page and the product in one of its finishes are answered from its record (inc/tap-product.php,
	// D-074), before the tap collection's resolver, which also names its collection's models.
	if ( function_exists( 'afoideli_tp_enquiry_resolve' ) ) {
		$found = afoideli_tp_enquiry_resolve( false === $cut ? $greek : substr( $greek, 0, $cut ), false === $cut ? null : substr( $greek, $cut + 1 ), $english );
		if ( false === $found ) {
			return null;
		}
		if ( is_array( $found ) ) {
			return array(
				'href'  => $english ? '/en' . $found['key'] : $found['key'],
				'key'   => $found['key'],
				'label' => $found['label'],
			);
		}
	}
	// A tap collection's page, a file of it, a model of it and a model in one of its finishes are answered from their
	// records (inc/tap-collection.php, D-054).
	if ( function_exists( 'afoideli_tapcoll_enquiry_resolve' ) ) {
		$found = afoideli_tapcoll_enquiry_resolve( false === $cut ? $greek : substr( $greek, 0, $cut ), false === $cut ? null : substr( $greek, $cut + 1 ), $english );
		if ( false === $found ) {
			return null;
		}
		if ( is_array( $found ) ) {
			return array(
				'href'  => $english ? '/en' . $found['key'] : $found['key'],
				'key'   => $found['key'],
				'label' => $found['label'],
			);
		}
	}
	// A parquet collection's page, a shade, an article, a pair with no code and a file are answered from its record
	// (inc/parquet-collection.php, D-192).
	if ( function_exists( 'afoideli_pc_enquiry_resolve' ) ) {
		$found = afoideli_pc_enquiry_resolve( false === $cut ? $greek : substr( $greek, 0, $cut ), false === $cut ? null : substr( $greek, $cut + 1 ), $english );
		if ( false === $found ) {
			return null;
		}
		if ( is_array( $found ) ) {
			return array(
				'href'  => $english ? '/en' . $found['key'] : $found['key'],
				'key'   => $found['key'],
				'label' => $found['label'],
			);
		}
	}
	// A kitchen collection's page and a file of it are answered from its record (inc/kitchen-collection.php, D-196).
	if ( function_exists( 'afoideli_kc_enquiry_resolve' ) ) {
		$found = afoideli_kc_enquiry_resolve( false === $cut ? $greek : substr( $greek, 0, $cut ), false === $cut ? null : substr( $greek, $cut + 1 ), $english );
		if ( false === $found ) {
			return null;
		}
		if ( is_array( $found ) ) {
			return array(
				'href'  => $english ? '/en' . $found['key'] : $found['key'],
				'key'   => $found['key'],
				'label' => $found['label'],
			);
		}
	}
	// A sanitary product in a finish, or in one finish of each of its parts, is answered from its record
	// (inc/sanitary-product.php, D-111), before the sanitary collection's resolver, which names the page without one.
	if ( function_exists( 'afoideli_sanprod_enquiry_resolve' ) ) {
		$found = afoideli_sanprod_enquiry_resolve( false === $cut ? $greek : substr( $greek, 0, $cut ), false === $cut ? null : substr( $greek, $cut + 1 ), $english );
		if ( false === $found ) {
			return null;
		}
		if ( is_array( $found ) ) {
			return array(
				'href'  => $english ? '/en' . $found['key'] : $found['key'],
				'key'   => $found['key'],
				'label' => $found['label'],
			);
		}
	}
	// A sanitary collection's page and a product of one are answered from their records (inc/sanitary-collection.php,
	// D-109).
	if ( function_exists( 'afoideli_sancol_enquiry_resolve' ) ) {
		$found = afoideli_sancol_enquiry_resolve( false === $cut ? $greek : substr( $greek, 0, $cut ), false === $cut ? null : substr( $greek, $cut + 1 ), $english );
		if ( false === $found ) {
			return null;
		}
		if ( is_array( $found ) ) {
			return array(
				'href'  => $english ? '/en' . $found['key'] : $found['key'],
				'key'   => $found['key'],
				'label' => $found['label'],
			);
		}
	}
	// A natural material collection's page, a colour of it and a file of it are answered from its record
	// (inc/natural-material-collection.php, D-187).
	if ( function_exists( 'afoideli_nm_enquiry_resolve' ) ) {
		$found = afoideli_nm_enquiry_resolve( false === $cut ? $greek : substr( $greek, 0, $cut ), false === $cut ? null : substr( $greek, $cut + 1 ), $english );
		if ( false === $found ) {
			return null;
		}
		if ( is_array( $found ) ) {
			return array(
				'href'  => $english ? '/en' . $found['key'] : $found['key'],
				'key'   => $found['key'],
				'label' => $found['label'],
			);
		}
	}
	// A shading collection's page, a file of it, a product of it and a product in one of its finishes are answered from
	// their records (inc/shading-collection.php, D-195).
	if ( function_exists( 'afoideli_shadecoll_enquiry_resolve' ) ) {
		$found = afoideli_shadecoll_enquiry_resolve( false === $cut ? $greek : substr( $greek, 0, $cut ), false === $cut ? null : substr( $greek, $cut + 1 ), $english );
		if ( false === $found ) {
			return null;
		}
		if ( is_array( $found ) ) {
			return array(
				'href'  => $english ? '/en' . $found['key'] : $found['key'],
				'key'   => $found['key'],
				'label' => $found['label'],
			);
		}
	}
	// A tile product's page is answered from its record (inc/product-sheet.php, D-045): the page, or a chosen article.
	if ( function_exists( 'afoideli_ps_enquiry_resolve' ) ) {
		$found = afoideli_ps_enquiry_resolve( false === $cut ? $greek : substr( $greek, 0, $cut ), false === $cut ? null : substr( $greek, $cut + 1 ), $english );
		if ( false === $found ) {
			return null;
		}
		if ( is_array( $found ) ) {
			return array(
				'href'  => $english ? '/en' . $found['key'] : $found['key'],
				'key'   => $found['key'],
				'label' => $found['label'],
			);
		}
	}
	// A retired product may still be named in the legacy pack after its native record is gone.
	if ( str_starts_with( $greek, '/products/' ) && function_exists( 'afoideli_redirect_target' )
		&& null !== afoideli_redirect_target( ...explode( '?', $path, 2 ) ) ) {
		return null;
	}
	if ( false !== $cut ) {
		// The site reads a query in any order, and names nothing when a key comes twice.
		$pairs = array_map(
			static function ( $pair ) {
				return explode( '=', $pair, 2 );
			},
			explode( '&', substr( $greek, $cut + 1 ) )
		);
		$keys  = array_column( $pairs, 0 );
		if ( count( array_unique( $keys ) ) !== count( $keys ) ) {
			return null;
		}
		usort(
			$pairs,
			static function ( $a, $b ) {
				return strcmp( $a[0], $b[0] );
			}
		);
		$greek = substr( $greek, 0, $cut ) . '?' . implode(
			'&',
			array_map(
				static function ( $pair ) {
					return implode( '=', $pair );
				},
				$pairs
			)
		);
	}
	$answers = afoideli_enquiry_answers( false === $cut ? 'enquiry-pages' : 'enquiry-selections' );
	if ( null === $answers || ! isset( $answers[ $greek ] ) || ! is_array( $answers[ $greek ] ) ) {
		return null;
	}
	$entry = $answers[ $greek ];
	$key   = isset( $entry[1] ) && is_string( $entry[1] ) ? $entry[1] : $greek;
	return array(
		'href'  => $english ? ( '/' === $key ? '/en' : '/en' . $key ) : $key,
		'key'   => $key,
		'label' => isset( $entry[0] ) && is_string( $entry[0] ) ? $entry[0] : null,
	);
}

/**
 * Each attached item as content names it, in the request's order, each page once by its Greek address
 * (lib/mail/enquiry.ts, attachedItems); null as soon as one item names no record of the site.
 *
 * @param array      $items The request's items: [ kind, href|null ].
 * @param array|null $page  The page the form stands on, resolved, or null.
 * @return array<int, array{kind: string, label: string, href: string}>|null
 */
function afoideli_enquiry_attached( $items, $page ) {
	$named = array();
	foreach ( $items as $item ) {
		$record = 'page' === $item['kind'] || null === $item['href'] ? $page : afoideli_enquiry_resolve( $item['href'] );
		if ( null === $record || null === $record['label'] ) {
			return null;
		}
		// The source page may be a collection. An attachment must name a product or a resolved
		// configuration, article, missing cell or document within a collection.
		$key = $record['key'];
		if ( ! str_starts_with( $key, '/products/' ) && ! preg_match( '~^/collections/[^?]+\?~', $key ) ) {
			return null;
		}
		$named[] = array(
			'kind'  => $item['kind'],
			'label' => $record['label'],
			'href'  => $record['key'],
		) + ( isset( $item['group'] ) ? array( 'group' => $item['group'] ) : array() );
	}
	$seen  = array();
	$found = array();
	foreach ( $named as $item ) {
		if ( ! isset( $seen[ $item['href'] ] ) ) {
			$seen[ $item['href'] ] = true;
			$found[]               = $item;
		}
	}
	return $found;
}
