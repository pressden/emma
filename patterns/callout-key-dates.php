<?php
/**
 * Title: Callout: key dates
 * Slug: emma/callout-key-dates
 * Categories: text
 * Viewport width: 1280
 * Description: A gray panel with an eyebrow heading and a list of dates with what happens on each.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"className":"is-style-callout","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-callout"><!-- wp:heading {"level":3,"className":"is-style-eyebrow"} -->
<h3 class="wp-block-heading is-style-eyebrow"><?php echo esc_html_x( 'Key dates', 'Callout eyebrow heading placeholder', 'emma' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><strong><?php echo esc_html_x( 'January 1:', 'Key date placeholder', 'emma' ); ?></strong> <?php echo esc_html_x( 'applications open', 'Key date description placeholder', 'emma' ); ?><br><strong><?php echo esc_html_x( 'March 15:', 'Key date placeholder', 'emma' ); ?></strong> <?php echo esc_html_x( 'first deadline', 'Key date description placeholder', 'emma' ); ?><br><strong><?php echo esc_html_x( 'July 1:', 'Key date placeholder', 'emma' ); ?></strong> <?php echo esc_html_x( 'final deadline', 'Key date description placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
