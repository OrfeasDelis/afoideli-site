<?php
/**
 * The site's frame (D-119): the header, the menu's data, the footer, the saved list's drawer and the toast, drawn by the
 * theme from the frame's prepared data (the plugin's inc/frame.php: what `wp afd import` prepares from the taxonomy, the
 * showroom records and content/site/) and the interface words of the messages. It answers in the shape of the pack's
 * /__frame record, so that every page prints it as it printed the pack's: the pack's pages (afoideli_pack_page()), the
 * families built from the records (afoideli_family_page()) and WordPress's own pages (header.php, footer.php). The
 * pack's /__frame record and its fragments are no longer read.
 *
 * WordPress's own pages in the site's frame (SPEC.md, section 6, step 4): the page's title and content are set the way
 * the site sets a page of text (its /credits page: the page hero with the breadcrumb, then the content in the page's
 * column), and assets/css/wp-content.css styles what the block editor writes.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/**
 * A text of the frame as the Node site's React printed text: &, < and > escaped, quotes as they are.
 *
 * @param string $text Plain text.
 * @return string
 */
function afoideli_frame_text( $text ) {
	return htmlspecialchars( (string) $text, ENT_NOQUOTES | ENT_SUBSTITUTE, 'UTF-8' );
}

/**
 * A site path as the pack's address token, its fragment kept after it: "/contact#enquiry" becomes
 * "%%URL:/contact%%#enquiry", which afoideli_render() turns into the address.
 *
 * @param string $site_path A path of the site, as the prepared data holds it.
 * @return string
 */
function afoideli_frame_href( $site_path ) {
	$site_path = (string) $site_path;
	$hash      = '';
	$at        = strpos( $site_path, '#' );
	if ( false !== $at ) {
		$hash      = substr( $site_path, $at );
		$site_path = substr( $site_path, 0, $at );
	}
	if ( '' === $site_path ) {
		$site_path = '/';
	}
	if ( ! preg_match( '#^/[A-Za-z0-9/_.-]*$#', $site_path ) ) {
		return esc_attr( $site_path . $hash );
	}
	return '%%URL:' . $site_path . '%%' . esc_attr( $hash );
}

/**
 * The frame's prepared data of a language, or an empty array when the plugin has not prepared it (a site not imported
 * yet: the header still prints, the footer's lists are empty, and `wp afd verify` says why).
 *
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_frame_prepared( $lang ) {
	$data = function_exists( 'afoideli_frame_data' ) ? afoideli_frame_data( (string) $lang ) : null;
	return is_array( $data ) ? $data : array();
}

/**
 * The frame of a language, in the shape of the pack's /__frame record: key, lang, status, head (the Greek logo's
 * preload, as the pack's frame had), css, pre (the page's wrapper, the skip link and the header), main (the opening
 * <main>), post (the footer, the drawer, the toast), islands.
 *
 * @param string $lang    "el" or "en".
 * @param string $variant "plain", or "over" for the light header over the home's opener photograph (FrameNav.tsx).
 * @return array
 */
function afoideli_frame_record( $lang, $variant = 'plain' ) {
	static $records = array();
	$lang    = 'en' === $lang ? 'en' : 'el';
	$variant = 'over' === $variant ? 'over' : 'plain';
	if ( isset( $records[ $lang . ' ' . $variant ] ) ) {
		return $records[ $lang . ' ' . $variant ];
	}
	$vars = array(
		'afoideli_frame_lang'    => $lang,
		'afoideli_frame_variant' => $variant,
		'afoideli_frame_data'    => afoideli_frame_prepared( $lang ),
	);
	$records[ $lang . ' ' . $variant ] = array(
		'key'     => '/__frame',
		'lang'    => $lang,
		'status'  => 200,
		'head'    => array(
			'title'       => null,
			'description' => null,
			'canonical'   => null,
			'alternates'  => array(),
			'og'          => array(),
			// The Greek lockup is a picture the first screen shows; the English one an SVG the pack did not preload.
			'preload'     => 'en' === $lang ? array() : array(
				array(
					'as'   => 'image',
					'href' => '%%THEME%%/assets/img/floor-bath/' . ( 'over' === $variant ? 'logo-white.png' : 'logo-black.png' ),
				),
			),
		),
		'css'     => array( 'site' ),
		'pre'     => afoideli_frame_view( 'frame-header', $vars ),
		'main'    => '<main id="main" class="site-main" data-afd="EnquirySiteProvider" data-afd-i="0">',
		'post'    => afoideli_frame_view( 'frame-footer', $vars ),
		'islands' => new \stdClass(),
	);
	return $records[ $lang . ' ' . $variant ];
}

/**
 * A view of the frame printed to a string.
 *
 * @param string $afoideli_frame_view_name The view's name in views/, without ".php".
 * @param array  $afoideli_frame_view_vars Variable name → value.
 * @return string
 */
