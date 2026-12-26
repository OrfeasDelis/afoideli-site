<?php
/**
 * «Add to board» from a product page (D-160): the configuration a page has selected, as its address writes it
 * (D-126: `?cod=` on a tile product sheet and a tile collection's article, `?fin=` on a tap product, `?bas=`, `?cab=`,
 * `?tow=` on a sanitary product), read against the product's own record and placed on a board as the index's choices.
 *
 * - One finish of one product: the index's choice of that finish, with the picture the index holds for it. It is an
 *   exact configuration when the records prove one article: a printed code of that product and finish (the article the
 *   page names), or D-142's rule. Otherwise a visual reference, and the page says so before it is added.
 * - Several parts of one product (a basin and its cabinet): one layer per part, each the index's component choice. The
 *   parts are one exact configuration together only when every group of the product's finishes has a documented finish
 *   chosen (the selection the product page itself saves as one item); the combination's reference is then the page's
 *   own saved item, and each part stays a component of it. Any part missing: each part is a visual reference.
 * - A family whose page saves its own selections answers for them (D-164, the filter afoideli_moodboards_page_selection):
 *   a sanitary product's parts are its page's palettes, and whether a selection is whole is its enquiry's resolution.
 * - Never another product's or another finish's picture: a finish the index holds no picture for is not placed.
 *
 * Read by GET /wp-json/afd/v1/moodboards/selection; the same resolution answers a saved choice of the form
 * `p:<product>:<finish>[:<code>]` that the index does not store (inc/moodboards.php, afoideli_moodboards_lookup()).
 */

defined( 'ABSPATH' ) || exit;

/** Whether a product's page is published in a language. */
function afoideli_moodboards_product_published( string $pid, string $lang ): bool {
	global $wpdb;
	return (bool) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT 1 FROM {$wpdb->posts} p
			 JOIN {$wpdb->postmeta} u ON u.post_id = p.ID AND u.meta_key = '_afd_uid' AND u.meta_value = %s
			 JOIN {$wpdb->postmeta} l ON l.post_id = p.ID AND l.meta_key = '_afd_lang' AND l.meta_value = %s
			 WHERE p.post_type = 'afd_product' AND p.post_status = 'publish' LIMIT 1",
			$pid,
			$lang
		)
	);
}

/**
 * The index's stored choice that shows a product's finish (or a product offered in no finish): its own, else the one
 * that stands for several formats of the same finish. Bounded to the collection's choices.
 *
 * @return array|null The choice's public data.
 */
function afoideli_moodboards_stored_choice( int $build, string $lang, string $cid, string $pid, ?string $fid ): ?array {
	global $wpdb;
	$table = afoideli_moodboards_choices_table();
	$id    = null === $fid ? 'p:' . $pid : 'p:' . $pid . ':' . $fid;
	// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
	$data = $wpdb->get_var( $wpdb->prepare( "SELECT data FROM {$table} WHERE build = %d AND lang = %s AND uid = %s AND choice = %s", $build, $lang, $cid, $id ) );
	if ( null === $data && null !== $fid ) {
		$data = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT data FROM {$table} WHERE build = %d AND lang = %s AND uid = %s AND internal LIKE %s AND internal LIKE %s ORDER BY pos LIMIT 1",
				$build,
				$lang,
				$cid,
				'%"products":[%"' . $wpdb->esc_like( $pid ) . '"%',
				'%"finishes":[%"' . $wpdb->esc_like( $fid ) . '"%'
			)
		);
	}
	// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$choice = is_string( $data ) ? json_decode( $data, true ) : null;
	return is_array( $choice ) ? $choice : null;
}

