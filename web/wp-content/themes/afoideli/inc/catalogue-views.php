<?php
/**
 * What some catalogue category pages show in their own way (docs/design/pages/CATALOGUE_CATEGORY.md, "D-223"):
 *
 * - natural materials, parquet and wall panels open as the tiles do, on a photograph, and go straight to a choice: a
 *   colour, two colours side by side, an exact format and grade, a relief or a design;
 * - wellness opens on its uses, one large card each, and each use lists its collections before its models;
 * - a category or a use that holds nothing in a language keeps its address and answers with its enquiry.
 *
 * It adds to the model of inc/catalogue-category.php; everything comes from the listing tables and the prepared frame,
 * and no record is read (D-103). Every view has an address the server answers; the script fetches the same ones.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The categories that open on a photograph and go straight to a choice. */
const AFOIDELI_CATVIEWS_SURFACES = array( 'natural-materials', 'parquet', 'wall-panels' );

/** The most photographs an opener turns through (D-221). */
const AFOIDELI_CATVIEWS_ROOMS = 4;

/**
 * One value of the address: small letters, digits and dashes, or "".
 *
 * @param string $name A query name.
 * @return string
 */
function afoideli_catviews_ask( $name ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- compared with the page's own ids, never printed.
	$value = isset( $_GET[ $name ] ) && is_string( $_GET[ $name ] ) ? sanitize_text_field( wp_unslash( $_GET[ $name ] ) ) : '';
	return 1 === preg_match( '/^[a-z0-9-]{1,80}$/', $value ) ? $value : '';
}

/**
 * A path with a query, the empty values left out.
 *
 * @param string                $path  A site path.
 * @param array<string, string> $query Name → value.
 * @param string                $hash  A fragment, with "#".
 * @return string
 */
function afoideli_catviews_at( $path, $query, $hash = '#browse' ) {
	$pairs = array();
	foreach ( array_filter( $query, static fn( $value ) => '' !== (string) $value ) as $name => $value ) {
		$pairs[] = $name . '=' . rawurlencode( (string) $value );
	}
	return $path . ( array() === $pairs ? '' : '?' . implode( '&', $pairs ) ) . $hash;
}

/**
 * The page's model with what its category shows in its own way; as it was for every other category.
 *
 * @param array $model afoideli_catpage_model().
 * @param array $hit   afoideli_catpage_route().
 * @return array
 */
function afoideli_catviews_model( $model, $hit ) {
	$uses = afoideli_catviews_uses( $model['id'], $model['lang'] );
	if ( array() !== $uses ) {
		return afoideli_catviews_wellness( $model, $hit, $uses );
	}
	if ( ! in_array( $model['id'], AFOIDELI_CATVIEWS_SURFACES, true ) ) {
		return $model;
	}
	$model['template'] = 'catalogue-surface';
	$model['also']     = afoideli_catviews_also( $model['id'], $model['lang'] );
	$model['opener']   = 1 === $model['number'] ? afoideli_catviews_opener( $model ) : array();
	$model['opens']    = 1 === count( $model['opener'] );
	if ( array() !== $model['opener'] ) {
		$model['opener_sizes'] = afoideli_tiles_room_sizes();
	}
	return 'wall-panels' === $model['id'] ? afoideli_catviews_designs( $model ) : afoideli_catviews_colours( $model );
}

/**
 * The photographs a surface category opens on, as the tiles' opener reads them (inc/tile-category.php): the rooms of its
 * collections; where none is a room, the picture of each collection, a sample or a floor, said for what it is by its words.
 *
 * @param array $model The model.
 * @return array
 */
function afoideli_catviews_opener( $model ) {
	$prefix = 'en' === $model['lang'] ? '/en' : '';
	$rooms  = array_filter( $model['sets'], static fn( $set ) => ! empty( $set['room'] ) );
	$from   = array() !== $rooms ? $rooms : array_slice( array_filter( $model['sets'], static fn( $set ) => '' !== $set['picture']['src'] ), 0, 1 );
	$deck   = array();
	foreach ( $from as $set ) {
		$picture        = $set['picture'];
		$picture['url'] = afoideli_family_media( $picture['src'] );
		$deck[]         = array(
			'id'      => $set['id'],
			'href'    => afoideli_url( $prefix . '/collections/' . $set['slug'] ),
			'name'    => $set['name'],
			'maker'   => $set['brand']['name'],
			'alt'     => $picture['alt'],
			'src'     => $picture['url'],
			'srcset'  => afoideli_family_srcset( $picture['url'], $picture['width'] ),
			'width'   => $picture['width'],
			'height'  => $picture['height'],
			'at'      => $picture['position'],
			'picture' => $picture,
		);
	}
	return $deck;
}

