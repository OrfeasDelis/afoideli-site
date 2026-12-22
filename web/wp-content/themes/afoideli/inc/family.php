<?php
/**
 * The shared base of the page families drawn from the records (D-115).
 *
 * Every family (the tile, tap and sanitary collections, products and categories) is built the same way: a route finds
 * what a request asks for, a model is made from the records, a view prints the page's main element, and the theme's
 * own head tags, structured data, sheet and script follow. What every family repeated of that is here, once:
 *
 * - registration: afoideli_family_register() joins a family to the router's filter afoideli_family_route, gives it its
 *   sheet and its script on its own pages, keeps a chosen selection in the other language's link, and prints its
 *   cards in the answers of GET /wp-json/afd/v1/listing/<family>;
 * - routes: a record's page found by its slug (afoideli_family_find(), afoideli_family_record_route());
 * - the page record of the pack's shape (afoideli_family_page()) and a view printed to a string;
 * - the head: language alternates, Open Graph, preloads, `noindex` (afoideli_family_head());
 * - the structured data's trail and lists; the trail of a page itself;
 * - the readers of a record's values (text of a language, numbers, measures, pictures, the media address);
 * - the request band's island; the selection an address asks for; the listing's sequences and counts.
 *
 * A family's own file keeps what is its own: its model, its words, its head's title and description, its structured
 * data's main entity, its request band's answers. Its view, sheet and script stay its own: the design of each
 * category is the owner's (D-019). Nothing here writes to the database. A template names no record.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/pictures.php';

// ------------------------------------------------------------------------------------------------- registration

/**
 * Joins a family to the theme: its route, its sheet and script, its link to the other language, its listing cards.
 * The hooks are added in the order families register, which is the order functions.php loads them; the first family
 * whose route answers a request draws it.
 *
 * @param string $id   The family's name, as its page record carries it ("tap-product").
 * @param array  $spec {
 *     @type callable|null $route   ( $request ): array|null, the hit of afoideli_family_route; null for a family the
 *                                  router asks itself (the tile collection).
 *     @type callable|null $page    The page builder set on a hit that names none: ( $hit, $request ): array|null.
 *     @type callable|null $missing ( $request ): bool, whether a request the route did not answer is Not found rather
 *                                  than WordPress's own page (a page past a sequence's end).
 *     @type string        $style   The sheet, relative to the theme; default assets/css/<id>.css.
 *     @type string|null   $after   Another family whose sheet comes first, this one's built on it; null for none.
 *     @type string        $script  The script, relative to the theme; default assets/js/<id>.js.
 *     @type bool          $listing Whether the shared listing client (assets/js/catalogue-listing.js) comes first.
 *     @type string|null   $keep    Where a selection is kept in the other language's link: the text after its query
 *                                  ("" or "#sheet"); null when the family keeps none.
 *     @type callable|null $cards   ( $html, $cards, $args ): string|null, the family's cards in a listing answer.
 * }
 */
function afoideli_family_register( $id, $spec = array() ) {
	$spec = array_merge(
		array(
			'route'   => null,
			'page'    => null,
			'missing' => null,
			'style'   => 'assets/css/' . $id . '.css',
			'after'   => null,
			'script'  => 'assets/js/' . $id . '.js',
			'listing' => false,
			'keep'    => null,
			'cards'   => null,
		),
		$spec
	);

	if ( null !== $spec['route'] ) {
		add_filter(
			'afoideli_family_route',
			static function ( $family, $request ) use ( $spec ) {
				if ( null !== $family ) {
					return $family;
				}
				$hit = call_user_func( $spec['route'], $request );
				if ( null === $hit ) {
					if ( null !== $spec['missing'] && call_user_func( $spec['missing'], $request ) ) {
						add_filter( 'request', 'afoideli_family_not_found' );
					}
					return null;
				}
				return null === $spec['page'] ? $hit : array_merge( $hit, array( 'page' => $spec['page'] ) );
			},
			10,
			2
		);
	}

	add_action(
		'wp_enqueue_scripts',
		static function () use ( $id, $spec ) {
			if ( ! afoideli_family_is_current( $id ) ) {
				return;
			}
			$before = 'afoideli-menu';
			if ( null !== $spec['after'] ) {
				$sheet = 'assets/css/' . $spec['after'] . '.css';
				wp_enqueue_style( 'afoideli-' . $spec['after'], get_template_directory_uri() . '/' . $sheet, array( $before ), afoideli_asset_version( $sheet ) );
				$before = 'afoideli-' . $spec['after'];
			}
			wp_enqueue_style( 'afoideli-' . $id, get_template_directory_uri() . '/' . $spec['style'], array( $before ), afoideli_asset_version( $spec['style'] ) );
		},
		21
	);

	add_filter(
		'afoideli_page_scripts',
		static function ( $files, $record ) use ( $id, $spec ) {
			if ( is_array( $record ) && $id === ( $record['family'] ?? null ) ) {
				if ( $spec['listing'] && ! in_array( 'assets/js/catalogue-listing.js', $files, true ) ) {
					$files[] = 'assets/js/catalogue-listing.js';
				}
				$files[] = $spec['script'];
			}
			return $files;
		},
		10,
		2
	);

	if ( null !== $spec['keep'] ) {
		// The language links of the footer keep the selection of the address: /en/products/x/?fin=….
		add_filter(
			'afoideli_alt_url',
			static function ( $url, $lang, $record ) use ( $id, $spec ) {
				if ( ! is_array( $record ) || $id !== ( $record['family'] ?? null ) || '' === ( $record['query'] ?? '' ) || ! isset( $record['head']['alternates'][ $lang ] ) ) {
					return $url;
				}
				return $url . '?' . $record['query'] . $spec['keep'];
			},
			10,
			3
		);
	}

	if ( null !== $spec['cards'] ) {
		add_filter(
			'afoideli_listing_cards_html',
			static function ( $html, $cards, $args ) use ( $id, $spec ) {
				return $id === ( $args['family'] ?? null ) ? call_user_func( $spec['cards'], $html, $cards, $args ) : $html;
			},
			10,
			3
		);
	}
}

/**
 * Whether the current page is one of a family's.
 *
 * @param string $id The family's name.
 * @return bool
 */
