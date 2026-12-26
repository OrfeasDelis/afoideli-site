<?php
/**
 * How a kitchen is named in public (D-230). A maker numbers the kitchens it photographs of a model («Poetica 3.1»); the
 * number stays in the record, its id and its address, and is never shown. The model keeps its collection's name, and one
 * kitchen is told from another by its layout and its two finishes: «Poetica · Γωνιακή · Dust · Pietra Avorio Abitum».
 *
 * Everything that prints a kitchen reads it here: its cards, the search, the saved list, the enquiry's labels, the
 * boards, a page's title and WordPress's own title of it. Kitchens only: a product of any other category keeps its name.
 *
 * Pure functions on a record's JSON, but for the last part, the saved list's route: tests/php/kitchens.test.php.
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'AFOIDELI_LISTING_TEST' ) ) {
	exit;
}

/** The kitchens' category: an id of content/taxonomy/categories.json. */
const AFOIDELI_KITCHENS = 'kitchens';

/** The layouts, in the order the pages offer them, with their words. */
const AFOIDELI_KITCHEN_LAYOUTS = array(
	'island' => array(
		'el' => 'Με νησίδα',
		'en' => 'Island',
	),
	'linear' => array(
		'el' => 'Γραμμική',
		'en' => 'Linear',
	),
	'corner' => array(
		'el' => 'Γωνιακή',
		'en' => 'Corner',
	),
	'u'      => array(
		'el' => 'Σε σχήμα Π',
		'en' => 'U-shaped',
	),
);

/**
 * Whether a product is a kitchen: by its own category, else its collection's.
 *
 * @param array $product  A product record.
 * @param mixed $category Its collection's category, or null.
 */
function afoideli_kitchen_is( array $product, $category = null ): bool {
	$own = $product['category'] ?? null;
	return AFOIDELI_KITCHENS === ( is_string( $own ) && '' !== $own ? $own : $category );
}

/**
 * A kitchen's layout, read from the maker's caption as the record's English `type` prints it («Corner composition»), never
 * from a picture; "" for none of the four.
 *
 * @param array $product A product record.
 */
function afoideli_kitchen_layout( array $product ): string {
	$type = strtolower( afoideli_listing_text( $product['type'] ?? '', 'en' ) );
	foreach ( array( 'island' => 'island', 'u' => 'u-shaped', 'corner' => 'corner', 'linear' => 'linear' ) as $layout => $word ) {
		if ( 1 === preg_match( '/\b' . $word . '\b/', $type ) ) {
			return $layout;
		}
	}
	return '';
}

/**
 * The layout's word in a language; the maker's own caption where it is none of the four.
 *
 * @param array  $product A product record.
 * @param string $lang    "el" or "en".
 */
function afoideli_kitchen_layout_word( array $product, string $lang ): string {
	return AFOIDELI_KITCHEN_LAYOUTS[ afoideli_kitchen_layout( $product ) ][ $lang ] ?? trim( afoideli_listing_text( $product['type'] ?? '', $lang ) );
}

/**
 * The two finishes that tell it from its siblings; none where the record names none.
 *
 * @param array $product A product record.
 * @return string[]
 */
function afoideli_kitchen_palette( array $product ): array {
	$palette = $product['kitchen']['palette'] ?? null;
	return is_array( $palette ) ? array_values( array_filter( $palette, static fn( $name ) => is_string( $name ) && '' !== $name ) ) : array();
}

/**
 * The model's name: its collection's; where that cannot be read, the product's own without the maker's number.
 *
 * @param array $product    A product record.
 * @param mixed $collection Its collection's name.
 * @param string $lang      "el" or "en".
 */
function afoideli_kitchen_model( array $product, $collection, string $lang ): string {
	$name = trim( afoideli_listing_text( $collection, $lang ) );
	return '' !== $name ? $name : trim( (string) preg_replace( '/\s+[0-9]+(?:[.,][0-9]+)*$/u', '', trim( afoideli_listing_text( $product['name'] ?? '', $lang ) ) ) );
}

