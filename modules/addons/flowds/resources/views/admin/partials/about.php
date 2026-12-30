<?php
/** About tab: FlowDS logo, name, version and a short introduction. */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}
?>
<section class="fd-panel<?= $initialTab === 'about' ? ' fd-active' : '' ?>" data-panel="about">
  <div class="fd-box" style="text-align:center;padding:32px 20px">
    <div class="fd-logo" style="justify-content:center"><?= $logo ?></div>
    <h3><?= $e($L('about_title', 'About FlowDS', 'درباره FlowDS')) ?></h3>
    <p><strong>FlowDS</strong> &middot; v<?= $e($version) ?></p>
    <p><?= $e($L(
        'about_body',
        'FlowDS is a dedicated-server traffic management panel. This WHMCS module connects WHMCS to '
        . 'FlowDS: live dashboard, customers, services, traffic purchases and product field setup, '
        . 'in Persian and English.',
        'FlowDS پنل مدیریت ترافیک سرور اختصاصی است. این ماژول WHMCS را به FlowDS وصل می‌کند: داشبورد '
        . 'زنده، مشتریان، سرویس‌ها، خرید ترافیک و تنظیم فیلدهای محصول، به فارسی و انگلیسی.'
    )) ?></p>
  </div>
</section>
