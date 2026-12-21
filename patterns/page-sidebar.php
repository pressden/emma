<?php
/**
 * Title: Page with sidebar
 * Slug: emma/page-sidebar
 * Categories: columns, text
 * Viewport width: 1400
 * Description: The page title and text centered on the page, with a section menu to the left. Use it with the Page without title template.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var(\u002d\u002dwp\u002d\u002dstyle\u002d\u002droot\u002d\u002dpadding-left)","right":"var(\u002d\u002dwp\u002d\u002dstyle\u002d\u002droot\u002d\u002dpadding-right)"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--style--root--padding-right);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--style--root--padding-left)"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Sidebar and content', 'Name of the group that holds a page\'s sidebar and content', 'emma' ); ?>"},"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|70"},"@tablet":{"spacing":{"blockGap":"var:preset|spacing|60"},"layout":{"columnCount":3}},"@mobile":{"spacing":{"blockGap":"var:preset|spacing|60"},"layout":{"columnCount":1}}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":null}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"tagName":"aside","metadata":{"name":"<?php echo esc_attr_x( 'Sidebar', 'Name of the page sidebar group', 'emma' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<aside class="wp-block-group"><!-- wp:heading {"level":3,"style":{"border":{"top":{"color":"var:preset|color|primary","width":"2px"}},"spacing":{"padding":{"top":"var:preset|spacing|50"}}}} -->
<h3 class="wp-block-heading" style="border-top-color:var(--wp--preset--color--primary);border-top-width:2px;padding-top:var(--wp--preset--spacing--50)"><?php echo esc_html_x( 'Section name', 'Sidebar heading placeholder', 'emma' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-menu"} -->
<ul class="wp-block-list is-style-menu"><!-- wp:list-item -->
<li><strong><a href="#"><?php echo esc_html_x( 'This page', 'Sidebar menu current page placeholder', 'emma' ); ?></a></strong></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Second page', 'Sidebar menu link placeholder', 'emma' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Third page', 'Sidebar menu link placeholder', 'emma' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html_x( 'Fourth page', 'Sidebar menu link placeholder', 'emma' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></aside>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Content', 'Name of the page content group', 'emma' ); ?>"},"style":{"layout":{"columnSpan":2},"@mobile":{"layout":{"columnSpan":1}}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-title {"level":1} /-->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'An opening paragraph that says what this page covers and who it is for.', 'Page introduction placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html_x( 'A heading for this section', 'Page section heading placeholder', 'emma' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html_x( 'Text for this section. Add any blocks here; they fill the width of this column.', 'Page section text placeholder', 'emma' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
