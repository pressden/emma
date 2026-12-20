<?php
/**
 * Title: Navigation Overlay
 * Slug: emma/navigation-overlay
 * Categories: navigation
 * Block Types: core/template-part/navigation-overlay
 * Viewport width: 1280
 * Description: The default navigation overlay: a close button, a vertical menu and a search field.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Navigation Overlay', 'Name of the navigation overlay group', 'emma' ); ?>"},"style":{"dimensions":{"minHeight":"100vh"},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var(--wp--style--root--padding-left)","right":"var(--wp--style--root--padding-right)"}}},"backgroundColor":"white","textColor":"primary","layout":{"type":"default"}} -->
<div class="wp-block-group has-primary-color has-white-background-color has-text-color has-background" style="min-height:100vh;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--style--root--padding-right);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--style--root--padding-left)"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Close Bar', 'Name of the group holding the overlay close button', 'emma' ); ?>"},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation-overlay-close /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"},"fontSize":"medium","ariaLabel":"<?php echo esc_attr_x( 'Primary', 'Accessible name of the main site navigation', 'emma' ); ?>"} /-->

<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'emma' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search', 'emma' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'emma' ); ?>","buttonUseIcon":true,"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} /--></div>
<!-- /wp:group -->
