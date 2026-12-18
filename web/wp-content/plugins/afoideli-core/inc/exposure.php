<?php
/**
 * What the site exposes beyond its pages (D-117): the sitemap lists only what has pages, and a visitor who is not signed
 * in learns no user's name, neither from the REST API nor from an author archive.
 *
 * Signed-in users keep everything: wp-admin and the block editor read /wp/v2/users with the user's cookie and nonce.
 * The sitemap stays WordPress's own (wp-sitemap.xml) with fewer providers; the full sitemap and llms.txt are Phase 4.
 */

defined( 'ABSPATH' ) || exit;

/** The taxonomies whose terms are pages of the site. */
const AFOIDELI_SITEMAP_TAXONOMIES = array( 'afd_brand', 'afd_category' );

/**
 * No users' sitemap: the site has no author pages.
 *
 * @param WP_Sitemaps_Provider|false $provider The provider.
 * @param string                     $name     Its name.
 * @return WP_Sitemaps_Provider|false
 */
function afoideli_sitemap_provider( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'afoideli_sitemap_provider', 10, 2 );

/**
 * The taxonomies the sitemap lists: the brands and the categories, and WordPress's own categories and tags only once
 * a post carries one (the Moodboard's articles, later). The filter taxonomies have no pages.
 *
 * @param WP_Taxonomy[] $taxonomies By name.
 * @return WP_Taxonomy[]
 */
function afoideli_sitemap_taxonomies( $taxonomies ) {
	foreach ( array_keys( (array) $taxonomies ) as $name ) {
		if ( in_array( $name, AFOIDELI_SITEMAP_TAXONOMIES, true ) ) {
			continue;
		}
		if ( in_array( $name, array( 'category', 'post_tag' ), true ) ) {
			$used = get_terms(
				array(
					'taxonomy'   => $name,
					'hide_empty' => true,
					'number'     => 1,
					'fields'     => 'ids',
				)
			);
			if ( is_array( $used ) && array() !== $used ) {
				continue;
			}
		}
		unset( $taxonomies[ $name ] );
	}
	return $taxonomies;
}
add_filter( 'wp_sitemaps_taxonomies', 'afoideli_sitemap_taxonomies' );

/**
 * The REST API's users routes answer a visitor who is not signed in as they answer one without the right: 401.
 *
 * @param mixed           $result  A response already decided, or null.
 * @param WP_REST_Server  $server  The server.
 * @param WP_REST_Request $request The request.
 * @return mixed
 */
function afoideli_rest_users( $result, $server, $request ) {
	if ( null !== $result || is_user_logged_in() ) {
		return $result;
	}
	if ( preg_match( '#^/wp/v2/users(?:/|$)#', (string) $request->get_route() ) ) {
		return new WP_Error( 'rest_user_cannot_view', __( 'Sorry, you are not allowed to list users.', 'afoideli' ), array( 'status' => rest_authorization_required_code() ) );
	}
	return $result;
}
add_filter( 'rest_pre_dispatch', 'afoideli_rest_users', 10, 3 );

/**
 * An author archive (?author=N, /…/author/<name>/ and its feed) is Not found for a visitor who is not signed in, so
 * neither the page nor WordPress's redirect to it gives the user's login name.
 *
 * @param array $vars The query variables WordPress read from the address.
 * @return array
 */
function afoideli_no_author_archives( $vars ) {
	if ( is_admin() || ! is_array( $vars ) || ( ! isset( $vars['author'] ) && ! isset( $vars['author_name'] ) ) || is_user_logged_in() ) {
		return $vars;
	}
	return array( 'error' => '404' );
}
add_filter( 'request', 'afoideli_no_author_archives' );

/**
 * WordPress's oEmbed answer for a post names its author and links to the author's page: neither is given.
 *
 * @param array $data The oEmbed answer.
 * @return array
 */
function afoideli_oembed_no_author( $data ) {
	if ( is_array( $data ) ) {
		unset( $data['author_name'], $data['author_url'] );
	}
	return $data;
}
add_filter( 'oembed_response_data', 'afoideli_oembed_no_author' );
