<?php
/**
 * The mirrors (docs/design/pages/CATALOGUE_CATEGORY.md, "D-230"): /categories/mirrors/ on the tiles category's opener, line,
 * tools, cards and script. Two views, the collections and the models; a collection with no model of its own stands among
 * the models as a collection. The kinds and the filters are the listing's (inc/listing/groups.php of the plugin), and what
 * the page offers follows what is published: a line of kinds from two, a filter where it narrows, a second view where it
 * would show something else. One collection alone is one photograph with its links.
 *
 * The address holds the whole selection by keys that are the same in both languages: `line` (one kind), `shape`, `mount`,
 * `light`, `frame`, `width`, `maker`, `set` (any of a group, repeated), `view` and `choose`. A choice of every group is met
 * by one documented version of one model (the listing's rows). The canonical is the path alone.
 *
 * It adds to inc/catalogue-category.php, whose route, head and words it uses. Everything comes from the listing tables; no
 * record is read (D-103).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The groups of the filters, in their order. */
const AFOIDELI_MIRRORS_FACETS = array( 'shape', 'mount', 'light', 'frame', 'width', 'maker', 'set' );

/** The kinds of card that are a model of the page: a product, or a collection without one. */
const AFOIDELI_MIRRORS_MODELS = array( 'product', 'reference' );

/** How many photographs of collections the opener draws from. */
const AFOIDELI_MIRRORS_SCENES = 12;

/**
 * The page's words: the tiles category's, and its own.
 *
 * @param string $lang "el" or "en".
 * @return array<string, string>
 */
function afoideli_mirrors_labels( $lang ) {
	$own = 'en' === $lang ? array(
		'looks'        => 'Mirror categories',
		'all'          => 'All',
		'all_looks'    => 'All categories',
		'models'       => 'Models',
		'apply'        => 'Show results',
		'to_models'    => 'View models',
		'to_sets'      => 'Browse collections',
		'empty'        => 'No mirrors match this selection.',
		'more_m'       => 'More models',
		'a_set'        => 'Collection',
		'result_one'   => '%d result',
		'result_other' => '%d results',
		'code_one'     => '%d reference',
		'code_other'   => '%d references',
	) : array(
		'looks'        => 'Κατηγορίες καθρεπτών',
		'all'          => 'Όλοι',
		'all_looks'    => 'Όλες οι κατηγορίες',
		'models'       => 'Μοντέλα',
		'apply'        => 'Προβολή αποτελεσμάτων',
		'to_models'    => 'Δείτε τα μοντέλα',
		'to_sets'      => 'Δείτε τις συλλογές',
		'empty'        => 'Δεν βρέθηκαν καθρέπτες για αυτή την επιλογή.',
		'more_m'       => 'Περισσότερα μοντέλα',
		'a_set'        => 'Συλλογή',
		'result_one'   => '%d αποτέλεσμα',
		'result_other' => '%d αποτελέσματα',
		'code_one'     => '%d κωδικός',
		'code_other'   => '%d κωδικοί',
	);
	$labels     = array_merge( afoideli_tiles_labels( $lang ), afoideli_catpage_labels( $lang ), array_intersect_key( afoideli_tiles_labels( $lang ), array( 'brands' => true, 'failed' => true ) ), $own );
	$definition = afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY );
	foreach ( AFOIDELI_MIRRORS_FACETS as $facet ) {
		$labels[ $facet ] = (string) $definition['facets'][ $facet ]['label'][ $lang ];
	}
	$labels['maker'] = 'en' === $lang ? 'Brand' : $labels['maker'];
	return $labels;
}

// ------------------------------------------------------------------------------------------------- the selection

/**
 * Every choice the page holds, by group and key, in the listing's order of the group: one read.
 *
 * @param array $list afoideli_listing_list().
 * @return array<string, array<string, array{id: int, text: string}>>
 */