function afoideli_frame_view( $afoideli_frame_view_name, $afoideli_frame_view_vars ) {
	ob_start();
	extract( $afoideli_frame_view_vars ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- the view's own names, set here.
	include get_template_directory() . '/views/' . $afoideli_frame_view_name . '.php';
	return (string) ob_get_clean();
}

/**
 * The enquiry contacts of a language (EnquirySiteProvider's contacts, enquiry-live.ts): each showroom's name and phones,
 * and the company's email address. Null when nothing is prepared.
 *
 * @param string $lang "el" or "en".
 * @return array|null { showrooms: [ { showroom, phones: [ { href, label } ] } ], email: { href, label } }
 */
function afoideli_frame_contacts( $lang ) {
	$data = afoideli_frame_prepared( $lang );
	if ( array() === $data ) {
		return null;
	}
	$rooms = array();
	foreach ( (array) ( $data['showrooms'] ?? array() ) as $room ) {
		$rooms[] = array(
			'showroom' => (string) $room['name'],
			'phones'   => array_values( (array) $room['phones'] ),
		);
	}
	$contacts = array( 'showrooms' => $rooms );
	$email    = (string) ( $data['email'] ?? '' );
	if ( '' !== $email ) {
		$contacts['email'] = array(
			'href'  => 'mailto:' . $email,
			'label' => $email,
		);
	}
	return $contacts;
}

/**
 * What the menu panel and the enquiry forms' scripts read of the frame, in the shape the pack's data/shell-<lang>.json
 * had for them (FrameNav.menu, EnquirySiteProvider.value): site paths for the scripts to turn into addresses, the
 * records' and the messages' words, the menu's pictures as the picture store's addresses.
 *
 * @param string $lang "el" or "en".
 * @return array
 */
function afoideli_frame_shell( $lang ) {
	$lang = 'en' === $lang ? 'en' : 'el';
	$data = afoideli_frame_prepared( $lang );
	$w    = static function ( $key ) use ( $lang ) {
		return afoideli_word( $lang, (string) $key, '' );
	};
	$link = static function ( $entry ) use ( $w ) {
		return is_array( $entry ) ? array(
			'href'  => (string) ( $entry['href'] ?? '' ),
			'label' => $w( $entry['words'] ?? '' ),
		) : null;
	};
	$menu       = is_array( $data['menu'] ?? null ) ? $data['menu'] : array();
	$categories = array();
	foreach ( (array) ( $data['categories'] ?? array() ) as $category ) {
		$categories[ (string) $category['id'] ] = $category;
	}
	$columns = array();
	foreach ( (array) ( $data['columns'] ?? array() ) as $column ) {
		$groups = array();
		foreach ( (array) $column as $id ) {
			if ( ! isset( $categories[ $id ] ) ) {
				continue;
			}
			$groups[] = array(
				'id'    => (string) $id,
				'title' => array(
					'href'  => (string) $categories[ $id ]['href'],
					'label' => (string) $categories[ $id ]['label'],
				),
				'links' => array_map(
					static function ( $sub ) {
						return array(
							'href'  => (string) $sub['href'],
							'label' => (string) $sub['label'],
						);
					},
					(array) $categories[ $id ]['subs']
				),
			);
		}
		$columns[] = $groups;
	}
	$media    = afoideli_media_base();
	$pictures = array();
	foreach ( (array) ( $data['pictures'] ?? array() ) as $id => $src ) {
		$pictures[ (string) $id ] = str_starts_with( (string) $src, '/media/' ) && '' !== $media ? $media . $src : (string) $src;
	}
	$rooms = array();
	foreach ( (array) ( $data['showrooms'] ?? array() ) as $room ) {
		$rooms[] = array(
			'href'  => (string) $room['href'],
			'label' => (string) $room['name'] . ' ↗',
		);
	}
	$consent = (string) ( $data['consent'] ?? '' );
	return array(
		'FrameNav'            => array(
			'menu' => array(
				'allProducts'    => $link( $menu['allProducts'] ?? null ),
				'columns'        => $columns,
				'library'        => array(
					'title' => $w( $menu['library']['words'] ?? '' ),
					'links' => array_map( $link, (array) ( $menu['library']['links'] ?? array() ) ),
				),
				'spaces'         => array(
					'title' => $w( $menu['spaces']['words'] ?? '' ),
					'links' => array_map( $link, (array) ( $menu['spaces']['links'] ?? array() ) ),
				),
				'showrooms'      => array(
					'title' => $w( $menu['showrooms']['words'] ?? '' ),
					'links' => $rooms,
				),
				'enquiry'        => $link( $menu['enquiry'] ?? null ),
				'categoryImages' => (object) $pictures,
			),
		),
		'EnquirySiteProvider' => array(
			'value' => array(
				'contacts' => afoideli_frame_contacts( $lang ),
				'consent'  => '' !== $consent ? array( $consent ) : array(),
			),
		),
	);
}

/**
 * GET /wp-json/afd/v1/frame?lang=el: the menu's and the enquiry forms' data of a language (afoideli_frame_shell()),
 * which core.js asks for when the menu is first opened or a form first needs the contacts. Public and the same for every
 * visitor; its address carries the prepared frame's version, so a page cache may keep it.
 */
function afoideli_frame_routes() {
	register_rest_route(
		'afd/v1',
		'/frame',
		array(
			'methods'             => 'GET',
			'permission_callback' => '__return_true',
			'args'                => array(
				'lang' => array( 'type' => 'string' ),
				'v'    => array( 'type' => 'string' ),
			),
			'callback'            => static function ( $request ) {
				$lang     = 'en' === $request->get_param( 'lang' ) ? 'en' : 'el';
				$response = new WP_REST_Response( afoideli_frame_shell( $lang ) );
				$response->header( 'Cache-Control', 'public, max-age=300, s-maxage=3600' );
				return $response;
			},
		)
	);
}
add_action( 'rest_api_init', 'afoideli_frame_routes' );

/**
 * The address the scripts ask the menu's data from, with the prepared frame's version.
 *
 * @param string $lang "el" or "en".
 * @return string
 */
function afoideli_frame_route( $lang ) {
	$version = function_exists( 'afoideli_frame_version' ) ? afoideli_frame_version() : '';
	return add_query_arg(
		array_filter(
			array(
				'lang' => 'en' === $lang ? 'en' : 'el',
				'v'    => $version,
			)
		),
		rest_url( 'afd/v1/frame' )
	);
}

/**
 * The frame of the request's language, as WordPress's own pages print it (header.php, footer.php).
 *
 * @return array The frame's record (afoideli_frame_record()).
 */
function afoideli_frame() {
	static $frame = null;
	if ( null === $frame ) {
		$frame = afoideli_frame_record( afoideli_lang(), 'plain' );
	}
	return $frame;
}

/**
 * Prints the page hero of a WordPress page as the site's PageHero prints it (components/templates/PageHero.tsx): the
 * breadcrumb (Home, then the page), then the title. With a kicker it takes the three-part grid the site gives a page
 * with one (its Credits page: kicker, title, deck); without, the stack the site gives its page of running text (its
 * Privacy page: title, then the deck under it), the arrangement that holds on a phone.
 *
 * @param string $title  The title, HTML allowed in a post title (it is filtered with wp_kses_post()).
 * @param string $kicker A short label over the title (plain text), or "".
 * @param string $deck   A short text beside or under the title (plain text), or "".
 */
function afoideli_wp_hero( $title, $kicker = '', $deck = '' ) {
	$lang    = afoideli_lang();
	$home    = afoideli_url( 'en' === $lang ? '/en' : '/' );
	$title   = wp_kses_post( $title );
	$grid    = '' !== $kicker;
	$section = $grid ? 'page-hero fb-page-hero' : 'contact-intro fb-page-hero fb-page-hero--stack';
	$inner   = $grid ? 'page-hero-grid fb-page-hero__grid' : 'fb-page-hero__stack';
	?>
<section class="<?php echo esc_attr( $section ); ?>"><div class="shell"><nav class="crumb" aria-label="<?php echo esc_attr( afoideli_word( $lang, 'site.shell.breadcrumb', 'en' === $lang ? 'Breadcrumb' : 'Διαδρομή πλοήγησης' ) ); ?>"><ol><li class="crumb-parent"><a href="<?php echo esc_url( $home ); ?>"><?php echo esc_html( afoideli_word( $lang, 'site.common.home', 'en' === $lang ? 'Home' : 'Αρχική' ) ); ?></a></li><li aria-current="page"><span><?php echo $title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- filtered above. ?></span></li></ol></nav><div class="<?php echo esc_attr( $inner ); ?>">
	<?php if ( $grid ) : ?>
<p class="kicker"><?php echo esc_html( $kicker ); ?></p>
	<?php endif; ?>
<h1><?php echo $title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- filtered above. ?></h1>
	<?php if ( '' !== $deck ) : ?>
<div class="fb-page-hero__deck"><p><?php echo esc_html( $deck ); ?></p></div>
	<?php endif; ?>
</div></div></section>
	<?php
}

/**
 * The title of the WordPress view being shown (an archive, the posts page, a search), for its hero.
 *
 * @return string
 */
function afoideli_wp_view_title() {
	if ( is_home() && ! is_front_page() ) {
		return single_post_title( '', false );
	}
	if ( is_archive() ) {
		return get_the_archive_title();
	}
	if ( is_search() ) {
		return get_search_query();
	}
	return get_bloginfo( 'name' );
}

/**
 * Prints the posts of the current WordPress query as a list: date, title as a link, excerpt; then the pagination.
 */
function afoideli_wp_list() {
	?>
<div class="ad-wrap"><div class="afoideli-wp afoideli-wp--list">
	<?php
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();
			?>
<article <?php post_class( 'afoideli-wp-entry' ); ?>>
<p class="kicker"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
<h2 class="ad-h3"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
<div class="afoideli-wp-excerpt"><?php the_excerpt(); ?></div>
</article>
			<?php
		}
		the_posts_pagination();
	}
	?>
</div></div>
	<?php
}
