<?php
/** About tab: centered FlowDS logo, name, version, introduction and features. */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

$fdAboutCards = [
    [
        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"'
            . ' stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
            . '<path d="M3 12h4l3-8 4 16 3-8h4"/></svg>',
        'title' => $L('about_card1_title', 'Live Traffic Monitoring', 'پایش زنده ترافیک'),
        'body' => $L(
            'about_card1_body',
            'Dedicated-server traffic is measured exactly, byte by byte, '
            . 'with no rounding, and shown live in WHMCS.',
            'ترافیک سرور اختصاصی دقیق و بایت‌به‌بایت، بدون هیچ گرد کردنی، '
            . 'اندازه‌گیری و زنده در WHMCS نمایش داده می‌شود.'
        ),
    ],
    [
        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"'
            . ' stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
            . '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>',
        'title' => $L('about_card2_title', 'Always Counting', 'شمارش بدون وقفه'),
        'body' => $L(
            'about_card2_body',
            'Usage keeps accumulating safely in the database, so a gap or '
            . 'a deleted raw file never loses a customer counter.',
            'مصرف مشتری با خیال راحت در دیتابیس جمع می‌شود؛ هیچ وقفه یا '
            . 'حذف فایلی شمارنده مشتری را از بین نمی‌برد.'
        ),
    ],
    [
        'icon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"'
            . ' stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
            . '<path d="M4 7h16M4 12h16M4 17h10"/></svg>',
        'title' => $L('about_card3_title', 'Full WHMCS Integration', 'یکپارچه با WHMCS'),
        'body' => $L(
            'about_card3_body',
            'Dashboard, customers, services, traffic purchases, alerts and '
            . 'product setup, in Persian and English.',
            'داشبورد، مشتریان، سرویس‌ها، خرید ترافیک، هشدارها و تنظیم '
            . 'محصول، به فارسی و انگلیسی.'
        ),
    ],
];
?>
<section class="fd-panel<?= $initialTab === 'about' ? ' fd-active' : '' ?>" data-panel="about">
  <div class="fd-about">
    <div class="fd-about-hero">
      <div class="fd-about-logo"><a href="mailto:rzatkv@icloud.com" title="rzatkv@icloud.com"><?= $logo ?></a></div>
      <h3 class="fd-about-name">FlowDS</h3>
      <p class="fd-about-tagline"><?= $e($L(
          'about_tagline',
          'Dedicated-server traffic management, connected to WHMCS',
          'مدیریت ترافیک سرور اختصاصی، متصل به WHMCS'
      )) ?></p>
      <p class="fd-about-credit"><?= $e($L(
          'about_credit',
          'Designed and developed with ❤️ by Reza Karimi',
          'طراحی و برنامه‌نویسی شده با ❤️ توسط Reza Karimi'
      )) ?></p>
      <span class="fd-about-version">v<?= $e($version) ?></span>
      <p class="fd-about-body"><?= $e($L(
          'about_body',
          'FlowDS is built for calculating, monitoring and selling traffic for dedicated '
          . 'servers and colocation. This WHMCS module connects WHMCS to FlowDS: live '
          . 'dashboard, customers, services, traffic purchases and product field setup, '
          . 'in Persian and English.',
          'FlowDS برای محاسبه، پایش و فروش ترافیک سرورهای اختصاصی و کولوکیشن ساخته شده است. '
          . 'این ماژول WHMCS را به FlowDS وصل می‌کند: داشبورد زنده، مشتریان، سرویس‌ها، '
          . 'خرید ترافیک و تنظیم فیلدهای محصول، به فارسی و انگلیسی.'
      )) ?></p>
    </div>
    <div class="fd-about-grid">
      <?php foreach ($fdAboutCards as $fdCard) { ?>
      <div class="fd-about-card">
        <div class="fd-about-icon"><?= $fdCard['icon'] ?></div>
        <h4><?= $e($fdCard['title']) ?></h4>
        <p><?= $e($fdCard['body']) ?></p>
      </div>
      <?php } ?>
    </div>
    <p class="fd-about-foot"><?= $e($L(
        'about_foot',
        'Made for exact traffic accounting: every byte counted, every customer counter safe.',
        'ساخته شده برای حساب‌وکتاب دقیق ترافیک: هر بایت شمرده می‌شود و شمارنده هر مشتری امن است.'
    )) ?></p>
  </div>
</section>
