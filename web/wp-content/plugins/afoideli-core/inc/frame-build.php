<?php
/**
 * The builder of the frame's prepared data (inc/frame.php, D-119), run by `wp afd import`, `wp afd retire` and
 * `wp afd frame build`. Loaded for WP-CLI only: no request writes the option.
 *
 * It reads what WordPress holds, never content/ itself: the category terms the import wrote from
 * content/taxonomy/categories.json, the records table (showrooms, and the collections and products whose published pages
 * make a sub-category hold something), and the option `afd_site` (navigation.json's `frame`, settings.json). As the
 * search's state (inc/search-build.php), it is written only when its fingerprint changes, by one write of the option
 * `afd_frame`; `wp afd verify` fails when the fingerprint WordPress would give now is not the one stored.
 *
 * The rules come from navigation.json's `frame` (the order, the columns, the categories with sub-category pages, the
 * pictures, the library, the spaces, the footer's columns); what is code here is how a link is built, as the Node site's
 * components/pages/nav.ts, shell-data.ts and enquiry-live.ts built it.
 */

defined( 'ABSPATH' ) || exit;

/** Builds the option `afd_frame`. */
final class Afoideli_Frame_Builder {

	/** The site's own pages by name, at their Greek address (nav.ts, PATHS). */
	const PAGES = array(
		'home'        => '/',
		'categories'  => '/#categories',
		'collections' => '/collections',
		'brands'      => '/brands',
		'showrooms'   => '/showrooms',
		'contact'     => '/contact',
		'enquiry'     => '/contact#enquiry',
		'credits'     => '/credits',
	);

	/** @var Afoideli_Listing_Source */
	private $source;

	/** @var string[] What happened. */
	public array $log = array();

	/** @var bool Whether this run wrote the option. */
	public bool $published = false;

	/** @var bool Whether the build failed (the option stays as it was). */
	public bool $failed = false;

	/**
	 * @param Afoideli_Listing_Source|null $source Where records come from; the site's own when null.
	 */
	public function __construct( $source = null ) {
		$this->source = $source ?? new Afoideli_Listing_Source( afoideli_import_languages() );
	}

	/**
	 * Builds when anything the frame reads changed, or always with $force. Never throws.
	 *
	 * @param bool $force Build even when nothing changed.
	 */
	public function run( bool $force = false ): void {
		try {
			$fingerprint = $this->fingerprint();
			$state       = afoideli_frame_state();
			if ( ! $force && ( $state['fingerprint'] ?? '' ) === $fingerprint ) {
				$this->log[] = 'current, nothing to build';
				return;
			}
			$langs = array();
			foreach ( $this->source->langs() as $lang ) {
				$langs[ $lang ] = $this->language( $lang );
			}
			update_option(
				'afd_frame',
				array(
					'engine'      => AFOIDELI_FRAME_ENGINE,
					'fingerprint' => $fingerprint,
					'built'       => gmdate( 'c' ),
					'langs'       => $langs,
				),
				true
			);
			$this->published = true;
			$this->log[]     = 'built for ' . implode( ', ', array_keys( $langs ) ) . ' (' . substr( $fingerprint, 0, 16 ) . ')';
		} catch ( Throwable $error ) {
			$this->failed = true;
			$this->log[]  = 'the build failed and the last prepared frame stays in use: ' . $error->getMessage();
		}
	}

	/**
	 * Where the prepared frame stands: "current", "missing" or "out of date".
	 *
	 * @return string
	 */
	public function status(): string {
		$state = afoideli_frame_state();
		if ( array() === $state ) {
			return 'missing';
		}
		return ( $state['fingerprint'] ?? '' ) === $this->fingerprint() ? 'current' : 'out of date';
	}

