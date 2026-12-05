<?php
/**
 * ShubhPress theme setup and asset loading.
 *
 * @package ShubhPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SHUBHPRESS_VERSION', '1.1.0' );

/** Register theme features and navigation locations. */
function shubhpress_setup() {
	load_theme_textdomain( 'shubhpress', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/design-tokens.css' );
	add_editor_style( 'assets/css/global.css' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'appearance-tools' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 72,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'shubhpress' ),
			'footer'  => __( 'Footer Navigation', 'shubhpress' ),
		)
	);
}
add_action( 'after_setup_theme', 'shubhpress_setup' );

/** Enqueue design tokens before global styles for frontend and editor parity. */
function shubhpress_enqueue_assets() {
	wp_enqueue_style(
		'shubhpress-design-tokens',
		get_theme_file_uri( 'assets/css/design-tokens.css' ),
		array(),
		SHUBHPRESS_VERSION
	);
	wp_enqueue_style(
		'shubhpress-global',
		get_theme_file_uri( 'assets/css/global.css' ),
		array( 'shubhpress-design-tokens' ),
		SHUBHPRESS_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'shubhpress_enqueue_assets' );

/** Add a theme class to the body for future mode and layout variants. */
function shubhpress_body_classes( $classes ) {
	$classes[] = 'shubhpress';
	return $classes;
}
add_filter( 'body_class', 'shubhpress_body_classes' );
