<?php
/**
 * Title: Author card, centered
 * Slug: emma/author-card-centered
 * Categories: team
 * Block Types: core/post-author
 * Viewport width: 500
 * Description: The post author's photo, name and biography, centered, like the person card. Fits grids and query loops.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Author card', 'Name of the author card group', 'emma' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:avatar {"size":160,"isLink":true,"className":"is-style-circle"} /-->

<!-- wp:post-author-name {"isLink":true,"style":{"typography":{"fontWeight":"700","textAlign":"center"}},"textColor":"primary","fontSize":"normal","fontFamily":"heading"} /-->

<!-- wp:post-author-biography {"style":{"typography":{"textAlign":"center"}},"fontSize":"small"} /--></div>
<!-- /wp:group -->
