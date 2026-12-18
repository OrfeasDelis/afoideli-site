<?php
/**
 * The taps category's mapping (the plugin's inc/listing/families/tap-category.php) on small records: what a card holds,
 * a product of no collection, several uses, the search keys of a code and a finish, a record that documents little, the
 * picture of a use's shortcut, the order.
 */

$brand  = array( 'id' => 'fx-taps', 'slug' => 'fx-taps', 'name' => 'Fx Taps' );
$other  = array( 'id' => 'ab-taps', 'slug' => 'ab-taps', 'name' => 'Ab Taps' );
$range  = array(
	'id'       => 'fx-taps-linea',
	'slug'     => 'fx-taps-linea',
	'name'     => 'Linea',
	'brand'    => 'fx-taps',
	'category' => 'taps',
	'summary'  => array( 'el' => 'Περίληψη', 'en' => 'Summary' ),
	'media'    => array( 'card' => array( 'src' => '/media/fx/linea.webp', 'width' => 1200, 'height' => 1000, 'alt' => array( 'el' => 'Εικόνα', 'en' => 'Picture' ) ) ),
	'keyFacts' => array(
		array( 'label' => array( 'el' => 'Φινιρίσματα', 'en' => 'Finishes' ), 'value' => '' ),
		array( 'label' => array( 'el' => 'Σχεδιαστής', 'en' => 'Designer' ), 'value' => 'Studio Fx' ),
	),
);
$mixer  = array(
	'id'         => 'fx-taps-linea-mixer',
	'slug'       => 'fx-taps-linea-mixer',
	'name'       => 'Basin mixer',
	'brand'      => 'fx-taps',
	'category'   => 'taps',
	'collection' => 'fx-taps-linea',
	'type'       => array( 'el' => 'Μπαταρία νιπτήρα', 'en' => 'Basin mixer' ),
	'use'        => array( 'shower', 'basin', 'garden' ),
	'media'      => array( 'card' => array( 'src' => '/media/fx/mixer.webp', 'width' => 800, 'height' => 800, 'alt' => 'Mixer' ) ),
	'keyFacts'   => array(
		array( 'label' => array( 'el' => 'Κωδικός', 'en' => 'Code' ), 'value' => '50 02E-804F' ),
		array( 'label' => array( 'el' => 'Προβολή στομίου', 'en' => 'Spout projection' ), 'value' => '120 mm' ),
	),
	'finishes'   => array(
		array( 'id' => 'chrome', 'name' => array( 'el' => 'Χρώμιο', 'en' => 'Chrome' ), 'note' => 'CR' ),
		array( 'id' => 'black', 'name' => array( 'el' => 'Μαύρο ματ', 'en' => 'Matt Black' ) ),
	),
);
$loose  = array(
	'id'       => 'ab-taps-r96545',
	'slug'     => 'ab-taps-r96545',
	'name'     => 'R96545',
	'brand'    => 'ab-taps',
	'category' => 'taps',
	'use'      => array( 'kitchen' ),
	'media'    => array( 'card' => array( 'src' => '/media/ab/r96545.webp', 'width' => 600, 'height' => 600, 'alt' => 'R96545' ) ),
);
$little = array( 'id' => 'fx-taps-bare', 'slug' => 'fx-taps-bare', 'name' => 'Bare', 'brand' => 'fx-taps', 'collection' => 'fx-taps-linea' );

$definition = afoideli_listing_family( 'tap-category' );
$context    = static function ( array $products ) use ( $definition, $brand, $other, $range ) {
	return call_user_func( $definition['prepare'], new Afd_Test_Source( array( 'brand' => array( $brand, $other ), 'collection' => array( $range ), 'product' => $products ) ), 'tap-category' );
};
$project    = static function ( string $kind, array $record, string $lang, array $products ) use ( $definition, $context ) {
	return call_user_func( $definition['project'], $kind, $record, $lang, $context( $products ) );
};
$values     = static function ( array $row, string $facet ): array {
	return array_map(
		static function ( $value ) {
			return $value[0];
		},
		$row[ $facet ] ?? array()
	);
};

