<?php
/**
 * PHPStan bootstrap.
 *
 * @package Auto_Floating_TOC
 */

$aftoc_root = dirname( __DIR__ );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', $aftoc_root . '/' );
}

define( 'AFTOC_VERSION', '1.0.3' );
define( 'AFTOC_FILE', $aftoc_root . '/juanma-floating-toc.php' );
define( 'AFTOC_DIR', $aftoc_root . '/' );
define( 'AFTOC_URL', 'https://example.test/wp-content/plugins/juanma-floating-toc/' );

require_once $aftoc_root . '/includes/class-aftoc-settings.php';
require_once $aftoc_root . '/includes/class-aftoc-toc.php';
require_once $aftoc_root . '/includes/class-aftoc-assets.php';
require_once $aftoc_root . '/includes/class-aftoc-plugin.php';
