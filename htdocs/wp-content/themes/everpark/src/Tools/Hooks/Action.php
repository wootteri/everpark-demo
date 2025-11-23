<?php

/**
 * The Editor class handles actions and filters that are needed for running
 * when the block editor is in use. This is primarily needed for enqueueing
 * scripts and styles.
 */

declare(strict_types=1);

namespace Everpark\Tools\Hooks;

use Attribute;

#[Attribute(
	Attribute::IS_REPEATABLE
	| Attribute::TARGET_CLASS_CONSTANT
	| Attribute::TARGET_METHOD
	| Attribute::TARGET_PROPERTY
)]
class Action extends Filter
{
	/**
	 * Registers the action hook.
	 */
	public function register(callable $method, int $arguments = 1): void
	{
		add_action($this->hook, $method, intval($this->priority), $arguments);
	}
}