/**
 * The categories that stand beside one in its part of the menu and hold something, with the home's pictures.
 *
 * @param string $id   A category.
 * @param string $lang "el" or "en".
 * @return array<int, array{id: string, label: string, href: string, picture: array|null}>
 */
function afoideli_catviews_also( $id, $lang ) {
	$frame    = afoideli_frame_prepared( $lang );
	$families = array_column( (array) ( $frame['home']['families'] ?? array() ), null, 'id' );
	foreach ( (array) ( $frame['menu']['groups'] ?? array() ) as $group ) {
		if ( ! in_array( $id, (array) $group['categories'], true ) ) {
			continue;
		}
		$also = array();
		foreach ( $group['categories'] as $other ) {
			$family = $families[ $other ] ?? null;
			if ( $id === $other || null === $family || empty( $family['holds'] ) ) {
				continue;
			}
			$image  = is_array( $family['image'] ?? null ) ? $family['image'] : null;
			$also[] = array(
				'id'      => $other,
				'label'   => (string) $family['label'],
				'href'    => (string) $family['href'],
				'picture' => null === $image || ! str_starts_with( (string) $image['src'], '/media/' ) ? null : array( 'url' => afoideli_family_media( $image['src'] ) ) + $image,
			);
		}
		return $also;
	}
	return array();
}

// ------------------------------------------------------------------------------------------------- colours

/**
 * Natural materials and parquet: every colour; two of a collection side by side, where its technical table names each
 * (`view=compare`, `a`, `b`); its articles by format and grade (`view=formats`, `size`, `grade`). `of` names the
 * collection where several have the view. A value the page does not hold falls back to the first that is valid.
 *
 * @param array $model The model.
 * @return array
 */
