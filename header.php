<?php
/**
 * Site header.
 *
 * @package Badminton_Academy
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'badminton-academy' ); ?></a>
<header class="site-header" id="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( ba_get_setting( 'academy_name', get_bloginfo( 'name' ) ) ); ?>">
            <?php if ( ba_get_setting( 'logo' ) ) : ?>
                <img src="<?php echo esc_url( ba_get_setting( 'logo' ) ); ?>" alt="<?php echo esc_attr( ba_get_setting( 'academy_name' ) ); ?>" width="160" height="56">
            <?php elseif ( has_custom_logo() ) : the_custom_logo(); else : ?>
                <span class="brand-mark" aria-hidden="true">🏸</span><span><?php echo esc_html( ba_get_setting( 'academy_name', get_bloginfo( 'name' ) ) ); ?></span>
            <?php endif; ?>
        </a>
        <nav class="desktop-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'badminton-academy' ); ?>">
            <?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'fallback_cb' => false, 'menu_class' => 'nav-list' ) ); ?>
        </nav>
        <div class="header-actions">
            <?php ba_button( ba_get_setting( 'header_cta_text' ), ba_get_setting( 'header_cta_url' ), 'button button-small' ); ?>
            <button class="menu-toggle" type="button" aria-label="<?php esc_attr_e( 'Open menu', 'badminton-academy' ); ?>" aria-expanded="false" aria-controls="mobile-drawer"><span></span><span></span><span></span></button>
        </div>
    </div>
</header>
<div class="drawer-backdrop" data-drawer-close></div>
<aside class="mobile-drawer" id="mobile-drawer" aria-label="<?php esc_attr_e( 'Mobile navigation', 'badminton-academy' ); ?>" aria-hidden="true">
    <div class="drawer-top"><strong><?php echo esc_html( ba_get_setting( 'academy_name' ) ); ?></strong><button type="button" class="drawer-close" data-drawer-close aria-label="<?php esc_attr_e( 'Close menu', 'badminton-academy' ); ?>">×</button></div>
    <?php wp_nav_menu( array( 'theme_location' => 'mobile', 'container' => 'nav', 'container_aria_label' => __( 'Mobile menu', 'badminton-academy' ), 'fallback_cb' => 'ba_mobile_menu_fallback', 'menu_class' => 'drawer-menu' ) ); ?>
    <?php ba_button( ba_get_setting( 'header_cta_text' ), ba_get_setting( 'header_cta_url' ), 'button drawer-cta' ); ?>
</aside>
