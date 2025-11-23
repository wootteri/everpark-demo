<?php
/**
 * Title: Hero
 * Slug: everpark/hero
 * Categories: hero
 * Block Types: core/template-part/hero
 * Description: Hero section with a background image and a title.
 */

?>
<!-- wp:group {"metadata":{"name":"Hero"},"align":"full","className":"wp-block-group\u002d\u002dhero","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull wp-block-group--hero"><!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() ); ?>/public/media/images/placeholder.webp","dimRatio":50,"overlayColor":"ui-black","isUserOverlayColor":true,"contentPosition":"center center","sizeSlug":"full","align":"full","style":{"dimensions":{"aspectRatio":"16/9"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull"><img class="wp-block-cover__image-background size-full" alt="" src="<?php echo esc_url( get_template_directory_uri() ); ?>/public/media/images/placeholder.webp" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-ui-black-background-color has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:spacer {"height":"200px"} -->
<div style="height:200px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|xl"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="wp-block-heading has-text-align-center hyphens-manual">Lorem ipsum dolor sit amet</h1>
<!-- /wp:heading -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">Lorem ipsum</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:spacer {"height":"200px"} -->
<div style="height:200px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group -->