function afoideli_catviews_colours( $model ) {
	$labels = $model['labels'];
	$sets   = array_column( $model['sets'], null, 'id' );
	$toned  = array_column( $model['colours'], null, 'id' );
	$able   = array(
		'compare' => array_filter( $sets, static fn( $set ) => isset( $toned[ $set['id'] ], $set['compare'] ) ),
		'formats' => array_filter( $sets, static fn( $set ) => isset( $toned[ $set['id'] ], $set['articles'] ) ),
	);
	$view   = afoideli_catviews_ask( 'view' );
	$view   = array() !== ( $able[ $view ] ?? array() ) ? $view : '';
	$prefix = 'en' === $model['lang'] ? '/en' : '';

	$model['view']  = $view;
	$model['query'] = array();
	$model['modes'] = array();
	if ( array() !== array_filter( $able ) ) {
		$model['modes'][] = array( $labels['colours'], $model['path'] . '#browse', '' === $view, null );
		foreach ( array_filter( $able ) as $id => $list ) {
			$model['modes'][] = array( $labels[ $id ], afoideli_catviews_at( $model['path'], array( 'view' => $id ) ), $id === $view, null );
		}
	}
	// The line's heading: the sub-category, the wood as its maker names it, else the word for colours.
	$only             = 1 === count( $sets ) ? reset( $sets ) : null;
	$model['heading'] = array(
		'text' => $labels['colours'],
		'path' => '',
	);
	if ( null !== $only && '' !== (string) ( $only['species'] ?? '' ) ) {
		$model['heading']['text'] = $only['species'];
	} elseif ( null !== $only && null === $model['sub'] ) {
		foreach ( afoideli_family_subs( afoideli_family_term( $model['id'], $model['lang'] ), $model['id'] ) as $sub ) {
			$list = afoideli_listing_list( AFOIDELI_CATPAGE_FAMILY, $model['lang'], $model['id'] . '-' . $sub['id'] );
			if ( null !== $list && ( $list['totals']['collection'] ?? 0 ) > 0 ) {
				$model['heading'] = array(
					'text' => $sub['name'],
					'path' => $model['base'] . '/' . $sub['id'],
				);
				break;
			}
		}
	} elseif ( null !== $model['sub'] ) {
		$model['heading']['text'] = $model['sub']['name'];
	}
	$model['line'] = afoideli_family_count( $labels, 'colour', array_sum( array_column( $model['colours'], 'total' ) ) );
	$model['bare'] = array_values( array_filter( $model['collections'], static fn( $card ) => ! isset( $toned[ $card['id'] ] ) ) );
	if ( '' === $view ) {
		return $model;
	}

	$of   = afoideli_catviews_ask( 'of' );
	$set  = $able[ $view ][ $of ] ?? reset( $able[ $view ] );
	$path = $prefix . '/collections/' . $set['slug'];
	$many = count( $able[ $view ] ) > 1;
	$own  = array_column( $set['colours'], null, 'id' );
	$model['query'] = array(
		'view' => $view,
		'of'   => $many ? $set['id'] : '',
	);
	$model['of'] = $many ? array_map(
		static fn( $one ) => array(
			'id'      => $one['id'],
			'text'    => $one['brand']['name'] . ' · ' . $one['name'],
			'current' => $one['id'] === $set['id'],
		),
		array_values( $able[ $view ] )
	) : array();

	if ( 'compare' === $view ) {
		$ids  = $set['compare']['columns'];
		$pair = array( afoideli_catviews_ask( 'a' ), afoideli_catviews_ask( 'b' ) );
		$pair[0] = in_array( $pair[0], $ids, true ) ? $pair[0] : $ids[0];
		if ( ! in_array( $pair[1], $ids, true ) || $pair[0] === $pair[1] ) {
			$pair[1] = $ids[ ( array_search( $pair[0], $ids, true ) + 1 ) % count( $ids ) ];
		}
		$model['query'] += array(
			'a' => $pair[0],
			'b' => $pair[1],
		);
		$model['line']    = '';
		$model['compare'] = array(
			'need'  => $set['compare']['need'],
			'rows'  => $set['compare']['rows'],
			'sides' => array_map(
				static fn( $id ) => array(
					'id'     => $id,
					'name'   => $own[ $id ]['name'],
					'note'   => $own[ $id ]['note'],
					'desc'   => $own[ $id ]['desc'],
					'swatch' => afoideli_family_media( $own[ $id ]['swatch'] ),
					'path'   => $path . '?col=' . rawurlencode( $id ) . '#range',
				),
				$pair
			),
			'all'   => array_map( static fn( $id ) => array( $id, trim( $own[ $id ]['note'] . ' ' . $own[ $id ]['name'] ) ), $ids ),
		);
		return $model;
	}

	$articles = $set['articles'];
	$sizes    = array_column( $articles['sizes'], null, 'id' );
	$size     = $sizes[ afoideli_catviews_ask( 'size' ) ] ?? $articles['sizes'][0];
	$codes    = $articles['codes'][ $size['id'] ];
	$grade    = afoideli_catviews_ask( 'grade' );
	$grade    = isset( $codes[ $grade ] ) ? $grade : (string) array_key_first( $codes );
	$cards    = array();
	foreach ( $set['colours'] as $colour ) {
		$code = $codes[ $grade ][ $colour['id'] ] ?? '';
		if ( '' !== $code ) {
			$cards[] = array(
				'name'   => $colour['name'],
				'note'   => $code,
				'swatch' => afoideli_family_media( $colour['swatch'] ),
				'path'   => $path . '?cod=' . rawurlencode( $code ) . '#range',
			);
		}
	}
	$model['query']  += array(
		'size'  => $size['id'],
		'grade' => $grade,
	);
	$model['line']    = afoideli_family_count( $labels, 'colour', count( $cards ) );
	$model['formats'] = array(
		'size'   => $size,
		'sizes'  => $articles['sizes'],
		'grade'  => $grade,
		'grades' => array_map( static fn( $one ) => $one + array( 'off' => ! isset( $codes[ $one['id'] ] ) ), $articles['grades'] ),
		'cards'  => $cards,
		// A footnote stands with the sizes that carry its mark; the longer marks are read first, «**» is not «*» twice.
		'legend' => afoideli_catviews_notes( $articles['legend'], $size['text'] . ' ' . $size['thickness'] ),
	);
	return $model;
}

/**
 * The footnotes a text refers to.
 *
 * @param array  $legend { badge, meaning } each.
 * @param string $text   The text with its marks.
 * @return array
 */
