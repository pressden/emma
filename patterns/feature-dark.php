<?php
/**
 * Title: Feature, dark
 * Slug: emma/feature-dark
 * Categories: featured, media
 * Viewport width: 1400
 * Description: A full-width image and text pair on the primary color, image on the right.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:media-text {"align":"full","mediaPosition":"right","mediaType":"image","imageFill":true,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}},"elements":{"link":{"color":{"text":"var:preset|color|highlight"}}}},"backgroundColor":"primary","textColor":"white"} -->
<div class="wp-block-media-text alignfull has-media-on-the-right is-stacked-on-mobile is-image-fill-element has-white-color has-primary-background-color has-text-color has-background has-link-color" style="margin-top:0;margin-bottom:0"><div class="wp-block-media-text__content"><!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|70","right":"var:preset|spacing|70"}},"@tablet":{"spacing":{"padding":{"left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"@mobile":{"spacing":{"padding":{"left":"0","right":"0"}}}},"layout":{"type":"constrained","contentSize":"36rem","wideSize":"48rem","justifyContent":"left"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--70)"><!-- wp:group {"style":{"border":{"top":{"color":"#ffffff66","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="border-top-color:#ffffff66;border-top-width:1px;padding-top:var(--wp--preset--spacing--50)"><!-- wp:heading {"textColor":"white"} -->
<h2 class="wp-block-heading has-white-color has-text-color"><?php echo esc_html_x( 'A heading for this feature', 'Feature heading placeholder', 'emma' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'One or two sentences that introduce the story, report or program, and give a reason to read on.', 'Feature text placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-chevron"} -->
<p class="is-style-chevron"><a href="#"><?php echo esc_html_x( 'Read more', 'Feature link placeholder', 'emma' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-square.webp' ) ); ?>" alt="" style="object-position:50% 50%"/></figure></div>
<!-- /wp:media-text -->
