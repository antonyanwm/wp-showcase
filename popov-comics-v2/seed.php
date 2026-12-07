<?php
/**
 * Site content for Version 2. Run: ./wp eval-file /project/seed.php
 * Safe to re-run: existing posts of these types are deleted and recreated.
 * Row format: [title, body, [meta]].
 */

$data = [
    // Opening trailer. The last card is the title slam.
    'p2_card' => [
        ['In a world…', 'where websites take nine seconds to load'],
        ['47 plugins.', 'three of them are sliders'],
        ['One man…', 'took a backup first'],
        ['Popov', 'Cache Me If You Can'],
    ],

    // Lines the hero "says" on the cover, typed one after another.
    'p2_line' => [
        ['Relax. I took a backup first.', ''],
        ['Staging. Always staging.', ''],
        ['Have you tried deleting the slider?', ''],
        ['That’s not a bug. That’s plugin #47.', ''],
        ['I’ll be back(up).', ''],
    ],

    // Origin story reel: title = caption, body = narration under the panel.
    'p2_frame' => [
        ['Long ago. A hosting plan far, far away', 'It was $3 a month. It was very bad.', ['bubble' => 'It says “unlimited”. How bad can it be?', 'scene' => '🖥️', 'tone' => 'cyan']],
        ['The incident', 'A young Pavel clicks “Update all”. On production. On a Friday.', ['bubble' => 'What’s the worst that could ha—', 'scene' => '💥', 'sfx' => 'CRASH!', 'tone' => 'red']],
        ['The white screen', 'The White Screen of Death stared back. It did not blink.', ['bubble' => '…', 'scene' => '👻', 'sfx' => 'DUN DUN DUN!', 'tone' => 'white']],
        ['The vow', 'Lightning struck. Mostly for effect.', ['bubble' => 'Never again without a backup.', 'scene' => '⚡', 'sfx' => 'KRA-KOOM!', 'tone' => 'violet']],
        ['The training montage', 'Eight years. 130+ websites. One very tired semicolon key.', ['bubble' => 'functions.php… line 2,417…', 'scene' => '🏋️', 'sfx' => 'WHOOSH!', 'tone' => 'yellow']],
        ['The suit', 'The cape adds 0 ms to load time. He measured.', ['bubble' => 'The W stands for “Wait, I’ll check staging”.', 'scene' => '🦸', 'tone' => 'pink']],
        ['The call', 'Some villains wear no mask.', ['bubble' => 'Can you make the logo bigger?', 'scene' => '📞', 'side' => 'right', 'sfx' => 'RING!', 'tone' => 'cyan']],
        ['Today. Dubai. 41°C', 'And the web was fast. For now…', ['bubble' => 'PageSpeed 100. You’re welcome.', 'scene' => '🚀', 'sfx' => 'ZOOM!', 'tone' => 'green']],
    ],

    // Dossier: value is a real number from the Upwork profile, the body is the joke on the back.
    'p2_stat' => [
        ['Websites delivered', 'Number 131 is being delivered right now. Do not make eye contact.', ['value' => '130+']],
        ['Years in WordPress', 'In WordPress years that is about four hundred plugin updates per human year.', ['value' => '8+']],
        ['PageSpeed', 'The missing two points are hiding inside a Google Font.', ['value' => '98–100']],
        ['Job Success', 'Statisticians asked him to fail once, for the chart. He declined.', ['value' => '100%']],
        ['Hourly rate', 'Cheaper than therapy, and your website actually gets better.', ['value' => '$29']],
        ['Rating', 'Out of five. He asked Upwork about a sixth star. They are “looking into it”.', ['value' => '5.0']],
        ['Hero base', 'The city has the tallest building. He has the shortest load time.', ['value' => 'Dubai']],
        ['Hours on Upwork', 'The hours spent staring at staging are strictly off the record.', ['value' => '35']],
    ],

    'p2_power' => [
        ['Elementor Vision', 'Sees a Figma file once. Blinks. It is now a pixel-perfect, editable page. Designers report feeling “seen”.', ['sfx' => 'WHOOSH!', 'icon' => '👁️', 'level' => 97]],
        ['WooCommerce Grip', '500+ products, checkout, shipping zones. Once carried 400+ SKUs over from Shopify without dropping a single one.', ['sfx' => 'CHA-CHING!', 'icon' => '🛒', 'level' => 95]],
        ['Turbo PageSpeed', 'Sub-two-second loads. Your visitors arrive before they have decided to click.', ['sfx' => 'ZOOM!', 'icon' => '⚡', 'level' => 100]],
        ['Malware Exorcism', 'Backup first, holy water second. The malware leaves a five-star review on its way out.', ['sfx' => 'BAM!', 'icon' => '🧿', 'level' => 92]],
        ['Site Teleportation', 'Moves a site between hosts with every redirect intact. The site does not even wake up.', ['sfx' => 'POOF!', 'icon' => '🌀', 'level' => 94]],
        ['Plugin Smithing', 'No plugin for the job? He forges one. Forty-seven plugins for no job? He un-forges them.', ['sfx' => 'KA-POW!', 'icon' => '🔨', 'level' => 90]],
    ],

    'p2_villain' => [
        ['The Slider', 'Five slides. Nobody has ever seen the second one.', ['icon' => '🎠', 'threat' => 70, 'weakness' => 'The Delete key']],
        ['Dr. Popup', 'Asks you to subscribe before you have read a single word.', ['icon' => '🪟', 'threat' => 85, 'weakness' => 'A visible close button']],
        ['Captain Cache-22', 'Caches the cache that caches the cache. Shows you last Tuesday.', ['icon' => '🗄️', 'threat' => 60, 'weakness' => 'Ctrl + Shift + R']],
        ['The Nephew', '“Knows HTML.” Has FTP access. Edited the live site at 2 a.m.', ['icon' => '🧒', 'threat' => 95, 'weakness' => 'Read-only permissions']],
        ['Friday Deploy', 'Strikes at 5:59 p.m. Leaves no witnesses, only tickets.', ['icon' => '🗓️', 'threat' => 90, 'weakness' => 'Monday']],
        ['The White Screen', 'Says nothing. Shows nothing. Absolutely terrifying.', ['icon' => '👻', 'threat' => 100, 'weakness' => 'A backup. It was always a backup']],
    ],

    // Whack-a-plugin. good = 1 marks the ones you must NOT hit.
    'p2_plugin' => [
        ['Slider Ultra 3000', '', ['icon' => '🎠', 'sfx' => 'BAM!']],
        ['Snow On Site', '', ['icon' => '❄️', 'sfx' => 'FSSSH!']],
        ['Popup On A Popup', '', ['icon' => '🪟', 'sfx' => 'SLAM!']],
        ['Music On Load', '', ['icon' => '🎺', 'sfx' => 'HONK!']],
        ['Cursor Sparkles', '', ['icon' => '✨', 'sfx' => 'ZAP!']],
        ['Third SEO Plugin', '', ['icon' => '📈', 'sfx' => 'CRUNCH!']],
        ['Kitten Captcha', '', ['icon' => '🐈', 'sfx' => 'MEOW!']],
        ['Hello Dolly', '', ['icon' => '🎷', 'sfx' => 'BYE!']],
        ['Builder Builder', '', ['icon' => '🧱', 'sfx' => 'CRACK!']],
        ['Visitor Counter', '', ['icon' => '🔢', 'sfx' => 'CLICK!']],
        ['Backup', '', ['icon' => '💾', 'sfx' => 'NOOO!', 'good' => 1]],
        ['Security', '', ['icon' => '🛡️', 'sfx' => 'OOPS!', 'good' => 1]],
    ],

    'p2_review' => [
        ['$3-a-month hosting', 'Two thumbs up. I would give more, but I am a server.', ['role' => '512 MB of RAM', 'stars' => 5]],
        ['Hello Dolly', 'I laughed, I cried, I was deleted in the first act.', ['role' => 'plugin, uncredited', 'stars' => 5]],
        ['Google PageSpeed', 'A hundred out of a hundred. We checked twice. Annoying.', ['role' => 'tough critic', 'stars' => 5]],
        ['Homepage Slider', 'The villain was written unfairly. Sliders have feelings.', ['role' => 'five slides, zero clicks', 'stars' => 1]],
        ['A CDN', 'Finally, a sequel that loads faster than the original.', ['role' => 'edge location, everywhere', 'stars' => 5]],
        ['A Figma mockup', 'I look exactly like my Figma file. I have never felt so validated.', ['role' => '1440 px wide', 'stars' => 5]],
    ],

    'p2_price' => [
        ['One hour of Pavel', '', ['price' => '$29', 'real' => 1]],
        ['Zoom consultation, 30 minutes', '', ['price' => '$50', 'real' => 1]],
        ['“Make the logo bigger”', '', ['price' => '$29 × ∞']],
        ['“Just one tiny tweak”', '', ['price' => '1 long exhale']],
        ['“Like Apple, but by Monday”', '', ['price' => 'ha-ha']],
        ['Explaining why 47 plugins is too many', '', ['price' => 'priceless']],
        ['Emergency. Friday. 6 p.m.', '', ['price' => 'cape is at the cleaners']],
    ],

    'p2_faq' => [
        ['Why is there a Version 2?', 'Because Version 1 loaded in 0.9 seconds and Pavel said “we can do better”.'],
        ['Is the trailer real?', 'As real as “unlimited” hosting.'],
        ['Are the numbers real?', 'The ones stamped FACT come from his public Upwork profile. The rest come from our imagination, which has no Job Success score.'],
        ['Can I put a slider on the homepage?', 'You may. Pavel will find out. Pavel always finds out.'],
        ['Does he ever sleep?', 'Only after a backup. Which makes him the only one of us who sleeps well.'],
        ['Is this site on WordPress too?', 'Of course. He would have checked the source.'],
    ],

    // Case files (dramatized, invented clients). before/after = PageSpeed.
    'p2_case' => [
        ['The Curse of the 47 Plugins', 'A bakery website that took longer to load than the bread took to bake. Pavel opened the plugin list, scrolled for a while, and kept scrolling. Forty-one were deleted. Nobody has missed the falling-snow effect.', ['icon' => '🧁', 'tone' => 'pink', 'sfx' => 'CRUNCH!', 'villain' => 'Plugin hoarding', 'time' => 'one afternoon', 'before' => 19, 'after' => 99, 'stat' => 'Plugins removed: 41. Croissant sales: up.']],
        ['Night of the Living Slider', 'It had been deleted twice. It came back twice. Five slides, autoplay, a fade nobody asked for. Pavel replaced it with one honest photo and a button. The slider has not been seen since.', ['icon' => '🧟', 'tone' => 'green', 'sfx' => 'BAM!', 'villain' => 'The Slider', 'time' => '40 minutes', 'before' => 31, 'after' => 98, 'stat' => 'Slides anyone had seen: 1 of 5.']],
        ['The Great Shopify Exodus', 'Four hundred products, one cart, zero patience. Every SKU was carried across to WooCommerce by hand, redirects included. Not a single product was left behind, not even the weird discontinued one.', ['icon' => '📦', 'tone' => 'yellow', 'sfx' => 'CHA-CHING!', 'villain' => 'A migration deadline', 'time' => 'one long week', 'before' => 54, 'after' => 97, 'stat' => 'SKUs moved: 400+. SKUs lost: 0.']],
        ['Malware on Elm Street', 'The homepage was fine. The other 2,000 pages were selling something unspeakable. Backup first, exorcism second, new passwords third. The malware apologised on its way out.', ['icon' => '🧿', 'tone' => 'violet', 'sfx' => 'ZAP!', 'villain' => 'An uninvited script', 'time' => 'one night', 'before' => 8, 'after' => 100, 'stat' => 'Suspicious links removed: all of them.']],
        ['Honey, I Shrunk the Images', 'The hero image weighed fourteen megabytes. It was a photo of a salad. Pavel resized it, compressed it and served it as WebP. The salad looks exactly the same. The site does not.', ['icon' => '🥗', 'tone' => 'cyan', 'sfx' => 'ZOOM!', 'villain' => 'A 14 MB JPEG', 'time' => '25 minutes', 'before' => 12, 'after' => 100, 'stat' => 'Page weight: from 16 MB to 480 KB.']],
        ['The Figma Identity', 'The mockup and the website had not looked alike in years. Pavel rebuilt it in Elementor, section by section, until you could lay one over the other. The designer cried. Happily.', ['icon' => '🎨', 'tone' => 'red', 'sfx' => 'WHOOSH!', 'villain' => 'Creative interpretation', 'time' => 'three days', 'before' => 62, 'after' => 99, 'stat' => 'Pixels out of place: 0.']],
    ],

    // Hero test. s = points for the answer (2 hero, 1 sidekick, 0 villain).
    'p2_quiz' => [
        ['It is Friday, 5:55 p.m. A plugin update appears. You…', '', ['a1' => 'Back up, test on staging, update on Monday.', 's1' => 2, 'a2' => 'Pretend I did not see it.', 's2' => 1, 'a3' => 'Update all. What could possibly happen?', 's3' => 0]],
        ['The client wants a slider with twelve slides.', '', ['a1' => 'Suggest one strong image and a clear button.', 's1' => 2, 'a2' => 'Add it. Cry on the inside.', 's2' => 1, 'a3' => 'Twelve slides, autoplay, and music.', 's3' => 0]],
        ['The website is slow. First move?', '', ['a1' => 'Measure it, then fix the biggest problem.', 's1' => 2, 'a2' => 'Blame the hosting.', 's2' => 1, 'a3' => 'Install a third caching plugin.', 's3' => 0]],
        ['How many plugins is too many?', '', ['a1' => 'When you cannot say what each one does.', 's1' => 2, 'a2' => 'Forty-seven. Specifically forty-seven.', 's2' => 1, 'a3' => 'There is no such thing.', 's3' => 0]],
        ['The hero image is 14 MB.', '', ['a1' => 'Resize, compress, serve WebP.', 's1' => 2, 'a2' => 'Add a loading spinner.', 's2' => 1, 'a3' => 'It is fine. Fibre exists.', 's3' => 0]],
        ['The White Screen of Death appears.', '', ['a1' => 'Restore the backup, then read the logs.', 's1' => 2, 'a2' => 'Refresh forty times.', 's2' => 1, 'a3' => 'Delete wp-config.php, just to be safe.', 's3' => 0]],
    ],

    // Hero test results. min = lowest score for this result.
    'p2_result' => [
        ['Supervillain', 'You are the reason backups exist. Dr. Popup would like to offer you an internship. Please step away from the “Update all” button.', ['min' => 0, 'icon' => '🦹']],
        ['Sidekick', 'Your heart is in the right place. Your hero image is still 14 MB. Carry the cape, watch, learn.', ['min' => 5, 'icon' => '🧑‍🔧']],
        ['Hero in training', 'So close. You take backups and you fear sliders, as you should. One more staging environment and the cape is yours.', ['min' => 9, 'icon' => '🦸']],
        ['You are Pavel', 'A perfect score. Either you are him, or you have read his functions.php. Please log off and go deliver website number 131.', ['min' => 12, 'icon' => '🏆']],
    ],

    // Summon: title = emergency, body = the hero's reply.
    'p2_alarm' => [
        ['My site is slow', 'Stay calm. Do not install another caching plugin. I repeat: do NOT install another caching plugin.', ['icon' => '🐌', 'level' => 55, 'eta' => 'under two seconds, like everything else']],
        ['I clicked “Update all”', 'Step away from the keyboard. Is there a backup? …There is now.', ['icon' => '😱', 'level' => 85, 'eta' => 'already on staging']],
        ['We got hacked', 'Backup first, exorcism second. Then change your passwords. Yes, that one too.', ['icon' => '🧿', 'level' => 100, 'eta' => 'cape on, leaving now']],
        ['The client wants a slider', 'Negotiation team dispatched. Bring coffee. This may take a while.', ['icon' => '🎠', 'level' => 70, 'eta' => 'one deep breath']],
        ['It does not look like the Figma', 'Elementor Vision engaged. Every pixel will be returned to its rightful owner.', ['icon' => '🎨', 'level' => 40, 'eta' => 'pixel by pixel']],
        ['I need a shop by Monday', 'WooCommerce Grip is ready. One question: which Monday?', ['icon' => '🛒', 'level' => 90, 'eta' => 'depends on the Monday']],
    ],

    // End credits: title = role, body = name.
    'p2_credit' => [
        ['Directed by', 'A Backup Taken Just In Time'],
        ['Starring', 'Pavel Popov as Himself'],
        ['Co-starring', 'The Staging Environment'],
        ['The villain', '47 Plugins (uncredited)'],
        ['Stunts', 'Ctrl + Z'],
        ['Music', 'A MIDI File That Autoplayed'],
        ['Visual effects', 'CSS, mostly'],
        ['Catering', 'One Cold Coffee'],
        ['Filmed on location in', 'Dubai, 41°C'],
        ['No sliders were harmed', 'Okay, one. It had it coming.'],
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

// Remove WordPress demo content and anything from an earlier run.
foreach (get_posts(['post_type' => ['post', 'page'], 'posts_per_page' => -1, 'post_status' => 'any', 'fields' => 'ids']) as $id) {
    wp_delete_post($id, true);
}

// Pages. Each slug has its own template in the theme (page-<slug>.php).
$pages = [
    'home'        => 'The Movie',
    'case-files'  => 'Case Files',
    'daily-cache' => 'The Daily Cache',
    'hero-test'   => 'Hero Test',
    'summon'      => 'Summon',
];
$page_ids = [];
foreach ($pages as $slug => $title) {
    $page_ids[$slug] = wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug]);
}