/** The index's choice of a collection's colour by itself; null when it holds none. */
function afoideli_moodboards_colour_choice( int $build, string $lang, string $cid, string $colour ): ?array {
	global $wpdb;
	$table = afoideli_moodboards_choices_table();
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
	$choice = json_decode( (string) $wpdb->get_var( $wpdb->prepare( "SELECT data FROM {$table} WHERE build = %d AND lang = %s AND uid = %s AND choice = %s", $build, $lang, $cid, 'c:' . $colour ) ), true );
	return is_array( $choice ) ? $choice : null;
}

/** An entry's card fields a layer keeps, or null when the collection has no entry in this build. */
function afoideli_moodboards_entry_of( int $build, string $lang, string $cid ): ?array {
	global $wpdb;
	$table = afoideli_moodboards_table();
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
	$card = json_decode( (string) $wpdb->get_var( $wpdb->prepare( "SELECT card FROM {$table} WHERE build = %d AND lang = %s AND uid = %s", $build, $lang, $cid ) ), true );
	return is_array( $card ) ? array(
		'id'        => (string) $card['id'],
		'name'      => (string) $card['name'],
		'brandName' => (string) $card['brandName'],
		'href'      => (string) $card['href'],
	) : null;
}

/**
 * One product's finish as a board's choice, from its record and the index's picture of it; null when the product, the
 * finish, the code or the picture is not there.
 *
 * @param string      $lang "el" or "en".
 * @param string      $pid  The product's id.
 * @param string|null $fid  A finish id of it; null for a product offered in no finish.
 * @param string|null $code An article code printed for that product and finish, or null.
 * @return array{entry: array, choice: array, groups: int, group: mixed}|null
 */
function afoideli_moodboards_resolve( string $lang, string $pid, ?string $fid, ?string $code = null ): ?array {
	$build   = afoideli_moodboards_build( $lang );
	$product = $build > 0 ? afoideli_record( 'product', $pid ) : null;
	if ( null === $product || ! is_string( $product['collection'] ?? null ) || ! afoideli_moodboards_product_published( $pid, $lang ) ) {
		return null;
	}
	$cid   = $product['collection'];
	$entry = afoideli_moodboards_entry_of( $build, $lang, $cid );
	if ( null === $entry ) {
		return null;
	}
	$finishes = afoideli_moodboards_finishes( $product );
	$groups   = array();
	$finish   = null;
	foreach ( $finishes as $one ) {
		$groups[ (string) json_encode( $one['group'] ?? null, JSON_UNESCAPED_UNICODE ) ] = true;
		if ( $one['id'] === $fid ) {
			$finish = $one;
		}
	}
	if ( ( null === $fid ) !== ( array() === $finishes ) || ( null !== $fid && null === $finish ) ) {
		return null;
	}
	$stored = afoideli_moodboards_stored_choice( $build, $lang, $cid, $pid, $fid );
	if ( null === $stored ) {
		return null;
	}
	$category = is_string( $product['category'] ?? null ) && '' !== $product['category'] ? $product['category'] : '';
	if ( '' === $category ) {
		$collection = afoideli_record( 'collection', $cid );
		$category   = is_string( $collection['category'] ?? null ) ? $collection['category'] : '';
	}
	$surface = in_array( $category, AFOIDELI_MOODBOARDS_SURFACES, true );
	$choice  = $stored;
	$model   = afoideli_public_product_name( array( 'name' => $product['name'] ?? $pid ) + $product, null, $lang );
	if ( null !== $code ) {
		// The article the page names: a code printed for this product and this finish.
		$printed = false;
		foreach ( (array) ( $product['formats'] ?? array() ) as $row ) {
			if ( null !== $fid && ( $row['codes'][ $fid ] ?? null ) === $code ) {
				$printed = true;
			}
		}
		if ( ! $printed || count( $groups ) > 1 ) {
			return null;
		}
		$choice['id']    = 'p:' . $pid . ':' . $fid . ':' . $code;
		$choice['exact'] = true;
		$choice['ref']   = afoideli_moodboards_ref( $product, $fid, $code, $lang );
	} else {
		$choice['id'] = null === $fid ? 'p:' . $pid : 'p:' . $pid . ':' . $fid;
		// A family whose page saves its own selections answers for them (D-164): the finish alone, as its page would write it.
		$page = null === $fid ? null : afoideli_moodboards_page_selection( $product, array( array( null, $fid ) ), $lang );
		if ( false === $page ) {
			return null;
		}
		if ( is_array( $page ) ) {
			$choice['exact'] = ! $page['partial'] && 1 === $page['palettes'];
			$choice['ref']   = $choice['exact'] ? afoideli_moodboards_page_ref( $product, $page, $lang, $fid ) : null;
		} else {
			$config          = null === $finish ? afoideli_moodboards_configuration( $product, array( 'id' => '' ), 1 ) : afoideli_moodboards_configuration( $product, $finish, count( $groups ) );
			$choice['exact'] = null !== $config;
			$choice['ref']   = null !== $config ? afoideli_moodboards_ref( $product, $fid, (string) $config, $lang ) : null;
		}
	}
	// What a visitor reads, as the index writes it (D-160): no size and no article code.
	$shown = afoideli_moodboards_clean( $model );
	if ( '' === $shown ) {
		$shown = afoideli_moodboards_clean( afoideli_moodboards_text( $product['type'] ?? '', $lang ) );
	}
	$choice['model']     = $surface || '' === $shown ? null : $shown;
	$component           = null !== $finish && isset( $finish['group'] ) ? afoideli_moodboards_clean( afoideli_moodboards_text( $finish['group'], $lang ) ) : '';
	$choice['component'] = '' === $component ? null : $component;
	if ( null !== $finish ) {
		$label           = afoideli_moodboards_clean( afoideli_moodboards_text( $finish['name'] ?? '', $lang ) );
		$choice['label'] = '' !== $label ? $label : (string) ( $stored['label'] ?? '' );
	}
	return array(
		'entry'  => $entry,
		'choice' => $choice,
		'groups' => count( $groups ),
		'group'  => null !== $finish ? ( $finish['group'] ?? null ) : null,
	);
}

