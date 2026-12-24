<?php
/**
 * The sanitary collection page's mapping (the plugin's inc/listing/families/sanitary-collection.php) on small records:
 * installation read from kind and mounting, a washbasin with its cabinet, a piece with no kind, the finish palette by
 * material and in the collection's chart's order, a finish's own photograph and code, the card's name, the codes, the
 * order of a collection's products, and the room photographs a collection takes from its products (D-109).
 */

$brand = array( 'id' => 'fx-sani', 'name' => 'Fx Sani', 'slug' => 'fx-sani' );
$set   = array(
	'id'       => 'fx-sani-aria',
	'slug'     => 'fx-sani-aria',
	'name'     => 'Aria',
	'brand'    => 'fx-sani',
	'category' => 'sanitary',
	'colours'  => array(
		array( 'id' => 'nero', 'name' => 'Nero', 'swatch' => '/media/fx/nero.webp' ),
		array( 'id' => 'bianco', 'name' => 'Bianco', 'swatch' => '/media/fx/bianco.webp' ),
	),
);
$other = array( 'id' => 'fx-sani-onda', 'slug' => 'fx-sani-onda', 'name' => 'Onda', 'brand' => 'fx-sani', 'category' => 'sanitary', 'sub' => 'washbasins' );
$wc    = array(
	'id'         => 'fx-sani-aria-wc',
	'slug'       => 'fx-sani-aria-wc',
	'name'       => 'Aria WC',
	'brand'      => 'fx-sani',
	'collection' => 'fx-sani-aria',
	'category'   => 'sanitary',
	'type'       => array( 'el' => 'Κρεμαστή λεκάνη', 'en' => 'Wall-hung WC' ),
	'kind'       => 'wc',
	'mounting'   => array( 'back-to-wall', 'wall-hung' ),
	'keyFacts'   => array(
		array( 'label' => array( 'el' => 'Διαστάσεις', 'en' => 'Dimensions' ), 'value' => 'cm 53 x 37 x 26 h' ),
		array( 'label' => array( 'el' => 'Κωδικοί άρθρων', 'en' => 'Article codes' ), 'value' => 'ARWC' ),
	),
	'finishes'   => array(
		array( 'id' => 'e-bianco', 'name' => 'Bianco', 'swatch' => '/media/fx/wc-bianco.webp', 'group' => array( 'el' => 'Le Terre', 'en' => 'Le Terre' ), 'image' => 1 ),
		array( 'id' => 'e-nero', 'name' => 'Nero', 'swatch' => '/media/fx/wc-nero.webp', 'group' => array( 'el' => 'Le Terre', 'en' => 'Le Terre' ), 'image' => 9 ),
		array( 'id' => 'seat', 'name' => 'Seat', 'separate' => true, 'group' => array( 'el' => 'Χωριστά', 'en' => 'Separately' ) ),
	),
	'gallery'    => array(
		array( 'src' => '/media/fx/wc.webp', 'width' => 1000, 'height' => 750, 'alt' => array( 'el' => 'Λεκάνη', 'en' => 'WC' ) ),
		array( 'src' => '/media/fx/wc-bianco-room.webp', 'width' => 1080, 'height' => 1560, 'alt' => array( 'el' => 'Λεκάνη σε Bianco', 'en' => 'WC in Bianco' ), 'caption' => array( 'el' => 'Κρεμαστή λεκάνη, Bianco', 'en' => 'Wall-hung WC, Bianco' ) ),
		array( 'src' => '/media/fx/wc-room.webp', 'width' => 2000, 'height' => 1125, 'alt' => array( 'el' => 'Μπάνιο', 'en' => 'Bathroom' ), 'caption' => array( 'el' => 'Κρεμαστή λεκάνη', 'en' => 'Wall-hung WC' ) ),
	),
	'media'      => array( 'card' => array( 'src' => '/media/fx/wc.webp', 'width' => 1000, 'height' => 750, 'alt' => array( 'el' => 'Λεκάνη', 'en' => 'WC' ) ) ),
	'downloads'  => array( array( 'label' => array( 'el' => 'Τεχνικό φύλλο', 'en' => 'Technical sheet' ), 'type' => 'PDF', 'status' => 'request', 'file' => null ) ),
);
$vanity = array(
	'id'         => 'fx-sani-aria-vanity',
	'slug'       => 'fx-sani-aria-vanity',
	'name'       => 'Aria washbasin with cabinet 90',
	'brand'      => 'fx-sani',
	'collection' => 'fx-sani-aria',
	'category'   => 'sanitary',
	'type'       => array( 'el' => 'Νιπτήρας με έπιπλο', 'en' => 'Washbasin with cabinet' ),
	'kind'       => 'vanity',
	'mounting'   => array( 'wall-hung' ),
	'keyFacts'   => array(
		array( 'label' => array( 'el' => 'Διαστάσεις επίπλου', 'en' => 'Cabinet dimensions' ), 'value' => 'cm 87 x 33,5 x 85 h' ),
		array( 'label' => array( 'el' => 'Αριστερή, κωδικοί άρθρων', 'en' => 'Left, article codes' ), 'value' => 'ARL1 / ARL2' ),
	),
	'finishes'   => array(
		array( 'id' => 'c-bianco', 'name' => 'BIANCO', 'swatch' => '/media/fx/c-bianco.webp', 'group' => array( 'el' => 'Φινιρίσματα κεραμικού νιπτήρα', 'en' => 'Ceramic washbasin finishes' ) ),
		array( 'id' => 'l-bianco', 'name' => 'Bianco', 'swatch' => '/media/fx/l-bianco.webp', 'group' => array( 'el' => 'Φινιρίσματα λακαρισμένου επίπλου', 'en' => 'Lacquered cabinet finishes' ) ),
		array( 'id' => 'w-rovere', 'name' => 'Rovere', 'swatch' => '/media/fx/w-rovere.webp', 'group' => array( 'el' => 'Φινιρίσματα ξύλινου επίπλου', 'en' => 'Wooden cabinet finishes' ) ),
	),
	'gallery'    => array(),
	'media'      => array( 'card' => array( 'src' => '/media/fx/vanity.webp', 'width' => 1000, 'height' => 750, 'alt' => 'Vanity' ) ),
);
$basin = array(
	'id'         => 'fx-sani-aria-basin',
	'slug'       => 'fx-sani-aria-basin',
	'name'       => 'Aria basin',
	'brand'      => 'fx-sani',
	'collection' => 'fx-sani-aria',
	'category'   => 'sanitary',
	'type'       => array( 'el' => 'Επικαθήμενος νιπτήρας', 'en' => 'On-top washbasin' ),
	'kind'       => 'basin',
	'mounting'   => array( 'countertop', 'pedestal' ),
	'keyFacts'   => array( array( 'label' => array( 'el' => 'Κωδικοί άρθρων', 'en' => 'Article codes' ), 'value' => array( 'el' => 'ARB; ARBTR (με υπερχείλιση)', 'en' => 'ARB; ARBTR (with overflow)' ) ) ),
	'finishes'   => array( array( 'id' => 'bianco', 'name' => 'Bianco', 'swatch' => '/media/fx/b-bianco.webp', 'note' => 'ARBBI' ) ),
);
// A piece with no kind and no sub-category of its own: in its collection's sub-category (a washbasin), and one with
// neither, a complementary piece.
$shelf   = array( 'id' => 'fx-sani-onda-shelf', 'slug' => 'fx-sani-onda-shelf', 'name' => 'Onda shelf with basins', 'brand' => 'fx-sani', 'collection' => 'fx-sani-onda', 'category' => 'sanitary' );
$fitting = array( 'id' => 'fx-sani-aria-fitting', 'slug' => 'fx-sani-aria-fitting', 'name' => 'Fitting', 'brand' => 'fx-sani', 'collection' => 'fx-sani-aria', 'kind' => 'fitting' );

