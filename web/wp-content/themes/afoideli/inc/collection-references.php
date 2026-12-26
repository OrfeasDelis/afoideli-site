<?php
/**
 * The codes a maker prints only as references of a whole collection (D-233): `codes` of a collection's record, today Antonio
 * Lupi's Collage. They are no articles: none has a photograph, a size, a construction or a light of its own on file, so the
 * page lists them as printed, says so once, and keeps the maker's constructions beside them at the level of the collection.
 * `?cod=` marks one, found whole, whatever its capitals: «collage353» is never «COLLAGE353W».
 *
 * views/collection-references.php prints it, on the collection template (inc/tile-collection.php).
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/**
 * The references of a collection as its page shows them, or null where its record prints none.
 *
 * @param array  $record The collection.
 * @param string $lang   "el" or "en".
 * @param string $asked  The code the address names, or "".
 * @return array{title: string, codes: string[], chosen: string, shared: string, note: string, builds_title: string, builds: array}|null
 */
function afoideli_references( $record, $lang, $asked ) {
	$held  = is_array( $record['codes'] ?? null ) ? $record['codes'] : array();
	$codes = array_values( array_filter( array_column( array_filter( (array) ( $held['codes'] ?? array() ), 'is_array' ), 'code' ), static fn( $code ) => is_string( $code ) && '' !== $code ) );
	if ( array() === $codes ) {
		return null;
	}
	$fold   = static fn( $text ) => mb_strtolower( (string) preg_replace( '/\s+/u', '', (string) $text ), 'UTF-8' );
	$chosen = '' !== $asked ? array_search( $fold( $asked ), array_map( $fold, $codes ), true ) : false;
	$builds = array();
	foreach ( (array) ( $held['builds'] ?? array() ) as $build ) {
		$builds[] = array(
			'name'  => afoideli_family_text( $build['name'] ?? '', $lang ),
			'facts' => array_map( static fn( $fact ) => afoideli_family_nbsp( afoideli_family_text( $fact, $lang ) ), array_values( (array) ( $build['facts'] ?? array() ) ) ),
		);
	}
	$en = 'en' === $lang;
	return array(
		'title'        => sprintf( $en ? '%s codes' : 'Κωδικοί %s', (string) $record['name'] ),
		'codes'        => $codes,
		'chosen'       => false !== $chosen ? $codes[ $chosen ] : '',
		'shared'       => $en ? 'The photograph on this page shows the collection, not this code.' : 'Η φωτογραφία της σελίδας δείχνει τη συλλογή, όχι αυτόν τον κωδικό.',
		'note'         => afoideli_family_text( $held['note'] ?? '', $lang ),
		'builds_title' => $en ? 'Constructions of the collection' : 'Κατασκευές της συλλογής',
		'builds'       => $builds,
	);
}
