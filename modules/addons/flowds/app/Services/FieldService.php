<?php
/**
 * FlowDS WHMCS module — product custom fields.
 *
 * The nine admin-only fields a dedicated-server product needs before a
 * service can be created in FlowDS. Field names stay fixed English
 * because they are the keys of $params['customfields'] in the server
 * module; the Persian display label rides after the pipe in
 * tblcustomfields.fieldname ('Name|PersianLabel').
 *
 * Device/Monitor dropdown options come from the API and are stored as
 * 'id - name' strings (WHMCS stores the whole selected string), so the
 * server module recovers the numeric id with parseOptionId().
 */

namespace WHMCS\Module\Addon\Flowds\Services;

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

use WHMCS\Module\Addon\Flowds\Models\CustomField;
use WHMCS\Database\Capsule;

final class FieldService
{
    /**
     * The nine field definitions. Device/Monitor options are dynamic
     * (loaded from the API) and therefore empty here.
     *
     * @return array<int, array{name:string, label_fa:string, label_en:string,
     *     type:string, options:string, regex:string, required:bool}>
     */
    public static function definitions(): array
    {
        $numeric = '/^[0-9]+(\.[0-9]+)?$/';
        return [
            [
                'name' => 'Server Name',
                'label_fa' => 'نام سرور اختصاصی',
                'label_en' => 'Server Name',
                'type' => 'text',
                'options' => '',
                'regex' => '',
                'required' => true,
            ],
            [
                'name' => 'Interface Type',
                'label_fa' => 'نوع اینترفیس',
                'label_en' => 'Interface Type',
                'type' => 'dropdown',
                'options' => 'Port-Channel,vlan,ethernet',
                'regex' => '',
                'required' => true,
            ],
            [
                'name' => 'Interface Name',
                'label_fa' => 'نام اینترفیس',
                'label_en' => 'Interface Name',
                'type' => 'text',
                'options' => '',
                'regex' => '/^[0-9]+([.\/][0-9]+)*$/',
                'required' => true,
            ],
            [
                'name' => 'Bandwidth Mbps',
                'label_fa' => 'پهنای باند (مگابیت)',
                'label_en' => 'Bandwidth Mbps',
                'type' => 'text',
                'options' => '',
                'regex' => $numeric,
                'required' => true,
            ],
            [
                'name' => 'Monthly Traffic GB',
                'label_fa' => 'ترافیک ماهانه (گیگابایت)',
                'label_en' => 'Monthly Traffic GB',
                'type' => 'text',
                'options' => '',
                'regex' => $numeric,
                'required' => true,
            ],
            [
                'name' => 'Traffic Calc',
                'label_fa' => 'نوع محاسبه ترافیک',
                'label_en' => 'Traffic Calc',
                'type' => 'dropdown',
                'options' => 'download,upload,both',
                'regex' => '',
                'required' => true,
            ],
            [
                'name' => 'Device',
                'label_fa' => 'دستگاه',
                'label_en' => 'Device',
                'type' => 'dropdown',
                'options' => '',
                'regex' => '',
                'required' => true,
            ],
            [
                'name' => 'Monitor',
                'label_fa' => 'پایشگر',
                'label_en' => 'Monitor',
                'type' => 'dropdown',
                'options' => '',
                'regex' => '',
                'required' => true,
            ],
            [
                'name' => 'IP Addresses',
                'label_fa' => 'آدرس‌های آی‌پی',
                'label_en' => 'IP Addresses',
                'type' => 'textarea',
                'options' => '',
                'regex' => '',
                'required' => true,
            ],
        ];
    }

    /**
     * Create any missing fields for a product and refresh the
     * Device/Monitor option lists on the ones that already exist
     * (the settings-tab button doubles as "refresh options").
     *
     * $deviceOptions / $monitorOptions accept either ready-made
     * 'id - name' strings or API rows (['id' => .., 'name' => ..] /
     * ['id' => .., 'device_name' => ..]).
     *
     * @return array<string,string> field name => created|exists|updated
     */
    public static function ensureForProduct(
        int $productId,
        array $deviceOptions,
        array $monitorOptions
    ): array {
        $dynamicOptions = [
            'Device' => self::optionsString($deviceOptions),
            'Monitor' => self::optionsString($monitorOptions),
        ];

        $results = [];
        foreach (self::definitions() as $index => $definition) {
            $name = $definition['name'];
            $options = $dynamicOptions[$name] ?? $definition['options'];

            $existing = CustomField::query()
                ->where('type', 'product')
                ->where('relid', $productId)
                ->where(static function ($query) use ($name) {
                    $query->where('fieldname', $name)
                        ->orWhere('fieldname', 'like', $name . '|%');
                })
                ->first();

            if ($existing) {
                if (isset($dynamicOptions[$name])
                    && (string) $existing->fieldoptions !== $options) {
                    CustomField::query()
                        ->where('id', $existing->id)
                        ->update(['fieldoptions' => $options]);
                    $results[$name] = 'updated';
                } else {
                    $results[$name] = 'exists';
                }
                continue;
            }

            CustomField::query()->insert([
                'type' => 'product',
                'relid' => $productId,
                'fieldname' => $name . '|' . $definition['label_fa'],
                'fieldtype' => $definition['type'],
                'description' => '',
                'fieldoptions' => $options,
                'regexpr' => $definition['regex'],
                'adminonly' => 'on',
                'required' => 'on',
                'showorder' => '',
                'showinvoice' => '',
                'sortorder' => $index + 1,
            ]);
            $results[$name] = 'created';
        }

        return $results;
    }

    /**
     * Leading numeric id of a stored dropdown value ('1 - core1' -> 1).
     * Returns null when the value does not start with an integer.
     */
    public static function parseOptionId(string $v): ?int
    {
        if (preg_match('/^\s*(\d+)\b/', $v, $m)) {
            return (int) $m[1];
        }
        return null;
    }

    /**
     * Normalise option input to WHMCS's comma-joined dropdown string.
     * Commas inside a name would split it into two options, so they are
     * replaced with spaces.
     */
    private static function optionsString(array $options): string
    {
        $clean = [];
        foreach ($options as $option) {
            if (is_array($option)) {
                $id = $option['id'] ?? null;
                $label = $option['name'] ?? ($option['device_name'] ?? '');
                if ($id === null || $id === '') {
                    continue;
                }
                $option = $id . ' - ' . $label;
            } elseif (is_object($option)) {
                $id = $option->id ?? null;
                $label = $option->name ?? ($option->device_name ?? '');
                if ($id === null || $id === '') {
                    continue;
                }
                $option = $id . ' - ' . $label;
            }
            $option = trim(str_replace(',', ' ', (string) $option));
            if ($option !== '') {
                $clean[] = $option;
            }
        }
        return implode(',', $clean);
    }
}
