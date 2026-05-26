=== MWF Block Addons ===
Contributors: Mid-West Family Madison
Tags: wordpress, plugin
Requires at least: 6.0
Tested up to: 6.9
Stable tag: 1.0.0
Requires PHP: 8.2
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Addons and enhancements for the WordPress core blocks.

== Description ==

Addons and enhancements for the WordPress core blocks.

== Installation ==

= Install as a WordPress plugin =

1. Download or clone the plugin to your `wp-content/plugins` directory.
2. Run `composer install` to install PHP dependencies.
3. Run `npm install && npm run compile` to build JavaScript and CSS assets.
4. Activate the plugin in **Plugins > Installed Plugins**.

= Install via Composer (library usage) =

`composer require mwf/blocks`

`require_once __DIR__ . '/vendor/autoload.php';`

`use Mwf\Blocks\Controller;`

`$controller = new Controller( plugin_dir_url( __FILE__ ) . 'vendor/mwf/blocks/', plugin_dir_path( __FILE__ ) . 'vendor/mwf/blocks/' );`

`$controller->mount();`

== Changelog ==

= 1.0.0 =

* Initial release.
