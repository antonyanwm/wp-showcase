<?php
/**
 * Demo content for the Obscura gallery. Safe to re-run (skips what already exists).
 * Run:  ./wp gallery eval-file /project/seed.php
 *
 * Photographs are imported into the media library from Unsplash (free licence).
 */

require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

switch_theme('obscura');
update_option('blogname', 'Obscura');
update_option('blogdescription', 'Photographs by Elias Varden');
update_option('permalink_structure', '/%postname%/');

// Post type and taxonomy must exist in this request even if the theme was only just activated.
if (!post_type_exists('photo')) {
    require_once get_theme_root() . '/obscura/functions.php';
    do_action('init');
}

$series = [
    'high-country'   => ['High Country', 'Ridgelines, passes and the weather that moves across them. Made on foot between 2014 and 2024.'],
    'still-water'    => ['Still Water', 'Lakes, falls and open sea — long looks at water in the minutes when it stops performing.'],
    'deep-woods'     => ['Deep Woods', 'Fog, moss and filtered light. A slow study of old forests in Europe and the Pacific Northwest.'],
    'concrete-light' => ['Concrete Light', 'Cities as landscape: glass, grids and the last light of the day falling between towers.'],
];
foreach ($series as $slug => [$name, $desc]) {
    if (!term_exists($slug, 'series')) {
        wp_insert_term($name, 'series', ['slug' => $slug, 'description' => $desc]);
    }
}

// [unsplash id, title, series, location, year, camera, lens, exposure, featured, text]
$photos = [
    ['1506905925346-21bda4d32df4', 'Above the Weather', 'high-country', 'Dolomites, Italy', '2022', 'Leica SL2', '24–90mm', '1/250s · f/8 · ISO 100', 1, 'Four hours of climbing in cloud, and then ten minutes above it. The valley stayed hidden until long after sunrise.'],
    ['1518837695005-2083093ee35b', 'Swell', 'still-water', 'North Atlantic, Portugal', '2021', 'Sony α7R IV', '70–200mm', '1/1000s · f/5.6 · ISO 200', 1, 'Shot from a small boat off Nazaré on a quiet day — the ocean breathing rather than breaking.'],
    ['1441974231531-c6227db76b6e', 'Cathedral', 'deep-woods', 'Black Forest, Germany', '2019', 'Fujifilm GFX 50S', '45mm', '1/60s · f/5.6 · ISO 400', 1, 'Old beech trees and the first warm light of April. The forest does the architecture; I only stood in the nave.'],
    ['1444723121867-7a241cacace9', 'Circuit', 'concrete-light', 'Los Angeles, USA', '2020', 'Sony α7R IV', '35mm', '1/125s · f/2 · ISO 3200', 1, 'A city seen as a circuit board, photographed through an open helicopter door just after dusk.'],
    ['1519681393784-d120267933ba', 'Night Shift', 'high-country', 'Hohe Tauern, Austria', '2023', 'Sony α7S III', '20mm', '20s · f/1.8 · ISO 6400', 1, 'Minus fourteen and no wind. The Milky Way rose over the ridge at two in the morning and stayed for an hour.'],
    ['1501785888041-af3ef285b470', 'Emerald Hour', 'still-water', 'Lago di Braies, Italy', '2018', 'Leica M10', '35mm', '1/500s · f/5.6 · ISO 100', 0, 'One rowing boat, one lake, and a colour that nobody believes until they see it.'],
    ['1486406146926-c627a92ad1ab', 'Vertigo', 'concrete-light', 'Frankfurt, Germany', '2021', 'Leica SL2', '16–35mm', '1/320s · f/8 · ISO 100', 0, 'Lying on the pavement at noon, looking straight up. The towers lean in like trees.'],
    ['1447752875215-b2761acb3c5d', 'The Crossing', 'deep-woods', 'Olympic Peninsula, USA', '2017', 'Fujifilm X-T2', '23mm', '1/30s · f/4 · ISO 800', 0, 'A footbridge into rainforest. Everything past the far end was green and dripping.'],
    ['1493246507139-91e8fad9978e', 'Mirror, Dawn', 'still-water', 'Moraine Lake, Canada', '2019', 'Fujifilm GFX 50S', '32–64mm', '1/15s · f/11 · ISO 100', 0, 'Twenty minutes before the wind arrived. After that the mirror was gone for the day.'],
    ['1480714378408-67cf0d13bc1b', 'Golden Avenue', 'concrete-light', 'New York, USA', '2018', 'Leica M10', '90mm', '1/500s · f/4 · ISO 200', 0, 'The few evenings a year when the sun lines up with the grid and the whole street turns to brass.'],
    ['1464822759023-fed622ff2c3b', 'Granite Country', 'high-country', 'Tyrol, Austria', '2016', 'Nikon D810', '70–200mm', '1/400s · f/8 · ISO 100', 0, 'The view from the hut window on the first clear morning in a week.'],
    ['1418065460487-3e41a6c84dc5', 'White Silence', 'deep-woods', 'Black Forest, Germany', '2019', 'Fujifilm GFX 50S', '110mm', '1/125s · f/8 · ISO 200', 0, 'Fog erasing the forest one row of spruce at a time.'],
    ['1505142468610-359e7d316be0', 'Edge of the Map', 'still-water', 'Alentejo Coast, Portugal', '2022', 'DJI Mavic 3', '24mm', '1/800s · f/2.8 · ISO 100', 0, 'From above, the shoreline is just a line someone keeps redrawing.'],
    ['1477959858617-67f85cf4f1df', 'Grid', 'concrete-light', 'Chicago, USA', '2019', 'Sony α7R IV', '24–70mm', '1/640s · f/8 · ISO 100', 0, 'Lake, sky and a city ruled in straight lines.'],
    ['1500530855697-b586d89ba3ee', 'Red Road', 'high-country', 'Valley of Fire, USA', '2017', 'Fujifilm X-T2', '16–55mm', '1/250s · f/8 · ISO 200', 0, 'An empty road at six in the morning, before the heat and the camper vans.'],
    ['1470071459604-3b5ec3a7fe05', 'Slow Morning', 'deep-woods', 'Tuscany, Italy', '2016', 'Nikon D810', '85mm', '1/200s · f/8 · ISO 100', 0, 'Mist in the hollows and the sun taking its time.'],
    ['1433086966358-54859d0ed716', 'The Veil', 'still-water', 'Columbia Gorge, USA', '2017', 'Fujifilm X-T2', '10–24mm', '1/4s · f/11 · ISO 100', 0, 'A quarter of a second is enough to turn falling water into cloth.'],
    ['1514565131-fce0801e5785', 'Blue Hour, Lower Manhattan', 'concrete-light', 'New York, USA', '2018', 'Leica M10', '50mm', '2s · f/8 · ISO 100', 0, 'From the Jersey side, tripod in the river wind, waiting for the office lights.'],
    ['1454496522488-7a8e488e8606', 'Ice Line', 'high-country', 'Karakoram, Pakistan', '2024', 'Leica SL2', '90–280mm', '1/1000s · f/8 · ISO 100', 0, 'Seven thousand metres of rock and ice, photographed from far enough away to breathe.'],
    ['1469474968028-56623f02e42e', 'First Light, Valley Floor', 'high-country', 'Isle of Skye, Scotland', '2015', 'Nikon D810', '24–70mm', '1/60s · f/11 · ISO 100', 0, 'The light came through a gap in the cloud for less than a minute.'],
    ['1439066615861-d1af74d74000', 'The Jetty', 'still-water', 'Lake Bohinj, Slovenia', '2016', 'Nikon D810', '24mm', '30s · f/11 · ISO 64', 0, 'Thirty seconds of exposure and a lake that had already stopped moving.'],
    ['1487958449943-2429e8be8625', 'Fold', 'concrete-light', 'Porto, Portugal', '2020', 'Leica SL2', '24–90mm', '1/500s · f/8 · ISO 100', 0, 'A building that looks like a sheet of paper somebody creased and stood on its edge.'],
    ['1511818966892-d7d671e672a2', 'Convergence', 'concrete-light', 'London, UK', '2019', 'Leica M Monochrom', '21mm', '1/250s · f/8 · ISO 320', 0, 'Three towers, one vanishing point, no colour needed.'],
    ['1479839672679-a46483c0e7c8', 'White Block', 'concrete-light', 'Valencia, Spain', '2020', 'Leica SL2', '50mm', '1/1000s · f/8 · ISO 100', 0, 'Noon in August. The balconies throw the only shadows on the street.'],
    ['1449824913935-59a10b8d2000', 'Canyon Street', 'concrete-light', 'San Francisco, USA', '2015', 'Nikon D810', '50mm', '1/320s · f/5.6 · ISO 100', 0, 'Sunday morning downtown: the only day the canyon is empty.'],
];

