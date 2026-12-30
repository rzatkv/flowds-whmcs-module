<?php
/**
 * FlowDS admin page shell: header, tabs and the six tab panels.
 * Assets are inlined (module files are not reliably web-accessible)
 * and only ever output on this module page.
 *
 * @var \WHMCS\Module\Addon\Flowds\View\View $view
 * @var callable $e HTML escaper
 * @var callable $L Translator shortcut: $L(key, english, farsi)
 * @var string $dir rtl|ltr
 * @var string $language farsi|english
 * @var string $moduleLink
 * @var string $token
 * @var int $refreshMinutes
 * @var string $initialTab
 * @var string $version
 * @var string $css
 * @var string $js
 * @var string $logo Sanitised inline SVG (or fallback span)
 * @var string $i18nJson
 * @var array<string,string> $tabs tab key => label
 * @var array $partialData Shared data for the tab partials
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

$fdTabIcons = [
    'dashboard' => '<rect x="3" y="3" width="7" height="9" rx="1.5"/>'
        . '<rect x="14" y="3" width="7" height="5" rx="1.5"/>'
        . '<rect x="14" y="12" width="7" height="9" rx="1.5"/>'
        . '<rect x="3" y="16" width="7" height="5" rx="1.5"/>',
    'customers' => '<circle cx="9" cy="8" r="3.5"/>'
        . '<path d="M3 20c0-3.3 2.7-5.5 6-5.5s6 2.2 6 5.5"/>'
        . '<path d="M16 5.2a3.5 3.5 0 0 1 0 6.1M18.5 15c1.7.8 2.5 2.4 2.5 5"/>',
    'services' => '<rect x="3" y="4" width="18" height="7" rx="2"/>'
        . '<rect x="3" y="13" width="18" height="7" rx="2"/>'
        . '<circle cx="7" cy="7.5" r="1" fill="currentColor"/>'
        . '<circle cx="7" cy="16.5" r="1" fill="currentColor"/>',
    'settings' => '<circle cx="12" cy="12" r="3.2"/>'
        . '<path d="M12 2.8v3M12 18.2v3M2.8 12h3M18.2 12h3'
        . 'M5.5 5.5l2.1 2.1M16.4 16.4l2.1 2.1M18.5 5.5l-2.1 2.1'
        . 'M7.6 16.4l-2.1 2.1"/>',
    'purchases' => '<path d="M3 4h2l2.4 12.2a1.8 1.8 0 0 0 1.8 1.4h8.9'
        . 'a1.8 1.8 0 0 0 1.8-1.4L21.5 8H6"/>'
        . '<circle cx="9.5" cy="21" r="1.3" fill="currentColor"/>'
        . '<circle cx="17.5" cy="21" r="1.3" fill="currentColor"/>',
    'help' => '<path d="M5 4.5A1.5 1.5 0 0 1 6.5 3H19v15H6.5'
        . 'A1.5 1.5 0 0 0 5 19.5z"/><path d="M5 18V4.5"/>'
        . '<path d="M9.5 8h6M9.5 11.5h4"/>',
    'about' => '<circle cx="12" cy="12" r="9"/>'
        . '<path d="M12 11v5.5"/><circle cx="12" cy="7.8" r="1.2"'
        . ' fill="currentColor" stroke="none"/>',
];
?>
<div class="flowds-admin" dir="<?= $e($dir) ?>" lang="<?= $language === 'farsi' ? 'fa' : 'en' ?>"
data-modulelink="<?= $e($moduleLink) ?>" data-token="<?= $e($token) ?>"
data-refresh-minutes="<?= (int) $refreshMinutes ?>" data-language="<?= $e($language) ?>"
data-initial-tab="<?= $e($initialTab) ?>">
<?php if ($css !== ''): ?>
<style><?= $css ?></style>
<?php endif; ?>
<script type="application/json" class="fd-i18n"><?= $i18nJson ?></script>
<div class="fd-head"><div class="fd-logo"><?= $logo ?></div><div class="fd-title"><h2>
<?= $e($L('page_title', 'FlowDS Management', 'مدیریت FlowDS')) ?></h2><p><?= $e($L(
'module_subtitle', 'Dedicated server traffic management',
'مدیریت ترافیک سرورهای اختصاصی')) ?> &middot; v<?= $e($version) ?></p></div><div class="fd-head-actions"><span
class="fd-updated" id="fd-updated"><span class="fd-live-dot" id="fd-live-dot"></span><?= $e($L('last_refresh',
'Last Refresh', 'آخرین به‌روزرسانی')) ?>: —</span><button type="button"
class="fd-btn fd-btn-refresh" id="fd-refresh-btn"><span class="fd-btn-icon"><svg
viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"
stroke-linejoin="round" aria-hidden="true">
<path d="M20.5 12a8.5 8.5 0 1 1-2.5-6"/><path
d="M20.8 3.5v4.2h-4.2"/></svg></span>
<?= $e($L('btn_refresh', 'Refresh', 'به‌روزرسانی')) ?></button></div></div>
<nav class="fd-tabs" role="tablist">
<?php foreach ($tabs as $tab => $label): ?>
<button type="button" role="tab" class="fd-tab fd-tab-<?= $e($tab) ?><?= $tab === $initialTab ? ' fd-active' : '' ?>"
data-tab="<?= $e($tab) ?>"><span class="fd-tab-icon"><svg viewBox="0 0 24 24" fill="none"
stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"
aria-hidden="true"><?= $fdTabIcons[$tab] ?? '' ?></svg></span><span><?= $e($label) ?></span></button>
<?php endforeach; ?>
</nav>
<div class="fd-alert" id="fd-alert" role="alert"></div>
<?= $view->partial('dashboard', $partialData) ?>
<?= $view->partial('customers', $partialData) ?>
<?= $view->partial('services', $partialData) ?>
<?= $view->partial('settings', $partialData) ?>
<?= $view->partial('purchases', $partialData) ?>
<?= $view->partial('help', $partialData) ?>
<?= $view->partial('about', $partialData) ?>
<div class="fd-toast" id="fd-toast" role="status" aria-live="polite"></div>
</div>
<?php if ($js !== ''): ?>
<script><?= $js ?></script>
<?php endif; ?>
