<?php
/**
 * Afterglow — music festival theme: line-up (Artist post type), timetable, personal schedule and ticket waitlist.
 */

const AFTERGLOW_GATES = '2027-07-16T16:00:00+01:00';
const AFTERGLOW_DAY_START = 16; // timetable runs 16:00 → 04:00
const AFTERGLOW_SLOT_MIN  = 30;
const AFTERGLOW_SLOTS     = 24;

function afterglow_days() {
    return ['fri' => ['Friday', '16 July'], 'sat' => ['Saturday', '17 July'], 'sun' => ['Sunday', '18 July']];
}
function afterglow_stages() {
    return [
        'sun'   => ['Sun Stage', 'The main stage, facing the Atlantic. Big sound, bigger sunsets.'],
        'tide'  => ['Tide', 'Live bands and left turns under a canopy of sailcloth.'],
        'vault' => ['The Vault', 'A concrete boat shed. Dark, loud, open until four.'],
    ];
}

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['style', 'script']);
    add_image_size('afterglow-xl', 2000, 2000, false);
});

add_action('init', function () {
    register_post_type('artist', [
        'labels' => ['name' => 'Line-up', 'singular_name' => 'Artist', 'add_new_item' => 'Add new artist', 'edit_item' => 'Edit artist', 'all_items' => 'All artists'],
        'public' => true, 'publicly_queryable' => false, 'exclude_from_search' => true,
        'show_in_rest' => true, 'menu_icon' => 'dashicons-format-audio', 'menu_position' => 4,
        'supports' => ['title', 'excerpt', 'thumbnail'],
    ]);
    register_post_type('signup', [
        'labels' => ['name' => 'Waitlist', 'singular_name' => 'Signup', 'all_items' => 'Waitlist'],
        'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-email-alt', 'menu_position' => 5,
        'supports' => ['title'], 'capabilities' => ['create_posts' => 'do_not_allow'], 'map_meta_cap' => true,
    ]);
});

/* ---------- Artist slot (day / stage / time) ---------- */

function afterglow_meta($id, $key) { return get_post_meta($id, '_ag_' . $key, true); }

add_action('add_meta_boxes', function () {
    add_meta_box('afterglow_slot', 'Slot', function ($post) {
        wp_nonce_field('afterglow_slot', 'afterglow_slot_nonce');
        $select = function ($key, $label, $options) use ($post) {
            printf('<p><label>%s<br><select name="ag[%s]">', esc_html($label), esc_attr($key));
            foreach ($options as $value => $text) printf('<option value="%s" %s>%s</option>', esc_attr($value), selected(afterglow_meta($post->ID, $key), (string) $value, false), esc_html($text));
            echo '</select></label></p>';
        };
        $select('day', 'Day', array_map(fn($d) => $d[0], afterglow_days()));
        $select('stage', 'Stage', array_map(fn($s) => $s[0], afterglow_stages()));
        $select('tier', 'Billing', [1 => 'Headliner', 2 => 'Second line', 3 => 'Line-up']);
        foreach (['start' => 'Start (HH:MM)', 'end' => 'End (HH:MM)', 'genre' => 'Genre', 'origin' => 'From'] as $key => $label) {
            printf('<p><label>%s<br><input name="ag[%s]" value="%s"></label></p>', esc_html($label), esc_attr($key), esc_attr(afterglow_meta($post->ID, $key)));
        }
    }, 'artist', 'side');
});

add_action('save_post_artist', function ($id) {
    if (!isset($_POST['afterglow_slot_nonce']) || !wp_verify_nonce($_POST['afterglow_slot_nonce'], 'afterglow_slot')) return;
    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || !current_user_can('edit_post', $id)) return;
    $in = isset($_POST['ag']) && is_array($_POST['ag']) ? wp_unslash($_POST['ag']) : [];
    foreach (['day', 'stage', 'tier', 'start', 'end', 'genre', 'origin'] as $key) {
        update_post_meta($id, '_ag_' . $key, sanitize_text_field($in[$key] ?? ''));
    }
});

add_filter('manage_artist_posts_columns', fn($cols) => ['cb' => $cols['cb'], 'title' => 'Artist', 'ag_slot' => 'Slot', 'ag_genre' => 'Genre']);
add_action('manage_artist_posts_custom_column', function ($col, $id) {
    if ($col === 'ag_slot') {
        $days = afterglow_days(); $stages = afterglow_stages();
        echo esc_html(sprintf('%s · %s · %s–%s', $days[afterglow_meta($id, 'day')][0] ?? '—', $stages[afterglow_meta($id, 'stage')][0] ?? '—', afterglow_meta($id, 'start'), afterglow_meta($id, 'end')));
    }
    if ($col === 'ag_genre') echo esc_html(afterglow_meta($id, 'genre'));
}, 10, 2);

/** Minutes since the timetable opens (16:00). Times after midnight belong to the same festival night. */
function afterglow_minutes($hhmm) {
    [$h, $m] = array_map('intval', explode(':', $hhmm . ':0'));
    if ($h < AFTERGLOW_DAY_START) $h += 24;
    return ($h - AFTERGLOW_DAY_START) * 60 + $m;
}

