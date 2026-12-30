<?php
/**
 * FlowDS WHMCS module — Jalali (Shamsi) calendar conversion.
 *
 * Uses the arithmetic Jalali algorithm with the 33-year cycle break
 * points (the jalaali method), exact for the years this module serves.
 * Reference check: 2026-12-20 = 1405/09/29.
 */

namespace WHMCS\Module\Addon\Flowds\Support;

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

final class ShamsiDate
{
    /** Jalali years where the 33-year cycle pattern breaks. */
    private const BREAKS = [
        -61, 9, 38, 199, 426, 686, 756, 818, 1111, 1181, 1210,
        1635, 2060, 2097, 2192, 2262, 2324, 2394, 2456, 3178,
    ];

    /**
     * @return array{0:int,1:int,2:int} [jalaliYear, jalaliMonth, jalaliDay]
     */
    public static function gregorianToJalali(int $gy, int $gm, int $gd): array
    {
        $jdn = self::gregorianToJdn($gy, $gm, $gd);
        return self::jdnToJalali($jdn);
    }

    /**
     * @return array{0:int,1:int,2:int} [gregorianYear, gregorianMonth, gregorianDay]
     */
    public static function jalaliToGregorian(int $jy, int $jm, int $jd): array
    {
        $jdn = self::jalaliToJdn($jy, $jm, $jd);
        return self::jdnToGregorian($jdn);
    }

