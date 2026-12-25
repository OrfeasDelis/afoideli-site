<?php
/**
 * The site search's reading of words and its entries (the plugin's inc/search/, D-116), with no WordPress: the cases of
 * the Node site's own tests (tests/search/match.test.ts) on the same made-up document, and what an entry holds of a
 * brand, a collection and a product, and that a showroom has none (D-118).
 */

require_once AFOIDELI_CORE_DIR . '/inc/search/text.php';
require_once AFOIDELI_CORE_DIR . '/inc/search/entries.php';

$afd_search_doc = array(
	array( 'Cucina Uno', 'Brand A', 'Κουζίνες' ),
	array( 'SMILE 100Ε', 'Brand B · Έπιπλα μπάνιου', '' ),
	array( 'ZOX5515', 'Brand C · Μπαταρία νιπτήρα μίας οπής', '' ),
	array( 'R97778', 'Brand C · Αξεσουάρ', '' ),
	array( 'ALFA 60×120', 'Brand D · Πλακάκι', '' ),
	array( 'Specchio', 'Brand E', 'Καθρέπτες' ),
	array( 'Lavabo', 'Brand F · Washbasin', '' ),
	array( 'Colori', 'Brand G', 'Σε δέκα χρώματα' ),
);
$afd_search_names = static function ( string $query ) use ( $afd_search_doc ): array {
	$entries = array();
	foreach ( $afd_search_doc as $entry ) {
		$entries[] = afoideli_search_haystack( $entry[0], $entry[1], $entry[2] );
	}
	$groups = afoideli_search_prepare_groups( array( array( 'μπαταρία', 'βρύση' ), array( 'καθρέπτης', 'καθρέφτης' ) ) );
	return array_map(
		static function ( $key ) use ( $afd_search_doc ) {
			return $afd_search_doc[ $key ][0];
		},
		afoideli_search_match_all( $entries, $query, $groups )
	);
};

$afd_brand      = array( 'id' => 'fx', 'slug' => 'fx', 'status' => 'review', 'name' => 'Fx', 'summary' => array( 'el' => 'Μπαταρίες της Fx.', 'en' => 'Taps by Fx.' ) );
$afd_collection = array(
	'id'       => 'fx-linea',
	'slug'     => 'fx-linea',
	'name'     => 'Linea',
	'brand'    => 'fx',
	'category' => 'taps',
	'sub'      => null,
	'summary'  => array( 'el' => 'Μπαταρίες από ορείχαλκο.', 'en' => 'Brass taps.' ),
	'colours'  => array( array( 'id' => 'a' ), array( 'id' => 'b' ) ),
	'media'    => array( 'card' => array( 'src' => '/media/fx/linea.webp', 'width' => 1200, 'height' => 1000, 'alt' => array( 'el' => 'Εικόνα', 'en' => 'Picture' ) ) ),
);
$afd_product    = array(
	'id'         => 'fx-linea-42021804f',
	'slug'       => 'fx-linea-42021804f',
	'name'       => '42021804F',
	'brand'      => 'fx',
	'collection' => 'fx-linea',
	'category'   => 'taps',
	'type'       => array( 'el' => 'Μπαταρία νιπτήρα', 'en' => 'Basin mixer' ),
	'summary'    => null,
	'imageMode'  => 'isolated',
	'media'      => array( 'card' => array( 'src' => null, 'width' => null, 'height' => null, 'alt' => 'x' ) ),
	'finishes'   => array(
		array( 'id' => 'chrome', 'name' => 'Chrome', 'status' => 'documented' ),
		array( 'id' => 'black', 'name' => array( 'el' => 'Μαύρο ματ', 'en' => 'Matt Black' ), 'status' => 'documented' ),
		array( 'id' => 'gold', 'name' => 'Gold', 'status' => 'pending' ),
		array( 'id' => 'handle', 'name' => 'Handle Copper', 'status' => 'documented', 'separate' => true ),
	),
);
$afd_showroom   = array( 'id' => 'kolonaki', 'slug' => 'kolonaki', 'name' => array( 'el' => 'Κολωνάκι', 'en' => 'Kolonaki' ), 'address' => array( 'el' => array( 'Κριεζώτου 7', '106 71 Αθήνα' ), 'en' => array( '7 Kriezotou St' ) ) );
$afd_context    = array(
	'brands'           => array( 'fx' => array( 'name' => 'Fx', 'slug' => 'fx', 'status' => 'review' ) ),
	'collections'      => array( 'fx-linea' => array( 'name' => 'Linea', 'sub' => null ) ),
	'categories'       => array( 'taps' => array( 'el' => 'Μπαταρίες', 'en' => 'Taps' ) ),
	'products'         => array( 'fx-linea' => array( 'el' => 1, 'en' => 1 ) ),
	'brand_categories' => array( 'fx' => array( 'el' => array( 'Μπαταρίες' ), 'en' => array( 'Taps' ) ) ),
);

