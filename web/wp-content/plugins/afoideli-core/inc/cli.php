<?php
/**
 * The catalogue's commands: wp afd setup, import, status, verify and retire.
 */

defined( 'ABSPATH' ) || exit;

class Afoideli_CLI {

	const TYPES = array( 'taxonomy', 'brand', 'collection', 'product', 'showroom', 'redirects', 'site' );

	/**
	 * Prepares a WordPress for the catalogue: the records table, the two languages and the addresses.
	 *
	 * Safe to run again. With Polylang active it adds Greek and English when they are missing, makes Greek the
	 * default at the root and puts English under /en. Without Polylang the site stays in Greek alone.
	 *
	 * ## EXAMPLES
	 *
	 *     wp afd setup
	 */
	public function setup() {
		afoideli_install_records_table();
		WP_CLI::log( 'Records table: ' . afoideli_records_table() );

		$structure = '/moodboard/%postname%/';
		if ( get_option( 'permalink_structure' ) !== $structure ) {
			global $wp_rewrite;
			$wp_rewrite->set_permalink_structure( $structure );
			WP_CLI::log( "Permalinks: {$structure}" );
		}

		if ( afoideli_has_polylang() ) {
			$this->languages();
		} else {
			WP_CLI::warning( 'Polylang is not active: the site will hold Greek alone. Activate Polylang Pro and run this again.' );
		}

		afoideli_register_model();
		// The rewrite rules are emptied, not written. Polylang builds its /en/ rules from the languages it loaded
		// when this process started, and they may have been added a moment ago: rules written now would leave every
		// English address a 404. WordPress rebuilds an empty set on the next request, which starts with both.
		delete_option( 'rewrite_rules' );
		WP_CLI::success( 'Ready. Languages the importer will write: ' . implode( ', ', afoideli_import_languages() ) . '.' );
	}

