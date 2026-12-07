<?php
/**
 * Ember — open-fire restaurant theme: menu (Dish post type), tasting menu and working table reservations.
 */

const EMBER_SLOTS    = ['17:30', '18:00', '18:30', '19:00', '19:30', '20:00', '20:30', '21:00', '21:30'];
const EMBER_MAX_PARTY = 10;
const EMBER_CLOSED_WEEKDAY = 1; // Monday (PHP date('N'))

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['style', 'script']);
    add_image_size('ember-xl', 2000, 2000, false);
});

/* ---------- Content model ---------- */

add_action('init', function () {
    register_post_type('dish', [
        'labels' => ['name' => 'Menu', 'singular_name' => 'Dish', 'add_new_item' => 'Add new dish', 'edit_item' => 'Edit dish', 'all_items' => 'All dishes'],
        'public' => true, 'publicly_queryable' => false, 'exclude_from_search' => true,
        'show_in_rest' => true, 'menu_icon' => 'dashicons-food', 'menu_position' => 4,
        'supports' => ['title', 'excerpt', 'thumbnail', 'page-attributes'],
    ]);
    register_taxonomy('course', 'dish', [
        'labels' => ['name' => 'Courses', 'singular_name' => 'Course', 'add_new_item' => 'Add new course'],
        'public' => false, 'show_ui' => true, 'show_admin_column' => true, 'show_in_rest' => true, 'hierarchical' => true,
    ]);
    register_post_type('reservation', [
        'labels' => ['name' => 'Reservations', 'singular_name' => 'Reservation', 'all_items' => 'All reservations', 'edit_item' => 'Reservation'],
        'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-calendar-alt', 'menu_position' => 5,
        'supports' => ['title'], 'capabilities' => ['create_posts' => 'do_not_allow'], 'map_meta_cap' => true,
    ]);
});

/* ---------- Dish details ---------- */

add_action('add_meta_boxes', function () {
    add_meta_box('ember_dish', 'Dish details', function ($post) {
        wp_nonce_field('ember_dish', 'ember_dish_nonce');
        printf('<p><label>Price (USD)<br><input type="number" step="1" min="0" name="em_price" value="%s"></label></p>', esc_attr(get_post_meta($post->ID, '_em_price', true)));
        printf('<p><label>Tags, comma separated (v, vg, gf)<br><input name="em_tags" value="%s"></label></p>', esc_attr(get_post_meta($post->ID, '_em_tags', true)));
        printf('<p><label><input type="checkbox" name="em_signature" value="1" %s> Signature dish (shown with photo on the homepage)</label></p>', checked(get_post_meta($post->ID, '_em_signature', true), '1', false));
    }, 'dish', 'side');

    add_meta_box('ember_reservation', 'Booking', function ($post) {
        echo '<table class="form-table"><tbody>';
        foreach (ember_reservation_fields() as $key => $label) {
            printf('<tr><th>%s</th><td>%s</td></tr>', esc_html($label), nl2br(esc_html(get_post_meta($post->ID, '_em_' . $key, true))));
        }
        echo '</tbody></table>';
    }, 'reservation', 'normal', 'high');
});

add_action('save_post_dish', function ($id) {
    if (!isset($_POST['ember_dish_nonce']) || !wp_verify_nonce($_POST['ember_dish_nonce'], 'ember_dish')) return;
    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || !current_user_can('edit_post', $id)) return;
    update_post_meta($id, '_em_price', absint($_POST['em_price'] ?? 0));
    update_post_meta($id, '_em_tags', sanitize_text_field(wp_unslash($_POST['em_tags'] ?? '')));
    update_post_meta($id, '_em_signature', empty($_POST['em_signature']) ? '' : '1');
});

/* ---------- Reservations ---------- */

function ember_reservation_fields() {
    return ['date' => 'Date', 'time' => 'Time', 'guests' => 'Guests', 'name' => 'Name', 'phone' => 'Phone', 'email' => 'Email', 'notes' => 'Notes'];
}

add_filter('manage_reservation_posts_columns', function ($cols) {
    return ['cb' => $cols['cb'], 'title' => 'Guest', 'em_when' => 'When', 'em_guests' => 'Guests', 'em_contact' => 'Contact', 'date' => 'Received'];
});
add_action('manage_reservation_posts_custom_column', function ($col, $id) {
    $m = fn($k) => esc_html(get_post_meta($id, '_em_' . $k, true));
    if ($col === 'em_when') echo $m('date') . ' · ' . $m('time');
    if ($col === 'em_guests') echo $m('guests');
    if ($col === 'em_contact') echo $m('phone') . '<br>' . $m('email');
}, 10, 2);

