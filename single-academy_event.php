<?php
/**
 * Single event.
 *
 * @package Badminton_Academy
 */
get_header(); ?>
<main id="main-content" class="section page-main"><div class="container narrow-content"><?php while ( have_posts() ) : the_post(); ?><article <?php post_class( 'page-article' ); ?>><a class="back-link" href="<?php echo esc_url( get_post_type_archive_link( 'academy_event' ) ); ?>">← <?php esc_html_e( 'All events', 'badminton-academy' ); ?></a><header class="page-header"><span class="eyebrow"><?php echo esc_html( get_post_meta( get_the_ID(), '_ba_event_date', true ) ); ?></span><h1><?php the_title(); ?></h1><p><?php echo esc_html( get_post_meta( get_the_ID(), '_ba_event_location', true ) ); ?></p></header><?php if ( has_post_thumbnail() ) : ?><div class="page-featured-image"><?php the_post_thumbnail( 'full' ); ?></div><?php endif; ?><div class="rich-content"><?php the_content(); ?></div><?php ba_button( __( 'Register for this event', 'badminton-academy' ), get_post_meta( get_the_ID(), '_ba_event_registration', true ), 'button' ); ?></article><?php endwhile; ?></div></main>
<?php get_footer(); ?>
