<?php
/**
 * The brand profiles' mapping (the plugin's inc/listing/families/brand.php) on small records: the maker's card with its
 * introduction and rooms (one per category first, at most four), a collection's card with its category, tile look and
 * credit, a brand with no published collection, two same-named ranges under different brands, the order.
 */

$cleared = static function ( string $src ): array {
	return array(
		'src'    => $src,
		'width'  => 1600,
		'height' => 900,
		'alt'    => array( 'el' => 'Εικόνα', 'en' => 'Picture' ),
		'rights' => 'cleared',
	);
};
$range   = static function ( string $id, string $brand, string $category, int $order, array $more = array() ) use ( $cleared ): array {
	return array_merge(
		array(
			'id'       => $id,
			'slug'     => $id,
			'name'     => ucfirst( substr( $id, strpos( $id, '-' ) + 1 ) ),
			'brand'    => $brand,
			'category' => $category,
			'order'    => $order,
			'media'    => array(
				'card' => $cleared( "/media/{$id}/card.webp" ),
				'hero' => $cleared( "/media/{$id}/hero.webp" ),
			),
		),
		$more
	);
};

$fx    = array( 'id' => 'fx', 'slug' => 'fx', 'name' => 'Fx', 'summary' => array( 'el' => 'Η Fx σχεδιάζει.', 'en' => 'Fx designs.' ) );
$ab    = array( 'id' => 'ab', 'slug' => 'ab-page', 'name' => 'Ab' );
$empty = array( 'id' => 'zz', 'slug' => 'zz', 'name' => 'Zz' );
$ranges = array(
	$range( 'fx-terra', 'fx', 'tiles', 1, array( 'sub' => 'terracotta', 'keyFacts' => array( array( 'label' => array( 'el' => 'Σχεδιαστής', 'en' => 'Designer' ), 'value' => 'Studio X' ) ) ) ),
	$range( 'fx-stone', 'fx', 'tiles', 2, array( 'sub' => 'stone' ) ),
	$range( 'fx-marble', 'fx', 'tiles', 3 ),
	$range( 'fx-wood', 'fx', 'tiles', 4 ),
	$range( 'fx-basin', 'fx', 'sanitary', 9, array( 'sub' => 'washbasins' ) ),
	$range( 'ab-marble', 'ab', 'tiles', 1 ),
);

$source = static function ( array $unpublished = array() ) use ( $fx, $ab, $empty, $ranges ) {
	return new class( array( 'brand' => array( $fx, $ab, $empty ), 'collection' => $ranges ), $unpublished ) {
		private array $records;
		private array $unpublished;
		public function __construct( array $records, array $unpublished ) {
			$this->records     = $records;
			$this->unpublished = $unpublished;
		}
		public function langs(): array {
			return array( 'el', 'en' );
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
				'tiles'    => array(
					'labels' => array( 'el' => 'Πλακάκια', 'en' => 'Tiles' ),
					'subs'   => array(
						'stone'      => array( 'el' => 'Πέτρα', 'en' => 'Stone' ),
						'terracotta' => array( 'el' => 'Terracotta', 'en' => 'Terracotta' ),
					),
				),
				'sanitary' => array(
					'labels' => array( 'el' => 'Είδη υγιεινής', 'en' => 'Sanitary ware' ),
					'subs'   => array( 'washbasins' => array( 'el' => 'Νιπτήρες', 'en' => 'Washbasins' ) ),
				),
			);
		}
	};
};

$definition = afoideli_listing_family( 'brand' );
$project    = static function ( string $kind, array $record, string $lang, array $unpublished = array() ) use ( $definition, $source ) {
	return call_user_func( $definition['project'], $kind, $record, $lang, call_user_func( $definition['prepare'], $source( $unpublished ), 'brand' ) );
};

return array(
	'the mapping is valid, a maker\'s page of every category' => static function () use ( $definition ) {
		afd_same( array(), afoideli_listing_definition_problems( $definition ) );
		afd_same( array( 'all', 'brand' ), array( $definition['category'], $definition['page_type'] ) );
	},
	'the maker\'s card holds its introduction and its page is its slug' => static function () use ( $project, $fx, $ab ) {
		$card = $project( 'maker', $fx, 'en' );
		afd_same( 'Fx designs.', $card['card']['summary'] );
		afd_same( array( 'fx' ), $card['subs'] );
		afd_same( array( 'ab-page' ), $project( 'maker', $ab, 'el' )['subs'] );
	},
	'the rooms are at most four, the first of each category first, in the listings\' order' => static function () use ( $project, $fx ) {
		$rooms = $project( 'maker', $fx, 'el' )['card']['rooms'];
		afd_same( array( 'fx-terra', 'fx-stone', 'fx-marble', 'fx-basin' ), array_column( $rooms, 'id' ) );
		afd_same( '/media/fx-terra/hero.webp', $rooms[0]['picture']['src'] );
		afd_same( 'Studio X', $rooms[0]['credit'] );
		afd_same( 'Είδη υγιεινής', $rooms[3]['label'] );
	},
	'an unpublished collection is no room' => static function () use ( $project, $fx ) {
		$rooms = $project( 'maker', $fx, 'el', array( 'collection:fx-basin:el' ) )['card']['rooms'];
		afd_same( array( 'fx-terra', 'fx-stone', 'fx-marble', 'fx-wood' ), array_column( $rooms, 'id' ) );
	},
	'a brand with no published collection has its page, with no room' => static function () use ( $project, $empty ) {
		$card = $project( 'maker', $empty, 'el' );
		afd_same( array( 'zz' ), $card['subs'] );
		afd_same( array(), $card['card']['rooms'] );
		afd_same( '', $card['card']['summary'] );
	},
	'a collection card: its page is its brand\'s, its category, tile look and credit' => static function () use ( $project, $ranges ) {
		$card = $project( 'collection', $ranges[0], 'el' );
		afd_same( array( 'fx' ), $card['subs'] );
		afd_same( array( 'tiles', 'Πλακάκια', 'terracotta', 'Terracotta', 'Studio X' ), array( $card['card']['category'], $card['card']['label'], $card['card']['look'], $card['card']['words'], $card['card']['credit'] ) );
		afd_same( array( array( 'category' => array( array( 'tiles', 'Πλακάκια', 'tiles' ) ), 'look' => array( array( 'terracotta', 'Terracotta', 'terracotta' ) ) ) ), $card['rows'] );
		afd_same( array( 'terra', 'studiox' ), $card['search'] );
	},
	'a sanitary sub-category is no look' => static function () use ( $project, $ranges ) {
		$card = $project( 'collection', $ranges[4], 'en' );
		afd_same( array( '', '' ), array( $card['card']['look'], $card['card']['words'] ) );
		afd_same( false, isset( $card['rows'][0]['look'] ) );
	},
	'two same-named ranges under different brands are on their own brand\'s page' => static function () use ( $project, $ranges ) {
		afd_same( array( 'fx' ), $project( 'collection', $ranges[2], 'el' )['subs'] );
		afd_same( array( 'ab-page' ), $project( 'collection', $ranges[5], 'el' )['subs'] );
	},
	'the order is by order, then name' => static function () use ( $definition ) {
		$order = call_user_func(
			$definition['rank'],
			array(
				'collection' => array(
					'b' => array( 'order' => 2.0, 'name' => 'B' ),
					'c' => array( 'order' => 1.0, 'name' => 'C' ),
					'a' => array( 'order' => 2.0, 'name' => 'A' ),
				),
			),
			'el'
		);
		afd_same( array( 'c', 'a', 'b' ), $order['collection'] );
	},
);
