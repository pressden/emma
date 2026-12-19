<?php
/**
 * Customizer
 *
 * @link https://developer.wordpress.org/themes/customize-api/
 *
 * @since 0.1
 * @package Emma
 */

/**
 * Activate customizer (disabled by default in block themes)
 */
add_action( 'customize_register', '__return_true' );

/**
 * Add Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function emma_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'emma_scripts',
		array(
			'priority'       => 100,
			'capability'     => 'unfiltered_html',
			'theme_supports' => '',
			'title'          => __( 'Header/Footer Scripts', 'emma' ),
			'description'    => '',
		)
	);

	$wp_customize->add_setting(
		'early_homepage_header_scripts',
		array(
			'capability'        => 'unfiltered_html',
			'sanitize_callback' => 'emma_sanitize_unfiltered_html',
		)
	);
	$wp_customize->add_control(
		'early_homepage_header_scripts',
		array(
			'type'        => 'textarea',
			'priority'    => 10,
			'section'     => 'emma_scripts',
			'label'       => __( 'Early Homepage Header Scripts', 'emma' ),
			'description' => sprintf(
				/* translators: %s: an HTML tag name such as <head>. */
				__( 'This code will output as early as possible after the opening %s tag on the homepage. Useful for preloading the homepage LCP image.', 'emma' ),
				'<code>&lt;head&gt;</code>'
			),
		)
	);

	$wp_customize->add_setting(
		'early_header_scripts',
		array(
			'capability'        => 'unfiltered_html',
			'sanitize_callback' => 'emma_sanitize_unfiltered_html',
		)
	);
	$wp_customize->add_control(
		'early_header_scripts',
		array(
			'type'        => 'textarea',
			'priority'    => 10,
			'section'     => 'emma_scripts',
			'label'       => __( 'Early Header Scripts', 'emma' ),
			'description' => sprintf(
				/* translators: %s: an HTML tag name such as <head>. */
				__( 'This code will output as early as possible after the opening %s tag on all pages.', 'emma' ),
				'<code>&lt;head&gt;</code>'
			),
		)
	);

	$wp_customize->add_setting(
		'late_header_scripts',
		array(
			'capability'        => 'unfiltered_html',
			'sanitize_callback' => 'emma_sanitize_unfiltered_html',
		)
	);
	$wp_customize->add_control(
		'late_header_scripts',
		array(
			'type'        => 'textarea',
			'priority'    => 10,
			'section'     => 'emma_scripts',
			'label'       => __( 'Late Header Scripts', 'emma' ),
			'description' => sprintf(
				/* translators: %s: an HTML tag name such as <head>. */
				__( 'This code will output immediately before the closing %s tag on all pages.', 'emma' ),
				'<code>&lt;/head&gt;</code>'
			),
		)
	);

	$wp_customize->add_setting(
		'footer_scripts',
		array(
			'capability'        => 'unfiltered_html',
			'sanitize_callback' => 'emma_sanitize_unfiltered_html',
		)
	);
	$wp_customize->add_control(
		'footer_scripts',
		array(
			'type'        => 'textarea',
			'priority'    => 10,
			'section'     => 'emma_scripts',
			'label'       => __( 'Footer Scripts', 'emma' ),
			'description' => sprintf(
				/* translators: %s: an HTML tag name such as <head>. */
				__( 'This code will output immediately before the closing %s tag on all pages.', 'emma' ),
				'<code>&lt;/body&gt;</code>'
			),
		)
	);

	$wp_customize->add_section(
		'emma_updates',
		array(
			'priority'       => 100,
			'theme_supports' => '',
			'title'          => __( 'Update Settings', 'emma' ),
			'description'    => '',
		)
	);

	$wp_customize->add_setting(
		'disable_automatic_updates',
		array(
			'capability'        => 'update_core',
			'sanitize_callback' => 'rest_sanitize_boolean',
		)
	);
	$wp_customize->add_control(
		'disable_automatic_updates',
		array(
			'type'        => 'checkbox',
			'priority'    => 10,
			'section'     => 'emma_updates',
			'label'       => __( 'Disable Automatic Updates', 'emma' ),
			'description' => __( 'Disables all WordPress, theme, and plugin automatic updates.', 'emma' ),
		)
	);
}
add_action( 'customize_register', 'emma_customize_register' );

/**
 * Keep raw script markup for users who may post unfiltered HTML.
 *
 * The setting capability already limits saving to these users; this is a second check.
 *
 * @param string $value Submitted markup.
 * @return string Markup, or an empty string for users without unfiltered_html.
 */
function emma_sanitize_unfiltered_html( $value ) {
	return current_user_can( 'unfiltered_html' ) ? (string) $value : '';
}

/**
 * Echo early homepage header scripts into wp_head().
 */
function emma_early_homepage_header_scripts() {
	if ( is_front_page() ) {
		echo get_theme_mod( 'early_homepage_header_scripts', '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Raw markup by design; only users with unfiltered_html can save it.
	}
}
add_action( 'wp_head', 'emma_early_homepage_header_scripts', 1 );

/**
 * Echo early header scripts into wp_head().
 */
function emma_early_header_scripts() {
	echo get_theme_mod( 'early_header_scripts', '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Raw markup by design; only users with unfiltered_html can save it.
}
add_action( 'wp_head', 'emma_early_header_scripts', 1 );

/**
 * Echo late header scripts into wp_head().
 */
function emma_late_header_scripts() {
	echo get_theme_mod( 'late_header_scripts', '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Raw markup by design; only users with unfiltered_html can save it.
}
add_action( 'wp_head', 'emma_late_header_scripts', 100 );

/**
 * Echo footer scripts into wp_footer().
 */
function emma_footer_scripts() {
	echo get_theme_mod( 'footer_scripts', '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Raw markup by design; only users with unfiltered_html can save it.
}
add_action( 'wp_footer', 'emma_footer_scripts' );

/**
 * Disables automatic updates if option is selected
 */
function emma_disabled_automatic_updates() {
	if ( get_theme_mod( 'disable_automatic_updates' ) ) {
		return true;
	}
	return false;
}
add_filter( 'automatic_updater_disabled', 'emma_disabled_automatic_updates' );
