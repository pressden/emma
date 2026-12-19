<?php
/**
 * Title: Bio row
 * Slug: emma/bio-row
 * Categories: team
 * Viewport width: 1280
 * Description: A round photo beside a name and a short biography, between thin rules. Stack several for a board or staff list.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|gray-400","width":"1px"},"bottom":{"color":"var:preset|color|gray-400","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--gray-400);border-top-width:1px;border-bottom-color:var(--wp--preset--color--gray-400);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"25%"} -->
<div class="wp-block-column" style="flex-basis:25%"><!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"medium","className":"is-style-circle"} -->
<figure class="wp-block-image size-medium is-style-circle"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-square.webp' ) ); ?>" alt="" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"75%"} -->
<div class="wp-block-column" style="flex-basis:75%"><!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}}} -->
<p style="font-weight:700"><?php echo esc_html_x( 'Full Name', 'Person name placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'A short biography: current role, background and community involvement, in two or three sentences.', 'Person biography placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
