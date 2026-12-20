<?php
/**
 * Title: Card with image
 * Slug: emma/card-image
 * Categories: featured
 * Viewport width: 700
 * Description: A gray card with an image across the top, an eyebrow heading, a short text and a button with an external-link icon.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"0","padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"backgroundColor":"gray-200","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group has-gray-200-background-color has-background" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:image {"aspectRatio":"3/1","scale":"cover","sizeSlug":"full"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-wide.webp' ) ); ?>" alt="" style="aspect-ratio:3/1;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:heading {"level":3,"className":"is-style-eyebrow"} -->
<h3 class="wp-block-heading is-style-eyebrow"><?php echo esc_html_x( 'Card title', 'Callout eyebrow heading placeholder', 'emma' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'One sentence about what this card leads to.', 'Card text placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-external"} -->
<div class="wp-block-button is-style-external"><a class="wp-block-button__link wp-element-button"><?php echo esc_html_x( 'Give now', 'Button label placeholder', 'emma' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