function afoideli_family_is_current( $id ) {
	$page = afoideli_page();
	return is_array( $page ) && $id === ( $page['family'] ?? null );
}

/**
 * The query of a request answered Not found: its language kept, so that the 404 page speaks it.
 *
 * @param array $vars WordPress's query variables.
 * @return array
 */
function afoideli_family_not_found( $vars ) {
	return array( 'error' => '404' ) + array_intersect_key( (array) $vars, array( 'lang' => true ) );
}

// ------------------------------------------------------------------------------------------------- routes

/**
 * The record a slug names and the languages it is published in; null when no published page of that type has the slug
 * or its record is not the family's. Kept for the request: a slug is looked up once.
 *
 * @param string $type   "collection" or "product".
 * @param string $slug   The page's slug.
 * @param string $accept The name of the family's test of a record: ( $record ): bool.
 * @return array|null { record, uid, langs }
 */
function afoideli_family_find( $type, $slug, $accept ) {
	static $found = array();
	$key = $type . ':' . $slug . ':' . $accept;
	if ( array_key_exists( $key, $found ) ) {
		return $found[ $key ];
	}
	$found[ $key ] = null;
	$posts         = get_posts(
		array(
			'post_type'              => 'afd_' . $type,
			'name'                   => $slug,
			'post_status'            => 'publish',
			'numberposts'            => 1,
			'fields'                 => 'ids',
			'lang'                   => '',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		)
	);
	if ( array() === $posts ) {
		return null;
	}
	$uid = get_post_meta( (int) $posts[0], '_afd_uid', true );
	if ( ! is_string( $uid ) || '' === $uid ) {
		return null;
	}
	$record = afoideli_record( $type, $uid );
	if ( ! is_array( $record ) || $slug !== ( $record['slug'] ?? null ) || ! call_user_func( $accept, $record ) ) {
		return null;
	}
	$langs = array();
	foreach ( afoideli_family_posts( 'afd_' . $type, '_afd_uid', $uid ) as $post_id ) {
		$lang = get_post_meta( $post_id, '_afd_lang', true );
		if ( in_array( $lang, array( 'el', 'en' ), true ) && ! in_array( $lang, $langs, true ) ) {
			$langs[] = $lang;
		}
	}
	$found[ $key ] = array(
		'record' => $record,
		'uid'    => $uid,
		'langs'  => $langs,
	);
	return $found[ $key ];
}

/**
 * The record's page a request asks for, /collections/<slug> or /products/<slug>, in a language it is published in;
 * null otherwise.
 *
 * @param array  $request afoideli_current_request().
 * @param string $type    "collection" or "product".
 * @param string $accept  The name of the family's test of a record.
 * @param string $slug    The pattern of a slug in the address.
 * @return array|null afoideli_family_find()'s answer.
 */
function afoideli_family_record_route( $request, $type, $accept, $slug = '[a-z0-9][a-z0-9-]*' ) {
	if ( ! function_exists( 'afoideli_record' ) || ! post_type_exists( 'afd_' . $type ) ) {
		return null;
	}
	if ( ! is_array( $request ) || ! preg_match( '#^/' . $type . 's/(' . $slug . ')$#', (string) ( $request['key'] ?? '' ), $match ) ) {
		return null;
	}
	$hit = afoideli_family_find( $type, $match[1], $accept );
	return null !== $hit && in_array( $request['lang'] ?? null, $hit['langs'], true ) ? $hit : null;
}

/**
 * A product's category: its own, else its collection's (the rule of docs/locks/README.md).
 *
 * @param mixed $record A product record.
 * @return string|null
 */
function afoideli_family_product_category( $record ) {
	if ( ! is_array( $record ) ) {
		return null;
	}
	$category = $record['category'] ?? null;
	if ( ! is_string( $category ) || '' === $category ) {
		$collection = is_string( $record['collection'] ?? null ) ? afoideli_record( 'collection', $record['collection'] ) : null;
		$category   = is_array( $collection ) ? ( $collection['category'] ?? null ) : null;
	}
	return is_string( $category ) ? $category : null;
}

/**
 * Every value the address gives the named keys, as it came (a key given twice is two values). Read only to be compared
 * with a record's own values.
 *
 * @param string[] $keys     The keys a page reads.
 * @param bool     $brackets Whether an array value (`fin[]=…`) counts, as an empty value that names nothing.
 * @return array<string, string[]> Key → values, for the keys the address holds.
 */
function afoideli_family_query( $keys, $brackets ) {
	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- compared with the record's values only, never printed.
	$query = isset( $_SERVER['QUERY_STRING'] ) ? (string) wp_unslash( $_SERVER['QUERY_STRING'] ) : '';
	$asked = array();
	foreach ( '' === $query ? array() : explode( '&', $query ) as $pair ) {
		$parts = explode( '=', $pair, 2 );
		$key   = urldecode( $parts[0] );
		foreach ( $keys as $own ) {
			if ( $own === $key ) {
				$asked[ $own ][] = isset( $parts[1] ) ? sanitize_text_field( urldecode( $parts[1] ) ) : '';
			} elseif ( $brackets && str_starts_with( $key, $own . '[' ) ) {
				$asked[ $own ][] = '';
			}
		}
	}
	return $asked;
}

// ------------------------------------------------------------------------------------------------- the page

/**
 * The page record of a family's page, of the shape of a page of the pack (key, lang, status, head, css, pre, main,
 * post, islands, family, and query where the family keeps one), printed by views/pack-page.php. Null when the frame
 * cannot be read.
 *
 * @param string   $id      The family's name.
 * @param array    $request afoideli_current_request().
 * @param callable $build   ( $lang, $frame ): array { main, head, islands[, query] }; the main element is printed
 *                          before the head is made.
 * @return array|null
 */
function afoideli_family_page( $id, $request, $build ) {
	$lang  = $request['lang'];
	$frame = afoideli_pack_page( $lang, '/__frame' );
	if ( null === $frame ) {
		return null;
	}
	$built = call_user_func( $build, $lang, $frame );
	$page  = array(
		'key'     => $request['key'],
		'lang'    => $lang,
		'status'  => 200,
		'head'    => $built['head'],
		'css'     => $frame['css'],
		'pre'     => $frame['pre'],
		'main'    => $built['main'],
		'post'    => $frame['post'],
		'islands' => $built['islands'],
		'family'  => $id,
	);
	if ( array_key_exists( 'query', $built ) ) {
		$page['query'] = $built['query'];
	}
	return $page;
}

