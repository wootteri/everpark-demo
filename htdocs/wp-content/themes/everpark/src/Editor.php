<?php
/**
 * The Editor class handles actions and filters that are needed for running
 * when the block editor is in use. This is primarily needed for enqueueing
 * scripts and styles.
 */

declare(strict_types=1);

namespace Everpark;

use Everpark\Contracts\Bootable;
use Everpark\Tools\Hooks\{Action, Filter, Hookable};

class Editor implements Bootable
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
   * Add frontend styles to the WordPress backend editor.
	 *
   * @link  https://developer.wordpress.org/reference/functions/add_editor_style/
	 */
  #[Action('after_setup_theme')]
	public function addEditorStyles(): void
	{
    add_editor_style(
		  '/public/css/screen.css'
		);

    // @todo: can't get this to work with any of the url functions
    // add_editor_style([
		// 	get_parent_theme_file_uri('public/css/screen.css')
		// ]);
	}

  /**
   * Enqueues editor.js and editor.css on the backend.
   */
  #[Action('enqueue_block_editor_assets')]
  public function enqueueAssets(): void {
    $script_asset = include get_parent_theme_file_path( 'public/js/editor.asset.php'  );
    $style_asset  = include get_parent_theme_file_path( 'public/css/editor.asset.php' );

    wp_enqueue_script(
      'everpark-editor',
      get_theme_file_uri( 'public/js/editor.js' ),
      $script_asset['dependencies'],
      $script_asset['version'],
      true
    );

    wp_enqueue_style(
        'everpark-editor',
        get_theme_file_uri( 'public/css/editor.css' ),
        $style_asset['dependencies'],
        $style_asset['version']
      );

      /**
       *  Set translations for editor scripts.
       *
       *  @link https://developer.wordpress.org/reference/functions/wp_set_script_translations/
       */
      wp_set_script_translations('everpark-editor', 'everpark');
    }


  /**
	 * Customize the block editor settings i.
   *
   * @link https://developer.wordpress.org/reference/hooks/block_editor_settings_all/
	 */
	// #[Filter('block_editor_settings_all', 'last')]
	// public function registerSettings(array $settings): array
	// {
  //   $settings['fontLibraryEnabled'] = false;

  //   return $settings;
	// }
}
