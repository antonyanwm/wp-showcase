<?php
/**
 * Popov Comics — Version 2. A cinematic comic-book parody.
 * Every joke lives in a WordPress post, so all of it is editable from wp-admin.
 */

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('html5', ['style', 'script']);
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'p2-fonts',
        'https://fonts.googleapis.com/css2?family=Bangers&family=Bebas+Neue&family=Comic+Neue:wght@400;700&family=Permanent+Marker&display=swap',
        [],
        null
    );
    wp_enqueue_style('p2', get_stylesheet_uri(), ['p2-fonts'], filemtime(get_stylesheet_directory() . '/style.css'));
    wp_enqueue_script('p2', get_theme_file_uri('assets/main.js'), [], filemtime(get_theme_file_path('assets/main.js')), true);
});

/** Content types: each block of the front page is its own post type. */
function p2_types() {
    return [
        'p2_card'    => ['Trailer cards',   'dashicons-video-alt2'],
        'p2_line'    => ['Catchphrases',    'dashicons-format-chat'],
        'p2_frame'   => ['Origin story',    'dashicons-format-gallery'],
        'p2_stat'    => ['Dossier',         'dashicons-id'],
        'p2_power'   => ['Superpowers',     'dashicons-superhero'],
        'p2_villain' => ['Villains',        'dashicons-warning'],
        'p2_plugin'  => ['Game plugins',    'dashicons-plugins-checked'],
        'p2_review'  => ['Critics',         'dashicons-format-quote'],
        'p2_price'   => ['Box office',      'dashicons-tickets-alt'],
        'p2_faq'     => ['FAQ',             'dashicons-editor-help'],
        'p2_credit'  => ['End credits',     'dashicons-editor-ol'],
        'p2_case'    => ['Case files',      'dashicons-portfolio'],
        'p2_quiz'    => ['Hero test: questions', 'dashicons-forms'],
        'p2_result'  => ['Hero test: results',   'dashicons-awards'],
        'p2_alarm'   => ['Summon: emergencies',  'dashicons-megaphone'],
    ];
}

add_action('init', function () {
    foreach (p2_types() as $type => [$label, $icon]) {
        register_post_type($type, [
            'label'        => $label,
            'public'       => false,
            'show_ui'      => true,
            'show_in_rest' => true,
            'menu_icon'    => $icon,
            'supports'     => ['title', 'editor', 'custom-fields', 'page-attributes'],
        ]);
    }
});

/** Posts of one type, ordered by menu_order. */
function p2_items($type) {
    return get_posts([
        'post_type'      => $type,
        'posts_per_page' => -1,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ]);
}

function p2_meta($post, $key) {
    return get_post_meta($post->ID, $key, true);
}

/** Post body without editor wrappers. */
function p2_text($post) {
    return wp_kses_post(trim($post->post_content));
}

/** Section heading styled as a clapperboard label + comic title. */
function p2_head($scene, $title, $lead = '') {
    printf(
        '<div class="head reveal" data-fx="left"><span class="clap"><i></i>Scene %s</span><h2>%s</h2>%s</div>',
        esc_html($scene),
        esc_html($title),
        $lead ? '<p>' . esc_html($lead) . '</p>' : ''
    );
}

/** Link to the real profile. */
function p2_profile_url() {
    return 'https://www.upwork.com/freelancers/~01b1b91f593863df15';
}

/** Permalink of a page by slug (falls back to the home page). */
function p2_link($slug) {
    $page = get_page_by_path($slug);
    return $page ? get_permalink($page) : home_url('/');
}

/** Main menu: [label, url, is current]. */
function p2_nav() {
    return [
        ['The Movie',   home_url('/'),          is_front_page()],
        ['Case Files',  p2_link('case-files'),  is_page('case-files')],
        ['Daily Cache', p2_link('daily-cache'), is_home() || is_singular('post')],
        ['Hero Test',   p2_link('hero-test'),   is_page('hero-test')],
        ['Summon',      p2_link('summon'),      is_page('summon')],
    ];
}

/** Comic banner at the top of an inner page. */
function p2_banner($kicker, $title, $lead, $tone = 'violet') {
    printf(
        '<section class="banner banner-%s"><div class="banner-rays" aria-hidden="true"></div><div class="wrap"><span class="caption tilt-l">%s</span><h1 data-letters>%s</h1><p>%s</p></div></section>',
        esc_attr($tone),
        esc_html($kicker),
        esc_html($title),
        esc_html($lead)
    );
}

/** Newspaper date line. */
function p2_paper_date() {
    return date_i18n('l, F j, Y');
}
