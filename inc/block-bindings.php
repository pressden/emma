<?php
/**
 * Block bindings
 *
 * @link https://developer.wordpress.org/block-editor/reference-guides/block-api/block-bindings/
 *
 * @package Emma
 * @since 3.0.0
 */

if ( ! function_exists( 'emma_current_year_binding' ) ) :
	/**
	 * Value for the emma/current-year binding source.
	 *
	 * @since 3.0.0
	 *
	 * @return string The current year in the site's timezone.
	 */
	function emma_current_year_binding() {
		return wp_date( 'Y' );
	}
endif;

if ( ! function_exists( 'emma_register_block_bindings' ) ) :
	/**
	 * Register the theme's block binding sources.
	 *
	 * @since 3.0.0
	 */
	function emma_register_block_bindings() {
		register_block_bindings_source(
			'emma/current-year',
			array(
				'label'              => __( 'Current year', 'emma' ),
				'get_value_callback' => 'emma_current_year_binding',
			)
		);
	}
endif;
add_action( 'init', 'emma_register_block_bindings' );
