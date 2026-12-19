<?php
/**
 * Navigation: ties the core menu toggle to the theme's tablet breakpoint.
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
