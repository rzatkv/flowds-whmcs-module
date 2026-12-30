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

        $autoload = dirname(__DIR__, 4) . '/addons/flowds/vendor/autoload.php';
        if (is_file($autoload)) {
            require_once $autoload;
        }
    }

    /** Whether the shared queue repository is available. */
    public static function queueAvailable(): bool
    {
        return class_exists('WHMCS\\Module\\Addon\\Flowds\\Models\\Queue');
    }

    /** Create the shared queue/link tables when the addon library is present. */
    public static function ensureQueueTables(): void
    {
        if (self::queueAvailable()
            && method_exists('WHMCS\\Module\\Addon\\Flowds\\Models\\Queue', 'ensureTables')) {
            \WHMCS\Module\Addon\Flowds\Models\Queue::ensureTables();
        }
    }

    /** Language of the WHMCS user viewing the module: admin language
     * in admin area, client language in client area. Never a setting. */
    public static function language(): string
    {
        self::load();
        if (class_exists('WHMCS\\Module\\Addon\\Flowds\\Support\\Config')) {
            try {
                return \WHMCS\Module\Addon\Flowds\Support\Config::currentLanguage();
            } catch (\Throwable $e) {
            }
        }
        return 'farsi';
    }
}
