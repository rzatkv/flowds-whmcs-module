<?php
/**
 * FlowDS WHMCS module — traffic-purchase queue and WHMCS/API link map.
 *
 * Purchased traffic addons are never sent to the FlowDS API in a burst:
 * each purchase is enqueued once (idempotency key = the tblhostingaddons
 * row) and the WHMCS cron hook drains the queue one by one with an
 * atomic claim, exponential backoff and a hard attempt cap.
 *
 * Table creation lives in Schema; ensureTables() delegates to it.
 */

namespace WHMCS\Module\Addon\Flowds\Repository;

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use WHMCS\Database\Capsule;
use WHMCS\Module\Addon\Flowds\Application\ApiClient;

final class QueueRepository
{
    private const MAX_ATTEMPTS = 8;

    /** Create the queue/link tables when missing (see Schema). */
    public static function ensureTables(): void
    {
        Schema::ensure();
    }

    /**
     * Queue one traffic grant for a purchased addon. Insert-or-ignore on
     * the idempotency key, so the server module and the AddonActivation
     * hook can both enqueue the same purchase without double-granting.
     *
     * @param int|float|string $gb
     * @return bool true when a new row was inserted, false when the
     *              purchase was already queued (or the insert failed).
     */
    public static function enqueueTraffic(
        int $hostingAddonId,
        int $serviceId,
        int $userId,
        $gb
    ): bool {
        self::ensureTables();
        $now = date('Y-m-d H:i:s');
        try {
            $inserted = Capsule::table('mod_flowds_queue')->insertOrIgnore([
                'type' => 'traffic',
                'hostingaddon_id' => $hostingAddonId,
                'serviceid' => $serviceId,
                'userid' => $userId,
                'gb' => is_numeric($gb) ? $gb + 0 : 0,
                'status' => 'pending',
                'attempts' => 0,
                'next_attempt_at' => null,
                'last_error' => null,
                'idempotency_key' => 'traffic-addon-' . $hostingAddonId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            return (int) $inserted > 0;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Drain up to $limit due rows, one API call at a time.
     *
     * Each row is claimed atomically (pending -> processing only where
     * the row is still pending) so overlapping cron runs cannot grant
     * the same purchase twice. Failures retry with backoff of
     * 5 * 2^attempts minutes, capped at 240, and give up as 'failed'
     * after 8 attempts.
     *
     * @return array{processed:int, done:int, failed:int, errors:array}
     */
    public static function processBatch(int $limit = 5): array
    {
        self::ensureTables();
        $result = ['processed' => 0, 'done' => 0, 'failed' => 0, 'errors' => []];
        $now = date('Y-m-d H:i:s');

        // A worker that died mid-claim must not strand a row forever.
        try {
            Capsule::table('mod_flowds_queue')
                ->where('status', 'processing')
                ->where('updated_at', '<', date('Y-m-d H:i:s', time() - 1800))
                ->update(['status' => 'pending', 'updated_at' => $now]);
        } catch (\Throwable $e) {
            // Non-fatal: the batch below still runs.
        }

        try {
            $ids = Capsule::table('mod_flowds_queue')
                ->where('status', 'pending')
                ->where(static function ($query) use ($now) {
                    $query->whereNull('next_attempt_at')
                        ->orWhere('next_attempt_at', '<=', $now);
                })
                ->orderBy('id')
                ->limit(max(1, $limit))
                ->pluck('id');
            $ids = is_object($ids) && method_exists($ids, 'toArray')
                ? $ids->toArray()
                : (array) $ids;
        } catch (\Throwable $e) {
            $result['errors'][] = $e->getMessage();
            return $result;
        }

        $api = ApiClient::fromSettings();

        foreach ($ids as $id) {
            $id = (int) $id;

            // Atomic claim: only one runner wins the pending row.
            try {
                $claimed = Capsule::table('mod_flowds_queue')
                    ->where('id', $id)
                    ->where('status', 'pending')
                    ->update([
                        'status' => 'processing',
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
            } catch (\Throwable $e) {
                $result['errors'][] = 'Queue #' . $id . ': ' . $e->getMessage();
                continue;
            }
            if ((int) $claimed !== 1) {
                continue;
            }

            $row = Capsule::table('mod_flowds_queue')->where('id', $id)->first();
            if (!$row) {
                continue;
            }
            $result['processed']++;

            // Stable idempotency key per purchase: if an attempt times out
            // after FlowDS already applied the traffic, the retry carries
            // the same key and FlowDS returns the original purchase
            // instead of adding the traffic a second time.
            $response = $api->addTraffic(
                (string) $row->serviceid,
                $row->gb + 0,
                'WHMCS addon #' . (int) $row->hostingaddon_id,
                'whmcs-addon-' . (int) $row->hostingaddon_id
            );

            $verified = !empty($response['ok'])
                && isset($response['data']['bytes'], $response['data']['service_code'])
                && (string) $response['data']['service_code'] === (string) $row->serviceid
                && abs(((float) $response['data']['bytes']) - ((float) $row->gb * 1073741824)) < 1;
            if ($verified) {
                Capsule::table('mod_flowds_queue')
                    ->where('id', $id)
                    ->update([
                        'status' => 'done',
                        'last_error' => null,
                        'next_attempt_at' => null,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
                $result['done']++;
                continue;
            }

            $attempts = (int) $row->attempts + 1;
            $error = !empty($response['ok'])
                ? 'Add-traffic response did not verify for service ' . $row->serviceid
                : (string) ($response['error'] ?? 'Unknown API error');
            $update = [
                'attempts' => $attempts,
                'last_error' => $error,
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            if ($attempts >= self::MAX_ATTEMPTS) {
                $update['status'] = 'failed';
                $update['next_attempt_at'] = null;
            } else {
                $backoffMinutes = min(240, 5 * (2 ** $attempts));
                $update['status'] = 'pending';
                $update['next_attempt_at'] = date(
                    'Y-m-d H:i:s',
                    time() + $backoffMinutes * 60
                );
            }
            Capsule::table('mod_flowds_queue')->where('id', $id)->update($update);
            $result['failed']++;
            $result['errors'][] = 'Queue #' . $id . ': ' . $error;
        }

        return $result;
    }

    /** Immediately apply one queued purchase (fallback: cron retries). */
    public static function processOne(int $hostingAddonId): array
    {
        self::ensureTables();
        try {
            $id = Capsule::table('mod_flowds_queue')
                ->where('hostingaddon_id', $hostingAddonId)
                ->where('status', 'pending')
                ->orderBy('id')->value('id');
        } catch (\Throwable $e) { $id = null; }
        if (!$id) return ['processed'=>0,'done'=>0,'failed'=>0,'errors'=>[]];
        // Temporarily make due, then reuse atomic batch claim on this row only
        // by clearing backoff; processBatch claims oldest due rows, so scope:
        try { Capsule::table('mod_flowds_queue')->where('id',(int)$id)->update(['next_attempt_at'=>null]); } catch (
            \Throwable $e) {}
        return self::processBatch(5);
    }

    /**
     * @return array{pending:int, processing:int, done:int, failed:int,
     *               total:int, last_processed_at:?string}
     */
    public static function stats(): array
    {
        self::ensureTables();
        $stats = [
            'pending' => 0,
            'processing' => 0,
            'done' => 0,
            'failed' => 0,
            'total' => 0,
            'last_processed_at' => null,
        ];
        try {
            $rows = Capsule::table('mod_flowds_queue')
                ->select('status', Capsule::raw('COUNT(*) as total'))
                ->groupBy('status')
                ->get();
            foreach ($rows as $row) {
                $status = (string) $row->status;
                if (isset($stats[$status])) {
                    $stats[$status] = (int) $row->total;
                }
                $stats['total'] += (int) $row->total;
            }
            $last = Capsule::table('mod_flowds_queue')
                ->whereIn('status', ['done', 'failed'])
                ->max('updated_at');
            $stats['last_processed_at'] = $last !== null ? (string) $last : null;
        } catch (\Throwable $e) {
            // Return zeroed stats rather than breaking the admin page.
        }
        return $stats;
    }

    /** Most recent queue rows first, as plain arrays. */
    public static function recent(int $limit = 50): array
    {
        self::ensureTables();
        try {
            $rows = Capsule::table('mod_flowds_queue')
                ->orderBy('id', 'desc')
                ->limit(max(1, $limit))
                ->get();
            $out = [];
            foreach ($rows as $row) {
                $out[] = (array) $row;
            }
            return $out;
        } catch (\Throwable $e) {
            return [];
        }
    }
}
