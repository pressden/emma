<?php
/**
 * Title: 404
 * Slug: emma/hidden-404
 * Template Types: 404
 * Inserter: no
 * Description: The 404 template: a not-found heading and a link back to the homepage.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:template-part {"slug":"header","area":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","className":"entry-content","layout":{"type":"constrained"}} -->
<main class="wp-block-group entry-content"><!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Whoops! That page can’t be found.', 'emma' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">
<?php
/* translators: %s: homepage URL. */
echo wp_kses_post( sprintf( __( 'Hit the back button to go back or <a href="%s">click here to go to our homepage</a>.', 'emma' ), esc_url( home_url( '/' ) ) ) );
?>
</p>
<!-- /wp:paragraph --></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","area":"footer","tagName":"footer"} /-->

<!-- wp:template-part {"slug":"flyout-menu","area":"uncategorized"} /-->
