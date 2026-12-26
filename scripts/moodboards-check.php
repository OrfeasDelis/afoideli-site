<?php
/**
 * The pipeline's check of the Moodboards index (docs/moodboards.md, D-140), with no WordPress: it derives the index from
 * content/ by the plugin's own rule (inc/moodboards/derive.php) and compares, in each language, the collections shown
 * under a brand with the index's ids. It reports missing ids, duplicate ids, unmapped variants, photo-only collections
 * and collections without a photograph, and fails on an omission or a duplicate. `npm run moodboards:check` runs it;
 * `npm run check` includes it.
 *
 * Usage: php scripts/moodboards-check.php [--dir=content] [--stage=review|production] [--json] [--list]
 */

if ( 'cli' !== PHP_SAPI ) {
	exit( 1 );
}
define( 'ABSPATH', __DIR__ . '/' );
$root = dirname( __DIR__ );
require $root . '/web/wp-content/plugins/afoideli-core/inc/search/text.php';
require $root . '/web/wp-content/plugins/afoideli-core/inc/listing/values.php';
require $root . '/web/wp-content/plugins/afoideli-core/inc/kitchens.php';
require $root . '/web/wp-content/plugins/afoideli-core/inc/moodboards/derive.php';

$opts  = array();
foreach ( array_slice( $argv, 1 ) as $arg ) {
	$pair             = explode( '=', ltrim( $arg, '-' ), 2 );
	$opts[ $pair[0] ] = $pair[1] ?? true;
}
$dir   = is_string( $opts['dir'] ?? null ) ? $opts['dir'] : $root . '/content';
$stage = 'production' === ( $opts['stage'] ?? 'review' ) ? 'production' : 'review';
$langs = array( 'el', 'en' );

/** Every record of a folder: id → record. */
function afd_mb_read( string $folder ): array {
	$out = array();
	foreach ( glob( $folder . '/*.json' ) ?: array() as $file ) {
		$record = json_decode( (string) file_get_contents( $file ), true );
		if ( is_array( $record ) && is_string( $record['id'] ?? null ) ) {
			$out[ $record['id'] ] = $record;
		}
	}
	ksort( $out, SORT_STRING );
	return $out;
}

$brands      = afd_mb_read( $dir . '/brands' );
$collections = afd_mb_read( $dir . '/collections' );
$products    = afd_mb_read( $dir . '/products' );
$categories  = array();
$tree        = json_decode( (string) @file_get_contents( $dir . '/taxonomy/categories.json' ), true );
foreach ( is_array( $tree ) ? $tree : array() as $category ) {
	foreach ( $langs as $lang ) {
		$categories[ $category['id'] ][ $lang ] = (string) ( $category['label'][ $lang ] ?? $category['id'] );
		foreach ( (array) ( $category['subs'] ?? array() ) as $sub ) {
			$categories[ $category['id'] . '/' . $sub['id'] ][ $lang ] = (string) ( $sub['label'][ $lang ] ?? $sub['id'] );
		}
	}
}
$of = array();
foreach ( $products as $id => $product ) {
	if ( is_string( $product['collection'] ?? null ) ) {
		$of[ $product['collection'] ][ $id ] = $product;
	}
}

// The addresses a redirect leaves: none of them may be an entry's address (an alias is never a second entry).
$redirected = array();
$redirects  = json_decode( (string) @file_get_contents( $dir . '/site/redirects.json' ), true );
foreach ( is_array( $redirects ) ? $redirects : array() as $redirect ) {
	if ( is_string( $redirect['from'] ?? null ) ) {
		$redirected[ rtrim( $redirect['from'], '/' ) ] = true;
	}
}

