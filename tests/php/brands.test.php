<?php
/**
 * The brand directory's mapping (the plugin's inc/listing/families/brands.php) on small records: the categories a brand
 * gets from its published collections and loose products, the picture it gets (its own, else its first collection's
 * cleared hero, else card), a brand that documents little, a placeholder, the search key and the order.
 */

$cleared = static function ( string $src, string $el = 'Εικόνα', string $en = 'Picture' ): array {
	return array(
		'src'    => $src,
		'width'  => 1600,
		'height' => 900,
		'alt'    => array( 'el' => $el, 'en' => $en ),
		'rights' => 'cleared',
	);
};

$fx    = array( 'id' => 'fx', 'slug' => 'fx', 'name' => 'Fx Ceramiche' );
$ab    = array( 'id' => 'ab', 'slug' => 'ab', 'name' => 'Àb Bagno' );
$bare  = array( 'id' => 'zz', 'slug' => 'zz', 'name' => 'Zz' );
$late  = array(
	'id'       => 'fx-late',
	'brand'    => 'fx',
	'category' => 'tiles',
	'order'    => 9,
	'name'     => 'Late',
	'media'    => array( 'hero' => $cleared( '/media/fx/late-hero.webp' ) ),
);
$first = array(
	'id'       => 'fx-first',
	'brand'    => 'fx',
	'category' => 'tiles',
	'order'    => 1,
	'name'     => 'First',
	'media'    => array(
		'hero' => array( 'src' => '/media/fx/first-hero.webp', 'width' => 1600, 'height' => 900, 'alt' => array( 'el' => 'Α', 'en' => 'A' ) ),
		'card' => $cleared( '/media/fx/first-card.webp' ),
	),
);
$wall  = array(
	'id'       => 'fx-wall',
	'brand'    => 'fx',
	'category' => 'wall-panels',
	'order'    => 5,
	'name'     => 'Wall',
);
$tap   = array( 'id' => 'ab-loose', 'brand' => 'ab', 'category' => 'taps' );
$part  = array( 'id' => 'ab-part', 'brand' => 'ab', 'category' => 'radiators', 'collection' => 'ab-x' );

/** A source with the category terms, as the frame builder gives them. */
$source = static function ( array $records, array $unpublished = array() ) {
	return new class( $records, $unpublished ) {
		private array $records;
		private array $unpublished;
		public function __construct( array $records, array $unpublished ) {
			$this->records     = $records;
			$this->unpublished = $unpublished;
		}
		public function langs(): array {
			return array( 'el', 'en', 'el' );
		}
		public function published( string $type, string $uid, string $lang ): bool {
			return ! in_array( "{$type}:{$uid}:{$lang}", $this->unpublished, true );
		}
		public function records( string $type ): Generator {
			foreach ( $this->records[ $type ] ?? array() as $record ) {
				yield $record['id'] => $record;
			}
		}
		public function categories(): array {
			return array(
				'tiles'       => array( 'labels' => array( 'el' => 'Πλακάκια', 'en' => 'Tiles' ) ),
				'taps'        => array( 'labels' => array( 'el' => 'Μπαταρίες', 'en' => 'Taps' ) ),
				'radiators'   => array( 'labels' => array( 'el' => 'Καλοριφέρ', 'en' => 'Radiators' ) ),
				'wall-panels' => array( 'labels' => array( 'el' => 'Πάνελ τοίχου', 'en' => 'Wall panels' ) ),
			);
		}
	};
};

$definition = afoideli_listing_family( 'brands' );
$context    = static function ( array $unpublished = array() ) use ( $definition, $source, $fx, $ab, $bare, $late, $first, $wall, $tap, $part ) {
	return call_user_func( $definition['prepare'], $source( array( 'brand' => array( $fx, $ab, $bare ), 'collection' => array( $late, $first, $wall ), 'product' => array( $tap, $part ) ), $unpublished ), 'brands' );
};
$project    = static function ( array $record, string $lang, array $unpublished = array() ) use ( $definition, $context ) {
	return call_user_func( $definition['project'], 'brand', $record, $lang, $context( $unpublished ) );
};

