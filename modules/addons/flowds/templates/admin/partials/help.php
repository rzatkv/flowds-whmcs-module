<?php
/** Help tab: complete visual guide, styled like the FlowDS panel help. */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}
$fdHelpIcons = [
    'M12 3v10m0 0 4-4m-4 4-4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2',
    'M8 11V8a4 4 0 1 1 8 0v3M6 11h12v10H6zM12 15v2',
    'M5 12.5 10 17.5 19 6.5',
    'M4 5h16M4 12h16M4 19h16M8 5v14M16 5v14',
    'M20 12a8 8 0 1 1-2.3-5.6M20 3v5h-5',
    'M4 6h16M4 12h16M4 18h10M17 15l2 2 4-4',
    'M12 5v14M5 12h14',
    'M4 7h13M4 12h9M4 17h13M18 10l3 2-3 2',
    'M5 12a7 7 0 0 1 12-4.9M19 12a7 7 0 0 1-12 4.9M17 3v4h-4M7 21v-4h4',
    'M4 19V5M4 19h16M8 15l3-4 3 2 4-6',
    'M3 7a2 2 0 0 1 2-2h13a1 1 0 0 1 1 1v2M3 7v10a2 2 0 0 0 2 2h14a1 1 0 0 0 1-1v-8a1 1 0 0 0-1-1H5a2 2 0 0 1-2-2zM16.5 14h.01',
    'M12 4 2.5 20h19zM12 10v4m0 3v.5',
];
$fdHelpMocks = ['terminal','settings','check','table','refresh','settings','plus','queue','cycle','chart','settings','alert'];
?>
<section class="fd-panel<?= $initialTab === 'help' ? ' fd-active' : '' ?>" data-panel="help">
  <div class="fd-help-head">
    <span class="fd-help-head-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M9.5 9.3A2.6 2.6 0 1 1 12 12.4V14m0 3.2v.3"/></svg></span>
    <div>
      <h3><?= $e($L('help_title', 'Setup and Usage Guide', 'راهنمای نصب و استفاده')) ?></h3>
      <p><?= $e($L('help_subtitle', 'A complete visual guide, from installing the module to daily use and troubleshooting.', 'راهنمای تصویری کامل، از نصب ماژول تا استفاده روزانه و رفع اشکال.')) ?></p>
    </div>
  </div>
  <nav class="fd-help-toc" aria-label="<?= $e($L('help_contents', 'Guide contents', 'فهرست راهنما')) ?>">
    <?php foreach ($helpSections as $i => $section): ?>
    <button type="button" class="fd-help-chip" data-fd-help-go="<?= (int) $i ?>">
      <span class="fd-help-chip-num"><?= (int) $i + 1 ?></span><?= $e($section[0]) ?>
    </button>
    <?php endforeach; ?>
  </nav>
  <?php foreach ($helpSections as $i => $section): ?>
  <article class="fd-help-card" id="fd-help-<?= (int) $i ?>">
    <h4>
      <span class="fd-help-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="<?= $e($fdHelpIcons[$i] ?? $fdHelpIcons[0]) ?>"/></svg></span>
      <?= $e($section[0]) ?>
    </h4>
    <div class="fd-help-grid">
      <div class="fd-help-body">
        <?php
        // Split on the numbered steps only, in sequence (1, 2, 3 ...),
        // so a parenthesised number inside a step never breaks it.
        $bodyText = trim($section[1]);
        $parts = [$bodyText];
        if (preg_match_all('/(?:^|\s)([0-9]+|[۰-۹]+)[\)）]\s/u', $bodyText, $mm, PREG_OFFSET_CAPTURE)) {
            $faDigits = ['۰'=>0,'۱'=>1,'۲'=>2,'۳'=>3,'۴'=>4,'۵'=>5,'۶'=>6,'۷'=>7,'۸'=>8,'۹'=>9];
            $starts = []; $expect = 1;
            foreach ($mm[1] as $idx => $cap) {
                $num = 0;
                foreach (preg_split('//u', $cap[0], -1, PREG_SPLIT_NO_EMPTY) as $ch) {
                    $num = $num * 10 + ($faDigits[$ch] ?? (int) $ch);
                }
                if ($num === $expect) { $starts[] = $mm[0][$idx][1]; $expect++; }
            }
            if (count($starts) > 1) {
                $parts = [];
                foreach ($starts as $si => $start) {
                    $end = $starts[$si + 1] ?? strlen($bodyText);
                    $parts[] = substr($bodyText, $start, $end - $start);
                }
            }
        }
        if (count($parts) > 1):
            foreach ($parts as $part):
                $part = trim($part);
                if ($part === '') { continue; }
        ?>
        <p class="fd-help-step"><span><?= $e($part) ?></span></p>
        <?php endforeach; else: ?>
        <p class="fd-help-step"><span><?= $e($section[1]) ?></span></p>
        <?php endif; ?>
      </div>
      <div class="fd-help-mock fd-help-mock-<?= $e($fdHelpMocks[$i] ?? 'chart') ?>" aria-hidden="true">
        <?php if (($fdHelpMocks[$i] ?? '') === 'terminal'): ?>
          <div class="fd-mock-term" dir="ltr"><span>$ unzip flowds-whmcs-module.zip</span><span>modules/addons/flowds</span><span>modules/servers/flowds</span><span>includes/hooks/flowds.php</span></div>
        <?php elseif (($fdHelpMocks[$i] ?? '') === 'chart'): ?>
          <svg viewBox="0 0 320 130"><defs><linearGradient id="fdhg<?= (int) $i ?>" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#38bdf8" stop-opacity=".45"/><stop offset="1" stop-color="#2563eb" stop-opacity=".03"/></linearGradient></defs><path d="M8 102 55 84 102 92 149 58 196 70 243 36 312 22 L312 118 L8 118 Z" fill="url(#fdhg<?= (int) $i ?>)"/><polyline points="8,102 55,84 102,92 149,58 196,70 243,36 312,22" fill="none" stroke="#0284c7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <?php elseif (($fdHelpMocks[$i] ?? '') === 'table'): ?>
          <div class="fd-mock-rows"><i></i><i></i><i></i><i></i><i></i><i></i></div>
        <?php elseif (($fdHelpMocks[$i] ?? '') === 'check'): ?>
          <div class="fd-mock-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 12.5 9.5 17.5 19.5 6.5"/></svg></div>
          <div class="fd-mock-bars"><i style="width:72%"></i><i style="width:52%"></i></div>
        <?php else: ?>
          <div class="fd-mock-toggles"><span></span><span></span><span></span></div>
          <div class="fd-mock-bars"><i style="width:82%"></i><i style="width:64%"></i><i style="width:44%"></i></div>
        <?php endif; ?>
      </div>
    </div>
  </article>
  <?php endforeach; ?>
</section>
<script>
(function(){var root=document.querySelector('.flowds-admin');if(!root||root.getAttribute('data-fd-help-ready'))return;root.setAttribute('data-fd-help-ready','1');
root.querySelectorAll('[data-fd-help-go]').forEach(function(b){b.addEventListener('click',function(){var el=document.getElementById('fd-help-'+b.getAttribute('data-fd-help-go'));if(el)el.scrollIntoView({behavior:'smooth',block:'start'});});});})();
</script>
