<?php
/**
 * Title: Footer
 * Slug: emma/hidden-footer
 * Inserter: no
 * Description: The footer template part: social links and a sign-up button, two menu columns, then an address and copyright row.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Footer', 'Name of the footer group', 'emma' ); ?>"},"align":"full","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}},"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|60","left":"var(--wp--style--root--padding-left)","right":"var(--wp--style--root--padding-right)"},"blockGap":"var:preset|spacing|60"}},"backgroundColor":"primary","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-color has-primary-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--style--root--padding-right);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--style--root--padding-left)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:heading {"textColor":"white","fontSize":"small","fontFamily":"ui","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.1em","fontWeight":"700"}}} -->
<h2 class="wp-block-heading has-white-color has-text-color has-ui-font-family has-small-font-size" style="font-weight:700;letter-spacing:0.1em;text-transform:uppercase"><?php echo esc_html_x( 'Connect with us', 'Footer heading above the social links', 'emma' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:social-links {"iconColor":"white","iconColorValue":"#ffffff","className":"is-style-logos-only"} -->
<ul class="wp-block-social-links has-icon-color is-style-logos-only"><!-- wp:social-link {"url":"#","service":"facebook"} /-->

<!-- wp:social-link {"url":"#","service":"linkedin"} /-->

<!-- wp:social-link {"url":"#","service":"youtube"} /--></ul>
<!-- /wp:social-links -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button"><?php echo esc_html_x( 'Sign up for updates', 'Footer newsletter call to action', 'emma' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"textColor":"white","fontSize":"small","fontFamily":"ui","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.1em","fontWeight":"700"}}} -->
<h2 class="wp-block-heading has-white-color has-text-color has-ui-font-family has-small-font-size" style="font-weight:700;letter-spacing:0.1em;text-transform:uppercase"><?php echo esc_html_x( 'Explore', 'Footer menu heading', 'emma' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:navigation {"overlayMenu":"never","fontSize":"small","fontFamily":"ui","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","orientation":"vertical"},"ariaLabel":"<?php echo esc_attr_x( 'Explore', 'Accessible name of a footer menu', 'emma' ); ?>"} /--></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"textColor":"white","fontSize":"small","fontFamily":"ui","style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.1em","fontWeight":"700"}}} -->
<h2 class="wp-block-heading has-white-color has-text-color has-ui-font-family has-small-font-size" style="font-weight:700;letter-spacing:0.1em;text-transform:uppercase"><?php echo esc_html_x( 'About', 'Footer menu heading', 'emma' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:navigation {"overlayMenu":"never","fontSize":"small","fontFamily":"ui","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","orientation":"vertical"},"ariaLabel":"<?php echo esc_attr_x( 'About', 'Accessible name of a footer menu', 'emma' ); ?>"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Footer Info', 'Name of the footer address and copyright row', 'emma' ); ?>"},"align":"wide","style":{"border":{"top":{"color":"#ffffff40","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|50"},"elements":{"link":{"color":{"text":"var:preset|color|highlight"}}}},"fontSize":"tiny","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group alignwide has-link-color has-tiny-font-size" style="border-top-color:#ffffff40;border-top-width:1px;padding-top:var(--wp--preset--spacing--50)"><!-- wp:paragraph -->
<p><?php echo esc_html_x( '123 Main Street, City, ST 00000', 'Placeholder street address in the footer', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Copyright', 'Name of the copyright line group', 'emma' ); ?>"},"style":{"spacing":{"blockGap":"0.3em"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph -->
<p><?php echo esc_html_x( '©', 'Copyright sign before the year and site title', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"emma/current-year"}},"name":"<?php echo esc_attr_x( 'Current Year', 'Name of the paragraph bound to the current year', 'emma' ); ?>"}} -->
<p><?php echo esc_html( wp_date( 'Y' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:site-title {"level":0,"isLink":false,"fontSize":"tiny"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
