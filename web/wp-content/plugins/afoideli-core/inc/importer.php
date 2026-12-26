<?php
/**
 * The importer: loads the records of content/ into WordPress. Used by `wp afd import` alone.
 *
 * One direction only: Git to WordPress. For each record it writes the row of the records table (the file's own
 * bytes), then what WordPress itself needs, derived from the record: a post or a term in each language, its terms,
 * and the small card a listing prints. It can be run again at any time: a record whose file has not changed is
 * skipped, so a second run changes nothing.
 */

defined( 'ABSPATH' ) || exit;

final class Afoideli_Importer {

	/** Raise when what the importer writes for an unchanged record changes: every record is then written again. */
	const REVISION = '2'; // 2: the two languages of a brand's term are linked (the import no longer defers term counts).

	const FOLDERS = array(
		'brand'      => 'brands',
		'collection' => 'collections',
		'product'    => 'products',
		'showroom'   => 'showrooms',
	);

	const POST_TYPES = array(
		'collection' => 'afd_collection',
		'product'    => 'afd_product',
		'showroom'   => 'afd_showroom',
	);

	/** @var array<string,int> What the run did, by outcome. */
	public $stats = array(
		'created' => 0,
		'updated' => 0,
		'skipped' => 0,
		'failed'  => 0,
	);

	/** @var string[] Each failure, as a line to print. */
	public $failures = array();

	/** @var int Records this run met whose file is not `published`: at the production stage they stay drafts. */
	public $held = 0;

	private $dir;
	private $stage;
	private $dry_run;
	private $force;
	private $langs;
	private $brand_terms    = array();
	private $category_terms = array();
	private $facet_terms    = array();
	private $brand_names    = array();
	private $category_ids;

	public function __construct( string $dir, string $stage, bool $dry_run = false, bool $force = false ) {
		$this->dir     = untrailingslashit( $dir );
		$this->stage   = $stage;
		$this->dry_run = $dry_run;
		$this->force   = $force;
		$this->langs   = afoideli_import_languages();
	}

	/** The languages this run writes. */
	public function languages(): array {
		return $this->langs;
	}

	/** Null when the content folder's contract is the one this plugin reads; else the reason it is not. */
	public function contract_problem(): ?string {
		if ( ! is_dir( $this->dir ) ) {
			return "the content folder {$this->dir} does not exist";
		}
		$file = dirname( $this->dir ) . '/schema/VERSION';
		if ( ! is_readable( $file ) ) {
			return null;
		}
		$version = trim( (string) file_get_contents( $file ) );
		return AFOIDELI_SCHEMA_VERSION === $version ? null : "schema/VERSION is {$version}; this plugin reads version " . AFOIDELI_SCHEMA_VERSION;
	}

	/** The ids of a type's records: the names of its files. */
	public function ids( string $type ): array {
		$files = glob( $this->dir . '/' . self::FOLDERS[ $type ] . '/*.json' );
		$ids   = array_map(
			static function ( $file ) {
				return basename( $file, '.json' );
			},
			$files ? $files : array()
		);
		sort( $ids );
		return $ids;
	}

	/** The ids of the products whose record names a collection. */
	public function products_of( string $collection ): array {
		$ids = array();
		foreach ( $this->ids( 'product' ) as $id ) {
			$read = $this->read( 'product', $id, false );
			if ( $read && ( $read[0]['collection'] ?? null ) === $collection ) {
				$ids[] = $id;
			}
		}
		return $ids;
	}

	/**
	 * A record's file: the decoded record, the SHA-256 of its bytes and the bytes. Null when it cannot be read.
	 *
	 * @return array{0:array,1:string,2:string}|null
	 */
	public function read( string $type, string $id, bool $report = true ): ?array {
		$file = $this->dir . '/' . self::FOLDERS[ $type ] . '/' . $id . '.json';
		$raw  = is_readable( $file ) ? file_get_contents( $file ) : false;
		if ( false === $raw ) {
			if ( $report ) {
				$this->fail( "{$type} {$id}: no file at {$file}" );
			}
			return null;
		}
		$record = json_decode( $raw, true );
		if ( ! is_array( $record ) || ( $record['id'] ?? null ) !== $id || ! isset( $record['slug'], $record['status'] ) ) {
			if ( $report ) {
				$this->fail( "{$type} {$id}: the file is not a record with this id" );
			}
			return null;
		}
		return array( $record, hash( 'sha256', $raw ), $raw );
	}