/** Every act with its slot, sorted by day, then time. */
function afterglow_acts() {
    static $acts = null;
    if ($acts !== null) return $acts;
    $acts = [];
    $day_order = array_flip(array_keys(afterglow_days()));
    foreach (get_posts(['post_type' => 'artist', 'numberposts' => -1]) as $p) {
        $day = afterglow_meta($p->ID, 'day');
        if (!isset($day_order[$day])) continue;
        $thumb = get_post_thumbnail_id($p->ID);
        $acts[] = [
            'id' => $p->ID, 'name' => $p->post_title, 'blurb' => $p->post_excerpt,
            'day' => $day, 'stage' => afterglow_meta($p->ID, 'stage'), 'tier' => (int) afterglow_meta($p->ID, 'tier') ?: 3,
            'start' => afterglow_meta($p->ID, 'start'), 'end' => afterglow_meta($p->ID, 'end'),
            'from' => afterglow_minutes(afterglow_meta($p->ID, 'start')), 'to' => afterglow_minutes(afterglow_meta($p->ID, 'end')),
            'genre' => afterglow_meta($p->ID, 'genre'), 'origin' => afterglow_meta($p->ID, 'origin'),
            'thumb' => $thumb, 'img' => $thumb ? wp_get_attachment_image_url($thumb, 'medium_large') : '',
        ];
    }
    usort($acts, fn($a, $b) => [$day_order[$a['day']], $a['from'], $a['name']] <=> [$day_order[$b['day']], $b['from'], $b['name']]);
    return $acts;
}

/* ---------- Waitlist ---------- */

function afterglow_handle_signup() {
    if (!check_ajax_referer('afterglow_signup', 'nonce', false)) {
        wp_send_json_error(['message' => 'Session expired — reload the page and try again.'], 403);
    }
    if (!empty($_POST['website'])) wp_send_json_success(['message' => 'You are on the list.']); // honeypot
    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    if (!is_email($email)) wp_send_json_error(['message' => 'That email does not look right.'], 422);
    $tier = sanitize_text_field(wp_unslash($_POST['tier'] ?? ''));

    $existing = get_posts(['post_type' => 'signup', 'title' => $email, 'numberposts' => 1, 'fields' => 'ids']);
    if ($existing) wp_send_json_success(['message' => 'You are already on the list — we will be in touch.']);

    $id = wp_insert_post(['post_type' => 'signup', 'post_status' => 'publish', 'post_title' => $email], true);
    if (is_wp_error($id)) wp_send_json_error(['message' => 'Could not save that. Please try again.'], 500);
    update_post_meta($id, '_ag_tier', $tier);
    wp_send_json_success(['message' => 'You are on the list. First release lands in your inbox.']);
}
add_action('wp_ajax_afterglow_signup', 'afterglow_handle_signup');
add_action('wp_ajax_nopriv_afterglow_signup', 'afterglow_handle_signup');

add_filter('manage_signup_posts_columns', fn($cols) => ['cb' => $cols['cb'], 'title' => 'Email', 'ag_tier' => 'Interested in', 'date' => 'Joined']);
add_action('manage_signup_posts_custom_column', function ($col, $id) {
    if ($col === 'ag_tier') echo esc_html(afterglow_meta($id, 'tier') ?: '—');
}, 10, 2);

/* ---------- Assets ---------- */

add_action('wp_enqueue_scripts', function () {
    $dir = get_template_directory();
    wp_enqueue_style('afterglow-fonts', 'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600&family=Unbounded:wght@400;600;800;900&display=swap', [], null);
    wp_enqueue_style('afterglow', get_stylesheet_uri(), ['afterglow-fonts'], filemtime($dir . '/style.css'));
    wp_enqueue_script('afterglow', get_template_directory_uri() . '/assets/main.js', [], filemtime($dir . '/assets/main.js'), ['strategy' => 'defer', 'in_footer' => true]);
    $days = afterglow_days(); $stages = afterglow_stages();
    wp_localize_script('afterglow', 'AFTERGLOW', [
        'ajax' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('afterglow_signup'),
        'gates' => AFTERGLOW_GATES,
        'days' => array_map(fn($d) => $d[0], $days),
        'stages' => array_map(fn($s) => $s[0], $stages),
        'acts' => array_map(fn($a) => array_intersect_key($a, array_flip(['id', 'name', 'day', 'stage', 'start', 'end', 'from', 'to'])), afterglow_acts()),
    ]);
});
add_action('wp_head', function () { echo "<script>document.documentElement.classList.add('js');</script>\n"; }, 1);
add_filter('show_admin_bar', '__return_false');

function afterglow_img($slug, $size = 'large', $attrs = []) {
    $att = get_page_by_path($slug, OBJECT, 'attachment');
    return $att ? wp_get_attachment_image($att->ID, $size, false, $attrs + ['loading' => 'lazy', 'alt' => '']) : '';
}

function afterglow_save_button($act) {
    return sprintf('<button class="save" type="button" data-save="%d" aria-pressed="false" aria-label="Add %s to my night"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M12 20.5 4.2 12.9a4.9 4.9 0 0 1 7-6.9l.8.8.8-.8a4.9 4.9 0 0 1 7 6.9z"/></svg></button>', $act['id'], esc_attr($act['name']));
}
