<?php
/**
 * CSS Lazy Loading
 *
 * @since 2.5
 */

/**
 * Lazy load CSS for configured stylesheet handles
 *
 * @param string $html  The link tag HTML for the stylesheet
 * @param string $handle The stylesheet handle
 * @param string $href   The stylesheet URL
 * @param string $media  The media attribute value
 */
function emma_lazy_load_stylesheets( $html, $handle, $href, $media ) {
	$lazy_handles = apply_filters( 'emma_lazy_load_css_handles', array() );

	// Early return if no handles are specified or current handle isn't in the list
	if ( empty( $lazy_handles ) || ! in_array( $handle, $lazy_handles, true ) ) {
		return $html;
	}

	// Replace the media attribute and add onload for lazy loading
	$html = str_replace(
		"media='all'",
		"media='print' onload=\"this.media='all'; this.onload=null;\"",
		$html
	);

	// Fallback if media attribute is different or missing
	if ( strpos( $html, 'onload=' ) === false ) {
		$html = str_replace(
			' />',
			" media='print' onload=\"this.media='all'; this.onload=null;\" />",
			$html
		);
	}

	return $html;
}
add_filter( 'style_loader_tag', 'emma_lazy_load_stylesheets', 10, 4 );

/**
 * Prevent WordPress from inlining CSS for specified block handles by removing the 'path' from the style's extra data.
 * This forces WordPress to always load them as separate stylesheets.
 * Useful if you want to lazy load the block stylesheet because it is below the fold.
 */
function emma_prevent_block_css_inlining() {
	$lazy_handles = apply_filters( 'emma_lazy_load_css_handles', array() );

	// Early return if no handles are specified
	if ( empty( $lazy_handles ) ) {
		return;
	}

	foreach ( $lazy_handles as $handle ) {
		// Get the registered style object
		$style = wp_styles()->query( $handle, 'registered' );
		if ( ! $style ) {
			continue;
		}

		// Remove the 'path' property to prevent inlining
		// WordPress checks for this path to determine if it should inline the CSS
		unset( $style->extra['path'] );

		// The CSS will now always be loaded as a <link> tag regardless of size
		// and regardless of your styles_inline_size_limit setting
	}
}
add_action( 'wp_enqueue_scripts', 'emma_prevent_block_css_inlining', PHP_INT_MAX );

/**
 * Get the contents of an enqueued stylesheet
 *
 * @param string $handle The handle of the stylesheet to get the contents of
 * @return string|false The contents of the stylesheet or false if it doesn't exist
 */
function emma_get_enqueued_stylesheet_contents( $handle ) {
	global $wp_styles;

	// Check if the style is registered
	if ( ! isset( $wp_styles->registered[ $handle ] ) ) {
		return false;
	}

	$style = $wp_styles->registered[ $handle ];
	$src   = strtok( $style->src, '?' );

	// Map the URL to a file. Content URL first, so moved wp-content and subdirectory installs work.
	$file_path = '';
	if ( str_starts_with( $src, content_url() ) ) {
		$file_path = WP_CONTENT_DIR . substr( $src, strlen( content_url() ) );
	} elseif ( str_starts_with( $src, home_url() ) ) {
		$file_path = ABSPATH . ltrim( substr( $src, strlen( home_url() ) ), '/' );
	}

	if ( ! $file_path || ! is_readable( $file_path ) ) {
		return false;
	}

	$contents = file_get_contents( $file_path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.

	// Relative url() paths are written for the stylesheet's location; make them absolute once inlined.
	$base = trailingslashit( dirname( $src ) );
	return preg_replace( '#url\(\s*([\'"]?)(?![a-z]+:|/|\#)#i', 'url($1' . $base, $contents );
}

/**
 * Lazy load a stylesheet
 *
 * @param string $handle The handle of the stylesheet to lazy load
 */
function emma_lazy_load_stylesheet( $handle ) {
	add_filter(
		'emma_lazy_load_css_handles',
		function ( $lazy_handles ) use ( $handle ) {
			return array_merge( $lazy_handles, array( $handle ) );
		},
		10,
		1
	);
}

/**
 * Lazy load and inline a stylesheet
 * Useful if you want to prevent render blocking, but cache the stylesheet for other pages that will load it normally
 *
 * @param string $handle The handle of the stylesheet to lazy load and inline
 */
function emma_lazy_load_and_inline_stylesheet( $handle ) {
	$contents = emma_get_enqueued_stylesheet_contents( $handle );
	if ( $contents ) {
		wp_add_inline_style( $handle, $contents );
	}
	emma_lazy_load_stylesheet( $handle );
}
