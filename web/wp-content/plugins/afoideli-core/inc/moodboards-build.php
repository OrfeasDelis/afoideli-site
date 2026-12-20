<?php
/**
 * The builder of the Moodboards index (inc/moodboards.php, D-140), run by `wp afd import`, `wp afd retire` and
 * `wp afd moodboards build`, and its checks. Loaded for WP-CLI only: no request writes the index.
 *
 * A build, as the search's (inc/search-build.php):
 *   1. reads the fingerprint of what the index holds (every brand, collection and product record's hash, where each
 *      page is published, the category names, the rule's revision) and stops when the published build has the same;
 *   2. derives, in each language, one entry for each collection shown under a brand (afoideli_moodboards_shown()),
 *      with its choices (afoideli_moodboards_derive());
 *   3. writes them under a new build number, beside the build in use;
 *   4. checks the new build against the collections shown: no id missing, none twice, as many rows as entries;
 *   5. publishes it by one write of the option `afd_moodboards_state`, then deletes the older rows, and says which
 *      entries were added, changed and removed (each entry's signature), so that the caches that hold them empty.
 * A failure before step 5 leaves the published build as it was.
 */

defined( 'ABSPATH' ) || exit;

/** Builds and checks the Moodboards index. */
final class Afoideli_Moodboards_Builder {

	/** @var Afoideli_Listing_Source */
	private $source;

	/** @var string[] What happened. */
	public array $log = array();

	/** @var bool Whether this run published a build. */
	public bool $published = false;

	/** @var bool Whether the build failed (the last published build stays in use). */
	public bool $failed = false;

	/** @var array{added: string[], changed: string[], removed: string[]} The entries this run's build changed. */
	public array $changes = array(
		'added'   => array(),
		'changed' => array(),
		'removed' => array(),
	);

	/**
	 * @param Afoideli_Listing_Source|null $source Where records come from; the site's own when null.
	 */
	public function __construct( $source = null ) {
		$this->source = $source ?? new Afoideli_Listing_Source( afoideli_import_languages() );
	}

	/**
	 * Builds when anything the index holds changed, or always with $force. Never throws.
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

	/** The fingerprint of everything an entry reads. */
	public function fingerprint(): string {
		$parts = array(
			AFOIDELI_MOODBOARDS_RULE,
			AFOIDELI_MOODBOARDS_DB_VERSION,
			implode( ',', $this->source->langs() ),
			wp_json_encode( Afoideli_Search_Builder::categories() ),
		);
		return hash( 'sha256', implode( "\n", $parts ) . "\n" . $this->source->fingerprint( array( 'brand', 'collection', 'product' ) ) );
	}

	/**
	 * The collections shown under a brand, in each language, as the brand pages show them: lang → uid → true. Read from
	 * WordPress itself (the records table and the published pages), apart from the index, so that the check compares
	 * two things.
	 *
	 * @return array<string, array<string, true>>
	 */
	public function shown(): array {
		$brands = array();
		foreach ( $this->source->records( 'brand' ) as $uid => $brand ) {
			$brands[ $uid ] = true;
		}
		$out = array();
		foreach ( $this->source->langs() as $lang ) {
			$out[ $lang ] = array();
		}
		foreach ( $this->source->records( 'collection' ) as $uid => $collection ) {
			foreach ( $this->source->langs() as $lang ) {
				if ( afoideli_moodboards_shown( false, isset( $brands[ (string) ( $collection['brand'] ?? '' ) ] ), $this->source->published( 'collection', (string) $uid, $lang ) ) ) {
					$out[ $lang ][ (string) $uid ] = true;
				}
			}
		}
		return $out;
	}