function afoideli_mirrors_choices( $list ) {
	global $wpdb;
	$facets = array();
	foreach ( array_merge( array( 'line' ), AFOIDELI_MIRRORS_FACETS ) as $facet ) {
		$facets[ (int) afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY )['facets'][ $facet ]['id'] ] = $facet;
	}
	$t = afoideli_listing_tables();
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared -- the table name is the site's own, the groups are whole numbers.
	$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT facet, choice, label, sample FROM {$t['choices']} WHERE list_id = %d AND facet IN (" . implode( ',', array_keys( $facets ) ) . ') ORDER BY facet, ord LIMIT 1000', (int) $list['id'] ) );
	$found = array_fill_keys( $facets, array() );
	foreach ( (array) $rows as $row ) {
		$found[ $facets[ (int) $row->facet ] ][ (string) $row->sample ] = array(
			'id'   => (int) $row->choice,
			'text' => (string) $row->label,
		);
	}
	foreach ( array( 'line' => AFOIDELI_LISTING_PIECES['mirrors'] ) + AFOIDELI_LISTING_MIRRORS as $facet => $order ) {
		$found[ $facet ] = array_merge( array_intersect_key( $order, $found[ $facet ] ), $found[ $facet ] );
	}
	return $found;
}

/**
 * How many models hold each choice under some filters, by group: each model once, whatever number of its versions match.
 *
 * @param array                $list    afoideli_listing_list().
 * @param array<string, int[]> $filters Group → choice ids.
 * @param string               $only    A group to read alone, or "" for all.
 * @return array<int, array<int, int>> Group's number → choice id → models.
 */
function afoideli_mirrors_counts( $list, $filters, $only = '' ) {
	global $wpdb;
	$t      = afoideli_listing_tables();
	$facets = afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY )['facets'];
	$kinds  = "'" . implode( "','", AFOIDELI_MIRRORS_MODELS ) . "'";
	$sql    = "SELECT w.facet AS facet, w.choice AS choice, COUNT(DISTINCT s.item_id) AS n FROM {$t['scope']} s JOIN {$t['rows']} w ON w.item_id = s.item_id";
	$at     = 0;
	foreach ( $filters as $facet => $ids ) {
		$one  = 'f' . $at++;
		$sql .= " JOIN {$t['rows']} {$one} ON {$one}.item_id = w.item_id AND {$one}.row_no = w.row_no AND {$one}.facet = " . (int) $facets[ $facet ]['id'] . " AND {$one}.choice IN (" . implode( ',', array_map( 'intval', $ids ) ) . ')';
	}
	$sql .= ' WHERE s.list_id = ' . (int) $list['id'] . " AND s.kind IN ({$kinds})" . ( '' !== $only ? ' AND w.facet = ' . (int) $facets[ $only ]['id'] : '' ) . ' GROUP BY w.facet, w.choice';
	$found = array();
	// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- the tables are the site's own; everything else is a whole number or a constant.
	foreach ( (array) $wpdb->get_results( $sql ) as $row ) {
		$found[ (int) $row->facet ][ (int) $row->choice ] = (int) $row->n;
	}
	return $found;
}

/**
 * What the address asks for, of what the page holds: words it does not hold are ignored.
 *
 * @param array  $list  afoideli_listing_list().
 * @param string $later "product" or "collection" on a later page of either, else "".
 * @return array{choices: array, line: string, keys: array<string, string[]>, filters: array<string, int[]>, view: string, open: bool, totals: array, models: int, total: int}
 */
function afoideli_mirrors_state( $list, $later ) {
	$definition = afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY );
	$asked      = afoideli_family_query( array_merge( array( 'line', 'view', 'choose' ), AFOIDELI_MIRRORS_FACETS ), false );
	$choices    = afoideli_mirrors_choices( $list );
	$keys       = array();
	$filters    = array();
	$line       = (string) ( $asked['line'][0] ?? '' );
	$line       = isset( $choices['line'][ $line ] ) ? $line : '';
	if ( '' !== $line ) {
		$filters['line'] = array( $choices['line'][ $line ]['id'] );
	}
	foreach ( AFOIDELI_MIRRORS_FACETS as $facet ) {
		foreach ( array_keys( array_intersect_key( $choices[ $facet ], array_flip( array_slice( $asked[ $facet ] ?? array(), 0, 40 ) ) ) ) as $key ) {
			$keys[ $facet ][]    = (string) $key;
			$filters[ $facet ][] = $choices[ $facet ][ $key ]['id'];
		}
	}
	// A selection opens on the models, unless the address says the collections.
	$view   = (string) ( $asked['view'][0] ?? '' );
	$models = '' !== $later ? 'product' === $later : ( in_array( $view, array( 'products', 'models' ), true ) || ( 'collections' !== $view && array() !== $filters ) );
	$totals = afoideli_listing_totals( $definition, $list, $filters, '' );
	$count  = (int) $totals['product'] + (int) $totals['reference'];
	return array(
		'choices' => $choices,
		'line'    => $line,
		'keys'    => $keys,
		'filters' => $filters,
		'view'    => $models ? 'products' : 'collections',
		'open'    => isset( $asked['choose'] ),
		'totals'  => $totals,
		'models'  => $count,
		'total'   => $models ? $count : (int) $totals['collection'],
	);
}

