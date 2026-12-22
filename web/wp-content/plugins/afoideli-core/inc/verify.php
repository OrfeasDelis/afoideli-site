<?php
/**
 * `wp afd verify`: compares WordPress with content/ and says where they disagree. It writes nothing.
 *
 * It reads the files, the records table, and every catalogue post and term in three queries, then checks, for each
 * record and each language: that it was imported from the file as it stands, that its page exists with the right
 * status and address, that the page carries its brand and category, that what the record points to has a page, and
 * that the two languages are linked. It then checks the redirects, and that each retired record's address has one;
 * the listing tables; that WordPress holds the site files of content/site/ as they stand; and that the search table
 * is current and holds every published page of each language (D-116).
 */

defined( 'ABSPATH' ) || exit;

final class Afoideli_Verifier {

	/** The first part of each type's addresses. */
	const BASES = array(
		'brand'      => 'brands',
		'collection' => 'collections',
		'product'    => 'products',
		'showroom'   => 'showrooms',
	);

	/** @var string[] What must be put right. */
	public $errors = array();

	/** @var string[] What is worth knowing and does not fail the run. */
	public $warnings = array();

	/** @var int How many records were compared. */
	public $records = 0;

	private $importer;
	private $dir;
	private $stage;
	private $langs;
	private $default;
	private $posts       = array(); // Post type, record id, language: the post's row.
	private $slugs       = array(); // Post type, the slug of the default language's post: the record id.
	private $terms       = array(); // Taxonomy; record, category or filter value id; language: the term's row.
	private $term_of     = array(); // Term id: its taxonomy, id and language.
	private $brand_slugs = array(); // The slug of the default language's brand term: the brand's id.
	private $carried     = array(); // Post id: the brand and category terms it carries.
	private $retired     = array(); // Retired records: type and id.
	private $filed       = array(); // Collection id: its category.
	private $nested      = array(); // Products the search finds through their collection only (D-211).
	private $suffixed    = 0;

	public function __construct( Afoideli_Importer $importer, string $dir, string $stage ) {
		$this->importer = $importer;
		$this->dir      = untrailingslashit( $dir );
		$this->stage    = $stage;
		$this->langs    = $importer->languages();
		$this->default  = afoideli_default_language();
	}

	public function run(): void {
		$this->load();
		foreach ( Afoideli_Importer::FOLDERS as $type => $folder ) {
			$this->records_of( $type );
		}
		$this->terms_linked();
		$this->redirects();
		$this->listings();
		$this->site();
		$this->search();
		$this->frame();
		if ( $this->suffixed > 0 ) {
			$line = "{$this->suffixed} address(es) outside the default language carry a suffix, because Polylang Pro is not active";
			if ( 'production' === $this->stage ) {
				$this->errors[] = $line;
			} else {
				$this->warnings[] = $line;
			}
		}
	}