/**
 * The selection a page's address names, resolved: the layers to place, whether they are one exact configuration, and
 * for parts the combination's reference.
 *
 * @param string $lang       "el" or "en".
 * @param string $product    A product's id (a product page), or "".
 * @param string $collection A collection's id (a tile collection's article), or "".
 * @param string $query      The page's query string, as its address writes it.
 * @return array{ready: bool, build: int, found: bool, exact: bool, complete: bool, parts: bool, entry: array|null, choices: array[], combo: array|null}
 */
function afoideli_moodboards_selection( string $lang, string $product, string $collection, string $query ): array {
	$out = array(
		'ready'    => afoideli_moodboards_build( $lang ) > 0,
		'build'    => afoideli_moodboards_build( $lang ),
		'found'    => false,
		'exact'    => false,
		'complete' => false,
		'parts'    => false,
		'entry'    => null,
		'choices'  => array(),
		'combo'    => null,
	);
	if ( ! $out['ready'] ) {
		return $out;
	}
	$params = array();
	foreach ( explode( '&', ltrim( $query, '?' ) ) as $pair ) {
		$kv = explode( '=', $pair, 2 );
		if ( 2 === count( $kv ) && preg_match( '/^[a-z]{1,8}$/', $kv[0] ) ) {
			$params[] = array( $kv[0], rawurldecode( str_replace( '+', ' ', $kv[1] ) ) );
		}
	}
	$value = static function ( string $key ) use ( $params ): ?string {
		foreach ( $params as $pair ) {
			if ( $key === $pair[0] ) {
				return mb_substr( $pair[1], 0, 120, 'UTF-8' );
			}
		}
		return null;
	};

	// A tile collection's article: one of the collection's own formats (its colour, surface and code), else the product of
	// the collection whose format prints the code.
	if ( '' === $product && '' !== $collection && null !== $value( 'cod' ) ) {
		$own = afoideli_moodboards_article( $lang, $collection, (string) $value( 'cod' ) );
		if ( null !== $own ) {
			return array_merge( $out, array( 'found' => true, 'exact' => true, 'complete' => true, 'entry' => $own['entry'], 'choices' => array( $own['choice'] ) ) );
		}
		$product = (string) afoideli_moodboards_product_of_code( $collection, (string) $value( 'cod' ) );
	}
	// A collection's colour by itself, where the maker prints no article for it (D-226): the sample the index holds, a visual reference.
	if ( '' === $product && '' !== $collection && null === $value( 'cod' ) && null !== $value( 'col' ) ) {
		$entry = afoideli_moodboards_entry_of( $out['build'], $lang, $collection );
		$held  = null === $entry ? null : afoideli_moodboards_colour_choice( $out['build'], $lang, $collection, (string) $value( 'col' ) );
		return null === $held ? $out : array_merge( $out, array( 'found' => true, 'entry' => $entry, 'choices' => array( $held ) ) );
	}
	if ( '' === $product ) {
		return $out;
	}
	$record = afoideli_record( 'product', $product );
	if ( null === $record ) {
		return $out;
	}
	$code = $value( 'cod' );
	if ( null === $code ) {
		$page = afoideli_moodboards_page_selection( $record, array_map( static fn( $pair ) => array( $pair[0], mb_substr( $pair[1], 0, 120, 'UTF-8' ) ), $params ), $lang );
		if ( false === $page ) {
			return $out;
		}
		if ( is_array( $page ) ) {
			return afoideli_moodboards_page_answer( $out, $lang, $record, $page );
		}
	}
	if ( null !== $code ) {
		foreach ( afoideli_moodboards_finishes( $record ) as $finish ) {
			foreach ( (array) ( $record['formats'] ?? array() ) as $row ) {
				if ( ( $row['codes'][ $finish['id'] ] ?? null ) === $code ) {
					$one = afoideli_moodboards_resolve( $lang, $product, $finish['id'], $code );
					if ( null !== $one ) {
						return array_merge( $out, array( 'found' => true, 'exact' => true, 'complete' => true, 'entry' => $one['entry'], 'choices' => array( $one['choice'] ) ) );
					}
				}
			}
		}
		return $out;
	}
	if ( null !== $value( 'fin' ) ) {
		$one = afoideli_moodboards_resolve( $lang, $product, (string) $value( 'fin' ) );
		if ( null === $one ) {
			return $out;
		}
		return array_merge( $out, array( 'found' => true, 'exact' => $one['choice']['exact'], 'complete' => $one['choice']['exact'], 'entry' => $one['entry'], 'choices' => array( $one['choice'] ) ) );
	}

	// Parts: every other key names a finish of one part, in the order the page writes them.
	$parts  = array();
	$picked = array();
	$groups = 0;
	foreach ( $params as $pair ) {
		if ( in_array( $pair[0], array( 'sel', 'fin', 'cod' ), true ) ) {
			continue;
		}
		$one = afoideli_moodboards_resolve( $lang, $product, $pair[1] );
		if ( null === $one ) {
			return $out;
		}
		$groups                                                             = $one['groups'];
		$parts[ (string) json_encode( $one['group'], JSON_UNESCAPED_UNICODE ) ] = $one;
		$picked[]                                                           = $pair;
	}
	if ( array() === $parts ) {
		// No selection: the product itself, when it is offered in no finish.
		$one = afoideli_moodboards_resolve( $lang, $product, null );
		return null === $one ? $out : array_merge( $out, array( 'found' => true, 'exact' => $one['choice']['exact'], 'complete' => $one['choice']['exact'], 'entry' => $one['entry'], 'choices' => array( $one['choice'] ) ) );
	}
	$one      = reset( $parts );
	$complete = count( $parts ) === $groups && count( $picked ) === $groups && $groups > 1;
	$choices  = array();
	foreach ( $parts as $part ) {
		$choice          = $part['choice'];
		$choice['exact'] = false;
		$choice['ref']   = null;
		$choices[]       = $choice;
	}
	$combo = null;
	if ( $complete ) {
		$prefix = 'en' === $lang ? '/en' : '';
		$combo  = array(
			'product' => $product,
			'finish'  => null,
			'code'    => null,
			'href'    => $prefix . '/products/' . (string) ( $record['slug'] ?? $product ) . '?' . implode( '&', array_map( static fn( $pair ) => $pair[0] . '=' . rawurlencode( $pair[1] ), $picked ) ),
			'save'    => $product . '-' . implode( '-', array_map( static fn( $pair ) => $pair[1], $picked ) ),
			'name'    => afoideli_public_product_name( array( 'name' => $record['name'] ?? $product ) + $record, null, $lang ),
		);
	}
	return array_merge(
		$out,
		array(
			'found'    => true,
			'exact'    => $complete,
			'complete' => $complete,
			'parts'    => count( $choices ) > 1 || $groups > 1,
			'entry'    => $one['entry'],
			'choices'  => $choices,
			'combo'    => $combo,
		)
	);
}

