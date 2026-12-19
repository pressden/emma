<?php
/**
 * Shortcodes
 *
 * @link https://developer.wordpress.org/plugins/shortcodes/
 *
 * @package Emma
 * @since 0.1
 */

/**
 * Register the theme's shortcodes.
 */
function emma_add_shortcodes() {
	add_shortcode( 'year', 'emma_year_shortcode' );
	add_shortcode( 'site_name', 'emma_site_name_shortcode' );
	add_shortcode( 'flyout_search', 'emma_search_menu_shortcode' );
	add_shortcode( 'flyout_menu', 'emma_flyout_menu_shortcode' );
}
add_action( 'init', 'emma_add_shortcodes' );

/**
 * [year]: the current year in the site's timezone.
 *
 * @return string
 */
function emma_year_shortcode() {
	return esc_html( wp_date( 'Y' ) );
}

/**
 * [site_name]: the site title.
 *
 * @return string
 */
function emma_site_name_shortcode() {
	return esc_html( get_bloginfo( 'name' ) );
}

/**
 * [flyout_search]: the flyout search panel.
 *
 * @return string Rendered markup.
 */
function emma_search_menu_shortcode() {
	wp_enqueue_script( 'emma-flyout-search' );
	ob_start();
	wp_print_styles( 'emma-flyout-search' );
	?>

	<div class="flyout-search__background flyout-search-closer focus-trap"></div>
	<!-- wp:group {"className":"flyout-search","backgroundColor":"white","layout":{"type":"constrained","contentSize":""}} -->
	<div id="flyout-search" style="transform: translateY( -100% ); display: none;" class="wp-block-group flyout-search has-white-background-color has-background">
	<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left"}} -->
	<div class="wp-block-group">
		<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'emma' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search', 'emma' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'emma' ); ?>","buttonUseIcon":true} /-->
		<button class="flyout-search-closer close-icon"><span class="screen-reader-text"><?php esc_html_e( 'Close Search', 'emma' ); ?></span></button>
	</div><!-- /wp:group -->
	</div><!-- /wp:group -->

	<?php
	return do_blocks( ob_get_clean() );
}

/**
 * [flyout_menu]: the flyout navigation panel.
 *
 * Attributes: `menus` and `secondary_menus`, comma-separated wp_navigation post IDs.
 * Without `menus`, every published navigation menu is included.
 *
 * @param array|string $atts Shortcode attributes.
 * @return string Rendered markup.
 */
function emma_flyout_menu_shortcode( $atts = array() ) {
	$atts      = array_change_key_case( (array) $atts, CASE_LOWER );
	$menu_atts = shortcode_atts(
		array(
			'menus'           => null,
			'secondary_menus' => null,
		),
		$atts
	);

	if ( ! $menu_atts['menus'] ) {
		$args = array(
			'post_type' => 'wp_navigation',
		);
	} else {
		$menu_ids = explode( ',', $menu_atts['menus'] );
		$args     = array(
			'post_type' => 'wp_navigation',
			'post__in'  => $menu_ids,
			'orderby'   => 'post__in',
		);
	}

	$query = new WP_Query( $args );

	if ( ! $query->have_posts() ) {
		return '';
	}

	if ( $menu_atts['secondary_menus'] ) {
		$secondary_menu_ids = explode( ',', $menu_atts['secondary_menus'] );
		$secondary_args     = array(
			'post_type' => 'wp_navigation',
			'post__in'  => $secondary_menu_ids,
			'orderby'   => 'post__in',
		);

		$secondary_query = new WP_Query( $secondary_args );
	}

	wp_enqueue_script( 'emma-flyout-menu' );
	ob_start();
	wp_print_styles( 'emma-flyout-menu' );

	?>

	<div class="flyout-menu__background flyout-menu-closer focus-trap"></div>
	<div style="transform: translateX( 100% ); display: none;" id="flyout-menu" class="flyout-menu focus-trap">
	<button class="flyout-menu-closer close-icon"><span class="screen-reader-text"><?php esc_html_e( 'Close Menu', 'emma' ); ?></span></button>
	<div class="flyout-menu__inner-container">
		<div class="flyout-menu__menus">
		<div class="top-menu__inner-container menu-container">
			<ul class="primary-menu">
			<li><button class="flyout-menu-closer menu-back"><?php esc_html_e( 'Close Menu', 'emma' ); ?></button></li>

			<?php
			foreach ( $query->posts as $navigation ) {
				emma_menu_output( parse_blocks( $navigation->post_content ), __( 'Main Menu', 'emma' ) );
			}
			?>

			</ul>

			<?php if ( isset( $secondary_query ) && $secondary_query->have_posts() ) { ?>

			<ul class="secondary-menu">

				<?php
				foreach ( $secondary_query->posts as $navigation ) {
					emma_menu_output( parse_blocks( $navigation->post_content ), __( 'Main Menu', 'emma' ) );
				}
				?>

			</ul>

				<?php
			}
			?>

		</div>
		</div>
	</div>
	</div>

	<?php
	return ob_get_clean();
}

/**
 * Print navigation blocks as nested flyout menu items.
 *
 * @param array  $menu_array       Parsed blocks from a wp_navigation post.
 * @param string $parent_menu_name Label for the submenu's back button.
 */
function emma_menu_output( $menu_array, $parent_menu_name ) {
	foreach ( $menu_array as $menu_item ) {
		$block_name = $menu_item['blockName'] ?? '';
		$attrs      = $menu_item['attrs'] ?? array();
		$class_name = $attrs['className'] ?? '';

		if ( ! $block_name || ! str_starts_with( $block_name, 'core/navigation' ) || str_contains( $class_name, 'flyout-menu-opener' ) ) {
			continue;
		}

		$label = $attrs['label'] ?? '';
		$url   = $attrs['url'] ?? '';
		?>
		<li<?php echo $class_name ? ' class="' . esc_attr( $class_name ) . '"' : ''; ?>>
		<?php if ( ! empty( $menu_item['innerBlocks'] ) ) : ?>
			<details>
				<summary><?php echo wp_kses_post( $label ); ?></summary>
				<div class="submenu menu-container">
					<div class="submenu__inner-container">
						<ul>
							<li><button class="menu-back"><?php echo wp_kses_post( $parent_menu_name ); ?></button></li>
							<li class="top-level-menu-item"><a href="<?php echo esc_url( $url ); ?>"><?php echo wp_kses_post( $label ); ?></a></li>
							<?php emma_menu_output( $menu_item['innerBlocks'], $label ); ?>
						</ul>
					</div>
				</div>
			</details>
		<?php else : ?>
			<a href="<?php echo esc_url( $url ); ?>"<?php echo ! empty( $attrs['opensInNewTab'] ) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo wp_kses_post( $label ); ?></a>
		<?php endif; ?>
		</li>
		<?php
	}
}
