<?php
/**
 * Title: Navigation Overlay with two menus
 * Slug: emma/navigation-overlay-split
 * Categories: navigation
 * Block Types: core/template-part/navigation-overlay
 * Viewport width: 1280
 * Description: The overlay for the split header: a close button, the header's two menus with slide-in submenu panels, and a search field.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Navigation Overlay', 'Name of the navigation overlay group', 'emma' ); ?>"},"style":{"dimensions":{"minHeight":"100vh"},"spacing":{"blockGap":"0","padding":{"top":"0","bottom":"var:preset|spacing|50","left":"var(--wp--style--root--padding-left)","right":"var(--wp--style--root--padding-right)"}}},"backgroundColor":"white","textColor":"primary","layout":{"type":"default"}} -->
<div class="wp-block-group has-primary-color has-white-background-color has-text-color has-background" style="min-height:100vh;padding-top:0;padding-right:var(--wp--style--root--padding-right);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--style--root--padding-left)"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Close Bar', 'Name of the group holding the overlay close button', 'emma' ); ?>"},"style":{"position":{"type":"sticky","top":"0px"},"spacing":{"padding":{"top":"var:preset|spacing|50","right":"0","bottom":"var:preset|spacing|50","left":"0"}}},"backgroundColor":"white","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:0;padding-bottom:var(--wp--preset--spacing--50);padding-left:0"><!-- wp:navigation-overlay-close /--></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Menus', 'Name of the group holding the overlay menus', 'emma' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:navigation {"overlayMenu":"never","className":"is-style-slide-panels","layout":{"type":"flex","orientation":"vertical"},"fontSize":"normal","ariaLabel":"<?php echo esc_attr_x( 'Primary', 'Accessible name of the main site navigation', 'emma' ); ?>"} /-->

<!-- wp:navigation {"overlayMenu":"never","className":"is-style-slide-panels","layout":{"type":"flex","orientation":"vertical"},"fontSize":"normal","ariaLabel":"<?php echo esc_attr_x( 'Secondary', 'Accessible name of the second header navigation', 'emma' ); ?>"} /--></div>
<!-- /wp:group -->

<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'emma' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search', 'emma' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'emma' ); ?>","buttonUseIcon":true,"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} /--></div>
<!-- /wp:group -->
