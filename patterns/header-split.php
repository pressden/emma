<?php
/**
 * Title: Header with utility bar and split navigation
 * Slug: emma/header-split
 * Categories: header
 * Block Types: core/template-part/header
 * Viewport width: 1280
 * Description: A sticky header with a utility bar (menu and call to action), the site title, and two menus separated by a divider. Below the tablet breakpoint the second menu hides and the overlay menu takes over, so give the overlay every link.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Header', 'Name of the header wrapper group', 'emma' ); ?>"},"style":{"position":{"type":"sticky","top":"0px"},"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"lock":{"move":true,"remove":true},"metadata":{"name":"<?php echo esc_attr_x( 'Sitewide Alerts', 'Name of the header alert bar group', 'emma' ); ?>","blockVisibility":false},"align":"full","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"black","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-color has-black-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center"><?php esc_html_e( 'A place for sitewide alerts. Show this bar when there is an alert, hide it again when there is not.', 'emma' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Utility Bar', 'Name of the header utility bar group', 'emma' ); ?>"},"align":"full","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var(--wp--style--root--padding-left)","right":"var(--wp--style--root--padding-right)"},"blockGap":"var:preset|spacing|60"}},"backgroundColor":"primary","textColor":"white","fontSize":"tiny","fontFamily":"ui","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"right"}} -->
<div class="wp-block-group alignfull has-white-color has-primary-background-color has-text-color has-background has-link-color has-ui-font-family has-tiny-font-size" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--style--root--padding-right);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--style--root--padding-left)"><!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","justifyContent":"right"},"ariaLabel":"<?php echo esc_attr_x( 'Utility', 'Accessible name of the header utility navigation', 'emma' ); ?>"} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"white","textColor":"accent"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-accent-color has-white-background-color has-text-color has-background wp-element-button"><?php echo esc_html_x( 'Donate', 'Utility bar call to action', 'emma' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Header Row', 'Name of the header row group', 'emma' ); ?>"},"align":"full","style":{"border":{"bottom":{"color":"var:preset|color|gray-400","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var(--wp--style--root--padding-left)","right":"var(--wp--style--root--padding-right)"}}},"backgroundColor":"white","textColor":"primary","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignfull has-primary-color has-white-background-color has-text-color has-background" style="border-bottom-color:var(--wp--preset--color--gray-400);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--style--root--padding-right);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--style--root--padding-left)"><!-- wp:site-title {"level":0,"fontSize":"small","fontFamily":"ui","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.15em","fontWeight":"400"},"elements":{"link":{"color":{"text":"var:preset|color|primary"},"typography":{"textDecoration":"none"}}}}} /-->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Navigation and Search', 'Name of the group holding the navigation and search', 'emma' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation {"overlay":"navigation-overlay","icon":"menu","textColor":"secondary","fontSize":"tiny","fontFamily":"ui","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.1em","fontWeight":"700"},"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"flex","justifyContent":"right","flexWrap":"nowrap"},"ariaLabel":"<?php echo esc_attr_x( 'Primary', 'Accessible name of the main site navigation', 'emma' ); ?>"} /-->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Secondary Navigation', 'Name of the group holding the second header menu', 'emma' ); ?>","blockVisibility":{"viewport":{"mobile":false,"tablet":false}}},"style":{"border":{"left":{"color":"var:preset|color|gray-400","width":"1px"}},"spacing":{"padding":{"left":"var:preset|spacing|60"}}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group" style="border-left-color:var(--wp--preset--color--gray-400);border-left-width:1px;padding-left:var(--wp--preset--spacing--60)"><!-- wp:navigation {"overlayMenu":"never","textColor":"primary","fontSize":"tiny","fontFamily":"ui","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.1em","fontWeight":"700"},"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"flex","justifyContent":"right","flexWrap":"nowrap"},"ariaLabel":"<?php echo esc_attr_x( 'Secondary', 'Accessible name of the second header navigation', 'emma' ); ?>"} /--></div>
<!-- /wp:group -->

<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'emma' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search', 'emma' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'emma' ); ?>","buttonPosition":"button-only","buttonUseIcon":true} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
