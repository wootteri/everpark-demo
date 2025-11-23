/**
 * Registers or unregisters block variations.
 *
 * Use this file to register or unregister block variations.
 */

import domReady from '@wordpress/dom-ready';

//Example of how to register a block variation

// domReady(() => {
//   wp.blocks.registerBlockVariation(
//     'core/media-text',
//     {
//       name: 'media-text-custom',
//       title: 'Media & Text Custom',
//       attributes: {
//         align: 'wide',
//         backgroundColor: 'accent-1'
//       },
//           isActive: [ 'backgroundColor' ]
//     }
//   );
// });

/**
 * Unregister embed block variations
 *
 * Add allowed embed blocks to the allowedEmbedBlocks array. By default only youtube is allowed.
 */

domReady(() => {
  const allowedEmbedBlocks = [
    'youtube',
  ];
  wp.blocks.getBlockVariations('core/embed').forEach(function (blockVariation) {
    if (-1 === allowedEmbedBlocks.indexOf(blockVariation.name)) {
      wp.blocks.unregisterBlockVariation('core/embed', blockVariation.name);
    }
  });
});
