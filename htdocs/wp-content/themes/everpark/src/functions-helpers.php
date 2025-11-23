<?php

/**
 * The Editor class handles actions and filters that are needed for running
 * when the block editor is in use. This is primarily needed for enqueueing
 * scripts and styles.
 */

declare(strict_types=1);

namespace Everpark;

/**
 * Stores the single instance of the theme in the static `$theme` variable.
 * Any concrete implementation can be accessed by passing in a reference to its
 * abstract identifier via `theme()->get($abstract)`.
 */
function theme(): Theme
{
	static $theme;

	if (! $theme instanceof Theme) {
		do_action('everpark/init', $theme = new Theme());
	}

	return $theme;
}