$shown   = array();
$indexed = array();
$report  = array();
foreach ( $langs as $lang ) {
	$derived = array();
	foreach ( $collections as $id => $collection ) {
		$brand = $brands[ (string) ( $collection['brand'] ?? '' ) ] ?? null;
		if ( ! afoideli_moodboards_shown( false, null !== $brand, afoideli_moodboards_published_at( $collection, $stage ) ) ) {
			continue;
		}
		$shown[ $lang ][] = $id;
		$published        = array_filter( $of[ $id ] ?? array(), static fn( $p ) => afoideli_moodboards_published_at( $p, $stage ) );
		$derived[]        = afoideli_moodboards_derive( $collection, $brand, $published, $lang, $categories );
	}
	$derived = afoideli_moodboards_sort( $derived );
	$r       = array(
		'entries'       => 0,
		'brands'        => array(),
		'choices'       => 0,
		'exact'         => 0,
		'with_choices'  => 0,
		'photo_only'    => array(),
		'missing_photo' => array(),
		'default_no_photo' => array(),
		'unmapped'      => array(),
		'special'       => array(),
		'aliases'       => array(),
		'types'         => array(),
		'renamed'       => array(),
		'measures'      => array(),
	);
	foreach ( $derived as $d ) {
		$indexed[ $lang ][] = $d['entry']['uid'];
		++$r['entries'];
		$r['brands'][ $d['entry']['brand'] ] = true;
		$r['choices']                       += $d['report']['choices'];
		$r['exact']                         += $d['report']['exact'];
		if ( $d['report']['photo_only'] ) {
			$r['photo_only'][] = $d['entry']['uid'];
		} else {
			++$r['with_choices'];
		}
		if ( $d['report']['missing_photo'] ) {
			$r['missing_photo'][] = $d['entry']['uid'];
		}
		if ( $d['report']['default_no_photo'] ) {
			$r['default_no_photo'][] = $d['entry']['uid'];
		}
		$r['unmapped'] = array_merge( $r['unmapped'], $d['report']['unmapped'] );
		$r['special']  = array_merge( $r['special'], $d['report']['special'] );
		$r['renamed']  = array_merge( $r['renamed'], array_map( static fn( $id ) => $d['entry']['uid'] . '|' . $id, $d['report']['renamed'] ) );
		// Every word a visitor reads: no size and no article code (identifiers and addresses are not read).
		$visible = array( $d['entry']['card']['name'], $d['entry']['card']['brandName'], (string) ( $d['entry']['card']['cover']['alt'] ?? '' ) );
		foreach ( array_merge( $d['entry']['card']['categories'], $d['entry']['card']['looks'] ) as $label ) {
			$visible[] = $label['label'];
		}
		foreach ( $d['choices'] as $choice ) {
			array_push( $visible, $choice['label'], (string) $choice['model'], (string) $choice['component'], $choice['image']['alt'] );
		}
		foreach ( $visible as $text ) {
			if ( afoideli_moodboards_has_measure( $text ) ) {
				$r['measures'][] = $d['entry']['uid'] . ': ' . $text;
			}
		}
		if ( isset( $redirected[ rtrim( $d['entry']['card']['href'], '/' ) ] ) ) {
			$r['aliases'][] = $d['entry']['uid'];
		}
		foreach ( $d['choices'] as $choice ) {
			$r['types'][ $choice['type'] ] = ( $r['types'][ $choice['type'] ] ?? 0 ) + 1;
		}
	}
	$r['brands'] = count( $r['brands'] );
	ksort( $r['types'] );
	$report[ $lang ] = $r;
}
$compare = afoideli_moodboards_compare( $shown, $indexed );

$failed = false;
foreach ( $langs as $lang ) {
	$c = $compare[ $lang ] ?? array( 'missing' => array(), 'duplicates' => array(), 'extra' => array() );
	$failed = $failed || array() !== $c['missing'] || array() !== $c['duplicates'] || array() !== $c['extra'] || array() !== $report[ $lang ]['aliases'] || array() !== $report[ $lang ]['measures'];
	$report[ $lang ] = array_merge( $c, $report[ $lang ] );
}

if ( ! empty( $opts['json'] ) ) {
	echo json_encode( array( 'stage' => $stage, 'collections' => count( $collections ), 'languages' => $report ), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ), "\n";
	exit( $failed ? 1 : 0 );
}
$list = static fn( array $ids ) => array() === $ids ? 'none' : count( $ids ) . ( ! empty( $GLOBALS['opts']['list'] ) || count( $ids ) <= 12 ? ' (' . implode( ', ', $ids ) . ')' : ' (--list names them)' );
echo "Moodboards index from {$dir}, stage {$stage}: " . count( $collections ) . " collection records.\n";
foreach ( $langs as $lang ) {
	$r = $report[ $lang ];
	echo "{$lang}: {$r['entries']} entries under {$r['brands']} brands; {$r['choices']} visual choices in {$r['with_choices']} collections, {$r['exact']} of them exact configurations.\n";
	echo '  choice types: ' . implode( ', ', array_map( static fn( $t, $n ) => "{$n} {$t}", array_keys( $r['types'] ), $r['types'] ) ) . "\n";
	echo '  missing ids: ' . $list( $r['missing'] ) . "\n";
	echo '  duplicate ids: ' . $list( $r['duplicates'] ) . "\n";
	echo '  ids not shown under a brand: ' . $list( $r['extra'] ) . "\n";
	echo '  entries at a redirected address: ' . $list( $r['aliases'] ) . "\n";
	echo '  photo-only collections: ' . $list( $r['photo_only'] ) . "\n";
	echo '  collections without a photograph: ' . $list( $r['missing_photo'] ) . "\n";
	echo '  collections other than tiles that open on a choice, for want of a photograph (D-166): ' . $list( $r['default_no_photo'] ) . "\n";
	echo '  unmapped variants (no picture in the records): ' . $list( $r['unmapped'] ) . "\n";
	echo '  special pieces left out: ' . $list( $r['special'] ) . "\n";
	echo '  finishes named only by a size or a code, shown by their colour or collection name: ' . $list( $r['renamed'] ) . "\n";
	echo '  shown words holding a size or a code: ' . $list( $r['measures'] ) . "\n";
}
if ( $failed ) {
	fwrite( STDERR, "The Moodboards index omits or repeats a collection, or shows a size or a code: see the lines above.\n" );
	exit( 1 );
}
echo "ok: one entry for every collection shown under a brand, in each language.\n";