	/** Every catalogue post, every brand and category term, and which post carries which term. */
	private function load(): void {
		global $wpdb;
		$types = "'" . implode( "','", array_map( 'esc_sql', array_values( Afoideli_Importer::POST_TYPES ) ) ) . "'";
		// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared -- no outside value.
		$rows = $wpdb->get_results(
			"SELECT p.ID, p.post_type, p.post_status, p.post_name, u.meta_value AS uid, l.meta_value AS lang, h.meta_value AS hash
			FROM {$wpdb->posts} p
			JOIN {$wpdb->postmeta} u ON u.post_id = p.ID AND u.meta_key = '_afd_uid'
			JOIN {$wpdb->postmeta} l ON l.post_id = p.ID AND l.meta_key = '_afd_lang'
			LEFT JOIN {$wpdb->postmeta} h ON h.post_id = p.ID AND h.meta_key = '_afd_hash'
			WHERE p.post_type IN ({$types}) AND p.post_status NOT IN ('trash','auto-draft','inherit')"
		);
		foreach ( is_array( $rows ) ? $rows : array() as $row ) {
			if ( isset( $this->posts[ $row->post_type ][ $row->uid ][ $row->lang ] ) ) {
				$this->errors[] = "{$row->post_type} {$row->uid} ({$row->lang}): two posts, {$this->posts[ $row->post_type ][ $row->uid ][ $row->lang ]->ID} and {$row->ID}";
				continue;
			}
			$this->posts[ $row->post_type ][ $row->uid ][ $row->lang ] = $row;
			if ( $this->default === $row->lang ) {
				$this->slugs[ $row->post_type ][ $row->post_name ] = $row->uid;
			}
		}
		$taxonomies = "'" . implode( "','", array_map( 'esc_sql', afoideli_taxonomy_names() ) ) . "'";
		$rows       = $wpdb->get_results(
			"SELECT t.term_id, t.slug, tt.taxonomy, u.meta_value AS uid, l.meta_value AS lang, h.meta_value AS hash
			FROM {$wpdb->terms} t
			JOIN {$wpdb->term_taxonomy} tt ON tt.term_id = t.term_id
			JOIN {$wpdb->termmeta} u ON u.term_id = t.term_id AND u.meta_key = '_afd_uid'
			JOIN {$wpdb->termmeta} l ON l.term_id = t.term_id AND l.meta_key = '_afd_lang'
			LEFT JOIN {$wpdb->termmeta} h ON h.term_id = t.term_id AND h.meta_key = '_afd_hash'
			WHERE tt.taxonomy IN ({$taxonomies})"
		);
		foreach ( is_array( $rows ) ? $rows : array() as $row ) {
			if ( isset( $this->terms[ $row->taxonomy ][ $row->uid ][ $row->lang ] ) ) {
				$this->errors[] = "{$row->taxonomy} {$row->uid} ({$row->lang}): two terms, {$this->terms[ $row->taxonomy ][ $row->uid ][ $row->lang ]->term_id} and {$row->term_id}";
				continue;
			}
			$this->terms[ $row->taxonomy ][ $row->uid ][ $row->lang ] = $row;
			$this->term_of[ (int) $row->term_id ]                     = array( $row->taxonomy, $row->uid, $row->lang );
			if ( 'afd_brand' === $row->taxonomy && $this->default === $row->lang ) {
				$this->brand_slugs[ $row->slug ] = $row->uid;
			}
		}
		$rows = $wpdb->get_results(
			"SELECT tr.object_id, tt.term_id
			FROM {$wpdb->term_relationships} tr
			JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id
			WHERE tt.taxonomy IN ('afd_brand','afd_category')"
		);
		// phpcs:enable
		foreach ( is_array( $rows ) ? $rows : array() as $row ) {
			$this->carried[ (int) $row->object_id ][] = (int) $row->term_id;
		}
	}

	/** One type: each file against its row and its pages, then the rows and posts that have no file. */
	private function records_of( string $type ): void {
		global $wpdb;
		$table = afoideli_records_table();
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
		$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT uid, sha256, status FROM {$table} WHERE type = %s", $type ), OBJECT_K );
		$rows  = is_array( $rows ) ? $rows : array();
		$files = $this->importer->ids( $type );
		foreach ( $files as $uid ) {
			++$this->records;
			$read = $this->importer->read( $type, $uid, false );
			if ( ! $read ) {
				$this->errors[] = "{$type} {$uid}: its file cannot be read as a record";
				continue;
			}
			list( $r, $sha ) = $read;
			if ( ! isset( $rows[ $uid ] ) || 'retired' === $rows[ $uid ]->status ) {
				$this->errors[] = "{$type} {$uid}: not imported";
				continue;
			}
			if ( $rows[ $uid ]->sha256 !== $sha ) {
				$this->errors[] = "{$type} {$uid}: the file changed since it was imported";
				continue;
			}
			if ( 'collection' === $type ) {
				$this->filed[ $uid ] = $r['category'] ?? null;
			} elseif ( 'product' === $type && afoideli_search_nested( $r, $this->filed[ (string) ( $r['collection'] ?? '' ) ] ?? null ) ) {
				$this->nested[ $uid ] = true;
			}
			if ( 'brand' === $type ) {
				$this->brand( $uid, $r, $this->importer->expected_hash( $sha ) );
			} else {
				$this->pages( $type, $uid, $r, $this->importer->expected_hash( $sha ) );
			}
		}
		$held = 'brand' === $type ? ( $this->terms['afd_brand'] ?? array() ) : ( $this->posts[ Afoideli_Importer::POST_TYPES[ $type ] ] ?? array() );
		foreach ( array_diff( array_map( 'strval', array_keys( $rows ) ), $files ) as $uid ) {
			if ( 'retired' !== $rows[ $uid ]->status ) {
				$this->errors[] = "{$type} {$uid}: WordPress holds it and content/ does not; run wp afd retire";
				continue;
			}
			$this->retired[] = array( $type, $uid );
			if ( isset( $held[ $uid ] ) ) {
				$this->errors[] = "{$type} {$uid}: retired, and its pages are still in WordPress";
			}
		}
		foreach ( array_diff( array_map( 'strval', array_keys( $held ) ), array_map( 'strval', array_keys( $rows ) ) ) as $uid ) {
			$this->errors[] = "{$type} {$uid}: WordPress has pages for it and no row in the records table";
		}
	}

