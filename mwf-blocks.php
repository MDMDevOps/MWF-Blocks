<?php
/**
 * Plugin bootstrap file
 *
 * PHP Version 8.2
 *
 * @package Mwf_Blocks
 * @author  Mid-West Family Madison <digital@midwestfamilymadison.com>
 * @license GPL-2.0-or-later
 * @link    https://www.midwestfamilymadison.com
 * @since   1.0.0
 *
 * @wordpress-plugin
 * Plugin Name: MWF Blocks
 * Plugin URI:  https://www.midwestfamilymadison.com
 * Description: Addons and enhancements for the WordPress blocks.
 * Version:     1.0.4
 * Author:      Mid-West Family Madison
 * Author URI:  https://www.midwestfamilymadison.com
 * Requires at least: 6.0
 * Tested up to: 7.0
 * Requires PHP: 8.2
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: mwf_block_addons
 */

namespace Mwf\Blocks;

use Bmd\GithubWpUpdater;

defined( 'ABSPATH' ) || exit;

/**
 * Autoload dependencies and initialize the plugin.
 *
 * Hooked to 'plugins_loaded' to ensure the loader does not fire more than once
 * if this package is also included as a Composer dependency.
 *
 * @return void
 */
function burn_baby_burn(): void
{
	$scoped_autoload   = plugin_dir_path( __FILE__ ) . 'vendor/scoped/autoload.php';
	$scoper_autoload   = plugin_dir_path( __FILE__ ) . 'vendor/scoped/scoper-autoload.php';
	$composer_autoload = plugin_dir_path( __FILE__ ) . 'vendor/autoload.php';

	if ( is_file( $scoped_autoload ) && is_file( $scoper_autoload ) ) {
		require_once $scoped_autoload;
		require_once $scoper_autoload;
	}

	if ( ! is_file( $composer_autoload ) ) {
		throw new \RuntimeException( 'MWF Block Addons dependencies are missing. Run composer install before activating the plugin.' );
	}

	require_once $composer_autoload;

	$plugin = new Main(
		[
			'url'  => plugin_dir_url( __FILE__ ),
			'path' => plugin_dir_path( __FILE__ ),
			'package' => 'mwf_blocks',
		]
	);

	$plugin->mount();
}
/**
 * Initialize the update function from github
 *
 * @return void
 */
function update_from_github(): void
{
	if ( ! class_exists( GithubWpUpdater::class ) ) {
		throw new \RuntimeException( 'Updater class not found' );
	}

	$updater = new GithubWpUpdater(
		__FILE__,
		[
			'github.user' => 'MDMDevOps',
			'github.repo' => 'MWF-Blocks',
			'github.branch' => 'main',
		]
	);
	$updater->mount();
}
/**
 * Try to load the plugin
 */
add_action( 'plugins_loaded', function() {
	try {
		burn_baby_burn();
		update_from_github();
	}
	catch ( \Throwable $e ) {
		
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( $e->getMessage() );
		}
	}
} );
