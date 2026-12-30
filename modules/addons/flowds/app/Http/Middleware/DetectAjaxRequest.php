<?php
/**
 * FlowDS middleware — decides Ajax JSON vs admin page rendering.
 *
 * Same decision as the old Dispatcher: a request carrying the
 * flowds_ajax marker goes to the API controller, anything else
 * renders the admin page. No output, no state change.
 */

namespace WHMCS\Module\Addon\Flowds\Http\Middleware;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Http\Requests\ApiRequest;

final class DetectAjaxRequest
{
    /** Route name for this request: 'api' or 'web'. */
    public static function handle(ApiRequest $request): string
    {
        return $request->isAjax() ? 'api' : 'web';
    }
}
