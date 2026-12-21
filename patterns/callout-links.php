<?php
/**
 * Title: Callout: link list
 * Slug: emma/callout-links
 * Categories: call-to-action
 * Viewport width: 1280
 * Description: A gray panel with an eyebrow heading and a list of links, each with a chevron.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"className":"is-style-callout","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-callout"><!-- wp:heading {"level":3,"className":"is-style-eyebrow"} -->
<h3 class="wp-block-heading is-style-eyebrow"><?php echo esc_html_x( 'Want to help?', 'Callout eyebrow heading placeholder', 'emma' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-links"} -->
<ul class="wp-block-list is-style-links"><!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Make a gift', 'Link list item placeholder', 'emma' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Get in touch', 'Link list item placeholder', 'emma' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
