<?php
/**
 * The business's structured data (D-114, afoideli-core/inc/business.php): the pure functions, on the showroom records
 * of content/showrooms/ and on small made-up ones.
 */

require_once AFOIDELI_CORE_DIR . '/inc/business.php';

$afd_showroom = static function ( string $id ): array {
	return json_decode( (string) file_get_contents( dirname( __DIR__, 2 ) . "/content/showrooms/{$id}.json" ), true );
};

return array(
	'a placeholder is no text'                         => static function () {
		afd_same( '', afoideli_business_text( array( 'el' => '[PLACEHOLDER] Εισαγωγή', 'en' => 'x' ), 'el' ) );
		afd_same( 'x', afoideli_business_text( array( 'el' => '[PLACEHOLDER] Εισαγωγή', 'en' => ' x ' ), 'en' ) );
		afd_same( '210 5772304', afoideli_business_text( '210 5772304', 'en' ) );
		afd_same( '', afoideli_business_text( null, 'el' ) );
	},
	'each page shows what its profile says'            => static function () {
		$slugs = array( 'peristeri', 'kolonaki' );
		afd_same( array( 'address' ), afoideli_business_profile( '/', $slugs ) );
		afd_same( array( 'address', 'telephone', 'email' ), afoideli_business_profile( '/contact', $slugs ) );
		afd_true( in_array( 'hours', afoideli_business_profile( '/showrooms/kolonaki', $slugs ), true ), 'a showroom page shows the hours' );
		afd_same( null, afoideli_business_profile( '/showrooms/glyfada', $slugs ) );
		afd_same( null, afoideli_business_profile( '/brands', $slugs ) );
	},
	'an address in both languages'                     => static function () use ( $afd_showroom ) {
		$record = $afd_showroom( 'peristeri' );
		afd_same(
			array( '@type' => 'PostalAddress', 'streetAddress' => 'Θηβών 196 & Αγ. Βασιλείου', 'postalCode' => '121 34', 'addressLocality' => 'Περιστέρι' ),
			afoideli_business_address( $record['address']['el'] )
		);
		afd_same(
			array( '@type' => 'PostalAddress', 'streetAddress' => '196 Thivon Ave & Ag. Vasiliou', 'postalCode' => '121 34', 'addressLocality' => 'Peristeri, Athens' ),
			afoideli_business_address( $record['address']['en'] )
		);
	},
	'an address that does not read is not guessed'     => static function () {
		afd_same( array( '@type' => 'PostalAddress', 'streetAddress' => 'Street 1, Somewhere' ), afoideli_business_address( array( 'Street 1', 'Somewhere' ) ) );
		afd_same( null, afoideli_business_address( array( '[PLACEHOLDER] street' ) ) );
	},
	'hours: days and times, a closed day left out'     => static function () use ( $afd_showroom ) {
		$hours = afoideli_business_hours( $afd_showroom( 'kolonaki' )['hours'] );
		afd_same( 1, count( $hours ) );
		afd_same( array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ), $hours[0]['dayOfWeek'] );
		afd_same( array( '10:00', '18:00' ), array( $hours[0]['opens'], $hours[0]['closes'] ) );
		afd_same( array(), afoideli_business_hours( array( array( 'days' => array( 'el' => 'x', 'en' => 'Every day' ), 'time' => array( 'el' => 'x', 'en' => '09:00 – 18:00' ) ) ) ) );
	},
	'the home names each showroom and its address only' => static function () use ( $afd_showroom ) {
		$graph = afoideli_business_graph(
			array( 'name' => 'Afoi Deli', 'url' => 'https://example.gr/', 'id' => 'https://example.gr/#organization' ),
			array( $afd_showroom( 'peristeri' ), $afd_showroom( 'kolonaki' ) ),
			array( 'peristeri' => 'https://example.gr/showrooms/peristeri/', 'kolonaki' => 'https://example.gr/showrooms/kolonaki/' ),
			'el',
			afoideli_business_profile( '/', array( 'peristeri', 'kolonaki' ) )
		);
		afd_same( array( 'Organization', 'LocalBusiness', 'LocalBusiness' ), array_column( $graph, '@type' ) );
		afd_same( array( '@type', '@id', 'name', 'url', 'parentOrganization', 'address' ), array_keys( $graph[1] ) );
		$json = json_encode( $graph );
		foreach ( array( 'price', 'offer', 'rating', 'telephone', 'PLACEHOLDER' ) as $word ) {
			afd_true( false === stripos( $json, $word ), "the home's graph says nothing of {$word}" );
		}
	},
	'no organisation without a name'                   => static function () use ( $afd_showroom ) {
		$graph = afoideli_business_graph( array( 'name' => '', 'url' => 'https://example.gr/', 'id' => 'x' ), array( $afd_showroom( 'kolonaki' ) ), array( 'kolonaki' => 'https://example.gr/showrooms/kolonaki/' ), 'en', array( 'address' ) );
		afd_same( array( 'LocalBusiness' ), array_column( $graph, '@type' ) );
		afd_true( ! isset( $graph[0]['parentOrganization'] ), 'no parent without an organisation' );
	},
);
