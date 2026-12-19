<?php
/**
 * D-124. Request details travel separately from the visitor's message. Only a saved link can name a room.
 * Exercise the parser without a WordPress, network or mail connection.
 */

require_once dirname( __DIR__, 2 ) . '/web/wp-content/themes/afoideli/inc/enquiry/rules.php';
require_once dirname( __DIR__, 2 ) . '/web/wp-content/themes/afoideli/inc/enquiry/site.php';

$afd_quote_pairs = array(
	array( 'lang', 'el' ),
	array( 'page', '/contact' ),
	array( 'type', 'project' ),
	array( 'showroom', 'any' ),
	array( 'role', 'designer' ),
	array( 'name', 'Example' ),
	array( 'email', 'example@example.org' ),
	array( 'consent', 'on' ),
	array( 'message', 'Could I see a sample?' ),
);
$afd_quote_item = array(
	'kind' => 'saved',
	'href' => '/en/products/florim-sensiterre-cubo?cod=781840',
);

return array(
	'only a product can attach its own page to an enquiry' => static function () {
		$request = array( array( 'kind' => 'page', 'href' => null ) );
		$product = array( 'key' => '/products/florim-sensiterre-cubo', 'label' => 'Cubo' );
		afd_same( array( array( 'kind' => 'page', 'label' => 'Cubo', 'href' => $product['key'] ) ), afoideli_enquiry_attached( $request, $product ) );
		foreach ( array( '/collections/florim-sensiterre', '/brands/florim' ) as $key ) {
			$source = array( 'key' => $key, 'label' => 'Florim' );
			afd_same( null, afoideli_enquiry_attached( $request, $source ) );
			afd_same( array(), afoideli_enquiry_attached( array(), $source ) );
		}
	},
	'grouped quote preserves the selected article and the visitor message' => static function () use ( $afd_quote_pairs, $afd_quote_item ) {
		$item    = $afd_quote_item + array( 'group' => 'Μπάνιο 01' );
		$pairs   = array_merge( $afd_quote_pairs, array( array( 'item', json_encode( $item ) ), array( 'details', 'Αίτημα προσφοράς' ) ) );
		$parsed  = afoideli_enquiry_read( $pairs, array(), array() );
		afd_same( 'ok', $parsed['kind'] );
		afd_same( array( $item ), $parsed['request']['items'] );
		afd_same( 'Αίτημα προσφοράς', $parsed['request']['details'] );
		afd_same( 'Could I see a sample?', $parsed['request']['message'] );
	},
	'the old form still works without added fields' => static function () use ( $afd_quote_pairs, $afd_quote_item ) {
		$parsed = afoideli_enquiry_read( array_merge( $afd_quote_pairs, array( array( 'item', json_encode( $afd_quote_item ) ) ) ), array(), array() );
		afd_same( 'ok', $parsed['kind'] );
		afd_same( array( $afd_quote_item ), $parsed['request']['items'] );
		afd_true( ! isset( $parsed['request']['details'] ), 'optional notes left out' );
	},
	'only saved links may carry a short single-line group' => static function () use ( $afd_quote_item ) {
		foreach ( array( '', null, array(), "A\nB", "A\tB", str_repeat( 'X', 49 ) ) as $bad ) {
			afd_same( null, afoideli_enquiry_items( array( array( 'item', json_encode( $afd_quote_item + array( 'group' => $bad ) ) ) ) ) );
		}
		foreach ( array( array( 'kind' => 'choice' ), array( 'href' => 'https://example.org' ), array( 'label' => 'not authoritative' ) ) as $bad ) {
			$item = $bad + $afd_quote_item + array( 'group' => 'Kitchen' );
			afd_same( null, afoideli_enquiry_items( array( array( 'item', json_encode( $item ) ) ) ) );
		}
	},
	'request notes must be unique, bounded and sendable' => static function () use ( $afd_quote_pairs ) {
		foreach ( array( array( 'A', 'B' ), array( str_repeat( 'A', 5001 ) ), array( "A\0B" ) ) as $values ) {
			$pairs = $afd_quote_pairs;
			foreach ( $values as $value ) {
				$pairs[] = array( 'details', $value );
			}
			afd_same( 'malformed', afoideli_enquiry_read( $pairs, array(), array() )['kind'] );
		}
	},
);
