<?php
/**
 * Theme functions file, autoloaded by WordPress, used to load
 * any other necessary PHP files and bootstrap the theme.
 */

declare(strict_types=1);

namespace Everpark;

 # Prevent direct access.
defined('ABSPATH') || exit;

# Load composer autoloader.
if (! class_exists(Theme::class) && is_file(__DIR__ . '/vendor/autoload.php')) {
	require_once __DIR__ . '/vendor/autoload.php';
}

# Bootstrap the theme.
add_action('after_setup_theme', fn() => theme()->boot(), PHP_INT_MIN);
