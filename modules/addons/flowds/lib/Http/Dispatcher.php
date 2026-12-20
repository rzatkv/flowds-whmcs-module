<?php
/**
 * FlowDS WHMCS module — admin-area request routing.
 *
 * A request carrying flowds_ajax is an Ajax JSON call handled by
 * ApiController; anything else renders the admin page through
 * PageController. Nothing is output outside the module page.
 */

namespace WHMCS\Module\Addon\Flowds\Http;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Support\Config;
use WHMCS\Module\Addon\Flowds\Support\Translator;

final class Dispatcher
{
    /**
     * @param array|null $vars WHMCS module vars.
     */
    public static function output($vars): void
    {
        $settings = Config::settings($vars);
        $translator = new Translator($vars, $settings['language']);

        if (isset($_REQUEST['flowds_ajax'])) {
            (new ApiController($settings, $translator))->handle();
            return;
        }

        (new PageController($vars, $settings, $translator))->output();
    }

    /**
     * @param array|null $vars WHMCS module vars.
     */
    public static function sidebar($vars): string
    {
        $settings = Config::settings($vars);
        $translator = new Translator($vars, $settings['language']);
        return (new PageController($vars, $settings, $translator))->sidebar();
    }
}
