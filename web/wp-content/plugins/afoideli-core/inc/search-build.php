<?php
/**
 * The builder of the search table (inc/search.php, D-116), run by `wp afd import`, `wp afd retire` and
 * `wp afd search build`. Loaded for WP-CLI only: no request writes the table.
 *
 * A build, as a listing family's (inc/listing-build.php):
 *   1. reads the fingerprint of what the search holds (every record's hash, where each is published, the category
 *      names, the owner's synonyms, the engine's revision) and stops when the published build has the same one;
 *   2. projects every record into its entry in each language it is published in (inc/search/entries.php), in the order
 *      of the results;
 *   3. writes the entries under a new build number, beside the build in use;
 *   4. checks the new build: as many rows as entries, in each language;
 *   5. publishes it by one write of the option `afd_search_state`, then deletes the older rows.
 * A failure before step 5 leaves the published build as it was.
 */

defined( 'ABSPATH' ) || exit;

/** Builds the search table. */
final class Afoideli_Search_Builder {

	/** @var Afoideli_Listing_Source */
	private $source;

	/** @var string[] What happened. */
	public array $log = array();

	/** @var bool Whether this run published a build. */
	public bool $published = false;

	/** @var bool Whether the build failed (the last published build stays in use). */
	public bool $failed = false;

	/**
	 * @param Afoideli_Listing_Source|null $source Where records come from; the site's own when null.
	 */
	public function __construct( $source = null ) {
		$this->source = $source ?? new Afoideli_Listing_Source( afoideli_import_languages() );
	}

	/**
	 * Builds when anything the search holds changed, or always with $force. Never throws.
	 *
	 * @param bool $force Build even when nothing changed.
	 */
	public function run( bool $force = false ): void {
		try {
			$this->build( $force );
		} catch ( Throwable $error ) {
			$this->failed = true;
			$this->log[]  = 'the build failed and the last published build stays in use: ' . $error->getMessage();
		}
	}

	/** The owner's synonym groups of each language, as `wp afd import` stored them from content/site/synonyms.json. */
	public static function synonyms(): array {
		$site = get_option( 'afd_site', array() );
		$all  = is_array( $site ) && is_array( $site['synonyms'] ?? null ) ? $site['synonyms'] : array();
		$out  = array();
		foreach ( afoideli_languages() as $lang ) {
			$out[ $lang ] = afoideli_search_prepare_groups( is_array( $all[ $lang ] ?? null ) ? $all[ $lang ] : array() );
		}
		return $out;
	}

	/**
	 * The names of the categories and sub-categories, by id ("tiles", "tiles/stone") and language: the terms the import
	 * wrote from content/taxonomy/categories.json, in the tree's order.
	 *
	 * @return array<string, array<string, string>>
	 */
	public static function categories(): array {
		global $wpdb;
		$rows = $wpdb->get_results(
			"SELECT t.name, u.meta_value AS uid, l.meta_value AS lang, o.meta_value AS ord
			 FROM {$wpdb->terms} t
			 JOIN {$wpdb->term_taxonomy} x ON x.term_id = t.term_id AND x.taxonomy = 'afd_category'
			 JOIN {$wpdb->termmeta} u ON u.term_id = t.term_id AND u.meta_key = '_afd_uid'
			 JOIN {$wpdb->termmeta} l ON l.term_id = t.term_id AND l.meta_key = '_afd_lang'
			 LEFT JOIN {$wpdb->termmeta} o ON o.term_id = t.term_id AND o.meta_key = '_afd_order'
			 ORDER BY CAST(o.meta_value AS UNSIGNED), u.meta_value"
		);
		$labels = array();
		foreach ( (array) $rows as $row ) {
			$labels[ (string) $row->uid ][ (string) $row->lang ] = html_entity_decode( (string) $row->name, ENT_QUOTES, 'UTF-8' );
		}
		return $labels;
	}

	/** The fingerprint of everything an entry reads. */
	public function fingerprint(): string {
		$parts = array(
			AFOIDELI_SEARCH_ENGINE,
			AFOIDELI_SEARCH_DB_VERSION,
			implode( ',', $this->source->langs() ),
			wp_json_encode( self::synonyms() ),
			wp_json_encode( self::categories() ),
		);
		return hash( 'sha256', implode( "\n", $parts ) . "\n" . $this->source->fingerprint( array_keys( AFOIDELI_SEARCH_KINDS ) ) );
	}

