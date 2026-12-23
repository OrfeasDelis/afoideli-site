<?php
/**
 * The pack: the site's pages, shared fragments and data, exported from the Node site into data/ (SPEC.md, section 3).
 *
 * Every read is checked. Whatever is missing, truncated, not JSON or of another format is recorded as a problem
 * (afoideli_pack_problems(), shown to administrators as a notice) and answered with null; nothing here raises an error
 * that could stop WordPress. A file name is never built from a request: keys only select entries of the index arrays,
 * and the files read are the fixed names below.
 *
 * @package afoideli
 */

defined( 'ABSPATH' ) || exit;

/** The pack format this theme reads (manifest.json's `format`). */
const AFOIDELI_PACK_FORMAT = 1;

/** The site's languages: Greek at the root, English under /en. */
const AFOIDELI_LANGS = array( 'el', 'en' );

/**
 * The folder that holds the pack.
 *
 * @return string Absolute path, no trailing slash.
 */
function afoideli_data_dir() {
	return get_template_directory() . '/data';
}

/**
 * Records a problem with the pack, once.
 *
 * @param string|null $message A sentence for administrators; null only reads the list.
 * @return string[] The problems met so far in this request.
 */
function afoideli_pack_problem( $message = null ) {
	static $problems = array();
	if ( is_string( $message ) && '' !== $message && ! in_array( $message, $problems, true ) ) {
		$problems[] = $message;
	}
	return $problems;
}

/**
 * The problems with the pack met so far in this request.
 *
 * @return string[]
 */
function afoideli_pack_problems() {
	return afoideli_pack_problem();
}

/**
 * Decodes JSON, answering null for anything that is not valid JSON.
 *
 * @param mixed $json  The text.
 * @param bool  $assoc Objects as arrays (true) or as stdClass (false).
 * @return mixed The value, or null.
 */
function afoideli_json_decode( $json, $assoc ) {
	if ( ! is_string( $json ) || '' === $json ) {
		return null;
	}
	try {
		return json_decode( $json, $assoc, 512, JSON_THROW_ON_ERROR );
	} catch ( \JsonException $error ) {
		return null;
	}
}

/**
 * A path inside the theme named by the manifest, checked: letters, digits, dot, dash, underscore and slashes, no
 * parent segment. A bare name is taken inside $folder; a path that starts with "assets/" is taken as it is.
 *
 * @param mixed  $file   The name the manifest gives.
 * @param string $folder The folder a bare name lives in, relative to the theme, e.g. "assets/css".
 * @return string|null The path relative to the theme, or null when it is not acceptable.
 */
function afoideli_theme_file( $file, $folder ) {
	if ( ! is_string( $file ) || '' === $file || ! preg_match( '#^[A-Za-z0-9._/-]+$#', $file ) ) {
		return null;
	}
	$file = ltrim( $file, '/' );
	if ( in_array( '..', explode( '/', $file ), true ) ) {
		return null;
	}
	return str_starts_with( $file, 'assets/' ) ? $file : $folder . '/' . $file;
}

/**
 * The manifest, read once per request and checked (SPEC.md, section 3).
 *
 * @return array|null Normalised manifest, or null when the pack cannot be used.
 */
