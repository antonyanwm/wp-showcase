<?php
/**
 * Obscura — photography gallery theme.
 */

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    add_image_size('obscura-xl', 2000, 2000, false);
    register_nav_menus(['primary' => 'Primary menu']);
});

/* ---------- Content model: Photo + Series ---------- */

add_action('init', function () {
    register_post_type('photo', [
        'labels' => [
            'name' => 'Photos', 'singular_name' => 'Photo', 'add_new_item' => 'Add new photo',
            'edit_item' => 'Edit photo', 'all_items' => 'All photos', 'menu_name' => 'Photos',
        ],
        'public' => true,
        'has_archive' => 'works',
        'rewrite' => ['slug' => 'photo'],
        'menu_icon' => 'dashicons-camera',
        'menu_position' => 4,
        'show_in_rest' => true,
        'supports' => ['title', 'editor', 'thumbnail', 'page-attributes'],
    ]);
    register_taxonomy('series', 'photo', [
        'labels' => ['name' => 'Series', 'singular_name' => 'Series', 'add_new_item' => 'Add new series'],
        'public' => true,
        'hierarchical' => true,
        'show_admin_column' => true,
        'show_in_rest' => true,
        'rewrite' => ['slug' => 'series'],
    ]);
});

add_action('pre_get_posts', function ($q) {
    if (is_admin() || !$q->is_main_query()) return;
    if ($q->is_post_type_archive('photo') || $q->is_tax('series')) {
        $q->set('posts_per_page', -1);
        $q->set('orderby', ['menu_order' => 'ASC', 'date' => 'DESC']);
    }
});

/* ---------- Photo details (EXIF-style meta box) ---------- */

function obscura_fields() {
    return [
        'location' => 'Location',
        'year'     => 'Year',
        'camera'   => 'Camera',
        'lens'     => 'Lens',
        'exposure' => 'Exposure',
    ];
}

function obscura_meta($key, $id = null) {
    return get_post_meta($id ?: get_the_ID(), '_ob_' . $key, true);
}

add_action('add_meta_boxes', function () {
    add_meta_box('obscura_details', 'Photo details', function ($post) {
        wp_nonce_field('obscura_details', 'obscura_nonce');
        echo '<table class="form-table"><tbody>';
        foreach (obscura_fields() as $key => $label) {
            printf(
                '<tr><th><label for="ob_%1$s">%2$s</label></th><td><input class="regular-text" id="ob_%1$s" name="ob[%1$s]" value="%3$s"></td></tr>',
                esc_attr($key), esc_html($label), esc_attr(obscura_meta($key, $post->ID))
            );
        }
        printf(
            '<tr><th>Homepage</th><td><label><input type="checkbox" name="ob[featured]" value="1" %s> Show in the homepage hero</label></td></tr>',
            checked(obscura_meta('featured', $post->ID), '1', false)
        );
        echo '</tbody></table>';
    }, 'photo', 'normal', 'high');
});

add_action('save_post_photo', function ($id) {
    if (!isset($_POST['obscura_nonce']) || !wp_verify_nonce($_POST['obscura_nonce'], 'obscura_details')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $id)) return;
    $in = isset($_POST['ob']) && is_array($_POST['ob']) ? wp_unslash($_POST['ob']) : [];
    foreach (array_keys(obscura_fields()) as $key) {
        update_post_meta($id, '_ob_' . $key, sanitize_text_field($in[$key] ?? ''));
    }
    update_post_meta($id, '_ob_featured', empty($in['featured']) ? '' : '1');
});

/* ---------- Assets ---------- */

add_action('wp_enqueue_scripts', function () {
    $dir = get_template_directory();
    $uri = get_template_directory_uri();
    wp_enqueue_style('obscura-fonts', 'https://fonts.googleapis.com/css2?family=DM+Mono:wght@300;400&family=Instrument+Serif:ital@0;1&family=Inter+Tight:wght@300;400;500&display=swap', [], null);
    wp_enqueue_style('obscura', get_stylesheet_uri(), ['obscura-fonts'], filemtime($dir . '/style.css'));
    wp_enqueue_script('obscura', $uri . '/assets/main.js', [], filemtime($dir . '/assets/main.js'), ['strategy' => 'defer', 'in_footer' => true]);
});

add_action('wp_head', function () {
    echo "<script>document.documentElement.classList.add('js');</script>\n";
}, 1);

add_filter('show_admin_bar', '__return_false');

/* ---------- Template helpers ---------- */

function obscura_series_of($id = null) {
    $terms = get_the_terms($id ?: get_the_ID(), 'series');
    return ($terms && !is_wp_error($terms)) ? $terms[0] : null;
}

function obscura_meta_line($id = null) {
    $bits = array_filter([obscura_meta('location', $id), obscura_meta('camera', $id), obscura_meta('exposure', $id), obscura_meta('year', $id)]);
    return implode('  ·  ', $bits);
}

/** One tile of the works grid (also the data source for the lightbox). */
function obscura_work($id, $index) {
    $thumb = get_post_thumbnail_id($id);
    if (!$thumb) return;
    $series = obscura_series_of($id);
    $full   = wp_get_attachment_image_src($thumb, 'obscura-xl');
    printf(
        '<a class="work" href="%s" data-reveal data-series="%s" data-full="%s" data-title="%s" data-meta="%s">',
        esc_url(get_permalink($id)),
        esc_attr($series ? $series->slug : ''),
        esc_url($full[0]),
        esc_attr(get_the_title($id)),
        esc_attr(obscura_meta_line($id))
    );
    echo wp_get_attachment_image($thumb, 'large', false, [
        'loading' => $index < 3 ? 'eager' : 'lazy',
        'sizes'   => '(min-width: 1100px) 33vw, (min-width: 640px) 50vw, 100vw',
        'alt'     => get_the_title($id),
    ]);
    printf(
        '<span class="work__cap"><span class="work__no">%s</span><span class="work__title">%s</span><span class="work__loc">%s</span></span></a>',
        esc_html(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)),
        esc_html(get_the_title($id)),
        esc_html(obscura_meta('location', $id))
    );
}

function obscura_filters() {
    $terms = get_terms(['taxonomy' => 'series', 'hide_empty' => true]);
    if (!$terms || is_wp_error($terms)) return;
    echo '<div class="filters" role="tablist" aria-label="Filter by series">';
    echo '<button class="filters__btn is-active" data-filter="*">All</button>';
    foreach ($terms as $t) {
        printf('<button class="filters__btn" data-filter="%s">%s<sup>%d</sup></button>', esc_attr($t->slug), esc_html($t->name), $t->count);
    }
    echo '</div>';
}

function obscura_series_cover($term, $size = 'large') {
    $q = get_posts([
        'post_type' => 'photo', 'numberposts' => 1, 'fields' => 'ids',
        'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'],
        'tax_query' => [['taxonomy' => 'series', 'terms' => $term->term_id]],
    ]);
    return $q ? get_the_post_thumbnail_url($q[0], $size) : '';
}

function obscura_default_menu() {
    $items = [
        'Works'   => get_post_type_archive_link('photo'),
        'Series'  => home_url('/#series'),
        'About'   => home_url('/about/'),
        'Contact' => home_url('/contact/'),
    ];
    echo '<ul class="nav__list">';
    foreach ($items as $label => $url) printf('<li><a href="%s">%s</a></li>', esc_url($url), esc_html($label));
    echo '</ul>';
}