function afoideli_catviews_notes( $legend, $text ) {
	$found = array();
	$marks = array_column( $legend, 'badge' );
	usort( $marks, static fn( $a, $b ) => strlen( $b ) <=> strlen( $a ) );
	foreach ( array_filter( $marks, 'strlen' ) as $mark ) {
		if ( str_contains( $text, $mark ) ) {
			$found[] = $mark;
			$text    = str_replace( $mark, ' ', $text );
		}
	}
	return array_values( array_filter( $legend, static fn( $note ) => in_array( $note['badge'], $found, true ) ) );
}

// ------------------------------------------------------------------------------------------------- designs

/**
 * Wall panels: the collections by their relief or in a room (`as=settings`), or every design with its line, collection
 * and a search by name (`view=designs`; an address with a filter or a search is one too).
 *
 * @param array $model The model.
 * @return array
 */
function afoideli_catviews_designs( $model ) {
	$labels   = $model['labels'];
	$designs  = 'designs' === afoideli_catviews_ask( 'view' ) || $model['filtered'] || $model['number'] > 1 || array() === $model['sets'];
	$settings = ! $designs && 'settings' === afoideli_catviews_ask( 'as' );

	$model['view']    = $designs ? 'designs' : '';
	$model['heading'] = 1 === count( $model['makers'] ) ? array(
		'text' => $model['makers'][0]['name'],
		'path' => $model['makers'][0]['path'],
	) : array(
		'text' => $designs ? $labels['designs'] : $labels['collections'],
		'path' => '',
	);
	$model['modes']   = array(
		array( $labels['collections'], $model['path'] . '#browse', ! $designs, $model['counts']['coll'] ),
		array( $labels['designs'], afoideli_catviews_at( $model['path'], array( 'view' => 'designs' ) ), $designs, $model['products']['scope'] ),
	);
	$model['line']    = '';
	$model['query']   = $designs ? array( 'view' => 'designs' ) : array( 'as' => $settings ? 'settings' : '' );
	$model['reliefs'] = array();
	foreach ( $designs ? array() : $model['sets'] as $at => $set ) {
		$card    = $model['collections'][ $at ];
		$picture = ! $settings && null !== ( $set['close'] ?? null ) ? $set['close'] : $set['picture'];

		$picture['url']     = '' !== $picture['src'] ? afoideli_family_media( $picture['src'] ) : '';
		$model['reliefs'][] = array(
			'picture' => $picture,
			'line'    => $set['brand']['name'] . ' · ' . afoideli_family_count( $labels, 'design', $set['products'] ),
		) + $card;
	}
	$model['looks'] = array(
		array( $labels['textures'], $model['path'] . '#browse', ! $settings ),
		array( $labels['settings'], afoideli_catviews_at( $model['path'], array( 'as' => 'settings' ) ), $settings ),
	);
	return $model;
}

// ------------------------------------------------------------------------------------------------- uses

/**
 * The sub-categories a category shows whole, each as a large card, from the prepared frame (navigation.json's
 * `frame.allSubs`): wellness's four. Empty for every other category.
 *
 * @param string $id   A category.
 * @param string $lang "el" or "en".
 * @return array<int, array{id: string, label: string, href: string, holds: bool}>
 */
function afoideli_catviews_uses( $id, $lang ) {
	foreach ( (array) ( afoideli_frame_prepared( $lang )['categories'] ?? array() ) as $category ) {
		if ( $id === $category['id'] && ! empty( $category['whole'] ) ) {
			return (array) $category['subs'];
		}
	}
	return array();
}

/**
 * The cards of a category's uses, each with a photograph of a model that serves it: first one that serves nothing else.
 *
 * @param string $id   The category.
 * @param string $lang "el" or "en".
 * @param array  $uses afoideli_catviews_uses().
 * @param string $not  A use to leave out: the page's own.
 * @return array
 */
