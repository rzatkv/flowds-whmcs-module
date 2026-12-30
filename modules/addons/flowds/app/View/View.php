<?php
/**
 * FlowDS WHMCS module — admin template rendering.
 *
 * Templates live in resources/views/admin/ (page.php plus partials/).
 * Data keys become template variables; every template also gets
 * $view (this object) and $e (the escaper) unless it provides its
 * own.
 */

namespace WHMCS\Module\Addon\Flowds\View;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

use WHMCS\Module\Addon\Flowds\Support\Config;

final class View
{
    /** Escape a value for HTML output. */
    public static function e($value): string
    {
        return htmlspecialchars((string) ($value === null ? '' : $value), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Render resources/views/admin/<template>.php with $data extracted.
     */
    public function render(string $template, array $data = []): string
    {
        $path = Config::basePath() . '/resources/views/admin/' . $template . '.php';
        if (!is_file($path)) {
            return '';
        }
        if (!isset($data['e'])) {
            $data['e'] = [self::class, 'e'];
        }
        $view = $this;
        extract($data, EXTR_SKIP);
        ob_start();
        include $path;
        return (string) ob_get_clean();
    }

    /**
     * Render a partial: resources/views/admin/partials/<name>.php.
     */
    public function partial(string $name, array $data = []): string
    {
        return $this->render('partials/' . $name, $data);
    }
}