	/** A collection, product or showroom: its page in each language. */
	private function pages( string $type, string $uid, array $r, string $hash ): void {
		$post_type = Afoideli_Importer::POST_TYPES[ $type ];
		$status    = $this->importer->post_status_for( $r );
		$ids       = array();
		foreach ( $this->langs as $lang ) {
			$what = "{$type} {$uid} ({$lang})";
			$post = $this->posts[ $post_type ][ $uid ][ $lang ] ?? null;
			if ( ! $post ) {
				$this->errors[] = "{$what}: no page";
				continue;
			}
			$ids[ $lang ] = (int) $post->ID;
			if ( $post->hash !== $hash ) {
				$this->errors[] = "{$what}: its import did not finish, or the stage or the languages changed since; run wp afd import";
				continue;
			}
			if ( $post->post_status !== $status ) {
				$this->errors[] = "{$what}: is {$post->post_status}, and should be {$status}";
			}
			$this->slug( $what, $lang, (string) $post->post_name, (string) $r['slug'] );

			$carried = array();
			foreach ( $this->carried[ (int) $post->ID ] ?? array() as $term_id ) {
				if ( isset( $this->term_of[ $term_id ] ) ) {
					$carried[ $this->term_of[ $term_id ][0] ][] = $this->term_of[ $term_id ][1] . '@' . $this->term_of[ $term_id ][2];
				}
			}
			$brand = (string) ( $r['brand'] ?? '' );
			if ( '' !== $brand && ! in_array( $brand . '@' . $lang, $carried['afd_brand'] ?? array(), true ) ) {
				$this->errors[] = "{$what}: does not carry its brand {$brand}";
			}
			$category = ! empty( $r['sub'] ) ? $r['category'] . '/' . $r['sub'] : (string) ( $r['category'] ?? '' );
			if ( '' !== $category && ! in_array( $category . '@' . $lang, $carried['afd_category'] ?? array(), true ) ) {
				$this->errors[] = "{$what}: is not in its category {$category}";
			}

			if ( ! empty( $r['collection'] ) && ! isset( $this->posts['afd_collection'][ $r['collection'] ][ $lang ] ) ) {
				$this->errors[] = "{$what}: its collection {$r['collection']} has no page";
			}
			foreach ( (array) ( $r['related'] ?? array() ) as $other ) {
				$other_type = is_array( $other ) ? (string) ( $other['type'] ?? '' ) : '';
				$other_id   = is_array( $other ) ? (string) ( $other['id'] ?? '' ) : '';
				if ( isset( Afoideli_Importer::POST_TYPES[ $other_type ] ) && ! isset( $this->posts[ Afoideli_Importer::POST_TYPES[ $other_type ] ][ $other_id ][ $lang ] ) ) {
					$this->errors[] = "{$what}: the related {$other_type} {$other_id} has no page";
				}
			}
		}
		if ( count( $this->langs ) > 1 && count( $ids ) === count( $this->langs ) && function_exists( 'pll_get_post_translations' ) ) {
			$linked = pll_get_post_translations( $ids[ $this->default ] ?? reset( $ids ) );
			foreach ( $ids as $lang => $id ) {
				if ( (int) ( $linked[ $lang ] ?? 0 ) !== $id ) {
					$this->errors[] = "{$type} {$uid}: its {$lang} page is not linked to the others as a translation";
					break;
				}
			}
		}
	}

	/** A brand: its term in each language. */
	private function brand( string $uid, array $r, string $hash ): void {
		foreach ( $this->langs as $lang ) {
			$what = "brand {$uid} ({$lang})";
			$term = $this->terms['afd_brand'][ $uid ][ $lang ] ?? null;
			if ( ! $term ) {
				$this->errors[] = "{$what}: no page";
				continue;
			}
			if ( $term->hash !== $hash ) {
				$this->errors[] = "{$what}: its import did not finish, or the stage or the languages changed since; run wp afd import";
				continue;
			}
			$this->slug( $what, $lang, (string) $term->slug, (string) $r['slug'] );
		}
	}

