<?php
/**
 * Templates: the front page defaults to the page template without a title.
 *
 * A static front page usually opens with its own hero or heading, so showing
 * its title ("Home") above it is rarely wanted. When the front page has no
 * template assigned, Emma uses `page-no-title` in place of `page`; a template
 * picked for the page, or a `page-{slug}` / `page-{id}` template, still wins.
 *
 * @package Emma
 * @since 3.0.0
 */

if ( ! function_exists( 'emma_front_page_template_hierarchy' ) ) :
	/**
	 * Puts `page-no-title` ahead of `page` for a static front page.
	 *
	 * @since 3.0.0
	 *
	 * @param string[] $templates Template candidates, most specific first.
	 * @return string[] The candidates.
	 */
	function emma_front_page_template_hierarchy( $templates ) {
		if ( ! is_front_page() || get_page_template_slug() ) {
			return $templates;
		}

		$page = array_search( 'page.php', $templates, true );
		if ( false !== $page ) {
			array_splice( $templates, $page, 0, 'page-no-title.php' );
		}

		return $templates;
	}
endif;
add_filter( 'page_template_hierarchy', 'emma_front_page_template_hierarchy' );