/**
 * A view of the theme printed to a string, with its variables.
 *
 * @param string $afoideli_view_name The view's name in views/, without ".php".
 * @param array  $afoideli_view_vars Variable name → value.
 * @return string
 */
function afoideli_family_view( $afoideli_view_name, $afoideli_view_vars ) {
	ob_start();
	extract( $afoideli_view_vars ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- the view's own names, set here.
	include get_template_directory() . '/views/' . $afoideli_view_name . '.php';
	return (string) ob_get_clean();
}

// ------------------------------------------------------------------------------------------------- the head

/**
 * The page's head, of the shape of a pack page's, with `noindex` and `ld` (D-031, D-044).
 *
 * @param array $frame The language's /__frame record.
 * @param array $head  {
 *     @type string        $title       The title.
 *     @type string        $description The description.
 *     @type string        $path        The canonical path.
 *     @type array         $alternates  afoideli_family_alternates().
 *     @type array|null    $picture     The social picture: { url, width, height, alt }.
 *     @type string        $og          "page" (type, title, description, address), "list" (type, title, address,
 *                                      description) or "list-optional" (as "list", without an empty description).
 *     @type string|null   $preload     The address of the picture to preload, or null.
 *     @type int           $preload_width The preloaded picture's own width, 0 where unknown (D-121).
 *     @type string        $preload_sizes The sizes of the slot it is shown in: with them the preload names the same
 *                                      candidates as the picture's srcset (imagesrcset, imagesizes), so that the
 *                                      browser fetches the one the page will show.
 *     @type bool          $priority    Whether that picture is fetched first (fetchpriority high).
 *     @type bool          $hidden      Whether the page is kept from search engines whatever the stage.
 *     @type callable      $ld          ( $description, $canonical, $picture ): array, the structured data.
 * }
 * @return array
 */
function afoideli_family_head( $frame, $head ) {
	$head      = array_merge(
		array(
			'og'       => 'page',
			'preload'       => null,
			'preload_width' => 0,
			'preload_sizes' => '',
			'priority'      => false,
			'hidden'   => false,
		),
		$head
	);
	$canonical = afoideli_url( $head['path'] );
	$picture   = $head['picture'];
	$og        = array(
		'og:type'  => 'website',
		'og:title' => $head['title'],
	);
	if ( 'page' === $head['og'] ) {
		$og['og:description'] = $head['description'];
	}
	$og['og:url'] = $canonical;
	if ( 'list' === $head['og'] || ( 'list-optional' === $head['og'] && '' !== $head['description'] ) ) {
		$og['og:description'] = $head['description'];
	}
	if ( null !== $picture ) {
		$og['og:image'] = $picture['url'];
		if ( $picture['width'] > 0 && $picture['height'] > 0 ) {
			$og['og:image:width']  = (string) $picture['width'];
			$og['og:image:height'] = (string) $picture['height'];
		}
		if ( '' !== $picture['alt'] ) {
			$og['og:image:alt'] = $picture['alt'];
		}
	}

	$preload = is_array( $frame['head']['preload'] ?? null ) ? $frame['head']['preload'] : array();
	if ( null !== $head['preload'] ) {
		$resource = array(
			'as'   => 'image',
			'href' => $head['preload'],
		);
		$srcset   = '' !== $head['preload_sizes'] ? afoideli_family_srcset( $head['preload'], (int) $head['preload_width'] ) : '';
		if ( '' !== $srcset ) {
			$resource['imagesrcset'] = $srcset;
			$resource['imagesizes']  = $head['preload_sizes'];
		}
		if ( $head['priority'] ) {
			$resource['fetchpriority'] = 'high';
		}
		$preload[] = $resource;
	}

	return array(
		'title'       => $head['title'],
		'description' => $head['description'],
		'canonical'   => $head['path'],
		'alternates'  => $head['alternates'],
		'og'          => $og,
		'preload'     => $preload,
		'noindex'     => 'production' !== afoideli_stage() || $head['hidden'],
		'ld'          => call_user_func( $head['ld'], $head['description'], $canonical, $picture ),
	);
}

/**
 * The links to the page in each language: Greek, English, and x-default (the Greek) where both are given.
 *
 * @param array<string, string> $paths The page's path in each language: { el, en }.
 * @param string[]              $langs The languages the page is offered in.
 * @return array<string, string>
 */
function afoideli_family_alternates( $paths, $langs ) {
	$alternates = array();
	foreach ( array( 'el', 'en' ) as $lang ) {
		if ( in_array( $lang, $langs, true ) ) {
			$alternates[ $lang ] = $paths[ $lang ];
		}
	}
	if ( isset( $alternates['el'] ) && count( $alternates ) > 1 ) {
		$alternates['x-default'] = $alternates['el'];
	}
	return $alternates;
}

/**
 * Whether a record may be found by search engines: published, with no flag.
 *
 * @param array $record A record.
 * @return bool
 */
function afoideli_family_published( $record ) {
	return 'published' === ( $record['status'] ?? '' ) && array() === (array) ( $record['flags'] ?? array() );
}

// ------------------------------------------------------------------------------------------------- the trail and the structured data

/**
 * A page's trail: Home, each step that has a name, the page itself.
 *
 * @param string $lang    "el" or "en".
 * @param string $prefix  "" or "/en".
 * @param array  $steps   { label: string|null, path: string } each; a step without a label is left out.
 * @param string $current The page's own name.
 * @return array<int, array{label: string, path: string|null}>
 */
function afoideli_family_trail( $lang, $prefix, $steps, $current ) {
	$crumbs = array(
		array(
			'label' => afoideli_word( $lang, 'site.common.home', 'en' === $lang ? 'Home' : 'Αρχική' ),
			'path'  => '' === $prefix ? '/' : '/en',
		),
	);
	foreach ( $steps as $step ) {
		if ( null !== $step['label'] ) {
			$crumbs[] = $step;
		}
	}
	$crumbs[] = array(
		'label' => (string) $current,
		'path'  => null,
	);
	return $crumbs;
}

/**
 * The trail as the page prints it (D-217): the page's parents only. Home is the logo and the page names itself in its
 * heading, so neither is printed; the structured data keeps both (afoideli_family_breadcrumb()). A page without a parent
 * prints nothing.
 *
 * @param array  $crumbs afoideli_family_trail().
 * @param string $lang   "el" or "en".
 * @return string HTML.
 */
function afoideli_trail_html( $crumbs, $lang ) {
	$links = '';
	foreach ( array_slice( array_values( $crumbs ), 1, -1 ) as $crumb ) {
		$links .= '<li><a href="' . esc_url( afoideli_url( $crumb['path'] ) ) . '">' . esc_html( $crumb['label'] ) . '</a></li>';
	}
	return '' === $links ? '' : '<nav class="trail" aria-label="' . esc_attr( afoideli_word( $lang, 'site.shell.breadcrumb', 'en' === $lang ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' ) ) . '"><ol>' . $links . '</ol></nav>';
}

/**
 * A brand's mark (D-217): its logo where the theme holds one, else its name in words. The box has one height, so that
 * marks side by side stand on one line.
 *
 * @param string $id   The brand's id.
 * @param string $name Its name, the logo's alternative text.
 * @return string HTML.
 */
function afoideli_brand_mark( $id, $name ) {
	$logo = afoideli_home_logos()[ $id ] ?? null;
	return null === $logo
		? '<span class="brand-mark">' . esc_html( $name ) . '</span>'
		: '<span class="brand-mark"><img src="' . esc_url( get_template_directory_uri() . '/assets/img/brands/' . $logo ) . '" alt="' . esc_attr( $name ) . '" decoding="async"></span>';
}

/**
 * A category's step of a trail: its name in the language, from its term, and its page.
 *
 * @param string $category A category's id, or "<category>/<sub>"; "" for none.
 * @param string $lang     "el" or "en".
 * @param string $prefix   "" or "/en".
 * @return array{label: string|null, path: string}
 */
function afoideli_family_category_step( $category, $lang, $prefix ) {
	return array(
		'label' => '' !== $category ? afoideli_family_category_name( $category, $lang ) : null,
		'path'  => $prefix . '/categories/' . $category,
	);
}

/**
 * The structured data's trail, matching the page's: a BreadcrumbList whose last item is the page.
 *
 * @param array  $crumbs    { label, path } each; a null path is the page itself.
 * @param string $canonical The page's address.
 * @return array
 */
function afoideli_family_breadcrumb( $crumbs, $canonical ) {
	$items = array();
	foreach ( array_values( $crumbs ) as $index => $crumb ) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $index + 1,
			'name'     => $crumb['label'],
			'item'     => null === $crumb['path'] ? $canonical : afoideli_url( $crumb['path'] ),
		);
	}
	return array(
		'@type'           => 'BreadcrumbList',
		'@id'             => $canonical . '#breadcrumb',
		'itemListElement' => $items,
	);
}

/**
 * The items of a structured data's ItemList: each card's name and page, numbered from the list's offset.
 *
 * @param array $entries { name, path } each.
 * @param int   $offset  The position before the first.
 * @return array
 */
function afoideli_family_list_items( $entries, $offset ) {
	$items = array();
	foreach ( array_values( $entries ) as $index => $entry ) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $offset + $index + 1,
			'name'     => $entry['name'],
			'url'      => afoideli_url( $entry['path'] ),
		);
	}
	return $items;
}