	// ------------------------------------------------------------------------------------------- the four types

	/**
	 * The category tree of content/taxonomy/categories.json: each category and each sub-category, as terms. A
	 * sub-category's `short`, the word it goes by among its siblings, is its terms' `_afd_short`, removed where the file
	 * no longer gives one.
	 */
	public function import_categories(): void {
		$file = $this->dir . '/taxonomy/categories.json';
		$tree = is_readable( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : null;
		if ( ! is_array( $tree ) ) {
			$this->fail( "categories: {$file} cannot be read" );
			return;
		}
		$order = 0;
		foreach ( $tree as $category ) {
			$parents = $this->terms( 'afd_category', $category['id'], $category['label'], $category['id'], array(), array(), ++$order );
			$this->category_terms[ $category['id'] ] = $parents;
			foreach ( $category['subs'] ?? array() as $sub ) {
				$uid                          = $category['id'] . '/' . $sub['id'];
				$this->category_terms[ $uid ] = $this->terms( 'afd_category', $uid, $sub['label'], $sub['id'], $parents, array(), ++$order );
				if ( $this->dry_run ) {
					continue;
				}
				foreach ( $this->category_terms[ $uid ] as $lang => $term_id ) {
					$short = isset( $sub['short'] ) ? trim( (string) afoideli_l10n( $sub['short'], (string) $lang ) ) : '';
					if ( '' !== $short ) {
						update_term_meta( (int) $term_id, '_afd_short', $short );
					} else {
						delete_term_meta( (int) $term_id, '_afd_short' );
					}
				}
			}
		}
	}

	public function import_brand( string $id ): void {
		$read = $this->read( 'brand', $id );
		if ( ! $read ) {
			return;
		}
		list( $r, $sha, $raw ) = $read;
		$hash  = $this->hash( $sha );
		$terms = $this->terms( 'afd_brand', $id, $r['name'], $r['slug'], array(), $r['summary'] ?? array(), (int) ( $r['order'] ?? 0 ), $hash );
		if ( ! $this->dry_run && $terms ) {
			afoideli_save_record( 'brand', $id, (string) $r['status'], $sha, $raw );
		}
		$this->brand_terms[ $id ] = $terms;
		$this->brand_names[ $id ] = (string) $r['name'];
	}

	public function import_collection( string $id ): void {
		$read = $this->read( 'collection', $id );
		if ( ! $read ) {
			return;
		}
		list( $r, $sha, $raw ) = $read;
		$problem               = $this->reference_problem( $r );
		if ( null !== $problem ) {
			$this->fail( "collection {$id}: {$problem}" );
			return;
		}
		$brand                 = $this->brand_name( (string) $r['brand'] );
		$ids                   = $this->posts(
			'collection',
			$r,
			$sha,
			$raw,
			function ( string $lang ) use ( $r, $brand ) {
				$facts = array_map(
					static function ( $fact ) use ( $lang ) {
						return (string) afoideli_l10n( $fact, $lang );
					},
					$r['facts'] ?? array()
				);
				$swatches = array();
				foreach ( $r['colours'] ?? array() as $colour ) {
					if ( ! empty( $colour['swatch'] ) && count( $swatches ) < 8 ) {
						$swatches[] = $colour['swatch'];
					}
				}
				return array(
					'title'   => (string) $r['name'],
					'excerpt' => (string) afoideli_l10n( $r['summary'] ?? '', $lang ),
					'content' => $this->html( array( afoideli_l10n( $r['intro'] ?? '', $lang ) ), $facts ),
					'card'    => array(
						'name'     => (string) $r['name'],
						'brand'    => $brand,
						'category' => $r['category'] ?? null,
						'sub'      => $r['sub'] ?? null,
						'facts'    => array_slice( $facts, 0, 3 ),
						'colours'  => count( $r['colours'] ?? array() ),
						'swatches' => $swatches,
						'image'    => $this->image( $r['media']['card'] ?? null, $lang ),
					),
				);
			}
		);
		if ( ! $ids || $this->dry_run ) {
			return;
		}
		$category = ! empty( $r['sub'] ) ? $r['category'] . '/' . $r['sub'] : ( $r['category'] ?? null );
		$this->assign(
			$ids,
			array(
				'afd_brand'        => $this->brand( (string) $r['brand'] ),
				'afd_category'     => $category ? $this->category( $category ) : array(),
				'afd_use'          => $this->facets( 'afd_use', $r['applications'] ?? array() ),
				'afd_format_group' => $this->facets( 'afd_format_group', $r['formatGroups'] ?? array() ),
				'afd_thickness'    => $this->facets( 'afd_thickness', $r['thickness'] ?? array() ),
			)
		);
		$this->seal( $ids, $sha );
	}

	public function import_product( string $id ): void {
		$read = $this->read( 'product', $id );
		if ( ! $read ) {
			return;
		}
		list( $r, $sha, $raw ) = $read;
		$problem               = $this->reference_problem( $r );
		if ( null !== $problem ) {
			$this->fail( "product {$id}: {$problem}" );
			return;
		}
		$brand                 = $this->brand_name( (string) $r['brand'] );
		$ids                   = $this->posts(
			'product',
			$r,
			$sha,
			$raw,
			function ( string $lang ) use ( $r, $brand ) {
				$type  = (string) afoideli_l10n( $r['type'] ?? '', $lang );
				$facts = array();
				foreach ( $r['cardFacts'] ?? array() as $fact ) {
					$facts[] = (string) afoideli_l10n( $fact, $lang );
				}
				if ( ! $facts ) {
					foreach ( array_slice( $r['keyFacts'] ?? array(), 0, 2 ) as $row ) {
						if ( null !== ( $row['value'] ?? null ) ) {
							$facts[] = afoideli_l10n( $row['label'], $lang ) . ': ' . afoideli_l10n( $row['value'], $lang );
						}
					}
				}
				$features = array_map(
					static function ( $feature ) use ( $lang ) {
						return (string) afoideli_l10n( $feature, $lang );
					},
					$r['features'] ?? array()
				);
				$summary  = isset( $r['summary'] ) ? (string) afoideli_l10n( $r['summary'], $lang ) : '';
				// WordPress prints a post's title in places no template of ours reaches: a kitchen's carries no number (D-230).
				$name = afoideli_public_product_name( $r, null, $lang );
				return array(
					'title'   => $name,
					'excerpt' => '' !== $summary ? $summary : $type,
					'content' => $this->html( array( $type, $summary ), $features ),
					'card'    => array(
						'name'       => $name,
						'brand'      => $brand,
						'type'       => $type,
						'collection' => $r['collection'] ?? null,
						'category'   => $r['category'] ?? null,
						'facts'      => $facts,
						'finishes'   => count( $r['finishes'] ?? array() ),
						'image'      => $this->image( $r['media']['card'] ?? null, $lang ),
					),
					'meta'    => array( '_afd_collection' => (string) ( $r['collection'] ?? '' ) ),
				);
			}
		);
		if ( ! $ids || $this->dry_run ) {
			return;
		}
		$this->assign(
			$ids,
			array(
				'afd_brand'    => $this->brand( (string) $r['brand'] ),
				'afd_category' => ! empty( $r['category'] ) ? $this->category( $r['category'] ) : array(),
				'afd_use'      => $this->facets( 'afd_use', $r['use'] ?? array() ),
			)
		);
		$this->seal( $ids, $sha );
	}

	public function import_showroom( string $id ): void {
		$read = $this->read( 'showroom', $id );
		if ( ! $read ) {
			return;
		}
		list( $r, $sha, $raw ) = $read;
		$ids                   = $this->posts(
			'showroom',
			$r,
			$sha,
			$raw,
			function ( string $lang ) use ( $r ) {
				$paragraphs = array_map(
					static function ( $paragraph ) use ( $lang ) {
						return afoideli_l10n( $paragraph, $lang );
					},
					$r['description'] ?? array()
				);
				return array(
					'title'   => (string) afoideli_l10n( $r['name'], $lang ),
					'excerpt' => (string) afoideli_l10n( $r['intro'] ?? '', $lang ),
					'content' => $this->html( $paragraphs, array() ),
					'card'    => array(
						'name'    => (string) afoideli_l10n( $r['name'], $lang ),
						'address' => $r['address'][ $lang ] ?? array(),
						'phones'  => $r['phones'] ?? array(),
						'email'   => $r['email'] ?? null,
						'maps'    => $r['maps'] ?? null,
						'image'   => $this->image( $r['media']['card'] ?? null, $lang ),
					),
				);
			}
		);
		if ( $ids && ! $this->dry_run ) {
			$this->seal( $ids, $sha );
		}
	}

	// ------------------------------------------------------------------------------------------- posts

	/**
	 * A record's posts, one per language, created or updated, linked as translations of one another.
	 *
	 * @param callable $project What a language's post holds: title, excerpt, content, card and, optionally, meta.
	 * @return array<string,int> The post of each language; empty when nothing was written.
	 */
	private function posts( string $type, array $r, string $sha, string $raw, callable $project ): array {
		$post_type = self::POST_TYPES[ $type ];
		$hash      = $this->hash( $sha );
		if ( 'production' === $this->stage && 'published' !== $r['status'] ) {
			++$this->held;
		}
		$existing  = array();
		$sealed    = true;
		foreach ( $this->langs as $lang ) {
			$existing[ $lang ] = $this->find_post( $post_type, (string) $r['id'], $lang );
			$sealed            = $sealed && $existing[ $lang ] && get_post_meta( $existing[ $lang ], '_afd_hash', true ) === $hash;
		}
		if ( $sealed && ! $this->force ) {
			++$this->stats['skipped'];
			return array();
		}
		$outcome = array_filter( $existing ) ? 'updated' : 'created';
		if ( $this->dry_run ) {
			++$this->stats[ $outcome ];
			return array();
		}
		afoideli_save_record( $type, (string) $r['id'], (string) $r['status'], $sha, $raw );
		$status = $this->post_status_for( $r );
		$ids    = array();
		foreach ( $this->langs as $lang ) {
			$p       = $project( $lang );
			$postarr = wp_slash(
				array(
					'post_type'    => $post_type,
					'post_status'  => $status,
					'post_title'   => $p['title'],
					'post_name'    => (string) $r['slug'],
					'post_excerpt' => $p['excerpt'],
					'post_content' => $p['content'],
					'menu_order'   => (int) ( $r['order'] ?? 0 ),
				)
			);
			if ( $existing[ $lang ] ) {
				$postarr['ID'] = $existing[ $lang ];
				$id            = wp_update_post( $postarr, true );
			} elseif ( afoideli_has_polylang() && function_exists( 'pll_insert_post' ) ) {
				// Inserted in its language, so that Polylang Pro can give both versions the same slug.
				$id = pll_insert_post( $postarr, $lang );
			} else {
				$id = wp_insert_post( $postarr, true );
				if ( ! is_wp_error( $id ) && afoideli_has_polylang() ) {
					pll_set_post_language( $id, $lang );
				}
			}
			if ( is_wp_error( $id ) || ! $id ) {
				$this->fail( "{$type} {$r['id']} ({$lang}): " . ( is_wp_error( $id ) ? $id->get_error_message() : 'not written' ) );
				return array();
			}
			$meta = array_merge(
				array(
					'_afd_uid'  => (string) $r['id'],
					'_afd_type' => $type,
					'_afd_lang' => $lang,
					'_afd_card' => wp_json_encode( $p['card'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ),
				),
				$p['meta'] ?? array()
			);
			foreach ( $meta as $key => $value ) {
				update_post_meta( $id, $key, wp_slash( $value ) );
			}
			$ids[ $lang ] = (int) $id;
		}
		if ( count( $ids ) > 1 && afoideli_has_polylang() ) {
			pll_save_post_translations( $ids );
		}
		++$this->stats[ $outcome ];
		return $ids;
	}

	/** The post of a record in a language, found by the meta the importer wrote; 0 when there is none. */
	private function find_post( string $post_type, string $uid, string $lang ): int {
		$found = get_posts(
			array(
				'post_type'              => $post_type,
				'post_status'            => 'any',
				'numberposts'            => 1,
				'fields'                 => 'ids',
				'orderby'                => 'ID',
				'order'                  => 'ASC',
				// An empty language asks Polylang for every language: the meta below names the one wanted.
				'lang'                   => '',
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
				'meta_query'             => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'   => '_afd_uid',
						'value' => $uid,
					),
					array(
						'key'   => '_afd_lang',
						'value' => $lang,
					),
				),
			)
		);
		return $found ? (int) $found[0] : 0;
	}

