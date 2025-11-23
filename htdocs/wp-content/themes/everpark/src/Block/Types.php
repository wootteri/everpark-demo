<?php
/**
 * Block types class handles actions and filters that are needed for registering/unregistering block types.
 */

declare(strict_types=1);

namespace Everpark\Block;

use WP_Block_Type_Registry;
use Everpark\Contracts\Bootable;
use Everpark\Tools\Hooks\{Action, Filter, Hookable};

class Types implements Bootable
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
   * Sets up the object state.
   */
	public function __construct(
		protected WP_Block_Type_Registry $blocks
	) {}


  /**
   * Filters the list of allowed block types based on user capabilities.
   *
   * This function checks if the current user has the 'edit_theme_options' capability.
   * If the user does not have this capability, certain blocks are removed from the
   * list of allowed block types in the Editor.
   *
   * @param array|bool $allowed_block_types Array of block type slugs, or boolean to enable/disable all.
   * @param object     $block_editor_context The current block editor context.
   *
   * @return array The filtered list of allowed block types. If the current user does not have
   *               the 'edit_theme_options' capability, the list will exclude the disallowed blocks.
   *
   * @link https://developer.wordpress.org/reference/hooks/allowed_block_types_all/
   */
//   #[Filter('allowed_block_types_all', 10,2)]
// 	public function disableBlockTypes($allowed_block_types)
// 	{
//     // Disallow blocks
//     $disallowed_blocks = array(
//       'core/social-links',
//       // 'core/image',
//       'core/social-link',
//     );

//     // Get all registered blocks if $allowed_block_types is not already set.
//     if ( ! is_array( $allowed_block_types ) || empty( $allowed_block_types ) ) {
//       $registered_blocks   = $this->blocks::get_instance()->get_all_registered();
//       $allowed_block_types = array_keys( $registered_blocks );
//     }

//     // Create a new array for the allowed blocks.
//     $filtered_blocks = array();

//     // Loop through each block in the allowed blocks list.
//     foreach ( $allowed_block_types as $block ) {

//       // Check if the block is not in the disallowed blocks list.
//       if ( ! in_array( $block, $disallowed_blocks, true ) ) {
//         // If it's not disallowed, add it to the filtered list.
//           $filtered_blocks[] = $block;
//       }
//     }


//     return $filtered_blocks;

// 	}

}