	/** The fingerprint of everything the frame reads. */
	public function fingerprint(): string {
		$site  = get_option( 'afd_site', array() );
		$parts = array(
			'engine ' . AFOIDELI_FRAME_ENGINE,
			implode( ',', $this->source->langs() ),
			'site ' . ( is_array( $site ) ? (string) ( $site['sha256'] ?? '' ) : '' ),
			wp_json_encode( self::categories() ),
		);
		return hash( 'sha256', implode( "\n", $parts ) . "\n" . $this->source->fingerprint( array( 'collection', 'product', 'showroom' ) ) );
	}

	/**
	 * The categories and sub-categories the import wrote from content/taxonomy/categories.json, in the tree's order:
	 * id → { order, labels by language, subs: [ id, … ] }.
	 *
	 * @return array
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
			 ORDER BY CAST(o.meta_value AS UNSIGNED), u.meta_value, l.meta_value"
		);
		$tree = array();
		foreach ( (array) $rows as $row ) {
			$uid  = (string) $row->uid;
			$name = html_entity_decode( (string) $row->name, ENT_QUOTES, 'UTF-8' );
			$at   = strpos( $uid, '/' );
			if ( false === $at ) {
				$tree[ $uid ]['labels'][ (string) $row->lang ] = $name;
				$tree[ $uid ]['subs']                          = $tree[ $uid ]['subs'] ?? array();
				continue;
			}
			$parent = substr( $uid, 0, $at );
			$sub    = substr( $uid, $at + 1 );
			$tree[ $parent ]['subs'][ $sub ][ (string) $row->lang ] = $name;
		}
		return array_filter(
			$tree,
			static function ( $entry ) {
				return isset( $entry['labels'] );
			}
		);
	}

	/** A Greek site path in a language: Greek at the root, English under /en (lib/content/routes.ts, localizeHref). */
	private static function path( string $path, string $lang ): string {
		if ( 'en' !== $lang ) {
			return $path;
		}
		if ( '/' === $path ) {
			return '/en';
		}
		return '/en' . ( str_starts_with( $path, '/#' ) ? substr( $path, 1 ) : $path );
	}

	/** A page link of navigation.json ({ page, words }) with its site path. */
	private static function page_link( $link, string $lang ): ?array {
		$page = is_array( $link ) ? (string) ( $link['page'] ?? '' ) : '';
		if ( ! isset( self::PAGES[ $page ] ) ) {
			return null;
		}
		return array(
			'href'  => self::path( self::PAGES[ $page ], $lang ),
			'words' => (string) ( $link['words'] ?? '' ),
		);
	}

	/** A text of a record in a language: a string as it is, or the language's entry of { el, en }. */
	private static function text( $value, string $lang ): string {
		if ( is_string( $value ) ) {
			return $value;
		}
		return is_array( $value ) && is_string( $value[ $lang ] ?? null ) ? $value[ $lang ] : '';
	}

	/**
	 * Which sub-categories hold something published in a language (catalogue-records.ts, subShown): a collection's `sub`;
	 * a product's own `subs`, or where it has none its collection's `sub` (D-100), under its category or its collection's.
	 *
	 * @return array<string, array<string, true>> category → sub → true.
	 */
	private function held( string $lang ): array {
		$held  = array();
		$where = array();
		foreach ( $this->source->records( 'collection' ) as $uid => $record ) {
			$category       = (string) ( $record['category'] ?? '' );
			$sub            = is_string( $record['sub'] ?? null ) ? $record['sub'] : '';
			$where[ $uid ] = array( $category, $sub );
			if ( '' !== $category && '' !== $sub && $this->source->published( 'collection', $uid, $lang ) ) {
				$held[ $category ][ $sub ] = true;
			}
		}
		foreach ( $this->source->records( 'product' ) as $uid => $record ) {
			if ( ! $this->source->published( 'product', $uid, $lang ) ) {
				continue;
			}
			$parent   = $where[ (string) ( $record['collection'] ?? '' ) ] ?? array( '', '' );
			$category = is_string( $record['category'] ?? null ) && '' !== $record['category'] ? $record['category'] : $parent[0];
			$subs     = is_array( $record['subs'] ?? null ) ? array_filter( $record['subs'], 'is_string' ) : ( '' !== $parent[1] ? array( $parent[1] ) : array() );
			foreach ( $subs as $sub ) {
				if ( '' !== $category && '' !== $sub ) {
					$held[ $category ][ $sub ] = true;
				}
			}
		}
		return $held;
	}

