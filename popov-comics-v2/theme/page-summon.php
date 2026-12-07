<?php
get_header();
$profile = p2_profile_url();
$alarms  = p2_items('p2_alarm');
?>
<section class="signal" id="signal">
  <div class="signal-sky" aria-hidden="true">
    <div class="stars-sky"></div>
    <div class="beam"></div>
    <div class="disc"><span>W</span></div>
    <div class="roofs"></div>
  </div>
  <div class="wrap">
    <span class="caption tilt-l">Spin-off #4 · the one with the searchlight</span>
    <h1 data-letters>The Popov Signal</h1>
    <p>When a website is in trouble, the city lights up a giant W. Pick your emergency below and watch the sky.</p>
  </div>
</section>

<section class="section summon">
  <div class="wrap">
    <?php p2_head('01', 'What’s the emergency?', 'Choose one. Help is dispatched immediately. Emotionally, at least.'); ?>
    <div class="summon-grid">
      <div class="alarms" role="group" aria-label="Emergencies">
        <?php foreach ($alarms as $i => $a) : ?>
          <button class="alarm reveal" data-fx="left" style="--i:<?php echo (int) $i; ?>" type="button" aria-pressed="false"
            data-reply="<?php echo esc_attr(wp_strip_all_tags($a->post_content)); ?>"
            data-level="<?php echo esc_attr(max(0, min(100, (int) p2_meta($a, 'level')))); ?>"
            data-eta="<?php echo esc_attr(p2_meta($a, 'eta')); ?>">
            <span class="alarm-ico" aria-hidden="true"><?php echo esc_html(p2_meta($a, 'icon')); ?></span>
            <span><?php echo esc_html($a->post_title); ?></span>
          </button>
        <?php endforeach; ?>
      </div>
      <div class="panel dispatch reveal" data-fx="right" id="dispatch">
        <?php get_template_part('parts/hero', null, ['class' => 'dispatch-fig']); ?>
        <div class="dispatch-main">
          <span class="clap"><i></i>Dispatch</span>
          <div class="bubble dispatch-bubble" aria-live="polite"><span id="dispatch-text">Standing by. Cape ironed. Backup taken.</span><i class="caret" aria-hidden="true"></i></div>
          <div class="dispatch-row">
            <span>Severity</span>
            <div class="meter threat in" id="dispatch-meter"><i style="--to:0%"></i><span id="dispatch-level">0</span></div>
          </div>
          <p class="dispatch-eta">ETA: <b id="dispatch-eta">whenever you’re ready</b></p>
        </div>
      </div>
    </div>

    <div class="panel real-rating reveal" data-fx="slam">
      <b>$29</b>
      <span>The part that is not a joke: one hour of the real Pavel costs $29 on Upwork, a 30-minute Zoom consultation is $50, and his rating is 5.0.</span>
      <a class="btn red" href="<?php echo esc_url($profile); ?>" target="_blank" rel="noopener">Summon for real ↗</a>
    </div>
  </div>
</section>
<?php get_footer(); ?>
