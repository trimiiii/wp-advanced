<?php
/**
 * DS Theme - Advanced WordPress Theme
 * 
 * @package DS_Theme
 * @version 2.0
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Theme Setup
 */
function ds_theme_setup() {
    // Add theme support
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
    
    // Register navigation menu
    register_nav_menu( 'primary', __( 'Primary Menu', 'ds-theme' ) );
    register_nav_menu( 'footer', __( 'Footer Menu', 'ds-theme' ) );
}
add_action( 'after_setup_theme', 'ds_theme_setup' );

/**
 * Enqueue Styles & Scripts
 */
function ds_theme_assets() {
    wp_enqueue_style(
        'ds-style',
        get_stylesheet_uri(),
        array(),
        '2.0',
        'all'
    );
    
    wp_enqueue_script(
        'ds-script',
        get_template_directory_uri() . '/js/custom.js',
        array(),
        '2.0',
        true
    );
    
    // Load Google Fonts
    wp_enqueue_style(
        'google-fonts',
        'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Playfair+Display:wght@700&display=swap',
        array(),
        null
    );
}
add_action( 'wp_enqueue_scripts', 'ds_theme_assets' );

/**
 * Widget Areas
 */
function ds_theme_widgets_init() {
    // Primary Sidebar
    register_sidebar( array(
        'name'          => __( 'Primary Sidebar', 'ds-theme' ),
        'id'            => 'primary-sidebar',
        'description'   => __( 'Main sidebar that appears on the right', 'ds-theme' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
    
    // Footer Widget Areas
    for ( $i = 1; $i <= 3; $i++ ) {
        register_sidebar( array(
            'name'          => sprintf( __( 'Footer Widget Area %d', 'ds-theme' ), $i ),
            'id'            => "footer-$i",
            'description'   => sprintf( __( 'Footer column %d', 'ds-theme' ), $i ),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        ) );
    }
}
add_action( 'widgets_init', 'ds_theme_widgets_init' );

/**
 * Custom excerpt length
 */
function ds_theme_excerpt_length( $length ) {
    return 25;
}
add_filter( 'excerpt_length', 'ds_theme_excerpt_length' );

/**
 * Custom excerpt more
 */
function ds_theme_excerpt_more( $more ) {
    return '... <a href="' . get_permalink() . '" class="read-more">Read More</a>';
}
add_filter( 'excerpt_more', 'ds_theme_excerpt_more' );