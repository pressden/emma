<?php
/**
 * Title: Archive
 * Slug: emma/hidden-archive
 * Template Types: archive
 * Inserter: no
 * Description: The archive template: the archive title with category links, then a paginated list of posts.
 *
 * @package Emma
 * @since 3.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header","area":"header"} /-->

<!-- wp:group {"tagName":"main","className":"entry-content","layout":{"type":"constrained"}} -->
<main class="wp-block-group entry-content"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:query-title {"type":"archive","showPrefix":false} /-->

<!-- wp:categories {"className":"is-style-filters"} /--></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"emma/hidden-post-list"} /--></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer","area":"footer"} /-->