	/** Gives each post its terms, replacing what it had in those taxonomies. */
	private function assign( array $ids, array $terms_by_taxonomy ): void {
		foreach ( $terms_by_taxonomy as $taxonomy => $by_lang ) {
			foreach ( $ids as $lang => $post_id ) {
				wp_set_object_terms( $post_id, array_map( 'intval', (array) ( $by_lang[ $lang ] ?? array() ) ), $taxonomy, false );
			}
		}
	}

	/** Marks a record's posts as holding this file at this stage: the last step, so that a broken run is run again. */
	private function seal( array $ids, string $sha ): void {
		foreach ( $ids as $post_id ) {
			update_post_meta( $post_id, '_afd_hash', $this->hash( $sha ) );
		}
	}

	private function hash( string $sha ): string {
		return hash( 'sha256', $sha . ':' . $this->stage . ':' . self::REVISION . ':' . implode( ',', $this->langs ) . ':' . ( afoideli_shared_slugs() ? 'shared' : 'suffixed' ) );
	}

	// ------------------------------------------------------------------------------------------- terms

	/**
	 * A term in each language, created or updated, linked as translations of one another.
	 *
	 * @param string|array $names        One name for both languages, or { el, en }.
	 * @param array        $parents      The parent term of each language, for a sub-category.
	 * @param array        $descriptions { el, en }, or empty.
	 * @param string|null  $hash         When given, a term already holding it is left as it is.
	 * @return array<string,int> The term of each language.
	 */
	private function terms( string $taxonomy, string $uid, $names, string $slug, array $parents = array(), array $descriptions = array(), int $order = 0, ?string $hash = null ): array {
		$existing = array();
		$sealed   = null !== $hash;
		foreach ( $this->langs as $lang ) {
			$existing[ $lang ] = $this->find_term( $taxonomy, $uid, $lang );
			$sealed            = $sealed && $existing[ $lang ] && get_term_meta( $existing[ $lang ], '_afd_hash', true ) === $hash;
		}
		$counted = 'afd_brand' === $taxonomy;
		if ( $sealed && ! $this->force ) {
			++$this->stats['skipped'];
			return $existing;
		}
		if ( $this->dry_run ) {
			if ( $counted ) {
				++$this->stats[ array_filter( $existing ) ? 'updated' : 'created' ];
			}
			return array_filter( $existing );
		}
		$ids = array();
		foreach ( $this->langs as $lang ) {
			$name = (string) afoideli_l10n( $names, $lang );
			$args = array(
				'slug'        => ( afoideli_default_language() === $lang || afoideli_shared_slugs() ) ? $slug : "{$slug}-{$lang}",
				'parent'      => (int) ( $parents[ $lang ] ?? 0 ),
				'description' => (string) ( $descriptions[ $lang ] ?? '' ),
			);
			if ( $existing[ $lang ] ) {
				$result = wp_update_term( $existing[ $lang ], $taxonomy, array_merge( $args, array( 'name' => $name ) ) );
			} elseif ( afoideli_has_polylang() && function_exists( 'pll_insert_term' ) ) {
				$result = pll_insert_term( $name, $taxonomy, $lang, $args );
			} else {
				$result = wp_insert_term( $name, $taxonomy, $args );
				if ( ! is_wp_error( $result ) && afoideli_has_polylang() ) {
					pll_set_term_language( (int) $result['term_id'], $lang );
				}
			}
			if ( is_wp_error( $result ) ) {
				$this->fail( "{$taxonomy} {$uid} ({$lang}): " . $result->get_error_message() );
				return array();
			}
			$term_id = (int) $result['term_id'];
			update_term_meta( $term_id, '_afd_uid', $uid );
			update_term_meta( $term_id, '_afd_lang', $lang );
			update_term_meta( $term_id, '_afd_order', $order );
			$ids[ $lang ] = $term_id;
		}
		if ( count( $ids ) > 1 && afoideli_has_polylang() ) {
			pll_save_term_translations( $ids );
		}
		if ( null !== $hash ) {
			foreach ( $ids as $term_id ) {
				update_term_meta( $term_id, '_afd_hash', $hash );
			}
		}
		if ( $counted ) {
			++$this->stats[ array_filter( $existing ) ? 'updated' : 'created' ];
		}
		return $ids;
	}

