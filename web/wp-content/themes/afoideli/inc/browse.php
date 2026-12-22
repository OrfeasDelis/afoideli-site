<?php
/**
 * What to look at next (D-216): a collection's page ends on other collections, a product's on the other products of its
 * collection, so that no page of the catalogue is an end. Both come from the listing tables the import prepares (the
 * plugin's families `brand`, `catalogue-category` and `tile-category`): no record is read (D-103).
 *
 * The cards are the catalogue's (views/catalogue-card.php); their sheet is assets/css/editorial.css.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** How many cards a strip shows. */
const AFOIDELI_BROWSE = 4;

/** What stands beside what in a room: a collection that is alone in its category is followed by one of each of these. */
const AFOIDELI_BROWSE_BESIDE = array(
	array( 'tiles', 'natural-materials', 'parquet', 'wall-panels', 'shading' ),
	array( 'furniture', 'sanitary', 'taps', 'mirrors', 'accessories', 'radiators', 'wellness' ),
	array( 'kitchens', 'natural-materials', 'parquet', 'taps', 'tiles' ),
);

/**
 * The collections of a category from its listing, bounded.
 *
 * @param string $category A category.
 * @param string $lang     "el" or "en".
 * @param int    $limit    How many.
 * @return array
 */
function afoideli_browse_category( $category, $lang, $limit ) {
	$families = array(
		'tiles'     => 'tile-category',
		'taps'      => 'tap-category',
		'sanitary'  => 'sanitary-category',
		'furniture' => 'furniture-category',
	);
	$family = $families[ $category ] ?? 'catalogue-category';
	// The categories of one mapping are read once, together: a page asks for several of them.
	static $read = array();
	$whole       = 'catalogue-category' === $family;
	$key         = $lang . ':' . $family . ':' . ( $whole ? 96 : $limit );
	if ( ! isset( $read[ $key ] ) ) {
		$list         = afoideli_listing_list( $family, $lang, '' );
		$read[ $key ] = null === $list ? array() : afoideli_listing_slice( afoideli_family_definition( $family ), $list, 'collection', 0, $whole ? 96 : $limit );
	}
	if ( ! $whole ) {
		return $read[ $key ];
	}
	return array_slice( array_values( array_filter( $read[ $key ], static fn( $card ) => $category === $card['category'] ) ), 0, $limit );
}

/**
 * Some cards that follow one in its list, going round to the start: every page offers its own next ones.
 *
 * @param array  $cards The whole list, bounded.
 * @param string $uid   The card the page shows.
 * @param int    $count How many to take.
 * @return array
 */
function afoideli_browse_after( $cards, $uid, $count ) {
	$at     = array_search( $uid, array_column( $cards, 'id' ), true );
	$others = false === $at ? $cards : array_merge( array_slice( $cards, $at + 1 ), array_slice( $cards, 0, $at ) );
	return array_slice( $others, 0, $count );
}

/**
 * The other products of a product's collection.
 *
 * @param array  $record The product.
 * @param string $lang   "el" or "en".
 * @return array|null [ title, more, cards ], or null where it is the only one.
 */
function afoideli_browse_products( $record, $lang ) {
	$set        = is_string( $record['collection'] ?? null ) ? $record['collection'] : '';
	$definition = afoideli_family_definition( 'catalogue-category' );
	$list       = '' !== $set && null !== $definition ? afoideli_listing_list( 'catalogue-category', $lang, $set ) : null;
	$total      = (int) ( $list['totals']['product'] ?? 0 );
	if ( $total < 2 ) {
		return null;
	}
	$cards = afoideli_catpage_dress( afoideli_browse_after( afoideli_listing_slice( $definition, $list, 'product', 0, 96 ), (string) $record['id'], AFOIDELI_BROWSE ), 'product', $lang, false );
	// A tap's name in the page's language, as its category's cards say it; a name the list does not hold stays as printed.
	$cards = array_map( static fn( $card ) => array( 'name' => afoideli_tcat_card_heading( (string) $card['name'], (string) $card['name'], '', $lang ) ) + $card, $cards );
	if ( count( $cards ) > 1 && 1 === count( array_unique( array_column( $cards, 'line' ) ) ) ) {
		// What every card would say the same is not said on them.
		$cards = array_map( static fn( $card ) => array( 'line' => '' ) + $card, $cards );
	}
	return array(
		'title' => 'en' === $lang ? 'More from the collection' : 'Περισσότερα από τη συλλογή',
		'more'  => null,
		'cards' => $cards,
	);
}

/**
 * Other collections: the maker's of the same category first, then the maker's others, then the category's.
 *
 * @param array  $record The collection.
 * @param string $lang   "el" or "en".
 * @param array  $brand  Its maker as the page holds it: name, path.
 * @return array|null [ title, more, cards ], or null where there is no other.
 */
