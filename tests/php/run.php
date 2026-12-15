<?php
/**
 * The PHP tests of the listing system that need no WordPress (D-103): the shared value readers, the registry's check of
 * a mapping, and each family's mapping on small records. `npm run test:php` runs this file; `npm run check` includes
 * it. Each test file under tests/php/ returns a map of test name to a function that throws when it fails.
 *
 * Usage: php tests/php/run.php [filter]
 */

if ( 'cli' !== PHP_SAPI ) {
	exit( 1 );
}
define( 'ABSPATH', __DIR__ . '/' );
define( 'AFOIDELI_LISTING_TEST', true );
define( 'AFOIDELI_CORE_DIR', dirname( __DIR__, 2 ) . '/web/wp-content/plugins/afoideli-core' );

// The few WordPress functions the files touch when they are only loaded.
function add_action() {}
function add_filter() {}
function apply_filters( $hook, $value ) {
	return $value;
}

/** Fails a test with a message. */
function afd_fail( string $message ): void {
	throw new RuntimeException( $message );
}

/** Two values are the same, by their JSON. */
function afd_same( $expected, $actual, string $what = '' ): void {
	$a = json_encode( $expected, JSON_UNESCAPED_UNICODE );
	$b = json_encode( $actual, JSON_UNESCAPED_UNICODE );
	if ( $a !== $b ) {
		afd_fail( ( '' !== $what ? $what . ': ' : '' ) . "expected {$a}, got {$b}" );
	}
}

/** A condition holds. */
function afd_true( $condition, string $what ): void {
	if ( ! $condition ) {
		afd_fail( $what );
	}
}

require AFOIDELI_CORE_DIR . '/inc/listing.php';

/** A source of records for a mapping's `prepare`, from arrays: what the builder's source gives it. */
final class Afd_Test_Source {
	private array $records;
	private array $unpublished;
	public function __construct( array $records, array $unpublished = array() ) {
		$this->records     = $records;
		$this->unpublished = $unpublished;
	}
	public function langs(): array {
		return array( 'el', 'en' );
	}
	public function published( string $type, string $uid, string $lang ): bool {
		return ! in_array( "{$type}:{$uid}:{$lang}", $this->unpublished, true );
	}
	public function records( string $type ): Generator {
		foreach ( $this->records[ $type ] ?? array() as $record ) {
			yield $record['id'] => $record;
		}
	}
}

$filter = $argv[1] ?? '';
$passed = 0;
$failed = 0;
foreach ( glob( __DIR__ . '/*.test.php' ) as $file ) {
	$tests = require $file;
	foreach ( $tests as $name => $test ) {
		$label = basename( $file, '.test.php' ) . ': ' . $name;
		if ( '' !== $filter && false === strpos( $label, $filter ) ) {
			continue;
		}
		try {
			$test();
			++$passed;
		} catch ( Throwable $error ) {
			++$failed;
			echo "FAIL {$label}\n     {$error->getMessage()}\n";
		}
	}
}
echo "PHP tests: {$passed} passed, {$failed} failed\n";
exit( $failed > 0 || 0 === $passed ? 1 : 0 );