/**
 * The ItemList of a category page's collections, as its main entity: each collection by its maker and name, numbered
 * from the slice's offset, of the list's whole count.
 *
 * @param array $view { cards: { brand: { name }, name, path }[], offset, total } of the family's model.
 * @return array
 */
function afoideli_family_collection_list( $view ) {
	$entries = array();
	foreach ( $view['cards'] as $card ) {
		$entries[] = array(
			'name' => $card['brand']['name'] . ' ' . $card['name'],
			'path' => $card['path'],
		);
	}
	return array(
		'@type'           => 'ItemList',
		'numberOfItems'   => $view['total'],
		'itemListElement' => afoideli_family_list_items( $entries, $view['offset'] ),
	);
}

/**
 * The structured data of a page: its nodes in one graph.
 *
 * @param array $nodes The graph's nodes, in order.
 * @return array
 */
function afoideli_family_graph( $nodes ) {
	return array(
		'@context' => 'https://schema.org',
		'@graph'   => $nodes,
	);
}

/**
 * The structured data of a collection's page (the tile, tap and sanitary collections): a CollectionPage about the
 * collection and its maker, with its picture, and its trail. A family adds its own list of what the page shows.
 *
 * @param array      $model       { name, lang, brand: { name, path }, crumbs } of the family's model.
 * @param string     $description The page's description.
 * @param string     $canonical   The page's address.
 * @param array|null $picture     The page's social picture.
 * @return array
 */
function afoideli_family_collection_ld( $model, $description, $canonical, $picture ) {
	$page = array(
		'@type'       => 'CollectionPage',
		'@id'         => $canonical . '#page',
		'url'         => $canonical,
		'name'        => $model['name'] . ' · ' . $model['brand']['name'],
		'description' => $description,
		'inLanguage'  => $model['lang'],
		'about'       => array(
			array(
				'@type' => 'Thing',
				'name'  => $model['name'],
			),
			array(
				'@type' => 'Brand',
				'name'  => $model['brand']['name'],
				'url'   => afoideli_url( $model['brand']['path'] ),
			),
		),
		'breadcrumb'  => array( '@id' => $canonical . '#breadcrumb' ),
	);
	if ( null !== $picture ) {
		$page['image'] = $picture['url'];
	}
	return afoideli_family_graph( array( $page, afoideli_family_breadcrumb( $model['crumbs'], $canonical ) ) );
}

