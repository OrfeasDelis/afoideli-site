<?php
/**
 * Who the business is, for search engines (D-117): the organisation and each showroom as JSON-LD, on the pages that
 * show them, and the description and Open Graph tags of the site's pages that carry none of their own.
 *
 * Every value comes from a showroom record (content/showrooms/, read from the records table) or from WordPress itself
 * (the Site Title, the Tagline, the home address). Nothing is written here: a value a record does not hold is left
 * out, and so is any text still marked `[PLACEHOLDER]`. No price, offer or rating (CLAUDE.md). A page states only what
 * it shows: each page's profile (afoideli_business_profile()) lists the facts its HTML prints, and the WordPress test
 * (tests/wp/suites/site-head.mjs) checks every value against the page. What the site's settings
 * (content/site/settings.json) will add once they are imported, such as the company's name in both languages, its
 * logo and its social profiles, comes in through the filter `afoideli_business_graph`.
 *
 * The functions down to afoideli_business_graph() are pure: tests/php/business.test.php runs them without WordPress.
 */

defined( 'ABSPATH' ) || exit;

/** What marks a text the owner has not written yet. */
const AFOIDELI_PLACEHOLDER = '[PLACEHOLDER]';

/** The JSON of a script element: no "<", ">" or "&" can end it. */
const AFOIDELI_BUSINESS_JSON = JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;

/**
 * A record's text in one language, trimmed; "" when it is missing or still a placeholder.
 *
 * @param mixed  $value A plain string or a pair { el, en }.
 * @param string $lang  el or en.
 */
function afoideli_business_text( $value, string $lang ): string {
	if ( is_array( $value ) ) {
		$value = $value[ $lang ] ?? ( $value['el'] ?? '' );
	}
	if ( ! is_string( $value ) ) {
		return '';
	}
	$value = trim( $value );
	return str_contains( $value, AFOIDELI_PLACEHOLDER ) ? '' : $value;
}

/**
 * The facts a page prints of each showroom, beside its name: what its HTML shows, and so what its structured data may
 * say. Null for a page that shows no showroom.
 *
 *   /                    the home: each showroom's name and address (its showrooms band and the footer)
 *   /contact             the contact page: name, address, phones and email
 *   /showrooms           the showrooms page: name, address, opening hours, phones, email and the map link
 *   /showrooms/<slug>    a showroom's page: the same, for that showroom and for the other one it suggests
 *
 * @param string   $key   The page's address in its language, without /en: "/", "/contact", "/showrooms/peristeri".
 * @param string[] $slugs The showrooms' slugs.
 * @return string[]|null
 */
function afoideli_business_profile( string $key, array $slugs ): ?array {
	$full = array( 'address', 'hours', 'telephone', 'email', 'map' );
	if ( '/' === $key ) {
		return array( 'address' );
	}
	if ( '/contact' === $key ) {
		return array( 'address', 'telephone', 'email' );
	}
	if ( '/showrooms' === $key ) {
		return $full;
	}
	if ( preg_match( '#^/showrooms/([a-z0-9]+(?:-[a-z0-9]+)*)$#', $key, $match ) && in_array( $match[1], $slugs, true ) ) {
		return $full;
	}
	return null;
}

/**
 * A showroom's address as a PostalAddress: the first line is the street; a last line that holds a Greek postal code
 * ("121 34 Περιστέρι", "Peristeri, Athens 121 34") gives the postal code and the place. A line that cannot be read so
 * is left out rather than guessed. Null when there is no street.
 *
 * @param mixed $lines The address's lines in one language.
 */
function afoideli_business_address( $lines ): ?array {
	if ( ! is_array( $lines ) ) {
		return null;
	}
	$lines = array_values( array_filter( array_map( static fn( $line ) => is_string( $line ) && ! str_contains( $line, AFOIDELI_PLACEHOLDER ) ? trim( $line ) : '', $lines ), 'strlen' ) );
	if ( array() === $lines ) {
		return null;
	}
	$address = array(
		'@type'         => 'PostalAddress',
		'streetAddress' => $lines[0],
	);
	if ( 2 === count( $lines ) && preg_match( '/^(?:(\d{3} ?\d{2})\s+(\S.*)|(\S.*?),?\s+(\d{3} ?\d{2}))$/u', $lines[1], $match ) ) {
		$code                       = '' !== $match[1] ? $match[1] : $match[4];
		$place                      = '' !== $match[1] ? $match[2] : $match[3];
		$address['postalCode']      = $code;
		$address['addressLocality'] = trim( $place, " ,\t" );
	} elseif ( count( $lines ) > 1 ) {
		// More lines than a street and a town, or a town line of another form: the street alone, nothing guessed.
		$address['streetAddress'] = implode( ', ', $lines );
	}
	return $address;
}