$definition = afoideli_listing_family( 'sanitary-collection' );
$context    = static function ( array $products, array $collections = array() ) use ( $definition, $brand, $set, $other ) {
	return call_user_func( $definition['prepare'], new Afd_Test_Source( array( 'brand' => array( $brand ), 'collection' => array() !== $collections ? $collections : array( $set, $other ), 'product' => $products ) ), 'sanitary-collection' );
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
	'the mapping is valid, a collection page, with installation and finish in the page\'s order' => static function () use ( $definition ) {
		afd_same( array(), afoideli_listing_definition_problems( $definition ) );
		afd_same( 'collection', $definition['page_type'] );
		afd_same( AFOIDELI_LSCOL_FITS, $definition['facets']['fit']['values'] );
		afd_true( ! empty( $definition['facets']['finish']['grouped'] ), 'a finish keeps its material with its words' );
		afd_same( array( 'el' => 'Τοποθέτηση', 'en' => 'Installation' ), $definition['facets']['fit']['label'] );
	},
	'installation: a fixture and its mountings, on every row with each finish' => static function () use ( $definition, $context, $wc, $values ) {
		$card = call_user_func( $definition['project'], 'product', $wc, 'el', $context( array( $wc ) ) );
		afd_same( 2, count( $card['rows'] ), 'one row for each finish, the article sold separately not one' );
		foreach ( $card['rows'] as $row ) {
			afd_same( array( array( 'wc', 'Λεκάνες' ), array( 'wc-wall', 'Κρεμαστές' ), array( 'wc-back', 'Σε επαφή με τον τοίχο' ) ), $row['fit'] );
			afd_same( array( array( 'fx-sani-aria', 'Aria', '/collections/fx-sani-aria' ) ), $row['set'] );
			afd_same( array( array( 'fx-sani', 'Fx Sani', '/brands/fx-sani' ) ), $row['maker'] );
		}
		afd_same( array( 'ceramic:bianco' => 'Bianco', 'ceramic:nero' => 'Nero' ), $values( $card['rows'], 'finish' ) );
		afd_same( 'Κεραμικό', $card['rows'][0]['finish'][0][3], 'a series heading is the piece\'s own ceramic' );
	},
	'only unique ids within a material may travel from a finish filter to a product' => static function () use ( $definition, $context, $vanity ) {
		$project = static function ( $product ) use ( $definition, $context ) {
			$entry = call_user_func( $definition['project'], 'product', $product, 'en', $context( array( $product ) ) );
			return $entry['card'];
		};
		$card = $project( $vanity );
		afd_same( array( 'ceramic', 'lacquer', 'wood' ), $card['materials'] );
		afd_same( array( 'c-bianco', 'l-bianco', 'w-rovere' ), array_values( (array) $card['choices'] ) );
		$vanity['finishes'][] = array( 'id' => 'other-bianco', 'name' => 'Bianco' );
		$vanity['finishes'][] = array( 'id' => 'handle', 'name' => 'Handle', 'separate' => true );
		afd_same( array( 'l-bianco', 'w-rovere' ), array_values( (array) $project( $vanity )['choices'] ) );
	},
	'a washbasin with its cabinet is «With furniture» and takes no mounting; a basin\'s mountings are installations' => static function () use ( $definition, $context, $vanity, $basin ) {
		$ctx = $context( array( $vanity, $basin ) );
		afd_same( array( 'basin', 'basin-furniture' ), call_user_func( $definition['project'], 'product', $vanity, 'en', $ctx )['card']['fits'] );
		afd_same( array( 'basin', 'basin-floor', 'basin-top' ), call_user_func( $definition['project'], 'product', $basin, 'en', $ctx )['card']['fits'], 'pedestal is floor-mounted' );
	},
	'a piece with no kind takes its collection\'s sub-category; with neither it is complementary' => static function () use ( $definition, $context, $shelf, $fitting ) {
		$ctx = $context( array( $shelf, $fitting ) );
		afd_same( array( 'basin' ), call_user_func( $definition['project'], 'product', $shelf, 'en', $ctx )['card']['fits'] );
		afd_same( array( 'extra' ), call_user_func( $definition['project'], 'product', $fitting, 'en', $ctx )['card']['fits'] );
	},
	'the finish palette: one choice per name within a material, so a ceramic and a lacquered Bianco are two' => static function () use ( $definition, $context, $vanity, $values ) {
		$card = call_user_func( $definition['project'], 'product', $vanity, 'en', $context( array( $vanity ) ) );
		afd_same( array( 'ceramic:bianco' => 'BIANCO', 'lacquer:bianco' => 'Bianco', 'wood:rovere' => 'Rovere' ), $values( $card['rows'], 'finish' ) );
		afd_same( array( 'Ceramic', 'Lacquer', 'Wood' ), array_map( static fn( $row ) => $row['finish'][0][3], $card['rows'] ) );
	},
	'a finish\'s family of colour stands on its own row, and the card names each family\'s finishes' => static function () use ( $definition, $context, $vanity ) {
		$vanity['finishes'][] = array( 'id' => 'c-x', 'name' => 'Aurora', 'swatch' => '/media/fx/unmeasured.webp' );
		$entry = call_user_func( $definition['project'], 'product', $vanity, 'en', $context( array( $vanity ) ) );
		$tones = array();
		foreach ( $entry['rows'] as $row ) {
			$tones[ $row['finish'][0][0] ] = $row['tone'][0][0] ?? '';
		}
		afd_same( array( 'ceramic:bianco' => 'white', 'lacquer:bianco' => 'white', 'wood:rovere' => 'wood', 'ceramic:aurora' => '' ), $tones, 'a colour nothing states has no family' );
		$id = static fn( $key ) => afoideli_listing_choice_id( 'sanitary-collection', 'en', 'finish', $key );
		afd_same( array( 'white' => array( $id( 'ceramic:bianco' ), $id( 'lacquer:bianco' ) ), 'wood' => array( $id( 'wood:rovere' ) ) ), (array) $entry['card']['tones'] );
		afd_same( array_keys( AFOIDELI_LISTING_COLOURS ), $definition['facets']['tone']['values'] );
	},
	'the palette\'s order: material, then the collection\'s own chart, then the products\' order' => static function () use ( $context, $wc, $vanity ) {
		$ctx = $context( array( $wc, $vanity ) );
		afd_same( array( 'ceramic:nero', 'ceramic:bianco', 'lacquer:bianco', 'wood:rovere' ), $ctx['collections']['fx-sani-aria']['palette'] );
		afd_same( array( 'ceramic:nero', 'ceramic:bianco', 'lacquer:bianco', 'wood:rovere' ), afoideli_lscol_palette_order( $ctx, 'el', 'fx-sani-aria' ) );
		// A chart of ceramics orders no lacquer: the lacquers keep the products' order.
		$lacquers               = $vanity;
		$lacquers['finishes'][] = array( 'id' => 'l-nero', 'name' => 'Nero', 'swatch' => '/media/fx/l-nero.webp', 'group' => array( 'el' => 'Φινιρίσματα λακαρισμένου επίπλου', 'en' => 'Lacquered cabinet finishes' ) );
		afd_same( array( 'ceramic:bianco', 'lacquer:bianco', 'lacquer:nero', 'wood:rovere' ), $context( array( $lacquers ) )['collections']['fx-sani-aria']['palette'] );
	},
	'a finish\'s own photograph where the record names one that exists; a finish\'s code where its note is one' => static function () use ( $definition, $context, $wc, $basin ) {
		$card   = call_user_func( $definition['project'], 'product', $wc, 'el', $context( array( $wc ) ) );
		$photos = (array) $card['card']['photos'];
		$bianco = (string) afoideli_listing_choice_id( 'sanitary-collection', 'el', 'finish', 'ceramic:bianco' );
		afd_same( array( $bianco ), array_map( 'strval', array_keys( $photos ) ), 'Nero names a place that holds no picture: none' );
		afd_same( array( '/media/fx/wc-bianco-room.webp', 1080, 1560, 'Λεκάνη σε Bianco' ), $photos[ $bianco ] );
		$basin_card = call_user_func( $definition['project'], 'product', $basin, 'en', $context( array( $basin ) ) );
		afd_same( array( (string) afoideli_listing_choice_id( 'sanitary-collection', 'en', 'finish', 'ceramic:bianco' ) => 'ARBBI' ), array_map( 'strval', (array) $basin_card['card']['refs'] ) );
		afd_true( in_array( 'ARBBI', $basin_card['search'], true ), 'a finish\'s code is searched' );
	},
	'sizes and codes as printed: one code beside the size, the others in the disclosure' => static function () use ( $definition, $context, $wc, $vanity, $basin ) {
		$ctx  = $context( array( $wc, $vanity, $basin ) );
		$card = call_user_func( $definition['project'], 'product', $wc, 'en', $ctx )['card'];
		afd_same( array( 'cm 53 x 37 x 26 h', '', 'ARWC', array() ), array( $card['size'], $card['part'], $card['code'], $card['codes'] ) );
		$card = call_user_func( $definition['project'], 'product', $vanity, 'el', $ctx )['card'];
		afd_same( array( 'cm 87 x 33,5 x 85 h', 'cabinet', '' ), array( $card['size'], $card['part'], $card['code'] ) );
		afd_same( array( array( 'Αριστερή, κωδικοί άρθρων', 'ARL1 / ARL2' ) ), $card['codes'] );
		$card = call_user_func( $definition['project'], 'product', $basin, 'en', $ctx )['card'];
		afd_same( array( '', array( array( 'Article codes', 'ARB; ARBTR (with overflow)' ) ) ), array( $card['code'], $card['codes'] ), 'two codes are not one: they go to the disclosure' );
	},
	'a card is named by its type where its collection\'s types tell its products apart, else by its name' => static function () use ( $definition, $context, $wc, $vanity, $basin ) {
		$card = call_user_func( $definition['project'], 'product', $wc, 'el', $context( array( $wc, $vanity, $basin ) ) )['card'];
		afd_same( 'Κρεμαστή λεκάνη', $card['line'] );
		$twin         = $basin;
		$twin['type'] = $wc['type'];
		$card         = call_user_func( $definition['project'], 'product', $wc, 'el', $context( array( $wc, $twin ) ) )['card'];
		afd_same( 'Aria WC', $card['line'], 'two products of one type: the names' );
	},
	'the order: one product of each installation in turn, complementary pieces last' => static function () use ( $context, $wc, $vanity, $basin, $fitting ) {
		$second         = $wc;
		$second['id']   = 'fx-sani-aria-wc-2';
		$second['slug'] = 'fx-sani-aria-wc-2';
		$second['name'] = 'Aria WC 2';
		$ctx            = $context( array( $fitting, $second, $basin, $wc, $vanity ) );
		afd_same( array( 'fx-sani-aria-wc', 'fx-sani-aria-vanity', 'fx-sani-aria-basin', 'fx-sani-aria-wc-2', 'fx-sani-aria-fitting' ), $ctx['collections']['fx-sani-aria']['order_of'] );
	},
	'the collections in the category\'s order: `order`, then the most products, then the name' => static function () use ( $context, $set, $other, $wc, $vanity, $shelf ) {
		$third = array( 'id' => 'fx-sani-bora', 'slug' => 'fx-sani-bora', 'name' => 'Bora', 'brand' => 'fx-sani', 'category' => 'sanitary' );
		afd_same( array( 'fx-sani-aria', 'fx-sani-onda', 'fx-sani-bora' ), afoideli_lscol_set_order( $context( array( $wc, $vanity, $shelf ), array( $set, $other, $third ) ), 'el', '' ) );
		$third['order'] = 1;
		afd_same( array( 'fx-sani-bora', 'fx-sani-aria', 'fx-sani-onda' ), afoideli_lscol_set_order( $context( array( $wc, $vanity, $shelf ), array( $set, $other, $third ) ), 'el', '' ) );
	},
	'a collection takes its products\' captioned room photographs, never one that names a finish' => static function () use ( $definition, $context, $wc ) {
		$ctx  = $context( array( $wc ) );
		$card = call_user_func( $definition['project'], 'collection', array( 'id' => 'fx-sani-aria', 'slug' => 'fx-sani-aria', 'name' => 'Aria', 'brand' => 'fx-sani', 'category' => 'sanitary' ), 'en', $ctx );
		afd_same( array( 'fx-sani-aria' ), $card['subs'] );
		afd_same( 1, count( $card['card']['scenes'] ) );
		afd_same( array( '/media/fx/wc-room.webp', 'Wall-hung WC', 'fx-sani-aria-wc' ), array( $card['card']['scenes'][0]['src'], $card['card']['scenes'][0]['caption'], $card['card']['scenes'][0]['slug'] ) );
		afd_same( array(), $card['rows'] );
	},
	'a product of another category or of no sanitary collection is not a card; a typed code is compared as the script did' => static function () use ( $definition, $context, $wc ) {
		$tap             = $wc;
		$tap['category'] = 'taps';
		afd_same( null, call_user_func( $definition['project'], 'product', $tap, 'en', $context( array( $tap ) ) ) );
		$lost               = $wc;
		$lost['collection'] = 'fx-nowhere';
		afd_same( null, call_user_func( $definition['project'], 'product', $lost, 'en', $context( array( $lost ) ) ) );
		afd_same( 'ITVSK', call_user_func( $definition['term'], ' it-vsk. ' ) );
	},
);