/**
 * The structured data of a product's page (the tile, tap and sanitary products): an ItemPage whose main entity is the
 * Product, named with its maker as a Brand, its picture, its type and its summary; and its trail. Nothing sold: no
 * Offer, price, availability, rating, GTIN, finish code or ProductGroup.
 *
 * @param array      $model       { lang, brand: { name, path }, type, summary, crumbs } of the family's model.
 * @param string     $description The page's description.
 * @param string     $canonical   The page's address.
 * @param array|null $picture     The page's picture without a query.
 * @param string     $product     The product's name.
 * @param string     $page        The page's name.
 * @return array
 */
function afoideli_family_product_ld( $model, $description, $canonical, $picture, $product, $page ) {
	$entity = array(
		'@type' => 'Product',
		'@id'   => $canonical . '#product',
		'name'  => $product,
		'url'   => $canonical,
		'brand' => array(
			'@type' => 'Brand',
			'name'  => $model['brand']['name'],
			'url'   => afoideli_url( $model['brand']['path'] ),
		),
	);
	if ( '' !== $model['type'] ) {
		$entity['category'] = $model['type'];
	}
	if ( null !== $picture ) {
		$entity['image'] = $picture['url'];
	}
	if ( '' !== $model['summary'] ) {
		$entity['description'] = $model['summary'];
	}
	return afoideli_family_graph(
		array(
			array(
				'@type'       => 'ItemPage',
				'@id'         => $canonical . '#page',
				'url'         => $canonical,
				'name'        => $page,
				'description' => $description,
				'inLanguage'  => $model['lang'],
				'mainEntity'  => array( '@id' => $canonical . '#product' ),
				'breadcrumb'  => array( '@id' => $canonical . '#breadcrumb' ),
			),
			$entity,
			afoideli_family_breadcrumb( $model['crumbs'], $canonical ),
		)
	);
}

// ------------------------------------------------------------------------------------------------- reading a record

/**
 * A localized value in one language; anything else as it is. An English value that is null falls back to the Greek.
 *
 * @param mixed  $value A value of the record.
 * @param string $lang  "el" or "en".
 * @return mixed
 */
function afoideli_family_l10n( $value, $lang ) {
	if ( is_array( $value ) && array_key_exists( 'el', $value ) && array_key_exists( 'en', $value ) ) {
		return null !== $value[ $lang ] ? $value[ $lang ] : $value['el'];
	}
	return $value;
}

/**
 * A value as text in one language; "" for anything that is not text or a number.
 *
 * @param mixed  $value A value of the record.
 * @param string $lang  "el" or "en".
 * @return string
 */
function afoideli_family_text( $value, $lang ) {
	$value = afoideli_family_l10n( $value, $lang );
	return is_string( $value ) || is_int( $value ) || is_float( $value ) ? (string) $value : '';
}

/**
 * A number the site writes itself: the decimal comma in Greek, the point in English (docs/rules/content.md, units).
 * A value stored as text is a maker's printed value and comes back as stored.
 *
 * @param mixed  $value A number, or a printed value.
 * @param string $lang  "el" or "en".
 * @return string
 */
function afoideli_family_number( $value, $lang ) {
	if ( is_string( $value ) ) {
		return $value;
	}
	if ( ! is_int( $value ) && ! is_float( $value ) ) {
		return '';
	}
	$text = is_int( $value ) ? (string) $value : rtrim( rtrim( sprintf( '%.4F', $value ), '0' ), '.' );
	return 'el' === $lang ? str_replace( '.', ',', $text ) : $text;
}

/**
 * A thickness with its unit, joined by a non-breaking space. Text is shown as stored.
 *
 * @param mixed  $value A number of millimetres, or a printed value.
 * @param string $lang  "el" or "en".
 * @return string "" when there is none.
 */
function afoideli_family_mm( $value, $lang ) {
	if ( is_string( $value ) ) {
		return afoideli_family_nbsp( $value );
	}
	$number = afoideli_family_number( $value, $lang );
	return '' === $number ? '' : $number . "\u{00A0}mm";
}

/**
 * Joins a number and the unit after it with a non-breaking space (docs/rules/content.md: units take one). Nothing else
 * of a printed value changes.
 *
 * @param string $text A printed value.
 * @return string
 */
function afoideli_family_nbsp( $text ) {
	return (string) preg_replace( '#(\d) (?=(?:N/mm2|mm3|mm2|mm|cm|m|N)(?![\p{L}\d]))#u', "\$1\u{00A0}", (string) $text );
}

/**
 * The address of a picture of the store, from a record's site path ("/media/…"); an address is kept as it is.
 *
 * @param mixed $src A record's picture path.
 * @return string "" when there is none.
 */
function afoideli_family_media( $src ) {
	if ( ! is_string( $src ) || '' === $src ) {
		return '';
	}
	if ( preg_match( '#^https?://#', $src ) ) {
		return $src;
	}
	return afoideli_family_media_base() . '/' . ltrim( $src, '/' );
}

/**
 * The picture store's origin the families print: the pack's `mediaBase` (the one setting that moves the store, D-026,
 * D-121), through the filter `afoideli_family_media_base`. Nothing of the site sets the filter: a test site points it at
 * a local copy of the store, so that its pages show the pictures and their widths before they are uploaded.
 *
 * @return string The origin, with no trailing slash.
 */
function afoideli_family_media_base() {
	return rtrim( (string) apply_filters( 'afoideli_family_media_base', afoideli_media_base() ), '/' );
}

// ------------------------------------------------------------------------------------------------- picture widths

/**
 * The srcset of a picture the page prints (D-121): the widths of inc/pictures.json made from it and the picture itself,
 * by the rule npm run media:widths makes them with; "" for a picture that is not the store's or has no smaller width.
 *
 * @param string $url   The picture's address, as afoideli_family_media() gives it.
 * @param int    $width The picture's own width, 0 where the record does not give it (a swatch named by its path).
 * @return string
 */
function afoideli_family_srcset( $url, $width ) {
	$base = afoideli_family_media_base();
	if ( ! is_string( $url ) || '' === $url || ( '' !== $base && 0 !== strpos( $url, $base . '/' ) ) ) {
		return '';
	}
	return afoideli_picture_srcset( substr( $url, strlen( $base ) ), $url, (int) $width );
}

