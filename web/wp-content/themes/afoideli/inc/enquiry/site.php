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
	// The categories by the names the site shows now, and the sub-categories that have an enquiry of their own (D-223).
	if ( function_exists( 'afoideli_frame_prepared' ) ) {
		foreach ( array( 'el', 'en' ) as $lang ) {
			foreach ( (array) ( afoideli_frame_prepared( $lang )['categories'] ?? array() ) as $category ) {
				$data['categories'][ $lang ][ (string) $category['id'] ] = (string) $category['label'];
				foreach ( (array) ( $category['subs'] ?? array() ) as $sub ) {
					if ( ! empty( $sub['line'] ) ) {
						continue; // A view of the category's page (D-229), not a sub-category.
					}
					$data['categories'][ $lang ][ $category['id'] . '/' . $sub['id'] ] = $category['label'] . ' · ' . $sub['label'];
				}
			}
		}
	}
	$site = $data;
	return $site;
}

/**
 * The category Contact's address names (`?category=`), with the name the site gives it now, for the form's script: the
 * pack's file knows neither a renamed category nor a sub-category (D-223).
 *
 * @param array      $config The scripts' config.
 * @param array|null $record The record printed.
 * @return array
 */
function afoideli_enquiry_category_config( $config, $record ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- compared with the site's own ids, never printed as given.
	$asked = is_array( $record ) && '/contact' === ( $record['key'] ?? '' ) && isset( $_GET['category'] ) && is_string( $_GET['category'] ) ? sanitize_text_field( wp_unslash( $_GET['category'] ) ) : '';
	$label = '' === $asked ? null : ( afoideli_enquiry_site()['categories'][ afoideli_lang() ][ $asked ] ?? null );
	if ( is_string( $label ) ) {
		$config['category'] = array( $asked => $label );
	}
	return $config;
}
add_filter( 'afoideli_config', 'afoideli_enquiry_category_config', 10, 2 );

/** The most colours Contact's address names (D-224): the two of a comparison. */
const AFOIDELI_ENQUIRY_ASKED = 2;

/**
 * The colours Contact's address names (`?items=<collection>.<colour>[,…]`, D-224), each with the name its record gives it, for the
 * form's script: it lists them and sends their addresses, which the server resolves again. What no record holds is left out.
 *
 * @param array      $config The scripts' config.
 * @param array|null $record The record printed.
 * @return array
 */
function afoideli_enquiry_items_config( $config, $record ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- matched against ids, and named by the records alone.
	$asked = is_array( $record ) && '/contact' === ( $record['key'] ?? '' ) && isset( $_GET['items'] ) && is_string( $_GET['items'] ) ? sanitize_text_field( wp_unslash( $_GET['items'] ) ) : '';
	$items = array();
	foreach ( '' === $asked ? array() : array_slice( array_unique( explode( ',', $asked ) ), 0, AFOIDELI_ENQUIRY_ASKED ) as $item ) {
		if ( 1 !== preg_match( '/^([a-z0-9-]{1,80})\.([a-z0-9-]{1,80})$/', $item, $match ) ) {
			continue;
		}
		$found = afoideli_enquiry_resolve( ( 'en' === afoideli_lang() ? '/en' : '' ) . '/collections/' . $match[1] . '?col=' . $match[2] );
		if ( null !== $found && null !== $found['label'] ) {
			$items[] = array(
				'href'  => $found['href'],
				'label' => $found['label'],
			);
		}
	}
	if ( array() !== $items ) {
		$config['items'] = $items;
	}
	return $config;
}
add_filter( 'afoideli_config', 'afoideli_enquiry_items_config', 10, 2 );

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
	// A collection's page of the shared template is answered from its record (inc/tile-collection.php), not from the
	// pack: the page, a colour (D-216), a chosen article, a question about a missing cell, a file. A query it does not hold whole names nothing.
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
	// A kitchen collection's page, a file of it and each of its variations are answered from their records, before the pack's
	// frozen words (inc/kitchen-collection.php, D-196, D-230).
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
	// A file asked for on a sanitary product's page (D-222), named from its record.
	if ( function_exists( 'afoideli_sanprod_enquiry_file' ) ) {
		$found = afoideli_sanprod_enquiry_file( false === $cut ? $greek : substr( $greek, 0, $cut ), false === $cut ? null : substr( $greek, $cut + 1 ), $english );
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
