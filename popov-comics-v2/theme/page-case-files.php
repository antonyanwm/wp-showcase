<?php
get_header();
p2_banner('Spin-off #1 · the detective one', 'Case Files', 'Six websites walked into his inbox. Six walked out faster. Dramatized: the clients are invented, the methods are real.', 'cyan');
$cases = p2_items('p2_case');
?>
<section class="section cases">
  <div class="wrap">
    <?php foreach ($cases as $i => $c) :
        $before = max(0, min(100, (int) p2_meta($c, 'before')));
        $after  = max(0, min(100, (int) p2_meta($c, 'after'))); ?>
      <article class="case reveal" data-fx="<?php echo $i % 2 ? 'right' : 'left'; ?>">
        <div class="case-cover tone-<?php echo esc_attr(p2_meta($c, 'tone') ?: 'cyan'); ?>">
          <span class="issue">Case #<?php echo str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT); ?></span>
          <div class="case-ico" aria-hidden="true"><?php echo esc_html(p2_meta($c, 'icon')); ?></div>
          <span class="sfx"><?php echo esc_html(p2_meta($c, 'sfx')); ?></span>
        </div>
        <div class="panel case-body">
          <h2><?php echo esc_html($c->post_title); ?></h2>
          <p class="case-meta"><b>Villain:</b> <?php echo esc_html(p2_meta($c, 'villain')); ?> <span>·</span> <b>Time to fix:</b> <?php echo esc_html(p2_meta($c, 'time')); ?></p>
          <p><?php echo p2_text($c); ?></p>
          <div class="ba">
            <div class="ba-row"><span class="ba-label">Before</span>
              <div class="meter threat" role="img" aria-label="PageSpeed before: <?php echo $before; ?>"><i style="--to:<?php echo $before; ?>%"></i><span data-count><?php echo $before; ?></span></div>
            </div>
            <div class="ba-row"><span class="ba-label">After</span>
              <div class="meter" role="img" aria-label="PageSpeed after: <?php echo $after; ?>"><i style="--to:<?php echo $after; ?>%"></i><span data-count><?php echo $after; ?></span></div>
            </div>
          </div>
          <p class="case-stat"><?php echo esc_html(p2_meta($c, 'stat')); ?></p>
          <span class="closed" aria-hidden="true">Case closed</span>
        </div>
      </article>
    <?php endforeach; ?>
    <div class="panel next-up reveal" data-fx="slam">
      <span>Got a case of your own?</span>
      <a class="btn red" href="<?php echo esc_url(p2_link('summon')); ?>">Light the signal</a>
    </div>
  </div>
</section>
<?php get_footer(); ?>
