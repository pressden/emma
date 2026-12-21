<?php
/**
 * Category filters: an "All" link ahead of the categories.
 *
 * Core's Categories block has no "all posts" item, so a Categories block with
 * the Filters style gets one first in its list, linking to the blog (the posts
 * page, or the home page when it lists the latest posts). It is marked current
 * on the blog, as core marks the category being viewed.
 *
 * @package Emma
 * @since 3.0.0
 */

if ( ! function_exists( 'emma_category_filters_all_link' ) ) :
	/**
	 * Adds the "All" item to a Categories block with the Filters style.
	 *
	 * @since 3.0.0
	 *
	 * @param string $block_content The block's HTML.
	 * @param array  $block         The parsed block.
	 * @return string The block's HTML.
	 */
	function emma_category_filters_all_link( $block_content, $block ) {
		$class = $block['attrs']['className'] ?? '';
		if ( ! empty( $block['attrs']['displayAsDropdown'] ) || ! preg_match( '/(^|\s)is-style-filters(\s|$)/', $class ) ) {
			return $block_content;
		}

		if ( 'page' === get_option( 'show_on_front' ) ) {
			$posts_page = (int) get_option( 'page_for_posts' );
			if ( ! $posts_page ) {
				return $block_content; // No blog index to link to.
			}
			$url = get_permalink( $posts_page );
		} else {
			$url = home_url( '/' );
		}

		$item = sprintf(
			'<li class="cat-item cat-item-all%1$s"><a href="%2$s"%3$s>%4$s</a></li>',
			is_home() ? ' current-cat' : '',
			esc_url( $url ),
			is_home() ? ' aria-current="page"' : '',
			esc_html_x( 'All', 'Archive filter link to all posts', 'emma' )
		);

		// Insert after the list's opening tag.
		return preg_replace_callback(
			'/<ul\b[^>]*>/',
			static function ( $matches ) use ( $item ) {
				return $matches[0] . $item;
			},
			$block_content,
			1
		);
	}
endif;
add_filter( 'render_block_core/categories', 'emma_category_filters_all_link', 10, 2 );
