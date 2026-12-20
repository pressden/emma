<?php
/**
 * Title: Author byline
 * Slug: emma/author-byline
 * Categories: team
 * Block Types: core/post-author
 * Viewport width: 700
 * Description: A small round photo with "by" the author's name and the post date, for the top of a post.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Byline', 'Name of the author byline group', 'emma' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:avatar {"size":48,"className":"is-style-circle"} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.35em"}},"fontSize":"small","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group has-small-font-size"><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'by', 'Before the post author name', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-author-name {"isLink":true} /-->

<!-- wp:paragraph {"textColor":"gray-600"} -->
<p class="has-gray-600-color has-text-color">·</p>
<!-- /wp:paragraph -->

<!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"textColor":"gray-600"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
