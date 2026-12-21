<?php
/**
 * Title: Callout: document
 * Slug: emma/callout-document
 * Categories: call-to-action
 * Viewport width: 1280
 * Description: A gray panel with an eyebrow heading, a short paragraph and a link to a document.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"className":"is-style-callout","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-callout"><!-- wp:heading {"level":3,"className":"is-style-eyebrow"} -->
<h3 class="wp-block-heading is-style-eyebrow"><?php echo esc_html_x( 'About this topic', 'Callout eyebrow heading placeholder', 'emma' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'A short paragraph that explains what the document covers.', 'Callout text placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-files"} -->
<ul class="wp-block-list is-style-files"><!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Read the document', 'Link list item placeholder', 'emma' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
