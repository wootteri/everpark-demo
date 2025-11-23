<?php

/**
 * The Editor class handles actions and filters that are needed for running
 * when the block editor is in use. This is primarily needed for enqueueing
 * scripts and styles.
 */

declare(strict_types=1);

namespace Everpark\Contracts;

interface Hook
{
	/**
	 * Bootstraps the class.
	 */
	public function register(callable $method, int $arguments = 1): void;
}