function afoideli_catviews_use_cards( $id, $lang, $uses, $not = '' ) {
	$list   = afoideli_listing_list( AFOIDELI_CATPAGE_FAMILY, $lang, $id );
	$models = null === $list ? array() : afoideli_listing_slice( afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY ), $list, 'product', 0, 48 );
	usort( $models, static fn( $a, $b ) => count( $a['uses'] ?? array() ) <=> count( $b['uses'] ?? array() ) );
	$cards = array();
	foreach ( $uses as $use ) {
		if ( $not === $use['id'] ) {
			continue;
		}
		$picture = null;
		foreach ( $models as $one ) {
			if ( in_array( $use['id'], $one['uses'] ?? array(), true ) && null !== ( $one['detail'] ?? null ) ) {
				$picture = array( 'url' => afoideli_family_media( $one['detail']['src'] ) ) + $one['detail'];
				break;
			}
		}
		$cards[] = $use + array( 'picture' => $picture );
	}
	return $cards;
}

/**
 * Wellness: its uses first; on a use's page its collections, each opening with that use chosen, then its models.
 *
 * @param array $model The model.
 * @param array $hit   The route's answer.
 * @param array $uses  afoideli_catviews_uses().
 * @return array
 */
function afoideli_catviews_wellness( $model, $hit, $uses ) {
	$own               = null === $hit['sub'] ? '' : $hit['sub']['id'];
	$model['template'] = 'catalogue-uses';
	$model['uses']     = 1 === $model['number'] ? afoideli_catviews_use_cards( $model['id'], $model['lang'], $uses, $own ) : array();
	$model['opens']    = '' !== $own;
	$model['query']    = array();
	foreach ( $model['collections'] as $at => $card ) {
		$model['collections'][ $at ]['open'] = $card['path'] . ( '' !== $own && $model['sets'][ $at ]['products'] > 0 ? '?use=' . rawurlencode( $own ) . '#products' : '' );
	}
	return $model;
}

/**
 * The query the other language's link keeps: the view as it is, the filters in the other language's words.
 *
 * @param array $model The model.
 * @param array $hit   The route's answer.
 * @return string
 */
function afoideli_catviews_query( $model, $hit ) {
	$words = array();
	if ( array() !== $model['state']['filters'] && null !== $hit['other'] ) {
		$definition = afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY );
		$other      = 'en' === $model['lang'] ? 'el' : 'en';
		foreach ( $model['state']['filters'] as $facet => $ids ) {
			$here  = array_column( afoideli_listing_all_choices( $definition, $hit['list'], $facet, 60 ), 'text', 'id' );
			$there = array_column( afoideli_listing_all_choices( $definition, $hit['other'], $facet, 60 ), 'text', 'id' );
			$words[ $facet ] = afoideli_lcat_translate( $facet, $model['id'], $model['lang'], (int) $ids[0], $here, $there );
		}
	}
	$query = afoideli_catviews_at( '', ( $model['query'] ?? array() ) + $words + array( 'q' => $model['state']['q'] ), '' );
	return ltrim( $query, '?' );
}

// ------------------------------------------------------------------------------------------------- nothing yet

/**
 * A category with a place of its own, or one of its uses, that holds nothing in the language (D-223): the same address
 * the listing will have, answered with a question to the showroom about exactly that. It comes after every family that
 * lists something, and before the old catalogue's page.
 *
 * @param array|null $family  What a family answered.
 * @param array      $request afoideli_current_request().
 * @return array|null
 */
function afoideli_catviews_ask_route( $family, $request ) {
	if ( null !== $family || ! is_array( $request ) || ! preg_match( '#^/categories/([a-z0-9-]+)(?:/([a-z0-9-]+))?$#', (string) ( $request['key'] ?? '' ), $match ) ) {
		return $family;
	}
	$lang = (string) $request['lang'];
	foreach ( (array) ( afoideli_frame_prepared( $lang )['categories'] ?? array() ) as $category ) {
		if ( $match[1] !== $category['id'] || empty( $category['fixed'] ) ) {
			continue;
		}
		$sub = null;
		if ( isset( $match[2] ) ) {
			foreach ( empty( $category['whole'] ) ? array() : (array) $category['subs'] as $one ) {
				$sub = $match[2] === $one['id'] ? $one : $sub;
			}
			if ( null === $sub ) {
				return null;
			}
		}
		if ( ! empty( null === $sub ? $category['holds'] : $sub['holds'] ) ) {
			return null;
		}
		return array(
			'ask'      => true,
			'category' => $category,
			'sub'      => $sub,
			'page'     => 'afoideli_catviews_ask_page',
		);
	}
	return null;
}
add_filter( 'afoideli_family_route', 'afoideli_catviews_ask_route', 20, 2 );