/**
 * What a product's own page decides about a selection, where its family answers (D-164): one exact product, or some of
 * its parts. The sanitary family answers with its enquiry's resolution of the address (the theme's inc/moodboards.php),
 * so that the board's verdict is the page's: alternative finishes of one part are one part.
 *
 * @param array  $record The product's record.
 * @param array  $pairs  [key, value] as the address writes them; a null key is the finish's own part.
 * @param string $lang   "el" or "en".
 * @return array|false|null The family's answer; false for a selection its page cannot make; null when no family answers.
 */
function afoideli_moodboards_page_selection( array $record, array $pairs, string $lang ) {
	/**
	 * Filters a product page's verdict on a selection.
	 *
	 * @param array|false|null $verdict Null until a family answers.
	 * @param array            $record  The product's record.
	 * @param array            $pairs   The selection.
	 * @param string           $lang    The language.
	 */
	$page = apply_filters( 'afoideli_moodboards_page_selection', null, $record, $pairs, $lang );
	if ( false === $page || null === $page ) {
		return $page;
	}
	return is_array( $page ) && is_array( $page['picked'] ?? null ) && array() !== $page['picked'] && is_string( $page['query'] ?? null ) && is_string( $page['save'] ?? null ) ? $page : false;
}

/** The reference a page's own saved selection gives: its address and its saved item's id. */
function afoideli_moodboards_page_ref( array $record, array $page, string $lang, ?string $finish = null ): array {
	$pid = (string) $record['id'];
	return array(
		'product' => $pid,
		'finish'  => $finish,
		'code'    => null,
		'href'    => ( 'en' === $lang ? '/en' : '' ) . '/products/' . (string) ( $record['slug'] ?? $pid ) . '?' . $page['query'],
		'save'    => $page['save'],
		'name'    => afoideli_public_product_name( array( 'name' => $record['name'] ?? $pid ) + $record, null, $lang ),
	);
}

