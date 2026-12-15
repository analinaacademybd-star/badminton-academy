<?php
/**
 * Sanitization helpers.
 *
 * @package Badminton_Academy
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ba_sanitize_text( $value ) { return sanitize_text_field( $value ); }
function ba_sanitize_textarea( $value ) { return sanitize_textarea_field( $value ); }
function ba_sanitize_url( $value ) { return esc_url_raw( $value ); }
function ba_sanitize_email( $value ) { return sanitize_email( $value ); }
function ba_sanitize_html( $value ) { return wp_kses_post( $value ); }
function ba_sanitize_checkbox( $value ) { return (bool) $value; }
function ba_sanitize_number( $value ) { return max( 0, absint( $value ) ); }
function ba_sanitize_color( $value ) {
    $color = sanitize_hex_color( $value );
    return $color ? $color : '#1E40AF';
}
function ba_sanitize_json( $value ) {
    if ( is_array( $value ) ) { $value = wp_json_encode( $value ); }
    $decoded = json_decode( wp_unslash( (string) $value ), true );
    if ( ! is_array( $decoded ) ) { return '[]'; }
    return wp_json_encode( $decoded );
}
function ba_sanitize_embed_url( $value ) {
    $url = esc_url_raw( $value );
    if ( ! $url ) { return ''; }
    $host = wp_parse_url( $url, PHP_URL_HOST );
    $allowed = array( 'youtube.com', 'www.youtube.com', 'youtu.be', 'player.vimeo.com', 'vimeo.com', 'www.google.com', 'maps.google.com' );
    foreach ( $allowed as $domain ) {
        if ( $host === $domain || ( is_string( $host ) && str_ends_with( $host, '.' . $domain ) ) ) { return $url; }
    }
    return '';
}