function afoideli_manifest() {
	static $manifest = false;
	if ( false !== $manifest ) {
		return $manifest;
	}
	$manifest = null;

	$dir = afoideli_data_dir();
	if ( ! is_dir( $dir ) ) {
		afoideli_pack_problem( __( 'The theme\'s data folder (data/) is missing.', 'afoideli' ) );
		return null;
	}
	$file = $dir . '/manifest.json';
	if ( ! is_file( $file ) || ! is_readable( $file ) ) {
		afoideli_pack_problem( __( 'data/manifest.json is missing.', 'afoideli' ) );
		return null;
	}
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file of the theme.
	$data = afoideli_json_decode( file_get_contents( $file ), true );
	if ( ! is_array( $data ) ) {
		afoideli_pack_problem( __( 'data/manifest.json is not valid JSON.', 'afoideli' ) );
		return null;
	}
	if ( ! isset( $data['format'] ) || AFOIDELI_PACK_FORMAT !== $data['format'] ) {
		afoideli_pack_problem(
			sprintf(
				/* translators: 1: the pack's format, 2: the format this theme reads. */
				__( 'data/manifest.json is of format %1$s; this version of the theme reads format %2$s.', 'afoideli' ),
				isset( $data['format'] ) && is_scalar( $data['format'] ) ? (string) $data['format'] : '?',
				AFOIDELI_PACK_FORMAT
			)
		);
		return null;
	}

	$site  = isset( $data['site'] ) && is_array( $data['site'] ) ? $data['site'] : array();
	$media = isset( $data['mediaBase'] ) && is_string( $data['mediaBase'] ) ? rtrim( $data['mediaBase'], '/' ) : '';
	if ( '' !== $media && ! preg_match( '#^https://[A-Za-z0-9.-]+(?::[0-9]+)?$#', $media ) ) {
		afoideli_pack_problem( __( 'data/manifest.json names a picture store that is not an https origin; pictures from the store are left out.', 'afoideli' ) );
		$media = '';
	}

	$css = array();
	foreach ( isset( $data['css'] ) && is_array( $data['css'] ) ? $data['css'] : array() as $sheet ) {
		$id   = is_array( $sheet ) && isset( $sheet['id'] ) && is_string( $sheet['id'] ) ? $sheet['id'] : null;
		$path = is_array( $sheet ) && isset( $sheet['file'] ) ? afoideli_theme_file( $sheet['file'], 'assets/css' ) : null;
		if ( null !== $id && null !== $path && preg_match( '/^[A-Za-z0-9_-]+$/', $id ) ) {
			$css[ $id ] = $path;
		}
	}

	$fonts = array();
	foreach ( isset( $data['fonts'] ) && is_array( $data['fonts'] ) ? $data['fonts'] : array() as $font ) {
		$path = afoideli_theme_file( $font, 'assets/fonts' );
		if ( null !== $path ) {
			$fonts[] = $path;
		}
	}

	$langs = array_values( array_intersect( AFOIDELI_LANGS, isset( $data['langs'] ) && is_array( $data['langs'] ) ? $data['langs'] : AFOIDELI_LANGS ) );
	$count = isset( $data['counts'] ) && is_array( $data['counts'] ) ? $data['counts'] : array();

	$manifest = array(
		'commit'    => isset( $site['commit'] ) && is_string( $site['commit'] ) ? $site['commit'] : '',
		'repo'      => isset( $site['repo'] ) && is_string( $site['repo'] ) ? $site['repo'] : '',
		'stage'     => isset( $site['stage'] ) && is_string( $site['stage'] ) ? $site['stage'] : 'review',
		'version'   => isset( $data['version'] ) && is_string( $data['version'] ) && preg_match( '/^[a-z0-9-]{1,64}$/', $data['version'] ) ? $data['version'] : '',
		'built'     => isset( $data['built'] ) && is_string( $data['built'] ) ? $data['built'] : '',
		'mediaBase' => $media,
		'langs'     => $langs,
		'htmlClass' => isset( $data['htmlClass'] ) && is_string( $data['htmlClass'] ) ? $data['htmlClass'] : '',
		'css'       => $css,
		'fonts'     => $fonts,
		'counts'    => array_map( 'intval', array_intersect_key( $count, array_flip( AFOIDELI_LANGS ) ) ),
		'files'     => isset( $data['files'] ) && is_array( $data['files'] ) ? $data['files'] : array(),
		'scripts'   => isset( $data['scripts'] ) && is_array( $data['scripts'] ) ? $data['scripts'] : null,
	);
	return $manifest;
}

/**
 * Whether the pack can be used at all: its manifest is there, readable and of this theme's format.
 *
 * @return bool
 */
function afoideli_pack_ready() {
	return null !== afoideli_manifest();
}

/**
 * A manifest value, with a default when the pack cannot be used.
 *
 * @param string $name    Key of afoideli_manifest().
 * @param mixed  $default Value when the manifest is not there.
 * @return mixed
 */
function afoideli_manifest_value( $name, $default = '' ) {
	$manifest = afoideli_manifest();
	return null !== $manifest && array_key_exists( $name, $manifest ) ? $manifest[ $name ] : $default;
}

/**
 * The pack's content version, falling back to the source commit for existing full exports.
 *
 * @return string
 */
function afoideli_version() {
	$version = (string) afoideli_manifest_value( 'version', '' );
	return '' !== $version ? $version : substr( (string) afoideli_manifest_value( 'commit', '' ), 0, 8 );
}

/**
 * The site's stage: "production" only where the server says so in words (WP_ENVIRONMENT_TYPE, in wp-config.php or in the
 * server's environment), else "review", which hides every page from search engines. WordPress itself takes a site nobody
 * labelled for production, and so does the import, which then publishes no unapproved record (D-008); here the same
 * silence keeps the site hidden. One setting decides both (D-220); the pack's own `site.stage` is no longer read.
 *
 * @return string
 */
function afoideli_stage() {
	$named = defined( 'WP_ENVIRONMENT_TYPE' ) ? WP_ENVIRONMENT_TYPE : getenv( 'WP_ENVIRONMENT_TYPE' );
	return 'production' === $named ? 'production' : 'review';
}

/**
 * The picture store's origin, with no trailing slash, or "" when the site serves the pictures itself, from the folder
 * media/ beside wp-load.php: `define( 'AFD_MEDIA_LOCAL', true );` in the server's wp-config.php (D-220). Their addresses
 * are then the records' own paths, /media/….
 *
 * @return string
 */
function afoideli_media_base() {
	if ( defined( 'AFD_MEDIA_LOCAL' ) && AFD_MEDIA_LOCAL ) {
		return '';
	}
	return (string) afoideli_manifest_value( 'mediaBase', '' );
}

/**
 * The class the site gives <html> (its font variable), from the manifest.
 *
 * @return string
 */
function afoideli_html_class() {
	return (string) afoideli_manifest_value( 'htmlClass', '' );
}

/**
 * An index of the pack: a PHP file returning [ key => [offset, length] ], loaded with include so that opcache keeps
 * the array compiled. Only the three index names of SPEC.md are accepted.
 *
 * @param string $name "pages-el", "pages-en" or "frags".
 * @return array|null
 */
