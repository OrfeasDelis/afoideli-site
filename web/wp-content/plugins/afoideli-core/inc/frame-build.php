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
 * components/pages/nav.ts, shell-data.ts and enquiry-live.ts built it. The home page's part (D-120) follows
 * navigation.json's `home` and reads the brand records too; its rules are written at home() below.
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
		'moodboards'  => '/moodboards',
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
			// The groups the menu shows under a category browsed by use (D-229) are the listing mapping's.
			wp_json_encode( self::lines() ),
		);
		return hash( 'sha256', implode( "\n", $parts ) . "\n" . $this->source->fingerprint( array( 'brand', 'collection', 'product', 'showroom' ) ) );
	}

	/**
	 * The categories and sub-categories the import wrote from content/taxonomy/categories.json, in the tree's order:
	 * id → { labels by language, subs: { sub → labels by language }, short: { sub → short names by language } (D-095) }.
	 *
	 * @return array
	 */
	public static function categories(): array {
		global $wpdb;
		$rows = $wpdb->get_results(
			"SELECT t.name, u.meta_value AS uid, l.meta_value AS lang, o.meta_value AS ord, s.meta_value AS short
			 FROM {$wpdb->terms} t
			 JOIN {$wpdb->term_taxonomy} x ON x.term_id = t.term_id AND x.taxonomy = 'afd_category'
			 JOIN {$wpdb->termmeta} u ON u.term_id = t.term_id AND u.meta_key = '_afd_uid'
			 JOIN {$wpdb->termmeta} l ON l.term_id = t.term_id AND l.meta_key = '_afd_lang'
			 LEFT JOIN {$wpdb->termmeta} o ON o.term_id = t.term_id AND o.meta_key = '_afd_order'
			 LEFT JOIN {$wpdb->termmeta} s ON s.term_id = t.term_id AND s.meta_key = '_afd_short'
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
			if ( is_string( $row->short ) && '' !== $row->short ) {
				$tree[ $parent ]['short'][ $sub ][ (string) $row->lang ] = $row->short;
			}
		}
		return array_filter(
			$tree,
			static function ( $entry ) {
				return isset( $entry['labels'] );
			}
		);
	}

	/** The groups of the categories browsed by use, from the one mapping that has them (AFOIDELI_LCAT_LINES, D-229). */
	private static function lines(): array {
		afoideli_listing_family( 'catalogue-category' );
		return defined( 'AFOIDELI_LCAT_LINES' ) ? AFOIDELI_LCAT_LINES : array();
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

	/**
	 * The categories with a place of their own whatever they hold (D-223): those a part of the menu or the home's
	 * families name. One that holds nothing in a language keeps its place and its address, which then answers with its
	 * enquiry (the theme's inc/category-enquiry.php).
	 *
	 * @param array $menu navigation.json's `frame.menu`.
	 * @return array<string, true>
	 */
	private static function placed( array $menu ): array {
		$ids = (array) ( $menu['featured'] ?? array() );
		foreach ( (array) ( $menu['groups'] ?? array() ) as $group ) {
			$ids = array_merge( $ids, (array) ( $group['categories'] ?? array() ) );
		}
		return array_fill_keys( array_map( 'strval', $ids ), true );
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
		$site     = is_array( $site ) ? $site : array();
		$frame    = is_array( $site['navigation']['frame'] ?? null ) ? $site['navigation']['frame'] : array();
		$settings = is_array( $site['settings'] ?? null ) ? $site['settings'] : array();
		$tree     = self::categories();
		$held     = $this->held( $lang );

		// The order: navigation.json's, of the categories the taxonomy holds; then those it adds, in its order.
		$named = array_values( array_filter( array_map( 'strval', (array) ( $frame['categories'] ?? array() ) ), static fn( $id ) => isset( $tree[ $id ] ) ) );
		$order = array_values( array_unique( array_merge( $named, array_keys( $tree ) ) ) );
		$pages = array_map( 'strval', (array) ( $frame['subPages'] ?? array() ) );
		$whole = array_map( 'strval', (array) ( $frame['allSubs'] ?? array() ) );
		$fixed = self::placed( is_array( $frame['menu'] ?? null ) ? $frame['menu'] : array() );

		// What is published in the language, by category and by category and sub-category (D-131): a category that holds
		// nothing goes under the menu's «More categories» and leads to its enquiry.
		$holds   = array();
		$where   = array();
		$ranges  = array();
		$kinds   = array();
		$lines   = self::lines();
		$grouped = array();
		foreach ( $this->source->records( 'collection' ) as $uid => $record ) {
			$category      = (string) ( $record['category'] ?? '' );
			$where[ $uid ] = $category;
			if ( '' === $category || ! $this->source->published( 'collection', $uid, $lang ) ) {
				continue;
			}
			// A category that only lists a collection filed elsewhere holds it too (D-228).
			$holds = array_fill_keys( afoideli_listing_categories( $record ), true ) + $holds;
			if ( in_array( 'mirrors', afoideli_listing_categories( $record ), true ) ) {
				$ranges[ $uid ] = afoideli_listing_mirror_kind( $record );
			}
		}
		foreach ( $this->source->records( 'product' ) as $uid => $record ) {
			if ( ! $this->source->published( 'product', $uid, $lang ) ) {
				continue;
			}
			$category = is_string( $record['category'] ?? null ) && '' !== $record['category'] ? $record['category'] : ( $where[ (string) ( $record['collection'] ?? '' ) ] ?? '' );
			if ( '' !== $category ) {
				$holds[ $category ] = true;
			}
			if ( 'mirrors' === $category ) {
				unset( $ranges[ (string) ( $record['collection'] ?? '' ) ] );
				$kinds[ afoideli_listing_mirror_kind( $record ) ] = true;
			}
			if ( isset( $lines[ $category ] ) ) {
				$grouped[ $category ][ afoideli_lcat_piece( $record, $category )['line'] ?? '' ] = true;
			}
		}
		// A collection without a model of its own is listed by its own kind; the empty key, no kind, names nothing below.
		$kinds = array_intersect_key( $kinds + array_fill_keys( $ranges, true ), AFOIDELI_LISTING_PIECES['mirrors'] );

		$categories = array();
		foreach ( $order as $id ) {
			$subs = array();
			if ( in_array( $id, $pages, true ) ) {
				foreach ( $tree[ $id ]['subs'] as $sub => $labels ) {
					if ( ( isset( $held[ $id ][ $sub ] ) || in_array( $id, $whole, true ) ) && '' !== (string) ( $labels[ $lang ] ?? '' ) ) {
						$subs[] = array(
							'id'    => (string) $sub,
							'label' => (string) $labels[ $lang ],
							'short' => (string) ( $tree[ $id ]['short'][ $sub ][ $lang ] ?? $labels[ $lang ] ),
							'href'  => self::path( '/categories/' . $id . '/' . $sub, $lang ),
							'holds' => isset( $held[ $id ][ $sub ] ),
						);
					}
				}
			}
			// The kinds of the mirrors (D-233): the listing's own, in its order, of what is published. One kind is no choice.
			if ( 'mirrors' === $id && count( $kinds ) > 1 ) {
				foreach ( array_intersect_key( AFOIDELI_LISTING_PIECES['mirrors'], $kinds ) as $kind => $words ) {
					$subs[] = array(
						'id'    => $kind,
						'label' => $words[ $lang ],
						'short' => $words[ $lang ],
						'href'  => self::path( '/categories/mirrors', $lang ) . '?line=' . $kind . '&view=products#browse',
						'holds' => true,
						'line'  => true,
					);
				}
			}
			// The groups that hold a published piece in the language, each a view of the category's one page (D-229).
			foreach ( $lines[ $id ] ?? array() as $line => $group ) {
				if ( isset( $grouped[ $id ][ $line ] ) ) {
					$subs[] = array(
						'id'    => (string) $line,
						'label' => (string) $group[ 'en' === $lang ? 'en' : 'el' ],
						'short' => (string) $group[ 'en' === $lang ? 'en' : 'el' ],
						'href'  => self::path( '/categories/' . $id, $lang ) . '?line=' . $line . '&view=products#browse',
						'holds' => true,
						'line'  => true,
					);
				}
			}
			$categories[] = array(
				'id'    => $id,
				'label' => (string) ( $tree[ $id ]['labels'][ $lang ] ?? $id ),
				'href'  => self::path( '/categories/' . $id, $lang ),
				'subs'  => $subs,
				'holds' => isset( $holds[ $id ] ),
				'fixed' => isset( $fixed[ $id ] ),
				'whole' => in_array( $id, $whole, true ),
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
			// The footer's showrooms (D-131): the record's email, map link and hours too, each left out when absent.
			$hours = array();
			foreach ( (array) ( $record['hours'] ?? array() ) as $row ) {
				$days = is_array( $row ) ? self::text( $row['days'] ?? '', $lang ) : '';
				$time = is_array( $row ) ? self::text( $row['time'] ?? '', $lang ) : '';
				if ( '' !== $days && '' !== $time ) {
					$hours[] = array(
						'days' => $days,
						'time' => $time,
					);
				}
			}
			$maps        = is_string( $record['maps'] ?? null ) && preg_match( '#^https://#', $record['maps'] ) ? $record['maps'] : '';
			$showrooms[] = array(
				'id'      => $uid,
				'order'   => (int) ( $record['order'] ?? 0 ),
				'name'    => self::text( $record['name'] ?? '', $lang ),
				'address' => $address,
				'href'    => self::path( '/showrooms/' . (string) ( $record['slug'] ?? $uid ), $lang ),
				'phones'  => $phones,
				'email'   => is_string( $record['email'] ?? null ) && is_email( $record['email'] ) ? $record['email'] : '',
				'maps'    => $maps,
				'hours'   => $hours,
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
		// The v2 menu (D-131): its fold's word, its parts by place (D-211), its side links.
		$word = static function ( $entry ) use ( $lang ): array {
			if ( is_array( $entry['label'] ?? null ) ) {
				return array( 'text' => self::text( $entry['label'], $lang ) );
			}
			return array( 'words' => (string) ( $entry['words'] ?? '' ) );
		};
		$tabs = array();
		foreach ( array( 'more', 'request' ) as $tab ) {
			if ( is_array( $menu['tabs'][ $tab ] ?? null ) ) {
				$tabs[ $tab ] = $word( $menu['tabs'][ $tab ] );
			}
		}
		$groups = array();
		foreach ( (array) ( $menu['groups'] ?? array() ) as $group ) {
			$groups[] = array(
				'label'      => self::text( $group['label'] ?? '', $lang ),
				'categories' => array_values( array_filter( array_map( 'strval', (array) ( $group['categories'] ?? array() ) ), static fn( $id ) => isset( $tree[ $id ] ) ) ),
			);
		}
		$side = array();
		foreach ( (array) ( $menu['side'] ?? array() ) as $entry ) {
			if ( ! empty( $entry['saved'] ) ) {
				$side[] = array( 'kind' => 'saved' ) + $word( $entry );
			} elseif ( isset( self::PAGES[ (string) ( $entry['page'] ?? '' ) ] ) ) {
				$side[] = array(
					'kind' => 'page',
					'href' => self::path( self::PAGES[ (string) $entry['page'] ], $lang ),
				) + $word( $entry );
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
				} elseif ( ! empty( $link['spaces'] ) ) {
					$links[] = array( 'kind' => 'spaces' );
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
			'featured'   => array_values( array_filter( array_map( 'strval', (array) ( $menu['featured'] ?? array() ) ), static fn( $id ) => isset( $tree[ $id ] ) ) ),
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
			'assist'     => array(
				'title' => self::text( $settings['assist']['title'] ?? '', $lang ),
				'body'  => self::text( $settings['assist']['body'] ?? '', $lang ),
			),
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
				'tabs'        => $tabs,
				'groups'      => $groups,
				'side'        => $side,
			),
			'footer'     => $footer,
			'home'       => $this->home( $lang, $categories, count( $showrooms ), $menu, is_array( $site['navigation']['home'] ?? null ) ? $site['navigation']['home'] : array() ),
		);
	}

	// ------------------------------------------------------------------------------------------------ the home (D-120)

	/**
	 * Two names in the listings' order (the Node site's `recommended`, lib/content/resolve/context.ts): case and accents
	 * left aside, so that the choice does not hang on a collation the host may lack.
	 */
	private static function name_key( string $name ): string {
		return strtolower( remove_accents( $name ) );
	}

	/** The listings' order of records: their `order` (none last), their Greek name, their id. */
	private static function by_order( array $a, array $b ): int {
		$order_a = is_int( $a['order'] ?? null ) ? $a['order'] : PHP_INT_MAX;
		$order_b = is_int( $b['order'] ?? null ) ? $b['order'] : PHP_INT_MAX;
		return array( $order_a, self::name_key( self::text( $a['name'] ?? '', 'el' ) ), (string) ( $a['id'] ?? '' ) )
			<=> array( $order_b, self::name_key( self::text( $b['name'] ?? '', 'el' ) ), (string) ( $b['id'] ?? '' ) );
	}

	/**
	 * A record's card picture in a language, as the home's tiles take it: its address as the record names it, its size,
	 * its description and caption; null without a file.
	 */
	private static function card( ?array $record, string $lang ): ?array {
		$card = is_array( $record['media']['card'] ?? null ) ? $record['media']['card'] : array();
		if ( ! is_string( $card['src'] ?? null ) || '' === $card['src'] ) {
			return null;
		}
		$image = array(
			'src'    => $card['src'],
			'width'  => (int) ( $card['width'] ?? 0 ),
			'height' => (int) ( $card['height'] ?? 0 ),
			'alt'    => self::text( $card['alt'] ?? '', $lang ),
		);
		$caption = self::text( $card['caption'] ?? '', $lang );
		if ( '' !== $caption ) {
			$image['caption'] = $caption;
		}
		if ( is_string( $card['position'] ?? null ) && '' !== $card['position'] ) {
			$image['position'] = $card['position'];
		}
		return $image;
	}

	/** @var array<string, array>|null A store picture's address → the record's entry for it, its rights cleared. */
	private $store_pictures = null;

	/**
	 * A picture of the store as a record holds it (D-136): its address, size and description in a language, from the
	 * first collection or product that names it with its rights cleared; null when none does.
	 *
	 * @param string $src  The picture's path, "/media/…".
	 * @param string $lang "el" or "en".
	 * @return array|null { src, width, height, alt }
	 */
	private function store_picture( string $src, string $lang ): ?array {
		if ( null === $this->store_pictures ) {
			$this->store_pictures = array();
			$walk                 = function ( $value ) use ( &$walk ) {
				if ( ! is_array( $value ) ) {
					return;
				}
				if ( is_string( $value['src'] ?? null ) && 'cleared' === ( $value['rights'] ?? '' ) && ! isset( $this->store_pictures[ $value['src'] ] ) ) {
					$this->store_pictures[ $value['src'] ] = $value;
				}
				foreach ( $value as $item ) {
					$walk( $item );
				}
			};
			foreach ( array( 'collection', 'product' ) as $type ) {
				foreach ( $this->source->records( $type ) as $record ) {
					$walk( $record );
				}
			}
		}
		$entry = $this->store_pictures[ $src ] ?? null;
		if ( null === $entry ) {
			return null;
		}
		return array(
			'src'    => $src,
			'width'  => (int) ( $entry['width'] ?? 0 ),
			'height' => (int) ( $entry['height'] ?? 0 ),
			'alt'    => self::text( $entry['alt'] ?? '', $lang ),
		);
	}

	/**
	 * The home page's data in one language (the Node site's components/templates/home/HomePage.tsx and the lists it read):
	 * the categories as tiles, the opener's worlds, the spaces, the line of brands and the three counts. The rules are
	 * navigation.json's `home` and `frame`; what is code here is how each is chosen:
	 *
	 * - a category holds something when a collection or a product of it is published in the language; those that hold
	 *   something come first, in the frame's order, then the rest, each leading to the enquiry preset for it
	 *   (categories.ts, categoryEntries);
	 * - a category's line names the brands of its published collections and of its published products of no collection,
	 *   in the order of the line of brands (brands.ts, categoryBrandLine);
	 * - its picture is the card of the collection the menu names (`frame.menu.pictures`, the pictures the pack's home
	 *   showed); else its first published collection's card in the listings' order whose rights are cleared, else its
	 *   first product's (getCategoryPhotograph); a category that holds nothing shows `home.pictures`' picture;
	 * - a space's line is its first three categories, its picture the first of its categories' own pictures by the rule
	 *   just named without the menu's choice (HomePage.tsx, spaceTiles, as the pack's home showed it);
	 * - the line of brands is the owner's brands in his order, then every other brand record in the listings' order; a
	 *   brand has a page when it has a record, and its logo may be drawn on the ink band unless its record says it cannot
	 *   (`logo.onInk`: brands.ts, lib/brand-logos.ts). Which logo file exists is the theme's to say.
	 *
	 * @param string $lang       "el" or "en".
	 * @param array  $categories The frame's categories of the language, in its order.
	 * @param int    $showrooms  How many showrooms are published in the language.
	 * @param array  $menu       navigation.json's `frame.menu`.
	 * @param array  $home       navigation.json's `home`.
	 * @return array
	 */
	private function home( string $lang, array $categories, int $showrooms, array $menu, array $home ): array {
		// What each category lists: its published collections and products, and its products of no collection.
		$collections = array();
		$products    = array();
		$brands_of   = array();
		$category_of = array();
		foreach ( $this->source->records( 'collection' ) as $uid => $record ) {
			$category             = (string) ( $record['category'] ?? '' );
			$category_of[ $uid ] = $category;
			if ( '' === $category || ! $this->source->published( 'collection', $uid, $lang ) ) {
				continue;
			}
			foreach ( afoideli_listing_categories( $record ) as $place ) {
				$collections[ $place ][]                          = $record;
				$brands_of[ $place ][ (string) $record['brand'] ] = true;
			}
		}
		foreach ( $this->source->records( 'product' ) as $uid => $record ) {
			if ( ! $this->source->published( 'product', $uid, $lang ) ) {
				continue;
			}
			$parent   = (string) ( $record['collection'] ?? '' );
			$category = is_string( $record['category'] ?? null ) && '' !== $record['category'] ? $record['category'] : ( $category_of[ $parent ] ?? '' );
			if ( '' === $category ) {
				continue;
			}
			$products[ $category ][] = $record;
			if ( '' === $parent ) {
				$brands_of[ $category ][ (string) ( $record['brand'] ?? '' ) ] = true;
			}
		}

		// The line of brands.
		$records = array();
		foreach ( $this->source->records( 'brand' ) as $uid => $record ) {
			$records[ $uid ] = $record;
		}
		$brands = array();
		foreach ( (array) ( $home['brands'] ?? array() ) as $name ) {
			$id            = sanitize_title( remove_accents( (string) $name ) );
			$brands[ $id ] = array(
				'id'   => $id,
				'name' => (string) $name,
			);
		}
		$others = array_filter(
			$records,
			static fn( $record, $uid ) => ! isset( $brands[ $uid ] ) && ! str_contains( self::text( $record['name'] ?? '', 'el' ), '[PLACEHOLDER]' ),
			ARRAY_FILTER_USE_BOTH
		);
		uasort( $others, array( self::class, 'by_order' ) );
		foreach ( $others as $uid => $record ) {
			$brands[ $uid ] = array(
				'id'   => (string) $uid,
				'name' => self::text( $record['name'] ?? '', $lang ),
			);
		}
		foreach ( $brands as $id => $brand ) {
			if ( isset( $records[ $id ] ) ) {
				$brands[ $id ]['href'] = self::path( '/brands/' . (string) ( $records[ $id ]['slug'] ?? $id ), $lang );
			}
			$brands[ $id ]['ink'] = false !== ( $records[ $id ]['logo']['onInk'] ?? true );
		}

		// A category's own picture: its first collection's card in the listings' order whose rights are cleared, else its
		// first product's.
		$own = function ( string $id ) use ( $collections, $products, $lang, $home ): ?array {
			$cleared = static fn( $record ) => 'cleared' === ( $record['media']['card']['rights'] ?? '' ) && null !== self::card( $record, $lang );
			foreach ( array( $collections[ $id ] ?? array(), $products[ $id ] ?? array() ) as $list ) {
				usort( $list, array( self::class, 'by_order' ) );
				foreach ( $list as $record ) {
					if ( $cleared( $record ) ) {
						return self::card( $record, $lang );
					}
				}
			}
			return null;
		};
		$fallback = function ( string $id ) use ( $home, $lang ): ?array {
			$picture = is_array( $home['pictures'][ $id ] ?? null ) ? $home['pictures'][ $id ] : null;
			if ( null === $picture || ! is_string( $picture['src'] ?? null ) ) {
				return null;
			}
			$image = array(
				'src'    => $picture['src'],
				'width'  => (int) ( $picture['width'] ?? 0 ),
				'height' => (int) ( $picture['height'] ?? 0 ),
				'alt'    => self::text( $picture['alt'] ?? '', $lang ),
			);
			if ( is_string( $picture['position'] ?? null ) ) {
				$image['position'] = $picture['position'];
			}
			// What the category's own page says beside it while it holds nothing (D-223).
			if ( is_array( $picture['credit'] ?? null ) ) {
				$image['credit'] = $picture['credit'];
			}
			if ( is_array( $picture['lead'] ?? null ) ) {
				$image['lead'] = self::text( $picture['lead'], $lang );
			}
			return $image;
		};

		$held     = array();
		$empty    = array();
		$pictures = array();
		foreach ( $categories as $category ) {
			$id     = $category['id'];
			$holds  = isset( $collections[ $id ] ) || isset( $products[ $id ] );
			$line   = array();
			foreach ( $brands as $brand ) {
				if ( isset( $brands_of[ $id ][ $brand['id'] ] ) ) {
					$line[] = $brand['name'];
				}
			}
			$image = null;
			if ( $holds ) {
				$named = (string) ( $menu['pictures'][ $id ] ?? '' );
				$named = '' !== $named ? $this->source->record( 'collection', $named ) : null;
				$image = is_array( $named ) && $id === ( $named['category'] ?? null ) ? self::card( $named, $lang ) : null;
				$pictures[ $id ] = $own( $id );
				$image           = $image ?? $pictures[ $id ];
			} else {
				$pictures[ $id ] = $fallback( $id );
				$image           = $pictures[ $id ];
			}
			$entry = array(
				'id'    => $id,
				'label' => $category['label'],
				'href'  => $holds || $category['fixed'] ? $category['href'] : self::path( '/contact', $lang ) . '?type=info&category=' . rawurlencode( $id ) . '#enquiry',
				'line'  => implode( ' · ', $line ),
				'image' => $image,
			);
			if ( $holds ) {
				$held[] = $entry;
			} else {
				$empty[] = $entry;
			}
		}
		$tiles = array_merge( $held, $empty );
		$by_id = array_column( $tiles, null, 'id' );

		$worlds = array();
		foreach ( (array) ( $home['worlds'] ?? array() ) as $world ) {
			$entry = $by_id[ (string) ( $world['category'] ?? '' ) ] ?? null;
			if ( null === $entry ) {
				continue;
			}
			$item = array(
				'id'    => $entry['id'],
				'label' => $entry['label'],
				'href'  => $entry['href'],
			);
			$picture = is_string( $world['picture'] ?? null ) ? $world['picture'] : '';
			if ( str_starts_with( $picture, '/media/' ) ) {
				// A store picture: its record's description, size and rights (D-136); else the category's own.
				$item['image'] = $this->store_picture( $picture, $lang ) ?? $entry['image'];
			} elseif ( '' !== $picture ) {
				$item['picture'] = $picture;
				$item['words']   = (string) ( $world['words'] ?? '' );
			} else {
				$item['image'] = $entry['image'];
			}
			$worlds[] = $item;
		}

		// The product families (D-136): every featured category, in the menu's order, whether it holds something in the
		// language or not (D-223), each with the picture navigation.json names (a store picture a record holds with its
		// rights cleared, or a theme picture), else its own tile's, else none: the tile is then its name on paper.
		$families = array();
		foreach ( array_map( 'strval', (array) ( $menu['featured'] ?? array() ) ) as $id ) {
			$entry = $by_id[ $id ] ?? null;
			if ( null === $entry ) {
				continue;
			}
			$item    = array(
				'id'    => $id,
				'label' => $entry['label'],
				'href'  => $entry['href'],
				'holds' => isset( $collections[ $id ] ) || isset( $products[ $id ] ),
			);
			$picture = is_string( $home['families'][ $id ] ?? null ) ? $home['families'][ $id ] : '';
			if ( str_starts_with( $picture, '/media/' ) ) {
				$item['image'] = $this->store_picture( $picture, $lang ) ?? $entry['image'];
			} elseif ( '' !== $picture ) {
				$item['picture'] = $picture;
			} else {
				$item['image'] = $entry['image'];
			}
			$families[] = $item;
		}

		$spaces = array();
		foreach ( (array) ( $home['spaces'] ?? array() ) as $space ) {
			$ids   = array_values( array_filter( array_map( 'strval', (array) ( $space['categories'] ?? array() ) ), static fn( $id ) => isset( $by_id[ $id ] ) ) );
			$image = null;
			foreach ( $ids as $id ) {
				if ( null !== ( $pictures[ $id ] ?? null ) ) {
					$image = $pictures[ $id ];
					break;
				}
			}
			$spaces[] = array(
				'id'    => 'space-' . (string) ( $space['space'] ?? '' ),
				'words' => (string) ( $space['words'] ?? '' ),
				'href'  => self::path( '/spaces/' . (string) ( $space['space'] ?? '' ), $lang ),
				'line'  => implode( ' · ', array_map( static fn( $id ) => $by_id[ $id ]['label'], array_slice( $ids, 0, 3 ) ) ),
				'image' => $image,
			);
		}

		return array(
			'categories' => $tiles,
			'worlds'     => $worlds,
			'families'   => $families,
			'spaces'     => $spaces,
			'brands'     => array_values( $brands ),
			'counts'     => array(
				'showrooms'  => $showrooms,
				'categories' => count( $tiles ),
				'brands'     => count( $brands ),
			),
		);
	}
}
