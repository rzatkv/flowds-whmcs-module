<?php
/** SettingsFieldsData — extracted from ApiController; same methods, same behavior. */

namespace WHMCS\Module\Addon\Flowds\Http\Controllers\Concerns;

use WHMCS\Module\Addon\Flowds\Models\Client;
use WHMCS\Module\Addon\Flowds\Models\CustomField;
use WHMCS\Module\Addon\Flowds\Models\HostingService;
use WHMCS\Module\Addon\Flowds\Models\Product;
use WHMCS\Module\Addon\Flowds\Models\ProductGroup;
use WHMCS\Module\Addon\Flowds\Http\JsonResponse;
use WHMCS\Module\Addon\Flowds\Services\ApiClient;
use WHMCS\Module\Addon\Flowds\Services\FieldService;
use WHMCS\Module\Addon\Flowds\Models\Queue;
use WHMCS\Module\Addon\Flowds\Models\Setting;
use WHMCS\Module\Addon\Flowds\Support\Phone;
use WHMCS\Module\Addon\Flowds\Support\ShamsiDate;
use WHMCS\Module\Addon\Flowds\Support\Translator;

trait SettingsFieldsData
{
    private function dataSettingsStatus(): array
    {
        $api = $this->api();
        $apiStatus = ['ok' => false, 'status' => 0, 'error' => 'FlowDS API client is not available.'];
        if ($api !== null) {
            try {
                $ping = $api->ping();
                $apiStatus = [
                    'ok' => is_array($ping) && !empty($ping['ok']),
                    'status' => is_array($ping) && isset($ping['status']) ? (int) $ping['status'] : 0,
                    'error' => is_array($ping) && empty($ping['ok'])
                        ? self::resultError($ping, 'FlowDS API is not reachable.')
                        : null,
                ];
            } catch (\Throwable $e) {
                $apiStatus = ['ok' => false, 'status' => 0, 'error' => $e->getMessage()];
            }
        }

        $groups = [];
        $groupsError = null;
        try {
            $groups = self::productGroups();
        } catch (\Throwable $e) {
            $groupsError = $e->getMessage();
        }

        return [
            'api' => $apiStatus,
            'settings' => [
                'base_url' => $this->settings['base_url'],
                'api_key_set' => $this->settings['api_key'] !== '',
                'refresh_minutes' => $this->settings['refresh_minutes'],
                'language' => $this->settings['language'],
            ],
            'queue' => self::queueStats(),
            'groups' => $groups,
            'groups_error' => $groupsError,
            'phone_field' => $this->phoneFieldPayload(),
        ];
    }

    /**
     * Device/monitor dropdown options from the API, normalised to
     * [['id' => int, 'name' => string], ...] for FieldService.
     *
     * @return array{0:array,1:array,2:?string} [devices, monitors, error|null]
     */
    private function deviceMonitorOptions($api): array
    {
        $normalise = static function ($rows) {
            $options = [];
            foreach ($rows as $row) {
                if (!is_array($row)) {
                    continue;
                }
                $id = self::pick($row, ['id']);
                if ($id === null || !is_numeric($id)) {
                    continue;
                }
                $name = self::label(self::pick($row, ['name', 'hostname', 'title', 'label', 'device_name',
                    'monitor_name']));
                $options[] = ['id' => (int) $id, 'name' => $name !== null ? $name : (string) $id];
            }
            return $options;
        };
        list($devices, $devicesError) = $this->all($api, 'devices');
        if ($devicesError !== null) {
            return [[], [], $devicesError];
        }
        list($monitors, $monitorsError) = $this->all($api, 'monitors');
        if ($monitorsError !== null) {
            return [[], [], $monitorsError];
        }
        return [$normalise($devices), $normalise($monitors), null];
    }

    private function ensureFields($productId, array $deviceOptions, array $monitorOptions): array
    {
        $result = FieldService::ensureForProduct(
            (int) $productId,
            $deviceOptions,
            $monitorOptions
        );
        $counts = ['created' => 0, 'updated' => 0, 'exists' => 0];
        $detail = [];
        foreach ((array) $result as $field => $state) {
            $state = (string) $state;
            if (isset($counts[$state])) {
                $counts[$state]++;
            }
            $detail[] = $field . ': ' . $state;
        }
        return [
            'product_id' => (int) $productId,
            'fields' => $result,
            'created' => $counts['created'],
            'updated' => $counts['updated'],
            'exists' => $counts['exists'],
            'detail' => implode(', ', $detail),
        ];
    }

