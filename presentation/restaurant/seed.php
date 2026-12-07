<?php
/**
 * Demo content for the Ember restaurant. Safe to re-run (skips what already exists).
 * Run:  ./wp restaurant eval-file /project/seed.php
 *
 * Photographs are imported into the media library from Unsplash (free licence).
 */

require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

switch_theme('ember');
update_option('blogname', 'Ember');
update_option('blogdescription', 'Open-fire kitchen, Brooklyn');
update_option('permalink_structure', '/%postname%/');
update_option('timezone_string', 'America/New_York');

if (!post_type_exists('dish')) {
    require_once get_theme_root() . '/ember/functions.php';
    do_action('init');
}

function ember_import($uid, $slug, $title, $parent = 0) {
    $existing = get_page_by_path($slug, OBJECT, 'attachment');
    if ($existing) return $existing->ID;
    $tmp = download_url("https://images.unsplash.com/photo-{$uid}?w=2000&q=82&fm=jpg", 60);
    if (is_wp_error($tmp)) { WP_CLI::warning("{$slug}: " . $tmp->get_error_message()); return 0; }
    $att = media_handle_sideload(['name' => $slug . '.jpg', 'tmp_name' => $tmp], $parent, $title);
    if (is_wp_error($att)) { @unlink($tmp); WP_CLI::warning("{$slug}: " . $att->get_error_message()); return 0; }
    wp_update_post(['ID' => $att, 'post_name' => $slug]);
    update_post_meta($att, '_wp_attachment_image_alt', $title);
    WP_CLI::log("+ image {$slug}");
    return $att;
}

// Site imagery, looked up by slug in the templates.
$site_images = [
    'ember-hero'     => ['1558030006-450675393462', 'Sliced steak over the coals'],
    'ember-room'     => ['1517248135467-4c7edcad34c4', 'The dining room'],
    'ember-room-2'   => ['1560053608-13721e0d69e8', 'Tables set for the evening'],
    'ember-hands'    => ['1551218808-94e220e084d2', 'Herbs on the board'],
    'ember-chef'     => ['1577219491135-ce391730fb2c', 'Chef Mateo Arriaga at the pass'],
    'ember-table'    => ['1414235077428-338989a2e8c0', 'A table mid-service'],
    'ember-wine'     => ['1510812431401-41d2bd2722f3', 'Red wine, raised glasses'],
    'ember-cocktail' => ['1514362545857-3bc16c4c7d1b', 'Smoked old fashioned'],
    'ember-plate'    => ['1432139555190-58524dae6a55', 'A plated main'],
    'ember-whisky'   => ['1470337458703-46ad1756a187', 'Whisky poured at the bar'],
];
foreach ($site_images as $slug => [$uid, $title]) ember_import($uid, $slug, $title);

$courses = [
    'to-start'      => ['To start', 'Small things to share while the fire settles.'],
    'over-the-fire' => ['Over the fire', 'Cooked on the grate over oak and cherry. Served when it is ready, not before.'],
    'from-the-ash'  => ['From the ash', 'Vegetables and sides, buried in the coals or blistered above them.'],
    'sweet'         => ['Sweet', 'The last heat of the night.'],
    'to-drink'      => ['To drink', 'Smoke in the glass. Ask for the full cellar list.'],
];
foreach ($courses as $slug => [$name, $desc]) {
    if (!term_exists($slug, 'course')) wp_insert_term($name, 'course', ['slug' => $slug, 'description' => $desc]);
}

