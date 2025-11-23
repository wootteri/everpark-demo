<?php
/**
 * Bootable interface.
 *
 * The Bootable interface defines a contract for classes that need to be bootstrapped.
 * Classes implementing this interface must provide a boot() method that handles
 * their initialization logic.
 */

declare(strict_types=1);

namespace Everpark\Contracts;

interface Bootable
{
	/**
	 * Bootstraps the class.
	 */
	public function boot(): void;
}
