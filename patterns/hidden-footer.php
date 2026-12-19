<?php
/**
 * Title: Footer
 * Slug: emma/hidden-footer
 * Inserter: no
 * Description: The footer template part: a copyright line with the current year and the site title.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Footer', 'Name of the footer group', 'emma' ); ?>"},"style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"backgroundColor":"black","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-white-color has-black-background-color has-text-color has-background has-link-color"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Copyright', 'Name of the copyright line group', 'emma' ); ?>"},"style":{"spacing":{"blockGap":"0.3em"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Copyright ©', 'Footer copyright text, followed by the year and site title', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"emma/current-year"}},"name":"<?php echo esc_attr_x( 'Current Year', 'Name of the paragraph bound to the current year', 'emma' ); ?>"}} -->
<p><?php echo esc_html( wp_date( 'Y' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:site-title {"level":0,"isLink":false} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