function afoideli_index( $name ) {
	static $indexes = array();
	if ( ! in_array( $name, array( 'pages-el', 'pages-en', 'frags' ), true ) ) {
		return null;
	}
	if ( array_key_exists( $name, $indexes ) ) {
		return $indexes[ $name ];
	}
	$indexes[ $name ] = null;
	if ( ! afoideli_pack_ready() ) {
		return null;
	}

	$file = afoideli_data_dir() . '/' . $name . '.idx.php';
	if ( ! is_file( $file ) ) {
		/* translators: %s: a file of the theme's data folder. */
		afoideli_pack_problem( sprintf( __( '%s is missing.', 'afoideli' ), 'data/' . $name . '.idx.php' ) );
		return null;
	}
	try {
		$index = include $file;
	} catch ( \Throwable $error ) {
		/* translators: %s: a file of the theme's data folder. */
		afoideli_pack_problem( sprintf( __( '%s cannot be read: it is damaged or incomplete.', 'afoideli' ), 'data/' . $name . '.idx.php' ) );
		return null;
	}
	if ( ! is_array( $index ) ) {
		/* translators: %s: a file of the theme's data folder. */
		afoideli_pack_problem( sprintf( __( '%s does not hold an index.', 'afoideli' ), 'data/' . $name . '.idx.php' ) );
		return null;
	}
	$indexes[ $name ] = $index;
	return $index;
}

/**
 * Reads one record of a pack file: seeks to its offset, reads its length and inflates it (raw DEFLATE).
 *
 * @param string $pack  "pages-el", "pages-en" or "frags".
 * @param mixed  $entry The index entry, [offset, length].
 * @return string|null The record's JSON text, or null.
 */
