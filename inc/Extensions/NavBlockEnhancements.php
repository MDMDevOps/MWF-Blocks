<?php
/**
 * PHP-DI service definitions.
 *
 * @package Mwf\Blocks
 * @author  Mid-West Family Madison <digital@midwestfamilymadison.com>
 * @license GPL-2.0-or-later https://www.gnu.org/licenses/gpl-2.0.html
 * @link    https://www.midwestfamilymadison.com
 */

namespace Mwf\Blocks\Extensions;

use Bmd\NavBlockEnhancements\ {
	Services\FilePathResolver,
	Services\UrlResolver,
};
use function DI\ {
	autowire,
	string,
};

$scoped_path = dirname( __DIR__, 2 ) . '/vendor/scoped/bmd/navigation-block-enhancements/inc/definitions.php';
$vendor_dir  = is_file( $scoped_path ) ? 'vendor/scoped/bmd/navigation-block-enhancements/' : 'vendor/bmd/navigation-block-enhancements/';
$definitions = require dirname( __DIR__, 2 ) . "/{$vendor_dir}inc/definitions.php";

return array_merge(
	$definitions,
	[
		FilePathResolver::class => autowire()
			->method( 'setDir', string( '{path}' . $vendor_dir ) ),

		UrlResolver::class => autowire()
			->method( 'setUrl', string( '{url}' . $vendor_dir ) ),
	]
);
