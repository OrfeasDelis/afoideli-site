<?php
/**
 * The sanitary category's mapping (the plugin's inc/listing/families/sanitary-category.php) on small records: kind and
 * mounting combinations, which sub-category lists a WC, a bidet and a bath, a product's own finish with its sample, a
 * finish heading in `group` (as Itaca's), a record that documents little, and the order.
 */

$brand = array( 'id' => 'fx-sani', 'name' => 'Fx Sani' );
$set   = array(
	'id'       => 'fx-sani-aria',
	'slug'     => 'fx-sani-aria',
	'name'     => 'Aria',
	'brand'    => 'fx-sani',
	'category' => 'sanitary',
	'summary'  => array( 'el' => 'Περίληψη', 'en' => 'Summary' ),
	'keyFacts' => array( array( 'label' => array( 'el' => 'Σχεδιαστής', 'en' => 'Designer' ), 'value' => 'Studio Fx' ) ),
	'colours'  => array(
		array( 'id' => 'bianco', 'name' => 'Bianco', 'swatch' => '/media/fx/bianco.webp' ),
		array( 'id' => 'nero', 'name' => 'Nero', 'swatch' => '/media/fx/nero.webp', 'status' => 'unavailable' ),
	),
);
$wc    = array(
	'id'         => 'fx-sani-aria-wc',
	'slug'       => 'fx-sani-aria-wc',
	'name'       => 'Aria WC',
	'brand'      => 'fx-sani',
	'collection' => 'fx-sani-aria',
	'category'   => 'sanitary',
	'type'       => array( 'el' => 'Κρεμαστή λεκάνη', 'en' => 'Wall-hung WC' ),
	'kind'       => 'wc',
	'mounting'   => array( 'wall-hung', 'back-to-wall' ),
	'subs'       => array( 'wc' ),
	'keyFacts'   => array(
		array( 'label' => array( 'el' => 'Κωδικός', 'en' => 'Code' ), 'value' => 'ARWC' ),
		array( 'label' => array( 'el' => 'Διαστάσεις', 'en' => 'Dimensions' ), 'value' => '36x55 cm' ),
	),
	'finishes'   => array(
		array( 'id' => 'bianco', 'name' => 'Bianco', 'swatch' => '/media/fx/wc-bianco.webp', 'note' => 'BI' ),
		array( 'id' => 'agave', 'name' => array( 'el' => 'Αγαύη', 'en' => 'Agave' ), 'swatch' => '/media/fx/wc-agave.webp' ),
		array( 'id' => 'seat', 'name' => 'Seat', 'separate' => true ),
	),
);
$bidet = array(
	'id'         => 'fx-sani-aria-bidet',
	'slug'       => 'fx-sani-aria-bidet',
	'name'       => 'Aria Bidet',
	'brand'      => 'fx-sani',
	'collection' => 'fx-sani-aria',
	'category'   => 'sanitary',
	'kind'       => 'bidet',
	'mounting'   => array( 'floor-standing' ),
	'subs'       => array( 'bidets' ),
	'finishes'   => array(
		// A heading in `group`, as Itaca's finishes hold theirs (D-100): two parts with the same finish name.
		array( 'id' => 'c-bianco', 'name' => 'BIANCO', 'group' => array( 'el' => 'Κεραμικό', 'en' => 'Ceramic' ), 'swatch' => '/media/fx/c-bianco.webp' ),
		array( 'id' => 'w-bianco', 'name' => 'Bianco', 'group' => array( 'el' => 'Έπιπλο', 'en' => 'Cabinet' ), 'swatch' => '/media/fx/w-bianco.webp' ),
	),
);
$bath  = array(
	'id'         => 'fx-sani-aria-bath',
	'slug'       => 'fx-sani-aria-bath',
	'name'       => 'Aria Bath',
	'brand'      => 'fx-sani',
	'collection' => 'fx-sani-aria',
	'category'   => 'sanitary',
	'kind'       => 'bath',
	'mounting'   => array( 'freestanding' ),
	'subs'       => array( 'baths' ),
);
// A fitting with no category of its own: counted through its collection, listed in All only (its collection has no
// `sub`); it documents nothing else.
$fitting = array( 'id' => 'fx-sani-aria-fitting', 'slug' => 'fx-sani-aria-fitting', 'name' => 'Fitting', 'brand' => 'fx-sani', 'collection' => 'fx-sani-aria' );