/**
 * The selection route's answer from a page's verdict: one layer per part chosen, each the index's choice of its finish.
 * A whole selection of one part is one exact product; of several parts, components of one, with the page's saved item
 * as their reference; anything less, visual references.
 */
function afoideli_moodboards_page_answer( array $out, string $lang, array $record, array $page ): array {
	$pid     = (string) $record['id'];
	$whole   = ! $page['partial'];
	$choices = array();
	$entry   = null;
	foreach ( $page['picked'] as $fid ) {
		$one = afoideli_moodboards_resolve( $lang, $pid, (string) $fid );
		if ( null === $one ) {
			return $out;
		}
		$entry  = $one['entry'];
		$choice = $one['choice'];
		if ( $page['palettes'] > 1 ) {
			$choice['exact'] = false;
			$choice['ref']   = null;
		}
		$choices[] = $choice;
	}
	$parts = $page['palettes'] > 1;
	return array_merge(
		$out,
		array(
			'found'    => true,
			'exact'    => $parts ? $whole : $choices[0]['exact'],
			'complete' => $whole,
			'parts'    => $parts,
			'entry'    => $entry,
			'choices'  => $choices,
			'combo'    => $parts && $whole ? afoideli_moodboards_page_ref( $record, $page, $lang ) : null,
		)
	);
}

