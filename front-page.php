<?php
/**
 * Homepage sections.
 *
 * @package Badminton_Academy
 */
get_header();
$sections = json_decode( ba_get_setting( 'section_order', '[]' ), true );
$valid_sections = array( 'hero','about','programs','features','coaches','facilities','achievements','gallery','events' );
if ( ! is_array( $sections ) ) { $sections = $valid_sections; }
$sections = array_values( array_unique( array_intersect( $sections, $valid_sections ) ) );
$sections = array_merge( $sections, array_diff( $valid_sections, $sections ) );
?>
<main id="main-content">
<?php foreach ( $sections as $section ) :
    if ( ! ba_section_enabled( $section ) ) { continue; }
    switch ( $section ) :
    case 'hero': ?>
        <section class="hero-section" id="home">
            <?php if ( 'video' === ba_get_setting( 'hero_type' ) && ba_get_setting( 'hero_video' ) ) : ?>
                <video class="hero-video desktop-hero-media" autoplay muted loop playsinline poster="<?php echo esc_url( ba_get_setting( 'hero_image' ) ); ?>"><source src="<?php echo esc_url( ba_get_setting( 'hero_video' ) ); ?>" type="video/mp4"></video>
            <?php elseif ( ba_get_setting( 'hero_image' ) ) : ?>
                <img class="hero-image desktop-hero-media" src="<?php echo esc_url( ba_get_setting( 'hero_image' ) ); ?>" alt="" fetchpriority="high">
            <?php endif; ?>
            <?php if ( ba_get_setting( 'hero_mobile_image' ) ) : ?><img class="hero-image mobile-hero-media" src="<?php echo esc_url( ba_get_setting( 'hero_mobile_image' ) ); ?>" alt="" fetchpriority="high"><?php endif; ?>
            <?php if ( ba_get_setting( 'hero_mobile_video' ) ) : ?><video class="hero-video mobile-hero-media" autoplay muted loop playsinline><source src="<?php echo esc_url( ba_get_setting( 'hero_mobile_video' ) ); ?>" type="video/mp4"></video><?php endif; ?>
            <div class="hero-overlay" style="--hero-opacity:<?php echo esc_attr( min( 95, absint( ba_get_setting( 'hero_overlay', 72 ) ) ) / 100 ); ?>"></div>
            <div class="container hero-content">
                <?php if ( ba_get_setting( 'hero_badge' ) ) : ?><span class="eyebrow hero-badge reveal"><?php echo esc_html( ba_get_setting( 'hero_badge' ) ); ?></span><?php endif; ?>
                <h1 class="reveal"><?php echo nl2br( esc_html( ba_get_setting( 'hero_title' ) ) ); ?></h1>
                <p class="hero-lead reveal"><?php echo esc_html( ba_get_setting( 'hero_subtitle' ) ); ?></p>
                <div class="hero-buttons reveal"><?php ba_button( ba_get_setting( 'hero_button1_text' ), ba_get_setting( 'hero_button1_url' ), 'button' ); ?><?php ba_button( ba_get_setting( 'hero_button2_text' ), ba_get_setting( 'hero_button2_url' ), 'button button-outline' ); ?></div>
            </div>
            <?php if ( ba_get_setting( 'stats_enabled' ) ) : ?><div class="hero-stats container"><?php foreach ( ba_json_setting( 'stats' ) as $stat ) : ?><div class="stat-item"><strong data-count="<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $stat['number'] ?? '0' ) ); ?>"><?php echo esc_html( $stat['number'] ?? '' ); ?></strong><span><?php echo esc_html( $stat['label'] ?? '' ); ?></span></div><?php endforeach; ?></div><?php endif; ?>
        </section>
        <?php break;
    case 'about': ?>
        <section class="section about-section" id="about"><div class="container about-grid">
            <div class="about-media reveal">
                <?php if ( 'video' === ba_get_setting( 'about_media_type' ) ) { ba_render_video( ba_get_setting( 'about_media' ) ); } else { ba_media( ba_get_setting( 'about_media' ), ba_get_setting( 'about_title' ), 'rounded-media', '4/3' ); } ?>
                <div class="media-accent" aria-hidden="true"></div>
            </div>
            <div class="about-copy reveal"><?php ba_section_heading( ba_get_setting( 'about_title' ), ba_get_setting( 'about_subtitle' ) ); ?><div class="rich-content"><?php echo wp_kses_post( ba_get_setting( 'about_content' ) ); ?></div>
                <ul class="highlight-list"><?php foreach ( ba_json_setting( 'about_highlights' ) as $item ) : ?><li><span aria-hidden="true"><?php echo esc_html( $item['icon'] ?? '✓' ); ?></span><?php echo esc_html( $item['text'] ?? '' ); ?></li><?php endforeach; ?></ul>
                <?php ba_button( ba_get_setting( 'about_button_text' ), ba_get_setting( 'about_button_url' ), 'button' ); ?>
            </div>
        </div></section>
        <?php break;
    case 'programs': ?>
        <section class="section section-soft" id="programs"><div class="container"><?php ba_section_heading( ba_get_setting( 'programs_title' ), ba_get_setting( 'programs_subtitle' ) ); ?><div class="card-track program-grid">
            <?php foreach ( ba_json_setting( 'programs' ) as $program ) : if ( isset( $program['visible'] ) && ! $program['visible'] ) { continue; } ?>
                <article class="program-card reveal"><?php if ( ! empty( $program['image'] ) ) : ?><div class="card-image"><?php ba_media( $program['image'], $program['title'] ?? '', '', '4/3' ); ?></div><?php else : ?><div class="card-image card-placeholder"><span>🏸</span></div><?php endif; ?>
                    <div class="card-body"><h3><?php echo esc_html( $program['title'] ?? '' ); ?></h3><p><?php echo esc_html( $program['description'] ?? '' ); ?></p><ul class="program-meta"><?php foreach ( array( 'age'=>'Age group','batch'=>'Batch','duration'=>'Duration','fee'=>'Fee' ) as $key=>$label ) : if ( ! empty( $program[$key] ) ) : ?><li><span><?php echo esc_html( $label ); ?></span><strong><?php echo esc_html( $program[$key] ); ?></strong></li><?php endif; endforeach; ?></ul><?php ba_button( $program['button'] ?? __( 'Enquire now', 'badminton-academy' ), $program['url'] ?? '#contact', 'text-link' ); ?></div>
                </article>
            <?php endforeach; ?>
        </div></div></section>
        <?php break;
    case 'features': ?>
        <section class="section features-section" id="why-us"><div class="container"><?php ba_section_heading( ba_get_setting( 'features_title' ), ba_get_setting( 'features_subtitle' ) ); ?><div class="features-grid"><?php foreach ( ba_json_setting( 'features' ) as $feature ) : ?><article class="feature-card reveal"><span class="feature-icon" aria-hidden="true"><?php echo esc_html( $feature['icon'] ?? '✓' ); ?></span><h3><?php echo esc_html( $feature['title'] ?? '' ); ?></h3><p><?php echo esc_html( $feature['description'] ?? '' ); ?></p></article><?php endforeach; ?></div></div></section>
        <?php break;
    case 'coaches': ?>
        <section class="section section-soft" id="coaches"><div class="container"><?php ba_section_heading( ba_get_setting( 'coaches_title' ), ba_get_setting( 'coaches_subtitle' ) ); ?><div class="coach-grid"><?php $coach_query = new WP_Query( array( 'post_type'=>'coach','posts_per_page'=>max( 1, absint( ba_get_setting( 'coaches_count', 4 ) ) ),'post_status'=>'publish' ) ); if ( $coach_query->have_posts() ) : while ( $coach_query->have_posts() ) : $coach_query->the_post(); ?>
            <article class="coach-card reveal"><a class="coach-photo" href="<?php the_permalink(); ?>"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', array( 'loading'=>'lazy' ) ); } else { echo '<span class="coach-placeholder">🏸</span>'; } ?></a><div class="coach-info"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html( get_post_meta( get_the_ID(), '_ba_designation', true ) ); ?></p><span class="coach-experience"><?php echo esc_html( get_post_meta( get_the_ID(), '_ba_experience', true ) ); ?></span><?php ba_button( __( 'View profile', 'badminton-academy' ), get_permalink(), 'text-link' ); ?></div></article>
        <?php endwhile; wp_reset_postdata(); else : ?><p class="empty-note"><?php esc_html_e( 'Coach profiles will appear here soon.', 'badminton-academy' ); ?></p><?php endif; ?></div><?php $coach_url = ba_get_setting( 'coaches_button_url' ) ?: get_post_type_archive_link( 'coach' ); ba_button( ba_get_setting( 'coaches_button_text' ), $coach_url, 'button button-center' ); ?></div></section>
        <?php break;
    case 'facilities': ?>
        <section class="section" id="facilities"><div class="container"><?php ba_section_heading( ba_get_setting( 'facilities_title' ), ba_get_setting( 'facilities_subtitle' ) ); ?><div class="facility-grid"><?php foreach ( ba_json_setting( 'facilities' ) as $facility ) : ?><article class="facility-card reveal"><?php if ( ! empty( $facility['image'] ) ) { ba_media( $facility['image'], $facility['title'] ?? '', '', '4/3' ); } else { echo '<div class="facility-placeholder">🏟️</div>'; } ?><div><h3><?php echo esc_html( $facility['title'] ?? '' ); ?></h3><p><?php echo esc_html( $facility['description'] ?? '' ); ?></p></div></article><?php endforeach; ?></div></div></section>
        <?php break;
    case 'achievements': ?>
        <section class="section achievements-section" id="achievements"><div class="container"><?php ba_section_heading( ba_get_setting( 'achievements_title' ), ba_get_setting( 'achievements_subtitle' ) ); ?><div class="achievement-grid"><?php foreach ( ba_json_setting( 'achievements' ) as $achievement ) : ?><article class="achievement-card reveal"><span class="achievement-icon"><?php echo esc_html( $achievement['icon'] ?? '🏆' ); ?></span><span class="achievement-year"><?php echo esc_html( $achievement['year'] ?? '' ); ?></span><h3><?php echo esc_html( $achievement['title'] ?? '' ); ?></h3><p><?php echo esc_html( $achievement['description'] ?? '' ); ?></p></article><?php endforeach; ?></div><div class="achievement-stats"><?php foreach ( ba_json_setting( 'achievement_stats' ) as $stat ) : ?><div><strong><?php echo esc_html( $stat['number'] ?? '' ); ?></strong><span><?php echo esc_html( $stat['label'] ?? '' ); ?></span></div><?php endforeach; ?></div></div></section>
        <?php break;
    case 'gallery': ?>
        <section class="section section-soft" id="gallery"><div class="container"><?php ba_section_heading( ba_get_setting( 'gallery_title' ), ba_get_setting( 'gallery_subtitle' ) ); ?><div class="gallery-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Gallery type', 'badminton-academy' ); ?>"><?php if ( ba_get_setting( 'photos_enabled' ) ) : ?><button class="gallery-tab is-active" type="button" role="tab" aria-selected="true" data-gallery-tab="photos"><?php esc_html_e( 'Photos', 'badminton-academy' ); ?></button><?php endif; ?><?php if ( ba_get_setting( 'videos_enabled' ) ) : ?><button class="gallery-tab" type="button" role="tab" aria-selected="false" data-gallery-tab="videos"><?php esc_html_e( 'Videos', 'badminton-academy' ); ?></button><?php endif; ?></div>
            <?php if ( ba_get_setting( 'photos_enabled' ) ) : ?><div class="gallery-grid gallery-panel is-active" data-gallery-panel="photos"><?php foreach ( ba_json_setting( 'photos' ) as $photo ) : if ( isset( $photo['visible'] ) && ! $photo['visible'] ) { continue; } if ( empty( $photo['url'] ) ) { continue; } ?><button class="gallery-item" type="button" data-lightbox-image="<?php echo esc_url( $photo['url'] ); ?>" aria-label="<?php echo esc_attr( $photo['alt'] ?? __( 'Open gallery photo', 'badminton-academy' ) ); ?>"><?php ba_media( $photo['url'], $photo['alt'] ?? '', '', '1/1' ); ?></button><?php endforeach; ?></div><?php endif; ?>
            <?php if ( ba_get_setting( 'videos_enabled' ) ) : ?><div class="gallery-grid video-gallery gallery-panel" data-gallery-panel="videos"><?php foreach ( ba_json_setting( 'videos' ) as $video ) : if ( isset( $video['visible'] ) && ! $video['visible'] ) { continue; } ?><div class="gallery-video"><?php ba_render_video( $video['url'] ?? '' ); ?><span><?php echo esc_html( $video['title'] ?? '' ); ?></span></div><?php endforeach; ?></div><?php endif; ?>
        </div></section>
        <?php break;
    case 'events': ?>
        <section class="section" id="events"><div class="container"><?php ba_section_heading( ba_get_setting( 'events_title' ), ba_get_setting( 'events_subtitle' ) ); ?><div class="event-grid"><?php $events = ba_get_events( 'upcoming', 3 ); if ( $events->have_posts() ) : while ( $events->have_posts() ) : $events->the_post(); ?><article class="event-card reveal"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', array( 'loading'=>'lazy' ) ); } ?><div class="event-content"><time datetime="<?php echo esc_attr( get_post_meta( get_the_ID(), '_ba_event_date', true ) ); ?>"><?php echo esc_html( get_post_meta( get_the_ID(), '_ba_event_date', true ) ); ?></time><h3><?php the_title(); ?></h3><p><?php echo esc_html( get_post_meta( get_the_ID(), '_ba_event_location', true ) ); ?></p><?php the_excerpt(); ?><?php $registration = get_post_meta( get_the_ID(), '_ba_event_registration', true ); if ( $registration ) { ba_button( __( 'Register', 'badminton-academy' ), $registration, 'text-link' ); } ?></div></article><?php endwhile; wp_reset_postdata(); else : ?><p class="empty-note"><?php esc_html_e( 'New events will be announced here.', 'badminton-academy' ); ?></p><?php endif; ?></div><div class="event-archive-link"><?php ba_button( __( 'View all events', 'badminton-academy' ), get_post_type_archive_link( 'academy_event' ), 'text-link' ); ?></div></div></section>
        <?php break;
    endswitch;
endforeach; ?>
</main>
<div class="lightbox" aria-hidden="true" role="dialog" aria-label="<?php esc_attr_e( 'Image preview', 'badminton-academy' ); ?>"><button type="button" class="lightbox-close" aria-label="<?php esc_attr_e( 'Close image preview', 'badminton-academy' ); ?>">×</button><img src="" alt=""></div>
<?php get_footer(); ?>
