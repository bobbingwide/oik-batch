<?php
/**
 * Regression check for #19, independent of the WordPress test bootstrap.
 *
 * Use matching CLI and CGI binaries with the same empty opcache.file_cache,
 * opcache.file_cache_only=1, opcache.enable_cli=1, opcache.enable=1 and
 * opcache.file_update_protection=0.
 * Run both commands, then repeat in reverse order with a fresh cache.
 *
 * php-cgi -q -f tests/check-sapi.php
 * php -f tests/check-sapi.php
 */

// Skip WordPress on CLI and record the non-CLI branch in each loader.
define( 'WP_CLI', true );
function bw_trace2( $sapi ) {
	echo $sapi . PHP_EOL;
}

ob_start();
require dirname( __DIR__ ) . '/oik-batch.php';
require dirname( __DIR__ ) . '/oik-wp.php';
require dirname( __DIR__ ) . '/includes/class-git.php';
$git = new Git();
$git->echo( 'git' );
$output = ob_get_clean();

// With -f, only the CLI binary supplies the STDIN stream.
$expected = defined( 'STDIN' ) ? 'git' . PHP_EOL : str_repeat( 'cgi-fcgi' . PHP_EOL, 2 );
if ( $expected !== $output ) {
	printf( "Expected %s, got %s\n", json_encode( $expected ), json_encode( $output ) );
	exit( 1 );
}
echo "OK" . PHP_EOL;