function ember_handle_reservation() {
    if (!check_ajax_referer('ember_reserve', 'nonce', false)) {
        wp_send_json_error(['message' => 'Your session expired. Please reload the page and try again.'], 403);
    }
    if (!empty($_POST['website'])) { // honeypot: bots fill it, people never see it
        wp_send_json_success(['message' => 'Thank you.']);
    }
    $in = fn($k) => sanitize_text_field(wp_unslash($_POST[$k] ?? ''));
    $data = [
        'date' => $in('date'), 'time' => $in('time'), 'guests' => absint($_POST['guests'] ?? 0),
        'name' => $in('name'), 'phone' => $in('phone'), 'email' => sanitize_email(wp_unslash($_POST['email'] ?? '')),
        'notes' => sanitize_textarea_field(wp_unslash($_POST['notes'] ?? '')),
    ];

    $errors = [];
    $day = DateTimeImmutable::createFromFormat('!Y-m-d', $data['date'], wp_timezone());
    $today = new DateTimeImmutable('today', wp_timezone());
    if (!$day || $day->format('Y-m-d') !== $data['date']) {
        $errors['date'] = 'Please choose a date.';
    } elseif ($day < $today) {
        $errors['date'] = 'That date has already passed.';
    } elseif ($day > $today->modify('+90 days')) {
        $errors['date'] = 'We take bookings up to 90 days ahead.';
    } elseif ((int) $day->format('N') === EMBER_CLOSED_WEEKDAY) {
        $errors['date'] = 'The fire rests on Mondays — please pick another day.';
    }
    if (!in_array($data['time'], EMBER_SLOTS, true)) $errors['time'] = 'Please choose a time.';
    if ($data['guests'] < 1 || $data['guests'] > EMBER_MAX_PARTY) $errors['guests'] = 'We seat parties of 1 to ' . EMBER_MAX_PARTY . ' online.';
    if (mb_strlen($data['name']) < 2) $errors['name'] = 'Please tell us your name.';
    if (!is_email($data['email'])) $errors['email'] = 'Please enter a valid email.';
    if (strlen(preg_replace('/\D/', '', $data['phone'])) < 7) $errors['phone'] = 'Please enter a phone number.';
    if ($errors) wp_send_json_error(['message' => 'Please check the highlighted fields.', 'errors' => $errors], 422);

    $id = wp_insert_post([
        'post_type' => 'reservation', 'post_status' => 'publish',
        'post_title' => sprintf('%s — %s, %s (%d)', $data['name'], $data['date'], $data['time'], $data['guests']),
    ], true);
    if (is_wp_error($id)) wp_send_json_error(['message' => 'We could not save your booking. Please call us instead.'], 500);
    foreach ($data as $k => $v) update_post_meta($id, '_em_' . $k, $v);

    wp_send_json_success([
        'message' => sprintf('Table for %d on %s at %s.', $data['guests'], wp_date('l, j F', $day->getTimestamp()), $data['time']),
        'ref' => 'EM-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT),
        'name' => $data['name'],
    ]);
}
add_action('wp_ajax_ember_reserve', 'ember_handle_reservation');
add_action('wp_ajax_nopriv_ember_reserve', 'ember_handle_reservation');

/* ---------- Assets ---------- */

add_action('wp_enqueue_scripts', function () {
    $dir = get_template_directory();
    wp_enqueue_style('ember-fonts', 'https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600&family=Fraunces:ital,opsz,wght@0,9..144,300..600;1,9..144,300..600&display=swap', [], null);
    wp_enqueue_style('ember', get_stylesheet_uri(), ['ember-fonts'], filemtime($dir . '/style.css'));
    wp_enqueue_script('ember', get_template_directory_uri() . '/assets/main.js', [], filemtime($dir . '/assets/main.js'), ['strategy' => 'defer', 'in_footer' => true]);
    wp_localize_script('ember', 'EMBER', [
        'ajax' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('ember_reserve'),
        'closedWeekday' => EMBER_CLOSED_WEEKDAY % 7, // JS getDay(): Sunday = 0
    ]);
});
add_action('wp_head', function () { echo "<script>document.documentElement.classList.add('js');</script>\n"; }, 1);
add_filter('show_admin_bar', '__return_false');

/* ---------- Helpers ---------- */

function ember_img($slug, $size = 'large', $attrs = []) {
    $att = get_page_by_path($slug, OBJECT, 'attachment');
    return $att ? wp_get_attachment_image($att->ID, $size, false, $attrs + ['loading' => 'lazy', 'alt' => '']) : '';
}

function ember_tags($id) {
    $labels = ['v' => 'Vegetarian', 'vg' => 'Vegan', 'gf' => 'Gluten free'];
    $out = '';
    foreach (array_filter(array_map('trim', explode(',', (string) get_post_meta($id, '_em_tags', true)))) as $t) {
        if (isset($labels[$t])) $out .= sprintf('<abbr title="%s">%s</abbr>', esc_attr($labels[$t]), esc_html(strtoupper($t)));
    }
    return $out;
}
