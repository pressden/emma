<?php
/**
 * Enqueues
 *
 * @link https://developer.wordpress.org/themes/core-concepts/including-assets/
 *
 * @since 2.4
 * @package Emma
 */

/**
 * Register and enqueue frontend scripts and styles
 */
function emma_enqueue_frontend() {
	$theme_version = wp_get_theme( get_template() )->get( 'Version' );

	$stylesheet = get_template_directory_uri() . '/css/theme.css';
	wp_enqueue_style( 'emma', $stylesheet, array(), $theme_version );

	if ( is_front_page() ) {
		emma_lazy_load_and_inline_stylesheet( 'emma' );
	}
}
add_action( 'wp_enqueue_scripts', 'emma_enqueue_frontend' );

/**
 * Load the frontend stylesheet inside the iframed block and site editors.
 */
function emma_add_editor_styles() {
	add_editor_style( 'css/theme.css' );
}
add_action( 'after_setup_theme', 'emma_add_editor_styles' );

/**
 * Iterate through color palette defined in theme.json and output additional styles for theme
 */
function emma_global_styles_supplemental_colors() {
	$global_styles = wp_get_global_settings();
	$color_palette = $global_styles['color']['palette']['theme'];

	$supplemental_css = '';
	foreach ( $color_palette as $color ) {
		$slug              = sanitize_html_class( $color['slug'] );
		$supplemental_css .= ".has-$slug-background-color{--bg-color:var(--wp--preset--color--$slug) !important}";
	}

	wp_add_inline_style( 'global-styles', $supplemental_css );
}
add_action( 'wp_enqueue_scripts', 'emma_global_styles_supplemental_colors', 100 );
