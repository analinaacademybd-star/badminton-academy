<?php
/**
 * Local business structured data.
 *
 * @package Badminton_Academy
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function ba_output_schema() {
    if ( is_admin() ) { return; }
    $name = ba_get_setting( 'academy_name', get_bloginfo( 'name' ) );
    $data = array(
        '@context' => 'https://schema.org', '@type' => array( 'SportsActivityLocation', 'LocalBusiness' ),
        'name' => $name, 'description' => ba_get_setting( 'seo_description', get_bloginfo( 'description' ) ),
        'url' => home_url( '/' ), 'telephone' => ba_get_setting( 'footer_phone', '' ),
        'email' => ba_get_setting( 'footer_email', '' ), 'address' => array( '@type' => 'PostalAddress', 'streetAddress' => ba_get_setting( 'footer_address', '' ) ),
    );
    $logo = ba_get_setting( 'logo', '' );
    if ( $logo ) { $data['image'] = esc_url_raw( $logo ); }
    echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'ba_output_schema', 30 );
