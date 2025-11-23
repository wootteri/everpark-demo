<?php
/**
 * The Editor class handles actions and filters that are needed for running
 * when the block editor is in use. This is primarily needed for enqueueing
 * scripts and styles.
 */

declare(strict_types=1);

namespace Everpark\Contracts;

/**
 * A simple container used to store and reference the various Plugin components.
 */
interface Container
{
	/**
	 * Registers a single instance of a binding.
	 */
	public function instance(string $abstract, mixed $instance): void;

	/**
	 * Returns a binding or `null`.
	 */
	public function get(string $abstract): mixed;

	/**
	 * Checks if a binding exists.
	 */
	public function has(string $abstract): bool;
}
