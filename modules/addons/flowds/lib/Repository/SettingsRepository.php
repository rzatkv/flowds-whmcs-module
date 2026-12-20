<?php
/**
 * FlowDS WHMCS module — shared settings reader.
 *
 * Connection settings live in tbladdonmodules (module = 'flowds'),
 * written by WHMCS from the addon module activation/configure screen.
 * Module-owned settings that WHMCS does not manage (the phone field
 * selection) live in mod_flowds_settings. The server modules and
 * hooks receive no $vars, so they read the same rows through here.
 * No API base URL or key is ever hard-coded in code.
 */

namespace WHMCS\Module\Addon\Flowds\Repository;

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use WHMCS\Database\Capsule;

final class SettingsRepository
{
    /**
     * @return array{base_url:string, api_key:string, refresh_minutes:int, language:string}
     */
    public static function get(): array
    {
        $settings = [
            'base_url' => '',
            'api_key' => '',
            'refresh_minutes' => 2,
            'language' => 'farsi',
        ];

        try {
            $rows = Capsule::table('tbladdonmodules')
                ->where('module', 'flowds')
                ->pluck('value', 'setting');
            $values = is_object($rows) && method_exists($rows, 'toArray')
                ? $rows->toArray()
                : (array) $rows;
        } catch (\Throwable $e) {
            return $settings;
        }

        if (isset($values['base_url'])) {
            $settings['base_url'] = trim((string) $values['base_url']);
        }
        if (isset($values['api_key'])) {
            $settings['api_key'] = trim((string) $values['api_key']);
        }
        if (isset($values['refresh_minutes'])) {
            $minutes = (int) $values['refresh_minutes'];
            if ($minutes >= 1) {
                $settings['refresh_minutes'] = $minutes;
            }
        }
        if (isset($values['language']) && trim((string) $values['language']) !== '') {
            $settings['language'] = trim((string) $values['language']);
        }

        return $settings;
    }

    public static function isConfigured(): bool
    {
        $settings = self::get();
        return $settings['base_url'] !== '' && $settings['api_key'] !== '';
    }

    /* ------------------------------------------------------------------ */
    /* Phone field selection                                               */
    /* ------------------------------------------------------------------ */

    /**
     * Where a customer's phone number is read from when the customer
     * is created in FlowDS: the client's general phone number field
     * (tblclients.phonenumber, the default) or one client custom
     * field (tblcustomfields type='client', value in
     * tblcustomfieldsvalues). Chosen by the admin on the settings
     * tab; stored in mod_flowds_settings as 'default' or
     * 'client:<fieldid>'.
     *
     * @return array{type:string, field_id:?int} type is 'phonenumber'
     *         (default) or 'client_field'.
     */
    public static function phoneFieldSource(): array
    {
        $value = self::ownSetting('phone_field');
        if (is_string($value) && preg_match('/^client:(\d+)$/', trim($value), $m)) {
            return ['type' => 'client_field', 'field_id' => (int) $m[1]];
        }
        return ['type' => 'phonenumber', 'field_id' => null];
    }

    /**
     * Persist the admin's phone field selection. $value is 'default'
     * or 'client:<fieldid>'; a client field id must exist as a
     * tblcustomfields row of type 'client' (never a service field).
     *
     * @throws \InvalidArgumentException on an unknown selection.
     */
    public static function setPhoneFieldSource(string $value): void
    {
        $value = trim($value);
        if ($value !== 'default') {
            if (!preg_match('/^client:(\d+)$/', $value, $m)
                || !self::isClientField((int) $m[1])) {
                throw new \InvalidArgumentException('Invalid phone field selection.');
            }
            $value = 'client:' . (int) $m[1];
        }
        Schema::ensure();
        $now = date('Y-m-d H:i:s');
        Capsule::table('mod_flowds_settings')->updateOrInsert(
            ['setting' => 'phone_field'],
            ['value' => $value, 'updated_at' => $now, 'created_at' => $now]
        );
    }

    /**
     * Client custom fields the admin can pick as the phone source
     * (tblcustomfields type='client' only — service fields are never
     * listed). The display name follows the module language: the
     * part after the pipe for farsi, before it for english.
     *
     * @return array<int, array{id:int, name:string}>
     */
    public static function clientFields(string $language): array
    {
        $rows = Capsule::table('tblcustomfields')
            ->select('id', 'fieldname')
            ->where('type', 'client')
            ->orderBy('sortorder')
            ->orderBy('id')
            ->get();
        $fields = [];
        foreach ($rows as $row) {
            $parts = explode('|', (string) $row->fieldname, 2);
            $name = $language === 'farsi' && isset($parts[1]) && trim($parts[1]) !== ''
                ? trim($parts[1])
                : trim($parts[0]);
            $fields[] = ['id' => (int) $row->id, 'name' => $name];
        }
        return $fields;
    }

