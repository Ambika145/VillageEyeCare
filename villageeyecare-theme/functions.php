<?php
/**
 * Village Eyecare theme functions.
 *
 * @package Village_Eyecare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

if ( ! defined( 'VILLAGEEYECARE_VERSION' ) ) {
	define( 'VILLAGEEYECARE_VERSION', '1.0.0' );
}

/**
 * Theme setup: core supports and nav menus.
 */
function villageeyecare_setup() {
	// Let WordPress manage the document <title>.
	add_theme_support( 'title-tag' );

	// Featured images.
	add_theme_support( 'post-thumbnails' );

	// Output valid HTML5 for core markup.
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	// Front-end <body> assets via wp_body_open().
	add_theme_support( 'automatic-feed-links' );

	// A primary menu location (the static one-page nav is the fallback).
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'villageeyecare' ),
		)
	);
}
add_action( 'after_setup_theme', 'villageeyecare_setup' );

/**
 * Enqueue styles and scripts.
 */
function villageeyecare_assets() {
	// Google Fonts (Poppins). Loaded first so the main stylesheet can depend on it.
	wp_enqueue_style(
		'villageeyecare-google-fonts',
		'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap',
		array(),
		null
	);

	// Main stylesheet — this is style.css (the file with the theme header block).
	wp_enqueue_style(
		'villageeyecare-style',
		get_stylesheet_uri(),
		array( 'villageeyecare-google-fonts' ),
		VILLAGEEYECARE_VERSION
	);

	// Front-end interactions (navbar, mobile menu, FAQ accordion, scroll animations).
	wp_enqueue_script(
		'villageeyecare-main',
		get_template_directory_uri() . '/assets/js/script.js',
		array(),
		VILLAGEEYECARE_VERSION,
		true // Load in the footer.
	);
}
add_action( 'wp_enqueue_scripts', 'villageeyecare_assets' );

/**
 * Preconnect to the Google Fonts hosts for faster font loading.
 */
function villageeyecare_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type && wp_style_is( 'villageeyecare-google-fonts', 'queue' ) ) {
		$urls[] = array(
			'href' => 'https://fonts.googleapis.com',
		);
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'villageeyecare_resource_hints', 10, 2 );