$definition = afoideli_listing_family( 'sanitary-category' );
$context    = static function ( array $products, array $collections = array(), array $unpublished = array() ) use ( $definition, $brand, $set ) {
	return call_user_func( $definition['prepare'], new Afd_Test_Source( array( 'brand' => array( $brand ), 'collection' => array() !== $collections ? $collections : array( $set ), 'product' => $products ), $unpublished ), 'sanitary-category' );
};
$values     = static function ( array $rows, string $facet ): array {
	$out = array();
	foreach ( $rows as $row ) {
		foreach ( $row[ $facet ] ?? array() as $value ) {
			$out[ $value[0] ] = $value[1];
		}
	}
	return $out;
};

return array(
	'the mapping is valid and matches a collection through its products' => static function () use ( $definition ) {
		afd_same( array(), afoideli_listing_definition_problems( $definition ) );
		afd_same( array( 'collection' => 'product' ), $definition['through'] );
		afd_same( array( 'line', 'finish', 'maker', 'set' ), array_keys( $definition['facets'] ), 'one Type filter, no separate kind and mounting (D-211)' );
		afd_same( array_keys( AFOIDELI_LISTING_PIECES['sanitary'] ), $definition['facets']['line']['values'] );
	},
	'the general type is on every row of the card, with the colour of each row (D-211)' => static function () use ( $definition, $context, $wc ) {
		$card = call_user_func( $definition['project'], 'product', $wc, 'el', $context( array( $wc ) ) );
		afd_same( 2, count( $card['rows'] ), 'one row for each finish' );
		foreach ( $card['rows'] as $row ) {
			afd_same( array( array( 'fx-sani', 'Fx Sani' ) ), $row['maker'] );
			afd_same( array( array( 'fx-sani-aria', 'Aria' ) ), $row['set'] );
			afd_same( array( array( 'wc-wall', 'Κρεμαστές λεκάνες', '' ) ), $row['line'] );
			afd_same( 1, count( $row['finish'] ) );
		}
	},
	'a finish is offered by its colour, and the card keeps the maker\'s own samples' => static function () use ( $definition, $context, $wc ) {
		$card = call_user_func( $definition['project'], 'product', $wc, 'el', $context( array( $wc ) ) );
		afd_same( array( 'white', 'Λευκό', '/media/fx/wc-bianco.webp' ), $card['rows'][0]['finish'][0] );
		afd_same( array( 'green', 'Πράσινο', '/media/fx/wc-agave.webp' ), $card['rows'][1]['finish'][0] );
		afd_same( 2, $card['card']['finishes'], 'the article sold separately is not a finish' );
		afd_same( array( '/media/fx/wc-bianco.webp', '/media/fx/wc-agave.webp' ), $card['card']['strip'] );
		afd_same( 'ARWC · 36x55 cm', $card['card']['facts'] );
		afd_true( in_array( 'bi', $card['search'], true ), 'a finish note (a code) is searched' );
		afd_true( in_array( 'arwc36x55cm', $card['search'], true ), 'the facts line is searched' );
	},
	'toilets, bidets and baths are listed by their own subs' => static function () use ( $definition, $context, $wc, $bidet, $bath ) {
		$ctx = $context( array( $wc, $bidet, $bath ) );
		afd_same( array( 'wc' ), call_user_func( $definition['project'], 'product', $wc, 'en', $ctx )['subs'] );
		afd_same( array( 'bidets' ), call_user_func( $definition['project'], 'product', $bidet, 'en', $ctx )['subs'] );
		afd_same( array( 'baths' ), call_user_func( $definition['project'], 'product', $bath, 'en', $ctx )['subs'] );
		$collection = call_user_func( $definition['project'], 'collection', array( 'id' => 'fx-sani-aria', 'slug' => 'fx-sani-aria', 'name' => 'Aria', 'brand' => 'fx-sani', 'category' => 'sanitary' ), 'en', $ctx );
		$subs       = $collection['subs'];
		sort( $subs );
		afd_same( array( 'baths', 'bidets', 'wc' ), $subs, 'a collection is on the page of each sub-category one of its products is on' );
		afd_same( array( '' => 3, 'wc' => 1, 'bidets' => 1, 'baths' => 1 ), (array) $collection['card']['counts'] );
	},
	'a product without subs takes its collection\'s sub; empty subs keep it in All only' => static function () use ( $definition, $context, $set, $wc, $fitting ) {
		$with_sub        = $set;
		$with_sub['sub'] = 'washbasins';
		$plain           = $wc;
		unset( $plain['subs'] );
		$ctx = $context( array( $plain ), array( $with_sub ) );
		afd_same( array( 'washbasins' ), call_user_func( $definition['project'], 'product', $plain, 'en', $ctx )['subs'] );
		$none         = $wc;
		$none['subs'] = array();
		afd_same( array(), call_user_func( $definition['project'], 'product', $none, 'en', $ctx )['subs'] );
		afd_same( array( 'washbasins' ), call_user_func( $definition['project'], 'product', $fitting, 'en', $ctx )['subs'], 'a product with no category counts through its collection' );
	},
	'a finish heading in group is kept for the chart, and two parts of one name are one choice' => static function () use ( $definition, $context, $bidet, $values ) {
		$card = call_user_func( $definition['project'], 'product', $bidet, 'en', $context( array( $bidet ) ) );
		afd_same( 1, count( $card['rows'] ), 'BIANCO and Bianco are one colour' );
		afd_same( 2, count( $card['card']['chart'] ), 'the chart keeps both parts' );
		afd_same( array( 'Ceramic', 'Cabinet' ), array_column( $card['card']['chart'], 4 ) );
		afd_same( $card['card']['chart'][0][0], $card['card']['chart'][1][0], 'both rows of the chart name the same choice' );
		afd_same( afoideli_listing_choice_id( 'sanitary-category', 'en', 'finish', 'white' ), $card['card']['chart'][0][0] );
		afd_same( array( 'bidet-floor' => 'Floor-standing bidets' ), $values( $card['rows'], 'line' ) );
	},
	'a record that documents little has a card, one row with its maker and collection, and no invented value' => static function () use ( $definition, $context, $fitting ) {
		$card = call_user_func( $definition['project'], 'product', $fitting, 'en', $context( array( $fitting ) ) );
		afd_same( array( array( 'maker' => array( array( 'fx-sani', 'Fx Sani' ) ), 'set' => array( array( 'fx-sani-aria', 'Aria' ) ) ) ), $card['rows'] );
		afd_same( '', $card['card']['type'] );
		afd_same( array(), $card['card']['kinds'] );
		afd_same( 0, $card['card']['finishes'] );
		afd_same( '', $card['card']['picture']['src'] );
		afd_same( 'Fx Sani · Aria', $card['card']['line'] );
	},
	'a product of another category, an unpublished collection\'s fitting, or one without a slug is not a card' => static function () use ( $definition, $context, $wc, $fitting ) {
		$other             = $wc;
		$other['category'] = 'taps';
		afd_same( null, call_user_func( $definition['project'], 'product', $other, 'en', $context( array( $other ) ) ) );
		afd_same( null, call_user_func( $definition['project'], 'product', $fitting, 'en', $context( array( $fitting ), array(), array( 'collection:fx-sani-aria:en' ) ) ) );
		$unslugged = $wc;
		unset( $unslugged['slug'] );
		afd_same( null, call_user_func( $definition['project'], 'product', $unslugged, 'en', $context( array( $wc ) ) ) );
	},
	'a collection card: five samples of its available colours, no rows of its own' => static function () use ( $definition, $context, $set, $wc ) {
		$card = call_user_func( $definition['project'], 'collection', $set, 'el', $context( array( $wc ) ) );
		afd_true( ! isset( $card['card']['designer'] ) && ! isset( $card['card']['summary'] ), 'its designer and summary are on its page' );
		afd_same( array( '/media/fx/bianco.webp' ), $card['card']['swatches'], 'an unavailable colour gives no sample' );
		afd_same( array(), $card['rows'] );
	},
	'a collection opens a page on its own cleared, wide photograph, or on none (D-222)' => static function () use ( $definition, $context, $set, $wc ) {
		$alt  = array( 'el' => 'Μπάνιο', 'en' => 'Bathroom' );
		$room = array( 'src' => '/media/fx/room.webp', 'width' => 1600, 'height' => 1100, 'alt' => $alt, 'rights' => 'cleared', 'position' => '50% 60%' );
		$card = array( 'src' => '/media/fx/card.webp', 'width' => 900, 'height' => 1300, 'rights' => 'cleared', 'alt' => $alt );
		$of   = static function ( array $media ) use ( $definition, $context, $set, $wc ) {
			return call_user_func( $definition['project'], 'collection', array( 'media' => $media ) + $set, 'el', $context( array( $wc ) ) )['card'];
		};
		$made = $of( array( 'hero' => $room, 'card' => $card ) );
		afd_same( array( '/media/fx/room.webp', 'Μπάνιο', '50% 60%' ), array( $made['room']['src'], $made['room']['alt'], $made['room']['position'] ) );
		afd_same( '/media/fx/card.webp', $made['picture']['src'], 'the card takes the upright photograph' );
		afd_same( '/media/fx/room.webp', $of( array( 'hero' => $room ) )['picture']['src'], 'else the room' );
		afd_same( null, $of( array( 'hero' => array( 'rights' => 'request' ) + $room ) )['room'], 'not cleared' );
		afd_same( null, $of( array( 'hero' => array( 'width' => 900, 'height' => 600 ) + $room ) )['room'], 'too narrow' );
		afd_same( null, $of( array( 'hero' => $card ) )['room'], 'upright' );
		afd_same( '/media/fx/second.webp', $of( array( 'hero' => $card, 'gallery' => array( array( 'src' => '/media/fx/second.webp' ) + $room ) ) )['room']['src'], 'the gallery serves where the hero does not' );
	},
	'a collection knows which colours each type holds on each page, and where its own page shows them' => static function () use ( $definition, $context, $set, $wc, $bidet, $fitting ) {
		$id   = static fn( $facet, $key ) => afoideli_listing_choice_id( 'sanitary-category', 'en', $facet, $key );
		$card = call_user_func( $definition['project'], 'collection', $set, 'en', $context( array( $wc, $bidet, $fitting ) ) )['card'];
		afd_same( array( $id( 'finish', 'white' ), $id( 'finish', 'green' ) ), $card['holds']['wc'][ $id( 'line', 'wc-wall' ) ] );
		afd_true( ! isset( $card['holds']['wc'][ $id( 'line', 'bidet-floor' ) ] ), 'a bidet is not on the WCs\' page' );
		afd_same( array(), $card['holds'][''][0], 'a piece of no type and no colour' );
		afd_same( 'wc-wall', $card['fits'][ $id( 'line', 'wc-wall' ) ] );
		$back = array( 'id' => 'fx-back', 'slug' => 'fx-back', 'mounting' => array( 'back-to-wall' ) ) + $bidet;
		$card = call_user_func( $definition['project'], 'collection', $set, 'en', $context( array( $bidet, $back ) ) )['card'];
		afd_same( 'bidet', $card['fits'][ $id( 'line', 'bidet-floor' ) ], 'two installations of one type open the fixture, so none is lost' );
	},
	'the order: collections by order, then most products, then name; products one of each collection in turn, those with a code first' => static function () use ( $definition, $context ) {
		$members = array(
			'collection' => array(
				'a' => array( 'order' => null, 'count' => 1, 'name' => 'Zeta' ),
				'b' => array( 'order' => null, 'count' => 3, 'name' => 'Beta' ),
				'c' => array( 'order' => 1, 'count' => 0, 'name' => 'Omega' ),
			),
			'product'    => array(
				'b1' => array( 'set' => 'b', 'order' => null, 'code' => false, 'name' => 'B 140' ),
				'b2' => array( 'set' => 'b', 'order' => null, 'code' => false, 'name' => 'B 75' ),
				'b3' => array( 'set' => 'b', 'order' => null, 'code' => true, 'name' => 'B 9' ),
				'a1' => array( 'set' => 'a', 'order' => 2, 'code' => false, 'name' => 'A' ),
				'x1' => array( 'set' => '', 'order' => null, 'code' => false, 'name' => 'Loose' ),
			),
		);
		$order = call_user_func( $definition['rank'], $members, 'en', array(), '' );
		afd_same( array( 'c', 'b', 'a' ), $order['collection'] );
		afd_same( array( 'b3', 'a1', 'x1', 'b2', 'b1' ), $order['product'], 'numbers by value: B 75 before B 140' );
	},
	'a typed name is compared as the approved script compared it' => static function () use ( $definition ) {
		afd_same( 'λεκανες', call_user_func( $definition['term'], 'ΛΕΚΑΝΕΣ' ), 'a capital final sigma lowers to ς, as in the browser' );
		afd_same( 'λεκανες', call_user_func( $definition['term'], 'Λεκάνες' ) );
		afd_same( 'itbi50', call_user_func( $definition['term'], 'IT-BI 50' ) );
	},
);