	/**
	 * The names every entry reads of other records: brands, collections, the names and codes of each tile collection's decors, the categories.
	 *
	 * @return array
	 */
	private function context(): array {
		$langs   = $this->source->langs();
		$context = array(
			'brands'           => array(),
			'collections'      => array(),
			'categories'       => self::categories(),
			'pieces'           => array(),
			'brand_categories' => array(),
		);
		foreach ( $this->source->records( 'brand' ) as $uid => $brand ) {
			$context['brands'][ $uid ] = array(
				'name'   => $brand['name'] ?? '',
				'slug'   => (string) ( $brand['slug'] ?? '' ),
				'status' => (string) ( $brand['status'] ?? '' ),
			);
		}
		$categories_of = array();
		foreach ( $this->source->records( 'collection' ) as $uid => $collection ) {
			$context['collections'][ $uid ] = array(
				'name'     => $collection['name'] ?? '',
				'sub'      => is_string( $collection['sub'] ?? null ) ? $collection['sub'] : null,
				'category' => is_string( $collection['category'] ?? null ) ? $collection['category'] : null,
			);
			foreach ( $langs as $lang ) {
				if ( $this->source->published( 'collection', $uid, $lang ) && is_string( $collection['category'] ?? null ) ) {
					foreach ( afoideli_listing_categories( $collection ) as $place ) {
						$categories_of[ (string) ( $collection['brand'] ?? '' ) ][ $lang ][ $place ] = true;
					}
				}
			}
		}
		foreach ( $this->source->records( 'product' ) as $uid => $product ) {
			$collection = (string) ( $product['collection'] ?? '' );
			if ( ! afoideli_search_nested( $product, $context['collections'][ $collection ]['category'] ?? null ) ) {
				continue;
			}
			foreach ( $langs as $lang ) {
				if ( '' !== $collection && $this->source->published( 'product', $uid, $lang ) ) {
					$context['pieces'][ $collection ][ $lang ][ trim( afoideli_listing_text( $product['name'] ?? '', $lang ) ) ] = afoideli_search_codes( (array) ( $product['formats'] ?? array() ) );
				}
			}
		}
		// A brand's categories, in the tree's order: those of its published collections.
		foreach ( $categories_of as $brand => $by_lang ) {
			foreach ( $by_lang as $lang => $ids ) {
				$labels = array();
				foreach ( $context['categories'] as $id => $label ) {
					if ( isset( $ids[ $id ] ) && '' !== (string) ( $label[ $lang ] ?? '' ) ) {
						$labels[] = $label[ $lang ];
					}
				}
				$context['brand_categories'][ $brand ][ $lang ] = $labels;
			}
		}
		$context['published_brands'] = $categories_of;
		return $context;
	}

	/**
	 * Whether a record is published in a language at this import's stage. A brand has no post: it is published where
	 * one of its collections is, or when its own file says `published`.
	 */
	private function published( string $kind, string $uid, string $lang, array $context ): bool {
		if ( 'brand' === $kind ) {
			return isset( $context['published_brands'][ $uid ][ $lang ] ) || 'published' === ( $context['brands'][ $uid ]['status'] ?? '' );
		}
		return $this->source->published( $kind, $uid, $lang );
	}

	/**
	 * Builds and publishes.
	 *
	 * @param bool $force Build even when nothing changed.
	 * @throws RuntimeException When the build cannot be written or does not pass its check.
	 */
	private function build( bool $force ): void {
		global $wpdb;
		$started = microtime( true );
		if ( get_option( 'afd_search_db_version' ) !== AFOIDELI_SEARCH_DB_VERSION ) {
			afoideli_install_search_table();
		}
		$table       = afoideli_search_table();
		$state       = afoideli_search_state();
		$langs       = $this->source->langs();
		$fingerprint = $this->fingerprint();
		if ( ! $force && ( $state['fingerprint'] ?? '' ) === $fingerprint && afoideli_search_build( $langs[0] ?? 'el' ) > 0 ) {
			$this->log[] = "unchanged, build {$state['build']} kept.";
			return;
		}

		$build = (int) get_option( 'afd_search_build_seq', 0 ) + 1;
		update_option( 'afd_search_build_seq', $build, false );
		// What an earlier run left unpublished.
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$table} WHERE build <> %d", (int) ( $state['build'] ?? 0 ) ) );

