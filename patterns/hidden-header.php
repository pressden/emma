<?php
/**
 * Title: Header
 * Slug: emma/hidden-header
 * Inserter: no
 * Description: The header template part: a sitewide alert bar (hidden until needed), then the site title, navigation and a search toggle.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"lock":{"move":true,"remove":true},"metadata":{"name":"<?php echo esc_attr_x( 'Sitewide Alerts', 'Name of the header alert bar group', 'emma' ); ?>","blockVisibility":false},"align":"full","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"black","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-color has-black-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center"><?php esc_html_e( 'A place for sitewide alerts. Show this bar when there is an alert, hide it again when there is not.', 'emma' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Header Row', 'Name of the header row group', 'emma' ); ?>"},"align":"full","style":{"border":{"bottom":{"color":"var:preset|color|gray-400","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var(--wp--style--root--padding-left)","right":"var(--wp--style--root--padding-right)"}}},"backgroundColor":"white","textColor":"primary","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignfull has-primary-color has-white-background-color has-text-color has-background" style="border-bottom-color:var(--wp--preset--color--gray-400);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--style--root--padding-right);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--style--root--padding-left)"><!-- wp:site-title {"level":0,"fontSize":"small","fontFamily":"ui","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.15em","fontWeight":"400"},"elements":{"link":{"color":{"text":"var:preset|color|primary"},"typography":{"textDecoration":"none"}}}}} /-->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Navigation and Search', 'Name of the group holding the navigation and search', 'emma' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:navigation {"overlay":"navigation-overlay","icon":"menu","textColor":"primary","fontSize":"tiny","fontFamily":"ui","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.1em","fontWeight":"700"},"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"flex","justifyContent":"right","flexWrap":"nowrap"},"ariaLabel":"<?php echo esc_attr_x( 'Primary', 'Accessible name of the main site navigation', 'emma' ); ?>"} /-->

<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'emma' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search', 'emma' ); ?>","buttonText":"<?php esc_attr_e( 'Search', 'emma' ); ?>","buttonPosition":"button-only","buttonUseIcon":true} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
