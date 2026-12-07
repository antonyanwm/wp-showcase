<?php
/**
 * Popov Comics — a comic-book parody. All content lives in WordPress posts,
 * so every joke can be edited from wp-admin.
 */

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('html5', ['style', 'script']);
});

add_action('wp_enqueue_scripts', function () {
    $v = wp_get_theme()->get('Version');
    wp_enqueue_style(
        'popov-fonts',
        'https://fonts.googleapis.com/css2?family=Dela+Gothic+One&family=Neucha&family=Rubik:wght@400;500;700;800&display=swap',
        [],
        null
    );
    wp_enqueue_style('popov', get_stylesheet_uri(), ['popov-fonts'], filemtime(get_stylesheet_directory() . '/style.css'));
    wp_enqueue_script('popov', get_theme_file_uri('assets/main.js'), [], filemtime(get_theme_file_path('assets/main.js')), true);
});

/** Content types: each front-page block is its own post type. */
function popov_types() {
    return [
        'pp_stat'   => ['Dossier',        'dashicons-id'],
        'pp_power'  => ['Superpowers',    'dashicons-superhero'],
        'pp_frame'  => ['Comic frames', 'dashicons-format-gallery'],
        'pp_plugin' => ['Villain plugins', 'dashicons-plugins-checked'],
        'pp_review' => ['Reviews',       'dashicons-format-quote'],
        'pp_price'  => ['Price list',        'dashicons-money-alt'],
        'pp_faq'    => ['FAQ',      'dashicons-editor-help'],
    ];
}

add_action('init', function () {
    foreach (popov_types() as $type => [$label, $icon]) {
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
function popov_items($type) {
    return get_posts([
        'post_type'      => $type,
        'posts_per_page' => -1,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ]);
}

function popov_meta($post, $key) {
    return get_post_meta($post->ID, $key, true);
}

/** Post body without editor wrappers. */
function popov_text($post) {
    return wp_kses_post(trim($post->post_content));
}

/** Link to the real profile. */
function popov_profile_url() {
    return 'https://www.upwork.com/freelancers/~01b1b91f593863df15';
}
