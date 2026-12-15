<?php
/**
 * Theme template helpers.
 *
 * @package Badminton_Academy
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ba_media( $url, $alt = '', $class = '', $ratio = '4/3' ) {
    if ( ! $url ) { return; }
    printf( '<img class="%1$s" src="%2$s" alt="%3$s" loading="lazy" decoding="async" style="aspect-ratio:%4$s" />', esc_attr( $class ), esc_url( $url ), esc_attr( $alt ), esc_attr( $ratio ) );
}
function ba_section_heading( $title, $subtitle = '' ) {
    echo '<div class="section-heading reveal">';
    if ( $title ) { echo '<h2>' . esc_html( $title ) . '</h2>'; }
    if ( $subtitle ) { echo '<p>' . esc_html( $subtitle ) . '</p>'; }
    echo '</div>';
}
function ba_button( $label, $url, $class = 'button' ) {
    if ( ! $label || ! $url ) { return; }
    echo '<a class="' . esc_attr( $class ) . '" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
}
function ba_section_enabled( $slug ) {
    $visibility = json_decode( ba_get_setting( 'section_visibility', '{}' ), true );
    return ! is_array( $visibility ) || ! array_key_exists( $slug, $visibility ) || (bool) $visibility[$slug];
}
function ba_render_video( $url, $class = '' ) {
    if ( ! $url ) { return; }
    $youtube = preg_match( '~(?:youtube\.com/watch\?v=|youtu\.be/)([A-Za-z0-9_-]+)~', $url, $m );
    $vimeo = preg_match( '~vimeo\.com/(?:video/)?([0-9]+)~', $url, $v );
    if ( $youtube ) {
        $src = 'https://www.youtube-nocookie.com/embed/' . rawurlencode( $m[1] );
        echo '<div class="video-frame ' . esc_attr( $class ) . '"><iframe loading="lazy" src="' . esc_url( $src ) . '" title="' . esc_attr__( 'Academy video', 'badminton-academy' ) . '" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div>';
    } elseif ( $vimeo ) {
        $src = 'https://player.vimeo.com/video/' . rawurlencode( $v[1] );
        echo '<div class="video-frame ' . esc_attr( $class ) . '"><iframe loading="lazy" src="' . esc_url( $src ) . '" title="' . esc_attr__( 'Academy video', 'badminton-academy' ) . '" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe></div>';
    } elseif ( preg_match( '/\.mp4(?:$|\?)/i', $url ) ) {
        echo '<div class="video-frame ' . esc_attr( $class ) . '"><video controls playsinline preload="none"><source src="' . esc_url( $url ) . '" type="video/mp4">' . esc_html__( 'Your browser does not support video.', 'badminton-academy' ) . '</video></div>';
    }
}
function ba_get_events( $status = 'upcoming', $limit = 6 ) {
    $today = current_time( 'Y-m-d' );
    $args = array( 'post_type' => 'academy_event', 'posts_per_page' => $limit, 'meta_key' => '_ba_event_date', 'orderby' => 'meta_value', 'order' => 'upcoming' === $status ? 'ASC' : 'DESC' );
    $args['meta_query'] = array( array( 'key' => '_ba_event_date', 'value' => $today, 'compare' => 'upcoming' === $status ? '>=' : '<', 'type' => 'DATE' ) );
    return new WP_Query( $args );
}
