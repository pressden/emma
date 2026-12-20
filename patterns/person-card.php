<?php
/**
 * Title: Person card
 * Slug: emma/person-card
 * Categories: team
 * Viewport width: 500
 * Description: A round photo with a name, job title, email and phone, centered.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:image {"width":"200px","aspectRatio":"1","scale":"cover","sizeSlug":"medium","align":"center","className":"is-style-circle"} -->
<figure class="wp-block-image aligncenter size-medium is-resized is-style-circle"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-square.webp' ) ); ?>" alt="" style="aspect-ratio:1;object-fit:cover;width:200px;height:auto"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","textAlign":"center"}}} -->
<p class="has-text-align-center" style="font-weight:700"><?php echo esc_html_x( 'Full Name', 'Person name placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontStyle":"italic","textAlign":"center"}}} -->
<p class="has-text-align-center" style="font-style:italic"><?php echo esc_html_x( 'Job title', 'Person role placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center"><a href="mailto:name@example.com"><?php echo esc_html_x( 'name@example.com', 'Person email placeholder', 'emma' ); ?></a><br><?php echo esc_html_x( '(000) 000-0000', 'Person phone placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