// The Daily Cache: ordinary WordPress posts. First one is the front-page lead.
$news = [
    ['Local Man Takes Backup, Nothing Bad Happens', 'Breaking', '💾', 'The backup, moments before it was not needed.', 'Witnesses describe the scene as “eerily calm”. Experts say this is what happens every time.',
        "DUBAI — In a development that has shocked absolutely no one who knows him, a local WordPress developer took a full backup on Tuesday before touching a client’s website. Nothing bad happened.\n\n“He just… clicked the button, waited, and then started working,” said one witness, a staging environment who asked not to be named. “No drama. No white screen. I have never been so bored in my life.”\n\nExperts confirm the man, identified as Pavel Popov, has done this before every job across 130+ websites. Asked for comment, he said only: “Relax. I took a backup first.”\n\nAt press time the backup remained unused, which sources describe as the entire point."],
    ['Slider Found Alive on Homepage; Authorities Baffled', 'Crime', '🎠', 'Artist’s impression of the suspect. Slides 2 to 5 remain unseen.', 'It was deleted in March. It was deleted again in June. It is back.',
        "A homepage slider previously declared deleted has been found alive and auto-playing on a local business website, officials confirmed this morning.\n\nThe slider, described as “five slides, zero clicks”, was last removed in June. Investigators believe it was reinstalled by a suspect known only as The Nephew, who reportedly “knows HTML”.\n\nNo visitor has ever seen the second slide. Authorities are asking anyone with information to simply not click anything.\n\nThe hero has been notified. The Delete key has been warmed up."],
    ['PageSpeed Hits 100, City Declares Holiday', 'Sport', '🏁', 'The scoreboard. Judges checked twice.', 'A perfect score was recorded at 09:14. Schools remain open, but smugly.',
        "A website in the greater Dubai area scored a perfect 100 on PageSpeed on Wednesday, prompting scenes of restrained celebration.\n\nThe score follows what analysts call “a textbook performance”: images resized, three caching plugins reduced to one, and a hero video politely asked to leave.\n\n“We wanted to find something wrong,” said a spokesperson for the judges. “We could not. A hundred out of a hundred. Annoying.”\n\nThe developer’s own profile lists his results as 98 to 100. The missing two points are believed to be hiding inside a Google Font."],
    ['Client Requests “One Small Change”; Economists Warn of Inflation', 'Business', '📈', 'The small change, shown here at 400% of its original size.', 'The change was described as “tiny”. Markets reacted immediately.',
        "Global markets wobbled on Thursday after a client described an upcoming request as “just one small change”.\n\nThe change — moving a button one pixel to the left, on every page, in every language, by tonight — is expected to take slightly longer than the phrase suggests.\n\nEconomists note that small changes have grown an average of 300% year on year. “There is no such thing as a tiny tweak,” said one. “There is only scope, and the absence of scope.”\n\nThe developer’s rate held steady at $29 an hour."],
    ['Opinion: I Was a Popup. I Regret Everything.', 'Opinion', '🪟', 'The author, pictured before the close button was made visible.', 'I asked a million people to subscribe before they had read a word. I am sorry.',
        "For six years I appeared on a homepage half a second after it loaded. I covered the content. I asked for your email. My close button was four pixels wide and grey on grey.\n\nI told myself I was “driving engagement”. I was driving people to the Back button.\n\nThen a man in a cape opened the plugin list and looked at me for a long time. He did not shout. He just said: “What do you actually do?” I had no answer.\n\nI live on a staging site now. It is quiet. Nobody visits. For the first time, I think that is fair."],
    ['Weather: 41°C in Dubai, 0.9 Seconds Everywhere Else', 'Weather', '☀️', 'Today’s forecast, loaded instantly.', 'Hot and sunny with a light breeze of cached assets from the west.',
        "Today will be hot. Tomorrow will be hot. The website, however, will remain cool, with load times holding at a pleasant 0.9 seconds across all regions.\n\nA front of uncompressed images is moving in from the marketing department this afternoon but is expected to be resized before it reaches the homepage.\n\nThe long-range outlook: sunny, with a 0% chance of downtime and scattered backups."],
];
$when = time();
foreach ($news as $n => [$title, $kicker, $photo, $caption, $excerpt, $body]) {
    $id = wp_insert_post([
        'post_type'    => 'post',
        'post_status'  => 'publish',
        'post_title'   => $title,
        'post_excerpt' => $excerpt,
        'post_content' => str_replace('\\n', "\n", $body),
        'post_date'    => gmdate('Y-m-d H:i:s', $when - $n * 3600 * 7),
    ], true);
    if (is_wp_error($id)) {
        WP_CLI::error($id->get_error_message());
    }
    update_post_meta($id, 'kicker', $kicker);
    update_post_meta($id, 'photo', $photo);
    update_post_meta($id, 'caption', $caption);
}
WP_CLI::log(sprintf('pages: %d, news: %d', count($pages), count($news)));

update_option('blogname', 'Pavel Popov — Version 2');
update_option('blogdescription', 'Cache Me If You Can. A cinematic comic-book parody, made with WordPress.');
update_option('blog_public', 0);
update_option('show_on_front', 'page');
update_option('page_on_front', $page_ids['home']);
update_option('page_for_posts', $page_ids['daily-cache']);
update_option('posts_per_page', 12);

WP_CLI::success('Version 2 seeded.');
