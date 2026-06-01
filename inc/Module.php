<?php
/**
 * Base module class.
 *
 * @package Mwf_Blocks
 * @author  Mid-West Family Madison <digital@midwestfamilymadison.com>
 * @license GPL-2.0-or-later https://www.gnu.org/licenses/gpl-2.0.html
 * @link    https://www.midwestfamilymadison.com
 */

namespace Mwf\Blocks;

use DI\Attribute\Inject;

/**
 * Abstract base for all injectable plugin classes.
 *
 * Provides package slug injection from the DI container so that every
 * module can use it in filter/action names and asset handles without
 * receiving it manually through a constructor chain.
 */
abstract class Module
{
	/**
	 * Plugin package slug.
	 *
	 * @var string
	 */
	#[Inject( 'package' )]
	protected string $package = '';

	/**
	 * Constructor.
	 *
	 * @param string $package Package slug for this module.
	 */
	public function setPackage( string $package ): void
	{
		$this->package = trim( Utilities::slugify( $package ) );
	}
}