    /**
     * Format a Gregorian date/datetime ('Y-m-d', 'Y-m-d H:i:s' or ISO8601)
     * as a Jalali 'YYYY/MM/DD' string. Empty or invalid input gives ''.
     */
    public static function formatJalali(string $gregorianDateTime): string
    {
        $value = trim($gregorianDateTime);
        if ($value === '' || !preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $value, $m)) {
            return '';
        }
        $gy = (int) $m[1];
        $gm = (int) $m[2];
        $gd = (int) $m[3];
        if (!checkdate($gm, $gd, $gy)) {
            return '';
        }
        [$jy, $jm, $jd] = self::gregorianToJalali($gy, $gm, $gd);
        return sprintf('%04d/%02d/%02d', $jy, $jm, $jd);
    }

    /**
     * Convert a WHMCS date ('Y-m-d' or 'Y-m-d H:i:s', Asia/Tehran wall
     * time) to ISO8601 with the +03:30 offset the FlowDS API expects.
     * Returns null for empty, zero or invalid dates.
     */
    public static function toIso(string $whmcsDate): ?string
    {
        $value = trim($whmcsDate);
        if ($value === '' || str_starts_with($value, '0000-00-00')) {
            return null;
        }
        if (!preg_match(
            '/^(\d{4})-(\d{2})-(\d{2})(?:[ T](\d{2}):(\d{2})(?::(\d{2}))?)?$/',
            $value,
            $m
        )) {
            return null;
        }
        $year = (int) $m[1];
        $month = (int) $m[2];
        $day = (int) $m[3];
        $hour = isset($m[4]) && $m[4] !== '' ? (int) $m[4] : 0;
        $minute = isset($m[5]) && $m[5] !== '' ? (int) $m[5] : 0;
        $second = isset($m[6]) && $m[6] !== '' ? (int) $m[6] : 0;
        if (!checkdate($month, $day, $year)
            || $hour > 23 || $minute > 59 || $second > 59) {
            return null;
        }
        return sprintf(
            '%04d-%02d-%02dT%02d:%02d:%02d+03:30',
            $year,
            $month,
            $day,
            $hour,
            $minute,
            $second
        );
    }

    // ------------------------------------------------------------------
    // jalaali arithmetic
    // ------------------------------------------------------------------

    /**
     * Division truncating toward zero. The jalaali arithmetic is
     * defined with truncation (not floor) for its negative operands;
     * floor division breaks the conversion.
     */
    private static function div(int $a, int $b): int
    {
        return intdiv($a, $b);
    }

    /** Modulo matching truncating division: a - div(a, b) * b. */
    private static function mod(int $a, int $b): int
    {
        return $a - self::div($a, $b) * $b;
    }

    /**
     * Leap-year / March-day calculation for a Jalali year.
     *
     * @return array{leap:int, gy:int, march:int} leap = years since the
     *         last leap year (0 means $jy itself is leap), gy/march =
     *         Gregorian year and March day of Farvardin 1.
     */
    private static function jalCal(int $jy): array
    {
        $breaks = self::BREAKS;
        $bl = count($breaks);
        $gy = $jy + 621;
        $leapJ = -14;
        $jp = $breaks[0];

        if ($jy < $jp || $jy >= $breaks[$bl - 1]) {
            // Outside the tabulated range; clamp to the nearest break so
            // callers still get a deterministic (approximate) answer.
            $jy = max($jp, min($jy, $breaks[$bl - 1] - 1));
            $gy = $jy + 621;
        }

        $jump = 0;
        for ($i = 1; $i < $bl; $i++) {
            $jm = $breaks[$i];
            $jump = $jm - $jp;
            if ($jy < $jm) {
                break;
            }
            $leapJ += self::div($jump, 33) * 8 + self::div(self::mod($jump, 33), 4);
            $jp = $jm;
        }

        $n = $jy - $jp;
        $leapJ += self::div($n, 33) * 8 + self::div(self::mod($n, 33) + 3, 4);
        if (self::mod($jump, 33) === 4 && $jump - $n === 4) {
            $leapJ += 1;
        }

        $leapG = self::div($gy, 4)
            - self::div((self::div($gy, 100) + 1) * 3, 4)
            - 150;
        $march = 20 + $leapJ - $leapG;

        if ($jump - $n < 6) {
            $n = $n - $jump + self::div($jump + 4, 33) * 33;
        }
        $leap = self::mod(self::mod($n + 1, 33) - 1, 4);
        if ($leap === -1) {
            $leap = 4;
        }

        return ['leap' => $leap, 'gy' => $gy, 'march' => $march];
    }

    private static function gregorianToJdn(int $gy, int $gm, int $gd): int
    {
        $d = self::div(($gy + self::div($gm - 8, 6) + 100100) * 1461, 4)
            + self::div(153 * self::mod($gm + 9, 12) + 2, 5)
            + $gd - 34840408;
        $d = $d - self::div(self::div($gy + 100100 + self::div($gm - 8, 6), 100) * 3, 4) + 752;
        return $d;
    }

    /** @return array{0:int,1:int,2:int} */
    private static function jdnToGregorian(int $jdn): array
    {
        $j = 4 * $jdn + 139361631;
        $j += self::div(self::div(4 * $jdn + 183187720, 146097) * 3, 4) * 4 - 3908;
        $i = self::div(self::mod($j, 1461), 4) * 5 + 308;
        $gd = self::div(self::mod($i, 153), 5) + 1;
        $gm = self::mod(self::div($i, 153), 12) + 1;
        $gy = self::div($j, 1461) - 100100 + self::div(8 - $gm, 6);
        return [$gy, $gm, $gd];
    }

    private static function jalaliToJdn(int $jy, int $jm, int $jd): int
    {
        $r = self::jalCal($jy);
        return self::gregorianToJdn($r['gy'], 3, $r['march'])
            + ($jm - 1) * 31
            - self::div($jm, 7) * ($jm - 7)
            + $jd - 1;
    }

    /** @return array{0:int,1:int,2:int} */
    private static function jdnToJalali(int $jdn): array
    {
        $gy = self::jdnToGregorian($jdn)[0];
        $jy = $gy - 621;
        $r = self::jalCal($jy);
        $jdn1f = self::gregorianToJdn($gy, 3, $r['march']);

        $k = $jdn - $jdn1f;
        if ($k >= 0) {
            if ($k <= 185) {
                return [$jy, 1 + self::div($k, 31), self::mod($k, 31) + 1];
            }
            $k -= 186;
        } else {
            $jy -= 1;
            $k += 179;
            if ($r['leap'] === 1) {
                $k += 1;
            }
        }
        return [$jy, 7 + self::div($k, 30), self::mod($k, 30) + 1];
    }
}
