<?php
/**
 * Site content. Run: ./wp eval-file /project/seed.php
 * Safe to re-run: existing posts of these types are deleted and recreated.
 */

$data = [
    // Dossier: value is a real number from the Upwork profile, the body is the joke.
    'pp_stat' => [
        ['Websites delivered', 'Rumour has it he built number 131 in his sleep. The client approved it with no revisions.', ['value' => '130+']],
        ['Years in WordPress', 'He remembers when Gutenberg was just a German guy with a printing press.', ['value' => '8+']],
        ['PageSpeed', 'His sites load before the client can finish saying “can we add a slider?”', ['value' => '98–100']],
        ['Job Success', 'The missing 0% was spent looking for a lost semicolon.', ['value' => '100%']],
        ['Hourly rate', 'Thirty would be showing off. Pavel is a humble man.', ['value' => '$29']],
        ['Rating', 'Upwork has not invented a sixth star yet. We are waiting.', ['value' => '5.0']],
        ['Hero base', 'The only man in Dubai who tunes WooCommerce instead of a Lamborghini.', ['value' => 'Dubai']],
        ['Hours on Upwork', 'Plus roughly seventy thousand spent clicking “Update plugins”.', ['value' => '35']],
    ],

    'pp_power' => [
        ['Elementor Vision', 'He looks at a Figma file and it is already on the site as editable sections. Pixel for pixel. Designers cry, but happily.', ['sfx' => 'WHOOSH!']],
        ['WooCommerce Grip', 'A 500+ product catalogue, checkout, shipping. He carried 400+ SKUs over from Shopify and not one product was harmed.', ['sfx' => 'CHA-CHING!']],
        ['Turbo PageSpeed', 'Under two seconds to load. Visitors have no time to change their minds and buy by accident.', ['sfx' => 'ZOOM!']],
        ['Malware Exorcism', 'Infected site? Backup first, exorcism second. The viruses leave on their own and apologise on the way out.', ['sfx' => 'BAM!']],
        ['Site Teleportation', 'Migrations with every redirect intact. The site falls asleep on one host, wakes up on another and notices nothing.', ['sfx' => 'POOF!']],
        ['Plugin Blacksmith', 'No plugin for the job? He forges one. Forty-seven plugins nobody needs? Gone. Balance is restored to the universe.', ['sfx' => 'KA-POW!']],
    ],

    'pp_frame' => [
        ['09:00. Dubai. 41°C in the shade', 'Famous last words.', ['bubble' => 'Today I’ll just update one plugin.', 'scene' => '☕', 'side' => 'left']],
        ['09:01', 'The plugin invited friends. Fourteen more updated. The site lay down for a nap.', ['bubble' => '…', 'scene' => '💥', 'sfx' => 'CRASH!', 'side' => 'right']],
        ['09:02', 'There was a backup. There is always a backup. That is not luck, that is character.', ['bubble' => 'Staging. Always staging.', 'scene' => '🦸', 'sfx' => 'WHOOSH!', 'side' => 'left']],
        ['09:15. The client calls', '“Sure. Twenty-nine dollars an hour.”', ['bubble' => 'Can you make the logo bigger?', 'scene' => '📞', 'side' => 'right']],
    ],

    'pp_plugin' => [
        ['Slider Ultra 3000', 'Five slides. Nobody has seen the second.', ['icon' => '🎠', 'sfx' => 'BAM!']],
        ['Snow On Site', 'A dental clinic. In July. In Dubai.', ['icon' => '❄️', 'sfx' => 'FSSSH!']],
        ['Visitor Counter', 'Has displayed 000042 since 2007.', ['icon' => '🔢', 'sfx' => 'CLICK!']],
        ['Popup On A Popup', 'To close it, please subscribe.', ['icon' => '🪟', 'sfx' => 'SLAM!']],
        ['Music On Load', 'MIDI. Autoplay. Loud.', ['icon' => '🎺', 'sfx' => 'HONK!']],
        ['Cursor Sparkles', 'Weighs as much as the rest of the site.', ['icon' => '✨', 'sfx' => 'ZAP!']],
        ['SEO Mega Turbo', 'The third SEO plugin. They argue.', ['icon' => '📈', 'sfx' => 'CRUNCH!']],
        ['Cache For The Cache', 'Caches the other cache. Just in case.', ['icon' => '🗄️', 'sfx' => 'BOOM!']],
        ['Hello Dolly', 'It has been with us since the beginning.', ['icon' => '🎷', 'sfx' => 'BYE!']],
        ['Builder Builder', 'A page builder that builds page builders.', ['icon' => '🧱', 'sfx' => 'CRACK!']],
        ['Kitten Captcha', 'Select all the kittens. There are 900.', ['icon' => '🐈', 'sfx' => 'MEOW!']],
        ['“Hello?” Chatbot', 'Answers every question with “Hello?”', ['icon' => '🤖', 'sfx' => 'BZZZT!']],
    ],

    'pp_review' => [
        ['Hello Dolly', 'He deleted me first. Didn’t even open me. I respect the professionalism.', ['role' => 'plugin, currently unemployed', 'stars' => 5]],
        ['Google PageSpeed', 'We wanted to find something wrong. We couldn’t. A hundred out of a hundred, now move along.', ['role' => 'strict judge', 'stars' => 5]],
        ['$3-a-month hosting', 'After his optimisation the site runs even on me. I am as shocked as you are.', ['role' => 'server, 512 MB of RAM', 'stars' => 5]],
        ['Homepage Slider', 'He said nobody needed me. He was right. It still hurts.', ['role' => 'five slides, zero clicks', 'stars' => 1]],
        ['A Figma mockup', 'For the first time in my life I look the same on the site as I do in Figma. Mum, I’m real.', ['role' => 'mockup, 1440 px', 'stars' => 5]],
        ['A shopping cart', 'I used to be abandoned three times out of three. Now sometimes people even pay.', ['role' => 'cart, in a relationship', 'stars' => 5]],
    ],

    'pp_price' => [
        ['One hour of Pavel', '', ['price' => '$29', 'real' => 1]],
        ['Zoom consultation, 30 minutes', '', ['price' => '$50', 'real' => 1]],
        ['Explaining why 47 plugins is too many', '', ['price' => 'priceless']],
        ['“Just move the button one pixel”', '', ['price' => '1 deep breath']],
        ['“Like Apple, but cheaper”', '', ['price' => 'ha-ha']],
        ['Make the logo bigger', '', ['price' => '$29 × ∞']],
        ['Urgent, due yesterday, Friday evening', '', ['price' => 'cape is at the cleaners']],
    ],

    'pp_faq' => [
        ['Has he really built more than 130 websites?', 'That is what the profile says, and the profile does not lie. The exact number is unknown: he shipped another one while you were reading this.'],
        ['Why exactly $29 an hour?', 'Because $30 is a round number, and the only round number Pavel likes is a PageSpeed score.'],
        ['What happens if I ask for “one tiny tweak”?', 'He will smile. He will open staging. And a minute later you will understand that tiny tweaks do not exist.'],
        ['Can I put a slider on the homepage?', 'You can. Once. Then Pavel comes at night and silently removes it.'],
        ['Does he ever sleep?', 'Yes, but only after a backup. Which makes him the only one of us who sleeps soundly.'],
        ['Is this site on WordPress too?', 'Obviously. We are not suicidal — he would check.'],
    ],
];

