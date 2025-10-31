<?php
/**
 * Theme functions and definitions
 *
 * @package flocssstarter
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( ! function_exists( 'flocssstarter_setup' ) ) :
function flocssstarter_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'editor-styles' );
    add_editor_style( 'assets/css/main.css' );

    register_nav_menus( [
        'primary' => __( 'Primary Menu', 'flocssstarter' ),
        'footer'  => __( 'Footer Menu', 'flocssstarter' ),
    ] );
}
endif;
add_action( 'after_setup_theme', 'flocssstarter_setup' );

function flocssstarter_scripts() {
    $theme_version = wp_get_theme()->get( 'Version' );
    wp_enqueue_style( 'flocssstarter-style', get_template_directory_uri() . '/assets/css/main.css', [], $theme_version );
    wp_enqueue_script( 'flocssstarter-main', get_template_directory_uri() . '/assets/js/main.js', [], $theme_version, true );
}
add_action( 'wp_enqueue_scripts', 'flocssstarter_scripts' );

// Sidebar example
function flocssstarter_widgets_init() {
    register_sidebar( [
        'name'          => __( 'Sidebar', 'flocssstarter' ),
        'id'            => 'sidebar-1',
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget__title">',
        'after_title'   => '</h2>',
    ] );
}
add_action( 'widgets_init', 'flocssstarter_widgets_init' );

// Example: Custom Post Type & Taxonomy skeleton
function flocssstarter_register_cpt_tax() {
    // CPT
    register_post_type( 'news', [
        'label' => __( 'News', 'flocssstarter' ),
        'public' => true,
        'has_archive' => true,
        'menu_position' => 5,
        'supports' => [ 'title', 'editor', 'thumbnail', 'excerpt', 'author' ],
        'show_in_rest' => true,
    ] );
    // Taxonomy
    register_taxonomy( 'topic', [ 'news' ], [
        'label' => __( 'Topics', 'flocssstarter' ),
        'hierarchical' => true,
        'show_in_rest' => true,
    ] );
}
add_action( 'init', 'flocssstarter_register_cpt_tax' );

