<?php

/**
 * The Editor class handles actions and filters that are needed for running
 * when the block editor is in use. This is primarily needed for enqueueing
 * scripts and styles.
 */

declare(strict_types=1);

namespace Everpark\Tools\Hooks;

use Attribute;
use Everpark\Contracts\Hook;

#[Attribute(
	Attribute::IS_REPEATABLE
	| Attribute::TARGET_CLASS_CONSTANT
	| Attribute::TARGET_METHOD
	| Attribute::TARGET_PROPERTY
)]
class Filter implements Hook
{
	/**
	 * Sets up the object state.
	 */
	public function __construct(
		protected string $hook,
		protected int|string $priority = 10
	) {
		$this->priority = match ($this->priority) {
			'first' => PHP_INT_MIN,
			'last'  => PHP_INT_MAX,
			default => intval($this->priority)
		};
	}

	/**
	 * Registers the filter hook.
	 */
	public function register(callable $method, int $arguments = 1): void
	{
		add_filter($this->hook, $method, intval($this->priority), $arguments);
	}
}