/**
 * An address of the page. The collections are its plain view: they are named only beside a selection, which would open the
 * models otherwise.
 *
 * @param string                  $path A site path.
 * @param string                  $line A kind, or "".
 * @param array<string, string[]> $keys Group → keys.
 * @param string                  $view "products" or "collections".
 * @param string                  $hash A fragment with "#", or "".
 * @return string
 */
function afoideli_mirrors_at( $path, $line, $keys, $view, $hash = '#browse' ) {
	$pairs = '' !== $line ? array( 'line=' . $line ) : array();
	foreach ( AFOIDELI_MIRRORS_FACETS as $facet ) {
		foreach ( $keys[ $facet ] ?? array() as $key ) {
			$pairs[] = $facet . '=' . rawurlencode( $key );
		}
	}
	if ( 'products' === $view || array() !== $pairs ) {
		$pairs[] = 'view=' . $view;
	}
	return $path . ( array() === $pairs ? '' : '?' . implode( '&', $pairs ) ) . $hash;
}

/**
 * The filters: each group that would narrow the models of the chosen kind, or holds a choice; each choice some model of the
 * kind has, with the number the rest of the selection leaves it. None left: it cannot be ticked. A chosen one stays.
 *
 * @param array $list  afoideli_listing_list().
 * @param array $state afoideli_mirrors_state().
 * @param bool  $whole Whether the numbers are needed; without them each is that of the kind alone.
 * @return array<string, array<int, array{key: string, text: string, n: int, on: bool}>>
 */
function afoideli_mirrors_groups( $list, $state, $whole ) {
	$definition = afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY );
	$kind       = array_intersect_key( $state['filters'], array( 'line' => true ) );
	$base       = afoideli_mirrors_counts( $list, $kind );
	$scope      = $state['filters'] === $kind ? $state['models'] : array_sum( array_intersect_key( afoideli_listing_totals( $definition, $list, $kind, '' ), array_flip( AFOIDELI_MIRRORS_MODELS ) ) );
	$rest       = $whole && $state['filters'] !== $kind ? afoideli_mirrors_counts( $list, $state['filters'] ) : $base;
	$groups     = array();
	foreach ( AFOIDELI_MIRRORS_FACETS as $facet ) {
		$number  = (int) $definition['facets'][ $facet ]['id'];
		$chosen  = $state['keys'][ $facet ] ?? array();
		$counts  = $whole && array() !== $chosen ? afoideli_mirrors_counts( $list, array_diff_key( $state['filters'], array( $facet => true ) ), $facet ) : $rest;
		$narrows = array() !== $chosen;
		$options = array();
		foreach ( $state['choices'][ $facet ] as $key => $choice ) {
			$held = $base[ $number ][ $choice['id'] ] ?? 0;
			$on   = in_array( (string) $key, $chosen, true );
			if ( 0 === $held && ! $on ) {
				continue;
			}
			$narrows   = $narrows || $held < $scope;
			$options[] = array(
				'key'  => (string) $key,
				'text' => $choice['text'],
				'n'    => $counts[ $number ][ $choice['id'] ] ?? 0,
				'on'   => $on,
			);
		}
		if ( $narrows && array() !== $options ) {
			$groups[ $facet ] = $options;
		}
	}
	return $groups;
}

/**
 * The line of kinds: all, then each that holds a mirror, from two on. A kind keeps the filters where they leave it a model,
 * and opens alone where they do not.
 *
 * @param array  $list  afoideli_listing_list().
 * @param array  $state afoideli_mirrors_state().
 * @param string $path  The page's path.
 * @param string $all   The words for all.
 * @return array<int, array{id: string, text: string, path: string, current: bool}>
 */
function afoideli_mirrors_line( $list, $state, $path, $all ) {
	if ( count( $state['choices']['line'] ) < 2 ) {
		return array();
	}
	$rest   = array_diff_key( $state['filters'], array( 'line' => true ) );
	$number = (int) afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY )['facets']['line']['id'];
	$left   = array() !== $rest ? afoideli_mirrors_counts( $list, $rest, 'line' )[ $number ] ?? array() : null;
	$line   = array(
		array(
			'id'      => 'all',
			'text'    => $all,
			'path'    => afoideli_mirrors_at( $path, '', $state['keys'], $state['view'] ),
			'current' => '' === $state['line'],
		),
	);
	foreach ( $state['choices']['line'] as $kind => $choice ) {
		$line[] = array(
			'id'      => (string) $kind,
			'text'    => $choice['text'],
			'path'    => afoideli_mirrors_at( $path, (string) $kind, null === $left || ! empty( $left[ $choice['id'] ] ) ? $state['keys'] : array(), 'products' ),
			'current' => $state['line'] === (string) $kind,
		);
	}
	return $line;
}

