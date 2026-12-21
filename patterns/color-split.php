<?php
/**
 * Title: Color split
 * Slug: emma/color-split
 * Categories: about, text
 * Viewport width: 1400
 * Description: Two full-width color panels side by side, for vision, mission and values or two focus areas.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:columns {"align":"full","style":{"spacing":{"blockGap":{"left":"0","top":"0"},"margin":{"top":"0","bottom":"0"}}}} -->
<div class="wp-block-columns alignfull" style="margin-top:0;margin-bottom:0"><!-- wp:column {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var(\u002d\u002dwp\u002d\u002dstyle\u002d\u002droot\u002d\u002dpadding-left)","right":"var(\u002d\u002dwp\u002d\u002dstyle\u002d\u002droot\u002d\u002dpadding-right)"}},"elements":{"link":{"color":{"text":"var:preset|color|highlight"}}}},"backgroundColor":"secondary","textColor":"white"} -->
<div class="wp-block-column has-white-color has-secondary-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--style--root--padding-right);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--style--root--padding-left)"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Vision', 'Name of a ruled section group', 'emma' ); ?>"},"style":{"border":{"top":{"color":"#ffffff66","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="border-top-color:#ffffff66;border-top-width:1px;padding-top:var(--wp--preset--spacing--50)"><!-- wp:paragraph {"className":"is-style-kicker","textColor":"white"} -->
<p class="is-style-kicker has-white-color has-text-color"><?php echo esc_html_x( 'Our vision', 'Small label above a section statement', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.3"}},"fontSize":"large","fontFamily":"heading"} -->
<p class="has-heading-font-family has-large-font-size" style="line-height:1.3"><?php echo esc_html_x( 'A short statement of the future you are working toward.', 'Section statement placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Mission', 'Name of a ruled section group', 'emma' ); ?>"},"style":{"border":{"top":{"color":"#ffffff66","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="border-top-color:#ffffff66;border-top-width:1px;padding-top:var(--wp--preset--spacing--50)"><!-- wp:paragraph {"className":"is-style-kicker","textColor":"white"} -->
<p class="is-style-kicker has-white-color has-text-color"><?php echo esc_html_x( 'Our mission', 'Small label above a section statement', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.3"}},"fontSize":"large","fontFamily":"heading"} -->
<p class="has-heading-font-family has-large-font-size" style="line-height:1.3"><?php echo esc_html_x( 'A short statement of what you do every day to get there.', 'Section statement placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var(\u002d\u002dwp\u002d\u002dstyle\u002d\u002droot\u002d\u002dpadding-left)","right":"var(\u002d\u002dwp\u002d\u002dstyle\u002d\u002droot\u002d\u002dpadding-right)"}},"elements":{"link":{"color":{"text":"var:preset|color|highlight"}}}},"backgroundColor":"primary","textColor":"white"} -->
<div class="wp-block-column has-white-color has-primary-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--style--root--padding-right);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--style--root--padding-left)"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Values', 'Name of a ruled section group', 'emma' ); ?>"},"style":{"border":{"top":{"color":"#ffffff66","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="border-top-color:#ffffff66;border-top-width:1px;padding-top:var(--wp--preset--spacing--50)"><!-- wp:paragraph {"className":"is-style-kicker","textColor":"white"} -->
<p class="is-style-kicker has-white-color has-text-color"><?php echo esc_html_x( 'Our values', 'Small label above a section statement', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-square"} -->
<ul class="wp-block-list is-style-square"><!-- wp:list-item -->
<li><strong><?php echo esc_html_x( 'First value:', 'List item lead-in placeholder', 'emma' ); ?></strong> <?php echo esc_html_x( 'a sentence describing what it means in practice.', 'List item text placeholder', 'emma' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo esc_html_x( 'Second value:', 'List item lead-in placeholder', 'emma' ); ?></strong> <?php echo esc_html_x( 'a sentence describing what it means in practice.', 'List item text placeholder', 'emma' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo esc_html_x( 'Third value:', 'List item lead-in placeholder', 'emma' ); ?></strong> <?php echo esc_html_x( 'a sentence describing what it means in practice.', 'List item text placeholder', 'emma' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
