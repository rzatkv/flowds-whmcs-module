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
class="fd-btn fd-btn-refresh" id="fd-refresh-btn"><span class="fd-btn-icon"><?= \WHMCS\Module\Addon\Flowds\Support\Icons::svg('refresh', '', '2.1') ?></span>
<?= $e($L('btn_refresh', 'Refresh', 'به‌روزرسانی')) ?></button></div></div>
<nav class="fd-tabs" role="tablist">
<?php foreach ($tabs as $tab => $label): ?>
<button type="button" role="tab" class="fd-tab fd-tab-<?= $e($tab) ?><?= $tab === $initialTab ? ' fd-active' : '' ?>"
data-tab="<?= $e($tab) ?>"><span class="fd-tab-icon"><svg viewBox="0 0 24 24" fill="none"
stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"
aria-hidden="true"><?= \WHMCS\Module\Addon\Flowds\Support\Icons::path('tab-' . $tab) ?></svg></span><span><?= $e($label) ?></span></button>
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