/**
 * A showroom's opening hours as OpeningHoursSpecification, read from the English words of its record ("Monday –
 * Friday", "09:00 – 18:00"): day names are the same in every language of schema.org. A day that is closed, or a
 * line that does not read as days and two times, is left out.
 *
 * @param mixed $hours The record's `hours`.
 * @return array[]
 */
function afoideli_business_hours( $hours ): array {
	$week = array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' );
	$out  = array();
	foreach ( is_array( $hours ) ? $hours : array() as $line ) {
		$days = is_array( $line ) ? afoideli_business_text( $line['days'] ?? '', 'en' ) : '';
		$time = is_array( $line ) ? afoideli_business_text( $line['time'] ?? '', 'en' ) : '';
		if ( ! preg_match( '/^(\d{2}:\d{2})\s*[–—-]\s*(\d{2}:\d{2})$/u', $time, $times ) ) {
			continue;
		}
		$names = preg_split( '/\s*[–—-]\s*/u', $days );
		if ( ! is_array( $names ) || count( $names ) > 2 ) {
			continue;
		}
		$from = array_search( $names[0], $week, true );
		$to   = array_search( $names[ count( $names ) - 1 ], $week, true );
		if ( false === $from || false === $to || $to < $from ) {
			continue;
		}
		$out[] = array(
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => array_slice( $week, $from, $to - $from + 1 ),
			'opens'     => $times[1],
			'closes'    => $times[2],
		);
	}
	return $out;
}

/**
 * One showroom as a LocalBusiness, with the facts of the page's profile. Null when it has no name.
 *
 * @param array    $record  The showroom's record.
 * @param string   $lang    el or en.
 * @param string[] $profile The facts the page shows (afoideli_business_profile()).
 * @param string   $url     The address of the showroom's page in this language.
 * @param string   $parent  The organisation's @id, or "".
 */
function afoideli_business_showroom( array $record, string $lang, array $profile, string $url, string $parent ): ?array {
	$name = afoideli_business_text( $record['name'] ?? '', $lang );
	if ( '' === $name ) {
		return null;
	}
	$node = array(
		'@type' => 'LocalBusiness',
		'@id'   => $url . '#business',
		'name'  => $name,
		'url'   => $url,
	);
	if ( '' !== $parent ) {
		$node['parentOrganization'] = array( '@id' => $parent );
	}
	if ( in_array( 'address', $profile, true ) ) {
		$address = afoideli_business_address( is_array( $record['address'] ?? null ) ? ( $record['address'][ $lang ] ?? null ) : null );
		if ( null !== $address ) {
			$node['address'] = $address;
		}
	}
	if ( in_array( 'telephone', $profile, true ) ) {
		$phones = array_values( array_filter( array_map( static fn( $phone ) => afoideli_business_text( $phone, $lang ), is_array( $record['phones'] ?? null ) ? $record['phones'] : array() ), 'strlen' ) );
		if ( array() !== $phones ) {
			$node['telephone'] = 1 === count( $phones ) ? $phones[0] : $phones;
		}
	}
	if ( in_array( 'email', $profile, true ) ) {
		$email = afoideli_business_text( $record['email'] ?? '', $lang );
		if ( '' !== $email && false !== filter_var( $email, FILTER_VALIDATE_EMAIL ) ) {
			$node['email'] = $email;
		}
	}
	if ( in_array( 'hours', $profile, true ) ) {
		$hours = afoideli_business_hours( $record['hours'] ?? null );
		if ( array() !== $hours ) {
			$node['openingHoursSpecification'] = $hours;
		}
	}
	if ( in_array( 'map', $profile, true ) ) {
		$map = afoideli_business_text( $record['maps'] ?? '', $lang );
		if ( '' !== $map && preg_match( '#^https://#', $map ) ) {
			$node['hasMap'] = $map;
		}
	}
	return $node;
}

/**
 * The page's graph: the organisation, when WordPress has a name for it, and each showroom the page shows.
 *
 * @param array    $org       { name, url, id }: the Site Title, the home address in this language, the organisation's @id.
 * @param array    $showrooms Each showroom's record, in their order.
 * @param array    $urls      Each showroom's page address in this language, by slug.
 * @param string   $lang      el or en.
 * @param string[] $profile   The facts the page shows.
 * @return array[] The graph's nodes; empty when there is nothing to say.
 */
