<?php
/**
 * The builder of the listing tables (inc/listing.php), run by `wp afd import`, `wp afd retire` and
 * `wp afd listing build`. Loaded for WP-CLI only: no request writes these tables.
 *
 * A build of one family:
 *   1. reads the fingerprint of everything the family could read (the hash of every record of its types, which pages
 *      are published in which language, the mapping's version) and stops when the published build has the same one;
 *   2. asks the mapping to project every record of the family, in each language its page is published in, into a card,
 *      its search keys, its sub-categories and its rows of filter values;
 *   3. orders each page (the whole category and each sub-category) by the mapping's rule and works out the page's
 *      lists of choices;
 *   4. writes all of it under a new build number, beside the build in use;
 *   5. checks the new build (every projected record present once in its sequence, no position missing or twice);
 *   6. publishes it by one write of the option `afd_listing_state`, then deletes the older build's rows.
 * A failure before step 6 leaves the published build as it was, and the next run clears what the failed one wrote.
 */

defined( 'ABSPATH' ) || exit;

/** What the builder reads records and publication through. A test may give the builder another source. */
final class Afoideli_Listing_Source {

	/** @var array<string, array<string, array<string, true>>> type → lang → uid → true, for published pages. */
	private array $published = array();

	/** @var string[] */
	private array $langs;

	/**
	 * @param string[] $langs The languages the importer writes.
	 */
	public function __construct( array $langs ) {
		global $wpdb;
		$this->langs = $langs;
		$rows        = $wpdb->get_results(
			"SELECT p.post_type AS type, u.meta_value AS uid, l.meta_value AS lang
			 FROM {$wpdb->posts} p
			 JOIN {$wpdb->postmeta} u ON u.post_id = p.ID AND u.meta_key = '_afd_uid'
			 JOIN {$wpdb->postmeta} l ON l.post_id = p.ID AND l.meta_key = '_afd_lang'
			 WHERE p.post_status = 'publish' AND p.post_type IN ('afd_collection','afd_product','afd_showroom')"
		);
		foreach ( (array) $rows as $row ) {
			$this->published[ substr( (string) $row->type, 4 ) ][ (string) $row->lang ][ (string) $row->uid ] = true;
		}
	}

	/** @return string[] */
	public function langs(): array {
		return $this->langs;
	}

	/** Whether a record's page is published in a language. A brand has no page of its own kind here: always true. */
	public function published( string $type, string $uid, string $lang ): bool {
		return 'brand' === $type || isset( $this->published[ $type ][ $lang ][ $uid ] );
	}

	/**
	 * Every record of a type, decoded, one at a time: uid → record. Read in pieces by the primary key, so the memory
	 * used does not grow with the catalogue. Retired rows are passed over.
	 *
	 * @param string $type brand, collection, product or showroom.
	 * @return Generator<string, array>
	 */
	public function records( string $type ): Generator {
		global $wpdb;
		$table = afoideli_records_table();
		$last  = '';
		do {
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
			$rows = $wpdb->get_results( $wpdb->prepare( "SELECT uid, json FROM {$table} WHERE type = %s AND status <> 'retired' AND uid > %s ORDER BY uid LIMIT 250", $type, $last ) );
			foreach ( (array) $rows as $row ) {
				$last   = (string) $row->uid;
				$record = json_decode( (string) $row->json, true );
				if ( is_array( $record ) && ( $record['id'] ?? null ) === $last ) {
					yield $last => $record;
				}
			}
			$wpdb->flush();
		} while ( count( (array) $rows ) === 250 );
	}

	/** One record, or null. */
	public function record( string $type, string $uid ): ?array {
		return afoideli_record( $type, $uid );
	}

	/**
	 * The fingerprint of what a family could read: the hashes of the records of some types and where each is published.
	 *
	 * @param string[] $types Record types.
	 */
	public function fingerprint( array $types ): string {
		global $wpdb;
		$table = afoideli_records_table();
		$hash  = hash_init( 'sha256' );
		sort( $types );
		foreach ( $types as $type ) {
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
			$rows = $wpdb->get_results( $wpdb->prepare( "SELECT uid, sha256, status FROM {$table} WHERE type = %s ORDER BY uid", $type ) );
			foreach ( (array) $rows as $row ) {
				$where = '';
				foreach ( $this->langs as $lang ) {
					$where .= $this->published( $type, (string) $row->uid, $lang ) ? $lang : '-';
				}
				hash_update( $hash, $type . ':' . $row->uid . ':' . $row->sha256 . ':' . $row->status . ':' . $where . "\n" );
			}
		}
		return hash_final( $hash );
	}
}