	/** The term of a record in a language, found by the meta the importer wrote; 0 when there is none. */
	private function find_term( string $taxonomy, string $uid, string $lang ): int {
		$found = get_terms(
			array(
				'taxonomy'               => $taxonomy,
				'hide_empty'             => false,
				'number'                 => 1,
				'fields'                 => 'ids',
				'lang'                   => '',
				'update_term_meta_cache' => false,
				'meta_query'             => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'   => '_afd_uid',
						'value' => $uid,
					),
					array(
						'key'   => '_afd_lang',
						'value' => $lang,
					),
				),
			)
		);
		return ( is_array( $found ) && $found ) ? (int) $found[0] : 0;
	}

	/**
	 * Null when everything a record points to exists in content/; else what is missing. A record with a broken
	 * reference is not written. `npm run content:check` reports the same fault before a pull request can merge;
	 * this is the second lock, for a folder that was never checked.
	 */
	private function reference_problem( array $r ): ?string {
		$brand = (string) ( $r['brand'] ?? '' );
		if ( '' === $brand || ! $this->read( 'brand', $brand, false ) ) {
			return '' === $brand ? 'it names no brand' : "its brand {$brand} has no record";
		}
		if ( ! empty( $r['collection'] ) && ! $this->read( 'collection', (string) $r['collection'], false ) ) {
			return "its collection {$r['collection']} has no record";
		}
		if ( ! empty( $r['category'] ) ) {
			$uid = ! empty( $r['sub'] ) ? $r['category'] . '/' . $r['sub'] : (string) $r['category'];
			if ( null === $this->category_ids ) {
				$this->category_ids = array();
				$tree               = json_decode( (string) @file_get_contents( $this->dir . '/taxonomy/categories.json' ), true );
				foreach ( is_array( $tree ) ? $tree : array() as $category ) {
					$this->category_ids[] = $category['id'];
					foreach ( $category['subs'] ?? array() as $sub ) {
						$this->category_ids[] = $category['id'] . '/' . $sub['id'];
					}
				}
			}
			if ( ! in_array( $uid, $this->category_ids, true ) ) {
				return "its category {$uid} is not in taxonomy/categories.json";
			}
		}
		return null;
	}

	/** A brand's terms, importing the brand first when this run has not met it yet. */
	private function brand( string $id ): array {
		if ( ! isset( $this->brand_terms[ $id ] ) ) {
			$this->import_brand( $id );
		}
		return $this->brand_terms[ $id ] ?? array();
	}

	/** A brand's name as its record writes it; the id when the record cannot be read. */
	private function brand_name( string $id ): string {
		if ( ! isset( $this->brand_names[ $id ] ) ) {
			$read                     = $this->read( 'brand', $id, false );
			$this->brand_names[ $id ] = $read ? (string) $read[0]['name'] : $id;
		}
		return $this->brand_names[ $id ];
	}

	/** A category's or sub-category's terms ("tiles", "tiles/stone"), importing the tree first when needed. */
	private function category( string $uid ): array {
		if ( ! $this->category_terms ) {
			$this->import_categories();
		}
		if ( ! isset( $this->category_terms[ $uid ] ) ) {
			$this->fail( "category {$uid}: not in content/taxonomy/categories.json" );
			return array();
		}
		return $this->category_terms[ $uid ];
	}

	/**
	 * The terms of a facet's values: each value a term in each language. A value is a word of a closed list ("floor")
	 * or a thickness as printed (a number of millimetres, or the printed text). Their Greek and English labels come
	 * with the theme's message files; until then a term is named by its value.
	 *
	 * @return array<string,int[]> The terms of each language.
	 */
	private function facets( string $taxonomy, array $values ): array {
		$by_lang = array();
		foreach ( $values as $value ) {
			$text = is_string( $value ) ? $value : rtrim( rtrim( number_format( (float) $value, 2, '.', '' ), '0' ), '.' );
			$slug = sanitize_title( is_string( $value ) ? $value : $text . '-mm' );
			$key  = $taxonomy . ':' . $slug;
			if ( ! isset( $this->facet_terms[ $key ] ) ) {
				$names                     = is_string( $value ) ? $value : array(
					'el' => str_replace( '.', ',', $text ) . "\u{00A0}mm",
					'en' => $text . "\u{00A0}mm",
				);
				$this->facet_terms[ $key ] = $this->terms( $taxonomy, $slug, $names, $slug );
			}
			foreach ( $this->facet_terms[ $key ] as $lang => $term_id ) {
				$by_lang[ $lang ][] = $term_id;
			}
		}
		return $by_lang;
	}

	// ------------------------------------------------------------------------------------------- small pieces

	/** A plain body for WordPress's own search and feeds: paragraphs, then a list. Every string is escaped. */
	private function html( array $paragraphs, array $items ): string {
		$html = '';
		foreach ( $paragraphs as $paragraph ) {
			if ( is_string( $paragraph ) && '' !== trim( $paragraph ) ) {
				$html .= '<p>' . esc_html( $paragraph ) . "</p>\n";
			}
		}
		$items = array_filter( $items, 'strlen' );
		if ( $items ) {
			$html .= "<ul>\n";
			foreach ( $items as $item ) {
				$html .= '<li>' . esc_html( $item ) . "</li>\n";
			}
			$html .= "</ul>\n";
		}
		return $html;
	}

	/** A card's picture: its address in the picture store, its size, its alt text in one language. Null without a file. */
	private function image( $image, string $lang ): ?array {
		if ( ! is_array( $image ) || empty( $image['src'] ) ) {
			return null;
		}
		return array(
			'src'      => $image['src'],
			'width'    => $image['width'] ?? null,
			'height'   => $image['height'] ?? null,
			'alt'      => (string) afoideli_l10n( $image['alt'] ?? '', $lang ),
			'position' => $image['position'] ?? null,
			'rights'   => $image['rights'] ?? null,
		);
	}

	// ------------------------------------------------------------------------- redirects and retired records

	/**
	 * The redirects of content/site/redirects.json, stored for the plugin to answer (inc/redirects.php).
	 *
	 * @return int|null How many the list holds; null when the file is not a list of {from, to}.
	 */
	public function import_redirects(): ?int {
		$file = $this->dir . '/site/redirects.json';
		$raw  = is_readable( $file ) ? (string) file_get_contents( $file ) : '[]';
		$list = json_decode( $raw, true );
		if ( ! is_array( $list ) ) {
			$this->fail( "redirects: {$file} is not a list" );
			return null;
		}
		$map = array();
		foreach ( $list as $entry ) {
			if ( ! is_array( $entry ) || ! isset( $entry['from'], $entry['to'] ) || ! is_string( $entry['from'] ) || ! is_string( $entry['to'] ) || '/' !== substr( $entry['from'], 0, 1 ) ) {
				$this->fail( 'redirects: an entry is not {"from": "/…", "to": "…"}; nothing was stored' );
				return null;
			}
			$map[ afoideli_redirect_key( $entry['from'] ) ] = $entry['to'];
		}
		if ( ! $this->dry_run ) {
			update_option(
				'afd_redirects',
				array(
					'sha256' => hash( 'sha256', $raw ),
					'map'    => $map,
				),
				false
			);
		}
		return count( $map );
	}

	/** The files of content/site/ the site reads beside the redirects (D-116), by the key they are stored under. */
	const SITE_FILES = array(
		'navigation' => 'navigation.json',
		'settings'   => 'settings.json',
		'synonyms'   => 'synonyms.json',
	);

	/**
	 * The site's own files of content/site/ (D-116): the navigation, the settings and the search's synonyms, stored
	 * whole in the option `afd_site` with the hash of what they held, for the theme's frame and the search to read.
	 * Nothing is stored when a file is missing or is not a JSON object: the last good copy stays.
	 *
	 * @return string[]|null The files stored (or that would be, in a dry run); null when one could not be read.
	 */
	public function import_site(): ?array {
		$site = array();
		$hash = hash_init( 'sha256' );
		foreach ( self::SITE_FILES as $key => $name ) {
			$file = $this->dir . '/site/' . $name;
			$raw  = is_readable( $file ) ? (string) file_get_contents( $file ) : '';
			$data = json_decode( $raw, true );
			if ( ! is_array( $data ) || array_is_list( $data ) ) {
				$this->fail( "site: {$file} is missing or is not a JSON object; the site files were not stored" );
				return null;
			}
			unset( $data['note'] );
			$site[ $key ] = $data;
			hash_update( $hash, $name . "\n" . $raw . "\n" );
		}
		$site['sha256'] = hash_final( $hash );
		$stored         = get_option( 'afd_site', array() );
		if ( ! $this->dry_run && ( ! is_array( $stored ) || ( $stored['sha256'] ?? '' ) !== $site['sha256'] ) ) {
			update_option( 'afd_site', $site, true );
		}
		return array_values( self::SITE_FILES );
	}

	/**
	 * The records WordPress holds whose file is gone and that are not retired yet.
	 *
	 * @return array<string,string[]> Their ids, by type.
	 */
	public function orphans(): array {
		global $wpdb;
		$table = afoideli_records_table();
		$found = array();
		if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) ) !== $table ) {
			return $found; // A site the import has not written to yet.
		}
		foreach ( self::FOLDERS as $type => $folder ) {
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
			$uids = $wpdb->get_col( $wpdb->prepare( "SELECT uid FROM {$table} WHERE type = %s AND status <> 'retired'", $type ) );
			$gone = array_values( array_diff( is_array( $uids ) ? $uids : array(), $this->ids( $type ) ) );
			if ( $gone ) {
				sort( $gone );
				$found[ $type ] = $gone;
			}
		}
		return $found;
	}

	/**
	 * Retires a record whose file is gone. Its posts go to the trash, where WordPress keeps them for 30 days; a
	 * brand's terms are deleted. Its row stays as a tombstone with the status `retired`, so that `wp afd verify` can
	 * ask for the redirect of the address it had.
	 */
	public function retire( string $type, string $uid ): bool {
		global $wpdb;
		if ( is_readable( $this->dir . '/' . self::FOLDERS[ $type ] . '/' . $uid . '.json' ) ) {
			$this->fail( "{$type} {$uid}: its file exists, so it is not retired" );
			return false;
		}
		if ( $this->dry_run ) {
			return true;
		}
		if ( 'brand' === $type ) {
			$terms = get_terms(
				array(
					'taxonomy'   => 'afd_brand',
					'hide_empty' => false,
					'lang'       => '',
					'fields'     => 'ids',
					'meta_key'   => '_afd_uid', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'meta_value' => $uid, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				)
			);
			foreach ( is_array( $terms ) ? $terms : array() as $term_id ) {
				$objects = array_map( 'intval', (array) get_objects_in_term( (int) $term_id, 'afd_brand' ) );
				// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared -- a list of integers.
				$live = $objects ? (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE ID IN (" . implode( ',', $objects ) . ") AND post_status <> 'trash'" ) : 0;
				if ( $live > 0 ) {
					$this->fail( "brand {$uid}: {$live} page(s) still carry it; retire or move them first" );
					return false;
				}
				wp_delete_term( (int) $term_id, 'afd_brand' );
			}
		} else {
			$ids = get_posts(
				array(
					'post_type'   => self::POST_TYPES[ $type ],
					'post_status' => 'any',
					'lang'        => '',
					'numberposts' => -1,
					'fields'      => 'ids',
					'meta_key'    => '_afd_uid', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'meta_value'  => $uid, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				)
			);
			foreach ( $ids as $id ) {
				if ( ! wp_trash_post( (int) $id ) ) {
					$this->fail( "{$type} {$uid}: post {$id} could not be moved to the trash" );
					return false;
				}
			}
		}
		$wpdb->update(
			afoideli_records_table(),
			array(
				'status'      => 'retired',
				'imported_at' => current_time( 'mysql', true ),
			),
			array(
				'type' => $type,
				'uid'  => $uid,
			)
		);
		wp_cache_delete( "{$type}:{$uid}", 'afd_records' );
		return true;
	}

	/** The status a record's posts take at this run's stage: a record not `published` is a draft in production. */
	public function post_status_for( array $r ): string {
		return ( 'production' !== $this->stage || 'published' === ( $r['status'] ?? '' ) ) ? 'publish' : 'draft';
	}

	/** The seal the import writes on a record's posts and on a brand's terms, for a file with this SHA-256. */
	public function expected_hash( string $sha ): string {
		return $this->hash( $sha );
	}

	private function fail( string $line ): void {
		++$this->stats['failed'];
		$this->failures[] = $line;
	}
}
