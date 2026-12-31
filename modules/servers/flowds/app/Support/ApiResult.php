<?php
declare(strict_types=1);

namespace WHMCS\Module\Server\Flowds\Support;

/**
 * Helpers for the shared library's result arrays
 * (['ok' => bool, 'status' => int, 'data' => mixed, 'error' => mixed])
 * and for tolerant extraction of values from API payloads.
 */
final class ApiResult
{
    /** Result arrays from the lib: ['ok' => bool, 'status' => int, 'data' => mixed, 'error' => mixed]. */
    public static function ok($result)
    {        return is_array($result) && !empty($result['ok']);
    }

    /** Human-readable error from a lib result, keeping the real API message. */
    public static function error($result, $fallback = 'Unknown FlowDS API error')
    {        if (is_array($result)) {
            $error = isset($result['error']) ? $result['error'] : null;
            if (is_string($error) && trim($error) !== '') {
                return trim($error);
            }
            if (is_array($error) && !empty($error)) {
                $parts = array();
                array_walk_recursive($error, function ($value, $key) use (&$parts) {
                    if (is_scalar($value) && trim((string) $value) !== '') {
                        $parts[] = (is_string($key) ? $key . ': ' : '') . $value;
                    }
                });
                if (!empty($parts)) {
                    return implode('; ', $parts);
                }
            }
            if (isset($result['data']) && is_array($result['data'])) {
                foreach (array('detail', 'message', 'error') as $key) {
                    if (!empty($result['data'][$key]) && is_string($result['data'][$key])) {
                        return $result['data'][$key];
                    }
                }
            }
            if (!empty($result['status'])) {
                return $fallback . ' (HTTP ' . (int) $result['status'] . ')';
            }
        }
        return $fallback;
    }

    public static function data($result)
    {        return (is_array($result) && isset($result['data'])) ? $result['data'] : null;
    }

    /**
     * Call an API method, tolerating the two plausible signatures for the
     * list-style endpoints (associative params array vs positional arguments).
     * Only signature errors trigger the fallback; real API errors do not.
     */
    public static function call($api, $method, array $argSets)
    {        $last = null;
        foreach ($argSets as $args) {
            try {
                return call_user_func_array(array($api, $method), $args);
            } catch (\ArgumentCountError $e) {
                $last = $e;
            } catch (\TypeError $e) {
                $last = $e;
            }
        }
        throw $last ?: new \RuntimeException('FlowDS API call failed: ' . $method);
    }

    /** First numeric value among alias keys, or null. */
    public static function number(array $data, array $keys)
    {        foreach ($keys as $key) {
            if (isset($data[$key]) && is_numeric($data[$key])) {
                return (float) $data[$key];
            }
        }
        return null;
    }

    /** Exact-looking number for display: 2 decimals, trailing zeros trimmed. */
    public static function formatNumber($value)
    {        if ($value === null || !is_numeric($value)) {
            return '—';
        }
        $formatted = number_format((float) $value, 2, '.', ',');
        if (strpos($formatted, '.') !== false) {
            $formatted = rtrim(rtrim($formatted, '0'), '.');
        }
        return $formatted === '-0' ? '0' : $formatted;
    }


    /**
     * Traffic display from a GB value, via the one shared formatter
     * (addon lib Support\TrafficFormat): decimal auto-scale by 1000
     * over B/KB/MB/GB/TB/PB, number before unit in reading order.
     * $units is the six labels [B, KB, MB, GB, TB, PB] (a legacy
     * [GB, MB, B] list still works). Display only, never calculation.
     */
    public static function formatTraffic($gb, array $units)
    {        SharedLibrary::load();
        if (class_exists('WHMCS\\Module\\Addon\\Flowds\\Support\\TrafficFormat')) {
            return \WHMCS\Module\Addon\Flowds\Support\TrafficFormat::formatGbWithUnits($gb, $units);
        }
        // Addon lib missing: keep the value readable, never fatal.
        if ($gb === null || !is_numeric($gb)) {
            return '—';
        }
        $unit = isset($units[3]) ? $units[3] : 'GB';
        $open = preg_match('/\p{Arabic}|\p{Hebrew}/u', (string) $unit)
            ? "\xE2\x81\xA7" : "\xE2\x81\xA6";
        return $open . self::formatNumber($gb) . ' ' . $unit . "\xE2\x81\xA9";
    }

    /** Six unit labels [B, KB, MB, GB, TB, PB] for a module language. */
    public static function trafficUnits($language)
    {        SharedLibrary::load();
        if (class_exists('WHMCS\\Module\\Addon\\Flowds\\Support\\TrafficFormat')) {
            return \WHMCS\Module\Addon\Flowds\Support\TrafficFormat::units((string) $language);
        }
        return strtolower((string) $language) === 'english'
            ? array('B', 'KB', 'MB', 'GB', 'TB', 'PB')
            : array('بایت', 'کیلوبایت', 'مگابایت', 'گیگابایت', 'ترابایت', 'پتابایت');
    }

    /** Extract a plain list from the shapes list endpoints return. */
    public static function listItems($data)
    {        if (!is_array($data)) {
            return array();
        }
        foreach (array('results', 'data', 'items', 'purchases', 'points') as $key) {
            if (isset($data[$key]) && is_array($data[$key])) {
                return array_values($data[$key]);
            }
        }
        // Already a list?
        $isList = true;
        foreach (array_keys($data) as $key) {
            if (!is_int($key)) {
                $isList = false;
                break;
            }
        }
        return $isList ? array_values($data) : array();
    }
}
