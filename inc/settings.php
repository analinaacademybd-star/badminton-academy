<?php
/**
 * Default theme settings and accessors.
 *
 * @package Badminton_Academy
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ba_default_settings() {
    return array(
        'academy_name' => get_bloginfo( 'name' ) ?: 'Ace Badminton Academy',
        'primary_color' => '#1E40AF', 'accent_color' => '#F97316', 'secondary_accent' => '#EF4444',
        'heading_font' => 'Poppins', 'body_font' => 'Inter',
        'logo' => '', 'favicon' => '', 'site_tagline' => 'Train hard. Play smart. Rise together.',
        'header_cta_text' => 'Free Trial Class', 'header_cta_url' => '#contact', 'header_phone' => '+880 1700 000000',
        'hero_type' => 'image', 'hero_image' => '', 'hero_mobile_image' => '', 'hero_video' => '', 'hero_mobile_video' => '',
        'hero_overlay' => '72', 'hero_badge' => 'WELCOME TO THE COURT', 'hero_title' => 'Play with passion.\\nTrain like a champion.',
        'hero_subtitle' => 'Build skills, confidence and a lifelong love for badminton with expert coaches and world-class training.',
        'hero_button1_text' => 'Explore Programs', 'hero_button1_url' => '#programs',
        'hero_button2_text' => 'Book a Free Trial', 'hero_button2_url' => '#contact',
        'stats_enabled' => 1, 'stats' => '[{"number":"500+","label":"Students trained"},{"number":"12","label":"Expert coaches"},{"number":"35+","label":"Medals won"}]',
        'about_title' => 'More than a badminton academy', 'about_subtitle' => 'A place to learn, compete and grow.',
        'about_content' => '<p>We help players of every age and ability discover their potential through structured coaching, supportive mentors and a positive training environment.</p>',
        'about_media' => '', 'about_media_type' => 'image', 'about_button_text' => 'Discover our story', 'about_button_url' => '#about',
        'about_highlights' => '[{"icon":"🏸","text":"Structured coaching"},{"icon":"🎯","text":"Personal progress plans"},{"icon":"🤝","text":"A welcoming community"}]',
        'programs_title' => 'Find your game', 'programs_subtitle' => 'Training pathways for every player.',
        'programs' => '[{"title":"Kids Badminton","description":"Fun, foundational training that builds coordination and confidence.","age":"6–12 years","batch":"4:00 PM – 5:00 PM","duration":"60 minutes","fee":"","image":"","button":"Join this program","url":"#contact","visible":true},{"title":"Beginner Program","description":"Learn grip, footwork, movement and the fundamentals of the game.","age":"All ages","batch":"5:00 PM – 6:00 PM","duration":"8 weeks","fee":"","image":"","button":"Join this program","url":"#contact","visible":true},{"title":"Intermediate Training","description":"Develop consistency, tactics and match-ready technique.","age":"12+ years","batch":"6:00 PM – 7:30 PM","duration":"12 weeks","fee":"","image":"","button":"Join this program","url":"#contact","visible":true},{"title":"Advanced Performance","description":"High-intensity coaching for competitive players.","age":"By assessment","batch":"7:00 PM – 9:00 PM","duration":"Ongoing","fee":"","image":"","button":"Join this program","url":"#contact","visible":true},{"title":"Adult Fitness","description":"Stay active, improve agility and enjoy social badminton.","age":"18+ years","batch":"7:30 PM – 9:00 PM","duration":"Flexible","fee":"","image":"","button":"Join this program","url":"#contact","visible":true},{"title":"Professional Squad","description":"Focused development for tournament-level athletes.","age":"Selected players","batch":"By schedule","duration":"Seasonal","fee":"","image":"","button":"Join this program","url":"#contact","visible":true}]',
        'features_title' => 'Why players choose us', 'features_subtitle' => 'The right environment makes every rally count.',
        'features' => '[{"icon":"🏅","title":"Certified Coaches","description":"Learn from experienced coaches who care about your progress."},{"icon":"🏟️","title":"Modern Courts","description":"Train on quality courts with a safe, player-first setup."},{"icon":"👥","title":"Small Batch Size","description":"Get more personal attention and meaningful feedback."},{"icon":"🎾","title":"Equipment Support","description":"Get guidance on choosing and maintaining your gear."},{"icon":"📈","title":"Progress Tracking","description":"Clear goals and regular feedback keep improvement on track."}]',
        'coaches_title' => 'Meet your coaches', 'coaches_subtitle' => 'Experienced mentors. Personal guidance. Better badminton.',
        'coaches_count' => 4, 'coaches_button_text' => 'View all coaches', 'coaches_button_url' => '',
        'facilities_title' => 'Train in the right environment', 'facilities_subtitle' => 'Everything you need to focus on your game.',
        'facilities' => '[{"image":"","title":"Professional courts","description":"Quality playing surfaces for confident movement."},{"image":"","title":"Training equipment","description":"Purposeful tools to develop every part of your game."},{"image":"","title":"Player lounge","description":"A comfortable place to reset and connect."}]',
        'achievements_title' => 'Proud moments', 'achievements_subtitle' => 'Every milestone is a team effort.',
        'achievements' => '[{"icon":"🏆","title":"State Champion","year":"2025","description":"Outstanding performance at the state championship."},{"icon":"🥇","title":"Junior Open Winners","year":"2024","description":"Our junior squad brought home the top honors."}]',
        'achievement_stats' => '[{"number":"35+","label":"Tournament medals"},{"number":"18","label":"Championship titles"},{"number":"90%","label":"Player retention"}]',
        'gallery_title' => 'Life at the academy', 'gallery_subtitle' => 'Training, teamwork and tournament moments.',
        'photos_enabled' => 1, 'photos' => '[]', 'videos_enabled' => 1, 'videos' => '[]',
        'events_title' => 'Tournaments & events', 'events_subtitle' => 'Be part of the action.',
        'footer_address' => 'Your academy address, City, Country', 'footer_phone' => '+880 1700 000000',
        'footer_email' => 'hello@example.com', 'footer_motto' => 'Stronger players. Stronger community.',
        'socials' => '[{"platform":"facebook","url":""},{"platform":"instagram","url":""},{"platform":"youtube","url":""}]',
        'map_embed' => '', 'directions_url' => '', 'copyright' => '© {year} {site_name}. All rights reserved.',
        'developer_name' => 'Your Company', 'developer_url' => '',
        'whatsapp_enabled' => 1, 'whatsapp_number' => '8801700000000', 'whatsapp_message' => 'Hello! I would like to know more about badminton classes.',
        'section_visibility' => '{"hero":true,"about":true,"programs":true,"features":true,"coaches":true,"facilities":true,"achievements":true,"gallery":true,"events":true}',
        'section_order' => '["hero","about","programs","features","coaches","facilities","achievements","gallery","events"]',
        'seo_description' => 'Expert badminton coaching for kids, beginners and competitive players.',
        'custom_css' => '', 'header_scripts' => '', 'footer_scripts' => '',
    );
}
function ba_get_settings() {
    $saved = get_option( 'ba_academy_settings', array() );
    return wp_parse_args( is_array( $saved ) ? $saved : array(), ba_default_settings() );
}
function ba_get_setting( $key, $default = null ) {
    $settings = ba_get_settings();
    return array_key_exists( $key, $settings ) ? $settings[$key] : $default;
}
function ba_json_setting( $key ) {
    $value = ba_get_setting( $key, '[]' );
    $decoded = is_array( $value ) ? $value : json_decode( (string) $value, true );
    return is_array( $decoded ) ? $decoded : array();
}