function afoideli_pack_read( $pack, $entry ) {
	static $handles = array();
	$file = 'data/' . $pack . '.pack';

	if ( ! is_array( $entry ) || ! isset( $entry[0], $entry[1] ) || ! is_int( $entry[0] ) || ! is_int( $entry[1] ) || $entry[0] < 0 || $entry[1] < 1 ) {
		/* translators: %s: a file of the theme's data folder. */
		afoideli_pack_problem( sprintf( __( 'An entry of the index of %s is not an offset and a length.', 'afoideli' ), $file ) );
		return null;
	}
	if ( ! array_key_exists( $pack, $handles ) ) {
		$path              = afoideli_data_dir() . '/' . $pack . '.pack';
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen -- reading the theme's own file.
		$handles[ $pack ] = is_file( $path ) && is_readable( $path ) ? fopen( $path, 'rb' ) : false;
		if ( false === $handles[ $pack ] ) {
			/* translators: %s: a file of the theme's data folder. */
			afoideli_pack_problem( sprintf( __( '%s is missing.', 'afoideli' ), $file ) );
		}
	}
	$handle = $handles[ $pack ];
	if ( false === $handle || 0 !== fseek( $handle, $entry[0] ) ) {
		return null;
	}

	$raw  = '';
	$left = $entry[1];
	while ( $left > 0 ) {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fread -- reading the theme's own file.
		$chunk = fread( $handle, $left );
		if ( false === $chunk || '' === $chunk ) {
			break;
		}
		$raw  .= $chunk;
		$left -= strlen( $chunk );
	}
	if ( 0 !== $left ) {
		/* translators: %s: a file of the theme's data folder. */
		afoideli_pack_problem( sprintf( __( '%s ends before a record its index names: the file is incomplete.', 'afoideli' ), $file ) );
		return null;
	}

	// gzinflate() warns on damaged data; the answer false is checked, so the warning is not wanted in the log.
	$json = @gzinflate( $raw ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	if ( false === $json ) {
		/* translators: %s: a file of the theme's data folder. */
		afoideli_pack_problem( sprintf( __( 'A record of %s is damaged.', 'afoideli' ), $file ) );
		return null;
	}
	return $json;
}

/**
 * Converts decoded JSON objects to arrays, for the parts of a record that PHP reads (its head).
 *
 * @param mixed $value Decoded JSON.
 * @return mixed
 */
function afoideli_to_array( $value ) {
	if ( $value instanceof \stdClass ) {
		$value = get_object_vars( $value );
	}
	if ( is_array( $value ) ) {
		foreach ( $value as $name => $item ) {
			$value[ $name ] = afoideli_to_array( $item );
		}
	}
	return $value;
}

/**
 * A page record (SPEC.md, section 3), or null.
 *
 * The record must name the key and the language it was asked for, so that an index that does not belong to its pack
 * (a file replaced halfway) can never show one page at another's address. `islands` stays as decoded objects, so that
 * printing it again gives the same JSON ({} stays {}).
 *
 * @param string $lang "el" or "en".
 * @param string $key  A key: the site path without the /en prefix.
 * @return array|null [ key, lang, status, head, css, pre, main, post, islands ]
 */
function afoideli_pack_get( $lang, $key ) {
	static $records = array();
	if ( ! in_array( $lang, AFOIDELI_LANGS, true ) || ! is_string( $key ) ) {
		return null;
	}
	$cache = $lang . ' ' . $key;
	if ( array_key_exists( $cache, $records ) ) {
		return $records[ $cache ];
	}
	$records[ $cache ] = null;

	$index = afoideli_index( 'pages-' . $lang );
	if ( null === $index || ! isset( $index[ $key ] ) ) {
		return null;
	}
	$data = afoideli_json_decode( afoideli_pack_read( 'pages-' . $lang, $index[ $key ] ), false );
	$file = 'data/pages-' . $lang . '.pack';
	if ( ! $data instanceof \stdClass ) {
		/* translators: %s: a file of the theme's data folder. */
		afoideli_pack_problem( sprintf( __( 'A record of %s is not valid JSON.', 'afoideli' ), $file ) );
		return null;
	}
	if ( ! isset( $data->key, $data->main, $data->pre, $data->post ) || $key !== $data->key || ( isset( $data->lang ) && $lang !== $data->lang )
		|| ! is_string( $data->main ) || ! is_string( $data->pre ) || ! is_string( $data->post ) ) {
		/* translators: %s: a file of the theme's data folder. */
		afoideli_pack_problem( sprintf( __( 'A record of %s does not match its index: upload the theme again.', 'afoideli' ), $file ) );
		return null;
	}

	$head = isset( $data->head ) ? afoideli_to_array( $data->head ) : array();
	$css  = isset( $data->css ) && is_array( $data->css ) ? array_values( array_filter( $data->css, 'is_string' ) ) : array();

	$records[ $cache ] = array(
		'key'     => $key,
		'lang'    => $lang,
		'status'  => isset( $data->status ) && is_int( $data->status ) ? $data->status : 200,
		'head'    => is_array( $head ) ? $head : array(),
		'css'     => $css,
		'pre'     => $data->pre,
		'main'    => $data->main,
		'post'    => $data->post,
		'islands' => isset( $data->islands ) && $data->islands instanceof \stdClass ? $data->islands : new \stdClass(),
	);
	return $records[ $cache ];
}

/**
 * A shared fragment by id: its HTML, tokens not yet replaced. A fragment record is the JSON of the fragment's HTML
 * string; an object with an "html" member is accepted too.
 *
 * @param string $id The fragment's id (16 hex characters).
 * @return string|null
 */
function afoideli_frag( $id ) {
	static $frags = array();
	if ( ! is_string( $id ) || '' === $id ) {
		return null;
	}
	if ( array_key_exists( $id, $frags ) ) {
		return $frags[ $id ];
	}
	$frags[ $id ] = null;

	$index = afoideli_index( 'frags' );
	if ( null === $index ) {
		return null;
	}
	if ( ! isset( $index[ $id ] ) ) {
		afoideli_pack_problem( __( 'A page names a fragment that data/frags.idx.php does not list.', 'afoideli' ) );
		return null;
	}
	$data = afoideli_json_decode( afoideli_pack_read( 'frags', $index[ $id ] ), false );
	if ( $data instanceof \stdClass && isset( $data->html ) ) {
		$data = $data->html;
	}
	if ( ! is_string( $data ) ) {
		afoideli_pack_problem( __( 'A record of data/frags.pack is not a fragment.', 'afoideli' ) );
		return null;
	}
	$frags[ $id ] = $data;
	return $data;
}

/**
 * The old pack supplies English descriptions alongside Greek types on some model cards.
 * Translate recognised descriptions only. Keep the model, every finish name and every numeric token.
 *
 * @param string $name Product name.
 * @param string $type Product's Greek type.
 * @param string $collection Collection already named on the card.
 * @return string
 */
function afoideli_pack_card_title( $name, $type, $collection ) {
	if ( preg_match( '/^(.+?) cabinet unit with washbasin$/i', $name, $part ) ) {
		return $part[1] . ' · Έπιπλο με νιπτήρα';
	}
	if ( preg_match( '/^shelf - marble finish (.+)$/i', $name, $part ) ) {
		return 'Μαρμάρινο ράφι · ' . $part[1];
	}
	if ( preg_match( '/^(?:shelf|towel rail with hooks) - (colou?red|galvanic) finish$/i', $name, $part ) ) {
		return $type . ( 'galvanic' === strtolower( $part[1] ) ? ' · Γαλβανικό φινίρισμα' : ' · Έγχρωμο φινίρισμα' );
	}
	if ( preg_match( '/^(wi-fi|wireless) thermostat matt (white|black)$/i', $name, $part ) ) {
		$label = 'wireless' === strtolower( $part[1] ) ? 'Ασύρματος θερμοστάτης' : 'Θερμοστάτης Wi-Fi';
		return $label . ( 'white' === strtolower( $part[2] ) ? ' · Ματ λευκό' : ' · Ματ μαύρο' );
	}
	if ( preg_match( '/^(.+?) (bathroom )?electric h\.(\d+) colou?red(?: with (colou?red|galvanic) towel rail)?$/i', $name, $part ) ) {
		$label = $part[1] . ' · Έγχρωμο ηλεκτρικό σώμα' . ( '' === $part[2] ? '' : ' μπάνιου' ) . ' · Ύψος ' . $part[3];
		if ( isset( $part[4] ) ) {
			$label .= ' · Πετσετοκρεμάστρα με ' . ( 'galvanic' === strtolower( $part[4] ) ? 'γαλβανικό' : 'έγχρωμο' ) . ' φινίρισμα';
		}
		return $label;
	}
	$title = afoideli_sanitary_card_title( $name, $type, $collection, 'el' );
	return $title !== $name ? $title : afoideli_tiles_card_terms( $name, $type, 'el' )[0];
}

/**
 * Update only a plain legacy heading with a matching save toggle. The packed record is cached:
 * copy the changed props rather than changing the originals. No record or database lookups.
 *
 * @param array $record Greek page as unpacked.
 * @return array
 */
function afoideli_pack_card_labels( $record ) {
	$saves = $record['islands']->SaveToggle ?? null;
	if ( ! is_array( $saves ) || ! str_contains( $record['main'], 'ad-card--model' ) ) {
		return $record;
	}
	$main = preg_replace_callback(
		'~<article class="ad-card ad-card--model">.*?</article>~s',
		static function ( $match ) use ( &$saves ) {
			$html = $match[0];
			if ( ! preg_match( '~data-afd="SaveToggle" data-afd-i="(\d+)"~', $html, $toggle )
				|| ! preg_match( '~<p class="ad-card__brand">(?<brand>[^<]+)</p><h([34]) class="ad-card__name"><a href="%%URL:(?<href>/products/[^"]+)%%">(?<name>[^<]+)</a></h\2><p class="ad-card__type">(?<type>[^<]+)</p>~u', $html, $caption ) ) {
				return $html;
			}
			$index = (int) $toggle[1];
			$item  = $saves[ $index ]->item ?? null;
			$name  = html_entity_decode( $caption['name'], ENT_QUOTES | ENT_HTML5, 'UTF-8' );
			if ( ( $item->href ?? '' ) !== $caption['href'] || ( $item->name ?? '' ) !== $name || ! preg_match( '/\p{Greek}/u', $caption['type'] ) ) {
				return $html;
			}
			$parts = explode( ' · ', $caption['brand'], 2 );
			$type  = html_entity_decode( $caption['type'], ENT_QUOTES | ENT_HTML5, 'UTF-8' );
			$title = afoideli_pack_card_title( $name, $type, $parts[1] ?? '' );
			$code  = (bool) preg_match( '/^\d[0-9A-Z+.-]{5,}$/', $name );
			if ( ! $code && $name === $title ) {
				return $html;
			}
			$heading = $code ? $type : $title;
			$line    = $code ? '<p class="ad-card__type ad-tech ad-card__reference">' . str_replace( '+', '<wbr>+', esc_html( $name ) ) . '</p>' : '';
			$end     = '</a></h' . $caption[2] . '>';
			$saves[ $index ]             = clone $saves[ $index ];
			$saves[ $index ]->item       = clone $item;
			$saves[ $index ]->item->name = $code ? $heading . ' · ' . $name : $heading;
			return str_replace(
				array( ': ' . $caption['name'] . '" data-afd="SaveToggle"', '>' . $caption['name'] . $end . '<p class="ad-card__type">' . $caption['type'] . '</p>' ),
				array( ': ' . esc_attr( $saves[ $index ]->item->name ) . '" data-afd="SaveToggle"', '>' . esc_html( $heading ) . $end . $line ),
				$html
			);
		},
		$record['main']
	);
	if ( null !== $main && $main !== $record['main'] ) {
		$record['main']                = $main;
		$record['islands']             = clone $record['islands'];
		$record['islands']->SaveToggle = $saves;
	}
	return $record;
}

/**
 * Give a sole collection the featured layout.
 * Only trim a known exported toolbar. Keep the original markup on an unfamiliar
 * export, and leave the full listing intact as soon as the range grows.
 */
function afoideli_pack_category( $record, $lang, $key ) {
	$main    = $record['main'];
	$filters = $record['islands']->FilterBar ?? null;
	if ( is_array( $filters ) && 1 === count( $filters ) && 1 === count( (array) ( $filters[0]->items ?? array() ) ) ) {
		$start = strpos( $main, '<div class="ad-filterbar" data-afd="FilterBar" data-afd-i="0">' );
		$grid  = strpos( $main, '<div class="ad-grid ad-grid--models"' );
		$empty = strpos( $main, '<div class="ad-empty" hidden=' );
		$end   = false !== $empty ? strpos( $main, '</section>', $empty ) : false;
		if ( false !== $start && $start < $grid && $grid < $empty && $empty < $end
			&& 1 === substr_count( $main, '<article class="ad-card ad-card--model">' ) ) {
			$main              = substr( $main, 0, $start ) . substr( $main, $grid, $empty - $grid ) . substr( $main, $end );
			$record['islands'] = clone $record['islands'];
			unset( $record['islands']->FilterBar );
		}
	}

	// The editorial image, attribution and product-specific enquiry stay together.
	$range = '';
	if ( 1 === substr_count( $main, '<article class="ad-card ad-card--collection">' ) ) {
		$range = 'single';
		// With one collection and one subcategory the two tabs lead to the same selection.
		// Keep the other page reachable as a text link, without presenting a false choice.
		if ( 2 === substr_count( $main, '<a class="ad-tab"' ) ) {
			$main = preg_replace(
				'~<nav class="ad-tabs"[^>]*><ul class="ad-tabs__list">(?:<li><a class="ad-tab" aria-current="page"[^>]*>[^<]*</a></li>)?<li><a class="ad-tab" href="([^"]+)">([^<]+)</a></li>(?:<li><a class="ad-tab" aria-current="page"[^>]*>[^<]*</a></li>)?</ul></nav>~u',
				'<div class="range-related"><a class="ad-link" href="$1">$2</a></div>',
				$main,
				1
			) ?? $main;
		}
	} elseif ( '/categories/enclosures' === $key && ! str_contains( $main, '<article' )
		&& str_contains( $main, 'enclosures-indissima-walk-in.jpg' ) ) {
		$range = 'editorial';
		$lead  = 'en' === $lang
			? 'Fixed glass or an opening door? Tell us the width of your shower and how much space you have for the entrance.'
			: 'Σταθερό κρύσταλλο ή ανοιγόμενη πόρτα; Πείτε μας το πλάτος της ντουζιέρας και πόσο χώρο έχετε για την είσοδο.';
		$main  = preg_replace( '~<p class="ad-body ad-measure">[^<]*</p>~u', '<p class="ad-body ad-measure">' . esc_html( $lead ) . '</p>', $main, 1 ) ?? $main;
		$main  = str_replace( '/contact%%#enquiry', '/contact%%?type=info&amp;category=enclosures#enquiry', $main );
		// Avoid repeating the complete category directory just before the footer.
		$main = preg_replace( '~<section class="ad-wrap" aria-labelledby="also-see">.*?</section>~s', '', $main, 1 ) ?? $main;
	}
	if ( '' !== $range ) {
		$main = str_replace( '<main id="main" class="site-main"', '<main id="main" class="site-main" data-range="' . $range . '"', $main );
		$main = preg_replace( '~(<div class="fb-page-hero__split"><div>)<p class="kicker">[^<]*</p>~u', '$1', $main, 1 ) ?? $main;
	}
	$record['main'] = $main;
	return $record;
}

/** Use the card’s Greek name on the matching product and saved selection. Preserve original IDs. */
function afoideli_pack_product_label( $record ) {
	$main = $record['main'];
	$item = $record['islands']->SaveToggle[0]->item ?? null;
	if ( 'model' !== ( $item->kind ?? '' ) || empty( $item->name )
		|| ! preg_match( '~<h1>([^<]+)</h1>~u', $main, $heading )
		|| html_entity_decode( $heading[1], ENT_QUOTES | ENT_HTML5, 'UTF-8' ) !== $item->name ) {
		return $record;
	}
	preg_match( '~<dt>Τύπος</dt><dd>([^<]+)</dd>~u', $main, $type );
	$name = afoideli_pack_card_title( $item->name, $type[1] ?? '', '' );
	if ( '' === $name || $name === $item->name || ! preg_match( '/\p{Greek}/u', $name ) ) {
		return $record;
	}
	// Update only complete display labels. Keep codes, image addresses and form values intact.
	$text = esc_html( $name );
	$record['main'] = str_replace(
		array( '>' . $heading[1] . '<', '>Ρωτήστε για το ' . $heading[1] . '<' ),
		array( '>' . $text . '<', '>Ρωτήστε για το ' . $text . '<' ),
		$main
	);
	$record['islands']             = clone $record['islands'];
	$saves                         = $record['islands']->SaveToggle;
	$saves[0]                      = clone $saves[0];
	$saves[0]->item                = clone $item;
	$saves[0]->item->name          = $name;
	$record['islands']->SaveToggle = $saves;
	$form = $record['islands']->LiveEnquiryForm[0] ?? null;
	if ( ( $form->context[0]->label ?? '' ) === $item->name ) {
		$form                                  = clone $form;
		$form->context[0]                      = clone $form->context[0];
		$form->context[0]->label               = $name;
		$record['islands']->LiveEnquiryForm[0] = $form;
	}
	return $record;
}

/**
 * Older brand, space, category and collection pages include a SaveToggle for the collection itself.
 * Strip it before rendering. Keep each product or selection bound to its own props in the compacted list.
 * Leave the cached record and generated packs untouched.
 */
function afoideli_pack_product_saves( $record ) {
	$saves = $record['islands']->SaveToggle ?? null;
	if ( ! is_array( $saves ) ) {
		return $record;
	}
	$kept = array();
	$map  = array();
	foreach ( $saves as $index => $props ) {
		if ( 'collection' !== ( $props->item->kind ?? '' ) ) {
			$map[ $index ] = count( $kept );
			$kept[]        = $props;
		}
	}
	if ( count( $kept ) === count( $saves ) ) {
		return $record;
	}
	$main = preg_replace_callback(
		'~(<button\b[^>]* data-afd="SaveToggle" data-afd-i=")(\d+)("[^>]*>.*?</button>)~s',
		static function ( $match ) use ( $map ) {
			$index = (int) $match[2];
			return isset( $map[ $index ] ) ? $match[1] . $map[ $index ] . $match[3] : '';
		},
		$record['main']
	);
	if ( null !== $main ) {
		$record['main']                = $main;
		$record['islands']             = clone $record['islands'];
		$record['islands']->SaveToggle = $kept;
	}
	return $record;
}

/**
 * A record ready to print, its frame drawn from the records (D-119): "pre" and "post" hold the frame's HTML
 * (afoideli_frame_record()) in place of the pack's fragments, which are no longer read. The key /__frame answers the
 * frame itself, in the pack's shape, for the families built from the records (afoideli_family_page()) and WordPress's
 * own pages; the pack's /__frame record is no longer read. The home (/) is drawn from the records, with the light
 * header over its opener photograph (afoideli_home_page(), D-120); the pack's / record is no longer read. Every other
 * page takes the paper header. Null when the record is missing.
 *
 * @param string $lang "el" or "en".
 * @param string $key  The key.
 * @return array|null The record, with "pre" and "post" holding HTML.
 */
function afoideli_pack_page( $lang, $key ) {
	if ( '/__frame' === $key ) {
		return in_array( $lang, AFOIDELI_LANGS, true ) ? afoideli_frame_record( $lang, 'plain' ) : null;
	}
	// The home is drawn from the records (D-120): the pack's / record is no longer read.
	if ( '/' === $key ) {
		return in_array( $lang, AFOIDELI_LANGS, true ) ? afoideli_home_page( $lang ) : null;
	}
	$record = afoideli_pack_get( $lang, $key );
	if ( null === $record ) {
		return null;
	}
	$record = afoideli_pack_product_saves( $record );
	if ( 'el' === $lang ) {
		$record = afoideli_pack_card_labels( $record );
		if ( str_starts_with( $key, '/products/' ) ) {
			$record = afoideli_pack_product_label( $record );
		}
	}
	// Mirror the native enquiry band for older packed forms. Only a product may attach itself.
	if ( isset( $record['islands']->LiveEnquiryForm[0] ) ) {
		$main = preg_replace( '~<div class="ad-field(?: site-enquiry__about)?"><p class="ad-field__label">[^<]*</p><ul class="ad-chiprow">.*?</ul></div>~s', '', $record['main'], 1 ) ?? $record['main'];
		if ( str_starts_with( $key, '/collections/' ) || str_starts_with( $key, '/brands/' ) ) {
			$record['islands'] = clone $record['islands'];
			$form              = clone $record['islands']->LiveEnquiryForm[0];
			$record['islands']->LiveEnquiryForm[0] = $form;
			$form->context = array();
			$main = str_replace( '<input type="hidden" name="item" value="{&quot;kind&quot;:&quot;page&quot;}">', '', $main );
			$main = preg_replace( '~(<section [^>]*id="enquiry">.*?<h2 class="ad-h2">)[^<]*(</h2>)~s', '$1' . esc_html( $form->title ) . '$2', $main, 1 ) ?? $main;
			// Keep booking links, file requests and the actions of specific configurations.
			if ( 'showroom' !== $form->type ) {
				$form->type = 'info';
				$main = preg_replace( '~<a class="(?:ad-btn ad-btn--primary|button)" href="#enquiry">[^<]*</a>~', '', $main, 1 ) ?? $main;
				$main = str_replace( '<div class="fb-actions"></div>', '', $main );
			}
		}
		$record['main'] = $main;
	}
	if ( str_starts_with( $key, '/categories/' ) ) {
		$record = afoideli_pack_category( $record, $lang, $key );
	}
	// One booking action for each address. Preserve genuine copy and the other showroom's link.
	if ( str_starts_with( $key, '/showrooms/' ) ) {
		$main = $record['main'];
		if ( str_contains( $main, '<a class="ad-btn ad-btn--secondary" href="#enquiry">' ) ) {
			$main = preg_replace( '~(<div class="fb-page-hero__deck">(?:<p>[^<]*</p>)?)<a class="button" href="#enquiry">[^<]*</a>~u', '$1', $main, 1 ) ?? $main;
		}
		$main = preg_replace( '~<div class="fb-page-hero__deck">(?:<p>\[PLACEHOLDER\][^<]*</p>)?</div>~u', '', $main, 1 ) ?? $main;
		$record['main'] = preg_replace( '~<div class="ad-span-6 ad-stack"><p class="ad-body-lg">\[PLACEHOLDER\][^<]*</p></div>~u', '', $main, 1 ) ?? $main;
	}
	if ( '/showrooms' === $key ) {
		// The directory already has the contacts and the two showroom-specific actions.
		$record['main'] = preg_replace( '~<div class="ad-wrap"><aside class="ad-assist">(?:(?!</aside>).)*\[PLACEHOLDER\].*?</aside></div>~s', '', $record['main'], 1 ) ?? $record['main'];
	}
	// The collection and brand directories already label their own filters and links.
	if ( '/brands' === $key || '/collections' === $key ) {
		$record['main'] = preg_replace( '~<div class="fb-page-hero__deck"><p>[^<]+</p></div>~u', '', $record['main'], 1 ) ?? $record['main'];
	}
	// Keep each catalogue's invitation in step with the shared settings.
	if ( ( str_starts_with( $key, '/categories/' ) || str_starts_with( $key, '/spaces/' ) || '/brands' === $key || '/collections' === $key )
		&& str_contains( $record['main'], '<aside class="ad-assist">' ) ) {
		$record['main'] = preg_replace_callback(
			'#<aside class="ad-assist">.*?</aside>#s',
			static function () use ( $lang ) {
				return afoideli_family_assist_html( afoideli_family_assist( $lang ) );
			},
			$record['main'],
			1
		) ?? $record['main'];
	}
	$frame          = afoideli_frame_record( $lang, 'plain' );
	$record['pre']  = $frame['pre'];
	$record['post'] = $frame['post'];
	return $record;
}

/**
 * Whether a key is in a language's index (without reading the record).
 *
 * @param string $lang "el" or "en".
 * @param string $key  The key.
 * @return bool
 */
function afoideli_pack_has( $lang, $key ) {
	if ( ! in_array( $lang, AFOIDELI_LANGS, true ) || ! in_array( $lang, (array) afoideli_manifest_value( 'langs', array() ), true ) ) {
		return false;
	}
	// The home is a page of every language the site speaks, drawn from the records (D-120), whatever the pack's index holds.
	if ( '/' === $key ) {
		return true;
	}
	$index = afoideli_index( 'pages-' . $lang );
	return null !== $index && is_string( $key ) && isset( $index[ $key ] );
}

/**
 * One of the pack's JSON files, decoded to arrays, read once per request.
 *
 * @param string $name A file of data/ without ".json": messages-el, messages-en, redirects.
 * @return array|null
 */
function afoideli_data_json( $name ) {
	static $files = array();
	if ( ! in_array( $name, array( 'messages-el', 'messages-en', 'redirects' ), true ) ) {
		return null;
	}
	if ( array_key_exists( $name, $files ) ) {
		return $files[ $name ];
	}
	$files[ $name ] = null;
	if ( ! afoideli_pack_ready() ) {
		return null;
	}
	$path = afoideli_data_dir() . '/' . $name . '.json';
	if ( ! is_file( $path ) ) {
		/* translators: %s: a file of the theme's data folder. */
		afoideli_pack_problem( sprintf( __( '%s is missing.', 'afoideli' ), 'data/' . $name . '.json' ) );
		return null;
	}
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- a local file of the theme.
	$data = afoideli_json_decode( file_get_contents( $path ), true );
	if ( ! is_array( $data ) ) {
		/* translators: %s: a file of the theme's data folder. */
		afoideli_pack_problem( sprintf( __( '%s is not valid JSON.', 'afoideli' ), 'data/' . $name . '.json' ) );
		return null;
	}
	$files[ $name ] = $data;
	return $data;
}

/**
 * The data of the frame components that is the same on every page of a language (SPEC.md, section 3), in the shape
 * the pack's data/shell-<lang>.json had: since D-119 drawn from the frame's prepared data (afoideli_frame_shell()).
 *
 * @param string $lang "el" or "en".
 * @return array|null
 */
function afoideli_shell( $lang ) {
	return in_array( $lang, AFOIDELI_LANGS, true ) ? afoideli_frame_shell( $lang ) : null;
}

/**
 * The site's interface words of a language (messages/<lang>.json of the site).
 *
 * @param string $lang "el" or "en".
 * @return array|null
 */
function afoideli_messages( $lang ) {
	return in_array( $lang, AFOIDELI_LANGS, true ) ? afoideli_data_json( 'messages-' . $lang ) : null;
}

/**
 * One of the site's interface words, by its dotted key, with a fallback.
 *
 * @param string $lang     "el" or "en".
 * @param string $key      E.g. "site.common.home".
 * @param string $fallback Used when the pack has no such word.
 * @return string Plain text.
 */
function afoideli_word( $lang, $key, $fallback ) {
	$value = afoideli_messages( $lang );
	foreach ( explode( '.', $key ) as $part ) {
		if ( ! is_array( $value ) || ! isset( $value[ $part ] ) ) {
			return $fallback;
		}
		$value = $value[ $part ];
	}
	return is_string( $value ) && '' !== $value ? $value : $fallback;
}

/**
 * The redirects of the pack as a map from site path to site path (SPEC.md, section 3: redirects.json).
 *
 * @return array<string, string>
 */
function afoideli_redirects() {
	static $map = null;
	if ( null !== $map ) {
		return $map;
	}
	$map = array();
	foreach ( (array) afoideli_data_json( 'redirects' ) as $redirect ) {
		if ( is_array( $redirect ) && isset( $redirect['from'], $redirect['to'] ) && is_string( $redirect['from'] ) && is_string( $redirect['to'] )
			&& str_starts_with( $redirect['from'], '/' ) && str_starts_with( $redirect['to'], '/' ) && ! str_starts_with( $redirect['to'], '//' ) ) {
			$map[ $redirect['from'] ] = $redirect['to'];
		}
	}
	return $map;
}

/**
 * Checks the whole pack, for the administrators' notice: the manifest, every file the theme reads, the sizes the
 * manifest records, the number of pages per language, and the Not found page of each language (the frame is drawn from
 * the records since D-119).
 *
 * @return string[] Problems, empty when the pack is complete.
 */
function afoideli_pack_health() {
	static $checked = false;
	if ( $checked ) {
		return afoideli_pack_problems();
	}
	$checked = true;

	$manifest = afoideli_manifest();
	if ( null === $manifest ) {
		return afoideli_pack_problems();
	}

	$dir = afoideli_data_dir();
	foreach ( $manifest['files'] as $name => $info ) {
		if ( ! is_string( $name ) || ! preg_match( '/^[A-Za-z0-9._-]+$/', $name ) || ! is_array( $info ) || ! isset( $info['bytes'] ) ) {
			continue;
		}
		$path = $dir . '/' . $name;
		if ( ! is_file( $path ) ) {
			/* translators: %s: a file of the theme's data folder. */
			afoideli_pack_problem( sprintf( __( '%s is missing.', 'afoideli' ), 'data/' . $name ) );
		} elseif ( (int) $info['bytes'] !== filesize( $path ) ) {
			/* translators: %s: a file of the theme's data folder. */
			afoideli_pack_problem( sprintf( __( '%s does not have the size the manifest records: the upload is incomplete or damaged.', 'afoideli' ), 'data/' . $name ) );
		}
	}

	foreach ( $manifest['langs'] as $lang ) {
		$index = afoideli_index( 'pages-' . $lang );
		if ( null !== $index && isset( $manifest['counts'][ $lang ] ) && count( $index ) !== $manifest['counts'][ $lang ] ) {
			/* translators: %s: a file of the theme's data folder. */
			afoideli_pack_problem( sprintf( __( '%s does not list as many pages as the manifest records.', 'afoideli' ), 'data/pages-' . $lang . '.idx.php' ) );
		}
		foreach ( array( '/__not-found' ) as $special ) {
			if ( null === afoideli_pack_page( $lang, $special ) ) {
				/* translators: 1: a special page of the pack, 2: a language code. */
				afoideli_pack_problem( sprintf( __( 'The page %1$s of the language "%2$s" cannot be read.', 'afoideli' ), $special, $lang ) );
			}
		}
	}
	afoideli_index( 'frags' );
	return afoideli_pack_problems();
}