foreach ($data as $type => $rows) {
    foreach (get_posts(['post_type' => $type, 'posts_per_page' => -1, 'post_status' => 'any', 'fields' => 'ids']) as $id) {
        wp_delete_post($id, true);
    }
    foreach ($rows as $order => $row) {
        $id = wp_insert_post([
            'post_type'    => $type,
            'post_status'  => 'publish',
            'post_title'   => $row[0],
            'post_content' => $row[1],
            'menu_order'   => $order,
        ], true);
        if (is_wp_error($id)) {
            WP_CLI::error($id->get_error_message());
        }
        foreach ($row[2] ?? [] as $key => $value) {
            update_post_meta($id, $key, $value);
        }
    }
    WP_CLI::log(sprintf('%s: %d', $type, count($rows)));
}

// Remove WordPress demo content.
foreach (get_posts(['post_type' => ['post', 'page'], 'posts_per_page' => -1, 'post_status' => 'any', 'fields' => 'ids']) as $id) {
    wp_delete_post($id, true);
}

update_option('blogname', 'Pavel Popov — Terror of Slow Websites');
update_option('blogdescription', 'A comic-book parody. Made with love, and with WordPress.');
update_option('blog_public', 0);
update_option('show_on_front', 'posts');

WP_CLI::success('Comic seeded.');