	/** Every brand, category and filter value: a term in each language, linked to one another as translations. */
	private function terms_linked(): void {
		if ( count( $this->langs ) < 2 || ! function_exists( 'pll_get_term_translations' ) ) {
			return;
		}
		foreach ( $this->terms as $taxonomy => $by_uid ) {
			foreach ( $by_uid as $uid => $by_lang ) {
				$missing = array_diff( $this->langs, array_map( 'strval', array_keys( $by_lang ) ) );
				if ( $missing ) {
					$this->errors[] = "{$taxonomy} {$uid}: no term in " . implode( ', ', $missing );
					continue;
				}
				$linked = pll_get_term_translations( (int) $by_lang[ $this->default ]->term_id );
				foreach ( $this->langs as $lang ) {
					if ( (int) ( $linked[ $lang ] ?? 0 ) !== (int) $by_lang[ $lang ]->term_id ) {
						$this->errors[] = "{$taxonomy} {$uid}: its {$lang} term is not linked to the others as a translation";
						break;
					}
				}
			}
		}
	}

	/** An address against the record's slug. Outside the default language a suffix is expected until Polylang Pro is active. */
	private function slug( string $what, string $lang, string $actual, string $wanted ): void {
		if ( $actual === $wanted ) {
			return;
		}
		if ( $lang !== $this->default && ! afoideli_shared_slugs() ) {
			++$this->suffixed;
			return;
		}
		$this->errors[] = "{$what}: its address ends in {$actual}, and the record's slug is {$wanted}";
	}

	/** The redirects: WordPress holds the file's list, each one leads to a page, and each retired address has one. */
	private function redirects(): void {
		$file   = $this->dir . '/site/redirects.json';
		$raw    = is_readable( $file ) ? (string) file_get_contents( $file ) : '[]';
		$stored = get_option( 'afd_redirects' );
		$map    = afoideli_redirect_map();
		if ( ! is_array( $stored ) || ( $stored['sha256'] ?? '' ) !== hash( 'sha256', $raw ) ) {
			$this->errors[] = 'redirects: WordPress does not hold the list of content/site/redirects.json as it stands; run wp afd import';
		}
		$unchecked = 0;
		foreach ( $map as $from => $to ) {
			$leads = $this->serves( (string) $to );
			if ( false === $leads ) {
				$this->errors[] = "redirect {$from}: it leads to {$to}, which is not a page";
			} elseif ( null === $leads ) {
				++$unchecked;
			}
			if ( true === $this->serves( (string) $from ) ) {
				$this->warnings[] = "redirect {$from}: that address is a page, so the redirect never answers";
			}
		}
		if ( $unchecked > 0 ) {
			$this->warnings[] = "{$unchecked} redirect(s) lead to an address outside the catalogue; those were not checked";
		}
		foreach ( $this->retired as $retired ) {
			list( $type, $uid ) = $retired;
			$r                  = afoideli_record( $type, $uid );
			$slug               = is_array( $r ) ? (string) ( $r['slug'] ?? '' ) : '';
			if ( '' === $slug || 'publish' !== $this->importer->post_status_for( $r ) ) {
				continue; // At this stage it never had a public page.
			}
			foreach ( $this->langs as $lang ) {
				$address = ( $lang === $this->default ? '' : '/' . $lang ) . '/' . self::BASES[ $type ] . '/' . $slug;
				if ( ! isset( $map[ $address ] ) ) {
					$this->errors[] = "{$type} {$uid}: retired, and {$address} has no redirect in content/site/redirects.json";
				}
			}
		}
	}

	/**
	 * Whether a page answers at an address of the catalogue.
	 *
	 * @return bool|null True or false; null when the address is not the catalogue's, which this cannot judge.
	 */
	private function serves( string $address ): ?bool {
		$path  = explode( '?', afoideli_redirect_key( $address ), 2 )[0];
		$parts = '/' === $path ? array() : explode( '/', trim( $path, '/' ) );
		$lang  = $this->default;
		if ( $parts && $parts[0] !== $this->default && in_array( $parts[0], $this->langs, true ) ) {
			$lang = array_shift( $parts );
		}
		if ( ! $parts ) {
			return true; // The home page of a language.
		}
		$base = array_shift( $parts );
		if ( 'categories' === $base ) {
			return $parts && count( $parts ) <= 2 ? isset( $this->terms['afd_category'][ implode( '/', $parts ) ][ $lang ] ) : null;
		}
		$type = array_search( $base, self::BASES, true );
		if ( false === $type ) {
			return null;
		}
		if ( ! $parts ) {
			return in_array( $type, array( 'collection', 'showroom' ), true ) ? true : null; // The two lists WordPress serves.
		}
		if ( 1 !== count( $parts ) ) {
			return false;
		}
		if ( 'brand' === $type ) {
			$uid = $this->brand_slugs[ $parts[0] ] ?? null;
			return null !== $uid && isset( $this->terms['afd_brand'][ $uid ][ $lang ] );
		}
		$post_type = Afoideli_Importer::POST_TYPES[ $type ];
		$uid       = $this->slugs[ $post_type ][ $parts[0] ] ?? null;
		return null !== $uid && isset( $this->posts[ $post_type ][ $uid ][ $lang ] ) && 'publish' === $this->posts[ $post_type ][ $uid ][ $lang ]->post_status;
	}

