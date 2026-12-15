<?php
/**
 * Academy Theme Settings admin.
 *
 * @package Badminton_Academy
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ba_admin_sections() {
    return array(
        'global' => __( 'Global Settings', 'badminton-academy' ),
        'header' => __( 'Header', 'badminton-academy' ),
        'hero' => __( 'Hero', 'badminton-academy' ),
        'about' => __( 'About Us', 'badminton-academy' ),
        'programs' => __( 'Programs', 'badminton-academy' ),
        'features' => __( 'Why Choose Us', 'badminton-academy' ),
        'coaches' => __( 'Coaches Section', 'badminton-academy' ),
        'facilities' => __( 'Facilities', 'badminton-academy' ),
        'achievements' => __( 'Achievements', 'badminton-academy' ),
        'gallery' => __( 'Gallery', 'badminton-academy' ),
        'events' => __( 'Tournaments & Events', 'badminton-academy' ),
        'footer' => __( 'Footer', 'badminton-academy' ),
        'updates' => __( 'Updates', 'badminton-academy' ),
    );
}
function ba_admin_fields() {
    return array(
        'global' => array(
            'academy_name'=>array('Academy / site name','text'),'site_tagline'=>array('Tagline / motto','text'),
            'primary_color'=>array('Primary color','color'),'accent_color'=>array('Accent color','color'),'secondary_accent'=>array('Secondary accent','color'),
            'heading_font'=>array('Heading font (Google Fonts name)','text'),'body_font'=>array('Body font (Google Fonts name)','text'),
            'logo'=>array('Logo image URL','media'),'favicon'=>array('Favicon image URL','media'),
            'whatsapp_enabled'=>array('Enable floating WhatsApp button','checkbox'),'whatsapp_number'=>array('WhatsApp number, international format without +','text'),
            'whatsapp_message'=>array('WhatsApp pre-filled message','textarea'),
            'section_visibility'=>array('Homepage section visibility (JSON object)','json'),
            'section_order'=>array('Homepage section order (JSON array)','json'),
            'custom_css'=>array('Custom CSS','code'),'header_scripts'=>array('Header scripts (trusted administrators only)','code'),'footer_scripts'=>array('Footer scripts (trusted administrators only)','code'),
            'seo_description'=>array('SEO description','textarea'),
        ),
        'header' => array('header_cta_text'=>array('Header CTA label','text'),'header_cta_url'=>array('Header CTA URL','url'),'header_phone'=>array('Header phone / WhatsApp number','text')),
        'hero' => array('hero_type'=>array('Desktop background type (image or video)','select'),'hero_image'=>array('Desktop hero image URL','media'),'hero_mobile_image'=>array('Mobile hero image URL','media'),'hero_video'=>array('Desktop MP4 or YouTube/Vimeo URL','url'),'hero_mobile_video'=>array('Mobile MP4 or YouTube/Vimeo URL','url'),'hero_overlay'=>array('Overlay opacity (0–95)','number'),'hero_badge'=>array('Badge text','text'),'hero_title'=>array('Main heading (new lines allowed)','textarea'),'hero_subtitle'=>array('Subheading','textarea'),'hero_button1_text'=>array('Button 1 label','text'),'hero_button1_url'=>array('Button 1 URL','url'),'hero_button2_text'=>array('Button 2 label','text'),'hero_button2_url'=>array('Button 2 URL','url'),'stats_enabled'=>array('Show stats strip','checkbox'),'stats'=>array('Stats repeater JSON','json')),
        'about' => array('about_title'=>array('Section title','text'),'about_subtitle'=>array('Subtitle','text'),'about_content'=>array('Content (HTML allowed)','html'),'about_media'=>array('Image or video URL','media'),'about_media_type'=>array('Media type (image or video)','select'),'about_button_text'=>array('Read More label','text'),'about_button_url'=>array('Read More URL','url'),'about_highlights'=>array('Highlights repeater JSON','json')),
        'programs' => array('programs_title'=>array('Section title','text'),'programs_subtitle'=>array('Subtitle','text'),'programs'=>array('Programs repeater JSON','json')),
        'features' => array('features_title'=>array('Section title','text'),'features_subtitle'=>array('Subtitle','text'),'features'=>array('Feature boxes repeater JSON','json')),
        'coaches' => array('coaches_title'=>array('Section title','text'),'coaches_subtitle'=>array('Subtitle','text'),'coaches_count'=>array('Number of coaches to show','number'),'coaches_button_text'=>array('View all button label','text'),'coaches_button_url'=>array('View all URL (blank uses archive)','url')),
        'facilities' => array('facilities_title'=>array('Section title','text'),'facilities_subtitle'=>array('Subtitle','text'),'facilities'=>array('Facilities repeater JSON','json')),
        'achievements' => array('achievements_title'=>array('Section title','text'),'achievements_subtitle'=>array('Subtitle','text'),'achievements'=>array('Achievements repeater JSON','json'),'achievement_stats'=>array('Achievement counters JSON','json')),
        'gallery' => array('gallery_title'=>array('Section title','text'),'gallery_subtitle'=>array('Subtitle','text'),'photos_enabled'=>array('Show photos tab','checkbox'),'photos'=>array('Photos repeater JSON','json'),'videos_enabled'=>array('Show videos tab','checkbox'),'videos'=>array('Videos repeater JSON','json')),
        'events' => array('events_title'=>array('Section title','text'),'events_subtitle'=>array('Subtitle','text')),
        'footer' => array('footer_address'=>array('Address','textarea'),'footer_phone'=>array('Phone','text'),'footer_email'=>array('Email','email'),'footer_motto'=>array('Motto','text'),'socials'=>array('Social links repeater JSON','json'),'map_embed'=>array('Google Maps embed URL','url'),'directions_url'=>array('Get directions URL','url'),'copyright'=>array('Copyright text ({year}, {site_name} supported)','text'),'developer_name'=>array('Developer / company name','text'),'developer_url'=>array('Developer URL','url')),
        'updates' => array('github_repo'=>array('Public GitHub repository (owner/repository)','text')),
    );
}
function ba_register_admin_menu() {
    add_menu_page( __( 'Academy Theme Settings', 'badminton-academy' ), __( 'Academy Theme Settings', 'badminton-academy' ), 'manage_options', 'ba-academy', 'ba_render_settings_page', 'dashicons-awards', 59 );
    foreach ( ba_admin_sections() as $slug => $label ) {
        add_submenu_page( 'ba-academy', $label, $label, 'manage_options', 'ba-academy-' . $slug, 'ba_render_settings_page' );
    }
}
add_action( 'admin_menu', 'ba_register_admin_menu' );

function ba_render_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) { return; }
    $sections = ba_admin_sections();
    $page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : 'ba-academy';
    $active = 'global';
    if ( preg_match( '/^ba-academy-(.+)$/', $page, $match ) && isset( $sections[$match[1]] ) ) { $active = $match[1]; }
    $settings = ba_get_settings();
    if ( isset( $_POST['ba_save_settings'] ) ) {
        check_admin_referer( 'ba_save_academy_settings', 'ba_settings_nonce' );
        $fields = ba_admin_fields();
        foreach ( $fields[$active] as $key => $definition ) {
            if ( ! isset( $_POST[$key] ) ) {
                if ( 'checkbox' === $definition[1] ) { $settings[$key] = 0; }
                continue;
            }
            $raw = wp_unslash( $_POST[$key] );
            switch ( $definition[1] ) {
                case 'url': $settings[$key] = ba_sanitize_url( $raw ); break;
                case 'email': $settings[$key] = ba_sanitize_email( $raw ); break;
                case 'color': $settings[$key] = ba_sanitize_color( $raw ); break;
                case 'number': $settings[$key] = min( 95, max( 0, absint( $raw ) ) ); break;
                case 'checkbox': $settings[$key] = 1; break;
                case 'json': $settings[$key] = ba_sanitize_json( $raw ); break;
                case 'html': $settings[$key] = ba_sanitize_html( $raw ); break;
                case 'code': $settings[$key] = current_user_can( 'unfiltered_html' ) ? $raw : ''; break;
                case 'media': $settings[$key] = ba_sanitize_url( $raw ); break;
                case 'select': $settings[$key] = in_array( $raw, array( 'image', 'video' ), true ) ? $raw : 'image'; break;
                default: $settings[$key] = ba_sanitize_textarea( $raw ); break;
            }
        }
        update_option( 'ba_academy_settings', $settings );
        if ( 'updates' === $active && function_exists( 'ba_clear_github_release_cache' ) ) { ba_clear_github_release_cache(); }
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Settings saved successfully.', 'badminton-academy' ) . '</p></div>';
    }
    $fields = ba_admin_fields()[$active];
    echo '<div class="wrap ba-admin-wrap"><h1>' . esc_html__( 'Academy Theme Settings', 'badminton-academy' ) . '</h1>';
    echo '<p class="description">' . esc_html__( 'Manage your academy website content, appearance and features.', 'badminton-academy' ) . '</p>';
    echo '<nav class="ba-admin-tabs">';
    foreach ( $sections as $slug => $label ) {
        $url = 'global' === $slug ? admin_url( 'admin.php?page=ba-academy' ) : admin_url( 'admin.php?page=ba-academy-' . $slug );
        echo '<a class="' . ( $active === $slug ? 'active' : '' ) . '" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
    }
    echo '</nav><form method="post" class="ba-settings-form">';
    wp_nonce_field( 'ba_save_academy_settings', 'ba_settings_nonce' );
    foreach ( $fields as $key => $definition ) {
        $type = $definition[1]; $value = isset( $settings[$key] ) ? $settings[$key] : '';
        echo '<div class="ba-field"><label for="' . esc_attr( $key ) . '">' . esc_html( $definition[0] ) . '</label>';
        if ( 'checkbox' === $type ) {
            echo '<label class="ba-switch"><input type="checkbox" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="1" ' . checked( $value, 1, false ) . '><span></span></label>';
        } elseif ( 'json' === $type || 'code' === $type || 'html' === $type || 'textarea' === $type ) {
            echo '<textarea class="large-text code" rows="' . ( 'json' === $type ? 12 : 6 ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">' . esc_textarea( is_array( $value ) ? wp_json_encode( $value, JSON_PRETTY_PRINT ) : $value ) . '</textarea>';
            if ( 'json' === $type ) { echo '<p class="description">' . esc_html__( 'Edit as a JSON array. Each item is an object; use "visible": false to hide an item where supported.', 'badminton-academy' ) . '</p>'; }
        } elseif ( 'media' === $type ) {
            echo '<div class="ba-media-control"><input class="regular-text" type="url" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '"><button type="button" class="button ba-upload">Choose from Media Library</button></div>';
        } elseif ( 'select' === $type ) {
            echo '<select id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '"><option value="image" ' . selected( $value, 'image', false ) . '>Image</option><option value="video" ' . selected( $value, 'video', false ) . '>Video</option></select>';
        } else {
            $input_type = in_array( $type, array( 'color','number','url','email' ), true ) ? $type : 'text';
            echo '<input class="regular-text" type="' . esc_attr( $input_type ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
        }
        echo '</div>';
    }
    if ( 'updates' === $active ) {
        echo '<div class="notice notice-info inline"><p>' . esc_html__( 'Automatic updates use GitHub Releases. Create a PUBLIC repository, publish a release with a ZIP asset named badminton-academy.zip, and enter its owner/repository here. The ZIP must contain the badminton-academy theme folder at its top level.', 'badminton-academy' ) . '</p></div>';
        $release = function_exists( 'ba_github_latest_release' ) ? ba_github_latest_release( true ) : new WP_Error( 'ba_updater_missing', 'Updater unavailable.' );
        if ( is_wp_error( $release ) ) { echo '<p class="description">' . esc_html( $release->get_error_message() ) . '</p>'; }
        elseif ( empty( $release['package'] ) ) { echo '<p class="description">' . esc_html__( 'Latest release found, but it has no badminton-academy.zip asset yet.', 'badminton-academy' ) . '</p>'; }
        else { echo '<p class="description">' . sprintf( esc_html__( 'Connected. Latest published version: %s. WordPress will show an update when it is newer than the installed version.', 'badminton-academy' ), esc_html( $release['version'] ) ) . '</p>'; }
    }
    submit_button( __( 'Save Settings', 'badminton-academy' ), 'primary', 'ba_save_settings' );
    echo '</form><p class="ba-admin-footnote">' . esc_html__( 'Tip: use the WordPress Menus screen to assign Primary, Mobile and Footer menu locations.', 'badminton-academy' ) . '</p></div>';
}