/**
 * A picture's `srcset` and `sizes` as attributes, escaped, with a space first; "" where it has no widths. `sizes` is
 * what the slot draws at each width of the screen (its view says how it was measured); a lazy picture puts `auto`
 * before it, so that a browser that knows the picture's laid-out width uses that, and any other the list.
 *
 * @param string $url   The picture's address.
 * @param int    $width The picture's own width, or 0.
 * @param string $sizes The slot's sizes.
 * @param bool   $lazy  Whether the picture is loading="lazy".
 * @return string
 */
function afoideli_family_srcset_attrs( $url, $width, $sizes, $lazy = true ) {
	$srcset = afoideli_family_srcset( $url, $width );
	if ( '' === $srcset ) {
		return '';
	}
	return ' srcset="' . esc_attr( $srcset ) . '" sizes="' . esc_attr( ( $lazy ? 'auto, ' : '' ) . $sizes ) . '"';
}

/**
 * The candidates of a picture a script may show in place of another, as a data attribute (`data-<name>`), escaped,
 * with a space first; "" where it has none. A script copies it to the picture's srcset and never makes an address.
 *
 * @param string $name  The attribute's name after `data-`.
 * @param string $url   The picture's address.
 * @param int    $width The picture's own width, or 0.
 * @return string
 */
function afoideli_family_srcset_data( $name, $url, $width ) {
	$srcset = afoideli_family_srcset( $url, $width );
	return '' === $srcset ? '' : ' data-' . $name . '="' . esc_attr( $srcset ) . '"';
}

/**
 * A picture of the record as a page prints it; null when it has no `src`.
 *
 * @param mixed  $picture An ImageRef.
 * @param string $lang    "el" or "en".
 * @return array{url: string, width: int, height: int, alt: string}|null
 */
function afoideli_family_picture( $picture, $lang ) {
	if ( ! is_array( $picture ) || ! is_string( $picture['src'] ?? null ) || '' === $picture['src'] ) {
		return null;
	}
	return array(
		'url'    => afoideli_family_media( $picture['src'] ),
		'width'  => (int) ( $picture['width'] ?? 0 ),
		'height' => (int) ( $picture['height'] ?? 0 ),
		'alt'    => afoideli_family_text( $picture['alt'] ?? '', $lang ),
	);
}

/**
 * A collection's social picture: its hero, else its card; null when it has neither.
 *
 * @param array  $record A collection record.
 * @param string $lang   "el" or "en".
 * @return array{url: string, width: int, height: int, alt: string}|null
 */
function afoideli_family_social_picture( $record, $lang ) {
	foreach ( array( 'hero', 'card' ) as $slot ) {
		$picture = afoideli_family_picture( $record['media'][ $slot ] ?? null, $lang );
		if ( null !== $picture ) {
			return $picture;
		}
	}
	return null;
}

/**
 * A record's maker as a page names and links it: its name, else its id; its page under /brands/.
 *
 * @param string $id     The brand's id, as the record names it.
 * @param string $prefix "" or "/en".
 * @return array{name: string, path: string}
 */
function afoideli_family_brand( $id, $prefix ) {
	$brand = afoideli_record( 'brand', (string) $id );
	return array(
		'name' => is_array( $brand ) && isset( $brand['name'] ) ? (string) $brand['name'] : (string) $id,
		'path' => $prefix . '/brands/' . ( is_array( $brand ) && isset( $brand['slug'] ) ? $brand['slug'] : $id ),
	);
}

/**
 * A text the record gives a search engine (`seo.title`, `seo.description`) in one language; "" where it gives none.
 *
 * @param array  $record A record.
 * @param string $key    "title" or "description".
 * @param string $lang   "el" or "en".
 * @return string
 */
function afoideli_family_seo( $record, $key, $lang ) {
	return afoideli_family_text( is_array( $record['seo'] ?? null ) ? ( $record['seo'][ $key ] ?? '' ) : '', $lang );
}

/**
 * A text on one line: every run of spaces, line ends and non-breaking spaces made one space, none at either end.
 *
 * @param string $text A text.
 * @return string
 */
function afoideli_family_plain( $text ) {
	return trim( (string) preg_replace( '/\s+/u', ' ', str_replace( "\u{00A0}", ' ', (string) $text ) ) );
}

/**
 * The key of a printed value in a selection's address (`siz`, `thk`): lower case, every run of characters other than
 * a-z, 0-9 and "." made one "-", none at either end. «60x120 cm» gives 60x120-cm, «20 mm» 20-mm. The site's addresses
 * allow a query only keys of one to three letters and values of A-Z, a-z, 0-9, ".", "_" and "-" (inc/enquiry/rules.php),
 * so a printed value with a space, a comma or an inch mark cannot travel as it is printed. The server derives the key
 * and prints it into the page; the script never derives one. A thickness's key is made from its English text
 * («8.5 mm»), so that it is the same in both languages.
 *
 * @param string $text A printed value.
 * @return string
 */
function afoideli_family_key( $text ) {
	return trim( (string) preg_replace( '/[^a-z0-9.]+/', '-', strtolower( (string) $text ) ), '-' );
}

/**
 * A file's key in `?doc=`: the slug of its English label («sensiterre-catalogue»), cut to the 60 characters an
 * address's value may hold.
 *
 * @param array $file A file of the record's `downloads`.
 * @return string
 */
function afoideli_family_file_key( $file ) {
	return substr( afoideli_family_key( afoideli_family_text( $file['label'] ?? '', 'en' ) ), 0, 60 );
}

/**
 * The ids of the published posts of a type whose meta key holds a value, in one language or all, oldest first.
 *
 * @param string      $post_type A post type.
 * @param string      $key       A meta key.
 * @param string      $value     Its value.
 * @param string|null $lang      "el", "en" or null for both.
 * @return int[]
 */
function afoideli_family_posts( $post_type, $key, $value, $lang = null ) {
	$meta = array(
		array(
			'key'   => $key,
			'value' => $value,
		),
	);
	if ( null !== $lang ) {
		$meta[] = array(
			'key'   => '_afd_lang',
			'value' => $lang,
		);
	}
	return array_map(
		'intval',
		get_posts(
			array(
				'post_type'              => $post_type,
				'post_status'            => 'publish',
				'numberposts'            => -1,
				'fields'                 => 'ids',
				'orderby'                => 'ID',
				'order'                  => 'ASC',
				'lang'                   => '',
				'no_found_rows'          => true,
				'update_post_term_cache' => false,
				'meta_query'             => $meta, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			)
		)
	);
}

