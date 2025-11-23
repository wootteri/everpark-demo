<?php
/**
 * Title: Media & text
 * Slug: everpark/media-text
 * Categories: content
 * Block Types: core/template-part/media-text
 * Description: Ingress & buttons section with a background image and a title.
 */

?>

<!-- wp:group {"metadata":{"name":"Media ja teksti"},"align":"full","className":"wp-block-group\u002d\u002dmedia-text","layout":{"type":"constrained","contentSize":"1800px"}} -->
<div class="wp-block-group alignfull wp-block-group--media-text"><!-- wp:columns {"verticalAlignment":"center","align":"full","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"blockGap":{"top":"0","left":"0"}}},"backgroundColor":"ui-primary"} -->
<div class="wp-block-columns alignfull are-vertically-aligned-center has-ui-primary-background-color has-background" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:column {"verticalAlignment":"center","width":"50%","className":"align-stretch md-order-2"} -->
<div class="wp-block-column is-vertically-aligned-center align-stretch md-order-2" style="flex-basis:50%"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","className":"full-height","style":{"color":[]}} -->
<figure class="wp-block-image size-full full-height"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/public/media/images/placeholder.webp" alt="" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:group {"className":"wp-block-group\u002d\u002dmedia-text__content","style":{"elements":{"link":{"color":{"text":"var:preset|color|ui-white"}}},"spacing":{"padding":{"top":"var:preset|spacing|md","bottom":"var:preset|spacing|md","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}}},"textColor":"ui-white","layout":{"type":"constrained","justifyContent":"center","contentSize":"544px"}} -->
<div class="wp-block-group wp-block-group--media-text__content has-ui-white-color has-text-color has-link-color" style="padding-top:var(--wp--preset--spacing--md);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--md);padding-left:var(--wp--preset--spacing--sm)"><!-- wp:heading -->
<h2 class="wp-block-heading">Tilaa katon kuntokartoitus</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"paragraph-large"} -->
<p class="has-paragraph-large-font-size">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-icon-arrow"} -->
<div class="wp-block-button is-style-icon-arrow"><a class="wp-block-button__link wp-element-button" href="#">Lorem ipsum</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
