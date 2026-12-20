<?php
/** Help tab: setup and usage guide sections. */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}
?>
<section class="fd-panel<?= $initialTab === 'help' ? ' fd-active' : '' ?>" data-panel="help">
<div class="fd-box fd-help"><h3><?= $e($L('help_title', 'Setup and Usage Guide', 'راهنمای نصب و استفاده')) ?></h3><ol>
<?php foreach ($helpSections as $section): ?>
<li><strong><?= $e($section[0]) ?></strong><span><?= $e($section[1]) ?></span></li>
<?php endforeach; ?>
</ol></div>
</section>