/**
 * The posts of a collection's products in a language, with their records read together: the page that lists them asks
 * the database a few times, not once for each product (D-216).
 *
 * @param string $uid  The collection's id.
 * @param string $lang "el" or "en".
 * @return int[] Post ids.
 */
function afoideli_family_product_posts( $uid, $lang ) {
	$posts = afoideli_family_posts( 'afd_product', '_afd_collection', (string) $uid, $lang );
	if ( count( $posts ) > 1 && function_exists( 'afoideli_records_ready' ) ) {
		update_meta_cache( 'post', $posts );
		afoideli_records_ready(
			'product',
			array_map(
				static function ( $post_id ) {
					return get_post_meta( $post_id, '_afd_uid', true );
				},
				$posts
			)
		);
	}
	return $posts;
}

/**
 * A category's term in a language, by its id ("tiles", "tiles/stone"); null when it has none. Kept for the request.
 *
 * @param string $uid  A category's id, or "<category>/<sub>".
 * @param string $lang "el" or "en".
 * @return WP_Term|null
 */
function afoideli_family_term( $uid, $lang ) {
	static $found = array();
	$key = $lang . ':' . $uid;
	if ( array_key_exists( $key, $found ) ) {
		return $found[ $key ];
	}
	$found[ $key ] = null;
	if ( ! taxonomy_exists( 'afd_category' ) ) {
		return null;
	}
	$terms         = get_terms(
		array(
			'taxonomy'   => 'afd_category',
			'hide_empty' => false,
			'number'     => 1,
			'lang'       => '',
			'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'   => '_afd_uid',
					'value' => $uid,
				),
				array(
					'key'   => '_afd_lang',
					'value' => $lang,
				),
			),
		)
	);
	$found[ $key ] = is_array( $terms ) && isset( $terms[0] ) && $terms[0] instanceof WP_Term ? $terms[0] : null;
	return $found[ $key ];
}

/**
 * A category's sub-categories in the term's language, in their order: id → { id, name, [short,] order, term }.
 *
 * @param WP_Term $category The category's term.
 * @param string  $id       The category's id.
 * @param bool    $short    Whether each carries its name in a line of sub-categories (`_afd_short`, D-095).
 * @return array<string, array>
 */
function afoideli_family_subs( $category, $id, $short = false ) {
	$terms = get_terms(
		array(
			'taxonomy'   => 'afd_category',
			'hide_empty' => false,
			'parent'     => (int) $category->term_id,
			'lang'       => '',
		)
	);
	$subs = array();
	foreach ( is_array( $terms ) ? $terms : array() as $term ) {
		if ( ! $term instanceof WP_Term ) {
			continue;
		}
		$uid = (string) get_term_meta( $term->term_id, '_afd_uid', true );
		if ( ! str_starts_with( $uid, $id . '/' ) ) {
			continue;
		}
		$sub = substr( $uid, strlen( $id ) + 1 );
		if ( '' === $sub || ! preg_match( '/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $sub ) ) {
			continue;
		}
		$subs[ $sub ] = array(
			'id'   => $sub,
			'name' => $term->name,
		);
		if ( $short ) {
			$line                  = trim( (string) get_term_meta( $term->term_id, '_afd_short', true ) );
			$subs[ $sub ]['short'] = '' !== $line ? $line : $term->name;
		}
		$subs[ $sub ]['order'] = (int) get_term_meta( $term->term_id, '_afd_order', true );
		$subs[ $sub ]['term']  = $term;
	}
	uasort(
		$subs,
		static function ( $a, $b ) {
			return $a['order'] <=> $b['order'] ?: strcmp( $a['id'], $b['id'] );
		}
	);
	return $subs;
}

/**
 * A category's name in a language, from its term; null when it has none.
 *
 * @param string $uid  A category's id, or "<category>/<sub>".
 * @param string $lang "el" or "en".
 * @return string|null
 */
function afoideli_family_category_name( $uid, $lang ) {
	if ( ! taxonomy_exists( 'afd_category' ) ) {
		return null;
	}
	$terms = get_terms(
		array(
			'taxonomy'   => 'afd_category',
			'hide_empty' => false,
			'number'     => 1,
			'lang'       => '',
			'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'   => '_afd_uid',
					'value' => $uid,
				),
				array(
					'key'   => '_afd_lang',
					'value' => $lang,
				),
			),
		)
	);
	return is_array( $terms ) && isset( $terms[0] ) && $terms[0] instanceof WP_Term ? $terms[0]->name : null;
}

// ------------------------------------------------------------------------------------------------- the request band

/**
 * The request band of a page (views/enquiry-band.php) and its island's props, as the pack's pages carry them: the
 * page's name, the showrooms, the consent sentence.
 *
 * @param array $model { lang, name, path, request } of the family's model.
 * @return array
 */
function afoideli_family_band( $model ) {
	$lang      = $model['lang'];
	$site      = function_exists( 'afoideli_enquiry_site' ) ? afoideli_enquiry_site() : null;
	$showrooms = array();
	foreach ( is_array( $site['showrooms'] ?? null ) ? $site['showrooms'] : array() as $id => $fallback ) {
		$room        = afoideli_record( 'showroom', (string) $id );
		$showrooms[] = array(
			'id'   => (string) $id,
			'name' => is_array( $room ) && '' !== afoideli_family_text( $room['name'] ?? '', $lang ) ? afoideli_family_text( $room['name'], $lang ) : (string) $fallback,
		);
	}
	$consent = is_string( $site['consent'][ $lang ] ?? null ) ? $site['consent'][ $lang ] : '';
	$title   = afoideli_word( $lang, 'site.common.yourEnquiry', 'en' === $lang ? 'Your enquiry' : 'Το αίτημά σας' );
	return array(
		'lang'      => $lang,
		'name'      => $model['name'],
		'page'      => $model['path'],
		'showrooms' => $showrooms,
		'consent'   => $consent,
		'title'     => $title,
		'props'     => array(
			'title'     => $title,
			'type'      => $model['request'],
			// A collection is a browsing page. Only a specific article, model or document can be attached.
			'context'   => str_contains( $model['path'], '/collections/' ) ? array() : array(
				array(
					'id'    => $model['name'],
					'label' => $model['name'],
				),
			),
			'showrooms' => $showrooms,
			// The island carries the sentence without the review stage's marker, as the pack's pages do.
			'consent'   => '' !== $consent ? array( (string) preg_replace( '/^\[PLACEHOLDER\]\s*/', '', $consent ) ) : array(),
			'live'      => array(
				'token'   => '',
				'sending' => true,
				'lang'    => $lang,
				'compact' => true,
			),
		),
	);
}

