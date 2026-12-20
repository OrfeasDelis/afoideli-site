<?php
/**
 * The Moodboards page's own rules that need no WordPress (the theme's inc/moodboards.php, D-146): which pages of the
 * catalogue may be indexed. The stage is added by the shared base (inc/family.php): nothing is indexed before
 * production.
 */

if ( ! function_exists( 'afoideli_family_register' ) ) {
	/** The shared base's registration: not under test here. */
	function afoideli_family_register() {}
}
require_once dirname( AFOIDELI_CORE_DIR, 2 ) . '/themes/afoideli/inc/moodboards.php';

return array(
	'the list and its later pages are indexable; a filtered or empty page never is' => static function () {
		afd_same( true, afoideli_mbpage_indexable( false, 180 ) );
		afd_same( false, afoideli_mbpage_indexable( true, 180 ) );
		afd_same( false, afoideli_mbpage_indexable( false, 0 ) );
	},
);