	/**
	 * Every entry of a language, derived and in order, with each entry's signature.
	 *
	 * @param string $lang "el" or "en".
	 * @return array[]
	 */
	private function derive( string $lang, array $brands, array $products_of, array $categories ): array {
		$derived = array();
		foreach ( $this->source->records( 'collection' ) as $uid => $collection ) {
			$uid   = (string) $uid;
			$brand = $brands[ (string) ( $collection['brand'] ?? '' ) ] ?? null;
			if ( ! afoideli_moodboards_shown( false, null !== $brand, $this->source->published( 'collection', $uid, $lang ) ) ) {
				continue;
			}
			$products = array();
			foreach ( $products_of[ $uid ] ?? array() as $pid => $product ) {
				if ( $this->source->published( 'product', (string) $pid, $lang ) ) {
					$products[ $pid ] = $product;
				}
			}
			$one        = afoideli_moodboards_derive( $collection, $brand, $products, $lang, $categories );
			$one['sig'] = hash( 'sha256', (string) wp_json_encode( array( $one['entry'], $one['choices'] ) ) );
			$derived[]  = $one;
		}
		return afoideli_moodboards_sort( $derived );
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
		if ( get_option( 'afd_moodboards_db_version' ) !== AFOIDELI_MOODBOARDS_DB_VERSION ) {
			afoideli_install_moodboards_tables();
		}
		$entries     = afoideli_moodboards_table();
		$choices     = afoideli_moodboards_choices_table();
		$state       = afoideli_moodboards_state();
		$langs       = $this->source->langs();
		$fingerprint = $this->fingerprint();
		if ( ! $force && ( $state['fingerprint'] ?? '' ) === $fingerprint && afoideli_moodboards_build( $langs[0] ?? 'el' ) > 0 ) {
			$this->log[] = "unchanged, build {$state['build']} kept.";
			return;
		}

		$build = (int) get_option( 'afd_moodboards_build_seq', 0 ) + 1;
		update_option( 'afd_moodboards_build_seq', $build, false );
		$kept = (int) ( $state['build'] ?? 0 );
		// What an earlier run left unpublished.
		// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table names are the site's own.
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$entries} WHERE build <> %d", $kept ) );
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$choices} WHERE build <> %d", $kept ) );

		$brands = array();
		foreach ( $this->source->records( 'brand' ) as $uid => $brand ) {
			$brands[ (string) $uid ] = $brand;
		}
		$products_of = array();
		foreach ( $this->source->records( 'product' ) as $uid => $product ) {
			if ( is_string( $product['collection'] ?? null ) ) {
				$products_of[ $product['collection'] ][ (string) $uid ] = $product;
			}
		}
		$categories = Afoideli_Search_Builder::categories();
		$shown      = $this->shown();
		$sigs       = array();
		$report     = array();
		$indexed    = array();
		$all_facets = array();
		foreach ( $langs as $lang ) {
			$pos    = 0;
			$rows   = array();
			$picks  = array();
			$counts = array(
				'entries'       => 0,
				'choices'       => 0,
				'exact'         => 0,
				'photo_only'    => array(),
				'missing_photo' => array(),
				'default_no_photo' => array(),
				'unmapped'      => array(),
				'special'       => array(),
				'renamed'       => array(),
			);
			$facets = array(
				'brands'     => array(),
				'categories' => array(),
			);
			foreach ( $this->derive( $lang, $brands, $products_of, $categories ) as $one ) {
				$entry                  = $one['entry'];
				$facets['brands'][ $entry['brand'] ] = array(
					'id'    => $entry['brand'],
					'label' => $entry['card']['brandName'],
					'count' => ( $facets['brands'][ $entry['brand'] ]['count'] ?? 0 ) + 1,
				);
				foreach ( $entry['card']['categories'] as $category ) {
					$facets['categories'][ $category['id'] ] = array(
						'id'    => $category['id'],
						'label' => $category['label'],
						'count' => ( $facets['categories'][ $category['id'] ]['count'] ?? 0 ) + 1,
					);
				}
				$indexed[ $lang ][]     = $entry['uid'];
				$sigs[ $lang ][ $entry['uid'] ] = $one['sig'];
				$rows[]                 = array( $build, $lang, $pos++, $entry['uid'], $entry['brand'], ',' . implode( ',', $entry['categories'] ) . ',', ',' . implode( ',', $entry['looks'] ) . ',', $one['sig'], $entry['hay'], (string) wp_json_encode( $entry['card'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
				foreach ( $one['choices'] as $i => $choice ) {
					$internal = $choice['internal'];
					$hay      = $choice['hay'];
					unset( $choice['internal'], $choice['hay'] );
					$picks[] = array( $build, $lang, $entry['uid'], $i, $choice['id'], $choice['exact'] ? 1 : 0, $hay, (string) wp_json_encode( $choice, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ), (string) wp_json_encode( $internal, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
					if ( count( $picks ) >= 200 ) {
						$this->insert( $choices, 'uid, pos, choice, exact, hay, data, internal', '%s, %d, %s, %d, %s, %s, %s', $picks );
						$picks = array();
					}
				}
				++$counts['entries'];
				$counts['choices'] += $one['report']['choices'];
				$counts['exact']   += $one['report']['exact'];
				foreach ( array( 'photo_only', 'missing_photo', 'default_no_photo' ) as $flag ) {
					if ( $one['report'][ $flag ] ) {
						$counts[ $flag ][] = $entry['uid'];
					}
				}
				$counts['unmapped'] = array_merge( $counts['unmapped'], $one['report']['unmapped'] );
				$counts['special']  = array_merge( $counts['special'], $one['report']['special'] );
				$counts['renamed']  = array_merge( $counts['renamed'], array_map( static fn( $id ) => $entry['uid'] . '|' . $id, $one['report']['renamed'] ) );
				if ( count( $rows ) >= 100 ) {
					$this->insert( $entries, 'pos, uid, brand, cats, looks, sig, hay, card', '%d, %s, %s, %s, %s, %s, %s, %s', $rows, true );
					$rows = array();
				}
			}
			$this->insert( $entries, 'pos, uid, brand, cats, looks, sig, hay, card', '%d, %s, %s, %s, %s, %s, %s, %s', $rows, true );
			$this->insert( $choices, 'uid, pos, choice, exact, hay, data, internal', '%s, %d, %s, %d, %s, %s, %s', $picks );

			$written = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$entries} WHERE build = %d AND lang = %s", $build, $lang ) );
			if ( $written !== $pos ) {
				throw new RuntimeException( "the build wrote {$written} entries in {$lang} for {$pos}" );
			}
			$picked = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$choices} WHERE build = %d AND lang = %s", $build, $lang ) );
			if ( $picked !== $counts['choices'] ) {
				throw new RuntimeException( "the build wrote {$picked} choices in {$lang} for {$counts['choices']}" );
			}
			$report[ $lang ] = $counts;
			// The filters' choices: the makers by name, the categories in the tree's order.
			$brand_list = array_values( $facets['brands'] );
			usort( $brand_list, static fn( $a, $b ) => strcmp( afoideli_moodboards_fold( $a['label'] ), afoideli_moodboards_fold( $b['label'] ) ) );
			$category_list = array();
			foreach ( array_keys( $categories ) as $id ) {
				if ( isset( $facets['categories'][ $id ] ) ) {
					$category_list[] = $facets['categories'][ $id ];
				}
			}
			$all_facets[ $lang ] = array(
				'brands'     => $brand_list,
				'categories' => $category_list,
			);
		}
		// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared

		// Step 4: exactly one entry for every collection shown under a brand, in each language.
		$compare = afoideli_moodboards_compare( array_map( 'array_keys', $shown ), $indexed );
		foreach ( $compare as $lang => $diff ) {
			if ( array() !== $diff['missing'] || array() !== $diff['duplicates'] || array() !== $diff['extra'] ) {
				throw new RuntimeException( "the index of {$lang} does not match the collections shown: missing " . implode( ', ', $diff['missing'] ) . '; twice ' . implode( ', ', $diff['duplicates'] ) . '; not shown ' . implode( ', ', $diff['extra'] ) );
			}
		}

		// Which entries this build adds, changes and removes, by their signatures.
		$before = (array) ( $state['sigs'] ?? array() );
		foreach ( $langs as $lang ) {
			foreach ( $sigs[ $lang ] ?? array() as $uid => $sig ) {
				if ( ! isset( $before[ $lang ][ $uid ] ) ) {
					$this->changes['added'][] = $uid;
				} elseif ( $before[ $lang ][ $uid ] !== $sig ) {
					$this->changes['changed'][] = $uid;
				}
			}
			foreach ( array_keys( (array) ( $before[ $lang ] ?? array() ) ) as $uid ) {
				if ( ! isset( $sigs[ $lang ][ $uid ] ) ) {
					$this->changes['removed'][] = (string) $uid;
				}
			}
		}
		foreach ( $this->changes as $kind => $uids ) {
			$this->changes[ $kind ] = array_values( array_unique( $uids ) );
		}

		update_option(
			'afd_moodboards_state',
			array(
				'build'       => $build,
				'db'          => AFOIDELI_MOODBOARDS_DB_VERSION,
				'rule'        => AFOIDELI_MOODBOARDS_RULE,
				'langs'       => $langs,
				'fingerprint' => $fingerprint,
				'report'      => $report,
				'facets'      => $all_facets,
				'sigs'        => $sigs,
				'built_at'    => gmdate( 'Y-m-d H:i:s' ),
			),
			false
		);
		// What every request reads, small and loaded with the site's options (the build, its languages, its rule).
		update_option(
			'afd_moodboards_live',
			array(
				'build' => $build,
				'db'    => AFOIDELI_MOODBOARDS_DB_VERSION,
				'rule'   => AFOIDELI_MOODBOARDS_RULE,
				'langs'  => $langs,
				'facets' => $all_facets,
			),
			true
		);
		// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table names are the site's own.
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$entries} WHERE build <> %d", $build ) );
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$choices} WHERE build <> %d", $build ) );
		// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$this->published = true;
		$summary         = array();
		foreach ( $report as $lang => $counts ) {
			$summary[] = "{$lang} {$counts['entries']} entries, {$counts['choices']} choices ({$counts['exact']} exact), " . count( $counts['photo_only'] ) . ' photo only';
		}
		$this->log[] = sprintf(
			'build %d published: %s; %d added, %d changed, %d removed, in %.1f s.',
			$build,
			implode( '; ', $summary ),
			count( $this->changes['added'] ),
			count( $this->changes['changed'] ),
			count( $this->changes['removed'] ),
			microtime( true ) - $started
		);
	}

	/**
	 * Writes rows in one statement.
	 *
	 * @param string  $table   The table.
	 * @param string  $columns The columns after build and lang.
	 * @param string  $formats Their formats.
	 * @param array[] $rows    Rows: build, lang, then the columns.
	 * @param bool    $entries Unused marker of the entries' table, for the reader.
	 * @throws RuntimeException When the database refuses them.
	 */
	private function insert( string $table, string $columns, string $formats, array $rows, bool $entries = false ): void {
		global $wpdb;
		unset( $entries );
		if ( array() === $rows ) {
			return;
		}
		$holders = array();
		$values  = array();
		foreach ( $rows as $row ) {
			$holders[] = "(%d, %s, {$formats})";
			$values    = array_merge( $values, $row );
		}
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- the table name is the site's own.
		$done = $wpdb->query( $wpdb->prepare( "INSERT INTO {$table} (build, lang, {$columns}) VALUES " . implode( ', ', $holders ), $values ) );
		if ( false === $done ) {
			throw new RuntimeException( 'the database refused the Moodboards rows: ' . $wpdb->last_error );
		}
	}

	/** Where the index stands: "current", "out of date" or "not built". */
	public function status(): string {
		if ( 0 === afoideli_moodboards_build( $this->source->langs()[0] ?? 'el' ) ) {
			return 'not built';
		}
		return ( afoideli_moodboards_state()['fingerprint'] ?? '' ) === $this->fingerprint() ? 'current' : 'out of date';
	}

	/**
	 * The published index against the collections WordPress shows under a brand, in each language: missing ids,
	 * duplicate ids, ids not shown, entries at a redirected address, choices without their entry, references carrying a product, and the report of
	 * the build (photo-only collections, unmapped variants, special pieces, collections without a photograph). Reads
	 * the tables; writes nothing.
	 *
	 * @return array<string, array>
	 */
	public function verify(): array {
		global $wpdb;
		$entries = afoideli_moodboards_table();
		$choices = afoideli_moodboards_choices_table();
		$state   = afoideli_moodboards_state();
		$shown   = $this->shown();
		$indexed = array();
		$aliases = array();
		$broken  = array();
		$redirected = array();
		$by_brand   = array();
		foreach ( array_keys( afoideli_redirect_map() ) as $from ) {
			$redirected[ (string) $from ] = true;
		}
		foreach ( $this->source->langs() as $lang ) {
			$build = afoideli_moodboards_build( $lang );
			// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table names are the site's own.
			$last = -1;
			do {
				$rows = (array) $wpdb->get_results( $wpdb->prepare( "SELECT pos, uid, card FROM {$entries} WHERE build = %d AND lang = %s AND pos > %d ORDER BY pos LIMIT 500", $build, $lang, $last ) );
				foreach ( $rows as $row ) {
					$last                = (int) $row->pos;
					$indexed[ $lang ][]  = (string) $row->uid;
					$card                = json_decode( (string) $row->card, true );
					$by_brand[ $lang ][ (string) ( $card['brand'] ?? '' ) ][] = (string) $row->uid;
					if ( isset( $redirected[ afoideli_redirect_key( (string) ( $card['href'] ?? '' ) ) ] ) ) {
						$aliases[ $lang ][] = (string) $row->uid;
					}
				}
			} while ( 500 === count( $rows ) );
			$orphans = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$choices} c LEFT JOIN {$entries} e ON e.build = c.build AND e.lang = c.lang AND e.uid = c.uid WHERE c.build = %d AND c.lang = %s AND e.id IS NULL", $build, $lang ) );
			// A reference may never carry a product: only an exact choice does.
			$leaks = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$choices} WHERE build = %d AND lang = %s AND exact = 0 AND data NOT LIKE %s", $build, $lang, '%"ref":null%' ) );
			// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			if ( $orphans > 0 ) {
				$broken[ $lang ][] = "{$orphans} choice(s) without their entry";
			}
			if ( $leaks > 0 ) {
				$broken[ $lang ][] = "{$leaks} visual reference(s) carrying a product reference";
			}
		}
		$directory = $this->directory();
		$out       = array();
		foreach ( afoideli_moodboards_compare( array_map( 'array_keys', $shown ), $indexed ) as $lang => $diff ) {
			// The brand directory (/brands/, D-130): the same brand ids, and under each the same collection ids.
			$against = array();
			if ( null !== $directory ) {
				$mine   = $by_brand[ $lang ] ?? array();
				$theirs = $directory[ $lang ] ?? array();
				foreach ( array_unique( array_merge( array_keys( $mine ), array_keys( $theirs ) ) ) as $brand ) {
					$a = $mine[ $brand ] ?? array();
					$b = $theirs[ $brand ] ?? null;
					sort( $a );
					if ( null === $b ) {
						$against[] = "brand {$brand}: in the index, not a brand of the directory";
						continue;
					}
					sort( $b );
					if ( $a !== $b ) {
						$against[] = "brand {$brand}: the index holds " . implode( ',', array_diff( $a, $b ) ) . ' that the directory does not; the directory ' . implode( ',', array_diff( $b, $a ) ) . ' that the index does not';
					}
				}
			}
			$counts       = (array) ( $state['report'][ $lang ] ?? array() );
			$out[ $lang ] = array_merge(
				$diff,
				array(
					'aliases'       => $aliases[ $lang ] ?? array(),
					'directory'     => null === $directory ? null : $against,
					'broken'        => $broken[ $lang ] ?? array(),
					'shown'         => count( $shown[ $lang ] ?? array() ),
					'entries'       => count( $indexed[ $lang ] ?? array() ),
					'choices'       => (int) ( $counts['choices'] ?? 0 ),
					'exact'         => (int) ( $counts['exact'] ?? 0 ),
					'photo_only'    => (array) ( $counts['photo_only'] ?? array() ),
					'missing_photo' => (array) ( $counts['missing_photo'] ?? array() ),
					'default_no_photo' => (array) ( $counts['default_no_photo'] ?? array() ),
					'unmapped'      => (array) ( $counts['unmapped'] ?? array() ),
					'special'       => (array) ( $counts['special'] ?? array() ),
					'renamed'       => (array) ( $counts['renamed'] ?? array() ),
				)
			);
		}
		return $out;
	}

	/**
	 * What the brand directory's mapping (inc/listing/families/brands.php, D-130) holds: in each language, each brand it
	 * draws a card for, by id, with the ids of the collections it reads for that brand (its published collections).
	 * Null where the directory is not part of this site.
	 *
	 * @return array<string, array<string, string[]>>|null
	 */
	public function directory(): ?array {
		if ( function_exists( 'afoideli_listing_families' ) ) {
			afoideli_listing_families(); // Loads the mappings, the directory's among them.
		}
		if ( ! function_exists( 'afoideli_lbrands_project' ) || ! function_exists( 'afoideli_lbrands_prepare' ) ) {
			return null;
		}
		$context = afoideli_lbrands_prepare( $this->source, 'brands' );
		$out     = array();
		foreach ( $this->source->langs() as $lang ) {
			$out[ $lang ] = array();
			foreach ( $this->source->records( 'brand' ) as $uid => $brand ) {
				if ( null !== afoideli_lbrands_project( 'brand', $brand, $lang, $context ) ) {
					$out[ $lang ][ (string) $uid ] = array();
				}
			}
		}
		foreach ( $this->source->records( 'collection' ) as $uid => $collection ) {
			$brand = (string) ( $collection['brand'] ?? '' );
			foreach ( $this->source->langs() as $lang ) {
				if ( '' !== $brand && $this->source->published( 'collection', (string) $uid, $lang ) ) {
					if ( isset( $out[ $lang ][ $brand ] ) ) {
						$out[ $lang ][ $brand ][] = (string) $uid;
					} else {
						$out[ $lang ]['(no card) ' . $brand][] = (string) $uid;
					}
				}
			}
		}
		// A directory card without a collection draws no entry here: only brands with collections are compared.
		foreach ( $out as $lang => $brands ) {
			$out[ $lang ] = array_filter( $brands, static fn( $ids ) => array() !== $ids );
		}
		return $out;
	}
}