return array(
	'the inspiration view uses the cleared room while the product retains its own image' => static function () use ( $project, $range, $mixer ) {
		$hero = array(
			'src'    => '/media/fx/room.webp',
			'width'  => 1400,
			'height' => 1000,
			'alt'    => array( 'en' => 'Room', 'el' => 'Χώρος' ),
			'rights' => 'cleared',
		);
		$range['media']['hero'] = $hero;
		$card = $project( 'collection', $range, 'el', array( $mixer ) )['card'];
		afd_same( '/media/fx/room.webp', $card['picture']['src'] );
		afd_same( 'Χώρος', $card['picture']['alt'] );
		$mixer['media']['hero'] = $hero;
		$product = $project( 'product', $mixer, 'el', array( $mixer ) )['card'];
		afd_same( $mixer['media']['card']['src'], $product['picture']['src'] );
		unset( $range['media']['hero']['rights'] );
		$fallback = $project( 'collection', $range, 'en', array( $mixer ) )['card'];
		afd_same( '/media/fx/linea.webp', $fallback['picture']['src'] );
	},
	'a documented finish carries its own cleared picture and never reuses a restricted one' => static function () use ( $project, $mixer ) {
		$mixer['gallery'] = array( array( 'src' => '/media/fx/black.webp', 'alt' => 'Black', 'rights' => 'cleared' ) );
		$mixer['finishes'] = array( array( 'id' => 'black', 'name' => 'Black', 'status' => 'documented', 'image' => 0 ) );
		$card = $project( 'product', $mixer, 'en', array( $mixer ) )['card'];
		afd_same( '/media/fx/black.webp', reset( $card['links'] )['black'][2]['src'] );
		unset( $mixer['gallery'][0]['rights'] );
		$card = $project( 'product', $mixer, 'en', array( $mixer ) )['card'];
		afd_same( null, reset( $card['links'] )['black'][2] );
	},
	'a collection card: its maker, its count of products on the page, the designer where no finishes are stated' => static function () use ( $project, $range, $mixer, $loose, $little ) {
		$card = $project( 'collection', $range, 'el', array( $mixer, $loose, $little ) );
		afd_same( 'Linea', $card['card']['name'] );
		afd_same( 'Fx Taps', $card['card']['brand']['name'] );
		afd_same( 2, $card['card']['count'], 'the mixer and the bare product' );
		afd_same( '', $card['card']['finishes'], 'an empty «Finishes» gives way' );
		afd_same( 'Studio Fx', $card['card']['designer'] );
		afd_same( 'Περίληψη', $card['card']['summary'] );
	},
	'a product card: its reference is its code, its line, its type, its uses in the shortcuts\' order, its facts' => static function () use ( $project, $mixer ) {
		$card = $project( 'product', $mixer, 'el', array( $mixer ) );
		afd_same( '50 02E-804F', $card['card']['reference'] );
		afd_same( 'Fx Taps · Linea', $card['card']['line'] );
		afd_same( 'Μπαταρία νιπτήρα', $card['card']['type'] );
		afd_same( array( 'basin', 'shower' ), $card['card']['uses'], 'a use the schema does not know is left out' );
		afd_same( "120\u{00A0}mm", $card['card']['reach'] );
		afd_same( 2, $card['card']['options'] );
		afd_same( 'fx-taps-linea', $card['set'] );
	},
	'quick filters use the local type, explicit mounting and unique documented finishes' => static function () use ( $project, $mixer, $values ) {
		$mixer['keyFacts'][] = array( 'label' => 'Mounting', 'value' => array( 'el' => 'Επίτοιχη', 'en' => 'Wall-mount' ) );
		$mixer['finishes'][0]['status'] = 'documented';
		$mixer['finishes'][1]['status'] = 'unavailable';
		$mixer['finishes'][] = array( 'name' => 'CHROME', 'status' => 'documented' );
		$mixer['finishes'][] = array( 'name' => 'Bronze', 'status' => 'unknown' );
		$mixer['finishes'][] = array( 'name' => 'Wood handle', 'status' => 'documented', 'separate' => true );
		$row = $project( 'product', $mixer, 'en', array( $mixer ) )['rows'][0];
		afd_same( array( 'basin mixer' ), $values( $row, 'type' ) );
		afd_same( array( 'wall-mount' ), $values( $row, 'mount' ) );
		afd_same( array( 'chrome' ), $values( $row, 'finish' ) );
		$el = $project( 'product', $mixer, 'el', array( $mixer ) )['rows'][0];
		afd_same( 'Επίτοιχη', $el['mount'][0][1] );
		afd_same( 'Χρώμιο', $el['finish'][0][1] );
		afd_same( 1, count( $el['finish'] ), 'Chrome and its Greek translation are one finish, separate handles are excluded' );
		afd_same( 'Μπαταρία νιπτήρα', $el['type'][0][1] );
	},
	'several uses are one row with all of them, so any one chosen finds the product' => static function () use ( $project, $mixer, $values ) {
		$card = $project( 'product', $mixer, 'en', array( $mixer ) );
		afd_same( 1, count( $card['rows'] ), 'one row: the page\'s rule is card-wide' );
		afd_same( array( 'basin', 'shower' ), $values( $card['rows'][0], 'use' ) );
		afd_same( array( 'fx-taps' ), $values( $card['rows'][0], 'maker' ) );
		afd_same( array( 'fx-taps-linea' ), $values( $card['rows'][0], 'set' ) );
		afd_same( 'Basin', $card['rows'][0]['use'][0][1] );
	},
	'a product of no collection is a card with its maker alone, and no collection value' => static function () use ( $project, $loose, $values ) {
		$card = $project( 'product', $loose, 'el', array( $loose ) );
		afd_same( '', $card['set'] );
		afd_same( '', $card['card']['set'] );
		afd_same( 'Ab Taps', $card['card']['line'] );
		afd_same( 'R96545', $card['card']['reference'], 'no code: the name' );
		afd_same( array(), $values( $card['rows'][0], 'set' ) );
		afd_same( array( 'kitchen' ), $values( $card['rows'][0], 'use' ) );
	},
	'the search keys: the name, the code, each option in both languages and its note, normalised as the script did' => static function () use ( $project, $mixer, $definition ) {
		$card = $project( 'product', $mixer, 'el', array( $mixer ) );
		afd_same( 'Basin mixer | 50 02E-804F | Χρώμιο | Chrome | CR | Μαύρο ματ | Matt Black', $card['card']['find'] );
		afd_same( array( 'basinmixer', '5002e804f', 'χρωμιο', 'chrome', 'cr', 'μαυροματ', 'mattblack' ), $card['search'] );
		afd_same( '5002e804f', call_user_func( $definition['term'], '50 02 E804F' ), 'a code typed with spaces' );
		afd_same( 'μαυροματ', call_user_func( $definition['term'], 'Μαύρο  ματ' ), 'a finish typed with accents and spaces' );
		afd_same( 'σις', call_user_func( $definition['term'], 'ΣΙΣ' ), 'a final sigma stays one, as the script\'s lower case made it' );
	},
	'a record that documents little: a card, its maker, no invented value' => static function () use ( $project, $little, $mixer ) {
		$card = $project( 'product', $little, 'en', array( $mixer, $little ) );
		afd_same( 'Bare', $card['card']['reference'] );
		afd_same( '', $card['card']['type'] );
		afd_same( '', $card['card']['reach'] );
		afd_same( 0, $card['card']['options'] );
		afd_same( array(), $card['card']['uses'] );
		afd_same( '', $card['card']['picture']['src'] );
		afd_same( array( 'bare' ), $card['search'] );
		afd_same( array( 'maker', 'set' ), array_keys( $card['rows'][0] ) );
	},
	'a record of another category, or without a slug, is not a card' => static function () use ( $project, $range, $mixer ) {
		$tile             = $range;
		$tile['category'] = 'tiles';
		afd_same( null, $project( 'collection', $tile, 'en', array( $mixer ) ) );
		$unslugged = $mixer;
		unset( $unslugged['slug'] );
		afd_same( null, $project( 'product', $unslugged, 'en', array( $mixer ) ) );
	},
	'a use\'s shortcut shows the first pictured product with it, the collections first; its maker carries its slug' => static function () use ( $project, $mixer, $loose, $little ) {
		$card    = $project( 'product', $mixer, 'el', array( $loose, $little, $mixer ) );
		$basin   = json_decode( $card['rows'][0]['use'][0][2], true );
		$maker   = json_decode( $card['rows'][0]['maker'][0][2], true );
		$kitchen = json_decode( $project( 'product', $loose, 'el', array( $loose, $mixer ) )['rows'][0]['use'][0][2], true );
		afd_same( 'basin', $basin['use'] );
		afd_same( '/media/fx/mixer.webp', $basin['picture']['src'] );
		afd_same( 800, $basin['picture']['width'] );
		afd_same( '/media/ab/r96545.webp', $kitchen['picture']['src'] );
		afd_same( array( 'id' => 'fx-taps', 'slug' => 'fx-taps' ), $maker );
	},
	'the order: collections, then products one of each group in turn, those of no collection by maker' => static function () use ( $definition, $context, $range, $mixer, $loose, $little ) {
		$ctx     = $context( array( $mixer, $loose, $little ) );
		$members = array( 'collection' => array(), 'product' => array() );
		$members['collection']['fx-taps-linea'] = call_user_func( $definition['project'], 'collection', $range, 'en', $ctx )['sort'];
		foreach ( array( $loose, $little, $mixer ) as $record ) {
			$members['product'][ $record['id'] ] = call_user_func( $definition['project'], 'product', $record, 'en', $ctx )['sort'];
		}
		$order = call_user_func( $definition['rank'], $members, 'en', $ctx, '' );
		afd_same( array( 'fx-taps-linea' ), $order['collection'] );
		// Linea's group by reference («50 02E-804F» before «Bare»), and the maker group of R96545: one of each in turn.
		afd_same( array( 'fx-taps-linea-mixer', 'ab-taps-r96545', 'fx-taps-bare' ), $order['product'] );
		afd_same( array( 'fx-taps-linea' ), call_user_func( $definition['facets']['set']['values_from'], $ctx, 'en' ) );
	},
	'the definition is valid, its groups are labelled in both languages and a collection is matched through its products' => static function () use ( $definition ) {
		afd_same( array(), afoideli_listing_definition_problems( $definition ) );
		afd_same( 'Κατασκευαστής', $definition['facets']['maker']['label']['el'] );
		afd_same( 'Collection', $definition['facets']['set']['label']['en'] );
		afd_same( 'product', $definition['through']['collection'] );
		afd_true( ! empty( $definition['exact_search'] ), 'the search keys are compared as they are' );
	},
);
