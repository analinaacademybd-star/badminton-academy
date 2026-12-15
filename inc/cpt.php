<?php
/**
 * Custom post types and metadata.
 *
 * @package Badminton_Academy
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ba_register_content_types() {
    register_post_type( 'coach', array(
        'labels' => array( 'name' => __( 'Coaches', 'badminton-academy' ), 'singular_name' => __( 'Coach', 'badminton-academy' ), 'add_new_item' => __( 'Add New Coach', 'badminton-academy' ), 'edit_item' => __( 'Edit Coach', 'badminton-academy' ) ),
        'public' => true, 'has_archive' => true, 'rewrite' => array( 'slug' => 'coaches' ),
        'menu_icon' => 'dashicons-groups', 'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
        'show_in_rest' => true,
    ) );
    register_post_type( 'academy_event', array(
        'labels' => array( 'name' => __( 'Academy Events', 'badminton-academy' ), 'singular_name' => __( 'Event', 'badminton-academy' ), 'add_new_item' => __( 'Add New Event', 'badminton-academy' ) ),
        'public' => true, 'has_archive' => true, 'rewrite' => array( 'slug' => 'academy-events' ),
        'menu_icon' => 'dashicons-calendar-alt', 'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
        'show_in_rest' => true,
    ) );
}
add_action( 'init', 'ba_register_content_types' );

function ba_add_coach_meta_boxes() {
    add_meta_box( 'ba_coach_details', __( 'Coach Profile Details', 'badminton-academy' ), 'ba_coach_meta_box', 'coach', 'normal', 'high' );
    add_meta_box( 'ba_event_details', __( 'Event Details', 'badminton-academy' ), 'ba_event_meta_box', 'academy_event', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'ba_add_coach_meta_boxes' );

function ba_meta_field( $post, $key, $label, $type = 'text' ) {
    $value = get_post_meta( $post->ID, $key, true );
    echo '<p><label for="' . esc_attr( $key ) . '"><strong>' . esc_html( $label ) . '</strong></label><br>';
    if ( 'textarea' === $type ) {
        echo '<textarea class="widefat" rows="3" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">' . esc_textarea( $value ) . '</textarea>';
    } else {
        echo '<input class="widefat" type="' . esc_attr( $type ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
    }
    echo '</p>';
}
function ba_coach_meta_box( $post ) {
    wp_nonce_field( 'ba_save_coach', 'ba_coach_nonce' );
    ba_meta_field( $post, '_ba_designation', __( 'Designation', 'badminton-academy' ) );
    ba_meta_field( $post, '_ba_experience', __( 'Experience', 'badminton-academy' ) );
    ba_meta_field( $post, '_ba_certifications', __( 'Certifications', 'badminton-academy' ) );
    ba_meta_field( $post, '_ba_social_facebook', __( 'Facebook URL', 'badminton-academy' ), 'url' );
    ba_meta_field( $post, '_ba_social_instagram', __( 'Instagram URL', 'badminton-academy' ), 'url' );
    ba_meta_field( $post, '_ba_social_linkedin', __( 'LinkedIn URL', 'badminton-academy' ), 'url' );
    ba_meta_field( $post, '_ba_short_bio', __( 'Short description', 'badminton-academy' ), 'textarea' );
}
function ba_event_meta_box( $post ) {
    wp_nonce_field( 'ba_save_event', 'ba_event_nonce' );
    ba_meta_field( $post, '_ba_event_date', __( 'Event date', 'badminton-academy' ), 'date' );
    ba_meta_field( $post, '_ba_event_location', __( 'Location', 'badminton-academy' ) );
    ba_meta_field( $post, '_ba_event_status', __( 'Status (upcoming or past)', 'badminton-academy' ) );
    ba_meta_field( $post, '_ba_event_registration', __( 'Registration URL', 'badminton-academy' ), 'url' );
}
function ba_save_post_meta( $post_id, $type ) {
    $nonce_name = 'coach' === $type ? 'ba_coach_nonce' : 'ba_event_nonce';
    $action = 'coach' === $type ? 'ba_save_coach' : 'ba_save_event';
    if ( ! isset( $_POST[$nonce_name] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[$nonce_name] ) ), $action ) ) { return; }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
    if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }
    $keys = 'coach' === $type
        ? array( '_ba_designation', '_ba_experience', '_ba_certifications', '_ba_social_facebook', '_ba_social_instagram', '_ba_social_linkedin', '_ba_short_bio' )
        : array( '_ba_event_date', '_ba_event_location', '_ba_event_status', '_ba_event_registration' );
    foreach ( $keys as $key ) {
        if ( ! isset( $_POST[$key] ) ) { continue; }
        $raw = wp_unslash( $_POST[$key] );
        $value = false !== strpos( $key, 'social_' ) || '_ba_event_registration' === $key ? esc_url_raw( $raw ) : sanitize_text_field( $raw );
        update_post_meta( $post_id, $key, $value );
    }
}
add_action( 'save_post_coach', function( $id ) { ba_save_post_meta( $id, 'coach' ); } );
add_action( 'save_post_academy_event', function( $id ) { ba_save_post_meta( $id, 'event' ); } );
