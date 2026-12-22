<?php
/**
 * The records table and the two functions templates read a record with.
 *
 * A record is stored whole, as the bytes of its file in Git, both languages inside: one row per record. It is kept out
 * of post meta on purpose: WordPress loads all of a post's meta whenever it reads any of it, and a collection's record
 * (17 KB at the median) would then ride along on every listing that only needs a card. What a listing needs is the
 * small `_afd_card` meta the importer writes beside it.
 */

defined( 'ABSPATH' ) || exit;

/** The table's name, with the site's prefix. */
function afoideli_records_table(): string {
	global $wpdb;
	return $wpdb->prefix . 'afd_records';
}

/** Creates or updates the table. Safe to run again: dbDelta changes only what differs. */
function afoideli_install_records_table() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table   = afoideli_records_table();
	$charset = $wpdb->get_charset_collate();
	dbDelta(
		"CREATE TABLE {$table} (
			type varchar(20) NOT NULL,
			uid varchar(64) NOT NULL,
			status varchar(12) NOT NULL DEFAULT '',
			sha256 char(64) NOT NULL,
			json longtext NOT NULL,
			imported_at datetime NOT NULL,
			PRIMARY KEY  (type,uid)
		) {$charset};"
	);
	update_option( 'afd_records_db_version', '1', false );
}

/** A record's row without its JSON: its status, its hash and when it was imported. Null when there is none. */
function afoideli_record_row( string $type, string $uid ) {
	global $wpdb;
	$table = afoideli_records_table();
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
	return $wpdb->get_row( $wpdb->prepare( "SELECT type, uid, status, sha256, imported_at FROM {$table} WHERE type = %s AND uid = %s", $type, $uid ) );
}

/** Writes a record's row: the JSON exactly as read from its file. */
function afoideli_save_record( string $type, string $uid, string $status, string $sha256, string $json ): bool {
	global $wpdb;
	$written = $wpdb->replace(
		afoideli_records_table(),
		array(
			'type'        => $type,
			'uid'         => $uid,
			'status'      => $status,
			'sha256'      => $sha256,
			'json'        => $json,
			'imported_at' => current_time( 'mysql', true ),
		),
		array( '%s', '%s', '%s', '%s', '%s', '%s' )
	);
	wp_cache_delete( "{$type}:{$uid}", 'afd_records' );
	return false !== $written;
}

/**
 * Reads several records at once, so that afoideli_record() then answers for each without a query of its own.
 *
 * @param string   $type brand, collection, product or showroom.
 * @param string[] $uids The records' ids.
 */
function afoideli_records_ready( string $type, array $uids ): void {
	$wanted = array();
	foreach ( array_unique( array_filter( $uids, 'is_string' ) ) as $uid ) {
		if ( '' !== $uid && ! is_array( wp_cache_get( "{$type}:{$uid}", 'afd_records' ) ) ) {
			$wanted[] = $uid;
		}
	}
	if ( count( $wanted ) < 2 ) {
		return;
	}
	global $wpdb;
	$table = afoideli_records_table();
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- the table name is the site's own; one placeholder for each id.
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT uid, json FROM {$table} WHERE type = %s AND uid IN (" . implode( ',', array_fill( 0, count( $wanted ), '%s' ) ) . ')', array_merge( array( $type ), $wanted ) ) );
	foreach ( (array) $rows as $row ) {
		$record = json_decode( (string) $row->json, true );
		if ( is_array( $record ) ) {
			wp_cache_set( "{$type}:{$row->uid}", $record, 'afd_records' );
		}
	}
}

/**
 * A record, decoded: the same shape as its file in content/, both languages inside. Null when there is none.
 *
 * @param string $type brand, collection, product or showroom.
 * @param string $uid  The record's id.
 */
function afoideli_record( string $type, string $uid ): ?array {
	$key    = "{$type}:{$uid}";
	$cached = wp_cache_get( $key, 'afd_records' );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	global $wpdb;
	$table = afoideli_records_table();
	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
	$json = $wpdb->get_var( $wpdb->prepare( "SELECT json FROM {$table} WHERE type = %s AND uid = %s", $type, $uid ) );
	if ( ! is_string( $json ) ) {
		return null;
	}
	$record = json_decode( $json, true );
	if ( ! is_array( $record ) ) {
		return null;
	}
	wp_cache_set( $key, $record, 'afd_records' );
	return $record;
}

/** The record behind a post of the catalogue: the current post's when none is given. */
function afoideli_record_for_post( $post = null ): ?array {
	$post = get_post( $post );
	if ( ! $post ) {
		return null;
	}
	$type = get_post_meta( $post->ID, '_afd_type', true );
	$uid  = get_post_meta( $post->ID, '_afd_uid', true );
	return ( is_string( $type ) && '' !== $type && is_string( $uid ) && '' !== $uid ) ? afoideli_record( $type, $uid ) : null;
}

/**
 * A value of a record in one language. Copy is stored as { el, en }; names, codes and values printed one way are
 * stored as a plain string, and come back unchanged.
 *
 * @param mixed       $value A record's value.
 * @param string|null $lang  el or en; the page's language when null.
 * @return mixed The value in that language, or the value itself when it is not a pair of languages.
 */
function afoideli_l10n( $value, ?string $lang = null ) {
	if ( is_array( $value ) && array_key_exists( 'el', $value ) && array_key_exists( 'en', $value ) && 2 === count( $value ) ) {
		$lang = $lang ?? afoideli_current_language();
		return $value[ $lang ] ?? $value['el'];
	}
	return $value;
}

/** The small card of a post: what a listing prints, decoded from the `_afd_card` meta. Empty when there is none. */
function afoideli_card( $post = null ): array {
	$post = get_post( $post );
	if ( ! $post ) {
		return array();
	}
	$card = json_decode( (string) get_post_meta( $post->ID, '_afd_card', true ), true );
	return is_array( $card ) ? $card : array();
}