    /**
     * The phone number to send to FlowDS for a WHMCS client, read
     * from the admin-selected source (see phoneFieldSource()).
     * Returns null when the chosen source has no value.
     */
    public static function phoneForClient(int $userId): ?string
    {
        try {
            $source = self::phoneFieldSource();
            if ($source['type'] === 'client_field' && $source['field_id'] !== null) {
                $value = Capsule::table('tblcustomfieldsvalues')
                    ->where('fieldid', $source['field_id'])
                    ->where('relid', $userId)
                    ->value('value');
            } else {
                $value = Capsule::table('tblclients')
                    ->where('id', $userId)
                    ->value('phonenumber');
            }
        } catch (\Throwable $e) {
            return null;
        }
        $value = trim((string) $value);
        return $value === '' ? null : $value;
    }

    /* ------------------------------------------------------------------ */
    /* Traffic addon amount (settings tab)                                 */
    /* ------------------------------------------------------------------ */

    /** Traffic addons (module = flowdstraffic) with their GB amount. */
    public static function trafficAddons(): array
    {
        try {
            $rows = Capsule::table('tbladdons')
                ->select('id', 'name', 'autoactivate', 'billingcycle')
                ->where('module', 'flowdstraffic')
                ->orderBy('id')->get();
        } catch (\Throwable $e) {
            return [];
        }
        $addons = [];
        foreach ($rows as $row) {
            $addons[] = [
                'id' => (int) $row->id,
                'name' => (string) $row->name,
                'amount_gb' => self::trafficAddonAmount((int) $row->id),
                'autoactivate' => isset($row->autoactivate) ? (string) $row->autoactivate : '',
                'billingcycle' => isset($row->billingcycle) ? (string) $row->billingcycle : '',
            ];
        }
        return $addons;
    }

    /** GB a purchase of this traffic addon adds, set on the settings tab. */
    public static function trafficAddonAmount(int $addonId): ?float
    {
        $value = self::ownSetting('traffic_gb:' . $addonId);
        if ($value === null || !is_numeric(trim($value))) {
            return null;
        }
        $amount = (float) trim($value);
        return $amount > 0 ? $amount : null;
    }

    /**
     * Save the GB amount for one traffic addon and make its purchases
     * automatic: autoactivate = 'payment' so WHMCS activates the addon
     * on payment (never pending for manual approval); the queue then
     * delivers the traffic by cron with no manual step.
     */
    public static function setTrafficAddonAmount(int $addonId, float $amountGb): void
    {
        if ($addonId <= 0 || $amountGb <= 0) {
            throw new \InvalidArgumentException('Invalid traffic amount.');
        }
        $exists = Capsule::table('tbladdons')
            ->where('id', $addonId)->where('module', 'flowdstraffic')->exists();
        if (!$exists) {
            throw new \InvalidArgumentException('Traffic addon not found.');
        }
        Schema::ensure();
        $now = date('Y-m-d H:i:s');
        Capsule::table('mod_flowds_settings')->updateOrInsert(
            ['setting' => 'traffic_gb:' . $addonId],
            ['value' => rtrim(rtrim(number_format($amountGb, 6, '.', ''), '0'), '.'),
             'updated_at' => $now, 'created_at' => $now]
        );
        try {
            Capsule::table('tbladdons')->where('id', $addonId)
                ->update(['autoactivate' => 'payment']);
        } catch (\Throwable $e) {
            // Amount is saved; autoactivation can still be set in WHMCS.
        }
    }

    private static function isClientField(int $fieldId): bool
    {
        try {
            return Capsule::table('tblcustomfields')
                ->where('type', 'client')
                ->where('id', $fieldId)
                ->exists();
        } catch (\Throwable $e) {
            return false;
        }
    }

    /** One module-owned setting from mod_flowds_settings, or null. */
    private static function ownSetting(string $setting): ?string
    {
        try {
            Schema::ensure();
            $value = Capsule::table('mod_flowds_settings')
                ->where('setting', $setting)
                ->value('value');
            return $value === null ? null : (string) $value;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