// ------------------------------------------------------------------------------------------------- the cards

/**
 * Cards of the listing tables made ready to print (views/catalogue-mirror-card.php).
 *
 * @param array                 $cards  Cards of afoideli_listing_slice().
 * @param bool                  $models Whether they stand among the models.
 * @param array<string, array>  $only   Of a collection some of whose models match, the one that does: collection → its card.
 * @param string                $prefix "" or "/en".
 * @param array<string, string> $labels afoideli_mirrors_labels().
 * @return array
 */
function afoideli_mirrors_dress( $cards, $models, $only, $prefix, $labels ) {
	$ready = array();
	foreach ( $cards as $card ) {
		$product = 'product' === $card['_kind'];
		$one     = $only[ $card['id'] ] ?? null;
		$picture = null !== $one && '' !== $one['picture']['src'] ? $one['picture'] : $card['picture'];

		$picture['url'] = afoideli_family_media( $picture['src'] );
		$ready[]        = array(
			'id'      => $card['id'],
			'name'    => $card['name'],
			'path'    => $prefix . ( $product ? '/products/' : '/collections/' ) . $card['slug'],
			'brand'   => array(
				'name' => $card['brand']['name'],
				'path' => $card['profile'] ? $prefix . '/brands/' . $card['brand']['id'] : '',
			),
			'line'    => $models ? implode( ' · ', array_filter( array( $card['kind'], $card['width'], $product ? '' : $labels['a_set'] ), 'strlen' ) ) : '',
			'picture' => $picture,
		);
	}
	return $ready;
}

/**
 * The models of a page: the products, then the collections without one, as one sequence.
 *
 * @param array $list   afoideli_listing_list().
 * @param array $state  afoideli_mirrors_state().
 * @param int   $offset How many to pass over.
 * @param int   $batch  How many to return.
 * @return array Cards.
 */
function afoideli_mirrors_models( $list, $state, $offset, $batch ) {
	$definition = afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY );
	$products   = (int) $state['totals']['product'];
	$cards      = $offset < $products ? afoideli_listing_slice( $definition, $list, 'product', $offset, $batch, $state['filters'] ) : array();
	if ( count( $cards ) < $batch && $state['totals']['reference'] > 0 ) {
		$cards = array_merge( $cards, afoideli_listing_slice( $definition, $list, 'reference', max( 0, $offset - $products ), $batch - count( $cards ), $state['filters'] ) );
	}
	return $cards;
}

/**
 * Of the collections shown, those of whose several models the selection leaves one: that model's card, whose photograph the
 * collection then shows.
 *
 * @param array $list  afoideli_listing_list().
 * @param array $state afoideli_mirrors_state().
 * @param array $cards The collections' cards.
 * @return array<string, array> Collection → the product's card.
 */
function afoideli_mirrors_single( $list, $state, $cards ) {
	$many = array_column( array_filter( $cards, static fn( $card ) => $card['models'] > 1 ), 'id' );
	if ( array() === $state['filters'] || array() === $many ) {
		return array();
	}
	$definition = afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY );
	$single     = array_keys( afoideli_listing_through_counts( $definition, $list, 'product', $many, $state['filters'], '' ), 1, true );
	$ids        = array_column( array_intersect_key( $state['choices']['set'], array_flip( $single ) ), 'id' );
	$found      = array();
	foreach ( array() !== $ids ? afoideli_listing_slice( $definition, $list, 'product', 0, 96, array( 'set' => $ids ) + $state['filters'] ) : array() as $card ) {
		$found[ $card['_set'] ] = $card;
	}
	return $found;
}

// ------------------------------------------------------------------------------------------------- the page

/**
 * The photographs the page opens on, as the tiles' opener reads them: a cleared, lying one of each collection that has it.
 *
 * @param array  $cards  The first collections of the category.
 * @param string $prefix "" or "/en".
 * @return array<int, array>
 */