return array(
	'the mapping is valid and lists every category' => static function () use ( $definition ) {
		afd_same( array(), afoideli_listing_definition_problems( $definition ) );
		afd_same( 'all', $definition['category'] );
		afd_same( 'list', $definition['page_type'] );
	},
	'a brand takes the categories of its published collections, in the taxonomy order' => static function () use ( $project, $fx ) {
		afd_same( array( array( 'tiles', 'Πλακάκια', 'tiles' ), array( 'wall-panels', 'Πάνελ τοίχου', 'wall-panels' ) ), $project( $fx, 'el' )['card']['kinds'] );
		afd_same( array( array( 'tiles', 'Tiles', 'tiles' ), array( 'wall-panels', 'Wall panels', 'wall-panels' ) ), $project( $fx, 'en' )['card']['kinds'] );
		afd_same( array( array( 'category' => array( array( 'tiles', 'Tiles', 'tiles' ), array( 'wall-panels', 'Wall panels', 'wall-panels' ) ) ) ), $project( $fx, 'en' )['rows'] );
	},
	'an unpublished collection gives no category in that language' => static function () use ( $project, $fx ) {
		afd_same( array( array( 'tiles', 'Πλακάκια', 'tiles' ) ), $project( $fx, 'el', array( 'collection:fx-wall:el' ) )['card']['kinds'] );
	},
	'a product of no collection gives its category; one of a collection does not' => static function () use ( $project, $ab ) {
		afd_same( array( array( 'taps', 'Taps', 'taps' ) ), $project( $ab, 'en' )['card']['kinds'] );
	},
	'the picture is the first collection in order whose hero or card is cleared and described' => static function () use ( $project, $fx ) {
		$card = $project( $fx, 'en' )['card'];
		afd_same( '/media/fx/first-card.webp', $card['picture']['src'], 'the uncleared hero of the first is passed over for its cleared card' );
		afd_same( 'First', $card['work'] );
		$card = $project( $fx, 'en', array( 'collection:fx-first:en' ) )['card'];
		afd_same( '/media/fx/late-hero.webp', $card['picture']['src'] );
	},
	'the brand record holds its own cleared picture first' => static function () use ( $project, $fx, $cleared ) {
		$fx['media']['card'] = $cleared( '/media/fx/own.webp' );
		$card                = $project( $fx, 'el' )['card'];
		afd_same( '/media/fx/own.webp', $card['picture']['src'] );
		afd_same( '', $card['work'] );
	},
	'a brand that documents little is a card with no category and no picture' => static function () use ( $project, $bare ) {
		$projected = $project( $bare, 'el' );
		afd_same( array(), $projected['card']['kinds'] );
		afd_same( '', $projected['card']['picture']['src'] );
		afd_same( array( array() ), $projected['rows'] );
	},
	'a placeholder or a brand without a slug is no card' => static function () use ( $project ) {
		afd_same( null, $project( array( 'id' => 'p', 'slug' => 'p', 'name' => '[PLACEHOLDER] P' ), 'el' ) );
		afd_same( null, $project( array( 'id' => 'q', 'name' => 'Q' ), 'el' ) );
	},
	'the search key and the initial fold accents and case' => static function () use ( $project, $ab ) {
		$projected = $project( $ab, 'el' );
		afd_same( array( 'abbagno' ), $projected['search'] );
		afd_same( 'A', $projected['card']['initial'] );
	},
	'the order is by name, then id' => static function () use ( $definition ) {
		$order = call_user_func(
			$definition['rank'],
			array(
				'brand' => array(
					'zz' => array( 'name' => 'Zz' ),
					'fx' => array( 'name' => 'Fx Ceramiche' ),
					'ab' => array( 'name' => 'Àb Bagno' ),
				),
			),
			'el'
		);
		afd_same( array( 'ab', 'fx', 'zz' ), $order['brand'] );
	},
	'the category group follows the taxonomy order' => static function () use ( $definition, $context ) {
		afd_same( array( 'tiles', 'taps', 'radiators', 'wall-panels' ), call_user_func( $definition['facets']['category']['values_from'], $context(), 'el', '' ) );
	},
);