	/**
	 * Loads the records of content/ into WordPress. Run it again at any time: an unchanged record is skipped.
	 *
	 * ## OPTIONS
	 *
	 * [--type=<types>]
	 * : Comma-separated, of taxonomy, brand, collection, product, showroom, redirects, site (navigation, settings and
	 * synonyms of content/site/). Default: all, in that order.
	 *
	 * [--only=<ids>]
	 * : Comma-separated record ids: only these, among the types named.
	 *
	 * [--collection=<id>]
	 * : One collection with its brand, its categories and its products.
	 *
	 * [--stage=<stage>]
	 * : review publishes every record; production publishes only records whose status is published, and leaves the
	 * rest as drafts. Default: production on a production environment, review anywhere else.
	 *
	 * [--dir=<dir>]
	 * : The content folder. Default: the constant AFD_CONTENT_DIR, else content/ beside the web root.
	 *
	 * [--dry-run]
	 * : Lists what would be created, updated and skipped, and writes nothing.
	 *
	 * [--force]
	 * : Writes every record again, changed or not.
	 *
	 * ## EXAMPLES
	 *
	 *     wp afd import --collection=florim-i-filati
	 *     wp afd import --dry-run
	 *     wp afd import --type=product --only=fantini-nostromo-24028436
	 *
	 * @when after_wp_load
	 */
	public function import( $args, $assoc ) {
		$dir   = $this->content_dir( $assoc );
		$stage    = $this->stage( $assoc );
		$dry_run  = ! empty( $assoc['dry-run'] );
		$importer = new Afoideli_Importer( $dir, $stage, $dry_run, ! empty( $assoc['force'] ) );
		$problem  = $importer->contract_problem();
		if ( null !== $problem ) {
			WP_CLI::error( $problem );
		}
		if ( ! $dry_run ) {
			afoideli_install_records_table();
		}

		WP_CLI::log( "Content: {$dir}" );
		WP_CLI::log( "Stage: {$stage}" . ( $dry_run ? ' (dry run: nothing is written)' : '' ) );
		WP_CLI::log( 'Languages: ' . implode( ', ', $importer->languages() ) );
		if ( count( $importer->languages() ) > 1 && ! afoideli_shared_slugs() ) {
			WP_CLI::warning( 'Polylang Pro is not active: the English version of a page gets a suffixed slug until it is.' );
		}

		// Term counting is not deferred. Polylang deletes a translation group whose count reads zero, and with
		// counting deferred the group it has just filled reads zero: the two languages of a term came out unlinked.
		$started = microtime( true );

		if ( ! empty( $assoc['collection'] ) ) {
			$collection = (string) $assoc['collection'];
			$importer->import_categories();
			$read = $importer->read( 'collection', $collection, false );
			if ( $read && ! empty( $read[0]['brand'] ) && $importer->read( 'brand', (string) $read[0]['brand'], false ) ) {
				$importer->import_brand( (string) $read[0]['brand'] );
			}
			$importer->import_collection( $collection );
			foreach ( $importer->products_of( $collection ) as $id ) {
				$importer->import_product( $id );
			}
		} else {
			$types = isset( $assoc['type'] ) ? array_map( 'trim', explode( ',', $assoc['type'] ) ) : self::TYPES;
			$only  = isset( $assoc['only'] ) ? array_map( 'trim', explode( ',', $assoc['only'] ) ) : null;
			foreach ( array_diff( $types, self::TYPES ) as $unknown ) {
				WP_CLI::error( "--type names {$unknown}; it takes " . implode( ', ', self::TYPES ) . '.' );
			}
			foreach ( self::TYPES as $type ) {
				if ( ! in_array( $type, $types, true ) ) {
					continue;
				}
				if ( 'taxonomy' === $type ) {
					$importer->import_categories();
					continue;
				}
				if ( 'redirects' === $type ) {
					$redirects = $importer->import_redirects();
					if ( null !== $redirects ) {
						WP_CLI::log( "Redirects: {$redirects}" . ( $dry_run ? ' in the file (dry run: not stored)' : ' stored' ) );
					}
					continue;
				}
				if ( 'site' === $type ) {
					$site = $importer->import_site();
					if ( null !== $site ) {
						WP_CLI::log( 'Site: ' . implode( ', ', $site ) . ( $dry_run ? ' read (dry run: not stored)' : ' stored' ) );
					}
					continue;
				}
				$ids = $importer->ids( $type );
				$ids = null === $only ? $ids : array_values( array_intersect( $ids, $only ) );
				if ( ! $ids ) {
					continue;
				}
				$bar    = \WP_CLI\Utils\make_progress_bar( ucfirst( $type ) . 's', count( $ids ) );
				$method = "import_{$type}";
				foreach ( $ids as $id ) {
					$importer->$method( $id );
					$bar->tick();
				}
				$bar->finish();
			}
		}

		$orphans = array_sum( array_map( 'count', $importer->orphans() ) );
		if ( $orphans > 0 ) {
			WP_CLI::warning( "{$orphans} record(s) are in WordPress and no longer in content/: see them with `wp afd retire --dry-run`." );
		}
		foreach ( $importer->failures as $line ) {
			WP_CLI::warning( $line );
		}
		if ( $importer->held > 0 ) {
			WP_CLI::log( "{$importer->held} record(s) are not `published` in their file: at the production stage they are drafts, not pages." );
			if ( 'production' !== wp_get_environment_type() || ! isset( $assoc['stage'] ) ) {
				WP_CLI::log( 'For a staging site that shows them, set WP_ENVIRONMENT_TYPE to staging in wp-config.php, or pass --stage=review.' );
			}
		}
		$stats = $importer->stats;
		$line  = sprintf( '%d created, %d updated, %d skipped, %d failed, in %.1f s.', $stats['created'], $stats['updated'], $stats['skipped'], $stats['failed'], microtime( true ) - $started );
		// The listing tables follow every import (D-103): a family whose records, published pages and mapping are as
		// its last build found them is left alone; any other is built beside its last build and published whole. A
		// family that cannot be built keeps its last build and fails the run.
		$listings_failed = $dry_run ? array() : $this->build_listings();
		// The search table follows every import too (D-116), by the same rule: built only when what it holds changed.
		$search_failed = $dry_run ? false : $this->build_search();
		// So does the frame's prepared data (D-119): the header's menu, the footer and the enquiry contacts.
		$frame_failed = $dry_run ? false : $this->build_frame();
		// And the Moodboards index (D-140): one entry for every collection shown under a brand, by the same rule.
		$moodboards_failed = $dry_run ? false : $this->build_moodboards();
		if ( $stats['failed'] > 0 ) {
			WP_CLI::error( $line );
		}
		if ( array() !== $listings_failed ) {
			WP_CLI::error( $line . ' The listings of ' . implode( ', ', $listings_failed ) . ' were not built: their pages show the catalogue as it was before this import.' );
		}
		if ( $search_failed ) {
			WP_CLI::error( $line . ' The search was not built: it finds the catalogue as it was before this import.' );
		}
		if ( $frame_failed ) {
			WP_CLI::error( $line . ' The frame was not prepared: the menu and the footer show the site as it was before this import.' );
		}
		if ( $moodboards_failed ) {
			WP_CLI::error( $line . ' The Moodboards index was not built: the boards find the catalogue as it was before this import.' );
		}
		WP_CLI::success( $line );
	}

