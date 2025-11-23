<?php
/**
 * Title: Header - transparent
 * Slug: everpark/header-transparent
 * Categories: header
 * Block Types: core/template-part/header
 * Description: Header with logo and navigation, header is position absolute and has transparent background.
 */

?>
<!-- wp:group {"metadata":{"name":"Header"},"align":"full","backgroundColor":"grey-80","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull has-grey-80-background-color has-background"><!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:group {"align":"wide","className":"site-header__wrap","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide site-header__wrap">
<figure class="wp-block-image size-full is-resized"><a href="<?php echo esc_url( home_url() ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/public/media/svg/logo.svg" alt="Logo" style="width:100px"/></a></figure>

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation {"ref":"","textColor":"ui-white","overlayBackgroundColor":"grey-80","overlayTextColor":"ui-white","className":"wp-block-navigation\u002d\u002dprimary","layout":{"type":"flex","justifyContent":"left","flexWrap":"wrap"}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
