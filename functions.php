<?php
/**
 * Child theme bootstrap.
 *
 * Loads includes/main-site/ and does nothing else, following the parent's rule: behavior
 * goes in the file that owns its topic, never here. WordPress runs this file before the
 * parent's functions.php.
 *
 * GOTCHA: the parent loads its own files with `get_theme_file_path()`, which looks in the
 * child theme first. A child file at a path the parent also uses (includes/enqueue.php,
 * build/css/main.css, build/frontend.js, assets/icons/*.svg …) replaces the parent's
 * silently. That is why the child's PHP lives in includes/main-site/ and its stylesheet
 * builds to build/css/main-site.css. Only shadow a parent path on purpose.
 *
 * @package ucf-main-site-block-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

$ucf_main_site_files = array(
	'enqueue', // The child stylesheet, on the front end and in the editor canvas.
);

foreach ( $ucf_main_site_files as $ucf_main_site_file ) {
	require_once get_stylesheet_directory() . "/includes/main-site/{$ucf_main_site_file}.php";
}

unset( $ucf_main_site_files, $ucf_main_site_file );