/** Builds the listing tables of the registered families. */
final class Afoideli_Listing_Builder {

	/** @var Afoideli_Listing_Source */
	private $source;

	/** @var string[] What happened, a line for each family. */
	public array $log = array();

	/** @var string[] Families whose build was published in this run. */
	public array $published = array();

	/** @var string[] Families that could not be built: each keeps its last good build. */
	public array $failed = array();

	/**
	 * @param Afoideli_Listing_Source|null $source Where records come from; the site's own when null.
	 */
	public function __construct( $source = null ) {
		$this->source = $source ?? new Afoideli_Listing_Source( afoideli_import_languages() );
	}

	/**
	 * Builds every family, or one. Never throws: a family that fails is reported and keeps its last good build.
	 *
	 * @param string|null $only  A family, or null for all.
	 * @param bool        $force Build even when the fingerprint has not changed.
	 */
	public function run( ?string $only = null, bool $force = false ): void {
		if ( get_option( 'afd_listing_db_version' ) !== AFOIDELI_LISTING_DB_VERSION ) {
			afoideli_install_listing_tables();
		}
		foreach ( afoideli_listing_families() as $family => $definition ) {
			if ( null !== $only && $only !== $family ) {
				continue;
			}
			$problems = afoideli_listing_definition_problems( $definition );
			if ( array() !== $problems ) {
				$this->failed[] = $family;
				$this->log[]    = "{$family}: not built, its mapping is not valid: " . implode( '; ', $problems ) . '.';
				continue;
			}
			try {
				$this->build( $family, $definition, $force );
			} catch ( Throwable $error ) {
				$this->failed[] = $family;
				$this->log[]    = "{$family}: the build failed and the last published build stays in use: " . $error->getMessage();
			}
		}
		if ( array() !== $this->published ) {
			$asked       = afoideli_listing_purge( $this->published );
			$this->log[] = 'Caches asked to empty: ' . implode( ', ', $asked ) . '.';
		}
	}

	/**
	 * The fingerprint of a family's sources.
	 *
	 * @param array $definition The definition.
	 */
	public function fingerprint( array $definition ): string {
		$types   = array_values( array_unique( array_merge( array_values( $definition['kinds'] ), array( 'brand', 'collection' ), array_keys( $definition['reads'] ) ) ) );
		$stage   = function_exists( 'afoideli_import_stage' ) ? afoideli_import_stage() : '';
		$version = AFOIDELI_LISTING_ENGINE . ':' . AFOIDELI_LISTING_DB_VERSION . ':' . $definition['version'] . ':' . implode( ',', $this->source->langs() ) . ':' . $stage;
		return hash( 'sha256', $version . "\n" . $this->source->fingerprint( $types ) );
	}

