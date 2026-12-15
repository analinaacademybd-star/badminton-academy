<?php
/**
 * Blog index and fallback.
 *
 * @package Badminton_Academy
 */
get_header(); ?>
<main id="main-content" class="section page-main"><div class="container content-layout"><div class="primary-content">
    <header class="archive-header"><span class="eyebrow"><?php esc_html_e( 'Academy journal', 'badminton-academy' ); ?></span><h1><?php echo esc_html( is_home() ? __( 'Latest updates', 'badminton-academy' ) : get_the_archive_title() ); ?></h1></header>
    <?php if ( have_posts() ) : ?><div class="post-grid"><?php while ( have_posts() ) : the_post(); ?><article <?php post_class( 'post-card' ); ?>><?php if ( has_post_thumbnail() ) : ?><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large', array( 'loading'=>'lazy' ) ); ?></a><?php endif; ?><div class="post-card-body"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?><a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read article', 'badminton-academy' ); ?></a></div></article><?php endwhile; ?></div><?php the_posts_pagination(); ?><?php else : ?><p><?php esc_html_e( 'No posts found.', 'badminton-academy' ); ?></p><?php endif; ?>
</div></div></main>
<?php get_footer(); ?>