// ------------------------------------------------------------------------------------------------- listings

/**
 * A family's listing definition (the plugin's inc/listing/families/), or null without the plugin.
 *
 * @param string $id The family's name.
 * @return array|null
 */
function afoideli_family_definition( $id ) {
	return function_exists( 'afoideli_listing_family' ) ? afoideli_listing_family( $id ) : null;
}

/**
 * How many cards a family's page prints at a time: its budget's batch.
 *
 * @param string $id The family's name.
 * @return int
 */
function afoideli_family_batch( $id ) {
	return afoideli_listing_budget( $id, 'batch', 24 );
}

/**
 * The path of one page of a sequence: the page's own for the first; /page/<n> after it, under /products for the
 * products' sequence.
 *
 * @param string $path   The page's path.
 * @param string $view   "collection" or "product".
 * @param int    $number The page's number.
 * @return string
 */
function afoideli_family_sequence_path( $path, $view, $number ) {
	if ( $number <= 1 ) {
		return $path;
	}
	return $path . ( 'product' === $view ? '/products' : '' ) . '/page/' . $number;
}

/**
 * The languages one page of a sequence is offered in: both where the other language has the page and, after the
 * first, still has cards that far.
 *
 * @param array  $model { lang, langs, number, batch, other } of the family's model.
 * @param string $view  The sequence's kind of card.
 * @return string[]
 */
function afoideli_family_sequence_langs( $model, $view ) {
	$there = is_array( $model['other'] ) ? (int) ( $model['other']['totals'][ $view ] ?? 0 ) : 0;
	$both  = count( $model['langs'] ) > 1 && ( 1 === $model['number'] || ( $model['number'] - 1 ) * $model['batch'] < $there );
	return $both ? array( 'el', 'en' ) : array( $model['lang'] );
}

/**
 * A list joined as a sentence: "a, b και c" / "a, b and c".
 *
 * @param string[] $items The items.
 * @param string   $and   The word before the last: "και", "and".
 * @return string
 */
function afoideli_family_series( $items, $and ) {
	$items = array_values( $items );
	if ( count( $items ) < 2 ) {
		return implode( '', $items );
	}
	$last = array_pop( $items );
	return implode( ', ', $items ) . ' ' . $and . ' ' . $last;
}

/**
 * The appointment invitation for every catalogue, including categories still served by the pack.
 * The frame builder translates the two settings once at import. An older import can still show the action.
 */
function afoideli_family_assist( $lang ) {
	$copy = afoideli_frame_prepared( $lang )['assist'] ?? array();
	$band = array(
		'action' => afoideli_word( $lang, 'ds.book', 'en' === $lang ? 'Book a visit' : 'Κλείστε ραντεβού' ),
		'path'   => 'en' === $lang ? '/en/contact' : '/contact',
	);
	foreach ( array( 'title', 'body' ) as $key ) {
		$text         = trim( (string) ( $copy[ $key ] ?? '' ) );
		$band[ $key ] = str_starts_with( $text, '[PLACEHOLDER]' ) ? '' : $text;
	}
	return $band;
}

/** Escaped HTML, shared by native category views and the existing assistance slot in the pack. */
function afoideli_family_assist_html( $band ) {
	$copy = '';
	if ( '' !== $band['title'] ) {
		$copy .= '<h2 class="ad-h3">' . esc_html( $band['title'] ) . '</h2>';
	}
	if ( '' !== $band['body'] ) {
		$copy .= '<p class="ad-body-sm ad-measure">' . esc_html( $band['body'] ) . '</p>';
	}
	$url = afoideli_url( $band['path'] ) . '?type=showroom#enquiry';
	return '<aside class="ad-assist">'
		. ( '' !== $copy ? '<div class="ad-stack" style="--ad-stack:8px">' . $copy . '</div>' : '' )
		. '<div class="ad-btnrow"><a class="ad-btn ad-btn--secondary" href="' . esc_url( $url ) . '">'
		. '<svg class="ad-icon" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M3 4.75h14v12.5H3zM3 8.25h14M6.75 2.5v4M13.25 2.5v4"></path></svg>'
		. '<span>' . esc_html( $band['action'] ) . '</span></a></div></aside>';
}

/**
 * A count in words: the label's form for one, else for many, with the number.
 *
 * @param array<string, string> $labels The family's words.
 * @param string                $key    The label's key, without its _one or _other.
 * @param int                   $count  The number.
 * @return string
 */
function afoideli_family_count( $labels, $key, $count ) {
	return sprintf( 1 === $count ? $labels[ $key . '_one' ] : $labels[ $key . '_other' ], $count );
}

/**
 * Keep an original product note only when it adds to the printed identity (D-124).
 * Match complete lines. A longer line may contain an important exception or a kit reference.
 * The record's summary still supplies the head and structured data.
 *
 * @param string   $note  Product summary for display.
 * @param string[] $shown Lines already covered by headings and main facts.
 * @return string
 */
function afoideli_family_product_note( $note, $shown ) {
	$normalise = static function ( $text ) {
		$text = rtrim( afoideli_family_plain( $text ), '.' );
		// Treat punctuation between words as spacing. Preserve decimal marks, signs and codes.
		$text = preg_replace( '/[,·:] +/u', ' ', $text );
		return function_exists( 'mb_strtolower' ) ? mb_strtolower( $text, 'UTF-8' ) : strtolower( $text );
	};
	$key = $normalise( $note );
	foreach ( $shown as $line ) {
		if ( $key === $normalise( $line ) ) {
			return '';
		}
	}
	return trim( $note );
}
