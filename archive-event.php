<?php
/**
 * Event archive.
 *
 * @package Badminton_Academy
 */
get_header(); ?>
<main id="main-content" class="section page-main"><div class="container"><header class="archive-header"><span class="eyebrow"><?php esc_html_e( 'Play, compete, connect', 'badminton-academy' ); ?></span><h1><?php esc_html_e( 'Tournaments & Events', 'badminton-academy' ); ?></h1></header><div class="event-grid"><?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?><article class="event-card"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', array( 'loading'=>'lazy' ) ); } ?><div class="event-content"><time><?php echo esc_html( get_post_meta( get_the_ID(), '_ba_event_date', true ) ); ?></time><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p><?php echo esc_html( get_post_meta( get_the_ID(), '_ba_event_location', true ) ); ?></p><?php the_excerpt(); ?><a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Event details', 'badminton-academy' ); ?></a></div></article><?php endwhile; the_posts_pagination(); else : ?><p><?php esc_html_e( 'No events found.', 'badminton-academy' ); ?></p><?php endif; ?></div></div></main>
<?php get_footer(); ?>
