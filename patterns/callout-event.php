<?php
/**
 * Title: Callout: event
 * Slug: emma/callout-event
 * Categories: call-to-action
 * Viewport width: 1280
 * Description: A gray panel with a colored top rule for an event: title, date and time, venue, a short description and a button.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"className":"is-style-callout-ruled","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-callout-ruled"><!-- wp:heading {"level":3,"className":"is-style-eyebrow"} -->
<h3 class="wp-block-heading is-style-eyebrow"><?php echo esc_html_x( 'Event title', 'Callout eyebrow heading placeholder', 'emma' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><strong><?php echo esc_html_x( 'Tuesday, October 10, 5:30 – 7:00 PM', 'Event date and time placeholder', 'emma' ); ?></strong><br><em><?php echo esc_html_x( 'Venue name', 'Event venue placeholder', 'emma' ); ?></em><br><em><?php echo esc_html_x( 'Street address, City, ST 00000', 'Event address placeholder', 'emma' ); ?></em></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'A sentence or two about the event and who it is for.', 'Event description placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php echo esc_html_x( 'Learn more', 'Button label placeholder', 'emma' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