    private function fieldsMessage(array $summary, bool $refreshedOnly): string
    {
        $fa = $this->settings['language'] === 'farsi';
        if ($refreshedOnly) {
            $base = $this->translator->get('msg_options_refreshed', 'Options were refreshed successfully.',
                'گزینه‌ها با موفقیت به‌روزرسانی شدند.');
        } elseif ($summary['created'] > 0) {
            $base = $this->translator->get('msg_fields_added', 'Custom fields were added successfully.',
                'فیلدهای سفارشی با موفقیت افزوده شدند.');
        } else {
            $base = $this->translator->get('msg_fields_exist', 'Custom fields for this product already exist.',
                'فیلدهای سفارشی این محصول از قبل وجود دارند.');
        }
        $parts = [];
        if ($fa) {
            if ($summary['created']) {
                $parts[] = 'ساخته‌شده: ' . $summary['created'];
            }
            if ($summary['updated']) {
                $parts[] = 'به‌روزرسانی‌شده: ' . $summary['updated'];
            }
            if ($summary['exists']) {
                $parts[] = 'موجود: ' . $summary['exists'];
            }
        } else {
            if ($summary['created']) {
                $parts[] = 'created: ' . $summary['created'];
            }
            if ($summary['updated']) {
                $parts[] = 'updated: ' . $summary['updated'];
            }
            if ($summary['exists']) {
                $parts[] = 'existing: ' . $summary['exists'];
            }
        }
        return $parts ? $base . ' (' . implode(', ', $parts) . ')' : $base;
    }

    private static function productModuleSelected($productId): bool
    {
        if (!self::capsuleAvailable()) {
            return false;
        }
        try {
            $servertype = Product::query()
                ->where('id', (int) $productId)
                ->value('servertype');
        } catch (\Throwable $e) {
            return false;
        }
        return strcasecmp(trim((string) $servertype), 'flowds') === 0;
    }

    private function moduleNotSelectedMessage(): string
    {
        return $this->translator->get(
            'msg_module_not_selected',
            'The FlowDS module is not selected for this product yet; an admin must first select the FlowDS module ' .
                'in the product Module Settings.',
            'برای این محصول هنوز ماژول FlowDS انتخاب نشده است؛ ادمین باید ابتدا در تنظیمات ماژول محصول، ماژول ' .
                'FlowDS را انتخاب کند.'
        );
    }

    private static function fieldsAlreadyAdded($productId): bool
    {
        if (!self::capsuleAvailable()) {
            return false;
        }
        try {
            $rows = CustomField::query()
                ->select('fieldname')
                ->where('type', 'product')
                ->where('relid', (int) $productId)
                ->get();
        } catch (\Throwable $e) {
            return false;
        }
        $present = [];
        foreach ($rows as $row) {
            $present[] = trim(explode('|', (string) $row->fieldname)[0]);
        }
        foreach (FieldService::definitions() as $definition) {
            if (!in_array($definition['name'], $present, true)) {
                return false;
            }
        }
        return true;
    }

    private function dataAddFields(): array
    {
        $productId = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
        if ($productId <= 0 || !self::productExists($productId)) {
            throw new \InvalidArgumentException(
                $this->translator->get('msg_invalid_request', 'The request is invalid.', 'درخواست نامعتبر است.')
            );
        }
        if (!self::productModuleSelected($productId)) {
            throw new \InvalidArgumentException($this->moduleNotSelectedMessage());
        }
        if (self::fieldsAlreadyAdded($productId)) {
            // Duplicate guard: never re-create fields on repeated clicks.
            $summary = [
                'product_id' => $productId,
                'fields' => [],
                'created' => 0,
                'updated' => 0,
                'exists' => count(FieldService::definitions()),
                'detail' => '',
                'fields_added' => true,
            ];
            $summary['message'] = $this->translator->get(
                'fields_exist', 'Fields added', 'فیلدها اضافه شده‌اند'
            );
            return $summary;
        }
        list($devices, $monitors, $error) = $this->deviceMonitorOptions($this->api());
        if ($error !== null) {
            throw new \RuntimeException($error);
        }
        $summary = $this->ensureFields($productId, $devices, $monitors);
        $summary['message'] = $this->fieldsMessage($summary, false);
        $summary['devices_count'] = count($devices);
        $summary['monitors_count'] = count($monitors);
        return $summary;
    }