/**
 * A collection's preview on its maker's page placed on a board (D-165): the entry's default choice (D-166), for a
 * tile collection the first the index orders for it (its field tile, its edge-to-edge sample), for every other
 * collection its labelled collection photograph (a visual reference), else, without one, its first choice. Exact or a visual reference as
 * the index holds it, the verdict the Moodboards page shows for the same choice. Two queries: the card, the choice.
 *
 * @param string $lang       "el" or "en".
 * @param string $collection A collection's id.
 * @return array The selection route's answer.
 */
function afoideli_moodboards_preview( string $lang, string $collection ): array {
	global $wpdb;
	$build = afoideli_moodboards_build( $lang );
	$out   = array(
		'ready'    => $build > 0,
		'build'    => $build,
		'found'    => false,
		'exact'    => false,
		'complete' => false,
		'parts'    => false,
		'entry'    => null,
		'choices'  => array(),
		'combo'    => null,
	);
	if ( $build <= 0 || '' === $collection ) {
		return $out;
	}
	$entries = afoideli_moodboards_table();
	$choices = afoideli_moodboards_choices_table();
	// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table names are the site's own.
	$card = json_decode( (string) $wpdb->get_var( $wpdb->prepare( "SELECT card FROM {$entries} WHERE build = %d AND lang = %s AND uid = %s", $build, $lang, $collection ) ), true );
	if ( ! is_array( $card ) ) {
		return $out;
	}
	// The entry's default (D-166): its collection photograph, or the choice the build named (a tile collection's field
	// tile); a card built before the default was named falls back to the first choice, then the photograph.
	$default = $card['default'] ?? false;
	$choice  = null;
	if ( 'cover' !== $default ) {
		$data   = is_string( $default )
			? $wpdb->get_var( $wpdb->prepare( "SELECT data FROM {$choices} WHERE build = %d AND lang = %s AND uid = %s AND choice = %s", $build, $lang, $collection, $default ) )
			: $wpdb->get_var( $wpdb->prepare( "SELECT data FROM {$choices} WHERE build = %d AND lang = %s AND uid = %s ORDER BY pos LIMIT 1", $build, $lang, $collection ) );
		$choice = is_string( $data ) ? json_decode( $data, true ) : null;
	}
	// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	if ( ! is_array( $choice ) ) {
		$choice = afoideli_moodboards_cover_choice( $card );
	}
	if ( ! is_array( $choice ) ) {
		return $out;
	}
	return array_merge(
		$out,
		array(
			'found'    => true,
			'exact'    => true === ( $choice['exact'] ?? null ),
			'complete' => true === ( $choice['exact'] ?? null ),
			'entry'    => array(
				'id'        => (string) $card['id'],
				'name'      => (string) $card['name'],
				'brandName' => (string) $card['brandName'],
				'href'      => (string) $card['href'],
			),
			'choices'  => array( $choice ),
		)
	);
}