return array(
	'folds accents, case and final sigma as the site does'                  => function () {
		afd_same( 'πετρασ πετρασ υ ι ι', afoideli_search_fold( 'ΠΈΤΡΑΣ Πέτρας ΰ ΐ ϊ' ) );
		afd_same( array( 'λευκο', 'ματ' ), afoideli_search_typed_words( '  Λευκό   ΜΑΤ ' ) );
		afd_same( array(), afoideli_search_typed_words( '   ' ) );
	},
	'finds a word in another of its forms'                                   => function () use ( $afd_search_names ) {
		afd_same( array( 'Cucina Uno' ), $afd_search_names( 'κουζίνα' ) );
		afd_same( array( 'SMILE 100Ε' ), $afd_search_names( 'έπιπλο μπάνιου' ) );
		afd_same( array( 'ZOX5515' ), $afd_search_names( 'μπαταρίες' ) );
		afd_same( array( 'ALFA 60×120' ), $afd_search_names( 'πλακάκια' ) );
	},
	'finds a code by its look-alike letters and a size typed with x'        => function () use ( $afd_search_names ) {
		afd_same( array( 'SMILE 100Ε' ), $afd_search_names( 'Smile 100E' ) );
		afd_same( array( 'SMILE 100Ε' ), $afd_search_names( '100Ε' ) );
		afd_same( array( 'ALFA 60×120' ), $afd_search_names( '60x120' ) );
	},
	'finds a word typed on the other keyboard layout'                        => function () use ( $afd_search_names ) {
		afd_same( array( 'ZOX5515' ), $afd_search_names( 'ΖΟΧ5515' ) );
		afd_same( array( 'ZOX5515' ), $afd_search_names( 'ζοχ5515' ) );
		afd_same( array( 'R97778' ), $afd_search_names( 'Ρ97778' ) );
		afd_same( array( 'Cucina Uno' ), $afd_search_names( 'koyzina' ) );
		afd_same( array( 'ALFA 60×120' ), $afd_search_names( 'αλφα' ) );
		afd_same( array( 'Lavabo' ), $afd_search_names( 'lavabo' ) );
	},
	'finds a word through the owner\'s synonyms, and nothing through others' => function () use ( $afd_search_names ) {
		afd_same( array( 'ZOX5515' ), $afd_search_names( 'βρύσες' ) );
		afd_same( array( 'ZOX5515' ), $afd_search_names( 'βρύση' ) );
		afd_same( array( 'Specchio' ), $afd_search_names( 'καθρέφτες' ) );
		afd_same( array( 'Colori' ), $afd_search_names( 'χρώμα' ) );
		afd_same( array(), $afd_search_names( 'χρώμιο' ) );
		afd_same( array(), $afd_search_names( 'sink' ) );
		afd_same( array(), $afd_search_names( '' ) );
	},
	'a brand: its summary as its line, its categories for its card'         => function () use ( $afd_brand, $afd_context ) {
		$entry = afoideli_search_entry( 'brand', $afd_brand, 'en', $afd_context );
		afd_same( array( 'brand', 'Fx', 'Taps by Fx.', '/en/brands/fx' ), array( $entry['kind'], $entry['name'], $entry['meta'], $entry['href'] ) );
		afd_same( array( 'categories' => 'Taps' ), $entry['card'] );
	},
	'a collection: found by its category, its card is its picture'          => function () use ( $afd_collection, $afd_context ) {
		$entry = afoideli_search_entry( 'collection', $afd_collection, 'el', $afd_context );
		afd_same( array( 'Linea', 'Fx', '/collections/fx-linea' ), array( $entry['name'], $entry['meta'], $entry['href'] ) );
		afd_true( str_contains( $entry['hay'], 'μπαταριεσ' ), 'its category is among its words' );
		afd_same( array( false, '/media/fx/linea.webp', 'Εικόνα' ), array( isset( $entry['card']['products'] ), $entry['card']['image']['src'], $entry['card']['image']['alt'] ) );
	},
	'a tile product has no entry: its name finds its collection (D-211)'     => function () use ( $afd_product, $afd_collection, $afd_context ) {
		$afd_product['category'] = 'tiles';
		afd_same( null, afoideli_search_entry( 'product', $afd_product, 'el', $afd_context ) );
		$afd_context['pieces'] = array( 'fx-linea' => array( 'el' => array( 'Κρύσταλλο' => true ) ) );
		afd_true( str_contains( afoideli_search_entry( 'collection', $afd_collection, 'el', $afd_context )['hay'], 'κρυσταλλο' ), 'a piece is among its collection\'s words' );
	},
	'a tile collection: a code or a decor\'s name leads to its choice (D-221)'    => function () use ( $afd_collection, $afd_context ) {
		$afd_collection['category'] = 'tiles';
		$afd_collection['formats']  = array( '_' => array( array( 'format' => '60x60', 'codes' => array( 'a' => 'RS091', 'b' => null ) ) ) );
		$afd_context['pieces']      = array( 'fx-linea' => array( 'el' => array( 'Onda 5' => array( '7871', '7872' ), 'Onda 7' => array( '7881' ), 'Spina' => array( '7891' ), 'Χωρίς κωδικό' => array() ) ) );
		$entry                      = afoideli_search_entry( 'collection', $afd_collection, 'el', $afd_context );
		afd_true( str_contains( $entry['hay'], 'rs091' ) && str_contains( $entry['hay'], '7872' ), 'its codes are among its words' );
		$entry['card'] = json_decode( (string) json_encode( $entry['card'] ), true );
		$land          = static fn( $query ) => afoideli_search_land( $entry, afoideli_search_typed_words( $query ) );
		afd_same( array( 'RS091', 'RS091', '7872', '7871', '7881', '7891', '7891' ), array_map( $land, array( 'rs091', 'linea RS091', '7872', 'onda 5', 'Linea Onda 7', 'spina', 'linea spi' ) ) );
		afd_same( array( '', '', '', '' ), array_map( $land, array( 'linea', 'onda', 'fx', 'χωρις κωδικο' ) ) );
	},
	'a mix of a natural material: its code or its name leads to it, a name several share to each (D-224)' => function () use ( $afd_context ) {
		$shade = static fn( $id, $name, $code, $more = array() ) => $more + array( 'id' => $id, 'name' => $name, 'note' => array( 'el' => $code, 'en' => $code ), 'swatch' => null, 'status' => 'documented' );
		$mixes = array( 'id' => 'fx-stone', 'slug' => 'fx-stone', 'name' => 'Matheria', 'brand' => 'fx', 'category' => 'natural-materials', 'summary' => array( 'el' => 'Terrazzo', 'en' => 'Terrazzo' ), 'colours' => array(
			$shade( 'kreos', 'KREOS', '82.90' ), $shade( 'mavel', 'MAVEL', '82.60' ), $shade( 'verdalp-15', 'VERDALP 15', '94.31' ), $shade( 'verdalp-25', 'VERDALP 25', '94.32' ), $shade( 'cargrey', 'CARGREY®', '92.30' ), $shade( 'gone', 'GONE', '1.10', array( 'status' => 'unavailable' ) ),
		) );
		$entry = afoideli_search_entry( 'collection', $mixes, 'el', $afd_context );
		afd_true( str_contains( $entry['hay'], '82.90' ) && str_contains( $entry['hay'], 'kreos' ) && ! str_contains( $entry['hay'], 'gone' ), 'its names and codes are among its words' );
		$leads = static fn( $query, $of = null ) => implode( ' ', array_column( afoideli_search_shades( $of ?? $entry, afoideli_search_typed_words( $query ) ), 0 ) );
		foreach ( array(
			'82.90' => 'kreos', 'KREOS' => 'kreos', '82.90 kreos' => 'kreos', 'fx kreos terrazzo' => 'kreos', 'κρεοσ' => 'kreos', 'kre' => 'kreos', 'cargrey' => 'cargrey', 'CARGREY®' => 'cargrey',
			'verdalp' => 'verdalp-15 verdalp-25', 'verdalp 25' => 'verdalp-25', '82.' => 'kreos mavel', 'kreos 82.60' => '', 'ma' => '', 'matheria' => '', 'fx terrazzo' => '', 'gone' => '',
		) as $query => $to ) {
			afd_same( array( $query, $to ), array( $query, $leads( (string) $query ) ) );
		}
		$many = array_map( static fn( $i ) => $shade( "t$i", "Tone $i", "7.$i" ), range( 1, 9 ) );
		afd_same( '', $leads( 'tone', afoideli_search_entry( 'collection', array( 'colours' => $many ) + $mixes, 'el', $afd_context ) ) );
		afd_same( false, isset( afoideli_search_entry( 'collection', array( 'category' => 'shading' ) + $mixes, 'el', $afd_context )['card']['shades'] ) );
	},
	'a product: brand and type as its line, its documented finishes found'  => function () use ( $afd_product, $afd_context ) {
		$entry = afoideli_search_entry( 'product', $afd_product, 'en', $afd_context );
		afd_same( 'Fx · Basin mixer', $entry['meta'] );
		afd_true( str_contains( $entry['hay'], 'matt black' ) && str_contains( $entry['hay'], 'linea' ), 'its finishes and collection are among its words' );
		afd_true( ! str_contains( $entry['hay'], 'gold' ) && ! str_contains( $entry['hay'], 'copper' ), 'a finish not documented, or an article sold apart, is not' );
		afd_same( array( null, 2, 'isolated', 'Linea' ), array( $entry['card']['image'], $entry['card']['finishes'], $entry['card']['mode'], $entry['card']['collection'] ) );
	},
	'a showroom has no entry: the search does not find the showrooms (D-118)' => function () use ( $afd_showroom, $afd_context ) {
		afd_same( array( null, null ), array( afoideli_search_entry( 'showroom', $afd_showroom, 'el', $afd_context ), afoideli_search_entry( 'showroom', $afd_showroom, 'en', $afd_context ) ) );
		afd_same( array( 'brand', 'collection', 'product' ), array_keys( AFOIDELI_SEARCH_KINDS ) );
	},
	'a record with no name or slug has no entry'                             => function () use ( $afd_context ) {
		afd_same( null, afoideli_search_entry( 'product', array( 'id' => 'x', 'slug' => 'x' ), 'el', $afd_context ) );
	},
	'entries are ordered by order, then by name, then by id'                 => function () {
		$sorted = afoideli_search_sort(
			array(
				array( 'name' => 'Beta', 'uid' => 'b', 'order' => PHP_INT_MAX ),
				array( 'name' => 'alpha', 'uid' => 'a', 'order' => PHP_INT_MAX ),
				array( 'name' => 'Zeta', 'uid' => 'z', 'order' => 1 ),
			),
			'el'
		);
		afd_same( array( 'z', 'a', 'b' ), array_column( $sorted, 'uid' ) );
	},
);
