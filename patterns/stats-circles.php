<?php
/**
 * Title: Statistics in circles
 * Slug: emma/stats-circles
 * Categories: about, text
 * Viewport width: 1400
 * Description: A gray band with a heading, a source note and three statistics set in white circles.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"gray-200","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-gray-200-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","className":"is-style-rule-before","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide is-style-rule-before"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html_x( 'By the numbers', 'Statistics heading placeholder', 'emma' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"italic"}},"fontSize":"small"} -->
<p class="has-small-font-size" style="font-style:italic"><?php echo esc_html_x( 'Source and date for the figures below.', 'Statistics source placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70","top":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-disc","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-disc"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"300","lineHeight":"1"}},"textColor":"primary","fontSize":"giant","fontFamily":"ui"} -->
<p class="has-primary-color has-text-color has-ui-font-family has-giant-font-size" style="font-weight:300;line-height:1"><?php echo esc_html_x( '25', 'Statistic number placeholder', 'emma' ); ?><sup><?php echo esc_html_x( '+', 'Statistic number suffix placeholder', 'emma' ); ?></sup></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.15em"}},"textColor":"primary","fontSize":"small","fontFamily":"ui"} -->
<p class="has-primary-color has-text-color has-ui-font-family has-small-font-size" style="letter-spacing:0.15em;text-transform:uppercase"><?php echo esc_html_x( 'Years of service', 'Statistic label placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"italic"}},"fontSize":"tiny"} -->
<p class="has-tiny-font-size" style="font-style:italic"><?php echo esc_html_x( '(since 2001)', 'Statistic detail placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-disc","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-disc"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"300","lineHeight":"1"}},"textColor":"primary","fontSize":"giant","fontFamily":"ui"} -->
<p class="has-primary-color has-text-color has-ui-font-family has-giant-font-size" style="font-weight:300;line-height:1"><?php echo esc_html_x( '40', 'Statistic number placeholder', 'emma' ); ?><sup><?php echo esc_html_x( 'k', 'Statistic number suffix placeholder', 'emma' ); ?></sup></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.15em"}},"textColor":"primary","fontSize":"small","fontFamily":"ui"} -->
<p class="has-primary-color has-text-color has-ui-font-family has-small-font-size" style="letter-spacing:0.15em;text-transform:uppercase"><?php echo esc_html_x( 'People reached', 'Statistic label placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"italic"}},"fontSize":"tiny"} -->
<p class="has-tiny-font-size" style="font-style:italic"><?php echo esc_html_x( '(last year)', 'Statistic detail placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"is-style-disc","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-disc"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"300","lineHeight":"1"}},"textColor":"primary","fontSize":"giant","fontFamily":"ui"} -->
<p class="has-primary-color has-text-color has-ui-font-family has-giant-font-size" style="font-weight:300;line-height:1"><?php echo esc_html_x( '12', 'Statistic number placeholder', 'emma' ); ?><sup><?php echo esc_html_x( 'm', 'Statistic number suffix placeholder', 'emma' ); ?></sup></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"textTransform":"uppercase","letterSpacing":"0.15em"}},"textColor":"primary","fontSize":"small","fontFamily":"ui"} -->
<p class="has-primary-color has-text-color has-ui-font-family has-small-font-size" style="letter-spacing:0.15em;text-transform:uppercase"><?php echo esc_html_x( 'Dollars granted', 'Statistic label placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"italic"}},"fontSize":"tiny"} -->
<p class="has-tiny-font-size" style="font-style:italic"><?php echo esc_html_x( '(to date)', 'Statistic detail placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
