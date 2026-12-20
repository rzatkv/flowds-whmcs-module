<?php
declare(strict_types=1);

namespace WHMCS\Module\Server\Flowds\Support;

/**
 * Bridge to the shared library shipped with the FlowDS addon module
 * (namespace WHMCS\Module\Addon\Flowds). Every access is guarded: when
 * the addon is not installed the module still loads and callers return a
 * clear error string instead of fataling.
 */
final class SharedLibrary
{
    /**
     * Load the addon library through its autoloader, if present.
     * A missing addon is not an error here; api()/missingError() report it.
     */
    public static function load(): void
    {
        $autoload = dirname(__DIR__, 4) . '/addons/flowds/lib/autoload.php';
        if (is_file($autoload)) {
            require_once $autoload;
        }
    }

    /**
     * API client from addon settings, or null when the shared lib / settings are
     * unavailable. Callers turn null into an error string (admin) or a generic
     * message (client area).
     */
    public static function api()
    {        if (!class_exists('WHMCS\\Module\\Addon\\Flowds\\Application\\ApiClient')) {
            return null;
        }
        try {
            $api = \WHMCS\Module\Addon\Flowds\Application\ApiClient::fromSettings();
            return is_object($api) ? $api : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /** Error string shown when the shared addon library is unavailable. */
    public static function missingError()
    {        return 'FlowDS: shared library not found. Install and activate the FlowDS addon module first.';
    }

    /** ISO8601 with +03:30 offset for the API; Jalali is never sent to the API. */
    public static function toIso($date)
    {        if (empty($date)) {
            return null;
        }
        if (class_exists('WHMCS\\Module\\Addon\\Flowds\\Support\\ShamsiDate')
            && method_exists('WHMCS\\Module\\Addon\\Flowds\\Support\\ShamsiDate', 'toIso')) {
            try {
                $iso = \WHMCS\Module\Addon\Flowds\Support\ShamsiDate::toIso($date);
                if (is_string($iso) && $iso !== '') {
                    return $iso;
                }
            } catch (\Throwable $e) {
                // Fall through to the local conversion.
            }
        }
        $ts = strtotime((string) $date);
        if ($ts === false) {
            return null;
        }
        return date('Y-m-d', $ts) . 'T00:00:00+03:30';
    }

    /** Jalali display string for a Gregorian/ISO date; falls back to Y-m-d. */
    public static function jalali($date)
    {        if (empty($date)) {
            return '';
        }
        if (class_exists('WHMCS\\Module\\Addon\\Flowds\\Support\\ShamsiDate')
            && method_exists('WHMCS\\Module\\Addon\\Flowds\\Support\\ShamsiDate', 'formatJalali')) {
            try {
                $formatted = \WHMCS\Module\Addon\Flowds\Support\ShamsiDate::formatJalali($date);
                if (is_string($formatted) && $formatted !== '') {
                    return $formatted;
                }
            } catch (\Throwable $e) {
                // Fall through.
            }
        }
        // Local conversion fallback: Persian UI must never show Gregorian.
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})/', trim((string) $date), $m)
            && checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            list($jy, $jm, $jd) = self::gregorianToJalali((int) $m[1], (int) $m[2], (int) $m[3]);
            return sprintf('%04d/%02d/%02d', $jy, $jm, $jd);
        }
        $ts = strtotime((string) $date);
        if ($ts === false) {
            return (string) $date;
        }
        list($jy, $jm, $jd) = self::gregorianToJalali(
            (int) date('Y', $ts), (int) date('m', $ts), (int) date('d', $ts)
        );
        return sprintf('%04d/%02d/%02d', $jy, $jm, $jd);
    }

    /** Gregorian -> Jalali (arithmetic, verified 2026-12-20 = 1405/09/29). */
    private static function gregorianToJalali(int $gy, int $gm, int $gd): array
    {        $gdm = array(0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334);
        $jy = $gy <= 1600 ? 0 : 979;
        $gy -= $gy <= 1600 ? 621 : 1600;
        $gy2 = $gm > 2 ? $gy + 1 : $gy;
        $days = 365 * $gy + intdiv($gy2 + 3, 4) - intdiv($gy2 + 99, 100)
            + intdiv($gy2 + 399, 400) - 80 + $gd + $gdm[$gm - 1];
        $jy += 33 * intdiv($days, 12053);
        $days %= 12053;
        $jy += 4 * intdiv($days, 1461);
        $days %= 1461;
        if ($days > 365) {
            $jy += intdiv($days - 1, 365);
            $days = ($days - 1) % 365;
        }
        $jm = $days < 186 ? 1 + intdiv($days, 31) : 7 + intdiv($days - 186, 30);
        $jd = 1 + ($days < 186 ? $days % 31 : ($days - 186) % 30);
        return array($jy, $jm, $jd);
    }

    /** Parse a Device/Monitor custom-field value ("12" or "12 - Name") to an id. */
    public static function optionId($value)
    {        if (class_exists('WHMCS\\Module\\Addon\\Flowds\\Application\\FieldService')
            && method_exists('WHMCS\\Module\\Addon\\Flowds\\Application\\FieldService', 'parseOptionId')) {
            try {
                $id = \WHMCS\Module\Addon\Flowds\Application\FieldService::parseOptionId($value);
                if ($id !== null && $id !== '' && (int) $id > 0) {
                    return (int) $id;
                }
            } catch (\Throwable $e) {
                // Fall through to the local parse.
            }
        }
        if (preg_match('/^\s*(\d+)\b/', (string) $value, $m)) {
            return (int) $m[1];
        }
        return null;
    }

    /** Create the shared queue/link tables when the addon library is present. */
    public static function ensureQueueTables(): void
    {
        if (class_exists('WHMCS\\Module\\Addon\\Flowds\\Repository\\QueueRepository')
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