	/**
	 * Builds the listing tables and prints what happened.
	 *
	 * @param string|null $family One family, or null for all.
	 * @param bool        $force  Build even when nothing changed.
	 * @return string[] The families that could not be built.
	 */
	private function build_listings( ?string $family = null, bool $force = false ): array {
		$builder = new Afoideli_Listing_Builder();
		$builder->run( $family, $force );
		foreach ( $builder->log as $entry ) {
			WP_CLI::log( 'Listings: ' . $entry );
		}
		return $builder->failed;
	}

	/**
	 * Builds the search table and prints what happened.
	 *
	 * @param bool $force Build even when nothing changed.
	 * @return bool Whether the build failed.
	 */
	private function build_search( bool $force = false ): bool {
		$builder = new Afoideli_Search_Builder();
		$builder->run( $force );
		foreach ( $builder->log as $entry ) {
			WP_CLI::log( 'Search: ' . $entry );
		}
		if ( $builder->published ) {
			$asked = afoideli_listing_purge( array( 'search' ) );
			WP_CLI::log( 'Search: caches asked to empty: ' . implode( ', ', $asked ) . '.' );
		}
		return $builder->failed;
	}

	/**
	 * Prepares the frame's data and prints what happened.
	 *
	 * @param bool $force Build even when nothing changed.
	 * @return bool Whether the build failed.
	 */
	private function build_frame( bool $force = false ): bool {
		$builder = new Afoideli_Frame_Builder();
		$builder->run( $force );
		foreach ( $builder->log as $entry ) {
			WP_CLI::log( 'Frame: ' . $entry );
		}
		if ( $builder->published ) {
			/** Fires when the frame's prepared data changed: a host's page cache empties the pages that show it. */
			do_action( 'afoideli_frame_published' );
		}
		return $builder->failed;
	}

	/**
	 * Builds the Moodboards index and prints what happened; asks the caches to empty when a build was published.
	 *
	 * @param bool $force Build even when nothing changed.
	 * @return bool Whether the build failed.
	 */
	private function build_moodboards( bool $force = false ): bool {
		$builder = new Afoideli_Moodboards_Builder();
		$builder->run( $force );
		foreach ( $builder->log as $entry ) {
			WP_CLI::log( 'Moodboards: ' . $entry );
		}
		if ( $builder->published ) {
			$asked = afoideli_listing_purge( array( 'moodboards' ) );
			/**
			 * Fires when a build of the Moodboards index was published: the entries it added, changed and removed.
			 *
			 * @param array $changes added, changed, removed: collection ids.
			 */
			do_action( 'afoideli_moodboards_published', $builder->changes );
			WP_CLI::log( 'Moodboards: caches asked to empty: ' . implode( ', ', $asked ) . '.' );
		}
		return $builder->failed;
	}

