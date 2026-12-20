<?php
declare(strict_types=1);

namespace WHMCS\Module\Server\FlowdsTraffic\Support;

/**
 * Bridge to the shared library shipped with the FlowDS addon module
 * (namespace WHMCS\Module\Addon\Flowds). Loaded lazily, exactly as
 * before: a missing addon yields a graceful error, never a fatal.
 */
final class SharedLibrary
{
    /** Load the addon library through its autoloader, once, if present. */
    public static function load(): void
    {
        static $loaded = false;
        if ($loaded) {
            return;
        }
        $loaded = true;

        $autoload = dirname(__DIR__, 4) . '/addons/flowds/lib/autoload.php';
        if (is_file($autoload)) {
            require_once $autoload;
        }
    }

    /** Whether the shared queue repository is available. */
    public static function queueAvailable(): bool
    {
        return class_exists('WHMCS\\Module\\Addon\\Flowds\\Repository\\QueueRepository');
    }

    /** Create the shared queue/link tables when the addon library is present. */
    public static function ensureQueueTables(): void
    {
        if (self::queueAvailable()
            && method_exists('WHMCS\\Module\\Addon\\Flowds\\Repository\\QueueRepository', 'ensureTables')) {
            \WHMCS\Module\Addon\Flowds\Repository\QueueRepository::ensureTables();
        }
    }

    /** Module language from addon settings (farsi/english); governs all UI. */
    public static function language(): string
    {
        self::load();
        if (class_exists('WHMCS\\Module\\Addon\\Flowds\\Support\\Config')) {
            try {
                $settings = \WHMCS\Module\Addon\Flowds\Support\Config::settings(null);
                if (!empty($settings['language'])) {
                    return strtolower(trim((string) $settings['language'])) === 'english'
                        ? 'english' : 'farsi';
                }
            } catch (\Throwable $e) {
            }
        }
        return 'farsi';
    }
}
