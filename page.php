<?php
/**
 * Standard page template.
 *
 * @package Badminton_Academy
 */
get_header(); ?>
<main id="main-content" class="section page-main"><div class="container narrow-content"><?php while ( have_posts() ) : the_post(); ?><article <?php post_class( 'page-article' ); ?>><header class="page-header"><h1><?php the_title(); ?></h1></header><?php if ( has_post_thumbnail() ) : ?><div class="page-featured-image"><?php the_post_thumbnail( 'full' ); ?></div><?php endif; ?><div class="rich-content"><?php the_content(); ?></div><?php wp_link_pages(); ?></article><?php endwhile; ?></div></main>
<?php get_footer(); ?>
