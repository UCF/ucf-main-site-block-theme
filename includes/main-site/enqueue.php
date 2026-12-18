<?php
/**
 * Child theme assets: front end and block editor.
 *
 * The parent enqueues its own stylesheet as `ucf-theme`. The child's loads after it, so a
 * rule here wins a tie on specificity without needing a stronger selector.
 *
 * @package ucf-main-site-block-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

/**
 * Enqueue the child stylesheet on the front end.
 *
 * WHY: `filemtime()` as the version, as the parent does. The stylesheet is a build artifact,
 * so stamping it with the theme version would ship a rebuilt file behind an unchanged
 * cache key.
 *
 * @return void
 */
function ucf_main_site_enqueue_assets() {
	$css_path = get_stylesheet_directory() . '/build/css/main-site.css';

	if ( ! file_exists( $css_path ) ) {
		return;
	}

	wp_enqueue_style(
		'ucf-main-site',
		get_stylesheet_directory_uri() . '/build/css/main-site.css',
		array( 'ucf-theme' ),
		filemtime( $css_path )
	);
}
add_action( 'wp_enqueue_scripts', 'ucf_main_site_enqueue_assets', 20 );

/**
 * Load the child stylesheet inside the editor canvas.
 *
 * The canvas is an iframe, so `wp_enqueue_style()` never reaches it. The path is relative to
 * this theme's directory; the parent adds its own build/css/main.css the same way.
 *
 * @return void
 */
function ucf_main_site_editor_styles() {
	add_editor_style( 'build/css/main-site.css' );
}
add_action( 'after_setup_theme', 'ucf_main_site_editor_styles', 20 );
