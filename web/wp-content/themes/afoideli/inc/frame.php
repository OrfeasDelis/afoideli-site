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
 * A line icon of the frame (D-131): drawn with the text's colour, hidden from assistive technology.
 *
 * @param string $name menu, search, list, close, next, plus, down, pin.
 * @return string
 */
function afoideli_frame_icon( $name ) {
	$paths = array(
		'menu'   => 'M1 8h22M1 16h22',
		'search' => 'M20 20l-5-5M17 10a7 7 0 1 1-14 0 7 7 0 1 1 14 0',
		'list'   => 'M5 3h14v18l-7-5-7 5z',
		'close'  => 'M4 4l16 16M20 4 4 20',
		'next'   => 'm9 5 7 7-7 7',
		'plus'   => 'M12 3v18M3 12h18',
		'down'   => 'm5 9 7 7 7-7',
		'pin'    => 'M19 10c0 5-7 12-7 12s-7-7-7-12a7 7 0 0 1 14 0M14.4 10a2.4 2.4 0 1 1-4.8 0 2.4 2.4 0 0 1 4.8 0',
	);
	return '<svg class="fx-icon fx-icon--' . esc_attr( $name ) . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="' . esc_attr( $paths[ $name ] ?? '' ) . '"/></svg>';
}

/**
 * A language link's accessible name: its visible code, then the language's name («EN · English»), so that the name a
 * voice user says, the code shown, is in the name (WCAG 2.5.3).
 *
 * @param string $lang   The page's language.
 * @param string $target The link's language.
 * @return string Plain text.
 */
function afoideli_frame_lang_name( $lang, $target ) {
	$key  = ucfirst( 'en' === $target ? 'en' : 'el' );
	$code = afoideli_word( $lang, 'tpl.header.langCode' . $key, '' );
	$name = afoideli_word( $lang, 'tpl.header.langName' . $key, '' );
	return '' !== $code && '' !== $name ? $code . ' · ' . $name : $code . $name;
}

/**
 * A word of the v2 menu as the prepared data holds it (D-131): its own text (navigation.json's `label`), or the
 * messages' word for its key.
 *
 * @param string $lang  "el" or "en".
 * @param mixed  $entry { text } or { words }.
 * @return string Plain text.
 */
function afoideli_frame_word( $lang, $entry ) {
	if ( ! is_array( $entry ) ) {
		return '';
	}
	if ( isset( $entry['text'] ) && is_string( $entry['text'] ) ) {
		return $entry['text'];
	}
	return afoideli_word( $lang, (string) ( $entry['words'] ?? '' ), '' );
}

/**
 * The menu (D-131): an accessible dialog drawn in the first HTML from the prepared data, as the merged design of #76
 * draws it. Two browse tabs, Category and Feel; the Category tab lists the featured categories that hold something,
 * each with its sub-category pages in a fold, then «More categories» with every other category (one that holds
 * nothing leads to its enquiry, D-120); the Feel tab lists the looks that hold a collection; the side holds the
 * navigation.json's side links and the saved list's button. Every destination is a plain link; core.js opens the
 * dialog, switches the tabs and closes it. Without script the footer carries the same destinations.
 *
 * @param string $lang "el" or "en".
 * @param array  $data The language's prepared data.
 * @return string HTML with the pack's address tokens.
 */
