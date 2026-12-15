<?php
/**
 * GitHub Releases updater for the Badminton Academy theme.
 * Configure a public GitHub repository in Academy Theme Settings > Updates.
 *
 * @package Badminton_Academy
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Fetch the latest GitHub release and cache it briefly. */
function ba_github_latest_release( $force = false ) {
    $repo = trim( (string) ba_get_setting( 'github_repo', '' ) );
    if ( ! preg_match( '#^[A-Za-z0-9_.-]+/[A-Za-z0-9_.-]+$#', $repo ) ) {
        return new WP_Error( 'ba_updater_no_repo', __( 'Add a GitHub repository in Academy Theme Settings → Updates.', 'badminton-academy' ) );
    }

    $cache_key = 'ba_github_release_' . md5( strtolower( $repo ) );
    if ( ! $force ) {
        $cached = get_transient( $cache_key );
        if ( false !== $cached ) { return $cached; }
    }

    $response = wp_remote_get( 'https://api.github.com/repos/' . $repo . '/releases/latest', array(
        'timeout' => 12,
        'headers' => array(
            'Accept' => 'application/vnd.github+json',
            'User-Agent' => 'Badminton-Academy-WordPress-Theme-Updater',
            'X-GitHub-Api-Version' => '2022-11-28',
        ),
    ) );
    if ( is_wp_error( $response ) ) { return $response; }
    if ( 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
        return new WP_Error( 'ba_updater_http', __( 'Could not read the latest GitHub release. Check that the repository is public and has a published release.', 'badminton-academy' ) );
    }

    $release = json_decode( wp_remote_retrieve_body( $response ), true );
    if ( ! is_array( $release ) || empty( $release['tag_name'] ) ) {
        return new WP_Error( 'ba_updater_invalid_release', __( 'GitHub did not return a valid published release.', 'badminton-academy' ) );
    }
    $version = ltrim( sanitize_text_field( $release['tag_name'] ), "vV" );
    if ( ! preg_match( '/^\d+\.\d+\.\d+(?:[-+][A-Za-z0-9.-]+)?$/', $version ) ) {
        return new WP_Error( 'ba_updater_invalid_version', __( 'Release tag must use a version such as 1.1.0 or v1.1.0.', 'badminton-academy' ) );
    }

    $package = '';
    if ( ! empty( $release['assets'] ) && is_array( $release['assets'] ) ) {
        foreach ( $release['assets'] as $asset ) {
            if ( ! empty( $asset['name'] ) && 'badminton-academy.zip' === $asset['name'] && ! empty( $asset['browser_download_url'] ) ) {
                $package = esc_url_raw( $asset['browser_download_url'] );
                break;
            }
        }
    }
    $data = array(
        'version' => $version,
        'package' => $package,
        'url' => ! empty( $release['html_url'] ) ? esc_url_raw( $release['html_url'] ) : 'https://github.com/' . $repo . '/releases',
        'notes' => ! empty( $release['body'] ) ? wp_kses_post( $release['body'] ) : '',
        'published_at' => ! empty( $release['published_at'] ) ? sanitize_text_field( $release['published_at'] ) : '',
        'name' => ! empty( $release['name'] ) ? sanitize_text_field( $release['name'] ) : 'Badminton Academy ' . $version,
    );
    set_transient( $cache_key, $data, 6 * HOUR_IN_SECONDS );
    return $data;
}

/** Inject a release into WordPress' native theme update transient. */
function ba_github_theme_update( $transient ) {
    if ( ! is_object( $transient ) || empty( $transient->checked ) ) { return $transient; }
    $theme_slug = get_template();
    if ( empty( $transient->checked[ $theme_slug ] ) ) { return $transient; }

    $release = ba_github_latest_release();
    if ( is_wp_error( $release ) || empty( $release['package'] ) ) { return $transient; }
    $installed = $transient->checked[ $theme_slug ];
    if ( version_compare( $release['version'], $installed, '>' ) ) {
        $transient->response[ $theme_slug ] = array(
            'theme' => $theme_slug,
            'new_version' => $release['version'],
            'url' => $release['url'],
            'package' => $release['package'],
        );
    } else {
        unset( $transient->response[ $theme_slug ] );
    }
    return $transient;
}
add_filter( 'pre_set_site_transient_update_themes', 'ba_github_theme_update' );

/** Supply release notes in Appearance → Themes → Theme Details. */
function ba_github_theme_info( $result, $action, $args ) {
    if ( 'theme_information' !== $action || empty( $args->slug ) || get_template() !== $args->slug ) { return $result; }
    $release = ba_github_latest_release();
    if ( is_wp_error( $release ) ) { return $result; }
    $info = new stdClass();
    $info->name = 'Badminton Academy';
    $info->slug = get_template();
    $info->version = $release['version'];
    $info->author = '<a href="' . esc_url( $release['url'] ) . '">Academy Theme Studio</a>';
    $info->homepage = $release['url'];
    $info->download_link = $release['package'];
    $info->sections = array( 'description' => __( 'Premium responsive badminton academy theme.', 'badminton-academy' ), 'changelog' => wpautop( $release['notes'] ) );
    return $info;
}
add_filter( 'themes_api', 'ba_github_theme_info', 10, 3 );

/** Clear cached release data when an administrator saves update settings. */
function ba_clear_github_release_cache() {
    $repo = trim( (string) ba_get_setting( 'github_repo', '' ) );
    if ( $repo ) { delete_transient( 'ba_github_release_' . md5( strtolower( $repo ) ) ); }
}
