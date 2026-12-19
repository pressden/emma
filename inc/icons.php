<?php
/**
 * Icon set: registered for the core Icon block and exposed as CSS mask variables.
 *
 * A child theme replaces an icon by shipping a file with the same name in its
 * own assets/icons/ folder; both uses resolve child-first.
 *
 * @package Emma
 * @since 3.0.0
 */

if ( ! function_exists( 'emma_icons' ) ) :
	/**
	 * Returns the theme's icons, keyed by file name.
	 *
	 * @since 3.0.0
	 *
	 * @return array<string, string> Icon labels keyed by slug.
	 */
	function emma_icons() {
		return array(
			'chevron-right' => __( 'Chevron right', 'emma' ),
			'chevron-left'  => __( 'Chevron left', 'emma' ),
			'chevron-down'  => __( 'Chevron down', 'emma' ),
			'external'      => __( 'External link', 'emma' ),
			'file'          => __( 'File', 'emma' ),
		);
	}
endif;

if ( ! function_exists( 'emma_register_icons' ) ) :
	/**
	 * Registers the Emma icon collection for the core Icon block.
	 *
	 * @since 3.0.0
	 *
	 * @return void
	 */
	function emma_register_icons() {
		wp_register_icon_collection( 'emma', array( 'label' => __( 'Emma', 'emma' ) ) );

		foreach ( emma_icons() as $slug => $label ) {
			wp_register_icon(
				"emma/$slug",
				array(
					'label'     => $label,
					'file_path' => get_theme_file_path( "assets/icons/$slug.svg" ),
				)
			);
		}
	}
endif;
add_action( 'init', 'emma_register_icons' );

if ( ! function_exists( 'emma_enqueue_icon_variables' ) ) :
	/**
	 * Prints --emma-icon-* custom properties for CSS masks, in the front end and the editor.
	 *
	 * @since 3.0.0
	 *
	 * @return void
	 */
	function emma_enqueue_icon_variables() {
		$css = '';
		foreach ( array_keys( emma_icons() ) as $slug ) {
			$css .= sprintf( '--emma-icon-%s:url(%s);', $slug, esc_url( get_theme_file_uri( "assets/icons/$slug.svg" ) ) );
		}

		wp_register_style( 'emma-icons', false, array(), wp_get_theme( 'emma' )->get( 'Version' ) );
		wp_enqueue_style( 'emma-icons' );
		wp_add_inline_style( 'emma-icons', ":root{{$css}}" );
	}
endif;
add_action( 'enqueue_block_assets', 'emma_enqueue_icon_variables' );