		$context = $this->context();
		$counts  = array();
		foreach ( $langs as $lang ) {
			$pos  = 0;
			$rows = array();
			foreach ( AFOIDELI_SEARCH_KINDS as $kind => $type ) {
				$entries = array();
				foreach ( $this->source->records( $type ) as $uid => $record ) {
					if ( ! $this->published( $kind, (string) $uid, $lang, $context ) ) {
						continue;
					}
					$entry = afoideli_search_entry( $kind, $record, $lang, $context );
					if ( null !== $entry ) {
						$entries[] = $entry;
					}
				}
				$counts[ $lang ][ $kind ] = count( $entries );
				foreach ( afoideli_search_sort( $entries, $lang ) as $entry ) {
					$rows[] = array( $build, $lang, $pos++, $entry['kind'], $entry['uid'], $entry['href'], mb_substr( $entry['name'], 0, 255, 'UTF-8' ), $entry['meta'], $entry['hay'], $entry['bones'], (string) wp_json_encode( $entry['card'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
					if ( count( $rows ) >= 200 ) {
						$this->insert( $table, $rows );
						$rows = array();
					}
				}
			}
			$this->insert( $table, $rows );

			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
			$written = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE build = %d AND lang = %s", $build, $lang ) );
			if ( $written !== $pos ) {
				throw new RuntimeException( "the build wrote {$written} rows in {$lang} for {$pos} entries" );
			}
		}

		update_option(
			'afd_search_state',
			array(
				'build'       => $build,
				'db'          => AFOIDELI_SEARCH_DB_VERSION,
				'engine'      => AFOIDELI_SEARCH_ENGINE,
				'langs'       => $langs,
				'fingerprint' => $fingerprint,
				'counts'      => $counts,
				'synonyms'    => self::synonyms(),
				'built_at'    => gmdate( 'Y-m-d H:i:s' ),
			),
			true
		);
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$table} WHERE build <> %d", $build ) );
		$this->published = true;
		$summary         = array();
		foreach ( $counts as $lang => $kinds ) {
			$summary[] = $lang . ' ' . array_sum( $kinds ) . ' (' . implode( ', ', array_map( static fn( $kind, $n ) => "{$n} {$kind}", array_keys( $kinds ), $kinds ) ) . ')';
		}
		$this->log[] = sprintf( 'build %d published: %s, in %.1f s.', $build, implode( '; ', $summary ), microtime( true ) - $started );
	}

	/**
	 * Writes rows in one statement.
	 *
	 * @param string  $table The table.
	 * @param array[] $rows  Rows of the table's columns but the id.
	 * @throws RuntimeException When the database refuses them.
	 */
	private function insert( string $table, array $rows ): void {
		global $wpdb;
		if ( array() === $rows ) {
			return;
		}
		$holders = array();
		$values  = array();
		foreach ( $rows as $row ) {
			$holders[] = '(%d, %s, %d, %s, %s, %s, %s, %s, %s, %s, %s)';
			$values    = array_merge( $values, $row );
		}
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- the table name is the site's own.
		$done = $wpdb->query( $wpdb->prepare( "INSERT INTO {$table} (build, lang, pos, kind, uid, href, name, meta, hay, bones, card) VALUES " . implode( ', ', $holders ), $values ) );
		if ( false === $done ) {
			throw new RuntimeException( 'the database refused the search rows: ' . $wpdb->last_error );
		}
	}

	/** Where the search stands: "current", "out of date" or "not built". */
	public function status(): string {
		$state = afoideli_search_state();
		if ( 0 === afoideli_search_build( $this->source->langs()[0] ?? 'el' ) ) {
			return 'not built';
		}
		return ( $state['fingerprint'] ?? '' ) === $this->fingerprint() ? 'current' : 'out of date';
	}
}