function afoideli_business_graph( array $org, array $showrooms, array $urls, string $lang, array $profile ): array {
	$graph  = array();
	$parent = '';
	$name   = afoideli_business_text( $org['name'] ?? '', $lang );
	if ( '' !== $name && '' !== ( $org['url'] ?? '' ) ) {
		$parent  = (string) $org['id'];
		$graph[] = array(
			'@type' => 'Organization',
			'@id'   => $parent,
			'name'  => $name,
			'url'   => (string) $org['url'],
		);
	}
	foreach ( $showrooms as $record ) {
		$slug = is_array( $record ) && is_string( $record['slug'] ?? null ) ? $record['slug'] : '';
		if ( '' === $slug || ! isset( $urls[ $slug ] ) ) {
			continue;
		}
		$node = afoideli_business_showroom( $record, $lang, $profile, $urls[ $slug ], $parent );
		if ( null !== $node ) {
			$graph[] = $node;
		}
	}
	return $graph;
}

/**
 * The current request's page as the site addresses it: its language and its key ("/", "/contact", …, without /en).
 * Null outside the site's home path. The theme's router reads the address the same way (inc/router.php).
 *
 * @return array{lang: string, key: string}|null
 */
function afoideli_business_request(): ?array {
	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- compared with fixed keys only, never printed.
	$path = (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/', PHP_URL_PATH );
	$path = rawurldecode( '' === $path ? '/' : $path );
	$home = untrailingslashit( (string) wp_parse_url( (string) get_option( 'home' ), PHP_URL_PATH ) );
	if ( '' !== $home ) {
		if ( $path !== $home && ! str_starts_with( $path, $home . '/' ) ) {
			return null;
		}
		$path = substr( $path, strlen( $home ) );
	}
	$path = '/' . trim( $path, '/' );
	if ( '/en' === $path || str_starts_with( $path, '/en/' ) ) {
		return array(
			'lang' => 'en',
			'key'  => '/' . trim( substr( $path, 3 ), '/' ),
		);
	}
	return array(
		'lang' => 'el',
		'key'  => $path,
	);
}

/**
 * The address of a page of the site in a language, as the theme prints its canonical.
 *
 * @param string $key  "/", "/contact", "/showrooms/peristeri".
 * @param string $lang el or en.
 */
function afoideli_business_url( string $key, string $lang ): string {
	$path = ( 'en' === $lang ? '/en' : '' ) . ( '/' === $key ? '' : $key );
	return untrailingslashit( (string) get_option( 'home' ) ) . ( '' === $path ? '/' : user_trailingslashit( $path ) );
}

/**
 * The showroom records, in their order, read once per request; retired ones left out.
 *
 * @return array[] By slug.
 */
function afoideli_business_showrooms(): array {
	static $showrooms = null;
	if ( null !== $showrooms ) {
		return $showrooms;
	}
	global $wpdb;
	$showrooms = array();
	$table     = afoideli_records_table();
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.DirectDatabaseQuery -- the site's own table; two rows.
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT uid, json FROM {$table} WHERE type = %s AND status <> %s", 'showroom', 'retired' ) );
	foreach ( is_array( $rows ) ? $rows : array() as $row ) {
		$record = json_decode( (string) $row->json, true );
		if ( is_array( $record ) && is_string( $record['slug'] ?? null ) ) {
			$showrooms[ $record['slug'] ] = $record;
		}
	}
	uasort( $showrooms, static fn( $a, $b ) => ( (int) ( $a['order'] ?? 0 ) ) <=> ( (int) ( $b['order'] ?? 0 ) ) );
	return $showrooms;
}

/**
 * Whether this answer is one of the site's pages, not WordPress's own content at the same address (a post asked for
 * with ?p= on the home) and not an error.
 */
function afoideli_business_is_site_page(): bool {
	if ( is_admin() || is_feed() || is_singular() || is_archive() || is_search() || is_404() ) {
		return false;
	}
	$status = http_response_code();
	return false === $status || 200 === $status;
}

/** Prints the organisation and its showrooms as JSON-LD on the pages that show them. */
function afoideli_business_head() {
	$request = afoideli_business_request();
	if ( null === $request || ! afoideli_business_is_site_page() ) {
		return;
	}
	// The cheap test first: most pages are not one of these, and read nothing.
	if ( ! in_array( $request['key'], array( '/', '/contact', '/showrooms' ), true ) && ! str_starts_with( $request['key'], '/showrooms/' ) ) {
		return;
	}
	$showrooms = afoideli_business_showrooms();
	$profile   = afoideli_business_profile( $request['key'], array_keys( $showrooms ) );
	if ( null === $profile ) {
		return;
	}
	$lang = $request['lang'];
	$urls = array();
	foreach ( array_keys( $showrooms ) as $slug ) {
		$urls[ $slug ] = afoideli_business_url( '/showrooms/' . $slug, $lang );
	}
	$org   = array(
		'name' => (string) get_bloginfo( 'name', 'display' ),
		'url'  => afoideli_business_url( '/', $lang ),
		'id'   => afoideli_business_url( '/', 'el' ) . '#organization',
	);
	$org['name'] = html_entity_decode( $org['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$graph       = afoideli_business_graph( $org, array_values( $showrooms ), $urls, $lang, $profile );

	/**
	 * The page's business graph, before it is printed: where the site's settings will add what they hold.
	 *
	 * @param array[] $graph   The nodes.
	 * @param string  $key     The page's key ("/", "/contact", "/showrooms/<slug>").
	 * @param string  $lang    el or en.
	 * @param array   $profile The facts the page shows.
	 */
	$graph = apply_filters( 'afoideli_business_graph', $graph, $request['key'], $lang, $profile );
	if ( ! is_array( $graph ) || array() === $graph ) {
		return;
	}
	$json = wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => array_values( $graph ),
		),
		AFOIDELI_BUSINESS_JSON
	);
	if ( false !== $json ) {
		echo '<script type="application/ld+json">' . $json . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by its flags.
	}
}
add_action( 'wp_head', 'afoideli_business_head', 3 );

/**
 * The description of a page of the site that carries none of its own, from a text that exists: the Tagline on a home
 * (Settings, General, translated by Polylang's strings), a showroom's `intro` on its page. "" when there is none: then
 * no description is printed, and the page is listed for the owner (D-117).
 *
 * @param string $key  The page's key.
 * @param string $lang el or en.
 */
function afoideli_page_description( string $key, string $lang ): string {
	$text = '';
	if ( '/' === $key ) {
		$text = html_entity_decode( (string) get_bloginfo( 'description', 'display' ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	} elseif ( preg_match( '#^/showrooms/([a-z0-9]+(?:-[a-z0-9]+)*)$#', $key, $match ) ) {
		$showrooms = afoideli_business_showrooms();
		$text      = isset( $showrooms[ $match[1] ] ) ? afoideli_business_text( $showrooms[ $match[1] ]['intro'] ?? '', $lang ) : '';
	}
	/**
	 * The description of a page of the site that has none of its own.
	 *
	 * @param string $text The description found, or "".
	 * @param string $key  The page's key.
	 * @param string $lang el or en.
	 */
	$text = apply_filters( 'afoideli_page_description', $text, $key, $lang );
	return is_string( $text ) ? afoideli_business_text( $text, $lang ) : '';
}

/**
 * On a page of the site whose head has no description or no Open Graph tags (the pages that still come from the pack:
 * the home, contact, the showrooms, the brands, the categories not built yet), prints what exists: the description
 * when a source text exists, and Open Graph's type, title, address and description. A page that has its own (every
 * built family) is left as it is.
 */
function afoideli_page_meta() {
	if ( ! function_exists( 'afoideli_page' ) || ! function_exists( 'afoideli_page_kind' ) || 'pack' !== afoideli_page_kind() ) {
		return;
	}
	$page    = afoideli_page();
	$request = afoideli_business_request();
	if ( ! is_array( $page ) || ! isset( $page['head'] ) || ! is_array( $page['head'] ) || null === $request ) {
		return;
	}
	$head        = $page['head'];
	$own         = is_string( $head['description'] ?? null ) && '' !== trim( $head['description'] );
	$description = $own ? trim( $head['description'] ) : afoideli_page_description( $request['key'], $request['lang'] );
	if ( ! $own && '' !== $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}
	if ( ! empty( $head['og'] ) ) {
		return;
	}
	$og    = array( 'og:type' => 'website' );
	$title = is_string( $head['title'] ?? null ) ? trim( $head['title'] ) : '';
	if ( '' !== $title ) {
		$og['og:title'] = $title;
	}
	if ( '' !== $description ) {
		$og['og:description'] = $description;
	}
	if ( is_string( $head['canonical'] ?? null ) && '' !== $head['canonical'] && function_exists( 'afoideli_head_value' ) ) {
		$og['og:url'] = afoideli_head_value( $head['canonical'] );
	}
	if ( ! isset( $og['og:title'] ) ) {
		return;
	}
	foreach ( $og as $property => $value ) {
		printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), esc_attr( $value ) );
	}
}
add_action( 'wp_head', 'afoideli_page_meta', 3 );
