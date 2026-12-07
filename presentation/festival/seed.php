<?php
/**
 * Demo content for the Afterglow festival. Safe to re-run (skips what already exists).
 * Run:  ./wp festival eval-file /project/seed.php
 *
 * All artist names are invented. Photographs are imported from Unsplash (free licence).
 */

require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

switch_theme('afterglow');
update_option('blogname', 'Afterglow');
update_option('blogdescription', 'Three nights on the Atlantic — 16–18 July 2027');
update_option('permalink_structure', '/%postname%/');
update_option('timezone_string', 'Europe/Lisbon');

if (!post_type_exists('artist')) {
    require_once get_theme_root() . '/afterglow/functions.php';
    do_action('init');
}

function afterglow_import($uid, $slug, $title, $parent = 0) {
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

foreach ([
    'afterglow-hero'  => ['1514525253161-7a46d19cd819', 'Lasers over the crowd'],
    'afterglow-sun'   => ['1493676304819-0d7a8d026dcf', 'Sun Stage from behind the decks'],
    'afterglow-tide'  => ['1501386761578-eac5c94b800a', 'Front row at Tide'],
    'afterglow-vault' => ['1540039155733-5bb30b53aa14', 'Inside The Vault'],
] as $slug => [$uid, $title]) afterglow_import($uid, $slug, $title);

// Set times per stage (five acts a night each). The last act on a stage closes it.
$slots = [
    'sun'   => [['17:00', '18:30'], ['18:30', '20:00'], ['20:00', '21:30'], ['21:30', '23:00'], ['23:00', '01:00']],
    'tide'  => [['17:30', '19:00'], ['19:00', '20:30'], ['20:30', '22:00'], ['22:00', '23:30'], ['23:30', '01:00']],
    'vault' => [['20:00', '21:30'], ['21:30', '23:00'], ['23:00', '00:30'], ['00:30', '02:00'], ['02:00', '04:00']],
];

// Per day, per stage: five acts in running order — [name, genre, from, unsplash id or ''].
$bill = [
    'fri' => [
        'sun' => [
            ['Aya Lune', 'Dream pop', 'Porto', ''], ['Cobalt Hours', 'Indie electronic', 'Leeds', ''],
            ['Juno Vale', 'Alt R&B', 'Toronto', ''], ['Kairo Blue', 'House', 'Cairo', '1470225620780-dba8ba36b745'],
            ['Halcyon Daze', 'Electronic · live', 'Manchester', '1493225457124-a3eb161ffa5f'],
        ],
        'tide' => [
            ['Soft Machinery', 'Post-punk', 'Rotterdam', ''], ['Tidewater', 'Surf rock', 'Ericeira', ''],
            ['Okapi Club', 'Afro-fusion', 'Kinshasa', ''], ['Rhea Sol', 'Neo-soul', 'Atlanta', ''],
            ['Velvet Static', 'Shoegaze', 'Glasgow', '1499364615650-ec38552f4f34'],
        ],
        'vault' => [
            ['Paper Lanterns', 'Ambient', 'Kyoto', ''], ['Low Sun', 'Deep house', 'Cape Town', ''],
            ['Bianca Motta', 'Baile funk', 'São Paulo', ''], ['Hexa', 'Techno', 'Tbilisi', ''],
            ['DJ Petrichor', 'Techno', 'Berlin', '1574391884720-bbc3740c59d1'],
        ],
    ],
    'sat' => [
        'sun' => [
            ['Field Day Radio', 'Indie pop', 'Dublin', ''], ['Mono No', 'Electro-pop', 'Osaka', ''],
            ['Sable', 'UK garage', 'London', ''], ['Lumen Drift', 'Melodic techno', 'Reykjavík', '1429514513361-8fa32282fd5f'],
            ['Mira Voss', 'Pop · electronic', 'Stockholm', '1516450360452-9312f5e86fc7'],
        ],
        'tide' => [
            ['Echo Park Tapes', 'Lo-fi rock', 'Los Angeles', ''], ['Ines Carvalho', 'Fado nouveau', 'Lisbon', ''],
            ['Night Bus', 'Synthwave', 'Warsaw', ''], ['Palma', 'Latin alternative', 'Bogotá', ''],
            ['Marlowe & The Night', 'Indie rock', 'Brooklyn', '1464375117522-1311d6a5b81f'],
        ],
        'vault' => [
            ['Golden Hour Sound', 'Balearic', 'Ibiza', ''], ['Zuri Okafor', 'Amapiano', 'Lagos', ''],
            ['Kite Season', 'Breakbeat', 'Bristol', ''], ['Lobo', 'Dark disco', 'Mexico City', ''],
            ['Twin Fauna', 'Electro', 'Montréal', '1526478806334-5fd488fcaabc'],
        ],
    ],
    'sun' => [
        'sun' => [
            ['Casa Verde', 'Bossa · electronic', 'Rio de Janeiro', ''], ['Nilo', 'Downtempo', 'Alexandria', ''],
            ['Sister Static', 'Riot pop', 'Melbourne', ''], ['Odessa Kay', 'Soul', 'Chicago', '1429962714451-bb934ecdc4ec'],
            ['Neon Saints', 'Synth rock', 'Sydney', '1459749411175-04bf5292ceea'],
        ],
        'tide' => [
            ['Dune Choir', 'Desert blues', 'Agadez', ''], ['Yuki Tan', 'City pop', 'Tokyo', ''],
            ['Atlas Heart', 'Folk · electronic', 'Marseille', ''], ['Faro', 'Jazz · club', 'Faro', ''],
            ['Saffron Rei', 'Jazz fusion', 'Mumbai', '1415201364774-f6f0bb35f28f'],
        ],
        'vault' => [
            ['Selene K', 'Italo disco', 'Milan', ''], ['Ultramar', 'Tribal house', 'Luanda', ''],
            ['Vantablack Disco', 'Disco edits', 'Paris', ''], ['Bairro Alto Soundsystem', 'Kuduro · bass', 'Lisbon', ''],
            ['Glasshouse', 'Drum & bass', 'Bristol', ''],
        ],
    ],
];

$made = 0;
foreach ($bill as $day => $stages) {
    foreach ($stages as $stage => $acts) {
        foreach ($acts as $i => [$name, $genre, $origin, $uid]) {
            $slug = sanitize_title($name);
            if (get_page_by_path($slug, OBJECT, 'artist')) continue;
            $last = $i === count($acts) - 1;
            $tier = ($stage === 'sun' && $last) ? 1 : (($last || ($stage === 'sun' && $i === 3)) ? 2 : 3);
            $id = wp_insert_post([
                'post_type' => 'artist', 'post_status' => 'publish', 'post_title' => $name, 'post_name' => $slug,
                'post_excerpt' => "{$genre} from {$origin}.",
            ]);
            $meta = ['day' => $day, 'stage' => $stage, 'tier' => $tier, 'start' => $slots[$stage][$i][0], 'end' => $slots[$stage][$i][1], 'genre' => $genre, 'origin' => $origin];
            foreach ($meta as $k => $v) update_post_meta($id, '_ag_' . $k, $v);
            if ($uid && ($att = afterglow_import($uid, 'artist-' . $slug, $name, $id))) set_post_thumbnail($id, $att);
            $made++;
        }
    }
}

foreach (['hello-world' => 'post', 'sample-page' => 'page'] as $slug => $type) {
    $p = get_page_by_path($slug, OBJECT, $type);
    if ($p) wp_delete_post($p->ID, true);
}

flush_rewrite_rules();
WP_CLI::success("Afterglow seeded: {$made} new artists, " . wp_count_posts('artist')->publish . ' total.');