    private function dataRefreshOptions(): array
    {
        $productId = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
        $groupId = isset($_POST['gid']) ? (int) $_POST['gid'] : 0;

        $productIds = [];
        if ($productId > 0) {
            if (!self::productExists($productId)) {
                throw new \InvalidArgumentException(
                    $this->translator->get('msg_invalid_request', 'The request is invalid.', 'درخواست نامعتبر است.')
                );
            }
            if (!self::productModuleSelected($productId)) {
                throw new \InvalidArgumentException($this->moduleNotSelectedMessage());
            }
            $productIds = [$productId];
        } elseif ($groupId > 0) {
            $groupProducts = self::products($groupId);
            foreach ($groupProducts as $product) {
                if (!empty($product['module_selected'])) {
                    $productIds[] = $product['id'];
                }
            }
            if (!$groupProducts) {
                throw new \InvalidArgumentException(
                    $this->translator->get('msg_no_products', 'No products were found for this group.',
                        'محصولی برای این گروه یافت نشد.')
                );
            }
            if (!$productIds) {
                throw new \InvalidArgumentException($this->moduleNotSelectedMessage());
            }
        } else {
            throw new \InvalidArgumentException(
                $this->translator->get('msg_invalid_request', 'The request is invalid.', 'درخواست نامعتبر است.')
            );
        }

        list($devices, $monitors, $error) = $this->deviceMonitorOptions($this->api());
        if ($error !== null) {
            throw new \RuntimeException($error);
        }

        $results = [];
        $errors = [];
        $totals = ['created' => 0, 'updated' => 0, 'exists' => 0];
        foreach ($productIds as $id) {
            try {
                $summary = $this->ensureFields($id, $devices, $monitors);
                $results[] = $summary;
                $totals['created'] += $summary['created'];
                $totals['updated'] += $summary['updated'];
                $totals['exists'] += $summary['exists'];
            } catch (\Throwable $e) {
                $errors[] = '#' . $id . ': ' . $e->getMessage();
            }
        }
        if (!$results && $errors) {
            throw new \RuntimeException(implode(' | ', $errors));
        }
        $message = $this->fieldsMessage($totals, true);
        $message .= $this->settings['language'] === 'farsi'
            ? ' — دستگاه‌ها: ' . count($devices) . '، پایشگرها: ' . count($monitors)
            : ' — devices: ' . count($devices) . ', monitors: ' . count($monitors);
        if (!$devices || !$monitors) {
            $message .= ' | ' . $this->translator->get(
                'msg_options_empty',
                'Warning: the API returned no devices or no monitors, so that dropdown stays empty. Check the API ' .
                    'key permissions (devices/monitors read) and that devices/monitors exist in FlowDS.',
                'هشدار: API هیچ دستگاه یا هیچ پایشگری برنگرداند، پس آن فهرست خالی می‌ماند. دسترسی کلید API (خواندن' .
                    ' دستگاه‌ها و پایشگرها) و وجود دستگاه و پایشگر در FlowDS را بررسی کنید.'
            );
        }
        if (count($productIds) > 1) {
            $message .= $this->settings['language'] === 'farsi'
                ? ' — محصولات: ' . count($results) . '/' . count($productIds)
                : ' — products: ' . count($results) . '/' . count($productIds);
        }
        if ($errors) {
            $message .= ' | ' . implode(' | ', $errors);
        }
        return [
            'results' => $results,
            'created' => $totals['created'],
            'updated' => $totals['updated'],
            'exists' => $totals['exists'],
            'errors' => $errors,
            'devices_count' => count($devices),
            'monitors_count' => count($monitors),
            'message' => $message,
        ];
    }

    private function dataProcessQueue(): array
    {
        $result = Queue::processBatch(10);
        $processed = is_array($result) && isset($result['processed']) ? (int) $result['processed'] : 0;
        $done = is_array($result) && isset($result['done']) ? (int) $result['done'] : 0;
        $failed = is_array($result) && isset($result['failed']) ? (int) $result['failed'] : 0;
        $errors = is_array($result) && isset($result['errors']) && is_array($result['errors'])
            ? array_values(array_map('strval', $result['errors']))
            : [];
        $fa = $this->settings['language'] === 'farsi';
        $message = $this->translator->get('msg_queue_processed', 'The queue was processed successfully.',
            'صف با موفقیت پردازش شد.')
            . ' (' . ($fa ? 'پردازش‌شده' : 'processed') . ': ' . $processed
            . ', ' . ($fa ? 'موفق' : 'done') . ': ' . $done
            . ', ' . ($fa ? 'ناموفق' : 'failed') . ': ' . $failed . ')';
        if ($errors) {
            $message .= ' | ' . implode(' | ', $errors);
        }
        return [
            'processed' => $processed,
            'done' => $done,
            'failed' => $failed,
            'errors' => $errors,
            'queue' => self::queueStats(),
            'message' => $message,
        ];
    }

    /**
     * Phone field dropdown payload: current selection plus the
     * client custom fields. The selection is 'default' (the general
     * phone number field — its raw column name is never sent to the
     * browser) or 'client:<fieldid>'. Field entries carry the name
     * only, in the module language.
     *
     * @return array{source:string, fields:array, error:?string}
     */
    private function phoneFieldPayload(): array
    {
        $source = Setting::phoneFieldSource();
        $fields = [];
        $error = null;
        try {
            $fields = Setting::clientFields($this->settings['language']);
        } catch (\Throwable $e) {
            $error = $e->getMessage();
        }
        return [
            'source' => $source['type'] === 'client_field' && $source['field_id'] !== null
                ? 'client:' . $source['field_id']
                : 'default',
            'fields' => $fields,
            'error' => $error,
        ];
    }

    private function dataSavePhoneField(): array
    {
        $value = isset($_POST['phone_field']) ? trim((string) $_POST['phone_field']) : '';
        try {
            Setting::setPhoneFieldSource($value);
        } catch (\InvalidArgumentException $e) {
            throw new \InvalidArgumentException(
                $this->translator->get('msg_invalid_request', 'The request is invalid.', 'درخواست نامعتبر است.')
            );
        }
        return [
            'phone_field' => $this->phoneFieldPayload(),
            'message' => $this->translator->get(
                'msg_phone_field_saved',
                'The phone field selection was saved.',
                'انتخاب فیلد شماره تلفن ذخیره شد.'
            ),
        ];
    }

}