	/**
	 * The Moodboards index: one entry for every collection shown under a brand, in each language, with its visual
	 * choices (D-140, docs/moodboards.md).
	 *
	 * `wp afd import` and `wp afd retire` build it. `build` builds it on its own; `status` says where it stands and
	 * counts it; `verify` compares it with the collections WordPress shows under a brand and reports, per language,
	 * missing and duplicate ids, unmapped variants and photo-only collections: it fails on an omission or a duplicate.
	 *
	 * ## OPTIONS
	 *
	 * <action>
	 * : build, status or verify.
	 *
	 * [--force]
	 * : Build even when the records, the published pages and the categories have not changed.
	 *
	 * [--list]
	 * : Name every id the report counts.
	 *
	 * [--format=<format>]
	 * : table (default) or json, for verify.
	 *
	 * ## EXAMPLES
	 *
	 *     wp afd moodboards status
	 *     wp afd moodboards verify --list
	 *     wp afd moodboards build --force
	 *
	 * @when after_wp_load
	 */
	public function moodboards( $args, $assoc ) {
		$action = (string) ( $args[0] ?? 'status' );
		if ( 'build' === $action ) {
			if ( $this->build_moodboards( ! empty( $assoc['force'] ) ) ) {
				WP_CLI::error( 'The Moodboards index was not built. It keeps its last published build.' );
			}
			WP_CLI::success( 'The Moodboards index is current.' );
			return;
		}
		$builder = new Afoideli_Moodboards_Builder();
		if ( 'status' === $action ) {
			$state  = afoideli_moodboards_state();
			$status = $builder->status();
			$rows   = array();
			foreach ( (array) ( $state['report'] ?? array() ) as $lang => $counts ) {
				$rows[] = array(
					'lang'          => $lang,
					'build'         => (int) ( $state['build'] ?? 0 ),
					'entries'       => (int) ( $counts['entries'] ?? 0 ),
					'choices'       => (int) ( $counts['choices'] ?? 0 ),
					'exact'         => (int) ( $counts['exact'] ?? 0 ),
					'photo only'    => count( (array) ( $counts['photo_only'] ?? array() ) ),
					'default without photo' => count( (array) ( $counts['default_no_photo'] ?? array() ) ),
					'unmapped'      => count( (array) ( $counts['unmapped'] ?? array() ) ),
					'renamed'       => count( (array) ( $counts['renamed'] ?? array() ) ),
					'built at'      => (string) ( $state['built_at'] ?? '' ),
					'state'         => $status,
				);
			}
			if ( array() !== $rows ) {
				\WP_CLI\Utils\format_items( 'table', $rows, array_keys( $rows[0] ) );
			}
			if ( 'current' !== $status ) {
				WP_CLI::error( "The Moodboards index is {$status}: run wp afd moodboards build." );
			}
			WP_CLI::success( 'The Moodboards index is current.' );
			return;
		}
		if ( 'verify' !== $action ) {
			WP_CLI::error( 'The action is build, status or verify.' );
		}
		$report = $builder->verify();
		if ( 'json' === ( $assoc['format'] ?? '' ) ) {
			WP_CLI::line( (string) wp_json_encode( $report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
		} else {
			$list = static function ( array $ids ) use ( $assoc ): string {
				if ( array() === $ids ) {
					return 'none';
				}
				return count( $ids ) . ( ! empty( $assoc['list'] ) || count( $ids ) <= 12 ? ' (' . implode( ', ', $ids ) . ')' : ' (--list names them)' );
			};
			foreach ( $report as $lang => $r ) {
				WP_CLI::log( "{$lang}: {$r['entries']} entries for {$r['shown']} collections shown under a brand; {$r['choices']} visual choices, {$r['exact']} exact configurations." );
				WP_CLI::log( '  missing ids: ' . $list( $r['missing'] ) );
				WP_CLI::log( '  duplicate ids: ' . $list( $r['duplicates'] ) );
				WP_CLI::log( '  ids not shown under a brand: ' . $list( $r['extra'] ) );
				WP_CLI::log( '  entries at a redirected address: ' . $list( $r['aliases'] ) );
				WP_CLI::log( '  broken: ' . ( array() === $r['broken'] ? 'none' : implode( '; ', $r['broken'] ) ) );
				WP_CLI::log( '  against the brand directory: ' . ( null === $r['directory'] ? 'not on this site' : ( array() === $r['directory'] ? 'the same brand and collection ids' : implode( '; ', $r['directory'] ) ) ) );
				WP_CLI::log( '  photo-only collections: ' . $list( $r['photo_only'] ) );
				WP_CLI::log( '  collections without a photograph: ' . $list( $r['missing_photo'] ) );
				WP_CLI::log( '  collections other than tiles that open on a choice, for want of a photograph (D-166): ' . $list( $r['default_no_photo'] ) );
				WP_CLI::log( '  unmapped variants: ' . $list( $r['unmapped'] ) );
				WP_CLI::log( '  special pieces left out: ' . $list( $r['special'] ) );
				WP_CLI::log( '  finishes named only by a size or a code, shown by a recorded name: ' . $list( $r['renamed'] ) );
			}
		}
		$bad = array_filter( $report, static fn( $r ) => array() !== $r['missing'] || array() !== $r['duplicates'] || array() !== $r['extra'] || array() !== $r['aliases'] || array() !== $r['broken'] || ( is_array( $r['directory'] ) && array() !== $r['directory'] ) );
		if ( array() !== $bad ) {
			WP_CLI::error( 'The Moodboards index does not match the collections shown under a brand in ' . implode( ', ', array_keys( $bad ) ) . '.' );
		}
		if ( 'current' !== $builder->status() ) {
			WP_CLI::error( 'The Moodboards index is ' . $builder->status() . ': run wp afd moodboards build.' );
		}
		WP_CLI::success( 'One Moodboards entry for every collection shown under a brand, in each language.' );
	}

	/**
	 * The frame's prepared data: what the header's menu, the footer and the enquiry contacts show (D-119).
	 *
	 * `wp afd import` and `wp afd retire` prepare it. This command prepares it on its own (after a deploy of the plugin
	 * that changed what it holds) and says where it stands.
	 *
	 * ## OPTIONS
	 *
	 * <action>
	 * : build or status.
	 *
	 * [--force]
	 * : Build even when nothing it reads has changed.
	 *
	 * ## EXAMPLES
	 *
	 *     wp afd frame status
	 *     wp afd frame build --force
	 *
	 * @when after_wp_load
	 */
	public function frame( $args, $assoc ) {
		$action = $args[0] ?? 'status';
		if ( 'build' === $action ) {
			if ( $this->build_frame( ! empty( $assoc['force'] ) ) ) {
				WP_CLI::error( 'The frame was not prepared.' );
			}
			WP_CLI::success( 'The frame is prepared.' );
			return;
		}
		if ( 'status' !== $action ) {
			WP_CLI::error( 'The action is build or status.' );
		}
		$status = ( new Afoideli_Frame_Builder() )->status();
		WP_CLI::log( 'Frame: ' . $status . ( '' !== afoideli_frame_version() ? ' (' . afoideli_frame_version() . ')' : '' ) );
		if ( 'current' !== $status ) {
			WP_CLI::error( 'Run wp afd frame build.' );
		}
	}

	/**
	 * The search table: every published record in each language, as the site search finds it (D-116).
	 *
	 * `wp afd import` and `wp afd retire` build it. This command builds it on its own (after a deploy of the plugin that
	 * changed what an entry holds, or to build it again from nothing) and says where it stands.
	 *
	 * ## OPTIONS
	 *
	 * <action>
	 * : build or status.
	 *
	 * [--force]
	 * : Build even when the records, the published pages, the categories and the synonyms have not changed.
	 *
	 * ## EXAMPLES
	 *
	 *     wp afd search status
	 *     wp afd search build --force
	 *
	 * @when after_wp_load
	 */
	public function search( $args, $assoc ) {
		$action = (string) ( $args[0] ?? '' );
		if ( 'build' === $action ) {
			if ( $this->build_search( ! empty( $assoc['force'] ) ) ) {
				WP_CLI::error( 'The search was not built. It keeps its last published build.' );
			}
			WP_CLI::success( 'The search is current.' );
			return;
		}
		if ( 'status' !== $action ) {
			WP_CLI::error( 'The action is build or status.' );
		}
		$state  = afoideli_search_state();
		$status = ( new Afoideli_Search_Builder() )->status();
		$rows   = array();
		foreach ( (array) ( $state['counts'] ?? array() ) as $lang => $kinds ) {
			$rows[] = array_merge(
				array(
					'lang'  => $lang,
					'build' => (int) ( $state['build'] ?? 0 ),
				),
				array_map( 'intval', (array) $kinds ),
				array(
					'built at' => (string) ( $state['built_at'] ?? '' ),
					'state'    => $status,
				)
			);
		}
		if ( array() !== $rows ) {
			\WP_CLI\Utils\format_items( 'table', $rows, array_keys( $rows[0] ) );
		}
		if ( 'current' !== $status ) {
			WP_CLI::error( "The search is {$status}: run wp afd search build." );
		}
		WP_CLI::success( 'The search is current.' );
	}

	/**
	 * The listing tables: the prepared cards, sequences and filter values the category pages read (D-103).
	 *
	 * `wp afd import` and `wp afd retire` build them. This command builds them on their own (after a deploy of the
	 * plugin that changed a mapping, or to build them again from nothing) and says where each family stands.
	 *
	 * ## OPTIONS
	 *
	 * <action>
	 * : build or status.
	 *
	 * [--family=<family>]
	 * : One family, by the name of its lock. Default: all.
	 *
	 * [--force]
	 * : Build even when the records, the published pages and the mapping have not changed.
	 *
	 * ## EXAMPLES
	 *
	 *     wp afd listing status
	 *     wp afd listing build
	 *     wp afd listing build --family=tile-category --force
	 *
	 * @when after_wp_load
	 */
	public function listing( $args, $assoc ) {
		$action = (string) ( $args[0] ?? '' );
		$family = isset( $assoc['family'] ) ? (string) $assoc['family'] : null;
		if ( null !== $family && null === afoideli_listing_family( $family ) ) {
			WP_CLI::error( "No listing family is named {$family}. The families: " . implode( ', ', array_keys( afoideli_listing_families() ) ) . '.' );
		}
		if ( 'build' === $action ) {
			$failed = $this->build_listings( $family, ! empty( $assoc['force'] ) );
			if ( array() !== $failed ) {
				WP_CLI::error( 'Not built: ' . implode( ', ', $failed ) . '. Each keeps its last published build.' );
			}
			WP_CLI::success( 'The listing tables are current.' );
			return;
		}
		if ( 'status' !== $action ) {
			WP_CLI::error( 'The action is build or status.' );
		}
		$builder = new Afoideli_Listing_Builder();
		$state   = afoideli_listing_state();
		$rows    = array();
		$stale   = 0;
		foreach ( $builder->status() as $name => $status ) {
			if ( null !== $family && $family !== $name ) {
				continue;
			}
			$entry  = is_array( $state[ $name ] ?? null ) ? $state[ $name ] : array();
			$rows[] = array(
				'family'   => $name,
				'build'    => (int) ( $entry['build'] ?? 0 ),
				'cards'    => (int) ( $entry['cards'] ?? 0 ),
				'built at' => (string) ( $entry['built_at'] ?? '' ),
				'state'    => $status,
			);
			$stale += 'current' === $status ? 0 : 1;
		}
		\WP_CLI\Utils\format_items( 'table', $rows, array( 'family', 'build', 'cards', 'built at', 'state' ) );
		if ( $stale > 0 ) {
			WP_CLI::error( "{$stale} family(ies) are not current: run wp afd listing build." );
		}
		WP_CLI::success( 'Every listing family is built from the records as WordPress holds them.' );
	}

	/**
	 * Compares WordPress with content/: the files, the rows of the records table, the posts of each language, and
	 * how many files differ from what was imported.
	 *
	 * ## OPTIONS
	 *
	 * [--dir=<dir>]
	 * : The content folder. Default: the constant AFD_CONTENT_DIR, else content/ beside the web root.
	 *
	 * ## EXAMPLES
	 *
	 *     wp afd status
	 */
	public function status( $args, $assoc ) {
		global $wpdb;
		$importer = new Afoideli_Importer( $this->content_dir( $assoc ), 'review' );
		$problem  = $importer->contract_problem();
		if ( null !== $problem ) {
			WP_CLI::error( $problem );
		}
		$table = afoideli_records_table();
		$rows  = array();
		$drift = 0;
		foreach ( Afoideli_Importer::FOLDERS as $type => $folder ) {
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
			$all     = $wpdb->get_results( $wpdb->prepare( "SELECT uid, sha256, status FROM {$table} WHERE type = %s", $type ), OBJECT_K );
			$all     = is_array( $all ) ? $all : array();
			$stored  = array_filter(
				$all,
				static function ( $row ) {
					return 'retired' !== $row->status;
				}
			);
			$files   = $importer->ids( $type );
			$changed = 0;
			foreach ( $files as $id ) {
				$read = $importer->read( $type, $id, false );
				if ( ! $read || ! isset( $stored[ $id ] ) || $stored[ $id ]->sha256 !== $read[1] ) {
					++$changed;
				}
			}
			$row = array(
				'type'          => $type,
				'files'         => count( $files ),
				'rows'          => count( $stored ),
				'not imported'  => $changed,
				'rows, no file' => count( array_diff( array_keys( $stored ), $files ) ),
				'retired'       => count( $all ) - count( $stored ),
			);
			foreach ( afoideli_languages() as $lang ) {
				$row[ $lang ] = isset( Afoideli_Importer::POST_TYPES[ $type ] )
					? (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE m.meta_key = '_afd_lang' AND m.meta_value = %s AND p.post_type = %s AND p.post_status IN ('publish','draft')", $lang, Afoideli_Importer::POST_TYPES[ $type ] ) )
					: (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->termmeta} m JOIN {$wpdb->term_taxonomy} t ON t.term_id = m.term_id WHERE m.meta_key = '_afd_lang' AND m.meta_value = %s AND t.taxonomy = %s", $lang, 'afd_brand' ) );
			}
			$drift += $changed + $row['rows, no file'];
			$rows[] = $row;
		}
		\WP_CLI\Utils\format_items( 'table', $rows, array_keys( $rows[0] ) );
		if ( $drift > 0 ) {
			WP_CLI::warning( "{$drift} record(s) differ between content/ and WordPress: run wp afd import, and wp afd retire for rows with no file." );
		} else {
			WP_CLI::success( 'WordPress holds every record of content/ as its file has it.' );
		}
	}

	/**
	 * Compares WordPress with content/ and lists every disagreement. Writes nothing.
	 *
	 * For each record and language: imported from the file as it stands, a page with the right status and address,
	 * its brand and category, a page for everything it points to, and the languages linked. Then the redirects, and
	 * a redirect for the address of each retired record. Ends with an error when anything must be put right.
	 *
	 * ## OPTIONS
	 *
	 * [--stage=<stage>]
	 * : review or production, as for the import. Default: production on a production environment, review anywhere else.
	 *
	 * [--dir=<dir>]
	 * : The content folder. Default: the constant AFD_CONTENT_DIR, else content/ beside the web root.
	 *
	 * [--limit=<number>]
	 * : How many problems and how many warnings to print. Default: 40.
	 *
	 * ## EXAMPLES
	 *
	 *     wp afd verify
	 *     wp afd verify --stage=production
	 */
	public function verify( $args, $assoc ) {
		$dir      = $this->content_dir( $assoc );
		$stage    = $this->stage( $assoc );
		$importer = new Afoideli_Importer( $dir, $stage );
		$problem  = $importer->contract_problem();
		if ( null !== $problem ) {
			WP_CLI::error( $problem );
		}
		$verifier = new Afoideli_Verifier( $importer, $dir, $stage );
		$verifier->run();
		$limit = max( 1, (int) ( $assoc['limit'] ?? 40 ) );
		foreach ( array_slice( $verifier->warnings, 0, $limit ) as $line ) {
			WP_CLI::warning( $line );
		}
		if ( count( $verifier->warnings ) > $limit ) {
			WP_CLI::log( '… and ' . ( count( $verifier->warnings ) - $limit ) . ' more warning(s).' );
		}
		foreach ( array_slice( $verifier->errors, 0, $limit ) as $line ) {
			WP_CLI::log( '  ' . $line );
		}
		if ( count( $verifier->errors ) > $limit ) {
			WP_CLI::log( '  … and ' . ( count( $verifier->errors ) - $limit ) . ' more.' );
		}
		$scope = "{$verifier->records} records, " . implode( ' and ', $importer->languages() ) . ", stage {$stage}";
		if ( $verifier->errors ) {
			WP_CLI::error( count( $verifier->errors ) . " problem(s) ({$scope})." );
		}
		WP_CLI::success( "WordPress agrees with content/ ({$scope})." . ( $verifier->warnings ? ' ' . count( $verifier->warnings ) . ' warning(s) above.' : '' ) );
	}

	/**
	 * Retires the records that are in WordPress and no longer in content/.
	 *
	 * Their posts go to the trash, where WordPress keeps them for 30 days. A brand's terms are deleted. Each row
	 * stays as a tombstone, so that `wp afd verify` can ask for the redirect of the address the record had: add it
	 * to content/site/redirects.json in the pull request that removes the record.
	 *
	 * ## OPTIONS
	 *
	 * [--dry-run]
	 * : Lists every type and ID that would be retired and changes nothing.
	 *
	 * [--max=<number>]
	 * : Refuses to retire more records than this: a wrong content folder looks like a cleared catalogue. Default: 25.
	 *
	 * [--dir=<dir>]
	 * : The content folder. Default: the constant AFD_CONTENT_DIR, else content/ beside the web root.
	 *
	 * ## EXAMPLES
	 *
	 *     wp afd retire --dry-run
	 *     wp afd retire
	 */
	public function retire( $args, $assoc ) {
		$dir      = $this->content_dir( $assoc );
		$dry_run  = ! empty( $assoc['dry-run'] );
		$importer = new Afoideli_Importer( $dir, 'review', $dry_run );
		$problem  = $importer->contract_problem();
		if ( null !== $problem ) {
			WP_CLI::error( $problem );
		}
		$orphans = $importer->orphans();
		$total   = array_sum( array_map( 'count', $orphans ) );
		if ( 0 === $total ) {
			WP_CLI::success( 'Nothing to retire: every record WordPress holds has its file.' );
			return;
		}
		// A dry run must identify every proposed retirement, even in a large catalogue update.
		$limit = $dry_run ? $total : 20;
		$shown = 0;
		foreach ( $orphans as $type => $uids ) {
			foreach ( $uids as $uid ) {
				if ( ++$shown <= $limit ) {
					WP_CLI::log( "  {$type} {$uid}" );
				}
			}
		}
		if ( $total > $limit ) {
			WP_CLI::log( '  … and ' . ( $total - $limit ) . ' more.' );
		}
		$max = (int) ( $assoc['max'] ?? 25 );
		if ( $total > $max ) {
			WP_CLI::error( "{$total} records would be retired, more than --max={$max}. Check that {$dir} is the right content folder, then pass --max={$total}." );
		}
		if ( $dry_run ) {
			WP_CLI::success( "{$total} record(s) would be retired. Nothing was changed." );
			return;
		}
		$done = 0;
		foreach ( array( 'product', 'collection', 'showroom', 'brand' ) as $type ) {
			foreach ( $orphans[ $type ] ?? array() as $uid ) {
				if ( $importer->retire( $type, $uid ) ) {
					++$done;
				}
			}
		}
		foreach ( $importer->failures as $line ) {
			WP_CLI::warning( $line );
		}
		$listings_failed = $this->build_listings();
		$search_failed   = $this->build_search();
		$frame_failed    = $this->build_frame();
		$boards_failed   = $this->build_moodboards();
		if ( $done < $total ) {
			WP_CLI::error( "{$done} of {$total} record(s) retired." );
		}
		if ( array() !== $listings_failed ) {
			WP_CLI::error( "{$done} record(s) retired. The listings of " . implode( ', ', $listings_failed ) . ' were not built and still show them: run wp afd listing build.' );
		}
		if ( $search_failed ) {
			WP_CLI::error( "{$done} record(s) retired. The search was not built and still finds them: run wp afd search build." );
		}
		if ( $frame_failed ) {
			WP_CLI::error( "{$done} record(s) retired. The frame was not prepared and may still list them: run wp afd frame build." );
		}
		if ( $boards_failed ) {
			WP_CLI::error( "{$done} record(s) retired. The Moodboards index was not built and still offers them: run wp afd moodboards build." );
		}
		WP_CLI::success( "{$done} record(s) retired. Give each address a redirect in content/site/redirects.json, then run wp afd verify." );
	}

	/** The stage a command works at: the one asked for, else production on a production environment and review elsewhere. */
	private function stage( array $assoc ): string {
		$stage = $assoc['stage'] ?? ( 'production' === wp_get_environment_type() ? 'production' : 'review' );
		if ( ! in_array( $stage, array( 'review', 'production' ), true ) ) {
			WP_CLI::error( '--stage is review or production.' );
		}
		return (string) $stage;
	}

	/** The content folder a command reads. */
	private function content_dir( array $assoc ): string {
		if ( ! empty( $assoc['dir'] ) ) {
			return (string) $assoc['dir'];
		}
		return defined( 'AFD_CONTENT_DIR' ) ? (string) AFD_CONTENT_DIR : dirname( untrailingslashit( ABSPATH ) ) . '/content';
	}

	/** Greek and English in Polylang: added when missing, Greek the default at the root, English under /en. */
	private function languages(): void {
		$model  = PLL()->model;
		$known  = pll_languages_list( array( 'fields' => 'slug' ) );
		// No flag is set: the site's language links read «EL» and «EN», never a flag.
		$wanted = array(
			'el' => array(
				'name'       => 'Ελληνικά',
				'slug'       => 'el',
				'locale'     => 'el',
				'rtl'        => false,
				'term_group' => 0,
			),
			'en' => array(
				'name'       => 'English',
				'slug'       => 'en',
				'locale'     => 'en_GB',
				'rtl'        => false,
				'term_group' => 1,
			),
		);
		foreach ( $wanted as $slug => $language ) {
			if ( in_array( $slug, (array) $known, true ) ) {
				continue;
			}
			if ( isset( $model->languages ) && is_object( $model->languages ) && method_exists( $model->languages, 'add' ) ) {
				$added = $model->languages->add( $language );
			} elseif ( method_exists( $model, 'add_language' ) ) {
				$added = $model->add_language( $language );
			} else {
				WP_CLI::warning( "Add the language {$slug} in Polylang's settings: this version of Polylang cannot add it from the command line." );
				continue;
			}
			if ( is_wp_error( $added ) && $added->has_errors() ) {
				WP_CLI::warning( "Language {$slug}: " . $added->get_error_message() );
			} else {
				WP_CLI::log( "Language added: {$slug}" );
			}
		}

		$settings = array(
			'force_lang'    => 1,      // The language comes from the directory in the address.
			'hide_default'  => true,   // Greek at the root, with no /el.
			'rewrite'       => true,   // /en/…, not /language/en/….
			'browser'       => false,  // No redirect by the browser's language: one address, one language.
			'media_support' => false,  // Pictures are not translated: alt text comes from the record.
		);
		$options  = PLL()->options;
		if ( is_object( $options ) && method_exists( $options, 'set' ) ) {
			foreach ( $settings as $key => $value ) {
				$options->set( $key, $value );
			}
			if ( method_exists( $options, 'save' ) ) {
				$options->save();
			}
		} else {
			update_option( 'polylang', array_merge( (array) get_option( 'polylang', array() ), $settings ) );
		}
		if ( isset( $model->languages ) && is_object( $model->languages ) && method_exists( $model->languages, 'update_default' ) ) {
			$model->languages->update_default( 'el' );
		}
		WP_CLI::log( 'Polylang: Greek at the root, English under /en' . ( afoideli_shared_slugs() ? ', one slug for both.' : '. Shared slugs need Polylang Pro.' ) );
	}
}

WP_CLI::add_command( 'afd', 'Afoideli_CLI' );
