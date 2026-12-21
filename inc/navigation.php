<?php
/**
 * Navigation: menu breakpoint, slide-in submenu panels and the overlay's menu.
 *
 * Core collapses the Navigation block into its overlay toggle below a fixed
 * 600px. Emma collapses it up to `settings.viewport.tablet` instead, so the
 * menu toggle and the block visibility controls share one breakpoint that a
 * child theme can change in its theme.json.
 *
 * @package Emma
 * @since 3.0.0
 */

if ( ! function_exists( 'emma_navigation_breakpoint_css' ) ) :
	/**
	 * Returns the CSS that keeps the overlay toggle up to the tablet breakpoint.
	 *
	 * @since 3.0.0
	 *
	 * @return string CSS, or an empty string when no usable breakpoint is set.
	 */
	function emma_navigation_breakpoint_css() {
		$tablet = wp_get_global_settings( array( 'viewport', 'tablet' ) );
		if ( ! is_string( $tablet ) || ! preg_match( '/^\d+(\.\d+)?(px|em|rem)$/', trim( $tablet ) ) ) {
			return '';
		}

		$open   = '.wp-block-navigation .wp-block-navigation__responsive-container-open:not(.always-shown){display:flex}';
		$inline = '.wp-block-navigation .wp-block-navigation__responsive-container:not(.hidden-by-default):not(.is-menu-open){display:none}';

		return sprintf( '@media (min-width:600px) and (max-width:%s){%s%s}', trim( $tablet ), $open, $inline );
	}
endif;

if ( ! function_exists( 'emma_enqueue_navigation_breakpoint' ) ) :
	/**
	 * Attaches the breakpoint CSS to the Navigation block's stylesheet.
	 *
	 * Attaching it to the block's handle means it only prints on pages that
	 * render a Navigation block.
	 *
	 * @since 3.0.0
	 *
	 * @return void
	 */
	function emma_enqueue_navigation_breakpoint() {
		$css = emma_navigation_breakpoint_css();
		if ( '' !== $css ) {
			wp_add_inline_style( 'wp-block-navigation', $css );
		}
	}
endif;
add_action( 'wp_enqueue_scripts', 'emma_enqueue_navigation_breakpoint' );

if ( ! function_exists( 'emma_navigation_panels' ) ) :
	/**
	 * Turns submenus into slide-in panels for menus with the Slide-in Panels style.
	 *
	 * Core renders a parent as a link plus a small arrow button. Here the whole
	 * row becomes the button, which turns into the Back button of the panel it
	 * opens, so keyboard focus never has to move. The panel starts with the
	 * parent's own link. Core's menu script does the opening and closing.
	 *
	 * The CSS only targets the `emma-panel-parent` class added here, so if core's
	 * markup ever stops matching, the menu falls back to core's dropdowns.
	 *
	 * @since 3.0.0
	 *
	 * @param string $content The rendered Navigation block.
	 * @param array  $block   The parsed block.
	 * @return string The filtered markup.
	 */
	function emma_navigation_panels( $content, $block ) {
		$classes = explode( ' ', $block['attrs']['className'] ?? '' );
		if ( ! in_array( 'is-style-slide-panels', $classes, true ) ) {
			return $content;
		}

		$filtered = preg_replace_callback(
			'~(<li\b[^>]*\bhas-child\b[^>]*>)\s*(<a\b[^>]*>)(.*?)</a>\s*(<button\b[^>]*__toggle\b[^>]*>)(.*?)</button>\s*(<ul\b[^>]*)>~s',
			static function ( $parts ) {
				list( , $item, $link, $label, $button, $icon, $submenu ) = $parts;

				// A mouse passing over a row must not slide its panel in.
				$tags = new WP_HTML_Tag_Processor( $item );
				$tags->next_tag();
				$tags->add_class( 'emma-panel-parent' );
				$tags->remove_attribute( 'data-wp-on--pointerenter' );
				$tags->remove_attribute( 'data-wp-on--pointerleave' );

				// Core stores a submenu's first and last links in the overlay's context
				// unless the submenu declares its own, which would block the Tab key.
				$context = json_decode( (string) $tags->get_attribute( 'data-wp-context' ), true );
				if ( is_array( $context ) ) {
					$context += array(
						'firstFocusableElement' => null,
						'lastFocusableElement'  => null,
					);
					$tags->set_attribute( 'data-wp-context', wp_json_encode( $context ) );
				}
				$item = $tags->get_updated_html();

				// The button now holds the visible label, which names it.
				$tags = new WP_HTML_Tag_Processor( $button );
				$tags->next_tag();
				$tags->remove_attribute( 'aria-label' );
				$tags->remove_class( 'wp-block-navigation__submenu-icon' );
				$tags->add_class( 'wp-block-navigation-item__content' );
				$button = $tags->get_updated_html();

				// A parent with nowhere to go is a heading for its panel, not a link.
				$tags = new WP_HTML_Tag_Processor( $link );
				$tags->next_tag();
				$href   = $tags->get_attribute( 'href' );
				$parent = is_string( $href ) && ! in_array( $href, array( '', '#' ), true )
					? $link . $label . '</a>'
					: '<span class="wp-block-navigation-item__content">' . $label . '</span>';

				return $item . $button . '<span class="emma-panel-label">' . $label . '</span>'
					. '<span class="emma-panel-back">' . esc_html__( 'Back', 'emma' ) . '</span>' . $icon . '</button>'
					. $submenu . '><li class="wp-block-navigation-item emma-panel-title">' . $parent . '</li>';
			},
			$content
		);

		return $filtered ?? $content;
	}
