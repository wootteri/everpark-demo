<?php
/**
 * The Editor class handles actions and filters that are needed for running
 * when the block editor is in use. This is primarily needed for enqueueing
 * scripts and styles.
 */

declare(strict_types=1);

namespace Everpark\Block;

use Everpark\Contracts\Bootable;
use Everpark\Tools\Hooks\{Action, Hookable};

class Assets implements Bootable
{
  use Hookable;

  /**
	 * Boots the component, running its actions/filters.
	 */
	#[\Override]
	public function boot(): void
	{
		$this->hookMethods();
	}


  /**
   * Enqueue automatically individual block stylesheets. These are only loaded when the block is used.
   * Styles are stored in the resources/css/blocks/ directory. Each file should be named `{$block_namespace}/{$block_slug}.css`.
   * Reference: https://make.wordpress.org/core/2021/12/15/using-multiple-stylesheets-per-block/
   *
   * @return void
   */

	#[Action('init', 'last')]
  public static function enqueueStyles(): void {

    // Get all available block types.
    $block_types = glob( get_theme_file_path().'/public/css/blocks/*' );

    $block_types = array_map(
      function( $type_path ) { return basename( $type_path ); },
      $block_types
    );

    foreach ( $block_types as $block_type ) {
      // Get all available block styles of the given block type.
      $block_styles = glob( get_theme_file_path().'/public/css/blocks/'. $block_type . '/*.css' );
      $block_styles = array_map(
        function( $styles_path ) { return basename( $styles_path, '.css' ); },
        $block_styles
      );

      foreach ( $block_styles as $block_style ) {
          // Enqueue individual block stylesheets.
        wp_enqueue_block_style(
          $block_type . '/' . $block_style,
          array(
            'handle' => 'everpark-theme-' . $block_type . '-' . $block_style . '-styles',
            'src'    => get_theme_file_uri( 'public/css/blocks/' . $block_type . '/' . $block_style . '.css' ),

            // Add "path" to allow inlining of block styles when possible.
            'path'   => get_theme_file_path( 'public/css/blocks/' . $block_type . '/' . $block_style . '.css' ),
          ),
        );
      }
    }
  }
}

