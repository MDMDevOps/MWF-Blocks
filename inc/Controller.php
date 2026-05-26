<?php
/**
 * Hook registrar — wires all static WordPress actions and filters.
 *
 * @package Mwf\Blocks
 * @author  Bob Moore <bob@bobmoore.dev>
 * @license GPL-2.0-or-later https://www.gnu.org/licenses/gpl-2.0.html
 * @link    https://github.com/bob-moore/button-block-enhancements
 */

namespace Mwf\Blocks;

use Mwf\Blocks\Bmd\ {
	ButtonBlockEnhancements,
	NavBlockEnhancements,
};
use DI\Attribute\Inject;

/**
 * Registers all static WordPress actions and filters for the plugin.
 *
 * PHP-DI calls registerActions() and registerFilters() automatically after
 * construction via method injection. All hook registration lives here so no
 * other class ever calls add_action() or add_filter() directly.
 */
class Controller extends Module
{
	/**
	 * Mount bundled block enhancement extensions.
	 *
	 * @param ButtonBlockEnhancements\Controller $button_enhancements Button enhancement hook registrar.
	 * @param NavBlockEnhancements\Controller    $nav_enhancements    Navigation enhancement hook registrar.
	 *
	 * @return void
	 */
	// #[Inject]
	// public function mountExtensions(
	// 	ButtonBlockEnhancements\Controller $button_enhancements,
	// 	NavBlockEnhancements\Controller $nav_enhancements,
	// ): void {
	// }
}
