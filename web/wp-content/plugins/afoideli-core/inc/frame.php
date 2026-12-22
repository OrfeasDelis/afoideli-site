<?php
/**
 * The frame's prepared data (D-119): what the theme's header menu, footer and enquiry contacts read on every page, made
 * by `wp afd import` (and `wp afd retire`, `wp afd frame build`) from the taxonomy, the showroom records, the records'
 * sub-categories and pictures, and content/site/navigation.json and settings.json (inc/frame-build.php). A request reads
 * the one option `afd_frame`, never a record: "The header, the menu, the footer and the search never load the catalogue"
 * (docs/rules/performance.md).
 *
 * The option holds, for each language, site paths (Greek at the root, English under /en) and the records' own words; the
 * theme turns paths into addresses and adds the interface words of its messages. Since D-120 it also holds the home
 * page's data (`home`: the categories as tiles, the opener's worlds, the spaces, the line of brands), by
 * the same fingerprint, so the home too reads no record at a request.
 *
 * @package afoideli-core
 */

defined( 'ABSPATH' ) || exit;

/** The revision of what the builder writes: a change to inc/frame-build.php that changes the data raises it (3: category assistance, D-123; 4: the v2 menu and footer, D-131; 5: the v2 home's slides and families, D-136; 7: no counts and no web address, D-217). */
const AFOIDELI_FRAME_ENGINE = 7;

/**
 * The prepared frame: { engine, fingerprint, built, langs: { el: {…}, en: {…} } }, or an empty array before the first
 * import.
 *
 * @return array
 */
function afoideli_frame_state(): array {
	$state = get_option( 'afd_frame', array() );
	return is_array( $state ) && AFOIDELI_FRAME_ENGINE === (int) ( $state['engine'] ?? 0 ) ? $state : array();
}

/**
 * The frame's data of a language, or null when the import has not prepared it.
 *
 * @param string $lang "el" or "en".
 * @return array|null { categories, columns, pictures, showrooms, email, company, consent, assist, menu, footer, home }
 */
function afoideli_frame_data( string $lang ): ?array {
	$state = afoideli_frame_state();
	$data  = $state['langs'][ $lang ] ?? null;
	return is_array( $data ) ? $data : null;
}

/**
 * The version of the prepared frame, for the addresses that carry it (the menu's route): its fingerprint's start.
 *
 * @return string
 */
function afoideli_frame_version(): string {
	return substr( (string) ( afoideli_frame_state()['fingerprint'] ?? '' ), 0, 16 );
}