/** The product of a collection whose format prints a code, or null. Bounded: a handful of candidate records. */
function afoideli_moodboards_product_of_code( string $collection, string $code ): ?string {
	global $wpdb;
	$table = afoideli_records_table();
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
	$rows = (array) $wpdb->get_results( $wpdb->prepare( "SELECT uid, json FROM {$table} WHERE type = 'product' AND status <> 'retired' AND json LIKE %s AND json LIKE %s LIMIT 20", '%"collection": "' . $wpdb->esc_like( $collection ) . '"%', '%"' . $wpdb->esc_like( $code ) . '"%' ) );
	if ( array() === $rows ) {
		$rows = (array) $wpdb->get_results( $wpdb->prepare( "SELECT uid, json FROM {$table} WHERE type = 'product' AND status <> 'retired' AND json LIKE %s AND json LIKE %s LIMIT 20", '%"collection":"' . $wpdb->esc_like( $collection ) . '"%', '%"' . $wpdb->esc_like( $code ) . '"%' ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}
	foreach ( $rows as $row ) {
		$record = json_decode( (string) $row->json, true );
		if ( ! is_array( $record ) || ( $record['collection'] ?? null ) !== $collection ) {
			continue;
		}
		foreach ( (array) ( $record['formats'] ?? array() ) as $format ) {
			if ( in_array( $code, array_values( (array) ( $format['codes'] ?? array() ) ), true ) ) {
				return (string) $row->uid;
			}
		}
	}
	return null;
}

/**
 * A tile collection's own article (its formats, by surface, print a code per colour), as a board's exact choice: the
 * collection's sample of that colour, and the article as the collection's page saves it (`<collection>-<code>`,
 * `/collections/<slug>?col=…&sur=…&cod=…`, D-126). Null when the collection prints no such code or the index holds no
 * picture of that colour.
 *
 * @param string $lang       "el" or "en".
 * @param string $collection The collection's id.
 * @param string $code       The article's code.
 * @return array{entry: array, choice: array}|null
 */
function afoideli_moodboards_article( string $lang, string $collection, string $code ): ?array {
	global $wpdb;
	$build  = afoideli_moodboards_build( $lang );
	$record = $build > 0 ? afoideli_record( 'collection', $collection ) : null;
	$entry  = null !== $record ? afoideli_moodboards_entry_of( $build, $lang, $collection ) : null;
	if ( null === $entry ) {
		return null;
	}
	foreach ( (array) ( $record['formats'] ?? array() ) as $surface => $rows ) {
		foreach ( (array) $rows as $row ) {
			foreach ( (array) ( $row['codes'] ?? array() ) as $colour => $printed ) {
				if ( $printed !== $code ) {
					continue;
				}
				$table = afoideli_moodboards_choices_table();
				// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
				$data = $wpdb->get_var( $wpdb->prepare( "SELECT data FROM {$table} WHERE build = %d AND lang = %s AND uid = %s AND choice = %s", $build, $lang, $collection, 'c:' . $colour ) );
				if ( null === $data ) {
					$data = $wpdb->get_var( $wpdb->prepare( "SELECT data FROM {$table} WHERE build = %d AND lang = %s AND uid = %s AND internal LIKE %s ORDER BY pos LIMIT 1", $build, $lang, $collection, '%"finishes":[%"' . $wpdb->esc_like( (string) $colour ) . '"%' ) );
				}
				// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$choice = is_string( $data ) ? json_decode( $data, true ) : null;
				if ( ! is_array( $choice ) ) {
					return null;
				}
				$query           = http_build_query( array( 'col' => (string) $colour, 'sur' => (string) $surface, 'cod' => $code ) );
				$choice['id']    = 'k:' . $colour . ':' . $surface . ':' . $code;
				$choice['exact'] = true;
				$choice['ref']   = array(
					'product' => null,
					'finish'  => (string) $colour,
					'code'    => $code,
					'href'    => ( 'en' === $lang ? '/en' : '' ) . '/collections/' . (string) ( $record['slug'] ?? $collection ) . '?' . $query,
					'save'    => $collection . '-' . $code,
					'name'    => (string) ( $record['name'] ?? $collection ) . ' ' . $code,
				);
				return array(
					'entry'  => $entry,
					'choice' => $choice,
				);
			}
		}
	}
	return null;
}
