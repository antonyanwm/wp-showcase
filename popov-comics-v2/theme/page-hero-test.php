<?php
get_header();
p2_banner('Spin-off #3 · the interactive one', 'Hero Test', 'Six questions stand between you and a cape. Answer honestly. Pavel will know.', 'pink');

$questions = array_map(function ($q) {
    $answers = [];
    for ($n = 1; $n <= 3; $n++) {
        $text = p2_meta($q, 'a' . $n);
        if ($text !== '') {
            $answers[] = ['t' => $text, 's' => (int) p2_meta($q, 's' . $n)];
        }
    }
    return ['q' => $q->post_title, 'a' => $answers];
}, p2_items('p2_quiz'));

$results = array_map(function ($r) {
    return [
        'min'   => (int) p2_meta($r, 'min'),
        'title' => $r->post_title,
        'text'  => wp_strip_all_tags($r->post_content),
        'icon'  => p2_meta($r, 'icon'),
    ];
}, p2_items('p2_result'));
?>
<section class="section quiz-sec">
  <div class="wrap narrow">
    <div class="panel quiz" id="quiz">
      <div class="quiz-top">
        <span id="q-step">Question 1 / <?php echo count($questions); ?></span>
        <div class="meter in"><i id="q-bar"></i></div>
      </div>
      <div class="quiz-body" id="q-body" aria-live="polite">
        <noscript><p>The test needs JavaScript. The short version: take a backup.</p></noscript>
      </div>
    </div>
    <script type="application/json" id="quiz-data"><?php
      echo wp_json_encode(['questions' => $questions, 'results' => $results, 'summon' => p2_link('summon')]);
    ?></script>
  </div>
</section>
<?php get_footer(); ?>
