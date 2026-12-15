<?php
/**
 * Badminton Academy theme bootstrap.
 *
 * @package Badminton_Academy
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'BA_VERSION', '1.1.0' );
define( 'BA_DIR', get_template_directory() );
define( 'BA_URI', get_template_directory_uri() );

require_once BA_DIR . '/inc/sanitization.php';
require_once BA_DIR . '/inc/settings.php';
require_once BA_DIR . '/inc/cpt.php';
require_once BA_DIR . '/inc/template-functions.php';
require_once BA_DIR . '/inc/schema.php';
require_once BA_DIR . '/inc/updater.php';
if ( is_admin() ) {
    require_once BA_DIR . '/inc/admin/settings-page.php';
}

function ba_setup() {
    load_theme_textdomain( 'badminton-academy', BA_DIR . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'custom-logo', array( 'height' => 100, 'width' => 300, 'flex-height' => true, 'flex-width' => true ) );
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'badminton-academy' ),
        'mobile'  => __( 'Mobile Menu', 'badminton-academy' ),
        'footer'  => __( 'Footer Menu', 'badminton-academy' ),
    ) );
}
add_action( 'after_setup_theme', 'ba_setup' );

function ba_assets() {
    wp_enqueue_style( 'ba-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap', array(), null );
    wp_enqueue_style( 'ba-main', BA_URI . '/assets/css/main.css', array(), BA_VERSION );
    wp_enqueue_style( 'badminton-academy-style', get_stylesheet_uri(), array( 'ba-main' ), BA_VERSION );
    wp_enqueue_script( 'ba-main', BA_URI . '/assets/js/main.js', array(), BA_VERSION, true );
    wp_localize_script( 'ba-main', 'baTheme', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce' => wp_create_nonce( 'ba_theme_nonce' ),
    ) );
    $custom_css = ba_get_setting( 'custom_css', '' );
    if ( $custom_css ) { wp_add_inline_style( 'ba-main', wp_strip_all_tags( $custom_css ) ); }
}
add_action( 'wp_enqueue_scripts', 'ba_assets' );

function ba_admin_assets( $hook ) {
    if ( strpos( $hook, 'ba-academy' ) === false ) { return; }
    wp_enqueue_media();
    wp_enqueue_style( 'ba-admin', BA_URI . '/inc/admin/admin.css', array(), BA_VERSION );
    wp_enqueue_script( 'ba-admin', BA_URI . '/assets/js/admin.js', array( 'jquery', 'jquery-ui-sortable' ), BA_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'ba_admin_assets' );

function ba_content_width() { $GLOBALS['content_width'] = apply_filters( 'ba_content_width', 1200 ); }
add_action( 'after_setup_theme', 'ba_content_width', 0 );

function ba_activate_theme() {
    if ( ! get_option( 'ba_academy_settings' ) ) {
        require_once BA_DIR . '/inc/settings.php';
        add_option( 'ba_academy_settings', ba_default_settings() );
    }
    if ( ! get_option( 'ba_academy_seeded' ) ) {
        $programs = ba_default_settings()['programs'];
        $settings = get_option( 'ba_academy_settings', array() );
        $settings['programs'] = $programs;
        update_option( 'ba_academy_settings', $settings );
        update_option( 'ba_academy_seeded', 1 );
    }
}
add_action( 'after_switch_theme', 'ba_activate_theme' );

function ba_body_classes( $classes ) {
    $classes[] = 'ba-theme';
    if ( wp_is_mobile() ) { $classes[] = 'ba-device-mobile'; }
    return $classes;
}
add_filter( 'body_class', 'ba_body_classes' );

function ba_excerpt_length( $length ) { return 24; }
add_filter( 'excerpt_length', 'ba_excerpt_length', 999 );

function ba_add_meta_description() {
    if ( is_singular() && has_excerpt() ) {
        echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( get_the_excerpt() ) ) . '">' . "\n";
    } elseif ( is_front_page() ) {
        $desc = ba_get_setting( 'seo_description', get_bloginfo( 'description' ) );
        if ( $desc ) { echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n"; }
    }
}
add_action( 'wp_head', 'ba_add_meta_description', 2 );

function ba_header_scripts() {
    $scripts = ba_get_setting( 'header_scripts', '' );
    if ( $scripts && current_user_can( 'unfiltered_html' ) ) { echo $scripts . "\n"; }
}
add_action( 'wp_head', 'ba_header_scripts', 99 );

function ba_footer_scripts() {
    $scripts = ba_get_setting( 'footer_scripts', '' );
    if ( $scripts && current_user_can( 'unfiltered_html' ) ) { echo $scripts . "\n"; }
}
add_action( 'wp_footer', 'ba_footer_scripts', 99 );


function ba_mobile_menu_fallback() {
    echo '<nav aria-label="' . esc_attr__( 'Mobile menu', 'badminton-academy' ) . '"><ul class="drawer-menu">';
    foreach ( array( 'Home' => home_url( '/' ), 'Programs' => home_url( '/#programs' ), 'Coaches' => get_post_type_archive_link( 'coach' ), 'Gallery' => home_url( '/#gallery' ), 'Contact' => home_url( '/#contact' ) ) as $label => $url ) {
        echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
    }
    echo '</ul></nav>';
}

function ba_dynamic_theme_variables() {
    $primary = ba_get_setting( 'primary_color', '#1E40AF' );
    $accent = ba_get_setting( 'accent_color', '#F97316' );
    $red = ba_get_setting( 'secondary_accent', '#EF4444' );
    $heading = preg_replace( '/[^A-Za-z0-9 ,_-]/', '', ba_get_setting( 'heading_font', 'Poppins' ) );
    $body = preg_replace( '/[^A-Za-z0-9 ,_-]/', '', ba_get_setting( 'body_font', 'Inter' ) );
    echo '<style>:root{--ba-primary:' . esc_html( $primary ) . ';--ba-accent:' . esc_html( $accent ) . ';--ba-red:' . esc_html( $red ) . ';--ba-heading:"' . esc_html( $heading ) . '",sans-serif;--ba-body:"' . esc_html( $body ) . '",sans-serif}</style>';
}
add_action( 'wp_head', 'ba_dynamic_theme_variables', 20 );