$made = 0;
foreach ($photos as $order => [$uid, $title, $term, $location, $year, $camera, $lens, $exposure, $featured, $text]) {
    $slug = sanitize_title($title);
    if (get_page_by_path($slug, OBJECT, 'photo')) continue;

    $tmp = download_url("https://images.unsplash.com/photo-{$uid}?w=2000&q=82&fm=jpg", 60);
    if (is_wp_error($tmp)) { WP_CLI::warning("{$title}: " . $tmp->get_error_message()); continue; }

    $post_id = wp_insert_post([
        'post_type' => 'photo', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug,
        'post_content' => $text, 'menu_order' => $order,
    ]);
    $att = media_handle_sideload(['name' => $slug . '.jpg', 'tmp_name' => $tmp], $post_id, $title);
    if (is_wp_error($att)) { @unlink($tmp); wp_delete_post($post_id, true); WP_CLI::warning("{$title}: " . $att->get_error_message()); continue; }

    update_post_meta($att, '_wp_attachment_image_alt', $title);
    set_post_thumbnail($post_id, $att);
    wp_set_object_terms($post_id, $term, 'series');
    foreach (compact('location', 'year', 'camera', 'lens', 'exposure') as $k => $v) update_post_meta($post_id, '_ob_' . $k, $v);
    update_post_meta($post_id, '_ob_featured', $featured ? '1' : '');
    $made++;
    WP_CLI::log("+ {$title}");
}

$pages = [
    'about' => ['About', "Elias Varden is an Austrian photographer working between Innsbruck and Lisbon. He photographs landscapes and cities the same way: slowly, on foot, and almost always alone.\n\nTrained as a cartographer, he came to photography through maps — through the gap between what a place measures and what it feels like to stand in it. His work has been exhibited across Europe and published in Kinfolk, Cereal and Monocle. Every print is made by hand in editions of twenty-five."],
    'contact' => ['Contact', 'For print enquiries, commissions and exhibition requests — write a few lines and you will hear back within two days.'],
];
foreach ($pages as $slug => [$title, $content]) {
    if (!get_page_by_path($slug)) {
        wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug, 'post_content' => $content]);
    }
}

// Remove WordPress sample content.
foreach (['hello-world' => 'post', 'sample-page' => 'page'] as $slug => $type) {
    $p = get_page_by_path($slug, OBJECT, $type);
    if ($p) wp_delete_post($p->ID, true);
}

flush_rewrite_rules();
WP_CLI::success("Obscura seeded: {$made} new photos, " . wp_count_posts('photo')->publish . ' total.');
