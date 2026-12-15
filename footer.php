<?php
/**
 * Site footer.
 *
 * @package Badminton_Academy
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$copyright = str_replace( array( '{year}', '{site_name}' ), array( wp_date( 'Y' ), ba_get_setting( 'academy_name', get_bloginfo( 'name' ) ) ), ba_get_setting( 'copyright' ) );
?>
<footer class="site-footer" id="contact">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="brand footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <?php if ( ba_get_setting( 'logo' ) ) : ?><img src="<?php echo esc_url( ba_get_setting( 'logo' ) ); ?>" alt="<?php echo esc_attr( ba_get_setting( 'academy_name' ) ); ?>" loading="lazy"><?php else : ?><span class="brand-mark">🏸</span><span><?php echo esc_html( ba_get_setting( 'academy_name' ) ); ?></span><?php endif; ?>
            </a>
            <p><?php echo esc_html( ba_get_setting( 'footer_motto' ) ); ?></p>
            <ul class="contact-list">
                <?php if ( ba_get_setting( 'footer_address' ) ) : ?><li><span aria-hidden="true">⌖</span><?php echo esc_html( ba_get_setting( 'footer_address' ) ); ?></li><?php endif; ?>
                <?php if ( ba_get_setting( 'footer_phone' ) ) : ?><li><span aria-hidden="true">☎</span><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', ba_get_setting( 'footer_phone' ) ) ); ?>"><?php echo esc_html( ba_get_setting( 'footer_phone' ) ); ?></a></li><?php endif; ?>
                <?php if ( ba_get_setting( 'footer_email' ) ) : ?><li><span aria-hidden="true">✉</span><a href="mailto:<?php echo esc_attr( ba_get_setting( 'footer_email' ) ); ?>"><?php echo esc_html( ba_get_setting( 'footer_email' ) ); ?></a></li><?php endif; ?>
            </ul>
        </div>
        <div class="footer-links">
            <h3><?php esc_html_e( 'Quick links', 'badminton-academy' ); ?></h3>
            <?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => 'nav', 'container_aria_label' => __( 'Footer navigation', 'badminton-academy' ), 'fallback_cb' => false ) ); ?>
        </div>
        <div class="footer-social">
            <h3><?php esc_html_e( 'Connect with us', 'badminton-academy' ); ?></h3>
            <div class="social-list">
                <?php foreach ( ba_json_setting( 'socials' ) as $social ) :
                    if ( empty( $social['url'] ) ) { continue; }
                    $platform = isset( $social['platform'] ) ? sanitize_key( $social['platform'] ) : 'social';
                ?>
                    <a href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( ucfirst( $platform ) ); ?>"><span aria-hidden="true"><?php echo esc_html( array( 'facebook'=>'f','instagram'=>'◎','youtube'=>'▶','whatsapp'=>'◉','tiktok'=>'♪','x'=>'𝕏' )[$platform] ?? '↗' ); ?></span></a>
                <?php endforeach; ?>
            </div>
            <?php if ( ba_get_setting( 'map_embed' ) ) : ?>
                <div class="map-frame"><iframe loading="lazy" src="<?php echo esc_url( ba_sanitize_embed_url( ba_get_setting( 'map_embed' ) ) ); ?>" title="<?php esc_attr_e( 'Academy location map', 'badminton-academy' ); ?>" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
            <?php endif; ?>
            <?php ba_button( __( 'Get directions', 'badminton-academy' ), ba_get_setting( 'directions_url' ), 'text-link' ); ?>
        </div>
    </div>
    <div class="footer-bottom"><div class="container footer-bottom-inner"><p><?php echo esc_html( $copyright ); ?></p><p><?php esc_html_e( 'Developed by', 'badminton-academy' ); ?> <?php if ( ba_get_setting( 'developer_url' ) ) : ?><a href="<?php echo esc_url( ba_get_setting( 'developer_url' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( ba_get_setting( 'developer_name' ) ); ?></a><?php else : echo esc_html( ba_get_setting( 'developer_name' ) ); endif; ?></p></div></div>
</footer>
<?php if ( ba_get_setting( 'whatsapp_enabled' ) && ba_get_setting( 'whatsapp_number' ) ) : ?>
<a class="whatsapp-float" href="<?php echo esc_url( 'https://wa.me/' . preg_replace( '/\D+/', '', ba_get_setting( 'whatsapp_number' ) ) . '?text=' . rawurlencode( ba_get_setting( 'whatsapp_message' ) ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Chat with us on WhatsApp', 'badminton-academy' ); ?>"><span aria-hidden="true">◉</span></a>
<?php endif; ?>
<nav class="mobile-bottom-nav" aria-label="<?php esc_attr_e( 'Quick navigation', 'badminton-academy' ); ?>">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><span>⌂</span><?php esc_html_e( 'Home', 'badminton-academy' ); ?></a>
    <a href="<?php echo esc_url( home_url( '/#programs' ) ); ?>"><span>🏸</span><?php esc_html_e( 'Programs', 'badminton-academy' ); ?></a>
    <a href="<?php echo esc_url( get_post_type_archive_link( 'coach' ) ); ?>"><span>♟</span><?php esc_html_e( 'Coaches', 'badminton-academy' ); ?></a>
    <a href="<?php echo esc_url( home_url( '/#gallery' ) ); ?>"><span>▦</span><?php esc_html_e( 'Gallery', 'badminton-academy' ); ?></a>
    <a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><span>✉</span><?php esc_html_e( 'Contact', 'badminton-academy' ); ?></a>
</nav>
<?php wp_footer(); ?>
</body>
</html>
