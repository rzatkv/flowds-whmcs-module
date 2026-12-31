<?php
declare(strict_types=1);

namespace WHMCS\Module\Addon\Flowds\Support;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

/**
 * The one shared traffic display formatter for every FlowDS WHMCS
 * surface (admin addon, client area, traffic addon, admin service tab).
 *
 * Display only — it never feeds a calculation. The input is the GB
 * value the module already works with (the number admins enter and
 * the API reports as *_gb); it is auto-scaled decimally by 1000 over
 * B / KB / MB / GB / TB / PB, so 3000 GB renders as 3 TB and
 * 1000 GB as 1 TB. At most two decimals, trailing zeros trimmed.
 *
 * The number always comes before the unit in reading order:
 * «100 گیگابایت», «10 مگابایت», «1 بایت» / "10 GB", "100 MB", "1 B".
 * Arabic-script units are wrapped in an RTL isolate (U+2067) and
 * Latin units in an LTR isolate (U+2066): an LTR isolate around a
 * Persian unit puts the unit first in RTL reading order
 * («گیگابایت 10»), while the RTL isolate keeps the number first in
 * HTML, canvas and plain text alike.
 */
final class TrafficFormat
{
    /** Unit labels low to high: B, KB, MB, GB, TB, PB. */
    public static function units(string $language): array
    {
        if (strtolower(trim($language)) === 'english') {
            return array('B', 'KB', 'MB', 'GB', 'TB', 'PB');
        }
        return array('بایت', 'کیلوبایت', 'مگابایت', 'گیگابایت', 'ترابایت', 'پتابایت');
    }

    /** Format a GB value in the given module language (farsi/english). */
    public static function formatGb($gb, string $language = 'farsi'): string
    {
        return self::formatGbWithUnits($gb, self::units($language));
    }

    /**
     * Format a GB value with explicit unit labels.
     *
     * @param mixed $gb    GB value (numeric); null/non-numeric renders —
     * @param array $units Six labels [B, KB, MB, GB, TB, PB]; a legacy
     *                     three-label [GB, MB, B] list is also accepted
     *                     and completed from its script.
     */
    public static function formatGbWithUnits($gb, array $units): string
    {
        if ($gb === null || !is_numeric($gb)) {
            return '—';
        }
        $units = self::normaliseUnits($units);
        $value = (float) $gb;
        $index = 3; // GB
        while (abs($value) >= 1000 && $index < 5) {
            $value /= 1000;
            $index++;
        }
        while ($value != 0.0 && abs($value) < 1 && $index > 0) {
            $value *= 1000;
            $index--;
        }
        // Rounding to two decimals can cross the next threshold
        // (999.999 GB -> 1000 GB); scale once more so it reads 1 TB.
        if (abs(round($value, 2)) >= 1000 && $index < 5) {
            $value = round($value, 2) / 1000;
            $index++;
        }
        $number = number_format(round($value, 2), 2, '.', ',');
        if (strpos($number, '.') !== false) {
            $number = rtrim(rtrim($number, '0'), '.');
        }
        if ($number === '-0') {
            $number = '0';
        }
        $unit = $units[$index];
        // Isolate in the unit's own direction: RTL for Arabic-script
        // units («10 گیگابایت» read right-to-left, number first),
        // LTR for Latin units ("10 GB").
        $open = preg_match('/\p{Arabic}|\p{Hebrew}/u', $unit)
            ? "\xE2\x81\xA7" : "\xE2\x81\xA6";
        return $open . $number . ' ' . $unit . "\xE2\x81\xA9";
    }

    /** Complete a legacy [GB, MB, B] label list to the six-unit ladder. */
    private static function normaliseUnits(array $units): array
    {
        $units = array_values($units);
        if (count($units) >= 6) {
            return array_slice($units, 0, 6);
        }
        $fallback = self::units(
            isset($units[0]) && preg_match('/\p{Arabic}/u', (string) $units[0])
                ? 'farsi' : 'english'
        );
        if (count($units) === 3) {
            // Legacy order was [GB, MB, B].
            $fallback[3] = $units[0];
            $fallback[2] = $units[1];
            $fallback[0] = $units[2];
        }
        return $fallback;
    }
}
