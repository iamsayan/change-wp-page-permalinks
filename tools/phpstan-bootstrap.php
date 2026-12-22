<?php
/**
 * Constants for PHPStan. The plugin defines them at runtime in
 * change-wp-page-permalinks.php, which PHPStan does not run.
 *
 * @package Cwpp
 */

define( 'CWPP_VERSION', '0.0.0' );
define( 'CWPP_FILE', dirname( __DIR__ ) . '/change-wp-page-permalinks.php' );
define( 'CWPP_PATH', dirname( __DIR__ ) . '/' );
define( 'CWPP_URL', 'https://example.org/wp-content/plugins/change-wp-page-permalinks/' );
define( 'CWPP_BASENAME', 'change-wp-page-permalinks/change-wp-page-permalinks.php' );