	/**
	 * Builds one family.
	 *
	 * @param string $family     The family.
	 * @param array  $definition Its definition.
	 * @param bool   $force      Build even when nothing changed.
	 * @throws RuntimeException When the build cannot be written or does not pass its checks.
	 */
	private function build( string $family, array $definition, bool $force ): void {
		global $wpdb;
		$started     = microtime( true );
		$t           = afoideli_listing_tables();
		$state       = afoideli_listing_state();
		$fingerprint = $this->fingerprint( $definition );
		$current     = is_array( $state[ $family ] ?? null ) ? $state[ $family ] : array();
		if ( ! $force && ( $current['fingerprint'] ?? '' ) === $fingerprint && afoideli_listing_build( $family, $this->source->langs()[0] ?? 'el' ) > 0 ) {
			$this->log[] = "{$family}: unchanged, build {$current['build']} kept.";
			return;
		}

		$build = (int) get_option( 'afd_listing_build_seq', 0 ) + 1;
		update_option( 'afd_listing_build_seq', $build, false );
		// What an earlier run left unpublished.
		$this->clear( $family, (int) ( $current['build'] ?? 0 ), $build );

		$langs   = $this->source->langs();
		$facets  = (array) ( $definition['facets'] ?? array() );
		$context = isset( $definition['prepare'] ) ? (array) call_user_func( $definition['prepare'], $this->source, $family ) : array();

		// Per language: the members of each page with what their order needs, and what each card holds of each choice.
		$members = array();
		$held    = array();
		$sampled = array();
		$keys    = array();
		$paired  = array();
		$grouped = array();
		$items   = array();
		$count   = 0;
		$review  = array();
		$flush   = function () use ( &$items, $t, $build, $family ) {
			$this->write_items( $t, $build, $family, $items );
			$items = array();
		};

		foreach ( $definition['kinds'] as $kind => $type ) {
			foreach ( $this->source->records( $type ) as $uid => $record ) {
				$translations = array();
				$note         = isset( $definition['review'] ) ? (string) call_user_func( $definition['review'], $kind, $record, $context ) : '';
				if ( '' !== $note ) {
					$review[] = $note;
				}
				foreach ( $langs as $lang ) {
					if ( ! $this->source->published( $type, $uid, $lang ) ) {
						continue;
					}
					$projected = call_user_func( $definition['project'], $kind, $record, $lang, $context );
					if ( null === $projected ) {
						continue;
					}
					$this->check_projection( $family, $kind, $uid, $projected, $facets );
					++$count;
					// Translated keys may differ (e.g. tap types). Match only values of the same
					// source field on the same record, never the positions of two sorted lists.
					foreach ( $projected['translations'] ?? array() as $facet => $tokens ) {
						foreach ( $tokens as $token => $local ) {
							$other = $translations[ $facet ][ $token ] ?? null;
							if ( null !== $other ) {
								$paired[ $lang ][ $facet ][ $local ][ $other ] = true;
								$paired[ 'el' === $lang ? 'en' : 'el' ][ $facet ][ $other ][ $local ] = true;
							}
							$translations[ $facet ][ $token ] = $local;
						}
					}
					$item_rows = array();
					foreach ( array_values( (array) $projected['rows'] ) as $row_no => $row ) {
						foreach ( $row as $facet => $values ) {
							foreach ( $values as $value ) {
								list( $key, $text ) = $value;
								$sample             = isset( $value[2] ) && is_string( $value[2] ) ? $value[2] : '';
								$choice             = afoideli_listing_choice_id( $family, $lang, $facet, (string) $key );
								$item_rows[]        = array( $row_no, (int) $facets[ $facet ]['id'], $choice, $sample );
								$keys[ $lang ][ $facet ][ $choice ] = (string) $key;
								// The name of the group a choice is listed under (a group in `group` order): the first given.
								if ( isset( $value[3] ) && ! isset( $grouped[ $lang ][ $facet ][ $choice ] ) ) {
									$grouped[ $lang ][ $facet ][ $choice ] = trim( (string) $value[3] );
								}
								$slot               = &$held[ $lang ][ $kind ][ $uid ][ $facet ][ $choice ];
								$slot               = ( $slot ?? 0 ) + 1;
								unset( $slot );
								// Which words a card used for a choice, to show each choice in its most frequent words.
								$held[ $lang ][ $kind ][ $uid ]['#'][ $facet ][ $choice ][ (string) $text ] = ( $held[ $lang ][ $kind ][ $uid ]['#'][ $facet ][ $choice ][ (string) $text ] ?? 0 ) + 1;
								if ( ! isset( $sampled[ $lang ][ $kind ][ $uid ][ $facet ][ $choice ] ) ) {
									$sampled[ $lang ][ $kind ][ $uid ][ $facet ][ $choice ] = array();
								}
								$sampled[ $lang ][ $kind ][ $uid ][ $facet ][ $choice ][ $sample ] = true;
							}
						}
					}
					$subs = array_values( array_unique( array_merge( array( '' ), array_map( 'strval', (array) ( $projected['subs'] ?? array() ) ) ) ) );
					foreach ( $subs as $sub ) {
						$members[ $lang ][ $sub ][ $kind ][ $uid ] = $projected['sort'] ?? array();
					}
					$items[] = array(
						'lang'   => $lang,
						'kind'   => $kind,
						'uid'    => $uid,
						'set'    => (string) ( $projected['set'] ?? '' ),
						'search' => implode( "\n", array_filter( array_map( 'strval', (array) ( $projected['search'] ?? array() ) ), 'strlen' ) ),
						'card'   => (string) wp_json_encode( $projected['card'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ),
						'rows'   => $item_rows,
					);
					if ( count( $items ) >= 200 ) {
						$flush();
					}
				}
			}
		}
		$flush();

		/**
		 * A test may make a build fail here, after its rows are written and before it is published.
		 *
		 * @param string $family The family.
		 */
		do_action( 'afoideli_listing_before_publish', $family );

		// The ids the items were given.
		$ids = array();
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
		foreach ( (array) $wpdb->get_results( $wpdb->prepare( "SELECT id, lang, kind, uid FROM {$t['items']} WHERE build = %d AND family = %s", $build, $family ) ) as $row ) {
			$ids[ $row->lang ][ $row->kind ][ $row->uid ] = (int) $row->id;
		}

		$totals = array();
		foreach ( $langs as $lang ) {
			foreach ( (array) ( $members[ $lang ] ?? array() ) as $sub => $by_kind ) {
				$sub = (string) $sub;
				if ( '' !== $sub && ( ! preg_match( '/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $sub ) || in_array( $sub, AFOIDELI_LISTING_RESERVED, true ) ) ) {
					throw new RuntimeException( "the sub-category \"{$sub}\" cannot have a page: its name is not a slug, or is one of " . implode( ', ', AFOIDELI_LISTING_RESERVED ) . ', which are parts of a page\'s addresses' );
				}
				foreach ( array_keys( $definition['kinds'] ) as $kind ) {
					$by_kind[ $kind ] = $by_kind[ $kind ] ?? array();
				}
				$order = (array) call_user_func( $definition['rank'], $by_kind, $lang, $context, $sub );
				$kinds = array();
				$scope = array();
				foreach ( array_keys( $definition['kinds'] ) as $kind ) {
					$list = array_values( array_map( 'strval', (array) ( $order[ $kind ] ?? array() ) ) );
					if ( count( $list ) !== count( $by_kind[ $kind ] ) || array() !== array_diff( array_map( 'strval', array_keys( $by_kind[ $kind ] ) ), $list ) || count( array_unique( $list ) ) !== count( $list ) ) {
						throw new RuntimeException( "the order of {$kind} on \"{$sub}\" ({$lang}) does not hold each of its records once" );
					}
					$kinds[ $kind ] = count( $list );
					foreach ( $list as $pos => $uid ) {
						if ( ! isset( $ids[ $lang ][ $kind ][ $uid ] ) ) {
							throw new RuntimeException( "{$kind} {$uid} ({$lang}) was projected and not written" );
						}
						$scope[] = array( $kind, $pos, $ids[ $lang ][ $kind ][ $uid ] );
					}
				}

				// The page's lists of choices.
				$choices = array();
				$offered = array();
				foreach ( $facets as $facet => $settings ) {
					$entries = array();
					// A group in `first` mode names a choice and gives its sample as the first card in the page's order
					// that holds it: its cards are read in that order.
					$first = ! empty( $settings['first'] );
					foreach ( array_keys( $definition['kinds'] ) as $kind ) {
						$walk = $first ? array_values( array_map( 'strval', (array) ( $order[ $kind ] ?? array() ) ) ) : array_keys( $by_kind[ $kind ] );
						foreach ( $walk as $uid ) {
							foreach ( (array) ( $held[ $lang ][ $kind ][ $uid ][ $facet ] ?? array() ) as $choice => $times ) {
								if ( ! isset( $entries[ $choice ] ) ) {
									$entries[ $choice ] = array(
										'words'   => array(),
										'kinds'   => array(),
										'samples' => array(),
										'n'       => 0,
									);
								}
								if ( $first ) {
									if ( array() === $entries[ $choice ]['words'] ) {
										$entries[ $choice ]['words'][ (string) array_key_first( (array) ( $held[ $lang ][ $kind ][ $uid ]['#'][ $facet ][ $choice ] ?? array( '' => 1 ) ) ) ] = 1;
									}
									if ( '' === ( $entries[ $choice ]['first'] ?? '' ) ) {
										foreach ( array_keys( (array) ( $sampled[ $lang ][ $kind ][ $uid ][ $facet ][ $choice ] ?? array() ) ) as $sample ) {
											if ( '' !== (string) $sample ) {
												$entries[ $choice ]['first'] = (string) $sample;
												break;
											}
										}
									}
								} else {
									foreach ( (array) ( $held[ $lang ][ $kind ][ $uid ]['#'][ $facet ][ $choice ] ?? array() ) as $text => $used ) {
										$entries[ $choice ]['words'][ $text ] = ( $entries[ $choice ]['words'][ $text ] ?? 0 ) + $used;
									}
								}
								$entries[ $choice ]['kinds'][ $kind ] = ( $entries[ $choice ]['kinds'][ $kind ] ?? 0 ) + 1;
								$entries[ $choice ]['samples']       += (array) ( $sampled[ $lang ][ $kind ][ $uid ][ $facet ][ $choice ] ?? array() );
								++$entries[ $choice ]['n'];
							}
						}
					}
					$list = array();
					foreach ( $entries as $choice => $entry ) {
						arsort( $entry['words'] );
						$list[] = array(
							'choice' => (int) $choice,
							'key'    => (string) ( $keys[ $lang ][ $facet ][ $choice ] ?? '' ),
							'text'   => (string) array_key_first( $entry['words'] ),
							'group'  => (string) ( $grouped[ $lang ][ $facet ][ $choice ] ?? '' ),
							'count'  => isset( $settings['count_kind'] ) ? (int) ( $entry['kinds'][ $settings['count_kind'] ] ?? 0 ) : $entry['n'],
							'n'      => $entry['n'],
							'sample' => $first ? (string) ( $entry['first'] ?? '' ) : ( 1 === count( $entry['samples'] ) ? (string) array_key_first( $entry['samples'] ) : '' ),
						);
					}
					// A group in a given order names its values' keys in that order; a value it does not name comes after.
					$given = array();
					$named = isset( $settings['values_from'] ) && is_callable( $settings['values_from'] ) ? call_user_func( $settings['values_from'], $context, $lang, $sub ) : ( $settings['values'] ?? array() );
					foreach ( array_values( (array) $named ) as $at => $key ) {
						$given[ afoideli_listing_choice_id( $family, $lang, $facet, (string) $key ) ] = $at;
					}
					usort(
						$list,
						static function ( $a, $b ) use ( $settings, $lang, $given ) {
							$mode = $settings['order'] ?? 'text';
							if ( 'count' === $mode && $a['count'] !== $b['count'] ) {
								return $b['count'] <=> $a['count'];
							}
							if ( 'given' === $mode ) {
								$pa = $given[ $a['choice'] ] ?? PHP_INT_MAX;
								$pb = $given[ $b['choice'] ] ?? PHP_INT_MAX;
								if ( $pa !== $pb ) {
									return $pa <=> $pb;
								}
							}
							if ( 'group' === $mode ) {
								// By the group's name, then by the words in lower case.
								return afoideli_listing_compare( $a['group'], $b['group'], $lang )
									?: afoideli_listing_compare( mb_strtolower( $a['text'], 'UTF-8' ), mb_strtolower( $b['text'], 'UTF-8' ), $lang )
									?: strcmp( $a['key'], $b['key'] );
							}
							return afoideli_listing_compare( $a['text'], $b['text'], $lang ) ?: strcmp( $a['key'], $b['key'] );
						}
					);
					$offered[ $facet ] = count( $list ) >= (int) ( $settings['offer_min'] ?? 2 ) ? count( $list ) : 0;
					$category = 'category' === $definition['page_type'];
					// If every option keeps every candidate, the group can never narrow either grid.
					$eligible = array_sum( array_diff_key( $kinds, $definition['through'] ?? array() ) );
					if ( $category && $list && min( array_column( $list, 'n' ) ) >= $eligible && 'set' !== $facet ) {
						$offered[ $facet ] = 0;
					}
					foreach ( $list as $ord => $entry ) {
						// A group in `group` order, or one that says it is `grouped`, keeps each choice's group with its words.
						$label     = 'group' === ( $settings['order'] ?? 'text' ) || ! empty( $settings['grouped'] ) ? $entry['group'] . AFOIDELI_LISTING_GROUP_MARK . $entry['text'] : $entry['text'];
						$choices[] = array( (int) $settings['id'], $entry['choice'], $ord + 1, $entry['n'], $label, afoideli_listing_term( $definition, $entry['text'] ), $entry['sample'] );
						// Actual facet ids are 1..255. Reserve zero for the language index, keyed
						// by the same choice id. These rows retire atomically with the listing.
						if ( $category && $offered[ $facet ] && count( $langs ) > 1 ) {
							$other = 'el' === $lang ? 'en' : 'el';
							$key   = $entry['key'];
							$pair  = $paired[ $lang ][ $facet ][ $key ] ?? array();
							$names = $pair ? array_keys( $pair ) : ( $settings['translations'][ $lang ][ $key ] ?? array( $key ) );
							$ids_in_other = array();
							foreach ( $names as $name ) {
								$id = afoideli_listing_choice_id( $family, $other, $facet, (string) $name );
								if ( isset( $keys[ $other ][ $facet ][ $id ] ) ) {
									$ids_in_other[] = $id;
								}
							}
							$links = implode( ',', $ids_in_other );
							if ( '' !== $links && strlen( $links ) <= 191 ) {
								$choices[] = array( 0, $entry['choice'], (int) $settings['id'], 0, $links, '', '' );
							}
						}
					}
				}

				$wpdb->insert(
					$t['lists'],
					array(
						'build'  => $build,
						'family' => $family,
						'lang'   => $lang,
						'sub'    => $sub,
						'totals' => (string) wp_json_encode(
							array(
								'kinds'  => $kinds,
								'facets' => $offered,
							)
						),
					)
				);
				$list_id = (int) $wpdb->insert_id;
				if ( $list_id < 1 ) {
					throw new RuntimeException( 'a page could not be written: ' . $wpdb->last_error );
				}
				$this->insert_many( $t['scope'], array( 'list_id', 'kind', 'pos', 'item_id' ), array( '%d', '%s', '%d', '%d' ), $scope, $list_id );
				$this->insert_many( $t['choices'], array( 'list_id', 'facet', 'choice', 'ord', 'n', 'label', 'tkey', 'sample' ), array( '%d', '%d', '%d', '%d', '%d', '%s', '%s', '%s' ), $choices, $list_id );
				$totals[ $lang ][ $sub ] = $kinds;
			}
		}

		$this->verify_build( $family, $definition, $build, $count );

		// The publication: one write. A page reads the new build from its next request on.
		$state            = afoideli_listing_state();
		$state[ $family ] = array(
			'build'       => $build,
			'version'     => (int) $definition['version'],
			'engine'      => AFOIDELI_LISTING_ENGINE,
			'db'          => AFOIDELI_LISTING_DB_VERSION,
			'langs'       => $langs,
			'fingerprint' => $fingerprint,
			'built_at'    => gmdate( 'c' ),
			'cards'       => $count,
			'totals'      => $totals,
		);
		update_option( 'afd_listing_state', $state, true );
		wp_cache_delete( 'afd_listing_state', 'options' );
		$this->clear( $family, $build, PHP_INT_MAX, true );
		$this->published[] = $family;
		if ( array() !== $review ) {
			$this->log[] = sprintf( '%s: for editorial review, %d in no group: %s.', $family, count( $review ), implode( ', ', array_slice( $review, 0, 40 ) ) );
		}
		$this->log[]       = sprintf( '%s: build %d published, %d cards in %s, in %.1f s.', $family, $build, $count, implode( ' and ', $langs ), microtime( true ) - $started );
	}

	/**
	 * Refuses a projection that the tables cannot hold or the family did not declare.
	 *
	 * @param string $family    The family.
	 * @param string $kind      The kind.
	 * @param string $uid       The record.
	 * @param mixed  $projected What the mapping returned.
	 * @param array  $facets    The family's groups.
	 * @throws RuntimeException When it is not valid.
	 */
	private function check_projection( string $family, string $kind, string $uid, $projected, array $facets ): void {
		if ( ! is_array( $projected ) || ! is_array( $projected['card'] ?? null ) || ! is_array( $projected['rows'] ?? null ) ) {
			throw new RuntimeException( "the mapping of {$family} returned no card or no rows for {$kind} {$uid}" );
		}
		foreach ( $projected['rows'] as $row ) {
			if ( ! is_array( $row ) ) {
				throw new RuntimeException( "a row of {$kind} {$uid} is not a map of group to values" );
			}
			foreach ( $row as $facet => $values ) {
				if ( ! isset( $facets[ $facet ] ) ) {
					throw new RuntimeException( "{$kind} {$uid} has a value for the group \"{$facet}\", which the mapping of {$family} does not declare" );
				}
				foreach ( (array) $values as $value ) {
					if ( ! is_array( $value ) || ! isset( $value[0], $value[1] ) || '' === (string) $value[0] || '' === trim( (string) $value[1] ) ) {
						throw new RuntimeException( "{$kind} {$uid} has an empty value in the group \"{$facet}\"" );
					}
				}
			}
		}
	}

	/**
	 * Writes some items and their rows.
	 *
	 * @param array  $t      The tables.
	 * @param int    $build  The build.
	 * @param string $family The family.
	 * @param array  $items  The items.
	 * @throws RuntimeException When a write fails.
	 */
	private function write_items( array $t, int $build, string $family, array $items ): void {
		global $wpdb;
		if ( array() === $items ) {
			return;
		}
		$values = array();
		$marks  = array();
		$keys   = array( $build, $family );
		foreach ( $items as $item ) {
			$marks[] = '(%d,%s,%s,%s,%s,%s,%s,%s)';
			array_push( $values, $build, $family, $item['lang'], $item['kind'], $item['uid'], $item['set'], $item['search'], $item['card'] );
			array_push( $keys, $item['lang'], $item['kind'], $item['uid'] );
		}
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared -- placeholders only.
		if ( false === $wpdb->query( $wpdb->prepare( "INSERT INTO {$t['items']} (build,family,lang,kind,uid,set_uid,search,card) VALUES " . implode( ',', $marks ), $values ) ) ) {
			throw new RuntimeException( 'cards could not be written: ' . $wpdb->last_error );
		}
		// A bulk insert reports the first id on MySQL and the last on Playground's SQLite.
		// Read just this batch by the record index, independent of id order or gaps.
		$in    = implode( ',', array_fill( 0, count( $items ), '(%s,%s,%s)' ) );
		$found = array();
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber -- own table and placeholders only.
		$batch = $wpdb->get_results( $wpdb->prepare( "SELECT id, lang, kind, uid FROM {$t['items']} WHERE build = %d AND family = %s AND (lang, kind, uid) IN ({$in})", $keys ) );
		if ( $wpdb->last_error ) {
			throw new RuntimeException( 'cards could not be read back: ' . $wpdb->last_error );
		}
		foreach ( $batch as $row ) {
			$found[ $row->lang . "\0" . $row->kind . "\0" . $row->uid ] = (int) $row->id;
		}
		$rows = array();
		foreach ( $items as $item ) {
			$id = $found[ $item['lang'] . "\0" . $item['kind'] . "\0" . $item['uid'] ] ?? 0;
			if ( $id < 1 ) {
				throw new RuntimeException( "the card of {$item['kind']} {$item['uid']} was not written" );
			}
			$seen = array();
			foreach ( $item['rows'] as $row ) {
				$key = $row[0] . ':' . $row[1] . ':' . $row[2];
				if ( isset( $seen[ $key ] ) ) {
					continue;
				}
				$seen[ $key ] = true;
				$rows[]       = array( $row[0], $row[1], $row[2], $row[3] );
				if ( count( $rows ) >= 500 ) {
					$this->insert_many( $t['rows'], array( 'item_id', 'row_no', 'facet', 'choice', 'sample' ), array( '%d', '%d', '%d', '%d', '%s' ), $rows, $id );
					$rows = array();
				}
			}
			if ( array() !== $rows ) {
				$this->insert_many( $t['rows'], array( 'item_id', 'row_no', 'facet', 'choice', 'sample' ), array( '%d', '%d', '%d', '%d', '%s' ), $rows, $id );
				$rows = array();
			}
		}
	}

	/**
	 * Inserts many rows that share their first column.
	 *
	 * @param string $table   The table.
	 * @param array  $columns Its columns, the shared one first.
	 * @param array  $formats Their placeholders.
	 * @param array  $rows    The rows, without the shared column.
	 * @param int    $first   The shared column's value.
	 * @throws RuntimeException When a write fails.
	 */
	private function insert_many( string $table, array $columns, array $formats, array $rows, int $first ): void {
		global $wpdb;
		$mark = '(' . implode( ',', $formats ) . ')';
		foreach ( array_chunk( $rows, 400 ) as $chunk ) {
			$values = array();
			foreach ( $chunk as $row ) {
				$values[] = $first;
				foreach ( $row as $value ) {
					$values[] = $value;
				}
			}
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared -- placeholders only.
			if ( false === $wpdb->query( $wpdb->prepare( "INSERT INTO {$table} (" . implode( ',', $columns ) . ') VALUES ' . implode( ',', array_fill( 0, count( $chunk ), $mark ) ), $values ) ) ) {
				throw new RuntimeException( "rows could not be written to {$table}: " . $wpdb->last_error );
			}
		}
	}

	/**
	 * Checks a build before it is published: every projected card is there once, every page's sequence of each kind
	 * runs from 0 with no position missing, and the whole category's sequences hold every card of their kind.
	 *
	 * @param string $family     The family.
	 * @param array  $definition Its definition.
	 * @param int    $build      The build.
	 * @param int    $count      How many cards were projected.
	 * @throws RuntimeException When a check fails.
	 */
	private function verify_build( string $family, array $definition, int $build, int $count ): void {
		global $wpdb;
		$t = afoideli_listing_tables();
		// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table names are the site's own.
		$written = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$t['items']} WHERE build = %d AND family = %s", $build, $family ) );
		if ( null === $written ) {
			throw new RuntimeException( 'cards could not be counted: ' . $wpdb->last_error );
		}
		// SQLite accepts DISTINCT over several columns in a SELECT, but not inside COUNT().
		$unique = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM (SELECT DISTINCT lang, kind, uid FROM {$t['items']} WHERE build = %d AND family = %s) AS distinct_cards", $build, $family ) );
		if ( null === $unique ) {
			throw new RuntimeException( 'distinct cards could not be counted: ' . $wpdb->last_error );
		}
		if ( (int) $written !== $count || (int) $unique !== $count ) {
			throw new RuntimeException( "{$count} cards were projected, {$written} written, {$unique} of them distinct" );
		}
		$gaps = $wpdb->get_results( $wpdb->prepare( "SELECT l.lang, l.sub, s.kind, COUNT(*) AS n, MIN(s.pos) AS lo, MAX(s.pos) AS hi, COUNT(DISTINCT s.item_id) AS d FROM {$t['lists']} l JOIN {$t['scope']} s ON s.list_id = l.id WHERE l.build = %d AND l.family = %s GROUP BY l.id, s.kind", $build, $family ) );
		foreach ( (array) $gaps as $row ) {
			if ( 0 !== (int) $row->lo || (int) $row->hi !== (int) $row->n - 1 || (int) $row->d !== (int) $row->n ) {
				throw new RuntimeException( "the sequence of {$row->kind} on \"{$row->sub}\" ({$row->lang}) has a gap or a card twice" );
			}
		}
		$root = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$t['lists']} l JOIN {$t['scope']} s ON s.list_id = l.id WHERE l.build = %d AND l.family = %s AND l.sub = ''", $build, $family ) );
		// phpcs:enable
		if ( $root !== $count ) {
			throw new RuntimeException( "the whole category's sequences hold {$root} cards of {$count}" );
		}
	}

	/**
	 * Deletes the rows of a family's builds other than one to keep: those above it (left by a run that failed) before a
	 * build, those below it (the build just replaced) after.
	 *
	 * @param string $family The family.
	 * @param int    $keep   The build to keep.
	 * @param int    $below  Builds from this number on are not touched (the one being written).
	 * @param bool   $older  Delete the builds below $keep rather than those above it.
	 */
	private function clear( string $family, int $keep, int $below, bool $older = false ): void {
		global $wpdb;
		$t     = afoideli_listing_tables();
		$where = $older ? 'build < %d' : 'build > %d AND build < %d';
		$args  = $older ? array( $family, $keep ) : array( $family, $keep, $below );
		// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber -- the table names are the site's own.
		$wpdb->query( $wpdb->prepare( "DELETE r FROM {$t['rows']} r JOIN {$t['items']} i ON i.id = r.item_id WHERE i.family = %s AND i.{$where}", $args ) );
		$wpdb->query( $wpdb->prepare( "DELETE s FROM {$t['scope']} s JOIN {$t['lists']} l ON l.id = s.list_id WHERE l.family = %s AND l.{$where}", $args ) );
		$wpdb->query( $wpdb->prepare( "DELETE c FROM {$t['choices']} c JOIN {$t['lists']} l ON l.id = c.list_id WHERE l.family = %s AND l.{$where}", $args ) );
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$t['items']} WHERE family = %s AND {$where}", $args ) );
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$t['lists']} WHERE family = %s AND {$where}", $args ) );
		// phpcs:enable
	}

	/**
	 * What `wp afd verify` asks: for each family, whether its published build is the one its sources call for.
	 *
	 * @return array<string, string> Family → "current", or the reason it is not.
	 */
	public function status(): array {
		$out   = array();
		$state = afoideli_listing_state();
		foreach ( afoideli_listing_families() as $family => $definition ) {
			$problems = afoideli_listing_definition_problems( $definition );
			if ( array() !== $problems ) {
				$out[ $family ] = 'its mapping is not valid: ' . implode( '; ', $problems );
				continue;
			}
			if ( ! is_array( $state[ $family ] ?? null ) ) {
				$out[ $family ] = 'never built';
				continue;
			}
			$out[ $family ] = ( $state[ $family ]['fingerprint'] ?? '' ) === $this->fingerprint( $definition ) && afoideli_listing_build( $family, $this->source->langs()[0] ?? 'el' ) > 0 ? 'current' : 'out of date: the records, the published pages or the mapping changed since build ' . (int) ( $state[ $family ]['build'] ?? 0 );
		}
		return $out;
	}
}
