<?php
/**
 * Title: Author card
 * Slug: emma/author-card
 * Categories: team
 * Block Types: core/post-author
 * Viewport width: 900
 * Description: The post author's photo, name and biography, taken from their user profile. For the end of a post or a query loop.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Author card', 'Name of the author card group', 'emma' ); ?>"},"style":{"border":{"top":{"color":"var:preset|color|primary","width":"2px"}},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60","right":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"backgroundColor":"gray-200","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group has-gray-200-background-color has-background" style="border-top-color:var(--wp--preset--color--primary);border-top-width:2px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)"><!-- wp:avatar {"isLink":true,"className":"is-style-circle"} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-kicker"} -->
<p class="is-style-kicker"><?php echo esc_html_x( 'Written by', 'Label above the author name', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-author-name {"isLink":true,"style":{"typography":{"fontWeight":"700"}},"textColor":"primary","fontSize":"medium","fontFamily":"heading"} /-->

<!-- wp:post-author-biography {"fontSize":"small"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
