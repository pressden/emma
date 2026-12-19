<?php
/**
 * Title: Post list
 * Slug: emma/hidden-post-list
 * Inserter: no
 * Description: The paginated list of posts shared by the blog and archive templates: date, title, excerpt and a read-more link, split by thin rules.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:query {"queryId":5,"query":{"perPage":12,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":true},"layout":{"type":"default"}} -->
<div class="wp-block-query"><!-- wp:post-template -->
<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|gray-400","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--gray-400);border-top-width:1px;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"className":"is-style-kicker"} /-->

<!-- wp:post-title {"isLink":true,"style":{"typography":{"fontWeight":"700"}},"fontSize":"medium"} /-->

<!-- wp:post-excerpt /-->

<!-- wp:read-more {"content":"<?php echo esc_attr_x( 'Read more', 'Link to the full post', 'emma' ); ?>","className":"is-style-chevron"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"paginationArrow":"chevron","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:group {"className":"is-style-callout","layout":{"type":"constrained"}} -->
<div class="wp-block-group is-style-callout"><!-- wp:paragraph {"style":{"typography":{"fontStyle":"italic"}}} -->
<p style="font-style:italic"><?php echo esc_html_x( 'There are no posts here yet.', 'Shown when an archive has no posts', 'emma' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
