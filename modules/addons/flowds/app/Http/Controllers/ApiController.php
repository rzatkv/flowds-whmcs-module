<?php
/**
 * FlowDS WHMCS module — Ajax actions for the admin panel.
 *
 * POST to the module link with flowds_ajax=1 and a whitelisted
 * action. Mutating actions require POST + a valid WHMCS admin CSRF
 * token (read-only actions are POST + token too, so the endpoint is
 * never usable cross-site). All data is fetched server-side through
 * ApiClient; the API key never reaches the browser. Responses keep
 * the {ok, data, error} shape the admin JS expects.
 */

namespace WHMCS\Module\Addon\Flowds\Http\Controllers;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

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

final class ApiController
{
    use Concerns\ApiHelpers;
    use Concerns\DashboardData;
    use Concerns\ServicesPurchasesData;
    use Concerns\PurchasesReport;
    use Concerns\SettingsFieldsData;
    /** @var array{base_url:string,api_key:string,refresh_minutes:int,language:string} */
    private array $settings;

    private Translator $translator;

    public function __construct(array $settings, Translator $translator)
    {
        $this->settings = $settings;
        $this->translator = $translator;
    }

    /** First present, non-empty value among $keys in $row. */

    /** Numeric GiB value from a row: GiB keys first, then byte keys. */

    /** Human label for a value that may be a scalar, an id, or a nested row. */

    /** Unix timestamp (seconds) for an API date value, or null. */

    /** Display date: Jalali for farsi, Gregorian otherwise; time kept if present. */


    /** Extract the row list from an API result envelope. */



    /** Normalised service status string. */

    /** Active = not ended/cancelled; limited/blocked services are still active. */



    /** Normalise a chart payload into [{name, points:[{t:ms, v:GiB}]}]. */












    /** Ensure the FlowDS custom fields on one product; returns a summary. */


    /** True only when the product's Module Settings module is FlowDS. */



    /** True when all nine FlowDS custom fields already exist on a product. */






    /** Save the admin's phone field selection (POST + CSRF, see handle()). */

    public function handle(): void
    {
        if (function_exists('ini_set')) {
            ini_set('display_errors', '0');
        }
        $secret = $this->settings['api_key'];

        $method = isset($_SERVER['REQUEST_METHOD']) ? strtoupper((string) $_SERVER['REQUEST_METHOD']) : 'GET';
        if ($method !== 'POST') {
            JsonResponse::send(false, null, 'Method not allowed.', 405, $secret);
        }

        // CSRF: WHMCS core token, verified before anything runs. Read-only
        // actions are POST + token too, so the endpoint is never usable
        // cross-site; mutating actions additionally sit behind the same check.
        if (function_exists('check_token')) {
            $valid = check_token('WHMCS.admin.default', isset($_POST['token']) ? (string) $_POST['token'] : '');
            if ($valid === false) {
                JsonResponse::send(false, null, $this->translator->get(
                    'msg_invalid_token',
                    'Invalid security token. Reload the module page and try again.',
                    'توکن امنیتی نامعتبر است. صفحه ماژول را دوباره بارگذاری کنید و دوباره تلاش کنید.'
                ), 403, $secret);
            }
        }

        $action = isset($_POST['action']) ? (string) $_POST['action'] : '';
        $readActions = ['dashboard', 'dashboard_chart', 'customers', 'services', 'settings_status', 'products', 'purchases',
            'queue_stats', 'phone_fields', 'export_purchases',
            'export_customer_services'];
        $mutatingActions = ['add_fields', 'refresh_options', 'process_queue', 'save_phone_field'];
        if (!in_array($action, array_merge($readActions, $mutatingActions), true)) {
            JsonResponse::send(false, null, 'Unknown action.', 400, $secret);
        }

        try {
            switch ($action) {
                case 'dashboard':
                    $data = $this->dataDashboard();
                    break;
                case 'dashboard_chart':
                    $data = $this->dataDashboardChart();
                    break;
                case 'customers':
                    $data = $this->dataCustomers();
                    break;
                case 'services':
                    $data = $this->dataServices();
                    break;
                case 'purchases':
                    $data = $this->dataPurchases();
                    break;
                case 'export_customer_services':
                    $this->exportCustomerServices(); // sends the file and dies
                    break;
                case 'export_purchases':
                    $this->exportPurchases(); // sends the file and dies
                    $data = null;
                    break;
                case 'settings_status':
                    $data = $this->dataSettingsStatus();
                    break;
                case 'queue_stats':
                    $data = ['queue' => self::queueStats()];
                    break;
                case 'products':
                    $groupId = isset($_POST['gid']) ? (int) $_POST['gid'] : 0;
                    if ($groupId <= 0) {
                        throw new \InvalidArgumentException(
                            $this->translator->get('msg_invalid_request', 'The request is invalid.',
                                'درخواست نامعتبر است.')
                        );
                    }
                    $data = ['products' => self::products($groupId)];
                    break;
                case 'add_fields':
                    $data = $this->dataAddFields();
                    break;
                case 'refresh_options':
                    $data = $this->dataRefreshOptions();
                    break;
                case 'process_queue':
                    $data = $this->dataProcessQueue();
                    break;
                case 'phone_fields':
                    $data = ['phone_field' => $this->phoneFieldPayload()];
                    break;
                case 'save_phone_field':
                    $data = $this->dataSavePhoneField();
                    break;
                default:
                    $data = null;
            }
            JsonResponse::send(true, $data, null, 200, $secret);
        } catch (\InvalidArgumentException $e) {
            JsonResponse::send(false, null, $e->getMessage(), 400, $secret);
        } catch (\Throwable $e) {
            JsonResponse::send(false, null, $e->getMessage(), 500, $secret);
        }
    }
}
