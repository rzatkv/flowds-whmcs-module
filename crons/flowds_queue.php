<?php
/**
 * FlowDS dedicated traffic-queue cron.
 *
 * CLI (recommended, put this exact line in the server crontab):
 *   * * * * * php -q /path/to/whmcs/crons/flowds_queue.php
 *
 * Web (only with the token shown in the FlowDS module Settings tab):
 *   https://your-whmcs/crons/flowds_queue.php?token=TOKEN
 *
 * Purchases are applied immediately on activation; this cron is only
 * the retry fallback, independent of the WHMCS system cron.
 */
$isCli = PHP_SAPI === 'cli' || PHP_SAPI === 'phpdbg';
$root = dirname(__DIR__);
$init = $root . '/init.php';
if (!is_file($init)) { http_response_code(500); exit("WHMCS init.php not found\n"); }
require_once $init;
$autoload = $root . '/modules/addons/flowds/lib/autoload.php';
if (!is_file($autoload)) { http_response_code(500); exit("FlowDS module not found\n"); }
require_once $autoload;

if (!$isCli) {
    $settings = \WHMCS\Module\Addon\Flowds\Support\Config::settings(null);
    $expected = hash('sha256', (string) ($settings['api_key'] ?? ''));
    $given = isset($_GET['token']) ? (string) $_GET['token'] : '';
    if (empty($settings['api_key']) || !hash_equals($expected, $given)) {
        http_response_code(403); exit("Forbidden\n");
    }
    header('Content-Type: text/plain; charset=utf-8');
}
\WHMCS\Module\Addon\Flowds\Application\QueueService::processCron();
echo "FlowDS queue processed\n";
