<?php
/**
 * Bootstrap file for unit tests.
 *
 * @package Mwf_Blocks
 */
require_once dirname( __DIR__, 2 ) . '/vendor/autoload.php';

require_once dirname( __FILE__ ) . '/wp-function-mocks.php';

define( 'TEST_UNIT_PACKAGE_NAME', 'mwf_block_addons' );

WP_Mock::setUsePatchwork( true );
WP_Mock::bootstrap();