function afoideli_browse_collections( $record, $lang, $brand ) {
	$definition = afoideli_family_definition( 'brand' );
	if ( null === $definition || ! function_exists( 'afoideli_listing_list' ) ) {
		return null;
	}
	$prefix   = 'en' === $lang ? '/en' : '';
	$uid      = (string) $record['id'];
	$category = (string) $record['category'];
	$list     = afoideli_listing_list( 'brand', $lang, (string) $record['brand'] );
	$own      = null === $list ? array() : afoideli_listing_slice( $definition, $list, 'collection', 0, 96 );
	$ready    = array();
	$add      = static function ( $id, $name, $slug, $maker, $picture, $line ) use ( &$ready, $prefix ) {
		$picture['url'] = afoideli_family_media( $picture['src'] );
		$ready[ $id ]   = array(
			'id'      => $id,
			'kind'    => 'collection',
			'name'    => $name,
			'path'    => $prefix . '/collections/' . $slug,
			'maker'   => $maker,
			'line'    => $line,
			'summary' => '',
			'contain' => false,
			'picture' => $picture,
		);
	};
	$same   = afoideli_browse_after( array_values( array_filter( $own, static fn( $card ) => $category === $card['category'] ) ), $uid, AFOIDELI_BROWSE );
	$others = array_slice( array_values( array_filter( $own, static fn( $card ) => $category !== $card['category'] ) ), 0, max( 0, AFOIDELI_BROWSE - count( $same ) ) );
	foreach ( array_merge( $same, $others ) as $card ) {
		$add( $card['id'], $card['name'], $card['slug'], $brand['name'], $card['picture'], $category === $card['category'] ? '' : $card['label'] );
	}
	$only = array() !== $ready;
	if ( count( $ready ) < AFOIDELI_BROWSE ) {
		foreach ( afoideli_browse_after( afoideli_browse_category( $category, $lang, 96 ), $uid, 96 ) as $card ) {
			if ( count( $ready ) >= AFOIDELI_BROWSE ) {
				break;
			}
			if ( ! isset( $ready[ $card['id'] ] ) && $uid !== $card['id'] ) {
				$only = false;
				$add( $card['id'], $card['name'], $card['slug'], $card['brand']['name'], $card['picture'], '' );
			}
		}
	}
	// Alone in its category and its maker's only one: one collection from each category that stands beside it.
	$beside = array() === $ready;
	foreach ( $beside ? AFOIDELI_BROWSE_BESIDE : array() as $room ) {
		$at = array_search( $category, $room, true );
		if ( false === $at || array() !== $ready ) {
			continue;
		}
		foreach ( array_slice( array_merge( array_slice( $room, $at + 1 ), array_slice( $room, 0, $at ) ), 0, AFOIDELI_BROWSE ) as $other ) {
			foreach ( afoideli_browse_category( $other, $lang, 1 ) as $card ) {
				$add( $card['id'], $card['name'], $card['slug'], $card['brand']['name'], $card['picture'], (string) afoideli_family_category_name( $other, $lang ) );
			}
		}
	}
	if ( array() === $ready ) {
		return null;
	}
	if ( $only ) {
		// The strip's title names the brand they share.
		$ready = array_map( static fn( $card ) => array( 'maker' => '' ) + $card, $ready );
	}
	if ( $beside ) {
		return array(
			'title' => 'en' === $lang ? 'See also' : 'Δείτε επίσης',
			'more'  => null,
			'cards' => array_values( $ready ),
		);
	}
	return array(
		'title' => $only ? ( 'en' === $lang ? 'More from ' : 'Περισσότερα από ' ) . $brand['name'] : ( 'en' === $lang ? 'More collections' : 'Περισσότερες συλλογές' ),
		'more'  => array(
			'label' => $only ? ( 'en' === $lang ? 'All collections' : 'Όλες οι συλλογές' ) : afoideli_family_category_name( $category, $lang ),
			'path'  => $only ? $brand['path'] : $prefix . '/categories/' . $category,
		),
		'cards' => array_values( $ready ),
	);
}

/**
 * A strip of related cards, or nothing.
 *
 * @param array|null $strip afoideli_browse_products() or afoideli_browse_collections().
 * @param string     $lang  "el" or "en".
 * @return string
 */
function afoideli_browse_html( $strip, $lang ) {
	if ( null === $strip || array() === $strip['cards'] ) {
		return '';
	}
	ob_start();
	?>
<section class="br" aria-labelledby="browse-title">
	<div class="br-head"><h2 id="browse-title"><?php echo esc_html( $strip['title'] ); ?></h2><?php if ( null !== $strip['more'] ) : ?><a class="br-more" href="<?php echo esc_url( afoideli_url( $strip['more']['path'] ) ); ?>"><?php echo esc_html( $strip['more']['label'] ); ?></a><?php endif; ?></div>
	<div class="br-row">
	<?php afoideli_catpage_print( $strip['cards'], afoideli_catpage_labels( $lang ), '(max-width: 760px) 62vw, (max-width: 1560px) 23vw, 360px' ); ?>
	</div>
</section>
	<?php
	return (string) ob_get_clean();
}
