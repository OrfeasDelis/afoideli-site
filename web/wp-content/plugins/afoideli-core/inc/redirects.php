<?php
/**
 * The site's redirects: content/site/redirects.json, loaded by `wp afd import` and answered here.
 *
 * An address that WordPress does not serve and that the list names is answered with a permanent redirect. A page that
 * exists always wins: the list is read only when WordPress has found nothing for the address.
 */

defined( 'ABSPATH' ) || exit;

/** An address as the list keys it: from the site's root, unescaped, with no trailing slash; its query kept when it has one. */
function afoideli_redirect_key( string $address ): string {
	$parts = explode( '?', $address, 2 );
	$key   = '/' . trim( rawurldecode( $parts[0] ), '/' );
	return isset( $parts[1] ) && '' !== $parts[1] ? $key . '?' . $parts[1] : $key;
}

/** The stored list: each old address, keyed as above, and the address that stands for it. */
function afoideli_redirect_map(): array {
	$stored = get_option( 'afd_redirects' );
	return is_array( $stored ) && isset( $stored['map'] ) && is_array( $stored['map'] ) ? $stored['map'] : array();
}

/**
 * Where an address redirects to; null when the list does not name it. An entry written with a query answers that
 * query alone; an entry without one answers its path whatever the query.
 */
function afoideli_redirect_target( string $path, string $query = '' ): ?string {
	$map = afoideli_redirect_map();
	$key = afoideli_redirect_key( $path );
	if ( '' !== $query && isset( $map[ $key . '?' . $query ] ) ) {
		return (string) $map[ $key . '?' . $query ];
	}
	return isset( $map[ $key ] ) ? (string) $map[ $key ] : null;
}

/** Answers a listed address that WordPress does not serve. */
function afoideli_serve_redirect() {
	if ( ! is_404() || empty( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}
	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- compared with the list, never printed.
	$uri  = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ) );
	$path = is_array( $uri ) && isset( $uri['path'] ) ? (string) $uri['path'] : '/';
	$home = untrailingslashit( (string) wp_parse_url( (string) get_option( 'home' ), PHP_URL_PATH ) );
	if ( '' !== $home && 0 === strpos( $path, $home . '/' ) ) {
		$path = substr( $path, strlen( $home ) );
	}
	$target = afoideli_redirect_target( $path, is_array( $uri ) && isset( $uri['query'] ) ? (string) $uri['query'] : '' );
	if ( null === $target || '/' !== substr( $target, 0, 1 ) ) {
		return;
	}
	$parts = explode( '?', $target, 2 );
	$url   = untrailingslashit( (string) get_option( 'home' ) ) . user_trailingslashit( $parts[0] ) . ( isset( $parts[1] ) ? '?' . $parts[1] : '' );
	wp_safe_redirect( $url, 301, 'afoideli-core' );
	exit;
}
add_action( 'template_redirect', 'afoideli_serve_redirect', 1 );

// One address, one answer: WordPress does not guess a page for an address it does not serve. A retired page answers
// with its listed redirect or with Not found, never with a lookalike.
add_filter( 'do_redirect_guess_404_permalink', '__return_false' );
