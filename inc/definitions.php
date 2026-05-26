<?php
/**
 * PHP-DI service definitions.
 *
 * @package Mwf\Blocks
 * @author  Mid-West Family Madison <digital@midwestfamilymadison.com>
 * @license GPL-2.0-or-later https://www.gnu.org/licenses/gpl-2.0.html
 * @link    https://www.midwestfamilymadison.com
 */

namespace Mwf\Blocks;

return [
	Controller::class => \DI\autowire(),
];
