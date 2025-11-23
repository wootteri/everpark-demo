<?php
/**
 * Title: Header
 * Slug: everpark/header
 * Categories: header
 * Block Types: core/template-part/header
 * Description: Header with site title and navigation.
 */

?>

<!-- wp:group {"metadata":{"categories":["header"],"patternName":"everpark/header","name":"Header"},"align":"full","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull"><!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:group {"align":"wide","className":"site-header__wrap","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide site-header__wrap"><!-- wp:image {"lightbox":{"enabled":false},"width":"100px","sizeSlug":"full","linkDestination":"custom"} -->
<figure class="wp-block-image size-full is-resized"><a href="<?php echo esc_url( home_url() ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/public/media/svg/logo.svg" alt="Logo" style="width:100px"/></a></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right","orientation":"horizontal"}} -->
<div class="wp-block-group"><!-- wp:navigation {"ref":"","textColor":"ui-black","overlayBackgroundColor":"grey-80","overlayTextColor":"ui-white","className":"wp-block-navigation\u002d\u002dprimary","layout":{"type":"flex","justifyContent":"left","flexWrap":"wrap"}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
