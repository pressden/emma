<?php
/**
 * Title: Timeline
 * Slug: emma/timeline
 * Categories: about, text
 * Viewport width: 1400
 * Description: Milestones in order, alternating either side of a center line on wider screens and stacked on phones. Each entry is a ruled callout with an eyebrow, text, a Read more and an optional round photo; add, remove or reorder entries freely.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"align":"wide","className":"is-style-timeline","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide is-style-timeline"><!-- wp:group {"className":"is-style-callout-ruled","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-callout-ruled"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php echo esc_html_x( '1919 • Where it began', 'Timeline entry eyebrow: year and title|emma', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'One sentence or two on the first milestone: who, what and why it mattered.', 'Timeline entry text placeholder|emma', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html_x( 'Read more', 'Timeline entry details summary|emma', 'emma' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'The longer story behind this milestone, shown when a reader opens Read more.', 'Timeline entry details placeholder|emma', 'emma' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:image {"width":"200px","aspectRatio":"1","scale":"cover","sizeSlug":"medium","align":"center","className":"is-style-circle"} -->
<figure class="wp-block-image aligncenter size-medium is-resized is-style-circle"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-square.webp' ) ); ?>" alt="" style="aspect-ratio:1;object-fit:cover;width:200px;height:auto"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-callout-ruled","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-callout-ruled"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php echo esc_html_x( '1946 • A milestone worth telling', 'Timeline entry eyebrow: year and title|emma', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'A short summary of the next milestone.', 'Timeline entry text placeholder|emma', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html_x( 'Read more', 'Timeline entry details summary|emma', 'emma' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'More detail for readers who want it.', 'Timeline entry details placeholder|emma', 'emma' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-callout-ruled","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-callout-ruled"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php echo esc_html_x( '1992 • A tradition takes root', 'Timeline entry eyebrow: year and title|emma', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'A short summary of a later milestone.', 'Timeline entry text placeholder|emma', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html_x( 'Read more', 'Timeline entry details summary|emma', 'emma' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'More detail for readers who want it.', 'Timeline entry details placeholder|emma', 'emma' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:image {"width":"200px","aspectRatio":"1","scale":"cover","sizeSlug":"medium","align":"center","className":"is-style-circle"} -->
<figure class="wp-block-image aligncenter size-medium is-resized is-style-circle"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-square.webp' ) ); ?>" alt="" style="aspect-ratio:1;object-fit:cover;width:200px;height:auto"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-callout-ruled","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-callout-ruled"><!-- wp:paragraph {"className":"is-style-eyebrow"} -->
<p class="is-style-eyebrow"><?php echo esc_html_x( '2019 • Looking ahead', 'Timeline entry eyebrow: year and title|emma', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'A short summary of the most recent milestone.', 'Timeline entry text placeholder|emma', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html_x( 'Read more', 'Timeline entry details summary|emma', 'emma' ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html_x( 'More detail for readers who want it.', 'Timeline entry details placeholder|emma', 'emma' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
