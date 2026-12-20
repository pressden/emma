<?php
/**
 * Title: Report preview
 * Slug: emma/report-preview
 * Categories: featured, media
 * Viewport width: 1400
 * Description: A report or publication: title, a large read link, a note, and the cover image with a shadow.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"66%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66%"><!-- wp:heading {"style":{"typography":{"fontWeight":"700"}},"textColor":"gray-800","fontSize":"medium"} -->
<h2 class="wp-block-heading has-gray-800-color has-text-color has-medium-font-size" style="font-weight:700"><?php echo esc_html_x( 'Report title', 'Report title placeholder', 'emma' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-links","fontSize":"medium"} -->
<ul class="wp-block-list is-style-links has-medium-font-size"><!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Read the report online', 'Report link placeholder', 'emma' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'A note about the report: formats, accessibility or how to get a printed copy.', 'Report note placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"34%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:34%"><!-- wp:image {"aspectRatio":"3/4","scale":"cover","sizeSlug":"medium","style":{"shadow":"var:preset|shadow|natural"}} -->
<figure class="wp-block-image size-medium"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-square.webp' ) ); ?>" alt="" style="box-shadow:var(--wp--preset--shadow--natural);aspect-ratio:3/4;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