endif;
add_filter( 'render_block_core/navigation', 'emma_navigation_panels', 10, 2 );

if ( ! function_exists( 'emma_overlay_menu' ) ) :
	/**
	 * Holds the menu that an overlay being rendered should show by default.
	 *
	 * @since 3.0.0
	 *
	 * @param int|null $ref Menu ID to store, 0 to clear, or null to only read.
	 * @return int The menu ID, or 0 for none.
	 */
	function emma_overlay_menu( $ref = null ) {
		static $menu = 0;
		if ( null !== $ref ) {
			$menu = (int) $ref;
		}
		return $menu;
	}
endif;

if ( ! function_exists( 'emma_overlay_menu_start' ) ) :
	/**
	 * Gives an overlay's first menu, when none is chosen, the menu that opened it.
	 *
	 * Core would show the site's newest menu instead.
	 *
	 * @since 3.0.0
	 *
	 * @param array $block The parsed block about to render.
	 * @return array The parsed block.
	 */
	function emma_overlay_menu_start( $block ) {
		if ( 'core/navigation' !== ( $block['blockName'] ?? '' ) ) {
			return $block;
		}

		if ( ! empty( $block['attrs']['overlay'] ) ) {
			emma_overlay_menu( $block['attrs']['ref'] ?? 0 );
		} elseif ( emma_overlay_menu() && empty( $block['attrs']['ref'] ) && empty( $block['innerBlocks'] ) ) {
			$block['attrs']['ref'] = emma_overlay_menu();
			emma_overlay_menu( 0 );
		}

		return $block;
	}
endif;
add_filter( 'render_block_data', 'emma_overlay_menu_start' );

if ( ! function_exists( 'emma_overlay_menu_end' ) ) :
	/**
	 * Clears the stored menu once the Navigation block that owns the overlay is done.
	 *
	 * @since 3.0.0
	 *
	 * @param string $content The rendered Navigation block.
	 * @param array  $block   The parsed block.
	 * @return string The unchanged markup.
	 */
	function emma_overlay_menu_end( $content, $block ) {
		if ( ! empty( $block['attrs']['overlay'] ) ) {
			emma_overlay_menu( 0 );
		}
		return $content;
	}
endif;
add_filter( 'render_block_core/navigation', 'emma_overlay_menu_end', 10, 2 );
