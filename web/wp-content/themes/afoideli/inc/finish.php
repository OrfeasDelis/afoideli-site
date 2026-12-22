<?php
/**
 * The site's finish and motion (D-213): one sheet and one script over every page, after the families' own, and the one
 * list that says which parts are on. Each word of the list switches one part of assets/css/finish.css and
 * assets/js/finish.js; taking a word out returns that part to what the page had before. Without this file the site is
 * as it was.
 *
 *   Look:   edges (one page margin), titles (one title and one trail), filters (choices on a line, not in boxes),
 *           footer (the products in columns), rooms (no second showrooms block on the pages about the showrooms),
 *           tall (collection cards at 4:5; off, since the cards were made shorter on purpose)
 *   Motion: pages (the photograph tapped becomes the next page's), open (how a page and Home's opener arrive),
 *           lay (a new picture is laid over the old one), photos (photographs are laid as they come into view),
 *           hover (cards, links and buttons), folds (folds and the menu), drift (photographs move slightly in their
 *           frames while the page scrolls; off)
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

const AFOIDELI_FINISH = 'edges titles filters footer rooms pages open lay photos hover folds';

/** The attribute of <html> the sheet and the script read. */
function afoideli_finish_attribute() {
	return ' data-afd-look="' . esc_attr( AFOIDELI_FINISH ) . '"';
}

/** The sheet and the script, after every other of the theme. */
function afoideli_finish_enqueue() {
	if ( ! afoideli_pack_ready() ) {
		return;
	}
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'afoideli-finish', $uri . '/assets/css/finish.css', array( 'afoideli-catalogue' ), afoideli_asset_version( 'assets/css/finish.css' ) );
	wp_enqueue_script(
		'afoideli-finish',
		$uri . '/assets/js/finish.js',
		array(),
		afoideli_asset_version( 'assets/js/finish.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => false,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'afoideli_finish_enqueue', 40 );

/**
 * The page's word that it takes part in the move from page to page. It stands in the page: a browser asks for it before
 * the first drawing, and read from the sheet it came too late now and then. A visitor who comes from another page of the
 * site also keeps that page on the screen until this one's opener is read, so that the photograph has somewhere to land; a
 * first visit waits for nothing.
 */
function afoideli_finish_move() {
	if ( afoideli_pack_ready() && in_array( 'pages', explode( ' ', AFOIDELI_FINISH ), true ) ) {
		echo "<style>@view-transition{navigation:auto}</style>\n";
		echo "<script>if(self.navigation?.activation?.from?.url&&!matchMedia('(prefers-reduced-motion: reduce)').matches){const l=document.createElement('link');l.rel='expect';l.href='#main';l.blocking='render';document.head.append(l)}</script>\n";
	}
}
add_action( 'wp_head', 'afoideli_finish_move', 1 );