function afoideli_frame_menu_html( $lang, $data ) {
	$w        = static function ( $key ) use ( $lang ) {
		return afoideli_word( $lang, $key, '' );
	};
	$menu     = is_array( $data['menu'] ?? null ) ? $data['menu'] : array();
	$tabs     = is_array( $menu['tabs'] ?? null ) ? $menu['tabs'] : array();
	$prefix   = 'en' === $lang ? '/en' : '';
	$featured = (array) ( $data['featured'] ?? array() );
	$main     = array();
	$more     = array();
	foreach ( (array) ( $data['categories'] ?? array() ) as $category ) {
		if ( ! empty( $category['holds'] ) && in_array( (string) $category['id'], $featured, true ) ) {
			$main[ (string) $category['id'] ] = $category;
		} else {
			$more[] = $category;
		}
	}
	// The featured categories in navigation.json's order of them.
	$ordered = array();
	foreach ( $featured as $id ) {
		if ( isset( $main[ $id ] ) ) {
			$ordered[] = $main[ $id ];
		}
	}
	$go   = afoideli_frame_icon( 'next' );
	$rows = '';
	foreach ( $ordered as $category ) {
		$rows .= '<div class="fm-row"><a class="fm-cat" href="' . afoideli_frame_href( (string) $category['href'] ) . '"><span>' . afoideli_frame_text( (string) $category['label'] ) . '</span>' . $go . '</a>';
		$subs  = (array) ( $category['subs'] ?? array() );
		if ( array() !== $subs ) {
			$rows .= '<details class="fm-sub"><summary aria-label="' . esc_attr( $w( 'tpl.tabs.defaultLabel' ) . ' · ' . (string) $category['label'] ) . '">' . afoideli_frame_icon( 'plus' ) . '</summary><ul>';
			foreach ( $subs as $sub ) {
				$rows .= '<li><a href="' . afoideli_frame_href( (string) $sub['href'] ) . '">' . afoideli_frame_text( (string) $sub['label'] ) . '</a></li>';
			}
			$rows .= '</ul></details>';
		}
		$rows .= '</div>';
	}
	if ( array() !== $more ) {
		$rows .= '<details class="fm-more"><summary>' . afoideli_frame_text( afoideli_frame_word( $lang, $tabs['more'] ?? null ) ) . afoideli_frame_icon( 'plus' ) . '</summary><ul>';
		foreach ( $more as $category ) {
			$label = (string) $category['label'];
			if ( ! empty( $category['holds'] ) ) {
				$rows .= '<li><a href="' . afoideli_frame_href( (string) $category['href'] ) . '">' . afoideli_frame_text( $label ) . '</a></li>';
			} else {
				$rows .= '<li><a href="' . afoideli_frame_href( $prefix . '/contact' ) . '?type=info&amp;category=' . rawurlencode( (string) $category['id'] ) . '#enquiry" aria-label="' . esc_attr( str_replace( '{label}', $label, $w( 'site.listing.askUs' ) ) ) . '">' . afoideli_frame_text( $label ) . '<small>' . afoideli_frame_text( $w( 'ds.contact' ) ) . '</small></a></li>';
			}
		}
		$rows .= '</ul></details>';
	}

	$feel  = (array) ( $menu['feel'] ?? array() );
	$media = function_exists( 'afoideli_family_media_base' ) ? afoideli_family_media_base() : afoideli_media_base();
	$looks = '';
	foreach ( $feel as $entry ) {
		$picture = (string) ( $entry['picture'] ?? '' );
		$img     = '';
		if ( '' !== $picture && '' !== $media && str_starts_with( $picture, '/media/' ) ) {
			// The 320 px width every store picture has (D-121), for a 34 px thumbnail at any density.
			$img = '<img alt="" width="34" height="34" loading="lazy" decoding="async" src="' . esc_url( afoideli_picture_width_address( $media . $picture, 320 ) ) . '"/>';
		}
		$looks .= '<a class="fm-cat fm-look" href="' . afoideli_frame_href( (string) $entry['href'] ) . '">' . $img . '<span>' . afoideli_frame_text( (string) $entry['label'] ) . '</span>' . $go . '</a>';
	}

	$side = '';
	foreach ( (array) ( $menu['side'] ?? array() ) as $entry ) {
		$label = afoideli_frame_word( $lang, $entry );
		if ( 'saved' === ( $entry['kind'] ?? '' ) ) {
			$side .= '<button type="button" class="fm-saved" aria-haspopup="dialog">' . afoideli_frame_text( $label ) . ' (<span data-count="0">0</span>)</button>';
		} else {
			$side .= '<a href="' . afoideli_frame_href( (string) $entry['href'] ) . '">' . afoideli_frame_text( $label ) . '</a>';
		}
	}
	$email = (string) ( $data['email'] ?? '' );
	if ( '' !== $email ) {
		$side .= '<a class="fm-mail" href="mailto:' . esc_attr( $email ) . '">' . afoideli_frame_text( $email ) . '</a>';
	}

	$menu_word = $w( 'ds.menu' );
	$other     = 'en' === $lang ? 'el' : 'en';
	$tab       = static function ( $id, $label, $pressed ) {
		return '<button type="button" id="fm-tab-' . $id . '" aria-controls="fm-panel-' . $id . '" aria-pressed="' . ( $pressed ? 'true' : 'false' ) . '">' . afoideli_frame_text( $label ) . '</button>';
	};
	$tabs_html = '' !== $looks
		? '<div class="fm-tabs">' . $tab( 'category', afoideli_frame_word( $lang, $tabs['category'] ?? null ), true ) . $tab( 'feel', afoideli_frame_word( $lang, $tabs['feel'] ?? null ), false ) . '</div>'
		: '';
	return '<dialog id="menu-panel" class="fm" aria-label="' . esc_attr( $menu_word ) . '">'
		. '<div class="fm-head"><span aria-hidden="true">' . afoideli_frame_text( $menu_word ) . '</span><button type="button" class="fm-x" data-close aria-label="' . esc_attr( $w( 'ds.close' ) ) . '">' . afoideli_frame_icon( 'close' ) . '</button></div>'
		. '<div class="fm-layout"><nav class="fm-links" aria-label="' . esc_attr( $w( 'site.shell.menuLabel' ) ) . '">' . $tabs_html
		. '<div class="fm-panel" id="fm-panel-category" role="group" aria-labelledby="fm-tab-category">' . $rows . '</div>'
		. ( '' !== $looks ? '<div class="fm-panel" id="fm-panel-feel" role="group" aria-labelledby="fm-tab-feel" hidden>' . $looks . '</div>' : '' )
		. '</nav><nav class="fm-side" aria-label="' . esc_attr( $w( 'site.shell.library' ) ) . '">' . $side . '</nav></div>'
		. '<div class="fm-end"><a href="' . afoideli_frame_href( 'en' === $lang ? '/en' : '/' ) . '">' . afoideli_frame_text( $w( 'site.common.home' ) ) . '</a>'
		. '<a class="fh-lang" lang="' . $other . '" hreflang="' . $other . '" aria-label="' . esc_attr( afoideli_frame_lang_name( $lang, $other ) ) . '" href="%%ALT:' . $other . '%%">' . afoideli_frame_text( $w( 'tpl.header.langCode' . ucfirst( $other ) ) ) . '</a></div>'
		. '</dialog>';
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
 * @param string $variant "plain"; "over" for the transparent header over a full-viewport opener (D-131); "home" for the
 *                        current home: the plain header, and a footer without the showrooms its body already shows.
 * @return array
 */
function afoideli_frame_record( $lang, $variant = 'plain' ) {
	static $records = array();
	$lang    = 'en' === $lang ? 'en' : 'el';
	$variant = in_array( $variant, array( 'over', 'home' ), true ) ? $variant : 'plain';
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
