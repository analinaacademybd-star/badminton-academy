<?php
/**
 * Single coach profile.
 *
 * @package Badminton_Academy
 */
get_header(); ?>
<main id="main-content" class="section profile-main"><div class="container"><?php while ( have_posts() ) : the_post(); ?>
<article <?php post_class( 'coach-profile' ); ?>>
    <a class="back-link" href="<?php echo esc_url( get_post_type_archive_link( 'coach' ) ); ?>">← <?php esc_html_e( 'All coaches', 'badminton-academy' ); ?></a>
    <div class="profile-grid"><div class="profile-photo"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large' ); } else { echo '<div class="coach-placeholder">🏸</div>'; } ?></div>
    <div class="profile-copy"><span class="eyebrow"><?php esc_html_e( 'Meet your mentor', 'badminton-academy' ); ?></span><h1><?php the_title(); ?></h1>
        <?php $designation = get_post_meta( get_the_ID(), '_ba_designation', true ); if ( $designation ) : ?><p class="profile-designation"><?php echo esc_html( $designation ); ?></p><?php endif; ?>
        <?php foreach ( array( '_ba_experience'=>__( 'Experience', 'badminton-academy' ), '_ba_certifications'=>__( 'Certifications', 'badminton-academy' ) ) as $key=>$label ) : $val = get_post_meta( get_the_ID(), $key, true ); if ( $val ) : ?><p><strong><?php echo esc_html( $label ); ?>:</strong> <?php echo esc_html( $val ); ?></p><?php endif; endforeach; ?>
        <?php $short = get_post_meta( get_the_ID(), '_ba_short_bio', true ); if ( $short ) : ?><p class="profile-intro"><?php echo esc_html( $short ); ?></p><?php endif; ?>
        <div class="rich-content"><?php the_content(); ?></div>
        <div class="profile-social"><?php foreach ( array( '_ba_social_facebook'=>'Facebook', '_ba_social_instagram'=>'Instagram', '_ba_social_linkedin'=>'LinkedIn' ) as $key=>$label ) : $url = get_post_meta( get_the_ID(), $key, true ); if ( $url ) : ?><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $label ); ?></a><?php endif; endforeach; ?></div>
        <?php ba_button( __( 'Book a trial session', 'badminton-academy' ), home_url( '/#contact' ), 'button' ); ?>
    </div></div>
</article><?php endwhile; ?></div></main>
<?php get_footer(); ?>