/**
 * The page of a category that holds nothing yet.
 *
 * @param array $hit     afoideli_catviews_ask_route().
 * @param array $request afoideli_current_request().
 * @return array|null
 */
function afoideli_catviews_ask_page( $hit, $request ) {
	return afoideli_family_page(
		AFOIDELI_CATPAGE_FAMILY,
		$request,
		static function ( $lang, $frame ) use ( $hit ) {
			$category = $hit['category'];
			$sub      = $hit['sub'];
			$labels   = afoideli_catpage_labels( $lang );
			$prefix   = 'en' === $lang ? '/en' : '';
			$data     = afoideli_frame_prepared( $lang );
			$image    = null === $sub ? ( array_column( (array) ( $data['home']['categories'] ?? array() ), 'image', 'id' )[ $category['id'] ] ?? null ) : null;
			$picture  = null;
			if ( is_array( $image ) ) {
				$picture        = $image;
				$picture['url'] = str_starts_with( $image['src'], '/media/' ) ? afoideli_family_media( $image['src'] ) : get_template_directory_uri() . '/assets/img' . $image['src'];
			}
			$name   = null === $sub ? (string) $category['label'] : (string) $sub['label'];
			$el     = '/categories/' . $category['id'] . ( null === $sub ? '' : '/' . $sub['id'] );
			$crumbs = afoideli_family_trail(
				$lang,
				$prefix,
				null === $sub ? array() : array(
					array(
						'label' => (string) $category['label'],
						'path'  => (string) $category['href'],
					),
				),
				$name
			);
			$model  = array(
				'lang'    => $lang,
				'labels'  => $labels,
				'name'    => $name,
				'crumbs'  => $crumbs,
				'trail'   => afoideli_word( $lang, 'site.shell.breadcrumb', 'en' === $lang ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' ),
				'picture' => $picture,
				'credit'  => is_array( $image['credit'] ?? null ) ? $image['credit'] : null,
				'lead'    => (string) ( $image['lead'] ?? ( 'en' === $lang ? 'Tell us what you are looking for. Our showroom will answer you with what we can offer.' : 'Πείτε μας τι αναζητάτε. Το showroom θα σας απαντήσει με όσα μπορούμε να προτείνουμε.' ) ),
				'ask'     => str_replace( '{label}', $name, afoideli_word( $lang, 'site.listing.askUs', 'en' === $lang ? 'Ask us about {label}' : 'Ρωτήστε μας για {label}' ) ),
				'href'    => $prefix . '/contact?type=info&category=' . $category['id'] . ( null === $sub ? '' : '/' . $sub['id'] ) . '#enquiry',
				'parent'  => (string) $category['label'],
				'uses'    => afoideli_catviews_use_cards( $category['id'], $lang, empty( $category['whole'] ) ? array() : (array) $category['subs'], null === $sub ? '' : $sub['id'] ),
				'child'   => null !== $sub,
				'assist'  => afoideli_family_assist( $lang ),
			);
			$title  = $name . ( null === $sub ? '' : ' · ' . $category['label'] ) . ' · ' . $labels['business'];
			return array(
				'main'    => afoideli_family_view( 'category-enquiry', array( 'afoideli_ce' => $model ) ),
				'islands' => new \stdClass(),
				'head'    => afoideli_family_head(
					$frame,
					array(
						'title'       => $title,
						'description' => $model['ask'] . '.',
						'path'        => $prefix . $el,
						'alternates'  => afoideli_family_alternates(
							array(
								'el' => $el,
								'en' => '/en' . $el,
							),
							array( 'el', 'en' )
						),
						'picture'     => null === $picture ? null : $picture + array( 'alt' => '' ),
						'hidden'      => true, // Nothing is listed yet: no search engine is sent here.
						'ld'          => static function ( $description, $canonical ) use ( $crumbs, $name, $lang ) {
							return afoideli_family_graph(
								array(
									array(
										'@type'      => 'WebPage',
										'@id'        => $canonical . '#page',
										'url'        => $canonical,
										'name'       => $name,
										'inLanguage' => $lang,
										'breadcrumb' => array( '@id' => $canonical . '#breadcrumb' ),
									),
									afoideli_family_breadcrumb( $crumbs, $canonical ),
								)
							);
						},
					)
				),
			);
		}
	);
}