function afoideli_mirrors_deck( $cards, $prefix ) {
	$deck = array();
	foreach ( array_slice( array_filter( $cards, static fn( $card ) => null !== $card['scene'] ), 0, AFOIDELI_MIRRORS_SCENES ) as $card ) {
		$url    = afoideli_family_media( $card['scene']['src'] );
		$deck[] = array(
			'id'     => $card['id'],
			'href'   => afoideli_url( $prefix . '/collections/' . $card['slug'] ),
			'name'   => $card['name'],
			'maker'  => $card['brand']['name'],
			'alt'    => $card['scene']['alt'],
			'src'    => $url,
			'srcset' => afoideli_family_srcset( $url, $card['scene']['width'] ),
			'width'  => $card['scene']['width'],
			'height' => $card['scene']['height'],
			'at'     => $card['scene']['position'],
		);
	}
	return $deck;
}

/**
 * Everything the view and the head print.
 *
 * @param array  $hit  afoideli_catpage_route().
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_mirrors_model( $hit, $lang ) {
	$definition = afoideli_family_definition( AFOIDELI_CATPAGE_FAMILY );
	$list       = $hit['list'];
	$state      = $hit['state'];
	$labels     = afoideli_mirrors_labels( $lang );
	$prefix     = 'en' === $lang ? '/en' : '';
	$path       = $prefix . '/categories/' . $hit['id'];
	$batch      = afoideli_family_batch( AFOIDELI_CATPAGE_FAMILY );
	$number     = (int) $hit['number'];
	$offset     = ( $number - 1 ) * $batch;
	$models     = 'products' === $state['view'];
	$sets       = (int) $list['totals']['collection'];
	$all        = (int) $list['totals']['product'] + (int) $list['totals']['reference'];

	// The first collections, read once for the opener and, where nothing is chosen, for the cards.
	$first = 1 === $number ? afoideli_listing_slice( $definition, $list, 'collection', 0, $batch ) : array();
	$deck  = afoideli_mirrors_deck( $first, $prefix );
	if ( $models ) {
		$cards = afoideli_mirrors_models( $list, $state, $offset, $batch );
	} else {
		$cards = 1 === $number && array() === $state['filters'] ? $first : afoideli_listing_slice( $definition, $list, 'collection', $offset, $batch, $state['filters'] );
	}
	$ready = afoideli_mirrors_dress( $cards, $models, $models ? array() : afoideli_mirrors_single( $list, $state, $cards ), $prefix, $labels );

	// One collection without a model of its own: its photograph opens the page and is not shown again under it.
	$lone = null;
	if ( 1 === $sets && 1 === $all && 0 === (int) $list['totals']['product'] && 1 === count( $deck ) ) {
		$own  = afoideli_mirrors_dress( $first, false, array(), $prefix, $labels )[0];
		$lone = $own + array(
			'summary' => $first[0]['summary'],
			'codes'   => $first[0]['codes'] > 0 ? afoideli_family_count( $labels, 'code', $first[0]['codes'] ) : '',
		);
	}

	$groups = null === $lone ? afoideli_mirrors_groups( $list, $state, $state['open'] ) : array();
	$line   = afoideli_mirrors_line( $list, $state, $path, $labels['all'] );
	// Where no collection has a model of its own the two views would show the same.
	$views = array();
	foreach ( (int) $list['totals']['product'] > 0 ? array( 'collections', 'products' ) : array() as $view ) {
		$views[ $view ] = array(
			'path'    => afoideli_mirrors_at( $path, $state['line'], $state['keys'], $view ),
			'current' => $state['view'] === $view,
		);
	}
	$applied = array();
	foreach ( $state['keys'] as $facet => $chosen ) {
		foreach ( $chosen as $key ) {
			$without   = array( $facet => array_values( array_diff( $chosen, array( $key ) ) ) ) + $state['keys'];
			$applied[] = array(
				'text' => $state['choices'][ $facet ][ $key ]['text'],
				'path' => afoideli_mirrors_at( $path, $state['line'], $without, $state['view'] ),
			);
		}
	}
	$makers = array();
	foreach ( $state['choices']['maker'] as $id => $maker ) {
		$makers[ $id ] = array(
			'name' => $maker['text'],
			'path' => $prefix . '/brands/' . $id,
		);
	}
	// A maker without a profile is on the cards by its name alone.
	foreach ( $ready as $card ) {
		if ( '' === $card['brand']['path'] ) {
			$makers = array_filter( $makers, static fn( $maker ) => $maker['name'] !== $card['brand']['name'] );
		}
	}
	$next     = $offset + count( $cards ) < $state['total'] ? afoideli_mirrors_at( afoideli_family_sequence_path( $path, $models ? 'product' : 'collection', $number + 1 ), $state['line'], $state['keys'], $state['view'], '' ) : '';
	$filtered = array() !== $state['filters'];
	$view     = $models ? 'product' : 'collection';
	$other    = $hit['other'];
	if ( is_array( $other ) ) {
		$other['totals']['product'] = (int) ( $other['totals']['product'] ?? 0 ) + (int) ( $other['totals']['reference'] ?? 0 );
	}
	// The tiles' script needs something to do: a line, a filter, a view, a later page or a second photograph.
	$works = null === $lone && ( array() !== $line || array() !== $groups || array() !== $views || '' !== $next || count( $deck ) > 1 );
	return array(
		'lang'         => $lang,
		'langs'        => $hit['langs'],
		'labels'       => $labels,
		'id'           => $hit['id'],
		'name'         => $hit['category']->name,
		'sub'          => null,
		'base'         => $path,
		'path'         => $path,
		'number'       => $number,
		'sequence'     => $view,
		'here'         => afoideli_family_sequence_path( $path, $view, $number ),
		'other'        => $other,
		'batch'        => $batch,
		'offset'       => $offset,
		'home'         => array(
			'label' => afoideli_word( $lang, 'site.common.home', 'en' === $lang ? 'Home' : 'Αρχική' ),
			'path'  => '' === $prefix ? '/' : '/en',
		),
		'trail'        => afoideli_word( $lang, 'site.shell.breadcrumb', 'en' === $lang ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' ),
		'state'        => $state,
		'models'       => $models,
		'cards'        => $ready,
		// What the head and the structured data say: the cards the page shows.
		'collections'  => $models ? array() : $ready,
		'products'     => array(
			'cards'  => $models ? $ready : array(),
			'total'  => $state['total'],
			'offset' => $offset,
		),
		'colours'      => array(),
		'counts'       => array(
			'coll' => $sets,
			'prod' => (int) $list['totals']['product'],
		),
		'makers'       => array_values( $makers ),
		'lone'         => $lone,
		'deck'         => $deck,
		'line'         => $line,
		'groups'       => $groups,
		'views'        => $views,
		'applied'      => $applied,
		'filtered'     => $filtered,
		'status'       => afoideli_family_count( $labels, $models ? 'result' : 'coll', $state['total'] ),
		'here_now'     => afoideli_mirrors_at( $path, $state['line'], $state['keys'], $state['view'], '' ),
		'clean'        => afoideli_mirrors_at( $path, '', array(), $state['view'] ),
		'next'         => $next,
		'template'     => 'catalogue-mirrors',
		'script'       => $works ? 'assets/js/tile-category.js' : '',
		'keep'         => ltrim( afoideli_mirrors_at( '', $state['line'], $state['keys'], $filtered || ( $models && 1 === $number ) ? $state['view'] : '', '' ), '?' ),
		'hidden'       => $filtered || $state['open'] || ( $models && 1 === $number ),
		// One photograph is the page's first picture; of several the page's own script draws one.
		'opener'       => array_map( static fn( $scene ) => array( 'picture' => array( 'url' => $scene['src'] ) + $scene ), $deck ),
		'opens'        => count( $deck ) < 2,
		'opener_sizes' => array() !== $deck ? afoideli_tiles_room_sizes() : ( $models ? afoideli_mirrors_sizes() : afoideli_tiles_card_sizes() ),
		'assist'       => afoideli_family_assist( $lang ),
	);
}

/**
 * What a model's picture asks for: two columns to 1,050 px and four from there.
 *
 * @return string
 */
function afoideli_mirrors_sizes() {
	return '(max-width: 760px) calc(50vw - 26px), (max-width: 1050px) calc(45.65vw - 7px), (max-width: 1560px) calc(22.825vw - 15px), 341px';
}

/**
 * The page's script: the tiles category's, which works on the same markup, or none where there is nothing to change.
 *
 * @param string[] $files  The page's scripts.
 * @param mixed    $record The page's record.
 * @return string[]
 */
function afoideli_mirrors_scripts( $files, $record ) {
	return is_array( $record ) && isset( $record['script'] ) ? array_values( array_filter( array( $record['script'] ), 'strlen' ) ) : $files;
}
add_filter( 'afoideli_page_scripts', 'afoideli_mirrors_scripts', 20, 2 );
