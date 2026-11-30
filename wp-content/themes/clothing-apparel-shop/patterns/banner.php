<?php
/**
 * Title: Banner
 * Slug: clothing-apparel-shop/banner
 * Categories: clothing-apparel-shop, banner
 */
?>

<!-- wp:group {"style":{"spacing":{"margin":{"top":"0px"},"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"className":"bannerimage","layout":{"type":"constrained","contentSize":"90%"}} -->
<div class="wp-block-group bannerimage" style="margin-top:0px;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() . '/images/banner.png'); ?>","id":1876,"dimRatio":0,"focalPoint":{"x":0.79,"y":0.21},"minHeight":690,"align":"wide","style":{"border":{"radius":"30px"}},"className":"banner-image-cover","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignwide banner-image-cover" style="border-radius:30px;min-height:690px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background wp-image-1876" alt="" src="<?php echo esc_url( get_template_directory_uri() . '/images/banner.png'); ?>" style="object-position:79% 21%" data-object-fit="cover" data-object-position="79% 21%"/><div class="wp-block-cover__inner-container"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center" style="margin-top:0;margin-bottom:0"><!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%"><!-- wp:paragraph {"align":"left","style":{"elements":{"link":{"color":{"text":"#ab7aff"}}},"color":{"text":"#ab7aff"},"typography":{"textTransform":"capitalize","fontSize":"26px"}},"fontFamily":"inter"} -->
<p class="has-text-align-left has-text-color has-link-color has-inter-font-family" style="color:#ab7aff;font-size:26px;text-transform:capitalize"><?php esc_html_e('Premium Collection','clothing-apparel-shop'); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"left","style":{"typography":{"fontSize":"60px","textTransform":"capitalize"}},"fontFamily":"inter"} -->
<h2 class="wp-block-heading has-text-align-left has-inter-font-family" style="font-size:60px;text-transform:capitalize"><?php esc_html_e('Discover The Best Fashion Brand','clothing-apparel-shop'); ?></h2>
<!-- /wp:heading -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"left"}} -->
<div class="wp-block-buttons"><!-- wp:button {"textColor":"white","style":{"color":{"gradient":"linear-gradient(135deg,rgb(155,81,224) 0%,rgb(128,53,255) 100%)"},"border":{"radius":"30px"},"typography":{"textTransform":"capitalize"}},"className":"is-style-fill","fontFamily":"inter"} -->
<div class="wp-block-button is-style-fill has-inter-font-family" style="text-transform:capitalize"><a class="wp-block-button__link has-white-color has-text-color has-background wp-element-button" style="border-radius:30px;background:linear-gradient(135deg,rgb(155,81,224) 0%,rgb(128,53,255) 100%)"><?php esc_html_e('View Collection','clothing-apparel-shop'); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:spacer {"height":"10px"} -->
<div style="height:10px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"className":"service-box","layout":{"type":"constrained","contentSize":"80%"}} -->
<div class="wp-block-group service-box"><!-- wp:cover {"dimRatio":80,"overlayColor":"black","minHeight":150,"style":{"border":{"radius":"30px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover" style="border-radius:30px;min-height:150px"><span aria-hidden="true" class="wp-block-cover__background has-black-background-color has-background-dim-80 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:columns {"verticalAlignment":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white"} -->
<div class="wp-block-columns are-vertically-aligned-center has-white-color has-text-color has-link-color"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"align":"center","id":104,"scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image aligncenter size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/delivery.png'); ?>" alt="" class="wp-image-104" style="object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontStyle":"normal","fontWeight":"500"}},"fontSize":"small","fontFamily":"inter"} -->
<p class="has-text-align-center has-inter-font-family has-small-font-size" style="font-style:normal;font-weight:500"><?php esc_html_e('Free Delivery','clothing-apparel-shop'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"align":"center","id":107,"scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image aligncenter size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/client.png'); ?>" alt="" class="wp-image-107" style="object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontStyle":"normal","fontWeight":"500"}},"fontSize":"small","fontFamily":"inter"} -->
<p class="has-text-align-center has-inter-font-family has-small-font-size" style="font-style:normal;font-weight:500"><?php esc_html_e('Happy Client','clothing-apparel-shop'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"align":"center","id":110,"scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image aligncenter size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/payment.png'); ?>" alt="" class="wp-image-110" style="object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontStyle":"normal","fontWeight":"500"}},"fontSize":"small","fontFamily":"inter"} -->
<p class="has-text-align-center has-inter-font-family has-small-font-size" style="font-style:normal;font-weight:500"><?php esc_html_e('Secure Payment','clothing-apparel-shop'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"align":"center","id":112,"scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image aligncenter size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/support.png'); ?>" alt="" class="wp-image-112" style="object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontStyle":"normal","fontWeight":"500"}},"fontSize":"small","fontFamily":"inter"} -->
<p class="has-text-align-center has-inter-font-family has-small-font-size" style="font-style:normal;font-weight:500"><?php esc_html_e('24/7 Support','clothing-apparel-shop'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"align":"center","id":114,"scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image aligncenter size-full"><img src="<?php echo esc_url( get_template_directory_uri() . '/images/money.png'); ?>" alt="" class="wp-image-114" style="object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontStyle":"normal","fontWeight":"500"}},"fontSize":"small","fontFamily":"inter"} -->
<p class="has-text-align-center has-inter-font-family has-small-font-size" style="font-style:normal;font-weight:500"><?php esc_html_e('Money Back Guarantee','clothing-apparel-shop'); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->







































