/**
 * What tells it from its siblings, on one line: «Γωνιακή · Dust · Pietra Avorio Abitum».
 *
 * @param array  $product A product record.
 * @param string $lang    "el" or "en".
 */
function afoideli_kitchen_setting( array $product, string $lang ): string {
	return implode( ' · ', array_filter( array_merge( array( afoideli_kitchen_layout_word( $product, $lang ) ), afoideli_kitchen_palette( $product ) ), 'strlen' ) );
}

/**
 * Its whole public name, one of its own: «Poetica · Γωνιακή · Dust · Pietra Avorio Abitum».
 *
 * @param array  $product    A product record.
 * @param mixed  $collection Its collection's name.
 * @param string $lang       "el" or "en".
 */
function afoideli_kitchen_label( array $product, $collection, string $lang ): string {
	return implode( ' · ', array_filter( array( afoideli_kitchen_model( $product, $collection, $lang ), afoideli_kitchen_setting( $product, $lang ) ), 'strlen' ) );
}

/**
 * The name a product shows in public: a kitchen's whole public name, any other product's own.
 *
 * @param array  $product    A product record.
 * @param mixed  $collection Its collection's record, or null.
 * @param string $lang       "el" or "en".
 */
function afoideli_public_product_name( array $product, $collection, string $lang ): string {
	$collection = is_array( $collection ) ? $collection : array();
	return afoideli_kitchen_is( $product, $collection['category'] ?? null )
		? afoideli_kitchen_label( $product, $collection['name'] ?? '', $lang )
		: afoideli_listing_text( $product['name'] ?? '', $lang );
}

// ------------------------------------------------------------------------------------------------- the saved list

/** The most kitchens one question may name: as many as a page of them. */
const AFOIDELI_KITCHENS_ASKED = 24;

/**
 * GET /wp-json/afd/v1/kitchens?lang=el&ids=a,b: what the saved list shows of the kitchens a visitor kept, by their
 * stable id and in the language of the page. A list kept before D-230, or in the other language, is shown with it;
 * what is stored stays as it was. Public, read-only and bounded; it reads the listing tables alone.
 */
function afoideli_kitchens_register_route(): void {
	register_rest_route(
		'afd/v1',
		'/kitchens',
		array(
			'methods'             => 'GET',
			'callback'            => 'afoideli_kitchens_rest',
			'permission_callback' => '__return_true',
			'args'                => array(
				'lang'  => array( 'type' => 'string' ),
				'ids'  => array( 'type' => 'string' ),
			),
		)
	);
}
if ( function_exists( 'add_action' ) ) { // scripts/moodboards-check.php reads the names without WordPress.
	add_action( 'rest_api_init', 'afoideli_kitchens_register_route' );
}

/**
 * Answers the route: id → { name, brand, sel, image }, for the ids that are kitchens published in the language.
 *
 * @param WP_REST_Request $request The request.
 * @return WP_REST_Response
 */
function afoideli_kitchens_rest( $request ) {
	$lang  = 'en' === $request->get_param( 'lang' ) ? 'en' : 'el';
	$ids   = array_filter( explode( ',', (string) $request->get_param( 'ids' ) ), static fn( $id ) => 1 === preg_match( '/^[a-z0-9][a-z0-9-]{0,120}$/', $id ) );
	$ids   = array_slice( array_values( array_unique( $ids ) ), 0, AFOIDELI_KITCHENS_ASKED );
	$list  = afoideli_listing_list( 'kitchen-collection', $lang );
	$found = array();
	foreach ( null === $list || array() === $ids ? array() : afoideli_listing_cards_by_uid( 'kitchen-collection', $list, $lang, 'product', $ids ) as $card ) {
		$found[ $card['id'] ] = array(
			'name'  => (string) $card['model'],
			'brand' => (string) $card['maker'],
			'sel'   => (string) $card['setting'],
			'image' => (string) ( $card['picture']['src'] ?? '' ),
		);
	}
	$response = new WP_REST_Response( (object) $found, null === $list ? 503 : 200 );
	$response->header( 'Cache-Control', null === $list ? 'no-store' : 'public, max-age=300, s-maxage=3600' );
	return $response;
}