	/**
	 * The frame's data in one language.
	 *
	 * @param string $lang "el" or "en".
	 * @return array
	 */
	private function language( string $lang ): array {
		$site     = get_option( 'afd_site', array() );
		$frame    = is_array( $site['navigation']['frame'] ?? null ) ? $site['navigation']['frame'] : array();
		$settings = is_array( $site['settings'] ?? null ) ? $site['settings'] : array();
		$tree     = self::categories();
		$held     = $this->held( $lang );

		// The order: navigation.json's, of the categories the taxonomy holds; then those it adds, in its order.
		$named = array_values( array_filter( array_map( 'strval', (array) ( $frame['categories'] ?? array() ) ), static fn( $id ) => isset( $tree[ $id ] ) ) );
		$order = array_values( array_unique( array_merge( $named, array_keys( $tree ) ) ) );
		$pages = array_map( 'strval', (array) ( $frame['subPages'] ?? array() ) );

		$categories = array();
		foreach ( $order as $id ) {
			$subs = array();
			if ( in_array( $id, $pages, true ) ) {
				foreach ( $tree[ $id ]['subs'] as $sub => $labels ) {
					if ( isset( $held[ $id ][ $sub ] ) && '' !== (string) ( $labels[ $lang ] ?? '' ) ) {
						$subs[] = array(
							'id'    => (string) $sub,
							'label' => (string) $labels[ $lang ],
							'href'  => self::path( '/categories/' . $id . '/' . $sub, $lang ),
						);
					}
				}
			}
			$categories[] = array(
				'id'    => $id,
				'label' => (string) ( $tree[ $id ]['labels'][ $lang ] ?? $id ),
				'href'  => self::path( '/categories/' . $id, $lang ),
				'subs'  => $subs,
			);
		}

		// The panel's columns: each category once; one no column names joins the last (nav.ts, panelColumnsOf).
		$menu    = is_array( $frame['menu'] ?? null ) ? $frame['menu'] : array();
		$columns = array();
		$placed  = array();
		foreach ( (array) ( $menu['columns'] ?? array() ) as $column ) {
			$ids = array();
			foreach ( (array) $column as $id ) {
				if ( isset( $tree[ (string) $id ] ) && ! isset( $placed[ (string) $id ] ) ) {
					$ids[]                   = (string) $id;
					$placed[ (string) $id ] = true;
				}
			}
			$columns[] = $ids;
		}
		if ( array() === $columns ) {
			$columns[] = array();
		}
		foreach ( $order as $id ) {
			if ( ! isset( $placed[ $id ] ) ) {
				$columns[ count( $columns ) - 1 ][] = $id;
			}
		}

		$pictures = array();
		foreach ( (array) ( $menu['pictures'] ?? array() ) as $category => $collection ) {
			$record = $this->source->record( 'collection', (string) $collection );
			$src    = is_array( $record ) ? (string) ( $record['media']['card']['src'] ?? '' ) : '';
			if ( isset( $tree[ (string) $category ] ) && '' !== $src ) {
				$pictures[ (string) $category ] = $src;
			}
		}

		// The showrooms published in the language, in their records' order, with their phones (contact-links.ts).
		$showrooms = array();
		foreach ( $this->source->records( 'showroom' ) as $uid => $record ) {
			if ( ! $this->source->published( 'showroom', $uid, $lang ) ) {
				continue;
			}
			$address = is_array( $record['address'][ $lang ] ?? null ) ? array_values( array_filter( $record['address'][ $lang ], 'is_string' ) ) : array();
			$phones  = array();
			foreach ( (array) ( $record['phones'] ?? array() ) as $phone ) {
				if ( is_string( $phone ) && '' !== $phone ) {
					$phones[] = array(
						'href'  => 'tel:+30' . preg_replace( '/\s+/', '', $phone ),
						'label' => $phone,
					);
				}
			}
			$showrooms[] = array(
				'id'      => $uid,
				'order'   => (int) ( $record['order'] ?? 0 ),
				'name'    => self::text( $record['name'] ?? '', $lang ),
				'address' => $address,
				'href'    => self::path( '/showrooms/' . (string) ( $record['slug'] ?? $uid ), $lang ),
				'phones'  => $phones,
			);
		}
		usort(
			$showrooms,
			static function ( $a, $b ) {
				return array( $a['order'], $a['id'] ) <=> array( $b['order'], $b['id'] );
			}
		);

		// The consent line without the Privacy page's link while there is no such page (enquiry-consent.ts).
		$consent = self::text( $settings['enquiry']['consent'] ?? '', $lang );
		$consent = trim( (string) preg_replace( '/ {2,}/', ' ', str_replace( array( ' ({privacy})', '{privacy}' ), '', $consent ) ) );

		$spaces = array();
		foreach ( (array) ( $menu['spaces']['links'] ?? array() ) as $space ) {
			if ( is_array( $space ) && preg_match( '/^[a-z0-9]+(?:-[a-z0-9]+)*$/', (string) ( $space['space'] ?? '' ) ) ) {
				$spaces[] = array(
					'href'  => self::path( '/spaces/' . $space['space'], $lang ),
					'words' => (string) ( $space['words'] ?? '' ),
				);
			}
		}
		$library = array();
		foreach ( (array) ( $menu['library']['links'] ?? array() ) as $link ) {
			$link = self::page_link( $link, $lang );
			if ( null !== $link ) {
				$library[] = $link;
			}
		}
		$footer = array();
		foreach ( (array) ( $frame['footer'] ?? array() ) as $column ) {
			$links = array();
			foreach ( (array) ( $column['links'] ?? array() ) as $link ) {
				if ( ! empty( $link['categories'] ) ) {
					$links[] = array( 'kind' => 'categories' );
				} elseif ( ! empty( $link['showrooms'] ) ) {
					$links[] = array( 'kind' => 'showrooms' );
				} elseif ( ! empty( $link['web'] ) ) {
					$links[] = array( 'kind' => 'web' );
				} else {
					$page = self::page_link( $link, $lang );
					if ( null !== $page ) {
						$links[] = array( 'kind' => 'page' ) + $page;
					}
				}
			}
			$footer[] = array(
				'words' => (string) ( $column['words'] ?? '' ),
				'links' => $links,
			);
		}

		return array(
			'home'       => self::path( '/', $lang ),
			'categories' => $categories,
			'columns'    => $columns,
			'pictures'   => $pictures,
			'showrooms'  => array_map(
				static function ( $room ) {
					unset( $room['order'] );
					return $room;
				},
				$showrooms
			),
			'email'      => (string) ( $settings['company']['email'] ?? '' ),
			'company'    => self::text( $settings['company']['name'] ?? '', $lang ),
			'web'        => (string) ( $settings['company']['web'] ?? '' ),
			'consent'    => $consent,
			'menu'       => array(
				'allProducts' => self::page_link( $menu['allProducts'] ?? null, $lang ),
				'library'     => array(
					'words' => (string) ( $menu['library']['words'] ?? '' ),
					'links' => $library,
				),
				'spaces'      => array(
					'words' => (string) ( $menu['spaces']['words'] ?? '' ),
					'links' => $spaces,
				),
				'showrooms'   => array( 'words' => (string) ( $menu['showrooms']['words'] ?? '' ) ),
				'enquiry'     => self::page_link( $menu['enquiry'] ?? null, $lang ),
			),
			'footer'     => $footer,
		);
	}
}