	/**
	 * The listing tables (inc/listing.php): every family's published build is the one its records, its published pages
	 * and its mapping call for. A page whose family is out of date shows the catalogue as it was.
	 */
	private function listings(): void {
		$builder = new Afoideli_Listing_Builder();
		foreach ( $builder->status() as $family => $status ) {
			if ( 'current' !== $status ) {
				$this->errors[] = "listing {$family}: {$status}. Run wp afd listing build.";
			}
		}
	}

	/** The site files (D-116): WordPress holds navigation.json, settings.json and synonyms.json as they stand. */
	private function site(): void {
		$hash = hash_init( 'sha256' );
		foreach ( Afoideli_Importer::SITE_FILES as $name ) {
			$file = $this->dir . '/site/' . $name;
			hash_update( $hash, $name . "\n" . ( is_readable( $file ) ? (string) file_get_contents( $file ) : '' ) . "\n" );
		}
		$stored = get_option( 'afd_site', array() );
		if ( ! is_array( $stored ) || ( $stored['sha256'] ?? '' ) !== hash_final( $hash ) ) {
			$this->errors[] = 'site: WordPress does not hold content/site/navigation.json, settings.json and synonyms.json as they stand; run wp afd import';
		}
	}

	/** The frame's prepared data (D-119): it is the one the taxonomy, the records and the site files call for. */
	private function frame(): void {
		$status = ( new Afoideli_Frame_Builder() )->status();
		if ( 'current' !== $status ) {
			$this->errors[] = "frame: {$status}. Run wp afd import (or wp afd frame build).";
		}
	}

	/**
	 * The search table (D-116): its build is the one the records, the published pages, the categories and the synonyms
	 * call for, it holds every published collection and product of each language, and nothing of a kind the search does
	 * not find (the showrooms, D-118). A brand has no post to compare with: tests/wp/suites/search.mjs finds every
	 * brand, collection and product of content/ by its name.
	 */
	private function search(): void {
		global $wpdb;
		$status = ( new Afoideli_Search_Builder() )->status();
		if ( 'current' !== $status ) {
			$this->errors[] = "search: {$status}. Run wp afd search build.";
			return;
		}
		$held = array();
		foreach ( $this->langs as $lang ) {
			$build = afoideli_search_build( $lang );
			$table = afoideli_search_table();
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- the table name is the site's own.
			foreach ( (array) $wpdb->get_results( $wpdb->prepare( "SELECT kind, uid FROM {$table} WHERE build = %d AND lang = %s", $build, $lang ) ) as $row ) {
				$held[ $row->kind ][ $row->uid ][ $lang ] = true;
			}
		}
		foreach ( array_diff( array_keys( $held ), array_keys( AFOIDELI_SEARCH_KINDS ) ) as $kind ) {
			$this->errors[] = "search: the search holds entries of the kind {$kind}, which it does not find. Run wp afd search build --force.";
		}
		$missing = 0;
		foreach ( array( 'collection', 'product' ) as $type ) {
			foreach ( $this->posts[ 'afd_' . $type ] ?? array() as $uid => $by_lang ) {
				if ( 'product' === $type && isset( $this->nested[ $uid ] ) ) {
					continue;
				}
				foreach ( $by_lang as $lang => $post ) {
					if ( 'publish' === $post->post_status && in_array( $lang, $this->langs, true ) && ! isset( $held[ $type ][ $uid ][ $lang ] ) && ++$missing <= 20 ) {
						$this->errors[] = "search: {$type} {$uid} ({$lang}) is published and the search does not hold it. Run wp afd search build --force.";
					}
				}
			}
		}
	}
}
