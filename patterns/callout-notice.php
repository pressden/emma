<?php
/**
 * Title: Callout: notice
 * Slug: emma/callout-notice
 * Categories: text
 * Viewport width: 1280
 * Description: A gray panel with a single italic sentence, for notices and empty states.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"className":"is-style-callout","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-callout"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"italic"}}} -->
<p style="font-style:italic"><?php echo esc_html_x( 'There is nothing to show here right now. Please check back soon.', 'Notice placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
