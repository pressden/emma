<?php
/**
 * Title: Header
 * Slug: emma/hidden-header
 * Inserter: no
 * Description: The header template part: a sitewide alert bar and the site title.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:group {"lock":{"move":true,"remove":true},"metadata":{"name":"<?php echo esc_attr_x( 'Sitewide Alerts', 'Name of the header alert bar group', 'emma' ); ?>"},"align":"full","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"black","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-color has-black-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php esc_html_e( 'A place for sitewide alerts. Do not remove - hide when not in use.', 'emma' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"backgroundColor":"primary","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-color has-primary-background-color has-text-color has-background has-link-color"><!-- wp:site-title {"textAlign":"center"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
