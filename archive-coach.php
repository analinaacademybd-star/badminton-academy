<?php
/**
 * Coach archive.
 *
 * @package Badminton_Academy
 */
get_header(); ?>
<main id="main-content" class="section page-main"><div class="container"><header class="archive-header"><span class="eyebrow"><?php esc_html_e( 'The people behind your progress', 'badminton-academy' ); ?></span><h1><?php esc_html_e( 'Our Coaches', 'badminton-academy' ); ?></h1><p><?php esc_html_e( 'Meet the mentors who make every training session count.', 'badminton-academy' ); ?></p></header>
<div class="coach-grid"><?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?><article class="coach-card"><?php if ( has_post_thumbnail() ) : ?><a class="coach-photo" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large', array( 'loading'=>'lazy' ) ); ?></a><?php else : ?><div class="coach-placeholder">🏸</div><?php endif; ?><div class="coach-info"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p><?php echo esc_html( get_post_meta( get_the_ID(), '_ba_designation', true ) ); ?></p><span><?php echo esc_html( get_post_meta( get_the_ID(), '_ba_experience', true ) ); ?></span><a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'View profile', 'badminton-academy' ); ?></a></div></article><?php endwhile; the_posts_pagination(); else : ?><p><?php esc_html_e( 'Coach profiles are coming soon.', 'badminton-academy' ); ?></p><?php endif; ?></div></div></main>
<?php get_footer(); ?>
