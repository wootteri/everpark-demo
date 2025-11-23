<?php
/**
 * Title: Footer, 3 columns
 * Slug: everpark/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: A footer section with 3 columns.
 */

?>

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|fluid-80","bottom":"var:preset|spacing|fluid-80"},"margin":{"top":"0"}}},"backgroundColor":"ui-black","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-ui-black-background-color has-background" style="margin-top:0;padding-top:var(--wp--preset--spacing--fluid-80);padding-bottom:var(--wp--preset--spacing--fluid-80)"><!-- wp:columns {"align":"wide","className":"justify-between","style":{"elements":{"link":{"color":{"text":"var:preset|color|ui-white"}}},"spacing":{"blockGap":{"left":"var:preset|spacing|lg"}}},"textColor":"ui-white"} -->
<div class="wp-block-columns alignwide justify-between has-ui-white-color has-text-color has-link-color"><!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:group {"style":{"dimensions":{"minHeight":""},"layout":{"selfStretch":"fit","flexSize":null},"spacing":{"blockGap":"var:preset|spacing|xl"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:image {"lightbox":{"enabled":false},"sizeSlug":"full","linkDestination":"custom"} -->
<figure class="wp-block-image size-full"><a href="<?php echo esc_url( home_url() ); ?>" rel="home"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/public/media/svg/logo.svg" alt="Logo"/></a></figure>
<!-- /wp:image -->

<!-- wp:group {"layout":{"type":"constrained","contentSize":"488px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"layout":{"selfStretch":"fixed"}}} -->
<p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Sed posuere interdum sem. Quisque ligula eros ullamcorper quis, lacinia quis facilisis sed sapien. Mauris varius diam vitae arcu.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|lg","left":"var:preset|spacing|lg"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"className":"md-order-2"} -->
<div class="wp-block-column md-order-2"><!-- wp:navigation {"ref":59,"textColor":"ui-white","overlayMenu":"never","style":{"spacing":{"blockGap":"var:preset|spacing|sm"}},"layout":{"type":"flex","orientation":"vertical"},"ariaLabel":"Links"} /--></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|sm"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:heading {"className":"has-medium-font-size","style":{"typography":{"fontStyle":"normal","fontWeight":"600"}},"fontSize":"paragraph-regular","fontFamily":"body"} -->
<h2 class="wp-block-heading has-medium-font-size has-body-font-family has-paragraph-regular-font-size" style="font-style:normal;font-weight:600"><strong>Lorem ipsum</strong></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Y-tunnus: 1111111–1</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Lorem ipsum 2<br>00000 Ipsum</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|ui-primary"}}}},"textColor":"ui-primary"} -->
<p class="has-ui-primary-color has-text-color has-link-color"><strong>p. <a href="tel:+358445075524">050 123 4567</a></strong></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:social-links {"iconBackgroundColorValue":"#111111","size":"has-normal-icon-size","className":"is-style-default","style":{"spacing":{"blockGap":{"top":"0","left":"0"}}}} -->
<ul class="wp-block-social-links has-normal-icon-size has-icon-background-color is-style-default"><!-- wp:social-link {"url":"#","service":"facebook"} /-->

<!-- wp:social-link {"url":"#","service":"instagram"} /-->

<!-- wp:social-link {"url":"#","service":"linkedin"} /-->

<!-- wp:social-link {"url":"#","service":"x"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|lg","bottom":"0"}}}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--lg);padding-bottom:0"><!-- wp:navigation {"ref":62,"textColor":"ui-white","overlayMenu":"never","style":{"typography":{"fontStyle":"normal","fontWeight":"400","fontSize":"1rem"},"spacing":{"blockGap":"var:preset|spacing|md"}},"layout":{"type":"flex","orientation":"horizontal","justifyContent":"left"},"ariaLabel":"Legal links"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
