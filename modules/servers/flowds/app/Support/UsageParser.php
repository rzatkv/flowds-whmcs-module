<?php
declare(strict_types=1);

namespace WHMCS\Module\Server\Flowds\Support;

/** Normalisation of FlowDS usage payloads for admin and client display. */
final class UsageParser
{
    /**
     * Normalise a usage payload into used/remaining/total GiB + exact percent +
     * status + period. Tolerates GB fields, byte fields and nested wrappers.
     */
    public static function parse($data)
    {        $usage = array(
            'used_gib'      => null,
            'remaining_gib' => null,
            'total_gib'     => null,
            'percent'       => null,
            'status'        => 'unknown',
            'starts_at'     => null,
            'ends_at'       => null,
            'raw'           => is_array($data) ? $data : array(),
        );
        if (!is_array($data)) {
            return $usage;
        }
        foreach (array('usage', 'service', 'data') as $wrap) {
            if (isset($data[$wrap]) && is_array($data[$wrap])
                && (isset($data[$wrap]['used_gb']) || isset($data[$wrap]['used_bytes'])
                    || isset($data[$wrap]['monthly_traffic_gb']) || isset($data[$wrap]['percent']))) {
                $data = array_merge($data, $data[$wrap]);
                break;
            }
        }

        $gib = 1073741824;
        $usedBytes = ApiResult::number($data, array('used_bytes', 'usage_bytes', 'consumed_bytes'));
        $remainingBytes = ApiResult::number($data, array('remaining_bytes'));
        $totalBytes = ApiResult::number($data, array('total_bytes', 'quota_bytes', 'limit_bytes'));

        $usage['used_gib'] = $usedBytes !== null
            ? $usedBytes / $gib
            : ApiResult::number($data, array('used_gb', 'usage_gb', 'consumed_gb', 'traffic_used_gb', 'used'));
        $usage['remaining_gib'] = $remainingBytes !== null
            ? $remainingBytes / $gib
            : ApiResult::number($data, array('remaining_gb', 'traffic_remaining_gb', 'remaining'));
        $usage['total_gib'] = $totalBytes !== null
            ? $totalBytes / $gib
            : ApiResult::number($data, array('total_gb'));
        if ($usage['total_gib'] === null) {
            // Total = monthly + purchased (extra) traffic.
            $monthlyBytes = ApiResult::number($data, array('monthly_traffic_bytes'));
            $monthlyGib = $monthlyBytes !== null ? $monthlyBytes / $gib
                : ApiResult::number($data, array('monthly_traffic_gb', 'quota_gb', 'limit_gb', 'allowance_gb',
                    'total'));
            $extraBytes = ApiResult::number($data, array('extra_traffic_bytes'));
            $extraGib = $extraBytes !== null ? $extraBytes / $gib
                : ApiResult::number($data, array('extra_traffic_gb', 'purchased_gb'));
            if ($monthlyGib !== null) {
                $usage['total_gib'] = $monthlyGib + ($extraGib !== null ? $extraGib : 0);
            } elseif ($extraGib !== null) {
                $usage['total_gib'] = $extraGib;
            }
        }

        if ($usage['total_gib'] === null && $usage['used_gib'] !== null && $usage['remaining_gib'] !== null) {
            $usage['total_gib'] = $usage['used_gib'] + $usage['remaining_gib'];
        }
        if ($usage['remaining_gib'] === null && $usage['total_gib'] !== null && $usage['used_gib'] !== null) {
            $usage['remaining_gib'] = max(0.0, $usage['total_gib'] - $usage['used_gib']);
        }
        if ($usage['used_gib'] === null && $usage['total_gib'] !== null && $usage['remaining_gib'] !== null) {
            $usage['used_gib'] = max(0.0, $usage['total_gib'] - $usage['remaining_gib']);
        }

        $percent = ApiResult::number($data, array('percent', 'usage_percent', 'percent_used', 'percentage',
            'used_percent'));
        if ($percent === null && $usage['used_gib'] !== null && $usage['total_gib'] !== null
            && $usage['total_gib'] > 0) {
            $percent = ($usage['used_gib'] / $usage['total_gib']) * 100;
        }
        $usage['percent'] = $percent !== null ? max(0.0, $percent) : null;

        $statusText = '';
        foreach (array('status', 'state') as $key) {
            if (!empty($data[$key]) && is_string($data[$key])) {
                $statusText = strtolower($data[$key]);
                break;
            }
        }
        if (!empty($data['is_blocked']) || !empty($data['blocked']) || strpos($statusText, 'block') !== false) {
            $usage['status'] = 'blocked';
        } elseif (!empty($data['is_limited']) || !empty($data['limited']) || !empty($data['expiry_blocked'])
            || strpos($statusText, 'limit') !== false) {
            $usage['status'] = 'limited';
        } elseif (strpos($statusText, 'end') !== false || strpos($statusText, 'delet') !== false
            || strpos($statusText, 'terminat') !== false) {
            $usage['status'] = 'ended';
        } elseif ($statusText !== '' || $usage['used_gib'] !== null) {
            $usage['status'] = 'active';
        }

        foreach (array('starts_at', 'period_start', 'start_date', 'started_at') as $key) {
            if (!empty($data[$key]) && is_string($data[$key])) {
                $usage['starts_at'] = $data[$key];
                break;
            }
        }
        foreach (array('ends_at', 'period_end', 'end_date', 'expires_at') as $key) {
            if (!empty($data[$key]) && is_string($data[$key])) {
                $usage['ends_at'] = $data[$key];
                break;
            }
        }

        return $usage;
    }
}