// [course, name, description, price, tags, unsplash id for signature photo or '']
$dishes = [
    ['to-start', 'Hearth bread & burnt butter', 'Sourdough baked on the morning coals, cultured butter, smoked salt.', 9, 'v', ''],
    ['to-start', 'Oysters in beef fat', 'Three Wellfleets warmed at the edge of the fire, shallot, chive.', 18, 'gf', ''],
    ['to-start', 'Coal-roasted beetroot', 'Whipped goat curd, walnut, burnt honey.', 16, 'v, gf', ''],
    ['to-start', 'Skewers from the chain', 'Lamb neck, chicken heart and maitake, glazed in fermented chilli.', 19, '', '1555939594-58d7cb561ad1'],
    ['to-start', 'Smoked trout rillette', 'Hay-smoked trout, pickled apple, rye crisp.', 17, '', ''],
    ['to-start', 'Blistered padróns', 'Lemon, sea salt, a little luck.', 11, 'vg, gf', ''],

    ['over-the-fire', '45-day dry-aged ribeye', 'Bone-in, 600g for two. Bone marrow butter, charred onion.', 118, 'gf', '1529692236671-f1f6cf9683ba'],
    ['over-the-fire', 'Cherry-wood ribs', 'Twelve hours over cherry wood, black vinegar glaze, pickled chilli.', 42, '', '1544025162-d76694265947'],
    ['over-the-fire', 'Whole turbot on the bone', 'Grilled in a basket, pil-pil of its own juices. For two.', 96, 'gf', ''],
    ['over-the-fire', 'Ember-kissed salmon', 'Cured, then barely warmed over the coals. Asparagus, smoked crème fraîche.', 38, 'gf', '1519708227418-c8fd9a32b7a2'],
    ['over-the-fire', 'Half chicken under a brick', 'Brined in whey, lemon, a lot of garlic.', 34, 'gf', ''],
    ['over-the-fire', 'Hanger steak & fries', 'Chimichurri, beef-fat fries, watercress.', 39, '', ''],
    ['over-the-fire', 'Hen-of-the-woods', 'A whole maitake grilled like a steak, miso, hazelnut.', 29, 'vg', ''],
    ['over-the-fire', 'Lamb saddle', 'Hung over the fire for four hours, anchovy, rosemary ash.', 54, 'gf', ''],

    ['from-the-ash', 'Ash-baked potato', 'Cracked open, crème fraîche, trout roe, chive.', 14, 'gf', ''],
    ['from-the-ash', 'Charred hispi cabbage', 'Brown butter, capers, pangrattato.', 13, 'v', ''],
    ['from-the-ash', 'Burnt leeks', 'Romesco, toasted almond.', 13, 'vg, gf', ''],
    ['from-the-ash', 'Beef-fat fries', 'Smoked salt, aioli.', 10, 'gf', ''],
    ['from-the-ash', 'Bitter leaves', 'Radicchio, orange, aged vinegar.', 11, 'vg, gf', ''],
    ['from-the-ash', 'Fire-roasted carrots', 'Labneh, dukkah, carrot-top oil.', 13, 'v, gf', ''],

    ['sweet', 'Burnt cream', 'Wood-roasted pear, bay leaf.', 14, 'v, gf', ''],
    ['sweet', 'Smoked chocolate tart', 'Sea salt, crème crue.', 15, 'v', ''],
    ['sweet', 'Basque cheesecake', 'Baked dark in the hearth, sherry.', 14, 'v', ''],
    ['sweet', 'Toasted hay ice cream', 'Honey from the coals, bee pollen.', 12, 'v, gf', ''],

    ['to-drink', 'Smoked old fashioned', 'Rye, demerara, cherry-wood smoke under glass.', 19, '', ''],
    ['to-drink', 'Ember negroni', 'Mezcal, Campari, sweet vermouth, burnt orange.', 18, '', ''],
    ['to-drink', 'Charred lemon spritz', 'Fino sherry, burnt lemon cordial, soda.', 16, '', ''],
    ['to-drink', 'Rioja Reserva, 2017', 'López de Heredia — by the glass.', 21, '', ''],
    ['to-drink', 'Txakoli', 'Poured from a height, as it should be — by the glass.', 15, '', ''],
    ['to-drink', 'Smoked apple soda', 'House-pressed, no alcohol.', 9, 'vg', ''],
];

$made = 0;
foreach ($dishes as $order => [$course, $name, $desc, $price, $tags, $uid]) {
    $slug = sanitize_title($name);
    if (get_page_by_path($slug, OBJECT, 'dish')) continue;
    $id = wp_insert_post([
        'post_type' => 'dish', 'post_status' => 'publish', 'post_title' => $name, 'post_name' => $slug,
        'post_excerpt' => $desc, 'menu_order' => $order,
    ]);
    wp_set_object_terms($id, $course, 'course');
    update_post_meta($id, '_em_price', $price);
    update_post_meta($id, '_em_tags', $tags);
    update_post_meta($id, '_em_signature', $uid ? '1' : '');
    if ($uid && ($att = ember_import($uid, 'dish-' . $slug, $name, $id))) set_post_thumbnail($id, $att);
    $made++;
}

foreach (['hello-world' => 'post', 'sample-page' => 'page'] as $slug => $type) {
    $p = get_page_by_path($slug, OBJECT, $type);
    if ($p) wp_delete_post($p->ID, true);
}

flush_rewrite_rules();
WP_CLI::success("Ember seeded: {$made} new dishes, " . wp_count_posts('dish')->publish . ' total.');
